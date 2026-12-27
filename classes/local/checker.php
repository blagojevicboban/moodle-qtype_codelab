<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace qtype_codelab\local;

use tiny_codelab\local\jobe;

/**
 * The checker script of a question (the comparison checker): a function check(stdin, actual, expected) of the teacher
 * that returns how right the output of a test is, for tasks with more than one right output and for partial marks.
 *
 * The script is a program of its own, run once for all tests of an answer after the program of the student. The outputs
 * reach it as data on its input, so the code of the student never runs next to it. Its result follows a random mark,
 * which the script gets in the first line of the input.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class checker {
    /** Languages of the script. */
    const LANGUAGES = ['python', 'javascript'];

    /** Languages of questions that cannot have a checker script. */
    const NOT_FOR = ['mysql', 'web'];

    /** CPU time of the script for all tests of an answer, in seconds. */
    const CPUTIME = 5;

    /** Longest message for the student, in characters. */
    const MAX_MESSAGE = 500;

    /** Status of the results when the script did not work: the teacher grades the answer (see grader::SANDBOX_FAILURES). */
    const FAILED = 'checker';

    /** From this fraction on the test is passed (1/3 + 2/3 may be a little less than 1). */
    const FULL = 0.999999;

    /** @var string language of the script */
    protected $lang;

    /** @var string code of the teacher */
    protected $code;

    /** @var jobe|null client, made when first needed */
    protected $jobe;

    /**
     * A checker script.
     *
     * @param string $lang one of LANGUAGES
     * @param string $code
     * @param jobe|null $jobe
     */
    public function __construct(string $lang, string $code, ?jobe $jobe = null) {
        $this->lang = self::language($lang);
        $this->code = rtrim(grader::unix($code), "\n");
        $this->jobe = $jobe;
    }

    /**
     * A language of the script, Python for anything else.
     *
     * @param mixed $lang
     * @return string
     */
    public static function language($lang): string {
        return in_array($lang, self::LANGUAGES, true) ? $lang : 'python';
    }

    /**
     * The checker of a question, of its options or of form data.
     *
     * @param object $data with language, comparison, checker and checkerlang
     * @param jobe|null $jobe
     * @return self|null null when the outputs are compared in another way
     */
    public static function of($data, ?jobe $jobe = null): ?self {
        if (($data->comparison ?? '') !== 'checker' || in_array($data->language ?? '', self::NOT_FOR, true)) {
            return null;
        }
        return new self((string) ($data->checkerlang ?? ''), (string) ($data->checker ?? ''), $jobe);
    }

    /**
     * Whether the script says how right the output of a test is: not for assertions, which say it themselves.
     *
     * @param string $lang language of the question
     * @param array $tc decoded test
     * @return bool
     */
    public static function judges(string $lang, array $tc): bool {
        return !(unittest::is_unit_test($lang, $tc['code'] ?? '') && trim($tc['expected'] ?? '') === '');
    }

    /**
     * The program that is run: the script, and after it (so that the numbers of its lines stay) the code that calls it.
     *
     * @return string
     */
    public function program(): string {
        $lines = substr_count($this->code, "\n") + 1;
        return $this->code . "\n" . str_replace('__LINES__', (string) $lines, self::HARNESS[$this->lang]);
    }

    /**
     * Run the script on outputs.
     *
     * @param array $cases list of ['stdin' => string, 'actual' => string, 'expected' => string]; may be empty, to see that
     *     the script works
     * @return array ['status' => 'ok', 'error' => '', 'verdicts' => list of ['fraction' => float, 'message' => string]], or
     *     without verdicts FAILED (error says why, for the teacher) or a status of grader::SANDBOX_FAILURES
     */
    public function check(array $cases): array {
        $fail = fn(string $error, string $status = self::FAILED) => ['status' => $status, 'error' => $error, 'verdicts' => []];
        $mark = random_string(24);
        // A program may print bytes that are not UTF-8.
        $input = json_encode($cases, JSON_INVALID_UTF8_SUBSTITUTE);
        $this->jobe = $this->jobe ?? question_jobe::client_for($this->lang, self::CPUTIME, 0) ?? new jobe();
        $run = $this->jobe->run($this->lang, $this->program(), $mark . "\n" . $input . "\n");
        if (in_array($run['status'], grader::SANDBOX_FAILURES, true)) {
            return $fail(trim((string) $run['stderr']), $run['status']);
        }
        $at = strrpos((string) $run['stdout'], $mark);
        if ($run['status'] !== 'ok' || $at === false) {
            $detail = trim($run['cmpinfo'] . "\n" . $run['stderr']);
            $status = $run['status'] === 'ok' ? '' : get_string('status_' . $run['status'], 'tiny_codelab');
            return $fail(trim($status . "\n" . $detail) ?: get_string('checker_noresult', 'qtype_codelab'));
        }
        $result = json_decode(substr($run['stdout'], $at + strlen($mark)), true);
        if (!is_array($result) || isset($result['error'])) {
            return $fail((string) ($result['error'] ?? get_string('checker_noresult', 'qtype_codelab')));
        }
        $verdicts = $result['verdicts'] ?? null;
        if (!is_array($verdicts) || count($verdicts) !== count($cases)) {
            return $fail(get_string('checker_noresult', 'qtype_codelab'));
        }
        $out = [];
        foreach ($verdicts as $verdict) {
            $out[] = [
                'fraction' => min(1.0, max(0.0, (float) ($verdict['fraction'] ?? 0))),
                'message' => \core_text::substr(trim((string) ($verdict['message'] ?? '')), 0, self::MAX_MESSAGE),
            ];
        }
        return ['status' => 'ok', 'error' => '', 'verdicts' => $out];
    }

    /**
     * Results of the tests with the verdicts of the script in place of the comparison. Only programs that ended well are
     * checked. When the script does not work, every result gets its status, so the teacher grades the answer.
     *
     * @param string $lang language of the question
     * @param array $tests decoded tests
     * @param array $results of grader::run_tests()
     * @return array the results; a checked one also has 'fraction' and 'message'
     */
    public function apply(string $lang, array $tests, array $results): array {
        if (grader::sandbox_failed($results)) {
            return $results;
        }
        $cases = [];
        foreach ($results as $i => $r) {
            if ($r['status'] === 'ok' && isset($tests[$i]) && self::judges($lang, $tests[$i])) {
                $cases[$i] = ['stdin' => $tests[$i]['stdin'], 'actual' => $r['got'], 'expected' => $tests[$i]['expected']];
            }
        }
        if (!$cases) {
            return $results;
        }
        $checked = $this->check(array_values($cases));
        if ($checked['status'] !== 'ok') {
            $failure = ['status' => $checked['status'], 'passed' => false, 'stderr' => $checked['error']];
            return array_map(fn($r) => $failure + $r, $results);
        }
        foreach (array_keys($cases) as $n => $i) {
            // The output file of a test, compared as text, must be right too.
            $wrote = ($tests[$i]['outfile'] ?? '') === '' || !empty($results[$i]['filepassed']);
            $results[$i]['fraction'] = $wrote ? $checked['verdicts'][$n]['fraction'] : 0.0;
            $results[$i]['message'] = $checked['verdicts'][$n]['message'];
            $results[$i]['passed'] = $results[$i]['fraction'] >= self::FULL;
        }
        return $results;
    }

    /**
     * The part of the mark a test gives, as a whole percent that is 0 or 100 only for exactly nothing or everything.
     *
     * @param float $fraction
     * @return int
     */
    public static function percent(float $fraction): int {
        if ($fraction <= 0 || $fraction >= self::FULL) {
            return $fraction <= 0 ? 0 : 100;
        }
        return max(1, min(99, (int) round($fraction * 100)));
    }

    /**
     * The code that calls the script, by language. It reads the mark and the outputs, keeps what the script prints out of
     * the result, and stops at the first verdict that is not a number.
     */
    const HARNESS = [
        'python' => <<<'PYTHON'

def __codelab_run():
    import contextlib, io, json, math, numbers, sys, traceback
    mark = sys.stdin.readline().strip()
    cases = json.loads(sys.stdin.read())
    verdicts = []
    error = None
    try:
        with contextlib.redirect_stdout(io.StringIO()):
            function = globals().get("check")
            if not callable(function):
                raise NameError("the function check(stdin, actual, expected) is missing")
            for case in cases:
                value = function(case["stdin"], case["actual"], case["expected"])
                message = ""
                if isinstance(value, (tuple, list)) and len(value) == 2:
                    value, message = value
                if not isinstance(value, numbers.Real) or not math.isfinite(value):
                    raise TypeError("check must return True, False or a number from 0 to 1, not " + repr(value)[:100])
                message = "" if message is None else str(message)
                verdicts.append({"fraction": min(1.0, max(0.0, float(value))), "message": message[:500]})
    except (Exception, SystemExit) as e:
        lines = [f.lineno for f in traceback.extract_tb(e.__traceback__) if f.filename == __file__ and f.lineno <= __LINES__]
        error = ("line " + str(lines[-1]) + ": " if lines else "") + type(e).__name__ + ": " + str(e)
    print(mark + json.dumps({"error": error[:1000]} if error else {"verdicts": verdicts}))


__codelab_run()
PYTHON
        ,
        'javascript' => <<<'JAVASCRIPT'

;(() => {
    const text = (typeof require === 'function' ? require('fs') : process.getBuiltinModule('fs')).readFileSync(0, 'utf8');
    const at = text.indexOf('\n');
    const write = process.stdout.write.bind(process.stdout);
    process.stdout.write = () => true;
    const show = (value) => { try { return String(JSON.stringify(value)); } catch (e) { return String(value); } };
    let result;
    try {
        if (typeof check !== 'function') {
            throw new ReferenceError('the function check(stdin, actual, expected) is missing');
        }
        result = {verdicts: JSON.parse(text.slice(at + 1)).map((c) => {
            const returned = check(c.stdin, c.actual, c.expected);
            const [value, message] = Array.isArray(returned) && returned.length === 2 ? returned : [returned, ''];
            const number = typeof value === 'boolean' ? Number(value) : value;
            if (typeof number !== 'number' || !Number.isFinite(number)) {
                throw new TypeError('check must return true, false or a number from 0 to 1, not ' + show(value).slice(0, 100));
            }
            return {fraction: Math.min(1, Math.max(0, number)), message: String(message ?? '').slice(0, 500)};
        })};
    } catch (e) {
        const line = /prog\.[a-z]+:(\d+)/.exec(String(e && e.stack))?.[1];
        result = {error: ((Number(line) <= __LINES__ ? 'line ' + line + ': ' : '') + String(e)).slice(0, 1000)};
    }
    write(text.slice(0, at).trim() + JSON.stringify(result) + '\n');
})();
JAVASCRIPT
        ,
    ];
}

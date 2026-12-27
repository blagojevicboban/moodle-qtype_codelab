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

use tiny_codelab\local\interactive;

/**
 * Code quality of a C or C++ answer: a part of the mark is taken for memory errors (the tests run once more with
 * AddressSanitizer and UndefinedBehaviorSanitizer) and for warnings of the compiler (-Wall) in the lines of the student.
 * Both need the CodeLab runner, because Jobe limits the address space that the sanitizers need.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class quality {
    /** Languages that have the checks. */
    const LANGUAGES = ['c', 'cpp'];

    /** Percents a teacher can choose. */
    const PERCENTS = [0, 5, 10, 15, 20, 25, 30, 40, 50, 75, 100];

    /** At most this many warnings are kept. */
    const MAX_WARNINGS = 10;

    /** The checks were done. */
    const DONE = 'ok';

    /** The runner did not answer: the teacher grades the answer. */
    const UNAVAILABLE = 'unavailable';

    /** The runner is older than 0.39.0 and does not list warnings. */
    const OLD = 'old';

    /** Answers of the runner after which nothing is known about the program. */
    const FAILURES = ['error', 'busy', 'notconfigured', 'quota', 'suspended', 'expired'];

    /** Reports of AddressSanitizer about its own limits: the program is not wrong, it needs more memory in safe mode. */
    const LIMITS = '/AddressSanitizer: (?:stack-overflow|allocation-size-too-big|out-of-memory|requested allocation size)/';

    /** @var quality_client|null set by tests */
    public static $client = null;

    /**
     * The checks of a question.
     *
     * @param string $lang
     * @param int $safety percent taken for memory errors, 0 for no check
     * @param int $warnings percent taken for warnings, 0 for no check
     */
    public function __construct(
        /** @var string language */
        protected string $lang,
        /** @var int percent taken for memory errors */
        public readonly int $safety,
        /** @var int percent taken for warnings */
        public readonly int $warnings
    ) {
    }

    /**
     * The checks of a question or of form data, or null when it has none.
     *
     * @param \stdClass|\qtype_codelab_question $question
     * @return self|null
     */
    public static function of($question): ?self {
        $lang = (string) ($question->language ?? '');
        $safety = self::percent($question->safetypenalty ?? 0);
        $warnings = self::percent($question->warningpenalty ?? 0);
        if (!in_array($lang, self::LANGUAGES, true) || !empty($question->predict) || $safety + $warnings === 0) {
            return null;
        }
        return new self($lang, $safety, $warnings);
    }

    /**
     * A percent from 0 to 100.
     *
     * @param mixed $value
     * @return int
     */
    public static function percent($value): int {
        return is_numeric($value) ? max(0, min(100, (int) $value)) : 0;
    }

    /**
     * Whether the site has the runner.
     *
     * @return bool
     */
    public static function available(): bool {
        return self::$client !== null || interactive::url() !== '';
    }

    /**
     * Check an answer.
     *
     * @param \stdClass|\qtype_codelab_question $question code, limits and files
     * @param string $answer
     * @param array $tests the tests to run in safe mode, up to the first report
     * @return array ['status' => DONE, UNAVAILABLE or OLD, 'safety' => null or ['kind', 'line', 'detail'],
     *     'warnings' => [['line', 'text'], ...]]; lines are those of the answer, 0 when not known
     */
    public function check($question, string $answer, array $tests): array {
        $result = ['status' => self::DONE, 'safety' => null, 'warnings' => []];
        $cputime = min((int) ($question->cputime ?? 0), question_jobe::max_cputime());
        $client = self::$client ?? new quality_client($cputime > 0 ? $cputime : null);
        $program = grader::program((string) ($question->prefix ?? ''), $answer, (string) ($question->suffix ?? ''), $this->lang);
        $files = is_array($question->files ?? null) ? $question->files : grader::decode_files((string) ($question->files ?? ''));
        $ask = fn(array $options, string $code, array $tc) => $client->ask(
            $options,
            $this->lang,
            $code,
            (string) ($tc['stdin'] ?? ''),
            $files,
            (string) ($question->compiler ?? ''),
            (string) ($question->std ?? ''),
            grader::args_of($tc)
        );
        if ($this->warnings > 0) {
            // The test code is there only when the hidden code has a place for it.
            $code = str_contains($program, grader::MARKER) ? (string) ($tests[0]['code'] ?? '') : '';
            $code = grader::test_program($this->lang, $program, $code);
            $run = $ask(['warnings' => true], $code, []);
            if (in_array($run['status'], self::FAILURES, true)) {
                return ['status' => self::UNAVAILABLE] + $result;
            }
            if ($run['status'] === 'ok' && !is_string($run['warnings'] ?? null)) {
                return ['status' => self::OLD] + $result;
            }
            $result['warnings'] = self::parse_warnings((string) ($run['warnings'] ?? ''), self::lines($code, $answer));
        }
        foreach ($this->safety > 0 ? $tests : [] as $tc) {
            $code = grader::test_program($this->lang, $program, (string) ($tc['code'] ?? ''));
            $run = $ask(['sanitize' => true], $code, $tc);
            if (in_array($run['status'], self::FAILURES, true)) {
                return ['status' => self::UNAVAILABLE] + $result;
            }
            $result['safety'] = self::parse_report((string) ($run['stderr'] ?? ''), self::lines($code, $answer));
            if ($result['safety']) {
                // The detail may tell something about the input of a hidden test.
                if (!empty($tc['hidden']) && $result['safety']['kind'] === 'index_oob') {
                    $result['safety'] = ['kind' => 'buffer_overflow', 'detail' => ''] + $result['safety'];
                }
                break;
            }
        }
        return $result;
    }

    /**
     * Where the answer is in the program that is run.
     *
     * @param string $program
     * @param string $answer
     * @return int[] number of lines before the answer, and number of its lines
     */
    public static function lines(string $program, string $answer): array {
        $answer = rtrim(grader::unix($answer), "\n");
        $at = strpos($program, $answer);
        return [$at === false ? 0 : substr_count($program, "\n", 0, $at), substr_count($answer, "\n") + 1];
    }

    /**
     * The warnings of the compiler in the lines of the student.
     *
     * @param string $output
     * @param int[] $lines see lines()
     * @return array list of ['line', 'text']
     */
    public static function parse_warnings(string $output, array $lines): array {
        [$before, $count] = $lines;
        preg_match_all('/^(?:\S*\/)?prog\.(?:c|cpp):(\d+):\d+: warning: (.+)$/m', $output, $all, PREG_SET_ORDER);
        $out = [];
        foreach ($all as $m) {
            $line = (int) $m[1] - $before;
            $item = ['line' => $line, 'text' => trim($m[2])];
            if ($line >= 1 && $line <= $count && !in_array($item, $out, true) && count($out) < self::MAX_WARNINGS) {
                $out[] = $item;
            }
        }
        return $out;
    }

    /**
     * What a sanitizer reported (as tiny_codelab/sanitizer-lazy does in the browser).
     *
     * @param string $stderr
     * @param int[] $lines see lines()
     * @return array|null ['kind', 'line', 'detail'], null without a report
     */
    public static function parse_report(string $stderr, array $lines): ?array {
        $isreport = preg_match('/ERROR: AddressSanitizer:|^\S*prog\.(?:c|cpp):\d+:\d+: runtime error:/m', $stderr);
        if (!$isreport || preg_match(self::LIMITS, $stderr)) {
            return null;
        }
        // The first place in the lines of the student.
        [$before, $count] = $lines;
        preg_match_all('/prog\.(?:c|cpp):(\d+)/', $stderr, $all);
        $own = array_filter(array_map(fn($n) => (int) $n - $before, $all[1]), fn($n) => $n >= 1 && $n <= $count);
        $line = $own ? reset($own) : 0;
        if (preg_match("/runtime error: index (-?\\d+) out of bounds for type '([^']+)'/", $stderr, $m)) {
            return ['kind' => 'index_oob', 'line' => $line, 'detail' => "{$m[1]} ({$m[2]})"];
        }
        $kinds = [
            'buffer_overflow' => '/(?:stack|heap|global)-buffer-(?:over|under)flow/',
            'use_after_free' => '/heap-use-after-free|stack-use-after-(?:return|scope)/',
            'null_pointer' => '/runtime error:.*null pointer|AddressSanitizer: SEGV/',
            'int_overflow' => '/runtime error: signed integer overflow/',
            'div_zero' => '/runtime error: division by zero|AddressSanitizer: FPE/',
        ];
        foreach ($kinds as $kind => $pattern) {
            if (preg_match($pattern, $stderr)) {
                return ['kind' => $kind, 'line' => $line, 'detail' => ''];
            }
        }
        return ['kind' => 'other', 'line' => $line, 'detail' => ''];
    }

    /**
     * Percent of the mark that is taken.
     *
     * @param array $result of check()
     * @return int
     */
    public function deduction(array $result): int {
        return min(100, ($result['safety'] ? $this->safety : 0) + ($result['warnings'] ? $this->warnings : 0));
    }

    /**
     * What was found, for the student.
     *
     * @param array $result of check()
     * @return string[] plain text
     */
    public static function messages(array $result): array {
        $out = [];
        if ($result['safety']) {
            $a = (object) ['line' => $result['safety']['line'] ?: '?', 'detail' => $result['safety']['detail']];
            $out[] = $result['safety']['kind'] === 'other'
                ? get_string('quality_other', 'qtype_codelab', $a->line)
                : get_string('san_' . $result['safety']['kind'], 'tiny_codelab', $a);
        }
        foreach ($result['warnings'] as $warning) {
            $out[] = get_string('quality_warning', 'qtype_codelab', (object) $warning);
        }
        return $out;
    }
}

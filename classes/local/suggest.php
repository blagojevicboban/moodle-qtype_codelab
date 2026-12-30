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

/**
 * Tests for the teacher in the question form: inputs of edge cases suggested by the AI of the site (only the inputs:
 * the expected outputs come from runs of the model solution), and random inputs made by a short generator in Python
 * to check the model solution itself. Only the question text and the teacher's code are used, no data of students.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class suggest {
    /** Most inputs taken from the AI. */
    const MAX_SUGGESTIONS = 8;

    /** Longest input, in bytes. */
    const MAX_INPUT = 2000;

    /** Most inputs of the generator. */
    const MAX_RANDOM = 30;

    /** Inputs of the generator by default. */
    const RANDOM = 20;

    /**
     * Whether the AI of the site can suggest tests here.
     *
     * @param \context $context
     * @return bool
     */
    public static function available(\context $context): bool {
        if (!class_exists('\core_ai\manager') || !isloggedin() || isguestuser()) {
            return false;
        }
        try {
            $manager = \core\di::get(\core_ai\manager::class);
            if (!$manager->is_action_available(\core_ai\aiactions\generate_text::class)) {
                return false;
            }
            if (method_exists($manager, 'is_action_enabled_in_context')) {
                return $manager->is_action_enabled_in_context($context, \core_ai\aiactions\generate_text::class);
            }
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * The prompt: the task and the model solution, asking for inputs of edge cases only, as JSON.
     *
     * @param string $language name of the programming language
     * @param string $problem the question text (HTML is reduced to text)
     * @param string $solution the model solution
     * @return string
     */
    public static function prompt(string $language, string $problem, string $solution): string {
        $text = trim(html_entity_decode(strip_tags($problem), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        return "You help a teacher test a programming task in {$language}. The program reads its input from standard "
            . "input.\n\nTask:\n" . \core_text::substr($text, 0, 4000) . "\n\nModel solution:\n"
            . \core_text::substr($solution, 0, 8000) . "\n\nSuggest 5 to 8 inputs for edge cases that a student's "
            . "program could get wrong, for example the smallest and the largest allowed values, zero, negative numbers, "
            . "an empty list, one element, equal elements, repeated values. Each input must be valid for the task as it "
            . "is described. Do not give the expected output.\n\nAnswer only with a JSON array, nothing else: "
            . "[{\"stdin\": \"the exact input, lines separated by \\n\", \"why\": \"a few words on the case\"}]";
    }

    /**
     * The inputs in the answer of the AI: a JSON array of {stdin, why}, also inside a code fence or other text.
     *
     * @param string $answer
     * @return array list of ['stdin' => string, 'why' => string]
     */
    public static function parse(string $answer): array {
        $start = strpos($answer, '[');
        $end = strrpos($answer, ']');
        if ($start === false || $end === false || $end < $start) {
            return [];
        }
        $list = json_decode(substr($answer, $start, $end - $start + 1), true);
        $out = [];
        $seen = [];
        foreach (is_array($list) ? $list : [] as $item) {
            if (count($out) >= self::MAX_SUGGESTIONS || !is_array($item) || !is_string($item['stdin'] ?? null)) {
                continue;
            }
            $stdin = grader::unix($item['stdin']);
            if (strlen($stdin) > self::MAX_INPUT || isset($seen[$stdin])) {
                continue;
            }
            $seen[$stdin] = true;
            $why = is_string($item['why'] ?? null) ? \core_text::substr(trim($item['why']), 0, 200) : '';
            $out[] = ['stdin' => $stdin === '' || substr($stdin, -1) === "\n" ? $stdin : $stdin . "\n", 'why' => $why];
        }
        return $out;
    }

    /**
     * The Python program that runs a generator of inputs count times, each with its own seed, and prints each input as
     * a JSON string on one line. The teacher's code prints one input (it may use random).
     *
     * @param string $generator
     * @param int $count
     * @return string
     */
    public static function generator_program(string $generator, int $count): string {
        $body = '';
        foreach (explode("\n", rtrim(grader::unix($generator))) as $line) {
            $body .= '    ' . $line . "\n";
        }
        return "import contextlib, io, json, random\n\n"
            . "def __codelab_generate():\n" . $body . "    pass\n\n"
            . "for __codelab_i in range(" . max(1, min(self::MAX_RANDOM, $count)) . "):\n"
            . "    random.seed(__codelab_i + 1)\n"
            . "    __codelab_out = io.StringIO()\n"
            . "    with contextlib.redirect_stdout(__codelab_out):\n"
            . "        __codelab_generate()\n"
            . "    print(json.dumps(__codelab_out.getvalue()))\n";
    }

    /**
     * The inputs printed by generator_program().
     *
     * @param string $stdout
     * @return string[]
     */
    public static function generated(string $stdout): array {
        $out = [];
        foreach (explode("\n", trim(grader::unix($stdout))) as $line) {
            $value = json_decode($line, true);
            if (is_string($value) && strlen($value) <= self::MAX_INPUT && count($out) < self::MAX_RANDOM) {
                $out[] = $value;
            }
        }
        return $out;
    }

    /**
     * Run the model solution on inputs: the output of each, or why it failed.
     *
     * @param \stdClass $q language, solution, prefix, suffix, files (list), compiler, std, dbsetup, values (of the parameters of
     *     the question, put in place of their marks)
     * @param string[] $inputs
     * @param grader|null $grader
     * @return array list of ['stdin', 'expected', 'status', 'error']
     */
    public static function run_solution(\stdClass $q, array $inputs, ?grader $grader = null): array {
        $lang = (string) $q->language;
        $tests = array_map(fn($stdin) => ['stdin' => $stdin, 'expected' => '', 'code' => '', 'hidden' => true,
            'weight' => 1.0, 'setup' => '', 'statecheck' => false], $inputs);
        $values = $q->values ?? [];
        $program = grader::program((string) $q->prefix, (string) $q->solution, (string) $q->suffix, $lang);
        $program = params::apply($program, $values);
        $tests = grader::with_database($lang, $tests, (string) ($q->dbsetup ?? ''));
        $tests = params::apply_tests($tests, $values);
        $grader = $grader ?? new grader(question_jobe::client_for($lang, 0, 0, grader::needs_database($lang, $tests)));
        $results = $grader->run_tests(
            $lang,
            $program,
            $tests,
            'spaces',
            grader::TOLERANCE,
            params::apply_files($q->files ?? [], $values),
            (string) ($q->compiler ?? ''),
            (string) ($q->std ?? '')
        );
        $out = [];
        foreach ($inputs as $i => $stdin) {
            $r = $results[$i] ?? ['status' => 'error', 'got' => '', 'cmpinfo' => '', 'stderr' => ''];
            $out[] = ['stdin' => $stdin, 'expected' => (string) $r['got'], 'status' => (string) $r['status'],
                'error' => \core_text::substr(trim($r['cmpinfo'] . "\n" . $r['stderr']), 0, 1000)];
        }
        return $out;
    }
}

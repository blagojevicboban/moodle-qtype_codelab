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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/type/codelab/question.php');

/**
 * Tests of the code quality of C and C++ answers.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\local\quality
 * @covers     \qtype_codelab_question
 */
final class quality_test extends \advanced_testcase {
    /** Report of UndefinedBehaviorSanitizer for line 4 of the program. */
    const REPORT = "prog.c:4:9: runtime error: index 5 out of bounds for type 'int [5]'\n    #0 0x1 in f /box/prog.c:4\n";

    protected function tearDown(): void {
        quality::$client = null;
        parent::tearDown();
    }

    /**
     * A runner that answers without a server and keeps what it was asked.
     *
     * @param callable $answer gets options and program
     * @return quality_client with $asked
     */
    protected function runner(callable $answer): quality_client {
        return quality::$client = new class ($answer) extends quality_client {
            /** @var callable */
            private $answer;
            /** @var array what was asked */
            public $asked = [];

            /**
             * Fake client.
             *
             * @param callable $answer
             */
            public function __construct(callable $answer) {
                $this->answer = $answer;
            }

            /**
             * Answer without a server.
             *
             * @param array $options
             * @param string $lang
             * @param string $code
             * @param string $stdin
             * @param array $files
             * @param string $compiler
             * @param string $std
             * @param array $args
             * @return array
             */
            public function ask(
                array $options,
                string $lang,
                string $code,
                string $stdin = '',
                array $files = [],
                string $compiler = '',
                string $std = '',
                array $args = []
            ): array {
                $this->asked[] = [key($options), $code, $stdin];
                return ($this->answer)($options, $code, $stdin);
            }
        };
    }

    /**
     * A question whose tests pass for a part of the weight.
     *
     * @param float $share part of the first test that is right
     * @param array $fields
     * @return \qtype_codelab_question
     */
    protected function question(float $share = 1.0, array $fields = []): \qtype_codelab_question {
        $question = new class extends \qtype_codelab_question {
            /** @var float */
            public $share = 1.0;

            /**
             * Results without a server.
             *
             * @param array $response
             * @return array
             */
            public function test_results(array $response): array {
                return array_map(fn() => ['status' => 'ok', 'passed' => $this->share >= 1, 'fraction' => $this->share,
                    'got' => '', 'cmpinfo' => '', 'stderr' => ''], $this->tests);
            }
        };
        \test_question_maker::initialise_a_question($question);
        $question->qtype = \question_bank::get_qtype('codelab');
        $question->tests = grader::decode_tests('[{"stdin": "1", "expected": "1"}, {"stdin": "2", "hidden": true}]');
        $question->share = $share;
        $fields += ['language' => 'c', 'prefix' => "#include <stdio.h>\n", 'safetypenalty' => 20, 'warningpenalty' => 10];
        foreach ($fields as $field => $value) {
            $question->$field = $value;
        }
        return $question;
    }

    public function test_of(): void {
        $this->assertNull(quality::of((object) ['language' => 'c']));
        $this->assertNull(quality::of((object) ['language' => 'python', 'safetypenalty' => 10]));
        $this->assertNull(quality::of((object) ['language' => 'c', 'safetypenalty' => 10, 'predict' => 1]));
        $quality = quality::of((object) ['language' => 'cpp', 'safetypenalty' => '10', 'warningpenalty' => 500]);
        $this->assertSame([10, 100], [$quality->safety, $quality->warnings]);
    }

    public function test_parse_warnings(): void {
        $output = "prog.c: In function 'f':\nprog.c:1:5: warning: in the hidden code [-Wx]\n"
            . "prog.c:3:9: warning: unused variable 'n' [-Wunused-variable]\n    3 |     int n;\n"
            . "prog.c:3:9: warning: unused variable 'n' [-Wunused-variable]\nprog.c:9:1: warning: after it [-Wx]\n"
            . "/box/other.c:3:1: warning: another file [-Wx]\n";
        $this->assertSame(
            [['line' => 2, 'text' => "unused variable 'n' [-Wunused-variable]"]],
            quality::parse_warnings($output, [1, 4])
        );
    }

    /**
     * Reports of the sanitizers.
     *
     * @return array
     */
    public static function reports(): array {
        $asan = fn($what) => "=1==ERROR: AddressSanitizer: $what on address 0x1\n    #0 0x1 in strcpy (/lib/libasan.so)\n"
            . "    #1 0x2 in help /box/prog.c:1\n    #2 0x3 in main /box/prog.c:5\n";
        return [
            'index' => [self::REPORT, ['kind' => 'index_oob', 'line' => 3, 'detail' => '5 (int [5])']],
            'overflow of a buffer' => [$asan('heap-buffer-overflow'), ['kind' => 'buffer_overflow', 'line' => 4, 'detail' => '']],
            'freed' => [$asan('heap-use-after-free'), ['kind' => 'use_after_free', 'line' => 4, 'detail' => '']],
            'freed twice' => [$asan('attempting double-free'), ['kind' => 'other', 'line' => 4, 'detail' => '']],
            'hidden code only' => ["prog.c:1:2: runtime error: division by zero\n",
                ['kind' => 'div_zero', 'line' => 0, 'detail' => '']],
            'deep recursion' => [$asan('stack-overflow'), null],
            'too much memory' => [$asan('requested allocation size 0x1 exceeds maximum'), null],
            'message of the program' => ["runtime error: my own text\n", null],
            'nothing' => ['', null],
        ];
    }

    /**
     * A report becomes a kind and a line of the answer.
     *
     * @dataProvider reports
     * @param string $stderr
     * @param array|null $expected
     */
    public function test_parse_report(string $stderr, ?array $expected): void {
        $this->assertSame($expected, quality::parse_report($stderr, [1, 5]));
    }

    public function test_deductions(): void {
        $this->resetAfterTest();
        $response = ['answer' => "int main(void) {\n    int n;\n}"];
        $clean = fn($options) => ['status' => 'ok', 'stderr' => '', 'warnings' => ''];
        $warning = "prog.c:3:9: warning: unused variable 'n' [-Wunused-variable]\n";

        $runner = $this->runner($clean);
        $question = $this->question();
        $this->assertSame(1.0, (float) $question->grade_response($response)[0]);
        $this->assertSame(['warnings', 'sanitize', 'sanitize'], array_column($runner->asked, 0));
        $this->assertSame(['', '1', '2'], array_column($runner->asked, 2));
        // The result is kept for the review.
        $this->assertSame([], quality::messages($this->question()->quality_result($response)));
        $this->assertCount(3, $runner->asked);

        // Both, on tests that are half right; the first report ends the check.
        $response['answer'] .= "\n";
        $response['answer'] = str_replace('n;', 'n; // 1', $response['answer']);
        $runner = $this->runner(fn($options) => ['status' => 'ok', 'stderr' => isset($options['sanitize']) ? self::REPORT : '',
            'warnings' => $warning]);
        $this->assertSame(0.35, (float) $this->question(0.5)->grade_response($response)[0]);
        $this->assertCount(2, $runner->asked);
        $messages = quality::messages($this->question()->quality_result($response));
        $this->assertStringContainsString('5 (int [5])', $messages[0]);
        $this->assertSame("Line 2: unused variable 'n' [-Wunused-variable]", $messages[1]);

        // The report of a hidden test says nothing about its input.
        $response['answer'] .= '// 2';
        $this->runner(fn($options, $code, $stdin) => ['status' => 'ok', 'stderr' => $stdin === '2' ? self::REPORT : '',
            'warnings' => '']);
        $question = $this->question();
        $this->assertSame(0.8, (float) $question->grade_response($response)[0]);
        $this->assertStringNotContainsString('int [5]', quality::messages($question->quality_result($response))[0]);

        // Nothing passed: nothing is run.
        $runner = $this->runner($clean);
        $this->assertSame(0.0, (float) $this->question(0.0)->grade_response($response)[0]);
        $this->assertSame([], $runner->asked);
    }

    public function test_a_runner_that_cannot_check(): void {
        $this->resetAfterTest();
        $response = ['answer' => 'int main(void) { return 0; }'];
        foreach ([['status' => 'busy'], ['status' => 'ok', 'stderr' => '']] as $answer) {
            $this->runner(fn() => $answer);
            $question = $this->question();
            $this->assertSame([0, \question_state::$needsgrading], $question->grade_response($response));
            \qtype_codelab_question::$checkrequested = true;
            $this->assertFalse($question->is_complete_response($response));
            \qtype_codelab_question::$checkrequested = null;
        }
        $this->assertSame(quality::OLD, $question->quality_result($response)['status']);
        // Without the checks the runner is not needed.
        $question = $this->question(1.0, ['safetypenalty' => 0, 'warningpenalty' => 0]);
        $this->assertSame(1.0, (float) $question->grade_response($response)[0]);
    }

    public function test_solution_in_the_check_of_the_bank(): void {
        $this->resetAfterTest();
        $this->runner(fn() => ['status' => 'ok', 'stderr' => '', 'warnings' => "prog.c:2:5: warning: bad [-Wx]\n"]);
        $check = bulk_checker::check($this->question(1.0, ['solution' => 'int main(void) { return 0; }']));
        $this->assertSame(['failed', 'Line 1: bad [-Wx]'], [$check['status'], $check['detail']]);
    }
}

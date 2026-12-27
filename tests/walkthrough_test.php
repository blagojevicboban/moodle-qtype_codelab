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

namespace qtype_codelab;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/type/codelab/question.php');

/**
 * Walks a CodeLab question through the behaviours with a Check button: the penalty per try, and a failure of Jobe
 * during Check that must not use a try. Jobe is replaced by fixed results.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab_question
 */
final class walkthrough_test extends \qbehaviour_walkthrough_test_base {
    /** The right program. */
    const RIGHT = "print(2 * int(input()))\n";
    /** A program that passes no test. */
    const WRONG = "print(int(input()))\n";
    /** A program Jobe cannot run while it is down. */
    const DOWN = "print('down')\n";

    #[\Override]
    protected function tearDown(): void {
        \qtype_codelab_question::$checkrequested = null;
        parent::tearDown();
    }

    /**
     * A Python question with two tests, a penalty of 10 % and two hints (three tries in Interactive mode). Its results
     * do not come from Jobe: the right program passes, the wrong one fails, and DOWN gets a busy Jobe.
     *
     * @return \qtype_codelab_question
     */
    protected function make_question(): \qtype_codelab_question {
        $q = new class extends \qtype_codelab_question {
            /** @var int how many times the program was sent to Jobe */
            public $runs = 0;
            /** @var float|null seconds of each run, as the CodeLab runner reports them; null as from Jobe */
            public $time = null;
            /** @var array more fields of each result, for example of an output file */
            public $extra = [];

            /**
             * Fixed results instead of a run on Jobe.
             *
             * @param array $response
             * @return array
             */
            public function test_results(array $response): array {
                $answer = (string) ($response['answer'] ?? '');
                if (trim($answer) === '') {
                    return [];
                }
                $key = sha1($answer);
                if (!isset($this->resultcache[$key])) {
                    $this->runs++;
                    $result = [
                        'status' => $answer === walkthrough_test::DOWN ? 'busy' : 'ok',
                        'passed' => $answer === walkthrough_test::RIGHT,
                        // The wrong program prints the number itself; a space at the end shows as a dot.
                        'got' => $answer === walkthrough_test::WRONG ? "2 \n" : '', 'cmpinfo' => '', 'stderr' => '',
                        'time' => $this->time,
                    ];
                    $this->resultcache[$key] = array_fill(0, count($this->tests), $this->extra + $result);
                }
                return \qtype_codelab\local\grader::apply_time_limit($this->resultcache[$key], (float) $this->timelimit);
            }
        };
        \test_question_maker::initialise_a_question($q);
        $q->qtype = \question_bank::get_qtype('codelab');
        $q->name = 'Twice';
        $q->questiontext = 'Print twice the number.';
        $q->language = 'python';
        $q->solution = self::RIGHT;
        $q->penalty = 0.1;
        $q->hints = [
            new \question_hint(1, 'Read the number with input().', FORMAT_HTML),
            new \question_hint(2, 'Multiply it by 2.', FORMAT_HTML),
        ];
        $q->tests = [
            ['stdin' => '2', 'expected' => '4', 'hidden' => false, 'weight' => 1],
            ['stdin' => '5', 'expected' => '10', 'hidden' => true, 'weight' => 1],
        ];
        return $q;
    }

    /**
     * Check an answer, as the Check button does.
     *
     * @param string $answer
     */
    protected function check(string $answer): void {
        \qtype_codelab_question::$checkrequested = true;
        $this->process_submission(['answer' => $answer, '-submit' => 1]);
        \qtype_codelab_question::$checkrequested = false;
    }

    public function test_find_the_bug(): void {
        $q = $this->make_question();
        // The template has the bug on its second line; the right program passes the tests.
        $q->template = "n = int(input())\nprint(int(n))\n";
        $q->findbug = true;
        $q->bugline = 2;
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        // The lines of the template are offered as radio buttons.
        $this->check_output_contains_selectable_radios();
        // The right line and the right program: the whole mark.
        $this->process_submission(['answer' => self::RIGHT, 'bugline' => 2]);
        $this->quba->finish_all_questions();
        $this->check_current_mark(1);
        $this->render();
        $this->assertStringContainsString(get_string('findbug_lineright', 'qtype_codelab'), $this->currentoutput);
    }

    public function test_find_the_bug_wrong_line_and_missing_line(): void {
        $q = $this->make_question();
        $q->template = "n = int(input())\nprint(int(n))\n";
        $q->findbug = true;
        $q->bugline = 2;
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        // Without the line the answer is not complete, with the message of the question.
        $this->process_submission(['answer' => self::RIGHT]);
        $this->assertSame(
            get_string('findbug_noline', 'qtype_codelab'),
            $this->quba->get_question_attempt($this->slot)->get_question()->get_validation_error(['answer' => self::RIGHT])
        );
        // A wrong line: only the fix counts.
        $this->process_submission(['answer' => self::RIGHT, 'bugline' => 1]);
        $this->quba->finish_all_questions();
        $this->check_current_mark(0.5);
    }

    /**
     * The attempt page offers the lines of the template as radio buttons.
     */
    protected function check_output_contains_selectable_radios(): void {
        $this->render();
        $this->assertMatchesRegularExpression('/type="radio"[^>]*name="[^"]*_bugline"[^>]*value="1"/', $this->currentoutput);
        $this->assertMatchesRegularExpression('/type="radio"[^>]*name="[^"]*_bugline"[^>]*value="2"/', $this->currentoutput);
        $this->assertStringContainsString('print(int(n))', $this->currentoutput);
    }

    public function test_interactive_penalty(): void {
        $this->start_attempt_at_question($this->make_question(), 'interactive', 1);
        $this->check(self::WRONG);
        $this->check_current_state(\question_state::$todo);
        $this->assertEquals(2, $this->quba->get_question_attempt($this->slot)->get_last_behaviour_var('_triesleft'));
        $this->process_submission(['-tryagain' => 1]);
        $this->check(self::RIGHT);
        $this->check_current_state(\question_state::$gradedright);
        $this->check_current_mark(0.9);
    }

    public function test_adaptive_penalty(): void {
        $this->start_attempt_at_question($this->make_question(), 'adaptive', 1);
        $this->check(self::WRONG);
        $this->check_current_state(\question_state::$todo);
        $this->check_current_mark(0);
        $this->check(self::RIGHT);
        $this->check_current_state(\question_state::$complete);
        $this->check_current_mark(0.9);
        $this->finish();
        $this->check_current_state(\question_state::$gradedright);
        $this->check_current_mark(0.9);
    }

    public function test_interactive_jobe_down_keeps_the_try(): void {
        $q = $this->make_question();
        $this->start_attempt_at_question($q, 'interactive', 1);
        $this->check(self::DOWN);
        $this->check_current_state(\question_state::$invalid);
        $this->assertEquals(3, $this->quba->get_question_attempt($this->slot)->get_last_behaviour_var('_triesleft'));
        $this->assertSame(1, $q->runs);
        $this->render();
        $this->assertStringContainsString(get_string('checkfailed', 'qtype_codelab'), $this->currentoutput);
        // Jobe works again: the first real try has no penalty.
        $this->check(self::RIGHT);
        $this->check_current_state(\question_state::$gradedright);
        $this->check_current_mark(1);
    }

    public function test_adaptive_jobe_down_keeps_the_try(): void {
        $this->start_attempt_at_question($this->make_question(), 'adaptive', 1);
        $this->check(self::DOWN);
        $this->check_current_state(\question_state::$invalid);
        $this->check(self::RIGHT);
        $this->check_current_mark(1);
    }

    public function test_jobe_down_at_the_end_waits_for_the_teacher(): void {
        $this->start_attempt_at_question($this->make_question(), 'interactive', 1);
        $this->process_submission(['answer' => self::DOWN]);
        $this->finish();
        $this->check_current_state(\question_state::$needsgrading);
    }

    public function test_deferred_save_does_not_run_jobe(): void {
        $q = $this->make_question();
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        $this->process_submission(['answer' => self::WRONG]);
        $this->process_submission(['answer' => self::RIGHT]);
        $this->check_current_state(\question_state::$complete);
        $this->assertSame(0, $q->runs);
        $this->finish();
        $this->check_current_state(\question_state::$gradedright);
        $this->assertSame(1, $q->runs);
    }

    public function test_feedback_marks_the_line_that_differs(): void {
        $this->start_attempt_at_question($this->make_question(), 'deferredfeedback', 1);
        $this->process_submission(['answer' => self::WRONG]);
        $this->finish();
        $this->check_current_state(\question_state::$gradedwrong);
        $this->render();
        // The visible test: expected 4, got 2 with a space and a new line at the end; the line is marked in both outputs.
        $this->assertSame(2, substr_count($this->currentoutput, 'qtype_codelab-line-diff'));
        $this->assertStringContainsString('qtype_codelab-line-diff">4</span>', $this->currentoutput);
        $this->assertStringContainsString("qtype_codelab-line-diff\">2\u{00B7}\u{21B5}</span>", $this->currentoutput);
    }

    public function test_feedback_of_function_tests_has_no_input_columns(): void {
        $q = $this->make_question();
        $q->tests = [['stdin' => '', 'expected' => '', 'code' => 'assert_eq(twice(2), 4)', 'hidden' => false, 'weight' => 1]];
        $q->extra = ['status' => 'runtime', 'passed' => false, 'got' => '', 'stderr' => "FAIL: expected 4, got 2\n"];
        $this->start_attempt_at_question($q, 'adaptive', 1);
        $this->check(self::WRONG);
        $this->render();
        $this->assertStringContainsString('assert_eq(twice(2), 4)', $this->currentoutput);
        $this->assertStringContainsString('FAIL: expected 4, got 2', $this->currentoutput);
        $this->assertStringNotContainsString(get_string('testexpected', 'qtype_codelab'), $this->currentoutput);
    }

    public function test_feedback_shows_the_output_file(): void {
        $q = $this->make_question();
        $q->tests[0] += ['outfile' => 'out.csv', 'outexpected' => 'total,4'];
        $q->extra = ['passed' => false, 'file' => 'total,5', 'filepassed' => false];
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        $this->process_submission(['answer' => self::RIGHT]);
        $this->finish();
        $this->render();
        $this->assertStringContainsString(get_string('outfilename', 'qtype_codelab', 'out.csv'), $this->currentoutput);
        $this->assertStringContainsString('qtype_codelab-line-diff">total,4</span>', $this->currentoutput);
        $this->assertStringContainsString('qtype_codelab-line-diff">total,5</span>', $this->currentoutput);
    }

    public function test_feedback_says_that_the_output_file_is_missing(): void {
        $q = $this->make_question();
        $q->tests[0] += ['outfile' => 'out.csv', 'outexpected' => 'total,4'];
        $q->extra = ['passed' => false, 'file' => null, 'filepassed' => false];
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        $this->process_submission(['answer' => self::RIGHT]);
        $this->finish();
        $this->render();
        $this->assertStringContainsString(get_string('outfilemissing', 'qtype_codelab', 'out.csv'), $this->currentoutput);
    }

    public function test_time_limit_fails_a_right_but_slow_answer(): void {
        $q = $this->make_question();
        $q->time = 1.5;
        $q->timelimit = 1.0;
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        $this->process_submission(['answer' => self::RIGHT]);
        $this->finish();
        $this->check_current_state(\question_state::$gradedwrong);
        $this->render();
        // The time of the visible test and why it failed.
        $this->assertStringContainsString(get_string('testtime', 'qtype_codelab', format_float(1.5, 2)), $this->currentoutput);
        $slow = get_string('tooslow', 'qtype_codelab', ['time' => format_float(1.5, 2), 'limit' => '1']);
        $this->assertStringContainsString(s($slow), $this->currentoutput);
    }

    public function test_time_limit_has_no_effect_without_times(): void {
        $q = $this->make_question();
        $q->timelimit = 0.1;
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        $this->process_submission(['answer' => self::RIGHT]);
        $this->finish();
        $this->check_current_state(\question_state::$gradedright);
        $this->render();
        $this->assertStringNotContainsString('qtype_codelab-time', $this->currentoutput);
    }

    public function test_partial_mark_for_the_order(): void {
        $q = $this->make_question();
        $q->parsons = true;
        $q->ordercheck = \qtype_codelab\local\order::PARTIAL;
        $q->solution = "a = 1\nb = 2\nprint(a + b)\n";
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        // The tests fail (only RIGHT passes them); 2 of the 3 lines are in their place: half of 2/3 of the mark.
        $this->process_submission(['answer' => "b = 2\na = 1\nprint(a + b)\n"]);
        $this->finish();
        $this->check_current_state(\question_state::$gradedpartial);
        $this->check_current_mark(1 / 3);
    }

    public function test_no_mark_for_the_order_without_the_option(): void {
        $q = $this->make_question();
        $q->parsons = true;
        $q->ordercheck = \qtype_codelab\local\order::ON;
        $q->solution = "a = 1\nb = 2\nprint(a + b)\n";
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        $this->process_submission(['answer' => "b = 2\na = 1\nprint(a + b)\n"]);
        $this->finish();
        $this->check_current_state(\question_state::$gradedwrong);
    }

    /**
     * A question with two places to write; the right program is RIGHT between given lines.
     *
     * @return \qtype_codelab_question
     */
    protected function make_blanks_question(): \qtype_codelab_question {
        $q = $this->make_question();
        $q->blanks = "# start\n{{BLANK}}\nprint(n)\n{{BLANK}}";
        $q->template = \qtype_codelab\local\blanks::start($q->blanks);
        return $q;
    }

    public function test_blanks_show_the_program_and_its_places(): void {
        $this->start_attempt_at_question($this->make_blanks_question(), 'deferredfeedback', 1);
        $this->render();
        $this->assertStringContainsString("# start\n\nprint(n)\n</textarea>", $this->currentoutput);
        $this->assertStringContainsString(get_string('blanks_instruction', 'qtype_codelab'), $this->currentoutput);
        $this->assertMatchesRegularExpression('/type="hidden" name="[^"]*_blanks"/', $this->currentoutput);
    }

    public function test_blanks_need_code_in_every_place(): void {
        $this->start_attempt_at_question($this->make_blanks_question(), 'deferredfeedback', 1);
        $this->process_submission(['answer' => "# start\nn = 1\nprint(n)\n", 'blanks' => '1,1']);
        $this->check_current_state(\question_state::$invalid);
        $this->render();
        $this->assertStringContainsString(get_string('blanks_unfilled', 'qtype_codelab'), $this->currentoutput);
        // The attempt ends: the answer is graded by the tests, which it does not pass.
        $this->finish();
        $this->check_current_state(\question_state::$gradedwrong);
    }

    public function test_blanks_given_code_alone_is_no_answer(): void {
        $this->start_attempt_at_question($this->make_blanks_question(), 'deferredfeedback', 1);
        $this->process_submission(['answer' => "# start\n\nprint(n)\n", 'blanks' => '1,1']);
        $this->finish();
        $this->check_current_state(\question_state::$gaveup);
    }

    public function test_blanks_changed_given_code_is_graded_by_the_teacher(): void {
        $q = $this->make_blanks_question();
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        $this->process_submission(['answer' => self::RIGHT]);
        $this->check_current_state(\question_state::$invalid);
        $this->finish();
        $this->check_current_state(\question_state::$needsgrading);
        $this->render();
        $this->assertStringContainsString(get_string('blanks_changed', 'qtype_codelab'), $this->currentoutput);
        // The program with the changed given code was not run.
        $this->assertSame(0, $q->runs);
    }

    public function test_blanks_right_answer(): void {
        $q = $this->make_blanks_question();
        $q->blanks = "{{BLANK}}\n";
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        $this->process_submission(['answer' => self::RIGHT, 'blanks' => '2']);
        $this->check_current_state(\question_state::$complete);
        $this->finish();
        $this->check_current_state(\question_state::$gradedright);
    }

    public function test_blanks_rules_look_only_at_the_places(): void {
        $q = $this->make_blanks_question();
        $q->rules = '{"forbid":["print"],"require":[],"penalty":100}';
        $this->assertSame("n = 1\nn", $q->own_code(['answer' => "# start\nn = 1\nprint(n)\nn"]));
        $q->blanks = '';
        $this->assertStringContainsString('print', $q->own_code(['answer' => "# start\nn = 1\nprint(n)\nn"]));
    }

    public function test_answer_that_starts_with_an_empty_line_keeps_it(): void {
        $q = $this->make_question();
        $this->start_attempt_at_question($q, 'deferredfeedback', 1);
        $this->process_submission(['answer' => "\nx = 1"]);
        $this->render();
        $this->assertStringContainsString(">\n\nx = 1</textarea>", $this->currentoutput);
    }
}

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

/**
 * Static code constraints (forbidden / required tokens and optional grade penalty) for CodeLab questions.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_codelab;

use qtype_codelab\local\grader;
use qtype_codelab\local\predict_question;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/type/codelab/questiontype.php');

/**
 * Predict the output: saving, grading and the review.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\local\predict_question
 * @covers     \qtype_codelab\output\predict_renderer
 */
final class predict_test extends \qbehaviour_walkthrough_test_base {
    /** The program of the questions. */
    const PROGRAM = "n = int(input())\nprint(n * 2)\nprint('end')";

    /**
     * Save a question through the question type and load it.
     *
     * @param array $extra form data that differ
     * @return \qtype_codelab_question
     */
    protected function saved(array $extra = []): \qtype_codelab_question {
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category();
        $form = (object) ($extra + [
            'category' => $category->id . ',' . $category->contextid, 'name' => 'Predict',
            'questiontext' => ['text' => '<p>Read it.</p>', 'format' => FORMAT_HTML, 'itemid' => 0],
            'generalfeedback' => ['text' => '', 'format' => FORMAT_HTML, 'itemid' => 0],
            'defaultmark' => 1, 'penalty' => 0.1, 'language' => 'python', 'template' => self::PROGRAM, 'solution' => 'old',
            'prefix' => '', 'suffix' => '', 'comparison' => 'regex', 'predict' => 1,
            'teststdin' => ['1', '5'], 'testexpected' => ["2\nend\n", "10\nend\n"], 'testhidden' => [0, 1], 'testweight' => [1, 3],
        ]);
        $question = (object) ['category' => $category->id, 'qtype' => 'codelab'];
        return \question_bank::load_question(\question_bank::get_qtype('codelab')->save_question($question, $form)->id);
    }

    public function test_saved_question(): void {
        $q = $this->saved();
        $this->assertInstanceOf(predict_question::class, $q);
        // The program is its own solution, and a pattern cannot be an output to show.
        $this->assertSame(self::PROGRAM, $q->solution);
        $this->assertSame('spaces', $q->comparison);
        $this->assertSame(['p0' => PARAM_RAW, 'p1' => PARAM_RAW], $q->get_expected_data());
        // Parsons problems, Find the bug, SQL and a missing program are other questions.
        $this->assertNotInstanceOf(predict_question::class, $this->saved(['parsons' => 1, 'solution' => self::PROGRAM]));
        $this->assertNotInstanceOf(predict_question::class, $this->saved(['findbug' => 1, 'bugline' => 2]));
        $this->assertNotInstanceOf(predict_question::class, $this->saved(['language' => 'mysql']));
        $this->assertNotInstanceOf(predict_question::class, $this->saved(['template' => ' ']));
        $this->assertNotInstanceOf(predict_question::class, $this->saved(['predict' => 0]));
    }

    public function test_program_without_input_has_one_test(): void {
        $this->assertCount(1, \qtype_codelab::predict_tests([]));
        $this->assertSame('', \qtype_codelab::predict_tests([])[0]['stdin']);
    }

    public function test_grade_by_weight(): void {
        $q = $this->saved();
        $grade = fn(array $response) => $q->grade_response($response)[0];
        $this->assertEqualsWithDelta(1.0, $grade(['p0' => "2\r\nend", 'p1' => "10\nend\n\n"]), 1e-9);
        $this->assertEqualsWithDelta(0.25, $grade(['p0' => "2\nend", 'p1' => '10 end']), 1e-9);
        $this->assertEqualsWithDelta(0.75, $grade(['p1' => "10  \nend"]), 1e-9);
        $this->assertEqualsWithDelta(0.0, $grade([]), 1e-9);
        // The last line end is not seen, so it does not count in an exact comparison either; spaces do.
        $q->comparison = 'exact';
        $this->assertEqualsWithDelta(0.25, $grade(['p0' => "2\nend", 'p1' => "10 \nend"]), 1e-9);
        $q->comparison = 'numbers';
        $q->tests = grader::decode_tests('[{"expected":"0.3333333\n"}]');
        $this->assertEqualsWithDelta(1.0, $grade(['p0' => '0.3333']), 1e-9);
    }

    public function test_responses(): void {
        $q = $this->saved();
        $this->assertFalse($q->is_complete_response(['p0' => "2\nend"]));
        $this->assertTrue($q->is_gradable_response(['p0' => "2\nend"]));
        $this->assertFalse($q->is_gradable_response(['p0' => " \n"]));
        $right = $q->get_correct_response();
        $this->assertSame(['p0' => "2\nend", 'p1' => "10\nend"], $right);
        $this->assertTrue($q->is_complete_response($right));
        $this->assertSame($right, $q->un_summarise_response($q->summarise_response($right)));
        $this->assertNull($q->summarise_response([]));
        $this->assertTrue($q->is_same_response($right, $right));
        $this->assertFalse($q->is_same_response($right, ['p0' => 'x'] + $right));
    }

    public function test_attempt_and_review(): void {
        $q = $this->saved();
        $this->start_attempt_at_question($q, 'deferredfeedback', 4);
        $this->render();
        // The program and the input of every test, also a hidden one; not the outputs.
        $this->assertStringContainsString('print(n * 2)', $this->currentoutput);
        $this->assertStringContainsString('>5</pre>', $this->currentoutput);
        $this->assertStringNotContainsString("10\n", $this->currentoutput);
        $this->process_submission(['p0' => "2\nend", 'p1' => '']);
        $this->check_current_state(\question_state::$invalid);
        $this->render();
        $this->assertStringContainsString(get_string('predict_empty', 'qtype_codelab'), $this->currentoutput);
        $this->process_submission(['p0' => "2\nend", 'p1' => "25\nend"]);
        $this->check_current_state(\question_state::$complete);
        $this->finish();
        $this->check_current_state(\question_state::$gradedpartial);
        $this->check_current_mark(1);
        $this->render();
        $summary = get_string('predict_summary', 'qtype_codelab', ['passed' => 1, 'total' => 2]);
        $this->assertStringContainsString($summary, $this->currentoutput);
        $this->assertStringContainsString('qtype_codelab-line-diff', $this->currentoutput);
    }

    public function test_review_without_the_right_answer_does_not_show_it(): void {
        $this->start_attempt_at_question($this->saved(), 'deferredfeedback', 1);
        $this->process_submission(['p0' => '1', 'p1' => '1']);
        $this->finish();
        $this->displayoptions->rightanswer = \question_display_options::HIDDEN;
        $this->render();
        $this->assertStringNotContainsString(get_string('testexpected', 'qtype_codelab'), $this->currentoutput);
        $this->assertStringNotContainsString('10', strip_tags($this->currentoutput));
    }

    public function test_first_empty_line_is_kept(): void {
        $this->start_attempt_at_question($this->saved(), 'deferredfeedback', 1);
        $this->process_submission(['p0' => "\nx", 'p1' => 'y']);
        $this->render();
        $this->assertStringContainsString(">\n\nx</textarea>", $this->currentoutput);
    }

    public function test_export_and_import_keep_it(): void {
        global $CFG;
        require_once($CFG->dirroot . '/question/format/xml/format.php');
        $format = new \qformat_xml();
        $xml = $format->writequestion(\question_bank::load_question_data($this->saved()->id));
        $form = $format->readquestions(explode("\n", "<quiz>\n{$xml}\n</quiz>"))[0];
        $this->assertEquals(1, $form->predict);
        $this->assertTrue(\qtype_codelab::is_predict($form));
    }
}

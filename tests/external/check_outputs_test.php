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

namespace qtype_codelab\external;

use core_external\external_api;

/**
 * Tests of the web service that asks the checker script about outputs: only the student of an attempt in progress, only a
 * question with a script, only its visible tests, and never the script.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\external\check_outputs
 * @covers     \qtype_codelab\local\attempt_access
 */
final class check_outputs_test extends \advanced_testcase {
    /**
     * A quiz with a question that has a checker script, and an attempt of a student in progress.
     *
     * @param array $options options of the question
     * @return array [student, usage id of the attempt, quiz attempt record]
     */
    protected function attempt(array $options = []): array {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/mod/quiz/locallib.php');
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $quiz = $this->getDataGenerator()->get_plugin_generator('mod_quiz')->create_instance(['course' => $course->id,
            'questionsperpage' => 0, 'grade' => 10, 'sumgrades' => 1]);
        $category = $this->getDataGenerator()->get_plugin_generator('core_question')->create_question_category(
            ['contextid' => \context_module::instance($quiz->cmid)->id]
        );
        $form = (object) ($options + [
            'category' => $category->id . ',' . $category->contextid, 'name' => 'Checker',
            'questiontext' => ['text' => '<p>Any order.</p>', 'format' => FORMAT_HTML, 'itemid' => 0],
            'generalfeedback' => ['text' => '', 'format' => FORMAT_HTML, 'itemid' => 0],
            'defaultmark' => 1, 'penalty' => 0.1, 'language' => 'python', 'template' => '', 'solution' => '',
            'prefix' => '', 'suffix' => '', 'noassist' => 0, 'showtests' => 1, 'comparison' => 'checker',
            'checker' => 'def check(stdin, actual, expected): return SECRET', 'checkerlang' => 'python',
            'tolerance' => '', 'cputime' => '', 'memorylimit' => '', 'timelimit' => '',
            'teststdin' => ['1', '2'], 'testexpected' => ['1', '2'], 'testhidden' => [0, 1], 'testweight' => [1, 1],
        ]);
        $question = \question_bank::get_qtype('codelab')->save_question(
            (object) ['category' => $category->id, 'qtype' => 'codelab'],
            $form
        );
        quiz_add_quiz_question($question->id, $quiz);

        $this->setUser($student);
        $quizobj = \mod_quiz\quiz_settings::create($quiz->id, $student->id);
        $quba = \question_engine::make_questions_usage_by_activity('mod_quiz', $quizobj->get_context());
        $quba->set_preferred_behaviour($quizobj->get_quiz()->preferredbehaviour);
        $now = time();
        $attempt = quiz_create_attempt($quizobj, 1, false, $now, false, $student->id);
        quiz_start_new_attempt($quizobj, $quba, $attempt, 1, $now);
        quiz_attempt_save_started($quizobj, $quba, $attempt);
        return [$student, (int) $quba->get_id(), $DB->get_record('quiz_attempts', ['id' => $attempt->id])];
    }

    public function test_a_server_that_is_down_gives_a_plain_error(): void {
        $this->resetAfterTest();
        [, $usageid] = $this->attempt();
        $result = check_outputs::execute($usageid, 1, [['test' => 0, 'output' => '1']]);
        $result = external_api::clean_returnvalue(check_outputs::execute_returns(), $result);
        $this->assertSame(['error' => get_string('checker_unavailable', 'qtype_codelab'), 'verdicts' => []], $result);
    }

    public function test_the_options_are_saved_and_the_script_is_not_shown(): void {
        global $PAGE;
        $this->resetAfterTest();
        [, $usageid] = $this->attempt();
        $quba = \question_engine::load_questions_usage_by_activity($usageid);
        $question = $quba->get_question(1);
        $this->assertSame('checker', $question->comparison);
        $this->assertStringContainsString('SECRET', $question->checker);
        $this->assertSame('python', $question->checkerlang);
        $PAGE->set_url('/');
        $html = $quba->render_question(1, new \question_display_options());
        $this->assertStringNotContainsString('SECRET', $html . $PAGE->requires->get_end_code());
    }

    public function test_only_the_teacher_sees_why_the_script_failed(): void {
        global $PAGE;
        $this->resetAfterTest();
        [, $usageid, $attempt] = $this->attempt();
        $quba = \question_engine::load_questions_usage_by_activity($usageid);
        $question = $quba->get_question(1);
        $failed = ['status' => 'checker', 'got' => '', 'passed' => false, 'cmpinfo' => '', 'stderr' => 'NameError: SECRET'];
        \cache::make('qtype_codelab', 'results')->set($question->results_key('print(1)'), [$failed, $failed]);
        $quba->process_action(1, ['answer' => 'print(1)', '-submit' => 1]);
        $quba->finish_all_questions();
        $this->assertSame(\question_state::$needsgrading, $quba->get_question_state(1));
        $cm = get_coursemodule_from_instance('quiz', $attempt->quiz, 0, false, MUST_EXIST);
        $options = new \question_display_options();
        $options->context = \context_module::instance($cm->id);
        $options->readonly = true;
        $PAGE = new \moodle_page();
        $PAGE->set_cm($cm);
        $PAGE->set_url('/');
        $html = $quba->render_question(1, $options);
        $this->assertStringContainsString(get_string('sandboxfailed', 'qtype_codelab'), $html);
        $this->assertStringNotContainsString('NameError', $html);
        $this->setAdminUser();
        $this->assertStringContainsString('NameError', $quba->render_question(1, $options));
    }

    /**
     * Calls that must be refused.
     *
     * @return array [options of the question, position of the test]
     */
    public static function refused(): array {
        return [
            'another comparison' => [['comparison' => 'spaces'], 0],
            'tests are not shown' => [['showtests' => 0], 0],
            'a hidden test' => [[], 1],
        ];
    }

    /**
     * Refused calls.
     *
     * @dataProvider refused
     * @param array $options
     * @param int $test
     */
    public function test_refused(array $options, int $test): void {
        $this->resetAfterTest();
        [, $usageid] = $this->attempt($options);
        $this->expectException(\moodle_exception::class);
        check_outputs::execute($usageid, 1, [['test' => $test, 'output' => '1']]);
    }

    public function test_another_user_is_refused(): void {
        $this->resetAfterTest();
        [, $usageid] = $this->attempt();
        $this->setUser($this->getDataGenerator()->create_user());
        $this->expectException(\moodle_exception::class);
        check_outputs::execute($usageid, 1, [['test' => 0, 'output' => '1']]);
    }

    public function test_a_finished_attempt_is_refused(): void {
        global $DB;
        $this->resetAfterTest();
        [, $usageid, $attempt] = $this->attempt();
        $DB->set_field('quiz_attempts', 'state', 'finished', ['id' => $attempt->id]);
        $this->expectException(\moodle_exception::class);
        check_outputs::execute($usageid, 1, [['test' => 0, 'output' => '1']]);
    }

    public function test_the_asks_per_minute_are_limited(): void {
        $this->resetAfterTest();
        [$student, $usageid] = $this->attempt();
        for ($i = 0; $i < check_outputs::PER_MINUTE; $i++) {
            \qtype_codelab\local\attempt_access::allow('outputs' . $student->id, check_outputs::PER_MINUTE);
        }
        $this->expectExceptionMessage(get_string('checker_limit', 'qtype_codelab'));
        check_outputs::execute($usageid, 1, [['test' => 0, 'output' => '1']]);
    }
}

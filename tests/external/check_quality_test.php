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
 * Tests of the web service that checks the code quality for Run the tests: only the student of an attempt in progress,
 * only a question with these checks, and only its visible tests.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\external\check_quality
 * @covers     \qtype_codelab\local\attempt_access
 */
final class check_quality_test extends \advanced_testcase {
    /**
     * A quiz with a question that checks the code quality, and an attempt of a student in progress.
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
            'category' => $category->id . ',' . $category->contextid, 'name' => 'Quality',
            'questiontext' => ['text' => '<p>Any order.</p>', 'format' => FORMAT_HTML, 'itemid' => 0],
            'generalfeedback' => ['text' => '', 'format' => FORMAT_HTML, 'itemid' => 0],
            'defaultmark' => 1, 'penalty' => 0.1, 'language' => 'c', 'template' => '', 'solution' => '',
            'prefix' => '', 'suffix' => '', 'noassist' => 0, 'showtests' => 1, 'comparison' => 'spaces',
            'safetypenalty' => 10, 'warningpenalty' => 10,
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

    protected function tearDown(): void {
        \qtype_codelab\local\quality::$client = null;
        parent::tearDown();
    }

    public function test_without_a_runner(): void {
        $this->resetAfterTest();
        [, $usageid] = $this->attempt();
        $result = external_api::clean_returnvalue(
            check_quality::execute_returns(),
            check_quality::execute($usageid, 1, 'int main(void) { return 0; }')
        );
        $this->assertFalse($result['ok']);
        $this->assertCount(1, $result['messages']);
    }

    public function test_only_visible_tests(): void {
        $this->resetAfterTest();
        [, $usageid] = $this->attempt();
        $client = $this->createMock(\qtype_codelab\local\quality_client::class);
        // The warnings and one visible test.
        $client->expects($this->exactly(2))->method('ask')->willReturn(['status' => 'ok', 'stderr' => '', 'warnings' => '']);
        \qtype_codelab\local\quality::$client = $client;
        $this->assertTrue(check_quality::execute($usageid, 1, 'int main(void) { return 0; }')['ok']);
    }

    public function test_a_question_without_the_checks(): void {
        $this->resetAfterTest();
        [, $usageid] = $this->attempt(['safetypenalty' => 0, 'warningpenalty' => 0]);
        $this->expectException(\moodle_exception::class);
        check_quality::execute($usageid, 1, 'int main(void) { return 0; }');
    }

    public function test_another_student(): void {
        $this->resetAfterTest();
        [, $usageid] = $this->attempt();
        $this->setUser($this->getDataGenerator()->create_user());
        $this->expectException(\moodle_exception::class);
        check_quality::execute($usageid, 1, 'int main(void) { return 0; }');
    }
}

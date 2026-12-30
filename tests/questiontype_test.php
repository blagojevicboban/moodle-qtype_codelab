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

use qtype_codelab\local\grader;
use qtype_codelab\local\grader_test;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/type/codelab/questiontype.php');
require_once($CFG->dirroot . '/question/type/codelab/tests/local/grader_test.php');

/**
 * Unit tests for the CodeLab question type: tests from the form, expected outputs from the solution, saving, grading.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab
 * @covers     \qtype_codelab_question
 */
final class questiontype_test extends \advanced_testcase {
    public function test_tests_from_form(): void {
        $form = (object) [
            'teststdin' => ['1', '', '', '3'],
            'testexpected' => ['2', '', 'only output', ''],
            'testhidden' => [0, 0, 1, 0],
            'testweight' => [1, 1, 'x', 2],
        ];
        $tests = \qtype_codelab::tests_from_form($form);
        $this->assertCount(3, $tests);
        $this->assertSame('only output', $tests[1]['expected']);
        $this->assertTrue($tests[1]['hidden']);
        $this->assertSame(1.0, $tests[1]['weight']);
        $this->assertSame(2.0, $tests[2]['weight']);

        $json = (object) ['tests' => '[{"stdin":"5","expected":"25"}]'];
        $this->assertSame('25', \qtype_codelab::tests_from_form($json)[0]['expected']);
    }

    public function test_fill_expected_from_solution(): void {
        $jobe = grader_test::fake_jobe(fn($lang, $code, $stdin) => ['stdout' => strtoupper($stdin)]);
        $question = (object) ['language' => 'python', 'solution' => 'print(input().upper())', 'prefix' => '', 'suffix' => ''];
        $tests = grader::decode_tests('[{"stdin":"ab","expected":""},{"stdin":"cd","expected":"given"}]');
        $filled = \qtype_codelab::fill_expected($question, $tests, new grader($jobe));
        $this->assertSame('AB', $filled[0]['expected']);
        $this->assertSame('given', $filled[1]['expected']);
        $this->assertSame(1, $jobe->runs);

        // Without a solution nothing is run.
        $question->solution = '';
        $this->assertSame('', \qtype_codelab::fill_expected($question, $tests, new grader($jobe))[0]['expected']);
        $this->assertSame(1, $jobe->runs);
    }

    public function test_output_that_is_not_known(): void {
        $question = (object) ['language' => 'python', 'solution' => 'x', 'prefix' => '', 'suffix' => ''];
        $tests = grader::decode_tests('[{"stdin":"a"},{"stdin":"b","expected":"B","unknown":true}]');
        $error = '';
        $down = new grader(grader_test::fake_jobe(fn() => ['status' => 'error', 'stdout' => '']));
        $filled = \qtype_codelab::fill_expected($question, $tests, $down, null, $error);
        $this->assertNotSame('', $error);
        $this->assertTrue($filled[0]['unknown']);
        $this->assertArrayNotHasKey('unknown', $filled[1]);
        // The mark is kept in the saved tests.
        $filled = grader::decode_tests(json_encode($filled));
        $this->assertTrue($filled[0]['unknown']);

        // The solution runs and prints nothing: the output is known.
        $silent = new grader(grader_test::fake_jobe(fn() => ['stdout' => '']));
        $known = \qtype_codelab::fill_expected($question, $filled, $silent, null, $error);
        $this->assertSame('', $error);
        $this->assertSame('', $known[0]['expected']);
        $this->assertArrayNotHasKey('unknown', $known[0]);

        // A checker script may not need an expected output.
        $question->comparison = 'checker';
        $question->checkerlang = 'python';
        $question->checker = 'def check(stdin, actual, expected): return True';
        $this->assertArrayNotHasKey('unknown', \qtype_codelab::fill_expected($question, $tests, $down)[0]);
    }

    public function test_answer_is_not_graded_by_an_unknown_output(): void {
        $question = new \qtype_codelab_question();
        $question->language = 'python';
        $question->tests = grader::decode_tests('[{"stdin":"1","unknown":true},{"stdin":"2","expected":"2"}]');
        $results = $question->test_results(['answer' => 'pass']);
        $this->assertCount(2, $results);
        $this->assertTrue(grader::sandbox_failed($results));
        [$fraction, $state] = $question->grade_response(['answer' => 'pass']);
        $this->assertEquals(0, $fraction);
        $this->assertSame(\question_state::$needsgrading, $state);
    }

    public function test_save_without_a_server_warns(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('jobeserver', '', 'tiny_codelab');
        set_config('runnerurl', '', 'tiny_codelab');
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category();
        $form = (object) [
            'category' => $category->id . ',' . $category->contextid, 'name' => 'Down',
            'questiontext' => ['text' => '<p>Down</p>', 'format' => FORMAT_HTML, 'itemid' => 0],
            'generalfeedback' => ['text' => '', 'format' => FORMAT_HTML, 'itemid' => 0],
            'defaultmark' => 1, 'penalty' => 0.1, 'language' => 'c', 'template' => '', 'solution' => 'int main(){}',
            'prefix' => '', 'suffix' => '', 'comparison' => 'exact', 'showtests' => 1, 'tests' => '[{"stdin":"1"}]',
        ];
        \core\notification::fetch();
        $saved = \question_bank::get_qtype('codelab')->save_question((object) ['category' => $category->id,
            'qtype' => 'codelab'], $form);
        $this->assertTrue(\question_bank::load_question($saved->id)->tests[0]['unknown']);
        $this->assertCount(1, \core\notification::fetch());
    }

    public function test_form_refuses_an_unknown_output(): void {
        global $CFG;
        require_once($CFG->dirroot . '/question/type/edit_question_form.php');
        require_once($CFG->dirroot . '/question/type/codelab/edit_codelab_form.php');
        $this->resetAfterTest();
        set_config('jobeserver', '', 'tiny_codelab');
        set_config('runnerurl', '', 'tiny_codelab');
        $form = (new \ReflectionClass(\qtype_codelab_edit_form::class))->newInstanceWithoutConstructor();
        $check = new \ReflectionMethod($form, 'output_errors');
        $data = ['language' => 'c', 'solution' => 'int main(){}', 'tests' => '[{"stdin":"1"}]'];
        $this->assertArrayHasKey('solution', $check->invoke($form, $data));
        $data['tests'] = '[{"stdin":"1","expected":"2"}]';
        $this->assertSame([], $check->invoke($form, $data));
    }

    public function test_fill_expected_for_regex(): void {
        $jobe = grader_test::fake_jobe(fn() => ['stdout' => "Sum: 1+2 (3)\n"]);
        $question = (object) ['language' => 'c', 'solution' => 'x', 'prefix' => '', 'suffix' => '', 'comparison' => 'regex'];
        $filled = \qtype_codelab::fill_expected($question, grader::decode_tests('[{"stdin":"1 2"}]'), new grader($jobe));
        // A pattern that matches only that output.
        $this->assertTrue(grader::matches($filled[0]['expected'], "Sum: 1+2 (3)\n", 'regex'));
        $this->assertFalse(grader::matches($filled[0]['expected'], "Sum: 11112 (3)\n", 'regex'));
    }

    public function test_check_solution(): void {
        // The "solution" doubles its input.
        $jobe = grader_test::fake_jobe(fn($lang, $code, $stdin) => ['stdout' => ((int) $stdin * 2) . "\n"]);
        $data = ['language' => 'python', 'solution' => 'print(2 * int(input()))', 'prefix' => '', 'suffix' => '',
            'comparison' => 'spaces', 'teststdin' => ['2', '3', '', '4'], 'testexpected' => ['4', '7', '', '']];
        $check = \qtype_codelab::check_solution($data, new grader($jobe));
        // Test 2 fails; the empty row and the test without an expected output are not run.
        $this->assertNull($check['compile']);
        $this->assertSame([1 => "6\n"], $check['failed']);
        $this->assertSame(2, $jobe->runs);

        $jobe = grader_test::fake_jobe(fn() => ['status' => 'compile', 'cmpinfo' => 'syntax error']);
        $this->assertSame('syntax error', \qtype_codelab::check_solution($data, new grader($jobe))['compile']);

        // Jobe down, or no solution: nothing failed.
        $jobe = grader_test::fake_jobe(fn() => ['status' => 'error']);
        $this->assertSame(['compile' => null, 'failed' => []], \qtype_codelab::check_solution($data, new grader($jobe)));
        $data['solution'] = '';
        $this->assertSame(['compile' => null, 'failed' => []], \qtype_codelab::check_solution($data, new grader($jobe)));
    }

    public function test_comparison_of_old_data(): void {
        $this->assertSame('exact', \qtype_codelab::comparison((object) ['ignorespaces' => 0]));
        $this->assertSame('spaces', \qtype_codelab::comparison((object) ['ignorespaces' => 1]));
        $this->assertSame('spaces', \qtype_codelab::comparison((object) []));
        $this->assertSame('regex', \qtype_codelab::comparison((object) ['comparison' => 'regex', 'ignorespaces' => 0]));
        $this->assertSame('spaces', \qtype_codelab::comparison((object) ['comparison' => 'bogus']));
        $this->assertSame(0.001, \qtype_codelab::tolerance(''));
        $this->assertSame(0.0, \qtype_codelab::tolerance('0'));
        $this->assertSame(0.001, \qtype_codelab::tolerance('-1'));
    }

    public function test_save_and_load(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category();
        $form = (object) [
            'category' => $category->id . ',' . $category->contextid, 'name' => 'Sum',
            'questiontext' => ['text' => '<p>Sum</p>', 'format' => FORMAT_HTML, 'itemid' => 0],
            'generalfeedback' => ['text' => '', 'format' => FORMAT_HTML, 'itemid' => 0],
            'defaultmark' => 1, 'penalty' => 0.1, 'language' => 'c', 'template' => 'int main(void) {}',
            'solution' => '', 'prefix' => '', 'suffix' => '', 'noassist' => 1, 'nopaste' => 1, 'showtests' => 0,
            'comparison' => 'numbers',
            'parsons' => 1, 'distractors' => "x = 0\r\n",
            'tolerance' => '0.01', 'cputime' => '4', 'memorylimit' => '', 'timelimit' => '1.5',
            'teststdin' => ['1 2', ''], 'testexpected' => ['3', ''], 'testhidden' => [1, 0], 'testweight' => [2, 1],
        ];
        $question = (object) ['category' => $category->id, 'qtype' => 'codelab'];
        $saved = \question_bank::get_qtype('codelab')->save_question($question, $form);

        $loaded = \question_bank::load_question($saved->id);
        $this->assertInstanceOf(\qtype_codelab_question::class, $loaded);
        $this->assertSame('c', $loaded->language);
        $this->assertTrue($loaded->noassist);
        $this->assertTrue($loaded->nopaste);
        $this->assertTrue($loaded->parsons);
        $this->assertSame("x = 0\n", $loaded->distractors);
        $this->assertFalse($loaded->showtests);
        $this->assertSame('numbers', $loaded->comparison);
        $this->assertSame(4, $loaded->cputime);
        $this->assertSame(0, $loaded->memorylimit);
        $this->assertSame(1.5, $loaded->timelimit);
        $this->assertEqualsWithDelta(0.01, $loaded->tolerance, 1e-12);
        $this->assertSame([['stdin' => '1 2', 'expected' => '3', 'code' => '', 'hidden' => true, 'weight' => 2.0,
            'setup' => '', 'statecheck' => false, 'outfile' => '', 'outexpected' => '', 'args' => '']], $loaded->tests);
        $this->assertTrue($loaded->has_tests());
    }

    public function test_lockframe_is_saved_and_off_for_parsons(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category();
        $make = function (array $extra) use ($category) {
            $form = (object) ($extra + [
                'category' => $category->id . ',' . $category->contextid, 'name' => 'Frame',
                'questiontext' => ['text' => '<p>Frame</p>', 'format' => FORMAT_HTML, 'itemid' => 0],
                'generalfeedback' => ['text' => '', 'format' => FORMAT_HTML, 'itemid' => 0],
                'defaultmark' => 1, 'penalty' => 0.1, 'language' => 'c', 'template' => '', 'solution' => 'x',
                'prefix' => 'int main() {', 'suffix' => '}', 'comparison' => 'exact',
                'teststdin' => [''], 'testexpected' => ['1'], 'testhidden' => [0], 'testweight' => [1],
            ]);
            $question = (object) ['category' => $category->id, 'qtype' => 'codelab'];
            $saved = \question_bank::get_qtype('codelab')->save_question($question, $form);
            return \question_bank::load_question($saved->id);
        };
        $this->assertTrue($make(['lockframe' => 1])->lockframe);
        $this->assertFalse($make([])->lockframe);
        $this->assertFalse($make(['lockframe' => 1, 'parsons' => 1])->lockframe);

        // Fill in the blanks: the marks stay in the saved starting code and leave the program of the student.
        $blanks = $make(['template' => "a\n  {{BLANK}}\nb"]);
        $this->assertSame("a\n  {{BLANK}}\nb", $blanks->blanks);
        $this->assertSame("a\n  \nb", $blanks->template);
        $this->assertSame('', $make(['template' => 'a'])->blanks);
        $this->assertSame('', $make(['template' => "a\n{{BLANK}}\nb", 'parsons' => 1])->blanks);
    }

    public function test_grading_from_cached_results(): void {
        $this->resetAfterTest();
        $question = new \qtype_codelab_question();
        $question->language = 'python';
        $question->tests = grader::decode_tests('[{"stdin":"1","expected":"1"},{"stdin":"2","expected":"2","weight":3}]');
        // Results as the grader keeps them in the cache: the second (heavier) test passed.
        $key = $question->results_key('print(input())');
        \cache::make('qtype_codelab', 'results')->set($key, [
            ['status' => 'ok', 'passed' => false, 'got' => '', 'cmpinfo' => '', 'stderr' => ''],
            ['status' => 'ok', 'passed' => true, 'got' => '2', 'cmpinfo' => '', 'stderr' => ''],
        ]);
        [$fraction, $state] = $question->grade_response(['answer' => 'print(input())']);
        $this->assertEqualsWithDelta(0.75, $fraction, 1e-9);
        $this->assertSame(\question_state::$gradedpartial, $state);
    }

    public function test_question_without_tests_is_graded_by_teacher(): void {
        $question = new \qtype_codelab_question();
        $this->assertFalse($question->has_tests());
        $this->assertSame('', $question->get_validation_error(['answer' => 'x']));
        $this->assertNotSame('', $question->get_validation_error(['answer' => '  ']));
    }

    /**
     * The database of a C# question: saved, used for the outputs of the solution, exported and dropped for other languages.
     */
    public function test_database_of_a_csharp_question(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        grader_test::site_with_database();
        $jobe = grader_test::fake_jobe(fn(...$args) => ['stdout' => strlen($args[6]) . "\n"]);
        $sql = 'CREATE TABLE t (id INT);';
        $question = (object) ['language' => 'csharp', 'solution' => 'class P {}', 'dbsetup' => $sql];
        $tests = grader::decode_tests('[{"stdin":"1"},{"setup":"abc"}]');
        $filled = \qtype_codelab::fill_expected($question, $tests, new grader($jobe));
        $this->assertSame(["24\n", "28\n"], array_column($filled, 'expected'));
        // The tests keep only their own data.
        $this->assertSame(['', 'abc'], array_column($filled, 'setup'));
        $data = ['language' => 'csharp', 'solution' => 'class P {}', 'dbsetup' => $sql, 'comparison' => 'spaces',
            'teststdin' => ['', ''], 'testexpected' => ['24', '24'], 'testsetup' => ['', 'abc']];
        $this->assertSame([1 => "28\n"], \qtype_codelab::check_solution($data, new grader($jobe))['failed']);

        $category = $this->getDataGenerator()->get_plugin_generator('core_question')->create_question_category();
        $save = fn(string $language) => \question_bank::load_question(\question_bank::get_qtype('codelab')->save_question(
            (object) ['category' => $category->id, 'qtype' => 'codelab'],
            (object) ['category' => $category->id . ',' . $category->contextid, 'name' => 'Db',
                'questiontext' => ['text' => 'Db', 'format' => FORMAT_HTML, 'itemid' => 0],
                'generalfeedback' => ['text' => '', 'format' => FORMAT_HTML, 'itemid' => 0],
                'defaultmark' => 1, 'penalty' => 0.1, 'language' => $language, 'template' => '', 'solution' => '',
                'prefix' => '', 'suffix' => '', 'comparison' => 'spaces', 'dbsetup' => $sql . "\r\n", 'teststdin' => [''],
                'testexpected' => ['1'], 'testsetup' => ['INSERT INTO t VALUES (1);']]
        )->id);
        $loaded = $save('csharp');
        $this->assertSame($sql, $loaded->dbsetup);
        $this->assertSame([$sql . "\nINSERT INTO t VALUES (1);"], array_column($loaded->tests_to_run(), 'setup'));
        $key = $loaded->results_key('x');
        $loaded->dbsetup = 'CREATE TABLE t (id BIGINT);';
        $this->assertNotSame($key, $loaded->results_key('x'));
        $this->assertSame('', $save('c')->dbsetup);
    }
}

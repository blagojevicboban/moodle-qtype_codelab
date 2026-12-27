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
require_once($CFG->dirroot . '/question/type/codelab/questiontype.php');
require_once($CFG->dirroot . '/question/type/codelab/tests/local/grader_test.php');

/**
 * Unit tests for the checker script, with a fake Jobe server. The code that calls the script is run for real by
 * tests/js/checker.test.mjs.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\local\checker
 */
final class checker_test extends \advanced_testcase {
    /**
     * A checker whose script gives these results.
     *
     * @param array $result what the script prints after the mark
     * @param array $run other fields of the run
     * @param array $seen the cases the script got are added here
     * @return checker
     */
    protected function checker(array $result, array $run = [], array &$seen = []): checker {
        $jobe = grader_test::fake_jobe(function ($lang, $code, $stdin) use ($result, $run, &$seen) {
            [$mark, $json] = explode("\n", $stdin, 2);
            $seen[] = json_decode($json, true);
            return $run + ['stdout' => 'noise ' . $mark . json_encode($result) . "\n"];
        });
        return new checker('python', "def check(stdin, actual, expected):\n    return 1", $jobe);
    }

    /**
     * Results of a run in which every program ended well.
     *
     * @param array $outputs
     * @return array
     */
    protected function results(array $outputs): array {
        return array_map(fn($got) => ['status' => 'ok', 'got' => $got, 'passed' => false, 'cmpinfo' => '', 'stderr' => '',
            'time' => 0.1], $outputs);
    }

    public function test_apply_gives_parts_of_the_mark(): void {
        $tests = grader::decode_tests('[{"stdin":"a","expected":"1"},{"stdin":"b","expected":"2","weight":2},{"stdin":"c"}]');
        $seen = [];
        $checker = $this->checker(['verdicts' => [['fraction' => 1, 'message' => ''], ['fraction' => 0.5, 'message' => 'half'],
            ['fraction' => 7, 'message' => str_repeat('ж', 600)]]], [], $seen);
        $results = $checker->apply('c', $tests, $this->results(['1', 'x', 'z']));
        $this->assertSame([true, false, true], array_column($results, 'passed'));
        $this->assertSame('half', $results[1]['message']);
        $this->assertSame(500, \core_text::strlen($results[2]['message']));
        $this->assertSame(['stdin' => 'b', 'actual' => 'x', 'expected' => '2'], $seen[0][1]);
        $this->assertEqualsWithDelta(0.75, grader::fraction($tests, $results), 0.0001);
        // One run of the script for all tests; a slow test gives nothing.
        $this->assertCount(1, $seen);
        $results[1]['time'] = 3.0;
        $this->assertEqualsWithDelta(0.5, grader::fraction($tests, grader::apply_time_limit($results, 1.0)), 0.0001);
    }

    public function test_apply_only_to_programs_that_ended_well(): void {
        $tests = grader::decode_tests('[{"stdin":"a"},{"stdin":"b"}]');
        $results = $this->results(['1', '2']);
        $results[0]['status'] = 'time';
        $seen = [];
        $applied = $this->checker(['verdicts' => [['fraction' => 1, 'message' => 'm']]], [], $seen)->apply('c', $tests, $results);
        $this->assertCount(1, $seen[0]);
        $this->assertFalse($applied[0]['passed']);
        $this->assertArrayNotHasKey('fraction', $applied[0]);
        $this->assertTrue($applied[1]['passed']);
        // Nothing to check: the script does not run.
        $results[1]['status'] = 'compile';
        $seen = [];
        $this->assertSame($results, $this->checker([], [], $seen)->apply('c', $tests, $results));
        $this->assertSame([], $seen);
    }

    public function test_an_output_file_must_be_right_too(): void {
        $tests = grader::decode_tests('[{"outfile":"a.txt","outexpected":"1"},{"outfile":"a.txt","outexpected":"1"}]');
        $results = $this->results(['x', 'x']);
        $results[1]['filepassed'] = true;
        $verdict = ['fraction' => 1, 'message' => ''];
        $results = $this->checker(['verdicts' => [$verdict, $verdict]])->apply('c', $tests, $results);
        $this->assertSame([false, true], array_column($results, 'passed'));
    }

    /**
     * Runs of a script that does not work.
     *
     * @return array
     */
    public static function failures(): array {
        return [
            'an exception' => [['error' => 'line 2: NameError: x'], [], 'line 2: NameError: x'],
            'a syntax error' => [[], ['status' => 'compile', 'cmpinfo' => 'SyntaxError', 'stdout' => ''], 'SyntaxError'],
            'an endless loop' => [[], ['status' => 'time', 'stdout' => ''], ''],
            'no result' => [[], ['stdout' => 'hello'], ''],
            'too few verdicts' => [['verdicts' => []], [], ''],
        ];
    }

    /**
     * A script that does not work leaves the answer to the teacher.
     *
     * @dataProvider failures
     * @param array $result
     * @param array $run
     * @param string $error
     */
    public function test_a_failed_script(array $result, array $run, string $error): void {
        $tests = grader::decode_tests('[{"stdin":"a"}]');
        $results = $this->checker($result, $run)->apply('c', $tests, $this->results(['1']));
        $this->assertSame(checker::FAILED, $results[0]['status']);
        $this->assertNotSame('', $results[0]['stderr']);
        $this->assertStringContainsString($error, $results[0]['stderr']);
        $this->assertTrue(grader::sandbox_failed($results));
    }

    public function test_a_busy_server_is_not_an_error_of_the_script(): void {
        $checked = $this->checker([], ['status' => 'busy', 'stdout' => ''])->check([]);
        $this->assertSame('busy', $checked['status']);
    }

    public function test_of(): void {
        $data = ['comparison' => 'checker', 'checker' => 'x', 'checkerlang' => 'javascript'];
        $this->assertInstanceOf(checker::class, checker::of((object) ($data + ['language' => 'java'])));
        $this->assertNull(checker::of((object) ($data + ['language' => 'mysql'])));
        $this->assertNull(checker::of((object) (['comparison' => 'spaces', 'language' => 'java'] + $data)));
        $this->assertSame('python', checker::language('perl'));
        $this->assertSame([0, 1, 50, 99, 100], array_map([checker::class, 'percent'], [0.0, 0.001, 0.5, 0.9999, 1.0]));
    }

    public function test_the_script_survives_export_and_import(): void {
        global $CFG;
        require_once($CFG->libdir . '/questionlib.php');
        require_once($CFG->libdir . '/xmlize.php');
        require_once($CFG->dirroot . '/question/format/xml/format.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $category = $this->getDataGenerator()->get_plugin_generator('core_question')->create_question_category();
        $save = fn(object $form) => \question_bank::load_question_data(\question_bank::get_qtype('codelab')->save_question(
            (object) ['category' => $category->id, 'qtype' => 'codelab'],
            $form
        )->id);
        $text = ['text' => 'x', 'format' => FORMAT_HTML, 'itemid' => 0];
        $script = "const check = (stdin, actual) => actual < '5' && 1;";
        $data = $save((object) ['category' => $category->id . ',' . $category->contextid, 'name' => 'x', 'questiontext' => $text,
            'generalfeedback' => $text, 'defaultmark' => 1, 'penalty' => 0, 'language' => 'c', 'template' => '',
            'solution' => '', 'comparison' => 'checker', 'checker' => $script, 'checkerlang' => 'javascript']);
        // Without any test there is one without input: the script may not need more.
        $this->assertCount(1, grader::decode_tests($data->options->tests));
        $xml = (new \qformat_xml())->writequestion($data);
        $import = function (string $xml) {
            // Moodle 5.1 has a class in place of the function.
            $parsed = class_exists(\core\xml_parser::class) ? (new \core\xml_parser())->parse($xml) : xmlize($xml);
            return (new \qformat_xml())->try_importing_using_qtypes($parsed['question'], null, null, 'codelab');
        };
        $imported = $import($xml);
        $this->assertSame([$script, 'javascript', 'checker'], [$imported->checker, $imported->checkerlang, $imported->comparison]);
        // A file from an older version has no script.
        $old = $import(preg_replace('~<(checker|checkerlang)>.*?</\1>~s', '', $xml));
        $old->comparison = 'spaces';
        $old->category = $category->id . ',' . $category->contextid;
        $old->questiontext = $old->generalfeedback = $text;
        $old = $save($old);
        $this->assertSame(['', 'python'], [(string) $old->options->checker, $old->options->checkerlang]);
    }

    public function test_check_solution_with_a_script(): void {
        $data = ['language' => 'c', 'solution' => 'x', 'comparison' => 'checker', 'checker' => 'x', 'checkerlang' => 'python',
            'teststdin' => ['1', '', '2'], 'testexpected' => ['', '', '9']];
        $grader = new grader(grader_test::fake_jobe(fn($lang, $code, $stdin) => ['stdout' => 'out' . $stdin]));
        $seen = [];
        $good = ['fraction' => 1, 'message' => ''];
        $checker = $this->checker(['verdicts' => [$good, ['fraction' => 0.25, 'message' => 'why']]], [], $seen);
        $check = \qtype_codelab::check_solution($data, $grader, $checker);
        // An empty expected output is the output of the solution.
        $this->assertSame('out1', $seen[0][0]['expected']);
        $this->assertSame([2 => "out2\n25% why"], $check['failed']);
        $check = \qtype_codelab::check_solution($data, $grader, $this->checker(['error' => 'broken']));
        $this->assertSame('broken', $check['checker']);
        $this->assertSame([], $check['failed']);
        // Without any test the solution still runs once.
        $data = ['teststdin' => [''], 'testexpected' => ['']] + $data;
        $this->assertSame([], \qtype_codelab::check_solution($data, $grader, $this->checker(['verdicts' => [$good]]))['failed']);
    }
}

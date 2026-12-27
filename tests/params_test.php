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

use qtype_codelab\local\bulk_checker;
use qtype_codelab\local\grader;
use qtype_codelab\local\grader_test;
use qtype_codelab\local\params;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/format/xml/format.php');
require_once($CFG->dirroot . '/question/type/codelab/questiontype.php');
require_once($CFG->dirroot . '/question/type/codelab/tests/local/grader_test.php');

/**
 * Tests of questions with parameters: reading them, choosing the variants, the values in the question, saving, attempts,
 * regrading with another version, export and the reports.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\local\params
 * @covers     \qtype_codelab\external\preview_variants
 * @covers     \qtype_codelab
 * @covers     \qtype_codelab_question
 */
final class params_test extends \advanced_testcase {
    #[\Override]
    protected function tearDown(): void {
        \qtype_codelab::$variantgrader = null;
        parent::tearDown();
    }

    public function test_parse(): void {
        $parsed = params::parse("k = 3..9\n# a comment\n\nd=0..100 step 25\r\nlo, hi = 10, 50 | 20, 80\n"
            . 'sep = "," | "|" | "" | " a ""b"" " | x');
        $this->assertSame(0, $parsed['badline']);
        $this->assertSame(['k', 'd', 'lo', 'hi', 'sep'], params::names($parsed['groups']));
        $this->assertSame([7, 5, 2, 5], array_column($parsed['groups'], 'count'));
        $this->assertSame([['10', '50'], ['20', '80']], $parsed['groups'][2]['values']);
        $this->assertSame([[','], ['|'], [''], [' a "b" '], ['x']], $parsed['groups'][3]['values']);
        $this->assertSame([], params::parse(" \n")['groups']);
    }

    /**
     * Lines that are not right.
     *
     * @return array
     */
    public static function bad_lines(): array {
        return array_map(fn($line) => [$line], ['k', 'k =', '= 3', '2k = 1', 'BLANK = 1 | 2', 'a, b = 1 | 2', 'a = 1, 2',
            'a, a = 1, 2', 'k = 9..3', 'k = 1..9 step 0', 'k = 1..3 | 7', 'k = 1 | | 2', 'k = "a', 'k = "a" b',
            'k = 1 |', 'ok = 5', 'k = ' . str_repeat('a', 201), 'k = 1..99999999999']);
    }

    /**
     * A wrong line is reported by its number.
     *
     * @dataProvider bad_lines
     * @param string $line
     */
    public function test_parse_bad_line(string $line): void {
        $this->assertSame(['groups' => [], 'badline' => 2], params::parse("ok = 1 | 2\n" . $line));
    }

    public function test_pick(): void {
        $groups = params::parse("k = 3..9\nop = + | -")['groups'];
        $ten = params::pick($groups, 5, 10);
        $this->assertCount(10, $ten);
        $this->assertCount(10, array_unique(array_map('json_encode', $ten)));
        $this->assertSame($ten, params::pick($groups, 5, 10));
        $this->assertSame($ten, array_slice(params::pick($groups, 5, 14), 0, 10));
        $this->assertNotSame($ten, params::pick($groups, 6, 10));
        // No more than there are combinations; all are different and within the range.
        $all = params::pick($groups, 1, 20);
        $this->assertCount(14, $all);
        $this->assertEqualsCanonicalizing(range(3, 9), array_values(array_unique(array_map('intval', array_column($all, 'k')))));

        $many = params::pick(params::parse("a = -5..100000\nb = 1..999999999\nc = 1..999999999")['groups'], 1, 20);
        $this->assertCount(20, array_unique(array_map('json_encode', $many)));
        $this->assertSame([], params::pick([], 1, 5));
    }

    public function test_apply(): void {
        $values = ['k' => '7', 'op' => '<', 'x' => '{{k}}'];
        $text = 'a % {{k}} {{op}} {{kk}} {{ k }} {{1}} {{x}}';
        $this->assertSame('a % 7 < {{kk}} {{ k }} {{1}} {{k}}', params::apply($text, $values));
        $this->assertSame('<b>&lt;</b>', params::apply('<b>{{op}}</b>', $values, true));
        $this->assertSame(['op'], params::unused(['k', 'op'], ['questiontext' => ['text' => '{{k}}'], 'teststdin' => ['op']]));
        $this->assertSame([], params::unused(['k'], ['hint' => [['text' => 'a {{k}}']]]));
    }

    /**
     * A solution that prints how many times the number k of its code fits in the input.
     *
     * @return \tiny_codelab\local\jobe
     */
    protected function jobe(): \tiny_codelab\local\jobe {
        return grader_test::fake_jobe(function ($lang, $code, $stdin) {
            return preg_match('/K = (\d+)/', $code, $m) ? ['stdout' => intdiv((int) $stdin, (int) $m[1]) . "\n"]
                : ['status' => 'compile', 'cmpinfo' => 'no K'];
        });
    }

    /**
     * Save a question.
     *
     * @param array $extra form fields other than usual
     * @param int $id of the question to make a new version of
     * @return \stdClass the saved question
     */
    protected function save(array $extra = [], int $id = 0): \stdClass {
        $this->setAdminUser();
        static $category = null;
        if (!$id) {
            $category = $this->getDataGenerator()->get_plugin_generator('core_question')->create_question_category();
        }
        \qtype_codelab::$variantgrader = \qtype_codelab::$variantgrader ?? new grader($this->jobe());
        $form = (object) ($extra + ['category' => $category->id . ',' . $category->contextid, 'name' => 'Divide',
            'questiontext' => ['text' => '<p>Divide by {{k}} {{op}}</p>', 'format' => FORMAT_HTML, 'itemid' => 0],
            'generalfeedback' => ['text' => 'It was {{k}}', 'format' => FORMAT_HTML, 'itemid' => 0],
            'defaultmark' => 1, 'penalty' => 0.1, 'language' => 'python', 'template' => 'K = {{k}} # {{keep}}',
            'solution' => 'K = {{k}}', 'prefix' => '', 'suffix' => '', 'comparison' => 'spaces',
            'params' => "k = 3..9\nop = \"<\"", 'variantcount' => 5, 'paramseed' => 3,
            'teststdin' => ['100', '{{k}}'], 'testexpected' => ['', '1'], 'testhidden' => [0, 0], 'testweight' => [1, 1]]);
        $question = $id ? \question_bank::load_question_data($id) : (object) ['category' => $category->id, 'qtype' => 'codelab'];
        $saved = \question_bank::get_qtype('codelab')->save_question($question, $form);
        \question_bank::notify_question_edited($saved->id);
        return $saved;
    }

    public function test_save_and_attempt(): void {
        $this->resetAfterTest();
        $saved = $this->save();
        $question = \question_bank::load_question($saved->id);
        $this->assertSame(5, $question->get_num_variants());
        // The form gets the empty output back, not the output of one variant.
        $this->assertSame('', $question->tests[0]['expected']);

        $seen = [];
        for ($variant = 1; $variant <= 5; $variant++) {
            $quba = \question_engine::make_questions_usage_by_activity('qtype_codelab', \context_system::instance());
            $quba->set_preferred_behaviour('deferredfeedback');
            $slot = $quba->add_question(\question_bank::load_question($saved->id), 1);
            $quba->start_question($slot, $variant);
            \question_engine::save_questions_usage_by_activity($quba);
            // As the next page of the attempt loads it.
            $loaded = \question_engine::load_questions_usage_by_activity($quba->get_id())->get_question($slot);
            $k = (int) $loaded->values['k'];
            $seen[] = $k;
            foreach ([$quba->get_question($slot), $loaded] as $q) {
                $this->assertSame("<p>Divide by {$k} &lt;</p>", $q->questiontext);
                $this->assertSame("It was {$k}", $q->generalfeedback);
                $this->assertSame("K = {$k} # {{keep}}", $q->template);
                $this->assertSame(['answer' => "K = {$k}"], $q->get_correct_response());
                $this->assertSame([intdiv(100, $k) . "\n", '1'], array_column($q->tests, 'expected'));
                $this->assertSame(['100', (string) $k], array_column($q->tests, 'stdin'));
            }
            $this->assertStringContainsString("Divide by {$k} <", $quba->get_question_summary($slot));
        }
        $this->assertCount(5, array_unique($seen));
    }

    public function test_question_without_parameters_is_as_before(): void {
        $this->resetAfterTest();
        $saved = $this->save(['params' => '', 'testexpected' => ['5', '1']]);
        $question = \question_bank::load_question($saved->id);
        $this->assertSame(1, $question->get_num_variants());
        $step = new \question_attempt_step();
        $question->start_attempt($step, 1);
        $this->assertSame([], $step->get_all_data());
        $this->assertSame('K = {{k}} # {{keep}}', $question->template);
        $this->assertNull($question->validate_can_regrade_with_other_version(\question_bank::load_question($saved->id)));
    }

    public function test_output_that_cannot_be_computed(): void {
        $this->resetAfterTest();
        \qtype_codelab::$variantgrader = new grader(grader_test::fake_jobe(fn() => ['status' => 'error']));
        $this->expectException(\moodle_exception::class);
        $this->save();
    }

    public function test_program_without_input(): void {
        $this->resetAfterTest();
        $none = ['teststdin' => [''], 'testexpected' => ['']];
        $question = \question_bank::load_question($this->save($none)->id);
        $this->assertCount(1, $question->tests);
        foreach ($question->variants as $row) {
            $this->assertNotSame('', $row['expected'][0]);
        }
        // Without a solution the teacher grades.
        $this->assertSame([], \question_bank::load_question($this->save($none + ['solution' => ''])->id)->tests);
        // Without parameters nothing changes.
        $this->assertSame([], \question_bank::load_question($this->save($none + ['params' => ''])->id)->tests);
        // A solution that prints nothing gives no test that everything passes.
        \qtype_codelab::$variantgrader = new grader(grader_test::fake_jobe(fn() => ['stdout' => '']));
        $made = \qtype_codelab::make_variants(
            (object) ['params' => 'k = 1..5', 'solution' => 'silent {{k}}', 'language' => 'python'],
            \qtype_codelab::predict_tests([]),
            []
        );
        $this->assertNotSame('', $made['error']);
    }

    public function test_regrade_with_another_version(): void {
        $this->resetAfterTest();
        $old = \question_bank::load_question($this->save()->id);
        $same = \question_bank::load_question($this->save(['variantcount' => 7], (int) $old->id)->id);
        $other = \question_bank::load_question($this->save(['params' => "k = 30..90\nop = \"<\""], (int) $old->id)->id);
        $none = \question_bank::load_question($this->save(['params' => ''], (int) $old->id)->id);
        $this->assertNotSame($old->id, $same->id);
        // More variants with the same seed keep the old ones.
        $this->assertNull($old->validate_can_regrade_with_other_version($same));
        $this->assertNotNull($old->validate_can_regrade_with_other_version($other));
        $this->assertNotNull($old->validate_can_regrade_with_other_version($none));
        $this->assertNotNull($none->validate_can_regrade_with_other_version($old));
        // Fewer variants: only an attempt with one of them.
        $this->assertNotNull($same->validate_can_regrade_with_other_version($old));

        $step = new \question_attempt_step();
        $same->start_attempt($step, 2);
        $this->assertNull($same->validate_can_regrade_with_other_version($old));
        $data = $old->update_attempt_state_data_for_new_version($step, $same);
        $old->apply_attempt_state(new \question_attempt_step($data));
        $this->assertSame($same->values, $old->values);
        $this->assertSame($same->tests, $old->tests);
    }

    public function test_lost_variant_waits_for_the_teacher(): void {
        $this->resetAfterTest();
        $question = \question_bank::load_question($this->save()->id);
        $question->use_values(['k' => '77', 'op' => '<']);
        $this->assertSame([0, \question_state::$needsgrading], $question->grade_response(['answer' => 'K = 77']));
    }

    public function test_predict(): void {
        $this->resetAfterTest();
        $saved = $this->save(['predict' => 1, 'solution' => '', 'teststdin' => ['100'], 'testexpected' => ['']]);
        $question = \question_bank::load_question($saved->id);
        $question->start_attempt(new \question_attempt_step(), 1);
        $right = (string) intdiv(100, (int) $question->values['k']);
        $this->assertSame(['p0' => $right], $question->get_correct_response());
        $this->assertSame(1.0, (float) $question->grade_response(['p0' => $right])[0]);
        $this->assertSame(0.0, (float) $question->grade_response(['p0' => '1000'])[0]);
    }

    public function test_export_and_import_run_nothing(): void {
        global $DB;
        $this->resetAfterTest();
        $saved = $this->save();
        $format = new \qformat_xml();
        $xml = '<quiz>' . $format->writequestion(\question_bank::load_question_data($saved->id)) . '</quiz>';
        $jobe = $this->jobe();
        \qtype_codelab::$variantgrader = new grader($jobe);
        $imported = $format->readquestions(preg_split('/(?<=\n)/', $xml))[0];
        $category = $this->getDataGenerator()->get_plugin_generator('core_question')->create_question_category();
        $imported->category = $category->id;
        $imported->id = 0;
        $made = \qtype_codelab::make_variants(
            $imported,
            \qtype_codelab::tests_from_form($imported),
            \qtype_codelab::files_from_form($imported)
        );
        $old = $DB->get_record('qtype_codelab_options', ['questionid' => $saved->id]);
        $this->assertSame($old->params, $imported->params);
        $this->assertSame(json_decode($old->variants, true), json_decode(json_encode($made['variants']), true));
        $this->assertSame(0, $jobe->runs);
    }

    public function test_preview_variants(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $context = \context_course::instance($this->getDataGenerator()->create_course()->id);
        $run = fn($params) => \core_external\external_api::clean_returnvalue(
            external\preview_variants::execute_returns(),
            external\preview_variants::execute($context->id, $params, 4, 2)
        );
        $answer = $run("k = 1..50\na, b = <i>, 2 | 3, 4");
        $this->assertSame(['k', 'a', 'b'], $answer['names']);
        $this->assertCount(4, $answer['rows']);
        $this->assertSame([1, 2, 3, 4], array_column($answer['rows'], 'number'));
        $this->assertSame(['', []], [$answer['error'], $run('')['rows']]);
        $this->assertStringContainsString('2', $run("k = 1..5\nbad")['error']);
        $this->setUser($this->getDataGenerator()->create_user());
        $this->expectException(\moodle_exception::class);
        $run('k = 1..5');
    }

    public function test_solutions_of_all_variants_and_analysis(): void {
        $this->resetAfterTest();
        $question = new class extends \qtype_codelab_question {
            /**
             * An answer is right when it is the number of its variant.
             *
             * @param array $response
             * @return array
             */
            public function test_results(array $response): array {
                $right = $response['answer'] === $this->tests[0]['stdin'];
                return [['status' => 'ok', 'passed' => $right, 'got' => $response['answer'], 'cmpinfo' => '', 'stderr' => '']];
            }
        };
        \test_question_maker::initialise_a_question($question);
        $question->qtype = \question_bank::get_qtype('codelab');
        $question->tests = grader::decode_tests('[{"stdin": "{{k}}", "expected": "x"}]');
        $row = fn($k) => ['values' => ['k' => $k], 'expected' => [], 'files' => []];
        $question->variants = [$row('3'), $row('4')];
        $question->solution = '{{k}}';
        $this->assertSame('ok', bulk_checker::check($question)['status']);
        $question->solution = '3';
        $check = bulk_checker::check($question);
        $this->assertSame('failed', $check['status']);
        $this->assertStringContainsString('k = 4', $check['detail']);

        $answer = fn($text, $k) => ['questionid' => 5, 'answer' => $text, 'time' => 1, 'fraction' => null, 'values' => ['k' => $k]];
        $report = external\get_class_analysis::analyse($question, 5, [1 => $answer('3', '3'), 2 => $answer('3', '4')]);
        $this->assertSame(1, $report['tests'][0]['passed']);
        $this->assertSame([['text' => '[k = 4] 3', 'count' => 1]], $report['tests'][0]['wrong']);
    }
}

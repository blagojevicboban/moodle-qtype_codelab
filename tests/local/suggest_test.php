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
 * Tests of the tests suggested for the question form: the prompt, the answer of the AI, the generator of random inputs
 * and the expected outputs taken from runs of the model solution.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\local\suggest
 */
final class suggest_test extends \advanced_testcase {
    public function test_prompt_has_the_task_and_the_solution_only(): void {
        $prompt = suggest::prompt('Python', '<p>Sum of <b>n</b> numbers.</p>', 'print(sum(map(int, input().split())))');
        $this->assertStringContainsString('Sum of n numbers.', $prompt);
        $this->assertStringContainsString('print(sum(map(int, input().split())))', $prompt);
        $this->assertStringContainsString('Do not give the expected output', $prompt);
        $this->assertStringNotContainsString('<b>', $prompt);
    }

    public function test_parse_the_answer_of_the_ai(): void {
        $fence = str_repeat(chr(96), 3);
        $answer = "Here you are:\n{$fence}json\n[{\"stdin\": \"0\", \"why\": \"zero\"},"
            . " {\"stdin\": \"-5\\n\", \"why\": \"negative\"}, {\"stdin\": \"0\", \"why\": \"again\"},"
            . " {\"why\": \"no input\"}, {\"stdin\": 7}]\n{$fence}";
        $this->assertSame(
            [['stdin' => "0\n", 'why' => 'zero'], ['stdin' => "-5\n", 'why' => 'negative']],
            suggest::parse($answer)
        );
        $this->assertSame([], suggest::parse('I cannot help with that.'));
        $many = json_encode(array_map(fn($i) => ['stdin' => (string) $i, 'why' => ''], range(1, 20)));
        $this->assertCount(suggest::MAX_SUGGESTIONS, suggest::parse($many));
    }

    public function test_generator_program_and_its_inputs(): void {
        $program = suggest::generator_program("n = random.randint(1, 3)\nprint(n)", 4);
        $this->assertStringContainsString("def __codelab_generate():\n    n = random.randint(1, 3)\n    print(n)\n", $program);
        $this->assertStringContainsString('for __codelab_i in range(4):', $program);
        $this->assertStringContainsString('random.seed(__codelab_i + 1)', $program);
        $this->assertStringContainsString('range(' . suggest::MAX_RANDOM . ')', suggest::generator_program('print(1)', 999));
        $this->assertSame(["2\n", "1 2\n3\n"], suggest::generated("\"2\\n\"\n\"1 2\\n3\\n\"\nnot json\n"));
    }

    public function test_expected_outputs_come_from_the_model_solution(): void {
        require_once(__DIR__ . '/grader_test.php');
        $jobe = grader_test::fake_jobe(fn($lang, $code, $stdin) => (int) $stdin < 0
            ? ['status' => 'runtime', 'stderr' => 'ValueError']
            : ['stdout' => (string) ((int) $stdin * 2) . "\n"]);
        $q = (object) ['language' => 'python', 'solution' => 'print(int(input()) * 2)', 'prefix' => '', 'suffix' => '',
            'files' => []];
        $items = suggest::run_solution($q, ["3\n", "-1\n"], new grader($jobe));
        $this->assertSame('6' . "\n", $items[0]['expected']);
        $this->assertSame('ok', $items[0]['status']);
        $this->assertSame('runtime', $items[1]['status']);
        $this->assertStringContainsString('ValueError', $items[1]['error']);
    }
}

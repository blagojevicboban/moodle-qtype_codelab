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

namespace qtype_codelab\local;

/**
 * Fill in the blanks: the places in the starting code and what the student wrote in them.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\local\blanks
 */
final class blanks_test extends \basic_testcase {
    /**
     * The cases shared with tests/js/blanks.test.mjs.
     *
     * @return array
     */
    public static function cases(): array {
        $cases = json_decode(file_get_contents(__DIR__ . '/../fixtures/blanks-cases.json'), true);
        return array_combine(array_column($cases, 'name'), array_map(fn($case) => [$case], $cases));
    }

    /**
     * The places of an answer.
     *
     * @dataProvider cases
     * @param array $case
     */
    public function test_zones(array $case): void {
        $this->assertSame($case['parts'], blanks::parts($case['template']));
        $this->assertSame($case['zones'], blanks::zones($case['template'], $case['answer'], $case['counts']));
    }

    public function test_marks(): void {
        $this->assertTrue(blanks::has("a\r\n  {{BLANK}}  \r\nb"));
        $this->assertFalse(blanks::has("a = {{BLANK}}\n"));
        $this->assertFalse(blanks::has(''));
        $this->assertTrue(blanks::misplaced("a = {{BLANK}}\n"));
        $this->assertFalse(blanks::misplaced("a\n{{BLANK}}\n"));
    }

    public function test_start_keeps_the_indentation(): void {
        $this->assertSame("a:\n    \nb", blanks::start("a:\n    {{BLANK}}\n    {{BLANK}}\nb\n"));
        // The program the student starts from fits the starting code, with empty places.
        $template = "a:\n    {{BLANK}}\nb\n{{BLANK}}";
        $this->assertSame(['    ', ''], blanks::zones($template, blanks::start($template)));
    }
}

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
 * Unit tests of the Find the bug helpers.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\local\findbug
 */
final class findbug_test extends \advanced_testcase {
    /** The program with a bug: the loop stops one early (line 3). */
    const BAD = "n = int(input())\ntotal = 0\nfor i in range(n - 1):\n    total += i\nprint(total)\n";
    /** The correct program. */
    const GOOD = "n = int(input())\ntotal = 0\nfor i in range(n):\n    total += i\nprint(total)\n";

    public function test_line_count(): void {
        $this->assertSame(5, findbug::line_count(self::BAD));
        $this->assertSame(2, findbug::line_count("a\r\nb\r\n\r\n"));
        $this->assertSame(0, findbug::line_count(''));
    }

    public function test_bugline_is_a_line_of_the_template(): void {
        $this->assertSame(3, findbug::bugline('3', self::BAD));
        $this->assertSame(0, findbug::bugline(6, self::BAD));
        $this->assertSame(0, findbug::bugline(-1, self::BAD));
        $this->assertSame(0, findbug::bugline('x', self::BAD));
        $this->assertSame(0, findbug::bugline(1, ''));
    }

    public function test_changed_lines(): void {
        $this->assertSame([3], findbug::changed_lines(self::BAD, self::GOOD));
        $this->assertSame([], findbug::changed_lines(self::GOOD, self::GOOD));
        // A different number of lines: nothing is suggested.
        $this->assertSame([], findbug::changed_lines(self::BAD . "x = 1\n", self::GOOD));
    }

    public function test_line_right(): void {
        $this->assertTrue(findbug::line_right('3', 3));
        $this->assertFalse(findbug::line_right(2, 3));
        $this->assertFalse(findbug::line_right(0, 0));
        $this->assertFalse(findbug::line_right('', 3));
    }

    public function test_fraction(): void {
        $this->assertEqualsWithDelta(1.0, findbug::fraction(true, 1.0, true), 1e-9);
        $this->assertEqualsWithDelta(0.5, findbug::fraction(true, 0.0, true), 1e-9);
        $this->assertEqualsWithDelta(0.5, findbug::fraction(false, 1.0, true), 1e-9);
        $this->assertEqualsWithDelta(0.25, findbug::fraction(false, 0.5, true), 1e-9);
        // The program is still the template: nothing for the fix, even when the tests do not notice the bug.
        $this->assertEqualsWithDelta(0.5, findbug::fraction(true, 1.0, false), 1e-9);
        $this->assertEqualsWithDelta(0.0, findbug::fraction(false, 1.0, false), 1e-9);
    }

    public function test_is_changed_ignores_line_ends_and_trailing_spaces(): void {
        $this->assertFalse(findbug::is_changed(str_replace("\n", "\r\n", self::BAD), self::BAD));
        $spaced = "n = int(input())  \ntotal = 0\nfor i in range(n - 1):\n    total += i\nprint(total)\n\n\n";
        $this->assertFalse(findbug::is_changed($spaced, self::BAD));
        $this->assertTrue(findbug::is_changed(self::GOOD, self::BAD));
    }

    public function test_summary_round_trip(): void {
        $summary = findbug::summary(3, self::BAD);
        $this->assertSame(['answer' => self::BAD, 'bugline' => 3], findbug::from_summary($summary));
        $this->assertSame(['answer' => 'print(1)'], findbug::from_summary('print(1)'));
    }

    public function test_safe_lines_and_spec(): void {
        // BAD has 5 lines; ranges, single lines, other separators, lines outside the template and nonsense.
        $this->assertSame([1, 2, 3, 5], findbug::safe_lines("1-3; 5, 9, x, 0, 2", self::BAD));
        $this->assertSame([], findbug::safe_lines("", self::BAD));
        // The kept list is joined into ranges and never holds the line with the bug.
        $this->assertSame("1-2, 5", findbug::safe_spec("5, 1, 2, 3", self::BAD, 3));
        $this->assertSame("", findbug::safe_spec("3", self::BAD, 3));
    }
}

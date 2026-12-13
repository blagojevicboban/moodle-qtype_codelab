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
 * Unit tests for the notes of a teacher under the lines of an answer.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\local\notes
 */
final class notes_test extends \advanced_testcase {
    /**
     * A note is saved under its line and loaded in the order of the lines.
     */
    public function test_save_and_load(): void {
        $this->resetAfterTest();
        notes::save(7, 1, 3, 'Check the loop', 2, 5);
        $all = notes::save(7, 1, 1, 'Good name', 2, 5);
        $this->assertSame([1, 3], array_column($all, 'line'));
        $this->assertSame('Check the loop', $all[1]['text']);
        $this->assertSame([], notes::load(7, 2));
        $this->assertSame([], notes::load(8, 1));
    }

    /**
     * The same line again replaces the note, and an empty text removes it.
     */
    public function test_replace_and_remove(): void {
        $this->resetAfterTest();
        notes::save(7, 1, 2, 'first', 2, 5);
        $all = notes::save(7, 1, 2, '  second  ', 3, 5);
        $this->assertCount(1, $all);
        $this->assertSame('second', $all[0]['text']);
        $this->assertSame([], notes::save(7, 1, 2, '', 3, 5));
    }

    /**
     * A line outside of the answer is refused, and the number and the length of the notes are limited.
     */
    public function test_limits(): void {
        $this->resetAfterTest();
        try {
            notes::save(7, 1, 6, 'x', 2, 5);
            $this->fail('line 6 of 5');
        } catch (\invalid_parameter_exception $e) {
            $this->assertNotEmpty($e->getMessage());
        }
        $long = notes::save(7, 1, 1, str_repeat('a', 900), 2, 5);
        $this->assertSame(notes::MAX_LENGTH, \core_text::strlen($long[0]['text']));
        for ($line = 1; $line <= notes::MAX_NOTES; $line++) {
            notes::save(9, 1, $line, 'n', 2, notes::MAX_NOTES + 1);
        }
        $this->expectException(\moodle_exception::class);
        notes::save(9, 1, notes::MAX_NOTES + 1, 'one too many', 2, notes::MAX_NOTES + 1);
    }
}

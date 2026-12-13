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
 * Notes of a teacher under a line of the answer of a student.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_codelab\local;

/**
 * Notes of a teacher under a line of the answer of a student in a quiz review.
 *
 * @package    qtype_codelab
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class notes {
    /** @var int Longest note, in characters. */
    const MAX_LENGTH = 500;

    /** @var int Most notes of one answer. */
    const MAX_NOTES = 50;

    /**
     * The notes of an answer, by line.
     *
     * @param int $usageid
     * @param int $slot
     * @return array list of ['id', 'line', 'text']
     */
    public static function load(int $usageid, int $slot): array {
        global $DB;
        $out = [];
        $rows = $DB->get_records('qtype_codelab_notes', ['usageid' => $usageid, 'slot' => $slot], 'line, id');
        foreach ($rows as $row) {
            $out[] = ['id' => (int) $row->id, 'line' => (int) $row->line, 'text' => (string) $row->note];
        }
        return $out;
    }

    /**
     * Put a note under a line (replaces the note of that line by the same teacher); an empty text removes the notes of the
     * line.
     *
     * @param int $usageid
     * @param int $slot
     * @param int $line the line of the answer, from 1
     * @param string $text
     * @param int $userid the teacher
     * @param int $lines how many lines the answer has
     * @return array the notes of the answer
     */
    public static function save(int $usageid, int $slot, int $line, string $text, int $userid, int $lines): array {
        global $DB;
        if ($line < 1 || $line > max(1, $lines)) {
            throw new \invalid_parameter_exception('line');
        }
        $text = trim($text);
        $DB->delete_records('qtype_codelab_notes', ['usageid' => $usageid, 'slot' => $slot, 'line' => $line]);
        if ($text !== '') {
            if ($DB->count_records('qtype_codelab_notes', ['usageid' => $usageid, 'slot' => $slot]) >= self::MAX_NOTES) {
                throw new \moodle_exception('noteslimit', 'qtype_codelab');
            }
            $DB->insert_record('qtype_codelab_notes', (object) [
                'usageid' => $usageid,
                'slot' => $slot,
                'line' => $line,
                'note' => \core_text::substr($text, 0, self::MAX_LENGTH),
                'userid' => $userid,
                'timecreated' => time(),
            ]);
        }
        return self::load($usageid, $slot);
    }
}

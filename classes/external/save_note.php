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
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use qtype_codelab\local\notes;

/**
 * A note of a teacher under a line of the answer of a student, in the review of a quiz attempt.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class save_note extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'usageid' => new external_value(PARAM_INT, 'The question usage of the quiz attempt'),
            'slot' => new external_value(PARAM_INT, 'The slot of the question'),
            'line' => new external_value(PARAM_INT, 'The line of the answer, from 1'),
            'text' => new external_value(PARAM_TEXT, 'The note; empty removes the note of the line'),
        ]);
    }

    /**
     * Save the note.
     *
     * Only someone who may see the reports of the quiz may write notes, and only on the answer of a CodeLab question
     * in a quiz attempt.
     *
     * @param int $usageid
     * @param int $slot
     * @param int $line
     * @param string $text
     * @return array the notes of the answer
     */
    public static function execute(int $usageid, int $slot, int $line, string $text): array {
        global $CFG, $USER;
        require_once($CFG->dirroot . '/question/engine/lib.php');
        $params = self::validate_parameters(
            self::execute_parameters(),
            ['usageid' => $usageid, 'slot' => $slot, 'line' => $line, 'text' => $text]
        );
        $quba = \question_engine::load_questions_usage_by_activity($params['usageid']);
        $context = $quba->get_owning_context();
        self::validate_context($context);
        if ($quba->get_owning_component() !== 'mod_quiz' || $context->contextlevel !== CONTEXT_MODULE) {
            throw new \moodle_exception('nopermissions', 'error', '', 'notes');
        }
        require_capability('mod/quiz:viewreports', $context);
        $qa = $quba->get_question_attempt($params['slot']);
        if ($qa->get_question(false)->qtype->name() !== 'codelab') {
            throw new \moodle_exception('nopermissions', 'error', '', 'notes');
        }
        $answer = (string) $qa->get_last_qt_var('answer');
        $lines = substr_count(str_replace("\r\n", "\n", $answer), "\n") + 1;
        $saved = notes::save($params['usageid'], $params['slot'], $params['line'], $params['text'], (int) $USER->id, $lines);
        return ['notes' => $saved];
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'notes' => new external_multiple_structure(new external_single_structure([
                'id' => new external_value(PARAM_INT, 'Id of the note'),
                'line' => new external_value(PARAM_INT, 'The line'),
                'text' => new external_value(PARAM_TEXT, 'The note'),
            ])),
        ]);
    }
}

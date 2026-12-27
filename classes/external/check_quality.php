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
use qtype_codelab\local\attempt_access;
use qtype_codelab\local\quality;

/**
 * The code quality of an answer for Run the tests in an attempt: memory errors on the visible tests and warnings of the
 * compiler. It is only shown: the grade always comes from a check of the submitted answer.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class check_quality extends external_api {
    /** @var int Checks one user may ask in a minute. */
    const PER_MINUTE = 10;

    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'usageid' => new external_value(PARAM_INT, 'The question usage of the attempt'),
            'slot' => new external_value(PARAM_INT, 'The slot of the question'),
            'answer' => new external_value(PARAM_RAW, 'The program of the student'),
        ]);
    }

    /**
     * Check the program.
     *
     * @param int $usageid
     * @param int $slot
     * @param string $answer
     * @return array ok and messages
     */
    public static function execute(int $usageid, int $slot, string $answer): array {
        global $CFG, $USER;
        require_once($CFG->dirroot . '/question/engine/lib.php');
        require_once($CFG->dirroot . '/question/type/codelab/question.php');
        $params = self::validate_parameters(
            self::execute_parameters(),
            ['usageid' => $usageid, 'slot' => $slot, 'answer' => $answer]
        );
        $quba = \question_engine::load_questions_usage_by_activity($params['usageid']);
        self::validate_context($quba->get_owning_context());
        $question = attempt_access::question($quba, $params['slot'], 'check quality');
        $quality = quality::of($question);
        if (!$quality || !$question->showtests) {
            throw new \moodle_exception('nopermissions', 'error', '', 'check quality');
        }
        if (trim($params['answer']) === '' || strlen($params['answer']) > \tiny_codelab\local\jobe::MAX_SIZE) {
            throw new \invalid_parameter_exception('answer');
        }
        // Each ask runs programs on the server.
        if (!attempt_access::allow('quality' . $USER->id, self::PER_MINUTE)) {
            throw new \moodle_exception('checker_limit', 'qtype_codelab');
        }
        $visible = array_values(array_filter($question->tests, fn($tc) => !$tc['hidden']));
        $found = $quality->check($question, $params['answer'], $visible);
        if ($found['status'] !== quality::DONE) {
            return ['ok' => false, 'messages' => [get_string('checker_unavailable', 'qtype_codelab')]];
        }
        $messages = quality::messages($found);
        return ['ok' => !$messages, 'messages' => $messages ?: [get_string('quality_ok', 'qtype_codelab')]];
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'ok' => new external_value(PARAM_BOOL, 'Whether nothing was found'),
            'messages' => new external_multiple_structure(new external_value(PARAM_RAW, 'What was found, as text')),
        ]);
    }
}

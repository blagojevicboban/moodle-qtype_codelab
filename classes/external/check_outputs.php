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
use qtype_codelab\local\checker;

/**
 * What the checker script of a question says about outputs of its visible tests, for Run the tests in an attempt. The
 * outputs come from the browser, so the answer is only shown: the grade always comes from a run on the server.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class check_outputs extends external_api {
    /** @var int Checks one user may ask in a minute. */
    const PER_MINUTE = 20;

    /** @var int Longest output, in bytes. */
    const MAX_OUTPUT = 1000000;

    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'usageid' => new external_value(PARAM_INT, 'The question usage of the attempt'),
            'slot' => new external_value(PARAM_INT, 'The slot of the question'),
            'outputs' => new external_multiple_structure(new external_single_structure([
                'test' => new external_value(PARAM_INT, 'Position of the test among the visible tests, from 0'),
                'output' => new external_value(PARAM_RAW, 'What the program printed'),
            ])),
        ]);
    }

    /**
     * Run the script on the outputs.
     *
     * @param int $usageid
     * @param int $slot
     * @param array $outputs
     * @return array error and verdicts
     */
    public static function execute(int $usageid, int $slot, array $outputs): array {
        global $CFG, $USER;
        require_once($CFG->dirroot . '/question/engine/lib.php');
        require_once($CFG->dirroot . '/question/type/codelab/question.php');
        $params = self::validate_parameters(
            self::execute_parameters(),
            ['usageid' => $usageid, 'slot' => $slot, 'outputs' => $outputs]
        );
        $quba = \question_engine::load_questions_usage_by_activity($params['usageid']);
        self::validate_context($quba->get_owning_context());
        $question = attempt_access::question($quba, $params['slot'], 'check outputs');
        $checker = checker::of($question);
        if (!$checker || !$question->showtests) {
            throw new \moodle_exception('nopermissions', 'error', '', 'check outputs');
        }
        $visible = array_values(array_filter($question->tests, fn($tc) => !$tc['hidden'] && empty($tc['unknown'])));
        $cases = [];
        foreach ($params['outputs'] as $given) {
            $tc = $visible[$given['test']] ?? null;
            if (!$tc || isset($cases[$given['test']]) || strlen($given['output']) > self::MAX_OUTPUT) {
                throw new \invalid_parameter_exception('outputs');
            }
            $cases[$given['test']] = ['stdin' => $tc['stdin'], 'actual' => $given['output'], 'expected' => $tc['expected']];
        }
        // Each ask runs a program on the server.
        if (!attempt_access::allow('outputs' . $USER->id, self::PER_MINUTE)) {
            throw new \moodle_exception('checker_limit', 'qtype_codelab');
        }
        $checked = $checker->check(array_values($cases));
        if ($checked['status'] !== 'ok') {
            // Only the teacher, in the preview, sees why: the message may quote the script.
            $teacher = $quba->get_owning_component() === 'core_question_preview';
            return ['error' => $teacher && $checked['status'] === checker::FAILED
                ? get_string('checker_error', 'qtype_codelab', $checked['error'])
                : get_string('checker_unavailable', 'qtype_codelab'), 'verdicts' => []];
        }
        $verdicts = [];
        foreach (array_keys($cases) as $n => $test) {
            $verdict = $checked['verdicts'][$n];
            $verdicts[] = ['test' => $test, 'percent' => checker::percent($verdict['fraction']), 'message' => $verdict['message']];
        }
        return ['error' => '', 'verdicts' => $verdicts];
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'error' => new external_value(PARAM_RAW, 'Why the outputs could not be checked, or an empty text'),
            'verdicts' => new external_multiple_structure(new external_single_structure([
                'test' => new external_value(PARAM_INT, 'Position of the test among the visible tests, from 0'),
                'percent' => new external_value(PARAM_INT, 'How right the output is, 0 to 100'),
                'message' => new external_value(PARAM_RAW, 'Message of the script for the student'),
            ])),
        ]);
    }
}

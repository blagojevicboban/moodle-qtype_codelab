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
use qtype_codelab\local\params;

/**
 * The variants of a question for the form: the values the parameters give, before the question is saved. Nothing is run.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class preview_variants extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Context of the question bank'),
            'params' => new external_value(PARAM_RAW, 'Parameters as the teacher wrote them'),
            'count' => new external_value(PARAM_INT, 'Number of variants'),
            'seed' => new external_value(PARAM_INT, 'Seed of the variants'),
        ]);
    }

    /**
     * The variants.
     *
     * @param int $contextid
     * @param string $params
     * @param int $count
     * @param int $seed
     * @return array
     */
    public static function execute(int $contextid, string $params, int $count, int $seed): array {
        $given = self::validate_parameters(
            self::execute_parameters(),
            ['contextid' => $contextid, 'params' => $params, 'count' => $count, 'seed' => $seed]
        );
        $context = \context::instance_by_id($given['contextid']);
        self::validate_context($context);
        if (!has_any_capability(['moodle/question:add', 'moodle/question:editmine', 'moodle/question:editall'], $context)) {
            throw new \required_capability_exception($context, 'moodle/question:add', 'nopermissions', '');
        }
        $parsed = params::parse($given['params']);
        if ($parsed['badline']) {
            $error = get_string('params_badline', 'qtype_codelab', $parsed['badline']);
            return ['error' => $error, 'names' => [], 'rows' => []];
        }
        $rows = [];
        foreach (params::pick($parsed['groups'], $given['seed'], $given['count']) as $n => $values) {
            $rows[] = ['number' => $n + 1, 'values' => array_values($values)];
        }
        return ['error' => '', 'names' => params::names($parsed['groups']), 'rows' => $rows];
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'error' => new external_value(PARAM_RAW, 'What is wrong with the parameters, empty otherwise'),
            'names' => new external_multiple_structure(new external_value(PARAM_RAW, 'Name of a parameter')),
            'rows' => new external_multiple_structure(new external_single_structure([
                'number' => new external_value(PARAM_INT, 'Number of the variant'),
                'values' => new external_multiple_structure(new external_value(PARAM_RAW, 'Value, in the order of the names')),
            ])),
        ]);
    }
}

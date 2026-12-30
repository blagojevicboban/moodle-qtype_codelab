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
use qtype_codelab\local\grader;
use qtype_codelab\local\params;
use qtype_codelab\local\suggest;

/**
 * Tests for the question form: inputs of edge cases from the AI of the site (mode ai), or random inputs of a generator in
 * Python (mode random), each run on the model solution, whose output is the expected output.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class suggest_tests extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Context of the question bank'),
            'mode' => new external_value(PARAM_ALPHA, 'ai or random'),
            'language' => new external_value(PARAM_ALPHANUMEXT, 'Language of the question'),
            'questiontext' => new external_value(PARAM_RAW, 'Question text', VALUE_DEFAULT, ''),
            'solution' => new external_value(PARAM_RAW, 'Model solution'),
            'prefix' => new external_value(PARAM_RAW, 'Hidden code before', VALUE_DEFAULT, ''),
            'suffix' => new external_value(PARAM_RAW, 'Hidden code after', VALUE_DEFAULT, ''),
            'files' => new external_value(PARAM_RAW, 'Input files as JSON [{name, text}]', VALUE_DEFAULT, '[]'),
            'generator' => new external_value(PARAM_RAW, 'Generator of inputs in Python (mode random)', VALUE_DEFAULT, ''),
            'count' => new external_value(PARAM_INT, 'Random inputs', VALUE_DEFAULT, suggest::RANDOM),
            'params' => new external_value(PARAM_RAW, 'Parameters of the question', VALUE_DEFAULT, ''),
            'seed' => new external_value(PARAM_INT, 'Seed of the variants', VALUE_DEFAULT, 1),
            'dbsetup' => new external_value(PARAM_RAW, 'SQL of the database of a C# program', VALUE_DEFAULT, ''),
        ]);
    }

    /**
     * Suggest or generate inputs and run the model solution on them.
     *
     * @param int $contextid
     * @param string $mode
     * @param string $language
     * @param string $questiontext
     * @param string $solution
     * @param string $prefix
     * @param string $suffix
     * @param string $files
     * @param string $generator
     * @param int $count
     * @param string $params parameters of the question: the solution runs with the values of the first variant
     * @param int $seed
     * @param string $dbsetup
     * @return array
     */
    public static function execute(
        int $contextid,
        string $mode,
        string $language,
        string $questiontext,
        string $solution,
        string $prefix = '',
        string $suffix = '',
        string $files = '[]',
        string $generator = '',
        int $count = suggest::RANDOM,
        string $params = '',
        int $seed = 1,
        string $dbsetup = ''
    ): array {
        global $USER, $CFG;
        require_once($CFG->dirroot . '/question/type/codelab/questiontype.php');
        $given = compact(
            'contextid',
            'mode',
            'language',
            'questiontext',
            'solution',
            'prefix',
            'suffix',
            'files',
            'generator',
            'count',
            'params',
            'seed',
            'dbsetup'
        );
        $params = self::validate_parameters(self::execute_parameters(), $given);
        $context = \context::instance_by_id($params['contextid']);
        self::validate_context($context);
        if (!has_any_capability(['moodle/question:add', 'moodle/question:editmine', 'moodle/question:editall'], $context)) {
            throw new \required_capability_exception($context, 'moodle/question:add', 'nopermissions', '');
        }
        if (!in_array($params['language'], \qtype_codelab::LANGUAGES, true) || trim($params['solution']) === '') {
            return ['items' => [], 'message' => get_string('suggestnosolution', 'qtype_codelab')];
        }
        $q = (object) ['dbsetup' => $params['dbsetup'], 'language' => $params['language'],
            'solution' => $params['solution'], 'prefix' => $params['prefix'],
            'suffix' => $params['suffix'], 'files' => grader::decode_files($params['files']),
            'values' => params::pick(params::parse($params['params'])['groups'], $params['seed'], 1)[0] ?? []];
        if ($params['mode'] === 'random') {
            return self::random($q, $params['generator'], $params['count']);
        }
        if (!suggest::available($context)) {
            return ['items' => [], 'message' => get_string('suggestnoai', 'qtype_codelab')];
        }
        if (!\core_ai\manager::get_user_policy_status((int) $USER->id)) {
            throw new \moodle_exception('suggestpolicy', 'qtype_codelab');
        }
        $action = new \core_ai\aiactions\generate_text(
            contextid: $context->id,
            userid: (int) $USER->id,
            prompttext: suggest::prompt(
                get_string('lang_' . $params['language'], 'qtype_codelab'),
                $params['questiontext'],
                $params['solution']
            ),
        );
        try {
            $response = \core\di::get(\core_ai\manager::class)->process_action($action);
        } catch (\Throwable $e) {
            return ['items' => [], 'message' => get_string('suggestfailed', 'qtype_codelab', $e->getMessage())];
        }
        if (!$response->get_success()) {
            return ['items' => [], 'message' => get_string('suggestfailed', 'qtype_codelab', $response->get_errormessage())];
        }
        $inputs = suggest::parse((string) ($response->get_response_data()['generatedcontent'] ?? ''));
        if (!$inputs) {
            return ['items' => [], 'message' => get_string('suggestnone', 'qtype_codelab')];
        }
        $items = suggest::run_solution($q, array_column($inputs, 'stdin'));
        foreach ($items as $i => &$item) {
            $item['why'] = $inputs[$i]['why'];
        }
        return ['items' => $items, 'message' => ''];
    }

    /**
     * Random inputs of the generator, and the model solution on each.
     *
     * @param \stdClass $q
     * @param string $generator
     * @param int $count
     * @return array
     */
    protected static function random(\stdClass $q, string $generator, int $count): array {
        if (trim($generator) === '') {
            return ['items' => [], 'message' => get_string('randomnogenerator', 'qtype_codelab')];
        }
        $count = max(1, min(suggest::MAX_RANDOM, $count));
        $client = \qtype_codelab\local\question_jobe::client_for('python', 0, 0);
        $run = ($client ?? new \tiny_codelab\local\jobe())->run('python', suggest::generator_program($generator, $count));
        if (($run['status'] ?? '') !== 'ok') {
            $error = trim(($run['cmpinfo'] ?? '') . "\n" . ($run['stderr'] ?? ''));
            return ['items' => [], 'message' => get_string('randomgeneratorfailed', 'qtype_codelab', $error)];
        }
        $inputs = suggest::generated((string) $run['stdout']);
        $items = suggest::run_solution($q, $inputs);
        foreach ($items as $i => &$item) {
            $item['why'] = '#' . ($i + 1);
        }
        return ['items' => $items, 'message' => ''];
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'items' => new external_multiple_structure(new external_single_structure([
                'stdin' => new external_value(PARAM_RAW, 'Input'),
                'why' => new external_value(PARAM_TEXT, 'The case (AI) or the number of the random input'),
                'expected' => new external_value(PARAM_RAW, 'Output of the model solution'),
                'status' => new external_value(PARAM_ALPHA, 'Status of the run of the solution (ok when it ran)'),
                'error' => new external_value(PARAM_RAW, 'Compiler message or error output of a failed run'),
            ])),
            'message' => new external_value(PARAM_TEXT, 'Why there is nothing, empty otherwise'),
        ]);
    }
}

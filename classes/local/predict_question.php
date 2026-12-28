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

use question_attempt;
use question_state;

/**
 * Predict the output: the student reads the program (the starting code) and writes what it prints for the input of each
 * test. The grade is the share of the weight of the right outputs, compared as text: no program runs for the grade.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class predict_question extends \qtype_codelab_question {
    /** @var string line between the outputs in the summary of an answer */
    const SEPARATOR = "\n---\n";

    /**
     * Languages whose output is not text a student can write from the program.
     */
    const NOT_FOR = ['mysql', 'web'];

    #[\Override]
    public function make_behaviour(question_attempt $qa, $preferredbehaviour) {
        return \question_graded_automatically::make_behaviour($qa, $preferredbehaviour);
    }

    #[\Override]
    public function get_renderer(\moodle_page $page) {
        return $page->get_renderer('qtype_codelab', 'predict');
    }

    /**
     * The name of the field with the output for a test.
     *
     * @param int $i index of the test
     * @return string
     */
    public static function field(int $i): string {
        return 'p' . $i;
    }

    /**
     * The program the student reads: whole, with the code before and after.
     *
     * @return string
     */
    public function whole_program(): string {
        return grader::program((string) $this->prefix, (string) $this->template, (string) $this->suffix, (string) $this->language);
    }

    #[\Override]
    public function get_expected_data() {
        $data = [];
        foreach (array_keys($this->tests) as $i) {
            $data[self::field($i)] = PARAM_RAW;
        }
        return $data;
    }

    /**
     * The outputs the student wrote, one for each test.
     *
     * @param array $response
     * @return string[]
     */
    public function predictions(array $response): array {
        return array_map(
            fn($i) => grader::unix((string) ($response[self::field($i)] ?? '')),
            array_keys($this->tests)
        );
    }

    /**
     * Whether each output is right. A line end after the last line does not count: the student does not see it.
     *
     * @param array $response
     * @return array[] ['passed' => bool] for each test
     */
    public function prediction_results(array $response): array {
        $results = [];
        foreach ($this->predictions($response) as $i => $got) {
            $results[$i] = ['passed' => trim($got) !== '' && grader::matches(
                rtrim((string) $this->tests[$i]['expected'], "\n"),
                rtrim($got, "\n"),
                (string) $this->comparison,
                (float) $this->tolerance
            )];
        }
        return $results;
    }

    #[\Override]
    public function grade_response(array $response) {
        if ($this->lostvariant || array_filter($this->tests, fn($tc) => !empty($tc['unknown']))) {
            return [0, question_state::$needsgrading];
        }
        $fraction = grader::fraction($this->tests, $this->prediction_results($response));
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    #[\Override]
    public function summarise_response(array $response) {
        $written = $this->predictions($response);
        return trim(implode('', $written)) === '' ? null
            : implode(self::SEPARATOR, array_map(fn($text) => rtrim($text, "\n"), $written));
    }

    #[\Override]
    public function un_summarise_response(string $summary) {
        $response = [];
        foreach ($summary === '' ? [] : explode(self::SEPARATOR, $summary) as $i => $text) {
            $response[self::field($i)] = $text;
        }
        return $response;
    }

    #[\Override]
    public function get_correct_response() {
        $response = [];
        foreach ($this->tests as $i => $tc) {
            $response[self::field($i)] = rtrim((string) $tc['expected'], "\n");
        }
        return $response;
    }

    #[\Override]
    public function is_complete_response(array $response) {
        return !in_array('', array_map('trim', $this->predictions($response)), true);
    }

    #[\Override]
    public function is_gradable_response(array $response) {
        return trim(implode('', $this->predictions($response))) !== '';
    }

    #[\Override]
    public function get_validation_error(array $response) {
        return $this->is_complete_response($response) ? '' : get_string('predict_empty', 'qtype_codelab');
    }

    #[\Override]
    public function is_same_response(array $prevresponse, array $newresponse) {
        return $this->predictions($prevresponse) === $this->predictions($newresponse);
    }
}

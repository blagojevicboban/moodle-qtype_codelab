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

namespace qtype_codelab\output;

use html_writer;
use qtype_codelab\local\grader;
use qtype_codelab\local\predict_question;
use question_attempt;
use question_display_options;
use tiny_codelab\local\binary;

/**
 * Renders a Predict the output question: the program, which the student reads, and a field for the output of each test.
 * In the review the program can be run and stepped through (qtype_codelab/predict).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class predict_renderer extends \qtype_renderer {
    #[\Override]
    public function formulation_and_controls(question_attempt $qa, question_display_options $options) {
        /** @var predict_question $question */
        $question = $qa->get_question();
        $language = (string) $question->language;
        $several = count($question->tests) > 1;
        $results = $question->prediction_results($qa->get_last_qt_data());
        $rows = [];
        foreach ($question->tests as $i => $tc) {
            $name = $qa->get_qt_field_name(predict_question::field($i));
            $graded = $options->correctness && $qa->get_state()->is_finished();
            $rows[] = [
                'title' => $several ? get_string('test', 'qtype_codelab') . ' ' . ($i + 1) : '',
                'code' => $tc['code'],
                'args' => $tc['args'],
                'setup' => $question->language === 'csharp' ? $tc['setup'] : '',
                'stdin' => rtrim($tc['stdin'], "\n"),
                'name' => $name,
                // A browser drops a line end right after the tag.
                'value' => "\n" . $qa->get_last_qt_var(predict_question::field($i), ''),
                'readonly' => (bool) $options->readonly,
                'graded' => $graded,
                'right' => $graded && $results[$i]['passed'],
            ];
        }
        $id = html_writer::random_id('qtype_codelab_predict');
        $out = html_writer::div($question->format_questiontext($qa), 'qtext');
        $out .= $this->render_from_template('qtype_codelab/predict', [
            'id' => $id,
            'program' => $question->whole_program(),
            'dbsetup' => (string) $question->dbsetup,
            'files' => array_map(fn($file) => ['name' => $file['name'], 'text' => isset($file['encoding'])
                ? implode("\n", binary::lines(binary::bytes($file))) : $file['text']], $question->files),
            'rows' => $rows,
        ]);
        if ($qa->get_state() == \question_state::$invalid) {
            $out .= html_writer::div($question->get_validation_error($qa->get_last_qt_data()), 'validationerror');
        }

        // Running the program shows the answer: only where the review shows the right answer.
        $canrun = $options->readonly && $options->rightanswer && $qa->get_state()->is_finished();
        $context = $options->context->contextlevel == CONTEXT_USER ? $this->page->context : $options->context;
        $runtime = \tiny_codelab\local\runtime::config();
        $this->page->requires->js_call_amd('qtype_codelab/predict', 'init', [$id, [
            'lang' => $language,
            'contextid' => $context->id,
            'run' => $canrun ? [
                'tests' => array_map(
                    fn($tc) => ['stdin' => $tc['stdin'], 'args' => $tc['args'], 'code' => $tc['code'], 'setup' => $tc['setup']],
                    $question->tests_to_run()
                ),
                'files' => $question->files,
                'compiler' => (string) $question->compiler,
                'std' => (string) $question->std,
                'pyodide' => $runtime['pyodide'],
                'interactive' => $runtime['interactive'] ?? [],
            ] : null,
        ]]);
        return $out;
    }

    #[\Override]
    public function specific_feedback(question_attempt $qa) {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        if (!$question->is_gradable_response($response)) {
            return '';
        }
        $passed = count(array_filter($question->prediction_results($response), fn($r) => $r['passed']));
        return html_writer::div(get_string('predict_summary', 'qtype_codelab', [
            'passed' => $passed,
            'total' => count($question->tests),
        ]), 'qtype_codelab-summary fw-bold');
    }

    #[\Override]
    public function correct_response(question_attempt $qa) {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $results = $question->prediction_results($response);
        $rows = [];
        foreach ($question->predictions($response) as $i => $got) {
            $expected = rtrim($question->tests[$i]['expected'], "\n");
            $got = rtrim($got, "\n");
            // The first line that differs is marked in both outputs.
            $differs = $results[$i]['passed'] ? null : grader::first_difference($expected, $got, (string) $question->comparison);
            $rows[] = [
                'number' => $i + 1,
                'expected' => ['lines' => grader::display_lines($expected, $differs)],
                'got' => ['lines' => grader::display_lines($got, $differs)],
            ];
        }
        return $this->render_from_template('qtype_codelab/predictanswer', ['rows' => $rows]);
    }
}

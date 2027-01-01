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
 * CodeLab question renderer.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_codelab\local\checker;
use qtype_codelab\local\constraints;
use qtype_codelab\local\grader;
use qtype_codelab\local\history;
use qtype_codelab\local\quality;

/**
 * Renders the question text, the code editor (a text area that qtype_codelab/attempt turns into a Monaco editor) and,
 * in the feedback, the results of the tests.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_codelab_renderer extends qtype_renderer {
    /**
     * Generate the display of the question formulation and the response controls.
     *
     * @param question_attempt $qa the attempt
     * @param question_display_options $options display options
     * @return string HTML
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options) {
        $question = $qa->get_question();
        $inputname = $qa->get_qt_field_name('answer');
        $answer = $qa->get_last_qt_var('answer');
        if ($answer === null) {
            $answer = (string) $question->template;
        }
        $langname = get_string('lang_' . $question->language, 'qtype_codelab');

        $result = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $result .= $this->findbug_lines($qa, $options);
        $result .= $options->readonly ? '' : $this->quality_note($question);
        $blanksfield = '';
        if ($question->blanks !== '' && !$options->readonly) {
            $result .= html_writer::div(get_string('blanks_instruction', 'qtype_codelab'), 'qtype_codelab-blanksnote mb-2');
            $blanksname = $qa->get_qt_field_name('blanks');
            $blanksfield = html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $blanksname, 'id' => $blanksname,
                'value' => (string) $qa->get_last_qt_var('blanks')]);
        }
        $attrs = [
            'name' => $inputname,
            'id' => $inputname,
            'class' => 'qtype_codelab_answer form-control font-monospace',
            'rows' => 15,
            'spellcheck' => 'false',
        ];
        if ($options->readonly) {
            $attrs['readonly'] = 'readonly';
        }
        $label = html_writer::label(get_string('answerlabel', 'qtype_codelab', $langname), $inputname);
        // How the answer is written is recorded (the timeline of the review): the snapshots since this page opened.
        $recording = !$options->readonly && history::enabled((bool) $question->history);
        $historyfield = '';
        if ($recording) {
            $historyfield = html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $qa->get_qt_field_name('history'),
                'id' => $qa->get_qt_field_name('history'), 'value' => ''])
                . html_writer::div(get_string('historynotice', 'qtype_codelab'), 'qtype_codelab-historynotice text-muted small');
        }
        $result .= html_writer::div(
            // A browser drops a line end right after the tag: an answer that starts with an empty line needs one more.
            $label . html_writer::tag('textarea', (str_starts_with($answer, "\n") ? "\n" : '') . s($answer), $attrs)
                . $blanksfield . $historyfield,
            'ablock qtype_codelab-answer',
            ['id' => $inputname . '_codelab']
        );
        $result .= $this->timeline($qa, $options);

        if ($qa->get_state() == question_state::$invalid) {
            // An answer with code is invalid only when Jobe failed during Check (see is_complete_response); the
            // failure is not kept, so it is not asked again here.
            $response = ['answer' => $answer, 'bugline' => (int) $qa->get_last_qt_var('bugline'),
                'blanks' => (string) $qa->get_last_qt_var('blanks')];
            $error = $question->is_gradable_response($response) && (!$question->findbug || $response['bugline'] > 0)
                && $question->blanks_error($response) === ''
                ? get_string('checkfailed', 'qtype_codelab')
                : $question->get_validation_error($response);
            $result .= html_writer::nonempty_tag('div', $error, ['class' => 'validationerror']);
        }

        // Only the tests that are not hidden reach the browser.
        $tests = [];
        if ($question->showtests && !$options->readonly) {
            foreach ($question->tests_to_run() as $tc) {
                if (!$tc['hidden'] && empty($tc['unknown'])) {
                    $tests[] = ['stdin' => $tc['stdin'], 'expected' => $tc['expected'], 'code' => $tc['code'] ?? '',
                        'args' => $tc['args'] ?? '', 'outfile' => $tc['outfile'] ?? '', 'outexpected' => $tc['outexpected'] ?? '',
                        'outbinary' => !empty($tc['outbinary']),
                        'setup' => $question->language === 'csharp' ? $tc['setup'] ?? '' : ''];
                }
            }
        }
        // The preview of a question keeps its usage in the context of the user, where a teacher has no role: Run, Run the
        // tests and the AI explanations are then checked in the context of the page (the course or the question bank).
        $context = $options->context->contextlevel == CONTEXT_USER ? $this->page->context : $options->context;
        // The arguments of the first test that has them are the start of the field of the student's Run; a hidden test
        // keeps its own to itself.
        $argtests = array_values(array_filter($question->tests, fn($tc) => ($tc['args'] ?? '') !== ''));
        $this->page->requires->js_call_amd('qtype_codelab/attempt', 'init', [[
            'textareaid' => $inputname,
            'hasargs' => !empty($argtests) && !in_array($question->language, ['mysql', 'web'], true),
            'args' => $argtests && !$argtests[0]['hidden'] ? $argtests[0]['args'] : '',
            'lang' => $question->language,
            'readonly' => (bool) $options->readonly,
            'noassist' => (bool) $question->noassist,
            'nopaste' => !$options->readonly && $question->nopaste,
            'history' => $recording ? $qa->get_qt_field_name('history') : '',
            // A Parsons problem: the shuffled lines (the same for this attempt each time the page opens).
            'parsons' => $question->parsons && !$options->readonly ? \qtype_codelab\local\parsons::blocks(
                (string) $question->solution,
                (string) $question->distractors,
                $qa->get_usage_id() . '/' . $qa->get_slot(),
                (int) $question->gaps,
                (string) $question->language
            ) : null,
            // Check order of a Parsons problem: the service needs the attempt (usage and slot).
            'ordercheck' => $question->parsons && $question->ordercheck && !$options->readonly
                ? ['usageid' => (int) $qa->get_usage_id(), 'slot' => (int) $qa->get_slot()] : null,
            // Find the bug: the buttons and the template, so that a click in the editor chooses a line (qtype_codelab/findbug).
            'findbug' => $question->findbug ? [
                'name' => $qa->get_qt_field_name('bugline'),
                'template' => (string) $question->template,
                'legend' => get_string('findbug_legend', 'qtype_codelab'),
                // Lines of the template that are not the bug: locked in the editor (the attempt, not the review).
                'safe' => $options->readonly ? [] : \qtype_codelab\local\findbug::safe_lines(
                    $question->bugsafe,
                    (string) $question->template
                ),
                // The review shows the line with the bug as a note in the editor, where the review options allow the right answer.
                'note' => $options->readonly && $options->rightanswer && $qa->get_state()->is_finished() ? [
                    'line' => (int) $question->bugline,
                    'right' => \qtype_codelab\local\findbug::line_right($qa->get_last_qt_var('bugline'), (int) $question->bugline),
                    'text' => get_string('findbug_linewrong', 'qtype_codelab', (int) $question->bugline),
                ] : null,
            ] : null,
            // Fill in the blanks: the given code, locked in the editor, and the lines in each place (qtype_codelab/blanks).
            'blanks' => $question->blanks === '' ? null : [
                'parts' => \qtype_codelab\local\blanks::parts($question->blanks),
                'counts' => (string) $qa->get_last_qt_var('blanks'),
                'field' => $options->readonly ? '' : $qa->get_qt_field_name('blanks'),
            ],
            // The prefix and the suffix shown as locked lines around the code (qtype_codelab/lockframe).
            'lockframe' => (bool) $question->lockframe,
            'prefix' => (string) $question->prefix,
            'suffix' => (string) $question->suffix,
            // C#: the tables and data of the program, for Run and for the list of the tables.
            'dbsetup' => (string) $question->dbsetup,
            'files' => $question->files,
            'compiler' => (string) $question->compiler,
            'std' => (string) $question->std,
            'tests' => $tests,
            'comparison' => (string) $question->comparison,
            'tolerance' => (float) $question->tolerance,
            // A checker script: Run the tests asks the service about the outputs. The script itself stays on the server.
            'checker' => $tests && checker::of($question)
                ? ['usageid' => (int) $qa->get_usage_id(), 'slot' => (int) $qa->get_slot()] : null,
            // Code quality: Run the tests also asks the service about memory errors and warnings.
            'quality' => $tests && quality::of($question)
                ? ['usageid' => (int) $qa->get_usage_id(), 'slot' => (int) $qa->get_slot()] : null,
            // Seconds a test may take; Run tests applies it to the times the runner reports (none from Jobe).
            'timelimit' => (float) $question->timelimit,
            'contextid' => $context->id,
            // Run and Step of a Python answer in the browser; the tests and the grade still come from Jobe.
            'pyodide' => \tiny_codelab\local\runtime::config()['pyodide'],
            // Run with the input typed while the program runs, on the interactive server of the site (if any).
            'interactive' => \tiny_codelab\local\runtime::config()['interactive'] ?? [],
            // AI explanations of errors, when the question allows them and the site offers them here.
            'aihints' => !$options->readonly && $question->aihints
                && \tiny_codelab\local\ai_hint::available($context, (int) $question->id),
            // Optional Lab Tutor character (local_labtutor), only when the teacher opted in via aihints.
            'tutor' => !$options->readonly && $question->aihints && class_exists('\\local_labtutor\\local\\tutor')
                ? \local_labtutor\local\tutor::config($context, (int) $question->id) : null,
            'questionid' => (int) $question->id,
            // Model solution for side-by-side diff in review, only when Moodle's review options allow rightanswer.
            'solution' => $options->readonly && $options->rightanswer && trim((string) $question->solution) !== ''
                ? (string) $question->solution : '',
            // The teacher in a quiz: the answers of the class and their analysis.
            'classwork' => $this->class_work($qa),
            // Notes of the teacher under the lines of the answer (qtype_codelab/notes).
            'notes' => $this->notes_config($qa, $options),
        ]]);
        return $result;
    }

    /**
     * Find the bug: the lines of the template to choose from.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string HTML, empty for another kind of question
     */
    protected function findbug_lines(question_attempt $qa, question_display_options $options): string {
        $question = $qa->get_question();
        if (!$question->findbug) {
            return '';
        }
        $name = $qa->get_qt_field_name('bugline');
        $chosen = (int) $qa->get_last_qt_var('bugline');
        // The right line is shown only in the review, when the question allows the right answer.
        $showright = $options->readonly && $options->rightanswer;
        $lines = [];
        foreach (explode("\n", rtrim(grader::unix((string) $question->template), "\n")) as $i => $text) {
            $number = $i + 1;
            $lines[] = [
                'number' => $number,
                'text' => $text,
                'inputid' => $name . $number,
                'name' => $name,
                'checked' => $chosen === $number,
                'disabled' => (bool) $options->readonly,
                'right' => $showright && $number === (int) $question->bugline,
                'label' => get_string('findbug_line', 'qtype_codelab', $number),
            ];
        }
        return $this->render_from_template('qtype_codelab/findbug', [
            'id' => $name . '_findbug',
            'instruction' => get_string('findbug_instruction', 'qtype_codelab'),
            'legend' => get_string('findbug_legend', 'qtype_codelab'),
            'lines' => $lines,
        ]);
    }

    /**
     * The notes of the teacher under the lines of the answer: shown in the review to the teacher, who may also write
     * them, and to the student where the review shows the comments of the teacher.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return array|null notes and, for the teacher, the usage and the slot to save them; null where there is nothing
     */
    protected function notes_config(question_attempt $qa, question_display_options $options): ?array {
        if (!$options->readonly) {
            return null;
        }
        $teacher = $this->class_work($qa) !== null;
        if (!$teacher && !$options->manualcomment) {
            return null;
        }
        $items = \qtype_codelab\local\notes::load((int) $qa->get_usage_id(), (int) $qa->get_slot());
        if (!$teacher && !$items) {
            return null;
        }
        return [
            'items' => $items,
            'edit' => $teacher,
            'usageid' => (int) $qa->get_usage_id(),
            'slot' => (int) $qa->get_slot(),
        ];
    }

    /**
     * The class work of this question for the teacher (the answers of the students and their analysis), when the
     * question is shown in a quiz to someone who may see its reports.
     *
     * @param question_attempt $qa
     * @return array|null cmid and slot for qtype_codelab_get_class_answers, or null
     */
    protected function class_work(question_attempt $qa): ?array {
        $cm = $this->page->cm;
        if (!$cm || $cm->modname !== 'quiz' || !$qa->get_slot()) {
            return null;
        }
        if (!has_capability('mod/quiz:viewreports', context_module::instance($cm->id))) {
            return null;
        }
        return ['cmid' => (int) $cm->id, 'slot' => (int) $qa->get_slot()];
    }

    /**
     * Whether the question is shown to a teacher: in a quiz whose reports the user may see, or in the preview.
     *
     * @param question_attempt $qa
     * @return bool
     */
    protected function is_teacher(question_attempt $qa): bool {
        return $this->class_work($qa) !== null || $this->page->pagetype === 'question-bank-previewquestion-preview';
    }

    /**
     * The timeline of how the answer was written, in the review for those who may see the reports of the quiz.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string HTML
     */
    protected function timeline(question_attempt $qa, question_display_options $options): string {
        if (!$options->readonly || !$this->class_work($qa)) {
            return '';
        }
        $snapshots = history::snapshots($qa->get_step_iterator(), (string) $qa->get_question()->template);
        if (!$snapshots) {
            return '';
        }
        $stats = history::stats($snapshots, (string) $qa->get_last_qt_var('answer'));
        $id = html_writer::random_id('qtype_codelab_timeline');
        $this->page->requires->js_call_amd(
            'qtype_codelab/history',
            'init',
            [$id, $snapshots, grader::unix((string) $qa->get_question()->template)]
        );
        return $this->render_from_template('qtype_codelab/timeline', [
            'id' => $id,
            'count' => count($snapshots),
            'facts' => [
                ['label' => get_string('historyruns', 'qtype_codelab'), 'value' => $stats['runs'] + $stats['tests']],
                ['label' => get_string('historychecks', 'qtype_codelab'), 'value' => $stats['checks']],
                ['label' => get_string('historyminutes', 'qtype_codelab'), 'value' => $stats['minutes']],
                ['label' => get_string('historypastes', 'qtype_codelab'), 'value' => $stats['pastes']],
                ['label' => get_string('historypasted', 'qtype_codelab'), 'value' => $stats['pasted'] . ' %'],
                ['label' => get_string('historyfixes', 'qtype_codelab'), 'value' => $stats['fixes']],
            ],
            'warning' => $stats['pasted'] >= 50,
        ]);
    }

    /**
     * Results of the tests: visible tests with their input, expected and actual output; hidden tests only passed or not.
     *
     * @param question_attempt $qa
     * @return string HTML
     */
    public function specific_feedback(question_attempt $qa) {
        return $this->findbug_feedback($qa) . $this->tests_feedback($qa);
    }

    /**
     * Find the bug: whether the line the student chose is the line with the bug, once the answer is graded.
     *
     * @param question_attempt $qa
     * @return string HTML, empty for another kind of question or an answer not graded yet
     */
    protected function findbug_feedback(question_attempt $qa): string {
        $question = $qa->get_question();
        if (!$question->findbug || !$qa->get_state()->is_finished()) {
            return '';
        }
        if (\qtype_codelab\local\findbug::line_right($qa->get_last_qt_var('bugline'), (int) $question->bugline)) {
            return html_writer::div(
                get_string('findbug_lineright', 'qtype_codelab'),
                'qtype_codelab-bugfeedback alert alert-success py-2'
            );
        }
        return html_writer::div(
            get_string('findbug_linewrong', 'qtype_codelab', (int) $question->bugline),
            'qtype_codelab-bugfeedback alert alert-warning py-2'
        );
    }

    /**
     * Results of the tests of the answer.
     *
     * @param question_attempt $qa
     * @return string HTML
     */
    protected function tests_feedback(question_attempt $qa): string {
        $question = $qa->get_question();
        $answer = $qa->get_last_qt_var('answer');
        if (!$question->has_tests() || $answer === null || trim($answer) === '') {
            return '';
        }
        $response = ['answer' => $answer, 'blanks' => (string) $qa->get_last_qt_var('blanks')];
        if ($question->blanks !== '' && $question->blank_zones($response) === null) {
            return html_writer::div(get_string('blanks_changed', 'qtype_codelab'), 'alert alert-warning');
        }
        $results = $question->test_results($response);
        if (grader::sandbox_failed($results)) {
            $message = get_string('sandboxfailed', 'qtype_codelab');
            // Why the checker script failed, only for the teacher: the message may quote the script.
            if ($results[0]['status'] === checker::FAILED && $this->is_teacher($qa)) {
                $message .= html_writer::tag(
                    'pre',
                    s(get_string('checker_error', 'qtype_codelab', $results[0]['stderr'])),
                    ['class' => 'qtype_codelab-checkererror mb-0 mt-2']
                );
            }
            return html_writer::div($message, 'qtype_codelab-sandbox alert alert-warning');
        }
        $out = '';
        $violations = constraints::check($question->own_code($response), (string) $question->language, (string) $question->rules);
        if (!empty($violations['forbid']) || !empty($violations['require'])) {
            $items = [];
            if (!empty($violations['forbid'])) {
                $items[] = get_string('rules_violated_forbid', 'qtype_codelab', implode(', ', $violations['forbid']));
            }
            if (!empty($violations['require'])) {
                $items[] = get_string('rules_violated_require', 'qtype_codelab', implode(', ', $violations['require']));
            }
            $items[] = get_string('rules_violated_penalty', 'qtype_codelab', (int) $violations['penalty']);
            $out .= html_writer::div(implode(' · ', $items), 'qtype_codelab-rules alert alert-warning py-2 mb-2');
        }
        $out .= $this->quality_feedback($question, $response);
        // When no test compiles, the answer itself does not: one message. With test code, a single test may not compile.
        if ($results && !array_filter($results, fn($r) => $r['status'] !== 'compile')) {
            $out .= html_writer::div(get_string('compileerror', 'qtype_codelab'), 'qtype_codelab-compile fw-bold');
            $out .= html_writer::tag('pre', s($results[0]['cmpinfo']), ['class' => 'qtype_codelab-cmpinfo']);
            return $out;
        }
        $passed = count(array_filter($results, fn($r) => $r['passed']));
        $out .= html_writer::div(
            get_string('testsummary', 'qtype_codelab', ['passed' => $passed, 'total' => count($results)]),
            'qtype_codelab-summary fw-bold mb-2'
        );

        $table = new html_table();
        $table->attributes['class'] = 'generaltable qtype_codelab-results';
        // The column of the test code only when a visible test has one.
        $withcode = (bool) array_filter($question->tests, fn($tc) => !$tc['hidden'] && ($tc['code'] ?? '') !== '');
        // A function test (assertions, no input and no expected output) has no columns of input and expected output:
        // when every visible test is one, the table has none.
        $isfunction = fn(array $tc) => \qtype_codelab\local\unittest::is_unit_test($question->language, $tc['code'] ?? '')
            && $question->language !== 'web' && ($tc['stdin'] ?? '') === '' && ($tc['expected'] ?? '') === ''
            && ($tc['outfile'] ?? '') === '';
        $onlyfunctions = !array_filter($question->tests, fn($tc) => !$tc['hidden'] && !$isfunction($tc));
        $table->head = array_merge(
            [get_string('test', 'qtype_codelab')],
            $withcode ? [get_string('testcode', 'qtype_codelab')] : [],
            $onlyfunctions ? [] : [get_string('teststdin', 'qtype_codelab'), get_string('testexpected', 'qtype_codelab')],
            [get_string('testgot', 'qtype_codelab'), '']
        );
        // Hidden tests are given only as a count, so their order does not tell which input failed.
        $hidden = ['passed' => 0, 'total' => 0];
        foreach ($question->tests as $i => $tc) {
            $r = ($results[$i] ?? []) + ['passed' => false, 'got' => '', 'status' => 'error', 'stderr' => '', 'time' => null,
                'memory' => null, 'slow' => false];
            if ($tc['hidden']) {
                $hidden['total']++;
                $hidden['passed'] += $r['passed'] ? 1 : 0;
                continue;
            }
            $mark = $r['passed']
                ? html_writer::span(get_string('passed', 'qtype_codelab'), 'badge bg-success')
                : html_writer::span(get_string('failed', 'qtype_codelab'), 'badge bg-danger');
            $percent = checker::percent((float) ($r['fraction'] ?? 0));
            if (!$r['passed'] && $percent > 0) {
                $mark = html_writer::span(get_string('partial', 'qtype_codelab', $percent), 'badge bg-warning text-dark');
            }
            // The time (and peak memory, runner 0.13.0+) of the test, when the server reported them.
            if ($r['time'] !== null) {
                $metrics = !empty($r['memory'])
                    ? get_string('testtimemem', 'qtype_codelab', [
                        'time' => self::seconds((float) $r['time']),
                        'memory' => self::megabytes((int) $r['memory']),
                    ])
                    : get_string('testtime', 'qtype_codelab', self::seconds((float) $r['time']));
                $mark .= html_writer::div($metrics, 'qtype_codelab-time small text-muted text-nowrap');
            }
            if ($isfunction($tc)) {
                $cell = new html_table_cell($this->function_result($r, (float) $question->timelimit));
                $cell->colspan = $onlyfunctions ? 1 : 3;
                $table->data[] = array_merge(
                    [$i + 1],
                    $withcode ? [html_writer::tag('pre', s($tc['code']))] : [],
                    [$cell, $mark]
                );
                continue;
            }
            $got = $r['got'];
            // The first line that differs is marked in both outputs; not when the program did not end well.
            $differs = $r['passed'] || $r['status'] !== 'ok'
                ? null : grader::first_difference($tc['expected'], $got, $question->comparison);
            if ($r['status'] !== 'ok') {
                $detail = $r['status'] === 'compile' ? ($r['cmpinfo'] ?? '') : $r['stderr'];
                $got .= ($got === '' ? '' : "\n") . get_string('status_' . $r['status'], 'tiny_codelab') .
                    ($detail !== '' ? "\n" . $detail : '');
            }
            // A right output that came too late: the output as it is, and why it failed under it.
            $slow = '';
            if ($r['slow']) {
                $slow = html_writer::div(get_string('tooslow', 'qtype_codelab', [
                    'time' => self::seconds((float) $r['time']),
                    'limit' => format_float((float) $question->timelimit, 2, true, true),
                ]), 'qtype_codelab-slow text-danger');
            }
            // What the checker script says about the output.
            $said = html_writer::nonempty_tag('div', s($r['message'] ?? ''), ['class' => 'qtype_codelab-message']);
            // SQL: the rows that are missing and the rows that should not be there.
            $rowdiff = '';
            if ($question->language === 'mysql' && !$r['passed'] && $r['status'] === 'ok') {
                $rowdiff = $this->row_difference($tc['expected'], $r['got']);
            }
            // The output file of the test, under both outputs.
            $wantfile = '';
            $gotfile = '';
            if (($tc['outfile'] ?? '') !== '') {
                $text = $r['file'] ?? null;
                $isbinary = !empty($r['filebinary']) || !empty($tc['outbinary']);
                $view = $isbinary ? grader::byte_lines($tc['outexpected'], (string) $text) : null;
                $line = !$isbinary && empty($r['filepassed']) && $text !== null
                    ? grader::first_difference($tc['outexpected'], $text, $question->comparison) : null;
                $title = html_writer::div(
                    s(get_string('outfilename', 'qtype_codelab', $tc['outfile'])),
                    'qtype_codelab-outfile small fw-bold'
                );
                $wantfile = $title . ($isbinary ? $this->byte_lines($view['expected'])
                    : $this->output_lines($tc['outexpected'], $line));
                if ($text === null) {
                    $gotfile = $title . html_writer::div(s(grader::no_file($tc, $r)), 'text-danger');
                } else if ($isbinary) {
                    $gotfile = $title . $this->byte_lines($view['got'])
                        . html_writer::nonempty_tag('div', s(grader::byte_note($view)), ['class' => 'text-danger']);
                } else {
                    $gotfile = $title . $this->output_lines($text, $line);
                }
            }
            $table->data[] = array_merge(
                [$i + 1],
                $withcode ? [html_writer::tag('pre', s($tc['code'] ?? ''))] : [],
                [
                    html_writer::tag('pre', s($tc['stdin'])),
                    $this->output_lines($tc['expected'], $differs) . $wantfile,
                    $this->output_lines($got, $differs) . $gotfile . $said . $slow . $rowdiff,
                    $mark,
                ]
            );
        }
        if ($table->data) {
            $out .= html_writer::table($table);
        }
        if ($hidden['total']) {
            $out .= html_writer::div(get_string('hiddensummary', 'qtype_codelab', $hidden), 'qtype_codelab-hidden');
        }
        return $out;
    }

    /**
     * What a part of the mark is taken for, before the student answers.
     *
     * @param qtype_codelab_question $question
     * @return string HTML
     */
    protected function quality_note(qtype_codelab_question $question): string {
        $quality = $question->has_tests() ? quality::of($question) : null;
        $items = array_filter([
            $quality && $quality->safety ? get_string('quality_notesafety', 'qtype_codelab', $quality->safety) : '',
            $quality && $quality->warnings ? get_string('quality_notewarnings', 'qtype_codelab', $quality->warnings) : '',
        ]);
        return html_writer::nonempty_tag('div', implode(' ', $items), ['class' => 'qtype_codelab-qualitynote mb-2']);
    }

    /**
     * The memory errors and warnings found in an answer, and how much of the mark they take.
     *
     * @param qtype_codelab_question $question
     * @param array $response
     * @return string HTML
     */
    protected function quality_feedback(qtype_codelab_question $question, array $response): string {
        $found = $question->quality_result($response);
        if ($found === null) {
            return '';
        }
        if ($found['status'] !== quality::DONE) {
            return html_writer::div(get_string('sandboxfailed', 'qtype_codelab'), 'qtype_codelab-sandbox alert alert-warning');
        }
        $messages = quality::messages($found);
        if (!$messages) {
            return '';
        }
        $title = get_string('quality_deducted', 'qtype_codelab', quality::of($question)->deduction($found));
        return html_writer::div(
            html_writer::div($title, 'fw-bold') . html_writer::alist(array_map('s', $messages), ['class' => 'mb-0']),
            'qtype_codelab-quality alert alert-warning py-2 mb-2'
        );
    }

    /**
     * The result of a function test: what the program printed, and the failure or PASS.
     *
     * @param array $r result of the test
     * @param float $limit time limit per test in seconds, 0 for none
     * @return string
     */
    protected function function_result(array $r, float $limit): string {
        $lines = [rtrim((string) $r['got'], "\n")];
        $failure = trim((string) $r['stderr']);
        if ($r['status'] === 'compile') {
            $lines[] = get_string('status_compile', 'tiny_codelab') . "\n" . ($r['cmpinfo'] ?? '');
        } else if ($r['status'] === 'runtime' && strpos($failure, 'FAIL:') !== false) {
            $lines[] = $failure;
        } else if ($r['status'] !== 'ok') {
            $lines[] = get_string('status_' . $r['status'], 'tiny_codelab') . ($failure !== '' ? "\n" . $failure : '');
        } else if (!preg_match('/^PASS$/m', $lines[0])) {
            $lines[] = 'PASS';
        }
        $out = html_writer::tag('pre', s(implode("\n", array_filter($lines, fn($line) => $line !== ''))));
        if ($r['slow']) {
            $out .= html_writer::div(get_string('tooslow', 'qtype_codelab', [
                'time' => self::seconds((float) $r['time']),
                'limit' => format_float($limit, 2, true, true),
            ]), 'qtype_codelab-slow text-danger');
        }
        return $out;
    }

    /**
     * Seconds of a test as shown to students: 2 decimals, at least 0.01 so a quick test does not show 0.
     *
     * @param float $time
     * @return string
     */
    public static function seconds(float $time): string {
        return format_float(max(0.01, $time), 2);
    }

    /**
     * Peak memory of a test in MB as shown to students: 1 decimal, at least 0.1.
     *
     * @param int $kb peak RSS in kilobytes
     * @return string
     */
    public static function megabytes(int $kb): string {
        return format_float(max(0.1, $kb / 1024), 1);
    }

    /**
     * SQL: the rows of the expected result that are missing from the output and the rows that should not be there, or
     * nothing when the outputs have no result tables or the same rows (only their order differs).
     *
     * @param string $expected
     * @param string $got
     * @return string
     */
    protected function row_difference(string $expected, string $got): string {
        $diff = grader::row_difference($expected, $got);
        if (!$diff['missing'] && !$diff['extra']) {
            return '';
        }
        return $this->render_from_template('qtype_codelab/rowdiff', [
            'missing' => array_map(fn($row) => ['row' => $row], $diff['missing']),
            'extra' => array_map(fn($row) => ['row' => $row], $diff['extra']),
            'missingcount' => count($diff['missing']),
            'extracount' => count($diff['extra']),
        ]);
    }

    /**
     * One output of a test, with visible spaces at the ends of lines and the line that differs marked.
     *
     * @param string $text
     * @param int|null $differs line from 0, see grader::first_difference()
     * @return string HTML
     */
    protected function output_lines(string $text, ?int $differs): string {
        return $this->render_from_template('qtype_codelab/output', ['lines' => grader::display_lines($text, $differs)]);
    }

    /**
     * Lines of a binary file: the offset, the bytes and their characters.
     *
     * @param array $lines of grader::byte_lines()
     * @return string HTML
     */
    protected function byte_lines(array $lines): string {
        return $this->render_from_template('qtype_codelab/output', ['lines' => $lines]);
    }

    /**
     * The teacher's solution, when there is one.
     *
     * @param question_attempt $qa
     * @return string HTML
     */
    public function correct_response(question_attempt $qa) {
        $question = $qa->get_question();
        if (trim((string) $question->solution) === '') {
            return '';
        }
        return html_writer::div(get_string('solutionis', 'qtype_codelab'), 'mb-1') .
            html_writer::tag('pre', s($question->solution), ['class' => 'qtype_codelab-solution']);
    }
}

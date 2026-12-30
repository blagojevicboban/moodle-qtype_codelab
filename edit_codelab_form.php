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
 * Defines the editing form for the CodeLab question type.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_codelab\local\blanks;
use qtype_codelab\local\checker;
use qtype_codelab\local\findbug;
use qtype_codelab\local\grader;
use qtype_codelab\local\params;
use qtype_codelab\local\quality;
use qtype_codelab\local\question_jobe;
use tiny_codelab\local\binary;

/**
 * CodeLab question editing form: the language, the code (starting code, solution, hidden code before and after) and
 * the tests. The code fields become code editors (qtype_codelab/edit).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_codelab_edit_form extends question_edit_form {
    /** Number of empty tests on a new question. */
    const START_TESTS = 3;

    /**
     * Add question-type specific form fields.
     *
     * @param MoodleQuickForm $mform the form being built
     */
    protected function definition_inner($mform) {
        global $PAGE;
        $mform->addElement('header', 'codelabheader', get_string('codeheader', 'qtype_codelab'));
        $mform->setExpanded('codelabheader');
        // The languages that can run on this site, and the language of the question being edited.
        $current = $this->question->options->language ?? null;
        $languages = qtype_codelab::language_options($current);
        $mform->addElement('select', 'language', get_string('language', 'qtype_codelab'), $languages);
        $mform->setDefault('language', 'c');

        $mform->addElement('select', 'compiler', get_string('compiler', 'tiny_codelab'), [
            '' => get_string('compiler_default', 'tiny_codelab'),
            'gcc' => get_string('compiler_gcc', 'tiny_codelab'),
            'msvc' => get_string('compiler_msvc', 'tiny_codelab'),
            'clang' => get_string('compiler_clang', 'tiny_codelab'),
        ]);
        $mform->setAdvanced('compiler');
        $stdoptions = ['' => get_string('standard_default', 'tiny_codelab')];
        foreach (array_merge(\tiny_codelab\local\compiler::C_STANDARDS, \tiny_codelab\local\compiler::CPP_STANDARDS) as $s) {
            $stdoptions[$s] = strtoupper($s);
        }
        $mform->addElement('select', 'std', get_string('standard', 'tiny_codelab'), $stdoptions);
        $mform->setAdvanced('std');

        $this->add_params($mform);

        // The module qtype_codelab/edit turns these fields into code editors (found by their ids).
        $code = ['rows' => 10, 'cols' => 80, 'spellcheck' => 'false'];
        foreach (['template', 'solution', 'prefix', 'suffix'] as $field) {
            $mform->addElement('textarea', $field, get_string($field, 'qtype_codelab'), $code);
            $mform->setType($field, PARAM_RAW);
            $mform->addHelpButton($field, $field, 'qtype_codelab');
        }
        // C# (ADO.NET): the tables and data of the program, where the runner gives a database or the question has one.
        $options = $this->question->options ?? null;
        $hasdatabase = grader::has_database() || (($options->language ?? '') === 'csharp'
            && grader::needs_database('csharp', array_merge([['setup' => $options->dbsetup ?? '']], $options->testlist ?? [])));
        if ($hasdatabase) {
            $mform->addElement('textarea', 'dbsetup', get_string('dbsetup', 'qtype_codelab'), $code);
            $mform->setType('dbsetup', PARAM_RAW);
            $mform->addHelpButton('dbsetup', 'dbsetup', 'qtype_codelab');
            $mform->hideIf('dbsetup', 'language', 'neq', 'csharp');
        }
        $mform->setAdvanced('prefix');
        $mform->setAdvanced('suffix');
        $mform->addElement(
            'advcheckbox',
            'lockframe',
            get_string('lockframe', 'qtype_codelab'),
            get_string('lockframe_label', 'qtype_codelab')
        );
        $mform->addHelpButton('lockframe', 'lockframe', 'qtype_codelab');
        $mform->setAdvanced('lockframe');

        // Parsons problem: the student puts the lines of the solution in order instead of writing them.
        $mform->addElement(
            'advcheckbox',
            'parsons',
            get_string('parsons', 'qtype_codelab'),
            get_string('parsons_label', 'qtype_codelab')
        );
        $mform->addHelpButton('parsons', 'parsons', 'qtype_codelab');
        $mform->addElement(
            'textarea',
            'distractors',
            get_string('distractors', 'qtype_codelab'),
            ['rows' => 4, 'cols' => 80, 'spellcheck' => 'false', 'class' => 'text-monospace']
        );
        $mform->setType('distractors', PARAM_RAW);
        $mform->addHelpButton('distractors', 'distractors', 'qtype_codelab');
        $mform->hideIf('distractors', 'parsons', 'notchecked');
        $mform->addElement('select', 'ordercheck', get_string('ordercheck', 'qtype_codelab'), [
            0 => get_string('ordercheck_off', 'qtype_codelab'),
            1 => get_string('ordercheck_on', 'qtype_codelab'),
            2 => get_string('ordercheck_partial', 'qtype_codelab'),
        ]);
        $mform->addHelpButton('ordercheck', 'ordercheck', 'qtype_codelab');
        $mform->hideIf('ordercheck', 'parsons', 'notchecked');
        $gapoptions = [0 => get_string('gaps_none', 'qtype_codelab')];
        for ($i = 1; $i <= \qtype_codelab\local\gaps::MAX_GAPS; $i++) {
            $gapoptions[$i] = (string) $i;
        }
        $mform->addElement('select', 'gaps', get_string('gaps', 'qtype_codelab'), $gapoptions);
        $mform->addHelpButton('gaps', 'gaps', 'qtype_codelab');
        $mform->hideIf('gaps', 'parsons', 'notchecked');

        // Find the bug: the template is the program with one bug, the solution is the correct one.
        $mform->addElement(
            'advcheckbox',
            'findbug',
            get_string('findbug', 'qtype_codelab'),
            get_string('findbug_label', 'qtype_codelab')
        );
        $mform->addHelpButton('findbug', 'findbug', 'qtype_codelab');
        $mform->hideIf('findbug', 'parsons', 'checked');
        $mform->addElement('text', 'bugline', get_string('bugline', 'qtype_codelab'), ['size' => 5]);
        $mform->setType('bugline', PARAM_INT);
        $mform->setDefault('bugline', 0);
        $mform->hideIf('bugline', 'findbug', 'notchecked');
        $mform->hideIf('bugline', 'parsons', 'checked');
        $mform->addElement('text', 'bugsafe', get_string('bugsafe', 'qtype_codelab'), ['size' => 20]);
        $mform->setType('bugsafe', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('bugsafe', 'bugsafe', 'qtype_codelab');
        $mform->setAdvanced('bugsafe');
        $mform->hideIf('bugsafe', 'findbug', 'notchecked');
        $mform->hideIf('bugsafe', 'parsons', 'checked');
        // Predict the output: the starting code is the program, the expected outputs are the answers.
        $mform->addElement(
            'advcheckbox',
            'predict',
            get_string('predict', 'qtype_codelab'),
            get_string('predict_label', 'qtype_codelab')
        );
        $mform->addHelpButton('predict', 'predict', 'qtype_codelab');
        $mform->hideIf('predict', 'parsons', 'checked');
        $mform->hideIf('predict', 'findbug', 'checked');
        $notused = ['solution', 'lockframe', 'parsons', 'findbug', 'noassist', 'nopaste', 'history', 'aihints', 'showtests',
            'timelimit', 'rulesforbid', 'rulesrequire', 'rulespenalty', 'checker', 'checkerlang'];
        foreach ($notused as $field) {
            $mform->hideIf($field, 'predict', 'checked');
        }
        $mform->addElement(
            'advcheckbox',
            'noassist',
            get_string('assist', 'qtype_codelab'),
            get_string('noassist', 'qtype_codelab')
        );
        $mform->addElement(
            'advcheckbox',
            'nopaste',
            get_string('nopaste', 'qtype_codelab'),
            get_string('nopaste_label', 'qtype_codelab')
        );
        $mform->addHelpButton('nopaste', 'nopaste', 'qtype_codelab');
        $mform->addElement(
            'advcheckbox',
            'history',
            get_string('history', 'qtype_codelab'),
            get_string('history_label', 'qtype_codelab')
        );
        $mform->setDefault('history', 1);
        $mform->addHelpButton('history', 'history', 'qtype_codelab');
        $mform->addElement(
            'advcheckbox',
            'aihints',
            get_string('aihints', 'qtype_codelab'),
            get_string('aihints_label', 'qtype_codelab')
        );
        $mform->addHelpButton('aihints', 'aihints', 'qtype_codelab');

        $mform->addElement('header', 'filesheader', get_string('files', 'tiny_codelab'));
        if (!empty($this->question->options->filelist)) {
            $mform->setExpanded('filesheader');
        }
        $filerepeated = [
            $mform->createElement(
                'text',
                'filename',
                get_string('filename', 'tiny_codelab'),
                ['size' => 24, 'maxlength' => 40, 'class' => 'font-monospace']
            ),
            $mform->createElement(
                'textarea',
                'filetext',
                get_string('files', 'tiny_codelab'),
                ['rows' => 4, 'cols' => 60, 'spellcheck' => 'false', 'class' => 'font-monospace']
            ),
            $mform->createElement('advcheckbox', 'filebinary', '', get_string('binaryfile', 'tiny_codelab')),
        ];
        $fileoptions = [
            'filename' => ['type' => PARAM_RAW_TRIMMED],
            'filetext' => ['type' => PARAM_RAW],
            'filebinary' => ['type' => PARAM_BOOL],
        ];
        $filecount = max(1, count($this->question->options->filelist ?? []));
        $this->repeat_elements(
            $filerepeated,
            $filecount,
            $fileoptions,
            'filecount',
            'addfiles',
            1,
            get_string('addfile', 'tiny_codelab'),
            true
        );

        $mform->addElement('header', 'testsheader', get_string('tests', 'qtype_codelab'));
        $mform->setExpanded('testsheader');
        $mform->addElement('static', 'testsnote', '', get_string('tests_desc', 'qtype_codelab'));
        // New tests from the model solution: edge cases suggested by the AI, or random inputs of a generator (amd suggest).
        $mform->addElement(
            'textarea',
            'generator',
            get_string('generator', 'qtype_codelab'),
            ['rows' => 4, 'cols' => 60, 'spellcheck' => 'false', 'class' => 'font-monospace']
        );
        $mform->setType('generator', PARAM_RAW);
        $mform->addHelpButton('generator', 'generator', 'qtype_codelab');
        $mform->setAdvanced('generator');
        $ai = \qtype_codelab\local\suggest::available($this->context);
        $mform->addElement('static', 'suggesttests', '', \html_writer::div(
            '',
            'qtype_codelab-suggest',
            ['data-region' => 'suggest-tests', 'data-ai' => $ai ? 1 : 0, 'data-contextid' => $this->context->id]
        ));
        // HTML/CSS/JS: the test code is a JavaScript assertion on the page.
        $mform->addElement('static', 'webtestsnote', '', get_string('webtests_desc', 'qtype_codelab'));
        $mform->hideIf('webtestsnote', 'language', 'neq', 'web');
        $repeated = [
            // A function call: fills the test code with one assertion (amd functioncall); not saved.
            $mform->createElement('group', 'testcall', get_string('testcalln', 'qtype_codelab'), [
                $mform->createElement('text', 'testfunction', '', ['size' => 14, 'class' => 'font-monospace',
                    'placeholder' => get_string('testfunction', 'qtype_codelab'),
                    'aria-label' => get_string('testfunction', 'qtype_codelab')]),
                $mform->createElement('text', 'testarguments', '', ['size' => 20, 'class' => 'font-monospace',
                    'placeholder' => get_string('testarguments', 'qtype_codelab'),
                    'aria-label' => get_string('testarguments', 'qtype_codelab')]),
                $mform->createElement('text', 'testresult', '', ['size' => 14, 'class' => 'font-monospace',
                    'placeholder' => get_string('testresult', 'qtype_codelab'),
                    'aria-label' => get_string('testresult', 'qtype_codelab')]),
            ], ' ', false),
            $mform->createElement(
                'textarea',
                'testcode',
                get_string('testcoden', 'qtype_codelab'),
                ['rows' => 2, 'cols' => 60, 'spellcheck' => 'false', 'class' => 'font-monospace']
            ),
            // SQL: data of this test, run after the hidden code and before the answer; C#: after the SQL of the question.
            $mform->createElement(
                'textarea',
                'testsetup',
                get_string('testsetupn', 'qtype_codelab'),
                ['rows' => 2, 'cols' => 60, 'spellcheck' => 'false', 'class' => 'font-monospace']
            ),
            $mform->createElement(
                'textarea',
                'teststdin',
                get_string('testinputn', 'qtype_codelab'),
                ['rows' => 3, 'cols' => 60, 'spellcheck' => 'false']
            ),
            // Command line arguments of the program in this test, one per line.
            $mform->createElement(
                'textarea',
                'testargs',
                get_string('args', 'tiny_codelab'),
                ['rows' => 2, 'cols' => 60, 'spellcheck' => 'false', 'class' => 'font-monospace']
            ),
            $mform->createElement(
                'textarea',
                'testexpected',
                get_string('testexpected', 'qtype_codelab'),
                ['rows' => 3, 'cols' => 60, 'spellcheck' => 'false']
            ),
            $mform->createElement(
                'text',
                'testoutfile',
                get_string('testoutfile', 'qtype_codelab'),
                ['size' => 24, 'maxlength' => 40, 'class' => 'font-monospace']
            ),
            $mform->createElement(
                'textarea',
                'testoutexpected',
                get_string('testoutexpected', 'qtype_codelab'),
                ['rows' => 3, 'cols' => 60, 'spellcheck' => 'false', 'class' => 'font-monospace']
            ),
            $mform->createElement('advcheckbox', 'testoutbinary', '', get_string('testoutbinary', 'qtype_codelab')),
            $mform->createElement('group', 'testoptions', '', [
                $mform->createElement('advcheckbox', 'testhidden', '', get_string('testhidden', 'qtype_codelab')),
                $mform->createElement('advcheckbox', 'teststatecheck', '', get_string('teststatecheck', 'qtype_codelab')),
                $mform->createElement('text', 'testweight', get_string('testweight', 'qtype_codelab'), ['size' => 4]),
            ], ' ', false),
        ];
        // SQL, and C# with a database.
        $nodata = array_diff(array_keys($languages), $hasdatabase ? ['mysql', 'csharp'] : ['mysql']);
        $options = [
            'testfunction' => ['type' => PARAM_RAW],
            'testarguments' => ['type' => PARAM_RAW],
            'testresult' => ['type' => PARAM_RAW],
            'testcall' => ['helpbutton' => ['testcalln', 'qtype_codelab']],
            'testcode' => ['type' => PARAM_RAW, 'helpbutton' => ['testcode', 'qtype_codelab']],
            'testsetup' => ['type' => PARAM_RAW, 'helpbutton' => ['testsetupn', 'qtype_codelab'],
                'hideif' => ['language', 'in', implode('|', $nodata)]],
            'teststdin' => ['type' => PARAM_RAW],
            'testargs' => ['type' => PARAM_RAW, 'hideif' => ['language', 'eq', 'mysql']],
            'testexpected' => ['type' => PARAM_RAW],
            'testoutfile' => ['type' => PARAM_RAW_TRIMMED, 'helpbutton' => ['testoutfile', 'qtype_codelab'],
                'hideif' => ['language', 'eq', 'mysql']],
            'testoutexpected' => ['type' => PARAM_RAW, 'hideif' => ['language', 'eq', 'mysql']],
            'testoutbinary' => ['type' => PARAM_BOOL, 'helpbutton' => ['testoutbinary', 'qtype_codelab'],
                'hideif' => ['language', 'eq', 'mysql']],
            // No default here: it would win over the saved weights; data_preprocessing() fills in 1.
            'testweight' => ['type' => PARAM_FLOAT],
        ];
        $count = max(self::START_TESTS, count($this->question->options->testlist ?? []) + 1);
        $repeats = $this->repeat_elements(
            $repeated,
            $count,
            $options,
            'testcount',
            'addtests',
            2,
            get_string('addtests', 'qtype_codelab'),
            true
        );

        // The function call fields only for the languages with assertion helpers.
        $without = array_diff(array_keys($languages), \qtype_codelab\local\unittest::CALL_LANGUAGES);
        for ($i = 0; $i < $repeats; $i++) {
            foreach ($without as $other) {
                $mform->hideIf("testcall[$i]", 'language', 'eq', $other);
            }
        }

        $mform->addElement(
            'advcheckbox',
            'showtests',
            get_string('showtests', 'qtype_codelab'),
            get_string('showtests_desc', 'qtype_codelab')
        );
        $mform->setDefault('showtests', 1);
        $comparisons = [];
        foreach (grader::COMPARISONS as $comparison) {
            $comparisons[$comparison] = get_string('comparison_' . $comparison, 'qtype_codelab');
        }
        $mform->addElement('select', 'comparison', get_string('compare', 'qtype_codelab'), $comparisons);
        $mform->setDefault('comparison', 'spaces');
        $mform->addHelpButton('comparison', 'compare', 'qtype_codelab');
        $mform->addElement('text', 'tolerance', get_string('tolerance', 'qtype_codelab'), ['size' => 8]);
        $mform->setType('tolerance', PARAM_RAW_TRIMMED);
        $mform->setDefault('tolerance', grader::TOLERANCE);
        $mform->addHelpButton('tolerance', 'tolerance', 'qtype_codelab');
        $mform->hideIf('tolerance', 'comparison', 'neq', 'numbers');
        // The checker script of the teacher (qtype_codelab/edit makes it an editor and fills in an example).
        $mform->addElement('select', 'checkerlang', get_string('checkerlang', 'qtype_codelab'), array_combine(
            checker::LANGUAGES,
            array_map(fn($lang) => get_string('lang_' . $lang, 'qtype_codelab'), checker::LANGUAGES)
        ));
        $mform->setDefault('checkerlang', 'python');
        $mform->hideIf('checkerlang', 'comparison', 'neq', 'checker');
        $mform->addElement(
            'textarea',
            'checker',
            get_string('checker', 'qtype_codelab'),
            ['rows' => 10, 'cols' => 80, 'spellcheck' => 'false']
        );
        $mform->setType('checker', PARAM_RAW);
        $mform->addHelpButton('checker', 'checker', 'qtype_codelab');
        $mform->hideIf('checker', 'comparison', 'neq', 'checker');

        // Limits for this question; empty keeps the defaults of the site and of Jobe.
        $limits = (object) ['cputime' => question_jobe::max_cputime(), 'memorylimit' => question_jobe::max_memory()];
        foreach (['cputime', 'memorylimit'] as $field) {
            $mform->addElement('text', $field, get_string($field, 'qtype_codelab'), ['size' => 6]);
            $mform->setType($field, PARAM_RAW_TRIMMED);
            $mform->addHelpButton($field, $field, 'qtype_codelab', '', false, $limits->$field);
            $mform->setAdvanced($field);
        }
        // Seconds a test may take; only the CodeLab runner reports the times (see the help).
        $mform->addElement('text', 'timelimit', get_string('timelimit', 'qtype_codelab'), ['size' => 6]);
        $mform->setType('timelimit', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('timelimit', 'timelimit', 'qtype_codelab');
        $mform->setAdvanced('timelimit');

        // Code quality of C and C++: a part of the mark for memory errors and for warnings of the compiler.
        $percents = array_combine(quality::PERCENTS, array_map(fn($p) => $p . '%', quality::PERCENTS));
        $percents[0] = get_string('none');
        $others = implode('|', array_diff(array_keys($languages), quality::LANGUAGES));
        foreach (['safetypenalty', 'warningpenalty'] as $field) {
            $mform->addElement('select', $field, get_string($field, 'qtype_codelab'), $percents);
            $mform->addHelpButton($field, $field, 'qtype_codelab');
            $mform->setAdvanced($field);
            $mform->hideIf($field, 'language', 'in', $others);
            $mform->hideIf($field, 'predict', 'checked');
        }

        // Optional static code constraints (forbidden / required tokens and penalty percentage).
        $mform->addElement('text', 'rulesforbid', get_string('rulesforbid', 'qtype_codelab'), ['size' => 45]);
        $mform->setType('rulesforbid', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('rulesforbid', 'rulesforbid', 'qtype_codelab');
        $mform->setAdvanced('rulesforbid');

        $mform->addElement('text', 'rulesrequire', get_string('rulesrequire', 'qtype_codelab'), ['size' => 45]);
        $mform->setType('rulesrequire', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('rulesrequire', 'rulesrequire', 'qtype_codelab');
        $mform->setAdvanced('rulesrequire');

        $mform->addElement('text', 'rulespenalty', get_string('rulespenalty', 'qtype_codelab'), ['size' => 6]);
        $mform->setType('rulespenalty', PARAM_RAW_TRIMMED);
        $mform->setDefault('rulespenalty', \qtype_codelab\local\constraints::DEFAULT_PENALTY);
        $mform->addHelpButton('rulespenalty', 'rulespenalty', 'qtype_codelab');
        $mform->setAdvanced('rulespenalty');

        // Not saved with the question: only for this save.
        $mform->addElement(
            'advcheckbox',
            'savefailing',
            get_string('solutioncheck', 'qtype_codelab'),
            get_string('savefailing', 'qtype_codelab')
        );
        $mform->addHelpButton('savefailing', 'solutioncheck', 'qtype_codelab');

        $this->add_interactive_settings();
        $PAGE->requires->js_call_amd('qtype_codelab/edit', 'init');
        $PAGE->requires->js_call_amd('qtype_codelab/suggest', 'init');
        $PAGE->requires->js_call_amd('qtype_codelab/functioncall', 'init');
    }

    /**
     * Parameters: every student gets a variant with other values. The module qtype_codelab/params shows the variants.
     *
     * @param MoodleQuickForm $mform
     */
    protected function add_params($mform): void {
        global $PAGE;
        $mform->addElement(
            'textarea',
            'params',
            get_string('params', 'qtype_codelab'),
            ['rows' => 3, 'cols' => 60, 'spellcheck' => 'false', 'class' => 'font-monospace']
        );
        $mform->setType('params', PARAM_RAW);
        $mform->addHelpButton('params', 'params', 'qtype_codelab');
        $counts = range(2, params::MAX_VARIANTS);
        $mform->addElement('select', 'variantcount', get_string('params_count', 'qtype_codelab'), array_combine($counts, $counts));
        $mform->setDefault('variantcount', params::VARIANTS);
        $mform->hideIf('variantcount', 'params', 'eq', '');
        $mform->addElement('hidden', 'paramseed', 1);
        $mform->setType('paramseed', PARAM_INT);
        $mform->addElement('static', 'paramsvariants', '', \html_writer::div('', 'qtype_codelab-variants', [
            'data-region' => 'params-variants', 'data-contextid' => $this->context->id,
        ]));
        $PAGE->requires->js_call_amd('qtype_codelab/params', 'init');
    }

    /**
     * Put the saved tests into the repeated fields.
     *
     * @param stdClass $question
     * @return stdClass
     */
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        $question = $this->data_preprocessing_hints($question);
        $rules = \qtype_codelab\local\constraints::parse($question->options->rules ?? '');
        $question->rulesforbid = implode(', ', $rules['forbid']);
        $question->rulesrequire = implode(', ', $rules['require']);
        $question->rulespenalty = $rules['penalty'];
        if (!empty($question->options->variantlist['rows'])) {
            $question->variantcount = $question->options->variantlist['count'];
            $question->paramseed = $question->options->variantlist['seed'];
        }
        foreach ($question->options->filelist ?? [] as $i => $file) {
            $question->filename[$i] = $file['name'];
            $question->filebinary[$i] = isset($file['encoding']) ? 1 : 0;
            $question->filetext[$i] = isset($file['encoding']) ? binary::to_hex(binary::bytes($file)) : $file['text'];
        }
        foreach ($question->options->testlist ?? [] as $i => $tc) {
            $question->teststdin[$i] = $tc['stdin'];
            $question->testargs[$i] = $tc['args'] ?? '';
            $question->testexpected[$i] = $tc['expected'];
            $question->testcode[$i] = $tc['code'];
            $question->testsetup[$i] = $tc['setup'] ?? '';
            $question->teststatecheck[$i] = empty($tc['statecheck']) ? 0 : 1;
            $question->testoutfile[$i] = $tc['outfile'] ?? '';
            $question->testoutexpected[$i] = $tc['outexpected'] ?? '';
            $question->testoutbinary[$i] = empty($tc['outbinary']) ? 0 : 1;
            $question->testhidden[$i] = $tc['hidden'] ? 1 : 0;
            $question->testweight[$i] = $tc['weight'];
        }
        // A limit of 0 is shown as empty: the default.
        foreach (['cputime', 'memorylimit'] as $field) {
            if (empty($question->options->$field)) {
                $question->$field = '';
            } else {
                $question->$field = (int) $question->options->$field;
            }
        }
        $question->timelimit = empty((float) ($question->options->timelimit ?? 0))
            ? '' : format_float((float) $question->options->timelimit, 2, false, true);
        // Empty tests (and those added with the button) start with weight 1.
        $count = max(self::START_TESTS, count($question->options->testlist ?? []) + 1) + 20;
        for ($i = 0; $i < $count; $i++) {
            if (!isset($question->testweight[$i])) {
                $question->testweight[$i] = 1;
            }
        }
        return $question;
    }

    /**
     * Errors of a find-the-bug question: it needs the program with the bug, the correct program, a line of the
     * program and tests that tell them apart.
     *
     * @param array $data
     * @return array errors
     */
    protected function findbug_errors(array $data): array {
        $errors = [];
        $template = (string) ($data['template'] ?? '');
        $solution = (string) ($data['solution'] ?? '');
        if (trim($template) === '') {
            $errors['template'] = get_string('findbugnotemplate', 'qtype_codelab');
        }
        if (trim($solution) === '') {
            $errors['solution'] = get_string('findbugnosolution', 'qtype_codelab');
        }
        $hastest = false;
        foreach ($data['teststdin'] ?? [] as $i => $stdin) {
            $filled = [$stdin, $data['testcode'][$i] ?? '', $data['testexpected'][$i] ?? ''];
            if (trim(implode('', array_map('strval', $filled))) !== '') {
                $hastest = true;
            }
        }
        if (!$hastest) {
            $errors['findbug'] = get_string('findbugnotests', 'qtype_codelab');
        }
        if (trim($template) !== '' && findbug::bugline($data['bugline'] ?? 0, $template) === 0) {
            $changed = findbug::changed_lines($template, $solution);
            $errors['bugline'] = $changed
                ? get_string('findbugbadlinesuggest', 'qtype_codelab', implode(', ', $changed))
                : get_string('findbugbadline', 'qtype_codelab', findbug::line_count($template));
        }
        if (in_array((int) ($data['bugline'] ?? 0), findbug::safe_lines($data['bugsafe'] ?? '', $template), true)) {
            $errors['bugsafe'] = get_string('bugsafebug', 'qtype_codelab', (int) $data['bugline']);
        }
        return $errors;
    }

    /**
     * Every test needs an expected output, unless there is a solution to compute it from.
     *
     * @param array $data
     * @param array $files
     * @return array errors
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $predict = !empty($data['predict']) && empty($data['parsons']) && empty($data['findbug']);
        if ($predict) {
            if (trim((string) ($data['template'] ?? '')) === '') {
                return $errors + ['template' => get_string('predict_noprogram', 'qtype_codelab')];
            }
            if (!qtype_codelab::is_predict((object) $data)) {
                return $errors + ['predict' => get_string('predict_language', 'qtype_codelab')];
            }
            $data = (array) qtype_codelab::prepare_predict((object) $data);
        }
        $hassolution = trim((string) ($data['solution'] ?? '')) !== '';
        if (!empty($data['parsons']) && !$hassolution) {
            $errors['solution'] = get_string('parsonsnosolution', 'qtype_codelab');
        }
        if (!empty($data['findbug']) && empty($data['parsons'])) {
            $errors = array_merge($errors, $this->findbug_errors($data));
        }
        $template = (string) ($data['template'] ?? '');
        // Fill in the blanks (a Parsons problem does not use the starting code).
        $hasblanks = !$predict && empty($data['parsons']) && blanks::has($template);
        if (!$predict && empty($data['parsons']) && blanks::misplaced($template) || $hasblanks && !empty($data['findbug'])) {
            $errors['template'] = get_string('blanks_misplaced', 'qtype_codelab');
        } else if ($hasblanks && $hassolution && blanks::zones($template, (string) $data['solution']) === null) {
            $errors['solution'] = get_string('blanks_solution', 'qtype_codelab');
        }
        $regex = ($data['comparison'] ?? '') === 'regex';
        $lang = (string) ($data['language'] ?? 'c');
        $byscript = ($data['comparison'] ?? '') === 'checker';
        if ($byscript && in_array($lang, checker::NOT_FOR, true)) {
            $errors['comparison'] = get_string('checker_language', 'qtype_codelab');
        } else if ($byscript && trim((string) ($data['checker'] ?? '')) === '') {
            $errors['checker'] = get_string('checker_empty', 'qtype_codelab');
        }
        foreach ($data['teststdin'] ?? [] as $i => $stdin) {
            $expected = (string) ($data['testexpected'][$i] ?? '');
            $tcode = (string) ($data['testcode'][$i] ?? '');
            $outfile = trim((string) ($data['testoutfile'][$i] ?? ''));
            $outexpected = (string) ($data['testoutexpected'][$i] ?? '');
            if ($outfile === '' ? trim($outexpected) !== '' : !grader::valid_file_name($outfile)) {
                $errors["testoutfile[$i]"] = get_string('badfilename', 'tiny_codelab');
            } else if ($outfile !== '' && !grader::checks_files($lang)) {
                $errors["testoutfile[$i]"] = get_string('outfileneedsrunner', 'qtype_codelab');
            } else if ($outfile !== '' && $outexpected === '' && !$hassolution) {
                $errors["testoutexpected[$i]"] = get_string('noexpected', 'qtype_codelab');
            } else if ($outfile !== '' && !empty($data['testoutbinary'][$i])) {
                // A mark of a parameter stands for digits: the variants are checked when saving.
                if (binary::from_hex(preg_replace('/\{\{\w+\}\}/', '', $outexpected)) === null) {
                    $errors["testoutexpected[$i]"] = get_string('badhex', 'tiny_codelab', s($outfile));
                }
            } else if ($regex && $outexpected !== '' && !grader::regex_valid($outexpected)) {
                $errors["testoutexpected[$i]"] = get_string('badregex', 'qtype_codelab');
            }
            $args = (string) ($data['testargs'][$i] ?? '');
            if (trim($args) !== '' && (!grader::valid_args($args) || $lang === 'mysql')) {
                $errors["testargs[$i]"] = get_string('badargs', 'qtype_codelab');
            }
            $used = trim((string) $stdin) !== '' || trim($tcode) !== '' || trim($args) !== '';
            $isunit = \qtype_codelab\local\unittest::is_unit_test($lang, $tcode);
            // A test of an output file may expect that the program prints nothing.
            $hasfile = $outfile !== '' && $outexpected !== '';
            if (\qtype_codelab\local\unittest::is_http_test($lang, $tcode) && !grader::tests_servers($lang)) {
                $errors["testcode[$i]"] = get_string('httpneedsrunner', 'qtype_codelab');
            }
            if ($used && $expected === '' && !$hassolution && !$isunit && !$hasfile && !$byscript) {
                $errors["testexpected[$i]"] = get_string('noexpected', 'qtype_codelab');
            } else if ($regex && $expected !== '' && !grader::regex_valid($expected)) {
                $errors["testexpected[$i]"] = get_string('badregex', 'qtype_codelab');
            }
        }
        $tolerance = trim((string) ($data['tolerance'] ?? ''));
        $badtolerance = $tolerance !== '' && (!is_numeric($tolerance) || (float) $tolerance < 0);
        if (($data['comparison'] ?? '') === 'numbers' && $badtolerance) {
            $errors['tolerance'] = get_string('badtolerance', 'qtype_codelab');
        }

        $max = ['cputime' => question_jobe::max_cputime(), 'memorylimit' => question_jobe::max_memory()];
        foreach ($max as $field => $limit) {
            $value = trim((string) ($data[$field] ?? ''));
            if ($value !== '' && (!ctype_digit($value) || (int) $value < 1 || (int) $value > $limit)) {
                $errors[$field] = get_string('badlimit', 'qtype_codelab', $limit);
            }
        }
        $timelimit = trim((string) ($data['timelimit'] ?? ''));
        if ($timelimit !== '' && qtype_codelab::time_limit($timelimit) === 0.0) {
            $errors['timelimit'] = get_string('badtimelimit', 'qtype_codelab');
        }

        $seenfiles = [];
        $usedfiles = 0;
        foreach ($data['filename'] ?? [] as $i => $rawname) {
            $name = trim((string) $rawname);
            $text = (string) ($data['filetext'][$i] ?? '');
            if ($name === '' && $text === '') {
                continue;
            }
            $usedfiles++;
            if ($usedfiles > grader::MAX_FILES || !grader::valid_file_name($name)) {
                $errors["filename[$i]"] = get_string('badfilename', 'tiny_codelab');
            } else if (isset($seenfiles[$name])) {
                $errors["filename[$i]"] = get_string('samefilename', 'tiny_codelab', $name);
            } else if (!empty($data['filebinary'][$i]) && binary::from_hex($text) === null) {
                $errors["filetext[$i]"] = get_string('badhex', 'tiny_codelab', s($name));
            } else if (
                strlen(empty($data['filebinary'][$i]) ? grader::unix($text) : binary::from_hex($text))
                    > \tiny_codelab\local\jobe::MAX_SIZE
            ) {
                $errors["filetext[$i]"] = get_string('filetoolarge', 'tiny_codelab', $name);
            }
            $seenfiles[$name] = true;
        }

        if (quality::of((object) $data) && !quality::available()) {
            $field = quality::of((object) $data)->safety > 0 ? 'safetypenalty' : 'warningpenalty';
            $errors[$field] = get_string('quality_needsrunner', 'qtype_codelab');
        }

        // Without the database nothing can be checked (the server may only be down: Save anyway lets it through).
        $sqltests = array_map(fn($sql) => ['setup' => (string) $sql], (array) ($data['testsetup'] ?? []));
        $sqltests[] = ['setup' => (string) ($data['dbsetup'] ?? '')];
        if (empty($data['savefailing']) && grader::needs_database($lang, $sqltests) && !grader::has_database()) {
            $errors['dbsetup'] = get_string('dbneedsrunner', 'qtype_codelab');
        }

        // The solution must pass the tests; it runs on Jobe only when the rest of the form is right.
        if (trim((string) ($data['params'] ?? '')) !== '') {
            return $errors + $this->params_errors($data, $predict, $hassolution, (bool) $errors);
        }
        if (!$errors && empty($data['savefailing'])) {
            $errors = $this->solution_errors($data, $predict, $hassolution) ?: $this->quality_errors($data, $hassolution);
        }
        if (!$errors && !$predict) {
            $errors = $this->output_errors($data);
        }
        // Every output must be known: written by the teacher or printed by the program.
        if (!$errors && $predict) {
            $tests = qtype_codelab::predict_tests(qtype_codelab::tests_from_form((object) $data));
            $tests = qtype_codelab::fill_expected((object) $data, $tests);
            if (array_filter($tests, fn($tc) => trim($tc['expected']) === '')) {
                $errors['template'] = get_string('predict_nooutput', 'qtype_codelab');
            }
        }
        return $errors;
    }

    /**
     * What is wrong with the solution: it does not compile, does not pass a test, or the checker script does not work.
     *
     * @param array $data
     * @param bool $predict the starting code is the solution
     * @param bool $hassolution
     * @return array errors
     */
    protected function solution_errors(array $data, bool $predict, bool $hassolution): array {
        $errors = [];
        $check = qtype_codelab::check_solution($data) + $this->check_script($data, $hassolution);
        if (isset($check['checker'])) {
            $errors['checker'] = get_string('checker_error', 'qtype_codelab', s($check['checker']));
        }
        if ($check['compile'] !== null) {
            $errors[$predict ? 'template' : 'solution'] = get_string(
                'solutionnocompile',
                'qtype_codelab',
                s(core_text::substr($check['compile'], 0, 1000))
            );
        }
        foreach ($check['failed'] as $i => $got) {
            $errors["testexpected[$i]"] = get_string('solutionfails', 'qtype_codelab', s(core_text::substr($got, 0, 300)));
        }
        return $errors;
    }

    /**
     * An empty expected output is taken from the solution, so the solution must run. This holds also when the teacher saves
     * a solution that fails: without the output, a right answer would fail and an answer that does nothing would pass.
     *
     * @param array $data
     * @return array errors
     */
    protected function output_errors(array $data): array {
        $error = '';
        $tests = qtype_codelab::fill_expected((object) $data, qtype_codelab::tests_from_form((object) $data), null, null, $error);
        if (!array_filter($tests, fn($tc) => !empty($tc['unknown']))) {
            return [];
        }
        return ['solution' => get_string('expectedunknown', 'qtype_codelab', s(core_text::substr($error, 0, 500)))];
    }

    /**
     * The solution must not lose a part of the mark for the code quality.
     *
     * @param array $data
     * @param bool $hassolution
     * @return array errors; none when the runner does not answer, so that the teacher can still save
     */
    protected function quality_errors(array $data, bool $hassolution): array {
        $quality = quality::of((object) $data);
        if (!$quality || !$hassolution) {
            return [];
        }
        $question = (object) (['files' => qtype_codelab::files_from_form((object) $data)] + $data);
        $tests = qtype_codelab::needed_tests((object) $data, qtype_codelab::tests_from_form((object) $data));
        $found = $quality->check($question, (string) $data['solution'], $tests);
        if ($found['status'] === quality::OLD) {
            return ['warningpenalty' => get_string('quality_needsrunner', 'qtype_codelab')];
        }
        $errors = [];
        foreach (['safetypenalty' => ['warnings' => []], 'warningpenalty' => ['safety' => null]] as $field => $without) {
            $messages = quality::messages($without + $found);
            if ($messages) {
                $errors[$field] = get_string('quality_solution', 'qtype_codelab', implode('<br>', array_map('s', $messages)));
            }
        }
        return $errors;
    }

    /**
     * Errors of the parameters. When the rest of the form is right, the solution is checked in every variant, up to the
     * first one that is not right, and its outputs are kept for the save that follows.
     *
     * @param array $data
     * @param bool $predict
     * @param bool $hassolution
     * @param bool $othererrors the form has other errors: nothing is run
     * @return array errors
     */
    protected function params_errors(array $data, bool $predict, bool $hassolution, bool $othererrors): array {
        $parsed = params::parse($data['params']);
        if ($parsed['badline'] || !$parsed['groups']) {
            return ['params' => get_string('params_badline', 'qtype_codelab', $parsed['badline'] ?: 1)];
        }
        $unused = params::unused(params::names($parsed['groups']), $data);
        if ($unused) {
            $marks = implode(', ', array_map(fn($name) => '{{' . $name . '}}', $unused));
            return ['params' => get_string('params_unused', 'qtype_codelab', $marks)];
        }
        $variants = params::pick($parsed['groups'], max(1, (int) ($data['paramseed'] ?? 1)), (int) ($data['variantcount'] ?? 0));
        $tests = qtype_codelab::needed_tests((object) $data, qtype_codelab::tests_from_form((object) $data));
        $runs = count($variants) * count($tests);
        if ($runs > params::MAX_RUNS) {
            return ['variantcount' => get_string('params_toomany', 'qtype_codelab', ['variants' => count($variants),
                'tests' => count($tests), 'runs' => $runs, 'max' => params::MAX_RUNS])];
        }
        if ($othererrors) {
            return [];
        }
        core_php_time_limit::raise(600);
        $files = qtype_codelab::files_from_form((object) $data);
        foreach ($variants as $n => $values) {
            $label = s(qtype_codelab::variant_label($n, $values)) . ': ';
            $own = params::apply_form($data, $values);
            $errors = empty($data['savefailing']) ? $this->solution_errors($own, $predict, $hassolution) : [];
            // The code quality once: the variants differ only in values.
            if (!$errors && $n === 0 && empty($data['savefailing'])) {
                $errors = $this->quality_errors($own, $hassolution);
            }
            foreach ($errors as $field => $error) {
                // An output written for one variant is usually wrong in the others.
                $errors[$field] = $label . $error . (str_starts_with($field, 'testexpected') && $hassolution
                    ? ' ' . get_string('params_clear', 'qtype_codelab') : '');
            }
            if ($errors) {
                return $errors;
            }
            $row = qtype_codelab::variant_outputs((object) $data, $tests, $files, $values);
            if ($row['error'] !== '') {
                $reason = s(core_text::substr($row['error'], 0, 1000));
                return ['params' => $label . get_string('params_nooutput', 'qtype_codelab', $reason)];
            }
            $silent = fn($i) => trim($tests[$i]['expected'] . ($row['expected'][$i] ?? '')) === '';
            if ($predict && array_filter(array_keys($tests), $silent)) {
                return ['template' => $label . get_string('predict_nooutput', 'qtype_codelab')];
            }
        }
        return [];
    }

    /**
     * Without a solution the checker script is only started, to see that it is a program with the function check.
     *
     * @param array $data
     * @param bool $hassolution
     * @return array ['checker' => why the script does not work], or empty
     */
    protected function check_script(array $data, bool $hassolution): array {
        $checker = $hassolution ? null : checker::of((object) $data);
        $checked = $checker ? $checker->check([]) : null;
        // A server that is down must not keep the teacher from saving.
        return $checked && $checked['status'] === checker::FAILED ? ['checker' => $checked['error']] : [];
    }

    /**
     * The question type name.
     *
     * @return string
     */
    public function qtype() {
        return 'codelab';
    }
}

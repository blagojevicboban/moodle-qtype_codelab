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
 * CodeLab question definition class.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_codelab\local\blanks;
use qtype_codelab\local\checker;
use qtype_codelab\local\constraints;
use qtype_codelab\local\findbug;
use qtype_codelab\local\grader;
use qtype_codelab\local\order;
use qtype_codelab\local\params;
use qtype_codelab\local\quality;
use qtype_codelab\local\question_jobe;

/**
 * A CodeLab question: the answer is the program the student wrote. With tests it is run on the Jobe server and graded
 * by the share of passed tests; without tests the teacher grades it.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_codelab_question extends question_graded_automatically {
    /** @var string programming language: c, cpp, python, java, csharp, javascript, pascal or php */
    public $language = 'c';
    /** @var string code students start from */
    public $template = '';
    /** @var string the teacher's program */
    public $solution = '';
    /** @var string code added before the student's code */
    public $prefix = '';
    /** @var string code added after the student's code */
    public $suffix = '';
    /** @var string C#: SQL that makes the database of the program, empty for a program without one */
    public $dbsetup = '';
    /** @var array decoded tests: stdin, expected, hidden, weight */
    public $tests = [];
    /** @var bool students may run the tests that are not hidden */
    public $showtests = true;
    /** @var string how the output is compared: exact, spaces, numbers, regex or checker (see grader::COMPARISONS) */
    public $comparison = 'spaces';
    /** @var string the checker script of the teacher, never shown to students (see checker) */
    public $checker = '';
    /** @var string language of the checker script */
    public $checkerlang = 'python';
    /** @var float largest difference of two numbers for the comparison numbers */
    public $tolerance = grader::TOLERANCE;
    /** @var int CPU time limit in seconds, 0 for the site setting */
    public $cputime = 0;
    /** @var int memory limit in MB, 0 for the default of Jobe */
    public $memorylimit = 0;
    /** @var bool code completion and hints are turned off */
    public $noassist = false;
    /** @var bool pasting and dropping text into the editor of the attempt is blocked */
    public $nopaste = false;
    /** @var bool how the answer was written is recorded for the timeline of the review */
    public $history = true;
    /** @var bool a Parsons problem: the student puts the shuffled lines of the solution in order */
    public $parsons = false;

    /** @var bool students may ask the AI to explain a compiler message or an error (tiny_codelab AI setting) */
    public $aihints = false;
    /** @var string lines of a Parsons problem that do not belong to the solution, one per line */
    public $distractors = '';
    /** @var float seconds a test may take where the server reports times (CodeLab runner), 0 for no limit */
    public $timelimit = 0.0;
    /** @var int Parsons: Check order off, on or on with a part of the mark for the order (order::OFF, ON, PARTIAL) */
    public $ordercheck = order::OFF;
    /** @var array decoded input files: [['name' => string, 'text' => string], ...] */
    public $files = [];
    /** @var int Parsons: number of fill-in gaps (0..10) */
    public $gaps = 0;
    /** @var string C/C++ compiler profile (gcc, msvc, clang; empty for site default) */
    public $compiler = '';
    /** @var string C/C++ language standard (empty for default) */
    public $std = '';
    /** @var int C and C++: percent of the mark taken for memory errors, 0 for no check (see quality) */
    public $safetypenalty = 0;
    /** @var int C and C++: percent of the mark taken for warnings of the compiler, 0 for no check */
    public $warningpenalty = 0;
    /** @var string JSON code constraints: forbid, require, penalty */
    public $rules = '';
    /** @var bool Find the bug: the template has one bug, the student names its line and fixes the program */
    public $findbug = false;
    /** @var bool the prefix and the suffix are shown as locked lines around the code of the student */
    public $lockframe = false;

    /** @var bool Predict the output: such a question is a local\predict_question */
    public $predict = false;

    /** @var string Fill in the blanks: the starting code with the marks ($template is then without them), '' for others */
    public $blanks = '';

    /** @var string Find the bug: lines of the template locked for students because they are not the bug ("1-3, 7"). */
    public $bugsafe = '';
    /** @var int Find the bug: the line of the template that has the bug, counted from 1 */
    public $bugline = 0;

    /** @var string the parameters as the teacher wrote them (see params), empty for a question without them */
    public $params = '';

    /** @var array variants of a question with parameters (see params::decode()), empty for others */
    public $variants = [];

    /** @var array values of the variant of this attempt: name => value */
    public $values = [];

    /** @var bool the variant of this attempt is not among the variants of the question: the teacher grades it */
    protected $lostvariant = false;

    /** @var bool|null set by tests: whether Check was pressed (null: look at the submitted fields) */
    public static $checkrequested = null;

    /** @var array results of the tests by answer, for this request */
    protected $resultcache = [];

    /**
     * Whether the question has tests (otherwise the teacher grades it).
     *
     * @return bool
     */
    public function has_tests(): bool {
        return !empty($this->tests);
    }

    /**
     * Each variant has its own values of the parameters. The quiz chooses one for each student.
     *
     * @return int
     */
    public function get_num_variants() {
        return max(1, count($this->variants));
    }

    #[\Override]
    public function start_attempt(question_attempt_step $step, $variant) {
        parent::start_attempt($step, $variant);
        if ($this->variants) {
            $row = $this->variants[((int) $variant - 1) % count($this->variants)] ?? $this->variants[0];
            // The attempt keeps the values, so they do not depend on the order of the variants.
            $step->set_qt_var('_params', json_encode($row['values']));
            $this->use_values($row['values']);
        }
    }

    #[\Override]
    public function apply_attempt_state(question_attempt_step $step) {
        parent::apply_attempt_state($step);
        $values = json_decode((string) $step->get_qt_var('_params'), true);
        if (is_array($values)) {
            $this->use_values($values);
        }
    }

    /**
     * Put the values of a variant in the texts, the code and the tests, with the outputs of the solution for them.
     *
     * @param array $values name => value
     */
    public function use_values(array $values): void {
        $this->values = array_map('strval', $values);
        $html = fn($format) => (int) $format !== (int) FORMAT_PLAIN;
        $this->questiontext = params::apply($this->questiontext, $this->values, $html($this->questiontextformat));
        $this->generalfeedback = params::apply($this->generalfeedback, $this->values, $html($this->generalfeedbackformat));
        foreach ($this->hints as $i => $hint) {
            $this->hints[$i] = clone $hint;
            $this->hints[$i]->hint = params::apply($hint->hint, $this->values, $html($hint->hintformat));
        }
        foreach (array_merge(params::CODE_FIELDS, ['blanks']) as $field) {
            $this->$field = params::apply($this->$field, $this->values);
        }
        $this->files = params::apply_files($this->files, $this->values);
        $this->tests = params::apply_tests($this->tests, $this->values);
        $row = params::find($this->variants, $this->values);
        $this->lostvariant = $row === null;
        foreach ($row ? $this->tests : [] as $i => $tc) {
            foreach (['expected' => 'expected', 'outexpected' => 'files'] as $field => $outputs) {
                if (($tc[$field] ?? '') === '' && isset($row[$outputs][$i])) {
                    $this->tests[$i][$field] = $row[$outputs][$i];
                }
            }
            if (in_array($i, $row['binary'] ?? [], true)) {
                $this->tests[$i]['outbinary'] = true;
            }
        }
    }

    /**
     * A copy of this question for one variant (reports, check of the solution).
     *
     * @param array $values
     * @return static
     */
    public function for_values(array $values): static {
        $copy = clone $this;
        if ($values) {
            $copy->use_values($values);
        }
        return $copy;
    }

    #[\Override]
    public function validate_can_regrade_with_other_version(question_definition $otherversion): ?string {
        $message = parent::validate_can_regrade_with_other_version($otherversion);
        if ($message !== null) {
            return $message;
        }
        // An attempt needs a variant with its values. Without the values (attempt not loaded) all variants must be there.
        $rows = $this->variants;
        $target = $otherversion->variants;
        if ($this->values) {
            $rows = [['values' => $this->values]];
        } else if ($otherversion->values) {
            [$rows, $target] = [[['values' => $otherversion->values]], $this->variants];
        }
        $lost = !$rows !== !$target || array_filter($rows, fn($row) => params::find($target, $row['values']) === null);
        return $lost ? get_string('params_regrade', 'qtype_codelab') : null;
    }

    /**
     * Without tests the teacher grades the answers.
     *
     * @param question_attempt $qa
     * @param string $preferredbehaviour
     * @return question_behaviour
     */
    public function make_behaviour(question_attempt $qa, $preferredbehaviour) {
        if (!$this->has_tests()) {
            return question_engine::make_behaviour('manualgraded', $qa, $preferredbehaviour);
        }
        return parent::make_behaviour($qa, $preferredbehaviour);
    }

    /**
     * The answer is the program text.
     *
     * @return array
     */
    public function get_expected_data() {
        // The snapshots of the code since the page was opened (classes/local/history.php), not part of the answer.
        $data = ['answer' => PARAM_RAW];
        if ($this->findbug) {
            $data['bugline'] = PARAM_INT;
        }
        if ($this->blanks !== '') {
            // The number of lines in each place, not part of the answer (see local\blanks).
            $data['blanks'] = PARAM_SEQUENCE;
        }
        if (\qtype_codelab\local\history::enabled((bool) $this->history)) {
            $data['history'] = PARAM_RAW;
        }
        return $data;
    }

    /**
     * Fill in the blanks: what the student wrote in each place.
     *
     * @param array $response
     * @return string[]|null null when the given code was changed
     */
    public function blank_zones(array $response): ?array {
        return blanks::zones($this->blanks, (string) ($response['answer'] ?? ''), (string) ($response['blanks'] ?? ''));
    }

    /**
     * What is wrong with an answer to a question with blanks.
     *
     * @param array $response
     * @return string message, '' when nothing or for another kind of question
     */
    public function blanks_error(array $response): string {
        if ($this->blanks === '') {
            return '';
        }
        $zones = $this->blank_zones($response);
        if ($zones === null) {
            return get_string('blanks_changed', 'qtype_codelab');
        }
        return in_array('', array_map('trim', $zones), true) ? get_string('blanks_unfilled', 'qtype_codelab') : '';
    }

    /**
     * The code of the student for the rules (forbidden and required words): with blanks only what is in the places.
     *
     * @param array $response
     * @return string
     */
    public function own_code(array $response): string {
        $zones = $this->blanks === '' ? null : $this->blank_zones($response);
        return $zones === null ? (string) ($response['answer'] ?? '') : implode("\n", $zones);
    }

    /**
     * The tests as they are run: those of a C# question with a database have its whole SQL (see grader::with_database()).
     *
     * @return array
     */
    public function tests_to_run(): array {
        return grader::with_database((string) $this->language, $this->tests, (string) $this->dbsetup);
    }

    /**
     * Key of the results of an answer in the cache: everything that changes them.
     *
     * @param string $answer
     * @return string
     */
    public function results_key(string $answer): string {
        $program = grader::program((string) $this->prefix, $answer, (string) $this->suffix, (string) $this->language);
        $parts = [$this->language, $program, $this->tests_to_run(), $this->comparison, (float) $this->tolerance,
            (int) $this->cputime, (int) $this->memorylimit, $this->files, (string) $this->compiler, (string) $this->std];
        // Only with a checker script, so that the kept results of other questions stay valid.
        if ($this->comparison === 'checker') {
            array_push($parts, (string) $this->checkerlang, (string) $this->checker);
        }
        return sha1(json_encode($parts));
    }

    /**
     * Results of the tests for an answer: kept in the application cache, so a review or a regrade of the same answer does
     * not run it on Jobe again. The times are kept with them and the time limit is applied to the kept times, so a
     * regrade does not change a grade because the server is busier another day.
     *
     * @param array $response
     * @return array results of grader::run_tests with 'slow' (see grader::apply_time_limit), empty without tests or an
     *     answer
     */
    public function test_results(array $response): array {
        $answer = (string) ($response['answer'] ?? '');
        if (!$this->has_tests() || trim($answer) === '') {
            return [];
        }
        if (array_filter($this->tests, fn($tc) => !empty($tc['unknown']))) {
            // Nothing to compare the output with: the teacher grades the answer.
            return array_map(fn() => ['status' => 'notconfigured', 'passed' => false, 'got' => '', 'cmpinfo' => '',
                'stderr' => get_string('expectedunknown', 'qtype_codelab', ''), 'time' => null, 'memory' => null], $this->tests);
        }
        $program = grader::program((string) $this->prefix, $answer, (string) $this->suffix, (string) $this->language);
        $key = $this->results_key($answer);
        if (isset($this->resultcache[$key])) {
            return grader::apply_time_limit($this->resultcache[$key], (float) $this->timelimit);
        }
        $cache = \cache::make('qtype_codelab', 'results');
        $results = $cache->get($key);
        if ($results === false) {
            $tests = $this->tests_to_run();
            $database = grader::needs_database((string) $this->language, $tests);
            $jobe = question_jobe::client_for((string) $this->language, (int) $this->cputime, (int) $this->memorylimit, $database);
            $results = (new grader($jobe))->run_tests(
                $this->language,
                $program,
                $tests,
                $this->comparison,
                (float) $this->tolerance,
                $this->files,
                (string) $this->compiler,
                (string) $this->std
            );
            $checker = checker::of($this);
            $results = $checker ? $checker->apply($this->language, $this->tests, $results) : $results;
            // A failure of the sandbox or of the checker script is not kept: the next try may work.
            if (!grader::sandbox_failed($results)) {
                $cache->set($key, $results);
            }
        }
        $this->resultcache[$key] = $results;
        return grader::apply_time_limit($results, (float) $this->timelimit);
    }

    /**
     * The code quality of an answer (memory errors, warnings of the compiler), kept in the cache like the results of the
     * tests. An answer that passes no test has nothing to lose and is not checked.
     *
     * @param array $response
     * @return array|null result of quality::check(), null when there is nothing to check
     */
    public function quality_result(array $response): ?array {
        $quality = quality::of($this);
        $answer = (string) ($response['answer'] ?? '');
        if (!$quality || !$this->has_tests() || trim($answer) === '') {
            return null;
        }
        $results = $this->test_results($response);
        if (grader::sandbox_failed($results) || grader::fraction($this->tests, $results) <= 0) {
            return null;
        }
        $key = sha1(json_encode(['quality', $this->results_key($answer), (string) $this->prefix, $quality->safety > 0,
            $quality->warnings > 0]));
        if (isset($this->resultcache[$key])) {
            return $this->resultcache[$key];
        }
        $cache = \cache::make('qtype_codelab', 'results');
        $result = $cache->get($key);
        if ($result === false) {
            $result = $quality->check($this, $answer, $this->tests);
            if ($result['status'] === quality::DONE) {
                $cache->set($key, $result);
            }
        }
        $this->resultcache[$key] = $result;
        return $result;
    }

    /**
     * Whether the code quality had to be checked and the runner could not do it.
     *
     * @param array $response
     * @return bool
     */
    protected function quality_failed(array $response): bool {
        $result = $this->quality_result($response);
        return $result !== null && $result['status'] !== quality::DONE;
    }

    /**
     * Grade by the share of the weight of the passed tests. When Jobe could not check the program, the teacher grades it.
     *
     * @param array $response
     * @return array [fraction, state]
     */
    public function grade_response(array $response) {
        if ($this->lostvariant) {
            return [0, question_state::$needsgrading];
        }
        // The given code is not as it was: changed past the editor, or by the teacher after this answer. The teacher decides.
        if ($this->blanks !== '' && $this->blank_zones($response) === null) {
            return [0, question_state::$needsgrading];
        }
        $results = $this->test_results($response);
        if (grader::sandbox_failed($results)) {
            return [0, question_state::$needsgrading];
        }
        $fraction = grader::fraction($this->tests, $results);
        if ($this->findbug) {
            // Half of the mark for the line of the bug, half for a fix that passes the tests.
            $fraction = findbug::fraction(
                findbug::line_right($response['bugline'] ?? 0, (int) $this->bugline),
                $fraction,
                findbug::is_changed((string) ($response['answer'] ?? ''), (string) $this->template)
            );
        }
        // A Parsons problem with a part of the mark for the order: lines in their place count when the tests fail.
        if ($fraction < 1 && $this->parsons && (int) $this->ordercheck === order::PARTIAL) {
            $fraction = max($fraction, order::partial_fraction(
                (string) ($response['answer'] ?? ''),
                (string) $this->solution,
                (string) $this->language
            ));
        }
        if ($this->quality_failed($response)) {
            return [0, question_state::$needsgrading];
        }
        $found = $this->quality_result($response);
        if ($found !== null) {
            $fraction = max(0.0, round($fraction * (1 - quality::of($this)->deduction($found) / 100), 7));
        }
        $violations = constraints::check($this->own_code($response), (string) $this->language, (string) $this->rules);
        $fraction = constraints::apply_penalty($fraction, $violations);
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    /**
     * Summary of the answer: the program text.
     *
     * @param array $response
     * @return string|null
     */
    public function summarise_response(array $response) {
        if (!isset($response['answer'])) {
            return null;
        }
        return $this->findbug ? findbug::summary((int) ($response['bugline'] ?? 0), (string) $response['answer'])
            : (string) $response['answer'];
    }

    /**
     * The summary is the program text.
     *
     * @param string $summary
     * @return array
     */
    public function un_summarise_response(string $summary) {
        if ($summary === '') {
            return [];
        }
        return $this->findbug ? findbug::from_summary($summary) : ['answer' => $summary];
    }

    /**
     * The teacher's program, when there is one.
     *
     * @return array|null
     */
    public function get_correct_response() {
        if (trim((string) $this->solution) === '') {
            return null;
        }
        return $this->findbug ? ['answer' => $this->solution, 'bugline' => (int) $this->bugline] : ['answer' => $this->solution];
    }

    /**
     * Whether the student pressed Check in this request (behaviours Interactive with multiple tries, Adaptive mode and
     * Immediate feedback). The question engine does not tell the question, so the submitted fields are looked at.
     *
     * @return bool
     */
    protected function check_requested(): bool {
        if (self::$checkrequested !== null) {
            return self::$checkrequested;
        }
        foreach (array_keys((array) data_submitted()) as $name) {
            if (preg_match('/^q\d+:\d+_-submit$/', $name)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Whether an answer has code and, when the student pressed Check, Jobe could run it. A failure of Jobe during Check
     * makes the answer invalid: the try is not used and the student can check again. The final submit grades it anyway
     * (see is_gradable_response), and then the teacher grades it.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response) {
        if (!$this->is_gradable_response($response)) {
            return false;
        }
        // Find the bug: the line with the bug must be chosen (the answer is still graded without it when the attempt ends).
        if ($this->findbug && (int) ($response['bugline'] ?? 0) <= 0) {
            return false;
        }
        // Every place needs code (an answer with an empty one is still graded when the attempt ends).
        if ($this->blanks_error($response) !== '') {
            return false;
        }
        return !$this->check_requested()
            || (!grader::sandbox_failed($this->test_results($response)) && !$this->quality_failed($response));
    }

    /**
     * An answer can be graded when it has code.
     *
     * @param array $response
     * @return bool
     */
    public function is_gradable_response(array $response) {
        // With blanks the given code alone is no answer.
        return trim($this->own_code($response)) !== '';
    }

    /**
     * Message shown when the answer is empty, or when Jobe could not check it.
     *
     * @param array $response
     * @return string
     */
    public function get_validation_error(array $response) {
        if (!$this->is_gradable_response($response)) {
            return get_string('noanswer', 'qtype_codelab');
        }
        if ($this->findbug && (int) ($response['bugline'] ?? 0) <= 0) {
            return get_string('findbug_noline', 'qtype_codelab');
        }
        $error = $this->blanks_error($response);
        if ($error !== '') {
            return $error;
        }
        return $this->is_complete_response($response) ? '' : get_string('checkfailed', 'qtype_codelab');
    }

    /**
     * Two answers are the same when the program text is the same.
     *
     * @param array $prevresponse
     * @param array $newresponse
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse) {
        return question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, 'answer')
            && (!$this->findbug || (int) ($prevresponse['bugline'] ?? 0) === (int) ($newresponse['bugline'] ?? 0));
    }
}

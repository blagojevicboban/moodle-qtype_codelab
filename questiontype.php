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
 * Question type class for the CodeLab question type.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_codelab\local\blanks;
use qtype_codelab\local\checker;
use qtype_codelab\local\constraints;
use qtype_codelab\local\findbug;
use qtype_codelab\local\gaps;
use qtype_codelab\local\grader;
use qtype_codelab\local\order;
use qtype_codelab\local\params;
use qtype_codelab\local\quality;
use qtype_codelab\local\predict_question;
use qtype_codelab\local\question_jobe;
use tiny_codelab\local\binary;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/type/codelab/question.php');

/**
 * The CodeLab question type: the student writes a program in a code editor. With tests it is run on the Jobe server and
 * graded automatically; without tests the teacher grades it.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_codelab extends question_type {
    /** @var grader|null set by tests: runs the solution for the variants */
    public static $variantgrader = null;

    /** @var array outputs of the solution for variants in this request, so that a save does not run them again */
    protected static $variantcache = [];

    /** @var array results of the solution in this request: the check of the form runs it, the save uses the same results */
    protected static $fillcache = [];

    /** Languages in the order they are offered. */
    const LANGUAGES = ['c', 'cpp', 'python', 'java', 'csharp', 'javascript', 'pascal', 'php', 'mysql',
        'typescript', 'bash', 'go', 'rust', 'r', 'ruby', 'lua', 'kotlin', 'perl', 'octave',
        'julia', 'scheme', 'dart', 'scala', 'elixir', 'swift', 'haskell', 'web'];

    /**
     * Extra fields kept in qtype_codelab_options (also used for backup, restore, import and export).
     *
     * @return array
     */
    public function extra_question_fields() {
        return ['qtype_codelab_options', 'language', 'template', 'solution', 'prefix', 'suffix', 'tests', 'showtests',
            'comparison', 'tolerance', 'cputime', 'memorylimit', 'noassist', 'parsons', 'distractors', 'aihints',
            'nopaste', 'timelimit', 'ordercheck', 'files', 'gaps', 'compiler', 'std', 'rules', 'history', 'findbug', 'bugline',
            'lockframe', 'bugsafe', 'predict', 'checker', 'checkerlang',
            'params', 'variants', 'safetypenalty', 'warningpenalty', 'dbsetup'];
    }

    /**
     * Questions without tests are graded by the teacher; this is decided per question.
     *
     * @return bool
     */
    public function is_manual_graded() {
        return false;
    }

    /**
     * This type stores no files with the response.
     *
     * @return array
     */
    public function response_file_areas() {
        return [];
    }

    /**
     * Random questions may pick CodeLab questions.
     *
     * @return bool
     */
    public function is_usable_by_random() {
        return true;
    }

    /**
     * A random guess has no score.
     *
     * @param stdClass $questiondata
     * @return int|null
     */
    public function get_random_guess_score($questiondata) {
        return empty(grader::decode_tests($questiondata->options->tests ?? '')) ? null : 0;
    }

    /**
     * Names of the languages for a select menu: those that can run on this site (tiny_codelab), and the language of the
     * question being edited.
     *
     * @param string|null $current language of the question being edited
     * @return array code => name
     */
    public static function language_options(?string $current = null): array {
        $offered = \tiny_codelab\local\languages::offered($current);
        $options = [];
        foreach (array_intersect(self::LANGUAGES, $offered) as $lang) {
            $options[$lang] = get_string('lang_' . $lang, 'qtype_codelab');
        }
        // HTML/CSS/JS graded with assertions in jsdom: only when the CodeLab runner (0.30.0) reports it.
        if (\tiny_codelab\local\interactive::graded_available('web') || $current === 'web') {
            $options['web'] = get_string('lang_web', 'qtype_codelab');
        }
        return $options;
    }

    /**
     * Tests from the editing form (repeated fields), or the JSON given directly (scripts, import).
     *
     * @param stdClass $form
     * @return array decoded tests
     */
    public static function tests_from_form($form): array {
        if (!isset($form->teststdin) || !is_array($form->teststdin)) {
            return grader::decode_tests(is_string($form->tests ?? null) ? $form->tests : '');
        }
        $tests = [];
        foreach ($form->teststdin as $i => $stdin) {
            $stdin = grader::unix((string) $stdin);
            $expected = grader::unix((string) ($form->testexpected[$i] ?? ''));
            $code = rtrim(grader::unix((string) ($form->testcode[$i] ?? '')), "\n");
            $setup = rtrim(grader::unix((string) ($form->testsetup[$i] ?? '')), "\n");
            $outfile = trim((string) ($form->testoutfile[$i] ?? ''));
            $outexpected = grader::unix((string) ($form->testoutexpected[$i] ?? ''));
            $args = rtrim(grader::unix((string) ($form->testargs[$i] ?? '')), "\n");
            if (trim($stdin . $expected . $code . $setup . $outfile . $outexpected . $args) === '') {
                continue;
            }
            $weight = $form->testweight[$i] ?? 1;
            $tests[] = [
                'stdin' => $stdin,
                'expected' => $expected,
                'code' => $code,
                'hidden' => !empty($form->testhidden[$i]),
                'weight' => is_numeric($weight) ? max(0.0, (float) $weight) : 1.0,
                'setup' => $setup,
                'statecheck' => !empty($form->teststatecheck[$i]),
                'outfile' => $outfile,
                'outexpected' => $outexpected,
                'args' => $args,
            ] + ($outfile !== '' && !empty($form->testoutbinary[$i]) ? ['outbinary' => true] : []);
        }
        return $tests;
    }

    /**
     * Input files from the editing form (repeated fields), or the JSON given directly (scripts, import).
     *
     * @param stdClass $form
     * @return array decoded files
     */
    public static function files_from_form($form): array {
        if (!isset($form->filename) || !is_array($form->filename)) {
            return grader::decode_files(is_string($form->files ?? null) ? $form->files : '');
        }
        $raw = [];
        foreach ($form->filename as $i => $name) {
            $name = trim((string) $name);
            $text = grader::unix((string) ($form->filetext[$i] ?? ''));
            if ($name === '' && trim($text) === '') {
                continue;
            }
            if (!empty($form->filebinary[$i])) {
                // The form shows the bytes in hexadecimal digits; it refuses anything else.
                $raw[] = ['name' => $name, 'text' => base64_encode((string) binary::from_hex($text)), 'encoding' => 'base64'];
                continue;
            }
            $raw[] = ['name' => $name, 'text' => $text];
        }
        return grader::decode_files(json_encode($raw));
    }

    /**
     * Save the options; tests without an expected output get the output of the teacher's solution.
     *
     * @param stdClass $question form data
     * @return bool|stdClass
     */
    public function save_question_options($question) {
        $files = self::files_from_form($question);
        $question->files = json_encode($files);
        $tests = self::tests_from_form($question);
        $question->predict = self::is_predict($question) ? 1 : 0;
        if ($question->predict) {
            $question = self::prepare_predict($question);
        }
        $tests = self::needed_tests($question, $tests);
        $question->params = trim(grader::unix((string) ($question->params ?? '')));
        if ($question->params === '') {
            $question->variants = '';
            $tests = self::fill_expected($question, $tests, null, $files);
            $question->tests = json_encode($tests);
            if (array_filter($tests, fn($tc) => !empty($tc['unknown']))) {
                // The form does not let this through; an import or a script gets here.
                \core\notification::warning(get_string('expectedunknown_saved', 'qtype_codelab', s($question->name ?? '')));
            }
        } else {
            // The outputs differ from variant to variant, so they are kept with the variants and not in the tests.
            $tests = array_map(fn($tc) => array_diff_key($tc, ['unknown' => true]), $tests);
            $made = self::make_variants($question, $tests, $files);
            if ($made['error'] !== '') {
                return (object) ['error' => $made['error']];
            }
            $question->variants = json_encode($made['variants']);
            $question->tests = json_encode($tests);
        }
        $question->checkerlang = checker::language($question->checkerlang ?? '');
        // Only a C# program has a database of its own (SQL questions have their tables in the code before the answer).
        $question->dbsetup = ($question->language ?? '') === 'csharp'
            ? rtrim(grader::unix((string) ($question->dbsetup ?? ''))) : '';
        foreach (['prefix', 'suffix', 'template', 'solution', 'distractors', 'checker'] as $field) {
            $question->$field = grader::unix((string) ($question->$field ?? ''));
        }
        foreach (['showtests', 'noassist', 'nopaste', 'parsons', 'aihints', 'lockframe'] as $field) {
            $question->$field = empty($question->$field) ? 0 : 1;
        }
        // Recorded unless turned off (questions saved by scripts and imports without the field keep it on).
        $question->history = isset($question->history) && empty($question->history) ? 0 : 1;
        $question->comparison = self::comparison($question);
        $question->tolerance = self::tolerance($question->tolerance ?? null);
        $question->cputime = self::limit($question->cputime ?? 0);
        $question->memorylimit = self::limit($question->memorylimit ?? 0);
        $question->timelimit = self::time_limit($question->timelimit ?? 0);
        $question->ordercheck = self::order_check($question->ordercheck ?? 0);
        $question->gaps = self::gaps_count($question->gaps ?? 0);
        // Find the bug needs a template with the bug and a line of it; it is not a Parsons problem.
        $question->bugline = findbug::bugline($question->bugline ?? 0, (string) $question->template);
        $question->findbug = !empty($question->findbug) && $question->bugline > 0 && empty($question->parsons) ? 1 : 0;
        $question->bugsafe = $question->findbug
            ? findbug::safe_spec($question->bugsafe ?? '', (string) $question->template, $question->bugline)
            : '';
        // Code quality: only for C and C++ programs that are run.
        $quality = quality::of($question);
        $question->safetypenalty = $quality ? $quality->safety : 0;
        $question->warningpenalty = $quality ? $quality->warnings : 0;
        $question->compiler = trim((string) ($question->compiler ?? ''));
        $question->std = trim((string) ($question->std ?? ''));
        if (isset($question->rulesforbid) || isset($question->rulesrequire)) {
            $question->rules = constraints::encode(
                (string) ($question->rulesforbid ?? ''),
                (string) ($question->rulesrequire ?? ''),
                $question->rulespenalty ?? constraints::DEFAULT_PENALTY
            );
        } else {
            $question->rules = (string) ($question->rules ?? '');
        }
        $result = parent::save_question_options($question);
        $this->save_hints($question);
        return $result;
    }

    /**
     * The variants of a question with parameters, with the outputs of the solution.
     *
     * @param stdClass $question form data, or imported data with variants
     * @param array $tests decoded tests
     * @param array $files decoded input files
     * @return array ['variants' => array to save, 'error' => why there are none, empty otherwise]
     */
    public static function make_variants($question, array $tests, array $files): array {
        $parsed = params::parse($question->params);
        if ($parsed['badline'] || !$parsed['groups']) {
            return ['variants' => [], 'error' => get_string('params_badline', 'qtype_codelab', $parsed['badline'] ?: 1)];
        }
        $imported = !isset($question->variantcount) && !empty($question->variants);
        $saved = params::decode($imported ? $question->variants : '');
        $seed = $imported ? $saved['seed'] : max(1, (int) ($question->paramseed ?? 1));
        $count = $imported ? $saved['count'] : params::count($question->variantcount ?? 0);
        $names = params::names($parsed['groups']);
        $known = fn($row) => !array_diff($names, array_keys($row['values']));
        if ($saved['rows'] && count(array_filter($saved['rows'], $known)) === count($saved['rows'])) {
            // An import brings its outputs: nothing is run.
            return ['variants' => $saved, 'error' => ''];
        }
        $rows = [];
        foreach (params::pick($parsed['groups'], $seed, $count) as $n => $values) {
            $row = self::variant_outputs($question, $tests, $files, $values);
            if ($row['error'] !== '') {
                return ['variants' => [], 'error' => self::variant_label($n, $values) . ': '
                    . get_string('params_nooutput', 'qtype_codelab', $row['error'])];
            }
            unset($row['error']);
            $rows[] = $row;
        }
        return ['variants' => ['seed' => $seed, 'count' => $count, 'rows' => $rows], 'error' => ''];
    }

    /**
     * The outputs of the solution for one variant, for the tests without an expected output.
     *
     * @param stdClass $question form data
     * @param array $tests decoded tests, with the marks
     * @param array $files decoded input files, with the marks
     * @param array $values
     * @return array ['values', 'expected' => index of the test => output, 'files' => index => output file, 'error' => why
     *     an output is not known, empty otherwise]
     */
    public static function variant_outputs($question, array $tests, array $files, array $values): array {
        $data = (object) params::apply_form((array) $question, $values);
        $tests = params::apply_tests($tests, $values);
        $files = params::apply_files($files, $values);
        $limits = [$data->cputime ?? 0, $data->memorylimit ?? 0, $data->compiler ?? '', $data->std ?? ''];
        $key = sha1(json_encode([$data->language ?? '', $data->prefix ?? '', $data->solution ?? '', $data->suffix ?? '',
            $data->dbsetup ?? '', self::comparison($data), $tests, $files, $limits]));
        if (isset(self::$variantcache[$key])) {
            return ['values' => $values] + self::$variantcache[$key];
        }
        $error = '';
        $filled = self::fill_expected($data, $tests, self::$variantgrader, $files, $error);
        if ($error === '' && $tests === self::predict_tests([]) && $filled[0]['expected'] === '' && !checker::of($data)) {
            // The only test would pass for a program that does nothing.
            $error = get_string('nooutput', 'tiny_codelab');
        }
        $row = ['expected' => [], 'files' => [], 'error' => $error];
        foreach ($filled as $i => $tc) {
            if ($tests[$i]['expected'] === '' && $tc['expected'] !== '') {
                $row['expected'][$i] = $tc['expected'];
            }
            if (($tests[$i]['outexpected'] ?? '') === '' && ($tc['outexpected'] ?? '') !== '') {
                $row['files'][$i] = $tc['outexpected'];
                if (!empty($tc['outbinary'])) {
                    $row['binary'][] = $i;
                }
            }
        }
        if ($error === '' && self::$variantgrader === null) {
            self::$variantcache[$key] = $row;
        }
        return ['values' => $values] + $row;
    }

    /**
     * The name of a variant for the teacher.
     *
     * @param int $n index of the variant, from 0
     * @param array $values
     * @return string
     */
    public static function variant_label(int $n, array $values): string {
        return get_string('params_variant', 'qtype_codelab', ['number' => $n + 1, 'values' => params::label($values)]);
    }

    /**
     * Whether form data or saved options are a Predict the output question: it needs a program, and it is not a Parsons
     * problem, Find the bug or a question in a language without a printed output.
     *
     * @param stdClass $data
     * @return bool
     */
    public static function is_predict($data): bool {
        return !empty($data->predict) && empty($data->parsons) && empty($data->findbug)
            && trim((string) ($data->template ?? '')) !== ''
            && !in_array((string) ($data->language ?? 'c'), predict_question::NOT_FOR, true);
    }

    /**
     * Predict the output: the program is also the solution, so the outputs are taken from it and checked with it; they are
     * compared as text or as numbers.
     *
     * @param stdClass $data form data
     * @return stdClass
     */
    public static function prepare_predict($data) {
        $data->solution = (string) $data->template;
        $data->comparison = in_array(self::comparison($data), ['exact', 'numbers'], true) ? self::comparison($data) : 'spaces';
        return $data;
    }

    /**
     * Predict the output: a program without input has one empty test.
     *
     * @param array $tests decoded tests
     * @return array
     */
    public static function predict_tests(array $tests): array {
        return $tests ?: grader::decode_tests('[{}]');
    }

    /**
     * The tests of the form, or one empty test when a question without tests is still run: Predict the output, a checker
     * script (it may check a program without input and without an expected output), and parameters with a solution (its
     * output differs from variant to variant, so the teacher cannot write it).
     *
     * @param stdClass $question form data
     * @param array $tests decoded tests
     * @return array
     */
    public static function needed_tests($question, array $tests): array {
        $computed = trim((string) ($question->params ?? '')) !== '' && trim((string) ($question->solution ?? '')) !== '';
        $run = self::is_predict($question) || checker::of($question) || $computed;
        return $run ? self::predict_tests($tests) : $tests;
    }

    #[\Override]
    public function import_from_xml($data, $question, qformat_xml $format, $extra = null) {
        // This type exports no answers, which the parent expects.
        if (isset($data['#'])) {
            $data['#']['answer'] = $data['#']['answer'] ?? [];
        }
        return parent::import_from_xml($data, $question, $format, $extra);
    }

    #[\Override]
    protected function make_question_instance($questiondata) {
        $question = parent::make_question_instance($questiondata);
        return self::is_predict($questiondata->options) ? new predict_question() : $question;
    }

    /**
     * Load the options, with the tests also decoded (testlist) for the editing form.
     *
     * @param stdClass $question
     * @return bool
     */
    public function get_question_options($question) {
        $result = parent::get_question_options($question);
        $question->options->testlist = grader::decode_tests($question->options->tests ?? '');
        $question->options->variantlist = params::decode($question->options->variants ?? '');
        $question->options->filelist = grader::decode_files($question->options->files ?? '');
        return $result;
    }

    /**
     * Fill in the expected outputs and output files that are empty by running the solution (only when there is one). A test
     * whose output is still not known is marked 'unknown': an empty expected output would pass an answer that does nothing.
     *
     * @param stdClass $question form data
     * @param array $tests decoded tests
     * @param grader|null $grader
     * @param array|null $files decoded input files (null to read from $question)
     * @param string|null $error set to the first reason why an output is not known, empty when all are
     * @return array tests
     */
    public static function fill_expected(
        $question,
        array $tests,
        ?grader $grader = null,
        ?array $files = null,
        ?string &$error = null
    ): array {
        $error = '';
        $lang = (string) ($question->language ?? 'c');
        $nooutput = fn($tc) => $tc['expected'] === ''
            && !\qtype_codelab\local\unittest::is_unit_test($lang, $tc['code'] ?? '');
        $nofile = fn($tc) => ($tc['outfile'] ?? '') !== '' && ($tc['outexpected'] ?? '') === '';
        $missing = array_keys(array_filter($tests, fn($tc) => $nooutput($tc) || $nofile($tc)));
        foreach (array_diff(array_keys($tests), $missing) as $i) {
            unset($tests[$i]['unknown']);
        }
        if (!$missing || trim((string) ($question->solution ?? '')) === '') {
            return $tests;
        }
        $program = grader::program(
            (string) ($question->prefix ?? ''),
            (string) $question->solution,
            (string) ($question->suffix ?? ''),
            $lang
        );
        $subset = array_map(fn($i) => array_diff_key($tests[$i], ['unknown' => true]), $missing);
        $subset = grader::with_database($lang, $subset, (string) ($question->dbsetup ?? ''));
        $database = grader::needs_database($lang, $subset);
        $files = $files ?? self::files_from_form($question);
        // A checker script may judge the output without an expected one.
        $byscript = checker::of($question) !== null;
        $key = $grader ? '' : sha1(json_encode([$lang, $program, $subset, $files, $question->compiler ?? '', $question->std ?? '',
            self::limit($question->cputime ?? 0), self::limit($question->memorylimit ?? 0)]));
        $results = self::$fillcache[$key] ?? ($grader ?? new grader(self::jobe_for($question, $database)))->run_tests(
            (string) $question->language,
            $program,
            $subset,
            'spaces',
            grader::TOLERANCE,
            $files,
            (string) ($question->compiler ?? ''),
            (string) ($question->std ?? '')
        );
        if ($key !== '' && !grader::sandbox_failed($results)) {
            self::$fillcache[$key] = $results;
        }
        $regex = self::comparison($question) === 'regex';
        foreach ($missing as $n => $i) {
            if ($error === '' && ($results[$n]['status'] ?? '') !== 'ok') {
                $status = (string) ($results[$n]['status'] ?? 'error');
                $error = trim(get_string('status_' . $status, 'tiny_codelab') . "\n" . ($results[$n]['cmpinfo'] ?? '') . "\n"
                    . ($results[$n]['stderr'] ?? ''));
            } else if ($error === '' && $nofile($tests[$i]) && !isset($results[$n]['file'])) {
                $error = grader::no_file($tests[$i], $results[$n]);
            }
            if (($results[$n]['status'] ?? '') === 'ok') {
                // For the comparison regex the output becomes a pattern that matches only itself.
                $pattern = fn(string $got) => $regex ? preg_quote(grader::normalise($got, true)) : $got;
                if ($nooutput($tests[$i])) {
                    $tests[$i]['expected'] = $pattern($results[$n]['got']);
                }
                if ($nofile($tests[$i]) && isset($results[$n]['file'])) {
                    $isbinary = !empty($results[$n]['filebinary']);
                    $tests[$i]['outexpected'] = $isbinary ? $results[$n]['file'] : $pattern($results[$n]['file']);
                    $tests[$i] += $isbinary ? ['outbinary' => true] : [];
                }
            }
            unset($tests[$i]['unknown']);
            $known = ($results[$n]['status'] ?? '') === 'ok' && (!$nofile($tests[$i]) || isset($results[$n]['file']));
            if (!$known && !$byscript) {
                $tests[$i]['unknown'] = true;
            }
        }
        return $tests;
    }

    /**
     * Run the solution of the editing form on its tests that have an expected output (the empty ones are filled from
     * it when saving).
     *
     * @param array $data data of the editing form
     * @param grader|null $grader
     * @param checker|null $checker the checker script of the form, when the outputs are checked with one
     * @return array ['compile' => compiler message or null, 'failed' => [form index of the test => output]]; nothing
     *     failed when there is no solution or Jobe could not run it; also 'checker' => why the checker script does not work
     */
    public static function check_solution(array $data, ?grader $grader = null, ?checker $checker = null): array {
        $none = ['compile' => null, 'failed' => []];
        $checker = $checker ?? checker::of((object) $data);
        if (trim((string) ($data['solution'] ?? '')) === '') {
            return $none;
        }
        $lang = (string) ($data['language'] ?? 'c');
        $tests = [];
        foreach ($data['teststdin'] ?? [] as $i => $stdin) {
            $expected = grader::unix((string) ($data['testexpected'][$i] ?? ''));
            $tcode = (string) ($data['testcode'][$i] ?? '');
            // An output file without its expected text is filled from the solution when saving: nothing to check.
            $outexpected = grader::unix((string) ($data['testoutexpected'][$i] ?? ''));
            $outfile = $outexpected === '' ? '' : trim((string) ($data['testoutfile'][$i] ?? ''));
            $byscript = $checker && trim($stdin . $tcode . ($data['testargs'][$i] ?? '')) !== '';
            if ($expected !== '' || $outfile !== '' || $byscript || \qtype_codelab\local\unittest::is_unit_test($lang, $tcode)) {
                $tests[$i] = ['outfile' => $outfile, 'outexpected' => $outexpected,
                    'stdin' => grader::unix((string) $stdin), 'expected' => $expected,
                    'code' => $tcode, 'hidden' => false, 'weight' => 1.0,
                    'setup' => (string) ($data['testsetup'][$i] ?? ''), 'statecheck' => !empty($data['teststatecheck'][$i]),
                    'args' => rtrim(grader::unix((string) ($data['testargs'][$i] ?? '')), "\n")]
                    + (empty($data['testoutbinary'][$i]) ? [] : ['outbinary' => true]);
            }
        }
        if (!$tests && $checker) {
            $tests = grader::decode_tests('[{}]');
        }
        if (!$tests) {
            return $none;
        }
        $program = grader::program(
            (string) ($data['prefix'] ?? ''),
            (string) $data['solution'],
            (string) ($data['suffix'] ?? ''),
            $lang
        );
        $torun = grader::with_database($lang, array_values($tests), (string) ($data['dbsetup'] ?? ''));
        $grader = $grader ?? new grader(self::jobe_for((object) $data, grader::needs_database($lang, $torun)));
        $results = $grader->run_tests(
            (string) ($data['language'] ?? 'c'),
            $program,
            $torun,
            self::comparison((object) $data),
            self::tolerance($data['tolerance'] ?? null),
            self::files_from_form((object) $data),
            (string) ($data['compiler'] ?? ''),
            (string) ($data['std'] ?? '')
        );
        if ($checker) {
            // An empty expected output is taken from the solution when saving.
            $cases = array_values($tests);
            foreach ($cases as $n => $tc) {
                $cases[$n]['expected'] = $tc['expected'] === '' && checker::judges($lang, $tc)
                    ? ($results[$n]['got'] ?? '') : $tc['expected'];
            }
            $results = $checker->apply($lang, $cases, $results);
            if ($results[0]['status'] === checker::FAILED) {
                return ['checker' => (string) $results[0]['stderr']] + $none;
            }
        }
        // A server that is down must not keep the teacher from saving.
        if (grader::sandbox_failed($results)) {
            return $none;
        }
        // No test compiles: the solution itself does not (with test code a single test may not compile).
        if (!array_filter($results, fn($r) => $r['status'] !== 'compile')) {
            return ['compile' => (string) $results[0]['cmpinfo'], 'failed' => []];
        }
        $failed = [];
        foreach (array_keys($tests) as $n => $i) {
            $r = $results[$n];
            $tc = $tests[$i];
            // With only the file given, the expected output is taken from the solution when saving.
            $fileonly = $tc['outfile'] !== '' && $tc['expected'] === ''
                && !\qtype_codelab\local\unittest::is_unit_test($lang, $tc['code']);
            if ($fileonly ? !empty($r['filepassed']) : !empty($r['passed'])) {
                continue;
            }
            $detail = $r['status'] === 'compile' ? $r['cmpinfo'] : $r['stderr'];
            if ($r['status'] !== 'ok') {
                $failed[$i] = trim($r['got'] . "\n" . $detail);
            } else if ($tc['outfile'] !== '' && empty($r['filepassed'])) {
                $failed[$i] = $r['file'] === null
                    ? grader::no_file($tc, $r)
                    : get_string('outfilename', 'qtype_codelab', $tc['outfile']) . "\n"
                        . (empty($r['filebinary']) ? $r['file'] : grader::bytes_text($tc['outexpected'], $r['file']));
            } else {
                $failed[$i] = isset($r['fraction']) ? rtrim($r['got']) . "\n" . self::verdict_text($r) : $r['got'];
            }
        }
        return ['compile' => null, 'failed' => $failed];
    }

    /**
     * What a checker script said about a test that is not fully right.
     *
     * @param array $result
     * @return string empty without a checker script
     */
    public static function verdict_text(array $result): string {
        if (!isset($result['fraction'])) {
            return '';
        }
        return trim(checker::percent((float) $result['fraction']) . '% ' . ($result['message'] ?? ''));
    }

    /**
     * The comparison of a question or of form data. Data from before 0.6.0 (scripts, old exports) has ignorespaces.
     *
     * @param stdClass $data
     * @return string one of grader::COMPARISONS
     */
    public static function comparison($data): string {
        if (isset($data->comparison) && in_array($data->comparison, grader::COMPARISONS, true)) {
            // SQL and HTML have no checker script.
            if ($data->comparison === 'checker' && in_array($data->language ?? '', checker::NOT_FOR, true)) {
                return 'spaces';
            }
            return $data->comparison;
        }
        return isset($data->ignorespaces) && empty($data->ignorespaces) ? 'exact' : 'spaces';
    }

    /**
     * A time or memory limit: a whole number of at least 0 (0 or empty keeps the default).
     *
     * @param mixed $value
     * @return int
     */
    public static function limit($value): int {
        return is_numeric($value) && (int) $value > 0 ? (int) $value : 0;
    }

    /**
     * A time limit per test: seconds from grader::MIN_TIMELIMIT to grader::MAX_TIMELIMIT with 2 decimals, 0 (none) for
     * anything else.
     *
     * @param mixed $value
     * @return float
     */
    public static function time_limit($value): float {
        if (!is_numeric($value)) {
            return 0.0;
        }
        $value = round((float) $value, 2);
        return $value >= grader::MIN_TIMELIMIT && $value <= grader::MAX_TIMELIMIT ? $value : 0.0;
    }

    /**
     * The option Check order: off, on or on with a partial grade (see order), off for anything else.
     *
     * @param mixed $value
     * @return int
     */
    public static function order_check($value): int {
        $value = is_numeric($value) ? (int) $value : order::OFF;
        return in_array($value, [order::ON, order::PARTIAL], true) ? $value : order::OFF;
    }

    /**
     * Number of fill-in gaps in a Parsons problem (0..gaps::MAX_GAPS).
     *
     * @param mixed $value
     * @return int
     */
    public static function gaps_count($value): int {
        return is_numeric($value) ? max(0, min(gaps::MAX_GAPS, (int) $value)) : 0;
    }

    /**
     * Jobe client with the limits of a question or of form data, or null for the default client.
     *
     * @param stdClass $data
     * @param bool $database the program has a database
     * @return \tiny_codelab\local\jobe|null
     */
    protected static function jobe_for($data, bool $database = false): ?\tiny_codelab\local\jobe {
        return question_jobe::client_for(
            (string) ($data->language ?? ''),
            self::limit($data->cputime ?? 0),
            self::limit($data->memorylimit ?? 0),
            $database
        );
    }

    /**
     * The tolerance of the comparison numbers: a number of at least 0, the default when it is not given.
     *
     * @param mixed $value
     * @return float
     */
    public static function tolerance($value): float {
        return is_numeric($value) && (float) $value >= 0 ? (float) $value : grader::TOLERANCE;
    }

    /**
     * Give the question its options, with the tests decoded.
     *
     * @param question_definition $question
     * @param stdClass $questiondata
     */
    protected function initialise_question_instance(question_definition $question, $questiondata) {
        parent::initialise_question_instance($question, $questiondata);
        $question->tests = grader::decode_tests($questiondata->options->tests ?? '');
        $question->showtests = !empty($questiondata->options->showtests);
        $question->comparison = self::comparison($questiondata->options);
        $question->tolerance = self::tolerance($questiondata->options->tolerance ?? null);
        $question->checker = (string) ($questiondata->options->checker ?? '');
        $question->checkerlang = checker::language($questiondata->options->checkerlang ?? '');
        $question->cputime = self::limit($questiondata->options->cputime ?? 0);
        $question->memorylimit = self::limit($questiondata->options->memorylimit ?? 0);
        $question->noassist = !empty($questiondata->options->noassist);
        $question->parsons = !empty($questiondata->options->parsons);
        $question->distractors = (string) ($questiondata->options->distractors ?? '');
        $question->aihints = !empty($questiondata->options->aihints);
        $question->nopaste = !empty($questiondata->options->nopaste);
        $question->history = !isset($questiondata->options->history) || !empty($questiondata->options->history);
        $question->timelimit = self::time_limit($questiondata->options->timelimit ?? 0);
        // Check order and fill-in gaps only for a Parsons problem.
        $question->ordercheck = $question->parsons ? self::order_check($questiondata->options->ordercheck ?? 0) : order::OFF;
        $question->gaps = $question->parsons ? self::gaps_count($questiondata->options->gaps ?? 0) : 0;
        $question->files = grader::decode_files($questiondata->options->files ?? '');
        $bugline = findbug::bugline($questiondata->options->bugline ?? 0, (string) $question->template);
        $question->findbug = !empty($questiondata->options->findbug) && $bugline > 0 && !$question->parsons;
        $question->bugline = $question->findbug ? $bugline : 0;
        $question->lockframe = !empty($questiondata->options->lockframe) && !$question->parsons;
        $question->bugsafe = $question->findbug ? (string) ($questiondata->options->bugsafe ?? '') : '';
        // Fill in the blanks: the student starts from the program with empty places instead of the marks.
        $question->blanks = '';
        $predict = $question instanceof predict_question;
        if (!$predict && !$question->parsons && !$question->findbug && blanks::has((string) $question->template)) {
            $question->blanks = (string) $question->template;
            $question->template = blanks::start($question->blanks);
        }
        $question->compiler = (string) ($questiondata->options->compiler ?? '');
        $question->std = (string) ($questiondata->options->std ?? '');
        $question->variants = params::decode($questiondata->options->variants ?? '')['rows'];
    }
}

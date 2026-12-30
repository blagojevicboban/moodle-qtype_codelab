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

namespace qtype_codelab\local;

use tiny_codelab\local\binary;
use tiny_codelab\local\jobe;

/**
 * Runs a program on the tests of a question and compares the outputs.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class grader {
    /** Statuses meaning the server could not check the program: the answer is then left for the teacher. */
    const SANDBOX_FAILURES = ['error', 'busy', 'notconfigured', 'nolanguage', 'quota', 'suspended', 'expired',
        checker::FAILED];

    /** SQL: place of the data of a test, between the hidden code before the answer and the answer (see program()). */
    const DATA_MARKER = '-- {{CODELAB_DATA}}';

    /** SQL: statement before the test code of a test that checks the state of the database (see after_check()). */
    const CHECK_STATEMENT = "SELECT '#CODELAB-CHECK#' AS codelab_check;";

    /** Place of the test code in the hidden code (see test_program()). */
    const MARKER = '{{TEST}}';

    /** Ways to compare the output with the expected output. */
    const COMPARISONS = ['exact', 'spaces', 'unordered', 'numbers', 'regex', 'checker'];

    /** Default tolerance of the comparison numbers. */
    const TOLERANCE = 0.001;

    /** Smallest time limit per test, in seconds. */
    const MIN_TIMELIMIT = 0.1;

    /** Largest time limit per test, in seconds. */
    const MAX_TIMELIMIT = 30.0;

    /** @var jobe|null client, made when first needed */
    protected $jobe;

    /**
     * Grader with a Jobe client (the one of the settings by default).
     *
     * @param jobe|null $jobe
     */
    public function __construct(?jobe $jobe = null) {
        $this->jobe = $jobe;
    }

    /** At most this many input files per question (matches tiny_codelab). */
    const MAX_FILES = 5;

    /**
     * Whether an input file name is safe (matches tiny_codelab).
     *
     * @param string $name
     * @return bool
     */
    public static function valid_file_name(string $name): bool {
        return strlen($name) <= 40 && (bool) preg_match('/^[A-Za-z0-9_]+(\.[A-Za-z0-9_]+)?$/', $name);
    }

    /**
     * Input files from their JSON, validated.
     *
     * @param string|null $json
     * @return array list of ['name' => string, 'text' => string]; a binary file also has 'encoding' => 'base64', and its
     *     text is the base64 of its bytes
     */
    public static function decode_files(?string $json): array {
        $files = json_decode((string) $json, true);
        $out = [];
        $seen = [];
        foreach (is_array($files) ? $files : [] as $file) {
            if (!is_array($file) || count($out) >= self::MAX_FILES) {
                continue;
            }
            $name = trim((string) ($file['name'] ?? ''));
            $raw = ['name' => $name, 'text' => (string) ($file['text'] ?? ''), 'encoding' => (string) ($file['encoding'] ?? '')];
            if (!self::valid_file_name($name) || isset($seen[$name]) || !binary::valid($raw)) {
                continue;
            }
            $bytes = $raw['encoding'] === '' ? self::unix($raw['text']) : binary::bytes($raw);
            if (strlen($bytes) > jobe::MAX_SIZE) {
                continue;
            }
            $seen[$name] = true;
            $out[] = $raw['encoding'] === '' ? ['name' => $name, 'text' => $bytes]
                : ['name' => $name, 'text' => base64_encode($bytes), 'encoding' => 'base64'];
        }
        return $out;
    }

    /**
     * Tests from their JSON, with every field.
     *
     * @param string|null $json
     * @return array list of ['stdin' => string, 'expected' => string, 'code' => string, 'hidden' => bool,
     *     'weight' => float, 'setup' => string (SQL of the test's data), 'statecheck' => bool (SQL: only the output of the
     *     test code counts), 'outfile' => string (a file the program must write, or ''), 'outexpected' => string,
     *     'args' => string (command line arguments of the program, one per line)]; a test whose output could not be computed
     *     from the solution also has 'unknown' => true (see qtype_codelab::fill_expected); a test of a binary output file
     *     has 'outbinary' => true, and 'outexpected' is then its bytes in hexadecimal digits
     */
    public static function decode_tests(?string $json): array {
        $tests = json_decode((string) $json, true);
        $out = [];
        foreach (is_array($tests) ? $tests : [] as $tc) {
            if (!is_array($tc)) {
                continue;
            }
            $weight = isset($tc['weight']) && is_numeric($tc['weight']) ? max(0.0, (float) $tc['weight']) : 1.0;
            $out[] = [
                'stdin' => self::unix((string) ($tc['stdin'] ?? '')),
                'expected' => self::unix((string) ($tc['expected'] ?? '')),
                'code' => rtrim(self::unix((string) ($tc['code'] ?? '')), "\n"),
                'hidden' => !empty($tc['hidden']),
                'weight' => $weight,
                'setup' => rtrim(self::unix((string) ($tc['setup'] ?? '')), "\n"),
                'statecheck' => !empty($tc['statecheck']),
                'outfile' => trim((string) ($tc['outfile'] ?? '')),
                'outexpected' => self::unix((string) ($tc['outexpected'] ?? '')),
                'args' => rtrim(self::unix((string) ($tc['args'] ?? '')), "\n"),
            ] + (empty($tc['unknown']) ? [] : ['unknown' => true]) + (empty($tc['outbinary']) ? [] : ['outbinary' => true]);
        }
        return $out;
    }

    /** At most this many command line arguments per test (as the runner allows). */
    const MAX_ARGS = 16;

    /** At most this many characters per command line argument (as the runner allows). */
    const MAX_ARG_LENGTH = 256;

    /**
     * The command line arguments of a test: the lines of its text, without empty lines.
     *
     * @param array|string $test a decoded test, or the text of its arguments
     * @return string[]
     */
    public static function args_of($test): array {
        $text = is_array($test) ? (string) ($test['args'] ?? '') : (string) $test;
        return array_values(array_filter(explode("\n", self::unix($text)), fn($line) => $line !== ''));
    }

    /**
     * Whether the text of the arguments is acceptable: at most 16 lines of at most 256 characters, none with a NUL.
     *
     * @param string $text
     * @return bool
     */
    public static function valid_args(string $text): bool {
        $args = self::args_of($text);
        if (count($args) > self::MAX_ARGS) {
            return false;
        }
        foreach ($args as $arg) {
            if (strlen($arg) > self::MAX_ARG_LENGTH || str_contains($arg, "\0")) {
                return false;
            }
        }
        return true;
    }

    /**
     * The program that is run: hidden code before and after the student's code.
     *
     * @param string $prefix
     * @param string $code
     * @param string $suffix
     * @param string $lang SQL (mysql) gets the place of the data of a test after the hidden code (DATA_MARKER)
     * @return string
     */
    public static function program(string $prefix, string $code, string $suffix, string $lang = ''): string {
        // Text areas of forms send Windows line ends; programs and their input use \n.
        $parts = array_map(fn($p) => rtrim(self::unix($p), "\n"), [$prefix, $code, $suffix]);
        if ($lang === 'mysql') {
            array_splice($parts, 1, 0, [self::DATA_MARKER]);
        }
        return implode("\n", array_filter($parts, fn($p) => $p !== '')) . "\n";
    }

    /**
     * SQL: the program of one test with the data of the test where the program has DATA_MARKER (the line goes away
     * without data), and with CHECK_STATEMENT before the test code when only the state of the database counts.
     *
     * @param string $program
     * @param array $tc test with 'setup', 'statecheck' and 'code'
     * @return array [program, test code]
     */
    public static function sql_test_parts(string $program, array $tc): array {
        $data = rtrim(self::unix((string) ($tc['setup'] ?? '')), "\n");
        $marker = self::DATA_MARKER . "\n";
        if (strpos($program, $marker) !== false) {
            $program = str_replace($marker, $data === '' ? '' : $data . "\n", $program);
        }
        $code = (string) ($tc['code'] ?? '');
        if (!empty($tc['statecheck'])) {
            $code = self::CHECK_STATEMENT . "\n" . $code;
        }
        return [$program, $code];
    }

    /**
     * SQL: the output after CHECK_STATEMENT (the table of the marker included), so that only the test code counts.
     *
     * @param string $output
     * @return string
     */
    public static function after_check(string $output): string {
        $output = self::unix($output);
        $pos = strrpos($output, '#CODELAB-CHECK#');
        if ($pos === false) {
            return $output;
        }
        $rest = substr($output, $pos);
        $nl = strpos($rest, "\n");
        $rest = $nl === false ? '' : substr($rest, $nl + 1);
        // The lower border of the table of the marker.
        if (preg_match('/^\+[-+]+\+\n?/', $rest, $m)) {
            $rest = substr($rest, strlen($m[0]));
        }
        return $rest;
    }

    /**
     * SQL: the rows of the result tables of the mariadb client (lines "| a | b |" without the header of each table).
     *
     * @param string $output
     * @return string[]
     */
    public static function table_rows(string $output): array {
        $rows = [];
        // A table is: border, header, border, rows, border; the next table may follow at once.
        $state = 'none';
        $next = ['none' => 'header', 'header' => 'header', 'headed' => 'rows', 'rows' => 'none'];
        foreach (explode("\n", self::unix($output)) as $line) {
            $line = rtrim($line);
            if (preg_match('/^\+[-+]+\+$/', $line)) {
                $state = $next[$state];
                continue;
            }
            if ($line === '' || $line[0] !== '|') {
                $state = 'none';
                continue;
            }
            if ($state === 'header') {
                $state = 'headed';
            } else if ($state === 'rows') {
                $rows[] = preg_replace('/\s+/', ' ', $line);
            }
        }
        return $rows;
    }

    /**
     * SQL: rows that are missing from the output and rows that should not be there, each row counted as often as it
     * appears.
     *
     * @param string $expected
     * @param string $got
     * @return array ['missing' => string[], 'extra' => string[]]
     */
    public static function row_difference(string $expected, string $got): array {
        $missing = self::table_rows($expected);
        $extra = [];
        foreach (self::table_rows($got) as $row) {
            $i = array_search($row, $missing, true);
            if ($i === false) {
                $extra[] = $row;
            } else {
                array_splice($missing, $i, 1);
            }
        }
        return ['missing' => $missing, 'extra' => $extra];
    }

    /**
     * The program of one test: the test code (for example a call of the student's function) goes where the hidden code
     * has the marker {{TEST}}; without the marker a C or C++ program without main gets a main that runs the test code,
     * and in other languages the test code is added at the end. Without test code the marker is left out.
     *
     * @param string $lang
     * @param string $program the whole program (see program())
     * @param string $code test code, may be empty
     * @return string
     */
    public static function test_program(string $lang, string $program, string $code): string {
        $code = rtrim(self::unix($code), "\n");
        // HTML/CSS/JS: the page and the assertion of the test (a page may have main( in its script).
        if ($lang === 'web') {
            return unittest::wrap('web', $program, $code);
        }
        // JavaScript and TypeScript (a program may have its own main()): the test follows the program, or takes the
        // marker's place.
        $js = unittest::is_js_test($lang, $code);
        if ($js && strpos($program, self::MARKER) === false) {
            return unittest::wrap($lang, $program, $code);
        }
        if ($js) {
            $code = unittest::js($lang, $code);
        }
        // Java and C#: a class with main is added around the test; at a marker only the class of the helpers.
        if (unittest::is_class_test($lang, $code)) {
            if (strpos($program, self::MARKER) === false) {
                return unittest::wrap($lang, $program, $code);
            }
            $helpers = unittest::assert_class($lang) . "\n";
            if ($lang === 'java') {
                $code = preg_replace(unittest::JAVA_PATTERN, 'CodelabAssert.$0', $code);
                return self::at_marker($program, $code) . $helpers;
            }
            return "using static CodelabAssert;\n" . self::at_marker($program, $code) . $helpers;
        }
        if (strpos($program, self::MARKER) !== false) {
            return self::at_marker($program, $code);
        }
        if ($code === '') {
            return $program;
        }
        if (unittest::is_unit_test($lang, $code) && !preg_match('/\bmain\s*\(/', $program)) {
            return unittest::wrap($lang, $program, $code);
        }
        if (in_array($lang, ['c', 'cpp'], true) && !preg_match('/\bmain\s*\(/', $program)) {
            $main = $lang === 'c' ? 'int main(void)' : 'int main()';
            $body = '    ' . str_replace("\n", "\n    ", $code);
            return $program . "\n" . $main . "\n{\n" . $body . "\n    return 0;\n}\n";
        }
        return $program . $code . "\n";
    }

    /**
     * The program with the test code in the place of the marker, indented as the marker's line.
     *
     * @param string $program a program with the marker
     * @param string $code
     * @return string
     */
    protected static function at_marker(string $program, string $code): string {
        return preg_replace_callback('/^([ \t]*)(.*?)' . preg_quote(self::MARKER, '/') . '/m', function ($m) use ($code) {
            $lines = explode("\n", $code);
            return $m[1] . $m[2] . implode("\n" . $m[1], $lines);
        }, $program, 1);
    }

    /**
     * Text with \n line ends.
     *
     * @param string $text
     * @return string
     */
    public static function unix(string $text): string {
        return str_replace(["\r\n", "\r"], "\n", $text);
    }

    /**
     * Output prepared for the comparison.
     *
     * @param string $text
     * @param bool $ignorespaces spaces at the end of lines and empty lines at the end do not count
     * @return string
     */
    public static function normalise(string $text, bool $ignorespaces): string {
        $text = self::unix($text);
        if (!$ignorespaces) {
            return $text;
        }
        $lines = array_map('rtrim', explode("\n", $text));
        return rtrim(implode("\n", $lines), "\n");
    }

    /**
     * Whether the output matches the expected output.
     *
     * @param string $expected expected output, or a regular expression for the comparison regex
     * @param string $got
     * @param string $comparison one of COMPARISONS
     * @param float $tolerance for the comparison numbers: largest absolute or relative difference of two numbers
     * @return bool
     */
    public static function matches(
        string $expected,
        string $got,
        string $comparison = 'spaces',
        float $tolerance = self::TOLERANCE
    ): bool {
        switch ($comparison) {
            case 'exact':
                return self::unix($expected) === self::unix($got);
            case 'numbers':
                return self::numbers_match($expected, $got, $tolerance);
            case 'regex':
                return self::regex_matches($expected, $got) === true;
            case 'unordered':
                return self::lines_sorted($expected) === self::lines_sorted($got);
            default:
                return self::normalise($expected, true) === self::normalise($got, true);
        }
    }

    /**
     * The first line where the output differs from the expected output, as the comparison sees lines: exact (only line
     * ends of Windows do not count) or spaces (spaces at the end of lines and empty lines at the end do not count). The
     * comparisons numbers, regex, unordered and checker do not compare line by line, so they give null.
     *
     * @param string $expected
     * @param string $got
     * @param string $comparison one of COMPARISONS
     * @return int|null line from 0, null when no line differs or the comparison has no lines
     */
    public static function first_difference(string $expected, string $got, string $comparison): ?int {
        if (in_array($comparison, ['numbers', 'regex', 'unordered', 'checker'], true)) {
            return null;
        }
        $ignorespaces = $comparison !== 'exact';
        $a = explode("\n", self::normalise($expected, $ignorespaces));
        $b = explode("\n", self::normalise($got, $ignorespaces));
        for ($i = 0; $i < max(count($a), count($b)); $i++) {
            if (($a[$i] ?? null) !== ($b[$i] ?? null)) {
                return $i;
            }
        }
        return null;
    }

    /**
     * Lines of an output for the display of a test: spaces and tabs at the end of a line become visible (as a middle dot
     * and an arrow), each new line as a return arrow at the end of its line (so the new line at the end is not an empty
     * line), and the line $differs is marked.
     *
     * @param string $text
     * @param int|null $differs line from 0 to mark (see first_difference())
     * @return array list of ['text' => string, 'differs' => bool]
     */
    public static function display_lines(string $text, ?int $differs = null): array {
        $lines = explode("\n", self::unix($text));
        // Lines before this one end with a new line, shown as a return arrow.
        $newlines = count($lines) - 1;
        if (count($lines) > 1 && end($lines) === '' && $differs !== count($lines) - 1) {
            array_pop($lines);
        }
        if ($differs !== null && $differs >= count($lines)) {
            // The other output is longer: the missing line is shown empty and marked.
            $lines = array_merge($lines, array_fill(0, $differs + 1 - count($lines), ''));
        }
        $out = [];
        foreach ($lines as $i => $line) {
            $visible = preg_replace_callback(
                '/[ \t]+$/',
                fn($m) => strtr($m[0], [' ' => "\u{00B7}", "\t" => "\u{2192}"]),
                $line
            );
            $out[] = ['text' => $visible . ($i < $newlines ? "\u{21B5}" : ''), 'differs' => $i === $differs];
        }
        return $out;
    }

    /**
     * The lines of an output without trailing spaces and empty lines at the end, sorted: for results whose rows may come
     * in any order (SQL without ORDER BY).
     *
     * @param string $text
     * @return string[]
     */
    public static function lines_sorted(string $text): array {
        $lines = explode("\n", self::normalise($text, true));
        sort($lines, SORT_STRING);
        return $lines;
    }

    /**
     * Compare word by word: numbers may differ by the tolerance (absolute, or relative to the larger one), other words
     * must be the same. Spaces and line ends between the words do not count.
     *
     * @param string $expected
     * @param string $got
     * @param float $tolerance
     * @return bool
     */
    public static function numbers_match(string $expected, string $got, float $tolerance): bool {
        $split = fn(string $text) => preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        $a = $split($expected);
        $b = $split($got);
        if (count($a) !== count($b)) {
            return false;
        }
        foreach ($a as $i => $word) {
            if ($word === $b[$i]) {
                continue;
            }
            if (!self::is_number($word) || !self::is_number($b[$i])) {
                return false;
            }
            $x = (float) $word;
            $y = (float) $b[$i];
            $diff = abs($x - $y);
            if ($diff > $tolerance && $diff > $tolerance * max(abs($x), abs($y))) {
                return false;
            }
        }
        return true;
    }

    /**
     * Whether a word is a number as programs print them: 12, -3, 2.50, .5, 1e-3 (not 0x1A or 1,5).
     *
     * @param string $word
     * @return bool
     */
    public static function is_number(string $word): bool {
        return (bool) preg_match('/^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?$/', $word);
    }

    /**
     * The expected output as a regular expression (PCRE) that must match the whole output. Spaces at the end of lines and
     * empty lines at the end of the output do not count.
     *
     * @param string $pattern
     * @param string $got
     * @return bool|null whether it matches, null when the pattern is not valid
     */
    public static function regex_matches(string $pattern, string $got): ?bool {
        $regex = self::regex(rtrim(self::unix($pattern), "\n"));
        $result = @preg_match($regex, self::normalise($got, true));
        if ($result === false) {
            // Output that is not UTF-8 is compared byte by byte.
            $result = @preg_match(substr($regex, 0, -1), self::normalise($got, true));
        }
        return $result === false ? null : $result === 1;
    }

    /**
     * Whether a pattern of a test is a valid regular expression.
     *
     * @param string $pattern
     * @return bool
     */
    public static function regex_valid(string $pattern): bool {
        return @preg_match(self::regex(rtrim(self::unix($pattern), "\n")), '') !== false;
    }

    /**
     * The full PCRE for a pattern: anchored at both ends of the output, UTF-8.
     *
     * @param string $pattern
     * @return string
     */
    protected static function regex(string $pattern): string {
        // The delimiter is a control character, so a teacher's / or ~ needs no escaping.
        return "\x01\A(?:" . $pattern . ")\z\x01u";
    }

    /**
     * Whether the output files of programs of a language can be checked: only the CodeLab runner returns the files a
     * program wrote (Jobe does not), and SQL and HTML pages write none.
     *
     * @param string $lang
     * @return bool
     */
    public static function checks_files(string $lang): bool {
        return !in_array($lang, ['mysql', 'web'], true) && \tiny_codelab\local\backend::on_runner($lang);
    }

    /**
     * Whether a C# program of this site can have a database (CodeLab runner 0.49.0).
     *
     * @return bool
     */
    public static function has_database(): bool {
        return in_array('csharp', \tiny_codelab\local\languages::databases(), true);
    }

    /**
     * The tests of a C# question with the whole SQL of their database in 'setup': the tables and data of the question,
     * then the data of the test. Tests of other languages do not change.
     *
     * @param string $lang
     * @param array $tests decoded tests
     * @param string $dbsetup SQL of the question
     * @return array
     */
    public static function with_database(string $lang, array $tests, string $dbsetup): array {
        $dbsetup = rtrim(self::unix($dbsetup));
        if ($lang !== 'csharp' || $dbsetup === '') {
            return $tests;
        }
        return array_map(fn($tc) => array_merge($tc, ['setup' => rtrim($dbsetup . "\n" . ($tc['setup'] ?? ''))]), $tests);
    }

    /**
     * Whether a test of a C# question has a database (see with_database()).
     *
     * @param string $lang
     * @param array $tests
     * @return bool
     */
    public static function needs_database(string $lang, array $tests): bool {
        return $lang === 'csharp' && (bool) array_filter($tests, fn($tc) => trim($tc['setup'] ?? '') !== '');
    }

    /**
     * Whether HTTP servers of programs of a language can be tested: the helper that sends the requests is part of the
     * CodeLab runner.
     *
     * @param string $lang javascript or typescript
     * @return bool
     */
    public static function tests_servers(string $lang): bool {
        return \tiny_codelab\local\backend::on_runner($lang);
    }

    /**
     * The text of a file after a run: as the program wrote it, or the input file of this name that it left as it was.
     *
     * @param array $run result of a run, with 'files' (the files created or changed) when there are any
     * @param array $files input files of the question
     * @param string $name
     * @return string|null null when there is no such file
     */
    public static function file_after(array $run, array $files, string $name): ?string {
        $file = self::entry_after($run, $files, $name);
        if (!$file) {
            return null;
        }
        if (isset($file['encoding']) || (($file['type'] ?? '') === binary::TYPE && $file['text'] === '')) {
            // Bytes compared as a text: what is no UTF-8 becomes a question mark.
            return mb_scrub(isset($file['encoding']) ? binary::bytes($file) : (string) base64_decode($file['data'] ?? ''), 'UTF-8');
        }
        return (string) $file['text'];
    }

    /**
     * A file after a run as the server sent it, or the input file of this name.
     *
     * @param array $run
     * @param array $files
     * @param string $name
     * @return array|null null when there is no such file
     */
    protected static function entry_after(array $run, array $files, string $name): ?array {
        foreach (array_merge($run['files'] ?? [], $files) as $file) {
            if ($file['name'] === $name) {
                return $file;
            }
        }
        return null;
    }

    /**
     * The output file of a test compared byte by byte.
     *
     * @param array $tc decoded test
     * @param array $run
     * @param array $files
     * @return array|null null when the file of the test is compared as text; otherwise 'file' (its bytes in hexadecimal
     *     digits, null when there is no file or only a part of it came), 'filebinary' => true, 'filesame', and 'filelarge'
     */
    protected static function binary_result(array $tc, array $run, array $files): ?array {
        $file = self::entry_after($run, $files, $tc['outfile']);
        // Without an expected content the file is to become it (qtype_codelab::fill_expected): the program says what it is.
        $isbinary = $file && $file['text'] === '' && ($file['type'] ?? '') === binary::TYPE && ($tc['outexpected'] ?? '') === '';
        if (empty($tc['outbinary']) && !$isbinary) {
            return null;
        }
        $bytes = $file ? binary::bytes_after($file) : null;
        return [
            'file' => $bytes === null ? null : binary::to_hex($bytes),
            'filebinary' => true,
            'filesame' => $bytes !== null && $bytes === binary::from_hex($tc['outexpected'] ?? ''),
            'filelarge' => $file && $bytes === null,
        ];
    }

    /** Lines shown of two binary files, from a few lines before the first difference. */
    const BYTE_LINES = 12;

    /** Bytes in a line of that display: the two files stand side by side. */
    const BYTE_ROW = 8;

    /**
     * Two binary files for the display of a test: the lines around the first different byte.
     *
     * @param string $expected bytes in hexadecimal digits
     * @param string $got bytes in hexadecimal digits
     * @return array ['at' => first different byte or null, 'sizes' => ['got' => int, 'expected' => int],
     *     'expected' => lines, 'got' => lines], lines as from display_lines()
     */
    public static function byte_lines(string $expected, string $got): array {
        $both = ['expected' => (string) binary::from_hex($expected), 'got' => (string) binary::from_hex($got)];
        $shorter = min(array_map('strlen', $both));
        $at = null;
        if ($both['expected'] !== $both['got']) {
            // The first byte that is not zero in the bitwise difference; without one, the longer file goes on there.
            $at = strspn(substr($both['expected'], 0, $shorter) ^ substr($both['got'], 0, $shorter), "\0");
        }
        $row = $at === null ? null : intdiv($at, self::BYTE_ROW);
        $from = max(0, ($row ?? 0) - 3);
        $view = ['at' => $at, 'sizes' => array_map('strlen', $both)];
        foreach ($both as $key => $bytes) {
            $lines = array_slice(binary::lines($bytes, self::BYTE_ROW), $from, self::BYTE_LINES, true);
            if ($row !== null) {
                $lines += [$row => ''];
            }
            $view[$key] = array_map(
                fn($i) => ['text' => $lines[$i], 'differs' => $i === $row],
                array_keys($lines)
            );
        }
        return $view;
    }

    /**
     * Why there is no output file to compare.
     *
     * @param array $tc
     * @param array $result of run_tests()
     * @return string
     */
    public static function no_file(array $tc, array $result): string {
        return empty($result['filelarge']) ? get_string('outfilemissing', 'qtype_codelab', $tc['outfile'])
            : get_string('filetoolarge', 'tiny_codelab', $tc['outfile']);
    }

    /**
     * The first different byte of two binary files, in words.
     *
     * @param array $view of byte_lines()
     * @return string empty when the files are the same
     */
    public static function byte_note(array $view): string {
        return $view['at'] === null ? '' : get_string('bytediffers', 'qtype_codelab', ['at' => $view['at']] + $view['sizes']);
    }

    /**
     * What a program wrote into a binary file, as a text for the teacher.
     *
     * @param string $expected bytes in hexadecimal digits
     * @param string $got bytes in hexadecimal digits
     * @return string
     */
    public static function bytes_text(string $expected, string $got): string {
        $view = self::byte_lines($expected, $got);
        return rtrim(self::byte_note($view) . "\n" . implode("\n", array_column($view['got'], 'text')));
    }

    /**
     * Run the program on every test.
     *
     * @param string $lang
     * @param string $program the whole program (see program())
     * @param array $tests decoded tests
     * @param string $comparison one of COMPARISONS (the script of the comparison checker runs after it, see checker::apply())
     * @param float $tolerance for the comparison numbers
     * @param array $files input files placed in the working folder before each run
     * @param string $compiler C/C++ compiler profile
     * @param string $std C/C++ language standard
     * @return array list of ['status', 'passed', 'got', 'cmpinfo', 'stderr', 'time'] in the order of the tests; time is the
     *     seconds of the run when the server reports it (the CodeLab runner 0.9.0), otherwise null. A test with an output
     *     file also has 'file' (its text, or null) and 'filepassed'; a file compared byte by byte see binary_result().
     */
    public function run_tests(
        string $lang,
        string $program,
        array $tests,
        string $comparison = 'spaces',
        float $tolerance = self::TOLERANCE,
        array $files = [],
        string $compiler = '',
        string $std = ''
    ): array {
        $results = [];
        // Without the runner a test of an output file, of an HTTP server or with a database cannot be checked: the teacher
        // grades the answer.
        $needsfiles = array_filter($tests, fn($tc) => ($tc['outfile'] ?? '') !== '');
        $nodatabase = self::needs_database($lang, $tests) && !self::has_database();
        $needsserver = array_filter($tests, fn($tc) => unittest::is_http_test($lang, $tc['code'] ?? ''));
        $nofiles = $needsfiles && !self::checks_files($lang);
        if ($nodatabase || $nofiles || ($needsserver && !self::tests_servers($lang))) {
            return array_map(fn() => ['status' => 'notconfigured', 'passed' => false, 'got' => '', 'cmpinfo' => '',
                'stderr' => '', 'time' => null, 'memory' => null], $tests);
        }
        $this->jobe = $this->jobe ?? new jobe();
        // With test code every test is another program, so a compilation error may belong to one test only.
        $sameprogram = !array_filter($tests, fn($tc) => ($tc['code'] ?? '') !== '');
        foreach ($tests as $tc) {
            [$tprogram, $tcode] = $lang === 'mysql' ? self::sql_test_parts($program, $tc) : [$program, $tc['code'] ?? ''];
            $run = $this->jobe->run(
                $lang,
                self::test_program($lang, $tprogram, $tcode),
                $tc['stdin'],
                $files,
                $compiler,
                $std,
                $lang === 'csharp' ? (string) ($tc['setup'] ?? '') : '',
                args: self::args_of($tc)
            );
            $isunit = unittest::is_unit_test($lang, $tc['code'] ?? '') && trim($tc['expected']) === '';
            // SQL that checks the state of the database: only the output of the test code counts.
            $got = $lang === 'mysql' && !empty($tc['statecheck']) ? self::after_check($run['stdout']) : $run['stdout'];
            $results[] = [
                'status' => $run['status'],
                'passed' => $run['status'] === 'ok'
                    && ($isunit || self::matches($tc['expected'], $got, $comparison, $tolerance)),
                'got' => $got,
                'cmpinfo' => $run['cmpinfo'],
                'stderr' => $run['stderr'],
                'time' => isset($run['time']) ? (float) $run['time'] : null,
                'memory' => isset($run['memory']) && is_int($run['memory']) && $run['memory'] > 0 ? $run['memory'] : null,
            ];
            if (($tc['outfile'] ?? '') !== '') {
                $last = count($results) - 1;
                $bytes = self::binary_result($tc, $run, $files);
                $text = $bytes ? $bytes['file'] : self::file_after($run, $files, $tc['outfile']);
                $filepassed = $run['status'] === 'ok' && $text !== null
                    && ($bytes ? $bytes['filesame'] : self::matches($tc['outexpected'] ?? '', $text, $comparison, $tolerance));
                $results[$last] += $bytes ? array_diff_key($bytes, ['filesame' => 0]) : [];
                $results[$last]['file'] = $text;
                $results[$last]['filepassed'] = $filepassed;
                $results[$last]['passed'] = $results[$last]['passed'] && $filepassed;
            }
            // The same program does not compile on the next tests either, and a sandbox failure would repeat.
            if (($run['status'] === 'compile' && $sameprogram) || in_array($run['status'], self::SANDBOX_FAILURES, true)) {
                while (count($results) < count($tests)) {
                    $results[] = ['status' => $run['status'], 'passed' => false, 'got' => '', 'cmpinfo' => $run['cmpinfo'],
                        'stderr' => $run['stderr'], 'time' => null, 'memory' => null];
                }
                break;
            }
        }
        return $results;
    }

    /**
     * The time limit per test applied to results: a test that ran longer than the limit fails and is marked slow. A
     * result without a time (Jobe, a runner before 0.9.0, results kept from before) is not changed, so the limit has no
     * effect there.
     *
     * @param array $results of run_tests()
     * @param float $limit seconds, 0 for no limit
     * @return array the results, each with 'slow' (bool)
     */
    public static function apply_time_limit(array $results, float $limit): array {
        foreach ($results as &$r) {
            $time = $r['time'] ?? null;
            $r['slow'] = $limit > 0 && $time !== null && ($r['status'] ?? '') === 'ok' && $time > $limit;
            if ($r['slow']) {
                $r['passed'] = false;
                if (isset($r['fraction'])) {
                    $r['fraction'] = 0.0;
                }
            }
        }
        return $results;
    }

    /**
     * Whether Jobe failed to check the program (then the answer is not graded automatically).
     *
     * @param array $results
     * @return bool
     */
    public static function sandbox_failed(array $results): bool {
        foreach ($results as $r) {
            if (in_array($r['status'], self::SANDBOX_FAILURES, true)) {
                return true;
            }
        }
        return false;
    }

    /**
     * The part of a test that is right: what the checker script said, otherwise everything or nothing.
     *
     * @param array $result
     * @return float between 0 and 1
     */
    public static function share(array $result): float {
        return !empty($result['passed']) ? 1.0 : (float) ($result['fraction'] ?? 0.0);
    }

    /**
     * Share of the weight of the passed tests; a test that a checker script finds partly right gives a part of its weight.
     *
     * @param array $tests decoded tests
     * @param array $results
     * @return float between 0 and 1
     */
    public static function fraction(array $tests, array $results): float {
        $total = 0.0;
        $passed = 0.0;
        foreach ($tests as $i => $tc) {
            $total += $tc['weight'];
            $passed += $tc['weight'] * self::share($results[$i] ?? []);
        }
        if ($total <= 0) {
            // All weights 0: every test counts the same.
            $count = count($tests);
            return $count ? array_sum(array_map([self::class, 'share'], $results)) / $count : 0.0;
        }
        return $passed / $total;
    }
}

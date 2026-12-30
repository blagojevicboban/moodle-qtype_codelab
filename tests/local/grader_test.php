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

use tiny_codelab\local\jobe;

/**
 * Unit tests for the grader of CodeLab questions, with a fake Jobe server.
 *
 * @package    qtype_codelab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_codelab\local\grader
 */
final class grader_test extends \advanced_testcase {
    /**
     * A Jobe client that answers from a function instead of a server.
     *
     * @param callable $answer function(string $lang, string $code, string $stdin): array
     * @return jobe
     */
    public static function fake_jobe(callable $answer): jobe {
        return new class ($answer) extends jobe {
            /** @var callable */
            private $answer;
            /** @var int number of runs */
            public $runs = 0;

            /**
             * Fake client.
             *
             * @param callable $answer
             */
            public function __construct(callable $answer) {
                parent::__construct('https://jobe.invalid', '', 5);
                $this->answer = $answer;
            }

            /**
             * Answer without a server.
             *
             * @param string $lang
             * @param string $code
             * @param string $stdin
             * @param array $files
             * @param string $compiler
             * @param string $std
             * @param string $setup
             * @param array|null $steps
             * @param array $args
             * @return array
             */
            public function run(
                string $lang,
                string $code,
                string $stdin = '',
                array $files = [],
                string $compiler = '',
                string $std = '',
                string $setup = '',
                ?array $steps = null,
                array $args = []
            ): array {
                $this->runs++;
                return array_merge(
                    ['status' => 'ok', 'outcome' => 15, 'cmpinfo' => '', 'stdout' => '', 'stderr' => ''],
                    ($this->answer)($lang, $code, $stdin, $files, $compiler, $std, $setup)
                );
            }
        };
    }

    public function test_decode_tests(): void {
        $tests = grader::decode_tests('[{"stdin":"1","expected":"2"},{"stdin":"x","expected":"y","hidden":1,"weight":"3"},5]');
        $this->assertCount(2, $tests);
        $this->assertSame(['stdin' => '1', 'expected' => '2', 'code' => '', 'hidden' => false, 'weight' => 1.0,
            'setup' => '', 'statecheck' => false, 'outfile' => '', 'outexpected' => '', 'args' => ''], $tests[0]);
        $this->assertTrue($tests[1]['hidden']);
        $this->assertSame(3.0, $tests[1]['weight']);
        $this->assertSame([], grader::decode_tests('not json'));
        $this->assertSame([], grader::decode_tests(null));
    }

    public function test_decode_files_and_pass_to_jobe(): void {
        $json = json_encode([
            ['name' => 'ulaz.txt', 'text' => "1 2\r\n"],
            ['name' => '../bad', 'text' => 'x'],
            ['name' => 'ulaz.txt', 'text' => 'dup'],
            ['name' => 'data.csv', 'text' => 'a,b'],
        ]);
        $files = grader::decode_files($json);
        $this->assertSame([
            ['name' => 'ulaz.txt', 'text' => "1 2\n"],
            ['name' => 'data.csv', 'text' => 'a,b'],
        ], $files);

        $seen = null;
        $jobe = self::fake_jobe(function ($lang, $code, $stdin, $gotfiles) use (&$seen) {
            $seen = $gotfiles;
            return ['stdout' => "3\n"];
        });
        $tests = grader::decode_tests('[{"stdin":"","expected":"3"}]');
        $results = (new grader($jobe))->run_tests('c', 'int main(){}', $tests, 'spaces', grader::TOLERANCE, $files);
        $this->assertTrue($results[0]['passed']);
        $this->assertSame($files, $seen);
    }

    public function test_program(): void {
        $this->assertSame("int main() {\n  f();\n}\n", grader::program("int main() {\n", "  f();\n\n", "}\n"));
        $this->assertSame("print(1)\n", grader::program('', 'print(1)', ''));
    }

    public function test_windows_line_ends(): void {
        // Text areas of forms send \r\n.
        $this->assertSame("a\nb\n", grader::program('', "a\r\nb\r\n", ''));
        $tests = grader::decode_tests(json_encode([['stdin' => "1\r\n2", 'expected' => "3\r\n"]]));
        $this->assertSame("1\n2", $tests[0]['stdin']);
        $this->assertSame("3\n", $tests[0]['expected']);
    }

    public function test_matches_spaces_and_exact(): void {
        $this->assertTrue(grader::matches("5\n5.15", "5  \n5.15\n\n", 'spaces'));
        $this->assertTrue(grader::matches("5\n5.15", "5  \n5.15\n\n"));
        $this->assertFalse(grader::matches("5\n5.15", "5  \n5.15\n\n", 'exact'));
        $this->assertTrue(grader::matches("a\r\nb", "a\nb", 'exact'));
        $this->assertFalse(grader::matches('5', '6', 'spaces'));
        // Spaces inside a line always count.
        $this->assertFalse(grader::matches('1 2', '1  2', 'spaces'));
    }

    public function test_matches_numbers(): void {
        // Absolute tolerance.
        $this->assertTrue(grader::matches("Average: 2.333", "Average: 2.3333333\n", 'numbers', 0.001));
        $this->assertFalse(grader::matches('Average: 2.333', 'Average: 2.336', 'numbers', 0.001));
        // Relative tolerance for large numbers.
        $this->assertTrue(grader::matches('1000000', '1000400', 'numbers', 0.001));
        $this->assertFalse(grader::matches('1000000', '1002000', 'numbers', 0.001));
        // Spaces and line ends between the words do not count; other words must be the same.
        $this->assertTrue(grader::matches("1 2\n3", "1\n2  3\n", 'numbers', 0));
        $this->assertFalse(grader::matches('Sum: 5', 'Zbir: 5', 'numbers', 0.001));
        $this->assertFalse(grader::matches('1 2', '1 2 3', 'numbers', 0.001));
        $this->assertTrue(grader::matches('-0.5 1e3 .25', '-0.5000 1000 0.25', 'numbers', 0));
        $this->assertFalse(grader::matches('1,5', '1,50', 'numbers', 0.1));
        $this->assertTrue(grader::is_number('+12.'));
        $this->assertFalse(grader::is_number('0x1A'));
        $this->assertFalse(grader::is_number('NaN'));
    }

    public function test_matches_unordered(): void {
        $table = "+-----+\n| ime |\n+-----+\n| Ivo |\n| Ana |\n+-----+\n";
        $other = "+-----+\n| ime |\n+-----+\n| Ana |\n| Ivo |\n+-----+\n\n";
        $this->assertTrue(grader::matches($table, $other, 'unordered'));
        $this->assertFalse(grader::matches($table, $other, 'spaces'));
        // The same lines are still needed, as many times.
        $this->assertFalse(grader::matches($table, str_replace('| Ana |', '| Eva |', $other), 'unordered'));
        $this->assertFalse(grader::matches("a\na\nb", "a\nb\nb", 'unordered'));
    }

    public function test_matches_regex(): void {
        $this->assertTrue(grader::matches('Sum: [0-9]+', "Sum: 42  \n\n", 'regex'));
        // The pattern must match the whole output.
        $this->assertFalse(grader::matches('Sum: [0-9]+', "The sum: 42\n", 'regex'));
        $this->assertFalse(grader::matches('[0-9]+', "42\n43", 'regex'));
        $this->assertTrue(grader::matches("[0-9]+\n[0-9]+\n", "42\n43\n", 'regex'));
        // Slashes and tildes need no escaping; UTF-8 letters are one character.
        $this->assertTrue(grader::matches('a/b~č.', 'a/b~čx', 'regex'));
        $this->assertTrue(grader::matches('(?i)yes|da', 'DA', 'regex'));
        // An invalid pattern never matches.
        $this->assertFalse(grader::matches('[0-9', '5', 'regex'));
        $this->assertNull(grader::regex_matches('(', ''));
        $this->assertTrue(grader::regex_valid('^\d+$'));
        $this->assertFalse(grader::regex_valid('(abc'));
    }

    public function test_run_tests_and_fraction(): void {
        // The "program" doubles its input; the second test expects a wrong value.
        $jobe = self::fake_jobe(fn($lang, $code, $stdin) => ['stdout' => (string) ((int) $stdin * 2) . "\n"]);
        $tests = grader::decode_tests(json_encode([
            ['stdin' => '2', 'expected' => '4'],
            ['stdin' => '3', 'expected' => '7', 'weight' => 3],
        ]));
        $results = (new grader($jobe))->run_tests('python', 'x', $tests);
        $this->assertTrue($results[0]['passed']);
        $this->assertFalse($results[1]['passed']);
        $this->assertSame("6\n", $results[1]['got']);
        $this->assertEqualsWithDelta(0.25, grader::fraction($tests, $results), 1e-9);
        $this->assertFalse(grader::sandbox_failed($results));
    }

    public function test_times_and_the_time_limit(): void {
        // The runner reports times (0.9.0): the second test is right but slow. Jobe reports none.
        $jobe = self::fake_jobe(fn($lang, $code, $stdin) => ['stdout' => (string) ((int) $stdin * 2) . "\n",
            'time' => $stdin === '3' ? 1.5 : 0.25]);
        $tests = grader::decode_tests(json_encode([['stdin' => '2', 'expected' => '4'], ['stdin' => '3', 'expected' => '6']]));
        $results = (new grader($jobe))->run_tests('python', 'x', $tests);
        $this->assertSame([0.25, 1.5], array_column($results, 'time'));
        $this->assertSame([true, true], array_column($results, 'passed'));

        $limited = grader::apply_time_limit($results, 1.0);
        $this->assertSame([true, false], array_column($limited, 'passed'));
        $this->assertSame([false, true], array_column($limited, 'slow'));
        $this->assertEqualsWithDelta(0.5, grader::fraction($tests, $limited), 1e-9);
        // No limit: nothing changes.
        $this->assertSame([true, true], array_column(grader::apply_time_limit($results, 0.0), 'passed'));

        // Without a time (Jobe, results kept from before) the limit has no effect; a run that failed is not slow.
        $nojobe = self::fake_jobe(fn($lang, $code, $stdin) => ['stdout' => (string) ((int) $stdin * 2) . "\n"]);
        $plain = (new grader($nojobe))->run_tests('python', 'x', $tests);
        $this->assertSame([null, null], array_column($plain, 'time'));
        $this->assertSame([true, true], array_column(grader::apply_time_limit($plain, 0.1), 'passed'));
        $old = [['status' => 'ok', 'passed' => true, 'got' => '4', 'cmpinfo' => '', 'stderr' => '']];
        $this->assertTrue(grader::apply_time_limit($old, 0.1)[0]['passed']);
        $crashed = [['status' => 'runtime', 'passed' => false, 'got' => '', 'cmpinfo' => '', 'stderr' => 'x', 'time' => 5.0]];
        $this->assertFalse(grader::apply_time_limit($crashed, 1.0)[0]['slow']);
    }

    public function test_compile_error_stops_after_first_test(): void {
        $jobe = self::fake_jobe(fn() => ['status' => 'compile', 'cmpinfo' => 'error: x undeclared']);
        $tests = grader::decode_tests('[{"stdin":"1","expected":"1"},{"stdin":"2","expected":"2"}]');
        $results = (new grader($jobe))->run_tests('c', 'int main(void) { return x; }', $tests);
        $this->assertSame(1, $jobe->runs);
        $this->assertCount(2, $results);
        $this->assertSame('compile', $results[1]['status']);
        $this->assertSame(0.0, grader::fraction($tests, $results));
    }

    public function test_sandbox_failure(): void {
        $jobe = self::fake_jobe(fn() => ['status' => 'busy']);
        $tests = grader::decode_tests('[{"stdin":"1","expected":"1"}]');
        $this->assertTrue(grader::sandbox_failed((new grader($jobe))->run_tests('c', 'x', $tests)));
    }

    public function test_test_program(): void {
        $c = "int zbir(int a, int b)\n{\n    return a + b;\n}\n";
        // C without main: a main around the test code.
        $this->assertSame(
            $c . "\nint main(void)\n{\n    printf(\"%d\\n\", zbir(2, 3));\n    return 0;\n}\n",
            grader::test_program('c', $c, 'printf("%d\n", zbir(2, 3));' . "\n")
        );
        $this->assertStringContainsString(
            "int main()\n{\n    int x = 1;\n    cout << x;\n",
            grader::test_program('cpp', $c, "int x = 1;\ncout << x;")
        );
        // The marker of the teacher's main takes the code, with its indentation.
        $main = $c . "int main(void)\n{\n    {{TEST}}\n    return 0;\n}\n";
        $this->assertSame(
            $c . "int main(void)\n{\n    int s = zbir(1, 2);\n    printf(\"%d\", s);\n    return 0;\n}\n",
            grader::test_program('c', $main, "int s = zbir(1, 2);\nprintf(\"%d\", s);")
        );
        // Without test code the marker is left out; a program with main is not changed.
        $this->assertSame($c . "int main(void)\n{\n    \n    return 0;\n}\n", grader::test_program('c', $main, ''));
        $this->assertSame($c, grader::test_program('c', $c, ''));
        // Other languages: at the end.
        $this->assertSame(
            "def zbir(a, b):\n    return a + b\nprint(zbir(2, 3))\n",
            grader::test_program('python', "def zbir(a, b):\n    return a + b\n", 'print(zbir(2, 3))')
        );
    }

    public function test_run_tests_with_test_code(): void {
        // The fake Jobe "runs" the last line: the call of each test.
        $jobe = self::fake_jobe(function ($lang, $code) {
            $lines = explode("\n", rtrim($code, "\n"));
            return ['stdout' => end($lines) === 'print(zbir(2, 3))' ? "5\n" : "?\n"];
        });
        $tests = grader::decode_tests(json_encode([
            ['code' => 'print(zbir(2, 3))', 'expected' => '5'],
            ['code' => 'print(zbir(1, 1))', 'expected' => '2'],
        ]));
        $results = (new grader($jobe))->run_tests('python', "def zbir(a, b):\n    return a + b\n", $tests);
        $this->assertSame([true, false], array_column($results, 'passed'));
        $this->assertSame(2, $jobe->runs);

        // A compilation error of one test does not stop the others.
        $jobe = self::fake_jobe(fn($lang, $code) => strpos($code, 'bad') !== false
            ? ['status' => 'compile', 'cmpinfo' => 'error'] : ['stdout' => "5\n"]);
        $tests = grader::decode_tests(json_encode([
            ['code' => 'bad();', 'expected' => '5'],
            ['code' => 'printf("5");', 'expected' => '5'],
        ]));
        $results = (new grader($jobe))->run_tests('c', "int f(void) { return 5; }\n", $tests);
        $this->assertSame(['compile', 'ok'], array_column($results, 'status'));
        $this->assertSame(2, $jobe->runs);
    }

    /**
     * SQL: the data of each test goes between the hidden code and the answer, a state check compares only the output
     * after the marker, and the row difference finds missing and extra rows.
     */
    public function test_sql_data_state_check_and_rows(): void {
        $program = grader::program("CREATE TABLE t (id INT);", "SELECT COUNT(*) FROM t;", '', 'mysql');
        $this->assertSame("CREATE TABLE t (id INT);\n" . grader::DATA_MARKER . "\nSELECT COUNT(*) FROM t;\n", $program);
        [$withdata] = grader::sql_test_parts($program, ['setup' => 'INSERT INTO t VALUES (1), (2);', 'code' => '']);
        $this->assertSame("CREATE TABLE t (id INT);\nINSERT INTO t VALUES (1), (2);\nSELECT COUNT(*) FROM t;\n", $withdata);
        [$nodata] = grader::sql_test_parts($program, ['setup' => '', 'code' => '']);
        $this->assertSame("CREATE TABLE t (id INT);\nSELECT COUNT(*) FROM t;\n", $nodata);
        [, $code] = grader::sql_test_parts($program, ['statecheck' => true, 'code' => 'SELECT * FROM t;']);
        $this->assertSame(grader::CHECK_STATEMENT . "\nSELECT * FROM t;", $code);
        // Other languages do not get the marker.
        $this->assertSame("a\nb\n", grader::program('a', 'b', '', 'python'));

        // The fake server "runs" SQL: it prints the student's table, the marker table and the state.
        $student = "+----+\n| n  |\n+----+\n|  9 |\n+----+\n";
        $marker = "+-----------------+\n| codelab_check   |\n+-----------------+\n| #CODELAB-CHECK# |\n+-----------------+\n";
        $state = "+----+\n| id |\n+----+\n|  1 |\n|  2 |\n+----+\n";
        $jobe = self::fake_jobe(fn($lang, $code) => ['stdout' => $student .
            (strpos($code, '#CODELAB-CHECK#') !== false ? $marker . $state : '')]);
        $tests = grader::decode_tests(json_encode([
            ['code' => 'SELECT * FROM t;', 'statecheck' => true, 'setup' => 'INSERT INTO t VALUES (1);', 'expected' => $state],
            ['code' => '', 'expected' => $state],
        ]));
        $this->assertSame('INSERT INTO t VALUES (1);', $tests[0]['setup']);
        $this->assertTrue($tests[0]['statecheck']);
        $this->assertFalse($tests[1]['statecheck']);
        $results = (new grader($jobe))->run_tests('mysql', $program, $tests);
        $this->assertSame([true, false], array_column($results, 'passed'));
        $this->assertSame($state, $results[0]['got']);

        $this->assertSame(['| 1 |', '| 2 |'], grader::table_rows($state));
        // Two tables one after the other: the header of the second is not a row.
        $this->assertSame(['| 9 |', '| 1 |', '| 2 |'], grader::table_rows($student . $state));
        $diff = grader::row_difference($state, "+----+\n| id |\n+----+\n|  2 |\n|  3 |\n+----+\n");
        $this->assertSame(['| 1 |'], $diff['missing']);
        $this->assertSame(['| 3 |'], $diff['extra']);
        $same = grader::row_difference($state, "+----+\n| id |\n+----+\n|  2 |\n|  1 |\n+----+\n");
        $this->assertSame(['missing' => [], 'extra' => []], $same);
    }

    public function test_zero_weights(): void {
        $tests = grader::decode_tests('[{"expected":"1","weight":0},{"expected":"2","weight":0}]');
        $this->assertSame(0.5, grader::fraction($tests, [['passed' => true], ['passed' => false]]));
    }

    /**
     * A test of an output file passes when the output and the file are both right; an unchanged input file counts.
     */
    public function test_output_file(): void {
        $this->resetAfterTest();
        set_config('backend', 'runner', 'tiny_codelab');
        $jobe = self::fake_jobe(fn($lang, $code, $stdin) => ['status' => 'ok', 'outcome' => 15, 'cmpinfo' => '',
            'stdout' => "done\n", 'stderr' => '', 'files' => [['name' => 'out.csv', 'text' => "A,5\n", 'size' => 4]]]);
        $tests = grader::decode_tests(json_encode([
            ['expected' => 'done', 'outfile' => 'out.csv', 'outexpected' => 'A,5'],
            ['expected' => 'done', 'outfile' => 'out.csv', 'outexpected' => 'A,4'],
            ['expected' => 'done', 'outfile' => 'none.csv', 'outexpected' => 'A,5'],
            ['expected' => 'other', 'outfile' => 'out.csv', 'outexpected' => 'A,5'],
            ['expected' => 'done', 'outfile' => 'in.csv', 'outexpected' => 'kept'],
            ['expected' => 'done'],
        ]));
        $files = [['name' => 'in.csv', 'text' => "kept\n"]];
        $results = (new grader($jobe))->run_tests('python', "x\n", $tests, 'spaces', grader::TOLERANCE, $files);
        $this->assertSame([true, false, false, false, true, true], array_column($results, 'passed'));
        $this->assertSame([true, false, false, true, true], array_column($results, 'filepassed'));
        $this->assertNull($results[2]['file']);
        $this->assertArrayNotHasKey('file', $results[5]);
    }

    /**
     * Jobe returns no files: a question with a test of an output file is left to the teacher, without a run.
     */
    public function test_output_file_needs_the_runner(): void {
        $this->resetAfterTest();
        set_config('backend', 'jobe', 'tiny_codelab');
        $jobe = self::fake_jobe(fn() => ['status' => 'ok', 'outcome' => 15, 'cmpinfo' => '', 'stdout' => '', 'stderr' => '']);
        $tests = grader::decode_tests(json_encode([['outfile' => 'out.csv', 'outexpected' => 'x'], ['expected' => '']]));
        $results = (new grader($jobe))->run_tests('python', "x\n", $tests);
        $this->assertSame(['notconfigured', 'notconfigured'], array_column($results, 'status'));
        $this->assertTrue(grader::sandbox_failed($results));
        $this->assertSame(0, $jobe->runs);
    }

    /**
     * The requests to an HTTP server are sent by the CodeLab runner: on Jobe the question is left to the teacher.
     */
    public function test_http_server_needs_the_runner(): void {
        $this->resetAfterTest();
        set_config('backend', 'jobe', 'tiny_codelab');
        $jobe = self::fake_jobe(fn() => ['status' => 'ok', 'outcome' => 15, 'cmpinfo' => '', 'stdout' => '', 'stderr' => '']);
        $tests = grader::decode_tests(json_encode([['code' => "await request('GET', '/');"]]));
        $results = (new grader($jobe))->run_tests('javascript', "x\n", $tests);
        $this->assertSame(['notconfigured'], array_column($results, 'status'));
        $this->assertSame(0, $jobe->runs);

        set_config('backend', 'runner', 'tiny_codelab');
        $results = (new grader($jobe))->run_tests('javascript', "x\n", $tests);
        $this->assertTrue($results[0]['passed']);
        $this->assertSame(1, $jobe->runs);
    }

    /**
     * The expected content of an output file left empty is taken from the solution, and the solution is checked on it.
     */
    public function test_output_file_of_the_solution(): void {
        $this->resetAfterTest();
        set_config('backend', 'runner', 'tiny_codelab');
        $jobe = self::fake_jobe(fn() => ['status' => 'ok', 'outcome' => 15, 'cmpinfo' => '', 'stdout' => "done\n",
            'stderr' => '', 'files' => [['name' => 'out.csv', 'text' => "A,5\n", 'size' => 4]]]);
        $question = (object) ['language' => 'python', 'solution' => 'x', 'comparison' => 'spaces'];
        $tests = grader::decode_tests(json_encode([['outfile' => 'out.csv'], ['expected' => 'kept', 'outfile' => 'out.csv']]));
        $filled = \qtype_codelab::fill_expected($question, $tests, new grader($jobe), []);
        $this->assertSame(["done\n", "A,5\n"], [$filled[0]['expected'], $filled[0]['outexpected']]);
        $this->assertSame(['kept', "A,5\n"], [$filled[1]['expected'], $filled[1]['outexpected']]);

        $data = ['language' => 'python', 'solution' => 'x', 'teststdin' => ['', ''], 'testexpected' => ['', 'done'],
            'testoutfile' => ['out.csv', 'out.csv'], 'testoutexpected' => ['A,5', 'B,1']];
        $check = \qtype_codelab::check_solution($data, new grader($jobe));
        $this->assertSame([1], array_keys($check['failed']));
        $this->assertStringContainsString('A,5', $check['failed'][1]);
    }

    /**
     * A runner whose program writes a binary file.
     *
     * @param string $bytes
     * @param array $more other fields of the file
     * @return \tiny_codelab\local\jobe
     */
    protected static function binary_jobe(string $bytes, array $more = []) {
        return self::fake_jobe(fn() => ['status' => 'ok', 'outcome' => 15, 'cmpinfo' => '', 'stdout' => "done\n",
            'stderr' => '', 'files' => [$more + ['name' => 'out.bin', 'text' => '', 'size' => strlen($bytes),
                'type' => 'application/octet-stream', 'data' => base64_encode($bytes)]]]);
    }

    /**
     * A binary output file is right only when every byte is, whatever the comparison of the question is.
     */
    public function test_binary_output_file(): void {
        $this->resetAfterTest();
        set_config('backend', 'runner', 'tiny_codelab');
        $test = ['expected' => 'done', 'outfile' => 'out.bin', 'outbinary' => true];
        $tests = grader::decode_tests(json_encode([
            ['outexpected' => "05 00\r\n00 0a"] + $test,
            ['outexpected' => '05 00 00 0B'] + $test,
            ['outexpected' => '05 00 00'] + $test,
            ['outexpected' => 'ff', 'outfile' => 'in.bin'] + $test,
            ['outexpected' => '05', 'outfile' => 'none.bin'] + $test,
        ]));
        $files = grader::decode_files('[{"name":"in.bin","text":"/w==","encoding":"base64"}]');
        $this->assertSame('base64', $files[0]['encoding']);
        $grader = new grader(self::binary_jobe("\5\0\0\n"));
        foreach (['spaces', 'regex', 'numbers'] as $comparison) {
            $results = $grader->run_tests('c', 'x', $tests, $comparison, grader::TOLERANCE, $files);
            $this->assertSame([true, false, false, true, false], array_column($results, 'filepassed'));
        }
        $this->assertSame('05 00 00 0A', $results[1]['file']);
        $this->assertNull($results[4]['file']);
        $this->assertFalse($results[4]['filelarge']);
        // Results are kept as JSON.
        $this->assertSame($results, json_decode(json_encode($results), true));

        // Only the first 64 KB came: the file cannot be right.
        $large = (new grader(self::binary_jobe("\5\0\0\n", ['size' => 70000])))->run_tests('c', 'x', [$tests[0]]);
        $this->assertFalse($large[0]['passed']);
        $this->assertStringContainsString('64', grader::no_file($tests[0], $large[0]));

        // The file of a test compared as text is still a text.
        $text = grader::decode_tests(json_encode([['expected' => 'done', 'outfile' => 'out.bin', 'outexpected' => 'x']]));
        $result = (new grader(self::binary_jobe("\xE8a")))->run_tests('c', 'x', $text)[0];
        $this->assertSame('?a', $result['file']);
        $this->assertFalse($result['passed']);
    }

    /**
     * The bytes of the solution become the expected content of a file left empty, also when nobody said it is binary.
     */
    public function test_binary_file_of_the_solution(): void {
        $this->resetAfterTest();
        set_config('backend', 'runner', 'tiny_codelab');
        $grader = new grader(self::binary_jobe("\5\0"));
        $question = (object) ['language' => 'c', 'solution' => 'x', 'comparison' => 'regex'];
        $filled = \qtype_codelab::fill_expected($question, grader::decode_tests('[{"outfile":"out.bin"}]'), $grader, []);
        $this->assertSame('05 00', $filled[0]['outexpected']);
        $this->assertTrue($filled[0]['outbinary']);
        $this->assertTrue($grader->run_tests('c', 'x', $filled, 'regex')[0]['filepassed']);

        $data = ['language' => 'c', 'solution' => 'x', 'teststdin' => [''], 'testexpected' => ['done'],
            'testoutfile' => ['out.bin'], 'testoutexpected' => ['05 01'], 'testoutbinary' => [1]];
        $check = \qtype_codelab::check_solution($data, $grader);
        $this->assertStringContainsString('00000000  05 00', $check['failed'][0]);
        $this->assertTrue(\qtype_codelab::tests_from_form((object) $data)[0]['outbinary']);
    }

    /**
     * The form shows the bytes of an input file in hexadecimal digits.
     */
    public function test_binary_input_file_of_the_form(): void {
        $form = (object) ['filename' => ['a.bin', 'b.txt'], 'filetext' => ["00 0D\r\n0A", "x\r\n"], 'filebinary' => [1, 0]];
        $this->assertSame([
            ['name' => 'a.bin', 'text' => base64_encode("\0\r\n"), 'encoding' => 'base64'],
            ['name' => 'b.txt', 'text' => "x\n"],
        ], \qtype_codelab::files_from_form($form));
        $this->assertSame([], grader::decode_files('[{"name":"a.bin","text":"%","encoding":"base64"}]'));
        // The values of a parametrised question do not change bytes.
        $files = \qtype_codelab::files_from_form($form);
        $this->assertEquals($files, \qtype_codelab\local\params::apply_files($files, ['k' => '1']));
    }

    public function test_byte_lines(): void {
        $bytes = str_repeat('00 ', 160);
        $view = grader::byte_lines($bytes . '01', $bytes . '02 03');
        $this->assertSame(160, $view['at']);
        $this->assertSame(['expected' => 161, 'got' => 162], $view['sizes']);
        $this->assertSame([false, false, false, true], array_column($view['got'], 'differs'));
        $this->assertStringStartsWith('00000088', $view['got'][0]['text']);
        // The other file ends before: its line is empty and marked.
        $short = grader::byte_lines($bytes . '01', $bytes);
        $this->assertSame(['text' => '', 'differs' => true], end($short['got']));
        $this->assertStringContainsString('160', grader::byte_note($short));
        $this->assertSame('', grader::byte_note(grader::byte_lines('01', '01')));
        $this->assertSame(0, grader::byte_lines('01', '')['at']);
    }

    /**
     * The command line arguments of a test: one per line, empty lines dropped, limits checked.
     */
    public function test_arguments_of_a_test(): void {
        $tests = grader::decode_tests(json_encode([['args' => "a\r\n\nb c\n"], ['expected' => 'x']]));
        $this->assertSame(['a', 'b c'], grader::args_of($tests[0]));
        $this->assertSame([], grader::args_of($tests[1]));
        $this->assertSame(['x', 'y'], grader::args_of("x\ny"));
        $this->assertTrue(grader::valid_args(''));
        $this->assertTrue(grader::valid_args(implode("\n", array_fill(0, 16, 'a'))));
        $this->assertFalse(grader::valid_args(implode("\n", array_fill(0, 17, 'a'))));
        $this->assertFalse(grader::valid_args(str_repeat('a', 257)));
        $this->assertFalse(grader::valid_args("a\0b"));
    }

    /**
     * Make the site one whose runner gives C# programs a database.
     */
    public static function site_with_database(): void {
        set_config('cloudkey', '', 'tiny_codelab');
        set_config('runnerurl', 'wss://runner.example.org', 'tiny_codelab');
        set_config('runnersecret', 'my-secret-0123456789', 'tiny_codelab');
        \cache::make('tiny_codelab', 'languages')->set((new \tiny_codelab\local\runner_client())->cache_key(), [
            'ok' => true, 'versions' => ['csharp' => '6.8'], 'error' => '', 'time' => time(), 'csharpdb' => true,
        ]);
    }

    /**
     * C# with a database: every test gets the SQL of the question and its own data; no server, no grade.
     */
    public function test_database_of_a_csharp_program(): void {
        $this->resetAfterTest();
        $tests = grader::decode_tests(json_encode([
            ['expected' => 'x'], ['expected' => 'x', 'setup' => 'INSERT INTO t VALUES (1);'],
        ]));
        $this->assertFalse(grader::needs_database('csharp', [$tests[0]]));
        $this->assertTrue(grader::needs_database('csharp', $tests));
        $this->assertFalse(grader::needs_database('mysql', $tests));
        $this->assertSame($tests, grader::with_database('csharp', $tests, " \n"));
        $this->assertSame($tests, grader::with_database('python', $tests, 'CREATE TABLE t (id INT);'));
        $both = grader::with_database('csharp', $tests, "CREATE TABLE t (id INT);\r\n");
        $setups = ['CREATE TABLE t (id INT);', "CREATE TABLE t (id INT);\nINSERT INTO t VALUES (1);"];
        $this->assertSame($setups, array_column($both, 'setup'));

        $seen = [];
        $jobe = self::fake_jobe(function (...$args) use (&$seen) {
            $seen[] = $args[6];
            return ['stdout' => "x\n"];
        });
        set_config('runnerurl', '', 'tiny_codelab');
        $results = (new grader($jobe))->run_tests('csharp', 'class P {}', $both);
        $this->assertTrue(grader::sandbox_failed($results));
        $this->assertSame(0, $jobe->runs);
        self::site_with_database();
        $results = (new grader($jobe))->run_tests('csharp', 'class P {}', $both);
        $this->assertSame([true, true], array_column($results, 'passed'));
        $this->assertSame($setups, $seen);
        // The data of SQL tests is in the program, as before.
        (new grader($jobe))->run_tests('mysql', grader::DATA_MARKER . "\nSELECT 1;\n", [$tests[1]]);
        $this->assertSame('', end($seen));
        // Also on a site that grades with Jobe the runner runs such a program.
        set_config('backend', 'jobe', 'tiny_codelab');
        $this->assertNull(question_jobe::client_for('csharp', 0, 0));
        $this->assertInstanceOf(\tiny_codelab\local\runner_client::class, question_jobe::client_for('csharp', 0, 0, true));
    }
}

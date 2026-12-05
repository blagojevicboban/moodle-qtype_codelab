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

/**
 * Unit-test harnesses of test code (HTML/CSS/JS and HTTP servers use helpers of the CodeLab runner).
 * The self-contained harness of C, C++ and Python supports TEST(name) { ... } blocks and
 * ASSERT_EQ / ASSERT_NE / ASSERT_TRUE / ASSERT_FALSE / ASSERT_NEAR / ASSERT_STREQ (and assert_* in Python).
 *
 * When a test uses these macros or helpers, the program exits 0 if all assertions pass, or prints a concise
 * "FAIL: ..." diagnostic to stderr and exits 1 on the first failing assertion.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class unittest {
    /** Languages with assertion helpers: the editing form has the function call fields for them. */
    const CALL_LANGUAGES = ['c', 'cpp', 'python', 'javascript', 'typescript'];

    /** Pattern matching C/C++ unit-test macros in test code. */
    const C_PATTERN = '/\b(?:TEST|ASSERT_EQ|ASSERT_NE|ASSERT_TRUE|ASSERT_FALSE|ASSERT_NEAR|ASSERT_STREQ)\s*\(/';

    /** Pattern matching Python unit-test helpers in test code. */
    const PY_PATTERN = '/\b(?:assert_eq|assert_ne|assert_true|assert_false|assert_near)\s*\(/';

    /** Pattern matching the helpers of JavaScript and TypeScript tests (not methods such as t.assertTrue()). */
    const JS_PATTERN = '/(?<![.\w$])(?:assertEq|assertNe|assertTrue|assertFalse|assertNear)\s*\(/';

    /** Pattern matching a call of request() (not of a method such as http.request()) in test code. */
    const HTTP_PATTERN = '/(?<![.\w$])request\s*\(/';

    /**
     * Whether a test sends requests to the HTTP server of a JavaScript or TypeScript program. Test code that loads
     * codelab-http.cjs itself is run as it is.
     *
     * @param string $lang
     * @param string $testcode
     * @return bool
     */
    public static function is_http_test(string $lang, string $testcode): bool {
        return ($lang === 'javascript' || $lang === 'typescript') && preg_match(self::HTTP_PATTERN, $testcode)
            && strpos($testcode, 'codelab-http.cjs') === false;
    }

    /**
     * The code after the program of an HTTP server test: the assertion run by web/codelab-http.cjs of the CodeLab
     * runner, which sends the requests and prints PASS, or FAIL: <message> on the standard error. An ES module has no
     * require, so it is created. The semicolon ends the last statement of the program.
     *
     * @param string $lang javascript or typescript
     * @param string $assertion
     * @return string
     */
    public static function http(string $lang, string $assertion): string {
        $file = $lang === 'typescript' ? '/box/prog.ts' : '/box/prog.js';
        return ";(typeof require === 'function' ? require : process.getBuiltinModule('module').createRequire('{$file}'))"
            . "('codelab-http.cjs').test(async ({request, expect}) => {\n" . rtrim($assertion, "\n") . "\n});";
    }

    /**
     * Whether a test is code of JavaScript or TypeScript that needs a harness: assertions or requests to a server.
     *
     * @param string $lang
     * @param string $testcode
     * @return bool
     */
    public static function is_js_test(string $lang, string $testcode): bool {
        return self::is_http_test($lang, $testcode)
            || (($lang === 'javascript' || $lang === 'typescript') && preg_match(self::JS_PATTERN, $testcode));
    }

    /**
     * The code that follows a JavaScript or TypeScript program for a test (see is_js_test()). The helpers of the
     * assertions are in a block of their own with the test code, so they do not clash with names of the program.
     *
     * @param string $lang javascript or typescript
     * @param string $testcode
     * @return string
     */
    public static function js(string $lang, string $testcode): string {
        if (self::is_http_test($lang, $testcode)) {
            return self::http($lang, $testcode);
        }
        return "{\n" . self::js_harness($lang) . "\n" . rtrim($testcode, "\n") . "\n}";
    }

    /**
     * Whether a test's code uses unit-test assertions for the given language.
     *
     * @param string $lang
     * @param string $testcode
     * @return bool
     */
    public static function is_unit_test(string $lang, string $testcode): bool {
        if ($testcode === '') {
            return false;
        }
        // HTML/CSS/JS: every test is an assertion on the page (runner 0.30.0, web/codelab-web.cjs).
        if ($lang === 'web') {
            return trim($testcode) !== '';
        }
        if ($lang === 'c' || $lang === 'cpp') {
            return (bool) preg_match(self::C_PATTERN, $testcode);
        }
        if ($lang === 'python') {
            return (bool) preg_match(self::PY_PATTERN, $testcode);
        }
        return self::is_js_test($lang, $testcode);
    }

    /** The helpers an assertion of an HTML/CSS/JS test can use (web/codelab-web.cjs of the runner). */
    const WEB_HELPERS = '$, $$, text, style, click, type, submit, wait, expect, window, document';

    /**
     * The program of an HTML/CSS/JS test: the page (the answer with the hidden code) as a JSON string, and the assertion
     * run on it in jsdom by the CodeLab runner. It prints PASS, or FAIL: <message> on the standard error.
     *
     * @param string $html
     * @param string $assertion JavaScript
     * @return string
     */
    public static function web(string $html, string $assertion): string {
        $page = json_encode($html, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        return "require('codelab-web.cjs').test(" . $page . ', async ({' . self::WEB_HELPERS . "}) => {\n"
            . rtrim($assertion, "\n") . "\n});\n";
    }

    /**
     * Wrap a student program and unit-test code with the self-contained assertion harness.
     *
     * @param string $lang c, cpp, python, web, javascript or typescript
     * @param string $program student's program (with prefix/suffix)
     * @param string $testcode test code containing TEST(...) and/or ASSERT_*(...)
     * @return string
     */
    public static function wrap(string $lang, string $program, string $testcode): string {
        if ($lang === 'web') {
            return self::web($program, $testcode);
        }
        if (self::is_js_test($lang, $testcode)) {
            return rtrim($program, "\n") . "\n" . self::js($lang, $testcode) . "\n";
        }
        if ($lang === 'python') {
            return $program . "\n" . self::python_harness() . "\n" . $testcode . "\n";
        }
        $harness = $lang === 'cpp' ? self::cpp_harness() : self::c_harness();
        $main = $lang === 'cpp' ? 'int main()' : 'int main(void)';
        if (preg_match_all('/\bTEST\s*\(\s*([A-Za-z_]\w*)\s*\)/', $testcode, $m)) {
            $calls = [];
            foreach ($m[1] as $name) {
                $calls[] = "    _cl_test_{$name}();";
                $calls[] = '    if (_cl_fail) { return 1; }';
            }
            return $program . "\n" . $harness . "\n" . $testcode . "\n"
                . $main . "\n{\n" . implode("\n", $calls) . "\n    return 0;\n}\n";
        }
        $body = '    ' . str_replace("\n", "\n    ", $testcode);
        return $program . "\n" . $harness . "\nstatic void _cl_run(void)\n{\n" . $body . "\n}\n"
            . $main . "\n{\n    _cl_run();\n    return _cl_fail;\n}\n";
    }

    /**
     * JavaScript and TypeScript assertion helpers; assertEq compares arrays, objects, Map and Set by value. They need
     * only the process of Node.js, so they run on Jobe as on the CodeLab runner.
     *
     * @param string $lang javascript or typescript
     * @return string
     */
    protected static function js_harness(string $lang): string {
        return implode("\n", [
            $lang === 'typescript' ? 'const _clProcess = (globalThis as any).process;'
                : 'const _clProcess = globalThis.process;',
            'const _clTag = (v) => Object.prototype.toString.call(v);',
            'const _clEntries = (v) => { const list = []; v.forEach((value, key) => list.push([key, value]));',
            '    return list; };',
            'const _clSame = (a, b) => {',
            '    if (a === b || (a !== a && b !== b)) { return true; }',
            '    if (!a || !b || typeof a !== \'object\' || typeof b !== \'object\' || _clTag(a) !== _clTag(b)) {',
            '        return false; }',
            '    if (_clTag(a) === \'[object Date]\') { return _clSame(a.getTime(), b.getTime()); }',
            '    if (_clTag(a) === \'[object RegExp]\') { return String(a) === String(b); }',
            '    if (_clTag(a) === \'[object Map]\') { return a.size === b.size && _clEntries(a).every(([k, v]) =>',
            '        b.has(k) && _clSame(v, b.get(k))); }',
            '    if (_clTag(a) === \'[object Set]\') { return a.size === b.size && _clEntries(a).every(([v]) =>',
            '        _clEntries(b).some(([w]) => _clSame(v, w))); }',
            '    const keys = Object.keys(a);',
            '    return keys.length === Object.keys(b).length && a.length === b.length',
            '        && keys.every((k) => Object.prototype.hasOwnProperty.call(b, k) && _clSame(a[k], b[k]));',
            '};',
            'const _clShow = (v, depth = 0) => {',
            '    if (typeof v === \'string\') { return JSON.stringify(v); }',
            '    if (typeof v === \'bigint\') { return String(v) + \'n\'; }',
            '    if (typeof v === \'function\') { return \'a function\'; }',
            '    if (!v || typeof v !== \'object\') { return String(v); }',
            '    if (typeof v.then === \'function\') { return \'a promise (use await)\'; }',
            '    if (_clTag(v) === \'[object Date]\' || _clTag(v) === \'[object RegExp]\') { return String(v); }',
            '    if (depth > 4) { return \'...\'; }',
            '    const show = (x) => _clShow(x, depth + 1);',
            '    if (Array.isArray(v)) { return \'[\' + v.map(show).join(\', \') + \']\'; }',
            '    if (_clTag(v) === \'[object Map]\') { return \'Map {\' + _clEntries(v).map(([k, x]) => show(k) +',
            '        \' => \' + show(x)).join(\', \') + \'}\'; }',
            '    if (_clTag(v) === \'[object Set]\') { return \'Set {\' + _clEntries(v).map(([x]) =>',
            '        show(x)).join(\', \') + \'}\'; }',
            '    return \'{\' + Object.keys(v).map((k) => k + \': \' + show(v[k])).join(\', \') + \'}\';',
            '};',
            'const _clFail = (text, msg) => { _clProcess.stderr.write(\'FAIL: \' + text + (msg ? \': \' + msg : \'\') +',
            '    \'\\n\'); _clProcess.exit(1); };',
            'const assertTrue = (c, msg = \'\') => { if (!c) { _clFail(\'expected true, got \' + _clShow(c), msg); }',
            '    };',
            'const assertFalse = (c, msg = \'\') => { if (c) { _clFail(\'expected false, got \' + _clShow(c), msg); }',
            '    };',
            'const assertEq = (a, b, msg = \'\') => { if (!_clSame(a, b)) { _clFail(\'expected \' + _clShow(b) +',
            '    \', got \' + _clShow(a), msg); } };',
            'const assertNe = (a, b, msg = \'\') => { if (_clSame(a, b)) { _clFail(\'expected a value other than \' +',
            '    _clShow(b), msg); } };',
            'const assertNear = (a, b, eps = 1e-6, msg = \'\') => { if (!(Math.abs(a - b) <= eps)) {',
            '    _clFail(\'expected \' + b + \' +- \' + eps + \', got \' + _clShow(a), msg); } };',
        ]);
    }

    /**
     * C assertion macros (no external dependencies).
     *
     * @return string
     */
    protected static function c_harness(): string {
        return implode("\n", [
            '#include <stdio.h>',
            '#include <stdlib.h>',
            '#include <string.h>',
            '#include <math.h>',
            'static int _cl_fail = 0;',
            '#define ASSERT_TRUE(c) do { if (!(c)) { fprintf(stderr, "FAIL: expected true (%s)\n", #c);'
                . ' _cl_fail = 1; return; } } while (0)',
            '#define ASSERT_FALSE(c) do { if (c) { fprintf(stderr, "FAIL: expected false (%s)\n", #c);'
                . ' _cl_fail = 1; return; } } while (0)',
            '#define ASSERT_EQ(a, b) do { double _a = (double)(a), _b = (double)(b); if (_a != _b) {'
                . ' fprintf(stderr, "FAIL: %s == %s (expected %.10g, got %.10g)\n", #a, #b, _b, _a);'
                . ' _cl_fail = 1; return; } } while (0)',
            '#define ASSERT_NE(a, b) do { double _a = (double)(a), _b = (double)(b); if (_a == _b) {'
                . ' fprintf(stderr, "FAIL: %s != %s (both %.10g)\n", #a, #b, _a);'
                . ' _cl_fail = 1; return; } } while (0)',
            '#define ASSERT_NEAR(a, b, eps) do { double _a = (double)(a), _b = (double)(b), _e = (double)(eps);'
                . ' if (fabs(_a - _b) > _e) { fprintf(stderr, "FAIL: %s ~= %s (expected %.10g +- %.10g, got %.10g)\n",'
                . ' #a, #b, _b, _e, _a); _cl_fail = 1; return; } } while (0)',
            '#define ASSERT_STREQ(a, b) do { const char *_a = (a), *_b = (b);'
                . ' if (!_a || !_b || strcmp(_a, _b) != 0) {'
                . ' fprintf(stderr, "FAIL: %s == %s (expected \"%s\", got \"%s\")\n",'
                . ' #a, #b, _b ? _b : "(null)", _a ? _a : "(null)"); _cl_fail = 1; return; } } while (0)',
            '#define TEST(name) static void _cl_test_##name(void)',
        ]);
    }

    /**
     * C++ assertion macros (works with any stream-printable type).
     *
     * @return string
     */
    protected static function cpp_harness(): string {
        return implode("\n", [
            '#include <iostream>',
            '#include <string>',
            '#include <cmath>',
            'static int _cl_fail = 0;',
            '#define ASSERT_TRUE(c) do { if (!(c)) { std::cerr << "FAIL: expected true (" << #c << ")\n";'
                . ' _cl_fail = 1; return; } } while (0)',
            '#define ASSERT_FALSE(c) do { if (c) { std::cerr << "FAIL: expected false (" << #c << ")\n";'
                . ' _cl_fail = 1; return; } } while (0)',
            '#define ASSERT_EQ(a, b) do { auto _a = (a); auto _b = (b); if (!(_a == _b)) {'
                . ' std::cerr << "FAIL: " << #a << " == " << #b << " (expected " << _b << ", got " << _a << ")\n";'
                . ' _cl_fail = 1; return; } } while (0)',
            '#define ASSERT_NE(a, b) do { auto _a = (a); auto _b = (b); if (_a == _b) {'
                . ' std::cerr << "FAIL: " << #a << " != " << #b << " (both " << _a << ")\n";'
                . ' _cl_fail = 1; return; } } while (0)',
            '#define ASSERT_NEAR(a, b, eps) do { double _a = (double)(a), _b = (double)(b), _e = (double)(eps);'
                . ' if (std::fabs(_a - _b) > _e) { std::cerr << "FAIL: " << #a << " ~= " << #b'
                . ' << " (expected " << _b << " +- " << _e << ", got " << _a << ")\n";'
                . ' _cl_fail = 1; return; } } while (0)',
            '#define ASSERT_STREQ(a, b) do { std::string _a(a), _b(b); if (_a != _b) {'
                . ' std::cerr << "FAIL: " << #a << " == " << #b << " (expected \"" << _b << "\", got \"" << _a << "\")\n";'
                . ' _cl_fail = 1; return; } } while (0)',
            '#define TEST(name) static void _cl_test_##name(void)',
        ]);
    }

    /**
     * Python assertion helpers.
     *
     * @return string
     */
    protected static function python_harness(): string {
        return implode("\n", [
            'import sys as _cl_sys',
            'def assert_true(c, msg=""):',
            '    if not c:',
            '        _cl_sys.stderr.write("FAIL: expected true" + (": " + str(msg) if msg else "") + "\\n")',
            '        _cl_sys.exit(1)',
            'def assert_false(c, msg=""):',
            '    if c:',
            '        _cl_sys.stderr.write("FAIL: expected false" + (": " + str(msg) if msg else "") + "\\n")',
            '        _cl_sys.exit(1)',
            'def assert_eq(a, b, msg=""):',
            '    if a != b:',
            '        _cl_sys.stderr.write(f"FAIL: expected {b!r}, got {a!r}" + (f": {msg}" if msg else "") + "\\n")',
            '        _cl_sys.exit(1)',
            'def assert_ne(a, b, msg=""):',
            '    if a == b:',
            '        _cl_sys.stderr.write(f"FAIL: expected value != {b!r}" + (f": {msg}" if msg else "") + "\\n")',
            '        _cl_sys.exit(1)',
            'def assert_near(a, b, eps=1e-6, msg=""):',
            '    if abs(a - b) > eps:',
            '        _cl_sys.stderr.write(f"FAIL: expected {b} +- {eps}, got {a}" + (f": {msg}" if msg else "") + "\\n")',
            '        _cl_sys.exit(1)',
        ]);
    }
}

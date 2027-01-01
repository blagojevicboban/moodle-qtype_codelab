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
 * The answer of a CodeLab question: a Monaco editor in place of the text area, Run with an input, and a check of the
 * tests that are not hidden. The grade is computed only on the server when the answer is submitted.
 *
 * @module     qtype_codelab/attempt
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {Parsons} from 'qtype_codelab/parsons';
import {createEditor, createDiffEditor} from 'tiny_codelab/monaco';
import {createFileTabs} from 'tiny_codelab/filetabs';
import {run} from 'tiny_codelab/runner';
import {showRunning, showResult, showError} from 'tiny_codelab/console';
import {liveRegion} from 'tiny_codelab/announce';
import {available as pythonAvailable} from 'tiny_codelab/python';
import {PythonSession} from 'tiny_codelab/session';
import {fullscreenButton} from 'tiny_codelab/fullscreen';
import {RemoteSession, runsInteractively, stepsInteractively} from 'tiny_codelab/remote';
import {argsFromText} from 'tiny_codelab/embed';
import {BINARY_TYPE, fromBase64} from 'tiny_codelab/hexview-lazy';
import {getStrings} from 'core/str';
import Ajax from 'core/ajax';
import Templates from 'core/templates';
import {addClassWork} from './classwork';
import {mountSqlSchemaPanel} from 'tiny_codelab/sqlschema';
import {watchErrors, consoleText} from 'tiny_codelab/aihint';
import {showWebPreview} from 'tiny_codelab/webpreview';
import {blanksFrame, wrapBlanks} from 'qtype_codelab/blanks';
import {framed, wrapFrame} from 'qtype_codelab/lockframe';
import {record} from 'qtype_codelab/history';
import {testLens} from 'qtype_codelab/functionlens';
import {bindFindBug, safeRanges, showNote} from 'qtype_codelab/findbug';
import {mountNotes} from 'qtype_codelab/notes';
import {checkOutputs, partial} from 'qtype_codelab/checker';
import {showQuality} from 'qtype_codelab/quality';
import {bytesAfter, compareBytes} from 'qtype_codelab/filebytes';

/**
 * Mount the optional Lab Tutor character (local_labtutor) on a CodeLab question when opted in via aihints.
 *
 * @param {HTMLElement} host
 * @param {HTMLElement} panel
 * @param {Object} config
 * @param {function(): string} code
 */
const addTutor = (host, panel, config, code) => {
    if (!config.tutor || config.noassist) {
        return;
    }
    import('local_labtutor/avatar').then(({mount: mountTutor}) => mountTutor(host.parentElement, {
        contextid: config.tutor.contextid,
        kind: 'codelab',
        name: config.tutor.name,
        ai: config.tutor.ai,
        openquiz: config.tutor.openquiz || '',
        speech: Boolean(config.tutor.speech),
        speechlang: config.tutor.speechlang || '',
        questionid: config.questionid,
        lang: () => config.lang,
        getWork: () => code(),
        getProblem: () => consoleText(panel),
        getOutcome: () => (panel.querySelector('.tiny_codelab-err, .text-danger, .alert-danger') ? 'error' : ''),
        runFirst: true,
    })).catch(() => null);
};

/**
 * The language of the editor: an HTML/CSS/JS question (web) is written as HTML.
 *
 * @param {string} lang
 * @returns {string}
 */
export const editorLanguage = (lang) => (lang === 'web' ? 'html' : lang);

/**
 * Whether the program of a question reads input (SQL and HTML/CSS/JS do not).
 *
 * @param {string} lang
 * @returns {boolean}
 */
const readsInput = (lang) => !['mysql', 'web'].includes(lang);

/**
 * The program that is run: hidden code before and after the student's code (as grader::program on the server).
 *
 * @param {string} prefix
 * @param {string} code
 * @param {string} suffix
 * @returns {string}
 */
export const program = (prefix, code, suffix) =>
    [prefix, code, suffix].map((p) => p.replace(/\n+$/, '')).filter((p) => p !== '').join('\n') + '\n';

/** Place of the test code in the hidden code (as grader::MARKER). */
const MARKER = '{{TEST}}';

const UNIT_C_RE = /\b(?:TEST|ASSERT_EQ|ASSERT_NE|ASSERT_TRUE|ASSERT_FALSE|ASSERT_NEAR|ASSERT_STREQ)\s*\(/;
const UNIT_PY_RE = /\b(?:assert_eq|assert_ne|assert_true|assert_false|assert_near)\s*\(/;

/** The helpers of Java and C# tests, and the parts of their code (the patterns of unittest.php). */
const UNIT_JAVA_RE = /(?<![.\w$])assert(?:Eq|Ne|True|False|Near)\s*\(/;
const UNIT_CSHARP_RE = /(?<![.\w])Assert(?:Eq|Ne|True|False|Near)\s*\(/;
const LITERALS_RE = /\/\/[^\n]*|\/\*[\s\S]*?\*\/|"{3}[\s\S]*?"{3}|@"(?:[^"]|"")*"|"(?:\\.|[^"\\\n])*"|'(?:\\.|[^'\\\n])*'/g;
const TYPE_RE = /(?<![.\w])(?:class|interface|enum|record|struct|namespace)\s+[A-Za-z_]/g;
const PUBLIC_RE = new RegExp('\\bpublic\\s+(?=(?:(?:abstract|final|sealed|non-sealed|static|strictfp)\\s+)*' +
    '(?:class|interface|enum|record|@interface)\\b)', 'g');
const JAVA_IMPORT_RE = /^[ \t]*(?:import|package)\s+(?:static\s+)?[\w.]+(?:\.\*)?\s*;[ \t]*$\n?/gm;
const CSHARP_USING_RE = /^[ \t]*using\s+(?:static\s+)?[\w.]+(?:\s*=\s*[\w.<>[\], ]+)?\s*;[ \t]*$\n?/gm;

/** The class with the assertion helpers of Java and C# (as unittest::assert_class). */
const ASSERT_CLASS = {
    java: [
        'class CodelabAssert {',
        '    static String show(Object v) {',
        '        if (v instanceof String) {',
        '            return "\\"" + v + "\\"";',
        '        }',
        '        String s = java.util.Arrays.deepToString(new Object[] {v});',
        '        return s.substring(1, s.length() - 1);',
        '    }',
        '    static boolean same(Object a, Object b) {',
        '        if (a instanceof Number && b instanceof Number) {',
        '            if (a instanceof Double || a instanceof Float || b instanceof Double || b instanceof Float) {',
        '                double x = ((Number) a).doubleValue();',
        '                double y = ((Number) b).doubleValue();',
        '                return x == y || (Double.isNaN(x) && Double.isNaN(y));',
        '            }',
        '            java.math.BigDecimal x = new java.math.BigDecimal(a.toString());',
        '            return x.compareTo(new java.math.BigDecimal(b.toString())) == 0;',
        '        }',
        '        return java.util.Objects.deepEquals(a, b);',
        '    }',
        '    static void fail(String text, String msg) {',
        '        System.out.flush();',
        '        System.err.println("FAIL: " + text + (msg.isEmpty() ? "" : ": " + msg));',
        '        System.exit(1);',
        '    }',
        '    static void assertTrue(boolean c) { assertTrue(c, ""); }',
        '    static void assertTrue(boolean c, String msg) { if (!c) { fail("expected true, got false", msg); } }',
        '    static void assertFalse(boolean c) { assertFalse(c, ""); }',
        '    static void assertFalse(boolean c, String msg) { if (c) { fail("expected false, got true", msg); } }',
        '    static void assertEq(Object a, Object b) { assertEq(a, b, ""); }',
        '    static void assertEq(Object a, Object b, String msg) {',
        '        if (!same(a, b)) { fail("expected " + show(b) + ", got " + show(a), msg); }',
        '    }',
        '    static void assertNe(Object a, Object b) { assertNe(a, b, ""); }',
        '    static void assertNe(Object a, Object b, String msg) {',
        '        if (same(a, b)) { fail("expected a value other than " + show(b), msg); }',
        '    }',
        '    static void assertNear(double a, double b) { assertNear(a, b, 1e-6, ""); }',
        '    static void assertNear(double a, double b, double eps) { assertNear(a, b, eps, ""); }',
        '    static void assertNear(double a, double b, double eps, String msg) {',
        '        if (!(Math.abs(a - b) <= eps)) { fail("expected " + b + " +- " + eps + ", got " + a, msg); }',
        '    }',
        '}',
    ].join('\n'),
    csharp: [
        'static class CodelabAssert',
        '{',
        '    static string Show(object v)',
        '    {',
        '        if (v == null) { return "null"; }',
        '        if (v is string) { return "\\"" + v + "\\""; }',
        '        var many = v as System.Collections.IEnumerable;',
        '        if (many != null)',
        '        {',
        '            var items = new System.Collections.Generic.List<string>();',
        '            foreach (var x in many) { items.Add(Show(x)); }',
        '            return "[" + string.Join(", ", items.ToArray()) + "]";',
        '        }',
        '        return System.Convert.ToString(v, System.Globalization.CultureInfo.InvariantCulture);',
        '    }',
        '    static bool IsNumber(object v)',
        '    {',
        '        return v is sbyte || v is byte || v is short || v is ushort || v is int || v is uint',
        '            || v is long || v is ulong || v is float || v is double || v is decimal;',
        '    }',
        '    static bool Same(object a, object b)',
        '    {',
        '        if (a == null || b == null) { return a == null && b == null; }',
        '        if (IsNumber(a) && IsNumber(b))',
        '        {',
        '            if (a is float || a is double || b is float || b is double)',
        '            {',
        '                return System.Convert.ToDouble(a).Equals(System.Convert.ToDouble(b));',
        '            }',
        '            return System.Convert.ToDecimal(a) == System.Convert.ToDecimal(b);',
        '        }',
        '        var map = a as System.Collections.IDictionary;',
        '        var other = b as System.Collections.IDictionary;',
        '        if (map != null && other != null)',
        '        {',
        '            if (map.Count != other.Count) { return false; }',
        '            foreach (var key in map.Keys)',
        '            {',
        '                if (!other.Contains(key) || !Same(map[key], other[key])) { return false; }',
        '            }',
        '            return true;',
        '        }',
        '        var many = a as System.Collections.IEnumerable;',
        '        var more = b as System.Collections.IEnumerable;',
        '        if (many != null && more != null && !(a is string) && !(b is string))',
        '        {',
        '            var x = many.GetEnumerator();',
        '            var y = more.GetEnumerator();',
        '            while (true)',
        '            {',
        '                bool left = x.MoveNext();',
        '                if (left != y.MoveNext()) { return false; }',
        '                if (!left) { return true; }',
        '                if (!Same(x.Current, y.Current)) { return false; }',
        '            }',
        '        }',
        '        return a.Equals(b);',
        '    }',
        '    static void Fail(string text, string msg)',
        '    {',
        '        System.Console.Out.Flush();',
        '        System.Console.Error.WriteLine("FAIL: " + text + (msg == "" ? "" : ": " + msg));',
        '        System.Environment.Exit(1);',
        '    }',
        '    public static void AssertTrue(bool c, string msg = "") { if (!c) { Fail("expected true, got false", msg); } }',
        '    public static void AssertFalse(bool c, string msg = "") { if (c) { Fail("expected false, got true", msg); } }',
        '    public static void AssertEq(object a, object b, string msg = "")',
        '    {',
        '        if (!Same(a, b)) { Fail("expected " + Show(b) + ", got " + Show(a), msg); }',
        '    }',
        '    public static void AssertNe(object a, object b, string msg = "")',
        '    {',
        '        if (Same(a, b)) { Fail("expected a value other than " + Show(b), msg); }',
        '    }',
        '    public static void AssertNear(double a, double b, double eps = 1e-6, string msg = "")',
        '    {',
        '        if (!(System.Math.Abs(a - b) <= eps)) { Fail("expected " + b + " +- " + eps + ", got " + a, msg); }',
        '    }',
        '}',
    ].join('\n'),
};

/**
 * Whether a test of Java or C# uses the assertion helpers (as unittest::is_class_test).
 *
 * @param {string} lang
 * @param {string} testcode
 * @returns {boolean}
 */
const isClassTest = (lang, testcode) => {
    if (lang === 'java') {
        return UNIT_JAVA_RE.test(testcode) && !/\bstatic\s+void\s+main\b/.test(testcode);
    }
    return lang === 'csharp' && UNIT_CSHARP_RE.test(testcode) && !/\bstatic\s+void\s+Main\b/.test(testcode);
};

/**
 * The places where a pattern matches outside of braces, comments and literals (as unittest::top_level).
 *
 * @param {RegExp} pattern global
 * @param {string} code Java or C#
 * @returns {Array<{at: number, length: number}>}
 */
const topLevel = (pattern, code) => {
    const bare = code.replace(LITERALS_RE, (found) => ' '.repeat(found.length));
    return [...bare.matchAll(pattern)].filter((found) => {
        const before = bare.slice(0, found.index);
        return before.split('{').length === before.split('}').length;
    }).map((found) => ({at: found.index, length: found[0].length}));
};

/**
 * The program of a Java or C# test: a class with main around it (as unittest::with_main).
 *
 * @param {string} lang java or csharp
 * @param {string} whole
 * @param {string} testcode
 * @returns {string}
 */
const withMain = (lang, whole, testcode) => {
    const java = lang === 'java';
    const pattern = java ? JAVA_IMPORT_RE : CSHARP_USING_RE;
    const imports = (whole.match(pattern) || []).map((line) => line.trim()).filter((line) => !line.startsWith('package'));
    let answer = whole.replace(pattern, '').replace(/^\n+|\n+$/g, '');
    if (!java) {
        answer = answer.replace(/(\bstatic\s+(?:(?:public|async)\s+)*(?:void|int|Task)\s+)Main(?=\s*\()/g, '$1AnswerMain');
    }
    const types = topLevel(TYPE_RE, answer).length > 0;
    if (java) {
        topLevel(PUBLIC_RE, answer).reverse().forEach(({at, length}) => {
            answer = answer.slice(0, at) + answer.slice(at + length);
        });
    }
    const usual = java ? ['import java.util.*;'] : ['using System;', 'using System.Collections.Generic;', 'using System.Linq;'];
    const head = [...new Set([...usual, ...imports])];
    if (!java) {
        head.push('using static CodelabAssert;');
    }
    const body = '        ' + testcode.replace(/\n+$/, '').split('\n').join('\n        ');
    const opening = 'public class CodelabTest extends CodelabAssert {\n' +
        '    public static void main(String[] args) throws Exception {';
    const main = java
        ? `${opening}\n${body}\n    }\n`
        : `class CodelabTest\n{\n    static void Main()\n    {\n${body}\n    }\n`;
    const wrapped = types ? `${main}}\n${answer}` : `${main}${answer}\n}`;
    return `${head.join('\n')}\n${wrapped}\n${ASSERT_CLASS[lang]}\n`;
};

/** The helpers of JavaScript and TypeScript tests (unittest::JS_PATTERN). */
const UNIT_JS_RE = /(?<![.\w$])(?:assertEq|assertNe|assertTrue|assertFalse|assertNear)\s*\(/;

/** The assertion helpers of JavaScript and TypeScript (as unittest::js_harness). */
const JS_HARNESS = [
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
].join('\n');

/** A call of request(), not of a method such as http.request() (unittest::HTTP_PATTERN). */
const HTTP_RE = /(?<![.\w$])request\s*\(/;

/**
 * Whether a test sends requests to the HTTP server of the program (as unittest::is_http_test on the server).
 *
 * @param {string} lang
 * @param {string} testcode
 * @returns {boolean}
 */
const isHttpTest = (lang, testcode) => (lang === 'javascript' || lang === 'typescript') &&
    HTTP_RE.test(testcode) && !testcode.includes('codelab-http.cjs');

/**
 * The code after the program of an HTTP server test (as unittest::http on the server), run by the CodeLab runner.
 *
 * @param {string} lang javascript or typescript
 * @param {string} assertion
 * @returns {string}
 */
const httpTest = (lang, assertion) => {
    const file = lang === 'typescript' ? '/box/prog.ts' : '/box/prog.js';
    return `;(typeof require === 'function' ? require : process.getBuiltinModule('module').createRequire('${file}'))` +
        `('codelab-http.cjs').test(async ({request, expect}) => {\n${assertion.replace(/\n+$/, '')}\n});`;
};

/**
 * Whether a test is code of JavaScript or TypeScript that needs a harness (as unittest::is_js_test).
 *
 * @param {string} lang
 * @param {string} testcode
 * @returns {boolean}
 */
const isJsTest = (lang, testcode) => isHttpTest(lang, testcode) ||
    ((lang === 'javascript' || lang === 'typescript') && UNIT_JS_RE.test(testcode));

/**
 * The code that follows a JavaScript or TypeScript program for a test (as unittest::js).
 *
 * @param {string} lang javascript or typescript
 * @param {string} testcode
 * @returns {string}
 */
const jsTest = (lang, testcode) => {
    if (isHttpTest(lang, testcode)) {
        return httpTest(lang, testcode);
    }
    const process = lang === 'typescript' ? 'const _clProcess = (globalThis as any).process;'
        : 'const _clProcess = globalThis.process;';
    return `{\n${process}\n${JS_HARNESS}\n${testcode.replace(/\n+$/, '')}\n}`;
};

/**
 * Whether a test's code uses unit-test assertions (as unittest::is_unit_test on the server).
 *
 * @param {string} lang
 * @param {string} testcode
 * @returns {boolean}
 */
export const isUnitTest = (lang, testcode) => {
    const code = String(testcode || '');
    if (!code) {
        return false;
    }
    // HTML/CSS/JS: every test is an assertion on the page.
    if (lang === 'web') {
        return code.trim() !== '';
    }
    if (lang === 'c' || lang === 'cpp') {
        return UNIT_C_RE.test(code);
    }
    if (lang === 'python') {
        return UNIT_PY_RE.test(code);
    }
    return isJsTest(lang, code) || isClassTest(lang, code);
};

/** The helpers of an assertion of an HTML/CSS/JS test (unittest::WEB_HELPERS). */
const WEB_HELPERS = '$, $$, text, style, click, type, submit, wait, expect, window, document';

/**
 * The program of an HTML/CSS/JS test (as unittest::web on the server): the page as a JSON string and the assertion,
 * run in jsdom by the CodeLab runner 0.30.
 *
 * @param {string} html
 * @param {string} assertion
 * @returns {string}
 */
export const webTest = (html, assertion) => "require('codelab-web.cjs').test(" + JSON.stringify(html) +
    `, async ({${WEB_HELPERS}}) => {\n${String(assertion || '').replace(/\n+$/, '')}\n});\n`;

/**
 * Self-contained unit-test harness for C, C++ or Python (mirrors unittest::wrap on the server).
 *
 * @param {string} lang
 * @param {string} whole
 * @param {string} code
 * @returns {string}
 */
const wrapUnitTest = (lang, whole, code) => {
    if (lang === 'web') {
        return webTest(whole, code);
    }
    if (lang === 'python') {
        const harness = [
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
        ].join('\n');
        return `${whole}\n${harness}\n${code}\n`;
    }
    const harness = lang === 'cpp' ? [
        '#include <iostream>',
        '#include <string>',
        '#include <cmath>',
        'static int _cl_fail = 0;',
        '#define ASSERT_TRUE(c) do { if (!(c)) { std::cerr << "FAIL: expected true (" << #c << ")\\n";' +
            ' _cl_fail = 1; return; } } while (0)',
        '#define ASSERT_FALSE(c) do { if (c) { std::cerr << "FAIL: expected false (" << #c << ")\\n";' +
            ' _cl_fail = 1; return; } } while (0)',
        '#define ASSERT_EQ(a, b) do { auto _a = (a); auto _b = (b); if (!(_a == _b)) {' +
            ' std::cerr << "FAIL: " << #a << " == " << #b << " (expected " << _b << ", got " << _a << ")\\n";' +
            ' _cl_fail = 1; return; } } while (0)',
        '#define ASSERT_NE(a, b) do { auto _a = (a); auto _b = (b); if (_a == _b) {' +
            ' std::cerr << "FAIL: " << #a << " != " << #b << " (both " << _a << ")\\n";' +
            ' _cl_fail = 1; return; } } while (0)',
        '#define ASSERT_NEAR(a, b, eps) do { double _a = (double)(a), _b = (double)(b), _e = (double)(eps);' +
            ' if (std::fabs(_a - _b) > _e) { std::cerr << "FAIL: " << #a << " ~= " << #b' +
            ' << " (expected " << _b << " +- " << _e << ", got " << _a << ")\\n"; _cl_fail = 1; return; } } while (0)',
        '#define ASSERT_STREQ(a, b) do { std::string _a(a), _b(b); if (_a != _b) {' +
            ' std::cerr << "FAIL: " << #a << " == " << #b << " (expected \\"" << _b << "\\", got \\"" << _a << "\\")\\n";' +
            ' _cl_fail = 1; return; } } while (0)',
        '#define TEST(name) static void _cl_test_##name(void)',
    ].join('\n') : [
        '#include <stdio.h>',
        '#include <stdlib.h>',
        '#include <string.h>',
        '#include <math.h>',
        'static int _cl_fail = 0;',
        '#define ASSERT_TRUE(c) do { if (!(c)) { fprintf(stderr, "FAIL: expected true (%s)\\n", #c);' +
            ' _cl_fail = 1; return; } } while (0)',
        '#define ASSERT_FALSE(c) do { if (c) { fprintf(stderr, "FAIL: expected false (%s)\\n", #c);' +
            ' _cl_fail = 1; return; } } while (0)',
        '#define ASSERT_EQ(a, b) do { double _a = (double)(a), _b = (double)(b); if (_a != _b) {' +
            ' fprintf(stderr, "FAIL: %s == %s (expected %.10g, got %.10g)\\n", #a, #b, _b, _a);' +
            ' _cl_fail = 1; return; } } while (0)',
        '#define ASSERT_NE(a, b) do { double _a = (double)(a), _b = (double)(b); if (_a == _b) {' +
            ' fprintf(stderr, "FAIL: %s != %s (both %.10g)\\n", #a, #b, _a);' +
            ' _cl_fail = 1; return; } } while (0)',
        '#define ASSERT_NEAR(a, b, eps) do { double _a = (double)(a), _b = (double)(b), _e = (double)(eps);' +
            ' if (fabs(_a - _b) > _e) { fprintf(stderr, "FAIL: %s ~= %s (expected %.10g +- %.10g, got %.10g)\\n",' +
            ' #a, #b, _b, _e, _a); _cl_fail = 1; return; } } while (0)',
        '#define ASSERT_STREQ(a, b) do { const char *_a = (a), *_b = (b);' +
            ' if (!_a || !_b || strcmp(_a, _b) != 0) {' +
            ' fprintf(stderr, "FAIL: %s == %s (expected \\"%s\\", got \\"%s\\")\\n",' +
            ' #a, #b, _b ? _b : "(null)", _a ? _a : "(null)"); _cl_fail = 1; return; } } while (0)',
        '#define TEST(name) static void _cl_test_##name(void)',
    ].join('\n');
    const main = lang === 'cpp' ? 'int main()' : 'int main(void)';
    const tests = [...code.matchAll(/\bTEST\s*\(\s*([A-Za-z_]\w*)\s*\)/g)].map((m) => m[1]);
    if (tests.length) {
        const calls = tests.map((n) => `    _cl_test_${n}();\n    if (_cl_fail) { return 1; }`).join('\n');
        return `${whole}\n${harness}\n${code}\n${main}\n{\n${calls}\n    return 0;\n}\n`;
    }
    return `${whole}\n${harness}\nstatic void _cl_run(void)\n{\n    ${code.split('\n').join('\n    ')}\n}\n` +
        `${main}\n{\n    _cl_run();\n    return _cl_fail;\n}\n`;
};

/**
 * The program of one test (as grader::test_program on the server): the test code replaces the marker; without it a C
 * or C++ program without main gets one, and other languages get the test code at the end.
 *
 * @param {string} lang
 * @param {string} whole the whole program (see program())
 * @param {string} testcode may be empty
 * @returns {string}
 */
export const testProgram = (lang, whole, testcode) => {
    const code = (testcode || '').replace(/\r\n?/g, '\n').replace(/\n+$/, '');
    if (lang === 'web') {
        return webTest(whole, code);
    }
    const js = isJsTest(lang, code);
    const added = js ? jsTest(lang, code) : code;
    const at = whole.indexOf(MARKER);
    if (js && at < 0) {
        return `${whole.replace(/\n+$/, '')}\n${added}\n`;
    }
    const atMarker = (text) => {
        const indent = whole.slice(whole.lastIndexOf('\n', at) + 1, at).match(/^[ \t]*/)[0];
        return whole.slice(0, at) + text.split('\n').join('\n' + indent) + whole.slice(at + MARKER.length);
    };
    if (isClassTest(lang, code)) {
        if (at < 0) {
            return withMain(lang, whole, code);
        }
        const helpers = `${ASSERT_CLASS[lang]}\n`;
        return lang === 'java'
            ? atMarker(code.replace(new RegExp(UNIT_JAVA_RE.source, 'g'), 'CodelabAssert.$&')) + helpers
            : `using static CodelabAssert;\n${atMarker(code)}${helpers}`;
    }
    if (at >= 0) {
        return atMarker(added);
    }
    if (code === '') {
        return whole;
    }
    if (isUnitTest(lang, code) && !/\bmain\s*\(/.test(whole)) {
        return wrapUnitTest(lang, whole, code);
    }
    if ((lang === 'c' || lang === 'cpp') && !/\bmain\s*\(/.test(whole)) {
        const main = lang === 'c' ? 'int main(void)' : 'int main()';
        return `${whole}\n${main}\n{\n    ${code.split('\n').join('\n    ')}\n    return 0;\n}\n`;
    }
    return `${whole}${code}\n`;
};

/**
 * C#: the SQL of the database for Run and Step: that of the question, or of the first visible test that has its own.
 *
 * @param {Object} config of init()
 * @returns {string} empty for a program without a database
 */
export const runSetup = (config) => config.dbsetup || config.tests.find((tc) => tc.setup)?.setup || '';

/**
 * Lines of the hidden code before the student's code in program().
 *
 * @param {string} prefix
 * @returns {number}
 */
export const prefixLines = (prefix) => {
    const text = prefix.replace(/\n+$/, '');
    return text === '' ? 0 : text.split('\n').length;
};

/**
 * Output prepared for the comparison (as grader::normalise on the server).
 *
 * @param {string} text
 * @param {boolean} ignorespaces
 * @returns {string}
 */
export const normalise = (text, ignorespaces) => {
    const unix = text.replace(/\r\n?/g, '\n');
    return ignorespaces ? unix.split('\n').map((l) => l.replace(/\s+$/, '')).join('\n').replace(/\n+$/, '') : unix;
};

/**
 * Whether a word is a number as programs print them (as grader::is_number).
 *
 * @param {string} word
 * @returns {boolean}
 */
const isNumber = (word) => /^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?$/.test(word);

/**
 * Word by word, numbers within the tolerance (as grader::numbers_match).
 *
 * @param {string} expected
 * @param {string} got
 * @param {number} tolerance
 * @returns {boolean}
 */
const numbersMatch = (expected, got, tolerance) => {
    const split = (text) => text.split(/\s+/).filter((w) => w !== '');
    const a = split(expected);
    const b = split(got);
    return a.length === b.length && a.every((word, i) => {
        if (word === b[i]) {
            return true;
        }
        if (!isNumber(word) || !isNumber(b[i])) {
            return false;
        }
        const x = parseFloat(word);
        const y = parseFloat(b[i]);
        const diff = Math.abs(x - y);
        return diff <= tolerance || diff <= tolerance * Math.max(Math.abs(x), Math.abs(y));
    });
};

/**
 * Whether the output matches the expected output (as grader::matches on the server). A regular expression is run by
 * the browser, so a pattern with PCRE-only syntax may give another result than the grade.
 *
 * @param {string} expected
 * @param {string} got
 * @param {string} comparison exact, spaces, numbers or regex
 * @param {number} tolerance
 * @returns {boolean}
 */
export const matches = (expected, got, comparison, tolerance) => {
    const unix = (text) => text.replace(/\r\n?/g, '\n');
    switch (comparison) {
        case 'exact':
            return unix(expected) === unix(got);
        case 'numbers':
            return numbersMatch(expected, got, tolerance);
        case 'unordered':
            return normalise(expected, true).split('\n').sort().join('\n') ===
                normalise(got, true).split('\n').sort().join('\n');
        case 'regex':
            try {
                return new RegExp(`^(?:${unix(expected).replace(/\n+$/, '')})$`, 'u').test(normalise(got, true));
            } catch (e) {
                return false;
            }
        default:
            return normalise(expected, true) === normalise(got, true);
    }
};

/**
 * The first line where the output differs from the expected output (as grader::first_difference on the server), or null
 * for the comparisons that do not compare line by line.
 *
 * @param {string} expected
 * @param {string} got
 * @param {string} comparison
 * @returns {number|null} line from 0
 */
export const firstDifference = (expected, got, comparison) => {
    if (['numbers', 'regex', 'unordered', 'checker'].includes(comparison)) {
        return null;
    }
    const ignorespaces = comparison !== 'exact';
    const a = normalise(expected, ignorespaces).split('\n');
    const b = normalise(got, ignorespaces).split('\n');
    for (let i = 0; i < Math.max(a.length, b.length); i++) {
        if (a[i] !== b[i]) {
            return i;
        }
    }
    return null;
};

/**
 * Lines of an output for the display of a test (as grader::display_lines on the server): spaces and tabs at the end of
 * a line visible, each new line as a return arrow at the end of its line, the line differs marked.
 *
 * @param {string} text
 * @param {number|null} differs line from 0 to mark
 * @returns {Array<{text: string, differs: boolean}>}
 */
export const displayLines = (text, differs = null) => {
    const lines = text.replace(/\r\n?/g, '\n').split('\n');
    // Lines before this one end with a new line, shown as a return arrow.
    const newlines = lines.length - 1;
    if (lines.length > 1 && lines[lines.length - 1] === '' && differs !== lines.length - 1) {
        lines.pop();
    }
    if (differs !== null && differs >= lines.length) {
        // The other output is longer: the missing line is shown empty and marked.
        lines.push(...Array(differs + 1 - lines.length).fill(''));
    }
    return lines.map((line, i) => ({
        text: line.replace(/[ \t]+$/, (tail) => tail.replace(/ /g, '\u00B7').replace(/\t/g, '\u2192'))
            + (i < newlines ? '\u21B5' : ''),
        differs: i === differs,
    }));
};

// A review shorter than this has nothing worth folding.
const MIN_LINES_TO_FOLD = 12;

/**
 * A button.
 *
 * @param {string} text
 * @param {string} style
 * @returns {HTMLButtonElement}
 */
const button = (text, style) => {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = `btn ${style} btn-sm me-2`;
    b.textContent = text;
    return b;
};

/**
 * Turn the text area of the answer into a code editor.
 *
 * @param {Object} config
 * @param {string} config.textareaid
 * @param {string} config.lang
 * @param {boolean} config.readonly
 * @param {boolean} config.noassist
 * @param {boolean} [config.nopaste] pasting and dropping text into the editor is blocked
 * @param {string} config.prefix
 * @param {string} config.suffix
 * @param {Array<{stdin: string, expected: string, code: string, args: string, outfile: string, outexpected: string,
 *     outbinary: boolean}>} config.tests
 *     tests that are not hidden
 * @param {string} config.comparison exact, spaces, numbers, regex or checker
 * @param {number} config.tolerance for the comparison numbers
 * @param {?{usageid: number, slot: number}} [config.checker] a checker script says how right the outputs are
 * @param {number} config.contextid
 * @param {string} config.pyodide address of Pyodide for Run and Step of Python in the browser, or ''
 * @param {string[]} [config.interactive] languages that Run sends to the interactive server (input typed while running)
 * @param {?string[]} [config.parsons] a Parsons problem: the shuffled lines the student puts in order
 */
/**
 * How the answer runs besides Jobe: Python in the browser, or the interactive server (C and C++ also step by step).
 *
 * @param {Object} config of init()
 * @returns {{browser: boolean, remote: boolean, steps: boolean}}
 */
export const runModes = (config) => {
    const browser = Boolean(config.lang === 'python' && config.pyodide && pythonAvailable());
    const remote = !browser && runsInteractively(config.interactive, config.lang);
    return {browser, remote, steps: browser || (remote && stepsInteractively(config.interactive, config.lang))};
};

/**
 * The lists of a Parsons problem, put before the editor; start() connects them to the editor.
 *
 * @param {Object} config of init()
 * @param {HTMLTextAreaElement} textarea the answer
 * @param {HTMLElement} host the editor's element
 * @returns {Promise<{start: function(function(string): void): void}>}
 */
/**
 * Check order of a Parsons problem: a button that asks the server how many lines are in their place (never which) and
 * says it in a live region.
 *
 * @param {Object} config of init, with ordercheck {usageid, slot}
 * @param {HTMLTextAreaElement} textarea the answer: the program made of the lines
 * @param {HTMLElement} before the button and its result go before this element
 * @param {Object<string, string>} strings
 */
const checkOrderButton = (config, textarea, before, strings) => {
    const row = document.createElement('div');
    row.className = 'qtype_codelab-checkorder d-flex align-items-center gap-2 mb-2';
    const checkButton = document.createElement('button');
    checkButton.type = 'button';
    checkButton.className = 'btn btn-secondary btn-sm';
    checkButton.textContent = strings.checkorder;
    const result = document.createElement('span');
    result.setAttribute('role', 'status');
    row.append(checkButton, result);
    before.before(row);
    checkButton.addEventListener('click', async() => {
        checkButton.disabled = true;
        result.textContent = '';
        try {
            const [answer] = await Promise.all(Ajax.call([{methodname: 'qtype_codelab_check_order', args: {
                usageid: config.ordercheck.usageid, slot: config.ordercheck.slot, answer: textarea.value}}]));
            result.textContent = strings.orderresult.replace('{$a->placed}', answer.placed)
                .replace('{$a->total}', answer.total);
        } catch (e) {
            result.textContent = strings.ordercheckfailed;
        } finally {
            checkButton.disabled = false;
        }
    });
};

const parsonsBox = async(config, textarea, host) => {
    const keys = ['parsonspool', 'parsonsanswer', 'parsonshint', 'parsonsadd', 'parsonsremove', 'parsonsup', 'parsonsdown',
        'parsonsindent', 'parsonsoutdent', 'parsonsprogram', 'parsonsgap', 'checkorder', 'orderresult', 'ordercheckfailed'];
    const values = await getStrings(keys.map((key) => ({key, component: 'qtype_codelab'})));
    const strings = Object.fromEntries(keys.map((key, i) => [key, values[i]]));
    const box = document.createElement('div');
    box.className = 'qtype_codelab-parsons mb-2';
    box.id = `${config.textareaid}_parsons`;
    const note = document.createElement('div');
    note.className = 'qtype_codelab-parsons-note small mb-1';
    note.textContent = strings.parsonsprogram;
    host.before(box, note);
    if (config.ordercheck) {
        checkOrderButton(config, textarea, note, strings);
    }
    return {
        start: (show) => {
            const widget = new Parsons(box, {blocks: config.parsons, answer: textarea.value, indented: config.lang === 'python',
                strings, onChange: show});
            widget.changed();
        },
    };
};

/** Tests of "Run the tests" that run at the same time. */
export const PARALLEL_TESTS = 3;

/**
 * Run a task for each item, at most limit at the same time; the results come in the order of the items. When a
 * result is final (stop gives true, for example a compilation error or the rate limit), or a task fails, no new task
 * starts: the results of the items not started are missing (undefined), and the ones already started still finish.
 *
 * @param {Array} items
 * @param {function(*, number): Promise<*>} task
 * @param {number} [limit]
 * @param {function(*): boolean} [stop]
 * @returns {Promise<Array>}
 */
export const runPool = async(items, task, limit = PARALLEL_TESTS, stop = () => false) => {
    const results = new Array(items.length);
    let next = 0;
    let stopped = false;
    const lane = async() => {
        while (!stopped && next < items.length) {
            const i = next++;
            try {
                results[i] = await task(items[i], i);
            } catch (e) {
                stopped = true;
                throw e;
            }
            if (stop(results[i])) {
                stopped = true;
            }
        }
    };
    const lanes = Array.from({length: Math.max(1, Math.min(limit, items.length))}, lane);
    const settled = await Promise.allSettled(lanes);
    const failed = settled.find((r) => r.status === 'rejected');
    if (failed) {
        throw failed.reason;
    }
    return results;
};

/**
 * Whether a test ran longer than the time limit of the question.
 *
 * @param {number|null} time seconds of the run, null when the server gave none
 * @param {number} limit seconds, 0 for no limit
 * @returns {boolean}
 */
export const tooSlow = (time, limit) => limit > 0 && time !== null && time > limit;

/**
 * Seconds of a test as shown to students: 2 decimals, at least 0.01 (as the feedback shows them).
 *
 * @param {number} time
 * @returns {string}
 */
export const seconds = (time) => Math.max(0.01, time).toFixed(2);

/**
 * Peak memory of a test in MB as shown to students: 1 decimal, at least 0.1 (as the feedback shows it).
 *
 * @param {number} kb peak RSS in kilobytes
 * @returns {string}
 */
export const megabytes = (kb) => Math.max(0.1, kb / 1024).toFixed(1);

/**
 * Attach read-only companion file tabs when the question has input/source files, and keep textarea synced with main.
 *
 * @param {Object} args
 * @param {HTMLElement} args.host
 * @param {import('tiny_codelab/monaco').CodeEditor} args.editor
 * @param {Object} args.config
 * @param {HTMLTextAreaElement} args.textarea
 * @param {?Object} args.parsons
 * @param {Object<string, string>} args.s
 * @returns {{questionFiles: Array, tabs: ?Object, getMain: function(): string}}
 */
const setupFileTabs = ({host, editor, config, textarea, parsons, s}) => {
    const questionFiles = Array.isArray(config.files) ? config.files : [];
    const tabs = questionFiles.length ? createFileTabs({
        host,
        editor,
        // HTML/CSS/JS: the main tab is index.html.
        lang: editorLanguage(config.lang),
        initialMain: textarea.value,
        files: questionFiles,
        readOnlyMain: config.readonly || Boolean(parsons),
        readOnlyFiles: true,
        label: s.filescount.replace('{$a}', questionFiles.length + 1),
    }) : null;
    const getMain = () => (tabs ? tabs.getMain() : editor.getValue());
    if (tabs) {
        tabs.onMainChange((value) => {
            textarea.value = value;
        });
    } else {
        editor.onChange((value) => {
            textarea.value = value;
        });
    }
    parsons?.start((prog) => (tabs ? tabs.setMain(prog) : editor.setValue(prog)));
    return {questionFiles, tabs, getMain};
};

/**
 * Format time and peak memory suffix for a test item.
 *
 * @param {?number} time
 * @param {?number} memory
 * @param {Object<string, string>} s
 * @returns {string}
 */
const formatStats = (time, memory, s) => {
    if (time === null) {
        return '';
    }
    return memory !== null
        ? ` (${s.testtimemem.replace('{$a->time}', seconds(time)).replace('{$a->memory}', megabytes(memory))})`
        : ` (${s.testtime.replace('{$a}', seconds(time))})`;
};

/**
 * The text of a file after a run: as the program wrote it, or the input file of this name that it left as it was (as
 * grader::file_after on the server).
 *
 * @param {{files: (Array<{name: string, text: string}>|undefined)}} result run result
 * @param {Array<{name: string, text: string}>} given input files of the question
 * @param {string} name
 * @returns {?string} null when there is no such file
 */
export const fileAfter = (result, given, name) => {
    const file = [...(result.files || []), ...(given || [])].find((f) => f.name === name);
    if (file && (file.encoding || (file.type === BINARY_TYPE && file.text === ''))) {
        // Bytes compared as a text.
        return new TextDecoder().decode(fromBase64(file.encoding ? file.text : file.data));
    }
    return file?.text ?? null;
};

/**
 * Whether the assertions of a test alone say if it passed (test code without an expected output).
 *
 * @param {Object} config question config
 * @param {Object} tc test case
 * @returns {boolean}
 */
const assertsOnly = (config, tc) => isUnitTest(config.lang, tc.code) && tc.expected.trim() === '';

/**
 * Add the comparison of an expected and an actual text to a test item.
 *
 * @param {HTMLElement} item
 * @param {Object} config question config
 * @param {Object} texts
 * @param {string} texts.expected
 * @param {?string} texts.got null when there is no file
 * @param {string} [texts.stdin]
 * @param {string} [texts.title] heading of the comparison (the output file)
 * @param {string} [texts.missing] shown instead of the actual text when got is null
 */
const addComparison = async(item, config, {expected, got, stdin = '', title = '', missing = ''}) => {
    const differs = got === null ? null : firstDifference(expected, got, config.comparison);
    const {html, js} = await Templates.renderForPromise('qtype_codelab/testcompare', {
        title,
        stdin,
        expected: {lines: displayLines(expected, differs)},
        got: {lines: got === null ? [{text: missing, differs: true}] : displayLines(got, differs)},
    });
    const detail = document.createElement('div');
    item.append(detail);
    Templates.replaceNodeContents(detail, html, js);
};

/**
 * Add the comparison of a binary output file to a test item: the lines around the first different byte.
 *
 * @param {HTMLElement} item
 * @param {Object} tc test case
 * @param {{bytes: ?Uint8Array, large: boolean}} file see bytesAfter()
 * @param {?Object} compared see compareBytes(), null when there is no file to compare
 * @param {Object<string, string>} s strings
 */
const addByteComparison = async(item, tc, file, compared, s) => {
    const missing = (file.large ? s.filetoolarge : s.outfilemissing).replace('{$a}', tc.outfile);
    const {expected} = compared || compareBytes(tc.outexpected, new Uint8Array(0));
    const {html, js} = await Templates.renderForPromise('qtype_codelab/testcompare', {
        title: s.outfilename.replace('{$a}', tc.outfile),
        expected: {lines: expected},
        got: {lines: compared ? compared.got : [{text: missing, differs: true}]},
        note: compared ? s.bytediffers.replace('{$a->at}', compared.at).replace('{$a->got}', compared.sizes.got)
            .replace('{$a->expected}', compared.sizes.expected) : '',
    });
    const detail = document.createElement('div');
    item.append(detail);
    Templates.replaceNodeContents(detail, html, js);
};

/**
 * The output file of a test, as text by the comparison of the question or byte by byte.
 *
 * @param {Object} result run result
 * @param {Object} config question config
 * @param {Object} tc test case
 * @param {Object<string, string>} s strings
 * @returns {{wrote: boolean, showFile: function(HTMLElement): Promise}} whether it is right (also when the test has no
 *     file); showFile adds what differs to a test item
 */
const checkFile = (result, config, tc, s) => {
    if (!tc.outfile) {
        return {wrote: true, showFile: () => Promise.resolve()};
    }
    if (tc.outbinary) {
        const file = bytesAfter(result, config.files, tc.outfile);
        const compared = file.bytes ? compareBytes(tc.outexpected, file.bytes) : null;
        return {wrote: compared?.at === null, showFile: (item) => addByteComparison(item, tc, file, compared, s)};
    }
    const got = fileAfter(result, config.files, tc.outfile);
    return {
        wrote: got !== null && matches(tc.outexpected, got, config.comparison, config.tolerance),
        showFile: (item) => addComparison(item, config, {expected: tc.outexpected, got,
            title: s.outfilename.replace('{$a}', tc.outfile), missing: s.outfilemissing.replace('{$a}', tc.outfile)}),
    };
};

/**
 * Whether the output of a test is right by the comparison of the question; the assertions of a test passed when it ended.
 *
 * @param {Object} config question config
 * @param {Object} tc test case
 * @param {Object} result run result
 * @returns {boolean}
 */
const outputRight = (config, tc, result) => assertsOnly(config, tc)
    || matches(tc.expected, result.stdout, config.comparison, config.tolerance);

/**
 * Render one test result item in "Run the tests".
 *
 * @param {Object} args
 * @param {number} args.i 0-based test index
 * @param {Object} args.tc test case
 * @param {Object} args.result run result
 * @param {boolean} args.unitFail true when a unit-test assertion failed
 * @param {Object} args.config question config
 * @param {Object<string, string>} args.s strings
 * @param {{percent: number, message: string}} [args.verdict] of the checker script, instead of the comparison
 * @returns {Promise<{item: HTMLLIElement, ok: boolean}>}
 */
const renderTestItem = async({i, tc, result, unitFail, config, s, verdict}) => {
    const printed = !unitFail && (verdict ? verdict.percent === 100 : outputRight(config, tc, result));
    const {wrote, showFile} = checkFile(result, config, tc, s);
    const same = printed && wrote;
    const time = typeof result.time === 'number' ? result.time : null;
    const memory = typeof result.memory === 'number' && result.memory > 0 ? result.memory : null;
    const slow = tooSlow(time, config.timelimit);
    const ok = same && !slow;
    const item = document.createElement('li');
    item.className = ok ? 'text-success' : 'text-danger';
    item.textContent = (ok ? s.testpassed : s.testfailed).replace('{$a}', i + 1) + formatStats(time, memory, s);
    if (verdict) {
        partial(item, {verdict, right: wrote && !slow, label: s.testpartial.replace('{$a->number}', i + 1)
            .replace('{$a->percent}', verdict.percent) + formatStats(time, memory, s)});
    }
    if (slow) {
        const detail = document.createElement('div');
        detail.textContent = s.tooslow.replace('{$a->time}', seconds(time))
            .replace('{$a->limit}', String(config.timelimit));
        item.append(detail);
    }
    if (unitFail) {
        const detail = document.createElement('pre');
        detail.className = 'mb-1 small text-danger';
        detail.textContent = (result.stderr || '').trim();
        item.append(detail);
    } else {
        if (!printed) {
            await addComparison(item, config, {stdin: tc.stdin, expected: tc.expected, got: result.stdout});
        }
        if (!wrote) {
            await showFile(item);
        }
    }
    return {item, ok};
};

/**
 * Optional Tables & ER diagram button and panel for MySQL questions.
 *
 * @param {Object} config
 * @param {Object<string, string>} s
 * @param {Object} parts
 * @param {Object} parts.editor
 * @param {function(): string} parts.getMain
 * @returns {{tablesButton: ?HTMLButtonElement, schemaPanel: ?HTMLElement}}
 */
const setupSqlSchema = (config, s, {editor, getMain}) => {
    // SQL, and C# whose program has a database: then the tables are those of the question, not of the answer.
    const sql = config.lang === 'mysql';
    if (!sql && !config.dbsetup) {
        return {tablesButton: null, schemaPanel: null};
    }
    const tablesButton = button(s.sqlschema, 'btn-secondary');
    const schemaPanel = document.createElement('div');
    schemaPanel.className = 'tiny_codelab-sqlschema mt-2';
    schemaPanel.hidden = true;
    tablesButton.setAttribute('aria-expanded', 'false');
    let controller = null;
    tablesButton.addEventListener('click', async() => {
        if (!schemaPanel.hidden) {
            schemaPanel.hidden = true;
            tablesButton.setAttribute('aria-expanded', 'false');
            return;
        }
        schemaPanel.hidden = false;
        tablesButton.setAttribute('aria-expanded', 'true');
        if (!controller) {
            controller = await mountSqlSchemaPanel(schemaPanel, {
                setup: (sql ? config.prefix : config.dbsetup) || '',
                ...(sql ? {getCode: getMain, editor} : {}),
                editable: sql && !config.readonly,
                storageKey: `q_${config.questionid || ''}`,
            });
        } else {
            controller.refresh();
        }
    });
    return {tablesButton, schemaPanel};
};

/**
 * The review of a long answer: one button closes all the blocks (functions, loops) so that the structure shows,
 * and opens them again.
 *
 * @param {HTMLElement} host
 * @param {Object} editor
 * @param {string} answer
 * @param {Object<string, string>} s
 */
const setupFoldButton = (host, editor, answer, s) => {
    if (typeof editor.foldAll !== 'function' || answer.split('\n').length < MIN_LINES_TO_FOLD) {
        return;
    }
    const toggle = button(s.collapseall, 'btn-outline-secondary');
    toggle.classList.add('mt-2');
    toggle.setAttribute('aria-pressed', 'false');
    let closed = false;
    toggle.addEventListener('click', async() => {
        closed = !closed;
        await (closed ? editor.foldAll() : editor.unfoldAll());
        toggle.textContent = closed ? s.expandall : s.collapseall;
        toggle.setAttribute('aria-pressed', String(closed));
    });
    host.after(toggle);
};

/**
 * In review mode when Moodle allows showing the right answer, offer a side-by-side Monaco diff against the model solution.
 *
 * @param {HTMLElement} host
 * @param {string} answer
 * @param {Object} config
 * @param {Object<string, string>} s
 */
const setupSolutionDiff = (host, answer, config, s) => {
    if (!config.readonly || !config.solution) {
        return;
    }
    const bar = document.createElement('div');
    bar.className = 'qtype_codelab-diffbar mt-2';
    const toggle = button(s.comparesolution, 'btn-outline-secondary');
    toggle.setAttribute('aria-expanded', 'false');
    const box = document.createElement('div');
    box.className = 'qtype_codelab-diff border rounded mt-2';
    box.hidden = true;
    bar.append(toggle, box);
    host.after(bar);
    let diff = null;
    toggle.addEventListener('click', async() => {
        if (!box.hidden) {
            box.hidden = true;
            toggle.textContent = s.comparesolution;
            toggle.setAttribute('aria-expanded', 'false');
            return;
        }
        box.hidden = false;
        toggle.textContent = s.hidediff;
        toggle.setAttribute('aria-expanded', 'true');
        if (!diff) {
            diff = await createDiffEditor(box, {
                original: answer,
                modified: config.solution,
                lang: editorLanguage(config.lang),
                label: s.comparesolution,
            });
        }
    });
};

/**
 * Block pasting and dropping text into the editor, and say why. A deterrent for tests in a quiz: it cannot stop a
 * student who turns scripts off, and typing, undo and moving lines inside the editor still work.
 *
 * @param {HTMLElement} host the element of the editor
 * @param {string} message what the student sees when a paste is blocked
 * @param {boolean} [enabled] the question blocks pasting
 */
export const blockPasting = (host, message, enabled = true) => {
    if (!enabled) {
        return;
    }
    const notice = document.createElement('div');
    notice.className = 'qtype_codelab-nopaste text-muted small mt-1';
    notice.setAttribute('role', 'status');
    host.after(notice);
    const block = (e) => {
        e.preventDefault();
        e.stopImmediatePropagation();
        notice.textContent = message;
    };
    // The editor lives in a frame of the same origin (tiny_codelab): its events do not reach the host, so the
    // listeners go on the document of the frame; the capture phase comes before the handlers of the editor.
    const frame = host.querySelector('iframe');
    const target = frame?.contentDocument ?? host;
    ['paste', 'drop'].forEach((type) => target.addEventListener(type, block, true));
    target.addEventListener('dragover', (e) => e.preventDefault(), true);
};

/**
 * The component that holds a string of the attempt: the tests and the paste notice are of this plugin, the rest of the
 * editor of tiny_codelab.
 *
 * @param {string} key
 * @returns {string}
 */
const stringComponent = (key) => (key.startsWith('test') || key.startsWith('outfile') || key.startsWith('notes_')
    || ['runtests', 'tooslow', 'bytediffers', 'nopastenotice', 'findbug_legend', 'lockframe_locked', 'collapseall', 'expandall']
        .includes(key)
    ? 'qtype_codelab' : 'tiny_codelab');

/**
 * The code before and after shown as locked lines around the answer: not for SQL, Parsons, Find the bug, questions with
 * files and the review. The given code of a question with blanks is locked in every case.
 *
 * @param {Object} config of init()
 * @param {string} answer code of the student
 * @param {boolean} parsons a Parsons problem
 * @returns {?Object} framed() or null
 */
const frameOf = (config, answer, parsons) => {
    const usable = config.lockframe && !config.readonly && !parsons && !config.findbug && !config.files?.length
        && config.lang !== 'mysql' && (config.prefix || config.suffix);
    const [prefix, suffix] = usable ? [config.prefix || '', config.suffix || ''] : ['', ''];
    if (config.blanks) {
        // Fill in the blanks: the given code is locked too. Null when it was changed: the program is shown as it is.
        const frame = blanksFrame(config.blanks.parts, answer, config.blanks.counts, prefix, suffix);
        return frame && {...frame, blanks: {...config.blanks, prefix, suffix}};
    }
    return usable ? framed(prefix, answer, suffix) : null;
};

/**
 * The options of the editor for the frame of locked lines (the plain answer without one).
 *
 * @param {?Object} frame of frameOf()
 * @param {string} answer
 * @param {string} label
 * @returns {Object}
 */
const frameOptions = (frame, answer, label) => (frame
    ? {value: frame.value, lockedRanges: frame.ranges, lockedLabel: label, lockedGaps: Boolean(frame.blanks)}
    : {value: answer});

/**
 * The editor as the page sees it: with the frame hidden, so that only the code of the student is read and written.
 *
 * @param {Object} editor
 * @param {?Object} frame of frameOf()
 * @param {Object} config of init()
 * @returns {Object}
 */
const withFrame = (editor, frame, config) => {
    if (frame?.blanks) {
        return wrapBlanks(editor, {...frame.blanks, field: document.getElementById(frame.blanks.field)});
    }
    return frame ? wrapFrame(editor, config.prefix || '', config.suffix || '') : editor;
};

/**
 * Find the bug with lines the teacher locked because they are not the bug: the options of the editor for them.
 *
 * @param {Object} config of init()
 * @param {string} answer code of the student
 * @param {string} label
 * @returns {Object}
 */
const safeOptions = (config, answer, label) => {
    const safe = config.findbug?.safe;
    if (!safe?.length || config.readonly) {
        return {};
    }
    const ranges = safeRanges(config.findbug.template, answer, safe);
    return ranges.length ? {lockedRanges: ranges, lockedLabel: label} : {};
};

/**
 * The notes of the teacher under the lines of the answer (review); redrawing them keeps the note of Find the bug.
 *
 * @param {HTMLElement} host the box of the editor
 * @param {Object} editor the editor
 * @param {Object} config the configuration of the attempt
 * @param {Object<string, string>} s strings
 */
const teacherNotes = (host, editor, config, s) => {
    if (config.notes) {
        mountNotes(host, editor, config.notes, s, () => config.findbug && showNote(editor, config.findbug));
    }
};

/**
 * The field for the command line arguments of Run (a question whose tests have them), one argument per line.
 *
 * @param {Object} config
 * @param {string} label
 * @returns {{argsLabel: HTMLElement, argsField: HTMLTextAreaElement, getArgs: function(): string[]}}
 */
const argsControls = (config, label) => {
    const argsLabel = document.createElement('label');
    argsLabel.textContent = label;
    argsLabel.htmlFor = `${config.textareaid}_args`;
    // The class d-block would show the hidden label.
    argsLabel.className = `form-label mb-1${config.hasargs ? ' d-block' : ''}`;
    const argsField = document.createElement('textarea');
    argsField.id = `${config.textareaid}_args`;
    argsField.className = 'form-control font-monospace mb-2';
    argsField.rows = 2;
    argsField.spellcheck = false;
    argsField.value = config.args || '';
    argsLabel.hidden = argsField.hidden = !config.hasargs;
    return {argsLabel, argsField, getArgs: () => (config.hasargs ? argsFromText(argsField.value) : [])};
};

export const init = async(config) => {
    const modes = runModes(config);
    const textarea = document.getElementById(config.textareaid);
    if (!textarea) {
        return;
    }
    const keys = ['findbug_legend', 'lockframe_locked', 'run', 'input', 'args', 'output', 'runtests', 'testpassed', 'testfailed',
        'testpartial',
        'testsof', 'testtime', 'testtimemem', 'tooslow', 'editorlabel', 'step', 'stop', 'fullscreen', 'exitfullscreen',
        'filescount', 'sqlschema', 'comparesolution', 'hidediff', 'collapseall', 'expandall',
        'nopastenotice', 'outfilename', 'outfilemissing', 'bytediffers', 'filetoolarge',
        'notes_title', 'notes_line', 'notes_text', 'notes_save',
        'notes_remove'];
    const values = await getStrings(keys.map((key) => ({key, component: stringComponent(key)})));
    const s = Object.fromEntries(keys.map((key, i) => [key, values[i]]));

    const host = document.createElement('div');
    host.className = 'qtype_codelab-editor border rounded';
    textarea.after(host);
    const parsons = Array.isArray(config.parsons) ? await parsonsBox(config, textarea, host) : null;

    const frame = frameOf(config, textarea.value, Boolean(parsons));
    let editor;
    // Set when the button of the tests is there.
    let runOnly = () => null;
    try {
        editor = await createEditor(host, {
            ...frameOptions(frame, textarea.value, s.lockframe_locked),
            ...safeOptions(config, textarea.value, s.lockframe_locked),
            lang: editorLanguage(config.lang),
            // A Parsons problem is answered with the lines: the editor shows the program they make.
            readOnly: config.readonly || Boolean(parsons),
            noassist: config.noassist,
            // The review shows the whole answer without empty space; the attempt leaves room to write.
            minLines: config.readonly ? 3 : 12,
            maxLines: 40,
            label: s.editorlabel,
            pyodide: config.readonly ? '' : config.pyodide,
            // SQL: the tables of the hidden prefix for the typing help (tiny_codelab 1.37).
            sqlSetup: () => config.prefix || '',
            // Breakpoints where Step exists: Python in the browser, C and C++ on the interactive server.
            breakpoints: !config.readonly && modes.steps,
            // Find the bug: a click left of the line numbers marks the line with the bug (qtype_codelab/findbug).
            markLine: Boolean(config.findbug),
            markLabel: s.findbug_legend,
            // Links above the functions that the tests call: run only those tests (qtype_codelab/functionlens).
            lens: testLens(config, s.runtests, (indexes) => runOnly(indexes)),
        });
    } catch (e) {
        host.remove();
        return;
    }
    textarea.hidden = true;
    editor = withFrame(editor, frame, config);
    bindFindBug(editor, config);
    const {questionFiles, tabs, getMain} = setupFileTabs({host, editor, config, textarea, parsons, s});
    // The teacher in a quiz (review, preview, grading): the answers of the class and their analysis.
    if (config.classwork) {
        addClassWork(host, config.classwork);
    }
    teacherNotes(host, editor, config, s);
    if (config.readonly) {
        setupFoldButton(host, editor, textarea.value, s);
        setupSolutionDiff(host, textarea.value, config, s);
        return;
    }
    blockPasting(host, s.nopastenotice, config.nopaste);

    const tools = document.createElement('div');
    tools.className = 'qtype_codelab-tools mt-2';
    const stdinLabel = document.createElement('label');
    stdinLabel.textContent = s.input;
    stdinLabel.htmlFor = `${config.textareaid}_stdin`;
    stdinLabel.className = 'form-label mb-1 d-block';
    const stdin = document.createElement('textarea');
    stdin.id = `${config.textareaid}_stdin`;
    stdin.className = 'form-control font-monospace mb-2';
    stdin.rows = 2;
    stdin.spellcheck = false;
    // The command line arguments of Run (a question whose tests have them), one per line.
    const {argsLabel, argsField, getArgs} = argsControls(config, s.args);
    const runButton = button(s.run, 'btn-secondary');
    // Python runs in the browser when it can: input() asks while the program runs, Step goes line by line.
    const browser = modes.browser;
    // C, C++, Java and C# run on the interactive server when the site has one (C and C++ also step by step there);
    // the tests and the grade stay on Jobe.
    const remote = modes.remote;
    const steps = modes.steps;
    const stepButton = steps ? button(s.step, 'btn-secondary') : null;
    const stopButton = browser || remote ? button(s.stop, 'btn-danger') : null;
    const testsButton = config.tests.length ? button(s.runtests, 'btn-secondary') : null;
    const {tablesButton, schemaPanel} = setupSqlSchema(config, s, {editor, getMain});
    const panel = document.createElement('div');
    panel.className = 'tiny_codelab-console mt-2';
    // A scrolling region reachable by the keyboard, not live: the end of a run is read in a live region next to it
    // (tiny_codelab/announce), instead of every line while it is written.
    panel.setAttribute('role', 'region');
    panel.tabIndex = 0;
    panel.setAttribute('aria-label', s.output);
    panel.hidden = true;
    // SQL and HTML/CSS/JS read no input (the class d-block would show the hidden label).
    stdinLabel.hidden = stdin.hidden = !readsInput(config.lang);
    stdinLabel.classList.toggle('d-block', !stdinLabel.hidden);
    tools.append(stdinLabel, stdin, argsLabel, argsField, runButton);
    [stepButton, stopButton, testsButton, tablesButton].filter(Boolean).forEach((b) => tools.append(b));
    const vars = document.createElement('div');
    vars.className = 'tiny_codelab-vars mt-2';
    vars.hidden = true;
    tools.append(panel, vars);
    if (schemaPanel) {
        tools.append(schemaPanel);
    }
    host.after(tools);
    // AI explanations of a compiler message or an error, when the question allows them (tiny_codelab 1.19).
    if (config.aihints) {
        watchErrors(panel, {contextid: config.contextid, lang: () => config.lang, code: () => code(),
            questionid: config.questionid});
    }
    // Optional Lab Tutor character (local_labtutor), only when the teacher opted in via aihints.
    addTutor(host, panel, config, code);
    // The editor, its buttons and the console on the whole screen (the block of the answer).
    tools.insertBefore(fullscreenButton({root: host.parentElement, editor, label: s.fullscreen,
        exitLabel: s.exitfullscreen}), panel);

    const code = () => program(config.prefix, getMain(), config.suffix);
    const busy = (value) => {
        runButton.disabled = value;
        if (testsButton) {
            testsButton.disabled = value;
        }
    };

    // How the answer is written, for the timeline of the review (qtype_codelab/history), when the question records it.
    record({fieldid: config.history, read: getMain, editor, runs: [runButton, testsButton]});

    // Explanations of Python, Java and C# errors under the console (tiny_codelab/errorhint): not in questions without
    // typing help (noassist), where the student shows what they know.
    const errorHints = !config.noassist;
    const hintOptions = {lang: config.lang, errorHints};

    // Python in the browser or the interactive server: the same Run, Step and Stop.
    let session = null;
    if (browser || remote) {
        stopButton.hidden = true;
        const options = {
            editor,
            panel,
            vars,
            files: () => questionFiles,
            compiler: () => config.compiler || '',
            std: () => config.std || '',
            // As Run on the server: the call of the first test with test code, after the student's lines.
            program: () => testProgram(config.lang, code(), config.tests.find((tc) => tc.code)?.code || ''),
            offset: prefixLines(config.prefix),
            args: getArgs,
            errorHints,
            onState: (state) => {
                busy(state !== 'idle');
                runButton.disabled = state === 'running';
                if (stepButton) {
                    stepButton.disabled = state === 'running';
                }
                stopButton.hidden = state === 'idle';
            },
        };
        if (config.lang === 'mysql') {
            // SQL: the code before (tables and data) runs first without showing its output; Run shows the answer.
            options.setup = () => config.prefix;
            options.program = () => testProgram(config.lang, program('', getMain(), config.suffix),
                config.tests.find((tc) => tc.code)?.code || '');
            options.offset = 0;
        } else {
            // C# with a database: its tables and data (tiny_codelab 1.63).
            options.setup = () => runSetup(config);
        }
        session = browser
            ? new PythonSession({base: config.pyodide, ...options})
            : new RemoteSession({lang: config.lang, contextid: config.contextid, ...options});
        stepButton?.addEventListener('click', () => {
            if (session.state === 'paused') {
                session.step();
            } else if (session.state === 'idle') {
                tabs?.select(0);
                session.start(true, stdin.value);
            }
        });
        stopButton.addEventListener('click', () => session.stop());
    }

    runButton.addEventListener('click', async() => {
        if (config.lang === 'web') {
            // HTML/CSS/JS: Run shows the page (the Web Lab of tiny_codelab); the tests run it in jsdom on the server.
            vars.hidden = true;
            const offset = prefixLines(config.prefix);
            editor.highlightLine(null);
            await showWebPreview(panel, code(), questionFiles, {
                onLine: (file, line) => {
                    if (file === 'index.html' && line > offset) {
                        editor.highlightLine(line - offset);
                        editor.focus();
                    }
                },
            });
            return;
        }
        if (session) {
            if (session.state === 'paused') {
                session.resume();
            } else if (session.state === 'idle') {
                vars.hidden = true;
                await session.start(false, stdin.value);
            }
            return;
        }
        busy(true);
        await showRunning(panel);
        try {
            // A question with function tests has no main of its own: Run calls the function as the first test does.
            const first = config.tests.find((tc) => tc.code)?.code || '';
            await showResult(panel, await run(config.lang, testProgram(config.lang, code(), first), stdin.value,
                config.contextid, questionFiles, config.compiler || '', config.std || '', getArgs(),
                runSetup(config)), hintOptions);
        } catch (e) {
            await showError(panel, e);
        } finally {
            busy(false);
        }
    });

    // The tests of the next click: all, or those of a link above a function, which clicks the button (so that it does
    // nothing while a program runs, and the timeline records it).
    let chosen = null;
    runOnly = (indexes) => {
        chosen = indexes;
        testsButton?.click();
        chosen = null;
    };
    testsButton?.addEventListener('click', async() => {
        const indexes = chosen || config.tests.map((tc, i) => i);
        const tests = indexes.map((i) => config.tests[i]);
        busy(true);
        vars.hidden = true;
        await showRunning(panel);
        try {
            const list = document.createElement('ul');
            list.className = 'list-unstyled mb-0';
            let passed = 0;
            const answer = code();
            const isAssertFail = (result) => result.status === 'runtime' && /FAIL:/.test(result.stderr || '');
            // Up to three tests at the same time; the first result that is not a normal end (a compilation error, the
            // rate limit, a server problem) stops the tests that have not started, and is shown once.
            const results = await runPool(tests,
                (tc) => run(config.lang, testProgram(config.lang, answer, tc.code), tc.stdin, config.contextid,
                    questionFiles, config.compiler || '', config.std || '', argsFromText(tc.args), tc.setup || ''),
                PARALLEL_TESTS, (result) => result.status !== 'ok' && !isAssertFail(result));
            const verdicts = await checkOutputs(config.checker, tests.map((tc, at) => ({
                test: indexes[at], result: results[at],
                asserts: assertsOnly(config, tc),
            })), isAssertFail);
            for (const [at, tc] of tests.entries()) {
                const result = results[at];
                const unitFail = isAssertFail(result);
                if (result.status !== 'ok' && !unitFail) {
                    // A compilation error or a server problem: show it as a normal run.
                    await showResult(panel, result, hintOptions);
                    return;
                }
                const {item, ok} = await renderTestItem({i: indexes[at], tc, result, unitFail, config, s,
                    verdict: verdicts.get(indexes[at])});
                passed += ok ? 1 : 0;
                list.append(item);
            }
            panel.replaceChildren();
            const summary = document.createElement('div');
            summary.className = 'tiny_codelab-console-status' + (passed === tests.length ? ' tiny_codelab-status-ok' : '');
            summary.textContent = s.testsof.replace('{$a->passed}', passed).replace('{$a->total}', tests.length);
            panel.append(summary, list);
            const region = liveRegion(panel);
            if (region) {
                region.textContent = summary.textContent;
            }
            await showQuality(config.quality, getMain(), panel);
        } catch (e) {
            await showError(panel, e);
        } finally {
            busy(false);
        }
    });
};

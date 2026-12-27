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
/**
 * Fill in the blanks (qtype_codelab/blanks): the places of an answer, the locked lines and the editor of the program.

/**
 * Links above functions (qtype_codelab/functionlens): which definitions belong to which tests.
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {calledNames, functionTests, testLens} from '../../amd/src/functionlens.js';

const found = (lang, code, ...codes) => functionTests(lang, code, codes.map((c) => ({code: c})))
    .map(({line, tests}) => [line, ...tests]);

test('names a test calls, without texts, comments and statements', () => {
    assert.deepEqual([...calledNames('c', 'if (add(1, 2) == 3) { printf("sub(1)"); } // mul(2)')], ['add', 'printf']);
    assert.deepEqual([...calledNames('python', "assert_eq(add(1), 'x(1)')  # y(1)")], ['assert_eq', 'add']);
});

test('Python: functions, methods and classes', () => {
    const code = 'def add(a, b):\n    return a + b\n\nclass Stack:\n    def push(self, x):\n        add(1, 2)\n\n# def sub(x):\nasync def sub(x):\n    pass';
    assert.deepEqual(found('python', code, 'assert_eq(add(1, 2), 3)', 's = Stack()\ns.push(1)', 'print(add(3, 4), sub(1))'),
        [[1, 0, 2], [4, 1], [5, 1], [9, 2]]);
    assert.deepEqual(found('python', 'def adder(a):\n    pass', 'add(1)'), []);
    assert.deepEqual(found('python', '"""\ndef add(a):\n"""\nx = 1', 'add(1)'), []);
});

test('C: a definition, not a prototype or a call', () => {
    const code = 'int add(int a, int b);\n\nint twice(int a) {\n    return add(a, a);\n}\nint add(int a, int b)\n{\n    return a + b;\n}\n' +
        'char *name(void) { return 0; }\nint main(void) {\n    int x = add(1, 2);\n    add(1, 2);\n}';
    assert.deepEqual(found('c', code, 'ASSERT_EQ(add(1, 2), 3);', 'ASSERT_EQ(twice(2), 4);', 'puts(name());'),
        [[3, 1], [6, 0], [10, 2]]);
});

test('C++: templates, methods outside the class and a const method', () => {
    const code = 'template <typename T>\nT biggest(const std::vector<T>& v) {\n    return v[0];\n}\nclass Stack {\n  public:\n' +
        '    int size() const { return n; }\n    void push(int x);\n    virtual int peek() = 0;\n};\nvoid Stack::push(int x) {\n}\nclass Queue;';
    assert.deepEqual(found('cpp', code, 'biggest<int>({1});', 'Stack s; s.push(1); s.size(); s.peek();', 'Stack(3); Queue(1);'),
        [[2, 0], [5, 2], [7, 1], [11, 1]]);
});

test('Java and C#: methods and classes', () => {
    const java = 'public class Main {\n    @Override public static <T> List<T> copy(List<T> a) throws Exception {\n        return copy(a);\n    }\n' +
        '    static int[] add(int a,\n            int b) {\n        return null;\n    }\n}\nclass Node { Node(int v) { } }\ninterface A { int add(int a, int b); }';
    assert.deepEqual(found('java', java, 'assertEq(copy(x), y);', 'assertEq(add(1, 2)[0], new Node(3).v);'), [[2, 0], [5, 1], [10, 1]]);
    const cs = 'static class P {\n    public static int Twice(int x) => x * 2;\n    static T Id<T>(T x) where T : class {\n        return x;\n    }\n' +
        '    static void Go() {\n        Twice(2);\n    }\n}';
    assert.deepEqual(found('csharp', cs, 'AssertEq(Twice(2), 4);', 'AssertEq(Id("a"), "a");'), [[2, 0], [3, 1]]);
});

test('JavaScript and TypeScript: functions, arrows and methods', () => {
    const js = 'function add(a, b) {\n    return a + b;\n}\nconst twice = (x) => add(x, x);\nlet half = async x => x / 2;\nclass Stack {\n' +
        '    push(x) {\n        if (x) {\n            add(x, 1);\n        }\n    }\n}\nconst text = `\nfunction add(a) {`;\nconst total = add(1, 2);';
    assert.deepEqual(found('javascript', js, 'assertEq(add(1, 2), 3);', 'if (twice(2)) { half(2); }', 'new Stack().push(1);'),
        [[1, 0], [4, 1], [5, 1], [6, 2], [7, 2]]);
    const ts = 'export function add(a: number, b: number): number {\n    return a + b;\n}\nconst twice: (x: number) => number = (x: number): number => x * 2;\n' +
        'const id = <T>(x: T) => x;';
    assert.deepEqual(found('typescript', ts, 'assertEq(add(1, 2), 3);', 'assertEq(twice(2), 4);'),
        [[1, 0], [4, 1]]);
});

test('unfinished code gives no error', () => {
    for (const lang of ['c', 'cpp', 'java', 'csharp', 'javascript', 'typescript', 'python']) {
        for (const code of ['', 'int add(', 'int add(int a {', 'def add(', 'function add(a', '"', '/*', 'add']) {
            assert.ok(Array.isArray(found(lang, code, 'add(1)', '', 'add(')));
        }
    }
    assert.deepEqual(functionTests('c', 'int f(int a) {}', [{}, {code: null}]), []);
});

test('the lens: titles with the numbers of the tests, none in the review or without test code', () => {
    const calls = [];
    const config = {lang: 'python', tests: [{code: 'f(1)'}, {code: ''}, {code: 'f(2)'}]};
    const links = testLens(config, 'Run the tests', (tests) => calls.push(tests)).links(['x = 1', 'def f(a):', '    pass']);
    assert.deepEqual(links.map(({line, title}) => [line, title]), [[2, 'Run the tests: 1, 3']]);
    links[0].run();
    assert.deepEqual(calls, [[0, 2]]);
    assert.equal(testLens({...config, readonly: true}, 'x', () => null), null);
    assert.equal(testLens({lang: 'python', tests: [{code: ''}]}, 'x', () => null), null);
    assert.equal(testLens({lang: 'python'}, 'x', () => null), null);
});

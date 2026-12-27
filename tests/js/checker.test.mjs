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
 * Tests of the checker script: the code that calls it (classes/local/checker.php) is run by Python and Node, and the
 * functions of qtype_codelab/checker with a fake server.
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {mkdtempSync, readFileSync, rmSync, writeFileSync} from 'node:fs';
import {tmpdir} from 'node:os';
import {join} from 'node:path';
import {spawnSync} from 'node:child_process';

const read = (path) => readFileSync(new URL(path, import.meta.url), 'utf8').replaceAll('\r\n', '\n');
const php = read('../../classes/local/checker.php');
const harness = (name) => php.split(`<<<'${name}'\n`)[1].split(`\n${name}\n`)[0];

const source = read('../../amd/src/checker.js').replace(/^import .*;$/gm, 'const Ajax = globalThis.fakeAjax;');
let calls = [];
let answer = {error: '', verdicts: []};
globalThis.fakeAjax = {call: ([request]) => {
    calls.push(request);
    return [Promise.resolve(answer)];
}};
const {checkOutputs, exampleFor, EXAMPLES} =
    await import('data:text/javascript;base64,' + Buffer.from(source).toString('base64'));

const python = ['python3', 'python'].find((name) => spawnSync(name, ['-c', 'print(1)'], {encoding: 'utf8'}).stdout?.trim() === '1');
const LANGS = {
    python: {command: python, file: 'prog.py', harness: harness('PYTHON')},
    javascript: {command: process.execPath, file: 'prog.js', harness: harness('JAVASCRIPT')},
};

/** Run a script on cases as the server does. */
const check = (lang, code, cases) => {
    const dir = mkdtempSync(join(tmpdir(), 'checker-'));
    try {
        const lines = code.split('\n').length;
        const file = join(dir, LANGS[lang].file);
        writeFileSync(file, `${code}\n${LANGS[lang].harness.replace('__LINES__', lines)}`);
        const run = spawnSync(LANGS[lang].command, [file], {input: `MARK\n${JSON.stringify(cases)}\n`, encoding: 'utf8',
            env: {...process.env, PYTHONUTF8: '1'}});
        assert.match(run.stdout, /^MARK/, run.stderr);
        return JSON.parse(run.stdout.slice(4));
    } finally {
        rmSync(dir, {recursive: true});
    }
};
const one = {stdin: '3 1', actual: '1 3', expected: '1 3'};

const SCRIPTS = {
    python: {
        values: 'def check(stdin, actual, expected):\n    print("noise")\n' +
            '    return {"a": True, "b": False, "c": 0.5, "d": (0.25, "why"), "e": 9, "f": [1, None]}[actual]',
        wrong: 'def check(stdin, actual, expected):\n    return "yes"',
        raises: 'def check(stdin, actual, expected):\n    x = 1\n    return 1 / (x - 1)',
        exits: 'import sys\ndef check(stdin, actual, expected):\n    sys.exit(0)',
    },
    javascript: {
        values: 'function check(stdin, actual, expected) {\n    console.log("noise");\n' +
            '    return {a: true, b: false, c: 0.5, d: [0.25, "why"], e: 9, f: [1, null]}[actual];\n}',
        wrong: 'const check = () => "yes";',
        raises: 'function check(stdin, actual, expected) {\n    const x = null;\n    return x.length;\n}',
    },
};

for (const lang of Object.keys(LANGS)) {
    const options = {skip: LANGS[lang].command ? false : 'no Python here'};
    const scripts = SCRIPTS[lang];
    test(`${lang}: booleans, numbers and messages become verdicts`, options, () => {
        const cases = [...'abcdef'].map((actual) => ({...one, actual}));
        assert.deepEqual(check(lang, scripts.values, cases).verdicts, [
            {fraction: 1, message: ''}, {fraction: 0, message: ''}, {fraction: 0.5, message: ''},
            {fraction: 0.25, message: 'why'}, {fraction: 1, message: ''}, {fraction: 1, message: ''},
        ]);
    });
    test(`${lang}: a script that does not work says why and where`, options, () => {
        assert.match(check(lang, scripts.wrong, [one]).error, /TypeError.*check must return .*"?yes/i);
        assert.match(check(lang, scripts.raises, [one]).error, /^line 3: (ZeroDivision|Type)Error/);
        assert.match(check(lang, 'x = 1', []).error, /check\(stdin, actual, expected\) is missing/);
        if (scripts.exits) {
            assert.match(check(lang, scripts.exits, [one]).error, /^line 3: SystemExit/);
        }
        assert.deepEqual(check(lang, scripts.values, []), {verdicts: []});
    });
    test(`${lang}: the example of the form works`, options, () => {
        const cases = [one, {...one, actual: '1 4'}, {stdin: '', actual: '', expected: ''}];
        assert.deepEqual(check(lang, EXAMPLES[lang], cases).verdicts.map((v) => [v.fraction, v.message]),
            [[1, '2/2'], [0.5, '1/2'], [0, '0/0']]);
    });
}

test('checkOutputs() asks only about programs that ended, without assertions', async() => {
    const failed = (result) => result.status === 'runtime';
    const runs = [
        {test: 0, asserts: false, result: {status: 'ok', stdout: 'x'}},
        {test: 1, asserts: true, result: {status: 'ok', stdout: 'y'}},
        {test: 2, asserts: false, result: {status: 'runtime', stdout: 'z'}},
    ];
    answer = {error: '', verdicts: [{test: 0, percent: 50, message: 'm'}]};
    const verdicts = await checkOutputs({usageid: 4, slot: 2}, runs, failed);
    assert.deepEqual(verdicts.get(0), {percent: 50, message: 'm'});
    assert.deepEqual(calls[0].args, {usageid: 4, slot: 2, outputs: [{test: 0, output: 'x'}]});
    calls = [];
    assert.equal((await checkOutputs(null, runs, failed)).size, 0);
    assert.equal((await checkOutputs({usageid: 4, slot: 2}, [...runs, {test: 3, asserts: false}], failed)).size, 0);
    assert.equal(calls.length, 0);
    answer = {error: 'down', verdicts: []};
    await assert.rejects(checkOutputs({usageid: 4, slot: 2}, runs, failed), /down/);
});

test('exampleFor() never takes the place of the code of the teacher', () => {
    assert.equal(exampleFor(' \n', 'python'), EXAMPLES.python);
    assert.equal(exampleFor(EXAMPLES.python, 'javascript'), EXAMPLES.javascript);
    assert.equal(exampleFor(EXAMPLES.python, 'python'), null);
    assert.equal(exampleFor('def check(): pass', 'javascript'), null);
});

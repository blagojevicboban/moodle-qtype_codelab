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
 * Tests of qtype_codelab/history: line differences, the snapshots of the recorder and their limits.
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';

// The module imports core/str, which Node cannot load; the functions tested here do not use it.
const source = readFileSync(new URL('../../amd/src/history.js', import.meta.url), 'utf8').replace(/^import .*;$/gm, '');
const {lineDiff, applyDiff, replay, changedLines, diffLines, insertedChars, Recorder, LARGE, MAX_SNAPSHOTS, INTERVAL} =
    await import('data:text/javascript;base64,' + Buffer.from(source).toString('base64'));

test('line differences go there and back', () => {
    const cases = [
        ['a\nb\nc', 'a\nB\nc'],
        ['a\nb', 'a\nb\nc\nd'],
        ['x\ny\nz', 'z'],
        ['', 'int main() {\n}\n'],
        ['same', 'same'],
        ['a\na\na', 'a\na'],
    ];
    for (const [before, after] of cases) {
        assert.equal(applyDiff(before, lineDiff(before, after)), after, JSON.stringify([before, after]));
    }
    assert.equal(lineDiff('a', 'a'), null);
    assert.equal(insertedChars('abc', 'abXYc'), 2, 'typed');
    assert.equal(insertedChars('a<!-- x -->b', 'a<button>long text</button>b'), 24, 'a paste over a selection');
    assert.equal(insertedChars('abc', 'ac'), 0, 'deleted');
    assert.deepEqual(lineDiff('a\nb\nc', 'a\nX\nc'), [1, 1, ['X']]);
    assert.deepEqual([...changedLines('a\nb\nc', 'a\nX\nY\nc')], [1, 2]);
    assert.deepEqual(replay('a', [{d: [0, 1, ['b']]}, {d: null}, {d: [1, 0, ['c']]}]), ['b', 'b', 'b\nc']);
});

/**
 * A recorder on a fake field and clock.
 *
 * @param {string} start
 * @returns {{rec: Object, set: function(string): void, tick: function(number): void, list: function(): Array}}
 */
const recorder = (start) => {
    let code = start;
    let clock = 1000;
    const field = {value: ''};
    const rec = new Recorder({read: () => code, field, now: () => clock});
    return {rec, set: (value) => {
        const previous = code;
        code = value;
        rec.changed(value, previous);
    }, tick: (s) => {
        clock += s;
    }, list: () => JSON.parse(field.value || '[]')};
};

test('a snapshot every interval when the code changed, at once after a large insertion, and at events', () => {
    const {rec, set, tick, list} = recorder('int x;');
    set('int x = 1;');
    assert.equal(list().length, 0, 'no snapshot before the interval');
    tick(INTERVAL);
    set('int x = 12;');
    assert.equal(list().length, 1);
    assert.equal(list()[0].t, 1000 + INTERVAL);
    set('int x = 12;\n' + 'y'.repeat(LARGE + 1));
    assert.equal(list().length, 2);
    assert.equal(list()[1].ev, 'paste');
    assert.equal(list()[1].n, LARGE + 2);
    assert.equal(rec.snap(''), false, 'nothing changed: no snapshot');
    assert.equal(rec.snap('run'), true, 'Run is kept also without a change');
    assert.deepEqual(list()[2], {t: 1000 + INTERVAL, d: null, ev: 'run'});
    // The snapshots replay to the code.
    const texts = replay('int x;', list());
    assert.equal(texts[texts.length - 1], 'int x = 12;\n' + 'y'.repeat(LARGE + 1));
});

test('a full history joins the next snapshot into the last one, and still replays', () => {
    const {rec, list} = recorder('');
    let code = '';
    rec.read = () => code;
    for (let i = 0; i < MAX_SNAPSHOTS + 30; i++) {
        code += `line ${i}\n`;
        rec.snap(i % 50 === 0 ? 'run' : '');
    }
    assert.equal(list().length, MAX_SNAPSHOTS);
    const texts = replay('', list());
    assert.equal(texts[texts.length - 1], code);
});

test('diffLines shows removed and added lines between the shared ones', () => {
    const show = (a, b) => diffLines(a, b).map((r) => ({same: ' ', removed: '-', added: '+'}[r.type]) + r.text).join('|');
    assert.equal(show('a\nb\nc', 'a\nX\nc'), ' a|-b|+X| c');
    assert.equal(show('a\nb\nc\nd', 'a\nc\nd\ne'), ' a|-b| c| d|+e');
    assert.equal(show('', 'x'), '-|+x');
    assert.equal(show('same', 'same'), ' same');
    assert.equal(show('a\nb\nc\nd\ne', 'b\nX\nd'), '-a| b|-c|+X| d|-e');
});

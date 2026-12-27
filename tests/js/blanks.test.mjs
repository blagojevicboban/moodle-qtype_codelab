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
 * The cases of the places are shared with tests/local/blanks_test.php.
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import {blanksFrame, placeCounts, wrapBlanks, zonesOf} from '../../amd/src/blanks.js';

const cases = JSON.parse(readFileSync(new URL('../fixtures/blanks-cases.json', import.meta.url), 'utf8'));

for (const c of cases) {
    test(`places: ${c.name}`, () => {
        const zones = zonesOf(c.parts, c.answer, c.counts);
        assert.deepEqual(zones && zones.map((zone) => zone.join('\n')), c.zones);
    });
}

const PARTS = [['a {'], ['}', 'b {'], ['}']];

test('the given code is locked, with the code before and after joined to it', () => {
    const plain = blanksFrame(PARTS, 'a {\n1\n}\nb {\n\n}');
    assert.equal(plain.value, 'a {\n1\n}\nb {\n\n}');
    assert.deepEqual(plain.ranges, [{from: 1, to: 1}, {from: 3, to: 4}, {from: 6, to: 6}]);
    const framed = blanksFrame(PARTS, 'a {\n1\n}\nb {\n\n}', '', 'p\n', 's');
    assert.equal(framed.value, 'p\na {\n1\n}\nb {\n\n}\ns');
    assert.deepEqual(framed.ranges, [{from: 1, to: 2}, {from: 4, to: 5}, {from: 7, to: 8}]);
    assert.equal(blanksFrame(PARTS, 'other'), null);
});

test('a place without lines gets one', () => {
    assert.equal(blanksFrame(PARTS, 'a {\n}\nb {\n2\n}').value, 'a {\n\n}\nb {\n2\n}');
});

test('the number of lines in each place', () => {
    assert.deepEqual(placeCounts([{from: 1, to: 1}, {from: 4, to: 5}, {from: 7, to: 7}], 7), [2, 1]);
    assert.deepEqual(placeCounts([{from: 3, to: 3}], 5), [2, 2]);
    assert.deepEqual(placeCounts([], 4), [4]);
});

test('the wrapper gives the program and keeps the field of the places', () => {
    const start = blanksFrame(PARTS, 'a {\n1\n}\nb {\n2\n}', '', 'p', 's');
    const state = {value: start.value, ranges: start.ranges};
    const editor = {
        getValue: () => state.value,
        setValue: (value) => {
            state.value = value;
        },
        getLockedRanges: () => state.ranges,
        setLockedRanges: (ranges) => {
            state.ranges = ranges;
        },
        highlightLine: (line) => {
            state.line = line;
        },
        getBreakpoints: () => [1, 3],
    };
    const field = {value: ''};
    const wrapped = wrapBlanks(editor, {parts: PARTS, field, prefix: 'p', suffix: 's'});
    assert.equal(field.value, '1,1');
    assert.equal(wrapped.getValue(), 'a {\n1\n}\nb {\n2\n}');
    wrapped.highlightLine(2);
    assert.equal(state.line, 3);
    assert.deepEqual(wrapped.getBreakpoints(), [2]);
    // The student wrote a brace of their own; another file is shown and then the program again.
    state.value = 'p\na {\n}\n1\n}\nb {\n2\n}\ns';
    state.ranges = [{from: 1, to: 2}, {from: 5, to: 6}, {from: 8, to: 9}];
    const program = wrapped.getValue();
    assert.equal(field.value, '2,1');
    wrapped.setValue('data');
    assert.deepEqual(state.ranges, []);
    wrapped.getValue();
    assert.equal(field.value, '2,1');
    wrapped.setValue(program);
    assert.deepEqual(state.ranges, [{from: 1, to: 2}, {from: 5, to: 6}, {from: 8, to: 9}]);
});

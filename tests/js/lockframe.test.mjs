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
 * The frame of locked lines around the code of the student.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {framed, middle, wrapFrame} from '../../amd/src/lockframe.js';

test('prefix, code and suffix make the text and the locked lines', () => {
    const f = framed('#include <stdio.h>\nint main() {\n', 'puts("a");\nputs("b");\n', 'return 0;\n}\n');
    assert.equal(f.value, '#include <stdio.h>\nint main() {\nputs("a");\nputs("b");\nreturn 0;\n}');
    assert.deepEqual(f.ranges, [{from: 1, to: 2}, {from: 5, to: 6}]);
    assert.equal(f.offset, 2);
});

test('an empty answer still has one free line', () => {
    const f = framed('a', '', 'z');
    assert.equal(f.value, 'a\n\nz');
    assert.deepEqual(f.ranges, [{from: 1, to: 1}, {from: 3, to: 3}]);
});

test('only a suffix, only a prefix', () => {
    assert.deepEqual(framed('', 'x', 'end').ranges, [{from: 2, to: 2}]);
    assert.deepEqual(framed('top', 'x', '').ranges, [{from: 1, to: 1}]);
});

test('the code of the student is what is between the locked lines', () => {
    const f = framed('p1\np2', 'a\nb', 's1');
    assert.equal(middle(f.value, f.ranges, true, true), 'a\nb');
    // The student added a line at the end of their code: the suffix range moved down by one.
    assert.equal(middle('p1\np2\na\nb\nc\ns1', [{from: 1, to: 2}, {from: 6, to: 6}], true, true), 'a\nb\nc');
    // Everything of the student deleted.
    assert.equal(middle('p1\np2\ns1', [{from: 1, to: 2}, {from: 3, to: 3}], true, true), '');
    assert.equal(middle('x\ny', [], false, false), 'x\ny');
});

test('the wrapper hides the frame from the rest of the page', () => {
    const f = framed('p1\np2', 'a', 's1');
    const state = {value: f.value, ranges: f.ranges, hl: null, bps: [4]};
    const editor = {
        getValue: () => state.value,
        setValue: (v) => {
            state.value = v;
        },
        getLockedRanges: () => state.ranges,
        setLockedRanges: (r) => {
            state.ranges = r;
        },
        onChange: (cb) => cb(state.value),
        highlightLine: (l) => {
            state.hl = l;
        },
        getBreakpoints: () => state.bps,
        onBreakpointsChange: (cb) => cb([1, {line: 3, condition: 'x'}, 5]),
    };
    const w = wrapFrame(editor, 'p1\np2', 's1');
    assert.equal(w.getValue(), 'a');
    w.setValue('b\nc');
    assert.equal(state.value, 'p1\np2\nb\nc\ns1');
    assert.deepEqual(state.ranges, [{from: 1, to: 2}, {from: 5, to: 5}]);
    assert.equal(w.getValue(), 'b\nc');
    w.highlightLine(2);
    assert.equal(state.hl, 4);
    w.highlightLine(null);
    assert.equal(state.hl, null);
    assert.deepEqual(w.getBreakpoints(), [2]);
    let seen;
    w.onChange((v) => {
        seen = v;
    });
    assert.equal(seen, 'b\nc');
    let bps;
    w.onBreakpointsChange((l) => {
        bps = l;
    });
    assert.deepEqual(bps, [{line: 1, condition: 'x'}, 3]);
});

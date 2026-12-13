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
 * Find the bug: the mapping between the lines of the editor and the lines of the template.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {originalLines, templateLineOf, currentLineOf, splitLines, safeRanges} from '../../amd/src/findbug.js';

const template = [
    'nums = list(map(int, input().split()))',
    'best = nums[0]',
    'for x in nums[1:]:',
    '    if x < best:',
    '        best = x',
    'print(best)',
].join('\n');

test('the same program: every line is its own', () => {
    assert.deepEqual(originalLines(template, template), [1, 2, 3, 4, 5, 6]);
});

test('line ends and spaces at the end of lines do not matter', () => {
    assert.deepEqual(originalLines(template, template.replace(/\n/g, '  \r\n') + '\n\n'), [1, 2, 3, 4, 5, 6]);
    assert.deepEqual(splitLines('a  \r\nb\n\n'), ['a', 'b']);
});

test('a line added above moves the others down', () => {
    const now = '# read\n' + template;
    assert.deepEqual(originalLines(template, now), [0, 1, 2, 3, 4, 5, 6]);
    assert.equal(templateLineOf(template, now, 5), 4);
    assert.equal(currentLineOf(template, now, 4), 5);
});

test('a deleted line: the lines below move up and the deleted one has no line', () => {
    const now = template.split('\n').filter((l, i) => i !== 1).join('\n');
    assert.deepEqual(originalLines(template, now), [1, 3, 4, 5, 6]);
    assert.equal(currentLineOf(template, now, 2), 0);
});

test('a changed line keeps its line of the template', () => {
    const now = template.replace('if x < best:', 'if x > best:');
    assert.deepEqual(originalLines(template, now), [1, 2, 3, 4, 5, 6]);
    assert.equal(templateLineOf(template, now, 4), 4);
});

test('a changed line and a line added in the same place: the first takes the old line, the other is new', () => {
    const now = template.replace('best = nums[0]', 'best = nums[0]\nprint("start")');
    assert.deepEqual(originalLines(template, now), [1, 2, 0, 3, 4, 5, 6]);
});

test('a line rewritten into two: the first keeps the template line, the second is new', () => {
    const now = template.replace('        best = x', '        best = x\n        count = 1');
    assert.deepEqual(originalLines(template, now), [1, 2, 3, 4, 5, 0, 6]);
});

test('lines that repeat are matched in order', () => {
    const repeated = 'x = 1\ny = 2\nx = 1\nz = 3';
    const now = 'x = 1\ny = 2\nx = 1\nx = 1\nz = 3';
    const lines = originalLines(repeated, now);
    assert.equal(lines.length, 5);
    assert.equal(lines.filter((l) => l === 0).length, 1);
    assert.deepEqual(lines.filter((l) => l !== 0), [1, 2, 3, 4]);
});

test('an empty program, and a program that was emptied', () => {
    assert.deepEqual(originalLines(template, ''), []);
    assert.equal(currentLineOf(template, '', 1), 0);
    assert.deepEqual(originalLines('', 'a\nb'), [0, 0]);
});

test('very long programs are mapped by position', () => {
    const big = Array.from({length: 700}, (_, i) => `line ${i}`).join('\n');
    const lines = originalLines(big, big);
    assert.equal(lines[0], 1);
    assert.equal(lines[699], 700);
});

test('safe lines: the lines of the template that are not the bug are locked, in ranges', () => {
    assert.deepEqual(safeRanges(template, template, [1, 2, 6]), [{from: 1, to: 2}, {from: 6, to: 6}]);
    assert.deepEqual(safeRanges(template, template, []), []);
});

test('safe lines follow their lines when a line is added above, and a changed line is not locked', () => {
    const added = ['# new', ...template.split('\n')].join('\n');
    assert.deepEqual(safeRanges(template, added, [1, 2]), [{from: 2, to: 3}]);
    const changed = template.replace('best = nums[0]', 'best = 0');
    assert.deepEqual(safeRanges(template, changed, [1, 2, 3]), [{from: 1, to: 1}, {from: 3, to: 3}]);
});

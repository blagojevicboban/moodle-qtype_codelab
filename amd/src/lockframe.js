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
 * The code before and after the answer, shown as locked lines around it (the option "Show the code before and after"):
 * the editor shows prefix + the code of the student + suffix, the prefix and the suffix cannot be changed, and the
 * rest of the page sees only the code of the student, as without the option.
 *
 * @module     qtype_codelab/lockframe
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const lines = (text) => {
    const trimmed = (text || '').replace(/\r\n?/g, '\n').replace(/\n+$/, '');
    return trimmed === '' ? [] : trimmed.split('\n');
};

/**
 * The text of the editor and the locked lines for the code of the student.
 *
 * @param {string} prefix
 * @param {string} code code of the student
 * @param {string} suffix
 * @returns {{value: string, ranges: Array<{from: number, to: number}>, offset: number}} offset is the number of lines
 *     before the code of the student
 */
export const framed = (prefix, code, suffix) => {
    const before = lines(prefix);
    const after = lines(suffix);
    // At least one free line, so there is a place to write.
    const own = lines(code);
    if (!own.length) {
        own.push('');
    }
    const ranges = [];
    if (before.length) {
        ranges.push({from: 1, to: before.length});
    }
    if (after.length) {
        const from = before.length + own.length + 1;
        ranges.push({from, to: from + after.length - 1});
    }
    return {value: [...before, ...own, ...after].join('\n'), ranges, offset: before.length};
};

/**
 * The code of the student in the text of the editor.
 *
 * @param {string} value text of the editor
 * @param {Array<{from: number, to: number}>} ranges the locked lines now
 * @param {boolean} hasPrefix there is a locked part before the code
 * @param {boolean} hasSuffix there is a locked part after the code
 * @returns {string}
 */
export const middle = (value, ranges, hasPrefix, hasSuffix) => {
    const all = value.split('\n');
    const first = hasPrefix && ranges.length ? ranges[0].to : 0;
    const last = hasSuffix && ranges.length ? ranges[ranges.length - 1].from - 1 : all.length;
    return all.slice(first, Math.max(first, last)).join('\n');
};

/**
 * An editor that shows the frame and behaves as an editor of the code of the student only (getValue, setValue, onChange
 * and the line numbers of Step and of the breakpoints are the lines of the student's code plus the lines before it).
 *
 * @param {Object} editor the editor (tiny_codelab/monaco) made with the lockedRanges of framed()
 * @param {string} prefix
 * @param {string} suffix
 * @returns {Object}
 */
export const wrapFrame = (editor, prefix, suffix) => {
    const hasPrefix = lines(prefix).length > 0;
    const hasSuffix = lines(suffix).length > 0;
    const offset = () => (hasPrefix ? editor.getLockedRanges()[0].to : 0);
    const read = () => middle(editor.getValue(), editor.getLockedRanges(), hasPrefix, hasSuffix);
    const shift = (bp, by) => (typeof bp === 'number' ? bp + by : {...bp, line: bp.line + by});
    const own = (bp) => (typeof bp === 'number' ? bp : bp.line) > 0;
    return Object.assign(Object.create(editor), {
        getValue: read,
        setValue: (code) => {
            const frame = framed(prefix, code, suffix);
            editor.setValue(frame.value);
            editor.setLockedRanges(frame.ranges);
        },
        onChange: (callback) => editor.onChange(() => callback(read())),
        highlightLine: (line) => editor.highlightLine(line ? line + offset() : null),
        getBreakpoints: () => editor.getBreakpoints().map((bp) => shift(bp, -offset())).filter(own),
        onBreakpointsChange: (callback) => editor.onBreakpointsChange(
            (list) => callback(list.map((bp) => shift(bp, -offset())).filter(own))
        ),
    });
};

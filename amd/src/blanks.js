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
 * Fill in the blanks: the given code of the question is shown as locked lines and the student writes in the free places
 * between them. The answer is the whole program; a hidden field keeps the number of lines in each place, so that the
 * places are found again when a line of the student is the same as a given one. The same rules are in
 * classes/local/blanks.php.
 *
 * @module     qtype_codelab/blanks
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const lines = (text) => {
    const trimmed = (text || '').replace(/\r\n?/g, '\n').replace(/\n+$/, '');
    return trimmed === '' ? [] : trimmed.split('\n');
};

// Spaces at the end of a line do not count.
const partAt = (all, at, part) => at >= 0
    && part.every((line, i) => all[at + i] !== undefined && all[at + i].trimEnd() === line.trimEnd());

const byCounts = (all, parts, counts) => {
    if (counts.length !== parts.length - 1 || counts.some((n) => !(n >= 0))) {
        return null;
    }
    const zones = [];
    let at = 0;
    for (const [i, part] of parts.entries()) {
        if (!partAt(all, at, part)) {
            return null;
        }
        at += part.length;
        if (i < counts.length) {
            zones.push(all.slice(at, at + counts[i]));
            at += counts[i];
        }
    }
    return at === all.length ? zones : null;
};

const bySearch = (all, parts, min) => {
    const last = parts[parts.length - 1];
    const end = all.length - last.length;
    if (!partAt(all, 0, parts[0]) || !partAt(all, end, last)) {
        return null;
    }
    const zones = [];
    let at = parts[0].length;
    for (const part of parts.slice(1, -1)) {
        let found = at + min;
        while (found + part.length + min <= end && !partAt(all, found, part)) {
            found++;
        }
        if (found + part.length + min > end) {
            return null;
        }
        zones.push(all.slice(at, found));
        at = found + part.length;
    }
    if (at + min > end) {
        return null;
    }
    zones.push(all.slice(at, end));
    return zones;
};

/**
 * The lines of the student in each place.
 *
 * @param {Array<string[]>} parts the given code: before the first place, between the places and after the last one
 * @param {string} answer the whole program
 * @param {string} [counts] number of lines in each place ("2,1"), used when it fits
 * @returns {?Array<string[]>} null when the given code was changed
 */
export const zonesOf = (parts, answer, counts = '') => {
    let text = answer.replace(/\r\n?/g, '\n');
    if (parts[parts.length - 1].length) {
        text = text.replace(/\n+$/, '');
    }
    const all = text.split('\n');
    const numbers = counts ? counts.split(',').map(Number) : [];
    return (numbers.length ? byCounts(all, parts, numbers) : null) ?? bySearch(all, parts, 1) ?? bySearch(all, parts, 0);
};

/**
 * The text of the editor and its locked lines.
 *
 * @param {Array<string[]>} parts
 * @param {string} answer the whole program
 * @param {string} [counts]
 * @param {string} [prefix] code shown before the program (the option lockframe)
 * @param {string} [suffix] code shown after it
 * @returns {?{value: string, ranges: Array<{from: number, to: number}>}} null when the given code was changed
 */
export const blanksFrame = (parts, answer, counts = '', prefix = '', suffix = '') => {
    const zones = zonesOf(parts, answer, counts);
    if (!zones) {
        return null;
    }
    const given = parts.map((part) => [...part]);
    given[0].unshift(...lines(prefix));
    given[given.length - 1].push(...lines(suffix));
    const out = [];
    const ranges = [];
    given.forEach((part, i) => {
        if (part.length) {
            ranges.push({from: out.length + 1, to: out.length + part.length});
        }
        out.push(...part);
        if (i < zones.length) {
            // At least one free line, so there is a place to write.
            out.push(...(zones[i].length ? zones[i] : ['']));
        }
    });
    return {value: out.join('\n'), ranges};
};

/**
 * The number of lines in each place of the editor now.
 *
 * @param {Array<{from: number, to: number}>} ranges the locked lines
 * @param {number} count number of lines in the editor
 * @returns {number[]}
 */
export const placeCounts = (ranges, count) => {
    const ends = [0, ...ranges.map((range) => range.to)];
    return [...ranges.map((range) => range.from), count + 1].map((from, i) => from - ends[i] - 1).filter((n) => n > 0);
};

/**
 * An editor of the whole program (without the code shown before and after it) that keeps the hidden field of the places.
 *
 * @param {Object} editor the editor (tiny_codelab/monaco) made with the ranges of blanksFrame() and lockedGaps
 * @param {Object} options
 * @param {Array<string[]>} options.parts
 * @param {string} [options.counts]
 * @param {?HTMLInputElement} [options.field] the hidden field
 * @param {string} [options.prefix]
 * @param {string} [options.suffix]
 * @returns {Object}
 */
export const wrapBlanks = (editor, {parts, counts = '', field = null, prefix = '', suffix = ''}) => {
    const offset = lines(prefix).length;
    const after = lines(suffix).length;
    const locked = parts.filter((part, i) => part.length || (i === 0 && offset)
        || (i === parts.length - 1 && after)).length;
    let known = counts;
    const read = () => {
        const all = editor.getValue().split('\n');
        const ranges = editor.getLockedRanges();
        const now = placeCounts(ranges, all.length);
        // Another file of the question may be in the editor: it has no locked lines and no places.
        if (ranges.length === locked && now.length === parts.length - 1) {
            known = now.join(',');
            if (field) {
                field.value = known;
            }
        }
        return all.slice(offset, all.length - after).join('\n');
    };
    const shift = (bp, by) => (typeof bp === 'number' ? bp + by : {...bp, line: bp.line + by});
    const own = (bp) => (typeof bp === 'number' ? bp : bp.line) > 0;
    read();
    return Object.assign(Object.create(editor), {
        getValue: read,
        setValue: (code) => {
            const frame = blanksFrame(parts, code, known, prefix, suffix);
            editor.setLockedRanges([]);
            editor.setValue(frame ? frame.value : code);
            editor.setLockedRanges(frame ? frame.ranges : []);
        },
        onChange: (callback) => editor.onChange(() => callback(read())),
        highlightLine: (line) => editor.highlightLine(line ? line + offset : null),
        getBreakpoints: () => editor.getBreakpoints().map((bp) => shift(bp, -offset)).filter(own),
        onBreakpointsChange: (callback) => editor.onBreakpointsChange(
            (list) => callback(list.map((bp) => shift(bp, -offset)).filter(own))
        ),
    });
};

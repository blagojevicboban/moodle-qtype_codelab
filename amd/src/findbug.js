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
 * Find the bug: the line with the bug can be chosen by a click left of the line numbers of the editor, as well as with
 * the buttons above it. The answer is the line of the TEMPLATE, but the student edits the program, so the lines of the
 * editor move: this module maps a line of the editor to the line of the template it came from (and back), and keeps the
 * mark of the editor and the buttons in step. The buttons stay the source of the answer.
 *
 * @module     qtype_codelab/findbug
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** Programs longer than this (lines, either side) are mapped by position only: the alignment would be slow. */
const MAX_ALIGN = 600;

/**
 * Lines of a program, without line ends and spaces at the end of lines, and without the empty lines at the end.
 *
 * @param {string} code
 * @returns {string[]}
 */
export const splitLines = (code) => {
    const lines = String(code ?? '').replace(/\r\n?/g, '\n').split('\n').map((line) => line.replace(/\s+$/, ''));
    while (lines.length > 0 && lines[lines.length - 1] === '') {
        lines.pop();
    }
    return lines;
};

/**
 * The lines both programs share, in order (the longest common subsequence).
 *
 * @param {string[]} a
 * @param {string[]} b
 * @returns {Array<[number, number]>} pairs of indexes, in a and in b
 */
const common = (a, b) => {
    const rows = a.length + 1;
    const cols = b.length + 1;
    const length = Array.from({length: rows}, () => new Uint16Array(cols));
    for (let i = a.length - 1; i >= 0; i--) {
        for (let j = b.length - 1; j >= 0; j--) {
            length[i][j] = a[i] === b[j] ? length[i + 1][j + 1] + 1 : Math.max(length[i + 1][j], length[i][j + 1]);
        }
    }
    const pairs = [];
    let i = 0;
    let j = 0;
    while (i < a.length && j < b.length) {
        if (a[i] === b[j]) {
            pairs.push([i, j]);
            i++;
            j++;
        } else if (length[i + 1][j] >= length[i][j + 1]) {
            i++;
        } else {
            j++;
        }
    }
    return pairs;
};

/**
 * For every line of the current program, the line of the template it came from (counted from 1), or 0 for a line
 * that is new. Lines that did not change are found by comparing; between two such lines the lines that changed are
 * taken in order as the replacements of the template lines that were there (a changed line keeps its template line).
 *
 * @param {string} template the program with the bug
 * @param {string} current the program in the editor
 * @returns {number[]} one number for each line of the current program
 */
export const originalLines = (template, current) => {
    const old = splitLines(template);
    const now = splitLines(current);
    if (old.length > MAX_ALIGN || now.length > MAX_ALIGN) {
        return now.map((line, i) => (i < old.length ? i + 1 : 0));
    }
    const result = new Array(now.length).fill(0);
    const pairs = common(old, now);
    let prevOld = -1;
    let prevNow = -1;
    for (const [i, j] of [...pairs, [old.length, now.length]]) {
        // The gap between two shared lines: the lines that changed, in order.
        const free = i - prevOld - 1;
        for (let k = 0; k < now.length && prevNow + 1 + k < j; k++) {
            result[prevNow + 1 + k] = k < free ? prevOld + 2 + k : 0;
        }
        if (j < now.length) {
            result[j] = i + 1;
        }
        prevOld = i;
        prevNow = j;
    }
    return result;
};

/**
 * The line of the template for a line of the current program.
 *
 * @param {string} template
 * @param {string} current
 * @param {number} line line of the current program, from 1
 * @returns {number} line of the template, 0 when the line is new or does not exist
 */
export const templateLineOf = (template, current, line) => originalLines(template, current)[line - 1] || 0;

/**
 * The line of the current program that came from a line of the template.
 *
 * @param {string} template
 * @param {string} current
 * @param {number} line line of the template, from 1
 * @returns {number} line of the current program, 0 when that line was deleted
 */
export const currentLineOf = (template, current, line) => originalLines(template, current).indexOf(line) + 1;

/**
 * The lines of the program that are locked because they are lines of the template that are not the bug: the lines that are
 * still the same as in the template, joined in ranges (the line numbers of the editor, from 1).
 *
 * @param {string} template the program with the bug
 * @param {string} current the program in the editor
 * @param {number[]} safe lines of the template that are not the bug
 * @returns {{from: number, to: number}[]}
 */
export const safeRanges = (template, current, safe) => {
    const old = splitLines(template);
    const now = splitLines(current);
    const free = new Set(safe);
    const ranges = [];
    originalLines(template, current).forEach((from, i) => {
        if (!from || !free.has(from) || old[from - 1] !== now[i]) {
            return;
        }
        const last = ranges[ranges.length - 1];
        if (last && last.to === i) {
            last.to = i + 1;
        } else {
            ranges.push({from: i + 1, to: i + 1});
        }
    });
    return ranges;
};

/**
 * Keep the mark of the editor and the buttons in step: a click left of the line numbers chooses the line of the template
 * the marked line came from, a button puts the mark on the line it has now, and the mark follows its line while the
 * program is edited. If that line is deleted the mark goes, and the choice stays.
 *
 * @param {Object} args
 * @param {Object} args.editor the editor (tiny_codelab/monaco) made with markLine
 * @param {string} args.template the template of the question
 * @param {string} args.name name of the buttons
 * @param {boolean} args.readonly the review: the mark shows the choice, a click changes nothing
 * @param {string} [args.legend] the name of the choice ("Line with the bug"), said to a screen reader when it changes
 * @returns {function(): void} sync, for the caller to run after it changed the program
 */
export const bindMarker = ({editor, template, name, readonly, legend = ''}) => {
    const radios = [...document.getElementsByName(name)];
    // A screen reader hears the choice made in the editor: the legend and the text of the button ("Line 4").
    const status = document.createElement('div');
    status.className = 'sr-only visually-hidden';
    status.setAttribute('role', 'status');
    radios[0]?.closest('fieldset, .qtype_codelab-findbug, div')?.appendChild(status);
    const announce = () => {
        const radio = radios.find((item) => item.checked);
        const label = radio ? (radio.labels?.[0]?.querySelector('.visually-hidden')?.textContent || radio.value).trim() : '';
        status.textContent = label ? `${legend} ${label}`.trim() : '';
    };
    const chosen = () => Number(radios.find((radio) => radio.checked)?.value) || 0;
    const sync = () => {
        const line = chosen() ? currentLineOf(template, editor.getValue(), chosen()) : 0;
        if ((editor.getMarkedLine() || 0) !== line) {
            editor.setMarkedLine(line || null);
        }
    };
    editor.onMarkedLineChange((line, cause) => {
        if (cause !== 'click' || readonly) {
            return;
        }
        const from = line ? templateLineOf(template, editor.getValue(), line) : 0;
        if (line && !from) {
            // A new line is no line of the template: the mark goes back to the choice.
            sync();
            return;
        }
        radios.forEach((radio) => {
            radio.checked = Number(radio.value) === from;
        });
        // Also when the choice was cleared, so that the form notices the change.
        (radios.find((radio) => radio.checked) || radios[0])?.dispatchEvent(new Event('change', {bubbles: true}));
    });
    editor.onChange(sync);
    radios.forEach((radio) => radio.addEventListener('change', () => {
        sync();
        announce();
    }));
    sync();
    return sync;
};

/**
 * The review: a note under the line with the bug ("The bug is on line N."), where the line is now in the program of the
 * student. Nothing when the student deleted that line.
 *
 * @param {Object} editor the editor
 * @param {Object} findbug config.findbug: template and note {line, right, text}
 */
export const showNote = (editor, findbug) => {
    const note = findbug.note;
    if (!note || !note.line || !editor.addLineNote) {
        return;
    }
    const line = currentLineOf(findbug.template, editor.getValue(), note.line);
    if (line) {
        editor.addLineNote(line, note.text, note.right ? 'info' : 'bug');
    }
};

/**
 * Find the bug of a question: put the marker of the editor in step with the buttons (nothing for another question).
 *
 * @param {Object} editor the editor, made with markLine
 * @param {Object} config the configuration of the attempt, with findbug {name, template} for this kind of question
 */
export const bindFindBug = (editor, config) => {
    if (config.findbug) {
        bindMarker({editor, template: config.findbug.template, name: config.findbug.name, readonly: config.readonly,
            legend: config.findbug.legend || ''});
        showNote(editor, config.findbug);
    }
};

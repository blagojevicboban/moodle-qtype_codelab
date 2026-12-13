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
 * How an answer was written: snapshots of the code during the attempt (every 25 s when it changed, at once after a
 * large insertion, at each Run, Run the tests and Check), each a line difference from the one before, sent with the
 * answer in a hidden field (only those since the page was opened: each step of the question keeps its own). The review
 * shows them to the teacher on a timeline (classes/local/history.php joins the steps).
 *
 * A snapshot is {t: Unix time in seconds, d: [start line, lines removed, lines inserted], ev: paste, run, test, check, fix (a quick
 * fix of the editor was used) or empty, n: characters inserted at once (paste only)}.
 *
 * @module     qtype_codelab/history
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getStrings} from 'core/str';

/** Seconds between snapshots while the code changes. */
export const INTERVAL = 25;

/** Characters inserted at once that make a large insertion (a paste, a drop). */
export const LARGE = 50;

/** Most snapshots and characters of the history of one step. */
export const MAX_SNAPSHOTS = 400;
export const MAX_SIZE = 256 * 1024;

/**
 * The line difference of two texts: the lines between their common start and their common end.
 *
 * @param {string} before
 * @param {string} after
 * @returns {?Array} [start line (from 0), lines removed, inserted lines], null when they are the same
 */
export const lineDiff = (before, after) => {
    if (before === after) {
        return null;
    }
    const a = before.split('\n');
    const b = after.split('\n');
    let start = 0;
    while (start < a.length && start < b.length && a[start] === b[start]) {
        start++;
    }
    let endA = a.length;
    let endB = b.length;
    while (endA > start && endB > start && a[endA - 1] === b[endB - 1]) {
        endA--;
        endB--;
    }
    return [start, endA - start, b.slice(start, endB)];
};

/**
 * Apply a line difference.
 *
 * @param {string} text
 * @param {Array} diff of lineDiff
 * @returns {string}
 */
export const applyDiff = (text, diff) => {
    if (!diff) {
        return text;
    }
    const lines = text.split('\n');
    lines.splice(diff[0], diff[1], ...diff[2]);
    return lines.join('\n');
};

/**
 * The texts of a list of snapshots from a starting text.
 *
 * @param {string} base
 * @param {Array<Object>} snapshots
 * @returns {string[]}
 */
export const replay = (base, snapshots) => {
    const texts = [];
    let text = base;
    snapshots.forEach((snap) => {
        text = applyDiff(text, snap.d);
        texts.push(text);
    });
    return texts;
};

/**
 * The characters one change put in: the new text between the common start and the common end (a paste over a
 * selection counts all it brought, not only what it added).
 *
 * @param {string} before
 * @param {string} after
 * @returns {number}
 */
export const insertedChars = (before, after) => {
    let start = 0;
    while (start < before.length && start < after.length && before[start] === after[start]) {
        start++;
    }
    let end = 0;
    while (end < before.length - start && end < after.length - start
            && before[before.length - 1 - end] === after[after.length - 1 - end]) {
        end++;
    }
    return after.length - start - end;
};

export class Recorder {
    /**
     * Record the snapshots of an answer into a hidden field.
     *
     * @param {Object} options
     * @param {function(): string} options.read the code now
     * @param {HTMLInputElement} options.field the hidden field sent with the answer
     * @param {function(): number} [options.now] Unix time in seconds (tests)
     */
    constructor({read, field, now = () => Math.floor(Date.now() / 1000)}) {
        this.read = read;
        this.field = field;
        this.now = now;
        this.last = read();
        // The text before the last snapshot (a full history joins the next snapshot into the last one).
        this.before = this.last;
        this.lastTime = now();
        this.snapshots = [];
        this.size = 0;
        this.timer = null;
    }

    /**
     * The code changed: a large insertion is kept at once, other changes at the next interval.
     *
     * @param {string} value the code now
     * @param {string} [previous] the code just before this change
     */
    changed(value, previous = undefined) {
        const inserted = previous === undefined ? 0 : insertedChars(previous, value);
        if (inserted > LARGE) {
            this.snap('paste', inserted);
            return;
        }
        if (this.now() - this.lastTime >= INTERVAL) {
            this.snap('');
        }
    }

    /**
     * Keep a snapshot when the code is not the same as at the last one (or always for an event).
     *
     * @param {string} ev paste, run, test, check, fix or empty
     * @param {number} [inserted] characters inserted at once
     * @returns {boolean} whether one was kept
     */
    snap(ev, inserted = 0) {
        const value = this.read();
        const d = lineDiff(this.last, value);
        if (!d && !ev) {
            return false;
        }
        const snapshot = {t: this.now(), d, ev};
        if (ev === 'paste') {
            snapshot.n = inserted;
        }
        const full = this.snapshots.length >= MAX_SNAPSHOTS || this.size + JSON.stringify(snapshot).length > MAX_SIZE;
        if (full && this.snapshots.length) {
            // Full: the last snapshot takes this one in (its difference then goes from the text before it).
            const prev = this.snapshots.pop();
            this.size -= JSON.stringify(prev).length;
            snapshot.d = lineDiff(this.before, value);
            snapshot.ev = ev || prev.ev;
            if (prev.n || snapshot.n) {
                snapshot.n = (prev.n || 0) + (snapshot.n || 0);
            }
        } else {
            this.before = this.last;
        }
        this.snapshots.push(snapshot);
        this.size += JSON.stringify(snapshot).length;
        this.last = value;
        this.lastTime = snapshot.t;
        this.field.value = JSON.stringify(this.snapshots);
        return true;
    }

    /**
     * Take a snapshot every INTERVAL seconds while the code changes.
     */
    start() {
        this.timer = setInterval(() => this.snap(''), INTERVAL * 1000);
    }

    /**
     * Stop the timer.
     */
    stop() {
        clearInterval(this.timer);
    }
}

/**
 * The lines of a text that are not in the text before (by position after the common start and end).
 *
 * @param {string} before
 * @param {string} after
 * @returns {Set<number>} line numbers from 0
 */
export const changedLines = (before, after) => {
    const d = lineDiff(before, after);
    const lines = new Set();
    if (d) {
        d[2].forEach((line, i) => lines.add(d[0] + i));
    }
    return lines;
};

/** Largest middle part (lines before by lines after) that diffLines compares line by line. */
const MAX_CELLS = 4000000;

/**
 * The line difference of two texts as rows to show: the lines they share at the start and the end, and in between a
 * longest common subsequence (a middle part too large for that is shown as all removed, then all added).
 *
 * @param {string} before
 * @param {string} after
 * @returns {Array<{type: string, text: string}>} type is same, removed or added
 */
export const diffLines = (before, after) => {
    const a = before.split('\n');
    const b = after.split('\n');
    let start = 0;
    while (start < a.length && start < b.length && a[start] === b[start]) {
        start++;
    }
    let endA = a.length;
    let endB = b.length;
    while (endA > start && endB > start && a[endA - 1] === b[endB - 1]) {
        endA--;
        endB--;
    }
    const rows = a.slice(0, start).map((text) => ({type: 'same', text}));
    const midA = a.slice(start, endA);
    const midB = b.slice(start, endB);
    if (midA.length * midB.length > MAX_CELLS) {
        midA.forEach((text) => rows.push({type: 'removed', text}));
        midB.forEach((text) => rows.push({type: 'added', text}));
    } else {
        const n = midA.length;
        const m = midB.length;
        const size = Array.from({length: n + 1}, () => new Uint32Array(m + 1));
        for (let i = n - 1; i >= 0; i--) {
            for (let j = m - 1; j >= 0; j--) {
                size[i][j] = midA[i] === midB[j] ? size[i + 1][j + 1] + 1 : Math.max(size[i + 1][j], size[i][j + 1]);
            }
        }
        let i = 0;
        let j = 0;
        while (i < n || j < m) {
            if (i < n && j < m && midA[i] === midB[j]) {
                rows.push({type: 'same', text: midA[i]});
                i++;
                j++;
            } else if (i < n && (j >= m || size[i + 1][j] >= size[i][j + 1])) {
                rows.push({type: 'removed', text: midA[i++]});
            } else {
                rows.push({type: 'added', text: midB[j++]});
            }
        }
    }
    a.slice(endA).forEach((text) => rows.push({type: 'same', text}));
    return rows;
};

/**
 * Show the timeline of an answer in the review (for the teacher): a slider over the snapshots, the code at the chosen
 * one with the lines changed since the one before marked, and the marks of large insertions, runs and checks.
 *
 * @param {HTMLElement} root the region of the template qtype_codelab/timeline
 * @param {Array<{t: number, ev: string, n: number, text: string}>} snapshots
 * @param {Object<string, string>} s strings historypos, historyinsert
 * @param {string} [base] the code before the first snapshot (the template)
 */
export const mountTimeline = (root, snapshots, s, base = '') => {
    const slider = root.querySelector('[data-region="history-slider"]');
    const where = root.querySelector('[data-region="history-where"]');
    const code = root.querySelector('[data-region="history-code"]');
    const marks = root.querySelector('[data-region="history-marks"]');
    const compare = root.querySelector('[data-region="history-compare"]');
    if (!slider || !snapshots.length) {
        return;
    }
    const first = snapshots[0].t;
    slider.max = String(snapshots.length - 1);
    slider.value = slider.max;
    const span = Math.max(1, snapshots.length - 1);
    snapshots.forEach((snap, i) => {
        if (!snap.ev) {
            return;
        }
        const mark = document.createElement('span');
        mark.className = `qtype_codelab-history-mark qtype_codelab-history-${snap.ev}`;
        mark.style.left = `${(i / span) * 100}%`;
        mark.title = snap.ev === 'paste' ? s.historyinsert.replace('{$a}', String(snap.n || 0)) : snap.ev;
        marks.append(mark);
    });
    const show = () => {
        const i = Number(slider.value);
        const snap = snapshots[i];
        const minutes = Math.floor((snap.t - first) / 60);
        const seconds = String((snap.t - first) % 60).padStart(2, '0');
        let text = s.historypos.replace('{$a->number}', String(i + 1)).replace('{$a->total}', String(snapshots.length))
            .replace('{$a->time}', `${minutes}:${seconds}`);
        if (snap.ev === 'paste') {
            text += ' ' + s.historyinsert.replace('{$a}', String(snap.n || 0));
        }
        where.textContent = text;
        slider.setAttribute('aria-valuetext', text);
        const mode = compare ? compare.value : 'previous';
        let from = i > 0 ? snapshots[i - 1].text : base;
        if (mode === 'start') {
            from = base;
        } else if (mode === 'final') {
            from = snapshots[snapshots.length - 1].text;
        }
        let number = 0;
        code.replaceChildren(...diffLines(from, snap.text).map((item) => {
            const row = document.createElement('div');
            row.className = 'qtype_codelab-history-line' + (item.type === 'same' ? '' : " qtype_codelab-history-" + item.type);
            const label = document.createElement('span');
            label.className = 'qtype_codelab-history-number';
            label.textContent = item.type === 'removed' ? '' : String(++number);
            const sign = document.createElement('span');
            sign.className = 'qtype_codelab-history-sign';
            sign.setAttribute('aria-hidden', 'true');
            sign.textContent = {added: '+', removed: '-'}[item.type] || ' ';
            row.append(label, sign, document.createTextNode(item.text || ' '));
            return row;
        }));
    };
    slider.addEventListener('input', show);
    compare?.addEventListener('change', show);
    show();
};

/**
 * The timeline of the review (renderer::timeline).
 *
 * @param {string} id the region of the template qtype_codelab/timeline
 * @param {Array<Object>} snapshots of history::snapshots
 * @param {string} [base] the template of the question
 */
export const init = async(id, snapshots, base = '') => {
    const root = document.getElementById(id);
    if (!root) {
        return;
    }
    const keys = ['historypos', 'historyinsert'];
    const values = await getStrings(keys.map((key) => ({key, component: 'qtype_codelab'})));
    mountTimeline(root, snapshots, Object.fromEntries(keys.map((key, i) => [key, values[i]])), base);
};

/**
 * Record how the answer is written in the attempt: changes of the editor, Run, Run the tests and the submit of the page
 * (Check or another button).
 *
 * @param {Object} args
 * @param {string} args.fieldid the id of the hidden field of the history (empty: the question does not record it)
 * @param {function(): string} args.read the answer now
 * @param {Object} args.editor the editor of tiny_codelab (onChange)
 * @param {Array<?HTMLButtonElement>} args.runs Run and Run the tests (events run and test)
 * @returns {?Recorder}
 */
export const record = ({fieldid, read, editor, runs}) => {
    const field = fieldid ? document.getElementById(fieldid) : null;
    if (!field) {
        return null;
    }
    const recorder = new Recorder({read, field});
    let previous = read();
    editor.onChange(() => {
        const value = read();
        recorder.changed(value, previous);
        previous = value;
    });
    editor.onQuickFix?.(() => recorder.snap('fix'));
    runs.forEach((button, i) => button?.addEventListener('click', () => recorder.snap(i === 0 ? 'run' : 'test'), true));
    field.form?.addEventListener('submit', (e) => recorder.snap(/-submit$/.test(e.submitter?.name || '') ? 'check' : ''));
    recorder.start();
    return recorder;
};

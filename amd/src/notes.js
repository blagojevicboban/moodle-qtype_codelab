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
 * Notes of the teacher under the lines of an answer, in the review of a quiz attempt. The teacher writes a note for a
 * line (the same line again replaces it, an empty note removes it); the student sees the notes where the review shows
 * the comments of the teacher. The notes stand under their lines in the editor.
 *
 * @module     qtype_codelab/notes
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import Notification from 'core/notification';

/**
 * Put the notes under their lines (the ones of an earlier call are taken away first).
 *
 * @param {Object} editor the editor
 * @param {Array<{line: number, text: string}>} items the notes
 * @param {function(): void} again draws what else stands under lines (Find the bug)
 */
const draw = (editor, items, again) => {
    if (!editor.addLineNote) {
        return;
    }
    editor.clearLineNotes();
    again();
    items.forEach((item) => editor.addLineNote(item.line, item.text, 'teacher'));
};

/**
 * One row of the list of notes of the teacher.
 *
 * @param {{line: number, text: string}} item
 * @param {Object<string, string>} s strings
 * @param {function(number): void} remove called with the line to take its note away
 * @returns {HTMLElement}
 */
const row = (item, s, remove) => {
    const li = document.createElement('li');
    li.className = 'd-flex align-items-baseline gap-2 mb-1';
    const text = document.createElement('span');
    text.className = 'flex-grow-1';
    text.textContent = `${s.notes_line} ${item.line}: ${item.text}`;
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'btn btn-sm btn-link text-danger p-0';
    button.textContent = s.notes_remove;
    button.addEventListener('click', () => remove(item.line));
    li.append(text, button);
    return li;
};

/**
 * Show the notes in the editor and, for a teacher, the form to write them.
 *
 * @param {HTMLElement} host the box of the editor
 * @param {Object} editor the editor
 * @param {{items: Array, edit: boolean, usageid: number, slot: number}} config config.notes
 * @param {Object<string, string>} s strings
 * @param {function(): void} again draws what else stands under lines (Find the bug)
 */
export const mountNotes = (host, editor, config, s, again = () => null) => {
    let items = config.items;
    draw(editor, items, again);
    if (!config.edit) {
        return;
    }
    const box = document.createElement('div');
    box.className = 'qtype_codelab-notes mt-2 p-2 border rounded';
    const title = document.createElement('div');
    title.className = 'fw-bold mb-1';
    title.textContent = s.notes_title;
    const list = document.createElement('ul');
    list.className = 'list-unstyled mb-2';
    const form = document.createElement('div');
    form.className = 'd-flex flex-wrap align-items-end gap-2';
    const makeField = (label, input) => {
        const wrap = document.createElement('label');
        wrap.className = 'd-flex flex-column small mb-0';
        wrap.append(label, input);
        return wrap;
    };
    const line = document.createElement('input');
    line.type = 'number';
    line.min = '1';
    line.value = '1';
    line.className = 'form-control form-control-sm';
    line.style.width = '5em';
    const text = document.createElement('input');
    text.type = 'text';
    text.maxLength = 500;
    text.className = 'form-control form-control-sm';
    text.style.minWidth = '18em';
    const save = document.createElement('button');
    save.type = 'button';
    save.className = 'btn btn-sm btn-secondary';
    save.textContent = s.notes_save;
    form.append(makeField(s.notes_line, line), makeField(s.notes_text, text), save);
    box.append(title, list, form);
    host.after(box);

    const show = () => {
        list.replaceChildren(...items.map((item) => row(item, s, (at) => send(at, ''))));
        box.classList.toggle('qtype_codelab-notes-empty', !items.length);
        draw(editor, items, again);
    };
    const send = (at, value) => {
        Ajax.call([{
            methodname: 'qtype_codelab_save_note',
            args: {usageid: config.usageid, slot: config.slot, line: at, text: value},
        }])[0].then((result) => {
            items = result.notes;
            show();
            return result;
        }).catch(Notification.exception);
    };
    save.addEventListener('click', () => send(Number(line.value) || 1, text.value));
    text.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            save.click();
        }
    });
    show();
};

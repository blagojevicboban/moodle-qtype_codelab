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
 * The editing form of a CodeLab question: the code fields (starting code, solution, code before and after) become code
 * editors in the language chosen in the form.
 *
 * @module     qtype_codelab/edit
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {getString} from 'core/str';
import {createEditor} from 'tiny_codelab/monaco';
import {exampleFor} from 'qtype_codelab/checker';

/**
 * The language of the editors: an HTML/CSS/JS question (web) is written as HTML.
 *
 * @param {string} lang
 * @returns {string}
 */
const editorLanguage = (lang) => (lang === 'web' ? 'html' : lang);

/**
 * Attach a lazy-loaded ER diagram editor next to the SQL prefix editor when language is MySQL.
 *
 * @param {HTMLElement} afterEl element to place the toggle and ER host after
 * @param {HTMLSelectElement|null} select language select element
 * @param {Object} prefixEditor CodeEditor instance for id_prefix
 * @param {HTMLTextAreaElement} textarea underlying id_prefix textarea
 */
const wirePrefixEr = async(afterEl, select, prefixEditor, textarea) => {
    const label = await getString('erdiagram', 'tiny_codelab');
    const wrap = document.createElement('div');
    wrap.className = 'mt-2';
    wrap.hidden = !select || select.value !== 'mysql';

    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'btn btn-sm btn-outline-secondary';
    toggle.setAttribute('aria-expanded', 'false');
    toggle.textContent = label;

    const host = document.createElement('div');
    host.className = 'tiny_codelab-er-host mt-2';
    host.hidden = true;
    wrap.append(toggle, host);
    afterEl.after(wrap);

    let diagram = null;
    let timer = null;

    toggle.addEventListener('click', async() => {
        if (!host.hidden) {
            host.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            return;
        }
        host.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        if (!diagram) {
            const {ErDiagram} = await import('tiny_codelab/erdiagram');
            diagram = new ErDiagram({
                host,
                editable: true,
                lockSetup: false,
                onSqlEdit: (edit) => {
                    if (edit.range) {
                        prefixEditor.replaceRange(edit.range.start, edit.range.end, edit.replacement);
                    } else {
                        prefixEditor.replaceRange(0, prefixEditor.getValue().length, edit.sql);
                    }
                    textarea.value = prefixEditor.getValue();
                },
                getSql: () => prefixEditor.getValue(),
                getSetup: () => '',
            });
            await diagram.init();
        } else {
            diagram.update(prefixEditor.getValue(), '');
            diagram.fitToView();
        }
    });

    prefixEditor.onChange((val) => {
        if (!diagram || host.hidden) {
            return;
        }
        clearTimeout(timer);
        timer = setTimeout(() => diagram.update(val, ''), 300);
    });

    select?.addEventListener('change', () => {
        wrap.hidden = select.value !== 'mysql';
    });
};

/**
 * The checker script: its editor has a language of its own, and starts with an example when a script is chosen.
 *
 * @param {Object} editor
 */
const wireChecker = (editor) => {
    const lang = document.getElementById('id_checkerlang');
    const comparison = document.getElementById('id_comparison');
    const example = () => {
        const code = comparison.value === 'checker' ? exampleFor(editor.getValue(), lang.value) : null;
        if (code !== null) {
            editor.setValue(code);
        }
    };
    comparison.addEventListener('change', example);
    lang.addEventListener('change', () => {
        editor.setLanguage(lang.value);
        example();
    });
};

export const init = async() => {
    const select = document.getElementById('id_language');
    const checkerlang = document.getElementById('id_checkerlang');
    const editors = [];
    const fields = ['id_template', 'id_solution', 'id_prefix', 'id_suffix', 'id_checker'].map((id) => document.getElementById(id));
    for (const textarea of fields.filter(Boolean)) {
        const host = document.createElement('div');
        host.className = 'qtype_codelab-editor border rounded w-100';
        textarea.after(host);
        const ischecker = textarea.id === 'id_checker';
        try {
            const label = document.querySelector(`label[for="${textarea.id}"]`);
            const editor = await createEditor(host, {
                value: textarea.value,
                lang: ischecker ? checkerlang.value : editorLanguage(select?.value || 'c'),
                minLines: 6,
                maxLines: 25,
                label: label ? label.textContent.trim() : '',
            });
            textarea.hidden = true;
            editor.onChange((value) => {
                textarea.value = value;
            });
            if (ischecker) {
                wireChecker(editor);
            } else {
                editors.push(editor);
            }
            if (textarea.id === 'id_prefix') {
                await wirePrefixEr(host, select, editor, textarea);
            }
        } catch (e) {
            // The editor could not be loaded: the text area stays.
            host.remove();
        }
    }
    select?.addEventListener('change', () => editors.forEach((editor) =>
        editor.setLanguage(editorLanguage(select.value))));
};

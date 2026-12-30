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
 * Parameters in the form of a question: the table of the variants they give, new values, and marks in the code that are
 * not parameters.
 *
 * @module     qtype_codelab/params
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import Templates from 'core/templates';
import Notification from 'core/notification';

/** Wait after the last key before the variants are asked for, in milliseconds. */
const DELAY = 600;

/** Largest seed of the variants. */
const MAX_SEED = 1000000000;

/**
 * Marks {{name}} in texts that are no parameters: they stay as they are, which is right for a part of the code and wrong
 * for a typing error.
 *
 * @param {string[]} texts
 * @param {string[]} names of the parameters
 * @returns {string[]} the marks, each once
 */
export const undeclared = (texts, names) => {
    const known = ['BLANK', ...names];
    const marks = texts.flatMap((text) => [...text.matchAll(/\{\{([A-Za-z_]\w*)\}\}/g)].map((m) => m[1]));
    return [...new Set(marks)].filter((name) => !known.includes(name)).map((name) => `{{${name}}}`);
};

/**
 * The texts of the form that may have marks.
 *
 * @returns {string[]}
 */
const texts = () => {
    const fields = [...document.querySelectorAll('#id_template, #id_solution, #id_prefix, #id_suffix, #id_distractors, ' +
        '#id_dbsetup, #id_checker, [name^="teststdin["], [name^="testexpected["], [name^="testcode["], [name^="testsetup["], ' +
        '[name^="testargs["], [name^="testoutexpected["], [name^="filetext["]')].map((field) => field.value);
    const question = window.tinyMCE?.get('id_questiontext')?.getContent() ??
        document.getElementById('id_questiontext')?.value ?? '';
    return [question, ...fields];
};

/**
 * Set up the fields of the parameters.
 */
export const init = async() => {
    const region = document.querySelector('[data-region="params-variants"]');
    const field = document.getElementById('id_params');
    const count = document.getElementById('id_variantcount');
    const seed = document.querySelector('[name="paramseed"]');
    if (!region || !field || !count || !seed) {
        return;
    }
    let timer = null;
    let asked = 0;
    const show = async() => {
        const number = ++asked;
        if (field.value.trim() === '') {
            region.replaceChildren();
            return;
        }
        try {
            const answer = await Ajax.call([{methodname: 'qtype_codelab_preview_variants', args: {
                contextid: Number(region.dataset.contextid), params: field.value, count: Number(count.value),
                seed: Number(seed.value) || 1,
            }}])[0];
            const other = answer.error ? [] : undeclared(texts(), answer.names);
            const {html, js} = await Templates.renderForPromise('qtype_codelab/variants', {
                error: answer.error, names: answer.names, rows: answer.rows, hasrows: answer.rows.length > 0,
                undeclared: other.join(', '),
            });
            // A newer request is on its way.
            if (number === asked) {
                Templates.replaceNodeContents(region, html, js);
            }
        } catch (e) {
            Notification.exception(e);
        }
    };
    field.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(show, DELAY);
    });
    count.addEventListener('change', show);
    region.addEventListener('click', async(e) => {
        if (e.target.closest('[data-action="params-new"]')) {
            seed.value = String(1 + Math.floor(Math.random() * MAX_SEED));
            await show();
            region.querySelector('[data-action="params-new"]')?.focus();
        }
    });
    await show();
};

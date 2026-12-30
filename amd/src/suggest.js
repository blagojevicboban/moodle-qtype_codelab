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
 * New tests in the question form: edge cases suggested by the AI of the site, or random inputs of the generator, each
 * run on the model solution (qtype_codelab_suggest_tests); the chosen ones fill empty tests of the form as hidden tests
 * of weight 1. Nothing is saved until the form is saved.
 *
 * @module     qtype_codelab/suggest
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import Templates from 'core/templates';
import Notification from 'core/notification';
import {getString} from 'core/str';
import {fromHex, toBase64} from 'tiny_codelab/hexview-lazy';

/**
 * The value of a field of the form by its name.
 *
 * @param {string} name
 * @returns {string}
 */
const field = (name) => document.querySelector(`[name="${name}"]`)?.value ?? '';

/**
 * The question text: from TinyMCE when it edits it, otherwise from its field.
 *
 * @returns {string}
 */
const questionText = () => window.tinyMCE?.get('id_questiontext')?.getContent() ?? field('questiontext[text]');

/**
 * The input files of the form as JSON.
 *
 * @returns {string}
 */
const files = () => JSON.stringify([...document.querySelectorAll('[name^="filename["]')].map((input) => {
    const i = /\[(\d+)\]/.exec(input.name)[1];
    const text = field(`filetext[${i}]`);
    const binary = document.querySelector(`[type="checkbox"][name="filebinary[${i}]"]`)?.checked;
    return binary ? {name: input.value.trim(), text: toBase64(fromHex(text) || new Uint8Array(0)), encoding: 'base64'}
        : {name: input.value.trim(), text};
}).filter((file) => file.name !== ''));

/**
 * The indexes of the tests of the form that are still empty.
 *
 * @returns {number[]}
 */
export const emptyTests = () => [...document.querySelectorAll('[name^="teststdin["]')]
    .map((input) => Number(/\[(\d+)\]/.exec(input.name)[1]))
    .filter((i) => !field(`teststdin[${i}]`).trim() && !field(`testexpected[${i}]`).trim() && !field(`testcode[${i}]`).trim());

/**
 * Put an input and its expected output into an empty test, hidden, weight 1.
 *
 * @param {number} i
 * @param {{stdin: string, expected: string}} item
 */
const fill = (i, item) => {
    const set = (name, value) => {
        const input = document.querySelector(`[name="${name}"]`);
        if (input) {
            input.value = value;
            input.dispatchEvent(new Event('change', {bubbles: true}));
        }
    };
    set(`teststdin[${i}]`, item.stdin);
    set(`testexpected[${i}]`, item.expected);
    set(`testweight[${i}]`, '1');
    const hidden = document.querySelector(`input[type="checkbox"][name="testhidden[${i}]"]`);
    if (hidden) {
        hidden.checked = true;
    }
};

/**
 * Show the buttons and the items found.
 *
 * @param {HTMLElement} region
 * @param {Object} state ai, items, message
 */
const render = async(region, state) => {
    const items = state.items.map((item, index) => ({...item, index, ok: item.status === 'ok'}));
    const {html, js} = await Templates.renderForPromise('qtype_codelab/suggestions', {ai: state.ai, items,
        hasitems: items.length > 0, message: state.message});
    Templates.replaceNodeContents(region, html, js);
};

/**
 * Ask the server for tests.
 *
 * @param {HTMLElement} region
 * @param {Object} state
 * @param {string} mode ai or random
 */
const ask = async(region, state, mode) => {
    region.querySelectorAll('button').forEach((button) => {
        button.disabled = true;
    });
    region.querySelector('[data-region="suggest-status"]').textContent = await getString('suggesting', 'qtype_codelab');
    try {
        const result = await Ajax.call([{methodname: 'qtype_codelab_suggest_tests', args: {
            contextid: Number(region.dataset.contextid), mode, language: field('language'), questiontext: questionText(),
            solution: field('solution'), prefix: field('prefix'), suffix: field('suffix'), files: files(),
            generator: field('generator'), params: field('params'), seed: Number(field('paramseed')) || 1,
            dbsetup: field('language') === 'csharp' ? field('dbsetup') : '',
        }}])[0];
        state.items = result.items;
        state.message = result.message;
        if (mode === 'random' && result.items.length) {
            const failed = result.items.filter((item) => item.status !== 'ok').length;
            state.message = failed ? await getString('randomfailed', 'qtype_codelab', failed)
                : await getString('randomallok', 'qtype_codelab', result.items.length);
        }
    } catch (e) {
        if (e?.errorcode === 'suggestpolicy') {
            // The AI policy of the site is accepted once, then the AI is asked again.
            const policy = await import('core_ai/policymodal');
            const modal = await policy.default.create();
            modal.getRoot().on('modal-save-cancel:save', () => ask(region, state, mode));
            await render(region, state);
            return;
        }
        Notification.exception(e);
        state.message = '';
    }
    await render(region, state);
};

/**
 * Add the chosen items to empty tests of the form.
 *
 * @param {HTMLElement} region
 * @param {Object} state
 */
const add = async(region, state) => {
    const chosen = [...region.querySelectorAll('input[type="checkbox"][data-index]:checked')]
        .map((box) => state.items[Number(box.dataset.index)]);
    const free = emptyTests();
    const status = region.querySelector('[data-region="suggest-status"]');
    if (chosen.length > free.length) {
        status.textContent = await getString('suggestnoroom', 'qtype_codelab', chosen.length - free.length);
        return;
    }
    // With parameters the output differs from variant to variant: it stays empty and is computed for each at the save.
    const variants = field('params').trim() !== '';
    chosen.forEach((item, n) => fill(free[n], variants ? {...item, expected: ''} : item));
    status.textContent = await getString('suggestadded', 'qtype_codelab', chosen.length);
};

/**
 * Set up the region of the form.
 */
export const init = async() => {
    const region = document.querySelector('[data-region="suggest-tests"]');
    if (!region) {
        return;
    }
    const state = {ai: region.dataset.ai === '1', items: [], message: ''};
    region.addEventListener('click', (e) => {
        const action = e.target.closest('[data-action]')?.dataset.action;
        if (action === 'suggest-ai' || action === 'suggest-random') {
            ask(region, state, action === 'suggest-ai' ? 'ai' : 'random');
        } else if (action === 'suggest-add') {
            add(region, state);
        }
    });
    await render(region, state);
};

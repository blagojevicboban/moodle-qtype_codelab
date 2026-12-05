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
 * The function call fields of a test in the editing form: the name of a function, its arguments and the expected result
 * fill the test code with one assertion. The fields are not saved; the test code is.
 *
 * @module     qtype_codelab/functioncall
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * The test code that checks the result of one call, written in the syntax of the language.
 *
 * @param {string} lang c, cpp, python, javascript, typescript, java or csharp
 * @param {string} name function name
 * @param {string} args its arguments, separated by commas
 * @param {string} result the expected result
 * @returns {string} empty when the name or the result is missing, or the language has no helpers
 */
export const functionCall = (lang, name, args, result) => {
    const call = `${name.trim()}(${args.trim()})`;
    const expected = result.trim();
    if (!name.trim() || !expected) {
        return '';
    }
    if (lang === 'python') {
        return `assert_eq(${call}, ${expected})`;
    }
    if (lang === 'javascript' || lang === 'typescript') {
        return `assertEq(${call}, ${expected});`;
    }
    if (lang === 'java') {
        return `assertEq(${call}, ${expected});`;
    }
    if (lang === 'csharp') {
        return `AssertEq(${call}, ${expected});`;
    }
    if (lang === 'c' || lang === 'cpp') {
        // A string literal: compare the characters, not the pointers.
        return `${expected.startsWith('"') ? 'ASSERT_STREQ' : 'ASSERT_EQ'}(${call}, ${expected});`;
    }
    return '';
};

/**
 * Fill the test code of a test from its function call fields while the teacher types. Test code written or changed by
 * hand is not overwritten.
 */
export const init = () => {
    const form = document.getElementById('id_language')?.form;
    if (!form) {
        return;
    }
    /** @type {Map<string, string>} the code written into each test */
    const written = new Map();
    const value = (name) => form.querySelector(`[name="${name}"]`)?.value ?? '';
    const update = (i) => {
        const target = form.querySelector(`[name="testcode[${i}]"]`);
        const code = functionCall(value('language'), value(`testfunction[${i}]`), value(`testarguments[${i}]`),
            value(`testresult[${i}]`));
        if (!target || !code) {
            return;
        }
        const now = target.value.trim();
        if (now === '' || now === written.get(i)) {
            target.value = code;
            written.set(i, code);
            target.dispatchEvent(new Event('change', {bubbles: true}));
        }
    };
    const changed = (event) => {
        const found = /^test(?:function|arguments|result)\[(\d+)\]$/.exec(event.target.name || '');
        if (found) {
            update(found[1]);
        }
    };
    form.addEventListener('input', changed);
    form.addEventListener('change', (event) => {
        if (event.target.name === 'language') {
            written.forEach((code, i) => update(i));
        } else {
            changed(event);
        }
    });
};

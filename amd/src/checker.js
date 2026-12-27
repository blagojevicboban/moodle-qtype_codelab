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
 * The checker script of a question in the browser: Run the tests asks the server what the script says about the outputs
 * (the script itself never reaches the browser), and the editing form starts with an example of a script.
 *
 * @module     qtype_codelab/checker
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Ajax from 'core/ajax';

/**
 * What the script says about the outputs of tests. It is asked only when every program ended: otherwise Run the tests
 * shows the error of the program and no list.
 *
 * @param {?{usageid: number, slot: number}} place the attempt, or null for a question without a checker script
 * @param {Array<{test: number, result: ?Object, asserts: boolean}>} runs test is the position among the visible tests;
 *     asserts: the assertions of the test say whether it passed
 * @param {function(Object): boolean} assertFailed whether an assertion stopped the program
 * @returns {Promise<Map<number, {percent: number, message: string}>>} by the position of the test
 */
export const checkOutputs = async(place, runs, assertFailed) => {
    const ended = runs.every(({result}) => result && (result.status === 'ok' || assertFailed(result)));
    const outputs = runs.filter(({result, asserts}) => !asserts && result?.status === 'ok')
        .map(({test, result}) => ({test, output: result.stdout || ''}));
    if (!place || !ended || !outputs.length) {
        return new Map();
    }
    const answer = await Ajax.call([{
        methodname: 'qtype_codelab_check_outputs',
        args: {usageid: place.usageid, slot: place.slot, outputs},
    }])[0];
    if (answer.error) {
        throw new Error(answer.error);
    }
    return new Map(answer.verdicts.map(({test, percent, message}) => [test, {percent, message}]));
};

/**
 * Put the verdict of the script into the item of a test: how much of it is right and the message for the student.
 *
 * @param {HTMLElement} item
 * @param {Object} args
 * @param {{percent: number, message: string}} args.verdict
 * @param {boolean} args.right false when the test failed for another reason (too slow, a wrong file)
 * @param {string} args.label the text of a test that is partly right
 */
export const partial = (item, {verdict, right, label}) => {
    if (right && verdict.percent > 0 && verdict.percent < 100) {
        item.className = 'qtype_codelab-partial';
        item.textContent = label;
    }
    if (verdict.message) {
        const message = document.createElement('div');
        message.className = 'qtype_codelab-message';
        message.textContent = verdict.message;
        item.append(message);
    }
};

/** A script to start from: the part of the words of the expected output that are in their place. */
export const EXAMPLES = {
    python: `def check(stdin, actual, expected):
    want = expected.split()
    got = actual.split()
    right = sum(a == b for a, b in zip(got, want))
    return right / max(len(want), len(got), 1), f"{right}/{len(want)}"
`,
    javascript: `function check(stdin, actual, expected) {
    const want = expected.split(/\\s+/).filter(Boolean);
    const got = actual.split(/\\s+/).filter(Boolean);
    const right = want.filter((word, i) => got[i] === word).length;
    return [right / Math.max(want.length, got.length, 1), \`\${right}/\${want.length}\`];
}
`,
};

/**
 * The example that takes the place of the code in the form: only of an empty field or of the example in another language.
 *
 * @param {string} code
 * @param {string} lang
 * @returns {?string} null when the code of the teacher stays
 */
export const exampleFor = (code, lang) => {
    const own = code.trim() !== '' && !Object.values(EXAMPLES).some((example) => example.trim() === code.trim());
    return own || EXAMPLES[lang] === undefined || EXAMPLES[lang] === code ? null : EXAMPLES[lang];
};

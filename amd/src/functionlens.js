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
 * Links above the functions of an answer that run only the tests which call them (CodeLens, tiny_codelab/codelens): the
 * functions, methods and classes that the code of the visible tests names, found where the student defines them.
 *
 * @module     qtype_codelab/functionlens
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const C_LITERALS = /\/\/[^\n]*|\/\*[\s\S]*?\*\/|"{3}[\s\S]*?"{3}|@"(?:[^"]|"")*"|"(?:\\.|[^"\\\n])*"|'(?:\\.|[^'\\\n])*'/g;
const JS_LITERALS = /\/\/[^\n]*|\/\*[\s\S]*?\*\/|`(?:\\.|[^`\\])*`|"(?:\\.|[^"\\\n])*"|'(?:\\.|[^'\\\n])*'/g;
const PY_LITERALS = /"{3}[\s\S]*?"{3}|'{3}[\s\S]*?'{3}|#[^\n]*|"(?:\\.|[^"\\\n])*"|'(?:\\.|[^'\\\n])*'/g;

/** Words before a name and a bracket that make it a call and not a definition: return f(x), new Node(1). */
const CALLERS = /(?:^|[^\w$])(?:return|else|new|throw|case|goto|delete|await|yield|do|in|co_return|co_await|typeof)\s*$/;

/** Words of a statement with brackets, which are not names of functions. */
const KEYWORDS = new Set(['if', 'for', 'foreach', 'while', 'switch', 'catch', 'function', 'return', 'sizeof', 'typeof', 'super',
    'using', 'lock', 'not', 'and', 'or', 'in', 'elif', 'async', 'await', 'new']);

/**
 * Code without its comments and texts, on the same lines, so that what they quote is not taken for code.
 *
 * @param {string} lang
 * @param {string} code
 * @returns {string}
 */
const bare = (lang, code) => {
    const literals = {python: PY_LITERALS, javascript: JS_LITERALS, typescript: JS_LITERALS}[lang] || C_LITERALS;
    return code.replace(literals, (text) => text.replace(/[^\n]/g, ' '));
};

/**
 * The names that a test calls: functions, methods and classes.
 *
 * @param {string} lang
 * @param {string} testcode
 * @returns {Set<string>}
 */
export const calledNames = (lang, testcode) =>
    new Set([...bare(lang, testcode).matchAll(/([A-Za-z_$][\w$]*)\s*(?:<[\w\s,.<>[\]]*>\s*)?\(/g)].map((found) => found[1])
        .filter((name) => !KEYWORDS.has(name)));

/**
 * What follows the brackets that open at a position.
 *
 * @param {string} code
 * @param {number} open position of the first bracket
 * @returns {?string} null when they do not close
 */
const afterBrackets = (code, open) => {
    let depth = 0;
    for (let i = open; i < code.length; i++) {
        if (code[i] === '(') {
            depth++;
        } else if (code[i] === ')' && --depth === 0) {
            return code.slice(i + 1).trimStart();
        }
    }
    return null;
};

/**
 * Whether a name with brackets after it is defined there: a body follows, and what is before it on the line can stand
 * before a definition (a type and modifiers; in JavaScript also nothing, for a method).
 *
 * @param {string} lang
 * @param {string} code
 * @param {number} start position of the name
 * @param {number} open position of the bracket
 * @returns {boolean}
 */
const isDefinition = (lang, code, start, open) => {
    const before = code.slice(code.lastIndexOf('\n', start - 1) + 1, start).replace(/^.*[{};]/, '');
    const script = lang === 'javascript' || lang === 'typescript';
    const types = script ? /^\s*(?:(?:export|default|async|function|static|public|private|protected|override)\b\s*)*\*?\s*$/
        : /^[\w\s:<>,.?&*~[\]@]*[\w>\]?&*:]\s*$/;
    if (!types.test(before) || CALLERS.test(before)) {
        return false;
    }
    const after = afterBrackets(code, open);
    if (after === null) {
        return false;
    }
    // A body, a member of C# with an arrow, or what may stand between the brackets and the body.
    return script ? /^(?:\{|:[^;=]*\{)/.test(after)
        : /^(?:\{|=>|:(?!:)[^;]*\{|(?:const|noexcept|override|final|throws|where|->)(?![\w$])[^;]*\{)/.test(after);
};

/**
 * The lines where a name is defined.
 *
 * @param {string} lang
 * @param {string} code code without comments and texts
 * @param {string} name
 * @returns {number[]} 1-based
 */
const definitions = (lang, code, name) => {
    const word = name.replace(/\$/g, '\\$');
    const lines = [];
    const add = (position) => lines.push(code.slice(0, position).split('\n').length);
    if (lang === 'python') {
        for (const found of code.matchAll(new RegExp(`^([ \\t]*)(?:(?:async[ \\t]+)?def|class)[ \\t]+${word}(?!\\w)`, 'gm'))) {
            add(found.index);
        }
        return lines;
    }
    for (const found of code.matchAll(new RegExp(`(?<![\\w$])(?:class|struct|record)\\s+${word}(?![\\w$])(?!\\s*[;*&])`, 'g'))) {
        add(found.index);
    }
    if (lang === 'javascript' || lang === 'typescript') {
        const value = '(?:async\\s*)?(?:function(?![\\w$])|\\([^;{}]*\\)[^;={}]*=>|[\\w$]+\\s*=>)';
        const pattern = `(?<![\\w$])(?:const|let|var)\\s+${word}\\s*(?::[^;\\n]*?)?=\\s*${value}`;
        for (const found of code.matchAll(new RegExp(pattern, 'g'))) {
            add(found.index);
        }
    }
    for (const found of code.matchAll(new RegExp(`(?<![\\w$.])${word}(\\s*)(?:<[\\w\\s,]*>\\s*)?\\(`, 'g'))) {
        if (isDefinition(lang, code, found.index, found.index + found[0].length - 1)) {
            add(found.index);
        }
    }
    return lines;
};

/**
 * The functions of an answer with the tests that call them.
 *
 * @param {string} lang language of the question
 * @param {string} code the program in the editor
 * @param {Array<{code: ?string}>} tests the visible tests
 * @returns {Array<{line: number, tests: number[]}>} in the order of the lines, with the positions of the tests
 */
export const functionTests = (lang, code, tests) => {
    const callers = new Map();
    tests.forEach((tc, i) => calledNames(lang, tc.code || '').forEach((name) => {
        callers.set(name, [...(callers.get(name) || []), i]);
    }));
    const clean = bare(lang, code);
    const lines = new Map();
    callers.forEach((indexes, name) => definitions(lang, clean, name).forEach((line) => {
        lines.set(line, [...new Set([...(lines.get(line) || []), ...indexes])].sort((a, b) => a - b));
    }));
    return [...lines].map(([line, indexes]) => ({line, tests: indexes})).sort((a, b) => a.line - b.line);
};

/**
 * The option lens of the editor (tiny_codelab/monaco) for the tests of the functions.
 *
 * @param {Object} config of qtype_codelab/attempt
 * @param {string} title the text of the button that runs the tests
 * @param {function(number[]): void} run runs the tests at these positions
 * @returns {?{links: function(string[]): Array<{line: number, title: string, run: function(): void}>}} null without code in
 *     the visible tests and in the review
 */
export const testLens = (config, title, run) => (config.readonly || !config.tests?.some((tc) => tc.code) ? null : {
    links: (lines) => functionTests(config.lang, lines.join('\n'), config.tests).map(({line, tests}) => ({
        line,
        title: `${title}: ${tests.map((i) => i + 1).join(', ')}`,
        run: () => run(tests),
    })),
});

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
 * Predict the output: the program in a read-only code editor; in the review also Run and Step with the input of a test,
 * so that the student sees how the program came to its output.
 *
 * @module     qtype_codelab/predict
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {getString, getStrings} from 'core/str';
import {createEditor} from 'tiny_codelab/monaco';
import {argsFromText} from 'tiny_codelab/embed';
import {showError, showResult, showRunning} from 'tiny_codelab/console';
import {RemoteSession} from 'tiny_codelab/remote';
import {run} from 'tiny_codelab/runner';
import {PythonSession} from 'tiny_codelab/session';
import {runModes, testProgram} from 'qtype_codelab/attempt';

const button = (text, style) => {
    const element = document.createElement('button');
    element.type = 'button';
    element.className = `btn btn-sm ${style} me-1`;
    element.textContent = text;
    return element;
};

/**
 * The choice of the test whose input the program gets (hidden with one test).
 *
 * @param {number} count
 * @param {string} label
 * @returns {{box: HTMLElement, index: function(): number}}
 */
const testChoice = (count, label) => {
    const select = document.createElement('select');
    select.className = 'form-select form-select-sm custom-select d-inline-block w-auto me-2';
    select.setAttribute('aria-label', label);
    for (let i = 0; i < count; i++) {
        select.add(new Option(`${label} ${i + 1}`, i));
    }
    select.hidden = count < 2;
    select.classList.toggle('d-inline-block', count > 1);
    return {box: select, index: () => Number(select.value)};
};

/**
 * Run, Step and Stop under the program.
 *
 * @param {HTMLElement} host the box of the editor
 * @param {Object} editor
 * @param {Object} config of init()
 */
const addRun = async(host, editor, config) => {
    const [runText, stepText, stopText, outputText, testText, hint] = await getStrings([
        {key: 'run', component: 'tiny_codelab'}, {key: 'step', component: 'tiny_codelab'},
        {key: 'stop', component: 'tiny_codelab'}, {key: 'output', component: 'tiny_codelab'},
        {key: 'test', component: 'qtype_codelab'}, {key: 'predict_step', component: 'qtype_codelab'},
    ]);
    const {tests, files, compiler, std, pyodide, interactive} = config.run;
    const modes = runModes({lang: config.lang, pyodide, interactive});
    const choice = testChoice(tests.length, testText);
    const test = () => tests[choice.index()];
    const program = () => testProgram(config.lang, `${editor.getValue().replace(/\n+$/, '')}\n`, test().code);

    const tools = document.createElement('div');
    tools.className = 'qtype_codelab-tools mt-2';
    const note = document.createElement('p');
    note.className = 'mb-1';
    note.textContent = hint;
    const runButton = button(runText, 'btn-secondary');
    const stepButton = button(stepText, 'btn-secondary');
    const stopButton = button(stopText, 'btn-danger');
    stepButton.hidden = !modes.steps;
    stopButton.hidden = true;
    const panel = document.createElement('div');
    panel.className = 'tiny_codelab-console mt-2';
    panel.setAttribute('role', 'region');
    panel.setAttribute('aria-label', outputText);
    panel.tabIndex = 0;
    panel.hidden = true;
    const vars = document.createElement('div');
    vars.className = 'tiny_codelab-vars mt-2';
    vars.hidden = true;
    tools.append(note, choice.box, runButton, stepButton, stopButton, panel, vars);
    host.after(tools);

    if (!modes.browser && !modes.remote) {
        runButton.addEventListener('click', async() => {
            runButton.disabled = true;
            await showRunning(panel);
            try {
                await showResult(panel, await run(config.lang, program(), test().stdin, config.contextid, files, compiler, std,
                    argsFromText(test().args), config.lang === 'csharp' ? test().setup : ''), {lang: config.lang});
            } catch (e) {
                await showError(panel, e);
            } finally {
                runButton.disabled = false;
            }
        });
        return;
    }
    const options = {
        editor,
        panel,
        vars,
        program,
        files: () => files,
        compiler: () => compiler,
        std: () => std,
        offset: 0,
        args: () => argsFromText(test().args),
        setup: () => (config.lang === 'csharp' ? test().setup : ''),
        onState: (state) => {
            choice.box.disabled = state !== 'idle';
            runButton.disabled = state === 'running';
            stepButton.disabled = state === 'running';
            stopButton.hidden = state === 'idle';
        },
    };
    const session = modes.browser ? new PythonSession({base: pyodide, ...options})
        : new RemoteSession({lang: config.lang, contextid: config.contextid, ...options});
    runButton.addEventListener('click', () => {
        if (session.state === 'paused') {
            session.resume();
        } else if (session.state === 'idle') {
            vars.hidden = true;
            session.start(false, test().stdin);
        }
    });
    stepButton.addEventListener('click', () => {
        if (session.state === 'paused') {
            session.step();
        } else if (session.state === 'idle') {
            session.start(true, test().stdin);
        }
    });
    stopButton.addEventListener('click', () => session.stop());
};

/**
 * Show the program in the editor.
 *
 * @param {string} id id of the region
 * @param {Object} config
 * @param {string} config.lang
 * @param {number} config.contextid
 * @param {?Object} config.run in the review: tests ({stdin, args, code}), files, compiler, std, pyodide and interactive
 */
export const init = async(id, config) => {
    const region = document.getElementById(id)?.querySelector('[data-region="program"]');
    if (!region) {
        return;
    }
    const plain = region.querySelector('pre');
    const host = document.createElement('div');
    host.className = 'qtype_codelab-editor border rounded';
    region.append(host);
    let editor;
    try {
        editor = await createEditor(host, {
            value: plain.textContent.replace(/\n+$/, ''),
            lang: config.lang,
            readOnly: true,
            noassist: true,
            minLines: 3,
            maxLines: 40,
            label: await getString('editorlabel', 'tiny_codelab'),
        });
    } catch (e) {
        // The editor could not be loaded: the program stays as text.
        host.remove();
        return;
    }
    plain.hidden = true;
    if (config.run) {
        await addRun(host, editor, config);
    }
};

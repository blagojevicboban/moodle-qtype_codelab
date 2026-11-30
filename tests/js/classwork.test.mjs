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
 * Tests of the CSV export of the Class work analysis (amd/src/classwork.js).
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import test from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import {dirname, join} from 'node:path';
import {fileURLToPath} from 'node:url';

const root = join(dirname(fileURLToPath(import.meta.url)), '..', '..');
const src = readFileSync(join(root, 'amd', 'src', 'classwork.js'), 'utf8')
    .replace(/^import .*$/gm, '');
const mod = await import(`data:text/javascript;base64,${Buffer.from(src).toString('base64')}`);

test('buildAnalysisCsv formats summary, tests, similarity pairs and escapes formulas', () => {
    const csv = mod.buildAnalysisCsv({
        answers: 10,
        compile: 2,
        runtime: 1,
        timelimit: 0,
        tests: [
            {passed: 8, hidden: false, wrong: []},
            {passed: 5, hidden: true, wrong: []},
        ],
        similar: [
            {usera: 'Ana, Petrović', userb: '=SUM(A1)', percent: 94},
        ],
    });
    assert.ok(csv.startsWith('\uFEFFSection,Item,Value,Extra\r\n'));
    assert.ok(csv.includes('Summary,Answers,10,'));
    assert.ok(csv.includes('Test,Test 1,8/10,80%'));
    assert.ok(csv.includes('Test,Test 2 (hidden),5/10,50%'));
    assert.ok(csv.includes('Similarity,"Ana, Petrović",\'=SUM(A1),94%'));
});

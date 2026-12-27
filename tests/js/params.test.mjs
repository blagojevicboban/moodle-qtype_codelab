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
 * Tests of the marks that are not parameters (qtype_codelab/params).
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';

const source = readFileSync(new URL('../../amd/src/params.js', import.meta.url), 'utf8').replace(/^import .*;$/gm, '');
const {undeclared} = await import('data:text/javascript;base64,' + Buffer.from(source).toString('base64'));

test('a typing error is found once, parameters and blanks are not', () => {
    assert.deepEqual(undeclared(['{{k}} {{kk}}', '{{BLANK}} {{kk}}'], ['k']), ['{{kk}}']);
});

test('double braces of code are no marks', () => {
    assert.deepEqual(undeclared(['int a[1][2] = {{1, 2}};', 'f"{{ x }}"', '{{}}'], []), []);
});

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
 * Tests of qtype_codelab/filebytes: the comparison of binary files gives the result of grader::byte_lines() (the same
 * cases as in tests/local/grader_test.php).
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';

// The functions of tiny_codelab/hexview-lazy, which is another plugin (it has tests of its own), in short.
const stub = `
const fromBase64 = (text) => Uint8Array.from(atob(text), (c) => c.charCodeAt(0));
const fromHex = (text) => Uint8Array.from(text.match(/[0-9a-f]{2}/gi) || [], (pair) => parseInt(pair, 16));
const hexLines = (bytes, from, size) => {
    const lines = [];
    for (let at = from; at < bytes.length; at += size) {
        lines.push(at.toString(16).padStart(8, '0') + ' ' + [...bytes.subarray(at, at + size)].join(' '));
    }
    return lines;
};
`;
const source = readFileSync(new URL('../../amd/src/filebytes.js', import.meta.url), 'utf8').replace(/^import .*;$/gm, '');
const {bytesAfter, compareBytes} = await import('data:text/javascript;base64,' + Buffer.from(stub + source).toString('base64'));

test('bytesAfter(): what the program wrote, the input file it left, or no bytes', () => {
    const type = 'application/octet-stream';
    const result = {files: [{name: 'a.bin', text: '', size: 2, type, data: 'AAE='},
        {name: 'big.bin', text: '', size: 70000, type, data: 'AAE='}, {name: 'c.txt', text: 'č', size: 1},
        {name: 'big.png', text: '', size: 2000000, type: 'image/png'}]};
    const given = [{name: 'a.bin', text: '/w==', encoding: 'base64'}, {name: 'in.bin', text: '/w==', encoding: 'base64'}];
    assert.deepEqual([...bytesAfter(result, given, 'a.bin').bytes], [0, 1]);
    assert.deepEqual([...bytesAfter(result, given, 'in.bin').bytes], [255]);
    assert.deepEqual([...bytesAfter(result, given, 'c.txt').bytes], [0xC4, 0x8D]);
    assert.deepEqual(bytesAfter(result, given, 'big.bin'), {bytes: null, large: true});
    assert.deepEqual(bytesAfter(result, given, 'big.png'), {bytes: null, large: true});
    assert.deepEqual(bytesAfter({}, undefined, 'none'), {bytes: null, large: false});
});

test('compareBytes(): the first different byte and the lines around it', () => {
    const zeros = '00 '.repeat(160);
    const bytes = (...end) => Uint8Array.from([...Array(160).fill(0), ...end]);
    const view = compareBytes(`${zeros}01`, bytes(2, 3));
    assert.equal(view.at, 160);
    assert.deepEqual(view.sizes, {got: 162, expected: 161});
    assert.deepEqual(view.got.map((line) => line.differs), [false, false, false, true]);
    assert.match(view.got[0].text, /^00000088/);
    const short = compareBytes(`${zeros}01`, bytes());
    assert.deepEqual(short.got.at(-1), {text: '', differs: true});
    assert.equal(short.expected.at(-1).differs, true);
    const same = compareBytes('01', Uint8Array.from([1]));
    assert.equal(same.at, null);
    assert.ok(same.got.every((line) => !line.differs));
    assert.equal(compareBytes('01', new Uint8Array(0)).at, 0);
    assert.equal(compareBytes('', new Uint8Array(0)).at, null);
});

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
 * Binary output files in "Run the tests" of an attempt, compared byte by byte (as grader::byte_lines() on the server).
 *
 * @module     qtype_codelab/filebytes
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {fromBase64, fromHex, hexLines} from 'tiny_codelab/hexview-lazy';

/** Bytes in a line (two views stand side by side), and lines shown from a few lines before the first difference. */
const ROW = 8;
const LINES = 12;

/**
 * The bytes of a file after a run: as the program wrote it, or the input file of this name that it left as it was.
 *
 * @param {{files: (Array<Object>|undefined)}} result run result
 * @param {Array<{name: string, text: string, encoding?: string}>} given input files of the question
 * @param {string} name
 * @returns {{bytes: ?Uint8Array, large: boolean}} no bytes when there is no such file, or only a part of it came (large)
 */
export const bytesAfter = (result, given, name) => {
    const file = [...(result.files || []), ...(given || [])].find((f) => f.name === name);
    if (!file) {
        return {bytes: null, large: false};
    }
    if (file.encoding) {
        return {bytes: fromBase64(file.text), large: false};
    }
    if (typeof file.data === 'string') {
        const bytes = fromBase64(file.data);
        return bytes.length === file.size ? {bytes, large: false} : {bytes: null, large: true};
    }
    const cut = file.type || file.size > file.text.length;
    return cut ? {bytes: null, large: true} : {bytes: new TextEncoder().encode(file.text), large: false};
};

/**
 * Compare the bytes of a file with the expected ones.
 *
 * @param {string} expected bytes in hexadecimal digits
 * @param {Uint8Array} got
 * @returns {{at: ?number, sizes: {got: number, expected: number}, expected: Array<{text: string, differs: boolean}>,
 *     got: Array<{text: string, differs: boolean}>}} at: the first different byte, null when the files are the same
 */
export const compareBytes = (expected, got) => {
    const want = fromHex(expected) || new Uint8Array(0);
    let at = 0;
    while (at < want.length && at < got.length && want[at] === got[at]) {
        at++;
    }
    const same = at === want.length && at === got.length;
    const row = same ? -1 : Math.floor(at / ROW);
    const from = Math.max(0, row - 3);
    const view = (bytes) => {
        const lines = hexLines(bytes.subarray(0, (from + LINES) * ROW), from * ROW, ROW);
        // The missing line of a shorter file is shown empty and marked.
        return (!same && lines.length <= row - from ? [...lines, ''] : lines)
            .map((text, i) => ({text, differs: i + from === row}));
    };
    return {at: same ? null : at, sizes: {got: got.length, expected: want.length}, expected: view(want), got: view(got)};
};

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
 * Code quality of a C or C++ answer in the browser: Run the tests asks the server about memory errors and warnings of the
 * compiler and shows them under the tests.
 *
 * @module     qtype_codelab/quality
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Ajax from 'core/ajax';

/**
 * Check the answer and add the messages to the console.
 *
 * @param {?{usageid: number, slot: number}} place the attempt, or null for a question without these checks
 * @param {string} answer
 * @param {HTMLElement} panel
 * @returns {Promise<void>}
 */
export const showQuality = async(place, answer, panel) => {
    if (!place) {
        return;
    }
    // The results of the tests stay when the check does not work.
    const {ok, messages} = await Ajax.call([{
        methodname: 'qtype_codelab_check_quality',
        args: {usageid: place.usageid, slot: place.slot, answer},
    }])[0].catch((e) => ({ok: false, messages: [e.message]}));
    const list = document.createElement('ul');
    list.className = 'qtype_codelab-qualitylist mb-0 mt-2';
    list.dataset.ok = ok ? '1' : '0';
    for (const message of messages) {
        const item = document.createElement('li');
        item.textContent = message;
        list.append(item);
    }
    panel.append(list);
};

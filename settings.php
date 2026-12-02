<?php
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
 * Settings of the CodeLab question type: the largest time and memory limits a question may ask for.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_configtext(
        'qtype_codelab/maxcputime',
        new lang_string('maxcputime', 'qtype_codelab'),
        new lang_string('maxcputime_desc', 'qtype_codelab'),
        \qtype_codelab\local\question_jobe::MAX_CPUTIME,
        PARAM_INT
    ));
    $settings->add(new admin_setting_configtext(
        'qtype_codelab/maxmemory',
        new lang_string('maxmemory', 'qtype_codelab'),
        new lang_string('maxmemory_desc', 'qtype_codelab'),
        \qtype_codelab\local\question_jobe::MAX_MEMORY,
        PARAM_INT
    ));
    $settings->add(new admin_setting_configcheckbox(
        'qtype_codelab/history',
        new lang_string('historysetting', 'qtype_codelab'),
        new lang_string('historysetting_desc', 'qtype_codelab'),
        1
    ));
}

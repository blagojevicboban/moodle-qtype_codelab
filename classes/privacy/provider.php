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
 * Privacy provider: answers are sent to Jobe or the CodeLab runner to be run, Python may run in the browser (Pyodide);
 * answers are kept by the question engine.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_codelab\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy provider: answers are sent to Jobe or the CodeLab runner to be run, Python may run in the browser (Pyodide);
 * answers are kept by the question engine.
 *
 * @package    qtype_codelab
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Data sent outside Moodle.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_external_location_link('jobe', [
            'code' => 'privacy:metadata:jobe:code',
            'stdin' => 'privacy:metadata:jobe:stdin',
        ], 'privacy:metadata:jobe');
        // The CodeLab runner, when the site has one: grading on it (SQL always, other languages when it is the server
        // for running and grading), and Run in the attempt, where the browser sends the program and the typed input.
        $collection->add_external_location_link('runner', [
            'userid' => 'privacy:metadata:runner:userid',
            'code' => 'privacy:metadata:runner:code',
            'stdin' => 'privacy:metadata:runner:stdin',
        ], 'privacy:metadata:runner');
        // How an answer was written (the snapshots of the timeline) is kept with the attempt by the question engine.
        $collection->link_subsystem('core_question', 'privacy:metadata:history');
        // Notes of a teacher under the lines of an answer, in the review of a quiz attempt.
        $collection->add_database_table('qtype_codelab_notes', [
            'usageid' => 'privacy:metadata:notes:usageid',
            'line' => 'privacy:metadata:notes:line',
            'note' => 'privacy:metadata:notes:note',
            'userid' => 'privacy:metadata:notes:userid',
            'timecreated' => 'privacy:metadata:notes:timecreated',
        ], 'privacy:metadata:notes');
        // Python in the attempt runs in the browser, which loads Pyodide from the address in the settings.
        $collection->add_external_location_link('pyodide', [
            'ipaddress' => 'privacy:metadata:pyodide:ipaddress',
        ], 'privacy:metadata:pyodide');
        return $collection;
    }

    /**
     * The quiz contexts with notes of a teacher on the answers of the user, or written by the user.
     *
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $contextlist->add_from_sql(
            "SELECT DISTINCT qu.contextid
               FROM {qtype_codelab_notes} n
               JOIN {question_usages} qu ON qu.id = n.usageid
          LEFT JOIN {quiz_attempts} quiza ON quiza.uniqueid = qu.id
              WHERE n.userid = :author OR quiza.userid = :student",
            ['author' => $userid, 'student' => $userid]
        );
        return $contextlist;
    }

    /**
     * The teachers who wrote notes and the students whose answers have notes, in a quiz context.
     *
     * @param userlist $userlist
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_MODULE) {
            return;
        }
        $userlist->add_from_sql(
            'userid',
            'SELECT n.userid FROM {qtype_codelab_notes} n JOIN {question_usages} qu ON qu.id = n.usageid
              WHERE qu.contextid = :contextid',
            ['contextid' => $context->id]
        );
        $userlist->add_from_sql(
            'userid',
            'SELECT quiza.userid FROM {qtype_codelab_notes} n JOIN {question_usages} qu ON qu.id = n.usageid
               JOIN {quiz_attempts} quiza ON quiza.uniqueid = qu.id
              WHERE qu.contextid = :contextid',
            ['contextid' => $context->id]
        );
    }

    /**
     * Export the notes written by the user and the notes on the answers of the user.
     *
     * @param approved_contextlist $contextlist
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            $rows = $DB->get_records_sql(
                "SELECT n.id, n.slot, n.line, n.note, n.userid, n.timecreated
                   FROM {qtype_codelab_notes} n
                   JOIN {question_usages} qu ON qu.id = n.usageid
              LEFT JOIN {quiz_attempts} quiza ON quiza.uniqueid = qu.id
                  WHERE qu.contextid = :contextid AND (n.userid = :author OR quiza.userid = :student)
               ORDER BY n.slot, n.line, n.id",
                ['contextid' => $context->id, 'author' => $userid, 'student' => $userid]
            );
            if (!$rows) {
                continue;
            }
            $notes = [];
            foreach ($rows as $row) {
                $notes[] = (object) [
                    'slot' => (int) $row->slot,
                    'line' => (int) $row->line,
                    'note' => $row->note,
                    'writtenbyyou' => (int) $row->userid === (int) $userid,
                    'timecreated' => transform::datetime($row->timecreated),
                ];
            }
            writer::with_context($context)->export_data(
                [get_string('pluginname', 'qtype_codelab'), 'notes'],
                (object) ['notes' => $notes]
            );
        }
    }

    /**
     * Delete the notes of a quiz context.
     *
     * @param \context $context
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;
        $DB->delete_records_select(
            'qtype_codelab_notes',
            'usageid IN (SELECT id FROM {question_usages} WHERE contextid = :contextid)',
            ['contextid' => $context->id]
        );
    }

    /**
     * Delete the notes written by the user and the notes on the answers of the user.
     *
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            self::delete_for_users($context, [$userid]);
        }
    }

    /**
     * Delete the notes written by the users and the notes on their answers.
     *
     * @param approved_userlist $userlist
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        self::delete_for_users($userlist->get_context(), $userlist->get_userids());
    }

    /**
     * Delete the notes written by users and the notes on the answers of users in a quiz context.
     *
     * @param \context $context
     * @param int[] $userids
     */
    protected static function delete_for_users(\context $context, array $userids): void {
        global $DB;
        if (!$userids) {
            return;
        }
        [$insql, $inparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $DB->delete_records_select(
            'qtype_codelab_notes',
            "usageid IN (SELECT qu.id FROM {question_usages} qu WHERE qu.contextid = :contextid)
             AND (userid $insql OR usageid IN (SELECT quiza.uniqueid FROM {quiz_attempts} quiza WHERE quiza.userid $insql))",
            ['contextid' => $context->id] + $inparams
        );
    }
}

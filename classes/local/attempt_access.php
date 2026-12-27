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

namespace qtype_codelab\local;

/**
 * Access of the web services of an attempt: only the student of a quiz attempt in progress, or someone who previews the
 * question, and only while the question is not finished; and a limit of asks per minute.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class attempt_access {
    /**
     * The question of a slot in an attempt the user may work on now.
     *
     * @param \question_usage_by_activity $quba its context is validated by the caller
     * @param int $slot
     * @param string $action name of the action, for the error
     * @return \qtype_codelab_question
     */
    public static function question(\question_usage_by_activity $quba, int $slot, string $action): \qtype_codelab_question {
        global $DB, $USER;
        if ($quba->get_owning_component() === 'mod_quiz') {
            $attempt = $DB->get_record('quiz_attempts', ['uniqueid' => $quba->get_id()], 'id, userid, state');
            if (!$attempt || (int) $attempt->userid !== (int) $USER->id || $attempt->state !== 'inprogress') {
                throw new \moodle_exception('nopermissions', 'error', '', $action);
            }
        } else if ($quba->get_owning_component() === 'core_question_preview') {
            require_capability('moodle/question:usemine', $quba->get_owning_context());
        } else {
            throw new \moodle_exception('nopermissions', 'error', '', $action);
        }
        $qa = $quba->get_question_attempt($slot);
        $question = $qa->get_question(false);
        if (!$question instanceof \qtype_codelab_question || $qa->get_state()->is_finished()) {
            throw new \moodle_exception('nopermissions', 'error', '', $action);
        }
        return $question;
    }

    /**
     * Count an ask and say whether the user may ask now.
     *
     * @param string $key what is asked, with the user
     * @param int $perminute
     * @return bool
     */
    public static function allow(string $key, int $perminute): bool {
        $cache = \cache::make('qtype_codelab', 'orderchecks');
        $now = time();
        $times = array_values(array_filter((array) ($cache->get($key) ?: []), fn($t) => $t > $now - 60));
        if (count($times) >= $perminute) {
            return false;
        }
        $times[] = $now;
        $cache->set($key, $times);
        return true;
    }
}

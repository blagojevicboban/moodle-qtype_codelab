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
 * How an answer was written: the snapshots of the code that the attempt sends with the answer (amd/src/history.js),
 * one list per step of the question, joined here for the timeline of the review.
 *
 * Each step keeps the snapshots since the page was opened, as line differences from the answer the page started with
 * (the answer of the step before, or the template). Nothing is stored outside the question attempt, so backup,
 * restore, privacy export and deletion come with the question engine.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class history {
    /** Most snapshots of one step, and of the whole attempt in the review. */
    const MAX_SNAPSHOTS = 400;

    /** Most characters of the history of one step. */
    const MAX_SIZE = 262144;

    /** Events of a snapshot. */
    const EVENTS = ['', 'paste', 'run', 'test', 'check', 'fix'];

    /**
     * Whether the history of a question is recorded: the question's option and the setting of the site.
     *
     * @param bool $option the option of the question
     * @return bool
     */
    public static function enabled(bool $option): bool {
        return $option && get_config('qtype_codelab', 'history') !== '0';
    }

    /**
     * The snapshots of one step, checked: each {t, d, ev, n}; anything else, too many or too large is left out.
     *
     * @param string|null $json
     * @return array list of ['t' => int, 'd' => array|null, 'ev' => string, 'n' => int]
     */
    public static function clean(?string $json): array {
        if ($json === null || $json === '' || strlen($json) > self::MAX_SIZE * 2) {
            return [];
        }
        $list = json_decode($json, true);
        $out = [];
        foreach (is_array($list) ? $list : [] as $snap) {
            if (count($out) >= self::MAX_SNAPSHOTS || !is_array($snap) || !is_int($snap['t'] ?? null)) {
                continue;
            }
            $d = $snap['d'] ?? null;
            if ($d !== null && !self::valid_diff($d)) {
                continue;
            }
            $ev = in_array($snap['ev'] ?? '', self::EVENTS, true) ? $snap['ev'] : '';
            $out[] = ['t' => $snap['t'], 'd' => $d === null ? null : [$d[0], $d[1], array_values($d[2])], 'ev' => $ev,
                'n' => is_int($snap['n'] ?? null) ? max(0, $snap['n']) : 0];
        }
        return $out;
    }

    /**
     * Whether a line difference has its form: [start line, lines removed, inserted lines as texts].
     *
     * @param mixed $d
     * @return bool
     */
    protected static function valid_diff($d): bool {
        if (!is_array($d) || count($d) !== 3 || !is_int($d[0]) || !is_int($d[1]) || $d[0] < 0 || $d[1] < 0) {
            return false;
        }
        return is_array($d[2]) && count(array_filter($d[2], 'is_string')) === count($d[2]);
    }

    /**
     * Apply a line difference: [start line, lines removed, inserted lines].
     *
     * @param string $text
     * @param array|null $d
     * @return string
     */
    public static function apply(string $text, ?array $d): string {
        if ($d === null) {
            return $text;
        }
        $lines = explode("\n", $text);
        array_splice($lines, min($d[0], count($lines)), $d[1], $d[2]);
        return implode("\n", $lines);
    }

    /**
     * The snapshots of an attempt with their code, from the steps in order.
     *
     * @param iterable $steps question_attempt_step objects in order
     * @param string $template the code the attempt started with
     * @return array list of ['t' => int, 'ev' => string, 'n' => int, 'text' => string]
     */
    public static function snapshots(iterable $steps, string $template): array {
        $base = grader::unix($template);
        $out = [];
        foreach ($steps as $step) {
            $text = $base;
            foreach (self::clean($step->get_qt_var('history')) as $snap) {
                $text = self::apply($text, $snap['d']);
                $out[] = ['t' => $snap['t'], 'ev' => $snap['ev'], 'n' => $snap['n'], 'text' => $text];
            }
            // The next page started with the answer of this step.
            if ($step->has_qt_var('answer')) {
                $base = grader::unix((string) $step->get_qt_var('answer'));
            }
        }
        return array_slice($out, -self::MAX_SNAPSHOTS);
    }

    /**
     * Facts of the timeline: runs, runs of the tests, checks, minutes from the first to the last snapshot, large
     * insertions, the share of the final answer that came in them and the quick fixes of the editor that were used.
     *
     * @param array $snapshots of snapshots()
     * @param string $answer the final answer
     * @return array ['runs', 'tests', 'checks', 'minutes', 'pastes', 'pasted' (percent), 'fixes']
     */
    public static function stats(array $snapshots, string $answer): array {
        $count = fn(string $ev) => count(array_filter($snapshots, fn($s) => $s['ev'] === $ev));
        $pasted = array_sum(array_map(fn($s) => $s['ev'] === 'paste' ? $s['n'] : 0, $snapshots));
        $minutes = $snapshots ? (int) round((end($snapshots)['t'] - reset($snapshots)['t']) / 60) : 0;
        return [
            'runs' => $count('run'),
            'tests' => $count('test'),
            'checks' => $count('check'),
            'minutes' => $minutes,
            'pastes' => $count('paste'),
            'pasted' => (int) min(100, round(100 * $pasted / max(1, strlen(trim($answer))))),
            'fixes' => $count('fix'),
        ];
    }
}

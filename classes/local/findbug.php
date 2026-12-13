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
 * Find the bug: the template of the question is the program with one bug, the solution is the correct program. The
 * student names the line of the template that has the bug and fixes the program; half of the mark is for the line and
 * half for a fix that passes the tests (as the find-the-bug question of qtype_algorithm).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class findbug {
    /** Share of the mark for naming the line with the bug; the rest is for the fix. */
    const LINE_SHARE = 0.5;

    /**
     * Prefix of the summary of an answer with the line chosen ("bugline=3" and a new line before the program).
     */
    const SUMMARY_PREFIX = 'bugline=';

    /**
     * Number of lines of a program (an empty program has none).
     *
     * @param string $code
     * @return int
     */
    public static function line_count(string $code): int {
        $code = rtrim(grader::unix($code), "\n");
        return $code === '' ? 0 : substr_count($code, "\n") + 1;
    }

    /**
     * A line number kept for a question: 0 (none) or a line of the template.
     *
     * @param mixed $value the submitted number
     * @param string $template the template of the question
     * @return int
     */
    public static function bugline($value, string $template): int {
        $line = is_numeric($value) ? (int) $value : 0;
        return $line >= 1 && $line <= self::line_count($template) ? $line : 0;
    }

    /**
     * The lines of a list such as "1-3, 7" that exist in the template, sorted, without repeats. Anything else in the
     * list is ignored.
     *
     * @param mixed $spec the list typed by the teacher
     * @param string $template the template of the question
     * @return int[] line numbers, counted from 1
     */
    public static function safe_lines($spec, string $template): array {
        $count = self::line_count($template);
        $lines = [];
        foreach (preg_split('/[\s,;]+/', trim((string) $spec), -1, PREG_SPLIT_NO_EMPTY) as $part) {
            if (!preg_match('/^(\d+)(?:-(\d+))?$/', $part, $m)) {
                continue;
            }
            $from = (int) $m[1];
            $to = isset($m[2]) ? (int) $m[2] : $from;
            for ($line = max(1, $from); $line <= min($to, $count); $line++) {
                $lines[$line] = $line;
            }
        }
        sort($lines);
        return array_values($lines);
    }

    /**
     * The list of safe lines as it is kept: ranges joined ("1-3, 7"), without the line with the bug.
     *
     * @param mixed $spec the list typed by the teacher
     * @param string $template the template of the question
     * @param int $bugline the line with the bug
     * @return string
     */
    public static function safe_spec($spec, string $template, int $bugline): string {
        $lines = array_values(array_diff(self::safe_lines($spec, $template), [$bugline]));
        $parts = [];
        for ($i = 0; $i < count($lines); $i++) {
            $j = $i;
            while ($j + 1 < count($lines) && $lines[$j + 1] === $lines[$j] + 1) {
                $j++;
            }
            $parts[] = $j > $i ? $lines[$i] . '-' . $lines[$j] : (string) $lines[$i];
            $i = $j;
        }
        return implode(', ', $parts);
    }

    /**
     * Lines of the template that are not the same as the line of the solution at the same place: where the teacher's
     * bug is, when the change keeps the number of lines. With another number of lines nothing is suggested.
     *
     * @param string $template the program with the bug
     * @param string $solution the correct program
     * @return int[] line numbers, counted from 1
     */
    public static function changed_lines(string $template, string $solution): array {
        $bad = explode("\n", rtrim(grader::unix($template), "\n"));
        $good = explode("\n", rtrim(grader::unix($solution), "\n"));
        if (count($bad) !== count($good)) {
            return [];
        }
        $changed = [];
        foreach ($bad as $i => $line) {
            if (rtrim($line) !== rtrim($good[$i])) {
                $changed[] = $i + 1;
            }
        }
        return $changed;
    }

    /**
     * Whether the student's line is the line of the bug.
     *
     * @param mixed $chosen the line the student chose
     * @param int $bugline the line of the bug
     * @return bool
     */
    public static function line_right($chosen, int $bugline): bool {
        return $bugline > 0 && is_numeric($chosen) && (int) $chosen === $bugline;
    }

    /**
     * The fraction of the mark: the share for the line plus the rest for the fix (the share of the passed tests). A
     * program that is still the template earns nothing for the fix, even when the tests do not notice the bug.
     *
     * @param bool $lineright whether the line is right
     * @param float $fixfraction the fraction of the passed tests (0..1)
     * @param bool $changed whether the student changed the program
     * @return float
     */
    public static function fraction(bool $lineright, float $fixfraction, bool $changed): float {
        $fix = $changed ? max(0.0, min(1.0, $fixfraction)) : 0.0;
        return ($lineright ? self::LINE_SHARE : 0.0) + (1 - self::LINE_SHARE) * $fix;
    }

    /**
     * Whether the student's program is different from the template (ignoring line ends and spaces at the end of lines).
     *
     * @param string $answer
     * @param string $template
     * @return bool
     */
    public static function is_changed(string $answer, string $template): bool {
        return self::normalise($answer) !== self::normalise($template);
    }

    /**
     * Program text without differences in line ends, spaces at the end of lines and blank lines at the end.
     *
     * @param string $code
     * @return string
     */
    protected static function normalise(string $code): string {
        $lines = array_map('rtrim', explode("\n", grader::unix($code)));
        return rtrim(implode("\n", $lines), "\n");
    }

    /**
     * The summary of an answer: the line chosen and the program.
     *
     * @param int $line the line chosen (0 for none)
     * @param string $answer the program
     * @return string
     */
    public static function summary(int $line, string $answer): string {
        return self::SUMMARY_PREFIX . $line . "\n" . $answer;
    }

    /**
     * The response from a summary made by summary().
     *
     * @param string $summary
     * @return array answer and bugline
     */
    public static function from_summary(string $summary): array {
        if (preg_match('/^' . self::SUMMARY_PREFIX . '(\d+)\n(.*)$/s', $summary, $m)) {
            return ['answer' => $m[2], 'bugline' => (int) $m[1]];
        }
        return ['answer' => $summary];
    }
}

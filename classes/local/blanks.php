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
 * Static code constraints (forbidden / required tokens and optional grade penalty) for CodeLab questions.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_codelab\local;

/**
 * Fill in the blanks: the starting code is a whole program with lines {{BLANK}}, and the student writes only there. The
 * answer is the whole program, so it is run, graded and shown as any other; the number of lines the student wrote in each
 * place (the field blanks of the response) tells the places apart when the same line is also in the given code.
 * The same rules are in amd/src/blanks.js.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class blanks {
    /** @var string the mark of a place to write in the starting code, alone on its line */
    public const MARK = '{{BLANK}}';

    /**
     * Whether a line of the starting code is a place to write.
     *
     * @param string $line
     * @return bool
     */
    private static function is_mark(string $line): bool {
        return trim($line) === self::MARK;
    }

    /**
     * Lines of a text, without the empty lines at its end.
     *
     * @param string $text
     * @return string[]
     */
    private static function lines(string $text): array {
        return explode("\n", rtrim(grader::unix($text), "\n"));
    }

    /**
     * Whether the starting code has places to write.
     *
     * @param string $template
     * @return bool
     */
    public static function has(string $template): bool {
        return (bool) array_filter(self::lines($template), [self::class, 'is_mark']);
    }

    /**
     * Whether a mark is on a line with other code, where it would stay in the program.
     *
     * @param string $template
     * @return bool
     */
    public static function misplaced(string $template): bool {
        foreach (self::lines($template) as $line) {
            if (strpos($line, self::MARK) !== false && !self::is_mark($line)) {
                return true;
            }
        }
        return false;
    }

    /**
     * The program the student starts from: each place is an empty line with the indentation of its mark. Marks one under
     * another are one place.
     *
     * @param string $template
     * @return string
     */
    public static function start(string $template): string {
        $out = [];
        $before = false;
        foreach (self::lines($template) as $line) {
            $mark = self::is_mark($line);
            if (!$mark || !$before) {
                $out[] = $mark ? substr($line, 0, strpos($line, self::MARK)) : $line;
            }
            $before = $mark;
        }
        return implode("\n", $out);
    }

    /**
     * The given code: the lines before the first place, between the places and after the last one (the first and the last
     * part may be empty).
     *
     * @param string $template
     * @return array[] one part more than there are places
     */
    public static function parts(string $template): array {
        $parts = [[]];
        $before = false;
        foreach (self::lines($template) as $line) {
            $mark = self::is_mark($line);
            if (!$mark) {
                $parts[count($parts) - 1][] = $line;
            } else if (!$before) {
                $parts[] = [];
            }
            $before = $mark;
        }
        return $parts;
    }

    /**
     * Whether the given lines are in the answer from a line on (spaces at the end of a line do not count).
     *
     * @param string[] $lines
     * @param int $at
     * @param string[] $part
     * @return bool
     */
    private static function part_at(array $lines, int $at, array $part): bool {
        foreach ($part as $i => $line) {
            if (!isset($lines[$at + $i]) || rtrim($lines[$at + $i]) !== rtrim($line)) {
                return false;
            }
        }
        return $at >= 0;
    }

    /**
     * The places by the number of lines of each, when that fits the answer.
     *
     * @param string[] $lines
     * @param array[] $parts
     * @param int[] $counts
     * @return array[]|null
     */
    private static function by_counts(array $lines, array $parts, array $counts): ?array {
        if (count($counts) !== count($parts) - 1 || min($counts) < 0) {
            return null;
        }
        $zones = [];
        $at = 0;
        foreach ($parts as $i => $part) {
            if (!self::part_at($lines, $at, $part)) {
                return null;
            }
            $at += count($part);
            if (isset($counts[$i])) {
                $zones[] = array_slice($lines, $at, $counts[$i]);
                $at += $counts[$i];
            }
        }
        return $at === count($lines) ? $zones : null;
    }

    /**
     * The places by looking for each part of the given code, the first time it comes.
     *
     * @param string[] $lines
     * @param array[] $parts
     * @param int $min smallest number of lines of a place
     * @return array[]|null
     */
    private static function by_search(array $lines, array $parts, int $min): ?array {
        $last = array_pop($parts);
        $end = count($lines) - count($last);
        $first = array_shift($parts);
        if (!self::part_at($lines, 0, $first) || !self::part_at($lines, $end, $last)) {
            return null;
        }
        $zones = [];
        $at = count($first);
        foreach ($parts as $part) {
            $found = $at + $min;
            while ($found + count($part) + $min <= $end && !self::part_at($lines, $found, $part)) {
                $found++;
            }
            if ($found + count($part) + $min > $end) {
                return null;
            }
            $zones[] = array_slice($lines, $at, $found - $at);
            $at = $found + count($part);
        }
        if ($at + $min > $end) {
            return null;
        }
        $zones[] = array_slice($lines, $at, $end - $at);
        return $zones;
    }

    /**
     * What the student wrote in each place.
     *
     * @param string $template the starting code with the marks
     * @param string $answer the whole program
     * @param string $counts number of lines in each place, "2,1"; only a help, it is used when it fits
     * @return string[]|null null when the given code was changed
     */
    public static function zones(string $template, string $answer, string $counts = ''): ?array {
        $parts = self::parts($template);
        $answer = grader::unix($answer);
        // Empty lines at the end belong to the last place, or are nothing when the program ends with given code.
        $lines = explode("\n", $parts[count($parts) - 1] ? rtrim($answer, "\n") : $answer);
        $numbers = $counts === '' ? [] : array_map('intval', explode(',', $counts));
        $zones = ($numbers ? self::by_counts($lines, $parts, $numbers) : null)
            ?? self::by_search($lines, $parts, 1)
            ?? self::by_search($lines, $parts, 0);
        return $zones === null ? null : array_map(fn($zone) => implode("\n", $zone), $zones);
    }
}

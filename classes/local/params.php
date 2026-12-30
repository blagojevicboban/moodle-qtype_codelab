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
 * Parameters of a question: names with values that differ from student to student. The marks {{name}} in the texts, the
 * code and the tests take the values of the variant of the student. The variants are made when the question is saved,
 * with the outputs of the solution for each, so an attempt starts without running anything.
 *
 * A line gives a range (k = 3..9, k = 0..100 step 10), a list of values (op = + | -) or values that go together
 * (lo, hi = 10, 50 | 20, 80). A value with a comma, a bar or spaces around it is written in double quotes.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class params {
    /** Most names in a question. */
    const MAX_NAMES = 10;

    /** Longest value, in characters. */
    const MAX_VALUE = 200;

    /** Most variants of a question. */
    const MAX_VARIANTS = 20;

    /** Variants by default. */
    const VARIANTS = 10;

    /** Most runs of the solution at a save: the variants times the tests. */
    const MAX_RUNS = 200;

    /** Names that have another meaning (see blanks). */
    const RESERVED = ['BLANK'];

    /** Up to this many combinations all of them are shuffled; from more they are drawn. */
    const SHUFFLE = 5000;

    /** Fields of a test that may have marks. */
    const TEST_FIELDS = ['stdin', 'expected', 'code', 'setup', 'outexpected', 'args'];

    /** Fields of the question with code that may have marks. */
    const CODE_FIELDS = ['template', 'solution', 'prefix', 'suffix', 'distractors', 'checker', 'dbsetup'];

    /** Repeated fields of the editing form that may have marks. */
    const FORM_FIELDS = ['teststdin', 'testexpected', 'testcode', 'testsetup', 'testoutexpected', 'testargs', 'filetext'];

    /**
     * Read the parameters.
     *
     * @param string|null $text what the teacher wrote
     * @return array ['groups' => list of ['names' => string[], 'count' => int, 'range' => [first, step] or null,
     *     'values' => list of string[]], 'badline' => number of the first line that is not right, 0 when all are]
     */
    public static function parse(?string $text): array {
        $groups = [];
        $seen = [];
        foreach (explode("\n", grader::unix((string) $text)) as $i => $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') {
                continue;
            }
            $group = self::parse_line($line);
            if (!$group || array_intersect($group['names'], $seen)) {
                return ['groups' => [], 'badline' => $i + 1];
            }
            array_push($seen, ...$group['names']);
            if (count($seen) > self::MAX_NAMES) {
                return ['groups' => [], 'badline' => $i + 1];
            }
            $groups[] = $group;
        }
        return ['groups' => $groups, 'badline' => 0];
    }

    /**
     * Read one line.
     *
     * @param string $line
     * @return array|null a group as in parse(), null when the line is not right
     */
    protected static function parse_line(string $line): ?array {
        [$left, $right] = array_pad(explode('=', $line, 2), 2, '');
        $names = array_map('trim', explode(',', $left));
        foreach ($names as $name) {
            if (!preg_match('/^[A-Za-z_]\w{0,29}$/D', $name) || in_array($name, self::RESERVED, true)) {
                return null;
            }
        }
        if (count(array_unique($names)) !== count($names)) {
            return null;
        }
        $rangepattern = '/^(-?\d{1,9})\s*\.\.\s*(-?\d{1,9})(?:\s+step\s+(\d{1,9}))?$/D';
        if (count($names) === 1 && preg_match($rangepattern, trim($right), $m)) {
            [$first, $last, $step] = [(int) $m[1], (int) $m[2], (int) ($m[3] ?? 1)];
            if ($last < $first || $step < 1) {
                return null;
            }
            return ['names' => $names, 'count' => intdiv($last - $first, $step) + 1, 'range' => [$first, $step], 'values' => []];
        }
        $values = self::parse_values($right);
        if ($values === null) {
            return null;
        }
        $unique = [];
        foreach ($values as $choice) {
            if (count($choice) !== count($names)) {
                return null;
            }
            $unique[json_encode($choice)] = $choice;
        }
        return ['names' => $names, 'count' => count($unique), 'range' => null, 'values' => array_values($unique)];
    }

    /**
     * Read the values of a line: choices separated by |, each with values separated by commas.
     *
     * @param string $text
     * @return array|null list of string[], null when a value is empty, too long, a range or has a wrong quote
     */
    protected static function parse_values(string $text): ?array {
        $value = '(?:"((?:[^"]|"")*)"|([^",|][^,|]*))';
        $choices = [[]];
        $at = 0;
        while (true) {
            if (!preg_match('/\G\s*+' . $value . '\s*([,|]|$)/Du', $text, $m, PREG_UNMATCHED_AS_NULL, $at)) {
                return null;
            }
            $got = $m[1] !== null ? str_replace('""', '"', $m[1]) : trim($m[2]);
            if (
                \core_text::strlen($got) > self::MAX_VALUE || ($m[1] === null
                    && ($got === '' || preg_match('/^-?\d+\s*\.\.\s*-?\d+/', $got)))
            ) {
                return null;
            }
            $choices[count($choices) - 1][] = $got;
            $at += strlen($m[0]);
            if ($m[3] === '') {
                return $choices;
            }
            if ($m[3] === '|') {
                $choices[] = [];
            }
        }
    }

    /**
     * The names of the parameters.
     *
     * @param array $groups of parse()
     * @return string[]
     */
    public static function names(array $groups): array {
        return array_merge([], ...array_column($groups, 'names'));
    }

    /**
     * Choose different variants, always the same for the same seed. More of them keep the first ones.
     *
     * @param array $groups of parse()
     * @param int $seed
     * @param int $count how many, fewer when there are not so many combinations
     * @return array list of name => value
     */
    public static function pick(array $groups, int $seed, int $count): array {
        if (!$groups) {
            return [];
        }
        $count = self::count($count);
        $total = 1;
        foreach ($groups as $group) {
            $total = min(PHP_INT_MAX >> 31, $total * $group['count']);
        }
        $rank = fn(string $what) => sha1($seed . '/' . $what);
        $chosen = [];
        if ($total <= self::SHUFFLE) {
            $order = [];
            for ($i = 0; $i < $total; $i++) {
                $order[$i] = $rank((string) $i);
            }
            asort($order, SORT_STRING);
            foreach (array_slice(array_keys($order), 0, $count) as $i) {
                $indexes = [];
                foreach ($groups as $group) {
                    $indexes[] = $i % $group['count'];
                    $i = intdiv($i, $group['count']);
                }
                $chosen[] = $indexes;
            }
        } else {
            for ($draw = 0; count($chosen) < $count; $draw++) {
                $indexes = [];
                foreach ($groups as $g => $group) {
                    $indexes[] = hexdec(substr($rank($draw . '/' . $g), 0, 12)) % $group['count'];
                }
                $chosen[implode(',', $indexes)] = $indexes;
            }
        }
        return array_map(fn($indexes) => self::values($groups, $indexes), array_values($chosen));
    }

    /**
     * The number of variants asked for, within the limits.
     *
     * @param mixed $count
     * @return int
     */
    public static function count($count): int {
        return is_numeric($count) && (int) $count > 0 ? min(self::MAX_VARIANTS, (int) $count) : self::VARIANTS;
    }

    /**
     * The values of one combination.
     *
     * @param array $groups
     * @param int[] $indexes of the choice in each group
     * @return array name => value
     */
    protected static function values(array $groups, array $indexes): array {
        $values = [];
        foreach ($groups as $g => $group) {
            $choice = $group['range'] === null ? $group['values'][$indexes[$g]]
                : [(string) ($group['range'][0] + $indexes[$g] * $group['range'][1])];
            $values += array_combine($group['names'], $choice);
        }
        return $values;
    }

    /**
     * Put the values in place of the marks. Anything else in double braces stays.
     *
     * @param string|null $text
     * @param array $values name => value
     * @param bool $html the text is HTML: the values are shown as text
     * @return string
     */
    public static function apply(?string $text, array $values, bool $html = false): string {
        $marks = [];
        foreach ($values as $name => $value) {
            $marks['{{' . $name . '}}'] = $html ? s($value) : (string) $value;
        }
        return $marks ? strtr((string) $text, $marks) : (string) $text;
    }

    /**
     * Tests with the values.
     *
     * @param array $tests decoded tests
     * @param array $values
     * @return array
     */
    public static function apply_tests(array $tests, array $values): array {
        foreach ($tests as $i => $tc) {
            foreach (array_intersect(self::TEST_FIELDS, array_keys($tc)) as $field) {
                $tests[$i][$field] = self::apply($tc[$field], $values);
            }
        }
        return $tests;
    }

    /**
     * Input files with the values in their texts; a binary file stays as it is.
     *
     * @param array $files decoded files
     * @param array $values
     * @return array
     */
    public static function apply_files(array $files, array $values): array {
        return array_map(fn($file) => isset($file['encoding']) ? $file
            : ['text' => self::apply($file['text'], $values)] + $file, $files);
    }

    /**
     * Data of the editing form with the values in the code, the tests and the files.
     *
     * @param array $data
     * @param array $values
     * @return array
     */
    public static function apply_form(array $data, array $values): array {
        foreach (self::CODE_FIELDS as $field) {
            if (isset($data[$field])) {
                $data[$field] = self::apply((string) $data[$field], $values);
            }
        }
        foreach (self::FORM_FIELDS as $field) {
            if (is_array($data[$field] ?? null)) {
                $data[$field] = array_map(fn($text) => self::apply((string) $text, $values), $data[$field]);
            }
        }
        return $data;
    }

    /**
     * The names that are nowhere in the data of the editing form.
     *
     * @param string[] $names
     * @param array $data
     * @return string[]
     */
    public static function unused(array $names, array $data): array {
        $texts = [];
        foreach (array_merge(self::CODE_FIELDS, self::FORM_FIELDS, ['questiontext', 'generalfeedback', 'hint']) as $field) {
            $value = (array) ($data[$field] ?? []);
            array_walk_recursive($value, function ($text) use (&$texts) {
                $texts[] = (string) $text;
            });
        }
        $all = implode("\n", $texts);
        return array_values(array_filter($names, fn($name) => !str_contains($all, '{{' . $name . '}}')));
    }

    /**
     * The values as a short text for the teacher.
     *
     * @param array $values
     * @return string for example k = 7, op = +
     */
    public static function label(array $values): string {
        return implode(', ', array_map(fn($name, $value) => $name . ' = ' . $value, array_keys($values), $values));
    }

    /**
     * The saved variants of a question.
     *
     * @param string|null $json
     * @return array ['seed' => int, 'count' => int, 'rows' => list of ['values' => name => value, 'expected' => outputs of
     *     the solution by the index of the test, 'files' => output files by the index of the test,
     *     'binary' => indexes of the tests whose output file is binary, when there are any]]
     */
    public static function decode(?string $json): array {
        $saved = json_decode((string) $json, true);
        $rows = [];
        foreach (is_array($saved['rows'] ?? null) ? $saved['rows'] : [] as $row) {
            if (is_array($row) && is_array($row['values'] ?? null) && $row['values']) {
                $rows[] = [
                    'values' => array_map('strval', $row['values']),
                    'expected' => array_map('strval', (array) ($row['expected'] ?? [])),
                    'files' => array_map('strval', (array) ($row['files'] ?? [])),
                ] + (empty($row['binary']) ? [] : ['binary' => array_map('intval', (array) $row['binary'])]);
            }
        }
        return ['seed' => (int) ($saved['seed'] ?? 1), 'count' => self::count($saved['count'] ?? 0), 'rows' => $rows];
    }

    /**
     * The variant with given values, in any order of the names.
     *
     * @param array $rows of decode()
     * @param array $values
     * @return array|null
     */
    public static function find(array $rows, array $values): ?array {
        ksort($values);
        foreach ($rows as $row) {
            $own = $row['values'];
            ksort($own);
            if ($own === $values) {
                return $row;
            }
        }
        return null;
    }
}

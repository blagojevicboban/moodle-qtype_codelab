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
 * Local token-based code similarity checker (MOSS-style winnowing on normalized tokens): ignores whitespace, the
 * comments and strings of each language (Python docstrings, SQL # and --, text blocks), variable and function names,
 * the keywords of other languages, the order of the functions, and the question's starting template; it reports which
 * lines of two answers match. Runs entirely inside Moodle with no external calls.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class similarity {
    /** Token k-gram size. */
    const K = 5;

    /** Winnowing window size. */
    const WINDOW = 4;

    /** Minimum tokens required to compare a submission (avoids false positives on tiny 1-2 line answers). */
    const MIN_TOKENS = 12;

    /** Default similarity threshold (0..1) above which a pair is reported. */
    const THRESHOLD = 0.75;

    /** Maximum number of similar pairs returned. */
    const MAX_PAIRS = 20;

    /** Language keywords by family, kept as distinct tokens (all other identifiers become ID). */
    const KEYWORDS = [
        'python' => ['and', 'as', 'assert', 'async', 'await', 'break', 'class', 'continue', 'def', 'del', 'elif', 'else',
            'except', 'false', 'finally', 'for', 'from', 'global', 'if', 'import', 'in', 'is', 'lambda', 'none',
            'nonlocal', 'not', 'or', 'pass', 'raise', 'return', 'true', 'try', 'while', 'with', 'yield', 'range', 'len',
            'print', 'input'],
        'c' => ['auto', 'bool', 'break', 'case', 'catch', 'char', 'class', 'const', 'continue', 'default', 'delete', 'do',
            'double', 'else', 'enum', 'extends', 'extern', 'false', 'final', 'finally', 'float', 'for', 'foreach', 'func',
            'function', 'goto', 'if', 'implements', 'import', 'in', 'inline', 'int', 'interface', 'let', 'long', 'namespace',
            'new', 'null', 'nullptr', 'package', 'private', 'protected', 'public', 'register', 'return', 'short', 'signed',
            'sizeof', 'static', 'struct', 'super', 'switch', 'template', 'this', 'throw', 'throws', 'true', 'try', 'typedef',
            'typename', 'union', 'unsigned', 'using', 'var', 'val', 'virtual', 'void', 'volatile', 'while', 'fn', 'mut',
            'match', 'loop', 'boolean', 'byte', 'string', 'const', 'echo', 'printf', 'scanf', 'cout', 'cin'],
        'sql' => ['select', 'from', 'where', 'join', 'inner', 'left', 'right', 'outer', 'on', 'group', 'by', 'order',
            'having', 'insert', 'into', 'values', 'update', 'set', 'delete', 'create', 'table', 'view', 'as', 'and', 'or',
            'not', 'null', 'is', 'in', 'like', 'between', 'distinct', 'count', 'sum', 'avg', 'min', 'max', 'limit',
            'union', 'all', 'exists', 'case', 'when', 'then', 'else', 'end', 'asc', 'desc', 'primary', 'key', 'foreign',
            'references', 'alter', 'add', 'drop', 'index'],
        'pascal' => ['and', 'array', 'begin', 'case', 'const', 'div', 'do', 'downto', 'else', 'end', 'for', 'function',
            'if', 'integer', 'mod', 'not', 'of', 'or', 'procedure', 'program', 'real', 'record', 'repeat', 'string', 'then',
            'to', 'type', 'until', 'var', 'while', 'writeln', 'readln'],
        'other' => ['break', 'case', 'class', 'def', 'do', 'else', 'elif', 'elsif', 'end', 'false', 'for', 'function',
            'if', 'in', 'let', 'local', 'module', 'nil', 'not', 'null', 'or', 'and', 'return', 'then', 'true', 'unless',
            'until', 'when', 'while', 'where', 'fn', 'defmodule', 'lambda', 'define'],
    ];

    /** Languages whose blocks are in braces (their top-level functions are found by the braces). */
    const BRACES = ['c', 'cpp', 'java', 'csharp', 'javascript', 'typescript', 'php', 'go', 'rust', 'kotlin', 'scala',
        'swift', 'dart', 'web'];

    /**
     * The family of a language for its keywords.
     *
     * @param string $lang
     * @return string python, c, sql, pascal or other
     */
    public static function family(string $lang): string {
        if ($lang === 'python') {
            return 'python';
        }
        if ($lang === 'mysql') {
            return 'sql';
        }
        if ($lang === 'pascal') {
            return 'pascal';
        }
        return in_array($lang, self::BRACES, true) ? 'c' : 'other';
    }

    /**
     * The pattern of the strings and comments of a language (strings first, so a comment sign in a string is text).
     *
     * @param string $lang
     * @return array [regex, comment prefixes] a match that starts with a comment prefix is a comment
     */
    protected static function literals(string $lang): array {
        $quoted = '"(?:\\\\.|[^"\\\\\\n])*"|\'(?:\\\\.|[^\'\\\\\\n])*\'';
        $block = '\\/\\*.*?\\*\\/';
        switch ($lang) {
            case 'python':
                // Docstrings and triple-quoted strings, then strings, then comments.
                return ['/"""[\\s\\S]*?"""|\'\'\'[\\s\\S]*?\'\'\'|[rbfuRBFU]{0,2}(?:' . $quoted . ')|#[^\\n]*/', ['#']];
            case 'mysql':
                // Comments with #, and with -- only at the start of a line or after a space (as the mariadb client).
                return ['/' . $quoted . '|\\x60[^\\x60]*\\x60|#[^\\n]*|(?<![^\\s])--[^\\n]*|' . $block . '/s', ['#', '--', '/*']];
            case 'java':
            case 'csharp':
            case 'kotlin':
            case 'scala':
            case 'swift':
                // Text blocks and raw strings, verbatim strings of C#.
                return ['/"""[\\s\\S]*?"""|@"(?:""|[^"])*"|' . $quoted . '|\\/\\/[^\\n]*|' . $block . '/s', ['//', '/*']];
            case 'bash':
            case 'ruby':
            case 'perl':
            case 'r':
            case 'elixir':
            case 'julia':
                return ['/' . $quoted . '|#[^\\n]*/', ['#']];
            case 'lua':
                return ['/' . $quoted . '|--\\[\\[[\\s\\S]*?\\]\\]|--[^\\n]*/', ['--']];
            case 'haskell':
                return ['/' . $quoted . '|\\{-[\\s\\S]*?-\\}|--[^\\n]*/', ['{-', '--']];
            case 'pascal':
                return ['/' . $quoted . '|\\{[^}]*\\}|\\(\\*[\\s\\S]*?\\*\\)|\\/\\/[^\\n]*/', ['{', '(*', '//']];
            case 'octave':
                return ['/' . $quoted . '|[%#][^\\n]*/', ['%', '#']];
            case 'scheme':
                return ['/"(?:\\\\.|[^"\\\\])*"|;[^\\n]*/', [';']];
            default:
                $template = '\\x60(?:\\\\.|[^\\x60\\\\])*\\x60';
                return ['/' . $template . '|' . $quoted . '|\\/\\/[^\\n]*|#(?!include|define|import)[^\\n]*|' . $block . '/s',
                    ['//', '/*', '#']];
        }
    }

    /**
     * Tokens of a program with their lines: comments are left out, strings become STR, numbers NUM, identifiers that
     * are not keywords of the language ID.
     *
     * @param string $code
     * @param string $lang
     * @return array list of [token, line from 1]
     */
    public static function tokens(string $code, string $lang = 'c'): array {
        $text = str_replace(["\r\n", "\r"], "\n", $code);
        [$regex, $comments] = self::literals($lang);
        // Strings and comments are replaced with text of the same lines, so the lines of the tokens stay.
        $text = preg_replace_callback($regex, function ($m) use ($comments) {
            $lines = str_repeat("\n", substr_count($m[0], "\n"));
            foreach ($comments as $prefix) {
                if (strncmp($m[0], $prefix, strlen($prefix)) === 0) {
                    return ' ' . $lines;
                }
            }
            return ' STR ' . $lines;
        }, $text) ?? $text;
        $pattern = '/[A-Za-z_]\w*|\d+(?:\.\d+)?|==|!=|<=|>=|&&|\|\||<<|>>|\+\+|--|->|::|[+\-*\/%<>=!&|^~]=|[^\s]/';
        if (!preg_match_all($pattern, $text, $m, PREG_OFFSET_CAPTURE)) {
            return [];
        }
        $keywords = array_flip(self::KEYWORDS[self::family($lang)]);
        $tokens = [];
        $line = 1;
        $at = 0;
        foreach ($m[0] as [$tok, $offset]) {
            $line += substr_count($text, "\n", $at, $offset - $at);
            $at = $offset;
            if ($tok === 'STR') {
                $tokens[] = ['STR', $line];
            } else if (ctype_digit($tok[0])) {
                $tokens[] = ['NUM', $line];
            } else if (ctype_alpha($tok[0]) || $tok[0] === '_') {
                $lower = strtolower($tok);
                $tokens[] = [isset($keywords[$lower]) ? $lower : 'ID', $line];
            } else {
                $tokens[] = [$tok, $line];
            }
        }
        return $tokens;
    }

    /**
     * Strip comments and tokenize code into a normalized sequence of structural tokens.
     *
     * @param string $code
     * @param string $lang
     * @return string[]
     */
    public static function tokenize(string $code, string $lang = 'c'): array {
        return array_column(self::tokens($code, $lang), 0);
    }

    /**
     * The top-level parts of a program (functions, classes, and the code between them), as lists of tokens: in
     * Python a part starts at def, class or decorator at the start of a line; in languages with braces a part ends
     * where a block at the top level closes.
     *
     * @param array $tokens of tokens()
     * @param string $code
     * @param string $lang
     * @return array list of lists of [token, line]
     */
    public static function segments(array $tokens, string $code, string $lang): array {
        $segments = [];
        $current = [];
        if ($lang === 'python') {
            // A part starts at def, class or a decorator at the start of a line, and where the code at the top level
            // goes on after an indented block (the main program after the last function).
            $starts = [];
            $indented = false;
            foreach (explode("\n", str_replace(["\r\n", "\r"], "\n", $code)) as $i => $text) {
                if (trim($text) === '' || preg_match('/^\s*#/', $text)) {
                    continue;
                }
                $top = !preg_match('/^\s/', $text);
                if ($top && (preg_match('/^(def|class|async\s+def)\b|^@/', $text) || $indented)) {
                    $starts[$i + 1] = true;
                }
                $indented = !$top;
            }
            $previous = 0;
            foreach ($tokens as $token) {
                if ($token[1] !== $previous && isset($starts[$token[1]]) && $current) {
                    $segments[] = $current;
                    $current = [];
                }
                $previous = $token[1];
                $current[] = $token;
            }
        } else if (in_array($lang, self::BRACES, true)) {
            $depth = 0;
            foreach ($tokens as $token) {
                $current[] = $token;
                if ($token[0] === '{') {
                    $depth++;
                } else if ($token[0] === '}' && --$depth <= 0) {
                    $depth = 0;
                    $segments[] = $current;
                    $current = [];
                }
            }
        } else {
            return [$tokens];
        }
        if ($current) {
            $segments[] = $current;
        }
        return $segments;
    }

    /**
     * Compute k-gram hashes of a token sequence.
     *
     * @param string[] $tokens
     * @return int[]
     */
    public static function kgram_hashes(array $tokens): array {
        $n = count($tokens);
        if ($n < self::K) {
            return [];
        }
        $hashes = [];
        for ($i = 0; $i <= $n - self::K; $i++) {
            $gram = implode(' ', array_slice($tokens, $i, self::K));
            $hashes[] = crc32($gram);
        }
        return $hashes;
    }

    /**
     * Apply MOSS winnowing to k-gram hashes to obtain a compact fingerprint set (hash => true).
     *
     * @param int[] $hashes
     * @param array $exclude template hashes (hash => true) to ignore
     * @return array<int, bool>
     */
    public static function winnow(array $hashes, array $exclude = []): array {
        $n = count($hashes);
        if ($n === 0) {
            return [];
        }
        $fp = [];
        if ($n <= self::WINDOW) {
            $min = min($hashes);
            if (!isset($exclude[$min])) {
                $fp[$min] = true;
            }
            return $fp;
        }
        for ($i = 0; $i <= $n - self::WINDOW; $i++) {
            $best = $hashes[$i];
            for ($j = 1; $j < self::WINDOW; $j++) {
                $v = $hashes[$i + $j];
                if ($v <= $best) {
                    $best = $v;
                }
            }
            if (!isset($exclude[$best])) {
                $fp[$best] = true;
            }
        }
        return $fp;
    }

    /**
     * Fingerprint set for one code submission.
     *
     * @param string $code
     * @param string $lang
     * @param array $exclude template hashes (hash => true)
     * @return array<int, bool>
     */
    public static function fingerprint(string $code, string $lang = 'c', array $exclude = []): array {
        $tokens = self::tokenize($code, $lang);
        if (count($tokens) < self::MIN_TOKENS) {
            return [];
        }
        return self::winnow(self::kgram_hashes($tokens), $exclude);
    }

    /**
     * Jaccard similarity of two fingerprint sets.
     *
     * @param array $a hash => true
     * @param array $b hash => true
     * @return float
     */
    protected static function jaccard(array $a, array $b): float {
        $shared = count(array_intersect_key($a, $b));
        $union = count($a) + count($b) - $shared;
        return $union > 0 ? $shared / $union : 0.0;
    }

    /**
     * Fingerprints of a submission: of the whole program and of each of its top-level parts with their lines.
     *
     * @param string $code
     * @param string $lang
     * @param array $exclude template hashes (hash => true)
     * @return array ['fp' => array, 'segs' => list of ['fp', 'size', 'from', 'to']]
     */
    public static function prints(string $code, string $lang, array $exclude = []): array {
        $tokens = self::tokens($code, $lang);
        if (count($tokens) < self::MIN_TOKENS) {
            return ['fp' => [], 'segs' => []];
        }
        $segs = [];
        foreach (self::segments($tokens, $code, $lang) as $seg) {
            $fp = self::winnow(self::kgram_hashes(array_column($seg, 0)), $exclude);
            if ($fp) {
                $segs[] = ['fp' => $fp, 'size' => count($fp), 'from' => $seg[0][1], 'to' => end($seg)[1]];
            }
        }
        return ['fp' => self::winnow(self::kgram_hashes(array_column($tokens, 0)), $exclude), 'segs' => $segs];
    }

    /**
     * How much of the parts of A are in B: each part of A with the best part of B, weighted by its size.
     *
     * @param array $a segs of prints()
     * @param array $b segs of prints()
     * @return array [score 0..1, list of [part of A, best part of B, similarity]]
     */
    protected static function covered(array $a, array $b): array {
        $total = 0;
        $sum = 0.0;
        $matches = [];
        foreach ($a as $sa) {
            $best = 0.0;
            $with = null;
            foreach ($b as $sb) {
                $score = self::jaccard($sa['fp'], $sb['fp']);
                if ($score > $best) {
                    [$best, $with] = [$score, $sb];
                }
            }
            $total += $sa['size'];
            $sum += $sa['size'] * $best;
            $matches[] = [$sa, $with, $best];
        }
        return [$total > 0 ? $sum / $total : 0.0, $matches];
    }

    /**
     * Find pairs of submissions with similar code, highest first. The score is the larger of the similarity of the
     * whole programs and of their parts (functions in any order: the smaller of how much of A is in B and of B in A).
     *
     * @param array $submissions list of ['name' => string, 'code' => string]
     * @param string $lang
     * @param string $template starting code of the question (excluded from fingerprints)
     * @param float $threshold minimum similarity (0..1)
     * @param int $limit maximum pairs returned
     * @return array list of ['usera', 'userb', 'percent', 'shared', 'parts' => list of ['linesa', 'linesb', 'percent']]
     */
    public static function find_pairs(
        array $submissions,
        string $lang = 'c',
        string $template = '',
        float $threshold = self::THRESHOLD,
        int $limit = self::MAX_PAIRS
    ): array {
        $exclude = [];
        if (trim($template) !== '') {
            foreach (self::kgram_hashes(self::tokenize($template, $lang)) as $h) {
                $exclude[$h] = true;
            }
        }
        $items = [];
        foreach ($submissions as $s) {
            $p = self::prints((string) ($s['code'] ?? ''), $lang, $exclude);
            if (!empty($p['fp'])) {
                $items[] = ['name' => (string) ($s['name'] ?? ''), 'count' => count($p['fp'])] + $p;
            }
        }
        $pairs = [];
        $n = count($items);
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $pair = self::pair($items[$i], $items[$j], $threshold);
                if ($pair) {
                    $pairs[] = $pair;
                }
            }
        }
        usort($pairs, fn($x, $y) => $y['percent'] <=> $x['percent'] ?: $y['shared'] <=> $x['shared']);
        return array_slice($pairs, 0, $limit);
    }

    /**
     * One pair, or null below the threshold.
     *
     * @param array $a item of find_pairs
     * @param array $b item of find_pairs
     * @param float $threshold
     * @return array|null
     */
    protected static function pair(array $a, array $b, float $threshold): ?array {
        // Quick bound: programs of very different sizes cannot reach the threshold (with room for the parts).
        $min = min($a['count'], $b['count']);
        $max = max($a['count'], $b['count']);
        if ($max === 0 || ($min / $max) < $threshold * 0.8) {
            return null;
        }
        $whole = self::jaccard($a['fp'], $b['fp']);
        [$ab, $matches] = self::covered($a['segs'], $b['segs']);
        [$ba] = self::covered($b['segs'], $a['segs']);
        $score = max($whole, min($ab, $ba));
        if ($score < $threshold) {
            return null;
        }
        $parts = [];
        usort($matches, fn($x, $y) => $y[0]['size'] <=> $x[0]['size']);
        foreach ($matches as [$sa, $sb, $similar]) {
            if ($sb !== null && $similar >= $threshold && count($parts) < 5) {
                $parts[] = ['linesa' => $sa['from'] . '-' . $sa['to'], 'linesb' => $sb['from'] . '-' . $sb['to'],
                    'percent' => (int) round($similar * 100)];
            }
        }
        return ['usera' => $a['name'], 'userb' => $b['name'], 'percent' => (int) round($score * 100),
            'shared' => count(array_intersect_key($a['fp'], $b['fp'])), 'parts' => $parts];
    }
}

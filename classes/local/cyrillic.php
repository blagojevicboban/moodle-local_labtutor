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

namespace local_labtutor\local;

/**
 * Serbian Latin text in the Cyrillic script, with the words of the program left as they are.
 *
 * Small AI models write Serbian better in the Latin script and mix the scripts when they are asked for Cyrillic, so the
 * AI always answers in the Latin script and the answer is converted here.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cyrillic {
    /** Latin letters and digraphs with their Cyrillic letters. */
    const LETTERS = [
        'lj' => 'љ', 'nj' => 'њ', 'dž' => 'џ', 'a' => 'а', 'b' => 'б', 'c' => 'ц', 'č' => 'ч', 'ć' => 'ћ', 'd' => 'д',
        'đ' => 'ђ', 'e' => 'е', 'f' => 'ф', 'g' => 'г', 'h' => 'х', 'i' => 'и', 'j' => 'ј', 'k' => 'к', 'l' => 'л',
        'm' => 'м', 'n' => 'н', 'o' => 'о', 'p' => 'п', 'r' => 'р', 's' => 'с', 'š' => 'ш', 't' => 'т', 'u' => 'у',
        'v' => 'в', 'z' => 'з', 'ž' => 'ж',
    ];

    /** Words of the programming languages, SQL, shell and web tools, which are no Serbian words. */
    const KEYWORDS = ['abstract', 'async', 'await', 'base', 'bool', 'boolean', 'break', 'case', 'catch', 'char', 'chmod',
        'cin', 'class', 'commit', 'compiler', 'const', 'continue', 'cout', 'create', 'def', 'default', 'delete', 'dict',
        'distinct', 'div', 'double', 'drop', 'echo', 'elif', 'else', 'endl', 'enum', 'error', 'export', 'false', 'fetch',
        'finally', 'flex', 'float', 'for', 'foreach', 'from', 'function', 'get', 'grep', 'group', 'having', 'html', 'if',
        'import', 'include', 'inner', 'input', 'insert', 'int', 'interface', 'internal', 'join', 'lambda', 'left', 'len',
        'let', 'limit', 'long', 'main', 'margin', 'namespace', 'nand', 'new', 'nor', 'null', 'order', 'outer', 'override',
        'padding', 'pipe', 'print', 'printf', 'private', 'protected', 'public', 'range', 'return', 'right', 'rollback',
        'scanf', 'script', 'sealed', 'sed', 'select', 'set', 'span', 'static', 'std', 'string', 'struct', 'style', 'sudo',
        'super', 'table', 'throw', 'true', 'tuple', 'union', 'update', 'using', 'values', 'var', 'virtual', 'void',
        'warning', 'where', 'while', 'xor'];

    /** Common Serbian words that can also be names in a program: in a sentence they are Serbian. */
    const WORDS = ['a', 'i', 'k', 'o', 's', 'u', 'ako', 'da', 'do', 'ili', 'je', 'na', 'ne', 'od', 'on', 'po', 'sa', 'se',
        'su', 'ta', 'to', 'za', 'funkcija', 'klasa', 'kod', 'metod', 'metoda', 'petlja', 'program', 'uslov'];

    /**
     * The text in the Cyrillic script.
     *
     * @param string $text Serbian text in the Latin script, or with both scripts mixed
     * @param string $work the program of the student: its names stay in the Latin script
     * @return string
     */
    public static function from_latin(string $text, string $work = ''): string {
        // Comments and texts in quotes are sentences, not names of the program.
        $code = preg_replace(['~/\*.*?\*/~su', '~(//|#).*$~mu', '~"[^"\n]*"|\'[^\'\n]*\'~u'], ' ', $work) ?? '';
        preg_match_all('~[\p{L}_][\p{L}\p{N}_]*~u', $code, $matches);
        $names = array_flip($matches[0]);
        // Text in backticks is code; the browser removes the backticks.
        return preg_replace_callback(
            '~\x60[^\x60]*\x60|[\p{L}\p{N}_]+~u',
            static function (array $match) use ($text, $names): string {
                [$word, $offset] = $match[0];
                $after = substr($text, $offset + strlen($word), 5);
                // Both sides of a dot without a space: Math.Min.
                $dotted = preg_match('~^\.[A-Za-z_]~', $after) || preg_match('~[A-Za-z0-9_)]\.$~', substr($text, 0, $offset));
                $next = $dotted ? '.' : trim(substr($after, 0, 1), '.');
                $before = rtrim(substr($text, 0, $offset));
                $starts = $before === '' || preg_match('~[.!?:]$~', $before);
                return self::is_code($word, $next, $starts, $names) ? $word : self::word($word);
            },
            $text,
            -1,
            $count,
            PREG_OFFSET_CAPTURE
        ) ?? $text;
    }

    /**
     * The text in the Latin script, for the AI.
     *
     * @param string $text
     * @return string
     */
    public static function to_latin(string $text): string {
        $map = array_flip(self::LETTERS);
        foreach (self::LETTERS as $latin => $letter) {
            $map[\core_text::strtoupper($letter)] = \core_text::strtotitle($latin);
        }
        return strtr($text, $map);
    }

    /**
     * Does the word belong to the program and not to the sentence?
     *
     * @param string $word
     * @param string $next the character after the word, a dot when the word is a part of a name with dots
     * @param bool $starts is the word the first of its sentence
     * @param array $names names in the program of the student, as keys
     * @return bool
     */
    private static function is_code(string $word, string $next, bool $starts, array $names): bool {
        if ($word[0] === "\x60") {
            return true;
        }
        if (preg_match('~\p{Cyrillic}~u', $word)) {
            return false;
        }
        // C# and C++, a call, a digit or underscore, a letter Serbian does not have, SQL and WriteLine.
        if ($next === '(' || $next === '.' || (strlen($word) === 1 && ($next === '#' || $next === '+'))) {
            return true;
        }
        if (preg_match('~[\p{N}_qwxyQWXY]|^\p{Lu}{2,}$|\p{Ll}\p{Lu}~u', $word) || in_array($word, self::KEYWORDS, true)) {
            return true;
        }
        if (!isset($names[$word])) {
            return false;
        }
        $lower = \core_text::strtolower($word);
        return !in_array($lower, self::WORDS, true) || ($word !== $lower && !$starts);
    }

    /**
     * One word in the Cyrillic script.
     *
     * @param string $word
     * @return string
     */
    private static function word(string $word): string {
        // Two letters that are no digraph: nadživeti, injekcija, konjunkcija.
        $word = preg_replace(['~^(nad|pod)(?=ž)~iu', '~^(in)(?=jek)~iu', '~^(kon)(?=j[u][gn])~iu'], "$1\u{200C}", $word);
        $map = [];
        foreach (self::LETTERS as $latin => $letter) {
            $upper = \core_text::strtoupper($letter);
            $map[$latin] = $letter;
            $map[\core_text::strtotitle($latin)] = $upper;
            $map[\core_text::strtoupper($latin)] = $upper;
        }
        return str_replace("\u{200C}", '', strtr($word, $map));
    }
}

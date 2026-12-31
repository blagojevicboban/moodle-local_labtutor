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
 * What the Listen button says and with which voice of the browser. Pure functions, without Moodle or the DOM, so that
 * tests/speech.test.mjs can run them in Node.
 *
 * @module     local_labtutor/speech
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** Languages close enough to read the text when the browser has no voice for its own language, the best first. */
const FALLBACKS = {sr: ['hr', 'bs']};

/** Comparison, logical and step operators of the code in the hints, with the string that says them. */
const OPERATORS = {
    '<=': 'say_le', '≤': 'say_le',
    '>=': 'say_ge', '≥': 'say_ge',
    '==': 'say_eq', '===': 'say_eq',
    '!=': 'say_ne', '!==': 'say_ne', '≠': 'say_ne',
    '&&': 'say_and',
    '||': 'say_or',
    '++': 'say_inc',
    '--': 'say_dec',
};

/** Serbian Cyrillic letters in the Latin script. */
const LATIN = {
    'а': 'a', 'б': 'b', 'в': 'v', 'г': 'g', 'д': 'd', 'ђ': 'đ', 'е': 'e', 'ж': 'ž', 'з': 'z', 'и': 'i',
    'ј': 'j', 'к': 'k', 'л': 'l', 'љ': 'lj', 'м': 'm', 'н': 'n', 'њ': 'nj', 'о': 'o', 'п': 'p', 'р': 'r',
    'с': 's', 'т': 't', 'ћ': 'ć', 'у': 'u', 'ф': 'f', 'х': 'h', 'ц': 'c', 'ч': 'č', 'џ': 'dž', 'ш': 'š',
};

/** The strings speakable() needs. */
export const SAY_KEYS = ['say_and', 'say_dec', 'say_eq', 'say_ge', 'say_inc', 'say_le', 'say_ne', 'say_or'];

/**
 * The language without the script or the region: sr for sr_lt, sr_cr and sr-RS.
 *
 * @param {string} code
 * @returns {string}
 */
const baseOf = (code) => code.split(/[-_]/)[0].toLowerCase();

/**
 * Pick the voice for a Moodle language code, preferring natural voices. Serbian falls back to a Croatian or Bosnian voice.
 *
 * @param {Array<{name: string, lang: string}>} voices the voices of the browser
 * @param {string} moodlelang
 * @returns {?Object} null when no voice can read the language
 */
export const pickVoice = (voices, moodlelang) => {
    const base = baseOf(moodlelang);
    for (const code of [base, ...(FALLBACKS[base] || [])]) {
        const matching = voices.filter((v) => baseOf(v.lang) === code);
        if (matching.length) {
            return matching.find((v) => /natural|online/i.test(v.name)) || matching[0];
        }
    }
    return null;
};

/**
 * Serbian Cyrillic text in the Latin script; other characters stay.
 *
 * @param {string} text
 * @returns {string}
 */
export const toLatin = (text) => text.replace(/[\u0400-\u04FF]/g, (letter) => {
    const lower = letter.toLowerCase();
    const latin = LATIN[lower];
    if (!latin) {
        return letter;
    }
    return letter === lower ? latin : latin[0].toUpperCase() + latin.slice(1);
});

/**
 * Remove common Markdown markers other than single-backtick inline code (fenced code, bold, headings). Code stays as
 * it is: a power (a**2 + b**2) and a Python name such as __init__ are not bold text.
 *
 * @param {string} text
 * @returns {string}
 */
const stripBlockAndBold = (text) => text
    .replace(/```[^\n]*\n?([\s\S]*?)```/g, '$1')
    .replace(/(^|[^\p{L}\p{N}_)\]*])\*\*(?=[^\s*])([^*\n]*[^\s*])\*\*(?![\p{L}\p{N}_(*])/gmu, '$1$2')
    .replace(/^#{1,6}\s+/gm, '')
    .trim();

/**
 * Remove common Markdown markers (fenced/inline code, bold, headings). Code stays as it is: a power (a**2 + b**2) and a
 * Python name such as __init__ are not bold text.
 *
 * @param {string} text
 * @returns {string}
 */
export const plainText = (text) => stripBlockAndBold(text).replace(/`([^`\n]+)`/g, '$1').trim();

/**
 * Split cleaned tutor text into plain text and single-backtick inline code segments for safe DOM rendering.
 *
 * @param {string} text
 * @returns {Array<{code: boolean, text: string}>}
 */
export const inlineSegments = (text) => {
    const cleaned = stripBlockAndBold(text);
    const parts = [];
    const re = /`([^`\n]+)`/g;
    let last = 0;
    let match = re.exec(cleaned);
    while (match !== null) {
        if (match.index > last) {
            parts.push({code: false, text: cleaned.slice(last, match.index)});
        }
        parts.push({code: true, text: match[1]});
        last = re.lastIndex;
        match = re.exec(cleaned);
    }
    if (last < cleaned.length) {
        parts.push({code: false, text: cleaned.slice(last)});
    }
    return parts;
};

/**
 * The text as the voice should read it: comparison operators in words, and Serbian Cyrillic in the Latin script when a
 * voice of another language reads it.
 *
 * @param {string} text
 * @param {Object<string, string>} words the strings of SAY_KEYS
 * @param {string} moodlelang language of the text
 * @param {string} voicelang language of the voice
 * @returns {string}
 */
export const speakable = (text, words, moodlelang, voicelang) => {
    // A whole run of operator characters is matched, so =>, >>= or --- is never read as a known operator.
    const said = plainText(text).replace(/ *([<>=!≤≥≠&|]+|\++|-+) */g, (all, operator) => (Object.hasOwn(OPERATORS, operator)
        ? ` ${words[OPERATORS[operator]]} ` : all)).replace(/ +([.,;:!?])/g, '$1').trim();
    return baseOf(moodlelang) === 'sr' && baseOf(voicelang) !== 'sr' ? toLatin(said) : said;
};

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
 * Tests of the Listen button's text and voice: node --test tests/speech.test.mjs
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import {test} from 'node:test';

// The AMD source is an ES module in a .js file without a package.json, so it is loaded as a data URL.
const source = readFileSync(new URL('../amd/src/speech.js', import.meta.url));
const {inlineSegments, pickVoice, plainText, speakable, toLatin} =
    await import(`data:text/javascript;base64,${source.toString('base64')}`);

const words = {
    'say_and': 'i',
    'say_dec': 'minus minus',
    'say_eq': 'jednako',
    'say_ge': 'veće ili jednako',
    'say_inc': 'plus plus',
    'say_le': 'manje ili jednako',
    'say_ne': 'nije jednako',
    'say_or': 'ili',
};
const voice = (name, lang) => ({name, lang});
const en = voice('Zira', 'en-US');
const hr = voice('Matej', 'hr-HR');
const bs = voice('Goran', 'bs_BA');
const sr = voice('Sophie', 'sr-RS');
const srNatural = voice('Nicholas Online (Natural)', 'sr-Latn-RS');

test('a voice of the language itself wins, a natural one first', () => {
    assert.equal(pickVoice([en, hr, sr, srNatural], 'sr_lt'), srNatural);
    assert.equal(pickVoice([hr, sr], 'sr_cr'), sr);
});

test('Serbian falls back to Croatian, then Bosnian', () => {
    assert.equal(pickVoice([en, bs, hr], 'sr_cr'), hr);
    assert.equal(pickVoice([en, bs], 'sr_lt'), bs);
});

test('no voice for the language, and no fallback for other languages', () => {
    assert.equal(pickVoice([en], 'sr_lt'), null);
    assert.equal(pickVoice([], 'en'), null);
    assert.equal(pickVoice([sr, hr], 'mk'), null);
});

test('comparison, logical and step operators are read in words', () => {
    assert.equal(speakable('Uslov i <= n, a==b.', words, 'sr_lt', 'sr-RS'), 'Uslov i manje ili jednako n, a jednako b.');
    assert.equal(speakable('x≥0 i y !== 1', words, 'sr_lt', 'sr-RS'), 'x veće ili jednako 0 i y nije jednako 1');
    assert.equal(speakable('a && b || c', words, 'sr_lt', 'sr-RS'), 'a i b ili c');
    assert.equal(speakable('Povećaj i++ ili smanji j--.', words, 'sr_lt', 'sr-RS'), 'Povećaj i plus plus ili smanji j minus minus.');
});

test('other code stays as it is', () => {
    for (const text of ['x => x + 1', 'a >>= 1', 'n = 5', 'vector<int> v', 'a <=> b', 'a - b', '---', 'Bravo!']) {
        assert.equal(speakable(text, words, 'sr_lt', 'sr-RS'), text);
    }
});

test('Cyrillic is changed only for a voice of another language', () => {
    assert.equal(speakable('Његов џеп', words, 'sr_cr', 'hr-HR'), 'Njegov džep');
    assert.equal(speakable('Његов џеп', words, 'sr_cr', 'sr-RS'), 'Његов џеп');
    assert.equal(speakable('Петља', words, 'mk', 'bg-BG'), 'Петља');
    assert.equal(toLatin('Љубав, Ђурђевак, чвор, ЋУП n1'), 'Ljubav, Đurđevak, čvor, ĆUP n1');
});

test('plainText strips Markdown while keeping code operators intact', () => {
    assert.equal(plainText('Proveri **uslov** u `for` petlji.'), 'Proveri uslov u for petlji.');
    assert.equal(plainText('### Savet\nKoristi `i <= n`.'), 'Savet\nKoristi i <= n.');
    assert.equal(plainText('```cpp\nint x = a * b;\n```'), 'int x = a * b;');
    assert.equal(plainText('Proizvod a * b i pokazivač int *p ostaju isti.'), 'Proizvod a * b i pokazivač int *p ostaju isti.');
    assert.equal(plainText('**Uslov** nije dobar, (**vidi**).'), 'Uslov nije dobar, (vidi).');
    for (const text of ['a**2 + b**2 == c**2', '2**3**4', 'metoda __init__ i __name__', 'f(**a) i g(**b)']) {
        assert.equal(plainText(text), text);
    }
});

test('inlineSegments splits single-backtick code while cleaning block Markdown', () => {
    assert.deepEqual(inlineSegments('Dodajte `override` u klasi `Ucenik`.'), [
        {code: false, text: 'Dodajte '},
        {code: true, text: 'override'},
        {code: false, text: ' u klasi '},
        {code: true, text: 'Ucenik'},
        {code: false, text: '.'},
    ]);
    assert.deepEqual(inlineSegments('Proveri **uslov** `i <= n`.'), [
        {code: false, text: 'Proveri uslov '},
        {code: true, text: 'i <= n'},
        {code: false, text: '.'},
    ]);
    assert.deepEqual(inlineSegments('Bez koda'), [{code: false, text: 'Bez koda'}]);
});

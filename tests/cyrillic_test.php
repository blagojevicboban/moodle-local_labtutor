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

namespace local_labtutor;

use local_labtutor\local\cyrillic;

/**
 * Tests of the conversion of Serbian text to the Cyrillic script.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_labtutor\local\cyrillic
 */
final class cyrillic_test extends \advanced_testcase {
    /** The program of the student. */
    const WORK = "using System;\nclass Ucenik : Osoba\n{\n    // metoda koja vraca tekst\n" .
        "    public string Ime(string ime) { return \"Zdravo svima\" + ime; }\n}\nclass Program { int i, zbir; }";

    /**
     * Answers of the AI and what the student reads.
     *
     * @return array
     */
    public static function answers(): array {
        return [
            'letters' => ['Ljudi, njihov džep, đak, šta, čaša, žuć, LJUBAV.', 'Људи, њихов џеп, ђак, шта, чаша, жућ, LJUBAV.'],
            'no digraph' => ['Nadživeti, injekcija, konjunkcija, nadjačati.', 'Надживети, инјекција, конјункција, надјачати.'],
            'keywords' => ['Dodajte override, pa return.', 'Додајте override, па return.'],
            'names' => ['U klasi Ucenik promenljiva zbir nije dobra.', 'У класи Ucenik променљива zbir није добра.'],
            'ending' => ['Pogledajte klasu Ucenik-a.', 'Погледајте класу Ucenik-а.'],
            'calls' => ['Metoda Ime() i Console.WriteLine rade.', 'Метода Ime() и Console.WriteLine раде.'],
            'dots' => ['Koristite Math.Min ovde. Kraj.', 'Користите Math.Min овде. Крај.'],
            'serbian words' => ['Program ima metodu i vraca tekst svima.', 'Програм има методу и враца текст свима.'],
            'name in the sentence' => ['Klasa Program je dobra.', 'Класа Program је добра.'],
            'language and message' => ['U C# greška CS0533 kaže to.', 'У C# грешка CS0533 каже то.'],
            'backticks' => ["Promenite \x60x = broj\x60 ovde.", "Промените \x60x = broj\x60 овде."],
            'mixed scripts' => ['Прилагоди се на заhtеве класе.', 'Прилагоди се на захтеве класе.'],
            'sql and shell keywords' => ['Proverite join, having, grep i chmod.', 'Проверите join, having, grep и chmod.'],
        ];
    }

    /**
     * Sentences become Cyrillic, the program does not.
     *
     * @dataProvider answers
     * @param string $latin
     * @param string $expected
     */
    public function test_from_latin(string $latin, string $expected): void {
        $this->assertSame($expected, cyrillic::from_latin($latin, self::WORK));
    }

    /**
     * Cyrillic questions reach the AI in the Latin script.
     */
    public function test_to_latin(): void {
        $this->assertSame('Šta je Ljubav, džep i override?', cyrillic::to_latin('Шта је Љубав, џеп и override?'));
    }
}

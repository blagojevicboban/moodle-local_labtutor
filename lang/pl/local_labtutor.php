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
 * Strings of local_labtutor, pl.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'AI jest zajęta innymi uczniami. Oto podpowiedź oparta na regułach; zapytaj ponownie za minutę.';
$string['aifailed'] = 'AI nie mogło teraz odpowiedzieć.';
$string['aioff'] = 'Pomoc AI nie jest tutaj dostępna.';
$string['aipolicy'] = 'Najpierw zaakceptuj politykę AI tej witryny.';
$string['ask'] = 'Zapytaj: {$a}';
$string['asking'] = '{$a} myśli...';
$string['avatarlabel'] = 'Tutor {$a}';
$string['cachedef_requests'] = 'Zapytania do tutora w ostatniej godzinie';
$string['chip_check'] = 'Co sprawdzić najpierw?';
$string['chip_error'] = 'Wyjaśnij błąd';
$string['chip_example'] = 'Mały przykład testowy';
$string['clear'] = 'Nowa rozmowa';
$string['close'] = 'Zamknij';
$string['compact'] = 'Zmniejsz przycisk';
$string['courselimit'] = 'Zapytań na kurs na godzinę';
$string['courselimit_desc'] = 'Maksymalna liczba zapytań AI wszystkich użytkowników w jednym kursie na godzinę (0: bez limitu). Każda podpowiedź AI wywołuje dostawcę AI witryny i może generować koszty; ustaw limity na użytkownika i na kurs.';
$string['courselimitreached'] = 'Ten kurs osiągnął limit {$a} podpowiedzi w ostatniej godzinie. Spróbuj ponownie później.';
$string['disclosure'] = 'Tutor AI inspirowany Nikolą Teslą. Daje podpowiedzi, nie gotowe rozwiązania, i może się mylić.';
$string['disclosure_other'] = 'Tutor AI. Daje podpowiedzi, nie gotowe rozwiązania, i może się mylić.';
$string['disclosure_rules'] = 'Tutor inspirowany Nikolą Teslą. Daje podpowiedzi oparte na regułach, bez AI, i może się mylić.';
$string['disclosure_rules_other'] = 'Tutor, który daje podpowiedzi oparte na regułach, bez AI, i może się mylić.';
$string['dockleft'] = 'Przenieś w lewo';
$string['dockright'] = 'Przenieś w prawo';
$string['emptywork'] = 'Najpierw napisz lub zbuduj coś, a potem poproś o podpowiedź.';
$string['enabled'] = 'Włącz tutora';
$string['enabled_desc'] = 'Wyświetla postać tutora w laboratoriach. W quizach tylko wtedy, gdy nauczyciel włączy opcję w pytaniu. Domyślnie wyłączone.';
$string['eventhintrequested'] = 'Poproszono o wskazówkę tutora laboratorium';
$string['expand'] = 'Rozwiń przycisk';
$string['fallback1'] = 'Przeczytaj zadanie jeszcze raz. Co program powinien robić, a co robi teraz? Powiedz to jednym zdaniem.';
$string['fallback2'] = 'Uruchom program na bardzo małym przykładzie i porównaj wynik z oczekiwanym. Pierwsze miejsce, gdzie się różnią, wymaga sprawdzenia.';
$string['fallback3'] = 'Przejdź przez program linia po linii na tym małym przykładzie i zapisuj wartość każdej zmiennej po każdej linii. Linia, po której wartość nie zgadza się z oczekiwaną, wymaga zmiany.';
$string['followup'] = 'Zadaj dodatkowe pytanie';
$string['followup_placeholder'] = 'Zadaj krótkie pytanie o tę podpowiedź...';
$string['labhint1'] = 'Przeczytaj zadanie jeszcze raz. Jaki powinien być wynik, a co masz teraz? Powiedz to jednym zdaniem.';
$string['labhint2'] = 'Zmień tylko jedną rzecz, zobacz, co się stanie, i porównaj to z tym, czego oczekujesz. Pierwsza różnica wskazuje miejsce, któremu trzeba się przyjrzeć.';
$string['labhint3'] = 'Przejdź przez swoją pracę krok po kroku od początku i przy każdym kroku powiedz, co powinien robić, a potem to sprawdź. Pierwszy krok, który nie jest zgodny z oczekiwaniem, trzeba zmienić.';
$string['labtutor:ask'] = 'Poproś tutora laboratorium o podpowiedź';
$string['levelbadge'] = 'Podpowiedź {$a->level} z {$a->max}';
$string['limit'] = 'Zapytań na godzinę';
$string['limit_desc'] = 'Maksymalna liczba zapytań AI jednego użytkownika w ciągu godziny (0: bez limitu).';
$string['limitreached'] = 'Poproszono o {$a} podpowiedzi w ostatniej godzinie, co jest dozwolonym maksimum. Spróbuj ponownie później.';
$string['listen'] = 'Słuchaj';
$string['mode_ai'] = 'AI';
$string['mode_paused'] = 'Wstrzymano';
$string['mode_rules'] = 'Reguły';
$string['morehelp'] = 'Więcej pomocy';
$string['name'] = 'Imię tutora';
$string['name_desc'] = 'Imię wyświetlane na przycisku tutora i w dymku.';
$string['openquiz'] = 'Podpowiedzi AI są wstrzymane, dopóki masz otwarte podejście do quizu bez podpowiedzi AI. Zakończ quiz „{$a}”, aby ponownie korzystać z AI; w międzyczasie oto podpowiedzi oparte na regułach.';
$string['parallel'] = 'Jednoczesne żądania AI';
$string['parallel_desc'] = 'Ile żądań AI wszystkich użytkowników może działać jednocześnie (0: bez limitu). Powyżej limitu uczeń od razu otrzymuje podpowiedź opartą na regułach, zamiast czekać. Dla modelu AI na własnym serwerze podaj około 20 podzielone przez liczbę sekund jednej odpowiedzi, na przykład 5; dla dostawcy w chmurze pozostaw 0.';
$string['pluginname'] = 'Tutor laboratorium';
$string['privacy:metadata:core_ai'] = 'Tutor laboratorium sam nie przechowuje żadnych danych. Gdy odpowiada AI witryny, treść zadania i praca ucznia są wysyłane do dostawcy AI, a zapytanie rejestruje podsystem AI Moodle.';
$string['runfirst'] = 'Najpierw uruchom program, a potem zapytaj mnie ponownie. Gdy widzę, co wypisuje lub jaki błąd zgłasza, podpowiedź jest dokładniejsza.';
$string['say_and'] = 'i';
$string['say_dec'] = 'minus minus';
$string['say_eq'] = 'równa się';
$string['say_ge'] = 'jest większe lub równe';
$string['say_inc'] = 'plus plus';
$string['say_le'] = 'jest mniejsze lub równe';
$string['say_ne'] = 'nie równa się';
$string['say_or'] = 'lub';
$string['send'] = 'Zapytaj';
$string['speech'] = 'Czytaj odpowiedzi na głos';
$string['speech_browser'] = 'Głos przeglądarki';
$string['speech_desc'] = 'Wyświetla przycisk Słuchaj pod każdą odpowiedzią tutora. Używa głosu przeglądarki ucznia; bez odpowiedniego głosu przycisk jest ukryty. Niektóre przeglądarki (na przykład Edge) korzystają z usługi głosowej online swojego producenta, więc tekst odpowiedzi może opuścić urządzenie. Odczytywana jest tylko odpowiedź tutora, nigdy praca ucznia.';
$string['speech_off'] = 'Wyłączone';
$string['speechrate'] = 'Prędkość czytania: {$a}x';
$string['status'] = 'Status';
$string['status_ai'] = 'Aktywny z dostawcą AI (generowanie tekstu jest dostępne).';
$string['status_coursehint'] = 'Skonfiguruj dostawców w <a href="{$a}">Administracja serwisu → Ogólne → AI</a>. Nauczyciele mogą wyłączyć AI dla kursu (Moodle 5.1+) lub ukryć tutora uprawnieniem <code>local/labtutor:ask</code>.';
$string['status_off'] = 'Tutor jest wyłączony.';
$string['status_rules'] = 'Aktywny tylko w trybie reguł (brak włączonego dostawcy AI generowania tekstu lub AI jest wyłączona).';
$string['stoplisten'] = 'Zatrzymaj';
$string['timeout'] = 'AI odpowiada zbyt długo. Przełączam na podpowiedzi oparte na regułach.';
$string['typing'] = 'Myśli';
$string['useai'] = 'Użyj AI witryny';
$string['useai_desc'] = 'Z dostawcą AI witryny (Administracja witryny, Ogólne, AI) tutor odpowiada na pytania o pracę ucznia. Bez niego lub po wyłączeniu daje tylko podpowiedzi oparte na regułach.';
$string['userules'] = 'Użyj reguł';

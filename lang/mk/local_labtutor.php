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
 * Strings of local_labtutor, mk.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aifailed'] = 'Вештачката интелигенција моментално не можеше да одговори.';
$string['aioff'] = 'АИ помошта не е достапна овде.';
$string['aipolicy'] = 'Прво прифатете ја АИ политиката на сајтот.';
$string['ask'] = 'Прашај: {$a}';
$string['asking'] = '{$a} размислува...';
$string['avatarlabel'] = 'Тутор {$a}';
$string['cachedef_requests'] = 'Барања до туторот во последниот час';
$string['chip_check'] = 'Што да проверам прво?';
$string['chip_error'] = 'Објасни ја грешката';
$string['chip_example'] = 'Мал тест пример';
$string['clear'] = 'Нов разговор';
$string['close'] = 'Затвори';
$string['compact'] = 'Смали копче';
$string['courselimit'] = 'Барања по курс на час';
$string['courselimit_desc'] = 'Најмногу АИ барања од сите корисници во еден курс за еден час (0: без ограничување). Секој АИ наговештај го повикува АИ провајдерот на сајтот и може да создаде трошок; поставете лимити по корисник и по курс.';
$string['courselimitreached'] = 'Овој курс го достигна ограничувањето од {$a} наговештаи во последниот час. Обидете се подоцна.';
$string['disclosure'] = 'АИ тутор инспириран од Никола Тесла. Дава наговештаи, не готови решенија, и може да погреши.';
$string['disclosure_other'] = 'АИ тутор. Дава наговештаи, не решенија, и може да погреши.';
$string['disclosure_rules'] = 'Тутор инспириран од Никола Тесла. Дава наговештаи по правила, без АИ, и може да погреши.';
$string['disclosure_rules_other'] = 'Тутор кој дава наговештаи по правила, без АИ, и може да погреши.';
$string['dockleft'] = 'Премести лево';
$string['dockright'] = 'Премести десно';
$string['emptywork'] = 'Прво напишете или направете нешто, па потоа побарајте наговештај.';
$string['enabled'] = 'Вклучи тутор';
$string['enabled_desc'] = 'Го прикажува ликот на туторот во лабораториите. Во квизови само кога наставникот ќе ја вклучи опцијата по прашање. Стандардно исклучено.';
$string['eventhintrequested'] = 'Побарана насока од туторот на лабораторијата';
$string['expand'] = 'Прошири копче';
$string['fallback1'] = 'Прочитајте ја задачата уште еднаш. Што треба да прави програмата, а што прави сега? Кажете го тоа во една реченица.';
$string['fallback2'] = 'Извршете ја програмата со многу мал пример и споредете го резултатот со очекуваниот. Првото место каде се разликуваат е местото што треба да го проверите.';
$string['fallback3'] = 'Поминете низ програмата ред по ред со тој мал пример и запишете ја вредноста на секоја променлива по секој ред. Редот по кој вредноста не е очекуваната треба да се смени.';
$string['followup'] = 'Поставете дополнително прашање';
$string['followup_placeholder'] = 'Поставете кратко прашање за овој наговештај...';
$string['labtutor:ask'] = 'Прашај го туторот на лабораторијата за наговештај';
$string['levelbadge'] = 'Наговештај {$a->level} од {$a->max}';
$string['limit'] = 'Барања на час';
$string['limit_desc'] = 'Најмногу АИ барања што еден корисник може да ги испрати за еден час (0: без ограничување).';
$string['limitreached'] = 'Побаравте {$a} наговештаи во последниот час, што е дозволениот максимум. Обидете се подоцна.';
$string['listen'] = 'Слушај';
$string['mode_ai'] = 'AI';
$string['mode_paused'] = 'Паузирано';
$string['mode_rules'] = 'Правила';
$string['morehelp'] = 'Повеќе помош';
$string['name'] = 'Име на туторот';
$string['name_desc'] = 'Името што се прикажува на копчето на туторот и во облачето.';
$string['openquiz'] = 'АИ наговештаите се паузирани додека имаш отворен обид за квиз без АИ наговештаи. Заврши го квизот „{$a}“ за повторно да користиш АИ; во меѓувреме еве наговештаи по правила.';
$string['pluginname'] = 'Тутор на лабораторијата';
$string['privacy:metadata:core_ai'] = 'Туторот на лабораторијата сам не чува податоци. Кога одговара АИ на сајтот, задачата и работата на ученикот се испраќаат до АИ провајдерот, а барањето го бележи АИ подсистемот на Moodle.';
$string['runfirst'] = 'Прво извршете ја програмата, па прашајте ме повторно. Кога ќе видам што испишува или која грешка ја пријавува, наговештајот е поточен.';
$string['say_and'] = 'и';
$string['say_dec'] = 'минус минус';
$string['say_eq'] = 'е еднакво на';
$string['say_ge'] = 'е поголемо или еднакво на';
$string['say_inc'] = 'плус плус';
$string['say_le'] = 'е помало или еднакво на';
$string['say_ne'] = 'не е еднакво на';
$string['say_or'] = 'или';
$string['send'] = 'Прашај';
$string['speech'] = 'Читај ги одговорите наглас';
$string['speech_browser'] = 'Глас на прелистувачот';
$string['speech_desc'] = 'Прикажува копче Слушај под секој одговор на туторот. Го користи гласот на прелистувачот на ученикот; без соодветен глас копчето е скриено. Некои прелистувачи (на пример Edge) користат мрежна говорна услуга од својот производител, па текстот на одговорот може да го напушти уредот. Се чита само одговорот на туторот, никогаш работата на ученикот.';
$string['speech_off'] = 'Исклучено';
$string['speechrate'] = 'Брзина на читање: {$a}x';
$string['status'] = 'Статус';
$string['status_ai'] = 'Активен со AI провајдер (генерирањето текст е достапно).';
$string['status_coursehint'] = 'Поставете провајдери во <a href="{$a}">Администрација на сајтот → Општо → AI</a>. Наставниците можат да исклучат AI по курс (Moodle 5.1+) или да го скријат туторот преку дозволата <code>local/labtutor:ask</code>.';
$string['status_off'] = 'Туторот е исклучен.';
$string['status_rules'] = 'Активен само по правила (нема вклучен AI провајдер за генерирање текст или AI е исклучена).';
$string['stoplisten'] = 'Запри';
$string['timeout'] = 'На вештачката интелигенција ѝ треба премногу време. Преминувам на насоки по правила.';
$string['typing'] = 'Размислува';
$string['useai'] = 'Користи ја АИ на сајтот';
$string['useai_desc'] = 'Со АИ провајдер на сајтот (Администрација на сајтот, Општо, АИ) туторот одговара на прашања за работата. Без него или кога е исклучено, туторот дава наговештаи само по правила.';
$string['userules'] = 'Користи правила';

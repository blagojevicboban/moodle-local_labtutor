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
 * Strings of local_labtutor, sr_cr.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aifailed'] = 'Вештачка интелигенција тренутно није могла да одговори.';
$string['aioff'] = 'Помоћ вештачке интелигенције није доступна овде.';
$string['aipolicy'] = 'Прво прихватите политику вештачке интелигенције сајта.';
$string['ask'] = 'Питај: {$a}';
$string['asking'] = '{$a} размишља...';
$string['avatarlabel'] = 'Тутор {$a}';
$string['cachedef_requests'] = 'Захтеви тутору у последњем сату';
$string['chip_check'] = 'Шта прво да проверим?';
$string['chip_error'] = 'Објасни грешку';
$string['chip_example'] = 'Мали тест пример';
$string['clear'] = 'Нови разговор';
$string['close'] = 'Затвори';
$string['compact'] = 'Смањи дугме';
$string['courselimit'] = 'Захтева по курсу на сат';
$string['courselimit_desc'] = 'Највише АИ захтева свих корисника у једном курсу у једном сату (0: без ограничења). Сваки АИ наговештај позива АИ провајдера сајта и може стварати трошак; подесите лимите по кориснику и по курсу ради контроле трошкова.';
$string['courselimitreached'] = 'Овај курс је достигао ограничење од {$a} наговештаја у последњем сату. Покушајте касније.';
$string['disclosure'] = 'АИ тутор по узору на Николу Теслу. Даје наговештаје, не решења, и може да погреши.';
$string['disclosure_other'] = 'АИ тутор. Даје наговештаје, не решења, и може да погреши.';
$string['disclosure_rules'] = 'Тутор по узору на Николу Теслу. Даје наговештаје по правилима, не преко вештачке интелигенције, и може да погреши.';
$string['disclosure_rules_other'] = 'Тутор који даје наговештаје по правилима, не преко вештачке интелигенције, и може да погреши.';
$string['dockleft'] = 'Помери лево';
$string['dockright'] = 'Помери десно';
$string['emptywork'] = 'Прво напишите или направите нешто, па онда затражите наговештај.';
$string['enabled'] = 'Укључи тутора';
$string['enabled_desc'] = 'Приказује лик тутора у лабораторијама. У квизовима само кад наставник укључи опцију по питању. Подразумевано искључено.';
$string['eventhintrequested'] = 'Затражен наговештај тутора лабораторије';
$string['expand'] = 'Прошири дугме';
$string['fallback1'] = 'Прочитајте задатак још једном. Шта програм треба да ради, а шта ради сада? Реците то у једној реченици.';
$string['fallback2'] = 'Покрените програм са врло малим примером и упоредите резултат са очекиваним. Прво место на коме се разликују је место које треба погледати.';
$string['fallback3'] = 'Прођите кроз програм ред по ред са тим малим примером и запишите вредност сваке променљиве после сваког реда. Ред после кога вредност није она коју сте очекивали је онај који треба мењати.';
$string['followup'] = 'Поставите додатно питање';
$string['followup_placeholder'] = 'Поставите кратко питање о овом наговештају...';
$string['labtutor:ask'] = 'Питај тутора лабораторије за наговештај';
$string['levelbadge'] = 'Наговештај {$a->level} од {$a->max}';
$string['limit'] = 'Захтева на сат';
$string['limit_desc'] = 'Највише захтева вештачкој интелигенцији које један корисник може да пошаље у једном сату (0: без ограничења).';
$string['limitreached'] = 'Тражили сте {$a} наговештаја у последњем сату, што је највише дозвољено. Покушајте касније.';
$string['listen'] = 'Слушај';
$string['mode_ai'] = 'AI';
$string['mode_paused'] = 'Паузирано';
$string['mode_rules'] = 'Правила';
$string['morehelp'] = 'Више помоћи';
$string['name'] = 'Име тутора';
$string['name_desc'] = 'Име које се види на дугмету тутора и у облачићу.';
$string['openquiz'] = 'АИ наговештаји су паузирани док имате отворен покушај квиза без АИ наговештаја. Завршите квиз „{$a}“ да би поново користили АИ; у међувремену ево наговештаја по правилима.';
$string['pluginname'] = 'Тутор лабораторије';
$string['privacy:metadata:core_ai'] = 'Тутор лабораторије сам не чува податке. Када одговара вештачка интелигенција сајта, задатак и рад ученика шаљу се провајдеру, а захтев бележи АИ подсистем Moodle-а.';
$string['runfirst'] = 'Прво покрените програм, па ме поново питајте. Када видим шта исписује или коју грешку пријављује, наговештај је тачнији.';
$string['say_and'] = 'и';
$string['say_dec'] = 'минус минус';
$string['say_eq'] = 'једнако';
$string['say_ge'] = 'веће или једнако';
$string['say_inc'] = 'плус плус';
$string['say_le'] = 'мање или једнако';
$string['say_ne'] = 'није једнако';
$string['say_or'] = 'или';
$string['send'] = 'Питај';
$string['speech'] = 'Читај одговоре наглас';
$string['speech_browser'] = 'Глас прегледача';
$string['speech_desc'] = 'Приказује дугме Слушај испод сваког одговора тутора. Користи глас прегледача ученика. Ако прегледач нема српски глас, српски чита хрватски или босански; без одговарајућег гласа дугме се не приказује. Неки прегледачи (на пример Edge) користе мрежну гласовну услугу свог произвођача, па текст одговора може напустити уређај. Чита се само одговор тутора, никад учеников рад.';
$string['speech_off'] = 'Искључено';
$string['speechrate'] = 'Брзина читања: {$a}x';
$string['status'] = 'Статус';
$string['status_ai'] = 'Активан уз AI провајдера (генерисање текста је доступно).';
$string['status_coursehint'] = 'Подесите провајдере у <a href="{$a}">Администрација сајта → Опште → AI</a>. Наставници могу искључити AI по курсу прекидачем за AI курса (Moodle 5.1+) или сакрити тутора дозволом <code>local/labtutor:ask</code>.';
$string['status_off'] = 'Тутор је искључен.';
$string['status_rules'] = 'Активан само по правилима (AI провајдер за генерисање текста није укључен или је AI искључен).';
$string['stoplisten'] = 'Заустави';
$string['timeout'] = 'Вештачкој интелигенцији треба превише времена. Прелазим на наговештаје по правилима.';
$string['typing'] = 'Размишља';
$string['useai'] = 'Користи вештачку интелигенцију сајта';
$string['useai_desc'] = 'Уз АИ провајдера сајта (Администрација сајта, Опште, AI) тутор одговара на питање ученика о раду. Без њега, или када је ово искључено, тутор даје наговештаје само по правилима.';
$string['userules'] = 'Пређи на правила';

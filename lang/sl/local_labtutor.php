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
 * Strings of local_labtutor, sl.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'UI je zasedena z drugimi učenci. Tukaj je namig po pravilih; vprašajte znova čez minuto.';
$string['aifailed'] = 'Umetna inteligenca trenutno ni mogla odgovoriti.';
$string['aioff'] = 'Pomoč umetne inteligence tukaj ni na voljo.';
$string['aipolicy'] = 'Najprej sprejmite pravilnik o umetni inteligenci spletnega mesta.';
$string['ask'] = 'Vprašaj: {$a}';
$string['asking'] = '{$a} razmišlja...';
$string['avatarlabel'] = 'Tutor {$a}';
$string['cachedef_requests'] = 'Zahteve tutorju v zadnji uri';
$string['chip_check'] = 'Kaj preveriti najprej?';
$string['chip_error'] = 'Razloži napako';
$string['chip_example'] = 'Majhen testni primer';
$string['clear'] = 'Nov pogovor';
$string['close'] = 'Zapri';
$string['compact'] = 'Skrči gumb';
$string['courselimit'] = 'Zahtev na predmet na uro';
$string['courselimit_desc'] = 'Največ zahtev UI vseh uporabnikov v enem predmetu v eni uri (0: brez omejitve). Vsak namig UI pokliče ponudnika UI spletnega mesta in lahko povzroči stroške; nastavite omejitvi za uporabnika in predmet.';
$string['courselimitreached'] = 'Ta predmet je dosegel omejitev {$a} namigov v zadnji uri. Poskusite pozneje.';
$string['disclosure'] = 'UI tutor po navdihu Nikole Tesle. Daje namige, ne končnih rešitev, in se lahko zmoti.';
$string['disclosure_other'] = 'UI tutor. Daje namige, ne končnih rešitev, in se lahko zmoti.';
$string['disclosure_rules'] = 'Tutor po navdihu Nikole Tesle. Daje namige po pravilih, brez UI, in se lahko zmoti.';
$string['disclosure_rules_other'] = 'Tutor, ki daje namige po pravilih, brez UI, in se lahko zmoti.';
$string['dockleft'] = 'Premakni levo';
$string['dockright'] = 'Premakni desno';
$string['emptywork'] = 'Najprej nekaj napišite ali sestavite, nato prosite za namig.';
$string['enabled'] = 'Omogoči tutorja';
$string['enabled_desc'] = 'Prikaže lik tutorja v laboratorijih. V kvizih le, če učitelj omogoči namige pri posameznem vprašanju. Privzeto izklopljeno.';
$string['eventhintrequested'] = 'Zahtevan namig tutorja laboratorija';
$string['expand'] = 'Razširi gumb';
$string['fallback1'] = 'Ponovno preberite nalogo. Kaj naj program naredi in kaj počne zdaj? Povejte z enim stavkom.';
$string['fallback2'] = 'Zaženite program z zelo majhnim primerom in primerjajte rezultat s pričakovanim. Prvo mesto, kjer se razlikujeta, je vredno preveriti.';
$string['fallback3'] = 'Pojdite skozi program vrstico za vrstico s tem majhnim primerom in si zapišite vrednost vsake spremenljivke po vsaki vrstici. Vrstico, po kateri vrednost ni pričakovana, je treba spremeniti.';
$string['followup'] = 'Zastavite dodatno vprašanje';
$string['followup_placeholder'] = 'Zastavite kratko vprašanje o tem namigu...';
$string['labhint1'] = 'Ponovno preberite nalogo. Kakšen naj bo rezultat in kaj imate zdaj? Povejte z enim stavkom.';
$string['labhint2'] = 'Spremenite samo eno stvar, poglejte, kaj se zgodi, in primerjajte s tem, kar ste pričakovali. Prva razlika pokaže mesto, ki ga je treba pogledati.';
$string['labhint3'] = 'Pojdite skozi svoje delo korak za korakom od začetka ter pri vsakem koraku povejte, kaj naj naredi, in to preverite. Prvi korak, ki ni tak, kot ste pričakovali, je treba spremeniti.';
$string['labtutor:ask'] = 'Vprašaj laboratorijskega tutorja za namig';
$string['levelbadge'] = 'Namig {$a->level} od {$a->max}';
$string['limit'] = 'Zahtev na uro';
$string['limit_desc'] = 'Največ zahtev UI, ki jih lahko pošlje en uporabnik v eni uri (0: brez omejitve).';
$string['limitreached'] = 'V zadnji uri ste zaprosili za {$a} namigov, kar je največ dovoljeno. Poskusite pozneje.';
$string['listen'] = 'Poslušaj';
$string['mode_ai'] = 'AI';
$string['mode_paused'] = 'Začasno ustavljeno';
$string['mode_rules'] = 'Pravila';
$string['morehelp'] = 'Več pomoči';
$string['name'] = 'Ime tutorja';
$string['name_desc'] = 'Ime, prikazano na gumbu tutorja in v oblačku.';
$string['openquiz'] = 'Namigi UI so začasno ustavljeni, dokler imate odprt poskus kviza brez namigov UI. Zaključite kviz „{$a}“ za ponovno uporabo UI; medtem so tu namigi po pravilih.';
$string['parallel'] = 'Sočasne zahteve UI';
$string['parallel_desc'] = 'Koliko zahtev UI vseh uporabnikov lahko teče hkrati (0: brez omejitve). Nad omejitvijo učenec takoj dobi namig po pravilih, namesto da čaka. Za model UI na lastnem strežniku vnesite približno 20, deljeno s številom sekund enega odgovora, na primer 5; pri ponudniku v oblaku pustite 0.';
$string['pluginname'] = 'Laboratorijski tutor';
$string['privacy:metadata:core_ai'] = 'Laboratorijski tutor sam ne shranjuje podatkov. Ko odgovarja UI spletnega mesta, se naloga in delo učenca pošljeta ponudniku UI, zahtevo pa zabeleži podsistem UI v Moodlu.';
$string['runfirst'] = 'Najprej zaženite program, nato me vprašajte znova. Ko vidim, kaj izpiše ali katero napako javi, je namig natančnejši.';
$string['say_and'] = 'in';
$string['say_dec'] = 'minus minus';
$string['say_eq'] = 'je enako';
$string['say_ge'] = 'je večje ali enako';
$string['say_inc'] = 'plus plus';
$string['say_le'] = 'je manjše ali enako';
$string['say_ne'] = 'ni enako';
$string['say_or'] = 'ali';
$string['send'] = 'Vprašaj';
$string['speech'] = 'Beri odgovore na glas';
$string['speech_browser'] = 'Glas brskalnika';
$string['speech_desc'] = 'Prikaže gumb Poslušaj pod vsakim odgovorom tutorja. Uporablja glas brskalnika učenca; brez ustreznega glasu je gumb skrit. Nekateri brskalniki (na primer Edge) uporabljajo spletno glasovno storitev svojega ponudnika, zato lahko besedilo odgovora zapusti napravo. Bere se samo odgovor tutorja, nikoli delo učenca.';
$string['speech_off'] = 'Izklopljeno';
$string['speechrate'] = 'Hitrost branja: {$a}x';
$string['status'] = 'Stanje';
$string['status_ai'] = 'Aktiven s ponudnikom UI (generiranje besedila je na voljo).';
$string['status_coursehint'] = 'Ponudnike nastavite v <a href="{$a}">Skrbništvo spletnega mesta → Splošno → UI</a>. Učitelji lahko UI izklopijo za posamezen predmet (Moodle 5.1+) ali skrijejo tutorja s pravico <code>local/labtutor:ask</code>.';
$string['status_off'] = 'Tutor je izklopljen.';
$string['status_rules'] = 'Aktiven le v načinu pravil (noben ponudnik UI za generiranje besedila ni omogočen ali je UI izklopljena).';
$string['stoplisten'] = 'Ustavi';
$string['timeout'] = 'UI potrebuje preveč časa. Preklapljam na namige po pravilih.';
$string['typing'] = 'Razmišlja';
$string['useai'] = 'Uporabi UI spletnega mesta';
$string['useai_desc'] = 'S ponudnikom UI spletnega mesta (Skrbništvo spletnega mesta, Splošno, UI) tutor odgovarja na vprašanja o delu. Brez njega ali ko je izklopljeno, daje namige samo po pravilih.';
$string['userules'] = 'Uporabi pravila';

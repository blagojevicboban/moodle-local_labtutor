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
 * Strings of local_labtutor, sr_lt.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'Veštačka inteligencija je zauzeta drugim učenicima. Evo nagoveštaja po pravilima; pitajte ponovo za minut.';
$string['aifailed'] = 'Veštačka inteligencija trenutno nije mogla da odgovori.';
$string['aioff'] = 'Pomoć veštačke inteligencije nije dostupna ovde.';
$string['aipolicy'] = 'Prvo prihvatite politiku veštačke inteligencije sajta.';
$string['ask'] = 'Pitaj: {$a}';
$string['asking'] = '{$a} razmišlja...';
$string['avatarlabel'] = 'Tutor {$a}';
$string['cachedef_requests'] = 'Zahtevi tutoru u poslednjem satu';
$string['chip_check'] = 'Šta prvo da proverim?';
$string['chip_error'] = 'Objasni grešku';
$string['chip_example'] = 'Mali test primer';
$string['clear'] = 'Novi razgovor';
$string['close'] = 'Zatvori';
$string['compact'] = 'Smanji dugme';
$string['courselimit'] = 'Zahteva po kursu na sat';
$string['courselimit_desc'] = 'Najviše AI zahteva svih korisnika u jednom kursu u jednom satu (0: bez ograničenja). Svaki AI nagoveštaj poziva AI provajdera sajta i može stvarati trošak; podesite limite po korisniku i po kursu radi kontrole troškova.';
$string['courselimitreached'] = 'Ovaj kurs je dostigao ograničenje od {$a} nagoveštaja u poslednjem satu. Pokušajte kasnije.';
$string['disclosure'] = 'AI tutor po uzoru na Nikolu Teslu. Daje nagoveštaje, ne rešenja, i može da pogreši.';
$string['disclosure_other'] = 'AI tutor. Daje nagoveštaje, ne rešenja, i može da pogreši.';
$string['disclosure_rules'] = 'Tutor po uzoru na Nikolu Teslu. Daje nagoveštaje po pravilima, ne preko veštačke inteligencije, i može da pogreši.';
$string['disclosure_rules_other'] = 'Tutor koji daje nagoveštaje po pravilima, ne preko veštačke inteligencije, i može da pogreši.';
$string['dockleft'] = 'Pomeri levo';
$string['dockright'] = 'Pomeri desno';
$string['emptywork'] = 'Prvo napišite ili napravite nešto, pa onda zatražite nagoveštaj.';
$string['enabled'] = 'Uključi tutora';
$string['enabled_desc'] = 'Prikazuje lik tutora u laboratorijama. U kvizovima samo kad nastavnik uključi opciju po pitanju. Podrazumevano isključeno.';
$string['eventhintrequested'] = 'Zatražen nagoveštaj tutora laboratorije';
$string['expand'] = 'Proširi dugme';
$string['fallback1'] = 'Pročitajte zadatak još jednom. Šta program treba da radi, a šta radi sada? Recite to u jednoj rečenici.';
$string['fallback2'] = 'Pokrenite program sa vrlo malim primerom i uporedite rezultat sa očekivanim. Prvo mesto na kome se razlikuju je mesto koje treba pogledati.';
$string['fallback3'] = 'Prođite kroz program red po red sa tim malim primerom i zapišite vrednost svake promenljive posle svakog reda. Red posle koga vrednost nije ona koju ste očekivali je onaj koji treba menjati.';
$string['followup'] = 'Postavite dodatno pitanje';
$string['followup_placeholder'] = 'Postavite kratko pitanje o ovom nagoveštaju...';
$string['labhint1'] = 'Pročitajte zadatak još jednom. Kakav rezultat treba da dobijete, a šta imate sada? Recite to u jednoj rečenici.';
$string['labhint2'] = 'Promenite samo jednu stvar, pogledajte šta se dešava i uporedite sa onim što ste očekivali. Prva razlika pokazuje mesto koje treba pogledati.';
$string['labhint3'] = 'Prođite kroz svoj rad korak po korak od početka i za svaki korak recite šta treba da uradi, pa to proverite. Prvi korak koji nije kakav ste očekivali treba promeniti.';
$string['labtutor:ask'] = 'Pitaj tutora laboratorije za nagoveštaj';
$string['levelbadge'] = 'Nagoveštaj {$a->level} od {$a->max}';
$string['limit'] = 'Zahteva na sat';
$string['limit_desc'] = 'Najviše zahteva veštačkoj inteligenciji koje jedan korisnik može da pošalje u jednom satu (0: bez ograničenja).';
$string['limitreached'] = 'Tražili ste {$a} nagoveštaja u poslednjem satu, što je najviše dozvoljeno. Pokušajte kasnije.';
$string['listen'] = 'Slušaj';
$string['mode_ai'] = 'AI';
$string['mode_paused'] = 'Pauzirano';
$string['mode_rules'] = 'Pravila';
$string['morehelp'] = 'Više pomoći';
$string['name'] = 'Ime tutora';
$string['name_desc'] = 'Ime koje se vidi na dugmetu tutora i u oblačiću.';
$string['openquiz'] = 'AI nagoveštaji su pauzirani dok imate otvoren pokušaj kviza bez AI nagoveštaja. Završite kviz „{$a}“ da bi ponovo koristili AI; u međuvremenu evo nagoveštaja po pravilima.';
$string['parallel'] = 'Istovremeni AI zahtevi';
$string['parallel_desc'] = 'Koliko AI zahteva svih korisnika može da radi u isto vreme (0: bez ograničenja). Preko te granice učenik odmah dobija nagoveštaj po pravilima, umesto da čeka. Za AI model na sopstvenom serveru unesite približno 20 podeljeno brojem sekundi koliko traje jedan odgovor, na primer 5; za provajdera u oblaku ostavite 0.';
$string['pluginname'] = 'Tutor laboratorije';
$string['privacy:metadata:core_ai'] = 'Tutor laboratorije sam ne čuva podatke. Kada odgovara veštačka inteligencija sajta, zadatak i rad učenika šalju se provajderu, a zahtev beleži AI podsistem Moodle-a.';
$string['runfirst'] = 'Prvo pokrenite program, pa me ponovo pitajte. Kada vidim šta ispisuje ili koju grešku prijavljuje, nagoveštaj je tačniji.';
$string['say_and'] = 'i';
$string['say_dec'] = 'minus minus';
$string['say_eq'] = 'jednako';
$string['say_ge'] = 'veće ili jednako';
$string['say_inc'] = 'plus plus';
$string['say_le'] = 'manje ili jednako';
$string['say_ne'] = 'nije jednako';
$string['say_or'] = 'ili';
$string['send'] = 'Pitaj';
$string['speech'] = 'Čitaj odgovore naglas';
$string['speech_browser'] = 'Glas pregledača';
$string['speech_desc'] = 'Prikazuje dugme Slušaj ispod svakog odgovora tutora. Koristi glas pregledača učenika. Ako pregledač nema srpski glas, srpski čita hrvatski ili bosanski; bez odgovarajućeg glasa dugme se ne prikazuje. Neki pregledači (na primer Edge) koriste mrežnu glasovnu uslugu svog proizvođača, pa tekst odgovora može napustiti uređaj. Čita se samo odgovor tutora, nikad učenikov rad.';
$string['speech_off'] = 'Isključeno';
$string['speechrate'] = 'Brzina čitanja: {$a}x';
$string['status'] = 'Status';
$string['status_ai'] = 'Aktivan uz AI provajdera (generisanje teksta je dostupno).';
$string['status_coursehint'] = 'Podesite provajdere u <a href="{$a}">Administracija sajta → Opšte → AI</a>. Nastavnici mogu isključiti AI po kursu prekidačem za AI kursa (Moodle 5.1+) ili sakriti tutora dozvolom <code>local/labtutor:ask</code>.';
$string['status_off'] = 'Tutor je isključen.';
$string['status_rules'] = 'Aktivan samo po pravilima (AI provajder za generisanje teksta nije uključen ili je AI isključen).';
$string['stoplisten'] = 'Zaustavi';
$string['timeout'] = 'Veštačkoj inteligenciji treba previše vremena. Prelazim na nagoveštaje po pravilima.';
$string['typing'] = 'Razmišlja';
$string['useai'] = 'Koristi veštačku inteligenciju sajta';
$string['useai_desc'] = 'Uz AI provajdera sajta (Administracija sajta, Opšte, AI) tutor odgovara na pitanje učenika o radu. Bez njega, ili kada je ovo isključeno, tutor daje nagoveštaje samo po pravilima.';
$string['userules'] = 'Pređi na pravila';

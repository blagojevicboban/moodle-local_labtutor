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
 * Strings of local_labtutor, bs.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'Umjetna inteligencija je zauzeta drugim učenicima. Evo nagovještaja po pravilima; pitajte ponovo za minut.';
$string['aifailed'] = 'Umjetna inteligencija trenutno nije mogla odgovoriti.';
$string['aioff'] = 'AI pomoć ovdje nije dostupna.';
$string['aipolicy'] = 'Prvo prihvatite politiku umjetne inteligencije sajta.';
$string['ask'] = 'Pitaj: {$a}';
$string['asking'] = '{$a} razmišlja...';
$string['avatarlabel'] = 'Tutor {$a}';
$string['cachedef_requests'] = 'Zahtjevi tutoru u posljednjem satu';
$string['chip_check'] = 'Šta prvo provjeriti?';
$string['chip_error'] = 'Objasni grešku';
$string['chip_example'] = 'Mali test primjer';
$string['clear'] = 'Novi razgovor';
$string['close'] = 'Zatvori';
$string['compact'] = 'Smanji dugme';
$string['courselimit'] = 'Zahtjeva po kursu na sat';
$string['courselimit_desc'] = 'Najviše AI zahtjeva svih korisnika u jednom kursu u jednom satu (0: bez ograničenja). Svaki AI nagovještaj poziva AI provajdera sajta i može stvarati trošak; podesite limite po korisniku i po kursu radi kontrole troškova.';
$string['courselimitreached'] = 'Ovaj kurs je dostigao ograničenje od {$a} nagovještaja u posljednjem satu. Pokušajte kasnije.';
$string['disclosure'] = 'AI tutor po uzoru na Nikolu Teslu. Daje nagovještaje, ne rješenja, i može pogriješiti.';
$string['disclosure_other'] = 'AI tutor. Daje nagovještaje, ne rješenja, i može pogriješiti.';
$string['disclosure_rules'] = 'Tutor po uzoru na Nikolu Teslu. Daje nagovještaje po pravilima, ne preko umjetne inteligencije, i može pogriješiti.';
$string['disclosure_rules_other'] = 'Tutor koji daje nagovještaje po pravilima, ne preko umjetne inteligencije, i može pogriješiti.';
$string['dockleft'] = 'Pomjeri lijevo';
$string['dockright'] = 'Pomjeri desno';
$string['emptywork'] = 'Prvo napišite ili napravite nešto, pa onda zatražite nagovještaj.';
$string['enabled'] = 'Uključi tutora';
$string['enabled_desc'] = 'Prikazuje lik tutora u laboratorijama. U kvizovima samo kad nastavnik uključi opciju po pitanju. Podrazumijevano isključeno.';
$string['eventhintrequested'] = 'Zatražen nagovještaj tutora laboratorije';
$string['expand'] = 'Proširi dugme';
$string['fallback1'] = 'Pročitajte zadatak još jednom. Šta program treba da radi, a šta radi sada? Recite to u jednoj rečenici.';
$string['fallback2'] = 'Pokrenite program s vrlo malim primjerom i uporedite rezultat s očekivanim. Prvo mjesto na kojem se razlikuju je mjesto koje treba pogledati.';
$string['fallback3'] = 'Prođite kroz program red po red s tim malim primjerom i zapišite vrijednost svake promjenljive poslije svakog reda. Red poslije kojeg vrijednost nije ona koju ste očekivali je onaj koji treba mijenjati.';
$string['followup'] = 'Postavite dodatno pitanje';
$string['followup_placeholder'] = 'Postavite kratko pitanje o ovom nagovještaju...';
$string['labhint1'] = 'Pročitajte zadatak još jednom. Kakav rezultat trebate dobiti, a šta imate sada? Recite to u jednoj rečenici.';
$string['labhint2'] = 'Promijenite samo jednu stvar, pogledajte šta se dešava i uporedite s onim što ste očekivali. Prva razlika pokazuje mjesto koje treba pogledati.';
$string['labhint3'] = 'Prođite kroz svoj rad korak po korak od početka i za svaki korak recite šta treba uraditi, pa to provjerite. Prvi korak koji nije kakav ste očekivali treba promijeniti.';
$string['labtutor:ask'] = 'Pitaj tutora laboratorije za nagovještaj';
$string['levelbadge'] = 'Nagovještaj {$a->level} od {$a->max}';
$string['limit'] = 'Zahtjeva na sat';
$string['limit_desc'] = 'Najviše zahtjeva umjetnoj inteligenciji koje jedan korisnik može poslati u jednom satu (0: bez ograničenja).';
$string['limitreached'] = 'Tražili ste {$a} nagovještaja u posljednjem satu, što je najviše dozvoljeno. Pokušajte kasnije.';
$string['listen'] = 'Slušaj';
$string['mode_ai'] = 'AI';
$string['mode_paused'] = 'Pauzirano';
$string['mode_rules'] = 'Pravila';
$string['morehelp'] = 'Više pomoći';
$string['name'] = 'Ime tutora';
$string['name_desc'] = 'Ime koje se vidi na dugmetu tutora i u oblačiću.';
$string['openquiz'] = 'AI nagovještaji su pauzirani dok imate otvoren pokušaj kviza bez AI nagovještaja. Završite kviz „{$a}“ da ponovo koristite AI; u međuvremenu evo nagovještaja po pravilima.';
$string['parallel'] = 'Istovremeni AI zahtjevi';
$string['parallel_desc'] = 'Koliko AI zahtjeva svih korisnika može raditi u isto vrijeme (0: bez ograničenja). Preko te granice učenik odmah dobija nagovještaj po pravilima, umjesto da čeka. Za AI model na vlastitom serveru unesite približno 20 podijeljeno brojem sekundi koliko traje jedan odgovor, na primjer 5; za provajdera u oblaku ostavite 0.';
$string['pluginname'] = 'Tutor laboratorije';
$string['privacy:metadata:core_ai'] = 'Tutor laboratorije sam ne čuva podatke. Kada odgovara umjetna inteligencija sajta, zadatak i rad učenika šalju se provajderu, a zahtjev bilježi AI podsistem Moodlea.';
$string['runfirst'] = 'Prvo pokrenite program, pa me ponovo pitajte. Kada vidim šta ispisuje ili koju grešku prijavljuje, nagovještaj je tačniji.';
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
$string['speech_browser'] = 'Glas preglednika';
$string['speech_desc'] = 'Prikazuje dugme Slušaj ispod svakog odgovora tutora. Koristi glas preglednika učenika. Ako preglednik nema srpski glas, srpski čita hrvatski ili bosanski; bez odgovarajućeg glasa dugme se sakriva. Neki preglednici (na primjer Edge) koriste mrežnu glasovnu uslugu svog proizvođača, pa tekst odgovora može napustiti uređaj. Čita se samo odgovor tutora, nikad rad učenika.';
$string['speech_off'] = 'Isključeno';
$string['speechrate'] = 'Brzina čitanja: {$a}x';
$string['status'] = 'Status';
$string['status_ai'] = 'Aktivan uz AI provajdera (generisanje teksta je dostupno).';
$string['status_coursehint'] = 'Podesite provajdere u <a href="{$a}">Administracija sajta → Opšte → AI</a>. Nastavnici mogu isključiti AI po kursu postavkom kursa (Moodle 5.1+) ili sakriti tutora dozvolom <code>local/labtutor:ask</code>.';
$string['status_off'] = 'Tutor je isključen.';
$string['status_rules'] = 'Aktivan samo po pravilima (AI provajder za generisanje teksta nije uključen ili je AI isključen).';
$string['stoplisten'] = 'Zaustavi';
$string['timeout'] = 'Vještačkoj inteligenciji treba previše vremena. Prelazim na nagovještaje po pravilima.';
$string['typing'] = 'Razmišlja';
$string['useai'] = 'Koristi umjetnu inteligenciju sajta';
$string['useai_desc'] = 'Uz AI provajdera sajta (Administracija sajta, Opće, AI) tutor odgovara na pitanje učenika o radu. Bez njega, ili kada je ovo isključeno, tutor daje nagovještaje samo po pravilima.';
$string['userules'] = 'Pređi na pravila';

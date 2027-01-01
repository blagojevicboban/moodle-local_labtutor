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
 * Strings of local_labtutor, hr.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'Umjetna inteligencija zauzeta je drugim učenicima. Evo nagovještaja po pravilima; pitajte ponovno za minutu.';
$string['aifailed'] = 'Umjetna inteligencija trenutno nije mogla odgovoriti.';
$string['aioff'] = 'AI pomoć ovdje nije dostupna.';
$string['aipolicy'] = 'Prvo prihvatite politiku umjetne inteligencije web-mjesta.';
$string['ask'] = 'Pitaj: {$a}';
$string['asking'] = '{$a} razmišlja...';
$string['avatarlabel'] = 'Tutor {$a}';
$string['cachedef_requests'] = 'Zahtjevi tutoru u posljednjem satu';
$string['chip_check'] = 'Što prvo provjeriti?';
$string['chip_error'] = 'Objasni pogrešku';
$string['chip_example'] = 'Mali testni primjer';
$string['clear'] = 'Novi razgovor';
$string['close'] = 'Zatvori';
$string['compact'] = 'Smanji gumb';
$string['courselimit'] = 'Zahtjeva po kolegiju na sat';
$string['courselimit_desc'] = 'Najviše AI zahtjeva svih korisnika u jednom kolegiju u jednom satu (0: bez ograničenja). Svaki AI nagovještaj poziva AI pružatelja web-mjesta i može stvarati trošak; postavite ograničenja po korisniku i po kolegiju.';
$string['courselimitreached'] = 'Ovaj kolegij dosegnuo je ograničenje od {$a} nagovještaja u posljednjem satu. Pokušajte kasnije.';
$string['disclosure'] = 'AI tutor po uzoru na Nikolu Teslu. Daje nagovještaje, ne rješenja, i može pogriješiti.';
$string['disclosure_other'] = 'AI tutor. Daje nagovještaje, ne rješenja, i može pogriješiti.';
$string['disclosure_rules'] = 'Tutor po uzoru na Nikolu Teslu. Daje nagovještaje po pravilima, bez umjetne inteligencije, i može pogriješiti.';
$string['disclosure_rules_other'] = 'Tutor koji daje nagovještaje po pravilima, bez umjetne inteligencije, i može pogriješiti.';
$string['dockleft'] = 'Pomakni lijevo';
$string['dockright'] = 'Pomakni desno';
$string['emptywork'] = 'Prvo napišite ili izradite nešto, pa onda zatražite nagovještaj.';
$string['enabled'] = 'Omogući tutora';
$string['enabled_desc'] = 'Prikazuje lik tutora u laboratorijima. U testovima samo kad nastavnik uključi opciju po pitanju. Zadano isključeno.';
$string['eventhintrequested'] = 'Zatražena smjernica tutora laboratorija';
$string['expand'] = 'Proširi gumb';
$string['fallback1'] = 'Pročitajte zadatak još jednom. Što program treba raditi, a što radi sada? Recite to u jednoj rečenici.';
$string['fallback2'] = 'Pokrenite program s vrlo malim primjerom i usporedite rezultat s očekivanim. Prvo mjesto na kojem se razlikuju je mjesto koje treba provjeriti.';
$string['fallback3'] = 'Prođite kroz program redak po redak s tim malim primjerom i zapišite vrijednost svake varijable nakon svakog retka. Redak nakon kojeg vrijednost nije očekivana treba izmijeniti.';
$string['followup'] = 'Postavite dodatno pitanje';
$string['followup_placeholder'] = 'Postavite kratko pitanje o ovom nagovještaju...';
$string['labhint1'] = 'Pročitajte zadatak još jednom. Kakav rezultat trebate dobiti, a što imate sada? Recite to u jednoj rečenici.';
$string['labhint2'] = 'Promijenite samo jednu stvar, pogledajte što se događa i usporedite s onim što ste očekivali. Prva razlika pokazuje mjesto koje treba pogledati.';
$string['labhint3'] = 'Prođite kroz svoj rad korak po korak od početka i za svaki korak recite što treba učiniti, pa to provjerite. Prvi korak koji nije kakav ste očekivali treba promijeniti.';
$string['labtutor:ask'] = 'Pitaj tutora laboratorija za nagovještaj';
$string['levelbadge'] = 'Nagovještaj {$a->level} od {$a->max}';
$string['limit'] = 'Zahtjeva na sat';
$string['limit_desc'] = 'Najviše AI zahtjeva koje jedan korisnik može poslati u jednom satu (0: bez ograničenja).';
$string['limitreached'] = 'Zatražili ste {$a} nagovještaja u posljednjem satu, što je najviše dopušteno. Pokušajte kasnije.';
$string['listen'] = 'Slušaj';
$string['mode_ai'] = 'AI';
$string['mode_paused'] = 'Pauzirano';
$string['mode_rules'] = 'Pravila';
$string['morehelp'] = 'Više pomoći';
$string['name'] = 'Ime tutora';
$string['name_desc'] = 'Ime koje se prikazuje na gumbu tutora i u oblačiću.';
$string['openquiz'] = 'AI nagovještaji su pauzirani dok imate otvoren pokušaj testa bez AI nagovještaja. Završite test „{$a}“ kako biste ponovno koristili AI; u međuvremenu evo nagovještaja po pravilima.';
$string['parallel'] = 'Istovremeni AI zahtjevi';
$string['parallel_desc'] = 'Koliko AI zahtjeva svih korisnika može raditi istovremeno (0: bez ograničenja). Iznad te granice učenik odmah dobiva nagovještaj po pravilima, umjesto da čeka. Za AI model na vlastitom poslužitelju unesite približno 20 podijeljeno brojem sekundi koliko traje jedan odgovor, na primjer 5; za pružatelja u oblaku ostavite 0.';
$string['pluginname'] = 'Tutor laboratorija';
$string['privacy:metadata:core_ai'] = 'Tutor laboratorija sam ne pohranjuje podatke. Kada odgovara umjetna inteligencija web-mjesta, zadatak i rad učenika šalju se pružatelju, a zahtjev bilježi AI podsustav Moodlea.';
$string['runfirst'] = 'Prvo pokrenite program, pa me ponovno pitajte. Kad vidim što ispisuje ili koju pogrešku prijavljuje, nagovještaj je točniji.';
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
$string['speech_desc'] = 'Prikazuje gumb Slušaj ispod svakog odgovora tutora. Koristi glas preglednika učenika; bez odgovarajućeg glasa gumb je skriven. Neki preglednici (na primjer Edge) koriste mrežnu glasovnu uslugu svog proizvođača, pa tekst odgovora može napustiti uređaj. Čita se samo odgovor tutora, nikad rad učenika.';
$string['speech_off'] = 'Isključeno';
$string['speechrate'] = 'Brzina čitanja: {$a}x';
$string['status'] = 'Status';
$string['status_ai'] = 'Aktivan uz AI pružatelja (generiranje teksta je dostupno).';
$string['status_coursehint'] = 'Podesite pružatelje u <a href="{$a}">Administracija sjedišta → Općenito → AI</a>. Nastavnici mogu isključiti AI po kolegiju postavkom kolegija (Moodle 5.1+) ili sakriti tutora ovlasti <code>local/labtutor:ask</code>.';
$string['status_off'] = 'Tutor je isključen.';
$string['status_rules'] = 'Aktivan samo po pravilima (AI pružatelj za generiranje teksta nije uključen ili je AI isključen).';
$string['stoplisten'] = 'Zaustavi';
$string['timeout'] = 'Umjetnoj inteligenciji treba previše vremena. Prelazim na nagovještaje po pravilima.';
$string['typing'] = 'Razmišlja';
$string['useai'] = 'Koristi umjetnu inteligenciju web-mjesta';
$string['useai_desc'] = 'Uz AI pružatelja web-mjesta (Administracija web-mjesta, Općenito, AI) tutor odgovara na pitanja učenika o radu. Bez njega ili kada je isključeno, tutor daje nagovještaje samo po pravilima.';
$string['userules'] = 'Prijeđi na pravila';

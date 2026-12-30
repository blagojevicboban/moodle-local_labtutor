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
$string['close'] = 'Zatvori';
$string['compact'] = 'Smanji dugme';
$string['courselimit'] = 'Zahtjeva po kursu na sat';
$string['courselimit_desc'] = 'Najviše AI zahtjeva svih korisnika u jednom kursu u jednom satu (0: bez ograničenja). Svaki AI nagovještaj poziva AI provajdera sajta i može stvarati trošak; podesite limite po korisniku i po kursu radi kontrole troškova.';
$string['courselimitreached'] = 'Ovaj kurs je dostigao ograničenje od {$a} nagovještaja u posljednjem satu. Pokušajte kasnije.';
$string['disclosure'] = 'AI tutor po uzoru na Nikolu Teslu. Daje nagovještaje, ne rješenja, i može pogriješiti.';
$string['disclosure_other'] = 'AI tutor. Daje nagovještaje, ne rješenja, i može pogriješiti.';
$string['disclosure_rules'] = 'Tutor po uzoru na Nikolu Teslu. Daje nagovještaje po pravilima, ne preko umjetne inteligencije, i može pogriješiti.';
$string['disclosure_rules_other'] = 'Tutor koji daje nagovještaje po pravilima, ne preko umjetne inteligencije, i može pogriješiti.';
$string['emptywork'] = 'Prvo napišite ili napravite nešto, pa onda zatražite nagovještaj.';
$string['enabled'] = 'Uključi tutora';
$string['enabled_desc'] = 'Prikazuje lik tutora u laboratorijama. U kvizovima samo kad nastavnik uključi opciju po pitanju. Podrazumijevano isključeno.';
$string['expand'] = 'Proširi dugme';
$string['fallback1'] = 'Pročitajte zadatak još jednom. Šta program treba da radi, a šta radi sada? Recite to u jednoj rečenici.';
$string['fallback2'] = 'Pokrenite program s vrlo malim primjerom i uporedite rezultat s očekivanim. Prvo mjesto na kojem se razlikuju je mjesto koje treba pogledati.';
$string['fallback3'] = 'Prođite kroz program red po red s tim malim primjerom i zapišite vrijednost svake promjenljive poslije svakog reda. Red poslije kojeg vrijednost nije ona koju ste očekivali je onaj koji treba mijenjati.';
$string['followup'] = 'Postavite dodatno pitanje';
$string['followup_placeholder'] = 'Postavite kratko pitanje o ovom nagovještaju...';
$string['labtutor:ask'] = 'Pitaj tutora laboratorije za nagovještaj';
$string['levelbadge'] = 'Nagovještaj {$a->level} od {$a->max}';
$string['limit'] = 'Zahtjeva na sat';
$string['limit_desc'] = 'Najviše zahtjeva umjetnoj inteligenciji koje jedan korisnik može poslati u jednom satu (0: bez ograničenja).';
$string['limitreached'] = 'Tražili ste {$a} nagovještaja u posljednjem satu, što je najviše dozvoljeno. Pokušajte kasnije.';
$string['morehelp'] = 'Više pomoći';
$string['name'] = 'Ime tutora';
$string['name_desc'] = 'Ime koje se vidi na dugmetu tutora i u oblačiću.';
$string['openquiz'] = 'AI nagovještaji su pauzirani dok imaš otvoren pokušaj kviza bez AI nagovještaja. Završi kviz „{$a}“ da ponovo koristiš AI; u međuvremenu evo nagovještaja po pravilima.';
$string['pluginname'] = 'Tutor laboratorije';
$string['privacy:metadata:core_ai'] = 'Tutor laboratorije sam ne čuva podatke. Kada odgovara umjetna inteligencija sajta, zadatak i rad učenika šalju se provajderu, a zahtjev bilježi AI podsistem Moodlea.';
$string['runfirst'] = 'Prvo pokrenite program, pa me ponovo pitajte. Kada vidim šta ispisuje ili koju grešku prijavljuje, nagovještaj je tačniji.';
$string['say_eq'] = 'jednako';
$string['say_ge'] = 'veće ili jednako';
$string['say_le'] = 'manje ili jednako';
$string['say_ne'] = 'nije jednako';
$string['send'] = 'Pitaj';
$string['typing'] = 'Razmišlja';
$string['useai'] = 'Koristi umjetnu inteligenciju sajta';
$string['useai_desc'] = 'Uz AI provajdera sajta (Administracija sajta, Opće, AI) tutor odgovara na pitanje učenika o radu. Bez njega, ili kada je ovo isključeno, tutor daje nagovještaje samo po pravilima.';

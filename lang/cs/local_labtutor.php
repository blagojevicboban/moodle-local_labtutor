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
 * Strings of local_labtutor, cs.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'AI je zaneprázdněna jinými studenty. Zde je nápověda podle pravidel; zeptejte se znovu za minutu.';
$string['aifailed'] = 'Umělá inteligence teď nemohla odpovědět.';
$string['aioff'] = 'Pomoc umělé inteligence zde není dostupná.';
$string['aipolicy'] = 'Nejprve přijměte zásady používání AI tohoto webu.';
$string['ask'] = 'Zeptat se: {$a}';
$string['asking'] = '{$a} přemýšlí...';
$string['avatarlabel'] = 'Tutor {$a}';
$string['cachedef_requests'] = 'Požadavky tutorovi za poslední hodinu';
$string['chip_check'] = 'Co zkontrolovat jako první?';
$string['chip_error'] = 'Vysvětlit chybu';
$string['chip_example'] = 'Malý testovací příklad';
$string['clear'] = 'Nová konverzace';
$string['close'] = 'Zavřít';
$string['compact'] = 'Zmenšit tlačítko';
$string['courselimit'] = 'Požadavků na kurz za hodinu';
$string['courselimit_desc'] = 'Maximální počet AI požadavků všech uživatelů v jednom kurzu za hodinu (0: bez omezení). Každá AI nápověda volá nakonfigurovaného AI poskytovatele webu a může způsobovat náklady; nastavte limity pro uživatele i kurz.';
$string['courselimitreached'] = 'Tento kurz dosáhl limitu {$a} nápověd za poslední hodinu. Zkuste to později.';
$string['disclosure'] = 'AI tutor inspirovaný Nikolou Teslou. Dává nápovědy, nikoli hotová řešení, a může se mýlit.';
$string['disclosure_other'] = 'AI tutor. Dává nápovědy, nikoli hotová řešení, a může se mýlit.';
$string['disclosure_rules'] = 'Tutor inspirovaný Nikolou Teslou. Dává nápovědy podle pravidel, nikoli pomocí AI, a může se mýlit.';
$string['disclosure_rules_other'] = 'Tutor, který dává nápovědy podle pravidel, nikoli pomocí AI, a může se mýlit.';
$string['dockleft'] = 'Přesunout doleva';
$string['dockright'] = 'Přesunout doprava';
$string['emptywork'] = 'Nejprve něco napište nebo sestavte, pak požádejte o nápovědu.';
$string['enabled'] = 'Povolit tutora';
$string['enabled_desc'] = 'Zobrazuje postavu tutora v laboratořích. V testech pouze pokud učitel povolí nápovědu u konkrétní úlohy. Ve výchozím stavu vypnuto.';
$string['eventhintrequested'] = 'Vyžádána nápověda laboratorního tutora';
$string['expand'] = 'Rozbalit tlačítko';
$string['fallback1'] = 'Přečtěte si zadání ještě jednou. Co má program dělat a co dělá nyní? Řekněte to jednou větou.';
$string['fallback2'] = 'Spusťte program s velmi malým příkladem a porovnejte výsledek s očekáváním. První místo, kde se liší, je třeba prověřit.';
$string['fallback3'] = 'Projděte program řádek po řádku s tím malým příkladem a zapište si hodnotu každé proměnné po každém řádku. Řádek, po kterém hodnota neodpovídá očekávání, je třeba upravit.';
$string['followup'] = 'Položit doplňující otázku';
$string['followup_placeholder'] = 'Položte krátkou otázku k této nápovědě...';
$string['labhint1'] = 'Přečtěte si zadání ještě jednou. Jaký má být výsledek a co máte nyní? Řekněte to jednou větou.';
$string['labhint2'] = 'Změňte jen jednu věc, podívejte se, co se stane, a porovnejte to s tím, co jste očekávali. První rozdíl ukazuje místo, na které se máte podívat.';
$string['labhint3'] = 'Projděte svou práci krok za krokem od začátku, u každého kroku řekněte, co má dělat, a ověřte to. První krok, který není podle očekávání, je ten, který je třeba změnit.';
$string['labtutor:ask'] = 'Požádat laboratorního tutora o nápovědu';
$string['levelbadge'] = 'Nápověda {$a->level} z {$a->max}';
$string['limit'] = 'Požadavků za hodinu';
$string['limit_desc'] = 'Maximální počet AI požadavků jednoho uživatele za hodinu (0: bez omezení).';
$string['limitreached'] = 'Za poslední hodinu jste požádali o {$a} nápověd, což je povolené maximum. Zkuste to později.';
$string['listen'] = 'Poslechnout';
$string['mode_ai'] = 'AI';
$string['mode_paused'] = 'Pozastaveno';
$string['mode_rules'] = 'Pravidla';
$string['morehelp'] = 'Další pomoc';
$string['name'] = 'Jméno tutora';
$string['name_desc'] = 'Jméno zobrazené na tlačítku tutora a v bublině.';
$string['openquiz'] = 'Nápovědy AI jsou pozastaveny, dokud máte rozpracovaný test bez nápověd AI. Dokončete test „{$a}“, aby AI zase fungovala; mezitím jsou tu nápovědy podle pravidel.';
$string['parallel'] = 'Současné požadavky na AI';
$string['parallel_desc'] = 'Kolik požadavků všech uživatelů na AI může běžet současně (0: bez omezení). Nad limitem dostane student ihned nápovědu podle pravidel a nemusí čekat. Pro model AI na vlastním serveru zadejte přibližně 20 děleno počtem sekund jedné odpovědi, například 5; u cloudového poskytovatele ponechte 0.';
$string['pluginname'] = 'Laboratorní tutor';
$string['privacy:metadata:core_ai'] = 'Laboratorní tutor sám neukládá žádná data. Při odpovědi pomocí AI webu se zadání a práce studenta odesílají poskytovateli AI a požadavek zaznamenává AI subsystém Moodlu.';
$string['runfirst'] = 'Nejprve spusťte program a pak se mě zeptejte znovu. Když vidím, co vypisuje nebo jakou chybu hlásí, je nápověda přesnější.';
$string['say_and'] = 'a';
$string['say_dec'] = 'mínus mínus';
$string['say_eq'] = 'se rovná';
$string['say_ge'] = 'je větší nebo rovno';
$string['say_inc'] = 'plus plus';
$string['say_le'] = 'je menší nebo rovno';
$string['say_ne'] = 'se nerovná';
$string['say_or'] = 'nebo';
$string['send'] = 'Zeptat se';
$string['speech'] = 'Číst odpovědi nahlas';
$string['speech_browser'] = 'Hlas prohlížeče';
$string['speech_desc'] = 'Zobrazí tlačítko Poslechnout pod každou odpovědí tutora. Používá hlas prohlížeče studenta; bez vhodného hlasu se tlačítko skryje. Některé prohlížeče (například Edge) používají online hlasovou službu svého výrobce, takže text odpovědi může opustit zařízení. Čte se pouze odpověď tutora, nikdy práce studenta.';
$string['speech_off'] = 'Vypnuto';
$string['speechrate'] = 'Rychlost čtení: {$a}x';
$string['status'] = 'Stav';
$string['status_ai'] = 'Aktivní s poskytovatelem AI (generování textu je dostupné).';
$string['status_coursehint'] = 'Poskytovatele nastavte v <a href="{$a}">Správa stránek → Obecné → AI</a>. Učitelé mohou AI v kurzu vypnout nastavením kurzu (Moodle 5.1+) nebo tutora skrýt oprávněním <code>local/labtutor:ask</code>.';
$string['status_off'] = 'Tutor je vypnutý.';
$string['status_rules'] = 'Aktivní pouze v režimu pravidel (není zapnutý žádný poskytovatel AI pro generování textu nebo je AI vypnuta).';
$string['stoplisten'] = 'Zastavit';
$string['timeout'] = 'AI odpovídá příliš dlouho. Přepínám na nápovědy podle pravidel.';
$string['typing'] = 'Přemýšlí';
$string['useai'] = 'Používat AI tohoto webu';
$string['useai_desc'] = 'S poskytovatelem AI webu (Správa stránek, Obecné, AI) tutor odpovídá na dotazy studenta k jeho práci. Bez něj nebo při vypnutí dává tutor nápovědy jen podle pravidel.';
$string['userules'] = 'Použít pravidla';

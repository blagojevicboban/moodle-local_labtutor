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
 * Strings of local_labtutor, de.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aifailed'] = 'Die KI konnte gerade nicht antworten.';
$string['aioff'] = 'Die KI-Hilfe ist hier nicht verfügbar.';
$string['aipolicy'] = 'Akzeptieren Sie zuerst die KI-Richtlinie der Website.';
$string['ask'] = '{$a} fragen';
$string['asking'] = '{$a} denkt nach...';
$string['avatarlabel'] = 'Tutor {$a}';
$string['cachedef_requests'] = 'Anfragen an den Tutor in der letzten Stunde';
$string['chip_check'] = 'Was zuerst prüfen?';
$string['chip_error'] = 'Fehler erklären';
$string['chip_example'] = 'Kleines Testbeispiel';
$string['close'] = 'Schließen';
$string['compact'] = 'Schaltfläche verkleinern';
$string['courselimit'] = 'Anfragen pro Kurs und Stunde';
$string['courselimit_desc'] = 'Maximale KI-Anfragen aller Nutzenden in einem Kurs pro Stunde (0: kein Limit). Jeder KI-Hinweis ruft den konfigurierten KI-Anbieter der Website auf und kann Kosten verursachen; legen Sie Nutzer- und Kurslimits fest.';
$string['courselimitreached'] = 'Dieser Kurs hat das Limit von {$a} Hinweisen in der letzten Stunde erreicht. Versuchen Sie es später erneut.';
$string['disclosure'] = 'Ein KI-Tutor, inspiriert von Nikola Tesla. Er gibt Hinweise statt Lösungen und kann sich irren.';
$string['disclosure_other'] = 'Ein KI-Tutor. Er gibt Hinweise statt Lösungen und kann sich irren.';
$string['disclosure_rules'] = 'Ein Tutor, inspiriert von Nikola Tesla. Er gibt regelbasierte Hinweise ohne KI und kann sich irren.';
$string['disclosure_rules_other'] = 'Ein Tutor, der regelbasierte Hinweise ohne KI gibt und sich irren kann.';
$string['emptywork'] = 'Schreiben oder bauen Sie zuerst etwas, und fragen Sie dann nach einem Hinweis.';
$string['enabled'] = 'Tutor aktivieren';
$string['enabled_desc'] = 'Zeigt die Tutorfigur in den Laboren an. In Tests nur, wenn die Lehrkraft KI-Hinweise pro Frage aktiviert. Standardmäßig deaktiviert.';
$string['expand'] = 'Schaltfläche vergrößern';
$string['fallback1'] = 'Lesen Sie die Aufgabe noch einmal. Was soll das Programm tun und was tut es jetzt? Formulieren Sie es in einem Satz.';
$string['fallback2'] = 'Führen Sie das Programm mit einem sehr kleinen Beispiel aus und vergleichen Sie das Ergebnis mit Ihrer Erwartung. Die erste Abweichung ist die Stelle, die Sie prüfen sollten.';
$string['fallback3'] = 'Gehen Sie das Programm Zeile für Zeile mit diesem kleinen Beispiel durch und notieren Sie den Wert jeder Variablen nach jeder Zeile. Die Zeile, nach der ein Wert nicht wie erwartet ist, muss geändert werden.';
$string['followup'] = 'Anschlussfrage stellen';
$string['followup_placeholder'] = 'Stellen Sie eine kurze Frage zu diesem Hinweis...';
$string['labtutor:ask'] = 'Den Labortutor um einen Hinweis bitten';
$string['levelbadge'] = 'Hinweis {$a->level} von {$a->max}';
$string['limit'] = 'Anfragen pro Stunde';
$string['limit_desc'] = 'Maximale KI-Anfragen pro Person in einer Stunde (0: kein Limit).';
$string['limitreached'] = 'Sie haben in der letzten Stunde {$a} Hinweise angefordert, das erlaubte Maximum. Versuchen Sie es später erneut.';
$string['morehelp'] = 'Mehr Hilfe';
$string['name'] = 'Name des Tutors';
$string['name_desc'] = 'Der Name, der auf der Schaltfläche und in der Sprechblase angezeigt wird.';
$string['openquiz'] = 'KI-Hinweise sind pausiert, solange ein Testversuch ohne KI-Hinweise offen ist. Beende den Test „{$a}“, um die KI wieder zu nutzen; inzwischen gibt es regelbasierte Hinweise.';
$string['pluginname'] = 'Labortutor';
$string['privacy:metadata:core_ai'] = 'Der Labortutor speichert selbst keine Daten. Wenn die KI der Website antwortet, werden Aufgabe und Arbeit an den KI-Anbieter gesendet und die Anfrage wird vom Moodle-KI-Subsystem protokolliert.';
$string['runfirst'] = 'Führen Sie zuerst das Programm aus und fragen Sie mich dann noch einmal. Wenn ich sehe, was es ausgibt oder welchen Fehler es meldet, ist mein Hinweis genauer.';
$string['say_eq'] = 'ist gleich';
$string['say_ge'] = 'ist größer oder gleich';
$string['say_le'] = 'ist kleiner oder gleich';
$string['say_ne'] = 'ist ungleich';
$string['send'] = 'Fragen';
$string['typing'] = 'Denkt nach';
$string['useai'] = 'KI der Website verwenden';
$string['useai_desc'] = 'Mit einem KI-Anbieter der Website (Website-Administration, Allgemein, KI) beantwortet der Tutor Fragen zur Arbeit. Ohne Anbieter oder wenn deaktiviert, gibt der Tutor nur regelbasierte Hinweise.';

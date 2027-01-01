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
 * Strings of local_labtutor, fr.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'L\'IA est occupée avec d\'autres élèves. Voici un indice basé sur des règles ; redemandez dans une minute.';
$string['aifailed'] = 'L\'IA n\'a pas pu répondre pour le moment.';
$string['aioff'] = 'L\'aide par IA n\'est pas disponible ici.';
$string['aipolicy'] = 'Acceptez d\'abord la politique d\'IA du site.';
$string['ask'] = 'Demander à {$a}';
$string['asking'] = '{$a} réfléchit...';
$string['avatarlabel'] = 'Tuteur {$a}';
$string['cachedef_requests'] = 'Requêtes au tuteur au cours de la dernière heure';
$string['chip_check'] = 'Que vérifier en premier ?';
$string['chip_error'] = 'Expliquer l\'erreur';
$string['chip_example'] = 'Petit exemple de test';
$string['clear'] = 'Nouvelle conversation';
$string['close'] = 'Fermer';
$string['compact'] = 'Bouton compact';
$string['courselimit'] = 'Requêtes par cours et par heure';
$string['courselimit_desc'] = 'Nombre maximal de requêtes IA pour tous les utilisateurs d\'un même cours en une heure (0 : sans limite). Chaque indice IA appelle le fournisseur d\'IA du site et peut engendrer des coûts ; définissez des limites par utilisateur et par cours.';
$string['courselimitreached'] = 'Ce cours a atteint la limite de {$a} indices au cours de la dernière heure. Réessayez plus tard.';
$string['disclosure'] = 'Un tuteur IA inspiré de Nikola Tesla. Il donne des indices, pas la solution, et peut se tromper.';
$string['disclosure_other'] = 'Un tuteur IA. Il donne des indices, pas la solution, et peut se tromper.';
$string['disclosure_rules'] = 'Un tuteur inspiré de Nikola Tesla. Il donne des indices basés sur des règles, sans IA, et peut se tromper.';
$string['disclosure_rules_other'] = 'Un tuteur qui donne des indices basés sur des règles, sans IA, et peut se tromper.';
$string['dockleft'] = 'Déplacer à gauche';
$string['dockright'] = 'Déplacer à droite';
$string['emptywork'] = 'Écrivez ou construisez d\'abord quelque chose, puis demandez un indice.';
$string['enabled'] = 'Activer le tuteur';
$string['enabled_desc'] = 'Affiche le personnage tuteur dans les laboratoires. Dans les tests, uniquement lorsque l\'enseignant l\'active par question. Désactivé par défaut.';
$string['eventhintrequested'] = 'Indice du tuteur de laboratoire demandé';
$string['expand'] = 'Agrandir le bouton';
$string['fallback1'] = 'Relisez l\'exercice. Que doit faire le programme et que fait-il actuellement ? Dites-le en une phrase.';
$string['fallback2'] = 'Exécutez le programme avec un très petit exemple et comparez le résultat à ce que vous attendiez. Le premier endroit où ils diffèrent est celui à examiner.';
$string['fallback3'] = 'Parcourez le programme ligne par ligne avec ce petit exemple et notez la valeur de chaque variable après chaque ligne. La ligne après laquelle une valeur n\'est pas celle attendue est celle à modifier.';
$string['followup'] = 'Poser une question complémentaire';
$string['followup_placeholder'] = 'Posez une courte question sur cet indice...';
$string['labhint1'] = 'Relisez l\'exercice. Quel doit être le résultat et qu\'avez-vous maintenant ? Dites-le en une phrase.';
$string['labhint2'] = 'Changez une seule chose, regardez ce qui se passe et comparez avec ce que vous attendiez. La première différence montre l\'endroit à regarder.';
$string['labhint3'] = 'Parcourez votre travail étape par étape depuis le début ; à chaque étape, dites ce qu\'elle doit faire et vérifiez-le. La première étape qui n\'est pas comme prévu est celle à changer.';
$string['labtutor:ask'] = 'Demander un indice au tuteur de laboratoire';
$string['levelbadge'] = 'Indice {$a->level} sur {$a->max}';
$string['limit'] = 'Requêtes par heure';
$string['limit_desc'] = 'Nombre maximal de requêtes IA qu\'un utilisateur peut effectuer en une heure (0 : sans limite).';
$string['limitreached'] = 'Vous avez demandé {$a} indices au cours de la dernière heure, le maximum autorisé. Réessayez plus tard.';
$string['listen'] = 'Écouter';
$string['mode_ai'] = 'IA';
$string['mode_paused'] = 'En pause';
$string['mode_rules'] = 'Règles';
$string['morehelp'] = 'Plus d\'aide';
$string['name'] = 'Nom du tuteur';
$string['name_desc'] = 'Le nom affiché sur le bouton du tuteur et dans la bulle.';
$string['openquiz'] = 'Les indices IA sont en pause tant qu\'une tentative de test sans indices IA est ouverte. Terminez le test « {$a} » pour réutiliser l\'IA ; en attendant, voici des indices basés sur des règles.';
$string['parallel'] = 'Requêtes IA simultanées';
$string['parallel_desc'] = 'Nombre de requêtes IA de tous les utilisateurs pouvant s\'exécuter en même temps (0 : sans limite). Au-delà, l\'élève reçoit aussitôt un indice basé sur des règles au lieu d\'attendre. Avec un modèle d\'IA sur votre propre serveur, indiquez environ 20 divisé par la durée d\'une réponse en secondes, par exemple 5 ; avec un fournisseur dans le cloud, laissez 0.';
$string['pluginname'] = 'Tuteur de laboratoire';
$string['privacy:metadata:core_ai'] = 'Le tuteur de laboratoire ne stocke aucune donnée lui-même. Lorsque l\'IA du site répond, l\'exercice et le travail de l\'étudiant sont envoyés au fournisseur d\'IA et la requête est enregistrée par le sous-système IA de Moodle.';
$string['runfirst'] = 'Exécutez d\'abord le programme, puis redemandez-moi. Quand je vois ce qu\'il affiche ou quelle erreur il signale, mon indice est plus précis.';
$string['say_and'] = 'et';
$string['say_dec'] = 'moins moins';
$string['say_eq'] = 'est égal à';
$string['say_ge'] = 'est supérieur ou égal à';
$string['say_inc'] = 'plus plus';
$string['say_le'] = 'est inférieur ou égal à';
$string['say_ne'] = 'est différent de';
$string['say_or'] = 'ou';
$string['send'] = 'Demander';
$string['speech'] = 'Lire les réponses à voix haute';
$string['speech_browser'] = 'Voix du navigateur';
$string['speech_desc'] = 'Affiche un bouton Écouter sous chaque réponse du tuteur. Utilise la voix du navigateur de l\'étudiant ; Si le navigateur n’a pas de voix serbe, le serbe est lu par une voix croate ou bosniaque ; sans voix adaptée, le bouton est masqué. Certains navigateurs (par exemple Edge) utilisent un service vocal en ligne de leur éditeur, de sorte que le texte de la réponse peut quitter l\'appareil. Seule la réponse du tuteur est lue, jamais le travail de l\'étudiant.';
$string['speech_off'] = 'Désactivé';
$string['speechrate'] = 'Vitesse de lecture : {$a}x';
$string['status'] = 'Statut';
$string['status_ai'] = 'Actif avec un fournisseur IA (la génération de texte est disponible).';
$string['status_coursehint'] = 'Configurez les fournisseurs dans <a href="{$a}">Administration du site → Général → IA</a>. Les enseignants peuvent désactiver l\'IA par cours (Moodle 5.1+) ou masquer le tuteur via la capacité <code>local/labtutor:ask</code>.';
$string['status_off'] = 'Le tuteur est désactivé.';
$string['status_rules'] = 'Actif uniquement en mode règles (aucun fournisseur IA de génération de texte activé ou IA désactivée).';
$string['stoplisten'] = 'Arrêter';
$string['timeout'] = 'L\'IA met trop de temps à répondre. Passage aux indices par règles.';
$string['typing'] = 'Réfléchit';
$string['useai'] = 'Utiliser l\'IA du site';
$string['useai_desc'] = 'Avec un fournisseur d\'IA du site (Administration du site, Général, IA), le tuteur répond aux questions de l\'étudiant sur son travail. Sans fournisseur ou si cette option est désactivée, le tuteur ne donne que des indices basés sur des règles.';
$string['userules'] = 'Utiliser les règles';

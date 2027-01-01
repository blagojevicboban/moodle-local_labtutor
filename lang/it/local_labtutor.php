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
 * Strings of local_labtutor, it.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'L\'IA è occupata con altri studenti. Ecco un suggerimento basato su regole; chiedi di nuovo tra un minuto.';
$string['aifailed'] = 'L\'IA non ha potuto rispondere in questo momento.';
$string['aioff'] = 'L\'aiuto IA non è disponibile qui.';
$string['aipolicy'] = 'Accetta prima la politica IA del sito.';
$string['ask'] = 'Chiedi a {$a}';
$string['asking'] = '{$a} sta pensando...';
$string['avatarlabel'] = 'Tutor {$a}';
$string['cachedef_requests'] = 'Richieste al tutor nell\'ultima ora';
$string['chip_check'] = 'Cosa controllare prima?';
$string['chip_error'] = 'Spiega l\'errore';
$string['chip_example'] = 'Piccolo esempio di test';
$string['clear'] = 'Nuova conversazione';
$string['close'] = 'Chiudi';
$string['compact'] = 'Pulsante compatto';
$string['courselimit'] = 'Richieste per corso all\'ora';
$string['courselimit_desc'] = 'Numero massimo di richieste IA di tutti gli utenti di un corso in un\'ora (0: nessun limite). Ogni suggerimento IA chiama il provider IA configurato sul sito e può comportare costi; imposta limiti per utente e per corso.';
$string['courselimitreached'] = 'Questo corso ha raggiunto il limite di {$a} suggerimenti nell\'ultima ora. Riprova più tardi.';
$string['disclosure'] = 'Un tutor IA ispirato a Nikola Tesla. Fornisce suggerimenti, non soluzioni, e può sbagliare.';
$string['disclosure_other'] = 'Un tutor IA. Fornisce suggerimenti, non soluzioni, e può sbagliare.';
$string['disclosure_rules'] = 'Un tutor ispirato a Nikola Tesla. Fornisce suggerimenti basati su regole, senza IA, e può sbagliare.';
$string['disclosure_rules_other'] = 'Un tutor che fornisce suggerimenti basati su regole, senza IA, e può sbagliare.';
$string['dockleft'] = 'Sposta a sinistra';
$string['dockright'] = 'Sposta a destra';
$string['emptywork'] = 'Scrivi o costruisci prima qualcosa, poi chiedi un suggerimento.';
$string['enabled'] = 'Abilita il tutor';
$string['enabled_desc'] = 'Mostra il tutor nei laboratori. Nei quiz solo quando il docente abilita i suggerimenti per domanda. Disattivato per impostazione predefinita.';
$string['eventhintrequested'] = 'Suggerimento del tutor di laboratorio richiesto';
$string['expand'] = 'Espandi pulsante';
$string['fallback1'] = 'Rileggi l\'esercizio. Cosa dovrebbe fare il programma e cosa fa adesso? Dillo in una frase.';
$string['fallback2'] = 'Esegui il programma con un esempio molto piccolo e confronta il risultato con quello atteso. Il primo punto in cui differiscono è quello da controllare.';
$string['fallback3'] = 'Segui il programma riga per riga con quel piccolo esempio e annota il valore di ogni variabile dopo ogni riga. La riga dopo la quale un valore non è quello atteso è quella da cambiare.';
$string['followup'] = 'Fai una domanda di approfondimento';
$string['followup_placeholder'] = 'Fai una breve domanda su questo suggerimento...';
$string['labhint1'] = 'Rileggi l\'esercizio. Quale dovrebbe essere il risultato e che cosa hai adesso? Dillo in una frase.';
$string['labhint2'] = 'Cambia una sola cosa, guarda che cosa succede e confrontalo con quello che ti aspettavi. La prima differenza mostra il punto da guardare.';
$string['labhint3'] = 'Ripercorri il tuo lavoro passo per passo dall\'inizio; a ogni passo di\' che cosa dovrebbe fare e verificalo. Il primo passo che non è come previsto è quello da cambiare.';
$string['labtutor:ask'] = 'Chiedi un suggerimento al tutor di laboratorio';
$string['levelbadge'] = 'Suggerimento {$a->level} di {$a->max}';
$string['limit'] = 'Richieste all\'ora';
$string['limit_desc'] = 'Numero massimo di richieste IA che un utente può effettuare in un\'ora (0: nessun limite).';
$string['limitreached'] = 'Hai chiesto {$a} suggerimenti nell\'ultima ora, il massimo consentito. Riprova più tardi.';
$string['listen'] = 'Ascolta';
$string['mode_ai'] = 'IA';
$string['mode_paused'] = 'In pausa';
$string['mode_rules'] = 'Regole';
$string['morehelp'] = 'Altro aiuto';
$string['name'] = 'Nome del tutor';
$string['name_desc'] = 'Il nome mostrato sul pulsante del tutor e nel fumetto.';
$string['openquiz'] = 'I suggerimenti IA sono in pausa mentre hai un tentativo di quiz aperto senza suggerimenti IA. Termina il quiz «{$a}» per usare di nuovo l\'IA; nel frattempo ecco suggerimenti basati su regole.';
$string['parallel'] = 'Richieste IA simultanee';
$string['parallel_desc'] = 'Quante richieste IA di tutti gli utenti possono essere eseguite contemporaneamente (0: nessun limite). Oltre il limite lo studente riceve subito un suggerimento basato su regole invece di attendere. Con un modello di IA sul proprio server indicare circa 20 diviso i secondi di una risposta, per esempio 5; con un fornitore cloud lasciare 0.';
$string['pluginname'] = 'Tutor di laboratorio';
$string['privacy:metadata:core_ai'] = 'Il tutor di laboratorio non memorizza dati propri. Quando risponde l\'IA del sito, l\'esercizio e il lavoro dello studente vengono inviati al provider IA e la richiesta viene registrata dal sottosistema IA di Moodle.';
$string['runfirst'] = 'Esegui prima il programma, poi chiedimi di nuovo. Quando vedo che cosa stampa o quale errore segnala, il mio suggerimento è più preciso.';
$string['say_and'] = 'e';
$string['say_dec'] = 'meno meno';
$string['say_eq'] = 'è uguale a';
$string['say_ge'] = 'è maggiore o uguale a';
$string['say_inc'] = 'più più';
$string['say_le'] = 'è minore o uguale a';
$string['say_ne'] = 'è diverso da';
$string['say_or'] = 'o';
$string['send'] = 'Chiedi';
$string['speech'] = 'Leggi le risposte ad alta voce';
$string['speech_browser'] = 'Voce del browser';
$string['speech_desc'] = 'Mostra un pulsante Ascolta sotto ogni risposta del tutor. Utilizza la voce del browser dello studente; senza una voce adatta il pulsante viene nascosto. Alcuni browser (ad esempio Edge) usano un servizio vocale online del proprio fornitore, quindi il testo della risposta può lasciare il dispositivo. Viene letta solo la risposta del tutor, mai il lavoro dello studente.';
$string['speech_off'] = 'Disattivato';
$string['speechrate'] = 'Velocità di lettura: {$a}x';
$string['status'] = 'Stato';
$string['status_ai'] = 'Attivo con provider IA (la generazione di testo è disponibile).';
$string['status_coursehint'] = 'Configura i provider in <a href="{$a}">Amministrazione del sito → Generale → IA</a>. I docenti possono disattivare l\'IA per corso (Moodle 5.1+) o nascondere il tutor tramite la capacità <code>local/labtutor:ask</code>.';
$string['status_off'] = 'Il tutor è disattivato.';
$string['status_rules'] = 'Attivo solo in modalità regole (nessun provider IA per generazione testo abilitato o IA disattivata).';
$string['stoplisten'] = 'Ferma';
$string['timeout'] = 'L\'IA sta impiegando troppo tempo. Passaggio ai suggerimenti basati su regole.';
$string['typing'] = 'Sta pensando';
$string['useai'] = 'Usa l\'IA del sito';
$string['useai_desc'] = 'Con un provider IA del sito (Amministrazione del sito, Generale, IA) il tutor risponde alle domande dello studente sul lavoro. Senza provider o se disattivato, fornisce solo suggerimenti basati su regole.';
$string['userules'] = 'Usa le regole';

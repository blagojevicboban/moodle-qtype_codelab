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
 * Strings for component 'qtype_codelab', language 'it' (Italian).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Aggiungi altri {no} test';
$string['aihints'] = 'Spiegazioni dell\'IA';
$string['aihints_help'] = 'Quando l\'amministratore ha attivato le spiegazioni degli errori con l\'IA di CodeLab per TinyMCE, gli studenti hanno, sotto un messaggio del compilatore o un errore del loro programma, un pulsante che chiede all\'IA del sito di spiegarlo. L\'IA ha l\'istruzione di non scrivere mai la correzione. Senza questa opzione il pulsante non viene mai mostrato in un quiz.';
$string['aihints_label'] = 'Gli studenti possono chiedere all\'IA di spiegare un messaggio del compilatore o un errore';
$string['answer'] = 'Programma';
$string['answerlabel'] = 'Il tuo programma ({$a})';
$string['assist'] = 'Aiuto alla scrittura';
$string['badargs'] = 'Al massimo 16 argomenti, uno per riga, ciascuno di al massimo 256 caratteri; SQL non ne ha.';
$string['badlimit'] = 'Indica un numero intero da 1 a {$a}, oppure lascia vuoto per il valore predefinito.';
$string['badregex'] = 'Questa non è un\'espressione regolare valida.';
$string['badtimelimit'] = 'Indicare un numero di secondi da 0.1 a 30, oppure lasciare vuoto per nessun limite.';
$string['badtolerance'] = 'Indica un numero pari o maggiore di 0, per esempio 0.001.';
$string['blanks_changed'] = 'La parte data del programma non è più com\'era.';
$string['blanks_instruction'] = 'Scrivi il tuo codice nei posti vuoti. Il resto del programma è dato e non può essere modificato.';
$string['blanks_misplaced'] = 'Scrivi {{BLANK}} da solo sulla sua riga. Non può essere usato insieme alla ricerca dell\'errore.';
$string['blanks_solution'] = 'La soluzione deve essere tutto il codice iniziale, con righe diverse solo nei posti di {{BLANK}}.';
$string['blanks_unfilled'] = 'Scrivi il codice in ogni posto vuoto del programma.';
$string['bugline'] = 'Riga con l’errore';
$string['bugline_help'] = 'Numero della riga del modello (il programma con l’errore) che contiene l’errore, a partire da 1. Gli studenti scelgono questa riga tra le righe del modello.';
$string['bugsafe'] = 'Righe che non sono il bug';
$string['bugsafe_help'] = 'Righe del modello che certamente non sono il bug, ad esempio 1-3, 7. Gli studenti le vedono bloccate e non possono modificarle, quindi hanno meno righe da sospettare; la riga con il bug resta libera. Lasciare vuoto per non bloccare nulla.';
$string['bugsafebug'] = 'La riga {$a} è la riga con il bug: non può essere bloccata.';
$string['bulkcheck'] = 'Controlla le soluzioni CodeLab';
$string['bulkcheck_again'] = 'Controlla di nuovo';
$string['bulkcheck_bank'] = 'Banca delle domande';
$string['bulkcheck_done'] = '{$a->total} domande controllate: {$a->ok} superano tutti i loro test, {$a->problems} richiedono attenzione.';
$string['bulkcheck_finished'] = 'Finito.';
$string['bulkcheck_intro'] = 'La soluzione di ciascuna delle {$a} domande CodeLab nelle banche delle domande di questo corso viene eseguita sul server Jobe con i test della sua domanda, una alla volta. Le domande la cui soluzione fallisce, non compila o manca sono elencate per prime. I risultati delle soluzioni già controllate vengono dalla cache.';
$string['bulkcheck_none'] = 'Non ci sono domande CodeLab nelle banche delle domande di questo corso.';
$string['bulkcheck_progress'] = 'Controllo {$a->done} di {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Risultato';
$string['bulkcheck_start'] = 'Avvia il controllo';
$string['cachedef_orderchecks'] = 'Orari delle ultime verifiche dell’ordine e degli output, per il limite al minuto';
$string['cachedef_results'] = 'Risultati dei test dei programmi inviati';
$string['check_compile'] = 'Non compila';
$string['check_failed'] = 'Supera {$a->passed} test su {$a->total}';
$string['check_jobe'] = 'Jobe non ha potuto eseguirla';
$string['check_nosolution'] = 'Nessuna soluzione';
$string['check_notests'] = 'Nessun test (valutata dal docente)';
$string['check_ok'] = 'Supera tutti i test ({$a->total})';
$string['checker'] = 'Script di verifica';
$string['checker_empty'] = 'Scrivi lo script di verifica.';
$string['checker_error'] = 'Lo script di verifica non funziona: {$a}';
$string['checker_help'] = 'Una funzione <code>check(stdin, actual, expected)</code> che riceve l’input di un test, l’output del programma e l’output atteso. Restituisce True o False, un numero da 0 a 1 (la parte dei punti del test), oppure un numero e un messaggio per lo studente. Lo script viene eseguito sul server dopo il programma dello studente, al massimo 5 secondi per tutti i test insieme. Gli studenti non lo vedono mai, solo i suoi messaggi per i test che non sono nascosti. Quando lo script fallisce, la risposta viene valutata dal docente.';
$string['checker_language'] = 'Le domande SQL e HTML non possono usare uno script di verifica.';
$string['checker_limit'] = 'Troppe verifiche dell’output in un minuto. Attendi un po’ e riprova.';
$string['checker_noresult'] = 'Lo script è terminato senza un risultato.';
$string['checker_unavailable'] = 'Ora non è stato possibile verificare gli output. Riprova tra un momento; questo non cambia il tuo voto.';
$string['checkerlang'] = 'Linguaggio dello script di verifica';
$string['checkfailed'] = 'Non è stato possibile controllare il programma sul server (Jobe), quindi questo tentativo non conta. Premi di nuovo Controlla tra un momento.';
$string['checkorder'] = 'Controlla l\'ordine';
$string['classanalysis'] = 'Analisi';
$string['classanswers'] = 'Risposte';
$string['classempty'] = 'Ancora nessuna risposta.';
$string['classemptyoutput'] = '(nessun output)';
$string['classexportcsv'] = 'Esporta CSV';
$string['classgrades'] = 'Voti (percentuale)';
$string['classhidenames'] = 'Nascondi i nomi';
$string['classmessages'] = 'Messaggi del compilatore più frequenti';
$string['classnotgraded'] = 'non valutata';
$string['classother'] = '{$a} risposte ad altre versioni della domanda non vengono analizzate.';
$string['classpending'] = 'Si stanno controllando altre {$a} risposte; l\'analisi cresce tra un momento.';
$string['classshownames'] = 'Mostra i nomi';
$string['classsimilar'] = 'Consegne simili';
$string['classsimilarnote'] = 'Confrontate localmente per struttura del codice (ignorando nomi di variabili, spazi, commenti e codice iniziale); verifica le risposte prima di decidere.';
$string['classsimilarpart'] = 'Righe {$a->a} della prima e {$a->b} della seconda ({$a->percent} %)';
$string['classstudent'] = 'Studente {$a}';
$string['classsummary'] = 'Risposte: {$a->answers} · non compilano: {$a->compile} · errore in un test: {$a->runtime} · oltre il limite di tempo o di memoria: {$a->timelimit}';
$string['classtest'] = 'Test {$a->n}: {$a->passed} su {$a->total} lo superano';
$string['classtesthidden'] = 'Test {$a->n} (nascosto): {$a->passed} su {$a->total} lo superano';
$string['classunchecked'] = 'Il server non ha potuto controllare {$a} risposte.';
$string['classwork'] = 'Lavoro della classe';
$string['classwrong'] = 'Output errati frequenti:';
$string['codeheader'] = 'Codice';
$string['collapseall'] = 'Comprimi tutto';
$string['compare'] = 'Confronto dell\'output';
$string['compare_help'] = 'Come l\'output del programma viene confrontato con l\'output atteso di ogni test.

* **Esattamente**: conta ogni carattere.
* **Gli spazi alla fine non contano**: gli spazi alla fine delle righe e le righe vuote alla fine vengono ignorati.
* **Righe in qualsiasi ordine**: come il precedente, ma le righe possono venire in qualsiasi ordine, per le query SQL senza ORDER BY.
* **Numeri con tolleranza**: gli output vengono confrontati parola per parola, e due numeri sono uguali quando non differiscono più della tolleranza (assoluta, o relativa al numero maggiore). Spazi e a capo tra le parole non contano.
* **Espressione regolare**: l\'output atteso di ogni test è un\'espressione regolare (PCRE) che deve corrispondere all\'intero output, per esempio <code>Sum: [0-9]+</code>. Gli output attesi vuoti vengono riempiti dalla soluzione con modelli che corrispondono solo a quell\'output.
* **Script di verifica**: un tuo script indica quanto è corretto l’output, per esercizi con più output corretti e per una parte dei punti.';
$string['comparison_checker'] = 'Script di verifica';
$string['comparison_exact'] = 'Esattamente';
$string['comparison_numbers'] = 'Numeri con tolleranza';
$string['comparison_regex'] = 'Espressione regolare';
$string['comparison_spaces'] = 'Gli spazi alla fine non contano';
$string['comparison_unordered'] = 'Righe in qualsiasi ordine (righe SQL)';
$string['compileerror'] = 'Il programma non compila:';
$string['cputime'] = 'Limite di tempo CPU (secondi)';
$string['cputime_help'] = 'Tempo CPU massimo di un\'esecuzione di un test quando la risposta viene valutata. Vuoto: l\'impostazione del plugin dell\'editor CodeLab (5 secondi se non modificata). Al massimo {$a} secondi (fissato dall\'amministratore). Esegui ed Esegui i test durante il tentativo mantengono l\'impostazione del sito.';
$string['distractors'] = 'Righe distrattrici';
$string['distractors_help'] = 'Righe mescolate con le righe della soluzione ma che non ne fanno parte, una per riga (per esempio una condizione sbagliata o una riga inutile). Gli studenti che le usano non superano i test.';
$string['expandall'] = 'Espandi tutto';
$string['failed'] = 'Non superato';
$string['findbug'] = 'Trova l’errore';
$string['findbug_help'] = 'Il modello è il programma con un errore e la soluzione è il programma corretto. Gli studenti scelgono la riga con l’errore e correggono il programma. Metà del voto è per la riga giusta, metà per una correzione che supera i test. I test devono distinguere i due programmi.';
$string['findbug_instruction'] = 'Questo programma ha un errore. Scegli la riga che lo contiene, poi correggi il programma nell’editor qui sotto.';
$string['findbug_label'] = 'Gli studenti trovano la riga con l’errore e la correggono';
$string['findbug_legend'] = 'Riga con l’errore';
$string['findbug_line'] = 'Riga {$a}';
$string['findbug_lineright'] = 'Hai trovato la riga con l’errore.';
$string['findbug_linewrong'] = 'L’errore è alla riga {$a}.';
$string['findbug_noline'] = 'Scegli la riga con l’errore.';
$string['findbugbadline'] = 'Inserisci una riga del modello, da 1 a {$a}.';
$string['findbugbadlinesuggest'] = 'Inserisci la riga con l’errore. Il modello e la soluzione differiscono alla riga: {$a}.';
$string['findbugnosolution'] = 'Una domanda «Trova l’errore» richiede il programma corretto come soluzione.';
$string['findbugnotemplate'] = 'Una domanda «Trova l’errore» richiede il modello: il programma con l’errore.';
$string['findbugnotests'] = 'Una domanda «Trova l’errore» richiede almeno un test.';
$string['gaps'] = 'Spazi da completare';
$string['gaps_help'] = 'Numero di espressioni nascoste come spazi nelle righe di un problema di Parsons (0 solo ordinamento). Gli studenti li completano mentre ordinano le righe.';
$string['gaps_none'] = '0 (solo ordinamento)';
$string['generator'] = 'Generatore di input (Python)';
$string['generator_help'] = 'Alcune righe di Python che stampano un input casuale del compito. Verifica con input casuali lo esegue 20 volte con un altro seme, esegue la soluzione modello su ogni input e mostra quelli in cui fallisce. Il generatore non viene salvato.';
$string['hiddensummary'] = 'Test nascosti superati: {$a->passed} su {$a->total}';
$string['history'] = 'Cronologia di scrittura';
$string['history_help'] = 'Mentre si risponde, istantanee del codice vengono salvate con il tentativo: ogni 25 secondi se il codice cambia, subito dopo l\'inserimento di oltre 50 caratteri in una volta e a ogni Esegui e Verifica. Nella revisione i docenti che vedono i report del quiz ottengono una linea temporale con i grandi inserimenti evidenziati. Gli studenti ne sono informati.';
$string['history_label'] = 'Registra come viene scritta la risposta (linea temporale nella revisione)';
$string['historychecks'] = 'Verifiche';
$string['historycode'] = 'Codice nell\'istantanea scelta';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Correzioni rapide usate';
$string['historyinsert'] = '{$a} caratteri inseriti in una volta';
$string['historyminutes'] = 'Minuti dalla prima all\'ultima istantanea';
$string['historynotice'] = 'Il modo in cui scrivi questa risposta (istantanee del codice) viene salvato con il tentativo per il tuo docente.';
$string['historypasted'] = 'Parte della risposta inserita in una volta';
$string['historypastes'] = 'Grandi inserimenti';
$string['historypos'] = 'Istantanea {$a->number} di {$a->total}, {$a->time} dopo la prima';
$string['historyruns'] = 'Esecuzioni';
$string['historysetting'] = 'Cronologia di scrittura';
$string['historysetting_desc'] = 'Registra come vengono scritte le risposte nelle domande con l\'opzione attiva. Disattivato: su questo sito non viene registrato nulla.';
$string['historyslider'] = 'Istantanea';
$string['historytitle'] = 'Come è stata scritta la risposta ({$a} istantanee)';
$string['historywarning'] = 'Più di metà di questa risposta è stata inserita in una volta.';
$string['httpneedsrunner'] = 'Un test di un server HTTP (request) è possibile solo se i programmi di questo linguaggio sono valutati su CodeLab runner.';
$string['importcr'] = 'Import CodeRunner XML';
$string['importcr_category'] = 'Target question category';
$string['importcr_done'] = 'Imported {$a->converted} CodeLab questions ({$a->skipped} skipped).';
$string['importcr_failed'] = 'The Moodle XML importer reported an error ({$a->converted} converted, {$a->skipped} skipped).';
$string['importcr_file'] = 'CodeRunner Moodle XML file';
$string['importcr_intro'] = 'Upload a Moodle XML file exported from CodeRunner. Supported C, C++, Python, Java, C#, JavaScript, PHP, Pascal, SQL and other standard questions are converted directly into CodeLab questions in the chosen category.';
$string['importcr_invalid'] = 'The uploaded file is not a valid Moodle XML quiz export.';
$string['importcr_none'] = 'No supported CodeRunner questions were found in the uploaded XML file.';
$string['importcr_reason'] = 'Reason';
$string['importcr_skipped'] = 'Skipped questions';
$string['importcr_submit'] = 'Import into question bank';
$string['importcr_type'] = 'CodeRunner type';
$string['lang_bash'] = 'Bash';
$string['lang_c'] = 'C';
$string['lang_cpp'] = 'C++';
$string['lang_csharp'] = 'C#';
$string['lang_dart'] = 'Dart';
$string['lang_elixir'] = 'Elixir';
$string['lang_go'] = 'Go';
$string['lang_haskell'] = 'Haskell';
$string['lang_java'] = 'Java';
$string['lang_javascript'] = 'JavaScript (Node.js)';
$string['lang_julia'] = 'Julia';
$string['lang_kotlin'] = 'Kotlin';
$string['lang_lua'] = 'Lua';
$string['lang_mysql'] = 'MySQL (MariaDB)';
$string['lang_octave'] = 'Octave';
$string['lang_pascal'] = 'Pascal';
$string['lang_perl'] = 'Perl';
$string['lang_php'] = 'PHP';
$string['lang_python'] = 'Python';
$string['lang_r'] = 'R';
$string['lang_ruby'] = 'Ruby';
$string['lang_rust'] = 'Rust';
$string['lang_scala'] = 'Scala';
$string['lang_scheme'] = 'Scheme';
$string['lang_swift'] = 'Swift';
$string['lang_typescript'] = 'TypeScript';
$string['lang_web'] = 'HTML / CSS / JS (asserzioni)';
$string['language'] = 'Linguaggio di programmazione';
$string['lockframe'] = 'Mostra il codice prima e dopo';
$string['lockframe_help'] = 'Disattivato (predefinito): il codice prima e dopo la risposta è nascosto e viene aggiunto all\'esecuzione del programma. Attivato: gli studenti lo vedono come righe bloccate attorno al punto in cui scrivono. Possono leggerlo ma non modificarlo, e come risposta vengono salvate solo le loro righe. Non per SQL, problemi di Problema di Parsons, Trova l’errore e domande con file.';
$string['lockframe_label'] = 'Gli studenti vedono il codice prima e dopo, bloccato';
$string['lockframe_locked'] = 'Questa parte del programma è bloccata.';
$string['maxcputime'] = 'Tempo CPU massimo di una domanda';
$string['maxcputime_desc'] = 'Le domande non possono chiedere a Jobe più tempo CPU di questo, in secondi per esecuzione.';
$string['maxmemory'] = 'Memoria massima di una domanda';
$string['maxmemory_desc'] = 'Le domande non possono chiedere a Jobe più memoria di questa, in MB per esecuzione.';
$string['memorylimit'] = 'Limite di memoria (MB)';
$string['memorylimit_help'] = 'Memoria massima di un\'esecuzione di un test quando la risposta viene valutata. Vuoto: il valore predefinito del server Jobe. Al massimo {$a} MB (fissato dall\'amministratore). Un linguaggio che ha bisogno di più memoria per avviarsi (JavaScript ha bisogno di 1000 MB) riceve quello che gli serve. Su un CodeLab runner questo limite non si applica a Java, C# e JavaScript: lì ricevono sempre un heap di 256 MB.';
$string['noanswer'] = 'Scrivi prima un programma.';
$string['noassist'] = 'Disattiva il completamento del codice e i suggerimenti (per le verifiche)';
$string['noexpected'] = 'Indica l\'output atteso, o una soluzione da cui calcolarlo.';
$string['nopaste'] = 'Incolla';
$string['nopaste_help'] = 'Gli studenti non possono incollare né trascinare testo nell’editor, quindi devono scrivere il programma. Scrivere, annullare e spostare righe nell’editor funzionano ancora. Scoraggia la copia da altre pagine durante un test, ma non è una garanzia: uno studente che disattiva gli script nel browser può comunque incollare, quindi abbinalo al rapporto di somiglianza dell’analisi della classe.';
$string['nopaste_label'] = 'Blocca incolla e trascinamento di testo nell’editor';
$string['nopastenotice'] = 'Incolla è disattivato per questa domanda. Scrivi il tuo programma.';
$string['notes_line'] = 'Riga';
$string['notes_remove'] = 'Rimuovi';
$string['notes_save'] = 'Salva la nota';
$string['notes_text'] = 'Nota (vuota, viene rimossa)';
$string['notes_title'] = 'Note del docente sotto le righe della risposta';
$string['noteslimit'] = 'Questa risposta ha troppe note.';
$string['ordercheck'] = 'Controllo dell\'ordine';
$string['ordercheck_help'] = 'Gli studenti possono premere Controlla l\'ordine per vedere quante righe sono al loro posto, mai quali. Una riga è al suo posto quando appartiene alla più lunga sequenza comune delle loro righe e delle righe della soluzione (in Python anche con la stessa indentazione); gli spazi non contano e le righe distrattrici non sono mai al loro posto. Con parte del punteggio: una risposta che non supera i test ottiene fino a metà del punteggio per le righe al loro posto. I test decidono sempre il punteggio pieno.';
$string['ordercheck_off'] = 'No';
$string['ordercheck_on'] = 'Sì';
$string['ordercheck_partial'] = 'Sì, con parte del punteggio per l\'ordine';
$string['ordercheckfailed'] = 'Non è stato possibile controllare l\'ordine.';
$string['orderchecklimit'] = 'Troppi controlli dell’ordine al minuto. Attendi un po’ e riprova.';
$string['orderresult'] = 'Righe al loro posto: {$a->placed} di {$a->total}';
$string['outfilemissing'] = 'Il programma non ha scritto il file {$a}.';
$string['outfilename'] = 'File {$a}';
$string['outfileneedsrunner'] = 'Un file di output può essere controllato solo se i programmi di questo linguaggio sono valutati su CodeLab runner (non per SQL e HTML).';
$string['params'] = 'Parametri';
$string['params_badline'] = 'La riga {$a} non è corretta. Esempi: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Lasci vuoto l\'output atteso per calcolarlo per ogni variante.';
$string['params_count'] = 'Numero di varianti';
$string['params_help'] = 'Ogni studente riceve valori diversi. Scriva un parametro per riga e metta {{k}} nel testo della domanda, nel codice e nei test. Un intervallo, un elenco di valori o valori che vanno insieme: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Lasci vuoti gli output attesi: la soluzione li calcola per ogni variante.';
$string['params_newvalues'] = 'Nuovi valori';
$string['params_nooutput'] = 'non è stato possibile calcolare un output atteso, quindi la domanda non è stata salvata. {$a}';
$string['params_regrade'] = 'La nuova versione della domanda non ha una variante con i valori di questo tentativo.';
$string['params_toomany'] = '{$a->variants} varianti con {$a->tests} test sono {$a->runs} esecuzioni della soluzione e ne sono consentite {$a->max}. Scelga meno varianti o test.';
$string['params_undeclared'] = 'Questi segni non sono parametri e restano come sono:';
$string['params_unused'] = 'Non usato nella domanda: {$a}';
$string['params_variant'] = 'Variante {$a->number} ({$a->values})';
$string['parsons'] = 'Problema di Parsons';
$string['parsons_help'] = 'Gli studenti non scrivono il programma: ricevono le righe della soluzione, mescolate con le righe distrattrici, e le mettono in ordine (in Python anche con l\'indentazione giusta). Il programma che formano viene valutato dai test come al solito.';
$string['parsons_label'] = 'Rispondere mettendo in ordine le righe della soluzione';
$string['parsonsadd'] = 'Aggiungi al programma: {$a}';
$string['parsonsanswer'] = 'Il tuo programma';
$string['parsonsdown'] = 'Sposta giù';
$string['parsonsgap'] = 'Spazio nella riga {$a}';
$string['parsonshint'] = 'Trascina le righe nel tuo programma nell\'ordine giusto, oppure fai clic su una riga per aggiungerla alla fine. Alcune righe potrebbero non servire.';
$string['parsonsindent'] = 'Aumenta rientro';
$string['parsonsnosolution'] = 'Un problema di Parsons ha bisogno della soluzione: le sue righe sono quelle che gli studenti mettono in ordine.';
$string['parsonsoutdent'] = 'Riduci rientro';
$string['parsonspool'] = 'Righe';
$string['parsonsprogram'] = 'Il programma formato dalle tue righe (Esegui, Passo e i test lo usano):';
$string['parsonsremove'] = 'Torna alle righe';
$string['parsonsup'] = 'Sposta su';
$string['partial'] = 'Parzialmente corretto: {$a}%';
$string['passed'] = 'Superato';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Lo studente scrive un programma in un editor di codice. Con i test, il programma viene eseguito sul server Jobe con l\'input di ogni test e valutato in base alla quota di test con l\'output giusto. Senza test, lo valuta il docente.';
$string['pluginnameadding'] = 'Aggiunta di una domanda CodeLab';
$string['pluginnameediting'] = 'Modifica di una domanda CodeLab';
$string['pluginnamesummary'] = 'Lo studente scrive un programma in C, C++, Python, Java o C#.';
$string['predict'] = 'Prevedi l\'output';
$string['predict_empty'] = 'Scrivi un output per ogni input.';
$string['predict_help'] = 'Il codice iniziale è il programma. Gli studenti lo leggono e scrivono che cosa stampa per l\'input di ogni test; non possono eseguirlo prima di aver finito. Ogni test conta secondo il suo peso e tutti i test sono mostrati, anche quelli nascosti. Lascia vuoti gli output attesi per prenderli dal programma. Nella revisione, dove è mostrata la risposta corretta, gli studenti possono eseguire il programma e percorrerlo passo per passo.';
$string['predict_instruction'] = 'Leggi il programma e scrivi che cosa stampa.';
$string['predict_label'] = 'Gli studenti leggono il programma e ne scrivono l\'output';
$string['predict_language'] = 'Prevedi l\'output non è per le domande SQL e HTML/CSS/JS.';
$string['predict_nooutput'] = 'Non è stato possibile prendere l\'output dal programma. Controlla il programma e i suoi input, o scrivi tu gli output attesi.';
$string['predict_noprogram'] = 'Scrivi il programma nel campo del codice iniziale.';
$string['predict_output'] = 'Che cosa stampa il programma';
$string['predict_step'] = 'Esegui il programma o percorrilo passo per passo per vedere come è arrivato al suo output.';
$string['predict_summary'] = 'Output corretti: {$a->passed} di {$a->total}';
$string['predict_yours'] = 'Il tuo output';
$string['prefix'] = 'Codice prima';
$string['prefix_help'] = 'Codice aggiunto prima del programma dello studente quando viene eseguito, per esempio righe #include o l\'inizio di una classe. Gli studenti non lo vedono nell\'editor.';
$string['privacy:metadata:history'] = 'Il modo in cui una risposta è stata scritta (istantanee del codice con gli orari) è conservato con il tentativo dal motore delle domande, che lo esporta e lo elimina con il tentativo.';
$string['privacy:metadata:jobe'] = 'Le risposte vengono inviate al server Jobe impostato dall\'amministratore per essere eseguite con i test della domanda. Le risposte stesse sono conservate dal motore delle domande.';
$string['privacy:metadata:jobe:code'] = 'Il programma scritto dallo studente';
$string['privacy:metadata:jobe:stdin'] = 'L\'input di un test';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Quando Python viene eseguito nel browser durante un tentativo (Esegui e Passo), il browser dello studente carica Pyodide (l\'interprete Python) dall\'indirizzo impostato dall\'amministratore, per impostazione predefinita il CDN jsDelivr. Non viene inviata nessuna risposta né input.';
$string['privacy:metadata:pyodide:ipaddress'] = 'L\'indirizzo IP del browser dello studente, come per ogni download';
$string['privacy:metadata:runner'] = 'Quando l\'amministratore imposta un CodeLab runner (proprio o ospitato), le risposte vengono inviate lì per essere eseguite con i test della domanda (SQL sempre, gli altri linguaggi quando il runner è il server di esecuzione e valutazione), ed Esegui durante il tentativo esegue lì il programma mentre lo studente digita il suo input. Il runner conserva un programma solo mentre è in esecuzione. Le risposte stesse sono conservate dal motore delle domande.';
$string['privacy:metadata:runner:code'] = 'Il programma scritto dallo studente';
$string['privacy:metadata:runner:stdin'] = 'L\'input di un test, o l\'input che lo studente digita';
$string['privacy:metadata:runner:userid'] = 'L\'id dello studente, in un token firmato per Esegui durante il tentativo, per limitare il numero di programmi che ogni utente esegue contemporaneamente';
$string['randomallok'] = 'La soluzione modello è stata eseguita senza errori su tutti i {$a} input.';
$string['randomfailed'] = 'La soluzione modello è fallita su {$a} input (in rosso).';
$string['randomgeneratorfailed'] = 'Il generatore è fallito: {$a}';
$string['randomnogenerator'] = 'Scrivi prima un generatore di input in Python (campo avanzato sopra).';
$string['rowsextra'] = 'Righe in più ({$a})';
$string['rowsmissing'] = 'Righe mancanti ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Esegui i test';
$string['sandboxfailed'] = 'Non è stato possibile controllare il programma sul server (Jobe). Lo valuterà il tuo docente.';
$string['savefailing'] = 'Salva anche se la soluzione non supera i test';
$string['showtests'] = 'Test durante il tentativo';
$string['showtests_desc'] = 'Gli studenti possono eseguire i test non nascosti prima di inviare';
$string['solution'] = 'Soluzione';
$string['solution_help'] = 'Il programma del docente. Gli output attesi vuoti dei test vengono riempiti eseguendolo quando la domanda viene salvata; gli studenti lo vedono come risposta corretta nella revisione.';
$string['solutioncheck'] = 'Controllo della soluzione';
$string['solutioncheck_help'] = 'Quando la domanda viene salvata, la soluzione viene eseguita su Jobe con l\'input di ogni test che ha un output atteso, e la domanda viene salvata solo se li supera tutti. Spunta questa casella per salvare comunque, per esempio mentre stai ancora scrivendo i test. Quando Jobe non è raggiungibile, la domanda viene salvata senza il controllo.';
$string['solutionfails'] = 'La soluzione non supera questo test. Il suo output: {$a}';
$string['solutionis'] = 'Una soluzione:';
$string['solutionnocompile'] = 'La soluzione non compila: {$a}';
$string['suffix'] = 'Codice dopo';
$string['suffix_help'] = 'Codice aggiunto dopo il programma dello studente quando viene eseguito, per esempio una funzione main che chiama la funzione dello studente, o la fine di una classe. Gli studenti non lo vedono nell\'editor.';
$string['suggestadd'] = 'Aggiungi i scelti come test';
$string['suggestadded'] = '{$a} test aggiunti (nascosti, peso 1). Salva la domanda per mantenerli.';
$string['suggestai'] = 'Suggerisci casi limite (IA)';
$string['suggestfailed'] = 'Impossibile interrogare l\'IA: {$a}';
$string['suggesting'] = 'Esecuzione della soluzione modello sugli input…';
$string['suggestinput'] = 'Input';
$string['suggestnoai'] = 'L\'IA del sito non può essere usata qui.';
$string['suggestnone'] = 'L\'IA non ha dato input utilizzabili.';
$string['suggestnoroom'] = 'Non ci sono abbastanza test vuoti: aggiungine altri {$a} sotto e riprova.';
$string['suggestnosolution'] = 'Scrivi prima la soluzione modello.';
$string['suggestoutput'] = 'Output della soluzione modello';
$string['suggestpolicy'] = 'Accetta la policy IA del sito per usarla.';
$string['suggestrandom'] = 'Verifica con input casuali';
$string['suggestrunfailed'] = 'La soluzione modello è fallita con questo input:';
$string['template'] = 'Codice iniziale';
$string['template_help'] = 'Codice da cui gli studenti partono nell\'editor; può essere vuoto. Per il codice da completare scrivi un programma intero e metti {{BLANK}} da solo su una riga dove gli studenti devono scrivere; il resto per loro è bloccato.';
$string['test'] = 'Test';
$string['testarguments'] = 'Argomenti';
$string['testcalln'] = 'Test {no}: chiamata di funzione';
$string['testcalln_help'] = 'Una funzione della risposta, i suoi argomenti e il risultato atteso, scritti nel linguaggio della domanda. Compilano il codice del test con una verifica (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), che si può modificare. Questi tre campi non vengono salvati. In Java, C# (<code>AssertEq</code>…), JavaScript e TypeScript il codice del test può usare <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> confronta array e oggetti per valore.';
$string['testcode'] = 'Codice del test';
$string['testcode_help'] = 'Codice eseguito in questo test, per esempio una chiamata della funzione che lo studente scrive: <code>printf("%d\\n", sum(2, 3));</code> o <code>print(sum(2, 3))</code>. Può essere vuoto.

* Se il codice dopo il programma dello studente contiene il segnaposto <code>{{TEST}}</code>, per esempio dentro un main che scrivi tu, il codice del test prende il suo posto.
* Altrimenti un programma C o C++ senza main ne riceve uno: <code>int main(void) { test code return 0; }</code>.
* Negli altri linguaggi il codice del test viene aggiunto alla fine del programma.
* In JavaScript e TypeScript, il codice di test che chiama <code>request(</code> verifica il server HTTP avviato dal programma, per esempio <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (richiede CodeLab runner).

Il test può avere anche un input. Gli studenti vedono il codice dei test che non sono nascosti.';
$string['testcoden'] = 'Test {no}: codice del test';
$string['testexpected'] = 'Output atteso';
$string['testfailed'] = 'Test {$a}: non superato';
$string['testfunction'] = 'Funzione';
$string['testgot'] = 'Output';
$string['testhidden'] = 'Nascosto agli studenti';
$string['testinputn'] = 'Test {no}: input';
$string['testoutexpected'] = 'Contenuto atteso del file di output';
$string['testoutfile'] = 'File di output';
$string['testoutfile_help'] = 'Nome di un file che il programma deve scrivere, per esempio <code>results.csv</code>. Il test è superato quando l\'output e il contenuto del file sono quelli attesi; sono confrontati nello stesso modo. Lasciare vuoto il contenuto per prenderlo dalla soluzione. Richiede CodeLab runner.';
$string['testpartial'] = 'Test {$a->number}: corretto al {$a->percent}%';
$string['testpassed'] = 'Test {$a}: superato';
$string['testresult'] = 'Risultato atteso';
$string['tests'] = 'Test';
$string['tests_desc'] = 'Ogni test dà un input al programma e confronta il suo output con l\'output atteso. Lascia vuoto l\'output atteso per prenderlo dalla soluzione. Senza test, il docente valuta le risposte.';
$string['testsetupn'] = 'Dati per questo test (SQL)';
$string['testsetupn_help'] = 'SQL eseguito dopo il codice nascosto prima della risposta e prima della risposta stessa, per esempio INSERT, UPDATE o DELETE di righe di esempio. Con dati diversi in ogni test la stessa query viene verificata su più insiemi di dati, quindi una risposta che copia solo le righe attese non passa. Spunta SQL: confronta solo l\'output del codice di test quando la risposta modifica il database (INSERT, UPDATE, DELETE, CREATE TABLE): allora il codice di test (per esempio SELECT * FROM book ORDER BY id) mostra lo stato del database e si confronta solo il suo output.';
$string['testsof'] = '{$a->passed} test superati su {$a->total}';
$string['teststatecheck'] = 'SQL: confronta solo l\'output del codice di test';
$string['teststdin'] = 'Input';
$string['testsummary'] = 'Test superati: {$a->passed} su {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Peso';
$string['timelimit'] = 'Limite di tempo per test (s)';
$string['timelimit_help'] = 'Secondi che un test può durare: un test più lungo fallisce come troppo lento, anche se il suo output è giusto. Vuoto: nessun limite. Da 0.1 a 30. Solo il CodeLab runner riporta quanto è durato un test; su Jobe questo campo non ha effetto e conta solo il limite di tempo CPU. Il tempo è misurato sul server e comprende l\'avvio del linguaggio (circa 0.3 secondi per Java e C#), quindi lasciare margine sopra il tempo di una buona soluzione.';
$string['tolerance'] = 'Tolleranza';
$string['tolerance_help'] = 'Per il confronto con i numeri: la differenza più grande tra due numeri che conta ancora come uguaglianza, assoluta o relativa al numero maggiore. Con 0.001, 3.1416 corrisponde a 3.1414 e 1000.4 a 1000.';
$string['tooslow'] = 'Troppo lento: {$a->time} s, il limite è {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: la risposta è la pagina (index.html); i file CSS e JS della domanda sono presi con gli elementi link e script o aggiunti alla fine. Ogni codice di test è un\'asserzione JavaScript eseguita sulla pagina in jsdom, per esempio expect($(\'h1\').textContent).toBe(\'Ciao\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Funzioni: $, $$, text, style, click, type, submit, wait, expect. jsdom non ha layout: dimensioni e posizioni non si possono testare. Esegui mostra la pagina.';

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
 * Strings for component 'qtype_codelab', language 'de' (German).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = '{no} weitere Tests hinzufügen';
$string['aihints'] = 'KI-Erklärungen';
$string['aihints_help'] = 'Wenn der Administrator die KI-Erklärungen von Fehlern von CodeLab für TinyMCE eingeschaltet hat, erhalten Lernende unter einer Compilermeldung oder einem Fehler ihres Programms eine Schaltfläche, die die KI der Website bittet, ihn zu erklären. Die KI hat die Anweisung, nie die Korrektur zu schreiben. Ohne diese Option wird die Schaltfläche in einem Test nie angezeigt.';
$string['aihints_label'] = 'Lernende dürfen die KI bitten, eine Compilermeldung oder einen Fehler zu erklären';
$string['answer'] = 'Programm';
$string['answerlabel'] = 'Ihr Programm ({$a})';
$string['assist'] = 'Eingabehilfe';
$string['badargs'] = 'Höchstens 16 Argumente, eines pro Zeile, jedes höchstens 256 Zeichen; SQL hat keine.';
$string['badlimit'] = 'Geben Sie eine ganze Zahl von 1 bis {$a} an oder lassen Sie das Feld für den Standardwert leer.';
$string['badregex'] = 'Dies ist kein gültiger regulärer Ausdruck.';
$string['badtimelimit'] = 'Geben Sie eine Zahl von Sekunden von 0.1 bis 30 an oder lassen Sie das Feld leer für keine Grenze.';
$string['badtolerance'] = 'Geben Sie eine Zahl von 0 oder mehr an, zum Beispiel 0.001.';
$string['blanks_changed'] = 'Der vorgegebene Teil des Programms ist nicht mehr so, wie er war.';
$string['blanks_instruction'] = 'Schreibe deinen Code an die leeren Stellen. Der Rest des Programms ist vorgegeben und kann nicht geändert werden.';
$string['blanks_misplaced'] = 'Schreiben Sie {{BLANK}} allein in eine Zeile. Es kann nicht zusammen mit der Fehlersuche verwendet werden.';
$string['blanks_solution'] = 'Die Lösung muss der ganze Startcode sein, mit anderen Zeilen nur an den Stellen von {{BLANK}}.';
$string['blanks_unfilled'] = 'Schreibe Code an jede leere Stelle des Programms.';
$string['bugline'] = 'Zeile mit dem Fehler';
$string['bugline_help'] = 'Nummer der Zeile der Vorlage (des Programms mit dem Fehler), in der der Fehler steht, ab 1 gezählt. Die Studierenden wählen diese Zeile aus den Zeilen der Vorlage.';
$string['bugsafe'] = 'Zeilen, die nicht der Fehler sind';
$string['bugsafe_help'] = 'Zeilen der Vorlage, die sicher nicht der Fehler sind, zum Beispiel 1-3, 7. Die Lernenden sehen sie gesperrt und können sie nicht ändern, haben also weniger Zeilen zu verdächtigen; die Zeile mit dem Fehler bleibt frei. Leer lassen, um nichts zu sperren.';
$string['bugsafebug'] = 'Zeile {$a} ist die Zeile mit dem Fehler: Sie kann nicht gesperrt werden.';
$string['bulkcheck'] = 'CodeLab-Lösungen prüfen';
$string['bulkcheck_again'] = 'Erneut prüfen';
$string['bulkcheck_bank'] = 'Fragensammlung';
$string['bulkcheck_done'] = '{$a->total} Fragen geprüft: {$a->ok} bestehen alle ihre Tests, {$a->problems} brauchen Aufmerksamkeit.';
$string['bulkcheck_finished'] = 'Fertig.';
$string['bulkcheck_intro'] = 'Die Lösung jeder der {$a} CodeLab-Fragen in den Fragensammlungen dieses Kurses wird auf dem Jobe-Server mit den Tests ihrer Frage ausgeführt, eine nach der anderen. Fragen, deren Lösung scheitert, nicht kompiliert oder fehlt, werden zuerst aufgeführt. Ergebnisse von bereits geprüften Lösungen kommen aus dem Cache.';
$string['bulkcheck_none'] = 'In den Fragensammlungen dieses Kurses gibt es keine CodeLab-Fragen.';
$string['bulkcheck_progress'] = 'Prüfe {$a->done} von {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Ergebnis';
$string['bulkcheck_start'] = 'Prüfung starten';
$string['cachedef_orderchecks'] = 'Zeiten der letzten Prüfungen der Reihenfolge und der Ausgaben, für die Grenze pro Minute';
$string['cachedef_results'] = 'Ergebnisse der Tests eingereichter Programme';
$string['check_compile'] = 'Kompiliert nicht';
$string['check_failed'] = 'Besteht {$a->passed} von {$a->total} Tests';
$string['check_jobe'] = 'Jobe konnte es nicht ausführen';
$string['check_nosolution'] = 'Keine Lösung';
$string['check_notests'] = 'Keine Tests (von der Lehrkraft bewertet)';
$string['check_ok'] = 'Besteht alle Tests ({$a->total})';
$string['checker'] = 'Prüfskript';
$string['checker_empty'] = 'Schreiben Sie das Prüfskript.';
$string['checker_error'] = 'Das Prüfskript funktioniert nicht: {$a}';
$string['checker_help'] = 'Eine Funktion <code>check(stdin, actual, expected)</code>, die die Eingabe eines Tests, die Ausgabe des Programms und die erwartete Ausgabe erhält. Sie gibt True oder False zurück, eine Zahl von 0 bis 1 (den Anteil der Punkte des Tests) oder eine Zahl und eine Nachricht für die Lernenden. Das Skript läuft auf dem Server nach dem Programm der Lernenden, höchstens 5 Sekunden für alle Tests zusammen. Lernende sehen es nie, nur seine Nachrichten zu den Tests, die nicht verborgen sind. Wenn das Skript fehlschlägt, bewertet die Lehrkraft die Antwort.';
$string['checker_language'] = 'SQL- und HTML-Fragen können kein Prüfskript verwenden.';
$string['checker_limit'] = 'Zu viele Prüfungen der Ausgabe in einer Minute. Warten Sie etwas und versuchen Sie es erneut.';
$string['checker_noresult'] = 'Das Skript endete ohne Ergebnis.';
$string['checker_unavailable'] = 'Die Ausgaben konnten gerade nicht geprüft werden. Versuchen Sie es gleich noch einmal; Ihre Bewertung ändert sich dadurch nicht.';
$string['checkerlang'] = 'Sprache des Prüfskripts';
$string['checkfailed'] = 'Das Programm konnte auf dem Server (Jobe) nicht geprüft werden, daher zählt dieser Versuch nicht. Drücken Sie gleich noch einmal Prüfen.';
$string['checkorder'] = 'Reihenfolge prüfen';
$string['classanalysis'] = 'Analyse';
$string['classanswers'] = 'Antworten';
$string['classempty'] = 'Noch keine Antworten.';
$string['classemptyoutput'] = '(keine Ausgabe)';
$string['classexportcsv'] = 'CSV exportieren';
$string['classgrades'] = 'Bewertungen (Prozent)';
$string['classhidenames'] = 'Namen ausblenden';
$string['classmessages'] = 'Häufigste Compilermeldungen';
$string['classnotgraded'] = 'nicht bewertet';
$string['classother'] = '{$a} Antworten auf andere Versionen der Frage werden nicht analysiert.';
$string['classpending'] = '{$a} weitere Antworten werden geprüft; die Analyse wächst gleich.';
$string['classshownames'] = 'Namen anzeigen';
$string['classsimilar'] = 'Ähnliche Abgaben';
$string['classsimilarnote'] = 'Lokal nach Codestruktur verglichen (ohne Variablennamen, Leerzeichen, Kommentare und Startcode); prüfen Sie die Antworten vor einer Entscheidung.';
$string['classsimilarpart'] = 'Zeilen {$a->a} der ersten und {$a->b} der zweiten ({$a->percent} %)';
$string['classstudent'] = 'Lernende/r {$a}';
$string['classsummary'] = 'Antworten: {$a->answers} · kompilieren nicht: {$a->compile} · Fehler in einem Test: {$a->runtime} · über der Zeit- oder Speichergrenze: {$a->timelimit}';
$string['classtest'] = 'Test {$a->n}: {$a->passed} von {$a->total} bestehen';
$string['classtesthidden'] = 'Test {$a->n} (verborgen): {$a->passed} von {$a->total} bestehen';
$string['classunchecked'] = '{$a} Antworten konnten vom Server nicht geprüft werden.';
$string['classwork'] = 'Arbeit der Klasse';
$string['classwrong'] = 'Häufige falsche Ausgaben:';
$string['codeheader'] = 'Code';
$string['collapseall'] = 'Alles einklappen';
$string['compare'] = 'Vergleich der Ausgabe';
$string['compare_help'] = 'Wie die Ausgabe des Programms mit der erwarteten Ausgabe jedes Tests verglichen wird.

* **Genau**: jedes Zeichen zählt.
* **Leerzeichen am Ende zählen nicht**: Leerzeichen am Zeilenende und leere Zeilen am Ende werden weggelassen.
* **Zeilen in beliebiger Reihenfolge**: wie das vorige, aber die Zeilen dürfen in beliebiger Reihenfolge kommen, für SQL-Abfragen ohne ORDER BY.
* **Zahlen mit Toleranz**: die Ausgaben werden Wort für Wort verglichen, und zwei Zahlen sind gleich, wenn sie sich um nicht mehr als die Toleranz unterscheiden (absolut oder relativ zur größeren Zahl). Leerzeichen und Zeilenumbrüche zwischen den Wörtern zählen nicht.
* **Regulärer Ausdruck**: die erwartete Ausgabe jedes Tests ist ein regulärer Ausdruck (PCRE), der auf die ganze Ausgabe passen muss, zum Beispiel <code>Sum: [0-9]+</code>. Leere erwartete Ausgaben werden aus der Lösung als Muster gefüllt, die nur auf diese Ausgabe passen.
* **Prüfskript**: Ihr eigenes Skript bestimmt, wie richtig die Ausgabe ist, für Aufgaben mit mehreren richtigen Ausgaben und für Teilpunkte.';
$string['comparison_checker'] = 'Prüfskript';
$string['comparison_exact'] = 'Genau';
$string['comparison_numbers'] = 'Zahlen mit Toleranz';
$string['comparison_regex'] = 'Regulärer Ausdruck';
$string['comparison_spaces'] = 'Leerzeichen am Ende zählen nicht';
$string['comparison_unordered'] = 'Zeilen in beliebiger Reihenfolge (SQL-Zeilen)';
$string['compileerror'] = 'Das Programm kompiliert nicht:';
$string['cputime'] = 'CPU-Zeitgrenze (Sekunden)';
$string['cputime_help'] = 'Größte CPU-Zeit eines Testlaufs, wenn die Antwort bewertet wird. Leer: die Einstellung des CodeLab-Editor-Plugins (5 Sekunden, wenn nicht geändert). Höchstens {$a} Sekunden (vom Administrator festgelegt). Ausführen und Tests ausführen im Versuch behalten die Einstellung der Website.';
$string['distractors'] = 'Ablenkungszeilen';
$string['distractors_help'] = 'Zeilen, die unter die Zeilen der Lösung gemischt werden, aber nicht dazugehören, eine pro Zeile (zum Beispiel eine falsche Bedingung oder eine unnötige Zeile). Lernende, die sie verwenden, bestehen die Tests nicht.';
$string['expandall'] = 'Alles ausklappen';
$string['failed'] = 'Nicht bestanden';
$string['findbug'] = 'Fehler finden';
$string['findbug_help'] = 'Die Vorlage ist das Programm mit einem Fehler, die Lösung ist das richtige Programm. Die Studierenden wählen die Zeile mit dem Fehler und korrigieren das Programm. Die Hälfte der Punkte gibt es für die richtige Zeile, die Hälfte für eine Korrektur, die die Tests besteht. Die Tests müssen die beiden Programme unterscheiden.';
$string['findbug_instruction'] = 'Dieses Programm enthält einen Fehler. Wählen Sie die Zeile mit dem Fehler und korrigieren Sie dann das Programm im Editor unten.';
$string['findbug_label'] = 'Die Studierenden finden die Zeile mit dem Fehler und korrigieren sie';
$string['findbug_legend'] = 'Zeile mit dem Fehler';
$string['findbug_line'] = 'Zeile {$a}';
$string['findbug_lineright'] = 'Sie haben die Zeile mit dem Fehler gefunden.';
$string['findbug_linewrong'] = 'Der Fehler steht in Zeile {$a}.';
$string['findbug_noline'] = 'Wählen Sie die Zeile mit dem Fehler.';
$string['findbugbadline'] = 'Geben Sie eine Zeile der Vorlage von 1 bis {$a} ein.';
$string['findbugbadlinesuggest'] = 'Geben Sie die Zeile mit dem Fehler ein. Vorlage und Lösung unterscheiden sich in Zeile: {$a}.';
$string['findbugnosolution'] = 'Eine Fehlersuche-Frage braucht das richtige Programm als Lösung.';
$string['findbugnotemplate'] = 'Eine Fehlersuche-Frage braucht die Vorlage: das Programm mit dem Fehler.';
$string['findbugnotests'] = 'Eine Fehlersuche-Frage braucht mindestens einen Test.';
$string['gaps'] = 'Lücken zum Ausfüllen';
$string['gaps_help'] = 'Anzahl der Ausdrücke, die in den Zeilen einer Parsons-Aufgabe als Lücken verborgen sind (0 nur zum Ordnen). Lernende füllen sie beim Ordnen aus.';
$string['gaps_none'] = '0 (nur Ordnen)';
$string['generator'] = 'Eingabegenerator (Python)';
$string['generator_help'] = 'Einige Zeilen Python, die eine zufällige Eingabe der Aufgabe ausgeben. Mit Zufallseingaben prüfen führt ihn 20-mal mit anderem Startwert aus, lässt die Musterlösung auf jeder Eingabe laufen und zeigt die Eingaben, bei denen sie scheitert. Der Generator wird nicht gespeichert.';
$string['hiddensummary'] = 'Bestandene verborgene Tests: {$a->passed} von {$a->total}';
$string['history'] = 'Schreibverlauf';
$string['history_help'] = 'Während Lernende antworten, werden Momentaufnahmen des Codes mit dem Versuch gespeichert: alle 25 Sekunden bei Änderungen, sofort beim Einfügen von mehr als 50 Zeichen auf einmal und bei jedem Ausführen und Prüfen. In der Überprüfung sehen Lehrende mit Zugriff auf die Testberichte eine Zeitleiste mit markierten großen Einfügungen. Lernende werden darauf hingewiesen.';
$string['history_label'] = 'Aufzeichnen, wie die Antwort geschrieben wird (Zeitleiste in der Überprüfung)';
$string['historychecks'] = 'Prüfungen';
$string['historycode'] = 'Code der gewählten Momentaufnahme';
$string['historycompare'] = 'Vergleichen mit';
$string['historycompare_final'] = 'Endgültige Antwort';
$string['historycompare_previous'] = 'Vorheriger Stand';
$string['historycompare_start'] = 'Anfang (die Vorlage)';
$string['historyfixes'] = 'Verwendete Schnellkorrekturen';
$string['historyinsert'] = '{$a} Zeichen auf einmal eingefügt';
$string['historyminutes'] = 'Minuten von der ersten bis zur letzten Momentaufnahme';
$string['historynotice'] = 'Wie Sie diese Antwort schreiben (Momentaufnahmen des Codes), wird mit dem Versuch für Ihre Lehrkraft gespeichert.';
$string['historypasted'] = 'Anteil der Antwort, der auf einmal eingefügt wurde';
$string['historypastes'] = 'Große Einfügungen';
$string['historypos'] = 'Momentaufnahme {$a->number} von {$a->total}, {$a->time} nach der ersten';
$string['historyruns'] = 'Ausführungen';
$string['historysetting'] = 'Schreibverlauf';
$string['historysetting_desc'] = 'Aufzeichnen, wie Antworten in Fragen mit dieser Option geschrieben werden. Aus: auf dieser Website wird nichts aufgezeichnet.';
$string['historyslider'] = 'Momentaufnahme';
$string['historytitle'] = 'Wie die Antwort geschrieben wurde ({$a} Momentaufnahmen)';
$string['historywarning'] = 'Mehr als die Hälfte dieser Antwort wurde auf einmal eingefügt.';
$string['httpneedsrunner'] = 'Ein Test eines HTTP-Servers (request) ist nur möglich, wenn Programme dieser Sprache auf dem CodeLab runner bewertet werden.';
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
$string['lang_web'] = 'HTML / CSS / JS (Assertions)';
$string['language'] = 'Programmiersprache';
$string['lockframe'] = 'Code davor und danach zeigen';
$string['lockframe_help'] = 'Aus (Standard): Der Code vor und nach der Antwort ist verborgen und wird beim Start des Programms hinzugefügt. An: Die Lernenden sehen ihn als gesperrte Zeilen um die Stelle, an der sie schreiben. Sie können ihn lesen, aber nicht ändern; als Antwort werden nur ihre eigenen Zeilen gespeichert. Nicht für SQL, Parsons-Aufgaben, Fehler finden und Fragen mit Dateien.';
$string['lockframe_label'] = 'Lernende sehen den Code davor und danach, gesperrt';
$string['lockframe_locked'] = 'Dieser Teil des Programms ist gesperrt.';
$string['maxcputime'] = 'Größte CPU-Zeit einer Frage';
$string['maxcputime_desc'] = 'Fragen können bei Jobe nicht mehr CPU-Zeit als diese anfordern, in Sekunden pro Lauf.';
$string['maxmemory'] = 'Größter Speicher einer Frage';
$string['maxmemory_desc'] = 'Fragen können bei Jobe nicht mehr Speicher als diesen anfordern, in MB pro Lauf.';
$string['memorylimit'] = 'Speichergrenze (MB)';
$string['memorylimit_help'] = 'Größter Speicher eines Testlaufs, wenn die Antwort bewertet wird. Leer: der Standardwert des Jobe-Servers. Höchstens {$a} MB (vom Administrator festgelegt). Eine Sprache, die zum Starten mehr braucht (JavaScript braucht 1000 MB), bekommt, was sie braucht. Auf einem CodeLab runner gilt diese Grenze nicht für Java, C# und JavaScript: sie bekommen dort immer einen Heap von 256 MB.';
$string['noanswer'] = 'Schreiben Sie zuerst ein Programm.';
$string['noassist'] = 'Codevervollständigung und Hinweise ausschalten (für Prüfungen)';
$string['noexpected'] = 'Geben Sie die erwartete Ausgabe an oder eine Lösung, aus der sie berechnet wird.';
$string['nopaste'] = 'Einfügen';
$string['nopaste_help'] = 'Lernende können keinen Text in den Editor einfügen oder hineinziehen, sie müssen ihr Programm tippen. Tippen, Rückgängig und das Verschieben von Zeilen im Editor funktionieren weiterhin. Das hält in einem Test vom Kopieren aus anderen Seiten ab, ist aber keine Sicherung: Wer im Browser Skripte ausschaltet, kann trotzdem einfügen. Kombinieren Sie es daher mit dem Ähnlichkeitsbericht der Klassenanalyse.';
$string['nopaste_label'] = 'Einfügen und Hineinziehen von Text in den Editor sperren';
$string['nopastenotice'] = 'Einfügen ist für diese Frage ausgeschaltet. Tippen Sie Ihr Programm.';
$string['notes_line'] = 'Zeile';
$string['notes_remove'] = 'Entfernen';
$string['notes_save'] = 'Notiz speichern';
$string['notes_text'] = 'Notiz (leer entfernt sie)';
$string['notes_title'] = 'Notizen der Lehrkraft unter den Zeilen der Antwort';
$string['noteslimit'] = 'Diese Antwort hat zu viele Notizen.';
$string['ordercheck'] = 'Reihenfolge prüfen';
$string['ordercheck_help'] = 'Lernende können Reihenfolge prüfen drücken, um zu sehen, wie viele Zeilen an ihrem Platz sind, nie welche. Eine Zeile ist an ihrem Platz, wenn sie zur längsten gemeinsamen Folge ihrer Zeilen und der Zeilen der Lösung gehört (in Python auch mit gleicher Einrückung); Leerzeichen zählen nicht, und Ablenkzeilen sind nie an ihrem Platz. Mit Teilbewertung: Eine Antwort, die die Tests nicht besteht, erhält bis zur Hälfte der Punkte für die Zeilen an ihrem Platz. Die volle Punktzahl entscheiden weiterhin die Tests.';
$string['ordercheck_off'] = 'Nein';
$string['ordercheck_on'] = 'Ja';
$string['ordercheck_partial'] = 'Ja, mit Teilpunkten für die Reihenfolge';
$string['ordercheckfailed'] = 'Die Reihenfolge konnte nicht geprüft werden.';
$string['orderchecklimit'] = 'Zu viele Reihenfolge-Prüfungen pro Minute. Warten Sie einen Moment und versuchen Sie es erneut.';
$string['orderresult'] = 'Zeilen an ihrem Platz: {$a->placed} von {$a->total}';
$string['outfilemissing'] = 'Das Programm hat die Datei {$a} nicht geschrieben.';
$string['outfilename'] = 'Datei {$a}';
$string['outfileneedsrunner'] = 'Eine Ausgabedatei kann nur geprüft werden, wenn Programme dieser Sprache auf dem CodeLab runner bewertet werden (nicht für SQL und HTML).';
$string['params'] = 'Parameter';
$string['params_badline'] = 'Zeile {$a} ist nicht richtig. Beispiele: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Lassen Sie die erwartete Ausgabe leer, damit sie für jede Variante berechnet wird.';
$string['params_count'] = 'Anzahl der Varianten';
$string['params_help'] = 'Alle Teilnehmenden bekommen andere Werte. Schreiben Sie einen Parameter pro Zeile und setzen Sie {{k}} in den Fragetext, den Code und die Tests. Ein Bereich, eine Liste von Werten oder Werte, die zusammengehören: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Lassen Sie die erwarteten Ausgaben leer: Die Lösung berechnet sie für jede Variante.';
$string['params_newvalues'] = 'Neue Werte';
$string['params_nooutput'] = 'eine erwartete Ausgabe konnte nicht berechnet werden, deshalb wurde die Frage nicht gespeichert. {$a}';
$string['params_regrade'] = 'Die neue Version der Frage hat keine Variante mit den Werten dieses Versuchs.';
$string['params_toomany'] = '{$a->variants} Varianten mit {$a->tests} Tests sind {$a->runs} Ausführungen der Lösung, erlaubt sind {$a->max}. Wählen Sie weniger Varianten oder Tests.';
$string['params_undeclared'] = 'Diese Marken sind keine Parameter und bleiben, wie sie sind:';
$string['params_unused'] = 'In der Frage nicht verwendet: {$a}';
$string['params_variant'] = 'Variante {$a->number} ({$a->values})';
$string['parsons'] = 'Parsons-Aufgabe';
$string['parsons_help'] = 'Die Lernenden schreiben das Programm nicht: sie bekommen die Zeilen der Lösung gemischt mit den Ablenkungszeilen und bringen sie in die richtige Reihenfolge (in Python auch mit der richtigen Einrückung). Das Programm, das sie bilden, wird wie gewohnt von den Tests bewertet.';
$string['parsons_label'] = 'Antworten, indem die Zeilen der Lösung geordnet werden';
$string['parsonsadd'] = 'Zum Programm hinzufügen: {$a}';
$string['parsonsanswer'] = 'Ihr Programm';
$string['parsonsdown'] = 'Nach unten';
$string['parsonsgap'] = 'Lücke in Zeile {$a}';
$string['parsonshint'] = 'Ziehen Sie die Zeilen in der richtigen Reihenfolge in Ihr Programm oder klicken Sie auf eine Zeile, um sie am Ende hinzuzufügen. Manche Zeilen werden vielleicht nicht gebraucht.';
$string['parsonsindent'] = 'Einrücken';
$string['parsonsnosolution'] = 'Eine Parsons-Aufgabe braucht die Lösung: ihre Zeilen ordnen die Lernenden.';
$string['parsonsoutdent'] = 'Ausrücken';
$string['parsonspool'] = 'Zeilen';
$string['parsonsprogram'] = 'Das Programm aus Ihren Zeilen (Ausführen, Schritt und die Tests verwenden es):';
$string['parsonsremove'] = 'Zurück zu den Zeilen';
$string['parsonsup'] = 'Nach oben';
$string['partial'] = 'Teilweise richtig: {$a} %';
$string['passed'] = 'Bestanden';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Die Lernenden schreiben ein Programm in einem Code-Editor. Mit Tests wird das Programm auf dem Jobe-Server mit der Eingabe jedes Tests ausgeführt und nach dem Anteil der Tests mit richtiger Ausgabe bewertet. Ohne Tests bewertet die Lehrkraft.';
$string['pluginnameadding'] = 'CodeLab-Frage hinzufügen';
$string['pluginnameediting'] = 'CodeLab-Frage bearbeiten';
$string['pluginnamesummary'] = 'Die Lernenden schreiben ein Programm in C, C++, Python, Java oder C#.';
$string['predict'] = 'Ausgabe vorhersagen';
$string['predict_empty'] = 'Schreibe zu jeder Eingabe eine Ausgabe.';
$string['predict_help'] = 'Der Startcode ist das Programm. Die Lernenden lesen es und schreiben, was es für die Eingabe jedes Tests ausgibt; vor dem Abschluss können sie es nicht ausführen. Jeder Test zählt nach seinem Gewicht, und alle Tests werden gezeigt, auch die versteckten. Lassen Sie die erwarteten Ausgaben leer, um sie aus dem Programm zu übernehmen. In der Überprüfung können die Lernenden das Programm dort, wo die richtige Antwort gezeigt wird, ausführen und Schritt für Schritt durchgehen.';
$string['predict_instruction'] = 'Lies das Programm und schreibe, was es ausgibt.';
$string['predict_label'] = 'Die Lernenden lesen das Programm und schreiben seine Ausgabe';
$string['predict_language'] = 'Ausgabe vorhersagen ist nicht für SQL- und HTML/CSS/JS-Fragen.';
$string['predict_nooutput'] = 'Die Ausgabe konnte nicht aus dem Programm übernommen werden. Prüfen Sie das Programm und die Eingaben oder schreiben Sie die erwarteten Ausgaben selbst.';
$string['predict_noprogram'] = 'Schreiben Sie das Programm in das Feld für den Startcode.';
$string['predict_output'] = 'Was das Programm ausgibt';
$string['predict_step'] = 'Führe das Programm aus oder gehe es Schritt für Schritt durch, um zu sehen, wie die Ausgabe entsteht.';
$string['predict_summary'] = 'Richtige Ausgaben: {$a->passed} von {$a->total}';
$string['predict_yours'] = 'Deine Ausgabe';
$string['prefix'] = 'Code davor';
$string['prefix_help'] = 'Code, der beim Ausführen vor dem Programm des Lernenden eingefügt wird, zum Beispiel #include-Zeilen oder der Anfang einer Klasse. Die Lernenden sehen ihn im Editor nicht.';
$string['privacy:metadata:history'] = 'Wie eine Antwort geschrieben wurde (Momentaufnahmen des Codes mit Zeiten), wird von der Question Engine mit dem Fragenversuch gespeichert, exportiert und gelöscht.';
$string['privacy:metadata:jobe'] = 'Antworten werden an den vom Administrator eingestellten Jobe-Server gesendet, um mit den Tests der Frage ausgeführt zu werden. Die Antworten selbst speichert die Fragen-Engine.';
$string['privacy:metadata:jobe:code'] = 'Das Programm, das der Lernende geschrieben hat';
$string['privacy:metadata:jobe:stdin'] = 'Die Eingabe eines Tests';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Wenn Python in einem Versuch im Browser läuft (Ausführen und Schritt), lädt der Browser des Lernenden Pyodide (den Python-Interpreter) von der vom Administrator eingestellten Adresse, standardmäßig vom jsDelivr-CDN. Es wird keine Antwort und keine Eingabe gesendet.';
$string['privacy:metadata:pyodide:ipaddress'] = 'Die IP-Adresse des Browsers des Lernenden, wie bei jedem Download';
$string['privacy:metadata:runner'] = 'Wenn der Administrator einen CodeLab runner einstellt (einen eigenen oder einen gehosteten), werden Antworten dorthin gesendet, um mit den Tests der Frage ausgeführt zu werden (SQL immer, andere Sprachen, wenn der Runner der Server zum Ausführen und Bewerten ist), und Ausführen im Versuch lässt das Programm dort laufen, während der Lernende seine Eingabe tippt. Der Runner behält ein Programm nur, solange es läuft. Die Antworten selbst speichert die Fragen-Engine.';
$string['privacy:metadata:runner:code'] = 'Das Programm, das der Lernende geschrieben hat';
$string['privacy:metadata:runner:stdin'] = 'Die Eingabe eines Tests oder die Eingabe, die der Lernende tippt';
$string['privacy:metadata:runner:userid'] = 'Die ID des Lernenden in einem signierten Token für Ausführen im Versuch, um die Zahl der Programme zu begrenzen, die jeder Benutzer gleichzeitig ausführt';
$string['randomallok'] = 'Die Musterlösung lief bei allen {$a} Eingaben fehlerfrei.';
$string['randomfailed'] = 'Die Musterlösung scheiterte bei {$a} Eingaben (rot markiert).';
$string['randomgeneratorfailed'] = 'Der Generator scheiterte: {$a}';
$string['randomnogenerator'] = 'Schreiben Sie zuerst einen Eingabegenerator in Python (erweitertes Feld oben).';
$string['rowsextra'] = 'Zeilen, die nicht da sein sollten ({$a})';
$string['rowsmissing'] = 'Fehlende Zeilen ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Tests ausführen';
$string['sandboxfailed'] = 'Das Programm konnte auf dem Server (Jobe) nicht geprüft werden. Ihre Lehrkraft wird es bewerten.';
$string['savefailing'] = 'Speichern, auch wenn die Lösung die Tests nicht besteht';
$string['showtests'] = 'Tests im Versuch';
$string['showtests_desc'] = 'Lernende können die nicht verborgenen Tests vor dem Abgeben ausführen';
$string['solution'] = 'Lösung';
$string['solution_help'] = 'Das Programm der Lehrkraft. Leere erwartete Ausgaben der Tests werden beim Speichern der Frage durch Ausführen der Lösung gefüllt; die Lernenden sehen sie in der Überprüfung als richtige Antwort.';
$string['solutioncheck'] = 'Prüfung der Lösung';
$string['solutioncheck_help'] = 'Beim Speichern der Frage wird die Lösung auf Jobe mit der Eingabe jedes Tests ausgeführt, der eine erwartete Ausgabe hat, und die Frage wird nur gespeichert, wenn sie alle besteht. Kreuzen Sie dieses Feld an, um trotzdem zu speichern, zum Beispiel während Sie die Tests noch schreiben. Wenn Jobe nicht erreichbar ist, wird die Frage ohne die Prüfung gespeichert.';
$string['solutionfails'] = 'Die Lösung besteht diesen Test nicht. Ihre Ausgabe: {$a}';
$string['solutionis'] = 'Eine Lösung:';
$string['solutionnocompile'] = 'Die Lösung kompiliert nicht: {$a}';
$string['suffix'] = 'Code danach';
$string['suffix_help'] = 'Code, der beim Ausführen nach dem Programm des Lernenden eingefügt wird, zum Beispiel eine main-Funktion, die die Funktion des Lernenden aufruft, oder das Ende einer Klasse. Die Lernenden sehen ihn im Editor nicht.';
$string['suggestadd'] = 'Ausgewählte als Tests hinzufügen';
$string['suggestadded'] = '{$a} Tests hinzugefügt (versteckt, Gewicht 1). Speichern Sie die Frage, um sie zu behalten.';
$string['suggestai'] = 'Grenzfälle vorschlagen (KI)';
$string['suggestfailed'] = 'Die KI konnte nicht gefragt werden: {$a}';
$string['suggesting'] = 'Die Musterlösung läuft auf den Eingaben…';
$string['suggestinput'] = 'Eingabe';
$string['suggestnoai'] = 'Die KI der Website ist hier nicht verfügbar.';
$string['suggestnone'] = 'Die KI lieferte keine verwendbaren Eingaben.';
$string['suggestnoroom'] = 'Nicht genug leere Tests: fügen Sie unten {$a} weitere hinzu und wiederholen Sie es.';
$string['suggestnosolution'] = 'Schreiben Sie zuerst die Musterlösung.';
$string['suggestoutput'] = 'Ausgabe der Musterlösung';
$string['suggestpolicy'] = 'Akzeptieren Sie die KI-Richtlinie der Website, um sie zu nutzen.';
$string['suggestrandom'] = 'Mit Zufallseingaben prüfen';
$string['suggestrunfailed'] = 'Die Musterlösung scheiterte bei dieser Eingabe:';
$string['template'] = 'Startcode';
$string['template_help'] = 'Code, mit dem die Lernenden im Editor beginnen; kann leer sein. Für einen Lückentext schreiben Sie ein ganzes Programm und setzen {{BLANK}} allein in eine Zeile, wo die Lernenden schreiben sollen; der Rest ist für sie gesperrt.';
$string['test'] = 'Test';
$string['testarguments'] = 'Argumente';
$string['testcalln'] = 'Test {no}: Funktionsaufruf';
$string['testcalln_help'] = 'Eine Funktion der Antwort, ihre Argumente und das erwartete Ergebnis, geschrieben in der Sprache der Frage. Daraus entsteht der Testcode mit einer Prüfung (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), den Sie ändern können. Diese drei Felder werden nicht gespeichert. In Java, C# (<code>AssertEq</code>…), JavaScript und TypeScript kann der Testcode <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code> verwenden; <code>assertEq</code> vergleicht Arrays und Objekte nach ihrem Wert.';
$string['testcode'] = 'Testcode';
$string['testcode_help'] = 'Code, der in diesem Test läuft, zum Beispiel ein Aufruf der Funktion, die der Lernende schreibt: <code>printf("%d\\n", sum(2, 3));</code> oder <code>print(sum(2, 3))</code>. Er kann leer sein.

* Wenn der Code danach die Marke <code>{{TEST}}</code> enthält, zum Beispiel in einer main, die Sie schreiben, tritt der Testcode an ihre Stelle.
* Sonst bekommt ein C- oder C++-Programm ohne main eine: <code>int main(void) { test code return 0; }</code>.
* In anderen Sprachen wird der Testcode am Ende des Programms angefügt.
* In JavaScript und TypeScript prüft Testcode, der <code>request(</code> aufruft, den HTTP-Server, den das Programm startet, zum Beispiel <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (benötigt den CodeLab runner).

Der Test kann auch eine Eingabe haben. Die Lernenden sehen den Testcode der nicht verborgenen Tests.';
$string['testcoden'] = 'Test {no}: Testcode';
$string['testexpected'] = 'Erwartete Ausgabe';
$string['testfailed'] = 'Test {$a}: nicht bestanden';
$string['testfunction'] = 'Funktion';
$string['testgot'] = 'Ausgabe';
$string['testhidden'] = 'Vor den Lernenden verborgen';
$string['testinputn'] = 'Test {no}: Eingabe';
$string['testoutexpected'] = 'Erwarteter Inhalt der Ausgabedatei';
$string['testoutfile'] = 'Ausgabedatei';
$string['testoutfile_help'] = 'Name einer Datei, die das Programm schreiben muss, zum Beispiel <code>results.csv</code>. Der Test ist bestanden, wenn Ausgabe und Inhalt der Datei wie erwartet sind; beide werden auf dieselbe Weise verglichen. Lassen Sie den Inhalt leer, um ihn aus der Lösung zu übernehmen. Benötigt den CodeLab runner.';
$string['testpartial'] = 'Test {$a->number}: {$a->percent} % richtig';
$string['testpassed'] = 'Test {$a}: bestanden';
$string['testresult'] = 'Erwartetes Ergebnis';
$string['tests'] = 'Tests';
$string['tests_desc'] = 'Jeder Test gibt dem Programm eine Eingabe und vergleicht seine Ausgabe mit der erwarteten Ausgabe. Lassen Sie die erwartete Ausgabe leer, um sie aus der Lösung zu übernehmen. Ohne Tests bewertet die Lehrkraft die Antworten.';
$string['testsetupn'] = 'Daten für diesen Test (SQL)';
$string['testsetupn_help'] = 'SQL, das nach dem versteckten Code vor der Antwort und vor der Antwort selbst läuft, zum Beispiel INSERT, UPDATE oder DELETE von Beispielzeilen. Mit anderen Daten in jedem Test wird dieselbe Abfrage auf mehreren Datensätzen geprüft, sodass eine Antwort, die nur die erwarteten Zeilen abschreibt, nicht besteht. Kreuzen Sie SQL: nur die Ausgabe des Testcodes vergleichen an, wenn die Antwort die Datenbank ändert (INSERT, UPDATE, DELETE, CREATE TABLE): dann zeigt der Testcode (zum Beispiel SELECT * FROM book ORDER BY id) den Zustand der Datenbank und nur seine Ausgabe wird verglichen.';
$string['testsof'] = '{$a->passed} von {$a->total} Tests bestanden';
$string['teststatecheck'] = 'SQL: nur die Ausgabe des Testcodes vergleichen';
$string['teststdin'] = 'Eingabe';
$string['testsummary'] = 'Bestandene Tests: {$a->passed} von {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Gewicht';
$string['timelimit'] = 'Zeitlimit pro Test (s)';
$string['timelimit_help'] = 'Sekunden, die ein Test dauern darf: Ein Test, der länger läuft, schlägt als zu langsam fehl, auch wenn seine Ausgabe richtig ist. Leer: keine Grenze. Von 0.1 bis 30. Nur der CodeLab runner meldet, wie lange ein Test lief; auf Jobe hat dieses Feld keine Wirkung, dort gilt nur das CPU-Zeitlimit. Die Zeit wird auf dem Server gemessen und enthält den Start der Sprache (etwa 0.3 Sekunden für Java und C#). Lassen Sie daher Spielraum über der Zeit einer guten Lösung.';
$string['tolerance'] = 'Toleranz';
$string['tolerance_help'] = 'Für den Vergleich mit Zahlen: der größte Unterschied zweier Zahlen, der noch als gleich gilt, absolut oder relativ zur größeren Zahl. Mit 0.001 passt 3.1416 zu 3.1414 und 1000.4 zu 1000.';
$string['tooslow'] = 'Zu langsam: {$a->time} s, die Grenze ist {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: Die Antwort ist die Seite (index.html); CSS- und JS-Dateien der Frage werden über link- und script-Elemente eingebunden oder am Ende angefügt. Jeder Testcode ist eine JavaScript-Assertion, die in jsdom auf der Seite läuft, z. B. expect($(\'h1\').textContent).toBe(\'Hallo\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Hilfsfunktionen: $, $$, text, style, click, type, submit, wait, expect. jsdom hat kein Layout: Größen und Positionen lassen sich nicht testen. Ausführen zeigt die Seite.';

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
 * Strings for component 'qtype_codelab', language 'nl'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = '{no} extra tests toevoegen';
$string['aihints'] = 'AI-uitleg';
$string['aihints_help'] = 'Wanneer AI-uitleg bij fouten van CodeLab voor TinyMCE door de beheerder is ingeschakeld, krijgen studenten een knop onder een compilermelding of fout in hun programma waarmee ze de AI van de site om uitleg kunnen vragen. De AI krijgt de instructie om nooit de oplossing te schrijven. Zonder deze optie wordt de knop nooit in een toets getoond.';
$string['aihints_label'] = 'Studenten mogen de AI vragen om een compilermelding of fout uit te leggen';
$string['answer'] = 'Programma';
$string['answerlabel'] = 'Jouw programma ({$a})';
$string['assist'] = 'Typhulp';
$string['badargs'] = 'Maximaal 16 argumenten, één per regel, elk maximaal 256 tekens; SQL heeft er geen.';
$string['badlimit'] = 'Geef een geheel getal van 1 tot {$a}, of laat leeg voor de standaardwaarde.';
$string['badregex'] = 'Dit is geen geldige reguliere expressie.';
$string['badtimelimit'] = 'Geef een aantal seconden van 0.1 tot 30, of laat leeg voor geen limiet.';
$string['badtolerance'] = 'Geef een getal van 0 of hoger, bijvoorbeeld 0.001.';
$string['blanks_changed'] = 'Het gegeven deel van het programma is niet meer zoals het was.';
$string['blanks_instruction'] = 'Schrijf je code op de lege plaatsen. De rest van het programma is gegeven en kan niet worden gewijzigd.';
$string['blanks_misplaced'] = 'Schrijf {{BLANK}} alleen op een regel. Het kan niet samen met het zoeken van de fout worden gebruikt.';
$string['blanks_solution'] = 'De oplossing moet de hele startcode zijn, met andere regels alleen op de plaatsen van {{BLANK}}.';
$string['blanks_unfilled'] = 'Schrijf code op elke lege plaats van het programma.';
$string['bugline'] = 'Regel met de fout';
$string['bugline_help'] = 'Nummer van de regel van de sjabloon (het programma met de fout) waarin de fout zit, geteld vanaf 1. Studenten kiezen deze regel uit de regels van de sjabloon.';
$string['bugsafe'] = 'Regels die niet de bug zijn';
$string['bugsafe_help'] = 'Regels van de sjabloon die zeker niet de bug zijn, bijvoorbeeld 1-3, 7. Leerlingen zien ze vergrendeld en kunnen ze niet wijzigen, dus hebben ze minder regels om te verdenken; de regel met de bug blijft vrij. Laat leeg om niets te vergrendelen.';
$string['bugsafebug'] = 'Regel {$a} is de regel met de bug: die kan niet worden vergrendeld.';
$string['bulkcheck'] = 'CodeLab-oplossingen controleren';
$string['bulkcheck_again'] = 'Opnieuw controleren';
$string['bulkcheck_bank'] = 'Vragenpool';
$string['bulkcheck_done'] = '{$a->total} vragen gecontroleerd: {$a->ok} slagen voor alle tests, {$a->problems} vragen aandacht.';
$string['bulkcheck_finished'] = 'Voltooid.';
$string['bulkcheck_intro'] = 'De oplossing van elk van de {$a} CodeLab-vragen in de vragenpools van deze cursus wordt één voor één op de Jobe-server uitgevoerd op de tests van de bijbehorende vraag. Vragen waarvan de oplossing faalt, niet compileert of ontbreekt staan bovenaan. Resultaten van eerder gecontroleerde oplossingen worden uit de cache gehaald.';
$string['bulkcheck_none'] = 'Er zijn geen CodeLab-vragen in de vragenpools van deze cursus.';
$string['bulkcheck_progress'] = 'Controleren {$a->done} van {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Resultaat';
$string['bulkcheck_start'] = 'Controle starten';
$string['cachedef_orderchecks'] = 'Tijden van de laatste controles van de volgorde en van de uitvoer, voor de limiet per minuut';
$string['cachedef_results'] = 'Resultaten van de tests van ingeleverde programma\'s';
$string['check_compile'] = 'Compileert niet';
$string['check_failed'] = 'Slaagt voor {$a->passed} van {$a->total} tests';
$string['check_jobe'] = 'Jobe kon het niet uitvoeren';
$string['check_nosolution'] = 'Geen oplossing';
$string['check_notests'] = 'Geen tests (beoordeeld door de docent)';
$string['check_ok'] = 'Slaagt voor alle tests ({$a->total})';
$string['checker'] = 'Controlescript';
$string['checker_empty'] = 'Schrijf het controlescript.';
$string['checker_error'] = 'Het controlescript werkt niet: {$a}';
$string['checker_help'] = 'Een functie <code>check(stdin, actual, expected)</code> die de invoer van een test, de uitvoer van het programma en de verwachte uitvoer krijgt. Ze geeft True of False terug, een getal van 0 tot 1 (het deel van de punten van de test), of een getal en een bericht voor de student. Het script draait op de server na het programma van de student, hoogstens 5 seconden voor alle tests samen. Studenten zien het nooit, alleen de berichten bij de tests die niet verborgen zijn. Als het script mislukt, beoordeelt de docent het antwoord.';
$string['checker_language'] = 'Vragen met SQL en HTML kunnen geen controlescript gebruiken.';
$string['checker_limit'] = 'Te veel controles van de uitvoer in een minuut. Wacht even en probeer het opnieuw.';
$string['checker_noresult'] = 'Het script eindigde zonder resultaat.';
$string['checker_unavailable'] = 'De uitvoer kon nu niet worden gecontroleerd. Probeer het zo opnieuw; dit verandert uw cijfer niet.';
$string['checkerlang'] = 'Taal van het controlescript';
$string['checkfailed'] = 'Het programma kon niet op de server (Jobe) worden gecontroleerd, dus deze poging telt niet mee. Klik zo meteen opnieuw op Controleren.';
$string['checkorder'] = 'Volgorde controleren';
$string['classanalysis'] = 'Analyse';
$string['classanswers'] = 'Antwoorden';
$string['classempty'] = 'Nog geen antwoorden.';
$string['classemptyoutput'] = '(geen uitvoer)';
$string['classexportcsv'] = 'CSV exporteren';
$string['classgrades'] = 'Cijfers (procent)';
$string['classhidenames'] = 'Namen verbergen';
$string['classmessages'] = 'Meest voorkomende compilermeldingen';
$string['classnotgraded'] = 'niet beoordeeld';
$string['classother'] = '{$a} antwoorden op andere versies van de vraag worden niet geanalyseerd.';
$string['classpending'] = 'Nog {$a} antwoorden worden gecontroleerd; de analyse wordt zo bijgewerkt.';
$string['classshownames'] = 'Namen tonen';
$string['classsimilar'] = 'Vergelijkbare inzendingen';
$string['classsimilarnote'] = 'Lokaal vergeleken op codestructuur (zonder variabelenamen, spaties, commentaar en startcode); bekijk de antwoorden zelf voordat je een oordeel velt.';
$string['classsimilarpart'] = 'Regels {$a->a} van de eerste en {$a->b} van de tweede ({$a->percent} %)';
$string['classstudent'] = 'Student {$a}';
$string['classsummary'] = 'Antwoorden: {$a->answers} · compileren niet: {$a->compile} · fout in een test: {$a->runtime} · boven tijd- of geheugenlimiet: {$a->timelimit}';
$string['classtest'] = 'Test {$a->n}: {$a->passed} van {$a->total} geslaagd';
$string['classtesthidden'] = 'Test {$a->n} (verborgen): {$a->passed} van {$a->total} geslaagd';
$string['classunchecked'] = '{$a} antwoorden konden niet door de server worden gecontroleerd.';
$string['classwork'] = 'Klaswerk';
$string['classwrong'] = 'Veelvoorkomende foute uitvoer:';
$string['codeheader'] = 'Code';
$string['collapseall'] = 'Alles samenvouwen';
$string['compare'] = 'Uitvoer vergelijken';
$string['compare_help'] = 'Hoe de uitvoer van het programma wordt vergeleken met de verwachte uitvoer van elke test.

* **Exact**: elk teken telt mee.
* **Spaties aan het einde tellen niet mee**: spaties aan het einde van regels en lege regels aan het einde worden weggelaten.
* **Regels in willekeurige volgorde**: zoals de vorige, maar de regels mogen in elke volgorde staan, voor SQL-query\'s zonder ORDER BY.
* **Getallen met tolerantie**: de uitvoer wordt woord voor woord vergeleken, en twee getallen zijn gelijk als ze niet meer verschillen dan de tolerantie (absoluut, of relatief ten opzichte van het grootste getal). Spaties en regelovergangen tussen de woorden tellen niet mee.
* **Reguliere expressie**: de verwachte uitvoer van elke test is een reguliere expressie (PCRE) die met de hele uitvoer moet overeenkomen, bijvoorbeeld <code>Sum: [0-9]+</code>. Lege verwachte uitvoer wordt ingevuld vanuit de oplossing als patronen die alleen met die uitvoer overeenkomen.
* **Controlescript**: uw eigen script bepaalt hoe goed de uitvoer is, voor opdrachten met meer dan één juiste uitvoer en voor een deel van de punten.';
$string['comparison_checker'] = 'Controlescript';
$string['comparison_exact'] = 'Exact';
$string['comparison_numbers'] = 'Getallen met tolerantie';
$string['comparison_regex'] = 'Reguliere expressie';
$string['comparison_spaces'] = 'Spaties aan het einde tellen niet mee';
$string['comparison_unordered'] = 'Regels in willekeurige volgorde (SQL-rijen)';
$string['compileerror'] = 'Het programma compileert niet:';
$string['cputime'] = 'CPU-tijdslimiet (seconden)';
$string['cputime_help'] = 'Maximale CPU-tijd van één uitvoering van een test bij het beoordelen van het antwoord. Leeg: de instelling van de CodeLab-editorplugin (5 seconden tenzij aangepast). Maximaal {$a} seconden (ingesteld door de beheerder). Uitvoeren en Tests uitvoeren tijdens de poging behouden de site-instelling.';
$string['distractors'] = 'Afleidingsregels';
$string['distractors_help'] = 'Regels die door de regels van de oplossing worden gemengd maar er niet bij horen, één per regel (bijvoorbeeld een verkeerde voorwaarde of een overbodige regel). Studenten die ze gebruiken slagen niet voor de tests.';
$string['expandall'] = 'Alles uitvouwen';
$string['failed'] = 'Gefaald';
$string['findbug'] = 'Zoek de fout';
$string['findbug_help'] = 'De sjabloon is het programma met één fout en de oplossing is het juiste programma. Studenten kiezen de regel met de fout en verbeteren het programma. De helft van het cijfer is voor de juiste regel, de helft voor een verbetering die de tests doorstaat. De tests moeten de twee programma’s onderscheiden.';
$string['findbug_instruction'] = 'Dit programma bevat een fout. Kies de regel met de fout en verbeter het programma daarna in de editor hieronder.';
$string['findbug_label'] = 'Studenten vinden de regel met de fout en verbeteren die';
$string['findbug_legend'] = 'Regel met de fout';
$string['findbug_line'] = 'Regel {$a}';
$string['findbug_lineright'] = 'U hebt de regel met de fout gevonden.';
$string['findbug_linewrong'] = 'De fout zit in regel {$a}.';
$string['findbug_noline'] = 'Kies de regel met de fout.';
$string['findbugbadline'] = 'Voer een regel van de sjabloon in, van 1 tot {$a}.';
$string['findbugbadlinesuggest'] = 'Voer de regel met de fout in. De sjabloon en de oplossing verschillen in regel: {$a}.';
$string['findbugnosolution'] = 'Een vraag «Zoek de fout» heeft het juiste programma als oplossing nodig.';
$string['findbugnotemplate'] = 'Een vraag «Zoek de fout» heeft de sjabloon nodig: het programma met de fout.';
$string['findbugnotests'] = 'Een vraag «Zoek de fout» heeft minstens één test nodig.';
$string['gaps'] = 'Invulvakken';
$string['gaps_help'] = 'Aantal expressies dat als invulvak wordt verborgen in de regels van een Parsons-probleem (0 voor alleen ordenen). Studenten vullen ze in terwijl ze de regels op volgorde zetten.';
$string['gaps_none'] = '0 (alleen ordenen)';
$string['generator'] = 'Invoergenerator (Python)';
$string['generator_help'] = 'Een paar regels Python die één willekeurige invoer van de opdracht afdrukken. Controleren met willekeurige invoer voert hem 20 keer uit met een andere seed, laat de modeloplossing op elke invoer lopen en toont waar die faalt. De generator wordt niet bewaard.';
$string['hiddensummary'] = 'Verborgen tests geslaagd: {$a->passed} van {$a->total}';
$string['history'] = 'Schrijfgeschiedenis';
$string['history_help'] = 'Terwijl een student antwoordt, worden momentopnamen van de code met de poging bewaard: elke 25 seconden bij wijzigingen, meteen bij het invoegen van meer dan 50 tekens in één keer en bij elke Uitvoeren en Controleren. In de beoordeling zien docenten met toegang tot de toetsrapporten een tijdlijn met de grote invoegingen gemarkeerd. Studenten worden ingelicht.';
$string['history_label'] = 'Vastleggen hoe het antwoord wordt geschreven (tijdlijn in de beoordeling)';
$string['historychecks'] = 'Controles';
$string['historycode'] = 'Code bij de gekozen momentopname';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Gebruikte snelle oplossingen';
$string['historyinsert'] = '{$a} tekens in één keer ingevoegd';
$string['historyminutes'] = 'Minuten van de eerste tot de laatste momentopname';
$string['historynotice'] = 'Hoe je dit antwoord schrijft (momentopnamen van de code) wordt met de poging bewaard voor je docent.';
$string['historypasted'] = 'Deel van het antwoord in één keer ingevoegd';
$string['historypastes'] = 'Grote invoegingen';
$string['historypos'] = 'Momentopname {$a->number} van {$a->total}, {$a->time} na de eerste';
$string['historyruns'] = 'Uitvoeringen';
$string['historysetting'] = 'Schrijfgeschiedenis';
$string['historysetting_desc'] = 'Vastleggen hoe antwoorden worden geschreven bij vragen met deze optie aan. Uit: op deze site wordt niets vastgelegd.';
$string['historyslider'] = 'Momentopname';
$string['historytitle'] = 'Hoe het antwoord werd geschreven ({$a} momentopnamen)';
$string['historywarning'] = 'Meer dan de helft van dit antwoord werd in één keer ingevoegd.';
$string['httpneedsrunner'] = 'Een test van een HTTP-server (request) kan alleen als programma\'s in deze taal op de CodeLab runner worden beoordeeld.';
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
$string['lang_web'] = 'HTML / CSS / JS (asserties)';
$string['language'] = 'Programmeertaal';
$string['lockframe'] = 'Toon de code ervoor en erna';
$string['lockframe_help'] = 'Uit (standaard): de code voor en na het antwoord is verborgen en wordt toegevoegd bij het uitvoeren van het programma. Aan: studenten zien die als vergrendelde regels rond de plek waar ze schrijven. Ze kunnen die lezen maar niet wijzigen, en als antwoord worden alleen hun eigen regels opgeslagen. Niet voor SQL, Parsons-probleem, Zoek de fout en vragen met bestanden.';
$string['lockframe_label'] = 'Studenten zien de code ervoor en erna, vergrendeld';
$string['lockframe_locked'] = 'Dit deel van het programma is vergrendeld.';
$string['maxcputime'] = 'Maximale CPU-tijd van een vraag';
$string['maxcputime_desc'] = 'Vragen kunnen niet meer CPU-tijd bij Jobe aanvragen dan dit, in seconden per uitvoering.';
$string['maxmemory'] = 'Maximaal geheugen van een vraag';
$string['maxmemory_desc'] = 'Vragen kunnen niet meer geheugen bij Jobe aanvragen dan dit, in MB per uitvoering.';
$string['memorylimit'] = 'Geheugenlimiet (MB)';
$string['memorylimit_help'] = 'Maximaal geheugen van één uitvoering van een test bij het beoordelen van het antwoord. Leeg: de standaard van de Jobe-server. Maximaal {$a} MB (ingesteld door de beheerder). Een taal die meer nodig heeft om op te starten (JavaScript heeft 1000 MB nodig) krijgt wat nodig is. Op een CodeLab runner geldt deze limiet niet voor Java, C# en JavaScript: die krijgen daar altijd een heap van 256 MB.';
$string['noanswer'] = 'Schrijf eerst een programma.';
$string['noassist'] = 'Code-aanvulling en hints uitschakelen (voor toetsen)';
$string['noexpected'] = 'Geef de verwachte uitvoer op, of een oplossing om die mee te berekenen.';
$string['nopaste'] = 'Plakken';
$string['nopaste_help'] = 'Studenten kunnen geen tekst in de editor plakken of neerzetten, dus ze moeten hun programma typen. Typen, ongedaan maken en regels verplaatsen binnen de editor werken nog steeds. Dit ontmoedigt kopiëren van andere pagina’s tijdens een toets, maar is geen garantie: een student die scripts in de browser uitzet kan nog steeds plakken, dus combineer het met het gelijkenisrapport van de klasanalyse.';
$string['nopaste_label'] = 'Plakken en neerzetten van tekst in de editor blokkeren';
$string['nopastenotice'] = 'Plakken is uitgeschakeld voor deze vraag. Typ uw programma.';
$string['notes_line'] = 'Regel';
$string['notes_remove'] = 'Verwijderen';
$string['notes_save'] = 'Notitie opslaan';
$string['notes_text'] = 'Notitie (leeg verwijdert haar)';
$string['notes_title'] = 'Notities van de docent onder de regels van het antwoord';
$string['noteslimit'] = 'Dit antwoord heeft te veel notities.';
$string['ordercheck'] = 'Volgorde controleren';
$string['ordercheck_help'] = 'Studenten kunnen op Volgorde controleren klikken om te zien hoeveel regels op de juiste plaats staan, nooit welke. Een regel staat op zijn plaats als deze hoort bij de langste gemeenschappelijke deelreeks van hun regels en de regels van de oplossing (in Python ook met dezelfde inspringing); spaties tellen niet mee en afleidingsregels staan nooit op hun plaats. Met deelcijfer: een antwoord dat faalt voor de tests krijgt tot de helft van de punten voor de regels op hun plaats. De tests bepalen nog steeds het volledige cijfer.';
$string['ordercheck_off'] = 'Nee';
$string['ordercheck_on'] = 'Ja';
$string['ordercheck_partial'] = 'Ja, met een deelcijfer voor de volgorde';
$string['ordercheckfailed'] = 'De volgorde kon niet worden gecontroleerd.';
$string['orderchecklimit'] = 'Te veel controles van de volgorde per minuut. Wacht even en probeer het opnieuw.';
$string['orderresult'] = 'Regels op de juiste plaats: {$a->placed} van {$a->total}';
$string['outfilemissing'] = 'Het programma heeft het bestand {$a} niet geschreven.';
$string['outfilename'] = 'Bestand {$a}';
$string['outfileneedsrunner'] = 'Een uitvoerbestand kan alleen worden gecontroleerd als programma\'s in deze taal op de CodeLab runner worden beoordeeld (niet voor SQL en HTML).';
$string['params'] = 'Parameters';
$string['params_badline'] = 'Regel {$a} klopt niet. Voorbeelden: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Laat de verwachte uitvoer leeg om die voor elke variant te berekenen.';
$string['params_count'] = 'Aantal varianten';
$string['params_help'] = 'Geef elke student andere waarden. Schrijf één parameter per regel en zet {{k}} in de vraagtekst, de code en de tests. Een bereik, een lijst met waarden of waarden die bij elkaar horen: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Laat de verwachte uitvoer leeg: de oplossing berekent die voor elke variant.';
$string['params_newvalues'] = 'Nieuwe waarden';
$string['params_nooutput'] = 'een verwachte uitvoer kon niet worden berekend, dus de vraag is niet opgeslagen. {$a}';
$string['params_regrade'] = 'De nieuwe versie van de vraag heeft geen variant met de waarden van deze poging.';
$string['params_toomany'] = '{$a->variants} varianten met {$a->tests} tests zijn {$a->runs} uitvoeringen van de oplossing; {$a->max} zijn toegestaan. Kies minder varianten of tests.';
$string['params_undeclared'] = 'Deze markeringen zijn geen parameters en blijven zoals ze zijn:';
$string['params_unused'] = 'Niet gebruikt in de vraag: {$a}';
$string['params_variant'] = 'Variant {$a->number} ({$a->values})';
$string['parsons'] = 'Parsons-probleem';
$string['parsons_help'] = 'Studenten schrijven het programma niet zelf: ze krijgen de regels van de oplossing door elkaar, samen met de afleidingsregels, en zetten ze in de juiste volgorde (in Python ook met de juiste inspringing). Het programma dat ze samenstellen wordt zoals gebruikelijk door de tests beoordeeld.';
$string['parsons_label'] = 'Beantwoorden door de regels van de oplossing in de juiste volgorde te zetten';
$string['parsonsadd'] = 'Toevoegen aan het programma: {$a}';
$string['parsonsanswer'] = 'Jouw programma';
$string['parsonsdown'] = 'Omlaag verplaatsen';
$string['parsonsgap'] = 'Invulvak op regel {$a}';
$string['parsonshint'] = 'Sleep de regels in de juiste volgorde naar jouw programma, of klik op een regel om die onderaan toe te voegen. Sommige regels zijn mogelijk niet nodig.';
$string['parsonsindent'] = 'Inspringen';
$string['parsonsnosolution'] = 'Een Parsons-probleem vereist een oplossing: de regels daarvan zijn wat studenten op volgorde zetten.';
$string['parsonsoutdent'] = 'Uitspringen';
$string['parsonspool'] = 'Regels';
$string['parsonsprogram'] = 'Het programma opgebouwd uit jouw regels (Uitvoeren, Stappen en de tests gebruiken dit):';
$string['parsonsremove'] = 'Terug naar de regels';
$string['parsonsup'] = 'Omhoog verplaatsen';
$string['partial'] = 'Gedeeltelijk juist: {$a}%';
$string['passed'] = 'Geslaagd';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'De student schrijft een programma in een code-editor. Met tests wordt het programma op de Jobe-server uitgevoerd met de invoer van elke test en beoordeeld op het aandeel tests met de juiste uitvoer. Zonder tests beoordeelt de docent het antwoord.';
$string['pluginnameadding'] = 'Een CodeLab-vraag toevoegen';
$string['pluginnameediting'] = 'Een CodeLab-vraag bewerken';
$string['pluginnamesummary'] = 'De student schrijft een programma in C, C++, Python, Java of C#.';
$string['predict'] = 'Voorspel de uitvoer';
$string['predict_empty'] = 'Schrijf een uitvoer voor elke invoer.';
$string['predict_help'] = 'De startcode is het programma. Leerlingen lezen het en schrijven wat het afdrukt voor de invoer van elke test; ze kunnen het niet uitvoeren voordat ze klaar zijn. Elke test telt volgens zijn gewicht en alle tests worden getoond, ook de verborgen tests. Laat de verwachte uitvoer leeg om die uit het programma te halen. In de nabespreking, waar het juiste antwoord wordt getoond, kunnen leerlingen het programma uitvoeren en er stap voor stap doorheen gaan.';
$string['predict_instruction'] = 'Lees het programma en schrijf wat het afdrukt.';
$string['predict_label'] = 'Leerlingen lezen het programma en schrijven de uitvoer';
$string['predict_language'] = 'Voorspel de uitvoer is niet voor SQL- en HTML/CSS/JS-vragen.';
$string['predict_nooutput'] = 'De uitvoer kon niet uit het programma worden gehaald. Controleer het programma en de invoer, of schrijf de verwachte uitvoer zelf.';
$string['predict_noprogram'] = 'Schrijf het programma in het veld voor de startcode.';
$string['predict_output'] = 'Wat het programma afdrukt';
$string['predict_step'] = 'Voer het programma uit of ga er stap voor stap doorheen om te zien hoe de uitvoer ontstaat.';
$string['predict_summary'] = 'Juiste uitvoer: {$a->passed} van {$a->total}';
$string['predict_yours'] = 'Jouw uitvoer';
$string['prefix'] = 'Code ervoor';
$string['prefix_help'] = 'Code die vóór het programma van de student wordt toegevoegd bij het uitvoeren, bijvoorbeeld #include-regels of het begin van een klasse. Studenten zien dit niet in de editor.';
$string['privacy:metadata:history'] = 'Hoe een antwoord werd geschreven (momentopnamen van de code met tijden) wordt door de vragenengine bij de vraagpoging bewaard, geëxporteerd en verwijderd.';
$string['privacy:metadata:jobe'] = 'Antwoorden worden naar de door de beheerder ingestelde Jobe-server gestuurd om te worden uitgevoerd op de tests van de vraag. De antwoorden zelf worden bewaard door de vragenengine.';
$string['privacy:metadata:jobe:code'] = 'Het programma dat de student schreef';
$string['privacy:metadata:jobe:stdin'] = 'De invoer van een test';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Wanneer Python tijdens een poging in de browser draait (Uitvoeren en Stappen), laadt de browser van de student Pyodide (de Python-interpreter) vanaf het door de beheerder ingestelde adres, standaard de jsDelivr CDN. Er worden geen antwoorden of invoer verzonden.';
$string['privacy:metadata:pyodide:ipaddress'] = 'Het IP-adres van de browser van de student, zoals bij elke download';
$string['privacy:metadata:runner'] = 'Wanneer de beheerder een CodeLab runner instelt (eigen of gehost), worden antwoorden daarnaartoe gestuurd om op de tests van de vraag uit te voeren (SQL altijd, andere talen wanneer de runner de server voor uitvoeren en beoordelen is), en Uitvoeren in de poging draait het programma daar terwijl de student invoer typt. De runner bewaart een programma alleen terwijl het draait. De antwoorden zelf worden bewaard door de vragenengine.';
$string['privacy:metadata:runner:code'] = 'Het programma dat de student schreef';
$string['privacy:metadata:runner:stdin'] = 'De invoer van een test, of de invoer die de student typt';
$string['privacy:metadata:runner:userid'] = 'De gebruikers-ID van de student, in een ondertekend token voor Uitvoeren tijdens de poging, om het aantal gelijktijdige programma\'s per gebruiker te beperken';
$string['randomallok'] = 'De modeloplossing liep zonder fouten op alle {$a} invoeren.';
$string['randomfailed'] = 'De modeloplossing faalde op {$a} invoeren (rood).';
$string['randomgeneratorfailed'] = 'De generator faalde: {$a}';
$string['randomnogenerator'] = 'Schrijf eerst een invoergenerator in Python (geavanceerd veld hierboven).';
$string['rowsextra'] = 'Rijen die er niet horen ({$a})';
$string['rowsmissing'] = 'Ontbrekende rijen ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Tests uitvoeren';
$string['sandboxfailed'] = 'Het programma kon niet op de server (Jobe) worden gecontroleerd. Je docent zal het beoordelen.';
$string['savefailing'] = 'Opslaan ook al faalt de oplossing voor de tests';
$string['showtests'] = 'Tests tijdens de poging';
$string['showtests_desc'] = 'Studenten kunnen de niet-verborgen tests uitvoeren voordat ze inleveren';
$string['solution'] = 'Oplossing';
$string['solution_help'] = 'Het programma van de docent. Lege verwachte uitvoer van de tests wordt ingevuld door het uit te voeren bij het opslaan van de vraag; studenten zien het als het juiste antwoord bij het nakijken.';
$string['solutioncheck'] = 'Controle van de oplossing';
$string['solutioncheck_help'] = 'Bij het opslaan van de vraag wordt de oplossing op Jobe uitgevoerd met de invoer van elke test die een verwachte uitvoer heeft, en wordt de vraag alleen opgeslagen als alle tests slagen. Vink dit aan om toch op te slaan, bijvoorbeeld terwijl je de tests nog schrijft. Als Jobe niet bereikbaar is, wordt de vraag zonder controle opgeslagen.';
$string['solutionfails'] = 'De oplossing faalt voor deze test. Uitvoer: {$a}';
$string['solutionis'] = 'Een oplossing:';
$string['solutionnocompile'] = 'De oplossing compileert niet: {$a}';
$string['suffix'] = 'Code erna';
$string['suffix_help'] = 'Code die na het programma van de student wordt toegevoegd bij het uitvoeren, bijvoorbeeld een main-functie die de functie van de student aanroept, of het einde van een klasse. Studenten zien dit niet in de editor.';
$string['suggestadd'] = 'Gekozen toevoegen als tests';
$string['suggestadded'] = '{$a} tests toegevoegd (verborgen, gewicht 1). Bewaar de vraag om ze te houden.';
$string['suggestai'] = 'Randgevallen voorstellen (AI)';
$string['suggestfailed'] = 'De AI kon niet worden gevraagd: {$a}';
$string['suggesting'] = 'De modeloplossing draait op de invoer…';
$string['suggestinput'] = 'Invoer';
$string['suggestnoai'] = 'De AI van de site kan hier niet worden gebruikt.';
$string['suggestnone'] = 'De AI gaf geen bruikbare invoer.';
$string['suggestnoroom'] = 'Niet genoeg lege tests: voeg er hieronder nog {$a} toe en probeer opnieuw.';
$string['suggestnosolution'] = 'Schrijf eerst de modeloplossing.';
$string['suggestoutput'] = 'Uitvoer van de modeloplossing';
$string['suggestpolicy'] = 'Aanvaard het AI-beleid van de site om de AI te gebruiken.';
$string['suggestrandom'] = 'Controleren met willekeurige invoer';
$string['suggestrunfailed'] = 'De modeloplossing faalde op deze invoer:';
$string['template'] = 'Startcode';
$string['template_help'] = 'Code waarmee studenten in de editor beginnen; mag leeg zijn. Voor code aanvullen schrijft u een heel programma en zet u {{BLANK}} alleen op een regel waar leerlingen moeten schrijven; de rest is voor hen vergrendeld.';
$string['test'] = 'Test';
$string['testarguments'] = 'Argumenten';
$string['testcalln'] = 'Test {no}: functieaanroep';
$string['testcalln_help'] = 'Een functie van het antwoord, de argumenten en het verwachte resultaat, geschreven in de taal van de vraag. Ze vullen de testcode met één controle (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), die u kunt aanpassen. Deze drie velden worden niet bewaard. In Java, C# (<code>AssertEq</code>…), JavaScript en TypeScript kan de testcode <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code> gebruiken; <code>assertEq</code> vergelijkt arrays en objecten op waarde.';
$string['testcode'] = 'Testcode';
$string['testcode_help'] = 'Code die in deze test wordt uitgevoerd, bijvoorbeeld een aanroep van de functie die de student schrijft: <code>printf("%d\\n", sum(2, 3));</code> of <code>print(sum(2, 3))</code>. Mag leeg zijn.

* Als de code na het programma van de student de markering <code>{{TEST}}</code> bevat, bijvoorbeeld binnen een main die je zelf schrijft, komt de testcode op die plaats.
* Anders krijgt een C- of C++-programma zonder main er automatisch een: <code>int main(void) { test code return 0; }</code>.
* In andere talen wordt de testcode aan het einde van het programma toegevoegd.
* In JavaScript en TypeScript test testcode die <code>request(</code> aanroept de HTTP-server die het programma start, bijvoorbeeld <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (vereist de CodeLab runner).

De test kan ook invoer hebben. Studenten zien de testcode van de niet-verborgen tests.';
$string['testcoden'] = 'Test {no}: testcode';
$string['testexpected'] = 'Verwachte uitvoer';
$string['testfailed'] = 'Test {$a}: gefaald';
$string['testfunction'] = 'Functie';
$string['testgot'] = 'Uitvoer';
$string['testhidden'] = 'Verborgen voor studenten';
$string['testinputn'] = 'Test {no}: invoer';
$string['testoutexpected'] = 'Verwachte inhoud van het uitvoerbestand';
$string['testoutfile'] = 'Uitvoerbestand';
$string['testoutfile_help'] = 'Naam van een bestand dat het programma moet schrijven, bijvoorbeeld <code>results.csv</code>. De test slaagt als de uitvoer en de inhoud van het bestand allebei zijn zoals verwacht; ze worden op dezelfde manier vergeleken. Laat de inhoud leeg om die uit de oplossing te halen. Vereist de CodeLab runner.';
$string['testpartial'] = 'Test {$a->number}: {$a->percent}% juist';
$string['testpassed'] = 'Test {$a}: geslaagd';
$string['testresult'] = 'Verwacht resultaat';
$string['tests'] = 'Tests';
$string['tests_desc'] = 'Elke test geeft het programma een invoer en vergelijkt de uitvoer met de verwachte uitvoer. Laat de verwachte uitvoer leeg om deze uit de oplossing te halen. Zonder tests beoordeelt de docent de antwoorden.';
$string['testsetupn'] = 'Gegevens voor deze test (SQL)';
$string['testsetupn_help'] = 'SQL die na de verborgen code voor het antwoord en voor het antwoord zelf wordt uitgevoerd, bijvoorbeeld INSERT, UPDATE of DELETE van voorbeeldrijen. Met andere gegevens in elke test wordt dezelfde query op meerdere gegevenssets gecontroleerd, zodat een antwoord dat alleen de verwachte rijen overneemt niet slaagt. Vink SQL: alleen de uitvoer van de testcode vergelijken aan wanneer het antwoord de database wijzigt (INSERT, UPDATE, DELETE, CREATE TABLE): dan toont de testcode (bijvoorbeeld SELECT * FROM book ORDER BY id) de toestand van de database en wordt alleen de uitvoer daarvan vergeleken.';
$string['testsof'] = '{$a->passed} van {$a->total} tests geslaagd';
$string['teststatecheck'] = 'SQL: alleen de uitvoer van de testcode vergelijken';
$string['teststdin'] = 'Invoer';
$string['testsummary'] = 'Geslaagde tests: {$a->passed} van {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Gewicht';
$string['timelimit'] = 'Tijdslimiet per test (s)';
$string['timelimit_help'] = 'Aantal seconden dat één test mag duren: een test die langer draait faalt als te traag, ook wanneer de uitvoer juist is. Leeg: geen limiet. Van 0.1 tot 30. Alleen de CodeLab runner meldt hoe lang een test duurde; op Jobe heeft dit veld geen effect en geldt alleen de CPU-tijdslimiet. De tijd wordt op de server gemeten en omvat het opstarten van de taal (ongeveer 0,3 seconden voor Java en C#), dus laat ruimte boven de tijd van een goede oplossing.';
$string['tolerance'] = 'Tolerantie';
$string['tolerance_help'] = 'Voor het vergelijken van getallen: het grootste verschil tussen twee getallen dat nog als gelijk telt, absoluut of relatief ten opzichte van het grootste getal. Met 0.001 komt 3.1416 overeen met 3.1414 en 1000.4 met 1000.';
$string['tooslow'] = 'Te traag: {$a->time} s, de limiet is {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: het antwoord is de pagina (index.html); CSS- en JS-bestanden van de vraag worden via link- en script-elementen opgenomen of aan het eind toegevoegd. Elke testcode is een JavaScript-assertie die in jsdom op de pagina draait, bijvoorbeeld expect($(\'h1\').textContent).toBe(\'Hallo\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Hulpfuncties: $, $$, text, style, click, type, submit, wait, expect. jsdom heeft geen opmaak: afmetingen en posities zijn niet te testen. Uitvoeren toont de pagina.';

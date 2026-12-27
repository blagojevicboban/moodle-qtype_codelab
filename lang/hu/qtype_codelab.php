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
 * Strings for component 'qtype_codelab', language 'hu'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'További {no} teszt hozzáadása';
$string['aihints'] = 'AI-magyarázatok';
$string['aihints_help'] = 'Ha a rendszergazda bekapcsolta a hibák AI-magyarázatát a TinyMCE CodeLab bővítményében, a tanulók egy fordítóüzenet vagy programhiba alatt kapnak egy gombot, amellyel a portál AI-jától kérhetnek magyarázatot. Az AI utasítást kap, hogy soha ne írja meg a javítást. Ezen opció nélkül a gomb soha nem jelenik meg a kvízben.';
$string['aihints_label'] = 'A tanulók kérhetik az AI-tól egy fordítóüzenet vagy hiba magyarázatát';
$string['answer'] = 'Program';
$string['answerlabel'] = 'A programod ({$a})';
$string['assist'] = 'Gépelési segítség';
$string['badargs'] = 'Legfeljebb 16 argumentum, soronként egy, egyenként legfeljebb 256 karakter; SQL-nél nincs.';
$string['badlimit'] = 'Adj meg egy egész számot 1 és {$a} között, vagy hagyd üresen az alapértelmezett értékhez.';
$string['badregex'] = 'Ez nem érvényes reguláris kifejezés.';
$string['badtimelimit'] = 'Adj meg egy másodpercértéket 0.1 és 30 között, vagy hagyd üresen, ha nincs korlát.';
$string['badtolerance'] = 'Adj meg 0 vagy annál nagyobb számot, például 0.001.';
$string['blanks_changed'] = 'A program megadott része nem olyan, amilyen volt.';
$string['blanks_instruction'] = 'Írd a kódodat az üres helyekre. A program többi része adott, és nem módosítható.';
$string['blanks_misplaced'] = 'A {{BLANK}} egyedül álljon a sorában. A hibakereső feladattal együtt nem használható.';
$string['blanks_solution'] = 'A megoldásnak a teljes kezdőkódnak kell lennie, eltérő sorokkal csak a {{BLANK}} helyén.';
$string['blanks_unfilled'] = 'Írj kódot a program minden üres helyére.';
$string['bugline'] = 'A hibás sor';
$string['bugline_help'] = 'A sablon (a hibás program) hibát tartalmazó sorának száma 1-től számolva. A hallgatók a sablon sorai közül választják ki ezt a sort.';
$string['bugsafe'] = 'Sorok, amelyek nem a hibát tartalmazzák';
$string['bugsafe_help'] = 'A sablon sorai, amelyek biztosan nem a hibát tartalmazzák, például 1-3, 7. A diákok zárolva látják őket, és nem módosíthatják, így kevesebb sort kell gyanúsítaniuk; a hibás sor szabad marad. Hagyja üresen, ha semmit sem kell zárolni.';
$string['bugsafebug'] = 'A(z) {$a}. sor a hibás sor: nem zárolható.';
$string['bulkcheck'] = 'CodeLab megoldások ellenőrzése';
$string['bulkcheck_again'] = 'Újraellenőrzés';
$string['bulkcheck_bank'] = 'Kérdésbank';
$string['bulkcheck_done'] = '{$a->total} kérdés ellenőrizve: {$a->ok} minden teszten átment, {$a->problems} figyelmet igényel.';
$string['bulkcheck_finished'] = 'Befejezve.';
$string['bulkcheck_intro'] = 'A kurzus kérdésbankjaiban lévő mind a(z) {$a} CodeLab-kérdés megoldása egyesével lefut a Jobe szerveren a kérdés tesztjein. Elöl jelennek meg azok a kérdések, amelyek megoldása megbukik, nem fordul le vagy hiányzik. A korábban ellenőrzött megoldások eredményei a gyorsítótárból érkeznek.';
$string['bulkcheck_none'] = 'Nincsenek CodeLab-kérdések a kurzus kérdésbankjaiban.';
$string['bulkcheck_progress'] = 'Ellenőrzés: {$a->done} / {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Eredmény';
$string['bulkcheck_start'] = 'Ellenőrzés indítása';
$string['cachedef_orderchecks'] = 'A sorrend és a kimenetek utolsó ellenőrzéseinek ideje, a percenkénti korláthoz';
$string['cachedef_results'] = 'Beküldött programok teszteredményei';
$string['check_compile'] = 'Nem fordul le';
$string['check_failed'] = '{$a->passed} / {$a->total} teszten ment át';
$string['check_jobe'] = 'A Jobe nem tudta futtatni';
$string['check_nosolution'] = 'Nincs megoldás';
$string['check_notests'] = 'Nincsenek tesztek (a tanár értékeli)';
$string['check_ok'] = 'Minden teszten átment ({$a->total})';
$string['checker'] = 'Ellenőrző szkript';
$string['checker_empty'] = 'Írja meg az ellenőrző szkriptet.';
$string['checker_error'] = 'Az ellenőrző szkript nem működik: {$a}';
$string['checker_help'] = 'Egy <code>check(stdin, actual, expected)</code> függvény, amely megkapja a teszt bemenetét, a program kimenetét és a várt kimenetet. True vagy False értéket, 0 és 1 közötti számot (a teszt pontszámának részét), vagy egy számot és egy üzenetet ad vissza a tanulónak. A szkript a szerveren fut a tanuló programja után, legfeljebb 5 másodpercig az összes tesztre együtt. A tanulók soha nem látják, csak az üzeneteit a nem rejtett teszteknél. Ha a szkript hibázik, a választ a tanár értékeli.';
$string['checker_language'] = 'Az SQL- és HTML-kérdések nem használhatnak ellenőrző szkriptet.';
$string['checker_limit'] = 'Túl sok kimenet-ellenőrzés egy percen belül. Várjon egy kicsit, és próbálja újra.';
$string['checker_noresult'] = 'A szkript eredmény nélkül ért véget.';
$string['checker_unavailable'] = 'A kimeneteket most nem lehetett ellenőrizni. Próbálja újra egy pillanat múlva; ez nem változtatja meg az értékelését.';
$string['checkerlang'] = 'Az ellenőrző szkript nyelve';
$string['checkfailed'] = 'A programot nem sikerült ellenőrizni a szerveren (Jobe), ezért ez a próbálkozás nem számít bele. Nyomd meg újra az Ellenőrzés gombot egy pillanat múlva.';
$string['checkorder'] = 'Sorrend ellenőrzése';
$string['classanalysis'] = 'Elemzés';
$string['classanswers'] = 'Válaszok';
$string['classempty'] = 'Még nincsenek válaszok.';
$string['classemptyoutput'] = '(nincs kimenet)';
$string['classexportcsv'] = 'CSV exportálása';
$string['classgrades'] = 'Eredmények (százalék)';
$string['classhidenames'] = 'Nevek elrejtése';
$string['classmessages'] = 'Leggyakoribb fordítóüzenetek';
$string['classnotgraded'] = 'nincs értékelve';
$string['classother'] = 'A kérdés más verzióira adott {$a} válasz nincs elemezve.';
$string['classpending'] = 'További {$a} válasz ellenőrzése folyamatban van; az elemzés hamarosan bővül.';
$string['classshownames'] = 'Nevek megjelenítése';
$string['classsimilar'] = 'Hasonló beadások';
$string['classsimilarnote'] = 'Helyileg, a kódszerkezet alapján összehasonlítva (a változónevek, szóközök, megjegyzések és a kezdőkód figyelmen kívül hagyásával); döntés előtt vizsgáld meg a válaszokat.';
$string['classsimilarpart'] = 'Az első {$a->a}. és a második {$a->b}. sora ({$a->percent} %)';
$string['classstudent'] = '{$a}. tanuló';
$string['classsummary'] = 'Válaszok: {$a->answers} · nem fordul le: {$a->compile} · hiba teszt közben: {$a->runtime} · idő- vagy memóriakorlát túllépve: {$a->timelimit}';
$string['classtest'] = '{$a->n}. teszt: {$a->passed} / {$a->total} sikeres';
$string['classtesthidden'] = '{$a->n}. teszt (rejtett): {$a->passed} / {$a->total} sikeres';
$string['classunchecked'] = '{$a} választ nem tudott ellenőrizni a szerver.';
$string['classwork'] = 'Osztálymunka';
$string['classwrong'] = 'Gyakori hibás kimenetek:';
$string['codeheader'] = 'Kód';
$string['collapseall'] = 'Összes összecsukása';
$string['compare'] = 'Kimenet összehasonlítása';
$string['compare_help'] = 'Hogyan hasonlítja össze a program kimenetét az egyes tesztek elvárt kimenetével.

* **Pontosan**: minden karakter számít.
* **A sorvégi szóközök nem számítanak**: a sorok végi szóközök és a végső üres sorok figyelmen kívül maradnak.
* **Sorok tetszőleges sorrendben**: mint az előző, de a sorok tetszőleges sorrendben szerepelhetnek, ORDER BY nélküli SQL-lekérdezésekhez.
* **Számok tűréshatárral**: a kimenetek szavanként hasonlítódnak össze, és két szám egyenlőnek számít, ha legfeljebb a tűréshatárral térnek el (abszolút értelemben, vagy a nagyobb számhoz viszonyítva). A szavak közötti szóközök és sortörések nem számítanak.
* **Reguláris kifejezés**: minden teszt elvárt kimenete egy reguláris kifejezés (PCRE), amelynek a teljes kimenetre illeszkednie kell, például <code>Sum: [0-9]+</code>. Az üres elvárt kimenetek a megoldásból töltődnek fel csak arra a kimenetre illeszkedő mintaként.
* **Ellenőrző szkript**: az Ön szkriptje mondja meg, mennyire helyes a kimenet, több helyes kimenetű feladatokhoz és részpontszámhoz.';
$string['comparison_checker'] = 'Ellenőrző szkript';
$string['comparison_exact'] = 'Pontosan';
$string['comparison_numbers'] = 'Számok tűréshatárral';
$string['comparison_regex'] = 'Reguláris kifejezés';
$string['comparison_spaces'] = 'A sorvégi szóközök nem számítanak';
$string['comparison_unordered'] = 'Sorok tetszőleges sorrendben (SQL sorok)';
$string['compileerror'] = 'A program nem fordul le:';
$string['cputime'] = 'CPU-időkorlát (másodperc)';
$string['cputime_help'] = 'Egy teszt futtatásának legnagyobb CPU-ideje a válasz értékelésekor. Üresen hagyva a CodeLab szerkesztő bővítmény beállítása érvényes (alapértelmezésben 5 másodperc). Legfeljebb {$a} másodperc (a rendszergazda által beállítva). A próbálkozás közbeni Futtatás és Tesztek futtatása megtartja a portál beállítását.';
$string['distractors'] = 'Zavaró sorok';
$string['distractors_help'] = 'A megoldás sorai közé kevert sorok, amelyek nem tartoznak a megoldáshoz, soronként egy (például hibás feltétel vagy felesleges sor). Azok a tanulók, akik felhasználják őket, nem mennek át a teszteken.';
$string['expandall'] = 'Összes kibontása';
$string['failed'] = 'Sikertelen';
$string['findbug'] = 'Keresd meg a hibát';
$string['findbug_help'] = 'A sablon az egy hibát tartalmazó program, a megoldás a helyes program. A hallgatók kiválasztják a hibás sort, és javítják a programot. A pontszám fele a helyes sorért jár, fele a teszteket teljesítő javításért. A teszteknek meg kell különböztetniük a két programot.';
$string['findbug_instruction'] = 'Ebben a programban egy hiba van. Válassza ki a hibás sort, majd javítsa a programot az alábbi szerkesztőben.';
$string['findbug_label'] = 'A hallgatók megtalálják a hibás sort, és javítják';
$string['findbug_legend'] = 'A hibás sor';
$string['findbug_line'] = '{$a}. sor';
$string['findbug_lineright'] = 'Megtalálta a hibás sort.';
$string['findbug_linewrong'] = 'A hiba a(z) {$a}. sorban van.';
$string['findbug_noline'] = 'Válassza ki a hibás sort.';
$string['findbugbadline'] = 'Adja meg a sablon egy sorát 1 és {$a} között.';
$string['findbugbadlinesuggest'] = 'Adja meg a hibás sort. A sablon és a megoldás ebben a sorban tér el: {$a}.';
$string['findbugnosolution'] = 'A „Keresd meg a hibát” kérdéshez a helyes program kell megoldásként.';
$string['findbugnotemplate'] = 'A „Keresd meg a hibát” kérdéshez sablon kell: a hibás program.';
$string['findbugnotests'] = 'A „Keresd meg a hibát” kérdéshez legalább egy teszt kell.';
$string['gaps'] = 'Kitöltendő mezők';
$string['gaps_help'] = 'A Parsons-feladat soraiban kitöltendő mezőként elrejtett kifejezések száma (0 esetén csak sorba rendezés). A tanulók a sorok rendezése közben töltik ki őket.';
$string['gaps_none'] = '0 (csak sorba rendezés)';
$string['generator'] = 'Bemenetgenerátor (Python)';
$string['generator_help'] = 'Néhány sor Python, amely a feladat egy véletlen bemenetét írja ki. Az Ellenőrzés véletlen bemenetekkel 20-szor futtatja más maggal, a mintamegoldást minden bemeneten futtatja, és megmutatja, hol hibázik. A generátor nem mentődik.';
$string['hiddensummary'] = 'Sikeres rejtett tesztek: {$a->passed} / {$a->total}';
$string['history'] = 'Írási előzmények';
$string['history_help'] = 'Válaszadás közben a kód pillanatképei a próbálkozással együtt mentődnek: változáskor 25 másodpercenként, azonnal, ha egyszerre több mint 50 karaktert szúrnak be, valamint minden Futtatás és Ellenőrzés után. Az áttekintésben a teszt jelentéseit látó tanárok idővonalat kapnak a nagy beszúrások jelölésével. A diákokat erről tájékoztatják.';
$string['history_label'] = 'Rögzítse, hogyan készül a válasz (idővonal az áttekintésben)';
$string['historychecks'] = 'Ellenőrzések';
$string['historycode'] = 'A kód a kiválasztott pillanatképnél';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Használt gyorsjavítások';
$string['historyinsert'] = 'Egyszerre beszúrt karakterek: {$a}';
$string['historyminutes'] = 'Percek az első és az utolsó pillanatkép között';
$string['historynotice'] = 'Az, ahogyan ezt a választ írja (a kód pillanatképei), a próbálkozással együtt mentődik a tanára számára.';
$string['historypasted'] = 'A válasz egyszerre beszúrt része';
$string['historypastes'] = 'Nagy beszúrások';
$string['historypos'] = '{$a->number}. pillanatkép / {$a->total}, {$a->time} az első után';
$string['historyruns'] = 'Futtatások';
$string['historysetting'] = 'Írási előzmények';
$string['historysetting_desc'] = 'Rögzítse, hogyan készülnek a válaszok a bekapcsolt opciójú kérdésekben. Kikapcsolva: ezen a portálon semmi sem rögzül.';
$string['historyslider'] = 'Pillanatkép';
$string['historytitle'] = 'Hogyan készült a válasz ({$a} pillanatkép)';
$string['historywarning'] = 'A válasz több mint felét egyszerre szúrták be.';
$string['httpneedsrunner'] = 'HTTP-szerver tesztje (request) csak akkor lehetséges, ha az ilyen nyelvű programokat a CodeLab runner értékeli.';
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
$string['lang_web'] = 'HTML / CSS / JS (állítások)';
$string['language'] = 'Programozási nyelv';
$string['lockframe'] = 'A kód megjelenítése előtte és utána';
$string['lockframe_help'] = 'Ki (alapértelmezett): a válasz előtti és utáni kód rejtett, és a program futtatásakor kerül hozzáadásra. Be: a diákok zárolt sorokként látják azon a helyen körül, ahová írnak. Olvashatják, de nem módosíthatják, és válaszként csak a saját soraik mentődnek. Nem érvényes SQL-re, Parsons-feladat, Keresd meg a hibát feladatokra és fájlokat tartalmazó kérdésekre.';
$string['lockframe_label'] = 'A diákok látják a kódot előtte és utána, zárolva';
$string['lockframe_locked'] = 'A program ezen része zárolva van.';
$string['maxcputime'] = 'Kérdés legnagyobb CPU-ideje';
$string['maxcputime_desc'] = 'A kérdések ennél több CPU-időt nem kérhetnek a Jobe szervertől futtatásonként, másodpercben.';
$string['maxmemory'] = 'Kérdés legnagyobb memóriája';
$string['maxmemory_desc'] = 'A kérdések ennél több memóriát nem kérhetnek a Jobe szervertől futtatásonként, MB-ban.';
$string['memorylimit'] = 'Memóriakorlát (MB)';
$string['memorylimit_help'] = 'Egy teszt futtatásának legnagyobb memóriája a válasz értékelésekor. Üresen hagyva a Jobe szerver alapértelmezése érvényes. Legfeljebb {$a} MB (a rendszergazda által beállítva). Az induláshoz több memóriát igénylő nyelvek (a JavaScript 1000 MB-ot igényel) megkapják a szükséges mennyiséget. A CodeLab futtatón ez a korlát nem vonatkozik a Java, C# és JavaScript nyelvekre: ott mindig 256 MB heapet kapnak.';
$string['noanswer'] = 'Előbb írj egy programot.';
$string['noassist'] = 'Kódkiegészítés és tippek kikapcsolása (dolgozatokhoz)';
$string['noexpected'] = 'Add meg az elvárt kimenetet, vagy egy megoldást, amelyből kiszámítható.';
$string['nopaste'] = 'Beillesztés';
$string['nopaste_help'] = 'A diákok nem tudnak szöveget beilleszteni vagy behúzni a szerkesztőbe, ezért be kell gépelniük a programjukat. A gépelés, a visszavonás és a sorok mozgatása a szerkesztőn belül továbbra is működik. Ez elveszi a kedvét a más oldalakról való másolástól egy tesztben, de nem garancia: aki a böngészőben kikapcsolja a szkripteket, még mindig be tud illeszteni, ezért kombinálja az osztályelemzés hasonlósági jelentésével.';
$string['nopaste_label'] = 'Szöveg beillesztésének és behúzásának tiltása a szerkesztőben';
$string['nopastenotice'] = 'A beillesztés ennél a kérdésnél ki van kapcsolva. Gépelje be a programját.';
$string['notes_line'] = 'Sor';
$string['notes_remove'] = 'Eltávolítás';
$string['notes_save'] = 'Megjegyzés mentése';
$string['notes_text'] = 'Megjegyzés (üresen törlődik)';
$string['notes_title'] = 'A tanár megjegyzései a válasz sorai alatt';
$string['noteslimit'] = 'Ennek a válasznak túl sok megjegyzése van.';
$string['ordercheck'] = 'Sorrend ellenőrzése';
$string['ordercheck_help'] = 'A tanulók a Sorrend ellenőrzése gombra kattintva láthatják, hány sor van a helyén, de azt soha, hogy melyek. Egy sor akkor van a helyén, ha a tanuló sorai és a megoldás sorai közötti leghosszabb közös részsorozathoz tartozik (Pythonban azonos behúzással is); a szóközök nem számítanak, és a zavaró sorok soha nincsenek a helyükön. Részpontszámmal: a teszteken megbukó válasz legfeljebb a pontszám felét kaphatja meg a helyükön lévő sorokért. A teljes pontszámról továbbra is a tesztek döntenek.';
$string['ordercheck_off'] = 'Nem';
$string['ordercheck_on'] = 'Igen';
$string['ordercheck_partial'] = 'Igen, a sorrendért járó részpontszámmal';
$string['ordercheckfailed'] = 'A sorrendet nem sikerült ellenőrizni.';
$string['orderchecklimit'] = 'Túl sok sorrend-ellenőrzés percenként. Várjon egy kicsit, és próbálja újra.';
$string['orderresult'] = 'Helyükön lévő sorok: {$a->placed} / {$a->total}';
$string['outfilemissing'] = 'A program nem írta ki a(z) {$a} fájlt.';
$string['outfilename'] = '{$a} fájl';
$string['outfileneedsrunner'] = 'Kimeneti fájl csak akkor ellenőrizhető, ha az ilyen nyelvű programokat a CodeLab runner értékeli (SQL és HTML esetén nem).';
$string['params'] = 'Paraméterek';
$string['params_badline'] = 'A(z) {$a}. sor nem helyes. Példák: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Hagyja üresen a várt kimenetet, hogy minden változathoz kiszámítsuk.';
$string['params_count'] = 'Változatok száma';
$string['params_help'] = 'Minden tanuló más értékeket kap. Soronként egy paramétert írjon, és tegye az {{k}} jelet a kérdés szövegébe, a kódba és a tesztekbe. Tartomány, értékek listája vagy összetartozó értékek: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. A várt kimeneteket hagyja üresen: a megoldás kiszámítja őket minden változathoz.';
$string['params_newvalues'] = 'Új értékek';
$string['params_nooutput'] = 'egy várt kimenetet nem sikerült kiszámítani, ezért a kérdés nincs mentve. {$a}';
$string['params_regrade'] = 'A kérdés új verziójában nincs változat e próbálkozás értékeivel.';
$string['params_toomany'] = '{$a->variants} változat {$a->tests} teszttel a megoldás {$a->runs} futtatása, és {$a->max} engedélyezett. Válasszon kevesebb változatot vagy tesztet.';
$string['params_undeclared'] = 'Ezek a jelek nem paraméterek, és változatlanok maradnak:';
$string['params_unused'] = 'Nem szerepel a kérdésben: {$a}';
$string['params_variant'] = '{$a->number}. változat ({$a->values})';
$string['parsons'] = 'Parsons-feladat';
$string['parsons_help'] = 'A tanulók nem írják meg a programot: megkapják a megoldás sorait összekeverve, a zavaró sorokkal együtt, és sorba rendezik őket (Pythonban a megfelelő behúzással is). Az általuk összeállított programot a szokásos módon a tesztek értékelik.';
$string['parsons_label'] = 'Válaszadás a megoldás sorainak sorba rendezésével';
$string['parsonsadd'] = 'Hozzáadás a programhoz: {$a}';
$string['parsonsanswer'] = 'A programod';
$string['parsonsdown'] = 'Mozgatás lefelé';
$string['parsonsgap'] = 'Hiányzó rész a(z) {$a}. sorban';
$string['parsonshint'] = 'Húzd át a sorokat a programodba a megfelelő sorrendben, vagy kattints egy sorra, hogy a végére kerüljön. Előfordulhat, hogy néhány sorra nincs szükség.';
$string['parsonsindent'] = 'Behúzás növelése';
$string['parsonsnosolution'] = 'A Parsons-feladathoz megoldás szükséges: annak sorait rendezik sorba a tanulók.';
$string['parsonsoutdent'] = 'Behúzás csökkentése';
$string['parsonspool'] = 'Sorok';
$string['parsonsprogram'] = 'A soraidból összeállított program (a Futtatás, a Léptetés és a tesztek ezt használják):';
$string['parsonsremove'] = 'Vissza a sorok közé';
$string['parsonsup'] = 'Mozgatás felfelé';
$string['partial'] = 'Részben helyes: {$a}%';
$string['passed'] = 'Sikeres';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'A tanuló kódszerkesztőben ír meg egy programot. Tesztekkel a program minden teszt bemenetével lefut a Jobe szerveren, és a helyes kimenetű tesztek aránya alapján kap pontot. Tesztek nélkül a tanár értékeli.';
$string['pluginnameadding'] = 'CodeLab-kérdés hozzáadása';
$string['pluginnameediting'] = 'CodeLab-kérdés szerkesztése';
$string['pluginnamesummary'] = 'A tanuló C, C++, Python, Java vagy C# nyelven ír programot.';
$string['predict'] = 'Jósold meg a kimenetet';
$string['predict_empty'] = 'Írj kimenetet minden bemenethez.';
$string['predict_help'] = 'A kezdőkód a program. A tanulók elolvassák, és leírják, mit ír ki az egyes tesztek bemenetére; a befejezés előtt nem futtathatják. Minden teszt a súlya szerint számít, és minden teszt látszik, a rejtettek is. Hagyja üresen a várt kimeneteket, hogy a programból kerüljenek be. Az áttekintésben, ahol a helyes válasz látszik, a tanulók futtathatják a programot, és lépésenként végigmehetnek rajta.';
$string['predict_instruction'] = 'Olvasd el a programot, és írd le, mit ír ki.';
$string['predict_label'] = 'A tanulók elolvassák a programot, és leírják a kimenetét';
$string['predict_language'] = 'A kimenet megjóslása nem használható SQL és HTML/CSS/JS kérdésekhez.';
$string['predict_nooutput'] = 'A kimenetet nem sikerült a programból kinyerni. Ellenőrizze a programot és a bemeneteket, vagy írja be a várt kimeneteket.';
$string['predict_noprogram'] = 'Írja a programot a kezdőkód mezőjébe.';
$string['predict_output'] = 'Amit a program kiír';
$string['predict_step'] = 'Futtasd a programot, vagy menj végig rajta lépésenként, hogy lásd, hogyan jutott a kimenethez.';
$string['predict_summary'] = 'Helyes kimenetek: {$a->passed} / {$a->total}';
$string['predict_yours'] = 'A te kimeneted';
$string['prefix'] = 'Előtte lévő kód';
$string['prefix_help'] = 'A tanuló programja elé fűzött kód futtatáskor, például #include sorok vagy egy osztály kezdete. A tanulók nem látják a szerkesztőben.';
$string['privacy:metadata:history'] = 'Az, ahogyan egy válasz készült (a kód pillanatképei időpontokkal), a kérdésmotor a kérdéspróbálkozással együtt tárolja, exportálja és törli.';
$string['privacy:metadata:jobe'] = 'A válaszok a rendszergazda által beállított Jobe szerverre kerülnek elküldésre, hogy lefussanak a kérdés tesztjein. Magukat a válaszokat a kérdésmotor tárolja.';
$string['privacy:metadata:jobe:code'] = 'A tanuló által írt program';
$string['privacy:metadata:jobe:stdin'] = 'Egy teszt bemenete';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Amikor a Python a próbálkozás során a böngészőben fut (Futtatás és Léptetés), a tanuló böngészője a rendszergazda által beállított címről (alapértelmezésben a jsDelivr CDN-ről) tölti be a Pyodide Python-értelmezőt. Válasz vagy bemenet nem kerül elküldésre.';
$string['privacy:metadata:pyodide:ipaddress'] = 'A tanuló böngészőjének IP-címe, mint bármely letöltésnél';
$string['privacy:metadata:runner'] = 'Amikor a rendszergazda CodeLab futtatót állít be (sajátot vagy hosztoltat), a válaszok oda kerülnek elküldésre a kérdés tesztjein való futtatáshoz (SQL esetén mindig, más nyelveknél akkor, ha a futtató a futtató és értékelő szerver), és a próbálkozás közbeni Futtatás is ott futtatja a programot, miközben a tanuló begépeli a bemenetet. A futtató csak futás közben őrzi meg a programot. Magukat a válaszokat a kérdésmotor tárolja.';
$string['privacy:metadata:runner:code'] = 'A tanuló által írt program';
$string['privacy:metadata:runner:stdin'] = 'Egy teszt bemenete, vagy a tanuló által begépelt bemenet';
$string['privacy:metadata:runner:userid'] = 'A tanuló azonosítója egy aláírt tokenben a próbálkozás közbeni futtatáshoz, az egyidejűleg futtatott programok számának korlátozásához';
$string['randomallok'] = 'A mintamegoldás mind a(z) {$a} bemeneten hiba nélkül futott.';
$string['randomfailed'] = 'A mintamegoldás {$a} bemeneten hibázott (pirossal).';
$string['randomgeneratorfailed'] = 'A generátor hibázott: {$a}';
$string['randomnogenerator'] = 'Előbb írjon bemenetgenerátort Pythonban (fenti speciális mező).';
$string['rowsextra'] = 'Felesleges sorok ({$a})';
$string['rowsmissing'] = 'Hiányzó sorok ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Tesztek futtatása';
$string['sandboxfailed'] = 'A programot nem sikerült ellenőrizni a szerveren (Jobe). A tanárod fogja értékelni.';
$string['savefailing'] = 'Mentés akkor is, ha a megoldás megbukik a teszteken';
$string['showtests'] = 'Tesztek a próbálkozás során';
$string['showtests_desc'] = 'A tanulók beküldés előtt futtathatják a nem rejtett teszteket';
$string['solution'] = 'Megoldás';
$string['solution_help'] = 'A tanár programja. A kérdés mentésekor a rendszer lefuttatja a tesztek üres elvárt kimeneteinek kitöltéséhez; a tanulók az áttekintésben ezt látják helyes válaszként.';
$string['solutioncheck'] = 'Megoldás ellenőrzése';
$string['solutioncheck_help'] = 'A kérdés mentésekor a megoldás lefut a Jobe szerveren minden elvárt kimenettel rendelkező teszt bemenetével, és a kérdés csak akkor menthető, ha mindegyiken átmegy. Jelöld be ezt a négyzetet, ha mégis menteni szeretnéd, például miközben még a teszteket írod. Ha a Jobe nem elérhető, a kérdés ellenőrzés nélkül mentődik.';
$string['solutionfails'] = 'A megoldás megbukik ezen a teszten. Kimenete: {$a}';
$string['solutionis'] = 'Egy megoldás:';
$string['solutionnocompile'] = 'A megoldás nem fordul le: {$a}';
$string['suffix'] = 'Utána lévő kód';
$string['suffix_help'] = 'A tanuló programja után fűzött kód futtatáskor, például egy main függvény, amely meghívja a tanuló függvényét, vagy egy osztály vége. A tanulók nem látják a szerkesztőben.';
$string['suggestadd'] = 'A kiválasztottak hozzáadása tesztként';
$string['suggestadded'] = '{$a} teszt hozzáadva (rejtett, súly 1). Mentse a kérdést a megtartásukhoz.';
$string['suggestai'] = 'Határesetek javaslása (MI)';
$string['suggestfailed'] = 'Az MI-t nem sikerült megkérdezni: {$a}';
$string['suggesting'] = 'A mintamegoldás fut a bemeneteken…';
$string['suggestinput'] = 'Bemenet';
$string['suggestnoai'] = 'A portál MI-je itt nem használható.';
$string['suggestnone'] = 'Az MI nem adott használható bemenetet.';
$string['suggestnoroom'] = 'Nincs elég üres teszt: adjon hozzá alább még {$a} tesztet, és ismételje meg.';
$string['suggestnosolution'] = 'Előbb írja meg a mintamegoldást.';
$string['suggestoutput'] = 'A mintamegoldás kimenete';
$string['suggestpolicy'] = 'A használathoz fogadja el a portál MI-szabályzatát.';
$string['suggestrandom'] = 'Ellenőrzés véletlen bemenetekkel';
$string['suggestrunfailed'] = 'A mintamegoldás hibázott ezen a bemeneten:';
$string['template'] = 'Kezdőkód';
$string['template_help'] = 'A szerkesztőben a tanulók elé kerülő kezdőkód; üres is lehet. Kódkiegészítéshez írjon teljes programot, és tegye a {{BLANK}} jelet egyedül egy sorba mindenhová, ahová a tanulóknak írniuk kell; a többi zárolva van számukra.';
$string['test'] = 'Teszt';
$string['testarguments'] = 'Argumentumok';
$string['testcalln'] = '{no}. teszt: függvényhívás';
$string['testcalln_help'] = 'A válasz egy függvénye, az argumentumai és a várt eredmény, a kérdés nyelvén írva. Ezekből készül a tesztkód egy ellenőrzéssel (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), amely szerkeszthető. Ez a három mező nem kerül mentésre. Java, C# (<code>AssertEq</code>…), JavaScriptben és TypeScriptben a tesztkód ezeket használhatja: <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; a(z) <code>assertEq</code> érték szerint hasonlítja össze a tömböket és objektumokat.';
$string['testcode'] = 'Tesztkód';
$string['testcode_help'] = 'Ebben a tesztben futtatott kód, például a tanuló által írt függvény meghívása: <code>printf("%d\\n", sum(2, 3));</code> vagy <code>print(sum(2, 3))</code>. Üres is lehet.

* Ha a tanuló programja utáni kód tartalmazza a <code>{{TEST}}</code> jelölőt, például egy általad írt main függvényben, a tesztkód annak a helyére kerül.
* Ellenkező esetben egy main nélküli C vagy C++ program kap egyet: <code>int main(void) { test code return 0; }</code>.
* Más nyelvekben a tesztkód a program végéhez fűződik.
* JavaScript és TypeScript esetén a <code>request(</code> hívást tartalmazó tesztkód a program által indított HTTP-szervert teszteli, például <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (CodeLab runner szükséges).

A tesztnek bemenete is lehet. A tanulók látják a nem rejtett tesztek tesztkódját.';
$string['testcoden'] = '{no}. teszt: tesztkód';
$string['testexpected'] = 'Elvárt kimenet';
$string['testfailed'] = '{$a}. teszt: sikertelen';
$string['testfunction'] = 'Függvény';
$string['testgot'] = 'Kimenet';
$string['testhidden'] = 'Elrejtve a tanulók elől';
$string['testinputn'] = '{no}. teszt: bemenet';
$string['testoutexpected'] = 'A kimeneti fájl várt tartalma';
$string['testoutfile'] = 'Kimeneti fájl';
$string['testoutfile_help'] = 'Egy fájl neve, amelyet a programnak ki kell írnia, például <code>results.csv</code>. A teszt akkor sikeres, ha a kimenet és a fájl tartalma is a várt; mindkettőt ugyanúgy hasonlítja össze. Hagyja üresen a tartalmat, hogy a megoldásból vegye. CodeLab runner szükséges.';
$string['testpartial'] = '{$a->number}. teszt: {$a->percent}%-ban helyes';
$string['testpassed'] = '{$a}. teszt: sikeres';
$string['testresult'] = 'Várt eredmény';
$string['tests'] = 'Tesztek';
$string['tests_desc'] = 'Minden teszt bemenetet ad a programnak, és összehasonlítja a kimenetét az elvárt kimenettel. Hagyd üresen az elvárt kimenetet, hogy a megoldásból kerüljön kiszámításra. Tesztek nélkül a tanár értékeli a válaszokat.';
$string['testsetupn'] = 'A teszt adatai (SQL)';
$string['testsetupn_help'] = 'SQL, amely a válasz előtti rejtett kód után és maga a válasz előtt fut, például mintasorok INSERT, UPDATE vagy DELETE utasítása. Ha minden teszt más adatot kap, ugyanazt a lekérdezést több adatkészleten ellenőrzi, így az a válasz, amely csak lemásolja a várt sorokat, nem megy át. Jelölje be az SQL: csak a tesztkód kimenetét hasonlítsa össze beállítást, ha a válasz módosítja az adatbázist (INSERT, UPDATE, DELETE, CREATE TABLE): ekkor a tesztkód (például SELECT * FROM book ORDER BY id) mutatja az adatbázis állapotát, és csak annak kimenetét hasonlítja össze.';
$string['testsof'] = '{$a->passed} / {$a->total} teszt sikeres';
$string['teststatecheck'] = 'SQL: csak a tesztkód kimenetét hasonlítsa össze';
$string['teststdin'] = 'Bemenet';
$string['testsummary'] = 'Sikeres tesztek: {$a->passed} / {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Súly';
$string['timelimit'] = 'Időkorlát tesztenként (s)';
$string['timelimit_help'] = 'Hány másodpercig futhat egy teszt: a tovább futó teszt túl lassúként megbukik akkor is, ha a kimenete helyes. Üresen: nincs korlát. 0.1 és 30 között. Csak a CodeLab futtató jelenti, mennyi ideig futott egy teszt; Jobe esetén ez a mező nincs hatással, és a CPU-időkorlát az egyetlen korlát. Az időt a szerver méri, és beleszámít a nyelv indulási ideje is (Java és C# esetén körülbelül 0,3 másodperc), ezért hagyj ráhagyást a jó megoldás ideje fölött.';
$string['tolerance'] = 'Tűréshatár';
$string['tolerance_help'] = 'Számok összehasonlításához: két szám legnagyobb olyan eltérése, amely még egyenlőnek számít, abszolút értelemben vagy a nagyobb számhoz viszonyítva. 0.001 esetén 3.1416 megegyezik 3.1414-gyel, és 1000.4 megegyezik 1000-rel.';
$string['tooslow'] = 'Túl lassú: {$a->time} s, a korlát {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: a válasz az oldal (index.html); a kérdés CSS- és JS-fájljait a link és script elemek veszik át, vagy a végére kerülnek. Minden tesztkód egy JavaScript-állítás, amely az oldalon fut jsdomban, például expect($(\'h1\').textContent).toBe(\'Szia\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Segédfüggvények: $, $$, text, style, click, type, submit, wait, expect. A jsdomnak nincs elrendezése: méretek és helyzetek nem tesztelhetők. A Futtatás megmutatja az oldalt.';

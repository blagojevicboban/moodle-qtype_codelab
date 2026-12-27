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
 * Strings for component 'qtype_codelab', language 'sk' (Slovak).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Pridať ďalších {no} testov';
$string['aihints'] = 'Vysvetlenia AI';
$string['aihints_help'] = 'Keď správca zapne vysvetlenia chýb pomocou AI v CodeLab pre TinyMCE, žiaci dostanú pod správou prekladača alebo chybou svojho programu tlačidlo, ktoré požiada AI stránky o jej vysvetlenie. AI má pokyn nikdy nenapísať opravu. Bez tejto voľby sa tlačidlo v teste nikdy nezobrazí.';
$string['aihints_label'] = 'Žiaci môžu požiadať AI o vysvetlenie správy prekladača alebo chyby';
$string['answer'] = 'Program';
$string['answerlabel'] = 'Váš program ({$a})';
$string['assist'] = 'Pomoc pri písaní';
$string['badargs'] = 'Najviac 16 argumentov, po jednom na riadok, každý najviac 256 znakov; SQL ich nemá.';
$string['badlimit'] = 'Zadajte celé číslo od 1 do {$a} alebo nechajte prázdne pre predvolenú hodnotu.';
$string['badregex'] = 'Toto nie je platný regulárny výraz.';
$string['badtimelimit'] = 'Zadajte počet sekúnd od 0.1 do 30 alebo nechajte prázdne pre žiadny limit.';
$string['badtolerance'] = 'Zadajte číslo 0 alebo väčšie, napríklad 0.001.';
$string['blanks_changed'] = 'Zadaná časť programu nie je taká, aká bola.';
$string['blanks_instruction'] = 'Napíšte kód na prázdne miesta. Zvyšok programu je zadaný a nedá sa zmeniť.';
$string['blanks_misplaced'] = 'Napíšte {{BLANK}} samostatne na riadok. Nedá sa použiť spolu s hľadaním chyby.';
$string['blanks_solution'] = 'Riešenie musí byť celý počiatočný kód, s inými riadkami len na miestach {{BLANK}}.';
$string['blanks_unfilled'] = 'Napíšte kód na každé prázdne miesto programu.';
$string['bugline'] = 'Riadok s chybou';
$string['bugline_help'] = 'Číslo riadka šablóny (programu s chybou), na ktorom je chyba, počítané od 1. Študenti vyberajú tento riadok spomedzi riadkov šablóny.';
$string['bugsafe'] = 'Riadky, ktoré nie sú chyba';
$string['bugsafe_help'] = 'Riadky šablóny, ktoré určite nie sú chyba, napríklad 1-3, 7. Žiaci ich vidia zamknuté a nemôžu ich meniť, takže majú menej riadkov na podozrenie; riadok s chybou zostáva voľný. Nechajte prázdne, aby sa nič nezamklo.';
$string['bugsafebug'] = 'Riadok {$a} je riadok s chybou: nedá sa zamknúť.';
$string['bulkcheck'] = 'Skontrolovať riešenia CodeLab';
$string['bulkcheck_again'] = 'Skontrolovať znova';
$string['bulkcheck_bank'] = 'Banka otázok';
$string['bulkcheck_done'] = 'Skontrolované otázky: {$a->total}; {$a->ok} prejde všetkými svojimi testami, {$a->problems} potrebuje pozornosť.';
$string['bulkcheck_finished'] = 'Hotovo.';
$string['bulkcheck_intro'] = 'Riešenie každej z {$a} otázok CodeLab v bankách otázok tohto kurzu sa spustí na serveri Jobe na testoch svojej otázky, jedna po druhej. Otázky, ktorých riešenie neprejde, nepreloží sa alebo chýba, sú uvedené najprv. Výsledky už skontrolovaných riešení sa berú z vyrovnávacej pamäte.';
$string['bulkcheck_none'] = 'V bankách otázok tohto kurzu nie sú žiadne otázky CodeLab.';
$string['bulkcheck_progress'] = 'Kontrolujem {$a->done} z {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Výsledok';
$string['bulkcheck_start'] = 'Spustiť kontrolu';
$string['cachedef_orderchecks'] = 'Časy posledných kontrol poradia a výstupov, pre limit za minútu';
$string['cachedef_results'] = 'Výsledky testov odovzdaných programov';
$string['check_compile'] = 'Nedá sa preložiť';
$string['check_failed'] = 'Prejde {$a->passed} z {$a->total} testov';
$string['check_jobe'] = 'Jobe ho nemohol spustiť';
$string['check_nosolution'] = 'Bez riešenia';
$string['check_notests'] = 'Bez testov (hodnotí učiteľ)';
$string['check_ok'] = 'Prejde všetkými testami ({$a->total})';
$string['checker'] = 'Kontrolný skript';
$string['checker_empty'] = 'Napíšte kontrolný skript.';
$string['checker_error'] = 'Kontrolný skript nefunguje: {$a}';
$string['checker_help'] = 'Funkcia <code>check(stdin, actual, expected)</code>, ktorá dostane vstup testu, výstup programu a očakávaný výstup. Vracia True alebo False, číslo od 0 do 1 (časť bodov testu), alebo číslo a správu pre študenta. Skript beží na serveri po programe študenta, najviac 5 sekúnd pre všetky testy spolu. Študenti ho nikdy nevidia, iba jeho správy k testom, ktoré nie sú skryté. Keď skript zlyhá, odpoveď hodnotí učiteľ.';
$string['checker_language'] = 'Otázky SQL a HTML nemôžu používať kontrolný skript.';
$string['checker_limit'] = 'Príliš veľa kontrol výstupu za minútu. Chvíľu počkajte a skúste to znova.';
$string['checker_noresult'] = 'Skript skončil bez výsledku.';
$string['checker_unavailable'] = 'Výstupy sa teraz nepodarilo skontrolovať. Skúste to o chvíľu znova; vašu známku to nemení.';
$string['checkerlang'] = 'Jazyk kontrolného skriptu';
$string['checkfailed'] = 'Program sa nepodarilo skontrolovať na serveri (Jobe), preto sa tento pokus nepočíta. O chvíľu znova stlačte Skontrolovať.';
$string['checkorder'] = 'Skontrolovať poradie';
$string['classanalysis'] = 'Analýza';
$string['classanswers'] = 'Odpovede';
$string['classempty'] = 'Zatiaľ žiadne odpovede.';
$string['classemptyoutput'] = '(žiadny výstup)';
$string['classexportcsv'] = 'Exportovať CSV';
$string['classgrades'] = 'Hodnotenia (percentá)';
$string['classhidenames'] = 'Skryť mená';
$string['classmessages'] = 'Najčastejšie správy prekladača';
$string['classnotgraded'] = 'nehodnotené';
$string['classother'] = '{$a} odpovedí na iné verzie otázky sa neanalyzuje.';
$string['classpending'] = 'Kontroluje sa ešte {$a} odpovedí; analýza sa o chvíľu rozšíri.';
$string['classshownames'] = 'Zobraziť mená';
$string['classsimilar'] = 'Podobné odovzdania';
$string['classsimilarnote'] = 'Porovnané lokálne podľa štruktúry kódu (bez mien premenných, medzier, komentárov a počiatočného kódu); pred rozhodnutím si odpovede prezrite.';
$string['classsimilarpart'] = 'Riadky {$a->a} prvej a {$a->b} druhej ({$a->percent} %)';
$string['classstudent'] = 'Žiak {$a}';
$string['classsummary'] = 'Odpovede: {$a->answers} · nedajú sa preložiť: {$a->compile} · chyba v teste: {$a->runtime} · nad limitom času alebo pamäte: {$a->timelimit}';
$string['classtest'] = 'Test {$a->n}: prejde {$a->passed} z {$a->total}';
$string['classtesthidden'] = 'Test {$a->n} (skrytý): prejde {$a->passed} z {$a->total}';
$string['classunchecked'] = 'Server nemohol skontrolovať {$a} odpovedí.';
$string['classwork'] = 'Práca triedy';
$string['classwrong'] = 'Časté nesprávne výstupy:';
$string['codeheader'] = 'Kód';
$string['collapseall'] = 'Zbaliť všetko';
$string['compare'] = 'Porovnanie výstupu';
$string['compare_help'] = 'Ako sa výstup programu porovnáva s očakávaným výstupom každého testu.

* **Presne**: počíta sa každý znak.
* **Medzery na konci sa nepočítajú**: medzery na konci riadkov a prázdne riadky na konci sa vynechajú.
* **Riadky v ľubovoľnom poradí**: ako predchádzajúce, ale riadky môžu prísť v ľubovoľnom poradí, pre dopyty SQL bez ORDER BY.
* **Čísla s toleranciou**: výstupy sa porovnávajú slovo po slove a dve čísla sú rovnaké, keď sa nelíšia viac ako o toleranciu (absolútnu alebo relatívnu voči väčšiemu číslu). Medzery a zalomenia riadkov medzi slovami sa nepočítajú.
* **Regulárny výraz**: očakávaný výstup každého testu je regulárny výraz (PCRE), ktorý musí zodpovedať celému výstupu, napríklad <code>Sum: [0-9]+</code>. Prázdne očakávané výstupy sa doplnia z riešenia vzormi, ktoré zodpovedajú len tomuto výstupu.
* **Kontrolný skript**: váš skript určí, nakoľko je výstup správny, pre úlohy s viacerými správnymi výstupmi a pre časť bodov.';
$string['comparison_checker'] = 'Kontrolný skript';
$string['comparison_exact'] = 'Presne';
$string['comparison_numbers'] = 'Čísla s toleranciou';
$string['comparison_regex'] = 'Regulárny výraz';
$string['comparison_spaces'] = 'Medzery na konci sa nepočítajú';
$string['comparison_unordered'] = 'Riadky v ľubovoľnom poradí (riadky SQL)';
$string['compileerror'] = 'Program sa nedá preložiť:';
$string['cputime'] = 'Časový limit procesora (sekundy)';
$string['cputime_help'] = 'Najväčší čas procesora jedného spustenia testu pri hodnotení odpovede. Prázdne: nastavenie modulu editora CodeLab (5 sekúnd, ak nebolo zmenené). Najviac {$a} sekúnd (určuje správca). Spustiť a Spustiť testy v pokuse si ponechávajú nastavenie stránky.';
$string['distractors'] = 'Klamlivé riadky';
$string['distractors_help'] = 'Riadky, ktoré sa zamiešajú medzi riadky riešenia, ale nepatria doň, jeden na riadok (napríklad nesprávna podmienka alebo zbytočný riadok). Žiaci, ktorí ich použijú, neprejdú testami.';
$string['expandall'] = 'Rozbaliť všetko';
$string['failed'] = 'Neprešiel';
$string['findbug'] = 'Nájdi chybu';
$string['findbug_help'] = 'Šablóna je program s jednou chybou a riešenie je správny program. Študenti vyberú riadok s chybou a opravia program. Polovica bodov je za správny riadok, polovica za opravu, ktorá prejde testami. Testy musia oba programy rozlíšiť.';
$string['findbug_instruction'] = 'Tento program obsahuje jednu chybu. Vyberte riadok, na ktorom je, a potom program opravte v editore nižšie.';
$string['findbug_label'] = 'Študenti nájdu riadok s chybou a opravia ho';
$string['findbug_legend'] = 'Riadok s chybou';
$string['findbug_line'] = 'Riadok {$a}';
$string['findbug_lineright'] = 'Našli ste riadok s chybou.';
$string['findbug_linewrong'] = 'Chyba je na riadku {$a}.';
$string['findbug_noline'] = 'Vyberte riadok s chybou.';
$string['findbugbadline'] = 'Zadajte riadok šablóny od 1 do {$a}.';
$string['findbugbadlinesuggest'] = 'Zadajte riadok s chybou. Šablóna a riešenie sa líšia na riadku: {$a}.';
$string['findbugnosolution'] = 'Otázka „Nájdi chybu“ potrebuje ako riešenie správny program.';
$string['findbugnotemplate'] = 'Otázka „Nájdi chybu“ potrebuje šablónu: program s chybou.';
$string['findbugnotests'] = 'Otázka „Nájdi chybu“ potrebuje aspoň jeden test.';
$string['gaps'] = 'Medzery na doplnenie';
$string['gaps_help'] = 'Počet výrazov skrytých ako medzery v riadkoch Parsonsovej úlohy (0 iba zoraďovanie). Študenti ich dopĺňajú pri zoraďovaní riadkov.';
$string['gaps_none'] = '0 (iba zoraďovanie)';
$string['generator'] = 'Generátor vstupov (Python)';
$string['generator_help'] = 'Niekoľko riadkov Pythonu, ktoré vypíšu jeden náhodný vstup úlohy. Kontrola náhodnými vstupmi ho spustí 20-krát s iným semienkom, spustí vzorové riešenie na každom vstupe a ukáže vstupy, kde zlyhá. Generátor sa neukladá.';
$string['hiddensummary'] = 'Prejdené skryté testy: {$a->passed} z {$a->total}';
$string['history'] = 'História písania';
$string['history_help'] = 'Počas odpovedania sa snímky kódu ukladajú s pokusom: každých 25 sekúnd pri zmene, hneď po vložení viac ako 50 znakov naraz a pri každom Spustiť a Skontrolovať. V prehľade učitelia, ktorí vidia správy testu, dostanú časovú os s označenými veľkými vloženiami. Študenti sú o tom informovaní.';
$string['history_label'] = 'Zaznamenávať, ako vzniká odpoveď (časová os v prehľade)';
$string['historychecks'] = 'Kontroly';
$string['historycode'] = 'Kód vo vybranej snímke';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Použité rýchle opravy';
$string['historyinsert'] = 'Naraz vložených {$a} znakov';
$string['historyminutes'] = 'Minúty od prvej po poslednú snímku';
$string['historynotice'] = 'Spôsob písania tejto odpovede (snímky kódu) sa ukladá s pokusom pre vášho učiteľa.';
$string['historypasted'] = 'Časť odpovede vložená naraz';
$string['historypastes'] = 'Veľké vloženia';
$string['historypos'] = 'Snímka {$a->number} z {$a->total}, {$a->time} po prvej';
$string['historyruns'] = 'Spustenia';
$string['historysetting'] = 'História písania';
$string['historysetting_desc'] = 'Zaznamenávať, ako vznikajú odpovede v otázkach so zapnutou možnosťou. Vypnuté: na tejto stránke sa nič nezaznamenáva.';
$string['historyslider'] = 'Snímka';
$string['historytitle'] = 'Ako vznikla odpoveď (snímok: {$a})';
$string['historywarning'] = 'Viac ako polovica tejto odpovede bola vložená naraz.';
$string['httpneedsrunner'] = 'Test servera HTTP (request) je možný, len keď sa programy tohto jazyka hodnotia na CodeLab runneri.';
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
$string['lang_web'] = 'HTML / CSS / JS (tvrdenia)';
$string['language'] = 'Programovací jazyk';
$string['lockframe'] = 'Zobraziť kód pred a za';
$string['lockframe_help'] = 'Vypnuté (predvolené): kód pred a za odpoveďou je skrytý a pridáva sa pri spustení programu. Zapnuté: študenti ho vidia ako zamknuté riadky okolo miesta, kam píšu. Môžu ho čítať, ale nie meniť, a ako odpoveď sa ukladajú len ich riadky. Netýka sa SQL, úloh Parsonsova úloha, Nájdi chybu a otázok so súbormi.';
$string['lockframe_label'] = 'Študenti vidia kód pred a za, zamknutý';
$string['lockframe_locked'] = 'Táto časť programu je zamknutá.';
$string['maxcputime'] = 'Najväčší čas procesora otázky';
$string['maxcputime_desc'] = 'Otázky nemôžu od Jobe žiadať viac času procesora ako tento, v sekundách na spustenie.';
$string['maxmemory'] = 'Najväčšia pamäť otázky';
$string['maxmemory_desc'] = 'Otázky nemôžu od Jobe žiadať viac pamäte ako túto, v MB na spustenie.';
$string['memorylimit'] = 'Limit pamäte (MB)';
$string['memorylimit_help'] = 'Najväčšia pamäť jedného spustenia testu pri hodnotení odpovede. Prázdne: predvolená hodnota servera Jobe. Najviac {$a} MB (určuje správca). Jazyk, ktorý na štart potrebuje viac (JavaScript potrebuje 1000 MB), dostane, čo potrebuje. Na CodeLab runner tento limit neplatí pre Javu, C# a JavaScript: tam vždy dostanú haldu 256 MB.';
$string['noanswer'] = 'Najprv napíšte program.';
$string['noassist'] = 'Vypnúť dopĺňanie kódu a rady (na testy)';
$string['noexpected'] = 'Zadajte očakávaný výstup alebo riešenie, z ktorého sa vypočíta.';
$string['nopaste'] = 'Vkladanie';
$string['nopaste_help'] = 'Študenti nemôžu do editora vkladať ani presúvať text, musia program napísať. Písanie, vrátenie späť a presúvanie riadkov v editore fungujú ďalej. Odrádza to od kopírovania z iných stránok počas testu, ale nie je to záruka: študent, ktorý v prehliadači vypne skripty, môže text vložiť, preto to kombinujte so zostavou podobnosti v analýze triedy.';
$string['nopaste_label'] = 'Zablokovať vkladanie a presúvanie textu do editora';
$string['nopastenotice'] = 'Vkladanie je pri tejto otázke vypnuté. Napíšte svoj program.';
$string['notes_line'] = 'Riadok';
$string['notes_remove'] = 'Odstrániť';
$string['notes_save'] = 'Uložiť poznámku';
$string['notes_text'] = 'Poznámka (prázdna ju odstráni)';
$string['notes_title'] = 'Poznámky učiteľa pod riadkami odpovede';
$string['noteslimit'] = 'Táto odpoveď má príliš veľa poznámok.';
$string['ordercheck'] = 'Kontrola poradia';
$string['ordercheck_help'] = 'Žiaci môžu stlačiť Skontrolovať poradie a uvidia, koľko riadkov je na svojom mieste, nikdy ktoré. Riadok je na mieste, keď patrí do najdlhšej spoločnej postupnosti ich riadkov a riadkov riešenia (v Pythone aj s rovnakým odsadením); medzery sa nepočítajú a riadky-pasce nie sú nikdy na mieste. S časťou hodnotenia: odpoveď, ktorá neprejde testami, dostane až polovicu bodov za riadky na mieste. Plné hodnotenie stále určujú testy.';
$string['ordercheck_off'] = 'Nie';
$string['ordercheck_on'] = 'Áno';
$string['ordercheck_partial'] = 'Áno, s časťou hodnotenia za poradie';
$string['ordercheckfailed'] = 'Poradie sa nepodarilo skontrolovať.';
$string['orderchecklimit'] = 'Príliš veľa kontrol poradia za minútu. Chvíľu počkajte a skúste to znova.';
$string['orderresult'] = 'Riadky na svojom mieste: {$a->placed} z {$a->total}';
$string['outfilemissing'] = 'Program nezapísal súbor {$a}.';
$string['outfilename'] = 'Súbor {$a}';
$string['outfileneedsrunner'] = 'Výstupný súbor sa dá skontrolovať, len keď sa programy tohto jazyka hodnotia na CodeLab runneri (nie pre SQL a HTML).';
$string['params'] = 'Parametre';
$string['params_badline'] = 'Riadok {$a} nie je správny. Príklady: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Nechajte očakávaný výstup prázdny, aby sa vypočítal pre každý variant.';
$string['params_count'] = 'Počet variantov';
$string['params_help'] = 'Každý študent dostane iné hodnoty. Napíšte na každý riadok jeden parameter a vložte {{k}} do textu otázky, kódu a testov. Rozsah, zoznam hodnôt alebo hodnoty, ktoré patria k sebe: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Očakávané výstupy nechajte prázdne: riešenie ich vypočíta pre každý variant.';
$string['params_newvalues'] = 'Nové hodnoty';
$string['params_nooutput'] = 'očakávaný výstup sa nepodarilo vypočítať, preto otázka nie je uložená. {$a}';
$string['params_regrade'] = 'Nová verzia otázky nemá variant s hodnotami tohto pokusu.';
$string['params_toomany'] = 'Variantov: {$a->variants}, testov: {$a->tests}, to je {$a->runs} spustení riešenia, povolených je {$a->max}. Zvoľte menej variantov alebo testov.';
$string['params_undeclared'] = 'Tieto značky nie sú parametre a zostanú, ako sú:';
$string['params_unused'] = 'V otázke sa nepoužíva: {$a}';
$string['params_variant'] = 'Variant {$a->number} ({$a->values})';
$string['parsons'] = 'Parsonsova úloha';
$string['parsons_help'] = 'Žiaci program nepíšu: dostanú riadky riešenia zamiešané s klamlivými riadkami a usporiadajú ich (v Pythone aj so správnym odsadením). Program, ktorý zostavia, sa hodnotí testami ako zvyčajne.';
$string['parsons_label'] = 'Odpovedať usporiadaním riadkov riešenia';
$string['parsonsadd'] = 'Pridať do programu: {$a}';
$string['parsonsanswer'] = 'Váš program';
$string['parsonsdown'] = 'Posunúť nadol';
$string['parsonsgap'] = 'Medzera v riadku {$a}';
$string['parsonshint'] = 'Presuňte riadky do svojho programu v správnom poradí alebo kliknite na riadok, aby ste ho pridali na koniec. Niektoré riadky možno nie sú potrebné.';
$string['parsonsindent'] = 'Odsadiť';
$string['parsonsnosolution'] = 'Parsonsova úloha potrebuje riešenie: jeho riadky žiaci usporadúvajú.';
$string['parsonsoutdent'] = 'Zrušiť odsadenie';
$string['parsonspool'] = 'Riadky';
$string['parsonsprogram'] = 'Program zostavený z vašich riadkov (používajú ho Spustiť, Krok a testy):';
$string['parsonsremove'] = 'Späť medzi riadky';
$string['parsonsup'] = 'Posunúť nahor';
$string['partial'] = 'Čiastočne správne: {$a} %';
$string['passed'] = 'Prešiel';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Žiak píše program v editore kódu. S testami sa program spustí na serveri Jobe so vstupom každého testu a hodnotí sa podľa podielu testov so správnym výstupom. Bez testov ho hodnotí učiteľ.';
$string['pluginnameadding'] = 'Pridávanie otázky CodeLab';
$string['pluginnameediting'] = 'Úprava otázky CodeLab';
$string['pluginnamesummary'] = 'Žiak píše program v C, C++, Pythone, Jave alebo C#.';
$string['predict'] = 'Predpovedz výstup';
$string['predict_empty'] = 'Napíšte výstup pre každý vstup.';
$string['predict_help'] = 'Počiatočný kód je program. Študenti ho čítajú a píšu, čo vypíše pre vstup každého testu; pred dokončením ho nemôžu spustiť. Každý test sa počíta podľa svojej váhy a zobrazia sa všetky testy, aj skryté. Očakávané výstupy nechajte prázdne, aby sa prevzali z programu. V prehľade, kde sa zobrazuje správna odpoveď, môžu študenti program spustiť a prejsť ho krok za krokom.';
$string['predict_instruction'] = 'Prečítajte si program a napíšte, čo vypíše.';
$string['predict_label'] = 'Študenti čítajú program a píšu jeho výstup';
$string['predict_language'] = 'Predpovedz výstup nie je pre otázky SQL a HTML/CSS/JS.';
$string['predict_nooutput'] = 'Výstup sa nepodarilo prevziať z programu. Skontrolujte program a vstupy, alebo napíšte očakávané výstupy sami.';
$string['predict_noprogram'] = 'Napíšte program do poľa pre počiatočný kód.';
$string['predict_output'] = 'Čo program vypíše';
$string['predict_step'] = 'Spustite program alebo ho prejdite krok za krokom a uvidíte, ako k výstupu došiel.';
$string['predict_summary'] = 'Správne výstupy: {$a->passed} z {$a->total}';
$string['predict_yours'] = 'Váš výstup';
$string['prefix'] = 'Kód pred';
$string['prefix_help'] = 'Kód pridaný pred program žiaka pri spustení, napríklad riadky #include alebo začiatok triedy. Žiaci ho v editore nevidia.';
$string['privacy:metadata:history'] = 'Spôsob písania odpovede (snímky kódu s časmi) sa uchováva s pokusom v systéme otázok, ktorý ho exportuje a maže spolu s pokusom.';
$string['privacy:metadata:jobe'] = 'Odpovede sa posielajú na server Jobe nastavený správcom, aby sa spustili na testoch otázky. Samotné odpovede uchováva systém otázok.';
$string['privacy:metadata:jobe:code'] = 'Program, ktorý napísal žiak';
$string['privacy:metadata:jobe:stdin'] = 'Vstup testu';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Keď Python beží v prehliadači počas pokusu (Spustiť a Krok), prehliadač žiaka načíta Pyodide (interpret Pythonu) z adresy nastavenej správcom, predvolene z CDN jsDelivr. Neposiela sa žiadna odpoveď ani vstup.';
$string['privacy:metadata:pyodide:ipaddress'] = 'IP adresa prehliadača žiaka, ako pri každom sťahovaní';
$string['privacy:metadata:runner'] = 'Keď správca nastaví CodeLab runner (vlastný alebo hostovaný), odpovede sa posielajú tam, aby sa spustili na testoch otázky (SQL vždy, ostatné jazyky, keď je runner serverom na spúšťanie a hodnotenie), a Spustiť v pokuse tam spúšťa program, kým žiak píše vstup. Runner uchováva program len počas jeho behu. Samotné odpovede uchováva systém otázok.';
$string['privacy:metadata:runner:code'] = 'Program, ktorý napísal žiak';
$string['privacy:metadata:runner:stdin'] = 'Vstup testu alebo vstup, ktorý žiak píše';
$string['privacy:metadata:runner:userid'] = 'ID žiaka v podpísanom tokene pre Spustiť v pokuse, aby sa obmedzil počet programov, ktoré každý používateľ spúšťa súčasne';
$string['randomallok'] = 'Vzorové riešenie bežalo bez chýb na všetkých {$a} vstupoch.';
$string['randomfailed'] = 'Vzorové riešenie zlyhalo na {$a} vstupoch (červené).';
$string['randomgeneratorfailed'] = 'Generátor zlyhal: {$a}';
$string['randomnogenerator'] = 'Najprv napíšte generátor vstupov v Pythone (rozšírené pole vyššie).';
$string['rowsextra'] = 'Riadky navyše ({$a})';
$string['rowsmissing'] = 'Chýbajúce riadky ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Spustiť testy';
$string['sandboxfailed'] = 'Program sa nepodarilo skontrolovať na serveri (Jobe). Ohodnotí ho váš učiteľ.';
$string['savefailing'] = 'Uložiť, aj keď riešenie neprejde testami';
$string['showtests'] = 'Testy v pokuse';
$string['showtests_desc'] = 'Žiaci môžu pred odovzdaním spustiť testy, ktoré nie sú skryté';
$string['solution'] = 'Riešenie';
$string['solution_help'] = 'Program učiteľa. Prázdne očakávané výstupy testov sa doplnia jeho spustením pri uložení otázky; žiaci ho pri prezeraní vidia ako správnu odpoveď.';
$string['solutioncheck'] = 'Kontrola riešenia';
$string['solutioncheck_help'] = 'Pri uložení otázky sa riešenie spustí na Jobe so vstupom každého testu, ktorý má očakávaný výstup, a otázka sa uloží, len ak prejde všetkými. Začiarknite toto políčko, ak chcete aj tak uložiť, napríklad keď ešte píšete testy. Keď Jobe nie je dosiahnuteľný, otázka sa uloží bez kontroly.';
$string['solutionfails'] = 'Riešenie neprejde týmto testom. Jeho výstup: {$a}';
$string['solutionis'] = 'Riešenie:';
$string['solutionnocompile'] = 'Riešenie sa nedá preložiť: {$a}';
$string['suffix'] = 'Kód za';
$string['suffix_help'] = 'Kód pridaný za program žiaka pri spustení, napríklad funkcia main, ktorá volá funkciu žiaka, alebo koniec triedy. Žiaci ho v editore nevidia.';
$string['suggestadd'] = 'Pridať vybrané ako testy';
$string['suggestadded'] = 'Pridaných testov: {$a} (skryté, váha 1). Uložte otázku, aby ste ich zachovali.';
$string['suggestai'] = 'Navrhnúť hraničné prípady (AI)';
$string['suggestfailed'] = 'AI sa nedalo opýtať: {$a}';
$string['suggesting'] = 'Vzorové riešenie beží na vstupoch…';
$string['suggestinput'] = 'Vstup';
$string['suggestnoai'] = 'AI stránky sa tu nedá použiť.';
$string['suggestnone'] = 'AI nedala použiteľné vstupy.';
$string['suggestnoroom'] = 'Nie je dosť prázdnych testov: nižšie pridajte ďalších {$a} a zopakujte.';
$string['suggestnosolution'] = 'Najprv napíšte vzorové riešenie.';
$string['suggestoutput'] = 'Výstup vzorového riešenia';
$string['suggestpolicy'] = 'Prijmite pravidlá AI stránky, aby ste ju mohli použiť.';
$string['suggestrandom'] = 'Skontrolovať náhodnými vstupmi';
$string['suggestrunfailed'] = 'Vzorové riešenie zlyhalo na tomto vstupe:';
$string['template'] = 'Počiatočný kód';
$string['template_help'] = 'Kód, z ktorého žiaci začínajú v editore; môže byť prázdny. Na dopĺňanie kódu napíšte celý program a vložte {{BLANK}} samostatne na riadok všade, kde majú študenti písať; zvyšok je pre nich uzamknutý.';
$string['test'] = 'Test';
$string['testarguments'] = 'Argumenty';
$string['testcalln'] = 'Test {no}: volanie funkcie';
$string['testcalln_help'] = 'Funkcia z odpovede, jej argumenty a očakávaný výsledok, zapísané v jazyku otázky. Vytvoria z nich kód testu s jedným overením (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), ktorý možno upraviť. Tieto tri polia sa neukladajú. V Java, C# (<code>AssertEq</code>…), JavaScripte a TypeScripte môže kód testu používať <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> porovnáva polia a objekty podľa hodnoty.';
$string['testcode'] = 'Kód testu';
$string['testcode_help'] = 'Kód spustený v tomto teste, napríklad volanie funkcie, ktorú píše žiak: <code>printf("%d\\n", sum(2, 3));</code> alebo <code>print(sum(2, 3))</code>. Môže byť prázdny.

* Ak kód za programom žiaka obsahuje značku <code>{{TEST}}</code>, napríklad vo funkcii main, ktorú píšete vy, kód testu príde na jej miesto.
* Inak program v C alebo C++ bez funkcie main dostane jednu: <code>int main(void) { test code return 0; }</code>.
* V ostatných jazykoch sa kód testu pridá na koniec programu.
* V JavaScripte a TypeScripte kód testu, ktorý volá <code>request(</code>, testuje server HTTP spustený programom, napríklad <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (vyžaduje CodeLab runner).

Test môže mať aj vstup. Žiaci vidia kód testov, ktoré nie sú skryté.';
$string['testcoden'] = 'Test {no}: kód testu';
$string['testexpected'] = 'Očakávaný výstup';
$string['testfailed'] = 'Test {$a}: neprešiel';
$string['testfunction'] = 'Funkcia';
$string['testgot'] = 'Výstup';
$string['testhidden'] = 'Skryté pred žiakmi';
$string['testinputn'] = 'Test {no}: vstup';
$string['testoutexpected'] = 'Očakávaný obsah výstupného súboru';
$string['testoutfile'] = 'Výstupný súbor';
$string['testoutfile_help'] = 'Názov súboru, ktorý má program zapísať, napríklad <code>results.csv</code>. Test prejde, keď výstup aj obsah súboru zodpovedajú očakávaniu; porovnávajú sa rovnako. Obsah nechajte prázdny, aby sa prevzal z riešenia. Vyžaduje CodeLab runner.';
$string['testpartial'] = 'Test {$a->number}: správne {$a->percent} %';
$string['testpassed'] = 'Test {$a}: prešiel';
$string['testresult'] = 'Očakávaný výsledok';
$string['tests'] = 'Testy';
$string['tests_desc'] = 'Každý test dá programu vstup a porovná jeho výstup s očakávaným výstupom. Nechajte očakávaný výstup prázdny, aby sa vzal z riešenia. Bez testov odpovede hodnotí učiteľ.';
$string['testsetupn'] = 'Údaje pre tento test (SQL)';
$string['testsetupn_help'] = 'SQL, ktoré sa spustí po skrytom kóde pred odpoveďou a pred samotnou odpoveďou, napríklad INSERT, UPDATE alebo DELETE ukážkových riadkov. S inými údajmi v každom teste sa ten istý dopyt overí na viacerých súboroch údajov, takže odpoveď, ktorá len odpíše očakávané riadky, neprejde. Zaškrtnite SQL: porovnávať len výstup kódu testu, keď odpoveď mení databázu (INSERT, UPDATE, DELETE, CREATE TABLE): kód testu (napríklad SELECT * FROM book ORDER BY id) potom ukáže stav databázy a porovná sa len jeho výstup.';
$string['testsof'] = 'Prejdených {$a->passed} z {$a->total} testov';
$string['teststatecheck'] = 'SQL: porovnávať len výstup kódu testu';
$string['teststdin'] = 'Vstup';
$string['testsummary'] = 'Prejdené testy: {$a->passed} z {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Váha';
$string['timelimit'] = 'Časový limit na test (s)';
$string['timelimit_help'] = 'Koľko sekúnd smie trvať jeden test: test, ktorý trvá dlhšie, neprejde ako príliš pomalý, aj keď je jeho výstup správny. Prázdne: bez limitu. Od 0.1 do 30. Iba CodeLab runner hlási, ako dlho test trval; na Jobe toto pole nemá účinok a jediným limitom je čas procesora. Čas sa meria na serveri a zahŕňa spustenie jazyka (asi 0.3 sekundy pre Javu a C#), preto nechajte rezervu nad časom dobrého riešenia.';
$string['tolerance'] = 'Tolerancia';
$string['tolerance_help'] = 'Pri porovnávaní čísel: najväčší rozdiel dvoch čísel, ktorý sa ešte považuje za rovnosť, absolútny alebo relatívny voči väčšiemu číslu. Pri 0.001 zodpovedá 3.1416 číslu 3.1414 a 1000.4 číslu 1000.';
$string['tooslow'] = 'Príliš pomalé: {$a->time} s, limit je {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: odpoveďou je stránka (index.html); súbory CSS a JS otázky sa vložia cez prvky link a script alebo sa pridajú na koniec. Kód každého testu je tvrdenie JavaScript spustené na stránke v jsdom, napríklad expect($(\'h1\').textContent).toBe(\'Ahoj\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Pomocné funkcie: $, $$, text, style, click, type, submit, wait, expect. jsdom nemá rozloženie: veľkosti a polohy sa nedajú testovať. Spustiť ukáže stránku.';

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
 * Strings for component 'qtype_codelab', language 'cs' (Czech).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Přidat dalších {no} testů';
$string['aihints'] = 'Vysvětlení AI';
$string['aihints_help'] = 'Když správce zapne vysvětlení chyb pomocí AI v CodeLab pro TinyMCE, žáci dostanou pod zprávou překladače nebo chybou svého programu tlačítko, které požádá AI webu o její vysvětlení. AI má pokyn nikdy nenapsat opravu. Bez této volby se tlačítko v testu nikdy nezobrazí.';
$string['aihints_label'] = 'Žáci mohou požádat AI o vysvětlení zprávy překladače nebo chyby';
$string['answer'] = 'Program';
$string['answerlabel'] = 'Váš program ({$a})';
$string['assist'] = 'Nápověda při psaní';
$string['badargs'] = 'Nejvýše 16 argumentů, po jednom na řádek, každý nejvýše 256 znaků; SQL je nemá.';
$string['badlimit'] = 'Zadejte celé číslo od 1 do {$a} nebo nechte prázdné pro výchozí hodnotu.';
$string['badregex'] = 'Toto není platný regulární výraz.';
$string['badtimelimit'] = 'Zadejte počet sekund od 0.1 do 30 nebo nechte prázdné pro žádný limit.';
$string['badtolerance'] = 'Zadejte číslo 0 nebo větší, například 0.001.';
$string['blanks_changed'] = 'Zadaná část programu není taková, jaká byla.';
$string['blanks_instruction'] = 'Napište kód na prázdná místa. Zbytek programu je zadaný a nelze ho změnit.';
$string['blanks_misplaced'] = 'Napište {{BLANK}} samostatně na řádek. Nelze použít společně s hledáním chyby.';
$string['blanks_solution'] = 'Řešení musí být celý počáteční kód, s jinými řádky jen na místech {{BLANK}}.';
$string['blanks_unfilled'] = 'Napište kód na každé prázdné místo programu.';
$string['bugline'] = 'Řádek s chybou';
$string['bugline_help'] = 'Číslo řádku šablony (programu s chybou), na kterém je chyba, počítáno od 1. Studenti vybírají tento řádek z řádků šablony.';
$string['bugsafe'] = 'Řádky, které nejsou chyba';
$string['bugsafe_help'] = 'Řádky šablony, které určitě nejsou chyba, například 1-3, 7. Žáci je vidí zamčené a nemohou je měnit, takže mají méně řádků k podezření; řádek s chybou zůstává volný. Nechte prázdné, aby se nic nezamklo.';
$string['bugsafebug'] = 'Řádek {$a} je řádek s chybou: nelze jej zamknout.';
$string['bulkcheck'] = 'Zkontrolovat řešení CodeLab';
$string['bulkcheck_again'] = 'Zkontrolovat znovu';
$string['bulkcheck_bank'] = 'Banka úloh';
$string['bulkcheck_done'] = 'Zkontrolované úlohy: {$a->total}; {$a->ok} projde všemi svými testy, {$a->problems} vyžaduje pozornost.';
$string['bulkcheck_finished'] = 'Hotovo.';
$string['bulkcheck_intro'] = 'Řešení každé z {$a} úloh CodeLab v bankách úloh tohoto kurzu se spustí na serveru Jobe na testech své úlohy, jedno po druhém. Úlohy, jejichž řešení neprojde, nepřeloží se nebo chybí, jsou uvedeny nejdříve. Výsledky již zkontrolovaných řešení se berou z mezipaměti.';
$string['bulkcheck_none'] = 'V bankách úloh tohoto kurzu nejsou žádné úlohy CodeLab.';
$string['bulkcheck_progress'] = 'Kontroluji {$a->done} z {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Výsledek';
$string['bulkcheck_start'] = 'Spustit kontrolu';
$string['cachedef_orderchecks'] = 'Časy posledních kontrol pořadí a výstupů, pro limit za minutu';
$string['cachedef_results'] = 'Výsledky testů odevzdaných programů';
$string['check_compile'] = 'Nelze přeložit';
$string['check_failed'] = 'Projde {$a->passed} z {$a->total} testů';
$string['check_jobe'] = 'Jobe ho nemohl spustit';
$string['check_nosolution'] = 'Bez řešení';
$string['check_notests'] = 'Bez testů (hodnotí učitel)';
$string['check_ok'] = 'Projde všemi testy ({$a->total})';
$string['checker'] = 'Kontrolní skript';
$string['checker_empty'] = 'Napište kontrolní skript.';
$string['checker_error'] = 'Kontrolní skript nefunguje: {$a}';
$string['checker_help'] = 'Funkce <code>check(stdin, actual, expected)</code>, která dostane vstup testu, výstup programu a očekávaný výstup. Vrací True nebo False, číslo od 0 do 1 (část bodů testu), nebo číslo a zprávu pro studenta. Skript běží na serveru po programu studenta, nejvýše 5 sekund pro všechny testy dohromady. Studenti ho nikdy nevidí, jen jeho zprávy k testům, které nejsou skryté. Když skript selže, odpověď hodnotí učitel.';
$string['checker_language'] = 'Otázky SQL a HTML nemohou použít kontrolní skript.';
$string['checker_limit'] = 'Příliš mnoho kontrol výstupu za minutu. Chvíli počkejte a zkuste to znovu.';
$string['checker_noresult'] = 'Skript skončil bez výsledku.';
$string['checker_unavailable'] = 'Výstupy teď nebylo možné zkontrolovat. Zkuste to za chvíli znovu; vaši známku to nemění.';
$string['checkerlang'] = 'Jazyk kontrolního skriptu';
$string['checkfailed'] = 'Program se nepodařilo zkontrolovat na serveru (Jobe), proto se tento pokus nepočítá. Za chvíli znovu stiskněte Zkontrolovat.';
$string['checkorder'] = 'Zkontrolovat pořadí';
$string['classanalysis'] = 'Analýza';
$string['classanswers'] = 'Odpovědi';
$string['classempty'] = 'Zatím žádné odpovědi.';
$string['classemptyoutput'] = '(žádný výstup)';
$string['classexportcsv'] = 'Exportovat CSV';
$string['classgrades'] = 'Hodnocení (procenta)';
$string['classhidenames'] = 'Skrýt jména';
$string['classmessages'] = 'Nejčastější zprávy překladače';
$string['classnotgraded'] = 'nehodnoceno';
$string['classother'] = '{$a} odpovědí na jiné verze úlohy se neanalyzuje.';
$string['classpending'] = 'Kontroluje se ještě {$a} odpovědí; analýza se za chvíli rozšíří.';
$string['classshownames'] = 'Zobrazit jména';
$string['classsimilar'] = 'Podobná odevzdání';
$string['classsimilarnote'] = 'Porovnáno lokálně podle struktury kódu (bez názvů proměnných, mezer, komentářů a výchozího kódu); před rozhodnutím odpovědi zkontrolujte.';
$string['classsimilarpart'] = 'Řádky {$a->a} první a {$a->b} druhé ({$a->percent} %)';
$string['classstudent'] = 'Žák {$a}';
$string['classsummary'] = 'Odpovědi: {$a->answers} · nelze přeložit: {$a->compile} · chyba v testu: {$a->runtime} · nad limitem času nebo paměti: {$a->timelimit}';
$string['classtest'] = 'Test {$a->n}: projde {$a->passed} z {$a->total}';
$string['classtesthidden'] = 'Test {$a->n} (skrytý): projde {$a->passed} z {$a->total}';
$string['classunchecked'] = 'Server nemohl zkontrolovat {$a} odpovědí.';
$string['classwork'] = 'Práce třídy';
$string['classwrong'] = 'Časté nesprávné výstupy:';
$string['codeheader'] = 'Kód';
$string['collapseall'] = 'Sbalit vše';
$string['compare'] = 'Porovnání výstupu';
$string['compare_help'] = 'Jak se výstup programu porovnává s očekávaným výstupem každého testu.

* **Přesně**: počítá se každý znak.
* **Mezery na konci se nepočítají**: mezery na konci řádků a prázdné řádky na konci se vynechají.
* **Řádky v libovolném pořadí**: jako předchozí, ale řádky mohou přijít v libovolném pořadí, pro dotazy SQL bez ORDER BY.
* **Čísla s tolerancí**: výstupy se porovnávají slovo po slově a dvě čísla jsou stejná, když se neliší víc než o toleranci (absolutní nebo relativní vůči většímu číslu). Mezery a konce řádků mezi slovy se nepočítají.
* **Regulární výraz**: očekávaný výstup každého testu je regulární výraz (PCRE), který musí odpovídat celému výstupu, například <code>Sum: [0-9]+</code>. Prázdné očekávané výstupy se doplní z řešení vzory, které odpovídají jen tomuto výstupu.
* **Kontrolní skript**: váš skript určí, nakolik je výstup správný, pro úlohy s více správnými výstupy a pro část bodů.';
$string['comparison_checker'] = 'Kontrolní skript';
$string['comparison_exact'] = 'Přesně';
$string['comparison_numbers'] = 'Čísla s tolerancí';
$string['comparison_regex'] = 'Regulární výraz';
$string['comparison_spaces'] = 'Mezery na konci se nepočítají';
$string['comparison_unordered'] = 'Řádky v libovolném pořadí (řádky SQL)';
$string['compileerror'] = 'Program nelze přeložit:';
$string['cputime'] = 'Časový limit procesoru (sekundy)';
$string['cputime_help'] = 'Největší čas procesoru jednoho spuštění testu při hodnocení odpovědi. Prázdné: nastavení modulu editoru CodeLab (5 sekund, pokud nebylo změněno). Nejvýše {$a} sekund (určuje správce). Spustit a Spustit testy v pokusu si ponechávají nastavení webu.';
$string['distractors'] = 'Klamné řádky';
$string['distractors_help'] = 'Řádky, které se zamíchají mezi řádky řešení, ale nepatří do něj, jeden na řádek (například špatná podmínka nebo zbytečný řádek). Žáci, kteří je použijí, neprojdou testy.';
$string['expandall'] = 'Rozbalit vše';
$string['failed'] = 'Neprošel';
$string['findbug'] = 'Najdi chybu';
$string['findbug_help'] = 'Šablona je program s jednou chybou a řešení je správný program. Studenti vyberou řádek s chybou a opraví program. Polovina bodů je za správný řádek, polovina za opravu, která projde testy. Testy musí oba programy rozlišit.';
$string['findbug_instruction'] = 'Tento program obsahuje jednu chybu. Vyberte řádek, na kterém je, a pak program opravte v editoru níže.';
$string['findbug_label'] = 'Studenti najdou řádek s chybou a opraví ho';
$string['findbug_legend'] = 'Řádek s chybou';
$string['findbug_line'] = 'Řádek {$a}';
$string['findbug_lineright'] = 'Našli jste řádek s chybou.';
$string['findbug_linewrong'] = 'Chyba je na řádku {$a}.';
$string['findbug_noline'] = 'Vyberte řádek s chybou.';
$string['findbugbadline'] = 'Zadejte řádek šablony od 1 do {$a}.';
$string['findbugbadlinesuggest'] = 'Zadejte řádek s chybou. Šablona a řešení se liší na řádku: {$a}.';
$string['findbugnosolution'] = 'Otázka „Najdi chybu“ potřebuje jako řešení správný program.';
$string['findbugnotemplate'] = 'Otázka „Najdi chybu“ potřebuje šablonu: program s chybou.';
$string['findbugnotests'] = 'Otázka „Najdi chybu“ potřebuje alespoň jeden test.';
$string['gaps'] = 'Mezery k doplnění';
$string['gaps_help'] = 'Počet výrazů skrytých jako mezery v řádcích Parsonsovy úlohy (0 pouze řazení). Studenti je doplňují při řazení řádků.';
$string['gaps_none'] = '0 (pouze řazení)';
$string['generator'] = 'Generátor vstupů (Python)';
$string['generator_help'] = 'Několik řádků Pythonu, které vypíší jeden náhodný vstup úlohy. Zkontrolovat náhodnými vstupy ho spustí 20krát s jiným semínkem, spustí vzorové řešení na každém vstupu a ukáže vstupy, kde selže. Generátor se neukládá.';
$string['hiddensummary'] = 'Prošlé skryté testy: {$a->passed} z {$a->total}';
$string['history'] = 'Historie psaní';
$string['history_help'] = 'Během odpovídání se snímky kódu ukládají s pokusem: každých 25 sekund při změně, hned po vložení více než 50 znaků najednou a při každém Spustit a Zkontrolovat. V přehledu učitelé, kteří vidí sestavy testu, dostanou časovou osu s označenými velkými vloženími. Studenti jsou o tom informováni.';
$string['history_label'] = 'Zaznamenávat, jak vzniká odpověď (časová osa v přehledu)';
$string['historychecks'] = 'Kontroly';
$string['historycode'] = 'Kód ve vybraném snímku';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Použité rychlé opravy';
$string['historyinsert'] = 'Najednou vloženo {$a} znaků';
$string['historyminutes'] = 'Minuty od prvního do posledního snímku';
$string['historynotice'] = 'Způsob psaní této odpovědi (snímky kódu) se ukládá s pokusem pro vašeho učitele.';
$string['historypasted'] = 'Část odpovědi vložená najednou';
$string['historypastes'] = 'Velká vložení';
$string['historypos'] = 'Snímek {$a->number} z {$a->total}, {$a->time} po prvním';
$string['historyruns'] = 'Spuštění';
$string['historysetting'] = 'Historie psaní';
$string['historysetting_desc'] = 'Zaznamenávat, jak vznikají odpovědi v otázkách se zapnutou možností. Vypnuto: na tomto webu se nic nezaznamenává.';
$string['historyslider'] = 'Snímek';
$string['historytitle'] = 'Jak vznikla odpověď (snímků: {$a})';
$string['historywarning'] = 'Více než polovina této odpovědi byla vložena najednou.';
$string['httpneedsrunner'] = 'Test serveru HTTP (request) lze provést, jen když se programy tohoto jazyka hodnotí na CodeLab runneru.';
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
$string['lang_web'] = 'HTML / CSS / JS (tvrzení)';
$string['language'] = 'Programovací jazyk';
$string['lockframe'] = 'Zobrazit kód před a za';
$string['lockframe_help'] = 'Vypnuto (výchozí): kód před a za odpovědí je skrytý a přidává se při spuštění programu. Zapnuto: studenti ho vidí jako zamčené řádky kolem místa, kam píší. Mohou ho číst, ale ne měnit, a jako odpověď se ukládají jen jejich řádky. Netýká se SQL, úloh Parsonsova úloha, Najdi chybu a otázek se soubory.';
$string['lockframe_label'] = 'Studenti vidí kód před a za, zamčený';
$string['lockframe_locked'] = 'Tato část programu je zamčená.';
$string['maxcputime'] = 'Největší čas procesoru úlohy';
$string['maxcputime_desc'] = 'Úlohy nemohou od Jobe žádat víc času procesoru než tento, v sekundách na spuštění.';
$string['maxmemory'] = 'Největší paměť úlohy';
$string['maxmemory_desc'] = 'Úlohy nemohou od Jobe žádat víc paměti než tuto, v MB na spuštění.';
$string['memorylimit'] = 'Limit paměti (MB)';
$string['memorylimit_help'] = 'Největší paměť jednoho spuštění testu při hodnocení odpovědi. Prázdné: výchozí hodnota serveru Jobe. Nejvýše {$a} MB (určuje správce). Jazyk, který ke spuštění potřebuje víc (JavaScript potřebuje 1000 MB), dostane, co potřebuje. Na CodeLab runner tento limit neplatí pro Javu, C# a JavaScript: tam vždy dostanou haldu 256 MB.';
$string['noanswer'] = 'Nejprve napište program.';
$string['noassist'] = 'Vypnout doplňování kódu a rady (pro testy)';
$string['noexpected'] = 'Zadejte očekávaný výstup nebo řešení, ze kterého se vypočítá.';
$string['nopaste'] = 'Vkládání';
$string['nopaste_help'] = 'Studenti nemohou do editoru vkládat ani přetahovat text, musí program napsat. Psaní, zpět a přesouvání řádků v editoru fungují dál. Odrazuje to od kopírování z jiných stránek při testu, ale není to záruka: student, který v prohlížeči vypne skripty, může text vložit, proto to kombinujte se sestavou podobnosti v analýze třídy.';
$string['nopaste_label'] = 'Zablokovat vkládání a přetahování textu do editoru';
$string['nopastenotice'] = 'Vkládání je u této otázky vypnuto. Napište svůj program.';
$string['notes_line'] = 'Řádek';
$string['notes_remove'] = 'Odebrat';
$string['notes_save'] = 'Uložit poznámku';
$string['notes_text'] = 'Poznámka (prázdná ji odstraní)';
$string['notes_title'] = 'Poznámky učitele pod řádky odpovědi';
$string['noteslimit'] = 'Tato odpověď má příliš mnoho poznámek.';
$string['ordercheck'] = 'Kontrola pořadí';
$string['ordercheck_help'] = 'Žáci mohou stisknout Zkontrolovat pořadí a uvidí, kolik řádků je na svém místě, nikdy které. Řádek je na místě, když patří do nejdelší společné posloupnosti jejich řádků a řádků řešení (v Pythonu i se stejným odsazením); mezery se nepočítají a řádky-pasti nejsou nikdy na místě. S částí hodnocení: odpověď, která neprojde testy, dostane až polovinu bodů za řádky na místě. Plné hodnocení stále určují testy.';
$string['ordercheck_off'] = 'Ne';
$string['ordercheck_on'] = 'Ano';
$string['ordercheck_partial'] = 'Ano, s částí hodnocení za pořadí';
$string['ordercheckfailed'] = 'Pořadí se nepodařilo zkontrolovat.';
$string['orderchecklimit'] = 'Příliš mnoho kontrol pořadí za minutu. Chvíli počkejte a zkuste to znovu.';
$string['orderresult'] = 'Řádky na svém místě: {$a->placed} z {$a->total}';
$string['outfilemissing'] = 'Program nezapsal soubor {$a}.';
$string['outfilename'] = 'Soubor {$a}';
$string['outfileneedsrunner'] = 'Výstupní soubor lze zkontrolovat, jen když se programy tohoto jazyka hodnotí na CodeLab runneru (ne pro SQL a HTML).';
$string['params'] = 'Parametry';
$string['params_badline'] = 'Řádek {$a} není správně. Příklady: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Nechte očekávaný výstup prázdný, aby se spočítal pro každou variantu.';
$string['params_count'] = 'Počet variant';
$string['params_help'] = 'Každý student dostane jiné hodnoty. Napište na každý řádek jeden parametr a vložte {{k}} do textu úlohy, kódu a testů. Rozsah, seznam hodnot nebo hodnoty, které patří k sobě: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Očekávané výstupy nechte prázdné: řešení je spočítá pro každou variantu.';
$string['params_newvalues'] = 'Nové hodnoty';
$string['params_nooutput'] = 'očekávaný výstup se nepodařilo spočítat, proto úloha není uložena. {$a}';
$string['params_regrade'] = 'Nová verze úlohy nemá variantu s hodnotami tohoto pokusu.';
$string['params_toomany'] = 'Variant: {$a->variants}, testů: {$a->tests}, to je {$a->runs} spuštění řešení, povoleno je {$a->max}. Zvolte méně variant nebo testů.';
$string['params_undeclared'] = 'Tyto značky nejsou parametry a zůstanou, jak jsou:';
$string['params_unused'] = 'V úloze se nepoužívá: {$a}';
$string['params_variant'] = 'Varianta {$a->number} ({$a->values})';
$string['parsons'] = 'Parsonsova úloha';
$string['parsons_help'] = 'Žáci program nepíšou: dostanou řádky řešení zamíchané s klamnými řádky a seřadí je (v Pythonu také se správným odsazením). Program, který sestaví, se hodnotí testy jako obvykle.';
$string['parsons_label'] = 'Odpovídat seřazením řádků řešení';
$string['parsonsadd'] = 'Přidat do programu: {$a}';
$string['parsonsanswer'] = 'Váš program';
$string['parsonsdown'] = 'Posunout dolů';
$string['parsonsgap'] = 'Mezera na řádku {$a}';
$string['parsonshint'] = 'Přetáhněte řádky do svého programu ve správném pořadí nebo klikněte na řádek, abyste ho přidali na konec. Některé řádky možná nejsou potřeba.';
$string['parsonsindent'] = 'Odsadit';
$string['parsonsnosolution'] = 'Parsonsova úloha potřebuje řešení: jeho řádky žáci řadí.';
$string['parsonsoutdent'] = 'Zrušit odsazení';
$string['parsonspool'] = 'Řádky';
$string['parsonsprogram'] = 'Program sestavený z vašich řádků (používají ho Spustit, Krok a testy):';
$string['parsonsremove'] = 'Zpět mezi řádky';
$string['parsonsup'] = 'Posunout nahoru';
$string['partial'] = 'Částečně správně: {$a} %';
$string['passed'] = 'Prošel';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Žák píše program v editoru kódu. S testy se program spustí na serveru Jobe se vstupem každého testu a hodnotí se podle podílu testů se správným výstupem. Bez testů ho hodnotí učitel.';
$string['pluginnameadding'] = 'Přidávání úlohy CodeLab';
$string['pluginnameediting'] = 'Úprava úlohy CodeLab';
$string['pluginnamesummary'] = 'Žák píše program v C, C++, Pythonu, Javě nebo C#.';
$string['predict'] = 'Předpověz výstup';
$string['predict_empty'] = 'Napište výstup pro každý vstup.';
$string['predict_help'] = 'Počáteční kód je program. Studenti ho čtou a píší, co vypíše pro vstup každého testu; před dokončením ho nemohou spustit. Každý test se počítá podle své váhy a zobrazí se všechny testy, i skryté. Očekávané výstupy nechte prázdné, aby se převzaly z programu. V přehledu, kde se zobrazuje správná odpověď, mohou studenti program spustit a projít ho krok za krokem.';
$string['predict_instruction'] = 'Přečtěte si program a napište, co vypíše.';
$string['predict_label'] = 'Studenti čtou program a píší jeho výstup';
$string['predict_language'] = 'Předpověz výstup není pro otázky SQL a HTML/CSS/JS.';
$string['predict_nooutput'] = 'Výstup se nepodařilo převzít z programu. Zkontrolujte program a vstupy, nebo napište očekávané výstupy sami.';
$string['predict_noprogram'] = 'Napište program do pole pro počáteční kód.';
$string['predict_output'] = 'Co program vypíše';
$string['predict_step'] = 'Spusťte program nebo ho projděte krok za krokem a uvidíte, jak k výstupu došel.';
$string['predict_summary'] = 'Správné výstupy: {$a->passed} z {$a->total}';
$string['predict_yours'] = 'Váš výstup';
$string['prefix'] = 'Kód před';
$string['prefix_help'] = 'Kód přidaný před program žáka při spuštění, například řádky #include nebo začátek třídy. Žáci ho v editoru nevidí.';
$string['privacy:metadata:history'] = 'Způsob psaní odpovědi (snímky kódu s časy) se uchovává s pokusem v systému otázek, který ho exportuje a maže spolu s pokusem.';
$string['privacy:metadata:jobe'] = 'Odpovědi se posílají na server Jobe nastavený správcem, aby se spustily na testech úlohy. Samotné odpovědi uchovává systém úloh.';
$string['privacy:metadata:jobe:code'] = 'Program, který napsal žák';
$string['privacy:metadata:jobe:stdin'] = 'Vstup testu';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Když Python běží v prohlížeči během pokusu (Spustit a Krok), prohlížeč žáka načte Pyodide (interpret Pythonu) z adresy nastavené správcem, ve výchozím stavu z CDN jsDelivr. Neposílá se žádná odpověď ani vstup.';
$string['privacy:metadata:pyodide:ipaddress'] = 'IP adresa prohlížeče žáka, jako při každém stahování';
$string['privacy:metadata:runner'] = 'Když správce nastaví CodeLab runner (vlastní nebo hostovaný), odpovědi se posílají tam, aby se spustily na testech úlohy (SQL vždy, ostatní jazyky, když je runner serverem pro spouštění a hodnocení), a Spustit v pokusu tam spouští program, zatímco žák píše vstup. Runner uchovává program jen po dobu jeho běhu. Samotné odpovědi uchovává systém úloh.';
$string['privacy:metadata:runner:code'] = 'Program, který napsal žák';
$string['privacy:metadata:runner:stdin'] = 'Vstup testu nebo vstup, který žák píše';
$string['privacy:metadata:runner:userid'] = 'ID žáka v podepsaném tokenu pro Spustit v pokusu, aby se omezil počet programů, které každý uživatel spouští současně';
$string['randomallok'] = 'Vzorové řešení běželo bez chyb na všech {$a} vstupech.';
$string['randomfailed'] = 'Vzorové řešení selhalo na {$a} vstupech (červeně).';
$string['randomgeneratorfailed'] = 'Generátor selhal: {$a}';
$string['randomnogenerator'] = 'Nejprve napište generátor vstupů v Pythonu (rozšířené pole výše).';
$string['rowsextra'] = 'Řádky navíc ({$a})';
$string['rowsmissing'] = 'Chybějící řádky ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Spustit testy';
$string['sandboxfailed'] = 'Program se nepodařilo zkontrolovat na serveru (Jobe). Ohodnotí ho váš učitel.';
$string['savefailing'] = 'Uložit, i když řešení neprojde testy';
$string['showtests'] = 'Testy v pokusu';
$string['showtests_desc'] = 'Žáci mohou před odevzdáním spustit testy, které nejsou skryté';
$string['solution'] = 'Řešení';
$string['solution_help'] = 'Program učitele. Prázdné očekávané výstupy testů se doplní jeho spuštěním při uložení úlohy; žáci ho při prohlídce vidí jako správnou odpověď.';
$string['solutioncheck'] = 'Kontrola řešení';
$string['solutioncheck_help'] = 'Při uložení úlohy se řešení spustí na Jobe se vstupem každého testu, který má očekávaný výstup, a úloha se uloží, jen pokud projde všemi. Zaškrtněte toto políčko, chcete-li přesto uložit, například když ještě píšete testy. Když Jobe není dosažitelný, úloha se uloží bez kontroly.';
$string['solutionfails'] = 'Řešení tímto testem neprojde. Jeho výstup: {$a}';
$string['solutionis'] = 'Řešení:';
$string['solutionnocompile'] = 'Řešení nelze přeložit: {$a}';
$string['suffix'] = 'Kód za';
$string['suffix_help'] = 'Kód přidaný za program žáka při spuštění, například funkce main, která volá funkci žáka, nebo konec třídy. Žáci ho v editoru nevidí.';
$string['suggestadd'] = 'Přidat vybrané jako testy';
$string['suggestadded'] = 'Přidáno testů: {$a} (skryté, váha 1). Uložte otázku, abyste je zachovali.';
$string['suggestai'] = 'Navrhnout hraniční případy (AI)';
$string['suggestfailed'] = 'AI se nepodařilo zeptat: {$a}';
$string['suggesting'] = 'Vzorové řešení běží na vstupech…';
$string['suggestinput'] = 'Vstup';
$string['suggestnoai'] = 'AI webu zde nelze použít.';
$string['suggestnone'] = 'AI nedala použitelné vstupy.';
$string['suggestnoroom'] = 'Není dost prázdných testů: níže přidejte dalších {$a} a opakujte.';
$string['suggestnosolution'] = 'Nejprve napište vzorové řešení.';
$string['suggestoutput'] = 'Výstup vzorového řešení';
$string['suggestpolicy'] = 'Přijměte zásady AI webu, abyste ji mohli použít.';
$string['suggestrandom'] = 'Zkontrolovat náhodnými vstupy';
$string['suggestrunfailed'] = 'Vzorové řešení selhalo na tomto vstupu:';
$string['template'] = 'Počáteční kód';
$string['template_help'] = 'Kód, ze kterého žáci začínají v editoru; může být prázdný. Pro doplňování kódu napište celý program a vložte {{BLANK}} samostatně na řádek všude, kde mají studenti psát; zbytek je pro ně uzamčen.';
$string['test'] = 'Test';
$string['testarguments'] = 'Argumenty';
$string['testcalln'] = 'Test {no}: volání funkce';
$string['testcalln_help'] = 'Funkce z odpovědi, její argumenty a očekávaný výsledek, zapsané v jazyce otázky. Vytvoří z nich kód testu s jedním ověřením (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), který lze upravit. Tato tři pole se neukládají. V Java, C# (<code>AssertEq</code>…), JavaScriptu a TypeScriptu může kód testu používat <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> porovnává pole a objekty podle hodnoty.';
$string['testcode'] = 'Kód testu';
$string['testcode_help'] = 'Kód spuštěný v tomto testu, například volání funkce, kterou píše žák: <code>printf("%d\\n", sum(2, 3));</code> nebo <code>print(sum(2, 3))</code>. Může být prázdný.

* Pokud kód za programem žáka obsahuje značku <code>{{TEST}}</code>, například ve funkci main, kterou píšete vy, kód testu přijde na její místo.
* Jinak program v C nebo C++ bez funkce main dostane jednu: <code>int main(void) { test code return 0; }</code>.
* V ostatních jazycích se kód testu přidá na konec programu.
* V JavaScriptu a TypeScriptu kód testu, který volá <code>request(</code>, testuje server HTTP spuštěný programem, například <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (vyžaduje CodeLab runner).

Test může mít i vstup. Žáci vidí kód testů, které nejsou skryté.';
$string['testcoden'] = 'Test {no}: kód testu';
$string['testexpected'] = 'Očekávaný výstup';
$string['testfailed'] = 'Test {$a}: neprošel';
$string['testfunction'] = 'Funkce';
$string['testgot'] = 'Výstup';
$string['testhidden'] = 'Skryté před žáky';
$string['testinputn'] = 'Test {no}: vstup';
$string['testoutexpected'] = 'Očekávaný obsah výstupního souboru';
$string['testoutfile'] = 'Výstupní soubor';
$string['testoutfile_help'] = 'Název souboru, který má program zapsat, například <code>results.csv</code>. Test projde, když výstup i obsah souboru odpovídají očekávání; porovnávají se stejným způsobem. Obsah nechte prázdný, aby se převzal z řešení. Vyžaduje CodeLab runner.';
$string['testpartial'] = 'Test {$a->number}: správně {$a->percent} %';
$string['testpassed'] = 'Test {$a}: prošel';
$string['testresult'] = 'Očekávaný výsledek';
$string['tests'] = 'Testy';
$string['tests_desc'] = 'Každý test dá programu vstup a porovná jeho výstup s očekávaným výstupem. Nechte očekávaný výstup prázdný, aby se vzal z řešení. Bez testů odpovědi hodnotí učitel.';
$string['testsetupn'] = 'Data pro tento test (SQL)';
$string['testsetupn_help'] = 'SQL, které se spustí po skrytém kódu před odpovědí a před samotnou odpovědí, například INSERT, UPDATE nebo DELETE ukázkových řádků. S jinými daty v každém testu se stejný dotaz ověří na několika sadách dat, takže odpověď, která jen opíše očekávané řádky, neprojde. Zaškrtněte SQL: porovnávat jen výstup kódu testu, když odpověď mění databázi (INSERT, UPDATE, DELETE, CREATE TABLE): kód testu (například SELECT * FROM book ORDER BY id) pak ukáže stav databáze a porovná se jen jeho výstup.';
$string['testsof'] = 'Prošlo {$a->passed} z {$a->total} testů';
$string['teststatecheck'] = 'SQL: porovnávat jen výstup kódu testu';
$string['teststdin'] = 'Vstup';
$string['testsummary'] = 'Prošlé testy: {$a->passed} z {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Váha';
$string['timelimit'] = 'Časový limit na test (s)';
$string['timelimit_help'] = 'Kolik sekund smí trvat jeden test: test, který trvá déle, neprojde jako příliš pomalý, i když je jeho výstup správný. Prázdné: bez limitu. Od 0.1 do 30. Pouze CodeLab runner hlásí, jak dlouho test trval; na Jobe toto pole nemá účinek a jediným limitem je čas procesoru. Čas se měří na serveru a zahrnuje spuštění jazyka (asi 0.3 sekundy pro Javu a C#), proto nechte rezervu nad časem dobrého řešení.';
$string['tolerance'] = 'Tolerance';
$string['tolerance_help'] = 'Při porovnávání čísel: největší rozdíl dvou čísel, který se ještě považuje za rovnost, absolutní nebo relativní vůči většímu číslu. Při 0.001 odpovídá 3.1416 číslu 3.1414 a 1000.4 číslu 1000.';
$string['tooslow'] = 'Příliš pomalé: {$a->time} s, limit je {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: odpovědí je stránka (index.html); soubory CSS a JS otázky se vloží přes prvky link a script nebo se přidají na konec. Kód každého testu je tvrzení JavaScript spuštěné na stránce v jsdom, například expect($(\'h1\').textContent).toBe(\'Ahoj\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Pomocné funkce: $, $$, text, style, click, type, submit, wait, expect. jsdom nemá rozvržení: velikosti a polohy nelze testovat. Spustit ukáže stránku.';

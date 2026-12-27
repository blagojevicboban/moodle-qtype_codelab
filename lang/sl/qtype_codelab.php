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
 * Strings for component 'qtype_codelab', language 'sl' (Slovenian).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Dodaj še {no} preizkusov';
$string['aihints'] = 'Pojasnila UI';
$string['aihints_help'] = 'Ko skrbnik vklopi pojasnila napak z UI v CodeLab za TinyMCE, učenci pod sporočilom prevajalnika ali napako svojega programa dobijo gumb, ki prosi umetno inteligenco spletnega mesta, naj jo pojasni. Umetna inteligenca ima navodilo, naj nikoli ne napiše popravka. Brez te možnosti gumb v kvizu ni nikoli prikazan.';
$string['aihints_label'] = 'Učenci lahko prosijo umetno inteligenco, naj pojasni sporočilo prevajalnika ali napako';
$string['answer'] = 'Program';
$string['answerlabel'] = 'Vaš program ({$a})';
$string['assist'] = 'Pomoč pri pisanju';
$string['badargs'] = 'Največ 16 argumentov, po en v vrstici, vsak do 256 znakov; SQL jih nima.';
$string['badlimit'] = 'Vnesite celo število od 1 do {$a} ali pustite prazno za privzeto vrednost.';
$string['badregex'] = 'To ni veljaven regularni izraz.';
$string['badtimelimit'] = 'Vnesite število sekund od 0.1 do 30 ali pustite prazno za brez omejitve.';
$string['badtolerance'] = 'Vnesite število 0 ali več, na primer 0.001.';
$string['blanks_changed'] = 'Podani del programa ni tak, kot je bil.';
$string['blanks_instruction'] = 'Napiši kodo na prazna mesta. Preostali program je podan in ga ni mogoče spremeniti.';
$string['blanks_misplaced'] = 'Napišite {{BLANK}} samo v svojo vrstico. Ni ga mogoče uporabiti skupaj z iskanjem napake.';
$string['blanks_solution'] = 'Rešitev mora biti celotna začetna koda, z drugačnimi vrsticami samo na mestih {{BLANK}}.';
$string['blanks_unfilled'] = 'Napiši kodo na vsako prazno mesto v programu.';
$string['bugline'] = 'Vrstica z napako';
$string['bugline_help'] = 'Številka vrstice predloge (programa z napako), v kateri je napaka, šteto od 1. Študenti izberejo to vrstico med vrsticami predloge.';
$string['bugsafe'] = 'Vrstice, ki niso napaka';
$string['bugsafe_help'] = 'Vrstice predloge, ki zagotovo niso napaka, na primer 1-3, 7. Učenci jih vidijo zaklenjene in jih ne morejo spreminjati, zato imajo manj vrstic za sum; vrstica z napako ostane prosta. Pustite prazno, da se nič ne zaklene.';
$string['bugsafebug'] = 'Vrstica {$a} je vrstica z napako: ni je mogoče zakleniti.';
$string['bulkcheck'] = 'Preveri rešitve CodeLab';
$string['bulkcheck_again'] = 'Preveri znova';
$string['bulkcheck_bank'] = 'Banka vprašanj';
$string['bulkcheck_done'] = 'Preverjenih vprašanj: {$a->total}; {$a->ok} jih uspešno opravi vse svoje preizkuse, {$a->problems} potrebuje pozornost.';
$string['bulkcheck_finished'] = 'Končano.';
$string['bulkcheck_intro'] = 'Rešitev vsakega od {$a} vprašanj CodeLab v bankah vprašanj tega predmeta se izvede na strežniku Jobe na preizkusih svojega vprašanja, eno za drugim. Vprašanja, katerih rešitev ne uspe, se ne prevede ali manjka, so navedena najprej. Rezultati že preverjenih rešitev se vzamejo iz predpomnilnika.';
$string['bulkcheck_none'] = 'V bankah vprašanj tega predmeta ni vprašanj CodeLab.';
$string['bulkcheck_progress'] = 'Preverjam {$a->done} od {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Rezultat';
$string['bulkcheck_start'] = 'Začni preverjanje';
$string['cachedef_orderchecks'] = 'Časi zadnjih preverjanj vrstnega reda in izpisov, za omejitev na minuto';
$string['cachedef_results'] = 'Rezultati preizkusov oddanih programov';
$string['check_compile'] = 'Se ne prevede';
$string['check_failed'] = 'Uspešno opravi {$a->passed} od {$a->total} preizkusov';
$string['check_jobe'] = 'Jobe je ni mogel izvesti';
$string['check_nosolution'] = 'Ni rešitve';
$string['check_notests'] = 'Ni preizkusov (oceni učitelj)';
$string['check_ok'] = 'Uspešno opravi vse preizkuse ({$a->total})';
$string['checker'] = 'Skripta za preverjanje';
$string['checker_empty'] = 'Napišite skripto za preverjanje.';
$string['checker_error'] = 'Skripta za preverjanje ne deluje: {$a}';
$string['checker_help'] = 'Funkcija <code>check(stdin, actual, expected)</code>, ki dobi vhod testa, izpis programa in pričakovani izpis. Vrne True ali False, število od 0 do 1 (del točk testa) ali število in sporočilo za učenca. Skripta se izvede na strežniku po učenčevem programu, največ 5 sekund za vse teste skupaj. Učenci je nikoli ne vidijo, vidijo le njena sporočila za teste, ki niso skriti. Če skripta ne uspe, odgovor oceni učitelj.';
$string['checker_language'] = 'Vprašanja SQL in HTML ne morejo uporabljati skripte za preverjanje.';
$string['checker_limit'] = 'Preveč preverjanj izpisa v minuti. Malo počakajte in poskusite znova.';
$string['checker_noresult'] = 'Skripta se je končala brez rezultata.';
$string['checker_unavailable'] = 'Izpisov trenutno ni bilo mogoče preveriti. Poskusite znova čez trenutek; to ne spremeni vaše ocene.';
$string['checkerlang'] = 'Jezik skripte za preverjanje';
$string['checkfailed'] = 'Programa ni bilo mogoče preveriti na strežniku (Jobe), zato ta poskus ne šteje. Čez trenutek znova pritisnite Preveri.';
$string['checkorder'] = 'Preveri vrstni red';
$string['classanalysis'] = 'Analiza';
$string['classanswers'] = 'Odgovori';
$string['classempty'] = 'Še ni odgovorov.';
$string['classemptyoutput'] = '(ni izhoda)';
$string['classexportcsv'] = 'Izvozi CSV';
$string['classgrades'] = 'Ocene (odstotek)';
$string['classhidenames'] = 'Skrij imena';
$string['classmessages'] = 'Najpogostejša sporočila prevajalnika';
$string['classnotgraded'] = 'ni ocenjeno';
$string['classother'] = '{$a} odgovorov na druge različice vprašanja ni analiziranih.';
$string['classpending'] = 'Preverja se še {$a} odgovorov; analiza se bo čez trenutek razširila.';
$string['classshownames'] = 'Prikaži imena';
$string['classsimilar'] = 'Podobne oddaje';
$string['classsimilarnote'] = 'Primerjano lokalno po strukturi kode (brez imen spremenljivk, presledkov, komentarjev in začetne kode); pred odločitvijo preglejte odgovore.';
$string['classsimilarpart'] = 'Vrstice {$a->a} prvega in {$a->b} drugega ({$a->percent} %)';
$string['classstudent'] = 'Učenec {$a}';
$string['classsummary'] = 'Odgovori: {$a->answers} · se ne prevedejo: {$a->compile} · napaka v preizkusu: {$a->runtime} · nad omejitvijo časa ali pomnilnika: {$a->timelimit}';
$string['classtest'] = 'Preizkus {$a->n}: uspešnih {$a->passed} od {$a->total}';
$string['classtesthidden'] = 'Preizkus {$a->n} (skrit): uspešnih {$a->passed} od {$a->total}';
$string['classunchecked'] = 'Strežnik ni mogel preveriti {$a} odgovorov.';
$string['classwork'] = 'Delo razreda';
$string['classwrong'] = 'Pogosti napačni izhodi:';
$string['codeheader'] = 'Koda';
$string['collapseall'] = 'Strni vse';
$string['compare'] = 'Primerjava izhoda';
$string['compare_help'] = 'Kako se izhod programa primerja s pričakovanim izhodom vsakega preizkusa.

* **Natančno**: šteje vsak znak.
* **Presledki na koncu ne štejejo**: presledki na koncu vrstic in prazne vrstice na koncu se izpustijo.
* **Vrstice v poljubnem vrstnem redu**: kot prejšnje, vendar so vrstice lahko v poljubnem vrstnem redu, za poizvedbe SQL brez ORDER BY.
* **Števila s toleranco**: izhodi se primerjajo besedo za besedo, dve števili pa sta enaki, ko se razlikujeta največ za toleranco (absolutno ali relativno glede na večje število). Presledki in prelomi vrstic med besedami ne štejejo.
* **Regularni izraz**: pričakovani izhod vsakega preizkusa je regularni izraz (PCRE), ki se mora ujemati s celotnim izhodom, na primer <code>Sum: [0-9]+</code>. Prazni pričakovani izhodi se iz rešitve zapolnijo z vzorci, ki se ujemajo samo s tem izhodom.
* **Skripta za preverjanje**: vaša skripta pove, koliko je izpis pravilen, za naloge z več pravilnimi izpisi in za del točk.';
$string['comparison_checker'] = 'Skripta za preverjanje';
$string['comparison_exact'] = 'Natančno';
$string['comparison_numbers'] = 'Števila s toleranco';
$string['comparison_regex'] = 'Regularni izraz';
$string['comparison_spaces'] = 'Presledki na koncu ne štejejo';
$string['comparison_unordered'] = 'Vrstice v poljubnem vrstnem redu (vrstice SQL)';
$string['compileerror'] = 'Program se ne prevede:';
$string['cputime'] = 'Časovna omejitev procesorja (sekunde)';
$string['cputime_help'] = 'Največji procesorski čas enega izvajanja preizkusa pri ocenjevanju odgovora. Prazno: nastavitev vtičnika urejevalnika CodeLab (5 sekund, če ni spremenjeno). Največ {$a} sekund (določi skrbnik). Zaženi in Zaženi preizkuse v poskusu ohranita nastavitev spletnega mesta.';
$string['distractors'] = 'Zavajajoče vrstice';
$string['distractors_help'] = 'Vrstice, ki so pomešane med vrstice rešitve, vendar ne spadajo vanjo, ena na vrstico (na primer napačen pogoj ali nepotrebna vrstica). Učenci, ki jih uporabijo, ne opravijo preizkusov.';
$string['expandall'] = 'Razširi vse';
$string['failed'] = 'Neuspešno';
$string['findbug'] = 'Poišči napako';
$string['findbug_help'] = 'Predloga je program z eno napako, rešitev pa je pravilen program. Študenti izberejo vrstico z napako in popravijo program. Polovica ocene je za pravo vrstico, polovica za popravek, ki opravi teste. Testi morajo ločiti med programoma.';
$string['findbug_instruction'] = 'Ta program ima eno napako. Izberite vrstico, v kateri je, nato popravite program v spodnjem urejevalniku.';
$string['findbug_label'] = 'Študenti poiščejo vrstico z napako in jo popravijo';
$string['findbug_legend'] = 'Vrstica z napako';
$string['findbug_line'] = 'Vrstica {$a}';
$string['findbug_lineright'] = 'Našli ste vrstico z napako.';
$string['findbug_linewrong'] = 'Napaka je v vrstici {$a}.';
$string['findbug_noline'] = 'Izberite vrstico z napako.';
$string['findbugbadline'] = 'Vnesite vrstico predloge od 1 do {$a}.';
$string['findbugbadlinesuggest'] = 'Vnesite vrstico z napako. Predloga in rešitev se razlikujeta v vrstici: {$a}.';
$string['findbugnosolution'] = 'Vprašanje »Poišči napako« potrebuje pravilen program kot rešitev.';
$string['findbugnotemplate'] = 'Vprašanje »Poišči napako« potrebuje predlogo: program z napako.';
$string['findbugnotests'] = 'Vprašanje »Poišči napako« potrebuje vsaj en test.';
$string['gaps'] = 'Praznine za dopolnjevanje';
$string['gaps_help'] = 'Število izrazov, skritih kot praznine v vrsticah Parsonsove naloge (0 samo za razvrščanje). Dijaki jih dopolnijo med razvrščanjem vrstic.';
$string['gaps_none'] = '0 (samo razvrščanje)';
$string['generator'] = 'Generator vhodov (Python)';
$string['generator_help'] = 'Nekaj vrstic Pythona, ki izpišejo en naključen vhod naloge. Preveri z naključnimi vhodi ga zažene 20-krat z drugim semenom, zažene vzorčno rešitev na vsakem vhodu in pokaže vhode, kjer pade. Generator se ne shrani.';
$string['hiddensummary'] = 'Uspešni skriti preizkusi: {$a->passed} od {$a->total}';
$string['history'] = 'Zgodovina pisanja';
$string['history_help'] = 'Med odgovarjanjem se posnetki kode shranjujejo s poskusom: vsakih 25 sekund ob spremembi, takoj ob vstavitvi več kot 50 znakov naenkrat ter ob vsakem Zaženi in Preveri. V pregledu učitelji, ki vidijo poročila kviza, dobijo časovnico z označenimi velikimi vstavki. Učenci so o tem obveščeni.';
$string['history_label'] = 'Beleži, kako nastaja odgovor (časovnica v pregledu)';
$string['historychecks'] = 'Preverjanja';
$string['historycode'] = 'Koda v izbranem posnetku';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Uporabljeni hitri popravki';
$string['historyinsert'] = 'Naenkrat vstavljenih {$a} znakov';
$string['historyminutes'] = 'Minute od prvega do zadnjega posnetka';
$string['historynotice'] = 'Način pisanja tega odgovora (posnetki kode) se shrani s poskusom za vašega učitelja.';
$string['historypasted'] = 'Delež odgovora, vstavljen naenkrat';
$string['historypastes'] = 'Veliki vstavki';
$string['historypos'] = 'Posnetek {$a->number} od {$a->total}, {$a->time} po prvem';
$string['historyruns'] = 'Zagoni';
$string['historysetting'] = 'Zgodovina pisanja';
$string['historysetting_desc'] = 'Beleži, kako nastajajo odgovori pri vprašanjih z vključeno možnostjo. Izklopljeno: na tej strani se ne beleži nič.';
$string['historyslider'] = 'Posnetek';
$string['historytitle'] = 'Kako je nastal odgovor (posnetkov: {$a})';
$string['historywarning'] = 'Več kot polovica tega odgovora je bila vstavljena naenkrat.';
$string['httpneedsrunner'] = 'Preizkus strežnika HTTP (request) je mogoč le, ko se programi tega jezika ocenjujejo na CodeLab runnerju.';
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
$string['lang_web'] = 'HTML / CSS / JS (trditve)';
$string['language'] = 'Programski jezik';
$string['lockframe'] = 'Prikaži kodo pred in po';
$string['lockframe_help'] = 'Izklopljeno (privzeto): koda pred odgovorom in po njem je skrita in se doda ob zagonu programa. Vklopljeno: učenci jo vidijo kot zaklenjene vrstice okoli mesta, kamor pišejo. Lahko jo berejo, ne pa spreminjajo, kot odgovor pa se shranijo samo njihove vrstice. Ne velja za SQL, naloge Parsonsova naloga, Poišči napako in vprašanja z datotekami.';
$string['lockframe_label'] = 'Učenci vidijo kodo pred in po, zaklenjeno';
$string['lockframe_locked'] = 'Ta del programa je zaklenjen.';
$string['maxcputime'] = 'Največji procesorski čas vprašanja';
$string['maxcputime_desc'] = 'Vprašanja od Jobe ne morejo zahtevati več procesorskega časa od tega, v sekundah na izvajanje.';
$string['maxmemory'] = 'Največji pomnilnik vprašanja';
$string['maxmemory_desc'] = 'Vprašanja od Jobe ne morejo zahtevati več pomnilnika od tega, v MB na izvajanje.';
$string['memorylimit'] = 'Omejitev pomnilnika (MB)';
$string['memorylimit_help'] = 'Največji pomnilnik enega izvajanja preizkusa pri ocenjevanju odgovora. Prazno: privzeta vrednost strežnika Jobe. Največ {$a} MB (določi skrbnik). Jezik, ki za zagon potrebuje več (JavaScript potrebuje 1000 MB), dobi, kar potrebuje. Na CodeLab runner ta omejitev ne velja za Javo, C# in JavaScript: tam vedno dobijo kopico 256 MB.';
$string['noanswer'] = 'Najprej napišite program.';
$string['noassist'] = 'Izklopi dokončevanje kode in namige (za preverjanja)';
$string['noexpected'] = 'Vnesite pričakovani izhod ali rešitev, iz katere se izračuna.';
$string['nopaste'] = 'Lepljenje';
$string['nopaste_help'] = 'Učenci ne morejo prilepiti ali spustiti besedila v urejevalnik, zato morajo program natipkati. Tipkanje, razveljavitev in premikanje vrstic v urejevalniku še vedno delujejo. To odvrača od kopiranja z drugih strani med preizkusom, a ni zagotovilo: učenec, ki v brskalniku izklopi skripte, lahko še vedno prilepi besedilo, zato ga združite s poročilom o podobnosti v analizi razreda.';
$string['nopaste_label'] = 'Blokiraj lepljenje in spuščanje besedila v urejevalnik';
$string['nopastenotice'] = 'Lepljenje je za to vprašanje izklopljeno. Natipkajte svoj program.';
$string['notes_line'] = 'Vrstica';
$string['notes_remove'] = 'Odstrani';
$string['notes_save'] = 'Shrani opombo';
$string['notes_text'] = 'Opomba (prazna jo odstrani)';
$string['notes_title'] = 'Opombe učitelja pod vrsticami odgovora';
$string['noteslimit'] = 'Ta odgovor ima preveč opomb.';
$string['ordercheck'] = 'Preverjanje vrstnega reda';
$string['ordercheck_help'] = 'Učenci lahko pritisnejo Preveri vrstni red, da vidijo, koliko vrstic je na svojem mestu, nikoli katere. Vrstica je na mestu, ko spada v najdaljše skupno zaporedje njihovih vrstic in vrstic rešitve (v Pythonu tudi z enakim zamikom); presledki ne štejejo, vrstice-pasti pa niso nikoli na mestu. Z delom ocene: odgovor, ki ne prestane testov, dobi do polovice ocene za vrstice na mestu. Polno oceno še vedno določajo testi.';
$string['ordercheck_off'] = 'Ne';
$string['ordercheck_on'] = 'Da';
$string['ordercheck_partial'] = 'Da, z delom ocene za vrstni red';
$string['ordercheckfailed'] = 'Vrstnega reda ni bilo mogoče preveriti.';
$string['orderchecklimit'] = 'Preveč preverjanj vrstnega reda na minuto. Počakajte malo in poskusite znova.';
$string['orderresult'] = 'Vrstic na svojem mestu: {$a->placed} od {$a->total}';
$string['outfilemissing'] = 'Program ni zapisal datoteke {$a}.';
$string['outfilename'] = 'Datoteka {$a}';
$string['outfileneedsrunner'] = 'Izhodno datoteko je mogoče preveriti le, ko se programi tega jezika ocenjujejo na CodeLab runnerju (ne za SQL in HTML).';
$string['params'] = 'Parametri';
$string['params_badline'] = 'Vrstica {$a} ni pravilna. Primeri: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Pustite pričakovani izpis prazen, da se izračuna za vsako različico.';
$string['params_count'] = 'Število različic';
$string['params_help'] = 'Vsak učenec dobi druge vrednosti. Vsak parameter napišite v svojo vrstico in vstavite {{k}} v besedilo vprašanja, kodo in teste. Obseg, seznam vrednosti ali vrednosti, ki spadajo skupaj: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Pričakovane izpise pustite prazne: rešitev jih izračuna za vsako različico.';
$string['params_newvalues'] = 'Nove vrednosti';
$string['params_nooutput'] = 'pričakovanega izpisa ni bilo mogoče izračunati, zato vprašanje ni shranjeno. {$a}';
$string['params_regrade'] = 'Nova verzija vprašanja nima različice z vrednostmi tega poskusa.';
$string['params_toomany'] = 'Različic: {$a->variants}, testov: {$a->tests}, kar je {$a->runs} zagonov rešitve, dovoljenih pa je {$a->max}. Izberite manj različic ali testov.';
$string['params_undeclared'] = 'Te oznake niso parametri in ostanejo, kot so:';
$string['params_unused'] = 'Ni uporabljeno v vprašanju: {$a}';
$string['params_variant'] = 'Različica {$a->number} ({$a->values})';
$string['parsons'] = 'Parsonsova naloga';
$string['parsons_help'] = 'Učenci ne pišejo programa: dobijo vrstice rešitve, premešane z zavajajočimi vrsticami, in jih razvrstijo (v Pythonu tudi s pravilnim zamikom). Program, ki ga sestavijo, se kot običajno oceni s preizkusi.';
$string['parsons_label'] = 'Odgovor z razvrščanjem vrstic rešitve';
$string['parsonsadd'] = 'Dodaj v program: {$a}';
$string['parsonsanswer'] = 'Vaš program';
$string['parsonsdown'] = 'Premakni navzdol';
$string['parsonsgap'] = 'Praznina v vrstici {$a}';
$string['parsonshint'] = 'Povlecite vrstice v svoj program v pravilnem vrstnem redu ali kliknite vrstico, da jo dodate na konec. Nekatere vrstice morda niso potrebne.';
$string['parsonsindent'] = 'Zamakni';
$string['parsonsnosolution'] = 'Parsonsova naloga potrebuje rešitev: njene vrstice učenci razvrščajo.';
$string['parsonsoutdent'] = 'Odmakni';
$string['parsonspool'] = 'Vrstice';
$string['parsonsprogram'] = 'Program iz vaših vrstic (uporabljajo ga Zaženi, Korak in preizkusi):';
$string['parsonsremove'] = 'Nazaj med vrstice';
$string['parsonsup'] = 'Premakni navzgor';
$string['partial'] = 'Delno pravilno: {$a} %';
$string['passed'] = 'Uspešno';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Učenec napiše program v urejevalniku kode. S preizkusi se program izvede na strežniku Jobe z vhodom vsakega preizkusa in oceni glede na delež preizkusov s pravilnim izhodom. Brez preizkusov ga oceni učitelj.';
$string['pluginnameadding'] = 'Dodajanje vprašanja CodeLab';
$string['pluginnameediting'] = 'Urejanje vprašanja CodeLab';
$string['pluginnamesummary'] = 'Učenec napiše program v C, C++, Pythonu, Javi ali C#.';
$string['predict'] = 'Napovej izpis';
$string['predict_empty'] = 'Napiši izpis za vsak vhod.';
$string['predict_help'] = 'Začetna koda je program. Dijaki ga berejo in napišejo, kaj izpiše za vhod vsakega testa; pred koncem ga ne morejo zagnati. Vsak test šteje po svoji teži, prikazani pa so vsi testi, tudi skriti. Pričakovane izpise pustite prazne, da se vzamejo iz programa. V pregledu, kjer je prikazan pravilni odgovor, lahko dijaki program zaženejo in gredo skozenj korak za korakom.';
$string['predict_instruction'] = 'Preberi program in napiši, kaj izpiše.';
$string['predict_label'] = 'Dijaki berejo program in napišejo njegov izpis';
$string['predict_language'] = 'Napovej izpis ni za vprašanja SQL in HTML/CSS/JS.';
$string['predict_nooutput'] = 'Izpisa ni bilo mogoče vzeti iz programa. Preverite program in vhode ali sami napišite pričakovane izpise.';
$string['predict_noprogram'] = 'Napišite program v polje za začetno kodo.';
$string['predict_output'] = 'Kaj program izpiše';
$string['predict_step'] = 'Zaženi program ali pojdi skozenj korak za korakom, da vidiš, kako je prišel do izpisa.';
$string['predict_summary'] = 'Pravilni izpisi: {$a->passed} od {$a->total}';
$string['predict_yours'] = 'Tvoj izpis';
$string['prefix'] = 'Koda pred';
$string['prefix_help'] = 'Koda, ki se pri izvajanju doda pred učenčev program, na primer vrstice #include ali začetek razreda. Učenci je v urejevalniku ne vidijo.';
$string['privacy:metadata:history'] = 'Način pisanja odgovora (posnetki kode s časi) se hrani s poskusom vprašanja v pogonu vprašanj, ki ga izvozi in izbriše skupaj s poskusom.';
$string['privacy:metadata:jobe'] = 'Odgovori se pošljejo strežniku Jobe, ki ga je nastavil skrbnik, da se izvedejo na preizkusih vprašanja. Same odgovore hrani pogon vprašanj.';
$string['privacy:metadata:jobe:code'] = 'Program, ki ga je napisal učenec';
$string['privacy:metadata:jobe:stdin'] = 'Vhod preizkusa';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Ko se Python v poskusu izvaja v brskalniku (Zaženi in Korak), učenčev brskalnik naloži Pyodide (tolmač Python) z naslova, ki ga je nastavil skrbnik, privzeto z CDN jsDelivr. Ne pošlje se noben odgovor ali vhod.';
$string['privacy:metadata:pyodide:ipaddress'] = 'Naslov IP učenčevega brskalnika, kot pri vsakem prenosu';
$string['privacy:metadata:runner'] = 'Ko skrbnik nastavi CodeLab runner (lastni ali gostovani), se odgovori pošljejo tja, da se izvedejo na preizkusih vprašanja (SQL vedno, drugi jeziki, ko je runner strežnik za izvajanje in ocenjevanje), Zaženi v poskusu pa tam izvaja program, medtem ko učenec tipka vhod. Runner hrani program samo, dokler se izvaja. Same odgovore hrani pogon vprašanj.';
$string['privacy:metadata:runner:code'] = 'Program, ki ga je napisal učenec';
$string['privacy:metadata:runner:stdin'] = 'Vhod preizkusa ali vhod, ki ga učenec vtipka';
$string['privacy:metadata:runner:userid'] = 'ID učenca v podpisanem žetonu za Zaženi v poskusu, da se omeji število programov, ki jih vsak uporabnik hkrati izvaja';
$string['randomallok'] = 'Vzorčna rešitev je delovala brez napak na vseh {$a} vhodih.';
$string['randomfailed'] = 'Vzorčna rešitev je padla na {$a} vhodih (rdeče).';
$string['randomgeneratorfailed'] = 'Generator je padel: {$a}';
$string['randomnogenerator'] = 'Najprej napišite generator vhodov v Pythonu (napredno polje zgoraj).';
$string['rowsextra'] = 'Vrstice, ki ne bi smele biti tam ({$a})';
$string['rowsmissing'] = 'Manjkajoče vrstice ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Zaženi preizkuse';
$string['sandboxfailed'] = 'Programa ni bilo mogoče preveriti na strežniku (Jobe). Ocenil ga bo vaš učitelj.';
$string['savefailing'] = 'Shrani, tudi če rešitev ne opravi preizkusov';
$string['showtests'] = 'Preizkusi v poskusu';
$string['showtests_desc'] = 'Učenci lahko pred oddajo zaženejo preizkuse, ki niso skriti';
$string['solution'] = 'Rešitev';
$string['solution_help'] = 'Učiteljev program. Prazni pričakovani izhodi preizkusov se ob shranjevanju vprašanja zapolnijo z njegovim izvajanjem; učenci ga v pregledu vidijo kot pravilen odgovor.';
$string['solutioncheck'] = 'Preverjanje rešitve';
$string['solutioncheck_help'] = 'Ob shranjevanju vprašanja se rešitev izvede na Jobe z vhodom vsakega preizkusa, ki ima pričakovani izhod, vprašanje pa se shrani samo, če jih opravi vse. Označite to polje, da vseeno shranite, na primer medtem ko še pišete preizkuse. Ko Jobe ni dosegljiv, se vprašanje shrani brez preverjanja.';
$string['solutionfails'] = 'Rešitev ne opravi tega preizkusa. Njen izhod: {$a}';
$string['solutionis'] = 'Rešitev:';
$string['solutionnocompile'] = 'Rešitev se ne prevede: {$a}';
$string['suffix'] = 'Koda za';
$string['suffix_help'] = 'Koda, ki se pri izvajanju doda za učenčev program, na primer funkcija main, ki kliče učenčevo funkcijo, ali konec razreda. Učenci je v urejevalniku ne vidijo.';
$string['suggestadd'] = 'Dodaj izbrane kot teste';
$string['suggestadded'] = 'Dodanih testov: {$a} (skriti, utež 1). Shranite vprašanje, da jih obdržite.';
$string['suggestai'] = 'Predlagaj robne primere (AI)';
$string['suggestfailed'] = 'AI ni bilo mogoče vprašati: {$a}';
$string['suggesting'] = 'Vzorčna rešitev se izvaja na vhodih…';
$string['suggestinput'] = 'Vhod';
$string['suggestnoai'] = 'AI strani tu ni na voljo.';
$string['suggestnone'] = 'AI ni dala uporabnih vhodov.';
$string['suggestnoroom'] = 'Ni dovolj praznih testov: spodaj dodajte še {$a} in ponovite.';
$string['suggestnosolution'] = 'Najprej napišite vzorčno rešitev.';
$string['suggestoutput'] = 'Izhod vzorčne rešitve';
$string['suggestpolicy'] = 'Sprejmite pravila AI strani, da jo uporabite.';
$string['suggestrandom'] = 'Preveri z naključnimi vhodi';
$string['suggestrunfailed'] = 'Vzorčna rešitev je padla na tem vhodu:';
$string['template'] = 'Začetna koda';
$string['template_help'] = 'Koda, s katero učenci začnejo v urejevalniku; je lahko prazna. Za dopolnjevanje kode napišite cel program in vstavite {{BLANK}} samo v vrstico povsod, kjer naj dijaki pišejo; ostalo je zanje zaklenjeno.';
$string['test'] = 'Preizkus';
$string['testarguments'] = 'Argumenti';
$string['testcalln'] = 'Preizkus {no}: klic funkcije';
$string['testcalln_help'] = 'Funkcija iz odgovora, njeni argumenti in pričakovani rezultat, zapisani v jeziku vprašanja. Iz njih nastane koda preizkusa z enim preverjanjem (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), ki jo lahko urejate. Ta tri polja se ne shranijo. V Java, C# (<code>AssertEq</code>…), JavaScriptu in TypeScriptu lahko koda preizkusa uporablja <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> primerja polja in objekte po vrednosti.';
$string['testcode'] = 'Koda preizkusa';
$string['testcode_help'] = 'Koda, ki se izvede v tem preizkusu, na primer klic funkcije, ki jo piše učenec: <code>printf("%d\\n", sum(2, 3));</code> ali <code>print(sum(2, 3))</code>. Je lahko prazna.

* Če koda za učenčevim programom vsebuje oznako <code>{{TEST}}</code>, na primer v funkciji main, ki jo napišete vi, koda preizkusa pride na njeno mesto.
* Sicer program v C ali C++ brez funkcije main dobi eno: <code>int main(void) { test code return 0; }</code>.
* V drugih jezikih se koda preizkusa doda na konec programa.
* V JavaScriptu in TypeScriptu koda preizkusa, ki kliče <code>request(</code>, preizkusi strežnik HTTP, ki ga zažene program, na primer <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (potreben je CodeLab runner).

Preizkus ima lahko tudi vhod. Učenci vidijo kodo preizkusov, ki niso skriti.';
$string['testcoden'] = 'Preizkus {no}: koda preizkusa';
$string['testexpected'] = 'Pričakovani izhod';
$string['testfailed'] = 'Preizkus {$a}: neuspešen';
$string['testfunction'] = 'Funkcija';
$string['testgot'] = 'Izhod';
$string['testhidden'] = 'Skrito pred učenci';
$string['testinputn'] = 'Preizkus {no}: vhod';
$string['testoutexpected'] = 'Pričakovana vsebina izhodne datoteke';
$string['testoutfile'] = 'Izhodna datoteka';
$string['testoutfile_help'] = 'Ime datoteke, ki jo mora program zapisati, na primer <code>results.csv</code>. Test uspe, ko sta izpis in vsebina te datoteke pričakovana; primerjata se na enak način. Vsebino pustite prazno, da se vzame iz rešitve. Potreben je CodeLab runner.';
$string['testpartial'] = 'Test {$a->number}: pravilno {$a->percent} %';
$string['testpassed'] = 'Preizkus {$a}: uspešen';
$string['testresult'] = 'Pričakovani rezultat';
$string['tests'] = 'Preizkusi';
$string['tests_desc'] = 'Vsak preizkus da programu vhod in primerja njegov izhod s pričakovanim izhodom. Pustite pričakovani izhod prazen, da se vzame iz rešitve. Brez preizkusov odgovore oceni učitelj.';
$string['testsetupn'] = 'Podatki za ta test (SQL)';
$string['testsetupn_help'] = 'SQL, ki se izvede po skriti kodi pred odgovorom in pred samim odgovorom, na primer INSERT, UPDATE ali DELETE vzorčnih vrstic. Z različnimi podatki v vsakem testu se ista poizvedba preveri na več naborih podatkov, zato odgovor, ki le prepiše pričakovane vrstice, ne uspe. Označite SQL: primerjaj le izhod kode testa, ko odgovor spremeni bazo (INSERT, UPDATE, DELETE, CREATE TABLE): takrat koda testa (na primer SELECT * FROM book ORDER BY id) pokaže stanje baze in primerja se le njen izhod.';
$string['testsof'] = 'Uspešnih {$a->passed} od {$a->total} preizkusov';
$string['teststatecheck'] = 'SQL: primerjaj le izhod kode testa';
$string['teststdin'] = 'Vhod';
$string['testsummary'] = 'Uspešni preizkusi: {$a->passed} od {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Utež';
$string['timelimit'] = 'Časovna omejitev na test (s)';
$string['timelimit_help'] = 'Koliko sekund sme trajati en test: test, ki traja dlje, pade kot prepočasen, tudi ko je njegov izpis pravilen. Prazno: brez omejitve. Od 0.1 do 30. Samo CodeLab runner sporoči, koliko časa je test trajal; na Jobe to polje nima učinka in edina omejitev je procesorski čas. Čas se meri na strežniku in vključuje zagon jezika (približno 0.3 sekunde za Javo in C#), zato pustite rezervo nad časom dobre rešitve.';
$string['tolerance'] = 'Toleranca';
$string['tolerance_help'] = 'Za primerjavo s števili: največja razlika dveh števil, ki še šteje kot enakost, absolutna ali relativna glede na večje število. Z 0.001 se 3.1416 ujema s 3.1414 in 1000.4 s 1000.';
$string['tooslow'] = 'Prepočasno: {$a->time} s, omejitev je {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: odgovor je stran (index.html); datoteke CSS in JS vprašanja se vključijo z elementoma link in script ali dodajo na konec. Koda vsakega testa je trditev JavaScript, ki se izvede na strani v jsdom, na primer expect($(\'h1\').textContent).toBe(\'Živjo\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Pomožne funkcije: $, $$, text, style, click, type, submit, wait, expect. jsdom nima postavitve: velikosti in položaji se ne dajo testirati. Zaženi prikaže stran.';

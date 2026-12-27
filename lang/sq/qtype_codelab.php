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
 * Strings for component 'qtype_codelab', language 'sq'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Shto {no} teste të tjera';
$string['aihints'] = 'Shpjegime nga IA';
$string['aihints_help'] = 'Kur shpjegimet e gabimeve nga IA në CodeLab për TinyMCE janë të aktivizuara nga administratori, nxënësit shohin një buton nën një mesazh të kompiluesit ose gabim të programit të tyre, i cili i kërkon IA-së së faqes ta shpjegojë. IA udhëzohet të mos shkruajë kurrë zgjidhjen. Pa këtë opsion, butoni nuk shfaqet kurrë në një kuiz.';
$string['aihints_label'] = 'Nxënësit mund t\'i kërkojnë IA-së të shpjegojë një mesazh të kompiluesit ose një gabim';
$string['answer'] = 'Programi';
$string['answerlabel'] = 'Programi juaj ({$a})';
$string['assist'] = 'Ndihmë gjatë shkrimit';
$string['badargs'] = 'Më së shumti 16 argumente, një për rresht, secili deri në 256 karaktere; SQL nuk ka.';
$string['badlimit'] = 'Jepni një numër të plotë nga 1 deri në {$a}, ose lëreni bosh për parazgjedhjen.';
$string['badregex'] = 'Kjo nuk është një shprehje e rregullt e vlefshme.';
$string['badtimelimit'] = 'Jepni një numër sekondash nga 0.1 deri në 30, ose lëreni bosh për pa kufi.';
$string['badtolerance'] = 'Jepni një numër 0 ose më të madh, për shembull 0.001.';
$string['blanks_changed'] = 'Pjesa e dhënë e programit nuk është siç ishte.';
$string['blanks_instruction'] = 'Shkruaj kodin në vendet bosh. Pjesa tjetër e programit është e dhënë dhe nuk mund të ndryshohet.';
$string['blanks_misplaced'] = 'Shkruani {{BLANK}} vetëm në rreshtin e vet. Nuk mund të përdoret bashkë me gjetjen e gabimit.';
$string['blanks_solution'] = 'Zgjidhja duhet të jetë i gjithë kodi fillestar, me rreshta të tjerë vetëm në vendet e {{BLANK}}.';
$string['blanks_unfilled'] = 'Shkruaj kod në çdo vend bosh të programit.';
$string['bugline'] = 'Rreshti me gabimin';
$string['bugline_help'] = 'Numri i rreshtit të shabllonit (programit me gabim) ku është gabimi, duke numëruar nga 1. Studentët e zgjedhin këtë rresht mes rreshtave të shabllonit.';
$string['bugsafe'] = 'Rreshta që nuk janë gabimi';
$string['bugsafe_help'] = 'Rreshta të shabllonit që sigurisht nuk janë gabimi, për shembull 1-3, 7. Nxënësit i shohin të kyçura dhe nuk mund t\'i ndryshojnë, kështu që kanë më pak rreshta për të dyshuar; rreshti me gabimin mbetet i lirë. Lëreni bosh që të mos kyçet asgjë.';
$string['bugsafebug'] = 'Rreshti {$a} është rreshti me gabimin: nuk mund të kyçet.';
$string['bulkcheck'] = 'Kontrollo zgjidhjet CodeLab';
$string['bulkcheck_again'] = 'Kontrollo përsëri';
$string['bulkcheck_bank'] = 'Banka e pyetjeve';
$string['bulkcheck_done'] = 'U kontrolluan {$a->total} pyetje: {$a->ok} i kalojnë të gjitha testet, {$a->problems} kërkojnë vëmendje.';
$string['bulkcheck_finished'] = 'Përfundoi.';
$string['bulkcheck_intro'] = 'Zgjidhja e secilës prej {$a} pyetjeve CodeLab në bankat e pyetjeve të këtij kursi ekzekutohet në serverin Jobe mbi testet e pyetjes së saj, një nga një. Pyetjet zgjidhja e të cilave dështon, nuk kompilohet ose mungon listohen të parat. Rezultatet e zgjidhjeve të kontrolluara më parë merren nga memoria e përkohshme (cache).';
$string['bulkcheck_none'] = 'Nuk ka pyetje CodeLab në bankat e pyetjeve të këtij kursi.';
$string['bulkcheck_progress'] = 'Duke kontrolluar {$a->done} nga {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Rezultati';
$string['bulkcheck_start'] = 'Fillo kontrollin';
$string['cachedef_orderchecks'] = 'Kohët e kontrolleve të fundit të renditjes dhe të daljeve, për kufirin në minutë';
$string['cachedef_results'] = 'Rezultatet e testeve të programeve të dorëzuara';
$string['check_compile'] = 'Nuk kompilohet';
$string['check_failed'] = 'Kalon {$a->passed} nga {$a->total} teste';
$string['check_jobe'] = 'Jobe nuk mundi ta ekzekutonte';
$string['check_nosolution'] = 'Pa zgjidhje';
$string['check_notests'] = 'Pa teste (vlerësohet nga mësuesi)';
$string['check_ok'] = 'Kalon të gjitha testet ({$a->total})';
$string['checker'] = 'Skripti i kontrollit';
$string['checker_empty'] = 'Shkruani skriptin e kontrollit.';
$string['checker_error'] = 'Skripti i kontrollit nuk punon: {$a}';
$string['checker_help'] = 'Një funksion <code>check(stdin, actual, expected)</code> që merr hyrjen e një testi, daljen e programit dhe daljen e pritur. Kthen True ose False, një numër nga 0 në 1 (pjesën e pikëve të testit), ose një numër dhe një mesazh për nxënësin. Skripti ekzekutohet në server pas programit të nxënësit, më së shumti 5 sekonda për të gjitha testet bashkë. Nxënësit nuk e shohin kurrë, vetëm mesazhet e tij për testet që nuk janë të fshehura. Kur skripti dështon, përgjigjen e vlerëson mësuesi.';
$string['checker_language'] = 'Pyetjet SQL dhe HTML nuk mund të përdorin skript kontrolli.';
$string['checker_limit'] = 'Shumë kontrolle të daljes brenda një minute. Prisni pak dhe provoni përsëri.';
$string['checker_noresult'] = 'Skripti përfundoi pa rezultat.';
$string['checker_unavailable'] = 'Daljet nuk mund të kontrolloheshin tani. Provoni përsëri pas pak; kjo nuk e ndryshon notën tuaj.';
$string['checkerlang'] = 'Gjuha e skriptit të kontrollit';
$string['checkfailed'] = 'Programi nuk mund të kontrollohej në server (Jobe), prandaj kjo provë nuk llogaritet. Shtypni Kontrollo përsëri pas një çasti.';
$string['checkorder'] = 'Kontrollo renditjen';
$string['classanalysis'] = 'Analiza';
$string['classanswers'] = 'Përgjigjet';
$string['classempty'] = 'Ende pa përgjigje.';
$string['classemptyoutput'] = '(pa dalje)';
$string['classexportcsv'] = 'Eksporto CSV';
$string['classgrades'] = 'Notat (në përqindje)';
$string['classhidenames'] = 'Fshih emrat';
$string['classmessages'] = 'Mesazhet më të shpeshta të kompiluesit';
$string['classnotgraded'] = 'pa vlerësuar';
$string['classother'] = '{$a} përgjigje për versione të tjera të pyetjes nuk analizohen.';
$string['classpending'] = '{$a} përgjigje të tjera po kontrollohen; analiza do të plotësohet pas një çasti.';
$string['classshownames'] = 'Shfaq emrat';
$string['classsimilar'] = 'Dorëzime të ngjashme';
$string['classsimilarnote'] = 'Krahasuar lokalisht sipas strukturës së kodit (duke injoruar emrat e variablave, hapësirat, komentet dhe kodin fillestar); shqyrtoni përgjigjet para se të vendosni.';
$string['classsimilarpart'] = 'Rreshtat {$a->a} të së parës dhe {$a->b} të së dytës ({$a->percent} %)';
$string['classstudent'] = 'Nxënësi {$a}';
$string['classsummary'] = 'Përgjigje: {$a->answers} · nuk kompilohen: {$a->compile} · gabim në test: {$a->runtime} · mbi kufirin e kohës ose memories: {$a->timelimit}';
$string['classtest'] = 'Testi {$a->n}: {$a->passed} nga {$a->total} kalojnë';
$string['classtesthidden'] = 'Testi {$a->n} (i fshehur): {$a->passed} nga {$a->total} kalojnë';
$string['classunchecked'] = '{$a} përgjigje nuk mund të kontrolloheshin nga serveri.';
$string['classwork'] = 'Puna e klasës';
$string['classwrong'] = 'Dalje të gabuara të shpeshta:';
$string['codeheader'] = 'Kodi';
$string['collapseall'] = 'Palos të gjitha';
$string['compare'] = 'Krahasimi i daljes';
$string['compare_help'] = 'Si krahasohet dalja e programit me daljen e pritur të çdo testi.

* **Saktësisht**: çdo karakter llogaritet.
* **Hapësirat në fund nuk llogariten**: hapësirat në fund të rreshtave dhe rreshtat bosh në fund lihen jashtë.
* **Rreshtat në çdo renditje**: si më sipër, por rreshtat mund të vijnë në çdo renditje, për pyetësorët SQL pa ORDER BY.
* **Numra me tolerancë**: daljet krahasohen fjalë për fjalë, dhe dy numra janë të barabartë kur ndryshojnë jo më shumë se toleranca (absolute, ose relative ndaj numrit më të madh). Hapësirat dhe kalimet në rresht të ri midis fjalëve nuk llogariten.
* **Shprehje e rregullt**: dalja e pritur e çdo testi është një shprehje e rregullt (PCRE) që duhet të përputhet me të gjithë daljen, për shembull <code>Sum: [0-9]+</code>. Daljet e pritura bosh plotësohen nga zgjidhja si modele që përputhen vetëm me atë dalje.
* **Skripti i kontrollit**: një skript i juaji tregon sa i saktë është dalja, për detyra me më shumë se një dalje të saktë dhe për një pjesë të pikëve.';
$string['comparison_checker'] = 'Skripti i kontrollit';
$string['comparison_exact'] = 'Saktësisht';
$string['comparison_numbers'] = 'Numra me tolerancë';
$string['comparison_regex'] = 'Shprehje e rregullt';
$string['comparison_spaces'] = 'Hapësirat në fund nuk llogariten';
$string['comparison_unordered'] = 'Rreshtat në çdo renditje (rreshta SQL)';
$string['compileerror'] = 'Programi nuk kompilohet:';
$string['cputime'] = 'Kufiri i kohës së CPU-së (sekonda)';
$string['cputime_help'] = 'Koha maksimale e CPU-së për një ekzekutim të një testi kur vlerësohet përgjigjja. Bosh: cilësimi i shtojcës së redaktorit CodeLab (5 sekonda nëse nuk është ndryshuar). Të shumtën {$a} sekonda (vendosur nga administratori). Ekzekuto dhe Ekzekuto testet gjatë provës ruajnë cilësimin e faqes.';
$string['distractors'] = 'Rreshta shpërqendrues';
$string['distractors_help'] = 'Rreshta që përzihen me rreshtat e zgjidhjes por nuk i përkasin asaj, një për rresht (për shembull një kusht i gabuar ose një rresht që nuk nevojitet). Nxënësit që i përdorin nuk i kalojnë testet.';
$string['expandall'] = 'Zgjero të gjitha';
$string['failed'] = 'Dështoi';
$string['findbug'] = 'Gjej gabimin';
$string['findbug_help'] = 'Shablloni është programi me një gabim dhe zgjidhja është programi i saktë. Studentët zgjedhin rreshtin me gabimin dhe e korrigjojnë programin. Gjysma e notës është për rreshtin e saktë, gjysma për një korrigjim që kalon testet. Testet duhet t’i dallojnë dy programet.';
$string['findbug_instruction'] = 'Ky program ka një gabim. Zgjidhni rreshtin që e ka, pastaj korrigjoni programin në redaktorin më poshtë.';
$string['findbug_label'] = 'Studentët gjejnë rreshtin me gabimin dhe e korrigjojnë';
$string['findbug_legend'] = 'Rreshti me gabimin';
$string['findbug_line'] = 'Rreshti {$a}';
$string['findbug_lineright'] = 'E gjetët rreshtin me gabimin.';
$string['findbug_linewrong'] = 'Gabimi është në rreshtin {$a}.';
$string['findbug_noline'] = 'Zgjidhni rreshtin me gabimin.';
$string['findbugbadline'] = 'Shkruani një rresht të shabllonit, nga 1 deri në {$a}.';
$string['findbugbadlinesuggest'] = 'Shkruani rreshtin me gabimin. Shablloni dhe zgjidhja ndryshojnë në rreshtin: {$a}.';
$string['findbugnosolution'] = 'Një pyetje «Gjej gabimin» ka nevojë për programin e saktë si zgjidhje.';
$string['findbugnotemplate'] = 'Një pyetje «Gjej gabimin» ka nevojë për shabllonin: programin me gabim.';
$string['findbugnotests'] = 'Një pyetje «Gjej gabimin» ka nevojë për të paktën një test.';
$string['gaps'] = 'Zbrazëti për plotësim';
$string['gaps_help'] = 'Numri i shprehjeve të fshehura si zbrazëti për plotësim në rreshtat e një problemi Parsons (0 vetëm për renditje). Nxënësit i plotësojnë ato ndërsa vendosin rreshtat në renditje.';
$string['gaps_none'] = '0 (vetëm renditje)';
$string['generator'] = 'Gjenerues hyrjesh (Python)';
$string['generator_help'] = 'Disa rreshta Python që shtypin një hyrje të rastësishme të detyrës. Kontrollo me hyrje të rastësishme e ekzekuton 20 herë me farë tjetër, ekzekuton zgjidhjen model në çdo hyrje dhe tregon ku dështon. Gjeneruesi nuk ruhet.';
$string['hiddensummary'] = 'Teste të fshehura të kaluara: {$a->passed} nga {$a->total}';
$string['history'] = 'Historia e shkrimit';
$string['history_help'] = 'Ndërsa nxënësi përgjigjet, pamje të kodit ruhen me përpjekjen: çdo 25 sekonda kur kodi ndryshon, menjëherë kur futen më shumë se 50 shenja njëherësh dhe në çdo Ekzekuto dhe Kontrollo. Në rishikim mësuesit që shohin raportet e kuizit marrin një vijë kohore me futjet e mëdha të shënuara. Nxënësit njoftohen.';
$string['history_label'] = 'Regjistro si shkruhet përgjigjja (vija kohore në rishikim)';
$string['historychecks'] = 'Kontrolle';
$string['historycode'] = 'Kodi në pamjen e zgjedhur';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Rregullime të shpejta të përdorura';
$string['historyinsert'] = '{$a} shenja të futura njëherësh';
$string['historyminutes'] = 'Minuta nga pamja e parë te e fundit';
$string['historynotice'] = 'Mënyra si e shkruani këtë përgjigje (pamje të kodit) ruhet me përpjekjen për mësuesin tuaj.';
$string['historypasted'] = 'Pjesa e përgjigjes e futur njëherësh';
$string['historypastes'] = 'Futje të mëdha';
$string['historypos'] = 'Pamja {$a->number} nga {$a->total}, {$a->time} pas së parës';
$string['historyruns'] = 'Ekzekutime';
$string['historysetting'] = 'Historia e shkrimit';
$string['historysetting_desc'] = 'Regjistro si shkruhen përgjigjet në pyetjet me opsionin të aktivizuar. Joaktive: në këtë sajt nuk regjistrohet asgjë.';
$string['historyslider'] = 'Pamja';
$string['historytitle'] = 'Si u shkrua përgjigjja ({$a} pamje)';
$string['historywarning'] = 'Më shumë se gjysma e kësaj përgjigjeje u fut njëherësh.';
$string['httpneedsrunner'] = 'Testi i një serveri HTTP (request) është i mundur vetëm kur programet e kësaj gjuhe vlerësohen në CodeLab runner.';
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
$string['lang_web'] = 'HTML / CSS / JS (pohime)';
$string['language'] = 'Gjuha e programimit';
$string['lockframe'] = 'Shfaq kodin para dhe pas';
$string['lockframe_help'] = 'Joaktiv (parazgjedhja): kodi para dhe pas përgjigjes është i fshehur dhe shtohet kur ekzekutohet programi. Aktiv: nxënësit e shohin si rreshta të kyçur përreth vendit ku shkruajnë. Mund ta lexojnë, por jo ta ndryshojnë, dhe si përgjigje ruhen vetëm rreshtat e tyre. Jo për SQL, problemet Problemi Parsons, Gjej gabimin dhe pyetjet me skedarë.';
$string['lockframe_label'] = 'Nxënësit e shohin kodin para dhe pas, të kyçur';
$string['lockframe_locked'] = 'Kjo pjesë e programit është e kyçur.';
$string['maxcputime'] = 'Koha maksimale e CPU-së për një pyetje';
$string['maxcputime_desc'] = 'Pyetjet nuk mund t\'i kërkojnë Jobe-s më shumë kohë CPU se kjo, në sekonda për ekzekutim.';
$string['maxmemory'] = 'Memoria maksimale e një pyetjeje';
$string['maxmemory_desc'] = 'Pyetjet nuk mund t\'i kërkojnë Jobe-s më shumë memorie se kjo, në MB për ekzekutim.';
$string['memorylimit'] = 'Kufiri i memories (MB)';
$string['memorylimit_help'] = 'Memoria maksimale e një ekzekutimi të një testi kur vlerësohet përgjigjja. Bosh: parazgjedhja e serverit Jobe. Të shumtën {$a} MB (vendosur nga administratori). Një gjuhë që ka nevojë për më shumë për t\'u nisur (JavaScript kërkon 1000 MB) merr aq sa i duhet. Në CodeLab runner ky kufi nuk zbatohet për Java, C# dhe JavaScript: aty ato marrin gjithmonë një heap prej 256 MB.';
$string['noanswer'] = 'Shkruani fillimisht një program.';
$string['noassist'] = 'Çaktivizo plotësimin automatik të kodit dhe ndihmësit (për teste)';
$string['noexpected'] = 'Jepni daljen e pritur, ose një zgjidhje nga e cila të llogaritet ajo.';
$string['nopaste'] = 'Ngjitja';
$string['nopaste_help'] = 'Nxënësit nuk mund të ngjitin ose të lëshojnë tekst në redaktues, ndaj duhet ta shkruajnë programin. Shkrimi, zhbërja dhe zhvendosja e rreshtave brenda redaktuesit funksionojnë ende. Kjo shkurajon kopjimin nga faqe të tjera gjatë një testi, por nuk është garanci: një nxënës që çaktivizon skriptet në shfletues mund të ngjitë prapë, ndaj kombinojeni me raportin e ngjashmërisë në analizën e klasës.';
$string['nopaste_label'] = 'Blloko ngjitjen dhe lëshimin e tekstit në redaktues';
$string['nopastenotice'] = 'Ngjitja është çaktivizuar për këtë pyetje. Shkruani programin tuaj.';
$string['notes_line'] = 'Rreshti';
$string['notes_remove'] = 'Hiq';
$string['notes_save'] = 'Ruaj shënimin';
$string['notes_text'] = 'Shënim (i zbrazët e heq)';
$string['notes_title'] = 'Shënimet e mësuesit nën rreshtat e përgjigjes';
$string['noteslimit'] = 'Kjo përgjigje ka shumë shënime.';
$string['ordercheck'] = 'Kontrollo renditjen';
$string['ordercheck_help'] = 'Nxënësit mund të shtypin Kontrollo renditjen për të parë sa rreshta janë në vendin e duhur, por kurrë cilët. Një rresht është në vendin e tij kur i përket nënvargut më të gjatë të përbashkët të rreshtave të tyre me rreshtat e zgjidhjes (në Python edhe me të njëjtën zhvendosje majtas); hapësirat nuk llogariten dhe rreshtat shpërqendrues nuk janë kurrë në vendin e duhur. Me një pjesë të pikëve: një përgjigje që dështon testet merr deri në gjysmën e pikëve për rreshtat në vendin e duhur. Testet përcaktojnë ende pikët e plota.';
$string['ordercheck_off'] = 'Jo';
$string['ordercheck_on'] = 'Po';
$string['ordercheck_partial'] = 'Po, me një pjesë të pikëve për renditjen';
$string['ordercheckfailed'] = 'Renditja nuk mund të kontrollohej.';
$string['orderchecklimit'] = 'Shumë kontrolle të renditjes në minutë. Prisni pak dhe provoni përsëri.';
$string['orderresult'] = 'Rreshta në vendin e duhur: {$a->placed} nga {$a->total}';
$string['outfilemissing'] = 'Programi nuk e shkroi skedarin {$a}.';
$string['outfilename'] = 'Skedari {$a}';
$string['outfileneedsrunner'] = 'Një skedar daljeje mund të kontrollohet vetëm kur programet e kësaj gjuhe vlerësohen në CodeLab runner (jo për SQL dhe HTML).';
$string['params'] = 'Parametrat';
$string['params_badline'] = 'Rreshti {$a} nuk është i saktë. Shembuj: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Lëreni bosh daljen e pritur që të llogaritet për çdo variant.';
$string['params_count'] = 'Numri i varianteve';
$string['params_help'] = 'Çdo nxënës merr vlera të tjera. Shkruani një parametër për rresht dhe vendosni {{k}} në tekstin e pyetjes, në kod dhe në teste. Një interval, një listë vlerash ose vlera që shkojnë bashkë: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Lërini bosh daljet e pritura: zgjidhja i llogarit për çdo variant.';
$string['params_newvalues'] = 'Vlera të reja';
$string['params_nooutput'] = 'një dalje e pritur nuk mund të llogaritej, prandaj pyetja nuk u ruajt. {$a}';
$string['params_regrade'] = 'Versioni i ri i pyetjes nuk ka variant me vlerat e kësaj përpjekjeje.';
$string['params_toomany'] = '{$a->variants} variante me {$a->tests} teste janë {$a->runs} ekzekutime të zgjidhjes dhe lejohen {$a->max}. Zgjidhni më pak variante ose teste.';
$string['params_undeclared'] = 'Këto shenja nuk janë parametra dhe mbeten siç janë:';
$string['params_unused'] = 'Nuk përdoret në pyetje: {$a}';
$string['params_variant'] = 'Varianti {$a->number} ({$a->values})';
$string['parsons'] = 'Problemi Parsons';
$string['parsons_help'] = 'Nxënësit nuk e shkruajnë programin: ata marrin rreshtat e zgjidhjes, të përzier, së bashku me rreshtat shpërqendrues, dhe i vendosin në renditjen e duhur (në Python edhe me zhvendosjen e saktë djathtas). Programi që ndërtojnë vlerësohet me teste si zakonisht.';
$string['parsons_label'] = 'Përgjigjuni duke vendosur rreshtat e zgjidhjes në renditjen e duhur';
$string['parsonsadd'] = 'Shto në program: {$a}';
$string['parsonsanswer'] = 'Programi juaj';
$string['parsonsdown'] = 'Lëviz poshtë';
$string['parsonsgap'] = 'Zbrazëti në rreshtin {$a}';
$string['parsonshint'] = 'Tërhiqni rreshtat në programin tuaj në renditjen e duhur, ose klikoni një rresht për ta shtuar në fund. Disa rreshta mund të mos nevojiten.';
$string['parsonsindent'] = 'Zhvendos djathtas';
$string['parsonsnosolution'] = 'Një problem Parsons kërkon zgjidhjen: rreshtat e saj janë ato që nxënësit vendosin në renditje.';
$string['parsonsoutdent'] = 'Zhvendos majtas';
$string['parsonspool'] = 'Rreshtat';
$string['parsonsprogram'] = 'Programi i krijuar nga rreshtat tuaj (Ekzekuto, Hapi dhe testet e përdorin atë):';
$string['parsonsremove'] = 'Kthe te rreshtat';
$string['parsonsup'] = 'Lëviz lart';
$string['partial'] = 'Pjesërisht e saktë: {$a}%';
$string['passed'] = 'Kaloi';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Nxënësi shkruan një program në një redaktor kodi. Me teste, programi ekzekutohet në serverin Jobe me hyrjen e çdo testi dhe vlerësohet sipas përqindjes së testeve dalja e të cilave është e saktë. Pa teste, e vlerëson mësuesi.';
$string['pluginnameadding'] = 'Duke shtuar një pyetje CodeLab';
$string['pluginnameediting'] = 'Duke redaktuar një pyetje CodeLab';
$string['pluginnamesummary'] = 'Nxënësi shkruan një program në C, C++, Python, Java ose C#.';
$string['predict'] = 'Parashiko daljen';
$string['predict_empty'] = 'Shkruaj një dalje për çdo hyrje.';
$string['predict_help'] = 'Kodi fillestar është programi. Nxënësit e lexojnë dhe shkruajnë çfarë shfaq për hyrjen e çdo testi; nuk mund ta ekzekutojnë para se të mbarojnë. Çdo test vlen sipas peshës së vet dhe shfaqen të gjitha testet, edhe ato të fshehura. Lërini bosh daljet e pritura që të merren nga programi. Në rishikim, ku shfaqet përgjigjja e saktë, nxënësit mund ta ekzekutojnë programin dhe ta ndjekin hap pas hapi.';
$string['predict_instruction'] = 'Lexo programin dhe shkruaj çfarë shfaq.';
$string['predict_label'] = 'Nxënësit lexojnë programin dhe shkruajnë daljen e tij';
$string['predict_language'] = 'Parashiko daljen nuk është për pyetje SQL dhe HTML/CSS/JS.';
$string['predict_nooutput'] = 'Dalja nuk mund të merrej nga programi. Kontrolloni programin dhe hyrjet, ose shkruani vetë daljet e pritura.';
$string['predict_noprogram'] = 'Shkruani programin në fushën e kodit fillestar.';
$string['predict_output'] = 'Çfarë shfaq programi';
$string['predict_step'] = 'Ekzekuto programin ose ndiqe hap pas hapi për të parë si arriti te dalja.';
$string['predict_summary'] = 'Dalje të sakta: {$a->passed} nga {$a->total}';
$string['predict_yours'] = 'Dalja jote';
$string['prefix'] = 'Kodi para';
$string['prefix_help'] = 'Kodi që shtohet para programit të nxënësit kur ekzekutohet, për shembull rreshtat #include ose fillimi i një klase. Nxënësit nuk e shohin atë në redaktor.';
$string['privacy:metadata:history'] = 'Mënyra si u shkrua një përgjigje (pamje të kodit me kohët) ruhet me përpjekjen nga motori i pyetjeve, i cili e eksporton dhe e fshin bashkë me përpjekjen.';
$string['privacy:metadata:jobe'] = 'Përgjigjet dërgohen në serverin Jobe të konfiguruar nga administratori për t\'u ekzekutuar mbi testet e pyetjes. Vetë përgjigjet ruhen nga motori i pyetjeve.';
$string['privacy:metadata:jobe:code'] = 'Programi që shkroi nxënësi';
$string['privacy:metadata:jobe:stdin'] = 'Hyrja e një testi';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Kur Python ekzekutohet në shfletues gjatë një prove (Ekzekuto dhe Hapi), shfletuesi i nxënësit ngarkon Pyodide (interpretuesin e Python) nga adresa e vendosur nga administratori, si parazgjedhje jsDelivr CDN. Asnjë përgjigje ose hyrje nuk dërgohet.';
$string['privacy:metadata:pyodide:ipaddress'] = 'Adresa IP e shfletuesit të nxënësit, si në çdo shkarkim';
$string['privacy:metadata:runner'] = 'Kur administratori konfiguron një CodeLab runner (të vetin ose të hostuar), përgjigjet dërgohen aty për t\'u ekzekutuar mbi testet e pyetjes (SQL gjithmonë, gjuhët e tjera kur ekzekutuesi është serveri për ekzekutim dhe vlerësim), dhe Ekzekuto gjatë provës e ekzekuton programin aty ndërsa nxënësi shkruan hyrjen. Ekzekutuesi e mban programin vetëm ndërsa ekzekutohet. Vetë përgjigjet ruhen nga motori i pyetjeve.';
$string['privacy:metadata:runner:code'] = 'Programi që shkroi nxënësi';
$string['privacy:metadata:runner:stdin'] = 'Hyrja e një testi, ose hyrja që shkruan nxënësi';
$string['privacy:metadata:runner:userid'] = 'ID-ja e nxënësit, në një token të nënshkruar për Ekzekuto gjatë provës, për të kufizuar numrin e programeve që secili përdorues ekzekuton njëkohësisht';
$string['randomallok'] = 'Zgjidhja model u ekzekutua pa gabime në të {$a} hyrjet.';
$string['randomfailed'] = 'Zgjidhja model dështoi në {$a} hyrje (me të kuqe).';
$string['randomgeneratorfailed'] = 'Gjeneruesi dështoi: {$a}';
$string['randomnogenerator'] = 'Shkruani fillimisht një gjenerues hyrjesh në Python (fusha e avancuar më lart).';
$string['rowsextra'] = 'Rreshta të tepërt ({$a})';
$string['rowsmissing'] = 'Rreshta që mungojnë ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Ekzekuto testet';
$string['sandboxfailed'] = 'Programi nuk mund të kontrollohej në server (Jobe). Mësuesi juaj do ta vlerësojë.';
$string['savefailing'] = 'Ruaj edhe nëse zgjidhja dështon testet';
$string['showtests'] = 'Testet gjatë provës';
$string['showtests_desc'] = 'Nxënësit mund të ekzekutojnë testet që nuk janë të fshehura para se të dorëzojnë';
$string['solution'] = 'Zgjidhja';
$string['solution_help'] = 'Programi i mësuesit. Daljet e pritura bosh të testeve plotësohen duke e ekzekutuar atë kur ruhet pyetja; nxënësit e shohin atë si përgjigjen e saktë gjatë rishikimit.';
$string['solutioncheck'] = 'Kontrolli i zgjidhjes';
$string['solutioncheck_help'] = 'Kur ruhet pyetja, zgjidhja ekzekutohet në Jobe me hyrjen e çdo testi që ka një dalje të pritur, dhe pyetja ruhet vetëm nëse i kalon të gjitha. Shënoni këtë kuti për ta ruajtur gjithsesi, për shembull ndërsa jeni ende duke shkruar testet. Kur Jobe nuk është i arritshëm, pyetja ruhet pa kontrollin.';
$string['solutionfails'] = 'Zgjidhja dështon në këtë test. Dalja e saj: {$a}';
$string['solutionis'] = 'Një zgjidhje:';
$string['solutionnocompile'] = 'Zgjidhja nuk kompilohet: {$a}';
$string['suffix'] = 'Kodi pas';
$string['suffix_help'] = 'Kodi që shtohet pas programit të nxënësit kur ekzekutohet, për shembull një funksion main që thërret funksionin e nxënësit, ose fundi i një klase. Nxënësit nuk e shohin atë në redaktor.';
$string['suggestadd'] = 'Shto të zgjedhurat si teste';
$string['suggestadded'] = 'U shtuan {$a} teste (të fshehura, pesha 1). Ruajeni pyetjen për t\'i mbajtur.';
$string['suggestai'] = 'Sugjero raste kufitare (IA)';
$string['suggestfailed'] = 'IA nuk u pyet dot: {$a}';
$string['suggesting'] = 'Zgjidhja model po ekzekutohet në hyrje…';
$string['suggestinput'] = 'Hyrja';
$string['suggestnoai'] = 'IA e sajtit nuk mund të përdoret këtu.';
$string['suggestnone'] = 'IA nuk dha hyrje të përdorshme.';
$string['suggestnoroom'] = 'Nuk ka mjaft teste bosh: shtoni edhe {$a} më poshtë dhe përsëritni.';
$string['suggestnosolution'] = 'Shkruani fillimisht zgjidhjen model.';
$string['suggestoutput'] = 'Dalja e zgjidhjes model';
$string['suggestpolicy'] = 'Pranoni politikën e IA-së së sajtit për ta përdorur.';
$string['suggestrandom'] = 'Kontrollo me hyrje të rastësishme';
$string['suggestrunfailed'] = 'Zgjidhja model dështoi në këtë hyrje:';
$string['template'] = 'Kodi fillestar';
$string['template_help'] = 'Kodi nga i cili fillojnë nxënësit në redaktor; mund të jetë bosh. Për plotësimin e kodit shkruani një program të plotë dhe vendosni {{BLANK}} vetëm në një rresht kudo ku nxënësit duhet të shkruajnë; pjesa tjetër është e kyçur për ta.';
$string['test'] = 'Testi';
$string['testarguments'] = 'Argumentet';
$string['testcalln'] = 'Testi {no}: thirrje funksioni';
$string['testcalln_help'] = 'Një funksion i përgjigjes, argumentet e tij dhe rezultati i pritur, të shkruara në gjuhën e pyetjes. Ato plotësojnë kodin e testit me një kontroll (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), të cilin mund ta ndryshoni. Këto tri fusha nuk ruhen. Në Java, C# (<code>AssertEq</code>…), JavaScript dhe TypeScript kodi i testit mund të përdorë <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> krahason vargjet dhe objektet sipas vlerës.';
$string['testcode'] = 'Kodi i testit';
$string['testcode_help'] = 'Kodi që ekzekutohet në këtë test, për shembull thirrja e funksionit që shkruan nxënësi: <code>printf("%d\\n", sum(2, 3));</code> ose <code>print(sum(2, 3))</code>. Mund të jetë bosh.

* Nëse kodi pas programit të nxënësit ka shënuesin <code>{{TEST}}</code>, për shembull brenda një main që shkruani ju, kodi i testit zë vendin e tij.
* Përndryshe një program C ose C++ pa main merr një të tillë: <code>int main(void) { test code return 0; }</code>.
* Në gjuhët e tjera kodi i testit shtohet në fund të programit.
* Në JavaScript dhe TypeScript, kodi i testit që thërret <code>request(</code> teston serverin HTTP që nis programi, për shembull <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (kërkon CodeLab runner).

Testi mund të ketë gjithashtu një hyrje. Nxënësit shohin kodin e testit për testet që nuk janë të fshehura.';
$string['testcoden'] = 'Testi {no}: kodi i testit';
$string['testexpected'] = 'Dalja e pritur';
$string['testfailed'] = 'Testi {$a}: dështoi';
$string['testfunction'] = 'Funksioni';
$string['testgot'] = 'Dalja';
$string['testhidden'] = 'I fshehur nga nxënësit';
$string['testinputn'] = 'Testi {no}: hyrja';
$string['testoutexpected'] = 'Përmbajtja e pritur e skedarit të daljes';
$string['testoutfile'] = 'Skedari i daljes';
$string['testoutfile_help'] = 'Emri i një skedari që programi duhet ta shkruajë, për shembull <code>results.csv</code>. Testi kalon kur dalja dhe përmbajtja e skedarit janë ato që priten; krahasohen në të njëjtën mënyrë. Lëreni përmbajtjen bosh që të merret nga zgjidhja. Kërkon CodeLab runner.';
$string['testpartial'] = 'Testi {$a->number}: {$a->percent}% i saktë';
$string['testpassed'] = 'Testi {$a}: kaloi';
$string['testresult'] = 'Rezultati i pritur';
$string['tests'] = 'Testet';
$string['tests_desc'] = 'Çdo test i jep programit një hyrje dhe krahason daljen e tij me daljen e pritur. Lëreni daljen e pritur bosh për ta marrë nga zgjidhja. Pa teste, mësuesi vlerëson përgjigjet.';
$string['testsetupn'] = 'Të dhënat për këtë test (SQL)';
$string['testsetupn_help'] = 'SQL që ekzekutohet pas kodit të fshehur para përgjigjes dhe para vetë përgjigjes, për shembull INSERT, UPDATE ose DELETE të rreshtave shembull. Me të dhëna të ndryshme në çdo test, i njëjti pyetësor kontrollohet mbi disa grupe të dhënash, kështu që një përgjigje që vetëm kopjon rreshtat e pritur nuk kalon. Shënoni SQL: krahaso vetëm daljen e kodit të testit kur përgjigjja ndryshon bazën (INSERT, UPDATE, DELETE, CREATE TABLE): atëherë kodi i testit (për shembull SELECT * FROM book ORDER BY id) tregon gjendjen e bazës dhe krahasohet vetëm dalja e tij.';
$string['testsof'] = 'U kaluan {$a->passed} nga {$a->total} teste';
$string['teststatecheck'] = 'SQL: krahaso vetëm daljen e kodit të testit';
$string['teststdin'] = 'Hyrja';
$string['testsummary'] = 'Teste të kaluara: {$a->passed} nga {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Pesha';
$string['timelimit'] = 'Kufiri i kohës për test (s)';
$string['timelimit_help'] = 'Sekondat që mund të zgjasë një test: një test që zgjat më shumë dështon si shumë i ngadaltë, edhe kur dalja e tij është e saktë. Bosh: pa kufi. Nga 0.1 deri në 30. Vetëm CodeLab runner raporton sa zgjati një test; në Jobe kjo fushë nuk ka efekt, dhe kufiri i kohës së CPU-së është i vetmi kufi. Koha matet në server dhe përfshin nisjen e gjuhës (rreth 0.3 sekonda për Java dhe C#), prandaj lini hapësirë mbi kohën e një zgjidhjeje të mirë.';
$string['tolerance'] = 'Toleranca';
$string['tolerance_help'] = 'Për krahasimin me numra: diferenca më e madhe e dy numrave që ende llogariten si të barabartë, absolute ose relative ndaj numrit më të madh. Me 0.001, 3.1416 përputhet me 3.1414 dhe 1000.4 përputhet me 1000.';
$string['tooslow'] = 'Shumë i ngadaltë: {$a->time} s, kufiri është {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: përgjigjja është faqja (index.html); skedarët CSS dhe JS të pyetjes merren nga elementet link dhe script ose shtohen në fund. Çdo kod testi është një pohim JavaScript që ekzekutohet në faqe në jsdom, për shembull expect($(\'h1\').textContent).toBe(\'Përshëndetje\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Ndihmës: $, $$, text, style, click, type, submit, wait, expect. jsdom nuk ka paraqitje: madhësitë dhe pozicionet nuk testohen. Ekzekuto e shfaq faqen.';

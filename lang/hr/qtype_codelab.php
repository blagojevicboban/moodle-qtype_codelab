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
 * Strings for component 'qtype_codelab', language 'hr' (Croatian).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Dodaj još {no} testova';
$string['aihints'] = 'UI objašnjenja';
$string['aihints_help'] = 'Kad administrator uključi UI objašnjenja pogrešaka CodeLaba za TinyMCE, učenici ispod poruke prevoditelja ili pogreške svojeg programa dobivaju gumb koji traži od umjetne inteligencije stranice da je objasni. Umjetna inteligencija ima uputu da nikada ne napiše ispravak. Bez ove opcije gumb se u testu nikad ne prikazuje.';
$string['aihints_label'] = 'Učenici smiju zatražiti od umjetne inteligencije da objasni poruku prevoditelja ili pogrešku';
$string['answer'] = 'Program';
$string['answerlabel'] = 'Vaš program ({$a})';
$string['assist'] = 'Pomoć pri pisanju';
$string['badargs'] = 'Najviše 16 argumenata, po jedan u retku, svaki do 256 znakova; SQL ih nema.';
$string['badlimit'] = 'Upišite cijeli broj od 1 do {$a} ili ostavite prazno za zadanu vrijednost.';
$string['badregex'] = 'Ovo nije valjani regularni izraz.';
$string['badtimelimit'] = 'Unesite broj sekundi od 0.1 do 30 ili ostavite prazno za bez ograničenja.';
$string['badtolerance'] = 'Upišite broj 0 ili veći, na primjer 0.001.';
$string['blanks_changed'] = 'Zadani dio programa nije onakav kakav je bio.';
$string['blanks_instruction'] = 'Napiši kod na praznim mjestima. Ostatak programa je zadan i ne može se mijenjati.';
$string['blanks_misplaced'] = 'Napiši {{BLANK}} samo u svom retku. Ne može se koristiti zajedno s traženjem pogreške.';
$string['blanks_solution'] = 'Rješenje mora biti cijeli početni kod, s drugačijim retcima samo na mjestima {{BLANK}}.';
$string['blanks_unfilled'] = 'Napiši kod na svakom praznom mjestu u programu.';
$string['bugline'] = 'Redak s greškom';
$string['bugline_help'] = 'Broj retka predloška (programa s greškom) u kojem je greška, računajući od 1. Studenti biraju taj redak među recima predloška.';
$string['bugsafe'] = 'Linije koje nisu greška';
$string['bugsafe_help'] = 'Linije predloška koje sigurno nisu greška, na primjer 1-3, 7. Učenici ih vide zaključane i ne mogu ih mijenjati, pa imaju manje linija za sumnju; linija s greškom ostaje slobodna. Ostavite prazno da se ništa ne zaključa.';
$string['bugsafebug'] = 'Linija {$a} je linija s greškom: ne može se zaključati.';
$string['bulkcheck'] = 'Provjeri CodeLab rješenja';
$string['bulkcheck_again'] = 'Provjeri ponovno';
$string['bulkcheck_bank'] = 'Baza pitanja';
$string['bulkcheck_done'] = 'Provjereno pitanja: {$a->total}; {$a->ok} prolazi sve svoje testove, {$a->problems} traži pažnju.';
$string['bulkcheck_finished'] = 'Završeno.';
$string['bulkcheck_intro'] = 'Rješenje svakog od {$a} CodeLab pitanja u bazama pitanja ovog e-kolegija izvršava se na Jobe poslužitelju na testovima svojeg pitanja, jedno po jedno. Pitanja čije rješenje ne prolazi, ne prevodi se ili nedostaje navedena su prva. Rezultati već provjerenih rješenja uzimaju se iz predmemorije.';
$string['bulkcheck_none'] = 'U bazama pitanja ovog e-kolegija nema CodeLab pitanja.';
$string['bulkcheck_progress'] = 'Provjeravam {$a->done} od {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Rezultat';
$string['bulkcheck_start'] = 'Pokreni provjeru';
$string['cachedef_orderchecks'] = 'Vremena posljednjih provjera redoslijeda i izlaza, za ograničenje po minuti';
$string['cachedef_results'] = 'Rezultati testova predanih programa';
$string['check_compile'] = 'Ne prevodi se';
$string['check_failed'] = 'Prolazi {$a->passed} od {$a->total} testova';
$string['check_jobe'] = 'Jobe ga nije mogao izvršiti';
$string['check_nosolution'] = 'Nema rješenja';
$string['check_notests'] = 'Nema testova (ocjenjuje nastavnik)';
$string['check_ok'] = 'Prolazi sve testove ({$a->total})';
$string['checker'] = 'Skripta za provjeru';
$string['checker_empty'] = 'Napišite skriptu za provjeru.';
$string['checker_error'] = 'Skripta za provjeru ne radi: {$a}';
$string['checker_help'] = 'Funkcija <code>check(stdin, actual, expected)</code> koja dobiva ulaz testa, izlaz programa i očekivani izlaz. Vraća True ili False, broj od 0 do 1 (dio bodova testa), ili broj i poruku za učenika. Skripta se izvršava na poslužitelju nakon učenikova programa, najviše 5 sekundi za sve testove zajedno. Učenici je nikad ne vide, samo njezine poruke za testove koji nisu skriveni. Kad skripta ne uspije, odgovor ocjenjuje nastavnik.';
$string['checker_language'] = 'SQL i HTML pitanja ne mogu koristiti skriptu za provjeru.';
$string['checker_limit'] = 'Previše provjera izlaza u minuti. Pričekajte malo i pokušajte ponovno.';
$string['checker_noresult'] = 'Skripta je završila bez rezultata.';
$string['checker_unavailable'] = 'Izlazi se trenutačno nisu mogli provjeriti. Pokušajte ponovno za koji trenutak; to ne mijenja vašu ocjenu.';
$string['checkerlang'] = 'Jezik skripte za provjeru';
$string['checkfailed'] = 'Program nije bilo moguće provjeriti na poslužitelju (Jobe), pa se ovaj pokušaj ne računa. Za trenutak ponovno pritisnite Provjeri.';
$string['checkorder'] = 'Provjeri redoslijed';
$string['classanalysis'] = 'Analiza';
$string['classanswers'] = 'Odgovori';
$string['classempty'] = 'Još nema odgovora.';
$string['classemptyoutput'] = '(nema izlaza)';
$string['classexportcsv'] = 'Izvezi CSV';
$string['classgrades'] = 'Ocjene (postotak)';
$string['classhidenames'] = 'Sakrij imena';
$string['classmessages'] = 'Najčešće poruke prevoditelja';
$string['classnotgraded'] = 'nije ocijenjeno';
$string['classother'] = 'Ne analizira se {$a} odgovora na druge inačice pitanja.';
$string['classpending'] = 'Provjerava se još {$a} odgovora; analiza će se za trenutak proširiti.';
$string['classshownames'] = 'Prikaži imena';
$string['classsimilar'] = 'Slične predaje';
$string['classsimilarnote'] = 'Uspoređeno lokalno po strukturi koda (bez imena varijabli, razmaka, komentara i početnog koda); pregledajte odgovore prije odluke.';
$string['classsimilarpart'] = 'Retci {$a->a} prvog i {$a->b} drugog ({$a->percent} %)';
$string['classstudent'] = 'Učenik {$a}';
$string['classsummary'] = 'Odgovori: {$a->answers} · ne prevode se: {$a->compile} · pogreška u testu: {$a->runtime} · preko ograničenja vremena ili memorije: {$a->timelimit}';
$string['classtest'] = 'Test {$a->n}: prolazi {$a->passed} od {$a->total}';
$string['classtesthidden'] = 'Test {$a->n} (skriveni): prolazi {$a->passed} od {$a->total}';
$string['classunchecked'] = 'Poslužitelj nije mogao provjeriti {$a} odgovora.';
$string['classwork'] = 'Rad razreda';
$string['classwrong'] = 'Česti pogrešni izlazi:';
$string['codeheader'] = 'Kôd';
$string['collapseall'] = 'Sklopi sve';
$string['compare'] = 'Usporedba izlaza';
$string['compare_help'] = 'Kako se izlaz programa uspoređuje s očekivanim izlazom svakog testa.

* **Točno**: svaki znak se računa.
* **Razmaci na kraju se ne računaju**: razmaci na kraju redaka i prazni retci na kraju se izostavljaju.
* **Retci bilo kojim redoslijedom**: kao prethodno, ali retci mogu doći bilo kojim redoslijedom, za SQL upite bez ORDER BY.
* **Brojevi s tolerancijom**: izlazi se uspoređuju riječ po riječ, a dva broja su jednaka kad se razlikuju najviše za toleranciju (apsolutnu ili relativnu prema većem broju). Razmaci i prijelomi redaka između riječi se ne računaju.
* **Regularni izraz**: očekivani izlaz svakog testa je regularni izraz (PCRE) koji mora odgovarati cijelom izlazu, na primjer <code>Sum: [0-9]+</code>. Prazni očekivani izlazi popunjavaju se iz rješenja kao uzorci koji odgovaraju samo tom izlazu.
* **Skripta za provjeru**: vaša skripta kaže koliko je izlaz točan, za zadatke s više točnih izlaza i za dio bodova.';
$string['comparison_checker'] = 'Skripta za provjeru';
$string['comparison_exact'] = 'Točno';
$string['comparison_numbers'] = 'Brojevi s tolerancijom';
$string['comparison_regex'] = 'Regularni izraz';
$string['comparison_spaces'] = 'Razmaci na kraju se ne računaju';
$string['comparison_unordered'] = 'Retci bilo kojim redoslijedom (SQL retci)';
$string['compileerror'] = 'Program se ne prevodi:';
$string['cputime'] = 'Vremensko ograničenje procesora (sekunde)';
$string['cputime_help'] = 'Najveće procesorsko vrijeme jednog izvršavanja testa pri ocjenjivanju odgovora. Prazno: postavka dodatka uređivača CodeLab (5 sekundi ako nije promijenjeno). Najviše {$a} sekundi (postavlja administrator). Pokreni i Pokreni testove u pokušaju zadržavaju postavku stranice.';
$string['distractors'] = 'Retci za zavaravanje';
$string['distractors_help'] = 'Retci koji se miješaju s retcima rješenja, ali mu ne pripadaju, jedan po retku (na primjer pogrešan uvjet ili suvišan redak). Učenici koji ih koriste ne prolaze testove.';
$string['expandall'] = 'Rasklopi sve';
$string['failed'] = 'Nije prošao';
$string['findbug'] = 'Pronađi grešku';
$string['findbug_help'] = 'Predložak je program s jednom greškom, a rješenje je ispravan program. Studenti biraju redak s greškom i ispravljaju program. Polovica ocjene je za pravi redak, polovica za ispravak koji prolazi testove. Testovi moraju razlikovati ta dva programa.';
$string['findbug_instruction'] = 'Ovaj program ima jednu grešku. Odaberite redak u kojem je, a zatim ispravite program u uredniku ispod.';
$string['findbug_label'] = 'Studenti pronalaze redak s greškom i ispravljaju ga';
$string['findbug_legend'] = 'Redak s greškom';
$string['findbug_line'] = 'Redak {$a}';
$string['findbug_lineright'] = 'Pronašli ste redak s greškom.';
$string['findbug_linewrong'] = 'Greška je u retku {$a}.';
$string['findbug_noline'] = 'Odaberite redak s greškom.';
$string['findbugbadline'] = 'Unesite redak predloška, od 1 do {$a}.';
$string['findbugbadlinesuggest'] = 'Unesite redak s greškom. Predložak i rješenje razlikuju se u retku: {$a}.';
$string['findbugnosolution'] = 'Pitanje „Pronađi grešku“ zahtijeva ispravan program kao rješenje.';
$string['findbugnotemplate'] = 'Pitanje „Pronađi grešku“ zahtijeva predložak: program s greškom.';
$string['findbugnotests'] = 'Pitanje „Pronađi grešku“ zahtijeva barem jedan test.';
$string['gaps'] = 'Praznine za dopunjavanje';
$string['gaps_help'] = 'Broj izraza skrivenih kao praznine u redovima Parsonsova zadatka (0 samo za redanje). Učenici ih dopunjavaju dok slažu redoslijed.';
$string['gaps_none'] = '0 (samo redanje)';
$string['generator'] = 'Generator ulaza (Python)';
$string['generator_help'] = 'Nekoliko redaka Pythona koji ispisuju jedan nasumičan ulaz zadatka. Provjera nasumičnim ulazima pokreće ga 20 puta s drugim sjemenom, pokreće referentno rješenje na svakom ulazu i prikazuje ulaze na kojima pada. Generator se ne sprema.';
$string['hiddensummary'] = 'Prođeni skriveni testovi: {$a->passed} od {$a->total}';
$string['history'] = 'Povijest pisanja';
$string['history_help'] = 'Dok učenik odgovara, snimke koda čuvaju se uz pokušaj: svakih 25 sekundi kad se kod promijeni, odmah kad se odjednom umetne više od 50 znakova te pri svakom Pokreni i Provjeri. U pregledu nastavnici koji vide izvještaje kviza dobivaju vremensku crtu s označenim velikim umetanjima. Učenici su o tome obaviješteni.';
$string['history_label'] = 'Bilježi kako se piše odgovor (vremenska crta u pregledu)';
$string['historychecks'] = 'Provjere';
$string['historycode'] = 'Kod u odabranoj snimci';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Korištene brze popravke';
$string['historyinsert'] = 'Umetnuto odjednom: {$a} znakova';
$string['historyminutes'] = 'Minuta od prve do posljednje snimke';
$string['historynotice'] = 'Način na koji pišete ovaj odgovor (snimke koda) čuva se uz pokušaj za vašeg nastavnika.';
$string['historypasted'] = 'Dio odgovora umetnut odjednom';
$string['historypastes'] = 'Velika umetanja';
$string['historypos'] = 'Snimka {$a->number} od {$a->total}, {$a->time} nakon prve';
$string['historyruns'] = 'Pokretanja';
$string['historysetting'] = 'Povijest pisanja';
$string['historysetting_desc'] = 'Bilježi kako se pišu odgovori u pitanjima s uključenom opcijom. Isključeno: na ovom sjedištu ništa se ne bilježi.';
$string['historyslider'] = 'Snimka';
$string['historytitle'] = 'Kako je odgovor pisan (snimaka: {$a})';
$string['historywarning'] = 'Više od pola ovog odgovora umetnuto je odjednom.';
$string['httpneedsrunner'] = 'Test HTTP poslužitelja (request) moguć je samo kada se programi ovog jezika ocjenjuju na CodeLab runneru.';
$string['importcr'] = 'Uvoz iz CodeRunner XML-a';
$string['importcr_category'] = 'Ciljna kategorija pitanja';
$string['importcr_done'] = 'Uvezeno {$a->converted} CodeLab pitanja ({$a->skipped} preskočeno).';
$string['importcr_failed'] = 'Moodle XML uvoznik je prijavio grešku ({$a->converted} prevedeno, {$a->skipped} preskočeno).';
$string['importcr_file'] = 'CodeRunner Moodle XML datoteka';
$string['importcr_intro'] = 'Otpremite Moodle XML fajl izvezen iz CodeRunner-a. Podržana C, C++, Python, Java, C#, JavaScript, PHP, Pascal, SQL i ostala standardna pitanja biće direktno prevedena u CodeLab pitanja u izabranoj kategoriji.';
$string['importcr_invalid'] = 'Učitana datoteka nije ispravan Moodle XML izvoz kviza.';
$string['importcr_none'] = 'U učitanoj XML datoteci nije pronađeno nijedno podržano CodeRunner pitanje.';
$string['importcr_reason'] = 'Razlog';
$string['importcr_skipped'] = 'Preskočena pitanja';
$string['importcr_submit'] = 'Uvezi u banku pitanja';
$string['importcr_type'] = 'CodeRunner tip';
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
$string['lang_web'] = 'HTML / CSS / JS (tvrdnje)';
$string['language'] = 'Programski jezik';
$string['lockframe'] = 'Prikaži kod prije i poslije';
$string['lockframe_help'] = 'Isključeno (zadano): kod prije i poslije odgovora je skriven i dodaje se kad se program pokrene. Uključeno: učenici ga vide kao zaključane retke oko mjesta na kojem pišu. Mogu ga čitati, ali ne i mijenjati, a kao odgovor se spremaju samo njihovi reci. Ne vrijedi za SQL, Parsonsov zadatak, Pronađi grešku i pitanja s datotekama.';
$string['lockframe_label'] = 'Učenici vide kod prije i poslije, zaključan';
$string['lockframe_locked'] = 'Ovaj dio programa je zaključan.';
$string['maxcputime'] = 'Najveće procesorsko vrijeme pitanja';
$string['maxcputime_desc'] = 'Pitanja ne mogu od Jobea tražiti više procesorskog vremena od ovoga, u sekundama po izvršavanju.';
$string['maxmemory'] = 'Najveća memorija pitanja';
$string['maxmemory_desc'] = 'Pitanja ne mogu od Jobea tražiti više memorije od ove, u MB po izvršavanju.';
$string['memorylimit'] = 'Ograničenje memorije (MB)';
$string['memorylimit_help'] = 'Najveća memorija jednog izvršavanja testa pri ocjenjivanju odgovora. Prazno: zadana vrijednost Jobe poslužitelja. Najviše {$a} MB (postavlja administrator). Jezik kojem za pokretanje treba više (JavaScriptu treba 1000 MB) dobiva koliko mu treba. Na CodeLab runneru ovo ograničenje ne vrijedi za Javu, C# i JavaScript: ondje uvijek dobivaju gomilu od 256 MB.';
$string['noanswer'] = 'Najprije napišite program.';
$string['noassist'] = 'Isključi dovršavanje koda i savjete (za provjere)';
$string['noexpected'] = 'Upišite očekivani izlaz ili rješenje iz kojeg će se izračunati.';
$string['nopaste'] = 'Lijepljenje';
$string['nopaste_help'] = 'Učenici ne mogu zalijepiti niti ispustiti tekst u uređivač, pa moraju utipkati svoj program. Tipkanje, poništavanje i premještanje redaka unutar uređivača i dalje rade. Ovo odvraća od kopiranja s drugih stranica tijekom testa, ali nije potpuna zaštita: učenik koji isključi skripte u pregledniku i dalje može zalijepiti tekst, zato ga kombinirajte s izvješćem o sličnosti u analizi razreda.';
$string['nopaste_label'] = 'Blokiraj lijepljenje i ispuštanje teksta u uređivač';
$string['nopastenotice'] = 'Lijepljenje je isključeno za ovo pitanje. Utipkajte svoj program.';
$string['notes_line'] = 'Redak';
$string['notes_remove'] = 'Ukloni';
$string['notes_save'] = 'Spremi bilješku';
$string['notes_text'] = 'Bilješka (prazna je uklanja)';
$string['notes_title'] = 'Bilješke nastavnika ispod redaka odgovora';
$string['noteslimit'] = 'Ovaj odgovor ima previše bilješki.';
$string['ordercheck'] = 'Provjera redoslijeda';
$string['ordercheck_help'] = 'Učenici mogu pritisnuti Provjeri redoslijed da vide koliko je redaka na svojem mjestu, nikad kojih. Redak je na mjestu kad pripada najduljem zajedničkom nizu njihovih redaka i redaka rješenja (u Pythonu i s istim uvlačenjem); razmaci se ne računaju, a retci-zamke nikad nisu na mjestu. S dijelom ocjene: odgovor koji ne prolazi testove dobiva do polovice ocjene za retke na mjestu. Punu ocjenu i dalje određuju testovi.';
$string['ordercheck_off'] = 'Ne';
$string['ordercheck_on'] = 'Da';
$string['ordercheck_partial'] = 'Da, s dijelom ocjene za redoslijed';
$string['ordercheckfailed'] = 'Redoslijed nije bilo moguće provjeriti.';
$string['orderchecklimit'] = 'Previše provjera redoslijeda u minuti. Pričekajte malo i pokušajte ponovno.';
$string['orderresult'] = 'Redaka na svojem mjestu: {$a->placed} od {$a->total}';
$string['outfilemissing'] = 'Program nije zapisao datoteku {$a}.';
$string['outfilename'] = 'Datoteka {$a}';
$string['outfileneedsrunner'] = 'Izlazna datoteka može se provjeriti samo kada se programi ovog jezika ocjenjuju na CodeLab runneru (ne za SQL i HTML).';
$string['params'] = 'Parametri';
$string['params_badline'] = 'Redak {$a} nije ispravan. Primjeri: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Ostavite očekivani izlaz praznim da bi se računao za svaku varijantu.';
$string['params_count'] = 'Broj varijanti';
$string['params_help'] = 'Svaki učenik dobiva druge vrijednosti. Napišite po jedan parametar u retku i stavite {{k}} u tekst pitanja, kod i testove. Raspon, popis vrijednosti ili vrijednosti koje idu zajedno: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Očekivane izlaze ostavite prazne: rješenje ih računa za svaku varijantu.';
$string['params_newvalues'] = 'Nove vrijednosti';
$string['params_nooutput'] = 'očekivani izlaz nije se mogao izračunati pa pitanje nije spremljeno. {$a}';
$string['params_regrade'] = 'Nova verzija pitanja nema varijantu s vrijednostima iz ovog pokušaja.';
$string['params_toomany'] = 'Varijanti: {$a->variants}, testova: {$a->tests}, što je {$a->runs} pokretanja rješenja, a dopušteno je {$a->max}. Odaberite manje varijanti ili testova.';
$string['params_undeclared'] = 'Ove oznake nisu parametri i ostaju kakve jesu:';
$string['params_unused'] = 'Ne koristi se u pitanju: {$a}';
$string['params_variant'] = 'Varijanta {$a->number} ({$a->values})';
$string['parsons'] = 'Parsonsov zadatak';
$string['parsons_help'] = 'Učenici ne pišu program: dobivaju retke rješenja, izmiješane s retcima za zavaravanje, i slažu ih redom (u Pythonu i s ispravnim uvlačenjem). Program koji slože ocjenjuje se testovima kao i inače.';
$string['parsons_label'] = 'Odgovor slaganjem redaka rješenja redom';
$string['parsonsadd'] = 'Dodaj u program: {$a}';
$string['parsonsanswer'] = 'Vaš program';
$string['parsonsdown'] = 'Pomakni dolje';
$string['parsonsgap'] = 'Praznina u retku {$a}';
$string['parsonshint'] = 'Povucite retke u svoj program ispravnim redoslijedom ili kliknite redak da ga dodate na kraj. Neki retci možda nisu potrebni.';
$string['parsonsindent'] = 'Uvuci';
$string['parsonsnosolution'] = 'Parsonsovom zadatku treba rješenje: njegove retke učenici slažu redom.';
$string['parsonsoutdent'] = 'Izvuci';
$string['parsonspool'] = 'Retci';
$string['parsonsprogram'] = 'Program sastavljen od vaših redaka (koriste ga Pokreni, Korak i testovi):';
$string['parsonsremove'] = 'Natrag među retke';
$string['parsonsup'] = 'Pomakni gore';
$string['partial'] = 'Djelomično točno: {$a}%';
$string['passed'] = 'Prošao';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Učenik piše program u uređivaču koda. S testovima se program izvršava na Jobe poslužitelju s ulazom svakog testa i ocjenjuje prema udjelu testova čiji je izlaz točan. Bez testova ocjenjuje ga nastavnik.';
$string['pluginnameadding'] = 'Dodavanje CodeLab pitanja';
$string['pluginnameediting'] = 'Uređivanje CodeLab pitanja';
$string['pluginnamesummary'] = 'Učenik piše program u C-u, C++-u, Pythonu, Javi ili C#-u.';
$string['predict'] = 'Predvidi izlaz';
$string['predict_empty'] = 'Napiši izlaz za svaki ulaz.';
$string['predict_help'] = 'Početni kod je program. Učenici ga čitaju i pišu što ispisuje za ulaz svakog testa; ne mogu ga pokrenuti dok ne završe. Svaki test vrijedi prema svojoj težini, a prikazuju se svi testovi, i skriveni. Ostavi očekivane izlaze prazne da se uzmu iz programa. U pregledu, gdje se vidi točan odgovor, učenici mogu pokrenuti program i proći kroz njega korak po korak.';
$string['predict_instruction'] = 'Pročitaj program i napiši što ispisuje.';
$string['predict_label'] = 'Učenici čitaju program i pišu njegov izlaz';
$string['predict_language'] = 'Predvidi izlaz nije za SQL i HTML/CSS/JS pitanja.';
$string['predict_nooutput'] = 'Izlaz se nije mogao uzeti iz programa. Provjeri program i ulaze ili sam upiši očekivane izlaze.';
$string['predict_noprogram'] = 'Napiši program u polju za početni kod.';
$string['predict_output'] = 'Što program ispisuje';
$string['predict_step'] = 'Pokreni program ili prođi kroz njega korak po korak da vidiš kako je došao do izlaza.';
$string['predict_summary'] = 'Točni izlazi: {$a->passed} od {$a->total}';
$string['predict_yours'] = 'Tvoj izlaz';
$string['prefix'] = 'Kôd prije';
$string['prefix_help'] = 'Kôd koji se pri izvršavanju dodaje prije učenikova programa, na primjer retci #include ili početak klase. Učenici ga ne vide u uređivaču.';
$string['privacy:metadata:history'] = 'Način pisanja odgovora (snimke koda s vremenima) čuva se uz pokušaj pitanja u sustavu pitanja, koji ga izvozi i briše zajedno s pokušajem.';
$string['privacy:metadata:jobe'] = 'Odgovori se šalju Jobe poslužitelju koji je postavio administrator kako bi se izvršili na testovima pitanja. Same odgovore čuva sustav pitanja.';
$string['privacy:metadata:jobe:code'] = 'Program koji je učenik napisao';
$string['privacy:metadata:jobe:stdin'] = 'Ulaz testa';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Kad se Python u pokušaju izvršava u pregledniku (Pokreni i Korak), učenikov preglednik učitava Pyodide (Python interpreter) s adrese koju je postavio administrator, zadano s jsDelivr CDN-a. Ne šalje se nikakav odgovor ni ulaz.';
$string['privacy:metadata:pyodide:ipaddress'] = 'IP adresa učenikova preglednika, kao pri svakom preuzimanju';
$string['privacy:metadata:runner'] = 'Kad administrator postavi CodeLab runner (vlastiti ili udomljeni), odgovori se šalju onamo kako bi se izvršili na testovima pitanja (SQL uvijek, ostali jezici kad je runner poslužitelj za izvršavanje i ocjenjivanje), a Pokreni u pokušaju ondje izvršava program dok učenik upisuje ulaz. Runner čuva program samo dok radi. Same odgovore čuva sustav pitanja.';
$string['privacy:metadata:runner:code'] = 'Program koji je učenik napisao';
$string['privacy:metadata:runner:stdin'] = 'Ulaz testa ili ulaz koji učenik upisuje';
$string['privacy:metadata:runner:userid'] = 'ID učenika, u potpisanom tokenu za Pokreni u pokušaju, radi ograničenja broja programa koje svaki korisnik istodobno pokreće';
$string['randomallok'] = 'Referentno rješenje radilo je bez pogrešaka na svih {$a} ulaza.';
$string['randomfailed'] = 'Referentno rješenje palo je na {$a} ulaza (označeni crveno).';
$string['randomgeneratorfailed'] = 'Generator je pao: {$a}';
$string['randomnogenerator'] = 'Najprije napišite generator ulaza u Pythonu (napredno polje iznad).';
$string['rowsextra'] = 'Retci koji ne bi trebali postojati ({$a})';
$string['rowsmissing'] = 'Retci koji nedostaju ({$a})';
$string['rules_violated_forbid'] = 'Zabranjeno u kodu: {$a}';
$string['rules_violated_penalty'] = 'Odbitak za pravilo: -{$a}%';
$string['rules_violated_require'] = 'Obavezno u kodu: {$a}';
$string['rulesforbid'] = 'Zabranjeni izrazi u kodu';
$string['rulesforbid_help'] = 'Zarezom odvojeni identifikatori ili ključne reči koje ne smeju da se pojave u kodu učenika van komentara i stringova (npr. sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Odbitak za kršenje pravila (%)';
$string['rulespenalty_help'] = 'Procenat koji se oduzima od ocene sa testova ako je upotrebljen zabranjeni izraz ili nedostaje obavezni (100 daje 0 poena).';
$string['rulesrequire'] = 'Obavezni izrazi u kodu';
$string['rulesrequire_help'] = 'Zarezom odvojeni identifikatori ili ključne reči koje moraju da se pojave u kodu učenika van komentara i stringova (npr. for, while, malloc).';
$string['runtests'] = 'Pokreni testove';
$string['sandboxfailed'] = 'Program nije bilo moguće provjeriti na poslužitelju (Jobe). Ocijenit će ga vaš nastavnik.';
$string['savefailing'] = 'Spremi i ako rješenje ne prolazi testove';
$string['showtests'] = 'Testovi u pokušaju';
$string['showtests_desc'] = 'Učenici mogu pokrenuti testove koji nisu skriveni prije predaje';
$string['solution'] = 'Rješenje';
$string['solution_help'] = 'Nastavnikov program. Prazni očekivani izlazi testova popunjavaju se njegovim izvršavanjem pri spremanju pitanja; učenici ga u pregledu vide kao točan odgovor.';
$string['solutioncheck'] = 'Provjera rješenja';
$string['solutioncheck_help'] = 'Pri spremanju pitanja rješenje se izvršava na Jobeu s ulazom svakog testa koji ima očekivani izlaz, a pitanje se sprema samo ako ih prođe sve. Označite ovaj okvir da biste ipak spremili, na primjer dok još pišete testove. Kad Jobe nije dostupan, pitanje se sprema bez provjere.';
$string['solutionfails'] = 'Rješenje ne prolazi ovaj test. Njegov izlaz: {$a}';
$string['solutionis'] = 'Rješenje:';
$string['solutionnocompile'] = 'Rješenje se ne prevodi: {$a}';
$string['suffix'] = 'Kôd poslije';
$string['suffix_help'] = 'Kôd koji se pri izvršavanju dodaje nakon učenikova programa, na primjer funkcija main koja poziva učenikovu funkciju ili kraj klase. Učenici ga ne vide u uređivaču.';
$string['suggestadd'] = 'Dodaj odabrane kao testove';
$string['suggestadded'] = 'Dodano testova: {$a} (skriveni, težina 1). Spremite pitanje da ih zadržite.';
$string['suggestai'] = 'Predloži rubne slučajeve (AI)';
$string['suggestfailed'] = 'AI nije bilo moguće pitati: {$a}';
$string['suggesting'] = 'Pokreće se referentno rješenje na ulazima…';
$string['suggestinput'] = 'Ulaz';
$string['suggestnoai'] = 'AI sjedišta ne može se koristiti ovdje.';
$string['suggestnone'] = 'AI nije dao upotrebljive ulaze.';
$string['suggestnoroom'] = 'Nema dovoljno praznih testova: dodajte još {$a} ispod i ponovite.';
$string['suggestnosolution'] = 'Najprije napišite referentno rješenje.';
$string['suggestoutput'] = 'Izlaz referentnog rješenja';
$string['suggestpolicy'] = 'Prihvatite pravila AI-ja na sjedištu da biste ga koristili.';
$string['suggestrandom'] = 'Provjeri nasumičnim ulazima';
$string['suggestrunfailed'] = 'Referentno rješenje palo je na ovom ulazu:';
$string['template'] = 'Početni kôd';
$string['template_help'] = 'Kôd od kojeg učenici počinju u uređivaču; može biti prazan. Za dopunjavanje koda napiši cijeli program i stavi {{BLANK}} samo u redak svugdje gdje učenici trebaju pisati; ostatak je za njih zaključan.';
$string['test'] = 'Test';
$string['testarguments'] = 'Argumenti';
$string['testcalln'] = 'Test {no}: poziv funkcije';
$string['testcalln_help'] = 'Funkcija iz odgovora, njezini argumenti i očekivani rezultat, napisani na jeziku pitanja. Od njih nastaje kôd testa s jednom provjerom (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), koji možete uređivati. Ta se tri polja ne spremaju. U Java, C# (<code>AssertEq</code>…), JavaScriptu i TypeScriptu kôd testa može koristiti <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> uspoređuje nizove i objekte po vrijednosti.';
$string['testcode'] = 'Kôd testa';
$string['testcode_help'] = 'Kôd koji se izvršava u ovom testu, na primjer poziv funkcije koju učenik piše: <code>printf("%d\\n", sum(2, 3));</code> ili <code>print(sum(2, 3))</code>. Može biti prazan.

* Ako kôd poslije učenikova programa ima oznaku <code>{{TEST}}</code>, na primjer u funkciji main koju vi pišete, kôd testa dolazi na njezino mjesto.
* Inače C ili C++ program bez funkcije main dobiva je: <code>int main(void) { test code return 0; }</code>.
* U ostalim jezicima kôd testa dodaje se na kraj programa.
* U JavaScriptu i TypeScriptu kôd testa koji poziva <code>request(</code> testira HTTP poslužitelj koji program pokreće, na primjer <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (potreban je CodeLab runner).

Test može imati i ulaz. Učenici vide kôd testova koji nisu skriveni.';
$string['testcoden'] = 'Test {no}: kôd testa';
$string['testexpected'] = 'Očekivani izlaz';
$string['testfailed'] = 'Test {$a}: nije prošao';
$string['testfunction'] = 'Funkcija';
$string['testgot'] = 'Izlaz';
$string['testhidden'] = 'Skriveno od učenika';
$string['testinputn'] = 'Test {no}: ulaz';
$string['testoutexpected'] = 'Očekivani sadržaj izlazne datoteke';
$string['testoutfile'] = 'Izlazna datoteka';
$string['testoutfile_help'] = 'Naziv datoteke koju program treba zapisati, na primjer <code>results.csv</code>. Test prolazi kada su i ispis i sadržaj te datoteke očekivani; uspoređuju se na isti način. Ostavite sadržaj prazan da se preuzme iz rješenja. Potreban je CodeLab runner.';
$string['testpartial'] = 'Test {$a->number}: točno {$a->percent}%';
$string['testpassed'] = 'Test {$a}: prošao';
$string['testresult'] = 'Očekivani rezultat';
$string['tests'] = 'Testovi';
$string['tests_desc'] = 'Svaki test daje programu ulaz i uspoređuje njegov izlaz s očekivanim izlazom. Ostavite očekivani izlaz prazan da se uzme iz rješenja. Bez testova odgovore ocjenjuje nastavnik.';
$string['testsetupn'] = 'Podaci za ovaj test (SQL)';
$string['testsetupn_help'] = 'SQL koji se izvršava nakon skrivenog koda prije odgovora i prije samog odgovora, na primjer INSERT, UPDATE ili DELETE probnih redaka. S različitim podacima u svakom testu isti se upit provjerava na više skupova podataka, pa odgovor koji samo prepisuje očekivane retke ne prolazi. Označite SQL: uspoređuje se samo izlaz koda testa kada odgovor mijenja bazu (INSERT, UPDATE, DELETE, CREATE TABLE): tada kod testa (na primjer SELECT * FROM book ORDER BY id) prikazuje stanje baze i uspoređuje se samo njegov izlaz.';
$string['testsof'] = 'Prođeno {$a->passed} od {$a->total} testova';
$string['teststatecheck'] = 'SQL: uspoređuje se samo izlaz koda testa';
$string['teststdin'] = 'Ulaz';
$string['testsummary'] = 'Prođeni testovi: {$a->passed} od {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Težina';
$string['timelimit'] = 'Vremensko ograničenje po testu (s)';
$string['timelimit_help'] = 'Koliko sekundi smije trajati jedan test: test koji traje dulje pada kao prespor, i kad mu je izlaz točan. Prazno: bez ograničenja. Od 0.1 do 30. Samo CodeLab runner javlja koliko je test trajao; na Jobeu ovo polje nema učinka i jedino je ograničenje procesorsko vrijeme. Vrijeme se mjeri na poslužitelju i uključuje pokretanje jezika (oko 0.3 sekunde za Javu i C#), pa ostavite prostora iznad vremena dobrog rješenja.';
$string['tolerance'] = 'Tolerancija';
$string['tolerance_help'] = 'Za usporedbu s brojevima: najveća razlika dvaju brojeva koja se još računa kao jednakost, apsolutna ili relativna prema većem broju. S 0.001 3.1416 odgovara 3.1414, a 1000.4 odgovara 1000.';
$string['tooslow'] = 'Prespor: {$a->time} s, ograničenje je {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: odgovor je stranica (index.html); CSS i JS datoteke pitanja uzimaju se preko elemenata link i script ili se dodaju na kraj. Kod svakog testa je JavaScript tvrdnja koja se izvršava na stranici u jsdomu, na primjer expect($(\'h1\').textContent).toBe(\'Bok\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Pomoćne funkcije: $, $$, text, style, click, type, submit, wait, expect. jsdom nema raspored: veličine i položaji ne mogu se testirati. Pokreni prikazuje stranicu.';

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
 * Strings for component 'qtype_codelab', language 'bs' (Bosnian).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Dodaj još {no} testova';
$string['aihints'] = 'AI objašnjenja';
$string['aihints_help'] = 'Kad administrator uključi AI objašnjenja grešaka CodeLaba za TinyMCE, učenici ispod poruke kompajlera ili greške svog programa dobijaju dugme koji traži od vještačke inteligencije stranice da je objasni. Vještačka inteligencija ima uputu da nikada ne napiše ispravak. Bez ove opcije dugme se u testu nikad ne prikazuje.';
$string['aihints_label'] = 'Učenici smiju zatražiti od vještačke inteligencije da objasni poruku kompajlera ili grešku';
$string['answer'] = 'Program';
$string['answerlabel'] = 'Vaš program ({$a})';
$string['assist'] = 'Pomoć pri pisanju';
$string['badargs'] = 'Najviše 16 argumenata, po jedan u retku, svaki do 256 znakova; SQL ih nema.';
$string['badlimit'] = 'Upišite cijeli broj od 1 do {$a} ili ostavite prazno za podrazumijevanu vrijednost.';
$string['badregex'] = 'Ovo nije valjani regularni izraz.';
$string['badtimelimit'] = 'Unesite broj sekundi od 0.1 do 30 ili ostavite prazno za bez ograničenja.';
$string['badtolerance'] = 'Upišite broj 0 ili veći, na primjer 0.001.';
$string['blanks_changed'] = 'Zadani dio programa nije onakav kakav je bio.';
$string['blanks_instruction'] = 'Napiši kod na praznim mjestima. Ostatak programa je zadan i ne može se mijenjati.';
$string['blanks_misplaced'] = 'Napiši {{BLANK}} samo u svom redu. Ne može se koristiti zajedno s traženjem greške.';
$string['blanks_solution'] = 'Rješenje mora biti cijeli početni kod, s drugačijim redovima samo na mjestima {{BLANK}}.';
$string['blanks_unfilled'] = 'Napiši kod na svakom praznom mjestu u programu.';
$string['bugline'] = 'Red s greškom';
$string['bugline_help'] = 'Broj reda šablona (programa s greškom) u kojem je greška, računajući od 1. Studenti biraju taj red među redovima šablona.';
$string['bugsafe'] = 'Linije koje nisu greška';
$string['bugsafe_help'] = 'Linije šablona koje sigurno nisu greška, na primjer 1-3, 7. Učenici ih vide zaključane i ne mogu ih mijenjati, pa imaju manje linija za sumnju; linija s greškom ostaje slobodna. Ostavite prazno da se ništa ne zaključa.';
$string['bugsafebug'] = 'Linija {$a} je linija s greškom: ne može se zaključati.';
$string['bulkcheck'] = 'Provjeri CodeLab rješenja';
$string['bulkcheck_again'] = 'Provjeri ponovno';
$string['bulkcheck_bank'] = 'Banka pitanja';
$string['bulkcheck_done'] = 'Provjereno pitanja: {$a->total}; {$a->ok} prolazi sve svoje testove, {$a->problems} traži pažnju.';
$string['bulkcheck_finished'] = 'Završeno.';
$string['bulkcheck_intro'] = 'Rješenje svakog od {$a} CodeLab pitanja u bankama pitanja ovog kursa izvršava se na Jobe serveru na testovima svog pitanja, jedno po jedno. Pitanja čije rješenje ne prolazi, ne kompajlira se ili nedostaje navedena su prva. Rezultati već provjerenih rješenja uzimaju se iz keša.';
$string['bulkcheck_none'] = 'U bankama pitanja ovog kursa nema CodeLab pitanja.';
$string['bulkcheck_progress'] = 'Provjeravam {$a->done} od {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Rezultat';
$string['bulkcheck_start'] = 'Pokreni provjeru';
$string['cachedef_orderchecks'] = 'Vremena posljednjih provjera redoslijeda i izlaza, za ograničenje po minuti';
$string['cachedef_results'] = 'Rezultati testova predanih programa';
$string['check_compile'] = 'Ne kompajlira se';
$string['check_failed'] = 'Prolazi {$a->passed} od {$a->total} testova';
$string['check_jobe'] = 'Jobe ga nije mogao izvršiti';
$string['check_nosolution'] = 'Nema rješenja';
$string['check_notests'] = 'Nema testova (ocjenjuje nastavnik)';
$string['check_ok'] = 'Prolazi sve testove ({$a->total})';
$string['checker'] = 'Skripta za provjeru';
$string['checker_empty'] = 'Napišite skriptu za provjeru.';
$string['checker_error'] = 'Skripta za provjeru ne radi: {$a}';
$string['checker_help'] = 'Funkcija <code>check(stdin, actual, expected)</code> koja dobija ulaz testa, izlaz programa i očekivani izlaz. Vraća True ili False, broj od 0 do 1 (dio bodova testa), ili broj i poruku za učenika. Skripta se izvršava na serveru poslije učenikovog programa, najviše 5 sekundi za sve testove zajedno. Učenici je nikad ne vide, samo njene poruke za testove koji nisu skriveni. Kad skripta ne uspije, odgovor ocjenjuje nastavnik.';
$string['checker_language'] = 'SQL i HTML pitanja ne mogu koristiti skriptu za provjeru.';
$string['checker_limit'] = 'Previše provjera izlaza u minuti. Sačekajte malo i pokušajte ponovo.';
$string['checker_noresult'] = 'Skripta se završila bez rezultata.';
$string['checker_unavailable'] = 'Izlazi se trenutno nisu mogli provjeriti. Pokušajte ponovo za koji trenutak; to ne mijenja vašu ocjenu.';
$string['checkerlang'] = 'Jezik skripte za provjeru';
$string['checkfailed'] = 'Program nije bilo moguće provjeriti na serveru (Jobe), pa se ovaj pokušaj ne računa. Za trenutak ponovno pritisnite Provjeri.';
$string['checkorder'] = 'Provjeri redoslijed';
$string['classanalysis'] = 'Analiza';
$string['classanswers'] = 'Odgovori';
$string['classempty'] = 'Još nema odgovora.';
$string['classemptyoutput'] = '(nema izlaza)';
$string['classexportcsv'] = 'Izvezi CSV';
$string['classgrades'] = 'Ocjene (postotak)';
$string['classhidenames'] = 'Sakrij imena';
$string['classmessages'] = 'Najčešće poruke kompajlera';
$string['classnotgraded'] = 'nije ocijenjeno';
$string['classother'] = 'Ne analizira se {$a} odgovora na druge verzije pitanja.';
$string['classpending'] = 'Provjerava se još {$a} odgovora; analiza će se za trenutak proširiti.';
$string['classshownames'] = 'Prikaži imena';
$string['classsimilar'] = 'Slične predaje';
$string['classsimilarnote'] = 'Poređeno lokalno po strukturi koda (bez imena promjenljivih, razmaka, komentara i početnog koda); pregledajte odgovore prije odluke.';
$string['classsimilarpart'] = 'Redovi {$a->a} prvog i {$a->b} drugog ({$a->percent} %)';
$string['classstudent'] = 'Učenik {$a}';
$string['classsummary'] = 'Odgovori: {$a->answers} · ne kompajliraju se: {$a->compile} · greška u testu: {$a->runtime} · preko ograničenja vremena ili memorije: {$a->timelimit}';
$string['classtest'] = 'Test {$a->n}: prolazi {$a->passed} od {$a->total}';
$string['classtesthidden'] = 'Test {$a->n} (skriveni): prolazi {$a->passed} od {$a->total}';
$string['classunchecked'] = 'Server nije mogao provjeriti {$a} odgovora.';
$string['classwork'] = 'Rad razreda';
$string['classwrong'] = 'Česti pogrešni izlazi:';
$string['codeheader'] = 'Kod';
$string['collapseall'] = 'Sklopi sve';
$string['compare'] = 'Usporedba izlaza';
$string['compare_help'] = 'Kako se izlaz programa uspoređuje s očekivanim izlazom svakog testa.

* **Tačno**: svaki znak se računa.
* **Razmaci na kraju se ne računaju**: razmaci na kraju redova i prazni redovi na kraju se izostavljaju.
* **Redovi bilo kojim redoslijedom**: kao prethodno, ali redovi mogu doći bilo kojim redoslijedom, za SQL upite bez ORDER BY.
* **Brojevi s tolerancijom**: izlazi se uspoređuju riječ po riječ, a dva broja su jednaka kad se razlikuju najviše za toleranciju (apsolutnu ili relativnu prema većem broju). Razmaci i prijelomi redova između riječi se ne računaju.
* **Regularni izraz**: očekivani izlaz svakog testa je regularni izraz (PCRE) koji mora odgovarati cijelom izlazu, na primjer <code>Sum: [0-9]+</code>. Prazni očekivani izlazi popunjavaju se iz rješenja kao uzorci koji odgovaraju samo tom izlazu.
* **Skripta za provjeru**: vaša skripta kaže koliko je izlaz tačan, za zadatke s više tačnih izlaza i za dio bodova.';
$string['comparison_checker'] = 'Skripta za provjeru';
$string['comparison_exact'] = 'Tačno';
$string['comparison_numbers'] = 'Brojevi s tolerancijom';
$string['comparison_regex'] = 'Regularni izraz';
$string['comparison_spaces'] = 'Razmaci na kraju se ne računaju';
$string['comparison_unordered'] = 'Redovi bilo kojim redoslijedom (SQL redovi)';
$string['compileerror'] = 'Program se ne kompajlira:';
$string['cputime'] = 'Vremensko ograničenje procesora (sekunde)';
$string['cputime_help'] = 'Najveće procesorsko vrijeme jednog izvršavanja testa pri ocjenjivanju odgovora. Prazno: postavka dodatka editora CodeLab (5 sekundi ako nije promijenjeno). Najviše {$a} sekundi (postavlja administrator). Pokreni i Pokreni testove u pokušaju zadržavaju postavku stranice.';
$string['distractors'] = 'Redovi za zavaravanje';
$string['distractors_help'] = 'Redovi koji se miješaju s redovima rješenja, ali mu ne pripadaju, jedan po redu (na primjer pogrešan uvjet ili suvišan red). Učenici koji ih koriste ne prolaze testove.';
$string['expandall'] = 'Rasklopi sve';
$string['failed'] = 'Nije prošao';
$string['findbug'] = 'Pronađi grešku';
$string['findbug_help'] = 'Šablon je program s jednom greškom, a rješenje je ispravan program. Studenti biraju red s greškom i ispravljaju program. Polovina ocjene je za pravi red, polovina za ispravku koja prolazi testove. Testovi moraju razlikovati ta dva programa.';
$string['findbug_instruction'] = 'Ovaj program ima jednu grešku. Odaberite red u kojem je, a zatim ispravite program u uređivaču ispod.';
$string['findbug_label'] = 'Studenti pronalaze red s greškom i ispravljaju ga';
$string['findbug_legend'] = 'Red s greškom';
$string['findbug_line'] = 'Red {$a}';
$string['findbug_lineright'] = 'Pronašli ste red s greškom.';
$string['findbug_linewrong'] = 'Greška je u redu {$a}.';
$string['findbug_noline'] = 'Odaberite red s greškom.';
$string['findbugbadline'] = 'Unesite red šablona, od 1 do {$a}.';
$string['findbugbadlinesuggest'] = 'Unesite red s greškom. Šablon i rješenje razlikuju se u redu: {$a}.';
$string['findbugnosolution'] = 'Pitanje „Pronađi grešku“ zahtijeva ispravan program kao rješenje.';
$string['findbugnotemplate'] = 'Pitanje „Pronađi grešku“ zahtijeva šablon: program s greškom.';
$string['findbugnotests'] = 'Pitanje „Pronađi grešku“ zahtijeva barem jedan test.';
$string['gaps'] = 'Praznine za dopunjavanje';
$string['gaps_help'] = 'Broj izraza skrivenih kao praznine u redovima Parsonsovog zadatka (0 samo za redanje). Učenici ih dopunjavaju dok slažu redoslijed.';
$string['gaps_none'] = '0 (samo redanje)';
$string['generator'] = 'Generator ulaza (Python)';
$string['generator_help'] = 'Nekoliko redova Pythona koji ispisuju jedan nasumičan ulaz zadatka. Provjera nasumičnim ulazima ga pokreće 20 puta sa drugim sjemenom, pokreće referentno rješenje na svakom ulazu i prikazuje ulaze na kojima pada. Generator se ne čuva.';
$string['hiddensummary'] = 'Prođeni skriveni testovi: {$a->passed} od {$a->total}';
$string['history'] = 'Historija pisanja';
$string['history_help'] = 'Dok učenik odgovara, snimci koda se čuvaju uz pokušaj: svakih 25 sekundi kada se kod promijeni, odmah kada se odjednom ubaci više od 50 znakova i pri svakom Pokreni i Provjeri. U pregledu nastavnici koji vide izvještaje kviza dobijaju vremensku liniju sa označenim velikim ubacivanjima. Učenici su o tome obaviješteni.';
$string['history_label'] = 'Bilježi kako se piše odgovor (vremenska linija u pregledu)';
$string['historychecks'] = 'Provjere';
$string['historycode'] = 'Kod u izabranom snimku';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Korištene brze popravke';
$string['historyinsert'] = 'Ubačeno odjednom: {$a} znakova';
$string['historyminutes'] = 'Minuta od prvog do posljednjeg snimka';
$string['historynotice'] = 'Način na koji pišete ovaj odgovor (snimci koda) čuva se uz pokušaj za vašeg nastavnika.';
$string['historypasted'] = 'Dio odgovora ubačen odjednom';
$string['historypastes'] = 'Velika ubacivanja';
$string['historypos'] = 'Snimak {$a->number} od {$a->total}, {$a->time} nakon prvog';
$string['historyruns'] = 'Pokretanja';
$string['historysetting'] = 'Historija pisanja';
$string['historysetting_desc'] = 'Bilježi kako se pišu odgovori u pitanjima sa uključenom opcijom. Isključeno: na ovoj stranici se ništa ne bilježi.';
$string['historyslider'] = 'Snimak';
$string['historytitle'] = 'Kako je odgovor pisan (snimaka: {$a})';
$string['historywarning'] = 'Više od pola ovog odgovora ubačeno je odjednom.';
$string['httpneedsrunner'] = 'Test HTTP servera (request) moguć je samo kada se programi ovog jezika ocjenjuju na CodeLab runneru.';
$string['importcr'] = 'Uvoz iz CodeRunner XML-a';
$string['importcr_category'] = 'Ciljna kategorija pitanja';
$string['importcr_done'] = 'Uvezeno {$a->converted} CodeLab pitanja ({$a->skipped} preskočeno).';
$string['importcr_failed'] = 'Moodle XML uvoznik je prijavio grešku ({$a->converted} prevedeno, {$a->skipped} preskočeno).';
$string['importcr_file'] = 'CodeRunner Moodle XML fajl';
$string['importcr_intro'] = 'Otpremite Moodle XML fajl izvezen iz CodeRunner-a. Podržana C, C++, Python, Java, C#, JavaScript, PHP, Pascal, SQL i ostala standardna pitanja biće direktno prevedena u CodeLab pitanja u izabranoj kategoriji.';
$string['importcr_invalid'] = 'Otpremljeni fajl nije ispravan Moodle XML izvoz kviza.';
$string['importcr_none'] = 'U otpremljenom XML fajlu nije pronađeno nijedno podržano CodeRunner pitanje.';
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
$string['lang_web'] = 'HTML / CSS / JS (asercije)';
$string['language'] = 'Programski jezik';
$string['lockframe'] = 'Prikaži kod prije i poslije';
$string['lockframe_help'] = 'Isključeno (zadano): kod prije i poslije odgovora je skriven i dodaje se kad se program pokrene. Uključeno: učenici ga vide kao zaključane redove oko mjesta na kojem pišu. Mogu ga čitati, ali ne i mijenjati, a kao odgovor se spremaju samo njihovi redovi. Ne vrijedi za SQL, Parsonsov zadatak, Pronađi grešku i pitanja s datotekama.';
$string['lockframe_label'] = 'Učenici vide kod prije i poslije, zaključan';
$string['lockframe_locked'] = 'Ovaj dio programa je zaključan.';
$string['maxcputime'] = 'Najveće procesorsko vrijeme pitanja';
$string['maxcputime_desc'] = 'Pitanja ne mogu od Jobea tražiti više procesorskog vremena od ovoga, u sekundama po izvršavanju.';
$string['maxmemory'] = 'Najveća memorija pitanja';
$string['maxmemory_desc'] = 'Pitanja ne mogu od Jobea tražiti više memorije od ove, u MB po izvršavanju.';
$string['memorylimit'] = 'Ograničenje memorije (MB)';
$string['memorylimit_help'] = 'Najveća memorija jednog izvršavanja testa pri ocjenjivanju odgovora. Prazno: podrazumijevana vrijednost Jobe servera. Najviše {$a} MB (postavlja administrator). Jezik kojem za pokretanje treba više (JavaScriptu treba 1000 MB) dobija koliko mu treba. Na CodeLab runneru ovo ograničenje ne vrijedi za Javu, C# i JavaScript: tamo uvijek dobijaju heap od 256 MB.';
$string['noanswer'] = 'Najprije napišite program.';
$string['noassist'] = 'Isključi dovršavanje koda i savjete (za provjere)';
$string['noexpected'] = 'Upišite očekivani izlaz ili rješenje iz kojeg će se izračunati.';
$string['nopaste'] = 'Lijepljenje';
$string['nopaste_help'] = 'Učenici ne mogu zalijepiti niti ispustiti tekst u uređivač, pa moraju otkucati svoj program. Kucanje, poništavanje i premještanje redova unutar uređivača i dalje rade. Ovo odvraća od kopiranja s drugih stranica tokom testa, ali nije potpuna zaštita: učenik koji isključi skripte u pregledniku i dalje može zalijepiti tekst, zato ga kombinirajte s izvještajem o sličnosti u analizi razreda.';
$string['nopaste_label'] = 'Blokiraj lijepljenje i ispuštanje teksta u uređivač';
$string['nopastenotice'] = 'Lijepljenje je isključeno za ovo pitanje. Otkucajte svoj program.';
$string['notes_line'] = 'Linija';
$string['notes_remove'] = 'Ukloni';
$string['notes_save'] = 'Sačuvaj bilješku';
$string['notes_text'] = 'Bilješka (prazna je uklanja)';
$string['notes_title'] = 'Bilješke nastavnika ispod linija odgovora';
$string['noteslimit'] = 'Ovaj odgovor ima previše bilješki.';
$string['ordercheck'] = 'Provjera redoslijeda';
$string['ordercheck_help'] = 'Učenici mogu pritisnuti Provjeri redoslijed da vide koliko je redova na svom mjestu, nikad kojih. Red je na mjestu kad pripada najdužem zajedničkom nizu njihovih redova i redova rješenja (u Pythonu i s istim uvlačenjem); razmaci se ne računaju, a redovi-zamke nikad nisu na mjestu. S dijelom ocjene: odgovor koji ne prolazi testove dobija do polovine ocjene za redove na mjestu. Punu ocjenu i dalje određuju testovi.';
$string['ordercheck_off'] = 'Ne';
$string['ordercheck_on'] = 'Da';
$string['ordercheck_partial'] = 'Da, s dijelom ocjene za redoslijed';
$string['ordercheckfailed'] = 'Redoslijed nije bilo moguće provjeriti.';
$string['orderchecklimit'] = 'Previše provjera redoslijeda u minuti. Pričekajte malo i pokušajte ponovo.';
$string['orderresult'] = 'Redova na svom mjestu: {$a->placed} od {$a->total}';
$string['outfilemissing'] = 'Program nije upisao datoteku {$a}.';
$string['outfilename'] = 'Datoteka {$a}';
$string['outfileneedsrunner'] = 'Izlazna datoteka može se provjeriti samo kada se programi ovog jezika ocjenjuju na CodeLab runneru (ne za SQL i HTML).';
$string['params'] = 'Parametri';
$string['params_badline'] = 'Red {$a} nije ispravan. Primjeri: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Ostavite očekivani izlaz prazan da bi se računao za svaku varijantu.';
$string['params_count'] = 'Broj varijanti';
$string['params_help'] = 'Svaki učenik dobija druge vrijednosti. Napišite po jedan parametar u redu i stavite {{k}} u tekst pitanja, kod i testove. Raspon, spisak vrijednosti ili vrijednosti koje idu zajedno: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Očekivane izlaze ostavite prazne: rješenje ih računa za svaku varijantu.';
$string['params_newvalues'] = 'Nove vrijednosti';
$string['params_nooutput'] = 'očekivani izlaz nije mogao biti izračunat, pa pitanje nije sačuvano. {$a}';
$string['params_regrade'] = 'Nova verzija pitanja nema varijantu s vrijednostima iz ovog pokušaja.';
$string['params_toomany'] = 'Varijanti: {$a->variants}, testova: {$a->tests}, što je {$a->runs} pokretanja rješenja, a dozvoljeno je {$a->max}. Izaberite manje varijanti ili testova.';
$string['params_undeclared'] = 'Ove oznake nisu parametri i ostaju kakve jesu:';
$string['params_unused'] = 'Ne koristi se u pitanju: {$a}';
$string['params_variant'] = 'Varijanta {$a->number} ({$a->values})';
$string['parsons'] = 'Parsonsov zadatak';
$string['parsons_help'] = 'Učenici ne pišu program: dobijaju redove rješenja, izmiješane s redovima za zavaravanje, i slažu ih redom (u Pythonu i s ispravnim uvlačenjem). Program koji slože ocjenjuje se testovima kao i inače.';
$string['parsons_label'] = 'Odgovor slaganjem redova rješenja redom';
$string['parsonsadd'] = 'Dodaj u program: {$a}';
$string['parsonsanswer'] = 'Vaš program';
$string['parsonsdown'] = 'Pomakni dolje';
$string['parsonsgap'] = 'Praznina u redu {$a}';
$string['parsonshint'] = 'Povucite redove u svoj program ispravnim redoslijedom ili kliknite red da ga dodate na kraj. Neki redovi možda nisu potrebni.';
$string['parsonsindent'] = 'Uvuci';
$string['parsonsnosolution'] = 'Parsonsovom zadatku treba rješenje: njegove redove učenici slažu redom.';
$string['parsonsoutdent'] = 'Izvuci';
$string['parsonspool'] = 'Redovi';
$string['parsonsprogram'] = 'Program sastavljen od vaših redova (koriste ga Pokreni, Korak i testovi):';
$string['parsonsremove'] = 'Natrag među redove';
$string['parsonsup'] = 'Pomakni gore';
$string['partial'] = 'Djelimično tačno: {$a}%';
$string['passed'] = 'Prošao';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Učenik piše program u editoru koda. S testovima se program izvršava na Jobe serveru s ulazom svakog testa i ocjenjuje prema udjelu testova čiji je izlaz tačan. Bez testova ocjenjuje ga nastavnik.';
$string['pluginnameadding'] = 'Dodavanje CodeLab pitanja';
$string['pluginnameediting'] = 'Uređivanje CodeLab pitanja';
$string['pluginnamesummary'] = 'Učenik piše program u C-u, C++-u, Pythonu, Javi ili C#-u.';
$string['predict'] = 'Predvidi izlaz';
$string['predict_empty'] = 'Napiši izlaz za svaki ulaz.';
$string['predict_help'] = 'Početni kod je program. Učenici ga čitaju i pišu šta ispisuje za ulaz svakog testa; ne mogu ga pokrenuti dok ne završe. Svaki test vrijedi prema svojoj težini, a prikazuju se svi testovi, i skriveni. Ostavi očekivane izlaze prazne da se uzmu iz programa. U pregledu, gdje se vidi tačan odgovor, učenici mogu pokrenuti program i proći kroz njega korak po korak.';
$string['predict_instruction'] = 'Pročitaj program i napiši šta ispisuje.';
$string['predict_label'] = 'Učenici čitaju program i pišu njegov izlaz';
$string['predict_language'] = 'Predvidi izlaz nije za SQL i HTML/CSS/JS pitanja.';
$string['predict_nooutput'] = 'Izlaz se nije mogao uzeti iz programa. Provjeri program i ulaze ili sam upiši očekivane izlaze.';
$string['predict_noprogram'] = 'Napiši program u polju za početni kod.';
$string['predict_output'] = 'Šta program ispisuje';
$string['predict_step'] = 'Pokreni program ili prođi kroz njega korak po korak da vidiš kako je došao do izlaza.';
$string['predict_summary'] = 'Tačni izlazi: {$a->passed} od {$a->total}';
$string['predict_yours'] = 'Tvoj izlaz';
$string['prefix'] = 'Kod prije';
$string['prefix_help'] = 'Kod koji se pri izvršavanju dodaje prije učenikova programa, na primjer redovi #include ili početak klase. Učenici ga ne vide u editoru.';
$string['privacy:metadata:history'] = 'Način pisanja odgovora (snimci koda sa vremenima) čuva se uz pokušaj pitanja u sistemu pitanja, koji ga izvozi i briše zajedno sa pokušajem.';
$string['privacy:metadata:jobe'] = 'Odgovori se šalju Jobe serveru koji je postavio administrator kako bi se izvršili na testovima pitanja. Same odgovore čuva sistem za pitanja.';
$string['privacy:metadata:jobe:code'] = 'Program koji je učenik napisao';
$string['privacy:metadata:jobe:stdin'] = 'Ulaz testa';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Kad se Python u pokušaju izvršava u pregledniku (Pokreni i Korak), učenikov preglednik učitava Pyodide (Python interpreter) s adrese koju je postavio administrator, podrazumijevano s jsDelivr CDN-a. Ne šalje se nikakav odgovor ni ulaz.';
$string['privacy:metadata:pyodide:ipaddress'] = 'IP adresa učenikova preglednika, kao pri svakom preuzimanju';
$string['privacy:metadata:runner'] = 'Kad administrator postavi CodeLab runner (vlastiti ili hostovani), odgovori se šalju tamo kako bi se izvršili na testovima pitanja (SQL uvijek, ostali jezici kad je runner server za izvršavanje i ocjenjivanje), a Pokreni u pokušaju tamo izvršava program dok učenik upisuje ulaz. Runner čuva program samo dok radi. Same odgovore čuva sistem za pitanja.';
$string['privacy:metadata:runner:code'] = 'Program koji je učenik napisao';
$string['privacy:metadata:runner:stdin'] = 'Ulaz testa ili ulaz koji učenik upisuje';
$string['privacy:metadata:runner:userid'] = 'ID učenika, u potpisanom tokenu za Pokreni u pokušaju, radi ograničenja broja programa koje svaki korisnik istovremeno pokreće';
$string['randomallok'] = 'Referentno rješenje je radilo bez grešaka na svih {$a} ulaza.';
$string['randomfailed'] = 'Referentno rješenje je palo na {$a} ulaza (označeni crveno).';
$string['randomgeneratorfailed'] = 'Generator je pao: {$a}';
$string['randomnogenerator'] = 'Prvo napišite generator ulaza u Pythonu (napredno polje iznad).';
$string['rowsextra'] = 'Redovi koji ne bi trebali postojati ({$a})';
$string['rowsmissing'] = 'Redovi koji nedostaju ({$a})';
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
$string['sandboxfailed'] = 'Program nije bilo moguće provjeriti na serveru (Jobe). Ocijenit će ga vaš nastavnik.';
$string['savefailing'] = 'Sačuvaj i ako rješenje ne prolazi testove';
$string['showtests'] = 'Testovi u pokušaju';
$string['showtests_desc'] = 'Učenici mogu pokrenuti testove koji nisu skriveni prije predaje';
$string['solution'] = 'Rješenje';
$string['solution_help'] = 'Nastavnikov program. Prazni očekivani izlazi testova popunjavaju se njegovim izvršavanjem pri čuvanju pitanja; učenici ga u pregledu vide kao tačan odgovor.';
$string['solutioncheck'] = 'Provjera rješenja';
$string['solutioncheck_help'] = 'Pri čuvanju pitanja rješenje se izvršava na Jobeu s ulazom svakog testa koji ima očekivani izlaz, a pitanje se čuva samo ako ih prođe sve. Označite ovaj okvir da biste ipak sačuvali, na primjer dok još pišete testove. Kad Jobe nije dostupan, pitanje se čuva bez provjere.';
$string['solutionfails'] = 'Rješenje ne prolazi ovaj test. Njegov izlaz: {$a}';
$string['solutionis'] = 'Rješenje:';
$string['solutionnocompile'] = 'Rješenje se ne kompajlira: {$a}';
$string['suffix'] = 'Kod poslije';
$string['suffix_help'] = 'Kod koji se pri izvršavanju dodaje nakon učenikova programa, na primjer funkcija main koja poziva učenikovu funkciju ili kraj klase. Učenici ga ne vide u editoru.';
$string['suggestadd'] = 'Dodaj izabrane kao testove';
$string['suggestadded'] = 'Dodano testova: {$a} (skriveni, težina 1). Sačuvajte pitanje da ih zadržite.';
$string['suggestai'] = 'Predloži granične slučajeve (AI)';
$string['suggestfailed'] = 'AI nije bilo moguće pitati: {$a}';
$string['suggesting'] = 'Pokreće se referentno rješenje na ulazima…';
$string['suggestinput'] = 'Ulaz';
$string['suggestnoai'] = 'AI stranice se ne može koristiti ovdje.';
$string['suggestnone'] = 'AI nije dao upotrebljive ulaze.';
$string['suggestnoroom'] = 'Nema dovoljno praznih testova: dodajte još {$a} ispod i ponovite.';
$string['suggestnosolution'] = 'Prvo napišite referentno rješenje.';
$string['suggestoutput'] = 'Izlaz referentnog rješenja';
$string['suggestpolicy'] = 'Prihvatite pravila AI-ja na stranici da biste ga koristili.';
$string['suggestrandom'] = 'Provjeri nasumičnim ulazima';
$string['suggestrunfailed'] = 'Referentno rješenje je palo na ovom ulazu:';
$string['template'] = 'Početni kod';
$string['template_help'] = 'Kod od kojeg učenici počinju u editoru; može biti prazan. Za dopunjavanje koda napiši cijeli program i stavi {{BLANK}} samo u red svuda gdje učenici trebaju pisati; ostatak je za njih zaključan.';
$string['test'] = 'Test';
$string['testarguments'] = 'Argumenti';
$string['testcalln'] = 'Test {no}: poziv funkcije';
$string['testcalln_help'] = 'Funkcija iz odgovora, njeni argumenti i očekivani rezultat, napisani na jeziku pitanja. Od njih nastaje kod testa s jednom provjerom (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), koji možete uređivati. Ta tri polja se ne spremaju. U Java, C# (<code>AssertEq</code>…), JavaScriptu i TypeScriptu kod testa može koristiti <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> poredi nizove i objekte po vrijednosti.';
$string['testcode'] = 'Kod testa';
$string['testcode_help'] = 'Kod koji se izvršava u ovom testu, na primjer poziv funkcije koju učenik piše: <code>printf("%d\\n", sum(2, 3));</code> ili <code>print(sum(2, 3))</code>. Može biti prazan.

* Ako kod poslije učenikova programa ima oznaku <code>{{TEST}}</code>, na primjer u funkciji main koju vi pišete, kod testa dolazi na njezino mjesto.
* Inače C ili C++ program bez funkcije main dobija je: <code>int main(void) { test code return 0; }</code>.
* U ostalim jezicima kod testa dodaje se na kraj programa.
* U JavaScriptu i TypeScriptu kod testa koji poziva <code>request(</code> testira HTTP server koji program pokreće, na primjer <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (potreban je CodeLab runner).

Test može imati i ulaz. Učenici vide kod testova koji nisu skriveni.';
$string['testcoden'] = 'Test {no}: kod testa';
$string['testexpected'] = 'Očekivani izlaz';
$string['testfailed'] = 'Test {$a}: nije prošao';
$string['testfunction'] = 'Funkcija';
$string['testgot'] = 'Izlaz';
$string['testhidden'] = 'Skriveno od učenika';
$string['testinputn'] = 'Test {no}: ulaz';
$string['testoutexpected'] = 'Očekivani sadržaj izlazne datoteke';
$string['testoutfile'] = 'Izlazna datoteka';
$string['testoutfile_help'] = 'Naziv datoteke koju program treba upisati, na primjer <code>results.csv</code>. Test prolazi kada su i ispis i sadržaj te datoteke očekivani; porede se na isti način. Ostavite sadržaj prazan da se preuzme iz rješenja. Potreban je CodeLab runner.';
$string['testpartial'] = 'Test {$a->number}: tačno {$a->percent}%';
$string['testpassed'] = 'Test {$a}: prošao';
$string['testresult'] = 'Očekivani rezultat';
$string['tests'] = 'Testovi';
$string['tests_desc'] = 'Svaki test daje programu ulaz i uspoređuje njegov izlaz s očekivanim izlazom. Ostavite očekivani izlaz prazan da se uzme iz rješenja. Bez testova odgovore ocjenjuje nastavnik.';
$string['testsetupn'] = 'Podaci za ovaj test (SQL)';
$string['testsetupn_help'] = 'SQL koji se izvršava nakon skrivenog koda prije odgovora i prije samog odgovora, na primjer INSERT, UPDATE ili DELETE probnih redova. S različitim podacima u svakom testu isti upit se provjerava na više skupova podataka, pa odgovor koji samo prepisuje očekivane redove ne prolazi. Označite SQL: porede se samo izlazi koda testa kada odgovor mijenja bazu (INSERT, UPDATE, DELETE, CREATE TABLE): tada kod testa (na primjer SELECT * FROM book ORDER BY id) prikazuje stanje baze i poredi se samo njegov izlaz.';
$string['testsof'] = 'Prođeno {$a->passed} od {$a->total} testova';
$string['teststatecheck'] = 'SQL: porede se samo izlazi koda testa';
$string['teststdin'] = 'Ulaz';
$string['testsummary'] = 'Prođeni testovi: {$a->passed} od {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Težina';
$string['timelimit'] = 'Vremensko ograničenje po testu (s)';
$string['timelimit_help'] = 'Koliko sekundi smije trajati jedan test: test koji traje duže pada kao prespor, i kad mu je izlaz tačan. Prazno: bez ograničenja. Od 0.1 do 30. Samo CodeLab runner javlja koliko je test trajao; na Jobeu ovo polje nema učinka i jedino ograničenje je procesorsko vrijeme. Vrijeme se mjeri na serveru i uključuje pokretanje jezika (oko 0.3 sekunde za Javu i C#), pa ostavite prostora iznad vremena dobrog rješenja.';
$string['tolerance'] = 'Tolerancija';
$string['tolerance_help'] = 'Za usporedbu s brojevima: najveća razlika dvaju brojeva koja se još računa kao jednakost, apsolutna ili relativna prema većem broju. S 0.001 3.1416 odgovara 3.1414, a 1000.4 odgovara 1000.';
$string['tooslow'] = 'Prespor: {$a->time} s, ograničenje je {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: odgovor je stranica (index.html); CSS i JS fajlovi pitanja se uzimaju preko elemenata link i script ili se dodaju na kraj. Kod svakog testa je JavaScript asercija koja se izvršava na stranici u jsdom-u, na primjer expect($(\'h1\').textContent).toBe(\'Zdravo\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Pomoćne funkcije: $, $$, text, style, click, type, submit, wait, expect. jsdom nema raspored: veličine i položaji se ne mogu testirati. Pokreni prikazuje stranicu.';

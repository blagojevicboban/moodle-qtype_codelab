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
 * Strings for component 'qtype_codelab', language 'sr_lt'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Dodaj još {no} testa';
$string['aihints'] = 'AI objašnjenja';
$string['aihints_help'] = 'Kada administrator uključi AI objašnjenja grešaka u CodeLab za TinyMCE, učenici ispod poruke kompajlera ili greške svog programa dobijaju dugme koje traži od AI sajta da je objasni. AI dobija uputstvo da nikad ne piše ispravku. Bez ove opcije dugme se u testu nikad ne prikazuje.';
$string['aihints_label'] = 'Učenici mogu da traže od AI da objasni poruku kompajlera ili grešku';
$string['answer'] = 'Program';
$string['answerlabel'] = 'Vaš program ({$a})';
$string['assist'] = 'Pomoć pri kucanju';
$string['badargs'] = 'Najviše 16 argumenata, po jedan u redu, svaki do 256 znakova; SQL ih nema.';
$string['badlimit'] = 'Unesite ceo broj od 1 do {$a}, ili ostavite prazno za podrazumevanu vrednost.';
$string['badregex'] = 'Ovo nije ispravan regularni izraz.';
$string['badtimelimit'] = 'Unesite broj sekundi od 0.1 do 30, ili ostavite prazno za bez ograničenja.';
$string['badtolerance'] = 'Unesite broj 0 ili veći, na primer 0.001.';
$string['blanks_changed'] = 'Zadati deo programa nije onakav kakav je bio.';
$string['blanks_instruction'] = 'Napiši kod na praznim mestima. Ostatak programa je zadat i ne može da se menja.';
$string['blanks_misplaced'] = 'Napiši {{BLANK}} samo u svom redu. Ne može da se koristi zajedno sa opcijom Pronađi grešku.';
$string['blanks_solution'] = 'Rešenje mora da bude ceo početni kod, sa drugačijim redovima samo na mestima {{BLANK}}.';
$string['blanks_unfilled'] = 'Napiši kod na svakom praznom mestu u programu.';
$string['bugline'] = 'Linija sa greškom';
$string['bugline_help'] = 'Broj linije šablona (programa sa greškom) u kojoj je greška, računajući od 1. Studenti biraju ovu liniju među linijama šablona.';
$string['bugsafe'] = 'Linije koje nisu greška';
$string['bugsafe_help'] = 'Linije šablona u kojima sigurno nije greška, na primer 1-3, 7. Studenti ih vide zaključane i ne mogu da ih menjaju, pa imaju manje linija za sumnju; linija sa greškom ostaje slobodna. Ostavite prazno da se ništa ne zaključa.';
$string['bugsafebug'] = 'Linija {$a} je linija sa greškom: ne može biti zaključana.';
$string['bulkcheck'] = 'Provera rešenja CodeLab pitanja';
$string['bulkcheck_again'] = 'Proveri ponovo';
$string['bulkcheck_bank'] = 'Banka pitanja';
$string['bulkcheck_done'] = 'Provereno pitanja: {$a->total}. Sve testove prolazi {$a->ok}, pažnju traži {$a->problems}.';
$string['bulkcheck_finished'] = 'Završeno.';
$string['bulkcheck_intro'] = 'Rešenje svakog od {$a} CodeLab pitanja u bankama pitanja ovog kursa pokreće se na Jobe serveru na testovima tog pitanja, jedno po jedno. Pitanja čije rešenje ne prolazi, ne prevodi se ili ne postoji navode se prva. Rezultati rešenja koja su već proveravana uzimaju se iz keša.';
$string['bulkcheck_none'] = 'U bankama pitanja ovog kursa nema CodeLab pitanja.';
$string['bulkcheck_progress'] = 'Proverava se {$a->done} od {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Rezultat';
$string['bulkcheck_start'] = 'Pokreni proveru';
$string['cachedef_orderchecks'] = 'Vremena poslednjih provera redosleda i izlaza, za ograničenje po minutu';
$string['cachedef_results'] = 'Rezultati testova predatih programa';
$string['check_compile'] = 'Ne prevodi se';
$string['check_failed'] = 'Prolazi {$a->passed} od {$a->total} testova';
$string['check_jobe'] = 'Jobe nije mogao da ga pokrene';
$string['check_nosolution'] = 'Nema rešenja';
$string['check_notests'] = 'Nema testova (ocenjuje nastavnik)';
$string['check_ok'] = 'Prolazi sve testove ({$a->total})';
$string['checker'] = 'Skripta za proveru';
$string['checker_empty'] = 'Napišite skriptu za proveru.';
$string['checker_error'] = 'Skripta za proveru ne radi: {$a}';
$string['checker_help'] = 'Funkcija <code>check(stdin, actual, expected)</code> koja dobija ulaz testa, izlaz programa i očekivani izlaz. Vraća True ili False, broj od 0 do 1 (deo poena testa), ili broj i poruku za učenika. Skripta se izvršava na serveru posle učenikovog programa, najviše 5 sekundi za sve testove zajedno. Učenici je nikad ne vide, samo njene poruke za testove koji nisu skriveni. Kad skripta ne uspe, odgovor ocenjuje nastavnik.';
$string['checker_language'] = 'SQL i HTML pitanja ne mogu da koriste skriptu za proveru.';
$string['checker_limit'] = 'Previše provera izlaza u minutu. Sačekajte malo i pokušajte ponovo.';
$string['checker_noresult'] = 'Skripta se završila bez rezultata.';
$string['checker_unavailable'] = 'Izlazi trenutno nisu mogli da se provere. Pokušajte ponovo za koji trenutak; to ne menja vašu ocenu.';
$string['checkerlang'] = 'Jezik skripte za proveru';
$string['checkfailed'] = 'Program nije mogao da se proveri na serveru (Jobe), pa se ovaj pokušaj ne računa. Pritisnite Proveri ponovo za koji trenutak.';
$string['checkorder'] = 'Proveri redosled';
$string['classanalysis'] = 'Analiza';
$string['classanswers'] = 'Odgovori';
$string['classempty'] = 'Još nema odgovora.';
$string['classemptyoutput'] = '(bez izlaza)';
$string['classexportcsv'] = 'Izvezi CSV';
$string['classgrades'] = 'Ocene (procenti)';
$string['classhidenames'] = 'Sakrij imena';
$string['classmessages'] = 'Najčešće poruke kompajlera';
$string['classnotgraded'] = 'nije ocenjeno';
$string['classother'] = '{$a} odgovora na druge verzije pitanja nije analizirano.';
$string['classpending'] = 'Još {$a} odgovora se proverava; analiza se dopunjuje za trenutak.';
$string['classshownames'] = 'Prikaži imena';
$string['classsimilar'] = 'Slične predaje';
$string['classsimilarnote'] = 'Poređeno lokalno po strukturi koda (bez imena promenljivih, razmaka, komentara i početnog koda); pregledajte odgovore pre odluke.';
$string['classsimilarpart'] = 'Redovi {$a->a} prvog i {$a->b} drugog ({$a->percent} %)';
$string['classstudent'] = 'Učenik {$a}';
$string['classsummary'] = 'Odgovora: {$a->answers} · ne prevodi se: {$a->compile} · greška u testu: {$a->runtime} · preko ograničenja vremena ili memorije: {$a->timelimit}';
$string['classtest'] = 'Test {$a->n}: prolazi {$a->passed} od {$a->total}';
$string['classtesthidden'] = 'Test {$a->n} (skriven): prolazi {$a->passed} od {$a->total}';
$string['classunchecked'] = 'Server nije mogao da proveri {$a} odgovora.';
$string['classwork'] = 'Rad razreda';
$string['classwrong'] = 'Česti pogrešni izlazi:';
$string['codeheader'] = 'Kod';
$string['collapseall'] = 'Sklopi sve';
$string['compare'] = 'Poređenje izlaza';
$string['compare_help'] = 'Kako se izlaz programa poredi sa očekivanim izlazom svakog testa.

* **Tačno**: računa se svaki znak.
* **Razmaci na kraju se ne računaju**: izostavljaju se razmaci na kraju redova i prazni redovi na kraju.
* **Redovi bilo kojim redosledom**: kao prethodno, ali redovi mogu doći bilo kojim redom, za SQL upite bez ORDER BY.
* **Brojevi sa tolerancijom**: izlazi se porede reč po reč, a dva broja su jednaka kada se razlikuju najviše za toleranciju (apsolutno ili u odnosu na veći broj). Razmaci i prelasci u novi red između reči se ne računaju.
* **Regularni izraz**: očekivani izlaz svakog testa je regularni izraz (PCRE) koji mora da odgovara celom izlazu, na primer <code>Zbir: [0-9]+</code>. Prazni očekivani izlazi se popunjavaju iz rešenja kao izrazi koji odgovaraju samo tom izlazu.
* **Skripta za proveru**: vaša skripta kaže koliko je izlaz tačan, za zadatke sa više tačnih izlaza i za deo poena.';
$string['comparison_checker'] = 'Skripta za proveru';
$string['comparison_exact'] = 'Tačno';
$string['comparison_numbers'] = 'Brojevi sa tolerancijom';
$string['comparison_regex'] = 'Regularni izraz';
$string['comparison_spaces'] = 'Razmaci na kraju se ne računaju';
$string['comparison_unordered'] = 'Redovi bilo kojim redosledom (SQL)';
$string['compileerror'] = 'Program ne može da se prevede:';
$string['cputime'] = 'Ograničenje procesorskog vremena (sekunde)';
$string['cputime_help'] = 'Najveće procesorsko vreme jednog pokretanja testa kada se odgovor ocenjuje. Prazno: podešavanje dodatka CodeLab za editor (5 sekundi ako nije menjano). Najviše {$a} sekundi (podešava administrator). Pokreni i Pokreni testove u pokušaju koriste podešavanje sajta.';
$string['distractors'] = 'Linije za zbunjivanje';
$string['distractors_help'] = 'Linije koje se mešaju sa linijama rešenja, a ne pripadaju mu, jedna po redu (na primer pogrešan uslov ili linija koja nije potrebna). Ko ih upotrebi ne prolazi testove.';
$string['expandall'] = 'Rasklopi sve';
$string['failed'] = 'Nije prošao';
$string['findbug'] = 'Pronađi grešku';
$string['findbug_help'] = 'Šablon je program sa jednom greškom, a rešenje je ispravan program. Studenti biraju liniju sa greškom i ispravljaju program. Polovina ocene je za pravu liniju, polovina za ispravku koja prolazi testove. Testovi moraju razlikovati ta dva programa.';
$string['findbug_instruction'] = 'Ovaj program ima jednu grešku. Izaberite liniju u kojoj je, pa ispravite program u uređivaču ispod.';
$string['findbug_label'] = 'Studenti pronalaze liniju sa greškom i ispravljaju je';
$string['findbug_legend'] = 'Linija sa greškom';
$string['findbug_line'] = 'Linija {$a}';
$string['findbug_lineright'] = 'Pronašli ste liniju sa greškom.';
$string['findbug_linewrong'] = 'Greška je u liniji {$a}.';
$string['findbug_noline'] = 'Izaberite liniju sa greškom.';
$string['findbugbadline'] = 'Unesite liniju šablona, od 1 do {$a}.';
$string['findbugbadlinesuggest'] = 'Unesite liniju sa greškom. Šablon i rešenje se razlikuju u liniji: {$a}.';
$string['findbugnosolution'] = 'Pitanje „Pronađi grešku“ zahteva ispravan program kao rešenje.';
$string['findbugnotemplate'] = 'Pitanje „Pronađi grešku“ zahteva šablon: program sa greškom.';
$string['findbugnotests'] = 'Pitanje „Pronađi grešku“ zahteva bar jedan test.';
$string['gaps'] = 'Praznine za dopunjavanje';
$string['gaps_help'] = 'Broj izraza sakrivenih kao praznine u redovima Parsonsovog zadatka (0 samo za ređanje). Učenici ih dopunjavaju dok slažu redosled.';
$string['gaps_none'] = '0 (samo ređanje)';
$string['generator'] = 'Generator ulaza (Python)';
$string['generator_help'] = 'Nekoliko redova Pythona koji ispisuju jedan nasumičan ulaz zadatka, na primer: n = random.randint(1, 100); print(n); print(*[random.randint(-50, 50) for _ in range(n)]). Provera nasumičnim ulazima ga pokreće 20 puta, svaki put sa drugim semenom, pokreće referentno rešenje na svakom ulazu i prikazuje ulaze na kojima ono pada. Generator se ne čuva; ulaze koje želite dodajte kao testove.';
$string['hiddensummary'] = 'Prošlo skrivenih testova: {$a->passed} od {$a->total}';
$string['history'] = 'Istorija pisanja';
$string['history_help'] = 'Dok učenik odgovara, snimci koda se čuvaju uz pokušaj: na svakih 25 sekundi kada se kod promeni, odmah kada se odjednom ubaci više od 50 znakova (lepljenje) i pri svakom Pokreni i Proveri. U pregledu nastavnici koji vide izveštaje kviza dobijaju vremensku liniju odgovora sa označenim velikim ubacivanjima. Učenicima se kaže da se beleži. Ništa se ne čuva van pokušaja.';
$string['history_label'] = 'Beleži kako se piše odgovor, za vremensku liniju u pregledu';
$string['historychecks'] = 'Provere';
$string['historycode'] = 'Kod u izabranom snimku';
$string['historycompare'] = 'Uporedi sa';
$string['historycompare_final'] = 'Konačnim odgovorom';
$string['historycompare_previous'] = 'Prethodnim stanjem';
$string['historycompare_start'] = 'Početkom (šablonom)';
$string['historyfixes'] = 'Korišćene brze popravke';
$string['historyinsert'] = 'Ubačeno odjednom: {$a} znakova';
$string['historyminutes'] = 'Minuta od prvog do poslednjeg snimka';
$string['historynotice'] = 'Način na koji pišete ovaj odgovor (snimci koda) čuva se uz pokušaj za vašeg nastavnika.';
$string['historypasted'] = 'Deo odgovora ubačen odjednom';
$string['historypastes'] = 'Velika ubacivanja';
$string['historypos'] = 'Snimak {$a->number} od {$a->total}, {$a->time} posle prvog';
$string['historyruns'] = 'Pokretanja';
$string['historysetting'] = 'Istorija pisanja';
$string['historysetting_desc'] = 'Beleži kako se pišu odgovori u pitanjima kojima je opcija uključena. Isključeno: na ovom sajtu se ništa ne beleži.';
$string['historyslider'] = 'Snimak';
$string['historytitle'] = 'Kako je odgovor pisan (snimaka: {$a})';
$string['historywarning'] = 'Više od pola ovog odgovora ubačeno je odjednom (nalepljeno ili prevučeno).';
$string['httpneedsrunner'] = 'Test HTTP servera (request) moguć je samo kada se programi ovog jezika ocenjuju na CodeLab runner-u.';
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
$string['lockframe'] = 'Prikaži kod pre i posle';
$string['lockframe_help'] = 'Isključeno (podrazumevano): kod pre i posle odgovora je skriven i dodaje se kad se program pokrene. Uključeno: učenici ga vide kao zaključane redove oko mesta na kome pišu. Mogu da ga čitaju ali ne i da ga menjaju, a kao odgovor se čuvaju samo njihovi redovi. Ne važi za SQL, Parsonsove zadatke, Pronađi grešku i pitanja sa datotekama.';
$string['lockframe_label'] = 'Učenici vide kod pre i posle, zaključan';
$string['lockframe_locked'] = 'Ovaj deo programa je zaključan.';
$string['maxcputime'] = 'Najveće procesorsko vreme pitanja';
$string['maxcputime_desc'] = 'Pitanja ne mogu da traže od Jobe servera više procesorskog vremena od ovoga, u sekundama po pokretanju.';
$string['maxmemory'] = 'Najveća memorija pitanja';
$string['maxmemory_desc'] = 'Pitanja ne mogu da traže od Jobe servera više memorije od ove, u MB po pokretanju.';
$string['memorylimit'] = 'Ograničenje memorije (MB)';
$string['memorylimit_help'] = 'Najveća memorija jednog pokretanja testa kada se odgovor ocenjuje. Prazno: podrazumevana vrednost Jobe servera. Najviše {$a} MB (podešava administrator). Jezik kome treba više za pokretanje (JavaScript traži 1000 MB) dobija koliko mu treba. Na CodeLab runneru ovo ograničenje ne važi za Java, C# i JavaScript: tamo uvek dobijaju 256 MB memorije za objekte (heap).';
$string['noanswer'] = 'Najpre napišite program.';
$string['noassist'] = 'Isključi dopunjavanje koda i savete (za kontrolne zadatke)';
$string['noexpected'] = 'Upišite očekivani izlaz ili rešenje iz kog će se izračunati.';
$string['nopaste'] = 'Lepljenje';
$string['nopaste_help'] = 'Učenici ne mogu da nalepe ili spuste tekst u uređivač, pa moraju da otkucaju svoj program. Kucanje, poništavanje i premeštanje redova unutar uređivača i dalje rade. Ovo odvraća od kopiranja sa drugih stranica tokom testa, ali nije potpuna zaštita: učenik koji isključi skripte u pregledaču i dalje može da nalepi tekst, zato ga kombinujte sa izveštajem o sličnosti u analizi odeljenja.';
$string['nopaste_label'] = 'Blokiraj lepljenje i spuštanje teksta u uređivač';
$string['nopastenotice'] = 'Lepljenje je isključeno za ovo pitanje. Otkucajte svoj program.';
$string['notes_line'] = 'Red';
$string['notes_remove'] = 'Ukloni';
$string['notes_save'] = 'Sačuvaj napomenu';
$string['notes_text'] = 'Napomena (prazna je uklanja)';
$string['notes_title'] = 'Napomene nastavnika ispod redova odgovora';
$string['noteslimit'] = 'Ovaj odgovor ima previše napomena.';
$string['ordercheck'] = 'Provera redosleda';
$string['ordercheck_help'] = 'Učenici mogu da pritisnu Proveri redosled da vide koliko je redova na svom mestu, nikad koji. Red je na svom mestu kada pripada najdužem zajedničkom nizu njihovih redova i redova rešenja (u Pythonu i na istom uvlačenju); razmaci se ne računaju, a redovi-zamke nikad nisu na mestu. Sa delom ocene: odgovor koji ne prolazi testove dobija do polovine ocene za redove na svom mestu. Punu ocenu i dalje određuju testovi.';
$string['ordercheck_off'] = 'Ne';
$string['ordercheck_on'] = 'Da';
$string['ordercheck_partial'] = 'Da, sa delom ocene za redosled';
$string['ordercheckfailed'] = 'Redosled nije mogao da se proveri.';
$string['orderchecklimit'] = 'Previše provera redosleda u minut. Sačekajte malo i pokušajte ponovo.';
$string['orderresult'] = 'Redova na svom mestu: {$a->placed} od {$a->total}';
$string['outfilemissing'] = 'Program nije upisao fajl {$a}.';
$string['outfilename'] = 'Fajl {$a}';
$string['outfileneedsrunner'] = 'Izlazni fajl može da se proveri samo kada se programi ovog jezika ocenjuju na CodeLab runner-u (ne za SQL i HTML).';
$string['params'] = 'Parametri';
$string['params_badline'] = 'Red {$a} nije ispravan. Primeri: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Ostavite očekivani izlaz prazan da bi se računao za svaku varijantu.';
$string['params_count'] = 'Broj varijanti';
$string['params_help'] = 'Svaki učenik dobija druge vrednosti. Napišite po jedan parametar u redu i stavite {{k}} u tekst pitanja, kod i testove. Opseg, spisak vrednosti ili vrednosti koje idu zajedno: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Očekivane izlaze ostavite prazne: rešenje ih računa za svaku varijantu.';
$string['params_newvalues'] = 'Nove vrednosti';
$string['params_nooutput'] = 'očekivani izlaz nije mogao da se izračuna, pa pitanje nije sačuvano. {$a}';
$string['params_regrade'] = 'Nova verzija pitanja nema varijantu sa vrednostima iz ovog pokušaja.';
$string['params_toomany'] = 'Varijanti: {$a->variants}, testova: {$a->tests}, što je {$a->runs} pokretanja rešenja, a dozvoljeno je {$a->max}. Izaberite manje varijanti ili testova.';
$string['params_undeclared'] = 'Ove oznake nisu parametri i ostaju kakve jesu:';
$string['params_unused'] = 'Ne koristi se u pitanju: {$a}';
$string['params_variant'] = 'Varijanta {$a->number} ({$a->values})';
$string['parsons'] = 'Parsonsov zadatak';
$string['parsons_help'] = 'Učenici ne pišu program: dobijaju izmešane linije rešenja i linije za zbunjivanje i ređaju ih (u Python-u i sa pravim uvlačenjem). Program koji tako slože ocenjuje se testovima kao i obično.';
$string['parsons_label'] = 'Odgovor se daje ređanjem linija rešenja';
$string['parsonsadd'] = 'Dodaj u program: {$a}';
$string['parsonsanswer'] = 'Vaš program';
$string['parsonsdown'] = 'Pomeri dole';
$string['parsonsgap'] = 'Praznina u redu {$a}';
$string['parsonshint'] = 'Prevucite linije u svoj program pravim redom ili kliknite liniju da je dodate na kraj. Neke linije možda nisu potrebne.';
$string['parsonsindent'] = 'Uvuci';
$string['parsonsnosolution'] = 'Parsonsovom zadatku treba rešenje: njegove linije učenici ređaju.';
$string['parsonsoutdent'] = 'Izvuci';
$string['parsonspool'] = 'Linije';
$string['parsonsprogram'] = 'Program od vaših linija (Run, Step i testovi koriste njega):';
$string['parsonsremove'] = 'Vrati u linije';
$string['parsonsup'] = 'Pomeri gore';
$string['partial'] = 'Delimično tačno: {$a}%';
$string['passed'] = 'Prošao';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Učenik piše program u editoru koda. Ako pitanje ima testove, program se izvršava na Jobe serveru sa ulazom svakog testa, a ocena je udeo testova sa tačnim izlazom. Bez testova ocenjuje nastavnik.';
$string['pluginnameadding'] = 'Dodavanje CodeLab pitanja';
$string['pluginnameediting'] = 'Izmena CodeLab pitanja';
$string['pluginnamesummary'] = 'Učenik piše program u jeziku C, C++, Python, Java ili C#.';
$string['predict'] = 'Predvidi izlaz';
$string['predict_empty'] = 'Napiši izlaz za svaki ulaz.';
$string['predict_help'] = 'Početni kod je program. Učenici ga čitaju i pišu šta ispisuje za ulaz svakog testa; ne mogu da ga pokrenu dok ne završe. Svaki test vredi prema svojoj težini, a prikazuju se svi testovi, i skriveni. Ostavi očekivane izlaze prazne da se uzmu iz programa. U pregledu, gde se vidi tačan odgovor, učenici mogu da pokrenu program i prođu kroz njega korak po korak.';
$string['predict_instruction'] = 'Pročitaj program i napiši šta ispisuje.';
$string['predict_label'] = 'Učenici čitaju program i pišu njegov izlaz';
$string['predict_language'] = 'Predvidi izlaz nije za SQL i HTML/CSS/JS pitanja.';
$string['predict_nooutput'] = 'Izlaz nije mogao da se uzme iz programa. Proveri program i ulaze ili sam upiši očekivane izlaze.';
$string['predict_noprogram'] = 'Napiši program u polju Početni kod.';
$string['predict_output'] = 'Šta program ispisuje';
$string['predict_step'] = 'Pokreni program ili prođi kroz njega korak po korak da vidiš kako je došao do izlaza.';
$string['predict_summary'] = 'Tačni izlazi: {$a->passed} od {$a->total}';
$string['predict_yours'] = 'Tvoj izlaz';
$string['prefix'] = 'Kod ispred';
$string['prefix_help'] = 'Kod koji se dodaje ispred učenikovog programa pri izvršavanju, na primer #include redovi ili početak klase. Učenici ga ne vide u editoru.';
$string['privacy:metadata:history'] = 'Način na koji je odgovor pisan (snimci koda sa vremenima) čuva se uz pokušaj pitanja u question engine-u, koji ga izvozi i briše zajedno sa pokušajem.';
$string['privacy:metadata:jobe'] = 'Odgovori se šalju Jobe serveru koji je podesio administrator, da se izvrše na testovima pitanja. Same odgovore čuva sistem pitanja.';
$string['privacy:metadata:jobe:code'] = 'Program koji je učenik napisao';
$string['privacy:metadata:jobe:stdin'] = 'Ulaz testa';
$string['privacy:metadata:notes'] = 'Napomene nastavnika ispod redova odgovora učenika u pregledu testa.';
$string['privacy:metadata:notes:line'] = 'Red odgovora ispod kog stoji napomena';
$string['privacy:metadata:notes:note'] = 'Tekst napomene';
$string['privacy:metadata:notes:timecreated'] = 'Kada je napomena napisana';
$string['privacy:metadata:notes:usageid'] = 'Pokušaj testa (upotreba pitanja) kome napomena pripada';
$string['privacy:metadata:notes:userid'] = 'Nastavnik koji je napisao napomenu';
$string['privacy:metadata:pyodide'] = 'Kad Python radi u pregledaču tokom pokušaja (Pokreni i Korak), pregledač učenika učitava Pyodide (Python interpreter) sa adrese koju je podesio administrator, podrazumevano sa jsDelivr CDN-a. Odgovor i ulaz se ne šalju.';
$string['privacy:metadata:pyodide:ipaddress'] = 'IP adresa pregledača učenika, kao pri svakom preuzimanju';
$string['privacy:metadata:runner'] = 'Kada administrator podesi CodeLab runner (sopstveni ili hostovani), odgovori se šalju na njega da se izvrše na testovima pitanja (SQL uvek, ostali jezici kada je runner server za izvršavanje i ocenjivanje), a Pokreni u pokušaju izvršava program na njemu dok učenik kuca ulaz. Runner čuva program samo dok radi. Same odgovore čuva sistem pitanja.';
$string['privacy:metadata:runner:code'] = 'Program koji je učenik napisao';
$string['privacy:metadata:runner:stdin'] = 'Ulaz testa, ili ulaz koji učenik kuca';
$string['privacy:metadata:runner:userid'] = 'Identifikator učenika, u potpisanom tokenu za Pokreni u pokušaju, radi ograničenja broja programa koje jedan korisnik pokreće istovremeno';
$string['randomallok'] = 'Referentno rešenje je radilo bez grešaka na svih {$a} ulaza.';
$string['randomfailed'] = 'Referentno rešenje je palo na {$a} ulaza (označeni crveno).';
$string['randomgeneratorfailed'] = 'Generator je pao: {$a}';
$string['randomnogenerator'] = 'Prvo napišite generator ulaza u Pythonu (napredno polje iznad).';
$string['rowsextra'] = 'Redovi koji ne bi trebalo da postoje ({$a})';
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
$string['sandboxfailed'] = 'Program nije mogao da se proveri na serveru (Jobe). Oceniće ga nastavnik.';
$string['savefailing'] = 'Sačuvaj i ako rešenje ne prolazi testove';
$string['showtests'] = 'Testovi u pokušaju';
$string['showtests_desc'] = 'Učenici mogu da pokrenu testove koji nisu skriveni pre predaje';
$string['solution'] = 'Rešenje';
$string['solution_help'] = 'Nastavnikov program. Prazni očekivani izlazi testova popunjavaju se njegovim izvršavanjem pri čuvanju pitanja; učenici ga u pregledu vide kao tačan odgovor.';
$string['solutioncheck'] = 'Provera rešenja';
$string['solutioncheck_help'] = 'Kada se pitanje čuva, rešenje se pokreće na Jobe serveru sa ulazom svakog testa koji ima očekivani izlaz, i pitanje se čuva samo ako ih sve prođe. Označite ovo polje da biste ga ipak sačuvali, na primer dok još pišete testove. Kada Jobe nije dostupan, pitanje se čuva bez provere.';
$string['solutionfails'] = 'Rešenje ne prolazi ovaj test. Njegov izlaz: {$a}';
$string['solutionis'] = 'Jedno rešenje:';
$string['solutionnocompile'] = 'Rešenje se ne prevodi: {$a}';
$string['suffix'] = 'Kod iza';
$string['suffix_help'] = 'Kod koji se dodaje iza učenikovog programa pri izvršavanju, na primer funkcija main koja poziva učenikovu funkciju ili kraj klase. Učenici ga ne vide u editoru.';
$string['suggestadd'] = 'Dodaj izabrane kao testove';
$string['suggestadded'] = 'Dodato testova: {$a} (skriveni, težina 1). Sačuvajte pitanje da biste ih zadržali.';
$string['suggestai'] = 'Predloži granične slučajeve (AI)';
$string['suggestfailed'] = 'AI nije mogao da se pita: {$a}';
$string['suggesting'] = 'Pokreće se referentno rešenje na ulazima…';
$string['suggestinput'] = 'Ulaz';
$string['suggestnoai'] = 'AI sajta ne može da se koristi ovde.';
$string['suggestnone'] = 'AI nije dao ulaze koji mogu da se koriste.';
$string['suggestnoroom'] = 'Nema dovoljno praznih testova: dodajte prazna polja za još {$a} testova ispod i dodajte ponovo.';
$string['suggestnosolution'] = 'Prvo napišite referentno rešenje.';
$string['suggestoutput'] = 'Izlaz referentnog rešenja';
$string['suggestpolicy'] = 'Prihvatite pravila korišćenja AI-ja na sajtu da biste ga koristili.';
$string['suggestrandom'] = 'Proveri nasumičnim ulazima';
$string['suggestrunfailed'] = 'Referentno rešenje je palo na ovom ulazu:';
$string['template'] = 'Početni kod';
$string['template_help'] = 'Kod od kog učenici počinju u editoru; može da bude prazan. Za dopunjavanje koda napiši ceo program i stavi {{BLANK}} samo u red svuda gde učenici treba da pišu; ostatak je za njih zaključan.';
$string['test'] = 'Test';
$string['testarguments'] = 'Argumenti';
$string['testcalln'] = 'Test {no}: poziv funkcije';
$string['testcalln_help'] = 'Funkcija iz odgovora, njeni argumenti i očekivani rezultat, napisani na jeziku pitanja. Od njih nastaje kod testa sa jednom proverom (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), koji možete da menjate. Ova tri polja se ne čuvaju. U Java, C# (<code>AssertEq</code>…), JavaScript-u i TypeScript-u kod testa može da koristi <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> poredi nizove i objekte po vrednosti.';
$string['testcode'] = 'Kod testa';
$string['testcode_help'] = 'Kod koji se izvršava u ovom testu, na primer poziv funkcije koju piše učenik: <code>printf("%d\\n", zbir(2, 3));</code> ili <code>print(zbir(2, 3))</code>. Može biti prazan.

* Ako kod posle učenikovog programa ima oznaku <code>{{TEST}}</code>, na primer u funkciji main koju vi pišete, kod testa dolazi na njeno mesto.
* Inače C ili C++ program bez funkcije main dobija je: <code>int main(void) { kod testa return 0; }</code>.
* U ostalim jezicima kod testa se dodaje na kraj programa.
* U JavaScript-u i TypeScript-u kod testa koji poziva <code>request(</code> testira HTTP server koji program pokreće, na primer <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (potreban je CodeLab runner).

Test može imati i ulaz. Učenici vide kod testova koji nisu skriveni.';
$string['testcoden'] = 'Test {no}: kod testa';
$string['testexpected'] = 'Očekivani izlaz';
$string['testfailed'] = 'Test {$a}: nije prošao';
$string['testfunction'] = 'Funkcija';
$string['testgot'] = 'Izlaz';
$string['testhidden'] = 'Skriven od učenika';
$string['testinputn'] = 'Test {no}: ulaz';
$string['testoutexpected'] = 'Očekivani sadržaj izlaznog fajla';
$string['testoutfile'] = 'Izlazni fajl';
$string['testoutfile_help'] = 'Ime fajla koji program treba da upiše, na primer <code>results.csv</code>. Test prolazi kada su i ispis i sadržaj ovog fajla očekivani; porede se na isti način. Ostavite sadržaj prazan da bi se uzeo iz rešenja. Potreban je CodeLab runner.';
$string['testpartial'] = 'Test {$a->number}: tačno {$a->percent}%';
$string['testpassed'] = 'Test {$a}: prošao';
$string['testresult'] = 'Očekivani rezultat';
$string['tests'] = 'Testovi';
$string['tests_desc'] = 'Svaki test daje programu ulaz i poredi njegov izlaz sa očekivanim. Ostavite očekivani izlaz prazan da se uzme iz rešenja. Bez testova odgovore ocenjuje nastavnik.';
$string['testsetupn'] = 'Podaci za ovaj test (SQL)';
$string['testsetupn_help'] = 'SQL koji se izvršava posle skrivenog koda pre odgovora i pre samog odgovora, na primer INSERT, UPDATE ili DELETE probnih redova. Sa različitim podacima u svakom testu isti upit se proverava na više skupova podataka, pa odgovor koji samo prepisuje očekivane redove ne prolazi. Označite SQL: poredi samo izlaz koda testa kada odgovor menja bazu (INSERT, UPDATE, DELETE, CREATE TABLE): tada kod testa (na primer SELECT * FROM book ORDER BY id) prikazuje stanje baze i poredi se samo njegov izlaz.';
$string['testsof'] = 'Prošlo {$a->passed} od {$a->total} testova';
$string['teststatecheck'] = 'SQL: poredi samo izlaz koda testa';
$string['teststdin'] = 'Ulaz';
$string['testsummary'] = 'Prošlo testova: {$a->passed} od {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Težina';
$string['timelimit'] = 'Vremensko ograničenje po testu (s)';
$string['timelimit_help'] = 'Koliko sekundi sme da traje jedan test: test koji traje duže pada kao prespor, i kada mu je izlaz tačan. Prazno: bez ograničenja. Od 0.1 do 30. Samo CodeLab runner javlja koliko je test trajao; na Jobe-u ovo polje nema dejstva i jedino ograničenje je procesorsko vreme. Vreme se meri na serveru i uključuje pokretanje jezika (oko 0.3 sekunde za Javu i C#), pa ostavite prostora iznad vremena dobrog rešenja.';
$string['tolerance'] = 'Tolerancija';
$string['tolerance_help'] = 'Za poređenje brojeva: najveća razlika dva broja koja se još računaju kao jednaki, apsolutno ili u odnosu na veći broj. Sa 0.001, 3.1416 odgovara 3.1414, a 1000.4 odgovara 1000.';
$string['tooslow'] = 'Prespor: {$a->time} s, ograničenje je {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: odgovor je stranica (index.html); CSS i JS fajlovi pitanja se uzimaju preko elemenata link i script ili se dodaju na kraj. Kod svakog testa je JavaScript asercija koja se izvršava na stranici u jsdom-u, na primer expect($(\'h1\').textContent).toBe(\'Zdravo\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Pomoćne funkcije: $, $$, text, style, click, type, submit, wait, expect. jsdom nema raspored: veličine i položaji ne mogu da se testiraju. Pokreni prikazuje stranicu učeniku.';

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
 * Strings for component 'qtype_codelab', language 'sr_cr'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Додај још {no} теста';
$string['aihints'] = 'AI објашњења';
$string['aihints_help'] = 'Када администратор укључи AI објашњења грешака у CodeLab за TinyMCE, ученици испод поруке компајлера или грешке свог програма добијају дугме које тражи од AI сајта да је објасни. AI добија упутство да никад не пише исправку. Без ове опције дугме се у тесту никад не приказује.';
$string['aihints_label'] = 'Ученици могу да траже од AI да објасни поруку компајлера или грешку';
$string['answer'] = 'Програм';
$string['answerlabel'] = 'Ваш програм ({$a})';
$string['assist'] = 'Помоћ при куцању';
$string['badargs'] = 'Највише 16 аргумената, по један у реду, сваки до 256 знакова; SQL их нема.';
$string['badlimit'] = 'Унесите цео број од 1 до {$a}, или оставите празно за подразумевану вредност.';
$string['badregex'] = 'Ово није исправан регуларни израз.';
$string['badtimelimit'] = 'Унесите број секунди од 0.1 до 30, или оставите празно за без ограничења.';
$string['badtolerance'] = 'Унесите број 0 или већи, на пример 0.001.';
$string['blanks_changed'] = 'Задати део програма није онакав какав је био.';
$string['blanks_instruction'] = 'Напиши код на празним местима. Остатак програма је задат и не може да се мења.';
$string['blanks_misplaced'] = 'Напиши {{BLANK}} само у свом реду. Не може да се користи заједно са опцијом Пронађи грешку.';
$string['blanks_solution'] = 'Решење мора да буде цео почетни код, са другачијим редовима само на местима {{BLANK}}.';
$string['blanks_unfilled'] = 'Напиши код на сваком празном месту у програму.';
$string['bugline'] = 'Линија са грешком';
$string['bugline_help'] = 'Број линије шаблона (програма са грешком) у којој је грешка, рачунајући од 1. Студенти бирају ову линију међу линијама шаблона.';
$string['bugsafe'] = 'Линије које нису грешка';
$string['bugsafe_help'] = 'Линије шаблона у којима сигурно није грешка, на пример 1-3, 7. Студенти их виде закључане и не могу да их мењају, па имају мање линија за сумњу; линија са грешком остаје слободна. Оставите празно да се ништа не закључа.';
$string['bugsafebug'] = 'Линија {$a} је линија са грешком: не може бити закључана.';
$string['bulkcheck'] = 'Провера решења CodeLab питања';
$string['bulkcheck_again'] = 'Провери поново';
$string['bulkcheck_bank'] = 'Банка питања';
$string['bulkcheck_done'] = 'Проверено питања: {$a->total}. Све тестове пролази {$a->ok}, пажњу тражи {$a->problems}.';
$string['bulkcheck_finished'] = 'Завршено.';
$string['bulkcheck_intro'] = 'Решење сваког од {$a} CodeLab питања у банкама питања овог курса покреће се на Jobe серверу на тестовима тог питања, једно по једно. Питања чије решење не пролази, не преводи се или не постоји наводе се прва. Резултати решења која су већ проверавана узимају се из кеша.';
$string['bulkcheck_none'] = 'У банкама питања овог курса нема CodeLab питања.';
$string['bulkcheck_progress'] = 'Проверава се {$a->done} од {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Резултат';
$string['bulkcheck_start'] = 'Покрени проверу';
$string['cachedef_orderchecks'] = 'Времена последњих провера редоследа и излаза, за ограничење по минуту';
$string['cachedef_results'] = 'Резултати тестова предатих програма';
$string['check_compile'] = 'Не преводи се';
$string['check_failed'] = 'Пролази {$a->passed} од {$a->total} тестова';
$string['check_jobe'] = 'Jobe није могао да га покрене';
$string['check_nosolution'] = 'Нема решења';
$string['check_notests'] = 'Нема тестова (оцењује наставник)';
$string['check_ok'] = 'Пролази све тестове ({$a->total})';
$string['checker'] = 'Скрипта за проверу';
$string['checker_empty'] = 'Напишите скрипту за проверу.';
$string['checker_error'] = 'Скрипта за проверу не ради: {$a}';
$string['checker_help'] = 'Функција <code>check(stdin, actual, expected)</code> која добија улаз теста, излаз програма и очекивани излаз. Враћа True или False, број од 0 до 1 (део поена теста), или број и поруку за ученика. Скрипта се извршава на серверу после учениковог програма, највише 5 секунди за све тестове заједно. Ученици је никад не виде, само њене поруке за тестове који нису скривени. Кад скрипта не успе, одговор оцењује наставник.';
$string['checker_language'] = 'SQL и HTML питања не могу да користе скрипту за проверу.';
$string['checker_limit'] = 'Превише провера излаза у минуту. Сачекајте мало и покушајте поново.';
$string['checker_noresult'] = 'Скрипта се завршила без резултата.';
$string['checker_unavailable'] = 'Излази тренутно нису могли да се провере. Покушајте поново за који тренутак; то не мења вашу оцену.';
$string['checkerlang'] = 'Језик скрипте за проверу';
$string['checkfailed'] = 'Програм није могао да се провери на серверу (Jobe), па се овај покушај не рачуна. Притисните Провери поново за који тренутак.';
$string['checkorder'] = 'Провери редослед';
$string['classanalysis'] = 'Анализа';
$string['classanswers'] = 'Одговори';
$string['classempty'] = 'Још нема одговора.';
$string['classemptyoutput'] = '(без излаза)';
$string['classexportcsv'] = 'Извези CSV';
$string['classgrades'] = 'Оцене (проценти)';
$string['classhidenames'] = 'Сакриј имена';
$string['classmessages'] = 'Најчешће поруке компајлера';
$string['classnotgraded'] = 'није оцењено';
$string['classother'] = '{$a} одговора на друге верзије питања није анализирано.';
$string['classpending'] = 'Још {$a} одговора се проверава; анализа се допуњује за тренутак.';
$string['classshownames'] = 'Прикажи имена';
$string['classsimilar'] = 'Сличне предаје';
$string['classsimilarnote'] = 'Поређено локално по структури кода (без имена променљивих, размака, коментара и почетног кода); прегледајте одговоре пре одлуке.';
$string['classsimilarpart'] = 'Редови {$a->a} првог и {$a->b} другог ({$a->percent} %)';
$string['classstudent'] = 'Ученик {$a}';
$string['classsummary'] = 'Одговора: {$a->answers} · не преводи се: {$a->compile} · грешка у тесту: {$a->runtime} · преко ограничења времена или меморије: {$a->timelimit}';
$string['classtest'] = 'Тест {$a->n}: пролази {$a->passed} од {$a->total}';
$string['classtesthidden'] = 'Тест {$a->n} (скривен): пролази {$a->passed} од {$a->total}';
$string['classunchecked'] = 'Сервер није могао да провери {$a} одговора.';
$string['classwork'] = 'Рад разреда';
$string['classwrong'] = 'Чести погрешни излази:';
$string['codeheader'] = 'Код';
$string['collapseall'] = 'Склопи све';
$string['compare'] = 'Поређење излаза';
$string['compare_help'] = 'Како се излаз програма пореди са очекиваним излазом сваког теста.

* **Тачно**: рачуна се сваки знак.
* **Размаци на крају се не рачунају**: изостављају се размаци на крају редова и празни редови на крају.
* **Редови било којим редоследом**: као претходно, али редови могу доћи било којим редом, за SQL упите без ORDER BY.
* **Бројеви са толеранцијом**: излази се пореде реч по реч, а два броја су једнака када се разликују највише за толеранцију (апсолутно или у односу на већи број). Размаци и преласци у нови ред између речи се не рачунају.
* **Регуларни израз**: очекивани излаз сваког теста је регуларни израз (PCRE) који мора да одговара целом излазу, на пример <code>Збир: [0-9]+</code>. Празни очекивани излази се попуњавају из решења као изрази који одговарају само том излазу.
* **Скрипта за проверу**: ваша скрипта каже колико је излаз тачан, за задатке са више тачних излаза и за део поена.';
$string['comparison_checker'] = 'Скрипта за проверу';
$string['comparison_exact'] = 'Тачно';
$string['comparison_numbers'] = 'Бројеви са толеранцијом';
$string['comparison_regex'] = 'Регуларни израз';
$string['comparison_spaces'] = 'Размаци на крају се не рачунају';
$string['comparison_unordered'] = 'Редови било којим редоследом (SQL)';
$string['compileerror'] = 'Програм не може да се преведе:';
$string['cputime'] = 'Ограничење процесорског времена (секунде)';
$string['cputime_help'] = 'Највеће процесорско време једног покретања теста када се одговор оцењује. Празно: подешавање додатка CodeLab за едитор (5 секунди ако није мењано). Највише {$a} секунди (подешава администратор). Покрени и Покрени тестове у покушају користе подешавање сајта.';
$string['distractors'] = 'Линије за збуњивање';
$string['distractors_help'] = 'Линије које се мешају са линијама решења, а не припадају му, једна по реду (на пример погрешан услов или линија која није потребна). Ко их употреби не пролази тестове.';
$string['expandall'] = 'Расклопи све';
$string['failed'] = 'Није прошао';
$string['findbug'] = 'Пронађи грешку';
$string['findbug_help'] = 'Шаблон је програм са једном грешком, а решење је исправан програм. Студенти бирају линију са грешком и исправљају програм. Половина оцене је за праву линију, половина за исправку која пролази тестове. Тестови морају разликовати та два програма.';
$string['findbug_instruction'] = 'Овај програм има једну грешку. Изаберите линију у којој је, па исправите програм у уређивачу испод.';
$string['findbug_label'] = 'Студенти проналазе линију са грешком и исправљају је';
$string['findbug_legend'] = 'Линија са грешком';
$string['findbug_line'] = 'Линија {$a}';
$string['findbug_lineright'] = 'Пронашли сте линију са грешком.';
$string['findbug_linewrong'] = 'Грешка је у линији {$a}.';
$string['findbug_noline'] = 'Изаберите линију са грешком.';
$string['findbugbadline'] = 'Унесите линију шаблона, од 1 до {$a}.';
$string['findbugbadlinesuggest'] = 'Унесите линију са грешком. Шаблон и решење се разликују у линији: {$a}.';
$string['findbugnosolution'] = 'Питање „Пронађи грешку“ захтева исправан програм као решење.';
$string['findbugnotemplate'] = 'Питање „Пронађи грешку“ захтева шаблон: програм са грешком.';
$string['findbugnotests'] = 'Питање „Пронађи грешку“ захтева бар један тест.';
$string['gaps'] = 'Празнине за допуњавање';
$string['gaps_help'] = 'Број израза сакривених као празнине у редовима Парсонсовог задатка (0 само за ређање). Ученици их допуњавају док слажу редослед.';
$string['gaps_none'] = '0 (само ређање)';
$string['generator'] = 'Генератор улаза (Python)';
$string['generator_help'] = 'Неколико редова Python-а који исписују један насумичан улаз задатка, на пример: n = random.randint(1, 100); print(n); print(*[random.randint(-50, 50) for _ in range(n)]). Провера насумичним улазима га покреће 20 пута, сваки пут са другим семеном, покреће референтно решење на сваком улазу и приказује улазе на којима оно пада. Генератор се не чува; улазе које желите додајте као тестове.';
$string['hiddensummary'] = 'Прошло скривених тестова: {$a->passed} од {$a->total}';
$string['history'] = 'Историја писања';
$string['history_help'] = 'Док ученик одговара, снимци кода се чувају уз покушај: на сваких 25 секунди када се код промени, одмах када се одједном убаци више од 50 знакова (лепљење) и при сваком Покрени и Провери. У прегледу наставници који виде извештаје квиза добијају временску линију одговора са означеним великим убацивањима. Ученицима се каже да се бележи. Ништа се не чува ван покушаја.';
$string['history_label'] = 'Бележи како се пише одговор, за временску линију у прегледу';
$string['historychecks'] = 'Провере';
$string['historycode'] = 'Код у изабраном снимку';
$string['historycompare'] = 'Упореди са';
$string['historycompare_final'] = 'Коначним одговором';
$string['historycompare_previous'] = 'Претходним стањем';
$string['historycompare_start'] = 'Почетком (шаблоном)';
$string['historyfixes'] = 'Коришћене брзе поправке';
$string['historyinsert'] = 'Убачено одједном: {$a} знакова';
$string['historyminutes'] = 'Минута од првог до последњег снимка';
$string['historynotice'] = 'Начин на који пишете овај одговор (снимци кода) чува се уз покушај за вашег наставника.';
$string['historypasted'] = 'Део одговора убачен одједном';
$string['historypastes'] = 'Велика убацивања';
$string['historypos'] = 'Снимак {$a->number} од {$a->total}, {$a->time} после првог';
$string['historyruns'] = 'Покретања';
$string['historysetting'] = 'Историја писања';
$string['historysetting_desc'] = 'Бележи како се пишу одговори у питањима којима је опција укључена. Искључено: на овом сајту се ништа не бележи.';
$string['historyslider'] = 'Снимак';
$string['historytitle'] = 'Како је одговор писан (снимака: {$a})';
$string['historywarning'] = 'Више од пола овог одговора убачено је одједном (налепљено или превучено).';
$string['httpneedsrunner'] = 'Тест HTTP сервера (request) могућ је само када се програми овог језика оцењују на CodeLab runner-у.';
$string['importcr'] = 'Увоз из CodeRunner XML-а';
$string['importcr_category'] = 'Циљна категорија питања';
$string['importcr_done'] = 'Увезено {$a->converted} CodeLab питања ({$a->skipped} прескочено).';
$string['importcr_failed'] = 'Moodle XML увозник је пријавио грешку ({$a->converted} преведено, {$a->skipped} прескочено).';
$string['importcr_file'] = 'CodeRunner Moodle XML фајл';
$string['importcr_intro'] = 'Отпремите Moodle XML фајл извезен из CodeRunner-а. Подржана C, C++, Python, Java, C#, JavaScript, PHP, Pascal, SQL и остала стандардна питања биће директно преведена у CodeLab питања у изабраној категорији.';
$string['importcr_invalid'] = 'Отпремљени фајл није исправан Moodle XML извоз квиза.';
$string['importcr_none'] = 'У отпремљеном XML фајлу није пронађено ниједно подржано CodeRunner питање.';
$string['importcr_reason'] = 'Разлог';
$string['importcr_skipped'] = 'Прескочена питања';
$string['importcr_submit'] = 'Увези у банку питања';
$string['importcr_type'] = 'CodeRunner тип';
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
$string['lang_web'] = 'HTML / CSS / JS (асерције)';
$string['language'] = 'Програмски језик';
$string['lockframe'] = 'Прикажи код пре и после';
$string['lockframe_help'] = 'Искључено (подразумевано): код пре и после одговора је скривен и додаје се кад се програм покрене. Укључено: ученици га виде као закључане редове око места на коме пишу. Могу да га читају али не и да га мењају, а као одговор се чувају само њихови редови. Не важи за SQL, Парсонсове задатке, Пронађи грешку и питања са датотекама.';
$string['lockframe_label'] = 'Ученици виде код пре и после, закључан';
$string['lockframe_locked'] = 'Овај део програма је закључан.';
$string['maxcputime'] = 'Највеће процесорско време питања';
$string['maxcputime_desc'] = 'Питања не могу да траже од Jobe сервера више процесорског времена од овога, у секундама по покретању.';
$string['maxmemory'] = 'Највећа меморија питања';
$string['maxmemory_desc'] = 'Питања не могу да траже од Jobe сервера више меморије од ове, у MB по покретању.';
$string['memorylimit'] = 'Ограничење меморије (MB)';
$string['memorylimit_help'] = 'Највећа меморија једног покретања теста када се одговор оцењује. Празно: подразумевана вредност Jobe сервера. Највише {$a} MB (подешава администратор). Језик коме треба више за покретање (JavaScript тражи 1000 MB) добија колико му треба. На CodeLab runner-у ово ограничење не важи за Java, C# и JavaScript: тамо увек добијају 256 MB меморије за објекте (heap).';
$string['noanswer'] = 'Најпре напишите програм.';
$string['noassist'] = 'Искључи допуњавање кода и савете (за контролне задатке)';
$string['noexpected'] = 'Упишите очекивани излаз или решење из ког ће се израчунати.';
$string['nopaste'] = 'Лепљење';
$string['nopaste_help'] = 'Ученици не могу да налепе или спусте текст у уређивач, па морају да откуцају свој програм. Куцање, поништавање и премештање редова унутар уређивача и даље раде. Ово одвраћа од копирања са других страница током теста, али није потпуна заштита: ученик који искључи скрипте у прегледачу и даље може да налепи текст, зато га комбинујте са извештајем о сличности у анализи одељења.';
$string['nopaste_label'] = 'Блокирај лепљење и спуштање текста у уређивач';
$string['nopastenotice'] = 'Лепљење је искључено за ово питање. Откуцајте свој програм.';
$string['notes_line'] = 'Ред';
$string['notes_remove'] = 'Уклони';
$string['notes_save'] = 'Сачувај напомену';
$string['notes_text'] = 'Напомена (празна је уклања)';
$string['notes_title'] = 'Напомене наставника испод редова одговора';
$string['noteslimit'] = 'Овај одговор има превише напомена.';
$string['ordercheck'] = 'Провера редоследа';
$string['ordercheck_help'] = 'Ученици могу да притисну Провери редослед да виде колико је редова на свом месту, никад који. Ред је на свом месту када припада најдужем заједничком низу њихових редова и редова решења (у Pythonу и на истом увлачењу); размаци се не рачунају, а редови-замке никад нису на месту. Са делом оцене: одговор који не пролази тестове добија до половине оцене за редове на свом месту. Пуну оцену и даље одређују тестови.';
$string['ordercheck_off'] = 'Не';
$string['ordercheck_on'] = 'Да';
$string['ordercheck_partial'] = 'Да, са делом оцене за редослед';
$string['ordercheckfailed'] = 'Редослед није могао да се провери.';
$string['orderchecklimit'] = 'Превише провера редоследа у минуту. Сачекајте мало и покушајте поново.';
$string['orderresult'] = 'Редова на свом месту: {$a->placed} од {$a->total}';
$string['outfilemissing'] = 'Програм није уписао фајл {$a}.';
$string['outfilename'] = 'Фајл {$a}';
$string['outfileneedsrunner'] = 'Излазни фајл може да се провери само када се програми овог језика оцењују на CodeLab runner-у (не за SQL и HTML).';
$string['params'] = 'Параметри';
$string['params_badline'] = 'Ред {$a} није исправан. Примери: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Оставите очекивани излаз празан да би се рачунао за сваку варијанту.';
$string['params_count'] = 'Број варијанти';
$string['params_help'] = 'Сваки ученик добија друге вредности. Напишите по један параметар у реду и ставите {{k}} у текст питања, код и тестове. Опсег, списак вредности или вредности које иду заједно: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Очекиване излазе оставите празне: решење их рачуна за сваку варијанту.';
$string['params_newvalues'] = 'Нове вредности';
$string['params_nooutput'] = 'очекивани излаз није могао да се израчуна, па питање није сачувано. {$a}';
$string['params_regrade'] = 'Нова верзија питања нема варијанту са вредностима из овог покушаја.';
$string['params_toomany'] = 'Варијанти: {$a->variants}, тестова: {$a->tests}, што је {$a->runs} покретања решења, а дозвољено је {$a->max}. Изаберите мање варијанти или тестова.';
$string['params_undeclared'] = 'Ове ознаке нису параметри и остају какве јесу:';
$string['params_unused'] = 'Не користи се у питању: {$a}';
$string['params_variant'] = 'Варијанта {$a->number} ({$a->values})';
$string['parsons'] = 'Парсонсов задатак';
$string['parsons_help'] = 'Ученици не пишу програм: добијају измешане линије решења и линије за збуњивање и ређају их (у Python-у и са правим увлачењем). Програм који тако сложе оцењује се тестовима као и обично.';
$string['parsons_label'] = 'Одговор се даје ређањем линија решења';
$string['parsonsadd'] = 'Додај у програм: {$a}';
$string['parsonsanswer'] = 'Ваш програм';
$string['parsonsdown'] = 'Помери доле';
$string['parsonsgap'] = 'Празнина у реду {$a}';
$string['parsonshint'] = 'Превуците линије у свој програм правим редом или кликните линију да је додате на крај. Неке линије можда нису потребне.';
$string['parsonsindent'] = 'Увуци';
$string['parsonsnosolution'] = 'Парсонсовом задатку треба решење: његове линије ученици ређају.';
$string['parsonsoutdent'] = 'Извуци';
$string['parsonspool'] = 'Линије';
$string['parsonsprogram'] = 'Програм од ваших линија (Run, Step и тестови користе њега):';
$string['parsonsremove'] = 'Врати у линије';
$string['parsonsup'] = 'Помери горе';
$string['partial'] = 'Делимично тачно: {$a}%';
$string['passed'] = 'Прошао';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Ученик пише програм у едитору кода. Ако питање има тестове, програм се извршава на Jobe серверу са улазом сваког теста, а оцена је удео тестова са тачним излазом. Без тестова оцењује наставник.';
$string['pluginnameadding'] = 'Додавање CodeLab питања';
$string['pluginnameediting'] = 'Измена CodeLab питања';
$string['pluginnamesummary'] = 'Ученик пише програм у језику C, C++, Python, Java или C#.';
$string['predict'] = 'Предвиди излаз';
$string['predict_empty'] = 'Напиши излаз за сваки улаз.';
$string['predict_help'] = 'Почетни код је програм. Ученици га читају и пишу шта исписује за улаз сваког теста; не могу да га покрену док не заврше. Сваки тест вреди према својој тежини, а приказују се сви тестови, и скривени. Остави очекиване излазе празне да се узму из програма. У прегледу, где се види тачан одговор, ученици могу да покрену програм и прођу кроз њега корак по корак.';
$string['predict_instruction'] = 'Прочитај програм и напиши шта исписује.';
$string['predict_label'] = 'Ученици читају програм и пишу његов излаз';
$string['predict_language'] = 'Предвиди излаз није за SQL и HTML/CSS/JS питања.';
$string['predict_nooutput'] = 'Излаз није могао да се узме из програма. Провери програм и улазе или сам упиши очекиване излазе.';
$string['predict_noprogram'] = 'Напиши програм у пољу Почетни код.';
$string['predict_output'] = 'Шта програм исписује';
$string['predict_step'] = 'Покрени програм или прођи кроз њега корак по корак да видиш како је дошао до излаза.';
$string['predict_summary'] = 'Тачни излази: {$a->passed} од {$a->total}';
$string['predict_yours'] = 'Твој излаз';
$string['prefix'] = 'Код испред';
$string['prefix_help'] = 'Код који се додаје испред учениковог програма при извршавању, на пример #include редови или почетак класе. Ученици га не виде у едитору.';
$string['privacy:metadata:history'] = 'Начин на који је одговор писан (снимци кода са временима) чува се уз покушај питања у question engine-у, који га извози и брише заједно са покушајем.';
$string['privacy:metadata:jobe'] = 'Одговори се шаљу Jobe серверу који је подесио администратор, да се изврше на тестовима питања. Саме одговоре чува систем питања.';
$string['privacy:metadata:jobe:code'] = 'Програм који је ученик написао';
$string['privacy:metadata:jobe:stdin'] = 'Улаз теста';
$string['privacy:metadata:notes'] = 'Напомене наставника испод редова одговора ученика у прегледу теста.';
$string['privacy:metadata:notes:line'] = 'Ред одговора испод ког стоји напомена';
$string['privacy:metadata:notes:note'] = 'Текст напомене';
$string['privacy:metadata:notes:timecreated'] = 'Када је напомена написана';
$string['privacy:metadata:notes:usageid'] = 'Покушај теста (употреба питања) коме напомена припада';
$string['privacy:metadata:notes:userid'] = 'Наставник који је написао напомену';
$string['privacy:metadata:pyodide'] = 'Кад Python ради у прегледачу током покушаја (Покрени и Корак), прегледач ученика учитава Pyodide (Python интерпретер) са адресе коју је подесио администратор, подразумевано са jsDelivr CDN-а. Одговор и улаз се не шаљу.';
$string['privacy:metadata:pyodide:ipaddress'] = 'IP адреса прегледача ученика, као при сваком преузимању';
$string['privacy:metadata:runner'] = 'Када администратор подеси CodeLab runner (сопствени или хостовани), одговори се шаљу на њега да се изврше на тестовима питања (SQL увек, остали језици када је runner сервер за извршавање и оцењивање), а Покрени у покушају извршава програм на њему док ученик куца улаз. Runner чува програм само док ради. Саме одговоре чува систем питања.';
$string['privacy:metadata:runner:code'] = 'Програм који је ученик написао';
$string['privacy:metadata:runner:stdin'] = 'Улаз теста, или улаз који ученик куца';
$string['privacy:metadata:runner:userid'] = 'Идентификатор ученика, у потписаном токену за Покрени у покушају, ради ограничења броја програма које један корисник покреће истовремено';
$string['randomallok'] = 'Референтно решење је радило без грешака на свих {$a} улаза.';
$string['randomfailed'] = 'Референтно решење је пало на {$a} улаза (означени црвено).';
$string['randomgeneratorfailed'] = 'Генератор је пао: {$a}';
$string['randomnogenerator'] = 'Прво напишите генератор улаза у Python-у (напредно поље изнад).';
$string['rowsextra'] = 'Редови који не би требало да постоје ({$a})';
$string['rowsmissing'] = 'Редови који недостају ({$a})';
$string['rules_violated_forbid'] = 'Забрањено у коду: {$a}';
$string['rules_violated_penalty'] = 'Одбитак за правило: -{$a}%';
$string['rules_violated_require'] = 'Обавезно у коду: {$a}';
$string['rulesforbid'] = 'Забрањени изрази у коду';
$string['rulesforbid_help'] = 'Зарезом одвојени идентификатори или кључне речи које не смеју да се појаве у коду ученика ван коментара и стрингова (нпр. sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Одбитак за кршење правила (%)';
$string['rulespenalty_help'] = 'Проценат који се одузима од оцене са тестова ако је употребљен забрањени израз или недостаје обавезни (100 даје 0 поена).';
$string['rulesrequire'] = 'Обавезни изрази у коду';
$string['rulesrequire_help'] = 'Зарезом одвојени идентификатори или кључне речи које морају да се појаве у коду ученика ван коментара и стрингова (нпр. for, while, malloc).';
$string['runtests'] = 'Покрени тестове';
$string['sandboxfailed'] = 'Програм није могао да се провери на серверу (Jobe). Оцениће га наставник.';
$string['savefailing'] = 'Сачувај и ако решење не пролази тестове';
$string['showtests'] = 'Тестови у покушају';
$string['showtests_desc'] = 'Ученици могу да покрену тестове који нису скривени пре предаје';
$string['solution'] = 'Решење';
$string['solution_help'] = 'Наставников програм. Празни очекивани излази тестова попуњавају се његовим извршавањем при чувању питања; ученици га у прегледу виде као тачан одговор.';
$string['solutioncheck'] = 'Провера решења';
$string['solutioncheck_help'] = 'Када се питање чува, решење се покреће на Jobe серверу са улазом сваког теста који има очекивани излаз, и питање се чува само ако их све прође. Означите ово поље да бисте га ипак сачували, на пример док још пишете тестове. Када Jobe није доступан, питање се чува без провере.';
$string['solutionfails'] = 'Решење не пролази овај тест. Његов излаз: {$a}';
$string['solutionis'] = 'Једно решење:';
$string['solutionnocompile'] = 'Решење се не преводи: {$a}';
$string['suffix'] = 'Код иза';
$string['suffix_help'] = 'Код који се додаје иза учениковог програма при извршавању, на пример функција main која позива ученикову функцију или крај класе. Ученици га не виде у едитору.';
$string['suggestadd'] = 'Додај изабране као тестове';
$string['suggestadded'] = 'Додато тестова: {$a} (скривени, тежина 1). Сачувајте питање да бисте их задржали.';
$string['suggestai'] = 'Предложи граничне случајеве (AI)';
$string['suggestfailed'] = 'AI није могао да се пита: {$a}';
$string['suggesting'] = 'Покреће се референтно решење на улазима…';
$string['suggestinput'] = 'Улаз';
$string['suggestnoai'] = 'AI сајта не може да се користи овде.';
$string['suggestnone'] = 'AI није дао улазе који могу да се користе.';
$string['suggestnoroom'] = 'Нема довољно празних тестова: додајте празна поља за још {$a} тестова испод и додајте поново.';
$string['suggestnosolution'] = 'Прво напишите референтно решење.';
$string['suggestoutput'] = 'Излаз референтног решења';
$string['suggestpolicy'] = 'Прихватите правила коришћења AI-ја на сајту да бисте га користили.';
$string['suggestrandom'] = 'Провери насумичним улазима';
$string['suggestrunfailed'] = 'Референтно решење је пало на овом улазу:';
$string['template'] = 'Почетни код';
$string['template_help'] = 'Код од ког ученици почињу у едитору; може да буде празан. За допуњавање кода напиши цео програм и стави {{BLANK}} само у ред свуда где ученици треба да пишу; остатак је за њих закључан.';
$string['test'] = 'Тест';
$string['testarguments'] = 'Аргументи';
$string['testcalln'] = 'Тест {no}: позив функције';
$string['testcalln_help'] = 'Функција из одговора, њени аргументи и очекивани резултат, написани на језику питања. Од њих настаје код теста са једном провером (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), који можете да мењате. Ова три поља се не чувају. У Java, C# (<code>AssertEq</code>…), JavaScript-у и TypeScript-у код теста може да користи <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> пореди низове и објекте по вредности.';
$string['testcode'] = 'Код теста';
$string['testcode_help'] = 'Код који се извршава у овом тесту, на пример позив функције коју пише ученик: <code>printf("%d\\n", zbir(2, 3));</code> или <code>print(zbir(2, 3))</code>. Може бити празан.

* Ако код после учениковог програма има ознаку <code>{{TEST}}</code>, на пример у функцији main коју ви пишете, код теста долази на њено место.
* Иначе C или C++ програм без функције main добија је: <code>int main(void) { код теста return 0; }</code>.
* У осталим језицима код теста се додаје на крај програма.
* У JavaScript-у и TypeScript-у код теста који позива <code>request(</code> тестира HTTP сервер који програм покреће, на пример <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (потребан је CodeLab runner).

Тест може имати и улаз. Ученици виде код тестова који нису скривени.';
$string['testcoden'] = 'Тест {no}: код теста';
$string['testexpected'] = 'Очекивани излаз';
$string['testfailed'] = 'Тест {$a}: није прошао';
$string['testfunction'] = 'Функција';
$string['testgot'] = 'Излаз';
$string['testhidden'] = 'Скривен од ученика';
$string['testinputn'] = 'Тест {no}: улаз';
$string['testoutexpected'] = 'Очекивани садржај излазног фајла';
$string['testoutfile'] = 'Излазни фајл';
$string['testoutfile_help'] = 'Име фајла који програм треба да упише, на пример <code>results.csv</code>. Тест пролази када су и испис и садржај овог фајла очекивани; пореде се на исти начин. Оставите садржај празан да би се узео из решења. Потребан је CodeLab runner.';
$string['testpartial'] = 'Тест {$a->number}: тачно {$a->percent}%';
$string['testpassed'] = 'Тест {$a}: прошао';
$string['testresult'] = 'Очекивани резултат';
$string['tests'] = 'Тестови';
$string['tests_desc'] = 'Сваки тест даје програму улаз и пореди његов излаз са очекиваним. Оставите очекивани излаз празан да се узме из решења. Без тестова одговоре оцењује наставник.';
$string['testsetupn'] = 'Подаци за овај тест (SQL)';
$string['testsetupn_help'] = 'SQL који се извршава после скривеног кода пре одговора и пре самог одговора, на пример INSERT, UPDATE или DELETE пробних редова. Са различитим подацима у сваком тесту исти упит се проверава на више скупова података, па одговор који само преписује очекиване редове не пролази. Означите SQL: пореди само излаз кода теста када одговор мења базу (INSERT, UPDATE, DELETE, CREATE TABLE): тада код теста (на пример SELECT * FROM боок ORDER BY ид) приказује стање базе и пореди се само његов излаз.';
$string['testsof'] = 'Прошло {$a->passed} од {$a->total} тестова';
$string['teststatecheck'] = 'SQL: пореди само излаз кода теста';
$string['teststdin'] = 'Улаз';
$string['testsummary'] = 'Прошло тестова: {$a->passed} од {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Тежина';
$string['timelimit'] = 'Временско ограничење по тесту (s)';
$string['timelimit_help'] = 'Колико секунди сме да траје један тест: тест који траје дуже пада као преспор, и када му је излаз тачан. Празно: без ограничења. Од 0.1 до 30. Само CodeLab runner јавља колико је тест трајао; на Jobe-у ово поље нема дејства и једино ограничење је процесорско време. Време се мери на серверу и укључује покретање језика (око 0.3 секунде за Јаву и C#), па оставите простора изнад времена доброг решења.';
$string['tolerance'] = 'Толеранција';
$string['tolerance_help'] = 'За поређење бројева: највећа разлика два броја која се још рачунају као једнаки, апсолутно или у односу на већи број. Са 0.001, 3.1416 одговара 3.1414, а 1000.4 одговара 1000.';
$string['tooslow'] = 'Преспор: {$a->time} s, ограничење је {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: одговор је страница (index.html); CSS и JS фајлови питања се узимају преко елемената link и script или се додају на крај. Код сваког теста је JavaScript асерција која се извршава на страници у jsdom-у, на пример expect($(\'h1\').textContent).toBe(\'Здраво\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Помоћне функције: $, $$, text, style, click, type, submit, wait, expect. jsdom нема распоред: величине и положаји не могу да се тестирају. Покрени приказује страницу ученику.';

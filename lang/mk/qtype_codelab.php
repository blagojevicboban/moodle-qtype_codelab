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
 * Strings for component 'qtype_codelab', language 'mk' (Macedonian).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Додај уште {no} тестови';
$string['aihints'] = 'Објаснувања од ВИ';
$string['aihints_help'] = 'Кога администраторот ќе ги вклучи објаснувањата на грешки од ВИ на CodeLab за TinyMCE, учениците под порака од компајлерот или грешка во нивната програма добиваат копче што бара од вештачката интелигенција на страницата да ја објасни. Вештачката интелигенција има упатство никогаш да не ја напише поправката. Без оваа опција копчето никогаш не се прикажува во квиз.';
$string['aihints_label'] = 'Учениците смеат да побараат од ВИ да објасни порака од компајлерот или грешка';
$string['answer'] = 'Програма';
$string['answerlabel'] = 'Вашата програма ({$a})';
$string['assist'] = 'Помош при пишување';
$string['badargs'] = 'Најмногу 16 аргументи, по еден во ред, секој до 256 знаци; SQL нема.';
$string['badlimit'] = 'Внесете цел број од 1 до {$a} или оставете празно за стандардната вредност.';
$string['badregex'] = 'Ова не е валиден регуларен израз.';
$string['badtimelimit'] = 'Внесете број секунди од 0.1 до 30, или оставете празно за без ограничување.';
$string['badtolerance'] = 'Внесете број 0 или поголем, на пример 0.001.';
$string['blanks_changed'] = 'Дадениот дел од програмата не е каков што беше.';
$string['blanks_instruction'] = 'Напиши го кодот на празните места. Остатокот од програмата е даден и не може да се менува.';
$string['blanks_misplaced'] = 'Напишете {{BLANK}} само во свој ред. Не може да се користи заедно со наоѓање на грешката.';
$string['blanks_solution'] = 'Решението мора да биде целиот почетен код, со поинакви редови само на местата на {{BLANK}}.';
$string['blanks_unfilled'] = 'Напиши код на секое празно место во програмата.';
$string['bugline'] = 'Ред со грешката';
$string['bugline_help'] = 'Број на редот на шаблонот (програмата со грешка) во кој е грешката, броејќи од 1. Студентите го избираат тој ред меѓу редовите на шаблонот.';
$string['bugsafe'] = 'Линии што не се грешката';
$string['bugsafe_help'] = 'Линии од шаблонот што сигурно не се грешката, на пример 1-3, 7. Учениците ги гледаат заклучени и не можат да ги менуваат, па имаат помалку линии за сомневање; линијата со грешката останува слободна. Оставете празно за ништо да не се заклучи.';
$string['bugsafebug'] = 'Линијата {$a} е линијата со грешката: не може да се заклучи.';
$string['bulkcheck'] = 'Провери ги CodeLab решенијата';
$string['bulkcheck_again'] = 'Провери повторно';
$string['bulkcheck_bank'] = 'Банка прашања';
$string['bulkcheck_done'] = 'Проверени прашања: {$a->total}; {$a->ok} ги поминуваат сите свои тестови, {$a->problems} бараат внимание.';
$string['bulkcheck_finished'] = 'Завршено.';
$string['bulkcheck_intro'] = 'Решението на секое од {$a} CodeLab прашања во банките прашања на овој курс се извршува на Jobe серверот на тестовите на своето прашање, едно по едно. Прашањата чие решение паѓа, не се компајлира или недостасува се наведени први. Резултатите на веќе проверените решенија се земаат од кешот.';
$string['bulkcheck_none'] = 'Во банките прашања на овој курс нема CodeLab прашања.';
$string['bulkcheck_progress'] = 'Се проверува {$a->done} од {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Резултат';
$string['bulkcheck_start'] = 'Започни ја проверката';
$string['cachedef_orderchecks'] = 'Времиња на последните проверки на редоследот и излезите, за ограничувањето во минута';
$string['cachedef_results'] = 'Резултати од тестовите на поднесените програми';
$string['check_compile'] = 'Не се компајлира';
$string['check_failed'] = 'Поминува {$a->passed} од {$a->total} тестови';
$string['check_jobe'] = 'Jobe не можеше да го изврши';
$string['check_nosolution'] = 'Нема решение';
$string['check_notests'] = 'Нема тестови (оценува наставникот)';
$string['check_ok'] = 'Ги поминува сите тестови ({$a->total})';
$string['checker'] = 'Скрипта за проверка';
$string['checker_empty'] = 'Напишете ја скриптата за проверка.';
$string['checker_error'] = 'Скриптата за проверка не работи: {$a}';
$string['checker_help'] = 'Функција <code>check(stdin, actual, expected)</code> која ги добива влезот на тестот, излезот на програмата и очекуваниот излез. Враќа True или False, број од 0 до 1 (дел од поените на тестот), или број и порака за ученикот. Скриптата се извршува на серверот по програмата на ученикот, најмногу 5 секунди за сите тестови заедно. Учениците никогаш не ја гледаат, туку само нејзините пораки за тестовите што не се скриени. Кога скриптата не успее, одговорот го оценува наставникот.';
$string['checker_language'] = 'Прашањата со SQL и HTML не можат да користат скрипта за проверка.';
$string['checker_limit'] = 'Премногу проверки на излезот во минута. Почекајте малку и обидете се повторно.';
$string['checker_noresult'] = 'Скриптата заврши без резултат.';
$string['checker_unavailable'] = 'Излезите сега не можеа да се проверат. Обидете се повторно за момент; ова не ја менува вашата оценка.';
$string['checkerlang'] = 'Јазик на скриптата за проверка';
$string['checkfailed'] = 'Програмата не можеше да се провери на серверот (Jobe), па овој обид не се брои. За момент притиснете повторно Провери.';
$string['checkorder'] = 'Провери го редоследот';
$string['classanalysis'] = 'Анализа';
$string['classanswers'] = 'Одговори';
$string['classempty'] = 'Сè уште нема одговори.';
$string['classemptyoutput'] = '(нема излез)';
$string['classexportcsv'] = 'Извези CSV';
$string['classgrades'] = 'Оценки (процент)';
$string['classhidenames'] = 'Скриј ги имињата';
$string['classmessages'] = 'Најчести пораки од компајлерот';
$string['classnotgraded'] = 'не е оценето';
$string['classother'] = '{$a} одговори на други верзии на прашањето не се анализираат.';
$string['classpending'] = 'Се проверуваат уште {$a} одговори; анализата ќе се прошири за момент.';
$string['classshownames'] = 'Прикажи ги имињата';
$string['classsimilar'] = 'Слични предадени решенија';
$string['classsimilarnote'] = 'Споредено локално по структура на код (без имиња на променливи, празни места, коментари и почетен код); прегледајте ги одговорите пред одлука.';
$string['classsimilarpart'] = 'Редови {$a->a} од првиот и {$a->b} од вториот ({$a->percent} %)';
$string['classstudent'] = 'Ученик {$a}';
$string['classsummary'] = 'Одговори: {$a->answers} · не се компајлираат: {$a->compile} · грешка во тест: {$a->runtime} · над ограничувањето на време или меморија: {$a->timelimit}';
$string['classtest'] = 'Тест {$a->n}: поминуваат {$a->passed} од {$a->total}';
$string['classtesthidden'] = 'Тест {$a->n} (скриен): поминуваат {$a->passed} од {$a->total}';
$string['classunchecked'] = 'Серверот не можеше да провери {$a} одговори.';
$string['classwork'] = 'Работа на одделението';
$string['classwrong'] = 'Чести погрешни излези:';
$string['codeheader'] = 'Код';
$string['collapseall'] = 'Собери сè';
$string['compare'] = 'Споредба на излезот';
$string['compare_help'] = 'Како излезот на програмата се споредува со очекуваниот излез на секој тест.

* **Точно**: секој знак се брои.
* **Празните места на крајот не се бројат**: празните места на крајот на редовите и празните редови на крајот се изоставуваат.
* **Редови по кој било редослед**: како претходното, но редовите можат да дојдат по кој било редослед, за SQL барања без ORDER BY.
* **Броеви со толеранција**: излезите се споредуваат збор по збор, а два броја се еднакви кога се разликуваат најмногу за толеранцијата (апсолутна или релативна според поголемиот број). Празните места и новите редови меѓу зборовите не се бројат.
* **Регуларен израз**: очекуваниот излез на секој тест е регуларен израз (PCRE) што мора да се совпадне со целиот излез, на пример <code>Sum: [0-9]+</code>. Празните очекувани излези се пополнуваат од решението како шаблони што се совпаѓаат само со тој излез.
* **Скрипта за проверка**: вашата скрипта кажува колку е точен излезот, за задачи со повеќе точни излези и за дел од поените.';
$string['comparison_checker'] = 'Скрипта за проверка';
$string['comparison_exact'] = 'Точно';
$string['comparison_numbers'] = 'Броеви со толеранција';
$string['comparison_regex'] = 'Регуларен израз';
$string['comparison_spaces'] = 'Празните места на крајот не се бројат';
$string['comparison_unordered'] = 'Редови по кој било редослед (SQL редови)';
$string['compileerror'] = 'Програмата не се компајлира:';
$string['cputime'] = 'Временско ограничување на процесорот (секунди)';
$string['cputime_help'] = 'Најголемо процесорско време на едно извршување на тест кога се оценува одговорот. Празно: поставката на приклучокот за уредувач CodeLab (5 секунди ако не е променето). Најмногу {$a} секунди (поставува администраторот). Изврши и Изврши ги тестовите во обидот ја задржуваат поставката на страницата.';
$string['distractors'] = 'Редови за заблуда';
$string['distractors_help'] = 'Редови што се мешаат со редовите од решението, но не му припаѓаат, по еден во ред (на пример погрешен услов или непотребен ред). Учениците што ги користат не ги поминуваат тестовите.';
$string['expandall'] = 'Рашири сè';
$string['failed'] = 'Не помина';
$string['findbug'] = 'Најди ја грешката';
$string['findbug_help'] = 'Шаблонот е програма со една грешка, а решението е исправна програма. Студентите го избираат редот со грешката и ја поправаат програмата. Половина од оценката е за точниот ред, половина за поправка што ги поминува тестовите. Тестовите мора да ги разликуваат двете програми.';
$string['findbug_instruction'] = 'Оваа програма има една грешка. Изберете го редот во кој е, па поправете ја програмата во уредникот подолу.';
$string['findbug_label'] = 'Студентите го наоѓаат редот со грешката и го поправаат';
$string['findbug_legend'] = 'Ред со грешката';
$string['findbug_line'] = 'Ред {$a}';
$string['findbug_lineright'] = 'Го најдовте редот со грешката.';
$string['findbug_linewrong'] = 'Грешката е во редот {$a}.';
$string['findbug_noline'] = 'Изберете го редот со грешката.';
$string['findbugbadline'] = 'Внесете ред од шаблонот, од 1 до {$a}.';
$string['findbugbadlinesuggest'] = 'Внесете го редот со грешката. Шаблонот и решението се разликуваат во редот: {$a}.';
$string['findbugnosolution'] = 'Прашањето „Најди ја грешката“ бара исправна програма како решение.';
$string['findbugnotemplate'] = 'Прашањето „Најди ја грешката“ бара шаблон: програма со грешка.';
$string['findbugnotests'] = 'Прашањето „Најди ја грешката“ бара најмалку еден тест.';
$string['gaps'] = 'Празнини за дополнување';
$string['gaps_help'] = 'Број на изрази скриени како празнини во редовите на Парсонсовата задача (0 само за подредување). Учениците ги дополнуваат додека ги подредуваат редовите.';
$string['gaps_none'] = '0 (само подредување)';
$string['generator'] = 'Генератор на влезови (Python)';
$string['generator_help'] = 'Неколку редови Python што печатат еден случаен влез на задачата. Проверка со случајни влезови го извршува 20 пати со друго семе, го извршува референтното решение на секој влез и ги покажува влезовите каде паѓа. Генераторот не се зачувува.';
$string['hiddensummary'] = 'Поминати скриени тестови: {$a->passed} од {$a->total}';
$string['history'] = 'Историја на пишување';
$string['history_help'] = 'Додека ученикот одговара, снимки од кодот се чуваат со обидот: на секои 25 секунди кога кодот се менува, веднаш кога одеднаш се вметнуваат повеќе од 50 знаци и при секое Изврши и Провери. Во прегледот наставниците што ги гледаат извештаите на квизот добиваат временска линија со означени големи вметнувања. Учениците се известени.';
$string['history_label'] = 'Бележи како се пишува одговорот (временска линија во прегледот)';
$string['historychecks'] = 'Проверки';
$string['historycode'] = 'Код во избраната снимка';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Користени брзи поправки';
$string['historyinsert'] = 'Одеднаш вметнати {$a} знаци';
$string['historyminutes'] = 'Минути од првата до последната снимка';
$string['historynotice'] = 'Начинот на кој го пишувате овој одговор (снимки од кодот) се чува со обидот за вашиот наставник.';
$string['historypasted'] = 'Дел од одговорот вметнат одеднаш';
$string['historypastes'] = 'Големи вметнувања';
$string['historypos'] = 'Снимка {$a->number} од {$a->total}, {$a->time} по првата';
$string['historyruns'] = 'Извршувања';
$string['historysetting'] = 'Историја на пишување';
$string['historysetting_desc'] = 'Бележи како се пишуваат одговорите во прашањата со вклучена опција. Исклучено: на оваа страница ништо не се бележи.';
$string['historyslider'] = 'Снимка';
$string['historytitle'] = 'Како е пишуван одговорот (снимки: {$a})';
$string['historywarning'] = 'Повеќе од половина од овој одговор е вметнат одеднаш.';
$string['httpneedsrunner'] = 'Тест на HTTP сервер (request) е можен само кога програмите на овој јазик се оценуваат на CodeLab runner.';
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
$string['lang_web'] = 'HTML / CSS / JS (тврдења)';
$string['language'] = 'Програмски јазик';
$string['lockframe'] = 'Прикажи го кодот пред и по';
$string['lockframe_help'] = 'Исклучено (стандардно): кодот пред и по одговорот е скриен и се додава кога ќе се изврши програмата. Вклучено: учениците го гледаат како заклучени редови околу местото каде пишуваат. Можат да го читаат, но не и да го менуваат, а како одговор се зачувуваат само нивните редови. Не важи за SQL, Парсонсова задача, Најди ја грешката и прашања со датотеки.';
$string['lockframe_label'] = 'Учениците го гледаат кодот пред и по, заклучен';
$string['lockframe_locked'] = 'Овој дел од програмата е заклучен.';
$string['maxcputime'] = 'Најголемо процесорско време на прашање';
$string['maxcputime_desc'] = 'Прашањата не можат да бараат од Jobe повеќе процесорско време од ова, во секунди по извршување.';
$string['maxmemory'] = 'Најголема меморија на прашање';
$string['maxmemory_desc'] = 'Прашањата не можат да бараат од Jobe повеќе меморија од оваа, во MB по извршување.';
$string['memorylimit'] = 'Ограничување на меморијата (MB)';
$string['memorylimit_help'] = 'Најголема меморија на едно извршување на тест кога се оценува одговорот. Празно: стандардната вредност на Jobe серверот. Најмногу {$a} MB (поставува администраторот). Јазик на кој му треба повеќе за да започне (на JavaScript му требаат 1000 MB) добива колку што му треба. На CodeLab runner ова ограничување не важи за Java, C# и JavaScript: таму секогаш добиваат heap од 256 MB.';
$string['noanswer'] = 'Прво напишете програма.';
$string['noassist'] = 'Исклучи го дополнувањето код и советите (за проверки)';
$string['noexpected'] = 'Внесете го очекуваниот излез или решение од кое ќе се пресмета.';
$string['nopaste'] = 'Залепување';
$string['nopaste_help'] = 'Учениците не можат да залепат или да спуштат текст во уредникот, па мора да ја испишат својата програма. Пишувањето, враќањето и преместувањето редови во уредникот и натаму работат. Ова ги одвраќа од копирање од други страници за време на тест, но не е гаранција: ученик што ќе ги исклучи скриптите во прелистувачот сепак може да залепи, затоа комбинирајте го со извештајот за сличност во анализата на паралелката.';
$string['nopaste_label'] = 'Блокирај залепување и спуштање текст во уредникот';
$string['nopastenotice'] = 'Залепувањето е исклучено за ова прашање. Испишете ја вашата програма.';
$string['notes_line'] = 'Линија';
$string['notes_remove'] = 'Отстрани';
$string['notes_save'] = 'Зачувај белешка';
$string['notes_text'] = 'Белешка (празна ја отстранува)';
$string['notes_title'] = 'Белешки на наставникот под линиите на одговорот';
$string['noteslimit'] = 'Овој одговор има премногу белешки.';
$string['ordercheck'] = 'Проверка на редоследот';
$string['ordercheck_help'] = 'Учениците можат да притиснат Провери го редоследот за да видат колку редови се на своето место, никогаш кои. Редот е на место кога припаѓа на најдолгиот заеднички низ од нивните редови и редовите на решението (во Python и со исто вовлекување); празните места не се сметаат, а редовите-стапици никогаш не се на место. Со дел од оценката: одговор што не ги поминува тестовите добива до половина од оценката за редовите на место. Целосната оценка и понатаму ја одредуваат тестовите.';
$string['ordercheck_off'] = 'Не';
$string['ordercheck_on'] = 'Да';
$string['ordercheck_partial'] = 'Да, со дел од оценката за редоследот';
$string['ordercheckfailed'] = 'Редоследот не можеше да се провери.';
$string['orderchecklimit'] = 'Премногу проверки на редоследот во минута. Почекајте малку и обидете се повторно.';
$string['orderresult'] = 'Редови на своето место: {$a->placed} од {$a->total}';
$string['outfilemissing'] = 'Програмата не ја запиша датотеката {$a}.';
$string['outfilename'] = 'Датотека {$a}';
$string['outfileneedsrunner'] = 'Излезна датотека може да се провери само кога програмите на овој јазик се оценуваат на CodeLab runner (не за SQL и HTML).';
$string['params'] = 'Параметри';
$string['params_badline'] = 'Редот {$a} не е исправен. Примери: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Оставете го очекуваниот излез празен за да се пресмета за секоја варијанта.';
$string['params_count'] = 'Број на варијанти';
$string['params_help'] = 'Секој ученик добива други вредности. Напишете по еден параметар во ред и ставете {{k}} во текстот на прашањето, кодот и тестовите. Опсег, список вредности или вредности што одат заедно: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Очекуваните излези оставете ги празни: решението ги пресметува за секоја варијанта.';
$string['params_newvalues'] = 'Нови вредности';
$string['params_nooutput'] = 'очекуваниот излез не можеше да се пресмета, па прашањето не е зачувано. {$a}';
$string['params_regrade'] = 'Новата верзија на прашањето нема варијанта со вредностите од овој обид.';
$string['params_toomany'] = 'Варијанти: {$a->variants}, тестови: {$a->tests}, што е {$a->runs} извршувања на решението, а дозволени се {$a->max}. Изберете помалку варијанти или тестови.';
$string['params_undeclared'] = 'Овие ознаки не се параметри и остануваат какви што се:';
$string['params_unused'] = 'Не се користи во прашањето: {$a}';
$string['params_variant'] = 'Варијанта {$a->number} ({$a->values})';
$string['parsons'] = 'Парсонсова задача';
$string['parsons_help'] = 'Учениците не ја пишуваат програмата: ги добиваат редовите од решението, измешани со редовите за заблуда, и ги подредуваат (во Python и со правилно вовлекување). Програмата што ќе ја сложат се оценува со тестовите како и обично.';
$string['parsons_label'] = 'Одговор со подредување на редовите од решението';
$string['parsonsadd'] = 'Додај во програмата: {$a}';
$string['parsonsanswer'] = 'Вашата програма';
$string['parsonsdown'] = 'Помести надолу';
$string['parsonsgap'] = 'Празнина во ред {$a}';
$string['parsonshint'] = 'Повлечете ги редовите во вашата програма по правилниот редослед или кликнете на ред за да го додадете на крајот. Некои редови можеби не се потребни.';
$string['parsonsindent'] = 'Вовлечи';
$string['parsonsnosolution'] = 'На Парсонсовата задача ѝ треба решението: неговите редови учениците ги подредуваат.';
$string['parsonsoutdent'] = 'Извлечи';
$string['parsonspool'] = 'Редови';
$string['parsonsprogram'] = 'Програмата составена од вашите редови (ја користат Изврши, Чекор и тестовите):';
$string['parsonsremove'] = 'Назад меѓу редовите';
$string['parsonsup'] = 'Помести нагоре';
$string['partial'] = 'Делумно точно: {$a}%';
$string['passed'] = 'Помина';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Ученикот пишува програма во уредувач на код. Со тестови, програмата се извршува на Jobe серверот со влезот на секој тест и се оценува според делот од тестовите со точен излез. Без тестови ја оценува наставникот.';
$string['pluginnameadding'] = 'Додавање CodeLab прашање';
$string['pluginnameediting'] = 'Уредување CodeLab прашање';
$string['pluginnamesummary'] = 'Ученикот пишува програма во C, C++, Python, Java или C#.';
$string['predict'] = 'Предвиди го излезот';
$string['predict_empty'] = 'Напиши излез за секој влез.';
$string['predict_help'] = 'Почетниот код е програмата. Учениците ја читаат и пишуваат што испишува за влезот на секој тест; не можат да ја извршат пред да завршат. Секој тест вреди според својата тежина и се прикажуваат сите тестови, и скриените. Оставете ги очекуваните излези празни за да се земат од програмата. Во прегледот, каде што се гледа точниот одговор, учениците можат да ја извршат програмата и да ја следат чекор по чекор.';
$string['predict_instruction'] = 'Прочитај ја програмата и напиши што испишува.';
$string['predict_label'] = 'Учениците ја читаат програмата и го пишуваат нејзиниот излез';
$string['predict_language'] = 'Предвиди го излезот не е за прашања за SQL и HTML/CSS/JS.';
$string['predict_nooutput'] = 'Излезот не можеше да се земе од програмата. Проверете ги програмата и влезовите или сами напишете ги очекуваните излези.';
$string['predict_noprogram'] = 'Напишете ја програмата во полето за почетен код.';
$string['predict_output'] = 'Што испишува програмата';
$string['predict_step'] = 'Изврши ја програмата или следи ја чекор по чекор за да видиш како дошла до излезот.';
$string['predict_summary'] = 'Точни излези: {$a->passed} од {$a->total}';
$string['predict_yours'] = 'Твојот излез';
$string['prefix'] = 'Код пред';
$string['prefix_help'] = 'Код што при извршувањето се додава пред програмата на ученикот, на пример редови #include или почетокот на класа. Учениците не го гледаат во уредувачот.';
$string['privacy:metadata:history'] = 'Начинот на пишување на одговорот (снимки од кодот со времиња) се чува со обидот во системот за прашања, кој го извезува и брише заедно со обидот.';
$string['privacy:metadata:jobe'] = 'Одговорите се праќаат на Jobe серверот што го поставил администраторот за да се извршат на тестовите на прашањето. Самите одговори ги чува системот за прашања.';
$string['privacy:metadata:jobe:code'] = 'Програмата што ја напишал ученикот';
$string['privacy:metadata:jobe:stdin'] = 'Влезот на тест';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Кога Python се извршува во прелистувачот во обид (Изврши и Чекор), прелистувачот на ученикот го вчитува Pyodide (Python интерпретерот) од адресата што ја поставил администраторот, стандардно од jsDelivr CDN. Не се праќа никаков одговор ниту влез.';
$string['privacy:metadata:pyodide:ipaddress'] = 'IP адресата на прелистувачот на ученикот, како при секое преземање';
$string['privacy:metadata:runner'] = 'Кога администраторот ќе постави CodeLab runner (сопствен или хостиран), одговорите се праќаат таму за да се извршат на тестовите на прашањето (SQL секогаш, другите јазици кога runner е серверот за извршување и оценување), а Изврши во обидот таму ја извршува програмата додека ученикот го пишува влезот. Runner ја чува програмата само додека работи. Самите одговори ги чува системот за прашања.';
$string['privacy:metadata:runner:code'] = 'Програмата што ја напишал ученикот';
$string['privacy:metadata:runner:stdin'] = 'Влезот на тест или влезот што го пишува ученикот';
$string['privacy:metadata:runner:userid'] = 'ID на ученикот, во потпишан токен за Изврши во обидот, за да се ограничи бројот на програми што секој корисник ги извршува истовремено';
$string['randomallok'] = 'Референтното решение работеше без грешки на сите {$a} влезови.';
$string['randomfailed'] = 'Референтното решение падна на {$a} влезови (означени црвено).';
$string['randomgeneratorfailed'] = 'Генераторот падна: {$a}';
$string['randomnogenerator'] = 'Прво напишете генератор на влезови во Python (напредно поле погоре).';
$string['rowsextra'] = 'Редови што не треба да бидат тука ({$a})';
$string['rowsmissing'] = 'Редови што недостасуваат ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Изврши ги тестовите';
$string['sandboxfailed'] = 'Програмата не можеше да се провери на серверот (Jobe). Ќе ја оцени вашиот наставник.';
$string['savefailing'] = 'Зачувај и ако решението не ги поминува тестовите';
$string['showtests'] = 'Тестови во обидот';
$string['showtests_desc'] = 'Учениците можат да ги извршат тестовите што не се скриени пред да предадат';
$string['solution'] = 'Решение';
$string['solution_help'] = 'Програмата на наставникот. Празните очекувани излези на тестовите се пополнуваат со нејзино извршување при зачувување на прашањето; учениците ја гледаат како точен одговор во прегледот.';
$string['solutioncheck'] = 'Проверка на решението';
$string['solutioncheck_help'] = 'При зачувување на прашањето решението се извршува на Jobe со влезот на секој тест што има очекуван излез, а прашањето се зачувува само ако ги помине сите. Штиклирајте го ова поле за сепак да зачувате, на пример додека сè уште ги пишувате тестовите. Кога Jobe не е достапен, прашањето се зачувува без проверка.';
$string['solutionfails'] = 'Решението не го поминува овој тест. Неговиот излез: {$a}';
$string['solutionis'] = 'Решение:';
$string['solutionnocompile'] = 'Решението не се компајлира: {$a}';
$string['suffix'] = 'Код по';
$string['suffix_help'] = 'Код што при извршувањето се додава по програмата на ученикот, на пример функција main што ја повикува функцијата на ученикот, или крајот на класа. Учениците не го гледаат во уредувачот.';
$string['suggestadd'] = 'Додај ги избраните како тестови';
$string['suggestadded'] = 'Додадени тестови: {$a} (скриени, тежина 1). Зачувајте го прашањето за да ги задржите.';
$string['suggestai'] = 'Предложи гранични случаи (AI)';
$string['suggestfailed'] = 'AI не можеше да се праша: {$a}';
$string['suggesting'] = 'Се извршува референтното решение на влезовите…';
$string['suggestinput'] = 'Влез';
$string['suggestnoai'] = 'AI на страницата не може да се користи тука.';
$string['suggestnone'] = 'AI не даде употребливи влезови.';
$string['suggestnoroom'] = 'Нема доволно празни тестови: додајте уште {$a} подолу и повторете.';
$string['suggestnosolution'] = 'Прво напишете го референтното решение.';
$string['suggestoutput'] = 'Излез од референтното решение';
$string['suggestpolicy'] = 'Прифатете ги правилата за AI на страницата за да го користите.';
$string['suggestrandom'] = 'Провери со случајни влезови';
$string['suggestrunfailed'] = 'Референтното решение падна на овој влез:';
$string['template'] = 'Почетен код';
$string['template_help'] = 'Код од кој учениците почнуваат во уредувачот; може да биде празен. За дополнување код напишете цела програма и ставете {{BLANK}} само во ред секаде каде што учениците треба да пишуваат; остатокот е заклучен за нив.';
$string['test'] = 'Тест';
$string['testarguments'] = 'Аргументи';
$string['testcalln'] = 'Тест {no}: повик на функција';
$string['testcalln_help'] = 'Функција од одговорот, нејзините аргументи и очекуваниот резултат, напишани на јазикот на прашањето. Од нив настанува кодот на тестот со една проверка (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), кој можете да го менувате. Овие три полиња не се зачувуваат. Во Java, C# (<code>AssertEq</code>…), JavaScript и TypeScript кодот на тестот може да користи <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> споредува низи и објекти по вредност.';
$string['testcode'] = 'Код на тестот';
$string['testcode_help'] = 'Код што се извршува во овој тест, на пример повик на функцијата што ја пишува ученикот: <code>printf("%d\\n", sum(2, 3));</code> или <code>print(sum(2, 3))</code>. Може да биде празен.

* Ако кодот по програмата на ученикот ја има ознаката <code>{{TEST}}</code>, на пример во main што вие го пишувате, кодот на тестот доаѓа на нејзиното место.
* Инаку C или C++ програма без main добива една: <code>int main(void) { test code return 0; }</code>.
* Во другите јазици кодот на тестот се додава на крајот на програмата.
* Во JavaScript и TypeScript, кодот на тестот што повикува <code>request(</code> го тестира HTTP серверот што програмата го стартува, на пример <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (потребен е CodeLab runner).

Тестот може да има и влез. Учениците го гледаат кодот на тестовите што не се скриени.';
$string['testcoden'] = 'Тест {no}: код на тестот';
$string['testexpected'] = 'Очекуван излез';
$string['testfailed'] = 'Тест {$a}: не помина';
$string['testfunction'] = 'Функција';
$string['testgot'] = 'Излез';
$string['testhidden'] = 'Скриено од учениците';
$string['testinputn'] = 'Тест {no}: влез';
$string['testoutexpected'] = 'Очекувана содржина на излезната датотека';
$string['testoutfile'] = 'Излезна датотека';
$string['testoutfile_help'] = 'Име на датотека што програмата треба да ја запише, на пример <code>results.csv</code>. Тестот поминува кога и исписот и содржината на датотеката се очекуваните; се споредуваат на ист начин. Оставете ја содржината празна за да се земе од решението. Потребен е CodeLab runner.';
$string['testpartial'] = 'Тест {$a->number}: точно {$a->percent}%';
$string['testpassed'] = 'Тест {$a}: помина';
$string['testresult'] = 'Очекуван резултат';
$string['tests'] = 'Тестови';
$string['tests_desc'] = 'Секој тест ѝ дава влез на програмата и го споредува нејзиниот излез со очекуваниот излез. Оставете го очекуваниот излез празен за да се земе од решението. Без тестови одговорите ги оценува наставникот.';
$string['testsetupn'] = 'Податоци за овој тест (SQL)';
$string['testsetupn_help'] = 'SQL што се извршува по скриениот код пред одговорот и пред самиот одговор, на пример INSERT, UPDATE или DELETE на пробни редови. Со различни податоци во секој тест истото барање се проверува на повеќе множества податоци, па одговор што само ги препишува очекуваните редови не поминува. Означете SQL: спореди го само излезот на кодот на тестот кога одговорот ја менува базата (INSERT, UPDATE, DELETE, CREATE TABLE): тогаш кодот на тестот (на пример SELECT * FROM book ORDER BY id) ја покажува состојбата на базата и се споредува само неговиот излез.';
$string['testsof'] = 'Поминати {$a->passed} од {$a->total} тестови';
$string['teststatecheck'] = 'SQL: спореди го само излезот на кодот на тестот';
$string['teststdin'] = 'Влез';
$string['testsummary'] = 'Поминати тестови: {$a->passed} од {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Тежина';
$string['timelimit'] = 'Временско ограничување по тест (s)';
$string['timelimit_help'] = 'Колку секунди смее да трае еден тест: тест што трае подолго паѓа како премногу бавен, и кога неговиот излез е точен. Празно: без ограничување. Од 0.1 до 30. Само CodeLab runner јавува колку траел тестот; на Jobe ова поле нема ефект и единственото ограничување е процесорското време. Времето се мери на серверот и го вклучува стартувањето на јазикот (околу 0.3 секунди за Java и C#), па оставете простор над времето на добро решение.';
$string['tolerance'] = 'Толеранција';
$string['tolerance_help'] = 'За споредба со броеви: најголемата разлика на два броја што сè уште се смета за еднаквост, апсолутна или релативна според поголемиот број. Со 0.001, 3.1416 се совпаѓа со 3.1414, а 1000.4 со 1000.';
$string['tooslow'] = 'Премногу бавно: {$a->time} s, ограничувањето е {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: одговорот е страницата (index.html); CSS и JS датотеките на прашањето се земаат преку елементите link и script или се додаваат на крај. Кодот на секој тест е JavaScript тврдење што се извршува на страницата во jsdom, на пример expect($(\'h1\').textContent).toBe(\'Здраво\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Помошни функции: $, $$, text, style, click, type, submit, wait, expect. jsdom нема распоред: големини и положби не можат да се тестираат. Изврши ја прикажува страницата.';

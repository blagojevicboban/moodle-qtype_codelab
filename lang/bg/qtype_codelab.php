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
 * Strings for component 'qtype_codelab', language 'bg'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Добави още {no} теста';
$string['aihints'] = 'AI обяснения';
$string['aihints_help'] = 'Когато администраторът е включил „AI обяснения на грешки“ в CodeLab за TinyMCE, обучаемите виждат бутон под съобщението на компилатора или грешката в програмата си, с който питат AI на сайта да я обясни. AI има указание никога да не пише поправката. Без тази опция бутонът никога не се показва в тест.';
$string['aihints_label'] = 'Обучаемите могат да питат AI да обясни съобщение на компилатора или грешка';
$string['answer'] = 'Програма';
$string['answerlabel'] = 'Вашата програма ({$a})';
$string['assist'] = 'Помощ при писане';
$string['badargs'] = 'Най-много 16 аргумента, по един на ред, всеки до 256 знака; SQL няма.';
$string['badlimit'] = 'Въведете цяло число от 1 до {$a} или оставете празно за стойността по подразбиране.';
$string['badregex'] = 'Това не е валиден регулярен израз.';
$string['badtimelimit'] = 'Въведете брой секунди от 0.1 до 30 или оставете празно за без ограничение.';
$string['badtolerance'] = 'Въведете число, по-голямо или равно на 0, например 0.001.';
$string['blanks_changed'] = 'Дадената част от програмата не е каквато беше.';
$string['blanks_instruction'] = 'Напиши кода си на празните места. Останалата част от програмата е дадена и не може да се променя.';
$string['blanks_misplaced'] = 'Напишете {{BLANK}} само на отделен ред. Не може да се използва заедно с намирането на грешка.';
$string['blanks_solution'] = 'Решението трябва да бъде целият начален код, с други редове само на местата на {{BLANK}}.';
$string['blanks_unfilled'] = 'Напиши код на всяко празно място в програмата.';
$string['bugline'] = 'Ред с грешката';
$string['bugline_help'] = 'Номер на реда от шаблона (програмата с грешка), в който е грешката, броено от 1. Обучаемите избират този ред измежду редовете на шаблона.';
$string['bugsafe'] = 'Редове, които не са грешката';
$string['bugsafe_help'] = 'Редове от шаблона, които със сигурност не са грешката, например 1-3, 7. Учениците ги виждат заключени и не могат да ги променят, така че имат по-малко редове за подозрение; редът с грешката остава свободен. Оставете празно, за да не се заключва нищо.';
$string['bugsafebug'] = 'Ред {$a} е редът с грешката: не може да се заключи.';
$string['bulkcheck'] = 'Проверка на решенията в CodeLab';
$string['bulkcheck_again'] = 'Провери отново';
$string['bulkcheck_bank'] = 'Банка с въпроси';
$string['bulkcheck_done'] = 'Проверени са {$a->total} въпроса: {$a->ok} преминават всички тестове, {$a->problems} изискват внимание.';
$string['bulkcheck_finished'] = 'Завършено.';
$string['bulkcheck_intro'] = 'Решението на всеки от {$a} въпроса на CodeLab в банките с въпроси на този курс се изпълнява на сървъра Jobe върху тестовете на съответния въпрос, един по един. Въпросите, чието решение се проваля, не се компилира или липсва, се показват първи. Резултатите от вече проверени решения се вземат от кеша.';
$string['bulkcheck_none'] = 'В банките с въпроси на този курс няма въпроси на CodeLab.';
$string['bulkcheck_progress'] = 'Проверка {$a->done} от {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Резултат';
$string['bulkcheck_start'] = 'Стартирай проверката';
$string['cachedef_orderchecks'] = 'Времена на последните проверки на реда и на изходите, за ограничението на минута';
$string['cachedef_results'] = 'Резултати от тестовете на изпратените програми';
$string['check_compile'] = 'Не се компилира';
$string['check_failed'] = 'Преминава {$a->passed} от {$a->total} теста';
$string['check_jobe'] = 'Jobe не успя да я изпълни';
$string['check_nosolution'] = 'Няма решение';
$string['check_notests'] = 'Няма тестове (оценява се от преподавателя)';
$string['check_ok'] = 'Преминава всички тестове ({$a->total})';
$string['checker'] = 'Скрипт за проверка';
$string['checker_empty'] = 'Напишете скрипта за проверка.';
$string['checker_error'] = 'Скриптът за проверка не работи: {$a}';
$string['checker_help'] = 'Функция <code>check(stdin, actual, expected)</code>, която получава входа на теста, изхода на програмата и очаквания изход. Тя връща True или False, число от 0 до 1 (частта от точките на теста) или число и съобщение за ученика. Скриптът се изпълнява на сървъра след програмата на ученика, най-много 5 секунди за всички тестове заедно. Учениците никога не го виждат, а само съобщенията му за тестовете, които не са скрити. Когато скриптът не успее, отговорът се оценява от учителя.';
$string['checker_language'] = 'Въпросите със SQL и HTML не могат да използват скрипт за проверка.';
$string['checker_limit'] = 'Твърде много проверки на изхода за минута. Изчакайте малко и опитайте отново.';
$string['checker_noresult'] = 'Скриптът завърши без резултат.';
$string['checker_unavailable'] = 'Изходите не можаха да бъдат проверени сега. Опитайте отново след малко; това не променя оценката ви.';
$string['checkerlang'] = 'Език на скрипта за проверка';
$string['checkfailed'] = 'Програмата не можа да бъде проверена на сървъра (Jobe), затова този опит не се брои. Натиснете „Провери“ отново след малко.';
$string['checkorder'] = 'Провери реда';
$string['classanalysis'] = 'Анализ';
$string['classanswers'] = 'Отговори';
$string['classempty'] = 'Все още няма отговори.';
$string['classemptyoutput'] = '(няма изход)';
$string['classexportcsv'] = 'Експорт в CSV';
$string['classgrades'] = 'Оценки (в проценти)';
$string['classhidenames'] = 'Скрий имената';
$string['classmessages'] = 'Най-чести съобщения от компилатора';
$string['classnotgraded'] = 'не е оценено';
$string['classother'] = '{$a} отговора на други версии на въпроса не се анализират.';
$string['classpending'] = 'Още {$a} отговора се проверяват; анализът ще се обнови след малко.';
$string['classshownames'] = 'Покажи имената';
$string['classsimilar'] = 'Сходни решения';
$string['classsimilarnote'] = 'Сравнени локално по структура на кода (без да се отчитат имената на променливите, интервалите, коментарите и началният код); прегледайте отговорите, преди да вземете решение.';
$string['classsimilarpart'] = 'Редове {$a->a} от първия и {$a->b} от втория ({$a->percent} %)';
$string['classstudent'] = 'Обучаем {$a}';
$string['classsummary'] = 'Отговори: {$a->answers} · не се компилират: {$a->compile} · грешка в тест: {$a->runtime} · надвишено време или памет: {$a->timelimit}';
$string['classtest'] = 'Тест {$a->n}: {$a->passed} от {$a->total} преминават';
$string['classtesthidden'] = 'Тест {$a->n} (скрит): {$a->passed} от {$a->total} преминават';
$string['classunchecked'] = '{$a} отговора не можаха да бъдат проверени от сървъра.';
$string['classwork'] = 'Работа на класа';
$string['classwrong'] = 'Чести грешни изходи:';
$string['codeheader'] = 'Код';
$string['collapseall'] = 'Свиване на всичко';
$string['compare'] = 'Сравняване на изхода';
$string['compare_help'] = 'Как изходът на програмата се сравнява с очаквания изход на всеки тест.

* **Точно**: всеки знак има значение.
* **Интервалите в края не се броят**: интервалите в края на редовете и празните редове в края се пренебрегват.
* **Редове в произволен ред**: като предишното, но редовете може да са в произволен ред – за SQL заявки без ORDER BY.
* **Числа с допустима грешка**: изходите се сравняват дума по дума и две числа се считат за равни, когато разликата им не надвишава допустимата грешка (абсолютна или относителна спрямо по-голямото число). Интервалите и новите редове между думите не се броят.
* **Регулярен израз**: очакваният изход на всеки тест е регулярен израз (PCRE), който трябва да съвпада с целия изход, например <code>Sum: [0-9]+</code>. Празните очаквани изходи се попълват от решението като шаблони, съвпадащи само с този изход.
* **Скрипт за проверка**: ваш скрипт казва доколко изходът е верен, за задачи с повече от един верен изход и за част от точките.';
$string['comparison_checker'] = 'Скрипт за проверка';
$string['comparison_exact'] = 'Точно';
$string['comparison_numbers'] = 'Числа с допустима грешка';
$string['comparison_regex'] = 'Регулярен израз';
$string['comparison_spaces'] = 'Интервалите в края не се броят';
$string['comparison_unordered'] = 'Редове в произволен ред (SQL редове)';
$string['compileerror'] = 'Програмата не се компилира:';
$string['cputime'] = 'Ограничение за процесорно време (секунди)';
$string['cputime_help'] = 'Максимално процесорно време за едно изпълнение на тест при оценяване на отговора. Празно: настройката на добавката за редактора CodeLab (5 секунди, ако не е променена). Най-много {$a} секунди (зададено от администратора). „Изпълни“ и „Изпълни тестовете“ по време на опита запазват настройката на сайта.';
$string['distractors'] = 'Подвеждащи редове';
$string['distractors_help'] = 'Редове, които се смесват с редовете на решението, но не принадлежат към него, по един на ред (например грешно условие или ненужен ред). Обучаемите, които ги използват, не преминават тестовете.';
$string['expandall'] = 'Разгъване на всичко';
$string['failed'] = 'Неуспешен';
$string['findbug'] = 'Намери грешката';
$string['findbug_help'] = 'Шаблонът е програма с една грешка, а решението е правилната програма. Обучаемите избират реда с грешката и поправят програмата. Половината от оценката е за верния ред, половината за поправка, която минава тестовете. Тестовете трябва да различават двете програми.';
$string['findbug_instruction'] = 'Тази програма има една грешка. Изберете реда, в който е, и после поправете програмата в редактора по-долу.';
$string['findbug_label'] = 'Обучаемите намират реда с грешката и го поправят';
$string['findbug_legend'] = 'Ред с грешката';
$string['findbug_line'] = 'Ред {$a}';
$string['findbug_lineright'] = 'Намерихте реда с грешката.';
$string['findbug_linewrong'] = 'Грешката е на ред {$a}.';
$string['findbug_noline'] = 'Изберете реда с грешката.';
$string['findbugbadline'] = 'Въведете ред от шаблона, от 1 до {$a}.';
$string['findbugbadlinesuggest'] = 'Въведете реда с грешката. Шаблонът и решението се различават на ред: {$a}.';
$string['findbugnosolution'] = 'Въпросът „Намери грешката“ изисква правилната програма като решение.';
$string['findbugnotemplate'] = 'Въпросът „Намери грешката“ изисква шаблон: програмата с грешка.';
$string['findbugnotests'] = 'Въпросът „Намери грешката“ изисква поне един тест.';
$string['gaps'] = 'Полета за попълване';
$string['gaps_help'] = 'Брой изрази, скрити като полета за попълване в редовете на задача на Парсънс (0 само за подреждане). Обучаемите ги попълват, докато подреждат редовете.';
$string['gaps_none'] = '0 (само подреждане)';
$string['generator'] = 'Генератор на входове (Python)';
$string['generator_help'] = 'Няколко реда Python, които отпечатват един случаен вход на задачата. Проверка със случайни входове го изпълнява 20 пъти с друго семе, изпълнява еталонното решение на всеки вход и показва входовете, където то се проваля. Генераторът не се запазва.';
$string['hiddensummary'] = 'Преминати скрити тестове: {$a->passed} от {$a->total}';
$string['history'] = 'История на писането';
$string['history_help'] = 'Докато ученикът отговаря, снимки на кода се пазят с опита: на всеки 25 секунди при промяна, веднага след вмъкване на над 50 знака наведнъж и при всяко Изпълни и Провери. В прегледа учителите, които виждат отчетите на теста, получават времева линия с отбелязани големи вмъквания. Учениците са уведомени.';
$string['history_label'] = 'Записвай как се пише отговорът (времева линия в прегледа)';
$string['historychecks'] = 'Проверки';
$string['historycode'] = 'Кодът в избраната снимка';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Използвани бързи поправки';
$string['historyinsert'] = 'Вмъкнати наведнъж {$a} знака';
$string['historyminutes'] = 'Минути от първата до последната снимка';
$string['historynotice'] = 'Начинът, по който пишете този отговор (снимки на кода), се пази с опита за вашия учител.';
$string['historypasted'] = 'Част от отговора, вмъкната наведнъж';
$string['historypastes'] = 'Големи вмъквания';
$string['historypos'] = 'Снимка {$a->number} от {$a->total}, {$a->time} след първата';
$string['historyruns'] = 'Изпълнения';
$string['historysetting'] = 'История на писането';
$string['historysetting_desc'] = 'Записвай как се пишат отговорите във въпросите с включена опция. Изключено: на този сайт нищо не се записва.';
$string['historyslider'] = 'Снимка';
$string['historytitle'] = 'Как е писан отговорът ({$a} снимки)';
$string['historywarning'] = 'Над половината от този отговор е вмъкнат наведнъж.';
$string['httpneedsrunner'] = 'Тест на HTTP сървър (request) е възможен само когато програмите на този език се оценяват от CodeLab runner.';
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
$string['lang_web'] = 'HTML / CSS / JS (твърдения)';
$string['language'] = 'Език за програмиране';
$string['lockframe'] = 'Показване на кода преди и след';
$string['lockframe_help'] = 'Изключено (по подразбиране): кодът преди и след отговора е скрит и се добавя при изпълнение на програмата. Включено: учениците го виждат като заключени редове около мястото, където пишат. Могат да го четат, но не и да го променят, а като отговор се запазват само техните редове. Не важи за SQL, задачи на Задача на Парсънс, Намери грешката и въпроси с файлове.';
$string['lockframe_label'] = 'Учениците виждат кода преди и след, заключен';
$string['lockframe_locked'] = 'Тази част от програмата е заключена.';
$string['maxcputime'] = 'Максимално процесорно време за въпрос';
$string['maxcputime_desc'] = 'Въпросите не могат да изискват от Jobe повече процесорно време от това, в секунди на изпълнение.';
$string['maxmemory'] = 'Максимална памет за въпрос';
$string['maxmemory_desc'] = 'Въпросите не могат да изискват от Jobe повече памет от това, в MB на изпълнение.';
$string['memorylimit'] = 'Ограничение за памет (MB)';
$string['memorylimit_help'] = 'Максимална памет за едно изпълнение на тест при оценяване на отговора. Празно: стойността по подразбиране на сървъра Jobe. Най-много {$a} MB (зададено от администратора). Език, който се нуждае от повече памет за стартиране (JavaScript изисква 1000 MB), получава необходимото. При CodeLab runner това ограничение не важи за Java, C# и JavaScript: там те винаги получават 256 MB динамична памет.';
$string['noanswer'] = 'Първо напишете програма.';
$string['noassist'] = 'Изключи довършването на код и подсказките (за тестове)';
$string['noexpected'] = 'Задайте очакван изход или решение, от което да бъде изчислен.';
$string['nopaste'] = 'Поставяне';
$string['nopaste_help'] = 'Учениците не могат да поставят или пускат текст в редактора, затова трябва да напишат програмата си. Писането, отмяната и преместването на редове в редактора работят. Това обезкуражава копирането от други страници по време на тест, но не е гаранция: ученик, който изключи скриптовете в браузъра, пак може да постави текст, затова го съчетайте със справката за сходство в анализа на класа.';
$string['nopaste_label'] = 'Блокиране на поставянето и пускането на текст в редактора';
$string['nopastenotice'] = 'Поставянето е изключено за този въпрос. Напишете програмата си.';
$string['notes_line'] = 'Ред';
$string['notes_remove'] = 'Премахни';
$string['notes_save'] = 'Запази бележката';
$string['notes_text'] = 'Бележка (празна я премахва)';
$string['notes_title'] = 'Бележки на учителя под редовете на отговора';
$string['noteslimit'] = 'Този отговор има твърде много бележки.';
$string['ordercheck'] = 'Провери реда';
$string['ordercheck_help'] = 'Обучаемите могат да натиснат „Провери реда“, за да видят колко реда са на мястото си, но никога кои точно. Един ред е на мястото си, когато принадлежи към най-дългата обща подредица на техните редове и редовете на решението (в Python – и със същия отстъп); интервалите не се броят, а подвеждащите редове никога не са на мястото си. С част от оценката: отговор, който не преминава тестовете, получава до половината от точките за редовете на мястото си. Тестовете все пак определят пълната оценка.';
$string['ordercheck_off'] = 'Не';
$string['ordercheck_on'] = 'Да';
$string['ordercheck_partial'] = 'Да, с част от оценката за реда';
$string['ordercheckfailed'] = 'Редът не можа да бъде проверен.';
$string['orderchecklimit'] = 'Твърде много проверки на реда за минута. Изчакайте малко и опитайте отново.';
$string['orderresult'] = 'Редове на мястото си: {$a->placed} от {$a->total}';
$string['outfilemissing'] = 'Програмата не записа файла {$a}.';
$string['outfilename'] = 'Файл {$a}';
$string['outfileneedsrunner'] = 'Изходен файл може да се провери само когато програмите на този език се оценяват от CodeLab runner (не за SQL и HTML).';
$string['params'] = 'Параметри';
$string['params_badline'] = 'Ред {$a} не е правилен. Примери: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Оставете очаквания изход празен, за да се изчислява за всеки вариант.';
$string['params_count'] = 'Брой варианти';
$string['params_help'] = 'Всеки ученик получава други стойности. Напишете по един параметър на ред и поставете {{k}} в текста на въпроса, кода и тестовете. Диапазон, списък от стойности или стойности, които вървят заедно: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Оставете очакваните изходи празни: решението ги изчислява за всеки вариант.';
$string['params_newvalues'] = 'Нови стойности';
$string['params_nooutput'] = 'очакваният изход не можа да се изчисли, затова въпросът не е запазен. {$a}';
$string['params_regrade'] = 'Новата версия на въпроса няма вариант със стойностите от този опит.';
$string['params_toomany'] = 'Варианти: {$a->variants}, тестове: {$a->tests}, което е {$a->runs} изпълнения на решението, а са позволени {$a->max}. Изберете по-малко варианти или тестове.';
$string['params_undeclared'] = 'Тези означения не са параметри и остават, както са:';
$string['params_unused'] = 'Не се използва във въпроса: {$a}';
$string['params_variant'] = 'Вариант {$a->number} ({$a->values})';
$string['parsons'] = 'Задача на Парсънс';
$string['parsons_help'] = 'Обучаемите не пишат програмата: получават редовете на решението, разбъркани заедно с подвеждащите редове, и ги подреждат (в Python – и с правилния отстъп). Съставената от тях програма се оценява с тестовете както обикновено.';
$string['parsons_label'] = 'Отговорете, като подредите редовете на решението';
$string['parsonsadd'] = 'Добави към програмата: {$a}';
$string['parsonsanswer'] = 'Вашата програма';
$string['parsonsdown'] = 'Премести надолу';
$string['parsonsgap'] = 'Поле за попълване на ред {$a}';
$string['parsonshint'] = 'Плъзнете редовете във вашата програма в правилния ред или щракнете върху ред, за да го добавите в края. Някои редове може да не са нужни.';
$string['parsonsindent'] = 'Увеличи отстъпа';
$string['parsonsnosolution'] = 'Задачата на Парсънс изисква решение: неговите редове са тези, които обучаемите подреждат.';
$string['parsonsoutdent'] = 'Намали отстъпа';
$string['parsonspool'] = 'Редове';
$string['parsonsprogram'] = 'Програмата, съставена от вашите редове (използва се от Изпълни, Стъпка и тестовете):';
$string['parsonsremove'] = 'Върни при редовете';
$string['parsonsup'] = 'Премести нагоре';
$string['partial'] = 'Частично вярно: {$a}%';
$string['passed'] = 'Преминат';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Обучаемият пише програма в редактор за код. При наличие на тестове програмата се изпълнява на сървъра Jobe с входа на всеки тест и се оценява според дела на тестовете с верен изход. Без тестове я оценява преподавателят.';
$string['pluginnameadding'] = 'Добавяне на въпрос CodeLab';
$string['pluginnameediting'] = 'Редактиране на въпрос CodeLab';
$string['pluginnamesummary'] = 'Обучаемият пише програма на C, C++, Python, Java или C#.';
$string['predict'] = 'Предвиди изхода';
$string['predict_empty'] = 'Напиши изход за всеки вход.';
$string['predict_help'] = 'Началният код е програмата. Учениците я четат и пишат какво извежда за входа на всеки тест; не могат да я изпълнят, преди да приключат. Всеки тест се брои според тежестта си и се показват всички тестове, и скритите. Оставете очакваните изходи празни, за да се вземат от програмата. В прегледа, където се показва верният отговор, учениците могат да изпълнят програмата и да я проследят стъпка по стъпка.';
$string['predict_instruction'] = 'Прочети програмата и напиши какво извежда.';
$string['predict_label'] = 'Учениците четат програмата и пишат изхода ѝ';
$string['predict_language'] = 'Предвиди изхода не е за въпроси по SQL и HTML/CSS/JS.';
$string['predict_nooutput'] = 'Изходът не можа да се вземе от програмата. Проверете програмата и входовете или напишете сами очакваните изходи.';
$string['predict_noprogram'] = 'Напишете програмата в полето за начален код.';
$string['predict_output'] = 'Какво извежда програмата';
$string['predict_step'] = 'Изпълни програмата или я проследи стъпка по стъпка, за да видиш как е стигнала до изхода.';
$string['predict_summary'] = 'Верни изходи: {$a->passed} от {$a->total}';
$string['predict_yours'] = 'Твоят изход';
$string['prefix'] = 'Код преди';
$string['prefix_help'] = 'Код, добавян преди програмата на обучаемия при изпълнение, например #include редове или начало на клас. Обучаемите не го виждат в редактора.';
$string['privacy:metadata:history'] = 'Начинът на писане на отговора (снимки на кода с часове) се пази с опита в системата за въпроси, която го изнася и изтрива заедно с опита.';
$string['privacy:metadata:jobe'] = 'Отговорите се изпращат до сървъра Jobe, зададен от администратора, за да се изпълнят върху тестовете на въпроса. Самите отговори се съхраняват от системата за въпроси.';
$string['privacy:metadata:jobe:code'] = 'Програмата, написана от обучаемия';
$string['privacy:metadata:jobe:stdin'] = 'Входът на тест';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Когато Python се изпълнява в браузъра по време на опит (Изпълни и Стъпка), браузърът на обучаемия зарежда Pyodide (интерпретатора на Python) от адреса, зададен от администратора – по подразбиране jsDelivr CDN. Не се изпращат нито отговор, нито входни данни.';
$string['privacy:metadata:pyodide:ipaddress'] = 'IP адресът на браузъра на обучаемия, както при всяко изтегляне';
$string['privacy:metadata:runner'] = 'Когато администраторът настрои CodeLab runner (собствен или хостван), отговорите се изпращат там за изпълнение върху тестовете на въпроса (за SQL винаги, за другите езици – когато runner е сървърът за изпълнение и оценяване), а „Изпълни“ по време на опита изпълнява програмата там, докато обучаемият въвежда входните данни. Runner пази програмата само докато се изпълнява. Самите отговори се съхраняват от системата за въпроси.';
$string['privacy:metadata:runner:code'] = 'Програмата, написана от обучаемия';
$string['privacy:metadata:runner:stdin'] = 'Входът на тест или входът, който обучаемият въвежда';
$string['privacy:metadata:runner:userid'] = 'Идентификаторът на обучаемия, в подписан токен за „Изпълни“ по време на опита, за ограничаване на броя едновременно изпълнявани програми от един потребител';
$string['randomallok'] = 'Еталонното решение работи без грешки на всичките {$a} входа.';
$string['randomfailed'] = 'Еталонното решение се провали на {$a} входа (в червено).';
$string['randomgeneratorfailed'] = 'Генераторът се провали: {$a}';
$string['randomnogenerator'] = 'Първо напишете генератор на входове на Python (разширено поле отгоре).';
$string['rowsextra'] = 'Редове, които не трябва да са там ({$a})';
$string['rowsmissing'] = 'Липсващи редове ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Изпълни тестовете';
$string['sandboxfailed'] = 'Програмата не можа да бъде проверена на сървъра (Jobe). Преподавателят ще я оцени.';
$string['savefailing'] = 'Запази, дори ако решението не преминава тестовете';
$string['showtests'] = 'Тестове по време на опита';
$string['showtests_desc'] = 'Обучаемите могат да изпълняват тестовете, които не са скрити, преди да предадат';
$string['solution'] = 'Решение';
$string['solution_help'] = 'Програмата на преподавателя. Празните очаквани изходи на тестовете се попълват чрез нейното изпълнение при запазване на въпроса; обучаемите я виждат като верен отговор при прегледа.';
$string['solutioncheck'] = 'Проверка на решението';
$string['solutioncheck_help'] = 'При запазване на въпроса решението се изпълнява на Jobe с входа на всеки тест, който има очакван изход, и въпросът се запазва само ако премине всички. Поставете отметка тук, за да запазите въпреки това – например докато все още пишете тестовете. Когато Jobe е недостъпен, въпросът се запазва без проверка.';
$string['solutionfails'] = 'Решението не преминава този тест. Неговият изход: {$a}';
$string['solutionis'] = 'Примерно решение:';
$string['solutionnocompile'] = 'Решението не се компилира: {$a}';
$string['suffix'] = 'Код след';
$string['suffix_help'] = 'Код, добавян след програмата на обучаемия при изпълнение, например функция main, която извиква функцията на обучаемия, или край на клас. Обучаемите не го виждат в редактора.';
$string['suggestadd'] = 'Добави избраните като тестове';
$string['suggestadded'] = 'Добавени тестове: {$a} (скрити, тегло 1). Запазете въпроса, за да ги задържите.';
$string['suggestai'] = 'Предложи гранични случаи (ИИ)';
$string['suggestfailed'] = 'ИИ не можа да бъде попитан: {$a}';
$string['suggesting'] = 'Еталонното решение се изпълнява на входовете…';
$string['suggestinput'] = 'Вход';
$string['suggestnoai'] = 'ИИ на сайта не може да се използва тук.';
$string['suggestnone'] = 'ИИ не даде използваеми входове.';
$string['suggestnoroom'] = 'Няма достатъчно празни тестове: добавете още {$a} по-долу и повторете.';
$string['suggestnosolution'] = 'Първо напишете еталонното решение.';
$string['suggestoutput'] = 'Изход на еталонното решение';
$string['suggestpolicy'] = 'Приемете правилата за ИИ на сайта, за да го използвате.';
$string['suggestrandom'] = 'Провери със случайни входове';
$string['suggestrunfailed'] = 'Еталонното решение се провали на този вход:';
$string['template'] = 'Начален код';
$string['template_help'] = 'Код, от който обучаемите започват в редактора; може да е празен. За допълване на код напишете цяла програма и поставете {{BLANK}} само на ред навсякъде, където учениците трябва да пишат; останалото е заключено за тях.';
$string['test'] = 'Тест';
$string['testarguments'] = 'Аргументи';
$string['testcalln'] = 'Тест {no}: извикване на функция';
$string['testcalln_help'] = 'Функция от отговора, нейните аргументи и очакваният резултат, записани на езика на въпроса. От тях се попълва кодът на теста с една проверка (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), който можете да редактирате. Тези три полета не се записват. В Java, C# (<code>AssertEq</code>…), JavaScript и TypeScript кодът на теста може да използва <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> сравнява масиви и обекти по стойност.';
$string['testcode'] = 'Тестов код';
$string['testcode_help'] = 'Код, който се изпълнява в този тест, например извикване на функцията, написана от обучаемия: <code>printf("%d\\n", sum(2, 3));</code> или <code>print(sum(2, 3))</code>. Може да е празен.

* Ако кодът след програмата на обучаемия съдържа маркера <code>{{TEST}}</code>, например вътре в написана от вас функция main, тестовият код заема неговото място.
* В противен случай програма на C или C++ без main получава такава: <code>int main(void) { test code return 0; }</code>.
* При другите езици тестовият код се добавя в края на програмата.
* В JavaScript и TypeScript код на тест, който извиква <code>request(</code>, проверява HTTP сървъра, стартиран от програмата, например <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (нужен е CodeLab runner).

Тестът може да има и вход. Обучаемите виждат тестовия код на тестовете, които не са скрити.';
$string['testcoden'] = 'Тест {no}: тестов код';
$string['testexpected'] = 'Очакван изход';
$string['testfailed'] = 'Тест {$a}: неуспешен';
$string['testfunction'] = 'Функция';
$string['testgot'] = 'Изход';
$string['testhidden'] = 'Скрит от обучаемите';
$string['testinputn'] = 'Тест {no}: вход';
$string['testoutexpected'] = 'Очаквано съдържание на изходния файл';
$string['testoutfile'] = 'Изходен файл';
$string['testoutfile_help'] = 'Име на файл, който програмата трябва да запише, например <code>results.csv</code>. Тестът преминава, когато и изходът, и съдържанието на файла са очакваните; сравняват се по един и същ начин. Оставете съдържанието празно, за да се вземе от решението. Нужен е CodeLab runner.';
$string['testpartial'] = 'Тест {$a->number}: {$a->percent}% вярно';
$string['testpassed'] = 'Тест {$a}: преминат';
$string['testresult'] = 'Очакван резултат';
$string['tests'] = 'Тестове';
$string['tests_desc'] = 'Всеки тест подава вход на програмата и сравнява изхода ѝ с очаквания изход. Оставете очаквания изход празен, за да се вземе от решението. Без тестове преподавателят оценява отговорите.';
$string['testsetupn'] = 'Данни за този тест (SQL)';
$string['testsetupn_help'] = 'SQL, който се изпълнява след скрития код преди отговора и преди самия отговор, например INSERT, UPDATE или DELETE на примерни редове. С различни данни във всеки тест една и съща заявка се проверява върху няколко набора от данни, така че отговор, който само преписва очакваните редове, не минава. Отбележете SQL: сравнявай само изхода на кода на теста, когато отговорът променя базата (INSERT, UPDATE, DELETE, CREATE TABLE): тогава кодът на теста (например SELECT * FROM book ORDER BY id) показва състоянието на базата и се сравнява само неговият изход.';
$string['testsof'] = 'Преминати {$a->passed} от {$a->total} теста';
$string['teststatecheck'] = 'SQL: сравнявай само изхода на кода на теста';
$string['teststdin'] = 'Вход';
$string['testsummary'] = 'Преминати тестове: {$a->passed} от {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Тежест';
$string['timelimit'] = 'Ограничение за време на тест (s)';
$string['timelimit_help'] = 'Секунди, които може да отнеме един тест: тест, който се изпълнява по-дълго, се проваля като твърде бавен, дори изходът му да е верен. Празно: без ограничение. От 0.1 до 30. Само CodeLab runner отчита колко време се е изпълнявал тестът; при Jobe това поле няма ефект и единственото ограничение е процесорното време. Времето се измерва на сървъра и включва стартирането на езика (около 0.3 секунди за Java и C#), затова оставете резерв над времето на добро решение.';
$string['tolerance'] = 'Допустима грешка';
$string['tolerance_help'] = 'За сравняване на числа: най-голямата разлика между две числа, при която те все още се считат за равни – абсолютна или относителна спрямо по-голямото число. При 0.001, 3.1416 съвпада с 3.1414, а 1000.4 съвпада с 1000.';
$string['tooslow'] = 'Твърде бавно: {$a->time} s, ограничението е {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: отговорът е страницата (index.html); CSS и JS файловете на въпроса се вземат чрез елементите link и script или се добавят в края. Кодът на всеки тест е JavaScript твърдение, изпълнявано върху страницата в jsdom, например expect($(\'h1\').textContent).toBe(\'Здравей\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Помощни функции: $, $$, text, style, click, type, submit, wait, expect. jsdom няма оформление: размери и позиции не могат да се тестват. Изпълни показва страницата.';

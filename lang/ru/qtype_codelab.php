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
 * Strings for component 'qtype_codelab', language 'ru'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Добавить ещё {no} тестов';
$string['aihints'] = 'Объяснения ИИ';
$string['aihints_help'] = 'Если администратор включил объяснения ошибок ИИ в CodeLab для TinyMCE, ученики получают кнопку под сообщением компилятора или ошибкой своей программы, по которой ИИ сайта объясняет причину. ИИ запрещено писать готовое исправление. Без этой опции кнопка в тесте никогда не показывается.';
$string['aihints_label'] = 'Ученики могут просить ИИ объяснить сообщение компилятора или ошибку';
$string['answer'] = 'Программа';
$string['answerlabel'] = 'Ваша программа ({$a})';
$string['assist'] = 'Подсказки при наборе';
$string['badargs'] = 'Не более 16 аргументов, по одному в строке, каждый до 256 символов; у SQL их нет.';
$string['badlimit'] = 'Введите целое число от 1 до {$a} или оставьте пустым для значения по умолчанию.';
$string['badregex'] = 'Недопустимое регулярное выражение.';
$string['badtimelimit'] = 'Введите число секунд от 0.1 до 30 или оставьте пустым, чтобы не ограничивать.';
$string['badtolerance'] = 'Введите число не меньше 0, например 0.001.';
$string['blanks_changed'] = 'Заданная часть программы не такая, какой была.';
$string['blanks_instruction'] = 'Напишите код в пустых местах. Остальная часть программы задана, её нельзя менять.';
$string['blanks_misplaced'] = 'Напишите {{BLANK}} отдельной строкой. Нельзя использовать вместе с поиском ошибки.';
$string['blanks_solution'] = 'Решение должно быть полным начальным кодом с другими строками только на местах {{BLANK}}.';
$string['blanks_unfilled'] = 'Напишите код в каждом пустом месте программы.';
$string['bugline'] = 'Строка с ошибкой';
$string['bugline_help'] = 'Номер строки шаблона (программы с ошибкой), в которой ошибка, считая от 1. Студенты выбирают эту строку среди строк шаблона.';
$string['bugsafe'] = 'Строки, где нет ошибки';
$string['bugsafe_help'] = 'Строки шаблона, в которых точно нет ошибки, например 1-3, 7. Ученики видят их заблокированными и не могут менять, поэтому у них меньше строк для подозрений; строка с ошибкой остаётся свободной. Оставьте пустым, чтобы ничего не блокировать.';
$string['bugsafebug'] = 'Строка {$a} содержит ошибку: её нельзя заблокировать.';
$string['bulkcheck'] = 'Проверить решения CodeLab';
$string['bulkcheck_again'] = 'Проверить снова';
$string['bulkcheck_bank'] = 'Банк вопросов';
$string['bulkcheck_done'] = 'Проверено вопросов: {$a->total}. Проходят все тесты: {$a->ok}, требуют внимания: {$a->problems}.';
$string['bulkcheck_finished'] = 'Готово.';
$string['bulkcheck_intro'] = 'Решение каждого из {$a} вопросов CodeLab в банках вопросов этого курса по очереди запускается на сервере Jobe на тестах этого вопроса. Вопросы, решения которых не проходят тесты, не компилируются или отсутствуют, выводятся первыми. Результаты ранее проверенных решений берутся из кеша.';
$string['bulkcheck_none'] = 'В банках вопросов этого курса нет вопросов CodeLab.';
$string['bulkcheck_progress'] = 'Проверка {$a->done} из {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Результат';
$string['bulkcheck_start'] = 'Начать проверку';
$string['cachedef_orderchecks'] = 'Время последних проверок порядка и вывода, для ограничения в минуту';
$string['cachedef_results'] = 'Результаты тестов отправленных программ';
$string['check_compile'] = 'Не компилируется';
$string['check_failed'] = 'Проходит {$a->passed} из {$a->total} тестов';
$string['check_jobe'] = 'Jobe не смог выполнить';
$string['check_nosolution'] = 'Нет решения';
$string['check_notests'] = 'Нет тестов (оценивается преподавателем)';
$string['check_ok'] = 'Проходит все тесты ({$a->total})';
$string['checker'] = 'Скрипт проверки';
$string['checker_empty'] = 'Напишите скрипт проверки.';
$string['checker_error'] = 'Скрипт проверки не работает: {$a}';
$string['checker_help'] = 'Функция <code>check(stdin, actual, expected)</code>, которая получает ввод теста, вывод программы и ожидаемый вывод. Она возвращает True или False, число от 0 до 1 (часть баллов за тест) либо число и сообщение для студента. Скрипт выполняется на сервере после программы студента, не более 5 секунд на все тесты вместе. Студенты никогда его не видят, только его сообщения для тестов, которые не скрыты. Если скрипт не сработал, ответ оценивает преподаватель.';
$string['checker_language'] = 'Вопросы SQL и HTML не могут использовать скрипт проверки.';
$string['checker_limit'] = 'Слишком много проверок вывода за минуту. Немного подождите и попробуйте снова.';
$string['checker_noresult'] = 'Скрипт завершился без результата.';
$string['checker_unavailable'] = 'Сейчас не удалось проверить вывод. Попробуйте снова через минуту; на вашу оценку это не влияет.';
$string['checkerlang'] = 'Язык скрипта проверки';
$string['checkfailed'] = 'Не удалось проверить программу на сервере (Jobe), поэтому эта попытка не засчитывается. Нажмите «Проверить» ещё раз через мгновение.';
$string['checkorder'] = 'Проверить порядок';
$string['classanalysis'] = 'Анализ';
$string['classanswers'] = 'Ответы';
$string['classempty'] = 'Ответов пока нет.';
$string['classemptyoutput'] = '(нет вывода)';
$string['classexportcsv'] = 'Экспорт в CSV';
$string['classgrades'] = 'Оценки (проценты)';
$string['classhidenames'] = 'Скрыть имена';
$string['classmessages'] = 'Наиболее частые сообщения компилятора';
$string['classnotgraded'] = 'не оценено';
$string['classother'] = 'Ответы к другим версиям вопроса ({$a}) не включены в анализ.';
$string['classpending'] = 'Ещё {$a} ответов проверяются; анализ обновится через мгновение.';
$string['classshownames'] = 'Показать имена';
$string['classsimilar'] = 'Похожие работы';
$string['classsimilarnote'] = 'Сравнение выполняется локально по структуре кода (без учёта имён переменных, пробелов, комментариев и исходного шаблона); просмотрите ответы перед принятием решения.';
$string['classsimilarpart'] = 'Строки {$a->a} первого и {$a->b} второго ({$a->percent} %)';
$string['classstudent'] = 'Ученик {$a}';
$string['classsummary'] = 'Ответов: {$a->answers} · не компилируются: {$a->compile} · ошибка в тесте: {$a->runtime} · превышен лимит времени или памяти: {$a->timelimit}';
$string['classtest'] = 'Тест {$a->n}: прошли {$a->passed} из {$a->total}';
$string['classtesthidden'] = 'Тест {$a->n} (скрытый): прошли {$a->passed} из {$a->total}';
$string['classunchecked'] = 'Ответов, которые не удалось проверить на сервере: {$a}.';
$string['classwork'] = 'Работа класса';
$string['classwrong'] = 'Частые неверные выводы:';
$string['codeheader'] = 'Код';
$string['collapseall'] = 'Свернуть все';
$string['compare'] = 'Сравнение вывода';
$string['compare_help'] = 'Способ сравнения вывода программы с ожидаемым выводом каждого теста.

* **Точное совпадение**: учитывается каждый символ.
* **Пробелы в конце не учитываются**: пробелы в конце строк и пустые строки в конце игнорируются.
* **Строки в любом порядке**: как предыдущий вариант, но строки могут идти в любом порядке — для SQL-запросов без ORDER BY.
* **Числа с допуском**: вывод сравнивается пословно, и два числа считаются равными, если отличаются не более чем на величину допуска (абсолютного или относительного к большему числу). Пробелы и переводы строк между словами не учитываются.
* **Регулярное выражение**: ожидаемый вывод каждого теста задаётся регулярным выражением (PCRE), которому должен соответствовать весь вывод, например <code>Sum: [0-9]+</code>. Пустые ожидаемые выводы заполняются из решения как шаблоны, совпадающие только с этим выводом.
* **Скрипт проверки**: ваш скрипт определяет, насколько вывод верен, для задач с несколькими верными выводами и для части баллов.';
$string['comparison_checker'] = 'Скрипт проверки';
$string['comparison_exact'] = 'Точное совпадение';
$string['comparison_numbers'] = 'Числа с допуском';
$string['comparison_regex'] = 'Регулярное выражение';
$string['comparison_spaces'] = 'Пробелы в конце не учитываются';
$string['comparison_unordered'] = 'Строки в любом порядке (строки SQL)';
$string['compileerror'] = 'Программа не компилируется:';
$string['cputime'] = 'Лимит времени ЦП (в секундах)';
$string['cputime_help'] = 'Максимальное время ЦП на один запуск теста при оценивании ответа. Если пусто — используется настройка плагина редактора CodeLab (5 секунд по умолчанию). Не более {$a} секунд (задано администратором). Кнопки «Запустить» и «Запустить тесты» в попытке используют настройку сайта.';
$string['distractors'] = 'Лишние строки (дистракторы)';
$string['distractors_help'] = 'Строки, которые перемешиваются со строками решения, но не принадлежат ему — по одной на строку (например, неверное условие или лишний оператор). Ученики, использовавшие их, не пройдут тесты.';
$string['expandall'] = 'Развернуть все';
$string['failed'] = 'Не пройден';
$string['findbug'] = 'Найди ошибку';
$string['findbug_help'] = 'Шаблон — это программа с одной ошибкой, а решение — правильная программа. Студенты выбирают строку с ошибкой и исправляют программу. Половина оценки за верную строку, половина за исправление, проходящее тесты. Тесты должны различать эти две программы.';
$string['findbug_instruction'] = 'В этой программе одна ошибка. Выберите строку с ошибкой, затем исправьте программу в редакторе ниже.';
$string['findbug_label'] = 'Студенты находят строку с ошибкой и исправляют её';
$string['findbug_legend'] = 'Строка с ошибкой';
$string['findbug_line'] = 'Строка {$a}';
$string['findbug_lineright'] = 'Вы нашли строку с ошибкой.';
$string['findbug_linewrong'] = 'Ошибка в строке {$a}.';
$string['findbug_noline'] = 'Выберите строку с ошибкой.';
$string['findbugbadline'] = 'Введите строку шаблона от 1 до {$a}.';
$string['findbugbadlinesuggest'] = 'Введите строку с ошибкой. Шаблон и решение различаются в строке: {$a}.';
$string['findbugnosolution'] = 'Вопросу «Найди ошибку» нужна правильная программа в качестве решения.';
$string['findbugnotemplate'] = 'Вопросу «Найди ошибку» нужен шаблон: программа с ошибкой.';
$string['findbugnotests'] = 'Вопросу «Найди ошибку» нужен хотя бы один тест.';
$string['gaps'] = 'Пропуски для заполнения';
$string['gaps_help'] = 'Количество выражений, скрытых в виде пропусков в строках задачи Парсонса (0 — только упорядочивание). Ученики заполняют их, расставляя строки в нужном порядке.';
$string['gaps_none'] = '0 (только упорядочивание)';
$string['generator'] = 'Генератор входных данных (Python)';
$string['generator_help'] = 'Несколько строк Python, которые печатают один случайный вход задачи. Проверка случайными входами запускает его 20 раз с другим зерном, запускает эталонное решение на каждом входе и показывает входы, на которых оно падает. Генератор не сохраняется.';
$string['hiddensummary'] = 'Скрытых тестов пройдено: {$a->passed} из {$a->total}';
$string['history'] = 'История написания';
$string['history_help'] = 'Пока студент отвечает, снимки кода сохраняются вместе с попыткой: каждые 25 секунд при изменении, сразу после вставки более 50 символов за раз и при каждом Запуске и Проверке. В просмотре преподаватели, видящие отчёты теста, получают шкалу времени с отмеченными большими вставками. Студенты об этом предупреждены.';
$string['history_label'] = 'Записывать, как пишется ответ (шкала времени в просмотре)';
$string['historychecks'] = 'Проверки';
$string['historycode'] = 'Код в выбранном снимке';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Использовано быстрых исправлений';
$string['historyinsert'] = 'Вставлено за раз символов: {$a}';
$string['historyminutes'] = 'Минут от первого до последнего снимка';
$string['historynotice'] = 'То, как вы пишете этот ответ (снимки кода), сохраняется вместе с попыткой для преподавателя.';
$string['historypasted'] = 'Доля ответа, вставленная за раз';
$string['historypastes'] = 'Большие вставки';
$string['historypos'] = 'Снимок {$a->number} из {$a->total}, через {$a->time} после первого';
$string['historyruns'] = 'Запуски';
$string['historysetting'] = 'История написания';
$string['historysetting_desc'] = 'Записывать, как пишутся ответы в вопросах с включённой опцией. Выключено: на этом сайте ничего не записывается.';
$string['historyslider'] = 'Снимок';
$string['historytitle'] = 'Как писался ответ (снимков: {$a})';
$string['historywarning'] = 'Больше половины этого ответа вставлено за раз.';
$string['httpneedsrunner'] = 'Тест HTTP-сервера (request) возможен, только когда программы этого языка оцениваются на CodeLab runner.';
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
$string['lang_web'] = 'HTML / CSS / JS (утверждения)';
$string['language'] = 'Язык программирования';
$string['lockframe'] = 'Показывать код до и после';
$string['lockframe_help'] = 'Выключено (по умолчанию): код до и после ответа скрыт и добавляется при запуске программы. Включено: студенты видят его как заблокированные строки вокруг места, где они пишут. Они могут его читать, но не менять, а как ответ сохраняются только их собственные строки. Не для SQL, задач «Задача Парсонса», «Найди ошибку» и вопросов с файлами.';
$string['lockframe_label'] = 'Студенты видят код до и после, заблокированным';
$string['lockframe_locked'] = 'Эта часть программы заблокирована.';
$string['maxcputime'] = 'Максимальное время ЦП для вопроса';
$string['maxcputime_desc'] = 'Вопросы не могут запрашивать у Jobe больше времени ЦП, чем указано здесь (в секундах на запуск).';
$string['maxmemory'] = 'Максимальный объём памяти для вопроса';
$string['maxmemory_desc'] = 'Вопросы не могут запрашивать у Jobe больше памяти, чем указано здесь (в МБ на запуск).';
$string['memorylimit'] = 'Лимит памяти (МБ)';
$string['memorylimit_help'] = 'Максимальный объём памяти на один запуск теста при оценивании ответа. Если пусто — значение по умолчанию сервера Jobe. Не более {$a} МБ (задано администратором). Язык, которому для запуска нужно больше памяти (для JavaScript требуется 1000 МБ), получает необходимый минимум. На CodeLab runner этот лимит не применяется к Java, C# и JavaScript: там им всегда выделяется куча 256 МБ.';
$string['noanswer'] = 'Сначала напишите программу.';
$string['noassist'] = 'Отключить автодополнение кода и подсказки (для контрольных)';
$string['noexpected'] = 'Укажите ожидаемый вывод или решение, по которому его можно вычислить.';
$string['nopaste'] = 'Вставка';
$string['nopaste_help'] = 'Ученики не могут вставлять или перетаскивать текст в редактор, поэтому им придётся набрать программу. Набор текста, отмена и перемещение строк внутри редактора продолжают работать. Это удерживает от копирования с других страниц во время теста, но не является гарантией: ученик, отключивший скрипты в браузере, всё равно может вставить текст, поэтому используйте это вместе с отчётом о сходстве в анализе класса.';
$string['nopaste_label'] = 'Запретить вставку и перетаскивание текста в редактор';
$string['nopastenotice'] = 'Вставка отключена для этого вопроса. Наберите программу.';
$string['notes_line'] = 'Строка';
$string['notes_remove'] = 'Удалить';
$string['notes_save'] = 'Сохранить заметку';
$string['notes_text'] = 'Заметка (пустая удаляет её)';
$string['notes_title'] = 'Заметки учителя под строками ответа';
$string['noteslimit'] = 'В этом ответе слишком много заметок.';
$string['ordercheck'] = 'Проверка порядка';
$string['ordercheck_help'] = 'Ученики могут нажать «Проверить порядок», чтобы узнать, сколько строк стоит на своих местах, без указания, какие именно. Строка считается на месте, если она входит в наибольшую общую подпоследовательность строк ученика и решения (в Python также с правильным отступом); пробелы не учитываются, а лишние строки никогда не считаются верными. При частичной оценке ответ, не прошедший тесты, получает до половины балла за строки на своих местах. Полный балл по-прежнему определяют тесты.';
$string['ordercheck_off'] = 'Нет';
$string['ordercheck_on'] = 'Да';
$string['ordercheck_partial'] = 'Да, с частичной оценкой за порядок';
$string['ordercheckfailed'] = 'Не удалось проверить порядок.';
$string['orderchecklimit'] = 'Слишком много проверок порядка в минуту. Подождите немного и повторите попытку.';
$string['orderresult'] = 'Строк на своих местах: {$a->placed} из {$a->total}';
$string['outfilemissing'] = 'Программа не записала файл {$a}.';
$string['outfilename'] = 'Файл {$a}';
$string['outfileneedsrunner'] = 'Выходной файл можно проверить, только когда программы этого языка оцениваются на CodeLab runner (не для SQL и HTML).';
$string['params'] = 'Параметры';
$string['params_badline'] = 'Строка {$a} неверна. Примеры: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Оставьте ожидаемый вывод пустым, чтобы он вычислялся для каждого варианта.';
$string['params_count'] = 'Число вариантов';
$string['params_help'] = 'Каждый ученик получает другие значения. Пишите по одному параметру в строке и вставьте {{k}} в текст вопроса, код и тесты. Диапазон, список значений или значения, которые идут вместе: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Ожидаемый вывод оставьте пустым: решение вычислит его для каждого варианта.';
$string['params_newvalues'] = 'Новые значения';
$string['params_nooutput'] = 'ожидаемый вывод не удалось вычислить, поэтому вопрос не сохранён. {$a}';
$string['params_regrade'] = 'В новой версии вопроса нет варианта со значениями этой попытки.';
$string['params_toomany'] = 'Вариантов: {$a->variants}, тестов: {$a->tests}, всего запусков решения: {$a->runs}, разрешено: {$a->max}. Выберите меньше вариантов или тестов.';
$string['params_undeclared'] = 'Эти метки не являются параметрами и остаются как есть:';
$string['params_unused'] = 'Не используется в вопросе: {$a}';
$string['params_variant'] = 'Вариант {$a->number} ({$a->values})';
$string['parsons'] = 'Задача Парсонса';
$string['parsons_help'] = 'Ученики не пишут программу с нуля: они получают перемешанные строки решения вместе с лишними строками и расставляют их в правильном порядке (в Python также с нужными отступами). Собранная программа проверяется тестами как обычно.';
$string['parsons_label'] = 'Ответьте, расставив строки решения в правильном порядке';
$string['parsonsadd'] = 'Добавить в программу: {$a}';
$string['parsonsanswer'] = 'Ваша программа';
$string['parsonsdown'] = 'Переместить вниз';
$string['parsonsgap'] = 'Пропуск в строке {$a}';
$string['parsonshint'] = 'Перетащите строки в вашу программу в правильном порядке или нажмите на строку, чтобы добавить её в конец. Некоторые строки могут быть лишними.';
$string['parsonsindent'] = 'Увеличить отступ';
$string['parsonsnosolution'] = 'Для задачи Парсонса требуется решение: именно его строки ученики расставляют по порядку.';
$string['parsonsoutdent'] = 'Уменьшить отступ';
$string['parsonspool'] = 'Строки';
$string['parsonsprogram'] = 'Программа, собранная из ваших строк (её используют «Запустить», «Шаг» и тесты):';
$string['parsonsremove'] = 'Вернуть к списку строк';
$string['parsonsup'] = 'Переместить вверх';
$string['partial'] = 'Частично верно: {$a}%';
$string['passed'] = 'Пройден';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Ученик пишет программу в редакторе кода. Если заданы тесты, программа запускается на сервере Jobe с входными данными каждого теста и оценивается по доле тестов с правильным выводом. Без тестов работу оценивает преподаватель.';
$string['pluginnameadding'] = 'Добавление вопроса CodeLab';
$string['pluginnameediting'] = 'Редактирование вопроса CodeLab';
$string['pluginnamesummary'] = 'Ученик пишет программу на C, C++, Python, Java или C#.';
$string['predict'] = 'Предскажите вывод';
$string['predict_empty'] = 'Напишите вывод для каждого ввода.';
$string['predict_help'] = 'Начальный код — это программа. Ученики читают её и пишут, что она выводит для ввода каждого теста; запустить её до завершения нельзя. Каждый тест учитывается по своему весу, показываются все тесты, в том числе скрытые. Оставьте ожидаемые выводы пустыми, чтобы взять их из программы. При просмотре, где показан правильный ответ, ученики могут запустить программу и пройти её по шагам.';
$string['predict_instruction'] = 'Прочитайте программу и напишите, что она выводит.';
$string['predict_label'] = 'Ученики читают программу и пишут её вывод';
$string['predict_language'] = 'Предсказание вывода не подходит для вопросов SQL и HTML/CSS/JS.';
$string['predict_nooutput'] = 'Не удалось получить вывод из программы. Проверьте программу и вводы или напишите ожидаемые выводы сами.';
$string['predict_noprogram'] = 'Напишите программу в поле начального кода.';
$string['predict_output'] = 'Что выводит программа';
$string['predict_step'] = 'Запустите программу или пройдите её по шагам, чтобы увидеть, как получился вывод.';
$string['predict_summary'] = 'Правильных выводов: {$a->passed} из {$a->total}';
$string['predict_yours'] = 'Ваш вывод';
$string['prefix'] = 'Код до решения';
$string['prefix_help'] = 'Код, добавляемый перед программой ученика при запуске, например строки #include или начало класса. Ученики не видят его в редакторе.';
$string['privacy:metadata:history'] = 'То, как писался ответ (снимки кода со временем), хранится вместе с попыткой в движке вопросов, который экспортирует и удаляет его вместе с попыткой.';
$string['privacy:metadata:jobe'] = 'Ответы отправляются на сервер Jobe, указанный администратором, для выполнения на тестах вопроса. Сами ответы хранятся в системе вопросов Moodle.';
$string['privacy:metadata:jobe:code'] = 'Программа, написанная учеником';
$string['privacy:metadata:jobe:stdin'] = 'Входные данные теста';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Когда Python запускается в браузере во время попытки («Запустить» и «Шаг»), браузер ученика загружает Pyodide (интерпретатор Python) с адреса, заданного администратором, по умолчанию с CDN jsDelivr. Ответ и входные данные не отправляются.';
$string['privacy:metadata:pyodide:ipaddress'] = 'IP-адрес браузера ученика, как при любой загрузке';
$string['privacy:metadata:runner'] = 'Если администратор настроил CodeLab runner (собственный или размещённый), ответы отправляются туда для запуска на тестах вопроса (SQL всегда, остальные языки — когда runner выбран сервером запуска и проверки), а «Запустить» в попытке выполняет программу на нём во время ввода данных учеником. Runner хранит программу только во время выполнения. Сами ответы хранятся в системе вопросов Moodle.';
$string['privacy:metadata:runner:code'] = 'Программа, написанная учеником';
$string['privacy:metadata:runner:stdin'] = 'Входные данные теста или ввод ученика';
$string['privacy:metadata:runner:userid'] = 'Идентификатор ученика в подписанном токене для запуска в попытке, чтобы ограничивать число одновременно запускаемых программ';
$string['randomallok'] = 'Эталонное решение работало без ошибок на всех {$a} входах.';
$string['randomfailed'] = 'Эталонное решение упало на {$a} входах (выделены красным).';
$string['randomgeneratorfailed'] = 'Генератор упал: {$a}';
$string['randomnogenerator'] = 'Сначала напишите генератор входов на Python (расширенное поле выше).';
$string['rowsextra'] = 'Лишние строки ({$a})';
$string['rowsmissing'] = 'Недостающие строки ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Запустить тесты';
$string['sandboxfailed'] = 'Не удалось проверить программу на сервере (Jobe). Её оценит преподаватель.';
$string['savefailing'] = 'Сохранить, даже если решение не проходит тесты';
$string['showtests'] = 'Тесты в попытке';
$string['showtests_desc'] = 'Ученики могут запускать нескрытые тесты до отправки ответа';
$string['solution'] = 'Решение';
$string['solution_help'] = 'Программа преподавателя. Пустые ожидаемые выводы тестов заполняются путём её запуска при сохранении вопроса; ученики видят её как правильный ответ при просмотре результатов.';
$string['solutioncheck'] = 'Проверка решения';
$string['solutioncheck_help'] = 'При сохранении вопроса решение запускается на Jobe с входными данными каждого теста, у которого задан ожидаемый вывод, и вопрос сохраняется только при прохождении всех тестов. Отметьте этот флажок, чтобы сохранить в любом случае, например пока вы ещё составляете тесты. Если Jobe недоступен, вопрос сохраняется без проверки.';
$string['solutionfails'] = 'Решение не проходит этот тест. Его вывод: {$a}';
$string['solutionis'] = 'Решение:';
$string['solutionnocompile'] = 'Решение не компилируется: {$a}';
$string['suffix'] = 'Код после решения';
$string['suffix_help'] = 'Код, добавляемый после программы ученика при запуске, например функция main, вызывающая функцию ученика, или конец класса. Ученики не видят его в редакторе.';
$string['suggestadd'] = 'Добавить выбранные как тесты';
$string['suggestadded'] = 'Добавлено тестов: {$a} (скрытые, вес 1). Сохраните вопрос, чтобы оставить их.';
$string['suggestai'] = 'Предложить граничные случаи (ИИ)';
$string['suggestfailed'] = 'Не удалось спросить ИИ: {$a}';
$string['suggesting'] = 'Эталонное решение запускается на входах…';
$string['suggestinput'] = 'Вход';
$string['suggestnoai'] = 'ИИ сайта здесь недоступен.';
$string['suggestnone'] = 'ИИ не дал пригодных входов.';
$string['suggestnoroom'] = 'Недостаточно пустых тестов: добавьте ниже ещё {$a} и повторите.';
$string['suggestnosolution'] = 'Сначала напишите эталонное решение.';
$string['suggestoutput'] = 'Вывод эталонного решения';
$string['suggestpolicy'] = 'Примите политику ИИ сайта, чтобы его использовать.';
$string['suggestrandom'] = 'Проверить случайными входами';
$string['suggestrunfailed'] = 'Эталонное решение упало на этом входе:';
$string['template'] = 'Исходный код';
$string['template_help'] = 'Код, с которого ученики начинают работу в редакторе; может быть пустым. Чтобы ученики дополняли код, напишите целую программу и поставьте {{BLANK}} отдельной строкой там, где они должны писать; остальное для них заблокировано.';
$string['test'] = 'Тест';
$string['testarguments'] = 'Аргументы';
$string['testcalln'] = 'Тест {no}: вызов функции';
$string['testcalln_help'] = 'Функция из ответа, её аргументы и ожидаемый результат, записанные на языке вопроса. Из них составляется код теста с одной проверкой (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), который можно изменить. Эти три поля не сохраняются. В Java, C# (<code>AssertEq</code>…), JavaScript и TypeScript код теста может использовать <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> сравнивает массивы и объекты по значению.';
$string['testcode'] = 'Код теста';
$string['testcode_help'] = 'Код, выполняемый в этом тесте, например вызов функции, которую пишет ученик: <code>printf("%d\\n", sum(2, 3));</code> или <code>print(sum(2, 3))</code>. Может быть пустым.

* Если в коде после программы ученика есть маркер <code>{{TEST}}</code>, например внутри написанной вами функции main, код теста подставляется на его место.
* Иначе программа на C или C++ без main получает её автоматически: <code>int main(void) { код теста return 0; }</code>.
* В других языках код теста добавляется в конец программы.
* В JavaScript и TypeScript код теста, вызывающий <code>request(</code>, проверяет HTTP-сервер, запущенный программой, например <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (нужен CodeLab runner).

У теста также могут быть входные данные. Ученики видят код нескрытых тестов.';
$string['testcoden'] = 'Тест {no}: код теста';
$string['testexpected'] = 'Ожидаемый вывод';
$string['testfailed'] = 'Тест {$a}: не пройден';
$string['testfunction'] = 'Функция';
$string['testgot'] = 'Вывод';
$string['testhidden'] = 'Скрыт от учеников';
$string['testinputn'] = 'Тест {no}: ввод';
$string['testoutexpected'] = 'Ожидаемое содержимое выходного файла';
$string['testoutfile'] = 'Выходной файл';
$string['testoutfile_help'] = 'Имя файла, который программа должна записать, например <code>results.csv</code>. Тест пройден, когда и вывод, и содержимое файла соответствуют ожидаемым; они сравниваются одинаково. Оставьте содержимое пустым, чтобы взять его из решения. Нужен CodeLab runner.';
$string['testpartial'] = 'Тест {$a->number}: верно на {$a->percent}%';
$string['testpassed'] = 'Тест {$a}: пройден';
$string['testresult'] = 'Ожидаемый результат';
$string['tests'] = 'Тесты';
$string['tests_desc'] = 'Каждый тест передаёт программе входные данные и сравнивает её вывод с ожидаемым. Оставьте ожидаемый вывод пустым, чтобы получить его из решения. Без тестов ответы оценивает преподаватель.';
$string['testsetupn'] = 'Данные для этого теста (SQL)';
$string['testsetupn_help'] = 'SQL, который выполняется после скрытого кода перед ответом и перед самим ответом, например INSERT, UPDATE или DELETE с примерами строк. С разными данными в каждом тесте один и тот же запрос проверяется на нескольких наборах данных, поэтому ответ, который просто переписывает ожидаемые строки, не проходит. Отметьте SQL: сравнивать только вывод кода теста, когда ответ изменяет базу (INSERT, UPDATE, DELETE, CREATE TABLE): тогда код теста (например SELECT * FROM book ORDER BY id) показывает состояние базы, и сравнивается только его вывод.';
$string['testsof'] = 'Пройдено {$a->passed} из {$a->total} тестов';
$string['teststatecheck'] = 'SQL: сравнивать только вывод кода теста';
$string['teststdin'] = 'Ввод';
$string['testsummary'] = 'Пройдено тестов: {$a->passed} из {$a->total}';
$string['testtime'] = '{$a} с';
$string['testtimemem'] = '{$a->time} с, {$a->memory} МБ';
$string['testweight'] = 'Вес';
$string['timelimit'] = 'Лимит времени на тест (с)';
$string['timelimit_help'] = 'Время в секундах, которое может выполняться один тест: более долгий тест считается не пройденным как слишком медленный, даже если вывод верный. Если пусто — без ограничения. От 0.1 до 30. Время выполнения теста сообщает только CodeLab runner; на Jobe это поле не действует, и единственным ограничением остаётся лимит времени ЦП. Время измеряется на сервере и включает запуск среды языка (около 0.3 с для Java и C#), поэтому оставляйте запас сверх времени хорошего решения.';
$string['tolerance'] = 'Допуск';
$string['tolerance_help'] = 'Для сравнения чисел: наибольшая разность двух чисел, при которой они ещё считаются равными (абсолютная или относительная к большему числу). При 0.001 значение 3.1416 совпадает с 3.1414, а 1000.4 — с 1000.';
$string['tooslow'] = 'Слишком медленно: {$a->time} с, лимит — {$a->limit} с';
$string['webtests_desc'] = 'HTML/CSS/JS: ответ — это страница (index.html); файлы CSS и JS вопроса подключаются элементами link и script или добавляются в конец. Код каждого теста — утверждение JavaScript, выполняемое на странице в jsdom, например expect($(\'h1\').textContent).toBe(\'Привет\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Функции: $, $$, text, style, click, type, submit, wait, expect. В jsdom нет раскладки: размеры и положение проверить нельзя. Запуск показывает страницу.';

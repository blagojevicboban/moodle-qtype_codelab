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
 * Strings for component 'qtype_codelab', language 'uk'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Додати ще {no} тестів';
$string['aihints'] = 'Пояснення ШІ';
$string['aihints_help'] = 'Якщо адміністратор увімкнув пояснення помилок від ШІ в CodeLab для TinyMCE, учні бачать кнопку під повідомленням компілятора або помилкою програми, щоб попросити ШІ сайту пояснити її. ШІ має вказівку ніколи не писати готове виправлення. Без цієї опції кнопка в тесті ніколи не відображається.';
$string['aihints_label'] = 'Учні можуть просити ШІ пояснити повідомлення компілятора або помилку';
$string['answer'] = 'Програма';
$string['answerlabel'] = 'Ваша програма ({$a})';
$string['assist'] = 'Підказки під час введення';
$string['badargs'] = 'Не більше 16 аргументів, по одному в рядку, кожен до 256 символів; в SQL їх немає.';
$string['badlimit'] = 'Введіть ціле число від 1 до {$a} або залиште поле порожнім для значення за замовчуванням.';
$string['badregex'] = 'Це недійсний регулярний вираз.';
$string['badtimelimit'] = 'Введіть кількість секунд від 0.1 до 30 або залиште поле порожнім, щоб зняти обмеження.';
$string['badtolerance'] = 'Введіть число 0 або більше, наприклад 0.001.';
$string['blanks_changed'] = 'Задана частина програми не така, якою була.';
$string['blanks_instruction'] = 'Напишіть код у порожніх місцях. Решта програми задана, її не можна змінювати.';
$string['blanks_misplaced'] = 'Напишіть {{BLANK}} окремим рядком. Не можна використовувати разом із пошуком помилки.';
$string['blanks_solution'] = 'Розв\'язок має бути повним початковим кодом з іншими рядками лише на місцях {{BLANK}}.';
$string['blanks_unfilled'] = 'Напишіть код у кожному порожньому місці програми.';
$string['bugline'] = 'Рядок з помилкою';
$string['bugline_help'] = 'Номер рядка шаблону (програми з помилкою), у якому помилка, рахуючи від 1. Студенти вибирають цей рядок серед рядків шаблону.';
$string['bugsafe'] = 'Рядки, де немає помилки';
$string['bugsafe_help'] = 'Рядки шаблону, в яких точно немає помилки, наприклад 1-3, 7. Учні бачать їх заблокованими й не можуть змінювати, тож мають менше рядків для підозр; рядок із помилкою залишається вільним. Залиште порожнім, щоб нічого не блокувати.';
$string['bugsafebug'] = 'Рядок {$a} містить помилку: його не можна заблокувати.';
$string['bulkcheck'] = 'Перевірити розв\'язки CodeLab';
$string['bulkcheck_again'] = 'Перевірити знову';
$string['bulkcheck_bank'] = 'Банк запитань';
$string['bulkcheck_done'] = 'Перевірено запитань: {$a->total}. Проходять усі тести: {$a->ok}, потребують уваги: {$a->problems}.';
$string['bulkcheck_finished'] = 'Завершено.';
$string['bulkcheck_intro'] = 'Розв\'язок кожного з {$a} запитань CodeLab у банках запитань цього курсу по черзі запускається на сервері Jobe на тестах відповідного запитання. Запитання, розв\'язки яких не проходять тести, не компілюються або відсутні, показані першими. Результати раніше перевірених розв\'язків беруться з кешу.';
$string['bulkcheck_none'] = 'У банках запитань цього курсу немає запитань CodeLab.';
$string['bulkcheck_progress'] = 'Перевірка {$a->done} із {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Результат';
$string['bulkcheck_start'] = 'Почати перевірку';
$string['cachedef_orderchecks'] = 'Час останніх перевірок порядку та виводу, для обмеження на хвилину';
$string['cachedef_results'] = 'Результати тестування надісланих програм';
$string['check_compile'] = 'Не компілюється';
$string['check_failed'] = 'Пройдено {$a->passed} із {$a->total} тестів';
$string['check_jobe'] = 'Jobe не зміг виконати програму';
$string['check_nosolution'] = 'Немає розв\'язку';
$string['check_notests'] = 'Немає тестів (оцінює викладач)';
$string['check_ok'] = 'Проходить усі тести ({$a->total})';
$string['checker'] = 'Скрипт перевірки';
$string['checker_empty'] = 'Напишіть скрипт перевірки.';
$string['checker_error'] = 'Скрипт перевірки не працює: {$a}';
$string['checker_help'] = 'Функція <code>check(stdin, actual, expected)</code>, яка отримує вхідні дані тесту, вивід програми та очікуваний вивід. Вона повертає True або False, число від 0 до 1 (частина балів за тест) або число й повідомлення для студента. Скрипт виконується на сервері після програми студента, щонайбільше 5 секунд на всі тести разом. Студенти ніколи його не бачать, лише його повідомлення для тестів, які не приховані. Якщо скрипт не спрацював, відповідь оцінює викладач.';
$string['checker_language'] = 'Питання SQL і HTML не можуть використовувати скрипт перевірки.';
$string['checker_limit'] = 'Забагато перевірок виводу за хвилину. Трохи зачекайте та спробуйте знову.';
$string['checker_noresult'] = 'Скрипт завершився без результату.';
$string['checker_unavailable'] = 'Зараз не вдалося перевірити вивід. Спробуйте знову за мить; на вашу оцінку це не впливає.';
$string['checkerlang'] = 'Мова скрипта перевірки';
$string['checkfailed'] = 'Не вдалося перевірити програму на сервері (Jobe), тому цю спробу не зараховано. Натисніть «Перевірити» ще раз за хвилину.';
$string['checkorder'] = 'Перевірити порядок';
$string['classanalysis'] = 'Аналіз';
$string['classanswers'] = 'Відповіді';
$string['classempty'] = 'Відповідей ще немає.';
$string['classemptyoutput'] = '(немає виведення)';
$string['classexportcsv'] = 'Експорт у CSV';
$string['classgrades'] = 'Оцінки (відсотки)';
$string['classhidenames'] = 'Сховати імена';
$string['classmessages'] = 'Найчастіші повідомлення компілятора';
$string['classnotgraded'] = 'не оцінено';
$string['classother'] = '{$a} відповідей на інші версії запитання не включено до аналізу.';
$string['classpending'] = 'Ще {$a} відповідей перевіряються; аналіз оновиться за мить.';
$string['classshownames'] = 'Показати імена';
$string['classsimilar'] = 'Схожі роботи';
$string['classsimilarnote'] = 'Порівнюється локально за структурою коду (ігноруючи імена змінних, пробіли, коментарі та початковий код); перегляньте відповіді, перш ніж робити висновки.';
$string['classsimilarpart'] = 'Рядки {$a->a} першої та {$a->b} другої ({$a->percent} %)';
$string['classstudent'] = 'Учень {$a}';
$string['classsummary'] = 'Відповідей: {$a->answers} · не компілюються: {$a->compile} · помилка в тесті: {$a->runtime} · перевищено ліміт часу або пам\'яті: {$a->timelimit}';
$string['classtest'] = 'Тест {$a->n}: пройшли {$a->passed} із {$a->total}';
$string['classtesthidden'] = 'Тест {$a->n} (прихований): пройшли {$a->passed} із {$a->total}';
$string['classunchecked'] = '{$a} відповідей сервер не зміг перевірити.';
$string['classwork'] = 'Робота класу';
$string['classwrong'] = 'Найчастіші неправильні результати:';
$string['codeheader'] = 'Код';
$string['collapseall'] = 'Згорнути все';
$string['compare'] = 'Порівняння виведення';
$string['compare_help'] = 'Як виведення програми порівнюється з очікуваним виведенням кожного тесту.

* **Точно**: враховується кожен символ.
* **Пробіли в кінці не враховуються**: пробіли в кінці рядків і порожні рядки наприкінці ігноруються.
* **Рядки в довільному порядку**: як попередній варіант, але рядки можуть іти в будь-якому порядку — для SQL-запитів без ORDER BY.
* **Числа з похибкою**: виведення порівнюється слово за словом, а два числа вважаються рівними, якщо їхня різниця не перевищує похибку (абсолютну або відносну до більшого числа). Пробіли та переноси рядків між словами не враховуються.
* **Регулярний вираз**: очікуване виведення кожного тесту є регулярним виразом (PCRE), якому має відповідати все виведення, наприклад <code>Sum: [0-9]+</code>. Порожні очікувані виведення заповнюються з розв\'язку як шаблони, що відповідають лише цьому виведенню.
* **Скрипт перевірки**: ваш скрипт визначає, наскільки вивід правильний, для завдань із кількома правильними виводами та для частини балів.';
$string['comparison_checker'] = 'Скрипт перевірки';
$string['comparison_exact'] = 'Точно';
$string['comparison_numbers'] = 'Числа з похибкою';
$string['comparison_regex'] = 'Регулярний вираз';
$string['comparison_spaces'] = 'Пробіли в кінці не враховуються';
$string['comparison_unordered'] = 'Рядки в довільному порядку (рядки SQL)';
$string['compileerror'] = 'Програма не компілюється:';
$string['cputime'] = 'Ліміт часу процесора (секунди)';
$string['cputime_help'] = 'Максимальний час процесора на один запуск тесту під час оцінювання відповіді. Якщо порожньо — використовується налаштування плагіна редактора CodeLab (5 секунд, якщо не змінено). Не більше {$a} секунд (встановлено адміністратором). Кнопки «Запустити» та «Запустити тести» під час спроби використовують налаштування сайту.';
$string['distractors'] = 'Зайві рядки (дистрактори)';
$string['distractors_help'] = 'Рядки, які перемішуються з рядками розв\'язку, але не належать до нього, по одному на рядок (наприклад, неправильна умова або непотрібний рядок). Учні, які їх використають, не пройдуть тести.';
$string['expandall'] = 'Розгорнути все';
$string['failed'] = 'Не пройдено';
$string['findbug'] = 'Знайди помилку';
$string['findbug_help'] = 'Шаблон — це програма з однією помилкою, а розв’язок — правильна програма. Студенти вибирають рядок з помилкою та виправляють програму. Половина оцінки за правильний рядок, половина за виправлення, що проходить тести. Тести мають розрізняти ці дві програми.';
$string['findbug_instruction'] = 'У цій програмі одна помилка. Виберіть рядок з помилкою, потім виправте програму в редакторі нижче.';
$string['findbug_label'] = 'Студенти знаходять рядок з помилкою та виправляють його';
$string['findbug_legend'] = 'Рядок з помилкою';
$string['findbug_line'] = 'Рядок {$a}';
$string['findbug_lineright'] = 'Ви знайшли рядок з помилкою.';
$string['findbug_linewrong'] = 'Помилка в рядку {$a}.';
$string['findbug_noline'] = 'Виберіть рядок з помилкою.';
$string['findbugbadline'] = 'Введіть рядок шаблону від 1 до {$a}.';
$string['findbugbadlinesuggest'] = 'Введіть рядок з помилкою. Шаблон і розв’язок відрізняються в рядку: {$a}.';
$string['findbugnosolution'] = 'Запитання «Знайди помилку» потребує правильної програми як розв’язку.';
$string['findbugnotemplate'] = 'Запитання «Знайди помилку» потребує шаблону: програми з помилкою.';
$string['findbugnotests'] = 'Запитання «Знайди помилку» потребує принаймні одного тесту.';
$string['gaps'] = 'Пропуски для заповнення';
$string['gaps_help'] = 'Кількість виразів, прихованих як пропуски в рядках завдання Парсонса (0 — лише впорядкування). Учні заповнюють їх, розставляючи рядки у правильному порядку.';
$string['gaps_none'] = '0 (лише впорядкування)';
$string['generator'] = 'Генератор вхідних даних (Python)';
$string['generator_help'] = 'Кілька рядків Python, що друкують один випадковий вхід задачі. Перевірка випадковими входами запускає його 20 разів з іншим зерном, запускає еталонний розв\'язок на кожному вході й показує входи, на яких він падає. Генератор не зберігається.';
$string['hiddensummary'] = 'Пройдено прихованих тестів: {$a->passed} із {$a->total}';
$string['history'] = 'Історія написання';
$string['history_help'] = 'Поки студент відповідає, знімки коду зберігаються разом зі спробою: кожні 25 секунд при зміні, одразу після вставлення понад 50 символів за раз і при кожному Запуску й Перевірці. У перегляді викладачі, які бачать звіти тесту, отримують шкалу часу з позначеними великими вставками. Студентів про це попереджено.';
$string['history_label'] = 'Записувати, як пишеться відповідь (шкала часу в перегляді)';
$string['historychecks'] = 'Перевірки';
$string['historycode'] = 'Код у вибраному знімку';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Використано швидких виправлень';
$string['historyinsert'] = 'Вставлено за раз символів: {$a}';
$string['historyminutes'] = 'Хвилин від першого до останнього знімка';
$string['historynotice'] = 'Те, як ви пишете цю відповідь (знімки коду), зберігається разом зі спробою для викладача.';
$string['historypasted'] = 'Частка відповіді, вставлена за раз';
$string['historypastes'] = 'Великі вставки';
$string['historypos'] = 'Знімок {$a->number} з {$a->total}, через {$a->time} після першого';
$string['historyruns'] = 'Запуски';
$string['historysetting'] = 'Історія написання';
$string['historysetting_desc'] = 'Записувати, як пишуться відповіді в питаннях з увімкненою опцією. Вимкнено: на цьому сайті нічого не записується.';
$string['historyslider'] = 'Знімок';
$string['historytitle'] = 'Як писалася відповідь (знімків: {$a})';
$string['historywarning'] = 'Понад половину цієї відповіді вставлено за раз.';
$string['httpneedsrunner'] = 'Тест HTTP-сервера (request) можливий, лише коли програми цієї мови оцінюються на CodeLab runner.';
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
$string['lang_web'] = 'HTML / CSS / JS (твердження)';
$string['language'] = 'Мова програмування';
$string['lockframe'] = 'Показувати код до і після';
$string['lockframe_help'] = 'Вимкнено (за замовчуванням): код до і після відповіді прихований і додається під час запуску програми. Увімкнено: студенти бачать його як заблоковані рядки навколо місця, де вони пишуть. Вони можуть його читати, але не змінювати, а як відповідь зберігаються лише їхні власні рядки. Не для SQL, задач «Завдання Парсонса», «Знайди помилку» і запитань з файлами.';
$string['lockframe_label'] = 'Студенти бачать код до і після, заблокованим';
$string['lockframe_locked'] = 'Ця частина програми заблокована.';
$string['maxcputime'] = 'Максимальний час процесора для запитання';
$string['maxcputime_desc'] = 'Запитання не можуть запитувати в Jobe більше процесорного часу на один запуск, ніж зазначено (у секундах).';
$string['maxmemory'] = 'Максимальна пам\'ять для запитання';
$string['maxmemory_desc'] = 'Запитання не можуть запитувати в Jobe більше пам\'яті на один запуск, ніж зазначено (у МБ).';
$string['memorylimit'] = 'Ліміт пам\'яті (МБ)';
$string['memorylimit_help'] = 'Максимальний обсяг пам\'яті для одного запуску тесту під час оцінювання відповіді. Якщо порожньо — значення за замовчуванням сервера Jobe. Не більше {$a} МБ (встановлено адміністратором). Мова, яка потребує більше пам\'яті для запуску (JavaScript потребує 1000 МБ), отримує потрібний обсяг. На CodeLab runner це обмеження не застосовується до Java, C# і JavaScript: там вони завжди отримують купу 256 МБ.';
$string['noanswer'] = 'Спочатку напишіть програму.';
$string['noassist'] = 'Вимкнути автодоповнення та підказки (для контрольних)';
$string['noexpected'] = 'Укажіть очікуване виведення або додайте розв\'язок, щоб обчислити його автоматично.';
$string['nopaste'] = 'Вставлення';
$string['nopaste_help'] = 'Учні не можуть вставляти або перетягувати текст у редактор, тому мусять набрати програму. Набір тексту, скасування та переміщення рядків у редакторі працюють. Це стримує від копіювання з інших сторінок під час тесту, але не є гарантією: учень, який вимкне скрипти в браузері, усе одно може вставити текст, тому поєднуйте це зі звітом про схожість в аналізі класу.';
$string['nopaste_label'] = 'Заборонити вставлення й перетягування тексту в редактор';
$string['nopastenotice'] = 'Вставлення вимкнено для цього запитання. Наберіть програму.';
$string['notes_line'] = 'Рядок';
$string['notes_remove'] = 'Видалити';
$string['notes_save'] = 'Зберегти нотатку';
$string['notes_text'] = 'Нотатка (порожня видаляє її)';
$string['notes_title'] = 'Нотатки вчителя під рядками відповіді';
$string['noteslimit'] = 'У цій відповіді забагато нотаток.';
$string['ordercheck'] = 'Перевірка порядку';
$string['ordercheck_help'] = 'Учні можуть натиснути «Перевірити порядок», щоб дізнатися, скільки рядків стоять на своїх місцях, але не які саме. Рядок вважається на своєму місці, якщо він входить до найдовшої спільної підпослідовності рядків учня та розв\'язку (у Python — також із правильним відступом); пробіли не враховуються, а зайві рядки ніколи не вважаються правильними. Із частковою оцінкою: відповідь, що не пройшла тести, отримує до половини балів за правильно розміщені рядки. Повну оцінку все одно визначають тести.';
$string['ordercheck_off'] = 'Ні';
$string['ordercheck_on'] = 'Так';
$string['ordercheck_partial'] = 'Так, із частковою оцінкою за порядок';
$string['ordercheckfailed'] = 'Не вдалося перевірити порядок.';
$string['orderchecklimit'] = 'Забагато перевірок порядку за хвилину. Зачекайте трохи й повторіть спробу.';
$string['orderresult'] = 'Рядків на своєму місці: {$a->placed} із {$a->total}';
$string['outfilemissing'] = 'Програма не записала файл {$a}.';
$string['outfilename'] = 'Файл {$a}';
$string['outfileneedsrunner'] = 'Вихідний файл можна перевірити лише тоді, коли програми цієї мови оцінюються на CodeLab runner (не для SQL і HTML).';
$string['params'] = 'Параметри';
$string['params_badline'] = 'Рядок {$a} неправильний. Приклади: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Залиште очікуваний вивід порожнім, щоб він обчислювався для кожного варіанта.';
$string['params_count'] = 'Кількість варіантів';
$string['params_help'] = 'Кожен учень отримує інші значення. Пишіть по одному параметру в рядку та вставте {{k}} у текст питання, код і тести. Діапазон, список значень або значення, що йдуть разом: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Очікуваний вивід залиште порожнім: розв\'язок обчислить його для кожного варіанта.';
$string['params_newvalues'] = 'Нові значення';
$string['params_nooutput'] = 'очікуваний вивід не вдалося обчислити, тому питання не збережено. {$a}';
$string['params_regrade'] = 'Нова версія питання не має варіанта зі значеннями цієї спроби.';
$string['params_toomany'] = 'Варіантів: {$a->variants}, тестів: {$a->tests}, усього запусків розв\'язку: {$a->runs}, дозволено: {$a->max}. Виберіть менше варіантів або тестів.';
$string['params_undeclared'] = 'Ці позначки не є параметрами й залишаються як є:';
$string['params_unused'] = 'Не використовується в питанні: {$a}';
$string['params_variant'] = 'Варіант {$a->number} ({$a->values})';
$string['parsons'] = 'Завдання Парсонса';
$string['parsons_help'] = 'Учні не пишуть програму з нуля: вони отримують перемішані рядки розв\'язку разом із зайвими рядками та мають скласти їх у правильному порядку (у Python також із правильними відступами). Складена програма оцінюється тестами як зазвичай.';
$string['parsons_label'] = 'Відповідь складанням рядків розв\'язку в правильному порядку';
$string['parsonsadd'] = 'Додати до програми: {$a}';
$string['parsonsanswer'] = 'Ваша програма';
$string['parsonsdown'] = 'Перемістити вниз';
$string['parsonsgap'] = 'Пропуск у рядку {$a}';
$string['parsonshint'] = 'Перетягніть рядки до вашої програми в правильному порядку або натисніть на рядок, щоб додати його в кінець. Деякі рядки можуть бути зайвими.';
$string['parsonsindent'] = 'Збільшити відступ';
$string['parsonsnosolution'] = 'Для завдання Парсонса потрібен розв\'язок: саме його рядки учні розставляють у правильному порядку.';
$string['parsonsoutdent'] = 'Зменшити відступ';
$string['parsonspool'] = 'Рядки';
$string['parsonsprogram'] = 'Програма, складена з ваших рядків (її використовують «Запустити», «Крок» і тести):';
$string['parsonsremove'] = 'Повернути до рядків';
$string['parsonsup'] = 'Перемістити вгору';
$string['partial'] = 'Частково правильно: {$a}%';
$string['passed'] = 'Пройдено';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Учень пише програму в редакторі коду. За наявності тестів програма запускається на сервері Jobe з вхідними даними кожного тесту й оцінюється за часткою тестів із правильним виведенням. Без тестів роботу оцінює викладач.';
$string['pluginnameadding'] = 'Додавання запитання CodeLab';
$string['pluginnameediting'] = 'Редагування запитання CodeLab';
$string['pluginnamesummary'] = 'Учень пише програму на C, C++, Python, Java або C#.';
$string['predict'] = 'Передбачте виведення';
$string['predict_empty'] = 'Напишіть виведення для кожного введення.';
$string['predict_help'] = 'Початковий код — це програма. Учні читають її й пишуть, що вона виводить для введення кожного тесту; запустити її до завершення не можна. Кожен тест враховується за своєю вагою, показуються всі тести, зокрема приховані. Залиште очікувані виведення порожніми, щоб узяти їх із програми. Під час перегляду, де показано правильну відповідь, учні можуть запустити програму й пройти її крок за кроком.';
$string['predict_instruction'] = 'Прочитайте програму й напишіть, що вона виводить.';
$string['predict_label'] = 'Учні читають програму й пишуть її виведення';
$string['predict_language'] = 'Передбачення виведення не для питань SQL і HTML/CSS/JS.';
$string['predict_nooutput'] = 'Не вдалося отримати виведення з програми. Перевірте програму та введення або напишіть очікувані виведення самі.';
$string['predict_noprogram'] = 'Напишіть програму в полі початкового коду.';
$string['predict_output'] = 'Що виводить програма';
$string['predict_step'] = 'Запустіть програму або пройдіть її крок за кроком, щоб побачити, як вона дійшла до виведення.';
$string['predict_summary'] = 'Правильних виведень: {$a->passed} із {$a->total}';
$string['predict_yours'] = 'Ваше виведення';
$string['prefix'] = 'Код перед програмою';
$string['prefix_help'] = 'Код, який додається перед програмою учня під час запуску, наприклад рядки #include або початок класу. Учні не бачать його в редакторі.';
$string['privacy:metadata:history'] = 'Те, як писалася відповідь (знімки коду з часом), зберігається разом зі спробою в рушії питань, який експортує та видаляє його разом зі спробою.';
$string['privacy:metadata:jobe'] = 'Відповіді надсилаються на сервер Jobe, налаштований адміністратором, для перевірки на тестах запитання. Самі відповіді зберігаються підсистемою запитань Moodle.';
$string['privacy:metadata:jobe:code'] = 'Програма, написана учнем';
$string['privacy:metadata:jobe:stdin'] = 'Вхідні дані тесту';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Коли Python виконується в браузері під час спроби («Запустити» і «Крок»), браузер учня завантажує Pyodide (інтерпретатор Python) з адреси, налаштованої адміністратором, за замовчуванням із CDN jsDelivr. Жодні відповіді чи вхідні дані не надсилаються.';
$string['privacy:metadata:pyodide:ipaddress'] = 'IP-адреса браузера учня, як при будь-якому завантаженні';
$string['privacy:metadata:runner'] = 'Коли адміністратор налаштовує CodeLab runner (власний або хмарний), відповіді надсилаються туди для перевірки на тестах запитання (для SQL завжди, для інших мов — коли runner є сервером для запуску та оцінювання), а кнопка «Запустити» під час спроби виконує програму там, поки учень вводить дані. Виконавець зберігає програму лише під час її роботи. Самі відповіді зберігаються підсистемою запитань.';
$string['privacy:metadata:runner:code'] = 'Програма, написана учнем';
$string['privacy:metadata:runner:stdin'] = 'Вхідні дані тесту або дані, які вводить учень';
$string['privacy:metadata:runner:userid'] = 'Ідентифікатор учня в підписаному токені для запуску під час спроби, щоб обмежити кількість одночасних запусків програм кожним користувачем';
$string['randomallok'] = 'Еталонний розв\'язок працював без помилок на всіх {$a} входах.';
$string['randomfailed'] = 'Еталонний розв\'язок упав на {$a} входах (позначено червоним).';
$string['randomgeneratorfailed'] = 'Генератор упав: {$a}';
$string['randomnogenerator'] = 'Спочатку напишіть генератор входів на Python (розширене поле вище).';
$string['rowsextra'] = 'Зайві рядки ({$a})';
$string['rowsmissing'] = 'Відсутні рядки ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Запустити тести';
$string['sandboxfailed'] = 'Не вдалося перевірити програму на сервері (Jobe). Її оцінить ваш викладач.';
$string['savefailing'] = 'Зберегти, навіть якщо розв\'язок не проходить тести';
$string['showtests'] = 'Тести під час спроби';
$string['showtests_desc'] = 'Учні можуть запускати неприховані тести перед надсиланням відповіді';
$string['solution'] = 'Розв\'язок';
$string['solution_help'] = 'Програма викладача. Порожні очікувані виведення тестів автоматично заповнюються її запуском під час збереження запитання; учні бачать її як правильну відповідь під час перегляду результатів.';
$string['solutioncheck'] = 'Перевірка розв\'язку';
$string['solutioncheck_help'] = 'Під час збереження запитання розв\'язок запускається на Jobe з вхідними даними кожного тесту, що має очікуване виведення, і запитання зберігається лише якщо він проходить усі тести. Позначте цей прапорець, щоб зберегти попри помилку, наприклад поки ви ще пишете тести. Якщо Jobe недоступний, запитання зберігається без перевірки.';
$string['solutionfails'] = 'Розв\'язок не проходить цей тест. Його виведення: {$a}';
$string['solutionis'] = 'Розв\'язок:';
$string['solutionnocompile'] = 'Розв\'язок не компілюється: {$a}';
$string['suffix'] = 'Код після програми';
$string['suffix_help'] = 'Код, який додається після програми учня під час запуску, наприклад функція main, що викликає функцію учня, або кінець класу. Учні не бачать його в редакторі.';
$string['suggestadd'] = 'Додати вибрані як тести';
$string['suggestadded'] = 'Додано тестів: {$a} (приховані, вага 1). Збережіть питання, щоб залишити їх.';
$string['suggestai'] = 'Запропонувати граничні випадки (ШІ)';
$string['suggestfailed'] = 'Не вдалося запитати ШІ: {$a}';
$string['suggesting'] = 'Еталонний розв\'язок запускається на входах…';
$string['suggestinput'] = 'Вхід';
$string['suggestnoai'] = 'ШІ сайту тут недоступний.';
$string['suggestnone'] = 'ШІ не дав придатних входів.';
$string['suggestnoroom'] = 'Недостатньо порожніх тестів: додайте нижче ще {$a} і повторіть.';
$string['suggestnosolution'] = 'Спочатку напишіть еталонний розв\'язок.';
$string['suggestoutput'] = 'Вивід еталонного розв\'язку';
$string['suggestpolicy'] = 'Прийміть політику ШІ сайту, щоб ним користуватися.';
$string['suggestrandom'] = 'Перевірити випадковими входами';
$string['suggestrunfailed'] = 'Еталонний розв\'язок упав на цьому вході:';
$string['template'] = 'Початковий код';
$string['template_help'] = 'Код, із якого учні починають у редакторі; може бути порожнім. Щоб учні доповнювали код, напишіть цілу програму й поставте {{BLANK}} окремим рядком там, де вони мають писати; решта для них заблокована.';
$string['test'] = 'Тест';
$string['testarguments'] = 'Аргументи';
$string['testcalln'] = 'Тест {no}: виклик функції';
$string['testcalln_help'] = 'Функція з відповіді, її аргументи та очікуваний результат, записані мовою запитання. З них складається код тесту з однією перевіркою (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), який можна змінити. Ці три поля не зберігаються. У Java, C# (<code>AssertEq</code>…), JavaScript і TypeScript код тесту може використовувати <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> порівнює масиви та об\'єкти за значенням.';
$string['testcode'] = 'Код тесту';
$string['testcode_help'] = 'Код, що виконується в цьому тесті, наприклад виклик функції, яку пише учень: <code>printf("%d\\n", sum(2, 3));</code> або <code>print(sum(2, 3))</code>. Може бути порожнім.

* Якщо код після програми учня містить маркер <code>{{TEST}}</code>, наприклад усередині вашої функції main, код тесту підставляється на його місце.
* Інакше до програми на C або C++ без main додається: <code>int main(void) { код тесту return 0; }</code>.
* В інших мовах код тесту додається в кінець програми.
* У JavaScript і TypeScript код тесту, що викликає <code>request(</code>, перевіряє HTTP-сервер, запущений програмою, наприклад <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (потрібен CodeLab runner).

Тест також може мати вхідні дані. Учні бачать код неприхованих тестів.';
$string['testcoden'] = 'Тест {no}: код тесту';
$string['testexpected'] = 'Очікуване виведення';
$string['testfailed'] = 'Тест {$a}: не пройдено';
$string['testfunction'] = 'Функція';
$string['testgot'] = 'Виведення';
$string['testhidden'] = 'Прихований від учнів';
$string['testinputn'] = 'Тест {no}: вхідні дані';
$string['testoutexpected'] = 'Очікуваний вміст вихідного файлу';
$string['testoutfile'] = 'Вихідний файл';
$string['testoutfile_help'] = 'Назва файлу, який програма має записати, наприклад <code>results.csv</code>. Тест пройдено, коли і вивід, і вміст файлу відповідають очікуваним; вони порівнюються однаково. Залиште вміст порожнім, щоб узяти його з розвʼязку. Потрібен CodeLab runner.';
$string['testpartial'] = 'Тест {$a->number}: правильно на {$a->percent}%';
$string['testpassed'] = 'Тест {$a}: пройдено';
$string['testresult'] = 'Очікуваний результат';
$string['tests'] = 'Тести';
$string['tests_desc'] = 'Кожен тест передає програмі вхідні дані та порівнює її виведення з очікуваним. Залиште очікуване виведення порожнім, щоб отримати його з розв\'язку. Без тестів відповіді оцінює викладач.';
$string['testsetupn'] = 'Дані для цього тесту (SQL)';
$string['testsetupn_help'] = 'SQL, що виконується після прихованого коду перед відповіддю і перед самою відповіддю, наприклад INSERT, UPDATE або DELETE з прикладами рядків. З різними даними в кожному тесті той самий запит перевіряється на кількох наборах даних, тож відповідь, яка лише переписує очікувані рядки, не проходить. Позначте SQL: порівнювати лише вивід коду тесту, коли відповідь змінює базу (INSERT, UPDATE, DELETE, CREATE TABLE): тоді код тесту (наприклад SELECT * FROM book ORDER BY id) показує стан бази, і порівнюється лише його вивід.';
$string['testsof'] = 'Пройдено {$a->passed} із {$a->total} тестів';
$string['teststatecheck'] = 'SQL: порівнювати лише вивід коду тесту';
$string['teststdin'] = 'Вхідні дані';
$string['testsummary'] = 'Пройдено тестів: {$a->passed} із {$a->total}';
$string['testtime'] = '{$a} с';
$string['testtimemem'] = '{$a->time} с, {$a->memory} МБ';
$string['testweight'] = 'Вага';
$string['timelimit'] = 'Ліміт часу на тест (с)';
$string['timelimit_help'] = 'Кількість секунд на один тест: тест, що виконується довше, не зараховується через перевищення часу, навіть якщо виведення правильне. Якщо порожньо — без обмежень. Від 0.1 до 30. Лише CodeLab runner повідомляє тривалість виконання тесту; на Jobe це поле не діє, там єдиним обмеженням є ліміт часу процесора. Час вимірюється на сервері й включає запуск середовища мови (близько 0,3 с для Java та C#), тому залишайте запас понад час хорошого розв\'язку.';
$string['tolerance'] = 'Похибка';
$string['tolerance_help'] = 'Для порівняння чисел: найбільша різниця між двома числами, за якої вони ще вважаються рівними (абсолютна або відносна до більшого числа). При 0.001 число 3.1416 збігається з 3.1414, а 1000.4 — із 1000.';
$string['tooslow'] = 'Надто повільно: {$a->time} с, ліміт — {$a->limit} с';
$string['webtests_desc'] = 'HTML/CSS/JS: відповідь — це сторінка (index.html); файли CSS і JS питання підключаються елементами link і script або додаються в кінець. Код кожного тесту — твердження JavaScript, що виконується на сторінці в jsdom, наприклад expect($(\'h1\').textContent).toBe(\'Привіт\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Функції: $, $$, text, style, click, type, submit, wait, expect. У jsdom немає розкладки: розміри й положення перевірити не можна. Запуск показує сторінку.';

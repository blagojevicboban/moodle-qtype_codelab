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
 * Strings for component 'qtype_codelab', language 'ar'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'إضافة {no} اختبارات أخرى';
$string['aihints'] = 'تفسيرات الذكاء الاصطناعي';
$string['aihints_help'] = 'عندما يفعّل المدير ميزة تفسيرات الذكاء الاصطناعي للأخطاء في إضافة CodeLab لمحرّر TinyMCE، يظهر للطلاب زر أسفل رسالة المصرّف أو خطأ برنامجهم لطلب تفسير من الذكاء الاصطناعي في الموقع. يُوجَّه الذكاء الاصطناعي لعدم كتابة الحل أبداً. ومن دون تفعيل هذا الخيار لا يظهر الزر في الاختبار أبداً.';
$string['aihints_label'] = 'يُسمح للطلاب بسؤال الذكاء الاصطناعي لتفسير رسالة المصرّف أو الخطأ';
$string['answer'] = 'البرنامج';
$string['answerlabel'] = 'برنامجك ({$a})';
$string['assist'] = 'مساعدة الكتابة';
$string['badargs'] = 'ما يصل إلى 16 وسيطًا، وسيط واحد في كل سطر، وكل منها حتى 256 حرفًا؛ لغة SQL لا تدعمها.';
$string['badlimit'] = 'أدخل عدداً صحيحاً من 1 إلى {$a}، أو اتركه فارغاً لاستخدام القيمة الافتراضية.';
$string['badregex'] = 'هذا ليس تعبيراً نمطياً صالحاً.';
$string['badtimelimit'] = 'أدخل عدداً من الثواني من 0.1 إلى 30، أو اتركه فارغاً من دون حد.';
$string['badtolerance'] = 'أدخل عدداً يساوي 0 أو أكبر، مثل 0.001.';
$string['blanks_changed'] = 'الجزء المعطى من البرنامج لم يعد كما كان.';
$string['blanks_instruction'] = 'اكتب شفرتك في الأماكن الفارغة. بقية البرنامج معطاة ولا يمكن تغييرها.';
$string['blanks_misplaced'] = 'اكتب {{BLANK}} وحدها في سطرها. لا يمكن استخدامها مع البحث عن الخطأ.';
$string['blanks_solution'] = 'يجب أن يكون الحل هو شفرة البداية كاملة، مع أسطر مختلفة في أماكن {{BLANK}} فقط.';
$string['blanks_unfilled'] = 'اكتب شفرة في كل مكان فارغ من البرنامج.';
$string['bugline'] = 'السطر الذي فيه الخطأ';
$string['bugline_help'] = 'رقم سطر القالب (البرنامج الذي فيه خطأ) الذي يوجد فيه الخطأ، بدءًا من 1. يختار الطلاب هذا السطر من بين أسطر القالب.';
$string['bugsafe'] = 'الأسطر التي ليست الخطأ';
$string['bugsafe_help'] = 'أسطر القالب التي ليست الخطأ بالتأكيد، مثل 1-3، 7. يراها الطلاب مقفلة ولا يستطيعون تغييرها، فيقل عدد الأسطر التي يشتبهون بها؛ ويبقى السطر الذي فيه الخطأ حراً. اتركه فارغاً كي لا يُقفل شيء.';
$string['bugsafebug'] = 'السطر {$a} هو السطر الذي فيه الخطأ: لا يمكن قفله.';
$string['bulkcheck'] = 'فحص حلول CodeLab';
$string['bulkcheck_again'] = 'إعادة الفحص';
$string['bulkcheck_bank'] = 'بنك الأسئلة';
$string['bulkcheck_done'] = 'تم فحص {$a->total} سؤالاً: {$a->ok} اجتازت جميع اختباراتها، و{$a->problems} تحتاج إلى مراجعة.';
$string['bulkcheck_finished'] = 'اكتمل الفحص.';
$string['bulkcheck_intro'] = 'يُشغَّل حلّ كل سؤال من أسئلة CodeLab البالغ عددها {$a} في بنوك أسئلة هذا المقرر على خادم Jobe مقابل اختبارات السؤال، واحداً تلو الآخر. تُعرض الأسئلة التي يفشل حلّها أو لا يُصرَّف أو يفتقد الحل أولاً. وتُؤخذ نتائج الحلول التي فُحصت سابقاً من الذاكرة المؤقتة.';
$string['bulkcheck_none'] = 'لا توجد أسئلة CodeLab في بنوك أسئلة هذا المقرر.';
$string['bulkcheck_progress'] = 'جارٍ الفحص {$a->done} من {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'النتيجة';
$string['bulkcheck_start'] = 'بدء الفحص';
$string['cachedef_orderchecks'] = 'أوقات آخر عمليات التحقق من الترتيب والمخرجات، للحد في الدقيقة';
$string['cachedef_results'] = 'نتائج اختبارات البرامج المُرسَلة';
$string['check_compile'] = 'لا يُصرَّف';
$string['check_failed'] = 'يجتاز {$a->passed} من {$a->total} اختبارات';
$string['check_jobe'] = 'تعذّر على Jobe تشغيله';
$string['check_nosolution'] = 'لا يوجد حل';
$string['check_notests'] = 'لا توجد اختبارات (يُقيّمه المعلم)';
$string['check_ok'] = 'يجتاز جميع الاختبارات ({$a->total})';
$string['checker'] = 'برنامج التحقق';
$string['checker_empty'] = 'اكتب برنامج التحقق.';
$string['checker_error'] = 'برنامج التحقق لا يعمل: {$a}';
$string['checker_help'] = 'دالة <code>check(stdin, actual, expected)</code> تتلقى مدخلات الاختبار ومخرجات البرنامج والمخرجات المتوقعة. تعيد True أو False، أو عددًا من 0 إلى 1 (جزء درجة الاختبار)، أو عددًا ورسالة للطالب. يعمل البرنامج على الخادم بعد برنامج الطالب، لمدة 5 ثوانٍ على الأكثر لجميع الاختبارات معًا. لا يراه الطلاب أبدًا، بل يرون رسائله فقط للاختبارات غير المخفية. وعندما يفشل، يصحح المعلم الإجابة.';
$string['checker_language'] = 'لا يمكن لأسئلة SQL وHTML استخدام برنامج تحقق.';
$string['checker_limit'] = 'عمليات تحقق كثيرة من المخرجات في دقيقة واحدة. انتظر قليلًا ثم حاول مرة أخرى.';
$string['checker_noresult'] = 'انتهى البرنامج دون نتيجة.';
$string['checker_unavailable'] = 'تعذر التحقق من المخرجات الآن. حاول مرة أخرى بعد لحظات؛ هذا لا يغير درجتك.';
$string['checkerlang'] = 'لغة برنامج التحقق';
$string['checkfailed'] = 'تعذّر فحص البرنامج على الخادم (Jobe)، لذا لا تُحتسب هذه المحاولة. اضغط على «تحقق» مرة أخرى بعد لحظة.';
$string['checkorder'] = 'التحقق من الترتيب';
$string['classanalysis'] = 'التحليل';
$string['classanswers'] = 'الإجابات';
$string['classempty'] = 'لا توجد إجابات بعد.';
$string['classemptyoutput'] = '(لا يوجد إخراج)';
$string['classexportcsv'] = 'تصدير CSV';
$string['classgrades'] = 'الدرجات (نسبة مئوية)';
$string['classhidenames'] = 'إخفاء الأسماء';
$string['classmessages'] = 'أكثر رسائل المصرّف تكراراً';
$string['classnotgraded'] = 'غير مُقيَّم';
$string['classother'] = 'لم تُحلَّل {$a} إجابات لإصدارات أخرى من السؤال.';
$string['classpending'] = 'يجري فحص {$a} إجابات أخرى؛ سيكتمل التحليل بعد لحظة.';
$string['classshownames'] = 'إظهار الأسماء';
$string['classsimilar'] = 'تسليمات متشابهة';
$string['classsimilarnote'] = 'تُقارن محلياً حسب بنية الشيفرة (مع تجاهل أسماء المتغيرات والمسافات والتعليقات والشيفرة الابتدائية)؛ راجع الإجابات قبل اتخاذ القرار.';
$string['classsimilarpart'] = 'الأسطر {$a->a} من الأولى و{$a->b} من الثانية ({$a->percent} %)';
$string['classstudent'] = 'الطالب {$a}';
$string['classsummary'] = 'الإجابات: {$a->answers} · لا تُصرَّف: {$a->compile} · خطأ في اختبار: {$a->runtime} · تجاوز حدّ الوقت أو الذاكرة: {$a->timelimit}';
$string['classtest'] = 'الاختبار {$a->n}: نجح {$a->passed} من {$a->total}';
$string['classtesthidden'] = 'الاختبار {$a->n} (مخفي): نجح {$a->passed} من {$a->total}';
$string['classunchecked'] = 'تعذّر على الخادم فحص {$a} إجابات.';
$string['classwork'] = 'عمل الصف';
$string['classwrong'] = 'المخرجات الخاطئة المتكررة:';
$string['codeheader'] = 'الشيفرة';
$string['collapseall'] = 'طي الكل';
$string['compare'] = 'مقارنة الإخراج';
$string['compare_help'] = 'كيفية مقارنة إخراج البرنامج بالإخراج المتوقع لكل اختبار.

* **مطابقة تامة**: يُحتسب كل حرف.
* **تجاهل المسافات في النهاية**: تُهمَل المسافات في نهاية الأسطر والأسطر الفارغة في النهاية.
* **الأسطر بأي ترتيب**: مثل الخيار السابق، لكن يمكن أن تظهر الأسطر بأي ترتيب، وهو مناسب لاستعلامات SQL من دون ORDER BY.
* **الأرقام مع هامش تفاوت**: تُقارن المخرجات كلمة بكلمة، ويُعدّ الرقمان متساويين إذا لم يتجاوز الفرق بينهما هامش التفاوت (مطلقاً، أو نسبياً إلى الرقم الأكبر). لا تُحتسب المسافات وفواصل الأسطر بين الكلمات.
* **تعبير نمطي**: يكون الإخراج المتوقع لكل اختبار تعبيراً نمطياً (PCRE) يجب أن يطابق الإخراج كاملاً، مثل <code>Sum: [0-9]+</code>. تُملأ المخرجات المتوقعة الفارغة من الحل كأنماط لا تطابق سوى ذلك الإخراج.
* **برنامج التحقق**: يحدد برنامج تكتبه أنت مدى صحة المخرجات، للمهام التي لها أكثر من مخرجات صحيحة ولجزء من الدرجة.';
$string['comparison_checker'] = 'برنامج التحقق';
$string['comparison_exact'] = 'مطابقة تامة';
$string['comparison_numbers'] = 'الأرقام مع هامش تفاوت';
$string['comparison_regex'] = 'تعبير نمطي';
$string['comparison_spaces'] = 'تجاهل المسافات في النهاية';
$string['comparison_unordered'] = 'الأسطر بأي ترتيب (صفوف SQL)';
$string['compileerror'] = 'البرنامج لا يُصرَّف:';
$string['cputime'] = 'حدّ وقت المعالج (بالثواني)';
$string['cputime_help'] = 'أقصى وقت للمعالج لتشغيل اختبار واحد عند تقييم الإجابة. إذا تُرك فارغاً: يُستخدم إعداد إضافة محرّر CodeLab (5 ثوانٍ ما لم يُغيَّر). الحد الأقصى هو {$a} ثانية (يحدّده المدير). يحتفظ زرا «تشغيل» و«تشغيل الاختبارات» أثناء المحاولة بإعداد الموقع.';
$string['distractors'] = 'الأسطر المشتِّتة';
$string['distractors_help'] = 'أسطر تُخلط مع أسطر الحل ولكنها لا تنتمي إليه، سطر واحد في كل سطر (مثل شرط خاطئ أو سطر غير مطلوب). الطلاب الذين يستخدمونها لا يجتازون الاختبارات.';
$string['expandall'] = 'توسيع الكل';
$string['failed'] = 'فشل';
$string['findbug'] = 'ابحث عن الخطأ';
$string['findbug_help'] = 'القالب هو البرنامج الذي فيه خطأ واحد والحل هو البرنامج الصحيح. يختار الطلاب السطر الذي فيه الخطأ ويصححون البرنامج. نصف الدرجة للسطر الصحيح ونصفها لتصحيح يجتاز الاختبارات. يجب أن تميّز الاختبارات بين البرنامجين.';
$string['findbug_instruction'] = 'في هذا البرنامج خطأ واحد. اختر السطر الذي فيه الخطأ ثم صحّح البرنامج في المحرر أدناه.';
$string['findbug_label'] = 'يجد الطلاب السطر الذي فيه الخطأ ويصححونه';
$string['findbug_legend'] = 'السطر الذي فيه الخطأ';
$string['findbug_line'] = 'السطر {$a}';
$string['findbug_lineright'] = 'لقد وجدت السطر الذي فيه الخطأ.';
$string['findbug_linewrong'] = 'الخطأ في السطر {$a}.';
$string['findbug_noline'] = 'اختر السطر الذي فيه الخطأ.';
$string['findbugbadline'] = 'أدخل سطرًا من القالب، من 1 إلى {$a}.';
$string['findbugbadlinesuggest'] = 'أدخل السطر الذي فيه الخطأ. يختلف القالب والحل في السطر: {$a}.';
$string['findbugnosolution'] = 'يحتاج سؤال «ابحث عن الخطأ» إلى البرنامج الصحيح كحل.';
$string['findbugnotemplate'] = 'يحتاج سؤال «ابحث عن الخطأ» إلى قالب: البرنامج الذي فيه الخطأ.';
$string['findbugnotests'] = 'يحتاج سؤال «ابحث عن الخطأ» إلى اختبار واحد على الأقل.';
$string['gaps'] = 'فراغات الملء';
$string['gaps_help'] = 'عدد التعبيرات المخفية كفراغات للملء داخل أسطر مسألة Parsons (القيمة 0 للترتيب فقط). يملؤها الطلاب أثناء ترتيب الأسطر.';
$string['gaps_none'] = '0 (الترتيب فقط)';
$string['generator'] = 'مولّد المدخلات (Python)';
$string['generator_help'] = 'بضعة أسطر Python تطبع مدخلاً عشوائياً واحداً للمسألة. يشغّله التحقق بمدخلات عشوائية 20 مرة ببذرة مختلفة، ويشغّل الحل النموذجي على كل مدخل ويعرض المدخلات التي يفشل فيها. لا يُحفظ المولّد.';
$string['hiddensummary'] = 'الاختبارات المخفية المجتازة: {$a->passed} من {$a->total}';
$string['history'] = 'سجل الكتابة';
$string['history_help'] = 'أثناء الإجابة تُحفظ لقطات من الشيفرة مع المحاولة: كل 25 ثانية عند تغيّر الشيفرة، وفوراً عند إدراج أكثر من 50 حرفاً دفعة واحدة، وعند كل تشغيل وتحقق. في المراجعة يرى المعلمون الذين يمكنهم رؤية تقارير الاختبار خطاً زمنياً تُميَّز فيه الإدراجات الكبيرة. يُبلَّغ الطلاب بذلك.';
$string['history_label'] = 'تسجيل طريقة كتابة الإجابة (خط زمني في المراجعة)';
$string['historychecks'] = 'مرات التحقق';
$string['historycode'] = 'الشيفرة في اللقطة المختارة';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'الإصلاحات السريعة المستخدمة';
$string['historyinsert'] = 'أُدرج {$a} حرفاً دفعة واحدة';
$string['historyminutes'] = 'الدقائق من أول لقطة إلى آخرها';
$string['historynotice'] = 'تُحفظ طريقة كتابتك لهذه الإجابة (لقطات من الشيفرة) مع المحاولة لمعلمك.';
$string['historypasted'] = 'نسبة الإجابة المُدرجة دفعة واحدة';
$string['historypastes'] = 'إدراجات كبيرة';
$string['historypos'] = 'اللقطة {$a->number} من {$a->total}، بعد {$a->time} من الأولى';
$string['historyruns'] = 'مرات التشغيل';
$string['historysetting'] = 'سجل الكتابة';
$string['historysetting_desc'] = 'تسجيل طريقة كتابة الإجابات في الأسئلة التي يكون فيها الخيار مفعّلاً. معطّل: لا يُسجَّل شيء في هذا الموقع.';
$string['historyslider'] = 'لقطة';
$string['historytitle'] = 'كيف كُتبت الإجابة ({$a} لقطات)';
$string['historywarning'] = 'أُدرج أكثر من نصف هذه الإجابة دفعة واحدة.';
$string['httpneedsrunner'] = 'لا يمكن اختبار خادم HTTP ‏(request) إلا عندما تُقيَّم برامج هذه اللغة على CodeLab runner.';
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
$string['lang_web'] = 'HTML / CSS / JS (تأكيدات)';
$string['language'] = 'لغة البرمجة';
$string['lockframe'] = 'عرض الشيفرة قبل الإجابة وبعدها';
$string['lockframe_help'] = 'متوقف (الافتراضي): الشيفرة قبل الإجابة وبعدها مخفية وتُضاف عند تشغيل البرنامج. مفعّل: يراها الطلاب كأسطر مقفلة حول المكان الذي يكتبون فيه. يمكنهم قراءتها لكن لا تعديلها، ولا تُحفظ كإجابة إلا أسطرهم. غير متاح لـ SQL ومسائل مسألة Parsons وابحث عن الخطأ والأسئلة ذات الملفات.';
$string['lockframe_label'] = 'يرى الطلاب الشيفرة قبل الإجابة وبعدها، مقفلة';
$string['lockframe_locked'] = 'هذا الجزء من البرنامج مقفل.';
$string['maxcputime'] = 'أقصى وقت للمعالج للسؤال';
$string['maxcputime_desc'] = 'لا يمكن للأسئلة أن تطلب من Jobe وقت معالج أكبر من هذا، بالثواني لكل تشغيل.';
$string['maxmemory'] = 'أقصى ذاكرة للسؤال';
$string['maxmemory_desc'] = 'لا يمكن للأسئلة أن تطلب من Jobe ذاكرة أكبر من هذا، بالميغابايت لكل تشغيل.';
$string['memorylimit'] = 'حدّ الذاكرة (ميغابايت)';
$string['memorylimit_help'] = 'أقصى ذاكرة لتشغيل اختبار واحد عند تقييم الإجابة. إذا تُرك فارغاً: تُستخدم القيمة الافتراضية لخادم Jobe. الحد الأقصى هو {$a} ميغابايت (يحدّده المدير). اللغة التي تحتاج ذاكرة أكبر للبدء (مثل JavaScript التي تحتاج 1000 ميغابايت) تحصل على ما تحتاجه. وعلى مشغّل CodeLab لا ينطبق هذا الحد على Java وC# وJavaScript: فهي تحصل هناك دائماً على كومة ذاكرة بحجم 256 ميغابايت.';
$string['noanswer'] = 'اكتب برنامجاً أولاً.';
$string['noassist'] = 'إيقاف الإكمال التلقائي والتلميحات (للاختبارات)';
$string['noexpected'] = 'أدخل الإخراج المتوقع، أو أدخل حلاً لحسابه منه.';
$string['nopaste'] = 'اللصق';
$string['nopaste_help'] = 'لا يستطيع الطلاب لصق النص أو إفلاته في المحرر، فعليهم كتابة برنامجهم. الكتابة والتراجع ونقل الأسطر داخل المحرر تعمل كالمعتاد. هذا يثني عن النسخ من صفحات أخرى أثناء الاختبار لكنه ليس ضمانا: فالطالب الذي يعطل السكربتات في المتصفح يستطيع اللصق، لذا اجمعه مع تقرير التشابه في تحليل الصف.';
$string['nopaste_label'] = 'منع لصق النص وإفلاته في المحرر';
$string['nopastenotice'] = 'اللصق معطل في هذا السؤال. اكتب برنامجك.';
$string['notes_line'] = 'السطر';
$string['notes_remove'] = 'إزالة';
$string['notes_save'] = 'حفظ الملاحظة';
$string['notes_text'] = 'الملاحظة (الفارغة تزيلها)';
$string['notes_title'] = 'ملاحظات المعلم تحت أسطر الإجابة';
$string['noteslimit'] = 'لهذه الإجابة ملاحظات كثيرة جداً.';
$string['ordercheck'] = 'التحقق من الترتيب';
$string['ordercheck_help'] = 'يمكن للطلاب الضغط على «التحقق من الترتيب» لمعرفة عدد الأسطر الموضوعة في مكانها الصحيح، من دون إظهار أيّها الصحيح. يُعدّ السطر في مكانه الصحيح إذا انتمى إلى أطول متتالية مشتركة بين أسطر الطالب وأسطر الحل (وفي Python بنفس المسافة البادئة أيضاً)؛ لا تُحتسب المسافات ولا تُعدّ الأسطر المشتِّتة في مكانها أبداً. مع جزء من الدرجة: تحصل الإجابة التي تفشل في الاختبارات على ما يصل إلى نصف الدرجة مقابل الأسطر الموضوعة في مكانها الصحيح. وتبقى الاختبارات هي التي تقرّر الدرجة الكاملة.';
$string['ordercheck_off'] = 'لا';
$string['ordercheck_on'] = 'نعم';
$string['ordercheck_partial'] = 'نعم، مع جزء من الدرجة مقابل الترتيب';
$string['ordercheckfailed'] = 'تعذّر التحقق من الترتيب.';
$string['orderchecklimit'] = 'عدد كبير جدا من عمليات التحقق من الترتيب في الدقيقة. انتظر قليلا ثم حاول مرة أخرى.';
$string['orderresult'] = 'الأسطر في مكانها الصحيح: {$a->placed} من {$a->total}';
$string['outfilemissing'] = 'لم يكتب البرنامج الملف {$a}.';
$string['outfilename'] = 'الملف {$a}';
$string['outfileneedsrunner'] = 'لا يمكن التحقق من ملف الإخراج إلا عندما تُقيَّم برامج هذه اللغة على CodeLab runner (ليس لـ SQL و HTML).';
$string['params'] = 'المعاملات';
$string['params_badline'] = 'السطر {$a} غير صحيح. أمثلة: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'اترك المخرجات المتوقعة فارغة لتحسب لكل نسخة.';
$string['params_count'] = 'عدد النسخ';
$string['params_help'] = 'يحصل كل طالب على قيم مختلفة. اكتب معاملا واحدا في كل سطر وضع {{k}} في نص السؤال والشيفرة والاختبارات. مجال أو قائمة قيم أو قيم مترافقة: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. اترك المخرجات المتوقعة فارغة: يحسبها الحل لكل نسخة.';
$string['params_newvalues'] = 'قيم جديدة';
$string['params_nooutput'] = 'تعذر حساب مخرجات متوقعة، لذلك لم يحفظ السؤال. {$a}';
$string['params_regrade'] = 'لا تحتوي النسخة الجديدة من السؤال على قيم هذه المحاولة.';
$string['params_toomany'] = 'عدد النسخ {$a->variants} وعدد الاختبارات {$a->tests}، أي {$a->runs} تشغيلا للحل، والمسموح {$a->max}. اختر نسخا أو اختبارات أقل.';
$string['params_undeclared'] = 'هذه العلامات ليست معاملات وتبقى كما هي:';
$string['params_unused'] = 'غير مستخدم في السؤال: {$a}';
$string['params_variant'] = 'النسخة {$a->number} ({$a->values})';
$string['parsons'] = 'مسألة Parsons';
$string['parsons_help'] = 'لا يكتب الطلاب البرنامج من الصفر: بل يحصلون على أسطر الحل مبعثرة مع الأسطر المشتِّتة، ثم يرتّبونها (وفي Python مع المسافات البادئة الصحيحة أيضاً). ويُقيَّم البرنامج الذي يكوّنونه بواسطة الاختبارات كالمعتاد.';
$string['parsons_label'] = 'الإجابة عن طريق ترتيب أسطر الحل';
$string['parsonsadd'] = 'إضافة إلى البرنامج: {$a}';
$string['parsonsanswer'] = 'برنامجك';
$string['parsonsdown'] = 'تحريك لأسفل';
$string['parsonsgap'] = 'فراغ في السطر {$a}';
$string['parsonshint'] = 'اسحب الأسطر إلى برنامجك بالترتيب الصحيح، أو انقر على سطر لإضافته في النهاية. قد لا تحتاج إلى بعض الأسطر.';
$string['parsonsindent'] = 'زيادة المسافة البادئة';
$string['parsonsnosolution'] = 'تحتاج مسألة Parsons إلى الحل: فأسطره هي ما يرتّبه الطلاب.';
$string['parsonsoutdent'] = 'إنقاص المسافة البادئة';
$string['parsonspool'] = 'الأسطر';
$string['parsonsprogram'] = 'البرنامج المكوَّن من أسطرك (تستخدمه أوامر التشغيل والخطوة والاختبارات):';
$string['parsonsremove'] = 'إعادة إلى الأسطر';
$string['parsonsup'] = 'تحريك لأعلى';
$string['partial'] = 'صحيح جزئيًا: {$a}%';
$string['passed'] = 'ناجح';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'يكتب الطالب برنامجاً في محرّر شيفرة. عند وجود اختبارات، يُشغَّل البرنامج على خادم Jobe بمدخلات كل اختبار ويُقيَّم بحسب نسبة الاختبارات التي يكون إخراجها صحيحاً. ومن دون اختبارات، يقيّمه المعلم.';
$string['pluginnameadding'] = 'إضافة سؤال CodeLab';
$string['pluginnameediting'] = 'تعديل سؤال CodeLab';
$string['pluginnamesummary'] = 'يكتب الطالب برنامجاً بلغة C أو C++ أو Python أو Java أو C#.';
$string['predict'] = 'توقع المخرجات';
$string['predict_empty'] = 'اكتب مخرجات لكل مدخل.';
$string['predict_help'] = 'شفرة البداية هي البرنامج. يقرؤه الطلاب ويكتبون ما يطبعه لمدخل كل اختبار، ولا يمكنهم تشغيله قبل الانتهاء. يحسب كل اختبار حسب وزنه، وتظهر كل الاختبارات حتى المخفية. اترك المخرجات المتوقعة فارغة لتؤخذ من البرنامج. في المراجعة، حيث تظهر الإجابة الصحيحة، يمكن للطلاب تشغيل البرنامج وتتبعه خطوة بخطوة.';
$string['predict_instruction'] = 'اقرأ البرنامج واكتب ما يطبعه.';
$string['predict_label'] = 'يقرأ الطلاب البرنامج ويكتبون مخرجاته';
$string['predict_language'] = 'توقع المخرجات ليس لأسئلة SQL و HTML/CSS/JS.';
$string['predict_nooutput'] = 'تعذر أخذ المخرجات من البرنامج. تحقق من البرنامج ومدخلاته أو اكتب المخرجات المتوقعة بنفسك.';
$string['predict_noprogram'] = 'اكتب البرنامج في حقل شفرة البداية.';
$string['predict_output'] = 'ما يطبعه البرنامج';
$string['predict_step'] = 'شغل البرنامج أو تتبعه خطوة بخطوة لترى كيف وصل إلى مخرجاته.';
$string['predict_summary'] = 'المخرجات الصحيحة: {$a->passed} من {$a->total}';
$string['predict_yours'] = 'مخرجاتك';
$string['prefix'] = 'شيفرة قبل الحل';
$string['prefix_help'] = 'شيفرة تُضاف قبل برنامج الطالب عند تشغيله، مثل أسطر #include أو بداية صنف (class). لا يراها الطلاب في المحرّر.';
$string['privacy:metadata:history'] = 'تُحفظ طريقة كتابة الإجابة (لقطات من الشيفرة مع أوقاتها) مع محاولة السؤال بواسطة محرك الأسئلة، الذي يصدّرها ويحذفها مع المحاولة.';
$string['privacy:metadata:jobe'] = 'تُرسل الإجابات إلى خادم Jobe الذي يحدّده المدير لتشغيلها على اختبارات السؤال. أما الإجابات نفسها فتُحفظ في محرّك الأسئلة.';
$string['privacy:metadata:jobe:code'] = 'البرنامج الذي كتبه الطالب';
$string['privacy:metadata:jobe:stdin'] = 'مدخلات الاختبار';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'عندما يعمل Python في المتصفح أثناء المحاولة (تشغيل وخطوة)، يحمّل متصفح الطالب Pyodide (مفسّر Python) من العنوان الذي يحدّده المدير، وهو افتراضياً شبكة jsDelivr CDN. لا تُرسل أي إجابة أو مدخلات.';
$string['privacy:metadata:pyodide:ipaddress'] = 'عنوان IP لمتصفح الطالب، كما في أي عملية تنزيل';
$string['privacy:metadata:runner'] = 'عندما يضبط المدير مشغّل CodeLab (خاصاً به أو مستضافاً)، تُرسل الإجابات إليه لتشغيلها على اختبارات السؤال (دائماً للغة SQL، ولللغات الأخرى عندما يكون المشغّل هو خادم التشغيل والتقييم)، كما يُشغَّل البرنامج هناك عند الضغط على «تشغيل» أثناء المحاولة بينما يكتب الطالب مدخلاته. يحتفظ المشغّل بالبرنامج أثناء تشغيله فقط، بينما تُحفظ الإجابات نفسها في محرّك الأسئلة.';
$string['privacy:metadata:runner:code'] = 'البرنامج الذي كتبه الطالب';
$string['privacy:metadata:runner:stdin'] = 'مدخلات الاختبار، أو المدخلات التي يكتبها الطالب';
$string['privacy:metadata:runner:userid'] = 'معرّف الطالب، داخل رمز موقَّع لعملية التشغيل أثناء المحاولة، لتحديد عدد البرامج التي يشغّلها كل مستخدم في آن واحد';
$string['randomallok'] = 'عمل الحل النموذجي دون أخطاء على جميع المدخلات {$a}.';
$string['randomfailed'] = 'فشل الحل النموذجي على {$a} مدخلات (بالأحمر).';
$string['randomgeneratorfailed'] = 'فشل المولّد: {$a}';
$string['randomnogenerator'] = 'اكتب أولاً مولّد مدخلات بلغة Python (الحقل المتقدم أعلاه).';
$string['rowsextra'] = 'صفوف زائدة ({$a})';
$string['rowsmissing'] = 'صفوف ناقصة ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'تشغيل الاختبارات';
$string['sandboxfailed'] = 'تعذّر فحص البرنامج على الخادم (Jobe). سيقوم معلمك بتقييمه.';
$string['savefailing'] = 'الحفظ حتى لو فشل الحل في الاختبارات';
$string['showtests'] = 'الاختبارات أثناء المحاولة';
$string['showtests_desc'] = 'يمكن للطلاب تشغيل الاختبارات غير المخفية قبل التسليم';
$string['solution'] = 'الحل';
$string['solution_help'] = 'برنامج المعلم. تُملأ المخرجات المتوقعة الفارغة للاختبارات بتشغيله عند حفظ السؤال؛ ويراه الطلاب كإجابة صحيحة في المراجعة.';
$string['solutioncheck'] = 'فحص الحل';
$string['solutioncheck_help'] = 'عند حفظ السؤال، يُشغَّل الحل على Jobe بمدخلات كل اختبار له إخراج متوقع، ولا يُحفظ السؤال إلا إذا اجتازها جميعاً. فعّل هذا الخيار للحفظ على أي حال، مثلاً بينما لا تزال تكتب الاختبارات. وإذا تعذّر الوصول إلى Jobe، يُحفظ السؤال من دون فحص.';
$string['solutionfails'] = 'فشل الحل في هذا الاختبار. إخراجه: {$a}';
$string['solutionis'] = 'حلّ مقترح:';
$string['solutionnocompile'] = 'الحل لا يُصرَّف: {$a}';
$string['suffix'] = 'شيفرة بعد الحل';
$string['suffix_help'] = 'شيفرة تُضاف بعد برنامج الطالب عند تشغيله، مثل دالة main تستدعي دالة الطالب، أو نهاية صنف (class). لا يراها الطلاب في المحرّر.';
$string['suggestadd'] = 'إضافة المختار كاختبارات';
$string['suggestadded'] = 'أُضيف {$a} اختبارات (مخفية، الوزن 1). احفظ السؤال للإبقاء عليها.';
$string['suggestai'] = 'اقتراح حالات حدّية (ذكاء اصطناعي)';
$string['suggestfailed'] = 'تعذّر سؤال الذكاء الاصطناعي: {$a}';
$string['suggesting'] = 'يجري تشغيل الحل النموذجي على المدخلات…';
$string['suggestinput'] = 'المدخل';
$string['suggestnoai'] = 'لا يمكن استخدام الذكاء الاصطناعي للموقع هنا.';
$string['suggestnone'] = 'لم يقدّم الذكاء الاصطناعي مدخلات صالحة.';
$string['suggestnoroom'] = 'لا توجد اختبارات فارغة كافية: أضف {$a} أخرى أدناه ثم أعد المحاولة.';
$string['suggestnosolution'] = 'اكتب الحل النموذجي أولاً.';
$string['suggestoutput'] = 'مخرج الحل النموذجي';
$string['suggestpolicy'] = 'اقبل سياسة الذكاء الاصطناعي للموقع لاستخدامه.';
$string['suggestrandom'] = 'تحقق بمدخلات عشوائية';
$string['suggestrunfailed'] = 'فشل الحل النموذجي على هذا المدخل:';
$string['template'] = 'الشيفرة الابتدائية';
$string['template_help'] = 'الشيفرة التي يبدأ منها الطلاب في المحرّر؛ يمكن أن تكون فارغة. لإكمال الشفرة اكتب برنامجا كاملا وضع {{BLANK}} وحدها في سطر حيث يجب أن يكتب الطلاب؛ والباقي مقفل لهم.';
$string['test'] = 'اختبار';
$string['testarguments'] = 'الوسائط';
$string['testcalln'] = 'الاختبار {no}: استدعاء دالة';
$string['testcalln_help'] = 'دالة من الإجابة ووسائطها والنتيجة المتوقعة، مكتوبة بلغة السؤال. تملأ شيفرة الاختبار بتحقق واحد (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>) يمكنك تعديله. لا تُحفظ هذه الحقول الثلاثة. في Java, C# (<code>AssertEq</code>…), JavaScript و TypeScript يمكن لشيفرة الاختبار استخدام <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>؛ ويقارن <code>assertEq</code> المصفوفات والكائنات حسب القيمة.';
$string['testcode'] = 'شيفرة الاختبار';
$string['testcode_help'] = 'شيفرة تُشغَّل في هذا الاختبار، مثل استدعاء الدالة التي يكتبها الطالب: <code>printf("%d\\n", sum(2, 3));</code> أو <code>print(sum(2, 3))</code>. يمكن أن تكون فارغة.

* إذا كانت الشيفرة بعد برنامج الطالب تحتوي على العلامة <code>{{TEST}}</code>، مثلاً داخل دالة main تكتبها أنت، تحل شيفرة الاختبار محلّها.
* وإلا يحصل برنامج C أو C++ الذي لا يحتوي على main على واحدة تلقائياً: <code>int main(void) { test code return 0; }</code>.
* وفي اللغات الأخرى تُضاف شيفرة الاختبار في نهاية البرنامج.
* في JavaScript و TypeScript، تختبر شيفرة الاختبار التي تستدعي <code>request(</code> خادم HTTP الذي يشغّله البرنامج، مثل <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (يتطلب CodeLab runner).

يمكن أن يحتوي الاختبار أيضاً على مدخلات. ويرى الطلاب شيفرة الاختبار للاختبارات غير المخفية.';
$string['testcoden'] = 'الاختبار {no}: شيفرة الاختبار';
$string['testexpected'] = 'الإخراج المتوقع';
$string['testfailed'] = 'الاختبار {$a}: فشل';
$string['testfunction'] = 'الدالة';
$string['testgot'] = 'الإخراج';
$string['testhidden'] = 'مخفي عن الطلاب';
$string['testinputn'] = 'الاختبار {no}: الإدخال';
$string['testoutexpected'] = 'المحتوى المتوقع لملف الإخراج';
$string['testoutfile'] = 'ملف الإخراج';
$string['testoutfile_help'] = 'اسم ملف يجب أن يكتبه البرنامج، مثل <code>results.csv</code>. ينجح الاختبار عندما يكون الإخراج ومحتوى هذا الملف كما هو متوقع؛ ويقارنان بالطريقة نفسها. اترك المحتوى فارغًا ليؤخذ من الحل. يتطلب CodeLab runner.';
$string['testpartial'] = 'الاختبار {$a->number}: صحيح بنسبة {$a->percent}%';
$string['testpassed'] = 'الاختبار {$a}: ناجح';
$string['testresult'] = 'النتيجة المتوقعة';
$string['tests'] = 'الاختبارات';
$string['tests_desc'] = 'يزوّد كل اختبار البرنامج بمدخلات ويقارن إخراجه بالإخراج المتوقع. اترك الإخراج المتوقع فارغاً لأخذه من الحل. ومن دون اختبارات، يقيّم المعلم الإجابات.';
$string['testsetupn'] = 'بيانات هذا الاختبار (SQL)';
$string['testsetupn_help'] = 'SQL يُنفَّذ بعد الشيفرة المخفية التي تسبق الإجابة وقبل الإجابة نفسها، مثل INSERT أو UPDATE أو DELETE لصفوف تجريبية. مع بيانات مختلفة في كل اختبار يُفحص الاستعلام نفسه على عدة مجموعات بيانات، فلا تنجح إجابة تكتفي بنسخ الصفوف المتوقعة. اختر SQL: قارن مخرجات شيفرة الاختبار فقط عندما تغيّر الإجابة قاعدة البيانات (INSERT وUPDATE وDELETE وCREATE TABLE): عندها تعرض شيفرة الاختبار (مثل SELECT * FROM book ORDER BY id) حالة قاعدة البيانات وتُقارن مخرجاتها فقط.';
$string['testsof'] = 'اجتاز {$a->passed} من {$a->total} اختبارات';
$string['teststatecheck'] = 'SQL: قارن مخرجات شيفرة الاختبار فقط';
$string['teststdin'] = 'الإدخال';
$string['testsummary'] = 'الاختبارات المجتازة: {$a->passed} من {$a->total}';
$string['testtime'] = '{$a} ث';
$string['testtimemem'] = '{$a->time} ث، {$a->memory} ميغابايت';
$string['testweight'] = 'الوزن';
$string['timelimit'] = 'حدّ الوقت لكل اختبار (ث)';
$string['timelimit_help'] = 'عدد الثواني التي يجوز لاختبار واحد أن يستغرقها: الاختبار الذي يستغرق وقتاً أطول يفشل لكونه بطيئاً جداً، حتى لو كان إخراجه صحيحاً. إذا تُرك فارغاً: بلا حد. من 0.1 إلى 30. وحده مشغّل CodeLab يُبلغ عن مدة تشغيل الاختبار؛ أما على Jobe فلا أثر لهذا الحقل، ويكون حدّ وقت المعالج هو الحد الوحيد. يُقاس الوقت على الخادم ويشمل بدء تشغيل اللغة (نحو 0.3 ثانية للغتي Java وC#)، لذا اترك هامشاً أعلى من زمن الحل الجيد.';
$string['tolerance'] = 'هامش التفاوت';
$string['tolerance_help'] = 'لمقارنة الأرقام: أكبر فرق بين رقمين لا يزال يُعدّ تساوياً، سواء كان مطلقاً أو نسبياً إلى الرقم الأكبر. مع القيمة 0.001، يطابق 3.1416 الرقم 3.1414، ويطابق 1000.4 الرقم 1000.';
$string['tooslow'] = 'بطيء جداً: {$a->time} ث، والحدّ هو {$a->limit} ث';
$string['webtests_desc'] = 'HTML/CSS/JS: الإجابة هي الصفحة (index.html)؛ تُؤخذ ملفات CSS و JS الخاصة بالسؤال عبر عنصري link و script أو تُضاف في النهاية. كل شيفرة اختبار هي تأكيد JavaScript يُنفَّذ على الصفحة في jsdom، مثل expect($(\'h1\').textContent).toBe(\'مرحبا\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). الدوال المساعدة: $، $$، text، style، click، type، submit، wait، expect. لا يوجد تخطيط في jsdom: لا يمكن اختبار الأحجام والمواضع. التشغيل يعرض الصفحة.';

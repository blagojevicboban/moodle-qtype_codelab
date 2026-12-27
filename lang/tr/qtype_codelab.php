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
 * Strings for component 'qtype_codelab', language 'tr'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = '{no} test daha ekle';
$string['aihints'] = 'Yapay zeka açıklamaları';
$string['aihints_help'] = 'Yönetici tarafından TinyMCE için CodeLab eklentisinin Hataların yapay zeka açıklamaları özelliği açıldığında, öğrenciler bir derleyici mesajının veya program hatasının altında sitenin yapay zekasından bunu açıklamasını isteyen bir düğme görür. Yapay zekaya düzeltmeyi asla yazmaması söylenir. Bu seçenek kapalıysa düğme sınavda hiç gösterilmez.';
$string['aihints_label'] = 'Öğrenciler bir derleyici mesajını veya hatayı açıklaması için yapay zekaya sorabilir';
$string['answer'] = 'Program';
$string['answerlabel'] = 'Programınız ({$a})';
$string['assist'] = 'Yazma yardımı';
$string['badargs'] = 'En fazla 16 argüman, satır başına bir tane, her biri en fazla 256 karakter; SQL için yoktur.';
$string['badlimit'] = '1 ile {$a} arasında bir tam sayı girin veya varsayılan için boş bırakın.';
$string['badregex'] = 'Bu geçerli bir düzenli ifade değil.';
$string['badtimelimit'] = '0.1 ile 30 arasında saniye cinsinden bir sayı girin veya sınırsız olması için boş bırakın.';
$string['badtolerance'] = '0 veya daha büyük bir sayı girin, örneğin 0.001.';
$string['blanks_changed'] = 'Programın verilen bölümü eski hâlinde değil.';
$string['blanks_instruction'] = 'Kodunu boş yerlere yaz. Programın geri kalanı verilmiştir ve değiştirilemez.';
$string['blanks_misplaced'] = '{{BLANK}} işaretini satırda tek başına yazın. Hatayı bulma ile birlikte kullanılamaz.';
$string['blanks_solution'] = 'Çözüm, yalnızca {{BLANK}} yerlerinde farklı satırlar olan başlangıç kodunun tamamı olmalıdır.';
$string['blanks_unfilled'] = 'Programdaki her boş yere kod yaz.';
$string['bugline'] = 'Hatalı satır';
$string['bugline_help'] = 'Şablonun (hatalı programın) hatanın bulunduğu satırının numarası, 1’den başlayarak. Öğrenciler bu satırı şablonun satırları arasından seçer.';
$string['bugsafe'] = 'Hata olmayan satırlar';
$string['bugsafe_help'] = 'Şablonda kesinlikle hata olmayan satırlar, örneğin 1-3, 7. Öğrenciler bunları kilitli görür ve değiştiremez, böylece şüphelenecek daha az satırları olur; hatalı satır serbest kalır. Hiçbir şeyi kilitlememek için boş bırakın.';
$string['bugsafebug'] = '{$a}. satır hatalı satırdır: kilitlenemez.';
$string['bulkcheck'] = 'CodeLab çözümlerini kontrol et';
$string['bulkcheck_again'] = 'Tekrar kontrol et';
$string['bulkcheck_bank'] = 'Soru bankası';
$string['bulkcheck_done'] = '{$a->total} soru kontrol edildi: {$a->ok} soru tüm testlerden geçiyor, {$a->problems} soru ilgi gerektiriyor.';
$string['bulkcheck_finished'] = 'Tamamlandı.';
$string['bulkcheck_intro'] = 'Bu dersin soru bankalarındaki {$a} CodeLab sorusunun her birinin çözümü, Jobe sunucusunda sorunun kendi testleriyle tek tek çalıştırılır. Çözümü başarısız olan, derlenmeyen veya eksik olan sorular önce listelenir. Daha önce kontrol edilen çözümlerin sonuçları önbellekten alınır.';
$string['bulkcheck_none'] = 'Bu dersin soru bankalarında CodeLab sorusu yok.';
$string['bulkcheck_progress'] = 'Kontrol ediliyor {$a->done} / {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Sonuç';
$string['bulkcheck_start'] = 'Kontrolü başlat';
$string['cachedef_orderchecks'] = 'Dakikalık sınır için sıra ve çıktı denetimlerinin son zamanları';
$string['cachedef_results'] = 'Gönderilen programların test sonuçları';
$string['check_compile'] = 'Derlenmiyor';
$string['check_failed'] = '{$a->total} testten {$a->passed} tanesinden geçiyor';
$string['check_jobe'] = 'Jobe çalıştıramadı';
$string['check_nosolution'] = 'Çözüm yok';
$string['check_notests'] = 'Test yok (öğretmen tarafından değerlendirilir)';
$string['check_ok'] = 'Tüm testlerden geçiyor ({$a->total})';
$string['checker'] = 'Denetim betiği';
$string['checker_empty'] = 'Denetim betiğini yazın.';
$string['checker_error'] = 'Denetim betiği çalışmıyor: {$a}';
$string['checker_help'] = 'Bir testin girdisini, programın çıktısını ve beklenen çıktıyı alan <code>check(stdin, actual, expected)</code> işlevi. True veya False, 0 ile 1 arasında bir sayı (testin puanının payı) ya da bir sayı ve öğrenci için bir ileti döndürür. Betik, öğrencinin programından sonra sunucuda çalışır, tüm testler için toplam en çok 5 saniye. Öğrenciler betiği hiçbir zaman görmez, yalnızca gizli olmayan testler için iletilerini görür. Betik başarısız olursa yanıtı öğretmen notlandırır.';
$string['checker_language'] = 'SQL ve HTML soruları denetim betiği kullanamaz.';
$string['checker_limit'] = 'Bir dakikada çok fazla çıktı denetimi. Biraz bekleyip yeniden deneyin.';
$string['checker_noresult'] = 'Betik sonuç vermeden bitti.';
$string['checker_unavailable'] = 'Çıktılar şu anda denetlenemedi. Birazdan yeniden deneyin; bu, notunuzu değiştirmez.';
$string['checkerlang'] = 'Denetim betiğinin dili';
$string['checkfailed'] = 'Program sunucuda (Jobe) kontrol edilemedi, bu yüzden bu deneme sayılmaz. Biraz sonra Kontrol et düğmesine tekrar basın.';
$string['checkorder'] = 'Sırayı kontrol et';
$string['classanalysis'] = 'Analiz';
$string['classanswers'] = 'Yanıtlar';
$string['classempty'] = 'Henüz yanıt yok.';
$string['classemptyoutput'] = '(çıktı yok)';
$string['classexportcsv'] = 'CSV Dışa Aktar';
$string['classgrades'] = 'Notlar (yüzde)';
$string['classhidenames'] = 'Adları gizle';
$string['classmessages'] = 'En sık derleyici mesajları';
$string['classnotgraded'] = 'değerlendirilmedi';
$string['classother'] = 'Sorunun diğer sürümlerine verilen {$a} yanıt analiz edilmedi.';
$string['classpending'] = '{$a} yanıt daha kontrol ediliyor; analiz birazdan güncellenecektir.';
$string['classshownames'] = 'Adları göster';
$string['classsimilar'] = 'Benzer gönderimler';
$string['classsimilarnote'] = 'Kod yapısına göre yerel olarak karşılaştırılır (değişken adları, boşluklar, yorumlar ve başlangıç kodu göz ardı edilir); karar vermeden önce yanıtları inceleyin.';
$string['classsimilarpart'] = 'Birincinin {$a->a} ve ikincinin {$a->b} satırları ({$a->percent} %)';
$string['classstudent'] = 'Öğrenci {$a}';
$string['classsummary'] = 'Yanıtlar: {$a->answers} · derlenmeyen: {$a->compile} · testte hata: {$a->runtime} · süre veya bellek sınırı aşımı: {$a->timelimit}';
$string['classtest'] = 'Test {$a->n}: {$a->total} öğrenciden {$a->passed} tanesi geçti';
$string['classtesthidden'] = 'Test {$a->n} (gizli): {$a->total} öğrenciden {$a->passed} tanesi geçti';
$string['classunchecked'] = '{$a} yanıt sunucu tarafından kontrol edilemedi.';
$string['classwork'] = 'Sınıf çalışması';
$string['classwrong'] = 'Sık görülen yanlış çıktılar:';
$string['codeheader'] = 'Kod';
$string['collapseall'] = 'Tümünü daralt';
$string['compare'] = 'Çıktı karşılaştırma';
$string['compare_help'] = 'Programın çıktısının her testin beklenen çıktısıyla nasıl karşılaştırılacağı.

* **Tam olarak**: her karakter önemlidir.
* **Sondaki boşluklar sayılmaz**: satır sonlarındaki boşluklar ve sondaki boş satırlar dikkate alınmaz.
* **Satırlar herhangi bir sırada**: bir önceki gibidir, ancak satırlar herhangi bir sırada gelebilir; ORDER BY olmayan SQL sorguları için.
* **Toleranslı sayılar**: çıktılar kelime kelime karşılaştırılır ve iki sayı arasındaki fark toleransı (mutlak veya büyük sayıya göre görece) aşmıyorsa eşit sayılır. Kelimeler arasındaki boşluklar ve satır sonları sayılmaz.
* **Düzenli ifade**: her testin beklenen çıktısı, tüm çıktıyla eşleşmesi gereken bir düzenli ifadedir (PCRE), örneğin <code>Sum: [0-9]+</code>. Boş beklenen çıktılar çözümden yalnızca o çıktıyla eşleşen kalıplar olarak doldurulur.
* **Denetim betiği**: yazdığınız betik çıktının ne kadar doğru olduğunu söyler; birden çok doğru çıktısı olan görevler ve kısmi puan içindir.';
$string['comparison_checker'] = 'Denetim betiği';
$string['comparison_exact'] = 'Tam olarak';
$string['comparison_numbers'] = 'Toleranslı sayılar';
$string['comparison_regex'] = 'Düzenli ifade';
$string['comparison_spaces'] = 'Sondaki boşluklar sayılmaz';
$string['comparison_unordered'] = 'Satırlar herhangi bir sırada (SQL satırları)';
$string['compileerror'] = 'Program derlenmiyor:';
$string['cputime'] = 'CPU süre sınırı (saniye)';
$string['cputime_help'] = 'Yanıt değerlendirilirken tek bir test çalıştırması için en fazla CPU süresi. Boşsa: CodeLab düzenleyici eklentisinin ayarı (değiştirilmediyse 5 saniye). En fazla {$a} saniye (yönetici tarafından ayarlanır). Denemedeki Çalıştır ve Testleri çalıştır düğmeleri site ayarını korur.';
$string['distractors'] = 'Çeldirici satırlar';
$string['distractors_help'] = 'Çözüm satırlarına karıştırılan ancak çözüme ait olmayan satırlar, her satırda bir tane (örneğin yanlış bir koşul veya gereksiz bir satır). Bunları kullanan öğrenciler testlerden geçemez.';
$string['expandall'] = 'Tümünü genişlet';
$string['failed'] = 'Başarısız';
$string['findbug'] = 'Hatayı bul';
$string['findbug_help'] = 'Şablon bir hatası olan programdır, çözüm ise doğru programdır. Öğrenciler hatalı satırı seçer ve programı düzeltir. Notun yarısı doğru satır için, yarısı testleri geçen bir düzeltme içindir. Testler iki programı ayırt etmelidir.';
$string['findbug_instruction'] = 'Bu programda bir hata var. Hatanın olduğu satırı seçin, sonra programı aşağıdaki düzenleyicide düzeltin.';
$string['findbug_label'] = 'Öğrenciler hatalı satırı bulur ve düzeltir';
$string['findbug_legend'] = 'Hatalı satır';
$string['findbug_line'] = 'Satır {$a}';
$string['findbug_lineright'] = 'Hatalı satırı buldunuz.';
$string['findbug_linewrong'] = 'Hata {$a}. satırda.';
$string['findbug_noline'] = 'Hatalı satırı seçin.';
$string['findbugbadline'] = 'Şablonun 1 ile {$a} arasında bir satırını girin.';
$string['findbugbadlinesuggest'] = 'Hatalı satırı girin. Şablon ve çözüm şu satırda farklı: {$a}.';
$string['findbugnosolution'] = '«Hatayı bul» sorusu için çözüm olarak doğru program gerekir.';
$string['findbugnotemplate'] = '«Hatayı bul» sorusu için şablon gerekir: hatalı program.';
$string['findbugnotests'] = '«Hatayı bul» sorusu için en az bir test gerekir.';
$string['gaps'] = 'Boşluk doldurma';
$string['gaps_help'] = 'Bir Parsons probleminin satırlarında doldurulacak boşluk olarak gizlenen ifade sayısı (yalnızca sıralama için 0). Öğrenciler satırları sıralarken bunları doldurur.';
$string['gaps_none'] = '0 (yalnızca sıralama)';
$string['generator'] = 'Girdi üreteci (Python)';
$string['generator_help'] = 'Görevin rastgele bir girdisini yazdıran birkaç satır Python. Rastgele girdilerle kontrol et onu her seferinde başka bir tohumla 20 kez çalıştırır, örnek çözümü her girdide çalıştırır ve başarısız olduğu girdileri gösterir. Üreteç kaydedilmez.';
$string['hiddensummary'] = 'Geçilen gizli testler: {$a->passed} / {$a->total}';
$string['history'] = 'Yazma geçmişi';
$string['history_help'] = 'Öğrenci yanıtlarken kodun anlık görüntüleri denemeyle birlikte saklanır: kod değiştiğinde her 25 saniyede, bir kerede 50\'den fazla karakter eklendiğinde hemen ve her Çalıştır ile Kontrol Et\'te. İncelemede sınav raporlarını görebilen öğretmenler büyük eklemelerin işaretlendiği bir zaman çizelgesi görür. Öğrenciler bilgilendirilir.';
$string['history_label'] = 'Yanıtın nasıl yazıldığını kaydet (incelemede zaman çizelgesi)';
$string['historychecks'] = 'Kontroller';
$string['historycode'] = 'Seçilen anlık görüntüdeki kod';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Kullanılan hızlı düzeltmeler';
$string['historyinsert'] = 'Bir kerede {$a} karakter eklendi';
$string['historyminutes'] = 'İlk ve son anlık görüntü arası dakika';
$string['historynotice'] = 'Bu yanıtı nasıl yazdığınız (kodun anlık görüntüleri) öğretmeniniz için denemeyle birlikte kaydedilir.';
$string['historypasted'] = 'Yanıtın bir kerede eklenen kısmı';
$string['historypastes'] = 'Büyük eklemeler';
$string['historypos'] = 'Anlık görüntü {$a->number} / {$a->total}, ilkinden {$a->time} sonra';
$string['historyruns'] = 'Çalıştırmalar';
$string['historysetting'] = 'Yazma geçmişi';
$string['historysetting_desc'] = 'Seçeneği açık sorularda yanıtların nasıl yazıldığını kaydet. Kapalı: bu sitede hiçbir şey kaydedilmez.';
$string['historyslider'] = 'Anlık görüntü';
$string['historytitle'] = 'Yanıt nasıl yazıldı ({$a} anlık görüntü)';
$string['historywarning'] = 'Bu yanıtın yarısından fazlası bir kerede eklendi.';
$string['httpneedsrunner'] = 'HTTP sunucusu testi (request) yalnızca bu dildeki programlar CodeLab runner üzerinde notlandırıldığında yapılabilir.';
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
$string['lang_web'] = 'HTML / CSS / JS (doğrulamalar)';
$string['language'] = 'Programlama dili';
$string['lockframe'] = 'Öncesindeki ve sonrasındaki kodu göster';
$string['lockframe_help'] = 'Kapalı (varsayılan): yanıtın öncesindeki ve sonrasındaki kod gizlidir ve program çalışırken eklenir. Açık: öğrenciler onu yazdıkları yerin çevresinde kilitli satırlar olarak görür. Okuyabilir ama değiştiremezler ve yanıt olarak yalnızca kendi satırları kaydedilir. SQL, Parsons problemi, Hatayı bul ve dosyalı sorular için geçerli değildir.';
$string['lockframe_label'] = 'Öğrenciler öncesindeki ve sonrasındaki kodu kilitli görür';
$string['lockframe_locked'] = 'Programın bu bölümü kilitli.';
$string['maxcputime'] = 'Bir sorunun en fazla CPU süresi';
$string['maxcputime_desc'] = 'Sorular Jobe sunucusundan çalıştırma başına saniye cinsinden bundan fazla CPU süresi isteyemez.';
$string['maxmemory'] = 'Bir sorunun en fazla belleği';
$string['maxmemory_desc'] = 'Sorular Jobe sunucusundan çalıştırma başına MB cinsinden bundan fazla bellek isteyemez.';
$string['memorylimit'] = 'Bellek sınırı (MB)';
$string['memorylimit_help'] = 'Yanıt değerlendirilirken tek bir test çalıştırması için en fazla bellek. Boşsa: Jobe sunucusunun varsayılanı. En fazla {$a} MB (yönetici tarafından ayarlanır). Başlamak için daha fazla bellek gereken bir dil (JavaScript 1000 MB gerektirir) ihtiyacı olanı alır. CodeLab çalıştırıcısında bu sınır Java, C# ve JavaScript için geçerli değildir; orada her zaman 256 MB yığın alırlar.';
$string['noanswer'] = 'Önce bir program yazın.';
$string['noassist'] = 'Kod tamamlama ve ipuçlarını kapat (sınavlar için)';
$string['noexpected'] = 'Beklenen çıktıyı girin veya çıktıyı hesaplamak için bir çözüm yazın.';
$string['nopaste'] = 'Yapıştırma';
$string['nopaste_help'] = 'Öğrenciler düzenleyiciye metin yapıştıramaz veya bırakamaz, bu yüzden programlarını yazmak zorundadır. Yazma, geri alma ve düzenleyici içinde satır taşıma çalışmaya devam eder. Bu, sınavda başka sayfalardan kopyalamayı caydırır ama güvence değildir: tarayıcıda betikleri kapatan bir öğrenci yine de yapıştırabilir, bu yüzden sınıf analizindeki benzerlik raporuyla birlikte kullanın.';
$string['nopaste_label'] = 'Düzenleyiciye metin yapıştırmayı ve bırakmayı engelle';
$string['nopastenotice'] = 'Bu soruda yapıştırma kapalı. Programınızı yazın.';
$string['notes_line'] = 'Satır';
$string['notes_remove'] = 'Kaldır';
$string['notes_save'] = 'Notu kaydet';
$string['notes_text'] = 'Not (boş bırakılırsa kaldırılır)';
$string['notes_title'] = 'Öğretmenin cevap satırlarının altındaki notları';
$string['noteslimit'] = 'Bu cevabın çok fazla notu var.';
$string['ordercheck'] = 'Sırayı kontrol et';
$string['ordercheck_help'] = 'Öğrenciler hangi satırlar olduğunu görmeden kaç satırın yerinde olduğunu görmek için Sırayı kontrol et düğmesine basabilir. Bir satır, öğrencinin satırları ile çözüm satırlarının en uzun ortak alt dizisine aitse (Python\'da aynı girintide olmak şartıyla) yerindedir; boşluklar sayılmaz ve çeldirici satırlar asla yerinde değildir. Kısmi puan seçeneğiyle: testlerden geçemeyen bir yanıt, yerindeki satırlar için puanın yarısına kadar alabilir. Tam puana yine testler karar verir.';
$string['ordercheck_off'] = 'Hayır';
$string['ordercheck_on'] = 'Evet';
$string['ordercheck_partial'] = 'Evet, sıralama için kısmi puanla';
$string['ordercheckfailed'] = 'Sıra kontrol edilemedi.';
$string['orderchecklimit'] = 'Dakikada çok fazla sıra denetimi yapıldı. Biraz bekleyin ve tekrar deneyin.';
$string['orderresult'] = 'Yerindeki satırlar: {$a->placed} / {$a->total}';
$string['outfilemissing'] = 'Program {$a} dosyasını yazmadı.';
$string['outfilename'] = '{$a} dosyası';
$string['outfileneedsrunner'] = 'Çıktı dosyası yalnızca bu dildeki programlar CodeLab runner üzerinde notlandırıldığında denetlenebilir (SQL ve HTML için değil).';
$string['params'] = 'Parametreler';
$string['params_badline'] = 'Satır {$a} doğru değil. Örnekler: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Her çeşit için hesaplanması için beklenen çıktıyı boş bırakın.';
$string['params_count'] = 'Çeşit sayısı';
$string['params_help'] = 'Her öğrenci başka değerler alır. Her satıra bir parametre yazın ve soru metnine, koda ve testlere {{k}} koyun. Bir aralık, bir değer listesi veya birlikte giden değerler: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Beklenen çıktıları boş bırakın: çözüm bunları her çeşit için hesaplar.';
$string['params_newvalues'] = 'Yeni değerler';
$string['params_nooutput'] = 'beklenen bir çıktı hesaplanamadı, bu yüzden soru kaydedilmedi. {$a}';
$string['params_regrade'] = 'Sorunun yeni sürümünde bu denemenin değerlerine sahip bir çeşit yok.';
$string['params_toomany'] = '{$a->tests} testli {$a->variants} çeşit, çözümün {$a->runs} kez çalıştırılması demektir; en fazla {$a->max} olabilir. Daha az çeşit veya test seçin.';
$string['params_undeclared'] = 'Bu işaretler parametre değildir ve olduğu gibi kalır:';
$string['params_unused'] = 'Soruda kullanılmıyor: {$a}';
$string['params_variant'] = 'Çeşit {$a->number} ({$a->values})';
$string['parsons'] = 'Parsons problemi';
$string['parsons_help'] = 'Öğrenciler programı yazmaz: çözümün karıştırılmış satırlarını çeldirici satırlarla birlikte alır ve sıraya koyar (Python\'da doğru girintiyle birlikte). Oluşturdukları program her zamanki gibi testlerle değerlendirilir.';
$string['parsons_label'] = 'Çözüm satırlarını sıraya koyarak yanıtla';
$string['parsonsadd'] = 'Programa ekle: {$a}';
$string['parsonsanswer'] = 'Programınız';
$string['parsonsdown'] = 'Aşağı taşı';
$string['parsonsgap'] = '{$a}. satırdaki boşluk';
$string['parsonshint'] = 'Satırları doğru sırada programınıza sürükleyin veya sona eklemek için bir satıra tıklayın. Bazı satırlar gerekmeyebilir.';
$string['parsonsindent'] = 'Girintiyi artır';
$string['parsonsnosolution'] = 'Bir Parsons problemi için çözüm gerekir: öğrencilerin sıraya koyacağı satırlar çözümden alınır.';
$string['parsonsoutdent'] = 'Girintiyi azalt';
$string['parsonspool'] = 'Satırlar';
$string['parsonsprogram'] = 'Satırlarınızdan oluşan program (Çalıştır, Adım adım ve testler bunu kullanır):';
$string['parsonsremove'] = 'Satırlara geri gönder';
$string['parsonsup'] = 'Yukarı taşı';
$string['partial'] = 'Kısmen doğru: %{$a}';
$string['passed'] = 'Geçti';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Öğrenci bir kod düzenleyicide program yazar. Testler varsa program her testin girdisiyle Jobe sunucusunda çalıştırılır ve çıktısı doğru olan testlerin oranına göre notlandırılır. Test yoksa öğretmen değerlendirir.';
$string['pluginnameadding'] = 'CodeLab sorusu ekleme';
$string['pluginnameediting'] = 'CodeLab sorusunu düzenleme';
$string['pluginnamesummary'] = 'Öğrenci C, C++, Python, Java veya C# dilinde bir program yazar.';
$string['predict'] = 'Çıktıyı tahmin et';
$string['predict_empty'] = 'Her girdi için bir çıktı yaz.';
$string['predict_help'] = 'Başlangıç kodu programdır. Öğrenciler onu okur ve her testin girdisi için ne yazdırdığını yazar; bitirmeden önce çalıştıramazlar. Her test ağırlığına göre sayılır ve gizli olanlar dahil tüm testler gösterilir. Beklenen çıktıları programdan almak için boş bırakın. İncelemede, doğru yanıtın gösterildiği yerde, öğrenciler programı çalıştırabilir ve adım adım izleyebilir.';
$string['predict_instruction'] = 'Programı oku ve ne yazdırdığını yaz.';
$string['predict_label'] = 'Öğrenciler programı okur ve çıktısını yazar';
$string['predict_language'] = 'Çıktıyı tahmin et, SQL ve HTML/CSS/JS soruları için değildir.';
$string['predict_nooutput'] = 'Çıktı programdan alınamadı. Programı ve girdileri kontrol edin ya da beklenen çıktıları kendiniz yazın.';
$string['predict_noprogram'] = 'Programı başlangıç kodu alanına yazın.';
$string['predict_output'] = 'Programın yazdırdığı';
$string['predict_step'] = 'Çıktıya nasıl ulaştığını görmek için programı çalıştır veya adım adım izle.';
$string['predict_summary'] = 'Doğru çıktılar: {$a->passed} / {$a->total}';
$string['predict_yours'] = 'Senin çıktın';
$string['prefix'] = 'Öncesindeki kod';
$string['prefix_help'] = 'Program çalıştırılırken öğrencinin programından önce eklenen kod, örneğin #include satırları veya bir sınıf başlangıcı. Öğrenciler bunu düzenleyicide görmez.';
$string['privacy:metadata:history'] = 'Bir yanıtın nasıl yazıldığı (zamanlarıyla kod anlık görüntüleri) soru motoru tarafından soru denemesiyle birlikte saklanır, dışa aktarılır ve silinir.';
$string['privacy:metadata:jobe'] = 'Yanıtlar sorunun testlerinde çalıştırılmak üzere yönetici tarafından ayarlanan Jobe sunucusuna gönderilir. Yanıtların kendisi soru motoru tarafından saklanır.';
$string['privacy:metadata:jobe:code'] = 'Öğrencinin yazdığı program';
$string['privacy:metadata:jobe:stdin'] = 'Bir testin girdisi';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Bir denemede Python tarayıcıda çalıştığında (Çalıştır ve Adım adım), öğrencinin tarayıcısı Pyodide (Python yorumlayıcısı) dosyalarını yönetici tarafından ayarlanan adresten, varsayılan olarak jsDelivr CDN üzerinden yükler. Hiçbir yanıt veya girdi gönderilmez.';
$string['privacy:metadata:pyodide:ipaddress'] = 'Herhangi bir indirmede olduğu gibi öğrencinin tarayıcısının IP adresi';
$string['privacy:metadata:runner'] = 'Yönetici bir CodeLab çalıştırıcısı (kendi sunucusu veya barındırılan bir çalıştırıcı) ayarladığında, yanıtlar sorunun testlerinde çalıştırılmak üzere oraya gönderilir (SQL her zaman, diğer diller ise çalıştırıcı çalıştırma ve değerlendirme sunucusu olduğunda) ve denemedeki Çalıştır seçeneği öğrenci girdiyi yazarken programı orada çalıştırır. Çalıştırıcı bir programı yalnızca çalışırken tutar. Yanıtların kendisi soru motoru tarafından saklanır.';
$string['privacy:metadata:runner:code'] = 'Öğrencinin yazdığı program';
$string['privacy:metadata:runner:stdin'] = 'Bir testin girdisi veya öğrencinin yazdığı girdi';
$string['privacy:metadata:runner:userid'] = 'Her kullanıcının aynı anda çalıştırdığı program sayısını sınırlamak için denemedeki Çalıştır işleminde imzalı belirteç içindeki öğrenci kimliği';
$string['randomallok'] = 'Örnek çözüm {$a} girdinin tümünde hatasız çalıştı.';
$string['randomfailed'] = 'Örnek çözüm {$a} girdide başarısız oldu (kırmızı).';
$string['randomgeneratorfailed'] = 'Üreteç başarısız oldu: {$a}';
$string['randomnogenerator'] = 'Önce Python\'da bir girdi üreteci yazın (yukarıdaki gelişmiş alan).';
$string['rowsextra'] = 'Fazla satırlar ({$a})';
$string['rowsmissing'] = 'Eksik satırlar ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Testleri çalıştır';
$string['sandboxfailed'] = 'Program sunucuda (Jobe) kontrol edilemedi. Öğretmeniniz değerlendirecektir.';
$string['savefailing'] = 'Çözüm testlerden geçmese bile kaydet';
$string['showtests'] = 'Denemede testler';
$string['showtests_desc'] = 'Öğrenciler göndermeden önce gizli olmayan testleri çalıştırabilir';
$string['solution'] = 'Çözüm';
$string['solution_help'] = 'Öğretmenin programı. Soru kaydedilirken bu program çalıştırılarak boş beklenen test çıktıları doldurulur; öğrenciler inceleme ekranında bunu doğru yanıt olarak görür.';
$string['solutioncheck'] = 'Çözüm kontrolü';
$string['solutioncheck_help'] = 'Soru kaydedilirken çözüm, beklenen çıktısı olan her testin girdisiyle Jobe üzerinde çalıştırılır ve soru yalnızca tüm testlerden geçerse kaydedilir. Örneğin testleri hâlâ yazarken yine de kaydetmek için bu kutuyu işaretleyin. Jobe sunucusuna ulaşılamazsa soru kontrol edilmeden kaydedilir.';
$string['solutionfails'] = 'Çözüm bu testten geçemedi. Çıktısı: {$a}';
$string['solutionis'] = 'Bir çözüm:';
$string['solutionnocompile'] = 'Çözüm derlenmiyor: {$a}';
$string['suffix'] = 'Sonrasındaki kod';
$string['suffix_help'] = 'Program çalıştırılırken öğrencinin programından sonra eklenen kod, örneğin öğrencinin fonksiyonunu çağıran bir main fonksiyonu veya bir sınıfın sonu. Öğrenciler bunu düzenleyicide görmez.';
$string['suggestadd'] = 'Seçilenleri test olarak ekle';
$string['suggestadded'] = '{$a} test eklendi (gizli, ağırlık 1). Saklamak için soruyu kaydedin.';
$string['suggestai'] = 'Uç durumlar öner (YZ)';
$string['suggestfailed'] = 'YZ\'ye sorulamadı: {$a}';
$string['suggesting'] = 'Örnek çözüm girdilerde çalıştırılıyor…';
$string['suggestinput'] = 'Girdi';
$string['suggestnoai'] = 'Sitenin YZ\'si burada kullanılamaz.';
$string['suggestnone'] = 'YZ kullanılabilir girdi vermedi.';
$string['suggestnoroom'] = 'Yeterli boş test yok: aşağıya {$a} tane daha ekleyip tekrarlayın.';
$string['suggestnosolution'] = 'Önce örnek çözümü yazın.';
$string['suggestoutput'] = 'Örnek çözümün çıktısı';
$string['suggestpolicy'] = 'Kullanmak için sitenin YZ politikasını kabul edin.';
$string['suggestrandom'] = 'Rastgele girdilerle kontrol et';
$string['suggestrunfailed'] = 'Örnek çözüm bu girdide başarısız oldu:';
$string['template'] = 'Başlangıç kodu';
$string['template_help'] = 'Öğrencilerin düzenleyicide başlayacağı kod; boş olabilir. Kod tamamlama için tam bir program yazın ve öğrencilerin yazacağı her yere tek başına bir satırda {{BLANK}} koyun; geri kalanı onlar için kilitlidir.';
$string['test'] = 'Test';
$string['testarguments'] = 'Argümanlar';
$string['testcalln'] = 'Test {no}: fonksiyon çağrısı';
$string['testcalln_help'] = 'Yanıttaki bir fonksiyon, argümanları ve beklenen sonuç, sorunun dilinde yazılır. Bunlar test kodunu düzenleyebileceğiniz tek bir denetimle (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>) doldurur. Bu üç alan kaydedilmez. Java, C# (<code>AssertEq</code>…), JavaScript ve TypeScript\'te test kodu <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code> kullanabilir; <code>assertEq</code> dizileri ve nesneleri değerlerine göre karşılaştırır.';
$string['testcode'] = 'Test kodu';
$string['testcode_help'] = 'Bu testte çalıştırılan kod, örneğin öğrencinin yazdığı fonksiyonun bir çağrısı: <code>printf("%d\\n", sum(2, 3));</code> veya <code>print(sum(2, 3))</code>. Boş olabilir.

* Öğrencinin programından sonraki kodda <code>{{TEST}}</code> işaretçisi varsa, örneğin kendi yazdığınız bir main içinde, test kodu onun yerini alır.
* Aksi halde main fonksiyonu olmayan bir C veya C++ programına şu eklenir: <code>int main(void) { test code return 0; }</code>.
* Diğer dillerde test kodu programın sonuna eklenir.
* JavaScript ve TypeScript\'te <code>request(</code> çağıran test kodu, programın başlattığı HTTP sunucusunu test eder, örneğin <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (CodeLab runner gerekir).

Testin ayrıca bir girdisi de olabilir. Öğrenciler gizli olmayan testlerin test kodunu görür.';
$string['testcoden'] = 'Test {no}: test kodu';
$string['testexpected'] = 'Beklenen çıktı';
$string['testfailed'] = 'Test {$a}: başarısız';
$string['testfunction'] = 'Fonksiyon';
$string['testgot'] = 'Çıktı';
$string['testhidden'] = 'Öğrencilerden gizli';
$string['testinputn'] = 'Test {no}: girdi';
$string['testoutexpected'] = 'Çıktı dosyasının beklenen içeriği';
$string['testoutfile'] = 'Çıktı dosyası';
$string['testoutfile_help'] = 'Programın yazması gereken dosyanın adı, örneğin <code>results.csv</code>. Hem çıktı hem de dosyanın içeriği beklendiği gibiyse test geçer; ikisi aynı biçimde karşılaştırılır. Çözümden alınması için içeriği boş bırakın. CodeLab runner gerektirir.';
$string['testpartial'] = 'Test {$a->number}: %{$a->percent} doğru';
$string['testpassed'] = 'Test {$a}: geçti';
$string['testresult'] = 'Beklenen sonuç';
$string['tests'] = 'Testler';
$string['tests_desc'] = 'Her test programa bir girdi verir ve çıktısını beklenen çıktıyla karşılaştırır. Çözümden alınması için beklenen çıktıyı boş bırakın. Test yoksa yanıtları öğretmen değerlendirir.';
$string['testsetupn'] = 'Bu testin verileri (SQL)';
$string['testsetupn_help'] = 'Yanıttan önceki gizli koddan sonra ve yanıtın kendisinden önce çalışan SQL, örneğin örnek satırlar için INSERT, UPDATE veya DELETE. Her testte farklı verilerle aynı sorgu birkaç veri kümesinde denetlenir; böylece yalnızca beklenen satırları kopyalayan bir yanıt geçmez. Yanıt veritabanını değiştiriyorsa (INSERT, UPDATE, DELETE, CREATE TABLE) SQL: yalnızca test kodunun çıktısını karşılaştır seçeneğini işaretleyin: o zaman test kodu (örneğin SELECT * FROM book ORDER BY id) veritabanının durumunu gösterir ve yalnızca onun çıktısı karşılaştırılır.';
$string['testsof'] = '{$a->total} testten {$a->passed} tanesi geçti';
$string['teststatecheck'] = 'SQL: yalnızca test kodunun çıktısını karşılaştır';
$string['teststdin'] = 'Girdi';
$string['testsummary'] = 'Geçilen testler: {$a->passed} / {$a->total}';
$string['testtime'] = '{$a} sn';
$string['testtimemem'] = '{$a->time} sn, {$a->memory} MB';
$string['testweight'] = 'Ağırlık';
$string['timelimit'] = 'Test başına süre sınırı (sn)';
$string['timelimit_help'] = 'Tek bir testin sürebileceği saniye sayısı: daha uzun süren bir test, çıktısı doğru olsa bile çok yavaş olduğu için başarısız sayılır. Boş: sınır yok. 0.1 ile 30 arasında. Yalnızca CodeLab çalıştırıcısı bir testin ne kadar sürdüğünü bildirir; Jobe üzerinde bu alanın etkisi yoktur ve tek sınır CPU süre sınırıdır. Süre sunucuda ölçülür ve dilin başlama süresini de içerir (Java ve C# için yaklaşık 0.3 saniye), bu yüzden iyi bir çözümün süresinin üzerinde pay bırakın.';
$string['tolerance'] = 'Tolerans';
$string['tolerance_help'] = 'Sayılarla karşılaştırma için: iki sayının yine de eşit sayılacağı en büyük fark (mutlak veya büyük sayıya göre görece). 0.001 ile 3.1416 değeri 3.1414 ile, 1000.4 değeri ise 1000 ile eşleşir.';
$string['tooslow'] = 'Çok yavaş: {$a->time} sn, sınır {$a->limit} sn';
$string['webtests_desc'] = 'HTML/CSS/JS: yanıt sayfadır (index.html); sorunun CSS ve JS dosyaları link ve script öğeleriyle alınır ya da sona eklenir. Her test kodu, sayfa üzerinde jsdom\'da çalışan bir JavaScript doğrulamasıdır, örneğin expect($(\'h1\').textContent).toBe(\'Merhaba\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Yardımcılar: $, $$, text, style, click, type, submit, wait, expect. jsdom\'da yerleşim yoktur: boyutlar ve konumlar test edilemez. Çalıştır sayfayı gösterir.';

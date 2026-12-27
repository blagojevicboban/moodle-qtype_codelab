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
 * Strings for component 'qtype_codelab', language 'ja'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'テストをさらに {no} 件追加';
$string['aihints'] = 'AIによる解説';
$string['aihints_help'] = '管理者がTinyMCE用CodeLabのAIエラー解説を有効にしている場合、コンパイラのメッセージやプログラムのエラーの下にボタンが表示され、サイトのAIに解説を求めることができます。AIには修正コードを書かないよう指示されています。このオプションが無効の場合、小テスト内にボタンは表示されません。';
$string['aihints_label'] = '学生がコンパイラのメッセージやエラーの解説をAIに求められるようにする';
$string['answer'] = 'プログラム';
$string['answerlabel'] = 'あなたのプログラム（{$a}）';
$string['assist'] = '入力支援';
$string['badargs'] = '引数は 1 行に 1 つ、最大 16 個、各 256 文字以内です。SQL には引数がありません。';
$string['badlimit'] = '1から{$a}までの整数を入力するか、デフォルト値を使う場合は空欄にしてください。';
$string['badregex'] = '有効な正規表現ではありません。';
$string['badtimelimit'] = '0.1から30までの秒数を入力するか、制限なしにする場合は空欄にしてください。';
$string['badtolerance'] = '0以上の数値を入力してください（例: 0.001）。';
$string['blanks_changed'] = 'プログラムの与えられた部分が元のままではありません。';
$string['blanks_instruction'] = '空いている場所にコードを書いてください。プログラムの残りは与えられたもので、変更できません。';
$string['blanks_misplaced'] = '{{BLANK}} は 1 行に単独で書いてください。「バグを探す」と一緒には使えません。';
$string['blanks_solution'] = '解答は開始コード全体で、{{BLANK}} の場所の行だけが異なる必要があります。';
$string['blanks_unfilled'] = 'プログラムのすべての空いている場所にコードを書いてください。';
$string['bugline'] = 'バグのある行';
$string['bugline_help'] = 'バグがあるテンプレート（バグのあるプログラム）の行番号です。1 から数えます。学生はテンプレートの行からこの行を選びます。';
$string['bugsafe'] = 'バグではない行';
$string['bugsafe_help'] = 'テンプレートの中で確実にバグではない行(例: 1-3, 7)。学習者にはロックされた状態で表示され、変更できないため、疑う行が減ります。バグのある行は編集可能のままです。何もロックしない場合は空欄にしてください。';
$string['bugsafebug'] = '{$a} 行目はバグのある行です。ロックできません。';
$string['bulkcheck'] = 'CodeLabの解答例を一括確認';
$string['bulkcheck_again'] = '再確認';
$string['bulkcheck_bank'] = '問題バンク';
$string['bulkcheck_done'] = '{$a->total} 問を確認しました: {$a->ok} 問が全テスト合格、{$a->problems} 問に要確認あり。';
$string['bulkcheck_finished'] = '完了しました。';
$string['bulkcheck_intro'] = 'このコースの問題バンクにある {$a} 問のCodeLab問題について、それぞれの解答例をJobeサーバー上でテストごとに順番に実行します。テストに失敗した問題、コンパイルできない問題、解答例がない問題が先頭に表示されます。すでに確認済みの解答例の結果はキャッシュから取得されます。';
$string['bulkcheck_none'] = 'このコースの問題バンクにCodeLab問題はありません。';
$string['bulkcheck_progress'] = '{$a->total} 問中 {$a->done} 問目を確認中: {$a->name}';
$string['bulkcheck_result'] = '結果';
$string['bulkcheck_start'] = '確認を開始';
$string['cachedef_orderchecks'] = '1 分あたりの制限のための、順序と出力の最近のチェック時刻';
$string['cachedef_results'] = '提出されたプログラムのテスト結果';
$string['check_compile'] = 'コンパイルエラー';
$string['check_failed'] = '{$a->total} 件中 {$a->passed} 件のテストに合格';
$string['check_jobe'] = 'Jobeで実行できませんでした';
$string['check_nosolution'] = '解答例なし';
$string['check_notests'] = 'テストなし（教師が採点）';
$string['check_ok'] = '全テスト合格（{$a->total} 件）';
$string['checker'] = 'チェックスクリプト';
$string['checker_empty'] = 'チェックスクリプトを書いてください。';
$string['checker_error'] = 'チェックスクリプトが動作しません: {$a}';
$string['checker_help'] = 'テストの入力、プログラムの出力、期待される出力を受け取る関数 <code>check(stdin, actual, expected)</code> です。True または False、0 から 1 までの数値 (テストの得点の割合)、または数値と学生へのメッセージを返します。スクリプトは学生のプログラムの後にサーバーで実行され、すべてのテストを合わせて最大 5 秒です。学生にスクリプトは表示されず、非表示でないテストのメッセージだけが表示されます。スクリプトが失敗した場合は、教師が解答を採点します。';
$string['checker_language'] = 'SQL と HTML の問題ではチェックスクリプトを使用できません。';
$string['checker_limit'] = '1 分間の出力チェックが多すぎます。少し待ってからもう一度お試しください。';
$string['checker_noresult'] = 'スクリプトは結果を返さずに終了しました。';
$string['checker_unavailable'] = '現在、出力をチェックできませんでした。しばらくしてからもう一度お試しください。評点には影響しません。';
$string['checkerlang'] = 'チェックスクリプトの言語';
$string['checkfailed'] = 'サーバー（Jobe）でプログラムを確認できなかったため、この試行はカウントされません。しばらくしてからもう一度「チェック」を押してください。';
$string['checkorder'] = '順序を確認';
$string['classanalysis'] = '分析';
$string['classanswers'] = '解答';
$string['classempty'] = 'まだ解答はありません。';
$string['classemptyoutput'] = '（出力なし）';
$string['classexportcsv'] = 'CSVエクスポート';
$string['classgrades'] = '評点（パーセント）';
$string['classhidenames'] = '氏名を隠す';
$string['classmessages'] = '頻出のコンパイラメッセージ';
$string['classnotgraded'] = '未採点';
$string['classother'] = 'この問題の別バージョンに対する {$a} 件の解答は分析対象外です。';
$string['classpending'] = 'さらに {$a} 件の解答を確認中です。まもなく分析結果に反映されます。';
$string['classshownames'] = '氏名を表示';
$string['classsimilar'] = '類似した提出';
$string['classsimilarnote'] = 'コード構造に基づいてローカルで比較しています（変数名、空白、コメント、初期コードは無視されます）。判断する前に実際の解答を確認してください。';
$string['classsimilarpart'] = '1 つ目の {$a->a} 行と 2 つ目の {$a->b} 行 ({$a->percent} %)';
$string['classstudent'] = '学生 {$a}';
$string['classsummary'] = '解答数: {$a->answers} · コンパイルエラー: {$a->compile} · テスト実行時エラー: {$a->runtime} · 時間またはメモリ制限超過: {$a->timelimit}';
$string['classtest'] = 'テスト {$a->n}: {$a->total} 人中 {$a->passed} 人合格';
$string['classtesthidden'] = 'テスト {$a->n}（非公開）: {$a->total} 人中 {$a->passed} 人合格';
$string['classunchecked'] = '{$a} 件の解答はサーバーで確認できませんでした。';
$string['classwork'] = 'クラスの提出状況';
$string['classwrong'] = 'よくある誤った出力:';
$string['codeheader'] = 'コード';
$string['collapseall'] = 'すべて折りたたむ';
$string['compare'] = '出力の比較方法';
$string['compare_help'] = 'プログラムの出力と各テストの期待される出力を比較する方法を指定します。

* **完全一致**: すべての文字を厳密に比較します。
* **末尾の空白を無視**: 各行末の空白と末尾の空行を無視します。
* **行の順序を問わない**: 上記と同様ですが、行の順番は問いません（ORDER BYのないSQLクエリ向け）。
* **許容誤差付きの数値比較**: 出力を単語ごとに比較し、2つの数値の差が許容誤差以下（絶対誤差または大きい方の値に対する相対誤差）であれば等しいとみなします。単語間の空白や改行は無視されます。
* **正規表現**: 各テストの期待される出力を正規表現（PCRE）として扱い、出力全体と一致する必要があります（例: <code>Sum: [0-9]+</code>）。期待される出力が空欄の場合は、解答例の出力のみに一致するパターンが自動生成されます。
* **チェックスクリプト**: 自作のスクリプトが出力の正しさを判定します。正しい出力が複数ある課題や部分点に使います。';
$string['comparison_checker'] = 'チェックスクリプト';
$string['comparison_exact'] = '完全一致';
$string['comparison_numbers'] = '許容誤差付きの数値比較';
$string['comparison_regex'] = '正規表現';
$string['comparison_spaces'] = '末尾の空白を無視';
$string['comparison_unordered'] = '行の順序を問わない（SQLの行）';
$string['compileerror'] = 'プログラムをコンパイルできません:';
$string['cputime'] = 'CPU時間制限（秒）';
$string['cputime_help'] = '解答の採点時に1回のテスト実行で使用できる最大CPU時間です。空欄の場合はCodeLabエディタプラグインの設定値（変更されていなければ5秒）が使われます。上限は {$a} 秒（管理者が設定）です。解答中の「実行」や「テストを実行」ではサイトの設定値が使われます。';
$string['distractors'] = 'ダミー行';
$string['distractors_help'] = '解答例の行に混ぜて提示する、解答には不要な行を1行ずつ入力します（例: 誤った条件式や不要な処理など）。学生がこれらを使用するとテストに合格しません。';
$string['expandall'] = 'すべて展開';
$string['failed'] = '不合格';
$string['findbug'] = 'バグを見つける';
$string['findbug_help'] = 'テンプレートはバグが 1 つあるプログラムで、解答は正しいプログラムです。学生はバグのある行を選び、プログラムを修正します。得点の半分は正しい行に、残りの半分はテストに合格する修正に与えられます。テストは 2 つのプログラムを区別できなければなりません。';
$string['findbug_instruction'] = 'このプログラムにはバグが 1 つあります。バグのある行を選び、下のエディタでプログラムを修正してください。';
$string['findbug_label'] = '学生はバグのある行を見つけて修正する';
$string['findbug_legend'] = 'バグのある行';
$string['findbug_line'] = '{$a} 行目';
$string['findbug_lineright'] = 'バグのある行を見つけました。';
$string['findbug_linewrong'] = 'バグは {$a} 行目にあります。';
$string['findbug_noline'] = 'バグのある行を選んでください。';
$string['findbugbadline'] = 'テンプレートの行を 1 から {$a} の範囲で入力してください。';
$string['findbugbadlinesuggest'] = 'バグのある行を入力してください。テンプレートと解答は次の行で異なります: {$a}。';
$string['findbugnosolution'] = '「バグを見つける」問題には、解答として正しいプログラムが必要です。';
$string['findbugnotemplate'] = '「バグを見つける」問題には、テンプレート（バグのあるプログラム）が必要です。';
$string['findbugnotests'] = '「バグを見つける」問題には、少なくとも 1 つのテストが必要です。';
$string['gaps'] = '穴埋め箇所の数';
$string['gaps_help'] = 'パーソンズ問題の行の中で穴埋めとして隠す式の数です（0にすると並べ替えのみ）。学生は行を並べ替えながら空欄を埋めます。';
$string['gaps_none'] = '0（並べ替えのみ）';
$string['generator'] = '入力ジェネレーター (Python)';
$string['generator_help'] = '課題のランダムな入力を 1 つ出力する数行の Python。ランダム入力でチェックは、毎回別のシードで 20 回実行し、各入力で模範解答を実行して失敗した入力を表示します。ジェネレーターは保存されません。';
$string['hiddensummary'] = '非公開テストの合格数: {$a->total} 件中 {$a->passed} 件';
$string['history'] = '記述の履歴';
$string['history_help'] = '解答中、コードのスナップショットが受験と一緒に保存されます: コードが変わると 25 秒ごと、一度に 50 文字を超えて挿入されたときはすぐ、実行とチェックのたびに。レビューでは、小テストのレポートを見られる教師が大きな挿入に印の付いたタイムラインを見られます。学生には記録されることが知らされます。';
$string['history_label'] = '解答の書き方を記録する (レビューのタイムライン用)';
$string['historychecks'] = 'チェック';
$string['historycode'] = '選んだスナップショットのコード';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = '使用したクイックフィックス';
$string['historyinsert'] = '一度に {$a} 文字を挿入';
$string['historyminutes'] = '最初から最後のスナップショットまでの分';
$string['historynotice'] = 'この解答の書き方 (コードのスナップショット) は教師のために受験と一緒に保存されます。';
$string['historypasted'] = '一度に挿入された解答の割合';
$string['historypastes'] = '大きな挿入';
$string['historypos'] = 'スナップショット {$a->number} / {$a->total}、最初から {$a->time}';
$string['historyruns'] = '実行';
$string['historysetting'] = '記述の履歴';
$string['historysetting_desc'] = 'このオプションが有効な問題で解答の書き方を記録します。オフ: このサイトでは何も記録しません。';
$string['historyslider'] = 'スナップショット';
$string['historytitle'] = '解答の書き方 (スナップショット {$a} 件)';
$string['historywarning'] = 'この解答の半分以上が一度に挿入されました。';
$string['httpneedsrunner'] = 'HTTP サーバーのテスト（request）ができるのは、この言語のプログラムが CodeLab runner で採点される場合だけです。';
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
$string['lang_web'] = 'HTML / CSS / JS (アサーション)';
$string['language'] = 'プログラミング言語';
$string['lockframe'] = '前後のコードを表示する';
$string['lockframe_help'] = 'オフ（既定）：解答の前後のコードは非表示で、プログラムの実行時に追加されます。オン：学生が書く場所の前後に、ロックされた行として表示されます。読むことはできますが変更はできず、解答として保存されるのは学生自身の行だけです。SQL、パーソンズ問題、バグを見つける、ファイル付きの問題には使えません。';
$string['lockframe_label'] = '学生に前後のコードをロックして表示する';
$string['lockframe_locked'] = 'プログラムのこの部分はロックされています。';
$string['maxcputime'] = '1問あたりの最大CPU時間';
$string['maxcputime_desc'] = '問題からJobeに要求できる1回あたりのCPU時間の上限（秒）です。';
$string['maxmemory'] = '1問あたりの最大メモリ量';
$string['maxmemory_desc'] = '問題からJobeに要求できる1回あたりのメモリ量の上限（MB）です。';
$string['memorylimit'] = 'メモリ制限（MB）';
$string['memorylimit_help'] = '解答の採点時に1回のテスト実行で使用できる最大メモリ量です。空欄の場合はJobeサーバーのデフォルト値が使われます。上限は {$a} MB（管理者が設定）です。起動により多くのメモリを必要とする言語（JavaScriptは1000 MB必要）には必要な量が割り当てられます。CodeLab runnerではJava、C#、JavaScriptにこの制限は適用されず、常に256 MBのヒープが割り当てられます。';
$string['noanswer'] = '先にプログラムを入力してください。';
$string['noassist'] = 'コード補完とヒントを無効にする（テスト用）';
$string['noexpected'] = '期待される出力を入力するか、出力を計算するための解答例を入力してください。';
$string['nopaste'] = '貼り付け';
$string['nopaste_help'] = '受講者はエディタにテキストを貼り付けたりドロップしたりできないため、プログラムを自分で入力する必要があります。入力、元に戻す、エディタ内での行の移動は引き続き使えます。テスト中に他のページからコピーすることを抑止しますが、確実な対策ではありません。ブラウザでスクリプトを無効にすれば貼り付けられるため、クラス分析の類似度レポートと併用してください。';
$string['nopaste_label'] = 'エディタへのテキストの貼り付けとドロップをブロックする';
$string['nopastenotice'] = 'この問題では貼り付けが無効です。プログラムを入力してください。';
$string['notes_line'] = '行';
$string['notes_remove'] = '削除';
$string['notes_save'] = 'メモを保存';
$string['notes_text'] = 'メモ(空にすると削除)';
$string['notes_title'] = '解答の行の下にある教員のメモ';
$string['noteslimit'] = 'この解答のメモが多すぎます。';
$string['ordercheck'] = '順序の確認';
$string['ordercheck_help'] = '学生は「順序を確認」を押して、正しい位置にある行の数を確認できます（どの行が正しいかは表示されません）。学生の並べた行と解答例の行との最長共通部分列に含まれる行（Pythonではインデントも一致）が正しい位置とみなされます。空白は無視され、ダミー行が正しい位置になることはありません。「順序に応じた部分点あり」を選ぶと、テストに不合格でも正しい位置の行に応じて最大半分の得点が与えられます。満点を得るにはテストに合格する必要があります。';
$string['ordercheck_off'] = 'なし';
$string['ordercheck_on'] = 'あり';
$string['ordercheck_partial'] = 'あり（順序に応じた部分点あり）';
$string['ordercheckfailed'] = '順序を確認できませんでした。';
$string['orderchecklimit'] = '1分間の順序チェックの回数が多すぎます。しばらく待ってからもう一度お試しください。';
$string['orderresult'] = '正しい位置にある行: {$a->total} 行中 {$a->placed} 行';
$string['outfilemissing'] = 'プログラムはファイル {$a} を書き出しませんでした。';
$string['outfilename'] = 'ファイル {$a}';
$string['outfileneedsrunner'] = '出力ファイルを確認できるのは、この言語のプログラムが CodeLab runner で採点される場合だけです（SQL と HTML は対象外）。';
$string['params'] = 'パラメータ';
$string['params_badline'] = '{$a} 行目が正しくありません。例: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'バリアントごとに計算するには、期待される出力を空のままにしてください。';
$string['params_count'] = 'バリアントの数';
$string['params_help'] = '学生ごとに異なる値を与えます。1行に1つのパラメータを書き、問題文、コード、テストに {{k}} を入れてください。範囲、値の一覧、または組になる値: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80。期待される出力は空のままにしてください。解答がバリアントごとに計算します。';
$string['params_newvalues'] = '新しい値';
$string['params_nooutput'] = '期待される出力を計算できなかったため、問題は保存されていません。{$a}';
$string['params_regrade'] = '問題の新しいバージョンには、この受験の値を持つバリアントがありません。';
$string['params_toomany'] = '{$a->variants} 個のバリアントと {$a->tests} 個のテストで、解答の実行は {$a->runs} 回になります。上限は {$a->max} 回です。バリアントまたはテストを減らしてください。';
$string['params_undeclared'] = '次の印はパラメータではないため、そのまま残ります:';
$string['params_unused'] = '問題で使われていません: {$a}';
$string['params_variant'] = 'バリアント {$a->number} ({$a->values})';
$string['parsons'] = 'パーソンズ問題';
$string['parsons_help'] = '学生はプログラムを自分で書く代わりに、シャッフルされた解答例の行（およびダミー行）を正しい順序に並べ替えます（Pythonでは適切なインデントも設定します）。組み立てたプログラムは通常通りテストで採点されます。';
$string['parsons_label'] = '解答例の行を正しい順序に並べ替えて解答する';
$string['parsonsadd'] = 'プログラムに追加: {$a}';
$string['parsonsanswer'] = 'あなたのプログラム';
$string['parsonsdown'] = '下に移動';
$string['parsonsgap'] = '{$a} 行目の空欄';
$string['parsonshint'] = '行を正しい順序でプログラム欄にドラッグするか、クリックして末尾に追加してください。不要な行が含まれている場合があります。';
$string['parsonsindent'] = 'インデントを増やす';
$string['parsonsnosolution'] = 'パーソンズ問題には解答例が必要です。学生は解答例の行を並べ替えて解答します。';
$string['parsonsoutdent'] = 'インデントを減らす';
$string['parsonspool'] = '選択肢の行';
$string['parsonsprogram'] = '並べ替えた行から作られたプログラム（実行、ステップ実行、テストで使用されます）:';
$string['parsonsremove'] = '選択肢に戻す';
$string['parsonsup'] = '上に移動';
$string['partial'] = '一部正解: {$a}%';
$string['passed'] = '合格';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = '学生がコードエディタでプログラムを作成します。テストが設定されている場合、各テストの入力を使ってJobeサーバー上でプログラムが実行され、正しい出力が得られたテストの割合で採点されます。テストがない場合は教師が採点します。';
$string['pluginnameadding'] = 'CodeLab問題の追加';
$string['pluginnameediting'] = 'CodeLab問題の編集';
$string['pluginnamesummary'] = '学生がC、C++、Python、Java、C#などでプログラムを作成します。';
$string['predict'] = '出力を予想する';
$string['predict_empty'] = 'すべての入力に対して出力を書いてください。';
$string['predict_help'] = '開始コードがプログラムです。学生はそれを読み、各テストの入力に対して何が出力されるかを書きます。終了するまで実行できません。各テストは重みに応じて採点され、非表示のテストも含めてすべて表示されます。期待される出力を空にすると、プログラムから取得されます。正解が表示されるレビューでは、学生はプログラムを実行し、ステップ実行できます。';
$string['predict_instruction'] = 'プログラムを読み、出力される内容を書いてください。';
$string['predict_label'] = '学生がプログラムを読み、その出力を書く';
$string['predict_language'] = '「出力を予想する」は SQL と HTML/CSS/JS の問題には使えません。';
$string['predict_nooutput'] = 'プログラムから出力を取得できませんでした。プログラムと入力を確認するか、期待される出力を自分で書いてください。';
$string['predict_noprogram'] = '開始コードにプログラムを書いてください。';
$string['predict_output'] = 'プログラムの出力';
$string['predict_step'] = 'プログラムを実行するか、ステップ実行して、出力に至る流れを確認してください。';
$string['predict_summary'] = '正しい出力: {$a->total} 件中 {$a->passed} 件';
$string['predict_yours'] = 'あなたの出力';
$string['prefix'] = '前方コード';
$string['prefix_help'] = '実行時に学生のプログラムの前に追加されるコードです（例: #include行やクラスの宣言開始など）。学生のエディタには表示されません。';
$string['privacy:metadata:history'] = '解答の書き方 (時刻付きのコードのスナップショット) は問題エンジンにより受験と一緒に保存され、受験と一緒にエクスポート・削除されます。';
$string['privacy:metadata:jobe'] = '解答は問題のテストを実行するため、管理者が設定したJobeサーバーに送信されます。解答自体は問題エンジンによって保存されます。';
$string['privacy:metadata:jobe:code'] = '学生が作成したプログラム';
$string['privacy:metadata:jobe:stdin'] = 'テストの入力データ';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = '解答中にPythonをブラウザ内で実行する際（実行およびステップ実行）、学生のブラウザは管理者が設定したアドレス（デフォルトはjsDelivr CDN）からPyodide（Pythonインタプリタ）を読み込みます。解答や入力データは送信されません。';
$string['privacy:metadata:pyodide:ipaddress'] = '通常のダウンロードと同様に、学生のブラウザのIPアドレス';
$string['privacy:metadata:runner'] = '管理者がCodeLab runner（自前またはホステッド）を設定している場合、問題のテスト実行のため（SQLは常時、他の言語は実行・採点用サーバーとして設定されている場合）に解答が送信されます。また、解答中の「実行」では学生が入力しながらプログラムが実行されます。runnerは実行中のみプログラムを保持します。解答自体は問題エンジンによって保存されます。';
$string['privacy:metadata:runner:code'] = '学生が作成したプログラム';
$string['privacy:metadata:runner:stdin'] = 'テストの入力データ、または学生が入力したデータ';
$string['privacy:metadata:runner:userid'] = '各ユーザーが同時に実行できるプログラム数を制限するため、解答中の「実行」用の署名付きトークンに含まれる学生ID';
$string['randomallok'] = '模範解答は {$a} 件すべての入力でエラーなく実行されました。';
$string['randomfailed'] = '模範解答は {$a} 件の入力で失敗しました (赤)。';
$string['randomgeneratorfailed'] = 'ジェネレーターが失敗しました: {$a}';
$string['randomnogenerator'] = 'まず Python で入力ジェネレーターを書いてください (上の詳細フィールド)。';
$string['rowsextra'] = '余分な行 ({$a})';
$string['rowsmissing'] = '足りない行 ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'テストを実行';
$string['sandboxfailed'] = 'サーバー（Jobe）でプログラムを確認できませんでした。教師が採点します。';
$string['savefailing'] = '解答例がテストに失敗しても保存する';
$string['showtests'] = '解答中のテスト実行';
$string['showtests_desc'] = '提出前に学生が非公開以外のテストを実行できるようにする';
$string['solution'] = '解答例';
$string['solution_help'] = '教師が用意する模範プログラムです。問題を保存する際、期待される出力が空欄のテストはこのプログラムを実行して自動で埋められます。レビュー時には学生に正解として表示されます。';
$string['solutioncheck'] = '解答例の確認';
$string['solutioncheck_help'] = '問題の保存時、期待される出力が設定されているすべてのテストの入力を使ってJobe上で解答例を実行し、全テストに合格した場合のみ保存されます。テストを作成中などでそのまま保存したい場合はこのチェックボックスをオンにしてください。Jobeに接続できない場合は確認なしで保存されます。';
$string['solutionfails'] = '解答例はこのテストに失敗しました。出力: {$a}';
$string['solutionis'] = '解答例:';
$string['solutionnocompile'] = '解答例をコンパイルできません: {$a}';
$string['suffix'] = '後方コード';
$string['suffix_help'] = '実行時に学生のプログラムの後ろに追加されるコードです（例: 学生の関数を呼び出すmain関数やクラスの閉じ括弧など）。学生のエディタには表示されません。';
$string['suggestadd'] = '選んだものをテストに追加';
$string['suggestadded'] = '{$a} 件のテストを追加しました (非表示、重み 1)。残すには問題を保存してください。';
$string['suggestai'] = '境界ケースを提案 (AI)';
$string['suggestfailed'] = 'AI に問い合わせできませんでした: {$a}';
$string['suggesting'] = '入力で模範解答を実行しています…';
$string['suggestinput'] = '入力';
$string['suggestnoai'] = 'ここではサイトの AI を使えません。';
$string['suggestnone'] = 'AI は使える入力を返しませんでした。';
$string['suggestnoroom'] = '空のテストが足りません: 下でさらに {$a} 件追加してから、もう一度追加してください。';
$string['suggestnosolution'] = 'まず模範解答を書いてください。';
$string['suggestoutput'] = '模範解答の出力';
$string['suggestpolicy'] = '使うにはサイトの AI ポリシーに同意してください。';
$string['suggestrandom'] = 'ランダム入力でチェック';
$string['suggestrunfailed'] = 'この入力で模範解答が失敗しました:';
$string['template'] = '初期コード';
$string['template_help'] = 'エディタに最初から表示されるコードです。空欄でも構いません。穴埋めにするには、プログラム全体を書き、学生が書く場所に {{BLANK}} を 1 行に単独で置きます。残りは学生にはロックされます。';
$string['test'] = 'テスト';
$string['testarguments'] = '引数';
$string['testcalln'] = 'テスト {no}: 関数呼び出し';
$string['testcalln_help'] = '解答の関数、その引数、期待する結果を、問題の言語の書き方で入力します。これらから 1 つの検証（<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>）を持つテストコードが入力され、編集もできます。この 3 つの欄は保存されません。Java, C# (<code>AssertEq</code>…), JavaScript と TypeScript のテストコードでは <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code> が使えます。<code>assertEq</code> は配列とオブジェクトを値で比較します。';
$string['testcode'] = 'テストコード';
$string['testcode_help'] = 'このテストで実行するコードです（例: 学生が書く関数の呼び出し <code>printf("%d\\n", sum(2, 3));</code> や <code>print(sum(2, 3))</code>）。空欄でも構いません。

* 後方コードに <code>{{TEST}}</code> というマーカーが含まれている場合（例: 教師が書いたmain関数内）、テストコードがその位置に挿入されます。
* それ以外の場合、main関数のないC/C++プログラムには <code>int main(void) { テストコード return 0; }</code> が自動で追加されます。
* その他の言語では、テストコードがプログラムの末尾に追加されます。
* JavaScript と TypeScript では、<code>request(</code> を呼び出すテストコードは、プログラムが起動する HTTP サーバーをテストします（例: <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code>、CodeLab runner が必要です）。

テストには入力データを設定することもできます。非公開でないテストのテストコードは学生にも表示されます。';
$string['testcoden'] = 'テスト {no}: テストコード';
$string['testexpected'] = '期待される出力';
$string['testfailed'] = 'テスト {$a}: 不合格';
$string['testfunction'] = '関数';
$string['testgot'] = '出力';
$string['testhidden'] = '学生に非公開';
$string['testinputn'] = 'テスト {no}: 入力';
$string['testoutexpected'] = '出力ファイルの期待される内容';
$string['testoutfile'] = '出力ファイル';
$string['testoutfile_help'] = 'プログラムが書き出すべきファイルの名前です（例：<code>results.csv</code>）。出力とこのファイルの内容の両方が期待どおりならテストは合格です。どちらも同じ方法で比較します。内容を空にすると解答例から取得します。CodeLab runner が必要です。';
$string['testpartial'] = 'テスト {$a->number}: {$a->percent}% 正解';
$string['testpassed'] = 'テスト {$a}: 合格';
$string['testresult'] = '期待する結果';
$string['tests'] = 'テスト';
$string['tests_desc'] = '各テストはプログラムに入力を与え、その出力を期待される出力と比較します。期待される出力を空欄にすると、解答例の実行結果が使われます。テストがない場合は教師が解答を採点します。';
$string['testsetupn'] = 'このテストのデータ (SQL)';
$string['testsetupn_help'] = '解答の前の隠しコードの後、解答の前に実行される SQL です (例: サンプル行の INSERT、UPDATE、DELETE)。テストごとに違うデータを使うと同じクエリを複数のデータで確かめられるので、期待される行を写しただけの解答は通りません。解答がデータベースを変える場合 (INSERT、UPDATE、DELETE、CREATE TABLE) は「SQL: テストコードの出力だけを比べる」をオンにしてください。テストコード (例: SELECT * FROM book ORDER BY id) がデータベースの状態を表示し、その出力だけが比べられます。';
$string['testsof'] = '{$a->total} 件中 {$a->passed} 件のテストに合格';
$string['teststatecheck'] = 'SQL: テストコードの出力だけを比べる';
$string['teststdin'] = '入力';
$string['testsummary'] = '合格したテスト: {$a->total} 件中 {$a->passed} 件';
$string['testtime'] = '{$a} 秒';
$string['testtimemem'] = '{$a->time} 秒, {$a->memory} MB';
$string['testweight'] = '配点重み';
$string['timelimit'] = 'テストごとの実行時間制限（秒）';
$string['timelimit_help'] = '1つのテストに許容される実行時間（秒）です。これを超過すると、出力が正しくても時間切れで不合格になります。空欄で制限なし（0.1〜30秒）。実行時間を計測して報告するのはCodeLab runnerのみです。Jobeではこの項目は無効で、CPU時間制限のみが適用されます。時間はサーバー側で計測され言語の起動時間（JavaとC#では約0.3秒）も含まれるため、正しい解答の実行時間より余裕を持たせてください。';
$string['tolerance'] = '許容誤差';
$string['tolerance_help'] = '数値比較において等しいとみなす2つの数値の最大差（絶対誤差、または大きい方の数値に対する相対誤差）です。0.001の場合、3.1416と3.1414、1000.4と1000がそれぞれ一致とみなされます。';
$string['tooslow'] = '実行時間超過: {$a->time} 秒（制限: {$a->limit} 秒）';
$string['webtests_desc'] = 'HTML/CSS/JS: 解答はページ (index.html) です。問題の CSS と JS ファイルは link 要素と script 要素で読み込まれるか、最後に追加されます。各テストコードは jsdom 上のページで実行される JavaScript のアサーションです。例: expect($(\'h1\').textContent).toBe(\'こんにちは\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\')。ヘルパー: $, $$, text, style, click, type, submit, wait, expect。jsdom にはレイアウトがないため、サイズと位置はテストできません。実行するとページが表示されます。';

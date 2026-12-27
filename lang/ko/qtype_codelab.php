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
 * Strings for component 'qtype_codelab', language 'ko'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = '테스트 {no}개 추가';
$string['aihints'] = 'AI 설명';
$string['aihints_help'] = '관리자가 TinyMCE용 CodeLab의 오류 AI 설명 기능을 켠 경우, 학생은 컴파일러 메시지나 프로그램 오류 아래에 표시되는 버튼을 눌러 사이트의 AI에게 설명을 요청할 수 있습니다. AI는 수정된 코드를 작성하지 않도록 지시받습니다. 이 옵션을 선택하지 않으면 퀴즈에 해당 버튼이 표시되지 않습니다.';
$string['aihints_label'] = '학생이 AI에게 컴파일러 메시지나 오류 설명을 요청할 수 있음';
$string['answer'] = '프로그램';
$string['answerlabel'] = '내 프로그램 ({$a})';
$string['assist'] = '입력 보조';
$string['badargs'] = '인수는 한 줄에 하나씩 최대 16개, 각각 최대 256자입니다. SQL에는 인수가 없습니다.';
$string['badlimit'] = '1에서 {$a} 사이의 정수를 입력하거나, 기본값을 사용하려면 비워 두세요.';
$string['badregex'] = '올바른 정규 표현식이 아닙니다.';
$string['badtimelimit'] = '0.1에서 30 사이의 초 단위 숫자를 입력하거나, 제한 없이 사용하려면 비워 두세요.';
$string['badtolerance'] = '0 이상의 숫자를 입력하세요(예: 0.001).';
$string['blanks_changed'] = '프로그램의 주어진 부분이 원래와 다릅니다.';
$string['blanks_instruction'] = '빈 곳에 코드를 작성하세요. 프로그램의 나머지는 주어진 것이며 바꿀 수 없습니다.';
$string['blanks_misplaced'] = '{{BLANK}}는 한 줄에 단독으로 쓰세요. 버그 찾기와 함께 사용할 수 없습니다.';
$string['blanks_solution'] = '풀이는 시작 코드 전체여야 하며 {{BLANK}} 위치의 줄만 달라야 합니다.';
$string['blanks_unfilled'] = '프로그램의 모든 빈 곳에 코드를 작성하세요.';
$string['bugline'] = '버그가 있는 줄';
$string['bugline_help'] = '버그가 있는 템플릿(버그가 있는 프로그램)의 줄 번호이며 1부터 셉니다. 학생은 템플릿의 줄 중에서 이 줄을 고릅니다.';
$string['bugsafe'] = '버그가 아닌 줄';
$string['bugsafe_help'] = '템플릿에서 확실히 버그가 아닌 줄(예: 1-3, 7). 학생에게는 잠긴 상태로 보이며 변경할 수 없으므로 의심할 줄이 줄어듭니다. 버그가 있는 줄은 그대로 열려 있습니다. 아무것도 잠그지 않으려면 비워 두세요.';
$string['bugsafebug'] = '{$a}번 줄은 버그가 있는 줄이므로 잠글 수 없습니다.';
$string['bulkcheck'] = 'CodeLab 모범 답안 검사';
$string['bulkcheck_again'] = '다시 검사';
$string['bulkcheck_bank'] = '문제 은행';
$string['bulkcheck_done'] = '총 {$a->total}개 문제 검사 완료: {$a->ok}개 모두 통과, {$a->problems}개 확인 필요.';
$string['bulkcheck_finished'] = '완료되었습니다.';
$string['bulkcheck_intro'] = '이 강좌의 문제 은행에 있는 {$a}개의 CodeLab 문제 모범 답안을 Jobe 서버에서 각 문제의 테스트로 하나씩 실행합니다. 실패하거나 컴파일되지 않거나 모범 답안이 없는 문제가 먼저 표시됩니다. 이전에 검사한 답안의 결과는 캐시에서 불러옵니다.';
$string['bulkcheck_none'] = '이 강좌의 문제 은행에 CodeLab 문제가 없습니다.';
$string['bulkcheck_progress'] = '{$a->total}개 중 {$a->done}개 검사 중: {$a->name}';
$string['bulkcheck_result'] = '결과';
$string['bulkcheck_start'] = '검사 시작';
$string['cachedef_orderchecks'] = '분당 제한을 위한 순서 및 출력의 최근 검사 시각';
$string['cachedef_results'] = '제출된 프로그램의 테스트 결과';
$string['check_compile'] = '컴파일되지 않음';
$string['check_failed'] = '테스트 {$a->total}개 중 {$a->passed}개 통과';
$string['check_jobe'] = 'Jobe에서 실행할 수 없음';
$string['check_nosolution'] = '모범 답안 없음';
$string['check_notests'] = '테스트 없음 (교수자 채점)';
$string['check_ok'] = '모든 테스트 통과 ({$a->total}개)';
$string['checker'] = '검사 스크립트';
$string['checker_empty'] = '검사 스크립트를 작성하세요.';
$string['checker_error'] = '검사 스크립트가 작동하지 않습니다: {$a}';
$string['checker_help'] = '테스트의 입력, 프로그램의 출력, 예상 출력을 받는 함수 <code>check(stdin, actual, expected)</code>입니다. True 또는 False, 0에서 1 사이의 숫자(테스트 점수의 비율), 또는 숫자와 학생에게 보일 메시지를 반환합니다. 스크립트는 학생의 프로그램이 끝난 뒤 서버에서 실행되며, 모든 테스트를 합쳐 최대 5초입니다. 학생에게 스크립트는 보이지 않으며, 숨겨지지 않은 테스트의 메시지만 보입니다. 스크립트가 실패하면 교사가 답을 채점합니다.';
$string['checker_language'] = 'SQL 및 HTML 문제에는 검사 스크립트를 사용할 수 없습니다.';
$string['checker_limit'] = '1분 동안 출력 검사가 너무 많습니다. 잠시 기다렸다가 다시 시도하세요.';
$string['checker_noresult'] = '스크립트가 결과 없이 끝났습니다.';
$string['checker_unavailable'] = '지금은 출력을 검사할 수 없습니다. 잠시 후 다시 시도하세요. 성적은 바뀌지 않습니다.';
$string['checkerlang'] = '검사 스크립트의 언어';
$string['checkfailed'] = '서버(Jobe)에서 프로그램을 검사할 수 없었으므로 이번 시도는 반영되지 않습니다. 잠시 후 \'확인\'을 다시 누르세요.';
$string['checkorder'] = '순서 확인';
$string['classanalysis'] = '분석';
$string['classanswers'] = '답안';
$string['classempty'] = '아직 제출된 답안이 없습니다.';
$string['classemptyoutput'] = '(출력 없음)';
$string['classexportcsv'] = 'CSV 내보내기';
$string['classgrades'] = '성적 (백분율)';
$string['classhidenames'] = '이름 숨기기';
$string['classmessages'] = '가장 빈번한 컴파일러 메시지';
$string['classnotgraded'] = '미채점';
$string['classother'] = '문제의 다른 버전에 대한 답안 {$a}개는 분석에서 제외되었습니다.';
$string['classpending'] = '{$a}개의 답안을 추가로 검사 중입니다. 잠시 후 분석에 반영됩니다.';
$string['classshownames'] = '이름 표시';
$string['classsimilar'] = '유사한 제출물';
$string['classsimilarnote'] = '변수 이름, 공백, 주석 및 시작 코드를 제외하고 코드 구조로 로컬 비교한 결과입니다. 판단하기 전에 답안을 직접 확인하세요.';
$string['classsimilarpart'] = '첫 번째의 {$a->a}행과 두 번째의 {$a->b}행 ({$a->percent} %)';
$string['classstudent'] = '학생 {$a}';
$string['classsummary'] = '답안: {$a->answers} · 컴파일 실패: {$a->compile} · 테스트 중 오류: {$a->runtime} · 시간 또는 메모리 제한 초과: {$a->timelimit}';
$string['classtest'] = '테스트 {$a->n}: {$a->total}명 중 {$a->passed}명 통과';
$string['classtesthidden'] = '테스트 {$a->n} (숨김): {$a->total}명 중 {$a->passed}명 통과';
$string['classunchecked'] = '{$a}개의 답안을 서버에서 검사할 수 없었습니다.';
$string['classwork'] = '학급 과제';
$string['classwrong'] = '자주 나오는 오답 출력:';
$string['codeheader'] = '코드';
$string['collapseall'] = '모두 접기';
$string['compare'] = '출력 비교 방식';
$string['compare_help'] = '프로그램의 출력을 각 테스트의 예상 출력과 비교하는 방법입니다.

* **정확히 일치**: 모든 문자가 정확히 일치해야 합니다.
* **줄 끝 공백 무시**: 각 줄 끝의 공백과 출력 끝의 빈 줄은 무시합니다.
* **줄 순서 무관**: 위와 동일하지만, ORDER BY가 없는 SQL 쿼리 등을 위해 줄의 순서를 따지지 않습니다.
* **오차 범위 내 숫자 비교**: 출력을 단어 단위로 비교하며, 두 숫자의 차이가 허용 오차(절대 오차 또는 큰 수에 대한 상대 오차) 이하이면 같은 것으로 봅니다. 단어 사이의 공백과 줄바꿈은 무시합니다.
* **정규 표현식**: 각 테스트의 예상 출력을 전체 출력과 일치해야 하는 정규 표현식(PCRE)으로 해석합니다(예: <code>Sum: [0-9]+</code>). 비어 있는 예상 출력은 모범 답안의 출력과만 일치하는 패턴으로 자동 채워집니다.
* **검사 스크립트**: 직접 작성한 스크립트가 출력이 얼마나 맞는지 판정합니다. 정답 출력이 여러 개인 과제와 부분 점수에 사용합니다.';
$string['comparison_checker'] = '검사 스크립트';
$string['comparison_exact'] = '정확히 일치';
$string['comparison_numbers'] = '오차 범위 내 숫자 비교';
$string['comparison_regex'] = '정규 표현식';
$string['comparison_spaces'] = '줄 끝 공백 무시';
$string['comparison_unordered'] = '줄 순서 무관 (SQL 행)';
$string['compileerror'] = '프로그램이 컴파일되지 않습니다:';
$string['cputime'] = 'CPU 시간 제한 (초)';
$string['cputime_help'] = '답안을 채점할 때 테스트 1회 실행에 허용되는 최대 CPU 시간입니다. 비워 두면 CodeLab 편집기 플러그인의 설정(기본 5초)을 따릅니다. 최대 {$a}초(관리자 설정)입니다. 응시 중 \'실행\' 및 \'테스트 실행\'에는 사이트 설정이 적용됩니다.';
$string['distractors'] = '방해 줄 (오답 보기)';
$string['distractors_help'] = '모범 답안의 줄과 섞여 제시되지만 실제 답안에는 포함되지 않는 줄을 한 줄씩 입력하세요(예: 잘못된 조건이나 불필요한 줄). 이를 사용한 학생은 테스트를 통과하지 못합니다.';
$string['expandall'] = '모두 펼치기';
$string['failed'] = '실패';
$string['findbug'] = '버그 찾기';
$string['findbug_help'] = '템플릿은 버그가 하나 있는 프로그램이고 정답은 올바른 프로그램입니다. 학생은 버그가 있는 줄을 고르고 프로그램을 고칩니다. 점수의 절반은 올바른 줄에, 나머지 절반은 테스트를 통과하는 수정에 줍니다. 테스트는 두 프로그램을 구별해야 합니다.';
$string['findbug_instruction'] = '이 프로그램에는 버그가 하나 있습니다. 버그가 있는 줄을 고른 다음 아래 편집기에서 프로그램을 고치세요.';
$string['findbug_label'] = '학생이 버그가 있는 줄을 찾아 고칩니다';
$string['findbug_legend'] = '버그가 있는 줄';
$string['findbug_line'] = '{$a}번 줄';
$string['findbug_lineright'] = '버그가 있는 줄을 찾았습니다.';
$string['findbug_linewrong'] = '버그는 {$a}번 줄에 있습니다.';
$string['findbug_noline'] = '버그가 있는 줄을 고르세요.';
$string['findbugbadline'] = '템플릿의 줄을 1부터 {$a} 사이에서 입력하세요.';
$string['findbugbadlinesuggest'] = '버그가 있는 줄을 입력하세요. 템플릿과 정답은 다음 줄에서 다릅니다: {$a}.';
$string['findbugnosolution'] = '‘버그 찾기’ 문제에는 정답으로 올바른 프로그램이 필요합니다.';
$string['findbugnotemplate'] = '‘버그 찾기’ 문제에는 템플릿(버그가 있는 프로그램)이 필요합니다.';
$string['findbugnotests'] = '‘버그 찾기’ 문제에는 테스트가 하나 이상 필요합니다.';
$string['gaps'] = '빈칸 채우기';
$string['gaps_help'] = 'Parsons 문제의 코드 줄에서 빈칸으로 숨길 식(expression)의 개수입니다(0이면 순서 맞추기만 사용). 학생은 줄을 순서대로 배열하면서 빈칸을 채웁니다.';
$string['gaps_none'] = '0 (순서 맞추기만)';
$string['generator'] = '입력 생성기 (Python)';
$string['generator_help'] = '과제의 무작위 입력 하나를 출력하는 몇 줄의 Python. 무작위 입력으로 확인은 매번 다른 시드로 20번 실행하고, 각 입력에서 모범 답안을 실행하여 실패한 입력을 보여 줍니다. 생성기는 저장되지 않습니다.';
$string['hiddensummary'] = '숨김 테스트 통과: {$a->total}개 중 {$a->passed}개';
$string['history'] = '작성 기록';
$string['history_help'] = '학생이 답하는 동안 코드 스냅숏이 응시와 함께 저장됩니다: 코드가 바뀌면 25초마다, 한 번에 50자 넘게 삽입하면 즉시, 그리고 실행과 확인 때마다. 검토에서 퀴즈 보고서를 볼 수 있는 교사는 큰 삽입이 표시된 타임라인을 봅니다. 학생에게 기록됨을 알립니다.';
$string['history_label'] = '답안 작성 과정 기록 (검토의 타임라인)';
$string['historychecks'] = '확인';
$string['historycode'] = '선택한 스냅숏의 코드';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = '사용한 빠른 수정';
$string['historyinsert'] = '한 번에 {$a}자 삽입';
$string['historyminutes'] = '첫 스냅숏부터 마지막까지의 분';
$string['historynotice'] = '이 답안을 작성하는 과정(코드 스냅숏)은 교사를 위해 응시와 함께 저장됩니다.';
$string['historypasted'] = '한 번에 삽입된 답안 비율';
$string['historypastes'] = '큰 삽입';
$string['historypos'] = '스냅숏 {$a->number} / {$a->total}, 첫 스냅숏 후 {$a->time}';
$string['historyruns'] = '실행';
$string['historysetting'] = '작성 기록';
$string['historysetting_desc'] = '이 옵션이 켜진 문제에서 답안 작성 과정을 기록합니다. 끄면 이 사이트에서는 아무것도 기록하지 않습니다.';
$string['historyslider'] = '스냅숏';
$string['historytitle'] = '답안 작성 과정 (스냅숏 {$a}개)';
$string['historywarning'] = '이 답안의 절반 이상이 한 번에 삽입되었습니다.';
$string['httpneedsrunner'] = 'HTTP 서버 테스트(request)는 이 언어의 프로그램을 CodeLab runner에서 채점할 때만 가능합니다.';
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
$string['lang_web'] = 'HTML / CSS / JS (단언)';
$string['language'] = '프로그래밍 언어';
$string['lockframe'] = '앞뒤 코드 표시';
$string['lockframe_help'] = '꺼짐(기본값): 답 앞뒤의 코드는 숨겨져 있다가 프로그램을 실행할 때 추가됩니다. 켜짐: 학생이 쓰는 위치 앞뒤에 잠긴 줄로 보입니다. 읽을 수는 있지만 수정할 수 없으며, 답으로는 학생 자신의 줄만 저장됩니다. SQL, Parsons 문제, 버그 찾기, 파일이 있는 문제에는 사용할 수 없습니다.';
$string['lockframe_label'] = '학생에게 앞뒤 코드를 잠금 상태로 표시';
$string['lockframe_locked'] = '프로그램의 이 부분은 잠겨 있습니다.';
$string['maxcputime'] = '문제당 최대 CPU 시간';
$string['maxcputime_desc'] = '문제가 Jobe에 요청할 수 있는 1회 실행당 최대 CPU 시간(초)입니다.';
$string['maxmemory'] = '문제당 최대 메모리';
$string['maxmemory_desc'] = '문제가 Jobe에 요청할 수 있는 1회 실행당 최대 메모리(MB)입니다.';
$string['memorylimit'] = '메모리 제한 (MB)';
$string['memorylimit_help'] = '답안을 채점할 때 테스트 1회 실행에 허용되는 최대 메모리입니다. 비워 두면 Jobe 서버의 기본값을 따릅니다. 최대 {$a} MB(관리자 설정)입니다. 시작에 더 많은 메모리가 필요한 언어(JavaScript는 1000 MB 필요)에는 필요한 만큼 할당됩니다. CodeLab runner에서는 이 제한이 Java, C#, JavaScript에 적용되지 않으며 항상 256 MB 힙이 제공됩니다.';
$string['noanswer'] = '먼저 프로그램을 작성하세요.';
$string['noassist'] = '코드 자동 완성 및 힌트 끄기 (시험용)';
$string['noexpected'] = '예상 출력을 입력하거나, 이를 계산할 모범 답안을 입력하세요.';
$string['nopaste'] = '붙여넣기';
$string['nopaste_help'] = '학생은 편집기에 텍스트를 붙여넣거나 끌어다 놓을 수 없으므로 프로그램을 직접 입력해야 합니다. 입력, 실행 취소, 편집기 안에서 줄 이동은 계속 사용할 수 있습니다. 시험 중 다른 페이지에서 복사하는 것을 억제하지만 완전한 방어는 아닙니다. 브라우저에서 스크립트를 끄면 붙여넣을 수 있으므로 클래스 분석의 유사도 보고서와 함께 사용하세요.';
$string['nopaste_label'] = '편집기에 텍스트 붙여넣기 및 끌어다 놓기 차단';
$string['nopastenotice'] = '이 문제에서는 붙여넣기가 꺼져 있습니다. 프로그램을 직접 입력하세요.';
$string['notes_line'] = '줄';
$string['notes_remove'] = '삭제';
$string['notes_save'] = '메모 저장';
$string['notes_text'] = '메모(비우면 삭제됨)';
$string['notes_title'] = '답안 줄 아래의 교사 메모';
$string['noteslimit'] = '이 답안에는 메모가 너무 많습니다.';
$string['ordercheck'] = '순서 확인';
$string['ordercheck_help'] = '학생이 \'순서 확인\'을 눌러 제자리에 있는 줄이 몇 개인지 확인할 수 있습니다(어느 줄인지는 알려주지 않음). 학생의 줄과 모범 답안 줄의 최장 공통 부분 수열에 속하는 줄(Python에서는 들여쓰기도 일치)이 제자리에 있는 것으로 계산되며, 공백은 무시되고 방해 줄은 제자리에 있는 것으로 치지 않습니다. \'부분 점수 부여\'를 선택하면 테스트에 실패해도 제자리에 있는 줄 비율에 따라 최대 절반의 점수를 받을 수 있습니다. 만점은 여전히 테스트로 결정됩니다.';
$string['ordercheck_off'] = '아니요';
$string['ordercheck_on'] = '예';
$string['ordercheck_partial'] = '예, 순서에 대한 부분 점수 부여';
$string['ordercheckfailed'] = '순서를 확인할 수 없었습니다.';
$string['orderchecklimit'] = '1분 동안 순서 확인 횟수가 너무 많습니다. 잠시 기다린 후 다시 시도하세요.';
$string['orderresult'] = '제자리에 있는 줄: {$a->total}개 중 {$a->placed}개';
$string['outfilemissing'] = '프로그램이 {$a} 파일을 쓰지 않았습니다.';
$string['outfilename'] = '{$a} 파일';
$string['outfileneedsrunner'] = '출력 파일은 이 언어의 프로그램을 CodeLab runner에서 채점할 때만 확인할 수 있습니다(SQL과 HTML 제외).';
$string['params'] = '매개변수';
$string['params_badline'] = '{$a}번째 줄이 올바르지 않습니다. 예: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = '변형마다 계산하려면 예상 출력을 비워 두세요.';
$string['params_count'] = '변형 수';
$string['params_help'] = '학생마다 다른 값을 줍니다. 한 줄에 매개변수 하나를 쓰고 문제 본문, 코드, 테스트에 {{k}} 을 넣으세요. 범위, 값 목록 또는 함께 쓰는 값: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. 예상 출력은 비워 두세요. 풀이가 변형마다 계산합니다.';
$string['params_newvalues'] = '새 값';
$string['params_nooutput'] = '예상 출력을 계산할 수 없어 문제가 저장되지 않았습니다. {$a}';
$string['params_regrade'] = '문제의 새 버전에는 이 시도의 값을 가진 변형이 없습니다.';
$string['params_toomany'] = '변형 {$a->variants}개와 테스트 {$a->tests}개는 풀이를 {$a->runs}번 실행하며, 최대 {$a->max}번까지 허용됩니다. 변형이나 테스트를 줄이세요.';
$string['params_undeclared'] = '다음 표시는 매개변수가 아니며 그대로 남습니다:';
$string['params_unused'] = '문제에서 사용되지 않음: {$a}';
$string['params_variant'] = '변형 {$a->number} ({$a->values})';
$string['parsons'] = 'Parsons 문제';
$string['parsons_help'] = '학생이 코드를 직접 작성하는 대신, 섞여 있는 모범 답안 줄과 방해 줄을 올바른 순서대로 배열합니다(Python에서는 올바른 들여쓰기 포함). 완성된 프로그램은 일반 문제와 마찬가지로 테스트로 채점됩니다.';
$string['parsons_label'] = '모범 답안의 줄을 순서대로 배열하여 답안 작성';
$string['parsonsadd'] = '프로그램에 추가: {$a}';
$string['parsonsanswer'] = '내 프로그램';
$string['parsonsdown'] = '아래로 이동';
$string['parsonsgap'] = '{$a}번 줄의 빈칸';
$string['parsonshint'] = '줄을 올바른 순서로 내 프로그램 영역에 끌어다 놓거나, 클릭하여 맨 아래에 추가하세요. 필요하지 않은 줄이 섞여 있을 수 있습니다.';
$string['parsonsindent'] = '들여쓰기';
$string['parsonsnosolution'] = 'Parsons 문제에는 모범 답안이 필요합니다. 학생들은 모범 답안의 줄을 순서대로 배열합니다.';
$string['parsonsoutdent'] = '내어쓰기';
$string['parsonspool'] = '코드 줄';
$string['parsonsprogram'] = '배열한 줄로 만든 프로그램 (실행, 단계 실행 및 테스트에 사용됨):';
$string['parsonsremove'] = '코드 줄 목록으로 되돌리기';
$string['parsonsup'] = '위로 이동';
$string['partial'] = '부분 정답: {$a}%';
$string['passed'] = '통과';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = '학생이 코드 편집기에서 프로그램을 작성합니다. 테스트가 있으면 각 테스트의 입력으로 Jobe 서버에서 프로그램을 실행하고 올바른 출력을 낸 테스트 비율에 따라 채점합니다. 테스트가 없으면 교수자가 직접 채점합니다.';
$string['pluginnameadding'] = 'CodeLab 문제 추가';
$string['pluginnameediting'] = 'CodeLab 문제 편집';
$string['pluginnamesummary'] = '학생이 C, C++, Python, Java 또는 C#으로 프로그램을 작성합니다.';
$string['predict'] = '출력 예측하기';
$string['predict_empty'] = '모든 입력에 대한 출력을 쓰세요.';
$string['predict_help'] = '시작 코드가 프로그램입니다. 학생은 프로그램을 읽고 각 테스트의 입력에 대해 무엇이 출력되는지 씁니다. 끝내기 전에는 실행할 수 없습니다. 각 테스트는 가중치에 따라 계산되며 숨겨진 테스트를 포함해 모두 표시됩니다. 예상 출력을 비워 두면 프로그램에서 가져옵니다. 정답이 표시되는 검토에서 학생은 프로그램을 실행하고 단계별로 따라갈 수 있습니다.';
$string['predict_instruction'] = '프로그램을 읽고 무엇을 출력하는지 쓰세요.';
$string['predict_label'] = '학생이 프로그램을 읽고 출력을 씁니다';
$string['predict_language'] = '출력 예측하기는 SQL 및 HTML/CSS/JS 문제에 사용할 수 없습니다.';
$string['predict_nooutput'] = '프로그램에서 출력을 가져올 수 없습니다. 프로그램과 입력을 확인하거나 예상 출력을 직접 쓰세요.';
$string['predict_noprogram'] = '시작 코드에 프로그램을 쓰세요.';
$string['predict_output'] = '프로그램이 출력하는 내용';
$string['predict_step'] = '프로그램을 실행하거나 단계별로 따라가며 출력이 어떻게 나왔는지 확인하세요.';
$string['predict_summary'] = '맞은 출력: {$a->total}개 중 {$a->passed}개';
$string['predict_yours'] = '내 출력';
$string['prefix'] = '앞부분 코드';
$string['prefix_help'] = '실행 시 학생의 프로그램 앞에 자동으로 추가되는 코드입니다(예: #include 줄이나 클래스 시작 부분). 학생 편집기에는 보이지 않습니다.';
$string['privacy:metadata:history'] = '답안 작성 과정(시간이 있는 코드 스냅숏)은 문제 엔진이 응시와 함께 보관하며 응시와 함께 내보내고 삭제합니다.';
$string['privacy:metadata:jobe'] = '답안은 문제의 테스트를 실행하기 위해 관리자가 설정한 Jobe 서버로 전송됩니다. 답안 자체는 문제 엔진에 저장됩니다.';
$string['privacy:metadata:jobe:code'] = '학생이 작성한 프로그램';
$string['privacy:metadata:jobe:stdin'] = '테스트의 입력';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = '응시 중 브라우저에서 Python을 실행(실행 및 단계 실행)할 때 학생의 브라우저는 관리자가 설정한 주소(기본값: jsDelivr CDN)에서 Pyodide(Python 인터프리터)를 불러옵니다. 답안이나 입력은 전송되지 않습니다.';
$string['privacy:metadata:pyodide:ipaddress'] = '일반 다운로드와 마찬가지로 학생 브라우저의 IP 주소';
$string['privacy:metadata:runner'] = '관리자가 CodeLab runner(자체 또는 호스팅)를 설정한 경우, 답안이 그곳으로 전송되어 문제의 테스트로 실행되며(SQL은 항상, 다른 언어는 runner가 실행 및 채점 서버일 때), 응시 중 \'실행\' 시 학생이 입력을 타이핑하는 동안 프로그램이 그곳에서 실행됩니다. runner는 실행 중에만 프로그램을 유지하며 답안 자체는 문제 엔진에 저장됩니다.';
$string['privacy:metadata:runner:code'] = '학생이 작성한 프로그램';
$string['privacy:metadata:runner:stdin'] = '테스트의 입력 또는 학생이 타이핑하는 입력';
$string['privacy:metadata:runner:userid'] = '사용자별 동시 실행 프로그램 수를 제한하기 위해 응시 중 실행용 서명 토큰에 포함되는 학생 ID';
$string['randomallok'] = '모범 답안이 {$a}개 입력 모두에서 오류 없이 실행되었습니다.';
$string['randomfailed'] = '모범 답안이 {$a}개 입력에서 실패했습니다 (빨간색).';
$string['randomgeneratorfailed'] = '생성기 실패: {$a}';
$string['randomnogenerator'] = '먼저 Python으로 입력 생성기를 작성하세요 (위의 고급 필드).';
$string['rowsextra'] = '남는 행 ({$a})';
$string['rowsmissing'] = '빠진 행 ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = '테스트 실행';
$string['sandboxfailed'] = '서버(Jobe)에서 프로그램을 검사할 수 없었습니다. 교수자가 직접 채점할 것입니다.';
$string['savefailing'] = '모범 답안이 테스트에 실패해도 저장';
$string['showtests'] = '응시 중 테스트 제공';
$string['showtests_desc'] = '학생이 제출하기 전에 숨겨지지 않은 테스트를 실행해 볼 수 있음';
$string['solution'] = '모범 답안';
$string['solution_help'] = '교수자의 프로그램입니다. 문제를 저장할 때 이를 실행하여 비어 있는 테스트의 예상 출력을 자동으로 채우며, 학생은 검토 화면에서 정답으로 확인하게 됩니다.';
$string['solutioncheck'] = '모범 답안 검사';
$string['solutioncheck_help'] = '문제를 저장할 때 예상 출력이 있는 모든 테스트의 입력으로 모범 답안을 Jobe에서 실행하며, 모두 통과해야 저장됩니다. 테스트를 작성하는 중이거나 그래도 저장하려면 이 항목을 체크하세요. Jobe에 연결할 수 없는 경우 검사 없이 저장됩니다.';
$string['solutionfails'] = '모범 답안이 이 테스트에 실패했습니다. 실제 출력: {$a}';
$string['solutionis'] = '모범 답안:';
$string['solutionnocompile'] = '모범 답안이 컴파일되지 않습니다: {$a}';
$string['suffix'] = '뒷부분 코드';
$string['suffix_help'] = '실행 시 학생의 프로그램 뒤에 자동으로 추가되는 코드입니다(예: 학생의 함수를 호출하는 main 함수나 클래스 닫는 부분). 학생 편집기에는 보이지 않습니다.';
$string['suggestadd'] = '선택한 항목을 테스트로 추가';
$string['suggestadded'] = '테스트 {$a}개 추가됨 (숨김, 가중치 1). 유지하려면 문제를 저장하세요.';
$string['suggestai'] = '경계 사례 제안 (AI)';
$string['suggestfailed'] = 'AI에 물을 수 없습니다: {$a}';
$string['suggesting'] = '입력으로 모범 답안을 실행하는 중…';
$string['suggestinput'] = '입력';
$string['suggestnoai'] = '여기서는 사이트 AI를 사용할 수 없습니다.';
$string['suggestnone'] = 'AI가 쓸 수 있는 입력을 주지 않았습니다.';
$string['suggestnoroom'] = '빈 테스트가 부족합니다: 아래에 {$a}개를 더 추가한 뒤 다시 하세요.';
$string['suggestnosolution'] = '먼저 모범 답안을 작성하세요.';
$string['suggestoutput'] = '모범 답안의 출력';
$string['suggestpolicy'] = '사용하려면 사이트 AI 정책에 동의하세요.';
$string['suggestrandom'] = '무작위 입력으로 확인';
$string['suggestrunfailed'] = '이 입력에서 모범 답안이 실패했습니다:';
$string['template'] = '시작 코드';
$string['template_help'] = '학생이 편집기에서 시작할 때 기본으로 주어지는 코드입니다. 비워 둘 수 있습니다. 코드 채우기 문제는 전체 프로그램을 쓰고 학생이 작성할 곳마다 한 줄에 {{BLANK}}만 넣으세요. 나머지는 학생에게 잠깁니다.';
$string['test'] = '테스트';
$string['testarguments'] = '인수';
$string['testcalln'] = '테스트 {no}: 함수 호출';
$string['testcalln_help'] = '답안의 함수, 인수, 예상 결과를 문제의 언어 문법으로 입력합니다. 이 값들로 검증 하나(<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>)를 가진 테스트 코드가 채워지며 수정할 수 있습니다. 이 세 입력란은 저장되지 않습니다. Java, C# (<code>AssertEq</code>…), JavaScript와 TypeScript의 테스트 코드에서는 <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>를 사용할 수 있으며, <code>assertEq</code>는 배열과 객체를 값으로 비교합니다.';
$string['testcode'] = '테스트 코드';
$string['testcode_help'] = '이 테스트에서 실행할 코드입니다(예: 학생이 작성한 함수 호출: <code>printf("%d\\n", sum(2, 3));</code> 또는 <code>print(sum(2, 3))</code>). 비워 둘 수 있습니다.

* 학생 프로그램 뒤의 코드에 <code>{{TEST}}</code> 표시자가 있으면(예: 직접 작성한 main 내부), 그 자리에 테스트 코드가 들어갑니다.
* 그렇지 않으면 main이 없는 C 또는 C++ 프로그램에 자동으로 <code>int main(void) { test code return 0; }</code>가 추가됩니다.
* 다른 언어에서는 테스트 코드가 프로그램 끝에 추가됩니다.
* JavaScript와 TypeScript에서 <code>request(</code>를 호출하는 테스트 코드는 프로그램이 시작한 HTTP 서버를 테스트합니다(예: <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code>, CodeLab runner 필요).

테스트에는 입력을 함께 둘 수도 있습니다. 숨김 처리되지 않은 테스트의 테스트 코드는 학생에게 보입니다.';
$string['testcoden'] = '테스트 {no}: 테스트 코드';
$string['testexpected'] = '예상 출력';
$string['testfailed'] = '테스트 {$a}: 실패';
$string['testfunction'] = '함수';
$string['testgot'] = '출력';
$string['testhidden'] = '학생에게 숨기기';
$string['testinputn'] = '테스트 {no}: 입력';
$string['testoutexpected'] = '출력 파일의 예상 내용';
$string['testoutfile'] = '출력 파일';
$string['testoutfile_help'] = '프로그램이 써야 하는 파일의 이름입니다(예: <code>results.csv</code>). 출력과 이 파일의 내용이 모두 예상과 같으면 테스트를 통과합니다. 둘은 같은 방식으로 비교합니다. 내용을 비워 두면 모범 답안에서 가져옵니다. CodeLab runner가 필요합니다.';
$string['testpartial'] = '테스트 {$a->number}: {$a->percent}% 맞음';
$string['testpassed'] = '테스트 {$a}: 통과';
$string['testresult'] = '예상 결과';
$string['tests'] = '테스트';
$string['tests_desc'] = '각 테스트는 프로그램에 입력을 전달하고 출력을 예상 출력과 비교합니다. 예상 출력을 비워 두면 모범 답안의 출력으로 채워집니다. 테스트가 없으면 교수자가 직접 채점합니다.';
$string['testsetupn'] = '이 테스트의 데이터 (SQL)';
$string['testsetupn_help'] = '답안 앞의 숨은 코드 다음, 답안 바로 앞에서 실행되는 SQL입니다. 예: 예시 행의 INSERT, UPDATE, DELETE. 테스트마다 다른 데이터를 쓰면 같은 쿼리를 여러 데이터로 확인하므로, 기대 행만 베낀 답안은 통과하지 못합니다. 답안이 데이터베이스를 바꿀 때(INSERT, UPDATE, DELETE, CREATE TABLE)는 SQL: 테스트 코드의 출력만 비교를 선택하세요. 그러면 테스트 코드(예: SELECT * FROM book ORDER BY id)가 데이터베이스 상태를 보여 주고 그 출력만 비교합니다.';
$string['testsof'] = '테스트 {$a->total}개 중 {$a->passed}개 통과';
$string['teststatecheck'] = 'SQL: 테스트 코드의 출력만 비교';
$string['teststdin'] = '입력';
$string['testsummary'] = '테스트 통과: {$a->total}개 중 {$a->passed}개';
$string['testtime'] = '{$a}초';
$string['testtimemem'] = '{$a->time}초, {$a->memory} MB';
$string['testweight'] = '가중치';
$string['timelimit'] = '테스트당 시간 제한 (초)';
$string['timelimit_help'] = '테스트 하나가 실행될 수 있는 최대 시간(초)입니다. 출력이 맞더라도 이 시간을 넘기면 시간 초과로 실패 처리됩니다. 비워 두면 제한이 없으며 0.1에서 30까지 입력할 수 있습니다. 테스트 실행 시간은 CodeLab runner에서만 보고되며, Jobe에서는 이 항목이 적용되지 않고 CPU 시간 제한만 적용됩니다. 시간은 서버에서 측정되며 언어 시작 시간(Java와 C#은 약 0.3초)을 포함하므로 모범 답안 시간보다 여유 있게 설정하세요.';
$string['tolerance'] = '허용 오차';
$string['tolerance_help'] = '숫자 비교 시 같은 값으로 인정하는 두 수의 최대 차이(절대 오차 또는 큰 수에 대한 상대 오차)입니다. 0.001을 지정하면 3.1416과 3.1414가 일치하고, 1000.4와 1000도 일치합니다.';
$string['tooslow'] = '시간 초과: {$a->time}초 (제한: {$a->limit}초)';
$string['webtests_desc'] = 'HTML/CSS/JS: 답은 페이지(index.html)입니다. 문제의 CSS와 JS 파일은 link와 script 요소로 불러오거나 끝에 추가됩니다. 각 테스트 코드는 jsdom에서 페이지에 실행되는 JavaScript 단언입니다. 예: expect($(\'h1\').textContent).toBe(\'안녕\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). 도우미: $, $$, text, style, click, type, submit, wait, expect. jsdom에는 레이아웃이 없어 크기와 위치는 테스트할 수 없습니다. 실행하면 페이지가 표시됩니다.';

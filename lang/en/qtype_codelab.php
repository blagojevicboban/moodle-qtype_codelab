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
 * Strings for component 'qtype_codelab', language 'en'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Add {no} more tests';
$string['aihints'] = 'AI explanations';
$string['aihints_help'] = 'With the AI explanations of errors of CodeLab for TinyMCE turned on by the administrator, students get a button under a compiler message or an error of their program that asks the AI of the site to explain it. The AI is told never to write the fix. Without this option the button is never shown in a quiz.';
$string['aihints_label'] = 'Students may ask the AI to explain a compiler message or an error';
$string['answer'] = 'Program';
$string['answerlabel'] = 'Your program ({$a})';
$string['assist'] = 'Typing help';
$string['badargs'] = 'At most 16 arguments, one per line, each at most 256 characters; SQL has none.';
$string['badlimit'] = 'Give a whole number from 1 to {$a}, or leave it empty for the default.';
$string['badregex'] = 'This is not a valid regular expression.';
$string['badtimelimit'] = 'Give a number of seconds from 0.1 to 30, or leave it empty for no limit.';
$string['badtolerance'] = 'Give a number of 0 or more, for example 0.001.';
$string['blanks_changed'] = 'The given part of the program is not as it was.';
$string['blanks_instruction'] = 'Write your code in the empty places. The rest of the program is given and cannot be changed.';
$string['blanks_misplaced'] = 'Write {{BLANK}} alone on its line. It cannot be used together with Find the bug.';
$string['blanks_solution'] = 'The solution must be the whole starting code with other lines only in the places of {{BLANK}}.';
$string['blanks_unfilled'] = 'Write code in every empty place of the program.';
$string['bugline'] = 'Line with the bug';
$string['bugline_help'] = 'Number of the line of the template (the program with the bug) that has the bug, counted from 1. Students choose this line from the lines of the template.';
$string['bugsafe'] = 'Lines that are not the bug';
$string['bugsafe_help'] = 'Lines of the template that are certainly not the bug, for example 1-3, 7. Students see them locked and cannot change them, so they have fewer lines to suspect; the line with the bug stays free. Leave empty to lock nothing.';
$string['bugsafebug'] = 'Line {$a} is the line with the bug: it cannot be locked.';
$string['bulkcheck'] = 'Check CodeLab solutions';
$string['bulkcheck_again'] = 'Check again';
$string['bulkcheck_bank'] = 'Question bank';
$string['bulkcheck_done'] = 'Checked {$a->total} questions: {$a->ok} pass all their tests, {$a->problems} need attention.';
$string['bulkcheck_finished'] = 'Finished.';
$string['bulkcheck_intro'] = 'The solution of each of the {$a} CodeLab questions in the question banks of this course is run on the Jobe server on the tests of its question, one by one. Questions whose solution fails, does not compile or is missing are listed first. Results of solutions checked before are taken from the cache.';
$string['bulkcheck_none'] = 'There are no CodeLab questions in the question banks of this course.';
$string['bulkcheck_progress'] = 'Checking {$a->done} of {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Result';
$string['bulkcheck_start'] = 'Start the check';
$string['cachedef_orderchecks'] = 'Times of the last checks of the order and of outputs, for the limit per minute';
$string['cachedef_results'] = 'Results of the tests of submitted programs';
$string['check_compile'] = 'Does not compile';
$string['check_failed'] = 'Passes {$a->passed} of {$a->total} tests';
$string['check_jobe'] = 'Jobe could not run it';
$string['check_nosolution'] = 'No solution';
$string['check_notests'] = 'No tests (graded by the teacher)';
$string['check_ok'] = 'Passes all tests ({$a->total})';
$string['checker'] = 'Checker script';
$string['checker_empty'] = 'Write the checker script.';
$string['checker_error'] = 'The checker script does not work: {$a}';
$string['checker_help'] = 'A function <code>check(stdin, actual, expected)</code> that gets the input of a test, the output of the program and the expected output. It returns True or False, a number from 0 to 1 (the part of the mark of the test), or a number and a message for the student. The script runs on the server after the program of the student, at most 5 seconds for all tests together. Students never see it, only its messages for the tests that are not hidden. When the script fails, the teacher grades the answer.';
$string['checker_language'] = 'SQL and HTML questions cannot use a checker script.';
$string['checker_limit'] = 'Too many checks of outputs in a minute. Wait a little and try again.';
$string['checker_noresult'] = 'The script ended without a result.';
$string['checker_unavailable'] = 'The outputs could not be checked now. Try again in a moment; this does not change your grade.';
$string['checkerlang'] = 'Language of the checker script';
$string['checkfailed'] = 'The program could not be checked on the server (Jobe), so this try does not count. Press Check again in a moment.';
$string['checkorder'] = 'Check order';
$string['classanalysis'] = 'Analysis';
$string['classanswers'] = 'Answers';
$string['classempty'] = 'No answers yet.';
$string['classemptyoutput'] = '(no output)';
$string['classexportcsv'] = 'Export CSV';
$string['classgrades'] = 'Grades (percent)';
$string['classhidenames'] = 'Hide names';
$string['classmessages'] = 'Most frequent compiler messages';
$string['classnotgraded'] = 'not graded';
$string['classother'] = '{$a} answers to other versions of the question are not analysed.';
$string['classpending'] = '{$a} more answers are being checked; the analysis grows in a moment.';
$string['classshownames'] = 'Show names';
$string['classsimilar'] = 'Similar submissions';
$string['classsimilarnote'] = 'Compared locally by code structure (ignoring variable names, spaces, comments and starting code); review the answers before deciding.';
$string['classsimilarpart'] = 'Lines {$a->a} of the first and {$a->b} of the second ({$a->percent} %)';
$string['classstudent'] = 'Student {$a}';
$string['classsummary'] = 'Answers: {$a->answers} · do not compile: {$a->compile} · error in a test: {$a->runtime} · over the time or memory limit: {$a->timelimit}';
$string['classtest'] = 'Test {$a->n}: {$a->passed} of {$a->total} pass';
$string['classtesthidden'] = 'Test {$a->n} (hidden): {$a->passed} of {$a->total} pass';
$string['classunchecked'] = '{$a} answers could not be checked by the server.';
$string['classwork'] = 'Class work';
$string['classwrong'] = 'Frequent wrong outputs:';
$string['codeheader'] = 'Code';
$string['collapseall'] = 'Collapse all';
$string['compare'] = 'Comparing the output';
$string['compare_help'] = 'How the output of the program is compared with the expected output of each test.

* **Exactly**: every character counts.
* **Spaces at the end do not count**: spaces at the end of lines and empty lines at the end are left out.
* **Lines in any order**: like the previous, but the lines may come in any order, for SQL queries without ORDER BY.
* **Numbers with a tolerance**: the outputs are compared word by word, and two numbers are equal when they differ by no more than the tolerance (absolute, or relative to the larger number). Spaces and line breaks between the words do not count.
* **Regular expression**: the expected output of each test is a regular expression (PCRE) that must match the whole output, for example <code>Sum: [0-9]+</code>. Empty expected outputs are filled from the solution as patterns that match only that output.
* **Checker script**: a script of yours says how right the output is, for tasks with more than one right output and for a part of the mark.';
$string['comparison_checker'] = 'Checker script';
$string['comparison_exact'] = 'Exactly';
$string['comparison_numbers'] = 'Numbers with a tolerance';
$string['comparison_regex'] = 'Regular expression';
$string['comparison_spaces'] = 'Spaces at the end do not count';
$string['comparison_unordered'] = 'Lines in any order (SQL rows)';
$string['compileerror'] = 'The program does not compile:';
$string['cputime'] = 'CPU time limit (seconds)';
$string['cputime_help'] = 'Largest CPU time of one run of a test when the answer is graded. Empty: the setting of the CodeLab editor plugin (5 seconds unless changed). At most {$a} seconds (set by the administrator). Run and Run the tests in the attempt keep the site setting.';
$string['distractors'] = 'Distractor lines';
$string['distractors_help'] = 'Lines that are mixed with the lines of the solution but do not belong to it, one per line (for example a wrong condition or a line that is not needed). Students who use them do not pass the tests.';
$string['expandall'] = 'Expand all';
$string['failed'] = 'Failed';
$string['findbug'] = 'Find the bug';
$string['findbug_help'] = 'The template is the program with one bug and the solution is the correct program. Students choose the line with the bug and fix the program. Half of the mark is for the right line, half for a fix that passes the tests. The tests must tell the two programs apart.';
$string['findbug_instruction'] = 'This program has one bug. Choose the line that has it, then fix the program in the editor below.';
$string['findbug_label'] = 'Students find the line with the bug and fix it';
$string['findbug_legend'] = 'Line with the bug';
$string['findbug_line'] = 'Line {$a}';
$string['findbug_lineright'] = 'You found the line with the bug.';
$string['findbug_linewrong'] = 'The bug is on line {$a}.';
$string['findbug_noline'] = 'Choose the line with the bug.';
$string['findbugbadline'] = 'Enter a line of the template, from 1 to {$a}.';
$string['findbugbadlinesuggest'] = 'Enter the line with the bug. The template and the solution differ in line: {$a}.';
$string['findbugnosolution'] = 'A find-the-bug question needs the correct program as the solution.';
$string['findbugnotemplate'] = 'A find-the-bug question needs the template: the program with the bug.';
$string['findbugnotests'] = 'A find-the-bug question needs at least one test.';
$string['gaps'] = 'Fill-in gaps';
$string['gaps_help'] = 'Number of expressions hidden as fill-in gaps in the lines of a Parsons problem (0 for ordering only). Students fill them in while putting the lines in order.';
$string['gaps_none'] = '0 (ordering only)';
$string['generator'] = 'Input generator (Python)';
$string['generator_help'] = 'A few lines of Python that print one random input of the task, for example: n = random.randint(1, 100); print(n); print(*[random.randint(-50, 50) for _ in range(n)]). Check with random inputs runs it 20 times, each time with another seed, runs the model solution on each input and shows the inputs where it fails. The generator is not saved; add the inputs you want as tests.';
$string['hiddensummary'] = 'Hidden tests passed: {$a->passed} of {$a->total}';
$string['history'] = 'History of writing';
$string['history_help'] = 'While a student answers, snapshots of the code are kept with the attempt: every 25 seconds when the code changed, at once when more than 50 characters are inserted at once (a paste), and at each Run and Check. In the review, teachers who can see the reports of the quiz get a timeline of the answer with the large insertions marked. Students are told that it is recorded. Nothing is kept outside the attempt.';
$string['history_label'] = 'Record how the answer is written, for the timeline of the review';
$string['historychecks'] = 'Checks';
$string['historycode'] = 'Code at the chosen snapshot';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Quick fixes used';
$string['historyinsert'] = '{$a} characters inserted at once';
$string['historyminutes'] = 'Minutes from the first to the last snapshot';
$string['historynotice'] = 'How this answer is written (snapshots of the code) is saved with the attempt for your teacher.';
$string['historypasted'] = 'Share of the answer inserted at once';
$string['historypastes'] = 'Large insertions';
$string['historypos'] = 'Snapshot {$a->number} of {$a->total}, {$a->time} after the first';
$string['historyruns'] = 'Runs';
$string['historysetting'] = 'History of writing';
$string['historysetting_desc'] = 'Record how answers are written in the questions that have the option on. Off: nothing is recorded on this site.';
$string['historyslider'] = 'Snapshot';
$string['historytitle'] = 'How the answer was written ({$a} snapshots)';
$string['historywarning'] = 'More than half of this answer was inserted at once (pasted or dropped).';
$string['httpneedsrunner'] = 'A test of an HTTP server (request) needs programs of this language to be graded on the CodeLab runner.';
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
$string['lang_web'] = 'HTML / CSS / JS (assertions)';
$string['language'] = 'Programming language';
$string['lockframe'] = 'Show the code before and after';
$string['lockframe_help'] = 'Off (the default): the code before and after the answer is hidden and added when the program runs. On: students see it as locked lines around the place where they write. They can read it but not change it, and only their own lines are saved as the answer. Not for SQL, Parsons problems, Find the bug and questions with files.';
$string['lockframe_label'] = 'Students see the code before and after, locked';
$string['lockframe_locked'] = 'This part of the program is locked.';
$string['maxcputime'] = 'Largest CPU time of a question';
$string['maxcputime_desc'] = 'Questions cannot ask Jobe for more CPU time than this, in seconds per run.';
$string['maxmemory'] = 'Largest memory of a question';
$string['maxmemory_desc'] = 'Questions cannot ask Jobe for more memory than this, in MB per run.';
$string['memorylimit'] = 'Memory limit (MB)';
$string['memorylimit_help'] = 'Largest memory of one run of a test when the answer is graded. Empty: the default of the Jobe server. At most {$a} MB (set by the administrator). A language that needs more to start (JavaScript needs 1000 MB) gets what it needs. On a CodeLab runner this limit does not apply to Java, C# and JavaScript: they always get a heap of 256 MB there.';
$string['noanswer'] = 'Write a program first.';
$string['noassist'] = 'Turn off code completion and hints (for tests)';
$string['noexpected'] = 'Give the expected output, or a solution to compute it from.';
$string['nopaste'] = 'Pasting';
$string['nopaste_help'] = 'Students cannot paste or drop text into the editor, so they have to type their program. Typing, undo and moving lines inside the editor still work. This discourages copying from other pages in a test, but it is not a safeguard: a student who turns scripts off in the browser can still paste, so combine it with the similarity report of the class analysis.';
$string['nopaste_label'] = 'Block pasting and dropping text into the editor';
$string['nopastenotice'] = 'Pasting is turned off for this question. Type your program.';
$string['notes_line'] = 'Line';
$string['notes_remove'] = 'Remove';
$string['notes_save'] = 'Save note';
$string['notes_text'] = 'Note (empty removes it)';
$string['notes_title'] = 'Notes of the teacher under the lines of the answer';
$string['noteslimit'] = 'This answer has too many notes.';
$string['ordercheck'] = 'Check order';
$string['ordercheck_help'] = 'Students can press Check order to see how many lines are in their place, never which ones. A line is in its place when it belongs to the longest common sequence of their lines and the lines of the solution (in Python also at the same indentation); spaces do not count and distractor lines are never in place. With a part of the mark: an answer that fails the tests gets up to half of the mark for the lines in their place. The tests still decide the full mark.';
$string['ordercheck_off'] = 'No';
$string['ordercheck_on'] = 'Yes';
$string['ordercheck_partial'] = 'Yes, with a part of the mark for the order';
$string['ordercheckfailed'] = 'The order could not be checked.';
$string['orderchecklimit'] = 'Too many checks of the order in a minute. Wait a little and try again.';
$string['orderresult'] = 'Lines in their place: {$a->placed} of {$a->total}';
$string['outfilemissing'] = 'The program did not write the file {$a}.';
$string['outfilename'] = 'File {$a}';
$string['outfileneedsrunner'] = 'An output file can be checked only when programs of this language are graded on the CodeLab runner (not SQL or HTML).';
$string['params'] = 'Parameters';
$string['params_badline'] = 'Line {$a} is not right. Examples: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Leave the expected output empty to compute it for each variant.';
$string['params_count'] = 'Number of variants';
$string['params_help'] = 'Give every student other values. Write one parameter per line and put {{k}} in the question text, the code and the tests. A range, a list of values, or values that go together: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Leave the expected outputs empty: the solution computes them for each variant.';
$string['params_newvalues'] = 'New values';
$string['params_nooutput'] = 'an expected output could not be computed, so the question is not saved. {$a}';
$string['params_regrade'] = 'The new version of the question has no variant with the values of this attempt.';
$string['params_toomany'] = '{$a->variants} variants with {$a->tests} tests are {$a->runs} runs of the solution, and {$a->max} are allowed. Choose fewer variants or tests.';
$string['params_undeclared'] = 'These marks are not parameters and stay as they are:';
$string['params_unused'] = 'Not used in the question: {$a}';
$string['params_variant'] = 'Variant {$a->number} ({$a->values})';
$string['parsons'] = 'Parsons problem';
$string['parsons_help'] = 'Students do not write the program: they get the lines of the solution, shuffled, with the distractor lines, and put them in order (in Python also with the right indentation). The program they make is graded by the tests as usual.';
$string['parsons_label'] = 'Answer by putting the lines of the solution in order';
$string['parsonsadd'] = 'Add to the program: {$a}';
$string['parsonsanswer'] = 'Your program';
$string['parsonsdown'] = 'Move down';
$string['parsonsgap'] = 'Gap in line {$a}';
$string['parsonshint'] = 'Drag the lines into your program in the right order, or click a line to add it at the end. Some lines may not be needed.';
$string['parsonsindent'] = 'Indent';
$string['parsonsnosolution'] = 'A Parsons problem needs the solution: its lines are what the students put in order.';
$string['parsonsoutdent'] = 'Unindent';
$string['parsonspool'] = 'Lines';
$string['parsonsprogram'] = 'The program made of your lines (Run, Step and the tests use it):';
$string['parsonsremove'] = 'Back to the lines';
$string['parsonsup'] = 'Move up';
$string['partial'] = 'Partly right: {$a}%';
$string['passed'] = 'Passed';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'The student writes a program in a code editor. With tests, the program is run on the Jobe server with the input of each test and graded by the share of tests whose output is right. Without tests, the teacher grades it.';
$string['pluginnameadding'] = 'Adding a CodeLab question';
$string['pluginnameediting'] = 'Editing a CodeLab question';
$string['pluginnamesummary'] = 'The student writes a program in C, C++, Python, Java or C#.';
$string['predict'] = 'Predict the output';
$string['predict_empty'] = 'Write an output for every input.';
$string['predict_help'] = 'The starting code is the program. Students read it and write what it prints for the input of each test; they cannot run it before they finish. Each test counts by its weight, and all tests are shown, also the hidden ones. Leave the expected outputs empty to take them from the program. In the review, where the right answer is shown, students can run the program and go through it with Step.';
$string['predict_instruction'] = 'Read the program and write what it prints.';
$string['predict_label'] = 'Students read the program and write its output';
$string['predict_language'] = 'Predict the output is not for SQL and HTML/CSS/JS questions.';
$string['predict_nooutput'] = 'The output could not be taken from the program. Check the program and its inputs, or write the expected outputs yourself.';
$string['predict_noprogram'] = 'Write the program in Starting code.';
$string['predict_output'] = 'What the program prints';
$string['predict_step'] = 'Run the program, or go through it with Step, to see how it came to its output.';
$string['predict_summary'] = 'Right outputs: {$a->passed} of {$a->total}';
$string['predict_yours'] = 'Your output';
$string['prefix'] = 'Code before';
$string['prefix_help'] = 'Code added before the student\'s program when it is run, for example #include lines or the start of a class. Students do not see it in the editor.';
$string['privacy:metadata:history'] = 'How an answer was written (snapshots of the code with their times) is kept with the question attempt by the question engine, which exports and deletes it with the attempt.';
$string['privacy:metadata:jobe'] = 'Answers are sent to the Jobe server set by the administrator to be run on the tests of the question. Answers themselves are kept by the question engine.';
$string['privacy:metadata:jobe:code'] = 'The program the student wrote';
$string['privacy:metadata:jobe:stdin'] = 'The input of a test';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'When Python runs in the browser in an attempt (Run and Step), the student\'s browser loads Pyodide (the Python interpreter) from the address set by the administrator, by default the jsDelivr CDN. No answer or input is sent.';
$string['privacy:metadata:pyodide:ipaddress'] = 'The IP address of the student\'s browser, as with any download';
$string['privacy:metadata:runner'] = 'When the administrator sets a CodeLab runner (their own or a hosted one), answers are sent there to be run on the tests of the question (SQL always, other languages when the runner is the server for running and grading), and Run in the attempt runs the program there while the student types its input. The runner keeps a program only while it runs. Answers themselves are kept by the question engine.';
$string['privacy:metadata:runner:code'] = 'The program the student wrote';
$string['privacy:metadata:runner:stdin'] = 'The input of a test, or the input the student types';
$string['privacy:metadata:runner:userid'] = 'The id of the student, in a signed token for Run in the attempt, to limit the number of programs each user runs at once';
$string['randomallok'] = 'The model solution ran without errors on all {$a} inputs.';
$string['randomfailed'] = 'The model solution failed on {$a} inputs (marked red).';
$string['randomgeneratorfailed'] = 'The generator failed: {$a}';
$string['randomnogenerator'] = 'Write an input generator in Python first (advanced field above).';
$string['rowsextra'] = 'Rows that should not be there ({$a})';
$string['rowsmissing'] = 'Missing rows ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Run the tests';
$string['sandboxfailed'] = 'The program could not be checked on the server (Jobe). Your teacher will grade it.';
$string['savefailing'] = 'Save even if the solution fails the tests';
$string['showtests'] = 'Tests in the attempt';
$string['showtests_desc'] = 'Students can run the tests that are not hidden before they submit';
$string['solution'] = 'Solution';
$string['solution_help'] = 'The teacher\'s program. Empty expected outputs of the tests are filled in by running it when the question is saved; students see it as the right answer in the review.';
$string['solutioncheck'] = 'Check of the solution';
$string['solutioncheck_help'] = 'When the question is saved, the solution is run on Jobe with the input of every test that has an expected output, and the question is saved only if it passes them all. Tick this box to save anyway, for example while you are still writing the tests. When Jobe cannot be reached, the question is saved without the check.';
$string['solutionfails'] = 'The solution fails this test. Its output: {$a}';
$string['solutionis'] = 'A solution:';
$string['solutionnocompile'] = 'The solution does not compile: {$a}';
$string['suffix'] = 'Code after';
$string['suffix_help'] = 'Code added after the student\'s program when it is run, for example a main function that calls the student\'s function, or the end of a class. Students do not see it in the editor.';
$string['suggestadd'] = 'Add the chosen as tests';
$string['suggestadded'] = '{$a} tests added (hidden, weight 1). Save the question to keep them.';
$string['suggestai'] = 'Suggest edge cases (AI)';
$string['suggestfailed'] = 'The AI could not be asked: {$a}';
$string['suggesting'] = 'Running the model solution on the inputs…';
$string['suggestinput'] = 'Input';
$string['suggestnoai'] = 'The AI of the site cannot be used here.';
$string['suggestnone'] = 'The AI gave no inputs that can be used.';
$string['suggestnoroom'] = 'There are not enough empty tests: add blanks for {$a} more tests below and add again.';
$string['suggestnosolution'] = 'Write the model solution first.';
$string['suggestoutput'] = 'Output of the model solution';
$string['suggestpolicy'] = 'Accept the AI policy of the site to use it.';
$string['suggestrandom'] = 'Check with random inputs';
$string['suggestrunfailed'] = 'The model solution failed on this input:';
$string['template'] = 'Starting code';
$string['template_help'] = 'Code students start from in the editor; may be empty. For Fill in the blanks write a whole program and put {{BLANK}} alone on a line wherever students should write; the rest is locked for them.';
$string['test'] = 'Test';
$string['testarguments'] = 'Arguments';
$string['testcalln'] = 'Test {no}: function call';
$string['testcalln_help'] = 'A function of the answer, its arguments and the expected result, written in the language of the question. They fill the test code with one assertion (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), which you can edit. These three fields are not saved. In Java, C# (<code>AssertEq</code>…), JavaScript and TypeScript the test code can use <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> compares arrays and objects by value.';
$string['testcode'] = 'Test code';
$string['testcode_help'] = 'Code run in this test, for example a call of the function the student writes: <code>printf("%d\\n", sum(2, 3));</code> or <code>print(sum(2, 3))</code>. It may be empty.

* If the code after the student\'s program has the marker <code>{{TEST}}</code>, for example inside a main that you write, the test code takes its place.
* Otherwise a C or C++ program without main gets one: <code>int main(void) { test code return 0; }</code>.
* In other languages the test code is added at the end of the program.
* In JavaScript and TypeScript, test code that calls <code>request(</code> tests the HTTP server that the program starts, for example <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (needs the CodeLab runner).

The test can also have an input. Students see the test code of the tests that are not hidden.';
$string['testcoden'] = 'Test {no}: test code';
$string['testexpected'] = 'Expected output';
$string['testfailed'] = 'Test {$a}: failed';
$string['testfunction'] = 'Function';
$string['testgot'] = 'Output';
$string['testhidden'] = 'Hidden from students';
$string['testinputn'] = 'Test {no}: input';
$string['testoutexpected'] = 'Expected content of the output file';
$string['testoutfile'] = 'Output file';
$string['testoutfile_help'] = 'Name of a file the program must write, for example <code>results.csv</code>. The test passes when the output and the content of this file are both as expected; both are compared in the same way. Leave the content empty to take it from the solution. Needs the CodeLab runner.';
$string['testpartial'] = 'Test {$a->number}: {$a->percent}% right';
$string['testpassed'] = 'Test {$a}: passed';
$string['testresult'] = 'Expected result';
$string['tests'] = 'Tests';
$string['tests_desc'] = 'Each test gives the program an input and compares its output with the expected output. Leave the expected output empty to take it from the solution. Without tests, the teacher grades the answers.';
$string['testsetupn'] = 'Data for this test (SQL)';
$string['testsetupn_help'] = 'SQL that runs after the hidden code before the answer and before the answer itself, for example INSERT, UPDATE or DELETE of sample rows. With different data in each test the same query is checked on several sets of data, so an answer that only copies the expected rows does not pass. Tick SQL: compare only the output of the test code when the answer changes the database (INSERT, UPDATE, DELETE, CREATE TABLE): then the test code (for example SELECT * FROM book ORDER BY id) shows the state of the database and only its output is compared.';
$string['testsof'] = '{$a->passed} of {$a->total} tests passed';
$string['teststatecheck'] = 'SQL: compare only the output of the test code';
$string['teststdin'] = 'Input';
$string['testsummary'] = 'Tests passed: {$a->passed} of {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Weight';
$string['timelimit'] = 'Time limit per test (s)';
$string['timelimit_help'] = 'Seconds one test may take: a test that runs longer fails as too slow, also when its output is right. Empty: no limit. From 0.1 to 30. Only the CodeLab runner reports how long a test ran; on Jobe this field has no effect, and the CPU time limit is the only limit. The time is measured on the server and includes the start of the language (about 0.3 seconds for Java and C#), so leave room above the time of a good solution.';
$string['tolerance'] = 'Tolerance';
$string['tolerance_help'] = 'For the comparison with numbers: the largest difference of two numbers that still counts as equal, absolute or relative to the larger number. With 0.001, 3.1416 matches 3.1414 and 1000.4 matches 1000.';
$string['tooslow'] = 'Too slow: {$a->time} s, the limit is {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: the answer is the page (index.html); CSS and JS files of the question are taken by link and script elements or added at the end. Each test code is a JavaScript assertion run on the page in jsdom, for example expect($(\'h1\').textContent).toBe(\'Hello\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Helpers: $, $$, text, style, click, type, submit, wait, expect. jsdom has no layout: sizes and positions cannot be tested. Run shows the page to the student.';

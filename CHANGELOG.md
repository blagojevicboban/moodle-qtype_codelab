# Changelog

## 1.42.0 (2027-01-01)

- Lab Tutor in quizzes: with the plugin `local_labtutor` installed and switched on, students get its hints on questions where the teacher allows AI hints.

## 1.41.0 (2026-12-30)

- C# questions with a database (ADO.NET): the form has a field with the SQL that makes the tables and data, with the ER
  diagram, and each test can add data of its own. The program gets a MariaDB database of its own in every test and connects
  with MySqlConnector; the connection string is in the environment variable CODELAB_DB.
- Works in Run, Step, Run the tests, grading, the check of the solutions, Predict the output, parameters and the generator of
  tests. Students see the tables with the button Tables, as in SQL questions.
- Such a program is graded on the CodeLab runner, also on sites that grade with Jobe. When the runner gives no database,
  the form says so, and the teacher grades the answers.
- Needs tiny_codelab 1.63.0 and the CodeLab runner 0.49.0 with MariaDB. New field dbsetup in the table of options.

## 1.40.0 (2026-12-30)

- Binary files: an input file of a question and the expected output file of a test can be binary, written as hexadecimal
  digits. The output file is then compared byte by byte, whatever the comparison of the outputs is.
- The first different byte is named, with the sizes of both files, and its line is marked in both files: at Run the tests
  for visible tests, and in the review.
- An expected file that is left empty is taken from the solution, also when it is binary.
- Needs tiny_codelab 1.62.0, and the CodeLab runner 0.48.0 for output files.

## 1.39.1 (2026-12-28)

- An expected output that is left empty is taken from the solution. When the solution could not be run (for example the
  server was down), the question was saved with an empty expected output and without a word: a right answer failed the
  test and an answer that prints nothing passed. Now the form does not save such a question and says why.
- An import or a script still saves the question, with a warning, and the teacher grades the answers until the output is
  known. Questions saved before this version do not change: open them and save them again to fill in the outputs.

## 1.39.0 (2026-12-27)

- Code quality of C and C++: the teacher chooses how much of the mark is taken for memory errors and undefined behaviour
  (the tests run once more in safe mode) and how much for warnings of the compiler (-Wall). Both are off by default.
- Students see the line and the reason at Run the tests, for the visible tests, and in the review. The question says before
  the answer what takes a part of the mark. Warnings count only in the lines of the student.
- The solution must pass these checks before the question is saved, and the check of the solutions of a course does them
  too. When the runner cannot check an answer, the teacher grades it.
- Needs the CodeLab runner, also on sites that grade with Jobe; for the warnings 0.39.0 or newer. New fields
  safetypenalty and warningpenalty in the table of options, new web service qtype_codelab_check_quality.

## 1.38.0 (2026-12-27)

- Parameters: every student gets the question with other values, so an answer copied from a neighbour does not pass as it
  is. The teacher writes a range (k = 3..9), a list (op = + | -) or values that go together (lo, hi = 10, 50 | 20, 80)
  and puts {{k}} in the question text, the code, the tests, the input files or the hints.
- Up to 20 variants are made when the question is saved, and the form shows them. The solution is checked in each, and
  empty expected outputs are computed for each. A program without input needs no test: its output is compared with the
  output of the solution. An attempt starts without running anything on the server. The quiz
  chooses the variant, another one in a new attempt.
- Class work shows the values of each student, the analysis runs every answer on the tests of its own variant, and the
  check of the solutions of a course goes through all variants. A new version of a question regrades an attempt only
  when it still has a variant with the same values.
- Works for all languages and kinds of questions, with Jobe and the CodeLab runner. Questions without parameters do not
  change. New fields params and variants in the table of options, new web service qtype_codelab_preview_variants.

## 1.37.0 (2026-12-27)

- Checker script: a new way to compare the output, for tasks with more than one right output and for a part of the mark.
  The teacher writes a function check(stdin, actual, expected) in Python or JavaScript, which returns True or False, a
  number from 0 to 1, or a number and a message for the student. The form starts with an example.
- Students see how right each visible test is, with the message, at Run the tests and in the review. They never see the
  script. The grade is always computed on the server.
- The script runs once for all tests of an answer, after the program and apart from it. When it fails, the teacher
  grades the answer and sees why. The solution must get the full mark from it before the question is saved.
- Works with Jobe and the CodeLab runner, for all languages of the question except SQL and HTML/CSS/JS. New fields
  checker and checkerlang in the table of options, new web service qtype_codelab_check_outputs.

## 1.36.0 (2026-12-27)

- Run the tests of one function: a small link above each function, method or class that the visible tests call runs only
  those tests. The link shows their numbers. For questions whose tests have test code, in C, C++, Python, Java, C#,
  JavaScript and TypeScript. The button Run the tests still runs all of them, and the grade does not change.
- Needs tiny_codelab 1.54.0.

## 1.35.0 (2026-12-27)

- Predict the output: students read a program and write what it prints for the input of each test, without running it.
  The starting code is the program; empty expected outputs are taken from it when the question is saved. Each test counts
  by its weight. The grade compares text, so no program runs when students submit.
- In the review, where the right answer is shown, the outputs stand next to each other with the first line that differs
  marked, and students can run the program and go through it with Step, with the input of any test.
- Fixed: a PHP warning (undefined key answer) when CodeLab questions were imported from Moodle XML in debug mode.
- For all languages except SQL and HTML/CSS/JS. New field predict in the table of options.

## 1.34.0 (2026-12-27)

- Fill in the blanks: write a whole program as the starting code and put {{BLANK}} alone on a line wherever students
  should write, as many times as you need. Students see the program with those places empty and the rest locked in the
  editor. The answer is the whole program, so Run, Step, the tests, the review and the analysis work as before.
- The form checks the marks and that the solution is the same program with other lines only in the places. Forbidden and
  required words look only at what the student wrote.
- The server checks that the given code was not changed. If it was, the answer is not run and the teacher grades it. This
  is also so when the teacher changes the given code and regrades old answers.
- No database change; import, export and backup keep the marks. Needs tiny_codelab 1.53.0.
- Fixed: the label Program arguments was shown without its field in questions without arguments.
- Fixed: an answer that starts with an empty line lost it when the attempt was opened again.

## 1.33.1 (2026-12-25)

- Fixed: in the question preview a teacher who is not an administrator could not run the program or the tests
  (no permission to run programs on the Jobe server).

## 1.33.0 (2026-12-14)

- Command line arguments per test: each test of a question can have Arguments of the program (one per line, at most 16 of
  256 characters; not for SQL). C and C++ read them as argv, Java and C# as args, Python as sys.argv. The teacher sees
  them in the list of tests, the student in the field Arguments for Run and in Run tests. The solution is checked with
  them, and a wrong list gives a message in the form. Stored in the JSON of the tests, no database change. New message
  in all 28 languages. Needs tiny_codelab 1.52.1.

## 1.32.0 (2026-12-13)

- Review of an answer: Compare with previous version, start or final answer shows the lines that changed between two points
  of the timeline; Collapse all folds the blocks of a long answer; the timeline lists the quick fixes the student used
  (shown to the teacher only).
- Notes of the teacher: in the review of a quiz attempt a teacher (who may see the quiz reports) writes a note under a line
  of the answer of a student; the same line again replaces it and an empty note removes it. Every teacher of the course
  sees the notes; the student sees them where the review shows the comments of the teacher. New table, new web service,
  privacy export and deletion, new messages in all 28 languages. Run the Moodle upgrade after you update.
- Find the bug: the review shows the note The bug is on line N under that line.
- The messages for locked lines (Show the code before and after, Lines that are not the bug) are translated in all
  languages. Needs tiny_codelab 1.51.0.

## 1.31.0 (2026-12-13)

- New option Show the code before and after (Advanced): the prefix and the suffix are shown to students as locked lines around
  the place where they write, instead of being hidden. They can read these lines but not change them, and only the lines
  of the student are saved as the answer. Off by default; not used for SQL, Parsons problems, Find the bug and questions
  with files. Needs tiny_codelab 1.50.0.
- Find the bug: new option Lines that are not the bug (Advanced, for example 1-3, 7). Students see these lines of the
  template locked, so they have fewer lines to suspect; the line with the bug stays free and cannot be listed. Empty by
  default.

## 1.30.0 (2026-12-13)

- Find the bug: the student can choose the line with the bug by a click left of the line numbers of the editor (a tap on a
  phone, or Alt+M for the line of the cursor). The mark follows its line while the student edits the program, a new line
  is not a line of the template, and the buttons stay as before. A screen reader hears the chosen line. Needs tiny_codelab 1.49.0.

## 1.29.0 (2026-12-13)

- New question kind Find the bug: the template is a program with one bug and the solution is the correct program. The
  student chooses the line with the bug and fixes the program; half of the mark is for the line, half for a fix that
  passes the tests. The question form has a checkbox and the line number (when the line is missing it suggests the
  lines where the template and the solution differ). Not combined with a Parsons problem.
- Works in the class view and Follow the teacher; XML export and import keep the two new fields.

## 1.28.0 (2026-12-06)

- Function tests in Java, C#, JavaScript and TypeScript: `assertEq`, `assertNe`, `assertTrue`, `assertFalse` and
  `assertNear` (with a capital A in C#). `assertEq` compares arrays and collections by value. In Java and C# the answer
  is methods or classes, and a class with `main` that runs the test code is added.
- The question form has three fields for each test, function, arguments and expected result, which fill the test code
  with one assertion (also in C, C++ and Python). They are not saved.
- In the results a function test shows its call and PASS or the failure.
- Tests of a Node.js HTTP server (JavaScript and TypeScript): test code that calls `request(` sends requests to the
  server the student's program starts. It needs the CodeLab runner 0.32.0.
- A question whose test code already calls a function of its own named `request`, `assertEq` or another of the helper
  names in these languages now gets the helper instead.

## 1.27.0 (2026-12-05)

- A test can check a file the program writes: its name and the expected content, compared as the output is. An empty
  expected content is filled from the model solution. Only for languages graded on the CodeLab runner, since Jobe
  returns no files.

## 1.26.0 (2026-12-02)

- Suggest edge cases (AI) in the question form, when the AI subsystem of the site offers text generation: the question
  text and the model solution are sent to the AI provider (no data of students), which suggests 5 to 8 inputs only;
  the model solution is run on each, and its output becomes the expected output. A suggestion where the solution fails
  is shown with the error. The chosen ones fill empty tests as hidden tests of weight 1; nothing is saved until the
  form is saved. The AI policy of the site is accepted first when needed.
- Check with random inputs: a few lines of Python in the new advanced field Input generator print one input; it runs
  20 times with other seeds, the model solution runs on each input, and the inputs where it fails are marked, so a
  wrong model solution is caught before students see the question. The generator is not saved.

## 1.25.0 (2026-12-02)

- How an answer was written: while a student answers, snapshots of the code are kept with the attempt (every 25
  seconds when the code changed, at once after an insertion of more than 50 characters, at each Run, Run the tests and
  Check), as line differences in a hidden field sent with the answer. Nothing is stored outside the question attempt,
  so backup, restore, privacy export and deletion come with the question engine.
- In the review, teachers who can see the reports of the quiz get a timeline: a slider over the snapshots with the
  code and the lines changed since the snapshot before, marks of large insertions, runs and checks, and the runs,
  checks, minutes and the share of the answer inserted at once (a warning above half).
- Students see a notice that the history is recorded. A question option History of writing (on by default) and a site
  setting turn it off.
- Similarity of the class analysis: comments and strings of each language (Python docstrings, SQL # and --, text blocks
  of Java and C#, and the comments of Lua, Haskell, Pascal, Octave, Scheme and others), the keywords of each family of
  languages, and functions in any order (each part of one answer with the best part of the other); each similar pair
  lists the lines of the parts that match.

## 1.24.1 (2026-12-02)

- HTML / CSS / JS questions (language web): the answer is a page, and each test is a JavaScript assertion run on it in
  jsdom by the CodeLab runner 0.30, for example expect($('h1').textContent).toBe('Hello'); click('#add');
  type('#name', 'Ana'); expect(style('#box').display).toBe('flex'). The CSS and JS files of the question are taken by
  the link and script elements of the page or added at the end. A failed assertion, or an error of a script with its
  file and line, fails the test like a unit test; hidden tests, weights and penalties work as for other languages.
- In the attempt, Run shows the page (the Web Lab of tiny_codelab) and Run tests checks the visible tests on the
  runner. The language is offered only when the runner reports it (requires tiny_codelab 1.45.2).

## 1.23.0 (2026-12-01)

- No explanations of Python, Java and C# errors in questions without typing help (noassist), so exam questions stay
  without hints (requires tiny_codelab 1.42.0, which shows them by default).

## 1.22.1 (2026-12-01)

- The missing and extra rows of a failed SQL test no longer count the header of a second result table as a row.

## 1.22.0 (2026-12-01)

- SQL tests with their own data: a test may have SQL (INSERT, UPDATE, DELETE) that runs after the hidden code and
  before the answer, so the same query is checked on several sets of data and copying the expected rows does not pass.
- SQL tests that check the state of the database: with the option compare only the output of the test code, only the
  output of the test code (for example SELECT * FROM book ORDER BY id) counts, so INSERT, UPDATE, DELETE and CREATE
  TABLE answers are graded by the result in the database. This also grades schema (DDL) questions.
- Feedback of a failed SQL test lists the missing rows and the rows that should not be there.
- The SQL typing help knows the tables of the hidden prefix (requires tiny_codelab 1.37.0).

## 1.21.0 (2026-12-01)

- Interactive ER diagram in MySQL question editing and attempts: teachers can visually build and edit the hidden SQL
  prefix schema with the ER diagram editor, and students get a Tables / ER diagram switcher in quiz attempts with live
  JOIN highlighting, Schema Linter warnings and bidirectional DDL editing (requires tiny_codelab 1.36.0).

## 1.20.1 (2026-11-30)

- Same as 1.20.0 with a fixed install.xml (a doubled quote in the comment of the rules field stopped a new install).
  Build number raised because 2026120400 was already taken on the Marketplace by a failed upload.

## 1.20.0 (2026-11-30)

- New question option Block pasting and dropping text into the editor: in the attempt the student has to type the
  program, with a short notice when a paste is blocked. A deterrent for tests, not a safeguard, because it works in the
  browser; the similarity report of the class analysis remains the check for copied answers. New field `nopaste`
  (upgrade), string in all 28 languages, tests. Needs the Moodle upgrade.
- Also a PHPUnit and JavaScript test for the limit of Check order (1.19.2).

## 1.19.2 (2026-11-30)

- Check order (Parsons) is limited to 20 asks per user per minute, so the count of lines in place cannot be used to guess
  the solution by trial (new cache `orderchecks`, string `orderchecklimit`).

## 1.19.1 (2026-11-28)

- Export CSV button in the teacher Class work → Analysis tab: downloads a UTF-8 BOM spreadsheet (`codelab-class-analysis.csv`)
  with summary counts, per-test pass rates and all high-similarity submission pairs (with formula-injection escaping).

## 1.19.0 (2026-11-28)

- SQL Tables button in MySQL quiz attempts when the hidden prefix defines tables (CREATE TABLE): students can inspect
  the schema, keys and sample rows without seeing the raw setup SQL (requires tiny_codelab 1.35.0).
- Side-by-side Monaco diff in quiz review: when Moodle's review options allow showing the right answer, a "Compare with
  solution" button compares the student's code against the model solution.

## 1.18.1 (2026-11-27)

- Dark Moodle theme support: question containers, test tables, diffs, Parsons cards, Class work and Analysis panels now
  use Bootstrap 5 CSS variables so they adapt cleanly to dark Moodle themes.

## 1.18.0 (2026-11-24)

- Built-in CodeRunner Moodle XML importer (*More → Import CodeRunner XML*): upload a CodeRunner XML export and convert
  standard C, C++, Python, Java, C#, JavaScript, PHP, Pascal, SQL and other questions directly into the chosen course
  question category, with a summary table of converted and skipped questions.
- Static code constraints and penalties: teachers can set comma-separated forbidden tokens (e.g. `sort, eval`) and
  required tokens (e.g. `for, malloc`) matched outside comments and string literals, with a configurable 0–100% grade
  penalty and clear violation feedback above the test results.

## 1.17.0 (2026-11-23)

- Interface translated into 14 more languages (29 total): Portuguese (Brazil), Turkish, Dutch, Russian, Ukrainian,
  Romanian, Hungarian, Bulgarian, Greek, Albanian, Japanese, Simplified Chinese, Korean and Arabic.
- 17 new question languages on the CodeLab runner (26 server-graded languages total): TypeScript, Bash, Go, Rust, R,
  Ruby, Lua, Kotlin, Perl, Octave, Julia, Scheme, Dart, Scala, Elixir, Swift and Haskell, offered automatically when
  installed on the runner.
- Updated Parsons gap comment masking for Bash, R, Ruby, Perl, Julia and Elixir.
- Requires tiny_codelab 1.24.0.

## 1.16.0 (2026-11-23)

- Unit tests for C, C++ and Python: a test may hold assertions (TEST and ASSERT_EQ) instead of an expected output; a
  failing assertion is shown with its message.
- Similarity of answers: the Analysis tab compares the students' answers by their normalized tokens, so renamed
  variables, comments, spaces and the starter code do not hide a copy. It runs inside Moodle, with no outside service.
- Compiler profile and standard per question for C and C++ (GCC, Clang or MSVC compatibility), kept by backup and
  restore.
- Peak memory beside the run time in the test results and the feedback, with the CodeLab runner 0.13.0 or newer.
- Companion files of a question appear as read-only tabs above the editor.
- Requires tiny_codelab 1.23.0.

## 1.15.0 (2026-11-23)

- Parsons problems: Check order button with optional partial mark for lines in their place (`ordercheck`), and fill-in
  gaps (0 to 10 expressions hidden in solution lines, never in distractors, single-line inputs, `gaps`).
- Input files for questions (`files`): up to 5 input files placed in the working folder before each run (Run, Run tests
  and grading on CodeLab runner 0.10.0, Jobe and Pyodide), shown read-only to students.
- Database upgrade (`2026112904`–`2026112906`): new fields `ordercheck`, `files` and `gaps`.

## 1.14.0 (2026-11-22)

- Time of each test: Run tests and the feedback show how long each test ran, when the CodeLab runner (0.9.0) runs
  it. Jobe reports no times.
- New optional field Time limit per test (s), 0.1 to 30: a test that runs longer fails with "Too slow: 1.42 s, the
  limit is 1 s", also when its output is right. It has no effect on Jobe, and its help says so. The times are kept
  with the results, so a regrade does not change a grade because the server is busier. Database upgrade: new field
  timelimit.
- The interface in 12 more languages: German, French, Spanish, Italian, Portuguese, Polish, Croatian, Bosnian,
  Slovenian, Macedonian, Slovak and Czech (15 with English and Serbian).
- Needs tiny_codelab 1.21.0.

## 1.13.1 (2026-11-22)

- Accessibility: the console of the attempt is a region that can be scrolled with the keyboard; screen readers hear
  the end of a run with the start of its output, and the result of Run tests (2 of 3 tests passed), instead of every
  line while it is written.
- Requires tiny_codelab 1.20.0.

## 1.13.0 (2026-11-22)

- A failed test shows the input, the expected and the actual output side by side, in the attempt and in the
  feedback; the first line that differs is marked, and spaces at the end of a line and line ends are made visible.
- Run tests runs up to three tests at the same time; the results keep the order of the tests, and a compilation error
  or the rate limit is shown once.
- Privacy: the CodeLab runner and Pyodide are declared as places the program is sent to or loaded from.
- Question form: the memory limit says that it does not apply to Java, C# and JavaScript on the runner.

## 1.12.0 (2026-11-22)

- New option AI explanations: with the AI explanations of errors of tiny_codelab 1.19 turned on by the administrator,
  students get a button under a compiler message or an error in the attempt that asks the AI of the site to explain
  it, without writing the fix. Off by default; without it the button is never shown in a quiz. Kept in backup,
  restore, import and export.
- Requires tiny_codelab 1.19.0.

## 1.11.0 (2026-11-22)

- Class work in the quiz: a teacher who may see the reports of the quiz (mod/quiz:viewreports) gets a Class work
  button in a CodeLab question (review of an attempt, preview, manual grading). It shows the last answer of every
  student to that question as a card with the grade, newest first, refreshed every 10 seconds; a long program opens
  with a click, and the names can be hidden for the projector. Previews are left out, separate groups are respected,
  at most 200 answers; students send nothing extra (the answers come from the quiz attempts).
- Analysis tab: for each test how many answers pass it and the three most frequent wrong outputs, the most frequent
  compiler messages, how many answers do not compile, end with an error or go over the time or memory limit, and the
  grades in ten groups. Results come from the results cache of the question; answers not in it are run at most 20 per
  request, the rest follow with the next refresh. Only the version of the question most students got is analysed.
- Web services qtype_codelab_get_class_answers and qtype_codelab_get_class_analysis.
- Requires tiny_codelab 1.18.0.

## 1.10.0 (2026-11-16)

- Grading follows the setting Server for running and grading of tiny_codelab 1.13: on Jobe, on the CodeLab runner
  (no Jobe needed), or Automatic. The CPU time and memory limits of a question also apply on the runner, and are kept
  when Automatic moves a run from an unreachable Jobe to the runner.
- The states quota, suspended and expired of a hosted runner count as the server not being able to check the program:
  the answer is left for the teacher, never graded as wrong.
- Needs tiny_codelab 1.13.0.

## 1.9.0 (2026-11-12)

- Parsons problems: a new option of the question, Answer by putting the lines of the solution in order. Students get
  the lines of the solution, shuffled the same way for each attempt, with the teacher's distractor lines, and put them
  into their program by dragging or with buttons (also by keyboard). In Python they also choose the indentation; in
  the languages with braces it follows the braces. The program goes into the answer, so Run, Step, the tests and the
  grading work as for a written answer.
- New fields parsons and distractors (upgrade step, backup and restore through the extra fields), the module
  qtype_codelab/parsons with Node tests (a new CI job), PHPUnit tests of the lines.
- Needs tiny_codelab 1.8.0 (step back, the memory view and the complexity chart come with it).

## 1.5.0 (2026-11-08)

- Synchronized with tiny_codelab 1.5.0: questions automatically inherit site theme and dark mode preferences. Needs tiny_codelab 1.5.0.

## 1.4.0 (2026-11-07)

- Debugger of Step, as in the algorithm plugins, for Python in the browser and C and C++ on the CodeLab runner
  0.5.0: breakpoints (a click left of the line number; Run stops there), Step over, Step out, automatic steps with a
  speed, the call stack (a frame shows its variables) and a trace table of the values after each step. The hidden code before and after the answer is passed over. Needs tiny_codelab 1.4.0.

## 1.3.0 (2026-11-06)

- SQL questions (MySQL / MariaDB), graded on the CodeLab runner: the code before is the tables and data, a test may
  have a query that checks the tables after the answer, expected outputs come from the solution.
- New comparison: lines in any order (rows of a query without ORDER BY).
- Full screen button in the attempt. Needs tiny_codelab 1.3.0.

## 1.2.0 (2026-11-06)

- Step for C and C++ answers in the attempt when the site has a CodeLab runner; the hidden code before and after
  the answer is passed over. Needs tiny_codelab 1.2.0.

## 1.1.0 (2026-11-06)

- Run in the attempt is interactive for C, C++, Java and C# when the site has a CodeLab runner: the student types the
  input while the program runs. Run the tests and the grade stay on Jobe. Needs tiny_codelab 1.1.0.

## 1.0.0 (2026-11-06)

- First stable release. Needs tiny_codelab 1.0.0. Tested on the CodeRunner questions of three courses converted
  to CodeLab: 1109 of 1111 checked answers of students got the same grade.

## 0.7.0 (2026-11-06)

- Function tests: a test may have test code, for example a call of the function the student writes. It replaces the
  marker {{TEST}} in the code after the answer; a C or C++ program without main gets one around it; other languages
  run it at the end. Run the tests in the attempt works the same way.
- Check CodeLab solutions: a page in the course menu runs the solution of every CodeLab question of the course on its
  tests, with a progress bar, and lists the questions whose solution fails, does not compile or is missing.
- When no test compiles the feedback shows the compiler message once; with test code a single test may fail to compile.

## 0.6.0 (2026-11-06)

- Check with penalties: in Interactive with multiple tries and Adaptive mode, each wrong Check takes the penalty of
  the question off the mark. When Jobe cannot check the program during Check, the try does not count and the student
  is asked to check again. The feedback lists the visible tests and gives the hidden tests only as a count.
- Output comparison: exactly, spaces at the end do not count, numbers with a tolerance (absolute or relative), or a
  regular expression per test. Questions with *ignore trailing spaces* off become *exactly* on upgrade.
- The solution must pass the tests when the question is saved, unless *Save even if the solution fails the tests* is
  ticked; when Jobe cannot be reached the question is saved without the check.
- CPU time and memory limit per question, with largest values in the new settings of the question type.

## 0.5.0 (2026-11-06)

- The language menu of the question offers only the languages that can run on the site; a question keeps its own.
  When the Jobe server does not have the language, the attempt waits for the teacher. Needs tiny_codelab 0.6.0.

## 0.4.0 (2026-11-06)

- Python typing help from Jedi in the answer. Needs tiny_codelab 0.5.0.

## 0.3.0 (2026-11-06)

- JavaScript (Node.js), Pascal and PHP questions.
- Python answers can run in the browser: Run with `input()` in the console, and Step line by line with the variables.
  The hidden code before and after the answer is passed over. The tests and the grade still come from Jobe.
- Needs tiny_codelab 0.4.0.

## 0.2.0 (2026-11-06)

- Tests with input, expected output, hidden and weight; the grade is computed on Jobe and cached.
- Expected outputs filled from the solution, hidden code before and after the answer, Monaco in the form and the
  attempt, Run the tests in the attempt, backup and restore, privacy provider.

## 0.1.0 (2026-11-05)

- First skeleton of the plugin.

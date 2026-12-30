# CodeLab question type (qtype_codelab)

**Website:** [CodeLab on CodeLab Edu](https://codelabedu.com/) · [playground](https://play.codelabedu.com) · [free question packs](https://codelabedu.com/packs)

[![Moodle Plugin CI](https://github.com/blagojevicboban/moodle-qtype_codelab/actions/workflows/ci.yml/badge.svg)](https://github.com/blagojevicboban/moodle-qtype_codelab/actions/workflows/ci.yml)
[![Moodle](https://img.shields.io/badge/Moodle-4.5%20to%205.3-orange.svg)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-purple.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-GPL%20v3-blue.svg)](LICENSE)

A programming question for Moodle quizzes. The student writes a program in the code editor of VS Code
([Monaco](https://microsoft.github.io/monaco-editor/)). The program is run on the teacher's tests on a
[Jobe](https://github.com/trampgeek/jobe) server, and the grade is the weighted share of the tests it passes.

Languages (**26 server-graded languages**): **C**, **C++**, **Python**, **Java**, **C#**, **JavaScript** (Node.js),
**Pascal**, **PHP**, **MySQL (MariaDB)**, **TypeScript**, **Bash**, **Go**, **Rust**, **R**, **Ruby**, **Lua**,
**Kotlin**, **Perl**, **Octave**, **Julia**, **Scheme**, **Dart**, **Scala**, **Elixir**, **Swift** and **Haskell**
(each offered automatically when installed on the server).

> Status: **stable**.

> **Live demo:** [demo.codelabedu.com](https://demo.codelabedu.com) (look around as a guest, or use `teacher` / `student` with password `Demo-2026`; reset every night)

> **Video:** [CodeLab for Moodle — Live Coding, Debugger, Memory View & Auto-Grading](https://youtu.be/gtgCy4W-2Dc)

![CodeLab for Moodle interactive demo](docs/screenshots/hero.gif)

## Screenshots

| HTML / CSS / JS Quiz Question | Answer Timeline & Test Results |
|---|---|
| ![Web question grading](docs/screenshots/web-question.png) | ![Answer timeline](docs/screenshots/answer-timeline.png) |

![Visual Debugger & Memory View](docs/screenshots/binary-tree.png)

## The teacher sets

- the language (only those that can run on the site are offered), the starting code and a model solution;
- **tests**, each with:
  - the input;
  - the expected output;
  - test code (optional), for questions where the student writes a function: for example
    `printf("%d\n", zbir(2, 3));`. It replaces the marker `{{TEST}}` in the code after the student's program; without
    the marker, a C or C++ program without `main` gets one around the test code, and other languages run it at the end;
  - hidden or not (students see only how many hidden tests passed);
  - a weight.

  An empty expected output is filled in when the question is saved, by running the solution. The solution must
  also pass the tests that have an expected output, or the question is not saved (unless *Save even if the solution
  fails the tests* is ticked; when Jobe cannot be reached the question is saved without the check);
- **function tests**: in C, C++, Python, Java, C#, JavaScript and TypeScript the test code can use assertions
  (`ASSERT_EQ`, `assert_eq`, `assertEq`, `AssertEq` and others), which compare the result of a call; the fields
  function, arguments and expected result of the form write one. In Java and C# the answer is methods or classes;
- tests of a **Node.js HTTP server** (JavaScript and TypeScript, CodeLab runner 0.32.0 or later): test code such as
  `expect((await request('GET', '/api')).status).toBe(200);` sends requests to the server the program starts;
- **hidden code before and after** the student's code, for example the `class` and `Main` around a few statements;
- how outputs are compared:
  - **exactly**;
  - **spaces at the end do not count** (the default): trailing spaces and empty lines at the end are ignored;
  - **numbers with a tolerance**: word by word, numbers may differ by the tolerance (absolute, or relative to the larger
    number; 0.001 by default), so `3.14159` matches `3.1416`;
  - **regular expression**: the expected output of each test is a PCRE pattern that must match the whole output;
  - **checker script**: a function of yours says how right the output is, see [Checker script](#checker-script);
- an **output file** of a test: its name and expected content; the test passes when the output and the file the program
  wrote are both right (compared in the same way). An empty content is filled in from the solution. Only for programs
  graded on the CodeLab runner (not SQL or HTML), since Jobe returns no files. A **binary** file (CodeLab runner 0.48.0)
  is written as hexadecimal digits, `01 00 C0 3F`, and compared byte by byte; input files can be binary in the same way;
- a **time limit per test** in seconds (0.1 to 30): with the CodeLab runner 0.9.0 or later, Run tests and the feedback
  show the time of each test, and a test over the limit fails as too slow; Jobe reports no times, so there the field
  has no effect;
- a **CPU time limit** and a **memory limit** for grading, when the defaults are not enough (the administrator sets
  the largest values, 10 s and 2000 MB by default, in the settings of the question type);
- whether typing help is turned off, for tests.

A question without tests is graded by the teacher.

## Checker script

For tasks with more than one right output (any topological order, any shortest path) and for a part of the mark, choose
*Checker script* in *Comparing the output* and write a function in Python or JavaScript:

```python
def check(stdin, actual, expected):
    want = sorted(expected.split())
    got = sorted(actual.split())
    if len(got) != len(want):
        return 0, f"Print {len(want)} numbers."
    right = sum(a == b for a, b in zip(got, want))
    return right / len(want), f"{right} of {len(want)} numbers are right"
```

- It returns `True` or `False`, a number from 0 to 1 (the part of the weight of the test), or a number and a message for
  the student (plain text, up to 500 characters). In JavaScript the number and the message are an array.
- It runs once for all tests, after the student's program and apart from it, for at most 5 seconds of CPU time. The
  output of the student is only data: do not pass it to `eval`.
- Only programs that end normally are checked. Tests with assertions work as before, and an output file is compared as text.
- Students never see the script. They see its messages for the visible tests, also at *Run the tests*.
- When the script fails (an exception, no number, too much time), the teacher grades the answer and sees why in the review.
- Not for SQL and HTML/CSS/JS. Each new answer uses one more run on the server.

## Parameters

With **Parameters** every student gets the question with other values. Write one parameter per line and put its mark, the
name in double braces, wherever the value belongs:

```text
k = 3..9
lo, hi = 10, 50 | 20, 80 | 100, 200
op, word = +, sum | *, product
```

Question text: *Print the {{word}} of the numbers divisible by {{k}}, from {{lo}} to {{hi}}.*

- `3..9` is a range of whole numbers, `0..100 step 10` a range with a step. `|` separates the values of a list, and commas
  separate values that go together. Write a value with a comma, a bar or spaces around it in double quotes: `"," | ";"`.
  At most 10 names; a line that starts with `#` is a comment.
- The marks work in the question text, the general feedback, the hints, all code fields, the distractors, the tests, the
  text of the input files and the checker script. Other text in double braces stays as it is; the form lists it, so that
  you see a typing error.
- 2 to 20 **variants** are made when you save, and the form shows them; *New values* chooses others. Leave the expected
  outputs empty: the solution computes them for each variant. An expected output that you write is the same for all, with
  the marks replaced. The solution must pass every variant. The variants times the tests may be at most 200.
- A program without input needs no test: with a solution and no tests, one test compares the output with the output of the
  solution. To grade the answers yourself, leave the solution empty too.
- When the server cannot compute an expected output, the question is not saved.
- The quiz gives each student a variant at random, and another one in a new attempt. With 10 variants two students have the
  same one in about 1 of 10 cases, with 20 in 1 of 20.
- If you change the values and regrade with the new version, attempts whose values are no longer there are not regraded.
- Import and restore bring the outputs with them and run nothing. A version before 1.38.0 shows the marks as they are.

## Code quality of C and C++

A program can pass all tests and still read outside an array. Under **Tests** choose how much of the mark is taken for:

- **memory errors**: the tests run once more with AddressSanitizer and UndefinedBehaviorSanitizer. Reading or writing outside
  an array, using freed memory, a null pointer, signed overflow and division by zero count. Memory leaks do not count, nor
  does a program that only needs more stack or memory in this mode;
- **compiler warnings**: `-Wall`, only in the lines of the student and not in your hidden code.

The part is taken from the mark for the tests, once for each kind, whatever the number of errors. Both together take their
sum. Students read this before they answer, and *Run the tests* shows the line and the reason. A hidden test that finds a
memory error takes the mark too, and the review then shows only the line and the kind of the error.

The checks need the CodeLab runner in the settings of CodeLab for TinyMCE, also when Jobe grades the tests; the warnings need
runner 0.39.0. Your solution must pass them. When the runner does not answer, the answer waits for your grade. The memory
errors double the number of runs on the server.

## The student

- writes the program in the code editor, with typing help;
- can **Run** it with their own input, and **Run the tests** to check the tests that are not hidden (up to three at
  the same time); a failed test shows the input, the expected and the actual output side by side, with the first line
  that differs marked, also in the feedback;
- for Python, in browsers that support it, can run the program in the browser: `input()` asks in the console, and
  **Step** goes line by line with the variables. The hidden code is passed over, and the student's lines are marked.
  Python answers also get typing help from Jedi.

## Grading

- The grade is computed on the server only, on Jobe or the CodeLab runner. The browser never sends a grade.
- Results are cached by program and tests, so the review and regrading do not load the server again.
- When the server cannot check the program (it is down, busy, over a quota or not set up) at the final submit, the answer waits for grading
  by the teacher. During Check the try does not count (see below).
- Backup and restore keep all the settings and tests.

## SQL questions

With a CodeLab runner that has MariaDB, questions can be in **MySQL (MariaDB)**. The *code before* holds the tables
and data; the student writes the SQL; a test may have *test code*, a query that checks the tables after the answer
(for INSERT, UPDATE, DELETE). Expected outputs come from the solution, as the result tables of the mysql client.
Choose *Lines in any order* when the rows of the result may come in any order (a query without ORDER BY).

## C# questions with a database (ADO.NET)

With a CodeLab runner 0.49.0 or newer that has MariaDB, a **C#** question can have a **Database of the program (SQL)**: the SQL
that makes the tables and data, with an ER diagram under it. In each test the program gets a database of its own, made by this
SQL and then by the **Data for this test (SQL)**, and connects to it with `MySqlConnector`:

```csharp
using (var connection = new MySqlConnection(Environment.GetEnvironmentVariable("CODELAB_DB")))
{
    connection.Open();
    // MySqlCommand, MySqlDataReader, ...
}
```

The output of the program is compared, as in other questions: to check INSERT, UPDATE or DELETE, let the *code after* read
the table and print it. Different data in each test keeps an answer that only prints the expected rows from passing.
Students see the tables (button *Tables*), but not the data of hidden tests. These programs are graded on the runner, also on
a site that grades with Jobe.

## Parsons problems

With **Answer by putting the lines of the solution in order** the student does not type the program: the lines of the
solution come shuffled (the same order each time the attempt is opened), mixed with the **distractor lines** of the
teacher (one per line, e.g. a wrong condition), and the student drags them into *Your program* or clicks them, and
moves them with the buttons (also by keyboard). In Python the student also sets the indentation; in C, C++, Java, C#
and the others the indentation follows the braces. The program made of the lines is the answer: Run, Step and the
tests use it, and it is graded by the tests as any other answer. The question needs a solution.

## Code before and after, locked

The **prefix** and the **suffix** are hidden by default and added when the program runs. With **Show the code before and
after** (Advanced) students see them as locked lines around the place where they write: they can read them but not
change them, and the answer is only their own lines. Not for SQL, Parsons problems, Find the bug and questions with files.

## Run the tests of one function

When the visible tests have test code (`assert_eq(add(1, 2), 3)`), a small link stands in the editor above each function,
method or class that they call, with the numbers of its tests: *Run the tests: 1, 3*. It runs only those tests; the button
**Run the tests** still runs all of them. In C, C++, Python, Java, C#, JavaScript and TypeScript. Hidden tests are not
counted in the links, and the grade does not change.

## Fill in the blanks

Write a whole program in **Starting code** and put `{{BLANK}}` alone on a line wherever students should write:

```python
def factorial(n):
    result = 1
    {{BLANK}}
    return result

{{BLANK}}
print(factorial(n))
```

Students see the program with those places empty (the indentation of the mark is kept) and can write any number of lines
in each; the other lines are locked. The **solution** is the same program with the places filled in. The answer is the
whole program and is graded by the tests; every place needs code before the answer counts as complete. The forbidden and
required words are looked for only in the places. The given code is checked on the server: an answer in which it was
changed is not run and waits for the teacher. The same happens when you change the given code of a question and regrade
old answers. Not with Find the bug; a Parsons problem does not use the starting code.

## Predict the output

With **Predict the output** the *starting code* is a program that students read, and they write what it prints for the
input of each test. A program without input needs no test. Leave the expected outputs empty to take them from the program
when you save; if you write them, they are checked with the program. All tests are shown with their inputs, also the hidden
ones, and each counts by its weight. Outputs are compared as in the other questions, but a regular expression and lines in
any order become the usual comparison; an empty line or a line end after the last line does not count.

Students cannot run the program in the question before they finish. In the review, where the review options show the right
answer, they see the right output next to their own and can run the program or go through it with **Step**. The grade is a
comparison of text, so no server is used when students submit. Not for SQL and HTML/CSS/JS, and not together with a Parsons
problem or Find the bug. *Class work* does not show the answers to these questions yet.

## Find the bug

With **Find the bug** the *template* is the program with one bug and the *solution* is the correct program. The student
sees the lines of the template, chooses the line with the bug and fixes the program in the editor. Half of the mark is
for the right line and half for a fix that passes the tests, so the tests must tell the two programs apart. In the form
enter the number of the line with the bug; if you leave it empty, the form shows the lines where the template and the
solution differ. It cannot be combined with a Parsons problem.

The student can also click left of the line numbers of the editor to choose the line (a tap on a phone, Alt+M for the line
of the cursor). The mark follows its line while the program is edited, and the buttons stay as the other way to answer.
This needs tiny_codelab 1.51.0.

## Command line arguments

Each test can have Arguments of the program, one per line (at most 16, each up to 256 characters; not for SQL). C and C++
read them as argv, Java and C# as args, Python as sys.argv. This is how a task like "read the file named on the command
line" is graded. The student can also type arguments for Run in the editor. Needs tiny_codelab 1.52.1.

## Tests and copying

The option **Block pasting and dropping text into the editor** (in the question form, next to code completion) makes
the student type the program: pasting and dropping are blocked in the attempt, with a short notice, while typing, undo
and moving lines inside the editor still work. It discourages copying from other pages in a test, but it runs in the
browser and cannot stop a student who turns scripts off, so use it together with the **similarity report** of the
class analysis (Class work, Analysis, also as a CSV export), which lists the pairs of very similar answers of a quiz.

## Check with penalties

In the quiz settings, under *Question behaviour*, choose **Interactive with multiple tries** or **Adaptive mode**.
The student then has a **Check** button: the program is run on all tests, and the feedback lists the visible tests
with their output and gives the hidden tests only as a count. Each wrong Check takes the *Penalty for each incorrect
try* of the question off the mark (for example 10 %: a right answer at the second try gets 0.9). In Interactive mode
the number of tries is the number of hints plus one.

If Jobe cannot check the program during Check, the try does not count: the student sees a message and presses Check
again. Only at the final submit does such an answer wait for the teacher.

## Class work in a quiz

A teacher who may see the reports of the quiz gets a **Class work** button in a CodeLab question (review of an attempt,
preview, manual grading): the last answer of every student as a card with the grade, newest first, refreshed every 10
seconds, with **Hide names** for the projector. The **Analysis** tab shows how many answers pass each test, the most
frequent wrong outputs and compiler messages, how many answers do not compile, end with an error or go over a limit,
and the grades in ten groups. Previews are left out and separate groups are respected; the answers come from the
quiz attempts, so students send nothing extra.

## AI explanations

With the option **AI explanations** of a question and the AI explanations of errors turned on in tiny_codelab (1.19,
with an AI provider of the site), students get a button under a compiler message or an error in the attempt that asks
the AI to explain it; the AI is told never to write the fix. Without the option the button is never shown in a quiz.

## Check all solutions of a course

Teachers who can edit questions find **Check CodeLab solutions** in the course menu (*More*). The page runs the
solution of every CodeLab question in the question banks of the course on its tests, one by one with a progress bar,
and lists first the questions whose solution fails, does not compile or is missing, with a link to edit each. Use it
after a change on the Jobe server or after a restore.

## Manual

The [CodeLab manual](https://github.com/blagojevicboban/moodle-tiny_codelab/blob/main/docs/MANUAL.md) covers the three plugins for teachers, students and administrators.

## Installation

1. Install **tiny_codelab** first, then **filter_codelab** and **qtype_codelab**.
2. In the settings of tiny_codelab, set your Jobe server (address and API key) or a
   [CodeLab runner](https://github.com/blagojevicboban/codelab-runner) 0.8.0+, and choose it in *Server for running and
   grading*. *Test the servers* on the same page checks them.
3. **Important: switch the filter on.** Go to *Site administration → Plugins → Filters → Manage filters* and set
   **CodeLab** to **On**. Until the filter is on, readers see the examples as plain code: they cannot edit or run them.

## Requirements

- Moodle 4.5 to 5.3
- PHP 8.2+
- [tiny_codelab](https://github.com/blagojevicboban/moodle-tiny_codelab) 1.20.0 or newer, installed first, with a Jobe
  server or a CodeLab runner in its settings

## The CodeLab plugins

| Plugin | What it does |
|---|---|
| [tiny_codelab](https://github.com/blagojevicboban/moodle-tiny_codelab) | Inserts examples in the TinyMCE editor; the core of the others |
| [filter_codelab](https://github.com/blagojevicboban/moodle-filter_codelab) | Turns examples into code editors that readers can edit and run |
| **qtype_codelab** (this plugin) | Programming question: the student's program is graded on the teacher's tests |

## Privacy

The answers are stored like any quiz answer. Programs and their input are sent to the server set by the administrator
(Jobe or the CodeLab runner, own or hosted) to be compiled and run.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

## License

GNU GPL v3 or later. © 2026 Boban Blagojević

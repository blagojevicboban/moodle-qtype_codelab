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
 * Strings for component 'qtype_codelab', language 'el'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Προσθήκη {no} ακόμη δοκιμών';
$string['aihints'] = 'Εξηγήσεις AI';
$string['aihints_help'] = 'Όταν οι εξηγήσεις σφαλμάτων από AI του CodeLab για TinyMCE έχουν ενεργοποιηθεί από τον διαχειριστή, οι μαθητές βλέπουν ένα κουμπί κάτω από ένα μήνυμα μεταγλωττιστή ή σφάλμα του προγράμματός τους που ζητά από την AI του ιστοτόπου να το εξηγήσει. Η AI έχει οδηγία να μη γράφει ποτέ τη διόρθωση. Χωρίς αυτή την επιλογή, το κουμπί δεν εμφανίζεται ποτέ σε κουίζ.';
$string['aihints_label'] = 'Οι μαθητές μπορούν να ζητούν από την AI να εξηγήσει ένα μήνυμα μεταγλωττιστή ή ένα σφάλμα';
$string['answer'] = 'Πρόγραμμα';
$string['answerlabel'] = 'Το πρόγραμμά σας ({$a})';
$string['assist'] = 'Βοήθεια πληκτρολόγησης';
$string['badargs'] = 'Έως 16 ορίσματα, ένα ανά γραμμή, το καθένα έως 256 χαρακτήρες· η SQL δεν έχει.';
$string['badlimit'] = 'Δώστε έναν ακέραιο από 1 έως {$a} ή αφήστε το κενό για την προεπιλογή.';
$string['badregex'] = 'Αυτή δεν είναι έγκυρη κανονική έκφραση.';
$string['badtimelimit'] = 'Δώστε αριθμό δευτερολέπτων από 0.1 έως 30 ή αφήστε το κενό για χωρίς όριο.';
$string['badtolerance'] = 'Δώστε έναν αριθμό 0 ή μεγαλύτερο, για παράδειγμα 0.001.';
$string['blanks_changed'] = 'Το δοσμένο μέρος του προγράμματος δεν είναι όπως ήταν.';
$string['blanks_instruction'] = 'Γράψε τον κώδικά σου στα κενά σημεία. Το υπόλοιπο πρόγραμμα είναι δοσμένο και δεν αλλάζει.';
$string['blanks_misplaced'] = 'Γράψτε το {{BLANK}} μόνο του στη γραμμή. Δεν χρησιμοποιείται μαζί με την εύρεση σφάλματος.';
$string['blanks_solution'] = 'Η λύση πρέπει να είναι ολόκληρος ο αρχικός κώδικας, με άλλες γραμμές μόνο στις θέσεις του {{BLANK}}.';
$string['blanks_unfilled'] = 'Γράψε κώδικα σε κάθε κενό σημείο του προγράμματος.';
$string['bugline'] = 'Γραμμή με το σφάλμα';
$string['bugline_help'] = 'Ο αριθμός της γραμμής του προτύπου (του προγράμματος με το σφάλμα) στην οποία βρίσκεται το σφάλμα, μετρώντας από το 1. Οι φοιτητές επιλέγουν αυτή τη γραμμή ανάμεσα στις γραμμές του προτύπου.';
$string['bugsafe'] = 'Γραμμές που δεν είναι το σφάλμα';
$string['bugsafe_help'] = 'Γραμμές του προτύπου που σίγουρα δεν είναι το σφάλμα, για παράδειγμα 1-3, 7. Οι μαθητές τις βλέπουν κλειδωμένες και δεν μπορούν να τις αλλάξουν, άρα έχουν λιγότερες γραμμές να υποπτευθούν· η γραμμή με το σφάλμα μένει ελεύθερη. Αφήστε κενό για να μην κλειδωθεί τίποτα.';
$string['bugsafebug'] = 'Η γραμμή {$a} είναι η γραμμή με το σφάλμα: δεν μπορεί να κλειδωθεί.';
$string['bulkcheck'] = 'Έλεγχος λύσεων CodeLab';
$string['bulkcheck_again'] = 'Έλεγχος ξανά';
$string['bulkcheck_bank'] = 'Τράπεζα ερωτήσεων';
$string['bulkcheck_done'] = 'Ελέγχθηκαν {$a->total} ερωτήσεις: {$a->ok} περνούν όλες τις δοκιμές τους, {$a->problems} χρειάζονται προσοχή.';
$string['bulkcheck_finished'] = 'Ολοκληρώθηκε.';
$string['bulkcheck_intro'] = 'Η λύση καθεμιάς από τις {$a} ερωτήσεις CodeLab στις τράπεζες ερωτήσεων αυτού του μαθήματος εκτελείται στον διακομιστή Jobe στις δοκιμές της ερώτησής της, μία προς μία. Οι ερωτήσεις των οποίων η λύση αποτυγχάνει, δεν μεταγλωττίζεται ή λείπει εμφανίζονται πρώτες. Τα αποτελέσματα λύσεων που ελέγχθηκαν προηγουμένως λαμβάνονται από την κρυφή μνήμη.';
$string['bulkcheck_none'] = 'Δεν υπάρχουν ερωτήσεις CodeLab στις τράπεζες ερωτήσεων αυτού του μαθήματος.';
$string['bulkcheck_progress'] = 'Έλεγχος {$a->done} από {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Αποτέλεσμα';
$string['bulkcheck_start'] = 'Έναρξη ελέγχου';
$string['cachedef_orderchecks'] = 'Χρόνοι των τελευταίων ελέγχων της σειράς και των εξόδων, για το όριο ανά λεπτό';
$string['cachedef_results'] = 'Αποτελέσματα δοκιμών των υποβληθέντων προγραμμάτων';
$string['check_compile'] = 'Δεν μεταγλωττίζεται';
$string['check_failed'] = 'Περνά {$a->passed} από {$a->total} δοκιμές';
$string['check_jobe'] = 'Ο Jobe δεν μπόρεσε να το εκτελέσει';
$string['check_nosolution'] = 'Χωρίς λύση';
$string['check_notests'] = 'Χωρίς δοκιμές (βαθμολογείται από τον εκπαιδευτικό)';
$string['check_ok'] = 'Περνά όλες τις δοκιμές ({$a->total})';
$string['checker'] = 'Σενάριο ελέγχου';
$string['checker_empty'] = 'Γράψτε το σενάριο ελέγχου.';
$string['checker_error'] = 'Το σενάριο ελέγχου δεν λειτουργεί: {$a}';
$string['checker_help'] = 'Μια συνάρτηση <code>check(stdin, actual, expected)</code> που παίρνει την είσοδο ενός ελέγχου, την έξοδο του προγράμματος και την αναμενόμενη έξοδο. Επιστρέφει True ή False, έναν αριθμό από 0 έως 1 (το μέρος των βαθμών του ελέγχου) ή έναν αριθμό και ένα μήνυμα για τον μαθητή. Το σενάριο εκτελείται στον διακομιστή μετά το πρόγραμμα του μαθητή, το πολύ 5 δευτερόλεπτα για όλους τους ελέγχους μαζί. Οι μαθητές δεν το βλέπουν ποτέ, παρά μόνο τα μηνύματά του για τους ελέγχους που δεν είναι κρυφοί. Όταν το σενάριο αποτύχει, την απάντηση τη βαθμολογεί ο εκπαιδευτικός.';
$string['checker_language'] = 'Οι ερωτήσεις SQL και HTML δεν μπορούν να χρησιμοποιήσουν σενάριο ελέγχου.';
$string['checker_limit'] = 'Πάρα πολλοί έλεγχοι της εξόδου σε ένα λεπτό. Περιμένετε λίγο και δοκιμάστε ξανά.';
$string['checker_noresult'] = 'Το σενάριο τελείωσε χωρίς αποτέλεσμα.';
$string['checker_unavailable'] = 'Οι έξοδοι δεν μπόρεσαν να ελεγχθούν τώρα. Δοκιμάστε ξανά σε λίγο· αυτό δεν αλλάζει τον βαθμό σας.';
$string['checkerlang'] = 'Γλώσσα του σεναρίου ελέγχου';
$string['checkfailed'] = 'Το πρόγραμμα δεν μπόρεσε να ελεγχθεί στον διακομιστή (Jobe), οπότε αυτή η προσπάθεια δεν μετράει. Πατήστε Έλεγχος ξανά σε λίγο.';
$string['checkorder'] = 'Έλεγχος σειράς';
$string['classanalysis'] = 'Ανάλυση';
$string['classanswers'] = 'Απαντήσεις';
$string['classempty'] = 'Δεν υπάρχουν απαντήσεις ακόμη.';
$string['classemptyoutput'] = '(χωρίς έξοδο)';
$string['classexportcsv'] = 'Εξαγωγή CSV';
$string['classgrades'] = 'Βαθμοί (ποσοστό)';
$string['classhidenames'] = 'Απόκρυψη ονομάτων';
$string['classmessages'] = 'Πιο συχνά μηνύματα μεταγλωττιστή';
$string['classnotgraded'] = 'χωρίς βαθμό';
$string['classother'] = '{$a} απαντήσεις σε άλλες εκδόσεις της ερώτησης δεν αναλύονται.';
$string['classpending'] = '{$a} ακόμη απαντήσεις ελέγχονται· η ανάλυση εμπλουτίζεται σε λίγο.';
$string['classshownames'] = 'Εμφάνιση ονομάτων';
$string['classsimilar'] = 'Παρόμοιες υποβολές';
$string['classsimilarnote'] = 'Συγκρίνονται τοπικά βάσει δομής κώδικα (αγνοώντας ονόματα μεταβλητών, κενά, σχόλια και αρχικό κώδικα)· εξετάστε τις απαντήσεις πριν αποφασίσετε.';
$string['classsimilarpart'] = 'Γραμμές {$a->a} της πρώτης και {$a->b} της δεύτερης ({$a->percent} %)';
$string['classstudent'] = 'Μαθητής {$a}';
$string['classsummary'] = 'Απαντήσεις: {$a->answers} · δεν μεταγλωττίζονται: {$a->compile} · σφάλμα σε δοκιμή: {$a->runtime} · υπέρβαση ορίου χρόνου ή μνήμης: {$a->timelimit}';
$string['classtest'] = 'Δοκιμή {$a->n}: περνούν {$a->passed} από {$a->total}';
$string['classtesthidden'] = 'Δοκιμή {$a->n} (κρυφή): περνούν {$a->passed} από {$a->total}';
$string['classunchecked'] = '{$a} απαντήσεις δεν μπόρεσαν να ελεγχθούν από τον διακομιστή.';
$string['classwork'] = 'Εργασία τάξης';
$string['classwrong'] = 'Συχνές λανθασμένες έξοδοι:';
$string['codeheader'] = 'Κώδικας';
$string['collapseall'] = 'Σύμπτυξη όλων';
$string['compare'] = 'Σύγκριση εξόδου';
$string['compare_help'] = 'Πώς συγκρίνεται η έξοδος του προγράμματος με την αναμενόμενη έξοδο κάθε δοκιμής.

* **Ακριβώς**: μετράει κάθε χαρακτήρας.
* **Τα κενά στο τέλος δεν μετρούν**: τα κενά στο τέλος των γραμμών και οι κενές γραμμές στο τέλος παραλείπονται.
* **Γραμμές με οποιαδήποτε σειρά**: όπως το προηγούμενο, αλλά οι γραμμές μπορούν να εμφανίζονται με οποιαδήποτε σειρά, για ερωτήματα SQL χωρίς ORDER BY.
* **Αριθμοί με ανοχή**: οι έξοδοι συγκρίνονται λέξη προς λέξη, και δύο αριθμοί θεωρούνται ίσοι όταν διαφέρουν το πολύ όσο η ανοχή (απόλυτη ή σχετική ως προς τον μεγαλύτερο αριθμό). Τα κενά και οι αλλαγές γραμμής μεταξύ των λέξεων δεν μετρούν.
* **Κανονική έκφραση**: η αναμενόμενη έξοδος κάθε δοκιμής είναι μια κανονική έκφραση (PCRE) που πρέπει να ταιριάζει με ολόκληρη την έξοδο, για παράδειγμα <code>Sum: [0-9]+</code>. Οι κενές αναμενόμενες έξοδοι συμπληρώνονται από τη λύση ως μοτίβα που ταιριάζουν μόνο με τη συγκεκριμένη έξοδο.
* **Σενάριο ελέγχου**: ένα δικό σας σενάριο ορίζει πόσο σωστή είναι η έξοδος, για ασκήσεις με περισσότερες από μία σωστές εξόδους και για μέρος των βαθμών.';
$string['comparison_checker'] = 'Σενάριο ελέγχου';
$string['comparison_exact'] = 'Ακριβώς';
$string['comparison_numbers'] = 'Αριθμοί με ανοχή';
$string['comparison_regex'] = 'Κανονική έκφραση';
$string['comparison_spaces'] = 'Τα κενά στο τέλος δεν μετρούν';
$string['comparison_unordered'] = 'Γραμμές με οποιαδήποτε σειρά (γραμμές SQL)';
$string['compileerror'] = 'Το πρόγραμμα δεν μεταγλωττίζεται:';
$string['cputime'] = 'Όριο χρόνου CPU (δευτερόλεπτα)';
$string['cputime_help'] = 'Μέγιστος χρόνος CPU για μία εκτέλεση δοκιμής κατά τη βαθμολόγηση της απάντησης. Κενό: η ρύθμιση του προσθέτου επεξεργαστή CodeLab (5 δευτερόλεπτα αν δεν έχει αλλάξει). Το πολύ {$a} δευτερόλεπτα (ορίζεται από τον διαχειριστή). Η Εκτέλεση και η Εκτέλεση δοκιμών στην προσπάθεια διατηρούν τη ρύθμιση του ιστοτόπου.';
$string['distractors'] = 'Παραπλανητικές γραμμές';
$string['distractors_help'] = 'Γραμμές που αναμειγνύονται με τις γραμμές της λύσης αλλά δεν ανήκουν σε αυτή, μία ανά γραμμή (για παράδειγμα μια λανθασμένη συνθήκη ή μια περιττή γραμμή). Οι μαθητές που τις χρησιμοποιούν δεν περνούν τις δοκιμές.';
$string['expandall'] = 'Ανάπτυξη όλων';
$string['failed'] = 'Απέτυχε';
$string['findbug'] = 'Βρες το σφάλμα';
$string['findbug_help'] = 'Το πρότυπο είναι το πρόγραμμα με ένα σφάλμα και η λύση είναι το σωστό πρόγραμμα. Οι φοιτητές επιλέγουν τη γραμμή με το σφάλμα και διορθώνουν το πρόγραμμα. Οι μισοί βαθμοί δίνονται για τη σωστή γραμμή και οι μισοί για διόρθωση που περνά τα τεστ. Τα τεστ πρέπει να ξεχωρίζουν τα δύο προγράμματα.';
$string['findbug_instruction'] = 'Αυτό το πρόγραμμα έχει ένα σφάλμα. Επιλέξτε τη γραμμή που το περιέχει και μετά διορθώστε το πρόγραμμα στον επεξεργαστή παρακάτω.';
$string['findbug_label'] = 'Οι φοιτητές βρίσκουν τη γραμμή με το σφάλμα και τη διορθώνουν';
$string['findbug_legend'] = 'Γραμμή με το σφάλμα';
$string['findbug_line'] = 'Γραμμή {$a}';
$string['findbug_lineright'] = 'Βρήκατε τη γραμμή με το σφάλμα.';
$string['findbug_linewrong'] = 'Το σφάλμα βρίσκεται στη γραμμή {$a}.';
$string['findbug_noline'] = 'Επιλέξτε τη γραμμή με το σφάλμα.';
$string['findbugbadline'] = 'Εισαγάγετε μια γραμμή του προτύπου, από 1 έως {$a}.';
$string['findbugbadlinesuggest'] = 'Εισαγάγετε τη γραμμή με το σφάλμα. Το πρότυπο και η λύση διαφέρουν στη γραμμή: {$a}.';
$string['findbugnosolution'] = 'Μια ερώτηση «Βρες το σφάλμα» χρειάζεται το σωστό πρόγραμμα ως λύση.';
$string['findbugnotemplate'] = 'Μια ερώτηση «Βρες το σφάλμα» χρειάζεται το πρότυπο: το πρόγραμμα με το σφάλμα.';
$string['findbugnotests'] = 'Μια ερώτηση «Βρες το σφάλμα» χρειάζεται τουλάχιστον ένα τεστ.';
$string['gaps'] = 'Κενά συμπλήρωσης';
$string['gaps_help'] = 'Αριθμός εκφράσεων που κρύβονται ως κενά συμπλήρωσης στις γραμμές ενός προβλήματος Parsons (0 μόνο για διάταξη). Οι μαθητές τα συμπληρώνουν καθώς βάζουν τις γραμμές στη σειρά.';
$string['gaps_none'] = '0 (μόνο διάταξη)';
$string['generator'] = 'Γεννήτρια εισόδων (Python)';
$string['generator_help'] = 'Λίγες γραμμές Python που τυπώνουν μία τυχαία είσοδο της άσκησης. Ο Έλεγχος με τυχαίες εισόδους την εκτελεί 20 φορές με άλλο σπόρο, τρέχει τη λύση αναφοράς σε κάθε είσοδο και δείχνει πού αποτυγχάνει. Η γεννήτρια δεν αποθηκεύεται.';
$string['hiddensummary'] = 'Κρυφές δοκιμές που πέρασαν: {$a->passed} από {$a->total}';
$string['history'] = 'Ιστορικό γραφής';
$string['history_help'] = 'Όσο ο μαθητής απαντά, στιγμιότυπα του κώδικα κρατούνται με την προσπάθεια: κάθε 25 δευτερόλεπτα όταν ο κώδικας αλλάζει, αμέσως όταν εισάγονται πάνω από 50 χαρακτήρες μαζί και σε κάθε Εκτέλεση και Έλεγχο. Στην αναθεώρηση οι διδάσκοντες που βλέπουν τις αναφορές του κουίζ βλέπουν χρονολόγιο με σημειωμένες τις μεγάλες εισαγωγές. Οι μαθητές ενημερώνονται.';
$string['history_label'] = 'Καταγραφή του τρόπου γραφής της απάντησης (χρονολόγιο στην αναθεώρηση)';
$string['historychecks'] = 'Έλεγχοι';
$string['historycode'] = 'Κώδικας στο επιλεγμένο στιγμιότυπο';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Γρήγορες διορθώσεις που χρησιμοποιήθηκαν';
$string['historyinsert'] = '{$a} χαρακτήρες εισήχθησαν μαζί';
$string['historyminutes'] = 'Λεπτά από το πρώτο έως το τελευταίο στιγμιότυπο';
$string['historynotice'] = 'Ο τρόπος που γράφετε αυτή την απάντηση (στιγμιότυπα του κώδικα) αποθηκεύεται με την προσπάθεια για τον διδάσκοντα.';
$string['historypasted'] = 'Μέρος της απάντησης που εισήχθη μαζί';
$string['historypastes'] = 'Μεγάλες εισαγωγές';
$string['historypos'] = 'Στιγμιότυπο {$a->number} από {$a->total}, {$a->time} μετά το πρώτο';
$string['historyruns'] = 'Εκτελέσεις';
$string['historysetting'] = 'Ιστορικό γραφής';
$string['historysetting_desc'] = 'Καταγραφή του τρόπου γραφής των απαντήσεων στις ερωτήσεις με την επιλογή ενεργή. Ανενεργό: δεν καταγράφεται τίποτα σε αυτόν τον ιστότοπο.';
$string['historyslider'] = 'Στιγμιότυπο';
$string['historytitle'] = 'Πώς γράφτηκε η απάντηση ({$a} στιγμιότυπα)';
$string['historywarning'] = 'Πάνω από το μισό αυτής της απάντησης εισήχθη μαζί.';
$string['httpneedsrunner'] = 'Η δοκιμή διακομιστή HTTP (request) είναι δυνατή μόνο όταν τα προγράμματα αυτής της γλώσσας βαθμολογούνται στο CodeLab runner.';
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
$string['lang_web'] = 'HTML / CSS / JS (ισχυρισμοί)';
$string['language'] = 'Γλώσσα προγραμματισμού';
$string['lockframe'] = 'Εμφάνιση του κώδικα πριν και μετά';
$string['lockframe_help'] = 'Ανενεργό (προεπιλογή): ο κώδικας πριν και μετά την απάντηση είναι κρυφός και προστίθεται όταν εκτελείται το πρόγραμμα. Ενεργό: οι μαθητές τον βλέπουν ως κλειδωμένες γραμμές γύρω από το σημείο όπου γράφουν. Μπορούν να τον διαβάσουν αλλά όχι να τον αλλάξουν, και ως απάντηση αποθηκεύονται μόνο οι δικές τους γραμμές. Δεν ισχύει για SQL, προβλήματα Πρόβλημα Parsons, Βρες το σφάλμα και ερωτήσεις με αρχεία.';
$string['lockframe_label'] = 'Οι μαθητές βλέπουν τον κώδικα πριν και μετά, κλειδωμένο';
$string['lockframe_locked'] = 'Αυτό το τμήμα του προγράμματος είναι κλειδωμένο.';
$string['maxcputime'] = 'Μέγιστος χρόνος CPU ερώτησης';
$string['maxcputime_desc'] = 'Οι ερωτήσεις δεν μπορούν να ζητήσουν από τον Jobe περισσότερο χρόνο CPU από αυτόν, σε δευτερόλεπτα ανά εκτέλεση.';
$string['maxmemory'] = 'Μέγιστη μνήμη ερώτησης';
$string['maxmemory_desc'] = 'Οι ερωτήσεις δεν μπορούν να ζητήσουν από τον Jobe περισσότερη μνήμη από αυτή, σε MB ανά εκτέλεση.';
$string['memorylimit'] = 'Όριο μνήμης (MB)';
$string['memorylimit_help'] = 'Μέγιστη μνήμη για μία εκτέλεση δοκιμής κατά τη βαθμολόγηση της απάντησης. Κενό: η προεπιλογή του διακομιστή Jobe. Το πολύ {$a} MB (ορίζεται από τον διαχειριστή). Μια γλώσσα που χρειάζεται περισσότερη μνήμη για να ξεκινήσει (η JavaScript χρειάζεται 1000 MB) λαμβάνει όση χρειάζεται. Σε CodeLab runner αυτό το όριο δεν ισχύει για Java, C# και JavaScript: εκεί λαμβάνουν πάντα σωρό 256 MB.';
$string['noanswer'] = 'Γράψτε πρώτα ένα πρόγραμμα.';
$string['noassist'] = 'Απενεργοποίηση αυτόματης συμπλήρωσης και υποδείξεων (για εξετάσεις)';
$string['noexpected'] = 'Δώστε την αναμενόμενη έξοδο ή μια λύση από την οποία να υπολογιστεί.';
$string['nopaste'] = 'Επικόλληση';
$string['nopaste_help'] = 'Οι μαθητές δεν μπορούν να επικολλήσουν ή να αφήσουν κείμενο στον επεξεργαστή, οπότε πρέπει να πληκτρολογήσουν το πρόγραμμά τους. Η πληκτρολόγηση, η αναίρεση και η μετακίνηση γραμμών μέσα στον επεξεργαστή λειτουργούν. Αυτό αποθαρρύνει την αντιγραφή από άλλες σελίδες σε ένα τεστ, αλλά δεν είναι εγγύηση: ένας μαθητής που απενεργοποιεί τα σενάρια στο πρόγραμμα περιήγησης μπορεί να επικολλήσει, γι αυτό συνδυάστε το με την αναφορά ομοιότητας της ανάλυσης τάξης.';
$string['nopaste_label'] = 'Αποκλεισμός επικόλλησης και απόθεσης κειμένου στον επεξεργαστή';
$string['nopastenotice'] = 'Η επικόλληση είναι απενεργοποιημένη για αυτή την ερώτηση. Πληκτρολογήστε το πρόγραμμά σας.';
$string['notes_line'] = 'Γραμμή';
$string['notes_remove'] = 'Αφαίρεση';
$string['notes_save'] = 'Αποθήκευση σημείωσης';
$string['notes_text'] = 'Σημείωση (η κενή την αφαιρεί)';
$string['notes_title'] = 'Σημειώσεις του εκπαιδευτικού κάτω από τις γραμμές της απάντησης';
$string['noteslimit'] = 'Αυτή η απάντηση έχει πολλές σημειώσεις.';
$string['ordercheck'] = 'Έλεγχος σειράς';
$string['ordercheck_help'] = 'Οι μαθητές μπορούν να πατήσουν Έλεγχος σειράς για να δουν πόσες γραμμές είναι στη θέση τους, ποτέ όμως ποιες. Μια γραμμή είναι στη θέση της όταν ανήκει στη μεγαλύτερη κοινή υποακολουθία των γραμμών τους και των γραμμών της λύσης (στη Python και με την ίδια εσοχή)· τα κενά δεν μετρούν και οι παραπλανητικές γραμμές δεν είναι ποτέ στη θέση τους. Με μέρος του βαθμού: μια απάντηση που αποτυγχάνει στις δοκιμές παίρνει έως το μισό του βαθμού για τις γραμμές στη θέση τους. Οι δοκιμές εξακολουθούν να καθορίζουν τον πλήρη βαθμό.';
$string['ordercheck_off'] = 'Όχι';
$string['ordercheck_on'] = 'Ναι';
$string['ordercheck_partial'] = 'Ναι, με μέρος του βαθμού για τη σειρά';
$string['ordercheckfailed'] = 'Δεν ήταν δυνατός ο έλεγχος της σειράς.';
$string['orderchecklimit'] = 'Πάρα πολλοί έλεγχοι σειράς ανά λεπτό. Περιμένετε λίγο και δοκιμάστε ξανά.';
$string['orderresult'] = 'Γραμμές στη θέση τους: {$a->placed} από {$a->total}';
$string['outfilemissing'] = 'Το πρόγραμμα δεν έγραψε το αρχείο {$a}.';
$string['outfilename'] = 'Αρχείο {$a}';
$string['outfileneedsrunner'] = 'Ένα αρχείο εξόδου ελέγχεται μόνο όταν τα προγράμματα αυτής της γλώσσας βαθμολογούνται στο CodeLab runner (όχι για SQL και HTML).';
$string['params'] = 'Παράμετροι';
$string['params_badline'] = 'Η γραμμή {$a} δεν είναι σωστή. Παραδείγματα: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Αφήστε κενή την αναμενόμενη έξοδο για να υπολογίζεται για κάθε παραλλαγή.';
$string['params_count'] = 'Αριθμός παραλλαγών';
$string['params_help'] = 'Κάθε μαθητής παίρνει άλλες τιμές. Γράψτε μία παράμετρο ανά γραμμή και βάλτε το {{k}} στο κείμενο της ερώτησης, στον κώδικα και στα τεστ. Ένα διάστημα, μια λίστα τιμών ή τιμές που πάνε μαζί: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Αφήστε κενές τις αναμενόμενες εξόδους: η λύση τις υπολογίζει για κάθε παραλλαγή.';
$string['params_newvalues'] = 'Νέες τιμές';
$string['params_nooutput'] = 'μια αναμενόμενη έξοδος δεν μπόρεσε να υπολογιστεί, γι\' αυτό η ερώτηση δεν αποθηκεύτηκε. {$a}';
$string['params_regrade'] = 'Η νέα έκδοση της ερώτησης δεν έχει παραλλαγή με τις τιμές αυτής της προσπάθειας.';
$string['params_toomany'] = '{$a->variants} παραλλαγές με {$a->tests} τεστ είναι {$a->runs} εκτελέσεις της λύσης και επιτρέπονται {$a->max}. Επιλέξτε λιγότερες παραλλαγές ή τεστ.';
$string['params_undeclared'] = 'Αυτά τα σημάδια δεν είναι παράμετροι και μένουν όπως είναι:';
$string['params_unused'] = 'Δεν χρησιμοποιείται στην ερώτηση: {$a}';
$string['params_variant'] = 'Παραλλαγή {$a->number} ({$a->values})';
$string['parsons'] = 'Πρόβλημα Parsons';
$string['parsons_help'] = 'Οι μαθητές δεν γράφουν το πρόγραμμα: λαμβάνουν τις γραμμές της λύσης ανακατεμένες, μαζί με τις παραπλανητικές γραμμές, και τις βάζουν στη σωστή σειρά (στη Python και με τη σωστή εσοχή). Το πρόγραμμα που φτιάχνουν βαθμολογείται από τις δοκιμές όπως συνήθως.';
$string['parsons_label'] = 'Απάντηση με τοποθέτηση των γραμμών της λύσης στη σωστή σειρά';
$string['parsonsadd'] = 'Προσθήκη στο πρόγραμμα: {$a}';
$string['parsonsanswer'] = 'Το πρόγραμμά σας';
$string['parsonsdown'] = 'Μετακίνηση κάτω';
$string['parsonsgap'] = 'Κενό στη γραμμή {$a}';
$string['parsonshint'] = 'Σύρετε τις γραμμές στο πρόγραμμά σας με τη σωστή σειρά ή κάντε κλικ σε μια γραμμή για να την προσθέσετε στο τέλος. Ορισμένες γραμμές μπορεί να μην χρειάζονται.';
$string['parsonsindent'] = 'Αύξηση εσοχής';
$string['parsonsnosolution'] = 'Ένα πρόβλημα Parsons χρειάζεται τη λύση: οι γραμμές της είναι αυτές που βάζουν οι μαθητές στη σειρά.';
$string['parsonsoutdent'] = 'Μείωση εσοχής';
$string['parsonspool'] = 'Γραμμές';
$string['parsonsprogram'] = 'Το πρόγραμμα από τις γραμμές σας (η Εκτέλεση, το Βήμα και οι δοκιμές χρησιμοποιούν αυτό):';
$string['parsonsremove'] = 'Επιστροφή στις γραμμές';
$string['parsonsup'] = 'Μετακίνηση πάνω';
$string['partial'] = 'Εν μέρει σωστό: {$a}%';
$string['passed'] = 'Πέρασε';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'Ο μαθητής γράφει ένα πρόγραμμα σε επεξεργαστή κώδικα. Με δοκιμές, το πρόγραμμα εκτελείται στον διακομιστή Jobe με την είσοδο κάθε δοκιμής και βαθμολογείται με βάση το ποσοστό των δοκιμών των οποίων η έξοδος είναι σωστή. Χωρίς δοκιμές, βαθμολογείται από τον εκπαιδευτικό.';
$string['pluginnameadding'] = 'Προσθήκη ερώτησης CodeLab';
$string['pluginnameediting'] = 'Επεξεργασία ερώτησης CodeLab';
$string['pluginnamesummary'] = 'Ο μαθητής γράφει ένα πρόγραμμα σε C, C++, Python, Java ή C#.';
$string['predict'] = 'Πρόβλεψε την έξοδο';
$string['predict_empty'] = 'Γράψε μια έξοδο για κάθε είσοδο.';
$string['predict_help'] = 'Ο αρχικός κώδικας είναι το πρόγραμμα. Οι μαθητές το διαβάζουν και γράφουν τι εμφανίζει για την είσοδο κάθε δοκιμής· δεν μπορούν να το εκτελέσουν πριν τελειώσουν. Κάθε δοκιμή μετρά ανάλογα με το βάρος της και εμφανίζονται όλες, και οι κρυφές. Αφήστε κενές τις αναμενόμενες εξόδους για να ληφθούν από το πρόγραμμα. Στην επισκόπηση, όπου φαίνεται η σωστή απάντηση, οι μαθητές μπορούν να εκτελέσουν το πρόγραμμα και να το ακολουθήσουν βήμα βήμα.';
$string['predict_instruction'] = 'Διάβασε το πρόγραμμα και γράψε τι εμφανίζει.';
$string['predict_label'] = 'Οι μαθητές διαβάζουν το πρόγραμμα και γράφουν την έξοδό του';
$string['predict_language'] = 'Η πρόβλεψη εξόδου δεν είναι για ερωτήσεις SQL και HTML/CSS/JS.';
$string['predict_nooutput'] = 'Η έξοδος δεν μπόρεσε να ληφθεί από το πρόγραμμα. Ελέγξτε το πρόγραμμα και τις εισόδους ή γράψτε εσείς τις αναμενόμενες εξόδους.';
$string['predict_noprogram'] = 'Γράψτε το πρόγραμμα στο πεδίο του αρχικού κώδικα.';
$string['predict_output'] = 'Τι εμφανίζει το πρόγραμμα';
$string['predict_step'] = 'Εκτέλεσε το πρόγραμμα ή ακολούθησέ το βήμα βήμα για να δεις πώς έφτασε στην έξοδο.';
$string['predict_summary'] = 'Σωστές έξοδοι: {$a->passed} από {$a->total}';
$string['predict_yours'] = 'Η έξοδός σου';
$string['prefix'] = 'Κώδικας πριν';
$string['prefix_help'] = 'Κώδικας που προστίθεται πριν από το πρόγραμμα του μαθητή κατά την εκτέλεση, για παράδειγμα γραμμές #include ή η αρχή μιας κλάσης. Οι μαθητές δεν τον βλέπουν στον επεξεργαστή.';
$string['privacy:metadata:history'] = 'Ο τρόπος γραφής μιας απάντησης (στιγμιότυπα κώδικα με χρόνους) κρατείται με την προσπάθεια από τη μηχανή ερωτήσεων, που τον εξάγει και τον διαγράφει μαζί της.';
$string['privacy:metadata:jobe'] = 'Οι απαντήσεις αποστέλλονται στον διακομιστή Jobe που έχει ορίσει ο διαχειριστής για να εκτελεστούν στις δοκιμές της ερώτησης. Οι ίδιες οι απαντήσεις αποθηκεύονται από τη μηχανή ερωτήσεων.';
$string['privacy:metadata:jobe:code'] = 'Το πρόγραμμα που έγραψε ο μαθητής';
$string['privacy:metadata:jobe:stdin'] = 'Η είσοδος μιας δοκιμής';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Όταν η Python εκτελείται στο πρόγραμμα περιήγησης σε μια προσπάθεια (Εκτέλεση και Βήμα), το πρόγραμμα περιήγησης του μαθητή φορτώνει το Pyodide (τον διερμηνευτή Python) από τη διεύθυνση που έχει ορίσει ο διαχειριστής, από προεπιλογή το jsDelivr CDN. Δεν αποστέλλεται καμία απάντηση ούτε είσοδος.';
$string['privacy:metadata:pyodide:ipaddress'] = 'Η διεύθυνση IP του προγράμματος περιήγησης του μαθητή, όπως σε κάθε λήψη';
$string['privacy:metadata:runner'] = 'Όταν ο διαχειριστής ορίσει έναν CodeLab runner (δικό του ή φιλοξενούμενο), οι απαντήσεις αποστέλλονται εκεί για να εκτελεστούν στις δοκιμές της ερώτησης (η SQL πάντα, άλλες γλώσσες όταν ο runner είναι ο διακομιστής εκτέλεσης και βαθμολόγησης), και η Εκτέλεση στην προσπάθεια εκτελεί το πρόγραμμα εκεί όσο ο μαθητής πληκτρολογεί την είσοδό του. Ο runner κρατά το πρόγραμμα μόνο κατά την εκτέλεση. Οι ίδιες οι απαντήσεις αποθηκεύονται από τη μηχανή ερωτήσεων.';
$string['privacy:metadata:runner:code'] = 'Το πρόγραμμα που έγραψε ο μαθητής';
$string['privacy:metadata:runner:stdin'] = 'Η είσοδος μιας δοκιμής ή η είσοδος που πληκτρολογεί ο μαθητής';
$string['privacy:metadata:runner:userid'] = 'Το αναγνωριστικό του μαθητή, σε υπογεγραμμένο διακριτικό για την Εκτέλεση στην προσπάθεια, για τον περιορισμό των ταυτόχρονων εκτελέσεων ανά χρήστη';
$string['randomallok'] = 'Η λύση αναφοράς εκτελέστηκε χωρίς σφάλματα σε όλες τις {$a} εισόδους.';
$string['randomfailed'] = 'Η λύση αναφοράς απέτυχε σε {$a} εισόδους (με κόκκινο).';
$string['randomgeneratorfailed'] = 'Η γεννήτρια απέτυχε: {$a}';
$string['randomnogenerator'] = 'Γράψτε πρώτα μια γεννήτρια εισόδων σε Python (προχωρημένο πεδίο παραπάνω).';
$string['rowsextra'] = 'Γραμμές που περισσεύουν ({$a})';
$string['rowsmissing'] = 'Γραμμές που λείπουν ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Εκτέλεση δοκιμών';
$string['sandboxfailed'] = 'Το πρόγραμμα δεν μπόρεσε να ελεγχθεί στον διακομιστή (Jobe). Θα το βαθμολογήσει ο εκπαιδευτικός σας.';
$string['savefailing'] = 'Αποθήκευση ακόμη κι αν η λύση αποτυγχάνει στις δοκιμές';
$string['showtests'] = 'Δοκιμές στην προσπάθεια';
$string['showtests_desc'] = 'Οι μαθητές μπορούν να εκτελούν τις μη κρυφές δοκιμές πριν από την υποβολή';
$string['solution'] = 'Λύση';
$string['solution_help'] = 'Το πρόγραμμα του εκπαιδευτικού. Οι κενές αναμενόμενες έξοδοι των δοκιμών συμπληρώνονται με την εκτέλεσή του κατά την αποθήκευση της ερώτησης· οι μαθητές τη βλέπουν ως τη σωστή απάντηση στην ανασκόπηση.';
$string['solutioncheck'] = 'Έλεγχος της λύσης';
$string['solutioncheck_help'] = 'Κατά την αποθήκευση της ερώτησης, η λύση εκτελείται στον Jobe με την είσοδο κάθε δοκιμής που έχει αναμενόμενη έξοδο, και η ερώτηση αποθηκεύεται μόνο αν τις περάσει όλες. Επιλέξτε αυτό το πλαίσιο για να αποθηκεύσετε ούτως ή άλλως, για παράδειγμα ενώ γράφετε ακόμη τις δοκιμές. Όταν ο Jobe δεν είναι προσβάσιμος, η ερώτηση αποθηκεύεται χωρίς τον έλεγχο.';
$string['solutionfails'] = 'Η λύση αποτυγχάνει σε αυτή τη δοκιμή. Η έξοδός της: {$a}';
$string['solutionis'] = 'Μια λύση:';
$string['solutionnocompile'] = 'Η λύση δεν μεταγλωττίζεται: {$a}';
$string['suffix'] = 'Κώδικας μετά';
$string['suffix_help'] = 'Κώδικας που προστίθεται μετά το πρόγραμμα του μαθητή κατά την εκτέλεση, για παράδειγμα μια συνάρτηση main που καλεί τη συνάρτηση του μαθητή ή το τέλος μιας κλάσης. Οι μαθητές δεν τον βλέπουν στον επεξεργαστή.';
$string['suggestadd'] = 'Προσθήκη των επιλεγμένων ως ελέγχων';
$string['suggestadded'] = 'Προστέθηκαν {$a} έλεγχοι (κρυφοί, βάρος 1). Αποθηκεύστε την ερώτηση για να τους κρατήσετε.';
$string['suggestai'] = 'Πρόταση οριακών περιπτώσεων (ΤΝ)';
$string['suggestfailed'] = 'Δεν ήταν δυνατό να ερωτηθεί η ΤΝ: {$a}';
$string['suggesting'] = 'Η λύση αναφοράς εκτελείται στις εισόδους…';
$string['suggestinput'] = 'Είσοδος';
$string['suggestnoai'] = 'Η ΤΝ του ιστότοπου δεν μπορεί να χρησιμοποιηθεί εδώ.';
$string['suggestnone'] = 'Η ΤΝ δεν έδωσε χρήσιμες εισόδους.';
$string['suggestnoroom'] = 'Δεν υπάρχουν αρκετοί κενοί έλεγχοι: προσθέστε άλλους {$a} παρακάτω και επαναλάβετε.';
$string['suggestnosolution'] = 'Γράψτε πρώτα τη λύση αναφοράς.';
$string['suggestoutput'] = 'Έξοδος της λύσης αναφοράς';
$string['suggestpolicy'] = 'Αποδεχτείτε την πολιτική ΤΝ του ιστότοπου για να τη χρησιμοποιήσετε.';
$string['suggestrandom'] = 'Έλεγχος με τυχαίες εισόδους';
$string['suggestrunfailed'] = 'Η λύση αναφοράς απέτυχε σε αυτή την είσοδο:';
$string['template'] = 'Αρχικός κώδικας';
$string['template_help'] = 'Κώδικας από τον οποίο ξεκινούν οι μαθητές στον επεξεργαστή· μπορεί να είναι κενός. Για συμπλήρωση κώδικα γράψτε ένα ολόκληρο πρόγραμμα και βάλτε το {{BLANK}} μόνο του σε μια γραμμή όπου πρέπει να γράψουν οι μαθητές· το υπόλοιπο είναι κλειδωμένο γι\' αυτούς.';
$string['test'] = 'Δοκιμή';
$string['testarguments'] = 'Ορίσματα';
$string['testcalln'] = 'Δοκιμή {no}: κλήση συνάρτησης';
$string['testcalln_help'] = 'Μια συνάρτηση της απάντησης, τα ορίσματά της και το αναμενόμενο αποτέλεσμα, γραμμένα στη γλώσσα της ερώτησης. Συμπληρώνουν τον κώδικα της δοκιμής με έναν έλεγχο (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), τον οποίο μπορείτε να αλλάξετε. Αυτά τα τρία πεδία δεν αποθηκεύονται. Σε Java, C# (<code>AssertEq</code>…), JavaScript και TypeScript ο κώδικας της δοκιμής μπορεί να χρησιμοποιεί <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>· το <code>assertEq</code> συγκρίνει πίνακες και αντικείμενα ως προς την τιμή.';
$string['testcode'] = 'Κώδικας δοκιμής';
$string['testcode_help'] = 'Κώδικας που εκτελείται σε αυτή τη δοκιμή, για παράδειγμα μια κλήση της συνάρτησης που γράφει ο μαθητής: <code>printf("%d\\n", sum(2, 3));</code> ή <code>print(sum(2, 3))</code>. Μπορεί να είναι κενός.

* Αν ο κώδικας μετά το πρόγραμμα του μαθητή περιέχει τον δείκτη <code>{{TEST}}</code>, για παράδειγμα μέσα σε μια main που γράφετε, ο κώδικας δοκιμής παίρνει τη θέση του.
* Διαφορετικά, ένα πρόγραμμα C ή C++ χωρίς main αποκτά μία: <code>int main(void) { κώδικας δοκιμής return 0; }</code>.
* Σε άλλες γλώσσες ο κώδικας δοκιμής προστίθεται στο τέλος του προγράμματος.
* Σε JavaScript και TypeScript, ο κώδικας δοκιμής που καλεί <code>request(</code> ελέγχει τον διακομιστή HTTP που ξεκινά το πρόγραμμα, για παράδειγμα <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (απαιτεί το CodeLab runner).

Η δοκιμή μπορεί επίσης να έχει είσοδο. Οι μαθητές βλέπουν τον κώδικα δοκιμής των μη κρυφών δοκιμών.';
$string['testcoden'] = 'Δοκιμή {no}: κώδικας δοκιμής';
$string['testexpected'] = 'Αναμενόμενη έξοδος';
$string['testfailed'] = 'Δοκιμή {$a}: απέτυχε';
$string['testfunction'] = 'Συνάρτηση';
$string['testgot'] = 'Έξοδος';
$string['testhidden'] = 'Κρυφή από τους μαθητές';
$string['testinputn'] = 'Δοκιμή {no}: είσοδος';
$string['testoutexpected'] = 'Αναμενόμενο περιεχόμενο του αρχείου εξόδου';
$string['testoutfile'] = 'Αρχείο εξόδου';
$string['testoutfile_help'] = 'Όνομα αρχείου που πρέπει να γράψει το πρόγραμμα, για παράδειγμα <code>results.csv</code>. Η δοκιμή περνά όταν η έξοδος και το περιεχόμενο του αρχείου είναι τα αναμενόμενα· συγκρίνονται με τον ίδιο τρόπο. Αφήστε το περιεχόμενο κενό για να ληφθεί από τη λύση. Απαιτεί το CodeLab runner.';
$string['testpartial'] = 'Έλεγχος {$a->number}: {$a->percent}% σωστός';
$string['testpassed'] = 'Δοκιμή {$a}: πέρασε';
$string['testresult'] = 'Αναμενόμενο αποτέλεσμα';
$string['tests'] = 'Δοκιμές';
$string['tests_desc'] = 'Κάθε δοκιμή δίνει στο πρόγραμμα μια είσοδο και συγκρίνει την έξοδό του με την αναμενόμενη έξοδο. Αφήστε κενή την αναμενόμενη έξοδο για να ληφθεί από τη λύση. Χωρίς δοκιμές, οι απαντήσεις βαθμολογούνται από τον εκπαιδευτικό.';
$string['testsetupn'] = 'Δεδομένα για αυτόν τον έλεγχο (SQL)';
$string['testsetupn_help'] = 'SQL που εκτελείται μετά τον κρυφό κώδικα πριν από την απάντηση και πριν από την ίδια την απάντηση, για παράδειγμα INSERT, UPDATE ή DELETE δοκιμαστικών γραμμών. Με διαφορετικά δεδομένα σε κάθε έλεγχο, το ίδιο ερώτημα ελέγχεται σε πολλά σύνολα δεδομένων, οπότε μια απάντηση που απλώς αντιγράφει τις αναμενόμενες γραμμές δεν περνά. Επιλέξτε SQL: σύγκριση μόνο της εξόδου του κώδικα ελέγχου όταν η απάντηση αλλάζει τη βάση (INSERT, UPDATE, DELETE, CREATE TABLE): τότε ο κώδικας ελέγχου (για παράδειγμα SELECT * FROM book ORDER BY id) δείχνει την κατάσταση της βάσης και συγκρίνεται μόνο η έξοδός του.';
$string['testsof'] = 'Πέρασαν {$a->passed} από {$a->total} δοκιμές';
$string['teststatecheck'] = 'SQL: σύγκριση μόνο της εξόδου του κώδικα ελέγχου';
$string['teststdin'] = 'Είσοδος';
$string['testsummary'] = 'Δοκιμές που πέρασαν: {$a->passed} από {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Βαρύτητα';
$string['timelimit'] = 'Όριο χρόνου ανά δοκιμή (s)';
$string['timelimit_help'] = 'Δευτερόλεπτα που μπορεί να διαρκέσει μία δοκιμή: μια δοκιμή που διαρκεί περισσότερο αποτυγχάνει ως πολύ αργή, ακόμη κι αν η έξοδός της είναι σωστή. Κενό: χωρίς όριο. Από 0.1 έως 30. Μόνο ο CodeLab runner αναφέρει πόσο διήρκεσε μια δοκιμή· στον Jobe αυτό το πεδίο δεν έχει αποτέλεσμα και το όριο χρόνου CPU είναι το μόνο όριο. Ο χρόνος μετράται στον διακομιστή και περιλαμβάνει την εκκίνηση της γλώσσας (περίπου 0,3 δευτερόλεπτα για Java και C#), οπότε αφήστε περιθώριο πάνω από τον χρόνο μιας καλής λύσης.';
$string['tolerance'] = 'Ανοχή';
$string['tolerance_help'] = 'Για τη σύγκριση αριθμών: η μεγαλύτερη διαφορά δύο αριθμών που εξακολουθεί να θεωρείται ισότητα, απόλυτη ή σχετική ως προς τον μεγαλύτερο αριθμό. Με 0.001, το 3.1416 ταιριάζει με το 3.1414 και το 1000.4 ταιριάζει με το 1000.';
$string['tooslow'] = 'Πολύ αργό: {$a->time} s, το όριο είναι {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: η απάντηση είναι η σελίδα (index.html)· τα αρχεία CSS και JS της ερώτησης λαμβάνονται μέσω των στοιχείων link και script ή προστίθενται στο τέλος. Κάθε κώδικας ελέγχου είναι ένας ισχυρισμός JavaScript που εκτελείται στη σελίδα στο jsdom, π.χ. expect($(\'h1\').textContent).toBe(\'Γεια\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Βοηθητικά: $, $$, text, style, click, type, submit, wait, expect. Το jsdom δεν έχει διάταξη: μεγέθη και θέσεις δεν ελέγχονται. Η Εκτέλεση δείχνει τη σελίδα.';

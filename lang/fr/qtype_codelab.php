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
 * Strings for component 'qtype_codelab', language 'fr' (French).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Ajouter {no} tests de plus';
$string['aihints'] = 'Explications de l\'IA';
$string['aihints_help'] = 'Quand l\'administrateur a activé les explications des erreurs par l\'IA de CodeLab pour TinyMCE, les élèves ont, sous un message du compilateur ou une erreur de leur programme, un bouton qui demande à l\'IA du site de l\'expliquer. L\'IA a pour consigne de ne jamais écrire la correction. Sans cette option, le bouton n\'est jamais affiché dans un test.';
$string['aihints_label'] = 'Les élèves peuvent demander à l\'IA d\'expliquer un message du compilateur ou une erreur';
$string['answer'] = 'Programme';
$string['answerlabel'] = 'Votre programme ({$a})';
$string['assist'] = 'Aide à la saisie';
$string['badargs'] = 'Au plus 16 arguments, un par ligne, de 256 caractères au plus chacun ; SQL n\'en a pas.';
$string['badlimit'] = 'Donnez un nombre entier de 1 à {$a}, ou laissez vide pour la valeur par défaut.';
$string['badregex'] = 'Ce n\'est pas une expression régulière valide.';
$string['badtimelimit'] = 'Indiquez un nombre de secondes de 0.1 à 30, ou laissez vide pour aucune limite.';
$string['badtolerance'] = 'Donnez un nombre supérieur ou égal à 0, par exemple 0.001.';
$string['blanks_changed'] = 'La partie donnée du programme n\'est plus telle qu\'elle était.';
$string['blanks_instruction'] = 'Écrivez votre code aux emplacements vides. Le reste du programme est donné et ne peut pas être modifié.';
$string['blanks_misplaced'] = 'Écrivez {{BLANK}} seul sur sa ligne. Il ne peut pas être utilisé avec la recherche d\'erreur.';
$string['blanks_solution'] = 'La solution doit être tout le code de départ, avec d\'autres lignes seulement aux emplacements de {{BLANK}}.';
$string['blanks_unfilled'] = 'Écrivez du code à chaque emplacement vide du programme.';
$string['bugline'] = 'Ligne avec le bogue';
$string['bugline_help'] = 'Numéro de la ligne du modèle (le programme avec le bogue) qui contient le bogue, à partir de 1. Les étudiants choisissent cette ligne parmi les lignes du modèle.';
$string['bugsafe'] = 'Lignes qui ne sont pas le bogue';
$string['bugsafe_help'] = 'Lignes du modèle qui ne sont sûrement pas le bogue, par exemple 1-3, 7. Les élèves les voient verrouillées et ne peuvent pas les modifier, ils ont donc moins de lignes à soupçonner ; la ligne avec le bogue reste libre. Laissez vide pour ne rien verrouiller.';
$string['bugsafebug'] = 'La ligne {$a} est la ligne avec le bogue : elle ne peut pas être verrouillée.';
$string['bulkcheck'] = 'Vérifier les solutions CodeLab';
$string['bulkcheck_again'] = 'Vérifier de nouveau';
$string['bulkcheck_bank'] = 'Banque de questions';
$string['bulkcheck_done'] = '{$a->total} questions vérifiées : {$a->ok} réussissent tous leurs tests, {$a->problems} demandent de l\'attention.';
$string['bulkcheck_finished'] = 'Terminé.';
$string['bulkcheck_intro'] = 'La solution de chacune des {$a} questions CodeLab des banques de questions de ce cours est exécutée sur le serveur Jobe avec les tests de sa question, une par une. Les questions dont la solution échoue, ne compile pas ou manque sont listées en premier. Les résultats des solutions déjà vérifiées viennent du cache.';
$string['bulkcheck_none'] = 'Il n\'y a aucune question CodeLab dans les banques de questions de ce cours.';
$string['bulkcheck_progress'] = 'Vérification de {$a->done} sur {$a->total} : {$a->name}';
$string['bulkcheck_result'] = 'Résultat';
$string['bulkcheck_start'] = 'Lancer la vérification';
$string['cachedef_orderchecks'] = 'Heures des dernières vérifications de l’ordre et des sorties, pour la limite par minute';
$string['cachedef_results'] = 'Résultats des tests des programmes soumis';
$string['check_compile'] = 'Ne compile pas';
$string['check_failed'] = 'Réussit {$a->passed} tests sur {$a->total}';
$string['check_jobe'] = 'Jobe n\'a pas pu l\'exécuter';
$string['check_nosolution'] = 'Pas de solution';
$string['check_notests'] = 'Pas de tests (noté par l\'enseignant)';
$string['check_ok'] = 'Réussit tous les tests ({$a->total})';
$string['checker'] = 'Script de vérification';
$string['checker_empty'] = 'Écrivez le script de vérification.';
$string['checker_error'] = 'Le script de vérification ne fonctionne pas : {$a}';
$string['checker_help'] = 'Une fonction <code>check(stdin, actual, expected)</code> qui reçoit l’entrée d’un test, la sortie du programme et la sortie attendue. Elle renvoie True ou False, un nombre de 0 à 1 (la part des points du test), ou un nombre et un message pour l’étudiant. Le script s’exécute sur le serveur après le programme de l’étudiant, au plus 5 secondes pour tous les tests ensemble. Les étudiants ne le voient jamais, seulement ses messages pour les tests qui ne sont pas cachés. Si le script échoue, l’enseignant note la réponse.';
$string['checker_language'] = 'Les questions SQL et HTML ne peuvent pas utiliser de script de vérification.';
$string['checker_limit'] = 'Trop de vérifications de la sortie en une minute. Attendez un peu et réessayez.';
$string['checker_noresult'] = 'Le script s’est terminé sans résultat.';
$string['checker_unavailable'] = 'Les sorties n’ont pas pu être vérifiées pour le moment. Réessayez dans un instant ; cela ne change pas votre note.';
$string['checkerlang'] = 'Langage du script de vérification';
$string['checkfailed'] = 'Le programme n\'a pas pu être vérifié sur le serveur (Jobe), cet essai ne compte donc pas. Appuyez de nouveau sur Vérifier dans un instant.';
$string['checkorder'] = 'Vérifier l\'ordre';
$string['classanalysis'] = 'Analyse';
$string['classanswers'] = 'Réponses';
$string['classempty'] = 'Pas encore de réponses.';
$string['classemptyoutput'] = '(pas de sortie)';
$string['classexportcsv'] = 'Exporter en CSV';
$string['classgrades'] = 'Notes (pourcentage)';
$string['classhidenames'] = 'Masquer les noms';
$string['classmessages'] = 'Messages du compilateur les plus fréquents';
$string['classnotgraded'] = 'non noté';
$string['classother'] = '{$a} réponses à d\'autres versions de la question ne sont pas analysées.';
$string['classpending'] = '{$a} réponses de plus sont en cours de vérification ; l\'analyse s\'enrichit dans un instant.';
$string['classshownames'] = 'Afficher les noms';
$string['classsimilar'] = 'Soumissions similaires';
$string['classsimilarnote'] = 'Comparées localement selon la structure du code (sans noms de variables, espaces, commentaires ni code de départ) ; vérifiez les réponses avant de conclure.';
$string['classsimilarpart'] = 'Lignes {$a->a} de la première et {$a->b} de la seconde ({$a->percent} %)';
$string['classstudent'] = 'Élève {$a}';
$string['classsummary'] = 'Réponses : {$a->answers} · ne compilent pas : {$a->compile} · erreur dans un test : {$a->runtime} · au-delà de la limite de temps ou de mémoire : {$a->timelimit}';
$string['classtest'] = 'Test {$a->n} : {$a->passed} sur {$a->total} réussissent';
$string['classtesthidden'] = 'Test {$a->n} (caché) : {$a->passed} sur {$a->total} réussissent';
$string['classunchecked'] = '{$a} réponses n\'ont pas pu être vérifiées par le serveur.';
$string['classwork'] = 'Travail de la classe';
$string['classwrong'] = 'Sorties fausses fréquentes :';
$string['codeheader'] = 'Code';
$string['collapseall'] = 'Tout replier';
$string['compare'] = 'Comparaison de la sortie';
$string['compare_help'] = 'Comment la sortie du programme est comparée à la sortie attendue de chaque test.

* **Exactement** : chaque caractère compte.
* **Les espaces à la fin ne comptent pas** : les espaces en fin de ligne et les lignes vides à la fin sont ignorés.
* **Lignes dans n\'importe quel ordre** : comme le précédent, mais les lignes peuvent venir dans n\'importe quel ordre, pour les requêtes SQL sans ORDER BY.
* **Nombres avec une tolérance** : les sorties sont comparées mot par mot, et deux nombres sont égaux quand ils ne diffèrent pas de plus que la tolérance (absolue, ou relative au plus grand nombre). Les espaces et les retours à la ligne entre les mots ne comptent pas.
* **Expression régulière** : la sortie attendue de chaque test est une expression régulière (PCRE) qui doit correspondre à toute la sortie, par exemple <code>Sum: [0-9]+</code>. Les sorties attendues vides sont remplies à partir de la solution par des motifs qui ne correspondent qu\'à cette sortie.
* **Script de vérification**: votre script indique à quel point la sortie est juste, pour les exercices ayant plusieurs sorties justes et pour une partie des points.';
$string['comparison_checker'] = 'Script de vérification';
$string['comparison_exact'] = 'Exactement';
$string['comparison_numbers'] = 'Nombres avec une tolérance';
$string['comparison_regex'] = 'Expression régulière';
$string['comparison_spaces'] = 'Les espaces à la fin ne comptent pas';
$string['comparison_unordered'] = 'Lignes dans n\'importe quel ordre (lignes SQL)';
$string['compileerror'] = 'Le programme ne compile pas :';
$string['cputime'] = 'Limite de temps CPU (secondes)';
$string['cputime_help'] = 'Temps CPU maximal d\'une exécution d\'un test quand la réponse est notée. Vide : le réglage du plugin d\'éditeur CodeLab (5 secondes sauf modification). Au plus {$a} secondes (fixé par l\'administrateur). Exécuter et Exécuter les tests pendant la tentative gardent le réglage du site.';
$string['distractors'] = 'Lignes de distraction';
$string['distractors_help'] = 'Lignes mélangées aux lignes de la solution mais qui n\'en font pas partie, une par ligne (par exemple une mauvaise condition ou une ligne inutile). Les élèves qui les utilisent ne réussissent pas les tests.';
$string['expandall'] = 'Tout déplier';
$string['failed'] = 'Échoué';
$string['findbug'] = 'Trouver le bogue';
$string['findbug_help'] = 'Le modèle est le programme avec un bogue et la solution est le programme correct. Les étudiants choisissent la ligne du bogue et corrigent le programme. La moitié de la note est pour la bonne ligne, l’autre moitié pour une correction qui réussit les tests. Les tests doivent distinguer les deux programmes.';
$string['findbug_instruction'] = 'Ce programme contient un bogue. Choisissez la ligne qui le contient, puis corrigez le programme dans l’éditeur ci-dessous.';
$string['findbug_label'] = 'Les étudiants trouvent la ligne avec le bogue et la corrigent';
$string['findbug_legend'] = 'Ligne avec le bogue';
$string['findbug_line'] = 'Ligne {$a}';
$string['findbug_lineright'] = 'Vous avez trouvé la ligne avec le bogue.';
$string['findbug_linewrong'] = 'Le bogue est à la ligne {$a}.';
$string['findbug_noline'] = 'Choisissez la ligne avec le bogue.';
$string['findbugbadline'] = 'Saisissez une ligne du modèle, de 1 à {$a}.';
$string['findbugbadlinesuggest'] = 'Saisissez la ligne avec le bogue. Le modèle et la solution diffèrent à la ligne : {$a}.';
$string['findbugnosolution'] = 'Une question « Trouver le bogue » nécessite le programme correct comme solution.';
$string['findbugnotemplate'] = 'Une question « Trouver le bogue » nécessite le modèle : le programme avec le bogue.';
$string['findbugnotests'] = 'Une question « Trouver le bogue » nécessite au moins un test.';
$string['gaps'] = 'Trous à compléter';
$string['gaps_help'] = 'Nombre d\'expressions masquées comme trous dans les lignes d\'un problème de Parsons (0 pour le classement seul). Les étudiants les complètent en ordonnant les lignes.';
$string['gaps_none'] = '0 (classement seul)';
$string['generator'] = 'Générateur d\'entrées (Python)';
$string['generator_help'] = 'Quelques lignes de Python qui affichent une entrée aléatoire de la tâche. Vérifier avec des entrées aléatoires l\'exécute 20 fois avec une autre graine, exécute la solution modèle sur chaque entrée et montre celles où elle échoue. Le générateur n\'est pas enregistré.';
$string['hiddensummary'] = 'Tests cachés réussis : {$a->passed} sur {$a->total}';
$string['history'] = 'Historique d\'écriture';
$string['history_help'] = 'Pendant la réponse, des instantanés du code sont gardés avec la tentative : toutes les 25 secondes si le code change, aussitôt après l\'insertion de plus de 50 caractères d\'un coup et à chaque Exécuter et Vérifier. Dans la relecture, les enseignants qui voient les rapports du test obtiennent une chronologie avec les grandes insertions marquées. Les étudiants en sont informés.';
$string['history_label'] = 'Enregistrer la façon dont la réponse est écrite (chronologie dans la relecture)';
$string['historychecks'] = 'Vérifications';
$string['historycode'] = 'Code à l\'instantané choisi';
$string['historycompare'] = 'Comparer avec';
$string['historycompare_final'] = 'La réponse finale';
$string['historycompare_previous'] = 'L\'instantané précédent';
$string['historycompare_start'] = 'Le début (le modèle)';
$string['historyfixes'] = 'Corrections rapides utilisées';
$string['historyinsert'] = '{$a} caractères insérés d\'un coup';
$string['historyminutes'] = 'Minutes du premier au dernier instantané';
$string['historynotice'] = 'La façon dont vous écrivez cette réponse (instantanés du code) est enregistrée avec la tentative pour votre enseignant.';
$string['historypasted'] = 'Part de la réponse insérée d\'un coup';
$string['historypastes'] = 'Grandes insertions';
$string['historypos'] = 'Instantané {$a->number} sur {$a->total}, {$a->time} après le premier';
$string['historyruns'] = 'Exécutions';
$string['historysetting'] = 'Historique d\'écriture';
$string['historysetting_desc'] = 'Enregistrer la façon dont les réponses sont écrites dans les questions où l\'option est active. Désactivé : rien n\'est enregistré sur ce site.';
$string['historyslider'] = 'Instantané';
$string['historytitle'] = 'Comment la réponse a été écrite ({$a} instantanés)';
$string['historywarning'] = 'Plus de la moitié de cette réponse a été insérée d\'un coup.';
$string['httpneedsrunner'] = 'Un test de serveur HTTP (request) n\'est possible que si les programmes de ce langage sont évalués sur le CodeLab runner.';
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
$string['language'] = 'Langage de programmation';
$string['lockframe'] = 'Afficher le code avant et après';
$string['lockframe_help'] = 'Désactivé (par défaut) : le code avant et après la réponse est caché et ajouté à l\'exécution du programme. Activé : les étudiants le voient comme des lignes verrouillées autour de l\'endroit où ils écrivent. Ils peuvent le lire mais pas le modifier, et seules leurs lignes sont enregistrées comme réponse. Pas pour SQL, les problèmes de Parsons, Trouver le bogue et les questions avec fichiers.';
$string['lockframe_label'] = 'Les étudiants voient le code avant et après, verrouillé';
$string['lockframe_locked'] = 'Cette partie du programme est verrouillée.';
$string['maxcputime'] = 'Temps CPU maximal d\'une question';
$string['maxcputime_desc'] = 'Les questions ne peuvent pas demander à Jobe plus de temps CPU que cela, en secondes par exécution.';
$string['maxmemory'] = 'Mémoire maximale d\'une question';
$string['maxmemory_desc'] = 'Les questions ne peuvent pas demander à Jobe plus de mémoire que cela, en Mo par exécution.';
$string['memorylimit'] = 'Limite de mémoire (Mo)';
$string['memorylimit_help'] = 'Mémoire maximale d\'une exécution d\'un test quand la réponse est notée. Vide : la valeur par défaut du serveur Jobe. Au plus {$a} Mo (fixé par l\'administrateur). Un langage qui a besoin de plus pour démarrer (JavaScript a besoin de 1000 Mo) obtient ce dont il a besoin. Sur un CodeLab runner, cette limite ne s\'applique pas à Java, C# et JavaScript : ils y ont toujours un tas de 256 Mo.';
$string['noanswer'] = 'Écrivez d\'abord un programme.';
$string['noassist'] = 'Désactiver l\'autocomplétion et les indications (pour les évaluations)';
$string['noexpected'] = 'Donnez la sortie attendue, ou une solution à partir de laquelle la calculer.';
$string['nopaste'] = 'Collage';
$string['nopaste_help'] = 'Les élèves ne peuvent pas coller ni déposer de texte dans l’éditeur : ils doivent taper leur programme. La saisie, l’annulation et le déplacement de lignes dans l’éditeur fonctionnent toujours. Cela décourage la copie depuis d’autres pages pendant un test, mais ce n’est pas une garantie : un élève qui désactive les scripts du navigateur peut quand même coller. Associez-le au rapport de similarité de l’analyse de la classe.';
$string['nopaste_label'] = 'Bloquer le collage et le dépôt de texte dans l’éditeur';
$string['nopastenotice'] = 'Le collage est désactivé pour cette question. Tapez votre programme.';
$string['notes_line'] = 'Ligne';
$string['notes_remove'] = 'Retirer';
$string['notes_save'] = 'Enregistrer la note';
$string['notes_text'] = 'Note (vide, elle est retirée)';
$string['notes_title'] = 'Notes de l\'enseignant sous les lignes de la réponse';
$string['noteslimit'] = 'Cette réponse a trop de notes.';
$string['ordercheck'] = 'Vérification de l\'ordre';
$string['ordercheck_help'] = 'Les élèves peuvent appuyer sur Vérifier l\'ordre pour voir combien de lignes sont à leur place, jamais lesquelles. Une ligne est à sa place quand elle appartient à la plus longue séquence commune de leurs lignes et des lignes de la solution (en Python aussi au même niveau d\'indentation) ; les espaces ne comptent pas et les lignes pièges ne sont jamais à leur place. Avec une partie de la note : une réponse qui échoue aux tests obtient jusqu\'à la moitié de la note pour les lignes à leur place. Les tests décident toujours de la note complète.';
$string['ordercheck_off'] = 'Non';
$string['ordercheck_on'] = 'Oui';
$string['ordercheck_partial'] = 'Oui, avec une partie de la note pour l\'ordre';
$string['ordercheckfailed'] = 'L\'ordre n\'a pas pu être vérifié.';
$string['orderchecklimit'] = 'Trop de vérifications de l’ordre par minute. Attendez un peu et réessayez.';
$string['orderresult'] = 'Lignes à leur place : {$a->placed} sur {$a->total}';
$string['outfilemissing'] = 'Le programme n\'a pas écrit le fichier {$a}.';
$string['outfilename'] = 'Fichier {$a}';
$string['outfileneedsrunner'] = 'Un fichier de sortie ne peut être vérifié que si les programmes de ce langage sont évalués sur le CodeLab runner (pas pour SQL ni HTML).';
$string['params'] = 'Paramètres';
$string['params_badline'] = 'La ligne {$a} n\'est pas correcte. Exemples : k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Laissez la sortie attendue vide pour la calculer pour chaque variante.';
$string['params_count'] = 'Nombre de variantes';
$string['params_help'] = 'Donnez à chaque étudiant d\'autres valeurs. Écrivez un paramètre par ligne et mettez {{k}} dans le texte de la question, le code et les tests. Un intervalle, une liste de valeurs ou des valeurs qui vont ensemble : k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Laissez les sorties attendues vides : la solution les calcule pour chaque variante.';
$string['params_newvalues'] = 'Nouvelles valeurs';
$string['params_nooutput'] = 'une sortie attendue n\'a pas pu être calculée, la question n\'est donc pas enregistrée. {$a}';
$string['params_regrade'] = 'La nouvelle version de la question n\'a pas de variante avec les valeurs de cette tentative.';
$string['params_toomany'] = '{$a->variants} variantes avec {$a->tests} tests font {$a->runs} exécutions de la solution ; {$a->max} sont autorisées. Choisissez moins de variantes ou de tests.';
$string['params_undeclared'] = 'Ces marques ne sont pas des paramètres et restent telles quelles :';
$string['params_unused'] = 'Non utilisé dans la question : {$a}';
$string['params_variant'] = 'Variante {$a->number} ({$a->values})';
$string['parsons'] = 'Problème de Parsons';
$string['parsons_help'] = 'Les élèves n\'écrivent pas le programme : ils reçoivent les lignes de la solution, mélangées avec les lignes de distraction, et les mettent dans l\'ordre (en Python aussi avec la bonne indentation). Le programme qu\'ils forment est noté par les tests comme d\'habitude.';
$string['parsons_label'] = 'Répondre en remettant les lignes de la solution dans l\'ordre';
$string['parsonsadd'] = 'Ajouter au programme : {$a}';
$string['parsonsanswer'] = 'Votre programme';
$string['parsonsdown'] = 'Descendre';
$string['parsonsgap'] = 'Trou à la ligne {$a}';
$string['parsonshint'] = 'Faites glisser les lignes dans votre programme dans le bon ordre, ou cliquez sur une ligne pour l\'ajouter à la fin. Certaines lignes ne sont peut-être pas nécessaires.';
$string['parsonsindent'] = 'Indenter';
$string['parsonsnosolution'] = 'Un problème de Parsons a besoin de la solution : ce sont ses lignes que les élèves remettent dans l\'ordre.';
$string['parsonsoutdent'] = 'Désindenter';
$string['parsonspool'] = 'Lignes';
$string['parsonsprogram'] = 'Le programme formé de vos lignes (Exécuter, Pas à pas et les tests l\'utilisent) :';
$string['parsonsremove'] = 'Retour aux lignes';
$string['parsonsup'] = 'Monter';
$string['partial'] = 'Partiellement juste : {$a} %';
$string['passed'] = 'Réussi';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'L\'élève écrit un programme dans un éditeur de code. Avec des tests, le programme est exécuté sur le serveur Jobe avec l\'entrée de chaque test et noté selon la part des tests dont la sortie est juste. Sans tests, l\'enseignant le note.';
$string['pluginnameadding'] = 'Ajout d\'une question CodeLab';
$string['pluginnameediting'] = 'Modification d\'une question CodeLab';
$string['pluginnamesummary'] = 'L\'élève écrit un programme en C, C++, Python, Java ou C#.';
$string['predict'] = 'Prédire la sortie';
$string['predict_empty'] = 'Écrivez une sortie pour chaque entrée.';
$string['predict_help'] = 'Le code de départ est le programme. Les élèves le lisent et écrivent ce qu\'il affiche pour l\'entrée de chaque test ; ils ne peuvent pas l\'exécuter avant d\'avoir terminé. Chaque test compte selon son poids, et tous les tests sont montrés, même les tests cachés. Laissez les sorties attendues vides pour les prendre du programme. Dans la relecture, là où la bonne réponse est affichée, les élèves peuvent exécuter le programme et le parcourir pas à pas.';
$string['predict_instruction'] = 'Lisez le programme et écrivez ce qu\'il affiche.';
$string['predict_label'] = 'Les élèves lisent le programme et écrivent sa sortie';
$string['predict_language'] = 'Prédire la sortie n\'est pas pour les questions SQL et HTML/CSS/JS.';
$string['predict_nooutput'] = 'La sortie n\'a pas pu être prise du programme. Vérifiez le programme et ses entrées, ou écrivez vous-même les sorties attendues.';
$string['predict_noprogram'] = 'Écrivez le programme dans le champ du code de départ.';
$string['predict_output'] = 'Ce que le programme affiche';
$string['predict_step'] = 'Exécutez le programme ou parcourez-le pas à pas pour voir comment il arrive à sa sortie.';
$string['predict_summary'] = 'Sorties correctes : {$a->passed} sur {$a->total}';
$string['predict_yours'] = 'Votre sortie';
$string['prefix'] = 'Code avant';
$string['prefix_help'] = 'Code ajouté avant le programme de l\'élève lors de l\'exécution, par exemple des lignes #include ou le début d\'une classe. Les élèves ne le voient pas dans l\'éditeur.';
$string['privacy:metadata:history'] = 'La façon dont une réponse a été écrite (instantanés du code avec leurs heures) est gardée avec la tentative par le moteur de questions, qui l\'exporte et la supprime avec elle.';
$string['privacy:metadata:jobe'] = 'Les réponses sont envoyées au serveur Jobe configuré par l\'administrateur pour être exécutées avec les tests de la question. Les réponses elles-mêmes sont conservées par le moteur de questions.';
$string['privacy:metadata:jobe:code'] = 'Le programme écrit par l\'élève';
$string['privacy:metadata:jobe:stdin'] = 'L\'entrée d\'un test';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Quand Python s\'exécute dans le navigateur pendant une tentative (Exécuter et Pas à pas), le navigateur de l\'élève charge Pyodide (l\'interpréteur Python) depuis l\'adresse configurée par l\'administrateur, par défaut le CDN jsDelivr. Aucune réponse ni aucune entrée ne sont envoyées.';
$string['privacy:metadata:pyodide:ipaddress'] = 'L\'adresse IP du navigateur de l\'élève, comme pour tout téléchargement';
$string['privacy:metadata:runner'] = 'Quand l\'administrateur configure un CodeLab runner (le sien ou un hébergé), les réponses y sont envoyées pour être exécutées avec les tests de la question (SQL toujours, les autres langages quand le runner est le serveur d\'exécution et d\'évaluation), et Exécuter pendant la tentative y exécute le programme pendant que l\'élève tape son entrée. Le runner ne garde un programme que pendant son exécution. Les réponses elles-mêmes sont conservées par le moteur de questions.';
$string['privacy:metadata:runner:code'] = 'Le programme écrit par l\'élève';
$string['privacy:metadata:runner:stdin'] = 'L\'entrée d\'un test, ou l\'entrée que l\'élève tape';
$string['privacy:metadata:runner:userid'] = 'L\'identifiant de l\'élève, dans un jeton signé pour Exécuter pendant la tentative, pour limiter le nombre de programmes que chaque utilisateur exécute en même temps';
$string['randomallok'] = 'La solution modèle s\'est exécutée sans erreur sur les {$a} entrées.';
$string['randomfailed'] = 'La solution modèle a échoué sur {$a} entrées (en rouge).';
$string['randomgeneratorfailed'] = 'Le générateur a échoué : {$a}';
$string['randomnogenerator'] = 'Écrivez d\'abord un générateur d\'entrées en Python (champ avancé ci-dessus).';
$string['rowsextra'] = 'Lignes en trop ({$a})';
$string['rowsmissing'] = 'Lignes manquantes ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Exécuter les tests';
$string['sandboxfailed'] = 'Le programme n\'a pas pu être vérifié sur le serveur (Jobe). Votre enseignant le notera.';
$string['savefailing'] = 'Enregistrer même si la solution échoue aux tests';
$string['showtests'] = 'Tests pendant la tentative';
$string['showtests_desc'] = 'Les élèves peuvent exécuter les tests non cachés avant d\'envoyer';
$string['solution'] = 'Solution';
$string['solution_help'] = 'Le programme de l\'enseignant. Les sorties attendues vides des tests sont remplies en l\'exécutant à l\'enregistrement de la question ; les élèves le voient comme bonne réponse dans la relecture.';
$string['solutioncheck'] = 'Vérification de la solution';
$string['solutioncheck_help'] = 'À l\'enregistrement de la question, la solution est exécutée sur Jobe avec l\'entrée de chaque test qui a une sortie attendue, et la question n\'est enregistrée que si elle les réussit tous. Cochez cette case pour enregistrer quand même, par exemple pendant que vous écrivez encore les tests. Quand Jobe ne peut pas être joint, la question est enregistrée sans la vérification.';
$string['solutionfails'] = 'La solution échoue à ce test. Sa sortie : {$a}';
$string['solutionis'] = 'Une solution :';
$string['solutionnocompile'] = 'La solution ne compile pas : {$a}';
$string['suffix'] = 'Code après';
$string['suffix_help'] = 'Code ajouté après le programme de l\'élève lors de l\'exécution, par exemple une fonction main qui appelle la fonction de l\'élève, ou la fin d\'une classe. Les élèves ne le voient pas dans l\'éditeur.';
$string['suggestadd'] = 'Ajouter les choisis comme tests';
$string['suggestadded'] = '{$a} tests ajoutés (cachés, poids 1). Enregistrez la question pour les garder.';
$string['suggestai'] = 'Suggérer des cas limites (IA)';
$string['suggestfailed'] = 'L\'IA n\'a pas pu être interrogée : {$a}';
$string['suggesting'] = 'Exécution de la solution modèle sur les entrées…';
$string['suggestinput'] = 'Entrée';
$string['suggestnoai'] = 'L\'IA du site ne peut pas être utilisée ici.';
$string['suggestnone'] = 'L\'IA n\'a donné aucune entrée utilisable.';
$string['suggestnoroom'] = 'Pas assez de tests vides : ajoutez-en {$a} de plus ci-dessous et recommencez.';
$string['suggestnosolution'] = 'Écrivez d\'abord la solution modèle.';
$string['suggestoutput'] = 'Sortie de la solution modèle';
$string['suggestpolicy'] = 'Acceptez la politique d\'IA du site pour l\'utiliser.';
$string['suggestrandom'] = 'Vérifier avec des entrées aléatoires';
$string['suggestrunfailed'] = 'La solution modèle a échoué sur cette entrée :';
$string['template'] = 'Code de départ';
$string['template_help'] = 'Code dont les élèves partent dans l\'éditeur ; peut être vide. Pour un code à compléter, écrivez un programme entier et mettez {{BLANK}} seul sur une ligne partout où les élèves doivent écrire ; le reste est verrouillé pour eux.';
$string['test'] = 'Test';
$string['testarguments'] = 'Arguments';
$string['testcalln'] = 'Test {no} : appel de fonction';
$string['testcalln_help'] = 'Une fonction de la réponse, ses arguments et le résultat attendu, écrits dans le langage de la question. Ils remplissent le code du test avec une vérification (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), que vous pouvez modifier. Ces trois champs ne sont pas enregistrés. En Java, C# (<code>AssertEq</code>…), JavaScript et TypeScript, le code du test peut utiliser <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code> ; <code>assertEq</code> compare les tableaux et les objets par valeur.';
$string['testcode'] = 'Code du test';
$string['testcode_help'] = 'Code exécuté dans ce test, par exemple un appel de la fonction que l\'élève écrit : <code>printf("%d\\n", sum(2, 3));</code> ou <code>print(sum(2, 3))</code>. Il peut être vide.

* Si le code après le programme de l\'élève contient le marqueur <code>{{TEST}}</code>, par exemple dans un main que vous écrivez, le code du test prend sa place.
* Sinon, un programme C ou C++ sans main en reçoit un : <code>int main(void) { test code return 0; }</code>.
* Dans les autres langages, le code du test est ajouté à la fin du programme.
* En JavaScript et TypeScript, un code de test qui appelle <code>request(</code> teste le serveur HTTP que le programme démarre, par exemple <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (nécessite le CodeLab runner).

Le test peut aussi avoir une entrée. Les élèves voient le code des tests qui ne sont pas cachés.';
$string['testcoden'] = 'Test {no} : code du test';
$string['testexpected'] = 'Sortie attendue';
$string['testfailed'] = 'Test {$a} : échoué';
$string['testfunction'] = 'Fonction';
$string['testgot'] = 'Sortie';
$string['testhidden'] = 'Caché aux élèves';
$string['testinputn'] = 'Test {no} : entrée';
$string['testoutexpected'] = 'Contenu attendu du fichier de sortie';
$string['testoutfile'] = 'Fichier de sortie';
$string['testoutfile_help'] = 'Nom d\'un fichier que le programme doit écrire, par exemple <code>results.csv</code>. Le test réussit quand la sortie et le contenu de ce fichier sont ceux attendus ; ils sont comparés de la même façon. Laissez le contenu vide pour le prendre de la solution. Nécessite le CodeLab runner.';
$string['testpartial'] = 'Test {$a->number} : {$a->percent} % juste';
$string['testpassed'] = 'Test {$a} : réussi';
$string['testresult'] = 'Résultat attendu';
$string['tests'] = 'Tests';
$string['tests_desc'] = 'Chaque test donne une entrée au programme et compare sa sortie à la sortie attendue. Laissez la sortie attendue vide pour la prendre de la solution. Sans tests, l\'enseignant note les réponses.';
$string['testsetupn'] = 'Données de ce test (SQL)';
$string['testsetupn_help'] = 'SQL exécuté après le code caché avant la réponse et avant la réponse elle-même, par exemple INSERT, UPDATE ou DELETE de lignes d\'exemple. Avec des données différentes dans chaque test, la même requête est vérifiée sur plusieurs jeux de données, donc une réponse qui recopie seulement les lignes attendues ne réussit pas. Cochez SQL : comparer uniquement la sortie du code de test quand la réponse modifie la base (INSERT, UPDATE, DELETE, CREATE TABLE) : le code de test (par exemple SELECT * FROM book ORDER BY id) montre alors l\'état de la base et seule sa sortie est comparée.';
$string['testsof'] = '{$a->passed} tests réussis sur {$a->total}';
$string['teststatecheck'] = 'SQL : comparer uniquement la sortie du code de test';
$string['teststdin'] = 'Entrée';
$string['testsummary'] = 'Tests réussis : {$a->passed} sur {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Poids';
$string['timelimit'] = 'Limite de temps par test (s)';
$string['timelimit_help'] = 'Secondes que peut durer un test : un test plus long échoue comme trop lent, même si sa sortie est juste. Vide : aucune limite. De 0.1 à 30. Seul le CodeLab runner indique la durée d\'un test ; sur Jobe ce champ n\'a aucun effet et seule la limite de temps CPU compte. Le temps est mesuré sur le serveur et inclut le démarrage du langage (environ 0.3 seconde pour Java et C#) : laissez une marge au-dessus du temps d\'une bonne solution.';
$string['tolerance'] = 'Tolérance';
$string['tolerance_help'] = 'Pour la comparaison avec des nombres : la plus grande différence entre deux nombres qui compte encore comme égalité, absolue ou relative au plus grand nombre. Avec 0.001, 3.1416 correspond à 3.1414 et 1000.4 à 1000.';
$string['tooslow'] = 'Trop lent : {$a->time} s, la limite est de {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS : la réponse est la page (index.html) ; les fichiers CSS et JS de la question sont pris par les éléments link et script ou ajoutés à la fin. Chaque code de test est une assertion JavaScript exécutée sur la page dans jsdom, par exemple expect($(\'h1\').textContent).toBe(\'Bonjour\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Aides : $, $$, text, style, click, type, submit, wait, expect. jsdom n\'a pas de mise en page : tailles et positions ne peuvent pas être testées. Exécuter montre la page.';

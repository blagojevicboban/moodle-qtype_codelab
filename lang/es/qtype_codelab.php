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
 * Strings for component 'qtype_codelab', language 'es' (Spanish).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Añadir {no} pruebas más';
$string['aihints'] = 'Explicaciones de la IA';
$string['aihints_help'] = 'Cuando el administrador ha activado las explicaciones de errores con IA de CodeLab para TinyMCE, los estudiantes tienen, bajo un mensaje del compilador o un error de su programa, un botón que pide a la IA del sitio que lo explique. La IA tiene la instrucción de no escribir nunca la corrección. Sin esta opción, el botón nunca se muestra en un cuestionario.';
$string['aihints_label'] = 'Los estudiantes pueden pedir a la IA que explique un mensaje del compilador o un error';
$string['answer'] = 'Programa';
$string['answerlabel'] = 'Su programa ({$a})';
$string['assist'] = 'Ayuda de escritura';
$string['badargs'] = 'Como máximo 16 argumentos, uno por línea, de 256 caracteres como máximo cada uno; SQL no tiene.';
$string['badlimit'] = 'Indique un número entero de 1 a {$a}, o déjelo vacío para el valor predeterminado.';
$string['badregex'] = 'Esta no es una expresión regular válida.';
$string['badtimelimit'] = 'Indique un número de segundos de 0.1 a 30, o déjelo vacío para no tener límite.';
$string['badtolerance'] = 'Indique un número de 0 o más, por ejemplo 0.001.';
$string['blanks_changed'] = 'La parte dada del programa no está como estaba.';
$string['blanks_instruction'] = 'Escribe tu código en los lugares vacíos. El resto del programa está dado y no se puede cambiar.';
$string['blanks_misplaced'] = 'Escriba {{BLANK}} solo en su línea. No se puede usar junto con la búsqueda del error.';
$string['blanks_solution'] = 'La solución debe ser todo el código inicial, con otras líneas solo en los lugares de {{BLANK}}.';
$string['blanks_unfilled'] = 'Escribe código en cada lugar vacío del programa.';
$string['bugline'] = 'Línea con el error';
$string['bugline_help'] = 'Número de la línea de la plantilla (el programa con el error) que contiene el error, contando desde 1. Los estudiantes eligen esta línea entre las líneas de la plantilla.';
$string['bugsafe'] = 'Líneas que no son el error';
$string['bugsafe_help'] = 'Líneas de la plantilla que seguro no son el error, por ejemplo 1-3, 7. Los estudiantes las ven bloqueadas y no pueden cambiarlas, así que tienen menos líneas que sospechar; la línea con el error queda libre. Déjelo vacío para no bloquear nada.';
$string['bugsafebug'] = 'La línea {$a} es la línea con el error: no se puede bloquear.';
$string['bulkcheck'] = 'Comprobar las soluciones CodeLab';
$string['bulkcheck_again'] = 'Comprobar de nuevo';
$string['bulkcheck_bank'] = 'Banco de preguntas';
$string['bulkcheck_done'] = '{$a->total} preguntas comprobadas: {$a->ok} superan todas sus pruebas, {$a->problems} necesitan atención.';
$string['bulkcheck_finished'] = 'Terminado.';
$string['bulkcheck_intro'] = 'La solución de cada una de las {$a} preguntas CodeLab de los bancos de preguntas de este curso se ejecuta en el servidor Jobe con las pruebas de su pregunta, una a una. Las preguntas cuya solución falla, no compila o falta aparecen primero. Los resultados de soluciones ya comprobadas se toman de la caché.';
$string['bulkcheck_none'] = 'No hay preguntas CodeLab en los bancos de preguntas de este curso.';
$string['bulkcheck_progress'] = 'Comprobando {$a->done} de {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Resultado';
$string['bulkcheck_start'] = 'Iniciar la comprobación';
$string['cachedef_orderchecks'] = 'Horas de las últimas comprobaciones del orden y de las salidas, para el límite por minuto';
$string['cachedef_results'] = 'Resultados de las pruebas de los programas enviados';
$string['check_compile'] = 'No compila';
$string['check_failed'] = 'Supera {$a->passed} de {$a->total} pruebas';
$string['check_jobe'] = 'Jobe no pudo ejecutarla';
$string['check_nosolution'] = 'Sin solución';
$string['check_notests'] = 'Sin pruebas (la califica el profesor)';
$string['check_ok'] = 'Supera todas las pruebas ({$a->total})';
$string['checker'] = 'Script de comprobación';
$string['checker_empty'] = 'Escriba el script de comprobación.';
$string['checker_error'] = 'El script de comprobación no funciona: {$a}';
$string['checker_help'] = 'Una función <code>check(stdin, actual, expected)</code> que recibe la entrada de una prueba, la salida del programa y la salida esperada. Devuelve True o False, un número de 0 a 1 (la parte de los puntos de la prueba), o un número y un mensaje para el estudiante. El script se ejecuta en el servidor después del programa del estudiante, como máximo 5 segundos para todas las pruebas juntas. Los estudiantes nunca lo ven, solo sus mensajes para las pruebas que no están ocultas. Cuando el script falla, el profesor califica la respuesta.';
$string['checker_language'] = 'Las preguntas de SQL y HTML no pueden usar un script de comprobación.';
$string['checker_limit'] = 'Demasiadas comprobaciones de la salida en un minuto. Espere un poco e inténtelo de nuevo.';
$string['checker_noresult'] = 'El script terminó sin resultado.';
$string['checker_unavailable'] = 'Las salidas no se han podido comprobar ahora. Inténtelo de nuevo en un momento; esto no cambia su calificación.';
$string['checkerlang'] = 'Lenguaje del script de comprobación';
$string['checkfailed'] = 'No se pudo comprobar el programa en el servidor (Jobe), así que este intento no cuenta. Pulse Comprobar de nuevo en un momento.';
$string['checkorder'] = 'Comprobar el orden';
$string['classanalysis'] = 'Análisis';
$string['classanswers'] = 'Respuestas';
$string['classempty'] = 'Todavía no hay respuestas.';
$string['classemptyoutput'] = '(sin salida)';
$string['classexportcsv'] = 'Exportar CSV';
$string['classgrades'] = 'Calificaciones (porcentaje)';
$string['classhidenames'] = 'Ocultar nombres';
$string['classmessages'] = 'Mensajes del compilador más frecuentes';
$string['classnotgraded'] = 'sin calificar';
$string['classother'] = 'No se analizan {$a} respuestas a otras versiones de la pregunta.';
$string['classpending'] = 'Se están comprobando {$a} respuestas más; el análisis crece en un momento.';
$string['classshownames'] = 'Mostrar nombres';
$string['classsimilar'] = 'Entregas similares';
$string['classsimilarnote'] = 'Comparadas localmente por estructura de código (ignorando nombres de variables, espacios, comentarios y código inicial); revise las respuestas antes de decidir.';
$string['classsimilarpart'] = 'Líneas {$a->a} de la primera y {$a->b} de la segunda ({$a->percent} %)';
$string['classstudent'] = 'Estudiante {$a}';
$string['classsummary'] = 'Respuestas: {$a->answers} · no compilan: {$a->compile} · error en una prueba: {$a->runtime} · por encima del límite de tiempo o memoria: {$a->timelimit}';
$string['classtest'] = 'Prueba {$a->n}: {$a->passed} de {$a->total} la superan';
$string['classtesthidden'] = 'Prueba {$a->n} (oculta): {$a->passed} de {$a->total} la superan';
$string['classunchecked'] = 'El servidor no pudo comprobar {$a} respuestas.';
$string['classwork'] = 'Trabajo de la clase';
$string['classwrong'] = 'Salidas erróneas frecuentes:';
$string['codeheader'] = 'Código';
$string['collapseall'] = 'Contraer todo';
$string['compare'] = 'Comparación de la salida';
$string['compare_help'] = 'Cómo se compara la salida del programa con la salida esperada de cada prueba.

* **Exactamente**: cuenta cada carácter.
* **Los espacios al final no cuentan**: se omiten los espacios al final de las líneas y las líneas vacías al final.
* **Líneas en cualquier orden**: como el anterior, pero las líneas pueden venir en cualquier orden, para consultas SQL sin ORDER BY.
* **Números con tolerancia**: las salidas se comparan palabra por palabra, y dos números son iguales cuando no difieren en más que la tolerancia (absoluta, o relativa al número mayor). Los espacios y saltos de línea entre las palabras no cuentan.
* **Expresión regular**: la salida esperada de cada prueba es una expresión regular (PCRE) que debe coincidir con toda la salida, por ejemplo <code>Sum: [0-9]+</code>. Las salidas esperadas vacías se rellenan a partir de la solución como patrones que solo coinciden con esa salida.
* **Script de comprobación**: un script suyo indica hasta qué punto la salida es correcta, para tareas con más de una salida correcta y para una parte de los puntos.';
$string['comparison_checker'] = 'Script de comprobación';
$string['comparison_exact'] = 'Exactamente';
$string['comparison_numbers'] = 'Números con tolerancia';
$string['comparison_regex'] = 'Expresión regular';
$string['comparison_spaces'] = 'Los espacios al final no cuentan';
$string['comparison_unordered'] = 'Líneas en cualquier orden (filas SQL)';
$string['compileerror'] = 'El programa no compila:';
$string['cputime'] = 'Límite de tiempo de CPU (segundos)';
$string['cputime_help'] = 'Tiempo de CPU máximo de una ejecución de una prueba cuando se califica la respuesta. Vacío: el ajuste del plugin del editor CodeLab (5 segundos si no se cambió). Como máximo {$a} segundos (fijado por el administrador). Ejecutar y Ejecutar las pruebas durante el intento mantienen el ajuste del sitio.';
$string['distractors'] = 'Líneas distractoras';
$string['distractors_help'] = 'Líneas que se mezclan con las líneas de la solución pero no pertenecen a ella, una por línea (por ejemplo una condición equivocada o una línea innecesaria). Los estudiantes que las usan no superan las pruebas.';
$string['expandall'] = 'Expandir todo';
$string['failed'] = 'No superada';
$string['findbug'] = 'Encontrar el error';
$string['findbug_help'] = 'La plantilla es el programa con un error y la solución es el programa correcto. Los estudiantes eligen la línea con el error y corrigen el programa. La mitad de la nota es por la línea correcta y la otra mitad por una corrección que pase las pruebas. Las pruebas deben distinguir los dos programas.';
$string['findbug_instruction'] = 'Este programa tiene un error. Elija la línea que lo tiene y luego corrija el programa en el editor de abajo.';
$string['findbug_label'] = 'Los estudiantes encuentran la línea con el error y la corrigen';
$string['findbug_legend'] = 'Línea con el error';
$string['findbug_line'] = 'Línea {$a}';
$string['findbug_lineright'] = 'Ha encontrado la línea con el error.';
$string['findbug_linewrong'] = 'El error está en la línea {$a}.';
$string['findbug_noline'] = 'Elija la línea con el error.';
$string['findbugbadline'] = 'Introduzca una línea de la plantilla, de 1 a {$a}.';
$string['findbugbadlinesuggest'] = 'Introduzca la línea con el error. La plantilla y la solución difieren en la línea: {$a}.';
$string['findbugnosolution'] = 'Una pregunta «Encontrar el error» necesita el programa correcto como solución.';
$string['findbugnotemplate'] = 'Una pregunta «Encontrar el error» necesita la plantilla: el programa con el error.';
$string['findbugnotests'] = 'Una pregunta «Encontrar el error» necesita al menos una prueba.';
$string['gaps'] = 'Huecos para completar';
$string['gaps_help'] = 'Número de expresiones ocultas como huecos en las líneas de un problema de Parsons (0 solo para ordenar). Los estudiantes los completan mientras ordenan las líneas.';
$string['gaps_none'] = '0 (solo ordenar)';
$string['generator'] = 'Generador de entradas (Python)';
$string['generator_help'] = 'Unas líneas de Python que imprimen una entrada aleatoria de la tarea. Comprobar con entradas aleatorias lo ejecuta 20 veces con otra semilla, ejecuta la solución modelo con cada entrada y muestra en cuáles falla. El generador no se guarda.';
$string['hiddensummary'] = 'Pruebas ocultas superadas: {$a->passed} de {$a->total}';
$string['history'] = 'Historial de escritura';
$string['history_help'] = 'Mientras se responde, se guardan instantáneas del código con el intento: cada 25 segundos si el código cambia, al momento al insertar más de 50 caracteres de una vez y en cada Ejecutar y Comprobar. En la revisión, los profesores que ven los informes del cuestionario obtienen una línea de tiempo con las grandes inserciones marcadas. Se avisa a los estudiantes.';
$string['history_label'] = 'Registrar cómo se escribe la respuesta (línea de tiempo en la revisión)';
$string['historychecks'] = 'Comprobaciones';
$string['historycode'] = 'Código en la instantánea elegida';
$string['historycompare'] = 'Comparar con';
$string['historycompare_final'] = 'La respuesta final';
$string['historycompare_previous'] = 'La instantánea anterior';
$string['historycompare_start'] = 'El inicio (la plantilla)';
$string['historyfixes'] = 'Correcciones rápidas usadas';
$string['historyinsert'] = '{$a} caracteres insertados de una vez';
$string['historyminutes'] = 'Minutos de la primera a la última instantánea';
$string['historynotice'] = 'Cómo escribe esta respuesta (instantáneas del código) se guarda con el intento para su profesor.';
$string['historypasted'] = 'Parte de la respuesta insertada de una vez';
$string['historypastes'] = 'Grandes inserciones';
$string['historypos'] = 'Instantánea {$a->number} de {$a->total}, {$a->time} después de la primera';
$string['historyruns'] = 'Ejecuciones';
$string['historysetting'] = 'Historial de escritura';
$string['historysetting_desc'] = 'Registrar cómo se escriben las respuestas en las preguntas con la opción activada. Desactivado: no se registra nada en este sitio.';
$string['historyslider'] = 'Instantánea';
$string['historytitle'] = 'Cómo se escribió la respuesta ({$a} instantáneas)';
$string['historywarning'] = 'Más de la mitad de esta respuesta se insertó de una vez.';
$string['httpneedsrunner'] = 'Una prueba de un servidor HTTP (request) solo es posible cuando los programas de este lenguaje se califican en CodeLab runner.';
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
$string['lang_web'] = 'HTML / CSS / JS (aserciones)';
$string['language'] = 'Lenguaje de programación';
$string['lockframe'] = 'Mostrar el código anterior y posterior';
$string['lockframe_help'] = 'Desactivado (por defecto): el código anterior y posterior a la respuesta está oculto y se añade al ejecutar el programa. Activado: los estudiantes lo ven como líneas bloqueadas alrededor del lugar donde escriben. Pueden leerlo pero no cambiarlo, y como respuesta solo se guardan sus líneas. No para SQL, problemas de Parsons, Encuentra el error ni preguntas con archivos.';
$string['lockframe_label'] = 'Los estudiantes ven el código anterior y posterior, bloqueado';
$string['lockframe_locked'] = 'Esta parte del programa está bloqueada.';
$string['maxcputime'] = 'Tiempo de CPU máximo de una pregunta';
$string['maxcputime_desc'] = 'Las preguntas no pueden pedir a Jobe más tiempo de CPU que este, en segundos por ejecución.';
$string['maxmemory'] = 'Memoria máxima de una pregunta';
$string['maxmemory_desc'] = 'Las preguntas no pueden pedir a Jobe más memoria que esta, en MB por ejecución.';
$string['memorylimit'] = 'Límite de memoria (MB)';
$string['memorylimit_help'] = 'Memoria máxima de una ejecución de una prueba cuando se califica la respuesta. Vacío: el valor predeterminado del servidor Jobe. Como máximo {$a} MB (fijado por el administrador). Un lenguaje que necesita más para arrancar (JavaScript necesita 1000 MB) recibe lo que necesita. En un CodeLab runner este límite no se aplica a Java, C# y JavaScript: allí reciben siempre un heap de 256 MB.';
$string['noanswer'] = 'Escriba primero un programa.';
$string['noassist'] = 'Desactivar el autocompletado y las pistas (para exámenes)';
$string['noexpected'] = 'Indique la salida esperada, o una solución para calcularla.';
$string['nopaste'] = 'Pegar';
$string['nopaste_help'] = 'Los estudiantes no pueden pegar ni soltar texto en el editor, así que deben escribir su programa. Escribir, deshacer y mover líneas dentro del editor siguen funcionando. Esto desalienta copiar de otras páginas en un examen, pero no es una garantía: un estudiante que desactive los scripts en el navegador aún puede pegar, así que combínelo con el informe de similitud del análisis de la clase.';
$string['nopaste_label'] = 'Bloquear pegar y soltar texto en el editor';
$string['nopastenotice'] = 'Pegar está desactivado en esta pregunta. Escriba su programa.';
$string['notes_line'] = 'Línea';
$string['notes_remove'] = 'Quitar';
$string['notes_save'] = 'Guardar nota';
$string['notes_text'] = 'Nota (vacía la quita)';
$string['notes_title'] = 'Notas del docente bajo las líneas de la respuesta';
$string['noteslimit'] = 'Esta respuesta tiene demasiadas notas.';
$string['ordercheck'] = 'Comprobación del orden';
$string['ordercheck_help'] = 'Los estudiantes pueden pulsar Comprobar el orden para ver cuántas líneas están en su sitio, nunca cuáles. Una línea está en su sitio cuando pertenece a la secuencia común más larga de sus líneas y las de la solución (en Python también con la misma sangría); los espacios no cuentan y las líneas distractoras nunca están en su sitio. Con parte de la nota: una respuesta que no pasa las pruebas obtiene hasta la mitad de la nota por las líneas en su sitio. Las pruebas siguen decidiendo la nota completa.';
$string['ordercheck_off'] = 'No';
$string['ordercheck_on'] = 'Sí';
$string['ordercheck_partial'] = 'Sí, con parte de la nota por el orden';
$string['ordercheckfailed'] = 'No se pudo comprobar el orden.';
$string['orderchecklimit'] = 'Demasiadas comprobaciones del orden por minuto. Espere un poco e inténtelo de nuevo.';
$string['orderresult'] = 'Líneas en su sitio: {$a->placed} de {$a->total}';
$string['outfilemissing'] = 'El programa no escribió el archivo {$a}.';
$string['outfilename'] = 'Archivo {$a}';
$string['outfileneedsrunner'] = 'Un archivo de salida solo se puede comprobar cuando los programas de este lenguaje se califican en CodeLab runner (no para SQL ni HTML).';
$string['params'] = 'Parámetros';
$string['params_badline'] = 'La línea {$a} no es correcta. Ejemplos: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Deje vacía la salida esperada para calcularla para cada variante.';
$string['params_count'] = 'Número de variantes';
$string['params_help'] = 'Dé a cada estudiante otros valores. Escriba un parámetro por línea y ponga {{k}} en el texto de la pregunta, el código y las pruebas. Un intervalo, una lista de valores o valores que van juntos: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Deje vacías las salidas esperadas: la solución las calcula para cada variante.';
$string['params_newvalues'] = 'Valores nuevos';
$string['params_nooutput'] = 'no se pudo calcular una salida esperada, así que la pregunta no se ha guardado. {$a}';
$string['params_regrade'] = 'La nueva versión de la pregunta no tiene una variante con los valores de este intento.';
$string['params_toomany'] = '{$a->variants} variantes con {$a->tests} pruebas son {$a->runs} ejecuciones de la solución y se permiten {$a->max}. Elija menos variantes o pruebas.';
$string['params_undeclared'] = 'Estas marcas no son parámetros y se quedan como están:';
$string['params_unused'] = 'No se usa en la pregunta: {$a}';
$string['params_variant'] = 'Variante {$a->number} ({$a->values})';
$string['parsons'] = 'Problema de Parsons';
$string['parsons_help'] = 'Los estudiantes no escriben el programa: reciben las líneas de la solución, mezcladas con las líneas distractoras, y las ordenan (en Python también con la sangría correcta). El programa que forman se califica con las pruebas como siempre.';
$string['parsons_label'] = 'Responder ordenando las líneas de la solución';
$string['parsonsadd'] = 'Añadir al programa: {$a}';
$string['parsonsanswer'] = 'Su programa';
$string['parsonsdown'] = 'Bajar';
$string['parsonsgap'] = 'Hueco en la línea {$a}';
$string['parsonshint'] = 'Arrastre las líneas a su programa en el orden correcto, o haga clic en una línea para añadirla al final. Puede que algunas líneas no se necesiten.';
$string['parsonsindent'] = 'Sangrar';
$string['parsonsnosolution'] = 'Un problema de Parsons necesita la solución: sus líneas son las que ordenan los estudiantes.';
$string['parsonsoutdent'] = 'Quitar sangría';
$string['parsonspool'] = 'Líneas';
$string['parsonsprogram'] = 'El programa formado por sus líneas (Ejecutar, Paso y las pruebas lo usan):';
$string['parsonsremove'] = 'Volver a las líneas';
$string['parsonsup'] = 'Subir';
$string['partial'] = 'Parcialmente correcto: {$a} %';
$string['passed'] = 'Superada';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'El estudiante escribe un programa en un editor de código. Con pruebas, el programa se ejecuta en el servidor Jobe con la entrada de cada prueba y se califica según la parte de pruebas cuya salida es correcta. Sin pruebas, lo califica el profesor.';
$string['pluginnameadding'] = 'Añadiendo una pregunta CodeLab';
$string['pluginnameediting'] = 'Editando una pregunta CodeLab';
$string['pluginnamesummary'] = 'El estudiante escribe un programa en C, C++, Python, Java o C#.';
$string['predict'] = 'Predecir la salida';
$string['predict_empty'] = 'Escribe una salida para cada entrada.';
$string['predict_help'] = 'El código inicial es el programa. Los estudiantes lo leen y escriben lo que imprime para la entrada de cada prueba; no pueden ejecutarlo antes de terminar. Cada prueba cuenta según su peso, y se muestran todas las pruebas, también las ocultas. Deje vacías las salidas esperadas para tomarlas del programa. En la revisión, donde se muestra la respuesta correcta, los estudiantes pueden ejecutar el programa y recorrerlo paso a paso.';
$string['predict_instruction'] = 'Lee el programa y escribe lo que imprime.';
$string['predict_label'] = 'Los estudiantes leen el programa y escriben su salida';
$string['predict_language'] = 'Predecir la salida no es para preguntas de SQL y HTML/CSS/JS.';
$string['predict_nooutput'] = 'No se pudo tomar la salida del programa. Compruebe el programa y sus entradas, o escriba usted las salidas esperadas.';
$string['predict_noprogram'] = 'Escriba el programa en el campo del código inicial.';
$string['predict_output'] = 'Lo que imprime el programa';
$string['predict_step'] = 'Ejecuta el programa o recórrelo paso a paso para ver cómo llegó a su salida.';
$string['predict_summary'] = 'Salidas correctas: {$a->passed} de {$a->total}';
$string['predict_yours'] = 'Tu salida';
$string['prefix'] = 'Código antes';
$string['prefix_help'] = 'Código que se añade antes del programa del estudiante al ejecutarlo, por ejemplo líneas #include o el inicio de una clase. Los estudiantes no lo ven en el editor.';
$string['privacy:metadata:history'] = 'Cómo se escribió una respuesta (instantáneas del código con sus horas) se guarda con el intento en el motor de preguntas, que lo exporta y lo borra con el intento.';
$string['privacy:metadata:jobe'] = 'Las respuestas se envían al servidor Jobe configurado por el administrador para ejecutarlas con las pruebas de la pregunta. Las respuestas en sí las guarda el motor de preguntas.';
$string['privacy:metadata:jobe:code'] = 'El programa que escribió el estudiante';
$string['privacy:metadata:jobe:stdin'] = 'La entrada de una prueba';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Cuando Python se ejecuta en el navegador durante un intento (Ejecutar y Paso), el navegador del estudiante carga Pyodide (el intérprete de Python) desde la dirección configurada por el administrador, por defecto el CDN jsDelivr. No se envía ninguna respuesta ni entrada.';
$string['privacy:metadata:pyodide:ipaddress'] = 'La dirección IP del navegador del estudiante, como en cualquier descarga';
$string['privacy:metadata:runner'] = 'Cuando el administrador configura un CodeLab runner (propio o alojado), las respuestas se envían allí para ejecutarlas con las pruebas de la pregunta (SQL siempre, otros lenguajes cuando el runner es el servidor de ejecución y calificación), y Ejecutar durante el intento ejecuta allí el programa mientras el estudiante escribe su entrada. El runner guarda un programa solo mientras se ejecuta. Las respuestas en sí las guarda el motor de preguntas.';
$string['privacy:metadata:runner:code'] = 'El programa que escribió el estudiante';
$string['privacy:metadata:runner:stdin'] = 'La entrada de una prueba, o la entrada que escribe el estudiante';
$string['privacy:metadata:runner:userid'] = 'El id del estudiante, en un token firmado para Ejecutar durante el intento, para limitar el número de programas que cada usuario ejecuta a la vez';
$string['randomallok'] = 'La solución modelo se ejecutó sin errores en las {$a} entradas.';
$string['randomfailed'] = 'La solución modelo falló en {$a} entradas (en rojo).';
$string['randomgeneratorfailed'] = 'El generador falló: {$a}';
$string['randomnogenerator'] = 'Escriba primero un generador de entradas en Python (campo avanzado arriba).';
$string['rowsextra'] = 'Filas que sobran ({$a})';
$string['rowsmissing'] = 'Filas que faltan ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Ejecutar las pruebas';
$string['sandboxfailed'] = 'No se pudo comprobar el programa en el servidor (Jobe). Su profesor lo calificará.';
$string['savefailing'] = 'Guardar aunque la solución no supere las pruebas';
$string['showtests'] = 'Pruebas durante el intento';
$string['showtests_desc'] = 'Los estudiantes pueden ejecutar las pruebas no ocultas antes de enviar';
$string['solution'] = 'Solución';
$string['solution_help'] = 'El programa del profesor. Las salidas esperadas vacías de las pruebas se rellenan ejecutándolo al guardar la pregunta; los estudiantes lo ven como respuesta correcta en la revisión.';
$string['solutioncheck'] = 'Comprobación de la solución';
$string['solutioncheck_help'] = 'Al guardar la pregunta, la solución se ejecuta en Jobe con la entrada de cada prueba que tiene una salida esperada, y la pregunta solo se guarda si las supera todas. Marque esta casilla para guardar de todos modos, por ejemplo mientras todavía escribe las pruebas. Cuando no se puede alcanzar Jobe, la pregunta se guarda sin la comprobación.';
$string['solutionfails'] = 'La solución no supera esta prueba. Su salida: {$a}';
$string['solutionis'] = 'Una solución:';
$string['solutionnocompile'] = 'La solución no compila: {$a}';
$string['suffix'] = 'Código después';
$string['suffix_help'] = 'Código que se añade después del programa del estudiante al ejecutarlo, por ejemplo una función main que llama a la función del estudiante, o el final de una clase. Los estudiantes no lo ven en el editor.';
$string['suggestadd'] = 'Añadir los elegidos como pruebas';
$string['suggestadded'] = '{$a} pruebas añadidas (ocultas, peso 1). Guarde la pregunta para conservarlas.';
$string['suggestai'] = 'Sugerir casos límite (IA)';
$string['suggestfailed'] = 'No se pudo consultar a la IA: {$a}';
$string['suggesting'] = 'Ejecutando la solución modelo con las entradas…';
$string['suggestinput'] = 'Entrada';
$string['suggestnoai'] = 'La IA del sitio no se puede usar aquí.';
$string['suggestnone'] = 'La IA no dio entradas utilizables.';
$string['suggestnoroom'] = 'No hay suficientes pruebas vacías: añada {$a} más abajo y repita.';
$string['suggestnosolution'] = 'Escriba primero la solución modelo.';
$string['suggestoutput'] = 'Salida de la solución modelo';
$string['suggestpolicy'] = 'Acepte la política de IA del sitio para usarla.';
$string['suggestrandom'] = 'Comprobar con entradas aleatorias';
$string['suggestrunfailed'] = 'La solución modelo falló con esta entrada:';
$string['template'] = 'Código inicial';
$string['template_help'] = 'Código desde el que empiezan los estudiantes en el editor; puede estar vacío. Para completar código, escriba un programa entero y ponga {{BLANK}} solo en una línea donde los estudiantes deban escribir; el resto queda bloqueado para ellos.';
$string['test'] = 'Prueba';
$string['testarguments'] = 'Argumentos';
$string['testcalln'] = 'Prueba {no}: llamada a una función';
$string['testcalln_help'] = 'Una función de la respuesta, sus argumentos y el resultado esperado, escritos en el lenguaje de la pregunta. Con ellos se rellena el código de la prueba con una comprobación (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), que se puede editar. Estos tres campos no se guardan. En Java, C# (<code>AssertEq</code>…), JavaScript y TypeScript el código de la prueba puede usar <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> compara arrays y objetos por valor.';
$string['testcode'] = 'Código de la prueba';
$string['testcode_help'] = 'Código que se ejecuta en esta prueba, por ejemplo una llamada a la función que escribe el estudiante: <code>printf("%d\\n", sum(2, 3));</code> o <code>print(sum(2, 3))</code>. Puede estar vacío.

* Si el código después del programa del estudiante tiene la marca <code>{{TEST}}</code>, por ejemplo dentro de un main que usted escribe, el código de la prueba ocupa su lugar.
* Si no, un programa en C o C++ sin main recibe uno: <code>int main(void) { test code return 0; }</code>.
* En otros lenguajes el código de la prueba se añade al final del programa.
* En JavaScript y TypeScript, un código de prueba que llama a <code>request(</code> prueba el servidor HTTP que inicia el programa, por ejemplo <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (necesita CodeLab runner).

La prueba también puede tener una entrada. Los estudiantes ven el código de las pruebas que no están ocultas.';
$string['testcoden'] = 'Prueba {no}: código de la prueba';
$string['testexpected'] = 'Salida esperada';
$string['testfailed'] = 'Prueba {$a}: no superada';
$string['testfunction'] = 'Función';
$string['testgot'] = 'Salida';
$string['testhidden'] = 'Oculta a los estudiantes';
$string['testinputn'] = 'Prueba {no}: entrada';
$string['testoutexpected'] = 'Contenido esperado del archivo de salida';
$string['testoutfile'] = 'Archivo de salida';
$string['testoutfile_help'] = 'Nombre de un archivo que el programa debe escribir, por ejemplo <code>results.csv</code>. La prueba se supera cuando la salida y el contenido del archivo son los esperados; ambos se comparan de la misma forma. Deje el contenido vacío para tomarlo de la solución. Requiere CodeLab runner.';
$string['testpartial'] = 'Prueba {$a->number}: {$a->percent} % correcto';
$string['testpassed'] = 'Prueba {$a}: superada';
$string['testresult'] = 'Resultado esperado';
$string['tests'] = 'Pruebas';
$string['tests_desc'] = 'Cada prueba da una entrada al programa y compara su salida con la salida esperada. Deje vacía la salida esperada para tomarla de la solución. Sin pruebas, el profesor califica las respuestas.';
$string['testsetupn'] = 'Datos de esta prueba (SQL)';
$string['testsetupn_help'] = 'SQL que se ejecuta después del código oculto anterior a la respuesta y antes de la propia respuesta, por ejemplo INSERT, UPDATE o DELETE de filas de ejemplo. Con datos distintos en cada prueba, la misma consulta se comprueba con varios conjuntos de datos, de modo que una respuesta que solo copia las filas esperadas no pasa. Marque SQL: comparar solo la salida del código de prueba cuando la respuesta modifica la base de datos (INSERT, UPDATE, DELETE, CREATE TABLE): entonces el código de prueba (por ejemplo SELECT * FROM book ORDER BY id) muestra el estado de la base y solo se compara su salida.';
$string['testsof'] = '{$a->passed} de {$a->total} pruebas superadas';
$string['teststatecheck'] = 'SQL: comparar solo la salida del código de prueba';
$string['teststdin'] = 'Entrada';
$string['testsummary'] = 'Pruebas superadas: {$a->passed} de {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Peso';
$string['timelimit'] = 'Límite de tiempo por prueba (s)';
$string['timelimit_help'] = 'Segundos que puede durar una prueba: una prueba que tarda más falla por lenta, aunque su salida sea correcta. Vacío: sin límite. De 0.1 a 30. Solo el CodeLab runner informa cuánto duró una prueba; en Jobe este campo no tiene efecto y el único límite es el de tiempo de CPU. El tiempo se mide en el servidor e incluye el arranque del lenguaje (unos 0.3 segundos para Java y C#), así que deje margen sobre el tiempo de una buena solución.';
$string['tolerance'] = 'Tolerancia';
$string['tolerance_help'] = 'Para la comparación con números: la mayor diferencia entre dos números que todavía cuenta como igualdad, absoluta o relativa al número mayor. Con 0.001, 3.1416 coincide con 3.1414 y 1000.4 con 1000.';
$string['tooslow'] = 'Demasiado lento: {$a->time} s, el límite es {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: la respuesta es la página (index.html); los archivos CSS y JS de la pregunta se toman con elementos link y script o se añaden al final. Cada código de prueba es una aserción JavaScript que se ejecuta sobre la página en jsdom, por ejemplo expect($(\'h1\').textContent).toBe(\'Hola\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Funciones: $, $$, text, style, click, type, submit, wait, expect. jsdom no tiene diseño: tamaños y posiciones no se pueden probar. Ejecutar muestra la página.';

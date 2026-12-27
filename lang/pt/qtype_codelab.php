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
 * Strings for component 'qtype_codelab', language 'pt' (Portuguese).
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Acrescentar mais {no} testes';
$string['aihints'] = 'Explicações da IA';
$string['aihints_help'] = 'Quando o administrador ativou as explicações de erros pela IA do CodeLab para TinyMCE, os alunos têm, por baixo de uma mensagem do compilador ou de um erro do seu programa, um botão que pede à IA do site que o explique. A IA tem a instrução de nunca escrever a correção. Sem esta opção, o botão nunca é mostrado num teste.';
$string['aihints_label'] = 'Os alunos podem pedir à IA que explique uma mensagem do compilador ou um erro';
$string['answer'] = 'Programa';
$string['answerlabel'] = 'O seu programa ({$a})';
$string['assist'] = 'Ajuda à escrita';
$string['badargs'] = 'No máximo 16 argumentos, um por linha, cada um com no máximo 256 caracteres; SQL não tem.';
$string['badlimit'] = 'Indique um número inteiro de 1 a {$a}, ou deixe vazio para o valor por omissão.';
$string['badregex'] = 'Esta não é uma expressão regular válida.';
$string['badtimelimit'] = 'Indique um número de segundos de 0.1 a 30, ou deixe vazio para não haver limite.';
$string['badtolerance'] = 'Indique um número igual ou maior que 0, por exemplo 0.001.';
$string['blanks_changed'] = 'A parte dada do programa não está como estava.';
$string['blanks_instruction'] = 'Escreva o seu código nos espaços vazios. O resto do programa é dado e não pode ser alterado.';
$string['blanks_misplaced'] = 'Escreva {{BLANK}} sozinho na sua linha. Não pode ser usado em conjunto com a procura do erro.';
$string['blanks_solution'] = 'A solução deve ser todo o código inicial, com outras linhas apenas nos lugares de {{BLANK}}.';
$string['blanks_unfilled'] = 'Escreva código em cada espaço vazio do programa.';
$string['bugline'] = 'Linha com o erro';
$string['bugline_help'] = 'Número da linha do modelo (o programa com o erro) que contém o erro, a contar de 1. Os alunos escolhem esta linha entre as linhas do modelo.';
$string['bugsafe'] = 'Linhas que não são o erro';
$string['bugsafe_help'] = 'Linhas do modelo que certamente não são o erro, por exemplo 1-3, 7. Os alunos veem-nas bloqueadas e não as podem alterar, por isso têm menos linhas a suspeitar; a linha com o erro fica livre. Deixe vazio para não bloquear nada.';
$string['bugsafebug'] = 'A linha {$a} é a linha com o erro: não pode ser bloqueada.';
$string['bulkcheck'] = 'Verificar as soluções CodeLab';
$string['bulkcheck_again'] = 'Verificar de novo';
$string['bulkcheck_bank'] = 'Banco de perguntas';
$string['bulkcheck_done'] = '{$a->total} perguntas verificadas: {$a->ok} passam todos os seus testes, {$a->problems} precisam de atenção.';
$string['bulkcheck_finished'] = 'Terminado.';
$string['bulkcheck_intro'] = 'A solução de cada uma das {$a} perguntas CodeLab dos bancos de perguntas desta disciplina é executada no servidor Jobe com os testes da sua pergunta, uma a uma. As perguntas cuja solução falha, não compila ou falta aparecem primeiro. Os resultados de soluções já verificadas vêm da cache.';
$string['bulkcheck_none'] = 'Não há perguntas CodeLab nos bancos de perguntas desta disciplina.';
$string['bulkcheck_progress'] = 'A verificar {$a->done} de {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Resultado';
$string['bulkcheck_start'] = 'Iniciar a verificação';
$string['cachedef_orderchecks'] = 'Horas das últimas verificações da ordem e das saídas, para o limite por minuto';
$string['cachedef_results'] = 'Resultados dos testes dos programas submetidos';
$string['check_compile'] = 'Não compila';
$string['check_failed'] = 'Passa {$a->passed} de {$a->total} testes';
$string['check_jobe'] = 'O Jobe não a conseguiu executar';
$string['check_nosolution'] = 'Sem solução';
$string['check_notests'] = 'Sem testes (avaliada pelo professor)';
$string['check_ok'] = 'Passa todos os testes ({$a->total})';
$string['checker'] = 'Script de verificação';
$string['checker_empty'] = 'Escreva o script de verificação.';
$string['checker_error'] = 'O script de verificação não funciona: {$a}';
$string['checker_help'] = 'Uma função <code>check(stdin, actual, expected)</code> que recebe a entrada de um teste, a saída do programa e a saída esperada. Devolve True ou False, um número de 0 a 1 (a parte dos pontos do teste), ou um número e uma mensagem para o aluno. O script é executado no servidor depois do programa do aluno, no máximo 5 segundos para todos os testes em conjunto. Os alunos nunca o veem, apenas as suas mensagens para os testes que não estão ocultos. Quando o script falha, o professor avalia a resposta.';
$string['checker_language'] = 'As perguntas de SQL e HTML não podem usar um script de verificação.';
$string['checker_limit'] = 'Demasiadas verificações da saída num minuto. Aguarde um pouco e tente novamente.';
$string['checker_noresult'] = 'O script terminou sem resultado.';
$string['checker_unavailable'] = 'Não foi possível verificar as saídas agora. Tente novamente dentro de momentos; isto não altera a sua nota.';
$string['checkerlang'] = 'Linguagem do script de verificação';
$string['checkfailed'] = 'Não foi possível verificar o programa no servidor (Jobe), por isso esta tentativa não conta. Prima Verificar de novo daqui a pouco.';
$string['checkorder'] = 'Verificar a ordem';
$string['classanalysis'] = 'Análise';
$string['classanswers'] = 'Respostas';
$string['classempty'] = 'Ainda não há respostas.';
$string['classemptyoutput'] = '(sem saída)';
$string['classexportcsv'] = 'Exportar CSV';
$string['classgrades'] = 'Notas (percentagem)';
$string['classhidenames'] = 'Ocultar nomes';
$string['classmessages'] = 'Mensagens do compilador mais frequentes';
$string['classnotgraded'] = 'não avaliada';
$string['classother'] = '{$a} respostas a outras versões da pergunta não são analisadas.';
$string['classpending'] = 'Estão a ser verificadas mais {$a} respostas; a análise cresce daqui a pouco.';
$string['classshownames'] = 'Mostrar nomes';
$string['classsimilar'] = 'Submissões semelhantes';
$string['classsimilarnote'] = 'Comparadas localmente pela estrutura do código (ignorando nomes de variáveis, espaços, comentários e código inicial); reveja as respostas antes de decidir.';
$string['classsimilarpart'] = 'Linhas {$a->a} da primeira e {$a->b} da segunda ({$a->percent} %)';
$string['classstudent'] = 'Aluno {$a}';
$string['classsummary'] = 'Respostas: {$a->answers} · não compilam: {$a->compile} · erro num teste: {$a->runtime} · acima do limite de tempo ou memória: {$a->timelimit}';
$string['classtest'] = 'Teste {$a->n}: {$a->passed} de {$a->total} passam';
$string['classtesthidden'] = 'Teste {$a->n} (oculto): {$a->passed} de {$a->total} passam';
$string['classunchecked'] = 'O servidor não conseguiu verificar {$a} respostas.';
$string['classwork'] = 'Trabalho da turma';
$string['classwrong'] = 'Saídas erradas frequentes:';
$string['codeheader'] = 'Código';
$string['collapseall'] = 'Recolher tudo';
$string['compare'] = 'Comparação da saída';
$string['compare_help'] = 'Como a saída do programa é comparada com a saída esperada de cada teste.

* **Exatamente**: cada carácter conta.
* **Os espaços no fim não contam**: os espaços no fim das linhas e as linhas vazias no fim são ignorados.
* **Linhas por qualquer ordem**: como o anterior, mas as linhas podem vir por qualquer ordem, para consultas SQL sem ORDER BY.
* **Números com tolerância**: as saídas são comparadas palavra a palavra, e dois números são iguais quando não diferem mais do que a tolerância (absoluta, ou relativa ao número maior). Os espaços e as mudanças de linha entre as palavras não contam.
* **Expressão regular**: a saída esperada de cada teste é uma expressão regular (PCRE) que tem de corresponder a toda a saída, por exemplo <code>Sum: [0-9]+</code>. As saídas esperadas vazias são preenchidas a partir da solução com padrões que só correspondem a essa saída.
* **Script de verificação**: um script seu indica até que ponto a saída está certa, para tarefas com mais de uma saída certa e para parte dos pontos.';
$string['comparison_checker'] = 'Script de verificação';
$string['comparison_exact'] = 'Exatamente';
$string['comparison_numbers'] = 'Números com tolerância';
$string['comparison_regex'] = 'Expressão regular';
$string['comparison_spaces'] = 'Os espaços no fim não contam';
$string['comparison_unordered'] = 'Linhas por qualquer ordem (linhas SQL)';
$string['compileerror'] = 'O programa não compila:';
$string['cputime'] = 'Limite de tempo de CPU (segundos)';
$string['cputime_help'] = 'Tempo de CPU máximo de uma execução de um teste quando a resposta é avaliada. Vazio: a definição do plugin do editor CodeLab (5 segundos, salvo alteração). No máximo {$a} segundos (definido pelo administrador). Executar e Executar os testes na tentativa mantêm a definição do site.';
$string['distractors'] = 'Linhas de distração';
$string['distractors_help'] = 'Linhas misturadas com as linhas da solução mas que não fazem parte dela, uma por linha (por exemplo uma condição errada ou uma linha desnecessária). Os alunos que as usam não passam os testes.';
$string['expandall'] = 'Expandir tudo';
$string['failed'] = 'Falhou';
$string['findbug'] = 'Encontrar o erro';
$string['findbug_help'] = 'O modelo é o programa com um erro e a solução é o programa correto. Os alunos escolhem a linha com o erro e corrigem o programa. Metade da nota é pela linha certa e metade por uma correção que passe nos testes. Os testes devem distinguir os dois programas.';
$string['findbug_instruction'] = 'Este programa tem um erro. Escolha a linha que o contém e depois corrija o programa no editor abaixo.';
$string['findbug_label'] = 'Os alunos encontram a linha com o erro e corrigem-na';
$string['findbug_legend'] = 'Linha com o erro';
$string['findbug_line'] = 'Linha {$a}';
$string['findbug_lineright'] = 'Encontrou a linha com o erro.';
$string['findbug_linewrong'] = 'O erro está na linha {$a}.';
$string['findbug_noline'] = 'Escolha a linha com o erro.';
$string['findbugbadline'] = 'Introduza uma linha do modelo, de 1 a {$a}.';
$string['findbugbadlinesuggest'] = 'Introduza a linha com o erro. O modelo e a solução diferem na linha: {$a}.';
$string['findbugnosolution'] = 'Uma pergunta «Encontrar o erro» precisa do programa correto como solução.';
$string['findbugnotemplate'] = 'Uma pergunta «Encontrar o erro» precisa do modelo: o programa com o erro.';
$string['findbugnotests'] = 'Uma pergunta «Encontrar o erro» precisa de pelo menos um teste.';
$string['gaps'] = 'Lacunas para preencher';
$string['gaps_help'] = 'Número de expressões ocultas como lacunas nas linhas de um problema de Parsons (0 apenas ordenação). Os estudantes preenchem-nas enquanto ordenam as linhas.';
$string['gaps_none'] = '0 (apenas ordenação)';
$string['generator'] = 'Gerador de entradas (Python)';
$string['generator_help'] = 'Algumas linhas de Python que imprimem uma entrada aleatória da tarefa. Verificar com entradas aleatórias executa-o 20 vezes com outra semente, executa a solução modelo em cada entrada e mostra onde falha. O gerador não é guardado.';
$string['hiddensummary'] = 'Testes ocultos passados: {$a->passed} de {$a->total}';
$string['history'] = 'Histórico de escrita';
$string['history_help'] = 'Enquanto o estudante responde, instantâneos do código são guardados com a tentativa: a cada 25 segundos se o código mudar, logo após a inserção de mais de 50 caracteres de uma vez e em cada Executar e Verificar. Na revisão, os professores que veem os relatórios do teste têm uma linha do tempo com as grandes inserções marcadas. Os estudantes são avisados.';
$string['history_label'] = 'Registar como a resposta é escrita (linha do tempo na revisão)';
$string['historychecks'] = 'Verificações';
$string['historycode'] = 'Código no instantâneo escolhido';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Correções rápidas usadas';
$string['historyinsert'] = '{$a} caracteres inseridos de uma vez';
$string['historyminutes'] = 'Minutos do primeiro ao último instantâneo';
$string['historynotice'] = 'A forma como escreve esta resposta (instantâneos do código) é guardada com a tentativa para o seu professor.';
$string['historypasted'] = 'Parte da resposta inserida de uma vez';
$string['historypastes'] = 'Grandes inserções';
$string['historypos'] = 'Instantâneo {$a->number} de {$a->total}, {$a->time} após o primeiro';
$string['historyruns'] = 'Execuções';
$string['historysetting'] = 'Histórico de escrita';
$string['historysetting_desc'] = 'Registar como as respostas são escritas nas perguntas com a opção ativa. Desligado: nada é registado neste site.';
$string['historyslider'] = 'Instantâneo';
$string['historytitle'] = 'Como a resposta foi escrita ({$a} instantâneos)';
$string['historywarning'] = 'Mais de metade desta resposta foi inserida de uma vez.';
$string['httpneedsrunner'] = 'Um teste de um servidor HTTP (request) só é possível quando os programas desta linguagem são avaliados no CodeLab runner.';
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
$string['lang_web'] = 'HTML / CSS / JS (asserções)';
$string['language'] = 'Linguagem de programação';
$string['lockframe'] = 'Mostrar o código antes e depois';
$string['lockframe_help'] = 'Desativado (predefinição): o código antes e depois da resposta fica oculto e é acrescentado quando o programa é executado. Ativado: os alunos veem-no como linhas bloqueadas à volta do local onde escrevem. Podem lê-lo mas não alterá-lo, e como resposta só são guardadas as suas próprias linhas. Não para SQL, problemas de Problema de Parsons, Encontrar o erro e perguntas com ficheiros.';
$string['lockframe_label'] = 'Os alunos veem o código antes e depois, bloqueado';
$string['lockframe_locked'] = 'Esta parte do programa está bloqueada.';
$string['maxcputime'] = 'Tempo de CPU máximo de uma pergunta';
$string['maxcputime_desc'] = 'As perguntas não podem pedir ao Jobe mais tempo de CPU do que este, em segundos por execução.';
$string['maxmemory'] = 'Memória máxima de uma pergunta';
$string['maxmemory_desc'] = 'As perguntas não podem pedir ao Jobe mais memória do que esta, em MB por execução.';
$string['memorylimit'] = 'Limite de memória (MB)';
$string['memorylimit_help'] = 'Memória máxima de uma execução de um teste quando a resposta é avaliada. Vazio: o valor por omissão do servidor Jobe. No máximo {$a} MB (definido pelo administrador). Uma linguagem que precisa de mais para arrancar (JavaScript precisa de 1000 MB) recebe o que precisa. Num CodeLab runner este limite não se aplica a Java, C# e JavaScript: aí recebem sempre um heap de 256 MB.';
$string['noanswer'] = 'Escreva primeiro um programa.';
$string['noassist'] = 'Desativar o preenchimento automático e as sugestões (para testes)';
$string['noexpected'] = 'Indique a saída esperada, ou uma solução a partir da qual a calcular.';
$string['nopaste'] = 'Colar';
$string['nopaste_help'] = 'Os alunos não podem colar nem largar texto no editor, por isso têm de escrever o programa. Escrever, anular e mover linhas dentro do editor continuam a funcionar. Isto desencoraja copiar de outras páginas num teste, mas não é uma garantia: um aluno que desative os scripts no navegador ainda pode colar, por isso combine-o com o relatório de semelhança da análise da turma.';
$string['nopaste_label'] = 'Bloquear colar e largar texto no editor';
$string['nopastenotice'] = 'Colar está desativado nesta pergunta. Escreva o seu programa.';
$string['notes_line'] = 'Linha';
$string['notes_remove'] = 'Remover';
$string['notes_save'] = 'Guardar nota';
$string['notes_text'] = 'Nota (vazia remove-a)';
$string['notes_title'] = 'Notas do docente sob as linhas da resposta';
$string['noteslimit'] = 'Esta resposta tem demasiadas notas.';
$string['ordercheck'] = 'Verificação da ordem';
$string['ordercheck_help'] = 'Os alunos podem premir Verificar a ordem para ver quantas linhas estão no seu lugar, nunca quais. Uma linha está no seu lugar quando pertence à sequência comum mais longa das suas linhas e das linhas da solução (em Python também com a mesma indentação); os espaços não contam e as linhas de distração nunca estão no lugar. Com parte da nota: uma resposta que falha os testes recebe até metade da nota pelas linhas no lugar. Os testes continuam a decidir a nota completa.';
$string['ordercheck_off'] = 'Não';
$string['ordercheck_on'] = 'Sim';
$string['ordercheck_partial'] = 'Sim, com parte da nota pela ordem';
$string['ordercheckfailed'] = 'Não foi possível verificar a ordem.';
$string['orderchecklimit'] = 'Demasiadas verificações da ordem por minuto. Aguarde um pouco e tente novamente.';
$string['orderresult'] = 'Linhas no lugar: {$a->placed} de {$a->total}';
$string['outfilemissing'] = 'O programa não escreveu o ficheiro {$a}.';
$string['outfilename'] = 'Ficheiro {$a}';
$string['outfileneedsrunner'] = 'Um ficheiro de saída só pode ser verificado quando os programas desta linguagem são avaliados no CodeLab runner (não para SQL nem HTML).';
$string['params'] = 'Parâmetros';
$string['params_badline'] = 'A linha {$a} não está correta. Exemplos: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Deixe a saída esperada vazia para a calcular para cada variante.';
$string['params_count'] = 'Número de variantes';
$string['params_help'] = 'Dê a cada aluno outros valores. Escreva um parâmetro por linha e ponha {{k}} no texto da pergunta, no código e nos testes. Um intervalo, uma lista de valores ou valores que andam juntos: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Deixe vazias as saídas esperadas: a solução calcula-as para cada variante.';
$string['params_newvalues'] = 'Novos valores';
$string['params_nooutput'] = 'não foi possível calcular uma saída esperada, por isso a pergunta não foi guardada. {$a}';
$string['params_regrade'] = 'A nova versão da pergunta não tem uma variante com os valores desta tentativa.';
$string['params_toomany'] = '{$a->variants} variantes com {$a->tests} testes são {$a->runs} execuções da solução e são permitidas {$a->max}. Escolha menos variantes ou testes.';
$string['params_undeclared'] = 'Estas marcas não são parâmetros e ficam como estão:';
$string['params_unused'] = 'Não usado na pergunta: {$a}';
$string['params_variant'] = 'Variante {$a->number} ({$a->values})';
$string['parsons'] = 'Problema de Parsons';
$string['parsons_help'] = 'Os alunos não escrevem o programa: recebem as linhas da solução, baralhadas com as linhas de distração, e põem-nas por ordem (em Python também com a indentação certa). O programa que formam é avaliado pelos testes como habitualmente.';
$string['parsons_label'] = 'Responder pondo as linhas da solução por ordem';
$string['parsonsadd'] = 'Acrescentar ao programa: {$a}';
$string['parsonsanswer'] = 'O seu programa';
$string['parsonsdown'] = 'Mover para baixo';
$string['parsonsgap'] = 'Lacuna na linha {$a}';
$string['parsonshint'] = 'Arraste as linhas para o seu programa pela ordem certa, ou clique numa linha para a acrescentar no fim. Algumas linhas podem não ser necessárias.';
$string['parsonsindent'] = 'Aumentar indentação';
$string['parsonsnosolution'] = 'Um problema de Parsons precisa da solução: são as suas linhas que os alunos põem por ordem.';
$string['parsonsoutdent'] = 'Diminuir indentação';
$string['parsonspool'] = 'Linhas';
$string['parsonsprogram'] = 'O programa feito com as suas linhas (Executar, Passo e os testes usam-no):';
$string['parsonsremove'] = 'Voltar às linhas';
$string['parsonsup'] = 'Mover para cima';
$string['partial'] = 'Parcialmente certo: {$a}%';
$string['passed'] = 'Passou';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'O aluno escreve um programa num editor de código. Com testes, o programa é executado no servidor Jobe com a entrada de cada teste e avaliado pela parte dos testes cuja saída está certa. Sem testes, é o professor que o avalia.';
$string['pluginnameadding'] = 'A acrescentar uma pergunta CodeLab';
$string['pluginnameediting'] = 'A editar uma pergunta CodeLab';
$string['pluginnamesummary'] = 'O aluno escreve um programa em C, C++, Python, Java ou C#.';
$string['predict'] = 'Prever a saída';
$string['predict_empty'] = 'Escreva uma saída para cada entrada.';
$string['predict_help'] = 'O código inicial é o programa. Os alunos leem-no e escrevem o que imprime para a entrada de cada teste; não o podem executar antes de terminar. Cada teste conta segundo o seu peso e todos os testes são mostrados, também os ocultos. Deixe vazias as saídas esperadas para as obter do programa. Na revisão, onde a resposta certa é mostrada, os alunos podem executar o programa e percorrê-lo passo a passo.';
$string['predict_instruction'] = 'Leia o programa e escreva o que imprime.';
$string['predict_label'] = 'Os alunos leem o programa e escrevem a sua saída';
$string['predict_language'] = 'Prever a saída não é para perguntas de SQL e HTML/CSS/JS.';
$string['predict_nooutput'] = 'Não foi possível obter a saída do programa. Verifique o programa e as entradas, ou escreva as saídas esperadas.';
$string['predict_noprogram'] = 'Escreva o programa no campo do código inicial.';
$string['predict_output'] = 'O que o programa imprime';
$string['predict_step'] = 'Execute o programa ou percorra-o passo a passo para ver como chegou à sua saída.';
$string['predict_summary'] = 'Saídas certas: {$a->passed} de {$a->total}';
$string['predict_yours'] = 'A sua saída';
$string['prefix'] = 'Código antes';
$string['prefix_help'] = 'Código acrescentado antes do programa do aluno quando é executado, por exemplo linhas #include ou o início de uma classe. Os alunos não o veem no editor.';
$string['privacy:metadata:history'] = 'A forma como uma resposta foi escrita (instantâneos do código com as horas) é guardada com a tentativa pelo motor de perguntas, que a exporta e apaga com a tentativa.';
$string['privacy:metadata:jobe'] = 'As respostas são enviadas para o servidor Jobe definido pelo administrador para serem executadas com os testes da pergunta. As próprias respostas são guardadas pelo motor de perguntas.';
$string['privacy:metadata:jobe:code'] = 'O programa que o aluno escreveu';
$string['privacy:metadata:jobe:stdin'] = 'A entrada de um teste';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Quando o Python corre no navegador numa tentativa (Executar e Passo), o navegador do aluno carrega o Pyodide (o interpretador de Python) a partir do endereço definido pelo administrador, por omissão o CDN jsDelivr. Não é enviada nenhuma resposta nem entrada.';
$string['privacy:metadata:pyodide:ipaddress'] = 'O endereço IP do navegador do aluno, como em qualquer transferência';
$string['privacy:metadata:runner'] = 'Quando o administrador define um CodeLab runner (próprio ou alojado), as respostas são enviadas para lá para serem executadas com os testes da pergunta (SQL sempre, as outras linguagens quando o runner é o servidor de execução e avaliação), e Executar na tentativa corre aí o programa enquanto o aluno escreve a sua entrada. O runner só guarda um programa enquanto ele corre. As próprias respostas são guardadas pelo motor de perguntas.';
$string['privacy:metadata:runner:code'] = 'O programa que o aluno escreveu';
$string['privacy:metadata:runner:stdin'] = 'A entrada de um teste, ou a entrada que o aluno escreve';
$string['privacy:metadata:runner:userid'] = 'O id do aluno, num token assinado para Executar na tentativa, para limitar o número de programas que cada utilizador executa ao mesmo tempo';
$string['randomallok'] = 'A solução modelo executou sem erros em todas as {$a} entradas.';
$string['randomfailed'] = 'A solução modelo falhou em {$a} entradas (a vermelho).';
$string['randomgeneratorfailed'] = 'O gerador falhou: {$a}';
$string['randomnogenerator'] = 'Escreva primeiro um gerador de entradas em Python (campo avançado acima).';
$string['rowsextra'] = 'Linhas a mais ({$a})';
$string['rowsmissing'] = 'Linhas em falta ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Executar os testes';
$string['sandboxfailed'] = 'Não foi possível verificar o programa no servidor (Jobe). O seu professor vai avaliá-lo.';
$string['savefailing'] = 'Guardar mesmo que a solução falhe os testes';
$string['showtests'] = 'Testes na tentativa';
$string['showtests_desc'] = 'Os alunos podem executar os testes não ocultos antes de submeter';
$string['solution'] = 'Solução';
$string['solution_help'] = 'O programa do professor. As saídas esperadas vazias dos testes são preenchidas executando-o quando a pergunta é guardada; os alunos veem-no como resposta certa na revisão.';
$string['solutioncheck'] = 'Verificação da solução';
$string['solutioncheck_help'] = 'Quando a pergunta é guardada, a solução é executada no Jobe com a entrada de cada teste que tem uma saída esperada, e a pergunta só é guardada se passar todos. Marque esta caixa para guardar mesmo assim, por exemplo enquanto ainda escreve os testes. Quando o Jobe não pode ser contactado, a pergunta é guardada sem a verificação.';
$string['solutionfails'] = 'A solução falha este teste. A sua saída: {$a}';
$string['solutionis'] = 'Uma solução:';
$string['solutionnocompile'] = 'A solução não compila: {$a}';
$string['suffix'] = 'Código depois';
$string['suffix_help'] = 'Código acrescentado depois do programa do aluno quando é executado, por exemplo uma função main que chama a função do aluno, ou o fim de uma classe. Os alunos não o veem no editor.';
$string['suggestadd'] = 'Adicionar os escolhidos como testes';
$string['suggestadded'] = '{$a} testes adicionados (ocultos, peso 1). Guarde a pergunta para os manter.';
$string['suggestai'] = 'Sugerir casos limite (IA)';
$string['suggestfailed'] = 'Não foi possível consultar a IA: {$a}';
$string['suggesting'] = 'A executar a solução modelo nas entradas…';
$string['suggestinput'] = 'Entrada';
$string['suggestnoai'] = 'A IA do site não pode ser usada aqui.';
$string['suggestnone'] = 'A IA não deu entradas utilizáveis.';
$string['suggestnoroom'] = 'Não há testes vazios suficientes: adicione mais {$a} abaixo e repita.';
$string['suggestnosolution'] = 'Escreva primeiro a solução modelo.';
$string['suggestoutput'] = 'Saída da solução modelo';
$string['suggestpolicy'] = 'Aceite a política de IA do site para a usar.';
$string['suggestrandom'] = 'Verificar com entradas aleatórias';
$string['suggestrunfailed'] = 'A solução modelo falhou nesta entrada:';
$string['template'] = 'Código inicial';
$string['template_help'] = 'Código com que os alunos começam no editor; pode estar vazio. Para completar código, escreva um programa inteiro e coloque {{BLANK}} sozinho numa linha onde os alunos devem escrever; o resto fica bloqueado para eles.';
$string['test'] = 'Teste';
$string['testarguments'] = 'Argumentos';
$string['testcalln'] = 'Teste {no}: chamada de função';
$string['testcalln_help'] = 'Uma função da resposta, os seus argumentos e o resultado esperado, escritos na linguagem da pergunta. Preenchem o código do teste com uma verificação (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), que pode editar. Estes três campos não são guardados. Em Java, C# (<code>AssertEq</code>…), JavaScript e TypeScript o código do teste pode usar <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> compara arrays e objetos por valor.';
$string['testcode'] = 'Código do teste';
$string['testcode_help'] = 'Código executado neste teste, por exemplo uma chamada da função que o aluno escreve: <code>printf("%d\\n", sum(2, 3));</code> ou <code>print(sum(2, 3))</code>. Pode estar vazio.

* Se o código depois do programa do aluno tiver o marcador <code>{{TEST}}</code>, por exemplo dentro de um main que escreve, o código do teste ocupa o seu lugar.
* Caso contrário, um programa em C ou C++ sem main recebe um: <code>int main(void) { test code return 0; }</code>.
* Nas outras linguagens, o código do teste é acrescentado no fim do programa.
* Em JavaScript e TypeScript, o código de teste que chama <code>request(</code> testa o servidor HTTP que o programa inicia, por exemplo <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (requer o CodeLab runner).

O teste também pode ter uma entrada. Os alunos veem o código dos testes que não estão ocultos.';
$string['testcoden'] = 'Teste {no}: código do teste';
$string['testexpected'] = 'Saída esperada';
$string['testfailed'] = 'Teste {$a}: falhou';
$string['testfunction'] = 'Função';
$string['testgot'] = 'Saída';
$string['testhidden'] = 'Oculto aos alunos';
$string['testinputn'] = 'Teste {no}: entrada';
$string['testoutexpected'] = 'Conteúdo esperado do ficheiro de saída';
$string['testoutfile'] = 'Ficheiro de saída';
$string['testoutfile_help'] = 'Nome de um ficheiro que o programa deve escrever, por exemplo <code>results.csv</code>. O teste passa quando a saída e o conteúdo do ficheiro são os esperados; são comparados da mesma forma. Deixe o conteúdo vazio para o obter da solução. Requer o CodeLab runner.';
$string['testpartial'] = 'Teste {$a->number}: {$a->percent}% certo';
$string['testpassed'] = 'Teste {$a}: passou';
$string['testresult'] = 'Resultado esperado';
$string['tests'] = 'Testes';
$string['tests_desc'] = 'Cada teste dá uma entrada ao programa e compara a sua saída com a saída esperada. Deixe a saída esperada vazia para a tirar da solução. Sem testes, o professor avalia as respostas.';
$string['testsetupn'] = 'Dados deste teste (SQL)';
$string['testsetupn_help'] = 'SQL executado depois do código oculto antes da resposta e antes da própria resposta, por exemplo INSERT, UPDATE ou DELETE de linhas de exemplo. Com dados diferentes em cada teste, a mesma consulta é verificada em vários conjuntos de dados, por isso uma resposta que só copia as linhas esperadas não passa. Assinale SQL: comparar apenas a saída do código de teste quando a resposta altera a base de dados (INSERT, UPDATE, DELETE, CREATE TABLE): o código de teste (por exemplo SELECT * FROM book ORDER BY id) mostra então o estado da base de dados e só a sua saída é comparada.';
$string['testsof'] = '{$a->passed} de {$a->total} testes passados';
$string['teststatecheck'] = 'SQL: comparar apenas a saída do código de teste';
$string['teststdin'] = 'Entrada';
$string['testsummary'] = 'Testes passados: {$a->passed} de {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Peso';
$string['timelimit'] = 'Limite de tempo por teste (s)';
$string['timelimit_help'] = 'Segundos que um teste pode durar: um teste mais longo falha por ser lento demais, mesmo com a saída certa. Vazio: sem limite. De 0.1 a 30. Só o CodeLab runner informa quanto durou um teste; no Jobe este campo não tem efeito e o único limite é o de tempo de CPU. O tempo é medido no servidor e inclui o arranque da linguagem (cerca de 0.3 segundos para Java e C#), por isso deixe margem acima do tempo de uma boa solução.';
$string['tolerance'] = 'Tolerância';
$string['tolerance_help'] = 'Para a comparação com números: a maior diferença entre dois números que ainda conta como igual, absoluta ou relativa ao número maior. Com 0.001, 3.1416 corresponde a 3.1414 e 1000.4 a 1000.';
$string['tooslow'] = 'Lento demais: {$a->time} s, o limite é {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: a resposta é a página (index.html); os ficheiros CSS e JS da pergunta são usados pelos elementos link e script ou acrescentados no fim. Cada código de teste é uma asserção JavaScript executada na página em jsdom, por exemplo expect($(\'h1\').textContent).toBe(\'Olá\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Funções: $, $$, text, style, click, type, submit, wait, expect. O jsdom não tem layout: tamanhos e posições não podem ser testados. Executar mostra a página.';

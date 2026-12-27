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
 * Strings for component 'qtype_codelab', language 'pt_br'.
 *
 * @package    qtype_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtests'] = 'Adicionar mais {no} testes';
$string['aihints'] = 'Explicações da IA';
$string['aihints_help'] = 'Com as explicações de erros por IA do CodeLab para TinyMCE ativadas pelo administrador, os alunos veem um botão abaixo de uma mensagem do compilador ou de um erro do programa para pedir à IA do site que o explique. A IA é instruída a nunca escrever a correção. Sem esta opção, o botão nunca é exibido em um questionário.';
$string['aihints_label'] = 'Os alunos podem pedir à IA que explique uma mensagem do compilador ou um erro';
$string['answer'] = 'Programa';
$string['answerlabel'] = 'Seu programa ({$a})';
$string['assist'] = 'Ajuda de digitação';
$string['badargs'] = 'No máximo 16 argumentos, um por linha, cada um com no máximo 256 caracteres; SQL não tem.';
$string['badlimit'] = 'Informe um número inteiro de 1 a {$a}, ou deixe em branco para usar o padrão.';
$string['badregex'] = 'Esta não é uma expressão regular válida.';
$string['badtimelimit'] = 'Informe um número de segundos de 0.1 a 30, ou deixe em branco para sem limite.';
$string['badtolerance'] = 'Informe um número maior ou igual a 0, por exemplo 0.001.';
$string['blanks_changed'] = 'A parte dada do programa não está como era.';
$string['blanks_instruction'] = 'Escreva seu código nos espaços vazios. O resto do programa é dado e não pode ser alterado.';
$string['blanks_misplaced'] = 'Escreva {{BLANK}} sozinho na linha. Não pode ser usado junto com a busca do erro.';
$string['blanks_solution'] = 'A solução deve ser todo o código inicial, com outras linhas apenas nos lugares de {{BLANK}}.';
$string['blanks_unfilled'] = 'Escreva código em cada espaço vazio do programa.';
$string['bugline'] = 'Linha com o erro';
$string['bugline_help'] = 'Número da linha do modelo (o programa com o erro) que contém o erro, contando a partir de 1. Os alunos escolhem esta linha entre as linhas do modelo.';
$string['bugsafe'] = 'Linhas que não são o erro';
$string['bugsafe_help'] = 'Linhas do modelo que certamente não são o erro, por exemplo 1-3, 7. Os alunos as veem bloqueadas e não podem alterá-las, então têm menos linhas para suspeitar; a linha com o erro fica livre. Deixe vazio para não bloquear nada.';
$string['bugsafebug'] = 'A linha {$a} é a linha com o erro: ela não pode ser bloqueada.';
$string['bulkcheck'] = 'Verificar soluções CodeLab';
$string['bulkcheck_again'] = 'Verificar novamente';
$string['bulkcheck_bank'] = 'Banco de questões';
$string['bulkcheck_done'] = '{$a->total} questões verificadas: {$a->ok} passam em todos os testes, {$a->problems} precisam de atenção.';
$string['bulkcheck_finished'] = 'Concluído.';
$string['bulkcheck_intro'] = 'A solução de cada uma das {$a} questões CodeLab nos bancos de questões deste curso é executada no servidor Jobe com os testes da respectiva questão, uma por uma. Questões cuja solução falha, não compila ou está ausente são listadas primeiro. Resultados de soluções verificadas anteriormente são obtidos do cache.';
$string['bulkcheck_none'] = 'Não há questões CodeLab nos bancos de questões deste curso.';
$string['bulkcheck_progress'] = 'Verificando {$a->done} de {$a->total}: {$a->name}';
$string['bulkcheck_result'] = 'Resultado';
$string['bulkcheck_start'] = 'Iniciar verificação';
$string['cachedef_orderchecks'] = 'Horários das últimas verificações da ordem e das saídas, para o limite por minuto';
$string['cachedef_results'] = 'Resultados dos testes dos programas enviados';
$string['check_compile'] = 'Não compila';
$string['check_failed'] = 'Passa em {$a->passed} de {$a->total} testes';
$string['check_jobe'] = 'O Jobe não conseguiu executar';
$string['check_nosolution'] = 'Sem solução';
$string['check_notests'] = 'Sem testes (avaliada pelo professor)';
$string['check_ok'] = 'Passa em todos os testes ({$a->total})';
$string['checker'] = 'Script de verificação';
$string['checker_empty'] = 'Escreva o script de verificação.';
$string['checker_error'] = 'O script de verificação não funciona: {$a}';
$string['checker_help'] = 'Uma função <code>check(stdin, actual, expected)</code> que recebe a entrada de um teste, a saída do programa e a saída esperada. Ela retorna True ou False, um número de 0 a 1 (a parte dos pontos do teste), ou um número e uma mensagem para o estudante. O script é executado no servidor depois do programa do estudante, no máximo 5 segundos para todos os testes juntos. Os estudantes nunca o veem, apenas suas mensagens para os testes que não estão ocultos. Quando o script falha, o professor avalia a resposta.';
$string['checker_language'] = 'Questões de SQL e HTML não podem usar um script de verificação.';
$string['checker_limit'] = 'Muitas verificações da saída em um minuto. Espere um pouco e tente novamente.';
$string['checker_noresult'] = 'O script terminou sem resultado.';
$string['checker_unavailable'] = 'Não foi possível verificar as saídas agora. Tente novamente em instantes; isso não muda sua nota.';
$string['checkerlang'] = 'Linguagem do script de verificação';
$string['checkfailed'] = 'Não foi possível verificar o programa no servidor (Jobe), portanto esta tentativa não conta. Pressione Verificar novamente em instantes.';
$string['checkorder'] = 'Verificar ordem';
$string['classanalysis'] = 'Análise';
$string['classanswers'] = 'Respostas';
$string['classempty'] = 'Nenhuma resposta ainda.';
$string['classemptyoutput'] = '(sem saída)';
$string['classexportcsv'] = 'Exportar CSV';
$string['classgrades'] = 'Notas (porcentagem)';
$string['classhidenames'] = 'Ocultar nomes';
$string['classmessages'] = 'Mensagens do compilador mais frequentes';
$string['classnotgraded'] = 'não avaliada';
$string['classother'] = '{$a} respostas a outras versões da questão não foram analisadas.';
$string['classpending'] = 'Mais {$a} respostas estão sendo verificadas; a análise será atualizada em instantes.';
$string['classshownames'] = 'Mostrar nomes';
$string['classsimilar'] = 'Envios semelhantes';
$string['classsimilarnote'] = 'Comparados localmente pela estrutura do código (ignorando nomes de variáveis, espaços, comentários e código inicial); revise as respostas antes de decidir.';
$string['classsimilarpart'] = 'Linhas {$a->a} da primeira e {$a->b} da segunda ({$a->percent} %)';
$string['classstudent'] = 'Aluno {$a}';
$string['classsummary'] = 'Respostas: {$a->answers} · não compilam: {$a->compile} · erro em um teste: {$a->runtime} · acima do limite de tempo ou memória: {$a->timelimit}';
$string['classtest'] = 'Teste {$a->n}: {$a->passed} de {$a->total} passaram';
$string['classtesthidden'] = 'Teste {$a->n} (oculto): {$a->passed} de {$a->total} passaram';
$string['classunchecked'] = '{$a} respostas não puderam ser verificadas pelo servidor.';
$string['classwork'] = 'Trabalho da turma';
$string['classwrong'] = 'Saídas incorretas frequentes:';
$string['codeheader'] = 'Código';
$string['collapseall'] = 'Recolher tudo';
$string['compare'] = 'Comparação da saída';
$string['compare_help'] = 'Como a saída do programa é comparada com a saída esperada de cada teste.

* **Exatamente**: cada caractere conta.
* **Espaços no final não contam**: espaços no final das linhas e linhas vazias no final são ignorados.
* **Linhas em qualquer ordem**: como o anterior, mas as linhas podem aparecer em qualquer ordem, ideal para consultas SQL sem ORDER BY.
* **Números com tolerância**: as saídas são comparadas palavra por palavra, e dois números são considerados iguais quando não diferem mais do que a tolerância (absoluta ou relativa ao maior número). Espaços e quebras de linha entre as palavras não contam.
* **Expressão regular**: a saída esperada de cada teste é uma expressão regular (PCRE) que deve corresponder a toda a saída, por exemplo <code>Sum: [0-9]+</code>. Saídas esperadas em branco são preenchidas a partir da solução com padrões que correspondem apenas àquela saída.
* **Script de verificação**: um script seu indica o quanto a saída está certa, para tarefas com mais de uma saída certa e para parte dos pontos.';
$string['comparison_checker'] = 'Script de verificação';
$string['comparison_exact'] = 'Exatamente';
$string['comparison_numbers'] = 'Números com tolerância';
$string['comparison_regex'] = 'Expressão regular';
$string['comparison_spaces'] = 'Espaços no final não contam';
$string['comparison_unordered'] = 'Linhas em qualquer ordem (linhas SQL)';
$string['compileerror'] = 'O programa não compila:';
$string['cputime'] = 'Limite de tempo de CPU (segundos)';
$string['cputime_help'] = 'Tempo máximo de CPU de uma execução de teste ao avaliar a resposta. Em branco: usa a configuração do plugin do editor CodeLab (5 segundos por padrão). No máximo {$a} segundos (definido pelo administrador). Executar e Executar testes durante a tentativa mantêm a configuração do site.';
$string['distractors'] = 'Linhas distratoras';
$string['distractors_help'] = 'Linhas misturadas às linhas da solução que não fazem parte dela, uma por linha (por exemplo, uma condição incorreta ou uma linha desnecessária). Alunos que as utilizam não passam nos testes.';
$string['expandall'] = 'Expandir tudo';
$string['failed'] = 'Falhou';
$string['findbug'] = 'Encontrar o erro';
$string['findbug_help'] = 'O modelo é o programa com um erro e a solução é o programa correto. Os alunos escolhem a linha com o erro e corrigem o programa. Metade da nota é pela linha certa e metade por uma correção que passe nos testes. Os testes devem distinguir os dois programas.';
$string['findbug_instruction'] = 'Este programa tem um erro. Escolha a linha que o contém e depois corrija o programa no editor abaixo.';
$string['findbug_label'] = 'Os alunos encontram a linha com o erro e a corrigem';
$string['findbug_legend'] = 'Linha com o erro';
$string['findbug_line'] = 'Linha {$a}';
$string['findbug_lineright'] = 'Você encontrou a linha com o erro.';
$string['findbug_linewrong'] = 'O erro está na linha {$a}.';
$string['findbug_noline'] = 'Escolha a linha com o erro.';
$string['findbugbadline'] = 'Informe uma linha do modelo, de 1 a {$a}.';
$string['findbugbadlinesuggest'] = 'Informe a linha com o erro. O modelo e a solução diferem na linha: {$a}.';
$string['findbugnosolution'] = 'Uma pergunta «Encontrar o erro» precisa do programa correto como solução.';
$string['findbugnotemplate'] = 'Uma pergunta «Encontrar o erro» precisa do modelo: o programa com o erro.';
$string['findbugnotests'] = 'Uma pergunta «Encontrar o erro» precisa de pelo menos um teste.';
$string['gaps'] = 'Lacunas para preencher';
$string['gaps_help'] = 'Número de expressões ocultas como lacunas para preencher nas linhas de um problema de Parsons (0 apenas para ordenação). Os alunos as preenchem enquanto colocam as linhas em ordem.';
$string['gaps_none'] = '0 (apenas ordenação)';
$string['generator'] = 'Gerador de entradas (Python)';
$string['generator_help'] = 'Algumas linhas de Python que imprimem uma entrada aleatória da tarefa. Verificar com entradas aleatórias o executa 20 vezes com outra semente, executa a solução modelo em cada entrada e mostra onde ela falha. O gerador não é salvo.';
$string['hiddensummary'] = 'Testes ocultos aprovados: {$a->passed} de {$a->total}';
$string['history'] = 'Histórico de escrita';
$string['history_help'] = 'Enquanto o aluno responde, instantâneos do código são salvos com a tentativa: a cada 25 segundos se o código mudar, logo após a inserção de mais de 50 caracteres de uma vez e a cada Executar e Verificar. Na revisão, os professores que veem os relatórios do questionário têm uma linha do tempo com as grandes inserções marcadas. Os alunos são avisados.';
$string['history_label'] = 'Registrar como a resposta é escrita (linha do tempo na revisão)';
$string['historychecks'] = 'Verificações';
$string['historycode'] = 'Código no instantâneo escolhido';
$string['historycompare'] = 'Compare with';
$string['historycompare_final'] = 'The final answer';
$string['historycompare_previous'] = 'The previous snapshot';
$string['historycompare_start'] = 'The start (the template)';
$string['historyfixes'] = 'Correções rápidas usadas';
$string['historyinsert'] = '{$a} caracteres inseridos de uma vez';
$string['historyminutes'] = 'Minutos do primeiro ao último instantâneo';
$string['historynotice'] = 'A forma como você escreve esta resposta (instantâneos do código) é salva com a tentativa para seu professor.';
$string['historypasted'] = 'Parte da resposta inserida de uma vez';
$string['historypastes'] = 'Grandes inserções';
$string['historypos'] = 'Instantâneo {$a->number} de {$a->total}, {$a->time} após o primeiro';
$string['historyruns'] = 'Execuções';
$string['historysetting'] = 'Histórico de escrita';
$string['historysetting_desc'] = 'Registrar como as respostas são escritas nas questões com a opção ativada. Desligado: nada é registrado neste site.';
$string['historyslider'] = 'Instantâneo';
$string['historytitle'] = 'Como a resposta foi escrita ({$a} instantâneos)';
$string['historywarning'] = 'Mais da metade desta resposta foi inserida de uma vez.';
$string['httpneedsrunner'] = 'Um teste de servidor HTTP (request) só é possível quando os programas desta linguagem são avaliados no CodeLab runner.';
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
$string['lockframe_help'] = 'Desativado (padrão): o código antes e depois da resposta fica oculto e é adicionado quando o programa é executado. Ativado: os alunos o veem como linhas bloqueadas em volta do local onde escrevem. Podem lê-lo, mas não alterá-lo, e como resposta só são salvas as próprias linhas deles. Não vale para SQL, problemas de Problema de Parsons, Encontrar o erro e perguntas com arquivos.';
$string['lockframe_label'] = 'Os alunos veem o código antes e depois, bloqueado';
$string['lockframe_locked'] = 'Esta parte do programa está bloqueada.';
$string['maxcputime'] = 'Tempo máximo de CPU de uma questão';
$string['maxcputime_desc'] = 'As questões não podem solicitar ao Jobe mais tempo de CPU do que este limite, em segundos por execução.';
$string['maxmemory'] = 'Memória máxima de uma questão';
$string['maxmemory_desc'] = 'As questões não podem solicitar ao Jobe mais memória do que este limite, em MB por execução.';
$string['memorylimit'] = 'Limite de memória (MB)';
$string['memorylimit_help'] = 'Memória máxima de uma execução de teste ao avaliar a resposta. Em branco: usa o padrão do servidor Jobe. No máximo {$a} MB (definido pelo administrador). Uma linguagem que precisa de mais memória para iniciar (JavaScript precisa de 1000 MB) recebe o necessário. No CodeLab runner este limite não se aplica a Java, C# e JavaScript: eles sempre recebem um heap de 256 MB.';
$string['noanswer'] = 'Escreva um programa primeiro.';
$string['noassist'] = 'Desativar preenchimento automático e dicas (para provas)';
$string['noexpected'] = 'Informe a saída esperada ou uma solução para calculá-la.';
$string['nopaste'] = 'Colar';
$string['nopaste_help'] = 'Os alunos não podem colar nem soltar texto no editor, por isso precisam digitar o programa. Digitar, desfazer e mover linhas dentro do editor continuam funcionando. Isso desencoraja copiar de outras páginas em uma prova, mas não é uma garantia: um aluno que desative os scripts no navegador ainda pode colar, então combine com o relatório de semelhança da análise da turma.';
$string['nopaste_label'] = 'Bloquear colar e soltar texto no editor';
$string['nopastenotice'] = 'Colar está desativado nesta questão. Digite seu programa.';
$string['notes_line'] = 'Linha';
$string['notes_remove'] = 'Remover';
$string['notes_save'] = 'Salvar nota';
$string['notes_text'] = 'Nota (vazia a remove)';
$string['notes_title'] = 'Notas do professor sob as linhas da resposta';
$string['noteslimit'] = 'Esta resposta tem notas demais.';
$string['ordercheck'] = 'Verificar ordem';
$string['ordercheck_help'] = 'Os alunos podem clicar em Verificar ordem para ver quantas linhas estão no lugar certo, nunca quais. Uma linha está no lugar certo quando pertence à maior subsequência comum entre as linhas do aluno e as da solução (em Python, também com a mesma indentação); espaços não contam e linhas distratoras nunca ficam no lugar certo. Com nota parcial: uma resposta que falha nos testes recebe até metade da nota pelas linhas no lugar certo. Os testes continuam definindo a nota total.';
$string['ordercheck_off'] = 'Não';
$string['ordercheck_on'] = 'Sim';
$string['ordercheck_partial'] = 'Sim, com parte da nota pela ordem';
$string['ordercheckfailed'] = 'Não foi possível verificar a ordem.';
$string['orderchecklimit'] = 'Muitas verificações da ordem por minuto. Aguarde um pouco e tente novamente.';
$string['orderresult'] = 'Linhas no lugar certo: {$a->placed} de {$a->total}';
$string['outfilemissing'] = 'O programa não gravou o arquivo {$a}.';
$string['outfilename'] = 'Arquivo {$a}';
$string['outfileneedsrunner'] = 'Um arquivo de saída só pode ser verificado quando os programas desta linguagem são avaliados no CodeLab runner (não para SQL nem HTML).';
$string['params'] = 'Parâmetros';
$string['params_badline'] = 'A linha {$a} não está correta. Exemplos: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80';
$string['params_clear'] = 'Deixe a saída esperada vazia para calculá-la para cada variante.';
$string['params_count'] = 'Número de variantes';
$string['params_help'] = 'Dê a cada aluno outros valores. Escreva um parâmetro por linha e coloque {{k}} no texto da questão, no código e nos testes. Um intervalo, uma lista de valores ou valores que andam juntos: k = 3..9; op = + | -; lo, hi = 10, 50 | 20, 80. Deixe vazias as saídas esperadas: a solução as calcula para cada variante.';
$string['params_newvalues'] = 'Novos valores';
$string['params_nooutput'] = 'não foi possível calcular uma saída esperada, por isso a questão não foi salva. {$a}';
$string['params_regrade'] = 'A nova versão da questão não tem uma variante com os valores desta tentativa.';
$string['params_toomany'] = '{$a->variants} variantes com {$a->tests} testes são {$a->runs} execuções da solução e são permitidas {$a->max}. Escolha menos variantes ou testes.';
$string['params_undeclared'] = 'Estas marcas não são parâmetros e ficam como estão:';
$string['params_unused'] = 'Não usado na questão: {$a}';
$string['params_variant'] = 'Variante {$a->number} ({$a->values})';
$string['parsons'] = 'Problema de Parsons';
$string['parsons_help'] = 'Os alunos não escrevem o programa: eles recebem as linhas da solução embaralhadas com as linhas distratoras e devem colocá-las em ordem (em Python, também com a indentação correta). O programa montado é avaliado pelos testes normalmente.';
$string['parsons_label'] = 'Responder colocando as linhas da solução em ordem';
$string['parsonsadd'] = 'Adicionar ao programa: {$a}';
$string['parsonsanswer'] = 'Seu programa';
$string['parsonsdown'] = 'Mover para baixo';
$string['parsonsgap'] = 'Lacuna na linha {$a}';
$string['parsonshint'] = 'Arraste as linhas para o seu programa na ordem correta, ou clique em uma linha para adicioná-la ao final. Algumas linhas podem não ser necessárias.';
$string['parsonsindent'] = 'Aumentar indentação';
$string['parsonsnosolution'] = 'Um problema de Parsons precisa de uma solução: são as linhas dela que os alunos colocam em ordem.';
$string['parsonsoutdent'] = 'Diminuir indentação';
$string['parsonspool'] = 'Linhas';
$string['parsonsprogram'] = 'O programa montado com suas linhas (Executar, Passo e os testes usam este código):';
$string['parsonsremove'] = 'Voltar para as linhas';
$string['parsonsup'] = 'Mover para cima';
$string['partial'] = 'Parcialmente certo: {$a}%';
$string['passed'] = 'Passou';
$string['pluginname'] = 'CodeLab';
$string['pluginname_help'] = 'O aluno escreve um programa em um editor de código. Com testes, o programa é executado no servidor Jobe com a entrada de cada teste e avaliado pela proporção de testes com saída correta. Sem testes, o professor faz a avaliação.';
$string['pluginnameadding'] = 'Adicionando uma questão CodeLab';
$string['pluginnameediting'] = 'Editando uma questão CodeLab';
$string['pluginnamesummary'] = 'O aluno escreve um programa em C, C++, Python, Java ou C#.';
$string['predict'] = 'Prever a saída';
$string['predict_empty'] = 'Escreva uma saída para cada entrada.';
$string['predict_help'] = 'O código inicial é o programa. Os alunos o leem e escrevem o que ele imprime para a entrada de cada teste; não podem executá-lo antes de terminar. Cada teste conta conforme seu peso e todos os testes são mostrados, também os ocultos. Deixe vazias as saídas esperadas para obtê-las do programa. Na revisão, onde a resposta certa é mostrada, os alunos podem executar o programa e percorrê-lo passo a passo.';
$string['predict_instruction'] = 'Leia o programa e escreva o que ele imprime.';
$string['predict_label'] = 'Os alunos leem o programa e escrevem sua saída';
$string['predict_language'] = 'Prever a saída não é para questões de SQL e HTML/CSS/JS.';
$string['predict_nooutput'] = 'Não foi possível obter a saída do programa. Verifique o programa e as entradas, ou escreva as saídas esperadas.';
$string['predict_noprogram'] = 'Escreva o programa no campo do código inicial.';
$string['predict_output'] = 'O que o programa imprime';
$string['predict_step'] = 'Execute o programa ou percorra-o passo a passo para ver como ele chegou à saída.';
$string['predict_summary'] = 'Saídas certas: {$a->passed} de {$a->total}';
$string['predict_yours'] = 'Sua saída';
$string['prefix'] = 'Código antes';
$string['prefix_help'] = 'Código adicionado antes do programa do aluno na execução, por exemplo linhas #include ou o início de uma classe. Os alunos não veem esse código no editor.';
$string['privacy:metadata:history'] = 'A forma como uma resposta foi escrita (instantâneos do código com os horários) é guardada com a tentativa pelo mecanismo de questões, que a exporta e exclui com a tentativa.';
$string['privacy:metadata:jobe'] = 'As respostas são enviadas ao servidor Jobe configurado pelo administrador para serem executadas nos testes da questão. As respostas em si são armazenadas pelo motor de questões.';
$string['privacy:metadata:jobe:code'] = 'O programa que o aluno escreveu';
$string['privacy:metadata:jobe:stdin'] = 'A entrada de um teste';
$string['privacy:metadata:notes'] = 'Notes of a teacher under the lines of the answer of a student in a quiz review.';
$string['privacy:metadata:notes:line'] = 'The line of the answer the note stands under';
$string['privacy:metadata:notes:note'] = 'The text of the note';
$string['privacy:metadata:notes:timecreated'] = 'When the note was written';
$string['privacy:metadata:notes:usageid'] = 'The quiz attempt (question usage) the note belongs to';
$string['privacy:metadata:notes:userid'] = 'The teacher who wrote the note';
$string['privacy:metadata:pyodide'] = 'Quando o Python é executado no navegador durante uma tentativa (Executar e Passo), o navegador do aluno carrega o Pyodide (interpretador Python) a partir do endereço configurado pelo administrador, por padrão o CDN jsDelivr. Nenhuma resposta ou entrada é enviada.';
$string['privacy:metadata:pyodide:ipaddress'] = 'O endereço IP do navegador do aluno, como em qualquer download';
$string['privacy:metadata:runner'] = 'Quando o administrador configura um CodeLab runner (próprio ou hospedado), as respostas são enviadas a ele para serem executadas nos testes da questão (SQL sempre, e outras linguagens quando o runner é o servidor de execução e avaliação), e Executar na tentativa executa o programa lá enquanto o aluno digita a entrada. O runner mantém o programa apenas durante a execução. As respostas em si são armazenadas pelo motor de questões.';
$string['privacy:metadata:runner:code'] = 'O programa que o aluno escreveu';
$string['privacy:metadata:runner:stdin'] = 'A entrada de um teste ou a entrada digitada pelo aluno';
$string['privacy:metadata:runner:userid'] = 'O ID do aluno, em um token assinado para Executar na tentativa, para limitar o número de programas executados simultaneamente por cada usuário';
$string['randomallok'] = 'A solução modelo executou sem erros em todas as {$a} entradas.';
$string['randomfailed'] = 'A solução modelo falhou em {$a} entradas (em vermelho).';
$string['randomgeneratorfailed'] = 'O gerador falhou: {$a}';
$string['randomnogenerator'] = 'Escreva primeiro um gerador de entradas em Python (campo avançado acima).';
$string['rowsextra'] = 'Linhas que sobram ({$a})';
$string['rowsmissing'] = 'Linhas que faltam ({$a})';
$string['rules_violated_forbid'] = 'Forbidden in code: {$a}';
$string['rules_violated_penalty'] = 'Constraint penalty: -{$a}%';
$string['rules_violated_require'] = 'Required in code: {$a}';
$string['rulesforbid'] = 'Forbidden tokens in code';
$string['rulesforbid_help'] = 'Comma-separated identifiers or keywords that must not appear in the student\'s code outside comments and strings (for example sort, sorted, eval, goto).';
$string['rulespenalty'] = 'Constraint violation penalty (%)';
$string['rulespenalty_help'] = 'Percentage deducted from the test mark when a forbidden token is used or a required token is missing (100 gives 0 points).';
$string['rulesrequire'] = 'Required tokens in code';
$string['rulesrequire_help'] = 'Comma-separated identifiers or keywords that must appear in the student\'s code outside comments and strings (for example for, while, malloc).';
$string['runtests'] = 'Executar testes';
$string['sandboxfailed'] = 'Não foi possível verificar o programa no servidor (Jobe). Seu professor fará a avaliação.';
$string['savefailing'] = 'Salvar mesmo que a solução falhe nos testes';
$string['showtests'] = 'Testes na tentativa';
$string['showtests_desc'] = 'Os alunos podem executar os testes não ocultos antes de enviar';
$string['solution'] = 'Solução';
$string['solution_help'] = 'O programa do professor. Saídas esperadas em branco são preenchidas executando esta solução ao salvar a questão; os alunos a veem como resposta correta na revisão.';
$string['solutioncheck'] = 'Verificação da solução';
$string['solutioncheck_help'] = 'Ao salvar a questão, a solução é executada no Jobe com a entrada de cada teste que possui saída esperada, e a questão só é salva se passar em todos. Marque esta opção para salvar mesmo assim, por exemplo enquanto ainda está escrevendo os testes. Quando o Jobe não estiver acessível, a questão é salva sem a verificação.';
$string['solutionfails'] = 'A solução falhou neste teste. Saída obtida: {$a}';
$string['solutionis'] = 'Uma solução:';
$string['solutionnocompile'] = 'A solução não compila: {$a}';
$string['suffix'] = 'Código depois';
$string['suffix_help'] = 'Código adicionado depois do programa do aluno na execução, por exemplo uma função main que chama a função do aluno, ou o fechamento de uma classe. Os alunos não veem esse código no editor.';
$string['suggestadd'] = 'Adicionar os escolhidos como testes';
$string['suggestadded'] = '{$a} testes adicionados (ocultos, peso 1). Salve a questão para mantê-los.';
$string['suggestai'] = 'Sugerir casos limite (IA)';
$string['suggestfailed'] = 'Não foi possível consultar a IA: {$a}';
$string['suggesting'] = 'Executando a solução modelo nas entradas…';
$string['suggestinput'] = 'Entrada';
$string['suggestnoai'] = 'A IA do site não pode ser usada aqui.';
$string['suggestnone'] = 'A IA não deu entradas utilizáveis.';
$string['suggestnoroom'] = 'Não há testes vazios suficientes: adicione mais {$a} abaixo e repita.';
$string['suggestnosolution'] = 'Escreva primeiro a solução modelo.';
$string['suggestoutput'] = 'Saída da solução modelo';
$string['suggestpolicy'] = 'Aceite a política de IA do site para usá-la.';
$string['suggestrandom'] = 'Verificar com entradas aleatórias';
$string['suggestrunfailed'] = 'A solução modelo falhou nesta entrada:';
$string['template'] = 'Código inicial';
$string['template_help'] = 'Código com o qual os alunos começam no editor; pode ficar em branco. Para completar código, escreva um programa inteiro e coloque {{BLANK}} sozinho em uma linha onde os alunos devem escrever; o resto fica bloqueado para eles.';
$string['test'] = 'Teste';
$string['testarguments'] = 'Argumentos';
$string['testcalln'] = 'Teste {no}: chamada de função';
$string['testcalln_help'] = 'Uma função da resposta, seus argumentos e o resultado esperado, escritos na linguagem da questão. Eles preenchem o código do teste com uma verificação (<code>assert_eq</code>, <code>assertEq</code>, <code>AssertEq</code>, <code>ASSERT_EQ</code>), que você pode editar. Esses três campos não são salvos. Em Java, C# (<code>AssertEq</code>…), JavaScript e TypeScript o código do teste pode usar <code>assertEq</code>, <code>assertNe</code>, <code>assertTrue</code>, <code>assertFalse</code>, <code>assertNear</code>; <code>assertEq</code> compara arrays e objetos por valor.';
$string['testcode'] = 'Código do teste';
$string['testcode_help'] = 'Código executado neste teste, por exemplo uma chamada à função escrita pelo aluno: <code>printf("%d\\n", sum(2, 3));</code> ou <code>print(sum(2, 3))</code>. Pode ficar em branco.

* Se o código depois do programa do aluno tiver o marcador <code>{{TEST}}</code>, por exemplo dentro de um main escrito por você, o código do teste ocupa o lugar dele.
* Caso contrário, um programa em C ou C++ sem main recebe automaticamente: <code>int main(void) { test code return 0; }</code>.
* Nas outras linguagens, o código do teste é adicionado ao final do programa.
* Em JavaScript e TypeScript, o código de teste que chama <code>request(</code> testa o servidor HTTP que o programa inicia, por exemplo <code>expect((await request(\'GET\', \'/api\')).status).toBe(200);</code> (requer o CodeLab runner).

O teste também pode ter uma entrada. Os alunos veem o código dos testes que não estão ocultos.';
$string['testcoden'] = 'Teste {no}: código do teste';
$string['testexpected'] = 'Saída esperada';
$string['testfailed'] = 'Teste {$a}: falhou';
$string['testfunction'] = 'Função';
$string['testgot'] = 'Saída';
$string['testhidden'] = 'Oculto dos alunos';
$string['testinputn'] = 'Teste {no}: entrada';
$string['testoutexpected'] = 'Conteúdo esperado do arquivo de saída';
$string['testoutfile'] = 'Arquivo de saída';
$string['testoutfile_help'] = 'Nome de um arquivo que o programa deve gravar, por exemplo <code>results.csv</code>. O teste passa quando a saída e o conteúdo do arquivo são os esperados; são comparados da mesma forma. Deixe o conteúdo vazio para obtê-lo da solução. Requer o CodeLab runner.';
$string['testpartial'] = 'Teste {$a->number}: {$a->percent}% certo';
$string['testpassed'] = 'Teste {$a}: passou';
$string['testresult'] = 'Resultado esperado';
$string['tests'] = 'Testes';
$string['tests_desc'] = 'Cada teste fornece uma entrada ao programa e compara sua saída com a saída esperada. Deixe a saída esperada em branco para obtê-la da solução. Sem testes, o professor avalia as respostas.';
$string['testsetupn'] = 'Dados deste teste (SQL)';
$string['testsetupn_help'] = 'SQL executado depois do código oculto antes da resposta e antes da própria resposta, por exemplo INSERT, UPDATE ou DELETE de linhas de exemplo. Com dados diferentes em cada teste, a mesma consulta é verificada em vários conjuntos de dados, então uma resposta que só copia as linhas esperadas não passa. Marque SQL: comparar só a saída do código de teste quando a resposta altera o banco de dados (INSERT, UPDATE, DELETE, CREATE TABLE): então o código de teste (por exemplo SELECT * FROM book ORDER BY id) mostra o estado do banco e só a saída dele é comparada.';
$string['testsof'] = '{$a->passed} de {$a->total} testes passaram';
$string['teststatecheck'] = 'SQL: comparar só a saída do código de teste';
$string['teststdin'] = 'Entrada';
$string['testsummary'] = 'Testes aprovados: {$a->passed} de {$a->total}';
$string['testtime'] = '{$a} s';
$string['testtimemem'] = '{$a->time} s, {$a->memory} MB';
$string['testweight'] = 'Peso';
$string['timelimit'] = 'Limite de tempo por teste (s)';
$string['timelimit_help'] = 'Tempo em segundos que um teste pode levar: um teste que demora mais falha por ser lento demais, mesmo com a saída correta. Em branco: sem limite. De 0.1 a 30. Apenas o CodeLab runner informa a duração de um teste; no Jobe este campo não tem efeito e o único limite é o tempo de CPU. O tempo é medido no servidor e inclui a inicialização da linguagem (cerca de 0.3 segundos para Java e C#), portanto deixe uma margem acima do tempo de uma boa solução.';
$string['tolerance'] = 'Tolerância';
$string['tolerance_help'] = 'Para a comparação numérica: a maior diferença entre dois números que ainda conta como igual, absoluta ou relativa ao maior número. Com 0.001, 3.1416 corresponde a 3.1414 e 1000.4 corresponde a 1000.';
$string['tooslow'] = 'Lento demais: {$a->time} s, o limite é {$a->limit} s';
$string['webtests_desc'] = 'HTML/CSS/JS: a resposta é a página (index.html); os arquivos CSS e JS da questão são usados pelos elementos link e script ou adicionados no fim. Cada código de teste é uma asserção JavaScript executada na página no jsdom, por exemplo expect($(\'h1\').textContent).toBe(\'Olá\'); click(\'#add\'); type(\'#name\', \'Ana\'); expect(style(\'#box\').display).toBe(\'flex\'). Funções: $, $$, text, style, click, type, submit, wait, expect. O jsdom não tem layout: tamanhos e posições não podem ser testados. Executar mostra a página.';

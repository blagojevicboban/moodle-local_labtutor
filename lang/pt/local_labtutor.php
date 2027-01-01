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
 * Strings of local_labtutor, pt.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'A IA está ocupada com outros alunos. Aqui está uma pista baseada em regras; pergunte de novo daqui a um minuto.';
$string['aifailed'] = 'A IA não conseguiu responder neste momento.';
$string['aioff'] = 'A ajuda por IA não está disponível aqui.';
$string['aipolicy'] = 'Aceite primeiro a política de IA do site.';
$string['ask'] = 'Perguntar a {$a}';
$string['asking'] = '{$a} está a pensar...';
$string['avatarlabel'] = 'Tutor {$a}';
$string['cachedef_requests'] = 'Pedidos ao tutor na última hora';
$string['chip_check'] = 'O que verificar primeiro?';
$string['chip_error'] = 'Explicar o erro';
$string['chip_example'] = 'Pequeno exemplo de teste';
$string['clear'] = 'Nova conversa';
$string['close'] = 'Fechar';
$string['compact'] = 'Botão compacto';
$string['courselimit'] = 'Pedidos por disciplina por hora';
$string['courselimit_desc'] = 'Máximo de pedidos de IA de todos os utilizadores numa disciplina por hora (0: sem limite). Cada pista de IA chama o fornecedor de IA do site e pode gerar custos; defina limites por utilizador e por disciplina.';
$string['courselimitreached'] = 'Esta disciplina atingiu o limite de {$a} pistas na última hora. Tente novamente mais tarde.';
$string['disclosure'] = 'Um tutor de IA inspirado em Nikola Tesla. Dá pistas, não soluções, e pode enganar-se.';
$string['disclosure_other'] = 'Um tutor de IA. Dá pistas, não soluções, e pode enganar-se.';
$string['disclosure_rules'] = 'Um tutor inspirado em Nikola Tesla. Dá pistas baseadas em regras, sem IA, e pode enganar-se.';
$string['disclosure_rules_other'] = 'Um tutor que dá pistas baseadas em regras, sem IA, e pode enganar-se.';
$string['dockleft'] = 'Mover para a esquerda';
$string['dockright'] = 'Mover para a direita';
$string['emptywork'] = 'Escreva ou construa algo primeiro e depois peça uma pista.';
$string['enabled'] = 'Ativar o tutor';
$string['enabled_desc'] = 'Mostra o tutor nos laboratórios. Nos testes apenas quando o professor ativa pistas por pergunta. Desativado por predefinição.';
$string['eventhintrequested'] = 'Dica do tutor de laboratório solicitada';
$string['expand'] = 'Expandir botão';
$string['fallback1'] = 'Leia o exercício novamente. O que o programa deve fazer e o que está a fazer agora? Diga-o numa frase.';
$string['fallback2'] = 'Execute o programa com um exemplo muito pequeno e compare o resultado com o esperado. O primeiro ponto onde diferem é o que deve analisar.';
$string['fallback3'] = 'Percorra o programa linha a linha com esse pequeno exemplo e anote o valor de cada variável após cada linha. A linha após a qual um valor não é o esperado é a que deve alterar.';
$string['followup'] = 'Fazer uma pergunta adicional';
$string['followup_placeholder'] = 'Faça uma pergunta curta sobre esta pista...';
$string['labhint1'] = 'Leia o exercício novamente. Qual deve ser o resultado e o que tem agora? Diga-o numa frase.';
$string['labhint2'] = 'Mude apenas uma coisa, veja o que acontece e compare com o que esperava. A primeira diferença mostra o sítio a observar.';
$string['labhint3'] = 'Percorra o seu trabalho passo a passo desde o início e, em cada passo, diga o que deve fazer e verifique-o. O primeiro passo que não é como esperava é o que deve mudar.';
$string['labtutor:ask'] = 'Pedir uma pista ao tutor de laboratório';
$string['levelbadge'] = 'Pista {$a->level} de {$a->max}';
$string['limit'] = 'Pedidos por hora';
$string['limit_desc'] = 'Máximo de pedidos de IA que um utilizador pode fazer numa hora (0: sem limite).';
$string['limitreached'] = 'Pediu {$a} pistas na última hora, o máximo permitido. Tente novamente mais tarde.';
$string['listen'] = 'Ouvir';
$string['mode_ai'] = 'IA';
$string['mode_paused'] = 'Em pausa';
$string['mode_rules'] = 'Regras';
$string['morehelp'] = 'Mais ajuda';
$string['name'] = 'Nome do tutor';
$string['name_desc'] = 'O nome mostrado no botão do tutor e no balão de fala.';
$string['openquiz'] = 'As pistas de IA estão em pausa enquanto tiver uma tentativa de teste aberta sem pistas de IA. Termine o teste «{$a}» para voltar a usar a IA; entretanto, aqui estão pistas baseadas em regras.';
$string['parallel'] = 'Pedidos de IA em simultâneo';
$string['parallel_desc'] = 'Quantos pedidos de IA de todos os utilizadores podem decorrer ao mesmo tempo (0: sem limite). Acima do limite, o aluno recebe logo uma pista baseada em regras em vez de esperar. Com um modelo de IA no seu próprio servidor, indique cerca de 20 a dividir pelos segundos de uma resposta, por exemplo 5; com um fornecedor na nuvem, deixe 0.';
$string['pluginname'] = 'Tutor de laboratório';
$string['privacy:metadata:core_ai'] = 'O tutor de laboratório não guarda dados próprios. Quando a IA do site responde, o exercício e o trabalho do aluno são enviados ao fornecedor de IA e o pedido é registado pelo subsistema de IA do Moodle.';
$string['runfirst'] = 'Execute primeiro o programa e depois pergunte-me de novo. Quando vejo o que ele mostra ou que erro indica, a minha pista é mais precisa.';
$string['say_and'] = 'e';
$string['say_dec'] = 'menos menos';
$string['say_eq'] = 'é igual a';
$string['say_ge'] = 'é maior ou igual a';
$string['say_inc'] = 'mais mais';
$string['say_le'] = 'é menor ou igual a';
$string['say_ne'] = 'é diferente de';
$string['say_or'] = 'ou';
$string['send'] = 'Perguntar';
$string['speech'] = 'Ler respostas em voz alta';
$string['speech_browser'] = 'Voz do navegador';
$string['speech_desc'] = 'Mostra um botão Ouvir abaixo de cada resposta do tutor. Usa a voz do navegador do estudante; sem uma voz adequada, o botão fica oculto. Alguns navegadores (por exemplo, Edge) usam um serviço de voz online do fabricante, portanto o texto da resposta pode sair do dispositivo. Apenas a resposta do tutor é lida, nunca o trabalho do estudante.';
$string['speech_off'] = 'Desativado';
$string['speechrate'] = 'Velocidade de leitura: {$a}x';
$string['status'] = 'Estado';
$string['status_ai'] = 'Ativo com provedor de IA (a geração de texto está disponível).';
$string['status_coursehint'] = 'Configure provedores em <a href="{$a}">Administração do site → Geral → IA</a>. Professores podem desativar a IA por curso (Moodle 5.1+) ou ocultar o tutor pela permissão <code>local/labtutor:ask</code>.';
$string['status_off'] = 'O tutor está desativado.';
$string['status_rules'] = 'Ativo apenas no modo de regras (nenhum provedor de IA de geração de texto ativado ou IA desativada).';
$string['stoplisten'] = 'Parar';
$string['timeout'] = 'A IA está a demorar demasiado. A mudar para pistas baseadas em regras.';
$string['typing'] = 'A pensar';
$string['useai'] = 'Usar a IA do site';
$string['useai_desc'] = 'Com um fornecedor de IA do site (Administração do site, Geral, IA), o tutor responde às perguntas do aluno sobre o trabalho. Sem ele ou quando desativado, dá apenas pistas baseadas em regras.';
$string['userules'] = 'Usar regras';

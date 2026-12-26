<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Brazilian Portuguese language strings for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Painel Inteligente';
$string['smartdashboard:view'] = 'Visualizar o Painel Inteligente';
$string['mycourses'] = 'Meus Cursos';
$string['nocourses'] = 'Você ainda não está ministrando nenhum curso.';
$string['gotocourse'] = 'Ir para o Curso';
$string['students'] = 'estudantes';
$string['enrollments'] = 'Inscrições';
$string['activities'] = 'Atividades';
$string['needsgrading'] = 'Envio(s) para avaliar';
$string['section_overview'] = 'Visão Geral';
$string['section_grading'] = 'Avaliação';
$string['section_progress'] = 'Progresso do Aluno';
$string['section_analytics'] = 'Análise';
$string['section_settings'] = 'Configurações';

// Student Dashboard Settings.
$string['student_icons_heading'] = 'Ícones do Painel do Estudante';
$string['student_icons_desc'] = 'Configure os ícones exibidos no banner de boas-vindas do painel do estudante.';
$string['icon_heading'] = 'Ícone {$a}';
$string['icon_name'] = 'Nome do Ícone';
$string['icon_class'] = 'Classe do Ícone (FontAwesome)';
$string['icon_class_desc'] = 'ex.: "fa-book", "fa-graduation-cap"';
$string['icon_url'] = 'URL do Link';
$string['welcomebackstudent'] = 'Bem-vindo(a) de volta, {$a}!';

// Dashboard Replacement Settings.
$string['redirect_heading'] = 'Substituição do Painel';
$string['redirect_desc'] = 'Configure se o Painel Inteligente substitui o painel padrão do Moodle para funções específicas.';
$string['enabledirect'] = 'Ativar Substituição do Painel';
$string['enabledirect_desc'] = 'Se ativado, os usuários com as funções selecionadas que visitarem o painel padrão serão redirecionados para cá.';
$string['redirectroles'] = 'Funções a Redirecionar';
$string['redirectroles_desc'] = 'Selecione as funções que devem ser redirecionadas para o Painel Inteligente. Usuários com QUALQUER uma dessas funções em QUALQUER contexto serão afetados.';
$string['redirectadmins'] = 'Redirecionar Administradores do Site';
$string['redirectadmins_desc'] = 'Os Administradores do Site também devem ser redirecionados?';

// Appearance Settings.
$string['appearance_heading'] = 'Aparência';
$string['appearance_desc'] = 'Personalize a aparência visual do Painel Inteligente.';
$string['thememode'] = 'Modo de Cor';
$string['thememode_desc'] = 'Escolha o modo de cor para o painel. Use "Claro" se o tema do seu Moodle tiver fundo claro ou "Escuro" para sites com tema escuro.';
$string['thememode_dark'] = 'Modo Escuro';
$string['thememode_light'] = 'Modo Claro';
$string['todays_agenda'] = 'Agenda de Hoje';
$string['payment_calc_mode'] = 'Modo de Cálculo de Pagamento';
$string['payment_calc_mode_desc'] = 'Escolha como a análise de pagamento calcula a receita e a contagem de estudantes.';
$string['save_settings'] = 'Salvar Configurações';
$string['latest_announcements'] = 'Últimos Anúncios';
$string['dont_show_again'] = 'Não mostrar isso novamente';
$string['close'] = 'Fechar';
$string['magic_reports_title'] = 'Relatórios Mágicos (Análise de IA)';
$string['magic_reports_desc'] = 'Faça perguntas sobre seus dados em linguagem natural e a IA gerará o relatório para você.';
$string['saved_reports'] = 'Relatórios Salvos';
$string['loading'] = 'Carregando...';
$string['ask_a_question'] = 'Faça uma pergunta';
$string['generate'] = 'Gerar';
$string['result'] = 'Resultado';
$string['save_report'] = 'Salvar Relatório';
$string['assignments_needing_grading'] = 'Tarefas Necessitando de Avaliação';
$string['student_welcome_sub'] = 'Aqui está seu progresso e recursos.';
$string['welcome_back'] = 'Bem-vindo(a) de volta!';
$string['teacher_welcome_sub'] = 'Aqui estão os cursos que você está ministrando. Acompanhe o progresso dos alunos, avaliações e percepções de engajamento.';
$string['parent_welcome_sub'] = 'Aqui você pode acompanhar o progresso e as atividades de seus tutorados.';
$string['parent_mentees_title'] = 'Seus Tutorados';
$string['parent_overall_performance'] = 'Desempenho Geral';
$string['parent_upcoming_deadlines'] = 'Próximos Prazos';
$string['parent_recent_results'] = 'Resultados Recentes';
$string['parent_no_data'] = 'Nenhum dado disponível';
$string['parent_view_calendar'] = 'Ver Calendário';
$string['parent_average_grade'] = 'Nota Média';
$string['saving'] = 'Salvando...';
$string['filter_by_cat'] = 'Filtrar por Categoria';
$string['select_category'] = 'Selecione uma categoria...';
$string['show_courses'] = 'Mostrar Cursos';
$string['total_enrollments'] = 'Total de Inscrições';
$string['direct_sum'] = 'Soma Direta';
$string['unique_students'] = 'Estudantes Únicos';
$string['subcategories'] = 'Subcategorias';
$string['courses'] = 'Cursos';
$string['select_category_to_view'] = 'Por favor, selecione uma categoria e clique em "Mostrar Cursos" para visualizar os dados.';
$string['select_category_to_filter'] = 'Selecione uma categoria específica para filtrar os resultados.';
$string['no_courses_found'] = 'Nenhum curso encontrado correspondente à sua seleção.';
$string['dashboard'] = 'Painel';
$string['overview'] = 'Visão Geral';
$string['risk'] = 'Detalhes de Risco';
$string['detailed'] = 'Detalhado';
$string['grades_overview'] = 'Visão Geral de Notas';
$string['payments'] = 'Pagamentos';
$string['magic_reports'] = 'Relatórios Mágicos';
$string['payment_analytics'] = 'Análise de Pagamentos';
$string['time_range'] = 'Intervalo de Tempo';
$string['all_time'] = 'Todo o Período';
$string['today'] = 'Hoje';
$string['past_7_days'] = 'Últimos 7 Dias';
$string['past_30_days'] = 'Últimos 30 Dias';
$string['past_year'] = 'Último Ano';
$string['custom_range'] = 'Intervalo Personalizado';
$string['from'] = 'De';
$string['to'] = 'Até';
$string['category'] = 'Categoria';
$string['system_analytics'] = 'Análise do Sistema';
$string['student_grades_will_appear'] = 'As notas dos alunos aparecerão aqui.';
$string['no_pending_tasks'] = 'Você não tem tarefas pendentes ou planos de estudo adaptativos para hoje.';
$string['caught_up'] = 'Você está em dia!';
$string['due_today'] = 'Entrega Hoje';
$string['go_to_course'] = 'Ir para o Curso';
$string['role_student'] = 'Estudante';
$string['role_teacher'] = 'Professor';
$string['role_parent'] = 'Responsável';
$string['parent_terminology'] = 'Terminologia de Responsável';
$string['parent_terminology_desc'] = 'Selecione a palavra usada para descrever a função de Responsável/Mentor no painel.';
$string['term_parent'] = 'Responsável';
$string['term_mentor'] = 'Mentor';
$string['term_partner'] = 'Parceiro';
$string['term_supervisor'] = 'Supervisor Acadêmico';
$string['term_guardian'] = 'Tutor Legal';
$string['term_sponsor'] = 'Patrocinador';
// Privacy API Strings — Reports table.
$string['privacy:metadata:reports'] = 'Relatórios personalizados gerados por IA salvos criados pelo usuário.';
$string['privacy:metadata:reports:userid'] = 'O usuário que criou o relatório.';
$string['privacy:metadata:reports:title'] = 'O nome do relatório salvo.';
$string['privacy:metadata:reports:description'] = 'Descrição opcional ou o prompt original da IA.';
$string['privacy:metadata:reports:sql_query'] = 'A consulta SQL gerada para o relatório.';
$string['privacy:metadata:reports:timecreated'] = 'A data e hora em que o relatório foi criado.';
$string['privacy:metadata:reports:timemodified'] = 'A data e hora em que o relatório foi modificado pela última vez.';
$string['privacy:metadata:preference:dismissed_announcements'] = 'Armazena os IDs dos anúncios do painel que o usuário dispensou.';

// Privacy API Strings — Risk table.
$string['privacy:metadata:risk'] = 'Instantâneos de pontuação de alunos em risco calculados diariamente pelo motor de risco.';
$string['privacy:metadata:risk:userid'] = 'O estudante cujo risco foi avaliado.';
$string['privacy:metadata:risk:courseid'] = 'O contexto do curso para a avaliação de risco.';
$string['privacy:metadata:risk:riskscore'] = 'A pontuação de risco calculada (0-100).';
$string['privacy:metadata:risk:risklevel'] = 'A classificação de risco (baixo, médio ou alto).';
$string['privacy:metadata:risk:timecreated'] = 'A data e hora em que o instantâneo de risco foi calculado.';

// Privacy API Strings — n8n external data link.
$string['privacy:metadata:n8n'] = 'Os dados de estudantes em risco podem ser enviados para um webhook externo de fluxo de trabalho n8n configurado pelo administrador.';
$string['privacy:metadata:n8n:userid'] = 'O ID de usuário do estudante em risco.';
$string['privacy:metadata:n8n:courseid'] = 'O ID do curso relacionado ao alerta de risco.';
$string['privacy:metadata:n8n:riskscore'] = 'A pontuação de risco enviada para o webhook externo.';

// Privacy API Strings — AI Grades table.
$string['privacy:metadata:ai_grades'] = 'Histórico de análises de IA e feedback para as notas do estudante.';
$string['privacy:metadata:ai_grades:userid'] = 'O estudante cujas notas foram analisadas.';
$string['privacy:metadata:ai_grades:report_html'] = 'O HTML de feedback e recomendações gerado pela IA.';
$string['privacy:metadata:ai_grades:timecreated'] = 'A data e hora em que a análise foi gerada.';

// At-Risk Student Alert System.
$string['task_calculate_risk'] = 'Calcular pontuações de estudantes em risco';
$string['risk_heading'] = 'Alertas de Estudantes em Risco';
$string['risk_heading_desc'] = 'Configure o sistema de alerta precoce de estudantes em risco. O motor de risco roda diariamente e pontua cada estudante com base nos critérios ponderados abaixo. Os professores são notificados automaticamente quando um estudante atinge alto risco.';
$string['n8n_webhook_url'] = 'URL do Webhook n8n';
$string['n8n_webhook_url_desc'] = 'A URL para o webhook do seu fluxo de trabalho n8n para envio de dados de estudantes em risco.';
$string['n8n_webhook_token'] = 'Token do Webhook n8n';
$string['n8n_webhook_token_desc'] = 'Token Bearer opcional para autenticação com seu webhook n8n.';
$string['risk_max_inactive_days'] = 'Máximo de dias inativos';
$string['risk_max_inactive_days_desc'] = 'Número de dias de inatividade antes que a pontuação de risco de login atinja 100%. Padrão: 14 dias.';
$string['risk_weight_login'] = 'Peso: Recência de login';
$string['risk_weight_completion'] = 'Peso: Conclusão do curso';
$string['risk_weight_grade'] = 'Peso: Nota do curso';
$string['risk_weight_overdue'] = 'Peso: Atividades em atraso';
$string['risk_weight_adaptiveplan'] = 'Peso: Conformidade com plano adaptativo';
$string['risk_weight_desc'] = 'Peso relativo para este critério (os valores são normalizados para 100%). Padrão: 20.';
$string['risk_weight_adaptiveplan_desc'] = 'Peso relativo para conformidade com o plano adaptativo. Redistribuído automaticamente se mod_adaptiveplan não estiver instalado. Padrão: 20.';
$string['risk_alert_subject'] = 'Alerta de Risco: {$a} precisa de atenção';
$string['risk_alert_body'] = 'O estudante {$a->studentname} foi sinalizado como em risco no curso "{$a->coursename}" com uma pontuação de risco de {$a->riskscore}%.

Por favor, verifique o progresso deste estudante e considere entrar em contato para oferecer apoio.

Acesse o painel para mais detalhes.';
$string['risk_alert_body_html'] = '<p><strong>O estudante {$a->studentname}</strong> foi sinalizado como <span style="color:#dc3545;font-weight:bold;">em risco</span> no curso "<strong>{$a->coursename}</strong>" com uma pontuação de risco de <strong>{$a->riskscore}%</strong>.</p><p>Por favor, verifique o progresso deste estudante e considere entrar em contato para oferecer apoio.</p>';
$string['risk_alert_small'] = '{$a->studentname} está em risco em {$a->coursename}';
$string['risk_level_low'] = 'Em Dia';
$string['risk_level_medium'] = 'Em Observação';
$string['risk_level_high'] = 'Em Risco';
$string['risk_score'] = 'Pontuação de Risco';
$string['risk_no_data'] = 'Dados de risco ainda não disponíveis. O sistema calcula as pontuações de risco diariamente.';
$string['messageprovider:risk_alert'] = 'Notificações de estudantes em risco';

// Subplugin definition strings
$string['subplugintype_smartdashboardrule'] = 'Regra de Risco do Painel Inteligente';
$string['subplugintype_smartdashboardrule_plural'] = 'Regras de Risco do Painel Inteligente';

// Mobile App Support.
$string['mobile_no_data'] = 'Nenhum dado disponível. Puxe para baixo para atualizar.';
$string['at_risk_students'] = 'Estudantes em Risco';
$string['risk_high'] = 'Alto Risco';
$string['risk_medium'] = 'Médio Risco';
$string['risk_low'] = 'Baixo Risco';
$string['grading_pending'] = 'Avaliação Pendente';
$string['total_students'] = 'Total de Estudantes';
$string['total_courses'] = 'Total de Cursos';
$string['due_date'] = 'Entrega';

// Error messages (Issue 8: replacing hard-coded strings).
$string['error_access_denied'] = 'Acesso negado';
$string['error_webhook_not_configured'] = 'A URL do Webhook n8n não está configurada.';
$string['error_invalid_json'] = 'Carga útil JSON inválida.';
$string['error_invalid_action'] = 'Ação inválida';
$string['error_n8n_error'] = 'Erro n8n: {$a}';
$string['success_data_sent'] = 'Dados enviados com sucesso para o n8n!';
$string['student_count_display'] = 'Exibição de contagem de estudantes';

// Strings for overview tooltips.
$string['direct_sum_tooltip'] = 'Soma de estudantes em todos os cursos (inclui duplicatas)';
$string['unique_students_tooltip'] = 'Contagem de estudantes únicos (sem duplicatas)';

// Strings for magic reports.
$string['magic_prompt_placeholder'] = 'ex.: Mostre-me os 5 cursos com as menores taxas de conclusão...';
$string['magic_ai_description'] = 'Usando IA para traduzir linguagem natural em consultas SQL.';
$string['show_generated_sql'] = 'Mostrar SQL gerado';

// Chart title strings for payment analytics.
$string['chart_revenue_distribution'] = 'Distribuição de Receita';
$string['chart_students_revenue_category'] = 'Estudantes e Receita por Categoria';

// Student Overview strings.
$string['student_my_courses'] = 'Meus Cursos';
$string['student_upcoming_deadlines'] = 'Próximos Prazos';
$string['student_my_grades'] = 'Minhas Notas';
$string['student_overall_average'] = 'Média Geral';
$string['student_complete'] = 'concluído';
$string['student_no_deadlines'] = 'Nenhum prazo próximo — você está em dia!';
$string['student_no_grades'] = 'Nenhuma nota disponível ainda.';
$string['student_no_courses'] = 'Você não está inscrito em nenhum curso.';
$string['student_no_progress'] = 'Não rastreado';
$string['student_due_soon'] = 'Em {$a} dias';
$string['student_view_course'] = 'Ver Curso';
$string['student_course_progress'] = 'Progresso do Curso';
$string['student_active_courses'] = 'Cursos Ativos';
$string['student_next_deadline'] = 'Próximo Prazo';
$string['student_recent_feedback'] = 'Feedback Recente';
$string['student_no_feedback'] = 'Nenhum feedback recente disponível.';
$string['student_none'] = 'Nenhum';
$string['student_my_badges'] = 'Meus Emblemas Mais Recentes';
$string['student_no_badges'] = 'Você ainda não conquistou nenhum emblema. Continue com o bom trabalho!';



// Strings ported from report_studentgrades.
$string['studentgrades:view'] = 'Visualizar relatório de notas de curso do estudante';
$string['studentgrades:viewall'] = 'Visualizar relatórios de notas de curso de todos os usuários';
$string['selectuser'] = 'Selecionar usuário';
$string['exporthtml'] = 'Exportar como HTML';
$string['includedescription'] = 'Incluir Descrição';
$string['nousers'] = 'Nenhum usuário encontrado';
$string['student_nocourses'] = 'O estudante não está inscrito em nenhum curso';
$string['user'] = 'Estudante';
$string['reportdate'] = 'Data do relatório';
$string['coursename'] = 'Curso';
$string['gradeitem'] = 'Item de nota';
$string['grade'] = 'Nota';
$string['range'] = 'Faixa';
$string['percentage'] = 'Porcentagem';
$string['total'] = 'Total';
$string['coursetotal'] = 'Total do Curso';
$string['overallsummary'] = 'Resumo Geral';
$string['totalcourses'] = 'Total de Cursos';
$string['viewmygrades'] = 'Ver Minhas Notas';
$string['exportmygrades'] = 'Exportar Minhas Notas';
// Added for marketplace compliance
$string['nocontenttoexport'] = 'Nenhum conteúdo para exportar.';
$string['filtergrades'] = 'Filtrar Notas';
$string['allcourses'] = 'Todos os Cursos';
$string['categorysearch'] = 'Categoria / Pesquisa';
$string['typetofilter'] = 'Digite para filtrar...';
$string['analyzeandemail'] = 'Analisar e Me Enviar por E-mail';
$string['dailylimitreached'] = 'Limite diário atingido. Por favor, aguarde {$a} minuto(s) antes de gerar uma nova análise.';
$string['viewanalysisnow'] = 'Ver Análise Agora';
$string['generatinganalysis'] = 'Gerando Análise...';
$string['talkingtocoreai'] = 'Falando com a IA do Moodle...';
$string['aianalysisresult'] = 'Resultado da Análise de IA';
$string['downloadpdf'] = 'Baixar PDF';
$string['communicationerror'] = 'Erro de Comunicação';
$string['analysishistory'] = 'Histórico de Análises';
$string['defaultprompt'] = 'Você é um assistente educacional de IA. Analise os seguintes dados de desempenho do estudante. Os dados incluem descrições de cursos, atividades, notas máximas, notas dos estudantes e descrições de atividades. Forneça uma análise construtiva dos pontos fortes do estudante e áreas para melhoria com base nesses dados.';
$string['privacy:metadata:userid'] = 'O ID do usuário.';
$string['privacy:metadata:grades'] = 'Os dados de notas do usuário.';
$string['privacy:metadata:n8n_webhook_summary'] = 'Os dados de notas são enviados para o webhook n8n para análise de IA.';
$string['permissiondenied'] = 'Permissão Negada. Você está conectado como ID de Usuário: {$a->currentuserid}, mas solicitou dados para o ID de Usuário: {$a->userid}. É necessária permissão apropriada ou conta vinculada de responsável.';
$string['airesponsesuccessnocontent'] = 'Resposta da IA com sucesso, mas sem conteúdo. Dados brutos: {$a}';
$string['aiprovidererror'] = 'Erro do Provedor de IA: {$a}';
$string['errorinitializingai'] = 'Erro ao inicializar ação de IA: {$a}';
$string['aimockresponse'] = 'Resposta do Sistema de IA: Olá! Recebi sua mensagem. (Classes do Moodle Core AI não detectadas, exibindo resposta simulada)';
$string['generalerror'] = 'Erro: {$a}';
$string['invalidaction'] = 'Ação inválida';
$string['success'] = 'Sucesso';
$string['unknownerror'] = 'Ocorreu um erro desconhecido';
$string['aiconfigmissing'] = 'Configuração de IA (URL do Webhook) não encontrada nas configurações do Relatório de Notas do Estudante.';
$string['analysisrequestsent'] = 'Solicitação de análise enviada com sucesso!';
$string['failedtosenddata'] = 'Falha ao enviar dados. Código HTTP: {$a->code} Resposta: {$a->response}';
// Color Settings
$string['colorsettings'] = 'Configurações de Cor';
$string['colorsettingsdesc'] = 'Personalize as cores usadas nos relatórios de notas exportados em HTML. Estas configurações permitem corresponder à identidade visual da sua instituição e melhorar a acessibilidade visual.';
// Header Colors
$string['headerprimarycolor'] = 'Cor Primária do Cabeçalho';
$string['headerprimarycolordesc'] = 'Cor primária para o fundo gradiente do cabeçalho do relatório';
$string['headersecondarycolor'] = 'Cor Secundária do Cabeçalho';
$string['headersecondarycolordesc'] = 'Cor secundária para o fundo gradiente do cabeçalho do relatório';
$string['headertextcolor'] = 'Cor do Texto do Cabeçalho';
$string['headertextcolordesc'] = 'Cor do texto para o cabeçalho do relatório';
// Grade Performance Colors
$string['gradeexcellentcolor'] = 'Cor de Nota Excelente';
$string['gradeexcellentcolordesc'] = 'Cor para indicadores de desempenho de nota excelente';
$string['gradegoodcolor'] = 'Cor de Nota Boa';
$string['gradegoodcolordesc'] = 'Cor para indicadores de desempenho de nota boa';
$string['gradeaveragecolor'] = 'Cor de Nota Regular';
$string['gradeaveragecolordesc'] = 'Cor para indicadores de desempenho de nota regular';
$string['gradepoorcolor'] = 'Cor de Nota Insuficiente';
$string['gradepoorcolordesc'] = 'Cor para indicadores de desempenho de nota insuficiente';
// Table Colors
$string['tablebordercolor'] = 'Cor da Borda da Tabela';
$string['tablebordercolordesc'] = 'Cor para bordas de tabelas e separadores de células';
$string['rowalternatecolor'] = 'Cor Alternada da Linha';
$string['rowalternatecolordesc'] = 'Cor de fundo para linhas alternadas da tabela';
$string['rowhovercolor'] = 'Cor de Destaque da Linha ao Passar o Mouse';
$string['rowhovercolordesc'] = 'Cor de fundo ao passar o cursor sobre as linhas da tabela';
// Category Colors
$string['categoryprimarycolor'] = 'Cor Primária da Categoria';
$string['categoryprimarycolordesc'] = 'Cor primária para o fundo gradiente da linha de categoria';
$string['categorysecondarycolor'] = 'Cor Secundária da Categoria';
$string['categorysecondarycolordesc'] = 'Cor secundária para o fundo gradiente da linha de categoria';
// Total Row Colors
$string['categorytotalprimarycolor'] = 'Cor Primária do Total da Categoria';
$string['categorytotalprimarycolordesc'] = 'Cor primária para o fundo gradiente da linha de total da categoria';
$string['categorytotalsecondarycolor'] = 'Cor Secundária do Total da Categoria';
$string['categorytotalsecondarycolordesc'] = 'Cor secundária para o fundo gradiente da linha de total da categoria';
$string['coursetotalprimarycolor'] = 'Cor Primária do Total do Curso';
$string['coursetotalprimarycolordesc'] = 'Cor primária para o fundo gradiente da linha de total do curso';
$string['coursetotalsecondarycolor'] = 'Cor Secundária do Total do Curso';
$string['coursetotalsecondarycolordesc'] = 'Cor secundária para o fundo gradiente da linha de total do curso';
// Grade Value Colors
$string['gradevaluecolor'] = 'Cor do Texto do Valor da Nota';
$string['gradevaluecolordesc'] = 'Cor do texto para valores de notas';
$string['gradevaluebgcolor'] = 'Cor de Fundo do Valor da Nota';
$string['gradevaluebgcolordesc'] = 'Cor de fundo para células de valor de nota';
$string['percentagecolor'] = 'Cor do Texto de Porcentagem';
$string['percentagecolordesc'] = 'Cor do texto para valores de porcentagem';
$string['percentagebgcolor'] = 'Cor de Fundo de Porcentagem';
$string['percentagebgcolordesc'] = 'Cor de fundo para células de porcentagem';
// AI Settings
$string['aisettings'] = 'Configurações de Análise de IA';
$string['aisettingsdesc'] = 'Configure a integração com serviços externos de IA via n8n.';
$string['enableemailanalysis'] = 'Ativar Análise por E-mail';
$string['enableemailanalysisdesc'] = 'Permite que os usuários solicitem um relatório de análise enviado para o e-mail deles.';
$string['enableinstantanalysis'] = 'Ativar Análise Instantânea';
$string['enableinstantanalysisdesc'] = 'Permite que os usuários visualizem um relatório de análise instantaneamente em uma janela modal.';
$string['webhookurl'] = 'URL do Webhook n8n';
$string['webhookurldesc'] = 'A URL do webhook n8n que processará os dados de notas do estudante.';
$string['token'] = 'Token do Webhook n8n';
$string['tokendesc'] = 'Token seguro para autenticação com o webhook n8n (enviado nos cabeçalhos).';
$string['aiprompt'] = 'Prompt de Análise de IA';
$string['aipromptdesc'] = 'O prompt enviado para a IA junto com os dados do estudante. Personalize isto para alterar o tom ou o foco da análise.';
$string['aicooldown'] = 'Tempo de Espera entre Análises (Minutos)';
$string['aicooldowndesc'] = 'Tempo mínimo em minutos entre solicitações de análise para economia crítica de dados. Defina como 0 para desativar.';
// Reset Information
$string['resetcolorsheading'] = 'Redefinir Cores';
$string['resetcolorsdesc'] = 'Para redefinir todas as cores para seus valores padrão, limpe cada campo de cor e salve as configurações. O plugin usará automaticamente o esquema de cores padrão.';

// Student sidebar widget sections.
$string['grades_summary'] = 'Resumo de Notas';
$string['study_activity'] = 'Atividade de Estudo';
$string['past_7_days_actions'] = 'Últimos 7 dias (Ações de aprendizagem)';
$string['actions_count'] = '{$a} ações';
$string['day_streak'] = 'Sequência de {$a} dias';
$string['consecutive_days_active'] = '{$a} dias consecutivos ativo';

// Configurações de itens personalizados da barra lateral.
$string['custom_sidebar_heading'] = 'Itens personalizados da barra lateral';
$string['custom_sidebar_desc'] = 'Adicione links de navegação personalizados à barra lateral do Smart Dashboard acima de Configurações.';
$string['custom_sidebar_count'] = 'Número de itens personalizados';
$string['custom_sidebar_count_desc'] = 'Escolha quantos espaços personalizados exibir abaixo (0 a 20). Salve as alterações para exibir ou ocultar espaços.';
$string['custom_sidebar_item_heading'] = 'Item personalizado {$a}';
$string['custom_sidebar_enabled'] = 'Ativar item';
$string['custom_sidebar_enabled_desc'] = 'Desmarque para ocultar temporariamente este item sem perder a configuração.';
$string['custom_sidebar_name'] = 'Rótulo do item';
$string['custom_sidebar_name_desc'] = 'Texto exibido na barra lateral. Suporta filtros multilíngues do Moodle; deixe em branco para ignorar este espaço.';
$string['custom_sidebar_url'] = 'URL do link';
$string['custom_sidebar_url_desc'] = 'URL completa (https://...) ou caminho relativo do Moodle (/calendar/view.php). Marcadores opcionais: {userid}, {username}, {role}, {targetuserid}.';
$string['custom_sidebar_icon'] = 'Classe do ícone (FontAwesome)';
$string['custom_sidebar_icon_desc'] = 'ex.: "fa-link", "fa-book", "fa-external-link"';
$string['custom_sidebar_newtab'] = 'Abrir em nova aba';
$string['custom_sidebar_newtab_desc'] = 'Se ativado, o link será aberto em uma nova aba do navegador.';
$string['custom_sidebar_roles'] = 'Visualizações visíveis';
$string['custom_sidebar_roles_desc'] = 'Selecione quais visualizações do painel podem ver este link personalizado.';
$string['custom_sidebar_role_admin'] = 'Administrador / Gerente';
$string['custom_sidebar_role_teacher'] = 'Professor';
$string['custom_sidebar_role_student'] = 'Estudante';


// Student Course Cards & Preferences.
$string['student_course_grade'] = 'Nota do curso';
$string['student_no_grade_yet'] = 'Sem nota ainda';
$string['student_progress_activities'] = 'Atividades';
$string['student_progress_sections'] = 'Seções';
$string['student_see_more_dates'] = 'Ver mais';
$string['student_show_less_dates'] = 'Ver menos';
$string['student_no_upcoming_deadlines'] = 'Sem prazos próximos';
$string['student_preferences_heading'] = 'Preferências';
$string['student_preferences_desc'] = 'Personalize como seus cursos e próximos prazos são exibidos no painel.';
$string['pref_course_due_limit'] = 'Prazos próximos por cartão de curso';
$string['pref_course_due_limit_desc'] = 'Escolha quantos prazos próximos exibir em cada cartão de curso (1–50) ou selecione "Todos".';
$string['pref_course_due_count_label'] = 'Datas para exibir:';
$string['pref_course_due_all'] = 'Mostrar todos os próximos prazos';
$string['save_preferences'] = 'Salvar preferências';
$string['privacy:metadata:preference:course_due_limit'] = 'O número preferido de prazos próximos exibidos por cartão de curso.';

// Phase 3 Sub-phase 4: Synchronized language pack strings.
$string['access_expires_soon'] = 'Expira em breve';
$string['action_acknowledge'] = 'Confirmar';
$string['action_approve'] = 'Aprovar';
$string['action_decline'] = 'Recusar';
$string['action_reply'] = 'Responder';
$string['active_label'] = 'Ativos';
$string['ai_analysis_desc'] = 'Configure a geração instantânea de análise de notas por IA, limites de espera e instruções personalizadas.';
$string['ai_analysis_disabled'] = 'A análise instantânea de notas por IA está desativada pelo administrador do site.';
$string['ai_not_configured'] = 'Nenhum provedor de IA configurado. Ative o Moodle Core AI (Administração do site -> IA) ou instale o SmartLearn AI Hub.';
$string['all_currencies'] = 'Todas as moedas';
$string['all_mentees_overview'] = 'Todos os alunos (Visão geral)';
$string['analytics_overview'] = 'Visão geral de análises';
$string['cachedef_catalog_courses'] = 'Revisão do catálogo de cursos e anúncios do site';
$string['cachedef_payment_analytics'] = 'Agregações de análises de pagamentos';
$string['cachedef_student_summary'] = 'Resumo da sessão e anúncios do painel do aluno';
$string['cachedef_system_analytics'] = 'Agregações de análises do sistema';
$string['cachedef_user_heatmap'] = 'Mapa de calor de atividades de 7 dias do usuário';
$string['catalog_all_categories'] = 'Todas as categorias';
$string['catalog_all_programs'] = 'Todos os programas';
$string['catalog_all_subcategories'] = 'Todas as subcategorias';
$string['catalog_all_teachers'] = 'Todos os professores';
$string['catalog_category_label'] = 'Categoria';
$string['catalog_clear_filters'] = 'Limpar filtros';
$string['catalog_explore_courses'] = 'Explorar cursos';
$string['catalog_full_catalog'] = 'Catálogo completo';
$string['catalog_heading'] = 'Catálogo de cursos';
$string['catalog_heading_desc'] = 'Configuração do catálogo de cursos exibido nos painéis dos usuários.';
$string['catalog_level2'] = 'Nível 2';
$string['catalog_level3'] = 'Nível 3';
$string['catalog_next_page'] = 'Próxima';
$string['catalog_no_courses_available'] = 'Nenhum curso disponível no site no momento.';
$string['catalog_no_results'] = 'Nenhum curso encontrado com os critérios informados';
$string['catalog_page_of'] = 'Página {$a->page} de {$a->total}';
$string['catalog_pagination_aria'] = 'Paginação do catálogo de cursos';
$string['catalog_prev_page'] = 'Anterior';
$string['catalog_program_label'] = 'Programa';
$string['catalog_search_label'] = 'Pesquisar';
$string['catalog_search_placeholder'] = 'Encontrar um curso...';
$string['catalog_showing_range'] = 'Exibindo {$a->from}–{$a->to} de {$a->total} cursos';
$string['catalog_teacher_label'] = 'Professor';
$string['compact_page_header'] = 'Cabeçalho de página compacto';
$string['compact_page_header_desc'] = 'Ocultar o cabeçalho nativo do Moodle no Smart Dashboard. Mantenha desativado para compatibilidade total com Boost, Moove, RemUI e mb2nl.';
$string['course'] = 'Curso';
$string['course_ends_countdown'] = 'Termina: {$a->date} (restam {$a->days} dias)';
$string['course_ends_on'] = 'Termina em: {$a}';
$string['course_ends_one_day'] = 'Termina: {$a} (resta 1 dia)';
$string['course_ends_today'] = 'Termina: {$a} (Hoje)';
$string['course_enrolment_ended'] = 'Inscrição encerrada';
$string['course_expired_on'] = 'Expirou em {$a}';
$string['course_expiring_alert_desc'] = 'Você tem inscrições próximas da expiração. Conclua suas atividades antes que o acesso termine.';
$string['course_expiring_alert_title'] = 'Acesso ao curso expirando em breve';
$string['course_status_expired'] = 'Expirado';
$string['courses_label'] = 'Cursos:';
$string['currency_filter'] = 'Moeda';
$string['date_range'] = 'Período';
$string['days_label'] = 'dias';
$string['delete_report_confirm'] = 'Tem certeza de que deseja excluir o relatório "{$a}"?';
$string['delete_report_title'] = 'Excluir relatório salvo';
$string['details'] = 'Detalhes';
$string['due_soon_48h'] = 'vence em 48h';
$string['exportcsv'] = 'Exportar como CSV';
$string['failing_courses'] = 'Cursos em reprovação';
$string['filter_all'] = 'Todas as solicitações';
$string['filter_pending'] = 'Somente pendentes';
$string['grade_avg'] = 'Média:';
$string['grade_details'] = 'Detalhes das notas';
$string['greeting_hi'] = 'Olá, {$a}';
$string['headermetrics_heading'] = 'Métricas resumidas do cabeçalho';
$string['headermetrics_heading_desc'] = 'Configure a visibilidade dos cartões superiores (Média de notas, Cursos ativos e Sequência).';
$string['interactions_7_days'] = 'Interações (7 dias)';
$string['loading_absence_notices'] = 'Carregando avisos de ausência...';
$string['loading_parent_inquiries'] = 'Carregando dúvidas dos pais...';
$string['mentee_grade_progression'] = 'Evolução de notas do aluno';
$string['mentee_grade_progression_desc'] = 'Desempenho médio das notas ao longo do tempo.';
$string['mentee_performance_comparison'] = 'Comparação de desempenho dos alunos';
$string['mentees_enrolled'] = 'Alunos inscritos';
$string['multicurrency_notice'] = 'Várias moedas detectadas. Selecione uma única moeda para comparar receitas e gráficos com precisão.';
$string['no_absences'] = 'Nenhuma solicitação de ausência encontrada para seus cursos.';
$string['no_inquiries'] = 'Nenhuma dúvida dos pais encontrada.';
$string['open_parentportal'] = 'Abrir portal completo dos pais';
$string['parent'] = 'Responsável';
$string['parent_no_mentees'] = 'Nenhum aluno ativo está vinculado à sua conta no momento.';
$string['parent_requests'] = 'Solicitações de pais';
$string['parent_requests_heading'] = 'Solicitações de pais e revisões de ausência';
$string['partner_role_values'] = 'Valores de papel de parceiro';
$string['partner_role_values_desc'] = 'Valores separados por vírgula mapeados para a visualização Parceiro / Center-Partner quando configurado.';
$string['payments_heading'] = 'Análise de pagamentos e receitas';
$string['payments_heading_desc'] = 'Configure o rastreamento de pagamentos e a visibilidade da guia de receitas no painel.';
$string['pdf_report_subtitle'] = 'Análise de desempenho por IA';
$string['percent_of_total'] = '% do total';
$string['privacy:metadata:ai_provider'] = 'Resumos de cursos e notas do aluno podem ser enviados a um provedor de IA configurado ao solicitar análise de notas.';
$string['privacy:metadata:ai_provider:grades'] = 'Dados resumidos de notas enviados para geração de feedback por IA.';
$string['privacy:metadata:ai_provider:userid'] = 'O ID de usuário do aluno cujas notas são analisadas.';
$string['privacy:metadata:preference:last_ai_request'] = 'Carimbo de data/hora da última solicitação de análise de notas por IA para controle de limite.';
$string['privacy:metadata:preference:last_streak_date'] = 'A data de calendário mais recente contabilizada na sequência de estudos do usuário.';
$string['privacy:metadata:preference:streak_count'] = 'A contagem atual de dias ativos consecutivos do usuário.';
$string['privacy:metadata:preference:theme_mode'] = 'O modo de aparência selecionado pelo usuário no Smart Dashboard (auto, light ou dark).';
$string['program_courses'] = 'Cursos do programa';
$string['reason'] = 'Motivo';
$string['reply_placeholder'] = 'Digite aqui sua resposta aos pais...';
$string['reply_success'] = 'Resposta enviada com sucesso.';
$string['report_deleted_info'] = 'Relatório excluído.';
$string['report_programreport'] = 'Relatório do programa';
$string['report_saved_success'] = 'Relatório salvo com sucesso!';
$string['report_studentgrades'] = 'Matriz de notas dos alunos';
$string['request_success'] = 'Status da solicitação atualizado com sucesso.';
$string['risk_high_threshold'] = 'Limite de risco alto (%)';
$string['risk_high_threshold_desc'] = 'Pontuação mínima de risco (0–100) para classificar como Risco alto (Em risco). Padrão: 60.';
$string['risk_medium_threshold'] = 'Limite de risco médio (%)';
$string['risk_medium_threshold_desc'] = 'Pontuação mínima de risco (0–100) para classificar como Risco médio (Monitorar). Padrão: 30.';
$string['role_adapter_desc'] = 'Por padrão, o Smart Dashboard utiliza apenas papéis e permissões padrão do Moodle. Configure estes campos apenas se o site armazenar um papel em um campo de perfil personalizado.';
$string['role_adapter_heading'] = 'Adaptador opcional de campo de perfil de papel';
$string['role_profile_field_shortname'] = 'Nome breve do campo de perfil de papel';
$string['role_profile_field_shortname_desc'] = 'Nome breve opcional do campo de perfil personalizado (ex.: main_role). Deixe em branco para desativar.';
$string['save_report_title'] = 'Salvar relatório mágico';
$string['save_report_title_label'] = 'Título do relatório';
$string['section_progress_desc'] = 'Visão geral do progresso acadêmico, indicadores de risco e matrizes de desempenho nos cursos.';
$string['send_reply'] = 'Enviar resposta';
$string['showcourseexpiry'] = 'Mostrar data de término do curso e alertas de expiração';
$string['showcourseexpiry_desc'] = 'Exibe a data de expiração ou término da inscrição nos cartões de curso e um banner de alerta próximo ao vencimento.';
$string['showheadermetrics'] = 'Mostrar cartões de métricas no cabeçalho';
$string['showheadermetrics_desc'] = 'Exibe os cartões de métricas resumidas no banner superior. Quando desativado, ficam totalmente ocultos.';
$string['showpayments'] = 'Mostrar pagamentos na navegação do painel';
$string['showpayments_desc'] = 'Exibe a seção Pagamentos na barra lateral para administradores. Quando desativada ou sem contas de pagamento ativas, a guia é ocultada automaticamente.';
$string['showsitecatalog'] = 'Mostrar catálogo de cursos quando não inscrito';
$string['showsitecatalog_desc'] = 'Se ativado, os alunos sem inscrições verão o catálogo "Explorar cursos". Caso contrário, uma mensagem vazia será exibida.';
$string['smartdashboard:manageparentrequests'] = 'Aprovar ou responder solicitações de pais';
$string['smartdashboard:managesettings'] = 'Gerenciar configurações do Smart Dashboard';
$string['smartdashboard:triggerwebhooks'] = 'Acionar webhooks de automação externos';
$string['smartdashboard:usemagicreports'] = 'Usar relatórios mágicos de IA';
$string['smartdashboard:viewallusers'] = 'Ver todos os usuários no Smart Dashboard';
$string['smartdashboard:viewparentrequests'] = 'Ver solicitações de pais e avisos de ausência';
$string['status'] = 'Status';
$string['status_acknowledged'] = 'Confirmado';
$string['status_alert'] = 'Alerta de status';
$string['status_approved'] = 'Aprovado';
$string['status_pending'] = 'Aguardando resposta';
$string['status_rejected'] = 'Recusado';
$string['status_replied'] = 'Respondido';
$string['status_submitted'] = 'Em análise';
$string['streak_label'] = 'Sequência:';
$string['student'] = 'Aluno';
$string['student_expired_courses'] = 'Expirados';
$string['student_expiring_soon_courses'] = 'Expirando em breve';
$string['student_no_active_courses'] = 'Nenhum curso ativo inscrito no momento.';
$string['student_no_courses_desc'] = 'Assim que você estiver inscrito em um curso, ele aparecerá aqui no seu painel.';
$string['student_no_expired_courses'] = 'Nenhum curso expirado.';
$string['student_no_expiring_courses'] = 'Nenhum curso expirando em breve.';
$string['subject_mastery'] = 'Domínio das disciplinas';
$string['subject_mastery_desc'] = 'Pontos fortes por categoria.';
$string['tab_absences'] = 'Avisos de ausência';
$string['tab_inquiries'] = 'Dúvidas dos pais';
$string['teacher_notes_prompt'] = 'Nota opcional aos pais (ex.: instruções de reposição):';
$string['theme_mode_auto'] = 'Automático';
$string['theme_mode_dark'] = 'Escuro';
$string['theme_mode_desc'] = 'Escolha se o Smart Dashboard segue automaticamente o tema do Moodle ou sistema, ou permanece no modo Claro ou Escuro.';
$string['theme_mode_label'] = 'Modo de aparência do painel';
$string['theme_mode_light'] = 'Claro';
$string['theme_mode_switcher_aria'] = 'Seletor de esquema de cores do painel';
$string['today_date'] = 'Hoje: {$a}';
$string['total_revenue'] = 'Receita total';
$string['unknown'] = 'Desconhecido';
$string['view_detailed_grades_report'] = 'Ver relatório completo de notas';
$string['view_program_report'] = 'Ver relatório do programa';

// Teacher Performance Analytics.
$string['section_teacher_performance'] = 'Desempenho Docente';
$string['smartdashboard:viewteacherperformance'] = 'Ver análise de desempenho docente';
$string['messageprovider:teacher_perf_reminder'] = 'Lembretes de avaliação de desempenho docente';
$string['messageprovider:teacher_perf_admin_digest'] = 'Resumos de escalonamento de desempenho docente para administradores';
$string['task_calculate_teacher_performance'] = 'Calcular snapshots de análise de desempenho docente';
$string['task_send_teacher_perf_alerts'] = 'Enviar lembretes de SLA e resumos de escalonamento de desempenho docente';

// Settings.
$string['tperf_heading'] = 'Análise de Desempenho Docente';
$string['tperf_heading_desc'] = 'Configure o acompanhamento da atividade docente, os SLAs de avaliações atrasadas, o agendamento de snapshots (<a href="{$a}">Tarefas agendadas</a>) e alertas automatizados de escalonamento em 2 etapas.';
$string['tperf_enabled'] = 'Ativar Análise de Desempenho Docente';
$string['tperf_enabled_desc'] = 'Exibir a seção Desempenho Docente para administradores e gerentes com escopo autorizado.';
$string['tperf_allow_teacher_self_view'] = 'Permitir que professores visualizem o próprio desempenho';
$string['tperf_allow_teacher_self_view_desc'] = 'Exibir uma visualização "Meu Desempenho" aos professores contendo apenas seus próprios cursos e métricas.';
$string['tperf_my_performance'] = 'Meu Desempenho';
$string['tperf_empty_snapshot_self_desc'] = 'Seu administrador ainda não gerou o snapshot inicial de desempenho.';
$string['tperf_data_mode'] = 'Modo de Cálculo de Dados';
$string['tperf_data_mode_desc'] = 'O Snapshot Armazenado lê métricas pré-calculadas para carregamento instantâneo; SQL ao Vivo consulta dados atualizados com cache MUC.';
$string['tperf_data_mode_snapshot'] = 'Snapshot Armazenado (Recomendado)';
$string['tperf_data_mode_live'] = 'SQL em Lote ao Vivo + Cache MUC';
$string['tperf_schedule_frequency'] = 'Frequência de Agendamento de Snapshots';
$string['tperf_schedule_frequency_desc'] = 'Com que frequência a tarefa em segundo plano recalcula os snapshots de desempenho docente.';
$string['tperf_freq_hourly'] = 'A cada hora';
$string['tperf_freq_every6h'] = 'A cada 6 horas';
$string['tperf_freq_daily'] = 'Diária';
$string['tperf_freq_weekly'] = 'Semanal';
$string['tperf_schedule_hour'] = 'Hora de Execução do Snapshot';
$string['tperf_schedule_hour_desc'] = 'Hora preferida do dia (horário do servidor) para execuções diárias/semanais de snapshots.';
$string['tperf_max_log_lookback_days'] = 'Histórico Máximo de Logs (Dias)';
$string['tperf_max_log_lookback_days_desc'] = 'Limite superior em dias para leitura dos logs padrão em consultas de todo o período.';
$string['tperf_teacher_roles'] = 'Papéis de Professor a Acompanhar';
$string['tperf_teacher_roles_desc'] = 'Selecione quais papéis do Moodle são incluídos na Análise de Desempenho Docente.';
$string['tperf_delay_mode'] = 'Regra de Avaliação Atrasada';
$string['tperf_delay_mode_desc'] = 'Escolha como os envios pendentes sem avaliação são classificados como atrasados.';
$string['tperf_delay_mode_hybrid'] = 'SLA híbrido (prazo de avaliação se definido; caso contrário, horas de SLA)';
$string['tperf_delay_mode_fixed_sla'] = 'Horas fixas de SLA desde o envio';
$string['tperf_delay_mode_duedate_only'] = 'Apenas datas de entrega do Moodle';
$string['tperf_sla_hours'] = 'Limite de SLA de Avaliação (Horas)';
$string['tperf_sla_hours_desc'] = 'Número de horas após o envio do estudante antes que o trabalho sem avaliação seja marcado como atrasado (padrão: 72).';
$string['tperf_score_enabled'] = 'Ativar Pontuação Ponderada de Desempenho (0–100)';
$string['tperf_score_enabled_desc'] = 'Exibir uma pontuação adaptativa de desempenho de 0–100 conforme as permissões ao lado do selo de status.';
$string['tperf_weight_grading'] = 'Peso da Pontuação: SLA e Pontualidade de Avaliação';
$string['tperf_weight_grading_desc'] = 'Peso relativo para pontualidade nas avaliações e cumprimento do SLA.';
$string['tperf_weight_forum'] = 'Peso da Pontuação: Engajamento em Fóruns';
$string['tperf_weight_forum_desc'] = 'Peso relativo para discussões e respostas em fóruns.';
$string['tperf_weight_content'] = 'Peso da Pontuação: Criação de Conteúdo';
$string['tperf_weight_content_desc'] = 'Peso relativo para criação de atividades e recursos do curso (excluído para professores sem permissão de edição).';
$string['tperf_weight_presence'] = 'Peso da Pontuação: Presença Docente';
$string['tperf_weight_presence_desc'] = 'Peso relativo para dias ativos nos cursos.';
$string['tperf_weight_outcomes'] = 'Peso da Pontuação: Resultados dos Estudantes';
$string['tperf_weight_outcomes_desc'] = 'Peso relativo para notas médias e taxas de conclusão dos estudantes.';
$string['tperf_auto_remind_teachers'] = 'Etapa 1 Automatizada: Lembretes para Professores';
$string['tperf_auto_remind_teachers_desc'] = 'Notificar automaticamente os professores quando houver itens de avaliação atrasados.';
$string['tperf_auto_admin_digest'] = 'Etapa 2 Automatizada: Resumo de Escalonamento para Administradores';
$string['tperf_auto_admin_digest_desc'] = 'Enviar um resumo consolidado para administradores/gerentes caso as avaliações atrasadas permaneçam pendentes após o período de carência.';
$string['tperf_escalation_grace_hours'] = 'Período de Carência para Escalonamento Admin (Horas)';
$string['tperf_escalation_grace_hours_desc'] = 'Horas de espera após lembrar um professor antes de escalonar atrasos não resolvidos aos administradores (padrão: 24).';
$string['tperf_reminder_cooldown_hours'] = 'Intervalo entre Lembretes (Horas)';
$string['tperf_reminder_cooldown_hours_desc'] = 'Horas mínimas entre notificações repetidas para a mesma pendência de curso (padrão: 48).';

// UI Strings.
$string['tperf_title'] = 'Análise de Desempenho Docente';
$string['tperf_recalculate_now'] = 'Recalcular Agora';
$string['tperf_export_csv'] = 'Exportar CSV';
$string['tperf_empty_snapshot_title'] = 'Nenhum snapshot de desempenho foi gerado ainda.';
$string['tperf_empty_snapshot_desc'] = 'Clique em Calcular Agora para calcular as métricas iniciais de desempenho docente.';
$string['tperf_calculate_now'] = 'Calcular Agora';
$string['tperf_date_range'] = 'Período';
$string['tperf_window_7d'] = 'Últimos 7 Dias';
$string['tperf_window_30d'] = 'Últimos 30 Dias';
$string['tperf_window_90d'] = 'Últimos 90 Dias';
$string['tperf_window_all'] = 'Todo o Período';
$string['tperf_window_custom'] = 'Período Personalizado';
$string['tperf_date_from'] = 'De';
$string['tperf_date_to'] = 'Até';
$string['tperf_all_categories'] = 'Todas as Categorias';
$string['tperf_all_courses'] = 'Todos os Cursos';
$string['tperf_status'] = 'Status';
$string['tperf_status_all'] = 'Todos os Status';
$string['tperf_status_on_track'] = 'No Prazo';
$string['tperf_status_needs_attention'] = 'Requer Atenção';
$string['tperf_status_delayed'] = 'Atrasado';
$string['tperf_search_teacher'] = 'Buscar Professor';
$string['tperf_search_placeholder'] = 'Nome ou e-mail...';
$string['tperf_active_courses_only'] = 'Apenas cursos ativos';
$string['tperf_kpi_teachers'] = 'Professores';
$string['tperf_kpi_graded'] = 'Avaliados (Tarefa + Questionário)';
$string['tperf_kpi_pending'] = 'Fila Pendente';
$string['tperf_kpi_delayed'] = 'Atrasados / Vencidos';
$string['tperf_kpi_turnaround'] = 'Tempo Médio';
$string['tperf_chart_grading'] = 'Avaliados vs. Pendentes e Atrasados (Top 10)';
$string['tperf_chart_mix'] = 'Mix de Atividades dos Professores';
$string['tperf_chart_trend'] = 'Tendência Semanal de Atividade';
$string['tperf_col_teacher'] = 'Professor';
$string['tperf_col_graded'] = 'Avaliados';
$string['tperf_col_turnaround'] = 'Tempo de Retorno';
$string['tperf_col_backlog'] = 'Pendentes / Atrasados';
$string['tperf_col_forums'] = 'Fóruns (D/R)';
$string['tperf_col_created'] = 'Criados';
$string['tperf_col_presence'] = 'Presença';
$string['tperf_col_outcomes'] = 'Resultados';
$string['tperf_col_status'] = 'Status / Pontuação';
$string['tperf_col_actions'] = 'Ações';
$string['tperf_no_teachers'] = 'Nenhum professor corresponde aos filtros selecionados.';
$string['tperf_last_updated'] = 'Última atualização';
$string['tperf_never_calculated'] = 'Ainda não calculado';
$string['tperf_recalculate_success'] = 'Snapshots de desempenho docente recalculados.';
$string['tperf_recalculate_busy'] = 'Um cálculo de snapshot já está em andamento. Tente novamente em instantes.';
$string['tperf_detail_title'] = 'Detalhes de Desempenho Docente';
$string['tperf_course_breakdown'] = 'Detalhamento por Curso';
$string['tperf_pending_items_list'] = 'Itens de Avaliação Pendentes e Atrasados';
$string['tperf_no_pending_items'] = 'Nenhum item pendente de avaliação encontrado para este professor.';
$string['tperf_open_grading'] = 'Avaliar';
$string['tperf_details'] = 'Detalhes';
$string['tperf_remind'] = 'Lembrar';
$string['tperf_remind_title'] = 'Enviar Lembrete de Avaliação';
$string['tperf_remind_subject'] = 'Assunto';
$string['tperf_remind_message'] = 'Mensagem';
$string['tperf_send_reminder'] = 'Enviar Lembrete';
$string['tperf_remind_default_subject'] = 'Lembrete de Avaliação: {$a} Item(ns) Atrasado(s)';
$string['tperf_remind_default_body'] = 'Olá {$a->fullname},

Você possui atualmente {$a->count} item(ns) de avaliação atrasado(s) aguardando revisão em seus cursos. Por favor, verifique sua fila de avaliação assim que possível.

Obrigado.';
$string['tperf_remind_sent'] = 'Notificação de lembrete enviada ao professor.';
$string['tperf_auto_reminder_subject'] = 'Ação Necessária: {$a} Item(ns) de Avaliação Atrasado(s)';
$string['tperf_auto_reminder_body'] = 'Olá {$a->fullname},

Você possui atualmente {$a->count} item(ns) de avaliação atrasado(s) nos seguintes cursos:
{$a->courses}

Por favor, revise e avalie-os aqui: {$a->url}';
$string['tperf_admin_digest_subject'] = 'Escalonamento de Desempenho Docente: {$a} Fila(s) Atrasada(s) Não Resolvida(s)';
$string['tperf_admin_digest_body'] = 'As seguintes {$a->count} fila(s) de curso de professores permanecem atrasadas após o período de carência configurado:
{$a->items}

Ver Análise de Desempenho Docente: {$a->url}';

// Privacy Metadata.
$string['privacy:metadata:tperf'] = 'Métricas pré-calculadas de desempenho docente por curso e janela de tempo.';
$string['privacy:metadata:tperf:userid'] = 'O ID do professor.';
$string['privacy:metadata:tperf:courseid'] = 'O ID do curso.';
$string['privacy:metadata:tperf:windowkey'] = 'A chave da janela de tempo (7d, 30d, 90d ou all).';
$string['privacy:metadata:tperf:perf_score'] = 'Pontuação de desempenho calculada (0-100).';
$string['privacy:metadata:tperf:health_status'] = 'Status de desempenho calculado.';
$string['privacy:metadata:tperf:timecalculated'] = 'Data e hora em que o snapshot foi calculado.';
$string['privacy:metadata:tpalert'] = 'Registra notificações de lembrete de SLA e escalonamentos para avaliações atrasadas.';
$string['privacy:metadata:tpalert:teacherid'] = 'O ID do professor.';
$string['privacy:metadata:tpalert:courseid'] = 'O ID do curso.';
$string['privacy:metadata:tpalert:delayed_count'] = 'Número de itens atrasados detectados.';
$string['privacy:metadata:tpalert:teacher_notified_at'] = 'Data e hora da última notificação ao professor.';
$string['privacy:metadata:tpalert:admin_escalated_at'] = 'Data e hora em que o atraso foi escalonado aos administradores.';

// Additional security and privacy metadata strings.
$string['error_magic_report_failed'] = 'Não foi possível executar o relatório. Revise sua solicitação e tente novamente.';
$string['error_webhook_https_required'] = 'A URL do webhook deve usar HTTPS quando um token de autenticação estiver configurado.';
$string['privacy:metadata:n8n:fullname'] = 'O nome completo do estudante incluído no alerta do webhook.';
$string['privacy:metadata:n8n:email'] = 'O endereço de e-mail do estudante incluído no alerta do webhook.';
$string['privacy:metadata:n8n:username'] = 'O nome de usuário do estudante incluído na exportação do webhook.';
$string['privacy:metadata:n8n:grades'] = 'Dados de notas do curso transmitidos para análise ou notificação.';
$string['privacy:metadata:n8n:triggered_by'] = 'O nome completo do usuário que acionou o envio manual do webhook.';
$string['privacy:metadata:ai_provider:fullname'] = 'O nome completo do estudante incluído no prompt de análise de notas.';

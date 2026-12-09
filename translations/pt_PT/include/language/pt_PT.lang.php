<?php
/**
 *
 * SugarCRM Community Edition is a customer relationship management program developed by
 * SugarCRM, Inc. Copyright (C) 2004-2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SuiteCRM Ltd.
 * Copyright (C) 2011 - 2025 SuiteCRM Ltd.
 *
 * This program is free software; you can redistribute it and/or modify it under
 * the terms of the GNU Affero General Public License version 3 as published by the
 * Free Software Foundation with the addition of the following permission added
 * to Section 15 as permitted in Section 7(a): FOR ANY PART OF THE COVERED WORK
 * IN WHICH THE COPYRIGHT IS OWNED BY SUGARCRM, SUGARCRM DISCLAIMS THE WARRANTY
 * OF NON INFRINGEMENT OF THIRD PARTY RIGHTS.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT
 * ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS
 * FOR A PARTICULAR PURPOSE. See the GNU Affero General Public License for more
 * details.
 *
 * You should have received a copy of the GNU Affero General Public License along with
 * this program; if not, see http://www.gnu.org/licenses or write to the Free
 * Software Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA
 * 02110-1301 USA.
 *
 * You can contact SugarCRM, Inc. headquarters at 10050 North Wolfe Road,
 * SW2-130, Cupertino, CA 95014, USA. or at email address contact@sugarcrm.com.
 *
 * The interactive user interfaces in modified source and object code versions
 * of this program must display Appropriate Legal Notices, as required under
 * Section 5 of the GNU Affero General Public License version 3.
 *
 * In accordance with Section 7(b) of the GNU Affero General Public License version 3,
 * these Appropriate Legal Notices must retain the display of the "Powered by
 * SugarCRM" logo and "Supercharged by SuiteCRM" logo. If the display of the logos is not
 * reasonably feasible for technical reasons, the Appropriate Legal Notices must
 * display the words "Powered by SugarCRM" and "Supercharged by SuiteCRM".
 */


if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

//the left value is the key stored in the db and the right value is ie display value
//to translate, only modify the right value in each key/value pair
$app_list_strings = array(
//e.g. auf Deutsch 'Contacts'=>'Contakten',
    'language_pack_name' => 'Português (Portugal) - pt-PT',
    'moduleList' => array(
        'Home' => 'Entrada',
        'ResourceCalendar' => 'Calendário de recursos',
        'Contacts' => 'Contactos',
        'Accounts' => 'Contas',
        'Alerts' => 'Alertas',
        'Opportunities' => 'Oportunidades',
        'Cases' => 'Ocorrências',
        'Notes' => 'Notas',
        'Calls' => 'Telefonemas',
        'TemplateSectionLine' => 'Linha secção do tema',
        'Calls_Reschedule' => 'Reagendamento de telefonemas',
        'Emails' => 'Emails',
        'EAPM' => 'EAPM',
        'Meetings' => 'Reuniões',
        'Tasks' => 'Tarefas',
        'Calendar' => 'Calendário',
        'Leads' => 'Pistas',
        'Currencies' => 'Moedas',
        'Activities' => 'Atividades',
        'Bugs' => 'Anomalias',
        'Feeds' => 'RSS',
        'iFrames' => 'Portal',
        'TimePeriods' => 'Períodos temporais',
        'ContractTypes' => 'Tipos de contratos',
        'Schedulers' => 'Agendadores',
        'Project' => 'Projetos',
        'ProjectTask' => 'Tarefas de projeto',
        'Campaigns' => 'Campanhas',
        'CampaignLog' => 'Historial de campanhas',
        'Documents' => 'Documentos',
        'DocumentRevisions' => 'Revisões do documento',
        'Connectors' => 'Conectores',
        'Roles' => 'Funções',
        'Notifications' => 'Notificações',
        'Sync' => 'Sincronizar',
        'CalendarAccount' => 'Contas de calendário',
        'Users' => 'Utilizadores',
        'Employees' => 'Colaboradores',
        'Administration' => 'Administração',
        'ACLRoles' => 'Funções',
        'InboundEmail' => 'Contas de entrada de correio',
        'Releases' => 'Versões',
        'Prospects' => 'Alvos',
        'Queues' => 'Filas',
        'EmailMarketing' => 'Marketing por email',
        'EmailTemplates' => 'Emails — Modelos',
        'ProspectLists' => 'Alvos — Listas',
        'SavedSearch' => 'Pesquisas guardadas',
        'UpgradeWizard' => 'Atualização — Assistente',
        'Trackers' => 'Rastreadores',
        'TrackerSessions' => 'Rastreador — Sessões',
        'TrackerQueries' => 'Rastreador — Consultas',
        'FAQ' => 'FAQ',
        'Newsletters' => 'Boletins',
        'SugarFeed' => 'Sinal SuiteCRM',
        'SugarFavorites' => 'Favoritos',

        'OAuthKeys' => 'Chaves de consumidor OAuth',
        'OAuthTokens' => 'Chaves OAuth',
        'OAuth2Clients' => 'Clientes OAuth',
        'OAuth2Tokens' => 'Chaves OAuth',
        'OAuth2AuthCodes' => 'Códigos de autorização OAuth',
    ),

    'moduleListSingular' => array(
        'Home' => 'Entrada',
        'Dashboard' => 'Painel Gráfico',
        'Contacts' => 'Contacto',
        'Accounts' => 'Conta',
        'Opportunities' => 'Oportunidade',
        'Cases' => 'Ocorrências',
        'Notes' => 'Nota',
        'Calls' => 'Telefonema',
        'Emails' => 'Email',
        'EmailTemplates' => 'Modelo de email',
        'Meetings' => 'Reunião',
        'Tasks' => 'Tarefa',
        'Calendar' => 'Calendário',
        'Leads' => 'Pista',
        'Activities' => 'Atividade',
        'History' => 'Histórico',
        'Bugs' => 'Anomalia',
        'KBDocuments' => 'Documento de base de conhecimento',
        'Feeds' => 'RSS',
        'iFrames' => 'Meus sítios',
        'TimePeriods' => 'Intervalo de tempo',
        'Project' => 'Projeto',
        'ProjectTask' => 'Tarefa de projeto',
        'Prospects' => 'Alvo',
        'Campaigns' => 'Campanha',
        'Documents' => 'Documento',
        'Sync' => 'Sincronização',
        'Users' => 'Utilizador',
        'SugarFavorites' => 'Favoritos SuiteCRM',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Sim',
        '2' => 'Não',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Analista',
        'Competitor' => 'Concorrente',
        'Customer' => 'Cliente',
        'Integrator' => 'Integrador',
        'Investor' => 'Investidor',
        'Partner' => 'Parceiro',
        'Press' => 'Imprensa',
        'Prospect' => 'Cliente potencial',
        'Reseller' => 'Revendedor',
        'Other' => 'Outro',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'Vestuário',
        'Banking' => 'Banca',
        'Biotechnology' => 'Biotecnologia',
        'Chemicals' => 'Química',
        'Communications' => 'Comunicações',
        'Construction' => 'Construção',
        'Consulting' => 'Consultoria',
        'Education' => 'Educação',
        'Electronics' => 'Electrónica',
        'Energy' => 'Energia',
        'Engineering' => 'Engenharia',
        'Entertainment' => 'Entretenimento',
        'Environmental' => 'Ambiental',
        'Finance' => 'Financeira',
        'Government' => 'Governo',
        'Healthcare' => 'Saúde',
        'Hospitality' => 'Hotelaria',
        'Insurance' => 'Seguros',
        'Machinery' => 'Maquinaria',
        'Manufacturing' => 'Manufatura',
        'Media' => 'Meios de comunicação',
        'Not For Profit' => 'Sem fins lucrativos',
        'Recreation' => 'Entretenimento',
        'Retail' => 'Retalho',
        'Shipping' => 'Portes de envio',
        'Technology' => 'Tecnologia',
        'Telecommunications' => 'Telecomunicações',
        'Transportation' => 'Transportes',
        'Utilities' => 'Serviços públicos',
        'Other' => 'Outro',
    ),
    'lead_source_default_key' => 'Self Generated',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Telefonema espontâneo',
        'Existing Customer' => 'Cliente existente',
        'Self Generated' => 'Autogerado',
        'Employee' => 'Colaborador',
        'Partner' => 'Parceiro',
        'Public Relations' => 'Relações Públicas',
        'Direct Mail' => 'Correio direto',
        'Conference' => 'Conferência',
        'Trade Show' => 'Feira/Evento',
        'Web Site' => 'Sítio Web',
        'Word of mouth' => 'Boca-a-boca',
        'Email' => 'Email',
        'Campaign' => 'Campanha',
        'Other' => 'Outro',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Negócio existente',
        'New Business' => 'Novo negócio',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Receita',
        'Investment' => 'Investimento',
        'Expected_Revenue' => 'Receita esperada',
        'Budget' => 'Orçamento',

    ),
    'subpanel_pagination_type' => [
        'pagination' => 'Paginação',
        'load-more' => 'Carregar mais'
    ],
    'listview_pagination_type' => [
        'pagination' => 'Paginação',
        'load-more' => 'Carregar mais'
    ],
    'record_modal_pagination_type' => [
        'pagination' => 'Paginação',
        'load-more' => 'Carregar mais'
    ],
    //Note:  do not translate opportunity_relationship_type_default_key
//       it is the key for the default opportunity_relationship_type_dom value
    'opportunity_relationship_type_default_key' => 'Primary Decision Maker',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Decisor principal',
        'Business Decision Maker' => 'Decisor de negócios',
        'Business Evaluator' => 'Avaliador de negócios',
        'Technical Decision Maker' => 'Decisor técnico',
        'Technical Evaluator' => 'Avaliador técnico',
        'Executive Sponsor' => 'Patrocinador executivo',
        'Influencer' => 'Influenciador',
        'Other' => 'Outro',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primary Contact',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Contacto principal',
        'Alternate Contact' => 'Contacto alternativo',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => '15 dias sem desconto',
        'Net 30' => '30 dias sem desconto',
    ),
    'sales_stage_default_key' => 'Prospecting',
    'sales_stage_dom' => array(
        'Prospecting' => 'Prospeção',
        'Qualification' => 'Qualificação',
        'Needs Analysis' => 'Análise de necessidades',
        'Value Proposition' => 'Proposta de valor',
        'Id. Decision Makers' => 'Identificação dos decisores',
        'Perception Analysis' => 'Análise de perceção',
        'Proposal/Price Quote' => 'Proposta/Estimativa de preço',
        'Negotiation/Review' => 'Negociação/Análise',
        'Closed Won' => 'Ganha e fechada',
        'Closed Lost' => 'Perdida e fechada',
    ),
    'sales_probability_dom' => // keys must be the same as sales_stage_dom
        array(
            'Prospecting' => '10',
            'Qualification' => '20',
            'Needs Analysis' => '25',
            'Value Proposition' => '30',
            'Id. Decision Makers' => '40',
            'Perception Analysis' => '50',
            'Proposal/Price Quote' => '65',
            'Negotiation/Review' => '80',
            'Closed Won' => '100',
            'Closed Lost' => '0',
        ),
    'activity_dom' => array(
        'Call' => 'Chamada',
        'Meeting' => 'Reunião',
        'Task' => 'Tarefa',
        'Email' => 'Email',
        'Note' => 'Nota',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'Sr.',
        'Ms.' => 'Sr.ª',
        'Mrs.' => 'Sr.ª',
        'Miss' => 'Menina',
        'Dr.' => 'Dr.',
        'Prof.' => 'Prof.',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'URL amigável (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 minuto antes',
        300 => '5 minutos antes',
        600 => '10 minutes antes',
        900 => '15 minutos antes',
        1800 => '30 minutos antes',
        3600 => '1 hora antes',
        7200 => '2 horas antes',
        10800 => '3 horas antes',
        18000 => '5 horas antes',
        86400 => '1 dia antes',
    ),

    // snooze for alerts
    'snooze_alert_timer' => array(
        60 => 'Adiar por 1 minuto',
        300 => 'Adiar por 5 minutos',
        600 => 'Adiar por 10 minutos',
        900 => 'Adiar por 15 minutos',
        1800 => 'Adiar por 30 minutos',
        3600 => 'Adiar por 1 hora',
        7200 => 'Adiar por 2 horas',
        10800 => 'Adiar por 3 horas',
        18000 => 'Adiar por 5 horas',
        86400 => 'Adiar por 1 dia',
    ),

    'snooze_alert_timer_simple' => array(
        60 => '1 min.',
        300 => '5 min.',
        600 => '10 min.',
        900 => '15 min.',
        1800 => '30 min.',
        3600 => '1 hora',
        7200 => '2 horas',
        10800 => '3 horas',
        18000 => '5 horas',
        86400 => '1 dia',
    ),

    'task_priority_default' => 'Medium',
    'task_priority_dom' => array(
        'High' => 'Alta',
        'Medium' => 'Média',
        'Low' => 'Baixa',
    ),
    'task_status_default' => 'Não iniciado',
    'task_status_dom' => array(
        'Not Started' => 'Não iniciado',
        'In Progress' => 'Em curso',
        'Completed' => 'Concluído',
        'Pending Input' => 'Aguarda resposta',
        'Deferred' => 'Diferida',
    ),
    'meeting_status_default' => 'Planned',
    'meeting_status_dom' => array(
        'Planned' => 'Planeada',
        'Held' => 'Realizado',
        'Not Held' => 'Não realizado',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'WebEx',
    ),
    'meeting_type_dom' => array(
        'Other' => 'Outro',
        'Sugar' => 'SuiteCRM',
    ),
    'call_status_default' => 'Planned',
    'call_status_dom' => array(
        'Planned' => 'Planeada',
        'Held' => 'Realizada',
        'Not Held' => 'Não realizada',
    ),
    'call_direction_default' => 'Outbound',
    'call_direction_dom' => array(
        'Inbound' => 'Entrada',
        'Outbound' => 'Saída',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'Novo',
        'Assigned' => 'Atribuído',
        'In Process' => 'Em processamento',
        'Converted' => 'Convertido',
        'Recycled' => 'Reciclado',
        'Dead' => 'Parado',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'Alta',
        'P2' => 'Média',
        'P3' => 'Baixa',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Utilizador regular',
        'Administrator' => 'Administrador',
    ),
    'user_status_dom' => array(
        'Active' => 'Ativo',
        'Inactive' => 'Inativo',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'Enviar código por email',
    ),
    'employee_status_dom' => array(
        'Active' => 'Ativo',
        'Terminated' => 'Desativado',
        'Leave of Absence' => 'Ausência por licença',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'MSN',
        'Yahoo!' => 'Yahoo!',
        'AOL' => 'AOL',
    ),
    'project_task_priority_options' => array(
        'High' => 'Alta',
        'Medium' => 'Média',
        'Low' => 'Baixa',
    ),
    'project_task_priority_default' => 'Medium',

    'project_task_status_options' => array(
        'Not Started' => 'Não iniciado',
        'In Progress' => 'Em andamento',
        'Completed' => 'Concluído',
        'Pending Input' => 'Aguarda resposta',
        'Deferred' => 'Diferida',
    ),
    'project_task_utilization_options' => array(
        '0' => 'nenhum',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Rascunho',
        'In Review' => 'Em análise',
        'Underway' => 'A caminho',
        'On_Hold' => 'Suspenso',
        'Completed' => 'Concluído',
    ),
    'project_status_default' => 'Rascunho',

    'project_duration_units_dom' => array(
        'Days' => 'Dias',
        'Hours' => 'Horas',
    ),

    'activity_status_type_dom' => array(
        '' => '-- Nenhum --',
        'active' => 'Ativo',
        'inactive' => 'Inactivo',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Contas',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Conta',
        'Opportunities' => 'Oportunidade',
        'Cases' => 'Ocorrência',
        'Leads' => 'Pista',
        'Contacts' => 'Contacto', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Anomalia',
        'Project' => 'Projecto',

        'Prospects' => 'Alvo',
        'ProjectTask' => 'Tarefa de projeto',

        'Tasks' => 'Tarefa',

        'AOS_Contracts' => 'Contrato',
        'AOS_Invoices' => 'Fatura',
        'AOS_Quotes' => 'Proposta',
        'AOS_Products' => 'Produto',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Conta',
        'Contacts' => 'Contacto',
        'Opportunities' => 'Oportunidade',
        'Campaigns' => 'Campanha',
        'Tasks' => 'Tarefa',
        'Emails' => 'Email',

        'Bugs' => 'Anomalia',
        'Project' => 'Projecto',
        'ProjectTask' => 'Tarefa de projeto',
        'Prospects' => 'Alvo',
        'Cases' => 'Ocorrência',
        'Leads' => 'Pista',

        'Meetings' => 'Reunião',
        'Calls' => 'Chamada',

        'AOS_Contracts' => 'Contrato',
        'AOS_Invoices' => 'Fatura',
        'AOS_Quotes' => 'Proposta',
        'AOS_Products' => 'Produto',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Conta',
        'Contacts' => 'Contacto',
        'Tasks' => 'Tarefa',
        'Opportunities' => 'Oportunidade',

        'Bugs' => 'Anomalia',
        'Cases' => 'Ocorrência',
        'Leads' => 'Pista',

        'Project' => 'Projecto',
        'ProjectTask' => 'Tarefa de projeto',

        'Prospects' => 'Alvo',

        'AOS_Contracts' => 'Contrato',
        'AOS_Invoices' => 'Fatura',
        'AOS_Quotes' => 'Proposta',
        'AOS_Products' => 'Produto',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Propostas',
        'AOS_Invoices' => 'Faturas',
        'AOS_Contracts' => 'Contratos',
    ),
    'issue_priority_default_key' => 'Medium',
    'issue_priority_dom' => array(
        'Urgent' => 'Urgente',
        'High' => 'Alta',
        'Medium' => 'Média',
        'Low' => 'Baixa',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Aceite',
        'Duplicate' => 'Duplicado',
        'Closed' => 'Encerrado',
        'Out of Date' => 'Desatualizado',
        'Invalid' => 'Não válido',
    ),

    'issue_status_default_key' => 'Novo',
    'issue_status_dom' => array(
        'New' => 'Novo',
        'Assigned' => 'Atribuído',
        'Closed' => 'Encerrado',
        'Pending' => 'Pendente',
        'Rejected' => 'Rejeitado',
    ),

    'bug_priority_default_key' => 'Medium',
    'bug_priority_dom' => array(
        'Urgent' => 'Urgente',
        'High' => 'Alta',
        'Medium' => 'Média',
        'Low' => 'Baixa',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Aceite',
        'Duplicate' => 'Duplicado',
        'Fixed' => 'Corrigido',
        'Out of Date' => 'Desatualizado',
        'Invalid' => 'Não válido',
        'Later' => 'Posteriormente',
    ),
    'bug_status_default_key' => 'Novo',
    'bug_status_dom' => array(
        'New' => 'Novo',
        'Assigned' => 'Atribuído',
        'Closed' => 'Encerrado',
        'Pending' => 'Pendente',
        'Rejected' => 'Rejeitado',
    ),
    'bug_type_default_key' => 'Anomalia',
    'bug_type_dom' => array(
        'Defect' => 'Defeito',
        'Feature' => 'Característica',
    ),
    'case_type_dom' => array(
        'Administration' => 'Administração',
        'Product' => 'Produto',
        'User' => 'Utilizador',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Interno',
        'Forum' => 'Fórum',
        'Web' => 'Internet',
        'InboundEmail' => 'Email',
    ),

    'file_field_storage_type_dom' => [
        'private-documents' => 'Documentos privados',
        'public-documents' => 'Documentos públicos',
        'archived-documents' => 'Documentos arquivados',
    ],


    'image_field_storage_type_dom' => [
        'private-images' => 'Imagens privadas',
        'public-images' => 'Imagens públicas',
    ],

    'product_category_default_key' => '',
    'product_category_dom' => array(
        '' => '',
        'Accounts' => 'Contas',
        'Activities' => 'Atividades',
        'Bugs' => 'Anomalias',
        'Calendar' => 'Agenda',
        'Calls' => 'Chamadas',
        'Campaigns' => 'Campanhas',
        'Cases' => 'Ocorrências',
        'Contacts' => 'Contactos',
        'Currencies' => 'Moedas',
        'Dashboard' => 'Painel',
        'Documents' => 'Documentos',
        'Emails' => 'Emails',
        'Feeds' => 'Sinais',
        'Forecasts' => 'Previsões',
        'Help' => 'Ajuda',
        'Home' => 'Entrada',
        'Leads' => 'Pistas',
        'Meetings' => 'Reuniões',
        'Notes' => 'Notas',
        'Opportunities' => 'Oportunidades',
        'Outlook Plugin' => 'Plugin Outlook',
        'Projects' => 'Projetos',
        'Quotes' => 'Propostas',
        'Releases' => 'Lançamentos',
        'RSS' => 'RSS',
        'Studio' => 'Estúdio',
        'Upgrade' => 'Atualizar',
        'Users' => 'Utilizadores',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Planeamento',
        'Active' => 'Ativo',
        'Inactive' => 'Inactivo',
        'Complete' => 'Completar',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Televendas',
        'Mail' => 'Correio',
        'Email' => 'Email',
        'Print' => 'Imprimir',
        'Web' => 'Web',
        'Radio' => 'Rádio',
        'Television' => 'Televisão',
        'NewsLetter' => 'Boletim',
        'Survey' => 'Inquérito',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Semanal',
        'Monthly' => 'Mensal',
        'Quarterly' => 'Trimestral',
        'Annually' => 'Anual',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'janeiro',
        '2' => 'fevereiro',
        '3' => 'março',
        '4' => 'abril',
        '5' => 'Maio',
        '6' => 'junho',
        '7' => 'julho',
        '8' => 'agosto',
        '9' => 'setembro',
        '10' => 'outubro',
        '11' => 'novembro',
        '12' => 'dezembro',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'Jan',
        '2' => 'Fev',
        '3' => 'Mar',
        '4' => 'Abr',
        '5' => 'Maio',
        '6' => 'Jun',
        '7' => 'Jul',
        '8' => 'Ago',
        '9' => 'Set',
        '10' => 'Out',
        '11' => 'Nov',
        '12' => 'Dez',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Domingo',
        '2' => 'Segunda-feira',
        '3' => 'Terça-feira',
        '4' => 'Quarta-feira',
        '5' => 'Quinta-feira',
        '6' => 'Sexta-feira',
        '7' => 'Sábado',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Dom',
        '2' => 'Seg',
        '3' => 'Ter',
        '4' => 'Qua',
        '5' => 'Qui',
        '6' => 'Sex',
        '7' => 'Sáb',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'am',
        'pm' => 'pm',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'AM',
        'PM' => 'PM',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Pessoal',
        'group' => 'Grupo',
        'bounce' => 'Devolvidos',
    ],

    'dom_inbound_email_auth_types' => [
        'basic' => 'Autenticação básica',
        'oauth' => 'OAuth',
    ],

    'dom_outbound_email_auth_types' => [
        'no_auth' => 'Sem autenticação',
        'basic' => 'Autenticação básica',
        'oauth' => 'OAuth',
    ],

    'dom_external_oauth_connection_types' => [
        'personal' => 'Pessoal',
        'group' => 'Grupo',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Pessoal',
        'group' => 'Grupo',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Processo em segundo plano',
        'immediate' => 'Imediato',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Inicial',
        'pending' => 'Pendente',
        'running' => 'A executar',
        'failed' => 'Falhou',
        'completed_with_failures' => 'Concluído com falhas',
        'completed' => 'Concluído'
    ],

    'dom_processes_types' => [
        'background' => 'Processo em segundo plano',
        'immediate' => 'Imediato',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Inicial',
        'pending' => 'Pendente',
        'running' => 'Em execução',
        'failed' => 'Falhou',
        'completed_with_failures' => 'Concluído com falhas',
        'completed' => 'Concluído'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'Em fila',
        'processing' => 'A processar',
        'finalizing' => 'A finalizar',
        'completed' => 'Concluído',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'Pessoal',
        'group' => 'Grupo',
        'system' => 'Sistema',
        'system-override' => 'Sobreposição do sistema',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Ativo',
        'Inactive' => 'Inactivo',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Pesquisa de várias palavras',
      'single' => 'Pesquisa de palavra única',
    ],

    'dom_email_types' => array(
        'out' => 'Enviado',
        'archived' => 'Arquivado',
        'draft' => 'Rascunho',
        'inbound' => 'Entrada',
        'campaign' => 'Campanha',
    ),
    'dom_email_status' => array(
        'archived' => 'Arquivado',
        'closed' => 'Encerrado',
        'draft' => 'Rascunho',
        'read' => 'Lido',
        'replied' => 'Respondido',
        'sent' => 'Enviado',
        'send_error' => 'Erro ao enviar',
        'unread' => 'Não lido',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Arquivado',
    ),

    'dom_email_server_type' => array(
        '' => '-- Nenhum --',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '-- Nenhum --',
        'createcase' => 'Criar ocorrência',
        'bounce' => 'Gestão de emails devolvidos',
    ),
    'dom_email_distribution' => array(
        '' => '-- Nenhum --',
        'direct' => 'Atribuição direta',
        'roundRobin' => 'Atribuição rotativa Robin',
        'leastBusy' => 'Menor ocupação',
    ),
    'dom_email_errors' => array(
        1 => 'Selecionar apenas um utilizador quando atribuir itens diretamente.',
        2 => 'Deve atribuir apenas itens selecionados quando atribuir itens diretamente.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Sim',
        'bool_false' => 'Não',
    ),
    'dom_int_bool' => array(
        1 => 'Sim',
        0 => 'Não',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Sim',
        '0' => 'Não',
    ),
    'dom_switch_bool' => array(
        'on' => 'Sim',
        'off' => 'Não',
        '' => 'Não',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'Cliente de email do SuiteCRM',
        'mailto' => 'Sistema de email Cliente Externo',
    ),

    'dom_editor_type' => array(
        'none' => 'HTML direto',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Formato de email predefinido',
        'html' => 'Email HTML',
        'plain' => 'Email Texto',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Tempo de execução ultrapassado — Não executado',
        'ready' => 'Pronto',
        'in progress' => 'Em andamento',
        'failed' => 'Falhou',
        'completed' => 'Concluído',
        'no curl' => 'Não executado: cURL não disponível',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Ativo',
        'Inactive' => 'Inactivo',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Minutos',
        'hour' => 'Horas',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Marketing',
        'Knowledege Base' => 'Base de conhecimento',
        'Sales' => 'Vendas',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Arquivado',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'Material de marketing',
        'Product Brochures' => 'Catálogos do produto',
        'FAQ' => 'FAQ',
    ),

    'document_status_dom' => array(
        'Active' => 'Ativo',
        'Draft' => 'Rascunho',
        'FAQ' => 'FAQ',
        'Expired' => 'Expirado',
        'Under Review' => 'Em análise',
        'Pending' => 'Pendente',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Impressão em série',
        'eula' => 'EULA',
        'nda' => 'Termo de confidencialidade',
        'license' => 'Licenciamento',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Aceitar',
        'decline' => 'Recusar',
        'tentative' => 'Talvez',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Aceite',
        'decline' => 'Declinou',
        'tentative' => 'Talvez',
        'none' => 'Nenhum',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'Nenhum',
        'Daily' => 'Diário',
        'Weekly' => 'Semanal',
        'Monthly' => 'Mensal',
        'Yearly' => 'Anual',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'dia(s)',
        'Weekly' => 'semana(s)',
        'Monthly' => 'mês(es)',
        'Yearly' => 'ano(s)',
    ),

    'duration_dom' => array(
        '' => 'Nenhum',
        '900' => '15 minutos',
        '1800' => '30 minutos',
        '2700' => '45 minutos',
        '3600' => '1 hora',
        '5400' => '1.5 horas',
        '7200' => '2 horas',
        '10800' => '3 horas',
        '21600' => '6 horas',
        '86400' => '1 dia',
        '172800' => '2 dias',
        '259200' => '3 dias',
        '604800' => '1 semana',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Predefinido',
        'seed' => 'Automático',
        'exempt_domain' => 'Lista de retirados — por Domínio',
        'exempt_address' => 'Lista de retirados — por endereço de email',
        'exempt' => 'Lista de retirados — por ID',
        'test' => 'Teste',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Ativo',
        'draft' => 'Rascunho',
        'scheduled' => 'Agendado',
        'pending_send' => 'Envio pendente',
        'aborted' => 'Interrompido',
        'sending' => 'A enviar',
        'sent' => 'Enviado',
        'paused' => 'Em pausa',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Impedir o envio para registos e endereços de e-mail duplicados',
        'record' => 'Impedir o envio para registos duplicados',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'Não iniciado',
        'in_progress' => 'Em andamento',
        'finished' => 'Concluído',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legado',
        'marketing' => 'Marketing',
        'survey' => 'Inquérito',
        'transactional' => 'Transacional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Enviado/Tentativa',
        'send error' => 'Mensagens devolvidas, motivos diversos',
        'invalid email' => 'Mensagens devolvidas, email inválido',
        'link' => 'Hiperligação clicável',
        'viewed' => 'Mensagem visualizada',
        'removed' => 'Pediu exclusão',
        'lead' => 'Pistas criadas',
        'contact' => 'Contactos criados',
        'blocked' => 'Retirado por endereço ou domínio',
        'Survey' => 'Inquérito respondido',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Contactos',
        'Users' => 'Utilizadores',
        'Prospects' => 'Alvos',
        'Leads' => 'Pistas',
        'Accounts' => 'Contas',
    ),
    'merge_operators_dom' => array(
        'like' => 'Contém',
        'exact' => 'Exatamente',
        'start' => 'Começa com',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Sim',
        'false' => 'Não',
        'required' => 'Obrigatório',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Desativado',
        1 => 'Ativado',
        2 => 'Filtrar',
        3 => 'Filtro selecionado predefinido',
        4 => 'Apenas o filtro',
    ),

    'projects_priority_options' => array(
        'high' => 'Alta',
        'medium' => 'Normal',
        'low' => 'Baixa',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Não iniciado',
        'inprogress' => 'Em andamento',
        'completed' => 'Concluído',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Expandir Legenda',
        'collapselegend' => 'Contrair legenda',
        'clickfordrilldown' => 'Clique para detalhamento',
        'detailview' => 'Mais detalhes...',
        'piechart' => 'Gráfico em tarte',
        'groupchart' => 'Gráfico de grupo',
        'stackedchart' => 'Gráfico empilhado',
        'barchart' => 'Gráfico de barras',
        'horizontalbarchart' => 'Gráfico de barras horizontais',
        'linechart' => 'Gráfico de linhas',
        'noData' => 'Dados não disponíveis',
        'print' => 'Imprimir',
        'pieWedgeName' => 'secções',
    ),
    'release_status_dom' => array(
        'Active' => 'Ativo',
        'Inactive' => 'Inactivo',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Aspas simples (&#39;)',
        '"' => 'Aspas duplas (&#34;)',
        '' => 'Nenhum',
        'other' => 'Outro:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '.',
        ':' => ':',
        '|' => '|',
        'other' => 'Outro:',
    ),
    'link_target_dom' => array(
        '_blank' => 'Nova janela',
        '_self' => 'Mesma janela',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Manualmente',
        '30' => 'A cada 30 segundos',
        '60' => 'A cada minuto',
        '180' => 'A cada 3 minutos',
        '300' => 'A cada 5 minutos',
        '600' => 'A cada 10 minutos',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Nunca',
        '30' => 'A cada 30 segundos',
        '60' => 'A cada 1 minuto',
        '180' => 'A cada 3 minutos',
        '300' => 'A cada 5 minutos',
        '600' => 'A cada 10 minutos',
    ),
    'date_range_search_dom' => array(
        '=' => 'Igual',
        'not_equal' => 'Ausente',
        'greater_than' => 'Depois',
        'less_than' => 'Antes',
        'last_7_days' => 'Últimos 7 dias',
        'next_7_days' => 'Próximos 7 dias',
        'last_30_days' => 'Últimos 30 dias',
        'next_30_days' => 'Próximos 30 dias',
        'last_month' => 'Último mês',
        'this_month' => 'Este mês',
        'next_month' => 'Mês seguinte',
        'last_year' => 'Ano passado',
        'this_year' => 'Este ano',
        'next_year' => 'Ano seguinte',
        'between' => 'Está entre',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'É igual a',
        'not_equal' => 'Não é igual',
        'greater_than' => 'Maior que',
        'greater_than_equals' => 'Maior ou igual a',
        'less_than' => 'Menor que',
        'less_than_equals' => 'Menor ou igual a',
        'between' => 'Está entre',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Copiar',
        'move' => 'Mover',
        'donothing' => 'Não fazer nada',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Resultados',
    'ERR_SEARCH_INVALID_QUERY' => 'Ocorreu um erro ao executar a pesquisa. A sintaxe da consulta pode não ser válida.',
    'ERR_SEARCH_NO_RESULTS' => 'Nenhum resultado correspondente ao seu critério. Tente alargar a sua pesquisa.',
    'LBL_SEARCH_PERFORMED_IN' => 'Pesquisa efetuada em',
    'LBL_EMAIL_CODE' => 'Enviar código por email:',
    'LBL_SEND' => 'Enviar',
    'LBL_SEND_BUTTON_TITLE' => 'Enviar',
    'LBL_LOGOUT' => 'Sair',
    'LBL_LOGOUT_SUCCESS' => 'Sessão terminada com sucesso',
    'LBL_LOGGED_OUT_MESSAGE' => 'A sessão foi terminada',
    'LBL_LOGIN_AGAIN' => 'Para se autenticar novamente ',
    'LBL_TOUR_NEXT' => 'Seguinte',
    'LBL_TOUR_SKIP' => 'Saltar',
    'LBL_TOUR_BACK' => 'Voltar',
    'LBL_TOUR_TAKE_TOUR' => 'Faça uma visita',
    'LBL_MOREDETAIL' => 'Mais detalhe', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Editar diretamente', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'Ver', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Filtro', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Adicionar', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Adicionar endereço de email', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Ocultar/Mostrar', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Eliminar', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Limpar', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'vCard', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Remover', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Remover endereço de email', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Solicitar exclusão',
    'LBL_ID_FF_INVALID' => 'Tornam inválido',
    'LBL_ADD' => 'Adicionar', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Logótipo da empresa', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Janela flutuante de conectores',
    'LBL_CLOSEINLINE' => 'Fechar',
    'LBL_VIEWINLINE' => 'Ver',
    'LBL_INFOINLINE' => 'Informação',
    'LBL_PRINT' => 'Imprimir',
    'LBL_HELP' => 'Ajuda',
    'LBL_ID_FF_SELECT' => 'Selecionar',
    'DEFAULT' => 'Básica',
    'LBL_SORT' => 'Ordenar',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Ativar SMTP sobre SSL ou TLS',
    'LBL_NO_ACTION' => 'Não existe qualquer ação com esse nome: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Não existem ações disponíveis.',
    'LBL_NO_DATA' => 'Sem dados',

    'LBL_ROUTING_FLAGGED' => 'marca aplicada',
    'LBL_ROUTING_TO' => 'até',
    'LBL_ROUTING_TO_ADDRESS' => 'para o endereço',
    'LBL_ROUTING_WITH_TEMPLATE' => 'com modelo',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Este registo contém valores nos campos Telefone e Endereço. Para substituir esses valores pelo telefone de trabalho e endereço da conta que selecionou, clique em "OK". Para manter os valores atuais, clique em "Cancelar".',
    'LBL_DROP_HERE' => '[Largar aqui]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Preencher com predefinições Gmail',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Nome',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Propriedades do servidor de saída de correio',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'Senha SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'Porta SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'Servidor SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'Nome de utilizador SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Predefinido',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Alerta: Falta nome de utilizador e senha para a conta de saída de correio.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Por favor, configure uma ligação OAuth externa.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Alerta: Não foi definida uma senha.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Alerta: credenciais em falta',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Configurar contas de email para ler emails recebidos a partir das suas contas de email.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Forneça informações sobre o servidor SMTP de correio a usar para envio de mensagens pelas contas de email.',
    'ERR_TIMEOUT' => "Falha forçada por tempo limite",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Concluído',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Limpar',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Para:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Cc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Bcc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'Para / Cc / Cco',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'Endereço de email',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Filtro',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Nome',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Nenhum endereço encontrado',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Guardar e adicionar ao livro de endereços',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Selecionar destinatários',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Livro de endereços',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Atenção! A conta de saída que está a tentar eliminar está associada a uma conta de entrada existente. Tem a certeza de que pretende continuar?',
    'LBL_EMAIL_ADDRESSES' => 'Email',
    'LBL_EMAIL' => 'Email',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'Endereço de email',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'Você confirmou que consentiu a inclusão do seu endereço de email: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Não foi possível confirmar o endereço de email',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Importar para SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Atribuição',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Anexar ficheiro ao email',
    'LBL_EMAIL_ATTACHMENT' => 'Anexar',
    'LBL_EMAIL_ATTACHMENTS' => 'Do sistema local',
    'LBL_EMAIL_ATTACHMENTS2' => 'Anexar documentos do CRM',
    'LBL_EMAIL_ATTACHMENTS3' => 'Anexos modelo',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Ficheiro',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Documentos',
    'LBL_EMAIL_BCC' => 'Cco',
    'LBL_EMAIL_CANCEL' => 'Cancelar',
    'LBL_EMAIL_CC' => 'Cc',
    'LBL_EMAIL_CHARSET' => 'Codificação de texto',
    'LBL_EMAIL_CHECK' => 'Verificar emails',
    'LBL_EMAIL_CHECKING_NEW' => 'A verificar novos emails',
    'LBL_EMAIL_CHECKING_DESC' => 'A verificar email. Se esta é a primeira verificação da conta de correio, poderá demorar algum tempo.',
    'LBL_EMAIL_CLOSE' => 'Fechar',
    'LBL_EMAIL_COFFEE_BREAK' => 'A verificar email. Contas de correio grandes poderão demorar um tempo considerável.',

    'LBL_EMAIL_COMPOSE' => 'Email',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Por favor, insira o(s) destinatário(s) deste email',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'O corpo deste email está vazio. Enviar mesmo assim?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Este email não tem assunto. Enviar de qualquer forma?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(sem assunto)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Por favor, insira um endereço de email válido nos campos Para, Cc e Cco',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Descartar este email?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Tem a certeza de que pretende eliminar esta assinatura?',

    'LBL_EMAIL_SENT_SUCCESS' => 'Email enviado',

    'LBL_EMAIL_CREATE_NEW' => '-- Criar ao guardar --',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Múltiplo',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Vazio',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Data de Envio por Remetente',
    'LBL_EMAIL_DATE_TODAY' => 'Hoje',
    'LBL_EMAIL_DELETE' => 'Eliminar',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Eliminar mensagens selecionadas?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Email eliminado com sucesso.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'A eliminar mensagem',
    'LBL_EMAIL_DETAILS' => 'Detalhes',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Apenas os endereços principais serão utilizados ao trabalhar com Contactos.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'A esvaziar lixeira',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'A eliminar servidor de saída',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'A limpar ficheiros cache',
    'LBL_EMAIL_EMPTY_MSG' => 'Sem mensagens a exibir.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Sem endereços de email a exibir.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'O nome da pasta tem de ser único e não pode estar vazio. Por favor, tente novamente.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Não pode eliminar uma pasta. A pasta ou uma sua subpasta têm uma caixa de correio associada a ela.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Não pode identificar a pasta pretendida do contexto. Tente de novo.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Por favor, verifique as suas configurações.',
    'LBL_EMAIL_ERROR_DESC' => 'Foram detetados erros:',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'Não tem acesso a esta área. Por favor, contacte o administrador do sítio para obter acesso.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'Pastas SuiteCRM devem ter nomes únicos.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Por favor, insira algum critério de pesquisa.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Ocorreu um erro',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Mensagem Removida do Servidor',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'A mensagem terá sido removida do servidor ou movida para uma pasta diferente',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Ligação ao servidor de email falhou. Por favor, contacte o seu Administrador.',
    'LBL_EMAIL_ERROR_MOVE' => 'Mover email entre servidores e/ou contas de correio não é suportado neste momento.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Erro ao mover',
    'LBL_EMAIL_ERROR_NAME' => 'É necessário um nome.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Do Endereço é necessário.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Por favor, indique um ficheiro.',
    'LBL_EMAIL_ERROR_SERVER' => 'É necessário um endereço de servidor de correio.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'A conta de correio pode não ter sido gravada.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Ocorreu um erro enquanto comunicava com o servidor de correio.',
    'LBL_EMAIL_ERROR_USER' => 'É necessário um nome de registo.',
    'LBL_EMAIL_ERROR_PORT' => 'É necessária uma porta de servidor de correio.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'É necessário um protocolo de servidor.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'É necessária uma pasta monitorizada.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'É necessária uma pasta de lixeira.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Esta informação não está disponível',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Não especificou um servidor de saída de correio.',
    'LBL_EMAIL_ERROR_SENDING' => 'Erro ao enviar email. Por favor, contacte o administrador para obter apoio.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Pastas',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Adicionar',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Adicionar nova pasta',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Renomear pasta',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Guardar',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Adicionar esta pasta a',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Esta pasta não pode ser modificada',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Tem a certeza de que pretende eliminar esta pasta?\nEste processo não pode ser revertido.\nA eliminação será aplicada em cascata a todas as pastas nela contida.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Nome da nova pasta',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Por favor, selecione uma pasta antes de executar esta ação.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Gestão de pastas',

    'LBL_EMAIL_FORWARD' => 'Encaminhar',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Descarregados [[count]] de [[total]] emails',
    'LBL_EMAIL_FROM' => 'De',
    'LBL_EMAIL_GROUP' => 'grupo',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Grupo',
    'LBL_EMAIL_HOME_FOLDER' => 'Entrada',
    'LBL_EMAIL_IE_DELETE' => 'A eliminar conta de correio',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'A eliminar assinatura',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Tem a certeza de que pretende eliminar esta conta de correio?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Eliminação bem-sucedida.',
    'LBL_EMAIL_IE_SAVE' => 'A guardar informação da conta de correio',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'A importar email',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Importar para o SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Importar configurações',
    'LBL_EMAIL_INVALID' => 'Não válido',
    'LBL_EMAIL_LOADING' => 'A carregar...',
    'LBL_EMAIL_MARK' => 'Marcar',
    'LBL_EMAIL_MARK_FLAGGED' => 'Como marcado',
    'LBL_EMAIL_MARK_READ' => 'Como lido',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'Como não marcado',
    'LBL_EMAIL_MARK_UNREAD' => 'Como não lido',
    'LBL_EMAIL_ASSIGN_TO' => 'Atribuir a',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Criar pasta',
    'LBL_EMAIL_MENU_COMPOSE' => 'Escrever para',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Eliminar pasta',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Esvaziar lixeira',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Sincronizar',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Limpar ficheiros cache',
    'LBL_EMAIL_MENU_REMOVE' => 'Remover',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Renomear pasta',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'A renomear pasta',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Por favor, faça uma seleção antes de tentar esta operação.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Criar uma pasta (remota ou no SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Eliminar uma pasta (remota ou no SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Esvazia todas as pastas de lixeira nas suas contas de correio',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Marcar este(s) email(s) como lidos',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Marcar este(s) email(s) não assinalados',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Renomear uma pasta (remota ou no SuiteCRM)',

    'LBL_EMAIL_MESSAGES' => 'mensagens',

    'LBL_EMAIL_ML_NAME' => 'Nome da Lista',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Lista de endereços selecionados',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Lista de endereços disponíveis',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-Click</b> para múltiplas selecões<br /> (utilizadores de Mac usam <b>CMD-Click</b>)',

    'LBL_EMAIL_NO' => 'Não',
    'LBL_EMAIL_NOT_SENT' => 'Não foi possível processar o seu pedido. Por favor, contacte o administrador do sistema.',

    'LBL_EMAIL_OK' => 'Correto',
    'LBL_EMAIL_ONE_MOMENT' => 'Um momento por favor...',
    'LBL_EMAIL_OPEN_ALL' => 'Abrir múltiplas mensagens',
    'LBL_EMAIL_OPTIONS' => 'Opções',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Composição rápida',
    'LBL_EMAIL_OPT_OUT' => 'Pediu exclusão',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Pediu exclusão e é inválido',
    'LBL_EMAIL_PERFORMING_TASK' => 'Executando Tarefa',
    'LBL_EMAIL_PRIMARY' => 'Principal',
    'LBL_EMAIL_PRINT' => 'Imprimir',

    'LBL_EMAIL_QC_BUGS' => 'Anomalia',
    'LBL_EMAIL_QC_CASES' => 'Ocorrência',
    'LBL_EMAIL_QC_LEADS' => 'Pista',
    'LBL_EMAIL_QC_CONTACTS' => 'Contacto',
    'LBL_EMAIL_QC_TASKS' => 'Tarefa',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Oportunidade',
    'LBL_EMAIL_QUICK_CREATE' => 'Criação rápida',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'A reconstruir pastas',
    'LBL_EMAIL_RELATE_TO' => 'Relacionar',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Ver relacionamentos',
    'LBL_EMAIL_RECORD' => 'Registo de email',
    'LBL_EMAIL_REMOVE' => 'Remover',
    'LBL_EMAIL_REPLY' => 'Responder',
    'LBL_EMAIL_REPLY_ALL' => 'Responder a todos',
    'LBL_EMAIL_REPLY_TO' => 'Responder a',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'A obter mensagem',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'A obter registo de email',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Por favor, selecione apenas um registo de email',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Voltar ao módulo anterior?',
    'LBL_EMAIL_REVERT' => 'Reverter',
    'LBL_EMAIL_RELATE_EMAIL' => 'Relacionar email',

    'LBL_EMAIL_RULES_TITLE' => 'Gestão de regras',

    'LBL_EMAIL_SAVE' => 'Guardar',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Guardar e Responder',
    'LBL_EMAIL_SAVE_DRAFT' => 'Guardar como rascunho',
    'LBL_EMAIL_DRAFT_SAVED' => 'O rascunho foi guardado',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Data desde',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Data até',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Nenhum resultado corresponde ao seu critério de pesquisa.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Resultados da pesquisa',

    'LBL_EMAIL_SELECT' => 'Selecionar',

    'LBL_EMAIL_SEND' => 'Enviar',
    'LBL_EMAIL_SENDING_EMAIL' => 'A enviar email',

    'LBL_EMAIL_SETTINGS' => 'Configurações',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Definições de email',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Contas de Correio',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Limpar formulário',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Verificar por novas mensagens',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Endereço do remetente',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Endereço de email para notificação de teste:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'Endereço do remetente e/ou nome do remetente não definido',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Nome do remetente',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Endereço do remetente',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Sincronizar todas as contas de correio',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Um email foi enviado para o endereço especificado usando o email definido nas configurações de saída. Por favor, verifique se a mensagem foi recebida para verificar se as configurações estão corretas.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'Ver registo SMTP completo',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Executar uma sincronização completa?\nContas de correio grandes podem demorar alguns minutos.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Clique na tecla Shift ou na tecla Ctrl para selecionar múltiplas pastas.',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Geral',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Criar pastas de grupo',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Editar pasta de grupo',

    'LBL_EMAIL_SETTINGS_NAME' => 'Nome da conta de correio',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Estas configurações podem implicar uma atualização da página de forma a serem ativadas.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'A receber da conta de correio',
    'LBL_EMAIL_SETTINGS_SAVED' => 'As configurações foram guardadas.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Enviar email como texto simples',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'N.º emails por página',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Configurações visuais',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Preferências',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Pastas de utilizador disponíveis',
    'LBL_EMAIL_ERROR_PREPEND' => 'Ocorreu um erro de email:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'O servidor de saída de correio selecionado, para a conta de email que está a usar, é inválido. Verifique as configurações ou selecione um servidor de correio diferente para a conta.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Não está configurado um servidor de saída de correio para envio de emails. Por favor, configure um servidor de saída de correio ou selecione um servidor de saída de correio para a conta de email que está a usar em Configurações > Conta de email.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Assinatura predefinida',
    'LBL_EMAIL_SIGNATURES' => 'Assinaturas',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo! Mail',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Outro',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Pastas remotas ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[ Pastas SuiteCRM ]',
    'LBL_EMAIL_SUBJECT' => 'Assunto',
    'LBL_EMAIL_SUCCESS' => 'Sucesso',
    'LBL_EMAIL_SUITE_FOLDER' => 'Pasta SuiteCRM',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Corpo do modelo de email está vazio',
    'LBL_EMAIL_TEMPLATES' => 'Modelos',
    'LBL_EMAIL_TO' => 'Para',
    'LBL_EMAIL_VIEW' => 'Ver',
    'LBL_EMAIL_VIEW_HEADERS' => 'Exibir cabeçalhos',
    'LBL_EMAIL_VIEW_RAW' => 'Exibir código do email',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Esta funcionalidade não é suportada quando utilizada com POP3.',
    'LBL_DEFAULT_LINK_TEXT' => 'Hiperligação de texto predefinida.',
    'LBL_EMAIL_YES' => 'Sim',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Enviar email de teste',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Email de teste enviado',
    'LBL_EMAIL_MESSAGE_NO' => 'Mensagem n.º',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Importação bem-sucedida',
    'LBL_EMAIL_IMPORT_FAIL' => 'A importação falhou porque a mensagem já foi importada ou apagada do servidor',

    'LBL_LINK_NONE' => 'Nenhum',
    'LBL_LINK_ALL' => 'Tudo',
    'LBL_LINK_RECORDS' => 'Registos',
    'LBL_LINK_SELECT' => 'Selecionar',
    'LBL_LINK_ACTIONS' => 'Ações',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Confirmar',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Quer fechar este #module#?',
    'LBL_INVALID_FILE_EXTENSION' => 'Extensão de ficheiro inválida',

    'ERR_AJAX_LOAD' => 'Ocorreu um erro:',
    'ERR_AJAX_LOAD_FAILURE' => 'Ocorreu um erro ao processar o seu pedido. Por favor, tente novamente mais tarde.',
    'ERR_AJAX_LOAD_FOOTER' => 'Se o erro persistir , por favor, peça ao administrador para desativar o Ajax para este módulo',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'O separador das casas decimais não pode ser o mesmo que o utilizado para o separador dos milhares. Por favor, altere os valores.',
    'ERR_DELETE_RECORD' => 'Tem de especificar um número de registo para poder eliminar o contacto.',
    'ERR_EXPORT_DISABLED' => 'Exportação desativada.',
    'ERR_EXPORT_TYPE' => 'Erro ao exportar',
    'ERR_INVALID_EMAIL_ADDRESS' => 'o endereço de email não é válido.',
    'ERR_INVALID_FILE_REFERENCE' => 'A referência de ficheiro é inválida',
    'ERR_NO_HEADER_ID' => 'Esta funcionalidade não está disponível neste tema.',
    'ERR_NOT_ADMIN' => 'Acesso não autorizado para administração.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'Você não está autorizado a visualizar esta página. Entre em contacto com o administrador do sistema.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'Você não está autorizado a visualizar esta página. Será redirecionando para a página de entrada...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Campo obrigatório em falta:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Campo obrigatório inválido:',
    'ERR_INVALID_VALUE' => 'Valor inválido:',
    'ERR_NO_SUCH_FILE' => 'Arquivo não existe no sistema',
    'ERR_NO_SINGLE_QUOTE' => 'Não é possível usar aspas simples para ',
    'ERR_NOTHING_SELECTED' => 'Por favor, faça uma seleção antes de continuar.',
    'ERR_SELF_REPORTING' => 'O utilizador não pode reportar a si mesmo.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Nada encontrado para o campo:',
    'ERR_SQS_NO_MATCH' => 'Nada foi Encontrado',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Por favor, especifique o índice \'chave\' no atributo displayParams para a definição dos metadados',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Erro: o nome para o Portal já está atribuído a outro contacto.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Valor do campo não é compatível com um valor de precisão',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Ocorreu um erro ao tentar guardar na conta externa.',
    'ERR_NO_DB' => 'Não foi possível ligar à base de dados. Por favor, consulte o ficheiro .log do SuiteCRM para mais detalhes (0).',
    'ERR_DB_FAIL' => 'Falha na base de dados. Por favor, consulte o ficheiro .log do SuiteCRM para mais detalhes.',
    'ERR_DB_VERSION' => 'Ficheiros SuiteCRM {0} só podem ser utilizados com uma base de dados SuiteCRM {1}.',

    'LBL_ACCOUNT' => 'Conta',
    'LBL_ACCOUNTS' => 'Contas',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Atividades',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Ver sumário',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'Ver resumo',
    'LBL_ADD_BUTTON' => 'Adicionar',
    'LBL_ADD_DOCUMENT' => 'Adicionar documento',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Adicionar à lista de alvos',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Adicionar contactos à lista de alvos',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Clique para fechar',
    'LBL_ADDITIONAL_DETAILS' => 'Detalhes adicionais',
    'LBL_ADMIN' => 'Administração',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Arquivar',
    'LBL_ASSIGNED_TO_USER' => 'Atribuído ao utilizador',
    'LBL_ASSIGNED_TO' => 'Atribuído a:',
    'LBL_BACK' => 'Voltar',
    'LBL_BILLING_ADDRESS' => 'Endereço de faturação',
    'LBL_QUICK_CREATE' => 'Criar ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM — CRM em código aberto',
    'LBL_BUGS' => 'Anomalias',
    'LBL_BY' => 'por',
    'LBL_CALLS' => 'Chamadas',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Enviar emails de campanhas em espera',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Enviar o próximo lote de e-mails em fila',
    'LBL_SENT_NEXT_BATCH' => 'Lote enviado com sucesso',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Submeter',
    'LBL_CASE' => 'Ocorrência',
    'LBL_CASES' => 'Ocorrências',
    'LBL_CHANGE_PASSWORD' => 'Alterar senha',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Gráficos',
    'LBL_QUICK_CHARTS' => 'Gráficos rápidos',
    'LBL_QUICK_HISTORY' => 'Cronologia',
    'LBL_CHECKALL' => 'Marcar todos',
    'LBL_CITY' => 'Cidade',
    'LBL_CLEAR_BUTTON_LABEL' => 'Limpar',
    'LBL_CLEAR_BUTTON_TITLE' => 'Limpar',
    'LBL_CLEARALL' => 'Desmarcar tudo',
    'LBL_CLOSE_BUTTON_TITLE' => 'Fechar',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Fechar e criar nova',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Fechar e criar nova',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Abrir itens',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Escrever email',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Compor email',
    'LBL_SEARCH_DROPDOWN_YES' => 'Sim',
    'LBL_SEARCH_DROPDOWN_NO' => 'Não',
    'LBL_CONTACT_LIST' => 'Lista de contactos',
    'LBL_CONTACT' => 'Contacto',
    'LBL_CONTACTS' => 'Contactos',
    'LBL_CONTRACT' => 'Contrato',
    'LBL_CONTRACTS' => 'Contratos',
    'LBL_COUNTRY' => 'País:',
    'LBL_CREATE_BUTTON_LABEL' => 'Novo',
    'LBL_CREATED_BY_USER' => 'Criado pelo utilizador',
    'LBL_CREATED_BY' => 'Criado por',
    'LBL_CREATED_USER' => 'Criado pelo utilizador',
    'LBL_CREATED' => 'Criado por',
    'LBL_CURRENT_USER_FILTER' => 'Meus itens',
    'LBL_CURRENCY' => 'Moeda:',
    'LBL_DOCUMENTS' => 'Documentos',
    'LBL_DATE_ENTERED' => 'Data de criação:',
    'LBL_DATE_MODIFIED' => 'Data de alteração:',
    'LBL_EDIT_BUTTON' => 'Editar',
    'LBL_DUPLICATE_BUTTON' => 'Duplicado',
    'LBL_DELETE_BUTTON' => 'Eliminar',
    'LBL_DELETE' => 'Eliminar',
    'LBL_DELETED' => 'Eliminado',
    'LBL_LIMIT' => 'Limite: ',
    'LBL_DIRECT_REPORTS' => 'Supervisão direta',
    'LBL_DONE_BUTTON_LABEL' => 'Concluído',
    'LBL_DONE_BUTTON_TITLE' => 'Concluído',
    'LBL_FAVORITES' => 'Favoritos',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'Por favor, selecione um ficheiro vCard',
    'LBL_EMPTY_REQUIRED_VCARD' => 'O vCard não tem todos os campos necessários para este módulo. Por favor, consulte o ficheiro de log SuiteCRM para mais detalhes.',
    'LBL_VCARD_ERROR_FILESIZE' => 'O ficheiro enviado excede o tamanho limite de 30000 bytes, que foi especificado no formulário HTML.',
    'LBL_VCARD_ERROR_DEFAULT' => 'Ocorreu um erro ao carregar o ficheiro vCard. Por favor, consulte o ficheiro de registos SuiteCRM para mais detalhes.',
    'LBL_IMPORT_VCARD' => 'Importar vCard:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Importar vCard',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Importar vCard',
    'LBL_VIEW_BUTTON' => 'Ver',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Email como PDF',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'Email como PDF',
    'LBL_EMAILS' => 'Emails',
    'LBL_EMPLOYEES' => 'Funcionários',
    'LBL_ENTER_DATE' => 'Introduza uma data',
    'LBL_EXPORT' => 'Exportar',
    'LBL_FAVORITES_FILTER' => 'Meus favoritos',
    'LBL_GO_BUTTON_LABEL' => 'Iniciar',
    'LBL_HIDE' => 'Ocultar',
    'LBL_HISTORY' => 'Histórico',
    'LBL_NEW' => 'Novo',
    'LBL_ID' => 'ID',
    'LBL_IMPORT' => 'Importar',
    'LBL_IMPORT_STARTED' => 'Importação iniciada:',
    'LBL_LAST_VIEWED' => 'Últimos acessos',
    'LBL_LAST_VIEWED_NO_RESULT' => 'Nenhum registo visualizado recentemente',
    'LBL_LEADS' => 'Pistas',
    'LBL_LESS' => 'menos',
    'LBL_CAMPAIGN' => 'Campanha:',
    'LBL_CAMPAIGNS' => 'Campanhas',
    'LBL_CAMPAIGNLOG' => 'Historial de campanhas',
    'LBL_CAMPAIGN_CONTACT' => 'Campanhas',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'Nenhum',
    'LBL_CAMPAIGN_CHARTS' => 'Gráficos da campanha',
    'LBL_EMAIL_MARKETING_CHARTS' => 'Gráficos de e-mail marketing',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Fila de mensagens',
    'LBL_CAMPAIGN_SEND_STATUS' => 'Estado de envio da campanha',
    'LBL_CAMPAIGN_SEND_ERROR_THRESHOLD_EXCEEDED' => 'Limite de erros por lote (%d) atingido: %s',
    'LBL_CAMPAIGN_SEND_FAILURE_THRESHOLD_EXCEEDED' => 'Limite de falhas por lote de %d excedido',
    'LBL_EMAIL_MARKETING_SEND_STATUS' => 'Estado de envio de e-mail marketing',
    'LBL_CAMPAIGN_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Resposta da campanha por atividade do destinatário',
    'LBL_EMAIL_MARKETING_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Resposta de e-mail marketing por atividade do destinatário',
    'LBL_LOG_ENTRIES_TARGETED_TITLE' => 'Enviado/Tentativa',
    'LBL_LOG_ENTRIES_SEND_ERROR_TITLE' => 'Mensagens devolvidas, outros',
    'LBL_LOG_ENTRIES_BOUNCED_TITLE' => 'Mensagens devolvidas',
    'LBL_LOG_ENTRIES_INVALID_EMAIL_TITLE' => 'Mensagens devolvidas, e-mail inválido',
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'Ligação de rastreamento de cliques',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'Mensagem visualizada',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Optou por sair',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Leads criados',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Potenciais',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Oportunidades',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Contactos criados',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suprimidos/Bloqueados',
    'LBL_THEME' => 'Tema:',
    'LBL_FOUND_IN_RELEASE' => 'Encontrado na versão',
    'LBL_FIXED_IN_RELEASE' => 'Corrigido na versão',
    'LBL_IN_EVERYWHERE' => 'Em tudo',
    'LBL_LIST_ACCOUNT_NAME' => 'Nome da conta',
    'LBL_LIST_ASSIGNED_USER' => 'Utilizador',
    'LBL_LIST_CONTACT_NAME' => 'Nome do contacto',
    'LBL_LIST_CONTACT_ROLE' => 'Função do contacto',
    'LBL_LIST_DATE_ENTERED' => 'Data de criação',
    'LBL_LIST_EMAIL' => 'Email',
    'LBL_LIST_NAME' => 'Nome',
    'LBL_LIST_OF' => 'de',
    'LBL_LIST_PHONE' => 'Telefone',
    'LBL_LIST_RELATED_TO' => 'Relacionado com',
    'LBL_LIST_USER_NAME' => 'Nome de utilizador',
    'LBL_LISTVIEW_NO_SELECTED' => 'Por favor, selecione pelo menos um registo para continuar.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Por favor, selecione pelo menos dois registos para continuar.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Registos selecionados',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Selecionados: ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'João',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Silva',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Dr.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'Génio da programação',
    'LBL_COPY' => 'Copiar',
    'LBL_CANCEL' => 'Cancelar',
    'LBL_CONFIRM' => 'Confirmar',
    'LBL_SNOOZE' => 'Adiar',
    'LBL_SNOOZE_INLINE_CONFIRM' => 'Adiar? ({{preferences.snooze_alert_timer|enum:snooze_alert_timer_simple}})',
    'LBL_DISMISS' => 'Rejeitar',
    'LBL_DISMISS_INLINE_CONFIRM' => 'Rejeitar?',
    'LBL_DISMISS_ALL_INLINE_CONFIRM' => 'Rejeitar tudo?',
    'LBL_DISMISS_ALL_DRAFTS_CONFIRM' => 'Descartar tudo?',
    'NTC_DISMISS_CONFIRMATION' => 'Tem a certeza de que deseja rejeitar este alerta?',
    'NTC_DISMISS_ALL_CONFIRMATION' => 'Tem a certeza de que deseja rejeitar todos os alertas?',
    'LBL_ALERT_DISMISS_SUCCESS' => 'Alerta rejeitado com sucesso',
    'LBL_ALERT_DISMISS_ERROR' => 'Erro ao tentar rejeitar um alerta',
    'LBL_ALERT_DISMISS_ALL_SUCCESS' => 'Alertas rejeitados com sucesso',
    'LBL_DISMISS_ALL' => 'Rejeitar tudo',
    'LBL_DISMISS_SUCCESS' => 'Dispensado com sucesso',
    'LBL_VERIFY' => 'Verificar',
    'LBL_RESEND' => 'Reenviar',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Erro ao obter um registo. Este registo pode ter sido eliminado ou você poderá não ter permissões para o visualizar.',
    'LBL_PROFILE' => 'Perfil',
    'LBL_PROFILE_EDIT' => 'Editar perfil',
    'LBL_MAILMERGE' => 'Impressão em série',
    'LBL_MASS_UPDATE' => 'Atualização em lote',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Não existem campos disponíveis para a operação de atualização em massa',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Exclusão do email principal',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Consentir com email principal',
    'LBL_MEETINGS' => 'Reuniões',
    'LBL_MEETING_GO_BACK' => 'Voltar à reunião',
    'LBL_MEMBERS' => 'Membros',
    'LBL_MEMBER_OF' => 'Membro de',
    'LBL_MODIFIED_BY_USER' => 'Alterado pelo utilizador',
    'LBL_MODIFIED_USER' => 'Alterado pelo utilizador',
    'LBL_MODIFIED' => 'Alterado por',
    'LBL_MODIFIED_NAME' => 'Alterado por (nome)',
    'LBL_MORE' => 'Mais',
    'LBL_MY_ACCOUNT' => 'Os meus dados',
    'LBL_NAME' => 'Nome',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Criar',
    'LBL_NEW_BUTTON_TITLE' => 'Criar',
    'LBL_EDIT' => 'Editar',
    'LBL_NEXT_BUTTON_LABEL' => 'Seguinte',
    'LBL_NONE' => '-- Nenhum --',
    'LBL_NOTES' => 'Notas',
    'LBL_OPPORTUNITIES' => 'Oportunidades',
    'LBL_OPPORTUNITY_NAME' => 'Nome da oportunidade',
    'LBL_OPPORTUNITY' => 'Oportunidade',
    'LBL_OR' => 'OU',
    'LBL_PANEL_OVERVIEW' => 'Visão geral',
    'LBL_PANEL_ASSIGNMENT' => 'OUTRO',
    'LBL_PANEL_ADVANCED' => 'Mais detalhes',
    'LBL_PARENT_TYPE' => 'Tipo de hospedeiro',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Código postal:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Cidade — Endereço principal:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'País — Endereço principal:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Código postal — Endereço principal:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Concelho — Endereço principal:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Rua 2 — Endereço principal:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Rua 3 — Endereço principal:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Rua — Endereço principal:',
    'LBL_PRIMARY_ADDRESS' => 'Endereço principal:',

    'LBL_PROSPECTS' => 'Clientes potenciais',
    'LBL_PRODUCTS' => 'Produtos',
    'LBL_PROJECT_TASKS' => 'Tarefas do projeto',
    'LBL_PROJECTS' => 'Projetos',
    'LBL_QUOTES' => 'Propostas',

    'LBL_RELATED' => 'Relacionado',
    'LBL_RELATED_RECORDS' => 'Registos relacionados',
    'LBL_REMOVE' => 'Remover',
    'LBL_REPORTS_TO' => 'Supervisionado por',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Indica campo obrigatório',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Concluído',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Formulário total',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Formulário completo',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Guardar e criar novo',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Guardar e criar novo',
    'LBL_SAVE_OBJECT' => 'Guardar {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Pesquisar',
    'LBL_SEARCH_BUTTON_TITLE' => 'Pesquisar',
    'LBL_FILTER' => 'Filtro',
    'LBL_CLEAR_FILTER' => 'Limpar filtro',
    'LBL_FILTER_MODULES' => 'Filtrar módulos',
    'LBL_SEARCH' => 'Pesquisar',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'mais',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Formato de ficheiro inválido, apenas podem ser carregadas imagens.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Selecionar',
    'LBL_SELECT_BUTTON_TITLE' => 'Selecionar',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Procurar Documentos',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Navegar em documentos',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Selecionar contacto',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Selecionar contacto',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'Selecionar a partir dos relatórios',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Selecionar relatórios',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Selecionar utilizador',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Selecionar utilizador',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Limpar marcados',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Limpar marcados',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Limpar marcados',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Limpar marcados',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Selecionar ficheiro',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Selecionar ficheiro',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Limpar ficheiro',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Limpar ficheiro',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Selecionar utilizador',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Selecionar utilizador',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Limpar utilizador',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Limpar utilizador',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Selecionar conta',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Selecionar conta',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Limpar conta',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Limpar conta',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Selecionar campanha',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Selecionar campanha',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Limpar campanha',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Limpar campanha',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Selecionar contacto',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Selecionar contacto',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Limpar contacto',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Limpar contacto',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Selecionar equipa',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Selecionar equipa',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Limpar equipa',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Limpar equipa',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Recursos utilizados para construir esta página (consultas, arquivos)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'segundos.',
    'LBL_SERVER_RESPONSE_TIME' => 'Resposta do servidor em:',
    'LBL_SERVER_MEMORY_BYTES' => 'bytes',
    'LBL_SERVER_MEMORY_USAGE' => 'Utilização da memória do servidor: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Utilização: - módulo: {0} - ação: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Pico de utilização da memória do servidor: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Endereço de envio',
    'LBL_SHOW' => 'Mostrar',
    'LBL_STATE' => 'Estado:',
    'LBL_STATUS_UPDATED' => 'A sua situação, para este evento, foi atualizada!',
    'LBL_STATUS' => 'Situação:',
    'LBL_STREET' => 'Rua',
    'LBL_SUBJECT' => 'Assunto',

    'LBL_INBOUNDEMAIL_ID' => 'ID da entrada de correio',

    'LBL_ALL_SCHEDULERS' => 'Todos os agendadores',
    'LBL_LEGACY_SCHEDULERS' => 'Agendadores legados',
    'LBL_SCHEDULERS' => 'Agendadores',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'A executar agendadores legados',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Agendadores legados executados com sucesso!',
    'LBL_RUN_SCHEDULERS' => 'A executar agendadores',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Nem todos os agendadores foram bem-sucedidos. Consulte os registos.',
    'LBL_PASSED' => 'Passou',
    'LBL_FAILED' => 'Falhou',

    'LBL_SCENARIO_SALES' => 'Vendas',
    'LBL_SCENARIO_MARKETING' => 'Marketing',
    'LBL_SCENARIO_FINANCE' => 'Finanças',
    'LBL_SCENARIO_SERVICE' => 'Serviços',
    'LBL_SCENARIO_PROJECT' => 'Gestão de projetos',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Este cenário facilita a gestão de itens de vendas',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Este cenário facilita a gestão de itens de marketing',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Este cenário facilita a gestão de itens relacionados com financiamentos',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Este cenário facilita a gestão de itens relacionados com serviços',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Este cenário facilita a gestão de itens relacionados com projetos',

    'LBL_SYNC' => 'Sincronização',
    'LBL_TABGROUP_ALL' => 'Tudo',
    'LBL_TABGROUP_ACTIVITIES' => 'Atividades',
    'LBL_TABGROUP_COLLABORATION' => 'Colaboração',
    'LBL_TABGROUP_MARKETING' => 'Marketing',
    'LBL_TABGROUP_OTHER' => 'Outro',
    'LBL_TABGROUP_SALES' => 'Vendas',
    'LBL_TABGROUP_SUPPORT' => 'Apoio técnico',
    'LBL_TASKS' => 'Tarefas',
    'LBL_THOUSANDS_SYMBOL' => 'mil',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Arquivar email',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Arquivar e-mail',
    'LBL_TOO_MANY_ADDRESSES' => 'Selecionou demasiados endereços de e-mail.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Selecione um endereço para enviar.',
    'LBL_NOT_ALL_SENT' => 'Nem todos os e-mails foram enviados. Consulte os registos para mais informações.',
    'LBL_NOT_VALID_TARGETS' => 'Nenhum alvo validado para envio.',
    'LBL_ALL_EMAILS_SENT' => 'Todos os e-mails de teste foram enviados com sucesso',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Recuperar',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Anular eliminação',
    'LBL_UNDELETE_BUTTON' => 'Anular eliminação',
    'LBL_UNDELETE' => 'Anular eliminação',
    'LBL_UNSYNC' => 'Dessincronizar',
    'LBL_UPDATE' => 'Atualizar',
    'LBL_USER_LIST' => 'Lista de utilizadores',
    'LBL_USERS' => 'Utilizadores',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'A verificar entrada existente de email...',
    'LBL_VERIFY_PORTAL_NAME' => 'A verificar nome existente de portal...',
    'LBL_VIEW_IMAGE' => 'visualizar',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Falha ao criar utilizador do portal',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Utilizador do portal criado',

    'LNK_ABOUT' => 'Sobre',
    'LNK_ADVANCED_FILTER' => 'Filtro avançado',
    'LNK_BASIC_FILTER' => 'Filtro rápido',
    'LBL_ADVANCED_SEARCH' => 'Filtro avançado',
    'LBL_QUICK_FILTER' => 'Filtro rápido',
    'LBL_BASIC_FILTER' => 'Filtro básico',
    'LBL_QUICK' => 'Rápido',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Mostrar tudo',
    'LNK_CLOSE' => 'Fechar',
    'LBL_MODIFY_CURRENT_FILTER' => 'Alterar filtro atual',
    'LNK_SAVED_VIEWS' => 'Opções de esquema',
    'LNK_DELETE' => 'Eliminar',
    'LNK_EDIT' => 'Editar',
    'LNK_GET_LATEST' => 'O mais recente',
    'LNK_GET_LATEST_TOOLTIP' => 'Substituir pelo mais recente',
    'LNK_HELP' => 'Ajuda',
    'LNK_CREATE' => 'Criar',
    'LNK_LIST_END' => 'Final',
    'LNK_LIST_NEXT' => 'Seguinte',
    'LNK_LIST_PREVIOUS' => 'Anterior',
    'LNK_LIST_RETURN' => 'Voltar à lista',
    'LNK_LIST_START' => 'Iniciar',
    'LNK_LOAD_SIGNED' => 'Assinar',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Substituir com o documento assinado',
    'LNK_PRINT' => 'Imprimir',
    'LNK_BACKTOTOP' => 'Voltar ao topo',
    'LNK_REMOVE' => 'Remover',
    'LNK_RESUME' => 'Continuar',
    'LNK_VIEW_CHANGE_LOG' => 'Ver historial de alterações',
    'LBL_CHANGE_LOG' => 'Historial de alterações',

    'NTC_CLICK_BACK' => 'Por favor, clique no botão voltar do browser e corrija o erro.',
    'NTC_DATE_FORMAT' => '(aaaa-mm-dd)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Tem a certeza de que pretende eliminar os registos selecionados?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Enviar o próximo lote de e-mails da campanha em fila?',
    'NTC_SNOOZE_CONFIRMATION' => 'Tem a certeza de que deseja suspender?',
    'NTC_TEMPLATE_IS_USED' => 'O modelo é utilizado em pelo menos um registo de marketing por email. Tem a certeza de que o pretende eliminar?',
    'NTC_TEMPLATES_IS_USED' => 'Os seguintes modelos são utilizados nos registos de marketing por email. Tem a certeza de que os pretende eliminar?' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'Tem a certeza que pretende eliminar este registo?',
    'NTC_ABORT_CONFIRMATION' => 'Tem a certeza de que pretende cancelar?',
    'LBL_EMAIL_MARKETING_NOT_SENT' => 'O estado do e-mail marketing não é “Enviado”; não é possível reagendar',
    'NTC_RESUME_CONFIRMATION' => 'Retomar irá recolocar na fila os destinatários que falharam e continuará o envio.',
    'LBL_EMAIL_MARKETING_NOT_PAUSED' => 'O estado do e-mail marketing não é “Em pausa”; não é possível retomar',
    'LBL_CAMPAIGN_PAUSED_THRESHOLD' => 'Esta campanha foi colocada em pausa —',
    'LBL_CAMPAIGN_PAUSED_DYNAMIC_LABEL' => '{{ fields.email-marketing-pause-reason.value }}',
    'NTC_SCHEDULE_CONFIRMATION' => "Quando agendado, o processo de envio começará assim que a data de execução agendada for atingida.",
    'NTC_DELETE_TEST_ENTRIES' => 'Agendar eliminará as entradas de teste.',
    'NTC_DELETE_TEST_ENTRIES_CONFIRMATION' => 'Tem a certeza de que pretende eliminar as entradas de teste?',
    'NTC_PROCEED' => 'Pretende continuar?',
    'NTC_UNSCHEDULE_CONFIRMATION' => 'Ao remover o agendamento, o estado será alterado para "Rascunho".',
    'NTC_UNSCHEDULE_CONFIRMATION_OTHER' => 'O processo de envio deixará de começar, a menos que seja reagendado.',
    'NTC_DELETE_CONFIRMATION_NUM' => 'Tem a certeza de que pretende eliminar ',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Tem a certeza de que pretende atualizar ',
    'NTC_DELETE_SELECTED_RECORDS' => ' o(s) registo(s) selecionado(s)?',
    'NTC_LOGIN_MESSAGE' => 'Por favor, indique o seu nome e senha.',
    'NTC_NO_ITEMS_DISPLAY' => 'nenhum',
    'NTC_REMOVE_CONFIRMATION' => 'Tem a certeza de que pretende remover este relacionamento? Apenas será removida a relação, o registo não será eliminado.',
    'NTC_REQUIRED' => 'Indica campo obrigatório',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Bem-vindo',
    'NTC_YEAR_FORMAT' => '(aaaa)',
    'WARN_UNSAVED_CHANGES' => 'Está prestes a abandonar este registo sem guardar quaisquer alterações que tenha feito. Tem a certeza de que pretende abandonar este registo?',
    'ERROR_NO_RECORD' => 'Erro ao obter um registo. Este registo pode ter sido eliminado ou você poderá não ter permissões para o visualizar.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Aplicar novo modelo de e-mail? (Isto irá substituir o corpo e o assunto atuais do e-mail)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Atenção:</b>A versão do seu navegador já não é suportada ou está a utilizar um navegador não suportado.<p></p>As seguintes versões de navegadores são recomendadas:<p></p><ul><li>Internet Explorer 10 (vista de compatibilidade não é suportada)<li>Firefox 32.0<li>Safari 5.1 <li>Chrome 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b> Atenção:</b> O seu navegador está em modo de compatibilidade IE, o que não é suportado .',
    'ERROR_TYPE_NOT_VALID' => 'Erro. Este tipo não é válido.',
    'ERROR_NO_BEAN' => 'Falha ao obter bean.',
    'LBL_DUP_MERGE' => 'Encontrar duplicados',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Gerir subscrições',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Gerir subscrições de',
    // Ajax status strings
    'LBL_LOADING' => 'A carregar...',
    'LBL_SEARCHING' => 'A procurar...',
    'LBL_SAVING_LAYOUT' => 'A guardar esquema...',
    'LBL_SAVED_LAYOUT' => 'O esquema foi guardado.',
    'LBL_SAVED' => 'Guardado',
    'LBL_SAVING' => 'A guardar',
    'LBL_DISPLAY_COLUMNS' => 'Mostrar colunas',
    'LBL_HIDE_COLUMNS' => 'Ocultar colunas',
    'LBL_COLUMNS' => 'Colunas',
    'LBL_SEARCH_CRITERIA' => 'Critérios de pesquisa',
    'LBL_SAVED_VIEWS' => 'Vistas guardadas',
    'LBL_PROCESSING_REQUEST' => 'A processar...',
    'LBL_REQUEST_PROCESSED' => 'Concluído',
    'LBL_AJAX_FAILURE' => 'Falha de AJAX',
    'LBL_MERGE_DUPLICATES' => 'Fusão',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Meus filtros',
    'LBL_SEARCH_POPULATE_ONLY' => 'Realizar uma pesquisa utilizando o formulário de pesquisa acima',
    'LBL_DETAILVIEW' => 'Vista de detalhe',
    'LBL_LISTVIEW' => 'Vista de lista',
    'LBL_EDITVIEW' => 'Vista de edição',
    'LBL_BILLING_STREET' => 'Rua:',
    'LBL_SHIPPING_STREET' => 'Entrega - Morada:',
    'LBL_SEARCHFORM' => 'Formulário de pesquisa',
    'LBL_SAVED_SEARCH_ERROR' => 'Por favor, indique um nome para esta vista.',
    'LBL_DISPLAY_LOG' => 'Exibir historial',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'Sistema',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Sessão expirou',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'A sua sessão irá terminar dentro de 2 minutos. Por favor, guarde todo o seu trabalho.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'A sua sessão terminou',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Reunião',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Chamada',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Hora:',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Local:',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Descrição: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Situação: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Relacionado com:',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClique em OK para ver esta chamada ou clique em Cancelar para descartar esta mensagem.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClique em OK para ver esta reunião ou clique em Cancelar para descartar esta mensagem.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Evento',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'O evento não está configurado.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'O local não foi definido.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'A data de início não foi definida.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Sem resultados.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Nenhum resultado encontrado. Altere os critérios de pesquisa e tente novamente.',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Sem resultados para <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Criar <item1> como um novo <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'ou altere os seus critérios de pesquisa',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'Não tem registos criados. <item2> ou <item3> um agora.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Adicionar aos meus favoritos',
    'LBL_CREATE_CONTACT' => 'Criar contacto',
    'LBL_CREATE_CASE' => 'Criar ocorrência',
    'LBL_CREATE_NOTE' => 'Criar nota',
    'LBL_CREATE_OPPORTUNITY' => 'Criar oportunidade',
    'LBL_SCHEDULE_CALL' => 'Registar telefonema',
    'LBL_SCHEDULE_MEETING' => 'Agendar reunião',
    'LBL_CREATE_TASK' => 'Criar tarefa',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Gerar formulário',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Guardar formulário Web',
    'LBL_AVAILABLE_FIELDS' => 'Campos disponíveis',
    'LBL_FIRST_FORM_COLUMN' => 'Primeira coluna do formulário',
    'LBL_SECOND_FORM_COLUMN' => 'Segunda coluna do formulário',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Campo obrigatório em falta: Atribuído a',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Campo obrigatório em falta: Campanha relacionada',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Formulário Web para criar ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'Ao enviar este formulário irá criar ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Adicionar todos os campos',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Repor todos os campos',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Remover todos os campos',
    'LBL_NEXT_BTN' => 'Seguinte',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Apenas podem ser embebidos os anexos dos seguintes tipos de imagem suportados: JPG, PNG.',
    'LBL_TRAINING' => 'Fórum da Comunidade',
    'ERR_MSSQL_DB_CONTEXT' => 'Altere o contexto da base de dados para',
    'ERR_MSSQL_WARNING' => 'Alerta:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Erro: Ficheiro [[file]] em falta. Não foi possível criar porque não foi encontrado o ficheiro HTML correspondente.',
    'ERR_CANNOT_FIND_MODULE' => 'Erro: não existe o módulo [module].',
    'LBL_ALT_ADDRESS' => 'Endereço alternativo:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Erro: existe um número de argumentos díspar para os elementos \'key\' e \'copy\' na definição displayParams.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'Geral',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Filtros',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Apenas os meus itens',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Título',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Exibir linhas',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'Atingiu o número máximo de miniaplicações definido pelo seu administrador. Por favor, remova pelo menos uma miniaplicação para poder adicionar outras.',
    'LBL_ADDING_DASHLET' => 'A adicionar miniaplicação...',
    'LBL_ADDED_DASHLET' => 'Miniaplicação adicionada',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Tem a certeza de que pretende remover a miniaplicação?',
    'LBL_REMOVING_DASHLET' => 'A remover miniaplicação...',
    'LBL_REMOVED_DASHLET' => 'Miniaplicação removida',
    'LBL_MAX_DASHLET_COLUMNS' => "Máximo de %s colunas que podem ser exibidas.",
    'LBL_RETRIEVING_XML_DATA' => "Ocorreu um problema ao obter os dados do XML:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'A carregar página, por favor, aguarde...',

    'LBL_RELOAD_PAGE' => 'Por favor, <a href="javascript: window.location.reload()">recarregue a janela</a> para usar esta miniaplicação.',
    'LBL_ADD_DASHLETS' => 'Adicionar miniaplicações',
    'LBL_CLOSE_DASHLETS' => 'Fechar',
    'LBL_OPTIONS' => 'Opções',
    'LBL_1_COLUMN' => '1 coluna',
    'LBL_2_COLUMN' => '2 colunas',
    'LBL_3_COLUMN' => '3 colunas',
    'LBL_PAGE_NAME' => 'Nome da página',

    'LBL_SEARCH_RESULTS' => 'Resultados da pesquisa',
    'LBL_SEARCH_MODULES' => 'Módulos',
    'LBL_SEARCH_TOOLS' => 'Ferramentas',
    'LBL_SEARCH_HELP_TITLE' => 'Sugestões de pesquisa',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Sem imagem',

    'LBL_MODULE' => 'Módulo',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Copiar endereço da esquerda:',
    'LBL_SAVE_AND_CONTINUE' => 'Guardar e continuar',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Controlos multisseleção</strong></p><ul><li>Clique nos valores para selecionar um atributo.</li><li> Faça Ctrl-clique (CMD-click em Mac) para seleções múltiplas.</li><li>Para selecionar todos os valores entre dois atributos, clique no primeiro valor e depois com shift-clique no último valor.</li></ul><p><strong>Opções de pesquisa avançada e esquemas</strong><br><br>Ao utilizar a opção <b>Pesquisa e esquemas guardados</b>, pode guardar um conjunto de parâmetros de pesquisa e/ou uma disposição personalizada da vista de lista de forma a obter rapidamente, no futuro, os resultados de pesquisa desejados. Pode gravar um número ilimitado de pesquisas e esquemas personalizadas. Todas as pesquisas gravadas são listadas por nome na lista Pesquisas guardadas, com a última pesquisa guardada carregada a aparecer no topo da lista.<br><br>Para personalizar o esquema da vista de lista, utilize as caixas Ocultar colunas e Exibir colunas para selecionar os campos a exibir nos resultados da pesquisa. Por exemplo, pode visualizar ou ocultar detalhes tais como o nome de registo, o utilizador ou a equipa atribuída nos resultados da pesquisa. Para adicionar uma coluna à vista de lista, selecione o campo da lista Ocultar colunas e utilize a seta esquerda para movê-lo para a lista de Exibir colunas. Para remover uma coluna da vista de lista, selecione-a da lista Exibir colunas e utilize a seta direita para a mover para a lista Ocultar colunas.<br><br>Se gravar as configurações do esquema, poderá carregá-las em qualquer altura para visualizar os resultados de pesquisa no esquema personalizado.<br><br>Para gravar e atualizar uma pesquisa e/ou esquema:<ol><li>Insira um nome para os resultados da pesquisa no campo <b>Guardar esta pesquisa como</b> e clique em <b>Guardar</b>. O nome é agora exibido na lista Pesquisas guardadas, junto ao botão <b>Limpar</b>.</li><li>Para visualizar uma pesquisa guardada, selecione-a da lista Pesquisas guardadas. Os resultados da pesquisa são exibidos no visual de lista.</li><li>Para atualizar as propriedades de uma pesquisa guardada, selecione na lista a pesquisa guardada, insira o novo critério de pesquisa e/ou opções de esquema na área de Pesquisa avançada, e clique em <b>Atualizar</b> junto a <b>Modificar pesquisa atual</b>.</li><li>Para eliminar uma pesquisa guardada, selecione-a na lista Pesquisas guardadas, clique em <b>Eliminar</b> junto a <b>Modificar pesquisa atual</b>, e clique depois em <b>OK</b> para confirmar a eliminação.</li></ol><p><strong>Dicas</strong><br><br>Ao usar % a, como operador joker pode fazer a sua pesquisa com um critério mais amplo. Por exemplo, em vez de pesquisar apenas resultados iguais a "Peras", poderá alterar a sua pesquisa para "Peras%" que seria compatível com todos os resultados que comecem com a palavra Peras e ainda conter outros termos.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Erro: Limite de query de $limit atingido para o módulo $module.',
    'ERROR_NOTIFY_OVERRIDE' => 'Erro: ResourceObserver->notify() necessita de ser sobreposto.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Erro: Incapaz de criar monitorização porque o ficheiro de metadata está vazio ou é inexistente.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Erro: Não há monitorização configurada para o nome solicitado',
    'ERR_UNDEFINED_METRIC' => 'Erro: não é possível definir o valor para uma métrica não definida',
    'ERR_STORE_FILE_MISSING' => 'Erro: Incapaz de encontrar ficheiro de implementação Store',

    'LBL_MONITOR_ID' => 'ID da monitorização',
    'LBL_USER_ID' => 'ID do utilizador',
    'LBL_MODULE_NAME' => 'Nome do módulo',
    'LBL_ITEM_ID' => 'ID do item',
    'LBL_ITEM_SUMMARY' => 'Resumo do Item',
    'LBL_ACTION' => 'Ação',
    'LBL_SESSION_ID' => 'ID da sessão',
    'LBL_BREADCRUMBSTACK_CREATED' => 'Pilha de rastos criada para o ID de utilizador {0}',
    'LBL_VISIBLE' => 'Registo visível',
    'LBL_DATE_LAST_ACTION' => 'Data da última ação',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'não é antes',
    'MSG_IS_MORE_THAN' => 'é mais do que',
    'MSG_SHOULD_BE' => 'deve ser',
    'MSG_OR_GREATER' => 'ou maior',

    'LBL_LIST' => 'Listar',
    'LBL_CREATE_BUG' => 'Registar anomalia',

    'LBL_OBJECT_IMAGE' => 'imagem do objeto',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Selecionar data',

    'LBL_VALIDATE_RANGE' => 'não está dentro do intervalo válido',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Por favor, escolha o intervalo de datas para início e finalização.',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Por favor, escolha o intervalo de entradas para início e finalização.',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'Tudo',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Erro: A contagem de arranjo do parâmetro BEAN não corresponde à contagem de arranjo dos resultados.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Erro: Falta entrada de mapeamento para o módulo.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Erro: Não foi possível obter dados de conector {0}. O serviço pode estar atualmente inacessível ou as configurações podem ser inválidas. Mensagem de erro do conector: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'Para uma utilização otimizada do sapi IIS/FastCGI, defina fastcgi.logging para 0 no seu ficheiro php.ini.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Nome',
    'LBL_COLLECTION_PRIMARY' => 'Principal',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Campo obrigatório vazio',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Atribuído a',
    'LBL_DESCRIPTION' => 'Descrição',

    'LBL_YESTERDAY' => 'ontem',
    'LBL_TODAY' => 'hoje',
    'LBL_TOMORROW' => 'amanhã',
    'LBL_NEXT_WEEK' => 'próxima semana',
    'LBL_NEXT_MONDAY' => 'próxima segunda-feira',
    'LBL_NEXT_FRIDAY' => 'próxima sexta-feira',
    'LBL_TWO_WEEKS' => 'duas semanas',
    'LBL_NEXT_MONTH' => 'próximo mês',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'primeiro dia do próximo mês',
    'LBL_THREE_MONTHS' => 'três meses',
    'LBL_SIXMONTHS' => 'seis meses',
    'LBL_NEXT_YEAR' => 'próximo ano',

    //Datetimecombo fields
    'LBL_HOURS' => 'Horas',
    'LBL_MINUTES' => 'Minutos',
    'LBL_MERIDIEM' => 'Meridiano',
    'LBL_DATE' => 'Data',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Atualizar',

    'LBL_DURATION_DAY' => 'dia',
    'LBL_DURATION_HOUR' => ' hora',
    'LBL_DURATION_MINUTE' => 'minuto',
    'LBL_DURATION_DAYS' => 'dias',
    'LBL_DURATION_HOURS' => 'Duração (horas)',
    'LBL_DURATION_MINUTES' => 'Duração (minutos)',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Escolher mês',
    'LBL_ENTER_YEAR' => 'Indicar ano',
    'LBL_ENTER_VALID_YEAR' => 'Por favor, insira um ano válido',

    //File write error label
    'ERR_FILE_WRITE' => 'Erro: não foi possível guardar o ficheiro {0}. Por favor, verifique as permissões do sistema e do servidor web.',
    'ERR_FILE_NOT_FOUND' => 'Erro: não foi possível carregar o ficheiro {0}. Por favor, verifique as permissões do sistema e do servidor web.',

    'LBL_AND' => 'E',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Ficheiro em fonte externa',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Segurança',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
"Este é um ficheiro de amostra para importação, que fornece ao utilizador um exemplo do conteúdo esperado de um ficheiro pronto para importação." 
"O ficheiro de importação é um ficheiro .csv , delimitado por vírgulas, e que utiliza aspas duplas como qualificador de campo." 
"A linha de cabeçalho é a primeira linha do ficheiro e contém as etiquetas dos campos (nomes dos campos), como os verá na aplicação."
"Estas etiquetas são utilizadas para mapear os dados, presentes no ficheiro, para os campos na aplicação."
"Notas: Os nomes das bases de dados também podem ser utilizados na linha de cabeçalho. Isto é útil quando estiver a utilizar o phpMyAdmin ou outra ferramenta de base de dados para obter uma lista exportada de dados para posterior importação."
"A ordem das colunas não é crítica, o processo de importação faz corresponder os dados constantes no ficheiro com os campos adequados com base na linha de cabeçalho."

"Para utilizar este ficheiro como modelo, efetue o seguinte:" 
"1. Remova as linhas de dados de exemplo"
"2. Remova o texto de ajuda que está a ler agora" 
"3. Insira os seus dados nas linhas e colunas adequadas" 
"4. Guarde o ficheiro numa localização conhecida no seu sistema"
"5. Clique na opção IMPORTAR no menu AÇÕES da aplicação e selecione o ficheiro a ser carregado"   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Sem notificações atuais',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Erro ao tentar marcar as notificações como lidas',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Erro ao tentar obter o valor',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Falha ao atualizar as variáveis do modelo',
    'LBL_ALT_SORT_DESC' => 'Ordenado por descendente',
    'LBL_ALT_SORT_ASC' => 'Ordenado por ascendente',
    'LBL_ALT_SORT' => 'Ordenar',
    'LBL_ALT_SHOW_OPTIONS' => 'Mostrar opções',
    'LBL_ALT_HIDE_OPTIONS' => 'Ocultar opções',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Mover a entrada selecionada para a lista à esquerda',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Mover a entrada selecionada para a lista à direita',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Subir a entrada selecionada na ordem da lista exibida',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Descer a entrada selecionada na ordem da lista exibida',
    'LBL_ALT_INFO' => 'Informação',
    'MSG_DUPLICATE' => 'O {0} registo que está prestes a criar pode ser um duplicado de um {0} registo que já existe. {1} registos contendo nomes semelhantes estão listados abaixo.<br>Clique em Criar {1} para continuar a criar este novo {0}, ou selecione um existente {0} listado abaixo.',
    'MSG_SHOW_DUPLICATES' => 'O {0} registo que está prestes a criar pode ser um duplicado de um {0} registo que já existe. {1} registos contendo nomes semelhantes estão listados abaixo. Clique em Guardar para continuar a criar este novo {0}, ou clique em Cancelar para retornar ao módulo sem criar o {0}.',
    'LBL_EMAIL_TITLE' => 'endereço de email',
    'LBL_EMAIL_OPT_TITLE' => 'endereços de email excluídos',
    'LBL_EMAIL_INV_TITLE' => 'endereço de email inválido',
    'LBL_EMAIL_PRIM_TITLE' => 'Tornar no endereço de email principal',
    'LBL_SELECT_ALL_TITLE' => 'Selecionar  tudo',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Selecionar esta linha',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'ERRO: ocorreu um erro durante o carregamento. Código do erro: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'ERRO: ocorreu um erro durante o carregamento. Código do erro: {0} - {1}. O tamanho máximo é de {2} ',
    'UPLOAD_ERROR_HOME_TEXT' => 'ERRO: ocorreu um erro durante o carregamento. Por favor, entre em contacto com o administrador para obter ajuda.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Tamanho do carregamento ({0} bytes) excedeu o máximo permitido: {1} bytes',
    'UPLOAD_REQUEST_ERROR' => 'Ocorreu um erro. Por favor, atualize a página e tente novamente.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'E',
    'LBL_EDIT_BUTTON_LABEL' => 'Editar',
    'LBL_EDIT_BUTTON_TITLE' => 'Editar',
    'LBL_DUPLICATE_BUTTON_KEY' => 'U',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Duplicado',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Duplicado',
    'LBL_DISABLE_USER_2FA' => 'Desativar 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'D',
    'LBL_DELETE_BUTTON_LABEL' => 'Eliminar',
    'LBL_DELETE_BUTTON_TITLE' => 'Eliminar',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Ação em lote',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Ação',
    'LBL_TOO_FEW_SELECTED' => 'Número inválido de registos selecionados. Deve selecionar no mínimo {min} registos.',
    'LBL_TOO_MANY_SELECTED' => 'Número inválido de registos selecionados. Deve selecionar no máximo {max} registos.',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'A seleção de todos os registos não está disponível para esta ação. Por favor, selecione registos individualmente.',
    'LBL_MISSING_HANDLER_DATA' => 'Erro inesperado. Em falta os dados de manipulador da ação em lote a partir da resposta',
    'LBL_MISSING_HANDLER' => 'Erro inesperado. Nenhum manipulador definido para a ação em lote selecionada',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'Erro inesperado. Falta de roteamento da ação em lote',
    'LBL_ACTION_ERROR' => 'Erro inesperado ao acionar a ação',
    'LBL_BULK_ACTION_ERROR' => 'Erro inesperado ao acionar a ação em lote',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'Registos eliminados com sucesso',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'Tem a certeza de que deseja atualizar os registos selecionados?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'Todos os registos atualizados com sucesso',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'Sucesso parcial. Alguns registos não foram atualizados. Por favor, verifique o registo de ações',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'Não existem campos a atualizar',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'Não existem registos a atualizar',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_ACLS' => 'Privilégios insuficientes. A ação de Guardar não é permitida',
    'LBL_UNEXPECTED_ERROR' => 'Erro inesperado. Não é possível executar a ação.',
    'LBL_RECORD_DELETE_SUCCESS' => 'Registo eliminado com sucesso',
    'LBL_RECORD_DELETE_ALL_SUCCESS' => 'Registos apagados com sucesso',
    'LBL_RECORD_SNOOZE_SUCCESS' => 'Notificação adiada',
    'LBL_ERROR_SAVING' => 'Ocorreu um erro ao guardar o registo',
    'LBL_SAVE_BUTTON_KEY' => 'S',
    'LBL_SAVE_BUTTON_LABEL' => 'Guardar',
    'LBL_NEW_EM_SURVEY' => 'Novo e-mail de inquérito',
    'LBL_NEW_EM_TRANSACTIONAL' => 'Novo e-mail transacional',
    'LBL_NEW_EM_MARKETING' => 'Novo e-mail de marketing',
    'LBL_NEW_SURVEY' => 'Novo inquérito',
    'LBL_WEB_TO_LEAD' => 'Novo formulário Web para contacto',
    'LBL_TYPE' => 'Tipo',
    'LBL_DATE_START' => 'Data de início',
    'LBL_SEND_DATE' => 'Data de envio',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Agendar',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Não é possível remover o agendamento, pois não está agendado',
    'LBL_SAVE_BUTTON_TITLE' => 'Guardar',
    'LBL_SAVE_CONTINUE_LABEL' => 'Guardar e continuar',
    'LBL_CANCEL_BUTTON_KEY' => 'X',
    'LBL_CANCEL_BUTTON_LABEL' => 'Cancelar',
    'LBL_CANCEL_BUTTON_TITLE' => 'Cancelar',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Receita anual por contas',
    'PIPELINE_BY_SALES_STAGE' => 'Pipeline por fase de venda',
    'LEADS_BY_SOURCE' => 'Pistas por fonte',
    'LEADS_BY_STATUS' => 'Pistas por situação',
    'ACCOUNT_TYPES_PER_MONTH' => 'Novas contas por mês',

    'ERR_CONNECTOR_NOT_ARRAY' => 'matriz dos conectores em {0} foi definida de forma incorreta ou está vazia e não pode ser utilizada.',
    'ERR_SUHOSIN' => 'Fluxo de carregamento está bloqueado pelo Suhosin. Por favor, adicione &quot;upload&quot; a suhosin.executor.include.whitelist (consulte o ficheiro suitecrm.log para obter mais informações)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Má resposta do servidor',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Proposta',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Preço de venda',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Manualmente',
        '5' => 'A cada 5 minutos',
        '15' => 'A cada 15 minutos',
        '30' => 'A cada 30 minutos',
        '60' => 'A cada hora',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Um lembrete está vazio ou incorreto.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'O lembrete não está definido para uma janela flutuante ou email.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Não existem convidados para o lembrete.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Lembrete não inclui quaisquer convidados: quer remover o lembrete?',
    'LBL_DELETE_REMINDER' => 'Eliminar lembrete',
    'LBL_OK' => 'Ok',
    'LBL_PROCEED' => 'Continuar',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Escolher colunas',
    'LBL_COLUMN_CHOOSER' => 'Seletor de coluna',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Guardar alterações',
    'LBL_DISPLAYED' => 'Exibido',
    'LBL_HIDDEN' => 'Oculto',
    'ERR_EMPTY_COLUMNS_LIST' => 'É necessário, pelo menos, um elemento',

    'LBL_FILTER_HEADER_TITLE' => 'Filtro',

    'LBL_CATEGORY' => 'Categoria',
    'LBL_LIST_CATEGORY' => 'Categoria',
    'ERR_FACTOR_TPL_INVALID' => 'A mensagem de autenticação por fator é inválida. Por favor, entre em contacto com o administrador.',
    'LBL_SUBTHEMES' => 'Estilo',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Aurora',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Dia',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Crepúsculo',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Noite',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Meio-dia',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Ignorar o rascunho',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Esta operação irá eliminar este email, quer mesmo continuar?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Sair do diálogo de composição',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'Ao deixar o diálogo da composição todas as informações inseridas serão perdidas, deseja continuar?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Aplicar um modelo de email',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Esta operação irá substituir os campos de assunto e corpo do email, quer mesmo continuar?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Consentimento confirmado',
    'LBL_OPT_IN_TITLE' => 'Consentir',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Data de confirmação do consentimento',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Data de envio da confirmação do consentimento',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Data de falha da confirmação do consentimento',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Confirmar chave do consentimento',
    'ERR_OPT_IN_TPL_NOT_SET' => 'O modelo de email para consentimento de comunicações de marketing não está configurado. Por favor, configure-o nas configurações de email.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'O consentimento de comunicações de marketing necessita que o email seja relacionado com uma Conta/Contacto/Pista/Alvo',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Grupo não herdável',
    'LBL_PRIMARY_GROUP' => "Grupo principal",

    // footer
    'LBL_SUITE_TOP' => 'Voltar ao topo',
    'LBL_SUITE_SUPERCHARGED' => 'Produzido em SuiteCRM',
    'LBL_SUITE_POWERED_BY' => 'Baseado em SugarCRM',
    'LBL_SUITE_DESC1' => 'SuiteCRM foi desenvolvido por <a href="https://suitecrm.com/">SuiteCRM ltd.</a>. O programa é fornecido tal como está, sem qualquer garantia. Licenciado sob AGPLv3.',
    'LBL_SUITE_DESC2' => 'Este programa é um software livre. Pode redistribuí-lo e/ou modificá-lo sob os termos da Licença Pública Geral Affero GNU, versão 3 publicada pela Free Software Foundation, incluindo a permissão adicional estabelecida no cabeçalho do código fonte.',
    'LBL_SUITE_DESC3' => 'SuiteCRM é uma marca da SuiteCRM Ltd. Todos os outros nomes de empresas e produtos podem ser marcas comerciais das respetivas empresas com as quais estejam associados.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Redefinir senha',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Enviar email de confirmação do consentimento',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Envio do email de confirmação de consentimento de comunicações de marketing apenas para Contas/Contactos/Pistas/Clientes potenciais',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'O envio de email de confirmação do consentimento de comunicações de marketing está desativado. Por favor, ative-o nas configurações de email ou contacte o administrador do sistema.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'O envio do email de confirmação do consentimento de comunicações de marketing não é possível porque o contacto não tem um endereço de email principal',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Falha no envio do email de confirmação do consentimento de comunicações de marketing',
    'LBL_CONFIRM_EMAIL_SENT' => 'Envio com êxito do email para confirmação do consentimento',

    'LBL_SEND_TEST_EMAIL' => 'Enviar email de teste',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Selecione os endereços de e-mail / utilizador(es) e/ou lista(s) de alvos para os quais enviar.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'E-mail enviado com sucesso',
    'LBL_PROSPECT_LIST_NAME' => 'Listas de alvos',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'Exibido',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'Oculto',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Fechar',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'Guardar alterações',
    'LBL_COLUMN_SELECTOR_MODAL_TITLE' => 'Escolher colunas',

    // Two-Factor Authentication
    'LBL_ENTER_AUTH_APP_2FA_CODE' => 'Introduza o código de verificação da sua aplicação de autenticação',
    'LBL_ENABLE_2FA_LABEL' => 'Ativar autenticação de dois fatores',
    'LBL_BACKUP_CODES' => 'Códigos de recuperação/cópia de segurança',
    'LBL_BACKUP_CODES_INFO' => 'Os códigos de cópia de segurança são códigos de utilização única para usar quando não consegue verificar através da sua aplicação de autenticação.',
    'LBL_BACKUP_CODES_WARN' => ' AVISO: estes códigos são gerados apenas uma vez. Copie-os ANTES de verificar, pois não serão apresentados novamente.',
    'LBL_PROBLEMS_GENERATING_CODE' => 'Problemas ao gerar o código?',
    'LBL_BACKUP_CODES_FALLBACK_INSTRUCTIONS' => 'Utilize um dos códigos de cópia de segurança (expira depois de ser utilizado)',
    'LBL_OTP_SETUP' => 'Utilize um autenticador OTP (palavra-passe de utilização única) no telemóvel ou computador para ativar a 2FA (autenticação de dois fatores)',
    'LBL_QR_CODE_HELP' => "Se ainda não o fez, transfira uma aplicação de autenticação (como o FreeOTP ou o Google Authenticator). Utilize essa aplicação para ler o código QR.",
    'LBL_USE_SECRET' => "Não consegue ler o código QR?",
    'LBL_USE_SECRET_DESC' => "Se não conseguir ler o código QR, introduza manualmente o segredo abaixo na sua aplicação de autenticação.",
    'LBL_HIDE_SECRET' => "Ocultar segredo TOTP",
    'LBL_2FA_LOGIN_CANCEL' => 'Autenticação de dois fatores cancelada',

    'LBL_FACTOR_AUTH_DISABLE' => 'A autenticação de dois fatores foi desativada',
    'LBL_FACTOR_AUTH_SUCCESS' => 'A autenticação de dois fatores foi bem-sucedida',
    'LBL_FACTOR_AUTH_FAIL' => "Falha na autenticação de dois fatores. Tente novamente.",
    'LBL_FACTOR_AUTH_TOO_MANY_ATTEMPTS' => 'Demasiados códigos incorretos. Tente novamente mais tarde.',

    'LBL_VERIFY_2FA' => 'Verificar código',
    'LBL_TWO_FACTOR_AUTH' => 'Autenticação de dois fatores',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD' => 'Aplicação de autenticação',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD_DESCRIPTION' => 'Utilize uma aplicação de autenticação para gerar códigos de autenticação de dois fatores quando solicitado',
    'LBL_ENABLE' => 'Ativar',
    'LBL_ENABLED' => 'Ativado',
    'LBL_DISABLE' => 'Desativar',
    'LBL_GENERATED' => 'Gerado',
    'LBL_REGENERATE_CODES' => 'Regenerar',
    'LBL_REGENERATED_BACKUP_CODES' => 'Códigos de cópia de segurança regenerados'

);

$app_list_strings['moduleList']['Library'] = 'Biblioteca';
$app_list_strings['moduleList']['EmailAddresses'] = 'Endereço de email';
$app_list_strings['project_priority_default'] = 'Média';
$app_list_strings['project_priority_options'] = array(
    'High' => 'Alta',
    'Medium' => 'Média',
    'Low' => 'Baixa',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Consentimento',
    'contract' => 'Contrato',
    'legal_obligation' => 'Obrigação legal',
    'protection_of_interest' => 'Proteção de interesse',
    'public_interest' => 'Interesse público',
    'legitimate_interest' => 'Interesse legítimo',
    'withdrawn' => 'Retirado',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Sítio Internet',
    'phone' => 'Telefone',
    'given_to_user' => 'Entregue ao utilizador',
    'email' => 'Email',
    'third_party' => 'Entidades terceiras',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Base de conhecimento';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'Abu Dabi',
    'ADEN' => 'ADEN',
    'AFGHANISTAN' => 'AFEGANISTÃO',
    'ALBANIA' => 'ALBÂNIA',
    'ALGERIA' => 'ARGÉLIA',
    'AMERICAN SAMOA' => 'SAMOA AMERICANA',
    'ANDORRA' => 'ANDORRA',
    'ANGOLA' => 'ANGOLA',
    'ANTARCTICA' => 'ANTÁRTICA',
    'ANTIGUA' => 'ANTÍGUA',
    'ARGENTINA' => 'ARGENTINA',
    'ARMENIA' => 'ARMÉNIA',
    'ARUBA' => 'ARUBA',
    'AUSTRALIA' => 'AUSTRÁLIA',
    'AUSTRIA' => 'ÁUSTRIA',
    'AZERBAIJAN' => 'AZERBAIJÃO',
    'BAHAMAS' => 'BAHAMAS',
    'BAHRAIN' => 'BAHREIN',
    'BANGLADESH' => 'BANGLADESH',
    'BARBADOS' => 'BARBADOS',
    'BELARUS' => 'BIELORÚSSIA',
    'BELGIUM' => 'BÉLGICA',
    'BELIZE' => 'BELIZE',
    'BENIN' => 'BENIN',
    'BERMUDA' => 'BERMUDAS',
    'BHUTAN' => 'BUTÃO',
    'BOLIVIA' => 'BOLÍVIA',
    'BOSNIA' => 'BÓSNIA',
    'BOTSWANA' => 'BOTSUANA',
    'BOUVET ISLAND' => 'ILHAS BOUVET',
    'BRAZIL' => 'BRASIL',
    'BRITISH ANTARCTICA TERRITORY' => 'TERRITÓRIO DA ANTÁRTIDA BRITÂNICA',
    'BRITISH INDIAN OCEAN TERRITORY' => 'TERRITÓRIO DO OCEANO ÍNDICO BRITÂNICO',
    'BRITISH VIRGIN ISLANDS' => 'ILHAS VIRGENS BRITÂNICAS',
    'BRITISH WEST INDIES' => 'ÍNDIAS ORIENTAIS BRITÂNICAS',
    'BRUNEI' => 'BRUNEI',
    'BULGARIA' => 'BULGÁRIA',
    'BURKINA FASO' => 'BURQUINA FASO',
    'BURUNDI' => 'BURUNDI',
    'CAMBODIA' => 'CAMBODJA',
    'CAMEROON' => 'CAMARÕES',
    'CANADA' => 'CANADÁ',
    'CANAL ZONE' => 'ZONA DO CANAL',
    'CANARY ISLAND' => 'ILHAS CANÁRIAS',
    'CAPE VERDI ISLANDS' => 'ILHAS DE CABO VERDE',
    'CAYMAN ISLANDS' => 'ILHAS CAIMÃO',
    'CHAD' => 'CHADE',
    'CHANNEL ISLAND UK' => 'ILHA DO CANAL',
    'CHILE' => 'CHILE',
    'CHINA' => 'CHINA',
    'CHRISTMAS ISLAND' => 'ILHA DE NATAL',
    'COCOS (KEELING) ISLAND' => 'ILHAS COCOS (KEELING)',
    'COLOMBIA' => 'COLÔMBIA',
    'COMORO ISLANDS' => 'ILHAS COMORO',
    'CONGO' => 'CONGO',
    'CONGO KINSHASA' => 'CONGO QUINXASSA',
    'COOK ISLANDS' => 'ILHAS COOK',
    'COSTA RICA' => 'COSTA RICA',
    'CROATIA' => 'CROÁCIA',
    'CUBA' => 'CUBA',
    'CURACAO' => 'CURAÇAU',
    'CYPRUS' => 'CHIPRE',
    'CZECH REPUBLIC' => 'REPÚBLICA CHECA',
    'DAHOMEY' => 'BENIM',
    'DENMARK' => 'DINAMARCA',
    'DJIBOUTI' => 'DJIBUTI',
    'DOMINICA' => 'DOMINICA',
    'DOMINICAN REPUBLIC' => 'REPÚBLICA DOMINICANA',
    'DUBAI' => 'DUBAI',
    'ECUADOR' => 'EQUADOR',
    'EGYPT' => 'EGIPTO',
    'EL SALVADOR' => 'EL SALVADOR',
    'EQUATORIAL GUINEA' => 'GUINÉ EQUATORIAL',
    'ESTONIA' => 'ESTÓNIA',
    'ETHIOPIA' => 'ETIÓPIA',
    'FAEROE ISLANDS' => 'ILHAS FAROÉ',
    'FALKLAND ISLANDS' => 'ILHAS FALKLAND',
    'FIJI' => 'ILHAS FIJI',
    'FINLAND' => 'FINLÂNDIA',
    'FRANCE' => 'FRANÇA',
    'FRENCH GUIANA' => 'GUIANA FRANCESA',
    'FRENCH POLYNESIA' => 'POLINÉSIA FRANCESA',
    'GABON' => 'GABÃO',
    'GAMBIA' => 'GÂMBIA',
    'GEORGIA' => 'GEÓRGIA',
    'GERMANY' => 'ALEMANHA',
    'GHANA' => 'GANA',
    'GIBRALTAR' => 'GIBRALTAR',
    'GREECE' => 'GRÉCIA',
    'GREENLAND' => 'GRONELÂNDIA',
    'GUADELOUPE' => 'GUADALUPE',
    'GUAM' => 'GUAM',
    'GUATEMALA' => 'GUATEMALA',
    'GUINEA' => 'GUINÉ',
    'GUYANA' => 'GUIANA',
    'HAITI' => 'HAITI',
    'HONDURAS' => 'HONDURAS',
    'HONG KONG' => 'HONG KONG',
    'HUNGARY' => 'HUNGRIA',
    'ICELAND' => 'ISLÂNDIA',
    'IFNI' => 'IFNI',
    'INDIA' => 'ÍNDIA',
    'INDONESIA' => 'INDONÉSIA',
    'IRAN' => 'IRÃO',
    'IRAQ' => 'IRAQUE',
    'IRELAND' => 'IRLANDA',
    'ISRAEL' => 'ISRAEL',
    'ITALY' => 'ITÁLIA',
    'IVORY COAST' => 'COSTA DO MARFIM',
    'JAMAICA' => 'JAMAICA',
    'JAPAN' => 'JAPÃO',
    'JORDAN' => 'JORDÂNIA',
    'KAZAKHSTAN' => 'CAZAQUISTÃO',
    'KENYA' => 'QUÉNIA',
    'KOREA' => 'COREIA',
    'KOREA, SOUTH' => 'COREIA DO SUL',
    'KUWAIT' => 'KUWAIT',
    'KYRGYZSTAN' => 'QUIRGUISTÃO',
    'LAOS' => 'LAOS',
    'LATVIA' => 'LETÓNIA',
    'LEBANON' => 'LÍBANO',
    'LEEWARD ISLANDS' => 'ILHAS LEEWARD',
    'LESOTHO' => 'LESOTO',
    'LIBYA' => 'LÍBIA',
    'LIECHTENSTEIN' => 'LIECHTENSTEIN',
    'LITHUANIA' => 'LITUÂNIA',
    'LUXEMBOURG' => 'LUXEMBURGO',
    'MACAO' => 'MACAU',
    'MACEDONIA' => 'MACEDÓNIA',
    'MADAGASCAR' => 'MADAGÁSCAR',
    'MALAWI' => 'MALÁUI',
    'MALAYSIA' => 'MALÁSIA',
    'MALDIVES' => 'MALDIVAS',
    'MALI' => 'MALI',
    'MALTA' => 'MALTA',
    'MARTINIQUE' => 'MARTINICA',
    'MAURITANIA' => 'MAURITÂNIA',
    'MAURITIUS' => 'ILHAS MAURÍCIAS',
    'MELANESIA' => 'MELANÉSIA',
    'MEXICO' => 'MÉXICO',
    'MOLDOVIA' => 'MOLDÁVIA',
    'MONACO' => 'MÓNACO',
    'MONGOLIA' => 'MONGÓLIA',
    'MOROCCO' => 'MARROCOS',
    'MOZAMBIQUE' => 'MOÇAMBIQUE',
    'MYANAMAR' => 'MYANMAR',
    'NAMIBIA' => 'NAMÍBIA',
    'NEPAL' => 'NEPAL',
    'NETHERLANDS' => 'PAÍSES BAIXOS',
    'NETHERLANDS ANTILLES' => 'ANTILHAS HOLANDESAS',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'ZONA NEUTRA DAS ANTILHAS HOLANDESAS',
    'NEW CALADONIA' => 'NOVA CALEDÓNIA',
    'NEW HEBRIDES' => 'NOVA HÉBRIDES',
    'NEW ZEALAND' => 'NOVA ZELÂNDIA',
    'NICARAGUA' => 'NICARÁGUA',
    'NIGER' => 'NÍGER',
    'NIGERIA' => 'NIGÉRIA',
    'NORFOLK ISLAND' => 'ILHAS NORFOLK',
    'NORWAY' => 'NORUEGA',
    'OMAN' => 'OMÃ',
    'OTHER' => 'Outro',
    'PACIFIC ISLAND' => 'ILHAS DO PACÍFICO',
    'PAKISTAN' => 'PAQUISTÃO',
    'PANAMA' => 'PANAMÁ',
    'PAPUA NEW GUINEA' => 'PAPUA NOVA GUINÉ',
    'PARAGUAY' => 'PARAGUAI',
    'PERU' => 'PERÚ',
    'PHILIPPINES' => 'FILIPINAS',
    'POLAND' => 'POLÓNIA',
    'PORTUGAL' => 'PORTUGAL',
    'PORTUGUESE TIMOR' => 'TIMOR-LESTE',
    'PUERTO RICO' => 'PORTO RICO',
    'QATAR' => 'CATAR',
    'REPUBLIC OF BELARUS' => 'REPÚBLICA DA BIELORÚSSIA',
    'REPUBLIC OF SOUTH AFRICA' => 'REPÚBLICA DA ÁFRICA DO SUL',
    'REUNION' => 'REUNIÃO',
    'ROMANIA' => 'ROMÉNIA',
    'RUSSIA' => 'RÚSSIA',
    'RWANDA' => 'RUANDA',
    'RYUKYU ISLANDS' => 'ILHAS RYUKYU',
    'SABAH' => 'SABÁ',
    'SAN MARINO' => 'SÃO MARINHO',
    'SAUDI ARABIA' => 'ARÁBIA SAUDITA',
    'SENEGAL' => 'SENEGAL',
    'SERBIA' => 'SÉRVIA',
    'SEYCHELLES' => 'SEICHELES',
    'SIERRA LEONE' => 'SERRA LEOA',
    'SINGAPORE' => 'SINGAPURA',
    'SLOVAKIA' => 'ESLOVÁQUIA',
    'SLOVENIA' => 'ESLOVÉNIA',
    'SOMALILIAND' => 'SOMÁLIA',
    'SOUTH AFRICA' => 'ÁFRICA DO SUL',
    'SOUTH YEMEN' => 'IÉMEN DO SUL',
    'SPAIN' => 'ESPANHA',
    'SPANISH SAHARA' => 'SAHARA ESPANHOL',
    'SRI LANKA' => 'SRI LANCA',
    'ST. KITTS AND NEVIS' => 'SÃO CRISTÓVÃO E NEVES',
    'ST. LUCIA' => 'SANTA LÚCIA',
    'SUDAN' => 'SUDÃO',
    'SURINAM' => 'SURINAME',
    'SW AFRICA' => 'ÁFRICA SUDOESTE',
    'SWAZILAND' => 'SUAZILÂNDIA',
    'SWEDEN' => 'SUÉCIA',
    'SWITZERLAND' => 'SUÍÇA',
    'SYRIA' => 'SÍRIA',
    'TAIWAN' => 'FORMOSA',
    'TAJIKISTAN' => 'TAJIQUISTÃO',
    'TANZANIA' => 'TANZÂNIA',
    'THAILAND' => 'TAILÂNDIA',
    'TONGA' => 'TONGA',
    'TRINIDAD' => 'TRINDADE',
    'TUNISIA' => 'TUNÍSIA',
    'TURKEY' => 'TURQUIA',
    'UGANDA' => 'UGANDA',
    'UKRAINE' => 'UCRÂNIA',
    'UNITED ARAB EMIRATES' => 'EMIRADOS ÁRABES UNIDOS',
    'UNITED KINGDOM' => 'REINO UNIDO',
    'URUGUAY' => 'URUGUAI',
    'US PACIFIC ISLAND' => 'ILHA DO PACÍFICO AMERICANO',
    'US VIRGIN ISLANDS' => 'ILHAS VIRGENS AMERICANAS',
    'USA' => 'EUA',
    'UZBEKISTAN' => 'UZBEQUISTÃO',
    'VANUATU' => 'VANUATU',
    'VATICAN CITY' => 'CIDADE DO VATICANO',
    'VENEZUELA' => 'VENEZUELA',
    'VIETNAM' => 'VIETNAME',
    'WAKE ISLAND' => 'ILHAS WAKE',
    'WEST INDIES' => 'ÍNDIAS ORIENTAIS',
    'WESTERN SAHARA' => 'SAHARA ORIENTAL',
    'YEMEN' => 'IÉMEN',
    'ZAIRE' => 'ZAIRE',
    'ZAMBIA' => 'ZÂMBIA',
    'ZIMBABWE' => 'ZIMBABUÉ',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'BIG-5 (Taiwan and Hong Kong) ',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS Cyrillic) ',
    'CP1252' => 'CP1252 (MS Western European & US) ',
    'EUC-CN' => 'EUC-CN (Simplified Chinese GB2312) ',
    'EUC-JP' => 'EUC-JP (Unix Japanese) ',
    'EUC-KR' => 'EUC-KR (Korean) ',
    'EUC-TW' => 'EUC-TW (Taiwanese) ',
    'ISO-2022-JP' => 'ISO-2022-JP (Japanese) ',
    'ISO-2022-KR' => 'ISO-2022-KR (coreano)',
    'ISO-8859-1' => 'ISO-8859-1 (Western European and US) ',
    'ISO-8859-2' => 'ISO-8859-2 (Central and Eastern European) ',
    'ISO-8859-3' => 'ISO-8859-3 (Latin 3) ',
    'ISO-8859-4' => 'ISO-8859-4 (Latin 4) ',
    'ISO-8859-5' => 'ISO-8859-5 (Cyrillic) ',
    'ISO-8859-6' => 'ISO-8859-6 (Arabic) ',
    'ISO-8859-7' => 'ISO-8859-7 (Greek) ',
    'ISO-8859-8' => 'ISO-8859-8 (Hebrew) ',
    'ISO-8859-9' => 'ISO-8859-9 (Latin 5) ',
    'ISO-8859-10' => 'ISO-8859-10 (Latin 6) ',
    'ISO-8859-13' => 'ISO-8859-13 (Latin 7) ',
    'ISO-8859-14' => 'ISO-8859-14 (Latin 8) ',
    'ISO-8859-15' => 'ISO-8859-15 (Latin 9) ',
    'KOI8-R' => 'KOI8-R (Cyrillic Russian) ',
    'KOI8-U' => 'KOI8-U (Cyrillic Ukranian) ',
    'SJIS' => 'SJIS (MS Japanese) ',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'África/Argel',
    'Africa/Luanda' => 'África/Luanda',
    'Africa/Porto-Novo' => 'África/Porto-Novo',
    'Africa/Gaborone' => 'África/Gaborone ',
    'Africa/Ouagadougou' => 'África/Ouagadougou',
    'Africa/Bujumbura' => 'África/Bujumbura',
    'Africa/Douala' => 'África/Douala',
    'Atlantic/Cape_Verde' => 'Atlântico/Cabo Verde',
    'Africa/Bangui' => 'África/Bangui',
    'Africa/Ndjamena' => 'África/Ndjamena',
    'Indian/Comoro' => 'Índico/Comores',
    'Africa/Kinshasa' => 'África/Kinshasa',
    'Africa/Lubumbashi' => 'África/Lubumbashi',
    'Africa/Brazzaville' => 'África/Brazzaville',
    'Africa/Abidjan' => 'África/Abidjan',
    'Africa/Djibouti' => 'África/Djibouti',
    'Africa/Cairo' => 'África/Cairo',
    'Africa/Malabo' => 'África/Malabo',
    'Africa/Asmera' => 'África/Asmera',
    'Africa/Addis_Ababa' => 'África/Adis Abeba',
    'Africa/Libreville' => 'África/Libreville',
    'Africa/Banjul' => 'África/Banjul',
    'Africa/Accra' => 'África/Accra',
    'Africa/Conakry' => 'África/Conakry',
    'Africa/Bissau' => 'África/Bissau',
    'Africa/Nairobi' => 'África/Nairobi',
    'Africa/Maseru' => 'África/Maseru',
    'Africa/Monrovia' => 'África/Monrovia',
    'Africa/Tripoli' => 'África/Tripoli',
    'Indian/Antananarivo' => 'Índico/Antananarivo',
    'Africa/Blantyre' => 'África/Blantyre',
    'Africa/Bamako' => 'África/Bamako',
    'Africa/Nouakchott' => 'África/Nouakchott',
    'Indian/Mauritius' => 'Índico/Maurícia',
    'Indian/Mayotte' => 'Índico/Maiote',
    'Africa/Casablanca' => 'África/Casablanca ',
    'Africa/El_Aaiun' => 'África/El Aaiun',
    'Africa/Maputo' => 'África/Maputo',
    'Africa/Windhoek' => 'África/Windhoek',
    'Africa/Niamey' => 'África/Niamey ',
    'Africa/Lagos' => 'África/Lagos ',
    'Indian/Reunion' => 'Índico/Reunião',
    'Africa/Kigali' => 'África/Kigali ',
    'Atlantic/St_Helena' => 'Atlântico/St.ª Helena',
    'Africa/Sao_Tome' => 'África/São Tomé',
    'Africa/Dakar' => 'África/Dakar',
    'Indian/Mahe' => 'Índico/Mahé',
    'Africa/Freetown' => 'África/Freetown',
    'Africa/Mogadishu' => 'África/Mogadishu ',
    'Africa/Johannesburg' => 'África/Johannesburg ',
    'Africa/Khartoum' => 'África/Khartoum ',
    'Africa/Mbabane' => 'África/Mbabane ',
    'Africa/Dar_es_Salaam' => 'África/Dar es Salaam',
    'Africa/Lome' => 'África/Lome ',
    'Africa/Tunis' => 'África/Tunis ',
    'Africa/Kampala' => 'África/Kampala ',
    'Africa/Lusaka' => 'África/Lusaka ',
    'Africa/Harare' => 'África/Harare ',
    'Antarctica/Casey' => 'Antártica/Casey ',
    'Antarctica/Davis' => 'Antártica/Davis ',
    'Antarctica/Mawson' => 'Antártica/Mawson ',
    'Indian/Kerguelen' => 'Índico/Kerguelen',
    'Antarctica/DumontDUrville' => 'Antártica/Dumont-d\'Urville',
    'Antarctica/Syowa' => 'Antártica/Syowa ',
    'Antarctica/Vostok' => 'Antártica/Vostok',
    'Antarctica/Rothera' => 'Antártica/Rothera ',
    'Antarctica/Palmer' => 'Antártica/Palmer ',
    'Antarctica/McMurdo' => 'Antártica/McMurdo ',
    'Asia/Kabul' => 'Ásia/Kabul ',
    'Asia/Yerevan' => 'Ásia/Yerevan ',
    'Asia/Baku' => 'Ásia/Baku ',
    'Asia/Bahrain' => 'Ásia/Bahrain ',
    'Asia/Dhaka' => 'Ásia/Dhaka ',
    'Asia/Thimphu' => 'Ásia/Thimphu ',
    'Indian/Chagos' => 'Índico/Chagos',
    'Asia/Brunei' => 'Ásia/Brunei ',
    'Asia/Rangoon' => 'Ásia/Rangoon ',
    'Asia/Phnom_Penh' => 'Ásia/Phnom Penh',
    'Asia/Beijing' => 'Ásia/Pequim',
    'Asia/Harbin' => 'Ásia/Harbin ',
    'Asia/Shanghai' => 'Ásia/Shanghai ',
    'Asia/Chongqing' => 'Ásia/Chongqing ',
    'Asia/Urumqi' => 'Ásia/Urumqi ',
    'Asia/Kashgar' => 'Ásia/Kashgar ',
    'Asia/Hong_Kong' => 'Ásia/Hong Kong ',
    'Asia/Taipei' => 'Ásia/Taipei ',
    'Asia/Macau' => 'Ásia/Macau ',
    'Asia/Nicosia' => 'Ásia/Nicósia',
    'Asia/Tbilisi' => 'Ásia/Tbilisi ',
    'Asia/Dili' => 'Ásia/Dili ',
    'Asia/Calcutta' => 'Ásia/Calcutá',
    'Asia/Jakarta' => 'Ásia/Jakarta ',
    'Asia/Pontianak' => 'Ásia/Pontianak ',
    'Asia/Makassar' => 'Ásia/Makassar ',
    'Asia/Jayapura' => 'Ásia/Jayapura ',
    'Asia/Tehran' => 'Ásia/Tehran ',
    'Asia/Baghdad' => 'Ásia/Baghdad ',
    'Asia/Jerusalem' => 'Ásia/Jerusalem ',
    'Asia/Tokyo' => 'Ásia/Tóquio',
    'Asia/Amman' => 'Ásia/Amman ',
    'Asia/Almaty' => 'Ásia/Almaty ',
    'Asia/Qyzylorda' => 'Ásia/Qyzylorda ',
    'Asia/Aqtobe' => 'Ásia/Aqtobe ',
    'Asia/Aqtau' => 'Ásia/Aqtau ',
    'Asia/Oral' => 'Ásia/Oral ',
    'Asia/Bishkek' => 'Ásia/Bishkek ',
    'Asia/Seoul' => 'Ásia/Seul',
    'Asia/Pyongyang' => 'Ásia/Pyongyang ',
    'Asia/Kuwait' => 'Ásia/Kuwait ',
    'Asia/Vientiane' => 'Ásia/Vientiane ',
    'Asia/Beirut' => 'Ásia/Beirute',
    'Asia/Kuala_Lumpur' => 'Ásia/Kuala Lumpur',
    'Asia/Kuching' => 'Ásia/Kuching ',
    'Indian/Maldives' => 'Índico/Maldivas',
    'Asia/Hovd' => 'Ásia/Hovd ',
    'Asia/Ulaanbaatar' => 'Ásia/Ulaanbaatar ',
    'Asia/Choibalsan' => 'Ásia/Choibalsan ',
    'Asia/Katmandu' => 'Ásia/Katmandu ',
    'Asia/Muscat' => 'Ásia/Muscat ',
    'Asia/Karachi' => 'Ásia/Karachi',
    'Asia/Gaza' => 'Ásia/Gaza',
    'Asia/Manila' => 'Ásia/Manila',
    'Asia/Qatar' => 'Ásia/Catar',
    'Asia/Riyadh' => 'Ásia/Riyadh ',
    'Asia/Singapore' => 'Ásia/Singapura',
    'Asia/Colombo' => 'Ásia/Colombo',
    'Asia/Damascus' => 'Ásia/Damasco',
    'Asia/Dushanbe' => 'Ásia/Dushanbe ',
    'Asia/Bangkok' => 'Ásia/Bangkok ',
    'Asia/Ashgabat' => 'Ásia/Ashgabat ',
    'Asia/Dubai' => 'Ásia/Dubai',
    'Asia/Samarkand' => 'Ásia/Samarkand ',
    'Asia/Tashkent' => 'Ásia/Tashkent ',
    'Asia/Saigon' => 'Ásia/Saigão',
    'Asia/Aden' => 'Ásia/Aden ',
    'Australia/Darwin' => 'Austrália/Darwin ',
    'Australia/Perth' => 'Austrália/Perth ',
    'Australia/Brisbane' => 'Austrália/Brisbane ',
    'Australia/Lindeman' => 'Austrália/Lindeman ',
    'Australia/Adelaide' => 'Austrália/Adelaide ',
    'Australia/Hobart' => 'Austrália/Hobart ',
    'Australia/Currie' => 'Austrália/Currie ',
    'Australia/Melbourne' => 'Austrália/Melbourne ',
    'Australia/Sydney' => 'Austrália/Sydney ',
    'Australia/Broken_Hill' => 'Austrália/Broken Hill',
    'Indian/Christmas' => 'Índico/Natal',
    'Pacific/Rarotonga' => 'Pacífico/Rarotonga',
    'Indian/Cocos' => 'Índico/Cocos',
    'Pacific/Fiji' => 'Pacífico/Fiji',
    'Pacific/Gambier' => 'Pacífico/Gambier',
    'Pacific/Marquesas' => 'Pacífico/Marquesas',
    'Pacific/Tahiti' => 'Pacífico/Taiti',
    'Pacific/Guam' => 'Pacífico/Guame',
    'Pacific/Tarawa' => 'Pacífico/Taraua',
    'Pacific/Enderbury' => 'Pacífico/Enderbury',
    'Pacific/Kiritimati' => 'Pacífico/Kiritimati',
    'Pacific/Saipan' => 'Pacífico/Saipã',
    'Pacific/Majuro' => 'Pacífico/Majuro',
    'Pacific/Kwajalein' => 'Pacífico/Kwajalein',
    'Pacific/Truk' => 'Pacífico/Truk',
    'Pacific/Pohnpei' => 'Pacífico/Pohnpei',
    'Pacific/Kosrae' => 'Pacífico/Kosrae',
    'Pacific/Nauru' => 'Pacífico/Nauru',
    'Pacific/Noumea' => 'Pacífico/Numeá',
    'Pacific/Auckland' => 'Pacífico/Auckland',
    'Pacific/Chatham' => 'Pacífico/Chatham',
    'Pacific/Niue' => 'Pacífico/Niuê',
    'Pacific/Norfolk' => 'Pacífico/Norfolk',
    'Pacific/Palau' => 'Pacífico/Palau',
    'Pacific/Port_Moresby' => 'Pacífico/Porto Moresby',
    'Pacific/Pitcairn' => 'Pacífico/Pitcairn',
    'Pacific/Pago_Pago' => 'Pacífico/Pago Pago',
    'Pacific/Apia' => 'Pacífico/Apia',
    'Pacific/Guadalcanal' => 'Pacífico/Guadalcanal',
    'Pacific/Fakaofo' => 'Pacífico/Fakaofo',
    'Pacific/Tongatapu' => 'Pacífico/Tongatapu',
    'Pacific/Funafuti' => 'Pacífico/Funafuti',
    'Pacific/Johnston' => 'Pacífico/Johnston',
    'Pacific/Midway' => 'Pacífico/Midway',
    'Pacific/Wake' => 'Pacífico/Wake',
    'Pacific/Efate' => 'Pacífico/Éfaté',
    'Pacific/Wallis' => 'Pacífico/Wallis',
    'Europe/London' => 'Europa/Londres',
    'Europe/Dublin' => 'Europa/Dublin',
    'WET' => 'WET ',
    'CET' => 'CET ',
    'MET' => 'MET ',
    'EET' => 'EET ',
    'Europe/Tirane' => 'Europa/Tirana',
    'Europe/Andorra' => 'Europa/Andorra',
    'Europe/Vienna' => 'Europa/Viena',
    'Europe/Minsk' => 'Europa/Minsk',
    'Europe/Brussels' => 'Europa/Bruxelas',
    'Europe/Sofia' => 'Europa/Sófia',
    'Europe/Prague' => 'Europa/Praga',
    'Europe/Copenhagen' => 'Europa/Copenhaga',
    'Atlantic/Faeroe' => 'Atlântico/Faroé ',
    'America/Danmarkshavn' => 'América/Danmarkshavn',
    'America/Scoresbysund' => 'América/Scoresbysund',
    'America/Godthab' => 'América/Godthab',
    'America/Thule' => 'América/Thule',
    'Europe/Tallinn' => 'Europa/Taline',
    'Europe/Helsinki' => 'Europa/Helsínquia',
    'Europe/Paris' => 'Europa/Paris',
    'Europe/Berlin' => 'Europa/Berlim',
    'Europe/Gibraltar' => 'Europa/Gibraltar',
    'Europe/Athens' => 'Europa/Atenas',
    'Europe/Budapest' => 'Europa/Budapeste',
    'Atlantic/Reykjavik' => 'Atlântico/Reykjavik ',
    'Europe/Rome' => 'Europa/Roma',
    'Europe/Riga' => 'Europa/Riga',
    'Europe/Vaduz' => 'Europa/Vaduz',
    'Europe/Vilnius' => 'Europa/Vílnius',
    'Europe/Luxembourg' => 'Europa/Luxemburgo',
    'Europe/Malta' => 'Europa/Malta',
    'Europe/Chisinau' => 'Europa/Chisinau',
    'Europe/Monaco' => 'Europa/Mónaco',
    'Europe/Amsterdam' => 'Europa/Amesterdão',
    'Europe/Oslo' => 'Europa/Oslo',
    'Europe/Warsaw' => 'Europa/Varsóvia',
    'Europe/Lisbon' => 'Europa/Lisboa',
    'Atlantic/Azores' => 'Atlântico/Açores ',
    'Atlantic/Madeira' => 'Atlântico/Madeira ',
    'Europe/Bucharest' => 'Europa/Bucareste',
    'Europe/Kaliningrad' => 'Europa/Calininegrado',
    'Europe/Moscow' => 'Europa/Moscovo',
    'Europe/Samara' => 'Europa/Samara',
    'Asia/Yekaterinburg' => 'Ásia/Yekaterinburg ',
    'Asia/Omsk' => 'Ásia/Omsk ',
    'Asia/Novosibirsk' => 'Ásia/Novosibirsk ',
    'Asia/Krasnoyarsk' => 'Ásia/Krasnoyarsk ',
    'Asia/Irkutsk' => 'Ásia/Irkutsk ',
    'Asia/Yakutsk' => 'Ásia/Yakutsk ',
    'Asia/Vladivostok' => 'Ásia/Vladivostok',
    'Asia/Sakhalin' => 'Ásia/Sakhalin ',
    'Asia/Magadan' => 'Ásia/Magadan ',
    'Asia/Kamchatka' => 'Ásia/Kamchatka ',
    'Asia/Anadyr' => 'Ásia/Anadyr ',
    'Europe/Belgrade' => 'Europa/Belgrado',
    'Europe/Madrid' => 'Europa/Madrid',
    'Africa/Ceuta' => 'África/Ceuta ',
    'Atlantic/Canary' => 'Atlântico/Canárias',
    'Europe/Stockholm' => 'Europa/Estocolmo',
    'Europe/Zurich' => 'Europa/Zurique',
    'Europe/Istanbul' => 'Europa/Istambul',
    'Europe/Kiev' => 'Europa/Kiev',
    'Europe/Uzhgorod' => 'Europa/Uzhgorod',
    'Europe/Zaporozhye' => 'Europa/Zaporozhye',
    'Europe/Simferopol' => 'Europa/Simferopol',
    'America/New_York' => 'América/Nova York',
    'America/Chicago' => 'América/Chicago',
    'America/North_Dakota/Center' => 'América/Dacota do Norte/Centro',
    'America/Denver' => 'América/Denver',
    'America/Los_Angeles' => 'América/Los Angeles',
    'America/Juneau' => 'América/Juneau',
    'America/Yakutat' => 'América/Yakutat',
    'America/Anchorage' => 'América/Anchorage',
    'America/Nome' => 'América/Nome',
    'America/Adak' => 'América/Adak',
    'Pacific/Honolulu' => 'Pacífico/Honolulu',
    'America/Phoenix' => 'América/Phoenix',
    'America/Boise' => 'América/Boise',
    'America/Indiana/Indianapolis' => 'América/Indiana/Indianápolis',
    'America/Indiana/Marengo' => 'América/Indiana/Marengo',
    'America/Indiana/Knox' => 'América/Indiana/Knox',
    'America/Indiana/Vevay' => 'América/Indiana/Vevay',
    'America/Kentucky/Louisville' => 'América/Kentucky/Louisville',
    'America/Kentucky/Monticello' => 'América/Kentucky/Monticello',
    'America/Detroit' => 'América/Detroit',
    'America/Menominee' => 'América/Menominee',
    'America/St_Johns' => 'América/St. Johns',
    'America/Goose_Bay' => 'América/Goose Bay',
    'America/Halifax' => 'América/Halifax',
    'America/Glace_Bay' => 'América/Glace Bay',
    'America/Montreal' => 'América/Montreal',
    'America/Toronto' => 'América/Toronto',
    'America/Thunder_Bay' => 'América/Thunder Bay',
    'America/Nipigon' => 'América/Nipigon',
    'America/Rainy_River' => 'América/Rainy River',
    'America/Winnipeg' => 'América/Winnipeg',
    'America/Regina' => 'América/Regina',
    'America/Swift_Current' => 'América/Swift Current',
    'America/Edmonton' => 'América/Edmonton',
    'America/Vancouver' => 'América/Vancouver',
    'America/Dawson_Creek' => 'América/Dawson Creek',
    'America/Pangnirtung' => 'América/Pangnirtung',
    'America/Iqaluit' => 'América/Iqaluit',
    'America/Coral_Harbour' => 'América/Coral Harbour',
    'America/Rankin_Inlet' => 'América/Rankin Inlet',
    'America/Cambridge_Bay' => 'América/Cambridge Bay',
    'America/Yellowknife' => 'América/Yellowknife',
    'America/Inuvik' => 'América/Inuvik',
    'America/Whitehorse' => 'América/Whitehorse',
    'America/Dawson' => 'América/Dawson',
    'America/Cancun' => 'América/Cancun',
    'America/Merida' => 'América/Merida',
    'America/Monterrey' => 'América/Monterrey',
    'America/Mexico_City' => 'América/Cidade do México',
    'America/Chihuahua' => 'América/Chihuahua',
    'America/Hermosillo' => 'América/Hermosillo',
    'America/Mazatlan' => 'América/Mazatlan',
    'America/Tijuana' => 'América/Tijuana',
    'America/Anguilla' => 'América/Anguilla',
    'America/Antigua' => 'América/Antígua',
    'America/Nassau' => 'América/Nassau',
    'America/Barbados' => 'América/Barbados',
    'America/Belize' => 'América/Belize',
    'Atlantic/Bermuda' => 'Atlântico/Bermuda ',
    'America/Cayman' => 'América/Caimão',
    'America/Costa_Rica' => 'América/Costa Rica',
    'America/Havana' => 'América/Havana',
    'America/Dominica' => 'América/Dominica',
    'America/Santo_Domingo' => 'América/Santo Domingo',
    'America/El_Salvador' => 'América/El Salvador',
    'America/Grenada' => 'América/Grenada',
    'America/Guadeloupe' => 'América/Guadalupe',
    'America/Guatemala' => 'América/Guatemala',
    'America/Port-au-Prince' => 'América/Porto do Príncipe',
    'America/Tegucigalpa' => 'América/Tegucigalpa',
    'America/Jamaica' => 'América/Jamaica',
    'America/Martinique' => 'América/Martinica',
    'America/Montserrat' => 'América/Montserrat',
    'America/Managua' => 'América/Manágua',
    'America/Panama' => 'América/Panamá',
    'America/Puerto_Rico' => 'América/Porto Rico',
    'America/St_Kitts' => 'América/São Cristóvão',
    'America/St_Lucia' => 'América/Santa Lúcia',
    'America/Miquelon' => 'América/Miquelão',
    'America/St_Vincent' => 'América/São Vicente',
    'America/Grand_Turk' => 'América/Grand Turk',
    'America/Tortola' => 'América/Tortola',
    'America/St_Thomas' => 'América/Saint Thomas',
    'America/Argentina/Buenos_Aires' => 'América/Argentina/Buenos Aires',
    'America/Argentina/Cordoba' => 'América/Argentina/Córdoba',
    'America/Argentina/Tucuman' => 'América/Argentina/Tucuman',
    'America/Argentina/La_Rioja' => 'América/Argentina/La Rioja',
    'America/Argentina/San_Juan' => 'América/Argentina/San Juan',
    'America/Argentina/Jujuy' => 'América/Argentina/Jujuy',
    'America/Argentina/Catamarca' => 'América/Argentina/Catamarca',
    'America/Argentina/Mendoza' => 'América/Argentina/Mendoza',
    'America/Argentina/Rio_Gallegos' => 'América/Argentina/Rio Gallegos',
    'America/Argentina/Ushuaia' => 'América/Argentina/Ushuaia',
    'America/Aruba' => 'América/Aruba',
    'America/La_Paz' => 'América/La Paz',
    'America/Noronha' => 'América/Noronha',
    'America/Belem' => 'América/Belém',
    'America/Fortaleza' => 'América/Fortaleza',
    'America/Recife' => 'América/Recife',
    'America/Araguaina' => 'América/Araguaina',
    'America/Maceio' => 'América/Maceió',
    'America/Bahia' => 'América/Bahia',
    'America/Sao_Paulo' => 'América/São Paulo',
    'America/Campo_Grande' => 'América/Campo Grande',
    'America/Cuiaba' => 'América/Cuiaba',
    'America/Porto_Velho' => 'América/Porto Velho',
    'America/Boa_Vista' => 'América/Boa Vista',
    'America/Manaus' => 'América/Manaus',
    'America/Eirunepe' => 'América/Eirunepe',
    'America/Rio_Branco' => 'América/Rio Branco',
    'America/Santiago' => 'América/Santiago',
    'Pacific/Easter' => 'Pacífico/Páscoa',
    'America/Bogota' => 'América/Bogotá',
    'America/Curacao' => 'América/Curaçau',
    'America/Guayaquil' => 'América/Guayaquil',
    'Pacific/Galapagos' => 'Pacífico/Galápagos',
    'Atlantic/Stanley' => 'Atlântico/Stanley ',
    'America/Cayenne' => 'América/Cayenne',
    'America/Guyana' => 'América/Guiana',
    'America/Asuncion' => 'América/Assunção',
    'America/Lima' => 'América/Lima',
    'Atlantic/South_Georgia' => 'Atlântico/Geórgia do Sul',
    'America/Paramaribo' => 'América/Paramaribo',
    'America/Port_of_Spain' => 'América/Porto de Espanha',
    'America/Montevideo' => 'América/Montevideo',
    'America/Caracas' => 'América/Caracas',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'GoToMeeting',
    'IBMSmartCloud' => 'IBM SmartCloud',
    'Google' => 'Google',
    'Box' => 'Box.net',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Contactos do Google',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Drive',
);
$app_list_strings['token_status'] = array(
    1 => 'Pedido',
    2 => 'Acesso',
    3 => 'Inválido',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Campanha',
    'email' => 'Email',
    'event' => 'Evento',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Campanha',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Campanha',
    'email' => 'Email',
    'event' => 'Evento',
    'system' => 'Sistema',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Base de conhecimento';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'Conhecimentos - Categorias';
$app_list_strings['aok_status_list']['Draft'] = 'Rascunho';
$app_list_strings['aok_status_list']['Expired'] = 'Expirado';
$app_list_strings['aok_status_list']['In_Review'] = 'Em análise';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Privado';
$app_list_strings['aok_status_list']['published_public'] = 'Público';

$app_list_strings['moduleList']['FP_events'] = 'Eventos';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Locais';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Convidado';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Não convidado';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Participou';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Não participou';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Aceite';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Recusada';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Sem resposta';

$app_strings['LBL_STATUS_EVENT'] = 'Situação do convite';
$app_strings['LBL_ACCEPT_STATUS'] = 'Situação da aceitação';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Selecionar esta página';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Selecionar tudo';
$app_strings['LBL_LISTVIEW_NONE'] = 'Desmarcar tudo';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Eventos de ocorrências';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Atualizações da ocorrência';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '========= Por favor, responda acima desta linha =========';

//aop
$app_list_strings['case_state_default_key'] = 'Abrir';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Abrir',
        'Closed' => 'Encerrado',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'Novo',
        'Open_Assigned' => 'Atribuído',
        'Closed_Closed' => 'Encerrado',
        'Open_Pending Input' => 'Aguarda resposta',
        'Closed_Rejected' => 'Rejeitado',
        'Closed_Duplicate' => 'Duplicado',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Utilizador individual',
        'Account' => 'Utilizador de Conta',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'Predefinição do sistema',
    'singleUser' => 'Utilizador individual',
    'roundRobin' => 'Atribuição rotativa Robin',
    'leastBusy' => 'Menor ocupação',
    'random' => 'Aleatório',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Relatórios';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Condições do relatório';
$app_list_strings['moduleList']['AOR_Charts'] = 'Gráficos de relatório';
$app_list_strings['moduleList']['AOR_Fields'] = 'Campos do relatório';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Relatórios agendados';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Igual a';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Diferente de';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Maior que';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Menor que';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Maior ou igual a';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Menor ou igual a';
$app_list_strings['aor_operator_list']['Contains'] = 'Contém';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Começa por';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Termina com';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'A-m-d';
$app_list_strings['aor_format_options']['m-d-Y'] = 'm-d-A';
$app_list_strings['aor_format_options']['d-m-Y'] = 'd-m-A';
$app_list_strings['aor_format_options']['Y/m/d'] = 'A/m/d';
$app_list_strings['aor_format_options']['m/d/Y'] = 'm/d/A';
$app_list_strings['aor_format_options']['d/m/Y'] = 'd/m/A';
$app_list_strings['aor_format_options']['Y.m.d'] = 'A.m.d';
$app_list_strings['aor_format_options']['m.d.Y'] = 'm.d.A';
$app_list_strings['aor_format_options']['d.m.Y'] = 'd.m.A';
$app_list_strings['aor_format_options']['Ymd'] = 'Amd';
$app_list_strings['aor_format_options']['Y-m'] = 'A-m';
$app_list_strings['aor_format_options']['Y'] = 'A';
$app_list_strings['aor_condition_operator_list']['And'] = 'E';
$app_list_strings['aor_condition_operator_list']['OR'] = 'OU';
$app_list_strings['aor_condition_type_list']['Value'] = 'Valor';
$app_list_strings['aor_condition_type_list']['Field'] = 'Campo';
$app_list_strings['aor_condition_type_list']['Date'] = 'Data';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Um de';
$app_list_strings['aor_condition_type_list']['Period'] = 'Período';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Utilizador atual';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Minutos';
$app_list_strings['aor_date_type_list']['hour'] = 'Horas';
$app_list_strings['aor_date_type_list']['day'] = 'Dias';
$app_list_strings['aor_date_type_list']['week'] = 'Semanas';
$app_list_strings['aor_date_type_list']['month'] = 'Meses';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Horário de trabalho';
$app_list_strings['aor_date_options']['now'] = 'Agora';
$app_list_strings['aor_date_options']['field'] = 'Este campo';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Ascendente';
$app_list_strings['aor_sort_operator']['DESC'] = 'Descendente';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Contagem';
$app_list_strings['aor_function_list']['MIN'] = 'Mínimo';
$app_list_strings['aor_function_list']['MAX'] = 'Máximo';
$app_list_strings['aor_function_list']['SUM'] = 'Soma';
$app_list_strings['aor_function_list']['AVG'] = 'Média';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Quantidade';
$app_list_strings['aor_total_options']['SUM'] = 'Soma';
$app_list_strings['aor_total_options']['AVG'] = 'Média';
$app_list_strings['aor_chart_types']['bar'] = 'Gráfico de barras';
$app_list_strings['aor_chart_types']['line'] = 'Gráfico de linhas';
$app_list_strings['aor_chart_types']['pie'] = 'Gráfico de pizza';
$app_list_strings['aor_chart_types']['radar'] = 'Gráfico de radar';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Colunas empilhadas';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Colunas agrupadas';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Mensal';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Semanal';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Diariamente';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Ativo';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Inactivo';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Utilizador';
$app_list_strings['aor_email_type_list']['Users'] = 'Utilizadores';
$app_list_strings['aor_assign_options']['all'] = 'Todos os utilizadores';
$app_list_strings['aor_assign_options']['role'] = 'Todos os utilizadores na função';
$app_list_strings['aor_assign_options']['security_group'] = 'Todos os utilizadores no grupo de segurança';
$app_list_strings['date_time_period_list']['today'] = 'Hoje';
$app_list_strings['date_time_period_list']['yesterday'] = 'Ontem';
$app_list_strings['date_time_period_list']['this_week'] = 'Esta semana';
$app_list_strings['date_time_period_list']['last_week'] = 'Última semana';
$app_list_strings['date_time_period_list']['last_month'] = 'Mês passado';
$app_list_strings['date_time_period_list']['this_month'] = 'Este mês';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Este semestre';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Último semestre';
$app_list_strings['date_time_period_list']['this_year'] = 'Este ano';
$app_list_strings['date_time_period_list']['last_year'] = 'No ano passado';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'no';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'em';
$app_strings['LBL_CRON_AT'] = 'em';
$app_strings['LBL_CRON_RAW'] = 'Avançado';
$app_strings['LBL_CRON_MIN'] = 'Min.';
$app_strings['LBL_CRON_HOUR'] = 'Hora';
$app_strings['LBL_CRON_DAY'] = 'Dia';
$app_strings['LBL_CRON_MONTH'] = 'Mês';
$app_strings['LBL_CRON_DOW'] = 'DIA';
$app_strings['LBL_CRON_DAILY'] = 'Diariamente';
$app_strings['LBL_CRON_WEEKLY'] = 'Semanal';
$app_strings['LBL_CRON_MONTHLY'] = 'Mensal';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Contratos';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Faturas';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF — Modelos';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Produtos — Categorias';
$app_list_strings['moduleList']['AOS_Products'] = 'Produtos';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Itens de linha';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Grupos de itens de linha';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Propostas';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Analista';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Concorrente';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Cliente';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Integrador';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Investidor';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Parceiro';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Imprensa';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Cliente potencial';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'Revendedor';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'Outro';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Rascunho';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Negociação';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Entregue';
$app_list_strings['quote_stage_dom']['On Hold'] = 'Suspenso';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Confirmado';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Aceite e fechada';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Perdida e fechada';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Parada e fechada';
$app_list_strings['quote_term_dom']['Net 15'] = '15 dias sem desconto';
$app_list_strings['quote_term_dom']['Net 30'] = '30 dias sem desconto';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Aprovado';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Não aprovado';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '6%';
$app_list_strings['vat_list']['17.5'] = '13%';
$app_list_strings['vat_list']['20.0'] = '23%';
$app_list_strings['discount_list']['Percentage'] = 'por cento';
$app_list_strings['discount_list']['Amount'] = 'Qtd.';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Analista';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Concorrente';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Cliente';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Integrador';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Investidor';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Parceiro';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Imprensa';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Cliente potencial';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'Revendedor';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'Outro';
$app_list_strings['invoice_status_dom']['Paid'] = 'Liquidado';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Por liquidar';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Cancelado';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Não faturado';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Faturado';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'Portáteis';
$app_list_strings['product_category_dom']['Desktops'] = 'Comp. Secretária';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Bens';
$app_list_strings['product_type_dom']['Service'] = 'Serviço';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Propostas';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Faturas';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Contratos';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Propostas';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Faturas';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Contratos';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Contas';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Contactos';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Pistas';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Não iniciado';
$app_list_strings['contract_status_list']['In Progress'] = 'Em andamento';
$app_list_strings['contract_status_list']['Signed'] = 'Assinado';
$app_list_strings['contract_type_list']['Type'] = 'Tipo';
$app_strings['LBL_PRINT_AS_PDF'] = 'Imprimir como PDF';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Por favor, selecione um modelo';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Não foi possível gerar o documento PDF. Consulte os registos para mais informações.';
$app_strings['LBL_NO_TEMPLATE'] = 'ERRO\nNão foram encontrados modelos. Por favor, vá ao módulo de modelos PDF e crie um';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Fluxo de trabalho';
$app_list_strings['moduleList']['AOW_Conditions'] = 'Condições do fluxo de trabalho';
$app_list_strings['moduleList']['AOW_Processed'] = 'Auditar processo';
$app_list_strings['moduleList']['AOW_Actions'] = 'Ações do fluxo de trabalho';
$app_list_strings['aow_status_list']['Active'] = 'Ativo';
$app_list_strings['aow_status_list']['Inactive'] = 'Inactivo';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Igual a';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'Diferente de';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Maior que';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Menor que';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Maior ou igual a';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Menor ou igual a';
$app_list_strings['aow_operator_list']['Contains'] = 'Contém';
$app_list_strings['aow_operator_list']['Starts_With'] = 'Começa por';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Termina com';
$app_list_strings['aow_operator_list']['is_null'] = 'É nulo';
$app_list_strings['aow_process_status_list']['Complete'] = 'Concluído';
$app_list_strings['aow_process_status_list']['Running'] = 'Em execução';
$app_list_strings['aow_process_status_list']['Pending'] = 'Pendente';
$app_list_strings['aow_process_status_list']['Failed'] = 'Falhou';
$app_list_strings['aow_condition_operator_list']['And'] = 'E';
$app_list_strings['aow_condition_operator_list']['OR'] = 'OU';
$app_list_strings['aow_condition_type_list']['Value'] = 'Valor';
$app_list_strings['aow_condition_type_list']['Field'] = 'Campo';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Todas as alterações';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'No grupo de segurança';
$app_list_strings['aow_condition_type_list']['Date'] = 'Data';
$app_list_strings['aow_condition_type_list']['Multi'] = 'Um dos';
$app_list_strings['aow_action_type_list']['Value'] = 'Valor';
$app_list_strings['aow_action_type_list']['Field'] = 'Campo';
$app_list_strings['aow_action_type_list']['Date'] = 'Data';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Atribuição rotativa Robin';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Menor ocupação';
$app_list_strings['aow_action_type_list']['Random'] = 'Aleatório';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Valor';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Campo';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Minutos';
$app_list_strings['aow_date_type_list']['hour'] = 'Horas';
$app_list_strings['aow_date_type_list']['day'] = 'Dias';
$app_list_strings['aow_date_type_list']['week'] = 'Semanas';
$app_list_strings['aow_date_type_list']['month'] = 'Meses';
$app_list_strings['aow_date_type_list']['year'] = 'Anos';
$app_list_strings['aow_date_type_list']['business_hours'] = 'Horário de trabalho';
$app_list_strings['aow_date_options']['now'] = 'Agora';
$app_list_strings['aow_date_options']['today'] = 'Hoje';
$app_list_strings['aow_date_options']['field'] = 'Este campo';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'Todos os utilizadores';
$app_list_strings['aow_assign_options']['role'] = 'Todos os utilizadores na função';
$app_list_strings['aow_assign_options']['security_group'] = 'Todos os utilizadores no grupo de segurança';
$app_list_strings['aow_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aow_email_type_list']['Record Email'] = 'Registo de email';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Campo relacionado';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Utilizador';
$app_list_strings['aow_email_type_list']['Users'] = 'Utilizadores';
$app_list_strings['aow_email_to_list']['to'] = 'Para';
$app_list_strings['aow_email_to_list']['cc'] = 'Cc';
$app_list_strings['aow_email_to_list']['bcc'] = 'Cco';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Todos os registos';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Novos registos';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Registos alterados';
$app_list_strings['aow_run_when_list']['Always'] = 'Sempre';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Apenas ao guardar';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Apenas no agendador';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Projetos — Modelos';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Modelos de tarefas de projeto';
$app_list_strings['relationship_type_list']['FS'] = 'Do final para o início';
$app_list_strings['relationship_type_list']['SS'] = 'Do início ao início';
$app_list_strings['duration_unit_dom']['Days'] = 'Dias';
$app_list_strings['duration_unit_dom']['Hours'] = 'Horas';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Ver modo Gantt';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Ver detalhe';
$app_strings['LBL_CREATE_PROJECT'] = 'Criar projeto';

//gmaps
$app_strings['LBL_MAP'] = 'Mapear';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Longitude';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Latitude';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Situação Geocode';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Endereço';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Mapas';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Mapas — Marcadores';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Mapas — Áreas';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Mapa — Cache de endereços';

$app_list_strings['moduleList']['jjwp_Partners'] = 'Parceiros JJWP';

$app_list_strings['map_unit_type_list']['mi'] = 'Milhas';
$app_list_strings['map_unit_type_list']['km'] = 'Quilómetros';

$app_list_strings['map_module_type_list']['Accounts'] = 'Contas';
$app_list_strings['map_module_type_list']['Contacts'] = 'Contactos';
$app_list_strings['map_module_type_list']['Cases'] = 'Ocorrências';
$app_list_strings['map_module_type_list']['Leads'] = 'Pistas';
$app_list_strings['map_module_type_list']['Meetings'] = 'Reuniões';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Oportunidades';
$app_list_strings['map_module_type_list']['Project'] = 'Projetos';
$app_list_strings['map_module_type_list']['Prospects'] = 'Alvos';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Conta';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Contacto';
$app_list_strings['map_relate_type_list']['Cases'] = 'Ocorrência';
$app_list_strings['map_relate_type_list']['Leads'] = 'Pista';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Reunião';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Oportunidade';
$app_list_strings['map_relate_type_list']['Project'] = 'Projecto';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Alvo';

$app_list_strings['marker_image_list']['accident'] = 'Acidente';
$app_list_strings['marker_image_list']['administration'] = 'Administração';
$app_list_strings['marker_image_list']['agriculture'] = 'Agricultura';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Avião pequeno';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Avião de turismo';
$app_list_strings['marker_image_list']['airport'] = 'Aeroporto';
$app_list_strings['marker_image_list']['amphitheater'] = 'Anfiteatro';
$app_list_strings['marker_image_list']['apartment'] = 'Apartamento';
$app_list_strings['marker_image_list']['aquarium'] = 'Aquário';
$app_list_strings['marker_image_list']['arch'] = 'Arco';
$app_list_strings['marker_image_list']['atm'] = 'Multibanco';
$app_list_strings['marker_image_list']['audio'] = 'Áudio';
$app_list_strings['marker_image_list']['bank'] = 'Banco';
$app_list_strings['marker_image_list']['bank_euro'] = 'Euro';
$app_list_strings['marker_image_list']['bank_pound'] = 'Libra';
$app_list_strings['marker_image_list']['bar'] = 'Bar';
$app_list_strings['marker_image_list']['beach'] = 'Praia';
$app_list_strings['marker_image_list']['beautiful'] = 'Linda';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Estacionamento para bicicletas';
$app_list_strings['marker_image_list']['big_city'] = 'Cidade grande';
$app_list_strings['marker_image_list']['bridge'] = 'Ponte';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Ponte moderna';
$app_list_strings['marker_image_list']['bus'] = 'Autocarro';
$app_list_strings['marker_image_list']['cable_car'] = 'Teleférico';
$app_list_strings['marker_image_list']['car'] = 'Carro';
$app_list_strings['marker_image_list']['car_rental'] = 'Aluguer de automóveis';
$app_list_strings['marker_image_list']['carrepair'] = 'Oficina automóvel';
$app_list_strings['marker_image_list']['castle'] = 'Castelo';
$app_list_strings['marker_image_list']['cathedral'] = 'Catedral';
$app_list_strings['marker_image_list']['chapel'] = 'Capela';
$app_list_strings['marker_image_list']['church'] = 'Igreja';
$app_list_strings['marker_image_list']['city_square'] = 'Praça da cidade';
$app_list_strings['marker_image_list']['cluster'] = 'Agrupamento';
$app_list_strings['marker_image_list']['cluster_2'] = 'Agrupamento 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Agrupamento 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Agrupamento 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Agrupamento 5';
$app_list_strings['marker_image_list']['coffee'] = 'Café';
$app_list_strings['marker_image_list']['community_centre'] = 'Centro comunitário';
$app_list_strings['marker_image_list']['company'] = 'Empresa';
$app_list_strings['marker_image_list']['conference'] = 'Conferência';
$app_list_strings['marker_image_list']['construction'] = 'Construção';
$app_list_strings['marker_image_list']['convenience'] = 'Loja de conveniência';
$app_list_strings['marker_image_list']['court'] = 'Tribunal';
$app_list_strings['marker_image_list']['cruise'] = 'Cruzeiro';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Casa de câmbios';
$app_list_strings['marker_image_list']['customs'] = 'Alfândega';
$app_list_strings['marker_image_list']['cycling'] = 'Ciclismo';
$app_list_strings['marker_image_list']['dam'] = 'Barragem';
$app_list_strings['marker_image_list']['dentist'] = 'Dentista';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Armazém';
$app_list_strings['marker_image_list']['disability'] = 'Incapacidade';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Estacionamento para Deficientes';
$app_list_strings['marker_image_list']['doctor'] = 'Médico';
$app_list_strings['marker_image_list']['dog_leash'] = 'Trela de cão';
$app_list_strings['marker_image_list']['down'] = 'Para baixo';
$app_list_strings['marker_image_list']['down_left'] = 'Inferior esquerdo';
$app_list_strings['marker_image_list']['down_right'] = 'Inferior direito';
$app_list_strings['marker_image_list']['down_then_left'] = 'Abaixo e depois esquerda';
$app_list_strings['marker_image_list']['down_then_right'] = 'Abaixo e depois direita';
$app_list_strings['marker_image_list']['drugs'] = 'Medicamentos';
$app_list_strings['marker_image_list']['elevator'] = 'Elevador';
$app_list_strings['marker_image_list']['embassy'] = 'Embaixada';
$app_list_strings['marker_image_list']['expert'] = 'Especialista';
$app_list_strings['marker_image_list']['factory'] = 'Fábrica';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Queda de rochas';
$app_list_strings['marker_image_list']['fast_food'] = 'Comida rápida';
$app_list_strings['marker_image_list']['festival'] = 'Festival';
$app_list_strings['marker_image_list']['fjord'] = 'Fiorde';
$app_list_strings['marker_image_list']['forest'] = 'Floresta';
$app_list_strings['marker_image_list']['fountain'] = 'Fonte';
$app_list_strings['marker_image_list']['friday'] = 'Sexta-feira';
$app_list_strings['marker_image_list']['garden'] = 'Jardim';
$app_list_strings['marker_image_list']['gas_station'] = 'Posto de gasolina';
$app_list_strings['marker_image_list']['geyser'] = 'Géiser ';
$app_list_strings['marker_image_list']['gifts'] = 'Presentes';
$app_list_strings['marker_image_list']['gourmet'] = 'Gourmet';
$app_list_strings['marker_image_list']['grocery'] = 'Mercearia';
$app_list_strings['marker_image_list']['hairsalon'] = 'Cabeleireiro';
$app_list_strings['marker_image_list']['helicopter'] = 'Helicóptero';
$app_list_strings['marker_image_list']['highway'] = 'Autoestrada';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Bairro histórico';
$app_list_strings['marker_image_list']['home'] = 'Entrada';
$app_list_strings['marker_image_list']['hospital'] = 'Hospital';
$app_list_strings['marker_image_list']['hostel'] = 'Albergue';
$app_list_strings['marker_image_list']['hotel'] = 'Hotel';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Hotel de 1 estrela';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Hotel de 2 estrelas';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Hotel de 3 estrelas';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Hotel de 4 estrelas';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Hotel de 5 estrelas';
$app_list_strings['marker_image_list']['info'] = 'Informações';
$app_list_strings['marker_image_list']['justice'] = 'Tribunal';
$app_list_strings['marker_image_list']['lake'] = 'Lago';
$app_list_strings['marker_image_list']['laundromat'] = 'Lavandaria automática';
$app_list_strings['marker_image_list']['left'] = 'Esquerda';
$app_list_strings['marker_image_list']['left_then_down'] = 'Esquerda e depois para baixo';
$app_list_strings['marker_image_list']['left_then_up'] = 'Esquerda e depois para cima';
$app_list_strings['marker_image_list']['library'] = 'Biblioteca';
$app_list_strings['marker_image_list']['lighthouse'] = 'Farol';
$app_list_strings['marker_image_list']['liquor'] = 'Bebidas';
$app_list_strings['marker_image_list']['lock'] = 'Bloqueio';
$app_list_strings['marker_image_list']['main_road'] = 'Estrada principal';
$app_list_strings['marker_image_list']['massage'] = 'Massagem';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Antena de telemóveis';
$app_list_strings['marker_image_list']['modern_tower'] = 'Torre moderna';
$app_list_strings['marker_image_list']['monastery'] = 'Mosteiro';
$app_list_strings['marker_image_list']['monday'] = 'Segunda-feira';
$app_list_strings['marker_image_list']['monument'] = 'Monumento';
$app_list_strings['marker_image_list']['mosque'] = 'Mesquita';
$app_list_strings['marker_image_list']['motorcycle'] = 'Mota';
$app_list_strings['marker_image_list']['museum'] = 'Museu';
$app_list_strings['marker_image_list']['music_live'] = 'Música ao vivo';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Bomba de poço de petróleo';
$app_list_strings['marker_image_list']['pagoda'] = 'Pagode';
$app_list_strings['marker_image_list']['palace'] = 'Palácio';
$app_list_strings['marker_image_list']['panoramic'] = 'Panorâmica';
$app_list_strings['marker_image_list']['park'] = 'Parque';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Estacionar e viajar';
$app_list_strings['marker_image_list']['parking'] = 'Estacionamento';
$app_list_strings['marker_image_list']['photo'] = 'Foto';
$app_list_strings['marker_image_list']['picnic'] = 'Piquenique';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Locais não visitados';
$app_list_strings['marker_image_list']['places_visited'] = 'Locais visitados';
$app_list_strings['marker_image_list']['playground'] = 'Parque';
$app_list_strings['marker_image_list']['police'] = 'Polícia';
$app_list_strings['marker_image_list']['port'] = 'Porta';
$app_list_strings['marker_image_list']['postal'] = 'Correios';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Poste de linha elétrica';
$app_list_strings['marker_image_list']['power_plant'] = 'Central elétrica';
$app_list_strings['marker_image_list']['power_substation'] = 'Subestação elétrica';
$app_list_strings['marker_image_list']['public_art'] = 'Arte pública';
$app_list_strings['marker_image_list']['rain'] = 'Chuva';
$app_list_strings['marker_image_list']['real_estate'] = 'Imobiliário';
$app_list_strings['marker_image_list']['regroup'] = 'Reagrupar';
$app_list_strings['marker_image_list']['resort'] = 'Estância de férias';
$app_list_strings['marker_image_list']['restaurant'] = 'Restaurante';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Restaurante africano';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Churrasqueira';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Restaurante de buffet';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Restaurante chinês';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Restaurante de peixe';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Restaurante Fish Chips';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Restaurante gourmet';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Restaurante grego';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Restaurante indiano';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Restaurante italiano';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Restaurante japonês';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Restaurante kebab';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Restaurante coreano';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Restaurante mediterrânico';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Restaurante mexicano';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Restaurante romântico';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Restaurante tailandês';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Restaurante turco';
$app_list_strings['marker_image_list']['right'] = 'Direita';
$app_list_strings['marker_image_list']['right_then_down'] = 'Direita e depois para baixo';
$app_list_strings['marker_image_list']['right_then_up'] = 'Direita e depois para cima';
$app_list_strings['marker_image_list']['saturday'] = 'Sábado';
$app_list_strings['marker_image_list']['school'] = 'Escola';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Centro comercial';
$app_list_strings['marker_image_list']['shore'] = 'Costa';
$app_list_strings['marker_image_list']['sight'] = 'Vista';
$app_list_strings['marker_image_list']['small_city'] = 'Cidade pequena';
$app_list_strings['marker_image_list']['snow'] = 'Neve';
$app_list_strings['marker_image_list']['spaceport'] = 'Base espacial';
$app_list_strings['marker_image_list']['speed_100'] = 'Velocidade 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Velocidade 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Velocidade 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Velocidade 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Velocidade 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Velocidade 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Velocidade 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Velocidade 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Velocidade 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Velocidade 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Velocidade 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Velocidade 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Lomba de velocidade';
$app_list_strings['marker_image_list']['stadium'] = 'Estádio';
$app_list_strings['marker_image_list']['statue'] = 'Estátua';
$app_list_strings['marker_image_list']['steam_train'] = 'Comboio a vapor';
$app_list_strings['marker_image_list']['stop'] = 'Stop';
$app_list_strings['marker_image_list']['stoplight'] = 'Semáforo';
$app_list_strings['marker_image_list']['subway'] = 'Metro';
$app_list_strings['marker_image_list']['sun'] = 'Dom.';
$app_list_strings['marker_image_list']['sunday'] = 'Domingo';
$app_list_strings['marker_image_list']['supermarket'] = 'Supermercado';
$app_list_strings['marker_image_list']['synagogue'] = 'Sinagoga';
$app_list_strings['marker_image_list']['tapas'] = 'Tapas';
$app_list_strings['marker_image_list']['taxi'] = 'Táxi';
$app_list_strings['marker_image_list']['taxiway'] = 'Pistas de circulação em aeroportos ';
$app_list_strings['marker_image_list']['teahouse'] = 'Casa de chá';
$app_list_strings['marker_image_list']['telephone'] = 'Telefone';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Templo hindu';
$app_list_strings['marker_image_list']['terrace'] = 'Terraço';
$app_list_strings['marker_image_list']['text'] = 'Texto';
$app_list_strings['marker_image_list']['theater'] = 'Teatro';
$app_list_strings['marker_image_list']['theme_park'] = 'Parque temático';
$app_list_strings['marker_image_list']['thursday'] = 'Quinta-feira';
$app_list_strings['marker_image_list']['toilets'] = 'Casas de banho';
$app_list_strings['marker_image_list']['toll_station'] = 'Portagem';
$app_list_strings['marker_image_list']['tower'] = 'Torre';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Câmera de vigilância de trânsito';
$app_list_strings['marker_image_list']['train'] = 'Comboio';
$app_list_strings['marker_image_list']['tram'] = 'Elétrico';
$app_list_strings['marker_image_list']['truck'] = 'Camião';
$app_list_strings['marker_image_list']['tuesday'] = 'Terça-feira';
$app_list_strings['marker_image_list']['tunnel'] = 'Túnel';
$app_list_strings['marker_image_list']['turn_left'] = 'Virar à esquerda';
$app_list_strings['marker_image_list']['turn_right'] = 'Virar à direita';
$app_list_strings['marker_image_list']['university'] = 'Universidade';
$app_list_strings['marker_image_list']['up'] = 'Cima';
$app_list_strings['marker_image_list']['up_left'] = 'Superior esquerdo';
$app_list_strings['marker_image_list']['up_right'] = 'Superior direito';
$app_list_strings['marker_image_list']['up_then_left'] = 'Acima depois esquerda';
$app_list_strings['marker_image_list']['up_then_right'] = 'Acima depois direita';
$app_list_strings['marker_image_list']['vespa'] = 'Vespa';
$app_list_strings['marker_image_list']['video'] = 'Vídeo';
$app_list_strings['marker_image_list']['villa'] = 'Quinta';
$app_list_strings['marker_image_list']['water'] = 'Água';
$app_list_strings['marker_image_list']['waterfall'] = 'Queda de água';
$app_list_strings['marker_image_list']['watermill'] = 'Azenha';
$app_list_strings['marker_image_list']['waterpark'] = 'Parque aquático';
$app_list_strings['marker_image_list']['watertower'] = 'Reservatório de distribuição de água';
$app_list_strings['marker_image_list']['wednesday'] = 'Quarta-feira';
$app_list_strings['marker_image_list']['wifi'] = 'Wi-Fi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Turbina de vento';
$app_list_strings['marker_image_list']['windmill'] = 'Moinho de vento';
$app_list_strings['marker_image_list']['winery'] = 'Adega';
$app_list_strings['marker_image_list']['work_office'] = 'Escritório';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Local património mundial';
$app_list_strings['marker_image_list']['zoo'] = 'Jardim zoológico';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Ausente do escritório';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'Em reunião';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Reagendar';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Por favor, insira os dados para reagendamento';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Data';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Motivo:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Por favor, selecione uma data válida';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Por favor, selecione um motivo';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Reagendar';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Histórico de tentativas de telefonemas';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Tentativas de telefonemas';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'SecuritySuite — Gestão';
$app_strings['LBL_SECURITYGROUP'] = 'Grupo de segurança';
$app_strings['LBL_ROLE'] = 'Função';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Contas de saída de correio';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'Ligação OAuth externa';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'Fornecedor externo OAuth';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrações';
$app_list_strings['moduleList']['Processes'] = 'Processos';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Item de tarefa assíncrona';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processos';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'X';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Detalhes de sinais sociais';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Filtro';

$app_strings['LBL_COLLECTION_TYPE'] = 'Tipo';

$app_strings['LBL_ADD_TAB'] = 'Adicionar aba';
$app_strings['LBL_EDIT_TAB'] = 'Editar abas';
$app_strings['LBL_SUITE_DASHBOARD'] = 'Painel CRM';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Insira o nome do painel:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Número de colunas';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Tem a certeza de que pretende eliminar';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'painel?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Adicionar uma página de painel';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Remover a página atual do painel';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Renomear a página do painel';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'Ações';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Tarefas',
    'Meetings' => 'Reuniões',
    'Calls' => 'Chamadas',
    'Notes' => 'Notas',
    'Emails' => 'Emails'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Editor de segmentos de modelo';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "Clicou fora do campo que estava a editar, sem o guardar. Clique em Ok para perder a edição que fez, ou em Cancelar se quiser continuar a editar";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "Ocorreu um erro ao carregar o campo. A sua sessão pode ter expirado. Autentique-se de novo para tentar corrigir a situação";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Horário de trabalho';
$app_list_strings['business_hours_list']['0'] = '00:00';
$app_list_strings['business_hours_list']['1'] = '01:00';
$app_list_strings['business_hours_list']['2'] = '02:00';
$app_list_strings['business_hours_list']['3'] = '03:00';
$app_list_strings['business_hours_list']['4'] = '04:00';
$app_list_strings['business_hours_list']['5'] = '05:00';
$app_list_strings['business_hours_list']['6'] = '06:00';
$app_list_strings['business_hours_list']['7'] = '07:00';
$app_list_strings['business_hours_list']['8'] = '08:00';
$app_list_strings['business_hours_list']['9'] = '09:00';
$app_list_strings['business_hours_list']['10'] = '10:00';
$app_list_strings['business_hours_list']['11'] = '11:00';
$app_list_strings['business_hours_list']['12'] = '12:00';
$app_list_strings['business_hours_list']['13'] = '13:00';
$app_list_strings['business_hours_list']['14'] = '14:00';
$app_list_strings['business_hours_list']['15'] = '15:00';
$app_list_strings['business_hours_list']['16'] = '16:00';
$app_list_strings['business_hours_list']['17'] = '17:00';
$app_list_strings['business_hours_list']['18'] = '18:00';
$app_list_strings['business_hours_list']['19'] = '19:00';
$app_list_strings['business_hours_list']['20'] = '20:00';
$app_list_strings['business_hours_list']['21'] = '21:00';
$app_list_strings['business_hours_list']['22'] = '22:00';
$app_list_strings['business_hours_list']['23'] = '23:00';
$app_list_strings['day_list']['Monday'] = 'Segunda-feira';
$app_list_strings['day_list']['Tuesday'] = 'Terça-feira';
$app_list_strings['day_list']['Wednesday'] = 'Quarta-feira';
$app_list_strings['day_list']['Thursday'] = 'Quinta-feira';
$app_list_strings['day_list']['Friday'] = 'Sexta-feira';
$app_list_strings['day_list']['Saturday'] = 'Sábado';
$app_list_strings['day_list']['Sunday'] = 'Domingo';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Carta';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Ofício';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Retrato';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Paisagem';


$app_list_strings['moduleList']['SurveyResponses'] = 'Respostas do inquérito';
$app_list_strings['moduleList']['Surveys'] = 'Inquéritos';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Respostas a pergunta de inquérito';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Perguntas de inquérito';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Opções de perguntas de inquérito';
$app_list_strings['survey_status_list']['Draft'] = 'Rascunho';
$app_list_strings['survey_status_list']['Public'] = 'Público';
$app_list_strings['survey_status_list']['Closed'] = 'Encerrado';
$app_list_strings['surveys_question_type']['Text'] = 'Texto';
$app_list_strings['surveys_question_type']['Textbox'] = 'Caixa de texto';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Caixa de verificação';
$app_list_strings['surveys_question_type']['Radio'] = 'Rádio';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Lista de seleção';
$app_list_strings['surveys_question_type']['Multiselect'] = 'Seleção múltipla';
$app_list_strings['surveys_question_type']['Matrix'] = 'Matriz';
$app_list_strings['surveys_question_type']['DateTime'] = 'Data e Hora';
$app_list_strings['surveys_question_type']['Date'] = 'Data';
$app_list_strings['surveys_question_type']['Scale'] = 'Escala';
$app_list_strings['surveys_question_type']['Rating'] = 'Classificação';
$app_list_strings['surveys_matrix_options'][0] = 'Satisfeito';
$app_list_strings['surveys_matrix_options'][1] = 'Nem satisfeito nem insatisfeito';
$app_list_strings['surveys_matrix_options'][2] = 'Insatisfeito';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Confirmação do consentimento pendente, confirmação não enviada';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Falha no envio do email de confirmação do consentimento';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Confirmação do consentimento pendente, confirmação já enviada';
$app_strings['LBL_OPT_IN'] = 'Consentiu';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Consentimento confirmado';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Pediu exclusão';
$app_strings['LBL_OPT_IN_INVALID'] = 'Não válido';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Desativado',
    'opt-in' => 'Consentir',
    'confirmed-opt-in' => 'Consentimento confirmado'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Não consentiu',
    'opt-in' => 'Consentir',
    'confirmed-opt-in' => 'Consentimento confirmado'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'O email de confirmação de autorização foi enviado para a fila de espera relativamente a %s endereços de email. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Não foi possível enviar email para %s endereços de email porque não deram consentimento de comunicações de marketing. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s endereços de email não possuem um ID válido. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Falha na autenticação a dois fatores';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'O código de autenticação a dois fatores foi enviado.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Falha no envio do código da autenticação a dois fatores.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Obrigado por nos ter indicado o seu interesse.';

$app_strings['ERR_IP_CHANGE'] = 'A sua sessão foi encerrada devido a uma alteração significativa do seu endereço IP';
$app_strings['ERR_RETURN'] = 'Voltar à entrada';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Concessão de senha',
    'client_credentials' => 'Credenciais de cliente',
    'implicit' => 'Implícita',
    'authorization_code' => 'Código de autorização'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => 'minutos',
    'hour' => ' horas',
    'day' => 'dias',
    'week' => 'semanas',
    'month' => 'meses',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Pesquisa (nova)',
    'UnifiedSearch' => 'Pesquisa global unificada (compatível)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Pessoal',
    'shared' => 'Partilhado',
    'group' => 'Grupo',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Nunca testado',
    'success' => 'Ligado',
    'failed' => 'Falhou',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'Em andamento',
    'success' => 'Sucesso',
    'warning' => 'Alerta',
    'error' => 'Erro',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'Todas as reuniões sincronizadas.',
    'up_to_date' => 'Não há novas reuniões para sincronizar.',
    'meetings_failed' => 'Algumas reuniões falharam na sincronização. Verifique os registos.',
    'sync_partial' => 'Algumas reuniões foram sincronizadas. Outras estão pendentes devido a limites.',
    'sync_failed' => 'Nenhuma reunião sincronizada. Verifique os registos.',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'Erro de JSON da API';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'Ocorreu um erro de JSON API.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'Versão da API: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Por favor, certifique-se de que preencheu os campos obrigatórios';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'A JSON API espera que o corpo do pedido seja JSON';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Não foi possível validar o pedido de carga da JSON API';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Não foi possível validar a resposta de carga da JSON API';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'A JSON API não conseguiu localizar o recurso';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'JSON API espera que o cabeçalho "Accept" seja application/vnd.api+json';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'JSON API espera que o cabeçalho "Content-Type" seja application/vnd.api+json';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'As notificações de ambiente de trabalho estão agora ativadas para este navegador web.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'As notificações de ambiente de trabalho estão desativadas para este navegador web. Entre nas preferências do navegador para as ativar de novo.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'Este navegador web não permite notificações de ambiente de trabalho.';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'Ocorreu um erro: ';
$app_strings['LBL_CLICK_HERE'] = 'Clique aqui';
$app_strings['LBL_TO_CONTINUE'] = ' para continuar.';
$app_strings['LBL_OPT_OUT'] = 'Solicitar exclusão';
$app_strings['LBL_INVALID_EMAIL'] = 'Não válido';
$app_strings['LBL_PRIMARY'] = 'Principal';
$app_strings['LBL_EMAIL_ADDRESS'] = 'Endereço de email';

$app_strings['IMAP_HANDLER_ERROR'] = 'ERRO: {error}; chave era: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: configurações de teste alteradas para "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Pedido inválido, use valor "{var}".';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Ocorreu um erro desconhecido, chave "{key}" não guardada.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Não existem configurações de teste.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Chave não encontrada.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Erro ao guardar chave.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Erro desconhecido';
$app_strings['LBL_SEARCH_TITLE']                   = 'Pesquisar';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Indicar critério de pesquisa';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Pesquisar';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Pesquisar';
$app_strings['LBL_SEARCH_QUERY']                   = 'Código de pesquisa: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Resultados por módulo: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Motor: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Total de resultados: ';
$app_strings['LBL_SEARCH_PREV'] = 'Anterior';
$app_strings['LBL_SEARCH_NEXT'] = 'Seguinte';
$app_strings['LBL_SEARCH_PAGE'] = 'Página ';
$app_strings['LBL_SEARCH_OF'] = ' de ';
$app_strings['LBL_INSIGHTS'] = 'Perspetivas';
$app_strings['LBL_CHARTS'] = 'Gráficos';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Gráfico não encontrado';
$app_strings['LBL_NO_DATA'] = 'Sem dados';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Ocorreu um erro ao obter os metadados';
$app_strings['LBL_TOTAL'] = 'Total';
$app_strings['LBL_ACTIONS'] = 'Ações';
$app_strings['LBL_SELECT_SUBPANEL_BANNER'] = 'Selecionar os subpainéis a visualizar';
$app_strings['LBL_SELECT_ITEM'] = 'Selecionar item';
$app_strings['LBL_ITEMS_SELECTED'] = 'itens selecionados';
$app_strings['LBL_WIDGET_NOT_FOUND'] = 'Miniaplicação não encontrada';
$app_strings['LBL_BAD_CONFIG'] = 'Configuração incorreta';
$app_strings['LBL_CONFIG_BAD_CONTEXT'] = 'Configuração incorreta: contexto não configurado corretamente';
$app_strings['LBL_CONFIG_NO_CONFIG'] = 'Configuração incorreta: configuração em falta';
$app_strings['LBL_CONFIG_NO_STATISTICS_KEY'] = 'Configuração incorreta: chave de estatísticas em falta';
$app_strings['LBL_STATISTIC_ERROR'] = 'Erro ao carregar estatísticas';
$app_strings['LBL_STATISTIC_ERROR_DESC'] = 'Erro ao carregar estatísticas';
$app_strings['LBL_STATISTIC_ERROR_DESC_TOOLTIP'] = 'Erro ao carregar estatísticas. Por favor, contacte o administrador';
$app_strings['LBL_AVERAGE_CLOSED_WON_PER_YEAR'] = 'Média de oportunidades ganhas por ano';
$app_strings['LBL_OPPORTUNITIES_TOTAL'] = 'Valor total das oportunidades';
$app_strings['LBL_CASE_TOTAL_DAYS_OPEN'] = 'Total de dias em aberto';
$app_strings['LBL_DAYS_OPEN'] = 'Dias em aberto';
$app_strings['LBL_DAYS_IN_SALE_STAGE'] = 'DIA(S) EM QUE ESTA OPORTUNIDADE ESTEVE NESTA FASE DE VENDA';
$app_strings['LBL_STAT_DAYS'] = 'Dia(s)';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'Fechados por ano';
$app_strings['LBL_WAS_OPEN'] = 'Esta ocorrência esteve aberta durante';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'Esta ocorrência está em aberto há';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'Número de ocorrências por conta';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'Total de ocorrências para esta conta';
$app_strings['LBL_NONE_OUTSTANDING'] = 'Nenhum';
$app_strings['LBL_VALIDATION_ERROR_REQUIRED'] = 'Campo obrigatório em falta: {{fields.field.label}}';
$app_strings['LBL_VALIDATION_ERROR_ATTACHMENT'] = 'Anexo(s) inválido(s).';
$app_strings['LBL_VALIDATION_ERROR_CURRENCY_FORMAT'] = "Formato de moeda inválido. Esperado: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_INT_FORMAT'] = "Formato de número inteiro inválido. Esperado: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_FLOAT_FORMAT'] = "Formato de ponto flutuante inválido. Esperado: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATE_FORMAT'] = "Formato de data inválido. Esperado: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATETIME_FORMAT'] = "Formato de data e hora inválido. Esperado: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_UNSUBSCRIBE_LINK'] = "Os emails não transacionais têm de conter uma ligação de cancelamento de subscrição. Adicione um rastreador de exclusão, '{{ unsubscribe_link }}', ou selecione o ícone: ";
$app_strings['LBL_VALIDATION_ERROR_REMOVE_UNSUBSCRIBE_LINK'] = "Os emails transacionais NÃO podem conter uma ligação de cancelamento de subscrição. Remova '{{ unsubscribe_link }}'";
$app_strings['LBL_VALIDATION_ERROR_EMAIL_FORMAT'] = "Formato de email inválido. Esperado: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_PHONE_FORMAT'] = "Formato de n.º de telefone inválido.";
$app_strings['LBL_VALIDATION_ERROR_MIN'] = "Valor inválido. O valor deve ser igual ou maior do que '{{context.min}}'";
$app_strings['LBL_VALIDATION_ERROR_VERSIONING'] = "Formato inválido. Esperado: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_MAX'] = "Valor inválido. O valor deve ser igual ou menor do que '{{context.max}}'";
$app_strings['LBL_MULTIPLE_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Apenas um endereço de email válido deve ser marcado como principal";
$app_strings['LBL_DUPLICATE_EMAIL_VALIDATION_ERROR'] = "Não são permitidos endereços de email duplicados";
$app_strings['LBL_NO_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Um endereço de email válido deve ser marcado como principal";
$app_strings['LBL_NO_EM_ID'] = 'Não foi possível obter o ID do marketing por email';
$app_strings['LBL_VALIDATION_ERRORS'] = 'Existem erros de validação. Não é possível executar a ação.';
$app_strings['LBL_LOADING_IN_PROGRESS'] = 'O cálculo está em andamento, por favor, aguarde alguns instantes antes de tentar novamente.';
$app_strings['LBL_SELECT_EMAIL_FOR_TEST'] = 'Selecione alvos/utilizadores ou introduza um email';
$app_strings['LBL_TYPE_TO_SEARCH'] = 'Escreva para pesquisar...';
$app_strings['LBL_SEARCHING'] = 'A procurar...';
$app_strings['LBL_NOT_FOUND'] = 'Não encontrado.';
$app_strings['LBL_SEARCH_ERROR'] = 'Erro na pesquisa.';
$app_strings['LBL_FOUND'] = 'Encontrado';
$app_strings['LBL_GET_RECORD_LIST_ERROR'] = 'Ocorreu um erro ao obter registos';
$app_strings['LBL_NUMBER_OF_RECORDS'] = 'O número de registos';
$app_strings['LBL_FORWARD_SLASH'] = '/';
$app_strings['LBL_CASES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_INVOICES_INSIGHT'] = ' {{fields.invoices.value}} ( {{fields.default.value}} )';
$app_strings['LBL_CONTRACT_RENEWAL_TOOLTIP'] = 'Data da próxima renovação de contrato';
$app_strings['LBL_INVOICES_OVERDUE_TOOLTIP'] = 'Número total de faturas em atraso';
$app_strings['LBL_ACTIVITIES_NEXT_DATE_TOOLTIP'] = 'Data da próxima interação';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED_TOOLTIP'] = 'Data da campanha recebida mais recente';
$app_strings['LBL_OPEN_CASES_COUNT_TOOLTIP'] = 'Número total de ocorrências em aberto';
$app_strings['LBL_EVENTS_LAST_DATE_TOOLTIP'] = 'Data do evento mais recente';
$app_strings['LBL_HISTORY_LAST_DATE_TOOLTIP'] = 'Data da interação mais recente';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM_TOOLTIP'] = 'Total de oportunidades';
$app_strings['LBL_QUOTES_EXPIRY_TOOLTIP'] = 'Data do próximo fim de validade da proposta';
$app_strings['LBL_DEFAULT_TOTAL_TOOLTIP'] = 'Número total de registos';
$app_strings['LBL_CONTRACT_RENEWAL'] = 'Data de renovação';
$app_strings['LBL_INVOICES_OVERDUE'] = 'Total vencido';
$app_strings['LBL_ACTIVITIES_NEXT_DATE'] = 'Data da próxima atividade';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED'] = 'Última participação';
$app_strings['LBL_OPEN_CASES_COUNT'] = 'Ocorrências em aberto';
$app_strings['LBL_EVENTS_LAST_DATE'] = 'Última presença em evento';
$app_strings['LBL_HISTORY_LAST_DATE'] = 'Último ponto de contacto';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM'] = 'Valor total';
$app_strings['LBL_QUOTES_EXPIRY'] = 'Próxima data de validade';
$app_strings['LBL_DEFAULT_TOTAL'] = 'Total';
$app_strings['AOS_Contracts'] = 'Contratos';
$app_strings['AOS_Quotes'] = 'Propostas';
$app_strings['AOS_Invoices'] = 'Faturas';
$app_strings['LBL_PHOTO'] = 'Foto';
$app_strings['LBL_CASE_UPDATES'] = 'Atualizações da ocorrência';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Atualização da ocorrência enviada';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Criar';
$app_strings['LBL_CLEAR_FILTER'] = 'Limpar filtro';
$app_strings['LBL_QUICK_FILTERS'] = 'Filtros rápidos';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'Filtro guardado com sucesso';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'ID de filtro não definido';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Pretende avançar com esta ação?';
$app_strings['LBL_SHOW_MORE'] = 'Mostrar mais';
$app_strings['LBL_SHOW_LESS'] = 'Mostrar menos';
$app_strings['LBL_LOAD_MORE'] = 'Carregar mais';
$app_strings['LBL_EMPTY'] = '-- Vazio --';
$app_strings['LBL_OPERATOR'] = 'Operador';
$app_strings['LBL_START'] = 'Iniciar';
$app_strings['LBL_END'] = 'Fim';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Má configuração';


$app_strings['LBL_ACTION_SUCCESS'] = 'Ação com sucesso';

$app_strings['LBL_YES'] = 'Sim';
$app_strings['LBL_NO'] = 'Não';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Ascendente';
$app_list_strings['sort_order']['desc'] = 'Descendente';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Ligar';
$app_strings['LBL_LINK_UNLINK'] = 'Ligar / Desligar';
$app_strings['LBL_SAVE'] = 'Guardar';
$app_strings['LBL_UNLINK_RECORD'] = 'Desvincular registo';
$app_strings['LBL_DELETE_RECORD'] = 'Eliminar registo';
$app_strings['LBL_EDIT_RECORD'] = 'Editar registo';
$app_strings['LBL_UNLINK_RELATIONSHIP_CONFIRM'] = 'Tem a certeza de que pretende desvincular este relacionamento? Apenas será removida a relação, o registo não será eliminado.';
$app_strings['LBL_UNLINK_RELATIONSHIP_SUCCESS'] = 'Registo desvinculado com sucesso.';
$app_strings['LBL_UNLINK_RELATIONSHIP_FAILED'] = 'Ocorreu um erro ao desvincular este registo.';
$app_strings['LBL_ALL_RECORDS_UNLINKED'] = 'Todos os registos foram desligados com sucesso';
$app_strings['LBL_SOME_RECORDS_UNLINKED_FAILED'] = 'Ocorreu um problema ao desligar alguns registos. Consulte os registos para mais informações.';
$app_strings['LBL_LINK_RELATIONSHIP_SUCCESS'] = 'Relacionamento adicionado com sucesso.';
$app_strings['LBL_LINK_RELATIONSHIP_FAILED'] = 'Ocorreu um erro ao adicionar esta relação.';
$app_strings['LBL_MODULE_NOT_FOUND'] = 'Módulo não encontrado.';
$app_strings['LBL_RECORD_NOT_FOUND'] = 'Não foi possível carregar o registo';
$app_strings['LBL_FILE_NOT_FOUND'] = 'Não foi possível carregar o ficheiro';
$app_strings['LBL_RELATIONSHIP_LOAD_ERROR'] = 'Não foi possível carregar a relação';
$app_strings['LBL_NOT_LINKED'] = 'Não foi possível desvincular. Os registos não estão vinculados';
$app_strings['LBL_ACCESS_DENIED'] = 'Acesso negado';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_SUCCESS'] = 'Registos adicionados, com sucesso, à lista de alvos.';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_FAILED'] = 'Ocorreu um erro ao adicionar registos à lista de alvos.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_SUCCESS'] = 'Contactos adicionados, com sucesso, à lista de alvos.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_FAILED'] = 'Ocorreu um erro ao adicionar contactos à lista de alvos.';
$app_strings['LBL_CHANGED_TO_TEXT'] = 'alterado para';
$app_strings['LBL_RECORD_CHANGED'] = 'Registo atualizado';
$app_strings['LBL_CREATE'] = "Criar";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'Usar pesquisa avançada';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'Usar pesquisa básica';
$app_strings['LBL_NO_MODULE_SELECTED'] = 'Nenhum módulo selecionado';
$app_strings['LBL_CLOSE_MENU'] = 'Fechar menu';
$app_strings['LOGIN_INCORRECT'] = 'Credenciais de autenticação erradas. Por favor, tente novamente.';
$app_strings['LOGIN_TOO_MANY_FAILED'] = 'Demasiadas tentativas de autenticação falhadas. Por favor, tente novamente mais tarde.';

// PDF Engines
$app_strings['LBL_LEGACY_MPDF_ENGINE'] = 'Motor MPDF (compatível)';
$app_strings['LBL_TCPDF_ENGINE'] = 'Motor TCPDF';


$app_strings['ERR_INVALID_FILE_NAME'] = 'Nome de ficheiro inválido:';
$app_strings['LBL_LOGGER_VALID_FILENAME_CHARACTERS'] = 'Apenas pode conter caracteres alfanuméricos e os sinais \'.\' , \'-\' e \'_\'';
$app_strings['LBL_LOGGER_INVALID_FILENAME'] = 'Nome de ficheiro de importação inválido';

$app_strings['LBL_PASSWORD_SET_NEW_VALUE_TO_RESET'] = 'Definição de senha. Digite o valor para definir uma nova senha.';
$app_strings['LBL_VALUE_SET_PLACEHOLDER'] = 'Definição do valor. Digite um novo valor para substituir o atual.';

$app_strings['ERR_IMAP_OAUTH_CONNECTION_ERROR'] = 'Não foi possível ligar ao servidor de email de entrada utilizando a autenticação OAuth. Para ligação: ';
$app_strings['WARN_OAUTH_TOKEN_SESSION_EXPIRED'] = 'A sua sessão IMAP OAuth expirou. Autentique-se novamente na ligação: ';

$app_strings['ERR_OAUTH_CONNECTION_ERROR'] = 'Não foi possível ligar através do início de sessão OAuth. Para a ligação: ';

$app_strings['LBL_KEY'] = 'Chave';
$app_strings['LBL_VALUE'] = 'Valor';
$app_strings['LBL_OPTIONAL'] = 'Opcional';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Opcional. Definir para usar uma string de ligação específica';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Conta de saída de correio';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Conta de entrada de correio';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'Conta do sistema';
$app_strings['LBL_FROM_SYSTEM'] = 'Enviar pelo sistema';
$app_strings['LBL_SIGNATURE'] = 'Assinatura';
$app_strings['LBL_NEW_NOTIFICATION'] = "Você tem {{context.unread}} novas notificações";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Concluído';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Concluído com falhas';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Falhou';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Prazo: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Notificado: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Ações rápidas';
$app_strings['LBL_RELATIONSHIPS'] = 'Relações';
$app_strings['LBL_SHOW_CC'] = 'Mostrar Cc';
$app_strings['LBL_SHOW_BCC'] = 'Mostrar Bcc';
$app_strings['LBL_CC'] = 'Cc';
$app_strings['LBL_BCC'] = 'Cco';
$app_strings['LNK_NEW_EMAIL'] = 'Novo email';
$app_strings['LBL_INSERT_TEMPLATE'] = 'Inserir modelo';
$app_strings['LBL_MISSING_RECORD_DATA'] = 'Dados do registo em falta';
$app_strings['LBL_MISSING_FIELDS_DATA'] = 'Dados dos campos em falta';
$app_strings['LBL_WRONG_MODULE_PROVIDED'] = 'Módulo fornecido incorreto';
$app_strings['LBL_NO_TEMPLATE_ID_PROVIDED'] = 'Nenhum ID de modelo fornecido';
$app_strings['LBL_TEMPLATE_NOT_FOUND'] = 'Modelo não encontrado';
$app_strings['LBL_EMAIL_MODAL_DYNAMIC_TITLE'] = 'Novo email{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_EMAIL_MODAL_DRAFT_DYNAMIC_TITLE'] = 'Rascunho{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_CLOSE_EMAIL_MODAL'] = 'Tem a certeza de que pretende descartar este email? (As alterações serão perdidas)';
$app_strings['LBL_RELATED_TO_DYNAMIC'] = '{{fields.parent_type.value|uppercase}}';
$app_strings['LBL_RELATED_TO'] = 'Relacionado com';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_LABEL'] = '{{fields.smtp_from_name}}';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_SUB_LABEL'] = '{{fields.smtp_from_addr}}';
$app_strings['LBL_SMALL'] = 'Pequeno';
$app_strings['LBL_MEDIUM'] = 'Média';
$app_strings['LBL_NORMAL'] = 'Normal';
$app_strings['LBL_LARGE'] = 'Grande';
$app_strings['LBL_HUGE'] = 'Enorme';
$app_strings['LBL_DEFAULT'] = 'Predefinido';
$app_strings['LBL_APPLY'] = 'Aplicar';
$app_strings['LBL_INSERT_LINK_URL_DESCRIPTION'] = 'Inserir URL ou email:';
$app_strings['LBL_INSERT_LINK_PLACEHOLDER'] = 'p. ex.: https://www.exemplo.com';

$app_strings['LBL_COLOR_BLACK'] = 'Preto';
$app_strings['LBL_COLOR_FIREBRICK'] = 'Tijolo';
$app_strings['LBL_COLOR_RED'] = 'Vermelho';
$app_strings['LBL_COLOR_SALMON'] = 'Salmão';
$app_strings['LBL_COLOR_BLUSH'] = 'Corado';
$app_strings['LBL_COLOR_DARK_RED'] = 'Vermelho escuro';
$app_strings['LBL_COLOR_BROWN'] = 'Castanho';
$app_strings['LBL_COLOR_DARK_ORANGE'] = 'Laranja escuro';
$app_strings['LBL_COLOR_ORANGE'] = 'Laranja';
$app_strings['LBL_COLOR_ANTIQUE_WHITE'] = 'Branco antigo';
$app_strings['LBL_COLOR_SADDLE_BROWN'] = 'Castanho sela';
$app_strings['LBL_COLOR_GOLDENROD'] = 'Dourado';
$app_strings['LBL_COLOR_GOLD'] = 'Ouro';
$app_strings['LBL_COLOR_YELLOW'] = 'Amarelo';
$app_strings['LBL_COLOR_LIGHT_YELLOW'] = 'Amarelo claro';
$app_strings['LBL_COLOR_DARK_SLATE_GRAY'] = 'Cinzento ardósia escuro';
$app_strings['LBL_COLOR_DARK_GREEN'] = 'Verde escuro';
$app_strings['LBL_COLOR_GREEN'] = 'Verde';
$app_strings['LBL_COLOR_LIME'] = 'Verde-lima';
$app_strings['LBL_COLOR_HONEYDEW'] = 'Melada';
$app_strings['LBL_COLOR_TEAL'] = 'Verde-azulado';
$app_strings['LBL_COLOR_TURQUOISE'] = 'Turquesa';
$app_strings['LBL_COLOR_AQUA'] = 'Água';
$app_strings['LBL_COLOR_PALE_TURQUOISE'] = 'Turquesa pálido';
$app_strings['LBL_COLOR_AZURE'] = 'Azul-celeste';
$app_strings['LBL_COLOR_NAVY_BLUE'] = 'Azul-marinho';
$app_strings['LBL_COLOR_MEDIUM_BLUE'] = 'Azul médio';
$app_strings['LBL_COLOR_BLUE'] = 'Azul';
$app_strings['LBL_COLOR_LIGHT_BLUE'] = 'Azul claro';
$app_strings['LBL_COLOR_ALICE_BLUE'] = 'Azul-alice';
$app_strings['LBL_COLOR_INDIGO'] = 'Índigo';
$app_strings['LBL_COLOR_PATRIARCH_PURPLE'] = 'Roxo patriarca';
$app_strings['LBL_COLOR_VIOLET_PURPLE'] = 'Violeta';
$app_strings['LBL_COLOR_PLUM'] = 'Ameixa';
$app_strings['LBL_COLOR_LAVENDER'] = 'Lavanda';
$app_strings['LBL_COLOR_DIM_GRAY'] = 'Cinzento escuro';
$app_strings['LBL_COLOR_GRAY'] = 'Cinzento';
$app_strings['LBL_COLOR_DARK_GRAY'] = 'Cinzento escuro';
$app_strings['LBL_COLOR_LIGHT_GRAY'] = 'Cinzento claro';
$app_strings['LBL_COLOR_WHITE'] = 'Branco';

$app_strings['LBL_BOLD'] = 'Negrito';
$app_strings['LBL_ITALIC'] = 'Itálico';
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'Inserir variável';
$app_strings['LBL_UNDERLINE'] = 'Sublinhado';
$app_strings['LBL_STRIKETHROUGH'] = 'Rasurado';
$app_strings['LBL_FONT_FACE'] = 'Tipo de letra';
$app_strings['LBL_TEXT_SIZE'] = 'Tamanho do texto';
$app_strings['LBL_TEXT_COLOR'] = 'Cor do texto';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'Realce do texto';
$app_strings['LBL_LINK'] = 'Ligar';
$app_strings['LBL_UNORDERED_LIST'] = 'Lista não ordenada';
$app_strings['LBL_ORDERED_LIST'] = 'Lista ordenada';
$app_strings['LBL_QUOTE'] = 'Proposta';
$app_strings['LBL_UNQUOTE'] = 'Remover citação';
$app_strings['LBL_ALIGN'] = 'Alinhar';
$app_strings['LBL_ALIGN_LEFT'] = 'Esquerda';
$app_strings['LBL_ALIGN_CENTER'] = 'Centrar';
$app_strings['LBL_ALIGN_RIGHT'] = 'Direita';
$app_strings['LBL_JUSTIFY'] = 'Justificar';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'Direção do texto: da esquerda para a direita';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'Direção do texto: da direita para a esquerda';
$app_strings['LBL_CLEAR_FORMATTING'] = 'Limpar formatação';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'Ligação de cancelamento de subscrição';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'Recuar texto para a esquerda';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'Recuar texto para a direita';

// Day and Time labels
$app_strings['LBL_SUN'] = 'Domingo';
$app_strings['LBL_MON'] = 'Segunda-feira';
$app_strings['LBL_TUE'] = 'Terça-feira';
$app_strings['LBL_WED'] = 'Quarta-feira';
$app_strings['LBL_THU'] = 'Quinta-feira';
$app_strings['LBL_FRI'] = 'Sexta-feira';
$app_strings['LBL_SAT'] = 'Sábado';
$app_strings['LBL_ALL'] = 'Todos os dias';
$app_strings['LBL_EVERY'] = 'A cada';
$app_strings['LBL_ON_THE'] = 'Em';
$app_strings['LBL_RANGE'] = 'a';
$app_strings['LBL_FROM'] = 'De';
$app_strings['LBL_AND'] = 'e';
$app_strings['LBL_MINS'] = 'Min';
$app_strings['LBL_MINUTES'] = 'minutos';
$app_strings['LBL_HOUR'] = 'horas';
$app_strings['LBL_HOUR_SING'] = 'hora';
$app_strings['LBL_OFTEN'] = 'Sempre que possível.';
$app_strings['LBL_MIN_MARK'] = ' sinal de minutos';
$app_strings['LBL_INBOUND_EMAIL'] = 'E-mail de entrada';

$app_strings['LBL_LEGEND'] = 'Legenda';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'O marketing por email não está desagendado, não é possível agendar';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'ID de registo incorreto';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'Entradas de teste eliminadas.';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'Não foi possível obter o ID do marketing por email';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'Erro ao eliminar as entradas de teste. Consulte os registos para mais informações';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'Chave de secção não definida';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'Existe um email de devolução?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'O email de saída está ligado?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'Definições';

$app_strings['LBL_SEND_FROM_QUEUE_DYNAMIC_LABEL'] = '{{ fields.send-from-queue.value }}';
$app_strings['LBL_EMAIL_TO_QUEUE_DYNAMIC_LABEL'] = '{{ fields.email-to-queue.value }}';
$app_strings['LBL_POLL_BOUNCED_CAMPAIGN_DYNAMIC_LABEL'] = '{{ fields.pollMonitoredInboxesForBouncedCampaignEmails.value }}';

$app_strings['LBL_CRON_LINUX_DESC1_DYNAMIC'] = '{{ fields.desc1.value }}';
$app_strings['LBL_CRON_LINUX_DESC2_DYNAMIC'] = '{{ fields.desc2.value }}';
$app_strings['LBL_CRON_LINUX_DESC3_DYNAMIC'] = '{{ fields.desc3.value }}';
$app_strings['LBL_CRON_LINUX_DESC4_DYNAMIC'] = '{{ fields.desc4.value }}';
$app_strings['LBL_CRON_LINUX_DESC5_DYNAMIC'] = '{{ fields.desc5.value }}';
$app_strings['LBL_CRON_LINUX_DESC6_DYNAMIC'] = '{{ fields.desc6.value }}';
$app_strings['LBL_CRON_LINUX_DESC7_DYNAMIC'] = '{{ fields.desc7.value }}';
$app_strings['LBL_CRON_LINUX_DESC8_DYNAMIC'] = '{{ fields.desc8.value }}';

$app_strings['LBL_CRON_WIN_DESC1_DYNAMIC'] = '{{ fields.desc1.value }}';
$app_strings['LBL_CRON_WIN_DESC2_DYNAMIC'] = '{{ fields.desc2.value }}';
$app_strings['LBL_CRON_WIN_DESC3_DYNAMIC'] = '{{ fields.desc3.value }}';
$app_strings['LBL_CRON_WIN_DESC4_DYNAMIC'] = '{{ fields.desc4.value }}';
$app_strings['LBL_CRON_WIN_DESC5_DYNAMIC'] = '{{ fields.desc5.value }}';

$app_strings['LBL_CRON_LAST_RUN'] = 'Última execução bem-sucedida';
$app_strings['LBL_CRON_LAST_USER_TO_RUN'] = 'Último utilizador a executar os agendadores';
$app_strings['LBL_LAST_RUN_VALUE'] = '{{ fields.lastRun.value }}';
$app_strings['LBL_LAST_USER_RUN_VALUE'] = '{{ fields.user.value }}';
$app_strings['LBL_RUN_USER_INVALID'] = 'Este utilizador não faz parte da definição de configuração `allowed_cron_users`. Por isso, a última execução não foi bem-sucedida';
$app_strings['LBL_SCHEDULERS_NEVER_RUN'] = 'Os agendadores nunca foram executados.';
$app_strings['LBL_MARKETING_ITEMS_PER_RUN'] = 'Itens de marketing de campanha por execução';
$app_strings['LBL_EMAILS_PER_RUN'] = 'Emails de campanha por execução';
$app_strings['LBL_TRACKERS_ENABLED'] = 'Rastreadores ativados';
$app_strings['LBL_TRACKER_LINKS_ENABLED'] = 'Ligações de rastreadores ativadas';

$app_strings['LBL_MARKETING_ITEMS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_marketing_items_per_run.value }}';
$app_strings['LBL_EMAILS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_per_run.value }}';
$app_strings['LBL_EMAILS_MAX_RETRIES'] = 'Máximo de tentativas de emails de campanha';
$app_strings['LBL_EMAILS_MAX_RETRIES_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_max_retries.value }}';
$app_strings['LBL_EMAILS_THRESHOLD'] = 'Limite de erros de emails de campanha por lote';
$app_strings['LBL_EMAILS_THRESHOLD_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_threshold.value }}';
$app_strings['LBL_TRACKERS_ENABLED_DYNAMIC_LABEL'] = '{{ fields.trackers_enabled.value }}';
$app_strings['LBL_UNSUBSCRIBE'] = 'Cancelar subscrição';
$app_strings['LBL_INACTIVE'] = 'Inativa';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'Gráficos e subpainéis a apresentar atualmente dados gerados a partir de emails de teste.';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'Tipo de armazenamento de ficheiros não definido para o campo. Não foi possível carregar o ficheiro.';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'O tipo de armazenamento de ficheiros não é válido para o campo. Não foi possível carregar o ficheiro.';
$app_strings['LBL_UPLOAD'] = 'Carregar';
$app_strings['LBL_UPLOAD_FAILED'] = 'O carregamento falhou. Tente novamente mais tarde';
$app_strings['LBL_UPLOADING'] = 'A carregar';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'Carregar a partir de ficheiros';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Anexar documentos';
$app_strings['LBL_FILE_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'Clique ou arraste um ficheiro para aqui para carregar';
$app_strings['LBL_ATTACHMENTS_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'Arraste e largue um ficheiro aqui para carregar';
$app_strings['LBL_SOME_ATTACHMENTS_FAILED'] = 'Falhou o carregamento de alguns anexos. Consulte os registos para mais informações.';
$app_strings['LBL_UPLOAD_IMAGE'] = 'Carregar imagem';
$app_strings['LBL_DOWNLOAD_IMAGE'] = 'Descarregar imagem';
$app_strings['LBL_PREVIEW_IMAGE'] = 'Pré-visualizar imagem';
$app_strings['LBL_UPLOAD_IMAGE_DESCRIPTION'] = 'Clique ou arraste uma imagem para aqui para carregar';
$app_strings['LBL_INVALID_PROCESS_OPTIONS'] = 'Opções de processo inválidas. Consulte os registos para mais informações.';
$app_strings['LBL_TEMPORARY'] = 'Temporário';
$app_strings['LBL_MAX_FILE_SIZE_EXCEEDED'] = 'O ficheiro excede o tamanho máximo permitido.';
$app_strings['LBL_UNSUPPORTED_IMAGE_TYPE'] = 'O tipo de imagem não é suportado.';
$app_strings['LBL_UNSUPPORTED_FILE_TYPE'] = 'O tipo de ficheiro não é suportado.';
$app_strings['LBL_UNSUPPORTED_IMAGE_FILE_TYPE'] = 'Este tipo de imagem não é suportado.';
$app_strings['LBL_MALWARE_DETECTED'] = 'Foi detetado malware no ficheiro carregado. O carregamento foi rejeitado.';

$app_strings['LBL_DEFAULT_OUTBOUND_NOT_SET'] = 'Não foi possível obter o email de saída predefinido';
$app_strings['LBL_SMTP_UNABLE_TO_CONNECT']='Não foi possível ligar ao servidor SMTP com as definições atuais do email de saída.';
$app_strings['LBL_DEFAULT_OUTBOUND_NOT_CONFIGURED'] = 'A conta de email de saída não está configurada corretamente.';

$app_strings['LBL_CRON_UNRECOMMENDED_USER'] = 'Está atualmente a executar como root, o que NÃO é recomendado. Pretende continuar (y,n)? ';
$app_strings['LBL_UNKNOWN_USER'] = 'Utilizador desconhecido';

$app_strings['LBL_DRAFTS'] = 'Rascunhos';
$app_strings['LBL_DRAFT_ITEM_LAST_MODIFIED'] = '{{fields.date_modified.value}}';
$app_strings['LBL_DRAFT_ITEM_TO_EMPTY'] = 'Sem destinatário(s)';
$app_strings['LBL_DRAFT_ITEM_TO'] = '{{fields.to_addrs_names.valueList|filter:primary=true:attributeKey=name}}';
$app_strings['LBL_DRAFT_ITEM_TO_ICON'] = '{{fields.to_icon_type.value}}';
$app_strings['LBL_DRAFTS_TOTAL'] = '{{fields.count.value}}';
$app_strings['LBL_DRAFTS_DELETED_SUCCESSFULLY'] = 'Rascunhos eliminados com sucesso.';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'Rascunho eliminado com sucesso.';
$app_strings['LBL_DRAFTS_DELETED_UNSUCCESSFULLY'] = 'Os rascunhos não foram eliminados. Consulte os registos para mais informações.';
$app_strings['LBL_DRAFT_DELETED_UNSUCCESSFULLY'] = 'O rascunho não foi eliminado. Consulte os registos para mais informações.';
$app_strings['LBL_OPEN_DRAFT'] = 'Abrir rascunho';
$app_strings['LBL_DELETE_DRAFT'] = 'Eliminar rascunho';
$app_strings['LBL_UNABLE_TO_GET_DRAFT_ID'] = 'Não foi possível obter o ID do rascunho.';
$app_strings['LBL_UNABLE_TO_DELETE_DRAFT'] = 'Não foi possível eliminar o rascunho.';
$app_strings['LBL_EMAIL_NOT_DRAFT'] = 'O email já não é um rascunho.';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'Rascunho eliminado com sucesso.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'Não pode eliminar a última revisão de um documento.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Não foi possível encontrar o documento para eliminar a revisão; nenhum ID de documento fornecido.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Não foi possível encontrar a revisão do documento a eliminar; nenhum ID de registo fornecido.';
$app_strings['LBL_DELETE_REVISION_CONFIRM'] = 'Tem a certeza de que pretende eliminar esta revisão?';
$app_strings['LBL_DOCUMENT_NOT_FOUND'] = 'Documento não encontrado.';
$app_strings['LBL_EMAIL_ATTACHMENT_DOCUMENT_DELETED'] = 'Um ou mais documentos anexados foram eliminados e não podem ser enviados.';
$app_strings['LBL_EMAIL_ATTACHMENT_NOT_ACCESSIBLE'] = 'Não tem acesso a um ou mais anexos, pelo que o email não foi enviado.';

$app_strings['LBL_DISMISS_INVALID_STATUS'] = 'Este registo não pode ser descartado enquanto ainda estiver em curso.';
$app_strings['LBL_DISMISS_FAILED'] = 'Falha ao descartar. Tente novamente.';
$app_strings['LBL_RERUN_NOT_ELIGIBLE'] = 'Este registo não é elegível para nova execução. Pode não ter terminado com falhas ou a nova execução pode não ser suportada.';
$app_strings['LBL_RETRY_FAILED_NOT_ELIGIBLE'] = 'Este registo não é elegível para nova tentativa. Pode não ter terminado com falhas ou a nova tentativa pode não ser suportada.';
$app_strings['LBL_ASYNC_TASK_UNSUPPORTED_MODULE'] = 'Este módulo não suporta ações de tarefas assíncronas.';
$app_strings['LBL_RERUN_SUCCESS'] = 'A tarefa foi recolocada na fila e será reiniciada desde o início.';
$app_strings['LBL_RETRY_FAILED_SUCCESS'] = 'Os itens com falha foram recolocados na fila para processamento.';

$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_SIBLING_RUNNING'] = 'Não é possível executar esta migração enquanto "Migrar sincronização de utilizadores do Google Calendar" estiver pendente / em execução.';
$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_USERS_SIBLING_RUNNING'] = 'Não é possível executar esta migração enquanto "Migrar sincronização do Google Calendar" estiver pendente / em execução.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'Não pode eliminar a última revisão de um documento.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Não foi possível encontrar o documento para eliminar a revisão; nenhum ID de documento fornecido.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Não foi possível encontrar a revisão do documento a eliminar; nenhum ID de registo fornecido.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'Não pode eliminar a última revisão de um documento.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Não foi possível encontrar o documento para eliminar a revisão; nenhum ID de documento fornecido.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Não foi possível encontrar a revisão do documento a eliminar; nenhum ID de registo fornecido.';

$app_list_strings['email_import_timeframe_start_dom'] = [
    '-1 year' => '1 ano',
    '-6 months' => '6 meses',
    '-3 months' => '3 meses',
    '-30 days' => '30 dias',
    '-15 days' => '15 dias',
    '-5 days' => '5 dias',
    '-1 days' => '1 dia',
    '0 days' => '0 dias',
];

$app_strings['LBL_NOT_AUTHORIZED'] = 'Não autorizado';

$app_strings['LBL_AUTOFILL_MISSING_RELATE_MODULE'] = 'Falha no preenchimento automático: o módulo relacionado não está configurado.';
$app_strings['LBL_AUTOFILL_MISSING_RELATE_ID'] = 'Falha no preenchimento automático: nenhum registo relacionado selecionado.';
$app_strings['LBL_AUTOFILL_MISSING_UPDATE_FIELDS'] = 'Falha no preenchimento automático: nenhum campo configurado para atualização.';

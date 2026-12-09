<?php
/**
 *
 * SugarCRM Community Edition is a customer relationship management program developed by
 * SugarCRM, Inc. Copyright (C) 2004-2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SalesAgility Ltd.
 * Copyright (C) 2011 - 2019 SalesAgility Ltd.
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

$mod_strings = array(
    'LBL_REPLY_ADDR' => 'Endereço de "Responder a": ',
    'LBL_REPLY_NAME' => 'Nome de "Responder a": ',

    'LBL_MODULE_NAME' => 'Marketing por email',
    'LBL_MODULE_TITLE' => 'Marketing por email: entrada',
    'LBL_LIST_FORM_TITLE' => 'Campanhas de Marketing por email',
    'LBL_NAME' => 'Nome',
    'LBL_LIST_NAME' => 'Nome',
    'LBL_LIST_FROM_ADDR' => 'Email do remetente',
    'LBL_LIST_DATE_START' => 'Data de início',
    'LBL_LIST_TEMPLATE_NAME' => 'Modelo de email',
    'LBL_LIST_STATUS' => 'Situação',
    'LBL_STATUS' => 'Situação',
    'LBL_QUEUEING_STATUS' => 'Estado da fila',
    'LBL_STATUS_TEXT' => 'Situação:',
    'LBL_TEMPLATE_NAME' => 'Nome do modelo',
    'LBL_DATE_ENTERED' => 'Data de entrada',
    'LBL_DATE_MODIFIED' => 'Data de alteração',
    'LBL_MODIFIED' => 'Alterado por: ',
    'LBL_CREATED' => 'Criado por: ',
    'LBL_MESSAGE_FOR' => 'Enviar mensagem para:',

    'LBL_FROM_NAME' => 'Nome do remetente: ',
    'LBL_FROM_ADDR' => 'Endereço de email do remetente: ',
    'LBL_DATE_START' => 'Data de início',
    'LBL_SEND_DATE' => 'Data de envio',
    'LBL_SCHEDULED_START_DATE' => 'Data de execução agendada',
    'LBL_CHECK_DUPLICATE' => 'Tratamento de duplicados',
    'LBL_TIME_START' => 'Hora de início',
    'LBL_START_DATE_TIME' => 'Data e hora de início: ',
    'LBL_TEMPLATE' => 'Modelo de email: ',
    'LBL_TEMPLATE_SELECTED' => 'Modelo',

    'LBL_MODIFIED_BY' => 'Alterado por: ',
    'LBL_CREATED_BY' => 'Criado por: ',

    'LNK_NEW_CAMPAIGN' => 'Criar campanha',
    'LNK_CAMPAIGN_LIST' => 'Campanhas',
    'LBL_RELATED_CAMPAIGN' => 'Campanha relacionada',
    'LNK_NEW_PROSPECT_LIST' => 'Criar lista de alvos',
    'LNK_PROSPECT_LIST_LIST' => 'Listas de alvos',
    'LNK_NEW_PROSPECT' => 'Criar alvo',
    'LNK_PROSPECT_LIST' => 'Alvos',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Marketing por email',
    'LBL_CREATE_EMAIL_TEMPLATE' => 'Criar',
    'LBL_EDIT_EMAIL_TEMPLATE' => 'Editar',
    'LBL_FROM_MAILBOX' => 'Caixa de correio de',
    'LBL_FROM_MAILBOX_NAME' => 'Usar caixa de correio:',
    'LBL_OUTBOUND_EMAIL_ACCOUNT_NAME' => 'Conta de saída de correio:',
    'LBL_FROM' => 'De',
    'LBL_PROSPECT_LIST_SUBPANEL_TITLE' => 'Listas de alvos',
    'LBL_ALL_PROSPECT_LISTS' => 'Selecionar para escolher todas as listas de alvos na campanha.',
    'LBL_RELATED_PROSPECT_LISTS' => 'Todas as listas de alvos relacionadas com esta mensagem.',
    'LBL_PROSPECT_LIST_NAME' => 'Nome da lista de alvos',
    'LBL_TARGET_LISTS' => 'Lista(s) de alvos',

    'LBL_LIST_PROSPECT_LIST_NAME' => 'Listas de alvos',
    'LBL_MODULE_SEND_TEST' => 'Campanha: enviar teste',
    'LBL_MODULE_SEND_EMAILS' => 'Campanha: Enviar email',
    'LBL_SCHEDULE_MESSAGE_TEST' => 'Por favor, selecione as mensagens de campanha que gostaria de enviar como teste:',
    'LBL_SCHEDULE_MESSAGE_EMAILS' => 'Por favor, selecione as mensagens de campanha para as quais gostaria de agendar o envio em determinada data e hora:',
    'LBL_SCHEDULE_BUTTON_TITLE' => 'Enviar',
    'LBL_SEND_BUTTON_LABEL' => 'Enviar',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Agendar',
    'LBL_ERROR_ON_MARKETING' => 'Campo(s) obrigatório(s) em falta',

    'LBL_CAMPAIGN_ID' => 'ID da campanha',
    'LBL_OUTBOUND_EMAIL_ACOUNT_ID' => 'ID da conta de saída de correio',
    'LBL_EMAIL_TEMPLATE' => 'Modelo de e-mail',
    'LBL_PROSPECT_LISTS' => 'Listas de clientes potenciais',
    'LBL_OVERVIEW' => 'Básico',
    'LBL_EMAIL_CONFIG' => 'Definições de email',
    'LBL_CONFIGS' => 'DEFINIÇÕES',
    'LBL_EMAIL' => 'E-MAIL',
    'LBL_BODY' => 'Corpo',
    'LBL_MARKETING_TYPE' => 'Tipo de marketing',
    'LBL_SURVEY' => 'Inquérito',
    'LBL_SCHEDULE' => 'Agendar',
    'LBL_RESUME' => 'Retomar',
    'LBL_PAUSE_REASON' => 'Motivo da pausa',
    'LBL_DELETE_TEST_ENTRIES' => 'Eliminar entradas de teste',
    'LBL_UNSCHEDULE' => 'Cancelar agendamento',
    'LBL_ABORT' => 'Abortar',
    'LBL_USERS' => 'Utilizadores',
    'LBL_SEND_TEST_EMAIL' => 'Enviar email de teste',
    'LBL_SELECT_RECORDS_WITH_EMAILS' => 'Selecione registos com emails',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Fila de mensagens',
    'LBL_SCHEDULED_START_DATE_HELP' => 'O envio será processado em lotes. Isto pode demorar minutos/horas.',
    'LBL_TARGET_LISTS_HELP' => 'Destinatários de marketing. Os destinatários nas listas de supressão da campanha serão bloqueados.',
    'LBL_STATUS_DRAFT_NOT_SEND_HELP' => 'O processo de marketing só começará quando agendado.',
    'LBL_TYPE_MARKETING_HELP' => 'Os destinatários estão sujeitos à validação de opt-out.',
    'LBL_TYPE_LEGACY_HELP' => 'Este é um registo de email de marketing legado e existe para fins de dados históricos.',
    'LBL_TYPE_TRANSACTIONAL_HELP' => 'Os destinatários NÃO estão sujeitos à validação de opt-out.',

    'LBL_SCHEDULER_WIDGET' => 'Diagnóstico do email de marketing',
    'LBL_OOTB_SEND_EMAIL_TO_QUEUE' => 'Colocar emails da campanha em fila',
    'LBL_OOTB_BOUNCE' => 'Executar processo noturno de tratamento de emails de campanha devolvidos',
    'LBL_OOTB_SEND_EMAIL_FROM_QUEUE' => 'Enviar emails da campanha',
    'LBL_SCHEDULERS' => 'Agendadores',
    'LBL_INBOUND_EMAIL' => 'E-mail de entrada',

    'LBL_TRACKERS_ENABLED' => 'Rastreadores ativados',
    'LBL_TRACKER_LINKS_ENABLED' => 'Ligações de rastreadores ativadas',
    'LBL_TRACKERS_ENABLED_FOOTNOTE' => 'Quando ativado, as ligações serão substituídas por ligações de rastreio que monitorizam os cliques.',
    'LBL_TRACKERS_DISABLED_FOOTNOTE' => 'Quando desativado, as ligações NÃO serão substituídas por ligações de rastreio que monitorizam os cliques.',
    'LBL_TRACKERS_DISABLED_GLOBALLY_FOOTNOTE' => 'Rastreadores desativados globalmente. As visualizações e os cliques nos emails não serão registados.',
    'LBL_HAS_TEST_DATA' => 'Tem dados de teste',
);

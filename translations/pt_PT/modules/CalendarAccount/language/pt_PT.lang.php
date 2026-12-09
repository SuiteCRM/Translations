<?php
/**
 * SuiteCRM is a customer relationship management program developed by SuiteCRM Ltd.
 * Copyright (C) 2025 SuiteCRM Ltd.
 *
 * This program is free software; you can redistribute it and/or modify it under
 * the terms of the GNU Affero General Public License version 3 as published by the
 * Free Software Foundation with the addition of the following permission added
 * to Section 15 as permitted in Section 7(a): FOR ANY PART OF THE COVERED WORK
 * IN WHICH THE COPYRIGHT IS OWNED BY SUITECRM, SUITECRM DISCLAIMS THE
 * WARRANTY OF NON INFRINGEMENT OF THIRD PARTY RIGHTS.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT
 * ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS
 * FOR A PARTICULAR PURPOSE. See the GNU Affero General Public License for more
 * details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 *
 * In accordance with Section 7(b) of the GNU Affero General Public License
 * version 3, these Appropriate Legal Notices must retain the display of the
 * "Supercharged by SuiteCRM" logo. If the display of the logos is not reasonably
 * feasible for technical reasons, the Appropriate Legal Notices must display
 * the words "Supercharged by SuiteCRM".
 */

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$mod_strings = [
    // System fields
    'LBL_ASSIGNED_TO_ID' => 'ID do utilizador atribuído',
    'LBL_ASSIGNED_TO_NAME' => 'Atribuído a',
    'LBL_DATE_ENTERED' => 'Data de criação',
    'LBL_DATE_MODIFIED' => 'Data de alteração',
    'LBL_MODIFIED' => 'Alterado por',
    'LBL_MODIFIED_NAME' => 'Alterado por (nome)',
    'LBL_CREATED' => 'Criado por',
    'LBL_CREATED_USER' => 'Criado pelo utilizador',
    'LBL_MODIFIED_USER' => 'Alterado pelo utilizador',
    'LBL_DESCRIPTION' => 'Descrição',
    'LBL_DELETED' => 'Eliminado',

    // Security groups
    'LBL_SECURITYGROUPS' => 'Grupos de segurança',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Grupos de segurança',

    // List view labels
    'LBL_LIST_NAME' => 'Nome',
    'LBL_LIST_DELETE' => 'Eliminar',
    'LBL_EDIT_BUTTON' => 'Editar',
    'LBL_REMOVE' => 'Remover',
    'LBL_ASCENDING' => 'Ascendente',
    'LBL_DESCENDING' => 'Descendente',

    // Email opt-in labels
    'LBL_OPT_IN' => 'Consentir',
    'LBL_OPT_IN_PENDING_EMAIL_NOT_SENT' => 'Confirmação de consentimento pendente, confirmação de consentimento não enviada',
    'LBL_OPT_IN_PENDING_EMAIL_SENT' => 'Confirmação de consentimento pendente, confirmação de consentimento enviada',
    'LBL_OPT_IN_CONFIRMED' => 'Consentiu',

    // Subpanel titles
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Ver histórico',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Atividades',
    'LBL_CALENDARACCOUNT_SUBPANEL_TITLE' => 'Contas de calendário',
    'LBL_MEETINGS_SUBPANEL_TITLE' => 'Reuniões sincronizadas',

    // Import links
    'LNK_IMPORT_CALENDARACCOUNT' => 'Importar contas de calendário',

    // Additional menu links
    'LNK_LIST_CREATE_NEW_GROUP' => 'Criar grupo',
    'LNK_LIST_CREATE_NEW_PERSONAL' => 'Criar conta de calendário pessoal',
    'LNK_LIST_INBOUND_EMAILS' => 'Emails de entrada',
    'LNK_LIST_OUTBOUND_EMAILS' => 'Emails de saída',
    'LNK_LIST_EXTERNAL_OAUTH_PROVIDERS' => 'Fornecedores externos OAuth',
    'LNK_LIST_EXTERNAL_OAUTH_CONNECTIONS' => 'Ligações OAuth externas',

    // Basic module labels
    'LBL_MODULE_NAME' => 'Contas de calendário',
    'LBL_MODULE_TITLE' => 'Contas de calendário',
    'LBL_LIST_FORM_TITLE' => 'Lista de contas de calendário',
    'LBL_SEARCH_FORM_TITLE' => 'Pesquisar contas de calendário',
    'LBL_NEW_FORM_TITLE' => 'Nova conta de calendário',
    'LBL_HOMEPAGE_TITLE' => 'As minhas contas de calendário',

    // Navigation links
    'LNK_NEW_RECORD' => 'Criar conta de calendário',
    'LNK_LIST' => 'Ver contas de calendário',

    // Standard fields
    'LBL_NAME' => 'Nome',
    'LBL_ID' => 'ID',
    'LBL_TYPE' => 'Tipo',
    'LBL_SOURCE' => 'Origem do calendário',

    // OAuth2 Fields
    'LBL_OAUTH_CONNECTION' => 'Ligação OAuth',
    'LBL_CONNECT_OAUTH' => 'Ligar OAuth',

    // Basic Auth Fields
    'LBL_USERNAME' => 'Nome de utilizador',
    'LBL_PASSWORD' => 'Senha',
    'LBL_SERVER_URL' => 'URL do servidor',
    'LBL_TEST_CONNECTION' => 'Testar ligação',

    // API Key Fields
    'LBL_API_KEY' => 'Chave de API',
    'LBL_API_ENDPOINT' => 'Endpoint da API',
    'LBL_VALIDATE_API' => 'Validar API',

    // Calendar User Fields
    'LBL_CALENDAR_USER_ID' => 'ID do utilizador do calendário',
    'LBL_CALENDAR_USER_NAME' => 'Utilizador do calendário',
    'LBL_CALENDAR_USER' => 'Utilizador do calendário',

    // Auth Actions
    'LBL_AUTH_ACTIONS' => 'Ações de autenticação',

    // Panel Labels
    'LBL_SYNC_STATUS' => 'Estado da sincronização',

    // Connection Status Fields
    'LBL_LAST_CONNECTION_STATUS' => 'Teste bem-sucedido',
    'LBL_LAST_CONNECTION_TEST' => 'Último teste de ligação',
    'LBL_LAST_SYNC_ATTEMPT_DATE' => 'Última tentativa de sincronização',
    'LBL_LAST_SYNC_ATTEMPT_STATUS' => 'Estado da sincronização',
    'LBL_LAST_SYNC_ATTEMPT_MESSAGE' => 'Mensagem de sincronização',
    'LBL_LAST_SYNC_DATE' => 'Última data de sincronização',
    'LBL_EXTERNAL_CALENDAR_ID' => 'ID do calendário externo',
    'LBL_DUPLICATE_EXTERNAL_CALENDAR' => 'Este calendário externo já está ligado à conta',

    // Sync Actions
    'LBL_SYNC_NOW' => 'Sincronizar agora',
    'LBL_SYNC_NOW_TITLE' => 'Sincronizar agora esta conta de calendário',
    'LBL_SYNC_NOW_CONFIRM' => 'Tem a certeza de que pretende sincronizar agora esta conta de calendário?',
    'LBL_NO_ACCOUNT_ID' => 'Não foi indicado nenhum ID de conta de calendário',
    'LBL_SYNCING' => 'A sincronizar...',
    'LBL_NETWORK_ERROR' => 'Ocorreu um erro de rede ao sincronizar a conta de calendário. Tente novamente.',
    'LBL_UNKNOWN' => 'Desconhecido',
    'LBL_NOW' => 'agora',
    'LBL_SYNC_SUCCESS' => 'Sincronização do calendário concluída com sucesso',
    'LBL_SYNC_FAILED' => 'Falha na sincronização',
    'LBL_SYNC_FAILED_DEFAULT' => 'A sincronização do calendário falhou. Verifique os registos para obter detalhes.',
    'LBL_SYNC_RESPONSE_ERROR' => 'Ocorreu um erro ao processar a resposta de sincronização. Verifique os registos para obter detalhes.',
    'LBL_SYNC_IN_PROGRESS' => 'Sincronização já em curso. Aguarde...',
    'LBL_SYNC_IN_PROGRESS_MESSAGE' => 'A sincronizar eventos do calendário. Isto pode demorar algum tempo...',
    'LBL_PLEASE_WAIT' => 'Aguarde',
    // Permission and validation messages
    'LBL_NO_ACCESS' => 'Não tem permissão para executar esta ação.',
    'LBL_ALREADY_HAS_PERSONAL_ACCOUNT' => 'Este utilizador já possui uma conta de calendário pessoal.',
    'LBL_ADMIN_ONLY_GROUP_ACCOUNT' => 'Apenas os administradores podem criar contas de calendário de grupo.',
    'LBL_CALENDAR_USER_OWNERSHIP_REQUIRED' => 'Apenas os administradores podem criar ou editar contas de calendário de outros utilizadores.',

    // Authentication validation messages
    'LBL_OAUTH_CONNECTION_REQUIRED' => 'Selecione primeiro uma ligação OAuth.',
    'LBL_BASIC_AUTH_FIELDS_REQUIRED' => 'Preencha todos os campos básicos de autenticação (nome de utilizador, palavra-passe, URL do servidor).',
    'LBL_API_KEY_REQUIRED' => 'Introduza uma chave de API.',
    'LBL_USING_SAVED_API_KEY' => 'A utilizar a chave de API guardada anteriormente.',
    'LBL_UNKNOWN_AUTH_METHOD' => 'Método de autenticação desconhecido',
    'LBL_SELECT_CALENDAR_SOURCE_FIRST' => 'Selecione primeiro uma origem de calendário.',

    // Connection test messages
    'LBL_CALENDAR' => 'Agenda',
    'LBL_SUCCESSFUL' => 'Com sucesso',
    'LBL_FAILED' => 'Falhou',
    'LBL_CONNECTION_TEST' => 'Teste de ligação',
    'LBL_YES' => 'Sim',
    'LBL_NO' => 'Não',
    'LBL_FOUND_CALENDARS' => 'Encontrados {count} calendários.',
    'LBL_CONNECTION_TEST_RESPONSE_ERROR' => 'Ocorreu um erro ao processar a resposta do teste de ligação. Verifique os registos para obter detalhes.',
    'LBL_CONNECTION_TEST_HTTP_ERROR' => 'O teste de ligação falhou com o estado HTTP',
    'LBL_CONNECTION_NETWORK_ERROR' => 'Ocorreu um erro de rede ao testar a ligação ao calendário. Tente novamente.',
    'LBL_CONNECTION_TEST_SUCCESS_MESSAGE' => 'O teste de ligação foi concluído com sucesso.<br>As suas credenciais são válidas e o calendário está acessível.',
    'LBL_DUPLICATE_CALENDAR_ERROR' => 'Este calendário já está ligado à conta',

    // Authentication method error messages
    'LBL_AUTH_METHOD_ERROR' => 'Erro ao determinar o método de autenticação',
    'LBL_AUTH_METHOD_PARSE_ERROR' => 'Erro ao analisar a resposta do método de autenticação',
    'LBL_AUTH_METHOD_GET_ERROR' => 'Erro ao obter o método de autenticação da origem',

    // Dialog labels
    'LBL_NOTIFICATION' => 'Notificação',
    'LBL_CONFIRM' => 'Confirmar',
    'LBL_ARE_YOU_SURE' => 'Tem a certeza?',

    // Sync status enum translations
    'LBL_SYNC_STATUS_IN_PROGRESS' => 'Em andamento',
    'LBL_SYNC_STATUS_SUCCESS' => 'Sucesso',
    'LBL_SYNC_STATUS_WARNING' => 'Alerta',
    'LBL_SYNC_STATUS_ERROR' => 'Erro',

    // Sync message enum translations
    'LBL_SYNC_MSG_SYNC_COMPLETE' => 'Todas as reuniões sincronizadas.',
    'LBL_SYNC_MSG_UP_TO_DATE' => 'Não há novas reuniões para sincronizar.',
    'LBL_SYNC_MSG_MEETINGS_FAILED' => 'Algumas reuniões falharam na sincronização. Verifique os registos.',
    'LBL_SYNC_MSG_SYNC_PARTIAL' => 'Algumas reuniões foram sincronizadas. Outras estão pendentes devido a limites.',
    'LBL_SYNC_MSG_SYNC_ERROR' => 'Erro de sincronização. Verifique os registos.',
    'LBL_SYNC_MSG_TOKEN_EXPIRED' => 'Chave de autenticação expirada.',
    'LBL_SYNC_MSG_CONNECTION_ERROR' => 'Erro de ligação.',
    'LBL_SYNC_MSG_CALENDAR_NOT_FOUND' => 'Calendário não encontrado.',

    // Relationship labels
    'LBL_MEETINGS' => 'Reuniões',
];
<?php
/**
 * SuiteCRM is a customer relationship management program developed by SuiteCRM Ltd.
 * Copyright (C) 2026 SuiteCRM Ltd.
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

/**
 * Shared language labels for all async task modules.
 * Module-specific labels (module name strings, action confirmation/success messages)
 * are defined in each module's own language file, where they override these defaults.
 *
 * This file is automatically merged into inheriting modules by LanguageManager
 * when VardefManager::createVardef() lists 'asynctask' in the templates array.
 */
$mod_strings = [

    // Standard record field labels
    'LBL_ASSIGNED_TO_ID' => 'ID do utilizador atribuído',
    'LBL_ASSIGNED_TO_NAME' => 'Atribuído a',
    'LBL_ID' => 'ID',
    'LBL_DATE_ENTERED' => 'Data de criação',
    'LBL_DATE_MODIFIED' => 'Data de alteração',
    'LBL_MODIFIED' => 'Alterado por',
    'LBL_MODIFIED_NAME' => 'Alterado por (nome)',
    'LBL_CREATED' => 'Criado por',
    'LBL_DESCRIPTION' => 'Descrição',
    'LBL_DELETED' => 'Eliminado',
    'LBL_NAME' => 'Nome',
    'LBL_CREATED_USER' => 'Criado pelo utilizador',
    'LBL_MODIFIED_USER' => 'Alterado pelo utilizador',
    'LBL_LIST_NAME' => 'Nome',
    'LBL_EDIT_BUTTON' => 'Editar',
    'LBL_REMOVE' => 'Remover',
    'LBL_LIST_DELETE' => 'Eliminar',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Ver histórico',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Atividades',

    // Async task field labels
    'LBL_DATA' => 'Dados',
    'LBL_TYPE' => 'Tipo',
    'LBL_ESTIMATED_RUN_TIME' => 'Estimativa do tempo de execução',
    'LBL_STATUS' => 'Situação',
    'LBL_SERVICE_KEY' => 'Chave de serviço',
    'LBL_LAST_RUN_DATETIME' => 'Última execução',
    'LBL_ATTACHMENTS' => 'Anexos',
    'LBL_PHASE' => 'Fase',
    'LBL_OWNER' => 'Proprietário',

    // Progress field labels
    'LBL_PROGRESS' => 'Progresso',
    'LBL_PROGRESS_PERCENT' => 'Percentagem',
    'LBL_PROGRESS_COMPLETED' => 'Concluído',
    'LBL_PROGRESS_FAILED' => 'Falhou',
    'LBL_PROGRESS_PERCENT_TPL' => '{{fields.progress.attributes.percent|default:-}}% ({{fields.progress.attributes.completed|default:-}} successful, {{fields.progress.attributes.failed|default:-}} failed / {{fields.progress.attributes.total|default:-}} total)',
    'LBL_PROGRESS_NOT_STARTED' => 'Não iniciado',
    'LBL_PROGRESS_QUEUING_TPL' => 'Em fila: {{fields.progress.attributes.total|default:0}} itens na fila',

    // Action labels — button text (shared across modules)
    'LBL_RETRY' => 'Tentar novamente',
    'LBL_RERUN' => 'Executar novamente',
    'LBL_DISMISS' => 'Rejeitar',
    'LBL_DELETE' => 'Eliminar',
    'LBL_DELETE_COMPLETED_CONFIRMATION' => 'Tem a certeza de que pretende eliminar esta tarefa concluída?',
    'LBL_DELETE_COMPLETED_WITH_FAILURES_CONFIRMATION' => 'Esta tarefa foi concluída com falhas. Eliminá-la irá remover todos os dados da tarefa, incluindo os detalhes dos itens que falharam. Tem a certeza de que pretende continuar?',
    'LBL_DELETE_FAILED_CONFIRMATION' => 'Esta tarefa falhou. Eliminá-la irá remover todos os dados da tarefa, incluindo os detalhes do erro. Tem a certeza de que pretende continuar?',

    // Retry action messages (shared — generic phrasing)
    'LBL_RETRY_CONFIRMATION' => 'Tem a certeza de que pretende tentar novamente? Isto irá recolocar na fila todos os itens que falharam para processamento.',
    'LBL_RETRY_SUCCESS' => 'Os itens que falharam foram recolocados na fila para processamento.',

    // Retry-failed action messages (shared)
    'LBL_RETRY_FAILED' => 'Repetir os que falharam',
    'LBL_RETRY_FAILED_CONFIRMATION' => 'Tem a certeza de que pretende tentar novamente? Isto irá recolocar na fila todos os itens que falharam para processamento.',
    'LBL_RETRY_FAILED_SUCCESS' => 'Os itens que falharam foram recolocados na fila para processamento.',

    // Capability flag field labels
    'LBL_ALLOW_FAILURE_RETRY_ACTION' => 'Permitir a ação de repetição após falha',
    'LBL_ALLOW_FAILURE_RERUN_ACTION' => 'Permitir a ação de nova execução após falha',

    // Subpanel
    'LBL_FAILED_ITEMS' => 'Itens que falharam',
    'LBL_COMPLETED_ITEMS' => 'Itens concluídos',
];

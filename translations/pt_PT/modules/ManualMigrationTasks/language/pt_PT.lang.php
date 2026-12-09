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
 * along with this program.  If not, see http://www.gnu.org/licenses.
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
 * Module-specific labels for ManualMigrationTasks.
 * Shared async task labels are inherited from the asynctask template language file.
 */
$mod_strings = [

    // Module naming
    'LBL_LIST_FORM_TITLE' => 'Lista de migrações',
    'LBL_MODULE_NAME' => 'Migrações',
    'LBL_MODULE_TITLE' => 'Migrações',
    'LBL_HOMEPAGE_TITLE' => 'As minhas migrações',
    'LNK_NEW_RECORD' => 'Criar migrações',
    'LNK_LIST' => 'Ver migrações',
    'LBL_SEARCH_FORM_TITLE' => 'Pesquisar migrações',
    'LBL_NEW_FORM_TITLE' => 'Novas migrações',

    // Module-specific trigger action
    'LBL_RUN_MIGRATION' => 'Executar migração',
    'LBL_RUN_MIGRATION_CONFIRMATION' => 'Tem a certeza de que pretende executar esta migração?',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'Tem a certeza de que pretende voltar a executar esta migração desde o início? Todos os itens existentes serão removidos e a migração será reiniciada.',
    'LBL_RERUN_SUCCESS' => 'A migração foi recolocada na fila e será reiniciada desde o início.',
    'LBL_DISMISS_CONFIRMATION' => 'Tem a certeza de que pretende descartar esta tarefa de migração? Isto irá removê-la, bem como todos os dados associados.',
    'LBL_DISMISS_SUCCESS' => 'Tarefa de migração descartada com sucesso.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Esta migração é executada em segundo plano através do worker da fila de mensagens. Processa os itens em lotes e não bloqueia a interface.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Esta migração é executada imediatamente quando acionada. Processa todos os itens num único pedido e pode demorar mais tempo em conjuntos de dados grandes.',


    // Messenger setup widget
    'LBL_MESSENGER_SETUP' => 'Configuração de tarefas em segundo plano',
    'LBL_MESSENGER_SETUP_DESC1' => 'As tarefas de migração são processadas em segundo plano.',
    'LBL_MESSENGER_SETUP_DESC2' => 'Para garantir que estas tarefas são concluídas com sucesso, certifique-se de que um worker do Symfony Messenger está em execução.',
    'LBL_MESSENGER_SETUP_DESC3' => 'Sem um worker ativo, as tarefas permanecerão no estado "Pendente".',
    'LBL_MESSENGER_SETUP_DOC_LINK' => 'Ver guia de configuração (Supervisor, systemd, Cron)',
];

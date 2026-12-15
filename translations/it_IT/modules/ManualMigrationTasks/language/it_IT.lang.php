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
    'LBL_LIST_FORM_TITLE' => 'Elenco migrazioni',
    'LBL_MODULE_NAME' => 'Migrazioni',
    'LBL_MODULE_TITLE' => 'Migrazioni',
    'LBL_HOMEPAGE_TITLE' => 'Le mie migrazioni',
    'LNK_NEW_RECORD' => 'Crea migrazioni',
    'LNK_LIST' => 'Visualizza migrazioni',
    'LBL_SEARCH_FORM_TITLE' => 'Cerca migrazioni',
    'LBL_NEW_FORM_TITLE' => 'Nuove migrazioni',

    // Module-specific trigger action
    'LBL_RUN_MIGRATION' => 'Esegui migrazione',
    'LBL_RUN_MIGRATION_CONFIRMATION' => 'Vuoi davvero eseguire questa migrazione?',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'Vuoi davvero rieseguire questa migrazione da zero? Tutti gli elementi esistenti verranno rimossi e la migrazione ripartirà.',
    'LBL_RERUN_SUCCESS' => 'La migrazione è stata rimessa in coda e ripartirà dall\'inizio.',
    'LBL_DISMISS_CONFIRMATION' => 'Vuoi davvero ignorare questa attività di migrazione? Verranno rimossi l\'attività e tutti i dati associati.',
    'LBL_DISMISS_SUCCESS' => 'Attività di migrazione ignorata correttamente.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Questa migrazione viene eseguita in background tramite il worker della coda dei messaggi. Elabora gli elementi in batch e non blocca l\'interfaccia.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Questa migrazione viene eseguita immediatamente quando viene avviata. Elabora tutti gli elementi in una singola richiesta e potrebbe richiedere più tempo per grandi quantità di dati.',


    // Messenger setup widget
    'LBL_MESSENGER_SETUP' => 'Configurazione delle attività in background',
    'LBL_MESSENGER_SETUP_DESC1' => 'Le attività di migrazione vengono elaborate in background.',
    'LBL_MESSENGER_SETUP_DESC2' => 'Per assicurarti che queste attività vengano completate correttamente, verifica che un worker Symfony Messenger sia in esecuzione.',
    'LBL_MESSENGER_SETUP_DESC3' => 'Senza un worker attivo, le attività resteranno nello stato "In sospeso".',
    'LBL_MESSENGER_SETUP_DOC_LINK' => 'Visualizza la guida alla configurazione (Supervisor, systemd, Cron)',
];

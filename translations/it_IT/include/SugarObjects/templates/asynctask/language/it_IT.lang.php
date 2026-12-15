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
    'LBL_ASSIGNED_TO_ID' => 'Id Utente Assegnato',
    'LBL_ASSIGNED_TO_NAME' => 'Assegnato a:',
    'LBL_ID' => 'ID',
    'LBL_DATE_ENTERED' => 'Data Creazione',
    'LBL_DATE_MODIFIED' => 'Data Modifica',
    'LBL_MODIFIED' => 'Modificato Da',
    'LBL_MODIFIED_NAME' => 'Modificato da Nome',
    'LBL_CREATED' => 'Creato da',
    'LBL_DESCRIPTION' => 'Descrizione',
    'LBL_DELETED' => 'Eliminato',
    'LBL_NAME' => 'Nome',
    'LBL_CREATED_USER' => 'Creato dall\'utente',
    'LBL_MODIFIED_USER' => 'Modificato dall\'utente',
    'LBL_LIST_NAME' => 'Nome Contatto',
    'LBL_EDIT_BUTTON' => 'Modifica',
    'LBL_REMOVE' => 'Cancella',
    'LBL_LIST_DELETE' => 'Cancella',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Vedi log cambiamenti',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Attività',

    // Async task field labels
    'LBL_DATA' => 'Dati',
    'LBL_TYPE' => 'Tipo',
    'LBL_ESTIMATED_RUN_TIME' => 'Stima del tempo di esecuzione',
    'LBL_STATUS' => 'Stato',
    'LBL_SERVICE_KEY' => 'Chiave del servizio',
    'LBL_LAST_RUN_DATETIME' => 'Ultima esecuzione',
    'LBL_ATTACHMENTS' => 'Allegati',
    'LBL_PHASE' => 'Fase',
    'LBL_OWNER' => 'Proprietario',

    // Progress field labels
    'LBL_PROGRESS' => 'Avanzamento',
    'LBL_PROGRESS_PERCENT' => 'Percentuale',
    'LBL_PROGRESS_COMPLETED' => 'Completato',
    'LBL_PROGRESS_FAILED' => 'Fallito',
    'LBL_PROGRESS_PERCENT_TPL' => '{{fields.progress.attributes.percent|default:-}}% ({{fields.progress.attributes.completed|default:-}} successful, {{fields.progress.attributes.failed|default:-}} failed / {{fields.progress.attributes.total|default:-}} total)',
    'LBL_PROGRESS_NOT_STARTED' => 'Non avviato',
    'LBL_PROGRESS_QUEUING_TPL' => 'In coda: {{fields.progress.attributes.total|default:0}} elementi accodati',

    // Action labels — button text (shared across modules)
    'LBL_RETRY' => 'Riprova',
    'LBL_RERUN' => 'Riesegui',
    'LBL_DISMISS' => 'Chiudere',
    'LBL_DELETE' => 'Elimina',
    'LBL_DELETE_COMPLETED_CONFIRMATION' => 'Vuoi davvero eliminare questa attività completata?',
    'LBL_DELETE_COMPLETED_WITH_FAILURES_CONFIRMATION' => 'Questa attività è stata completata con errori. Eliminandola verranno rimossi tutti i dati dell\'attività, inclusi i dettagli degli elementi con errori. Vuoi procedere?',
    'LBL_DELETE_FAILED_CONFIRMATION' => 'Questa attività non è riuscita. Eliminandola verranno rimossi tutti i dati dell\'attività, inclusi i dettagli degli errori. Vuoi procedere?',

    // Retry action messages (shared — generic phrasing)
    'LBL_RETRY_CONFIRMATION' => 'Vuoi davvero riprovare? Tutti gli elementi con errori verranno rimessi in coda per l\'elaborazione.',
    'LBL_RETRY_SUCCESS' => 'Gli elementi con errori sono stati rimessi in coda per l\'elaborazione.',

    // Retry-failed action messages (shared)
    'LBL_RETRY_FAILED' => 'Riprova quelli con errori',
    'LBL_RETRY_FAILED_CONFIRMATION' => 'Vuoi davvero riprovare? Tutti gli elementi con errori verranno rimessi in coda per l\'elaborazione.',
    'LBL_RETRY_FAILED_SUCCESS' => 'Gli elementi con errori sono stati rimessi in coda per l\'elaborazione.',

    // Capability flag field labels
    'LBL_ALLOW_FAILURE_RETRY_ACTION' => 'Consenti l\'azione di nuovo tentativo in caso di errore',
    'LBL_ALLOW_FAILURE_RERUN_ACTION' => 'Consenti l\'azione di riesecuzione in caso di errore',

    // Subpanel
    'LBL_FAILED_ITEMS' => 'Elementi con errori',
    'LBL_COMPLETED_ITEMS' => 'Elementi completati',
];

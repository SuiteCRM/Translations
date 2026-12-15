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
    'LBL_ASSIGNED_TO_ID' => 'Id atribuit utilizatorului',
    'LBL_ASSIGNED_TO_NAME' => 'Atrbuit lui',
    'LBL_ID' => 'ID-ul',
    'LBL_DATE_ENTERED' => 'Data intrare',
    'LBL_DATE_MODIFIED' => 'Data modificare',
    'LBL_MODIFIED' => 'Modificat de',
    'LBL_MODIFIED_NAME' => 'Modificat de Nume',
    'LBL_CREATED' => 'Creat de',
    'LBL_DESCRIPTION' => 'Descriere: ',
    'LBL_DELETED' => 'Șters',
    'LBL_NAME' => 'Nume: ',
    'LBL_CREATED_USER' => 'Creat de utilizator',
    'LBL_MODIFIED_USER' => 'Modificat de utilizator',
    'LBL_LIST_NAME' => 'Prenume',
    'LBL_EDIT_BUTTON' => 'Editați',
    'LBL_REMOVE' => 'Înlătură',
    'LBL_LIST_DELETE' => 'Ștergeți',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Vezi istoric',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activitati',

    // Async task field labels
    'LBL_DATA' => 'Date',
    'LBL_TYPE' => 'Tip',
    'LBL_ESTIMATED_RUN_TIME' => 'Durată estimată de execuție',
    'LBL_STATUS' => 'Status',
    'LBL_SERVICE_KEY' => 'Cheie serviciu',
    'LBL_LAST_RUN_DATETIME' => 'Ultima rulare',
    'LBL_ATTACHMENTS' => 'Atașamente',
    'LBL_PHASE' => 'Fază',
    'LBL_OWNER' => 'Propietar',

    // Progress field labels
    'LBL_PROGRESS' => 'Progres',
    'LBL_PROGRESS_PERCENT' => 'Procent',
    'LBL_PROGRESS_COMPLETED' => 'Finalizat',
    'LBL_PROGRESS_FAILED' => 'Eșuat',
    'LBL_PROGRESS_PERCENT_TPL' => '{{fields.progress.attributes.percent|default:-}}% ({{fields.progress.attributes.completed|default:-}} successful, {{fields.progress.attributes.failed|default:-}} failed / {{fields.progress.attributes.total|default:-}} total)',
    'LBL_PROGRESS_NOT_STARTED' => 'Neînceput',
    'LBL_PROGRESS_QUEUING_TPL' => 'Punere în coadă: {{fields.progress.attributes.total|default:0}} elemente în coadă',

    // Action labels — button text (shared across modules)
    'LBL_RETRY' => 'Reîncearcă',
    'LBL_RERUN' => 'Re-rulează',
    'LBL_DISMISS' => 'Renunță',
    'LBL_DELETE' => 'Ștergeți',
    'LBL_DELETE_COMPLETED_CONFIRMATION' => 'Sigur doriți să ștergeți această sarcină finalizată?',
    'LBL_DELETE_COMPLETED_WITH_FAILURES_CONFIRMATION' => 'Această sarcină s-a finalizat cu erori. Ștergerea ei va elimina toate datele sarcinii, inclusiv detaliile elementelor eșuate. Sigur doriți să continuați?',
    'LBL_DELETE_FAILED_CONFIRMATION' => 'Această sarcină a eșuat. Ștergerea ei va elimina toate datele sarcinii, inclusiv detaliile erorilor. Sigur doriți să continuați?',

    // Retry action messages (shared — generic phrasing)
    'LBL_RETRY_CONFIRMATION' => 'Sigur doriți să reîncercați? Toate elementele eșuate vor fi repuse în coadă pentru procesare.',
    'LBL_RETRY_SUCCESS' => 'Elementele eșuate au fost repuse în coadă pentru procesare.',

    // Retry-failed action messages (shared)
    'LBL_RETRY_FAILED' => 'Reîncercare eșuată',
    'LBL_RETRY_FAILED_CONFIRMATION' => 'Sigur doriți să reîncercați? Toate elementele eșuate vor fi repuse în coadă pentru procesare.',
    'LBL_RETRY_FAILED_SUCCESS' => 'Elementele eșuate au fost repuse în coadă pentru procesare.',

    // Capability flag field labels
    'LBL_ALLOW_FAILURE_RETRY_ACTION' => 'Permite acțiunea de reîncercare după eșec',
    'LBL_ALLOW_FAILURE_RERUN_ACTION' => 'Permite acțiunea de re-rulare după eșec',

    // Subpanel
    'LBL_FAILED_ITEMS' => 'Elemente eșuate',
    'LBL_COMPLETED_ITEMS' => 'Elemente finalizate',
];

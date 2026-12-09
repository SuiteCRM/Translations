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
    'LBL_ASSIGNED_TO_ID' => 'ID przydzielonego użytkownika',
    'LBL_ASSIGNED_TO_NAME' => 'Przypisany Do',
    'LBL_ID' => 'ID',
    'LBL_DATE_ENTERED' => 'Data utworzenia',
    'LBL_DATE_MODIFIED' => 'Data Modyfikacji',
    'LBL_MODIFIED' => 'Zmodyfikowane przez',
    'LBL_MODIFIED_NAME' => 'Nazwa użytkownika modyfikującego',
    'LBL_CREATED' => 'Utworzone przez',
    'LBL_DESCRIPTION' => 'Opis',
    'LBL_DELETED' => 'Usunięte',
    'LBL_NAME' => 'Nazwa',
    'LBL_CREATED_USER' => 'Utworzony przez Użytkownika',
    'LBL_MODIFIED_USER' => 'Zmodyfikowany przez użytkownika',
    'LBL_LIST_NAME' => 'Nazwa dokument',
    'LBL_EDIT_BUTTON' => 'Edytuj',
    'LBL_REMOVE' => 'Usuń',
    'LBL_LIST_DELETE' => 'Usuń',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Przeglądaj historię',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Działania',

    // Async task field labels
    'LBL_DATA' => 'Dane',
    'LBL_TYPE' => 'Typ',
    'LBL_ESTIMATED_RUN_TIME' => 'Szacowany czas wykonania',
    'LBL_STATUS' => 'Status',
    'LBL_SERVICE_KEY' => 'Klucz usługi',
    'LBL_LAST_RUN_DATETIME' => 'Ostatnie uruchomienie',
    'LBL_ATTACHMENTS' => 'Załączniki',
    'LBL_PHASE' => 'Faza',
    'LBL_OWNER' => 'Właściciel',

    // Progress field labels
    'LBL_PROGRESS' => 'Postęp',
    'LBL_PROGRESS_PERCENT' => 'Procent',
    'LBL_PROGRESS_COMPLETED' => 'Zakończone',
    'LBL_PROGRESS_FAILED' => 'Nieudany',
    'LBL_PROGRESS_PERCENT_TPL' => '{{fields.progress.attributes.percent|default:-}}% ({{fields.progress.attributes.completed|default:-}} successful, {{fields.progress.attributes.failed|default:-}} failed / {{fields.progress.attributes.total|default:-}} total)',
    'LBL_PROGRESS_NOT_STARTED' => 'Nie rozpoczęto',
    'LBL_PROGRESS_QUEUING_TPL' => 'Kolejkowanie: {{fields.progress.attributes.total|default:0}} elementów w kolejce',

    // Action labels — button text (shared across modules)
    'LBL_RETRY' => 'Ponów',
    'LBL_RERUN' => 'Uruchom ponownie',
    'LBL_DISMISS' => 'Odrzuć',
    'LBL_DELETE' => 'Usuń',
    'LBL_DELETE_COMPLETED_CONFIRMATION' => 'Czy na pewno chcesz usunąć to zakończone zadanie?',
    'LBL_DELETE_COMPLETED_WITH_FAILURES_CONFIRMATION' => 'To zadanie zakończyło się z błędami. Usunięcie go spowoduje usunięcie wszystkich danych zadania, w tym szczegółów elementów, które się nie powiodły. Czy na pewno chcesz kontynuować?',
    'LBL_DELETE_FAILED_CONFIRMATION' => 'To zadanie nie powiodło się. Usunięcie go spowoduje usunięcie wszystkich danych zadania, w tym szczegółów błędów. Czy na pewno chcesz kontynuować?',

    // Retry action messages (shared — generic phrasing)
    'LBL_RETRY_CONFIRMATION' => 'Czy na pewno chcesz ponowić? Spowoduje to ponowne zakolejkowanie wszystkich nieudanych elementów do przetworzenia.',
    'LBL_RETRY_SUCCESS' => 'Nieudane elementy zostały ponownie zakolejkowane do przetworzenia.',

    // Retry-failed action messages (shared)
    'LBL_RETRY_FAILED' => 'Ponów nieudane',
    'LBL_RETRY_FAILED_CONFIRMATION' => 'Czy na pewno chcesz ponowić? Spowoduje to ponowne zakolejkowanie wszystkich nieudanych elementów do przetworzenia.',
    'LBL_RETRY_FAILED_SUCCESS' => 'Nieudane elementy zostały ponownie zakolejkowane do przetworzenia.',

    // Capability flag field labels
    'LBL_ALLOW_FAILURE_RETRY_ACTION' => 'Zezwalaj na akcję ponowienia po błędzie',
    'LBL_ALLOW_FAILURE_RERUN_ACTION' => 'Zezwalaj na akcję ponownego uruchomienia po błędzie',

    // Subpanel
    'LBL_FAILED_ITEMS' => 'Nieudane elementy',
    'LBL_COMPLETED_ITEMS' => 'Zakończone elementy',
];

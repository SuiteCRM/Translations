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
    'LBL_ASSIGNED_TO_ID' => 'Zugewiesene Benutzer-ID',
    'LBL_ASSIGNED_TO_NAME' => 'Zugewiesen an',
    'LBL_ID' => 'ID',
    'LBL_DATE_ENTERED' => 'Datum erstellt',
    'LBL_DATE_MODIFIED' => 'Letzte Änderung',
    'LBL_MODIFIED' => 'Geändert von',
    'LBL_MODIFIED_NAME' => 'Geändert von Name',
    'LBL_CREATED' => 'Erstellt von:',
    'LBL_DESCRIPTION' => 'Beschreibung',
    'LBL_DELETED' => 'Gelöscht',
    'LBL_NAME' => 'Name',
    'LBL_CREATED_USER' => 'Erstellt von Benutzer:',
    'LBL_MODIFIED_USER' => 'Geändert von Benutzer',
    'LBL_LIST_NAME' => 'Name',
    'LBL_EDIT_BUTTON' => 'Bearbeiten',
    'LBL_REMOVE' => 'Entfernen',
    'LBL_LIST_DELETE' => 'Löschen',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Verlauf anzeigen',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Aktivitäten',

    // Async task field labels
    'LBL_DATA' => 'Daten',
    'LBL_TYPE' => 'Typ',
    'LBL_ESTIMATED_RUN_TIME' => 'Geschätzte Laufzeit',
    'LBL_STATUS' => 'Status',
    'LBL_SERVICE_KEY' => 'Dienstschlüssel',
    'LBL_LAST_RUN_DATETIME' => 'Letzte Ausführung',
    'LBL_ATTACHMENTS' => 'Anhänge',
    'LBL_PHASE' => 'Phase',
    'LBL_OWNER' => 'Besitzer',

    // Progress field labels
    'LBL_PROGRESS' => 'Fortschritt',
    'LBL_PROGRESS_PERCENT' => 'Prozent',
    'LBL_PROGRESS_COMPLETED' => 'Abgeschlossen',
    'LBL_PROGRESS_FAILED' => 'Fehler bei',
    'LBL_PROGRESS_PERCENT_TPL' => '{{fields.progress.attributes.percent|default:-}}% ({{fields.progress.attributes.completed|default:-}} successful, {{fields.progress.attributes.failed|default:-}} failed / {{fields.progress.attributes.total|default:-}} total)',
    'LBL_PROGRESS_NOT_STARTED' => 'Nicht gestartet',
    'LBL_PROGRESS_QUEUING_TPL' => 'Warteschlange: {{fields.progress.attributes.total|default:0}} Elemente eingereiht',

    // Action labels — button text (shared across modules)
    'LBL_RETRY' => 'Wiederholen',
    'LBL_RERUN' => 'Erneut ausführen',
    'LBL_DISMISS' => 'Verwerfen',
    'LBL_DELETE' => 'Löschen',
    'LBL_DELETE_COMPLETED_CONFIRMATION' => 'Sind Sie sicher, dass Sie diese abgeschlossene Aufgabe löschen möchten?',
    'LBL_DELETE_COMPLETED_WITH_FAILURES_CONFIRMATION' => 'Diese Aufgabe wurde mit Fehlern abgeschlossen. Beim Löschen werden alle Aufgabendaten einschließlich der Details zu fehlgeschlagenen Elementen entfernt. Sind Sie sicher, dass Sie fortfahren möchten?',
    'LBL_DELETE_FAILED_CONFIRMATION' => 'Diese Aufgabe ist fehlgeschlagen. Beim Löschen werden alle Aufgabendaten einschließlich der Fehlerdetails entfernt. Sind Sie sicher, dass Sie fortfahren möchten?',

    // Retry action messages (shared — generic phrasing)
    'LBL_RETRY_CONFIRMATION' => 'Sind Sie sicher, dass Sie es erneut versuchen möchten? Dadurch werden alle fehlgeschlagenen Elemente zur Verarbeitung erneut in die Warteschlange gestellt.',
    'LBL_RETRY_SUCCESS' => 'Fehlgeschlagene Elemente wurden zur Verarbeitung erneut in die Warteschlange gestellt.',

    // Retry-failed action messages (shared)
    'LBL_RETRY_FAILED' => 'Wiederholung fehlgeschlagen',
    'LBL_RETRY_FAILED_CONFIRMATION' => 'Sind Sie sicher, dass Sie es erneut versuchen möchten? Dadurch werden alle fehlgeschlagenen Elemente zur Verarbeitung erneut in die Warteschlange gestellt.',
    'LBL_RETRY_FAILED_SUCCESS' => 'Fehlgeschlagene Elemente wurden zur Verarbeitung erneut in die Warteschlange gestellt.',

    // Capability flag field labels
    'LBL_ALLOW_FAILURE_RETRY_ACTION' => 'Wiederholungsaktion bei Fehlern zulassen',
    'LBL_ALLOW_FAILURE_RERUN_ACTION' => 'Aktion "Erneut ausführen" bei Fehlern zulassen',

    // Subpanel
    'LBL_FAILED_ITEMS' => 'Fehlgeschlagene Elemente',
    'LBL_COMPLETED_ITEMS' => 'Abgeschlossene Elemente',
];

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
    'LBL_LIST_FORM_TITLE' => 'Lista migracji',
    'LBL_MODULE_NAME' => 'Migracje',
    'LBL_MODULE_TITLE' => 'Migracje',
    'LBL_HOMEPAGE_TITLE' => 'Moje migracje',
    'LNK_NEW_RECORD' => 'Utwórz migracje',
    'LNK_LIST' => 'Wyświetl migracje',
    'LBL_SEARCH_FORM_TITLE' => 'Szukaj migracji',
    'LBL_NEW_FORM_TITLE' => 'Nowe migracje',

    // Module-specific trigger action
    'LBL_RUN_MIGRATION' => 'Uruchom migrację',
    'LBL_RUN_MIGRATION_CONFIRMATION' => 'Czy na pewno chcesz uruchomić tę migrację?',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'Czy na pewno chcesz uruchomić tę migrację ponownie od zera? Wszystkie istniejące elementy zostaną usunięte, a migracja zostanie uruchomiona od nowa.',
    'LBL_RERUN_SUCCESS' => 'Migracja została ponownie umieszczona w kolejce i zostanie uruchomiona od początku.',
    'LBL_DISMISS_CONFIRMATION' => 'Czy na pewno chcesz odrzucić to zadanie migracji? Spowoduje to usunięcie go wraz ze wszystkimi powiązanymi danymi.',
    'LBL_DISMISS_SUCCESS' => 'Zadanie migracji zostało pomyślnie odrzucone.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Ta migracja działa w tle za pośrednictwem procesu obsługującego kolejkę komunikatów. Przetwarza elementy partiami i nie blokuje interfejsu.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Ta migracja uruchamia się natychmiast po wyzwoleniu. Przetwarza wszystkie elementy w jednym żądaniu i w przypadku dużych zbiorów danych może potrwać dłużej.',


    // Messenger setup widget
    'LBL_MESSENGER_SETUP' => 'Konfiguracja zadań w tle',
    'LBL_MESSENGER_SETUP_DESC1' => 'Zadania migracji są przetwarzane w tle.',
    'LBL_MESSENGER_SETUP_DESC2' => 'Aby zadania zakończyły się pomyślnie, upewnij się, że działa proces roboczy Symfony Messenger.',
    'LBL_MESSENGER_SETUP_DESC3' => 'Bez aktywnego procesu roboczego zadania pozostaną w stanie "Oczekujące".',
    'LBL_MESSENGER_SETUP_DOC_LINK' => 'Wyświetl przewodnik konfiguracji (Supervisor, systemd, Cron)',
];

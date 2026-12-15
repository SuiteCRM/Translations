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
 * Module-specific labels for Processes.
 * Shared async task labels are inherited from the asynctask template language file.
 */
$mod_strings = [

    // Module naming
    'LBL_LIST_FORM_TITLE' => 'Lista procesów',
    'LBL_MODULE_NAME' => 'Procesy',
    'LBL_MODULE_TITLE' => 'Procesy',
    'LBL_HOMEPAGE_TITLE' => 'Moje procesy',
    'LNK_NEW_RECORD' => 'Utwórz proces',
    'LNK_LIST' => 'Wyświetl procesy',
    'LBL_SEARCH_FORM_TITLE' => 'Szukaj procesów',
    'LBL_NEW_FORM_TITLE' => 'Nowy proces',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'Czy na pewno chcesz uruchomić ten proces ponownie od zera? Wszystkie istniejące elementy zostaną usunięte, a proces zostanie uruchomiony od nowa.',
    'LBL_RERUN_SUCCESS' => 'Proces został ponownie umieszczony w kolejce i zostanie uruchomiony od początku.',
    'LBL_DISMISS_CONFIRMATION' => 'Czy na pewno chcesz odrzucić ten proces? Spowoduje to usunięcie go wraz ze wszystkimi powiązanymi danymi.',
    'LBL_DISMISS_SUCCESS' => 'Proces został pomyślnie odrzucony.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Ten proces działa w tle za pośrednictwem procesu obsługującego kolejkę komunikatów. Przetwarza elementy partiami i nie blokuje interfejsu.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Ten proces uruchamia się natychmiast po wyzwoleniu. Przetwarza wszystkie elementy w jednym żądaniu i w przypadku dużych zbiorów danych może potrwać dłużej.',
];

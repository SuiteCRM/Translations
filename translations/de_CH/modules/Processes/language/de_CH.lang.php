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
    'LBL_LIST_FORM_TITLE' => 'Prozessliste',
    'LBL_MODULE_NAME' => 'Prozesse',
    'LBL_MODULE_TITLE' => 'Prozesse',
    'LBL_HOMEPAGE_TITLE' => 'Meine Prozesse',
    'LNK_NEW_RECORD' => 'Prozess erstellen',
    'LNK_LIST' => 'Prozesse anzeigen',
    'LBL_SEARCH_FORM_TITLE' => 'Prozesse suchen',
    'LBL_NEW_FORM_TITLE' => 'Neuer Prozess',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'Sind Sie sicher, dass Sie diesen Prozess von Grund auf erneut ausführen möchten? Alle vorhandenen Elemente werden entfernt und der Prozess wird neu gestartet.',
    'LBL_RERUN_SUCCESS' => 'Der Prozess wurde erneut in die Warteschlange gestellt und wird von Anfang an neu gestartet.',
    'LBL_DISMISS_CONFIRMATION' => 'Sind Sie sicher, dass Sie diesen Prozess verwerfen möchten? Er wird mit allen zugehörigen Daten entfernt.',
    'LBL_DISMISS_SUCCESS' => 'Prozess erfolgreich verworfen.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Dieser Prozess läuft im Hintergrund über den Worker der Nachrichtenwarteschlange. Er verarbeitet Elemente in Stapeln und blockiert die Benutzeroberfläche nicht.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Dieser Prozess wird sofort ausgeführt, wenn er ausgelöst wird. Er verarbeitet alle Elemente in einer einzigen Anfrage und kann bei großen Datenmengen länger dauern.',
];

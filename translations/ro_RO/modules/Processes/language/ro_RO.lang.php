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
    'LBL_LIST_FORM_TITLE' => 'Listă procese',
    'LBL_MODULE_NAME' => 'Procese',
    'LBL_MODULE_TITLE' => 'Procese',
    'LBL_HOMEPAGE_TITLE' => 'Procesele mele',
    'LNK_NEW_RECORD' => 'Creează proces',
    'LNK_LIST' => 'Vezi procesele',
    'LBL_SEARCH_FORM_TITLE' => 'Caută procese',
    'LBL_NEW_FORM_TITLE' => 'Proces nou',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'Sigur doriți să reexecutați acest proces de la zero? Toate elementele existente vor fi eliminate și procesul va reporni.',
    'LBL_RERUN_SUCCESS' => 'Procesul a fost reintrodus în coadă și va reporni de la început.',
    'LBL_DISMISS_CONFIRMATION' => 'Sigur doriți să închideți acest proces? Aceasta va elimina procesul și toate datele asociate.',
    'LBL_DISMISS_SUCCESS' => 'Procesul a fost închis cu succes.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Acest proces rulează în fundal prin procesul de lucru al cozii de mesaje. Procesează elementele în loturi și nu blochează interfața.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Acest proces rulează imediat când este declanșat. Procesează toate elementele într-o singură cerere și poate dura mai mult pentru seturi mari de date.',
];

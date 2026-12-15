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
    'LBL_LIST_FORM_TITLE' => 'Elenco processi',
    'LBL_MODULE_NAME' => 'Processi',
    'LBL_MODULE_TITLE' => 'Processi',
    'LBL_HOMEPAGE_TITLE' => 'I miei processi',
    'LNK_NEW_RECORD' => 'Crea processo',
    'LNK_LIST' => 'Visualizza processi',
    'LBL_SEARCH_FORM_TITLE' => 'Cerca processi',
    'LBL_NEW_FORM_TITLE' => 'Nuovo processo',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'Vuoi davvero rieseguire questo processo da zero? Tutti gli elementi esistenti verranno rimossi e il processo ripartirà.',
    'LBL_RERUN_SUCCESS' => 'Il processo è stato rimesso in coda e ripartirà dall\'inizio.',
    'LBL_DISMISS_CONFIRMATION' => 'Vuoi davvero ignorare questo processo? Verranno rimossi il processo e tutti i dati associati.',
    'LBL_DISMISS_SUCCESS' => 'Processo ignorato correttamente.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Questo processo viene eseguito in background tramite il worker della coda dei messaggi. Elabora gli elementi in batch e non blocca l\'interfaccia.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Questo processo viene eseguito immediatamente quando viene avviato. Elabora tutti gli elementi in una singola richiesta e potrebbe richiedere più tempo per grandi quantità di dati.',
];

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
    'LBL_LIST_FORM_TITLE' => 'Listă migrări',
    'LBL_MODULE_NAME' => 'Migrări',
    'LBL_MODULE_TITLE' => 'Migrări',
    'LBL_HOMEPAGE_TITLE' => 'Migrările mele',
    'LNK_NEW_RECORD' => 'Creează migrări',
    'LNK_LIST' => 'Vezi migrările',
    'LBL_SEARCH_FORM_TITLE' => 'Caută migrări',
    'LBL_NEW_FORM_TITLE' => 'Migrări noi',

    // Module-specific trigger action
    'LBL_RUN_MIGRATION' => 'Rulează migrarea',
    'LBL_RUN_MIGRATION_CONFIRMATION' => 'Sigur doriți să rulați această migrare?',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'Sigur doriți să reexecutați această migrare de la zero? Toate elementele existente vor fi eliminate și migrarea va reporni.',
    'LBL_RERUN_SUCCESS' => 'Migrarea a fost reintrodusă în coadă și va reporni de la început.',
    'LBL_DISMISS_CONFIRMATION' => 'Sigur doriți să închideți această sarcină de migrare? Aceasta va elimina sarcina și toate datele asociate.',
    'LBL_DISMISS_SUCCESS' => 'Sarcina de migrare a fost închisă cu succes.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Această migrare rulează în fundal prin procesul de lucru al cozii de mesaje. Procesează elementele în loturi și nu blochează interfața.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Această migrare rulează imediat când este declanșată. Procesează toate elementele într-o singură cerere și poate dura mai mult pentru seturi mari de date.',


    // Messenger setup widget
    'LBL_MESSENGER_SETUP' => 'Configurare sarcini în fundal',
    'LBL_MESSENGER_SETUP_DESC1' => 'Sarcinile de migrare sunt procesate în fundal.',
    'LBL_MESSENGER_SETUP_DESC2' => 'Pentru a vă asigura că aceste sarcini se finalizează cu succes, asigurați-vă că un worker Symfony Messenger este în execuție.',
    'LBL_MESSENGER_SETUP_DESC3' => 'Fără un worker activ, sarcinile vor rămâne în starea „În așteptare”.',
    'LBL_MESSENGER_SETUP_DOC_LINK' => 'Vezi ghidul de configurare (Supervisor, systemd, Cron)',
];

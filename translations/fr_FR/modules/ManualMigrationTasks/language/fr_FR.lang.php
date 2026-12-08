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
    'LBL_LIST_FORM_TITLE' => 'Liste des migrations',
    'LBL_MODULE_NAME' => 'Migrations',
    'LBL_MODULE_TITLE' => 'Migrations',
    'LBL_HOMEPAGE_TITLE' => 'Mes migrations',
    'LNK_NEW_RECORD' => 'Créer des migrations',
    'LNK_LIST' => 'Afficher les migrations',
    'LBL_SEARCH_FORM_TITLE' => 'Rechercher des migrations',
    'LBL_NEW_FORM_TITLE' => 'Nouvelles migrations',

    // Module-specific trigger action
    'LBL_RUN_MIGRATION' => 'Exécuter la migration',
    'LBL_RUN_MIGRATION_CONFIRMATION' => 'Voulez-vous vraiment exécuter cette migration ?',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'Voulez-vous vraiment réexécuter cette migration depuis le début ? Tous les éléments existants seront supprimés et la migration redémarrera.',
    'LBL_RERUN_SUCCESS' => 'La migration a été remise en file d\'attente et redémarrera depuis le début.',
    'LBL_DISMISS_CONFIRMATION' => 'Voulez-vous vraiment abandonner cette tâche de migration ? Elle sera supprimée avec toutes les données associées.',
    'LBL_DISMISS_SUCCESS' => 'Tâche de migration abandonnée avec succès.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Cette migration s\'exécute en arrière-plan via le worker de la file de messages. Elle traite les éléments par lots et ne bloque pas l\'interface.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Cette migration s\'exécute immédiatement lorsqu\'elle est déclenchée. Elle traite tous les éléments en une seule requête et peut prendre plus de temps pour les grands jeux de données.',


    // Messenger setup widget
    'LBL_MESSENGER_SETUP' => 'Configuration des tâches en arrière-plan',
    'LBL_MESSENGER_SETUP_DESC1' => 'Les tâches de migration sont traitées en arrière-plan.',
    'LBL_MESSENGER_SETUP_DESC2' => 'Pour que ces tâches se terminent correctement, veuillez vous assurer qu\'un worker Symfony Messenger est en cours d\'exécution.',
    'LBL_MESSENGER_SETUP_DESC3' => 'Sans worker actif, les tâches resteront à l\'état « Pending ».',
    'LBL_MESSENGER_SETUP_DOC_LINK' => 'Afficher le guide de configuration (Supervisor, systemd, Cron)',
];

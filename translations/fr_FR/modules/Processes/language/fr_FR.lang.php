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
    'LBL_LIST_FORM_TITLE' => 'Liste des processus',
    'LBL_MODULE_NAME' => 'Processus',
    'LBL_MODULE_TITLE' => 'Processus',
    'LBL_HOMEPAGE_TITLE' => 'Mes processus',
    'LNK_NEW_RECORD' => 'Créer un processus',
    'LNK_LIST' => 'Afficher les processus',
    'LBL_SEARCH_FORM_TITLE' => 'Rechercher des processus',
    'LBL_NEW_FORM_TITLE' => 'Nouveau processus',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'Voulez-vous vraiment réexécuter ce processus depuis le début ? Tous les éléments existants seront supprimés et le processus redémarrera.',
    'LBL_RERUN_SUCCESS' => 'Le processus a été remis en file d\'attente et redémarrera depuis le début.',
    'LBL_DISMISS_CONFIRMATION' => 'Voulez-vous vraiment abandonner ce processus ? Il sera supprimé avec toutes les données associées.',
    'LBL_DISMISS_SUCCESS' => 'Processus abandonné avec succès.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Ce processus s\'exécute en arrière-plan via le worker de la file de messages. Il traite les éléments par lots et ne bloque pas l\'interface.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Ce processus s\'exécute immédiatement lorsqu\'il est déclenché. Il traite tous les éléments en une seule requête et peut prendre plus de temps pour les grands jeux de données.',
];

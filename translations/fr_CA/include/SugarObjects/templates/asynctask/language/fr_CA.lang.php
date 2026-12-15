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
    'LBL_ASSIGNED_TO_ID' => 'Id Utilisateur assigné',
    'LBL_ASSIGNED_TO_NAME' => 'Assigné à:',
    'LBL_ID' => 'ID',
    'LBL_DATE_ENTERED' => 'Date de création',
    'LBL_DATE_MODIFIED' => 'Date de modification',
    'LBL_MODIFIED' => 'Modifié Par',
    'LBL_MODIFIED_NAME' => 'Modifié par Nom',
    'LBL_CREATED' => 'Créé par',
    'LBL_DESCRIPTION' => 'Description:',
    'LBL_DELETED' => 'Supprimé',
    'LBL_NAME' => 'Nom',
    'LBL_CREATED_USER' => 'Créé par Utiliateur',
    'LBL_MODIFIED_USER' => 'Modifié Par Utilisateur',
    'LBL_LIST_NAME' => 'Nom',
    'LBL_EDIT_BUTTON' => 'Modifer',
    'LBL_REMOVE' => 'Supprimer',
    'LBL_LIST_DELETE' => 'Supprimer',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Historique et Activités terminées',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activités à réaliser',

    // Async task field labels
    'LBL_DATA' => 'Données',
    'LBL_TYPE' => 'Type',
    'LBL_ESTIMATED_RUN_TIME' => 'Durée d\'exécution estimée',
    'LBL_STATUS' => 'Statut',
    'LBL_SERVICE_KEY' => 'Clé de service',
    'LBL_LAST_RUN_DATETIME' => 'Dernière exécution',
    'LBL_ATTACHMENTS' => 'Fichiers joints',
    'LBL_PHASE' => 'Phase',
    'LBL_OWNER' => 'Propriétaire',

    // Progress field labels
    'LBL_PROGRESS' => 'Progression',
    'LBL_PROGRESS_PERCENT' => 'Pourcentage',
    'LBL_PROGRESS_COMPLETED' => 'Terminé',
    'LBL_PROGRESS_FAILED' => 'Échec',
    'LBL_PROGRESS_PERCENT_TPL' => '{{fields.progress.attributes.percent|default:-}}% ({{fields.progress.attributes.completed|default:-}} successful, {{fields.progress.attributes.failed|default:-}} failed / {{fields.progress.attributes.total|default:-}} total)',
    'LBL_PROGRESS_NOT_STARTED' => 'Non démarré',
    'LBL_PROGRESS_QUEUING_TPL' => 'Mise en file d\'attente : {{fields.progress.attributes.total|default:0}} éléments ajoutés',

    // Action labels — button text (shared across modules)
    'LBL_RETRY' => 'Réessayer',
    'LBL_RERUN' => 'Réexécuter',
    'LBL_DISMISS' => 'Rejeter',
    'LBL_DELETE' => 'Supprimer',
    'LBL_DELETE_COMPLETED_CONFIRMATION' => 'Voulez-vous vraiment supprimer cette tâche terminée ?',
    'LBL_DELETE_COMPLETED_WITH_FAILURES_CONFIRMATION' => 'Cette tâche s\'est terminée avec des échecs. Sa suppression effacera toutes les données de la tâche, y compris le détail des éléments en échec. Voulez-vous vraiment continuer ?',
    'LBL_DELETE_FAILED_CONFIRMATION' => 'Cette tâche a échoué. Sa suppression effacera toutes les données de la tâche, y compris le détail des erreurs. Voulez-vous vraiment continuer ?',

    // Retry action messages (shared — generic phrasing)
    'LBL_RETRY_CONFIRMATION' => 'Voulez-vous vraiment réessayer ? Tous les éléments en échec seront remis en file d\'attente pour traitement.',
    'LBL_RETRY_SUCCESS' => 'Les éléments en échec ont été remis en file d\'attente pour traitement.',

    // Retry-failed action messages (shared)
    'LBL_RETRY_FAILED' => 'Réessayer les échecs',
    'LBL_RETRY_FAILED_CONFIRMATION' => 'Voulez-vous vraiment réessayer ? Tous les éléments en échec seront remis en file d\'attente pour traitement.',
    'LBL_RETRY_FAILED_SUCCESS' => 'Les éléments en échec ont été remis en file d\'attente pour traitement.',

    // Capability flag field labels
    'LBL_ALLOW_FAILURE_RETRY_ACTION' => 'Autoriser l\'action de nouvelle tentative en cas d\'échec',
    'LBL_ALLOW_FAILURE_RERUN_ACTION' => 'Autoriser l\'action de réexécution en cas d\'échec',

    // Subpanel
    'LBL_FAILED_ITEMS' => 'Éléments en échec',
    'LBL_COMPLETED_ITEMS' => 'Éléments terminés',
];

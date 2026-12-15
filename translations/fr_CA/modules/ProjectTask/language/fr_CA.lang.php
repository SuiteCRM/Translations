<?php
/**
 *
 * SugarCRM Community Edition is a customer relationship management program developed by
 * SugarCRM, Inc. Copyright (C) 2004-2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SalesAgility Ltd.
 * Copyright (C) 2011 - 2019 SalesAgility Ltd.
 *
 * This program is free software; you can redistribute it and/or modify it under
 * the terms of the GNU Affero General Public License version 3 as published by the
 * Free Software Foundation with the addition of the following permission added
 * to Section 15 as permitted in Section 7(a): FOR ANY PART OF THE COVERED WORK
 * IN WHICH THE COPYRIGHT IS OWNED BY SUGARCRM, SUGARCRM DISCLAIMS THE WARRANTY
 * OF NON INFRINGEMENT OF THIRD PARTY RIGHTS.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT
 * ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS
 * FOR A PARTICULAR PURPOSE. See the GNU Affero General Public License for more
 * details.
 *
 * You should have received a copy of the GNU Affero General Public License along with
 * this program; if not, see http://www.gnu.org/licenses or write to the Free
 * Software Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA
 * 02110-1301 USA.
 *
 * You can contact SugarCRM, Inc. headquarters at 10050 North Wolfe Road,
 * SW2-130, Cupertino, CA 95014, USA. or at email address contact@sugarcrm.com.
 *
 * The interactive user interfaces in modified source and object code versions
 * of this program must display Appropriate Legal Notices, as required under
 * Section 5 of the GNU Affero General Public License version 3.
 *
 * In accordance with Section 7(b) of the GNU Affero General Public License version 3,
 * these Appropriate Legal Notices must retain the display of the "Powered by
 * SugarCRM" logo and "Supercharged by SuiteCRM" logo. If the display of the logos is not
 * reasonably feasible for technical reasons, the Appropriate Legal Notices must
 * display the words "Powered by SugarCRM" and "Supercharged by SuiteCRM".
 */

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$mod_strings = array(
    'LBL_MODULE_NAME' => 'Tâches Projet',
    'LBL_MODULE_TITLE' => 'Tâches Projet: Acceuil',

    'LBL_ID' => 'ID :',
    'LBL_PROJECT_TASK_ID' => 'Tâche Projet Id:',
    'LBL_PROJECT_ID' => 'Projet Id:',
    'LBL_DATE_ENTERED' => 'Date de création:',
    'LBL_DATE_MODIFIED' => 'Date Modification:',
    'LBL_ASSIGNED_USER_ID' => 'Affecté à (ID):',
    'LBL_MODIFIED_USER_ID' => 'Modifié par (ID):',
    'LBL_CREATED_BY' => 'Créé par:',
    'LBL_NAME' => 'Nom :',
    'LBL_STATUS' => 'Statut :',
    'LBL_DATE_DUE' => 'Date Échéance:',
    'LBL_TIME_DUE' => 'Heure Échéance:',
    'LBL_PREDECESSORS' => 'Prédécesseurs',
    'LBL_DATE_START' => 'Date de début:',
    'LBL_DATE_FINISH' => 'Date Fin:',
    'LBL_TIME_START' => 'Heure Début:',
    'LBL_TIME_FINISH' => 'Heure Fin:',
    'LBL_DURATION' => 'Durée :',
    'LBL_DURATION_UNIT' => 'Unité Durée:',
    'LBL_ACTUAL_DURATION' => 'Durée Réelle:',
    'LBL_PARENT_ID' => 'Projet:',
    'LBL_PARENT_TASK_ID' => 'Id Tâche Parent:',
    'LBL_PERCENT_COMPLETE' => 'Progression (%)',
    'LBL_PRIORITY' => 'Priorité :',
    'LBL_DESCRIPTION' => 'Notes:',
    'LBL_ORDER_NUMBER' => 'Tri:',
    'LBL_TASK_NUMBER' => 'Numéro Tâche:',
    'LBL_TASK_ID' => 'ID Tâche:',
    'LBL_MILESTONE_FLAG' => 'Jalon:',
    'LBL_ESTIMATED_EFFORT' => 'Effort Estimé (hrs):',
    'LBL_ACTUAL_EFFORT' => 'Effort Réel (hrs):',
    'LBL_UTILIZATION' => 'Avancement (%):',
    'LBL_DELETED' => 'Supprimé :',
    'LBL_IMPORT_PROJECT_TASKS' => 'Importer des projets',

    'LBL_LIST_NAME' => 'Nom',
    'LBL_LIST_PARENT_NAME' => 'Projet',
    'LBL_SEARCH_FORM_TITLE' => 'Recherche de tâches projet',
    'LBL_LIST_PERCENT_COMPLETE' => '% terminé',
    'LBL_LIST_STATUS' => 'Statut',
    'LBL_LIST_ASSIGNED_USER_ID' => 'Assigné à',
    'LBL_LIST_DATE_DUE' => 'Date Échéance',
    'LBL_LIST_PRIORITY' => 'Priorité',
    'LBL_LIST_CLOSE' => 'Fermer',
    'LBL_PROJECT_NAME' => 'Projet',
    'LBL_LIST_FORM_TITLE' => 'Liste des tâches projet',

    'LNK_NEW_PROJECT' => 'Créer un projet',
    'LNK_PROJECT_LIST' => 'Liste Projets',
    'LNK_NEW_PROJECT_TASK' => 'Créer une tâche projet',
    'LNK_PROJECT_TASK_LIST' => 'Tâches Projet',

    'LBL_LIST_MY_PROJECT_TASKS' => 'Mes Tâches Projet',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Tâches Projet',
    'LBL_NEW_FORM_TITLE' => 'Nouvelle Tâche Projet',

    'LBL_HISTORY_TITLE' => 'Historique',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activités à réaliser',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Historique et activités terminées',

    'LBL_ASSIGNED_USER_NAME' => 'Assigné à',
    'LBL_PARENT_NAME' => 'Nom Projet',
    'LBL_EDITLAYOUT' => 'Modifier Mise en Page' /*for 508 compliance fix*/,
    'LBL_PANEL_TIMELINE' => 'Échéancier',

    'LBL_SUBTASK' => 'Sous-Tâche',
    'LBL_LAG' => 'Décalage',
    'LBL_DAYS' => 'Jours',
    'LBL_HOURS' => 'Heure',
    'LBL_RELATIONSHIP_TYPE' => 'Type de relation',

    'LBL_ASCENDING' => 'Croissant',
    'LBL_DESCENDING' => 'Décroissant',
);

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
    'LBL_ASSIGNED_TO_ID' => 'Id de usuario asignado',
    'LBL_ASSIGNED_TO_NAME' => 'Asignado a',
    'LBL_ID' => 'ID',
    'LBL_DATE_ENTERED' => 'Fecha de Creación',
    'LBL_DATE_MODIFIED' => 'Fecha de Modificación',
    'LBL_MODIFIED' => 'Modificado Por',
    'LBL_MODIFIED_NAME' => 'Modificado por (nombre)',
    'LBL_CREATED' => 'Creado Por',
    'LBL_DESCRIPTION' => 'Descripción',
    'LBL_DELETED' => 'Eliminado',
    'LBL_NAME' => 'Nombre',
    'LBL_CREATED_USER' => 'Creado por el Usuario',
    'LBL_MODIFIED_USER' => 'Modificado por el Usuario',
    'LBL_LIST_NAME' => 'Nombre',
    'LBL_EDIT_BUTTON' => 'Editar',
    'LBL_REMOVE' => 'Quitar',
    'LBL_LIST_DELETE' => 'Eliminar',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Ver historial',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Actividades',

    // Async task field labels
    'LBL_DATA' => 'Datos',
    'LBL_TYPE' => 'Tipo',
    'LBL_ESTIMATED_RUN_TIME' => 'Tiempo de ejecución estimado',
    'LBL_STATUS' => 'Estado',
    'LBL_SERVICE_KEY' => 'Clave de servicio',
    'LBL_LAST_RUN_DATETIME' => 'Última ejecución',
    'LBL_ATTACHMENTS' => 'Archivos adjuntos',
    'LBL_PHASE' => 'Fase',
    'LBL_OWNER' => 'Propietario',

    // Progress field labels
    'LBL_PROGRESS' => 'Progreso',
    'LBL_PROGRESS_PERCENT' => 'Porcentaje',
    'LBL_PROGRESS_COMPLETED' => 'Completado',
    'LBL_PROGRESS_FAILED' => 'Fallido',
    'LBL_PROGRESS_PERCENT_TPL' => '{{fields.progress.attributes.percent|default:-}}% ({{fields.progress.attributes.completed|default:-}} correctos, {{fields.progress.attributes.failed|default:-}} fallidos / {{fields.progress.attributes.total|default:-}} en total)',
    'LBL_PROGRESS_NOT_STARTED' => 'No iniciado',
    'LBL_PROGRESS_QUEUING_TPL' => 'En cola: {{fields.progress.attributes.total|default:0}} elementos en cola',

    // Action labels — button text (shared across modules)
    'LBL_RETRY' => 'Reintentar',
    'LBL_RERUN' => 'Volver a ejecutar',
    'LBL_DISMISS' => 'Descartar',
    'LBL_DELETE' => 'Eliminar',
    'LBL_DELETE_COMPLETED_CONFIRMATION' => '¿Está seguro de que desea eliminar esta tarea completada?',
    'LBL_DELETE_COMPLETED_WITH_FAILURES_CONFIRMATION' => 'Esta tarea finalizó con errores. Al eliminarla se borrarán todos los datos de la tarea, incluidos los detalles de los elementos fallidos. ¿Está seguro de que desea continuar?',
    'LBL_DELETE_FAILED_CONFIRMATION' => 'Esta tarea ha fallado. Al eliminarla se borrarán todos los datos de la tarea, incluidos los detalles del error. ¿Está seguro de que desea continuar?',

    // Retry action messages (shared — generic phrasing)
    'LBL_RETRY_CONFIRMATION' => '¿Está seguro de que desea reintentar? Esto volverá a poner en cola todos los elementos fallidos para su procesamiento.',
    'LBL_RETRY_SUCCESS' => 'Los elementos fallidos se han vuelto a poner en cola para su procesamiento.',

    // Retry-failed action messages (shared)
    'LBL_RETRY_FAILED' => 'Reintento fallido',
    'LBL_RETRY_FAILED_CONFIRMATION' => '¿Está seguro de que desea reintentar? Esto volverá a poner en cola todos los elementos fallidos para su procesamiento.',
    'LBL_RETRY_FAILED_SUCCESS' => 'Los elementos fallidos se han vuelto a poner en cola para su procesamiento.',

    // Capability flag field labels
    'LBL_ALLOW_FAILURE_RETRY_ACTION' => 'Permitir acción de reintento de fallos',
    'LBL_ALLOW_FAILURE_RERUN_ACTION' => 'Permitir acción de nueva ejecución de fallos',

    // Subpanel
    'LBL_FAILED_ITEMS' => 'Elementos fallidos',
    'LBL_COMPLETED_ITEMS' => 'Elementos completados',
];

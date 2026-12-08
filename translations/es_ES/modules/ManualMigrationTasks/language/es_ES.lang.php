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
    'LBL_LIST_FORM_TITLE' => 'Lista de migraciones',
    'LBL_MODULE_NAME' => 'Migraciones',
    'LBL_MODULE_TITLE' => 'Migraciones',
    'LBL_HOMEPAGE_TITLE' => 'Mis migraciones',
    'LNK_NEW_RECORD' => 'Crear migraciones',
    'LNK_LIST' => 'Ver migraciones',
    'LBL_SEARCH_FORM_TITLE' => 'Buscar migraciones',
    'LBL_NEW_FORM_TITLE' => 'Nuevas migraciones',

    // Module-specific trigger action
    'LBL_RUN_MIGRATION' => 'Ejecutar migración',
    'LBL_RUN_MIGRATION_CONFIRMATION' => '¿Está seguro de que desea ejecutar esta migración?',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => '¿Está seguro de que desea volver a ejecutar esta migración desde cero? Se eliminarán todos los elementos existentes y la migración se reiniciará.',
    'LBL_RERUN_SUCCESS' => 'La migración se ha vuelto a poner en cola y se reiniciará desde el principio.',
    'LBL_DISMISS_CONFIRMATION' => '¿Está seguro de que desea descartar esta tarea de migración? Esto la eliminará junto con todos los datos asociados.',
    'LBL_DISMISS_SUCCESS' => 'La tarea de migración se ha descartado correctamente.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Esta migración se ejecuta en segundo plano a través del trabajador de la cola de mensajes. Procesa los elementos en lotes y no bloquea la interfaz de usuario.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Esta migración se ejecuta inmediatamente al activarse. Procesa todos los elementos en una sola solicitud y puede tardar más tiempo en conjuntos de datos grandes.',


    // Messenger setup widget
    'LBL_MESSENGER_SETUP' => 'Configuración de tareas en segundo plano',
    'LBL_MESSENGER_SETUP_DESC1' => 'Las tareas de migración se procesan en segundo plano.',
    'LBL_MESSENGER_SETUP_DESC2' => 'Para garantizar que estas tareas se completen correctamente, asegúrese de que haya un trabajador de Symfony Messenger en ejecución.',
    'LBL_MESSENGER_SETUP_DESC3' => 'Sin un trabajador activo, las tareas permanecerán en estado "Pendiente".',
    'LBL_MESSENGER_SETUP_DOC_LINK' => 'Ver guía de configuración (Supervisor, systemd, Cron)',
];

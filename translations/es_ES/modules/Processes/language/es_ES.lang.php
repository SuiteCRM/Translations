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
    'LBL_LIST_FORM_TITLE' => 'Lista de procesos',
    'LBL_MODULE_NAME' => 'Procesos',
    'LBL_MODULE_TITLE' => 'Procesos',
    'LBL_HOMEPAGE_TITLE' => 'Mis procesos',
    'LNK_NEW_RECORD' => 'Crear proceso',
    'LNK_LIST' => 'Ver procesos',
    'LBL_SEARCH_FORM_TITLE' => 'Buscar procesos',
    'LBL_NEW_FORM_TITLE' => 'Nuevo proceso',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => '¿Está seguro de que desea volver a ejecutar este proceso desde cero? Se eliminarán todos los elementos existentes y el proceso se reiniciará.',
    'LBL_RERUN_SUCCESS' => 'El proceso se ha vuelto a poner en cola y se reiniciará desde el principio.',
    'LBL_DISMISS_CONFIRMATION' => '¿Está seguro de que desea descartar este proceso? Esto eliminará el proceso y todos los datos asociados.',
    'LBL_DISMISS_SUCCESS' => 'Proceso descartado correctamente.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'Este proceso se ejecuta en segundo plano mediante el trabajador de la cola de mensajes. Procesa elementos por lotes y no bloquea la interfaz de usuario.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'Este proceso se ejecuta inmediatamente cuando se activa. Procesa todos los elementos en una sola solicitud y puede tardar más tiempo con grandes conjuntos de datos.',
];

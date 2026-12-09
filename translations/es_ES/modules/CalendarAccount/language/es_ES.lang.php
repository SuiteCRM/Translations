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

$mod_strings = [
    // System fields
    'LBL_ASSIGNED_TO_ID' => 'Id de usuario asignado',
    'LBL_ASSIGNED_TO_NAME' => 'Asignado a',
    'LBL_DATE_ENTERED' => 'Fecha de Creación',
    'LBL_DATE_MODIFIED' => 'Fecha de Modificación',
    'LBL_MODIFIED' => 'Modificado Por',
    'LBL_MODIFIED_NAME' => 'Nombre de quien modificó',
    'LBL_CREATED' => 'Creado Por',
    'LBL_CREATED_USER' => 'Creado por el Usuario',
    'LBL_MODIFIED_USER' => 'Modificado por el Usuario',
    'LBL_DESCRIPTION' => 'Descripción',
    'LBL_DELETED' => 'Eliminado',

    // Security groups
    'LBL_SECURITYGROUPS' => 'Grupos de Seguridad',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Grupos de Seguridad',

    // List view labels
    'LBL_LIST_NAME' => 'Nombre',
    'LBL_LIST_DELETE' => 'Eliminar',
    'LBL_EDIT_BUTTON' => 'Editar',
    'LBL_REMOVE' => 'Quitar',
    'LBL_ASCENDING' => 'Ascendente',
    'LBL_DESCENDING' => 'Descendente',

    // Email opt-in labels
    'LBL_OPT_IN' => 'Autorizar',
    'LBL_OPT_IN_PENDING_EMAIL_NOT_SENT' => 'Confirmación de Autorización pendiente, Confirmación de Autorización no enviada',
    'LBL_OPT_IN_PENDING_EMAIL_SENT' => 'Confirmación de Autorización pendiente, Confirmación de Autorización enviada',
    'LBL_OPT_IN_CONFIRMED' => 'Autorizado',

    // Subpanel titles
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Ver historial',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Actividades',
    'LBL_CALENDARACCOUNT_SUBPANEL_TITLE' => 'Cuentas de calendario',
    'LBL_MEETINGS_SUBPANEL_TITLE' => 'Reuniones sincronizadas',

    // Import links
    'LNK_IMPORT_CALENDARACCOUNT' => 'Importar cuentas de calendario',

    // Additional menu links
    'LNK_LIST_CREATE_NEW_GROUP' => 'Crear nuevo grupo',
    'LNK_LIST_CREATE_NEW_PERSONAL' => 'Crear cuenta de calendario personal',
    'LNK_LIST_INBOUND_EMAILS' => 'Correos entrantes',
    'LNK_LIST_OUTBOUND_EMAILS' => 'Correos salientes',
    'LNK_LIST_EXTERNAL_OAUTH_PROVIDERS' => 'Proveedores de OAuth externos',
    'LNK_LIST_EXTERNAL_OAUTH_CONNECTIONS' => 'Conexiones externas mediante OAuth',

    // Basic module labels
    'LBL_MODULE_NAME' => 'Cuentas de calendario',
    'LBL_MODULE_TITLE' => 'Cuentas de calendario',
    'LBL_LIST_FORM_TITLE' => 'Lista de cuentas de calendario',
    'LBL_SEARCH_FORM_TITLE' => 'Buscar cuentas de calendario',
    'LBL_NEW_FORM_TITLE' => 'Nueva cuenta de calendario',
    'LBL_HOMEPAGE_TITLE' => 'Mis cuentas de calendario',

    // Navigation links
    'LNK_NEW_RECORD' => 'Crear cuenta de calendario',
    'LNK_LIST' => 'Ver cuentas de calendario',

    // Standard fields
    'LBL_NAME' => 'Nombre',
    'LBL_ID' => 'ID',
    'LBL_TYPE' => 'Tipo',
    'LBL_SOURCE' => 'Origen del calendario',

    // OAuth2 Fields
    'LBL_OAUTH_CONNECTION' => 'Conexión OAuth',
    'LBL_CONNECT_OAUTH' => 'Conectar OAuth',

    // Basic Auth Fields
    'LBL_USERNAME' => 'Nombre de usuario',
    'LBL_PASSWORD' => 'Contraseña',
    'LBL_SERVER_URL' => 'URL del servidor',
    'LBL_TEST_CONNECTION' => 'Probar conexión',

    // API Key Fields
    'LBL_API_KEY' => 'Clave API',
    'LBL_API_ENDPOINT' => 'Punto de conexión de la API',
    'LBL_VALIDATE_API' => 'Validar API',

    // Calendar User Fields
    'LBL_CALENDAR_USER_ID' => 'ID de usuario de calendario',
    'LBL_CALENDAR_USER_NAME' => 'Usuario de calendario',
    'LBL_CALENDAR_USER' => 'Usuario de calendario',

    // Auth Actions
    'LBL_AUTH_ACTIONS' => 'Acciones de autenticación',

    // Panel Labels
    'LBL_SYNC_STATUS' => 'Estado de sincronización',

    // Connection Status Fields
    'LBL_LAST_CONNECTION_STATUS' => 'Prueba correcta',
    'LBL_LAST_CONNECTION_TEST' => 'Última prueba de conexión',
    'LBL_LAST_SYNC_ATTEMPT_DATE' => 'Último intento de sincronización',
    'LBL_LAST_SYNC_ATTEMPT_STATUS' => 'Estado de sincronización',
    'LBL_LAST_SYNC_ATTEMPT_MESSAGE' => 'Mensaje de sincronización',
    'LBL_LAST_SYNC_DATE' => 'Fecha de última sincronización',
    'LBL_EXTERNAL_CALENDAR_ID' => 'ID de calendario externo',
    'LBL_DUPLICATE_EXTERNAL_CALENDAR' => 'Este calendario externo ya está conectado a la cuenta',

    // Sync Actions
    'LBL_SYNC_NOW' => 'Sincronizar ahora',
    'LBL_SYNC_NOW_TITLE' => 'Sincronizar esta cuenta de calendario ahora',
    'LBL_SYNC_NOW_CONFIRM' => '¿Está seguro de que desea sincronizar esta cuenta de calendario ahora?',
    'LBL_NO_ACCOUNT_ID' => 'No se ha proporcionado ningún ID de cuenta de calendario',
    'LBL_SYNCING' => 'Sincronizando...',
    'LBL_NETWORK_ERROR' => 'Se ha producido un error de red al sincronizar la cuenta de calendario. Inténtelo de nuevo.',
    'LBL_UNKNOWN' => 'Desconocido',
    'LBL_NOW' => 'ahora',
    'LBL_SYNC_SUCCESS' => 'Sincronización del calendario completada correctamente',
    'LBL_SYNC_FAILED' => 'Error de sincronización',
    'LBL_SYNC_FAILED_DEFAULT' => 'Error en la sincronización del calendario. Consulte los registros para obtener más detalles.',
    'LBL_SYNC_RESPONSE_ERROR' => 'Se ha producido un error al procesar la respuesta de sincronización. Consulte los registros para obtener más detalles.',
    'LBL_SYNC_IN_PROGRESS' => 'Ya hay una sincronización en curso. Espere...',
    'LBL_SYNC_IN_PROGRESS_MESSAGE' => 'Sincronizando eventos del calendario. Esto puede tardar un momento...',
    'LBL_PLEASE_WAIT' => 'Espere, por favor',
    // Permission and validation messages
    'LBL_NO_ACCESS' => 'No tiene permiso para realizar esta acción.',
    'LBL_ALREADY_HAS_PERSONAL_ACCOUNT' => 'Este usuario ya tiene una cuenta de calendario personal.',
    'LBL_ADMIN_ONLY_GROUP_ACCOUNT' => 'Solo los administradores pueden crear cuentas de calendario de grupo.',
    'LBL_CALENDAR_USER_OWNERSHIP_REQUIRED' => 'Solo los administradores pueden crear o editar cuentas de calendario para otros usuarios.',

    // Authentication validation messages
    'LBL_OAUTH_CONNECTION_REQUIRED' => 'Seleccione primero una conexión OAuth.',
    'LBL_BASIC_AUTH_FIELDS_REQUIRED' => 'Rellene todos los campos de autenticación básica (nombre de usuario, contraseña, URL del servidor).',
    'LBL_API_KEY_REQUIRED' => 'Introduzca una clave API.',
    'LBL_USING_SAVED_API_KEY' => 'Usando la clave API guardada anteriormente.',
    'LBL_UNKNOWN_AUTH_METHOD' => 'Método de autenticación desconocido',
    'LBL_SELECT_CALENDAR_SOURCE_FIRST' => 'Seleccione primero un origen de calendario.',

    // Connection test messages
    'LBL_CALENDAR' => 'Calendario',
    'LBL_SUCCESSFUL' => 'Correcto',
    'LBL_FAILED' => 'Error',
    'LBL_CONNECTION_TEST' => 'Prueba de conexión',
    'LBL_YES' => 'Sí',
    'LBL_NO' => 'No',
    'LBL_FOUND_CALENDARS' => 'Se encontraron {count} calendarios.',
    'LBL_CONNECTION_TEST_RESPONSE_ERROR' => 'Se ha producido un error al procesar la respuesta de la prueba de conexión. Consulte los registros para obtener más detalles.',
    'LBL_CONNECTION_TEST_HTTP_ERROR' => 'La prueba de conexión ha fallado con el estado HTTP',
    'LBL_CONNECTION_NETWORK_ERROR' => 'Se ha producido un error de red al probar la conexión del calendario. Inténtelo de nuevo.',
    'LBL_CONNECTION_TEST_SUCCESS_MESSAGE' => 'Prueba de conexión completada correctamente.<br>Sus credenciales son válidas y el calendario es accesible.',
    'LBL_DUPLICATE_CALENDAR_ERROR' => 'Este calendario ya está conectado a la cuenta',

    // Authentication method error messages
    'LBL_AUTH_METHOD_ERROR' => 'Error al determinar el método de autenticación',
    'LBL_AUTH_METHOD_PARSE_ERROR' => 'Error al analizar la respuesta del método de autenticación',
    'LBL_AUTH_METHOD_GET_ERROR' => 'Error al obtener el método de autenticación para el origen',

    // Dialog labels
    'LBL_NOTIFICATION' => 'Notificación',
    'LBL_CONFIRM' => 'Confirmar',
    'LBL_ARE_YOU_SURE' => '¿Está seguro?',

    // Sync status enum translations
    'LBL_SYNC_STATUS_IN_PROGRESS' => 'En curso',
    'LBL_SYNC_STATUS_SUCCESS' => 'Correcto',
    'LBL_SYNC_STATUS_WARNING' => 'Advertencia',
    'LBL_SYNC_STATUS_ERROR' => 'Error',

    // Sync message enum translations
    'LBL_SYNC_MSG_SYNC_COMPLETE' => 'Todas las reuniones sincronizadas.',
    'LBL_SYNC_MSG_UP_TO_DATE' => 'No hay nuevas reuniones para sincronizar.',
    'LBL_SYNC_MSG_MEETINGS_FAILED' => 'Algunas reuniones no se pudieron sincronizar. Consulte los registros.',
    'LBL_SYNC_MSG_SYNC_PARTIAL' => 'Algunas reuniones se sincronizaron. Hay más pendientes debido a los límites.',
    'LBL_SYNC_MSG_SYNC_ERROR' => 'Error de sincronización. Consulte los registros.',
    'LBL_SYNC_MSG_TOKEN_EXPIRED' => 'El token de autenticación ha caducado.',
    'LBL_SYNC_MSG_CONNECTION_ERROR' => 'Error de conexión.',
    'LBL_SYNC_MSG_CALENDAR_NOT_FOUND' => 'Calendario no encontrado.',

    // Relationship labels
    'LBL_MEETINGS' => 'Reuniones',
];
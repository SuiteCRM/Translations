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
    'LBL_ACCEPT_THIS' => '¿Aceptar?',
    'LBL_ADD_BUTTON' => 'Añadir',
    'LBL_ADD_INVITEE' => 'Agregar invitados',
    'LBL_CONTACT_NAME' => 'Contacto:',
    'LBL_CONTACTS_SUBPANEL_TITLE' => 'Contactos',
    'LBL_CREATED_BY' => 'Creado por',
    'LBL_DATE_END' => 'Fecha de finalización',
    'LBL_DATE_TIME' => 'Fecha y hora inicial:',
    'LBL_DATE' => 'Fecha de inicio:',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Reuniones',
    'LBL_DESCRIPTION' => 'Descripción:',
    'LBL_DIRECTION' => 'Dirección:',
    'LBL_DURATION_HOURS' => 'Horas de Duración:',
    'LBL_DURATION_MINUTES' => 'Minutos de Duración:',
    'LBL_DURATION' => 'Duración:',
    'LBL_EMAIL' => 'Correo electrónico',
    'LBL_FIRST_NAME' => 'Nombre',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Notas',
    'LBL_HOURS_ABBREV' => 'h',
    'LBL_HOURS_MINS' => '(horas/minutos)',
    'LBL_INVITEE' => 'Invitados',
    'LBL_LAST_NAME' => 'Apellido',
    'LBL_ASSIGNED_TO_NAME' => 'Asignado a:',
    'LBL_LIST_ASSIGNED_TO_NAME' => 'Usuario asignado',
    'LBL_LIST_CLOSE' => 'Cerrar',
    'LBL_LIST_CONTACT' => 'Contacto',
    'LBL_LIST_DATE_MODIFIED' => 'Última Modificación',
    'LBL_LIST_DATE' => 'Fecha de Inicio',
    'LBL_LIST_DIRECTION' => 'Dirección',
    'LBL_LIST_DUE_DATE' => 'Fecha de vencimiento',
    'LBL_LIST_FORM_TITLE' => 'Lista de reuniones',
    'LBL_LIST_MY_MEETINGS' => 'Mis reuniones',
    'LBL_LIST_RELATED_TO' => 'Relacionado con',
    'LBL_LIST_STATUS' => 'Estado',
    'LBL_LIST_SUBJECT' => 'Asunto',
    'LBL_LEADS_SUBPANEL_TITLE' => 'Clientes potenciales',
    'LBL_LOCATION' => 'Lugar:',
    'LBL_MINSS_ABBREV' => 'm',
    'LBL_MODIFIED_BY' => 'Modificado por',
    'LBL_MODULE_NAME' => 'Reuniones',
    'LBL_MODULE_TITLE' => 'Reuniones : Inicio',
    'LBL_NAME' => 'Nombre',
    'LBL_NEW_FORM_TITLE' => 'Crear cita',
    'LBL_OUTLOOK_ID' => 'ID de Outlook',
    'LBL_SEQUENCE' => 'Secuencia de actualización de la reunión',
    'LBL_PHONE' => 'Teléfono de oficina:',
    'LBL_REMINDER_TIME' => 'Hora del recordatorio',
    'LBL_EMAIL_REMINDER_SENT' => 'Recordatorio por correo electrónico enviado',
    'LBL_REMINDER' => 'Aviso:',
    'LBL_REMINDER_POPUP' => 'Ventana emergente',
    'LBL_REMINDER_EMAIL_ALL_INVITEES' => 'Enviar correo electrónico a todos los invitados',
    'LBL_EMAIL_REMINDER' => 'Recordatorio por correo electrónico',
    'LBL_EMAIL_REMINDER_TIME' => 'Hora del recordatorio por correo electrónico',
    'LBL_REMOVE' => 'Quitar',
    'LBL_SCHEDULING_FORM_TITLE' => 'Programación',
    'LBL_SEARCH_BUTTON' => 'Búsqueda',
    'LBL_SEARCH_FORM_TITLE' => 'Búsqueda de reuniones',
    'LBL_SEND_BUTTON_LABEL' => 'Guardar y enviar invitaciones',
    'LBL_SEND_BUTTON_TITLE' => 'Guardar y enviar invitaciones',
    'LBL_STATUS' => 'Estado:',
    'LBL_TYPE' => 'Tipo de reunión',
    'LBL_PASSWORD' => 'Contraseña de la reunión',
    'LBL_URL' => 'Iniciar/Unirse a una reunión',
    'LBL_HOST_URL' => 'URL del Host',
    'LBL_DISPLAYED_URL' => 'Ver URL',
    'LBL_CREATOR' => 'Creador de reuniones ',
    'LBL_EXTERNALID' => 'ID de la aplicación externa',
    'LBL_SUBJECT' => 'Asunto:',
    'LBL_TIME' => 'Hora de inicio:',
    'LBL_USERS_SUBPANEL_TITLE' => 'Usuarios',
    'LBL_CALENDAR_ACCOUNTS' => 'Cuentas de calendario',
    'LBL_PARENT_TYPE' => 'Tipo de padre',
    'LBL_PARENT_ID' => 'ID principal',
    'LNK_MEETING_LIST' => 'Ver reuniones',
    'LNK_NEW_APPOINTMENT' => 'Crear cita',
    'LNK_NEW_MEETING' => 'Programar reunión',
    'LNK_IMPORT_MEETINGS' => 'Importar reuniones',

    'LBL_CREATED_USER' => 'Usuario creador',
    'LBL_MODIFIED_USER' => 'Usuario modificador',
    'NOTICE_DURATION_TIME' => 'La duración debe ser mayor que 0',
    'LBL_MEETING_INFORMATION' => 'RESUMEN', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_LIST_JOIN_MEETING' => 'Unirse a la reunión',
    'LBL_ACCEPT_STATUS' => 'Estado de aceptación',
    'LBL_ACCEPT_LINK' => 'Aceptar enlace',
    // You are not invited to the meeting messages
    'LBL_EXTNOT_MAIN' => 'No le es posible unirse a esta reunión porque no es un invitado',
    'LBL_EXTNOT_RECORD_LINK' => 'Ver reunión',

    //cannot start messages
    'LBL_EXTNOSTART_MAIN' => 'Usted no puede iniciar esta reunión porque no es un administrador o el propietario de la reunión',

    // create invitee functionallity
    'LBL_CREATE_INVITEE' => 'Crear un invitado',
    'LBL_CREATE_CONTACT' => 'Como contacto',  // Create invitee functionallity
    'LBL_CREATE_LEAD' => 'Como cliente potencial',  // Create invitee functionallity
    'LBL_CREATE_AND_ADD' => 'Crear y agregar',  // Create invitee functionallity
    'LBL_CANCEL_CREATE_INVITEE' => 'Cancelar',
    'LBL_EMPTY_SEARCH_RESULT' => 'Lo sentimos, no se encontraron resultados. Cree un invitado a continuación.',
    'LBL_NO_ACCESS' => 'No tiene acceso para crear $module',  // Create invitee functionallity

    'LBL_REPEAT_TYPE' => 'Tipo de repetición',
    'LBL_REPEAT_INTERVAL' => 'Intervalo de repetición',
    'LBL_REPEAT_DOW' => 'Días de la semana de repetición',
    'LBL_REPEAT_UNTIL' => 'Repetir hasta',
    'LBL_REPEAT_COUNT' => 'Número de repeticiones',
    'LBL_REPEAT_PARENT_ID' => 'ID del padre de repetición',
    'LBL_RECURRING_SOURCE' => 'Origen recurrente',

    'LBL_SYNCED_RECURRING_MSG' => 'Esta reunión se generó en otro sistema y fue sincronizada con SuiteCRM. Para hacer cambios, vaya a la reunión original dentro del otro sistema. Los cambios hechos en el otro sistema pueden ser sincronizados a este registro.',
    'LBL_RELATED_TO' => 'Relacionado a:',

    // for reminders
    'LBL_REMINDERS' => 'Recordatorios',
    'LBL_REMINDERS_ACTIONS' => 'Acciones:',
    'LBL_REMINDERS_POPUP' => 'Ventana emergente',
    'LBL_REMINDERS_EMAIL' => 'Enviar correo electrónico a los invitados',
    'LBL_REMINDERS_WHEN' => 'Cuándo:',
    'LBL_REMINDERS_REMOVE_REMINDER' => 'Quitar recordatorio',
    'LBL_REMINDERS_ADD_ALL_INVITEES' => 'Agregar a todos los invitados',
    'LBL_REMINDERS_ADD_REMINDER' => 'Agregar recordatorio',

    // for google sync
    'LBL_GSYNC_ID' => 'ID de evento de Google',
    'LBL_GSYNC_LASTSYNC' => 'Última marca de tiempo de Google Sync',
);

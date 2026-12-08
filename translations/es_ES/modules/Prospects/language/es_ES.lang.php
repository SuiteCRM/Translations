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
    'LBL_MODULE_NAME' => 'Público Objetivo',
    'LBL_MODULE_ID' => 'Público Objetivo',
    'LBL_INVITEE' => 'Subordinados directos',
    'LBL_MODULE_TITLE' => 'Público Objetivo: Inicio',
    'LBL_SEARCH_FORM_TITLE' => 'Búsqueda de Público Objetivo',
    'LBL_LIST_FORM_TITLE' => 'Lista de públicos objetivo',
    'LBL_NEW_FORM_TITLE' => 'Nuevo Público Objetivo',
    'LBL_LIST_NAME' => 'Nombre',
    'LBL_LIST_LAST_NAME' => 'Apellidos',
    'LBL_LIST_TITLE' => 'Cargo',
    'LBL_LIST_EMAIL_ADDRESS' => 'Email',
    'LBL_LIST_PHONE' => 'Teléfono',
    'LBL_LIST_FIRST_NAME' => 'Nombre',
    'LBL_ASSIGNED_TO_NAME' => 'Asignado a',
    'LBL_ASSIGNED_TO_ID' => 'Asignado a:',
    'LBL_CAMPAIGN_ID' => 'ID de campaña',
    'LBL_EXISTING_ACCOUNT' => 'Se ha utilizado una cuenta existente',
    'LBL_CREATED_ACCOUNT' => 'Creada una nueva cuenta',
    'LBL_CREATED_CALL' => 'Se ha creado una nueva llamada',
    'LBL_CREATED_MEETING' => 'Se ha creado una nueva reunión',
    'LBL_NAME' => 'Nombre:',
    'LBL_PROSPECT_INFORMATION' => 'RESUMEN', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_MORE_INFORMATION' => 'Más información',
    'LBL_FIRST_NAME' => 'Nombre:',
    'LBL_OFFICE_PHONE' => 'Teléfono de oficina:',
    'LBL_ANY_PHONE' => 'Cualquier teléfono:',
    'LBL_PHONE' => 'Teléfono:',
    'LBL_LAST_NAME' => 'Apellidos:',
    'LBL_MOBILE_PHONE' => 'Móvil:',
    'LBL_HOME_PHONE' => 'Teléfono particular:',
    'LBL_OTHER_PHONE' => 'Otro teléfono:',
    'LBL_FAX_PHONE' => 'Fax:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Calle de dirección principal:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Ciudad de dirección principal:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'País de dirección principal:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Provincia/Estado de dirección principal:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Código postal de dirección principal:',
    'LBL_ALT_ADDRESS_STREET' => 'Calle de dirección alternativa:',
    'LBL_ALT_ADDRESS_CITY' => 'Ciudad de dirección alternativa:',
    'LBL_ALT_ADDRESS_COUNTRY' => 'País de dirección alternativa:',
    'LBL_ALT_ADDRESS_STATE' => 'Provincia/Estado de dirección alternativa:',
    'LBL_ALT_ADDRESS_POSTALCODE' => 'Código postal de dirección alternativa:',
    'LBL_TITLE' => 'Puesto de trabajo:',
    'LBL_DEPARTMENT' => 'Departamento:',
    'LBL_BIRTHDATE' => 'Fecha de nacimiento:',
    'LBL_EMAIL_ADDRESS' => 'Dirección de correo electrónico:',
    'LBL_OTHER_EMAIL_ADDRESS' => 'Otro correo electrónico:',
    'LBL_ANY_EMAIL' => 'Cualquier Correo:',
    'LBL_ASSISTANT' => 'Asistente:',
    'LBL_ASSISTANT_PHONE' => 'Teléfono del asistente:',
    'LBL_DO_NOT_CALL' => 'No llamar:',
    'LBL_EMAIL_OPT_OUT' => 'Rehusar correo electrónico:',
    'LBL_PRIMARY_ADDRESS' => 'Dirección principal:',
    'LBL_ALTERNATE_ADDRESS' => 'Otra dirección:',
    'LBL_ANY_ADDRESS' => 'Cualquier dirección:',
    'LBL_CITY' => 'Ciudad:',
    'LBL_STATE' => 'Estado/Región:',
    'LBL_POSTAL_CODE' => 'Código postal:',
    'LBL_COUNTRY' => 'País:',
    'LBL_ADDRESS_INFORMATION' => 'Información de Dirección',
    'LBL_DESCRIPTION' => 'Descripción:',
    'LBL_OPP_NAME' => 'Nombre de la oportunidad:',
    'LBL_IMPORT_VCARD' => 'Importar vCard',
    'LBL_IMPORT_VCARDTEXT' => 'Crear un nuevo contacto automáticamente importando una vCard de su sistema de ficheros.',
    'LBL_DUPLICATE' => 'Posible Público Objetivo Duplicado',
    'MSG_SHOW_DUPLICATES' => 'El registro para el prospecto que va a crear podría ser un duplicado de otro registro de prospecto existente. Los registros de prospectos con nombres y/o direcciones de correo similares se listan a continuación.<br>Haga clic en Guardar para continuar con la creación de este prospecto, o en Cancelar para volver al módulo sin crear el prospecto.',
    'MSG_DUPLICATE' => 'El registro para el prospecto que va a crear podría ser un duplicado de otro registro de prospecto existente. Los registros de prospectos con nombres y/o direcciones de correo similares se listan a continuación.<br>Haga clic en Guardar para continuar con la creación de este prospecto, o en Cancelar para volver al módulo sin crear el prospecto.',
    'LNK_IMPORT_VCARD' => 'Crear desde vCard',
    'LNK_NEW_ACCOUNT' => 'Crear una cuenta',
    'LNK_NEW_OPPORTUNITY' => 'Crear oportunidad',
    'LNK_NEW_CASE' => 'Crear caso',
    'LNK_NEW_NOTE' => 'Crear nota o archivo adjunto',
    'LNK_NEW_CALL' => 'Registrar llamada',
    'LNK_NEW_EMAIL' => 'Archivar correo electrónico',
    'LNK_NEW_MEETING' => 'Programar reunión',
    'LNK_NEW_TASK' => 'Crear tarea',
    'LNK_NEW_APPOINTMENT' => 'Crear cita',
    'LNK_IMPORT_PROSPECTS' => 'Importar Prospectos',
    'NTC_DELETE_CONFIRMATION' => '¿Está seguro de que desea eliminar este registro?',
    'NTC_SNOOZE_CONFIRMATION' => '¿Está seguro que quiere posponerlo?',
    'NTC_REMOVE_CONFIRMATION' => '¿Está seguro de que desea quitar este contacto del caso?',
    'ERR_DELETE_RECORD' => 'Debe especificar un número de registro para eliminar el contacto.',
    'LBL_SALUTATION' => 'Saludo',
    'LBL_CREATED_OPPORTUNITY' => 'Nueva oportunidad creada',
    'LNK_SELECT_ACCOUNT' => "Seleccionar cuenta",
    'LNK_NEW_PROSPECT' => 'Crear público objetivo',
    'LNK_PROSPECT_LIST' => 'Ver públicos objetivo',
    'LNK_NEW_CAMPAIGN' => 'Crear campaña',
    'LNK_CAMPAIGN_LIST' => 'Campañas',
    'LNK_NEW_PROSPECT_LIST' => 'Crear lista de públicos objetivo',
    'LNK_PROSPECT_LIST_LIST' => 'Listas de públicos objetivo',
    'LBL_SELECT_CHECKED_BUTTON_LABEL' => 'Seleccione Público Objetivo Marcado',
    'LBL_SELECT_CHECKED_BUTTON_TITLE' => 'Seleccionar públicos objetivo marcados',
    'LBL_INVALID_EMAIL' => 'Correo electrónico no válido:',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Público Objetivo',
    'LBL_PROSPECT_LIST' => 'Lista de públicos objetivo',
    'LBL_CONVERT_BUTTON_TITLE' => 'Convertir Público Objetivo',
    'LBL_CONVERT_BUTTON_LABEL' => 'Convertir público objetivo',
    'LNK_NEW_CONTACT' => 'Nuevo contacto',
    'LBL_CREATED_CONTACT' => "Se ha creado un nuevo contacto",
    'LBL_CAMPAIGNS' => 'Campañas',
    'LBL_CAMPAIGN_LIST_SUBPANEL_TITLE' => 'Registro de campaña',
    'LBL_TRACKER_KEY' => 'Clave de seguimiento',
    'LBL_LEAD_ID' => 'Id Cliente Potencial',
    'LBL_CONVERTED_LEAD' => 'Cliente Potencial Convertido',
    'LBL_ACCOUNT_NAME' => 'Nombre de Cuenta',
    'LBL_EDIT_ACCOUNT_NAME' => 'Nombre de la cuenta:',
    'LBL_CREATED_USER' => 'Usuario creador',
    'LBL_MODIFIED_USER' => 'Usuario modificador',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Historial',
    //For export labels
    'LBL_FP_EVENTS_PROSPECTS_1_FROM_FP_EVENTS_TITLE' => 'Eventos',
);

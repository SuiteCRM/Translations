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
    'ERR_DELETE_RECORD' => 'Debes especificar un número de registro para eliminar la cuenta.',
    'LBL_ACCOUNT_NAME' => 'Nombre de la empresa:',
    'LBL_ACCOUNT' => 'Empresa:',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Actividades',
    'LBL_ADDRESS_INFORMATION' => 'Información de la dirección',
    'LBL_ANNUAL_REVENUE' => 'Ingresos anuales:',
    'LBL_ANY_ADDRESS' => 'Cualquier dirección:',
    'LBL_ANY_EMAIL' => 'Cualquier correo electrónico:',
    'LBL_EMAIL_NON_PRIMARY' => 'Correos electrónicos alternativos',
    'LBL_ANY_PHONE' => 'Cualquier teléfono:',
    'LBL_ASSIGNED_TO_NAME' => 'Usuario:',
    'LBL_RATING' => 'Puntuación',
    'LBL_ASSIGNED_TO' => 'Asignado a:',
    'LBL_ASSIGNED_USER' => 'Asignado a:',
    'LBL_ASSIGNED_TO_ID' => 'Asignado a:',
    'LBL_BILLING_ADDRESS_CITY' => 'Ciudad:',
    'LBL_BILLING_ADDRESS_COUNTRY' => 'País:',
    'LBL_BILLING_ADDRESS_POSTALCODE' => 'Código postal:',
    'LBL_BILLING_ADDRESS_STATE' => 'Estado / Provincia:',
    'LBL_BILLING_ADDRESS_STREET_2' => 'Calle 2',
    'LBL_BILLING_ADDRESS_STREET_3' => 'Calle 3',
    'LBL_BILLING_ADDRESS_STREET_4' => 'Calle 4',
    'LBL_BILLING_ADDRESS_STREET' => 'Calle:',
    'LBL_BILLING_ADDRESS' => 'Diracción de facturación:',
    'LBL_ACCOUNT_INFORMATION' => 'Información de la empresa',
    'LBL_CITY' => 'Ciudad:',
    'LBL_CONTACTS_SUBPANEL_TITLE' => 'Contactos',
    'LBL_COUNTRY' => 'País:',
    'LBL_DATE_ENTERED' => 'Fecha de creación:',
    'LBL_DATE_MODIFIED' => 'Fecha de modificación:',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Cuentas',
    'LBL_DESCRIPTION_INFORMATION' => 'Descripción informativa',
    'LBL_DESCRIPTION' => 'Descripción:',
    'LBL_DUPLICATE' => 'Posible cuenta duplicada',
    'LBL_EMAIL' => 'Correo electrónico:',
    'LBL_EMPLOYEES' => 'Colaboradores:',
    'LBL_FAX' => 'Fax:',
    'LBL_INDUSTRY' => 'Industria:',
    'LBL_LIST_ACCOUNT_NAME' => 'Nombre de la cuenta',
    'LBL_LIST_CITY' => 'Ciudad',
    'LBL_LIST_EMAIL_ADDRESS' => 'Correo electrónico',
    'LBL_LIST_PHONE' => 'Teléfono',
    'LBL_LIST_STATE' => 'Estado / Provincia',
    'LBL_MEMBER_OF' => 'Miembro de:',
    'LBL_MEMBER_ORG_SUBPANEL_TITLE' => 'Ogranicaciones miembras',
    'LBL_NAME' => 'Nombre:',
    'LBL_OTHER_EMAIL_ADDRESS' => 'Otro correo electrónico:',
    'LBL_OTHER_PHONE' => 'Número de WhatsApp:',
    'LBL_OWNERSHIP' => 'Propietario:',
    'LBL_PARENT_ACCOUNT_ID' => 'ID de la cuenta superior',
    'LBL_PHONE_ALT' => 'Teléfono alternativo:',
    'LBL_PHONE_FAX' => 'Telefax:',
    'LBL_PHONE_OFFICE' => 'Teléfono de la oficina:',
    'LBL_PHONE' => 'Teléfono:',
    'LBL_EMAIL_ADDRESS' => 'Correo electrónico',
    'LBL_EMAIL_ADDRESSES' => 'Correos electrónico(s)',
    'LBL_POSTAL_CODE' => 'Código postal:',
    'LBL_SAVE_ACCOUNT' => 'Guardar cuenta',
    'LBL_SHIPPING_ADDRESS_CITY' => 'Ciudad:',
    'LBL_SHIPPING_ADDRESS_COUNTRY' => 'País:',
    'LBL_SHIPPING_ADDRESS_POSTALCODE' => 'Código postal:',
    'LBL_SHIPPING_ADDRESS_STATE' => 'Estado / Provincia:',
    'LBL_SHIPPING_ADDRESS_STREET_2' => 'Calle 2',
    'LBL_SHIPPING_ADDRESS_STREET_3' => 'Calle 3',
    'LBL_SHIPPING_ADDRESS_STREET_4' => 'Calle 4',
    'LBL_SHIPPING_ADDRESS_STREET' => 'Calle:',
    'LBL_SHIPPING_ADDRESS' => 'Diracción de entrega:',

    'LBL_STATE' => 'Estado / Provincia:',
    'LBL_TICKER_SYMBOL' => 'Símbolo de cotización:',
    'LBL_TYPE' => 'Tipo:',
    'LBL_WEBSITE' => 'Sitio web:',

    'LNK_ACCOUNT_LIST' => 'Cuentas',
    'LNK_NEW_ACCOUNT' => 'Crear cuenta',

    'MSG_DUPLICATE' => 'El cliente que estás a punto de crear podría estar duplicado. A continuación, se muestran las cuentas con nombres similares.
<br>Selecciona «Crear cuenta» si deseas continuar con la creación, o elije una de las cuentas existentes de la lista.',
    'MSG_SHOW_DUPLICATES' => 'La cuenta que estás a punto de crear podría estar duplicada. A continuación, se enumeran las cuentas con nombres similares.
<br>Haz clic en «Guardar» para continuar con la creación, o haz clic en «Cancelar» para volver al módulo sin crear la cuenta.',

    'NTC_DELETE_CONFIRMATION' => '¿Estás seguro que deseas eliminar el registro?',

    'LBL_EDIT_BUTTON' => 'Editar  ',
    'LBL_REMOVE' => 'Eliminar',

);

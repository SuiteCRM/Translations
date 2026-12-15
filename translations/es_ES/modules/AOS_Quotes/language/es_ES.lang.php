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
    'LBL_ASSIGNED_TO_ID' => 'Id de usuario asignado',
    'LBL_ASSIGNED_TO_NAME' => 'Asignado a',
    'LBL_ID' => 'ID',
    'LBL_DATE_ENTERED' => 'Fecha de Creación',
    'LBL_DATE_MODIFIED' => 'Fecha de Modificación',
    'LBL_MODIFIED' => 'Modificado Por',
    'LBL_MODIFIED_NAME' => 'Nombre de quien modificó',
    'LBL_CREATED' => 'Creado Por',
    'LBL_DESCRIPTION' => 'Descripción',
    'LBL_DELETED' => 'Eliminado',
    'LBL_NAME' => 'Título',
    'LBL_CREATED_USER' => 'Creado por el Usuario',
    'LBL_MODIFIED_USER' => 'Modificado por el Usuario',
    'ERR_DELETE_RECORD' => 'Debe especificarse un número de registro para eliminar la cuenta.',
    'LBL_ACCOUNT_NAME' => 'Título',
    'LBL_ACCOUNT' => 'Compañía:',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Actividades',
    'LBL_ADDRESS_INFORMATION' => 'Información de Dirección',
    'LBL_ANNUAL_REVENUE' => 'Ingresos anuales:',
    'LBL_ANY_ADDRESS' => 'Cualquier dirección:',
    'LBL_ANY_EMAIL' => 'Cualquier Correo:',
    'LBL_ANY_PHONE' => 'Cualquier teléfono:',
    'LBL_RATING' => 'Clasificación',
    'LBL_ASSIGNED_USER' => 'Usuario',
    'LBL_BILLING_ADDRESS_CITY' => 'Ciudad de Facturación:',
    'LBL_BILLING_ADDRESS_COUNTRY' => 'País de Facturación:',
    'LBL_BILLING_ADDRESS_POSTALCODE' => 'CP de Dirección de Facturación:',
    'LBL_BILLING_ADDRESS_STATE' => 'Estado/Provincia de Dirección de Facturación:',
    'LBL_BILLING_ADDRESS_STREET_2' => 'Calle de Dirección de Facturación 2',
    'LBL_BILLING_ADDRESS_STREET_3' => 'Calle de Dirección de Facturación 3',
    'LBL_BILLING_ADDRESS_STREET_4' => 'Calle de Dirección de Facturación 4',
    'LBL_BILLING_ADDRESS_STREET' => 'Calle de facturación:',
    'LBL_BILLING_ADDRESS' => 'Dirección de facturación:',
    'LBL_ACCOUNT_INFORMATION' => 'Visión Global',
    'LBL_CITY' => 'Ciudad:',
    'LBL_CONTACTS_SUBPANEL_TITLE' => 'Contactos',
    'LBL_COUNTRY' => 'País:',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Cuentas',
    'LBL_DUPLICATE' => 'Posible cuenta duplicada',
    'LBL_EMAIL' => 'Correo electrónico:',
    'LBL_EMPLOYEES' => 'Empleados:',
    'LBL_FAX' => 'Fax:',
    'LBL_INDUSTRY' => 'Sector:',
    'LBL_LIST_ACCOUNT_NAME' => 'Nombre de Cuenta',
    'LBL_LIST_CITY' => 'Ciudad',
    'LBL_LIST_EMAIL_ADDRESS' => 'Dirección de correo electrónico',
    'LBL_LIST_PHONE' => 'Teléfono',
    'LBL_LIST_STATE' => 'Estado',
    'LBL_MEMBER_OF' => 'Miembro de:',
    'LBL_MEMBER_ORG_SUBPANEL_TITLE' => 'Organizaciones miembro',
    'LBL_OTHER_EMAIL_ADDRESS' => 'Otro correo electrónico:',
    'LBL_OTHER_PHONE' => 'Otro teléfono:',
    'LBL_OWNERSHIP' => 'Propiedad:',
    'LBL_PARENT_ACCOUNT_ID' => 'ID de cuenta principal',
    'LBL_PHONE_ALT' => 'Teléfono alternativo:',
    'LBL_PHONE_FAX' => 'Teléfono fax:',
    'LBL_PHONE_OFFICE' => 'Teléfono de oficina:',
    'LBL_PHONE' => 'Teléfono:',
    'LBL_POSTAL_CODE' => 'Código postal:',
    'LBL_SAVE_ACCOUNT' => 'Guardar cuenta',
    'LBL_SHIPPING_ADDRESS_CITY' => 'Ciudad de envío:',
    'LBL_SHIPPING_ADDRESS_COUNTRY' => 'País de envío:',
    'LBL_SHIPPING_ADDRESS_POSTALCODE' => 'Código postal de envío:',
    'LBL_SHIPPING_ADDRESS_STATE' => 'Provincia/Estado de envío:',
    'LBL_SHIPPING_ADDRESS_STREET_2' => 'Calle de envío 2',
    'LBL_SHIPPING_ADDRESS_STREET_3' => 'Calle de envío 3',
    'LBL_SHIPPING_ADDRESS_STREET_4' => 'Calle de envío 4',
    'LBL_SHIPPING_ADDRESS_STREET' => 'Calle de envío:',
    'LBL_SHIPPING_ADDRESS' => 'Dirección de envío:',
    'LBL_STATE' => 'Estado/Región:',
    'LBL_TICKER_SYMBOL' => 'Símbolo bursátil:',
    'LBL_TYPE' => 'Tipo:',
    'LBL_WEBSITE' => 'Sitio web:',
    'LNK_ACCOUNT_LIST' => 'Cuentas',
    'LNK_NEW_ACCOUNT' => 'Crear una cuenta',
    'MSG_DUPLICATE' => 'Al crear esta cuenta es posible que se cree una cuenta duplicada. Puede seleccionar una cuenta de la lista siguiente o hacer clic en Guardar para continuar creando una nueva cuenta con los datos introducidos anteriormente.',
    'MSG_SHOW_DUPLICATES' => 'Al crear esta cuenta es posible que se cree una cuenta duplicada. Puede hacer clic en Guardar para continuar creando una nueva cuenta con los datos introducidos anteriormente o hacer clic en Cancelar.',
    'NTC_DELETE_CONFIRMATION' => '¿Está seguro de que desea eliminar este registro?',
    'NTC_SNOOZE_CONFIRMATION' => '¿Está seguro que quiere posponerlo?',
    'LBL_LIST_FORM_TITLE' => 'Lista de Cotizaciones',
    'LBL_MODULE_NAME' => 'Presupuestos',
    'LBL_MODULE_TITLE' => 'Cotizaciones: Inicio',
    'LBL_HOMEPAGE_TITLE' => 'Mis Cotizaciones',
    'LNK_NEW_RECORD' => 'Crear Cotización',
    'LNK_LIST' => 'Ver Cotizaciones',
    'LBL_SEARCH_FORM_TITLE' => 'Buscar Cotizaciones',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Ver historial',
    'LBL_NEW_FORM_TITLE' => 'Nueva Cotización',
    'LBL_TERMS_C' => 'Condiciones',
    'LBL_APPROVAL_ISSUE' => 'Incidencias de aprobación',
    'LBL_APPROVAL_STATUS' => 'Estado de aprobación',
    'LBL_BILLING_ACCOUNT' => 'Cuenta',
    'LBL_BILLING_CONTACT' => 'Contacto',
    'LBL_EXPIRATION' => 'Válido hasta',
    'LBL_QUOTE_NUMBER' => 'Número de presupuesto',
    'LBL_OPPORTUNITY' => 'Oportunidad',
    'LBL_TEMPLATE_DDOWN_C' => 'Formatos de Cotización',
    'LBL_STAGE' => 'Etapa del presupuesto',
    'LBL_TERM' => 'Condiciones de pago',
    'LBL_SUBTOTAL_AMOUNT' => 'Subtotal',
    'LBL_DISCOUNT_AMOUNT' => 'Descuento',
    'LBL_TAX_AMOUNT' => 'Impuestos',
    'LBL_SHIPPING_AMOUNT' => 'Envío',
    'LBL_TOTAL_AMT' => 'Total',
    'VALUE' => 'Título',
    'LBL_EMAIL_ADDRESSES' => 'Direcciones de correo electrónico',
    'LBL_LINE_ITEMS' => 'Items de Línea',
    'LBL_GRAND_TOTAL' => 'Total general',
    'LBL_INVOICE_STATUS' => 'Estado de la factura',
    'LBL_PRODUCT_QUANITY' => 'Cantidad',
    'LBL_PRODUCT_NAME' => 'Producto',
    'LBL_PART_NUMBER' => 'Número de referencia',
    'LBL_PRODUCT_NOTE' => 'Nota',
    'LBL_PRODUCT_DESCRIPTION' => 'Descripción',
    'LBL_LIST_PRICE' => 'Tarifa',
    'LBL_DISCOUNT_AMT' => 'Descuento',
    'LBL_UNIT_PRICE' => 'Precio de venta',
    'LBL_TOTAL_PRICE' => 'Total',
    'LBL_VAT' => 'Impuesto', // VAT
    'LBL_VAT_AMT' => 'Importe del impuesto', // VAT
    'LBL_ADD_PRODUCT_LINE' => 'Añadir línea de producto',
    'LBL_SERVICE_NAME' => 'Servicio',
    'LBL_SERVICE_LIST_PRICE' => 'Tarifa',
    'LBL_SERVICE_PRICE' => 'Precio de venta',
    'LBL_SERVICE_DISCOUNT' => 'Descuento',
    'LBL_ADD_SERVICE_LINE' => 'Añadir línea de servicio ',
    'LBL_REMOVE_PRODUCT_LINE' => 'Quitar',
    'LBL_CONVERT_TO_INVOICE' => 'Convertir a Factura',
    'LBL_PRINT_AS_PDF' => 'Imprimir como PDF',
    'LBL_EMAIL_QUOTE' => 'Enviar Cotización por Email',
    'LBL_CREATE_CONTRACT' => 'Crear Contrato',
    'LBL_LIST_NUM' => 'Núm.',
    'LBL_PDF_NAME' => 'Cotización',
    'LBL_EMAIL_NAME' => 'Cotización Para',
    'LBL_QUOTE_DATE' => 'Fecha del presupuesto',
    'LBL_NO_TEMPLATE' => 'ERROR\nPor favor seleccione un formato editando la Cotización y seleccionando un formato de Cotización\nSi usted no ha creado un formato de Cotización, vaya al módulo de Formatos PDF y cree uno',
    'LBL_SUBTOTAL_TAX_AMOUNT' => 'Subtotal + Impuestos',//pre shipping
    'LBL_EMAIL_PDF' => 'Enviar PDF por correo electrónico',
    'LBL_ADD_GROUP' => 'Añadir grupo',
    'LBL_DELETE_GROUP' => 'Eliminar grupo',
    'LBL_GROUP_NAME' => 'Nombre del grupo',
    'LBL_GROUP_TOTAL' => 'Total del grupo',
    'LBL_SHIPPING_TAX' => 'Impuesto de envío',
    'LBL_SHIPPING_TAX_AMT' => 'Impuesto de envío',
    'LBL_IMPORT_LINE_ITEMS' => 'Importar partidas',
    'LBL_CREATE_OPPORTUNITY' => 'Crear oportunidad',
    'LBL_SUBTOTAL_AMOUNT_USDOLLAR' => 'Subtotal (moneda predeterminada)',
    'LBL_DISCOUNT_AMOUNT_USDOLLAR' => 'Descuento (moneda predeterminada)',
    'LBL_TAX_AMOUNT_USDOLLAR' => 'Impuestos (moneda predeterminada)',
    'LBL_SHIPPING_AMOUNT_USDOLLAR' => 'Envío (moneda predeterminada)',
    'LBL_TOTAL_AMT_USDOLLAR' => 'Total (moneda predeterminada)',
    'LBL_SHIPPING_TAX_AMT_USDOLLAR' => 'Impuesto de envío (moneda predeterminada)',
    'LBL_GRAND_TOTAL_USDOLLAR' => 'Total general (moneda predeterminada)',
    'LBL_QUOTE_TO' => 'Cotización Para',

    'LBL_SUBTOTAL_TAX_AMOUNT_USDOLLAR' => 'Subtotal + Impuestos (moneda predeterminada)',
    'LBL_AOS_QUOTES_AOS_CONTRACTS' => 'Cotizaciones: Contratos',
    'LBL_AOS_QUOTES_AOS_INVOICES' => 'Cotizaciones: Facturas',
    'LBL_AOS_LINE_ITEM_GROUPS' => 'Grupos de partidas',
    'LBL_AOS_PRODUCT_QUOTES' => 'Cotizaciones de Productos',
    'LBL_AOS_QUOTES_PROJECT' => 'Cotizaciones: Proyecto',
);

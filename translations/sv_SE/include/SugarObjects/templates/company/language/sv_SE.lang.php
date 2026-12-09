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
    'ERR_DELETE_RECORD' => 'Ett postnummer måste anges för att ta bort organisationen.',
    'LBL_ACCOUNT_NAME' => 'Företagsnamn:',
    'LBL_ACCOUNT' => 'Företag:',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Aktiviteter',
    'LBL_ADDRESS_INFORMATION' => 'Adressuppgifter',
    'LBL_ANNUAL_REVENUE' => 'Årlig omsättning:',
    'LBL_ANY_ADDRESS' => 'Valfri adress:',
    'LBL_ANY_EMAIL' => 'Valfri e-postadress:',
    'LBL_EMAIL_NON_PRIMARY' => 'Icke primära e-postadresser',
    'LBL_ANY_PHONE' => 'Valfritt telefonnummer:',
    'LBL_ASSIGNED_TO_NAME' => 'Användare:',
    'LBL_RATING' => 'Betyg',
    'LBL_ASSIGNED_TO' => 'Tilldelad till:',
    'LBL_ASSIGNED_USER' => 'Tilldelad till:',
    'LBL_ASSIGNED_TO_ID' => 'Tilldelad till:',
    'LBL_BILLING_ADDRESS_CITY' => 'Faktureringsort:',
    'LBL_BILLING_ADDRESS_COUNTRY' => 'Faktureringsland:',
    'LBL_BILLING_ADDRESS_POSTALCODE' => 'Faktureringspostnummer:',
    'LBL_BILLING_ADDRESS_STATE' => 'Faktureringsregion:',
    'LBL_BILLING_ADDRESS_STREET_2' => 'Faktureringsgata 2',
    'LBL_BILLING_ADDRESS_STREET_3' => 'Faktureringsgata 3',
    'LBL_BILLING_ADDRESS_STREET_4' => 'Faktureringsgata 4',
    'LBL_BILLING_ADDRESS_STREET' => 'Faktureringsgata:',
    'LBL_BILLING_ADDRESS' => 'Faktureringsadress:',
    'LBL_ACCOUNT_INFORMATION' => 'Företagsuppgifter',
    'LBL_CITY' => 'Ort:',
    'LBL_CONTACTS_SUBPANEL_TITLE' => 'Kontakter',
    'LBL_COUNTRY' => 'Land:',
    'LBL_DATE_ENTERED' => 'Skapad den:',
    'LBL_DATE_MODIFIED' => 'Ändrad den:',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Organisationer',
    'LBL_DESCRIPTION_INFORMATION' => 'Beskrivningsuppgifter',
    'LBL_DESCRIPTION' => 'Beskrivning:',
    'LBL_DUPLICATE' => 'Möjlig dubblett av organisation',
    'LBL_EMAIL' => 'E-postadress:',
    'LBL_EMPLOYEES' => 'Anställda:',
    'LBL_FAX' => 'Fax:',
    'LBL_INDUSTRY' => 'Bransch:',
    'LBL_LIST_ACCOUNT_NAME' => 'Organisationsnamn',
    'LBL_LIST_CITY' => 'Ort',
    'LBL_LIST_EMAIL_ADDRESS' => 'E-postadress',
    'LBL_LIST_PHONE' => 'Telefon',
    'LBL_LIST_STATE' => 'Region',
    'LBL_MEMBER_OF' => 'Medlem i:',
    'LBL_MEMBER_ORG_SUBPANEL_TITLE' => 'Medlemsorganisationer',
    'LBL_NAME' => 'Namn:',
    'LBL_OTHER_EMAIL_ADDRESS' => 'Annan e-postadress:',
    'LBL_OTHER_PHONE' => 'Annan telefon:',
    'LBL_OWNERSHIP' => 'Ägarskap:',
    'LBL_PARENT_ACCOUNT_ID' => 'Överordnat organisations-id',
    'LBL_PHONE_ALT' => 'Alternativ telefon:',
    'LBL_PHONE_FAX' => 'Telefonfax:',
    'LBL_PHONE_OFFICE' => 'Telefon till kontoret:',
    'LBL_PHONE' => 'Telefon:',
    'LBL_EMAIL_ADDRESS' => 'E-postadress',
    'LBL_EMAIL_ADDRESSES' => 'E-postadress(er)',
    'LBL_POSTAL_CODE' => 'Postnummer:',
    'LBL_SAVE_ACCOUNT' => 'Spara organisation',
    'LBL_SHIPPING_ADDRESS_CITY' => 'Leveransort:',
    'LBL_SHIPPING_ADDRESS_COUNTRY' => 'Leveransland:',
    'LBL_SHIPPING_ADDRESS_POSTALCODE' => 'Leveranspostnummer:',
    'LBL_SHIPPING_ADDRESS_STATE' => 'Leveransregion:',
    'LBL_SHIPPING_ADDRESS_STREET_2' => 'Leveransgata 2',
    'LBL_SHIPPING_ADDRESS_STREET_3' => 'Leveransgata 3',
    'LBL_SHIPPING_ADDRESS_STREET_4' => 'Leveransgata 4',
    'LBL_SHIPPING_ADDRESS_STREET' => 'Leveransgata:',
    'LBL_SHIPPING_ADDRESS' => 'Leveransadress:',

    'LBL_STATE' => 'Region:',
    'LBL_TICKER_SYMBOL' => 'Aktiesymbol:',
    'LBL_TYPE' => 'Typ:',
    'LBL_WEBSITE' => 'Webbplats:',

    'LNK_ACCOUNT_LIST' => 'Organisationer',
    'LNK_NEW_ACCOUNT' => 'Skapa organisation',

    'MSG_DUPLICATE' => 'Organisationsposten som du ska skapa kan vara en dubblett av en befintlig organisationspost. Organisationsposter med liknande namn listas nedan.<br>Klicka på Skapa organisation för att fortsätta skapa den nya organisationen, eller välj en befintlig organisation i listan nedan.',
    'MSG_SHOW_DUPLICATES' => 'Organisationsposten som du ska skapa kan vara en dubblett av en befintlig organisationspost. Organisationsposter med liknande namn listas nedan.<br>Klicka på Spara för att fortsätta skapa den nya organisationen, eller på Avbryt för att återgå till modulen utan att skapa organisationen.',

    'NTC_DELETE_CONFIRMATION' => 'Vill du verkligen ta bort den här posten?',

    'LBL_EDIT_BUTTON' => 'Redigera  ',
    'LBL_REMOVE' => 'Ta bort',

);

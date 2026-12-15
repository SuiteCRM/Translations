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
    'LBL_ASSIGNED_TO_ID' => 'Tilldelad användar-id',
    'LBL_ASSIGNED_TO_NAME' => 'Tilldelad till',
    'LBL_ID' => 'Id',
    'LBL_DATE_ENTERED' => 'Skapat datum',
    'LBL_DATE_MODIFIED' => 'Ändrat datum',
    'LBL_MODIFIED' => 'Ändrad av',
    'LBL_MODIFIED_NAME' => 'Ändrad av namn',
    'LBL_CREATED' => 'Skapad av',
    'LBL_DESCRIPTION' => 'Beskrivning',
    'LBL_DELETED' => 'Borttagen',
    'LBL_NAME' => 'Titel',
    'LBL_CREATED_USER' => 'Skapad av användare',
    'LBL_MODIFIED_USER' => 'Ändrad av användare',
    'ERR_DELETE_RECORD' => 'Ett post-id måste anges för att ta bort organisationen.',
    'LBL_ACCOUNT_NAME' => 'Titel',
    'LBL_ACCOUNT' => 'Organisation:',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Aktiviteter',
    'LBL_ADDRESS_INFORMATION' => 'Adressuppgifter',
    'LBL_ANNUAL_REVENUE' => 'Årlig omsättning:',
    'LBL_ANY_ADDRESS' => 'Valfri adress:',
    'LBL_ANY_EMAIL' => 'Valfri e-postadress:',
    'LBL_ANY_PHONE' => 'Valfritt telefonnummer:',
    'LBL_RATING' => 'Betyg',
    'LBL_ASSIGNED_USER' => 'Användare',
    'LBL_BILLING_ADDRESS_CITY' => 'Fakturaadress, ort:',
    'LBL_BILLING_ADDRESS_COUNTRY' => 'Fakturaadress, land:',
    'LBL_BILLING_ADDRESS_POSTALCODE' => 'Fakturaadress, postnummer:',
    'LBL_BILLING_ADDRESS_STATE' => 'Fakturaadress, delstat:',
    'LBL_BILLING_ADDRESS_STREET_2' => 'Fakturaadress, gata 2',
    'LBL_BILLING_ADDRESS_STREET_3' => 'Fakturaadress, gata 3',
    'LBL_BILLING_ADDRESS_STREET_4' => 'Fakturaadress, gata 4',
    'LBL_BILLING_ADDRESS_STREET' => 'Fakturaadress, gata:',
    'LBL_BILLING_ADDRESS' => 'Fakturaadress:',
    'LBL_ACCOUNT_INFORMATION' => 'Översikt',
    'LBL_CITY' => 'Ort:',
    'LBL_CONTACTS_SUBPANEL_TITLE' => 'Kontakter',
    'LBL_COUNTRY' => 'Land:',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Organisationer',
    'LBL_DUPLICATE' => 'Möjlig dubblett av organisation',
    'LBL_EMAIL' => 'E-post:',
    'LBL_EMPLOYEES' => 'Anställda:',
    'LBL_FAX' => 'Fax:',
    'LBL_INDUSTRY' => 'Bransch:',
    'LBL_LIST_ACCOUNT_NAME' => 'Organisationsnamn',
    'LBL_LIST_CITY' => 'Ort',
    'LBL_LIST_EMAIL_ADDRESS' => 'E-postadress',
    'LBL_LIST_PHONE' => 'Telefon',
    'LBL_LIST_STATE' => 'Delstat',
    'LBL_MEMBER_OF' => 'Medlem i:',
    'LBL_MEMBER_ORG_SUBPANEL_TITLE' => 'Medlemsorganisationer',
    'LBL_OTHER_EMAIL_ADDRESS' => 'Annan e-postadress:',
    'LBL_OTHER_PHONE' => 'Annat telefonnummer:',
    'LBL_OWNERSHIP' => 'Ägarskap:',
    'LBL_PARENT_ACCOUNT_ID' => 'Överordnad organisations-id',
    'LBL_PHONE_ALT' => 'Alternativt telefonnummer:',
    'LBL_PHONE_FAX' => 'Telefonfax:',
    'LBL_PHONE_OFFICE' => 'Telefon arbete:',
    'LBL_PHONE' => 'Telefon:',
    'LBL_POSTAL_CODE' => 'Postnummer:',
    'LBL_SAVE_ACCOUNT' => 'Spara organisation',
    'LBL_SHIPPING_ADDRESS_CITY' => 'Leveransadress, ort:',
    'LBL_SHIPPING_ADDRESS_COUNTRY' => 'Leveransadress, land:',
    'LBL_SHIPPING_ADDRESS_POSTALCODE' => 'Leveransadress, postnummer:',
    'LBL_SHIPPING_ADDRESS_STATE' => 'Leveransadress, delstat:',
    'LBL_SHIPPING_ADDRESS_STREET_2' => 'Leveransadress, gata 2',
    'LBL_SHIPPING_ADDRESS_STREET_3' => 'Leveransadress, gata 3',
    'LBL_SHIPPING_ADDRESS_STREET_4' => 'Leveransadress, gata 4',
    'LBL_SHIPPING_ADDRESS_STREET' => 'Leveransadress, gata:',
    'LBL_SHIPPING_ADDRESS' => 'Leveransadress:',
    'LBL_STATE' => 'Delstat eller region:',
    'LBL_TICKER_SYMBOL' => 'Kortnamn på börsen:',
    'LBL_TYPE' => 'Typ:',
    'LBL_WEBSITE' => 'Webbplats:',
    'LNK_ACCOUNT_LIST' => 'Organisationer',
    'LNK_NEW_ACCOUNT' => 'Skapa organisation',
    'MSG_DUPLICATE' => 'När du skapar denna organisation kan det leda till en dubblett. Du kan välja en organisation i listan nedan eller klicka på Spara för att fortsätta skapa en ny organisation med tidigare angivna uppgifter.',
    'MSG_SHOW_DUPLICATES' => 'När du skapar denna organisation kan det leda till en dubblett. Du kan klicka på Spara för att fortsätta skapa den nya organisationen med tidigare angivna uppgifter eller klicka på Avbryt.',
    'NTC_DELETE_CONFIRMATION' => 'Vill du verkligen ta bort den här posten?',
    'LBL_LIST_FORM_TITLE' => 'Fakturalista',
    'LBL_MODULE_NAME' => 'Fakturor',
    'LBL_MODULE_TITLE' => 'Fakturor: startsida',
    'LBL_HOMEPAGE_TITLE' => 'Mina fakturor',
    'LNK_NEW_RECORD' => 'Skapa faktura',
    'LNK_LIST' => 'Visa fakturor',
    'LBL_SEARCH_FORM_TITLE' => 'Sök fakturor',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Visa historik',
    'LBL_NEW_FORM_TITLE' => 'Ny faktura',
    'LBL_TERMS_C' => 'Villkor',
    'LBL_APPROVAL_ISSUE' => 'Problem med godkännande',
    'LBL_APPROVAL_STATUS' => 'Godkännandestatus',
    'LBL_BILLING_ACCOUNT' => 'Organisation',
    'LBL_BILLING_CONTACT' => 'Kontakt',
    'LBL_EXPIRATION' => 'Giltig till',
    'LBL_INVOICE_NUMBER' => 'Fakturanummer',
    'LBL_OPPORTUNITY' => 'Affärsmöjlighetens namn',
    'LBL_TEMPLATE_DDOWN_C' => 'Fakturamallar',
    'LBL_STAGE' => 'Offertfas',
    'LBL_TERM' => 'Betalningsvillkor',
    'LBL_SUBTOTAL_AMOUNT' => 'Delsumma',
    'LBL_DISCOUNT_AMOUNT' => 'Rabatt',
    'LBL_TAX_AMOUNT' => 'Skatt',
    'LBL_SHIPPING_AMOUNT' => 'Frakt',
    'LBL_TOTAL_AMT' => 'Summa',
    'VALUE' => 'Titel',
    'LBL_EMAIL_ADDRESSES' => 'E-postadresser',
    'LBL_LINE_ITEMS' => 'Rader',
    'LBL_GRAND_TOTAL' => 'Totalsumma',
    'LBL_QUOTE_NUMBER' => 'Offertnummer',
    'LBL_QUOTE_DATE' => 'Offertdatum',
    'LBL_INVOICE_DATE' => 'Fakturadatum',
    'LBL_DUE_DATE' => 'Förfallodatum',
    'LBL_STATUS' => 'Status',
    'LBL_INVOICE_STATUS' => 'Fakturastatus',
    'LBL_PRODUCT_QUANITY' => 'Antal',
    'LBL_PRODUCT_NAME' => 'Produkt',
    'LBL_PART_NUMBER' => 'Artikelnummer',
    'LBL_PRODUCT_NOTE' => 'Anteckning',
    'LBL_PRODUCT_DESCRIPTION' => 'Beskrivning',
    'LBL_LIST_PRICE' => 'Lista',
    'LBL_DISCOUNT_AMT' => 'Rabatt',
    'LBL_UNIT_PRICE' => 'Försäljningspris',
    'LBL_TOTAL_PRICE' => 'Summa',
    'LBL_VAT' => 'Skatt', //VAT
    'LBL_VAT_AMT' => 'Skattebelopp', //VAT
    'LBL_ADD_PRODUCT_LINE' => 'Lägg till produktrad',
    'LBL_SERVICE_NAME' => 'Tjänst',
    'LBL_SERVICE_LIST_PRICE' => 'Lista',
    'LBL_SERVICE_PRICE' => 'Försäljningspris',
    'LBL_SERVICE_DISCOUNT' => 'Rabatt',
    'LBL_ADD_SERVICE_LINE' => 'Lägg till tjänsterad ',
    'LBL_REMOVE_PRODUCT_LINE' => 'Ta bort',
    'LBL_PRINT_AS_PDF' => 'Skriv ut som PDF',
    'LBL_EMAIL_INVOICE' => 'Skicka faktura med e-post',
    'LBL_LIST_NUM' => 'Num',
    'LBL_PDF_NAME' => 'Faktura',
    'LBL_EMAIL_NAME' => 'Faktura för',
    'LBL_NO_TEMPLATE' => 'FEL\nInga mallar hittades. Om du inte har skapat en fakturamall går du till modulen för PDF-mallar och skapar en',
    'LBL_SUBTOTAL_TAX_AMOUNT' => 'Delsumma + skatt',//pre shipping
    'LBL_EMAIL_PDF' => 'Skicka PDF med e-post',
    'LBL_ADD_GROUP' => 'Lägg till grupp',
    'LBL_DELETE_GROUP' => 'Ta bort grupp',
    'LBL_GROUP_NAME' => 'Gruppnamn',
    'LBL_GROUP_TOTAL' => 'Gruppsumma',
    'LBL_SHIPPING_TAX' => 'Fraktskatt',
    'LBL_SHIPPING_TAX_AMT' => 'Fraktskatt',
    'LBL_IMPORT_LINE_ITEMS' => 'Importera rader',
    'LBL_SUBTOTAL_AMOUNT_USDOLLAR' => 'Delsumma (standardvaluta)',
    'LBL_DISCOUNT_AMOUNT_USDOLLAR' => 'Rabatt (standardvaluta)',
    'LBL_TAX_AMOUNT_USDOLLAR' => 'Skatt (standardvaluta)',
    'LBL_SHIPPING_AMOUNT_USDOLLAR' => 'Frakt (standardvaluta)',
    'LBL_TOTAL_AMT_USDOLLAR' => 'Summa (standardvaluta)',
    'LBL_SHIPPING_TAX_AMT_USDOLLAR' => 'Fraktskatt (standardvaluta)',
    'LBL_GRAND_TOTAL_USDOLLAR' => 'Totalsumma (standardvaluta)',
    'LBL_INVOICE_TO' => 'Faktureras till',
    'LBL_AOS_LINE_ITEM_GROUPS' => 'Radgrupper',
    'LBL_AOS_PRODUCT_QUOTES' => 'Produkt offerter',
    'LBL_AOS_QUOTES_AOS_INVOICES' => 'Offerter: fakturor',
);

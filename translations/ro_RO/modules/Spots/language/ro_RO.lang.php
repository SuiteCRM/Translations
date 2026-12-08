<?php
/**
 *
 * SugarCRM Community Edition is a customer relationship management program developed by
 * SugarCRM, Inc. Copyright (C) 2004-2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SuiteCRM Ltd.
 * Copyright (C) 2011 - 2025 SuiteCRM Ltd.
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
    'LBL_ASSIGNED_TO_ID' => 'Id atribuit utilizatorului',
    'LBL_ASSIGNED_TO_NAME' => 'Atrbuit lui',
    'LBL_SECURITYGROUPS' => 'Grupuri securitate',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Grupuri de securitate',
    'LBL_ID' => 'ID-ul',
    'LBL_DATE_ENTERED' => 'Data intrare',
    'LBL_DATE_MODIFIED' => 'Data modificare',
    'LBL_MODIFIED' => 'Modificat de',
    'LBL_MODIFIED_NAME' => 'Modificat de Nume',
    'LBL_CREATED' => 'Creat de',
    'LBL_DESCRIPTION' => 'Descriere: ',
    'LBL_DELETED' => 'Șters',
    'LBL_NAME' => 'Nume: ',
    'LBL_CREATED_USER' => 'Creat de utilizator',
    'LBL_MODIFIED_USER' => 'Modificat de utilizator',
    'LBL_LIST_NAME' => 'Prenume',
    'LBL_EDIT_BUTTON' => 'Editați',
    'LBL_REMOVE' => 'Înlătură',
    'LBL_LIST_FORM_TITLE' => 'Listă Pivot',
    'LBL_MODULE_NAME' => 'Pivot',
    'LBL_MODULE_TITLE' => 'Pivot',
    'LBL_HOMEPAGE_TITLE' => 'Pivotul meu',
    'LNK_NEW_RECORD' => 'Creează Pivot',
    'LNK_LIST' => 'Vizualizează Pivot',
    'LBL_SEARCH_FORM_TITLE' => 'Caută Pivot',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Vezi istoric',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activitati',
    'LBL_NEW_FORM_TITLE' => 'Pivot nou',
    'LBL_CONFIG' => 'Configurare',
    'LBL_TYPE' => 'Zonă de analiză',
    'LNK_SPOT_LIST' => 'Vizualizare Spoturi',
    'LNK_SPOT_CREATE' => 'Creare Spot',

    //Analytics
    'LBL_AN_CONFIGURATION' => 'Configurare',

    'LBL_AN_UNSUPPORTED_DB' => 'Ne cerem scuze, Suite Spots sunt configurate în prezent doar pentru MySQL și MS SQL',

    //Analytics labels for accounts pivot
    'LBL_AN_ACCOUNTS_ACCOUNT_NAME' => 'Nume',
    'LBL_AN_ACCOUNTS_ACCOUNT_TYPE' => 'Tip cont',
    'LBL_AN_ACCOUNTS_ACCOUNT_INDUSTRY' => 'Industrie',
    'LBL_AN_ACCOUNTS_ACCOUNT_BILLING_COUNTRY' => 'Facturare - Ţară',

    //Analytics labels for leads pivot
    'LBL_AN_LEADS_ASSIGNED_USER' => 'Atribuit utilizatorului',
    'LBL_AN_LEADS_STATUS' => 'Status',
    'LBL_AN_LEADS_LEAD_SOURCE' => 'Sursă Pistă',
    'LBL_AN_LEADS_CAMPAIGN_NAME' => 'Denumire Campanie',
    'LBL_AN_LEADS_YEAR' => 'An',
    'LBL_AN_LEADS_QUARTER' => 'Trimestru',
    'LBL_AN_LEADS_MONTH' => 'Lună',
    'LBL_AN_LEADS_WEEK' => 'Săptămână',
    'LBL_AN_LEADS_DAY' => 'Zi',

    //Analytics labels for sales pivot
    'LBL_AN_SALES_ACCOUNT_NAME' => 'Nume cont',
    'LBL_AN_SALES_OPPORTUNITY_NAME' => 'Nume oportunitate',
    'LBL_AN_SALES_ASSIGNED_USER' => 'Atribuit utilizatorului',
    'LBL_AN_SALES_OPPORTUNITY_TYPE' => 'Tip oportunitate',
    'LBL_AN_SALES_LEAD_SOURCE' => 'Sursă Pistă',
    'LBL_AN_SALES_AMOUNT' => 'Suma, valoare',
    'LBL_AN_SALES_STAGE' => 'Stadiul',
    'LBL_AN_SALES_PROBABILITY' => 'Probabilitate',
    'LBL_AN_SALES_DATE' => 'Data vânzării',
    'LBL_AN_SALES_QUARTER' => 'Trimestrul vânzării',
    'LBL_AN_SALES_MONTH' => 'Luna vânzării',
    'LBL_AN_SALES_WEEK' => 'Săptămâna vânzării',
    'LBL_AN_SALES_DAY' => 'Ziua vânzării',
    'LBL_AN_SALES_YEAR' => 'Anul vânzării',
    'LBL_AN_SALES_CAMPAIGN' => 'Campanie',

    //Analytics labels for service pivot
    'LBL_AN_SERVICE_ACCOUNT_NAME' => 'Nume cont',
    'LBL_AN_SERVICE_STATE' => 'Județ',
    'LBL_AN_SERVICE_STATUS' => 'Status',
    'LBL_AN_SERVICE_PRIORITY' => 'Prioritate',
    'LBL_AN_SERVICE_CREATED_DAY' => 'Zi creare',
    'LBL_AN_SERVICE_CREATED_WEEK' => 'Săptămână creare',
    'LBL_AN_SERVICE_CREATED_MONTH' => 'Lună creare',
    'LBL_AN_SERVICE_CREATED_QUARTER' => 'Trimestru creare',
    'LBL_AN_SERVICE_CREATED_YEAR' => 'An creare',
    'LBL_AN_SERVICE_CONTACT_NAME' => 'Denumire contact',
    'LBL_AN_SERVICE_ASSIGNED_TO' => 'Atribuit utilizatorului',

    //Analytics labels for the activities pivot
    'LBL_AN_ACTIVITIES_TYPE' => 'Tip',
    'LBL_AN_ACTIVITIES_NAME' => 'Nume',
    'LBL_AN_ACTIVITIES_STATUS' => 'Status',
    'LBL_AN_ACTIVITIES_ASSIGNED_TO' => 'Atribuit utilizatorului',

    //Analytics labels for the marketing pivot
    'LBL_AN_MARKETING_STATUS' => 'Status',
    'LBL_AN_MARKETING_TYPE' => 'Tip',
    'LBL_AN_MARKETING_BUDGET' => 'Buget',
    'LBL_AN_MARKETING_EXPECTED_COST' => 'Cost estimat',
    'LBL_AN_MARKETING_EXPECTED_REVENUE' => 'Venituri Estimate',
    'LBL_AN_MARKETING_OPPORTUNITY_NAME' => 'Nume oportunitate',
    'LBL_AN_MARKETING_OPPORTUNITY_AMOUNT' => 'Cantitate Oportunitate',
    'LBL_AN_MARKETING_OPPORTUNITY_SALES_STAGE' => 'Etapa de vânzare a oportunității',
    'LBL_AN_MARKETING_OPPORTUNITY_ASSIGNED_TO' => 'Oportunitate atribuită lui',
    'LBL_AN_MARKETING_ACCOUNT_NAME' => 'Nume cont',

    //Analytics labels for the marketing activities pivot
    'LBL_AN_MARKETINGACTIVITY_CAMPAIGN_NAME' => 'Denumire Campanie',
    'LBL_AN_MARKETINGACTIVITY_ACTIVITY_DATE' => 'Data activității',
    'LBL_AN_MARKETINGACTIVITY_ACTIVITY_TYPE' => 'Tip de activității',
    'LBL_AN_MARKETINGACTIVITY_RELATED_TYPE' => 'Tip asociat',
    'LBL_AN_MARKETINGACTIVITY_RELATED_ID' => 'ID asociat',

    //Analytics labels for the quotes pivot
    'LBL_AN_QUOTES_OPPORTUNITY_NAME' => 'Nume oportunitate',
    'LBL_AN_QUOTES_OPPORTUNITY_TYPE' => 'Tip oportunitate',
    'LBL_AN_QUOTES_OPPORTUNITY_LEAD_SOURCE' => 'Sursă potențial client a oportunității',
    'LBL_AN_QUOTES_OPPORTUNITY_SALES_STAGE' => 'Etapa de vânzare a oportunității',
    'LBL_AN_QUOTES_ACCOUNT_NAME' => 'Nume cont',
    'LBL_AN_QUOTES_CONTACT_NAME' => 'Denumire contact',
    'LBL_AN_QUOTES_ITEM_NAME' => 'Numele elementului',
    'LBL_AN_QUOTES_ITEM_TYPE' => 'Tip articol',
    'LBL_AN_QUOTES_ITEM_CATEGORY' => 'Categorie articol',
    'LBL_AN_QUOTES_ITEM_QTY' => 'Cantitate articol',
    'LBL_AN_QUOTES_ITEM_LIST_PRICE' => 'Preț de listă articol',
    'LBL_AN_QUOTES_ITEM_SALE_PRICE' => 'Preț de vânzare articol',
    'LBL_AN_QUOTES_ITEM_COST_PRICE' => 'Preț de cost articol',
    'LBL_AN_QUOTES_ITEM_DISCOUNT_PRICE' => 'Preț redus articol',
    'LBL_AN_QUOTES_ITEM_DISCOUNT_AMOUNT' => 'Sumă de discont',
    'LBL_AN_QUOTES_ITEM_TOTAL' => 'Total articol',
    'LBL_AN_QUOTES_GRAND_TOTAL' => 'Total general',
    'LBL_AN_QUOTES_ASSIGNED_TO' => 'Atribuit utilizatorului',
    'LBL_AN_QUOTES_DATE_CREATED' => 'Data intrare',
    'LBL_AN_QUOTES_DAY_CREATED' => 'Ziua creării',
    'LBL_AN_QUOTES_WEEK_CREATED' => 'Săptămâna creării',
    'LBL_AN_QUOTES_MONTH_CREATED' => 'Luna creării',
    'LBL_AN_QUOTES_QUARTER_CREATED' => 'Trimestrul creării',
    'LBL_AN_QUOTES_YEAR_CREATED' => 'Anul creării',

    //Error message when there are multiple values for the label
    'LBL_AN_DUPLICATE_LABEL_FOR_SUBAREA' => 'Eroare la determinarea etichetei pentru sub-zona pivot',
);

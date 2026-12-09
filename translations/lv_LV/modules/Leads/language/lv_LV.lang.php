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
    //DON'T CONVERT THESE THEY ARE MAPPINGS
    'db_last_name' => 'LBL_LIST_LAST_NAME',
    'db_first_name' => 'LBL_LIST_FIRST_NAME',
    'db_title' => 'LBL_LIST_TITLE',
    'db_email1' => 'LBL_LIST_EMAIL_ADDRESS',
    'db_account_name' => 'LBL_LIST_ACCOUNT_NAME',
    'db_email2' => 'LBL_LIST_EMAIL_ADDRESS',
    //END DON'T CONVERT

    'ERR_DELETE_RECORD' => 'Ir jānorāda ieraksta numurus, lai dzēstu interesentu.',
    'LBL_ACCOUNT_DESCRIPTION' => 'Uzņēmuma apraksts',
    'LBL_ACCOUNT_ID' => 'Account ID',
    'LBL_ACCOUNT_NAME' => 'Uzņēmuma nosaukums:',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activities',
    'LBL_ADDRESS_INFORMATION' => 'Address Information',
    'LBL_ALT_ADDRESS_CITY' => 'Cita adrese - pilsēta',
    'LBL_ALT_ADDRESS_COUNTRY' => 'Cita adrese - valsts',
    'LBL_ALT_ADDRESS_POSTALCODE' => 'Cita adrese - pasta indekss',
    'LBL_ALT_ADDRESS_STATE' => 'Cita adrese - Novads',
    'LBL_ALT_ADDRESS_STREET_2' => 'Cita adrese - iela 2',
    'LBL_ALT_ADDRESS_STREET_3' => 'Cita adrese - iela 3',
    'LBL_ALT_ADDRESS_STREET' => 'Cita adrese - iela',
    'LBL_ALTERNATE_ADDRESS' => 'Other Address:',
    'LBL_ALT_ADDRESS' => 'Other Address:',
    'LBL_ANY_ADDRESS' => 'Any Address:',
    'LBL_ANY_EMAIL' => 'Any Email:',
    'LBL_ANY_PHONE' => 'Any Phone:',
    'LBL_ASSIGNED_TO_NAME' => 'Assigned to',
    'LBL_ASSIGNED_TO_ID' => 'Assigned User:',
    'LBL_CITY' => 'City:',
    'LBL_CONTACT_ID' => 'Kontakta ID',
    'LBL_CONTACT_INFORMATION' => 'OVERVIEW', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_CONTACT_NAME' => 'Interesenta vārds:',
    'LBL_CONTACT_OPP_FORM_TITLE' => 'Interesents-Iespēja:',
    'LBL_CONTACT_ROLE' => 'Role:',
    'LBL_CONTACT' => 'Interesents:',
    'LBL_CONVERTED_ACCOUNT' => 'Konvertētais uzņēmums:',
    'LBL_CONVERTED_CONTACT' => 'Konvertētā kontaktpersona:',
    'LBL_CONVERTED_OPP' => 'Konvertētā iespēja:',
    'LBL_CONVERTED' => 'Converted',
    'LBL_CONVERTLEAD_BUTTON_KEY' => 'V',
    'LBL_CONVERTLEAD_TITLE' => 'Konvertēt interesentu',
    'LBL_CONVERTLEAD' => 'Convert Lead',
    'LBL_CONVERTLEAD_WARNING' => 'Brīdinājums: Jūs vēlaties konvertēt Interesentu, kura statuss ir "Konvertēts". Kontaktpersonas un/vai Uzņēmuma ieraksti šim interesentam, iespējams, jau ir izveidoti. Ja vēlies konvertēt interesentu, spied Saglabāt. Ja nevēlies konvertēt Interesentu spied Atcelt.',
    'LBL_CONVERTLEAD_WARNING_INTO_RECORD' => ' Iespējama kontaktpersona: ',
    'LBL_COUNTRY' => 'Country:',
    'LBL_CREATED_NEW' => 'Izveidots jauns',
    'LBL_CREATED_ACCOUNT' => 'Created a new account',
    'LBL_CREATED_CALL' => 'Created a new call',
    'LBL_CREATED_CONTACT' => 'Created a new contact',
    'LBL_CREATED_MEETING' => 'Created a new meeting',
    'LBL_CREATED_OPPORTUNITY' => 'Created a new opportunity',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Leads',
    'LBL_DEPARTMENT' => 'Department:',
    'LBL_DESCRIPTION' => 'Apraksts:',
    'LBL_DO_NOT_CALL' => 'Do Not Call:',
    'LBL_DOCUMENTS_SUBPANEL_TITLE' => 'Documents',
    'LBL_DUPLICATE' => 'Līdzīgi interesenti',
    'LBL_EMAIL_ADDRESS' => 'Email Address:',
    'LBL_EMAIL_OPT_OUT' => 'Email Opt Out:',
    'LBL_EXISTING_ACCOUNT' => 'Used an existing account',
    'LBL_EXISTING_CONTACT' => 'Used an existing contact',
    'LBL_EXISTING_OPPORTUNITY' => 'Used an existing opportunity',
    'LBL_FAX_PHONE' => 'Fax:',
    'LBL_FIRST_NAME' => 'First Name:',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'History',
    'LBL_HOME_PHONE' => 'Home Phone:',
    'LBL_IMPORT_VCARD' => 'Import vCard',
    'LBL_VCARD' => 'vCard',
    'LBL_IMPORT_VCARDTEXT' => 'Automātiski izveidot jaunu interesentu importējot vCard no failu sistēmas.',
    'LBL_INVALID_EMAIL' => 'Invalid Email:',
    'LBL_INVITEE' => 'Direct Reports',
    'LBL_LAST_NAME' => 'Last Name:',
    'LBL_LEAD_SOURCE_DESCRIPTION' => 'Interesenta avota apraksts:',
    'LBL_LEAD_SOURCE' => 'Lead Source:',
    'LBL_LIST_ACCEPT_STATUS' => 'Accept Status',
    'LBL_LIST_ACCOUNT_NAME' => 'Uzņēmuma nosaukums',
    'LBL_LIST_CONTACT_NAME' => 'Interesenta vārds',
    'LBL_LIST_CONTACT_ROLE' => 'Role',
    'LBL_LIST_DATE_ENTERED' => 'Izveidošanas datums',
    'LBL_LIST_EMAIL_ADDRESS' => 'Email',
    'LBL_LIST_FIRST_NAME' => 'First Name',
    'LBL_LIST_FORM_TITLE' => 'Interesentu saraksts',
    'LBL_LIST_LAST_NAME' => 'Last Name',
    'LBL_LIST_LEAD_SOURCE_DESCRIPTION' => 'Interesenta avota apraksts',
    'LBL_LIST_LEAD_SOURCE' => 'Interesenta avots',
    'LBL_LIST_MY_LEADS' => 'Mani interesenti',
    'LBL_LIST_NAME' => 'Vārds:',
    'LBL_LIST_PHONE' => 'Office Phone',
    'LBL_LIST_REFERED_BY' => 'Ieteica',
    'LBL_LIST_STATUS' => 'Status',
    'LBL_LIST_TITLE' => 'Amats',
    'LBL_MOBILE_PHONE' => 'Mobile:',
    'LBL_MODULE_NAME' => 'Leads',
    'LBL_MODULE_TITLE' => 'Interesenti: Sākums',
    'LBL_NAME' => 'Vārds:',
    'LBL_NEW_FORM_TITLE' => 'Jauns interesents',
    'LBL_OFFICE_PHONE' => 'Office Phone:',
    'LBL_OPP_NAME' => 'Opportunity Name:',
    'LBL_OPPORTUNITY_AMOUNT' => 'Summa:',
    'LBL_OPPORTUNITY_ID' => 'Iespējas ID:',
    'LBL_OPPORTUNITY_NAME' => 'Opportunity Name:',
    'LBL_OTHER_EMAIL_ADDRESS' => 'Other Email:',
    'LBL_OTHER_PHONE' => 'Other Phone:',
    'LBL_PHONE' => 'Phone:',
    'LBL_PORTAL_APP' => 'Portāla lietojumprogramma',
    'LBL_PORTAL_INFORMATION' => 'Portal Information',
    'LBL_PORTAL_NAME' => 'Portal Name:',
    'LBL_POSTAL_CODE' => 'Postal Code:',
    'LBL_STREET' => 'Street',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Pamatadrese - Pilsēta',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Pamatadrese - Valsts',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Pamatadrese - Pasta indekss',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Pamatadrese - Novads',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Pamatadrese - Iela 2',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Pamatadrese - Iela 3',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Pamatadrese - Iela',
    'LBL_PRIMARY_ADDRESS' => 'Primary Address:',
    'LBL_REFERED_BY' => 'Ieteica:',
    'LBL_REPORTS_TO_ID' => 'Vadītāja ID:',
    'LBL_REPORTS_TO' => 'Reports To:',
    'LBL_SALUTATION' => 'Salutation',
    'LBL_MODIFIED' => 'Rediģēja',
    'LBL_CREATED' => 'Created By',
    'LBL_SEARCH_FORM_TITLE' => 'Interesentu meklēšana',
    'LBL_SELECT_CHECKED_BUTTON_LABEL' => 'Atlasīt izvēlētos interesentus',
    'LBL_SELECT_CHECKED_BUTTON_TITLE' => 'Select Checked Leads',
    'LBL_STATE' => 'State/Region:',
    'LBL_STATUS_DESCRIPTION' => 'Statusa apraksts:',
    'LBL_STATUS' => 'Status:',
    'LBL_TITLE' => 'Job Title:',
    'LNK_IMPORT_VCARD' => 'Izveidot interesentu no vCard',
    'LNK_LEAD_LIST' => 'Skatīt interesentus',
    'LNK_NEW_ACCOUNT' => 'Create Account',
    'LNK_NEW_APPOINTMENT' => 'Create Appointment',
    'LNK_NEW_CONTACT' => 'Create Contact',
    'LNK_NEW_LEAD' => 'Create Lead',
    'LNK_NEW_NOTE' => 'Create Note',
    'LNK_NEW_TASK' => 'Create Task',
    'LNK_NEW_CASE' => 'Create Case',
    'LNK_NEW_CALL' => 'Log Call',
    'LNK_NEW_MEETING' => 'Schedule Meeting',
    'LNK_NEW_OPPORTUNITY' => 'Create Opportunity',
    'LNK_SELECT_ACCOUNTS' => '<b>vai</b> izvēlēties uzņēmumu',
    'LNK_SELECT_CONTACTS' => ' <b>OR</b> Select Contact',
    'NTC_DELETE_CONFIRMATION' => 'Are you sure you want to delete this record?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_REMOVE_CONFIRMATION' => 'Vai tiešām vēlaties izņemt šo  interesentu no pieteikuma?',
    'LBL_CAMPAIGN_LIST_SUBPANEL_TITLE' => 'Campaigns',
    'LBL_CAMPAIGN' => 'Campaign:',
    'LBL_LIST_ASSIGNED_TO_NAME' => 'Assigned User',
    'LBL_PROSPECT_LIST' => 'Prospect List',
    'LBL_CAMPAIGN_LEAD' => 'Campaigns',
    'LBL_BIRTHDATE' => 'Birthdate:',
    'LBL_ASSISTANT_PHONE' => 'Assistant Phone',
    'LBL_ASSISTANT' => 'Assistant',
    'LBL_CREATED_USER' => 'Created User',
    'LBL_MODIFIED_USER' => 'Modified User',
    'LBL_CAMPAIGNS' => 'Campaigns',
    'LBL_CONVERT_MODULE_NAME' => 'Module',
    'LBL_CONVERT_REQUIRED' => 'Required',
    'LBL_CONVERT_SELECT' => 'Atļaut izvēli',
    'LBL_CONVERT_COPY' => 'Kopēt datus',
    'LBL_CONVERT_EDIT' => 'Edit',
    'LBL_CONVERT_DELETE' => 'Delete',
    'LBL_CONVERT_ADD_MODULE' => 'Pievienot moduli',
    'LBL_CREATE' => 'Create',
    'LBL_SELECT' => '<b>VAI</b> Izvēlēties',
    'LBL_WEBSITE' => 'Website',
    'LNK_IMPORT_LEADS' => 'Importēt interesentus',
//Convert lead tooltips
    'LBL_MODULE_TIP' => 'Modulis, kurā izveidot jaunu ierakstu',
    'LBL_REQUIRED_TIP' => 'Pirms Interesents var tikt konvertēts jābūt izveidotam vai atlasītam modulim.',
    'LBL_COPY_TIP' => 'Ja atzīmēts, lauki no interesenta tiks kopēti uz laukiem ar tādu pašu nosaukumu jaunizveidotajos ierakstos.',
    'LBL_SELECTION_TIP' => 'Moduļi ar saistīto lauku Kontaktpersonu modulī var tikt atlasīti nevis izveidoti interesentu konvertēšanas procesā.',
    'LBL_EDIT_TIP' => 'Modificēt konvertēšanas izkārtojumu šim modulim.',
    'LBL_DELETE_TIP' => 'Izņemt šo moduli no konvertēšanas izkārtojuma.',

    'LBL_ACTIVITIES_MOVE' => 'Pārvietot darbības uz',
    'LBL_ACTIVITIES_COPY' => 'Kopēt darbības uz',
    'LBL_ACTIVITIES_MOVE_HELP' => "Norādiet ierakstu uz kuru pārvietot interesenta darbības. Uzdevumi, zvani, tikšanās, piezīmes un e-pasti tiks pārvietoti uz atzīmētajiem ierakstiem.",
    'LBL_ACTIVITIES_COPY_HELP' => "Norādiet ierakstu(-us), kuriem veidot kopijas no interesenta darbībām. Jauni uzdevumi, zvani, tikšanās un piezīmes tiks veidotas katram no atzīmētiem  ierakstiem. E-pasti tiks sasaistīti ar atzīmēto(-ajiem) ierakstu(-iem)",
    //For export labels
    'LBL_CAMPAIGN_ID' => 'Campaign ID',
    'LBL_EDITLAYOUT' => 'Edit Layout' /*for 508 compliance fix*/,
    'LBL_ENTERDATE' => 'Enter Date' /*for 508 compliance fix*/,
    'LBL_LOADING' => 'Loading' /*for 508 compliance fix*/,
    'LBL_EDIT_INLINE' => 'Edit' /*for 508 compliance fix*/,
    'LBL_FP_EVENTS_LEADS_1_FROM_FP_EVENTS_TITLE' => 'Events',
);

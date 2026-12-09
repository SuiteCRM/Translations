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

    'ERR_DELETE_RECORD' => 'A record number must be specified to delete the lead.',
    'LBL_ACCOUNT_DESCRIPTION' => 'Харилцагчийн тайлбар',
    'LBL_ACCOUNT_ID' => 'Аккаунт ID',
    'LBL_ACCOUNT_NAME' => 'Байгууллагын Нэр:',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Үйл ажиллагаа',
    'LBL_ADDRESS_INFORMATION' => 'Хаягын мэдээлэл',
    'LBL_ALT_ADDRESS_CITY' => 'Нэмэлт хаяг - Хот',
    'LBL_ALT_ADDRESS_COUNTRY' => 'Нэмэлт Хаяг - Улс',
    'LBL_ALT_ADDRESS_POSTALCODE' => 'Нэмэлт хаяг - Шуудангийн код',
    'LBL_ALT_ADDRESS_STATE' => 'Нэмэлт Хаяг - Аймаг/муж',
    'LBL_ALT_ADDRESS_STREET_2' => 'Нэмэлт Хаяг - Гудамж 2',
    'LBL_ALT_ADDRESS_STREET_3' => 'Нэмэлт Хаяг - Гудамж 3',
    'LBL_ALT_ADDRESS_STREET' => 'Нэмэлт Хаяг - Гудамж',
    'LBL_ALTERNATE_ADDRESS' => 'Бусад хаяг:',
    'LBL_ALT_ADDRESS' => 'Бусад хаяг:',
    'LBL_ANY_ADDRESS' => 'Дурын хаяг:',
    'LBL_ANY_EMAIL' => 'Дурын Е-Майл:',
    'LBL_ANY_PHONE' => 'Дурын Утас:',
    'LBL_ASSIGNED_TO_NAME' => 'Хариуцагч',
    'LBL_ASSIGNED_TO_ID' => 'Хариуцагч:',
    'LBL_CITY' => 'Хот:',
    'LBL_CONTACT_ID' => 'Харилцагчийн ID',
    'LBL_CONTACT_INFORMATION' => 'OVERVIEW', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_CONTACT_NAME' => 'Сонирхолын нэр:',
    'LBL_CONTACT_OPP_FORM_TITLE' => 'Сонирхол-Боломж:',
    'LBL_CONTACT_ROLE' => 'Үүрэг:',
    'LBL_CONTACT' => 'Сонирхол:',
    'LBL_CONVERTED_ACCOUNT' => 'Хөрвүүлсэн харилцагч:',
    'LBL_CONVERTED_CONTACT' => 'Хөрвүүлсэн хүн:',
    'LBL_CONVERTED_OPP' => 'Хөрвүүлсэн боломж:',
    'LBL_CONVERTED' => 'Хувиргасан',
    'LBL_CONVERTLEAD_BUTTON_KEY' => 'V',
    'LBL_CONVERTLEAD_TITLE' => 'Сонирхолыг хөврүүлэх',
    'LBL_CONVERTLEAD' => 'Сонирхолыг хөврүүлэх',
    'LBL_CONVERTLEAD_WARNING' => 'Warning: The status of the Lead you are about to convert is "Converted". Contact and/or Account records may already have been created from the Lead. If you wish to continue with converting the Lead, click Save. To go back to the Lead without converting it, click Cancel.',
    'LBL_CONVERTLEAD_WARNING_INTO_RECORD' => ' Possible Contact: ',
    'LBL_COUNTRY' => 'Улс:',
    'LBL_CREATED_NEW' => 'Шинээр үүсгэв',
    'LBL_CREATED_ACCOUNT' => 'Шинэ харилцагч үүсгэв',
    'LBL_CREATED_CALL' => 'Шинэ дуудлага үүсгэв',
    'LBL_CREATED_CONTACT' => 'Шинэ харилцагч бүртгэв',
    'LBL_CREATED_MEETING' => 'Шинэ уулзалт үүсгэв',
    'LBL_CREATED_OPPORTUNITY' => 'Шинэ боломж үүсгэв',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Сонирхогчид',
    'LBL_DEPARTMENT' => 'Хэлтэс:',
    'LBL_DESCRIPTION' => 'Тайлбар:',
    'LBL_DO_NOT_CALL' => 'Бүү Залга:',
    'LBL_DOCUMENTS_SUBPANEL_TITLE' => 'Баримтууд',
    'LBL_DUPLICATE' => 'Similar Leads',
    'LBL_EMAIL_ADDRESS' => 'Мэйл Хаяг:',
    'LBL_EMAIL_OPT_OUT' => 'Мэйл илгээж болохгүй:',
    'LBL_EXISTING_ACCOUNT' => 'Бүртгэгдсэн харилцагч ашиглав',
    'LBL_EXISTING_CONTACT' => 'Бүртгэгдсэн хүн ашиглав',
    'LBL_EXISTING_OPPORTUNITY' => 'Бүртгэгдсэн боломж ашиглав',
    'LBL_FAX_PHONE' => 'Факс:',
    'LBL_FIRST_NAME' => 'Өөрийн нэр:',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Түүх',
    'LBL_HOME_PHONE' => 'Гэрийн утас:',
    'LBL_IMPORT_VCARD' => 'Нэрийн хуудсыг импортлох',
    'LBL_VCARD' => 'vCard',
    'LBL_IMPORT_VCARDTEXT' => 'Automatically create a new lead by importing a vCard from your file system.',
    'LBL_INVALID_EMAIL' => 'Алдаатай мэйл:',
    'LBL_INVITEE' => 'Шууд удирдлага',
    'LBL_LAST_NAME' => 'Эцэг эхийн нэр:',
    'LBL_LEAD_SOURCE_DESCRIPTION' => 'Lead Source Description:',
    'LBL_LEAD_SOURCE' => 'Сонирхогч орж ирсэн суваг:',
    'LBL_LIST_ACCEPT_STATUS' => 'Урилга зөвшөөрсөн төлөв',
    'LBL_LIST_ACCOUNT_NAME' => 'Харилцагчийн Нэр',
    'LBL_LIST_CONTACT_NAME' => 'Lead Name',
    'LBL_LIST_CONTACT_ROLE' => 'Үүрэг',
    'LBL_LIST_DATE_ENTERED' => 'Үүссэн Огноо',
    'LBL_LIST_EMAIL_ADDRESS' => 'Е-мэйл',
    'LBL_LIST_FIRST_NAME' => 'Өөрийн Нэр',
    'LBL_LIST_FORM_TITLE' => 'Lead List',
    'LBL_LIST_LAST_NAME' => 'Овог Нэр',
    'LBL_LIST_LEAD_SOURCE_DESCRIPTION' => 'Lead Source Description',
    'LBL_LIST_LEAD_SOURCE' => 'Сонирхогч орж ирсэн суваг',
    'LBL_LIST_MY_LEADS' => 'Миний сонихоцууд',
    'LBL_LIST_NAME' => 'Нэр',
    'LBL_LIST_PHONE' => 'Ажлын Утас',
    'LBL_LIST_REFERED_BY' => 'Referred By',
    'LBL_LIST_STATUS' => 'Төлөв',
    'LBL_LIST_TITLE' => 'Албан тушаал',
    'LBL_MOBILE_PHONE' => 'Гар утас:',
    'LBL_MODULE_NAME' => 'Сонирхогчид',
    'LBL_MODULE_TITLE' => 'Leads: Home',
    'LBL_NAME' => 'Нэр:',
    'LBL_NEW_FORM_TITLE' => 'New Lead',
    'LBL_OFFICE_PHONE' => 'Ажлын утас:',
    'LBL_OPP_NAME' => 'Боломжийн нэршил:',
    'LBL_OPPORTUNITY_AMOUNT' => 'Opportunity Amount:',
    'LBL_OPPORTUNITY_ID' => 'Opportunity ID',
    'LBL_OPPORTUNITY_NAME' => 'Боломжийн нэршил:',
    'LBL_OTHER_EMAIL_ADDRESS' => 'Өөр мэйл:',
    'LBL_OTHER_PHONE' => 'Бусад утас:',
    'LBL_PHONE' => 'Утас:',
    'LBL_PORTAL_APP' => 'Portal Application',
    'LBL_PORTAL_INFORMATION' => 'Portal Information',
    'LBL_PORTAL_NAME' => 'Portal Name:',
    'LBL_POSTAL_CODE' => 'Шуудангийн код:',
    'LBL_STREET' => 'Гудамж',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Primary Address City',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Primary Address Country',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Primary Address Postalcode',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Primary Address State',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Primary Address Street 2',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Primary Address Street 3',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Primary Address Street',
    'LBL_PRIMARY_ADDRESS' => 'Үндсэн хаяг:',
    'LBL_REFERED_BY' => 'Referred By:',
    'LBL_REPORTS_TO_ID' => 'Reports To ID',
    'LBL_REPORTS_TO' => 'Удирдах ажилтан:',
    'LBL_SALUTATION' => 'Гуншин',
    'LBL_MODIFIED' => 'Өөрчилсөн',
    'LBL_CREATED' => 'Үүсгэсэн',
    'LBL_SEARCH_FORM_TITLE' => 'Lead Search',
    'LBL_SELECT_CHECKED_BUTTON_LABEL' => 'Select Checked Leads',
    'LBL_SELECT_CHECKED_BUTTON_TITLE' => 'Select Checked Leads',
    'LBL_STATE' => 'Аймаг/Муж:',
    'LBL_STATUS_DESCRIPTION' => 'Status Description:',
    'LBL_STATUS' => 'Төлөв:',
    'LBL_TITLE' => 'Албан Тушаал:',
    'LNK_IMPORT_VCARD' => 'Create Lead From vCard',
    'LNK_LEAD_LIST' => 'View Leads',
    'LNK_NEW_ACCOUNT' => 'Аккаунт Үүсгэх',
    'LNK_NEW_APPOINTMENT' => 'Уулзалт товлох',
    'LNK_NEW_CONTACT' => 'Харилцагч үүсгэх',
    'LNK_NEW_LEAD' => 'Сонирхогч үүсгэх',
    'LNK_NEW_NOTE' => 'Тэмдэглэл үүсгэх',
    'LNK_NEW_TASK' => 'Ажил үүсгэх',
    'LNK_NEW_CASE' => 'Кейс Нээх',
    'LNK_NEW_CALL' => 'Дуудлага бүртгэх',
    'LNK_NEW_MEETING' => 'Уулзалт товлох',
    'LNK_NEW_OPPORTUNITY' => 'Боломж Үүсгэх',
    'LNK_SELECT_ACCOUNTS' => ' <b>ЭСВЭЛ</b> Харилцагч сонго',
    'LNK_SELECT_CONTACTS' => ' <b>ЭСВЭЛ</b> Хүн сонго',
    'NTC_DELETE_CONFIRMATION' => 'Та энэ мэдээллийг устгахыг хүсч байна уу?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_REMOVE_CONFIRMATION' => 'Are you sure you want to remove this lead from this case?',
    'LBL_CAMPAIGN_LIST_SUBPANEL_TITLE' => 'Компанит ажлууд',
    'LBL_CAMPAIGN' => 'Компанит ажил:',
    'LBL_LIST_ASSIGNED_TO_NAME' => 'Хариуцагч',
    'LBL_PROSPECT_LIST' => 'Боломжит харилцагчийн жагсаалт',
    'LBL_CAMPAIGN_LEAD' => 'Компанит ажлууд',
    'LBL_BIRTHDATE' => 'Төрсөн өдөр:',
    'LBL_ASSISTANT_PHONE' => 'Туслахын Утас',
    'LBL_ASSISTANT' => 'Туслах',
    'LBL_CREATED_USER' => 'Үүсгэсэн хэрэглэгч',
    'LBL_MODIFIED_USER' => 'Өөрчилсөн хэрэглэгч',
    'LBL_CAMPAIGNS' => 'Компанит ажлууд',
    'LBL_CONVERT_MODULE_NAME' => 'Модуль',
    'LBL_CONVERT_REQUIRED' => 'Шаардлагатай',
    'LBL_CONVERT_SELECT' => 'Сонголт зөвшөөрөх',
    'LBL_CONVERT_COPY' => 'Мэдээлэл хуулах',
    'LBL_CONVERT_EDIT' => 'Засах',
    'LBL_CONVERT_DELETE' => 'Устгах',
    'LBL_CONVERT_ADD_MODULE' => 'Модуль нэмэх',
    'LBL_CREATE' => 'Үүсгэх',
    'LBL_SELECT' => ' <b>ЭСВЭЛ</b> Сонго',
    'LBL_WEBSITE' => 'Вэбсайт',
    'LNK_IMPORT_LEADS' => 'Import Leads',
//Convert lead tooltips
    'LBL_MODULE_TIP' => 'The module to create a new record in.',
    'LBL_REQUIRED_TIP' => 'Required modules must be created or selected before the lead can be converted.',
    'LBL_COPY_TIP' => 'If checked, fields from the lead will be copied to fields with the same name in the newly created records.',
    'LBL_SELECTION_TIP' => 'Modules with a relate field in Contacts can be selected rather than created during the convert lead process.',
    'LBL_EDIT_TIP' => 'Modify the convert layout for this module.',
    'LBL_DELETE_TIP' => 'Remove this module from the convert layout.',

    'LBL_ACTIVITIES_MOVE' => 'Move Activities to',
    'LBL_ACTIVITIES_COPY' => 'Copy Activities to',
    'LBL_ACTIVITIES_MOVE_HELP' => "Select the record to which to move the Lead's activities. Tasks, Calls, Meetings, Notes and Emails will be moved to the selected record(s).",
    'LBL_ACTIVITIES_COPY_HELP' => "Select the record(s) for which to create copies of the Lead's activities. New Tasks, Calls, Meetings and Notes will be created for each of the selected record(s). Emails will be related to the selected record(s).",
    //For export labels
    'LBL_CAMPAIGN_ID' => 'Компанит ажлын ID',
    'LBL_EDITLAYOUT' => 'Үзэгдэц засах' /*for 508 compliance fix*/,
    'LBL_ENTERDATE' => 'Оруулсан' /*for 508 compliance fix*/,
    'LBL_LOADING' => 'Ачааллаж байна' /*for 508 compliance fix*/,
    'LBL_EDIT_INLINE' => 'Засах' /*for 508 compliance fix*/,
    'LBL_FP_EVENTS_LEADS_1_FROM_FP_EVENTS_TITLE' => 'Үйл явдлууд',
);

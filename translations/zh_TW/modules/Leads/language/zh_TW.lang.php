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

    'ERR_DELETE_RECORD' => '要刪除潛在客戶必須指定記錄編號。',
    'LBL_ACCOUNT_DESCRIPTION' => '客戶描述',
    'LBL_ACCOUNT_ID' => '帳戶 ID',
    'LBL_ACCOUNT_NAME' => '客戶名稱:',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => '銷售活動',
    'LBL_ADDRESS_INFORMATION' => 'Address Information',
    'LBL_ALT_ADDRESS_CITY' => '[其它住址]城市',
    'LBL_ALT_ADDRESS_COUNTRY' => '[其他地址]國家',
    'LBL_ALT_ADDRESS_POSTALCODE' => '[其它地址]郵遞區號',
    'LBL_ALT_ADDRESS_STATE' => '[其它地址]省份',
    'LBL_ALT_ADDRESS_STREET_2' => '[其它地址]街道2',
    'LBL_ALT_ADDRESS_STREET_3' => '[其它地址]街道3',
    'LBL_ALT_ADDRESS_STREET' => '[其它地址]街道',
    'LBL_ALTERNATE_ADDRESS' => '其它地址:',
    'LBL_ALT_ADDRESS' => '其它地址:',
    'LBL_ANY_ADDRESS' => '任何地址:',
    'LBL_ANY_EMAIL' => '電子郵件:',
    'LBL_ANY_PHONE' => '電話:',
    'LBL_ASSIGNED_TO_NAME' => '負責人',
    'LBL_ASSIGNED_TO_ID' => 'Assigned User:',
    'LBL_CITY' => 'City:',
    'LBL_CONTACT_ID' => '聯絡人編號',
    'LBL_CONTACT_INFORMATION' => '總覽', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_CONTACT_NAME' => '潛在客戶姓名:',
    'LBL_CONTACT_OPP_FORM_TITLE' => '潛在客戶-商業機會:',
    'LBL_CONTACT_ROLE' => 'Role:',
    'LBL_CONTACT' => '潛在客戶:',
    'LBL_CONVERTED_ACCOUNT' => '已轉換的客戶:',
    'LBL_CONVERTED_CONTACT' => '已轉換的聯絡人:',
    'LBL_CONVERTED_OPP' => '已轉換的商業機會:',
    'LBL_CONVERTED' => 'Converted',
    'LBL_CONVERTLEAD_BUTTON_KEY' => 'V',
    'LBL_CONVERTLEAD_TITLE' => '轉換潛在客戶',
    'LBL_CONVERTLEAD' => 'Convert Lead',
    'LBL_CONVERTLEAD_WARNING' => '警告: 您正在轉換的潛在客戶的狀態是"已轉換"。 客戶或者聯絡人的記錄可能已經通過這個潛在客戶創建過了。 如果您希望繼續轉換，請點擊儲存按鈕。如果不進行轉換，請點擊取消按鈕。',
    'LBL_CONVERTLEAD_WARNING_INTO_RECORD' => ' 相關聯絡人: ',
    'LBL_COUNTRY' => 'Country:',
    'LBL_CREATED_NEW' => '創建了新紀錄 ',
    'LBL_CREATED_ACCOUNT' => 'Created a new account',
    'LBL_CREATED_CALL' => '新增的電話',
    'LBL_CREATED_CONTACT' => 'Created a new contact',
    'LBL_CREATED_MEETING' => 'Created a new meeting',
    'LBL_CREATED_OPPORTUNITY' => 'Created a new opportunity',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Leads',
    'LBL_DEPARTMENT' => 'Department:',
    'LBL_DESCRIPTION' => '說明:',
    'LBL_DO_NOT_CALL' => '不推薦電話:',
    'LBL_DOCUMENTS_SUBPANEL_TITLE' => 'Documents',
    'LBL_DUPLICATE' => '可能有重覆的潛在客戶',
    'LBL_EMAIL_ADDRESS' => '電子郵件:',
    'LBL_EMAIL_OPT_OUT' => 'Email Opt Out:',
    'LBL_EXISTING_ACCOUNT' => 'Used an existing account',
    'LBL_EXISTING_CONTACT' => 'Used an existing contact',
    'LBL_EXISTING_OPPORTUNITY' => 'Used an existing opportunity',
    'LBL_FAX_PHONE' => 'Fax:',
    'LBL_FIRST_NAME' => 'First Name:',
    'LBL_HISTORY_SUBPANEL_TITLE' => '歷史記錄',
    'LBL_HOME_PHONE' => 'Home Phone:',
    'LBL_IMPORT_VCARD' => 'Import vCard',
    'LBL_VCARD' => 'vCard',
    'LBL_IMPORT_VCARDTEXT' => '通過導入vCard，自動新增潛在客戶。',
    'LBL_INVALID_EMAIL' => 'Invalid Email:',
    'LBL_INVITEE' => 'Direct Reports',
    'LBL_LAST_NAME' => 'Last Name:',
    'LBL_LEAD_SOURCE_DESCRIPTION' => '潛在客戶來源說明:',
    'LBL_LEAD_SOURCE' => '潛在客戶資源:',
    'LBL_LIST_ACCEPT_STATUS' => '接收狀態',
    'LBL_LIST_ACCOUNT_NAME' => '客戶名稱',
    'LBL_LIST_CONTACT_NAME' => '潛在客戶姓名',
    'LBL_LIST_CONTACT_ROLE' => 'Role',
    'LBL_LIST_DATE_ENTERED' => '建立日期',
    'LBL_LIST_EMAIL_ADDRESS' => '撰寫郵件',
    'LBL_LIST_FIRST_NAME' => '名',
    'LBL_LIST_FORM_TITLE' => '潛在客戶列表',
    'LBL_LIST_LAST_NAME' => '姓',
    'LBL_LIST_LEAD_SOURCE_DESCRIPTION' => '潛在客戶來源說明',
    'LBL_LIST_LEAD_SOURCE' => '潛在客戶來源',
    'LBL_LIST_MY_LEADS' => '我的潛在客戶',
    'LBL_LIST_NAME' => '名稱',
    'LBL_LIST_PHONE' => '辦公電話',
    'LBL_LIST_REFERED_BY' => '推薦人',
    'LBL_LIST_STATUS' => '狀態',
    'LBL_LIST_TITLE' => 'Job Title',
    'LBL_MOBILE_PHONE' => 'Mobile:',
    'LBL_MODULE_NAME' => 'Leads',
    'LBL_MODULE_TITLE' => '潛在客戶:首頁',
    'LBL_NAME' => '名稱:',
    'LBL_NEW_FORM_TITLE' => '新增潛在客戶',
    'LBL_OFFICE_PHONE' => '辦公電話:',
    'LBL_OPP_NAME' => 'Opportunity Name:',
    'LBL_OPPORTUNITY_AMOUNT' => '商業機會金額:',
    'LBL_OPPORTUNITY_ID' => '商業機會編號:',
    'LBL_OPPORTUNITY_NAME' => 'Opportunity Name:',
    'LBL_OTHER_EMAIL_ADDRESS' => '其它郵件:',
    'LBL_OTHER_PHONE' => '其它聯繫電話:',
    'LBL_PHONE' => 'Phone:',
    'LBL_PORTAL_APP' => '門戶網站應用程序',
    'LBL_PORTAL_INFORMATION' => 'Portal Information',
    'LBL_PORTAL_NAME' => 'Portal Name:',
    'LBL_POSTAL_CODE' => 'Postal Code:',
    'LBL_STREET' => 'Street',
    'LBL_PRIMARY_ADDRESS_CITY' => '[主要住址]城市',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => '[主要住址]國家',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => '[主要住址]郵遞區號',
    'LBL_PRIMARY_ADDRESS_STATE' => '[主要住址] 州/省',
    'LBL_PRIMARY_ADDRESS_STREET_2' => '[主要住址]街道2',
    'LBL_PRIMARY_ADDRESS_STREET_3' => '[主要住址]街道3',
    'LBL_PRIMARY_ADDRESS_STREET' => '[主要住址]街道',
    'LBL_PRIMARY_ADDRESS' => 'Primary Address:',
    'LBL_REFERED_BY' => '推薦人:',
    'LBL_REPORTS_TO_ID' => '彙報給ID',
    'LBL_REPORTS_TO' => 'Reports To:',
    'LBL_SALUTATION' => '稱呼',
    'LBL_MODIFIED' => '修改人',
    'LBL_CREATED' => '建立人',
    'LBL_SEARCH_FORM_TITLE' => '潛在客戶搜尋',
    'LBL_SELECT_CHECKED_BUTTON_LABEL' => '選擇打勾的潛在客戶',
    'LBL_SELECT_CHECKED_BUTTON_TITLE' => 'Select Checked Leads',
    'LBL_STATE' => '州或省:',
    'LBL_STATUS_DESCRIPTION' => '狀態說明:',
    'LBL_STATUS' => 'Status:',
    'LBL_TITLE' => '職稱:',
    'LNK_IMPORT_VCARD' => '從vCard新增',
    'LNK_LEAD_LIST' => '潛在客戶',
    'LNK_NEW_ACCOUNT' => '新建帳戶',
    'LNK_NEW_APPOINTMENT' => '安排會議',
    'LNK_NEW_CONTACT' => '創建連絡人',
    'LNK_NEW_LEAD' => 'Create Lead',
    'LNK_NEW_NOTE' => '新增備忘錄',
    'LNK_NEW_TASK' => '新增任務',
    'LNK_NEW_CASE' => '創建案例',
    'LNK_NEW_CALL' => '快速通話',
    'LNK_NEW_MEETING' => 'Schedule Meeting',
    'LNK_NEW_OPPORTUNITY' => 'Create Opportunity',
    'LNK_SELECT_ACCOUNTS' => ' <b>或者</b> 選擇客戶',
    'LNK_SELECT_CONTACTS' => ' <b>或者</b> 選擇聯絡人',
    'NTC_DELETE_CONFIRMATION' => '您確定要刪除這條記錄?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_REMOVE_CONFIRMATION' => '您確定要從這個案例移除這個潛在客戶?',
    'LBL_CAMPAIGN_LIST_SUBPANEL_TITLE' => '市場活動',
    'LBL_CAMPAIGN' => 'Campaign:',
    'LBL_LIST_ASSIGNED_TO_NAME' => 'Assigned User',
    'LBL_PROSPECT_LIST' => 'Prospect List',
    'LBL_CAMPAIGN_LEAD' => '市場活動',
    'LBL_BIRTHDATE' => 'Birthdate:',
    'LBL_ASSISTANT_PHONE' => 'Assistant Phone',
    'LBL_ASSISTANT' => 'Assistant',
    'LBL_CREATED_USER' => 'Created User',
    'LBL_MODIFIED_USER' => 'Modified User',
    'LBL_CAMPAIGNS' => '市場活動',
    'LBL_CONVERT_MODULE_NAME' => 'Module',
    'LBL_CONVERT_REQUIRED' => '必須',
    'LBL_CONVERT_SELECT' => '允許選項',
    'LBL_CONVERT_COPY' => '拷貝數據',
    'LBL_CONVERT_EDIT' => 'Edit',
    'LBL_CONVERT_DELETE' => 'Delete',
    'LBL_CONVERT_ADD_MODULE' => '添加模組',
    'LBL_CREATE' => '建立',
    'LBL_SELECT' => ' <b>或者</b> 選擇',
    'LBL_WEBSITE' => '網站',
    'LNK_IMPORT_LEADS' => '導入潛在客戶',
//Convert lead tooltips
    'LBL_MODULE_TIP' => '將創建記錄的模組。',
    'LBL_REQUIRED_TIP' => '在轉化潛在客戶前，必須先創建或者選擇這些模組。',
    'LBL_COPY_TIP' => '選中該選項，在創建新紀錄時，將把欄位名相同的數據從潛在客戶複製到目標模組。',
    'LBL_SELECTION_TIP' => '轉換的過程中，模組中的聯絡人關聯欄位，將首先嘗試查找而不是創建新的聯絡人。',
    'LBL_EDIT_TIP' => '修改轉化潛在客戶界面。',
    'LBL_DELETE_TIP' => '把模組從轉換佈局中移除。',

    'LBL_ACTIVITIES_MOVE' => '把活動轉移到',
    'LBL_ACTIVITIES_COPY' => '把活動複製到',
    'LBL_ACTIVITIES_MOVE_HELP' => "Select the record to which to move the Lead's activities. Tasks, Calls, Meetings, Notes and Emails will be moved to the selected record(s).",
    'LBL_ACTIVITIES_COPY_HELP' => "Select the record(s) for which to create copies of the Lead's activities. New Tasks, Calls, Meetings and Notes will be created for each of the selected record(s). Emails will be related to the selected record(s).",
    //For export labels
    'LBL_CAMPAIGN_ID' => '商業機會編號',
    'LBL_EDITLAYOUT' => 'Edit Layout' /*for 508 compliance fix*/,
    'LBL_ENTERDATE' => 'Enter Date' /*for 508 compliance fix*/,
    'LBL_LOADING' => 'Loading' /*for 508 compliance fix*/,
    'LBL_EDIT_INLINE' => 'Edit' /*for 508 compliance fix*/,
    'LBL_FP_EVENTS_LEADS_1_FROM_FP_EVENTS_TITLE' => 'Events',
);

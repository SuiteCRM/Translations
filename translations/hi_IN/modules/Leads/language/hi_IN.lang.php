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
    'db_last_name' => 'एलबीएल_लिस्ट_अंतिम_नाम',
    'db_first_name' => 'एलबीएल_सूची_पहला_नाम',
    'db_title' => 'एलबीएल_सूची_शीर्षक',
    'db_email1' => 'एलबीएल_सूची_ईमेल_पता',
    'db_account_name' => 'एलबीएल_लिस्ट_अकाउंट_नाम',
    'db_email2' => 'एलबीएल_सूची_ईमेल_पता',
    //END DON'T CONVERT

    'ERR_DELETE_RECORD' => 'लीड को हटाने के लिए एक रिकॉर्ड संख्या निर्दिष्ट की जानी चाहिए।',
    'LBL_ACCOUNT_DESCRIPTION' => 'खाते का विवरण',
    'LBL_ACCOUNT_ID' => 'खाता आईडी',
    'LBL_ACCOUNT_NAME' => 'खाते का नाम:',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'गतिविधियाँ',
    'LBL_ADDRESS_INFORMATION' => 'पते की जानकारी',
    'LBL_ALT_ADDRESS_CITY' => 'ऑल्ट पता शहर',
    'LBL_ALT_ADDRESS_COUNTRY' => 'ऑल्ट पता देश',
    'LBL_ALT_ADDRESS_POSTALCODE' => 'ऑल्ट एड्रेस पोस्टलकोड',
    'LBL_ALT_ADDRESS_STATE' => 'ऑल्ट पता राज्य',
    'LBL_ALT_ADDRESS_STREET_2' => 'ऑल्ट पता गली 2',
    'LBL_ALT_ADDRESS_STREET_3' => 'ऑल्ट पता गली 3',
    'LBL_ALT_ADDRESS_STREET' => 'ऑल्ट पता गली',
    'LBL_ALTERNATE_ADDRESS' => 'अन्य पता:',
    'LBL_ALT_ADDRESS' => 'अन्य पता:',
    'LBL_ANY_ADDRESS' => 'कोई भी पता:',
    'LBL_ANY_EMAIL' => 'कोई भी ईमेल:',
    'LBL_ANY_PHONE' => 'कोई भी फ़ोन:',
    'LBL_ASSIGNED_TO_NAME' => 'को सौंपना',
    'LBL_ASSIGNED_TO_ID' => 'निर्दिष्ट उपयोगकर्ता:',
    'LBL_CITY' => 'शहर:',
    'LBL_CONTACT_ID' => 'संपर्क',
    'LBL_CONTACT_INFORMATION' => 'सिंहावलोकन', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_CONTACT_NAME' => 'लीड नाम:',
    'LBL_CONTACT_OPP_FORM_TITLE' => 'नेतृत्व-अवसर:',
    'LBL_CONTACT_ROLE' => 'भूमिका:',
    'LBL_CONTACT' => 'नेतृत्व:',
    'LBL_CONVERTED_ACCOUNT' => 'परिवर्तित खाता:',
    'LBL_CONVERTED_CONTACT' => 'परिवर्तित संपर्क:',
    'LBL_CONVERTED_OPP' => 'परिवर्तित अवसर:',
    'LBL_CONVERTED' => 'परिवर्तित',
    'LBL_CONVERTLEAD_BUTTON_KEY' => 'वी',
    'LBL_CONVERTLEAD_TITLE' => 'लीड कनवर्ट करें',
    'LBL_CONVERTLEAD' => 'लीड कनवर्ट करें',
    'LBL_CONVERTLEAD_WARNING' => 'चेतावनी: जिस लीड को आप परिवर्तित करने जा रहे हैं उसकी स्थिति "परिवर्तित" है। संपर्क और/या खाता रिकॉर्ड लीड से पहले ही बनाए जा चुके होंगे। यदि आप लीड को परिवर्तित करना जारी रखना चाहते हैं, तो सहेजें पर क्लिक करें। लीड को परिवर्तित किए बिना उस पर वापस जाने के लिए, रद्द करें पर क्लिक करें।',
    'LBL_CONVERTLEAD_WARNING_INTO_RECORD' => ' संभावित संपर्क: ',
    'LBL_COUNTRY' => 'देश:',
    'LBL_CREATED_NEW' => 'एक नया बनाया',
    'LBL_CREATED_ACCOUNT' => 'एक नया खाता बनाया',
    'LBL_CREATED_CALL' => 'एक नई कॉल बनाई गई',
    'LBL_CREATED_CONTACT' => 'एक नया संपर्क बनाया गया',
    'LBL_CREATED_MEETING' => 'एक नई मीटिंग बनाई गई',
    'LBL_CREATED_OPPORTUNITY' => 'एक नया अवसर बनाया',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'नेतृत्व',
    'LBL_DEPARTMENT' => 'विभाग:',
    'LBL_DESCRIPTION' => 'विवरण:',
    'LBL_DO_NOT_CALL' => 'फ़ोन मत करो:',
    'LBL_DOCUMENTS_SUBPANEL_TITLE' => 'दस्तावेज',
    'LBL_DUPLICATE' => 'समान लीड',
    'LBL_EMAIL_ADDRESS' => 'ई-मेल पता:',
    'LBL_EMAIL_OPT_OUT' => 'ईमेल ऑप्ट आउट:',
    'LBL_EXISTING_ACCOUNT' => 'किसी मौजूदा खाते का उपयोग किया गया',
    'LBL_EXISTING_CONTACT' => 'किसी मौजूदा संपर्क का उपयोग किया गया',
    'LBL_EXISTING_OPPORTUNITY' => 'मौजूदा अवसर का उपयोग किया',
    'LBL_FAX_PHONE' => 'फैक्स:',
    'LBL_FIRST_NAME' => 'पहला नाम:',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'इतिहास',
    'LBL_HOME_PHONE' => 'आवास फोन:',
    'LBL_IMPORT_VCARD' => 'वीकार्ड आयात करें',
    'LBL_VCARD' => 'वीपत्रक',
    'LBL_IMPORT_VCARDTEXT' => 'पने फ़ाइल सिस्टम से vCard आयात करके स्वचालित रूप से एक नई लीड बनाएं।',
    'LBL_INVALID_EMAIL' => 'अमान्य ईमेल:',
    'LBL_INVITEE' => 'प्रत्यक्ष रिपोर्ट',
    'LBL_LAST_NAME' => 'अंतिम नाम:',
    'LBL_LEAD_SOURCE_DESCRIPTION' => 'लीड स्रोत विवरण:',
    'LBL_LEAD_SOURCE' => 'लीड स्रोत:',
    'LBL_LIST_ACCEPT_STATUS' => 'स्थिति स्वीकार करें',
    'LBL_LIST_ACCOUNT_NAME' => 'खाता नाम',
    'LBL_LIST_CONTACT_NAME' => 'लीड नाम',
    'LBL_LIST_CONTACT_ROLE' => 'भूमिका',
    'LBL_LIST_DATE_ENTERED' => 'बनाया गया दिनांक',
    'LBL_LIST_EMAIL_ADDRESS' => 'ईमेल',
    'LBL_LIST_FIRST_NAME' => 'प्रथम नाम',
    'LBL_LIST_FORM_TITLE' => 'लीड सूची',
    'LBL_LIST_LAST_NAME' => 'अंतिम नाम',
    'LBL_LIST_LEAD_SOURCE_DESCRIPTION' => 'लीड स्रोत विवरण',
    'LBL_LIST_LEAD_SOURCE' => 'लीड स्रोत',
    'LBL_LIST_MY_LEADS' => 'मेरे नेतृत्व',
    'LBL_LIST_NAME' => 'नाम',
    'LBL_LIST_PHONE' => 'कार्यालय फोन',
    'LBL_LIST_REFERED_BY' => 'द्वारा उल्लिखित',
    'LBL_LIST_STATUS' => 'स्थिति',
    'LBL_LIST_TITLE' => 'कार्य शीर्षक',
    'LBL_MOBILE_PHONE' => 'गतिमान:',
    'LBL_MODULE_NAME' => 'नेतृत्व',
    'LBL_MODULE_TITLE' => 'लीड: घर',
    'LBL_NAME' => 'नाम:',
    'LBL_NEW_FORM_TITLE' => 'नई लीड',
    'LBL_OFFICE_PHONE' => 'कार्यालयीन फोन:',
    'LBL_OPP_NAME' => 'अवसर का नाम:',
    'LBL_OPPORTUNITY_AMOUNT' => 'अवसर राशि:',
    'LBL_OPPORTUNITY_ID' => 'अवसर आईडी',
    'LBL_OPPORTUNITY_NAME' => 'अवसर का नाम:',
    'LBL_OTHER_EMAIL_ADDRESS' => 'अन्य ईमेल:',
    'LBL_OTHER_PHONE' => 'अन्य फोन:',
    'LBL_PHONE' => 'फ़ोन:',
    'LBL_PORTAL_APP' => 'पोर्टल आवेदन',
    'LBL_PORTAL_INFORMATION' => 'पोर्टल सूचना',
    'LBL_PORTAL_NAME' => 'पोर्टल का नाम:',
    'LBL_POSTAL_CODE' => 'डाक कोड:',
    'LBL_STREET' => 'स्ट्रीट',
    'LBL_PRIMARY_ADDRESS_CITY' => 'प्राथमिक पता शहर',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'प्राथमिक पता देश',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'प्राथमिक पता पोस्टलकोड',
    'LBL_PRIMARY_ADDRESS_STATE' => 'प्राथमिक पता राज्य',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'प्राथमिक पता गली 2',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'प्राथमिक पता गली 3',
    'LBL_PRIMARY_ADDRESS_STREET' => 'प्राथमिक पता गली',
    'LBL_PRIMARY_ADDRESS' => 'प्राथमिक पता:',
    'LBL_REFERED_BY' => 'द्वारा उल्लिखित:',
    'LBL_REPORTS_TO_ID' => 'आईडी को रिपोर्ट करता है',
    'LBL_REPORTS_TO' => 'इन्हें रिपोर्ट करें:',
    'LBL_SALUTATION' => 'अभिवादन',
    'LBL_MODIFIED' => 'द्वारा संशोधित',
    'LBL_CREATED' => 'के द्वारा बनाई गई',
    'LBL_SEARCH_FORM_TITLE' => 'लीड खोज',
    'LBL_SELECT_CHECKED_BUTTON_LABEL' => 'जाँचे गए लीड का चयन करें',
    'LBL_SELECT_CHECKED_BUTTON_TITLE' => 'जाँचे गए लीड का चयन करें',
    'LBL_STATE' => 'राज्य/क्षेत्र:',
    'LBL_STATUS_DESCRIPTION' => 'स्थिति विवरण:',
    'LBL_STATUS' => 'स्थिति:',
    'LBL_TITLE' => 'कार्य शीर्षक:',
    'LNK_IMPORT_VCARD' => 'Vcard से लीड बनाएं',
    'LNK_LEAD_LIST' => 'लीड देखें',
    'LNK_NEW_ACCOUNT' => 'खाता बनाएं',
    'LNK_NEW_APPOINTMENT' => 'अपॉइंटमेंट बनाएं',
    'LNK_NEW_CONTACT' => 'नया कोन्टैक्ट बनाएँ',
    'LNK_NEW_LEAD' => 'लीड बनाएं',
    'LNK_NEW_NOTE' => 'नोट बनाएँ',
    'LNK_NEW_TASK' => 'कार्य बनाएँ',
    'LNK_NEW_CASE' => 'केस बनाएं',
    'LNK_NEW_CALL' => 'कॉल लॉग करें',
    'LNK_NEW_MEETING' => 'मीटिंग शेड्यूल करें',
    'LNK_NEW_OPPORTUNITY' => 'अवसर बनाएँ',
    'LNK_SELECT_ACCOUNTS' => ' <b>या</b> खाता चुनें',
    'LNK_SELECT_CONTACTS' => ' <b>या</b> संपर्क चुनें',
    'NTC_DELETE_CONFIRMATION' => 'क्या आप वाकई इस रिकॉर्ड को हटाना चाहते हैं?',
    'NTC_SNOOZE_CONFIRMATION' => 'क्या आप वाकई स्नूज़ करना चाहते हैं?',
    'NTC_REMOVE_CONFIRMATION' => 'क्या आप वाकई इस मामले से इस लीड को हटाना चाहते हैं?',
    'LBL_CAMPAIGN_LIST_SUBPANEL_TITLE' => 'अभीयाँन ',
    'LBL_CAMPAIGN' => 'अभियान:',
    'LBL_LIST_ASSIGNED_TO_NAME' => 'निर्दिष्ट उपयोगकर्ता',
    'LBL_PROSPECT_LIST' => 'संभावना सूची',
    'LBL_CAMPAIGN_LEAD' => 'अभीयाँन ',
    'LBL_BIRTHDATE' => 'जन्मतिथि:',
    'LBL_ASSISTANT_PHONE' => 'सहायक फ़ोन',
    'LBL_ASSISTANT' => 'सहायक',
    'LBL_CREATED_USER' => 'उपयोगकर्ता बनाया गया',
    'LBL_MODIFIED_USER' => 'संशोधित उपयोगकर्ता',
    'LBL_CAMPAIGNS' => 'अभीयाँन ',
    'LBL_CONVERT_MODULE_NAME' => 'मोड्यूल',
    'LBL_CONVERT_REQUIRED' => 'आवश्यक',
    'LBL_CONVERT_SELECT' => 'चयन की अनुमति दें',
    'LBL_CONVERT_COPY' => 'डेटा कॉपी करें',
    'LBL_CONVERT_EDIT' => 'संपादित करें',
    'LBL_CONVERT_DELETE' => 'हटाएं',
    'LBL_CONVERT_ADD_MODULE' => 'मॉड्यूल जोड़ें',
    'LBL_CREATE' => 'बनाएँ',
    'LBL_SELECT' => ' <b>या</b> चुनें',
    'LBL_WEBSITE' => 'वेबसाइट',
    'LNK_IMPORT_LEADS' => 'आयात लीड',
//Convert lead tooltips
    'LBL_MODULE_TIP' => 'नया रिकॉर्ड बनाने के लिए मॉड्यूल।',
    'LBL_REQUIRED_TIP' => 'लीड को परिवर्तित करने से पहले आवश्यक मॉड्यूल बनाए या चुने जाने चाहिए।',
    'LBL_COPY_TIP' => 'यदि जाँच की जाती है, तो लीड से फ़ील्ड को नए बनाए गए रिकॉर्ड में समान नाम वाले फ़ील्ड में कॉपी किया जाएगा।',
    'LBL_SELECTION_TIP' => 'संपर्कों में संबंधित फ़ील्ड वाले मॉड्यूल को कन्वर्ट लीड प्रक्रिया के दौरान बनाए जाने के बजाय चुना जा सकता है।',
    'LBL_EDIT_TIP' => 'इस मॉड्यूल के लिए कन्वर्ट लेआउट को संशोधित करें।',
    'LBL_DELETE_TIP' => 'इस मॉड्यूल को कन्वर्ट लेआउट से हटा दें।',

    'LBL_ACTIVITIES_MOVE' => 'गतिविधियों को यहां ले जाएं',
    'LBL_ACTIVITIES_COPY' => 'गतिविधियों को यहां कॉपी करें',
    'LBL_ACTIVITIES_MOVE_HELP' => "उस रिकॉर्ड का चयन करें जिसमें लीड की गतिविधियों को स्थानांतरित करना है। कार्य, कॉल, मीटिंग, नोट्स और ईमेल को चयनित रिकॉर्ड में ले जाया जाएगा।",
    'LBL_ACTIVITIES_COPY_HELP' => "उस रिकॉर्ड का चयन करें जिसके लिए लीड की गतिविधियों की प्रतियां बनाई जाएंगी। प्रत्येक चयनित रिकॉर्ड के लिए नए कार्य, कॉल, मीटिंग और नोट्स बनाए जाएंगे। ईमेल चयनित रिकॉर्ड से संबंधित होंगे।",
    //For export labels
    'LBL_CAMPAIGN_ID' => 'अभियान आईडी',
    'LBL_EDITLAYOUT' => 'लेआउट संपादित करें' /*for 508 compliance fix*/,
    'LBL_ENTERDATE' => 'दिनांक दर्ज करें' /*for 508 compliance fix*/,
    'LBL_LOADING' => 'लोड हो रहा है' /*for 508 compliance fix*/,
    'LBL_EDIT_INLINE' => 'संपादित करें' /*for 508 compliance fix*/,
    'LBL_FP_EVENTS_LEADS_1_FROM_FP_EVENTS_TITLE' => 'घटनाएँ',
);

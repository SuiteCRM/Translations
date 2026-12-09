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

//the left value is the key stored in the db and the right value is ie display value
//to translate, only modify the right value in each key/value pair
$app_list_strings = array(
//e.g. auf Deutsch 'Contacts'=>'Contakten',
    'language_pack_name' => ' हिन्दी (Hindi) - hi_IN',
    'moduleList' => array(
        'Home' => 'निवास',
        'ResourceCalendar' => 'संसाधन कैलेंडर',
        'Contacts' => 'संपर्क',
        'Accounts' => 'खाता',
        'Alerts' => 'चेतावनीयां ',
        'Opportunities' => 'मौक़े ',
        'Cases' => 'मांमले ',
        'Notes' => 'नोट्स',
        'Calls' => 'कॉल',
        'TemplateSectionLine' => 'टेंपलेट अनुभाग पंक्ति',
        'Calls_Reschedule' => 'कॉल पुनः शेड्यूल करें',
        'Emails' => 'ईमेल',
        'EAPM' => 'ईअपम ',
        'Meetings' => 'बैठकें',
        'Tasks' => 'कार्य',
        'Calendar' => 'कैलेंडर',
        'Leads' => 'नेतृत्व',
        'Currencies' => 'मुद्राओं',
        'Activities' => 'गतिविधियाँ ',
        'Bugs' => 'Galatiya',
        'Feeds' => 'आरएसएस',
        'iFrames' => 'मेरी साइट ',
        'TimePeriods' => 'समय सीमाएं ',
        'ContractTypes' => 'अनुबंध प्रकार ',
        'Schedulers' => 'समयबद्दक ',
        'Project' => 'परियोजना ',
        'ProjectTask' => 'प्रोजेक्ट कार्य ',
        'Campaigns' => 'अभीयाँन ',
        'CampaignLog' => 'अभियान लॉग ',
        'Documents' => 'दस्तावेज ',
        'DocumentRevisions' => 'दस्तावेज संशोधन ',
        'Connectors' => 'योजक ',
        'Roles' => 'भूमिकाओं',
        'Notifications' => 'सूचनाएं ',
        'Sync' => 'साथ-साथ करना ',
        'CalendarAccount' => 'कैलेंडर खाते',
        'Users' => 'उपयोगकर्ताओं',
        'Employees' => 'कर्मचारियों ',
        'Administration' => 'प्रशासन ',
        'ACLRoles' => 'भूमिकाओं',
        'InboundEmail' => 'इनबाउंड ईमेल खाते',
        'Releases' => 'विज्ञप्ति ',
        'Prospects' => 'लक्ष्यों को ',
        'Queues' => 'कतारों ',
        'EmailMarketing' => 'ईमेल मार्केटिंग ',
        'EmailTemplates' => 'ईमेल - टेम्पलेट्स ',
        'ProspectLists' => 'लक्ष्य सूचियां ',
        'SavedSearch' => 'सम्हाली खोजें ',
        'UpgradeWizard' => 'उन्नत जादूगर ',
        'Trackers' => 'ट्रैकर ',
        'TrackerSessions' => 'ट्रैकर सत्र ',
        'TrackerQueries' => 'ट्रैकर प्रश्न ',
        'FAQ' => 'सामान्य प्रश्न ',
        'Newsletters' => 'समाचार ',
        'SugarFeed' => 'SuiteCRM feed',
        'SugarFavorites' => 'सुईटसीआरएम पसंदीदा ',

        'OAuthKeys' => 'OAuth उपभोक्ता कुंजी',
        'OAuthTokens' => 'OAuth टोकन',
        'OAuth2Clients' => 'OAuth ग्राहक',
        'OAuth2Tokens' => 'OAuth टोकन',
        'OAuth2AuthCodes' => 'OAuth2 प्राधिकरण कोडों की सूची',
    ),

    'moduleListSingular' => array(
        'Home' => 'घर',
        'Dashboard' => 'डैशबोर्ड',
        'Contacts' => 'संपर्क करें',
        'Accounts' => 'लेखा',
        'Opportunities' => 'अवसर',
        'Cases' => 'मामला',
        'Notes' => 'ध्यान दें',
        'Calls' => 'कॉल',
        'Emails' => 'ईमेल',
        'EmailTemplates' => 'ईमेल टेम्पलेट',
        'Meetings' => 'मुलाकात',
        'Tasks' => 'कार्य',
        'Calendar' => 'पंचांग',
        'Leads' => 'लीड',
        'Activities' => 'गतिविधि',
        'History' => 'इतिहास',
        'Bugs' => 'बग',
        'KBDocuments' => 'केबीदस्तावेज ',
        'Feeds' => 'आरएसएस',
        'iFrames' => 'मेरी साइट ',
        'TimePeriods' => 'समय सीमा',
        'Project' => 'परियोजना',
        'ProjectTask' => 'प्रोजेक्ट टास्क',
        'Prospects' => 'लक्ष्य',
        'Campaigns' => 'अभियान',
        'Documents' => 'दस्तावेज़',
        'Sync' => 'साथ-साथ करना ',
        'Users' => 'उपयोगकर्ता',
        'SugarFavorites' => 'सुईटसीआरएम पसंदीदा ',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'हाँ',
        '2' => 'नहीं',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'विश्लेषक',
        'Competitor' => 'प्रतियोगी',
        'Customer' => 'ग्राहक',
        'Integrator' => 'जोड़नेवाला',
        'Investor' => 'इन्वेस्टर',
        'Partner' => 'साथी',
        'Press' => 'दबाएँ',
        'Prospect' => 'आशा',
        'Reseller' => 'पुनर्विक्रेता',
        'Other' => 'अन्य',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'परिधान',
        'Banking' => 'बैंकिंग',
        'Biotechnology' => 'जैव प्रौद्योगिकी',
        'Chemicals' => 'रसायन',
        'Communications' => 'संचार',
        'Construction' => 'निर्माण',
        'Consulting' => 'परामर्श',
        'Education' => 'शिक्षा',
        'Electronics' => 'इलेक्ट्रानिक्स',
        'Energy' => 'ऊर्जा',
        'Engineering' => 'अभियांत्रिकी',
        'Entertainment' => 'मनोरंजन',
        'Environmental' => 'पर्यावरण',
        'Finance' => 'वित्त',
        'Government' => 'सरकार ',
        'Healthcare' => 'स्वास्थ्य देखभाल ',
        'Hospitality' => 'सत्कार ',
        'Insurance' => 'बीमा ',
        'Machinery' => 'मशीनरी ',
        'Manufacturing' => 'उत्पादन',
        'Media' => 'मीडिया ',
        'Not For Profit' => 'लाभ के लिए नहीं',
        'Recreation' => 'मनोरंजन',
        'Retail' => 'खुदरा',
        'Shipping' => 'शिपिंग',
        'Technology' => 'प्रोधोगिकी',
        'Telecommunications' => 'दूरसंचार',
        'Transportation' => 'परिवहन',
        'Utilities' => 'उपयोगिता',
        'Other' => 'अन्य',
    ),
    'lead_source_default_key' => 'स्वयं उत्पन्न',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'सीत पुकार',
        'Existing Customer' => 'पुराना ग्राहक',
        'Self Generated' => 'स्वयं उत्पन्न',
        'Employee' => 'कर्मचारी',
        'Partner' => 'साथी',
        'Public Relations' => 'जनसंपर्क',
        'Direct Mail' => 'सीधा मेल',
        'Conference' => 'सम्मलेन',
        'Trade Show' => 'व्यापार प्रदर्शिनी',
        'Web Site' => 'वैबसाइट',
        'Word of mouth' => 'मुँह की बात',
        'Email' => 'ईमेल',
        'Campaign' => 'अभियान',
        'Other' => 'अन्य',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'पुराना ब्यापार',
        'New Business' => 'नया व्यापार',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'राजस्व',
        'Investment' => 'निवेश',
        'Expected_Revenue' => 'अपेक्षीत आमदनी',
        'Budget' => 'बजट',

    ),
    'subpanel_pagination_type' => [
        'pagination' => 'पृष्ठ पर अंक लगाना',
        'load-more' => 'ज़्यादा लोड करें'
    ],
    'listview_pagination_type' => [
        'pagination' => 'पृष्ठ पर अंक लगाना',
        'load-more' => 'ज़्यादा लोड करें'
    ],
    'record_modal_pagination_type' => [
        'pagination' => 'पृष्ठ पर अंक लगाना',
        'load-more' => 'ज़्यादा लोड करें'
    ],
    //Note:  do not translate opportunity_relationship_type_default_key
//       it is the key for the default opportunity_relationship_type_dom value
    'opportunity_relationship_type_default_key' => 'प्राथमिक निर्णय निर्माता',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'प्राथमिक निर्णय निर्माता',
        'Business Decision Maker' => 'ब्यापार निर्णय निर्माता',
        'Business Evaluator' => 'व्यापार मूल्यांकनकर्ता',
        'Technical Decision Maker' => 'तकनिकी निर्णय निर्माता',
        'Technical Evaluator' => 'तकनिकी मूल्यांकनकर्त्ता',
        'Executive Sponsor' => 'कार्यकारी प्रायोजक',
        'Influencer' => 'प्रभाव',
        'Other' => 'अन्य',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'प्राथमिक संपर्क',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'प्राथमिक संपर्क',
        'Alternate Contact' => 'वैकल्पिक संपर्क',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'Net 15',
        'Net 30' => 'Net 30',
    ),
    'sales_stage_default_key' => 'आशायें',
    'sales_stage_dom' => array(
        'Prospecting' => 'आशायें',
        'Qualification' => 'योग्यता',
        'Needs Analysis' => 'विश्लेषण की जरुरत है',
        'Value Proposition' => 'मूल्य प्रस्ताव',
        'Id. Decision Makers' => 'निर्णय लेने वालों की पहचान',
        'Perception Analysis' => 'धारना विश्लेषण',
        'Proposal/Price Quote' => 'प्रस्ताव/मूल्य वोली',
        'Negotiation/Review' => 'बातचीत/समीक्षा',
        'Closed Won' => 'बंद जीता',
        'Closed Lost' => 'बंद खोया',
    ),
    'sales_probability_dom' => // keys must be the same as sales_stage_dom
        array(
            'Prospecting' => '10',
            'Qualification' => '20',
            'Needs Analysis' => '25',
            'Value Proposition' => '३०',
            'Id. Decision Makers' => '40',
            'Perception Analysis' => '50',
            'Proposal/Price Quote' => '65',
            'Negotiation/Review' => '80',
            'Closed Won' => '100',
            'Closed Lost' => '0',
        ),
    'activity_dom' => array(
        'Call' => 'कॉल',
        'Meeting' => 'मुलाकात',
        'Task' => 'कार्य',
        'Email' => 'ईमेल',
        'Note' => 'ध्यान दें',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'श्री',
        'Ms.' => 'श्री मति',
        'Mrs.' => 'श्री मति!',
        'Miss' => 'कुमारी',
        'Dr.' => 'डॉ.',
        'Prof.' => 'प्रोफेसर',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Pretty URL (/ep/)',
        'query_string' => 'क्वेरी स्ट्रिंग (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 मिनट पहले',
        300 => 'पाँच मिनट्स पहले',
        600 => 'दस मिनट्स पहले',
        900 => 'पंद्रह मिनट्स पहले',
        1800 => 'तीस मिनट्स पहले',
        3600 => 'एक घंटा पहले',
        7200 => 'दो घंटा पहले',
        10800 => 'तीन घंटा पहले',
        18000 => 'पाँच घंटे पहले',
        86400 => 'एक दिन पहले',
    ),

    // snooze for alerts
    'snooze_alert_timer' => array(
        60 => '1 मिनट के लिए झपकी लें',
        300 => '5 मिनट के लिए झपकी लें',
        600 => '10 मिनट के लिए झपकी लें',
        900 => '15 मिनट के लिए झपकी लें',
        1800 => '30 मिनट के लिए झपकी लें',
        3600 => '1 घंटे के लिए झपकी लें',
        7200 => '2 घंटे के लिए झपकी लें',
        10800 => '3 घंटे के लिए झपकी लें',
        18000 => '5 घंटे के लिए झपकी लें',
        86400 => '1 दिन के लिए झपकी लें',
    ),

    'snooze_alert_timer_simple' => array(
        60 => '1 मिनट',
        300 => '5 मिनट',
        600 => '10 मिनट',
        900 => '15 मिनट',
        1800 => '30 मिनट',
        3600 => '1 घंटे',
        7200 => '2 घंटे',
        10800 => '3 घंटे',
        18000 => '5 घंटे',
        86400 => '1 दिन',
    ),

    'task_priority_default' => 'मध्यम',
    'task_priority_dom' => array(
        'High' => 'ज्यादा',
        'Medium' => 'मध्यम',
        'Low' => 'निम्न',
    ),
    'task_status_default' => 'शुरू नहीं',
    'task_status_dom' => array(
        'Not Started' => 'शुरू नहीं',
        'In Progress' => 'प्रगति में',
        'Completed' => 'पूरा हुआ',
        'Pending Input' => 'लंबित इनपुट',
        'Deferred' => 'स्थगित',
    ),
    'meeting_status_default' => 'की योजना बनाई',
    'meeting_status_dom' => array(
        'Planned' => 'की योजना बनाई',
        'Held' => 'आयोजित',
        'Not Held' => 'नहीं हुआ',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'वेबएक्स',
    ),
    'meeting_type_dom' => array(
        'Other' => 'अन्य',
        'Sugar' => 'सुईटसीआरएम',
    ),
    'call_status_default' => 'की योजना बनाई',
    'call_status_dom' => array(
        'Planned' => 'की योजना बनाई',
        'Held' => 'आयोजित',
        'Not Held' => 'नहीं हुआ',
    ),
    'call_direction_default' => 'सीमा से बाहर',
    'call_direction_dom' => array(
        'Inbound' => 'भीतर का',
        'Outbound' => 'सीमा से बाहर',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'नया',
        'Assigned' => 'सौंपा गया',
        'In Process' => 'इस प्रक्रिया में',
        'Converted' => 'परिवर्तित',
        'Recycled' => 'पुनर्नवीनीकरण',
        'Dead' => 'मर गया',
    ),
    'case_priority_default_key' => 'पी2',
    'case_priority_dom' => array(
        'P1' => 'ज्यादा',
        'P2' => 'मध्यम',
        'P3' => 'निम्न',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'नियमित उपयोगकर्ता',
        'Administrator' => 'व्यवस्थापक',
    ),
    'user_status_dom' => array(
        'Active' => 'सक्रिय',
        'Inactive' => 'निष्क्रिय',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'ईमेल कोड',
    ),
    'employee_status_dom' => array(
        'Active' => 'सक्रिय',
        'Terminated' => 'समाप्त',
        'Leave of Absence' => 'छुट्टी',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'एमएसऐन',
        'Yahoo!' => 'याहू!',
        'AOL' => 'एओएल',
    ),
    'project_task_priority_options' => array(
        'High' => 'ज्यादा',
        'Medium' => 'मध्यम',
        'Low' => 'निम्न',
    ),
    'project_task_priority_default' => 'मध्यम',

    'project_task_status_options' => array(
        'Not Started' => 'शुरू नहीं',
        'In Progress' => 'प्रगति में',
        'Completed' => 'पूरा हुआ',
        'Pending Input' => 'लंबित इनपुट',
        'Deferred' => 'स्थगित',
    ),
    'project_task_utilization_options' => array(
        '0' => 'कोई नहीं',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'मसौदा',
        'In Review' => 'समीक्षा में',
        'Underway' => 'प्रक्रिया में',
        'On_Hold' => 'होल्ड पर',
        'Completed' => 'पूरा हुआ',
    ),
    'project_status_default' => 'मसौदा',

    'project_duration_units_dom' => array(
        'Days' => 'दिन',
        'Hours' => 'घंटे',
    ),

    'activity_status_type_dom' => array(
        '' => '--कोई नहीं--',
        'active' => 'सक्रिय',
        'inactive' => 'निष्क्रिय',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'खाता',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'लेखा',
        'Opportunities' => 'अवसर',
        'Cases' => 'मामला',
        'Leads' => 'लीड',
        'Contacts' => 'संपर्क करें', // cn (11/22/2005) added to support Emails

        'Bugs' => 'बग',
        'Project' => 'परियोजना',

        'Prospects' => 'लक्ष्य',
        'ProjectTask' => 'प्रोजेक्ट टास्क',

        'Tasks' => 'कार्य',

        'AOS_Contracts' => 'अनुबंध',
        'AOS_Invoices' => 'बीजक',
        'AOS_Quotes' => 'उद्धरण',
        'AOS_Products' => 'उत्पाद',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'लेखा',
        'Contacts' => 'संपर्क करें',
        'Opportunities' => 'अवसर',
        'Campaigns' => 'अभियान',
        'Tasks' => 'कार्य',
        'Emails' => 'ईमेल',

        'Bugs' => 'बग',
        'Project' => 'परियोजना',
        'ProjectTask' => 'प्रोजेक्ट टास्क',
        'Prospects' => 'लक्ष्य',
        'Cases' => 'मामला',
        'Leads' => 'लीड',

        'Meetings' => 'मुलाकात',
        'Calls' => 'कॉल',

        'AOS_Contracts' => 'अनुबंध',
        'AOS_Invoices' => 'बीजक',
        'AOS_Quotes' => 'उद्धरण',
        'AOS_Products' => 'उत्पाद',
    ),

    'parent_type_display' => array(
        'Accounts' => 'लेखा',
        'Contacts' => 'संपर्क करें',
        'Tasks' => 'कार्य',
        'Opportunities' => 'अवसर',

        'Bugs' => 'बग',
        'Cases' => 'मामला',
        'Leads' => 'लीड',

        'Project' => 'परियोजना',
        'ProjectTask' => 'प्रोजेक्ट टास्क',

        'Prospects' => 'लक्ष्य',

        'AOS_Contracts' => 'अनुबंध',
        'AOS_Invoices' => 'बीजक',
        'AOS_Quotes' => 'उद्धरण',
        'AOS_Products' => 'उत्पाद',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'कोट्स',
        'AOS_Invoices' => 'बीजक',
        'AOS_Contracts' => 'अनुबंध',
    ),
    'issue_priority_default_key' => 'मध्यम',
    'issue_priority_dom' => array(
        'Urgent' => 'अति आवश्यक',
        'High' => 'ज्यादा',
        'Medium' => 'मध्यम',
        'Low' => 'निम्न',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'स्वीकृत',
        'Duplicate' => 'प्रतिलिपि बनाएं',
        'Closed' => 'बंद है',
        'Out of Date' => 'अप्रचलित',
        'Invalid' => 'अमान्य',
    ),

    'issue_status_default_key' => 'नया',
    'issue_status_dom' => array(
        'New' => 'नया',
        'Assigned' => 'सौंपा गया',
        'Closed' => 'बंद है',
        'Pending' => 'लंबित',
        'Rejected' => 'अस्वीकृत',
    ),

    'bug_priority_default_key' => 'मध्यम',
    'bug_priority_dom' => array(
        'Urgent' => 'अति आवश्यक',
        'High' => 'ज्यादा',
        'Medium' => 'मध्यम',
        'Low' => 'निम्न',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'स्वीकृत',
        'Duplicate' => 'प्रतिलिपि बनाएं',
        'Fixed' => 'ठीक किया',
        'Out of Date' => 'अप्रचलित',
        'Invalid' => 'अमान्य',
        'Later' => 'बाद में',
    ),
    'bug_status_default_key' => 'नया',
    'bug_status_dom' => array(
        'New' => 'नया',
        'Assigned' => 'सौंपा गया',
        'Closed' => 'बंद है',
        'Pending' => 'लंबित',
        'Rejected' => 'अस्वीकृत',
    ),
    'bug_type_default_key' => 'बग',
    'bug_type_dom' => array(
        'Defect' => 'दोष',
        'Feature' => 'विशेषता',
    ),
    'case_type_dom' => array(
        'Administration' => 'प्रशासन ',
        'Product' => 'उत्पाद',
        'User' => 'उपयोगकर्ता',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'भीतरी',
        'Forum' => 'फोरम',
        'Web' => 'वेब',
        'InboundEmail' => 'ईमेल',
    ),

    'file_field_storage_type_dom' => [
        'private-documents' => 'निजी दस्तावेज़',
        'public-documents' => 'सार्वजनिक दस्तावेज़',
        'archived-documents' => 'संग्रहित दस्तावेज़',
    ],


    'image_field_storage_type_dom' => [
        'private-images' => 'निजी छवियां',
        'public-images' => 'सार्वजनिक छवियां',
    ],

    'product_category_default_key' => '',
    'product_category_dom' => array(
        '' => '',
        'Accounts' => 'खाता',
        'Activities' => 'गतिविधियाँ',
        'Bugs' => 'Galatiya',
        'Calendar' => 'पंचांग',
        'Calls' => 'कॉल',
        'Campaigns' => 'अभीयाँन ',
        'Cases' => 'मांमले ',
        'Contacts' => 'संपर्क',
        'Currencies' => 'मुद्राओं',
        'Dashboard' => 'डैशबोर्ड',
        'Documents' => 'दस्तावेज',
        'Emails' => 'ईमेल',
        'Feeds' => 'फ़ीड',
        'Forecasts' => 'पूर्वनुमान',
        'Help' => 'मदद',
        'Home' => 'घर',
        'Leads' => 'नेतृत्व',
        'Meetings' => 'बैठकें',
        'Notes' => 'नोट्स',
        'Opportunities' => 'अवसर',
        'Outlook Plugin' => 'आउटलुक प्लगइन',
        'Projects' => 'परियोजना ',
        'Quotes' => 'उद्धरण',
        'Releases' => 'विज्ञप्ति ',
        'RSS' => 'आरएसएस',
        'Studio' => 'स्टूडियो',
        'Upgrade' => 'अपग्रेड करें',
        'Users' => 'उपयोगकर्ताओं',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'योजना',
        'Active' => 'सक्रिय',
        'Inactive' => 'निष्क्रिय',
        'Complete' => 'पूर्ण',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'टेलीसेल्स',
        'Mail' => 'मेल',
        'Email' => 'ईमेल',
        'Print' => 'प्रिंट',
        'Web' => 'वेब',
        'Radio' => 'रेडियो',
        'Television' => 'टेलीविजन',
        'NewsLetter' => 'समाचार',
        'Survey' => 'सर्वेक्षण',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'साप्ताहिक',
        'Monthly' => 'मासिक',
        'Quarterly' => 'त्रैमासिक',
        'Annually' => 'वार्षिक',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'जनवरी',
        '2' => 'फरवरी',
        '3' => 'मार्च',
        '4' => 'अप्रैल',
        '5' => 'मई',
        '6' => 'जून',
        '7' => 'जुलाई',
        '8' => 'अगस्त',
        '9' => 'सितंबर',
        '10' => 'अक्तूबर',
        '11' => 'नवंबर',
        '12' => 'दिसंबर',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'जन',
        '2' => 'फरवरी',
        '3' => 'मार्च',
        '4' => 'अप्रैल',
        '5' => 'मई',
        '6' => 'जून',
        '7' => 'जुल',
        '8' => 'अगस्त',
        '9' => 'सितंबर',
        '10' => 'अक्टूबर',
        '11' => 'नवम्बर',
        '12' => 'दिसम्बर',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'रविवार',
        '2' => 'सोमवार',
        '3' => 'मंगलवार',
        '4' => 'बुधवार',
        '5' => 'गुरुवार',
        '6' => 'शुक्रवार',
        '7' => 'शनिवार',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'रवि',
        '2' => 'सोम',
        '3' => 'मंग',
        '4' => 'बुध',
        '5' => 'गुरू',
        '6' => 'शुक्र',
        '7' => 'शनि',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'पूर्वाह्न',
        'pm' => 'बजे',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'AM',
        'PM' => 'PM',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'व्यक्तिगत',
        'group' => 'समूह',
        'bounce' => 'उछाल',
    ],

    'dom_inbound_email_auth_types' => [
        'basic' => 'मूल प्रमाणीकरण',
        'oauth' => 'ओआथ',
    ],

    'dom_outbound_email_auth_types' => [
        'no_auth' => 'कोई प्राधिकरण नहीं',
        'basic' => 'मूल प्रमाणीकरण',
        'oauth' => 'ओआथ',
    ],

    'dom_external_oauth_connection_types' => [
        'personal' => 'व्यक्तिगत',
        'group' => 'समूह',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'व्यक्तिगत',
        'group' => 'समूह',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'पृष्ठभूमि प्रक्रिया',
        'immediate' => 'तत्काल',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'प्रारंभिक',
        'pending' => 'लंबित',
        'running' => 'दौड़ना',
        'failed' => 'असफल',
        'completed_with_failures' => 'असफलताओं के साथ पूरा हुआ',
        'completed' => 'पूरा हुआ'
    ],

    'dom_processes_types' => [
        'background' => 'पृष्ठभूमि प्रक्रिया',
        'immediate' => 'तत्काल',
    ],

    'dom_processes_statuses' => [
        'initial' => 'प्रारंभिक',
        'pending' => 'लंबित',
        'running' => 'दौड़ना',
        'failed' => 'असफल',
        'completed_with_failures' => 'असफलताओं के साथ पूरा हुआ',
        'completed' => 'पूरा हुआ'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'कतार',
        'processing' => 'प्रसंस्करण',
        'finalizing' => 'अंतिम रूप दिया जा',
        'completed' => 'पूरा हुआ',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'व्यक्तिगत',
        'group' => 'समूह',
        'system' => 'प्रणाली',
        'system-override' => 'सिस्टम ओवरराइड',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'सक्रिय',
        'Inactive' => 'निष्क्रिय',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'बहु शब्द खोज',
      'single' => 'एकल शब्द खोज',
    ],

    'dom_email_types' => array(
        'out' => 'भेजे गए',
        'archived' => 'संग्रहीत',
        'draft' => 'मसौदा',
        'inbound' => 'भीतर का',
        'campaign' => 'अभियान',
    ),
    'dom_email_status' => array(
        'archived' => 'संग्रहीत',
        'closed' => 'बंद है',
        'draft' => 'Draft',
        'read' => 'पढ़ें',
        'replied' => 'उत्तर दिया',
        'sent' => 'भेजे गए',
        'send_error' => 'त्रुटि भेजें',
        'unread' => 'नहीं पढ़ा हुआ',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'संग्रहीत',
    ),

    'dom_email_server_type' => array(
        '' => '--कोई नहीं--',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '--कोई नहीं--',
        'createcase' => 'केस बनाएं',
        'bounce' => 'बाउंस हैंडलिंग',
    ),
    'dom_email_distribution' => array(
        '' => '--कोई नहीं--',
        'direct' => 'प्रत्यक्ष असाइन',
        'roundRobin' => 'राउंड रोबिन',
        'leastBusy' => 'सबसे कम व्यस्त',
    ),
    'dom_email_errors' => array(
        1 => 'आइटम सीधे असाइन करते समय केवल एक उपयोगकर्ता का चयन करें.',
        2 => 'आपको आइटम सीधे असाइन करते समय केवल चेक किए गए आइटम ही असाइन करने होंगे.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'हाँ',
        'bool_false' => 'नहीं',
    ),
    'dom_int_bool' => array(
        1 => 'हाँ',
        0 => 'नहीं',
    ),
    'dom_int_bool_string' => array(
        '1' => 'हाँ',
        '0' => 'नहीं',
    ),
    'dom_switch_bool' => array(
        'on' => 'हाँ',
        'off' => 'नहीं',
        '' => 'नहीं',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'सूइटसीआरएम ईमेल क्लाइंट',
        'mailto' => 'बाह्य ईमेल क्लाइंट',
    ),

    'dom_editor_type' => array(
        'none' => 'प्रत्यक्ष HTML',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'डिफ़ॉल्ट ईमेल प्रारूप',
        'html' => 'HTML ईमेल',
        'plain' => 'सादा पाठ ईमेल',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'पिछला रन समय, निष्पादित नहीं किया गया',
        'ready' => 'तैयार',
        'in progress' => 'प्रगति में',
        'failed' => 'असफल',
        'completed' => 'पूरा हुआ',
        'no curl' => 'नहीं चलाया गया: कोई cURL उपलब्ध नहीं है',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'सक्रिय',
        'Inactive' => 'निष्क्रिय',
    ),

    'scheduler_period_dom' => array(
        'min' => 'मिनट',
        'hour' => 'घंटे',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'विपणन',
        'Knowledege Base' => 'ज्ञान भंडार',
        'Sales' => 'बिक्री',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'संग्रहीत',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'विपणन संपार्श्विक',
        'Product Brochures' => 'उत्पाद ब्रोशर',
        'FAQ' => 'सामान्य प्रश्न',
    ),

    'document_status_dom' => array(
        'Active' => 'सक्रिय',
        'Draft' => 'मसौदा',
        'FAQ' => 'सामान्य प्रश्न',
        'Expired' => 'समाप्त',
        'Under Review' => 'समीक्षा के अंतर्गत',
        'Pending' => 'लंबित',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'डाक मिलान',
        'eula' => 'ईयूएलए',
        'nda' => 'एनडीए',
        'license' => 'लाइसेंस समझौता',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'स्वीकार करना',
        'decline' => 'अस्वीकृत',
        'tentative' => 'अस्‍थायी',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'स्वीकृत',
        'decline' => 'मना कर दिया',
        'tentative' => 'अस्‍थायी',
        'none' => 'कोई नहीं',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '१५',
        '30' => '३०',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'कोई नहीं',
        'Daily' => 'दैनिक',
        'Weekly' => 'साप्ताहिक',
        'Monthly' => 'मासिक',
        'Yearly' => 'वार्षिक',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'दिन',
        'Weekly' => 'सप्ताह',
        'Monthly' => 'महिना',
        'Yearly' => 'वर्ष',
    ),

    'duration_dom' => array(
        '' => 'कोई नहीं',
        '900' => '15 मिनट',
        '1800' => '३० मिनट',
        '2700' => '45 मिनट',
        '3600' => '1 घंटे',
        '5400' => '1.5 घंटा',
        '7200' => '2 घंटे',
        '10800' => '3 घंटे',
        '21600' => '6 घंटे',
        '86400' => '1 दिन',
        '172800' => '2 दिन',
        '259200' => '3 दिन',
        '604800' => '1 सप्ताह',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'डिफॉल्ट',
        'seed' => 'बीज',
        'exempt_domain' => 'दमन सूची - डोमेन के अनुसार',
        'exempt_address' => 'दमन सूची - ईमेल पते द्वारा',
        'exempt' => 'दमन सूची - आईडी द्वारा',
        'test' => 'जांच',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'सक्रिय',
        'draft' => 'मसौदा',
        'scheduled' => 'अनुसूची',
        'pending_send' => 'भेजने की प्रतीक्षा है',
        'aborted' => 'अवर्द्धित',
        'sending' => 'भेजना',
        'sent' => 'भेजे गए',
        'paused' => 'रुका हुआ',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'डुप्लिकेट रिकॉर्ड और ईमेल पतों पर संदेश भेजने से रोकें',
        'record' => 'डुप्लिकेट रिकॉर्ड भेजने से रोकें',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'शुरू नहीं',
        'in_progress' => 'प्रगति में',
        'finished' => 'संपन्न हो गया',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'परंपरा',
        'marketing' => 'विपणन',
        'survey' => 'सर्वेक्षण',
        'transactional' => 'लेन-देन संबंधी',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'भेजा गया/प्रयास किया गया',
        'send error' => 'बाउंस संदेश,अन्य',
        'invalid email' => 'बाउंस हुए संदेश,अमान्य ईमेल',
        'link' => 'क्लिक-थ्रू लिंक',
        'viewed' => 'संदेश देखा',
        'removed' => 'बाहर जाने का विकल्प चुना',
        'lead' => 'लीड बनाया गया',
        'contact' => 'संपर्क बनाये गये',
        'blocked' => 'पता या डोमेन द्वारा दबाया गया',
        'Survey' => 'सर्वेक्षण का उत्तर दिया गया',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'संपर्क',
        'Users' => 'उपयोगकर्ताओं',
        'Prospects' => 'लक्ष्यों को ',
        'Leads' => 'नेतृत्व',
        'Accounts' => 'खाता',
    ),
    'merge_operators_dom' => array(
        'like' => 'समाहित करता है',
        'exact' => 'बिल्कुल सही',
        'start' => 'इसके साथ आरंभ होता है',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'हाँ',
        'false' => 'नहीं',
        'required' => 'आवश्यक',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'विकलांग',
        1 => 'सक्षम है',
        2 => 'फ़िल्टर',
        3 => 'डिफ़ॉल्ट चयनित फ़िल्टर',
        4 => 'केवल फ़िल्टर करें',
    ),

    'projects_priority_options' => array(
        'high' => 'ज्यादा',
        'medium' => 'मध्यम',
        'low' => 'निम्न',
    ),

    'projects_status_options' => array(
        'notstarted' => 'शुरू नहीं',
        'inprogress' => 'प्रगति में',
        'completed' => 'पूरा हुआ',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'किंवदंती का विस्तार करें',
        'collapselegend' => 'किंवदंती संक्षिप्त करें',
        'clickfordrilldown' => 'ड्रिलडाउन के लिए क्लिक करें',
        'detailview' => 'अधिक जानकारी...',
        'piechart' => 'पाई चार्ट',
        'groupchart' => 'समूह चार्ट',
        'stackedchart' => 'स्टैक्ड चार्ट',
        'barchart' => 'बार चार्ट',
        'horizontalbarchart' => 'क्षैतिज बार चार्ट',
        'linechart' => 'लाइन चार्ट',
        'noData' => 'डेटा उपलब्ध नहीं',
        'print' => 'छापें',
        'pieWedgeName' => 'धारा',
    ),
    'release_status_dom' => array(
        'Active' => 'सक्रिय',
        'Inactive' => 'निष्क्रिय',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'एसएसएल',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'एकल उद्धरण (\')',
        '"' => 'डबल कोट (")',
        '' => 'कोई नहीं',
        'other' => 'अन्य:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '.',
        ':' => ':',
        '|' => '|',
        'other' => 'अन्य:',
    ),
    'link_target_dom' => array(
        '_blank' => 'नयी खिड़की',
        '_self' => 'वही विंडो',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'स्वतः रिफ्रेश न करें',
        '30' => 'हर 30 सेकंड',
        '60' => 'हर 1 मिनट में',
        '180' => 'हर 3 मिनट में',
        '300' => 'हर 5 मिनट में',
        '600' => 'हर 10 मिनट में',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'कभी नहीं',
        '30' => 'हर 30 सेकंड',
        '60' => 'हर 1 मिनट में',
        '180' => 'हर 3 मिनट में',
        '300' => 'हर 5 मिनट में',
        '600' => 'हर 10 मिनट में',
    ),
    'date_range_search_dom' => array(
        '=' => 'बराबर',
        'not_equal' => 'पर नहीं',
        'greater_than' => 'बाद',
        'less_than' => 'पहले',
        'last_7_days' => 'पिछले 7 दिन',
        'next_7_days' => 'अगले 7 दिन',
        'last_30_days' => 'पिछले 30 दिन',
        'next_30_days' => 'अगले 30 दिन',
        'last_month' => 'पिछला महीना',
        'this_month' => 'इस महीने',
        'next_month' => 'अगले महीने',
        'last_year' => 'पिछले साल',
        'this_year' => 'इस साल',
        'next_year' => 'अगले साल',
        'between' => 'के बीच है',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'बराबर',
        'not_equal' => 'बराबर नहीं करते',
        'greater_than' => 'अधिक',
        'greater_than_equals' => 'अधिक या समान',
        'less_than' => 'कम',
        'less_than_equals' => 'कम या समान',
        'between' => 'के बीच है',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'प्रतिलिपि',
        'move' => 'हटाएँ',
        'donothing' => 'कुछ न करें',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Results',
    'ERR_SEARCH_INVALID_QUERY' => 'खोज करते समय एक त्रुटि हुई है। आपका क्वेरी सिंटैक्स मान्य नहीं हो सकता है।',
    'ERR_SEARCH_NO_RESULTS' => 'आपके खोज मापदंड से मेल खाने वाला कोई परिणाम नहीं। अपनी खोज को विस्तृत करने का प्रयास करें.',
    'LBL_SEARCH_PERFORMED_IN' => 'खोज की गई',
    'LBL_EMAIL_CODE' => 'ईमेल कोड:',
    'LBL_SEND' => 'भेजें',
    'LBL_SEND_BUTTON_TITLE' => 'भेजें',
    'LBL_LOGOUT' => 'लॉग आउट करें',
    'LBL_LOGOUT_SUCCESS' => 'लॉगआउट सफल',
    'LBL_LOGGED_OUT_MESSAGE' => 'आप लॉग आउट हो चुके हैं',
    'LBL_LOGIN_AGAIN' => 'पुनः लॉगिन करने के लिए ',
    'LBL_TOUR_NEXT' => 'अगले',
    'LBL_TOUR_SKIP' => 'छोड़ें',
    'LBL_TOUR_BACK' => 'पीठ',
    'LBL_TOUR_TAKE_TOUR' => 'भ्रमण पर जाएं',
    'LBL_MOREDETAIL' => 'और अधिक विस्तृत जानकारी', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'इनलाइन संपादित करें', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'देखें', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'फ़िल्टर', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'जोड़ें', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'ईमेल पता जोड़ें', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'छिपाएं/दिखाएं', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'हटाएं', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'साफ़ करें', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'वीपत्रक', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'हटाएँ', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'ईमेल पता हटाएँ', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'ऑप्ट आउट',
    'LBL_ID_FF_INVALID' => 'अमान्य करें',
    'LBL_ADD' => 'जोड़ें', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'कंपनी का लोगो', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'कनेक्टर्स पॉपअप',
    'LBL_CLOSEINLINE' => 'बंद',
    'LBL_VIEWINLINE' => 'देखें',
    'LBL_INFOINLINE' => 'जानकारी',
    'LBL_PRINT' => 'छापें',
    'LBL_HELP' => 'सहायता',
    'LBL_ID_FF_SELECT' => 'चयन',
    'DEFAULT' => 'वुनियादी ',
    'LBL_SORT' => 'छाँटें',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'एसएसएल या टीएलएस पर एसएमटीपी सक्षम करें?',
    'LBL_NO_ACTION' => 'इस नाम से कोई क्रिया नहीं है: %s',
    'LBL_NO_SHORTCUT_MENU' => 'कोई कार्रवाई उपलब्ध नहीं है.',
    'LBL_NO_DATA' => 'कोई डेटा नहीं',

    'LBL_ROUTING_FLAGGED' => 'झंडा सेट',
    'LBL_ROUTING_TO' => 'को',
    'LBL_ROUTING_TO_ADDRESS' => 'पता करने के लिए',
    'LBL_ROUTING_WITH_TEMPLATE' => 'टेम्पलेट के साथ',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'इस रिकॉर्ड में वर्तमान में Office फ़ोन और पता फ़ील्ड में मान हैं। इन मानों को आपके द्वारा चुने गए खाते के निम्न Office फ़ोन और पते से अधिलेखित करने के लिए, "ठीक है" पर क्लिक करें। वर्तमान मान रखने के लिए, "रद्द करें" पर क्लिक करें।',
    'LBL_DROP_HERE' => '[यहां छोड़ें]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Gmail केl&#153; डिफ़ॉल्ट को पहले से भरें',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'नाम',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'आउटगोइंग मेल सर्वर गुण',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'SMTP पासवर्ड',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP पोर्ट',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'एसएमटीपी सर्वर',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP यूजरनाम',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'डिफॉल्ट',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'चेतावनी: आउटगोइंग मेल खाते के लिए उपयोगकर्ता नाम और पासवर्ड गुम है।',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'कृपया एक बाह्य OAuth कनेक्शन सेट करें.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'चेतावनी: पासवर्ड सेट नहीं किया गया है.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'चेतावनी: क्रेडेंशियल गुम हैं',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'अपने ईमेल खातों से आने वाले ईमेल देखने के लिए मेल खाते सेट करें।',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'मेल खातों में आउटगोइंग ईमेल के लिए उपयोग करने हेतु SMTP मेल सर्वर जानकारी प्रदान करें।',
    'ERR_TIMEOUT' => "समय समाप्ति पर जबरन विफलता",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'खत्म',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'साफ़ करें',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'को:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'प्रतिलिपि:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'बीसीसी',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'प्रति/प्रतिलिपि/गुप्त प्रतिलिपि',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'ईमेल पता',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'फ़िल्टर',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'नाम',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'कोई पता नहीं मिला',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'सहेजें और पता पुस्तिका में जोड़ें',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'ईमेल प्राप्तकर्ताओं का चयन करें',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'पता पुस्तिका',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'चेतावनी! आप जिस आउटबाउंड खाते को हटाने का प्रयास कर रहे हैं, वह किसी मौजूदा इनबाउंड खाते से संबद्ध है। क्या आप वाकई जारी रखना चाहते हैं?',
    'LBL_EMAIL_ADDRESSES' => 'ई-मेल पते:',
    'LBL_EMAIL' => 'ईमेल',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'ईमेल पता',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'आपने पुष्टि कर ली है कि आपका ईमेल पता चुन लिया गया है: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'ईमेल पता की पुष्टि करने में असमर्थ',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'सूइटसीआरएम में आयात करें',
    'LBL_EMAIL_ASSIGNMENT' => 'नियुक्त करें',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'अनुलग्न करें',
    'LBL_EMAIL_ATTACHMENT' => 'अनुलग्न करें',
    'LBL_EMAIL_ATTACHMENTS' => 'स्थानीय सिस्टम से',
    'LBL_EMAIL_ATTACHMENTS2' => 'सूइटसीआरएम दस्तावेज़ों से',
    'LBL_EMAIL_ATTACHMENTS3' => 'टेम्पलेट संलग्नक',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'फ़ाइल',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'दस्तावेज़',
    'LBL_EMAIL_BCC' => 'बीसीसी',
    'LBL_EMAIL_CANCEL' => 'रद्द करना',
    'LBL_EMAIL_CC' => 'सीसी',
    'LBL_EMAIL_CHARSET' => 'चरित्र सेट',
    'LBL_EMAIL_CHECK' => 'मेल की जांच',
    'LBL_EMAIL_CHECKING_NEW' => 'नये ईमेल की जांच करना',
    'LBL_EMAIL_CHECKING_DESC' => 'कृपया एक क्षण रुकें... <br><br>यदि यह मेल खाते की पहली जांच है, तो इसमें कुछ समय लग सकता है।',
    'LBL_EMAIL_CLOSE' => 'बंद',
    'LBL_EMAIL_COFFEE_BREAK' => 'नए ईमेल की जांच करना. <br><br>बड़े मेल खातों में काफी समय लग सकता है।',

    'LBL_EMAIL_COMPOSE' => 'ईमेल',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'कृपया इस ईमेल के प्राप्तकर्ता(ओं) को दर्ज करें।',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'इस ईमेल का मुख्य भाग खाली है। फिर भी भेजें?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'इस ईमेल का कोई विषय नहीं है। फिर भी भेजें?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(कोई विषय नहीं)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'कृपया To, CC और BCC फ़ील्ड के लिए मान्य ईमेल पता दर्ज करें',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'इस ईमेल को त्यागें?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'क्या आप वाकई इस हस्ताक्षर को हटाना चाहते हैं?',

    'LBL_EMAIL_SENT_SUCCESS' => 'ईमेल भेजा गया है',

    'LBL_EMAIL_CREATE_NEW' => '--बनाएँ और सहेजें--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'एक से अधिक',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'खाली',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'प्रेषक द्वारा भेजी गई तिथि',
    'LBL_EMAIL_DATE_TODAY' => 'आज',
    'LBL_EMAIL_DELETE' => 'हटाएं',
    'LBL_EMAIL_DELETE_CONFIRM' => 'चयनित संदेश हटाएं?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'ईमेल सफलतापूर्वक हटा दिया गया.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'संदेश हटाना',
    'LBL_EMAIL_DETAILS' => 'विवरण',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'संपर्कों के साथ काम करते समय केवल प्राथमिक पता ही उपयोग किया जाएगा.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'कचरा खाली करना',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'आउटबाउंड सर्वर हटा रहा है',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'कैश फ़ाइलें साफ़ करना',
    'LBL_EMAIL_EMPTY_MSG' => 'प्रदर्शित करने के लिए कोई ईमेल नहीं.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'प्रदर्शित करने के लिए कोई ईमेल पता नहीं.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'फ़ोल्डर का नाम अद्वितीय होना चाहिए और खाली नहीं होना चाहिए। कृपया पुनः प्रयास करें।',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'फ़ोल्डर को हटाया नहीं जा सकता। या तो फ़ोल्डर या उसके बच्चों में ईमेल या मेल बॉक्स संबद्ध है।',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'संदर्भ से इच्छित फ़ोल्डर निर्धारित नहीं किया जा सका। पुनः प्रयास करें।',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'कृपया अपनी सेटिंग्स जांचें.',
    'LBL_EMAIL_ERROR_DESC' => 'त्रुटियाँ पाई गईं: ',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'इस क्षेत्र तक आपकी पहुंच नहीं है. पहुंच प्राप्त करने के लिए अपने साइट व्यवस्थापक से संपर्क करें.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'सूइटसीआरएम फ़ोल्डर नाम अद्वितीय होना चाहिए.',
    'LBL_EMAIL_ERROR_EMPTY' => 'कृपया कुछ खोज मानदण्ड दर्ज करें।',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'त्रुटि उत्पन्न हुई है',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'संदेश सर्वर से हटा दिया गया',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'या तो संदेश सर्वर से हटा दिया गया था या किसी अन्य फ़ोल्डर में ले जाया गया था',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'मेल सर्वर से कनेक्शन विफल हो गया। कृपया अपने व्यवस्थापक से संपर्क करें',
    'LBL_EMAIL_ERROR_MOVE' => 'इस समय सर्वर और/या मेल खातों के बीच ईमेल स्थानांतरित करना समर्थित नहीं है।',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'स्थानांतरण त्रुटि',
    'LBL_EMAIL_ERROR_NAME' => 'नाम आवश्यक है.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'प्रेषक पता आवश्यक है। कृपया मान्य ईमेल पता दर्ज करें।',
    'LBL_EMAIL_ERROR_NO_FILE' => 'कृपया फ़ाइल उपलब्ध कराएं.',
    'LBL_EMAIL_ERROR_SERVER' => 'मेल सर्वर पता आवश्यक है.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'हो सकता है कि मेल खाता सहेजा न गया हो।',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'मेल सर्वर से संचार करते समय एक त्रुटि उत्पन्न हुई है।',
    'LBL_EMAIL_ERROR_USER' => 'लॉगिन नाम आवश्यक है.',
    'LBL_EMAIL_ERROR_PORT' => 'मेल सर्वर पोर्ट आवश्यक है.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'सर्वर प्रोटोकॉल आवश्यक है.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'मॉनिटर किया गया फ़ोल्डर आवश्यक है.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'ट्रैश फ़ोल्डर आवश्यक है.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'यह जानकारी उपलब्ध नहीं है',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'कोई आउटगोइंग मेल सर्वर निर्दिष्ट नहीं है.',
    'LBL_EMAIL_ERROR_SENDING' => 'ईमेल भेजने में त्रुटि हुई। कृपया सहायता के लिए अपने व्यवस्थापक से संपर्क करें।',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'फ़ोल्डर्स',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'जोड़ें',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'नया फ़ोल्डर जोड़ें',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'फ़ोल्डर का नाम बदलें',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'रखना',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'इस फ़ोल्डर को इसमें जोड़ें',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'इस फ़ोल्डर को बदला नहीं जा सकता',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'क्या आप वाकई इस फ़ोल्डर को हटाना चाहते हैं?\nइस प्रक्रिया को उलटा नहीं किया जा सकता.\nफ़ोल्डर हटाने से सभी फ़ोल्डर्स पर प्रभाव पड़ेगा.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'नया फ़ोल्डर नाम',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'कृपया यह क्रिया करने से पहले एक फ़ोल्डर चुनें.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'फ़ोल्डर प्रबंधन',

    'LBL_EMAIL_FORWARD' => 'आगे',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'डाउनलोड किए गए [[count]] में से [[total]] ईमेल',
    'LBL_EMAIL_FROM' => 'से',
    'LBL_EMAIL_GROUP' => 'समूह',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'समूह',
    'LBL_EMAIL_HOME_FOLDER' => 'घर',
    'LBL_EMAIL_IE_DELETE' => 'मेल खाता हटाना',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'हस्ताक्षर हटाना',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'क्या आप वाकई इस मेल खाते को हटाना चाहते हैं?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'हटाना सफल.',
    'LBL_EMAIL_IE_SAVE' => 'मेल खाता जानकारी सहेजना',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'ईमेल आयात करना',
    'LBL_EMAIL_IMPORT_EMAIL' => 'सूइटसीआरएम में आयात करें',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'सेटिंग आयात करना',
    'LBL_EMAIL_INVALID' => 'अमान्य',
    'LBL_EMAIL_LOADING' => 'लोड हो रहा है...',
    'LBL_EMAIL_MARK' => 'ग्रेड',
    'LBL_EMAIL_MARK_FLAGGED' => 'जैसा चिह्नित किया गया',
    'LBL_EMAIL_MARK_READ' => 'जैसा पढ़ा',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'अनफ़्लैग्ड के रूप में',
    'LBL_EMAIL_MARK_UNREAD' => 'अपठित',
    'LBL_EMAIL_ASSIGN_TO' => 'के लिए आवंटित',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'फ़ोल्डर बनाएँ',
    'LBL_EMAIL_MENU_COMPOSE' => 'के लिए रचना',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'फोल्डर हटा दें',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'कचरा खाली करें',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'सिंक्रनाइज़',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'कैश फ़ाइलें साफ़ करें',
    'LBL_EMAIL_MENU_REMOVE' => 'हटाएँ',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'फ़ोल्डर का नाम बदलें',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'फ़ोल्डर का नाम बदलना',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'कृपया इस ऑपरेशन को आज़माने से पहले चयन करें.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'एक फ़ोल्डर बनाएँ (दूरस्थ या सूइटसीआरएम में)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'फ़ोल्डर हटाएं (दूरस्थ या सूइटसीआरएम में)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'आपके मेल खातों के सभी ट्रैश फ़ोल्डरों को खाली करता है',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'इन ईमेल को पढ़ा हुआ चिह्नित करें',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'इन ईमेल को अनफ़्लैग्ड चिह्नित करें',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'फ़ोल्डर का नाम बदलें (दूरस्थ या सूइटसीआरएम में)',

    'LBL_EMAIL_MESSAGES' => 'संदेश',

    'LBL_EMAIL_ML_NAME' => 'नाम की सूचि',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'चयनित सूची पते',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'उपलब्ध सूची पते',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-क्लिक</b> एकाधिक चयन करने के लिए<br />(मैक उपयोगकर्ता <b>CMD-क्लिक</b> का उपयोग करते हैं)',

    'LBL_EMAIL_NO' => 'नहीं',
    'LBL_EMAIL_NOT_SENT' => 'सिस्टम आपके अनुरोध पर कार्रवाई करने में असमर्थ है. कृपया सिस्टम व्यवस्थापक से संपर्क करें।',

    'LBL_EMAIL_OK' => 'ठीक है',
    'LBL_EMAIL_ONE_MOMENT' => 'कृपया एक क्षण...',
    'LBL_EMAIL_OPEN_ALL' => 'एकाधिक संदेश खोलें',
    'LBL_EMAIL_OPTIONS' => 'विकल्प',
    'LBL_EMAIL_QUICK_COMPOSE' => 'त्वरित रचना',
    'LBL_EMAIL_OPT_OUT' => 'बाहर जाने का विकल्प चुना',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'ऑप्ट आउट और अमान्य',
    'LBL_EMAIL_PERFORMING_TASK' => 'कार्य निष्पादन',
    'LBL_EMAIL_PRIMARY' => 'मुख्य',
    'LBL_EMAIL_PRINT' => 'छापें',

    'LBL_EMAIL_QC_BUGS' => 'बग',
    'LBL_EMAIL_QC_CASES' => 'मामला',
    'LBL_EMAIL_QC_LEADS' => 'लीड',
    'LBL_EMAIL_QC_CONTACTS' => 'संपर्क करें',
    'LBL_EMAIL_QC_TASKS' => 'कार्य',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'अवसर',
    'LBL_EMAIL_QUICK_CREATE' => 'त्वरित निर्माण',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'फ़ोल्डरों का पुनर्निर्माण',
    'LBL_EMAIL_RELATE_TO' => 'संबंधित',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'रिश्ते देखें',
    'LBL_EMAIL_RECORD' => 'ईमेल रिकॉर्ड',
    'LBL_EMAIL_REMOVE' => 'हटाएँ',
    'LBL_EMAIL_REPLY' => 'उत्तर',
    'LBL_EMAIL_REPLY_ALL' => 'सभी को उत्तर दें',
    'LBL_EMAIL_REPLY_TO' => 'को उत्तर',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'संदेश पुनः प्राप्त करना',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'ईमेल रिकॉर्ड पुनः प्राप्त करना',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'कृपया केवल एक ईमेल रिकॉर्ड चुनें',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'पिछले मॉड्यूल पर वापस जाएं?',
    'LBL_EMAIL_REVERT' => 'पलटदे',
    'LBL_EMAIL_RELATE_EMAIL' => 'संबंधित ईमेल',

    'LBL_EMAIL_RULES_TITLE' => 'नियम प्रबंधन',

    'LBL_EMAIL_SAVE' => 'रखना',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'सहेजें और उत्तर दें',
    'LBL_EMAIL_SAVE_DRAFT' => 'मसौदा सेव करें',
    'LBL_EMAIL_DRAFT_SAVED' => 'ड्राफ्ट सहेज लिया गया है|।',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'दिनांक से',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'तारीख तक',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'कोई भी परिणाम आपके खोज मापदंड से मेल नहीं खाता.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'खोज के परिणाम',

    'LBL_EMAIL_SELECT' => 'चयन',

    'LBL_EMAIL_SEND' => 'भेजें',
    'LBL_EMAIL_SENDING_EMAIL' => 'ईमेल भेजना',

    'LBL_EMAIL_SETTINGS' => 'सेटिंग',
    'LBL_EMAIL_SETTINGS_TITLE' => 'ईमेल सेटिंग्स',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'मेल खाते',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'फ़ॉर्म रिक्त करें',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'नये मेल की जांच करें',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'इस पते से',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'परीक्षण अधिसूचना के लिए ईमेल पता:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'प्रेषक का पता और/या नाम दर्ज नहीं किया गया है',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'नाम से',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'पते पर उत्तर दें',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'सभी मेल खातों को सिंक्रनाइज़ करें',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'दिए गए आउटगोइंग मेल सेटिंग्स का उपयोग करके निर्दिष्ट ईमेल पते पर एक ईमेल भेजा गया था। कृपया जाँच करें कि सेटिंग्स सही हैं या नहीं, यह सत्यापित करने के लिए ईमेल प्राप्त हुआ है या नहीं।',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'संपूर्ण SMTP लॉग देखें',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'पूर्ण सिंक्रनाइज़ेशन करें?\nबड़े मेल खातों में कुछ मिनट लग सकते हैं.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'एकाधिक फ़ोल्डरों का चयन करने के लिए Shift कुंजी या Ctrl कुंजी क्लिक करें।',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'सामान्य',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'समूह फ़ोल्डर बनाएँ',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'समूह फ़ोल्डर संपादित करें',

    'LBL_EMAIL_SETTINGS_NAME' => 'मेल खाता नाम',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'इनबॉक्स में प्रति पेज ईमेल की संख्या चुनें। इस सेटिंग को प्रभावी होने के लिए पेज रिफ्रेश की आवश्यकता हो सकती है।',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'मेल खाता पुनः प्राप्त करना',
    'LBL_EMAIL_SETTINGS_SAVED' => 'सेटिंग्स सुरक्षित कर ली गई हैं।',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'केवल सादा पाठ ईमेल भेजें',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'प्रति पेज ईमेल',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'दृश्य सेटिंग्स',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'वरीयताएँ',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'उपलब्ध उपयोगकर्ता फ़ोल्डर',
    'LBL_EMAIL_ERROR_PREPEND' => 'एक ईमेल त्रुटि घटित हुई:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'आपके द्वारा उपयोग किए जा रहे मेल खाते के लिए चयनित आउटबाउंड मेल सर्वर अमान्य है। सेटिंग्स की जाँच करें या मेल खाते के लिए कोई दूसरा मेल सर्वर चुनें।',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'आउटगोइंग मेल सर्वर ईमेल भेजने के लिए कॉन्फ़िगर नहीं किया गया है। कृपया आउटगोइंग मेल सर्वर कॉन्फ़िगर करें या सेटिंग्स >> मेल अकाउंट में अपने द्वारा उपयोग किए जा रहे मेल खाते के लिए आउटगोइंग मेल सर्वर चुनें।',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'डिफ़ॉल्ट हस्ताक्षर',
    'LBL_EMAIL_SIGNATURES' => 'हस्ताक्षर',
    'LBL_SMTPTYPE_GMAIL' => 'जीमेल',
    'LBL_SMTPTYPE_YAHOO' => 'याहू मेल',
    'LBL_SMTPTYPE_EXCHANGE' => 'माइक्रोसॉफ्ट एक्सचेंज',
    'LBL_SMTPTYPE_OTHER' => 'अन्य',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ रिमोट फ़ोल्डर्स ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[ SuiteCRM फ़ोल्डर्स ]',
    'LBL_EMAIL_SUBJECT' => 'विषय',
    'LBL_EMAIL_SUCCESS' => 'सफलता',
    'LBL_EMAIL_SUITE_FOLDER' => 'SuiteCRM फ़ोल्डर्स',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'ईमेल टेम्प्लेट का मुख्य भाग रिक्त है',
    'LBL_EMAIL_TEMPLATES' => 'नमूना',
    'LBL_EMAIL_TO' => 'तक',
    'LBL_EMAIL_VIEW' => 'देखें',
    'LBL_EMAIL_VIEW_HEADERS' => 'हेडर प्रदर्शित करें',
    'LBL_EMAIL_VIEW_RAW' => 'कच्चा ईमेल प्रदर्शित करें',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'POP3 के साथ उपयोग किए जाने पर यह सुविधा असमर्थित है.',
    'LBL_DEFAULT_LINK_TEXT' => 'डिफ़ॉल्ट लिंक पाठ.',
    'LBL_EMAIL_YES' => 'हाँ',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'परीक्षण ईमेल भेजें',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'परीक्षण ईमेल भेजा गया',
    'LBL_EMAIL_MESSAGE_NO' => 'संदेश नं.',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'आयात पारित',
    'LBL_EMAIL_IMPORT_FAIL' => 'आयात विफल हुआ क्योंकि संदेश पहले से ही आयातित है या सर्वर से हटा दिया गया है',

    'LBL_LINK_NONE' => 'कोई नहीं',
    'LBL_LINK_ALL' => 'सब',
    'LBL_LINK_RECORDS' => 'अभिलेख',
    'LBL_LINK_SELECT' => 'चयन',
    'LBL_LINK_ACTIONS' => 'कार्रवाई',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'पुष्टि करें',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'क्या आप इस #मॉड्यूल# को बंद करना चाहते हैं?',
    'LBL_INVALID_FILE_EXTENSION' => 'अमान्य फ़ाइल एक्सटेंशन',

    'ERR_AJAX_LOAD' => 'एक त्रुटि हुई:',
    'ERR_AJAX_LOAD_FAILURE' => 'आपके अनुरोध को संसाधित करते समय कोई त्रुटि हुई, कृपया बाद में पुनः प्रयास करें.',
    'ERR_AJAX_LOAD_FOOTER' => 'यदि यह त्रुटि बनी रहती है, तो कृपया अपने व्यवस्थापक से इस मॉड्यूल के लिए Ajax अक्षम करने को कहें',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'दशमलव विभाजक में हज़ारों विभाजक के समान वर्ण का उपयोग नहीं किया जा सकता।\\n\\n कृपया मान बदलें।',
    'ERR_DELETE_RECORD' => 'संपर्क को हटाने के लिए रिकॉर्ड संख्या निर्दिष्ट की जानी चाहिए.',
    'ERR_EXPORT_DISABLED' => 'निर्यात अक्षम.',
    'ERR_EXPORT_TYPE' => 'निर्यात करते समय त्रुटि ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'एक वैध ई - मेल पता।',
    'ERR_INVALID_FILE_REFERENCE' => 'अमान्य फ़ाइल संदर्भ',
    'ERR_NO_HEADER_ID' => 'यह सुविधा इस थीम में उपलब्ध नहीं है.',
    'ERR_NOT_ADMIN' => 'प्रशासन तक अनाधिकृत पहुंच.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'आप इस पृष्ठ को देखने के लिए अधिकृत नहीं हैं। कृपया अपने सिस्टम व्यवस्थापक से संपर्क करें।',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'आप इस पृष्ठ को देखने के लिए अधिकृत नहीं हैं। होम पेज पर पुनः निर्देशित किया जा रहा है...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'अनुपलब्ध आवश्यक फ़ील्ड:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'अमान्य आवश्यक फ़ील्ड:',
    'ERR_INVALID_VALUE' => 'अमान्य मान:',
    'ERR_NO_SUCH_FILE' => 'फ़ाइल सिस्टम पर मौजूद नहीं है',
    'ERR_NO_SINGLE_QUOTE' => 'के लिए एकल उद्धरण चिह्न का उपयोग नहीं कर सकते ',
    'ERR_NOTHING_SELECTED' => 'कृपया आगे बढ़ने से पहले चयन करें।',
    'ERR_SELF_REPORTING' => 'उपयोगकर्ता स्वयं को रिपोर्ट नहीं कर सकता।',
    'ERR_SQS_NO_MATCH_FIELD' => 'क्षेत्र के लिए कोई मिलान नहीं: ',
    'ERR_SQS_NO_MATCH' => 'कोई मेल नहीं',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'कृपया मेटा-डेटा परिभाषा के लिए डिस्प्लेपैरामीटर विशेषता में \'कुंजी\' सूचकांक निर्दिष्ट करें',
    'ERR_EXISTING_PORTAL_USERNAME' => 'त्रुटि: पोर्टल नाम पहले से ही किसी अन्य संपर्क को असाइन किया गया है।',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'फ़ील्ड मान परिशुद्धता मान के साथ संगत नहीं है',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'बाह्य खाते में सहेजने का प्रयास करते समय एक त्रुटि उत्पन्न हुई.',
    'ERR_NO_DB' => 'डेटाबेस से कनेक्ट नहीं हो सका। कृपया विवरण के लिए suitecrm.log देखें (0)।',
    'ERR_DB_FAIL' => 'डेटाबेस विफलता। कृपया विवरण के लिए suitecrm.log देखें।',
    'ERR_DB_VERSION' => 'SuiteCRM {0} फ़ाइलों का उपयोग केवल SuiteCRM {1} डेटाबेस के साथ किया जा सकता है।',

    'LBL_ACCOUNT' => 'लेखा',
    'LBL_ACCOUNTS' => 'खाता',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'गतिविधियाँ',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'एच',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'सारांश देखें',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'सारांश देखें',
    'LBL_ADD_BUTTON' => 'जोड़ें',
    'LBL_ADD_DOCUMENT' => 'दस्तावेज़ जोड़ें',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'एल',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'लक्ष्य सूची में जोड़ें',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'लक्ष्य सूची में संपर्क जोड़ें',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'बंद करें',
    'LBL_ADDITIONAL_DETAILS' => 'अतिरिक्त विवरण',
    'LBL_ADMIN' => 'व्यवस्थापक',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'आर्काइव',
    'LBL_ASSIGNED_TO_USER' => 'उपयोगकर्ता को सौंपा गया',
    'LBL_ASSIGNED_TO' => 'को सौंपा गया:',
    'LBL_BACK' => 'वापस',
    'LBL_BILLING_ADDRESS' => 'बिल भेजने का पता',
    'LBL_QUICK_CREATE' => 'बनाएँ ',
    'LBL_BROWSER_TITLE' => 'सूइटसीआरएम - ओपन सोर्स सीआरएम',
    'LBL_BUGS' => 'Galatiya',
    'LBL_BY' => 'द्वारा',
    'LBL_CALLS' => 'कॉल',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'कतारबद्ध अभियान ईमेल भेजें',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'कतार में मौजूद ईमेल का अगला बैच भेजें',
    'LBL_SENT_NEXT_BATCH' => 'बैच सफलतापूर्वक भेजा गया',
    'LBL_SUBMIT_BUTTON_LABEL' => 'जमा करें',
    'LBL_CASE' => 'मामला',
    'LBL_CASES' => 'मांमले ',
    'LBL_CHANGE_PASSWORD' => 'पासवर्ड का परिवर्तित करें',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'चार्ट्स',
    'LBL_QUICK_CHARTS' => 'त्वरित चार्ट',
    'LBL_QUICK_HISTORY' => 'समयरेखा',
    'LBL_CHECKALL' => 'सभी की जाँच करें',
    'LBL_CITY' => 'शहर',
    'LBL_CLEAR_BUTTON_LABEL' => 'साफ़ करें',
    'LBL_CLEAR_BUTTON_TITLE' => 'साफ़ करें',
    'LBL_CLEARALL' => 'सब हटा दें',
    'LBL_CLOSE_BUTTON_TITLE' => 'बंद',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'बंद करें और नया बनाएं',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'बंद करें और नया बनाएं',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'सी',
    'LBL_OPEN_ITEMS' => 'खुले आइटम',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'एल',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'रिपोर्ट बग',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'ईमेल लिखें',
    'LBL_SEARCH_DROPDOWN_YES' => 'हाँ',
    'LBL_SEARCH_DROPDOWN_NO' => 'नहीं',
    'LBL_CONTACT_LIST' => 'संपर्क सूची',
    'LBL_CONTACT' => 'संपर्क करें',
    'LBL_CONTACTS' => 'संपर्क',
    'LBL_CONTRACT' => 'अनुबंध',
    'LBL_CONTRACTS' => 'अनुबंध',
    'LBL_COUNTRY' => 'देश:',
    'LBL_CREATE_BUTTON_LABEL' => 'बनाएं',
    'LBL_CREATED_BY_USER' => 'उपयोगकर्ता द्वारा बनाया गया',
    'LBL_CREATED_BY' => 'के द्वारा बनाई गई',
    'LBL_CREATED_USER' => 'उपयोगकर्ता द्वारा बनाया गया',
    'LBL_CREATED' => 'के द्वारा बनाया गया',
    'LBL_CURRENT_USER_FILTER' => 'मेरे आइटम',
    'LBL_CURRENCY' => 'मुद्रा:',
    'LBL_DOCUMENTS' => 'दस्तावेज',
    'LBL_DATE_ENTERED' => 'बनाया गया दिनांक:',
    'LBL_DATE_MODIFIED' => 'संशोधन दिनांक:',
    'LBL_EDIT_BUTTON' => 'संपादित करें',
    'LBL_DUPLICATE_BUTTON' => 'प्रतिलिपि बनाएं',
    'LBL_DELETE_BUTTON' => 'हटाएं',
    'LBL_DELETE' => 'हटाएं',
    'LBL_DELETED' => 'हटाए गए',
    'LBL_LIMIT' => 'सीमा: ',
    'LBL_DIRECT_REPORTS' => 'प्रत्यक्ष रिपोर्ट',
    'LBL_DONE_BUTTON_LABEL' => 'खत्म',
    'LBL_DONE_BUTTON_TITLE' => 'खत्म',
    'LBL_FAVORITES' => 'पसंदीदा',
    'LBL_VCARD' => 'वीपत्रक',
    'LBL_EMPTY_VCARD' => 'कृपया एक vCard फ़ाइल चुनें',
    'LBL_EMPTY_REQUIRED_VCARD' => 'vCard में इस मॉड्यूल के लिए सभी आवश्यक फ़ील्ड नहीं हैं। कृपया विवरण के लिए suitecrm.log देखें।',
    'LBL_VCARD_ERROR_FILESIZE' => 'अपलोड की गई फ़ाइल HTML फॉर्म में निर्दिष्ट 30000 बाइट्स आकार सीमा से अधिक है।',
    'LBL_VCARD_ERROR_DEFAULT' => 'Vcard फ़ाइल अपलोड करते समय कोई त्रुटि हुई। कृपया विवरण के लिए suitecrm.log देखें।',
    'LBL_IMPORT_VCARD' => 'वीकार्ड आयात करें:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'वीकार्ड आयात करें',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'वीकार्ड आयात करें',
    'LBL_VIEW_BUTTON' => 'देखें',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'पीडीएफ के रूप में ईमेल करें',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'पीडीएफ के रूप में ईमेल करें',
    'LBL_EMAILS' => 'ईमेल',
    'LBL_EMPLOYEES' => 'कर्मचारियों ',
    'LBL_ENTER_DATE' => 'दिनांक दर्ज करें',
    'LBL_EXPORT' => 'निर्यात',
    'LBL_FAVORITES_FILTER' => 'मेरे पसंदीदा',
    'LBL_GO_BUTTON_LABEL' => 'जाना',
    'LBL_HIDE' => 'छुपाएं',
    'LBL_HISTORY' => 'इतिहास',
    'LBL_NEW' => 'नया',
    'LBL_ID' => 'आईडी',
    'LBL_IMPORT' => 'आयात',
    'LBL_IMPORT_STARTED' => 'आयात प्रारंभ: ',
    'LBL_LAST_VIEWED' => 'हाल में देखा गया',
    'LBL_LAST_VIEWED_NO_RESULT' => 'हाल ही में देखा गया कोई आइटम नहीं',
    'LBL_LEADS' => 'नेतृत्व',
    'LBL_LESS' => 'कम',
    'LBL_CAMPAIGN' => 'अभियान:',
    'LBL_CAMPAIGNS' => 'अभीयाँन ',
    'LBL_CAMPAIGNLOG' => 'अभियानलॉग',
    'LBL_CAMPAIGN_CONTACT' => 'अभीयाँन ',
    'LBL_CAMPAIGN_ID' => 'अभियान_आईडी',
    'LBL_CAMPAIGN_NONE' => 'कोई नहीं',
    'LBL_CAMPAIGN_CHARTS' => 'अभियान चार्ट',
    'LBL_EMAIL_MARKETING_CHARTS' => 'ईमेल मार्केटिंग चार्ट',
    'LBL_MESSAGE_QUEUE_TITLE' => 'संदेश कतार',
    'LBL_CAMPAIGN_SEND_STATUS' => 'अभियान भेजने की स्थिति',
    'LBL_CAMPAIGN_SEND_ERROR_THRESHOLD_EXCEEDED' => 'प्रति बैच त्रुटि सीमा (%d) तक पहुँच गया: %s',
    'LBL_CAMPAIGN_SEND_FAILURE_THRESHOLD_EXCEEDED' => 'प्रति बैच विफलता सीमा %d से अधिक हो गई',
    'LBL_EMAIL_MARKETING_SEND_STATUS' => 'ईमेल मार्केटिंग भेजने की स्थिति',
    'LBL_CAMPAIGN_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'अभियान प्रतिक्रिया प्राप्तकर्ता गतिविधि द्वारा',
    'LBL_EMAIL_MARKETING_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'ईमेल मार्केटिंग के प्रति प्राप्तकर्ता की प्रतिक्रिया और उसकी गतिविधि',
    'LBL_LOG_ENTRIES_TARGETED_TITLE' => 'भेजा गया/प्रयास किया गया',
    'LBL_LOG_ENTRIES_SEND_ERROR_TITLE' => 'बाउंस संदेश, अन्य',
    'LBL_LOG_ENTRIES_BOUNCED_TITLE' => 'बाउंस हुए संदेश',
    'LBL_LOG_ENTRIES_INVALID_EMAIL_TITLE' => 'बाउंस हुए संदेश, अमान्य ईमेल',
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'क्लिक-थ्रू लिंक',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'संदेश देखा',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'बाहर जाने का विकल्प चुना',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'लीड बनाया गया',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'नेतृत्व',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'अवसर',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'संपर्क बनाये गये',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'दबा हुआ/अवरुद्ध',
    'LBL_THEME' => 'थीम:',
    'LBL_FOUND_IN_RELEASE' => 'रिलीज में पाया गया',
    'LBL_FIXED_IN_RELEASE' => 'रिलीज में तय',
    'LBL_IN_EVERYWHERE' => 'हर जगह',
    'LBL_LIST_ACCOUNT_NAME' => 'खाता नाम',
    'LBL_LIST_ASSIGNED_USER' => 'उपयोगकर्ता',
    'LBL_LIST_CONTACT_NAME' => 'संपर्क नाम',
    'LBL_LIST_CONTACT_ROLE' => 'संपर्क भूमिका',
    'LBL_LIST_DATE_ENTERED' => 'बनाया गया दिनांक',
    'LBL_LIST_EMAIL' => 'ईमेल',
    'LBL_LIST_NAME' => 'नाम',
    'LBL_LIST_OF' => 'का',
    'LBL_LIST_PHONE' => 'फोन',
    'LBL_LIST_RELATED_TO' => 'संदर्भ के',
    'LBL_LIST_USER_NAME' => 'उपयोगकर्ता नाम',
    'LBL_LISTVIEW_NO_SELECTED' => 'कृपया आगे बढ़ने के लिए कम से कम 1 रिकॉर्ड चुनें.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'कृपया आगे बढ़ने के लिए कम से कम 2 रिकॉर्ड चुनें.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'चयनित रिकॉर्ड',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'चयनित: ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'डेविड',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'लिविंगस्टोन',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'डॉ.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'कोड मंकी एक्स्ट्राऑर्डिनेयर',
    'LBL_COPY' => 'प्रतिलिपि',
    'LBL_CANCEL' => 'रद्द करें',
    'LBL_CONFIRM' => 'पुष्टि करें',
    'LBL_SNOOZE' => 'याद दिलाएं',
    'LBL_SNOOZE_INLINE_CONFIRM' => 'याद दिलाएं? ({{preferences.snooze_alert_timer|enum:snooze_alert_timer_simple}})',
    'LBL_DISMISS' => 'बर्खास्त करें',
    'LBL_DISMISS_INLINE_CONFIRM' => 'बर्खास्त करें?',
    'LBL_DISMISS_ALL_INLINE_CONFIRM' => 'सभी को ख़ारिज करें?',
    'LBL_DISMISS_ALL_DRAFTS_CONFIRM' => 'सभी खारिज करें?',
    'NTC_DISMISS_CONFIRMATION' => 'क्या आप वाकई इस अलर्ट को ख़ारिज करना चाहते हैं?',
    'NTC_DISMISS_ALL_CONFIRMATION' => 'क्या आप वाकई सभी अलर्ट ख़ारिज करना चाहते हैं?',
    'LBL_ALERT_DISMISS_SUCCESS' => 'अलर्ट सफलतापूर्वक खारिज किया गया',
    'LBL_ALERT_DISMISS_ERROR' => 'अलर्ट ख़ारिज करने का प्रयास करते समय त्रुटि हुई',
    'LBL_ALERT_DISMISS_ALL_SUCCESS' => 'अलर्ट सफलतापूर्वक खारिज कर दिए गए',
    'LBL_DISMISS_ALL' => 'सभी को ख़ारिज करें',
    'LBL_DISMISS_SUCCESS' => 'सफलतापूर्वक बर्खास्त',
    'LBL_VERIFY' => 'सत्यापित करें',
    'LBL_RESEND' => 'दोबारा भेजें',
    'LBL_RECORD_DOES_NOT_EXIST' => 'रिकॉर्ड प्राप्त करने में त्रुटि। यह रिकॉर्ड हटाया जा सकता है या आपको इसे देखने की अनुमति नहीं है।',
    'LBL_PROFILE' => 'प्रोफ़ाइल',
    'LBL_PROFILE_EDIT' => 'प्रोफ़ाइल संपादित करें',
    'LBL_MAILMERGE' => 'डाक मिलान',
    'LBL_MASS_UPDATE' => 'बड़े पैमाने पर अद्यतन',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'मास अपडेट ऑपरेशन के लिए कोई फ़ील्ड उपलब्ध नहीं है',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'प्राथमिक ईमेल से ऑप्ट आउट करें',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'प्राथमिक ईमेल चुनें',
    'LBL_MEETINGS' => 'बैठकें',
    'LBL_MEETING_GO_BACK' => 'मीटिंग में वापस जाएँ',
    'LBL_MEMBERS' => 'सदस्य',
    'LBL_MEMBER_OF' => 'के सदस्य',
    'LBL_MODIFIED_BY_USER' => 'उपयोगकर्ता द्वारा संशोधित',
    'LBL_MODIFIED_USER' => 'उपयोगकर्ता द्वारा संशोधित',
    'LBL_MODIFIED' => 'के द्वारा संशोधित',
    'LBL_MODIFIED_NAME' => 'नाम से संशोधित',
    'LBL_MORE' => 'अधिक',
    'LBL_MY_ACCOUNT' => 'मेरा विन्यास',
    'LBL_NAME' => 'नाम',
    'LBL_NEW_BUTTON_KEY' => 'एन',
    'LBL_NEW_BUTTON_LABEL' => 'बनाएँ',
    'LBL_NEW_BUTTON_TITLE' => 'बनाएँ',
    'LBL_EDIT' => 'संपादित करें',
    'LBL_NEXT_BUTTON_LABEL' => 'आगे',
    'LBL_NONE' => '--कोई नहीं--',
    'LBL_NOTES' => 'नोट्स',
    'LBL_OPPORTUNITIES' => 'अवसर',
    'LBL_OPPORTUNITY_NAME' => 'अवसर का नाम',
    'LBL_OPPORTUNITY' => 'अवसर',
    'LBL_OR' => 'या',
    'LBL_PANEL_OVERVIEW' => 'सिंहावलोकन',
    'LBL_PANEL_ASSIGNMENT' => 'अन्य',
    'LBL_PANEL_ADVANCED' => 'अधिक जानकारी',
    'LBL_PARENT_TYPE' => 'मूल प्रकार',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'डाक कोड:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'प्राथमिक पता शहर:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'प्राथमिक पता देश:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'प्राथमिक पता डाक कोड:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'प्राथमिक पता राज्य:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'प्राथमिक पता गली 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'प्राथमिक पता गली 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'प्राथमिक पता गली:',
    'LBL_PRIMARY_ADDRESS' => 'प्राथमिक पता:',

    'LBL_PROSPECTS' => 'संभावनाएँ',
    'LBL_PRODUCTS' => 'उत्पादों',
    'LBL_PROJECT_TASKS' => 'प्रोजेक्ट कार्य ',
    'LBL_PROJECTS' => 'परियोजना ',
    'LBL_QUOTES' => 'उद्धरण',

    'LBL_RELATED' => 'इसके बारे में',
    'LBL_RELATED_RECORDS' => 'संबंधित अभिलेख',
    'LBL_REMOVE' => 'हटाएँ',
    'LBL_REPORTS_TO' => 'को रिपोर्ट करता है',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'आवश्यक फ़ील्ड दर्शाता है',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'खत्म',
    'LBL_FULL_FORM_BUTTON_KEY' => 'एल',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'पूर्ण प्रपत्र',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'पूर्ण प्रपत्र',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'सहेजें और नया बनाएं',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'सहेजें और नया बनाएं',
    'LBL_SAVE_OBJECT' => '{0} सहेजें',
    'LBL_SEARCH_BUTTON_KEY' => 'क्यू',
    'LBL_SEARCH_BUTTON_LABEL' => 'खोजें',
    'LBL_SEARCH_BUTTON_TITLE' => 'खोजें',
    'LBL_FILTER' => 'फ़िल्टर',
    'LBL_CLEAR_FILTER' => 'फ़िल्टर साफ़ करें',
    'LBL_FILTER_MODULES' => 'फ़िल्टर मॉड्यूल',
    'LBL_SEARCH' => 'खोजें',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'अधिक',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'फ़ाइल प्रारूप अमान्य है, केवल छवि फ़ाइल ही अपलोड की जा सकती है.',
    'LBL_SELECT_BUTTON_KEY' => 'टी',
    'LBL_SELECT_BUTTON_LABEL' => 'चयन',
    'LBL_SELECT_BUTTON_TITLE' => 'चयन',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'दस्तावेज़ ब्राउज़ करें',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'दस्तावेज़ ब्राउज़ करें',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'टी',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'संपर्क चुनें',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'संपर्क चुनें',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'रिपोर्ट से चयन करें',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'रिपोर्ट चुनें',
    'LBL_SELECT_USER_BUTTON_KEY' => 'यू',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'उपयोगकर्ता चुने',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'उपयोगकर्ता चुने',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'चयन खाली करें',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'चयन खाली करें',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'चयन खाली करें',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'चयन खाली करें',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'एफ',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'फ़ाइल का चयन करें',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'फ़ाइल का चयन करें',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'स्पष्ट फ़ाइल',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'स्पष्ट फ़ाइल',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'यू',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'उपयोगकर्ता चुने',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'उपयोगकर्ता चुने',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'उपयोगकर्ता साफ़ करें',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'उपयोगकर्ता साफ़ करें',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'ए',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'खाता चुनें',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'खाता चुनें',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'खाता साफ़ करें',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'खाता साफ़ करें',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'एम',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'अभियान चुनें',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'अभियान चुनें',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'अभियान साफ़ करें',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'अभियान साफ़ करें',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'सी',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'संपर्क चुनें',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'संपर्क चुनें',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'संपर्क साफ़ करें',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'संपर्क साफ़ करें',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'जेड',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'टीम का चयन',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'टीम का चयन',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'साफ़ टीम',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'साफ़ टीम',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'इस पृष्ठ को बनाने के लिए उपयोग किए गए संसाधन (प्रश्न, फ़ाइलें)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'सेकंड.',
    'LBL_SERVER_RESPONSE_TIME' => 'सर्वर प्रतिक्रिया समय:',
    'LBL_SERVER_MEMORY_BYTES' => 'बाइट्स',
    'LBL_SERVER_MEMORY_USAGE' => 'सर्वर मेमोरी उपयोग: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'उपयोग: - मॉड्यूल: {0} - क्रिया: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'सर्वर अधिकतम मेमोरी उपयोग: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'शिपिंग पता',
    'LBL_SHOW' => 'प्रदर्शन',
    'LBL_STATE' => 'स्थिति:',
    'LBL_STATUS_UPDATED' => 'इस इवेंट के लिए आपकी स्थिति अपडेट कर दी गई है!',
    'LBL_STATUS' => 'स्थिति:',
    'LBL_STREET' => 'स्ट्रीट',
    'LBL_SUBJECT' => 'विषय',

    'LBL_INBOUNDEMAIL_ID' => 'इनबाउंड ईमेल आईडी',

    'LBL_ALL_SCHEDULERS' => 'सभी अनुसूचीकर्ता',
    'LBL_LEGACY_SCHEDULERS' => 'लेगेसी शेड्यूलर',
    'LBL_SCHEDULERS' => 'समयबद्दक ',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'लेगेसी शेड्यूलर चलाना',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'पुराने शेड्यूलर सफलतापूर्वक चल रहे हैं!',
    'LBL_RUN_SCHEDULERS' => 'रनिंग शेड्यूलर',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'सभी शेड्यूलर सफल नहीं रहे। लॉग देखें।',
    'LBL_PASSED' => 'उत्तीर्ण',
    'LBL_FAILED' => 'असफल',

    'LBL_SCENARIO_SALES' => 'बिक्री',
    'LBL_SCENARIO_MARKETING' => 'विपणन',
    'LBL_SCENARIO_FINANCE' => 'वित्त',
    'LBL_SCENARIO_SERVICE' => 'सेवा',
    'LBL_SCENARIO_PROJECT' => 'परियोजना प्रबंधन',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'यह परिदृश्य बिक्री वस्तुओं के प्रबंधन को सुविधाजनक बनाता है',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'यह परिदृश्य विपणन वस्तुओं के प्रबंधन को सुविधाजनक बनाता है',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'यह परिदृश्य वित्त से संबंधित वस्तुओं के प्रबंधन को सुविधाजनक बनाता है',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'यह परिदृश्य सेवा से संबंधित वस्तुओं के प्रबंधन को सुविधाजनक बनाता है',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'यह परिदृश्य परियोजना से संबंधित वस्तुओं के प्रबंधन को सुविधाजनक बनाता है',

    'LBL_SYNC' => 'साथ-साथ करना ',
    'LBL_TABGROUP_ALL' => 'सब',
    'LBL_TABGROUP_ACTIVITIES' => 'गतिविधियाँ',
    'LBL_TABGROUP_COLLABORATION' => 'सहयोग',
    'LBL_TABGROUP_MARKETING' => 'विपणन',
    'LBL_TABGROUP_OTHER' => 'अन्य',
    'LBL_TABGROUP_SALES' => 'बिक्री',
    'LBL_TABGROUP_SUPPORT' => 'सहायता',
    'LBL_TASKS' => 'कार्य',
    'LBL_THOUSANDS_SYMBOL' => 'K',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'ईमेल संग्रहित करें',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'ईमेल संग्रहित करें',
    'LBL_TOO_MANY_ADDRESSES' => 'आपने बहुत अधिक ईमेल पते चुन लिए हैं।',
    'LBL_NO_ADDRESSES_SELECTED' => 'कृपया भेजने के लिए पता चुनें।',
    'LBL_NOT_ALL_SENT' => 'सभी ईमेल नहीं भेजे गए। अधिक जानकारी के लिए लॉग देखें।',
    'LBL_NOT_VALID_TARGETS' => 'भेजने के लिए कोई लक्ष्य मान्य नहीं है।',
    'LBL_ALL_EMAILS_SENT' => 'सभी परीक्षण ईमेल सफलतापूर्वक भेज दिए गए',
    'LBL_UNDELETE_BUTTON_LABEL' => 'हटाना रद्द',
    'LBL_UNDELETE_BUTTON_TITLE' => 'हटाना रद्द',
    'LBL_UNDELETE_BUTTON' => 'हटाना रद्द',
    'LBL_UNDELETE' => 'हटाना रद्द',
    'LBL_UNSYNC' => 'अनसिंक',
    'LBL_UPDATE' => 'अद्यतन',
    'LBL_USER_LIST' => 'उपयोगकर्ता सूची',
    'LBL_USERS' => 'उपयोगकर्ताओं',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'मौजूदा ईमेल प्रविष्टि की जाँच की जा रही है...',
    'LBL_VERIFY_PORTAL_NAME' => 'मौजूदा पोर्टल नाम की जाँच की जा रही है...',
    'LBL_VIEW_IMAGE' => 'देखें',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'पोर्टल उपयोगकर्ता बनाने में विफल',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'पोर्टल उपयोगकर्ता बनाया गया',

    'LNK_ABOUT' => 'के बारे में',
    'LNK_ADVANCED_FILTER' => 'आधुनिक फ़िल्टर ',
    'LNK_BASIC_FILTER' => 'त्वरित फ़िल्टर ',
    'LBL_ADVANCED_SEARCH' => 'आधुनिक फ़िल्टर ',
    'LBL_QUICK_FILTER' => 'त्वरित फ़िल्टर',
    'LBL_BASIC_FILTER' => 'बेसिक फ़िल्टर',
    'LBL_QUICK' => 'त्वरित',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'सभी दिखाएँ',
    'LNK_CLOSE' => 'बंद',
    'LBL_MODIFY_CURRENT_FILTER' => 'वर्तमान फ़िल्टर संशोधित करें',
    'LNK_SAVED_VIEWS' => 'लेआउट विकल्प',
    'LNK_DELETE' => 'हटाएं',
    'LNK_EDIT' => 'संपादित करें',
    'LNK_GET_LATEST' => 'नवीनतम लें',
    'LNK_GET_LATEST_TOOLTIP' => 'नवीनतम संस्करण से बदलें',
    'LNK_HELP' => 'सहायता',
    'LNK_CREATE' => 'बनाएँ',
    'LNK_LIST_END' => 'अंत',
    'LNK_LIST_NEXT' => 'आगे',
    'LNK_LIST_PREVIOUS' => 'पिछला',
    'LNK_LIST_RETURN' => 'सूची पर लौटें',
    'LNK_LIST_START' => 'प्रारंभ करें',
    'LNK_LOAD_SIGNED' => 'साइन इन करें',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'हस्ताक्षरित दस्तावेज़ से बदलें',
    'LNK_PRINT' => 'छापें',
    'LNK_BACKTOTOP' => 'ऊपर से वापस',
    'LNK_REMOVE' => 'हटाएँ',
    'LNK_RESUME' => 'रिज्यूम',
    'LNK_VIEW_CHANGE_LOG' => 'परिवर्तन लॉग देखें',
    'LBL_CHANGE_LOG' => 'लॉग बदलें',

    'NTC_CLICK_BACK' => 'कृपया ब्राउज़र बैक बटन पर क्लिक करें और त्रुटि ठीक करें।',
    'NTC_DATE_FORMAT' => '(वर्ष-माह-दिन)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'क्या आप वाकई चयनित रिकॉर्ड हटाना चाहते हैं?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'क्या कतार में मौजूद कैंपेन ईमेल का अगला बैच भेजना है?',
    'NTC_SNOOZE_CONFIRMATION' => 'क्या आप वाकई स्नूज़ करना चाहते हैं?',
    'NTC_TEMPLATE_IS_USED' => 'टेम्पलेट का उपयोग कम से कम एक ईमेल मार्केटिंग रिकॉर्ड में किया गया है। क्या आप वाकई इसे हटाना चाहते हैं?',
    'NTC_TEMPLATES_IS_USED' => 'ईमेल मार्केटिंग रिकॉर्ड में निम्नलिखित टेम्प्लेट का उपयोग किया जाता है। क्या आप वाकई उन्हें हटाना चाहते हैं?' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'क्या आप वाकई इस रिकॉर्ड को हटाना चाहते हैं?',
    'NTC_ABORT_CONFIRMATION' => 'क्या आप वाकई गर्भपात कराना चाहती हैं?',
    'LBL_EMAIL_MARKETING_NOT_SENT' => 'ईमेल मार्केटिंग की स्थिति \'भेजा नहीं गया\' है, इसलिए इसे पुनर्निर्धारित नहीं किया जा सकता',
    'NTC_RESUME_CONFIRMATION' => 'पुनः शुरू करने पर असफल प्राप्तकर्ताओं को फिर से कतार में डाल दिया जाएगा और भेजना जारी रहेगा।',
    'LBL_EMAIL_MARKETING_NOT_PAUSED' => 'ईमेल मार्केटिंग की स्थिति रुकी हुई नहीं है, इसलिए इसे दोबारा शुरू नहीं किया जा सकता',
    'LBL_CAMPAIGN_PAUSED_THRESHOLD' => 'इस अभियान को रोक दिया गया है —',
    'LBL_CAMPAIGN_PAUSED_DYNAMIC_LABEL' => '{{ fields.email-marketing-pause-reason.value }}',
    'NTC_SCHEDULE_CONFIRMATION' => "निर्धारित होने पर, निर्धारित तिथि आने पर भेजने की प्रक्रिया शुरू हो जाएगी।",
    'NTC_DELETE_TEST_ENTRIES' => 'शेड्यूलिंग से टेस्ट प्रविष्टियाँ हटा दी जाएंगी।',
    'NTC_DELETE_TEST_ENTRIES_CONFIRMATION' => 'क्या आप वाकई टेस्ट एंट्रीज़ को डिलीट करना चाहते हैं?',
    'NTC_PROCEED' => 'क्या तुम कार्यवाही को जारी रखना चाहते हैं?',
    'NTC_UNSCHEDULE_CONFIRMATION' => 'शेड्यूल रद्द करने पर स्थिति "ड्राफ्ट" पर सेट हो जाएगी।',
    'NTC_UNSCHEDULE_CONFIRMATION_OTHER' => 'पुनर्निर्धारित किए जाने तक भेजने की प्रक्रिया शुरू नहीं होगी।',
    'NTC_DELETE_CONFIRMATION_NUM' => 'क्या आप वाकई हटाना चाहते हैं ',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'क्या आप वाकई अपडेट करना चाहते हैं ',
    'NTC_DELETE_SELECTED_RECORDS' => ' चयनित रिकॉर्ड(रिकॉर्ड)?',
    'NTC_LOGIN_MESSAGE' => 'कृपया अपना उपयोगकर्तानाम और पासवर्ड दें।',
    'NTC_NO_ITEMS_DISPLAY' => 'कोई नहीं',
    'NTC_REMOVE_CONFIRMATION' => 'क्या आप वाकई इस संबंध को हटाना चाहते हैं? केवल संबंध ही हटाया जाएगा। रिकॉर्ड नहीं हटाया जाएगा।',
    'NTC_REQUIRED' => 'आवश्यक फ़ील्ड दर्शाता है',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'स्वागत है',
    'NTC_YEAR_FORMAT' => '(yyyy)',
    'WARN_UNSAVED_CHANGES' => 'आप इस रिकॉर्ड में किए गए किसी भी बदलाव को सहेजे बिना इसे छोड़ने वाले हैं। क्या आप वाकई इस रिकॉर्ड से दूर जाना चाहते हैं?',
    'ERROR_NO_RECORD' => 'रिकॉर्ड प्राप्त करने में त्रुटि। यह रिकॉर्ड हटाया जा सकता है या आपको इसे देखने की अनुमति नहीं है।',
    'LBL_TEMPLATE_CONFIRMATION' => 'क्या आप नया ईमेल टेम्पलेट लागू करना चाहते हैं? (इससे आपके मौजूदा ईमेल के मुख्य भाग और विषय फ़ील्ड ओवरराइड हो जाएंगे)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>चेतावनी:</b> आपका ब्राउज़र संस्करण अब समर्थित नहीं है या आप असमर्थित ब्राउज़र का उपयोग कर रहे हैं।<p></p>निम्न ब्राउज़र संस्करण अनुशंसित हैं:<p></p><ul><li>इंटरनेट एक्सप्लोरर 10 (संगतता दृश्य समर्थित नहीं है)<li>फ़ायरफ़ॉक्स 32.0<li>सफ़ारी 5.1<li>क्रोम 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>चेतावनी:</b> आपका ब्राउज़र IE संगतता दृश्य में है जो समर्थित नहीं है।',
    'ERROR_TYPE_NOT_VALID' => 'त्रुटि. यह प्रकार मान्य नहीं है.',
    'ERROR_NO_BEAN' => 'बीन प्राप्त करने में असफल.',
    'LBL_DUP_MERGE' => 'डुप्लिकेट खोजें',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'सदस्यताएँ प्रबंधित करें',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'इसके लिए सदस्यता प्रबंधित करें ',
    // Ajax status strings
    'LBL_LOADING' => 'लोड हो रहा है...',
    'LBL_SEARCHING' => 'खोजा जा रहा है...',
    'LBL_SAVING_LAYOUT' => 'लेआउट सहेजा जा रहा है...',
    'LBL_SAVED_LAYOUT' => 'लेआउट सहेज लिया गया है.',
    'LBL_SAVED' => 'सहेजा गया',
    'LBL_SAVING' => 'सुरक्षित कर रहा है',
    'LBL_DISPLAY_COLUMNS' => 'कॉलम प्रदर्शित करें',
    'LBL_HIDE_COLUMNS' => 'स्तंभ छुपाएँ',
    'LBL_COLUMNS' => 'स्तंभ',
    'LBL_SEARCH_CRITERIA' => 'खोज मानदंड',
    'LBL_SAVED_VIEWS' => 'सहेजे गए दृश्य',
    'LBL_PROCESSING_REQUEST' => 'संसाधित हो रहा है...',
    'LBL_REQUEST_PROCESSED' => 'खत्म',
    'LBL_AJAX_FAILURE' => 'अजाक्स विफलता',
    'LBL_MERGE_DUPLICATES' => 'मर्ज करें',
    'LBL_SAVED_FILTER_SHORTCUT' => 'मेरे फ़िल्टर',
    'LBL_SEARCH_POPULATE_ONLY' => 'ऊपर दिए गए खोज फ़ॉर्म का उपयोग करके खोज करें',
    'LBL_DETAILVIEW' => 'विस्तार से देखें',
    'LBL_LISTVIEW' => 'लिस्ट व्यू',
    'LBL_EDITVIEW' => 'दृश्य संपादित करें',
    'LBL_BILLING_STREET' => 'सड़कः',
    'LBL_SHIPPING_STREET' => 'सड़कः',
    'LBL_SEARCHFORM' => 'खोज फ़ॉर्म',
    'LBL_SAVED_SEARCH_ERROR' => 'कृपया इस दृश्य के लिए एक नाम प्रदान करें.',
    'LBL_DISPLAY_LOG' => 'लॉग प्रदर्शित करें',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'प्रणाली',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'सेशन खत्म',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'आपका सत्र 2 मिनट में समाप्त होने वाला है। कृपया अपना कार्य सुरक्षित करें।',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'आपका सत्र समाप्त हो गया है।',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nकार्यसूची: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'मुलाकात',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'कॉल',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'समय: ',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'स्थानः ',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'विवरण: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'स्थिति: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'संदर्भ के: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nइस कॉल को देखने के लिए ओके पर क्लिक करें या इस संदेश को हटाने के लिए कैंसिल पर क्लिक करें।",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nइस मीटिंग को देखने के लिए ओके पर क्लिक करें या इस संदेश को हटाने के लिए कैंसिल पर क्लिक करें।",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'घटना',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'इवेंट सेट नहीं है.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'स्थान निर्धारित नहीं है.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'आरंभ तिथि निर्धारित नहीं है.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'कोई परिणाम नहीं मिला।',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'कोई परिणाम नहीं मिला... शायद अपने खोज मानदंड बदलें और पुनः प्रयास करें?',
    'MSG_LIST_VIEW_NO_RESULTS' => '<item1> के लिए कोई परिणाम नहीं मिला',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => '<item1> को नए <item2> के रूप में बनाएँ',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'या अपना खोज मानदंड बदलें',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'आपके पास वर्तमान में कोई रिकॉर्ड सहेजा नहीं गया है। <item2> या <item3> अभी एक।',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'मेरे पसंदीदा मे जोड़ें',
    'LBL_CREATE_CONTACT' => 'नया कोन्टैक्ट बनाएँ',
    'LBL_CREATE_CASE' => 'केस बनाएं',
    'LBL_CREATE_NOTE' => 'नोट बनाएँ',
    'LBL_CREATE_OPPORTUNITY' => 'अवसर बनाएँ',
    'LBL_SCHEDULE_CALL' => 'कॉल लॉग करें',
    'LBL_SCHEDULE_MEETING' => 'मीटिंग शेड्यूल करें',
    'LBL_CREATE_TASK' => 'कार्य बनाएँ',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'फॉर्म जनरेट करें',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'वेब फ़ॉर्म सहेजें',
    'LBL_AVAILABLE_FIELDS' => 'उपलब्ध फ़ील्ड',
    'LBL_FIRST_FORM_COLUMN' => 'प्रथम फॉर्म कॉलम',
    'LBL_SECOND_FORM_COLUMN' => 'दूसरा फॉर्म कॉलम',
    'LBL_ASSIGNED_TO_REQUIRED' => 'आवश्यक फ़ील्ड गुम है: असाइन किया गया',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'आवश्यक फ़ील्ड गुम है: संबंधित अभियान',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'वेब फॉर्म बनाने के लिए ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'इस फॉर्म को सबमिट करने से ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'सभी फ़ील्ड जोड़ें',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'सभी फ़ील्ड रीसेट करें',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'सभी फ़ील्ड हटाएं',
    'LBL_NEXT_BTN' => 'आगे',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'केवल निम्नलिखित समर्थित छवि प्रकार अनुलग्नक एम्बेड किए जा सकते हैं: JPG, PNG.',
    'LBL_TRAINING' => 'सामुदायिक मंच',
    'ERR_MSSQL_DB_CONTEXT' => 'डेटाबेस संदर्भ को परिवर्तित किया गया',
    'ERR_MSSQL_WARNING' => 'चेतावनी:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'त्रुटि: फ़ाइल [[फ़ाइल]] गुम है। बनाने में असमर्थ क्योंकि कोई संगत HTML फ़ाइल नहीं मिली।',
    'ERR_CANNOT_FIND_MODULE' => 'त्रुटि: मॉड्यूल [मॉड्यूल] मौजूद नहीं है.',
    'LBL_ALT_ADDRESS' => 'अन्य पता:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'त्रुटि: डिस्प्लेपैरामीटर सरणी में \'कुंजी\' और \'कॉपी\' तत्वों के लिए तर्कों की संख्या असमान है।',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'सामान्य',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'फ़िल्टर',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'केवल मेरे आइटम',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'शीर्षक',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'पंक्तियाँ प्रदर्शित करें',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'आप अपने व्यवस्थापक द्वारा निर्धारित सूइटसीआरएम Dashlets की अधिकतम संख्या तक पहुँच गए हैं। कृपया अधिक जोड़ने के लिए सूइटसीआरएम डैशलेट निकालें।',
    'LBL_ADDING_DASHLET' => 'सुइटसीआरएम डैशलेट जोड़ा जा रहा है...',
    'LBL_ADDED_DASHLET' => 'सुइटसीआरएम डैशलेट जोड़ा गया',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'क्या आप वाकई इस सुइटसीआरएम डैशलेट को हटाना चाहते हैं?',
    'LBL_REMOVING_DASHLET' => 'सुइटसीआरएम डैशलेट हटाया जा रहा है...',
    'LBL_REMOVED_DASHLET' => 'सुइटसीआरएम डैशलेट हटाया गया',
    'LBL_MAX_DASHLET_COLUMNS' => "अधिकतम % कॉलम प्रदर्शित किए जा सकते हैं।",
    'LBL_RETRIEVING_XML_DATA' => "XML डेटा प्राप्त करने में समस्या आ रही थी:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'पृष्ठ लोड हो रहा है, कृपया प्रतीक्षा करें...',

    'LBL_RELOAD_PAGE' => 'कृपया इस SuiteCRM डैशलेट का उपयोग करने के लिए <a href="javascript: window.location.reload()">विंडो को पुनः लोड करें</a>।',
    'LBL_ADD_DASHLETS' => 'डैशलेट्स जोड़ें',
    'LBL_CLOSE_DASHLETS' => 'बंद',
    'LBL_OPTIONS' => 'विकल्प',
    'LBL_1_COLUMN' => '1 स्तंभ',
    'LBL_2_COLUMN' => '2 स्तंभ',
    'LBL_3_COLUMN' => '3 स्तंभ',
    'LBL_PAGE_NAME' => 'पेज का नाम',

    'LBL_SEARCH_RESULTS' => 'खोज के परिणाम',
    'LBL_SEARCH_MODULES' => 'मॉड्यूल',
    'LBL_SEARCH_TOOLS' => 'उपकरण',
    'LBL_SEARCH_HELP_TITLE' => 'युक्तियां खोजें',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'चित्र उपलब्द नहीं है',

    'LBL_MODULE' => 'मोड्यूल',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'बाएँ से पता कॉपी करें:',
    'LBL_SAVE_AND_CONTINUE' => 'सहेजें और जारी रखें',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>मल्टीसिलेक्ट नियंत्रण</strong></p><ul><li>एक विशेषता का चयन करने के लिए मानों पर क्लिक करें।</li><li>एकाधिक चयन करने &nbsp;के लिए Ctrl-क्लिक&nbsp; करें। मैक उपयोगकर्ता CMD-क्लिक का उपयोग करते हैं।</li><li>दो विशेषताओं&nbsp; के बीच सभी मानों का चयन करने के लिए, पहले मान पर क्लिक करें&nbsp; और फिर अंतिम मान पर Shift-क्लिक करें।</li></ul><p><strong>उन्नत खोज और लेआउट विकल्प</strong><br><br><b>सहेजे गए खोज और लेआउट</b> विकल्प का उपयोग करके, आप भविष्य में वांछित खोज परिणाम जल्दी से प्राप्त करने के लिए खोज मापदंडों और/या एक कस्टम सूची दृश्य लेआउट का एक सेट सहेज सकते हैं। आप असीमित संख्या में कस्टम खोज और लेआउट सहेज सकते हैं। सभी सहेजी गई खोजें सहेजी गई खोजों की सूची में नाम से दिखाई देती हैं, जिसमें अंतिम लोड की गई सहेजी गई खोज सूची के शीर्ष पर दिखाई देती है।<br><br>सूची दृश्य लेआउट को अनुकूलित करने के लिए, खोज परिणामों में प्रदर्शित करने के लिए कौन से फ़ील्ड चुनने के लिए कॉलम छिपाएँ और कॉलम प्रदर्शित करें बॉक्स का उपयोग करें। उदाहरण के लिए, आप खोज परिणामों में रिकॉर्ड नाम, और असाइन किए गए उपयोगकर्ता, और असाइन की गई टीम जैसे विवरण देख या छिपा सकते हैं। सूची दृश्य में एक कॉलम जोड़ने के लिए, कॉलम छिपाएँ सूची से फ़ील्ड का चयन करें और इसे डिस्प्ले कॉलम सूची में ले जाने के लिए बाएँ तीर का उपयोग करें। सूची दृश्य से किसी स्तंभ को हटाने के लिए, उसे प्रदर्शन स्तंभ सूची से चुनें तथा उसे स्तंभ छिपाएँ सूची में ले जाने के लिए दाएँ तीर का उपयोग करें।<br><br>यदि आप लेआउट सेटिंग सहेजते हैं, तो आप कस्टम लेआउट में खोज परिणाम देखने के लिए उन्हें किसी भी समय लोड कर सकेंगे।<br><br>किसी खोज और/या लेआउट को सहेजने और अद्यतन करने के लिए:<ol><li><b>इस खोज को इस रूप में सहेजें</b> फ़ील्ड में खोज परिणामों के लिए कोई नाम दर्ज करें तथा <b>सहेजें</b> पर क्लिक करें। नाम अब <b>साफ़ करें</b> बटन के समीप सहेजी गई खोजों की सूची में प्रदर्शित होता है।</li><li>किसी सहेजी गई खोज को देखने के लिए, उसे सहेजी गई खोजों की सूची से चुनें। खोज परिणाम सूची दृश्य में प्रदर्शित किए जाते हैं।</li><li>किसी सहेजी गई खोज के गुणों को अपडेट करने के लिए, सूची से सहेजी गई खोज का चयन करें, उन्नत खोज क्षेत्र में नए खोज मानदंड और/या लेआउट विकल्प दर्ज करें, और <b>वर्तमान खोज संशोधित करें</b> के आगे <b>अपडेट करें</b> पर क्लिक करें।</li><li>किसी सहेजी गई खोज को हटाने के लिए, उसे सहेजी गई खोजों की सूची में चुनें, <b>वर्तमान खोज संशोधित करें</b> के आगे <b>हटाएं</b> पर क्लिक करें, और फिर हटाने की पुष्टि करने के लिए <b>ठीक</b> पर क्लिक करें।</li></ol><p><strong>सुझाव</strong><br><br>वाइल्डकार्ड ऑपरेटर के रूप में % का उपयोग करके आप अपनी खोज को और अधिक व्यापक बना सकते हैं। उदाहरण के लिए, केवल "Apples" के बराबर परिणामों की खोज करने के बजाय आप अपनी खोज को "Apples%" में बदल सकते हैं, जो Apples शब्द से शुरू होने वाले सभी परिणामों से मेल खाएगा, लेकिन इसमें अन्य वर्ण भी हो सकते हैं।</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'त्रुटि: $module मॉड्यूल के लिए $limit की क्वेरी सीमा पहुँच गई।',
    'ERROR_NOTIFY_OVERRIDE' => 'त्रुटि: ResourceObserver->notify() को ओवरराइड करने की आवश्यकता है।',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'त्रुटि: मॉनिटर बनाने में असमर्थ क्योंकि मेटाडेटा फ़ाइल रिक्त है या फ़ाइल मौजूद नहीं है।',
    'ERR_MONITOR_NOT_CONFIGURED' => 'त्रुटि: अनुरोधित नाम के लिए कोई मॉनिटर कॉन्फ़िगर नहीं किया गया है',
    'ERR_UNDEFINED_METRIC' => 'त्रुटि: अपरिभाषित मीट्रिक के लिए मान सेट करने में असमर्थ',
    'ERR_STORE_FILE_MISSING' => 'त्रुटि: स्टोर कार्यान्वयन फ़ाइल ढूँढने में असमर्थ',

    'LBL_MONITOR_ID' => 'मॉनिटर आईडी',
    'LBL_USER_ID' => 'उपयोगकर्ता आइडी',
    'LBL_MODULE_NAME' => 'मोड्यूल का नाम',
    'LBL_ITEM_ID' => 'आइटम आईडी',
    'LBL_ITEM_SUMMARY' => 'आइटम सारांश',
    'LBL_ACTION' => 'कार्य',
    'LBL_SESSION_ID' => 'सत्र आईडी',
    'LBL_BREADCRUMBSTACK_CREATED' => 'ब्रेडक्रंबस्टैक उपयोगकर्ता आईडी {0} के लिए बनाया गया',
    'LBL_VISIBLE' => 'दृश्यमान रिकॉर्ड करें',
    'LBL_DATE_LAST_ACTION' => 'अंतिम कार्रवाई की तिथि',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'पहले नहीं है',
    'MSG_IS_MORE_THAN' => 'से अधिक होता है',
    'MSG_SHOULD_BE' => 'होना चाहिए',
    'MSG_OR_GREATER' => 'या बड़ा',

    'LBL_LIST' => 'सूची',
    'LBL_CREATE_BUG' => 'बग बनाएँ',

    'LBL_OBJECT_IMAGE' => 'वस्तु छवि',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'तारीख़ चुनें',

    'LBL_VALIDATE_RANGE' => 'वैध सीमा के भीतर नहीं है',
    'LBL_CHOOSE_START_AND_END_DATES' => 'कृपया आरंभिक और अंतिम तिथि सीमा दोनों चुनें',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'कृपया आरंभिक और अंतिम दोनों श्रेणी प्रविष्टियाँ चुनें',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'सब',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'त्रुटि: बीन पैरामीटर की सरणी गणना परिणामों की सरणी गणना से मेल नहीं खाती।',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'त्रुटि: मॉड्यूल के लिए मैपिंग प्रविष्टि गुम है।',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'त्रुटि: {0} कनेक्टर के लिए डेटा प्राप्त करने में असमर्थ। सेवा वर्तमान में अप्राप्य हो सकती है या कॉन्फ़िगरेशन सेटिंग अमान्य हो सकती है। कनेक्टर त्रुटि संदेश: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'IIS/FastCGI सैपी का उपयोग कर इष्टतम अनुभव के लिए, fastcgi.logging 0 करने के लिए अपनी php.ini फ़ाइल में सेट करें।',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'नाम',
    'LBL_COLLECTION_PRIMARY' => 'मुख्य',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'आवश्यक फ़ील्ड खाली करें',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'को सौंपना',
    'LBL_DESCRIPTION' => 'विवरण ',

    'LBL_YESTERDAY' => 'कल',
    'LBL_TODAY' => 'आज',
    'LBL_TOMORROW' => 'कल',
    'LBL_NEXT_WEEK' => 'अगले सप्ताह',
    'LBL_NEXT_MONDAY' => 'अगले सोमवार',
    'LBL_NEXT_FRIDAY' => 'अगले शुक्रवार',
    'LBL_TWO_WEEKS' => 'दो सप्ताह',
    'LBL_NEXT_MONTH' => 'अगले महीने',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'अगले महीने का पहला दिन',
    'LBL_THREE_MONTHS' => 'तीन महीने',
    'LBL_SIXMONTHS' => 'छह महीने',
    'LBL_NEXT_YEAR' => 'अगले वर्ष',

    //Datetimecombo fields
    'LBL_HOURS' => 'घंटे',
    'LBL_MINUTES' => 'मिनट',
    'LBL_MERIDIEM' => 'दक्षिण',
    'LBL_DATE' => 'तारीख',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'ऑटो-रिफ्रेश',

    'LBL_DURATION_DAY' => 'दिन',
    'LBL_DURATION_HOUR' => 'घंटा',
    'LBL_DURATION_MINUTE' => 'मिनट',
    'LBL_DURATION_DAYS' => 'दिन',
    'LBL_DURATION_HOURS' => 'अवधि घंटे',
    'LBL_DURATION_MINUTES' => 'अवधि मिनट',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'महीना चुनें',
    'LBL_ENTER_YEAR' => 'वर्ष दर्ज करें',
    'LBL_ENTER_VALID_YEAR' => 'कृपया एक मान्य वर्ष दर्ज करें',

    //File write error label
    'ERR_FILE_WRITE' => 'त्रुटि: फ़ाइल {0} नहीं लिखी जा सकी। कृपया सिस्टम और वेब सर्वर अनुमतियाँ जाँचें।',
    'ERR_FILE_NOT_FOUND' => 'त्रुटि: फ़ाइल {0} लोड नहीं हो सकी। कृपया सिस्टम और वेब सर्वर अनुमतियाँ जाँचें।',

    'LBL_AND' => 'और',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'बाहरी स्रोत पर फ़ाइल करें',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'सुरक्षा',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
"यह एक नमूना आयात फ़ाइल है जो आयात के लिए तैयार फ़ाइल की अपेक्षित सामग्री का एक उदाहरण प्रदान करती है।" "फ़ाइल एक कॉमा-डिलीमिटेड .csv फ़ाइल है, जिसमें फ़ील्ड क्वालिफायर के रूप में डबल-कोट्स का उपयोग किया गया है।" "हेडर पंक्ति फ़ाइल में सबसे ऊपर की पंक्ति है और इसमें फ़ील्ड लेबल होते हैं जैसा कि आप उन्हें एप्लिकेशन में देखेंगे।" "इन लेबल का उपयोग फ़ाइल में मौजूद डेटा को एप्लिकेशन में मौजूद फ़ील्ड से मैप करने के लिए किया जाता है।" "नोट: डेटाबेस नामों का उपयोग हेडर पंक्ति में भी किया जा सकता है। यह तब उपयोगी होता है जब आप आयात करने के लिए डेटा की निर्यात की गई सूची प्रदान करने के लिए phpMyAdmin या किसी अन्य डेटाबेस टूल का उपयोग कर रहे हों।" "कॉलम क्रम महत्वपूर्ण नहीं है क्योंकि आयात प्रक्रिया हेडर पंक्ति के आधार पर डेटा को उपयुक्त फ़ील्ड से मिलाती है।" "इस फ़ाइल को टेम्पलेट के रूप में उपयोग करने के लिए, निम्न कार्य करें:" "1. डेटा की नमूना पंक्तियाँ निकालें" "2. आप अभी जो सहायता पाठ पढ़ रहे हैं उसे निकालें" "3. उचित पंक्तियों और स्तंभों में अपना स्वयं का डेटा इनपुट करें" "4. फ़ाइल को अपने सिस्टम पर किसी ज्ञात स्थान पर सहेजें" "5. एप्लिकेशन में क्रिया मेनू से आयात विकल्प पर क्लिक करें और अपलोड करने के लिए फ़ाइल चुनें"   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'कोई वर्तमान अधिसूचना नहीं',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'अधिसूचनाओं को पढ़ा हुआ चिह्नित करने का प्रयास करते समय त्रुटि हुई',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'मान प्राप्त करने का प्रयास करते समय त्रुटि हुई',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'टेम्प्लेट वैरिएबल को अपडेट करने में विफल',
    'LBL_ALT_SORT_DESC' => 'क्रमबद्ध अवरोही',
    'LBL_ALT_SORT_ASC' => 'क्रमबद्ध आरोही',
    'LBL_ALT_SORT' => 'छाँटें',
    'LBL_ALT_SHOW_OPTIONS' => 'विकल्प दिखाएँ',
    'LBL_ALT_HIDE_OPTIONS' => 'विकल्प छिपाएँ',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'चयनित प्रविष्टि को बाईं ओर की सूची में ले जाएं',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'चयनित प्रविष्टि को दाईं ओर की सूची में ले जाएं',
    'LBL_ALT_MOVE_COLUMN_UP' => 'चयनित प्रविष्टि को प्रदर्शित सूची क्रम में ऊपर ले जाएँ',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'चयनित प्रविष्टि को प्रदर्शित सूची क्रम में नीचे ले जाएँ',
    'LBL_ALT_INFO' => 'जानकारी',
    'MSG_DUPLICATE' => 'आप जो {0} रिकॉर्ड बनाने जा रहे हैं, वह पहले से मौजूद किसी {0} रिकॉर्ड का डुप्लिकेट हो सकता है। समान नाम वाले {1} रिकॉर्ड नीचे सूचीबद्ध हैं।<br>इस नए {0} को बनाना जारी रखने के लिए बनाएँ {1} पर क्लिक करें, या नीचे सूचीबद्ध किसी मौजूदा {0} का चयन करें।',
    'MSG_SHOW_DUPLICATES' => 'आप जो {0} रिकॉर्ड बनाने जा रहे हैं, वह पहले से मौजूद {0} रिकॉर्ड का डुप्लिकेट हो सकता है। समान नाम वाले {1} रिकॉर्ड नीचे सूचीबद्ध हैं। इस नए {0} को बनाना जारी रखने के लिए सहेजें पर क्लिक करें, या {0} बनाए बिना मॉड्यूल पर वापस जाने के लिए रद्द करें पर क्लिक करें।',
    'LBL_EMAIL_TITLE' => 'मेल पता',
    'LBL_EMAIL_OPT_TITLE' => 'ऑप्ट आउट ईमेल पता',
    'LBL_EMAIL_INV_TITLE' => 'अमान्य ईमेल पता',
    'LBL_EMAIL_PRIM_TITLE' => 'प्राथमिक ईमेल पता बनाएं',
    'LBL_SELECT_ALL_TITLE' => 'सभी का चयन करें',
    'LBL_SELECT_THIS_ROW_TITLE' => 'इस पंक्ति का चयन करें',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'त्रुटि: अपलोड करते समय कोई त्रुटि हुई। त्रुटि कोड: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'त्रुटि: अपलोड के दौरान कोई त्रुटि हुई। त्रुटि कोड: {0} - {1}. upload_maxsize {2} है ',
    'UPLOAD_ERROR_HOME_TEXT' => 'त्रुटि: आपके अपलोड के दौरान कोई त्रुटि हुई, कृपया सहायता के लिए किसी व्यवस्थापक से संपर्क करें।',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'अपलोड का आकार ({0} बाइट्स) अनुमत अधिकतम सीमा पार हो गई: {1} बाइट्स',
    'UPLOAD_REQUEST_ERROR' => 'एक त्रुटि हुई है। कृपया अपना पृष्ठ ताज़ा करें और पुनः प्रयास करें।',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'मैं',
    'LBL_EDIT_BUTTON_LABEL' => 'संपादित करें',
    'LBL_EDIT_BUTTON_TITLE' => 'संपादित करें',
    'LBL_DUPLICATE_BUTTON_KEY' => 'यू',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'प्रतिलिपि बनाएं',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'प्रतिलिपि बनाएं',
    'LBL_DISABLE_USER_2FA' => '2FA को अक्षम करें',
    'LBL_DELETE_BUTTON_KEY' => 'दि',
    'LBL_DELETE_BUTTON_LABEL' => 'हटाएं',
    'LBL_DELETE_BUTTON_TITLE' => 'हटाएं',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'थोक कार्रवाई',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'कार्यवाही',
    'LBL_TOO_FEW_SELECTED' => 'चयनित रिकॉर्ड्स की संख्या अमान्य है। आपको कम से कम {min} रिकॉर्ड्स चुनने होंगे।',
    'LBL_TOO_MANY_SELECTED' => 'चयनित रिकॉर्ड्स की संख्या अमान्य है। आपको अधिकतम {max} रिकॉर्ड्स चुनने होंगे।',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'इस कार्रवाई के लिए सभी रिकॉर्ड का चयन करना उपलब्ध नहीं है। कृपया व्यक्तिगत रिकॉर्ड का चयन करें।',
    'LBL_MISSING_HANDLER_DATA' => 'अप्रत्याशित त्रुटि। प्रतिक्रिया से बल्क एक्शन हैंडलर डेटा गुम है',
    'LBL_MISSING_HANDLER' => 'अप्रत्याशित त्रुटि। चयन बल्क कार्रवाई के लिए कोई हैंडलर परिभाषित नहीं है',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'अप्रत्याशित त्रुटि। बल्क एक्शन रूट गुम है',
    'LBL_ACTION_ERROR' => 'कार्रवाई कॉल करते समय अप्रत्याशित त्रुटि',
    'LBL_BULK_ACTION_ERROR' => 'बल्क एक्शन कॉल करते समय अप्रत्याशित त्रुटि',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'रिकॉर्ड सफलतापूर्वक हटा दिया गया',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'क्या आप वाकई चयनित रिकॉर्ड को अपडेट करना चाहते हैं?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'सभी रिकॉर्ड सफलतापूर्वक अपडेट किए गए',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'आंशिक सफलता। कुछ रिकॉर्ड अपडेट नहीं किए गए। कृपया लॉग चेक करें',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'अपडेट करने के लिए कोई फ़ील्ड नहीं',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'अपडेट करने के लिए कोई रिकॉर्ड नहीं',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_ACLS' => 'अपर्याप्त विशेषाधिकार, सहेजने की कार्रवाई की अनुमति नहीं है',
    'LBL_UNEXPECTED_ERROR' => 'अप्रत्याशित त्रुटि. कोई कार्रवाई करने में असमर्थ.',
    'LBL_RECORD_DELETE_SUCCESS' => 'रिकॉर्ड सफलतापूर्वक हटा दिया गया',
    'LBL_RECORD_DELETE_ALL_SUCCESS' => 'रिकॉर्ड सफलतापूर्वक हटा दिए गए',
    'LBL_RECORD_SNOOZE_SUCCESS' => 'अधिसूचना स्नूज़ की गई',
    'LBL_ERROR_SAVING' => 'रिकॉर्ड सहेजते समय त्रुटि हुई',
    'LBL_SAVE_BUTTON_KEY' => 'ए',
    'LBL_SAVE_BUTTON_LABEL' => 'रखना',
    'LBL_NEW_EM_SURVEY' => 'नए सर्वेक्षण ईमेल',
    'LBL_NEW_EM_TRANSACTIONAL' => 'नया लेन-देन ईमेल',
    'LBL_NEW_EM_MARKETING' => 'नए मार्केटिंग ईमेल',
    'LBL_NEW_SURVEY' => 'नया सर्वेक्षण',
    'LBL_WEB_TO_LEAD' => 'नया वेब टू पर्सन फॉर्म',
    'LBL_TYPE' => 'प्रकार',
    'LBL_DATE_START' => 'दिनांक प्रारंभ',
    'LBL_SEND_DATE' => 'तारीख बताएं',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'अनुसूची',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'शेड्यूल न होने के कारण इसे रद्द नहीं किया जा सकता',
    'LBL_SAVE_BUTTON_TITLE' => 'रखना',
    'LBL_SAVE_CONTINUE_LABEL' => 'सहेजें और जारी रखें',
    'LBL_CANCEL_BUTTON_KEY' => 'एल',
    'LBL_CANCEL_BUTTON_LABEL' => 'रद्द करें',
    'LBL_CANCEL_BUTTON_TITLE' => 'रद्द करें',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'खातों के अनुसार वार्षिक राजस्व',
    'PIPELINE_BY_SALES_STAGE' => 'बिक्री चरण द्वारा पाइपलाइन',
    'LEADS_BY_SOURCE' => 'स्रोत के अनुसार लीड',
    'LEADS_BY_STATUS' => 'स्थिति के अनुसार लीड',
    'ACCOUNT_TYPES_PER_MONTH' => 'महीने के अनुसार नए खाते',

    'ERR_CONNECTOR_NOT_ARRAY' => '{0} में कनेक्टर सरणी गलत तरीके से परिभाषित की गई है या रिक्त है और इसका उपयोग नहीं किया जा सका।',
    'ERR_SUHOSIN' => 'अपलोड स्ट्रीम सुहोसिन द्वारा अवरुद्ध है, कृपया &quot;अपलोड&quot; जोड़ें suhosin.executor.include.whitelist पर (अधिक जानकारी के लिएsuitecrm.log देखें)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'सर्वर से ख़राब प्रतिक्रिया',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'उद्धरण',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'विक्रय कीमत',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'मैन्यूअली',
        '5' => 'हर 5 मिनट में',
        '15' => 'हर 15 मिनट में',
        '30' => 'हर 30 मिनट में',
        '60' => 'हर घंटे',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'अनुस्मारक रिक्त या गलत है.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'पॉपअप या ईमेल के लिए अनुस्मारक सेट नहीं किया गया है।',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'अनुस्मारक के लिए कोई आमंत्रित नहीं।',
    'LBL_DELETE_REMINDER_CONFIRM' => 'अनुस्मारक में कोई भी आमंत्रित व्यक्ति शामिल नहीं है, क्या आप अनुस्मारक हटाना चाहते हैं?',
    'LBL_DELETE_REMINDER' => 'अनुस्मारक हटाएँ',
    'LBL_OK' => 'ठीक है',
    'LBL_PROCEED' => 'आगे बढ़ें',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'कॉलम चुनें',
    'LBL_COLUMN_CHOOSER' => 'कॉलम चयनकर्ता',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'परिवर्तन सहेजें',
    'LBL_DISPLAYED' => 'प्रदर्शित',
    'LBL_HIDDEN' => 'छिपा हुआ',
    'ERR_EMPTY_COLUMNS_LIST' => 'कम से कम एक तत्व आवश्यक है',

    'LBL_FILTER_HEADER_TITLE' => 'फ़िल्टर',

    'LBL_CATEGORY' => 'श्रेणी',
    'LBL_LIST_CATEGORY' => 'श्रेणी',
    'ERR_FACTOR_TPL_INVALID' => 'फैक्टर प्रमाणीकरण संदेश अमान्य है, कृपया अपने व्यवस्थापक से संपर्क करें।',
    'LBL_SUBTHEMES' => 'शैली',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'भोर',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'दिन',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'संध्या',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'रात',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'दोपहर',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'ड्राफ्ट की उपेक्षा करें',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'यह कार्रवाई इस ईमेल को हटा देगी, क्या आप जारी रखना चाहते हैं?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'रचना संवाद से बाहर निकलें',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'रचना संवाद छोड़ने से सभी प्रविष्ट जानकारी नष्ट हो जाएगी, क्या आप जारी रखना चाहते हैं?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'एक ईमेल टेम्पलेट लागू करें',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'यह ऑपरेशन ईमेल के मुख्य भाग और विषय फ़ील्ड को ओवरराइड कर देगा, क्या आप जारी रखना चाहते हैं?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'पुष्टिकृत ऑप्ट इन',
    'LBL_OPT_IN_TITLE' => 'में चुनें',
    'LBL_CONFIRM_OPT_IN_DATE' => 'पुष्टि की गई ऑप्ट इन तिथि',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'पुष्टि की गई ऑप्ट इन भेजी गई तिथि',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'पुष्टि की गई ऑप्ट इन विफलता तिथि',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'ऑप्ट इन टोकन की पुष्टि करें',
    'ERR_OPT_IN_TPL_NOT_SET' => 'ऑप्ट इन ईमेल टेम्प्लेट कॉन्फ़िगर नहीं किया गया है। कृपया ईमेल सेटिंग में सेट अप करें।',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'ऑप्ट इन के लिए ईमेल का खाता/संपर्क/लीड/लक्ष्य से संबंधित होना आवश्यक है',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'गैर-वंशानुगत समूह',
    'LBL_PRIMARY_GROUP' => "प्राथमिक समूह",

    // footer
    'LBL_SUITE_TOP' => 'ऊपर से वापस',
    'LBL_SUITE_SUPERCHARGED' => 'सूइटसीआरएम द्वारा सुपरचार्ज किया गया',
    'LBL_SUITE_POWERED_BY' => 'शुगरसीआरएम द्वारा संचालित',
    'LBL_SUITE_DESC1' => 'SuiteCRM को SuiteCRM Ltd. द्वारा लिखा और विकसित किया गया है। यह प्रोग्राम बिना किसी वारंटी के "जैसा है वैसा ही" प्रदान किया जाता है। यह AGPLv3 लाइसेंस के अंतर्गत आता है।',
    'LBL_SUITE_DESC2' => 'यह प्रोग्राम मुफ्त सॉफ्टवेयर है; आप इसे पुनः वितरित कर सकते हैं और/या फ्री सॉफ्टवेयर फाउंडेशन द्वारा प्रकाशित GNU एफ़रो जनरल पब्लिक लाइसेंस संस्करण 3 की शर्तों के अंतर्गत संशोधित कर सकते हैं, जिसमें स्रोत कोड हेडर में दी गई अतिरिक्त अनुमति भी शामिल है।',
    'LBL_SUITE_DESC3' => 'SuiteCRM, SuiteCRM Ltd. का एक ट्रेडमार्क है। अन्य सभी कंपनी और उत्पाद नाम उन संबंधित कंपनियों के ट्रेडमार्क हो सकते हैं जिनसे वे जुड़े हुए हैं।',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'पासवर्ड रीसेट करें',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'पुष्टि ऑप्ट इन ईमेल भेजें',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'केवल खातों/संपर्कों/लीड्स/संभावितों के लिए ऑप्ट इन ईमेल भेजने की पुष्टि करें',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'ईमेल भेजने की पुष्टि करें अक्षम है, ईमेल सेटिंग्स में पुष्टि करें विकल्प को सक्षम करें या अपने व्यवस्थापक से संपर्क करें।',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'ईमेल भेजने की पुष्टि करना संभव नहीं है क्योंकि संपर्क में प्राथमिक ईमेल पता नहीं है',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'ऑप्ट इन ईमेल भेजने की पुष्टि विफल रही',
    'LBL_CONFIRM_EMAIL_SENT' => 'ऑप्ट इन की पुष्टि करें ईमेल सफलतापूर्वक भेजा गया',

    'LBL_SEND_TEST_EMAIL' => 'परीक्षण ईमेल भेजें',
    'LBL_SEND_TEST_EMAIL_DESC' => 'कृपया उन ईमेल पतों/उपयोगकर्ताओं(ओं) और/या लक्षित सूचियों(सूचियाँ) का चयन करें जिन्हें आप संदेश भेजना चाहते हैं।',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'ईमेल सफलतापूर्वक भेज दिया गया',
    'LBL_PROSPECT_LIST_NAME' => 'लक्ष्य सूचियाँ',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'दिखाया',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'छिपा हुआ',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'बंद',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'परिवतर्न को सुरक्षित करें',
    'LBL_COLUMN_SELECTOR_MODAL_TITLE' => 'कॉलम चुनें',

    // Two-Factor Authentication
    'LBL_ENTER_AUTH_APP_2FA_CODE' => 'कृपया अपने प्रमाणीकरण ऐप से सत्यापन कोड दर्ज करें',
    'LBL_ENABLE_2FA_LABEL' => 'दो-कारक प्रमाणीकरण सक्षम करें',
    'LBL_BACKUP_CODES' => 'रिकवरी/बैकअप कोड',
    'LBL_BACKUP_CODES_INFO' => 'बैकअप कोड एक बार इस्तेमाल होने वाले पासकोड होते हैं जिनका उपयोग तब किया जाता है जब आप अपने ऑथेंटिकेटर ऐप के माध्यम से सत्यापन करने में असमर्थ होते हैं।',
    'LBL_BACKUP_CODES_WARN' => ' चेतावनी: ये कोड केवल एक बार ही उत्पन्न होते हैं। कृपया सत्यापन से पहले इन्हें कॉपी कर लें क्योंकि ये दोबारा प्रदर्शित नहीं होंगे।',
    'LBL_PROBLEMS_GENERATING_CODE' => 'कोड जनरेट करने में समस्या आ रही है?',
    'LBL_BACKUP_CODES_FALLBACK_INSTRUCTIONS' => 'बैकअप कोड में से किसी एक का उपयोग करें (उपयोग होने के बाद यह समाप्त हो जाता है)',
    'LBL_OTP_SETUP' => 'अपने मोबाइल या कंप्यूटर पर OTP (वन टाइम पासवर्ड) प्रमाणीकरण का उपयोग करके 2FA (टू-फैक्टर ऑथेंटिकेशन) को सक्षम करें',
    'LBL_QR_CODE_HELP' => "यदि आपने अभी तक ऐसा नहीं किया है, तो कृपया एक प्रमाणीकरण एप्लिकेशन (जैसे FreeOTP या Google Authenticator) डाउनलोड करें। उस एप्लिकेशन का उपयोग करके QR कोड को स्कैन करें।",
    'LBL_USE_SECRET' => "क्या आप क्यूआर कोड स्कैन नहीं कर पा रहे हैं?",
    'LBL_USE_SECRET_DESC' => "यदि आप क्यूआर कोड को स्कैन करने में असमर्थ हैं, तो कृपया नीचे दिए गए गुप्त कोड को अपने प्रमाणीकरण ऐप में मैन्युअल रूप से दर्ज करें।",
    'LBL_HIDE_SECRET' => "TOTP का रहस्य छुपाएँ",
    'LBL_2FA_LOGIN_CANCEL' => 'दो-कारक प्रमाणीकरण रद्द कर दिया गया',

    'LBL_FACTOR_AUTH_DISABLE' => 'दो-कारक प्रमाणीकरण अक्षम कर दिया गया था',
    'LBL_FACTOR_AUTH_SUCCESS' => 'दो-कारक प्रमाणीकरण सफल रहा',
    'LBL_FACTOR_AUTH_FAIL' => "दो-कारक प्रमाणीकरण विफल रहा। पुनः प्रयास करें।",
    'LBL_FACTOR_AUTH_TOO_MANY_ATTEMPTS' => 'बहुत अधिक गलत कोड। बाद में पुनः प्रयास करें।',

    'LBL_VERIFY_2FA' => 'कोड सत्यापित करें',
    'LBL_TWO_FACTOR_AUTH' => 'दो-कारक प्रमाणीकरण',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD' => 'प्रमाणक ऐप',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD_DESCRIPTION' => 'संकेत मिलने पर 2-कारक प्रमाणीकरण कोड जनरेट करने के लिए प्रमाणीकरण ऐप का उपयोग करें',
    'LBL_ENABLE' => 'सक्षम',
    'LBL_ENABLED' => 'सक्रिय',
    'LBL_DISABLE' => 'अक्षम',
    'LBL_GENERATED' => 'जनरेट किया गया',
    'LBL_REGENERATE_CODES' => 'पुनः जेनरेट',
    'LBL_REGENERATED_BACKUP_CODES' => 'बैकअप कोड पुनः उत्पन्न किए गए'

);

$app_list_strings['moduleList']['Library'] = 'लाइब्रेरी';
$app_list_strings['moduleList']['EmailAddresses'] = 'ईमेल पता';
$app_list_strings['project_priority_default'] = 'मध्यम';
$app_list_strings['project_priority_options'] = array(
    'High' => 'ज्यादा',
    'Medium' => 'मध्यम',
    'Low' => 'निम्न',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'अनुमति',
    'contract' => 'अनुबंध',
    'legal_obligation' => 'कानूनी दायित्व',
    'protection_of_interest' => 'हितों की सुरक्षा',
    'public_interest' => 'सार्वजनिक हित',
    'legitimate_interest' => 'वैध हित',
    'withdrawn' => 'वापस लिया गया',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'वेबसाइट',
    'phone' => 'फोन',
    'given_to_user' => 'उपयोगकर्ता को दिया गया',
    'email' => 'ईमेल',
    'third_party' => 'तृतीय पक्ष',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'ज्ञान भंडार';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'आबू धाबी',
    'ADEN' => 'अदन',
    'AFGHANISTAN' => 'अफगानिस्तान',
    'ALBANIA' => 'अल्बानिया',
    'ALGERIA' => 'अल्जीरिया',
    'AMERICAN SAMOA' => 'अमेरिकी समोआ',
    'ANDORRA' => 'एंडोरा',
    'ANGOLA' => 'अंगोला',
    'ANTARCTICA' => 'अंटार्कटिका',
    'ANTIGUA' => 'एंटीगुआ',
    'ARGENTINA' => 'अर्जेंटीना',
    'ARMENIA' => 'आर्मीनिया',
    'ARUBA' => 'अरूबा',
    'AUSTRALIA' => 'ऑस्ट्रेलिया',
    'AUSTRIA' => 'ऑस्ट्रिया',
    'AZERBAIJAN' => 'अज़रबैजान',
    'BAHAMAS' => 'बहामास',
    'BAHRAIN' => 'बहरीन',
    'BANGLADESH' => 'बांग्लादेश',
    'BARBADOS' => 'बारबाडोस',
    'BELARUS' => 'बेलारूस',
    'BELGIUM' => 'बेल्जियम',
    'BELIZE' => 'बेलीज़',
    'BENIN' => 'बेनिन',
    'BERMUDA' => 'बरमूडा',
    'BHUTAN' => 'भूटान',
    'BOLIVIA' => 'बोलीविया',
    'BOSNIA' => 'बोस्निया',
    'BOTSWANA' => 'बोत्सवाना',
    'BOUVET ISLAND' => 'बौवेट द्वीप',
    'BRAZIL' => 'ब्राज़ील',
    'BRITISH ANTARCTICA TERRITORY' => 'ब्रिटिश अंटार्कटिका क्षेत्र',
    'BRITISH INDIAN OCEAN TERRITORY' => 'ब्रिटिश हिंद महासागर क्षेत्र',
    'BRITISH VIRGIN ISLANDS' => 'ब्रिटिश वर्जिन आइसलैण्ड्स',
    'BRITISH WEST INDIES' => 'ब्रिटिश वेस्ट इंडीज',
    'BRUNEI' => 'ब्रुनेई',
    'BULGARIA' => 'बुल्गारिया',
    'BURKINA FASO' => 'बुर्किना फासो',
    'BURUNDI' => 'बुरूंडी',
    'CAMBODIA' => 'कंबोडिया',
    'CAMEROON' => 'कैमरून',
    'CANADA' => 'कनाडा',
    'CANAL ZONE' => 'नहर क्षेत्र',
    'CANARY ISLAND' => 'कैनरी द्वीप',
    'CAPE VERDI ISLANDS' => 'केप वर्डी द्वीप समूह',
    'CAYMAN ISLANDS' => 'केमन द्वीपसमूह',
    'CHAD' => 'चाड',
    'CHANNEL ISLAND UK' => 'चैनल आइलैंड यूके',
    'CHILE' => 'चिली',
    'CHINA' => 'चीन',
    'CHRISTMAS ISLAND' => 'क्रिसमस द्वीप',
    'COCOS (KEELING) ISLAND' => 'कोकोस (कीलिंग) द्वीप',
    'COLOMBIA' => 'कोलंबिया',
    'COMORO ISLANDS' => 'कोमोरो द्वीप समूह',
    'CONGO' => 'कांगो',
    'CONGO KINSHASA' => 'कांगो किंशासा',
    'COOK ISLANDS' => 'कुक आइलैंड्स',
    'COSTA RICA' => 'कोस्टा रिका',
    'CROATIA' => 'क्रोएशिया',
    'CUBA' => 'क्यूबा',
    'CURACAO' => 'कुराकाओ',
    'CYPRUS' => 'साइप्रस',
    'CZECH REPUBLIC' => 'चेक रिपब्लिक',
    'DAHOMEY' => 'दाहोमी',
    'DENMARK' => 'डेनमार्क',
    'DJIBOUTI' => 'ज़िबूटी',
    'DOMINICA' => 'डोमिनिका',
    'DOMINICAN REPUBLIC' => 'डोमिनिकन गणराज्य',
    'DUBAI' => 'दुबई',
    'ECUADOR' => 'इक्वाडोर',
    'EGYPT' => 'मिस्र',
    'EL SALVADOR' => 'उद्धारकर्ता',
    'EQUATORIAL GUINEA' => 'इक्वेटोरियल गिनी',
    'ESTONIA' => 'एस्तोनिया',
    'ETHIOPIA' => 'इथियोपिया',
    'FAEROE ISLANDS' => 'फ़ैरो द्वीप',
    'FALKLAND ISLANDS' => 'फ़ॉकलैंड द्वीप समूह',
    'FIJI' => 'फिजी',
    'FINLAND' => 'फिनलैंड',
    'FRANCE' => 'फ्रांस',
    'FRENCH GUIANA' => 'फ्रेंच गुयाना',
    'FRENCH POLYNESIA' => 'फ़्रेंच पोलिनेशिया',
    'GABON' => 'गैबॉन',
    'GAMBIA' => 'गाम्बिया',
    'GEORGIA' => 'जॉर्जिया',
    'GERMANY' => 'जर्मनी',
    'GHANA' => 'घाना',
    'GIBRALTAR' => 'जिब्राल्टर',
    'GREECE' => 'ग्रीस',
    'GREENLAND' => 'ग्रीनलैंड',
    'GUADELOUPE' => 'गुआडेलूप',
    'GUAM' => 'गुआम',
    'GUATEMALA' => 'ग्वाटेमाला',
    'GUINEA' => 'गिनी',
    'GUYANA' => 'गुयाना',
    'HAITI' => 'हैती',
    'HONDURAS' => 'होंडुरस',
    'HONG KONG' => 'हांगकांग',
    'HUNGARY' => 'हंगरी',
    'ICELAND' => 'आइसलैंड',
    'IFNI' => 'रोशनी',
    'INDIA' => 'भारत',
    'INDONESIA' => 'इंडोनेशिया',
    'IRAN' => 'ईरान',
    'IRAQ' => 'इराक',
    'IRELAND' => 'आयरलैंड',
    'ISRAEL' => 'इसराइल',
    'ITALY' => 'इटली',
    'IVORY COAST' => 'हाथीदांत का किनारा',
    'JAMAICA' => 'जमैका',
    'JAPAN' => 'जापान',
    'JORDAN' => 'जॉर्डन',
    'KAZAKHSTAN' => 'कजाखस्तान',
    'KENYA' => 'केन्या',
    'KOREA' => 'कोरिया',
    'KOREA, SOUTH' => 'दक्षिण कोरिया',
    'KUWAIT' => 'कुवैट',
    'KYRGYZSTAN' => 'किर्गिस्तान',
    'LAOS' => 'लाओस',
    'LATVIA' => 'लातविया',
    'LEBANON' => 'लेबनान',
    'LEEWARD ISLANDS' => 'लीवार्ड द्वीप समूह',
    'LESOTHO' => 'अंग्रेज़ी',
    'LIBYA' => 'लीबिया',
    'LIECHTENSTEIN' => 'लिकटेंस्टाइन',
    'LITHUANIA' => 'लिथुआनिया',
    'LUXEMBOURG' => 'लक्ज़मबर्ग',
    'MACAO' => 'मकाओ',
    'MACEDONIA' => 'मैसेडोनिया',
    'MADAGASCAR' => 'मेडागास्कर',
    'MALAWI' => 'मलावी',
    'MALAYSIA' => 'मलेशिया',
    'MALDIVES' => 'मालदीव',
    'MALI' => 'माली',
    'MALTA' => 'माल्टा',
    'MARTINIQUE' => 'मार्टीनिक',
    'MAURITANIA' => 'मॉरिटानिया',
    'MAURITIUS' => 'मॉरीशस',
    'MELANESIA' => 'मेलानेशिया',
    'MEXICO' => 'मेक्सिको',
    'MOLDOVIA' => 'मोल्डाविया',
    'MONACO' => 'मोनाको',
    'MONGOLIA' => 'मंगोलिया',
    'MOROCCO' => 'मोरक्को',
    'MOZAMBIQUE' => 'मोज़ाम्बिक',
    'MYANAMAR' => 'म्यांमार',
    'NAMIBIA' => 'नामिबिया',
    'NEPAL' => 'नेपाल',
    'NETHERLANDS' => 'नीदरलैंड',
    'NETHERLANDS ANTILLES' => 'नीदरलैंड्स एंटिलीज़',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'नीदरलैंड्स एंटिलीज़ तटस्थ क्षेत्र',
    'NEW CALADONIA' => 'न्यू कैलाडोनिया',
    'NEW HEBRIDES' => 'न्यू हेब्रिड्स',
    'NEW ZEALAND' => 'न्यूज़ीलैंड',
    'NICARAGUA' => 'निकारागुआ',
    'NIGER' => 'नाइजर',
    'NIGERIA' => 'नाइजीरिया',
    'NORFOLK ISLAND' => 'नॉरफ़ॉक द्वीप',
    'NORWAY' => 'नॉर्वे',
    'OMAN' => 'ओमान',
    'OTHER' => 'अन्य',
    'PACIFIC ISLAND' => 'प्रशांत द्वीप',
    'PAKISTAN' => 'पाकिस्तान',
    'PANAMA' => 'पनामा',
    'PAPUA NEW GUINEA' => 'पापुआ न्यू गिनी',
    'PARAGUAY' => 'पैराग्वे',
    'PERU' => 'पेरू',
    'PHILIPPINES' => 'फिलिपींस',
    'POLAND' => 'पोलैंड',
    'PORTUGAL' => 'पुर्तगाल',
    'PORTUGUESE TIMOR' => 'ईस्ट तिमोर',
    'PUERTO RICO' => 'प्यूर्टो रिको',
    'QATAR' => 'कतर',
    'REPUBLIC OF BELARUS' => 'बेलारूस गणराज्य',
    'REPUBLIC OF SOUTH AFRICA' => 'दक्षिण अफ़्रीका गणराज्य',
    'REUNION' => 'रीयूनियन',
    'ROMANIA' => 'रोमानिया',
    'RUSSIA' => 'रूस',
    'RWANDA' => 'रवांडा',
    'RYUKYU ISLANDS' => 'रयुक्यु द्वीप',
    'SABAH' => 'सबा',
    'SAN MARINO' => 'सैन मारिनो',
    'SAUDI ARABIA' => 'सऊदी अरब',
    'SENEGAL' => 'सेनेगल',
    'SERBIA' => 'सर्बिया',
    'SEYCHELLES' => 'सेशल्स',
    'SIERRA LEONE' => 'सेरा लिओन',
    'SINGAPORE' => 'सिंगापुर',
    'SLOVAKIA' => 'स्लोवाकिया',
    'SLOVENIA' => 'स्लोवेनिया',
    'SOMALILIAND' => 'सोमालीलैंड',
    'SOUTH AFRICA' => 'दक्षिण अफ्रीका',
    'SOUTH YEMEN' => 'दक्षिण यमन',
    'SPAIN' => 'स्पेन',
    'SPANISH SAHARA' => 'स्पैनिश सहारा',
    'SRI LANKA' => 'श्रीलंका',
    'ST. KITTS AND NEVIS' => 'सेंट किट्स और नेविस',
    'ST. LUCIA' => 'सेंट लूसिया',
    'SUDAN' => 'सूडान',
    'SURINAM' => 'सूरीनाम',
    'SW AFRICA' => 'दक्षिण पश्चिम अफ्रीका',
    'SWAZILAND' => 'स्वाज़िलैंड',
    'SWEDEN' => 'स्वीडन',
    'SWITZERLAND' => 'स्विट्ज़रलैंड',
    'SYRIA' => 'सीरिया',
    'TAIWAN' => 'ताइवान',
    'TAJIKISTAN' => 'ताजिकिस्तान',
    'TANZANIA' => 'तंजानिया',
    'THAILAND' => 'थाईलैंड',
    'TONGA' => 'टोंगा',
    'TRINIDAD' => 'त्रिनिदाद',
    'TUNISIA' => 'ट्यूनीशिया',
    'TURKEY' => 'टर्की',
    'UGANDA' => 'युगांडा',
    'UKRAINE' => 'यूक्रेन',
    'UNITED ARAB EMIRATES' => 'संयुक्त अरब अमीरात',
    'UNITED KINGDOM' => 'यूनाइटेड किंगडम',
    'URUGUAY' => 'उरुग्वे',
    'US PACIFIC ISLAND' => 'अमेरिकी प्रशांत द्वीप',
    'US VIRGIN ISLANDS' => 'यूएस वर्जिन द्वीप',
    'USA' => 'यूएसए',
    'UZBEKISTAN' => 'उज़्बेकिस्तान',
    'VANUATU' => 'वानुअतु',
    'VATICAN CITY' => 'वेटिकन सिटी',
    'VENEZUELA' => 'वेनेज़ुएला',
    'VIETNAM' => 'वियतनाम',
    'WAKE ISLAND' => 'वेक आइलैंड',
    'WEST INDIES' => 'वेस्ट इंडीज',
    'WESTERN SAHARA' => 'पश्चिमी सहारा',
    'YEMEN' => 'यमन',
    'ZAIRE' => 'ज़ैरे',
    'ZAMBIA' => 'जाम्बिया',
    'ZIMBABWE' => 'ज़िम्बाब्वे',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'बिग-5 (ताइवान और हांगकांग)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'सीपी1251 (एमएस सिरिलिक)',
    'CP1252' => 'सीपी1252 (एमएस वेस्टर्न यूरोपियन और यूएस)',
    'EUC-CN' => 'EUC-CN (सरलीकृत चीनी GB2312)',
    'EUC-JP' => 'EUC-JP (यूनिक्स जापानी)',
    'EUC-KR' => 'ईयूसी-केआर (कोरियाई)',
    'EUC-TW' => 'EUC-TW (ताइवानी)',
    'ISO-2022-JP' => 'ISO-2022-JP (जापानी)',
    'ISO-2022-KR' => 'ISO-2022-KR (कोरियाई)',
    'ISO-8859-1' => 'ISO-8859-1 (पश्चिमी यूरोपीय और अमेरिकी)',
    'ISO-8859-2' => 'ISO-8859-2 (मध्य और पूर्वी यूरोपीय)',
    'ISO-8859-3' => 'आईएसओ-8859-3 (लैटिन 3)',
    'ISO-8859-4' => 'आईएसओ-8859-4 (लैटिन 4)',
    'ISO-8859-5' => 'ISO-8859-5 (सिरिलिक)',
    'ISO-8859-6' => 'ISO-8859-6 (अरबी)',
    'ISO-8859-7' => 'ISO-8859-7 (ग्रीक)',
    'ISO-8859-8' => 'ISO-8859-8 (हिब्रू)',
    'ISO-8859-9' => 'ISO-8859-9 (लैटिन 5)',
    'ISO-8859-10' => 'आईएसओ-8859-10 (लैटिन 6)',
    'ISO-8859-13' => 'आईएसओ-8859-13 (लैटिन 7)',
    'ISO-8859-14' => 'आईएसओ-8859-14 (लैटिन 8)',
    'ISO-8859-15' => 'आईएसओ-8859-15 (लैटिन 9)',
    'KOI8-R' => 'KOI8-R (सिरिलिक रूसी)',
    'KOI8-U' => 'KOI8-U (सिरिलिक यूक्रेनी)',
    'SJIS' => 'एसजेआईएस (एमएस जापानी)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'अफ्रीका/अल्जीयर्स',
    'Africa/Luanda' => 'अफ्रीका/लुआंडा',
    'Africa/Porto-Novo' => 'अफ़्रीका/पोर्टो-नोवो',
    'Africa/Gaborone' => 'अफ्रीका/गबोरोन',
    'Africa/Ouagadougou' => 'अफ्रीका/औगाडौगू',
    'Africa/Bujumbura' => 'अफ़्रीका/बुजंबुरा',
    'Africa/Douala' => 'अफ़्रीका/डौआला',
    'Atlantic/Cape_Verde' => 'अटलांटिक/केप वर्डे',
    'Africa/Bangui' => 'अफ्रीका/बांगुई',
    'Africa/Ndjamena' => 'अफ़्रीका/नजामेना',
    'Indian/Comoro' => 'भारतीय/कोमोरो',
    'Africa/Kinshasa' => 'अफ्रीका/किंशासा',
    'Africa/Lubumbashi' => 'अफ़्रीका/लुबुम्बाशी',
    'Africa/Brazzaville' => 'अफ्रीका/ब्राज़ाविल',
    'Africa/Abidjan' => 'अफ्रीका/अबिदजान',
    'Africa/Djibouti' => 'अफ्रीका/जिबूती',
    'Africa/Cairo' => 'अफ्रीका/काहिरा',
    'Africa/Malabo' => 'अफ्रीका/मालाबो',
    'Africa/Asmera' => 'अफ्रीका/अस्मेरा',
    'Africa/Addis_Ababa' => 'अफ्रीका/अदीस अबाबा',
    'Africa/Libreville' => 'अफ्रीका/लिब्रेविल',
    'Africa/Banjul' => 'अफ़्रीका/बांजुल',
    'Africa/Accra' => 'अफ्रीका/अक्रा',
    'Africa/Conakry' => 'अफ्रीका/कोनाक्री',
    'Africa/Bissau' => 'अफ्रीका/बिसाऊ',
    'Africa/Nairobi' => 'अफ्रीका/नैरोबी',
    'Africa/Maseru' => 'अफ़्रीका/मासेरू',
    'Africa/Monrovia' => 'अफ्रीका/मोन्रोविया',
    'Africa/Tripoli' => 'अफ्रीका/त्रिपोली',
    'Indian/Antananarivo' => 'भारतीय/अंटानानारिवो',
    'Africa/Blantyre' => 'अफ्रीका/ब्लांटायर',
    'Africa/Bamako' => 'अफ्रीका/बामाको',
    'Africa/Nouakchott' => 'अफ्रीका/नौआकचोट',
    'Indian/Mauritius' => 'भारतीय/मॉरीशस',
    'Indian/Mayotte' => 'भारतीय/मायोटे',
    'Africa/Casablanca' => 'अफ्रीका/कैसाब्लांका',
    'Africa/El_Aaiun' => 'अफ़्रीका/अल अइउन',
    'Africa/Maputo' => 'अफ्रीका/मापुटो',
    'Africa/Windhoek' => 'अफ्रीका/विंडहोक',
    'Africa/Niamey' => 'अफ़्रीका/नियामी',
    'Africa/Lagos' => 'अफ्रीका/लागोस',
    'Indian/Reunion' => 'भारतीय/पुनर्मिलन',
    'Africa/Kigali' => 'अफ़्रीका/किगाली',
    'Atlantic/St_Helena' => 'अटलांटिक/सेंट हेलेना',
    'Africa/Sao_Tome' => 'अफ्रीका/साओ टोम',
    'Africa/Dakar' => 'अफ्रीका/डाकार',
    'Indian/Mahe' => 'इंडियन/माहे',
    'Africa/Freetown' => 'अफ्रीका/फ़्रीटाउन',
    'Africa/Mogadishu' => 'अफ्रीका/मोगादिशु',
    'Africa/Johannesburg' => 'अफ्रीका/जोहान्सबर्ग',
    'Africa/Khartoum' => 'अफ्रीका/खार्तूम',
    'Africa/Mbabane' => 'अफ़्रीका/युद्ध',
    'Africa/Dar_es_Salaam' => 'अफ़्रीका/दार एस सलाम',
    'Africa/Lome' => 'अफ्रीका/लोम',
    'Africa/Tunis' => 'अफ्रीका/ट्यूनिस',
    'Africa/Kampala' => 'अफ्रीका/कंपाला',
    'Africa/Lusaka' => 'अफ्रीका/लुसाका',
    'Africa/Harare' => 'अफ्रीका/हरारे',
    'Antarctica/Casey' => 'अंटार्कटिका/केसी',
    'Antarctica/Davis' => 'अंटार्कटिका/डेविस',
    'Antarctica/Mawson' => 'अंटार्कटिका/मॉसन',
    'Indian/Kerguelen' => 'इंडियन/केर्गुएलन',
    'Antarctica/DumontDUrville' => 'अंटार्कटिका/ड्यूमॉन्टड्यूर्विल',
    'Antarctica/Syowa' => 'अंटार्कटिका/स्योवा',
    'Antarctica/Vostok' => 'अंटार्कटिका/वोस्तोक',
    'Antarctica/Rothera' => 'अंटार्कटिका/रोथेरा',
    'Antarctica/Palmer' => 'अंटार्कटिका/पामर',
    'Antarctica/McMurdo' => 'अंटार्कटिका/मैकमुर्डो',
    'Asia/Kabul' => 'एशिया/काबुल',
    'Asia/Yerevan' => 'एशिया/येरेवान',
    'Asia/Baku' => 'एशिया/बाकू',
    'Asia/Bahrain' => 'एशिया/बहरीन',
    'Asia/Dhaka' => 'एशिया/ढाका',
    'Asia/Thimphu' => 'एशिया/थिम्पू',
    'Indian/Chagos' => 'भारतीय/चागोस',
    'Asia/Brunei' => 'एशिया/ब्रुनेई',
    'Asia/Rangoon' => 'चीज़/रंगून',
    'Asia/Phnom_Penh' => 'एशिया/नोम पेन्ह',
    'Asia/Beijing' => 'एशिया/बीजिंग',
    'Asia/Harbin' => 'एशिया/हार्बिन',
    'Asia/Shanghai' => 'एशिया/शंघाई',
    'Asia/Chongqing' => 'एशिया/चोंग्किंग',
    'Asia/Urumqi' => 'एशिया/उरुम्की',
    'Asia/Kashgar' => 'एशिया/काश्गर',
    'Asia/Hong_Kong' => 'एशिया/हांगकांग',
    'Asia/Taipei' => 'एशिया/ताइपे',
    'Asia/Macau' => 'एशिया/मकाऊ',
    'Asia/Nicosia' => 'एशिया/निकोसिया',
    'Asia/Tbilisi' => 'एशिया/त्बिलिसी',
    'Asia/Dili' => 'एशिया/सं',
    'Asia/Calcutta' => 'एशिया/कलकत्ता',
    'Asia/Jakarta' => 'एशिया/जकार्ता',
    'Asia/Pontianak' => 'एशिया/पोंटियानक',
    'Asia/Makassar' => 'एशिया/मकासर',
    'Asia/Jayapura' => 'एशिया/जयापुरा',
    'Asia/Tehran' => 'एशिया/तेहरान',
    'Asia/Baghdad' => 'एशिया/बगदाद',
    'Asia/Jerusalem' => 'एशिया/यरूशलेम',
    'Asia/Tokyo' => 'एशिया/टोक्यो',
    'Asia/Amman' => 'एशिया/अम्मान',
    'Asia/Almaty' => 'एशिया/अल्माटी',
    'Asia/Qyzylorda' => 'एशिया/लाल',
    'Asia/Aqtobe' => 'एशिया/अक्तूबर',
    'Asia/Aqtau' => 'एशिया/अक्तौ',
    'Asia/Oral' => 'एशिया/मौखिक',
    'Asia/Bishkek' => 'एशिया/बिश्केक',
    'Asia/Seoul' => 'एशिया/सियोल',
    'Asia/Pyongyang' => 'एशिया/प्योंगयांग',
    'Asia/Kuwait' => 'एशिया/कुवैत',
    'Asia/Vientiane' => 'एशिया/विएनतियाने',
    'Asia/Beirut' => 'बात/बेरूत',
    'Asia/Kuala_Lumpur' => 'एशिया/कुआलालंपुर',
    'Asia/Kuching' => 'एशिया/कुचिंग',
    'Indian/Maldives' => 'भारतीय/मालदीव',
    'Asia/Hovd' => 'एशिया/मुख्य',
    'Asia/Ulaanbaatar' => 'एशिया/उलानबातर',
    'Asia/Choibalsan' => 'एशिया/चोइबाल्सन',
    'Asia/Katmandu' => 'एशिया/काठमांडू',
    'Asia/Muscat' => 'एशिया/मस्कट',
    'Asia/Karachi' => 'एशिया/कराची',
    'Asia/Gaza' => 'एशिया/गाजा',
    'Asia/Manila' => 'एशिया/मनीला',
    'Asia/Qatar' => 'एशिया/कतर',
    'Asia/Riyadh' => 'एशिया/रियाद',
    'Asia/Singapore' => 'एशिया/सिंगापुर',
    'Asia/Colombo' => 'एशिया/कोलंबो',
    'Asia/Damascus' => 'एशिया/दमिश्क',
    'Asia/Dushanbe' => 'एशिया/दुशांबे',
    'Asia/Bangkok' => 'एशिया/बैंकाक',
    'Asia/Ashgabat' => 'एशिया/अश्गाबात',
    'Asia/Dubai' => 'एशिया/दुबई',
    'Asia/Samarkand' => 'एशिया/समरक़ंद',
    'Asia/Tashkent' => 'एशिया/ताशकंद',
    'Asia/Saigon' => 'एशिया/साइगॉन',
    'Asia/Aden' => 'एशिया/अदन',
    'Australia/Darwin' => 'ऑस्ट्रेलिया/डार्विन',
    'Australia/Perth' => 'ऑस्ट्रेलिया/पर्थ',
    'Australia/Brisbane' => 'ऑस्ट्रेलिया/ब्रिस्बेन',
    'Australia/Lindeman' => 'ऑस्ट्रेलिया/लिंडेमैन',
    'Australia/Adelaide' => 'ऑस्ट्रेलिया/एडिलेड',
    'Australia/Hobart' => 'ऑस्ट्रेलिया/होबार्ट',
    'Australia/Currie' => 'ऑस्ट्रेलिया/करी',
    'Australia/Melbourne' => 'ऑस्ट्रेलिया/मेलबर्न',
    'Australia/Sydney' => 'ऑस्ट्रेलिया/सिडनी',
    'Australia/Broken_Hill' => 'ऑस्ट्रेलिया/ब्रोकन हिल',
    'Indian/Christmas' => 'भारतीय/क्रिसमस',
    'Pacific/Rarotonga' => 'प्रशांत/रारोटोंगा',
    'Indian/Cocos' => 'भारतीय/कोकोस',
    'Pacific/Fiji' => 'प्रशांत/फ़िजी',
    'Pacific/Gambier' => 'प्रशांत/गैम्बियर',
    'Pacific/Marquesas' => 'पसिफ़िक/मार्किसास',
    'Pacific/Tahiti' => 'पसिफ़िक/ताहिती',
    'Pacific/Guam' => 'पसिफ़िक/गुआम',
    'Pacific/Tarawa' => 'पसिफ़िक/संग्रह',
    'Pacific/Enderbury' => 'पसिफ़िक/एंडरबरी',
    'Pacific/Kiritimati' => 'पसिफ़िक/किरितिमाती',
    'Pacific/Saipan' => 'पसिफ़िक/सैपान',
    'Pacific/Majuro' => 'पसिफ़िक/माजुरो',
    'Pacific/Kwajalein' => 'पसिफ़िक/क्वाजालीन',
    'Pacific/Truk' => 'पसिफ़िक/ट्रक',
    'Pacific/Pohnpei' => 'पसिफ़िक/पोह्न्पेइ',
    'Pacific/Kosrae' => 'पसिफ़िक/कोसरे',
    'Pacific/Nauru' => 'पसिफ़िक/नाउरू',
    'Pacific/Noumea' => 'प्रशांत/नौमिया',
    'Pacific/Auckland' => 'प्रशांत/ऑकलैंड',
    'Pacific/Chatham' => 'प्रशांत/चैथम',
    'Pacific/Niue' => 'प्रशांत/नियू',
    'Pacific/Norfolk' => 'प्रशांत/नॉरफ़ॉक',
    'Pacific/Palau' => 'प्रशांत/पलाऊ',
    'Pacific/Port_Moresby' => 'प्रशांत/पोर्ट मोरेस्बी',
    'Pacific/Pitcairn' => 'प्रशांत/पिटकेर्न',
    'Pacific/Pago_Pago' => 'प्रशांत/भुगतान भुगतान',
    'Pacific/Apia' => 'प्रशांत/एपिया',
    'Pacific/Guadalcanal' => 'प्रशांत/गुआडलकैनाल',
    'Pacific/Fakaofo' => 'प्रशांत/अद्भुत',
    'Pacific/Tongatapu' => 'प्रशांत/टोंगाटापु',
    'Pacific/Funafuti' => 'प्रशांत/फोरम',
    'Pacific/Johnston' => 'पैसिफिक/जॉनस्टन',
    'Pacific/Midway' => 'प्रशांत/मध्यमार्ग',
    'Pacific/Wake' => 'प्रशांत/जागृति',
    'Pacific/Efate' => 'प्रशांत/इफेट',
    'Pacific/Wallis' => 'प्रशांत/वालिस',
    'Europe/London' => 'यूरोप/लंदन',
    'Europe/Dublin' => 'यूरोप/डबलिन',
    'WET' => 'गीला',
    'CET' => 'सीईटी',
    'MET' => 'मिले',
    'EET' => 'EET',
    'Europe/Tirane' => 'यूरोप/तिराना',
    'Europe/Andorra' => 'यूरोप/अंडोरा',
    'Europe/Vienna' => 'यूरोप/वियना',
    'Europe/Minsk' => 'यूरोप/मिन्स्क',
    'Europe/Brussels' => 'यूरोप/ब्रुसेल्स',
    'Europe/Sofia' => 'यूरोप/सोफिया',
    'Europe/Prague' => 'यूरोप/प्राग',
    'Europe/Copenhagen' => 'यूरोप/कोपेनहेगन',
    'Atlantic/Faeroe' => 'अटलांटिक/फ़ैरो',
    'America/Danmarkshavn' => 'अमेरिका/डेनमार्कशावन',
    'America/Scoresbysund' => 'अमेरिका/स्कोर्सबायसंड',
    'America/Godthab' => 'अमेरिका/गॉडथैब',
    'America/Thule' => 'अमेरिका/थुले',
    'Europe/Tallinn' => 'यूरोप/ताल्लिन',
    'Europe/Helsinki' => 'यूरोप/हेलसिंकी',
    'Europe/Paris' => 'यूरोप/पेरिस',
    'Europe/Berlin' => 'यूरोप/बर्लिन',
    'Europe/Gibraltar' => 'यूरोप/जिब्राल्टर',
    'Europe/Athens' => 'यूरोप/एथेंस',
    'Europe/Budapest' => 'यूरोप/बुडापेस्ट',
    'Atlantic/Reykjavik' => 'अटलांटिक/रेक्जाविक',
    'Europe/Rome' => 'यूरोप/रोम',
    'Europe/Riga' => 'यूरोप/रीगा',
    'Europe/Vaduz' => 'यूरोप/वडूज़',
    'Europe/Vilnius' => 'यूरोप/विल्नियस',
    'Europe/Luxembourg' => 'यूरोप/लक्समबर्ग',
    'Europe/Malta' => 'यूरोप/माल्टा',
    'Europe/Chisinau' => 'यूरोप/चिसीनाउ',
    'Europe/Monaco' => 'यूरोप/मोनाको',
    'Europe/Amsterdam' => 'यूरोप/एम्सटर्डम',
    'Europe/Oslo' => 'यूरोप/ओस्लो',
    'Europe/Warsaw' => 'यूरोप/वारसॉ',
    'Europe/Lisbon' => 'यूरोप/लिस्बन',
    'Atlantic/Azores' => 'अटलांटिक/अज़ोरेस',
    'Atlantic/Madeira' => 'अटलांटिक/मदीरा',
    'Europe/Bucharest' => 'यूरोप/बुखारेस्ट',
    'Europe/Kaliningrad' => 'यूरोप/कैलिनिनग्राद',
    'Europe/Moscow' => 'यूरोप/मॉस्को',
    'Europe/Samara' => 'यूरोप/समारा',
    'Asia/Yekaterinburg' => 'एशिया/येकातेरिनबर्ग',
    'Asia/Omsk' => 'एशिया/ओम्स्क',
    'Asia/Novosibirsk' => 'एशिया/नोवोसिबिर्स्क',
    'Asia/Krasnoyarsk' => 'एशिया/क्रास्नोयार्स्क',
    'Asia/Irkutsk' => 'एशिया/इर्कुत्स्क',
    'Asia/Yakutsk' => 'एशिया/याकुत्स्क',
    'Asia/Vladivostok' => 'एशिया/व्लादिवोस्तोक',
    'Asia/Sakhalin' => 'एशिया/सखालिन',
    'Asia/Magadan' => 'एशिया/मगादान',
    'Asia/Kamchatka' => 'एशिया/कमचटका',
    'Asia/Anadyr' => 'एशिया/एनाडायर',
    'Europe/Belgrade' => 'यूरोप/बेलग्रेड',
    'Europe/Madrid' => 'यूरोप/मैड्रिड',
    'Africa/Ceuta' => 'अफ़्रीका/सेउटा',
    'Atlantic/Canary' => 'अटलांटिक/कैनरी',
    'Europe/Stockholm' => 'यूरोप/स्टॉकहोम',
    'Europe/Zurich' => 'यूरोप/ज्यूरिख',
    'Europe/Istanbul' => 'यूरोप/इस्तांबुल',
    'Europe/Kiev' => 'यूरोप/कीव',
    'Europe/Uzhgorod' => 'यूरोप/उज़गोरोड',
    'Europe/Zaporozhye' => 'यूरोप/ज़ापोरोज़े',
    'Europe/Simferopol' => 'यूरोप/सिम्फ़ेरोपोल',
    'America/New_York' => 'अमेरिका/न्यूयॉर्क',
    'America/Chicago' => 'अमेरिका/शिकागो',
    'America/North_Dakota/Center' => 'अमेरिका/उत्तरी डकोटा/केंद्र',
    'America/Denver' => 'अमेरिका/डेनवर',
    'America/Los_Angeles' => 'अमेरिका/लॉस एंजिलिस',
    'America/Juneau' => 'अमेरिका/जूनो',
    'America/Yakutat' => 'अमेरिका/याकुतत',
    'America/Anchorage' => 'अमेरिका/एंकरेज',
    'America/Nome' => 'अमेरिका/नाम',
    'America/Adak' => 'अमेरिका/समर्पण',
    'Pacific/Honolulu' => 'प्रशांत/होनोलुलु',
    'America/Phoenix' => 'अमेरिका/फीनिक्स',
    'America/Boise' => 'अमेरिका/बोइस',
    'America/Indiana/Indianapolis' => 'अमेरिका/इंडियाना/इंडियानापोलिस',
    'America/Indiana/Marengo' => 'अमेरिका/इंडियाना/मारेंगो',
    'America/Indiana/Knox' => 'अमेरिका/इंडियाना/नॉक्स',
    'America/Indiana/Vevay' => 'अमेरिका/इंडियाना/वेवे',
    'America/Kentucky/Louisville' => 'अमेरिका/केंटकी/लुइसविले',
    'America/Kentucky/Monticello' => 'अमेरिका/केंटकी/मोंटीसेलो',
    'America/Detroit' => 'अमेरिका/डेट्रॉयट',
    'America/Menominee' => 'अमेरिका/मेनोमिनी',
    'America/St_Johns' => 'अमेरिका/सेंट जॉन्स',
    'America/Goose_Bay' => 'अमेरिका/गूज_बे',
    'America/Halifax' => 'अमेरिका/हैलिफैक्स',
    'America/Glace_Bay' => 'अमेरिका/ग्लेस बे',
    'America/Montreal' => 'अमेरिका/मॉन्ट्रियल',
    'America/Toronto' => 'अमेरिका/टोरंटो',
    'America/Thunder_Bay' => 'अमेरिका/थंडर बे',
    'America/Nipigon' => 'अमेरिका/निपिगन',
    'America/Rainy_River' => 'अमेरिका/रेनी नदी',
    'America/Winnipeg' => 'अमेरिका/विन्निपेग',
    'America/Regina' => 'अमेरिका/रेजिना',
    'America/Swift_Current' => 'अमेरिका/स्विफ्ट करंट',
    'America/Edmonton' => 'अमेरिका/एडमॉन्टन',
    'America/Vancouver' => 'अमेरिका/वैंकूवर',
    'America/Dawson_Creek' => 'अमेरिका/डॉसन क्रीक',
    'America/Pangnirtung' => 'अमेरिका/अग्रणी',
    'America/Iqaluit' => 'अमेरिका/इकालुइट',
    'America/Coral_Harbour' => 'अमेरिका/कोरल हार्बर',
    'America/Rankin_Inlet' => 'अमेरिका/रैंकिन इनलेट',
    'America/Cambridge_Bay' => 'अमेरिका/कैम्ब्रिज बे',
    'America/Yellowknife' => 'अमेरिका/येलोनाइफ़',
    'America/Inuvik' => 'अमेरिका/इनुविक',
    'America/Whitehorse' => 'अमेरिका/व्हाइटहॉर्स',
    'America/Dawson' => 'अमेरिका/डॉसन',
    'America/Cancun' => 'अमेरिका/कैनकुन',
    'America/Merida' => 'अमेरिका/मेरिडा',
    'America/Monterrey' => 'अमेरिका/मॉन्टेरी',
    'America/Mexico_City' => 'अमेरिका/मेक्सिको सिटी',
    'America/Chihuahua' => 'अमेरिका/चिहुआहुआ',
    'America/Hermosillo' => 'अमेरिका/हर्मोसिलो',
    'America/Mazatlan' => 'अमेरिका/मज़ातलान',
    'America/Tijuana' => 'अमेरिका/तिजुआना',
    'America/Anguilla' => 'अमेरिका/एंगुइला',
    'America/Antigua' => 'अमेरिका/प्राचीन',
    'America/Nassau' => 'अमेरिका/नासाउ',
    'America/Barbados' => 'अमेरिका/बारबाडोस',
    'America/Belize' => 'अमेरिका/बेलीज़',
    'Atlantic/Bermuda' => 'अटलांटिक/बरमूडा',
    'America/Cayman' => 'अमेरिका/केमैन',
    'America/Costa_Rica' => 'अमेरिका/कोस्टा रिका',
    'America/Havana' => 'अमेरिका/हवाना',
    'America/Dominica' => 'अमेरिका/डोमिनिका',
    'America/Santo_Domingo' => 'अमेरिका/सैंटो डोमिंगो',
    'America/El_Salvador' => 'अमेरिका/अल साल्वाडोर',
    'America/Grenada' => 'अमेरिका/ग्रेनेडा',
    'America/Guadeloupe' => 'अमेरिका/गुआडेलोप',
    'America/Guatemala' => 'अमेरिका/ग्वाटेमाला',
    'America/Port-au-Prince' => 'अमेरिका/पोर्ट-ऑ-प्रिंस',
    'America/Tegucigalpa' => 'अमेरिका/टेगुसिगाल्पा',
    'America/Jamaica' => 'अमेरिका/जमैका',
    'America/Martinique' => 'अमेरिका/मार्टीनिक',
    'America/Montserrat' => 'अमेरिका/मोंटसेराट',
    'America/Managua' => 'अमेरिका/मानागुआ',
    'America/Panama' => 'अमेरिका/पनामा',
    'America/Puerto_Rico' => 'अमेरिका/प्यूर्टो_रिको',
    'America/St_Kitts' => 'अमेरिका/सेंट_किट्स',
    'America/St_Lucia' => 'अमेरिका/सेंट लूसिया',
    'America/Miquelon' => 'अमेरिका/मिकेलॉन',
    'America/St_Vincent' => 'अमेरिका/सेंट विंसेंट',
    'America/Grand_Turk' => 'अमेरिका/ग्रैंड तुर्क',
    'America/Tortola' => 'अमेरिका/टोर्टोला',
    'America/St_Thomas' => 'अमेरिका/सेंट थॉमस',
    'America/Argentina/Buenos_Aires' => 'अमेरिका/अर्जेंटीना/ब्यूनस आयर्स',
    'America/Argentina/Cordoba' => 'अमेरिका/अर्जेंटीना/कोर्डोबा',
    'America/Argentina/Tucuman' => 'अमेरिका/अर्जेंटीना/टुकुमान',
    'America/Argentina/La_Rioja' => 'अमेरिका/अर्जेंटीना/ला_रियोजा',
    'America/Argentina/San_Juan' => 'अमेरिका/अर्जेंटीना/सैन जुआन',
    'America/Argentina/Jujuy' => 'अमेरिका/अर्जेंटीना/जुजुय',
    'America/Argentina/Catamarca' => 'अमेरिका/अर्जेंटीना/कैटामार्का',
    'America/Argentina/Mendoza' => 'अमेरिका/अर्जेंटीना/मेंडोज़ा',
    'America/Argentina/Rio_Gallegos' => 'अमेरिका/अर्जेंटीना/रियो गैलीगोस',
    'America/Argentina/Ushuaia' => 'अमेरिका/अर्जेंटीना/उशुआइया',
    'America/Aruba' => 'अमेरिका/अरूबा',
    'America/La_Paz' => 'अमेरिका/ला पाज़',
    'America/Noronha' => 'अमेरिका/नोरोन्हा',
    'America/Belem' => 'अमेरिका/बेलेम',
    'America/Fortaleza' => 'अमेरिका/फोर्टालेज़ा',
    'America/Recife' => 'अमेरिका/रेसिफे',
    'America/Araguaina' => 'अमेरिका/अरागुआना',
    'America/Maceio' => 'अमेरिका/मैसियो',
    'America/Bahia' => 'अमेरिका/बाहिया',
    'America/Sao_Paulo' => 'अमेरिका/साओ पाउलो',
    'America/Campo_Grande' => 'अमेरिका/कैम्पो ग्रांडे',
    'America/Cuiaba' => 'मेरिका/कुइआबा',
    'America/Porto_Velho' => 'अमेरिका/पोर्टो_वेल्हो',
    'America/Boa_Vista' => 'अमेरिका/बोआ विस्टा',
    'America/Manaus' => 'अमेरिका/मनौस',
    'America/Eirunepe' => 'अमेरिका/ईरुनेप',
    'America/Rio_Branco' => 'अमेरिका/रियो ब्रैंको',
    'America/Santiago' => 'अमेरिका/सैंटियागो',
    'Pacific/Easter' => 'प्रशांत/ईस्टर',
    'America/Bogota' => 'अमेरिका/बोगोटा',
    'America/Curacao' => 'अमेरिका/कुराकाओ',
    'America/Guayaquil' => 'अमेरिका/गुआयाकिल',
    'Pacific/Galapagos' => 'प्रशांत/गैलापागोस',
    'Atlantic/Stanley' => 'अटलांटिक/स्टेनली',
    'America/Cayenne' => 'अमेरिका/केयेन',
    'America/Guyana' => 'अमेरिका/गुयाना',
    'America/Asuncion' => 'अमेरिका/असुनसियन',
    'America/Lima' => 'अमेरिका/लीमा',
    'Atlantic/South_Georgia' => 'अटलांटिक/दक्षिण जॉर्जिया',
    'America/Paramaribo' => 'अमेरिका/पारामारिबो',
    'America/Port_of_Spain' => 'अमेरिका/पोर्ट-ऑफ-स्पेन',
    'America/Montevideo' => 'अमेरिका/मोंटेवीडियो',
    'America/Caracas' => 'अमेरिका/काराकास',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'सुईटसीआरएम',
    'WebEx' => 'वेबएक्स',
    'GoToMeeting' => 'मीटिंग में जाना',
    'IBMSmartCloud' => 'आईबीएम स्मार्टक्लाउड',
    'Google' => 'गूगल',
    'Box' => 'Box.net',
    'Facebook' => 'फेसबुक',
    'Twitter' => 'ट्विटर',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'गूगल संपर्क',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'गूगल हाँकना',
);
$app_list_strings['token_status'] = array(
    1 => 'निवेदन',
    2 => 'सक्रिय',
    3 => 'अमान्य',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'अभियान',
    'email' => 'ईमेल',
    'event' => 'घटना',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'अभियान',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'अभियान',
    'email' => 'ईमेल',
    'event' => 'घटना',
    'system' => 'प्रणाली',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'ज्ञान भंडार';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'KB - श्रेणियाँ';
$app_list_strings['aok_status_list']['Draft'] = 'मसौदा';
$app_list_strings['aok_status_list']['Expired'] = 'समाप्त';
$app_list_strings['aok_status_list']['In_Review'] = 'समीक्षा में';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'निजी';
$app_list_strings['aok_status_list']['published_public'] = 'जनता';

$app_list_strings['moduleList']['FP_events'] = 'घटना ';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'जगहे';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'आमंत्रित';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'आमंत्रित नहीं';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'उपस्थित होना';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'भाग नहीं लिया';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'स्वीकृत';
$app_list_strings['fp_event_status_dom']['Declined'] = 'मना कर दिया';
$app_list_strings['fp_event_status_dom']['No Response'] = 'कोई जबाव नहीं';

$app_strings['LBL_STATUS_EVENT'] = 'आमंत्रण स्थिति';
$app_strings['LBL_ACCEPT_STATUS'] = 'स्थिति स्वीकार करें';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'यह पृष्ठ चुनें';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'सभी की जाँच करें';
$app_strings['LBL_LISTVIEW_NONE'] = 'अचयनित करें';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'केस घटनाक्रम';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'केस अपडेट';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '========== कृपया इस लाइन के ऊपर उत्तर दें ==========';

//aop
$app_list_strings['case_state_default_key'] = 'खुला';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'खुला',
        'Closed' => 'बंद है',
    );
$app_list_strings['case_status_default_key'] = 'नया खोलें';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'नया',
        'Open_Assigned' => 'सौंपा गया',
        'Closed_Closed' => 'बंद है',
        'Open_Pending Input' => 'लंबित इनपुट',
        'Closed_Rejected' => 'अस्वीकृत',
        'Closed_Duplicate' => 'प्रतिलिपि बनाएं',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'एकल उपयोगकर्ता',
        'Account' => 'खाता उपयोगकर्ता',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'सिस्टम डिफ़ॉल्ट',
    'singleUser' => 'एकल उपयोगकर्ता',
    'roundRobin' => 'राउंड रोबिन',
    'leastBusy' => 'सबसे कम व्यस्त',
    'random' => 'अव्यवस्थित',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'रिपोर्टों';
$app_list_strings['moduleList']['AOR_Conditions'] = 'रिपोर्ट की शर्तें';
$app_list_strings['moduleList']['AOR_Charts'] = 'रिपोर्ट चार्ट';
$app_list_strings['moduleList']['AOR_Fields'] = 'रिपोर्ट फ़ील्ड';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'अनुसूचित रिपोर्ट';
$app_list_strings['aor_operator_list']['Equal_To'] = 'समान';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'समान नहीं';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'अधिक';
$app_list_strings['aor_operator_list']['Less_Than'] = 'कम';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'इससे बड़ा या बराबर';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'इससे कम या बराबर';
$app_list_strings['aor_operator_list']['Contains'] = 'समाहित करता है';
$app_list_strings['aor_operator_list']['Starts_With'] = 'इसके साथ आरंभ होता है';
$app_list_strings['aor_operator_list']['Ends_With'] = 'इसी के साथ समाप्त होता है';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'साल-महीना-तिथि';
$app_list_strings['aor_format_options']['m-d-Y'] = 'm-d-Y';
$app_list_strings['aor_format_options']['d-m-Y'] = 'd-m-Y';
$app_list_strings['aor_format_options']['Y/m/d'] = 'Y/m/d';
$app_list_strings['aor_format_options']['m/d/Y'] = 'm/d/Y';
$app_list_strings['aor_format_options']['d/m/Y'] = 'd/m/Y';
$app_list_strings['aor_format_options']['Y.m.d'] = 'Y.m.d';
$app_list_strings['aor_format_options']['m.d.Y'] = 'm.d.Y';
$app_list_strings['aor_format_options']['d.m.Y'] = 'd.m.Y';
$app_list_strings['aor_format_options']['Ymd'] = 'Ymd';
$app_list_strings['aor_format_options']['Y-m'] = 'Y-m';
$app_list_strings['aor_format_options']['Y'] = 'Y';
$app_list_strings['aor_condition_operator_list']['And'] = 'और';
$app_list_strings['aor_condition_operator_list']['OR'] = 'या';
$app_list_strings['aor_condition_type_list']['Value'] = 'मूल्य';
$app_list_strings['aor_condition_type_list']['Field'] = 'क्षेत्र';
$app_list_strings['aor_condition_type_list']['Date'] = 'तारीख';
$app_list_strings['aor_condition_type_list']['Multi'] = 'में से एक';
$app_list_strings['aor_condition_type_list']['Period'] = 'अवधि';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'तात्कालिक प्रयोगकर्ता';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'मिनट';
$app_list_strings['aor_date_type_list']['hour'] = 'घंटे';
$app_list_strings['aor_date_type_list']['day'] = 'दिन';
$app_list_strings['aor_date_type_list']['week'] = 'सप्ताह';
$app_list_strings['aor_date_type_list']['month'] = 'महीने';
$app_list_strings['aor_date_type_list']['business_hours'] = 'काम करने के घंटे';
$app_list_strings['aor_date_options']['now'] = 'अभी';
$app_list_strings['aor_date_options']['field'] = 'यह क्षेत्र';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'आरोही';
$app_list_strings['aor_sort_operator']['DESC'] = 'अवरोही';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'गणना';
$app_list_strings['aor_function_list']['MIN'] = 'न्यूनतम';
$app_list_strings['aor_function_list']['MAX'] = 'अधिकतम';
$app_list_strings['aor_function_list']['SUM'] = 'जोड़';
$app_list_strings['aor_function_list']['AVG'] = 'औसत';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'गणना';
$app_list_strings['aor_total_options']['SUM'] = 'जोड़';
$app_list_strings['aor_total_options']['AVG'] = 'औसत';
$app_list_strings['aor_chart_types']['bar'] = 'बार चार्ट';
$app_list_strings['aor_chart_types']['line'] = 'लाइन चार्ट';
$app_list_strings['aor_chart_types']['pie'] = 'पाई चार्ट';
$app_list_strings['aor_chart_types']['radar'] = 'बार चार्ट';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'स्टैक्ड बार';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'समूहीकृत बार';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'मासिक';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'साप्ताहिक';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'दैनिक';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'सक्रिय';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'निष्क्रिय';
$app_list_strings['aor_email_type_list']['Email Address'] = 'ईमेल';
$app_list_strings['aor_email_type_list']['Specify User'] = 'उपयोगकर्ता';
$app_list_strings['aor_email_type_list']['Users'] = 'उपयोगकर्ताओं';
$app_list_strings['aor_assign_options']['all'] = 'सभी उपयोगकर्ता';
$app_list_strings['aor_assign_options']['role'] = 'भूमिका में सभी उपयोगकर्ता';
$app_list_strings['aor_assign_options']['security_group'] = 'सुरक्षा समूह में सभी उपयोगकर्ता';
$app_list_strings['date_time_period_list']['today'] = 'आज';
$app_list_strings['date_time_period_list']['yesterday'] = 'कल';
$app_list_strings['date_time_period_list']['this_week'] = 'इस सप्ताह';
$app_list_strings['date_time_period_list']['last_week'] = 'पिछले सप्ताह';
$app_list_strings['date_time_period_list']['last_month'] = 'पिछला महीना';
$app_list_strings['date_time_period_list']['this_month'] = 'इस महीने';
$app_list_strings['date_time_period_list']['this_quarter'] = 'इस तिमाही';
$app_list_strings['date_time_period_list']['last_quarter'] = 'आख़िरी चौथाई';
$app_list_strings['date_time_period_list']['this_year'] = 'यह वर्ष';
$app_list_strings['date_time_period_list']['last_year'] = 'पिछले वर्ष';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'पर';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'पर';
$app_strings['LBL_CRON_AT'] = 'पर';
$app_strings['LBL_CRON_RAW'] = 'उन्नत';
$app_strings['LBL_CRON_MIN'] = 'न्यूनतम';
$app_strings['LBL_CRON_HOUR'] = 'घंटा';
$app_strings['LBL_CRON_DAY'] = 'दिन';
$app_strings['LBL_CRON_MONTH'] = 'महीना';
$app_strings['LBL_CRON_DOW'] = 'डौ';
$app_strings['LBL_CRON_DAILY'] = 'दैनिक';
$app_strings['LBL_CRON_WEEKLY'] = 'साप्ताहिक';
$app_strings['LBL_CRON_MONTHLY'] = 'मासिक';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'अनुबंध';
$app_list_strings['moduleList']['AOS_Invoices'] = 'बीजक';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'पीडीएफ - टेम्पलेट्स';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'उत्पाद - श्रेणियाँ';
$app_list_strings['moduleList']['AOS_Products'] = 'उत्पादों';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'पंक्ति वस्तुएँ';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'पंक्ति वस्तु समूह';
$app_list_strings['moduleList']['AOS_Quotes'] = 'उद्धरण';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'विश्लेषक';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'प्रतियोगी';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'ग्राहक';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'जोड़नेवाला';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'इन्वेस्टर';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'साथी';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'दबाएँ';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'आशा';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'पुनर्विक्रेता';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'अन्य';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'मसौदा';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'बातचीत';
$app_list_strings['quote_stage_dom']['Delivered'] = 'पहुंचा दिया';
$app_list_strings['quote_stage_dom']['On Hold'] = 'होल्ड पर';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'की पुष्टि';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'बंद स्वीकृत';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'बंद खोया';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'बंद मृत';
$app_list_strings['quote_term_dom']['Net 15'] = 'कुल 15';
$app_list_strings['quote_term_dom']['Net 30'] = 'कुल 30';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'अनुमत';
$app_list_strings['approval_status_dom']['Not Approved'] = 'अननुमोदित';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7.5%';
$app_list_strings['vat_list']['17.5'] = '17.5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = 'पीसीटी';
$app_list_strings['discount_list']['Amount'] = 'राशि';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'विश्लेषक';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'प्रतियोगी';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'ग्राहक';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'जोड़नेवाला';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'इन्वेस्टर';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'साथी';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'दबाएँ';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'आशा';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'पुनर्विक्रेता';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'अन्य';
$app_list_strings['invoice_status_dom']['Paid'] = 'चुकाया गया';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'अवैतनिक';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'रद्द कर दिया';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'चालान नहीं हुआ';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'चालान की गई';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'लैपटॉप';
$app_list_strings['product_category_dom']['Desktops'] = 'डेस्कटॉप';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'अच्छा';
$app_list_strings['product_type_dom']['Service'] = 'सेवा';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'उद्धरण';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'बीजक';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'अनुबंध';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'उद्धरण';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'बीजक';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'अनुबंध';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'खाता';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'संपर्क';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'नेतृत्व';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'शुरू नहीं';
$app_list_strings['contract_status_list']['In Progress'] = 'प्रगति में';
$app_list_strings['contract_status_list']['Signed'] = 'पर हस्ताक्षर किए';
$app_list_strings['contract_type_list']['Type'] = 'प्रकार';
$app_strings['LBL_PRINT_AS_PDF'] = 'पीडीएफ के रूप में प्रिंट करें';
$app_strings['LBL_SELECT_TEMPLATE'] = 'कृपया एक टेम्पलेट चुनें';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'पीडीएफ दस्तावेज़ जनरेट करने में असमर्थ। अधिक जानकारी के लिए लॉग देखें|।';
$app_strings['LBL_NO_TEMPLATE'] = 'त्रुटि\nकोई टेम्पलेट नहीं मिला.\nकृपया PDF टेम्पलेट मॉड्यूल पर जाएं और एक बनाएं';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'कार्यप्रवाह';
$app_list_strings['moduleList']['AOW_Conditions'] = 'कार्यप्रवाह शर्तें';
$app_list_strings['moduleList']['AOW_Processed'] = 'प्रक्रिया लेखापरीक्षा';
$app_list_strings['moduleList']['AOW_Actions'] = 'वर्कफ़्लो क्रियाएँ';
$app_list_strings['aow_status_list']['Active'] = 'सक्रिय';
$app_list_strings['aow_status_list']['Inactive'] = 'निष्क्रिय';
$app_list_strings['aow_operator_list']['Equal_To'] = 'समान';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'समान नहीं';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'अधिक';
$app_list_strings['aow_operator_list']['Less_Than'] = 'कम';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'इससे बड़ा या बराबर';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'इससे कम या बराबर';
$app_list_strings['aow_operator_list']['Contains'] = 'समाहित करता है';
$app_list_strings['aow_operator_list']['Starts_With'] = 'इसके साथ आरंभ होता है';
$app_list_strings['aow_operator_list']['Ends_With'] = 'इसी के साथ समाप्त होता है';
$app_list_strings['aow_operator_list']['is_null'] = 'शून्य है';
$app_list_strings['aow_process_status_list']['Complete'] = 'पूर्ण';
$app_list_strings['aow_process_status_list']['Running'] = 'दौड़ना';
$app_list_strings['aow_process_status_list']['Pending'] = 'लंबित';
$app_list_strings['aow_process_status_list']['Failed'] = 'असफल';
$app_list_strings['aow_condition_operator_list']['And'] = 'और';
$app_list_strings['aow_condition_operator_list']['OR'] = 'या';
$app_list_strings['aow_condition_type_list']['Value'] = 'मूल्य';
$app_list_strings['aow_condition_type_list']['Field'] = 'क्षेत्र';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'कोई परिवर्तन';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'सुरक्षा समूह में';
$app_list_strings['aow_condition_type_list']['Date'] = 'तारीख';
$app_list_strings['aow_condition_type_list']['Multi'] = 'में से एक';
$app_list_strings['aow_action_type_list']['Value'] = 'मूल्य';
$app_list_strings['aow_action_type_list']['Field'] = 'क्षेत्र';
$app_list_strings['aow_action_type_list']['Date'] = 'तारीख';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'राउंड रोबिन';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'सबसे कम व्यस्त';
$app_list_strings['aow_action_type_list']['Random'] = 'अव्यवस्थित';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'मूल्य';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'क्षेत्र';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'मिनट';
$app_list_strings['aow_date_type_list']['hour'] = 'घंटे';
$app_list_strings['aow_date_type_list']['day'] = 'दिन';
$app_list_strings['aow_date_type_list']['week'] = 'सप्ताह';
$app_list_strings['aow_date_type_list']['month'] = 'महीने';
$app_list_strings['aow_date_type_list']['year'] = 'वर्ष';
$app_list_strings['aow_date_type_list']['business_hours'] = 'काम करने के घंटे';
$app_list_strings['aow_date_options']['now'] = 'अभी';
$app_list_strings['aow_date_options']['today'] = 'आज';
$app_list_strings['aow_date_options']['field'] = 'यह क्षेत्र';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'सभी उपयोगकर्ता';
$app_list_strings['aow_assign_options']['role'] = 'भूमिका में सभी उपयोगकर्ता';
$app_list_strings['aow_assign_options']['security_group'] = 'सुरक्षा समूह में सभी उपयोगकर्ता';
$app_list_strings['aow_email_type_list']['Email Address'] = 'ईमेल';
$app_list_strings['aow_email_type_list']['Record Email'] = 'ईमेल रिकॉर्ड करें';
$app_list_strings['aow_email_type_list']['Related Field'] = 'संबद्ध क्षेत्र';
$app_list_strings['aow_email_type_list']['Specify User'] = 'उपयोगकर्ता';
$app_list_strings['aow_email_type_list']['Users'] = 'उपयोगकर्ताओं';
$app_list_strings['aow_email_to_list']['to'] = 'तक';
$app_list_strings['aow_email_to_list']['cc'] = 'प्रतिलिपि';
$app_list_strings['aow_email_to_list']['bcc'] = 'गुप्त प्रतिलिपि';
$app_list_strings['aow_run_on_list']['All_Records'] = 'सभी रिकॉर्ड';
$app_list_strings['aow_run_on_list']['New_Records'] = 'नये रिकॉर्ड';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'संशोधित रिकॉर्ड';
$app_list_strings['aow_run_when_list']['Always'] = 'हमेशा';
$app_list_strings['aow_run_when_list']['On_Save'] = 'केवल सेव पर';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'केवल शेड्यूलर में';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'प्रोजेक्ट्स - टेम्पलेट्स';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'प्रोजेक्ट कार्य टेम्पलेट्स';
$app_list_strings['relationship_type_list']['FS'] = 'समाप्त से शुरू';
$app_list_strings['relationship_type_list']['SS'] = 'शुरू से शुरू';
$app_list_strings['duration_unit_dom']['Days'] = 'दिन';
$app_list_strings['duration_unit_dom']['Hours'] = 'घंटे';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'गैंट देखें';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'विस्तार से देखें';
$app_strings['LBL_CREATE_PROJECT'] = 'प्रोजेक्ट बनाएँ';

//gmaps
$app_strings['LBL_MAP'] = 'मानचित्र';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'देशांतर';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'अक्षांश';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'जियोकोड स्थिति';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'पता';

$app_list_strings['moduleList']['jjwg_Maps'] = 'मानचित्र';
$app_list_strings['moduleList']['jjwg_Markers'] = 'मानचित्र - मार्कर';
$app_list_strings['moduleList']['jjwg_Areas'] = 'मानचित्र - क्षेत्र';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'मानचित्र - पता कैश';

$app_list_strings['moduleList']['jjwp_Partners'] = 'जेजेडब्ल्यूपी पार्टनर्स';

$app_list_strings['map_unit_type_list']['mi'] = 'मील';
$app_list_strings['map_unit_type_list']['km'] = 'किलोमीटर';

$app_list_strings['map_module_type_list']['Accounts'] = 'खाता';
$app_list_strings['map_module_type_list']['Contacts'] = 'संपर्क';
$app_list_strings['map_module_type_list']['Cases'] = 'मांमले ';
$app_list_strings['map_module_type_list']['Leads'] = 'नेतृत्व';
$app_list_strings['map_module_type_list']['Meetings'] = 'बैठकें';
$app_list_strings['map_module_type_list']['Opportunities'] = 'अवसर';
$app_list_strings['map_module_type_list']['Project'] = 'परियोजना ';
$app_list_strings['map_module_type_list']['Prospects'] = 'लक्ष्यों को ';

$app_list_strings['map_relate_type_list']['Accounts'] = 'लेखा';
$app_list_strings['map_relate_type_list']['Contacts'] = 'संपर्क करें';
$app_list_strings['map_relate_type_list']['Cases'] = 'मामला';
$app_list_strings['map_relate_type_list']['Leads'] = 'लीड';
$app_list_strings['map_relate_type_list']['Meetings'] = 'मुलाकात';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'अवसर';
$app_list_strings['map_relate_type_list']['Project'] = 'परियोजना';
$app_list_strings['map_relate_type_list']['Prospects'] = 'लक्ष्य';

$app_list_strings['marker_image_list']['accident'] = 'दुर्घटना';
$app_list_strings['marker_image_list']['administration'] = 'प्रशासन ';
$app_list_strings['marker_image_list']['agriculture'] = 'कृषि';
$app_list_strings['marker_image_list']['aircraft_small'] = 'विमान छोटा';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'हवाई जहाज पर्यटन';
$app_list_strings['marker_image_list']['airport'] = 'हवाई अड्डा';
$app_list_strings['marker_image_list']['amphitheater'] = 'अखाड़ा';
$app_list_strings['marker_image_list']['apartment'] = 'अपार्टमेंट';
$app_list_strings['marker_image_list']['aquarium'] = 'मछलीघर';
$app_list_strings['marker_image_list']['arch'] = 'मेहराब';
$app_list_strings['marker_image_list']['atm'] = 'एटीएम';
$app_list_strings['marker_image_list']['audio'] = 'ऑडियो';
$app_list_strings['marker_image_list']['bank'] = 'बैंक';
$app_list_strings['marker_image_list']['bank_euro'] = 'बैंक यूरो';
$app_list_strings['marker_image_list']['bank_pound'] = 'बैंक पाउंड';
$app_list_strings['marker_image_list']['bar'] = 'पट्टी';
$app_list_strings['marker_image_list']['beach'] = 'समुद्र तट';
$app_list_strings['marker_image_list']['beautiful'] = 'सुंदर';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'साइकिल पार्किंग';
$app_list_strings['marker_image_list']['big_city'] = 'बड़ा शहर';
$app_list_strings['marker_image_list']['bridge'] = 'पुल';
$app_list_strings['marker_image_list']['bridge_modern'] = 'ब्रिज मॉडर्न';
$app_list_strings['marker_image_list']['bus'] = 'बस';
$app_list_strings['marker_image_list']['cable_car'] = 'केबल कार';
$app_list_strings['marker_image_list']['car'] = 'कार';
$app_list_strings['marker_image_list']['car_rental'] = 'किराए पर कार लेना';
$app_list_strings['marker_image_list']['carrepair'] = 'कार दुरुस्ती';
$app_list_strings['marker_image_list']['castle'] = 'क़िला';
$app_list_strings['marker_image_list']['cathedral'] = 'कैथेड्रल';
$app_list_strings['marker_image_list']['chapel'] = 'चैपल';
$app_list_strings['marker_image_list']['church'] = 'चर्च';
$app_list_strings['marker_image_list']['city_square'] = 'नगर चौक';
$app_list_strings['marker_image_list']['cluster'] = 'झुंड';
$app_list_strings['marker_image_list']['cluster_2'] = 'झुंड 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'झुंड 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'झुंड 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'झुंड 5';
$app_list_strings['marker_image_list']['coffee'] = 'कॉफी';
$app_list_strings['marker_image_list']['community_centre'] = 'सामुदायिक केंद्र';
$app_list_strings['marker_image_list']['company'] = 'कंपनी';
$app_list_strings['marker_image_list']['conference'] = 'सम्मलेन';
$app_list_strings['marker_image_list']['construction'] = 'निर्माण';
$app_list_strings['marker_image_list']['convenience'] = 'सुविधा';
$app_list_strings['marker_image_list']['court'] = 'अदालत';
$app_list_strings['marker_image_list']['cruise'] = 'समुद्र में यात्रा करना';
$app_list_strings['marker_image_list']['currency_exchange'] = 'मुद्रा विनिमय';
$app_list_strings['marker_image_list']['customs'] = 'प्रथाएँ';
$app_list_strings['marker_image_list']['cycling'] = 'सायक्लिंग';
$app_list_strings['marker_image_list']['dam'] = 'बाँध';
$app_list_strings['marker_image_list']['dentist'] = 'दाँतों का डॉक्टर';
$app_list_strings['marker_image_list']['deptartment_store'] = 'डिपार्टमेंट स्टोर';
$app_list_strings['marker_image_list']['disability'] = 'विकलांगता';
$app_list_strings['marker_image_list']['disabled_parking'] = 'विकलांग पार्किंग';
$app_list_strings['marker_image_list']['doctor'] = 'चिकित्सक';
$app_list_strings['marker_image_list']['dog_leash'] = 'कुत्ते का पट्टा';
$app_list_strings['marker_image_list']['down'] = 'डाउन';
$app_list_strings['marker_image_list']['down_left'] = 'नीचे बाएं';
$app_list_strings['marker_image_list']['down_right'] = 'नीचे दाएँ';
$app_list_strings['marker_image_list']['down_then_left'] = 'नीचे फिर बाएं';
$app_list_strings['marker_image_list']['down_then_right'] = 'नीचे फिर दाएँ';
$app_list_strings['marker_image_list']['drugs'] = 'ड्रग्स';
$app_list_strings['marker_image_list']['elevator'] = 'लिफ़्ट';
$app_list_strings['marker_image_list']['embassy'] = 'दूतावास';
$app_list_strings['marker_image_list']['expert'] = 'विशेषज्ञ';
$app_list_strings['marker_image_list']['factory'] = 'कारखाना';
$app_list_strings['marker_image_list']['falling_rocks'] = 'गिरती चट्टानें';
$app_list_strings['marker_image_list']['fast_food'] = 'फास्ट फूड';
$app_list_strings['marker_image_list']['festival'] = 'त्योहार';
$app_list_strings['marker_image_list']['fjord'] = 'फ़्योर्ड';
$app_list_strings['marker_image_list']['forest'] = 'जंगल';
$app_list_strings['marker_image_list']['fountain'] = 'फव्वारा';
$app_list_strings['marker_image_list']['friday'] = 'शुक्रवार';
$app_list_strings['marker_image_list']['garden'] = 'बगीचा';
$app_list_strings['marker_image_list']['gas_station'] = 'गैस स्टेशन';
$app_list_strings['marker_image_list']['geyser'] = 'गरम पानी का झरना';
$app_list_strings['marker_image_list']['gifts'] = 'उपहार';
$app_list_strings['marker_image_list']['gourmet'] = 'पेटू';
$app_list_strings['marker_image_list']['grocery'] = 'किराना';
$app_list_strings['marker_image_list']['hairsalon'] = 'हेयर सैलून';
$app_list_strings['marker_image_list']['helicopter'] = 'हेलीकॉप्टर';
$app_list_strings['marker_image_list']['highway'] = 'हाइवे';
$app_list_strings['marker_image_list']['historical_quarter'] = 'ऐतिहासिक क्वार्टर';
$app_list_strings['marker_image_list']['home'] = 'घर';
$app_list_strings['marker_image_list']['hospital'] = 'अस्पताल';
$app_list_strings['marker_image_list']['hostel'] = 'छात्रावास';
$app_list_strings['marker_image_list']['hotel'] = 'होटल';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'होटल 1 स्टार';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'होटल 2 स्टार';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'होटल 3 स्टार';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'होटल 4 स्टार';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'होटल 5 स्टार';
$app_list_strings['marker_image_list']['info'] = 'जानकारी';
$app_list_strings['marker_image_list']['justice'] = 'न्याय';
$app_list_strings['marker_image_list']['lake'] = 'झील';
$app_list_strings['marker_image_list']['laundromat'] = 'धोने का मशीन';
$app_list_strings['marker_image_list']['left'] = 'बाएं';
$app_list_strings['marker_image_list']['left_then_down'] = 'बायें फिर नीचे';
$app_list_strings['marker_image_list']['left_then_up'] = 'बायें फिर ऊपर';
$app_list_strings['marker_image_list']['library'] = 'लाइब्रेरी';
$app_list_strings['marker_image_list']['lighthouse'] = 'लाइटहाउस';
$app_list_strings['marker_image_list']['liquor'] = 'शराब';
$app_list_strings['marker_image_list']['lock'] = 'लॉक';
$app_list_strings['marker_image_list']['main_road'] = 'मुख्य सड़क';
$app_list_strings['marker_image_list']['massage'] = 'मालिश';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'मोबाइल फ़ोन टावर';
$app_list_strings['marker_image_list']['modern_tower'] = 'आधुनिक टॉवर';
$app_list_strings['marker_image_list']['monastery'] = 'मठ';
$app_list_strings['marker_image_list']['monday'] = 'सोमवार';
$app_list_strings['marker_image_list']['monument'] = 'स्मारक';
$app_list_strings['marker_image_list']['mosque'] = 'मस्जिद';
$app_list_strings['marker_image_list']['motorcycle'] = 'मोटरसाइकिल';
$app_list_strings['marker_image_list']['museum'] = 'संग्रहालय';
$app_list_strings['marker_image_list']['music_live'] = 'संगीत लाइव';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'तेल पंप जैक';
$app_list_strings['marker_image_list']['pagoda'] = 'शिवालय';
$app_list_strings['marker_image_list']['palace'] = 'महल';
$app_list_strings['marker_image_list']['panoramic'] = 'पैनोरमिक';
$app_list_strings['marker_image_list']['park'] = 'पार्क';
$app_list_strings['marker_image_list']['park_and_ride'] = 'पार्क और सवारी';
$app_list_strings['marker_image_list']['parking'] = 'पार्किंग';
$app_list_strings['marker_image_list']['photo'] = 'तस्वीर';
$app_list_strings['marker_image_list']['picnic'] = 'पिकनिक';
$app_list_strings['marker_image_list']['places_unvisited'] = 'अप्रयुक्त स्थान';
$app_list_strings['marker_image_list']['places_visited'] = 'भ्रमण किये गये स्थान';
$app_list_strings['marker_image_list']['playground'] = 'खेल का मैदान';
$app_list_strings['marker_image_list']['police'] = 'पुलिस';
$app_list_strings['marker_image_list']['port'] = 'पोर्ट';
$app_list_strings['marker_image_list']['postal'] = 'डाक का';
$app_list_strings['marker_image_list']['power_line_pole'] = 'बिजली लाइन पोल';
$app_list_strings['marker_image_list']['power_plant'] = 'बिजली संयंत्र';
$app_list_strings['marker_image_list']['power_substation'] = 'पावर सबस्टेशन';
$app_list_strings['marker_image_list']['public_art'] = 'सार्वजनिक कला';
$app_list_strings['marker_image_list']['rain'] = 'बारिश';
$app_list_strings['marker_image_list']['real_estate'] = 'रियल एस्टेट';
$app_list_strings['marker_image_list']['regroup'] = 'पुनः समूहित करें';
$app_list_strings['marker_image_list']['resort'] = 'सहारा';
$app_list_strings['marker_image_list']['restaurant'] = 'भोजनालय';
$app_list_strings['marker_image_list']['restaurant_african'] = 'रेस्तरां अफ़्रीकी';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'रेस्तरां बारबेक्यू';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'रेस्तरां बुफ़े';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'रेस्तरां चीनी';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'रेस्तरां मछली';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'रेस्टोरेंट मछली चिप्स';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'रेस्तरां पेटू';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'रेस्तरां ग्रीक';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'रेस्तरां भारतीय';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'रेस्तरां इतालवी';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'रेस्तरां जापानी';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'रेस्तरां कबाब';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'रेस्तरां कोरियाई';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'रेस्तरां भूमध्यसागरीय';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'रेस्तरां मैक्सिकन';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'रेस्टोरेंट रोमांटिक';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'रेस्तरां थाई';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'रेस्तरां तुर्की';
$app_list_strings['marker_image_list']['right'] = 'दाएँ';
$app_list_strings['marker_image_list']['right_then_down'] = 'दाएँ फिर नीचे';
$app_list_strings['marker_image_list']['right_then_up'] = 'दाएँ फिर ऊपर';
$app_list_strings['marker_image_list']['saturday'] = 'शनिवार';
$app_list_strings['marker_image_list']['school'] = 'स्कूल';
$app_list_strings['marker_image_list']['shopping_mall'] = 'शॉपिंग मॉल';
$app_list_strings['marker_image_list']['shore'] = 'किनारा';
$app_list_strings['marker_image_list']['sight'] = 'दृश्य';
$app_list_strings['marker_image_list']['small_city'] = 'छोटे शहर';
$app_list_strings['marker_image_list']['snow'] = 'बर्फ';
$app_list_strings['marker_image_list']['spaceport'] = 'अन्तरिक्षतट';
$app_list_strings['marker_image_list']['speed_100'] = 'गति 100';
$app_list_strings['marker_image_list']['speed_110'] = 'गति 110';
$app_list_strings['marker_image_list']['speed_120'] = 'गति 120';
$app_list_strings['marker_image_list']['speed_130'] = 'गति 130';
$app_list_strings['marker_image_list']['speed_20'] = 'गति 20';
$app_list_strings['marker_image_list']['speed_30'] = 'गति 30';
$app_list_strings['marker_image_list']['speed_40'] = 'गति 40';
$app_list_strings['marker_image_list']['speed_50'] = 'गति 50';
$app_list_strings['marker_image_list']['speed_60'] = 'गति 60';
$app_list_strings['marker_image_list']['speed_70'] = 'गति 70';
$app_list_strings['marker_image_list']['speed_80'] = 'गति 80';
$app_list_strings['marker_image_list']['speed_90'] = 'गति 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'स्पीड हंप';
$app_list_strings['marker_image_list']['stadium'] = 'स्टेडियम';
$app_list_strings['marker_image_list']['statue'] = 'मूर्ति';
$app_list_strings['marker_image_list']['steam_train'] = 'स्टीम ट्रेन';
$app_list_strings['marker_image_list']['stop'] = 'रोकें';
$app_list_strings['marker_image_list']['stoplight'] = 'स्टॉपलाइट';
$app_list_strings['marker_image_list']['subway'] = 'सबवे';
$app_list_strings['marker_image_list']['sun'] = 'रवि';
$app_list_strings['marker_image_list']['sunday'] = 'रविवार';
$app_list_strings['marker_image_list']['supermarket'] = 'सुपरमार्केट';
$app_list_strings['marker_image_list']['synagogue'] = 'आराधनालय';
$app_list_strings['marker_image_list']['tapas'] = 'तपस';
$app_list_strings['marker_image_list']['taxi'] = 'टैक्सी';
$app_list_strings['marker_image_list']['taxiway'] = 'टैक्सीवे';
$app_list_strings['marker_image_list']['teahouse'] = 'चायख़ाना';
$app_list_strings['marker_image_list']['telephone'] = 'टेलीफोन';
$app_list_strings['marker_image_list']['temple_hindu'] = 'मंदिर हिन्दू';
$app_list_strings['marker_image_list']['terrace'] = 'छत';
$app_list_strings['marker_image_list']['text'] = 'सूत्र';
$app_list_strings['marker_image_list']['theater'] = 'थिएटर';
$app_list_strings['marker_image_list']['theme_park'] = 'थीम पार्क';
$app_list_strings['marker_image_list']['thursday'] = 'गुरुवार';
$app_list_strings['marker_image_list']['toilets'] = 'प्रसाधन';
$app_list_strings['marker_image_list']['toll_station'] = 'टोल स्टेशन';
$app_list_strings['marker_image_list']['tower'] = 'टॉवर';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'यातायात प्रवर्तन कैमरा';
$app_list_strings['marker_image_list']['train'] = 'रेलगाड़ी';
$app_list_strings['marker_image_list']['tram'] = 'ट्राम';
$app_list_strings['marker_image_list']['truck'] = 'ट्रक';
$app_list_strings['marker_image_list']['tuesday'] = 'मंगलवार';
$app_list_strings['marker_image_list']['tunnel'] = 'सुरंग';
$app_list_strings['marker_image_list']['turn_left'] = 'बांए मुड़िए';
$app_list_strings['marker_image_list']['turn_right'] = 'दांए मुड़िए';
$app_list_strings['marker_image_list']['university'] = 'विश्वविद्यालय';
$app_list_strings['marker_image_list']['up'] = 'उपर';
$app_list_strings['marker_image_list']['up_left'] = 'ऊपर बाएँ';
$app_list_strings['marker_image_list']['up_right'] = 'ऊपर दाएँ';
$app_list_strings['marker_image_list']['up_then_left'] = 'ऊपर फिर बाएं';
$app_list_strings['marker_image_list']['up_then_right'] = 'ऊपर फिर दाएँ';
$app_list_strings['marker_image_list']['vespa'] = 'वेस्पा';
$app_list_strings['marker_image_list']['video'] = 'वीडियो';
$app_list_strings['marker_image_list']['villa'] = 'विला';
$app_list_strings['marker_image_list']['water'] = 'पानी';
$app_list_strings['marker_image_list']['waterfall'] = 'झरना';
$app_list_strings['marker_image_list']['watermill'] = 'पनचक्की';
$app_list_strings['marker_image_list']['waterpark'] = 'वाटर पार्क';
$app_list_strings['marker_image_list']['watertower'] = 'पानी का टावर';
$app_list_strings['marker_image_list']['wednesday'] = 'बुधवार';
$app_list_strings['marker_image_list']['wifi'] = 'वाईफ़ाई';
$app_list_strings['marker_image_list']['wind_turbine'] = 'पवन टरबाइन';
$app_list_strings['marker_image_list']['windmill'] = 'विंडमिल';
$app_list_strings['marker_image_list']['winery'] = 'वाइनरी';
$app_list_strings['marker_image_list']['work_office'] = 'काम का कार्यालय';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'विश्व धरोहर स्थल';
$app_list_strings['marker_image_list']['zoo'] = 'चिड़ियाघर';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'कार्यालय से बाहर';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'एक बैठक में';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'पुनर्निर्धारित';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'कृपया पुनर्निर्धारित जानकारी दर्ज करें';
$app_strings['LBL_RESCHEDULE_DATE'] = 'तिथि:';
$app_strings['LBL_RESCHEDULE_REASON'] = 'कारण:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'कृपया करके मान्य तारिख चुनिए';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'कृपया एक कारण का चयन करें';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'पुनर्निर्धारित';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'कॉल प्रयास इतिहास';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'कॉल प्रयास';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'सुरक्षा सुइट प्रबंधन';
$app_strings['LBL_SECURITYGROUP'] = 'सुरक्षा समूह';
$app_strings['LBL_ROLE'] = 'भूमिका';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'आउटबाउंड ईमेल खाते';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'बाहरी OAuth कनेक्शन';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'बाहरी OAuth प्रदाता';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'स्थानांतरगमन';
$app_list_strings['moduleList']['Processes'] = 'प्रक्रियाओं';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'अतुल्यकालिक कार्य आइटम';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'प्रक्रियाओं';

//social
$app_strings['FACEBOOK_USER_C'] = 'फेसबुक';
$app_strings['TWITTER_USER_C'] = 'ट्विटर';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'सोशल फ़ीड विवरण';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'फ़िल्टर';

$app_strings['LBL_COLLECTION_TYPE'] = 'प्रकार';

$app_strings['LBL_ADD_TAB'] = 'टैब जोड़ें';
$app_strings['LBL_EDIT_TAB'] = 'टैब संपादित करें';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SUITECRM डैशबोर्ड';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'डैशबोर्ड का नाम दर्ज करें:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'स्तंभों की संख्या:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'क्या आप वाकई हटाना चाहते हैं';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'डैशबोर्ड?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'डैशबोर्ड पेज जोड़ें';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'वर्तमान डैशबोर्ड पृष्ठ हटाएँ';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'डैशबोर्ड पृष्ठ का नाम बदलें';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'कार्रवाई';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'कार्य',
    'Meetings' => 'बैठकें',
    'Calls' => 'कॉल',
    'Notes' => 'नोट्स',
    'Emails' => 'ईमेल'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'टेम्पलेट भाग संपादक';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "आपने उस फ़ील्ड से क्लिक करके उसे सहेजे बिना ही उसे संपादित कर दिया है। यदि आप अपना परिवर्तन खोना चाहते हैं तो ठीक क्लिक करें, या यदि आप संपादन जारी रखना चाहते हैं तो रद्द करें पर क्लिक करें";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "फ़ील्ड लोड करते समय कोई त्रुटि हुई। हो सकता है कि आपका सत्र समाप्त हो गया हो। कृपया इसे ठीक करने के लिए फिर से लॉग इन करें";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'काम करने के घंटे';
$app_list_strings['business_hours_list']['0'] = '12am';
$app_list_strings['business_hours_list']['1'] = '1am';
$app_list_strings['business_hours_list']['2'] = '2am';
$app_list_strings['business_hours_list']['3'] = '3am';
$app_list_strings['business_hours_list']['4'] = '4am';
$app_list_strings['business_hours_list']['5'] = '5am';
$app_list_strings['business_hours_list']['6'] = '6am';
$app_list_strings['business_hours_list']['7'] = '7am';
$app_list_strings['business_hours_list']['8'] = '8am';
$app_list_strings['business_hours_list']['9'] = '9am';
$app_list_strings['business_hours_list']['10'] = '10am';
$app_list_strings['business_hours_list']['11'] = '11am';
$app_list_strings['business_hours_list']['12'] = '12am';
$app_list_strings['business_hours_list']['13'] = '1pm';
$app_list_strings['business_hours_list']['14'] = '2pm';
$app_list_strings['business_hours_list']['15'] = '3pm';
$app_list_strings['business_hours_list']['16'] = '4pm';
$app_list_strings['business_hours_list']['17'] = '5pm';
$app_list_strings['business_hours_list']['18'] = '6pm';
$app_list_strings['business_hours_list']['19'] = '7pm';
$app_list_strings['business_hours_list']['20'] = '8pm';
$app_list_strings['business_hours_list']['21'] = '9pm';
$app_list_strings['business_hours_list']['22'] = '10pm';
$app_list_strings['business_hours_list']['23'] = '11pm';
$app_list_strings['day_list']['Monday'] = 'सोमवार';
$app_list_strings['day_list']['Tuesday'] = 'मंगलवार';
$app_list_strings['day_list']['Wednesday'] = 'बुधवार';
$app_list_strings['day_list']['Thursday'] = 'गुरुवार';
$app_list_strings['day_list']['Friday'] = 'शुक्रवार';
$app_list_strings['day_list']['Saturday'] = 'शनिवार';
$app_list_strings['day_list']['Sunday'] = 'रविवार';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'पत्र';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'विधिक';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'व्यक्तिचित्र';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'परिदृश्य';


$app_list_strings['moduleList']['SurveyResponses'] = 'सर्वेक्षण प्रतिक्रियाएँ';
$app_list_strings['moduleList']['Surveys'] = 'सर्वेक्षण';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'सर्वेक्षण प्रश्न प्रतिक्रियाएँ';
$app_list_strings['moduleList']['SurveyQuestions'] = 'सर्वेक्षण संबंधी प्रश्न';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'सर्वेक्षण प्रश्न विकल्प';
$app_list_strings['survey_status_list']['Draft'] = 'मसौदा';
$app_list_strings['survey_status_list']['Public'] = 'जनता';
$app_list_strings['survey_status_list']['Closed'] = 'बंद है';
$app_list_strings['surveys_question_type']['Text'] = 'सूत्र';
$app_list_strings['surveys_question_type']['Textbox'] = 'पाठ बॉक्स';
$app_list_strings['surveys_question_type']['Checkbox'] = 'चेक बॉक्स';
$app_list_strings['surveys_question_type']['Radio'] = 'रेडियो';
$app_list_strings['surveys_question_type']['Dropdown'] = 'ड्रॉप डाउन';
$app_list_strings['surveys_question_type']['Multiselect'] = 'मल्टीसिलेक्ट';
$app_list_strings['surveys_question_type']['Matrix'] = 'मैट्रिक्स';
$app_list_strings['surveys_question_type']['DateTime'] = 'दिनांक समय';
$app_list_strings['surveys_question_type']['Date'] = 'तारीख';
$app_list_strings['surveys_question_type']['Scale'] = 'पैमाना';
$app_list_strings['surveys_question_type']['Rating'] = 'रेटिंग';
$app_list_strings['surveys_matrix_options'][0] = 'संतुष्ट';
$app_list_strings['surveys_matrix_options'][1] = 'न संतुष्ट न ही असंतुष्ट';
$app_list_strings['surveys_matrix_options'][2] = 'असंतुष्ट';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'पुष्टि ऑप्ट इन लंबित, पुष्टि ऑप्ट इन नहीं भेजा गया';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'ईमेल भेजने की पुष्टि करना विफल रहा';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'पुष्टि ऑप्ट इन लंबित, पुष्टि ऑप्ट इन भेजा गया';
$app_strings['LBL_OPT_IN'] = 'चुना गया';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'पुष्टि की गई शामिल हुए';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'बाहर जाने का विकल्प चुना';
$app_strings['LBL_OPT_IN_INVALID'] = 'अमान्य';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'विकलांग',
    'opt-in' => 'में चुनें',
    'confirmed-opt-in' => 'पुष्टिकृत ऑप्ट इन'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'ऑप्ट इन न करें',
    'opt-in' => 'में चुनें',
    'confirmed-opt-in' => 'पुष्टिकृत ऑप्ट इन'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = '%s ईमेल पते(ओं) के लिए पुष्टि ऑप्ट-इन ईमेल को ईमेल कतार में जोड़ दिया गया है। ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = '%s ईमेल पते पर ईमेल भेजने में असमर्थ, क्योंकि वे ऑप्ट-इन नहीं हैं। ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s ईमेल पते में वैध आईडी नहीं है. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'दो कारक प्रमाणीकरण विफल';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'दो कारक प्रमाणीकरण कोड भेजा गया.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'दो कारक प्रमाणीकरण कोड भेजने में विफल.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'अपनी रुचि प्रस्तुत करने के लिए धन्यवाद।';

$app_strings['ERR_IP_CHANGE'] = 'आपके IP पते में महत्वपूर्ण परिवर्तन के कारण आपका सत्र समाप्त कर दिया गया';
$app_strings['ERR_RETURN'] = 'घर पर वापस';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'पासवर्ड अनुदान',
    'client_credentials' => 'ग्राहक क्रेडेंशियल',
    'implicit' => 'अंतर्निहित',
    'authorization_code' => 'प्राधिकरण संकेत - लिपि'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => 'मिनट',
    'hour' => 'घंटा',
    'day' => 'दिन',
    'week' => 'सप्ताह',
    'month' => 'महीने',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'खोज (नया)',
    'UnifiedSearch' => 'वैश्विक एकीकृत खोज (विरासत)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'व्यक्तिगत',
    'shared' => 'साझाकृत',
    'group' => 'समूह',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'कभी परीक्षण नहीं किया गया',
    'success' => 'जुड़े हुए',
    'failed' => 'असफल',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'प्रगति में',
    'success' => 'सफलता',
    'warning' => 'चेतावनी',
    'error' => 'गलती',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'सभी मीटिंग सिंक्रनाइज़ हो गईं।',
    'up_to_date' => 'सिंक्रनाइज़ करने के लिए कोई नई मीटिंग नहीं है।',
    'meetings_failed' => 'कुछ मीटिंग सिंक नहीं हो पाईं। लॉग चेक करें।',
    'sync_partial' => 'कुछ मीटिंग्स सिंक हो गईं। सीमाओं के कारण और भी मीटिंग्स लंबित हैं।',
    'sync_failed' => 'कोई मीटिंग सिंक्रोनाइज़ नहीं हुई। लॉग चेक करें।',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'JSON API त्रुटि';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'JSON API त्रुटि उत्पन्न हुई.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'एपीआई संस्करण: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'कृपया सुनिश्चित करें कि आप आवश्यक फ़ील्ड भरें';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'JSON API को अपेक्षा है कि अनुरोध का मुख्य भाग JSON होगा';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Json Api पेलोड अनुरोध को मान्य करने में असमर्थ';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Json Api पेलोड प्रतिक्रिया को सत्यापित करने में असमर्थ';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'JSON API संसाधन नहीं ढूँढ़ सकता';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'JSON API को "स्वीकार करें" हेडर application/vnd.api+json होने की अपेक्षा है';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'Json API को "Content-Type" हेडर application/vnd.api+json होने की अपेक्षा है';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'इस वेब ब्राउज़र के लिए अब डेस्कटॉप सूचनाएं सक्षम हैं।';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'इस वेब ब्राउज़र के लिए डेस्कटॉप नोटिफ़िकेशन अक्षम हैं। उन्हें फिर से सक्षम करने के लिए अपनी ब्राउज़र प्राथमिकताएँ उपयोग करें।';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'यह ब्राउजर डेस्कटॉप सूचनाओं का समर्थन नहीं करता है।';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'वहाँ एक त्रुटि थी। ';
$app_strings['LBL_CLICK_HERE'] = 'यहाँ क्लिक करें';
$app_strings['LBL_TO_CONTINUE'] = ' जारी रखने के लिए।';
$app_strings['LBL_OPT_OUT'] = 'ऑप्ट आउट';
$app_strings['LBL_INVALID_EMAIL'] = 'अमान्य';
$app_strings['LBL_PRIMARY'] = 'मुख्य';
$app_strings['LBL_EMAIL_ADDRESS'] = 'ईमेल पता';

$app_strings['IMAP_HANDLER_ERROR'] = 'त्रुटि: {error}; कुंजी थी: "{key}"।';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'ठीक: परीक्षण सेटिंग बदलकर "{key}" कर दी गई';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'अमान्य अनुरोध, "{var}" मान का उपयोग करें.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'अज्ञात त्रुटि हुई, कुंजी "{key}" सहेजी नहीं गई.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'परीक्षण सेटिंग मौजूद नहीं है.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'कुंजी प्राप्त नहीं हुई।';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'कुंजी सहेजने में त्रुटि.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'अज्ञात त्रुटि';
$app_strings['LBL_SEARCH_TITLE']                   = 'खोजें';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'इनपुट खोज मानदंड';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'खोजें';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'खोजें';
$app_strings['LBL_SEARCH_QUERY']                   = 'प्रश्न खोजना: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'प्रत्येक मॉड्यूल के परिणाम: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'इंजन: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'कुल परिणाम: ';
$app_strings['LBL_SEARCH_PREV'] = 'पिछला';
$app_strings['LBL_SEARCH_NEXT'] = 'आगे';
$app_strings['LBL_SEARCH_PAGE'] = 'पन्ना ';
$app_strings['LBL_SEARCH_OF'] = ' का ';
$app_strings['LBL_INSIGHTS'] = 'आंतरिक अवश्यक्ताए';
$app_strings['LBL_CHARTS'] = 'चार्ट्स';
$app_strings['LBL_CHART_NOT_FOUND'] = 'चार्ट नहीं मिला';
$app_strings['LBL_NO_DATA'] = 'कोई डेटा नहीं';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'मेटाडेटा प्राप्त करते समय त्रुटि हुई';
$app_strings['LBL_TOTAL'] = 'कुल';
$app_strings['LBL_ACTIONS'] = 'क्रियाएँ';
$app_strings['LBL_SELECT_SUBPANEL_BANNER'] = 'चुनें कि कौन से उपपैनल देखने हैं';
$app_strings['LBL_SELECT_ITEM'] = 'किसी आइटम का चयन करें';
$app_strings['LBL_ITEMS_SELECTED'] = 'चयनित वस्तुओं';
$app_strings['LBL_WIDGET_NOT_FOUND'] = 'विजेट नहीं मिला';
$app_strings['LBL_BAD_CONFIG'] = 'ग़लत कॉन्फ़िगरेशन';
$app_strings['LBL_CONFIG_BAD_CONTEXT'] = 'ग़लत कॉन्फ़िगरेशन: संदर्भ ठीक से कॉन्फ़िगर नहीं किया गया';
$app_strings['LBL_CONFIG_NO_CONFIG'] = 'ग़लत कॉन्फ़िगरेशन: कॉन्फ़िगरेशन मौजूद नहीं है';
$app_strings['LBL_CONFIG_NO_STATISTICS_KEY'] = 'गलत कॉन्फ़िगरेशन: सांख्यिकी कुंजी गायब है';
$app_strings['LBL_STATISTIC_ERROR'] = 'आंकड़े लोड करते समय त्रुटि';
$app_strings['LBL_STATISTIC_ERROR_DESC'] = 'आंकड़े लोड करते समय त्रुटि';
$app_strings['LBL_STATISTIC_ERROR_DESC_TOOLTIP'] = 'आंकड़े लोड करने में त्रुटि हुई। कृपया अपने व्यवस्थापक से संपर्क करें';
$app_strings['LBL_AVERAGE_CLOSED_WON_PER_YEAR'] = 'प्रति वर्ष औसत जीते गए अवसर';
$app_strings['LBL_OPPORTUNITIES_TOTAL'] = 'कुल अवसर मूल्य';
$app_strings['LBL_CASE_TOTAL_DAYS_OPEN'] = 'कुल खुले दिन';
$app_strings['LBL_DAYS_OPEN'] = 'खुले दिन';
$app_strings['LBL_DAYS_IN_SALE_STAGE'] = 'यह अवसर इस बिक्री चरण में कितने दिन(दिनों) से है';
$app_strings['LBL_STAT_DAYS'] = 'दिन';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'प्रति वर्ष बंद';
$app_strings['LBL_WAS_OPEN'] = 'यह मामला खुला था';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'यह मामला खुला है';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'प्रति खाता मामलों की संख्या';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'इस खाते के लिए कुल मामले';
$app_strings['LBL_NONE_OUTSTANDING'] = 'कोई नहीं';
$app_strings['LBL_VALIDATION_ERROR_REQUIRED'] = 'आवश्यक फ़ील्ड गुम है: {{fields.field.label}}';
$app_strings['LBL_VALIDATION_ERROR_ATTACHMENT'] = 'संलग्न(नों) फाइल मान्य नहीं है।';
$app_strings['LBL_VALIDATION_ERROR_CURRENCY_FORMAT'] = "अमान्य मुद्रा प्रारूप. अपेक्षित: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_INT_FORMAT'] = "अमान्य int प्रारूप. अपेक्षित: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_FLOAT_FORMAT'] = "अमान्य फ़्लोट प्रारूप. अपेक्षित: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATE_FORMAT'] = "अमान्य दिनांक प्रारूप. अपेक्षित: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATETIME_FORMAT'] = "अमान्य दिनांक-समय प्रारूप. अपेक्षित: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_UNSUBSCRIBE_LINK'] = "गैर-लेनदेन संबंधी ईमेल में अनसब्सक्राइब लिंक होना आवश्यक है। कृपया ऑप्ट आउट ट्रैकर जोड़ें,'{{ unsubscribe_link }}' पर क्लिक करें या आइकन चुनें: ";
$app_strings['LBL_VALIDATION_ERROR_REMOVE_UNSUBSCRIBE_LINK'] = "लेनदेन संबंधी ईमेल में अनसब्सक्राइब लिंक नहीं होना चाहिए। कृपया '{{ unsubscribe_link }}' हटा दें";
$app_strings['LBL_VALIDATION_ERROR_EMAIL_FORMAT'] = "ईमेल प्रारूप अमान्य है। अपेक्षित: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_PHONE_FORMAT'] = "फ़ोन प्रारूप अमान्य है.";
$app_strings['LBL_VALIDATION_ERROR_MIN'] = "अमान्य मान. मान '{{context.min}}' से बड़ा या बराबर होना चाहिए";
$app_strings['LBL_VALIDATION_ERROR_VERSIONING'] = "अमान्य प्रारूप। अपेक्षित: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_MAX'] = "अमान्य मान. मान '{{context.max}}' से छोटा या बराबर होना चाहिए";
$app_strings['LBL_MULTIPLE_PRIMARY_EMAIL_VALIDATION_ERROR'] = "केवल एक वैध ईमेल पते को ही प्राथमिक के रूप में चिह्नित किया जाना चाहिए";
$app_strings['LBL_DUPLICATE_EMAIL_VALIDATION_ERROR'] = "डुप्लिकेट ईमेल पते की अनुमति नहीं है";
$app_strings['LBL_NO_PRIMARY_EMAIL_VALIDATION_ERROR'] = "एक वैध ईमेल पते को प्राथमिक के रूप में चिह्नित किया जाना चाहिए";
$app_strings['LBL_NO_EM_ID'] = 'ईमेल मार्केटिंग आईडी प्राप्त करने में असमर्थ';
$app_strings['LBL_VALIDATION_ERRORS'] = 'सत्यापन त्रुटियाँ हैं, कार्रवाई करने में असमर्थ।';
$app_strings['LBL_LOADING_IN_PROGRESS'] = 'गणना अभी प्रगति पर है, कृपया पुनः प्रयास करने से पहले कुछ क्षण प्रतीक्षा करें।';
$app_strings['LBL_SELECT_EMAIL_FOR_TEST'] = 'कृपया लक्षित उपयोगकर्ता चुनें या ईमेल दर्ज करें';
$app_strings['LBL_TYPE_TO_SEARCH'] = 'खोजने के लिए लिखें...';
$app_strings['LBL_SEARCHING'] = 'खोजा जा रहा है...';
$app_strings['LBL_NOT_FOUND'] = 'नहीं मिला.';
$app_strings['LBL_SEARCH_ERROR'] = 'खोज त्रुटि.';
$app_strings['LBL_FOUND'] = 'मिला';
$app_strings['LBL_GET_RECORD_LIST_ERROR'] = 'रिकॉर्ड प्राप्त करते समय त्रुटि हुई';
$app_strings['LBL_NUMBER_OF_RECORDS'] = 'रिकार्डों की संख्या';
$app_strings['LBL_FORWARD_SLASH'] = '/';
$app_strings['LBL_CASES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_INVOICES_INSIGHT'] = ' {{fields.invoices.value}} ( {{fields.default.value}} )';
$app_strings['LBL_CONTRACT_RENEWAL_TOOLTIP'] = 'अगले अनुबंध नवीनीकरण की तिथि';
$app_strings['LBL_INVOICES_OVERDUE_TOOLTIP'] = 'अतिदेय चालानों की कुल संख्या';
$app_strings['LBL_ACTIVITIES_NEXT_DATE_TOOLTIP'] = 'अगली बातचीत की तिथि';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED_TOOLTIP'] = 'सबसे हाल ही में प्राप्त अभियान की तिथि';
$app_strings['LBL_OPEN_CASES_COUNT_TOOLTIP'] = 'खुले मामलों की कुल संख्या';
$app_strings['LBL_EVENTS_LAST_DATE_TOOLTIP'] = 'सबसे हालिया घटना की तारीख';
$app_strings['LBL_HISTORY_LAST_DATE_TOOLTIP'] = 'सबसे हालिया बातचीत की तारीख';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM_TOOLTIP'] = 'अवसरों का कुल योग';
$app_strings['LBL_QUOTES_EXPIRY_TOOLTIP'] = 'अगले कोट की समाप्ति की तिथि';
$app_strings['LBL_DEFAULT_TOTAL_TOOLTIP'] = 'रिकॉर्ड की कुल संख्या';
$app_strings['LBL_CONTRACT_RENEWAL'] = 'नवीनीकरण दिनांक';
$app_strings['LBL_INVOICES_OVERDUE'] = 'कुल अतिदेय';
$app_strings['LBL_ACTIVITIES_NEXT_DATE'] = 'अगली गतिविधि तिथि';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED'] = 'अंतिम बार भाग लिया';
$app_strings['LBL_OPEN_CASES_COUNT'] = 'खुले मामले';
$app_strings['LBL_EVENTS_LAST_DATE'] = 'अंतिम कार्यक्रम में भाग लिया';
$app_strings['LBL_HISTORY_LAST_DATE'] = 'अंतिम टचपॉइंट';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM'] = 'कुल मूल्य';
$app_strings['LBL_QUOTES_EXPIRY'] = 'अगली समाप्ति तिथि';
$app_strings['LBL_DEFAULT_TOTAL'] = 'कुल';
$app_strings['AOS_Contracts'] = 'अनुबंध';
$app_strings['AOS_Quotes'] = 'उद्धरण';
$app_strings['AOS_Invoices'] = 'बीजक';
$app_strings['LBL_PHOTO'] = 'तस्वीर';
$app_strings['LBL_CASE_UPDATES'] = 'केस अपडेट';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'केस अपडेट सबमिट किया गया';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'बनाएँ';
$app_strings['LBL_CLEAR_FILTER'] = 'फ़िल्टर साफ़ करें';
$app_strings['LBL_QUICK_FILTERS'] = 'त्वरित फ़िल्टर';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'फ़िल्टर सफलतापूर्वक सहेजा गया';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'फ़िल्टर आईडी परिभाषित नहीं है';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'क्या आप कार्रवाई जारी रखना चाहते हैं?';
$app_strings['LBL_SHOW_MORE'] = 'ज्यादा देखे';
$app_strings['LBL_SHOW_LESS'] = 'कम दिखाएँ';
$app_strings['LBL_LOAD_MORE'] = 'ज़्यादा लोड करें';
$app_strings['LBL_EMPTY'] = '-- खाली --';
$app_strings['LBL_OPERATOR'] = 'प्रचालक';
$app_strings['LBL_START'] = 'शुरु करें';
$app_strings['LBL_END'] = 'अंत';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'ख़राब कॉन्फ़िगरेशन';


$app_strings['LBL_ACTION_SUCCESS'] = 'कार्रवाई सफल';

$app_strings['LBL_YES'] = 'हाँ';
$app_strings['LBL_NO'] = 'नहीं';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'आरोही';
$app_list_strings['sort_order']['desc'] = 'अवरोही';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'लिंक';
$app_strings['LBL_LINK_UNLINK'] = 'लिंक करें / लिंक हटाएं';
$app_strings['LBL_SAVE'] = 'रखना';
$app_strings['LBL_UNLINK_RECORD'] = 'रिकॉर्ड अनलिंक करें';
$app_strings['LBL_DELETE_RECORD'] = 'रिकॉर्ड हटाएं';
$app_strings['LBL_EDIT_RECORD'] = 'रिकॉर्ड संपादित करें';
$app_strings['LBL_UNLINK_RELATIONSHIP_CONFIRM'] = 'क्या आप वाकई इस रिकॉर्ड को अनलिंक करना चाहते हैं? केवल संबंध ही अनलिंक किया जाएगा। रिकॉर्ड को हटाया नहीं जाएगा।';
$app_strings['LBL_UNLINK_RELATIONSHIP_SUCCESS'] = 'रिकॉर्ड सफलतापूर्वक अनलिंक किया गया.';
$app_strings['LBL_UNLINK_RELATIONSHIP_FAILED'] = 'इस रिकॉर्ड को अनलिंक करते समय एक त्रुटि हुई.';
$app_strings['LBL_ALL_RECORDS_UNLINKED'] = 'सभी रिकॉर्ड सफलतापूर्वक अनलिंक हो गए';
$app_strings['LBL_SOME_RECORDS_UNLINKED_FAILED'] = 'कुछ रिकॉर्ड को अनलिंक करने में समस्या आ रही है। अधिक जानकारी के लिए लॉग देखें।';
$app_strings['LBL_LINK_RELATIONSHIP_SUCCESS'] = 'रिश्ता सफलतापूर्वक जुड़ गया.';
$app_strings['LBL_LINK_RELATIONSHIP_FAILED'] = 'इस संबंध को जोड़ने में त्रुटि हुई.';
$app_strings['LBL_MODULE_NOT_FOUND'] = 'मॉड्यूल नहीं मिला.';
$app_strings['LBL_RECORD_NOT_FOUND'] = 'रिकॉर्ड लोड करने में असमर्थ';
$app_strings['LBL_FILE_NOT_FOUND'] = 'फ़ाइल लोड करने में असमर्थ';
$app_strings['LBL_RELATIONSHIP_LOAD_ERROR'] = 'संबंध लोड करने में असमर्थ';
$app_strings['LBL_NOT_LINKED'] = 'अनलिंक करने में असमर्थ. रिकॉर्ड लिंक नहीं हैं';
$app_strings['LBL_ACCESS_DENIED'] = 'ऐक्सेस डिनाइड';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_SUCCESS'] = 'रिकॉर्ड सफलतापूर्वक लक्ष्य सूची में जोड़ दिए गए.';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_FAILED'] = 'लक्ष्य सूची में रिकॉर्ड जोड़ते समय त्रुटि हुई.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_SUCCESS'] = 'संपर्क सफलतापूर्वक लक्ष्य सूची में जोड़े गए.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_FAILED'] = 'लक्ष्य सूची में संपर्क जोड़ते समय त्रुटि हुई.';
$app_strings['LBL_CHANGED_TO_TEXT'] = 'में परिवर्तित';
$app_strings['LBL_RECORD_CHANGED'] = 'रिकॉर्ड अपडेट किया गया';
$app_strings['LBL_CREATE'] = "बनाएँ";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'उन्नत खोज का उपयोग करें';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'बेसिक खोज का उपयोग करें';
$app_strings['LBL_NO_MODULE_SELECTED'] = 'कोई मॉड्यूल चयनित नहीं';
$app_strings['LBL_CLOSE_MENU'] = 'मेनू बंद करें';
$app_strings['LOGIN_INCORRECT'] = 'लॉगिन क्रेडेंशियल ग़लत हैं, कृपया पुनः प्रयास करें.';
$app_strings['LOGIN_TOO_MANY_FAILED'] = 'बहुत सारे लॉगिन प्रयास विफल हो गए, कृपया बाद में पुनः प्रयास करें।';

// PDF Engines
$app_strings['LBL_LEGACY_MPDF_ENGINE'] = 'विरासत MPDF इंजन ';
$app_strings['LBL_TCPDF_ENGINE'] = 'TCPDF इंजन';


$app_strings['ERR_INVALID_FILE_NAME'] = 'अमान्य फ़ाइल नाम:';
$app_strings['LBL_LOGGER_VALID_FILENAME_CHARACTERS'] = 'यह केवल अल्फ़ान्यूमेरिक अक्षर ही हो सकते हैं, साथ ही \'.\', \'-\' और \'_\' भी हो सकते हैं';
$app_strings['LBL_LOGGER_INVALID_FILENAME'] = 'आयात फ़ाइल का नाम अमान्य है';

$app_strings['LBL_PASSWORD_SET_NEW_VALUE_TO_RESET'] = 'पासवर्ड सेट करें। नया पासवर्ड सेट करने के लिए मान दर्ज करें।';
$app_strings['LBL_VALUE_SET_PLACEHOLDER'] = 'मान सेट करें। वर्तमान मान को ओवरराइड करने के लिए नया मान दर्ज करें।';

$app_strings['ERR_IMAP_OAUTH_CONNECTION_ERROR'] = 'इनबाउंड ईमेल सर्वर के साथ OAuth लॉगिन का उपयोग करके कनेक्ट करने में असमर्थ। कनेक्शन के लिए: ';
$app_strings['WARN_OAUTH_TOKEN_SESSION_EXPIRED'] = 'आपका IMAP OAuth सत्र समाप्त हो गया है, कृपया कनेक्शन में पुनः लॉगिन करें ';

$app_strings['ERR_OAUTH_CONNECTION_ERROR'] = 'OAuth लॉगिन का उपयोग करके कनेक्ट करने में असमर्थ। कनेक्शन के लिए: ';

$app_strings['LBL_KEY'] = 'कुँजी';
$app_strings['LBL_VALUE'] = 'मूल्य';
$app_strings['LBL_OPTIONAL'] = 'वैकल्पिक';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'वैकल्पिक. किसी विशिष्ट कनेक्शन स्ट्रिंग का उपयोग करने के लिए सेट करें';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'आउटबाउंड खाता';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'इनबाउंड खाता';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'सिस्टम खाता';
$app_strings['LBL_FROM_SYSTEM'] = 'सिस्टम से भेजें';
$app_strings['LBL_SIGNATURE'] = 'हस्ताक्षर';
$app_strings['LBL_NEW_NOTIFICATION'] = "आपके पास {{context.unread}} नई सूचनाएं हैं";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'पूरा हुआ';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'असफलताओं के साथ पूरा हुआ';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'असफल';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'देय तिथि: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'अधिसूचित: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'त्वरित कार्रवाई';
$app_strings['LBL_RELATIONSHIPS'] = 'रिश्ते';
$app_strings['LBL_SHOW_CC'] = 'सीसी दिखाएँ';
$app_strings['LBL_SHOW_BCC'] = 'बीसीसी दिखाएँ';
$app_strings['LBL_CC'] = 'प्रतिलिपि';
$app_strings['LBL_BCC'] = 'गुप्त प्रतिलिपि';
$app_strings['LNK_NEW_EMAIL'] = 'नया ईमेल';
$app_strings['LBL_INSERT_TEMPLATE'] = 'टेम्पलेट डालें';
$app_strings['LBL_MISSING_RECORD_DATA'] = 'रिकॉर्ड डेटा गुम है';
$app_strings['LBL_MISSING_FIELDS_DATA'] = 'लुप्त फ़ील्ड डेटा';
$app_strings['LBL_WRONG_MODULE_PROVIDED'] = 'गलत मॉड्यूल प्रदान किया गया';
$app_strings['LBL_NO_TEMPLATE_ID_PROVIDED'] = 'कोई टेम्पलेट आईडी प्रदान नहीं की गई';
$app_strings['LBL_TEMPLATE_NOT_FOUND'] = 'टेम्पलेट नहीं मिला';
$app_strings['LBL_EMAIL_MODAL_DYNAMIC_TITLE'] = 'नया ईमेल{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_EMAIL_MODAL_DRAFT_DYNAMIC_TITLE'] = 'मसौदा{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_CLOSE_EMAIL_MODAL'] = 'क्या आप वाकई इस ईमेल को हटाना चाहते हैं? (बदलाव मिटा दिए जाएंगे)';
$app_strings['LBL_RELATED_TO_DYNAMIC'] = '{{fields.parent_type.value|uppercase}}';
$app_strings['LBL_RELATED_TO'] = 'संदर्भ के';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_LABEL'] = '{{fields.smtp_from_name}}';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_SUB_LABEL'] = '{{fields.smtp_from_addr}}';
$app_strings['LBL_SMALL'] = 'छोटा';
$app_strings['LBL_MEDIUM'] = 'मध्यम';
$app_strings['LBL_NORMAL'] = 'सामान्य';
$app_strings['LBL_LARGE'] = 'बड़ा';
$app_strings['LBL_HUGE'] = 'विशाल';
$app_strings['LBL_DEFAULT'] = 'डिफॉल्ट';
$app_strings['LBL_APPLY'] = 'लागू करें';
$app_strings['LBL_INSERT_LINK_URL_DESCRIPTION'] = 'URL या ईमेल डालें:';
$app_strings['LBL_INSERT_LINK_PLACEHOLDER'] = 'e.g.: https://www.example.com';

$app_strings['LBL_COLOR_BLACK'] = 'काला';
$app_strings['LBL_COLOR_FIREBRICK'] = 'फायरब्रिक';
$app_strings['LBL_COLOR_RED'] = 'लाल';
$app_strings['LBL_COLOR_SALMON'] = 'सैमन';
$app_strings['LBL_COLOR_BLUSH'] = 'शर्म';
$app_strings['LBL_COLOR_DARK_RED'] = 'गहरा लाल';
$app_strings['LBL_COLOR_BROWN'] = 'भूरा';
$app_strings['LBL_COLOR_DARK_ORANGE'] = 'गहरा नारंगी';
$app_strings['LBL_COLOR_ORANGE'] = 'नारंगी';
$app_strings['LBL_COLOR_ANTIQUE_WHITE'] = 'पीले और सफेद रंग का मिश्रण';
$app_strings['LBL_COLOR_SADDLE_BROWN'] = 'ब्राउन जीन';
$app_strings['LBL_COLOR_GOLDENROD'] = 'गोल्डन रॉड';
$app_strings['LBL_COLOR_GOLD'] = 'सोना';
$app_strings['LBL_COLOR_YELLOW'] = 'पीला';
$app_strings['LBL_COLOR_LIGHT_YELLOW'] = 'पीली रोशनी';
$app_strings['LBL_COLOR_DARK_SLATE_GRAY'] = 'गहरा स्लेट ग्रे';
$app_strings['LBL_COLOR_DARK_GREEN'] = 'गहरा हरा';
$app_strings['LBL_COLOR_GREEN'] = 'हरा';
$app_strings['LBL_COLOR_LIME'] = 'नींबू';
$app_strings['LBL_COLOR_HONEYDEW'] = 'खरबूज़ा';
$app_strings['LBL_COLOR_TEAL'] = 'टील';
$app_strings['LBL_COLOR_TURQUOISE'] = 'फ़िरोज़ा';
$app_strings['LBL_COLOR_AQUA'] = 'पानी';
$app_strings['LBL_COLOR_PALE_TURQUOISE'] = 'हल्का फ़िरोज़ी';
$app_strings['LBL_COLOR_AZURE'] = 'नीला';
$app_strings['LBL_COLOR_NAVY_BLUE'] = 'गहरा नीला';
$app_strings['LBL_COLOR_MEDIUM_BLUE'] = 'मध्यम नीला';
$app_strings['LBL_COLOR_BLUE'] = 'नीला';
$app_strings['LBL_COLOR_LIGHT_BLUE'] = 'हल्का नीला';
$app_strings['LBL_COLOR_ALICE_BLUE'] = 'एलिस नीला';
$app_strings['LBL_COLOR_INDIGO'] = 'नील';
$app_strings['LBL_COLOR_PATRIARCH_PURPLE'] = 'पैट्रियार्क बैंगनी';
$app_strings['LBL_COLOR_VIOLET_PURPLE'] = 'आयलेट बैंगनी';
$app_strings['LBL_COLOR_PLUM'] = 'आलूबुखारा';
$app_strings['LBL_COLOR_LAVENDER'] = 'लैवेंडर';
$app_strings['LBL_COLOR_DIM_GRAY'] = 'हल्का भूरा';
$app_strings['LBL_COLOR_GRAY'] = 'भूरा';
$app_strings['LBL_COLOR_DARK_GRAY'] = 'अंधेरे भूरा';
$app_strings['LBL_COLOR_LIGHT_GRAY'] = 'हल्का भूरा';
$app_strings['LBL_COLOR_WHITE'] = 'सफेद';

$app_strings['LBL_BOLD'] = 'मोटा';
$app_strings['LBL_ITALIC'] = 'इटैलिक';
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'वेरिएबल डालें';
$app_strings['LBL_UNDERLINE'] = 'रेखांकित';
$app_strings['LBL_STRIKETHROUGH'] = 'आरपार काटें';
$app_strings['LBL_FONT_FACE'] = 'फ़ॉन्ट फ़ेस';
$app_strings['LBL_TEXT_SIZE'] = 'शब्दों का आकर';
$app_strings['LBL_TEXT_COLOR'] = 'शब्दों का रंग';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'शब्दों का हाइलाइट';
$app_strings['LBL_LINK'] = 'लिंक';
$app_strings['LBL_UNORDERED_LIST'] = 'अव्यवस्थित सूची';
$app_strings['LBL_ORDERED_LIST'] = 'क्रमबद्ध सूची';
$app_strings['LBL_QUOTE'] = 'उद्धरण';
$app_strings['LBL_UNQUOTE'] = 'गंदें शब्द बोलना';
$app_strings['LBL_ALIGN'] = 'संरेखित';
$app_strings['LBL_ALIGN_LEFT'] = 'बाएं';
$app_strings['LBL_ALIGN_CENTER'] = 'केंद्र';
$app_strings['LBL_ALIGN_RIGHT'] = 'दाएँ';
$app_strings['LBL_JUSTIFY'] = 'औचित्य';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'शब्दों की दिशा: बाएँ से दाएँ';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'शब्दों की दिशा: दाएं से बाएं';
$app_strings['LBL_CLEAR_FORMATTING'] = 'स्पष्ट स्वरूपण';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'सदस्यता रद्द करने का लिंक';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'टेक्स्ट को बाईं ओर इंडेंट करें';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'टेक्स्ट को दाईं ओर इंडेंट करें';

// Day and Time labels
$app_strings['LBL_SUN'] = 'रविवार';
$app_strings['LBL_MON'] = 'सोमवार';
$app_strings['LBL_TUE'] = 'मंगलवार';
$app_strings['LBL_WED'] = 'बुधवार';
$app_strings['LBL_THU'] = 'गुरुवार';
$app_strings['LBL_FRI'] = 'शुक्रवार';
$app_strings['LBL_SAT'] = 'शनिवार';
$app_strings['LBL_ALL'] = 'प्रतिदिन';
$app_strings['LBL_EVERY'] = 'प्रत्येक';
$app_strings['LBL_ON_THE'] = 'पर';
$app_strings['LBL_RANGE'] = 'को';
$app_strings['LBL_FROM'] = 'से';
$app_strings['LBL_AND'] = 'और';
$app_strings['LBL_MINS'] = 'न्यूनतम';
$app_strings['LBL_MINUTES'] = 'मिनट';
$app_strings['LBL_HOUR'] = 'घंटा';
$app_strings['LBL_HOUR_SING'] = 'घंटा';
$app_strings['LBL_OFTEN'] = 'जितनी बार संभव हो।';
$app_strings['LBL_MIN_MARK'] = 'मिनट चिह्न';
$app_strings['LBL_INBOUND_EMAIL'] = 'भीतर का ईमेल ';

$app_strings['LBL_LEGEND'] = 'दंतकथा';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'ईमेल मार्केटिंग अनियोजित नहीं है, इसे शेड्यूल नहीं किया जा सकता';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'गलत रिकॉर्ड आईडी';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'परीक्षण प्रविष्टियाँ हटा दी गईं।';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'ईमेल मार्केटिंग आईडी प्राप्त करने में असमर्थ';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'टेस्ट एंट्री हटाने में त्रुटि। अधिक जानकारी के लिए लॉग देखें';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'अनुभाग कुंजी परिभाषित नहीं है';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'क्या बाउंस ईमेल जैसी कोई चीज़ होती है?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'क्या आउटबाउंड ईमेल कनेक्टेड है?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'सेटिंग';

$app_strings['LBL_SEND_FROM_QUEUE_DYNAMIC_LABEL'] = '{{ fields.send-from-queue.value }}';
$app_strings['LBL_EMAIL_TO_QUEUE_DYNAMIC_LABEL'] = '{{ fields.email-to-queue.value }}';
$app_strings['LBL_POLL_BOUNCED_CAMPAIGN_DYNAMIC_LABEL'] = '{{ fields.pollMonitoredInboxesForBouncedCampaignEmails.value }}';

$app_strings['LBL_CRON_LINUX_DESC1_DYNAMIC'] = '{{ fields.desc1.value }}';
$app_strings['LBL_CRON_LINUX_DESC2_DYNAMIC'] = '{{ fields.desc2.value }}';
$app_strings['LBL_CRON_LINUX_DESC3_DYNAMIC'] = '{{ fields.desc3.value }}';
$app_strings['LBL_CRON_LINUX_DESC4_DYNAMIC'] = '{{ fields.desc4.value }}';
$app_strings['LBL_CRON_LINUX_DESC5_DYNAMIC'] = '{{ fields.desc5.value }}';
$app_strings['LBL_CRON_LINUX_DESC6_DYNAMIC'] = '{{ fields.desc6.value }}';
$app_strings['LBL_CRON_LINUX_DESC7_DYNAMIC'] = '{{ fields.desc7.value }}';
$app_strings['LBL_CRON_LINUX_DESC8_DYNAMIC'] = '{{ fields.desc8.value }}';

$app_strings['LBL_CRON_WIN_DESC1_DYNAMIC'] = '{{ fields.desc1.value }}';
$app_strings['LBL_CRON_WIN_DESC2_DYNAMIC'] = '{{ fields.desc2.value }}';
$app_strings['LBL_CRON_WIN_DESC3_DYNAMIC'] = '{{ fields.desc3.value }}';
$app_strings['LBL_CRON_WIN_DESC4_DYNAMIC'] = '{{ fields.desc4.value }}';
$app_strings['LBL_CRON_WIN_DESC5_DYNAMIC'] = '{{ fields.desc5.value }}';

$app_strings['LBL_CRON_LAST_RUN'] = 'अंतिम सफल संचालन';
$app_strings['LBL_CRON_LAST_USER_TO_RUN'] = 'शेड्यूलर चलाने वाला अंतिम उपयोगकर्ता';
$app_strings['LBL_LAST_RUN_VALUE'] = '{{ fields.lastRun.value }}';
$app_strings['LBL_LAST_USER_RUN_VALUE'] = '{{ fields.user.value }}';
$app_strings['LBL_RUN_USER_INVALID'] = 'यह उपयोगकर्ता `allowed_cron_users` कॉन्फ़िगरेशन सेटिंग का हिस्सा नहीं है। इसलिए पिछला रन सफल नहीं रहा';
$app_strings['LBL_SCHEDULERS_NEVER_RUN'] = 'शेड्यूलर कभी नहीं चलाए गए हैं।';
$app_strings['LBL_MARKETING_ITEMS_PER_RUN'] = 'अभियान विपणन आइटम प्रति रन';
$app_strings['LBL_EMAILS_PER_RUN'] = 'प्रति रन अभियान ईमेल';
$app_strings['LBL_TRACKERS_ENABLED'] = 'ट्रैकर्स सक्षम';
$app_strings['LBL_TRACKER_LINKS_ENABLED'] = 'ट्रैकर लिंक सक्षम किए गए';

$app_strings['LBL_MARKETING_ITEMS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_marketing_items_per_run.value }}';
$app_strings['LBL_EMAILS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_per_run.value }}';
$app_strings['LBL_EMAILS_MAX_RETRIES'] = 'अभियान ईमेल के लिए अधिकतम पुनः प्रयास';
$app_strings['LBL_EMAILS_MAX_RETRIES_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_max_retries.value }}';
$app_strings['LBL_EMAILS_THRESHOLD'] = 'अभियान ईमेल त्रुटि सीमा प्रति बैच';
$app_strings['LBL_EMAILS_THRESHOLD_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_threshold.value }}';
$app_strings['LBL_TRACKERS_ENABLED_DYNAMIC_LABEL'] = '{{ fields.trackers_enabled.value }}';
$app_strings['LBL_UNSUBSCRIBE'] = 'सदस्यता रद्द';
$app_strings['LBL_INACTIVE'] = 'निष्क्रिय';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'चार्ट और सबपैनल वर्तमान में टेस्ट ईमेल से उत्पन्न डेटा प्रदर्शित कर रहे हैं।';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'इस फ़ील्ड के लिए फ़ाइल संग्रहण प्रकार सेट नहीं किया गया है। फ़ाइल अपलोड करने में असमर्थ।';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'यह फ़ाइल संग्रहण प्रकार इस फ़ील्ड के लिए मान्य नहीं है। फ़ाइल अपलोड करने में असमर्थ।';
$app_strings['LBL_UPLOAD'] = 'अपलोड';
$app_strings['LBL_UPLOAD_FAILED'] = 'अपलोड विफल रहा, कृपया बाद में पुनः प्रयास करें';
$app_strings['LBL_UPLOADING'] = 'अपलोड हो रहा है';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'फ़ाइलों से अपलोड करें';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'दस्तावेज़ लगाओ';
$app_strings['LBL_FILE_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'फ़ाइल अपलोड करने के लिए उसे यहाँ क्लिक करें या ड्रैग करें';
$app_strings['LBL_ATTACHMENTS_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'फ़ाइल अपलोड करने के लिए उसे यहाँ ड्रैग और ड्रॉप करें';
$app_strings['LBL_SOME_ATTACHMENTS_FAILED'] = 'कुछ अटैचमेंट अपलोड नहीं हो पाए। अधिक जानकारी के लिए लॉग देखें।';
$app_strings['LBL_UPLOAD_IMAGE'] = 'तस्विर अपलोड करना';
$app_strings['LBL_DOWNLOAD_IMAGE'] = 'छवि डाउनलोड करें';
$app_strings['LBL_PREVIEW_IMAGE'] = 'पूर्वावलोकन छवि';
$app_strings['LBL_UPLOAD_IMAGE_DESCRIPTION'] = 'इमेज अपलोड करने के लिए उसे यहां क्लिक करें या ड्रैग करें';
$app_strings['LBL_INVALID_PROCESS_OPTIONS'] = 'प्रक्रिया के लिए अमान्य विकल्प। अधिक जानकारी के लिए लॉग देखें।';
$app_strings['LBL_TEMPORARY'] = 'अस्थायी';
$app_strings['LBL_MAX_FILE_SIZE_EXCEEDED'] = 'यह फ़ाइल अधिकतम अनुमत आकार से अधिक है।';
$app_strings['LBL_UNSUPPORTED_IMAGE_TYPE'] = 'यह इमेज टाइप समर्थित नहीं है।';
$app_strings['LBL_UNSUPPORTED_FILE_TYPE'] = 'यह फ़ाइल प्रकार समर्थित नहीं है।';
$app_strings['LBL_UNSUPPORTED_IMAGE_FILE_TYPE'] = 'इस प्रकार की छवि समर्थित नहीं है।';
$app_strings['LBL_MALWARE_DETECTED'] = 'अपलोड की गई फ़ाइल में मैलवेयर पाया गया है। अपलोड अस्वीकृत कर दिया गया है।';

$app_strings['LBL_DEFAULT_OUTBOUND_NOT_SET'] = 'डिफ़ॉल्ट आउटबाउंड ईमेल प्राप्त करने में असमर्थ';
$app_strings['LBL_SMTP_UNABLE_TO_CONNECT']='मौजूदा आउटबाउंड ईमेल सेटिंग्स के साथ SMTP सर्वर से कनेक्ट करना संभव नहीं है।';
$app_strings['LBL_DEFAULT_OUTBOUND_NOT_CONFIGURED'] = 'आउटबाउंड ईमेल खाता सही ढंग से कॉन्फ़िगर नहीं किया गया है।';

$app_strings['LBL_CRON_UNRECOMMENDED_USER'] = 'आप वर्तमान में रूट के रूप में चल रहे हैं, यह अनुशंसित नहीं है, क्या आप जारी रखना चाहेंगे (y,n)? ';
$app_strings['LBL_UNKNOWN_USER'] = 'अज्ञात उपयोगकर्ता';

$app_strings['LBL_DRAFTS'] = 'ड्राफ्ट्स';
$app_strings['LBL_DRAFT_ITEM_LAST_MODIFIED'] = '{{fields.date_modified.value}}';
$app_strings['LBL_DRAFT_ITEM_TO_EMPTY'] = 'कोई प्राप्तकर्ता(ओं) नहीं';
$app_strings['LBL_DRAFT_ITEM_TO'] = '{{fields.to_addrs_names.valueList|filter:primary=true:attributeKey=name}}';
$app_strings['LBL_DRAFT_ITEM_TO_ICON'] = '{{fields.to_icon_type.value}}';
$app_strings['LBL_DRAFTS_TOTAL'] = '{{fields.count.value}}';
$app_strings['LBL_DRAFTS_DELETED_SUCCESSFULLY'] = 'ड्राफ्ट सफलतापूर्वक हटा दिए गए।';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'ड्राफ्ट सफलतापूर्वक हटा दिया गया।';
$app_strings['LBL_DRAFTS_DELETED_UNSUCCESSFULLY'] = 'ड्राफ्ट सफलतापूर्वक डिलीट नहीं हुए। अधिक जानकारी के लिए लॉग देखें।';
$app_strings['LBL_DRAFT_DELETED_UNSUCCESSFULLY'] = 'ड्राफ्ट सफलतापूर्वक डिलीट नहीं हुआ। अधिक जानकारी के लिए लॉग देखें।';
$app_strings['LBL_OPEN_DRAFT'] = 'ओपन ड्राफ्ट';
$app_strings['LBL_DELETE_DRAFT'] = 'प्रारूप हटाएँ';
$app_strings['LBL_UNABLE_TO_GET_DRAFT_ID'] = 'ड्राफ्ट आईडी प्राप्त करने में असमर्थ।';
$app_strings['LBL_UNABLE_TO_DELETE_DRAFT'] = 'प्रारूप डिलीट करने में असमर्थ।';
$app_strings['LBL_EMAIL_NOT_DRAFT'] = 'ईमेल अब ड्राफ्ट नहीं है।';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'ड्राफ्ट सफलतापूर्वक हटा दिया गया।';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'आप किसी दस्तावेज़ के नवीनतम संस्करण को हटा नहीं सकते।';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'संशोधन को हटाने के लिए दस्तावेज़ नहीं मिल रहा है, कोई दस्तावेज़ आईडी प्रदान नहीं की गई है।';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'हटाने के लिए दस्तावेज़ संशोधन नहीं मिल पा रहा है, कोई रिकॉर्ड आईडी प्रदान नहीं की गई है।';
$app_strings['LBL_DELETE_REVISION_CONFIRM'] = 'क्या आप वाकई इस संशोधन को हटाना चाहते हैं?';
$app_strings['LBL_DOCUMENT_NOT_FOUND'] = 'दस्तावेज़ नहीं मिला।';
$app_strings['LBL_EMAIL_ATTACHMENT_DOCUMENT_DELETED'] = 'एक या अधिक संलग्न दस्तावेज़ हटा दिए गए हैं और उन्हें भेजा नहीं जा सकता है।';
$app_strings['LBL_EMAIL_ATTACHMENT_NOT_ACCESSIBLE'] = 'आपके पास एक या अधिक संलग्नकों तक पहुँच नहीं है, इसलिए ईमेल नहीं भेजा गया।';

$app_strings['LBL_DISMISS_INVALID_STATUS'] = 'जब तक यह रिकॉर्ड प्रक्रियाधीन है, इसे खारिज नहीं किया जा सकता।';
$app_strings['LBL_DISMISS_FAILED'] = 'बंद करने में विफल। कृपया पुनः प्रयास करें।';
$app_strings['LBL_RERUN_NOT_ELIGIBLE'] = 'यह रिकॉर्ड पुनः चलाने के योग्य नहीं है। हो सकता है कि यह विफलताओं के कारण पूरा न हुआ हो या पुनः चलाने की सुविधा उपलब्ध न हो।';
$app_strings['LBL_RETRY_FAILED_NOT_ELIGIBLE'] = 'यह रिकॉर्ड पुनः प्रयास के लिए योग्य नहीं है। हो सकता है कि यह विफलताओं के साथ पूरा न हुआ हो या पुनः प्रयास समर्थित न हो।';
$app_strings['LBL_ASYNC_TASK_UNSUPPORTED_MODULE'] = 'यह मॉड्यूल एसिंक्रोनस टास्क एक्शन को सपोर्ट नहीं करता है।';
$app_strings['LBL_RERUN_SUCCESS'] = 'कार्य को पुनः कतार में डाल दिया गया है और यह शुरू से फिर से शुरू होगा।';
$app_strings['LBL_RETRY_FAILED_SUCCESS'] = 'असफल आइटमों को प्रोसेसिंग के लिए दोबारा कतार में डाल दिया गया है।';

$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_SIBLING_RUNNING'] = '"गूगल कैलेंडर उपयोगकर्ता सिंक माइग्रेट करें" प्रक्रिया लंबित/चल रही होने के कारण इस माइग्रेशन को नहीं चलाया जा सकता है।';
$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_USERS_SIBLING_RUNNING'] = 'जब तक "गूगल कैलेंडर सिंक माइग्रेट करें" प्रक्रिया लंबित/चल रही है, तब तक यह माइग्रेशन नहीं चलाया जा सकता है।';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'आप किसी दस्तावेज़ के नवीनतम संस्करण को हटा नहीं सकते।';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'संशोधन को हटाने के लिए दस्तावेज़ नहीं मिल रहा है, कोई दस्तावेज़ आईडी प्रदान नहीं की गई है।';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'हटाने के लिए दस्तावेज़ संशोधन नहीं मिल पा रहा है, कोई रिकॉर्ड आईडी प्रदान नहीं की गई है।';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'आप किसी दस्तावेज़ के नवीनतम संस्करण को हटा नहीं सकते।';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'संशोधन को हटाने के लिए दस्तावेज़ नहीं मिल रहा है, कोई दस्तावेज़ आईडी प्रदान नहीं की गई है।';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'हटाने के लिए दस्तावेज़ संशोधन नहीं मिल पा रहा है, कोई रिकॉर्ड आईडी प्रदान नहीं की गई है।';

$app_list_strings['email_import_timeframe_start_dom'] = [
    '-1 year' => '1 साल',
    '-6 months' => '6 महीने',
    '-3 months' => '3 महीने',
    '-30 days' => '30 दिन',
    '-15 days' => '15 दिन',
    '-5 days' => '5 दिन',
    '-1 days' => '1 दिन',
    '0 days' => '0 दिन',
];

$app_strings['LBL_NOT_AUTHORIZED'] = 'अधिकृत नहीं हैं';

$app_strings['LBL_AUTOFILL_MISSING_RELATE_MODULE'] = 'ऑटोफ़िल विफल: संबंधित मॉड्यूल कॉन्फ़िगर नहीं है।';
$app_strings['LBL_AUTOFILL_MISSING_RELATE_ID'] = 'ऑटोफ़िल विफल: कोई संबंधित रिकॉर्ड चयनित नहीं है।';
$app_strings['LBL_AUTOFILL_MISSING_UPDATE_FIELDS'] = 'ऑटोफ़िल विफल: अपडेट के लिए कोई फ़ील्ड कॉन्फ़िगर नहीं है।';

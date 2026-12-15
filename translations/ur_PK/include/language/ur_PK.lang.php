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
    'language_pack_name' => 'اردو (پاکستان) - ur_PK (Urdu)',
    'moduleList' => array(
        'Home' => 'شروع',
        'ResourceCalendar' => 'جنتری وسائل ',
        'Contacts' => 'Contacts',
        'Accounts' => 'Accounts',
        'Alerts' => 'انتبا',
        'Opportunities' => 'مواقعے',
        'Cases' => 'معاملے',
        'Notes' => 'خطوط',
        'Calls' => 'کال',
        'TemplateSectionLine' => 'سانچہ حصے لائن',
        'Calls_Reschedule' => 'کالزکا نظام الاوقات تبدیل',
        'Emails' => 'ای میلز',
        'EAPM' => 'بیرونی API ماڈیول',
        'Meetings' => 'ملاقات',
        'Tasks' => 'کام',
        'Calendar' => 'کیلنڈر',
        'Leads' => 'Leads',
        'Currencies' => 'کرنسیاں',
        'Activities' => 'Activities',
        'Bugs' => 'مسئلے',
        'Feeds' => 'آر ایس ایس',
        'iFrames' => 'میری جگہیں',
        'TimePeriods' => 'وقت کی مدت',
        'ContractTypes' => 'معاہدے کی اقسام',
        'Schedulers' => 'زمان بند',
        'Project' => 'Projects',
        'ProjectTask' => 'منصوبے کے کام',
        'Campaigns' => 'مہمات',
        'CampaignLog' => 'مہمات کی فہرست',
        'Documents' => 'Documents',
        'DocumentRevisions' => 'دستاویزی نظرثانیاں',
        'Connectors' => 'جوڑنے والا',
        'Roles' => 'کردار',
        'Notifications' => 'آگاہییاں',
        'Sync' => 'ہم آہنگی',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'صارفین',
        'Employees' => 'ملازمین',
        'Administration' => 'Administration',
        'ACLRoles' => 'Roles',
        'InboundEmail' => 'Inbound Email Accounts',
        'Releases' => 'صادرات',
        'Prospects' => 'اہداف',
        'Queues' => 'انتظار کی صف',
        'EmailMarketing' => 'ای میل مارکیٹنگ',
        'EmailTemplates' => 'ای میل - سانچے',
        'ProspectLists' => 'اہداف - فہرست',
        'SavedSearch' => 'محفوظ تلاش',
        'UpgradeWizard' => 'درجہ افزوں مددگار',
        'Trackers' => 'سراغ گیر',
        'TrackerSessions' => 'سراغ گیرکےاجلاس',
        'TrackerQueries' => 'سراغ گیرکی طلبیں',
        'FAQ' => 'FAQ',
        'Newsletters' => 'خبرنامه',
        'SugarFeed' => 'شمولیت SuiteCRM',
        'SugarFavorites' => 'پسندیدہ',

        'OAuthKeys' => 'OAuth صارف چابیاں',
        'OAuthTokens' => 'OAuth کا ٹوکن',
        'OAuth2Clients' => 'اوتھ صارفین',
        'OAuth2Tokens' => 'OAuth Tokens',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Home',
        'Dashboard' => 'ڈیش بورڈ',
        'Contacts' => 'رابطہ',
        'Accounts' => 'کهاتے',
        'Opportunities' => 'موقع',
        'Cases' => 'معاملہ',
        'Notes' => 'خط',
        'Calls' => 'کال',
        'Emails' => 'ای میل',
        'EmailTemplates' => 'ای میل سانچہ',
        'Meetings' => 'ملاقات',
        'Tasks' => 'کام',
        'Calendar' => 'Calendar',
        'Leads' => 'ممکنہ گاہک',
        'Activities' => 'سرگرمی',
        'History' => 'تاریخ',
        'Bugs' => 'مسئلہ',
        'KBDocuments' => 'KBDocument',
        'Feeds' => 'RSS',
        'iFrames' => 'My Sites',
        'TimePeriods' => 'وقت کا دورانیہ',
        'Project' => 'منصوبہ',
        'ProjectTask' => 'منصوبے کے کام',
        'Prospects' => 'ہدف',
        'Campaigns' => 'مہم',
        'Documents' => 'دستاویز',
        'Sync' => 'Sync',
        'Users' => 'صارف',
        'SugarFavorites' => 'SuiteCRM Favorites',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'جی ہاں',
        '2' => 'نہيں',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Analyst',
        'Competitor' => 'Competitor',
        'Customer' => 'Customer',
        'Integrator' => 'Integrator',
        'Investor' => 'Investor',
        'Partner' => 'Partner',
        'Press' => 'Press',
        'Prospect' => 'Prospect',
        'Reseller' => 'Reseller',
        'Other' => 'Other',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'ملبوسات',
        'Banking' => 'بینکاری',
        'Biotechnology' => 'حیاتی طرزیات',
        'Chemicals' => 'کیمیکل',
        'Communications' => 'مواصلات',
        'Construction' => 'تعمیر',
        'Consulting' => 'مشوره گیر',
        'Education' => 'تعلیم',
        'Electronics' => 'الیکٹرانکس',
        'Energy' => 'توانائی',
        'Engineering' => 'انجینئرنگ',
        'Entertainment' => 'تفریح',
        'Environmental' => 'ماحولیاتی',
        'Finance' => 'فنانس',
        'Government' => 'حکومت',
        'Healthcare' => 'صحت کی دیکھ بھال',
        'Hospitality' => 'مہمان نوازی',
        'Insurance' => 'انشورنس',
        'Machinery' => 'مشینری',
        'Manufacturing' => 'مینوفیکچرنگ',
        'Media' => 'ذراۂع ابلاغ',
        'Not For Profit' => 'منافع کے لئے نہیں',
        'Recreation' => 'دوبارہ پیداوار',
        'Retail' => 'پرچون',
        'Shipping' => 'شپنگ',
        'Technology' => 'ٹیکنالوجی',
        'Telecommunications' => 'ٹیلی مواصلات',
        'Transportation' => 'نقل و حمل',
        'Utilities' => 'افادیت',
        'Other' => 'Other',
    ),
    'lead_source_default_key' => 'خود پیدا ہوا',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'ٹھنڈا پیغام',
        'Existing Customer' => 'موجودہ گاہک',
        'Self Generated' => 'خود پیدا ہوا',
        'Employee' => 'ملازم',
        'Partner' => 'Partner',
        'Public Relations' => 'عام تعلقات',
        'Direct Mail' => 'براہ راست میل',
        'Conference' => 'مشاورت',
        'Trade Show' => 'تجارتی میلہ',
        'Web Site' => 'ویب سائٹ',
        'Word of mouth' => 'منہ کے الفاظ',
        'Email' => 'Email',
        'Campaign' => 'Campaign',
        'Other' => 'Other',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'موجودہ کاروبار',
        'New Business' => 'نیا کاروبار',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'آمدنی',
        'Investment' => 'سرمایہ کاری',
        'Expected_Revenue' => 'متوقع آمدنی',
        'Budget' => 'میزانیہ',

    ),
    'subpanel_pagination_type' => [
        'pagination' => 'Pagination',
        'load-more' => 'Load More'
    ],
    'listview_pagination_type' => [
        'pagination' => 'Pagination',
        'load-more' => 'Load More'
    ],
    'record_modal_pagination_type' => [
        'pagination' => 'Pagination',
        'load-more' => 'Load More'
    ],
    //Note:  do not translate opportunity_relationship_type_default_key
//       it is the key for the default opportunity_relationship_type_dom value
    'opportunity_relationship_type_default_key' => 'بنیادی فیصلے بنانے والے',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'بنیادی فیصلے بنانے والے',
        'Business Decision Maker' => 'کاروباری فیصلہ ساز',
        'Business Evaluator' => 'کاروبار کا جائزہ لینے والا',
        'Technical Decision Maker' => 'تکنیکی فیصلہ ساز',
        'Technical Evaluator' => 'تکنیکی جائزہ لینے والا',
        'Executive Sponsor' => 'عامِل اسپانسر',
        'Influencer' => 'اثر و رسوخ',
        'Other' => 'Other',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'بنیادی رابطہ',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'بنیادی رابطہ',
        'Alternate Contact' => 'متبادل رابطہ',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'جال 15',
        'Net 30' => 'جال 30',
    ),
    'sales_stage_default_key' => 'متوقع',
    'sales_stage_dom' => array(
        'Prospecting' => 'متوقع',
        'Qualification' => 'قابلیت',
        'Needs Analysis' => 'تجزیہ کی ضرورت ہے',
        'Value Proposition' => 'قدر منصوبہ',
        'Id. Decision Makers' => 'فیصلہ سازوں کی شناخت',
        'Perception Analysis' => 'تصور کا تجزیہ',
        'Proposal/Price Quote' => 'تجویز/قیمت حواله',
        'Negotiation/Review' => 'مذاکرات/ جائزہ',
        'Closed Won' => 'ختم جیت گئے',
        'Closed Lost' => 'ختم هار گئے',
    ),
    'sales_probability_dom' => // keys must be the same as sales_stage_dom
        array(
            'Prospecting' => '10',
            'Qualification' => '20',
            'Needs Analysis' => '25',
            'Value Proposition' => '30',
            'Id. Decision Makers' => '40',
            'Perception Analysis' => '50',
            'Proposal/Price Quote' => '65',
            'Negotiation/Review' => '80',
            'Closed Won' => '100',
            'Closed Lost' => '0',
        ),
    'activity_dom' => array(
        'Call' => 'Call',
        'Meeting' => 'Meeting',
        'Task' => 'Task',
        'Email' => 'Email',
        'Note' => 'Note',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'محترم.',
        'Ms.' => 'محترمۃ.',
        'Mrs.' => 'مسز.',
        'Miss' => 'یاد',
        'Dr.' => 'ڈاکٹر.',
        'Prof.' => 'پروفیسر.',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Pretty URL (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 منٹ پہلے',
        300 => '5 منٹ پہلے',
        600 => '10 منٹ پہلے',
        900 => '15 منٹ پہلے',
        1800 => '30 منٹ پہلے',
        3600 => '1 گھنٹے پہلے',
        7200 => 'دو گھنٹے پہلے',
        10800 => '3 گھنٹے پہلے',
        18000 => '5 گھنٹے پہلے',
        86400 => '1 دن پہلے',
    ),

    // snooze for alerts
    'snooze_alert_timer' => array(
        60 => 'Snooze for 1 minute',
        300 => 'Snooze for 5 minutes',
        600 => 'Snooze for 10 minutes',
        900 => 'Snooze for 15 minutes',
        1800 => 'Snooze for 30 minutes',
        3600 => 'Snooze for 1 hour',
        7200 => 'Snooze for 2 hours',
        10800 => 'Snooze for 3 hours',
        18000 => 'Snooze for 5 hours',
        86400 => 'Snooze for 1 day',
    ),

    'snooze_alert_timer_simple' => array(
        60 => '1 min',
        300 => '5 mins',
        600 => '10 mins',
        900 => '15 mins',
        1800 => '30 mins',
        3600 => '1 گھنٹہ',
        7200 => '2 گھنٹے',
        10800 => '2 گھنٹے',
        18000 => '5 hours',
        86400 => '1 دن',
    ),

    'task_priority_default' => 'درمیانہ',
    'task_priority_dom' => array(
        'High' => 'High',
        'Medium' => 'درمیانہ',
        'Low' => 'Low',
    ),
    'task_status_default' => 'شروع نہیں کیا',
    'task_status_dom' => array(
        'Not Started' => 'شروع نہیں کیا',
        'In Progress' => 'پیش رفت میں',
        'Completed' => 'مکمل',
        'Pending Input' => 'Pending Input',
        'Deferred' => 'ملتوی',
    ),
    'meeting_status_default' => 'Planned',
    'meeting_status_dom' => array(
        'Planned' => 'Planned',
        'Held' => 'منعقد',
        'Not Held' => 'منعقد نہیں کیا',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'WebEx',
    ),
    'meeting_type_dom' => array(
        'Other' => 'Other',
        'Sugar' => 'SuiteCRM',
    ),
    'call_status_default' => 'Planned',
    'call_status_dom' => array(
        'Planned' => 'Planned',
        'Held' => 'Held',
        'Not Held' => 'Not Held',
    ),
    'call_direction_default' => 'Outbound',
    'call_direction_dom' => array(
        'Inbound' => 'اندرونی',
        'Outbound' => 'Outbound',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'نئی',
        'Assigned' => 'معینہ',
        'In Process' => 'عمل میں',
        'Converted' => 'تبدیل',
        'Recycled' => 'دوبارہ کار آمد بنانا',
        'Dead' => 'مرا ہوا',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'High',
        'P2' => 'درمیانہ',
        'P3' => 'Low',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'باقاعدہ صارف',
        'Administrator' => 'منتظم',
    ),
    'user_status_dom' => array(
        'Active' => 'فعال',
        'Inactive' => 'غیر فعال ہے',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'ای میل کوڈ',
    ),
    'employee_status_dom' => array(
        'Active' => 'فعال',
        'Terminated' => 'ختم ہوجانا',
        'Leave of Absence' => 'غفلت کو چھوڑ دو',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'ایم ایس این',
        'Yahoo!' => 'یاہو!',
        'AOL' => 'اے او ایل',
    ),
    'project_task_priority_options' => array(
        'High' => 'High',
        'Medium' => 'درمیانہ',
        'Low' => 'Low',
    ),
    'project_task_priority_default' => 'درمیانہ',

    'project_task_status_options' => array(
        'Not Started' => 'شروع نہیں کیا',
        'In Progress' => 'In Progress',
        'Completed' => 'Completed',
        'Pending Input' => 'Pending Input',
        'Deferred' => 'Deferred',
    ),
    'project_task_utilization_options' => array(
        '0' => 'کوئی نہیں',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Draft',
        'In Review' => 'نظرثانی میں',
        'Underway' => 'شروع کر دیا اور جاری ہے',
        'On_Hold' => 'انتظار پر',
        'Completed' => 'Completed',
    ),
    'project_status_default' => 'Draft',

    'project_duration_units_dom' => array(
        'Days' => 'دن',
        'Hours' => 'گھنٹے',
    ),

    'activity_status_type_dom' => array(
        '' => '--کچھ بھی نہیں--',
        'active' => 'فعال',
        'inactive' => 'غیر فعال ہے',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Accounts',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Account',
        'Opportunities' => 'Opportunity',
        'Cases' => 'Case',
        'Leads' => 'Lead',
        'Contacts' => 'Contact', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Bug',
        'Project' => 'Project',

        'Prospects' => 'Target',
        'ProjectTask' => 'Project Task',

        'Tasks' => 'Task',

        'AOS_Contracts' => 'معاہدہ',
        'AOS_Invoices' => 'انوائس',
        'AOS_Quotes' => 'حوصلہ قطار',
        'AOS_Products' => 'مصنوعات',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Account',
        'Contacts' => 'Contact',
        'Opportunities' => 'Opportunity',
        'Campaigns' => 'Campaign',
        'Tasks' => 'Task',
        'Emails' => 'Email',

        'Bugs' => 'Bug',
        'Project' => 'Project',
        'ProjectTask' => 'Project Task',
        'Prospects' => 'Target',
        'Cases' => 'Case',
        'Leads' => 'Lead',

        'Meetings' => 'Meeting',
        'Calls' => 'Call',

        'AOS_Contracts' => 'ٹھیکہ',
        'AOS_Invoices' => 'انوائس',
        'AOS_Quotes' => 'حوصلہ قطار',
        'AOS_Products' => 'مصنوعات',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Account',
        'Contacts' => 'Contact',
        'Tasks' => 'Task',
        'Opportunities' => 'Opportunity',

        'Bugs' => 'Bug',
        'Cases' => 'Case',
        'Leads' => 'Lead',

        'Project' => 'Project',
        'ProjectTask' => 'Project Task',

        'Prospects' => 'Target',

        'AOS_Contracts' => 'ٹھیکہ',
        'AOS_Invoices' => 'انوائس',
        'AOS_Quotes' => 'حوصلہ قطار',
        'AOS_Products' => 'مصنوعات',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'حوالہ جات',
        'AOS_Invoices' => 'تِجارتی سامان کی فہرِست',
        'AOS_Contracts' => 'معاہدے',
    ),
    'issue_priority_default_key' => 'درمیانہ',
    'issue_priority_dom' => array(
        'Urgent' => 'بہت لازمی',
        'High' => 'High',
        'Medium' => 'درمیانہ',
        'Low' => 'Low',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'تسلیم کرنا',
        'Duplicate' => 'بالکل کسی اور کی طرح',
        'Closed' => 'کھلا نہیں',
        'Out of Date' => 'تاریخ گزر گۂی',
        'Invalid' => 'درست نہیں',
    ),

    'issue_status_default_key' => 'نئی',
    'issue_status_dom' => array(
        'New' => 'نئی',
        'Assigned' => 'معینہ',
        'Closed' => 'کھلا نہیں',
        'Pending' => 'جب تک (کچھ) ہوتا ہے',
        'Rejected' => 'ناقابل قبول',
    ),

    'bug_priority_default_key' => 'درمیانہ',
    'bug_priority_dom' => array(
        'Urgent' => 'نہایت ضروری',
        'High' => 'High',
        'Medium' => 'درمیانہ',
        'Low' => 'Low',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'تسلیم کرنا',
        'Duplicate' => 'بالکل کسی اور کی طرح',
        'Fixed' => 'ایک دام',
        'Out of Date' => 'تاریخ گزر گۂی',
        'Invalid' => 'درست نہیں',
        'Later' => 'بعد میں',
    ),
    'bug_status_default_key' => 'نئی',
    'bug_status_dom' => array(
        'New' => 'نئی',
        'Assigned' => 'معینہ',
        'Closed' => 'کھلا نہیں',
        'Pending' => 'جب تک (کچھ) ہوتا ہے',
        'Rejected' => 'ناقابل قبول',
    ),
    'bug_type_default_key' => 'Bug',
    'bug_type_dom' => array(
        'Defect' => 'نقص',
        'Feature' => 'خَدوخال',
    ),
    'case_type_dom' => array(
        'Administration' => 'Administration',
        'Product' => 'مصنوعات',
        'User' => 'صارف',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'اندرونی',
        'Forum' => 'مَجلِس',
        'Web' => 'ویب',
        'InboundEmail' => 'Email',
    ),

    'file_field_storage_type_dom' => [
        'private-documents' => 'Private Documents',
        'public-documents' => 'Public Documents',
        'archived-documents' => 'Archived Documents',
    ],


    'image_field_storage_type_dom' => [
        'private-images' => 'Private Images',
        'public-images' => 'Public Images',
    ],

    'product_category_default_key' => '',
    'product_category_dom' => array(
        '' => '',
        'Accounts' => 'Accounts',
        'Activities' => 'Activities',
        'Bugs' => 'Bugs',
        'Calendar' => 'Calendar',
        'Calls' => 'Calls',
        'Campaigns' => 'Campaigns',
        'Cases' => 'Cases',
        'Contacts' => 'Contacts',
        'Currencies' => 'Currencies',
        'Dashboard' => 'Dashboard',
        'Documents' => 'Documents',
        'Emails' => 'Emails',
        'Feeds' => 'خوراک',
        'Forecasts' => 'پیشگوئی',
        'Help' => 'مدد',
        'Home' => 'Home',
        'Leads' => 'Leads',
        'Meetings' => 'Meetings',
        'Notes' => 'Notes',
        'Opportunities' => 'Opportunities',
        'Outlook Plugin' => 'خبرداری پلگ ان',
        'Projects' => 'Projects',
        'Quotes' => 'حوالہ جات',
        'Releases' => 'Releases',
        'RSS' => 'RSS',
        'Studio' => 'سٹوڈیو',
        'Upgrade' => 'تازہ کاری',
        'Users' => 'Users',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'منصوبہ بندی',
        'Active' => 'فعال',
        'Inactive' => 'غیر فعال ہے',
        'Complete' => 'مکمل',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'ٹیلی سیلز',
        'Mail' => 'میل',
        'Email' => 'Email',
        'Print' => 'پرنٹ کریں',
        'Web' => 'ویب',
        'Radio' => 'ریڈیو',
        'Television' => 'ٹیلی ویژن',
        'NewsLetter' => 'نیوز لیٹر',
        'Survey' => 'معائنه کرنا',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'ہفتہ وار',
        'Monthly' => 'ماہانہ وار',
        'Quarterly' => 'سہ ماہی',
        'Annually' => 'سالانہ',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'ایس ایم ٹی پی',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'جنوری',
        '2' => 'فروری',
        '3' => 'مارچ',
        '4' => 'اپریل',
        '5' => 'مئی',
        '6' => 'جون',
        '7' => 'جولائی',
        '8' => 'اگست',
        '9' => 'ستمبر',
        '10' => 'اکتوبر',
        '11' => 'نومبر',
        '12' => 'دسمبر',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'جنوری',
        '2' => 'فروری',
        '3' => 'مارچ',
        '4' => 'اپریل',
        '5' => 'مئی',
        '6' => 'جون',
        '7' => 'جولائی',
        '8' => 'اگست',
        '9' => 'ستمبر',
        '10' => 'اکتوبر',
        '11' => 'نومبر',
        '12' => 'دسمبر',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'اتوار',
        '2' => 'پیر',
        '3' => 'منگل',
        '4' => 'بدھ',
        '5' => 'جمعرات',
        '6' => 'جمعہ',
        '7' => 'ہفتہ',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'اتوار',
        '2' => 'پیر',
        '3' => 'منگل',
        '4' => 'بدھ',
        '5' => 'جمعرات',
        '6' => 'جمعہ',
        '7' => 'ہفتہ',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'صبح کا ٹاۂم',
        'pm' => 'رات کا ٹاۂم',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'صبح کا ٹاۂم',
        'PM' => 'رات کا ٹاۂم',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'انفرادي',
        'group' => 'گروپ',
        'bounce' => 'Bounce',
    ],

    'dom_inbound_email_auth_types' => [
        'basic' => 'Basic Auth',
        'oauth' => 'OAuth',
    ],

    'dom_outbound_email_auth_types' => [
        'no_auth' => 'No Auth',
        'basic' => 'Basic Auth',
        'oauth' => 'OAuth',
    ],

    'dom_external_oauth_connection_types' => [
        'personal' => 'انفرادي',
        'group' => 'گروپ',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'انفرادي',
        'group' => 'گروپ',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initial',
        'pending' => 'جب تک (کچھ) ہوتا ہے',
        'running' => 'ڈوڑ رہا ہے',
        'failed' => 'ناکام',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Completed'
    ],

    'dom_processes_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initial',
        'pending' => 'جب تک (کچھ) ہوتا ہے',
        'running' => 'ڈوڑ رہا ہے',
        'failed' => 'ناکام',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Completed'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'Queueing',
        'processing' => 'عمل ہورہا ہے',
        'finalizing' => 'Finalizing',
        'completed' => 'Completed',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'انفرادي',
        'group' => 'گروپ',
        'system' => 'سسٹم',
        'system-override' => 'System Override',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'فعال',
        'Inactive' => 'غیر فعال ہے',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Multi Word Search',
      'single' => 'Single Word Search',
    ],

    'dom_email_types' => array(
        'out' => 'بھیجنا',
        'archived' => 'ريکارڈ يا دَستاويز',
        'draft' => 'Draft',
        'inbound' => 'Inbound',
        'campaign' => 'Campaign',
    ),
    'dom_email_status' => array(
        'archived' => 'ريکارڈ يا دَستاويز',
        'closed' => 'کھلا نہیں',
        'draft' => 'مسودہ میں',
        'read' => 'پڑھنا',
        'replied' => 'جواب دینا',
        'sent' => 'بھیجنا',
        'send_error' => 'غلطی بھیجیں',
        'unread' => 'نہ پڑھا ہوا',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'ريکارڈ يا دَستاويز',
    ),

    'dom_email_server_type' => array(
        '' => '--کوئی نہیں--',
        'imap' => 'آۂی ایم اے پی',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '--کوئی نہیں--',
        'createcase' => 'کیس بنائیں',
        'bounce' => 'اچھال چھُونے کا عمَل',
    ),
    'dom_email_distribution' => array(
        '' => '--کوئی نہیں--',
        'direct' => 'براہ راست تفویض',
        'roundRobin' => 'گول-رابن',
        'leastBusy' => 'کم از کم-مصروف',
    ),
    'dom_email_errors' => array(
        1 => 'صرف اک صرف اس کو منتخب کرتا ہے جس وقت سیدھی منسوب شے ہو.',
        2 => 'براہ راست تعیناتی اشیاء پر صرف چیک کردہ اشیاء کو تفویض کرنا ضروری ہے.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Yes',
        'bool_false' => 'No',
    ),
    'dom_int_bool' => array(
        1 => 'Yes',
        0 => 'No',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Yes',
        '0' => 'No',
    ),
    'dom_switch_bool' => array(
        'on' => 'Yes',
        'off' => 'No',
        '' => 'No',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'سویٹ سی آر ایم ای میل کلائنٹ',
        'mailto' => 'بیرونی ای میل کلائنٹ',
    ),

    'dom_editor_type' => array(
        'none' => 'براہ راست ایچ ٹی ایم ایل',
        'tinymce' => 'چھوٹا ایم سی ای',
    ),

    'dom_email_editor_option' => array(
        '' => 'پہلے سے طے شدہ ای میل کی شکل',
        'html' => 'ایچ ٹی ایم ایل ای میل',
        'plain' => 'سادہ متن ای میل',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'ماضی رن ٹائم، مکمل نہیں',
        'ready' => 'تیار',
        'in progress' => 'In Progress',
        'failed' => 'ناکام',
        'completed' => 'Completed',
        'no curl' => 'نہ چلائیں: کوئی موڑنا دستیاب',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'فعال',
        'Inactive' => 'غیر فعال ہے',
    ),

    'scheduler_period_dom' => array(
        'min' => 'منٹس',
        'hour' => 'گھنٹے',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'مارکیٹنگ',
        'Knowledege Base' => 'علم کی بنیاد',
        'Sales' => 'فروخت',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'ريکارڈ يا دَستاويز',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'مارکیٹنگ ہم آہنگی',
        'Product Brochures' => 'بروشر کی مصنوعات',
        'FAQ' => 'FAQ',
    ),

    'document_status_dom' => array(
        'Active' => 'فعال',
        'Draft' => 'Draft',
        'FAQ' => 'FAQ',
        'Expired' => 'میعاد ختم ہو گیا',
        'Under Review' => 'جائزے کے تحت',
        'Pending' => 'جب تک (کچھ) ہوتا ہے',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'ڈاک ضم',
        'eula' => 'یولہ',
        'nda' => 'این ڈی اے',
        'license' => 'اجازت نامے کا معاہدہ',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'تسلیم کرو',
        'decline' => 'زوال',
        'tentative' => 'آزمائشی',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'تسلیم کرنا',
        'decline' => 'زوال',
        'tentative' => 'آزمائشی',
        'none' => 'کوئی بھی نہیں',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'کوئی نہیں',
        'Daily' => 'روزنامہ',
        'Weekly' => 'ہفتہ وار',
        'Monthly' => 'ماہانہ وار',
        'Yearly' => 'سالانہ',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'روزانہ',
        'Weekly' => 'ہفتہ',
        'Monthly' => 'مہینہے',
        'Yearly' => 'سال',
    ),

    'duration_dom' => array(
        '' => 'کوئی نہیں',
        '900' => 'منٹ',
        '1800' => 'منٹ',
        '2700' => 'منٹ',
        '3600' => '1 گھنٹہ',
        '5400' => '1.5 گھنٹے',
        '7200' => '2 گھنٹے',
        '10800' => '2 گھنٹے',
        '21600' => '2 گھنٹے',
        '86400' => '1 دن',
        '172800' => '2 دن',
        '259200' => '2 دن',
        '604800' => 'd% ہفتہ',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'پہلے سے طے شدہ ',
        'seed' => 'نسل',
        'exempt_domain' => 'استیصال فہرست - عمل داری کی طرف سے',
        'exempt_address' => 'استیصال فہرست - کی طرف سے ای میل ایڈریس',
        'exempt' => 'استیصال فہرست - عمل داری کی طرف سے',
        'test' => 'آزمانا',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'فعال',
        'draft' => 'Draft',
        'scheduled' => 'شیڈول کردہ',
        'pending_send' => 'Pending Send',
        'aborted' => 'Aborted',
        'sending' => 'Sending',
        'sent' => 'بھیجنا',
        'paused' => 'Paused',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Prevent sending to duplicate records and email addresses',
        'record' => 'Prevent sending to duplicate records',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'شروع نہیں کیا',
        'in_progress' => 'In Progress',
        'finished' => 'ختم',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legacy',
        'marketing' => 'مارکیٹنگ',
        'survey' => 'معائنه کرنا',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'پیغامات، لی دوسری',
        'invalid email' => 'باؤنڈ پیغامات، غلط ای میل',
        'link' => 'ربط thru کریں پر کلک کریں',
        'viewed' => 'دیکھے گئے پیغام',
        'removed' => 'چالیں',
        'lead' => 'سربراهی میں پیدا کیا جاتا ہے',
        'contact' => 'رابطے کا پیدا ہونا',
        'blocked' => 'ایڈریس یا ڈومین کی طرف سے حوصلہ شکنی',
        'Survey' => 'Survey answered',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Contacts',
        'Users' => 'Users',
        'Prospects' => 'Targets',
        'Leads' => 'Leads',
        'Accounts' => 'Accounts',
    ),
    'merge_operators_dom' => array(
        'like' => 'مشتمل ہونا',
        'exact' => 'بلکل ٹھیک(بلکل دروست)',
        'start' => 'کے ساتھ شروع کرنا',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Yes',
        'false' => 'No',
        'required' => 'ضرورت یا طالب',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'غیر فعال',
        1 => 'فعال کریں',
        2 => 'آلہ کے ذریعے الگ کرنا',
        3 => 'Default selected filter',
        4 => 'Only filter',
    ),

    'projects_priority_options' => array(
        'high' => 'High',
        'medium' => 'درمیانہ',
        'low' => 'Low',
    ),

    'projects_status_options' => array(
        'notstarted' => 'شروع نہیں کیا',
        'inprogress' => 'In Progress',
        'completed' => 'Completed',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'قصہ
(کہانی) کو بھرنا',
        'collapselegend' => 'کہانی میں دھنس جانا',
        'clickfordrilldown' => 'دریللدوؤں کے لئے کلک',
        'detailview' => 'زیادہ تفصیل...',
        'piechart' => 'پائی نقشہ',
        'groupchart' => 'Group chart',
        'stackedchart' => 'تھکن والے چارٹ',
        'barchart' => 'بار چارٹ',
        'horizontalbarchart' => 'افقی بار چارٹ',
        'linechart' => 'لائن چارٹ',
        'noData' => 'اعداد و شمار مجود نہی ہے',
        'print' => 'پرنٹ کریں',
        'pieWedgeName' => 'منتخب کرنا',
    ),
    'release_status_dom' => array(
        'Active' => 'فعال',
        'Inactive' => 'غیر فعال ہے',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'ایس ایس ایل',
        '2' => 'ٹی ایل ایس',
    ),
    'import_enclosure_options' => array(
        '\'' => 'ایک حوالہ دینا(\')',
        '"' => 'دو حوالے دینا',
        '' => 'کوئی نہیں',
        'other' => 'دیگر:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '/t',
        '.' => ',.',
        ':' => ':',
        '|' => '|',
        'other' => 'دیگر:',
    ),
    'link_target_dom' => array(
        '_blank' => 'نئی ونڈو',
        '_self' => 'ایک جیسا ونڈو',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'خودکار تازہ نہیں ہے',
        '30' => '30 سیکنڈ میں',
        '60' => 'ہر ایک منٹ',
        '180' => 'ہر 3 منٹ',
        '300' => 'ہر 5 منٹ میں',
        '600' => 'ہر 10 منٹ میں',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'کبھی نہیں',
        '30' => '30 سیکنڈ میں',
        '60' => 'ہر ایک منٹ',
        '180' => 'ہر 3 منٹ',
        '300' => 'ہر 5 منٹ میں',
        '600' => 'ہر 10 منٹ میں',
    ),
    'date_range_search_dom' => array(
        '=' => 'برابر',
        'not_equal' => 'پر نہیں ہے',
        'greater_than' => 'کے بعد',
        'less_than' => 'سے پہلے یا وہ پہلے سے',
        'last_7_days' => '7 دن بعد',
        'next_7_days' => 'اگلے7 دن',
        'last_30_days' => '30 دن بعد',
        'next_30_days' => 'اگلے 30 دن',
        'last_month' => 'گزشتہ مہینہ',
        'this_month' => 'اس مہینے',
        'next_month' => 'اگلا مہینہ',
        'last_year' => 'گزشتہ سال',
        'this_year' => 'اس سال',
        'next_year' => 'اگلا سال',
        'between' => 'کے درمیان ہے',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'برابر',
        'not_equal' => 'مساوی نہیں',
        'greater_than' => 'بڑا از',
        'greater_than_equals' => 'سے بڑا یا مساوی از',
        'less_than' => 'کم سے کم',
        'less_than_equals' => 'کم یا مساوی از',
        'between' => 'کے درمیان ہے',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'نقل اتارنا',
        'move' => 'ایک جگہ سے دوسری جگہ جانا',
        'donothing' => 'کچھ نہ کرو',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Results',
    'ERR_SEARCH_INVALID_QUERY' => 'An error has occurred while performing the search. Your query syntax might not be valid.',
    'ERR_SEARCH_NO_RESULTS' => 'No results matching your search criteria. Try broadening your search.',
    'LBL_SEARCH_PERFORMED_IN' => 'Search performed in',
    'LBL_EMAIL_CODE' => 'الیکٹرانک ذرائع سے پیغامات بھیجنے کے نظام کا کوڈ:',
    'LBL_SEND' => 'بھیجنا',
    'LBL_SEND_BUTTON_TITLE' => 'بھیجنا',
    'LBL_LOGOUT' => 'بینڈ کرنا',
    'LBL_LOGOUT_SUCCESS' => 'Logout Success',
    'LBL_LOGGED_OUT_MESSAGE' => 'You have been logged out',
    'LBL_LOGIN_AGAIN' => 'To login again ',
    'LBL_TOUR_NEXT' => 'اگے',
    'LBL_TOUR_SKIP' => 'چھوڑ دینا',
    'LBL_TOUR_BACK' => 'پیچھے',
    'LBL_TOUR_TAKE_TOUR' => 'ٹور پر لے جانا',
    'LBL_MOREDETAIL' => 'اور زیادہ تفصیل', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'لائن میں تبدیلی کرنا', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'دیکھیں', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'آلہ کے ذریعے الگ کرنا', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'شامل کریں', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'پتہ کو ای میل میں جمع کرنا', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'چھپانا /دکھانا', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'ختم کریں', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'صاف کرنا', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'وکرد', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'ختم کر دیں', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'پتہ کو ای میل سے ختم کرنا', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'اختیار کو باہر نکالنا',
    'LBL_ID_FF_INVALID' => 'کس کو غلط بنانا',
    'LBL_ADD' => 'شامل کریں', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'کمپنی کی علامت', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'رابطہ قایم کر نے والے پوپ اپ',
    'LBL_CLOSEINLINE' => 'بند کریں',
    'LBL_VIEWINLINE' => 'دیکھیں',
    'LBL_INFOINLINE' => 'معلومات',
    'LBL_PRINT' => 'پرنٹ کریں',
    'LBL_HELP' => 'مدد',
    'LBL_ID_FF_SELECT' => 'منتخب کرنا',
    'DEFAULT' => 'ابتدائی',
    'LBL_SORT' => 'ترتیب دینا',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'ایس ایم ٹی پی کو اہل بناؤ ایس ایس ایل یا ٹی ایل ایس پر?',
    'LBL_NO_ACTION' => 'اس نام سے کوئی کارروائی نہیں ہے: %s',
    'LBL_NO_SHORTCUT_MENU' => 'کوئی ارادی عمل دستیاب نہیں ہے.',
    'LBL_NO_DATA' => 'کوئی مواد نہیں',

    'LBL_ROUTING_FLAGGED' => 'پرچم سیٹ ہے',
    'LBL_ROUTING_TO' => 'کرنے کے لئے',
    'LBL_ROUTING_TO_ADDRESS' => 'پتہ کے لیے',
    'LBL_ROUTING_WITH_TEMPLATE' => 'سانچی کے ساتھ',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'اس ریکارڈ میں فی الحال آفس فون اور ایڈریس فیلڈز میں اقدار شامل ہیں. ان اقدار کو مندرجہ ذیل آفس فون اور آپ کے منتخب کردہ اکاؤنٹ کا پتہ لگانے کے لئے، "OK" پر کلک کریں. موجودہ اقدار کو رکھنے کے لئے، "منسوخ کریں" پر کلک کریں.',
    'LBL_DROP_HERE' => '[یہاں رکھیں]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'طے شدہ معلومات &#153; بناؤ',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'نام',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'باہر جانے والے میل سرور کی خصوصیات',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'ایس ایم ٹی پی شناختی لفظ',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'ایس ایم ٹی پی کا دروازہ',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'ایس ایم ٹی پی خدمات کرنے والا',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'ایس ایم ٹی پی صرف کا نام',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'طے شدہ',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'انتباہ: باہر جانے والے میل اکاؤنٹ کے لئے صارف نام اور پاس ورڈ غائب ہے.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Please set an External OAuth Connection.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Warning: A password has not been set.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Warning: Missing credentials',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'اپنے ای میل اکاؤنٹس سے آنے والے ای میلز کو دیکھنے کیلئے میل اکاؤنٹس کی ترتیب کریں.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'میل اکاؤنٹس میں باہر جانے والے ای میل کو استعمال کرنے کے لئے SMTP میل سرور کی معلومات فراہم کریں.',
    'ERR_TIMEOUT' => "جبری ناکامی کے لیے تحلیل وقت",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'ہو گیا',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'صاف کرنا',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'کرنے کے لئے: ',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Cc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Bcc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'To/cc/bcc',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'ای میل پتہ',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'فلٹر',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'نام',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'پتہ تلاش نہیں ہوا',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'پتہ والی کتاب میں اس کو محفوظ کریں',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'وصول کرنے والے کا ای میل منتخب کرنا',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'پتہ کی کتاب',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'انتباہ! آؤٹباؤنڈ اکاؤنٹ جو آپ ختم کرنے کی کوشش کر رہے ہیں، موجودہ انباؤنڈ اکاؤنٹ سے منسلک ہے. کیا آپ واقعی جاری رکھنا چاہتے ہیں؟',
    'LBL_EMAIL_ADDRESSES' => 'ای میل ایڈریس',
    'LBL_EMAIL' => 'Email',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'ای میل پتہ',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'آپ تصدیق کرچکے ہیں کہ یہ آپ کا ای میل ایڈریس ہے: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'ہم ای میل کی تصدیق نہیں کر سکتے',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'سویٹ سی آر ایم میں درآمد کریں',
    'LBL_EMAIL_ASSIGNMENT' => 'توجہ شدہ کام',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'منسلک کرنا یا لگانا',
    'LBL_EMAIL_ATTACHMENT' => 'منسلک کرنا یا لگانا',
    'LBL_EMAIL_ATTACHMENTS' => 'مقامی نظام سے',
    'LBL_EMAIL_ATTACHMENTS2' => 'دستاویز میں ایک قسم کی سی آر ایم ہونا',
    'LBL_EMAIL_ATTACHMENTS3' => 'سانچہ کو منسلک کرنا یا لگانا',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'فائل',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'دستاویز',
    'LBL_EMAIL_BCC' => 'BCC',
    'LBL_EMAIL_CANCEL' => 'منسوخ کریں',
    'LBL_EMAIL_CC' => 'CC',
    'LBL_EMAIL_CHARSET' => 'اپنے کردار کو ٹھیک کرنا',
    'LBL_EMAIL_CHECK' => 'پیغامات کا جائزہ لینا',
    'LBL_EMAIL_CHECKING_NEW' => 'نئے پیغمات کا جائزہ لے رہا ہو',
    'LBL_EMAIL_CHECKING_DESC' => 'ایک لمحے برائے مہربانی... <br> <br> اگر یہ میل اکاؤنٹس کی پہلی چیک ہے تو اس میں کچھ وقت لگ سکتا ہے.',
    'LBL_EMAIL_CLOSE' => 'بند کریں',
    'LBL_EMAIL_COFFEE_BREAK' => 'نئے ای میل کی جانچ پڑتال <br> <br> بڑے میل اکاؤنٹس کافی وقت لے سکتیں ہیں.',

    'LBL_EMAIL_COMPOSE' => 'Email',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'برائے مہربانی اس ای میل کے لئے وصول کنندہ (س) درج کریں.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'یہ ای میل اندر سے خالی ہے. پھر بھی بھیجیں؟',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'اس ای میل کا کوۂی مضمون نہیں ہے۔ پھر بھی بھیجیں؟',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => 'کوئی عنوان نہیں',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'براہ کرم، سی سی اور بی سی سی کے شعبوں کے لئے درست ای میل پتہ درج کریں',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'اس ای میل کو چھوڑ دیں؟',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'کیا آپ واقعی یہ دستخط ختم کرنا چاہتے ہیں؟',

    'LBL_EMAIL_SENT_SUCCESS' => 'ای میل بھیج دی گئ ہے',

    'LBL_EMAIL_CREATE_NEW' => '--محفوظ پر بنائیں--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'ایک سے زیادہ',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'خالی',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'ارسال کنندہ کی طرف سے بھیجی گئی تاریخ',
    'LBL_EMAIL_DATE_TODAY' => 'آج کے دن',
    'LBL_EMAIL_DELETE' => 'ختم کریں',
    'LBL_EMAIL_DELETE_CONFIRM' => 'منتخب شدہ پیغامات ختم کریں؟',
    'LBL_EMAIL_DELETE_SUCCESS' => 'ای میل کامیابی سے ختم ہوگیا ہے.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'پیغام ختم کررہا ہوں',
    'LBL_EMAIL_DETAILS' => 'تفصیلات',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'رابطوں کے ساتھ کام کرنے کے لیے صرف ابتدائی پتہ استعمال کیا جائے گا.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'ردی کی ٹوکری خالی کریں',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'آؤٹ باؤنڈ سرور کو ختم کریں',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'کیشے فائلوں کو صاف کرنا',
    'LBL_EMAIL_EMPTY_MSG' => 'ظاہر کرنے کیلئے کوئی ای میل نہیں ہے.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'ظاہر کرنے کے لئے کوئی ای میل پتے نہیں ہیں.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'فولڈر کا نام منفرد ہونا ضروری ہے اور خالی نہیں ہونا چاہیے. دوبارہ کوشش کریں.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'فولڈر کو ختم نہیں کر سکتا۔ یا پھر فولڈر یا اسکے بچوں کو ای میل یا اس سے منسلک ایک میل باکس ہے.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'عبارت سے متعلق مطلوب فولڈر کا تعین نہیں کر سکتا. دوبارہ کوشش کریں.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'براہ مہربانی اپنی ترتیبات کی جانچ پڑتال کریں.',
    'LBL_EMAIL_ERROR_DESC' => 'غلطیاں معلوم ہوئی تھیں: ',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'آپ کو اس جگہ تک رسائی نہیں ہے. رسائی حاصل کرنے کے لئے اپنے سائٹ ایڈمنسٹریٹر سے رابطہ کریں.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'سویٹ سی آر ایم فولڈر کے ناموں کا منفرد ہونا ضروری ہے.',
    'LBL_EMAIL_ERROR_EMPTY' => 'برائے مہربانی کچھ تلاش کے معیار درج کریں.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'ایک خرابی آگئی ہے',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'پیغام سرور سے ہٹا دیا گیا ہے',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'یا تو پھر پیغام سرور سے ہٹا دیا گیا تھا یا کسی دوسرے فولڈر میں منتقل کر دیا گیا',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'میل سرور میں کنکشن ناکام ہوگیا. اپنے منظم سے رابطہ کریں',
    'LBL_EMAIL_ERROR_MOVE' => 'اس وقت سرور اور / یا میل اکاؤنٹس کے درمیان منتقل ہونے والی ای میل کی حمایت نہیں کررہا.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'غلطی کو منتقل کریں',
    'LBL_EMAIL_ERROR_NAME' => 'ایک نام کی ضرورت ہے.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'پتہ ضروری ہے. براہ کرم ایک درست ای میل پتہ درج کریں.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'براہ مہربانی ایک فائل فراہم کریں.',
    'LBL_EMAIL_ERROR_SERVER' => 'ایک میل سرور ایڈریس کی ضرورت ہے.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'میل اکاؤنٹ محفوظ نہیں ہوسکتا ہے.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'میل سرور کے ساتھ بات چیت کرتے وقت ایک خرابی واقع ہوئی ہے.',
    'LBL_EMAIL_ERROR_USER' => 'ایک لاگ نام لازمی ہے.',
    'LBL_EMAIL_ERROR_PORT' => 'ایک میل سرور پورٹ کی ضرورت ہے.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'ایک سرور پروٹوکول کی ضرورت ہے.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'مانیٹر شدہ فولڈر کی ضرورت ہے.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'ردی کی ٹوکری والا فولڈر کی ضرورت ہے.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'یہ معلومات دستیاب نہیں ہے',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'باہر جانے والے میل سرور کی وضاحت نہیں ہے.',
    'LBL_EMAIL_ERROR_SENDING' => 'ای میل بھیجنے میں خرابی ہے۔ براہ مہربانی مدد کے لئے اپنے منتظم سے رابطہ کریں.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'فولڈر',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'شامل کریں',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'نئے فولڈر کو جمع کرنا',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'فولڈر کا نیا نام دینا',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'محفوظ کریں',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'کے لیے اس فولڈر میں اضافہ کریں',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'یہ فولڈر تبدیل نہیں کیا جا سکتا',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'کیا آپ واقعی یہ فولڈر ختم کرنا چاہتے ہیں؟ \ اور یہ عمل پیچے نہیں کیا جاسکتا. \ اور فولڈر کو ختم کرنے کے تمام موجودہ فولڈرز پر جھرن کریں گے.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'نۂے فولڈر کا نام',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'اس عمل کو انجام دینے سے پہلے ایک فولڈر کا انتخاب کریں.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'فولڈر کی کفایت شعاری',

    'LBL_EMAIL_FORWARD' => 'آگے بیچنا',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'ڈاونلوڈ ہو گئے ہیں [count][total] ای میل',
    'LBL_EMAIL_FROM' => 'سے',
    'LBL_EMAIL_GROUP' => 'گروپ',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'گروپ',
    'LBL_EMAIL_HOME_FOLDER' => 'Home',
    'LBL_EMAIL_IE_DELETE' => 'میل اکاؤنٹ ختم کر رہا ہے',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'دستخط ختم کر رہا ہے',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'کیا آپ واقعی یہ میل اکاؤنٹ ختم کرنا چاہتے ہیں؟',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'ختم کرنا کامیاب ہو گیا.',
    'LBL_EMAIL_IE_SAVE' => 'میل اکاؤنٹ کی معلومات محفوظ کریں',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'ای میل کی درآمد',
    'LBL_EMAIL_IMPORT_EMAIL' => 'سویٹ سی آر ایم میں درآمد کریں',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'درآمد کی ترتیبات',
    'LBL_EMAIL_INVALID' => 'درست نہیں',
    'LBL_EMAIL_LOADING' => 'لوڈ کر رہا ہے...',
    'LBL_EMAIL_MARK' => 'نشاندہی',
    'LBL_EMAIL_MARK_FLAGGED' => 'نیشن ک طور پر',
    'LBL_EMAIL_MARK_READ' => 'جیسا کہ پڑھا ہے',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'بگڑے نشان کے طور پر',
    'LBL_EMAIL_MARK_UNREAD' => 'بغیر پڑھے',
    'LBL_EMAIL_ASSIGN_TO' => 'کے لیے دستخط',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'فولڈر بنانا',
    'LBL_EMAIL_MENU_COMPOSE' => 'کے لیے لکھنا',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'فولڈر کو ختم کرنا',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'خالی کوڑے کی ٹوکری',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'ایک ہی وقت میں',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'وفیہ اور کاغذات کو صاف کرنا',
    'LBL_EMAIL_MENU_REMOVE' => 'ختم کر دیں',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'فولڈر کا نیا نام دینا',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'فولڈر کو نیا نام دیا جارہا ہے',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'اس آپریشن کی کوشش کرنے سے پہلے ایک انتخاب کریں.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'ایک فولڈر بنائیں (ریموٹ یا سویٹ سی آر ایم میں)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'فولڈر کو ختم کریں (ریموٹ یا سویٹ سی آر ایم میں)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'آپ کے میل اکاؤنٹس کے لئے تمام ٹریش فولڈر کو ہٹاتا ہے',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'نشان زدہ کریں کہ ان ای میلز کو پڑھ لیا گیا ہے',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'نشان شدہ معلومات کو پڑھ لیا گیا ہے',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'ایک فولڈر کا نام تبدیل کریں (ریموٹ یا سویٹ سی آر ایم میں)',

    'LBL_EMAIL_MESSAGES' => 'پیغامات',

    'LBL_EMAIL_ML_NAME' => 'فہرست کا نام',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'منتخب کردہ پتے',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'مجودہ فہرست کا خطاب کرنا',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-Click</b> to select multiples<br />(Mac users use <b>CMD-Click</b>)',

    'LBL_EMAIL_NO' => 'No',
    'LBL_EMAIL_NOT_SENT' => 'نظام آپ کی درخواست پر عملدرآمد کرنے سے قاصر ہے. براہ مہربانی سسٹم منتظم سے رابطہ کریں.',

    'LBL_EMAIL_OK' => 'ٹھیک ہے',
    'LBL_EMAIL_ONE_MOMENT' => 'ایک لمحے کے لئے براہ مہربانی...',
    'LBL_EMAIL_OPEN_ALL' => 'ایک سے زیادہ پیغامات کو کھولیں',
    'LBL_EMAIL_OPTIONS' => 'اختیارات',
    'LBL_EMAIL_QUICK_COMPOSE' => 'جلد از جلد لکھنا',
    'LBL_EMAIL_OPT_OUT' => 'چالیں',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'آپ کے اختیار سے باہر ہیں اور غلط',
    'LBL_EMAIL_PERFORMING_TASK' => 'کسی کام کو انجام دیتی ہوئی',
    'LBL_EMAIL_PRIMARY' => 'ابتدا یا پہلا',
    'LBL_EMAIL_PRINT' => 'پرنٹ کریں',

    'LBL_EMAIL_QC_BUGS' => 'Bug',
    'LBL_EMAIL_QC_CASES' => 'Case',
    'LBL_EMAIL_QC_LEADS' => 'Lead',
    'LBL_EMAIL_QC_CONTACTS' => 'Contact',
    'LBL_EMAIL_QC_TASKS' => 'Task',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Opportunity',
    'LBL_EMAIL_QUICK_CREATE' => 'جلدی سے بنانا',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'فولڈر کو دوبارہ بنانا',
    'LBL_EMAIL_RELATE_TO' => 'تعلق پیدا کرنا یا رابطہ پیدا کرنا',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'تعلق کو دیکھنا',
    'LBL_EMAIL_RECORD' => 'ایمیل کو محفوظ کرنا',
    'LBL_EMAIL_REMOVE' => 'ختم کر دیں',
    'LBL_EMAIL_REPLY' => 'جواب دینا ردعمل پیش کرنا',
    'LBL_EMAIL_REPLY_ALL' => 'سب کو رد عمل پیش کرنا',
    'LBL_EMAIL_REPLY_TO' => 'کے لیے جواب دیں',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'دوبارہ پیغام حاصل کرنا',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'پرانی ای میل حاصل کرنا',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'براہ مہربانی صرف ایک ای میل ریکارڈ منتخب کریں',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'پچھلے ماڈیول پر واپس جائیں؟',
    'LBL_EMAIL_REVERT' => 'واپس پلٹنا',
    'LBL_EMAIL_RELATE_EMAIL' => 'ای میل کوملانا',

    'LBL_EMAIL_RULES_TITLE' => 'قانون نگراں',

    'LBL_EMAIL_SAVE' => 'محفوظ کریں',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'محفوظ کرنا اور جواب دینا',
    'LBL_EMAIL_SAVE_DRAFT' => 'خاکہ محفوظ کرنا',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'تاریخ سے',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'تاریخ تک',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'آپ کے تلاش کے معیار سے کوئی نتیجہ میچ نہیں کرتا.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'نتائج کو تلاش کرنا',

    'LBL_EMAIL_SELECT' => 'منتخب کرنا',

    'LBL_EMAIL_SEND' => 'کوئی چیز بیچنا',
    'LBL_EMAIL_SENDING_EMAIL' => 'ای میل بھیجا جا رہا ہے',

    'LBL_EMAIL_SETTINGS' => 'کسی کام کو ترتیب دینا',
    'LBL_EMAIL_SETTINGS_TITLE' => 'ای میل کی ترتیبات',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'پیغام وصول کرنے والا اکاؤنٹ',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'کسی صفا کو صاف کرنا',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'نئی معلومات کو دیکھنا',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'پتہ سے',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'ٹیسٹ کی اطلاع کے لئے ای میل ایڈریس:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'نام کی زریں',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'بھیجنے والے کو جواب دینا',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'تمام معلومات کو سات سات دیکھنا',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'براہ کرم یہ دیکھنے کے لیے چیک کریں کہ ای میل موصول ہو گۂی تھی تو تصدیق کریں کہ ترتیبات درست ہیں.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'مکمل طور پر سی ایم ٹی پی لوگ کو دیکھنا',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'مکمل مطابقت پذیریت انجام دیں؟ \ اور بڑے میل اکاؤنٹس چند منٹ لے سکتے ہیں.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'ایک سے زیادہ فولڈر منتخب کرنے کیلئے شفٹ کلید یا کنٹرول کلید پر کلک کریں.',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'عام',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'گروپ فولڈر بناؤ',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'گروپ فولڈر میں تبدیلیاں کرنا',

    'LBL_EMAIL_SETTINGS_NAME' => 'ای پر مشن بھیجنے والے کے اکاؤنٹ کا نام',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'ان باکس میں فی صفحہ ای میلز کی تعداد منتخب کریں. اثرات مرتب کرنے کیلئے اس ترتیب کو صفحہ تازہ کرنے کی ضرورت ہوسکتی ہے.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'میل اکاؤنٹ کو دوبارہ حاصل کرنا',
    'LBL_EMAIL_SETTINGS_SAVED' => 'ترتیبات محفوظ ہوگئے ہیں.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'صرف سادہ متن ای میلز بھیجیں',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'ہر معلومات کا صفحہ',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'دکھنے کے متعلق ترتیب',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'تجربیات مینا',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'فولڈر میں دوستیاں صارف',
    'LBL_EMAIL_ERROR_PREPEND' => 'An email error occurred:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'آؤٹ پاؤنڈ میل سرور منتخب کیا گیا ہے میل اکاؤنٹ کے لئے آپ کا استعمال غلط ہے. ترتیبات کی جانچ پڑتال کریں یا میل اکاؤنٹ کے لئے ایک مختلف میل سرور منتخب کریں.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'ای میل بھیجنے کے لئے ایک باہر جانے والی میل سرور کو ترتیب نہیں دیا گیا ہے. براہ کرم ایک باہر جانے والی میل سرور کو ترتیب دیں یا میل اکاؤنٹس کے لئے ایک باہر جانے والی میل سرور منتخب کریں جو آپ ترتیبات میں استعمال کر رہے ہیں >> میل اکاؤنٹ.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'مجودہ دستخط',
    'LBL_EMAIL_SIGNATURES' => 'دستخط',
    'LBL_SMTPTYPE_GMAIL' => 'جی میل',
    'LBL_SMTPTYPE_YAHOO' => 'یاہو میل',
    'LBL_SMTPTYPE_EXCHANGE' => 'میکروسوفٹ کا تبادلہ',
    'LBL_SMTPTYPE_OTHER' => 'Other',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => 'بے واسطہ فولڈر',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => 'طے کردہ سی ایم فولڈر',
    'LBL_EMAIL_SUBJECT' => 'موضوع',
    'LBL_EMAIL_SUCCESS' => 'کامیابی',
    'LBL_EMAIL_SUITE_FOLDER' => 'طے کردہ سی ایم فولڈر',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'ای میل ٹیمپلیٹ جسم خالی ہے',
    'LBL_EMAIL_TEMPLATES' => 'سانچوں جس کی مدد سے اسی طرح کی کوئی چیز بنائی گئی',
    'LBL_EMAIL_TO' => 'کرنے کے لئے',
    'LBL_EMAIL_VIEW' => 'دیکھیں',
    'LBL_EMAIL_VIEW_HEADERS' => 'ہیڈر پر شو کرنا',
    'LBL_EMAIL_VIEW_RAW' => 'را پیغامات پر دکھانا کرنا',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'یہ خصوصیت POP3 کے ساتھ استعمال ہونے پر غیر فعال ہے.',
    'LBL_DEFAULT_LINK_TEXT' => 'طے کردہ لنک اور لکھائی.',
    'LBL_EMAIL_YES' => 'Yes',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'پیغمات چیک کرنے کے لئے بھیجی',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'جانچ پڑتال معلومات بھیج دی گئی ہیں',
    'LBL_EMAIL_MESSAGE_NO' => 'کوئی پیغام نہیں ہے.',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'منظور شدہ اشیاء کو منگوانا',
    'LBL_EMAIL_IMPORT_FAIL' => 'درآمد ناکام ہوگیا کیونکہ یا تو پیغام پہلے سے ہی درآمد ہے یا سرور سے خارج کر دیا گیا ہے',

    'LBL_LINK_NONE' => 'کوئی نہیں',
    'LBL_LINK_ALL' => 'سب',
    'LBL_LINK_RECORDS' => 'محفوظ کرنا',
    'LBL_LINK_SELECT' => 'منتخب کرنا',
    'LBL_LINK_ACTIONS' => 'ACTIONS',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'تصدیق کرنا یا پکا کرنا',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'کیا آپ اس # ماڈیول# کو بند کرنا چاہتے ہیں؟',
    'LBL_INVALID_FILE_EXTENSION' => 'غلط فائل کی توسیع',

    'ERR_AJAX_LOAD' => 'ایک خرابی آگئی ہے:',
    'ERR_AJAX_LOAD_FAILURE' => 'آپ کی درخواست پر عملدرآمد میں ایک غلطی تھی، براہ کرم کچھ دیر بعد دوبارہ کوشش کریں.',
    'ERR_AJAX_LOAD_FOOTER' => 'اگر یہ غلطی رہتی ہے تو، براہ کرم اپنے منتظم کو بولیں کہ اس ماڈیول کے لئے ایجیکس کو غیر فعال کردیں',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'ڈیسیمل الگ الگ ایک جیسے کردار کا استعمال نہیں کرسکتا ہے جیسے ہزاروں الگ الگ ہیں. \\ n \\ n برائے مہربانی اقدار کو تبدیل کریں.',
    'ERR_DELETE_RECORD' => 'رابطے کو ختم کرنے کے لئے ایک ریکارڈ نمبر مخصوص ہونا ضروری ہے.',
    'ERR_EXPORT_DISABLED' => 'برآمد غیر فعال ہو گۂے.',
    'ERR_EXPORT_TYPE' => 'برآمد کرنے میں خرابی ہے ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'ایک درست ای میل پتہ نہیں ہے.',
    'ERR_INVALID_FILE_REFERENCE' => 'فائل کا حوالہ غلط ہے',
    'ERR_NO_HEADER_ID' => 'اس موضوع میں یہ خصوصیت دستیاب نہیں ہے.',
    'ERR_NOT_ADMIN' => 'انتظامیہ تک غیر مجاز رسائی.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'You are not authorized to view this page. Please contact your system administrator.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'You are not authorized to view this page. Redirecting to Home Page...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'مطلوبہ فیلڈ غاۂب ہے:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'مطلوبہ فیلڈ غلط ہے:',
    'ERR_INVALID_VALUE' => 'غلط قدر:',
    'ERR_NO_SUCH_FILE' => 'سسٹم میں فائل موجود نہیں ہے',
    'ERR_NO_SINGLE_QUOTE' => 'واحد واوین کے نشان کو استعمال نہیں کر سکتے کسی کے لیے ',
    'ERR_NOTHING_SELECTED' => 'آگے بڑھنے سے پہلے ایک انتخاب کریں.',
    'ERR_SELF_REPORTING' => 'صارف کسی اور کو یا خود کو رپورٹ نہیں کرسکتا.',
    'ERR_SQS_NO_MATCH_FIELD' => 'فیلڈ کے لئے کوئی میچ نہیں: ',
    'ERR_SQS_NO_MATCH' => 'کسی کے ساتھ نہیں ملا یہ',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'براہ مہربانی میٹا ڈیٹا کی تعریف کے لئے ڈسپلے پرامس کی خصوصیت میں \'کلیدی\' انڈیکس کی وضاحت کریں',
    'ERR_EXISTING_PORTAL_USERNAME' => 'خرابی: پورٹل کا نام پہلے سے ہی کسی دوسرے رابطے کو تفویض کیا گیا ہے.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'جگہ کی قیمت صحت سے متعلق قیمت کے ساتھ مطابقت نہیں رکھتا',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'بیرونی اکاؤنٹ میں محفوظ کرنے کی کوشش کرتے وقت ایک خرابی واقع ہوئی.',
    'ERR_NO_DB' => 'ڈیٹا بیس سے منسلک نہیں ہوسکتا. براہ کرم سوٹ سی آر ایم کو حوالہ دیں۔ لوگ ان تفصیلات کے لئے.',
    'ERR_DB_FAIL' => 'ڈیٹابیس کی ناکامی۔ براہ کرم سوٹ سی آر ایم کو حوالہ دیں۔ لوگ ان تفصیلات کے لئے.',
    'ERR_DB_VERSION' => 'سویٹ سی آر ایم {0} فائلوں کو صرف ایک سویٹ سی آر ایم {1} ڈیٹا بیس کے ساتھ استعمال کیا جا سکتا ہے.',

    'LBL_ACCOUNT' => 'Account',
    'LBL_ACCOUNTS' => 'Accounts',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activities',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'کلاصہکی دیکھ نظری کرنا',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'کلاصہکی دیکھ نظری کرنا',
    'LBL_ADD_BUTTON' => 'شامل کریں',
    'LBL_ADD_DOCUMENT' => 'دستاویز کو جمع کرنا',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'نشانہ لسٹ کو جمع کرنا',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'رابطوں کو ھدف کی فہرست میں شامل کریں',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'منتخب کرکے بند کرنا',
    'LBL_ADDITIONAL_DETAILS' => 'مزید تفصیلات یا اور زیادہ تفصیلات',
    'LBL_ADMIN' => 'سردار',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'محافظ خانہ',
    'LBL_ASSIGNED_TO_USER' => 'مخصوص کردہ یا مقرر کردہ صارف',
    'LBL_ASSIGNED_TO' => 'مقرر کردہ سے:',
    'LBL_BACK' => 'پیچھے',
    'LBL_BILLING_ADDRESS' => 'بلنگ کا پتا',
    'LBL_QUICK_CREATE' => 'پیدا کرنا ',
    'LBL_BROWSER_TITLE' => 'سویٹ سی آر ایم - اوپن ماخذ سی آر ایم ہے',
    'LBL_BUGS' => 'Bugs',
    'LBL_BY' => 'کی طرف سے',
    'LBL_CALLS' => 'Calls',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'ایک قطار میں ای میل بھیجیں',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'جمع کرانا',
    'LBL_CASE' => 'Case',
    'LBL_CASES' => 'Cases',
    'LBL_CHANGE_PASSWORD' => 'کوڈ تبدیل کرنا',
    'LBL_CHARSET' => 'یوٹی ٹی ایف-8',
    'LBL_CHARTS' => 'چارٹس',
    'LBL_QUICK_CHARTS' => 'Quick Charts',
    'LBL_QUICK_HISTORY' => 'Timeline',
    'LBL_CHECKALL' => 'سب چیک کریں',
    'LBL_CITY' => 'شہر',
    'LBL_CLEAR_BUTTON_LABEL' => 'صاف کرنا',
    'LBL_CLEAR_BUTTON_TITLE' => 'صاف کرنا',
    'LBL_CLEARALL' => 'سب صاف کرنا',
    'LBL_CLOSE_BUTTON_TITLE' => 'بند کریں',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'اسکو بند کریں اور نیا بنائیں',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'اسکو بند کریں اور نیا بنائیں',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Open Items',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'پیغام لکھنا',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'پیغام لکھنا',
    'LBL_SEARCH_DROPDOWN_YES' => 'Yes',
    'LBL_SEARCH_DROPDOWN_NO' => 'No',
    'LBL_CONTACT_LIST' => 'رابطے کی فہرست',
    'LBL_CONTACT' => 'Contact',
    'LBL_CONTACTS' => 'Contacts',
    'LBL_CONTRACT' => 'ٹھیکہ',
    'LBL_CONTRACTS' => 'معاہدے',
    'LBL_COUNTRY' => 'ملک:',
    'LBL_CREATE_BUTTON_LABEL' => 'بنانا',
    'LBL_CREATED_BY_USER' => 'صارف کی طرف سے پیدا شدہ',
    'LBL_CREATED_BY' => 'کی طرف سے پیدا کردہ',
    'LBL_CREATED_USER' => 'صارف کی طرف سے پیدا شدہ',
    'LBL_CREATED' => 'کی طرف سے بنایا گیا',
    'LBL_CURRENT_USER_FILTER' => 'میری اشیاء',
    'LBL_CURRENCY' => 'کرنسی:',
    'LBL_DOCUMENTS' => 'Documents',
    'LBL_DATE_ENTERED' => 'تاریخ کی تشکیل:',
    'LBL_DATE_MODIFIED' => 'تاریخ میں ترمیم:',
    'LBL_EDIT_BUTTON' => 'ردوبدل',
    'LBL_DUPLICATE_BUTTON' => 'ہم شکل',
    'LBL_DELETE_BUTTON' => 'ختم کریں',
    'LBL_DELETE' => 'ختم کریں',
    'LBL_DELETED' => 'حذف کر دیا گیا',
    'LBL_LIMIT' => 'Limit: ',
    'LBL_DIRECT_REPORTS' => 'براہ راست شکایت',
    'LBL_DONE_BUTTON_LABEL' => 'ہو گیا',
    'LBL_DONE_BUTTON_TITLE' => 'ہو گیا',
    'LBL_FAVORITES' => 'پسندیدہ',
    'LBL_VCARD' => 'وکرد',
    'LBL_EMPTY_VCARD' => 'مہربانی کرکے vcard فہرست کو منتخب کریں',
    'LBL_EMPTY_REQUIRED_VCARD' => 'وی کارڈ میں اس ماڈیول کے لئے تمام ضروری جگہ نہیں ہیں. براہ کرم سویٹ سی آر ایم کا حوالہ دیں۔ لوگ ان تفصیلات کے لئے.',
    'LBL_VCARD_ERROR_FILESIZE' => 'اپ لوڈ شدہ فائل 30000 بائٹس سائز کی حد سے زیادہ ہے جس کو ایچ ٹی ایم ایل فارم میں بیان کیا گیا تھا.',
    'LBL_VCARD_ERROR_DEFAULT' => 'وی کارڈ فائل کو اپ لوڈ کرتے وقت ایک خامی تھی. براہ کرم سویٹ سی آر ایم کا حوالہ دیں۔ لوگ ان تفصیلات کے لئے.',
    'LBL_IMPORT_VCARD' => 'Vcard درآمد کرے:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Vcard درآمد کرے',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Vcard درآمد کرے',
    'LBL_VIEW_BUTTON' => 'دیکھیں',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'پیغام پی ڈی ایف کے طور پر',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'پیغام پی ڈی ایف کے طور پر',
    'LBL_EMAILS' => 'Emails',
    'LBL_EMPLOYEES' => 'Employees',
    'LBL_ENTER_DATE' => 'تاریخ درج کرنا',
    'LBL_EXPORT' => 'برآمد کریں',
    'LBL_FAVORITES_FILTER' => 'میری پسند',
    'LBL_GO_BUTTON_LABEL' => 'جاؤ',
    'LBL_HIDE' => 'چھپانا',
    'LBL_HISTORY' => 'تاریخ',
    'LBL_NEW' => 'نئی',
    'LBL_ID' => 'شناخت',
    'LBL_IMPORT' => 'درآمد کریں',
    'LBL_IMPORT_STARTED' => 'درآمد شروع کردی: ',
    'LBL_LAST_VIEWED' => 'ابھی ابھی یہ حال میں دیکھا گیا',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Leads',
    'LBL_LESS' => 'کم',
    'LBL_CAMPAIGN' => 'مہم:',
    'LBL_CAMPAIGNS' => 'Campaigns',
    'LBL_CAMPAIGNLOG' => 'مہمات کی فہرست',
    'LBL_CAMPAIGN_CONTACT' => 'Campaigns',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'کوئی نہیں',
    'LBL_CAMPAIGN_CHARTS' => 'Campaign Charts',
    'LBL_EMAIL_MARKETING_CHARTS' => 'Email Marketing Charts',
    'LBL_MESSAGE_QUEUE_TITLE' => 'پیغام کی قطار',
    'LBL_CAMPAIGN_SEND_STATUS' => 'Campaign Send Status',
    'LBL_CAMPAIGN_SEND_ERROR_THRESHOLD_EXCEEDED' => 'Error threshold per batch (%d) reached: %s',
    'LBL_CAMPAIGN_SEND_FAILURE_THRESHOLD_EXCEEDED' => 'Failure threshold per batch of %d exceeded',
    'LBL_EMAIL_MARKETING_SEND_STATUS' => 'Email Marketing Send Status',
    'LBL_CAMPAIGN_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Campaign Response By Recipient Activity',
    'LBL_EMAIL_MARKETING_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Email Marketing Response By Recipient Activity',
    'LBL_LOG_ENTRIES_TARGETED_TITLE' => 'Sent/Attempted',
    'LBL_LOG_ENTRIES_SEND_ERROR_TITLE' => 'موصول ہونے والے پیغامات، دیگر',
    'LBL_LOG_ENTRIES_BOUNCED_TITLE' => 'Bounced Messages',
    'LBL_LOG_ENTRIES_INVALID_EMAIL_TITLE' => 'باؤنڈ پیغامات، غلط ای میل',
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'ربط thru کریں پر کلک کریں',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'دیکھے گئے پیغام',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'چالیں',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'سربراهی میں پیدا کیا جاتا ہے',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Leads',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Opportunities',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'رابطے کا پیدا ہونا',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'موضوع:',
    'LBL_FOUND_IN_RELEASE' => 'رہائی میں تلاش کیا',
    'LBL_FIXED_IN_RELEASE' => 'ٹھیک کرکے چھوڑ دینا',
    'LBL_IN_EVERYWHERE' => 'In Everywhere',
    'LBL_LIST_ACCOUNT_NAME' => 'اکاؤنٹ کا نام',
    'LBL_LIST_ASSIGNED_USER' => 'صارف',
    'LBL_LIST_CONTACT_NAME' => 'رابطے کا نام',
    'LBL_LIST_CONTACT_ROLE' => 'رابطے کے قانون',
    'LBL_LIST_DATE_ENTERED' => 'تاریخ بنائی گئی ہے',
    'LBL_LIST_EMAIL' => 'Email',
    'LBL_LIST_NAME' => 'نام',
    'LBL_LIST_OF' => 'کی',
    'LBL_LIST_PHONE' => 'فون',
    'LBL_LIST_RELATED_TO' => 'متعلقہ سے',
    'LBL_LIST_USER_NAME' => 'صارف کا نام',
    'LBL_LISTVIEW_NO_SELECTED' => 'براہ کرم آگے بڑھنے سے پہلے کم از کم 1 ریکارڈ منتخب کریں.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'براہ کرم آگے بڑھنے سے پہلے کم از کم 2 ریکارڈ منتخب کریں.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'منتخب کردہ ریکارڈز',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'چنا ہوا: ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'ڈیوڈ',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'لیونگسٹون',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Dr.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'کوڈ منکی شتڑَوڑدِنَِڑے',
    'LBL_COPY' => 'نقل اتارنا',
    'LBL_CANCEL' => 'منسوخ کریں',
    'LBL_CONFIRM' => 'تصدیق کرنا یا پکا کرنا',
    'LBL_SNOOZE' => 'Snooze',
    'LBL_SNOOZE_INLINE_CONFIRM' => 'Snooze? ({{preferences.snooze_alert_timer|enum:snooze_alert_timer_simple}})',
    'LBL_DISMISS' => 'Dismiss',
    'LBL_DISMISS_INLINE_CONFIRM' => 'Dismiss?',
    'LBL_DISMISS_ALL_INLINE_CONFIRM' => 'Dismiss All?',
    'LBL_DISMISS_ALL_DRAFTS_CONFIRM' => 'Dismiss all?',
    'NTC_DISMISS_CONFIRMATION' => 'Are you sure you want to dismiss this alert?',
    'NTC_DISMISS_ALL_CONFIRMATION' => 'Are you sure you want to dismiss all alerts?',
    'LBL_ALERT_DISMISS_SUCCESS' => 'Alert dismissed successfully',
    'LBL_ALERT_DISMISS_ERROR' => 'Error while trying to dismiss alert',
    'LBL_ALERT_DISMISS_ALL_SUCCESS' => 'Alerts dismissed successfully',
    'LBL_DISMISS_ALL' => 'Dismiss All',
    'LBL_DISMISS_SUCCESS' => 'Successfully Dismissed',
    'LBL_VERIFY' => 'تصدیق کرنا',
    'LBL_RESEND' => 'دوبارہ بھیجنا',
    'LBL_RECORD_DOES_NOT_EXIST' => 'ریکارڈ کو دوبارہ حاصل کرنے میں خرابی. یہ ریکارڈ ختم ہوسکتا ہے یا آپ اسے دیکھنے کا اختیار نہیں رکھ سکتے ہیں.',
    'LBL_PROFILE' => 'تصویر کا خاکہ',
    'LBL_PROFILE_EDIT' => 'Edit Profile',
    'LBL_MAILMERGE' => 'ڈاک ضم',
    'LBL_MASS_UPDATE' => 'بڑے پیمانے پر تازہ کاری',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'ماس اپ ڈیٹ آپریشن کے لئے کوئی جگہ دستیاب نہیں ہیں',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'بنیادی ایمل کی اپٹ وٹ',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'بنیادی ایمل میں اپٹ وٹ',
    'LBL_MEETINGS' => 'Meetings',
    'LBL_MEETING_GO_BACK' => 'ملنے کے لیے جانا',
    'LBL_MEMBERS' => 'ارکان فرد',
    'LBL_MEMBER_OF' => 'کا فرد',
    'LBL_MODIFIED_BY_USER' => 'صارف کی طرف سے ترمیم',
    'LBL_MODIFIED_USER' => 'صارف کی طرف سے ترمیم',
    'LBL_MODIFIED' => 'کسی کی طرف سے درست کرنا',
    'LBL_MODIFIED_NAME' => 'نام سے ترمیم',
    'LBL_MORE' => 'زیادہ',
    'LBL_MY_ACCOUNT' => 'میری ترتیب',
    'LBL_NAME' => 'نام',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'بنانا',
    'LBL_NEW_BUTTON_TITLE' => 'بنانا',
    'LBL_EDIT' => 'ردوبدل',
    'LBL_NEXT_BUTTON_LABEL' => 'اگے',
    'LBL_NONE' => '--کوئی نہیں--',
    'LBL_NOTES' => 'Notes',
    'LBL_OPPORTUNITIES' => 'Opportunities',
    'LBL_OPPORTUNITY_NAME' => 'مواقع مناسب موضوع',
    'LBL_OPPORTUNITY' => 'Opportunity',
    'LBL_OR' => 'یا',
    'LBL_PANEL_OVERVIEW' => 'جائزہ',
    'LBL_PANEL_ASSIGNMENT' => 'دوسرے',
    'LBL_PANEL_ADVANCED' => 'MORE INFORMATION',
    'LBL_PARENT_TYPE' => 'والدین کی طرح',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'پوسٹل کوڈ:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'ابتدائی شہر کا پتہ:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'ابتدائی ملک کا پتہ:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'ابتدائی پتے کا پوسٹل کوڈ:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'مقرر کردہ ابتدائی پتا:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'ابتدائی پتہ گلی نمبر 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'ابتدائی پتہ گلی نمبر 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'مقرر کردہ ابتدائی پتا:',
    'LBL_PRIMARY_ADDRESS' => 'ابتدائی پتا:',

    'LBL_PROSPECTS' => 'متوقع ہونا یا منظر عام پر آنا',
    'LBL_PRODUCTS' => 'مصنوعات',
    'LBL_PROJECT_TASKS' => 'Project Tasks',
    'LBL_PROJECTS' => 'Projects',
    'LBL_QUOTES' => 'حوالہ جات',

    'LBL_RELATED' => 'کے مطلق',
    'LBL_RELATED_RECORDS' => 'محفوظ کردہ متعلقہ دستاویز',
    'LBL_REMOVE' => 'ختم کر دیں',
    'LBL_REPORTS_TO' => 'شکایت کرنا یا کسی بات کے بارے میں بتانا',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'مطلوبہ ادارے کی ضرورت',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'ہو گیا',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'مکمل پیج',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'مکمل پیج',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'محفوظ کرے اور نئے بنائے',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'محفوظ کرے اور نئے بنائے',
    'LBL_SAVE_OBJECT' => 'محفوظ کرے',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'تلاش کریں',
    'LBL_SEARCH_BUTTON_TITLE' => 'تلاش کریں',
    'LBL_FILTER' => 'آلہ کے ذریعے الگ کرنا',
    'LBL_CLEAR_FILTER' => 'Clear Filter',
    'LBL_FILTER_MODULES' => 'Filter Modules',
    'LBL_SEARCH' => 'تلاش کریں',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'اور زیادہ',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'غلط فائل کی شکل، صرف تصویر فائل اپ لوڈ کی جا سکتی ہے.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'منتخب کرنا',
    'LBL_SELECT_BUTTON_TITLE' => 'منتخب کرنا',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'دستاویز کو تلاش کریں',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'دستاویز کو تلاش کریں',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'رابطہ منتخب کریں',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'رابطہ منتخب کریں',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'رپورٹوں سے منتخب کریں',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'مطلقہ شکایات کو منتخب کریں',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'مطلقہ صارف کو منتخب کریں',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'مطلقہ صارف کو منتخب کریں',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Clear Selection',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Clear Selection',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Clear Selection',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Clear Selection',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Select File',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Select File',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Clear File',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Clear File',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'مطلقہ صارف کو منتخب کریں',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'مطلقہ صارف کو منتخب کریں',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'صارف کو صاف کریں',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'صارف کو صاف کریں',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'اکاؤنٹ منتخب کریں',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'اکاؤنٹ منتخب کریں',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Clear Account',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Clear Account',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Select Campaign',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Select Campaign',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Clear Campaign',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Clear Campaign',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'رابطہ منتخب کریں',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'رابطہ منتخب کریں',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Clear Contact',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Clear Contact',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Select Team',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Select Team',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Clear Team',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Clear Team',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'اس صفحے کو تعمیر کرنے کے لئے وسائل استعمال کیے جاتے ہیں (سوالات، فائلیں)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'سیکنڈ یا وقفہ.',
    'LBL_SERVER_RESPONSE_TIME' => 'خدمت کرنے والا جتنے وقت میں جواب دیتا ہے:',
    'LBL_SERVER_MEMORY_BYTES' => 'بائٹ',
    'LBL_SERVER_MEMORY_USAGE' => 'معلومات دینے والے کی استعمال شدہ انفارمیشن',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'استعمال ڈیزائن{0} ردعمل{1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'معلومات دینے والے کی استعمال شدہ انفارمیشن ہے: ({1}) {0}',
    'LBL_SHIPPING_ADDRESS' => 'شپنگ کا معلوماتی پتہ',
    'LBL_SHOW' => 'دکھانا',
    'LBL_STATE' => 'ریاست یا ملک:',
    'LBL_STATUS_UPDATED' => 'اس واقعہ کیلئے آپ کی حیثیت کو اپ ڈیٹ کر دیا گیا ہے!',
    'LBL_STATUS' => 'حیثیت:',
    'LBL_STREET' => 'سڑک راستہ گلی',
    'LBL_SUBJECT' => 'موضوع',

    'LBL_INBOUNDEMAIL_ID' => 'تحویل کرنے والا پیغام',

    'LBL_ALL_SCHEDULERS' => 'All Schedulers',
    'LBL_LEGACY_SCHEDULERS' => 'Legacy Schedulers',
    'LBL_SCHEDULERS' => 'Schedulers',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Running Legacy Schedulers',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Legacy Schedulers run successfully!',
    'LBL_RUN_SCHEDULERS' => 'Running Schedulers',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Not all Schedulers were successful. See Logs.',
    'LBL_PASSED' => 'Passed',
    'LBL_FAILED' => 'ناکام',

    'LBL_SCENARIO_SALES' => 'فروخت',
    'LBL_SCENARIO_MARKETING' => 'مارکیٹنگ',
    'LBL_SCENARIO_FINANCE' => 'فنانس',
    'LBL_SCENARIO_SERVICE' => 'خدمت',
    'LBL_SCENARIO_PROJECT' => 'منصوبے کی جانچ پڑتال کرنے والا شخص',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'یہ منظر فروخت کی اشیاء کے انتظام کو سہولت مہیا کرتا ہے',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'یہ منظر مارکیٹنگ کی اشیاء کے انتظام کو سہولت مہیا کرتا ہے',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'یہ منظر مالی مُعاملات سے متعلقہ اشیاء کی انتظامیہ کو سہولت دیتا ہے',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'یہ منظر سروس سے متعلقہ اشیاء کے انتظام کو سہولت فراہم کرتا ہے',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'یہ منظر منصوبے سے متعلقہ اشیاء کے انتظام کو سہولت فراہم کرتا ہے',

    'LBL_SYNC' => 'Sync',
    'LBL_TABGROUP_ALL' => 'سب',
    'LBL_TABGROUP_ACTIVITIES' => 'Activities',
    'LBL_TABGROUP_COLLABORATION' => 'اشتراک',
    'LBL_TABGROUP_MARKETING' => 'مارکیٹنگ',
    'LBL_TABGROUP_OTHER' => 'Other',
    'LBL_TABGROUP_SALES' => 'فروخت',
    'LBL_TABGROUP_SUPPORT' => 'کسی کی حمایت کرنا',
    'LBL_TASKS' => 'Tasks',
    'LBL_THOUSANDS_SYMBOL' => 'K',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'محفوظ شدہ ای میل',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'محفوظ شدہ ای میل',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'کسی چیز کو ختم نہ کرنا',
    'LBL_UNDELETE_BUTTON_TITLE' => 'کسی چیز کو ختم نہ کرنا',
    'LBL_UNDELETE_BUTTON' => 'کسی چیز کو ختم نہ کرنا',
    'LBL_UNDELETE' => 'کسی چیز کو ختم نہ کرنا',
    'LBL_UNSYNC' => 'ناملانا',
    'LBL_UPDATE' => 'جدید بنانا',
    'LBL_USER_LIST' => 'صارف کی فہرست',
    'LBL_USERS' => 'Users',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'موجودہ ای میل اندراج کیلئے جانچ پڑتال...',
    'LBL_VERIFY_PORTAL_NAME' => 'موجودہ پورٹل کا نام چیک کر رہا ہے...',
    'LBL_VIEW_IMAGE' => 'دیکھنا',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'پورٹل صارف بنانے میں ناکام',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'پورٹل صارف تشکیل دیا',

    'LNK_ABOUT' => 'کے بارے میں',
    'LNK_ADVANCED_FILTER' => 'اعلی درجے کی فلٹر',
    'LNK_BASIC_FILTER' => 'فوری فلٹر',
    'LBL_ADVANCED_SEARCH' => 'اعلی درجے کی فلٹر',
    'LBL_QUICK_FILTER' => 'فوری فلٹر',
    'LBL_BASIC_FILTER' => 'Basic Filter',
    'LBL_QUICK' => 'Quick',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'سب ظاہر کریں',
    'LNK_CLOSE' => 'بند کریں',
    'LBL_MODIFY_CURRENT_FILTER' => 'مجودہ فلٹر میں تبدیل کرنا',
    'LNK_SAVED_VIEWS' => 'لیوٹ کا انتخاب کرنا',
    'LNK_DELETE' => 'ختم کریں',
    'LNK_EDIT' => 'ردوبدل',
    'LNK_GET_LATEST' => 'جدیدترین حاصل کریں',
    'LNK_GET_LATEST_TOOLTIP' => 'تازہ ترین ورژن کے ساتھ تبدیل کریں',
    'LNK_HELP' => 'مدد',
    'LNK_CREATE' => 'بنانا',
    'LNK_LIST_END' => 'آخر',
    'LNK_LIST_NEXT' => 'اگے',
    'LNK_LIST_PREVIOUS' => 'پچھلا',
    'LNK_LIST_RETURN' => 'فہرست میں واپس جانا',
    'LNK_LIST_START' => 'شروع کریں',
    'LNK_LOAD_SIGNED' => 'نشانی یا علامت',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'دستخط شدہ دستاویز کے ساتھ تبدیل کریں',
    'LNK_PRINT' => 'پرنٹ کریں',
    'LNK_BACKTOTOP' => 'دوبارہ اوپر جانا',
    'LNK_REMOVE' => 'ختم کر دیں',
    'LNK_RESUME' => 'روکی ہوئی چیز کو چلانا',
    'LNK_VIEW_CHANGE_LOG' => 'لاگ کو دیکھیں تبدیل کریں',
    'LBL_CHANGE_LOG' => 'لاگ ان کو تبدیل کریں',

    'NTC_CLICK_BACK' => 'براؤزر بیک بٹن پر کلک کریں اور غلطی کو ٹھیک کریں.',
    'NTC_DATE_FORMAT' => '(yyyy-mm-dd)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'کیا آپ واقعی منتخب کردہ ریکارڈ(ز) ختم کرنا چاہتے ہیں؟',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_TEMPLATE_IS_USED' => 'ٹیمپلیٹ کم از کم ایک ای میل مارکیٹنگ ریکارڈ میں استعمال کیا جاتا ہے. کیا آپ واقعی یہ ختم کرنا چاہتے ہیں؟',
    'NTC_TEMPLATES_IS_USED' => 'مندرجہ ذیل سانچے ای میل مارکیٹنگ ریکارڈوں میں استعمال ہوۂے ہیں. کیا آپ واقعی ان کو ختم کرنا چاہتے ہیں؟' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'کیا آپ واقعی یہ ریکارڈ ختم کرنا چاہتے ہیں؟',
    'NTC_ABORT_CONFIRMATION' => 'Are you sure you want to abort?',
    'LBL_EMAIL_MARKETING_NOT_SENT' => 'Email Marketing status is not Sent, cannot reschedule',
    'NTC_RESUME_CONFIRMATION' => 'Resuming will re-queue failed recipients and continue sending.',
    'LBL_EMAIL_MARKETING_NOT_PAUSED' => 'Email Marketing status is not Paused, cannot resume',
    'LBL_CAMPAIGN_PAUSED_THRESHOLD' => 'This campaign has been paused —',
    'LBL_CAMPAIGN_PAUSED_DYNAMIC_LABEL' => '{{ fields.email-marketing-pause-reason.value }}',
    'NTC_SCHEDULE_CONFIRMATION' => "When Scheduled, The Sending Process will begin once the Scheduled Run Date has been reached.",
    'NTC_DELETE_TEST_ENTRIES' => 'Scheduling will Delete Test Entries.',
    'NTC_DELETE_TEST_ENTRIES_CONFIRMATION' => 'Are you sure you want to delete test entries?',
    'NTC_PROCEED' => 'Would you like to proceed?',
    'NTC_UNSCHEDULE_CONFIRMATION' => 'Unscheduling will set the Status to "Draft".',
    'NTC_UNSCHEDULE_CONFIRMATION_OTHER' => 'The Sending Process will no longer begin, unless Re-Scheduled.',
    'NTC_DELETE_CONFIRMATION_NUM' => 'کیا آپ واقعی اس کو ختم کرنا چاہتے ہیں ',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'کیا آپ واقعی یہ تازہ کرنا چاہتے ہیں ',
    'NTC_DELETE_SELECTED_RECORDS' => ' منتخب کردہ ریکارڈ (ز)؟',
    'NTC_LOGIN_MESSAGE' => 'آپکا صارف نام اور پاس ورڈ درج کریں.',
    'NTC_NO_ITEMS_DISPLAY' => 'کوئی نہیں',
    'NTC_REMOVE_CONFIRMATION' => 'کیا آپ واقعی یہ رشتہ ختم کرنا چاہتے ہیں؟ صرف رشتہ ہٹا دیا جائے گا. ریکارڈ ختم نہیں کیا جائے گا.',
    'NTC_REQUIRED' => 'مطلوبہ ادارے کی ضرورت',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'خوش آمدید کرنا',
    'NTC_YEAR_FORMAT' => 'yyyy',
    'WARN_UNSAVED_CHANGES' => 'آپ تقریباّ اس ریکارڈ کو چھوڑ رہے ہیں کسی بھی تبدیلی کو محفوظ کیے بغیر جو آپ نے ریکارڈ میں بنایا ہے. کیا آپ واقعی اس ریکارڈ کو دور ہٹ جانا چاہتے ہیں؟',
    'ERROR_NO_RECORD' => 'ریکارڈ کو دوبارہ حاصل کرنے میں خرابی. یہ ریکارڈ ختم ہوسکتا ہے یا آپ اسے دیکھنے کا اختیار نہیں رکھ سکتے ہیں.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<b> انتباہ: </ b> آپ کے براؤزر کا ورژن مزید سپرٹڈ نہیں ہے یا آپ غیر فعال کردہ براؤزر کا استعمال کر رہے ہیں.<p> </ p> مندرجہ ذیل براؤزر ورژن کی سفارش کی جاتی ہے:<p> </ p> <ul> <li> انٹرنیٹ ایکسپلورر 10 (مطابقت کے نقطہ نظر کی حمایت نہیں کی گئی) <li> فائر فاکس 32.0 <li> صفاری 5.1 <li> کروم 37 </ ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>انتباہ:</b> آپ کا براؤزر IE مطابقت کے نقطہ نظر میں ہے جس کی حمایت نہیں کی جاتی ہے.',
    'ERROR_TYPE_NOT_VALID' => 'خرابی: یہ قسم درست نہیں ہے.',
    'ERROR_NO_BEAN' => 'لوبیہ حاصل کرنے میں ناکام.',
    'LBL_DUP_MERGE' => 'اسی سے ملتی ہوئی چیز کو تلاش کرنا',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'رکنیت کو منظم کرنا',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'رکنیت کو منعظم کرنے کے لیے ',
    // Ajax status strings
    'LBL_LOADING' => 'لوڈ کر رہا ہے...',
    'LBL_SEARCHING' => 'تلاش کرنا...',
    'LBL_SAVING_LAYOUT' => 'لے آوٹ میں محفوظ کرنا...',
    'LBL_SAVED_LAYOUT' => 'لے آوٹ محفوظ ہو چکا ہے.',
    'LBL_SAVED' => 'محفوظ ہوگیا',
    'LBL_SAVING' => 'محفوظ ہو رہا ہے',
    'LBL_DISPLAY_COLUMNS' => 'کالم نظرآنا',
    'LBL_HIDE_COLUMNS' => 'چھپا ہوا کالم',
    'LBL_COLUMNS' => 'ستون',
    'LBL_SEARCH_CRITERIA' => 'جانچ کے اصول کو تلاش کرنا',
    'LBL_SAVED_VIEWS' => 'محفوظ منظر کو دیکھنا',
    'LBL_PROCESSING_REQUEST' => 'عمل کر رہا ہے...',
    'LBL_REQUEST_PROCESSED' => 'ہو گیا',
    'LBL_AJAX_FAILURE' => 'اےجئ کس کی ناکامی',
    'LBL_MERGE_DUPLICATES' => 'کٹھہ کرنا',
    'LBL_SAVED_FILTER_SHORTCUT' => 'میرا فلٹر',
    'LBL_SEARCH_POPULATE_ONLY' => 'اوپر دیے گۂے تلاش کے فارم کا استعمال کرتے ہوئے تلاش انجام دیں',
    'LBL_DETAILVIEW' => 'تفصیلی منظر دیکھنا',
    'LBL_LISTVIEW' => 'فہرست کو دیکھنا',
    'LBL_EDITVIEW' => 'منظر تبدیل کریں',
    'LBL_BILLING_STREET' => 'سڑک راستہ:',
    'LBL_SHIPPING_STREET' => 'سڑک راستہ:',
    'LBL_SEARCHFORM' => 'سے تلاش کریں',
    'LBL_SAVED_SEARCH_ERROR' => 'برائے مہربانی اس منظر کے لئے ایک نام فراہم کریں.',
    'LBL_DISPLAY_LOG' => 'مظاہرہ کرنا',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'سسٹم',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'ملاقات کا وقت ختم',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'آپ کا سیشن 2 منٹ میں تقریبا ختم ہونے والا ہے. براہ مہربانی اپنے کام کو محفوظ کریں.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'آپ کے سیشن کا وقت ختم ہوگیا ہے.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Meeting',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Call',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'وقت',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'جگہ',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'وضاحت کے ساتھ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'رتبہ: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'کسی چیز کے متعلق: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'سانحہ',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'تقریب ابھی ٹھیک نہیں ہوئ.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'مقام ٹھیک نہیں ہوا.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'شروع کی تاریخ واضح نہیں ہے.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'کوئ حل نہیں ملے.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'کوئی نتیجہ نہیں مل سکا ... شاید اپنے تلاش کے معیار کو تبدیل کریں اور دوبارہ کوشش کریں؟',
    'MSG_LIST_VIEW_NO_RESULTS' => 'No results found for <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'کے طور پر نیا<item2> بنائیں<item1>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'یا اپنے تلاش کے معیار کو تبدیل کریں',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'ابھی تک آپ کا<item3> ایک ریکارڈ بھی یہاں پر محفوظ<item2> نہیں ہوا.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'میرے پسندیدہ میں شامل کریں',
    'LBL_CREATE_CONTACT' => 'رابطہ بنانا',
    'LBL_CREATE_CASE' => 'کیس بنائیں',
    'LBL_CREATE_NOTE' => 'رابطہ رکھنا',
    'LBL_CREATE_OPPORTUNITY' => 'موزوں وقت پیدا کرنا',
    'LBL_SCHEDULE_CALL' => 'لاگ ان کال',
    'LBL_SCHEDULE_MEETING' => 'تَرتيب کار اجلاس',
    'LBL_CREATE_TASK' => 'ٹاسک بنائیں',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'فارم بنانا',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'ویب کا فارم محفوظ کرنا',
    'LBL_AVAILABLE_FIELDS' => 'شعبوں دستیاب ہے',
    'LBL_FIRST_FORM_COLUMN' => 'پہلی شکل کا کالم',
    'LBL_SECOND_FORM_COLUMN' => 'دوسرے کالم سے',
    'LBL_ASSIGNED_TO_REQUIRED' => 'مقرر کردہ تحفیظ غائب ہیں',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'لاپتہ مطلوبہ فیلڈ: متعلقہ مہم',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'ویب کے ذریعے فارم بنائیں ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'بنائے گئے ان فارم کو جمع کیا جا رہا ہے ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'تمام شعبوں کو جمع کرنا',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'تمام شبو کو پھر سیٹ کرنا',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'تمام شعبوں ختم کرنا',
    'LBL_NEXT_BTN' => 'اگے',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'صرف مندرجہ ذیل معاون تصویر کی قسم کے منسلکات کو سراہا جا سکتا ہے: JPG، PNG.',
    'LBL_TRAINING' => 'Community Forum',
    'ERR_MSSQL_DB_CONTEXT' => 'سابق ڈیٹابیس کے طور پر تبدیل کریں',
    'ERR_MSSQL_WARNING' => 'خبردار کرنا:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'غلطی والا دستاویز[file] یہاں سے غائب ہےاس کو بنانے سے بھی قائل ہیں کیونکہ اس کے مطابق ایچ ٹی ایم ایل کی دستاویز نہیں مل رہی تھی.',
    'ERR_CANNOT_FIND_MODULE' => 'غلطی ہے اس ڈیزائن[module] کے ملنے میں.',
    'LBL_ALT_ADDRESS' => 'کوئی پتہ یہ دوسرا پتہ:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'خرابی: ڈسپلے پارامس صف میں \'کلیدی\' اور \'کاپی\' کے عناصر کے لئے دلائل کی ایک غیر مساوی تعداد موجود ہیں.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'عام',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'فلٹر',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'صرف میری اشیا',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'عنوان',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'روو کو شائع کرنا',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'آپ سویٹ سی آر ایم ڈیشلیٹس کی زیادہ سے زیادہ تعداد تک پہنچ چکے ہیں جو آپ کے منظم نے مقرر کیا ہے. مزید شامل کرنے کیلئے براہ کرم سویٹ سی آر ایم ڈیشلیٹ کو ہٹا دیں.',
    'LBL_ADDING_DASHLET' => 'سویٹ سی آر ایم ڈیشلیٹ کو شامل کر رہا ہوں...',
    'LBL_ADDED_DASHLET' => 'سویٹ سی آر ایم ڈیشلیٹ شامل کر دیا گیا ہے',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'کیا آپ واقعی یہ سویٹ سی آر ایم ڈیشلیٹ ہٹانا چاہتے ہیں؟',
    'LBL_REMOVING_DASHLET' => 'سویٹ سی آر ایم ڈیشلیٹ کو ہٹا رہا ہوں...',
    'LBL_REMOVED_DASHLET' => 'سویٹ سی آر ایم ڈیشلیٹ کو ہٹا دیا گیا ہے',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'صفحہ لوڈ کر رہا ہے، برائے مہربانی انتظار کریں...',

    'LBL_RELOAD_PAGE' => 'برائے<a href="javascript: window.location.reload()"> مہربانی ونڈو کو دوبارہ لوڈ کریں اس suite crmکو استعمال کرنے کے لئے.',
    'LBL_ADD_DASHLETS' => 'دشلیٹس کو جمع کریں',
    'LBL_CLOSE_DASHLETS' => 'بند کریں',
    'LBL_OPTIONS' => 'اختیارات',
    'LBL_1_COLUMN' => 'ایک کالم',
    'LBL_2_COLUMN' => 'دو کالم',
    'LBL_3_COLUMN' => 'تین کالم',
    'LBL_PAGE_NAME' => 'صفحے کا نام',

    'LBL_SEARCH_RESULTS' => 'نتائج کو تلاش کرنا',
    'LBL_SEARCH_MODULES' => 'ماڈیولز',
    'LBL_SEARCH_TOOLS' => 'اوزار یا آلات',
    'LBL_SEARCH_HELP_TITLE' => 'تجاویز تلاش کریں',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'تصویر موجود نہیں',

    'LBL_MODULE' => 'ماڈیول',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'جب بائیں طرف سے پتہ کی نقل کریں:',
    'LBL_SAVE_AND_CONTINUE' => 'محفوظ کریں اور جاری رکھیں',

    'LBL_SEARCH_HELP_TEXT' => '<br /><br /><strong> بہت زیادہ اختیاراتمنسوب کردہ ولیس پر کلک کریں</li><li>&nbsp&nbsp;;زیادہ سلیکٹ کرکےمیک کے جو صارف ہیں وہ سی ایم ڈی کو استعمال کریں</li><li>دو منصوبات کے درمیان سے سلیکٹ کرنے کے لیے&nbspپہلی رقم پر کلک کریں;&nbspاور پھر آخری ویلیو پر شفٹ کلک کریں</li></ul><p><strong>جدید تلاش اور لے آوٹ اوپشن کو</strong><br><br> صاف کرنے کے لیے آپ اسکو پیرامیٹر کے ذریعے سے محفوظ<b> کر سکتے ہیںدستاویز لیوٹ میں جو آرڈر ہیں ان کو تیزی سے تلاش کر سکتے ہیں اور ان کا نتائج حال میں نکال سکتےآپ ان کو محفوظ کرسکتے ہیںتلاش اور لے آوٹ کے طور پرتمام محفوظ کیے گئے دستاویز نیم کے ساتھ سرچ لسٹ میں ظاہر ہوں گےسب سے آخر میں جو اپنے دستاویز محفوظ کیا ہوگا وہ سب سے اوپر آئے گا<br><br>آپ اپنی مرضی کے مطابق کے اندر موجود دستاویز کو تبدیل کر سکتے ہیںآپ ان کے کالم کو چھپا سکتے ہیں اور دکھا بھی سکتے ہیں جس فیلڈ میں بوکس کو منتخب کیا ہو گاوہ تلاش ہووے نتایج طور پر سامنے آ رہا ہوگاکے طور پر آپ دیکھ سکتے اور چھپا سکتے ہوتفصیلات اس کے محفوظ ہوئے نام سےاور مقرر کردہ صارف اور مقرر کردہ ٹیم تلاش نتائج کے اندرآپ مجودہ دستاویز میں کالم جمع کروا سکتے ہیں آپ مجودہ پیشے کو انتخاب کر سکتے ہیںچھپی ہوئی لسٹ سے دائیں تیر کے نشان کو استعمال کرکےآپ اس کو منظرعام کردہ دستاویز لسٹ پر لے جائیں اس دستاویز سے آپ اس لسٹ کو ختم کر سکتے ہیں منتخب کریں منظر عام کردہ کالم سے اور دائیں تیر کے نشان سے اس کو چھپائیں <br><br>اگر آپ لے آؤٹ کی سیٹنگ محفوظ کر چکے ہیں تو تو آپس میں لوڈ کرسکتے ہیں کسی وقت بھی سرچ شدہ لسٹ کو آپ دیکھ سکتے ہیں <br> <br> اس کو محفوظ کریں اور تلاش کو یہ بتائیں اور یا لے آؤٹ <ol><li> تلاش کرنے کے لیے نام کو درج کریں میں <b> طور پر محفوظ کریں </b> فیلڈ اینڈ کلک<b> محفوظ </b> محفوظ کردہ لسٹ میں اب یہ نام آجائے گا آپ اپنی مرضی سے اس لسٹ کو ملحق کر سکتے ہیں<b>صاف</b>بٹن</li><li>محفوظ شدہ دستاویز کو دیکھنے کے لیےاس کو محفوظ تلاش لسٹ سے منتخب کریں تلاش شدہ نتائج سامنے آ جائیں گے لیسٹ کے اندر دستاویز </li><li> اس کی ملکیت کو اطلاع کریں لسٹ کے اندر سے تلاش کو محفوظ کریں نیت لاش کو درج کریں لے آؤٹ کے اندر جا کے جدید سرچ ایریا میں جائیں اور منتخب کریں<b> اطلاع</b> اگے کیلئے موجودہ تلاش کو تبدیل کریں </b></li><li> اس کو مٹا کر محفوظ کریں محفوظ تلاش کو منتخب کریں اور کلک کریں <b> ٹھیک </b> ٹھیک ہٹائے گئے مواد کی تصدیق کریں </li></ol><p><strong>تجاویز</strong><br><br>%کو استعمال کرکےآپ اپنی تلاش کو اور زیادہ صاف کر سکتی ہوں مثال کے طور پر اس کی جگہ نتائج کو تلاش کریں کے برابر آپ تلاش شدہ اپپلیس کو تبدیل کر سکتے ہیں ان سے ملتی جلتی تلاش کے اندر اس کو ایپل وارڈ کے ذریعے چلایا جا سکتا ہے آپ کسی اور کی کارکردگی کو ضبط نہیں کر سکتے</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'غلطیکسی حد تک$limit کے لیے پہنچ جائے$module ڈیزائن.',
    'ERROR_NOTIFY_OVERRIDE' => 'غلطی ResourceObserver->notify() ضرورت ہے مطالبات کو تکنا.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'خرابی: مانیٹر بنانے کے قابل نہیں ہے کیونکہ میٹا ڈیٹا ڈیٹا فائل خالی ہے یا فائل موجود نہیں ہے.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'خرابی: درخواست کردہ نام کے لئے کوئی مانیٹر ترتیب نہیں ہے',
    'ERR_UNDEFINED_METRIC' => 'خرابی: غیر معین شدہ میٹرک کے لئے قدر مقرر کرنے سے قاصر ہے',
    'ERR_STORE_FILE_MISSING' => 'خرابی: سٹور پر عمل درآمد کی فائل تلاش کرنے میں ناکام',

    'LBL_MONITOR_ID' => 'مونیٹر کی شناخت',
    'LBL_USER_ID' => 'صارف کی انفرمیشن',
    'LBL_MODULE_NAME' => 'ڈیزائن کا نام',
    'LBL_ITEM_ID' => 'شئے کی شناخت',
    'LBL_ITEM_SUMMARY' => 'شے کا خلاصہ',
    'LBL_ACTION' => 'عمل',
    'LBL_SESSION_ID' => 'نشت کی شناخت',
    'LBL_BREADCRUMBSTACK_CREATED' => 'BreadCrumbStack صارفین کے لیے انفارمیشن بناتا ہے',
    'LBL_VISIBLE' => 'نمودار کو محفوظ',
    'LBL_DATE_LAST_ACTION' => 'آخری ردعمل کی دلیل',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'کیا ہیں پہلے سے نہیں ہے',
    'MSG_IS_MORE_THAN' => 'کیا یہ اس سے زیادہ ہے',
    'MSG_SHOULD_BE' => 'ہونا چاہیے',
    'MSG_OR_GREATER' => 'اس سے بڑھ کر',

    'LBL_LIST' => 'فہرست',
    'LBL_CREATE_BUG' => 'کیڑا پیداکرنا',

    'LBL_OBJECT_IMAGE' => 'نشانہ تصویر',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'تاریخ کا انتخاب',

    'LBL_VALIDATE_RANGE' => 'درست رینج میں نہیں ہے',
    'LBL_CHOOSE_START_AND_END_DATES' => 'براہ کرم دونوں ایک شروع ہونے اور ختم ہونے کی تاریخ کی حد منتخب کریں',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'براہ کرم دونوں ایک شروع ہونے اور ختم ہونے والے حد اندراج کا انتخاب کریں',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'سب',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'غلطی شوا اسکو بین پیرامیٹر کے لیے جمع کرتی ہےشوا ایک دوسرے سے ملتی جلتی نہیں ہوتی نتائج کے اندر.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'خرابی: ماڈیول کے لئے نقشہ سازی کا اندراج لاپتہ ہے.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'خرابی: {0} کنیکٹر کے لئے ڈیٹا حاصل کرنے میں ناکام. سروس فی الحال نا قابل رسائی ہوسکتی ہے یا ترتیب کی ترتیبات غلط ہو سکتی ہے. کنیکٹر کی خرابی کا پیغام: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'IIS / FastCGI SAPI کا استعمال کرتے ہوئے زیادہ سے زیادہ تجربے کے لئے، اپنے php.ini فائل میں fastcgi.logging کو 0 پر مقرر کریں.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'نام',
    'LBL_COLLECTION_PRIMARY' => 'ابتدا یا پہلا',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'مطلوبہ جگہ خالی ہے',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'کے لئے تفویض',
    'LBL_DESCRIPTION' => 'تفصیل',

    'LBL_YESTERDAY' => 'گزرا ہوا کل',
    'LBL_TODAY' => 'آج',
    'LBL_TOMORROW' => 'مستقبل',
    'LBL_NEXT_WEEK' => 'اگلا ہفتہ',
    'LBL_NEXT_MONDAY' => 'ہفتے کا پہلا دن',
    'LBL_NEXT_FRIDAY' => 'اگلا جمعہ کا دن',
    'LBL_TWO_WEEKS' => 'دو ہفتے',
    'LBL_NEXT_MONTH' => 'اگلے مہینے',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'اگلے مہینے کا پہلا دن',
    'LBL_THREE_MONTHS' => 'تین مہینے',
    'LBL_SIXMONTHS' => 'چھہ مہینے',
    'LBL_NEXT_YEAR' => 'اگلے سال',

    //Datetimecombo fields
    'LBL_HOURS' => 'گھنٹے',
    'LBL_MINUTES' => 'منٹس',
    'LBL_MERIDIEM' => 'مریدییم',
    'LBL_DATE' => 'تاریخ',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'خودکار تازگی',

    'LBL_DURATION_DAY' => 'یوم',
    'LBL_DURATION_HOUR' => 'گھنٹہ',
    'LBL_DURATION_MINUTE' => 'ایک منٹ',
    'LBL_DURATION_DAYS' => 'دنوں',
    'LBL_DURATION_HOURS' => 'تسلسل کا گھنٹہ',
    'LBL_DURATION_MINUTES' => 'تسلسل کے منٹس',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'مہینے کا انتخاب',
    'LBL_ENTER_YEAR' => 'سال درج کریں',
    'LBL_ENTER_VALID_YEAR' => 'برائے مہربانی درست سال کا اندراج کریں',

    //File write error label
    'ERR_FILE_WRITE' => 'غلطی کی کوئی دستاویز نہیں بنائی جاتی{0} اپنے سسٹم کی جانچ پڑتال کریں یا سرور سے اجازت لی.',
    'ERR_FILE_NOT_FOUND' => 'خرابی: فائل {0} لوڈ نہیں کر سکتا. براہ کرم سسٹم اور ویب سرور کی اجازتوں کی جانچ پڑتال کریں.',

    'LBL_AND' => 'اور',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'اور دستاویز بھرو نظر آئے پر ہوتا ہے',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'محافظ حفاظت',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
یہ بہت اہم دستاویز ہے جو ہمیں مسل طور پر دیئے گئے ہیںیہ امید کی جا سکتی ہے دستاویز درآمد کے لیے تیار ہیں یہ دستاویز ١ کاما -ڈیلیمیٹڈ ہے csv کسو دستاویز دبال قطار کوالیفائر کی بنا پر

اوپر والاجوک علم دیا گیا ہے دستاویز اور مہد میں آپ دیکھ سکتے ہیں آپ دیکھ سکتے ہیں اس میں اپلیکشن کو یہ نشان نقشہ کشی کے لیے استعمال ہوتا ہے موجودہ انفرمیشن دستاویز کے اندر اور ابلی کیشن ٹنڈر

ڈیٹا بیس میں نام درج کرلی جو کے ہیڈر روو کے طور پر بھی استعمال ہوتی ہے یہ اس وقت درآمد ہے جب آپ پی ایچ پی مائی ایڈمن ٹ استعمال کر رہے ہوں گے یا اگر آپ کوئی دوسرے اوزار استعمال کر رہے ہیں ڈیٹا درآمد کرنے کے لیے 


"اس دستاویز کو سانچے کے طور پر استعمال کرتے ہیں:"
"1 سادہ روو سے ڈیٹا کو مٹانے کے لیے
"2 مددگار لفظ کو مٹانے کے لیے جو آپ بھی لکھ رہے ہیں
"3 آپ اپنے ڈیٹا کو ڈال سکتےہیں appropriate روو اور columns میں 
"4 نامعلوم جگہ کے لیے اپنے دستاویز کو محفوظ کرنا
"5 امپورٹ آپشن پر کلک کریں اپلیکیشن کے مینیو ردعمل سے اور اوپر ڈالنے کے لیئے اس کو انتخاب کریں   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'موجودہ کوئی اطلاع نہیں ہے',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Error while trying to mark notifications as read',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Error while trying to get the value',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'فولڈر کی نزولی',
    'LBL_ALT_SORT_ASC' => 'فولڈر کی نزولی',
    'LBL_ALT_SORT' => 'ترتیب دینا',
    'LBL_ALT_SHOW_OPTIONS' => 'دکھانے کا اختیارات',
    'LBL_ALT_HIDE_OPTIONS' => 'چھپانے کا اختیارات',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'بائیں جانب کی فہرست میں منتخب اندراج منتقل کر دیں',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'دائیں جانب فہرست میں منتخب اندراج منتقل کر دیں',
    'LBL_ALT_MOVE_COLUMN_UP' => 'اوپر ظاہر کردہ فہرست آرڈر میں منتخب اندراج منتقل کر دیں',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'نیچے ظاہر کردہ فہرست آرڈر میں منتخب اندراج منتقل کر دیں',
    'LBL_ALT_INFO' => 'معلومات',
    'MSG_DUPLICATE' => '{0} ریکارڈ جو اپ نے ایجاد کرنے کیلئے دیا ہے ہو سکتا ہے کہ وہ کارڈف نقل {0} ہو جو پہلے مجود ہے. {1} ریکارڈ جو ایک جیسے نام والے ہیں وہ نیچے درج ذیل ہیں<br>تخلیق کرنے کے لئے کلک کریں {1} نیو ایجاد کو جاری رکھنے کے لئے {0} یا ذیل میں موجود ایک {0} موجودہ منتخب کریں.',
    'MSG_SHOW_DUPLICATES' => '{0} ریکارڈشاید آپ کے پاس ہیں یہ اختیار ہے کہ اب ایک جیسے ریکارڈ بنا سکتے{0} ایک ریکارڈ کا دوسرے ریکارڈ کا دستاویز زمینہ ایک جیسا ہےلپسٹک نیچے نئے بنانے کو جاری رکھیں{0} یا منطقہ پر کلک کر کے واپس چلے جائیں بغیر کسی بنائے ڈزین.',
    'LBL_EMAIL_TITLE' => 'ای میل کا پتہ',
    'LBL_EMAIL_OPT_TITLE' => 'ای میل کے پتہ کا آپشن نہیں ہے',
    'LBL_EMAIL_INV_TITLE' => 'پتا درست نہیں ہے',
    'LBL_EMAIL_PRIM_TITLE' => 'بنیادی ای میل پتہ بنائیں',
    'LBL_SELECT_ALL_TITLE' => 'سب کو منتخب کریں',
    'LBL_SELECT_THIS_ROW_TITLE' => 'اس اوو کو منتخب کریں',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'خرابی: اپ لوڈ کرنے کے دوران ایک خرابی تھی. خرابی کا کوڈ: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'غلطی چڑھانے کے درمیان غلطی تھی{0}{1} چڑھانےmaxsize ہے {2} ',
    'UPLOAD_ERROR_HOME_TEXT' => 'خرابی: آپ کے اپ لوڈ کے دوران ایک غلطی تھی، براہ کرم مدد کے لئے منتظم سے رابطہ کریں.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'اپ لوڈ کا سائز{0}) بائٹس) زیادہ سے زیادہ منظور شدہ: {1} بائٹس',
    'UPLOAD_REQUEST_ERROR' => 'ایک خرابی آگئی ہے. براہ کرم اپنے صفحہ کو تازہ کریں اور دوبارہ کوشش کریں.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'ردوبدل',
    'LBL_EDIT_BUTTON_TITLE' => 'ردوبدل',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'ہم شکل',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'ہم شکل',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'd',
    'LBL_DELETE_BUTTON_LABEL' => 'ختم کریں',
    'LBL_DELETE_BUTTON_TITLE' => 'ختم کریں',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'استعمال کنندہ کے مطابق',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'عمل',
    'LBL_TOO_FEW_SELECTED' => 'Invalid number of records selected. You must select a minimum of {min} records.',
    'LBL_TOO_MANY_SELECTED' => 'Invalid number of records selected. You must select a maximum of {max} records.',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'Selecting all records is not available for this action. Please select individual records.',
    'LBL_MISSING_HANDLER_DATA' => 'Unexpected error. Missing bulk action handler data from response',
    'LBL_MISSING_HANDLER' => 'Unexpected error. No handler defined for the select bulk action',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'Unexpected error. Missing bulk action route',
    'LBL_ACTION_ERROR' => 'Unexpected error when calling action',
    'LBL_BULK_ACTION_ERROR' => 'Unexpected error when calling Bulk Action',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'Record(s) deleted successfully',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'Are you sure you want to update the selected record(s)?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'All Record(s) updated successfully',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'Partial success. Some records were not updated. please check log',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'No fields to update',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'No records to update',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_ACLS' => 'Insufficient Privilege, Save action not allowed',
    'LBL_UNEXPECTED_ERROR' => 'Unexpected error. No able to perform action.',
    'LBL_RECORD_DELETE_SUCCESS' => 'Record deleted successfully',
    'LBL_RECORD_DELETE_ALL_SUCCESS' => 'Records deleted successfully',
    'LBL_RECORD_SNOOZE_SUCCESS' => 'Notification Snoozed',
    'LBL_ERROR_SAVING' => 'Error occurred while saving record',
    'LBL_SAVE_BUTTON_KEY' => 'a',
    'LBL_SAVE_BUTTON_LABEL' => 'محفوظ کریں',
    'LBL_NEW_EM_SURVEY' => 'New Survey Email',
    'LBL_NEW_EM_TRANSACTIONAL' => 'New Transactional Email',
    'LBL_NEW_EM_MARKETING' => 'New Marketing Email',
    'LBL_NEW_SURVEY' => 'New Survey',
    'LBL_WEB_TO_LEAD' => 'New Web to Person Form',
    'LBL_TYPE' => 'قسم',
    'LBL_DATE_START' => 'Date Start',
    'LBL_SEND_DATE' => 'ڈیٹا بھیجنا',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'شیڈول',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Unable to unschedule as not scheduled',
    'LBL_SAVE_BUTTON_TITLE' => 'محفوظ کریں',
    'LBL_SAVE_CONTINUE_LABEL' => 'Save And Continue',
    'LBL_CANCEL_BUTTON_KEY' => 'l',
    'LBL_CANCEL_BUTTON_LABEL' => 'منسوخ کریں',
    'LBL_CANCEL_BUTTON_TITLE' => 'منسوخ کریں',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Annual Revenue By Accounts',
    'PIPELINE_BY_SALES_STAGE' => 'سیلز اسٹیج کی طرف سے پائپ لائن',
    'LEADS_BY_SOURCE' => 'Leads By Source',
    'LEADS_BY_STATUS' => 'Leads By Status',
    'ACCOUNT_TYPES_PER_MONTH' => 'New Accounts by Month',

    'ERR_CONNECTOR_NOT_ARRAY' => 'ملانے والی ترتیب میں{0} غلط تریف ہوتی ہےخالی ہے یا استعمال میں نہیں.',
    'ERR_SUHOSIN' => 'سٹریم کو بلاک میں چڑھائی کے ذریعے سہوسن براہ مہربانی جمع کریں&quot;چڑھائی&quot;کے لیے سہوسن وسعت پر عمل مشتمل ہونا سفید لسٹ میں زیادہ suitecrm انفارمیشن کے لیے suitecrm دیکھیں',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'سرور سے برا جواب',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'حوصلہ قطار',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'فروخت کی قیمت',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'ہاتھ سے',
        '5' => 'ہر 5 منٹ میں',
        '15' => 'ہر ٥ منٹ میں',
        '30' => 'ہر ٣٠ منٹ میں',
        '60' => 'ہر گھنٹے',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'یاد دہانی خالی ہے یا غلط ہے.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'کسی بھی پاپ اپ یا ای میل کیلئے یاد دہانی سیٹ نہیں ہے.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'یاد دہانی کے لئے کوئی مدعو نہیں ہے.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'یاد دہانی میں کوئی دعوت نامہ شامل نہیں ہے، کیا آپ یاد دہانی کو دور کرنا چاہتے ہیں؟',
    'LBL_DELETE_REMINDER' => 'یاد دہانی کو ختم کردیں',
    'LBL_OK' => 'درست ہے ٹھیک ہے',
    'LBL_PROCEED' => 'Proceed',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'کالم کو منتخب کریں',
    'LBL_COLUMN_CHOOSER' => 'کالم کو منتخب کرنے والا',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'محفوظ اور تبدیل کریں',
    'LBL_DISPLAYED' => 'منظر عام پر لانا',
    'LBL_HIDDEN' => 'چھپا ہوا',
    'ERR_EMPTY_COLUMNS_LIST' => 'کم از کم ایک زراعت کی ضرورت ہے',

    'LBL_FILTER_HEADER_TITLE' => 'آلہ کے ذریعے الگ کرنا',

    'LBL_CATEGORY' => 'زمرہ جات',
    'LBL_LIST_CATEGORY' => 'زمرہ جات',
    'ERR_FACTOR_TPL_INVALID' => 'فیکٹر کی توثیق کا پیغام غلط ہے، براہ کرم اپنے منتظم سے رابطہ کریں.',
    'LBL_SUBTHEMES' => 'طریقہ',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'نیچے',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'ایک دن',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'تحریکیا شام',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'رات',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'دن',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'ڈراگراف مسودہ',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'یہ عمل اس ای میل کو ختم کر دے گا، کیا آپ جاری رکھنا چاہتے ہیں؟',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Exit compose dialog',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'By leaving the compose dialog all entered information will be lost, do you wish to continue?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'ای میل سانچہ لاگو کریں',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'یہ عمل ای میل جسمانی اور موضوع کے شعبوں کو اوور رائیڈ کرے گا، کیا آپ جاری رکھنا چاہتے ہیں؟',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'اس میں آپشن کی تصدیق کریں',
    'LBL_OPT_IN_TITLE' => 'او پی ٹی میں',
    'LBL_CONFIRM_OPT_IN_DATE' => 'اس میں آپشن کی تاریخ کے مطابق تصدیق کریں',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'مجودہ طریق تک جو اوشن بھیجے گئے ہیں ان کی تصدیق کرنا',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'نا کام تاریخ کو دیکھنا',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Confirm Opt In Token',
    'ERR_OPT_IN_TPL_NOT_SET' => 'او پی ٹی ای میل سانچے میں ترتیب نہیں ہے. براہ مہربانی ای میل کی ترتیبات میں سیٹ اپ کریں.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'آپٹ میں سے ای میل کی ضرورت ہے اس نشانے/قیادت/تعلق/اکاوّنٹ میں سے',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'ناقابل یقین گروپ',
    'LBL_PRIMARY_GROUP' => "پرائمری گروپ",

    // footer
    'LBL_SUITE_TOP' => 'دوبارہ اوپر جانا',
    'LBL_SUITE_SUPERCHARGED' => 'سوٹ سی آر ایم کی طرف سے سوپر چارج',
    'LBL_SUITE_POWERED_BY' => 'شوگر سی آر ایم کی طرف سے محفوظ ہے',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'یہ پروگرام سافٹ ویئرز بلکل مفت ہے آپ اس میں تبدیلیاں کر سکتے ہیں یا اس کی شرائط میں تبدیلیاں کر سکتے ہیں GNU Affer General پبلک لائسنس ورژن ٣ کے طور پر اس کو مفت سافٹ ویئر کی حیثیت سے کیا م جمع کے طور پر اجازت لے کر سورس کوڈ ہیڈر بنے جا سگتے ہیں.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'پاس ورڈ دوبارہ سیٹ کریں',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'ای میل میں تصدیق اپٹیکشن بھیجیں',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'او پی ٹی کی توثیق کریں ای میل بھیجنے میں صرف اکاؤنٹس / رابطوں / لیڈز / امکانات کے لئے',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'او پی ٹی کی توثیق کریں ای میل بھیجنے میں یہ غیر فعال ہے، ای میل کی ترتیبات میں او پی ٹی آپشن کو فعال کریں یا اپنے منظم سے رابطہ کریں.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'ای میل بھیجنے میں او پی ٹی کی توثیق ممکن نہیں ہے کیونکہ رابطے میں بنیادی ای میل پتہ نہیں ہے',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'او پی ٹی کی توثیق ای میل بھیجنے میں ناکام ہو گیا',
    'LBL_CONFIRM_EMAIL_SENT' => 'او پی ٹی کی توثیق میں ای میل کامیابی سے بھیج دی گئی ہے',

    'LBL_SEND_TEST_EMAIL' => 'پیغمات چیک کرنے کے لئے بھیجی',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Please select the Email Addresses / User(s) and/or Target List(s) to send to.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'Email sent successfully',
    'LBL_PROSPECT_LIST_NAME' => 'Target Lists',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'DISPLAYED',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'HIDDEN',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'بند کریں',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'Save Changes',
    'LBL_COLUMN_SELECTOR_MODAL_TITLE' => 'Choose Columns',

    // Two-Factor Authentication
    'LBL_ENTER_AUTH_APP_2FA_CODE' => 'Please enter the verification code from your authenticator app',
    'LBL_ENABLE_2FA_LABEL' => 'Enable Two-Factor Authentication',
    'LBL_BACKUP_CODES' => 'Recovery/Backup Codes',
    'LBL_BACKUP_CODES_INFO' => 'Backup codes are one time passcodes to use when you are unable to verify via your Authenticator app.',
    'LBL_BACKUP_CODES_WARN' => ' WARNING: These codes are only generated once. Please copy BEFORE verifying as these will not be displayed again.',
    'LBL_PROBLEMS_GENERATING_CODE' => 'Problems generating the code?',
    'LBL_BACKUP_CODES_FALLBACK_INSTRUCTIONS' => 'Use one of the backup codes (it expires after being used)',
    'LBL_OTP_SETUP' => 'Use a OTP (one time password) authenticator on your mobile or computer to enable 2FA (Two-Factor Authentication)',
    'LBL_QR_CODE_HELP' => "If you haven't already, please download an Authenticator Application (such as FreeOTP or Google Authenticator). Use that app to scan the QR code.",
    'LBL_USE_SECRET' => "Unable to scan the QR Code?",
    'LBL_USE_SECRET_DESC' => "If you are unable to scan the QR code, please enter the secret below manually into your authenticator app.",
    'LBL_HIDE_SECRET' => "Hide TOTP Secret",
    'LBL_2FA_LOGIN_CANCEL' => 'Two Factor Authentication cancelled',

    'LBL_FACTOR_AUTH_DISABLE' => 'Two Factor Authentication was Disabled',
    'LBL_FACTOR_AUTH_SUCCESS' => 'Two Factor Authentication was Successful',
    'LBL_FACTOR_AUTH_FAIL' => "Two Factor Authentication failed. Try again.",
    'LBL_FACTOR_AUTH_TOO_MANY_ATTEMPTS' => 'Too many incorrect codes. Try again later.',

    'LBL_VERIFY_2FA' => 'Verify Code',
    'LBL_TWO_FACTOR_AUTH' => 'Two Factor Authentication',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD' => 'Authenticator app',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD_DESCRIPTION' => 'Use an authentication app to generate 2-factor authentication codes when prompted',
    'LBL_ENABLE' => 'فعال',
    'LBL_ENABLED' => 'فعال کریں',
    'LBL_DISABLE' => 'غیر فعال',
    'LBL_GENERATED' => 'Generated',
    'LBL_REGENERATE_CODES' => 'Regenerate',
    'LBL_REGENERATED_BACKUP_CODES' => 'Backup Codes Regenerated'

);

$app_list_strings['moduleList']['Library'] = 'لائبریری';
$app_list_strings['moduleList']['EmailAddresses'] = 'ای میل پتہ';
$app_list_strings['project_priority_default'] = 'درمیانہ';
$app_list_strings['project_priority_options'] = array(
    'High' => 'High',
    'Medium' => 'درمیانہ',
    'Low' => 'Low',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Consent',
    'contract' => 'ٹھیکہ',
    'legal_obligation' => 'Legal obligation',
    'protection_of_interest' => 'Protection of interest',
    'public_interest' => 'لوگوں کی دلچسپی',
    'legitimate_interest' => 'Legitimate interest',
    'withdrawn' => 'واپس لینا نکلوانا',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'ویب سائٹ',
    'phone' => 'فون',
    'given_to_user' => 'Given to User',
    'email' => 'Email',
    'third_party' => 'Third Party',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'علم کی بنیاد';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'ابودہبی',
    'ADEN' => 'بہشت',
    'AFGHANISTAN' => 'افغانستان',
    'ALBANIA' => 'البانیا',
    'ALGERIA' => 'الجزائر',
    'AMERICAN SAMOA' => 'امریکن ساموا',
    'ANDORRA' => 'انڈورا',
    'ANGOLA' => 'انگولا',
    'ANTARCTICA' => 'انٹارکٹیکا',
    'ANTIGUA' => 'انٹیگا',
    'ARGENTINA' => 'ارجنٹائن',
    'ARMENIA' => 'آرمینیا',
    'ARUBA' => 'اربا',
    'AUSTRALIA' => 'آسٹریلیا',
    'AUSTRIA' => 'آسٹریلیا',
    'AZERBAIJAN' => 'آذربائیجان',
    'BAHAMAS' => 'بہاماز',
    'BAHRAIN' => 'بحرین',
    'BANGLADESH' => 'بنگلہ دیش',
    'BARBADOS' => 'بارباڈوس',
    'BELARUS' => 'بیلاروس',
    'BELGIUM' => 'بیلجیم',
    'BELIZE' => 'بیلیز',
    'BENIN' => 'بنیں',
    'BERMUDA' => 'برمودہ',
    'BHUTAN' => 'بھوٹان',
    'BOLIVIA' => 'بولیویا',
    'BOSNIA' => 'بوسنیا',
    'BOTSWANA' => 'بوٹسوانا',
    'BOUVET ISLAND' => 'بووت اسلنڈ',
    'BRAZIL' => 'برازیل',
    'BRITISH ANTARCTICA TERRITORY' => 'برٹش انٹارکٹیکا ٹیررتورے',
    'BRITISH INDIAN OCEAN TERRITORY' => 'برٹش انٹارکٹیکا ٹیررتورے',
    'BRITISH VIRGIN ISLANDS' => 'برٹش ویرین جزائر',
    'BRITISH WEST INDIES' => 'برٹش ویسٹ انڈیز',
    'BRUNEI' => 'برنی',
    'BULGARIA' => 'بلغاریہ',
    'BURKINA FASO' => 'برکینا فوسو',
    'BURUNDI' => 'برونڈی',
    'CAMBODIA' => 'کمبوڈیا',
    'CAMEROON' => 'کیمیرون',
    'CANADA' => 'کینیڈا',
    'CANAL ZONE' => 'کینال زون',
    'CANARY ISLAND' => 'کیناری آئی لینڈ',
    'CAPE VERDI ISLANDS' => 'کیپ وردے جزائر',
    'CAYMAN ISLANDS' => 'کیمن سلطنت',
    'CHAD' => 'چاڈ',
    'CHANNEL ISLAND UK' => 'چینل آئی لینڈ برطانیہ',
    'CHILE' => 'چلی',
    'CHINA' => 'چین',
    'CHRISTMAS ISLAND' => 'جزیرہ کرسمس',
    'COCOS (KEELING) ISLAND' => 'کوکوس (کیلنگ) جزیرے',
    'COLOMBIA' => 'کولمبیا',
    'COMORO ISLANDS' => 'کامورو جزائر',
    'CONGO' => 'کنگو',
    'CONGO KINSHASA' => 'کانگو کنشاسا',
    'COOK ISLANDS' => 'کوکو جزیرے',
    'COSTA RICA' => 'کوسٹا ریکا',
    'CROATIA' => 'کروشیا',
    'CUBA' => 'کیوبا',
    'CURACAO' => 'کراکاؤ',
    'CYPRUS' => 'سائپرس',
    'CZECH REPUBLIC' => 'جمہوریہ چیک',
    'DAHOMEY' => 'ڈوممی',
    'DENMARK' => 'ڈنمارک',
    'DJIBOUTI' => 'ڈیبوٹی',
    'DOMINICA' => 'ڈومینیکی',
    'DOMINICAN REPUBLIC' => 'ڈومینیکن ریپبلک',
    'DUBAI' => 'ڈوبی',
    'ECUADOR' => 'ایکواڈور',
    'EGYPT' => 'مصر',
    'EL SALVADOR' => 'ال سلواڈور',
    'EQUATORIAL GUINEA' => 'اکیولیئل یونین',
    'ESTONIA' => 'ایسٹونیا',
    'ETHIOPIA' => 'ایتھوپیا',
    'FAEROE ISLANDS' => 'فریئر جزائر',
    'FALKLAND ISLANDS' => 'فل لینڈ جزائر',
    'FIJI' => 'فجی',
    'FINLAND' => 'فن لینڈ',
    'FRANCE' => 'فرانس',
    'FRENCH GUIANA' => 'فرانسیسی گیانا',
    'FRENCH POLYNESIA' => 'فرانسیسی پالینیشیا',
    'GABON' => 'گیبون',
    'GAMBIA' => 'گیمبیا',
    'GEORGIA' => 'جورجیا',
    'GERMANY' => 'جرمنی',
    'GHANA' => 'گھانا',
    'GIBRALTAR' => 'جبل الطارق',
    'GREECE' => 'گریس',
    'GREENLAND' => 'گرین لینڈ',
    'GUADELOUPE' => 'گواڈیلوپ',
    'GUAM' => 'گوام',
    'GUATEMALA' => 'گووَاتمالا',
    'GUINEA' => 'گنئ',
    'GUYANA' => 'گیانا',
    'HAITI' => 'ہیٹی',
    'HONDURAS' => 'آزادی ثقافت',
    'HONG KONG' => 'ہانگ کانگ',
    'HUNGARY' => 'بھوکا',
    'ICELAND' => 'برفیلی زمین',
    'IFNI' => 'افنا',
    'INDIA' => 'انڈیا',
    'INDONESIA' => 'انڈونیشیا',
    'IRAN' => 'ایران',
    'IRAQ' => 'عراق',
    'IRELAND' => 'آئرلینڈ',
    'ISRAEL' => 'اسرائیل',
    'ITALY' => 'اٹلی',
    'IVORY COAST' => 'آئیوری کوسٹ',
    'JAMAICA' => 'جمیئکا',
    'JAPAN' => 'جاپان',
    'JORDAN' => 'جورڈن',
    'KAZAKHSTAN' => 'کازاکستان',
    'KENYA' => 'کینیا',
    'KOREA' => 'کوریا',
    'KOREA, SOUTH' => 'جنوبی کوریا',
    'KUWAIT' => 'کوویت',
    'KYRGYZSTAN' => 'کریگزستان',
    'LAOS' => 'لاوس',
    'LATVIA' => 'لاٹویا',
    'LEBANON' => 'لبنان',
    'LEEWARD ISLANDS' => 'لیواردجزائر',
    'LESOTHO' => 'لسوٹھو',
    'LIBYA' => 'لیبیا',
    'LIECHTENSTEIN' => 'لیفٹسٹائن',
    'LITHUANIA' => 'لتھونیا',
    'LUXEMBOURG' => 'لزیمبورگ',
    'MACAO' => 'مکاو',
    'MACEDONIA' => 'مقدونیہ',
    'MADAGASCAR' => 'مداگاسکر',
    'MALAWI' => 'ملاوی',
    'MALAYSIA' => 'ملیشیا',
    'MALDIVES' => 'مالدیپ',
    'MALI' => 'مالی',
    'MALTA' => 'مالٹا',
    'MARTINIQUE' => 'مارنٹیک',
    'MAURITANIA' => 'مورطانیہ',
    'MAURITIUS' => 'ماریشس',
    'MELANESIA' => 'میلانیسیا',
    'MEXICO' => 'میکسکو',
    'MOLDOVIA' => 'مالدووا',
    'MONACO' => 'موناکو',
    'MONGOLIA' => 'منگولیا',
    'MOROCCO' => 'مراقشی',
    'MOZAMBIQUE' => 'موزمبیق',
    'MYANAMAR' => 'میانامر',
    'NAMIBIA' => 'نمیبیا',
    'NEPAL' => 'نیپال',
    'NETHERLANDS' => 'نیدرلینڈ',
    'NETHERLANDS ANTILLES' => 'نیدرلینڈویسٹ انڈیز میں جزائر کا ایک گروپ',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'نیدرلینڈویسٹ انڈیز میں جزائر کا ایک گروپ قدرتی جگہ',
    'NEW CALADONIA' => 'نیوکالیڈونیا',
    'NEW HEBRIDES' => 'نئے آبنائے',
    'NEW ZEALAND' => 'نیوزی لینڈ',
    'NICARAGUA' => 'نائی کاراگوا',
    'NIGER' => 'نائیجر',
    'NIGERIA' => 'نائیجریا',
    'NORFOLK ISLAND' => 'نارفولک جزیرہ',
    'NORWAY' => 'ناروے',
    'OMAN' => 'اومان',
    'OTHER' => 'دوسرے',
    'PACIFIC ISLAND' => 'امریکہ کے جزائر',
    'PAKISTAN' => 'پاکستان',
    'PANAMA' => 'پانامہ',
    'PAPUA NEW GUINEA' => 'پاپانیوگنی',
    'PARAGUAY' => 'پراگوے',
    'PERU' => 'پرو',
    'PHILIPPINES' => 'فلپائن',
    'POLAND' => 'پولینڈ',
    'PORTUGAL' => 'پرتگال',
    'PORTUGUESE TIMOR' => 'مشرقی تیمور',
    'PUERTO RICO' => 'پرٹورکو',
    'QATAR' => 'قطر',
    'REPUBLIC OF BELARUS' => 'جمہوریہ بیلاروس',
    'REPUBLIC OF SOUTH AFRICA' => 'جنوبی افریقہ کی جمہوریت',
    'REUNION' => 'اکٹھے ہونا',
    'ROMANIA' => 'رومانیہ',
    'RUSSIA' => 'رشیا',
    'RWANDA' => 'روانڈا',
    'RYUKYU ISLANDS' => 'ریوکیوجزاِر',
    'SABAH' => 'صباح',
    'SAN MARINO' => 'سان مارینو',
    'SAUDI ARABIA' => 'سعودی عربیہ',
    'SENEGAL' => 'سینگال',
    'SERBIA' => 'سربیا',
    'SEYCHELLES' => 'سے شلز',
    'SIERRA LEONE' => 'سیرالیون',
    'SINGAPORE' => 'سنگاپور',
    'SLOVAKIA' => 'سلووکیا',
    'SLOVENIA' => 'سلوونیا',
    'SOMALILIAND' => 'سومالالینڈ',
    'SOUTH AFRICA' => 'جنوبی افریقہ',
    'SOUTH YEMEN' => 'جنوبی یمین',
    'SPAIN' => 'سپین',
    'SPANISH SAHARA' => 'سپین کا صحرا',
    'SRI LANKA' => 'سری لنکا',
    'ST. KITTS AND NEVIS' => 'سینٹ کیٹزناوس',
    'ST. LUCIA' => 'سینٹ لوسیا',
    'SUDAN' => 'سوڈان',
    'SURINAM' => 'سورینام',
    'SW AFRICA' => 'ساوّتھ افریقہ',
    'SWAZILAND' => 'سوازی لینڈ',
    'SWEDEN' => 'سویڈن',
    'SWITZERLAND' => 'سّوٹزرلینڈ',
    'SYRIA' => 'سریا',
    'TAIWAN' => 'تائوان',
    'TAJIKISTAN' => 'تاجکستان',
    'TANZANIA' => 'تنزانیہ',
    'THAILAND' => 'تھائ لینڈ',
    'TONGA' => 'ٹونگا',
    'TRINIDAD' => 'ٹرینڈیڈ',
    'TUNISIA' => 'تنسیا',
    'TURKEY' => 'ترکی',
    'UGANDA' => 'یوگنڈا',
    'UKRAINE' => 'یوکرین',
    'UNITED ARAB EMIRATES' => 'متحدہ عرب امارات',
    'UNITED KINGDOM' => 'متحدہ سلطنت یونائیٹڈ کنگڈم',
    'URUGUAY' => 'یوروگاۂے',
    'US PACIFIC ISLAND' => 'امریکہ کے جزائر',
    'US VIRGIN ISLANDS' => 'امریکہ کے جزائر',
    'USA' => 'امریکہ',
    'UZBEKISTAN' => 'ازبکستان',
    'VANUATU' => 'وانوتو',
    'VATICAN CITY' => 'ویٹی کن سٹی',
    'VENEZUELA' => 'وینزویلا',
    'VIETNAM' => 'ویت نام',
    'WAKE ISLAND' => 'ویک جزیرہ',
    'WEST INDIES' => 'ویسٹ انڈیز',
    'WESTERN SAHARA' => 'مغربی صحرا',
    'YEMEN' => 'یمن',
    'ZAIRE' => 'زائر',
    'ZAMBIA' => 'زمبیا',
    'ZIMBABWE' => 'زمبابوے',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'بیگ-٥ (تائیوان اینڈ ھونگ کونگ)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => '١٢٥١ (مس سیریلک',
    'CP1252' => 'CP1252 (MS مغربی یورپی ون اور یو ایس اے',
    'EUC-CN' => 'EUC-CN چینیز کو کھولنا GB2312)',
    'EUC-JP' => 'یورپی یونین-جی پی (یونیسی جاپانی)',
    'EUC-KR' => 'یورپی یونین - کر (کورین)',
    'EUC-TW' => 'یورپی یونین- TW (تائیوان)',
    'ISO-2022-JP' => 'اسو-٢٠٢٢-جپ (جپںسے)',
    'ISO-2022-KR' => 'اسو-٢٠٢٢-کر (کوریا)',
    'ISO-8859-1' => 'اسو-٨٨٥٩-١ (ویسٹرن یورپین اینڈ اس)',
    'ISO-8859-2' => 'اسو-٨٨٥٩-٢ (سینٹرل اینڈ ایسٹرن یورپین)',
    'ISO-8859-3' => 'اسو-٨٨٥٩-٣ (لاتیں ٣)',
    'ISO-8859-4' => 'اسو-٨٨٥٩-٤ (لاتیں ٤)',
    'ISO-8859-5' => 'اسو-٨٨٥٩-٥ (سیریلک)',
    'ISO-8859-6' => 'اسو-٨٨٥٩-٦ (عربک)',
    'ISO-8859-7' => 'اسو-٨٨٥٩-٧ (گریک)',
    'ISO-8859-8' => 'اسو-٨٨٥٩-٨ (ہیبریو)',
    'ISO-8859-9' => 'اسو-٨٨٥٩-٩ (لاتیں ٥)',
    'ISO-8859-10' => 'اسو-٨٨٥٩-١٠ (لاتیں ٦)',
    'ISO-8859-13' => 'اسو-٨٨٥٩-١٣ (لاتیں ٧)',
    'ISO-8859-14' => 'اسو-٨٨٥٩-١٤ (لاتیں ٨)',
    'ISO-8859-15' => 'اسو-٨٨٥٩-١٥ (لاتیں ٩)',
    'KOI8-R' => 'ك٨-ر (سیریلک رسسیان)',
    'KOI8-U' => 'ك٨-و (سیریلک اکرانیان)',
    'SJIS' => 'سجس (مس جپںسے',
    'UTF-8' => 'یوٹی ٹی ایف-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'افریقہ/الگیرس',
    'Africa/Luanda' => 'افریقہ /لوانڈا',
    'Africa/Porto-Novo' => 'افریقہ/پورٹو-نوو',
    'Africa/Gaborone' => 'افریقہ/گیبورون',
    'Africa/Ouagadougou' => 'Africa / Uganda',
    'Africa/Bujumbura' => 'افریقہ/بجمبورا',
    'Africa/Douala' => 'افریقہ /ڈولا',
    'Atlantic/Cape_Verde' => 'اٹلانٹک/کیپ وردے',
    'Africa/Bangui' => 'افریقہ/بنگی',
    'Africa/Ndjamena' => 'افریقہ/ندجمینہ',
    'Indian/Comoro' => 'انڈین/کومورو',
    'Africa/Kinshasa' => 'افریقہ/کنشاسا',
    'Africa/Lubumbashi' => 'افریقہ/لبمباشی',
    'Africa/Brazzaville' => 'افریقہ/برازاویل',
    'Africa/Abidjan' => 'افریقہ/عابد جان',
    'Africa/Djibouti' => 'افریقہ/جبوتی',
    'Africa/Cairo' => 'افریقہ/قاہرہ',
    'Africa/Malabo' => 'افریقہ /ملابو',
    'Africa/Asmera' => 'افریقہ/اسمرہ',
    'Africa/Addis_Ababa' => 'افریقہ/عدس ابابا',
    'Africa/Libreville' => 'افریقہ/لبرویللے',
    'Africa/Banjul' => 'افریقہ/بینجل',
    'Africa/Accra' => 'افریقہ/عکرہ',
    'Africa/Conakry' => 'افریقہ/کوناکرے',
    'Africa/Bissau' => 'افریقہ /بساؤ',
    'Africa/Nairobi' => 'افریقہ/نیروبی',
    'Africa/Maseru' => 'افریقہ/ماسیرو',
    'Africa/Monrovia' => 'افریقہ/مونرویہ',
    'Africa/Tripoli' => 'افریقہ/ترپولی',
    'Indian/Antananarivo' => 'انڈیا/انتنناارو',
    'Africa/Blantyre' => 'افریقہ/دھمکی',
    'Africa/Bamako' => 'افریقہ/بماکو',
    'Africa/Nouakchott' => 'افریقہ/نواکچوٹ',
    'Indian/Mauritius' => 'انڈیا/ماریش',
    'Indian/Mayotte' => 'انڈیا/مایوٹی',
    'Africa/Casablanca' => 'افریقہ/کاسابلنکا',
    'Africa/El_Aaiun' => 'افریقہ/العیون',
    'Africa/Maputo' => 'افریقہ/ماپعٹو',
    'Africa/Windhoek' => 'افریقہ/وانڈہوک',
    'Africa/Niamey' => 'افریقہ/ناامی',
    'Africa/Lagos' => 'افریقہ/لاگوس',
    'Indian/Reunion' => 'انڈین/رانوں',
    'Africa/Kigali' => 'افریقہ/کیگالی',
    'Atlantic/St_Helena' => 'اٹلانٹک/ست. ہیلینا',
    'Africa/Sao_Tome' => 'افریقہ/ساوَٹومے',
    'Africa/Dakar' => 'افریقہ/ڈاکار',
    'Indian/Mahe' => 'انڈین/مھ',
    'Africa/Freetown' => 'افریقہ/فری ٹاون',
    'Africa/Mogadishu' => 'افریقہ/موغادیشو',
    'Africa/Johannesburg' => 'افریقہ/جوہانسبرگ',
    'Africa/Khartoum' => 'افریقہ/خرطوم',
    'Africa/Mbabane' => 'افریقہ/مبابانی',
    'Africa/Dar_es_Salaam' => 'افریقہ/دارالسلام',
    'Africa/Lome' => 'افریقہ/لومی',
    'Africa/Tunis' => 'افریقہ/تیونس',
    'Africa/Kampala' => 'افریقہ/کمپالا',
    'Africa/Lusaka' => 'افریقہ/لوساکا',
    'Africa/Harare' => 'افریقہ/ہریر',
    'Antarctica/Casey' => 'انٹارکٹیکا/کسے',
    'Antarctica/Davis' => 'انٹارکٹیکا/دوس',
    'Antarctica/Mawson' => 'انٹارکٹیکا/موسوں',
    'Indian/Kerguelen' => 'انڈین/کرگیلیں',
    'Antarctica/DumontDUrville' => 'انٹارکٹیکا/دمونتدروللے',
    'Antarctica/Syowa' => 'انٹارکٹیکا/سیوا',
    'Antarctica/Vostok' => 'انٹارکٹیکا/ووستوک',
    'Antarctica/Rothera' => 'انٹارکٹیکا/روٹھیرا',
    'Antarctica/Palmer' => 'انٹارکٹیکا/پامر',
    'Antarctica/McMurdo' => 'انٹارکٹیکا/مکمردو',
    'Asia/Kabul' => 'آسیہ/کابل',
    'Asia/Yerevan' => 'آسیہ/یریوان',
    'Asia/Baku' => 'آسیہ/باکو',
    'Asia/Bahrain' => 'آسیہ/بحرین',
    'Asia/Dhaka' => 'آسیہ/ڈھاکہ',
    'Asia/Thimphu' => 'آسیہ/ٹھمپھو',
    'Indian/Chagos' => 'انڈین/چاگوس',
    'Asia/Brunei' => 'آسیہ/برنی',
    'Asia/Rangoon' => 'آسیہ/رنگوں',
    'Asia/Phnom_Penh' => 'آسیہ/فنوم پنہ',
    'Asia/Beijing' => 'آسیہ/بیجنگ',
    'Asia/Harbin' => 'آسیہ/ہربن',
    'Asia/Shanghai' => 'آسیہ/شنگھائی',
    'Asia/Chongqing' => 'آسیہ/چونگقنگ',
    'Asia/Urumqi' => 'آسیہ/ارمقی',
    'Asia/Kashgar' => 'آسیہ/کاشگر',
    'Asia/Hong_Kong' => 'آسیہ/ھونگ کونگ',
    'Asia/Taipei' => 'آسیہ/تائپی',
    'Asia/Macau' => 'آسیہ/مکاؤ',
    'Asia/Nicosia' => 'آسیہ/نکوسیا',
    'Asia/Tbilisi' => 'آسیہ/تبلیسی',
    'Asia/Dili' => 'آسیہ/دلی',
    'Asia/Calcutta' => 'آسیہ /کلکتہ',
    'Asia/Jakarta' => 'آسیہ/جکارتہ',
    'Asia/Pontianak' => 'آسیہ/پونتیانک',
    'Asia/Makassar' => 'آسیہ/مکسّر',
    'Asia/Jayapura' => 'آسیہ/جیپرا',
    'Asia/Tehran' => 'ایشیا تہران',
    'Asia/Baghdad' => 'ایشیا بغداد',
    'Asia/Jerusalem' => 'ایشیاجیرسالم',
    'Asia/Tokyo' => 'ایشیا ٹوکیو',
    'Asia/Amman' => 'ایشیا عمان',
    'Asia/Almaty' => 'یشیا/ الماتے',
    'Asia/Qyzylorda' => 'ایشیا/ قیزیلوردہ',
    'Asia/Aqtobe' => 'ایشیا/ اقتوبے',
    'Asia/Aqtau' => 'ایشیا/ اقتاؤ',
    'Asia/Oral' => 'یشیا/ ارل',
    'Asia/Bishkek' => 'ایشیا/ بشکک',
    'Asia/Seoul' => 'ایشیا/ سول',
    'Asia/Pyongyang' => 'ایشیا /پیانگ یانگ',
    'Asia/Kuwait' => 'یشیا/ کویت',
    'Asia/Vientiane' => 'یشیا/ کویت',
    'Asia/Beirut' => 'ایشیا/ وینٹیانے',
    'Asia/Kuala_Lumpur' => 'ایشیا /بیروت',
    'Asia/Kuching' => 'ایشیا/ کالا لمپور',
    'Indian/Maldives' => 'ایشیا /ملدوس',
    'Asia/Hovd' => 'ایشیا /الانباتر',
    'Asia/Ulaanbaatar' => 'آسیہ /الانباتر',
    'Asia/Choibalsan' => 'ایشیا /چویبلسان',
    'Asia/Katmandu' => 'ایشیا /کاٹھمنڈو',
    'Asia/Muscat' => 'ایشیا /مسقط',
    'Asia/Karachi' => 'ایشیا /کراچی',
    'Asia/Gaza' => 'ایشیا /گزا',
    'Asia/Manila' => 'ایشیا /منلا',
    'Asia/Qatar' => 'ایشیا /قطر',
    'Asia/Riyadh' => 'ایشیا /قطر',
    'Asia/Singapore' => 'ایشیا /سنگاپور',
    'Asia/Colombo' => 'ایشیا /کولمبو',
    'Asia/Damascus' => 'ایشیا /دامسکس',
    'Asia/Dushanbe' => 'ایشیا /دامسکس',
    'Asia/Bangkok' => 'ایشیا /بینکاک',
    'Asia/Ashgabat' => 'ایشیا /بینکاک',
    'Asia/Dubai' => 'آسیہ/دبئی',
    'Asia/Samarkand' => 'ایشیا /سمرکنڈ',
    'Asia/Tashkent' => 'ایشیا /تشکینٹ',
    'Asia/Saigon' => 'ایشیا /سیگوں',
    'Asia/Aden' => 'ایشیا /ادیں',
    'Australia/Darwin' => 'ایشیا /داروں',
    'Australia/Perth' => 'ایشیا /پرتھ',
    'Australia/Brisbane' => 'آسٹریلیا/برسبین',
    'Australia/Lindeman' => 'آسٹریلیا/لندیمن',
    'Australia/Adelaide' => 'آسٹریلیا/یڈیلیڈ',
    'Australia/Hobart' => 'آسٹریلیا/ہوبارٹ',
    'Australia/Currie' => 'آسٹریلیا/کررے',
    'Australia/Melbourne' => 'آسٹریلیا/میلبورن',
    'Australia/Sydney' => 'آسٹریلیا/سڈنی',
    'Australia/Broken_Hill' => 'آسٹریلیا/بروکن ہل',
    'Indian/Christmas' => 'انڈین/کرسمس',
    'Pacific/Rarotonga' => 'پیسفک/رہروتونگا',
    'Indian/Cocos' => 'انڈین/کوکوس',
    'Pacific/Fiji' => 'انڈین/کوکوس',
    'Pacific/Gambier' => 'پیسفک/گیمبیئر',
    'Pacific/Marquesas' => 'پیسفک/مرقیساس',
    'Pacific/Tahiti' => 'پیسفک/مرقیساس',
    'Pacific/Guam' => 'پیسفک/گوام',
    'Pacific/Tarawa' => 'پیسفک/تروا',
    'Pacific/Enderbury' => 'پیسفک/یندربرے',
    'Pacific/Kiritimati' => 'پیسفک/کریتیمتی',
    'Pacific/Saipan' => 'پیسفک/سپن',
    'Pacific/Majuro' => 'پیسفک/مجرو',
    'Pacific/Kwajalein' => 'پیسفک/کواجلین',
    'Pacific/Truk' => 'پیسفک/ترک',
    'Pacific/Pohnpei' => 'پیسفک /پوھنپی',
    'Pacific/Kosrae' => 'پیسفک/کوسرے',
    'Pacific/Nauru' => 'پیسفک/نورو',
    'Pacific/Noumea' => 'پیسفک/نومیا',
    'Pacific/Auckland' => 'پیسفک/آکلینڈ',
    'Pacific/Chatham' => 'پیسفک/چتہم',
    'Pacific/Niue' => 'پیسفک/نوے',
    'Pacific/Norfolk' => 'پیسفک/نارفوک',
    'Pacific/Palau' => 'پیسفک/نارفوک',
    'Pacific/Port_Moresby' => 'پیسفک/پورٹ مورسبے',
    'Pacific/Pitcairn' => 'پیسفک/پورٹ مورسبے',
    'Pacific/Pago_Pago' => 'پیسفک/پگو پگو',
    'Pacific/Apia' => 'پیسفک/ایپیا',
    'Pacific/Guadalcanal' => 'پیسفک/گادلکنل',
    'Pacific/Fakaofo' => 'پیسفک/فکوفو',
    'Pacific/Tongatapu' => 'پیسفک/تونگتاپو',
    'Pacific/Funafuti' => 'پیسفک/فنفتی',
    'Pacific/Johnston' => 'پیسفک/جوہنستوں',
    'Pacific/Midway' => 'پیسفک/مڈوے',
    'Pacific/Wake' => 'پیسفک/مڈوے',
    'Pacific/Efate' => 'پیسفک/یفتے',
    'Pacific/Wallis' => 'پیسفک/واللس',
    'Europe/London' => 'یورپ/لندن',
    'Europe/Dublin' => 'یورپ/ڈبلن',
    'WET' => 'ویٹ',
    'CET' => 'کٹ',
    'MET' => 'مت',
    'EET' => 'یت',
    'Europe/Tirane' => 'یورپ/ترانے',
    'Europe/Andorra' => 'یورپ/انڈورا',
    'Europe/Vienna' => 'یورپ/ویانا',
    'Europe/Minsk' => 'یورپ/منسک',
    'Europe/Brussels' => 'یورپ/برسلز',
    'Europe/Sofia' => 'یورپ/صوفیہ',
    'Europe/Prague' => 'یورپ/پراگ',
    'Europe/Copenhagen' => 'یورپ/کوپن ہیگن',
    'Atlantic/Faeroe' => 'اٹلانٹک/فیروۓ',
    'America/Danmarkshavn' => 'امریکا/دانمرکشہوں',
    'America/Scoresbysund' => 'امریکا/سکورسبیسند',
    'America/Godthab' => 'امریکا/گودتہب',
    'America/Thule' => 'امریکا/تھلے',
    'Europe/Tallinn' => 'یورپ/ٹالن',
    'Europe/Helsinki' => 'یورپ/ہیلسنکی',
    'Europe/Paris' => 'یورپ/پیرس',
    'Europe/Berlin' => 'یورپ/برلن',
    'Europe/Gibraltar' => 'یورپ/جبرالٹر',
    'Europe/Athens' => 'یورپ/ایتھنز',
    'Europe/Budapest' => 'یورپ/ایتھنز',
    'Atlantic/Reykjavik' => 'اٹلانٹک/رےکجویک',
    'Europe/Rome' => 'یورپ/روم',
    'Europe/Riga' => 'یورپ/ریگا',
    'Europe/Vaduz' => 'یورپ/وڈز',
    'Europe/Vilnius' => 'یورپ/ولنئوس',
    'Europe/Luxembourg' => 'یورپ/لکسمبرگ',
    'Europe/Malta' => 'یورپ/مالٹا',
    'Europe/Chisinau' => 'یورپ/چسنو',
    'Europe/Monaco' => 'یورپ/موناکو',
    'Europe/Amsterdam' => 'یورپ/ایمسٹرڈیم',
    'Europe/Oslo' => 'یورپ/اوسلو',
    'Europe/Warsaw' => 'یورپ/وارسا',
    'Europe/Lisbon' => 'یورپ/لزبن',
    'Atlantic/Azores' => 'اٹلانٹک/آزورس',
    'Atlantic/Madeira' => 'اٹلانٹک/مدیرا',
    'Europe/Bucharest' => 'یورپ/بخارسٹ',
    'Europe/Kaliningrad' => 'یورپ/کلیننگراڈ',
    'Europe/Moscow' => 'یورپ/ماسکو',
    'Europe/Samara' => 'یورپ/سمارا',
    'Asia/Yekaterinburg' => 'آسیہ/یکٹرینبرگ',
    'Asia/Omsk' => 'ایشیا/اومسک',
    'Asia/Novosibirsk' => 'ایشیا/نووسیبرسک',
    'Asia/Krasnoyarsk' => 'ایشیا/کراسنویرسک',
    'Asia/Irkutsk' => 'آسیہ/ارکٹسک',
    'Asia/Yakutsk' => 'ایشیا/یاکتسک',
    'Asia/Vladivostok' => 'ایشیا/ولادووستوک',
    'Asia/Sakhalin' => 'ایشیا/سکھالیں',
    'Asia/Magadan' => 'ایشیا/مگدان',
    'Asia/Kamchatka' => 'ایشیا/کمچٹکا',
    'Asia/Anadyr' => 'ایشیا/انڈیر',
    'Europe/Belgrade' => 'یورپ/بلگردے',
    'Europe/Madrid' => 'یورپ/میڈرڈ',
    'Africa/Ceuta' => 'افریقہ/کوٹا',
    'Atlantic/Canary' => 'اٹلانٹک/کناری',
    'Europe/Stockholm' => 'یورپ/ستوکخولم',
    'Europe/Zurich' => 'یورپ/زیورخ',
    'Europe/Istanbul' => 'یورپ/استنبول',
    'Europe/Kiev' => 'یورپ/کو',
    'Europe/Uzhgorod' => 'یورپ/ازھگورود',
    'Europe/Zaporozhye' => 'یورپ/ازھگورود',
    'Europe/Simferopol' => 'یورپ/سمفروپول',
    'America/New_York' => 'امریکا/نیا یارک',
    'America/Chicago' => 'امریکا/شکاگو',
    'America/North_Dakota/Center' => 'امریکا/نارتھ ڈکوٹا/سینٹر',
    'America/Denver' => 'امریکا/ڈینور',
    'America/Los_Angeles' => 'امریکا/لوث انگلیس',
    'America/Juneau' => 'امریکا/جنو',
    'America/Yakutat' => 'امریکا/یکتات',
    'America/Anchorage' => 'امریکا/انچوراگے',
    'America/Nome' => 'امریکا/نامے',
    'America/Adak' => 'امریکا/اداک',
    'Pacific/Honolulu' => 'پیسفک/ہونولولو',
    'America/Phoenix' => 'امریکا/فونکس',
    'America/Boise' => 'امریکا/بوسے',
    'America/Indiana/Indianapolis' => 'امریکا/انڈیانا/انڈیناپولس',
    'America/Indiana/Marengo' => 'امریکا/انڈیانا/مرنگو',
    'America/Indiana/Knox' => 'امریکا/انڈیانا/كنوش',
    'America/Indiana/Vevay' => 'امریکا/انڈیانا/ووے',
    'America/Kentucky/Louisville' => 'امریکا/کینٹکی/لوئسوللے',
    'America/Kentucky/Monticello' => 'امریکا/کینٹکی/مونتکللو',
    'America/Detroit' => 'امریکا/ڈیٹرایٹ',
    'America/Menominee' => 'امریکا/منومنے',
    'America/St_Johns' => 'امریکا/ست. جانس',
    'America/Goose_Bay' => 'امریکا/گوس_بے',
    'America/Halifax' => 'America/Halifax',
    'America/Glace_Bay' => 'America/Glace Bay',
    'America/Montreal' => 'امریکا/مونٹریال',
    'America/Toronto' => 'امریکا/ٹورنٹو',
    'America/Thunder_Bay' => 'امریکا/تھنڈر بے',
    'America/Nipigon' => 'امریکا/نپگوں',
    'America/Rainy_River' => 'امریکا/رینے ریوڑ',
    'America/Winnipeg' => 'امریکا/وننپیگ',
    'America/Regina' => 'امریکا/ریجنا',
    'America/Swift_Current' => 'امریکا/سوفٹ کرنٹ',
    'America/Edmonton' => 'امریکا/یدمونٹوں',
    'America/Vancouver' => 'امریکا/وینکوور',
    'America/Dawson_Creek' => 'امریکا/دوسوں کریق',
    'America/Pangnirtung' => 'امریکا/پنگنرٹنگ',
    'America/Iqaluit' => 'امریکا/اقلیت',
    'America/Coral_Harbour' => 'امریکا/کورل حربور',
    'America/Rankin_Inlet' => 'امریکا/رنکن انلت',
    'America/Cambridge_Bay' => 'امریکا/کیمبرج بے',
    'America/Yellowknife' => 'امریکا/یلّوکنیفے',
    'America/Inuvik' => 'امریکا/انوک',
    'America/Whitehorse' => 'امریکا/وہیٹھورسے',
    'America/Dawson' => 'امریکا/دوسوں',
    'America/Cancun' => 'امریکا/کانکن',
    'America/Merida' => 'امریکا/مردہ',
    'America/Monterrey' => 'امریکا/مونٹررے',
    'America/Mexico_City' => 'امریکا/میکسیکو کتے',
    'America/Chihuahua' => 'امریکا/چہواہوا',
    'America/Hermosillo' => 'امریکا/حرموسللو',
    'America/Mazatlan' => 'امریکا/مزاتلان',
    'America/Tijuana' => 'امریکا/تجوانہ',
    'America/Anguilla' => 'امریکا/انگویلا',
    'America/Antigua' => 'امریکا/انٹیگا',
    'America/Nassau' => 'امریکا/نساؤ',
    'America/Barbados' => 'امریکا/بارباڈوس',
    'America/Belize' => 'امریکا/بیلیز',
    'Atlantic/Bermuda' => 'اٹلانٹک/برمودہ',
    'America/Cayman' => 'امریکا/کیمن',
    'America/Costa_Rica' => 'امریکا/کوسٹا رکا',
    'America/Havana' => 'امریکا/ہونا',
    'America/Dominica' => 'امریکا/ڈومینیکا',
    'America/Santo_Domingo' => 'امریکا/سنٹو ڈومینگو',
    'America/El_Salvador' => 'امریکا/یل سلواڈور',
    'America/Grenada' => 'امریکا/گریناڈا',
    'America/Guadeloupe' => 'امریکا/گادلوپے',
    'America/Guatemala' => 'امریکا/گوئٹے مالا',
    'America/Port-au-Prince' => 'امریکا/پورٹ-او-پرنس',
    'America/Tegucigalpa' => 'امریکا/تگکگلپا',
    'America/Jamaica' => 'امریکا/جمیکا',
    'America/Martinique' => 'امریکا/مرتینقے',
    'America/Montserrat' => 'امریکا/مونتسرّت',
    'America/Managua' => 'امریکا/ماناگوا',
    'America/Panama' => 'امریکا/پانامہ',
    'America/Puerto_Rico' => 'امریکا/پورٹو_ریکو',
    'America/St_Kitts' => 'امریکا/ست_کٹس',
    'America/St_Lucia' => 'امریکا/ست_لوکہ',
    'America/Miquelon' => 'امریکا/مقولوں',
    'America/St_Vincent' => 'امریکا/ست. ونکنٹ',
    'America/Grand_Turk' => 'امریکا/گرینڈ ترک',
    'America/Tortola' => 'امریکا/توڑتولا',
    'America/St_Thomas' => 'امریکا/ست. تھامس',
    'America/Argentina/Buenos_Aires' => 'امریکا/ارجنٹائن/بینوس آئرس',
    'America/Argentina/Cordoba' => 'امریکا/ارجنٹائن/کورڈوبا',
    'America/Argentina/Tucuman' => 'امریکا/ارجنٹائن/تکمان',
    'America/Argentina/La_Rioja' => 'امریکا/ارجنٹائن/لا_روجا',
    'America/Argentina/San_Juan' => 'امریکا/ارجنٹائن/سن_جان',
    'America/Argentina/Jujuy' => 'امریکا/ارجنٹائن/ججے',
    'America/Argentina/Catamarca' => 'امریکا/ارجنٹائن/کتمارکہ',
    'America/Argentina/Mendoza' => 'امریکا/ارجنٹائن/مینڈوزا',
    'America/Argentina/Rio_Gallegos' => 'امریکا/ارجنٹائن/رو گللگوس',
    'America/Argentina/Ushuaia' => 'امریکا/ارجنٹائن/اشی',
    'America/Aruba' => 'امریکا/اربا',
    'America/La_Paz' => 'امریکا/لا پاز',
    'America/Noronha' => 'امریکا/نورونہا',
    'America/Belem' => 'امریکا/بلم',
    'America/Fortaleza' => 'امریکا/فورتلیزہ',
    'America/Recife' => 'امریکا/ریکفے',
    'America/Araguaina' => 'امریکا/اراگاینا',
    'America/Maceio' => 'امریکا/مکو',
    'America/Bahia' => 'امریکا/بھا',
    'America/Sao_Paulo' => 'امریکا/سو پہلو',
    'America/Campo_Grande' => 'امریکا/کینپو گراندے',
    'America/Cuiaba' => 'امریکا/کیابا',
    'America/Porto_Velho' => 'امریکا/پورٹو_ولہو',
    'America/Boa_Vista' => 'امریکا/بوا وسٹا',
    'America/Manaus' => 'امریکا/مانوس',
    'America/Eirunepe' => 'امریکا/ایرنپے',
    'America/Rio_Branco' => 'امریکا/رو برانکو',
    'America/Santiago' => 'امریکا/سینٹیاگو',
    'Pacific/Easter' => 'پیسفک/ایسٹر',
    'America/Bogota' => 'امریکا/بوگوٹا',
    'America/Curacao' => 'امریکا/کراکو',
    'America/Guayaquil' => 'امریکا/گےاقیل',
    'Pacific/Galapagos' => 'پیسفک/گلاپگوس',
    'Atlantic/Stanley' => 'اٹلانٹک/اسٹینلے',
    'America/Cayenne' => 'امریکا/کےننے',
    'America/Guyana' => 'امریکا/گیانا',
    'America/Asuncion' => 'امریکا/اسنکوں',
    'America/Lima' => 'امریکا/لیما',
    'Atlantic/South_Georgia' => 'اٹلانٹک/ساؤتھ جارجیا',
    'America/Paramaribo' => 'امریکا/پیرامیریبو',
    'America/Port_of_Spain' => 'امریکا/پورٹ-وف-اسپین',
    'America/Montevideo' => 'امریکا/مونٹیویڈیو',
    'America/Caracas' => 'امریکا/کراکس',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'گوتومیٹنگ',
    'IBMSmartCloud' => 'ابم سمارتکلود',
    'Google' => 'گوگل',
    'Box' => 'باکس.نیٹ',
    'Facebook' => 'فیس بک',
    'Twitter' => 'ٹویٹر',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'گوگل کونتکٹس',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'گوگل ڈرائیو',
);
$app_list_strings['token_status'] = array(
    1 => 'درخواست',
    2 => 'رسائی',
    3 => 'درست نہیں',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Campaign',
    'email' => 'Email',
    'event' => 'سانحہ',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Campaign',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Campaign',
    'email' => 'Email',
    'event' => 'سانحہ',
    'system' => 'سسٹم',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'علم کی بنیاد';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'کب - کیٹگریز';
$app_list_strings['aok_status_list']['Draft'] = 'Draft';
$app_list_strings['aok_status_list']['Expired'] = 'میعاد ختم ہو گیا';
$app_list_strings['aok_status_list']['In_Review'] = 'نظرثانی میں';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'نجی';
$app_list_strings['aok_status_list']['published_public'] = 'عوام';

$app_list_strings['moduleList']['FP_events'] = 'تقریبات';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'مقامات';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'مدعو کیا';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'مدعونہیں کیا';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'شرکت کی';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'شامل نہیں';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'تسلیم کرنا';
$app_list_strings['fp_event_status_dom']['Declined'] = 'زوال';
$app_list_strings['fp_event_status_dom']['No Response'] = 'کوئی ردعمل نہیں';

$app_strings['LBL_STATUS_EVENT'] = 'حیثیت مدعو کریں';
$app_strings['LBL_ACCEPT_STATUS'] = 'حیثیت قبول کریں';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'سلیکٹ ٹھیس پیج';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'سلیکٹ آل';
$app_strings['LBL_LISTVIEW_NONE'] = 'ڈسلیکٹ آل';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'کیس تقریبات';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'کیس کی تازہ کاری';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '========== اس لائن سے اوپر جواب دیں ==========';

//aop
$app_list_strings['case_state_default_key'] = 'کھلا ہے';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'کھلا ہے',
        'Closed' => 'کھلا نہیں',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'نئی',
        'Open_Assigned' => 'معینہ',
        'Closed_Closed' => 'کھلا نہیں',
        'Open_Pending Input' => 'Pending Input',
        'Closed_Rejected' => 'ناقابل قبول',
        'Closed_Duplicate' => 'ہم شکل',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'سنگل صارف',
        'Account' => 'اکاؤنٹ صارف',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'سسٹم کا طے شدہ',
    'singleUser' => 'سنگل صارف',
    'roundRobin' => 'گول-رابن',
    'leastBusy' => 'کم از کم-مصروف',
    'random' => 'بے ترتیب',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'شکایت کرنا';
$app_list_strings['moduleList']['AOR_Conditions'] = 'رپورٹ کی شرائط';
$app_list_strings['moduleList']['AOR_Charts'] = 'رپورٹ چارٹس';
$app_list_strings['moduleList']['AOR_Fields'] = 'رپورٹ فیلڈ';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'شیڈول رپورٹ';
$app_list_strings['aor_operator_list']['Equal_To'] = 'کے برابر';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'برابر نہیں ہے';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'بڑا از';
$app_list_strings['aor_operator_list']['Less_Than'] = 'کم سے کم';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'زیادہ سے زیادہ یا برابر ہے';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'کم سے کم یا برابر';
$app_list_strings['aor_operator_list']['Contains'] = 'مشتمل ہونا';
$app_list_strings['aor_operator_list']['Starts_With'] = 'کے ساتھ شروع کرنا';
$app_list_strings['aor_operator_list']['Ends_With'] = 'ساتھ ختم ہوتا ہے';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'ی-م-د';
$app_list_strings['aor_format_options']['m-d-Y'] = 'm-d-Y';
$app_list_strings['aor_format_options']['d-m-Y'] = 'd-m-Y';
$app_list_strings['aor_format_options']['Y/m/d'] = 'Y/m/d';
$app_list_strings['aor_format_options']['m/d/Y'] = 'm/d/Y';
$app_list_strings['aor_format_options']['d/m/Y'] = 'د/م/ی';
$app_list_strings['aor_format_options']['Y.m.d'] = 'Y.m.d';
$app_list_strings['aor_format_options']['m.d.Y'] = 'm.d.Y';
$app_list_strings['aor_format_options']['d.m.Y'] = 'd.m.Y';
$app_list_strings['aor_format_options']['Ymd'] = 'یمد';
$app_list_strings['aor_format_options']['Y-m'] = 'ی-م';
$app_list_strings['aor_format_options']['Y'] = 'ی';
$app_list_strings['aor_condition_operator_list']['And'] = 'اور';
$app_list_strings['aor_condition_operator_list']['OR'] = 'یا';
$app_list_strings['aor_condition_type_list']['Value'] = 'قیمت';
$app_list_strings['aor_condition_type_list']['Field'] = 'فیلڈ';
$app_list_strings['aor_condition_type_list']['Date'] = 'تاریخ';
$app_list_strings['aor_condition_type_list']['Multi'] = 'اس میں ایک';
$app_list_strings['aor_condition_type_list']['Period'] = 'زمانہ';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'موجودہ صارف';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'منٹس';
$app_list_strings['aor_date_type_list']['hour'] = 'گھنٹے';
$app_list_strings['aor_date_type_list']['day'] = 'دنوں';
$app_list_strings['aor_date_type_list']['week'] = 'ہفتے';
$app_list_strings['aor_date_type_list']['month'] = 'مہینے';
$app_list_strings['aor_date_type_list']['business_hours'] = 'کاروباری اوقات';
$app_list_strings['aor_date_options']['now'] = 'آج کل';
$app_list_strings['aor_date_options']['field'] = 'یہ فیلڈ';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'سنبھالنے';
$app_list_strings['aor_sort_operator']['DESC'] = 'نزولی';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'گنتی';
$app_list_strings['aor_function_list']['MIN'] = 'ادنی';
$app_list_strings['aor_function_list']['MAX'] = 'حتی الامکان';
$app_list_strings['aor_function_list']['SUM'] = 'رقم';
$app_list_strings['aor_function_list']['AVG'] = 'عام معیار';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'گنتی';
$app_list_strings['aor_total_options']['SUM'] = 'رقم';
$app_list_strings['aor_total_options']['AVG'] = 'عام معیار';
$app_list_strings['aor_chart_types']['bar'] = 'بار چارٹ';
$app_list_strings['aor_chart_types']['line'] = 'لائن چارٹ';
$app_list_strings['aor_chart_types']['pie'] = 'پائی چارٹ';
$app_list_strings['aor_chart_types']['radar'] = 'ریڈار چارٹ';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'سٹاککد بار';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'گروپد بار';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'ماہانہ وار';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'ہفتہ وار';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'روزنامہ';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'فعال';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'غیر فعال ہے';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aor_email_type_list']['Specify User'] = 'صارف';
$app_list_strings['aor_email_type_list']['Users'] = 'Users';
$app_list_strings['aor_assign_options']['all'] = 'تمام استعمال کنندہ';
$app_list_strings['aor_assign_options']['role'] = 'کردار میں تمام صارفین';
$app_list_strings['aor_assign_options']['security_group'] = 'سلامتی گروپ میں تمام صارفین';
$app_list_strings['date_time_period_list']['today'] = 'آج کے دن';
$app_list_strings['date_time_period_list']['yesterday'] = 'گزرا ہوا کل';
$app_list_strings['date_time_period_list']['this_week'] = 'یہ ہفتہ';
$app_list_strings['date_time_period_list']['last_week'] = 'آخری ہفتہ';
$app_list_strings['date_time_period_list']['last_month'] = 'گزشتہ مہینہ';
$app_list_strings['date_time_period_list']['this_month'] = 'اس مہینے';
$app_list_strings['date_time_period_list']['this_quarter'] = 'اس چوتھائ';
$app_list_strings['date_time_period_list']['last_quarter'] = 'آخری چوتھائ';
$app_list_strings['date_time_period_list']['this_year'] = 'اس سال';
$app_list_strings['date_time_period_list']['last_year'] = 'گزشتہ سال';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'پر';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'پر';
$app_strings['LBL_CRON_AT'] = 'پر';
$app_strings['LBL_CRON_RAW'] = 'جدید';
$app_strings['LBL_CRON_MIN'] = 'ایک منٹ';
$app_strings['LBL_CRON_HOUR'] = 'گھنٹہ';
$app_strings['LBL_CRON_DAY'] = 'ایک دن';
$app_strings['LBL_CRON_MONTH'] = 'ایک مہینہ';
$app_strings['LBL_CRON_DOW'] = 'دوو';
$app_strings['LBL_CRON_DAILY'] = 'روزنامہ';
$app_strings['LBL_CRON_WEEKLY'] = 'ہفتہ وار';
$app_strings['LBL_CRON_MONTHLY'] = 'ماہانہ وار';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'معاہدے';
$app_list_strings['moduleList']['AOS_Invoices'] = 'تِجارتی سامان کی فہرِست';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'پی ڈی ایف - ٹیمپلاٹس';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'پروڈکٹس - کیٹگریز';
$app_list_strings['moduleList']['AOS_Products'] = 'مصنوعات';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'لائن اشیاء';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'لائن ایٹم گروپس';
$app_list_strings['moduleList']['AOS_Quotes'] = 'حوالہ جات';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Analyst';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Competitor';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Customer';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Integrator';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Investor';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Partner';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Press';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Prospect';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'Reseller';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'Other';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Draft';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'مذاکرات';
$app_list_strings['quote_stage_dom']['Delivered'] = 'حوالہ کیا';
$app_list_strings['quote_stage_dom']['On Hold'] = 'On Hold';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'اس بات کی تصدیق';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'منظور شدہ بند';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Closed Lost';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'بند ختم';
$app_list_strings['quote_term_dom']['Net 15'] = 'نیت15';
$app_list_strings['quote_term_dom']['Net 30'] = 'نیت30';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'منظورشدہ';
$app_list_strings['approval_status_dom']['Not Approved'] = 'غیر منظور شدہ';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7.5%';
$app_list_strings['vat_list']['17.5'] = '17.5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = 'پکٹ';
$app_list_strings['discount_list']['Amount'] = 'امت';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Analyst';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Competitor';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Customer';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Integrator';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Investor';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Partner';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Press';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Prospect';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'Reseller';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'Other';
$app_list_strings['invoice_status_dom']['Paid'] = 'ادا کیا';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'نام نہاد';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'منسوخ';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'انوائس نہیں';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'انوائس';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'یییے';
$app_list_strings['product_category_dom']['Laptops'] = 'لپٹوپس';
$app_list_strings['product_category_dom']['Desktops'] = 'ڈسکتوپس';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'گود';
$app_list_strings['product_type_dom']['Service'] = 'سروس';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'حوالہ جات';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'تِجارتی سامان کی فہرِست';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'معاہدے';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'حوالہ جات';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'تِجارتی سامان کی فہرِست';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'معاہدے';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Accounts';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Contacts';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Leads';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'شروع نہیں کیا';
$app_list_strings['contract_status_list']['In Progress'] = 'In Progress';
$app_list_strings['contract_status_list']['Signed'] = 'سائن اپ';
$app_list_strings['contract_type_list']['Type'] = 'قسم';
$app_strings['LBL_PRINT_AS_PDF'] = 'پرنٹ اس پی ڈی ایف';
$app_strings['LBL_SELECT_TEMPLATE'] = 'برائے مہربانی سانچہ منتخب کریں';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'خرابی /nکوئی سانچہ نہیں ملا/nبرائے مہربانی پی ڈی ایف ماڈیول پر جائیں اور نئ بنائیں';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'کام فلو';
$app_list_strings['moduleList']['AOW_Conditions'] = 'کام فلو کی شرائط';
$app_list_strings['moduleList']['AOW_Processed'] = 'عمل آڈٹ';
$app_list_strings['moduleList']['AOW_Actions'] = 'کام فلو عمل';
$app_list_strings['aow_status_list']['Active'] = 'فعال';
$app_list_strings['aow_status_list']['Inactive'] = 'غیر فعال ہے';
$app_list_strings['aow_operator_list']['Equal_To'] = 'کے برابر';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'برابر نہیں ہے';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'بڑا از';
$app_list_strings['aow_operator_list']['Less_Than'] = 'کم سے کم';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'زیادہ سے زیادہ یا برابر ہے';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'کم سے کم یا برابر';
$app_list_strings['aow_operator_list']['Contains'] = 'مشتمل ہونا';
$app_list_strings['aow_operator_list']['Starts_With'] = 'کے ساتھ شروع کرنا';
$app_list_strings['aow_operator_list']['Ends_With'] = 'ساتھ ختم ہوتا ہے';
$app_list_strings['aow_operator_list']['is_null'] = 'سست ہے';
$app_list_strings['aow_process_status_list']['Complete'] = 'مکمل';
$app_list_strings['aow_process_status_list']['Running'] = 'ڈوڑ رہا ہے';
$app_list_strings['aow_process_status_list']['Pending'] = 'جب تک (کچھ) ہوتا ہے';
$app_list_strings['aow_process_status_list']['Failed'] = 'ناکام';
$app_list_strings['aow_condition_operator_list']['And'] = 'اور';
$app_list_strings['aow_condition_operator_list']['OR'] = 'یا';
$app_list_strings['aow_condition_type_list']['Value'] = 'مالیت';
$app_list_strings['aow_condition_type_list']['Field'] = 'فیلڈ';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'کوئی تبدیلی';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'سیکورٹی گروپ میں';
$app_list_strings['aow_condition_type_list']['Date'] = 'تاریخ';
$app_list_strings['aow_condition_type_list']['Multi'] = 'اس میں ایک';
$app_list_strings['aow_action_type_list']['Value'] = 'مالیت';
$app_list_strings['aow_action_type_list']['Field'] = 'فیلڈ';
$app_list_strings['aow_action_type_list']['Date'] = 'تاریخ';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'راؤنڈ رابن';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'کم از کم مصروفیت';
$app_list_strings['aow_action_type_list']['Random'] = 'بے ترتیب';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'قدر';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'فیلڈ';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'منٹس';
$app_list_strings['aow_date_type_list']['hour'] = 'گھنٹے';
$app_list_strings['aow_date_type_list']['day'] = 'دنوں';
$app_list_strings['aow_date_type_list']['week'] = 'ہفتے';
$app_list_strings['aow_date_type_list']['month'] = 'مہینے';
$app_list_strings['aow_date_type_list']['year'] = 'Years';
$app_list_strings['aow_date_type_list']['business_hours'] = 'کاروباری گھنٹے';
$app_list_strings['aow_date_options']['now'] = 'آج کل';
$app_list_strings['aow_date_options']['today'] = 'آج کے دن';
$app_list_strings['aow_date_options']['field'] = 'یہ فیلڈ';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'تمام استعمال کنندہ';
$app_list_strings['aow_assign_options']['role'] = 'کردار میں تمام صارفین';
$app_list_strings['aow_assign_options']['security_group'] = 'سلامتی گروپ میں تمام صارفین';
$app_list_strings['aow_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aow_email_type_list']['Record Email'] = 'ریکارڈ ای میل';
$app_list_strings['aow_email_type_list']['Related Field'] = 'متعلقہ فیلڈ';
$app_list_strings['aow_email_type_list']['Specify User'] = 'صارف';
$app_list_strings['aow_email_type_list']['Users'] = 'Users';
$app_list_strings['aow_email_to_list']['to'] = 'کرنے کے لئے';
$app_list_strings['aow_email_to_list']['cc'] = 'کک';
$app_list_strings['aow_email_to_list']['bcc'] = 'بکک';
$app_list_strings['aow_run_on_list']['All_Records'] = 'آل ریکارڈز';
$app_list_strings['aow_run_on_list']['New_Records'] = 'نیا ریکارڈز';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'مودیفئد ریکارڈز';
$app_list_strings['aow_run_when_list']['Always'] = 'ہمیشہ';
$app_list_strings['aow_run_when_list']['On_Save'] = 'صرف محفوظ کریں';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'صرف شیڈولر میں';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'منصوبوں - سانچے';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'پروجیکٹ ٹاس سانچے';
$app_list_strings['relationship_type_list']['FS'] = 'شروع کرنے کے لئے ختم';
$app_list_strings['relationship_type_list']['SS'] = 'شروع کے لئے شروع';
$app_list_strings['duration_unit_dom']['Days'] = 'دنوں';
$app_list_strings['duration_unit_dom']['Hours'] = 'گھنٹے';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'گانٹ دیکھیں';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'تفصیل دیکھیں';
$app_strings['LBL_CREATE_PROJECT'] = 'منصوبہ بنائیں';

//gmaps
$app_strings['LBL_MAP'] = 'نقشہ';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'لمبائی';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'طول';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'جیوکوڈ حیثیت';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'پتہ';

$app_list_strings['moduleList']['jjwg_Maps'] = 'نقشہ جات';
$app_list_strings['moduleList']['jjwg_Markers'] = 'نقشے - مارکر';
$app_list_strings['moduleList']['jjwg_Areas'] = 'نقشہ جات';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'نقشہ - ایڈریس کیش';

$app_list_strings['moduleList']['jjwp_Partners'] = 'ججوپ پارٹنرز';

$app_list_strings['map_unit_type_list']['mi'] = 'میل';
$app_list_strings['map_unit_type_list']['km'] = 'کلو میٹر';

$app_list_strings['map_module_type_list']['Accounts'] = 'Accounts';
$app_list_strings['map_module_type_list']['Contacts'] = 'Contacts';
$app_list_strings['map_module_type_list']['Cases'] = 'Cases';
$app_list_strings['map_module_type_list']['Leads'] = 'Leads';
$app_list_strings['map_module_type_list']['Meetings'] = 'Meetings';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Opportunities';
$app_list_strings['map_module_type_list']['Project'] = 'Projects';
$app_list_strings['map_module_type_list']['Prospects'] = 'Targets';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Account';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Contact';
$app_list_strings['map_relate_type_list']['Cases'] = 'Case';
$app_list_strings['map_relate_type_list']['Leads'] = 'Lead';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Meeting';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Opportunity';
$app_list_strings['map_relate_type_list']['Project'] = 'Project';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Target';

$app_list_strings['marker_image_list']['accident'] = 'حادثہ';
$app_list_strings['marker_image_list']['administration'] = 'Administration';
$app_list_strings['marker_image_list']['agriculture'] = 'زراعت';
$app_list_strings['marker_image_list']['aircraft_small'] = 'ہوائی جہاز چھوٹے';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'ہوائی جہاز سیاحت';
$app_list_strings['marker_image_list']['airport'] = 'ہوائی اڈے';
$app_list_strings['marker_image_list']['amphitheater'] = 'امفتھیٹر';
$app_list_strings['marker_image_list']['apartment'] = 'اپارٹمنٹ';
$app_list_strings['marker_image_list']['aquarium'] = 'ایکویریم';
$app_list_strings['marker_image_list']['arch'] = 'آرچ';
$app_list_strings['marker_image_list']['atm'] = 'اتم';
$app_list_strings['marker_image_list']['audio'] = 'آڈیو';
$app_list_strings['marker_image_list']['bank'] = 'بینک';
$app_list_strings['marker_image_list']['bank_euro'] = 'بینک یورو';
$app_list_strings['marker_image_list']['bank_pound'] = 'بینک پاؤنڈ';
$app_list_strings['marker_image_list']['bar'] = 'بار';
$app_list_strings['marker_image_list']['beach'] = 'بیچ';
$app_list_strings['marker_image_list']['beautiful'] = 'خوبصورت';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'بائیسکل پارکنگ';
$app_list_strings['marker_image_list']['big_city'] = 'بڑا شہر';
$app_list_strings['marker_image_list']['bridge'] = 'پل';
$app_list_strings['marker_image_list']['bridge_modern'] = 'پل جدید';
$app_list_strings['marker_image_list']['bus'] = 'بس';
$app_list_strings['marker_image_list']['cable_car'] = 'کیبل کار';
$app_list_strings['marker_image_list']['car'] = 'کار';
$app_list_strings['marker_image_list']['car_rental'] = 'کار کرایہ پر لینا';
$app_list_strings['marker_image_list']['carrepair'] = 'کارگر';
$app_list_strings['marker_image_list']['castle'] = 'قلعہ';
$app_list_strings['marker_image_list']['cathedral'] = 'گرجا گھر';
$app_list_strings['marker_image_list']['chapel'] = 'چیپل';
$app_list_strings['marker_image_list']['church'] = 'چرچ';
$app_list_strings['marker_image_list']['city_square'] = 'شہر چوک';
$app_list_strings['marker_image_list']['cluster'] = 'جھرمٹ';
$app_list_strings['marker_image_list']['cluster_2'] = 'جھرمٹ2';
$app_list_strings['marker_image_list']['cluster_3'] = 'جھرمٹ3';
$app_list_strings['marker_image_list']['cluster_4'] = 'جھرمٹ4';
$app_list_strings['marker_image_list']['cluster_5'] = 'جھرمٹ5';
$app_list_strings['marker_image_list']['coffee'] = 'کافی';
$app_list_strings['marker_image_list']['community_centre'] = 'سماجی مرکز';
$app_list_strings['marker_image_list']['company'] = 'کمپنی';
$app_list_strings['marker_image_list']['conference'] = 'مشاورت';
$app_list_strings['marker_image_list']['construction'] = 'Construction';
$app_list_strings['marker_image_list']['convenience'] = 'سہولت';
$app_list_strings['marker_image_list']['court'] = 'عدالت';
$app_list_strings['marker_image_list']['cruise'] = 'کروز';
$app_list_strings['marker_image_list']['currency_exchange'] = 'کرنسی کا تبادلہ';
$app_list_strings['marker_image_list']['customs'] = 'کسٹم';
$app_list_strings['marker_image_list']['cycling'] = 'سائکلنگ';
$app_list_strings['marker_image_list']['dam'] = 'بند';
$app_list_strings['marker_image_list']['dentist'] = 'دندان ساز';
$app_list_strings['marker_image_list']['deptartment_store'] = 'دپترٹمنٹ اسٹور';
$app_list_strings['marker_image_list']['disability'] = 'ناقابلیت';
$app_list_strings['marker_image_list']['disabled_parking'] = 'معذور پارکنگ';
$app_list_strings['marker_image_list']['doctor'] = 'ڈاکٹر';
$app_list_strings['marker_image_list']['dog_leash'] = 'ڈاگ لشکر';
$app_list_strings['marker_image_list']['down'] = 'نیچے';
$app_list_strings['marker_image_list']['down_left'] = 'نیچے بائیں';
$app_list_strings['marker_image_list']['down_right'] = 'نیچے دائیں';
$app_list_strings['marker_image_list']['down_then_left'] = 'نیچے پھر بائیں';
$app_list_strings['marker_image_list']['down_then_right'] = 'نیچے دائیں';
$app_list_strings['marker_image_list']['drugs'] = 'منشیات';
$app_list_strings['marker_image_list']['elevator'] = 'ایوٹور';
$app_list_strings['marker_image_list']['embassy'] = 'سفارت خانہ';
$app_list_strings['marker_image_list']['expert'] = 'ہوشیار';
$app_list_strings['marker_image_list']['factory'] = 'کار خانہ';
$app_list_strings['marker_image_list']['falling_rocks'] = 'پتھر بھرنے والا';
$app_list_strings['marker_image_list']['fast_food'] = 'فاسٹ فوڈ';
$app_list_strings['marker_image_list']['festival'] = 'تہوار';
$app_list_strings['marker_image_list']['fjord'] = 'فجورڈ';
$app_list_strings['marker_image_list']['forest'] = 'جنگل';
$app_list_strings['marker_image_list']['fountain'] = 'فوارہ';
$app_list_strings['marker_image_list']['friday'] = 'جمعہ';
$app_list_strings['marker_image_list']['garden'] = 'گلشن';
$app_list_strings['marker_image_list']['gas_station'] = 'گیس سٹیشن';
$app_list_strings['marker_image_list']['geyser'] = 'گےسر';
$app_list_strings['marker_image_list']['gifts'] = 'توفا';
$app_list_strings['marker_image_list']['gourmet'] = 'گورمیت';
$app_list_strings['marker_image_list']['grocery'] = 'گروکرے';
$app_list_strings['marker_image_list']['hairsalon'] = 'ہیرسلوں';
$app_list_strings['marker_image_list']['helicopter'] = 'جہاز';
$app_list_strings['marker_image_list']['highway'] = 'ہائی وے';
$app_list_strings['marker_image_list']['historical_quarter'] = 'تاریخی مقام';
$app_list_strings['marker_image_list']['home'] = 'Home';
$app_list_strings['marker_image_list']['hospital'] = 'ہسپتال';
$app_list_strings['marker_image_list']['hostel'] = 'ہاسٹل';
$app_list_strings['marker_image_list']['hotel'] = 'ہوٹل';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'ہوٹل ١ ستارہ';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'ہوٹل 2 ستارہ';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'ہوٹل 3 ستارہ';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'ہوٹل 4 ستارہ';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'ہوٹل 5 ستارہ';
$app_list_strings['marker_image_list']['info'] = 'معلومات';
$app_list_strings['marker_image_list']['justice'] = 'انصاف کرنا';
$app_list_strings['marker_image_list']['lake'] = 'جیھل';
$app_list_strings['marker_image_list']['laundromat'] = 'کاروباری ادارہ';
$app_list_strings['marker_image_list']['left'] = 'بایاں';
$app_list_strings['marker_image_list']['left_then_down'] = 'بایاں پھر نیچے';
$app_list_strings['marker_image_list']['left_then_up'] = 'بایاں پھر اپر';
$app_list_strings['marker_image_list']['library'] = 'لائبریری';
$app_list_strings['marker_image_list']['lighthouse'] = 'لائٹ ہاؤس';
$app_list_strings['marker_image_list']['liquor'] = 'شراب';
$app_list_strings['marker_image_list']['lock'] = 'تالا';
$app_list_strings['marker_image_list']['main_road'] = 'مین روڈ';
$app_list_strings['marker_image_list']['massage'] = 'پیغام';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'موبی لنک ٹاور';
$app_list_strings['marker_image_list']['modern_tower'] = 'تجدید کا ٹاور';
$app_list_strings['marker_image_list']['monastery'] = 'خانقاہ';
$app_list_strings['marker_image_list']['monday'] = 'پیر';
$app_list_strings['marker_image_list']['monument'] = 'نشانی';
$app_list_strings['marker_image_list']['mosque'] = 'مسجد';
$app_list_strings['marker_image_list']['motorcycle'] = 'موٹر سائیکل';
$app_list_strings['marker_image_list']['museum'] = 'عجیب گھر';
$app_list_strings['marker_image_list']['music_live'] = 'لائیو میوزک';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'ایل پمپ جیک';
$app_list_strings['marker_image_list']['pagoda'] = 'پگوڈا';
$app_list_strings['marker_image_list']['palace'] = 'محل';
$app_list_strings['marker_image_list']['panoramic'] = 'پینورامک';
$app_list_strings['marker_image_list']['park'] = 'پارک';
$app_list_strings['marker_image_list']['park_and_ride'] = 'پارک اور سواری';
$app_list_strings['marker_image_list']['parking'] = 'پارکنگ';
$app_list_strings['marker_image_list']['photo'] = 'تصویر';
$app_list_strings['marker_image_list']['picnic'] = 'پکنک';
$app_list_strings['marker_image_list']['places_unvisited'] = 'ان دیکھے مقامات';
$app_list_strings['marker_image_list']['places_visited'] = 'دیکھے ہوئے مقامات';
$app_list_strings['marker_image_list']['playground'] = 'کھیل کا میدان';
$app_list_strings['marker_image_list']['police'] = 'پولیس';
$app_list_strings['marker_image_list']['port'] = 'پورٹ';
$app_list_strings['marker_image_list']['postal'] = 'پوسٹل';
$app_list_strings['marker_image_list']['power_line_pole'] = 'پاور لائن قطب';
$app_list_strings['marker_image_list']['power_plant'] = 'توانائی کے پلانٹ';
$app_list_strings['marker_image_list']['power_substation'] = 'بجلی کی فراہمی';
$app_list_strings['marker_image_list']['public_art'] = 'عوامی آرٹ';
$app_list_strings['marker_image_list']['rain'] = 'بارش';
$app_list_strings['marker_image_list']['real_estate'] = 'ریل اسٹیٹ';
$app_list_strings['marker_image_list']['regroup'] = 'دوبارہ گروپ';
$app_list_strings['marker_image_list']['resort'] = 'سیرگاہ';
$app_list_strings['marker_image_list']['restaurant'] = 'ریسٹورانٹ';
$app_list_strings['marker_image_list']['restaurant_african'] = 'ریسٹورنٹ افریقن';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'ریسٹورنٹ باربیکیو';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'ریسٹورنٹ بففت';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'ریسٹورنٹ چائنیز';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'ریسٹورنٹ فش';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'ریسٹورنٹ فش چپس';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'ریسٹورنٹ گورمیٹ';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'ریسٹورنٹ گریک';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'ریسٹورنٹ انڈین';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'ریسٹورنٹ اٹالین';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'ریسٹورنٹ جپںسے';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'ریسٹورنٹ کباب';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'ریسٹورنٹ کوریا';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'ریسٹورنٹ میڈیٹرینین';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'ریسٹورنٹ میکسیکن';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'ریسٹورنٹ رومانٹک';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'ریسٹورنٹ تھائی';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'ریسٹورنٹ ترکش';
$app_list_strings['marker_image_list']['right'] = 'ٹھیک';
$app_list_strings['marker_image_list']['right_then_down'] = 'دائیں پھر نیچے';
$app_list_strings['marker_image_list']['right_then_up'] = 'پھر پھر اوپر';
$app_list_strings['marker_image_list']['saturday'] = 'ہفتہ';
$app_list_strings['marker_image_list']['school'] = 'سکول';
$app_list_strings['marker_image_list']['shopping_mall'] = 'شاپنگ ملل';
$app_list_strings['marker_image_list']['shore'] = 'ساحل';
$app_list_strings['marker_image_list']['sight'] = 'نظر';
$app_list_strings['marker_image_list']['small_city'] = 'چھوٹے شہر';
$app_list_strings['marker_image_list']['snow'] = 'برف';
$app_list_strings['marker_image_list']['spaceport'] = 'خلائی اڈہ';
$app_list_strings['marker_image_list']['speed_100'] = 'سپیڈ100';
$app_list_strings['marker_image_list']['speed_110'] = 'سپیڈ110';
$app_list_strings['marker_image_list']['speed_120'] = 'سپیڈ120';
$app_list_strings['marker_image_list']['speed_130'] = 'سپیڈ130';
$app_list_strings['marker_image_list']['speed_20'] = 'سپیڈ20';
$app_list_strings['marker_image_list']['speed_30'] = 'سپیڈ30';
$app_list_strings['marker_image_list']['speed_40'] = 'سپیڈ40';
$app_list_strings['marker_image_list']['speed_50'] = 'سپیڈ50';
$app_list_strings['marker_image_list']['speed_60'] = 'سپیڈ60';
$app_list_strings['marker_image_list']['speed_70'] = 'سپیڈ70';
$app_list_strings['marker_image_list']['speed_80'] = 'سپیڈ80';
$app_list_strings['marker_image_list']['speed_90'] = 'سپیڈ90';
$app_list_strings['marker_image_list']['speed_hump'] = 'رفتار ہمپ';
$app_list_strings['marker_image_list']['stadium'] = 'سٹیڈیم';
$app_list_strings['marker_image_list']['statue'] = 'بت';
$app_list_strings['marker_image_list']['steam_train'] = 'بھاپ ٹرین';
$app_list_strings['marker_image_list']['stop'] = 'بند کرو';
$app_list_strings['marker_image_list']['stoplight'] = 'لائٹ کو روک دے';
$app_list_strings['marker_image_list']['subway'] = 'سبوے';
$app_list_strings['marker_image_list']['sun'] = 'اتوار';
$app_list_strings['marker_image_list']['sunday'] = 'اتوار';
$app_list_strings['marker_image_list']['supermarket'] = 'سپر مارکیٹ';
$app_list_strings['marker_image_list']['synagogue'] = 'سیناگوگے';
$app_list_strings['marker_image_list']['tapas'] = 'ٹپس';
$app_list_strings['marker_image_list']['taxi'] = 'ٹیکسی';
$app_list_strings['marker_image_list']['taxiway'] = 'ٹیکسی وے';
$app_list_strings['marker_image_list']['teahouse'] = 'تہوسے';
$app_list_strings['marker_image_list']['telephone'] = 'ٹیلی فون';
$app_list_strings['marker_image_list']['temple_hindu'] = 'ہندی کا قاعدہ';
$app_list_strings['marker_image_list']['terrace'] = 'ٹیریس';
$app_list_strings['marker_image_list']['text'] = 'ٹیکسٹ';
$app_list_strings['marker_image_list']['theater'] = 'تھیٹر';
$app_list_strings['marker_image_list']['theme_park'] = 'تھیم پارک';
$app_list_strings['marker_image_list']['thursday'] = 'جمعرات';
$app_list_strings['marker_image_list']['toilets'] = 'تولیٹس';
$app_list_strings['marker_image_list']['toll_station'] = 'ٹول سٹیشن';
$app_list_strings['marker_image_list']['tower'] = 'ٹاور';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'ٹرافک کی تعمیر کے لیے کیمروں';
$app_list_strings['marker_image_list']['train'] = 'ٹرین';
$app_list_strings['marker_image_list']['tram'] = 'ٹرام';
$app_list_strings['marker_image_list']['truck'] = 'ٹرک';
$app_list_strings['marker_image_list']['tuesday'] = 'منگل';
$app_list_strings['marker_image_list']['tunnel'] = 'ٹنل';
$app_list_strings['marker_image_list']['turn_left'] = 'بائیں مڑے';
$app_list_strings['marker_image_list']['turn_right'] = 'دہیں موڑیں';
$app_list_strings['marker_image_list']['university'] = 'یونیورسٹی';
$app_list_strings['marker_image_list']['up'] = 'اپر';
$app_list_strings['marker_image_list']['up_left'] = 'اپر بائیں';
$app_list_strings['marker_image_list']['up_right'] = 'ٹھیک اپر';
$app_list_strings['marker_image_list']['up_then_left'] = 'اپر تھیں دہیں';
$app_list_strings['marker_image_list']['up_then_right'] = 'اپر پھر دہیں';
$app_list_strings['marker_image_list']['vespa'] = 'وسپا';
$app_list_strings['marker_image_list']['video'] = 'ویڈیو';
$app_list_strings['marker_image_list']['villa'] = 'ولا';
$app_list_strings['marker_image_list']['water'] = 'پانی';
$app_list_strings['marker_image_list']['waterfall'] = 'بہتا ہوا پانی';
$app_list_strings['marker_image_list']['watermill'] = 'واٹر ملل';
$app_list_strings['marker_image_list']['waterpark'] = 'پانی کا پارٹ';
$app_list_strings['marker_image_list']['watertower'] = 'پانی کا ٹاور';
$app_list_strings['marker_image_list']['wednesday'] = 'بدھ';
$app_list_strings['marker_image_list']['wifi'] = 'وی فی';
$app_list_strings['marker_image_list']['wind_turbine'] = 'ہوا کی تربن';
$app_list_strings['marker_image_list']['windmill'] = 'ہوا مل';
$app_list_strings['marker_image_list']['winery'] = 'ونرے';
$app_list_strings['marker_image_list']['work_office'] = 'کام کرنے کی جگا';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'عالمین راست سائٹ';
$app_list_strings['marker_image_list']['zoo'] = 'چڑیا گھر';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'دفتر سے باہر';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'ایک اجلاس میں';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'تجزیہ کریں';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'براہ مہربانی دوبارہ بازی کی معلومات درج کریں';
$app_strings['LBL_RESCHEDULE_DATE'] = 'تاریخ:';
$app_strings['LBL_RESCHEDULE_REASON'] = 'وجہ:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'براہ کرم ایک درست تاریخ منتخب کریں';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'براہ کرم ایک وجہ منتخب کریں';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'تجزیہ کریں';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'کال کی تاریخ کی کوشش کریں';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'کوششیں کال کریں';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Security Suite Management';
$app_strings['LBL_SECURITYGROUP'] = 'حفاظت کا گروپ';
$app_strings['LBL_ROLE'] = 'کردار';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'اوٹ بانڈ ای میل کا اکاؤنٹ';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'External OAuth Connection';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'External OAuth Provider';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'فیس بک';
$app_strings['TWITTER_USER_C'] = 'ٹویٹر';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'سماجی فیڈ کی معلومات';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'آلہ کے ذریعے الگ کرنا';

$app_strings['LBL_COLLECTION_TYPE'] = 'قسم';

$app_strings['LBL_ADD_TAB'] = 'ٹیب کا اضافہ کرنا';
$app_strings['LBL_EDIT_TAB'] = 'ٹیب میں ترمیم کریں';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SUITECRM DASHBOARD';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'ڈیش بورڈ نام درج کریں:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'کالم کی تعداد:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'کیا آپ واقعی اس کو حذف کرنا چاہتے ہیں';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'ڈیش بورڈ?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'ڈیش بورڈ پیج شامل کریں';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'موجودہ ڈیش بورڈ پیج کو ہٹا دیں';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'ڈیش بورڈ پیج کا نام تبدیل کریں';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ACTIONS';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Tasks',
    'Meetings' => 'Meetings',
    'Calls' => 'Calls',
    'Notes' => 'Notes',
    'Emails' => 'Emails'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'سانچہ حصہ ایڈیٹر';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "آپ کو اس فیلڈ سے دور کر دیا ہے جسے آپ اسے بچانے کے بغیر ترمیم کر رہے تھے. اگر آپ اپنے تبدیلی کو کھونے کے لئے خوش ہیں تو کلک کریں، یا اگر آپ ترمیم جاری رکھنا چاہتے ہیں تو منسوخ کریں";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "میدان لوڈ کرنے میں ایک غلطی تھی. آپ کے سیشن کا وقت ختم ہوسکتا ہے. براہ مہربانی دوبارہ کوشش کریں";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'کاروباری گھنٹے';
$app_list_strings['business_hours_list']['0'] = '12 بجے';
$app_list_strings['business_hours_list']['1'] = '1 بجے';
$app_list_strings['business_hours_list']['2'] = '2 بجے';
$app_list_strings['business_hours_list']['3'] = '3 بجے';
$app_list_strings['business_hours_list']['4'] = '4 بجے';
$app_list_strings['business_hours_list']['5'] = '5 بجے';
$app_list_strings['business_hours_list']['6'] = '6 بجے';
$app_list_strings['business_hours_list']['7'] = '7 بجے';
$app_list_strings['business_hours_list']['8'] = '8 بجے';
$app_list_strings['business_hours_list']['9'] = '9 بجے';
$app_list_strings['business_hours_list']['10'] = '10 بجے';
$app_list_strings['business_hours_list']['11'] = '11 بجے';
$app_list_strings['business_hours_list']['12'] = '12 بجے';
$app_list_strings['business_hours_list']['13'] = '1 بجے';
$app_list_strings['business_hours_list']['14'] = '2 بجے';
$app_list_strings['business_hours_list']['15'] = '3 بجے';
$app_list_strings['business_hours_list']['16'] = '4 بجے';
$app_list_strings['business_hours_list']['17'] = '5 بجے';
$app_list_strings['business_hours_list']['18'] = '6 بجے';
$app_list_strings['business_hours_list']['19'] = '7 بجے';
$app_list_strings['business_hours_list']['20'] = '8 بجے';
$app_list_strings['business_hours_list']['21'] = '9 بجے';
$app_list_strings['business_hours_list']['22'] = '10 بجے';
$app_list_strings['business_hours_list']['23'] = '11 بجے';
$app_list_strings['day_list']['Monday'] = 'پیر';
$app_list_strings['day_list']['Tuesday'] = 'منگل';
$app_list_strings['day_list']['Wednesday'] = 'بدھ';
$app_list_strings['day_list']['Thursday'] = 'جمعرات';
$app_list_strings['day_list']['Friday'] = 'جمعہ';
$app_list_strings['day_list']['Saturday'] = 'ہفتہ';
$app_list_strings['day_list']['Sunday'] = 'اتوار';
$app_list_strings['pdf_page_size_dom']['A4'] = 'اے4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'لیٹر';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'قانونی';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'پورٹریٹ';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'زمین کی تزئین';


$app_list_strings['moduleList']['SurveyResponses'] = 'سروے کے جوابات';
$app_list_strings['moduleList']['Surveys'] = 'سروے';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'سروے سوال جوابات';
$app_list_strings['moduleList']['SurveyQuestions'] = 'سروے کے سوالات';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'سروے سوال کے اختیارات';
$app_list_strings['survey_status_list']['Draft'] = 'Draft';
$app_list_strings['survey_status_list']['Public'] = 'عوام';
$app_list_strings['survey_status_list']['Closed'] = 'کھلا نہیں';
$app_list_strings['surveys_question_type']['Text'] = 'ٹیکسٹ';
$app_list_strings['surveys_question_type']['Textbox'] = 'متن باکس';
$app_list_strings['surveys_question_type']['Checkbox'] = 'چیک باکس';
$app_list_strings['surveys_question_type']['Radio'] = 'ریڈیو';
$app_list_strings['surveys_question_type']['Dropdown'] = 'نیچے گرجانا';
$app_list_strings['surveys_question_type']['Multiselect'] = 'ملٹی سیلیکٹ';
$app_list_strings['surveys_question_type']['Matrix'] = 'میٹرکس';
$app_list_strings['surveys_question_type']['DateTime'] = 'تاریخ وقت';
$app_list_strings['surveys_question_type']['Date'] = 'تاریخ';
$app_list_strings['surveys_question_type']['Scale'] = 'پیمانہ';
$app_list_strings['surveys_question_type']['Rating'] = 'درجہ بندی';
$app_list_strings['surveys_matrix_options'][0] = 'مطمئن';
$app_list_strings['surveys_matrix_options'][1] = 'نہ ہی مطمئن ہیں اور نہ ہی غیر مطمئن';
$app_list_strings['surveys_matrix_options'][2] = 'ناپسندی';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'منتقلی تصدیق او پی ٹی میں، تصدیق او پی ٹی میں بھیجا نہیں';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'ای میل بھیجنے میں ناکام ہوگیا';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'منتقلی تصدیق او پی ٹی میں، تصدیق او پی ٹی میں بھیج دیا';
$app_strings['LBL_OPT_IN'] = 'آپکی مرضی میں';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'میں توثیق کردہ مرضی کے مطابق';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'چالیں';
$app_strings['LBL_OPT_IN_INVALID'] = 'درست نہیں';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'غیر فعال',
    'opt-in' => 'او پی ٹی میں',
    'confirmed-opt-in' => 'اس میں آپشن کی تصدیق کریں'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'آپٹ میں نہیں',
    'opt-in' => 'او پی ٹی میں',
    'confirmed-opt-in' => 'اس میں آپشن کی تصدیق کریں'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'کنفرم ای میل کو بھیجنے والی ای میل%s لسٹ میں شامل کردیا گیا ہے. (es). ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'ای میل پتہ (es) میں ای میل %sبھیجنے سے قاصر، کیونکہ وہ منتخب نہیں ہوئے ہیں. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s ای میل پتہ ایک درست شناخت نہیں ہے. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'دو فیکٹر کی توثیق ناکام ہوگئی ہے';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'دو فیکٹر کا کوڈ بھیج دیا گیا ہے.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Two Factor Authentication code failed to send.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'آپ کی دلچسپی دکھانے کا شکریہ.';

$app_strings['ERR_IP_CHANGE'] = 'Your session was terminated due to a significant change in your IP address';
$app_strings['ERR_RETURN'] = 'Return to Home';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Password Grant',
    'client_credentials' => 'کلائنٹ کی سند',
    'implicit' => 'واضح',
    'authorization_code' => 'اجازت کے کوڈ'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => 'منٹ',
    'hour' => 'گھنٹے',
    'day' => 'دنوں',
    'week' => 'ہفتوں',
    'month' => 'مہینے',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Search (new)',
    'UnifiedSearch' => 'Global Unified Search (legacy)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'انفرادي',
    'shared' => 'مشترکہ',
    'group' => 'گروپ',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'رابطہ ہوگیا ہے',
    'failed' => 'ناکام',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'In Progress',
    'success' => 'کامیابی',
    'warning' => 'انتباہ',
    'error' => 'غلطی',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'All meetings synced.',
    'up_to_date' => 'No new meetings to sync.',
    'meetings_failed' => 'Some meetings failed to sync. Check logs.',
    'sync_partial' => 'Some meetings synced. More pending due to limits.',
    'sync_failed' => 'No meetings synced. Check logs.',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'JSON API Error';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'JSON API Error occurred.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'Api Version: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Please ensure you fill in the fields required';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'Json API expects body of the request to be JSON';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Unable to validate the Json Api Payload Request';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Unable to validate the Json Api Payload Response';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'Json API cannot find resource';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'Json API expects the "Accept" header to be application/vnd.api+json';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'Json API expects the "Content-Type" header to be application/vnd.api+json';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'Desktop notifications are now enabled for this web browser.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'Desktop notifications are disabled for this web browser. Use your browser preferences to enable them again.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'This browser does not support desktop notifications.';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'There was an error: ';
$app_strings['LBL_CLICK_HERE'] = 'یہاں دبائیں';
$app_strings['LBL_TO_CONTINUE'] = ' to continue.';
$app_strings['LBL_OPT_OUT'] = 'اختیار کو باہر نکالنا';
$app_strings['LBL_INVALID_EMAIL'] = 'درست نہیں';
$app_strings['LBL_PRIMARY'] = 'ابتدا یا پہلا';
$app_strings['LBL_EMAIL_ADDRESS'] = 'ای میل پتہ';

$app_strings['IMAP_HANDLER_ERROR'] = 'ERROR: {error}; key was: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: test settings changed to "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Invalid request, use "{var}" value.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Unknown error occurred, key "{key}" not saved.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Test settings does not exists.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Key not found.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Key saving error.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Unknown error';
$app_strings['LBL_SEARCH_TITLE']                   = 'تلاش کریں';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Input Search Criteria';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'تلاش کریں';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'تلاش کریں';
$app_strings['LBL_SEARCH_QUERY']                   = 'Search query: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Results per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Engine: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Total result(s): ';
$app_strings['LBL_SEARCH_PREV'] = 'پچھلا';
$app_strings['LBL_SEARCH_NEXT'] = 'اگے';
$app_strings['LBL_SEARCH_PAGE'] = 'Page ';
$app_strings['LBL_SEARCH_OF'] = ' of ';
$app_strings['LBL_INSIGHTS'] = 'Insights';
$app_strings['LBL_CHARTS'] = 'چارٹس';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Chart not found';
$app_strings['LBL_NO_DATA'] = 'کوئی مواد نہیں';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Error occurred while fetching metadata';
$app_strings['LBL_TOTAL'] = 'حاصل جمع';
$app_strings['LBL_ACTIONS'] = 'کسی چیز پر رد عمل دینا';
$app_strings['LBL_SELECT_SUBPANEL_BANNER'] = 'Select which subpanels to view';
$app_strings['LBL_SELECT_ITEM'] = 'Select an item';
$app_strings['LBL_ITEMS_SELECTED'] = 'items selected';
$app_strings['LBL_WIDGET_NOT_FOUND'] = 'Widget not found';
$app_strings['LBL_BAD_CONFIG'] = 'Incorrect configuration';
$app_strings['LBL_CONFIG_BAD_CONTEXT'] = 'Incorrect configuration: context not properly configured';
$app_strings['LBL_CONFIG_NO_CONFIG'] = 'Incorrect configuration: missing config';
$app_strings['LBL_CONFIG_NO_STATISTICS_KEY'] = 'Incorrect configuration: missing statistics key';
$app_strings['LBL_STATISTIC_ERROR'] = 'Error loading statistic';
$app_strings['LBL_STATISTIC_ERROR_DESC'] = 'Error loading statistic';
$app_strings['LBL_STATISTIC_ERROR_DESC_TOOLTIP'] = 'Error loading statistic. Please contact your administrator';
$app_strings['LBL_AVERAGE_CLOSED_WON_PER_YEAR'] = 'Average Won Opportunity Per Year';
$app_strings['LBL_OPPORTUNITIES_TOTAL'] = 'Total Opportunity Value';
$app_strings['LBL_CASE_TOTAL_DAYS_OPEN'] = 'Total Days Open';
$app_strings['LBL_DAYS_OPEN'] = 'Days Open';
$app_strings['LBL_DAYS_IN_SALE_STAGE'] = 'DAY(S) THIS OPPORTUNITY HAS BEEN AT THIS SALES STAGE';
$app_strings['LBL_STAT_DAYS'] = 'Day(s)';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'Closed Per Year';
$app_strings['LBL_WAS_OPEN'] = 'This Case was Open For';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'This Case has been Open For';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'Number of Cases Per Account';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'Total Cases For This Account';
$app_strings['LBL_NONE_OUTSTANDING'] = 'کوئی نہیں';
$app_strings['LBL_VALIDATION_ERROR_REQUIRED'] = 'Missing required field: {{fields.field.label}}';
$app_strings['LBL_VALIDATION_ERROR_ATTACHMENT'] = 'File attachment(s) not valid.';
$app_strings['LBL_VALIDATION_ERROR_CURRENCY_FORMAT'] = "Invalid currency format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_INT_FORMAT'] = "Invalid int format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_FLOAT_FORMAT'] = "Invalid float format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATE_FORMAT'] = "Invalid date format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATETIME_FORMAT'] = "Invalid datetime format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_UNSUBSCRIBE_LINK'] = "Non-Transactional Emails must contain an unsubscribe link. Please add an opt out tracker, '{{ unsubscribe_link }}' or select the icon: ";
$app_strings['LBL_VALIDATION_ERROR_REMOVE_UNSUBSCRIBE_LINK'] = "Transactional Emails must NOT contain an unsubscribe link. Please remove '{{ unsubscribe_link }}'";
$app_strings['LBL_VALIDATION_ERROR_EMAIL_FORMAT'] = "Invalid email format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_PHONE_FORMAT'] = "Invalid phone format.";
$app_strings['LBL_VALIDATION_ERROR_MIN'] = "Invalid value. Value must greater or equal to '{{context.min}}'";
$app_strings['LBL_VALIDATION_ERROR_VERSIONING'] = "Invalid format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_MAX'] = "Invalid value. Value must smaller or equal to '{{context.max}}'";
$app_strings['LBL_MULTIPLE_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Only one Valid Email Address should be marked as primary";
$app_strings['LBL_DUPLICATE_EMAIL_VALIDATION_ERROR'] = "Duplicate email addresses are not allowed";
$app_strings['LBL_NO_PRIMARY_EMAIL_VALIDATION_ERROR'] = "One Valid Email Address should be marked as primary";
$app_strings['LBL_NO_EM_ID'] = 'Unable to get Email Marketing ID';
$app_strings['LBL_VALIDATION_ERRORS'] = 'There are validation errors, unable to perform action.';
$app_strings['LBL_LOADING_IN_PROGRESS'] = 'The calculation is currently in progress, please wait a few moments before trying again.';
$app_strings['LBL_SELECT_EMAIL_FOR_TEST'] = 'Please Select Targets/ Users or Enter an Email';
$app_strings['LBL_TYPE_TO_SEARCH'] = 'Type to search...';
$app_strings['LBL_SEARCHING'] = 'searching...';
$app_strings['LBL_NOT_FOUND'] = 'Not found.';
$app_strings['LBL_SEARCH_ERROR'] = 'Search error.';
$app_strings['LBL_FOUND'] = 'Found';
$app_strings['LBL_GET_RECORD_LIST_ERROR'] = 'Error occurred while retrieving records';
$app_strings['LBL_NUMBER_OF_RECORDS'] = 'The Number of Records';
$app_strings['LBL_FORWARD_SLASH'] = '/';
$app_strings['LBL_CASES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_INVOICES_INSIGHT'] = ' {{fields.invoices.value}} ( {{fields.default.value}} )';
$app_strings['LBL_CONTRACT_RENEWAL_TOOLTIP'] = 'Date of the next Contract Renewal';
$app_strings['LBL_INVOICES_OVERDUE_TOOLTIP'] = 'Total number of Overdue Invoices';
$app_strings['LBL_ACTIVITIES_NEXT_DATE_TOOLTIP'] = 'Date of the next interaction';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED_TOOLTIP'] = 'Date of the most recent Campaign received';
$app_strings['LBL_OPEN_CASES_COUNT_TOOLTIP'] = 'Total number of Open Cases';
$app_strings['LBL_EVENTS_LAST_DATE_TOOLTIP'] = 'Date of the most recent Event';
$app_strings['LBL_HISTORY_LAST_DATE_TOOLTIP'] = 'Date of the most recent interaction';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM_TOOLTIP'] = 'Total Sum of Opportunities';
$app_strings['LBL_QUOTES_EXPIRY_TOOLTIP'] = 'Date of the next Quote Expiration';
$app_strings['LBL_DEFAULT_TOTAL_TOOLTIP'] = 'Total number of records';
$app_strings['LBL_CONTRACT_RENEWAL'] = 'Renewal Date';
$app_strings['LBL_INVOICES_OVERDUE'] = 'Total Overdue';
$app_strings['LBL_ACTIVITIES_NEXT_DATE'] = 'Next Activity Date';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED'] = 'Last Participated';
$app_strings['LBL_OPEN_CASES_COUNT'] = 'Open Cases';
$app_strings['LBL_EVENTS_LAST_DATE'] = 'Last Event Attended';
$app_strings['LBL_HISTORY_LAST_DATE'] = 'Last Touchpoint';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM'] = 'Total Value';
$app_strings['LBL_QUOTES_EXPIRY'] = 'Next Expiration Date';
$app_strings['LBL_DEFAULT_TOTAL'] = 'حاصل جمع';
$app_strings['AOS_Contracts'] = 'معاہدے';
$app_strings['AOS_Quotes'] = 'حوالہ جات';
$app_strings['AOS_Invoices'] = 'تِجارتی سامان کی فہرِست';
$app_strings['LBL_PHOTO'] = 'تصویر';
$app_strings['LBL_CASE_UPDATES'] = 'کیس کی تازہ کاری';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Case Update Submitted';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'بنانا';
$app_strings['LBL_CLEAR_FILTER'] = 'Clear Filter';
$app_strings['LBL_QUICK_FILTERS'] = 'Quick Filters';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'Filter successfully saved';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'Filter id not defined';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Do you want to proceed with action?';
$app_strings['LBL_SHOW_MORE'] = 'Show more';
$app_strings['LBL_SHOW_LESS'] = 'Show less';
$app_strings['LBL_LOAD_MORE'] = 'Load More';
$app_strings['LBL_EMPTY'] = '-- Empty --';
$app_strings['LBL_OPERATOR'] = 'عمل کرنے والا';
$app_strings['LBL_START'] = 'Start';
$app_strings['LBL_END'] = 'آخر';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Bad config';


$app_strings['LBL_ACTION_SUCCESS'] = 'Action successful';

$app_strings['LBL_YES'] = 'Yes';
$app_strings['LBL_NO'] = 'No';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'سنبھالنے';
$app_list_strings['sort_order']['desc'] = 'نزولی';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'جوڑ';
$app_strings['LBL_LINK_UNLINK'] = 'Link / Unlink';
$app_strings['LBL_SAVE'] = 'محفوظ کریں';
$app_strings['LBL_UNLINK_RECORD'] = 'Unlink Record';
$app_strings['LBL_DELETE_RECORD'] = 'Delete Record';
$app_strings['LBL_EDIT_RECORD'] = 'Edit Record';
$app_strings['LBL_UNLINK_RELATIONSHIP_CONFIRM'] = 'Are you sure you want to unlink this record? Only the relationship will be unlinked. The record will not be deleted.';
$app_strings['LBL_UNLINK_RELATIONSHIP_SUCCESS'] = 'Record unlinked successfully.';
$app_strings['LBL_UNLINK_RELATIONSHIP_FAILED'] = 'There was an error unlinking this record.';
$app_strings['LBL_ALL_RECORDS_UNLINKED'] = 'All records unlinked successfully';
$app_strings['LBL_SOME_RECORDS_UNLINKED_FAILED'] = 'There was an issue unlinking some records. See the logs for more.';
$app_strings['LBL_LINK_RELATIONSHIP_SUCCESS'] = 'Relationship linked successfully.';
$app_strings['LBL_LINK_RELATIONSHIP_FAILED'] = 'There was an error linking this Relationship.';
$app_strings['LBL_MODULE_NOT_FOUND'] = 'Module not found.';
$app_strings['LBL_RECORD_NOT_FOUND'] = 'Unable to load record';
$app_strings['LBL_FILE_NOT_FOUND'] = 'Unable to load file';
$app_strings['LBL_RELATIONSHIP_LOAD_ERROR'] = 'Unable to load relationship';
$app_strings['LBL_NOT_LINKED'] = 'Unable to unlink. Records are not linked';
$app_strings['LBL_ACCESS_DENIED'] = 'Access Denied';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_SUCCESS'] = 'Records added to target list successfully.';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_FAILED'] = 'There was an error adding records to target list.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_SUCCESS'] = 'Contacts added to target list successfully.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_FAILED'] = 'There was an error adding contacts to target list.';
$app_strings['LBL_CHANGED_TO_TEXT'] = 'changed to';
$app_strings['LBL_RECORD_CHANGED'] = 'Record Updated';
$app_strings['LBL_CREATE'] = "بنانا";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'اعلی درجے کی تلاش کا استعمال کریں';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'بنیادی تلاش کا استعمال کریں';
$app_strings['LBL_NO_MODULE_SELECTED'] = 'No module selected';
$app_strings['LBL_CLOSE_MENU'] = 'Close Menu';
$app_strings['LOGIN_INCORRECT'] = 'Login credentials incorrect, please try again.';
$app_strings['LOGIN_TOO_MANY_FAILED'] = 'Too many failed login attempts, please try again later.';

// PDF Engines
$app_strings['LBL_LEGACY_MPDF_ENGINE'] = 'Legacy MPDF Engine';
$app_strings['LBL_TCPDF_ENGINE'] = 'TCPDF Engine';


$app_strings['ERR_INVALID_FILE_NAME'] = 'Invalid file name:';
$app_strings['LBL_LOGGER_VALID_FILENAME_CHARACTERS'] = 'This can only be alphanumeric characters, plus \'.\' , \'-\' and \'_\'';
$app_strings['LBL_LOGGER_INVALID_FILENAME'] = 'Invalid import file name';

$app_strings['LBL_PASSWORD_SET_NEW_VALUE_TO_RESET'] = 'Password set. Enter value to set new password.';
$app_strings['LBL_VALUE_SET_PLACEHOLDER'] = 'Value set. Enter new value to override current one.';

$app_strings['ERR_IMAP_OAUTH_CONNECTION_ERROR'] = 'Not able to connect using OAuth login with Inbound Email server. For connection: ';
$app_strings['WARN_OAUTH_TOKEN_SESSION_EXPIRED'] = 'Your IMAP OAuth session has expired, please login again in the connection: ';

$app_strings['ERR_OAUTH_CONNECTION_ERROR'] = 'Not able to connect using OAuth login. For connection: ';

$app_strings['LBL_KEY'] = 'چابی';
$app_strings['LBL_VALUE'] = 'مالیت';
$app_strings['LBL_OPTIONAL'] = 'Optional';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Optional. Set to use a specific connection string';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Outbound Account';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Inbound Account';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'System Account';
$app_strings['LBL_FROM_SYSTEM'] = 'Send From System';
$app_strings['LBL_SIGNATURE'] = 'علامت';
$app_strings['LBL_NEW_NOTIFICATION'] = "You have {{context.unread}} new notifications";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Completed';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Completed With Failures';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'ناکام';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Due: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Notified: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Quick Actions';
$app_strings['LBL_RELATIONSHIPS'] = 'Relationships';
$app_strings['LBL_SHOW_CC'] = 'Show Cc';
$app_strings['LBL_SHOW_BCC'] = 'Show Bcc';
$app_strings['LBL_CC'] = 'کک';
$app_strings['LBL_BCC'] = 'بکک';
$app_strings['LNK_NEW_EMAIL'] = 'نیا ای میل';
$app_strings['LBL_INSERT_TEMPLATE'] = 'Insert Template';
$app_strings['LBL_MISSING_RECORD_DATA'] = 'Missing Record Data';
$app_strings['LBL_MISSING_FIELDS_DATA'] = 'Missing Fields Data';
$app_strings['LBL_WRONG_MODULE_PROVIDED'] = 'Wrong module provided';
$app_strings['LBL_NO_TEMPLATE_ID_PROVIDED'] = 'No template id provided';
$app_strings['LBL_TEMPLATE_NOT_FOUND'] = 'Template not found';
$app_strings['LBL_EMAIL_MODAL_DYNAMIC_TITLE'] = 'New Email{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_EMAIL_MODAL_DRAFT_DYNAMIC_TITLE'] = 'Draft{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_CLOSE_EMAIL_MODAL'] = 'Are you sure you wish to discard this Email? (Changes will be lost)';
$app_strings['LBL_RELATED_TO_DYNAMIC'] = '{{fields.parent_type.value|uppercase}}';
$app_strings['LBL_RELATED_TO'] = 'سے متعلق';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_LABEL'] = '{{fields.smtp_from_name}}';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_SUB_LABEL'] = '{{fields.smtp_from_addr}}';
$app_strings['LBL_SMALL'] = 'Small';
$app_strings['LBL_MEDIUM'] = 'درمیانہ';
$app_strings['LBL_NORMAL'] = 'عمومی';
$app_strings['LBL_LARGE'] = 'Large';
$app_strings['LBL_HUGE'] = 'Huge';
$app_strings['LBL_DEFAULT'] = 'طے شدہ';
$app_strings['LBL_APPLY'] = 'لاگو کرنا';
$app_strings['LBL_INSERT_LINK_URL_DESCRIPTION'] = 'Insert URL or email:';
$app_strings['LBL_INSERT_LINK_PLACEHOLDER'] = 'e.g.: https://www.example.com';

$app_strings['LBL_COLOR_BLACK'] = 'Black';
$app_strings['LBL_COLOR_FIREBRICK'] = 'Firebrick';
$app_strings['LBL_COLOR_RED'] = 'Red';
$app_strings['LBL_COLOR_SALMON'] = 'Salmon';
$app_strings['LBL_COLOR_BLUSH'] = 'Blush';
$app_strings['LBL_COLOR_DARK_RED'] = 'Dark Red';
$app_strings['LBL_COLOR_BROWN'] = 'Brown';
$app_strings['LBL_COLOR_DARK_ORANGE'] = 'Dark Orange';
$app_strings['LBL_COLOR_ORANGE'] = 'Orange';
$app_strings['LBL_COLOR_ANTIQUE_WHITE'] = 'Antique White';
$app_strings['LBL_COLOR_SADDLE_BROWN'] = 'Saddle Brown';
$app_strings['LBL_COLOR_GOLDENROD'] = 'Golden Rod';
$app_strings['LBL_COLOR_GOLD'] = 'Gold';
$app_strings['LBL_COLOR_YELLOW'] = 'Yellow';
$app_strings['LBL_COLOR_LIGHT_YELLOW'] = 'Light Yellow';
$app_strings['LBL_COLOR_DARK_SLATE_GRAY'] = 'Dark Slate Grey';
$app_strings['LBL_COLOR_DARK_GREEN'] = 'Dark Green';
$app_strings['LBL_COLOR_GREEN'] = 'Green';
$app_strings['LBL_COLOR_LIME'] = 'Lime';
$app_strings['LBL_COLOR_HONEYDEW'] = 'Honeydew';
$app_strings['LBL_COLOR_TEAL'] = 'Teal';
$app_strings['LBL_COLOR_TURQUOISE'] = 'Turquoise';
$app_strings['LBL_COLOR_AQUA'] = 'Aqua';
$app_strings['LBL_COLOR_PALE_TURQUOISE'] = 'Pale Turquoise';
$app_strings['LBL_COLOR_AZURE'] = 'Azure';
$app_strings['LBL_COLOR_NAVY_BLUE'] = 'Navy Blue';
$app_strings['LBL_COLOR_MEDIUM_BLUE'] = 'Medium Blue';
$app_strings['LBL_COLOR_BLUE'] = 'Blue';
$app_strings['LBL_COLOR_LIGHT_BLUE'] = 'Light Blue';
$app_strings['LBL_COLOR_ALICE_BLUE'] = 'Alice Blue';
$app_strings['LBL_COLOR_INDIGO'] = 'Indigo';
$app_strings['LBL_COLOR_PATRIARCH_PURPLE'] = 'Patriarch Purple';
$app_strings['LBL_COLOR_VIOLET_PURPLE'] = 'Violet Purple';
$app_strings['LBL_COLOR_PLUM'] = 'Plum';
$app_strings['LBL_COLOR_LAVENDER'] = 'Lavender';
$app_strings['LBL_COLOR_DIM_GRAY'] = 'Dim Gray';
$app_strings['LBL_COLOR_GRAY'] = 'Gray';
$app_strings['LBL_COLOR_DARK_GRAY'] = 'Dark Gray';
$app_strings['LBL_COLOR_LIGHT_GRAY'] = 'Light Gray';
$app_strings['LBL_COLOR_WHITE'] = 'White';

$app_strings['LBL_BOLD'] = 'بولڈ';
$app_strings['LBL_ITALIC'] = 'Italic';
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'متغیر داخل کریں';
$app_strings['LBL_UNDERLINE'] = 'Underline';
$app_strings['LBL_STRIKETHROUGH'] = 'Strikethrough';
$app_strings['LBL_FONT_FACE'] = 'Font Face';
$app_strings['LBL_TEXT_SIZE'] = 'Text Size';
$app_strings['LBL_TEXT_COLOR'] = 'Text Color';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'Text Highlight';
$app_strings['LBL_LINK'] = 'جوڑ';
$app_strings['LBL_UNORDERED_LIST'] = 'Unordered List';
$app_strings['LBL_ORDERED_LIST'] = 'Ordered List';
$app_strings['LBL_QUOTE'] = 'حوصلہ قطار';
$app_strings['LBL_UNQUOTE'] = 'Unquote';
$app_strings['LBL_ALIGN'] = 'Align';
$app_strings['LBL_ALIGN_LEFT'] = 'بایاں';
$app_strings['LBL_ALIGN_CENTER'] = 'Center';
$app_strings['LBL_ALIGN_RIGHT'] = 'ٹھیک';
$app_strings['LBL_JUSTIFY'] = 'Justify';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'Text Direction: Left to Right';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'Text Direction: Right to Left';
$app_strings['LBL_CLEAR_FORMATTING'] = 'Clear Formatting';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'Unsubscribe Link';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'Indent Text Left';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'Indent Text Right';

// Day and Time labels
$app_strings['LBL_SUN'] = 'اتوار';
$app_strings['LBL_MON'] = 'سوموار';
$app_strings['LBL_TUE'] = 'منگل';
$app_strings['LBL_WED'] = 'بدھ';
$app_strings['LBL_THU'] = 'جمعرات';
$app_strings['LBL_FRI'] = 'جمعہ';
$app_strings['LBL_SAT'] = 'ہفتہ';
$app_strings['LBL_ALL'] = 'Every Day';
$app_strings['LBL_EVERY'] = 'ہر کوئی';
$app_strings['LBL_ON_THE'] = 'On the';
$app_strings['LBL_RANGE'] = 'کرنے کے لئے';
$app_strings['LBL_FROM'] = 'سے';
$app_strings['LBL_AND'] = 'and';
$app_strings['LBL_MINS'] = 'ایک منٹ';
$app_strings['LBL_MINUTES'] = 'منٹ';
$app_strings['LBL_HOUR'] = 'گھنٹے';
$app_strings['LBL_HOUR_SING'] = 'گھنٹہ';
$app_strings['LBL_OFTEN'] = 'As often as possible.';
$app_strings['LBL_MIN_MARK'] = 'minute mark';
$app_strings['LBL_INBOUND_EMAIL'] = 'Inbound Email';

$app_strings['LBL_LEGEND'] = 'Legend';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'Email Marketing is not Un Scheduled cannot schedule';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'Incorrect record id';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'Test Entries Deleted.';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'Unable to retrieve Email Marketing ID';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'Error Deleting Test Entries. See logs for more info';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'Section key not defined';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'Does a Bounce Email exist?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'Is Outbound Email Connected?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'کسی کام کو ترتیب دینا';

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

$app_strings['LBL_CRON_LAST_RUN'] = 'Last successful run';
$app_strings['LBL_CRON_LAST_USER_TO_RUN'] = 'Last user to run schedulers';
$app_strings['LBL_LAST_RUN_VALUE'] = '{{ fields.lastRun.value }}';
$app_strings['LBL_LAST_USER_RUN_VALUE'] = '{{ fields.user.value }}';
$app_strings['LBL_RUN_USER_INVALID'] = 'This user is not part of `allowed_cron_users` config setting. Therefore the last run was not successful';
$app_strings['LBL_SCHEDULERS_NEVER_RUN'] = 'Schedulers have never been run.';
$app_strings['LBL_MARKETING_ITEMS_PER_RUN'] = 'Campaign Marketing Items Per Run';
$app_strings['LBL_EMAILS_PER_RUN'] = 'Campaign Emails Per Run';
$app_strings['LBL_TRACKERS_ENABLED'] = 'Trackers Enabled';
$app_strings['LBL_TRACKER_LINKS_ENABLED'] = 'Tracker Links Enabled';

$app_strings['LBL_MARKETING_ITEMS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_marketing_items_per_run.value }}';
$app_strings['LBL_EMAILS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_per_run.value }}';
$app_strings['LBL_EMAILS_MAX_RETRIES'] = 'Campaign Emails Max Retries';
$app_strings['LBL_EMAILS_MAX_RETRIES_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_max_retries.value }}';
$app_strings['LBL_EMAILS_THRESHOLD'] = 'Campaign Emails Error Threshold Per Batch';
$app_strings['LBL_EMAILS_THRESHOLD_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_threshold.value }}';
$app_strings['LBL_TRACKERS_ENABLED_DYNAMIC_LABEL'] = '{{ fields.trackers_enabled.value }}';
$app_strings['LBL_UNSUBSCRIBE'] = 'Unsubscribe';
$app_strings['LBL_INACTIVE'] = 'غیر فعال ہے';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'Charts and Subpanels currently displaying data generated from Test Emails.';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'File storage type not set for field. Unable to upload file.';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'File storage type is not valid for field. Unable to upload file.';
$app_strings['LBL_UPLOAD'] = 'اپ لوڈ کریں';
$app_strings['LBL_UPLOAD_FAILED'] = 'Upload failed, please try again later';
$app_strings['LBL_UPLOADING'] = 'Uploading';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'Upload from files';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'دستاویزات نتھی کریں';
$app_strings['LBL_FILE_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'Click or drag a file here to upload';
$app_strings['LBL_ATTACHMENTS_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'Drag and drop a file here to upload';
$app_strings['LBL_SOME_ATTACHMENTS_FAILED'] = 'Some attachments failed to upload. See logs for more info.';
$app_strings['LBL_UPLOAD_IMAGE'] = 'Upload Image';
$app_strings['LBL_DOWNLOAD_IMAGE'] = 'Download Image';
$app_strings['LBL_PREVIEW_IMAGE'] = 'Preview Image';
$app_strings['LBL_UPLOAD_IMAGE_DESCRIPTION'] = 'Click or drag an image here to upload';
$app_strings['LBL_INVALID_PROCESS_OPTIONS'] = 'Invalid process options. See logs for more info.';
$app_strings['LBL_TEMPORARY'] = 'Temporary';
$app_strings['LBL_MAX_FILE_SIZE_EXCEEDED'] = 'The file exceeds the maximum allowed size.';
$app_strings['LBL_UNSUPPORTED_IMAGE_TYPE'] = 'The image type is not supported.';
$app_strings['LBL_UNSUPPORTED_FILE_TYPE'] = 'The file type is not supported.';
$app_strings['LBL_UNSUPPORTED_IMAGE_FILE_TYPE'] = 'This image type is not supported.';
$app_strings['LBL_MALWARE_DETECTED'] = 'Malware detected in uploaded file. The upload has been rejected.';

$app_strings['LBL_DEFAULT_OUTBOUND_NOT_SET'] = 'Unable to retrieve Default Outbound Email';
$app_strings['LBL_SMTP_UNABLE_TO_CONNECT']='Unable to connect to SMTP server with the current Outbound Email settings.';
$app_strings['LBL_DEFAULT_OUTBOUND_NOT_CONFIGURED'] = 'Outbound Email Account not correctly configured.';

$app_strings['LBL_CRON_UNRECOMMENDED_USER'] = 'You are currently running as root, this is NOT recommended, would you like to continue (y,n)? ';
$app_strings['LBL_UNKNOWN_USER'] = 'Unknown User';

$app_strings['LBL_DRAFTS'] = 'دستکاری';
$app_strings['LBL_DRAFT_ITEM_LAST_MODIFIED'] = '{{fields.date_modified.value}}';
$app_strings['LBL_DRAFT_ITEM_TO_EMPTY'] = 'No Recipient(s)';
$app_strings['LBL_DRAFT_ITEM_TO'] = '{{fields.to_addrs_names.valueList|filter:primary=true:attributeKey=name}}';
$app_strings['LBL_DRAFT_ITEM_TO_ICON'] = '{{fields.to_icon_type.value}}';
$app_strings['LBL_DRAFTS_TOTAL'] = '{{fields.count.value}}';
$app_strings['LBL_DRAFTS_DELETED_SUCCESSFULLY'] = 'Drafts Deleted Successfully.';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'Draft Deleted Successfully.';
$app_strings['LBL_DRAFTS_DELETED_UNSUCCESSFULLY'] = 'Drafts Not Deleted Successfully. See logs for more info.';
$app_strings['LBL_DRAFT_DELETED_UNSUCCESSFULLY'] = 'Draft Not Deleted Successfully. See logs for more info.';
$app_strings['LBL_OPEN_DRAFT'] = 'Open Draft';
$app_strings['LBL_DELETE_DRAFT'] = 'Delete Draft';
$app_strings['LBL_UNABLE_TO_GET_DRAFT_ID'] = 'Unable to retrieve Draft ID.';
$app_strings['LBL_UNABLE_TO_DELETE_DRAFT'] = 'Unable to delete draft.';
$app_strings['LBL_EMAIL_NOT_DRAFT'] = 'Email is no longer a draft.';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'Draft Deleted Successfully.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'You cannot delete the latest revision of a document.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Cannot find document to delete revision, no document id provided.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Cannot find docuemnt revision to delete, no record id provided.';
$app_strings['LBL_DELETE_REVISION_CONFIRM'] = 'Are you sure you want to delete this revision?';
$app_strings['LBL_DOCUMENT_NOT_FOUND'] = 'Document not found.';
$app_strings['LBL_EMAIL_ATTACHMENT_DOCUMENT_DELETED'] = 'One or more attached documents have been deleted and cannot be sent.';
$app_strings['LBL_EMAIL_ATTACHMENT_NOT_ACCESSIBLE'] = 'You do not have access to one or more of the attachments, so the email was not sent.';

$app_strings['LBL_DISMISS_INVALID_STATUS'] = 'This record cannot be dismissed while it is still in progress.';
$app_strings['LBL_DISMISS_FAILED'] = 'Failed to dismiss. Please try again.';
$app_strings['LBL_RERUN_NOT_ELIGIBLE'] = 'This record is not eligible for re-run. It may not have completed with failures or re-run may not be supported.';
$app_strings['LBL_RETRY_FAILED_NOT_ELIGIBLE'] = 'This record is not eligible for retry. It may not have completed with failures or retry may not be supported.';
$app_strings['LBL_ASYNC_TASK_UNSUPPORTED_MODULE'] = 'This module does not support async task actions.';
$app_strings['LBL_RERUN_SUCCESS'] = 'Task has been re-queued and will restart from the beginning.';
$app_strings['LBL_RETRY_FAILED_SUCCESS'] = 'Failed items have been re-queued for processing.';

$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_SIBLING_RUNNING'] = 'Cannot run this migration while "Migrate Google Calendar Users Sync" is currently pending / running.';
$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_USERS_SIBLING_RUNNING'] = 'Cannot run this migration while "Migrate Google Calendar Sync" is currently pending / running.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'You cannot delete the latest revision of a document.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Cannot find document to delete revision, no document id provided.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Cannot find docuemnt revision to delete, no record id provided.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'You cannot delete the latest revision of a document.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Cannot find document to delete revision, no document id provided.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Cannot find docuemnt revision to delete, no record id provided.';

$app_list_strings['email_import_timeframe_start_dom'] = [
    '-1 year' => '1 Year',
    '-6 months' => '6 Months',
    '-3 months' => '3 Months',
    '-30 days' => '30 Days',
    '-15 days' => '15 Days',
    '-5 days' => '5 Days',
    '-1 days' => '1 Day',
    '0 days' => '0 Days',
];

$app_strings['LBL_NOT_AUTHORIZED'] = 'Not authorized';

$app_strings['LBL_AUTOFILL_MISSING_RELATE_MODULE'] = 'Autofill failed: related module is not configured.';
$app_strings['LBL_AUTOFILL_MISSING_RELATE_ID'] = 'Autofill failed: no related record selected.';
$app_strings['LBL_AUTOFILL_MISSING_UPDATE_FIELDS'] = 'Autofill failed: no fields configured for update.';

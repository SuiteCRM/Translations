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
    'language_pack_name' => 'հայերեն (Armenian) - hy_AM',
    'moduleList' => array(
        'Home' => 'Գլխավոր',
        'ResourceCalendar' => 'Resource Calendar',
        'Contacts' => 'Contacts',
        'Accounts' => 'Հաշիվներ',
        'Alerts' => 'Alerts',
        'Opportunities' => 'Գործարքներ',
        'Cases' => 'Գործեր',
        'Notes' => 'Նշումներ',
        'Calls' => 'Զանգեր',
        'TemplateSectionLine' => 'Template Section Line',
        'Calls_Reschedule' => 'Զանգերի վերապլանավորում',
        'Emails' => 'Էլ-փոստեր',
        'EAPM' => 'EAPM',
        'Meetings' => 'Հանդիպումներ',
        'Tasks' => 'Խնդիրներ',
        'Calendar' => 'Օրացույց',
        'Leads' => 'Պոտենցիալ կլիենտներ (առաջնորդներ)',
        'Currencies' => 'Արտարժույթ',
        'Activities' => 'Activities',
        'Bugs' => 'Վրիպումներ',
        'Feeds' => 'RSS հոսք',
        'iFrames' => 'Իմ կայքերը',
        'TimePeriods' => 'Ժամանակահատված',
        'ContractTypes' => 'Պայմանագրի տեսակները',
        'Schedulers' => 'Պլանավորող',
        'Project' => 'Projects',
        'ProjectTask' => 'Նախագծի խնդիրներ',
        'Campaigns' => 'Կամպանիաներ',
        'CampaignLog' => 'Մարքեթ․ արշավի գրանցամատյան',
        'Documents' => 'Documents',
        'DocumentRevisions' => 'Փաստաթղթի տարբերակներ',
        'Connectors' => 'Միակցիչ',
        'Roles' => 'Դերերը',
        'Notifications' => 'Ծանուցումներ',
        'Sync' => 'Սինքրոնացում',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'Օգտագործողներ',
        'Employees' => 'Աշխատակիցներ',
        'Administration' => 'Administration',
        'ACLRoles' => 'Roles',
        'InboundEmail' => 'Inbound Email Accounts',
        'Releases' => 'Թողարկումներ',
        'Prospects' => 'Նպատակակետեր',
        'Queues' => 'Հերթեր',
        'EmailMarketing' => 'Էլ․փոստով տարածում ',
        'EmailTemplates' => 'Էլեկտրոնային նամակի ձևանմուշ',
        'ProspectLists' => 'Թիրախներ - Ցանկեր',
        'SavedSearch' => 'Պահպանված որոնումներ',
        'UpgradeWizard' => 'Թարմացնելու խորհրդատու',
        'Trackers' => 'Trackers',
        'TrackerSessions' => 'Tracker սեսիաները',
        'TrackerQueries' => 'Tracker հարցումներ',
        'FAQ' => 'FAQ',
        'Newsletters' => 'Տեղեկագրեր',
        'SugarFeed' => 'SuiteCRM լրահոս',
        'SugarFavorites' => 'SuiteCRM նախընտրելին',

        'OAuthKeys' => 'Սպառողի բանալի OAuth',
        'OAuthTokens' => 'OAuth Tokens',
        'OAuth2Clients' => 'OAuth Clients',
        'OAuth2Tokens' => 'OAuth Tokens',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Home',
        'Dashboard' => 'Դիագրամներ',
        'Contacts' => 'Կոնտակտ',
        'Accounts' => 'Հաշիվ',
        'Opportunities' => 'Գործարք',
        'Cases' => 'Գործ',
        'Notes' => 'Նշում',
        'Calls' => 'Հեռախոսազանգ',
        'Emails' => 'Էլ-փոստ',
        'EmailTemplates' => 'Էլ-փոստի ձևանմուշ',
        'Meetings' => 'Հանդիպում',
        'Tasks' => 'Առաջադրանք',
        'Calendar' => 'Calendar',
        'Leads' => 'Պոտենցիալ կլիենտներ (առաջնորդներ)',
        'Activities' => 'Գործունեություն',
        'History' => 'History',
        'Bugs' => 'Վրիպում',
        'KBDocuments' => 'KBՓաստաթուղթ',
        'Feeds' => 'RSS',
        'iFrames' => 'My Sites',
        'TimePeriods' => 'Ժամանակահատված',
        'Project' => 'Նախագիծ',
        'ProjectTask' => 'Նախագծի խնդիր',
        'Prospects' => 'Նպատակակետ',
        'Campaigns' => 'Մարքեթինգային արշավ',
        'Documents' => 'Document',
        'Sync' => 'Sync',
        'Users' => 'User',
        'SugarFavorites' => 'SuiteCRM Favorites',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Այո',
        '2' => 'Ոչ',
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
        'Apparel' => 'Հագուստ',
        'Banking' => 'Բանկային գործ',
        'Biotechnology' => 'Բիոտեխնոլոգիա',
        'Chemicals' => 'Քիմիկատներ',
        'Communications' => 'Հաղորդակցում',
        'Construction' => 'Շինարարություն',
        'Consulting' => 'Խորհրդատվություն',
        'Education' => 'Կրթություն',
        'Electronics' => 'Էլեկտրոնային',
        'Energy' => 'Էներգիա',
        'Engineering' => 'Ճարտարագիտություն',
        'Entertainment' => 'Զվարճություն',
        'Environmental' => 'Բնապահպանական',
        'Finance' => 'Ֆինանսներ',
        'Government' => 'Կառավարություն',
        'Healthcare' => 'Առողջապահություն',
        'Hospitality' => 'Հյուրընկալություն',
        'Insurance' => 'Ապահովագրություն',
        'Machinery' => 'Մեքենաներ',
        'Manufacturing' => 'Արտադրություն',
        'Media' => 'Լրատվամիջոցներ',
        'Not For Profit' => 'Անշահավետ',
        'Recreation' => 'Հանգիստ',
        'Retail' => 'Մանրածախ',
        'Shipping' => 'Փոխադրումներ',
        'Technology' => 'Տեխնոլոգիաներ',
        'Telecommunications' => 'Հեռահաղորդակցություն',
        'Transportation' => 'Փոխադրում',
        'Utilities' => 'Կոմունալ ծառայություններ',
        'Other' => 'Other',
    ),
    'lead_source_default_key' => 'Self Generated',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Սառը զանգ, փորձարկում',
        'Existing Customer' => 'Առկա հաճախորդ',
        'Self Generated' => 'Self Generated',
        'Employee' => 'Աշխատակից',
        'Partner' => 'Partner',
        'Public Relations' => 'Հասարակական կապեր',
        'Direct Mail' => 'Անմիջական նամակ',
        'Conference' => 'Կոնֆերանս',
        'Trade Show' => 'Առևտրի ցուցադրում',
        'Web Site' => 'Վեբ կայք',
        'Word of mouth' => 'Խոսակցություն',
        'Email' => 'Email',
        'Campaign' => 'Campaign',
        'Other' => 'Other',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Existing Business',
        'New Business' => 'New Business',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Եկամուտ',
        'Investment' => 'Ներդրում',
        'Expected_Revenue' => 'Սպասվող եկամուտ',
        'Budget' => 'Բյուջե',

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
    'opportunity_relationship_type_default_key' => 'Primary Decision Maker',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Primary Decision Maker',
        'Business Decision Maker' => 'Բիզնես-որոշումների պատասխանատու',
        'Business Evaluator' => 'Բիզնես-գնահատող',
        'Technical Decision Maker' => 'Տեխնիկական որոշումների պատասխանատու',
        'Technical Evaluator' => 'Տեխնիկական գնահատող',
        'Executive Sponsor' => 'Գլխավոր հովանավոր',
        'Influencer' => 'Ազդող',
        'Other' => 'Other',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primary Contact',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Primary Contact',
        'Alternate Contact' => 'Այլընտրանքային կապ',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'Նետտո 15',
        'Net 30' => 'Նետտո 30',
    ),
    'sales_stage_default_key' => 'Prospecting',
    'sales_stage_dom' => array(
        'Prospecting' => 'Prospecting',
        'Qualification' => 'Որակավորում',
        'Needs Analysis' => 'Կարիքների վերլուծություն',
        'Value Proposition' => 'Արժեքավոր առաջարկ',
        'Id. Decision Makers' => 'Identifying Decision Makers',
        'Perception Analysis' => 'Ընկալման վերլուծություն',
        'Proposal/Price Quote' => 'Առաջարկություն/Գնի առաջարկ',
        'Negotiation/Review' => 'Բանակցություն/Վերանայում',
        'Closed Won' => 'Փակվել է հաջողությամբ',
        'Closed Lost' => 'Փակված է կորուստներով',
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
        'Mr.' => 'Պարոն',
        'Ms.' => 'Տիկին',
        'Mrs.' => 'Տիկին',
        'Miss' => 'Miss',
        'Dr.' => 'Դոկտոր',
        'Prof.' => 'Պրոֆեսոր',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Pretty URL (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 րոպե առաջ',
        300 => '5 րոպե առաջ',
        600 => '10 րոպե առաջ',
        900 => '15 րոպե առաջ',
        1800 => '30 րոպե առաջ',
        3600 => '1 ժամ առաջ',
        7200 => '2 ժամ առաջ',
        10800 => '3 ժամ առաջ',
        18000 => '5 ժամ առաջ',
        86400 => '1 օր առաջ',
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
        3600 => '1 hour',
        7200 => '2 hours',
        10800 => '3 hours',
        18000 => '5 hours',
        86400 => '1 day',
    ),

    'task_priority_default' => 'Medium',
    'task_priority_dom' => array(
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'task_status_default' => 'Not Started',
    'task_status_dom' => array(
        'Not Started' => 'Not Started',
        'In Progress' => 'Ընթացքի մեջ է',
        'Completed' => 'Ավարտված է',
        'Pending Input' => 'Pending Input',
        'Deferred' => 'Հետաձգված է',
    ),
    'meeting_status_default' => 'Planned',
    'meeting_status_dom' => array(
        'Planned' => 'Planned',
        'Held' => 'Տեղի ունեցավ',
        'Not Held' => 'Տեղի չունեցավ',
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
        'Inbound' => 'Մուտքային',
        'Outbound' => 'Outbound',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'New',
        'Assigned' => 'Assigned',
        'In Process' => 'Կատարվում է',
        'Converted' => 'Կոնվերտացված է',
        'Recycled' => 'Վերստեղծել',
        'Dead' => 'Անսարք',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'High',
        'P2' => 'Medium',
        'P3' => 'Low',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Սիստեմատիկ Օգտվող',
        'Administrator' => 'Ադմինիստրատոր',
    ),
    'user_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Ակտիվ չէ',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'Email Code',
    ),
    'employee_status_dom' => array(
        'Active' => 'Active',
        'Terminated' => 'Ազատված է',
        'Leave of Absence' => 'Արձակուրդի մեջ է',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'MSN',
        'Yahoo!' => 'Yahoo!',
        'AOL' => 'AOL',
    ),
    'project_task_priority_options' => array(
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'project_task_priority_default' => 'Medium',

    'project_task_status_options' => array(
        'Not Started' => 'Not Started',
        'In Progress' => 'In Progress',
        'Completed' => 'Completed',
        'Pending Input' => 'Pending Input',
        'Deferred' => 'Deferred',
    ),
    'project_task_utilization_options' => array(
        '0' => 'ոչինչ',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Draft',
        'In Review' => 'Վերանայվում է',
        'Underway' => 'Իրականացվում է',
        'On_Hold' => 'Կասեցված',
        'Completed' => 'Completed',
    ),
    'project_status_default' => 'Draft',

    'project_duration_units_dom' => array(
        'Days' => 'Օր',
        'Hours' => 'Ժամ',
    ),

    'activity_status_type_dom' => array(
        '' => '--Ընտրված չէ--',
        'active' => 'Active',
        'inactive' => 'Inactive',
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

        'AOS_Contracts' => 'Պայմանագիր',
        'AOS_Invoices' => 'Հաշիվ-ապրանքագիր',
        'AOS_Quotes' => 'Առաջարկ',
        'AOS_Products' => 'Product',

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

        'AOS_Contracts' => 'Contract',
        'AOS_Invoices' => 'Invoice',
        'AOS_Quotes' => 'Quote',
        'AOS_Products' => 'Product',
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

        'AOS_Contracts' => 'Contract',
        'AOS_Invoices' => 'Invoice',
        'AOS_Quotes' => 'Quote',
        'AOS_Products' => 'Product',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Առաջարկներ',
        'AOS_Invoices' => 'Հաշիվ-ապրանքագիր',
        'AOS_Contracts' => 'Պայմանագրեր',
    ),
    'issue_priority_default_key' => 'Medium',
    'issue_priority_dom' => array(
        'Urgent' => 'Հրատապ',
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Accepted',
        'Duplicate' => 'Duplicate',
        'Closed' => 'Closed',
        'Out of Date' => 'Out of Date',
        'Invalid' => 'Invalid',
    ),

    'issue_status_default_key' => 'New',
    'issue_status_dom' => array(
        'New' => 'New',
        'Assigned' => 'Assigned',
        'Closed' => 'Closed',
        'Pending' => 'Pending',
        'Rejected' => 'Rejected',
    ),

    'bug_priority_default_key' => 'Medium',
    'bug_priority_dom' => array(
        'Urgent' => 'Urgent',
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Accepted',
        'Duplicate' => 'Duplicate',
        'Fixed' => 'Հաստատուն',
        'Out of Date' => 'Out of Date',
        'Invalid' => 'Invalid',
        'Later' => 'Հետաձգել',
    ),
    'bug_status_default_key' => 'New',
    'bug_status_dom' => array(
        'New' => 'New',
        'Assigned' => 'Assigned',
        'Closed' => 'Closed',
        'Pending' => 'Pending',
        'Rejected' => 'Rejected',
    ),
    'bug_type_default_key' => 'Bug',
    'bug_type_dom' => array(
        'Defect' => 'Թերություն',
        'Feature' => 'Հատկանիշ',
    ),
    'case_type_dom' => array(
        'Administration' => 'Administration',
        'Product' => 'Product',
        'User' => 'User',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Ներքին',
        'Forum' => 'Ֆորում',
        'Web' => 'Վեբ',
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
        'Accounts' => 'Հաշիվներ',
        'Activities' => 'Activities',
        'Bugs' => 'Bugs',
        'Calendar' => 'Calendar',
        'Calls' => 'Calls',
        'Campaigns' => 'Campaigns',
        'Cases' => 'Cases',
        'Contacts' => 'Contacts',
        'Currencies' => 'Արտարժույթ',
        'Dashboard' => 'Dashboard',
        'Documents' => 'Documents',
        'Emails' => 'Էլ-փոստեր',
        'Feeds' => 'Լրահոսեր',
        'Forecasts' => 'Կանխատեսումներ',
        'Help' => 'Օգնություն',
        'Home' => 'Home',
        'Leads' => 'Պոտենցիալ կլիենտներ (առաջնորդներ)',
        'Meetings' => 'Meetings',
        'Notes' => 'Notes',
        'Opportunities' => 'Opportunities',
        'Outlook Plugin' => 'Միացնել Outlook',
        'Projects' => 'Projects',
        'Quotes' => 'Quotes',
        'Releases' => 'Releases',
        'RSS' => 'RSS',
        'Studio' => 'Ստուդիա',
        'Upgrade' => 'Թարմացնել',
        'Users' => 'Users',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Պլանավորում',
        'Active' => 'Active',
        'Inactive' => 'Inactive',
        'Complete' => 'Ավարտված',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Վաճառքներ',
        'Mail' => 'Փոստ',
        'Email' => 'Email',
        'Print' => 'Տպել',
        'Web' => 'Web',
        'Radio' => 'Ռադիո',
        'Television' => 'Հեռուստատեսություն',
        'NewsLetter' => 'Տեղեկագիր',
        'Survey' => 'Survey',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Շաբաթական',
        'Monthly' => 'Ամսական',
        'Quarterly' => 'Եռամսյակային',
        'Annually' => 'Տարեկան',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'Հունվար',
        '2' => 'Փետրվար',
        '3' => 'Մարտ',
        '4' => 'Ապրիլ',
        '5' => 'Մայիս',
        '6' => 'Հունիս',
        '7' => 'Հուլիս',
        '8' => 'Օգոստոս',
        '9' => 'Սեպտեմբեր',
        '10' => 'Հոկտեմբեր',
        '11' => 'Նոյեմբեր',
        '12' => 'Դեկտեմբեր',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'Հնվ',
        '2' => 'Փտր․',
        '3' => 'Մրտ',
        '4' => 'Ապր',
        '5' => 'May',
        '6' => 'Հնս',
        '7' => 'Հլս',
        '8' => 'Օգս',
        '9' => 'Սեպ',
        '10' => 'Հկտ',
        '11' => 'Նյմ',
        '12' => 'Դկտ',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Կիրակի',
        '2' => 'Երկուշաբթի',
        '3' => 'Երեքշաբթի',
        '4' => 'Չորեքշաբթի',
        '5' => 'Հինգշաբթի',
        '6' => 'Ուրբաթ',
        '7' => 'Շաբաթ',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Արև',
        '2' => 'Երկ',
        '3' => 'Երք',
        '4' => 'Չրք',
        '5' => 'Հնգ',
        '6' => 'Ուրբ',
        '7' => 'Շբթ',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'am',
        'pm' => 'pm',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'Մինչ կեսօր',
        'PM' => 'Կեսօրից հետո',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Անձնական',
        'group' => 'Խումբ',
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
        'personal' => 'Personal',
        'group' => 'Group',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Personal',
        'group' => 'Group',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Pending',
        'running' => 'Running',
        'failed' => 'Failed',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Completed'
    ],

    'dom_processes_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Pending',
        'running' => 'Running',
        'failed' => 'Failed',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Completed'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'Queueing',
        'processing' => 'Processing',
        'finalizing' => 'Finalizing',
        'completed' => 'Completed',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'Personal',
        'group' => 'Group',
        'system' => 'Համակարգ',
        'system-override' => 'System Override',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Active',
        'Inactive' => 'Inactive',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Multi Word Search',
      'single' => 'Single Word Search',
    ],

    'dom_email_types' => array(
        'out' => 'Ուղարկված է',
        'archived' => 'Արխիվ',
        'draft' => 'Draft',
        'inbound' => 'Inbound',
        'campaign' => 'Campaign',
    ),
    'dom_email_status' => array(
        'archived' => 'Archived',
        'closed' => 'Closed',
        'draft' => 'Սևագրություն',
        'read' => 'Ընթերցված է',
        'replied' => 'Պատասխան է տված',
        'sent' => 'Sent',
        'send_error' => 'Ուղարկման սխալ',
        'unread' => 'Ընթերցված չէ',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Archived',
    ),

    'dom_email_server_type' => array(
        '' => '--None--',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '--None--',
        'createcase' => 'Ստեղծել գործ',
        'bounce' => 'Վերադարձած նամակների մշակում',
    ),
    'dom_email_distribution' => array(
        '' => '--None--',
        'direct' => 'Ուղիղ նշանակում',
        'roundRobin' => 'Ողակում',
        'leastBusy' => 'Առնվազն-զբաղված',
    ),
    'dom_email_errors' => array(
        1 => 'Only select one user when Direct Assigning items.',
        2 => 'You must assign Only Checked Items when Direct Assigning items.',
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
        'sugar' => 'SuiteCRM էլьփոստի կլիենտ',
        'mailto' => 'Արտաքին Էլ-փոստի կլիենտ',
    ),

    'dom_editor_type' => array(
        'none' => 'Direct HTML',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Էլ-փոստի ընդունված ֆորմատ',
        'html' => 'Էլ-փոստ HTML ֆորմատով',
        'plain' => 'Պարզ տեքստով էլ-նամակ',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Մեկնարկման ժամանակը անցել է, չի կատարվել',
        'ready' => 'Պատրաստ է',
        'in progress' => 'In Progress',
        'failed' => 'Ձախողվել է',
        'completed' => 'Completed',
        'no curl' => 'Չի թողարկվել․ cURL անհասանելի է',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Inactive',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Րոպե',
        'hour' => 'Hours',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Marketing',
        'Knowledege Base' => 'Գիտելիքների բազա',
        'Sales' => 'Sales',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Archived',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'Marketing Collateral',
        'Product Brochures' => 'Product Brochures',
        'FAQ' => 'FAQ',
    ),

    'document_status_dom' => array(
        'Active' => 'Active',
        'Draft' => 'Draft',
        'FAQ' => 'FAQ',
        'Expired' => 'Expired',
        'Under Review' => 'Under Review',
        'Pending' => 'Pending',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Փոստի միավորում',
        'eula' => 'EULA',
        'nda' => 'NDA',
        'license' => 'Լիցենզավորման համաձայնագիր',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Ընդունել',
        'decline' => 'Մերժել',
        'tentative' => 'Փորձնական',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Accepted',
        'decline' => 'Մերժված է',
        'tentative' => 'Tentative',
        'none' => 'Ոչ ոք',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'None',
        'Daily' => 'Օրական',
        'Weekly' => 'Weekly',
        'Monthly' => 'Monthly',
        'Yearly' => 'Տարեկան',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'օր',
        'Weekly' => 'շաբաթ',
        'Monthly' => 'ամիս',
        'Yearly' => 'տարի',
    ),

    'duration_dom' => array(
        '' => 'None',
        '900' => '15 րոպե',
        '1800' => '30 րոպե',
        '2700' => '45 րոպե',
        '3600' => '1 ժամ',
        '5400' => '1,5 ժամ',
        '7200' => '2 ժամ',
        '10800' => '3 ժամ',
        '21600' => '6 ժամ',
        '86400' => '1 օր',
        '172800' => '2 օր',
        '259200' => '3 օր',
        '604800' => '1 շաբաթ',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Լռելյայն ',
        'seed' => 'Նախնական',
        'exempt_domain' => 'Բացառություն - Դոմենով',
        'exempt_address' => 'Արգելափակում - էլ-փոստի հասցեով',
        'exempt' => 'Բացառման ցուցակ - ըստ ID',
        'test' => 'Տեսթ',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Active',
        'draft' => 'Draft',
        'scheduled' => 'Scheduled',
        'pending_send' => 'Pending Send',
        'aborted' => 'Aborted',
        'sending' => 'Sending',
        'sent' => 'Sent',
        'paused' => 'Paused',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Prevent sending to duplicate records and email addresses',
        'record' => 'Prevent sending to duplicate records',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'Not Started',
        'in_progress' => 'In Progress',
        'finished' => 'Finished',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legacy',
        'marketing' => 'Marketing',
        'survey' => 'Survey',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'Վերադարձած հաղորդագրություններ, Այլ',
        'invalid email' => 'Վերադարձած հաղորդագրություններ, սխալ էլ-փոստի հասցե',
        'link' => 'Հղմանը սեղմելու քանակը',
        'viewed' => 'Դիտված հաղորդագրություն',
        'removed' => 'Չգրել',
        'lead' => 'Ստեղծված առաջատար կլիենտներ',
        'contact' => 'Կոնտակտները ստեղծված են',
        'blocked' => 'Արգելափակված ուղղություններ',
        'Survey' => 'Survey answered',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Contacts',
        'Users' => 'Users',
        'Prospects' => 'Targets',
        'Leads' => 'Պոտենցիալ կլիենտներ (առաջնորդներ)',
        'Accounts' => 'Հաշիվներ',
    ),
    'merge_operators_dom' => array(
        'like' => 'Պարունակում է',
        'exact' => 'Ճշգրիտ',
        'start' => 'Սկսվում է',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Yes',
        'false' => 'No',
        'required' => 'Պարտադիր',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Անաշխատունակ',
        1 => 'Միացված է',
        2 => 'Որոնում',
        3 => 'Default selected filter',
        4 => 'Only filter',
    ),

    'projects_priority_options' => array(
        'high' => 'High',
        'medium' => 'Medium',
        'low' => 'Low',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Not Started',
        'inprogress' => 'In Progress',
        'completed' => 'Completed',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Բացել լեգենդը',
        'collapselegend' => 'Հեռացնել լեգենդը',
        'clickfordrilldown' => 'Սեղմեք մանրամասները դիտելու համար',
        'detailview' => 'Մանրամասնություններ․․․',
        'piechart' => 'Շրջանաձև գրաֆիկ',
        'groupchart' => 'Խնբված գրաֆիկ',
        'stackedchart' => 'Ներդրված գրաֆիկ',
        'barchart' => 'Սյունաձև գրաֆիկ',
        'horizontalbarchart' => 'Հորիզոնտալ սյունաձև գրաֆիկ',
        'linechart' => 'Գծային գրաֆիկ',
        'noData' => 'Տվյալները բացակայում են',
        'print' => 'Print',
        'pieWedgeName' => 'սեկցիաներ',
    ),
    'release_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Inactive',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Մեկ չակերտով (&#39;)',
        '"' => 'Կրկնակի չակերտով (&#34;)',
        '' => 'None',
        'other' => 'Այլ.',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '։',
        ':' => '․',
        '|' => '|',
        'other' => 'Other:',
    ),
    'link_target_dom' => array(
        '_blank' => 'Նոր պատուհան',
        '_self' => 'Միևնույն պատուհանը',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Ինքնաթարմացում չանել',
        '30' => 'Ամեն 30 վայրկյան',
        '60' => 'Ամեն րոպե',
        '180' => '3 րոպեն մեկ',
        '300' => '5 րոպեն մեկ',
        '600' => '10 րոպեն մեկ',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Երբեք',
        '30' => 'Every 30 seconds',
        '60' => 'Every 1 minute',
        '180' => 'Every 3 minutes',
        '300' => 'Every 5 minutes',
        '600' => 'Every 10 minutes',
    ),
    'date_range_search_dom' => array(
        '=' => 'Հավասար է',
        'not_equal' => 'Հավասար չէ',
        'greater_than' => 'Հետո',
        'less_than' => 'Նախքան',
        'last_7_days' => 'Վերջին 7 օրը',
        'next_7_days' => 'Հաջորդ 7 օրը',
        'last_30_days' => 'Վերջին 30 օրը',
        'next_30_days' => 'Հաջորդ 30 օրը',
        'last_month' => 'Անցյալ ամիս',
        'this_month' => 'Այս ամիս',
        'next_month' => 'Հաջորդ ամիս',
        'last_year' => 'Անցյալ տարի',
        'this_year' => 'Այս տարի',
        'next_year' => 'Հաջորդ տարի',
        'between' => 'Միջև',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Equals',
        'not_equal' => 'Հավասար չէ',
        'greater_than' => 'Ավելի քան',
        'greater_than_equals' => 'Ավել է կամ հավասար',
        'less_than' => 'Պակաս քան',
        'less_than_equals' => 'Պակաս է կամ հավասար',
        'between' => 'Is Between',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Պատճենել',
        'move' => 'Շարժել',
        'donothing' => 'Թողնել անփոփոխ',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Results',
    'ERR_SEARCH_INVALID_QUERY' => 'An error has occurred while performing the search. Your query syntax might not be valid.',
    'ERR_SEARCH_NO_RESULTS' => 'No results matching your search criteria. Try broadening your search.',
    'LBL_SEARCH_PERFORMED_IN' => 'Search performed in',
    'LBL_EMAIL_CODE' => 'Email Code:',
    'LBL_SEND' => 'Ուղարկել',
    'LBL_SEND_BUTTON_TITLE' => 'Send',
    'LBL_LOGOUT' => 'Ելք',
    'LBL_LOGOUT_SUCCESS' => 'Logout Success',
    'LBL_LOGGED_OUT_MESSAGE' => 'You have been logged out',
    'LBL_LOGIN_AGAIN' => 'To login again ',
    'LBL_TOUR_NEXT' => 'Հաջորդ',
    'LBL_TOUR_SKIP' => 'Բաց թողնել',
    'LBL_TOUR_BACK' => 'Վերադարձ',
    'LBL_TOUR_TAKE_TOUR' => 'Սկսեք ծանոթանալ համակարգին',
    'LBL_MOREDETAIL' => 'Մանրամասնություններ', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Խմբագրել', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'View', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Filter', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Ավելացնել', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Add Email Address', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Թաքցնել/Ցուցադրել', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Ջնջել', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Մաքրել', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'vCard', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Remove', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Remove Email Address', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Opt Out',
    'LBL_ID_FF_INVALID' => 'Make Invalid',
    'LBL_ADD' => 'Add', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Կազմակերպության լոգոն', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Միակցիչներ',
    'LBL_CLOSEINLINE' => 'Close',
    'LBL_VIEWINLINE' => 'View',
    'LBL_INFOINLINE' => 'Տեղեկատվություն',
    'LBL_PRINT' => 'Print',
    'LBL_HELP' => 'Help',
    'LBL_ID_FF_SELECT' => 'Ընտրել',
    'DEFAULT' => 'Հիմնական',
    'LBL_SORT' => 'Սորտավորում',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Միացնե՞լ SMTP over SSL or TLS։',
    'LBL_NO_ACTION' => 'There is no action by that name: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Հասանելի գործողություններ չկան:',
    'LBL_NO_DATA' => 'Տվյալները բացակայում են',

    'LBL_ROUTING_FLAGGED' => 'դրոշակով նշել',
    'LBL_ROUTING_TO' => 'դեպի',
    'LBL_ROUTING_TO_ADDRESS' => 'հասցեին',
    'LBL_ROUTING_WITH_TEMPLATE' => 'ձևանմուշի հետ',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Հասցեների և Հեռախոսահամարների տվյալներով դաշտերի այս գրառումը այժմ պարունակում է արժեքներ։ Վերագրանցել այդ արժեքները, ինչպես նաև հետևյալ գրասենյակի հեռախոսահամարը և հասցեն հաշվից, որ դուք ընտրել եք՝ սեղմեք "Լավ է"։ Ներկայիս արժեքները պահպանելու համար, սեղմեք "Չեղարկել"։',
    'LBL_DROP_HERE' => '[Գցել այստեղ]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Տեղադրել Gmail&#153; լռելյայն',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Name',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Ելքային փոստի սերվերի հատկությունները',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'SMTP Գաղտնաբառ',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP Պորտ',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'SMTP սերվեր',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP Օգտանուն',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Default',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Ուշադրություն․ Ելքային փոստի հաշվի օգտանունը և գաղտնաբառը բացակայում է։',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Please set an External OAuth Connection.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Warning: A password has not been set.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Warning: Missing credentials',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Կազմաձևել էլ-փոստի փոստային հաշիվները, մուտքային էլ-նամակերը դիտելու համար:',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Տրամադրել SMTP փոստի սերվերի տվյալները, օգտագործելու փոստային հաշվի ելքային նամակը ուղարկելու համար։',
    'ERR_TIMEOUT' => "Forced failure on timeout",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Պատրաստ է',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Clear',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Ում․ ',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Կրկնօրինակ․',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Չերևացող կրկնօրինակ․',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'Ում/Պատճեն/Թաքնված պատճեն',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'Email Address',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Filter',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Name',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Հասցեները չեն հայտնաբերվել',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Պահպանել և ավելացնել հասցեագրքի մեջ',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Ընտրել էլ-փոստի ստուգողներին',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Հասցեագիրք',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Ուշադրությո՛ւն։ Այն ելքային հաշիվը, որը փորձում եք ջնջել, կապված է գոյություն ունեցող մուտքային հաշվի հետ: Համոզվա՞ծ եք, որ ցանկանում եք շարունակել։',
    'LBL_EMAIL_ADDRESSES' => 'Email Addresses',
    'LBL_EMAIL' => 'Email',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'Email Address',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'You have confirmed that your email address has been opted in: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Unable to confirm email address',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Ներմուծում SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Նշանակում',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Կցորդ',
    'LBL_EMAIL_ATTACHMENT' => 'Attach',
    'LBL_EMAIL_ATTACHMENTS' => 'Լոկալ համակարգից',
    'LBL_EMAIL_ATTACHMENTS2' => 'SuiteCRM-ի փաստաթղթեր',
    'LBL_EMAIL_ATTACHMENTS3' => 'Ձևանմուշին կցված ֆայլեր',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Ֆայլ',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Document',
    'LBL_EMAIL_BCC' => 'Չերևացող կրկնօրինակ',
    'LBL_EMAIL_CANCEL' => 'Չեղարկել',
    'LBL_EMAIL_CC' => 'Կրկնօրինակ',
    'LBL_EMAIL_CHARSET' => 'Նիշերի հավաքածու',
    'LBL_EMAIL_CHECK' => 'Ստուգել էլ-փոստը',
    'LBL_EMAIL_CHECKING_NEW' => 'Նոր էլ-փոստի ստուգում',
    'LBL_EMAIL_CHECKING_DESC' => 'Խնդրում ենք սպասել․․․ <br><br>Եթե այս փոստային հաշվի առաջին ստուգումն է, դա կարող է տևել որոշ ժամանակ:',
    'LBL_EMAIL_CLOSE' => 'Close',
    'LBL_EMAIL_COFFEE_BREAK' => 'Նոր էլ-փոստի ստուգում։ <br><br>Մեծ ծավալ ունեցող փոստարկղերի ստուգումը կարող է զբաղեցնել զգալի ժամանակ։ Խնդրում ենք սպասել։',

    'LBL_EMAIL_COMPOSE' => 'Email',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Խնդրում ենք մուտք գործել ստացող(ներ), այս նամակի համար:',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Այս նամակը դատարկ է։ Ուղարկե՞լ ամեն դեպքում։',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Այս նամակի վերնագիրը նշված չէ: Ուղարկե՞լ ամեն դեպքում։',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(նյութ չկա)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Խնդրում ենք մուտքագրել ճիշտ էլ-փոստի հասցե՝ Ում, Պատճեն և Գաղտնի պատճեն դաշտերում',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Մերժել այս էլ-նամակը',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Համոզված եք, որ ցանկանում եք ջնջել այս ստորագրությունը:',

    'LBL_EMAIL_SENT_SUCCESS' => 'Email sent',

    'LBL_EMAIL_CREATE_NEW' => '--Ստեղծել պահպանածի վրա--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Բազմաթիվ',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Դատարկ է',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Առաքիչի կողմից ուղարկվածի ամսաթիվը',
    'LBL_EMAIL_DATE_TODAY' => 'Այսօր',
    'LBL_EMAIL_DELETE' => 'Delete',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Հեռացնե՞լ ընտրված հաղորդագրությունները։',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Էլ-նամակը հաջողությամբ հեռացվեց։',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Հաղորդագրությունը հեռացվում է',
    'LBL_EMAIL_DETAILS' => 'Մանրամասներ',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Կոնտակտների հետ աշխատելիս կօգտագործվի միայն հիմնական հասցեն:',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Դատարկել աղբամանը',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Ելքային նամակների սերվերի հեռացում',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Փոստային քեշի մաքրում',
    'LBL_EMAIL_EMPTY_MSG' => 'No emails to display.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'No email addresses to display.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Թղթապանակի անվանումը պետք է լինի եզակի և ոչ դատարկ։ Խնդրում ենք կրկին փորձեք։',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Անհնար է ջնջել թղթապանակը. Այս թղթապանակների յուրաքանչյուրը ունեն նամակներ կամ  փոստարկղ կապված դրանց հետ:',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Չի կարող որոշել նախատեսվող թղթապանակը համատեքստից: Փորձել կրկին։',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Խնդրում ենք ստուգել Ձեր կարգավորումները։',
    'LBL_EMAIL_ERROR_DESC' => 'Հայտնաբերվել են սխալներ.',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'Դուք չունեք այս դաշտ մուտք գործելու թույլտվություն: Կապվեք ձեր կայքի ադմինիստրատորին մուտքի իրավունք ստանալու համար:',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'SuiteCRM պանակների անվանումները պետք է լինեն եզակի։',
    'LBL_EMAIL_ERROR_EMPTY' => 'Խնդրվում է գրանցել որոնման որևէ չափանիշ։',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Սխալ է տեղի ունեցել',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Հաղորդագրությունը հեռացվել է սերվերից',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Հաղորդագրությունը կամ հեռացված է սերվերից կամ տեղափոխված է այլ թղթապանակ',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Հնարավոր չէ միանալ փոստային սերվերին։ Կապվեք ադմինիստրատորի հետ խնդիրը հեռացնելու համար։',
    'LBL_EMAIL_ERROR_MOVE' => 'Էլ-փոստի տեղափոխումը սերվերների և / կամ փոստի հաշիվների միջև չի ապահովվում այս պահին:',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Տեղափոխման սխալ',
    'LBL_EMAIL_ERROR_NAME' => 'Պարտադիր պետք է մուտքագրել անունը։',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Պահանջվում է գրանցել էլ-փոստի հասցեն գործող ֆորմատով։',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Խնդրում ենք տրամադրել ֆայլ։',
    'LBL_EMAIL_ERROR_SERVER' => 'Պահանջվում է փոստային սերվերի հասցեն։',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Փոստի հաշիվը հնարավոր է չի պահպանվել։',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Սխալ է տեղի ունեցել, հաղորդակցվելիս փոստի սերվերի հետ։',
    'LBL_EMAIL_ERROR_USER' => 'Պարտադիր պետք է մուտքագրել մուտքանունը։',
    'LBL_EMAIL_ERROR_PORT' => 'Պահանջվում է փոստային սերվերի պորտը։',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'Հարկավոր է նշել փոստային սերվերի հաղորդակարգը։',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Դուք պետք է նշեք պահանջվող պանակը:',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Դուք պետք է նշեք "Աղբարկղ" պանակը։',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Այս ինֆորմացիան հասանելի չէ',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Ելքային փոստի սերվերը նշված չէ։',
    'LBL_EMAIL_ERROR_SENDING' => 'Error Sending Email. Please contact your administrator for assistance.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Պանակներ',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Add',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Ավելացնել նոր պանակ',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Անվանափոխել պանակը',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Պահպանել',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Ավելացնել այս պանակը',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Այս պանակը հնարավոր չէ փոխել',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Համոզված եք, որ ցանկանում եք հեռացնել այս պանակը:\nԱյս պրոցեսը չի կարող չեղարկվել: \nՊանակի հեռացումը կբերի իր մեջ բոլոր պարունակող պանակների հեռացմանը։',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Նոր պանակի անվանումը',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Խնդրում ենք ընտրել պանակը այս գործողությունը կատարելուց առաջ։',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Պանակների կառավարում',

    'LBL_EMAIL_FORWARD' => 'Փոխանցել',
    'LBL_EMAIL_DELIMITER' => '
Text for Translation
::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Ներբեռնվել է [[count]] [[total]] նամակներից',
    'LBL_EMAIL_FROM' => 'Ումից',
    'LBL_EMAIL_GROUP' => 'խումբ',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Group',
    'LBL_EMAIL_HOME_FOLDER' => 'Home',
    'LBL_EMAIL_IE_DELETE' => 'Հեռացվում է փոստի հաշիվը',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Հեռացվում է ստորագրությունը',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Համոզվա՞ծ եք, որ ցանկանում եք հեռացնել այս փոստի հաշիվը:',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Հեռացումը հաջողվել է։',
    'LBL_EMAIL_IE_SAVE' => 'Փոստի հաշվի ինֆորմացիայի պահպանում',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Էլ-փոստի ներմուծում',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Import into SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Ներմուծման կարգավորումներ',
    'LBL_EMAIL_INVALID' => 'Invalid',
    'LBL_EMAIL_LOADING' => 'Բեռնում ․․․․․',
    'LBL_EMAIL_MARK' => 'Նշում',
    'LBL_EMAIL_MARK_FLAGGED' => 'որպես կարևոր',
    'LBL_EMAIL_MARK_READ' => 'որպես ընթերցված',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'որպես հերթական',
    'LBL_EMAIL_MARK_UNREAD' => 'որպես չկարդացված',
    'LBL_EMAIL_ASSIGN_TO' => 'Պատասխանատու',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Ստեղծել պանակ',
    'LBL_EMAIL_MENU_COMPOSE' => 'Կազմել',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Հեռացնել պանակը',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Դատարկել աղբամանը',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Սինքրոնացում',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Փոստային քեշի մաքրում',
    'LBL_EMAIL_MENU_REMOVE' => 'Remove',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Rename Folder',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Անվանափոխել պանակը',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Խնդրում ենք կատարել ընտրություն այս գործողությունը կատարելուց առաջ։',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Ստեղծել թղթապանակ (հեռավոր կամ SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Հեռացնել պանակը (հեռավոր կամ SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Դատարկել բոլոր աղբարկղի պանակները Ձեր փոստի հաշիվների համար',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Նշել տվյալ նամակ(ներ), որպես ընթերցված',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Հանել դրոշակավոր նշումը տվյալ նամակներից',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Վերանվանել պանակը (հեռացված կամ SuiteCRM-ի մեջ)',

    'LBL_EMAIL_MESSAGES' => 'Հաղորդագրություններ',

    'LBL_EMAIL_ML_NAME' => 'Ցուցակի անվանումը',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Ընտրված հասցեների ցուցակ',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Հասանելի հասցեների ցուցակ',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-Click</b>բազմաթիվ ընտրության դեպքում<br />(Mac օգտվողները օգտագործում են <b>CMD-Click</b>)',

    'LBL_EMAIL_NO' => 'No',
    'LBL_EMAIL_NOT_SENT' => 'Համակարգը ի վիճակի չէ մշակել Ձեր հարցումը: Խնդրում ենք կապնվել համակարգի ադմինիստրատորի հետ:',

    'LBL_EMAIL_OK' => 'OK',
    'LBL_EMAIL_ONE_MOMENT' => 'Մեկ րոպե խնդրում եմ...',
    'LBL_EMAIL_OPEN_ALL' => 'Բացել բազմաթիվ հաղորդագրություններ',
    'LBL_EMAIL_OPTIONS' => 'Պարամետրեր',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Արագ կազմել',
    'LBL_EMAIL_OPT_OUT' => 'Opted Out',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Չգրել/Սխալ հասցե',
    'LBL_EMAIL_PERFORMING_TASK' => 'Առաջադրանքի կատարում',
    'LBL_EMAIL_PRIMARY' => 'Հիմնական',
    'LBL_EMAIL_PRINT' => 'Print',

    'LBL_EMAIL_QC_BUGS' => 'Bug',
    'LBL_EMAIL_QC_CASES' => 'Case',
    'LBL_EMAIL_QC_LEADS' => 'Lead',
    'LBL_EMAIL_QC_CONTACTS' => 'Contact',
    'LBL_EMAIL_QC_TASKS' => 'Task',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Opportunity',
    'LBL_EMAIL_QUICK_CREATE' => 'Արագ ստեղծել',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Թղթապանակների վերականգնում',
    'LBL_EMAIL_RELATE_TO' => 'Կապել',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Կապերի դիտում',
    'LBL_EMAIL_RECORD' => 'Էլ-փոստի գրառումներ',
    'LBL_EMAIL_REMOVE' => 'Remove',
    'LBL_EMAIL_REPLY' => 'Պատասխանել',
    'LBL_EMAIL_REPLY_ALL' => 'Պատասխանել բոլորին',
    'LBL_EMAIL_REPLY_TO' => 'Պատասխան դեպի',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Առբերել հաղորդագրությունը',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Առբերել էլ-փոստի գրառումները',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Խնդրում ենք ընտրել միայն մեկ էլ-փոստի ռեկորդ գրառում',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Վերադառնա՞լ նախկին մոդուինլ։',
    'LBL_EMAIL_REVERT' => 'Վերադարձնել',
    'LBL_EMAIL_RELATE_EMAIL' => 'Կապել էլ. նամակին',

    'LBL_EMAIL_RULES_TITLE' => 'Կանոնների կառավարում',

    'LBL_EMAIL_SAVE' => 'Save',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Պահպանել և Պատասխանել',
    'LBL_EMAIL_SAVE_DRAFT' => 'Պահպանել սևագրությունը',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Ամսաթվից',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Ամսաթվից մինչև',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Ըստ Ձեր որոնման չափանիշների համապատասխան արդյունք չի գտնվել:',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Որոնման արդնուքներ',

    'LBL_EMAIL_SELECT' => 'Select',

    'LBL_EMAIL_SEND' => 'Send',
    'LBL_EMAIL_SENDING_EMAIL' => 'Էլ-փոստի ուղարկում',

    'LBL_EMAIL_SETTINGS' => 'Կարգավորումներ',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Email Settings',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Փոստի հաշիվներ',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Մաքրել ձևը',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Ստուգել փոստը',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Ուղարկողի հասցեն',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Էլ-փոստի հասցե թեստի ծանուցումների համար',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Ուղարկողի անունը',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Պատասխանել հասցեին',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Էլ․փոստի բոլոր հաշիվների սինքրոնացում',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Նամակը ուղարկվել է նշված էլ-փոստի հասցեին, օգտագործելով տրամադրվող ելքային փոստի կարգավորումներ։ Խնդրում ենք, ստուգել, նամակը ստացելեն թե ոչ։',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'See full SMTP Log',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Կատարե՞լ ամբողջ սինքրոնացումը։nԱյն կարող է տևել մի քանի րոպե։',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Սեղմեք Shift ստեղնը կամ Ctrl ստեղնը մի քանի պանակ ընտրելու համար։',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Գլխավոր',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Ստեղծել խմբերի թղթապանակներ',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Խմբագրել խմբի թղթապանակը',

    'LBL_EMAIL_SETTINGS_NAME' => 'Փոստային հաշվի անվանումը',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Ընտրեք մուտքային նամակների քանակը, ցուցադրվող էջում։ Այս կարգաբերումները օգտագործելու համար, հնարավոր է անհրաժեշտ լինի թարմացնել էջը։',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Առբերել փոստի հաշիվը',
    'LBL_EMAIL_SETTINGS_SAVED' => 'The settings have been saved.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Ուղարկել միայն պարզ տեքստով նամակ',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Էլ-նամակների քանակը էջի վրա',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Տեսքի կարգավորումներ',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Նախապատվություններ',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Օգտագործողների ազատ թղթապանակներ',
    'LBL_EMAIL_ERROR_PREPEND' => 'An email error occurred:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'Ելքային փոստի սերվերի պարամետրերը, որոնք օգտագործվում են փոստի հաշվի համար, չեն աշխատում: Ստուգեք պարամետրերը կամ ընտրեք այլ ելքային փոստի սերվեր:',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Ելքային նամակների սերվերը կարգավորված չէ էլ-փոստը ուղարկելու համար։ Խնդրում ենք կարգավորեք ելքային փոստի սերվեր կամ ընտրեք այլ ելքային փոստի սերվեր, նշված Կարգավորումներ>> էլ-փոստի հաշիվի մեջ:',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Default Signature',
    'LBL_EMAIL_SIGNATURES' => 'Ստորագրություններ',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo Փոստ',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Other',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Հեռացված թղթապանակներ ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[ SuiteCRM Պանակներ ]',
    'LBL_EMAIL_SUBJECT' => 'Թեմա',
    'LBL_EMAIL_SUCCESS' => 'Հաջողված է',
    'LBL_EMAIL_SUITE_FOLDER' => 'SuiteCRM Պանակ',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Էլ-նամակի ձևանմուշը դատարկ է',
    'LBL_EMAIL_TEMPLATES' => 'Ձևանմուշներ',
    'LBL_EMAIL_TO' => 'Ում',
    'LBL_EMAIL_VIEW' => 'View',
    'LBL_EMAIL_VIEW_HEADERS' => 'Ցուցադրման վերնագրեր',
    'LBL_EMAIL_VIEW_RAW' => 'Ցուցադրել չմշակված էլ-նամակի տեքստը',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Այս հատկությունը չի աջակցվում, երբ օգտագործվում է POP3:',
    'LBL_DEFAULT_LINK_TEXT' => 'Լռելյայն հղման տեքստ․',
    'LBL_EMAIL_YES' => 'Yes',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Փորձնական էլեկտրոնային նամակի ուղարկում',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Թեստային էլ-նամակը ուղարկված է',
    'LBL_EMAIL_MESSAGE_NO' => 'Ուղերձ՝',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Ներմուծումը բարեհաջող կատարվել է',
    'LBL_EMAIL_IMPORT_FAIL' => 'Ներմուծումը ձախողվեց, որովհետև հաղորդագրությունը կամ արդեն ներմուծված է եղել կամ ջնջվել է սերվերից',

    'LBL_LINK_NONE' => 'None',
    'LBL_LINK_ALL' => 'Բոլորը',
    'LBL_LINK_RECORDS' => 'Գրառումներ',
    'LBL_LINK_SELECT' => 'Select',
    'LBL_LINK_ACTIONS' => 'ACTIONS',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Հաստատել',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Ցանկանո՞ւմ եք փակել այս #մոդուլը#:',
    'LBL_INVALID_FILE_EXTENSION' => 'Ֆայլի սխալ ընդլայնում',

    'ERR_AJAX_LOAD' => 'Սխալ է տեղի ունեցել․',
    'ERR_AJAX_LOAD_FAILURE' => 'Տեղի է ունեցել սխալ Ձեր հարցումը մշակելու ընթացքում, խնդրում ենք կրկին փորձել ավելի ուշ:',
    'ERR_AJAX_LOAD_FOOTER' => 'Երբ տեղի է ունենում տվյալ սխալը, տեղեկացրեք համակարգի ադմինիստրատորին այն մասին, որ ընթացիկ մոդուլի համար պետք է անջատել Ajax-տեխնոլոգիան։',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'Տասնորդական բաժանարարի համար չի կարող օգտագործվել նույն գրանշանը, ինչ հազարավոր բաժանարարի դեպքում։\\n\\n Խնդրում ենք փոխել արժեքները:',
    'ERR_DELETE_RECORD' => 'Կոնտակտը հեռացնելու համար դուք պետք է նշեք գրառման համարը:',
    'ERR_EXPORT_DISABLED' => 'Արտահանումը անջատված է:',
    'ERR_EXPORT_TYPE' => 'Սխալ արտահանման ժամանակ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'Սխալ էլ-փոստի հասցե.',
    'ERR_INVALID_FILE_REFERENCE' => 'Անվավեր ֆայլի հղում',
    'ERR_NO_HEADER_ID' => 'Այս հատկությունը հասանելի չէ այս թեմայով:',
    'ERR_NOT_ADMIN' => 'Չթույլատրված հասանելիություն դեպի կառավարման վահանակ։',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'You are not authorized to view this page. Please contact your system administrator.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'You are not authorized to view this page. Redirecting to Home Page...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Պարտադիր դաշտը բաց է թողած․',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Անվավեր պարտադիր դաշտ․',
    'ERR_INVALID_VALUE' => 'Սխալ արժեք․',
    'ERR_NO_SUCH_FILE' => 'Ֆայլը գոյություն չունի համակարգում',
    'ERR_NO_SINGLE_QUOTE' => 'Հնարավոր չէ օգտագործել մեկ չակերտ ',
    'ERR_NOTHING_SELECTED' => 'Խնդրում ենք կատարել ընտրություն, շարունակելուց առաջ:',
    'ERR_SELF_REPORTING' => 'Օգտվողը չի կարող հաշվետու լինել ինքն իր առջև:',
    'ERR_SQS_NO_MATCH_FIELD' => 'Չի համապատասխանում դաշտին․ ',
    'ERR_SQS_NO_MATCH' => 'Ընտրված չէ',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Նշեք, որ "բանալին" ցուցանիշն է displayParams ատրիբուտի, մետատվյալների սահմանման համար',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Սխալ․ Պորտալի անվանումը արդեն նշանակվել է այլ օգտվողի։',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Դաշտի արժեքը ճշգրիտ չէ',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Արտաքին հաշիվը պահպանելիս սխալ է տեղի ունեցել։',
    'ERR_NO_DB' => 'Could not connect to the database. Please refer to suitecrm.log for details (0).',
    'ERR_DB_FAIL' => 'Database failure. Please refer to suitecrm.log for details.',
    'ERR_DB_VERSION' => 'SuiteCRM {0} Files May Only Be Used With A SuiteCRM {1} Database.',

    'LBL_ACCOUNT' => 'Account',
    'LBL_ACCOUNTS' => 'Հաշիվներ',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activities',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Դիտել ամփոփումը',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'View Summary',
    'LBL_ADD_BUTTON' => 'Add',
    'LBL_ADD_DOCUMENT' => 'Ավելացնել փաստաթուղթ',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Ավելացնել թիրախների ցուցակին',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Ավելացնել կոնտակտները թիրախային ցուցակ',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Սեղմեք փակելու համար',
    'LBL_ADDITIONAL_DETAILS' => 'Լրացուցիչ մանրամասնություններ',
    'LBL_ADMIN' => 'Ադմինավորում',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Պահոց',
    'LBL_ASSIGNED_TO_USER' => 'Պատասխանատու',
    'LBL_ASSIGNED_TO' => 'Assigned to:',
    'LBL_BACK' => 'Back',
    'LBL_BILLING_ADDRESS' => 'Վճարման հասցե',
    'LBL_QUICK_CREATE' => 'Ստեղծել',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Բաց կոդով CRM',
    'LBL_BUGS' => 'Bugs',
    'LBL_BY' => 'համար',
    'LBL_CALLS' => 'Calls',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Ուղարկել հերթով արշավի Էլ․նամակները',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Ուղարկել',
    'LBL_CASE' => 'Case',
    'LBL_CASES' => 'Cases',
    'LBL_CHANGE_PASSWORD' => 'Փոխել Գաղտնաբառը',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Charts',
    'LBL_QUICK_CHARTS' => 'Quick Charts',
    'LBL_QUICK_HISTORY' => 'Timeline',
    'LBL_CHECKALL' => 'Ընտրել բոլորը',
    'LBL_CITY' => 'City',
    'LBL_CLEAR_BUTTON_LABEL' => 'Clear',
    'LBL_CLEAR_BUTTON_TITLE' => 'Clear',
    'LBL_CLEARALL' => 'Մաքրել ամբողջը',
    'LBL_CLOSE_BUTTON_TITLE' => 'Close',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Փակել և ստեղծել նորը',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Close and Create New',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Open Items',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Ստեղծել էլ-նամակ',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Compose Email',
    'LBL_SEARCH_DROPDOWN_YES' => 'Yes',
    'LBL_SEARCH_DROPDOWN_NO' => 'No',
    'LBL_CONTACT_LIST' => 'Կոնտակտների ցուցակ',
    'LBL_CONTACT' => 'Contact',
    'LBL_CONTACTS' => 'Contacts',
    'LBL_CONTRACT' => 'Contract',
    'LBL_CONTRACTS' => 'Contracts',
    'LBL_COUNTRY' => 'Country:',
    'LBL_CREATE_BUTTON_LABEL' => 'Ստեղծել',
    'LBL_CREATED_BY_USER' => 'Created by User',
    'LBL_CREATED_BY' => 'Created By',
    'LBL_CREATED_USER' => 'Created by User',
    'LBL_CREATED' => 'Ստեղծված է․',
    'LBL_CURRENT_USER_FILTER' => 'My Items',
    'LBL_CURRENCY' => 'Currency:',
    'LBL_DOCUMENTS' => 'Documents',
    'LBL_DATE_ENTERED' => 'Date Created:',
    'LBL_DATE_MODIFIED' => 'Date Modified:',
    'LBL_EDIT_BUTTON' => 'Edit',
    'LBL_DUPLICATE_BUTTON' => 'Duplicate',
    'LBL_DELETE_BUTTON' => 'Delete',
    'LBL_DELETE' => 'Delete',
    'LBL_DELETED' => 'Deleted',
    'LBL_LIMIT' => 'Limit: ',
    'LBL_DIRECT_REPORTS' => 'Հաշվետվություններ',
    'LBL_DONE_BUTTON_LABEL' => 'Done',
    'LBL_DONE_BUTTON_TITLE' => 'Done',
    'LBL_FAVORITES' => 'Ընտրվածները',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'Խնդրում ենք ընտրել vCard ֆայլը',
    'LBL_EMPTY_REQUIRED_VCARD' => 'vCard չունի այն դաշտերը, որոնք պարտադիր են տվյալ մոդուլի համար։ Մանրամասներին տեղեկանալու համար խնդրում ենք օգտվել sitecore.log ֆայլից։',
    'LBL_VCARD_ERROR_FILESIZE' => 'Վերբեռնված ֆայլը գերազանցում է 30000 բայթ չափը, որը նշված է HTML ֆորմատով:',
    'LBL_VCARD_ERROR_DEFAULT' => 'vCard ֆայլի վերբեռնման ժամանակ սխալ է տեղի ունեցել։ Մանրամասների համար տեղեկանալ suitecrm.log ֆայլից։',
    'LBL_IMPORT_VCARD' => 'Ներմուծել vCard',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Ներմուծել vCard',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Import vCard',
    'LBL_VIEW_BUTTON' => 'View',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Ուղարկել որպես PDF ֆայլ',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'Email as PDF',
    'LBL_EMAILS' => 'Էլ-փոստեր',
    'LBL_EMPLOYEES' => 'Employees',
    'LBL_ENTER_DATE' => 'Մուտքագրել ամսաթիվը',
    'LBL_EXPORT' => 'Արտահանել',
    'LBL_FAVORITES_FILTER' => 'My Favorites',
    'LBL_GO_BUTTON_LABEL' => 'Գնալ',
    'LBL_HIDE' => 'Թաքցնել',
    'LBL_HISTORY' => 'History',
    'LBL_NEW' => 'New',
    'LBL_ID' => 'ID',
    'LBL_IMPORT' => 'Ներմուծում',
    'LBL_IMPORT_STARTED' => 'Ներմուծումը սկսված է․ ',
    'LBL_LAST_VIEWED' => 'Վերջին դիտումները',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Պոտենցիալ կլիենտներ (առաջնորդներ)',
    'LBL_LESS' => 'պակաս է',
    'LBL_CAMPAIGN' => 'Campaign:',
    'LBL_CAMPAIGNS' => 'Campaigns',
    'LBL_CAMPAIGNLOG' => 'Մարքեթ․ արշավի գրանցամատյան',
    'LBL_CAMPAIGN_CONTACT' => 'Campaigns',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'None',
    'LBL_CAMPAIGN_CHARTS' => 'Campaign Charts',
    'LBL_EMAIL_MARKETING_CHARTS' => 'Email Marketing Charts',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Message Queue',
    'LBL_CAMPAIGN_SEND_STATUS' => 'Campaign Send Status',
    'LBL_CAMPAIGN_SEND_ERROR_THRESHOLD_EXCEEDED' => 'Error threshold per batch (%d) reached: %s',
    'LBL_CAMPAIGN_SEND_FAILURE_THRESHOLD_EXCEEDED' => 'Failure threshold per batch of %d exceeded',
    'LBL_EMAIL_MARKETING_SEND_STATUS' => 'Email Marketing Send Status',
    'LBL_CAMPAIGN_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Campaign Response By Recipient Activity',
    'LBL_EMAIL_MARKETING_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Email Marketing Response By Recipient Activity',
    'LBL_LOG_ENTRIES_TARGETED_TITLE' => 'Sent/Attempted',
    'LBL_LOG_ENTRIES_SEND_ERROR_TITLE' => 'Bounced Messages, Other',
    'LBL_LOG_ENTRIES_BOUNCED_TITLE' => 'Bounced Messages',
    'LBL_LOG_ENTRIES_INVALID_EMAIL_TITLE' => 'Bounced Messages, Invalid Email',
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'Click-thru Link',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'Viewed Message',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Opted Out',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Leads Created',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Պոտենցիալ կլիենտներ (առաջնորդներ)',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Opportunities',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Contacts Created',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'Թեմա․',
    'LBL_FOUND_IN_RELEASE' => 'Հայտնաբերվել է թողարկման մեջ',
    'LBL_FIXED_IN_RELEASE' => 'Ուղղված է թողարկման մեջ',
    'LBL_IN_EVERYWHERE' => 'In Everywhere',
    'LBL_LIST_ACCOUNT_NAME' => 'Account Name',
    'LBL_LIST_ASSIGNED_USER' => 'User',
    'LBL_LIST_CONTACT_NAME' => 'Կոնտակտ անվանում',
    'LBL_LIST_CONTACT_ROLE' => 'Կոնտակտի դերը',
    'LBL_LIST_DATE_ENTERED' => 'Date Created',
    'LBL_LIST_EMAIL' => 'Email',
    'LBL_LIST_NAME' => 'Name',
    'LBL_LIST_OF' => 'ից',
    'LBL_LIST_PHONE' => 'Phone',
    'LBL_LIST_RELATED_TO' => 'Առնչվում է',
    'LBL_LIST_USER_NAME' => 'Օգտագործողի անուն',
    'LBL_LISTVIEW_NO_SELECTED' => 'Խնդրում ենք ընտրել առնվազն 1 գրառում մինչև շարունակելը:',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Խնդրում ենք ընտրել առնվազն 2 գրառում մինչև շարունակելը:',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Ընտրված գրառում(ներ)',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Ընտրած է․ ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'Դավիթ',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Լիվինգստոուն',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Dr.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'Արտակարգ աղբյուրը, կոդը',
    'LBL_COPY' => 'Copy',
    'LBL_CANCEL' => 'Cancel',
    'LBL_CONFIRM' => 'Confirm',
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
    'LBL_VERIFY' => 'Նույնականացնել',
    'LBL_RESEND' => 'Կրկին ուղարկել',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Error retrieving record. This record may be deleted or you may not be authorized to view it.',
    'LBL_PROFILE' => 'Պրոֆիլ',
    'LBL_PROFILE_EDIT' => 'Edit Profile',
    'LBL_MAILMERGE' => 'Mail Merge',
    'LBL_MASS_UPDATE' => 'Մասսային թարմացում',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Զանգվածային թարմացման գործողությունների դաշտեր չկան',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Չգրել հիմնական էլ-փոստին',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Opt in Primary Email',
    'LBL_MEETINGS' => 'Meetings',
    'LBL_MEETING_GO_BACK' => 'Վերադառնալ հանդիպման',
    'LBL_MEMBERS' => 'Անդամներ',
    'LBL_MEMBER_OF' => 'Անդամ է ',
    'LBL_MODIFIED_BY_USER' => 'Modified by User',
    'LBL_MODIFIED_USER' => 'Modified by User',
    'LBL_MODIFIED' => 'Փոփոխված է',
    'LBL_MODIFIED_NAME' => 'Modified By Name',
    'LBL_MORE' => 'Ավելին',
    'LBL_MY_ACCOUNT' => 'Իմ կարգավորումները',
    'LBL_NAME' => 'Name',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Ստեղծել',
    'LBL_NEW_BUTTON_TITLE' => 'Create',
    'LBL_EDIT' => 'Edit',
    'LBL_NEXT_BUTTON_LABEL' => 'Next',
    'LBL_NONE' => '--None--',
    'LBL_NOTES' => 'Notes',
    'LBL_OPPORTUNITIES' => 'Opportunities',
    'LBL_OPPORTUNITY_NAME' => 'Գործարքի անվանում',
    'LBL_OPPORTUNITY' => 'Opportunity',
    'LBL_OR' => 'կամ',
    'LBL_PANEL_OVERVIEW' => 'Հիմնական ինֆորմացիա',
    'LBL_PANEL_ASSIGNMENT' => 'ԱՅԼ',
    'LBL_PANEL_ADVANCED' => 'MORE INFORMATION',
    'LBL_PARENT_TYPE' => 'Ծնողի տեսակը',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Postal Code:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Հիմնական հասցե - քաղաք.',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Primary Address Country:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Հիմնական հասցե - ինդեքս.',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Հիմնական հասցե - մարզ.',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Primary Address Street 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Primary Address Street 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Հիմնական հասցե - փողոց.',
    'LBL_PRIMARY_ADDRESS' => 'Հիմնական հասցե․',

    'LBL_PROSPECTS' => 'Հեռանկարներ',
    'LBL_PRODUCTS' => 'Արտադրանք',
    'LBL_PROJECT_TASKS' => 'Project Tasks',
    'LBL_PROJECTS' => 'Projects',
    'LBL_QUOTES' => 'Quotes',

    'LBL_RELATED' => 'Առնչվում է',
    'LBL_RELATED_RECORDS' => 'Առնչվող գրառումներ',
    'LBL_REMOVE' => 'Remove',
    'LBL_REPORTS_TO' => 'Հաշվետվություններ դեպի',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Նշել անհրաժեշտ դաշտերը',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Done',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Ամբողջ Ձևը',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Full Form',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Պահպանել և ստեղծել նորը',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Save & Create New',
    'LBL_SAVE_OBJECT' => 'Պահպանել {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Որոնում',
    'LBL_SEARCH_BUTTON_TITLE' => 'Search',
    'LBL_FILTER' => 'Filter',
    'LBL_CLEAR_FILTER' => 'Clear Filter',
    'LBL_FILTER_MODULES' => 'Filter Modules',
    'LBL_SEARCH' => 'Search',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'ավելին',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Ֆայլի սխալ ֆորմատ։ Կարող են վերբեռնվեն միայն պատկերները։',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Select',
    'LBL_SELECT_BUTTON_TITLE' => 'Select',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Փաստաթղթերի դիտում',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Browse Documents',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Ընտրել կոնտակտ',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Select Contact',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'Ընտրել հաշվետվություններից',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Ընտրել հաշվետվություններ',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Ընտրել օգտվողի',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Select User',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Clear Selection',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Clear Selection',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Clear Selection',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Clear Selection',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Ընտրել ֆայլը',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Select File',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Clear File',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Clear File',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Select User',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Select User',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Ջնջել օգտվողին',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Clear User',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Ընտրել հաշիվը',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Select Account',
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
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Select Contact',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Select Contact',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Clear Contact',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Clear Contact',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Select Team',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Select Team',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Clear Team',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Clear Team',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Ռեսուրսներ, որոնք օգտագործվում են այս էջը կառուցելու համար (հարցումներ, ֆայլեր)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'վարկյան',
    'LBL_SERVER_RESPONSE_TIME' => 'Սերվերի պատասխանի ժամանակը․',
    'LBL_SERVER_MEMORY_BYTES' => 'բայթ',
    'LBL_SERVER_MEMORY_USAGE' => 'Հիշողության օգտագործում սերվերով․ {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Օգտագործում - մոդուլով {0} - գործողությունով {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Հիշողության մաքսիմում օգտագործում սերվերով․ {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Առաքման հասցե',
    'LBL_SHOW' => 'Ցուցադրում',
    'LBL_STATE' => 'Մարզ',
    'LBL_STATUS_UPDATED' => 'Ձեր կարգավիճակը այս իրադարձության համար թարմացվել է:',
    'LBL_STATUS' => 'Status:',
    'LBL_STREET' => 'Փողոց',
    'LBL_SUBJECT' => 'Subject',

    'LBL_INBOUNDEMAIL_ID' => 'Մտից էլ-փոստի ID',

    'LBL_ALL_SCHEDULERS' => 'All Schedulers',
    'LBL_LEGACY_SCHEDULERS' => 'Legacy Schedulers',
    'LBL_SCHEDULERS' => 'Schedulers',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Running Legacy Schedulers',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Legacy Schedulers run successfully!',
    'LBL_RUN_SCHEDULERS' => 'Running Schedulers',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Not all Schedulers were successful. See Logs.',
    'LBL_PASSED' => 'Passed',
    'LBL_FAILED' => 'Failed',

    'LBL_SCENARIO_SALES' => 'Sales',
    'LBL_SCENARIO_MARKETING' => 'Marketing',
    'LBL_SCENARIO_FINANCE' => 'Finance',
    'LBL_SCENARIO_SERVICE' => 'Սպասարկում',
    'LBL_SCENARIO_PROJECT' => 'Նախագծի կառավարում',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'This scenario facilitates the management of sales items',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'This scenario facilitates the management of marketing items',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'This scenario facilitates the management of finance related items',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'This scenario facilitates the management of service related items',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'This scenario facilitates the management of project related items',

    'LBL_SYNC' => 'Sync',
    'LBL_TABGROUP_ALL' => 'All',
    'LBL_TABGROUP_ACTIVITIES' => 'Activities',
    'LBL_TABGROUP_COLLABORATION' => 'Գործակցություն',
    'LBL_TABGROUP_MARKETING' => 'Marketing',
    'LBL_TABGROUP_OTHER' => 'Other',
    'LBL_TABGROUP_SALES' => 'Sales',
    'LBL_TABGROUP_SUPPORT' => 'Ապահովում',
    'LBL_TASKS' => 'Tasks',
    'LBL_THOUSANDS_SYMBOL' => 'K',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Արխիվացնել E-mail ',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Archive Email',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Վերականգնել',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Undelete',
    'LBL_UNDELETE_BUTTON' => 'Undelete',
    'LBL_UNDELETE' => 'Undelete',
    'LBL_UNSYNC' => 'Անսինքրոնացում',
    'LBL_UPDATE' => 'Թարմացնել',
    'LBL_USER_LIST' => 'Օգտագործողների ցուցակ',
    'LBL_USERS' => 'Users',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Էլ-փոստի հասցեի ստուգում․․․',
    'LBL_VERIFY_PORTAL_NAME' => 'Առկա պորտալի անվանման ստուգում...',
    'LBL_VIEW_IMAGE' => 'տեսք',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Failed to create portal user',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Created portal user',

    'LNK_ABOUT' => 'Մեր մասին',
    'LNK_ADVANCED_FILTER' => 'Advanced Filter',
    'LNK_BASIC_FILTER' => 'Quick Filter',
    'LBL_ADVANCED_SEARCH' => 'Advanced Filter',
    'LBL_QUICK_FILTER' => 'Quick Filter',
    'LBL_BASIC_FILTER' => 'Basic Filter',
    'LBL_QUICK' => 'Quick',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Ցույց տալ ամբողջը',
    'LNK_CLOSE' => 'Close',
    'LBL_MODIFY_CURRENT_FILTER' => 'Modify current filter',
    'LNK_SAVED_VIEWS' => 'Նախագծի ընտրանքներ',
    'LNK_DELETE' => 'Delete',
    'LNK_EDIT' => 'Edit',
    'LNK_GET_LATEST' => 'Ստանալ վերջին տարբերակը',
    'LNK_GET_LATEST_TOOLTIP' => 'Փոխարինել վերջին տարբերակով',
    'LNK_HELP' => 'Help',
    'LNK_CREATE' => 'Create',
    'LNK_LIST_END' => 'Ավարտել',
    'LNK_LIST_NEXT' => 'Next',
    'LNK_LIST_PREVIOUS' => 'Նախորդ',
    'LNK_LIST_RETURN' => 'Վերադառնալ ցուցակին',
    'LNK_LIST_START' => 'Մեկնարկ',
    'LNK_LOAD_SIGNED' => 'Ստորագրություն',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Փոխարինել ստորագրված փաստաթղթով',
    'LNK_PRINT' => 'Print',
    'LNK_BACKTOTOP' => 'Վերադառնալ սկիզբ',
    'LNK_REMOVE' => 'Remove',
    'LNK_RESUME' => 'Շարունակել',
    'LNK_VIEW_CHANGE_LOG' => 'Դիտել փոփոխությունների գրամատյանը',
    'LBL_CHANGE_LOG' => 'Change Log',

    'NTC_CLICK_BACK' => 'Խնդրում ենք սեղմել կոճակը, բրաուզեր վերադառնալու համար և ուղղել սխալը:',
    'NTC_DATE_FORMAT' => '(տտտտ-աա-օօ)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Դուք համոզվա՞ծ եք, որ ցանկանում եք ջնջել այս գրառումը(ները)։',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_TEMPLATE_IS_USED' => 'Տվյալ ձևանմուշը օգտագործվում է առնվազն մեկ էլ-փոստառաքման համար։ Դուք համոզվա՞ծ եք, որ ցանկանում եք ջնջել այն։',
    'NTC_TEMPLATES_IS_USED' => 'The following templates are used in email marketing records. Are you sure you want to delete them?' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'Are you sure you want to delete this record?',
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
    'NTC_DELETE_CONFIRMATION_NUM' => 'Դուք համոզված եք, որ ուզում եք ջնջել այս',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Դուք համոզված եք, որ ուզում եք թարմացնել',
    'NTC_DELETE_SELECTED_RECORDS' => 'Ընտրված գրանցում(ներ)?',
    'NTC_LOGIN_MESSAGE' => 'Խնդրում ենք մուտքագրել Ձեր մուտքանունը և գաղտնաբառը։',
    'NTC_NO_ITEMS_DISPLAY' => 'none',
    'NTC_REMOVE_CONFIRMATION' => 'Դուք համոզվա՞ծ եք, որ ցանկանում եք հեռացնել այս հարաբերությունը: Հարաբերությունները հեռացնելու դեպքում տվյալները չեն ջնջվում։',
    'NTC_REQUIRED' => 'Indicates required field',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Բարի գալուստ',
    'NTC_YEAR_FORMAT' => '(տտտտ)',
    'WARN_UNSAVED_CHANGES' => 'Դուք դուրս եք գալիս այս էջից առանց կատարված փոփոխությունները պահպանելու: Համոզվա՞ծ եք, որ ուզում եք շարունակել։',
    'ERROR_NO_RECORD' => 'Գրարման առբերման սխալ։ Այս գրառումը կամ ջնջվել է, կամ էլ դուք լիազորված չէք դիտելու այն։',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Զգուշացում․</b> Ձեր բրաուզերի տարբերակն այլևս չի աջակցվում, կամ դուք օգտագործում եք չաջակցվող բրաուզեր։<p></p>Առաջարկվում են հետևյալ բրաուզեր տարբերակները․<p></p><ul><li>Internet Explorer 10 (համատեղելիության ռեժիմը չի ապահովվում)<li>Firefox 32.0<li>Safari 5.1<li>Chrome 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Զգուշացում․</b> Ձեր բրաուզերը համատեղելի ռեժիմում է IE հետ, այս ռեժիմը չի աջակցվում:',
    'ERROR_TYPE_NOT_VALID' => 'Սխալ: Այս տեսակը անհասանելի է։',
    'ERROR_NO_BEAN' => 'Չհաջողվեց գենեռացնել ճառագայթ։',
    'LBL_DUP_MERGE' => 'Գտնել Կրկնօրինակներ',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Կառավարել բաժանորդագրությունները',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Կառավարել բաժանորդագրությունները ',
    // Ajax status strings
    'LBL_LOADING' => 'Loading...',
    'LBL_SEARCHING' => 'Searching...',
    'LBL_SAVING_LAYOUT' => 'Մակետի պահպանումը․․․',
    'LBL_SAVED_LAYOUT' => 'Մակետը պահպանվել է։',
    'LBL_SAVED' => 'Պահպանված է',
    'LBL_SAVING' => 'Պահպանում',
    'LBL_DISPLAY_COLUMNS' => 'Ցուցադրվող սյունակներ',
    'LBL_HIDE_COLUMNS' => 'Թաքցնել սյունակները',
    'LBL_COLUMNS' => 'Columns',
    'LBL_SEARCH_CRITERIA' => 'Search Criteria',
    'LBL_SAVED_VIEWS' => 'Saved Views',
    'LBL_PROCESSING_REQUEST' => 'Մշակվում է․․․',
    'LBL_REQUEST_PROCESSED' => 'Done',
    'LBL_AJAX_FAILURE' => 'Ajax ձախողումը',
    'LBL_MERGE_DUPLICATES' => 'Միավորել',
    'LBL_SAVED_FILTER_SHORTCUT' => 'My Filters',
    'LBL_SEARCH_POPULATE_ONLY' => 'Կատարել որոնում, օգտագործելով վերընշված որոնման ձևը',
    'LBL_DETAILVIEW' => 'Մանրամասների դիտում',
    'LBL_LISTVIEW' => 'Ցուցակի դիտում',
    'LBL_EDITVIEW' => 'Խմբագրման դիտում',
    'LBL_BILLING_STREET' => 'Փողոց․',
    'LBL_SHIPPING_STREET' => 'Street:',
    'LBL_SEARCHFORM' => 'Որոնման ձև',
    'LBL_SAVED_SEARCH_ERROR' => 'Խնդրում ենք տրամադրել մի անվանում այս կարծիքի համար:',
    'LBL_DISPLAY_LOG' => 'Ցուցադրել գրանցամատյանը',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'System',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Նիստի տևողությունը',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Ձեր ժամանակը կսպառվի 2 րոպեից: Խնդրում ենք պահպանել Ձեր աշխատանքը:',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Ձեր ժամանակը սպառվել է:',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Meeting',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Call',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Ժամանակ․ ',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Տեղանք.',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Նկարագրություն.',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Կարգավիճակ ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Առնչվում է ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Իրադարձություն',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Իրադարձությունը չի հանձնարարվել:',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Հանդիպման տեղը վորոշված չէ։',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Մեկնարկի ամսաթիվը նշված չէ։',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Ոչ մի արդյունք չի գտնվել:',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'No results found... Perhaps change your search criteria and try again?',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Ոչ մի արդյունք չի գտնվել <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Ստեղծել <item1> մի նոր <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'or change your search criteria',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'Դուք այժմ չունեն պահպանված գրառումներ: <item2> կամ <item3> նոր գրառում:',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Ավելացնել նախընտրելիներին',
    'LBL_CREATE_CONTACT' => 'Ստեղծել կոնտակտ',
    'LBL_CREATE_CASE' => 'Create Case',
    'LBL_CREATE_NOTE' => 'Ստեղծել նշում',
    'LBL_CREATE_OPPORTUNITY' => 'Ստեղծել գործարք',
    'LBL_SCHEDULE_CALL' => 'Նշանակել զանգ',
    'LBL_SCHEDULE_MEETING' => 'Պլանավորել հանդիպում',
    'LBL_CREATE_TASK' => 'Ստեղծել խնդիր',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Ստեղծել վեբ ձև',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Պահպանել վեբ-ձևը',
    'LBL_AVAILABLE_FIELDS' => 'Հասանելի դաշտեր',
    'LBL_FIRST_FORM_COLUMN' => 'Առաջին սյունակի ձևը',
    'LBL_SECOND_FORM_COLUMN' => 'Երկրորդ սյունակի ձևը',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Բաց է թողած պարտադիր դաշտ՝ Կատարող',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Բաց է թողած պարտադիր դաշտը՝ Առնչվում է մարքեթ․ արշավի հետ',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Web form to create ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'Submitting this form will create ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Ավելացնել բոլոր դաշտերը',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Ջնջել բոլոր դաշտերը',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Ջնջել բոլոր դաշտերը',
    'LBL_NEXT_BTN' => 'Next',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Միայն հետևյալ ֆայլի տեսակները կարող են կցված լինել՝ JPG, PNG։',
    'LBL_TRAINING' => 'Community Forum',
    'ERR_MSSQL_DB_CONTEXT' => 'Փոփոխված տվյալների բազայի ենթատեքստ',
    'ERR_MSSQL_WARNING' => 'Զգուշացում:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Սխալ: Ֆայլը [[file]] բացակայում է։ Անհնար է ստեղծել, որովհետև համապատասխան HTML ֆայլը չի գտնվել:',
    'ERR_CANNOT_FIND_MODULE' => 'Սխալ: Մոդուլը [module] գոյություն չունի:',
    'LBL_ALT_ADDRESS' => 'Այլ հասցե․',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Սխալ է։ Գոյություն ունի անհավասար թվով "բանալի" և "պատճեն" տարրերի displayParams զանգված։',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'General',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Ֆիլտրեր',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Միայն իմ գործերը',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Title',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Տողերի ցուցադրում',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'Ձեր SuiteCRM Դաշլետների քանակը հասել է սահմանին, թույլատրած ադմինիստրատորի կողմից։ Խնդրում ենք հեռացնել SuiteCRM Դաշլետներից մեկը, նորը ավելացնելու համար։',
    'LBL_ADDING_DASHLET' => 'Ավելացնել SuiteCRM-ի դաշլետը․․․',
    'LBL_ADDED_DASHLET' => 'SuiteCRM-ի դաշլետը ավելացված է',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Դուք համոզվա՞ծ եք, որ ցանկանում եք հեռացնել այս SuiteCRM Dashlet-ը։',
    'LBL_REMOVING_DASHLET' => 'Հեռացվում է SuiteCRM Dashlet ...',
    'LBL_REMOVED_DASHLET' => 'SuiteCRM Dashlet removed',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Էջը բեռնվում է, խնդրում ենք սպասել...',

    'LBL_RELOAD_PAGE' => 'Խնդրում ենք <a href="javascript: window.location.reload()">վերբեռնել այս պատուհանը</a> SuiteCRM Dashlet-ը օգտագործելու համար։',
    'LBL_ADD_DASHLETS' => 'Ավելացնել դաշլետներ',
    'LBL_CLOSE_DASHLETS' => 'Close',
    'LBL_OPTIONS' => 'Options',
    'LBL_1_COLUMN' => '1 սյունակ',
    'LBL_2_COLUMN' => '2 սյունակ',
    'LBL_3_COLUMN' => '3 սյունակ',
    'LBL_PAGE_NAME' => 'Էջի անվանումը',

    'LBL_SEARCH_RESULTS' => 'Search Results',
    'LBL_SEARCH_MODULES' => 'Մոդուլներ',
    'LBL_SEARCH_TOOLS' => 'Գործիքներ',
    'LBL_SEARCH_HELP_TITLE' => 'Որոնել խորհուրդներ',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Պատկեր չկա',

    'LBL_MODULE' => 'Մոդուլ',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Պատճենել հասցեն ձախ կողմից.',
    'LBL_SAVE_AND_CONTINUE' => 'Պահպանել և շարունակել',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Բազմակի ընտրությունների վերահսկում</strong></p><ul><li>Սեղմեք արժեքների վրա, որևէ հատկանիշ ընտրելու համար։</li><li>Սեղմեք-Ctrl &nbsp;&nbsp;բազմակի ընտրության դեպքում։ Mac-ից օգտվողները օգտագործելու են CMD սեղմակը։</li><li>Ընտրել բոլոր արժեքները երկու հատկանիշների միջև,&nbsp;սեղմեք առաջին արժեքը&nbsp;և այնուհետև սեղմեք-shift վերջին արժեքի վրա տեղափոխվելու համար։</li></ul><p><strong>Ընդլայնված որոնման և Մակետի ընտրանքները</strong><br><br>Օգտագործելով <b>Պահպաված որոնման և մակետի</b> ընտրանքները, դուք կարող եք պահպանել մի շարք որոնման  և / կամ մակետը դիտելու համար հարմարեցված պարամետրերի ցուցակում, որպեսզի արագ ձեռք բերել ցանկալի որոնման արդյունքները ապագայում: Դուք կարող եք պահպանել անսահմանափակ թվով որոնումներ և մակետներ։ Բոլոր պահպանված որոնումները ներկայանում են, պահպանված որոնումների ցուցակում, ըստ անվան, վերջին անգամ բեռնված պահպանված որոնումը հայտնվում է ցուցակի վերևի հատվածում։<br><br>Հարմարեցնել մակետի դիտարկման ցուցակը, օգտագործել Թաքցնել սյունակները և Դիտել սյունակները արկղերը, ընտրել այն դաշտերը, որոնք ցուցադրում են որոնման արդյունքները։ Օրինակ, որոնման արդյունքում դուք կարող եք դիտել կամ թաքցնել՝ գրառման անունը, հանձնարարված օգտվողին, նշանակված թիմը և այլն։ Դիտարկման ցուցակի համար ավելացնել սյունակ, ընտրեք Թաքցնել սյունակները ցանկից, դաշտը և օգտագործեք ձախ սլաքը այն տեղափոխելու, Ցուցադրվող սյունակների ցուցակ: Հեռացնել սյունակը Դիտարկման ցուցակից, ընտրեք այն Ցուցադրվող սյուների ցուցակից և օգտագործեք ճիշտ սլաքը տեղափոխելու այն Թաքցնել սյունակների ցուցակ։ <br><br>Եթե դուք պահպանեք մակետի կարգավորումները, դուք կկարողանաք բեռնել դրանք ցանկացած պահի, կդիտեք որոնման արդյունքները հարմարեցված մակետում։<br><br>Պահպանել և թարմացնել որոնումը և/կամ մակետը․<ol><li>Մուտքագրեք անունը որոնման արդյունքների դաշտում<b>Պահպանեք այդ որոնումը, որպես</b>դաշտում և սեղմեք<b>Պահպանել</b>։ Պահպանված որոնումներում այժմ ցուցադրված անունը սահմանակից է<b>Մաքրել</b>կոճակին։</li><li>Պահպանված որոնումը դիտելու համար, ընտրեք այն Պահպանված որոնումները ցանկից: Որոնման արդյունքները ցուցադրվում են այդ ցուցակում։</li><li>Թարմացնել Պահպանված որոնման հատկությունները, ընտրեք պահպանված որոնումը ցանկից, մուտքագրեք նոր որոնման չափանիշներն և / կամ մակետի ընտրանքները Ընդլայնված որոնման տարածքում, և սեզմեք<b>Թարմացնել</b> հետո <b>Փոփոխել ընթացիկ որոնումը</b>։</li><li>Պահպանված որոնումները հեռացնելու համար, ընտրեք Պահպանված որոնումների ցուցակը, սեղմեք<b>Հեռացնել</b>հետո<b>Փոփոխել ընթացիկ որոնումը</b>, և ապա սեղմեք <b>OK</b> հեռացումը հաստատելու համար։</li></ol><p><strong>Խորհուրդներ</strong><br><br>Օգտագործելով % որպես ունիվերսալ սիմվոլ, դուք կարող եք կատարել Ձեր որոնումը ավելի լայն: Օրինակ, եթե անհրաժեշտ է գտնել գրառումներ, որոնք սկսվում են "Խնձոր" բառով, մուտքագրեք "Խնձոր%", որպես որոնման չափանիշ։</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Սխալ։ Հարցումը հասել է սահմանին $limit մոդուլի համար $module:',
    'ERROR_NOTIFY_OVERRIDE' => 'Սխալ․ ResourceObserver->notify()-ը պատք է չեղարկել։',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Սխալ։ Անհնար է ստեղծել վերանայում, որովհետև մետատվյալների ֆայլը դատարկ է, կամ ֆայլը գոյություն չունի:',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Սխալ։ Պահանջվող անունի համար հսկողությունը կոնֆիգուրացված չէ։',
    'ERR_UNDEFINED_METRIC' => 'Սխալ։ Անհնար է սահմանել արժեքը անորոշ չափման համար',
    'ERR_STORE_FILE_MISSING' => 'Սխալ: Անհնար է գտնել պահեստավորում իրականացնող ֆայլը',

    'LBL_MONITOR_ID' => 'Վերանայման ID',
    'LBL_USER_ID' => 'Օգտվողի ID',
    'LBL_MODULE_NAME' => 'Մոդուլի անվանումը',
    'LBL_ITEM_ID' => 'Նյութի ID',
    'LBL_ITEM_SUMMARY' => 'Նյութի ամփոփում',
    'LBL_ACTION' => 'Գործողություն',
    'LBL_SESSION_ID' => 'Նիստը ID',
    'LBL_BREADCRUMBSTACK_CREATED' => 'BreadCrumbStack ստեղծված է օգտվողի ID համար {0}',
    'LBL_VISIBLE' => 'Գրառումը տեսանելի է',
    'LBL_DATE_LAST_ACTION' => 'Վերջին գործողության ամսաթիվը',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'նախկինում չի եղել',
    'MSG_IS_MORE_THAN' => 'ավելի շատ է քան',
    'MSG_SHOULD_BE' => 'պետք է լինի',
    'MSG_OR_GREATER' => 'կամ ավելի մեծ է',

    'LBL_LIST' => 'Ցուցակ',
    'LBL_CREATE_BUG' => 'Հավելել վրիպում',

    'LBL_OBJECT_IMAGE' => 'օբյեկտի նկարը',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Ընտրիր ամսաթիվը',

    'LBL_VALIDATE_RANGE' => 'ոչ թե վավեր միջակայքում',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Խնդրում ենք նշել դիապազոնի սկզբնական և վերջնական ամսաթիվը',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Խնդրում ենք նշել դիապազոնի սկզբնական և վերջնական ամսաթիվը',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'All',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Սխալ։ Ցուցակի պարամետրերը չեն համապատասխանում արդյունքների ցուցակին:',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Սխալ։ Նշված չէ մոդուլի միացումը։',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Սխալ: Անհնար է ստանալ տվյալների {0} միակցիչ: Ծառայությունը կարող է տվյալ պահին անհասանելի է կամ կարգավորման պարամետրերը կարող են լինել անվավեր: Միակցիչի սխալի հաղորդագրություն՝ ({1})։',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'IIS/FastCGI sapi օպտիմալ օգտագործման համար, տեղադրեք fastcgi.logging պարամետրը php.ini ֆայլի մեջ, որը հավասար է 0։',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Name',
    'LBL_COLLECTION_PRIMARY' => 'Primary',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Empty required field',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Assigned to',
    'LBL_DESCRIPTION' => 'Description',

    'LBL_YESTERDAY' => 'երեկ',
    'LBL_TODAY' => 'այսօր',
    'LBL_TOMORROW' => 'վաղը',
    'LBL_NEXT_WEEK' => 'հաջորդ շաբաթ',
    'LBL_NEXT_MONDAY' => 'հաջորդ երկուշաբթի',
    'LBL_NEXT_FRIDAY' => 'հաջորդ ուրբաթ',
    'LBL_TWO_WEEKS' => 'երկու շաբաթ',
    'LBL_NEXT_MONTH' => 'հաջորդ ամիս',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'հաջորդ ամսվա առաջին օրը',
    'LBL_THREE_MONTHS' => 'երեք ամիս',
    'LBL_SIXMONTHS' => 'վեց ամիս',
    'LBL_NEXT_YEAR' => 'հաջորդ տարի',

    //Datetimecombo fields
    'LBL_HOURS' => 'Hours',
    'LBL_MINUTES' => 'Minutes',
    'LBL_MERIDIEM' => 'Կեսօրից',
    'LBL_DATE' => 'Ամսաթիվ',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Ավտո-թարմացում',

    'LBL_DURATION_DAY' => 'օր',
    'LBL_DURATION_HOUR' => 'ժամ',
    'LBL_DURATION_MINUTE' => 'րոպե',
    'LBL_DURATION_DAYS' => 'օրեր',
    'LBL_DURATION_HOURS' => 'Duration Hours',
    'LBL_DURATION_MINUTES' => 'Duration Minutes',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Ընտրեք ամիս',
    'LBL_ENTER_YEAR' => 'Մուտքագրեք տարի',
    'LBL_ENTER_VALID_YEAR' => 'Խնդրում ենք մուտքագրել վավեր տարի',

    //File write error label
    'ERR_FILE_WRITE' => 'Սխալ: Հնարավոր չէ գրանցել ֆայլը {0}: Խնդրում ենք ստուգել համակարգի և վեբ սերվերի մուտքի իրավունքը:',
    'ERR_FILE_NOT_FOUND' => 'Սխալ: Չհաջողվեց բեռնել ֆայլը {0}: Խնդրում ենք ստուգել համակարգի և վեբ սերվերի մուտքի իրավունքը:',

    'LBL_AND' => 'և',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'File on External Source',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Security',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
Այս ֆայլի նմուշ է, որը պարունակում է տվյալներ, պատրաստված ներմուծման համար:
Ֆայլը իրենից ներկայացնում է տեքստ, որը պարունակում է ստորակետներ, որպես սովորական տարանջատիչ և կրկնակի չակերտներ, որպես դաշտերի սահմանազատիչ:

Գլխամասային տողը իրենից ներկայացնում է վերնագրերի տող և պարունակում է դաշտերի անվանումներ, որոնք ցուցադրված են համակարգում:
Դաշտերի անվանումները կարող են օգտագործվել, որպեսզի պատշաճ կերպով ցուցադրեն ֆայլի բովանդակությունը, համակարգի համապատասխան դաշտերում:

Նշում.
Դաշտերի անվանումները, որոնք գտնվում են տվյալների բազայում, նույնպես կարող են օգտագործվել Վերնագրի տողում։ Այս կարող է օգտակար լինել, օգտագործելու տվյալների բազայի կառավարման գործիքները, ինչպիսիք են phpMyAdmin, կամ տվյալները արտահանելու որևէ այլ հարմար գործիք, նախատեսված հետագա ներմուծման համար։
Սյունակների տեղադրման կարգը ֆայլում, որոշիչ դեր չի խաղում, քանի որ տվյալները պետք է ներկրվեն համակարգ, համապատասխան դաշտերի հիման վրա վերնագրի տողում:


Այս ֆայլը որպես նմուշ օգտագործելու համար, հետևեք այս քայլերին․
1. Հեռացնել նմուշի տվյալներով տողերը
2. Հեռացնել տեղեկանքի տեքստը, որ դուք այժմ կարդում եք
3. Լրացնել անհրաժեշտ օպերատիվ տվյալների ֆայլը
4. Պահպանել ֆայլը կոնկրետ պանակում
5. Սկսել ներմուծման գործընթացը մոդուլի ցանկից, և ընտրել պահպանած այս պահին ֆայլը պարզապես որպես տվյալների աղբյուր բեռնելու համար
   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Ծանուցումները բացակայում են',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Error while trying to mark notifications as read',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Error while trying to get the value',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'Սորտավորում նվազման կարգով',
    'LBL_ALT_SORT_ASC' => 'Տեսակավորված է աճման կարգով',
    'LBL_ALT_SORT' => 'Sort',
    'LBL_ALT_SHOW_OPTIONS' => 'Ցուցադրել ընտրանքները',
    'LBL_ALT_HIDE_OPTIONS' => 'Թաքցնել ընտրանքները',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Տեղափոխել ընտրված միավորը դեպի ձախ սյունակը',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Տեղափոխել ընտրված միավորը դեպի աջ սյունակը',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Տեղափոխել ընտրված նյութը, դեպի վերև, ցուցադրված ցուցակի հաջորդականությամբ',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Տեղափոխել ընտրված նյութը, դեպի ներգև, ցուցադրված ցուցակի հաջորդականությամբ',
    'LBL_ALT_INFO' => 'տեղեկատվություն',
    'MSG_DUPLICATE' => 'Գրառումը {0}, որ դուք ստեղծել եք, ամենայն հավանականությամբ կրկնօրինակել է գրառում {0}, որը արդեն գոյություն ունի։ {1} գրառումները, պարունակող նույն անունը, թվարկված են ստորև։<br>Սեղմեք Ստեղծել {1} նոր գրառում ստեղծելու համար {0}, կամ ընտրել գոյություն ունեցող գրառումը {0} ստորև թվարկված ցուցակից:',
    'MSG_SHOW_DUPLICATES' => 'Գրառումը {0}, որ դուք ստեղծել եք, ամենայն հավանականությամբ կրկնօրինակել է գրառում {0}, որը արդեն գոյություն ունի։ {1} գրառումները, պարունակող նույն անունը, թվարկված են ստորև։ Սեղմեք Պահպանել նոր գրառում ստեղծելու համար {0}, կամ սեղմեք Չեղարկել մոդուլին վերադառնալու համար, առանց նոր գրառում ստեղծելու {0}։',
    'LBL_EMAIL_TITLE' => 'Էլ-փոստի հասցե',
    'LBL_EMAIL_OPT_TITLE' => 'հրաժարվել փոստից',
    'LBL_EMAIL_INV_TITLE' => 'Սխալ էլ-փոստի հասցե',
    'LBL_EMAIL_PRIM_TITLE' => 'Make Primary Email Address',
    'LBL_SELECT_ALL_TITLE' => 'Ընտրել ամբողջը',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Ընտրել այս տողը',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'ՈՒՇԱԴՐՈՒԹՅՈՒՆ: Վերբեռնման ժամանակ սխալ է տեղի ունեցել: Սխալի կոդը՝ {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'ՈՒՇԱԴՐՈՒԹՅՈՒՆ: Վերբեռնման ժամանակ սխալ է տեղի ունեցել: Սխալի կոդը՝ {0} - {1}։ Վերբեռնման մաքսիմալ չափը կազմում է (upload_maxsize) {2} ',
    'UPLOAD_ERROR_HOME_TEXT' => 'ՈՒՇԱԴՐՈՒԹՅՈՒՆ: Վերբեռնման ժամանակ սխալ է տեղի ունեցել, օգնության համար խնդրում ենք դիմել ադմինիստրատորին:',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Վերբեռնված ֆայլի չափը ({0} բայթ) գերազանցում է թույլատրելի մաքսիմալ չափը՝ {1} բայթ',
    'UPLOAD_REQUEST_ERROR' => 'Սխալ է տեղի ունեցել: Խնդրում ենք թարմացնել Ձեր էջը և փորձել կրկին։',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'Edit',
    'LBL_EDIT_BUTTON_TITLE' => 'Edit',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Duplicate',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Duplicate',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'd',
    'LBL_DELETE_BUTTON_LABEL' => 'Delete',
    'LBL_DELETE_BUTTON_TITLE' => 'Delete',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Bulk Action',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Գործողություն',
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
    'LBL_SAVE_BUTTON_LABEL' => 'Save',
    'LBL_NEW_EM_SURVEY' => 'New Survey Email',
    'LBL_NEW_EM_TRANSACTIONAL' => 'New Transactional Email',
    'LBL_NEW_EM_MARKETING' => 'New Marketing Email',
    'LBL_NEW_SURVEY' => 'New Survey',
    'LBL_WEB_TO_LEAD' => 'New Web to Person Form',
    'LBL_TYPE' => 'Type',
    'LBL_DATE_START' => 'Date Start',
    'LBL_SEND_DATE' => 'Send Date',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Schedule',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Unable to unschedule as not scheduled',
    'LBL_SAVE_BUTTON_TITLE' => 'Save',
    'LBL_SAVE_CONTINUE_LABEL' => 'Save And Continue',
    'LBL_CANCEL_BUTTON_KEY' => 'l',
    'LBL_CANCEL_BUTTON_LABEL' => 'Cancel',
    'LBL_CANCEL_BUTTON_TITLE' => 'Cancel',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Annual Revenue By Accounts',
    'PIPELINE_BY_SALES_STAGE' => 'Pipeline By Sales Stage',
    'LEADS_BY_SOURCE' => 'Leads By Source',
    'LEADS_BY_STATUS' => 'Leads By Status',
    'ACCOUNT_TYPES_PER_MONTH' => 'New Accounts by Month',

    'ERR_CONNECTOR_NOT_ARRAY' => 'Միակցիչի զանգվածը {0} ճիշտ չէ սահմանված կամ դատարկ է, և չի կարող օգտագործվել:',
    'ERR_SUHOSIN' => 'Բեռնումը արգելափակվել է Suhosin մոդուլով, պետք է ավելացնել &quot;upload&quot; suhosin.executor.include.whitelist տարբերակի մեջ (նկարագրված է մանրամասն suitecrm.log ֆայլի մեջ)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Սերվերի ոչ կոռեկտ պատասխան',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Quote',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Վաճառքի գին',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Ձեռքով',
        '5' => 'Every 5 minutes',
        '15' => '15 րոպեն մեկ',
        '30' => '30 րոպեն մեկ',
        '60' => 'Ամեն ժամ',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Դատարկ կամ սխալ հիշեցում:',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Հիշեցումը կարգավորված չէ թռուցիկի կամ էլ-փոստի համար։',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Հրավիրվածներ չկա հիշեցման համար։',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Հիշեցումը չի պարունակում որևէ հրավիրյալ, ցանկանո՞ւմ եք ջնջել այն:',
    'LBL_DELETE_REMINDER' => 'Ջնջել հիշեցումը',
    'LBL_OK' => 'Օկ',
    'LBL_PROCEED' => 'Proceed',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Ընտրեք սյունակները',
    'LBL_COLUMN_CHOOSER' => 'Column Chooser',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Հիշել փոփոխությունները',
    'LBL_DISPLAYED' => 'Ցուցադրված',
    'LBL_HIDDEN' => 'Hidden',
    'ERR_EMPTY_COLUMNS_LIST' => 'Նվազագույնը մեկ տարրը պարտադիր է',

    'LBL_FILTER_HEADER_TITLE' => 'Filter',

    'LBL_CATEGORY' => 'Category',
    'LBL_LIST_CATEGORY' => 'Category',
    'ERR_FACTOR_TPL_INVALID' => 'Factor Authentication message is invalid, please contact to your administrator.',
    'LBL_SUBTHEMES' => 'Style',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Dawn',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Օր',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Dusk',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Night',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Noon',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Disregard draft',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'This operation will delete this email, do you want to continue?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Exit compose dialog',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'By leaving the compose dialog all entered information will be lost, do you wish to continue?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Apply an Email Template',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'This operation will override the email Body and Subject fields, do you want to continue?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Confirmed Opt In',
    'LBL_OPT_IN_TITLE' => 'Opt In',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Confirmed Opt In Date',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Confirmed Opt In Sent Date',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Confirmed Opt In Fail Date',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Confirm Opt In Token',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Opt In Email Template is not configured. Please set up in email settings.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Opt In requires the email to be related to Account/Contact/Lead/Target',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Non-Inheritable Group',
    'LBL_PRIMARY_GROUP' => "Հիմնական խումբ",

    // footer
    'LBL_SUITE_TOP' => 'Back to top',
    'LBL_SUITE_SUPERCHARGED' => 'Հասել է բարձրագույն արտադրողականության SuiteCRM կողմից',
    'LBL_SUITE_POWERED_BY' => 'Ապահովվում է SugarCRM կողմից',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'This program is free software; you can redistribute it and/or modify it under the terms of the GNU Affero General Public License version 3 as published by the Free Software Foundation, including the additional permission set forth in the source code header.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Վերականգնել գաղտնաբառը',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Send Confirm Opt In Email',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Confirm Opt In Email sending only for Accounts/Contacts/Leads/Prospects',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Confirm Opt In Email sending is disabled, enable Confirm Opt In option in Email Settings or contact your Administrator.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Confirm Opt In Email sending is not possible because the Contact has not Primary Email Address',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Confirm Opt In Email sending failed',
    'LBL_CONFIRM_EMAIL_SENT' => 'Confirm Opt In Email sent successfully',

    'LBL_SEND_TEST_EMAIL' => 'Send Test Email',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Please select the Email Addresses / User(s) and/or Target List(s) to send to.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'Email sent successfully',
    'LBL_PROSPECT_LIST_NAME' => 'Target Lists',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'DISPLAYED',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'HIDDEN',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Close',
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
    'LBL_ENABLE' => 'Enable',
    'LBL_ENABLED' => 'Enabled',
    'LBL_DISABLE' => 'Disable',
    'LBL_GENERATED' => 'Generated',
    'LBL_REGENERATE_CODES' => 'Regenerate',
    'LBL_REGENERATED_BACKUP_CODES' => 'Backup Codes Regenerated'

);

$app_list_strings['moduleList']['Library'] = 'Գրադարան';
$app_list_strings['moduleList']['EmailAddresses'] = 'Email Address';
$app_list_strings['project_priority_default'] = 'Medium';
$app_list_strings['project_priority_options'] = array(
    'High' => 'High',
    'Medium' => 'Medium',
    'Low' => 'Low',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Consent',
    'contract' => 'Contract',
    'legal_obligation' => 'Legal obligation',
    'protection_of_interest' => 'Protection of interest',
    'public_interest' => 'Public interest',
    'legitimate_interest' => 'Legitimate interest',
    'withdrawn' => 'Withdrawn',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Վեբ-կայք',
    'phone' => 'Phone',
    'given_to_user' => 'Given to User',
    'email' => 'Email',
    'third_party' => 'Third Party',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Գիտելիքների բազա';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'ԱԲՈՒ ԴԱԲԻ',
    'ADEN' => 'ԱԴԵՆ',
    'AFGHANISTAN' => 'ԱՖՂԱՆՍՏԱՆ',
    'ALBANIA' => 'ԱԼԲԱՆԻԱ',
    'ALGERIA' => 'ԱԼԺԻՐ',
    'AMERICAN SAMOA' => 'ԱՄԵՐԻԿՅԱՆ ՍԱՄՈԱ',
    'ANDORRA' => 'ԱՆԴՈՐԱ',
    'ANGOLA' => 'ԱՆԳՈԼԱ',
    'ANTARCTICA' => 'ԱՆՏԱՐԿՏԻԴԱ',
    'ANTIGUA' => 'ԱՆՏԻԳՈՒԱ',
    'ARGENTINA' => 'ԱՐԳԵՆՏԻՆԱ',
    'ARMENIA' => 'ՀԱՅԱՍՏԱՆ',
    'ARUBA' => 'ԱՐՈՒԲԱ',
    'AUSTRALIA' => 'ԱՎՍՏՐԱԼԻԱ',
    'AUSTRIA' => 'ԱՎՍՏՐԻԱ',
    'AZERBAIJAN' => 'ԱԴՐԲԵՋԱՆ',
    'BAHAMAS' => 'ԲԱՀԱՄՅԱՆ ԿՂԶԻՆԵՐ',
    'BAHRAIN' => 'ԲԱՀՐԵՅՆ',
    'BANGLADESH' => 'ԲԱՆԳԼԱԴԵՇ',
    'BARBADOS' => 'ԲԱՐԲԱԴՈՍ',
    'BELARUS' => 'ԲԵԼԱՌՈՒՍ',
    'BELGIUM' => 'ԲԵԼԳԻԱ',
    'BELIZE' => 'ԲԵԼԻԶ',
    'BENIN' => 'ԲԵՆԻՆ',
    'BERMUDA' => 'ԲԵՐՄՈՒԴՅԱՆ ԿՂԶԻՆԵՐ',
    'BHUTAN' => 'ԲՈՒԹԱՆ',
    'BOLIVIA' => 'ԲՈԼԻՎԻԱ',
    'BOSNIA' => 'ԲՈՍՆԻԱ',
    'BOTSWANA' => 'ԲՈՏՍՎԱՆԱ',
    'BOUVET ISLAND' => 'ԲՈՒՎԵԻ ԿՂԶԻ',
    'BRAZIL' => 'ԲՐԱԶԻԼԻԱ',
    'BRITISH ANTARCTICA TERRITORY' => 'ԲՐԻՏԱՆԱԿԱՆ ՏԱՐԱԾՔ ԱՆՏԱՐԿՏԻԴԱՅՈՒՄ',
    'BRITISH INDIAN OCEAN TERRITORY' => 'ՀՆԴԿԱԿԱՆ ՕՎԿԻԱՆՈՍՈՒՄ ԲՐԻՏԱՆԱԿԱՆ ՏԱՐԱԾՔ',
    'BRITISH VIRGIN ISLANDS' => 'ԲՐԻՏԱՆԱԿԱՆ ՎԵՐՋԻՆՅԱՆ ԿՂԶԻՆԵՐ',
    'BRITISH WEST INDIES' => 'ԲՐԻՏԱՆԱԿԱՆ ՎԵՍՏ ՀՆԴԿԱՍՏԱՆ',
    'BRUNEI' => 'ԲՐՈՒՆԵՅ',
    'BULGARIA' => 'ԲՈՒԼՂԱՐԻԱ',
    'BURKINA FASO' => 'ԲՈՒՐԿԻՆԱ ՖԱՍՈ',
    'BURUNDI' => 'ԲՈՒՐՈՒՆԴԻ',
    'CAMBODIA' => 'ԿԱՄԲՈՋԱ',
    'CAMEROON' => 'ԿԱՄԵՐՈՒՆ',
    'CANADA' => 'ԿԱՆԱԴԱ',
    'CANAL ZONE' => 'ՋՐԱՆՑՔԻ ԳՈՏԻ',
    'CANARY ISLAND' => 'ԿԱՆԱՐՅԱՆ ԿՂԶԻՆԵՐ',
    'CAPE VERDI ISLANDS' => 'ԿԱՊՈ ՎԵՐԴԵ',
    'CAYMAN ISLANDS' => 'ԿԱՅՄԱՆՅԱՆ ԿՂԶԻՆԵՐ',
    'CHAD' => 'ՉԱԴ',
    'CHANNEL ISLAND UK' => 'ՆՈՐՄԱՆԴՅԱՆ ԿՂԶԻՆԵՐ ՄԹ',
    'CHILE' => 'ՉԻԼԻ',
    'CHINA' => 'ՉԻՆԱՍՏԱՆ',
    'CHRISTMAS ISLAND' => 'ԾՆՆԴՅԱՆ ԿՂԶԻ',
    'COCOS (KEELING) ISLAND' => 'ԿՈԿՈՍՅԱՆ (ՔԻԼԻՆԳ) ԿՂԶԻՆԵՐ',
    'COLOMBIA' => 'ԿՈԼՈՒՄԲԻԱ',
    'COMORO ISLANDS' => 'ԿՈՄՈՐՅԱՆ ԿՂԶԻՆԵՐ',
    'CONGO' => 'ԿՈՆԳՈ',
    'CONGO KINSHASA' => 'ԿՈՆԳՈՅԻ ԴԵՄՈԿՐԱՏԱԿԱՆ ՀԱՆՐԱՊԵՏՈՒԹՅՈՒՆ',
    'COOK ISLANDS' => 'ԿՈՒԿԻ ԿՂԶԻՆԵՐ',
    'COSTA RICA' => 'ԿՈՍՏԱ ՌԻԿԱ',
    'CROATIA' => 'ԽՈՐՎԱԹԻԱ',
    'CUBA' => 'ԿՈՒԲԱ',
    'CURACAO' => 'ԿՅՈՒՐԱՍԱՈ',
    'CYPRUS' => 'ԿԻՊՐՈՍ',
    'CZECH REPUBLIC' => 'ՉԵԽԻԱ',
    'DAHOMEY' => 'ԴԱՀՈՄԵԱ',
    'DENMARK' => 'ԴԱՆԻԱ',
    'DJIBOUTI' => 'ՋԻԲՈՒԹԻ',
    'DOMINICA' => 'ԴՈՄԻՆԻԿԱ',
    'DOMINICAN REPUBLIC' => 'ԴՈՄԻՆԻԿՅԱՆ ՀԱՆՐԱՊԵՏՈՒԹՅՈՒՆ',
    'DUBAI' => 'ԴՈՒԲԱՅ',
    'ECUADOR' => 'ԷԿՎԱԴՈՐ',
    'EGYPT' => 'ԵԳԻՊՏՈՍ',
    'EL SALVADOR' => 'ՍԱԼՎԱԴՈՐ',
    'EQUATORIAL GUINEA' => 'ՀԱՍԱՐԱԿԱԾԱՅԻՆ ԳՎԻՆԵԱ',
    'ESTONIA' => 'ԷՍՏՈՆԻԱ',
    'ETHIOPIA' => 'ԵԹՈՎՊԻԱ',
    'FAEROE ISLANDS' => 'ՖԱՐԵՐՅԱՆ ԿՂԶԻՆԵՐ',
    'FALKLAND ISLANDS' => 'ՖՈԼԿԼԱՆԴՅԱՆ ԿՂԶԻՆԵՐ',
    'FIJI' => 'ՖԻՋԻ',
    'FINLAND' => 'ՖԻՆԼԱՆԴԻԱ',
    'FRANCE' => 'ՖՐԱՆՍԻԱ',
    'FRENCH GUIANA' => 'ՖՐԱՆՍԻԱԿԱՆ ԳՎԻԱՆԱ',
    'FRENCH POLYNESIA' => 'ՖՐԱՆՍԻԱԿԱՆ ՊՈԼԻՆԵԶԻԱ',
    'GABON' => 'ԳԱԲՈՆ',
    'GAMBIA' => 'ԳԱՄԲԻԱ',
    'GEORGIA' => 'ՎՐԱՍՏԱՆ',
    'GERMANY' => 'ԳԵՐՄԱՆԻԱ',
    'GHANA' => 'ԳԱՆԱ',
    'GIBRALTAR' => 'ՋԻԲՐԱԼԹԱՐ',
    'GREECE' => 'ՀՈՒՆԱՍՏԱՆ',
    'GREENLAND' => 'ԳՐԵՆԼԱՆԴԻԱ',
    'GUADELOUPE' => 'ԳՎԱԴԵԼՈՒՊԱ',
    'GUAM' => 'ԳՈՒԱՄ',
    'GUATEMALA' => 'ԳՎԱՏԵՄԱԼԱ',
    'GUINEA' => 'ԳՎԻՆԵԱ',
    'GUYANA' => 'ԳԱՅԱՆԱ',
    'HAITI' => 'ՀԱՅԻԹԻ',
    'HONDURAS' => 'ՀՈՆԴՈՒՐԱՍ',
    'HONG KONG' => 'ՀՈՆԿՈՆԳ',
    'HUNGARY' => 'ՀՈՒՆԳԱՐԻԱ',
    'ICELAND' => 'ԻՍԼԱՆԴԻԱ',
    'IFNI' => 'ԻՖՆԻ',
    'INDIA' => 'ՀՆԴԿԱՍՏԱՆ',
    'INDONESIA' => 'ԻՆԴՈՆԵԶԻԱ',
    'IRAN' => 'ԻՐԱՆ',
    'IRAQ' => 'ԻՐԱՔ',
    'IRELAND' => 'ԻՌԼԱՆԴԻԱ',
    'ISRAEL' => 'ԻՍՐԱՅԵԼ',
    'ITALY' => 'ԻՏԱԼԻԱ',
    'IVORY COAST' => 'ԿՈՏ Դ\'ԻՎՈՒԱՐ',
    'JAMAICA' => 'ՃԱՄԱՅԿԱ',
    'JAPAN' => 'ՃԱՊՈՆԻԱ',
    'JORDAN' => 'ՀՈՐԴԱՆԱՆ',
    'KAZAKHSTAN' => 'ՂԱԶԱԽՍՏԱՆ',
    'KENYA' => 'ՔԵՆԻԱ',
    'KOREA' => 'ԿՈՐԵԱ',
    'KOREA, SOUTH' => 'ՀԱՐԱՎԱՅԻՆ ԿՈՐԵԱ',
    'KUWAIT' => 'ՔՈՒՎԵՅԹ',
    'KYRGYZSTAN' => 'ՂՐՂԶՍՏԱՆ',
    'LAOS' => 'ԼԱՈՍ',
    'LATVIA' => 'ԼԱՏՎԻԱ',
    'LEBANON' => 'ԼԻԲԱՆԱՆ',
    'LEEWARD ISLANDS' => 'ՀՈՂՄԱԶԵՐԾ ԿՂԶԻՆԵՐ',
    'LESOTHO' => 'ԼԵՍՈԹՈ',
    'LIBYA' => 'ԼԻԲԻԱ',
    'LIECHTENSTEIN' => 'ԼԻԽՏԵՆՇՏԱՅՆ',
    'LITHUANIA' => 'ԼԻՏՎԱ',
    'LUXEMBOURG' => 'ԼՅՈՒՔՍԵՄԲՈՒՐԳ',
    'MACAO' => 'ՄԱԿԱՈ',
    'MACEDONIA' => 'ՄԱԿԵԴՈՆԻԱ',
    'MADAGASCAR' => 'ՄԱԴԱԳԱՍԿԱՐ',
    'MALAWI' => 'ՄԱԼԱՎԻ',
    'MALAYSIA' => 'ՄԱԼԱՅԶԻԱ',
    'MALDIVES' => 'ՄԱԼԴԻՎՆԵՐ',
    'MALI' => 'ՄԱԼԻ',
    'MALTA' => 'ՄԱԼԹԱ',
    'MARTINIQUE' => 'ՄԱՐՏԻՆԻԿԱ',
    'MAURITANIA' => 'ՄԱՎՐԻՏԱՆԻԱ',
    'MAURITIUS' => 'ՄԱՎՐԻԿԻՈՍ',
    'MELANESIA' => 'ՄԵԼԱՆԵԶԻԱ',
    'MEXICO' => 'ՄԵՔՍԻԿԱ',
    'MOLDOVIA' => 'ՄՈԼԴՈՎԱ',
    'MONACO' => 'ՄՈՆԱԿՈ',
    'MONGOLIA' => 'ՄՈՆՂՈԼԻԱ',
    'MOROCCO' => 'ՄԱՐՈԿՈ',
    'MOZAMBIQUE' => 'ՄՈԶԱՄԲԻԿ',
    'MYANAMAR' => 'ՄՅԱՆՄԱՐ',
    'NAMIBIA' => 'ՆԱՄԻԲԻԱ',
    'NEPAL' => 'ՆԵՊԱԼ',
    'NETHERLANDS' => 'ՆԻԴԵՐԼԱՆԴՆԵՐ',
    'NETHERLANDS ANTILLES' => 'ՆԻԴԵՐԼԱՆԴԱԿԱՆ ԱՆՏԻԼՆԵՐ',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'ՆԻԴԵՐԼԱՆԴՆԵՐԻ ՓՈՔՐ ԱՆՏԻԼՅԱՆ ԿՂԶԻՆԵՐԻ ՍԱՀՄԱՆԱՄԵՋ ԳՈՏԻ',
    'NEW CALADONIA' => 'ՆՈՐ ԿԱԼԵԴՈՆԻԱ',
    'NEW HEBRIDES' => 'ՆՈՐ ՀԻԲՐԻԴՆԵՐ',
    'NEW ZEALAND' => 'ՆՈՐ ԶԵԼԱՆԴԻԱ',
    'NICARAGUA' => 'ՆԻԿԱՐԱԳՈՒԱ',
    'NIGER' => 'ՆԻԳԵՐ',
    'NIGERIA' => 'ՆԻԳԵՐԻԱ',
    'NORFOLK ISLAND' => 'ՆՈՐՖՈԼՔ ԿՂԶԻ',
    'NORWAY' => 'ՆՈՐՎԵԳԻԱ',
    'OMAN' => 'ՕՄԱՆ',
    'OTHER' => 'OTHER',
    'PACIFIC ISLAND' => 'ԽԱՂԱՂ ԿՂԶԻ',
    'PAKISTAN' => 'ՊԱԿԻՍՏԱՆ',
    'PANAMA' => 'ՊԱՆԱՄԱ',
    'PAPUA NEW GUINEA' => 'ՊԱՊՈՒԱ ՆՈՐ ԳՎԻՆԵԱ',
    'PARAGUAY' => 'ՊԱՐԱԳՎԱՅ',
    'PERU' => 'ՊԵՐՈՒ',
    'PHILIPPINES' => 'ՖԻԼԻՊԻՆՆԵՐ',
    'POLAND' => 'ԼԵՀԱՍՏԱՆ',
    'PORTUGAL' => 'ՊՈՐՏՈՒԳԱԼԻԱ',
    'PORTUGUESE TIMOR' => 'Արևելյան Թիմորի',
    'PUERTO RICO' => 'ՊՈՒԵՐՏՈ ՌԻԿՈ',
    'QATAR' => 'ՔԱՏԱՐ',
    'REPUBLIC OF BELARUS' => 'ԲԵԼԱՌՈՒՍ',
    'REPUBLIC OF SOUTH AFRICA' => 'ՀԱՐԱՎԱՖՐԻԿՅԱՆ ՀԱՆՐԱՊԵՏՈՒԹՅՈՒՆ',
    'REUNION' => 'ՌԵՅՈՒՆԻՈՆ',
    'ROMANIA' => 'ՌՈՒՄԻՆԻԱ',
    'RUSSIA' => 'ՌՈՒՍԱՍՏԱՆ',
    'RWANDA' => 'ՌՈՒԱՆԴԱ',
    'RYUKYU ISLANDS' => 'ՌՅՈՒԿՅՈՒ ԿՂԶԻՆԵՐ',
    'SABAH' => 'ՍԱԲԱՀ',
    'SAN MARINO' => 'ՍԱՆ ՄԱՐԻՆՈ',
    'SAUDI ARABIA' => 'ՍԱՈՒԴՅԱՆ ԱՐԱԲԻԱ',
    'SENEGAL' => 'ՍԵՆԵԳԱԼ',
    'SERBIA' => 'ՍԵՐԲԻԱ',
    'SEYCHELLES' => 'ՍԵՅՇԵԼՆԵՐ',
    'SIERRA LEONE' => 'ՍԻԵՐԱ ԼԵՈՆԵ',
    'SINGAPORE' => 'ՍԻՆԳԱՊՈՒՐ',
    'SLOVAKIA' => 'ՍԼՈՎԱԿԻԱ',
    'SLOVENIA' => 'ՍԼՈՎԵՆԻԱ',
    'SOMALILIAND' => 'ՍՈՄԱԼԻԼԵՆԴ',
    'SOUTH AFRICA' => 'ՀԱՐԱՎԱՖՐԻԿՅԱՆ ՀԱՆՐԱՊԵՏՈՒԹՅՈՒՆ',
    'SOUTH YEMEN' => 'ՀԱՐԱՎԱՅԻՆ ԵՄԵՆ',
    'SPAIN' => 'ԻՍՊԱՆԻԱ',
    'SPANISH SAHARA' => 'ԻՍՊԱՆԱԿԱՆ ՍԱՀԱՐԱ',
    'SRI LANKA' => 'ՇՐԻ ԼԱՆԿԱ',
    'ST. KITTS AND NEVIS' => 'ՍԵՆԹ ՔԻԹՍ ԵՎ ՆԵՎԻՍ',
    'ST. LUCIA' => 'ՍԵՆՏ ԼՅՈՒՍԻԱ',
    'SUDAN' => 'ՍՈՒԴԱՆ',
    'SURINAM' => 'ՍՈՒՐԻՆԱՄ',
    'SW AFRICA' => 'ՀԱՐԱՎ-ԱՐԵՎՄՏՅԱՆ ԱՖՐԻԿԱ',
    'SWAZILAND' => 'ՍՎԱԶԻԼԵՆԴ',
    'SWEDEN' => 'ՇՎԵԴԻԱ',
    'SWITZERLAND' => 'ՇՎԵՅՑԱՐԻԱ',
    'SYRIA' => 'ՍԻՐԻԱ',
    'TAIWAN' => 'ԹԱՅՎԱՆ',
    'TAJIKISTAN' => 'ՏԱՋԻԿՍՏԱՆ',
    'TANZANIA' => 'ՏԱՆԶԱՆԻԱ',
    'THAILAND' => 'ԹԱԻԼԱՆԴ',
    'TONGA' => 'ՏՈՆԳԱ',
    'TRINIDAD' => 'ՏՐԻՆԻԴԱԴ',
    'TUNISIA' => 'ԹՈՒՆԻՍ',
    'TURKEY' => 'ԹՈՒՐՔԻԱ',
    'UGANDA' => 'ՈՒԳԱՆԴԱ',
    'UKRAINE' => 'ՈՒԿՐԱԻՆԱ',
    'UNITED ARAB EMIRATES' => 'ԱՐԱԲԱԿԱՆ ՄԻԱՑՅԱԼ ԷՄԻՐՈՒԹՅՈՒՆՆԵՐ',
    'UNITED KINGDOM' => 'ՄԻԱՑՅԱԼ ԹԱԳԱՎՈՐՈՒԹՅՈՒՆ',
    'URUGUAY' => 'ՈՒՐՈՒԳՎԱՅ',
    'US PACIFIC ISLAND' => 'ՄԻԱՑՅԱԼ ՆԱՀԱՆԳՆԵՐ ԽԱՂԱՂ ՕՎԿԻԱՆՈՍՅԱՆ ԿՂԶԻ',
    'US VIRGIN ISLANDS' => 'ԱՄԵՐԻԿՅԱՆ ՎԻՐՋԻՆՅԱՆ ԿՂԶԻՆԵՐ',
    'USA' => 'ԱՄՆ',
    'UZBEKISTAN' => 'ՈՒԶԲԵԿՍՏԱՆ',
    'VANUATU' => 'ՎԱՆՈՒԱՏՈՒ',
    'VATICAN CITY' => 'ՎԱՏԻԿԱՆ',
    'VENEZUELA' => 'ՎԵՆԵՍՈՒԵԼԱ',
    'VIETNAM' => 'ՎԻԵՏՆԱՄ',
    'WAKE ISLAND' => 'ՈՒԵՅՔ ԿՂԶԻ',
    'WEST INDIES' => 'ՎԵՍՏ ԻՆԴԻԱ',
    'WESTERN SAHARA' => 'ԱՐԵՎՄՏՅԱՆ ՍԱՀԱՐԱ',
    'YEMEN' => 'ԵՄԵՆ',
    'ZAIRE' => 'ԶԱԻՐ',
    'ZAMBIA' => 'ԶԱՄԲԻԱ',
    'ZIMBABWE' => 'ԶԻՄԲԱԲՎԵ',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'BIG-5 (Թայվան և Հոնկոնգ)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS կիրիլիցա)',
    'CP1252' => 'CP1252 (MS Արևմտյան Եվրոպա և Միացյալ Նահանգներ)',
    'EUC-CN' => 'EUC-CN (Պարզեցված չինարեն GB2312)',
    'EUC-JP' => 'EUC-JP (Unix ճապոներեն)',
    'EUC-KR' => 'EUC-KR (Կորեերեն)',
    'EUC-TW' => 'EUC-TW (Թայվաներեն)',
    'ISO-2022-JP' => 'ISO-2022-JP (Ճապոներեն)',
    'ISO-2022-KR' => 'ISO-2022-KR (Կորեերեն)',
    'ISO-8859-1' => 'ISO-8859-1 (Արևմտյան Եվրոպա և Միացյալ Նահանգներ)',
    'ISO-8859-2' => 'ISO-8859-2 (Կենտրոնական և Արևելյան Եվրոպա)',
    'ISO-8859-3' => 'ISO-8859-3 (Լատիներեն 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Լատիներեն 4)',
    'ISO-8859-5' => 'ISO-8859-5 (Կիրիլիցա)',
    'ISO-8859-6' => 'ISO-8859-6 (Արաբերեն)',
    'ISO-8859-7' => 'ISO-8859-7 (Հունարեն)',
    'ISO-8859-8' => 'ISO-8859-8 (Հրեերեն)',
    'ISO-8859-9' => 'ISO-8859-9 (Լատիներեն 9)',
    'ISO-8859-10' => 'ISO-8859-10 (Լատիներեն 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Լատիներեն 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Լատիներեն 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Լատիներեն 9)',
    'KOI8-R' => 'KOI8-R (Ռուսերեն Կիրիլիցա)',
    'KOI8-U' => 'KOI8-U (Ուկրաինական կիրիլիցա)',
    'SJIS' => 'SJIS (MS Ճապոներեն)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'Աֆրիկա/Ալժիր',
    'Africa/Luanda' => 'Աֆրիկա/Լուանդա',
    'Africa/Porto-Novo' => 'Աֆրիկա/Պորտո Նովո',
    'Africa/Gaborone' => 'Աֆրիկա/Գաբորոնե',
    'Africa/Ouagadougou' => 'Աֆրիկա/Ուագադուգու',
    'Africa/Bujumbura' => 'Աֆրիկա/Բուժումբուրա',
    'Africa/Douala' => 'Աֆրիկա/Դուալա',
    'Atlantic/Cape_Verde' => 'Ատլանտյան օվկ․/Կաբո Վերդե',
    'Africa/Bangui' => 'Աֆրիկա/Բանգի',
    'Africa/Ndjamena' => 'Աֆրիկա/Նջամենա',
    'Indian/Comoro' => 'Հնդկական օվկ․/Կոմորներ',
    'Africa/Kinshasa' => 'Աֆրիկա/Կինշասա',
    'Africa/Lubumbashi' => 'Աֆրիկա/Լուբումբաշի',
    'Africa/Brazzaville' => 'Աֆրիկա/Բրազավիլ',
    'Africa/Abidjan' => 'Աֆրիկա/Աբիջան',
    'Africa/Djibouti' => 'Աֆրիկա/Ջիբութի',
    'Africa/Cairo' => 'Աֆրիկա/Կահիրե',
    'Africa/Malabo' => 'Աֆրիկա/Մալաբո',
    'Africa/Asmera' => 'Աֆրիկա/Ասմարա',
    'Africa/Addis_Ababa' => 'Աֆրիկա/ Ադիս Աբեբա',
    'Africa/Libreville' => 'Աֆրիկա/Լիբրևիլ',
    'Africa/Banjul' => 'Աֆրիկա/Բանջուլ',
    'Africa/Accra' => 'Աֆրիկա/Ակրա',
    'Africa/Conakry' => 'Աֆրիկա/Կոնակրի',
    'Africa/Bissau' => 'Աֆրիկա/Բիսաու',
    'Africa/Nairobi' => 'Աֆրիկա/Նայրոբի',
    'Africa/Maseru' => 'Աֆրիկա/Մասերու',
    'Africa/Monrovia' => 'Աֆրիկա/Մոնրովիա',
    'Africa/Tripoli' => 'Աֆրիկա/Տրիպոլի',
    'Indian/Antananarivo' => 'Հնդկական օվկ․/Անտանանարիվո',
    'Africa/Blantyre' => 'Աֆրիկա/Բլանտայր',
    'Africa/Bamako' => 'Աֆրիկա/Բամակո',
    'Africa/Nouakchott' => 'Աֆրիկա/Նուակշոտ',
    'Indian/Mauritius' => 'Հնդկական օվկ․/Մավրիկիոս',
    'Indian/Mayotte' => 'Հնդկական օվկ․/Մայոտ',
    'Africa/Casablanca' => 'Աֆրիկա/Կասաբլանկա',
    'Africa/El_Aaiun' => 'Աֆրիկա/Էլ-Այուն',
    'Africa/Maputo' => 'Աֆրիկա/Մապուտու',
    'Africa/Windhoek' => 'Աֆրիկա/Վինդհուկ',
    'Africa/Niamey' => 'Աֆրիկա/Նիամեյ',
    'Africa/Lagos' => 'Աֆրիկա/Լագոս',
    'Indian/Reunion' => 'Հնդկական օվկ․/Ռեունիոն',
    'Africa/Kigali' => 'Աֆրիկա/Կիգալի',
    'Atlantic/St_Helena' => 'Ատլանտյան օվկ․/Ս․Հեղինեի կղ․',
    'Africa/Sao_Tome' => 'Աֆրիկա/Սան Տոմե',
    'Africa/Dakar' => 'Աֆրիկա/Դակար',
    'Indian/Mahe' => 'Հնդկական օվկ․/Մաէ',
    'Africa/Freetown' => 'Աֆրիկա/Ֆրիթաուն',
    'Africa/Mogadishu' => 'Աֆրիկա/Մոգադիշո',
    'Africa/Johannesburg' => 'Աֆրիկա/Յոհաննեսբուրգ',
    'Africa/Khartoum' => 'Աֆրիկա/Խարթում',
    'Africa/Mbabane' => 'Աֆրիկա/Մբաբանե',
    'Africa/Dar_es_Salaam' => 'Աֆրիկա/Դար էս Սալամ',
    'Africa/Lome' => 'Աֆրիկա/Լոմե',
    'Africa/Tunis' => 'Աֆրիկա/Թունիս',
    'Africa/Kampala' => 'Աֆրիկա/Կամպալա',
    'Africa/Lusaka' => 'Աֆրիկա/Լուսակա',
    'Africa/Harare' => 'Աֆրիկա/Հարարե',
    'Antarctica/Casey' => 'Անտարկտիդա/Քեյսի',
    'Antarctica/Davis' => 'Անտարկտիդա/Դեվիս',
    'Antarctica/Mawson' => 'Անտարկտիդա/Մոուսոն',
    'Indian/Kerguelen' => 'Հնդկական օվկ․/Կերգելեն կղզ․',
    'Antarctica/DumontDUrville' => 'Անտարկտիդա/Դյումոն դ\'Յուրվիլ',
    'Antarctica/Syowa' => 'Անտարկտիդա/Սյովա',
    'Antarctica/Vostok' => 'Անտարկտիդա/Վոստոկ',
    'Antarctica/Rothera' => 'Անտարկտիդա/Ռոթերա',
    'Antarctica/Palmer' => 'Անտարկտիդա/Պալմեր',
    'Antarctica/McMurdo' => 'Անտարկտիդա/Մակ Մուրդո',
    'Asia/Kabul' => 'Ասիա/Քաբուլ',
    'Asia/Yerevan' => 'Ասիա/Երևան',
    'Asia/Baku' => 'Ասիա/Բաքու',
    'Asia/Bahrain' => 'Ասիա/Բահրեյն',
    'Asia/Dhaka' => 'Ասիա/Դաքա',
    'Asia/Thimphu' => 'Ասիա/Թհիմփու',
    'Indian/Chagos' => 'Հնդկական օվկ․/Չագոս',
    'Asia/Brunei' => 'Ասիա/Բրունեյ',
    'Asia/Rangoon' => 'Ասիա/Ռանգուն',
    'Asia/Phnom_Penh' => 'Ասիա/Փնոմպեն',
    'Asia/Beijing' => 'Ասիա/Բեյջին',
    'Asia/Harbin' => 'Ասիա/Խարբին',
    'Asia/Shanghai' => 'Ասիա/Շանհայ',
    'Asia/Chongqing' => 'Ասիա/Չունցին',
    'Asia/Urumqi' => 'Ասիա/Ուրումչի',
    'Asia/Kashgar' => 'Ասիա/Կաշգար',
    'Asia/Hong_Kong' => 'Ասիա/Հոնկոնգ',
    'Asia/Taipei' => 'Ասիա/Թայպեյ',
    'Asia/Macau' => 'Ասիա/Մակաո',
    'Asia/Nicosia' => 'Ասիա/Նիկոսիա',
    'Asia/Tbilisi' => 'Ասիա/Թբիլիսի',
    'Asia/Dili' => 'Ասիա/Դիլի',
    'Asia/Calcutta' => 'Ասիա/Կալկաթա',
    'Asia/Jakarta' => 'Ասիա/Ջակարտա',
    'Asia/Pontianak' => 'Ասիա/Պոնտիանակ',
    'Asia/Makassar' => 'Ասիա/Մակասար',
    'Asia/Jayapura' => 'Ասիա/Ջայապուրա',
    'Asia/Tehran' => 'Ասիա/Թեհրան',
    'Asia/Baghdad' => 'Ասիա/Բաղդադ',
    'Asia/Jerusalem' => 'Ասիա/Երուսաղեմ',
    'Asia/Tokyo' => 'Ասիա/Տոկիո',
    'Asia/Amman' => 'Ասիա/Ամման',
    'Asia/Almaty' => 'Ասիա/Ալմաթի',
    'Asia/Qyzylorda' => 'Ասիա/Կզըլ-Օրդա',
    'Asia/Aqtobe' => 'Ասիա/Աքտոբե',
    'Asia/Aqtau' => 'Ասիա/Աքտաու',
    'Asia/Oral' => 'Ասիա/Օրալ',
    'Asia/Bishkek' => 'Ասիա/Բիշքեկ',
    'Asia/Seoul' => 'Ասիա/Սեուլ',
    'Asia/Pyongyang' => 'Ասիա/Փենյան',
    'Asia/Kuwait' => 'Ասիա/Քուվեյթ',
    'Asia/Vientiane' => 'Ասիա/Վիենտյան',
    'Asia/Beirut' => 'Ասիա/Բեյրութ',
    'Asia/Kuala_Lumpur' => 'Ասիա/Կուալա Լումպուր',
    'Asia/Kuching' => 'Ասիա/Կուչինգ',
    'Indian/Maldives' => 'Հնդկական օվկ․/Մալդիվներ',
    'Asia/Hovd' => 'Ասիա/Հովդ',
    'Asia/Ulaanbaatar' => 'Ասիա/Ուլան Բատոր',
    'Asia/Choibalsan' => 'Ասիա/Չոիբալսան',
    'Asia/Katmandu' => 'Ասիա/Կատմանդու',
    'Asia/Muscat' => 'Ասիա/Մասկատ',
    'Asia/Karachi' => 'Ասիա/Կարաչի',
    'Asia/Gaza' => 'Ասիա/Գազա',
    'Asia/Manila' => 'Ասիա/Մանիլա',
    'Asia/Qatar' => 'Ասիա/Քատար',
    'Asia/Riyadh' => 'Ասիա/Ալ-Ռիադ',
    'Asia/Singapore' => 'Ասիա/Սինգապուր',
    'Asia/Colombo' => 'Ասիա/Կոլոմբո',
    'Asia/Damascus' => 'Ասիա/Դամասկոս',
    'Asia/Dushanbe' => 'Ասիա/Դուշամբե',
    'Asia/Bangkok' => 'Ասիա/Բանգկոկ',
    'Asia/Ashgabat' => 'Ասիա/Աշխաբադ',
    'Asia/Dubai' => 'Ասիա/Դուբայ',
    'Asia/Samarkand' => 'Ասիա/Սամարղանդ',
    'Asia/Tashkent' => 'Ասիա/Տաշքենդ',
    'Asia/Saigon' => 'Ասիա/Սայգոն',
    'Asia/Aden' => 'Ասիա/Ադեն',
    'Australia/Darwin' => 'Ավստրալիա/Դարվին',
    'Australia/Perth' => 'Ավստրալիա/Փերթ',
    'Australia/Brisbane' => 'Ավստրալիա/Բրիսբեն',
    'Australia/Lindeman' => 'Ավստրալիա/Լինդեմեն',
    'Australia/Adelaide' => 'Ավստրալիա/Ադելաիդ',
    'Australia/Hobart' => 'Ավստրալիա/Հոբարդ',
    'Australia/Currie' => 'Ավստրալիա/Կյուրի',
    'Australia/Melbourne' => 'Ավստրալիա/Մելբուրն',
    'Australia/Sydney' => 'Ավստրալիա/Սիդնեյ',
    'Australia/Broken_Hill' => 'Ավստրալիա/Բրոքեն Հիլլ',
    'Indian/Christmas' => 'Հնդկական օվկ․/Ծննդյան կղ․',
    'Pacific/Rarotonga' => 'Խաղաղ օվկ․ գոտի/Ռարոտոնգա',
    'Indian/Cocos' => 'Հնդկական օվկ․/Կոկոսյան կղ․',
    'Pacific/Fiji' => 'Խաղաղ օվկ․ գոտի/Ֆիջի',
    'Pacific/Gambier' => 'Խաղաղ օվկ․ գոտի/Գամբյեր',
    'Pacific/Marquesas' => 'Խաղաղ օվկ․գոտի/Մարքիզյան կղ․',
    'Pacific/Tahiti' => 'Խաղաղ օվկ․գոտի/Թահիթի կղ․',
    'Pacific/Guam' => 'Խաղաղ օվկ․գոտի/Գուամ կղ․',
    'Pacific/Tarawa' => 'Խաղաղ օվկ․գոտի/Տարավա',
    'Pacific/Enderbury' => 'Խաղաղ օվկ․գոտի/Էնդերբերի',
    'Pacific/Kiritimati' => 'Խաղաղ օվկ․գոտի/Կիրիտիմատի',
    'Pacific/Saipan' => 'Խաղաղ օվկ․գոտի/Սայպան կղ․',
    'Pacific/Majuro' => 'Խաղաղ օվկ․գոտի/Մաջուրո',
    'Pacific/Kwajalein' => 'Խաղաղ օվկ․գոտի/Կվաջալեյն',
    'Pacific/Truk' => 'Խաղաղ օվկ․գոտի/Տրուկ',
    'Pacific/Pohnpei' => 'Խաղաղ օվկ․գոտի/Պոնպեի',
    'Pacific/Kosrae' => 'Խաղաղ օվկ․գոտի/Կոսրաե',
    'Pacific/Nauru' => 'Խաղաղ օվկ․գոտի/Նաուրու',
    'Pacific/Noumea' => 'Խաղաղ օվկ․գոտի/Նումեա',
    'Pacific/Auckland' => 'Խաղաղ օվկ․գոտի/Օքլենդ',
    'Pacific/Chatham' => 'Խաղաղ օվկ․գոտի/Չաթեմ կղ․',
    'Pacific/Niue' => 'Խաղաղ օվկ․գոտի/Նիուե կղ․',
    'Pacific/Norfolk' => 'Խաղաղ օվկ․գոտի/Նորֆոլկ կղ․',
    'Pacific/Palau' => 'Խաղաղ օվկ․գոտի/Պալաու',
    'Pacific/Port_Moresby' => 'Խաղաղ օվկ․գոտի/Պորտ Մորսբի',
    'Pacific/Pitcairn' => 'Խաղաղ օվկ․գոտի/Պիտքերնյան կղ․',
    'Pacific/Pago_Pago' => 'Խաղաղ օվկ․գոտի/Պագո Պագո',
    'Pacific/Apia' => 'Խաղաղ օվկ․գոտի/Ապիա',
    'Pacific/Guadalcanal' => 'Խաղաղ օվկ․գոտի/Գուադալկանալ',
    'Pacific/Fakaofo' => 'Խաղաղ օվկ․գոտի/Ֆակաոֆո',
    'Pacific/Tongatapu' => 'Խաղաղ օվկ․գոտի/Տոնգատապու',
    'Pacific/Funafuti' => 'Խաղաղ օվկ․գոտի/Ֆունաֆուտի',
    'Pacific/Johnston' => 'Խաղաղ օվկ․ գոտի/Ջոնստոն',
    'Pacific/Midway' => 'Խաղաղ օվկ․գոտի/Միդուեյ կղ․',
    'Pacific/Wake' => 'Խաղաղ օվկ․գոտի/Ուեյք',
    'Pacific/Efate' => 'Խաղաղ օվկ․գոտի/Էֆատե',
    'Pacific/Wallis' => 'Խաղաղ օվկ․գոտի/Վոլիս',
    'Europe/London' => 'Եվրոպա/Լոնդոն',
    'Europe/Dublin' => 'Եվրոպա/Դուբլին',
    'WET' => 'Արևմտյան Եվրոպայի ժամանակային գոտի',
    'CET' => 'Կենտրանական Եվրոպայի ժամանակային գոտի',
    'MET' => 'Միջեվրոպական ժամանակային գոտի',
    'EET' => 'Արևելյան Եվրոպայի ժամանակային գոտի',
    'Europe/Tirane' => 'Եվրոպա/Տիրանա',
    'Europe/Andorra' => 'Եվրոպա/Անդորա',
    'Europe/Vienna' => 'Եվրոպա/Վիեննա',
    'Europe/Minsk' => 'Եվրոպա/Մինսկ',
    'Europe/Brussels' => 'Եվրոպա/Բրյուսել',
    'Europe/Sofia' => 'Եվրոպա/Սոֆիա',
    'Europe/Prague' => 'Եվրոպա/Պրահա',
    'Europe/Copenhagen' => 'Եվրոպա/Կոպենհագեն',
    'Atlantic/Faeroe' => 'Ատլանտյան օվկ․/Ֆարերյան կղ․',
    'America/Danmarkshavn' => 'Ամերիկա/Դանմարկսհավն',
    'America/Scoresbysund' => 'Ամերիկա/Սկորսբիսուն',
    'America/Godthab' => 'Ամերիկա/Գոտխոբ',
    'America/Thule' => 'Ամերիկա/Տելե',
    'Europe/Tallinn' => 'Եվրոպա/Տալլին',
    'Europe/Helsinki' => 'Եվրոպա/Հելսինկի',
    'Europe/Paris' => 'Եվրոպա/Փարիզ',
    'Europe/Berlin' => 'Եվրոպա/Բեռլին',
    'Europe/Gibraltar' => 'Եվրոպա/Ջիբրալթար',
    'Europe/Athens' => 'Եվրոպա/Աթենք',
    'Europe/Budapest' => 'Եվրոպա/Բուդապեշտ',
    'Atlantic/Reykjavik' => 'Ատլանտյան օվկ․/Ռեյկյավիկ',
    'Europe/Rome' => 'Եվրոպա/Հռոմ',
    'Europe/Riga' => 'Եվրոպա/Ռիգա',
    'Europe/Vaduz' => 'Եվրոպա/Վադուց',
    'Europe/Vilnius' => 'Եվրոպա/Վիլնյուս',
    'Europe/Luxembourg' => 'Եվրոպա/Լյուքսեմբուրգ',
    'Europe/Malta' => 'Եվրոպա/Մալթա',
    'Europe/Chisinau' => 'Եվրոպա/Քիշնև',
    'Europe/Monaco' => 'Եվրոպա/Մոնակո',
    'Europe/Amsterdam' => 'Եվրոպա/Ամստերդամ',
    'Europe/Oslo' => 'Եվրոպա/Օսլո',
    'Europe/Warsaw' => 'Եվրոպա/Վարշավա',
    'Europe/Lisbon' => 'Եվրոպա/Լիսաբոն',
    'Atlantic/Azores' => 'Ատլանտյան օվկ․/Ազորյան կղ․',
    'Atlantic/Madeira' => 'Ատլանտյան օվկ․/Մադեյրա',
    'Europe/Bucharest' => 'Եվրոպա/Բուխարեստ',
    'Europe/Kaliningrad' => 'Եվրոպա/Կալինինգրադ',
    'Europe/Moscow' => 'Եվրոպա/Մոսկվա',
    'Europe/Samara' => 'Եվրոպա/Սամարա',
    'Asia/Yekaterinburg' => 'Ասիա/Եկատերինբուրգ',
    'Asia/Omsk' => 'Ասիա/Օմսկ',
    'Asia/Novosibirsk' => 'Ասիա/Նովոսիբիրսկ',
    'Asia/Krasnoyarsk' => 'Ասիա/Կրասնոյարսկ',
    'Asia/Irkutsk' => 'Ասիա/Իրկուտսկ',
    'Asia/Yakutsk' => 'Ասիա/Յակուտսկ',
    'Asia/Vladivostok' => 'Ասիա/Վլադիվոստոկ',
    'Asia/Sakhalin' => 'Ասիա/Սախալին',
    'Asia/Magadan' => 'Ասիա/Մագադան',
    'Asia/Kamchatka' => 'Ասիա/Կամչատկա',
    'Asia/Anadyr' => 'Ասիա/Անադիր',
    'Europe/Belgrade' => 'Եվրոպա/Բելգրադ',
    'Europe/Madrid' => 'Եվրոպա/Մադրիդ',
    'Africa/Ceuta' => 'Աֆրիկա/Սեուտա',
    'Atlantic/Canary' => 'Ատլանտյան օվկ․/ Կանարյան կղ․',
    'Europe/Stockholm' => 'Եվրոպա/Ստոկհոլմ',
    'Europe/Zurich' => 'Եվրոպա/Ցյուրիխ',
    'Europe/Istanbul' => 'Եվրոպա/Ստամբուլ',
    'Europe/Kiev' => 'Եվրոպա/Կիև',
    'Europe/Uzhgorod' => 'Եվրոպա/Ուժգորոդ',
    'Europe/Zaporozhye' => 'Եվրոպա/Զապորոժիե',
    'Europe/Simferopol' => 'Եվրոպա/Սիմֆերոպոլ',
    'America/New_York' => 'Ամերիկա/Նյու Յորք',
    'America/Chicago' => 'Ամերիկա/Չիկագո',
    'America/North_Dakota/Center' => 'Ամերիկա/Հյուսիսային Դակոտա',
    'America/Denver' => 'Ամերիկա/Դենվեր',
    'America/Los_Angeles' => 'Ամերիկա/Լոս Անջելես',
    'America/Juneau' => 'Ամերիկա/Ջունո ',
    'America/Yakutat' => 'Ամերիկա/Յակուտատ',
    'America/Anchorage' => 'Ամերիկա/Անքորեջ',
    'America/Nome' => 'Ամերիկա/Նոմե',
    'America/Adak' => 'Ամերիկա/Ադակ',
    'Pacific/Honolulu' => 'Խաղաղ օվկ․գոտի/Հոնոլուլու',
    'America/Phoenix' => 'Ամերիկա/Ֆինիքս',
    'America/Boise' => 'Ամերիկա/Բոյսե',
    'America/Indiana/Indianapolis' => 'Ամերիկա/Ինդիանա/Ինդիանապոլիս',
    'America/Indiana/Marengo' => 'Ամերիկա/Ինդիանա/Մարենգո',
    'America/Indiana/Knox' => 'Ամերիկա/Ինդիանա/Կնոքս',
    'America/Indiana/Vevay' => 'Ամերիկա/Ինդիանա/Վեվայ',
    'America/Kentucky/Louisville' => 'Ամերիկա/Կենտուկի/Լուիսվիլ',
    'America/Kentucky/Monticello' => 'Ամերիկա/Կենտուկի/Մոնտիսելո',
    'America/Detroit' => 'Ամերիկա/Դետրոյթ',
    'America/Menominee' => 'Ամերիկա/Մենոմինի',
    'America/St_Johns' => 'Ամերիկա/Սենթ Ջոնս',
    'America/Goose_Bay' => 'Ամերիկա/Գուզ Բեյ',
    'America/Halifax' => 'Ամերիկա/Հալիֆաքս',
    'America/Glace_Bay' => 'Ամերիկա/Գլայս Բեյ',
    'America/Montreal' => 'Ամերիկա/Մոնրեալ',
    'America/Toronto' => 'Ամերիկա/Տորոնտո',
    'America/Thunder_Bay' => 'Ամերիկա/Տանդեր Բեյ',
    'America/Nipigon' => 'Ամերիկա/Նիպիգոն',
    'America/Rainy_River' => 'Ամերիկա/Րեյնի Րիվեր',
    'America/Winnipeg' => 'Ամերիկա/Վիննիպեգ',
    'America/Regina' => 'Ամերիկա/Ռեջայնա',
    'America/Swift_Current' => 'Ամերիկա/Սվոֆտ Կարենտ',
    'America/Edmonton' => 'Ամերիկա/Էդմոնտոն',
    'America/Vancouver' => 'Ամերիկա/Վանկուվեր կղ․',
    'America/Dawson_Creek' => 'Ամերիկա/Դաուսոն Կրիկ',
    'America/Pangnirtung' => 'Ամերիկա/Պանգնիտունգ',
    'America/Iqaluit' => 'Ամերիկա/Իքալուիտ',
    'America/Coral_Harbour' => 'Ամերիկա/Կորալ-Հարբոր',
    'America/Rankin_Inlet' => 'Ամերիկա/Ռանկին Ինլետ',
    'America/Cambridge_Bay' => 'Ամերիկա/Քեմբրիջի ծովածոցը',
    'America/Yellowknife' => 'Ամերիկա/Յելոու Նայֆ',
    'America/Inuvik' => 'Ամերիկա/Ինուվիկ',
    'America/Whitehorse' => 'Ամերիկա/Ուայթհորս',
    'America/Dawson' => 'Ամերիկա/Դոուսոն',
    'America/Cancun' => 'Ամերիկա/Կանկուն',
    'America/Merida' => 'Ամերիկա/Մերիդա',
    'America/Monterrey' => 'Ամերիկա/Մոնտերեյ',
    'America/Mexico_City' => 'Ամերիկա/Մեխիկո',
    'America/Chihuahua' => 'Ամերիկա/Չիխուախուա',
    'America/Hermosillo' => 'Ամերիկա/Հերմոսիլիո',
    'America/Mazatlan' => 'Ամերիկա/Մասատլան',
    'America/Tijuana' => 'Ամերիկա/Տիգուանա',
    'America/Anguilla' => 'Ամերիկա/Անգիլիա',
    'America/Antigua' => 'Ամերիկա/Անտիգուա',
    'America/Nassau' => 'Ամերիկա/Նասաու',
    'America/Barbados' => 'Ամերիկա/Բարբադոս',
    'America/Belize' => 'Ամերիկա/Բելիզ',
    'Atlantic/Bermuda' => 'Ատլանտյան օվկ․/Բերմուդյան կղ․',
    'America/Cayman' => 'Ամերիկա/Կայմանյան կղ․',
    'America/Costa_Rica' => 'Ամերիկա/Կոստա Ռիկա',
    'America/Havana' => 'Ամերիկա/Հավանա',
    'America/Dominica' => 'Ամերիկա/Դոմինիկա',
    'America/Santo_Domingo' => 'Ամերիկա/Սանտո Դոմինգո',
    'America/El_Salvador' => 'Ամերիկա/Սան Սալվադոր',
    'America/Grenada' => 'Ամերիկա/Գրենադա',
    'America/Guadeloupe' => 'Ամերիկա/Գվադելուպե',
    'America/Guatemala' => 'Ամերիկա/Գվատեմալա',
    'America/Port-au-Prince' => 'Ամերիկա/Պորտ-օ-Պրենս',
    'America/Tegucigalpa' => 'Ամերիկա/Տեգուսիգալպա',
    'America/Jamaica' => 'Ամերիկա/Ջամայկա',
    'America/Martinique' => 'Ամերիկա/Մարտինիկ',
    'America/Montserrat' => 'Ամերիկա/Մոնտսերատ',
    'America/Managua' => 'Ամերիկա/Մանագուա',
    'America/Panama' => 'Ամերիկա/Պանամա',
    'America/Puerto_Rico' => 'Ամերիկա/Պուերտո Ռիկո',
    'America/St_Kitts' => 'Ամերիկա/Սենտ Կիտս',
    'America/St_Lucia' => 'Ամերիկա/Սենտ Լյուսիա',
    'America/Miquelon' => 'Ամերիկա/Միքելոն',
    'America/St_Vincent' => 'Ամերիկա/Սենտ Վինսենտ',
    'America/Grand_Turk' => 'Ամերիկա/Գրանդ Տուրկ',
    'America/Tortola' => 'Ամերիկա/Տորտոլա',
    'America/St_Thomas' => 'Ամերիկա/Սենտ Թոմաս',
    'America/Argentina/Buenos_Aires' => 'Ամերիկա/Արգենտինա/Բուենոս Այրես',
    'America/Argentina/Cordoba' => 'Ամերիկա/Արգենտինա/Կորդովա',
    'America/Argentina/Tucuman' => 'Ամերիկա/Արգենտինա/Տուկուման',
    'America/Argentina/La_Rioja' => 'Ամերիկա/Արգենտինա/Լա Ռիոխա',
    'America/Argentina/San_Juan' => 'Ամերիկա/Արգենտինա/Սան Խուան',
    'America/Argentina/Jujuy' => 'Ամերիկա/Արգենտինա/Ջուջույ',
    'America/Argentina/Catamarca' => 'Ամերիկա/Արգենտինա/Կատամարկա',
    'America/Argentina/Mendoza' => 'Ամերիկա/Արգենտինա/Մենդոսա',
    'America/Argentina/Rio_Gallegos' => 'Ամերիկա/Արգենտինա/Ռիո Գալեգոս',
    'America/Argentina/Ushuaia' => 'Ամերիկա/Արգենտինա/Ուշուայա',
    'America/Aruba' => 'Ամերիկա/Արուբա',
    'America/La_Paz' => 'Ամերիկա/Լա Պաս',
    'America/Noronha' => 'Ամերիկա/Նորոնյա',
    'America/Belem' => 'Ամերիկա/Բելեն',
    'America/Fortaleza' => 'Ամերիկա/Ֆորտալեզա',
    'America/Recife' => 'Ամերիկա/Ռեսիֆի',
    'America/Araguaina' => 'Ամերիկա/Արագուաինա',
    'America/Maceio' => 'Ամերիկա/Մասեյո',
    'America/Bahia' => 'Ամերիկա/Բաիա',
    'America/Sao_Paulo' => 'Ամերիկա/Սան Պաուլո',
    'America/Campo_Grande' => 'Ամերիկա/Կամպո Գրանդի',
    'America/Cuiaba' => 'Ամերիկա/Կուիյաբա',
    'America/Porto_Velho' => 'Ամերիկա/Պորտո Վելհո',
    'America/Boa_Vista' => 'Ամերիկա/Բոա Վիստա',
    'America/Manaus' => 'Ամերիկա/Մանաուս',
    'America/Eirunepe' => 'Ամերիկա/Էյրունեպե',
    'America/Rio_Branco' => 'Ամերիկա/Ռիո Բռանկո',
    'America/Santiago' => 'Ամերիկա/Սանտյագո',
    'Pacific/Easter' => 'Խաղաղ օվկ․ գոտի/Զատիկի կղ․',
    'America/Bogota' => 'Ամերիկա/Բոգոտա',
    'America/Curacao' => 'Ամերիկա/Կյուրասաո',
    'America/Guayaquil' => 'Ամերիկա/Գուայաքիլ',
    'Pacific/Galapagos' => 'Խաղաղ օվկ․գոտի/Գալապագոսյան կղ․',
    'Atlantic/Stanley' => 'Ատլանտյան օվկ․/Սթենլի',
    'America/Cayenne' => 'Ամերիկա/Կայեննա',
    'America/Guyana' => 'Ամերիկա/Գայանա',
    'America/Asuncion' => 'Ամերիկա/Ասունսյոն',
    'America/Lima' => 'Ամերիկա/Լիմա',
    'Atlantic/South_Georgia' => 'Ատլանտյան օվկ․/Հարավային Ջորջիա',
    'America/Paramaribo' => 'Ամերիկա/Պարամարիբո',
    'America/Port_of_Spain' => 'Ամերիկա/Պորտ օֆ Սպեյն',
    'America/Montevideo' => 'Ամերիկա/Մոնտեվիդեո',
    'America/Caracas' => 'Ամերիկա/Կարակաս',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'Գնալ հանդիպման',
    'IBMSmartCloud' => 'IBM SmartCloud',
    'Google' => 'Google',
    'Box' => 'Box.net',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Google կոնտակտներ',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Drive',
);
$app_list_strings['token_status'] = array(
    1 => 'Հարցում',
    2 => 'Մուտքի իրավունք',
    3 => 'Invalid',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Campaign',
    'email' => 'Email',
    'event' => 'Event',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Campaign',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Campaign',
    'email' => 'Email',
    'event' => 'Event',
    'system' => 'System',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Գիտելիքների բազա';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'ԳՇ - Բաժիններ';
$app_list_strings['aok_status_list']['Draft'] = 'Draft';
$app_list_strings['aok_status_list']['Expired'] = 'Expired';
$app_list_strings['aok_status_list']['In_Review'] = 'In Review';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Անձնական';
$app_list_strings['aok_status_list']['published_public'] = 'Հանրային';

$app_list_strings['moduleList']['FP_events'] = 'Իրադարձություններ';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Վայրեր';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Հրավիրված է';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Հրավիրված չէ';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Մասնակցել է';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Չի մասնակցել';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Accepted';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Declined';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Պատասխան չկա';

$app_strings['LBL_STATUS_EVENT'] = 'Հրավերի կարգավիճակ';
$app_strings['LBL_ACCEPT_STATUS'] = 'Ընդունել կարգավիճակ';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Ընտրել այս էջը';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Ընտրել բոլորը';
$app_strings['LBL_LISTVIEW_NONE'] = 'Կոծկել բոլորը';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Գործի իրադարձություններ';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Գործի նորություներ';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '========== Խնդրում ենք գրել պատասխանը այս տողից վերև ==========';

//aop
$app_list_strings['case_state_default_key'] = 'Open';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Open',
        'Closed' => 'Closed',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'New',
        'Open_Assigned' => 'Assigned',
        'Closed_Closed' => 'Closed',
        'Open_Pending Input' => 'Pending Input',
        'Closed_Rejected' => 'Rejected',
        'Closed_Duplicate' => 'Duplicate',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Նշված Օգտվողը',
        'Account' => 'Օգտվողի հաշիվը',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'Լռելյայն համակարգ',
    'singleUser' => 'Միակ Օգտվողը',
    'roundRobin' => 'Round-Robin',
    'leastBusy' => 'Least-Busy',
    'random' => 'Պատահական',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Հաշվետվություններ';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Հաշվետվության պայմանները';
$app_list_strings['moduleList']['AOR_Charts'] = 'Հաշվետվության գրաֆիկներ';
$app_list_strings['moduleList']['AOR_Fields'] = 'Հաշվետվության դաշտեր';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Պլանավորված հաշվետվություններ';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Հավասար է';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Հավասար չէ';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Greater Than';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Less Than';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Ավել է կամ հավասար';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Պակաս է կամ հավասար';
$app_list_strings['aor_operator_list']['Contains'] = 'Contains';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Starts With';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Ավարտվում է';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'Տարի-ամիս-օր';
$app_list_strings['aor_format_options']['m-d-Y'] = 'm-d-Y';
$app_list_strings['aor_format_options']['d-m-Y'] = 'd-m-Y';
$app_list_strings['aor_format_options']['Y/m/d'] = 'Y/m/d';
$app_list_strings['aor_format_options']['m/d/Y'] = 'm/d/Y';
$app_list_strings['aor_format_options']['d/m/Y'] = 'օր/ամիս/տարի';
$app_list_strings['aor_format_options']['Y.m.d'] = 'Y.m.d';
$app_list_strings['aor_format_options']['m.d.Y'] = 'm.d.Y';
$app_list_strings['aor_format_options']['d.m.Y'] = 'd.m.Y';
$app_list_strings['aor_format_options']['Ymd'] = 'Տարի ամիս օր';
$app_list_strings['aor_format_options']['Y-m'] = 'Տարի-ամիս';
$app_list_strings['aor_format_options']['Y'] = 'Տարի';
$app_list_strings['aor_condition_operator_list']['And'] = 'And';
$app_list_strings['aor_condition_operator_list']['OR'] = 'OR';
$app_list_strings['aor_condition_type_list']['Value'] = 'Արժեք';
$app_list_strings['aor_condition_type_list']['Field'] = 'դաշտ';
$app_list_strings['aor_condition_type_list']['Date'] = 'Date';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Որևէ մեկը';
$app_list_strings['aor_condition_type_list']['Period'] = 'Ժամանակաշրջան';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Ընթացիկ Օգտվող';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Minutes';
$app_list_strings['aor_date_type_list']['hour'] = 'Hours';
$app_list_strings['aor_date_type_list']['day'] = 'Days';
$app_list_strings['aor_date_type_list']['week'] = 'Շաբաթ';
$app_list_strings['aor_date_type_list']['month'] = 'Ամիս';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Աշխատանքային ժամեր';
$app_list_strings['aor_date_options']['now'] = 'Այս պահին';
$app_list_strings['aor_date_options']['field'] = 'Այս դաշտը';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Ascending';
$app_list_strings['aor_sort_operator']['DESC'] = 'Descending';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Քանակ';
$app_list_strings['aor_function_list']['MIN'] = 'Մինիմում';
$app_list_strings['aor_function_list']['MAX'] = 'Մաքսիմում';
$app_list_strings['aor_function_list']['SUM'] = 'Գումար';
$app_list_strings['aor_function_list']['AVG'] = 'Միջինը';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Count';
$app_list_strings['aor_total_options']['SUM'] = 'Sum';
$app_list_strings['aor_total_options']['AVG'] = 'Average';
$app_list_strings['aor_chart_types']['bar'] = 'Սյունաձև գրաֆիկ';
$app_list_strings['aor_chart_types']['line'] = 'Գծային գրաֆիկ';
$app_list_strings['aor_chart_types']['pie'] = 'Շրջանաձև գրաֆիկ';
$app_list_strings['aor_chart_types']['radar'] = 'Ռադարային գրաֆիկ';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Կուտակումով դիագրամմաներ';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Խմբավորումով դիագրամմաներ';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Monthly';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Weekly';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Daily';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Active';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Inactive';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aor_email_type_list']['Specify User'] = 'User';
$app_list_strings['aor_email_type_list']['Users'] = 'Users';
$app_list_strings['aor_assign_options']['all'] = 'Բոլոր Օգտվողները';
$app_list_strings['aor_assign_options']['role'] = 'Բոլոր Օգտվողների դերերը';
$app_list_strings['aor_assign_options']['security_group'] = 'Անվտանգության խմբի բոլոր Օգտվողները';
$app_list_strings['date_time_period_list']['today'] = 'Today';
$app_list_strings['date_time_period_list']['yesterday'] = 'Երեկ';
$app_list_strings['date_time_period_list']['this_week'] = 'Այս շաբաթ';
$app_list_strings['date_time_period_list']['last_week'] = 'Անցյալ շաբաթ';
$app_list_strings['date_time_period_list']['last_month'] = 'Last Month';
$app_list_strings['date_time_period_list']['this_month'] = 'This Month';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Այս եռամսյակ';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Անցյալ եռամսյակ';
$app_list_strings['date_time_period_list']['this_year'] = 'Այս տարի';
$app_list_strings['date_time_period_list']['last_year'] = 'Անցյալ տարի';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'վրա';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'վրա';
$app_strings['LBL_CRON_AT'] = 'մոտ';
$app_strings['LBL_CRON_RAW'] = 'Լրացուցիչ կարգավորումներ';
$app_strings['LBL_CRON_MIN'] = 'ր';
$app_strings['LBL_CRON_HOUR'] = 'Ժամ';
$app_strings['LBL_CRON_DAY'] = 'Day';
$app_strings['LBL_CRON_MONTH'] = 'Ամիս';
$app_strings['LBL_CRON_DOW'] = 'Աշխատանքային օր';
$app_strings['LBL_CRON_DAILY'] = 'Daily';
$app_strings['LBL_CRON_WEEKLY'] = 'Weekly';
$app_strings['LBL_CRON_MONTHLY'] = 'Monthly';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Contracts';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Invoices';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF ձևանմուշներ';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Ապրանքներ - Բաժիններ';
$app_list_strings['moduleList']['AOS_Products'] = 'Products';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Տողի նյութեր';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Տողի տարրի խմբեր';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Quotes';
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
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Բանակցություններ';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Մատակարարված';
$app_list_strings['quote_stage_dom']['On Hold'] = 'On Hold';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Հաստատված';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Փակված ընդունված';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Closed Lost';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Փակված է և բլոկավորված';
$app_list_strings['quote_term_dom']['Net 15'] = 'Նետտո 15';
$app_list_strings['quote_term_dom']['Net 30'] = 'Նետտո 30';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Հաստատված է';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Հաստատված չէ';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7.5%';
$app_list_strings['vat_list']['17.5'] = '17.5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = '%';
$app_list_strings['discount_list']['Amount'] = 'Գումար';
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
$app_list_strings['invoice_status_dom']['Paid'] = 'Վճարված է';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Վճարված չէ';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Չեղարկված է';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Հաշիվ-ապրանքագիրը ներկայացված չէ';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Հաշիվ-ապրանքագիրը ներկայացված է';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'Դյուրակիր համակարգիչ';
$app_list_strings['product_category_dom']['Desktops'] = 'Աշխատասեղաններ';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Լավ';
$app_list_strings['product_type_dom']['Service'] = 'Service';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Quotes';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Invoices';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Contracts';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Quotes';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Invoices';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Contracts';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Հաշիվներ';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Contacts';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Պոտենցիալ կլիենտներ (առաջնորդներ)';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Not Started';
$app_list_strings['contract_status_list']['In Progress'] = 'In Progress';
$app_list_strings['contract_status_list']['Signed'] = 'Ստորագրված է';
$app_list_strings['contract_type_list']['Type'] = 'Տիպ';
$app_strings['LBL_PRINT_AS_PDF'] = 'Տպել, որպես PDF ֆայլ';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Խնդրում ենք ընտրել ձևանմուշ';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'Սխալ\nշաբլոնները հայտնաբերված չեն․\nԽնդրում ենք անցնել մոդուլ PDF շաբլոններին և ստեղծել այն';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Գործընթաց';
$app_list_strings['moduleList']['AOW_Conditions'] = 'Գործընթացի պայմաններ';
$app_list_strings['moduleList']['AOW_Processed'] = 'Գործընթացի աուդիտ';
$app_list_strings['moduleList']['AOW_Actions'] = 'Գործընթացի գործողություններ';
$app_list_strings['aow_status_list']['Active'] = 'Active';
$app_list_strings['aow_status_list']['Inactive'] = 'Inactive';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Equal To';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'Not Equal To';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Greater Than';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Less Than';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Greater Than or Equal To';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Less Than or Equal To';
$app_list_strings['aow_operator_list']['Contains'] = 'Contains';
$app_list_strings['aow_operator_list']['Starts_With'] = 'Starts With';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Ends With';
$app_list_strings['aow_operator_list']['is_null'] = 'Դատարկ է';
$app_list_strings['aow_process_status_list']['Complete'] = 'Complete';
$app_list_strings['aow_process_status_list']['Running'] = 'Կատարվում է';
$app_list_strings['aow_process_status_list']['Pending'] = 'Pending';
$app_list_strings['aow_process_status_list']['Failed'] = 'Failed';
$app_list_strings['aow_condition_operator_list']['And'] = 'And';
$app_list_strings['aow_condition_operator_list']['OR'] = 'OR';
$app_list_strings['aow_condition_type_list']['Value'] = 'Value';
$app_list_strings['aow_condition_type_list']['Field'] = 'Field';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Ցանկացած փոփոխություն';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'Անվտանգության խմբում';
$app_list_strings['aow_condition_type_list']['Date'] = 'Date';
$app_list_strings['aow_condition_type_list']['Multi'] = 'One of';
$app_list_strings['aow_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_action_type_list']['Date'] = 'Date';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Round Robin';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Առնվազն զբաղված';
$app_list_strings['aow_action_type_list']['Random'] = 'Random';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Minutes';
$app_list_strings['aow_date_type_list']['hour'] = 'Hours';
$app_list_strings['aow_date_type_list']['day'] = 'Days';
$app_list_strings['aow_date_type_list']['week'] = 'Weeks';
$app_list_strings['aow_date_type_list']['month'] = 'Months';
$app_list_strings['aow_date_type_list']['year'] = 'Years';
$app_list_strings['aow_date_type_list']['business_hours'] = 'Business Hours';
$app_list_strings['aow_date_options']['now'] = 'Now';
$app_list_strings['aow_date_options']['today'] = 'Today';
$app_list_strings['aow_date_options']['field'] = 'This Field';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'ALL Users';
$app_list_strings['aow_assign_options']['role'] = 'ALL Users in Role';
$app_list_strings['aow_assign_options']['security_group'] = 'ALL Users in Security Group';
$app_list_strings['aow_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aow_email_type_list']['Record Email'] = 'Գրանցել էլ․փոստ';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Առնչվող դաշտ';
$app_list_strings['aow_email_type_list']['Specify User'] = 'User';
$app_list_strings['aow_email_type_list']['Users'] = 'Users';
$app_list_strings['aow_email_to_list']['to'] = 'To';
$app_list_strings['aow_email_to_list']['cc'] = 'Կրկնօրինակ';
$app_list_strings['aow_email_to_list']['bcc'] = 'Չերևացող կրկնօրինակ';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Բոլոր գրառումները';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Նոր գրառումներ';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Փոփոխված գրառումներ';
$app_list_strings['aow_run_when_list']['Always'] = 'Միշտ';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Միայն պահպանվածին';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Միայն պլանավորողի հերթացուցակով';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Նախագծեր - Ձևանմուշներ';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Նախագծի առաջադրանքների ձևանմուշներ';
$app_list_strings['relationship_type_list']['FS'] = 'Մեկնարկումը ավարտված է';
$app_list_strings['relationship_type_list']['SS'] = 'Սկսել մակնարկը';
$app_list_strings['duration_unit_dom']['Days'] = 'Days';
$app_list_strings['duration_unit_dom']['Hours'] = 'Hours';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Դիտել Գանտի գրաֆիկը';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'View Detail';
$app_strings['LBL_CREATE_PROJECT'] = 'Ստեղծել նախագիծ';

//gmaps
$app_strings['LBL_MAP'] = 'Քարտեզ';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Երկայնություն';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Երկայնություն';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Գեոկոդավորել կարգավիճակը';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Address';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Քարտեզներ';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Քարտեզներ - Նշումներ';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Քարտեզներ - Տարածաշրջաններ';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Քարտեզներ - Հասցեների Քեշ';

$app_list_strings['moduleList']['jjwp_Partners'] = 'JJWP Partners';

$app_list_strings['map_unit_type_list']['mi'] = 'Մղոն';
$app_list_strings['map_unit_type_list']['km'] = 'Կիլոմետրեր';

$app_list_strings['map_module_type_list']['Accounts'] = 'Հաշիվներ';
$app_list_strings['map_module_type_list']['Contacts'] = 'Contacts';
$app_list_strings['map_module_type_list']['Cases'] = 'Cases';
$app_list_strings['map_module_type_list']['Leads'] = 'Պոտենցիալ կլիենտներ (առաջնորդներ)';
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

$app_list_strings['marker_image_list']['accident'] = 'Պատահար';
$app_list_strings['marker_image_list']['administration'] = 'Administration';
$app_list_strings['marker_image_list']['agriculture'] = 'Գյուղատնտեսություն';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Փոքր ինքնաթիռ';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Աէրոտուրիզմ';
$app_list_strings['marker_image_list']['airport'] = 'Օդանավակայան';
$app_list_strings['marker_image_list']['amphitheater'] = 'Ամֆիթատրոն';
$app_list_strings['marker_image_list']['apartment'] = 'Բնակարան';
$app_list_strings['marker_image_list']['aquarium'] = 'Ակվարիում';
$app_list_strings['marker_image_list']['arch'] = 'Կամար';
$app_list_strings['marker_image_list']['atm'] = 'Բանկոմատ';
$app_list_strings['marker_image_list']['audio'] = 'Աուդիո';
$app_list_strings['marker_image_list']['bank'] = 'Բանկ';
$app_list_strings['marker_image_list']['bank_euro'] = 'Բանկ եվրո';
$app_list_strings['marker_image_list']['bank_pound'] = 'Բանկ ֆունտ';
$app_list_strings['marker_image_list']['bar'] = 'Բար';
$app_list_strings['marker_image_list']['beach'] = 'Լողափ';
$app_list_strings['marker_image_list']['beautiful'] = 'Գեղեցիկ';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Հեծանիվի կայանատեղ';
$app_list_strings['marker_image_list']['big_city'] = 'Մեծ քաղաք';
$app_list_strings['marker_image_list']['bridge'] = 'Կամուրջ';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Ժամանակակից կամուրջ';
$app_list_strings['marker_image_list']['bus'] = 'Ավտոբուս';
$app_list_strings['marker_image_list']['cable_car'] = 'Ճոպանուղի';
$app_list_strings['marker_image_list']['car'] = 'Ավտոմեքենա';
$app_list_strings['marker_image_list']['car_rental'] = 'Ավտոմեքենայի վարձույթ';
$app_list_strings['marker_image_list']['carrepair'] = 'Ավտոնորոգում';
$app_list_strings['marker_image_list']['castle'] = 'Ամրոց';
$app_list_strings['marker_image_list']['cathedral'] = 'Մայր տաճար';
$app_list_strings['marker_image_list']['chapel'] = 'Մատուռ';
$app_list_strings['marker_image_list']['church'] = 'Եկեղեցի';
$app_list_strings['marker_image_list']['city_square'] = 'Քաղաքային հրապարակ';
$app_list_strings['marker_image_list']['cluster'] = 'Կլաստեր';
$app_list_strings['marker_image_list']['cluster_2'] = 'Կլաստեր 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Կլաստեր 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Կլաստեր 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Կլաստեր 5';
$app_list_strings['marker_image_list']['coffee'] = 'Սուրճ';
$app_list_strings['marker_image_list']['community_centre'] = 'Համայնքային կենտրոն';
$app_list_strings['marker_image_list']['company'] = 'Ընկերություն';
$app_list_strings['marker_image_list']['conference'] = 'Conference';
$app_list_strings['marker_image_list']['construction'] = 'Construction';
$app_list_strings['marker_image_list']['convenience'] = 'Հարմարություն';
$app_list_strings['marker_image_list']['court'] = 'Դատարան';
$app_list_strings['marker_image_list']['cruise'] = 'Կրուիզ';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Տարադրամի փոխանակում';
$app_list_strings['marker_image_list']['customs'] = 'Մաքսային';
$app_list_strings['marker_image_list']['cycling'] = 'Հեծանվավազք';
$app_list_strings['marker_image_list']['dam'] = 'Պատնեշ';
$app_list_strings['marker_image_list']['dentist'] = 'Ատամնաբույժ';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Հանրախանութ';
$app_list_strings['marker_image_list']['disability'] = 'Անաշխատունակություն';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Հաշմանդամի ավտոկայանատեղի';
$app_list_strings['marker_image_list']['doctor'] = 'Բժիշկ';
$app_list_strings['marker_image_list']['dog_leash'] = 'Շան զբոսանք';
$app_list_strings['marker_image_list']['down'] = 'Ներքև';
$app_list_strings['marker_image_list']['down_left'] = 'Ներքև զախ';
$app_list_strings['marker_image_list']['down_right'] = 'Ներքև աջ';
$app_list_strings['marker_image_list']['down_then_left'] = 'Ներքև այնուհետև ձախ';
$app_list_strings['marker_image_list']['down_then_right'] = 'Ներքև այնուհետև աջ';
$app_list_strings['marker_image_list']['drugs'] = 'Դեղեր';
$app_list_strings['marker_image_list']['elevator'] = 'Վերելակ';
$app_list_strings['marker_image_list']['embassy'] = 'Դեսպանություն';
$app_list_strings['marker_image_list']['expert'] = 'Փորձագետ';
$app_list_strings['marker_image_list']['factory'] = 'Գործարան';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Թափվող քարեր';
$app_list_strings['marker_image_list']['fast_food'] = 'Արագ սննդի կետ';
$app_list_strings['marker_image_list']['festival'] = 'Փառատոն';
$app_list_strings['marker_image_list']['fjord'] = 'Ֆյորդ';
$app_list_strings['marker_image_list']['forest'] = 'Անտառ';
$app_list_strings['marker_image_list']['fountain'] = 'Շատրվան';
$app_list_strings['marker_image_list']['friday'] = 'Friday';
$app_list_strings['marker_image_list']['garden'] = 'Պարտեզ';
$app_list_strings['marker_image_list']['gas_station'] = 'Գազալցակայան';
$app_list_strings['marker_image_list']['geyser'] = 'Գեյզեր';
$app_list_strings['marker_image_list']['gifts'] = 'Նվերներ';
$app_list_strings['marker_image_list']['gourmet'] = 'Գուրման';
$app_list_strings['marker_image_list']['grocery'] = 'Նպարեղեն';
$app_list_strings['marker_image_list']['hairsalon'] = 'Վարսավիրանոց';
$app_list_strings['marker_image_list']['helicopter'] = 'Ուղղաթիռ';
$app_list_strings['marker_image_list']['highway'] = 'Մայրուղի';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Պատմական եռամսյակ';
$app_list_strings['marker_image_list']['home'] = 'Home';
$app_list_strings['marker_image_list']['hospital'] = 'Հիվանդանոց';
$app_list_strings['marker_image_list']['hostel'] = 'Հանրակացարան';
$app_list_strings['marker_image_list']['hotel'] = 'Հյուրանոց';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Հյուրանոց 1 Աստղ';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Հյուրանոց 2 Աստղ';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Հյուրանոց 3 Աստղ';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Հյուրանոց 4 Աստղ';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Հյուրանոց 5 Աստղ';
$app_list_strings['marker_image_list']['info'] = 'Info';
$app_list_strings['marker_image_list']['justice'] = 'Արդարադատություն';
$app_list_strings['marker_image_list']['lake'] = 'Լիճ';
$app_list_strings['marker_image_list']['laundromat'] = 'Ինքնասպասարկման լվացքատուն';
$app_list_strings['marker_image_list']['left'] = 'Ձախ';
$app_list_strings['marker_image_list']['left_then_down'] = 'Ձախ այնուհետև ներքև';
$app_list_strings['marker_image_list']['left_then_up'] = 'Ձախ այնուհետև վերև';
$app_list_strings['marker_image_list']['library'] = 'Library';
$app_list_strings['marker_image_list']['lighthouse'] = 'Փարոս';
$app_list_strings['marker_image_list']['liquor'] = 'Խմիչք';
$app_list_strings['marker_image_list']['lock'] = 'Կողպեք';
$app_list_strings['marker_image_list']['main_road'] = 'Գլխավոր ճանապարհ';
$app_list_strings['marker_image_list']['massage'] = 'Մերսում';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Բջջային կապի աշտարակ';
$app_list_strings['marker_image_list']['modern_tower'] = 'Ժամանակակից աշտարակ';
$app_list_strings['marker_image_list']['monastery'] = 'Վանք';
$app_list_strings['marker_image_list']['monday'] = 'Monday';
$app_list_strings['marker_image_list']['monument'] = 'Հուշարձան';
$app_list_strings['marker_image_list']['mosque'] = 'Մզկիթ';
$app_list_strings['marker_image_list']['motorcycle'] = 'Մոտոցիկլ';
$app_list_strings['marker_image_list']['museum'] = 'Թանգարան';
$app_list_strings['marker_image_list']['music_live'] = 'Կենդանի երաժշտություն';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Նաֆթի պոմպի ճոճան';
$app_list_strings['marker_image_list']['pagoda'] = 'Պագոդա';
$app_list_strings['marker_image_list']['palace'] = 'Պալատ';
$app_list_strings['marker_image_list']['panoramic'] = 'Համայնապատկեր';
$app_list_strings['marker_image_list']['park'] = 'Զբոսայգի';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Կայատեղ և զբոսանք';
$app_list_strings['marker_image_list']['parking'] = 'Կայանում';
$app_list_strings['marker_image_list']['photo'] = 'Photo';
$app_list_strings['marker_image_list']['picnic'] = 'Զբոսախնջույք';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Չայցելած տեղեր';
$app_list_strings['marker_image_list']['places_visited'] = 'Այցելած տեղեր';
$app_list_strings['marker_image_list']['playground'] = 'Խաղահրապարակ';
$app_list_strings['marker_image_list']['police'] = 'Ոստիկանություն';
$app_list_strings['marker_image_list']['port'] = 'Նավահանգիստ';
$app_list_strings['marker_image_list']['postal'] = 'Փոստային';
$app_list_strings['marker_image_list']['power_line_pole'] = 'էլեկտրահաղորդման գծեր';
$app_list_strings['marker_image_list']['power_plant'] = 'Էլեկտրակայան';
$app_list_strings['marker_image_list']['power_substation'] = 'Էլեկտրաէներգիայի  կայան';
$app_list_strings['marker_image_list']['public_art'] = 'Հանրային արվեստ';
$app_list_strings['marker_image_list']['rain'] = 'Անձրև';
$app_list_strings['marker_image_list']['real_estate'] = 'Անշարժ գույք';
$app_list_strings['marker_image_list']['regroup'] = 'Վերախմբավորում';
$app_list_strings['marker_image_list']['resort'] = 'Հանգստյան վայր';
$app_list_strings['marker_image_list']['restaurant'] = 'Ռեստորան';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Ռեստորան Աֆրիկյան';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Մսային ռեստորան ';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Ֆուրշետների ռեստորան';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Ռեստորան Չինական';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Ձկան ռեստորան';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Ձկան չիփսերի ռեստորան';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Ռեստորան գուրմանների համար';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Ռեստորան Հունական';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Ռեստորան Հնդկական';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Ռեստորան Իտալական';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Ռեստորան Ճապոնական';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Ռեստորան Քաբաբ';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Ռեստորան Կորեական';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Միջերկրական ռեստորան';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Ռեստորան Մեքսիկական';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Ռոմանտիկ ռեստորան';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Ռեստորան Թայերեն';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Ռեստորան Թուրքական';
$app_list_strings['marker_image_list']['right'] = 'Աջ';
$app_list_strings['marker_image_list']['right_then_down'] = 'Աջ այնուհետև ներքև';
$app_list_strings['marker_image_list']['right_then_up'] = 'Աջ այնուհետև ներքև';
$app_list_strings['marker_image_list']['saturday'] = 'Saturday';
$app_list_strings['marker_image_list']['school'] = 'Դպրոց';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Առևտրի կենտրոն';
$app_list_strings['marker_image_list']['shore'] = 'Ծովափ';
$app_list_strings['marker_image_list']['sight'] = 'Տեսարժան վայր';
$app_list_strings['marker_image_list']['small_city'] = 'Փոքր քաղաք';
$app_list_strings['marker_image_list']['snow'] = 'Ձյուն';
$app_list_strings['marker_image_list']['spaceport'] = 'Տիեզերակայան';
$app_list_strings['marker_image_list']['speed_100'] = 'Արագության սահմանափակում 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Արագության սահմանափակում 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Արագության սահմանափակում 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Արագության սահմանափակում 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Արագության սահմանափակում 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Արագության սահմանափակում 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Արագության սահմանափակում 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Արագության սահմանափակում 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Արագության սահմանափակում 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Արագության սահմանափակում 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Արագության սահմանափակում 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Արագության սահմանափակում 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Պարկած ոստիկան';
$app_list_strings['marker_image_list']['stadium'] = 'Ստադիոն';
$app_list_strings['marker_image_list']['statue'] = 'Արձան';
$app_list_strings['marker_image_list']['steam_train'] = 'Շոգեքարշ';
$app_list_strings['marker_image_list']['stop'] = 'Կանգ առնել';
$app_list_strings['marker_image_list']['stoplight'] = 'Լուսաֆոր';
$app_list_strings['marker_image_list']['subway'] = 'Մետրո';
$app_list_strings['marker_image_list']['sun'] = 'Sun';
$app_list_strings['marker_image_list']['sunday'] = 'Sunday';
$app_list_strings['marker_image_list']['supermarket'] = 'Սուպերմարկետ';
$app_list_strings['marker_image_list']['synagogue'] = 'Սինագոգ';
$app_list_strings['marker_image_list']['tapas'] = 'Tapas';
$app_list_strings['marker_image_list']['taxi'] = 'Տաքսի';
$app_list_strings['marker_image_list']['taxiway'] = 'Տաքսիի ճանապարհ';
$app_list_strings['marker_image_list']['teahouse'] = 'Թեյարան';
$app_list_strings['marker_image_list']['telephone'] = 'Հեռ․';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Հնդկական տաճար';
$app_list_strings['marker_image_list']['terrace'] = 'Տերրասա';
$app_list_strings['marker_image_list']['text'] = 'Տեքստ';
$app_list_strings['marker_image_list']['theater'] = 'Թատրոն';
$app_list_strings['marker_image_list']['theme_park'] = 'Թեմատիկ այգի';
$app_list_strings['marker_image_list']['thursday'] = 'Thursday';
$app_list_strings['marker_image_list']['toilets'] = 'Զուգարաններ';
$app_list_strings['marker_image_list']['toll_station'] = 'Զանգերի կայան';
$app_list_strings['marker_image_list']['tower'] = 'Աշտարակ';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'ՃՈ վերահսկող տեսախցիկ';
$app_list_strings['marker_image_list']['train'] = 'Գնացք';
$app_list_strings['marker_image_list']['tram'] = 'Տրամվայ';
$app_list_strings['marker_image_list']['truck'] = 'Բեռնատար մեքենա';
$app_list_strings['marker_image_list']['tuesday'] = 'Tuesday';
$app_list_strings['marker_image_list']['tunnel'] = 'Թունել';
$app_list_strings['marker_image_list']['turn_left'] = 'Թեքվել ձախ';
$app_list_strings['marker_image_list']['turn_right'] = 'Թեքվել աջ';
$app_list_strings['marker_image_list']['university'] = 'Համալսարան';
$app_list_strings['marker_image_list']['up'] = 'Վերև';
$app_list_strings['marker_image_list']['up_left'] = 'Վերևի ձախ';
$app_list_strings['marker_image_list']['up_right'] = 'Վերևի աջ';
$app_list_strings['marker_image_list']['up_then_left'] = 'Վերև այնուհետև ձախ';
$app_list_strings['marker_image_list']['up_then_right'] = 'Վերև այնուհետև աջ';
$app_list_strings['marker_image_list']['vespa'] = 'Սկուտեր';
$app_list_strings['marker_image_list']['video'] = 'Վիդեոտեխնիկա';
$app_list_strings['marker_image_list']['villa'] = 'Վիլլա';
$app_list_strings['marker_image_list']['water'] = 'Ջուր';
$app_list_strings['marker_image_list']['waterfall'] = 'Ջրվեժ';
$app_list_strings['marker_image_list']['watermill'] = 'Ջրաղաց';
$app_list_strings['marker_image_list']['waterpark'] = 'Ջրաշխարհ';
$app_list_strings['marker_image_list']['watertower'] = 'Ջրամղիչ աշտարակ';
$app_list_strings['marker_image_list']['wednesday'] = 'Wednesday';
$app_list_strings['marker_image_list']['wifi'] = 'Wi-fi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Քամու տուրբին';
$app_list_strings['marker_image_list']['windmill'] = 'Քամաղաց';
$app_list_strings['marker_image_list']['winery'] = 'Գինեգործարան';
$app_list_strings['marker_image_list']['work_office'] = 'Գրասենյակ';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Աշխարհի ժառանգության վայր';
$app_list_strings['marker_image_list']['zoo'] = 'Կենդանաբանական այգի';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Աշխատակիցը բացակայում է';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'Աշխատակիցը զբաղված է';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Վերապլանավորել';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Խնդրում ենք մուտքագրել վերապլանավորման տեղեկությունները';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Ամսաթիվ․';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Պատճառ․';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Խնդրում ենք ընտրել ճիշտ ամսաթիվը';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Խնդրում ենք ընտրել պատճառը';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Reschedule';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Զանգի փորձերի պատմությունը';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Փորձնական զանգ';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Security Suite Management';
$app_strings['LBL_SECURITYGROUP'] = 'Խմբերի կառավարում';
$app_strings['LBL_ROLE'] = 'Դեր';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Ելքային էլ-փոստի հաշիվներ';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'External OAuth Connection';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'External OAuth Provider';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Սոցիալական լրահոսի մանրամասներ';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Filter';

$app_strings['LBL_COLLECTION_TYPE'] = 'Type';

$app_strings['LBL_ADD_TAB'] = 'Ավելացնել էջ';
$app_strings['LBL_EDIT_TAB'] = 'Խմբագրել էջանիշերը';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SUITECRM DASHBOARD';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Մուտքագրեք անունը';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Սյունակների քանակը․';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Դուք համոզված եք, որ ցանկանում եք հեռացնել այս ';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'կառավարման վահանա՞կ';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Ավելացնել նկարագրություն էջը';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Ջնջել ընթացիկ Dashboard էջը';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Վերանվանել էջը';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ACTIONS';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Tasks',
    'Meetings' => 'Meetings',
    'Calls' => 'Calls',
    'Notes' => 'Notes',
    'Emails' => 'Էլ-փոստեր'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Ձևանմուշի մասերի խմբագիր';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "You have clicked away from the field you were editing without saving it. Click ok if you're happy to lose your change, or cancel if you would like to continue editing";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "There was an error loading the field. Your session may have timed out. Please log in again to fix this";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Business Hours';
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
$app_list_strings['business_hours_list']['12'] = '12pm';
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
$app_list_strings['day_list']['Monday'] = 'Monday';
$app_list_strings['day_list']['Tuesday'] = 'Tuesday';
$app_list_strings['day_list']['Wednesday'] = 'Wednesday';
$app_list_strings['day_list']['Thursday'] = 'Thursday';
$app_list_strings['day_list']['Friday'] = 'Friday';
$app_list_strings['day_list']['Saturday'] = 'Saturday';
$app_list_strings['day_list']['Sunday'] = 'Sunday';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Letter';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Իրավական';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Ուղղահայաց';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Հորիզոնական';


$app_list_strings['moduleList']['SurveyResponses'] = 'Survey Responses';
$app_list_strings['moduleList']['Surveys'] = 'Surveys';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Survey Question Responses';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Survey Questions';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Survey Question Options';
$app_list_strings['survey_status_list']['Draft'] = 'Draft';
$app_list_strings['survey_status_list']['Public'] = 'Public';
$app_list_strings['survey_status_list']['Closed'] = 'Closed';
$app_list_strings['surveys_question_type']['Text'] = 'Text';
$app_list_strings['surveys_question_type']['Textbox'] = 'Textbox';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Checkbox';
$app_list_strings['surveys_question_type']['Radio'] = 'Radio';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Dropdown';
$app_list_strings['surveys_question_type']['Multiselect'] = 'Multiselect';
$app_list_strings['surveys_question_type']['Matrix'] = 'Matrix';
$app_list_strings['surveys_question_type']['DateTime'] = 'DateTime';
$app_list_strings['surveys_question_type']['Date'] = 'Date';
$app_list_strings['surveys_question_type']['Scale'] = 'Scale';
$app_list_strings['surveys_question_type']['Rating'] = 'Rating';
$app_list_strings['surveys_matrix_options'][0] = 'Satisfied';
$app_list_strings['surveys_matrix_options'][1] = 'Neither Satisfied nor Dissatisfied';
$app_list_strings['surveys_matrix_options'][2] = 'Dissatisfied';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Pending Confirm opt in, Confirm opt in not sent';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Confirm opt in email sending failed';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Pending Confirm opt in, Confirm opt in sent';
$app_strings['LBL_OPT_IN'] = 'Opted in';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Confirmed Opted in';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Opted Out';
$app_strings['LBL_OPT_IN_INVALID'] = 'Invalid';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Disabled',
    'opt-in' => 'Opt In',
    'confirmed-opt-in' => 'Confirmed Opt In'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Not Opt In',
    'opt-in' => 'Opt In',
    'confirmed-opt-in' => 'Confirmed Opt In'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'The confirm opt in email has been added to the email queue for %s email address(es). ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Unable to send email to %s email address(es), because they are not opted in. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s email address do not have a valid id. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Two Factor Authentication failed';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'Two Factor Authentication code sent.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Two Factor Authentication code failed to send.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Thank you for submitting your interest.';

$app_strings['ERR_IP_CHANGE'] = 'Your session was terminated due to a significant change in your IP address';
$app_strings['ERR_RETURN'] = 'Return to Home';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Password Grant',
    'client_credentials' => 'Client Credentials',
    'implicit' => 'Implicit',
    'authorization_code' => 'Authorization Code'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => ' րոպե ',
    'hour' => 'ժամեր',
    'day' => 'days',
    'week' => 'weeks',
    'month' => 'months',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Search (new)',
    'UnifiedSearch' => 'Global Unified Search (legacy)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Personal',
    'shared' => 'Բաժանել',
    'group' => 'Group',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'Միացված է',
    'failed' => 'Failed',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'In Progress',
    'success' => 'Success',
    'warning' => 'Ուշադրություն',
    'error' => 'Սխալ',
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
$app_strings['LBL_CLICK_HERE'] = 'Սեղմեք այստեղ';
$app_strings['LBL_TO_CONTINUE'] = ' to continue.';
$app_strings['LBL_OPT_OUT'] = 'Opt Out';
$app_strings['LBL_INVALID_EMAIL'] = 'Invalid';
$app_strings['LBL_PRIMARY'] = 'Primary';
$app_strings['LBL_EMAIL_ADDRESS'] = 'Email Address';

$app_strings['IMAP_HANDLER_ERROR'] = 'ERROR: {error}; key was: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: test settings changed to "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Invalid request, use "{var}" value.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Unknown error occurred, key "{key}" not saved.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Test settings does not exists.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Key not found.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Key saving error.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Unknown error';
$app_strings['LBL_SEARCH_TITLE']                   = 'Search';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Input Search Criteria';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Search';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Search';
$app_strings['LBL_SEARCH_QUERY']                   = 'Search query: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Results per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Engine: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Total result(s): ';
$app_strings['LBL_SEARCH_PREV'] = 'Previous';
$app_strings['LBL_SEARCH_NEXT'] = 'Next';
$app_strings['LBL_SEARCH_PAGE'] = 'Page ';
$app_strings['LBL_SEARCH_OF'] = ' of ';
$app_strings['LBL_INSIGHTS'] = 'Insights';
$app_strings['LBL_CHARTS'] = 'Charts';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Chart not found';
$app_strings['LBL_NO_DATA'] = 'Տվյալները բացակայում են';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Error occurred while fetching metadata';
$app_strings['LBL_TOTAL'] = 'Total';
$app_strings['LBL_ACTIONS'] = 'Actions';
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
$app_strings['LBL_NONE_OUTSTANDING'] = 'None';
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
$app_strings['LBL_DEFAULT_TOTAL'] = 'Total';
$app_strings['AOS_Contracts'] = 'Contracts';
$app_strings['AOS_Quotes'] = 'Quotes';
$app_strings['AOS_Invoices'] = 'Invoices';
$app_strings['LBL_PHOTO'] = 'Photo';
$app_strings['LBL_CASE_UPDATES'] = 'Case Updates';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Case Update Submitted';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Create';
$app_strings['LBL_CLEAR_FILTER'] = 'Clear Filter';
$app_strings['LBL_QUICK_FILTERS'] = 'Quick Filters';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'Filter successfully saved';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'Filter id not defined';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Do you want to proceed with action?';
$app_strings['LBL_SHOW_MORE'] = 'Show more';
$app_strings['LBL_SHOW_LESS'] = 'Show less';
$app_strings['LBL_LOAD_MORE'] = 'Load More';
$app_strings['LBL_EMPTY'] = '-- Empty --';
$app_strings['LBL_OPERATOR'] = 'Operator';
$app_strings['LBL_START'] = 'Start';
$app_strings['LBL_END'] = 'End';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Bad config';


$app_strings['LBL_ACTION_SUCCESS'] = 'Action successful';

$app_strings['LBL_YES'] = 'Yes';
$app_strings['LBL_NO'] = 'No';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Ascending';
$app_list_strings['sort_order']['desc'] = 'Descending';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_LINK_UNLINK'] = 'Link / Unlink';
$app_strings['LBL_SAVE'] = 'Save';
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
$app_strings['LBL_CREATE'] = "Create";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'Use Advanced Search';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'Use Basic Search';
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

$app_strings['LBL_KEY'] = 'Բանալի';
$app_strings['LBL_VALUE'] = 'Value';
$app_strings['LBL_OPTIONAL'] = 'Optional';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Optional. Set to use a specific connection string';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Outbound Account';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Inbound Account';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'System Account';
$app_strings['LBL_FROM_SYSTEM'] = 'Send From System';
$app_strings['LBL_SIGNATURE'] = 'Ստորագրություն';
$app_strings['LBL_NEW_NOTIFICATION'] = "You have {{context.unread}} new notifications";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Completed';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Completed With Failures';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Failed';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Due: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Notified: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Quick Actions';
$app_strings['LBL_RELATIONSHIPS'] = 'Relationships';
$app_strings['LBL_SHOW_CC'] = 'Show Cc';
$app_strings['LBL_SHOW_BCC'] = 'Show Bcc';
$app_strings['LBL_CC'] = 'Cc';
$app_strings['LBL_BCC'] = 'Bcc';
$app_strings['LNK_NEW_EMAIL'] = 'New Email';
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
$app_strings['LBL_RELATED_TO'] = 'Related To';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_LABEL'] = '{{fields.smtp_from_name}}';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_SUB_LABEL'] = '{{fields.smtp_from_addr}}';
$app_strings['LBL_SMALL'] = 'Small';
$app_strings['LBL_MEDIUM'] = 'Medium';
$app_strings['LBL_NORMAL'] = 'Normal';
$app_strings['LBL_LARGE'] = 'Large';
$app_strings['LBL_HUGE'] = 'Huge';
$app_strings['LBL_DEFAULT'] = 'Default';
$app_strings['LBL_APPLY'] = 'Apply';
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

$app_strings['LBL_BOLD'] = 'Bold';
$app_strings['LBL_ITALIC'] = 'Italic';
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'Insert Variable';
$app_strings['LBL_UNDERLINE'] = 'Underline';
$app_strings['LBL_STRIKETHROUGH'] = 'Strikethrough';
$app_strings['LBL_FONT_FACE'] = 'Font Face';
$app_strings['LBL_TEXT_SIZE'] = 'Text Size';
$app_strings['LBL_TEXT_COLOR'] = 'Text Color';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'Text Highlight';
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_UNORDERED_LIST'] = 'Unordered List';
$app_strings['LBL_ORDERED_LIST'] = 'Ordered List';
$app_strings['LBL_QUOTE'] = 'Quote';
$app_strings['LBL_UNQUOTE'] = 'Unquote';
$app_strings['LBL_ALIGN'] = 'Align';
$app_strings['LBL_ALIGN_LEFT'] = 'Left';
$app_strings['LBL_ALIGN_CENTER'] = 'Center';
$app_strings['LBL_ALIGN_RIGHT'] = 'Right';
$app_strings['LBL_JUSTIFY'] = 'Justify';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'Text Direction: Left to Right';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'Text Direction: Right to Left';
$app_strings['LBL_CLEAR_FORMATTING'] = 'Clear Formatting';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'Unsubscribe Link';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'Indent Text Left';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'Indent Text Right';

// Day and Time labels
$app_strings['LBL_SUN'] = 'Sunday';
$app_strings['LBL_MON'] = 'Monday';
$app_strings['LBL_TUE'] = 'Tuesday';
$app_strings['LBL_WED'] = 'Wednesday';
$app_strings['LBL_THU'] = 'Thursday';
$app_strings['LBL_FRI'] = 'Friday';
$app_strings['LBL_SAT'] = 'Saturday';
$app_strings['LBL_ALL'] = 'Every Day';
$app_strings['LBL_EVERY'] = 'Every';
$app_strings['LBL_ON_THE'] = 'On the';
$app_strings['LBL_RANGE'] = 'to';
$app_strings['LBL_FROM'] = 'From';
$app_strings['LBL_AND'] = 'and';
$app_strings['LBL_MINS'] = 'Min';
$app_strings['LBL_MINUTES'] = 'minutes';
$app_strings['LBL_HOUR'] = 'hours';
$app_strings['LBL_HOUR_SING'] = 'hour';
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
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'Settings';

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
$app_strings['LBL_INACTIVE'] = 'Inactive';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'Charts and Subpanels currently displaying data generated from Test Emails.';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'File storage type not set for field. Unable to upload file.';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'File storage type is not valid for field. Unable to upload file.';
$app_strings['LBL_UPLOAD'] = 'Upload';
$app_strings['LBL_UPLOAD_FAILED'] = 'Upload failed, please try again later';
$app_strings['LBL_UPLOADING'] = 'Uploading';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'Upload from files';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Attach Documents';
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

$app_strings['LBL_DRAFTS'] = 'Drafts';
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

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
    'language_pack_name' => 'Èdè Yorùbá (Yoruba) - yo_NG',
    'moduleList' => array(
        'Home' => 'Ile',
        'ResourceCalendar' => 'Kalenda oun elo',
        'Contacts' => 'Kontati',
        'Accounts' => 'Akanti',
        'Alerts' => 'Alati',
        'Opportunities' => 'Awon Anfaani',
        'Cases' => 'Isele',
        'Notes' => 'Akosile',
        'Calls' => 'Awon ipe',
        'TemplateSectionLine' => 'Ila Apeere Adako',
        'Calls_Reschedule' => 'Awon atokuro ipe',
        'Emails' => 'Emaili',
        'EAPM' => 'EAPM',
        'Meetings' => 'Ipade',
        'Tasks' => 'Awon ise sise',
        'Calendar' => 'Kalenda',
        'Leads' => 'Yorisi',
        'Currencies' => 'Awon owo',
        'Activities' => 'Akitiyan',
        'Bugs' => 'Awon kokoro',
        'Feeds' => 'RSS',
        'iFrames' => 'Awon Ojula mi',
        'TimePeriods' => 'Awon akoko ti akoko',
        'ContractTypes' => 'Orisi Ilana',
        'Schedulers' => 'Awon Iseto',
        'Project' => 'Awon Ise agbese',
        'ProjectTask' => 'Awon ise agbese sise',
        'Campaigns' => 'Ipolongo',
        'CampaignLog' => 'Akoole Ipolongo',
        'Documents' => 'Awon iwe ase',
        'DocumentRevisions' => 'Atunyewo iwe ase',
        'Connectors' => 'Asopo',
        'Roles' => 'Ipa',
        'Notifications' => 'Awon ipakiyesi',
        'Sync' => 'Isisepo',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'Onilo',
        'Employees' => 'Awon Osise',
        'Administration' => 'Isakoso',
        'ACLRoles' => 'Ipa',
        'InboundEmail' => 'Inbound Email Accounts',
        'Releases' => 'Idasile',
        'Prospects' => 'Awon ifojusi',
        'Queues' => 'Awon isinyi',
        'EmailMarketing' => 'Itaja lori imeeli',
        'EmailTemplates' => 'Imeeli - Awon awose',
        'ProspectLists' => 'Awon ifojusi - Awon akojo',
        'SavedSearch' => 'Awon awari ti o ti fi pamo',
        'UpgradeWizard' => 'Oluseto Igbesoke',
        'Trackers' => 'Awon olutopa',
        'TrackerSessions' => 'Awon akoko itopa',
        'TrackerQueries' => 'Oju ipa awon ibeere',
        'FAQ' => 'FAQ',
        'Newsletters' => 'Iwe iroyin',
        'SugarFeed' => 'SuiteCRM ifunni',
        'SugarFavorites' => 'Awon SuiteCRM Ayanfe',

        'OAuthKeys' => 'OAuth Onibara Awon kokoro',
        'OAuthTokens' => 'Awon ami OAuth',
        'OAuth2Clients' => 'Awon onibara OAuth',
        'OAuth2Tokens' => 'Awon ami OAuth',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Ile',
        'Dashboard' => 'Dasibodu',
        'Contacts' => 'Kontati',
        'Accounts' => 'Akanti',
        'Opportunities' => 'Anfaani',
        'Cases' => 'Isele',
        'Notes' => 'Akosile',
        'Calls' => 'Ipe',
        'Emails' => 'Emaili',
        'EmailTemplates' => 'Imeeli - Awon awose',
        'Meetings' => 'Ipade',
        'Tasks' => 'Ise',
        'Calendar' => 'Kalenda',
        'Leads' => 'Yorisi',
        'Activities' => 'Ise-sise',
        'History' => 'Itan',
        'Bugs' => 'Awon kokoro',
        'KBDocuments' => 'KBDocument',
        'Feeds' => 'RSS',
        'iFrames' => 'Awon Ojula mi',
        'TimePeriods' => 'Awon akoko ti akoko',
        'Project' => 'Ise agbese',
        'ProjectTask' => 'Ise agbese sise',
        'Prospects' => 'Ifojusi',
        'Campaigns' => 'Ipolongo',
        'Documents' => 'Iwe ase',
        'Sync' => 'Isisepo',
        'Users' => 'Olumulo',
        'SugarFavorites' => 'Awon SuiteCRM Ayanfe',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Beeni',
        '2' => 'Rara',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Oluyanju',
        'Competitor' => 'Oludije',
        'Customer' => 'Onibara',
        'Integrator' => 'Alakoso',
        'Investor' => 'Oludokoowo',
        'Partner' => 'Alabasepo',
        'Press' => 'Te',
        'Prospect' => 'Afojusona',
        'Reseller' => 'Alatunta',
        'Other' => 'Omiiran',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'Aso',
        'Banking' => 'Ifowopamo',
        'Biotechnology' => 'Bayotekinoloji',
        'Chemicals' => 'Awon kemikali',
        'Communications' => 'Ibaraenisoro',
        'Construction' => 'Ikole',
        'Consulting' => 'Ijumosoro',
        'Education' => 'Eko',
        'Electronics' => 'Ero to n lo na',
        'Energy' => 'Agbara',
        'Engineering' => 'Ise sise',
        'Entertainment' => 'Idaraya',
        'Environmental' => 'Ayika',
        'Finance' => 'Isuna',
        'Government' => 'Ijoba',
        'Healthcare' => 'Itoju ilera',
        'Hospitality' => 'Aajo si alejo',
        'Insurance' => 'Iseduro',
        'Machinery' => 'Ero',
        'Manufacturing' => 'Sise nnkan lopo',
        'Media' => 'Awọn oun igberohinjade',
        'Not For Profit' => 'Ko si fun ere',
        'Recreation' => 'Idanilaraya',
        'Retail' => 'Alagbata',
        'Shipping' => 'Sowo',
        'Technology' => 'Ona ero',
        'Telecommunications' => 'Ibara eni soro',
        'Transportation' => 'Iṣinipopada',
        'Utilities' => 'Nnkan elo',
        'Other' => 'Omiiran',
    ),
    'lead_source_default_key' => 'Self Generated',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Ipe tutu',
        'Existing Customer' => 'Onibara ti o wa tele',
        'Self Generated' => 'Ti ara ẹni',
        'Employee' => 'Osise',
        'Partner' => 'Alabasepo',
        'Public Relations' => 'Ibatan si gbogbo gbo',
        'Direct Mail' => 'Ifiranṣẹ Taara',
        'Conference' => 'Apejo',
        'Trade Show' => 'Iṣowo Fihan',
        'Web Site' => 'Oju-iwe ayelujara',
        'Word of mouth' => 'Oro enu',
        'Email' => 'Emaili',
        'Campaign' => 'Ipolongo',
        'Other' => 'Omiiran',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Isowo ti o wa tele',
        'New Business' => 'Owo titun',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Wiwọle',
        'Investment' => 'Idoko',
        'Expected_Revenue' => 'O ti ṣe yẹ Wiwa',
        'Budget' => 'Isuna',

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
        'Primary Decision Maker' => 'Ẹlẹda ipinnu akọkọ',
        'Business Decision Maker' => 'Oludari Ẹlẹṣẹ Ọja',
        'Business Evaluator' => 'Oniṣiṣowo Iṣowo',
        'Technical Decision Maker' => 'Imọran Ẹlẹda ipinnu',
        'Technical Evaluator' => 'Imọ imọ-ẹrọ',
        'Executive Sponsor' => 'Alase onigbowo',
        'Influencer' => 'Gbiyanju',
        'Other' => 'Omiiran',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primary Contact',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Olubasọrọ akọkọ',
        'Alternate Contact' => 'Olubasọrọ miiran',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'Ipele 15',
        'Net 30' => 'Ipele 30',
    ),
    'sales_stage_default_key' => 'Prospecting',
    'sales_stage_dom' => array(
        'Prospecting' => 'Ireti',
        'Qualification' => 'Qualification',
        'Needs Analysis' => 'Nilo alaye',
        'Value Proposition' => 'Iṣeduro iye',
        'Id. Decision Makers' => 'Didamo awon oluse ipinu',
        'Perception Analysis' => 'Iwadi Irojade',
        'Proposal/Price Quote' => 'Proposal/Price Quote',
        'Negotiation/Review' => 'Idunadura/Atunyewo',
        'Closed Won' => 'Pade aseyori',
        'Closed Lost' => 'Pade ti sonu',
    ),
    'sales_probability_dom' => // keys must be the same as sales_stage_dom
        array(
            'Prospecting' => 'mewa',
            'Qualification' => 'ogun',
            'Needs Analysis' => 'Aarundinlogbon',
            'Value Proposition' => 'ogbon',
            'Id. Decision Makers' => '40',
            'Perception Analysis' => 'Aadota',
            'Proposal/Price Quote' => '65',
            'Negotiation/Review' => '80',
            'Closed Won' => 'Ogorun',
            'Closed Lost' => '0',
        ),
    'activity_dom' => array(
        'Call' => 'Ipe',
        'Meeting' => 'Ipade',
        'Task' => 'Ise',
        'Email' => 'Emaili',
        'Note' => 'Akosile',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'Ogbeni.',
        'Ms.' => 'Ms.',
        'Mrs.' => 'Iyaafin.',
        'Miss' => 'Omidan',
        'Dr.' => 'Dokita.',
        'Prof.' => 'Ojogbon.',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Pretty URL (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => 'Iseju kan saaju',
        300 => 'Iseju marun saaju',
        600 => 'Iseju mewa saaju',
        900 => 'Iseju meedogun saaju',
        1800 => 'ogbon iseju saaju',
        3600 => 'Wakati kan saaju',
        7200 => 'Wakati meji saaju',
        10800 => 'Wakati meta saaju',
        18000 => 'Wakati marun saaju',
        86400 => 'Ojo kan saaju',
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
        3600 => 'wakati kan',
        7200 => 'wakati meji',
        10800 => 'wakati meta',
        18000 => '5 hours',
        86400 => 'ojo kan',
    ),

    'task_priority_default' => 'Medium',
    'task_priority_dom' => array(
        'High' => 'Giga',
        'Medium' => 'Aarin',
        'Low' => 'Kekere',
    ),
    'task_status_default' => 'Not Started',
    'task_status_dom' => array(
        'Not Started' => 'Ko ti bere',
        'In Progress' => 'Ni ilosiwaju',
        'Completed' => 'Ti pari',
        'Pending Input' => 'Ti nwọle Ti nwọle',
        'Deferred' => 'Ti da duro',
    ),
    'meeting_status_default' => 'Planned',
    'meeting_status_dom' => array(
        'Planned' => 'Iseto',
        'Held' => 'Waye',
        'Not Held' => 'Ko waye',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'WebEx',
    ),
    'meeting_type_dom' => array(
        'Other' => 'Omiiran',
        'Sugar' => 'SuiteCRM',
    ),
    'call_status_default' => 'Planned',
    'call_status_dom' => array(
        'Planned' => 'Iseto',
        'Held' => 'Waye',
        'Not Held' => 'Ko waye',
    ),
    'call_direction_default' => 'Outbound',
    'call_direction_dom' => array(
        'Inbound' => 'Oun\'bo',
        'Outbound' => 'On\'lo',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'Titun',
        'Assigned' => 'Ayan si',
        'In Process' => 'Ni Ilana',
        'Converted' => 'Yipada',
        'Recycled' => 'Atunlo',
        'Dead' => 'Ti ku',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'Giga',
        'P2' => 'Aarin',
        'P3' => 'Kekere',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Olumulo deede',
        'Administrator' => 'Alakoso',
    ),
    'user_status_dom' => array(
        'Active' => 'Alaapon',
        'Inactive' => 'Aiṣiṣẹ',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'Imeeli koodu',
    ),
    'employee_status_dom' => array(
        'Active' => 'Alaapon',
        'Terminated' => 'Fopin si',
        'Leave of Absence' => 'Fi isanwo silẹ',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'MSN',
        'Yahoo!' => 'Yahoo!',
        'AOL' => 'AOL',
    ),
    'project_task_priority_options' => array(
        'High' => 'Giga',
        'Medium' => 'Aarin',
        'Low' => 'Low',
    ),
    'project_task_priority_default' => 'Medium',

    'project_task_status_options' => array(
        'Not Started' => 'Ko ti bere',
        'In Progress' => 'Ni ilosiwaju',
        'Completed' => 'Ti pari',
        'Pending Input' => 'Ti nwọle Ti nwọle',
        'Deferred' => 'Ti da duro',
    ),
    'project_task_utilization_options' => array(
        '0' => 'kosi',
        '25' => 'Aarundinlogbon',
        '50' => 'Aadota',
        '75' => 'Marundilogorin',
        '100' => 'Ogorun',
    ),

    'project_status_dom' => array(
        'Draft' => 'Akopamo',
        'In Review' => 'Ni atunyewo',
        'Underway' => 'Labẹ',
        'On_Hold' => 'Wa ni idaduro',
        'Completed' => 'Ti pari',
    ),
    'project_status_default' => 'Draft',

    'project_duration_units_dom' => array(
        'Days' => 'Ojo',
        'Hours' => 'Wakati',
    ),

    'activity_status_type_dom' => array(
        '' => 'Kosi',
        'active' => 'Alaapon',
        'inactive' => 'Aiṣiṣẹ',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Accounts',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Akanti',
        'Opportunities' => 'Anfaani',
        'Cases' => 'Isele',
        'Leads' => 'Yorisi',
        'Contacts' => 'Kontati', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Awon kokoro',
        'Project' => 'Ise agbese',

        'Prospects' => 'Ifojusi',
        'ProjectTask' => 'Ise agbese sise',

        'Tasks' => 'Ise',

        'AOS_Contracts' => 'Adehun',
        'AOS_Invoices' => 'Rìsíìtì',
        'AOS_Quotes' => 'Isiro',
        'AOS_Products' => 'Oja',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Akanti',
        'Contacts' => 'Kontati',
        'Opportunities' => 'Anfaani',
        'Campaigns' => 'Ipolongo',
        'Tasks' => 'Ise',
        'Emails' => 'Emaili',

        'Bugs' => 'Awon kokoro',
        'Project' => 'Ise agbese',
        'ProjectTask' => 'Ise agbese sise',
        'Prospects' => 'Ifojusi',
        'Cases' => 'Isele',
        'Leads' => 'Yorisi',

        'Meetings' => 'Ipade',
        'Calls' => 'Ipe',

        'AOS_Contracts' => 'Adehun',
        'AOS_Invoices' => 'Rìsíìtì',
        'AOS_Quotes' => 'Isiro',
        'AOS_Products' => 'Oja',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Akanti',
        'Contacts' => 'Kontati',
        'Tasks' => 'Ise',
        'Opportunities' => 'Anfaani',

        'Bugs' => 'Awon kokoro',
        'Cases' => 'Isele',
        'Leads' => 'Yorisi',

        'Project' => 'Ise agbese',
        'ProjectTask' => 'Ise agbese sise',

        'Prospects' => 'Ifojusi',

        'AOS_Contracts' => 'Adehun',
        'AOS_Invoices' => 'Rìsíìtì',
        'AOS_Quotes' => 'Isiro',
        'AOS_Products' => 'Oja',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Isiro',
        'AOS_Invoices' => 'Risiti',
        'AOS_Contracts' => 'Awon adehun',
    ),
    'issue_priority_default_key' => 'Medium',
    'issue_priority_dom' => array(
        'Urgent' => 'Kiakia',
        'High' => 'Giga',
        'Medium' => 'Aarin',
        'Low' => 'Kekere',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Ti gba',
        'Duplicate' => 'Eda-iwe',
        'Closed' => 'Pade',
        'Out of Date' => 'Ojo ti lo lori e',
        'Invalid' => 'Aifẹsẹmulẹ',
    ),

    'issue_status_default_key' => 'New',
    'issue_status_dom' => array(
        'New' => 'Titun',
        'Assigned' => 'Ayan si',
        'Closed' => 'Pade',
        'Pending' => 'Ni isunmotosi',
        'Rejected' => 'Ko',
    ),

    'bug_priority_default_key' => 'Medium',
    'bug_priority_dom' => array(
        'Urgent' => 'Kiakia',
        'High' => 'Giga',
        'Medium' => 'Aarin',
        'Low' => 'Kekere',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Ti gba',
        'Duplicate' => 'Eda-iwe',
        'Fixed' => 'Ti o wa titi',
        'Out of Date' => 'Ojo ti lo lori e',
        'Invalid' => 'Aifẹsẹmulẹ',
        'Later' => 'Nigbamii',
    ),
    'bug_status_default_key' => 'New',
    'bug_status_dom' => array(
        'New' => 'Titun',
        'Assigned' => 'Ayan si',
        'Closed' => 'Pade',
        'Pending' => 'Ni isunmotosi',
        'Rejected' => 'Ko',
    ),
    'bug_type_default_key' => 'Bug',
    'bug_type_dom' => array(
        'Defect' => 'Aṣiṣe',
        'Feature' => 'Eya',
    ),
    'case_type_dom' => array(
        'Administration' => 'Isakoso',
        'Product' => 'Oja',
        'User' => 'Olumulo',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Ninu',
        'Forum' => 'Apero',
        'Web' => 'Web',
        'InboundEmail' => 'Emaili',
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
        'Accounts' => 'Akanti',
        'Activities' => 'Akitiyan',
        'Bugs' => 'Awon kokoro',
        'Calendar' => 'Kalenda',
        'Calls' => 'Awon ipe',
        'Campaigns' => 'Ipolongo',
        'Cases' => 'Isele',
        'Contacts' => 'Kontati',
        'Currencies' => 'Awon owo',
        'Dashboard' => 'Dasibodu',
        'Documents' => 'Awon iwe ase',
        'Emails' => 'Emaili',
        'Feeds' => 'Awan Ijẹ',
        'Forecasts' => 'Awọn asọtẹlẹ',
        'Help' => 'Iranlowo',
        'Home' => 'Ile',
        'Leads' => 'Yorisi',
        'Meetings' => 'Ipade',
        'Notes' => 'Akosile',
        'Opportunities' => 'Awon Anfaani',
        'Outlook Plugin' => 'Asayan Outlook',
        'Projects' => 'Awon Ise agbese',
        'Quotes' => 'Isiro',
        'Releases' => 'Idasile',
        'RSS' => 'RSS',
        'Studio' => 'Ile isise',
        'Upgrade' => 'Igbesoke',
        'Users' => 'Onilo',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Sise eto',
        'Active' => 'Alaapon',
        'Inactive' => 'Aiṣiṣẹ',
        'Complete' => 'Ti pari',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Itaja lori ero',
        'Mail' => 'Meeli',
        'Email' => 'Emaili',
        'Print' => 'Te jade',
        'Web' => 'Web',
        'Radio' => 'Redio',
        'Television' => 'Telifisionu',
        'NewsLetter' => 'Iwe iroyin',
        'Survey' => 'Iwadi',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Oseese',
        'Monthly' => 'Osoosu',
        'Quarterly' => 'Ni idamerin',
        'Annually' => 'Odoodun',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'Osu Kinni',
        '2' => 'Osu Keji',
        '3' => 'Oṣu Keta',
        '4' => 'Oṣu Kerin',
        '5' => 'Osu Karun',
        '6' => 'Osu kefa',
        '7' => 'Osu Keje',
        '8' => 'Osu Kejo',
        '9' => 'Osu Kesan',
        '10' => 'Osu Kewa',
        '11' => 'Osu Kokanla',
        '12' => 'Osu Kejila',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'Osu Kinni',
        '2' => 'Osu Keji',
        '3' => 'Osu Keta',
        '4' => 'Osu Kerin',
        '5' => 'Osu Karun',
        '6' => 'Osu Kefa',
        '7' => 'Osu Keje',
        '8' => 'Osu Kejo',
        '9' => 'Osu Kesan',
        '10' => 'Osu Kewa',
        '11' => 'Osu Kokanla',
        '12' => 'Osu Kejila',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Ojo-Aiku',
        '2' => 'Ojo-Aje',
        '3' => 'Ojo-Ishegun',
        '4' => 'Ojoru',
        '5' => 'Ojobo',
        '6' => 'Ojo-Eti',
        '7' => 'Ojo-Abameta',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Ojo-Aiku',
        '2' => 'Ojo-Aje',
        '3' => 'Ojo-Ishegun',
        '4' => 'Ojoru',
        '5' => 'Ojobo',
        '6' => 'Ojo-Eti',
        '7' => 'Ojo Abameta',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'owuro',
        'pm' => 'pm',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'Owuro',
        'PM' => 'PM',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Personal',
        'group' => 'Akojopo',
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
        'group' => 'Akojopo',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Personal',
        'group' => 'Akojopo',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Ni isunmotosi',
        'running' => 'Running',
        'failed' => 'Kuna',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Ti pari'
    ],

    'dom_processes_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Ni isunmotosi',
        'running' => 'Running',
        'failed' => 'Kuna',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Ti pari'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'Queueing',
        'processing' => 'Processing',
        'finalizing' => 'Finalizing',
        'completed' => 'Ti pari',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'Personal',
        'group' => 'Akojopo',
        'system' => 'System',
        'system-override' => 'System Override',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Alaapon',
        'Inactive' => 'Aiṣiṣẹ',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Multi Word Search',
      'single' => 'Single Word Search',
    ],

    'dom_email_types' => array(
        'out' => 'Ran se',
        'archived' => 'Ti fipamọ',
        'draft' => 'Akopamo',
        'inbound' => 'Oun\'bo',
        'campaign' => 'Ipolongo',
    ),
    'dom_email_status' => array(
        'archived' => 'Ti fipamọ',
        'closed' => 'Pade',
        'draft' => 'Kolo',
        'read' => 'Ka',
        'replied' => 'Fèsì',
        'sent' => 'Ran se',
        'send_error' => 'Asise Iranse',
        'unread' => 'Aika',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Ti fipamọ',
    ),

    'dom_email_server_type' => array(
        '' => 'Kosi',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => 'Kosi',
        'createcase' => 'Da ejo',
        'bounce' => 'Mimu t\'on ta',
    ),
    'dom_email_distribution' => array(
        '' => 'Kosi',
        'direct' => 'Firanse taara',
        'roundRobin' => 'Round-Robin',
        'leastBusy' => 'Ko sise julo',
    ),
    'dom_email_errors' => array(
        1 => 'Yan onilo kan pere nigbati o dari awon ohun kan.',
        2 => 'Ogbodo fi awon ohun kan ti o seyewo nikan nigbati o ba safihan awon nkan ranse.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Beeni',
        'bool_false' => 'Rara',
    ),
    'dom_int_bool' => array(
        1 => 'Beeni',
        0 => 'Rara',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Beeni',
        '0' => 'Rara',
    ),
    'dom_switch_bool' => array(
        'on' => 'Beeni',
        'off' => 'Rara',
        '' => 'Rara',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'SuiteCRM Email Client',
        'mailto' => 'External Email Client',
    ),

    'dom_editor_type' => array(
        'none' => 'Direct HTML',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Default Email Format',
        'html' => 'HTML Email',
        'plain' => 'Plain Text Email',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Past Run Time, Not Executed',
        'ready' => 'Setan',
        'in progress' => 'Ni ilosiwaju',
        'failed' => 'Kuna',
        'completed' => 'Ti pari',
        'no curl' => 'Not Run: No cURL available',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Alaapon',
        'Inactive' => 'Aiṣiṣẹ',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Iseju',
        'hour' => 'Wakati',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Tita',
        'Knowledege Base' => 'Ifilele Imo',
        'Sales' => 'Tita',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Ti fipamọ',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'Legbekegbe tita',
        'Product Brochures' => 'Panfuleti oja',
        'FAQ' => 'FAQ',
    ),

    'document_status_dom' => array(
        'Active' => 'Alaapon',
        'Draft' => 'Akopamo',
        'FAQ' => 'FAQ',
        'Expired' => 'Pari',
        'Under Review' => 'Labe agbeyewo',
        'Pending' => 'Ni isunmotosi',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Mail Merge',
        'eula' => 'EULA',
        'nda' => 'NDA',
        'license' => 'Adehun iwe-ase',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Ti gba',
        'decline' => 'Ko sile',
        'tentative' => 'Atoka',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Ti gba',
        'decline' => 'Sile',
        'tentative' => 'Atoka',
        'none' => 'Kosi',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => 'Meedogun',
        '30' => 'ogbon',
        '45' => 'Mokanlelogoji',
    ),
    'repeat_type_dom' => array(
        '' => 'Kosi',
        'Daily' => 'Lojoojumo',
        'Weekly' => 'Oseese',
        'Monthly' => 'Osoosu',
        'Yearly' => 'Odoodun',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'ojo(awon)',
        'Weekly' => 'ose(awon)',
        'Monthly' => 'osu(awon)',
        'Yearly' => 'odun(awon)',
    ),

    'duration_dom' => array(
        '' => 'Kosi',
        '900' => 'iseju meedogun',
        '1800' => 'ogbon iseju',
        '2700' => 'iseju marundinlaadota',
        '3600' => 'wakati kan',
        '5400' => 'wakati kan ati abo',
        '7200' => 'wakati meji',
        '10800' => 'wakati meta',
        '21600' => 'wakati mefa',
        '86400' => 'ojo kan',
        '172800' => 'ojo meji',
        '259200' => 'ojo meta',
        '604800' => 'ose kan',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Default',
        'seed' => 'Seed',
        'exempt_domain' => 'Suppression List - By Domain',
        'exempt_address' => 'Suppression List - By Email Address',
        'exempt' => 'Suppression List - By Id',
        'test' => 'Igbeyewo',
    ),

    'email_settings_num_dom' => array(
        '10' => 'mewa',
        '20' => 'ogun',
        '50' => 'Aadota',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Alaapon',
        'draft' => 'Akopamo',
        'scheduled' => 'Scheduled',
        'pending_send' => 'Pending Send',
        'aborted' => 'Aborted',
        'sending' => 'Sending',
        'sent' => 'Ran se',
        'paused' => 'Paused',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Prevent sending to duplicate records and email addresses',
        'record' => 'Prevent sending to duplicate records',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'Ko ti bere',
        'in_progress' => 'Ni ilosiwaju',
        'finished' => 'Finished',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legacy',
        'marketing' => 'Tita',
        'survey' => 'Iwadi',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'Bounced Messages,Other',
        'invalid email' => 'Bounced Messages,Invalid Email',
        'link' => 'Click-thru Link',
        'viewed' => 'Ifiranse ti a ti wo',
        'removed' => 'Opted Out',
        'lead' => 'Leads Created',
        'contact' => 'Kontati ti a da',
        'blocked' => 'Suppressed by address or domain',
        'Survey' => 'Survey answered',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Kontati',
        'Users' => 'Onilo',
        'Prospects' => 'Awon ifojusi',
        'Leads' => 'Yorisi',
        'Accounts' => 'Akanti',
    ),
    'merge_operators_dom' => array(
        'like' => 'Ni',
        'exact' => 'Gangan',
        'start' => 'Bere pelu',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Beeni',
        'false' => 'Rara',
        'required' => 'Ti beere',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Disabled',
        1 => 'Enabled',
        2 => 'Filter',
        3 => 'Default selected filter',
        4 => 'Only filter',
    ),

    'projects_priority_options' => array(
        'high' => 'Giga',
        'medium' => 'Aarin',
        'low' => 'Kekere',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Ko ti bere',
        'inprogress' => 'Ni ilosiwaju',
        'completed' => 'Ti pari',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Expand Legend',
        'collapselegend' => 'Ṣọhin Iroyin',
        'clickfordrilldown' => 'Tẹ fun Drilldown',
        'detailview' => 'Awon alaye die sii...',
        'piechart' => 'Iwe apẹrẹ ọkọ',
        'groupchart' => 'Iwe apẹrẹ ọkọ',
        'stackedchart' => 'Stacked Chart',
        'barchart' => 'Bar Chart',
        'horizontalbarchart' => 'Horizontal Bar Chart',
        'linechart' => 'Line Chart',
        'noData' => 'Data not available',
        'print' => 'Te jade',
        'pieWedgeName' => 'sections',
    ),
    'release_status_dom' => array(
        'Active' => 'Alaapon',
        'Inactive' => 'Aiṣiṣẹ',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Single Quote (\')',
        '"' => 'Double Quote (")',
        '' => 'Kosi',
        'other' => 'Omiiran:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '.',
        ':' => ':',
        '|' => '|',
        'other' => 'Omiiran:',
    ),
    'link_target_dom' => array(
        '_blank' => 'Abala tuntun',
        '_self' => 'Abala kan náà',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Do not auto-refresh',
        '30' => 'Gbogbo ogbon aaya',
        '60' => 'Gbogbo iseju kan',
        '180' => 'Gbogbo iseju meta',
        '300' => 'Gbogbo iseju marun',
        '600' => 'Gbogbo iseju mewa',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Ma se',
        '30' => 'Gbogbo ogbon aaya',
        '60' => 'Gbogbo iseju kan',
        '180' => 'Gbogbo iseju meta',
        '300' => 'Gbogbo iseju marun',
        '600' => 'Gbogbo iseju mewa',
    ),
    'date_range_search_dom' => array(
        '=' => 'Je gbe',
        'not_equal' => 'Not On',
        'greater_than' => 'Leyin',
        'less_than' => 'Saaju',
        'last_7_days' => 'Ojo meje seyin',
        'next_7_days' => 'Ojo meje Itele',
        'last_30_days' => 'Ogbon ojo seyin',
        'next_30_days' => 'Ogbon ojo itele',
        'last_month' => 'Osu to koja',
        'this_month' => 'Osu yii',
        'next_month' => 'Osu to n bo',
        'last_year' => 'Odun to koja',
        'this_year' => 'Odun yii',
        'next_year' => 'Odun to nbo',
        'between' => 'Owa larin',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Je gbe',
        'not_equal' => 'Ko dogba',
        'greater_than' => 'Tobi ju',
        'greater_than_equals' => 'Tobi ju tabi kere si',
        'less_than' => 'Kere si',
        'less_than_equals' => 'Kere si tabi tobi ju',
        'between' => 'Owa larin',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Ẹda-iwe',
        'move' => 'Gbe',
        'donothing' => 'Ma se nkankan',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Results',
    'ERR_SEARCH_INVALID_QUERY' => 'An error has occurred while performing the search. Your query syntax might not be valid.',
    'ERR_SEARCH_NO_RESULTS' => 'No results matching your search criteria. Try broadening your search.',
    'LBL_SEARCH_PERFORMED_IN' => 'Search performed in',
    'LBL_EMAIL_CODE' => 'Imeeli koodu:',
    'LBL_SEND' => 'Firanṣẹ',
    'LBL_SEND_BUTTON_TITLE' => 'Firanṣẹ',
    'LBL_LOGOUT' => 'Jade sita',
    'LBL_LOGOUT_SUCCESS' => 'Logout Success',
    'LBL_LOGGED_OUT_MESSAGE' => 'You have been logged out',
    'LBL_LOGIN_AGAIN' => 'To login again ',
    'LBL_TOUR_NEXT' => 'Lehin',
    'LBL_TOUR_SKIP' => 'Fo',
    'LBL_TOUR_BACK' => 'Pada',
    'LBL_TOUR_TAKE_TOUR' => 'Take the tour',
    'LBL_MOREDETAIL' => 'Awon alaye die sii', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Edit Inline', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'Wo', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Filter', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Fikun', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Fi Àdírẹ́sì Email Sí i', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Toju/Fihan', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Paare', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Parẹ', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'vCard', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Yo kuro', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Remove Email Address', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Opt Out',
    'LBL_ID_FF_INVALID' => 'Make Invalid',
    'LBL_ADD' => 'Fikun', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Logo ile-ise', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Connectors Popups',
    'LBL_CLOSEINLINE' => 'Pade',
    'LBL_VIEWINLINE' => 'Wo',
    'LBL_INFOINLINE' => 'Alaye',
    'LBL_PRINT' => 'Te jade',
    'LBL_HELP' => 'Iranlowo',
    'LBL_ID_FF_SELECT' => 'Yan',
    'DEFAULT' => 'Ipile',
    'LBL_SORT' => 'Toleseese',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Enable SMTP over SSL or TLS?',
    'LBL_NO_ACTION' => 'Ko si igbese nipa orukọ naa:%s',
    'LBL_NO_SHORTCUT_MENU' => 'Ko si awon ise kankan nile.',
    'LBL_NO_DATA' => 'Ko si Data',

    'LBL_ROUTING_FLAGGED' => 'ṣeto asia',
    'LBL_ROUTING_TO' => 'si',
    'LBL_ROUTING_TO_ADDRESS' => 'si adiresi',
    'LBL_ROUTING_WITH_TEMPLATE' => 'pẹlu awoṣe',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Igbasilẹ yii ni awọn nọmba ni Awọn nọmba Office ati Awọn adirẹsi adirẹsi. Lati ṣe atunkọ awọn iye wọnyi pẹlu Foonu Ọfiisi ti o wa ati Adirẹsi ti Ẹka ti o yan, tẹ "O DARA". Lati tọju awọn iye ti isiyi, tẹ "Fagilee".',
    'LBL_DROP_HERE' => '[Fi sibi]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Ṣiṣẹ Gmail&#153; awọn aṣiṣe',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Oruko',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Awọn Ohun elo Ifiranṣẹ Mail ti njade lọ',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'Ọrọigbaniwọle SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP Port',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'SMTP Server',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP Username',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Default',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Ikilo Nsonu oruko onilo ati oro igbaniwole fun iroyin maili ti njade.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Please set an External OAuth Connection.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Warning: A password has not been set.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Warning: Missing credentials',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Seto maili awon iroyin lati wo awon emaili ti o wole bo lati emaili re.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Provide SMTP mail server information to use for outgoing email in Mail Accounts.',
    'ERR_TIMEOUT' => "Forced failure on timeout",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Setan',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Parẹ',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Si:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Cc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Bcc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'To/Cc/Bcc',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'Adiresi emaili',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Filter',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Oruko',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Kori Adiresi kankan',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Fipamo ati Fikun si iwe adiresi',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Yan awon olugba emaili',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Iwe adiresi',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Warning! The outbound account you are trying to delete is associated to an existing inbound account. Are you sure you want to continue?',
    'LBL_EMAIL_ADDRESSES' => 'Email Addresses',
    'LBL_EMAIL' => 'Emaili',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'Adiresi emaili',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'You have confirmed that your email address has been opted in: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Unable to confirm email address',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Wọle sinu SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Ise sise',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Sopo',
    'LBL_EMAIL_ATTACHMENT' => 'Sopo',
    'LBL_EMAIL_ATTACHMENTS' => 'Lati ero agbegbe',
    'LBL_EMAIL_ATTACHMENTS2' => 'Lati inu awon iwe-ase SuiteCRM',
    'LBL_EMAIL_ATTACHMENTS3' => 'Template Attachments',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Faili',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Iwe ase',
    'LBL_EMAIL_BCC' => 'BCC',
    'LBL_EMAIL_CANCEL' => 'Fagile',
    'LBL_EMAIL_CC' => 'CC',
    'LBL_EMAIL_CHARSET' => 'Character Set',
    'LBL_EMAIL_CHECK' => 'Wo Maili',
    'LBL_EMAIL_CHECKING_NEW' => 'Sayewo Fun Email Titun',
    'LBL_EMAIL_CHECKING_DESC' => 'Jowo, fun wa ni akoko die... <br> <br> Ti eyi ba je ayewo akoko fun akkant Imeeli re, o le gba akoko die.',
    'LBL_EMAIL_CLOSE' => 'Pade',
    'LBL_EMAIL_COFFEE_BREAK' => 'Sisayewo fun Imeeli titun. <br> <br> Awon imeeli akkant nla le gba akoko die.',

    'LBL_EMAIL_COMPOSE' => 'Emaili',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Jowo te olugba tabi awon olugba fun emaili yi.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Ara emaili yi sofo. firanse be?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Emaili yi o ni akori. firanse be?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(ko si koko-oro)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Please enter valid email address for To, CC and BCC fields',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Pa email yi re?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Nje o da e loju pe o fe pa ibuwolu yii re?',

    'LBL_EMAIL_SENT_SUCCESS' => 'Emaili ti lo',

    'LBL_EMAIL_CREATE_NEW' => '--Create On Save--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Opo',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Sófo',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Ojo ti a fi ranse ni ipa olufiranse',
    'LBL_EMAIL_DATE_TODAY' => 'Oni',
    'LBL_EMAIL_DELETE' => 'Paare',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Pa awon ifiranse ti o yan yii re?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Emaili ti pare daada.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Pipare ifiranse',
    'LBL_EMAIL_DETAILS' => 'Details',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Adiresi akoko nikan ni amo lo nigba ti a ba sise pelu awon olubasoro

Nikan adirẹsi Adirẹsi ni ao lo nigbati o ba n ṣiṣẹ pẹlu Awọn olubasọrọ.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Da idoti nu',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Deleting outbound server',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Clearing cache files',
    'LBL_EMAIL_EMPTY_MSG' => 'No emails to display.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Ko si adirẹsi imeeli lati han.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Oruko folda gbodo je oto atipe ko gbodo wa lofo. Jowo gbiyanju leekansi.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Ko le pa folda rẹ. Boya folda tabi awọn ọmọ rẹ ni awọn apamọ tabi apoti ifiweranṣẹ ti o ni nkan ṣe.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Ko le ṣe ipinnu folda ti a pinnu lati o tọ. Gbiyanju lẹẹkansi.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Jowo sayewo awon eto re.',
    'LBL_EMAIL_ERROR_DESC' => 'A ri awon asise: ',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'O ko ni ase lati wole si aaye yi. Kan si olutoju saiti re lati gba ase.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'Oruko awon folda SuiteCRM gbodo je oto.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Jọwọ tẹ diẹ ninu awọn àwárí àwárí.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Asise ti sele',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Ifiranṣẹ ti o kuro lati Server',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Boya ifiranṣẹ ti yo kuro lati Server tabi gbe lọ si folda miiran',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Asopọ si olupin imeli naa kuna. Jowo kan si Alakoso rẹ',
    'LBL_EMAIL_ERROR_MOVE' => 'Gbigbe imeeli laarin awọn apèsè ati / tabi awọn iwe apamọ mail ko ni atilẹyin ni akoko yii.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Asise wa nibi gbigbe',
    'LBL_EMAIL_ERROR_NAME' => 'A bere fun oruko kan.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Lati Ṣiṣe Adirẹsi ti beere fun. Jowo fun fun wa ni imeli re to je otito.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Jọwọ pese faili kan.',
    'LBL_EMAIL_ERROR_SERVER' => 'A nilo adirẹsi olupin ifiweranṣẹ.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Iwe apamọ naa le ma ti fipamọ.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Aṣiṣe ti ṣẹlẹ nigba ti o ba pẹlu olupin mail.',
    'LBL_EMAIL_ERROR_USER' => 'A bere fun oruko iwole.',
    'LBL_EMAIL_ERROR_PORT' => 'A nilo adirẹsi olupin ifiweranṣẹ.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'A nilo bèèrè olupin.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'A beere fun Folda abojuto.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'A beere fun Folda idoti.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Alaye yii ko si',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Ko si olupin olupin ti o njade ti o kan pato.',
    'LBL_EMAIL_ERROR_SENDING' => 'Aṣiṣe Fifiranṣẹ Imeeli. Jowo kan si alabojuto rẹ fun iranlọwọ.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Folda',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Fikun',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Fi Folda tuntun kun',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Fun folda loruko miiran',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Fipamọ',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Fi folda yii kun',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'A ko le yi folda yii pada',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Se o da e loju pe o fe pa folda yii re? Ilana yii ko se yipada. Piparẹ awon folda yoo kasikedi si gbogbo awon folda ti o wa ninu.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Oruko folda tuntun',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Jowo yan folda siwaju ki o to gbe igbese yii.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Isakoso folda',

    'LBL_EMAIL_FORWARD' => 'Siwaju',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Ti gbejade [[count]] of [[total]] apamọ',
    'LBL_EMAIL_FROM' => 'Lati',
    'LBL_EMAIL_GROUP' => 'akojopo',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Akojopo',
    'LBL_EMAIL_HOME_FOLDER' => 'Ile',
    'LBL_EMAIL_IE_DELETE' => 'Paare ifiweranse maili',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Ibuwolu pipare',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Se oda e loju pe ofe pa maili akant yi re?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Paarẹ aṣeyọri.',
    'LBL_EMAIL_IE_SAVE' => 'Fifipamo meeli alaye ifitonileti',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Akowọle Imeeli',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Wọle sinu SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Awọn eto Wọle wọle',
    'LBL_EMAIL_INVALID' => 'Aifẹsẹmulẹ',
    'LBL_EMAIL_LOADING' => 'Ikojopo...',
    'LBL_EMAIL_MARK' => 'Samisi',
    'LBL_EMAIL_MARK_FLAGGED' => 'As Flagged',
    'LBL_EMAIL_MARK_READ' => 'Ni kika',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'As Unflagged',
    'LBL_EMAIL_MARK_UNREAD' => 'As Unread',
    'LBL_EMAIL_ASSIGN_TO' => 'Ayan si',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Seda folda',
    'LBL_EMAIL_MENU_COMPOSE' => 'Ko si',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Pa folda re',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Da idoti nu',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Musisepo',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Clear cache files',
    'LBL_EMAIL_MENU_REMOVE' => 'Yo kuro',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Fun folda loruko miiran',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Fun folda loruko miiran',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Jowo se yiyan siwaju ki o to gbiyanyu ise yii.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Create a Folder (remote or in SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Delete a Folder (remote or in SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Empties all Trash folders for your mail accounts',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Mark these email(s) read',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Mark these email(s) unflagged',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Rename a Folder (remote or in SuiteCRM)',

    'LBL_EMAIL_MESSAGES' => 'awon ifiranse',

    'LBL_EMAIL_ML_NAME' => 'Akojo oruko',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Akojo awon adiresi ti a yan',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Akojo awon adiresi ti o wa',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-Click</b> to select multiples<br />(Mac users use <b>CMD-Click</b>)',

    'LBL_EMAIL_NO' => 'Rara',
    'LBL_EMAIL_NOT_SENT' => 'Sistem ko le seto ibeere re. Jowo kan si olutoju sistem.',

    'LBL_EMAIL_OK' => 'O dara',
    'LBL_EMAIL_ONE_MOMENT' => 'Jowo fun wa ni akoko kan...',
    'LBL_EMAIL_OPEN_ALL' => 'Sii awon ifiranse pupo',
    'LBL_EMAIL_OPTIONS' => 'Awọn aṣayan',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Quick Compose',
    'LBL_EMAIL_OPT_OUT' => 'Opted Out',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Opted Out and Invalid',
    'LBL_EMAIL_PERFORMING_TASK' => 'Performing Task',
    'LBL_EMAIL_PRIMARY' => 'Akoko',
    'LBL_EMAIL_PRINT' => 'Te jade',

    'LBL_EMAIL_QC_BUGS' => 'Awon kokoro',
    'LBL_EMAIL_QC_CASES' => 'Isele',
    'LBL_EMAIL_QC_LEADS' => 'Yorisi',
    'LBL_EMAIL_QC_CONTACTS' => 'Kontati',
    'LBL_EMAIL_QC_TASKS' => 'Ise',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Anfaani',
    'LBL_EMAIL_QUICK_CREATE' => 'Seda kiakia',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Atunko folda',
    'LBL_EMAIL_RELATE_TO' => 'Se akawe',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'View Relationships',
    'LBL_EMAIL_RECORD' => 'Email Record',
    'LBL_EMAIL_REMOVE' => 'Yo kuro',
    'LBL_EMAIL_REPLY' => 'Fesi',
    'LBL_EMAIL_REPLY_ALL' => 'Fesi si gbogbo e',
    'LBL_EMAIL_REPLY_TO' => 'Fesi si',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Gbigbapada ifiranse',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Retrieving Email Record',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Please select only one email record',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Return to Previous Module?',
    'LBL_EMAIL_REVERT' => 'Da pada',
    'LBL_EMAIL_RELATE_EMAIL' => 'Relate Email',

    'LBL_EMAIL_RULES_TITLE' => 'Rule Management',

    'LBL_EMAIL_SAVE' => 'Fipamọ',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Fipamo ati Idahun',
    'LBL_EMAIL_SAVE_DRAFT' => 'Fi asayan pamo',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Lati ojo',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Titi di ojo',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Ko si esi ti o baa awaari re mu.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Abajade awon awari',

    'LBL_EMAIL_SELECT' => 'Yan',

    'LBL_EMAIL_SEND' => 'Firanṣẹ',
    'LBL_EMAIL_SENDING_EMAIL' => 'Fifiranse Imeeli',

    'LBL_EMAIL_SETTINGS' => 'Eto',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Ohun elo Email',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Awon Imeeli Akkant',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Pa foomu re',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Sayewo Fun Email Titun',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Lati adiresi',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Imeeli adiresi fun igbeyewo Ifitonileti:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Lati Oruko',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Fesi-si Adiresi',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Synchronize All Mail Accounts',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'An email was sent to the specified email address using the provided outgoing mail settings. Please check to see if the email was received to verify the settings are correct.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'See full SMTP Log',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Perform a full synchronization?\nLarge mail accounts may take a few minutes.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Click the Shift key or the Ctrl key to select multiple folders.',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Gbogbogbo',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Seda awon akojo folda',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Satunse akojo folda',

    'LBL_EMAIL_SETTINGS_NAME' => 'Maali Oruko Akkant',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Yan nọmba nọmba apamọ fun oju-iwe ni apo-iwọle. Eto yii le beere ki oju-iwe kan ṣafikun lati le ṣe ipa.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Gbigba Akkant Imeeli pada',
    'LBL_EMAIL_SETTINGS_SAVED' => 'The settings have been saved.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Send Plain Text Emails Only',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Emails per Page',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Awon eto iwoye',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Awon aayo',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Awon folda olumulo ti o wa',
    'LBL_EMAIL_ERROR_PREPEND' => 'An email error occurred:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'Olupin ifiranse ti o jade ti o yan fun iroyin imeeli ti o nlo ni aṣiṣe. Ṣayẹwo awọn eto tabi yan olupin imeeli miiran fun iroyin imeeli.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Olupin olupin ti njade ko ni tunto lati fi imeeli ranṣẹ. Jọwọ tunto olupin imeeli ti njade tabi yan olupin mail ti njade fun iroyin imeeli ti o nlo ni Awọn Eto >> Iroyin Iwe-i-meeli.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Aami Ibuwọlu aiyipada',
    'LBL_EMAIL_SIGNATURES' => 'Awon ibuwolu',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo! Mail',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Omiiran',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Remote Folders ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[ SuiteCRM Folders ]',
    'LBL_EMAIL_SUBJECT' => 'Koko-oro',
    'LBL_EMAIL_SUCCESS' => 'Aseyori',
    'LBL_EMAIL_SUITE_FOLDER' => 'SuiteCRM folda',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Email template body is empty',
    'LBL_EMAIL_TEMPLATES' => 'Templates',
    'LBL_EMAIL_TO' => 'Si',
    'LBL_EMAIL_VIEW' => 'Wo',
    'LBL_EMAIL_VIEW_HEADERS' => 'Ifihan akole',
    'LBL_EMAIL_VIEW_RAW' => 'Display Raw Email',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Ẹya ara ẹrọ yii jẹ aṣiṣeyọri nigba lilo pẹlu POP3.',
    'LBL_DEFAULT_LINK_TEXT' => 'Default link text.',
    'LBL_EMAIL_YES' => 'Beeni',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Fi email idanwo ranse',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'A ti fi email idanwo ranse',
    'LBL_EMAIL_MESSAGE_NO' => 'Nomba ifiranse.',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Import Passed',
    'LBL_EMAIL_IMPORT_FAIL' => 'Akọjade Wọle nitori boya ifiranṣẹ ti wa tẹlẹ ti wole tabi paarẹ lati olupin',

    'LBL_LINK_NONE' => 'Kosi',
    'LBL_LINK_ALL' => 'Gbogbo',
    'LBL_LINK_RECORDS' => 'Awon Akosile',
    'LBL_LINK_SELECT' => 'Yan',
    'LBL_LINK_ACTIONS' => 'ACTIONS',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Jerisi',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Se ofe pa modulu yi de?',
    'LBL_INVALID_FILE_EXTENSION' => 'Invalid File Extension',

    'ERR_AJAX_LOAD' => 'Asise ti sele:',
    'ERR_AJAX_LOAD_FAILURE' => 'Ṣiṣe aṣiṣe kan ti n ṣe atunṣe rẹ, jọwọ gbiyanju lẹẹkansi ni akoko nigbamii.',
    'ERR_AJAX_LOAD_FOOTER' => 'Ti aṣiṣe yii ba ṣi, jọwọ jẹ ki alakoso rẹ mu Ajax kuro fun module yii',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'Apinirọtọ eleemeji ko le lo iru ohun kanna gẹgẹbi awọn oludari ẹgbẹrun. \\n\\n Jọwọ yi awọn iye pada.',
    'ERR_DELETE_RECORD' => 'Nomba igbasile gbodo je pato lati pa kontati re.',
    'ERR_EXPORT_DISABLED' => 'Exports Disabled.',
    'ERR_EXPORT_TYPE' => 'Error exporting ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'kii se email adiresi ti o wulo.',
    'ERR_INVALID_FILE_REFERENCE' => 'Invalid File Reference',
    'ERR_NO_HEADER_ID' => 'This feature is unavailable in this theme.',
    'ERR_NOT_ADMIN' => 'O ko ni eto wiwole si isakoso.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'You are not authorized to view this page. Please contact your system administrator.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'You are not authorized to view this page. Redirecting to Home Page...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Aye ti a bere fun ko si nibe:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Invalid required field:',
    'ERR_INVALID_VALUE' => 'Invalid Value:',
    'ERR_NO_SUCH_FILE' => 'File does not exist on system',
    'ERR_NO_SINGLE_QUOTE' => 'Ko le lo aami ifọkosilẹ pipe fun ',
    'ERR_NOTHING_SELECTED' => 'Jọwọ ṣe yiyan ṣaaju ṣiṣe.',
    'ERR_SELF_REPORTING' => 'Olumulo ko le se alaye fun ara re.',
    'ERR_SQS_NO_MATCH_FIELD' => 'No match for field: ',
    'ERR_SQS_NO_MATCH' => 'Ko baramu',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Please specify \'key\' index in displayParams attribute for the Meta-Data definition',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Error: The Portal Name is already assigned to another contact.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Aṣiṣe: Awọn Portal Name ni tẹlẹ sọtọ si miiran olubasọrọ',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Aṣiṣe kan ṣẹlẹ nigbati o n gbiyanju lati fipamọ si iroyin ita.',
    'ERR_NO_DB' => 'Ko le sopọ si ibi ipamọ data naa. Jowo tọka si suitecrm.log fun awọn alaye (0).',
    'ERR_DB_FAIL' => 'Iṣiro data. Jowo tọka si suitecrm.log fun alaye.',
    'ERR_DB_VERSION' => 'Awọn faili SuiteCRM {0} le ṣee lo pẹlu A SuiteCRM {1} aaye data.',

    'LBL_ACCOUNT' => 'Akanti',
    'LBL_ACCOUNTS' => 'Akanti',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Akitiyan',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Wo Lakotan',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'Wo Lakotan',
    'LBL_ADD_BUTTON' => 'Fikun',
    'LBL_ADD_DOCUMENT' => 'Fikun awon Documenti',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Fikun-un si Àkọlé Àkọlé',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Fi awọn olubasọrọ kun si Àkọlé Àkọlé',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Te lati Pade',
    'LBL_ADDITIONAL_DETAILS' => 'Additional Details',
    'LBL_ADMIN' => 'Abojuto',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Pamosi',
    'LBL_ASSIGNED_TO_USER' => 'Onilo ti ayan',
    'LBL_ASSIGNED_TO' => 'Ayan si:',
    'LBL_BACK' => 'Pada',
    'LBL_BILLING_ADDRESS' => 'Billing Address',
    'LBL_QUICK_CREATE' => 'Seda ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Open Source CRM',
    'LBL_BUGS' => 'Awon kokoro',
    'LBL_BY' => 'nipa',
    'LBL_CALLS' => 'Awon ipe',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Send Queued Campaign Emails',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Firanse',
    'LBL_CASE' => 'Isele',
    'LBL_CASES' => 'Isele',
    'LBL_CHANGE_PASSWORD' => 'Paaro pasiwodu',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Charts',
    'LBL_QUICK_CHARTS' => 'Quick Charts',
    'LBL_QUICK_HISTORY' => 'Timeline',
    'LBL_CHECKALL' => 'Mu gbogbo e',
    'LBL_CITY' => 'Ilu',
    'LBL_CLEAR_BUTTON_LABEL' => 'Parẹ',
    'LBL_CLEAR_BUTTON_TITLE' => 'Parẹ',
    'LBL_CLEARALL' => 'Pa gbogbo e re',
    'LBL_CLOSE_BUTTON_TITLE' => 'Pade',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Pade ki o si seda Titun',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Pade ki o si seda Titun',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Open Items',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Ko email',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Ko email',
    'LBL_SEARCH_DROPDOWN_YES' => 'Beeni',
    'LBL_SEARCH_DROPDOWN_NO' => 'Rara',
    'LBL_CONTACT_LIST' => 'Akojo kontati',
    'LBL_CONTACT' => 'Kontati',
    'LBL_CONTACTS' => 'Kontati',
    'LBL_CONTRACT' => 'Adehun',
    'LBL_CONTRACTS' => 'Awon adehun',
    'LBL_COUNTRY' => 'Orile-ede:',
    'LBL_CREATE_BUTTON_LABEL' => 'Seda',
    'LBL_CREATED_BY_USER' => 'Seda nipase Onilo',
    'LBL_CREATED_BY' => 'Siseda nipa',
    'LBL_CREATED_USER' => 'Seda nipase Onilo',
    'LBL_CREATED' => 'Siseda nipa',
    'LBL_CURRENT_USER_FILTER' => 'My Items',
    'LBL_CURRENCY' => 'Owo:',
    'LBL_DOCUMENTS' => 'Awon iwe ase',
    'LBL_DATE_ENTERED' => 'Ojo ti a da:',
    'LBL_DATE_MODIFIED' => 'Ojo ti a se Atunse:',
    'LBL_EDIT_BUTTON' => 'Satunko',
    'LBL_DUPLICATE_BUTTON' => 'Eda-iwe',
    'LBL_DELETE_BUTTON' => 'Paare',
    'LBL_DELETE' => 'Paare',
    'LBL_DELETED' => 'Paare',
    'LBL_LIMIT' => 'Limit: ',
    'LBL_DIRECT_REPORTS' => 'Awon itosona taara',
    'LBL_DONE_BUTTON_LABEL' => 'Setan',
    'LBL_DONE_BUTTON_TITLE' => 'Setan',
    'LBL_FAVORITES' => 'Awon ayanfe',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'Jowo yan faili vCard',
    'LBL_EMPTY_REQUIRED_VCARD' => 'vCard does not have all the required fields for this module. Please refer to suitecrm.log for details.',
    'LBL_VCARD_ERROR_FILESIZE' => 'The uploaded file exceeds the 30000 bytes size limit which was specified in the HTML form.',
    'LBL_VCARD_ERROR_DEFAULT' => 'There was an error uploading the vCard file. Please refer to suitecrm.log for details.',
    'LBL_IMPORT_VCARD' => 'Se agbewole vcard:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Se agbewole vcard',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Se agbewole vcard',
    'LBL_VIEW_BUTTON' => 'Wo',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Email as PDF',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'Email as PDF',
    'LBL_EMAILS' => 'Emaili',
    'LBL_EMPLOYEES' => 'Awon Osise',
    'LBL_ENTER_DATE' => 'Fi deeti si',
    'LBL_EXPORT' => 'Export',
    'LBL_FAVORITES_FILTER' => 'My Favorites',
    'LBL_GO_BUTTON_LABEL' => 'Lo',
    'LBL_HIDE' => 'Fi Pamo',
    'LBL_HISTORY' => 'Itan',
    'LBL_NEW' => 'Titun',
    'LBL_ID' => 'Idanimọ',
    'LBL_IMPORT' => 'Import',
    'LBL_IMPORT_STARTED' => 'Agbewole ti beere: ',
    'LBL_LAST_VIEWED' => 'Recently Viewed',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Yorisi',
    'LBL_LESS' => 'less',
    'LBL_CAMPAIGN' => 'Ipolongo:',
    'LBL_CAMPAIGNS' => 'Ipolongo',
    'LBL_CAMPAIGNLOG' => 'Akoole Ipolongo',
    'LBL_CAMPAIGN_CONTACT' => 'Ipolongo',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'Kosi',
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
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'Ifiranse ti a ti wo',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Opted Out',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Leads Created',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Yorisi',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Awon Anfaani',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Kontati ti a da',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'Akori:',
    'LBL_FOUND_IN_RELEASE' => 'Found In Release',
    'LBL_FIXED_IN_RELEASE' => 'Fixed In Release',
    'LBL_IN_EVERYWHERE' => 'In Everywhere',
    'LBL_LIST_ACCOUNT_NAME' => 'Oruko Akkant',
    'LBL_LIST_ASSIGNED_USER' => 'Olumulo',
    'LBL_LIST_CONTACT_NAME' => 'Orukọ Kan si',
    'LBL_LIST_CONTACT_ROLE' => 'Ipo kontati',
    'LBL_LIST_DATE_ENTERED' => 'Ojo ti a seda',
    'LBL_LIST_EMAIL' => 'Emaili',
    'LBL_LIST_NAME' => 'Oruko',
    'LBL_LIST_OF' => 'ti',
    'LBL_LIST_PHONE' => 'Foonu',
    'LBL_LIST_RELATED_TO' => 'Ni ibatan si',
    'LBL_LIST_USER_NAME' => 'User Name',
    'LBL_LISTVIEW_NO_SELECTED' => 'Jọwọ yan o kere ju 1 igbasilẹ lati tẹsiwaju.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Jọwọ yan o kere ju 2 igbasilẹ lati tẹsiwaju.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Awọn akosile ti a yan',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Ti yan: ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'David',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Livingstone',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Dokita.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'Code Monkey Extraordinaire',
    'LBL_COPY' => 'Ẹda-iwe',
    'LBL_CANCEL' => 'Fagile',
    'LBL_CONFIRM' => 'Jerisi',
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
    'LBL_VERIFY' => 'Sayewo',
    'LBL_RESEND' => 'Lakoja',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Asise wa nibi gbigba pada igbasile. Igbasile yii le ti wa ni pipare tabi o le ma ni ase lati wo o.',
    'LBL_PROFILE' => 'Profaili',
    'LBL_PROFILE_EDIT' => 'Edit Profile',
    'LBL_MAILMERGE' => 'Mail Merge',
    'LBL_MASS_UPDATE' => 'Mass Update',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Ko si aaye to wa fun iṣẹ Imudojuiwọn imudojuiwọn',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Opt out Primary Email',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Opt in Primary Email',
    'LBL_MEETINGS' => 'Ipade',
    'LBL_MEETING_GO_BACK' => 'Lo pada si ipade',
    'LBL_MEMBERS' => 'Omo egbe',
    'LBL_MEMBER_OF' => 'Egbe ti',
    'LBL_MODIFIED_BY_USER' => 'Atunse nipa se onilo',
    'LBL_MODIFIED_USER' => 'Atunse nipa se onilo',
    'LBL_MODIFIED' => 'Se iyipada nipasẹ',
    'LBL_MODIFIED_NAME' => 'Atunse nipa Oruko',
    'LBL_MORE' => 'Die si',
    'LBL_MY_ACCOUNT' => 'Eto mi',
    'LBL_NAME' => 'Oruko',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Seda',
    'LBL_NEW_BUTTON_TITLE' => 'Seda',
    'LBL_EDIT' => 'Satunko',
    'LBL_NEXT_BUTTON_LABEL' => 'Lehin',
    'LBL_NONE' => 'Kosi',
    'LBL_NOTES' => 'Akosile',
    'LBL_OPPORTUNITIES' => 'Awon Anfaani',
    'LBL_OPPORTUNITY_NAME' => 'Oruko anfani',
    'LBL_OPPORTUNITY' => 'Anfaani',
    'LBL_OR' => 'Tabi',
    'LBL_PANEL_OVERVIEW' => 'Isonisoki',
    'LBL_PANEL_ASSIGNMENT' => 'OTHER',
    'LBL_PANEL_ADVANCED' => 'MORE INFORMATION',
    'LBL_PARENT_TYPE' => 'Parent Type',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Koodu ifiweranse:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Adiresi Ilu akoko:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Adiresi Orile-ede akoko:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Koodu ifiweranse adiresi akoko:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Adiresi Ipinle akoko:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Adiresi opopona ikeji:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Adiresi opopona keta:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Adiresi opopona akoko:',
    'LBL_PRIMARY_ADDRESS' => 'Adiresi akoko:',

    'LBL_PROSPECTS' => 'Afojusona',
    'LBL_PRODUCTS' => 'Awon oja',
    'LBL_PROJECT_TASKS' => 'Awon ise agbese sise',
    'LBL_PROJECTS' => 'Awon Ise agbese',
    'LBL_QUOTES' => 'Isiro',

    'LBL_RELATED' => 'Ni ibatan',
    'LBL_RELATED_RECORDS' => 'Awon akosile ti o jo ra',
    'LBL_REMOVE' => 'Yo kuro',
    'LBL_REPORTS_TO' => 'Royin fun',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Ntọka aaye ti a beere',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Setan',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Foomu kikun',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Foomu kikun',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Fipamo ki o si seda titun',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Fipamo ki o si seda titun',
    'LBL_SAVE_OBJECT' => 'Fipamo{0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Sawari',
    'LBL_SEARCH_BUTTON_TITLE' => 'Sawari',
    'LBL_FILTER' => 'Filter',
    'LBL_CLEAR_FILTER' => 'Clear Filter',
    'LBL_FILTER_MODULES' => 'Filter Modules',
    'LBL_SEARCH' => 'Sawari',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'die si',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Faili kika faili ti ko tọ, nikan faili aworan le ṣee gbe.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Yan',
    'LBL_SELECT_BUTTON_TITLE' => 'Yan',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Sawari awon iwe ase',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Sawari awon iwe ase',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Yan kontati',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Yan kontati',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'Mu lati inu iroyin',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Yan Iroyin',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Yan olumulo',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Yan olumulo',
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
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Yan olumulo',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Yan olumulo',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Pa olumulo re',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Pa olumulo re',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Select Account',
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
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Yan kontati',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Yan kontati',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Clear Contact',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Clear Contact',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Select Team',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Select Team',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Clear Team',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Clear Team',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Resources used to construct this page (queries, files)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'iseju aaya.',
    'LBL_SERVER_RESPONSE_TIME' => 'Server response time:',
    'LBL_SERVER_MEMORY_BYTES' => 'bytes',
    'LBL_SERVER_MEMORY_USAGE' => 'Server Memory Usage: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Usage: - module: {0} - action: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Server Peak Memory Usage: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Shipping Address',
    'LBL_SHOW' => 'Fi\'an',
    'LBL_STATE' => 'Ipo:',
    'LBL_STATUS_UPDATED' => 'Ipo re fun isele yii ti ni imudojuiwon!',
    'LBL_STATUS' => 'Ipo:',
    'LBL_STREET' => 'Opopona',
    'LBL_SUBJECT' => 'Koko-oro',

    'LBL_INBOUNDEMAIL_ID' => 'Imeeli t\'on wole',

    'LBL_ALL_SCHEDULERS' => 'All Schedulers',
    'LBL_LEGACY_SCHEDULERS' => 'Legacy Schedulers',
    'LBL_SCHEDULERS' => 'Awon apere',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Running Legacy Schedulers',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Legacy Schedulers run successfully!',
    'LBL_RUN_SCHEDULERS' => 'Running Schedulers',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Not all Schedulers were successful. See Logs.',
    'LBL_PASSED' => 'Passed',
    'LBL_FAILED' => 'Kuna',

    'LBL_SCENARIO_SALES' => 'Tita',
    'LBL_SCENARIO_MARKETING' => 'Tita',
    'LBL_SCENARIO_FINANCE' => 'Isuna',
    'LBL_SCENARIO_SERVICE' => 'Ise',
    'LBL_SCENARIO_PROJECT' => 'Isakoso ise agbese',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Ilana yii ṣe atilẹyin iṣakoso awọn ohun tita',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Ilana yii ṣe atilẹyin iṣakoso awọn ohun-ini tita',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Ilana yii ṣe atilẹyin iṣakoso ti Isuna jẹmọ awọn ohun kan',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Ilana yii ṣe atilẹyin iṣakoso ti awọn iṣẹ ti o ni ibatan',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Ilana yii ṣe atilẹyin iṣakoso awọn ohun kan ti o ni ibatan',

    'LBL_SYNC' => 'Isisepo',
    'LBL_TABGROUP_ALL' => 'Gbogbo',
    'LBL_TABGROUP_ACTIVITIES' => 'Akitiyan',
    'LBL_TABGROUP_COLLABORATION' => 'Ifowosowopo',
    'LBL_TABGROUP_MARKETING' => 'Tita',
    'LBL_TABGROUP_OTHER' => 'Omiiran',
    'LBL_TABGROUP_SALES' => 'Tita',
    'LBL_TABGROUP_SUPPORT' => 'Atileyin',
    'LBL_TASKS' => 'Awon ise sise',
    'LBL_THOUSANDS_SYMBOL' => 'K',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Archive Email',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Archive Email',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Aai paarẹ',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Aai paarẹ',
    'LBL_UNDELETE_BUTTON' => 'Aai paarẹ',
    'LBL_UNDELETE' => 'Aai paarẹ',
    'LBL_UNSYNC' => 'Unsync',
    'LBL_UPDATE' => 'Imudojuiwon',
    'LBL_USER_LIST' => 'Akojo olumulo',
    'LBL_USERS' => 'Onilo',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Ṣiṣayẹwo fun titẹsi imeeli to wa tẹlẹ...',
    'LBL_VERIFY_PORTAL_NAME' => 'Ṣiṣayẹwo fun orukọ alubodọ to wa tẹlẹ...',
    'LBL_VIEW_IMAGE' => 'wo',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Failed to create portal user',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Created portal user',

    'LNK_ABOUT' => 'Nipa',
    'LNK_ADVANCED_FILTER' => 'Ilọsiwaju àlẹmọ',
    'LNK_BASIC_FILTER' => 'Kiakia àlẹmọ',
    'LBL_ADVANCED_SEARCH' => 'Ilọsiwaju àlẹmọ',
    'LBL_QUICK_FILTER' => 'Kiakia àlẹmọ',
    'LBL_BASIC_FILTER' => 'Basic Filter',
    'LBL_QUICK' => 'Quick',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Safihan gbogbo e',
    'LNK_CLOSE' => 'Pade',
    'LBL_MODIFY_CURRENT_FILTER' => 'Modify current filter',
    'LNK_SAVED_VIEWS' => 'Layout Options',
    'LNK_DELETE' => 'Paare',
    'LNK_EDIT' => 'Satunko',
    'LNK_GET_LATEST' => 'Gba tuntun',
    'LNK_GET_LATEST_TOOLTIP' => 'Replace with latest version',
    'LNK_HELP' => 'Iranlowo',
    'LNK_CREATE' => 'Seda',
    'LNK_LIST_END' => 'Ipari',
    'LNK_LIST_NEXT' => 'Lehin',
    'LNK_LIST_PREVIOUS' => 'Saaju',
    'LNK_LIST_RETURN' => 'Pada si akojo',
    'LNK_LIST_START' => 'Bere',
    'LNK_LOAD_SIGNED' => 'Ami',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Ropo pelu iwe ti a sign si',
    'LNK_PRINT' => 'Te jade',
    'LNK_BACKTOTOP' => 'Pada si oke',
    'LNK_REMOVE' => 'Yo kuro',
    'LNK_RESUME' => 'Bere pada',
    'LNK_VIEW_CHANGE_LOG' => 'View Change Log',
    'LBL_CHANGE_LOG' => 'Yipada iti',

    'NTC_CLICK_BACK' => 'Jọwọ tẹ bọtini lilọ kiri lori ẹrọ lilọ kiri ayelujara ki o ṣatunṣe aṣiṣe naa.',
    'NTC_DATE_FORMAT' => '(odun-osu-ojo)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Se o da e loju pe o fe pa awon igbasile ti o yan re?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_TEMPLATE_IS_USED' => 'A ṣe ayẹwo awoṣe ni o kere ju igbasilẹ tita imeeli. Ṣe o da ọ loju pe o fẹ paarẹ rẹ?',
    'NTC_TEMPLATES_IS_USED' => 'Awọn awoṣe to wa ni lilo ni awọn igbasilẹ titaja imeeli. Ṣe o da ọ loju pe o fẹ pa wọn?' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'Se o da e loju pe o fe pa igbasile yii re?',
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
    'NTC_DELETE_CONFIRMATION_NUM' => 'Ṣe o da ọ loju pe o fẹ paarẹ ',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Ṣe o da ọ loju pe o fẹ mu imudojuiwọn ',
    'NTC_DELETE_SELECTED_RECORDS' => ' awon akosile ti a yan?',
    'NTC_LOGIN_MESSAGE' => 'Jowo tẹ orukọ olumulo rẹ ati ọrọ igbaniwọle.',
    'NTC_NO_ITEMS_DISPLAY' => 'kosi',
    'NTC_REMOVE_CONFIRMATION' => 'Ṣe o da ọ loju pe o fẹ yọ ibasepo yii kuro? Nikan ni ibasepọ yoo yo kuro. Igbasilẹ ko ni paarẹ.',
    'NTC_REQUIRED' => 'Ntọka aaye ti a beere',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Kaabo',
    'NTC_YEAR_FORMAT' => '(yyyy)',
    'WARN_UNSAVED_CHANGES' => 'O ti fe fi igbasile yii sile laisi fifipamo awon iyipada ti o se si igbasile naa. Se o da o loju pe o fe kuro nibi igbasile yii?',
    'ERROR_NO_RECORD' => 'Asise wa nibi gbigba pada igbasile. Igbasile yii le ti wa ni pipare tabi o le ma ni ase lati wo o.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Warning:</b> Your browser version is no longer supported or you are using an unsupported browser.<p></p>The following browser versions are recommended:<p></p><ul><li>Internet Explorer 10 (compatibility view not supported)<li>Firefox 32.0<li>Safari 5.1<li>Chrome 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Warning:</b> Your browser is in IE compatibility view which is not supported.',
    'ERROR_TYPE_NOT_VALID' => 'Error. This type is not valid.',
    'ERROR_NO_BEAN' => 'Failed to get bean.',
    'LBL_DUP_MERGE' => 'Wa awon eda',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Manage Subscriptions',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Manage Subscriptions for ',
    // Ajax status strings
    'LBL_LOADING' => 'Ikojopo...',
    'LBL_SEARCHING' => 'Wiwa...',
    'LBL_SAVING_LAYOUT' => 'Saving Layout...',
    'LBL_SAVED_LAYOUT' => 'Layout has been saved.',
    'LBL_SAVED' => 'Saved',
    'LBL_SAVING' => 'Fifipamo',
    'LBL_DISPLAY_COLUMNS' => 'Display Columns',
    'LBL_HIDE_COLUMNS' => 'Hide Columns',
    'LBL_COLUMNS' => 'Columns',
    'LBL_SEARCH_CRITERIA' => 'Search Criteria',
    'LBL_SAVED_VIEWS' => 'Saved Views',
    'LBL_PROCESSING_REQUEST' => 'Processing...',
    'LBL_REQUEST_PROCESSED' => 'Setan',
    'LBL_AJAX_FAILURE' => 'Ajax failure',
    'LBL_MERGE_DUPLICATES' => 'Papo',
    'LBL_SAVED_FILTER_SHORTCUT' => 'My Filters',
    'LBL_SEARCH_POPULATE_ONLY' => 'Se isawari kan nipa lilo foomu wiwa ti o wa loke',
    'LBL_DETAILVIEW' => 'Detail View',
    'LBL_LISTVIEW' => 'List View',
    'LBL_EDITVIEW' => 'Edit View',
    'LBL_BILLING_STREET' => 'Opopona:',
    'LBL_SHIPPING_STREET' => 'Opopona:',
    'LBL_SEARCHFORM' => 'Foomu wiwa',
    'LBL_SAVED_SEARCH_ERROR' => 'Jowo pese oruko fun wiwo yii.',
    'LBL_DISPLAY_LOG' => 'Display Log',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'System',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Session Timeout',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Igbesiṣe rẹ fẹrẹ to akoko ni iṣẹju meji. Jowo fi iṣẹ rẹ pamọ.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Igbadọ rẹ ti kede jade.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Ipade',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Ipe',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Aago: ',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Agbegbe: ',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Apejuwe: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Ipo: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Ni ibatan si: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Isele',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Eto isele ko si.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Eto agbegbe ko si.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Ko ti si ojo ibere.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'A ko ri esi kankan.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Ko si awọn esi ti o ri... Boṣe iyipada iyọọda àwárí rẹ ki o tun gbiyanju lẹẹkansi?',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Ko ri awon esi fun<item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Seda<item1> bi<item2>titun',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'or change your search criteria',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'You currently have no records saved. <item2> or <item3> one now.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Fi kun Awon ayanfe mi',
    'LBL_CREATE_CONTACT' => 'Seda Olubasoro',
    'LBL_CREATE_CASE' => 'Da ejo',
    'LBL_CREATE_NOTE' => 'Seda akosile',
    'LBL_CREATE_OPPORTUNITY' => 'Seda Anfani',
    'LBL_SCHEDULE_CALL' => 'Log Call',
    'LBL_SCHEDULE_MEETING' => 'Iṣeto ipade',
    'LBL_CREATE_TASK' => 'Seda Ise',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Seda foomu',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Save Web Form',
    'LBL_AVAILABLE_FIELDS' => 'Available Fields',
    'LBL_FIRST_FORM_COLUMN' => 'First Form Column',
    'LBL_SECOND_FORM_COLUMN' => 'Second Form Column',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Aaye ti o padanu ti a beere: Yan fun',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Aaye ti o padanu ti o beere: Ipolongo ti o jo ra',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Web form to create ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'Fifiranse foomu yi yoo seda ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Add All Fields',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Reset all Fields',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Remove All Fields',
    'LBL_NEXT_BTN' => 'Lehin',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Nikan awọn ẹya asomọ ti o ni atilẹyin iru awọn asomọ le wa ni ifibọ: JPG, PNG.',
    'LBL_TRAINING' => 'Community Forum',
    'ERR_MSSQL_DB_CONTEXT' => 'Changed database context to',
    'ERR_MSSQL_WARNING' => 'Ikilo:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Error: File [[file]] is missing. Unable to create because no corresponding HTML file was found.',
    'ERR_CANNOT_FIND_MODULE' => 'Error: Module [module] does not exist.',
    'LBL_ALT_ADDRESS' => 'Adiresi miran:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Aṣiṣe: Awọn nọmba ariyanjiyan fun awọn \'bọtini\' ati awọn \'daakọ\' awọn eroja ni ifihan ifihanParams wa.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'Gbogbogbo',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Filters',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Awon ohun mi nikan',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Oye',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Display Rows',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'O ti de nomba ti o poju ti Awon Dashlets SuiteCRM ti olupin re seto. Jowo yo Dashlet SuiteCRM kuro lati fi omiran sii.',
    'LBL_ADDING_DASHLET' => 'Fikun Dashlet SuiteCRM...',
    'LBL_ADDED_DASHLET' => 'SuiteCRM Dashlet ti wa ni afikun',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Ṣe o da ọ loju pe o fẹ yọ yiyọ ohun elo kekere ninu SuiteCRM yi?',
    'LBL_REMOVING_DASHLET' => 'Yiyo kuro Dashlet SuiteCRM...',
    'LBL_REMOVED_DASHLET' => 'A ti yo Dashlet SuiteCRM kuro',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Loading page, please wait...',

    'LBL_RELOAD_PAGE' => 'Please <a href="javascript: window.location.reload()">reload the window</a> to use this SuiteCRM Dashlet.',
    'LBL_ADD_DASHLETS' => 'Fi Dashlets kun',
    'LBL_CLOSE_DASHLETS' => 'Pade',
    'LBL_OPTIONS' => 'Awọn aṣayan',
    'LBL_1_COLUMN' => '1 Column',
    'LBL_2_COLUMN' => '2 Column',
    'LBL_3_COLUMN' => '3 Column',
    'LBL_PAGE_NAME' => 'Page Name',

    'LBL_SEARCH_RESULTS' => 'Abajade awon awari',
    'LBL_SEARCH_MODULES' => 'Module ti kii sokan',
    'LBL_SEARCH_TOOLS' => 'Awon irin-ise',
    'LBL_SEARCH_HELP_TITLE' => 'Wa awon italolobo',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Ko si aworan',

    'LBL_MODULE' => 'Module',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Da adiresi ko lati osi:',
    'LBL_SAVE_AND_CONTINUE' => 'Fipamo ati Tesiwaju',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Multiselect controls</strong></p><ul><li>Click on the values to select an attribute.</li><li>Ctrl-click&nbsp;to&nbsp;select multiple. Mac users use CMD-click.</li><li>To select all values between two attributes,&nbsp; click first value&nbsp;and then shift-click last value.</li></ul><p><strong>Advanced Search & Layout Options</strong><br><br>Using the <b>Saved Search & Layout</b> option, you can save a set of search parameters and/or a custom List View layout in order to quickly obtain the desired search results in the future. You can save an unlimited number of custom searches and layouts. All saved searches appear by name in the Saved Searches list, with the last loaded saved search appearing at the top of the list.<br><br>To customize the List View layout, use the Hide Columns and Display Columns boxes to select which fields to display in the search results. For example, you can view or hide details such as the record name, and assigned user, and assigned team in the search results. To add a column to List View, select the field from the Hide Columns list and use the left arrow to move it to the Display Columns list. To remove a column from List View, select it from the Display Columns list and use the right arrow to move it to the Hide Columns list.<br><br>If you save layout settings, you will be able to load them at any time to view the search results in the custom layout.<br><br>To save and update a search and/or layout:<ol><li>Enter a name for the search results in the <b>Save this search as</b> field and click <b>Save</b>.The name now displays in the Saved Searches list adjacent to the <b>Clear</b> button.</li><li>To view a saved search, select it from the Saved Searches list. The search results are displayed in the List View.</li><li>To update the properties of a saved search, select the saved search from the list, enter the new search criteria and/or layout options in the Advanced Search area, and click <b>Update</b> next to <b>Modify Current Search</b>.</li><li>To delete a saved search, select it in the Saved Searches list, click <b>Delete</b> next to <b>Modify Current Search</b>, and then click <b>OK</b> to confirm the deletion.</li></ol><p><strong>Tips</strong><br><br>By using the % as a wildcard operator you can make your search more broad. For example instead of just searching for results that equal "Apples" you could change your search to "Apples%" which would match all results that start with the word Apples but could contain other characters as well.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Error: Query limit of $limit reached for $module module.',
    'ERROR_NOTIFY_OVERRIDE' => 'Error: ResourceObserver->notify() needs to be overridden.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Error: Unable to create monitor because metadata file is empty or file does not exist.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Error: There is no monitor configured for requested name',
    'ERR_UNDEFINED_METRIC' => 'Error: Unable to set value for undefined metric',
    'ERR_STORE_FILE_MISSING' => 'Error: Unable to find Store implementation file',

    'LBL_MONITOR_ID' => 'Monitor Id',
    'LBL_USER_ID' => 'User Id',
    'LBL_MODULE_NAME' => 'Module Name',
    'LBL_ITEM_ID' => 'Item Id',
    'LBL_ITEM_SUMMARY' => 'Akopo igbese',
    'LBL_ACTION' => 'Ise',
    'LBL_SESSION_ID' => 'Session Id',
    'LBL_BREADCRUMBSTACK_CREATED' => 'BreadCrumbStack created for user id {0}',
    'LBL_VISIBLE' => 'Record Visible',
    'LBL_DATE_LAST_ACTION' => 'Deeti ojo ise ikehin',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'kii se saaju',
    'MSG_IS_MORE_THAN' => 'is more than',
    'MSG_SHOULD_BE' => 'ye ki o je',
    'MSG_OR_GREATER' => 'tabi ju bee lo',

    'LBL_LIST' => 'Akojo',
    'LBL_CREATE_BUG' => 'Create Bug',

    'LBL_OBJECT_IMAGE' => 'object image',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Yan ojo',

    'LBL_VALIDATE_RANGE' => 'ko si laarin ibiti o wulo',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Jowo yan laarin ibiti ojo ti beere ati ipari ojo',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Jowo yan awon tite sii ti o bere ati ipari si opin',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'Gbogbo',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Aṣiṣe: Iwọn Array ti awọn aṣiwini ìrísí ko baramu ni Iwọn abajade awọn esi.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Error: Missing mapping entry for module.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Aṣiṣe: Lagbara lati gba data fun {0} Asopọ. Išẹ naa le wa ni aifọwọyi bayi tabi awọn eto atunto le jẹ alaile. Asise aṣiṣe asopọ: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'Fun iriri ti o dara julọ nipa lilo IIS / FastCGI sapi, ṣeto fastcgi.logging si 0 ninu faili php.ini rẹ.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Oruko',
    'LBL_COLLECTION_PRIMARY' => 'Akọbẹrẹ',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Empty required field',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Ayan si',
    'LBL_DESCRIPTION' => 'Apejuwe',

    'LBL_YESTERDAY' => 'ana',
    'LBL_TODAY' => 'eni',
    'LBL_TOMORROW' => 'ola',
    'LBL_NEXT_WEEK' => 'ose to n bo',
    'LBL_NEXT_MONDAY' => 'ojo Aje tokan',
    'LBL_NEXT_FRIDAY' => 'ojo alamisi tokan',
    'LBL_TWO_WEEKS' => 'ose meji',
    'LBL_NEXT_MONTH' => 'osu to n bo',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'ojo akoko ti osu to n bo',
    'LBL_THREE_MONTHS' => 'osu meta',
    'LBL_SIXMONTHS' => 'osu mefa',
    'LBL_NEXT_YEAR' => 'odun to nbo',

    //Datetimecombo fields
    'LBL_HOURS' => 'Wakati',
    'LBL_MINUTES' => 'Iseju',
    'LBL_MERIDIEM' => 'Meridiem',
    'LBL_DATE' => 'Ọjọ',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Atunse-laifowoyi',

    'LBL_DURATION_DAY' => 'ojo',
    'LBL_DURATION_HOUR' => 'wakati',
    'LBL_DURATION_MINUTE' => 'iseju',
    'LBL_DURATION_DAYS' => 'ojo',
    'LBL_DURATION_HOURS' => 'Iye wakati',
    'LBL_DURATION_MINUTES' => 'Iye iseju',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Yan osu',
    'LBL_ENTER_YEAR' => 'Te odun',
    'LBL_ENTER_VALID_YEAR' => 'Jowo te odun ti o wulo',

    //File write error label
    'ERR_FILE_WRITE' => 'Error: Could not write file {0}. Please check system and web server permissions.',
    'ERR_FILE_NOT_FOUND' => 'Error: Could not load file {0}. Please check system and web server permissions.',

    'LBL_AND' => 'Ati',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'File on External Source',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Ààbò',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
"Eyi jẹ faili ti o ṣafihan apejuwe ti o pese apẹẹrẹ ti awọn akoonu ti o ti ṣe yẹ fun faili kan ti o ṣetan lati gbe wọle."
"Fọọmu naa jẹ faili faili .csv kan ti o ni imọ, lilo awọn fifun-meji bi fifa aaye."

"Iwọn akọsori jẹ ipo-oke julọ ninu faili naa ati ni awọn akole aaye bi iwọ yoo rii wọn ninu ohun elo naa."
"A nlo awọn akole wọnyi fun ṣe aworan awọn data ninu faili si awọn aaye ninu ohun elo naa."

"Awọn Akọsilẹ: Awọn orukọ ipamọ data le tun lo ni akọle akọsori. Eleyi jẹ wulo nigba ti o nlo phpMyAdmin tabi ẹrọ miiran data lati pese akojọ ti a ti okeere ti awọn data lati gbe wọle."
"Ilana iwe-aṣẹ ko ṣe pataki bi ilana ikọja ti o baamu data si aaye ti o yẹ ti o da lori ori akọsori."


"Lati lo faili yii bi awoṣe, ṣe awọn atẹle:"
"1. Yọ awọn apejuwe awọn ayẹwo ti awọn data"
"2. Yọ ọrọ iranlọwọ ti o nka ni bayi"
"3. Ṣe titẹ data rẹ sinu awọn ori ila ti o yẹ ati awọn ọwọn"
"4. Fi faili naa pamọ si ibi ti a mọ ni ipo rẹ"
"5. Tẹ lori aṣayan Wole lati inu Awọn iṣẹ Aṣayan ninu ohun elo naa ki o yan faili lati gbe"   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Ko si iwifunni ti isiyi',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Error while trying to mark notifications as read',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Error while trying to get the value',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'Sorted Descending',
    'LBL_ALT_SORT_ASC' => 'Sorted Ascending',
    'LBL_ALT_SORT' => 'Toleseese',
    'LBL_ALT_SHOW_OPTIONS' => 'Fi awon asayan han',
    'LBL_ALT_HIDE_OPTIONS' => 'Toju awon Asayan',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Gbe akosile ti a yan lo si akojo ti o wa losi',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Gbe akosile ti a yan lo si akojo ti o wa lotun',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Gbe igbesile ti a yan lo soke akojo ti o han',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Move selected entry down in the displayed list order',
    'LBL_ALT_INFO' => 'Alaye',
    'MSG_DUPLICATE' => 'Awọn {0} gba silẹ ti o wa lati ṣẹda le jẹ apẹrẹ meji ti igbasilẹ {0} ti o wa tẹlẹ. {1} igbasilẹ ti o ni awọn iru awọn orukọ ti wa ni akojọ si isalẹ. <br> Tẹ Ṣẹda {1} lati tẹsiwaju ṣiṣẹda titun {0}, tabi yan {0} ti o wa tẹlẹ.',
    'MSG_SHOW_DUPLICATES' => 'Awọn {0} gba silẹ ti o wa lati ṣẹda le jẹ apẹrẹ meji ti igbasilẹ {0} ti o wa tẹlẹ. {1} igbasilẹ ti o ni awọn iru awọn orukọ ti wa ni akojọ si isalẹ. Tẹ Fipamọ lati tẹsiwaju ṣiṣẹda titun tuntun {0}, tabi tẹ Fagilee lati pada si module lai ṣiṣẹda {0}.',
    'LBL_EMAIL_TITLE' => 'adirẹsi imeeli',
    'LBL_EMAIL_OPT_TITLE' => 'opted out email address',
    'LBL_EMAIL_INV_TITLE' => 'invalid email address',
    'LBL_EMAIL_PRIM_TITLE' => 'So di Imeeli adiresi Akoko',
    'LBL_SELECT_ALL_TITLE' => 'Mu gbogbo re',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Yan ila yii',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'ERROR: There was an error during upload. Error code: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'ERROR: There was an error during upload. Error code: {0} - {1}. The upload_maxsize is {2} ',
    'UPLOAD_ERROR_HOME_TEXT' => 'ERROR: There was an error during your upload, please contact an administrator for help.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Size of Upload ({0} bytes) Exceeded Allowed Maximum: {1} bytes',
    'UPLOAD_REQUEST_ERROR' => 'An error has occurred. Please refresh your page and try again.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'Satunko',
    'LBL_EDIT_BUTTON_TITLE' => 'Satunko',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Eda-iwe',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Eda-iwe',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'd',
    'LBL_DELETE_BUTTON_LABEL' => 'Paare',
    'LBL_DELETE_BUTTON_TITLE' => 'Paare',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Ise isupo',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Ise',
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
    'LBL_SAVE_BUTTON_LABEL' => 'Fipamọ',
    'LBL_NEW_EM_SURVEY' => 'New Survey Email',
    'LBL_NEW_EM_TRANSACTIONAL' => 'New Transactional Email',
    'LBL_NEW_EM_MARKETING' => 'New Marketing Email',
    'LBL_NEW_SURVEY' => 'New Survey',
    'LBL_WEB_TO_LEAD' => 'New Web to Person Form',
    'LBL_TYPE' => 'Iru',
    'LBL_DATE_START' => 'Date Start',
    'LBL_SEND_DATE' => 'Send Date',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Schedule',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Unable to unschedule as not scheduled',
    'LBL_SAVE_BUTTON_TITLE' => 'Fipamọ',
    'LBL_SAVE_CONTINUE_LABEL' => 'Save And Continue',
    'LBL_CANCEL_BUTTON_KEY' => 'l',
    'LBL_CANCEL_BUTTON_LABEL' => 'Fagile',
    'LBL_CANCEL_BUTTON_TITLE' => 'Fagile',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => 'meje',
    'LBL_ADV_SEARCH_LNK_KEY' => 'mejo',
    'LBL_FIRST_INPUT_SEARCH_KEY' => 'mesan',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Annual Revenue By Accounts',
    'PIPELINE_BY_SALES_STAGE' => 'Pipeline By Sales Stage',
    'LEADS_BY_SOURCE' => 'Leads By Source',
    'LEADS_BY_STATUS' => 'Leads By Status',
    'ACCOUNT_TYPES_PER_MONTH' => 'New Accounts by Month',

    'ERR_CONNECTOR_NOT_ARRAY' => 'connector array in {0} been defined incorrectly or is empty and could not be used.',
    'ERR_SUHOSIN' => 'Upload stream is blocked by Suhosin, please add &quot;upload&quot; to suhosin.executor.include.whitelist (See suitecrm.log for more information)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Bad response from the server',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Isiro',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Iye tita',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Pelu owo',
        '5' => 'Gbogbo iseju marun',
        '15' => 'Gbogbo iseju meedogun',
        '30' => 'Gbogbo ogbon iseju',
        '60' => 'Wakati kookan',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Olurannileti wa ni ofo tabi ni asise.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'A ko se iranti fun iranti gbigbe jade tabi imeeli.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Ko si awon olugba fun olurannileti.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Olurannileti ko ni awon olugba eyikeyi, ṣe o fe yo olurannileti kuro?',
    'LBL_DELETE_REMINDER' => 'Pa Olurannileti re',
    'LBL_OK' => 'Ó dára',
    'LBL_PROCEED' => 'Proceed',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Yan awon column',
    'LBL_COLUMN_CHOOSER' => 'Column Chooser',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Fi awon ayipada pamo',
    'LBL_DISPLAYED' => 'Ti han',
    'LBL_HIDDEN' => 'Pamo',
    'ERR_EMPTY_COLUMNS_LIST' => 'At least, one element required',

    'LBL_FILTER_HEADER_TITLE' => 'Filter',

    'LBL_CATEGORY' => 'Eka',
    'LBL_LIST_CATEGORY' => 'Eka',
    'ERR_FACTOR_TPL_INVALID' => 'Factor Authentication message is invalid, please contact to your administrator.',
    'LBL_SUBTHEMES' => 'Style',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Owuro',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Ojo',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Asale',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Ale',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Kefa',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Disregard draft',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Isise yii yoo pa email yii re, se o fe tesiwaju?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Exit compose dialog',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'By leaving the compose dialog all entered information will be lost, do you wish to continue?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Apply an Email Template',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'This operation will override the email Body and Subject fields, do you want to continue?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Confirmed Opt In',
    'LBL_OPT_IN_TITLE' => 'Igbinyanju ati wole',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Confirmed Opt In Date',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Confirmed Opt In Sent Date',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Confirmed Opt In Fail Date',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Confirm Opt In Token',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Opt In Email Template is not configured. Please set up in email settings.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Opt In requires the email to be related to Account/Contact/Lead/Target',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Non-Inheritable Group',
    'LBL_PRIMARY_GROUP' => "Primary Group",

    // footer
    'LBL_SUITE_TOP' => 'Pada si oke',
    'LBL_SUITE_SUPERCHARGED' => 'Supercharged by SuiteCRM',
    'LBL_SUITE_POWERED_BY' => 'Powered By SugarCRM',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'This program is free software; you can redistribute it and/or modify it under the terms of the GNU Affero General Public License version 3 as published by the Free Software Foundation, including the additional permission set forth in the source code header.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Pasiwodu Titun',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Send Confirm Opt In Email',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Jẹrisi Lilọjade Ni fifiranse imeeli nikan fun Awọn iroyin / Awọn olubasọrọ / Ipaba / Awọn ireti',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Confirm Opt In Email sending is disabled, enable Confirm Opt In option in Email Settings or contact your Administrator.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Confirm Opt In Email sending is not possible because the Contact has not Primary Email Address',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Confirm Opt In Email sending failed',
    'LBL_CONFIRM_EMAIL_SENT' => 'Confirm Opt In Email sent successfully',

    'LBL_SEND_TEST_EMAIL' => 'Fi email idanwo ranse',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Please select the Email Addresses / User(s) and/or Target List(s) to send to.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'Email sent successfully',
    'LBL_PROSPECT_LIST_NAME' => 'Target Lists',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'DISPLAYED',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'HIDDEN',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Pade',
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

$app_list_strings['moduleList']['Library'] = 'Ile iwadi';
$app_list_strings['moduleList']['EmailAddresses'] = 'Adiresi emaili';
$app_list_strings['project_priority_default'] = 'Medium';
$app_list_strings['project_priority_options'] = array(
    'High' => 'Giga',
    'Medium' => 'Aarin',
    'Low' => 'Kekere',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Consent',
    'contract' => 'Adehun',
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
    'website' => 'Website',
    'phone' => 'Foonu',
    'given_to_user' => 'Given to User',
    'email' => 'Emaili',
    'third_party' => 'Third Party',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Ifilele Imo';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'ABU DHABI',
    'ADEN' => 'ADEN',
    'AFGHANISTAN' => 'AFGHANISTAN',
    'ALBANIA' => 'ALBANIA',
    'ALGERIA' => 'ALGERIA',
    'AMERICAN SAMOA' => 'AMERICAN SAMOA',
    'ANDORRA' => 'ANDORRA',
    'ANGOLA' => 'ANGOLA',
    'ANTARCTICA' => 'ANTARCTICA',
    'ANTIGUA' => 'ANTIGUA',
    'ARGENTINA' => 'ARGENTINA',
    'ARMENIA' => 'ARMENIA',
    'ARUBA' => 'ARUBA',
    'AUSTRALIA' => 'AUSTRALIA',
    'AUSTRIA' => 'AUSTRIA',
    'AZERBAIJAN' => 'AZERBAIJAN',
    'BAHAMAS' => 'BAHAMAS',
    'BAHRAIN' => 'BAHRAIN',
    'BANGLADESH' => 'BANGLADESH',
    'BARBADOS' => 'BARBADOS',
    'BELARUS' => 'BELARUS',
    'BELGIUM' => 'BELGIUM',
    'BELIZE' => 'BELIZE',
    'BENIN' => 'BENIN',
    'BERMUDA' => 'BERMUDA',
    'BHUTAN' => 'BHUTAN',
    'BOLIVIA' => 'BOLIVIA',
    'BOSNIA' => 'BOSNIA',
    'BOTSWANA' => 'BOTSWANA',
    'BOUVET ISLAND' => 'BOUVET ISLAND',
    'BRAZIL' => 'BRAZIL',
    'BRITISH ANTARCTICA TERRITORY' => 'BRITISH ANTARCTICA TERRITORY',
    'BRITISH INDIAN OCEAN TERRITORY' => 'BRITISH INDIAN OCEAN TERRITORY',
    'BRITISH VIRGIN ISLANDS' => 'BRITISH VIRGIN ISLANDS',
    'BRITISH WEST INDIES' => 'BRITISH WEST INDIES',
    'BRUNEI' => 'BRUNEI',
    'BULGARIA' => 'BULGARIA',
    'BURKINA FASO' => 'BURKINA FASO',
    'BURUNDI' => 'BURUNDI',
    'CAMBODIA' => 'CAMBODIA',
    'CAMEROON' => 'CAMEROON',
    'CANADA' => 'CANADA',
    'CANAL ZONE' => 'CANAL ZONE',
    'CANARY ISLAND' => 'CANARY ISLAND',
    'CAPE VERDI ISLANDS' => 'CAPE VERDI ISLANDS',
    'CAYMAN ISLANDS' => 'CAYMAN ISLANDS',
    'CHAD' => 'CHAD',
    'CHANNEL ISLAND UK' => 'CHANNEL ISLAND UK',
    'CHILE' => 'CHILE',
    'CHINA' => 'CHINA',
    'CHRISTMAS ISLAND' => 'CHRISTMAS ISLAND',
    'COCOS (KEELING) ISLAND' => 'COCOS (KEELING) ISLAND',
    'COLOMBIA' => 'COLOMBIA',
    'COMORO ISLANDS' => 'COMORO ISLANDS',
    'CONGO' => 'CONGO',
    'CONGO KINSHASA' => 'CONGO KINSHASA',
    'COOK ISLANDS' => 'COOK ISLANDS',
    'COSTA RICA' => 'COSTA RICA',
    'CROATIA' => 'CROATIA',
    'CUBA' => 'CUBA',
    'CURACAO' => 'CURACAO',
    'CYPRUS' => 'CYPRUS',
    'CZECH REPUBLIC' => 'CZECH REPUBLIC',
    'DAHOMEY' => 'DAHOMEY',
    'DENMARK' => 'DENMARK',
    'DJIBOUTI' => 'DJIBOUTI',
    'DOMINICA' => 'DOMINICA',
    'DOMINICAN REPUBLIC' => 'DOMINICAN REPUBLIC',
    'DUBAI' => 'DUBAI',
    'ECUADOR' => 'ECUADOR',
    'EGYPT' => 'EGYPT',
    'EL SALVADOR' => 'EL SALVADOR',
    'EQUATORIAL GUINEA' => 'EQUATORIAL GUINEA',
    'ESTONIA' => 'ESTONIA',
    'ETHIOPIA' => 'ETHIOPIA',
    'FAEROE ISLANDS' => 'FAEROE ISLANDS',
    'FALKLAND ISLANDS' => 'FALKLAND ISLANDS',
    'FIJI' => 'FIJI',
    'FINLAND' => 'FINLAND',
    'FRANCE' => 'FRANCE',
    'FRENCH GUIANA' => 'FRENCH GUIANA',
    'FRENCH POLYNESIA' => 'FRENCH POLYNESIA',
    'GABON' => 'GABON',
    'GAMBIA' => 'GAMBIA',
    'GEORGIA' => 'GEORGIA',
    'GERMANY' => 'GERMANY',
    'GHANA' => 'GHANA',
    'GIBRALTAR' => 'GIBRALTAR',
    'GREECE' => 'GREECE',
    'GREENLAND' => 'GREENLAND',
    'GUADELOUPE' => 'GUADELOUPE',
    'GUAM' => 'GUAM',
    'GUATEMALA' => 'GUATEMALA',
    'GUINEA' => 'GUINEA',
    'GUYANA' => 'GUYANA',
    'HAITI' => 'HAITI',
    'HONDURAS' => 'HONDURAS',
    'HONG KONG' => 'HONG KONG',
    'HUNGARY' => 'HUNGARY',
    'ICELAND' => 'ICELAND',
    'IFNI' => 'IFNI',
    'INDIA' => 'INDIA',
    'INDONESIA' => 'INDONESIA',
    'IRAN' => 'IRAN',
    'IRAQ' => 'IRAQ',
    'IRELAND' => 'IRELAND',
    'ISRAEL' => 'ISRAEL',
    'ITALY' => 'ITALY',
    'IVORY COAST' => 'IVORY COAST',
    'JAMAICA' => 'JAMAICA',
    'JAPAN' => 'JAPAN',
    'JORDAN' => 'JORDAN',
    'KAZAKHSTAN' => 'KAZAKHSTAN',
    'KENYA' => 'KENYA',
    'KOREA' => 'KOREA',
    'KOREA, SOUTH' => 'KOREA, SOUTH',
    'KUWAIT' => 'KUWAIT',
    'KYRGYZSTAN' => 'KYRGYZSTAN',
    'LAOS' => 'LAOS',
    'LATVIA' => 'LATVIA',
    'LEBANON' => 'LEBANON',
    'LEEWARD ISLANDS' => 'LEEWARD ISLANDS',
    'LESOTHO' => 'LESOTHO',
    'LIBYA' => 'LIBYA',
    'LIECHTENSTEIN' => 'LIECHTENSTEIN',
    'LITHUANIA' => 'LITHUANIA',
    'LUXEMBOURG' => 'LUXEMBOURG',
    'MACAO' => 'MACAO',
    'MACEDONIA' => 'MACEDONIA',
    'MADAGASCAR' => 'MADAGASCAR',
    'MALAWI' => 'MALAWI',
    'MALAYSIA' => 'MALAYSIA',
    'MALDIVES' => 'MALDIVES',
    'MALI' => 'MALI',
    'MALTA' => 'MALTA',
    'MARTINIQUE' => 'MARTINIQUE',
    'MAURITANIA' => 'MAURITANIA',
    'MAURITIUS' => 'MAURITIUS',
    'MELANESIA' => 'MELANESIA',
    'MEXICO' => 'MEXICO',
    'MOLDOVIA' => 'MOLDOVIA',
    'MONACO' => 'MONACO',
    'MONGOLIA' => 'MONGOLIA',
    'MOROCCO' => 'MOROCCO',
    'MOZAMBIQUE' => 'MOZAMBIQUE',
    'MYANAMAR' => 'MYANAMAR',
    'NAMIBIA' => 'NAMIBIA',
    'NEPAL' => 'NEPAL',
    'NETHERLANDS' => 'NETHERLANDS',
    'NETHERLANDS ANTILLES' => 'NETHERLANDS ANTILLES',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'NETHERLANDS ANTILLES NEUTRAL ZONE',
    'NEW CALADONIA' => 'NEW CALADONIA',
    'NEW HEBRIDES' => 'NEW HEBRIDES',
    'NEW ZEALAND' => 'NEW ZEALAND',
    'NICARAGUA' => 'NICARAGUA',
    'NIGER' => 'NIGER',
    'NIGERIA' => 'NIGERIA',
    'NORFOLK ISLAND' => 'NORFOLK ISLAND',
    'NORWAY' => 'NORWAY',
    'OMAN' => 'OMAN',
    'OTHER' => 'OTHER',
    'PACIFIC ISLAND' => 'PACIFIC ISLAND',
    'PAKISTAN' => 'PAKISTAN',
    'PANAMA' => 'PANAMA',
    'PAPUA NEW GUINEA' => 'PAPUA NEW GUINEA',
    'PARAGUAY' => 'PARAGUAY',
    'PERU' => 'PERU',
    'PHILIPPINES' => 'PHILIPPINES',
    'POLAND' => 'POLAND',
    'PORTUGAL' => 'PORTUGAL',
    'PORTUGUESE TIMOR' => 'EAST TIMOR',
    'PUERTO RICO' => 'PUERTO RICO',
    'QATAR' => 'QATAR',
    'REPUBLIC OF BELARUS' => 'REPUBLIC OF BELARUS',
    'REPUBLIC OF SOUTH AFRICA' => 'REPUBLIC OF SOUTH AFRICA',
    'REUNION' => 'REUNION',
    'ROMANIA' => 'ROMANIA',
    'RUSSIA' => 'RUSSIA',
    'RWANDA' => 'RWANDA',
    'RYUKYU ISLANDS' => 'RYUKYU ISLANDS',
    'SABAH' => 'SABAH',
    'SAN MARINO' => 'SAN MARINO',
    'SAUDI ARABIA' => 'SAUDI ARABIA',
    'SENEGAL' => 'SENEGAL',
    'SERBIA' => 'SERBIA',
    'SEYCHELLES' => 'SEYCHELLES',
    'SIERRA LEONE' => 'SIERRA LEONE',
    'SINGAPORE' => 'SINGAPORE',
    'SLOVAKIA' => 'SLOVAKIA',
    'SLOVENIA' => 'SLOVENIA',
    'SOMALILIAND' => 'SOMALILIAND',
    'SOUTH AFRICA' => 'SOUTH AFRICA',
    'SOUTH YEMEN' => 'SOUTH YEMEN',
    'SPAIN' => 'SPAIN',
    'SPANISH SAHARA' => 'SPANISH SAHARA',
    'SRI LANKA' => 'SRI LANKA',
    'ST. KITTS AND NEVIS' => 'ST. KITTS AND NEVIS',
    'ST. LUCIA' => 'ST. LUCIA',
    'SUDAN' => 'SUDAN',
    'SURINAM' => 'SURINAM',
    'SW AFRICA' => 'SW AFRICA',
    'SWAZILAND' => 'SWAZILAND',
    'SWEDEN' => 'SWEDEN',
    'SWITZERLAND' => 'SWITZERLAND',
    'SYRIA' => 'SYRIA',
    'TAIWAN' => 'TAIWAN',
    'TAJIKISTAN' => 'TAJIKISTAN',
    'TANZANIA' => 'TANZANIA',
    'THAILAND' => 'THAILAND',
    'TONGA' => 'TONGA',
    'TRINIDAD' => 'TRINIDAD',
    'TUNISIA' => 'TUNISIA',
    'TURKEY' => 'TURKEY',
    'UGANDA' => 'UGANDA',
    'UKRAINE' => 'UKRAINE',
    'UNITED ARAB EMIRATES' => 'UNITED ARAB EMIRATES',
    'UNITED KINGDOM' => 'UNITED KINGDOM',
    'URUGUAY' => 'URUGUAY',
    'US PACIFIC ISLAND' => 'US PACIFIC ISLAND',
    'US VIRGIN ISLANDS' => 'US VIRGIN ISLANDS',
    'USA' => 'USA',
    'UZBEKISTAN' => 'UZBEKISTAN',
    'VANUATU' => 'VANUATU',
    'VATICAN CITY' => 'VATICAN CITY',
    'VENEZUELA' => 'VENEZUELA',
    'VIETNAM' => 'VIETNAM',
    'WAKE ISLAND' => 'WAKE ISLAND',
    'WEST INDIES' => 'WEST INDIES',
    'WESTERN SAHARA' => 'WESTERN SAHARA',
    'YEMEN' => 'YEMEN',
    'ZAIRE' => 'ZAIRE',
    'ZAMBIA' => 'ZAMBIA',
    'ZIMBABWE' => 'ZIMBABWE',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'BIG-5 (Taiwan and Hong Kong)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS Cyrillic)',
    'CP1252' => 'CP1252 (MS Western European & US)',
    'EUC-CN' => 'EUC-CN (Simplified Chinese GB2312)',
    'EUC-JP' => 'EUC-JP (Unix Japanese)',
    'EUC-KR' => 'EUC-KR (Korean)',
    'EUC-TW' => 'EUC-TW (Taiwanese)',
    'ISO-2022-JP' => 'ISO-2022-JP (Japanese)',
    'ISO-2022-KR' => 'ISO-2022-KR (Korean)',
    'ISO-8859-1' => 'ISO-8859-1 (Western European and US)',
    'ISO-8859-2' => 'ISO-8859-2 (Central and Eastern European)',
    'ISO-8859-3' => 'ISO-8859-3 (Latin 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Latin 4)',
    'ISO-8859-5' => 'ISO-8859-5 (Cyrillic)',
    'ISO-8859-6' => 'ISO-8859-6 (Arabic)',
    'ISO-8859-7' => 'ISO-8859-7 (Greek)',
    'ISO-8859-8' => 'ISO-8859-8 (Hebrew)',
    'ISO-8859-9' => 'ISO-8859-9 (Latin 5)',
    'ISO-8859-10' => 'ISO-8859-10 (Latin 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Latin 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Latin 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Latin 9)',
    'KOI8-R' => 'KOI8-R (Cyrillic Russian)',
    'KOI8-U' => 'KOI8-U (Cyrillic Ukranian)',
    'SJIS' => 'SJIS (MS Japanese)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'Africa/Algiers',
    'Africa/Luanda' => 'Africa/Luanda',
    'Africa/Porto-Novo' => 'Africa/Porto-Novo',
    'Africa/Gaborone' => 'Africa/Gaborone',
    'Africa/Ouagadougou' => 'Africa/Ouagadougou',
    'Africa/Bujumbura' => 'Africa/Bujumbura',
    'Africa/Douala' => 'Africa/Douala',
    'Atlantic/Cape_Verde' => 'Atlantic/Cape Verde',
    'Africa/Bangui' => 'Africa/Bangui',
    'Africa/Ndjamena' => 'Africa/Ndjamena',
    'Indian/Comoro' => 'Indian/Comoro',
    'Africa/Kinshasa' => 'Africa/Kinshasa',
    'Africa/Lubumbashi' => 'Africa/Lubumbashi',
    'Africa/Brazzaville' => 'Africa/Brazzaville',
    'Africa/Abidjan' => 'Africa/Abidjan',
    'Africa/Djibouti' => 'Africa/Djibouti',
    'Africa/Cairo' => 'Africa/Cairo',
    'Africa/Malabo' => 'Africa/Malabo',
    'Africa/Asmera' => 'Africa/Asmera',
    'Africa/Addis_Ababa' => 'Africa/Addis Ababa',
    'Africa/Libreville' => 'Africa/Libreville',
    'Africa/Banjul' => 'Africa/Banjul',
    'Africa/Accra' => 'Africa/Accra',
    'Africa/Conakry' => 'Africa/Conakry',
    'Africa/Bissau' => 'Africa/Bissau',
    'Africa/Nairobi' => 'Africa/Nairobi',
    'Africa/Maseru' => 'Africa/Maseru',
    'Africa/Monrovia' => 'Africa/Monrovia',
    'Africa/Tripoli' => 'Africa/Tripoli',
    'Indian/Antananarivo' => 'Indian/Antananarivo',
    'Africa/Blantyre' => 'Africa/Blantyre',
    'Africa/Bamako' => 'Africa/Bamako',
    'Africa/Nouakchott' => 'Africa/Nouakchott',
    'Indian/Mauritius' => 'Indian/Mauritius',
    'Indian/Mayotte' => 'Indian/Mayotte',
    'Africa/Casablanca' => 'Africa/Casablanca',
    'Africa/El_Aaiun' => 'Africa/El Aaiun',
    'Africa/Maputo' => 'Africa/Maputo',
    'Africa/Windhoek' => 'Africa/Windhoek',
    'Africa/Niamey' => 'Africa/Niamey',
    'Africa/Lagos' => 'Africa/eko',
    'Indian/Reunion' => 'Indian/Reunion',
    'Africa/Kigali' => 'Africa/Kigali',
    'Atlantic/St_Helena' => 'Atlantic/St. Helena',
    'Africa/Sao_Tome' => 'Africa/Sao Tome',
    'Africa/Dakar' => 'Africa/Dakar',
    'Indian/Mahe' => 'Indian/Mahe',
    'Africa/Freetown' => 'Africa/Freetown',
    'Africa/Mogadishu' => 'Africa/Mogadishu',
    'Africa/Johannesburg' => 'Africa/Johannesburg',
    'Africa/Khartoum' => 'Africa/Khartoum',
    'Africa/Mbabane' => 'Africa/Mbabane',
    'Africa/Dar_es_Salaam' => 'Africa/Dar es Salaam',
    'Africa/Lome' => 'Africa/Lome',
    'Africa/Tunis' => 'Africa/Tunis',
    'Africa/Kampala' => 'Africa/Kampala',
    'Africa/Lusaka' => 'Africa/Lusaka',
    'Africa/Harare' => 'Africa/Harare',
    'Antarctica/Casey' => 'Antarctica/Casey',
    'Antarctica/Davis' => 'Antarctica/Davis',
    'Antarctica/Mawson' => 'Antarctica/Mawson',
    'Indian/Kerguelen' => 'Indian/Kerguelen',
    'Antarctica/DumontDUrville' => 'Antarctica/DumontDUrville',
    'Antarctica/Syowa' => 'Antarctica/Syowa',
    'Antarctica/Vostok' => 'Antarctica/Vostok',
    'Antarctica/Rothera' => 'Antarctica/Rothera',
    'Antarctica/Palmer' => 'Antarctica/Palmer',
    'Antarctica/McMurdo' => 'Antarctica/McMurdo',
    'Asia/Kabul' => 'Asia/Kabul',
    'Asia/Yerevan' => 'Asia/Yerevan',
    'Asia/Baku' => 'Asia/Baku',
    'Asia/Bahrain' => 'Asia/Bahrain',
    'Asia/Dhaka' => 'Asia/Dhaka',
    'Asia/Thimphu' => 'Asia/Thimphu',
    'Indian/Chagos' => 'Indian/Chagos',
    'Asia/Brunei' => 'Asia/Brunei',
    'Asia/Rangoon' => 'Asia/Rangoon',
    'Asia/Phnom_Penh' => 'Asia/Phnom Penh',
    'Asia/Beijing' => 'Asia/Beijing',
    'Asia/Harbin' => 'Asia/Harbin',
    'Asia/Shanghai' => 'Asia/Shanghai',
    'Asia/Chongqing' => 'Asia/Chongqing',
    'Asia/Urumqi' => 'Asia/Urumqi',
    'Asia/Kashgar' => 'Asia/Kashgar',
    'Asia/Hong_Kong' => 'Asia/Hong Kong',
    'Asia/Taipei' => 'Asia/Taipei',
    'Asia/Macau' => 'Asia/Macau',
    'Asia/Nicosia' => 'Asia/Nicosia',
    'Asia/Tbilisi' => 'Asia/Tbilisi',
    'Asia/Dili' => 'Asia/Dili',
    'Asia/Calcutta' => 'Asia/Calcutta',
    'Asia/Jakarta' => 'Asia/Jakarta',
    'Asia/Pontianak' => 'Asia/Pontianak',
    'Asia/Makassar' => 'Asia/Makassar',
    'Asia/Jayapura' => 'Asia/Jayapura',
    'Asia/Tehran' => 'Asia/Tehran',
    'Asia/Baghdad' => 'Asia/Baghdad',
    'Asia/Jerusalem' => 'Asia/Jerusalem',
    'Asia/Tokyo' => 'Asia/Tokyo',
    'Asia/Amman' => 'Asia/Amman',
    'Asia/Almaty' => 'Asia/Almaty',
    'Asia/Qyzylorda' => 'Asia/Qyzylorda',
    'Asia/Aqtobe' => 'Asia/Aqtobe',
    'Asia/Aqtau' => 'Asia/Aqtau',
    'Asia/Oral' => 'Asia/Oral',
    'Asia/Bishkek' => 'Asia/Bishkek',
    'Asia/Seoul' => 'Asia/Seoul',
    'Asia/Pyongyang' => 'Asia/Pyongyang',
    'Asia/Kuwait' => 'Asia/Kuwait',
    'Asia/Vientiane' => 'Asia/Vientiane',
    'Asia/Beirut' => 'Asia/Beirut',
    'Asia/Kuala_Lumpur' => 'Asia/Kuala Lumpur',
    'Asia/Kuching' => 'Asia/Kuching',
    'Indian/Maldives' => 'Indian/Maldives',
    'Asia/Hovd' => 'Asia/Hovd',
    'Asia/Ulaanbaatar' => 'Asia/Ulaanbaatar',
    'Asia/Choibalsan' => 'Asia/Choibalsan',
    'Asia/Katmandu' => 'Asia/Katmandu',
    'Asia/Muscat' => 'Asia/Muscat',
    'Asia/Karachi' => 'Asia/Karachi',
    'Asia/Gaza' => 'Asia/Gaza',
    'Asia/Manila' => 'Asia/Manila',
    'Asia/Qatar' => 'Asia/Qatar',
    'Asia/Riyadh' => 'Asia/Riyadh',
    'Asia/Singapore' => 'Asia/Singapore',
    'Asia/Colombo' => 'Asia/Colombo',
    'Asia/Damascus' => 'Asia/Damascus',
    'Asia/Dushanbe' => 'Asia/Dushanbe',
    'Asia/Bangkok' => 'Asia/Bangkok',
    'Asia/Ashgabat' => 'Asia/Ashgabat',
    'Asia/Dubai' => 'Asia/Dubai',
    'Asia/Samarkand' => 'Asia/Samarkand',
    'Asia/Tashkent' => 'Asia/Tashkent',
    'Asia/Saigon' => 'Asia/Saigon',
    'Asia/Aden' => 'Asia/Aden',
    'Australia/Darwin' => 'Australia/Darwin',
    'Australia/Perth' => 'Australia/Perth',
    'Australia/Brisbane' => 'Australia/Brisbane',
    'Australia/Lindeman' => 'Australia/Lindeman',
    'Australia/Adelaide' => 'Australia/Adelaide',
    'Australia/Hobart' => 'Australia/Hobart',
    'Australia/Currie' => 'Australia/Currie',
    'Australia/Melbourne' => 'Australia/Melbourne',
    'Australia/Sydney' => 'Australia/Sydney',
    'Australia/Broken_Hill' => 'Australia/Broken Hill',
    'Indian/Christmas' => 'Indian/Christmas',
    'Pacific/Rarotonga' => 'Pacific/Rarotonga',
    'Indian/Cocos' => 'Indian/Cocos',
    'Pacific/Fiji' => 'Pacific/Fiji',
    'Pacific/Gambier' => 'Pacific/Gambier',
    'Pacific/Marquesas' => 'Pacific/Marquesas',
    'Pacific/Tahiti' => 'Pacific/Tahiti',
    'Pacific/Guam' => 'Pacific/Guam',
    'Pacific/Tarawa' => 'Pacific/Tarawa',
    'Pacific/Enderbury' => 'Pacific/Enderbury',
    'Pacific/Kiritimati' => 'Pacific/Kiritimati',
    'Pacific/Saipan' => 'Pacific/Saipan',
    'Pacific/Majuro' => 'Pacific/Majuro',
    'Pacific/Kwajalein' => 'Pacific/Kwajalein',
    'Pacific/Truk' => 'Pacific/Truk',
    'Pacific/Pohnpei' => 'Pacific/Pohnpei',
    'Pacific/Kosrae' => 'Pacific/Kosrae',
    'Pacific/Nauru' => 'Pacific/Nauru',
    'Pacific/Noumea' => 'Pacific/Noumea',
    'Pacific/Auckland' => 'Pacific/Auckland',
    'Pacific/Chatham' => 'Pacific/Chatham',
    'Pacific/Niue' => 'Pacific/Niue',
    'Pacific/Norfolk' => 'Pacific/Norfolk',
    'Pacific/Palau' => 'Pacific/Palau',
    'Pacific/Port_Moresby' => 'Pacific/Port Moresby',
    'Pacific/Pitcairn' => 'Pacific/Pitcairn',
    'Pacific/Pago_Pago' => 'Pacific/Pago Pago',
    'Pacific/Apia' => 'Pacific/Apia',
    'Pacific/Guadalcanal' => 'Pacific/Guadalcanal',
    'Pacific/Fakaofo' => 'Pacific/Fakaofo',
    'Pacific/Tongatapu' => 'Pacific/Tongatapu',
    'Pacific/Funafuti' => 'Pacific/Funafuti',
    'Pacific/Johnston' => 'Pacific/Johnston',
    'Pacific/Midway' => 'Pacific/Midway',
    'Pacific/Wake' => 'Pacific/Wake',
    'Pacific/Efate' => 'Pacific/Efate',
    'Pacific/Wallis' => 'Pacific/Wallis',
    'Europe/London' => 'Europe/London',
    'Europe/Dublin' => 'Europe/Dublin',
    'WET' => 'WET',
    'CET' => 'CET',
    'MET' => 'MET',
    'EET' => 'EET',
    'Europe/Tirane' => 'Europe/Tirane',
    'Europe/Andorra' => 'Europe/Andorra',
    'Europe/Vienna' => 'Europe/Vienna',
    'Europe/Minsk' => 'Europe/Minsk',
    'Europe/Brussels' => 'Europe/Brussels',
    'Europe/Sofia' => 'Europe/Sofia',
    'Europe/Prague' => 'Europe/Prague',
    'Europe/Copenhagen' => 'Europe/Copenhagen',
    'Atlantic/Faeroe' => 'Atlantic/Faeroe',
    'America/Danmarkshavn' => 'America/Danmarkshavn',
    'America/Scoresbysund' => 'America/Scoresbysund',
    'America/Godthab' => 'America/Godthab',
    'America/Thule' => 'America/Thule',
    'Europe/Tallinn' => 'Europe/Tallinn',
    'Europe/Helsinki' => 'Europe/Helsinki',
    'Europe/Paris' => 'Europe/Paris',
    'Europe/Berlin' => 'Europe/Berlin',
    'Europe/Gibraltar' => 'Europe/Gibraltar',
    'Europe/Athens' => 'Europe/Athens',
    'Europe/Budapest' => 'Europe/Budapest',
    'Atlantic/Reykjavik' => 'Atlantic/Reykjavik',
    'Europe/Rome' => 'Europe/Rome',
    'Europe/Riga' => 'Europe/Riga',
    'Europe/Vaduz' => 'Europe/Vaduz',
    'Europe/Vilnius' => 'Europe/Vilnius',
    'Europe/Luxembourg' => 'Europe/Luxembourg',
    'Europe/Malta' => 'Europe/Malta',
    'Europe/Chisinau' => 'Europe/Chisinau',
    'Europe/Monaco' => 'Europe/Monaco',
    'Europe/Amsterdam' => 'Europe/Amsterdam',
    'Europe/Oslo' => 'Europe/Oslo',
    'Europe/Warsaw' => 'Europe/Warsaw',
    'Europe/Lisbon' => 'Europe/Lisbon',
    'Atlantic/Azores' => 'Atlantic/Azores',
    'Atlantic/Madeira' => 'Atlantic/Madeira',
    'Europe/Bucharest' => 'Europe/Bucharest',
    'Europe/Kaliningrad' => 'Europe/Kaliningrad',
    'Europe/Moscow' => 'Europe/Moscow',
    'Europe/Samara' => 'Europe/Samara',
    'Asia/Yekaterinburg' => 'Asia/Yekaterinburg',
    'Asia/Omsk' => 'Asia/Omsk',
    'Asia/Novosibirsk' => 'Asia/Novosibirsk',
    'Asia/Krasnoyarsk' => 'Asia/Krasnoyarsk',
    'Asia/Irkutsk' => 'Asia/Irkutsk',
    'Asia/Yakutsk' => 'Asia/Yakutsk',
    'Asia/Vladivostok' => 'Asia/Vladivostok',
    'Asia/Sakhalin' => 'Asia/Sakhalin',
    'Asia/Magadan' => 'Asia/Magadan',
    'Asia/Kamchatka' => 'Asia/Kamchatka',
    'Asia/Anadyr' => 'Asia/Anadyr',
    'Europe/Belgrade' => 'Europe/Belgrade',
    'Europe/Madrid' => 'Europe/Madrid',
    'Africa/Ceuta' => 'Africa/Ceuta',
    'Atlantic/Canary' => 'Atlantic/Canary',
    'Europe/Stockholm' => 'Europe/Stockholm',
    'Europe/Zurich' => 'Europe/Zurich',
    'Europe/Istanbul' => 'Europe/Istanbul',
    'Europe/Kiev' => 'Europe/Kiev',
    'Europe/Uzhgorod' => 'Europe/Uzhgorod',
    'Europe/Zaporozhye' => 'Europe/Zaporozhye',
    'Europe/Simferopol' => 'Europe/Simferopol',
    'America/New_York' => 'America/New York',
    'America/Chicago' => 'America/Chicago',
    'America/North_Dakota/Center' => 'America/North Dakota/Center',
    'America/Denver' => 'America/Denver',
    'America/Los_Angeles' => 'America/Los Angeles',
    'America/Juneau' => 'America/Juneau',
    'America/Yakutat' => 'America/Yakutat',
    'America/Anchorage' => 'America/Anchorage',
    'America/Nome' => 'America/Nome',
    'America/Adak' => 'America/Adak',
    'Pacific/Honolulu' => 'Pacific/Honolulu',
    'America/Phoenix' => 'America/Phoenix',
    'America/Boise' => 'America/Boise',
    'America/Indiana/Indianapolis' => 'America/Indiana/Indianapolis',
    'America/Indiana/Marengo' => 'America/Indiana/Marengo',
    'America/Indiana/Knox' => 'America/Indiana/Knox',
    'America/Indiana/Vevay' => 'America/Indiana/Vevay',
    'America/Kentucky/Louisville' => 'America/Kentucky/Louisville',
    'America/Kentucky/Monticello' => 'America/Kentucky/Monticello',
    'America/Detroit' => 'America/Detroit',
    'America/Menominee' => 'America/Menominee',
    'America/St_Johns' => 'America/St. Johns',
    'America/Goose_Bay' => 'America/Goose_Bay',
    'America/Halifax' => 'America/Halifax',
    'America/Glace_Bay' => 'America/Glace Bay',
    'America/Montreal' => 'America/Montreal',
    'America/Toronto' => 'America/Toronto',
    'America/Thunder_Bay' => 'America/Thunder Bay',
    'America/Nipigon' => 'America/Nipigon',
    'America/Rainy_River' => 'America/Rainy River',
    'America/Winnipeg' => 'America/Winnipeg',
    'America/Regina' => 'America/Regina',
    'America/Swift_Current' => 'America/Swift Current',
    'America/Edmonton' => 'America/Edmonton',
    'America/Vancouver' => 'America/Vancouver',
    'America/Dawson_Creek' => 'America/Dawson Creek',
    'America/Pangnirtung' => 'America/Pangnirtung',
    'America/Iqaluit' => 'America/Iqaluit',
    'America/Coral_Harbour' => 'America/Coral Harbour',
    'America/Rankin_Inlet' => 'America/Rankin Inlet',
    'America/Cambridge_Bay' => 'America/Cambridge Bay',
    'America/Yellowknife' => 'America/Yellowknife',
    'America/Inuvik' => 'America/Inuvik',
    'America/Whitehorse' => 'America/Whitehorse',
    'America/Dawson' => 'America/Dawson',
    'America/Cancun' => 'America/Cancun',
    'America/Merida' => 'America/Merida',
    'America/Monterrey' => 'America/Monterrey',
    'America/Mexico_City' => 'America/Mexico City',
    'America/Chihuahua' => 'America/Chihuahua',
    'America/Hermosillo' => 'America/Hermosillo',
    'America/Mazatlan' => 'America/Mazatlan',
    'America/Tijuana' => 'America/Chihuahua',
    'America/Anguilla' => 'America/Anguilla',
    'America/Antigua' => 'America/Antigua',
    'America/Nassau' => 'America/Nassau',
    'America/Barbados' => 'America/Barbados',
    'America/Belize' => 'America/Belize',
    'Atlantic/Bermuda' => 'Atlantic/Bermuda',
    'America/Cayman' => 'America/Cayman',
    'America/Costa_Rica' => 'America/Costa Rica',
    'America/Havana' => 'America/Havana',
    'America/Dominica' => 'America/Dominica',
    'America/Santo_Domingo' => 'America/Santo Domingo',
    'America/El_Salvador' => 'America/El Salvador',
    'America/Grenada' => 'America/Grenada',
    'America/Guadeloupe' => 'America/Guadeloupe',
    'America/Guatemala' => 'America/Guatemala',
    'America/Port-au-Prince' => 'America/Port-au-Prince',
    'America/Tegucigalpa' => 'America/Tegucigalpa',
    'America/Jamaica' => 'America/Jamaica',
    'America/Martinique' => 'America/Martinique',
    'America/Montserrat' => 'America/Montserrat',
    'America/Managua' => 'America/Managua',
    'America/Panama' => 'America/Panama',
    'America/Puerto_Rico' => 'America/Puerto_Rico',
    'America/St_Kitts' => 'America/St_Kitts',
    'America/St_Lucia' => 'America/St_Lucia',
    'America/Miquelon' => 'America/Miquelon',
    'America/St_Vincent' => 'America/St. Vincent',
    'America/Grand_Turk' => 'America/Grand Turk',
    'America/Tortola' => 'America/Tortola',
    'America/St_Thomas' => 'America/St. Thomas',
    'America/Argentina/Buenos_Aires' => 'America/Argentina/Buenos Aires',
    'America/Argentina/Cordoba' => 'America/Argentina/Cordoba',
    'America/Argentina/Tucuman' => 'America/Argentina/Tucuman',
    'America/Argentina/La_Rioja' => 'America/Argentina/La_Rioja',
    'America/Argentina/San_Juan' => 'America/Argentina/San_Juan',
    'America/Argentina/Jujuy' => 'America/Argentina/Jujuy',
    'America/Argentina/Catamarca' => 'America/Argentina/Catamarca',
    'America/Argentina/Mendoza' => 'America/Argentina/Mendoza',
    'America/Argentina/Rio_Gallegos' => 'America/Argentina/Rio Gallegos',
    'America/Argentina/Ushuaia' => 'America/Argentina/Ushuaia',
    'America/Aruba' => 'America/Aruba',
    'America/La_Paz' => 'America/La Paz',
    'America/Noronha' => 'America/Noronha',
    'America/Belem' => 'America/Belem',
    'America/Fortaleza' => 'America/Fortaleza',
    'America/Recife' => 'America/Recife',
    'America/Araguaina' => 'America/Araguaina',
    'America/Maceio' => 'America/Maceio',
    'America/Bahia' => 'America/Bahia',
    'America/Sao_Paulo' => 'America/Sao Paulo',
    'America/Campo_Grande' => 'America/Campo Grande',
    'America/Cuiaba' => 'America/Cuiaba',
    'America/Porto_Velho' => 'America/Porto_Velho',
    'America/Boa_Vista' => 'America/Boa Vista',
    'America/Manaus' => 'America/Manaus',
    'America/Eirunepe' => 'America/Eirunepe',
    'America/Rio_Branco' => 'America/Rio Branco',
    'America/Santiago' => 'America/Santiago',
    'Pacific/Easter' => 'Pacific/Easter',
    'America/Bogota' => 'America/Bogota',
    'America/Curacao' => 'America/Curacao',
    'America/Guayaquil' => 'America/Guayaquil',
    'Pacific/Galapagos' => 'Pacific/Galapagos',
    'Atlantic/Stanley' => 'Atlantic/Stanley',
    'America/Cayenne' => 'America/Cayenne',
    'America/Guyana' => 'America/Guyana',
    'America/Asuncion' => 'America/Asuncion',
    'America/Lima' => 'America/Lima',
    'Atlantic/South_Georgia' => 'Atlantic/South Georgia',
    'America/Paramaribo' => 'America/Paramaribo',
    'America/Port_of_Spain' => 'America/Port-of-Spain',
    'America/Montevideo' => 'America/Montevideo',
    'America/Caracas' => 'America/Caracas',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'Losiipade',
    'IBMSmartCloud' => 'IBM SmartCloud',
    'Google' => 'Google',
    'Box' => 'Box.net',
    'Facebook' => 'Facebooku',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Google Contacts',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Drive',
);
$app_list_strings['token_status'] = array(
    1 => 'Ibere',
    2 => 'Wiwole',
    3 => 'Aifẹsẹmulẹ',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Ipolongo',
    'email' => 'Emaili',
    'event' => 'Isele',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Ipolongo',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Ipolongo',
    'email' => 'Emaili',
    'event' => 'Isele',
    'system' => 'System',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Ifilele Imo';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'KB - Categories';
$app_list_strings['aok_status_list']['Draft'] = 'Akopamo';
$app_list_strings['aok_status_list']['Expired'] = 'Pari';
$app_list_strings['aok_status_list']['In_Review'] = 'Ni atunyewo';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Private';
$app_list_strings['aok_status_list']['published_public'] = 'Gbangba';

$app_list_strings['moduleList']['FP_events'] = 'Awon isele';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Awon agbegbe';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Pe';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Ko pe';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Lo';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Ko lo';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Ti gba';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Sile';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Ko si Idahun';

$app_strings['LBL_STATUS_EVENT'] = 'Ipo ipe';
$app_strings['LBL_ACCEPT_STATUS'] = 'Gba Ipo';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Select This Page';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Sa gbogbo re';
$app_strings['LBL_LISTVIEW_NONE'] = 'Deselect All';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Case Events';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Case Updates';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '========== Please reply above this line ==========';

//aop
$app_list_strings['case_state_default_key'] = 'Open';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Open',
        'Closed' => 'Pade',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'Titun',
        'Open_Assigned' => 'Ayan si',
        'Closed_Closed' => 'Pade',
        'Open_Pending Input' => 'Ti nwọle Ti nwọle',
        'Closed_Rejected' => 'Ko',
        'Closed_Duplicate' => 'Eda-iwe',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Olumulo kan',
        'Account' => 'Akkant olumulo',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'System Default',
    'singleUser' => 'Olumulo kan',
    'roundRobin' => 'Round-Robin',
    'leastBusy' => 'Ko sise julo',
    'random' => 'Laileto',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Awon iroyin';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Report Conditions';
$app_list_strings['moduleList']['AOR_Charts'] = 'Report Charts';
$app_list_strings['moduleList']['AOR_Fields'] = 'Report Fields';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Scheduled Reports';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Dogba si';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Ko dogba si';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Tobi ju';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Kere si';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Tobi ju tabi dogba si';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Kere ju tabi dogba si';
$app_list_strings['aor_operator_list']['Contains'] = 'Ni';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Bere pelu';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Pari pelu';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'Y-m-d';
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
$app_list_strings['aor_condition_operator_list']['And'] = 'Ati';
$app_list_strings['aor_condition_operator_list']['OR'] = 'Tabi';
$app_list_strings['aor_condition_type_list']['Value'] = 'Value';
$app_list_strings['aor_condition_type_list']['Field'] = 'Aaye';
$app_list_strings['aor_condition_type_list']['Date'] = 'Ọjọ';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Okan ninu';
$app_list_strings['aor_condition_type_list']['Period'] = 'Period';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Olumulo lowolowo';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Iseju';
$app_list_strings['aor_date_type_list']['hour'] = 'Wakati';
$app_list_strings['aor_date_type_list']['day'] = 'Ojo';
$app_list_strings['aor_date_type_list']['week'] = 'Awon ose';
$app_list_strings['aor_date_type_list']['month'] = 'Osu';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Business Hours';
$app_list_strings['aor_date_options']['now'] = 'Bayii';
$app_list_strings['aor_date_options']['field'] = 'This Field';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Lati isale lo s\'oke';
$app_list_strings['aor_sort_operator']['DESC'] = 'Lati oke wa sile';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Ka';
$app_list_strings['aor_function_list']['MIN'] = 'O kere ju';
$app_list_strings['aor_function_list']['MAX'] = 'Iwon';
$app_list_strings['aor_function_list']['SUM'] = 'Aropo';
$app_list_strings['aor_function_list']['AVG'] = 'Agbede';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Ka';
$app_list_strings['aor_total_options']['SUM'] = 'Aropo';
$app_list_strings['aor_total_options']['AVG'] = 'Agbede';
$app_list_strings['aor_chart_types']['bar'] = 'Bar chart';
$app_list_strings['aor_chart_types']['line'] = 'Line chart';
$app_list_strings['aor_chart_types']['pie'] = 'Pie chart';
$app_list_strings['aor_chart_types']['radar'] = 'Radar chart';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Stacked bar';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Grouped bar';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Osoosu';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Oseese';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Lojoojumo';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Alaapon';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Aiṣiṣẹ';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Emaili';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Olumulo';
$app_list_strings['aor_email_type_list']['Users'] = 'Onilo';
$app_list_strings['aor_assign_options']['all'] = 'Gbogbo awon olumulo';
$app_list_strings['aor_assign_options']['role'] = 'Gbogbo awon olumulo ni ipo';
$app_list_strings['aor_assign_options']['security_group'] = 'ALL Users in Security Group';
$app_list_strings['date_time_period_list']['today'] = 'Oni';
$app_list_strings['date_time_period_list']['yesterday'] = 'Ana';
$app_list_strings['date_time_period_list']['this_week'] = 'Ose yi';
$app_list_strings['date_time_period_list']['last_week'] = 'Ose ti o koja';
$app_list_strings['date_time_period_list']['last_month'] = 'Osu to koja';
$app_list_strings['date_time_period_list']['this_month'] = 'Osu yii';
$app_list_strings['date_time_period_list']['this_quarter'] = 'This Quarter';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Last Quarter';
$app_list_strings['date_time_period_list']['this_year'] = 'Odun yii';
$app_list_strings['date_time_period_list']['last_year'] = 'Odun to koja';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'lori';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'lori';
$app_strings['LBL_CRON_AT'] = 'ni';
$app_strings['LBL_CRON_RAW'] = 'Ilọsiwaju';
$app_strings['LBL_CRON_MIN'] = 'Min';
$app_strings['LBL_CRON_HOUR'] = 'Wakati';
$app_strings['LBL_CRON_DAY'] = 'Ojo';
$app_strings['LBL_CRON_MONTH'] = 'Osu';
$app_strings['LBL_CRON_DOW'] = 'DOW';
$app_strings['LBL_CRON_DAILY'] = 'Lojoojumo';
$app_strings['LBL_CRON_WEEKLY'] = 'Oseese';
$app_strings['LBL_CRON_MONTHLY'] = 'Osoosu';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Awon adehun';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Risiti';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF - Templates';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Awon oja - Awon eka';
$app_list_strings['moduleList']['AOS_Products'] = 'Awon oja';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Line Items';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Line Item Groups';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Isiro';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Oluyanju';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Oludije';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Onibara';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Alakoso';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Oludokoowo';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Alabasepo';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Te';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Afojusona';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'Alatunta';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'Omiiran';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Akopamo';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Idunadura';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Ti firanse';
$app_list_strings['quote_stage_dom']['On Hold'] = 'Wa ni idaduro';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Confirmed';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Closed Accepted';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Pade ti sonu';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Closed Dead';
$app_list_strings['quote_term_dom']['Net 15'] = 'Nett 15';
$app_list_strings['quote_term_dom']['Net 30'] = 'Nett 30';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'A fi ọwọ si';
$app_list_strings['approval_status_dom']['Not Approved'] = 'A ko fowo si';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7.5%';
$app_list_strings['vat_list']['17.5'] = '17.5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = 'Pct';
$app_list_strings['discount_list']['Amount'] = 'Iye';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Oluyanju';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Oludije';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Onibara';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Alakoso';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Oludokoowo';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Alabasepo';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Te';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Afojusona';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'Alatunta';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'Omiiran';
$app_list_strings['invoice_status_dom']['Paid'] = 'San';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Aisanwo';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Ti fagile';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Not Invoiced';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Invoiced';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'Laptops';
$app_list_strings['product_category_dom']['Desktops'] = 'Desktops';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Dara';
$app_list_strings['product_type_dom']['Service'] = 'Ise';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Isiro';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Risiti';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Awon adehun';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Isiro';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Risiti';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Awon adehun';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Akanti';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Kontati';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Yorisi';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Ko ti bere';
$app_list_strings['contract_status_list']['In Progress'] = 'Ni ilosiwaju';
$app_list_strings['contract_status_list']['Signed'] = 'Signed';
$app_list_strings['contract_type_list']['Type'] = 'Iru';
$app_strings['LBL_PRINT_AS_PDF'] = 'Print as PDF';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Please Select a Template';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'Aṣiṣe \nNo awọn awoṣe ri. \n jowo lọ si awọn PDF awọn awoṣe module ki o si ṣẹda ọkan';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'WorkFlow';
$app_list_strings['moduleList']['AOW_Conditions'] = 'WorkFlow Conditions';
$app_list_strings['moduleList']['AOW_Processed'] = 'Process Audit';
$app_list_strings['moduleList']['AOW_Actions'] = 'WorkFlow Actions';
$app_list_strings['aow_status_list']['Active'] = 'Alaapon';
$app_list_strings['aow_status_list']['Inactive'] = 'Aiṣiṣẹ';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Dogba si';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'Ko dogba si';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Tobi ju';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Kere si';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Tobi ju tabi dogba si';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Kere ju tabi dogba si';
$app_list_strings['aow_operator_list']['Contains'] = 'Ni';
$app_list_strings['aow_operator_list']['Starts_With'] = 'Bere pelu';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Pari pelu';
$app_list_strings['aow_operator_list']['is_null'] = 'Is Null';
$app_list_strings['aow_process_status_list']['Complete'] = 'Ti pari';
$app_list_strings['aow_process_status_list']['Running'] = 'Running';
$app_list_strings['aow_process_status_list']['Pending'] = 'Ni isunmotosi';
$app_list_strings['aow_process_status_list']['Failed'] = 'Kuna';
$app_list_strings['aow_condition_operator_list']['And'] = 'Ati';
$app_list_strings['aow_condition_operator_list']['OR'] = 'Tabi';
$app_list_strings['aow_condition_type_list']['Value'] = 'Value';
$app_list_strings['aow_condition_type_list']['Field'] = 'Aaye';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Iyipada eyikeyi';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'In SecurityGroup';
$app_list_strings['aow_condition_type_list']['Date'] = 'Ọjọ';
$app_list_strings['aow_condition_type_list']['Multi'] = 'Okan ninu';
$app_list_strings['aow_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_action_type_list']['Field'] = 'Aaye';
$app_list_strings['aow_action_type_list']['Date'] = 'Ọjọ';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Round Robin';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Ko sise julo';
$app_list_strings['aow_action_type_list']['Random'] = 'Laileto';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Aaye';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Iseju';
$app_list_strings['aow_date_type_list']['hour'] = 'Wakati';
$app_list_strings['aow_date_type_list']['day'] = 'Ojo';
$app_list_strings['aow_date_type_list']['week'] = 'Awon ose';
$app_list_strings['aow_date_type_list']['month'] = 'Osu';
$app_list_strings['aow_date_type_list']['year'] = 'Years';
$app_list_strings['aow_date_type_list']['business_hours'] = 'Business Hours';
$app_list_strings['aow_date_options']['now'] = 'Bayii';
$app_list_strings['aow_date_options']['today'] = 'Oni';
$app_list_strings['aow_date_options']['field'] = 'This Field';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'Gbogbo awon olumulo';
$app_list_strings['aow_assign_options']['role'] = 'Gbogbo awon olumulo ni ipo';
$app_list_strings['aow_assign_options']['security_group'] = 'ALL Users in Security Group';
$app_list_strings['aow_email_type_list']['Email Address'] = 'Emaili';
$app_list_strings['aow_email_type_list']['Record Email'] = 'Record Email';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Related Field';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Olumulo';
$app_list_strings['aow_email_type_list']['Users'] = 'Onilo';
$app_list_strings['aow_email_to_list']['to'] = 'Si';
$app_list_strings['aow_email_to_list']['cc'] = 'Cc';
$app_list_strings['aow_email_to_list']['bcc'] = 'Bcc';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Gbogbo igbasile';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Awon igbasile titun';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Awon igbasile ti a ti yi pada';
$app_list_strings['aow_run_when_list']['Always'] = 'Nigbagbogbo';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Lori ifipamo nikan';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Only In The Scheduler';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Projects - Templates';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Project Task Templates';
$app_list_strings['relationship_type_list']['FS'] = 'Ipari de ibere';
$app_list_strings['relationship_type_list']['SS'] = 'Ibere de ibere';
$app_list_strings['duration_unit_dom']['Days'] = 'Ojo';
$app_list_strings['duration_unit_dom']['Hours'] = 'Wakati';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'View Gantt';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Wo alaye lekunrere';
$app_strings['LBL_CREATE_PROJECT'] = 'Create Project';

//gmaps
$app_strings['LBL_MAP'] = 'Map';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Longitude';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Latitude';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Geocode Status';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Adiresi';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Maps';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Maps - Markers';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Maps - Areas';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Maps - Address Cache';

$app_list_strings['moduleList']['jjwp_Partners'] = 'JJWP Partners';

$app_list_strings['map_unit_type_list']['mi'] = 'Miles';
$app_list_strings['map_unit_type_list']['km'] = 'Kilometers';

$app_list_strings['map_module_type_list']['Accounts'] = 'Akanti';
$app_list_strings['map_module_type_list']['Contacts'] = 'Kontati';
$app_list_strings['map_module_type_list']['Cases'] = 'Isele';
$app_list_strings['map_module_type_list']['Leads'] = 'Yorisi';
$app_list_strings['map_module_type_list']['Meetings'] = 'Ipade';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Awon Anfaani';
$app_list_strings['map_module_type_list']['Project'] = 'Awon Ise agbese';
$app_list_strings['map_module_type_list']['Prospects'] = 'Awon ifojusi';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Akanti';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Kontati';
$app_list_strings['map_relate_type_list']['Cases'] = 'Isele';
$app_list_strings['map_relate_type_list']['Leads'] = 'Yorisi';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Ipade';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Anfaani';
$app_list_strings['map_relate_type_list']['Project'] = 'Ise agbese';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Ifojusi';

$app_list_strings['marker_image_list']['accident'] = 'Ijamba';
$app_list_strings['marker_image_list']['administration'] = 'Isakoso';
$app_list_strings['marker_image_list']['agriculture'] = 'Eko ogbin';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Oko ofurufu kekere';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Airplane Tourism';
$app_list_strings['marker_image_list']['airport'] = 'Papa-oko ofurufu';
$app_list_strings['marker_image_list']['amphitheater'] = 'Amphitheater';
$app_list_strings['marker_image_list']['apartment'] = 'Iyewu';
$app_list_strings['marker_image_list']['aquarium'] = 'Apewo';
$app_list_strings['marker_image_list']['arch'] = 'Arch';
$app_list_strings['marker_image_list']['atm'] = 'Atm';
$app_list_strings['marker_image_list']['audio'] = 'Audio';
$app_list_strings['marker_image_list']['bank'] = 'Ile-ifowopamo';
$app_list_strings['marker_image_list']['bank_euro'] = 'Ile-ifowopamo Euro';
$app_list_strings['marker_image_list']['bank_pound'] = 'Ile-ifowopamo pound';
$app_list_strings['marker_image_list']['bar'] = 'Ile oti';
$app_list_strings['marker_image_list']['beach'] = 'Eti okun';
$app_list_strings['marker_image_list']['beautiful'] = 'Lewa';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Bicycle Parking';
$app_list_strings['marker_image_list']['big_city'] = 'Ilu nla';
$app_list_strings['marker_image_list']['bridge'] = 'Afara';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Bridge Modern';
$app_list_strings['marker_image_list']['bus'] = 'Oko akero';
$app_list_strings['marker_image_list']['cable_car'] = 'Cable Car';
$app_list_strings['marker_image_list']['car'] = 'Oko ayofele';
$app_list_strings['marker_image_list']['car_rental'] = 'Car Rental';
$app_list_strings['marker_image_list']['carrepair'] = 'Carrepair';
$app_list_strings['marker_image_list']['castle'] = 'Ile nla';
$app_list_strings['marker_image_list']['cathedral'] = 'Cathedral';
$app_list_strings['marker_image_list']['chapel'] = 'Ile ijosin';
$app_list_strings['marker_image_list']['church'] = 'Ile ijosin';
$app_list_strings['marker_image_list']['city_square'] = 'City Square';
$app_list_strings['marker_image_list']['cluster'] = 'Cluster';
$app_list_strings['marker_image_list']['cluster_2'] = 'Cluster 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Cluster 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Cluster 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Cluster 5';
$app_list_strings['marker_image_list']['coffee'] = 'Coffee';
$app_list_strings['marker_image_list']['community_centre'] = 'Community Centre';
$app_list_strings['marker_image_list']['company'] = 'Ile-ise';
$app_list_strings['marker_image_list']['conference'] = 'Apejo';
$app_list_strings['marker_image_list']['construction'] = 'Ikole';
$app_list_strings['marker_image_list']['convenience'] = 'Irorun';
$app_list_strings['marker_image_list']['court'] = 'Ile ejo';
$app_list_strings['marker_image_list']['cruise'] = 'Irin ajo igbafefe ori omi';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Currency Exchange';
$app_list_strings['marker_image_list']['customs'] = 'Customs';
$app_list_strings['marker_image_list']['cycling'] = 'Cycling';
$app_list_strings['marker_image_list']['dam'] = 'Idido';
$app_list_strings['marker_image_list']['dentist'] = 'Dentist';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Deptartment Store';
$app_list_strings['marker_image_list']['disability'] = 'Disability';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Disabled Parking';
$app_list_strings['marker_image_list']['doctor'] = 'Dokita';
$app_list_strings['marker_image_list']['dog_leash'] = 'Dog Leash';
$app_list_strings['marker_image_list']['down'] = 'Isale';
$app_list_strings['marker_image_list']['down_left'] = 'Isale lowo osi';
$app_list_strings['marker_image_list']['down_right'] = 'Isale lowo otun';
$app_list_strings['marker_image_list']['down_then_left'] = 'Isale lehinna osi';
$app_list_strings['marker_image_list']['down_then_right'] = 'Isale lehinna otun';
$app_list_strings['marker_image_list']['drugs'] = 'Ogun';
$app_list_strings['marker_image_list']['elevator'] = 'Elevator';
$app_list_strings['marker_image_list']['embassy'] = 'Embassy';
$app_list_strings['marker_image_list']['expert'] = 'Amoye';
$app_list_strings['marker_image_list']['factory'] = 'Ile ise';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Falling Rocks';
$app_list_strings['marker_image_list']['fast_food'] = 'Fast Food';
$app_list_strings['marker_image_list']['festival'] = 'Ajodun';
$app_list_strings['marker_image_list']['fjord'] = 'Fjord';
$app_list_strings['marker_image_list']['forest'] = 'Igbo';
$app_list_strings['marker_image_list']['fountain'] = 'Fountain';
$app_list_strings['marker_image_list']['friday'] = 'Ojo-Eti';
$app_list_strings['marker_image_list']['garden'] = 'Ogba';
$app_list_strings['marker_image_list']['gas_station'] = 'Ile epo';
$app_list_strings['marker_image_list']['geyser'] = 'Geyser';
$app_list_strings['marker_image_list']['gifts'] = 'Awon ebun';
$app_list_strings['marker_image_list']['gourmet'] = 'Gourmet';
$app_list_strings['marker_image_list']['grocery'] = 'Ile ounje';
$app_list_strings['marker_image_list']['hairsalon'] = 'Hairsalon';
$app_list_strings['marker_image_list']['helicopter'] = 'Helicopter';
$app_list_strings['marker_image_list']['highway'] = 'Ona opopona';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Historical Quarter';
$app_list_strings['marker_image_list']['home'] = 'Ile';
$app_list_strings['marker_image_list']['hospital'] = 'Ile iwosan';
$app_list_strings['marker_image_list']['hostel'] = 'Hostel';
$app_list_strings['marker_image_list']['hotel'] = 'Hoteeli';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Hotel 1 Star';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Hotel 2 Stars';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Hotel 3 Stars';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Hotel 4 Stars';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Hotel 5 Stars';
$app_list_strings['marker_image_list']['info'] = 'Alaye';
$app_list_strings['marker_image_list']['justice'] = 'Idajo';
$app_list_strings['marker_image_list']['lake'] = 'Omi adagun';
$app_list_strings['marker_image_list']['laundromat'] = 'Laundromat';
$app_list_strings['marker_image_list']['left'] = 'Osi';
$app_list_strings['marker_image_list']['left_then_down'] = 'Left Then Down';
$app_list_strings['marker_image_list']['left_then_up'] = 'Left Then Up';
$app_list_strings['marker_image_list']['library'] = 'Ile iwadi';
$app_list_strings['marker_image_list']['lighthouse'] = 'Lighthouse';
$app_list_strings['marker_image_list']['liquor'] = 'Oti';
$app_list_strings['marker_image_list']['lock'] = 'Lock';
$app_list_strings['marker_image_list']['main_road'] = 'Main Road';
$app_list_strings['marker_image_list']['massage'] = 'Massage';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Mobile Phone Tower';
$app_list_strings['marker_image_list']['modern_tower'] = 'Modern Tower';
$app_list_strings['marker_image_list']['monastery'] = 'Ile-idawa';
$app_list_strings['marker_image_list']['monday'] = 'Ojo-Aje';
$app_list_strings['marker_image_list']['monument'] = 'Monument';
$app_list_strings['marker_image_list']['mosque'] = 'Mosalasi';
$app_list_strings['marker_image_list']['motorcycle'] = 'Alupupu';
$app_list_strings['marker_image_list']['museum'] = 'Ile-ono';
$app_list_strings['marker_image_list']['music_live'] = 'Music Live';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Oil Pump Jack';
$app_list_strings['marker_image_list']['pagoda'] = 'Pagoda';
$app_list_strings['marker_image_list']['palace'] = 'Aafin';
$app_list_strings['marker_image_list']['panoramic'] = 'Panoramic';
$app_list_strings['marker_image_list']['park'] = 'Park';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Park And Ride';
$app_list_strings['marker_image_list']['parking'] = 'Parking';
$app_list_strings['marker_image_list']['photo'] = 'Aworan';
$app_list_strings['marker_image_list']['picnic'] = 'Picnic';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Places Unvisited';
$app_list_strings['marker_image_list']['places_visited'] = 'Places Visited';
$app_list_strings['marker_image_list']['playground'] = 'Ogba isere';
$app_list_strings['marker_image_list']['police'] = 'Olopaa';
$app_list_strings['marker_image_list']['port'] = 'Port';
$app_list_strings['marker_image_list']['postal'] = 'Ifiranse';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Power Line Pole';
$app_list_strings['marker_image_list']['power_plant'] = 'Power Plant';
$app_list_strings['marker_image_list']['power_substation'] = 'Power Substation';
$app_list_strings['marker_image_list']['public_art'] = 'Public Art';
$app_list_strings['marker_image_list']['rain'] = 'Rain';
$app_list_strings['marker_image_list']['real_estate'] = 'Real Estate';
$app_list_strings['marker_image_list']['regroup'] = 'Regroup';
$app_list_strings['marker_image_list']['resort'] = 'Ibi isimi';
$app_list_strings['marker_image_list']['restaurant'] = 'Ile ounje';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Ile ounje afrika';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Ile Ounje Barbecue';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Ile ounje ajekii';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Restaurant Chinese';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Restaurant Fish';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Restaurant Fish Chips';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Restaurant Gourmet';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Restaurant Greek';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Restaurant Indian';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Ile ounje Italian';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Ile ounje Japanese';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Ile ounje kebab';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Ile ounje korean';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Ile ounje mediterranean';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Ile ounje mexican';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Ile ounje Romantic';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Ile ounje Thai';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Ile ounje Turkish';
$app_list_strings['marker_image_list']['right'] = 'Otun';
$app_list_strings['marker_image_list']['right_then_down'] = 'Otun lehinna isale';
$app_list_strings['marker_image_list']['right_then_up'] = 'Otun lehinna oke';
$app_list_strings['marker_image_list']['saturday'] = 'Ojo-Abameta';
$app_list_strings['marker_image_list']['school'] = 'Ile iwe';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Ile itaja';
$app_list_strings['marker_image_list']['shore'] = 'Eti-okun';
$app_list_strings['marker_image_list']['sight'] = 'Ilu kekere';
$app_list_strings['marker_image_list']['small_city'] = 'Ilu kekere';
$app_list_strings['marker_image_list']['snow'] = 'Yinyin';
$app_list_strings['marker_image_list']['spaceport'] = 'Spaceport';
$app_list_strings['marker_image_list']['speed_100'] = 'Speed 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Speed 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Speed 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Speed 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Speed 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Speed 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Speed 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Speed 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Speed 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Speed 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Speed 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Speed 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Speed Hump';
$app_list_strings['marker_image_list']['stadium'] = 'Papa-isere';
$app_list_strings['marker_image_list']['statue'] = 'Ere';
$app_list_strings['marker_image_list']['steam_train'] = 'Steam Train';
$app_list_strings['marker_image_list']['stop'] = 'Duro';
$app_list_strings['marker_image_list']['stoplight'] = 'Stoplight';
$app_list_strings['marker_image_list']['subway'] = 'Subway';
$app_list_strings['marker_image_list']['sun'] = 'Ojo-Aiku';
$app_list_strings['marker_image_list']['sunday'] = 'Ojo-Aiku';
$app_list_strings['marker_image_list']['supermarket'] = 'Ile oja nla';
$app_list_strings['marker_image_list']['synagogue'] = 'Sinagogu';
$app_list_strings['marker_image_list']['tapas'] = 'Tapas';
$app_list_strings['marker_image_list']['taxi'] = 'Taksi';
$app_list_strings['marker_image_list']['taxiway'] = 'Taxiway';
$app_list_strings['marker_image_list']['teahouse'] = 'Teahouse';
$app_list_strings['marker_image_list']['telephone'] = 'Telifoonu';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Temple Hindu';
$app_list_strings['marker_image_list']['terrace'] = 'Terrace';
$app_list_strings['marker_image_list']['text'] = 'Oro';
$app_list_strings['marker_image_list']['theater'] = 'Ile isere ori-itage';
$app_list_strings['marker_image_list']['theme_park'] = 'Theme Park';
$app_list_strings['marker_image_list']['thursday'] = 'Ojobo';
$app_list_strings['marker_image_list']['toilets'] = 'Awon ile igbonse';
$app_list_strings['marker_image_list']['toll_station'] = 'Toll Station';
$app_list_strings['marker_image_list']['tower'] = 'Tower';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Traffic Enforcement Camera';
$app_list_strings['marker_image_list']['train'] = 'Iko';
$app_list_strings['marker_image_list']['tram'] = 'Tram';
$app_list_strings['marker_image_list']['truck'] = 'Okọo akeru';
$app_list_strings['marker_image_list']['tuesday'] = 'Ojo-Ishegun';
$app_list_strings['marker_image_list']['tunnel'] = 'Tunnel';
$app_list_strings['marker_image_list']['turn_left'] = 'Ya si apa osi';
$app_list_strings['marker_image_list']['turn_right'] = 'Ya si apa otun';
$app_list_strings['marker_image_list']['university'] = 'Yunifasiti';
$app_list_strings['marker_image_list']['up'] = 'Oke';
$app_list_strings['marker_image_list']['up_left'] = 'Oke lowo osi';
$app_list_strings['marker_image_list']['up_right'] = 'Oke lowo otun';
$app_list_strings['marker_image_list']['up_then_left'] = 'Oke lehinna osi';
$app_list_strings['marker_image_list']['up_then_right'] = 'Oke lehinna otun';
$app_list_strings['marker_image_list']['vespa'] = 'Vespa';
$app_list_strings['marker_image_list']['video'] = 'Video';
$app_list_strings['marker_image_list']['villa'] = 'Villa';
$app_list_strings['marker_image_list']['water'] = 'Omi';
$app_list_strings['marker_image_list']['waterfall'] = 'Waterfall';
$app_list_strings['marker_image_list']['watermill'] = 'Watermill';
$app_list_strings['marker_image_list']['waterpark'] = 'Waterpark';
$app_list_strings['marker_image_list']['watertower'] = 'Watertower';
$app_list_strings['marker_image_list']['wednesday'] = 'Ojoru';
$app_list_strings['marker_image_list']['wifi'] = 'Wifi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Wind Turbine';
$app_list_strings['marker_image_list']['windmill'] = 'Iwo ategun';
$app_list_strings['marker_image_list']['winery'] = 'Winery';
$app_list_strings['marker_image_list']['work_office'] = 'Ise office';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'World Heritage Site';
$app_list_strings['marker_image_list']['zoo'] = 'Ogba eranko';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Out of Office';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'In a Meeting';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Reschedule';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Please enter the reschedule information';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Ọjọ:';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Idi:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Jowo yan ojo ti o wulo';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Jowo yan idi kan';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Reschedule';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Call attempt history';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Call Attempts';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Security Suite Management';
$app_strings['LBL_SECURITYGROUP'] = 'Security Group';
$app_strings['LBL_ROLE'] = 'Ipa';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Outbound Email Accounts';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'External OAuth Connection';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'External OAuth Provider';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebooku';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Social Feed Details';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Filter';

$app_strings['LBL_COLLECTION_TYPE'] = 'Iru';

$app_strings['LBL_ADD_TAB'] = 'Add Tab';
$app_strings['LBL_EDIT_TAB'] = 'Edit Tabs';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SUITECRM DASHBOARD';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Te oruko dasibodu:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Iye nomba column:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Ṣe o da ọ loju pe o fẹ paarẹ';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'dasibodu?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Add a Dashboard Page';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Remove Current Dashboard Page';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Rename Dashboard Page';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ACTIONS';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Awon ise sise',
    'Meetings' => 'Ipade',
    'Calls' => 'Awon ipe',
    'Notes' => 'Akosile',
    'Emails' => 'Emaili'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Template Part Editor';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "You have clicked away from the field you were editing without saving it. Click ok if you're happy to lose your change, or cancel if you would like to continue editing";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "There was an error loading the field. Your session may have timed out. Please log in again to fix this";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Business Hours';
$app_list_strings['business_hours_list']['0'] = 'ago mejila owuro';
$app_list_strings['business_hours_list']['1'] = 'ago kan owuro';
$app_list_strings['business_hours_list']['2'] = 'ago meji owuro';
$app_list_strings['business_hours_list']['3'] = 'ago meta owuro';
$app_list_strings['business_hours_list']['4'] = 'ago merin owuro';
$app_list_strings['business_hours_list']['5'] = 'ago marun owuro';
$app_list_strings['business_hours_list']['6'] = 'ago mefa owuro';
$app_list_strings['business_hours_list']['7'] = '7am';
$app_list_strings['business_hours_list']['8'] = '8am';
$app_list_strings['business_hours_list']['9'] = '9am';
$app_list_strings['business_hours_list']['10'] = '10am';
$app_list_strings['business_hours_list']['11'] = '11am';
$app_list_strings['business_hours_list']['12'] = '12pm';
$app_list_strings['business_hours_list']['13'] = 'ago kan osan';
$app_list_strings['business_hours_list']['14'] = 'ago meji osan';
$app_list_strings['business_hours_list']['15'] = 'ago meta osan';
$app_list_strings['business_hours_list']['16'] = 'ago merin osan';
$app_list_strings['business_hours_list']['17'] = 'ago marun irole';
$app_list_strings['business_hours_list']['18'] = 'ago mefa irole';
$app_list_strings['business_hours_list']['19'] = 'ago meje ale';
$app_list_strings['business_hours_list']['20'] = 'ago mejo ale';
$app_list_strings['business_hours_list']['21'] = 'ago mesan ale';
$app_list_strings['business_hours_list']['22'] = 'ago mewa ale';
$app_list_strings['business_hours_list']['23'] = 'ago mokanla ale';
$app_list_strings['day_list']['Monday'] = 'Ojo-Aje';
$app_list_strings['day_list']['Tuesday'] = 'Ojo-Ishegun';
$app_list_strings['day_list']['Wednesday'] = 'Ojoru';
$app_list_strings['day_list']['Thursday'] = 'Ojobo';
$app_list_strings['day_list']['Friday'] = 'Ojo-Eti';
$app_list_strings['day_list']['Saturday'] = 'Ojo-Abameta';
$app_list_strings['day_list']['Sunday'] = 'Ojo-Aiku';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Leta';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Legal';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Iwon foto';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Landscape';


$app_list_strings['moduleList']['SurveyResponses'] = 'Esi iwadi';
$app_list_strings['moduleList']['Surveys'] = 'Awon iwadi';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Esi awon ibeere iwadi';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Ibere iwadi';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Awon asayan ibeere iwadi';
$app_list_strings['survey_status_list']['Draft'] = 'Akopamo';
$app_list_strings['survey_status_list']['Public'] = 'Gbangba';
$app_list_strings['survey_status_list']['Closed'] = 'Pade';
$app_list_strings['surveys_question_type']['Text'] = 'Oro';
$app_list_strings['surveys_question_type']['Textbox'] = 'Textbox';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Checkbox';
$app_list_strings['surveys_question_type']['Radio'] = 'Redio';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Dropdown';
$app_list_strings['surveys_question_type']['Multiselect'] = 'Multiselect';
$app_list_strings['surveys_question_type']['Matrix'] = 'Matrix';
$app_list_strings['surveys_question_type']['DateTime'] = 'DateTime';
$app_list_strings['surveys_question_type']['Date'] = 'Ọjọ';
$app_list_strings['surveys_question_type']['Scale'] = 'Aseye';
$app_list_strings['surveys_question_type']['Rating'] = 'Iwonsi';
$app_list_strings['surveys_matrix_options'][0] = 'Itelorun';
$app_list_strings['surveys_matrix_options'][1] = 'Neither Satisfied nor Dissatisfied';
$app_list_strings['surveys_matrix_options'][2] = 'Dissatisfied';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Igbiyanju ati wole ti won ti gba, won ti fi igbiyanju ati wole ranse';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Confirm opt in email sending failed';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Igbiyanju ati wole ti won ko ti gba, won ti fi igbiyanju ati wole ranse';
$app_strings['LBL_OPT_IN'] = 'Igbawole';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Confirmed Opted in';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Opted Out';
$app_strings['LBL_OPT_IN_INVALID'] = 'Aifẹsẹmulẹ';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Disabled',
    'opt-in' => 'Igbinyanju ati wole',
    'confirmed-opt-in' => 'Confirmed Opt In'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Not Opt In',
    'opt-in' => 'Igbinyanju ati wole',
    'confirmed-opt-in' => 'Confirmed Opt In'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'The confirm opt in email has been added to the email queue for %s email address(es). ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Ko le ṣe firanṣẹ imeeli si%s adirẹsi imeeli, nitori pe wọn ko ti wọle. ';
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
    'minute' => 'iseju',
    'hour' => 'wakati',
    'day' => 'ojo',
    'week' => 'awon ose',
    'month' => 'osu',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Search (new)',
    'UnifiedSearch' => 'Global Unified Search (legacy)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Personal',
    'shared' => 'Shared',
    'group' => 'Akojopo',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'Connected',
    'failed' => 'Kuna',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'Ni ilosiwaju',
    'success' => 'Aseyori',
    'warning' => 'Warning',
    'error' => 'Error',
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
$app_strings['LBL_CLICK_HERE'] = 'Kiliki ibi';
$app_strings['LBL_TO_CONTINUE'] = ' to continue.';
$app_strings['LBL_OPT_OUT'] = 'Opt Out';
$app_strings['LBL_INVALID_EMAIL'] = 'Aifẹsẹmulẹ';
$app_strings['LBL_PRIMARY'] = 'Akoko';
$app_strings['LBL_EMAIL_ADDRESS'] = 'Adiresi emaili';

$app_strings['IMAP_HANDLER_ERROR'] = 'Àṣìṣe: {error}; key was: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'Ó dára: test settings changed to "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Ìwádìí tí kò ṣiṣẹ́, lo "{var}" value.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Àṣìṣe tí a kò mọ̀ ṣẹlẹ̀, key "{key}" not saved.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Kò síbi tá a ti ṣàtúnṣe sí ìdánwò.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Kò sí ojútùú.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Kò ṣe é fi pamọ́.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Àṣìṣe tí a kò mọ̀';
$app_strings['LBL_SEARCH_TITLE']                   = 'Sawari';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Tẹ ohun tó ń wá sílẹ̀';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Sawari';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Sawari';
$app_strings['LBL_SEARCH_QUERY']                   = 'Ohun tó o wá jáde: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Results per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Ẹ̀rọ ìwádìí: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Total result(s): ';
$app_strings['LBL_SEARCH_PREV'] = 'Saaju';
$app_strings['LBL_SEARCH_NEXT'] = 'Lehin';
$app_strings['LBL_SEARCH_PAGE'] = 'Page ';
$app_strings['LBL_SEARCH_OF'] = ' of ';
$app_strings['LBL_INSIGHTS'] = 'Insights';
$app_strings['LBL_CHARTS'] = 'Charts';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Chart not found';
$app_strings['LBL_NO_DATA'] = 'Ko si Data';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Error occurred while fetching metadata';
$app_strings['LBL_TOTAL'] = 'Apapọ';
$app_strings['LBL_ACTIONS'] = 'Awọn iṣẹ';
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
$app_strings['LBL_NONE_OUTSTANDING'] = 'Kosi';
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
$app_strings['LBL_DEFAULT_TOTAL'] = 'Apapọ';
$app_strings['AOS_Contracts'] = 'Awon adehun';
$app_strings['AOS_Quotes'] = 'Isiro';
$app_strings['AOS_Invoices'] = 'Risiti';
$app_strings['LBL_PHOTO'] = 'Aworan';
$app_strings['LBL_CASE_UPDATES'] = 'Case Updates';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Case Update Submitted';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Seda';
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
$app_strings['LBL_START'] = 'Bere';
$app_strings['LBL_END'] = 'Ipari';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Bad config';


$app_strings['LBL_ACTION_SUCCESS'] = 'Action successful';

$app_strings['LBL_YES'] = 'Beeni';
$app_strings['LBL_NO'] = 'Rara';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Lati isale lo s\'oke';
$app_list_strings['sort_order']['desc'] = 'Lati oke wa sile';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_LINK_UNLINK'] = 'Link / Unlink';
$app_strings['LBL_SAVE'] = 'Fipamọ';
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
$app_strings['LBL_CREATE'] = "Seda";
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

$app_strings['LBL_KEY'] = 'Key';
$app_strings['LBL_VALUE'] = 'Value';
$app_strings['LBL_OPTIONAL'] = 'Optional';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Optional. Set to use a specific connection string';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Outbound Account';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Inbound Account';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'System Account';
$app_strings['LBL_FROM_SYSTEM'] = 'Send From System';
$app_strings['LBL_SIGNATURE'] = 'Signature';
$app_strings['LBL_NEW_NOTIFICATION'] = "You have {{context.unread}} new notifications";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Ti pari';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Completed With Failures';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Kuna';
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
$app_strings['LBL_MEDIUM'] = 'Aarin';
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
$app_strings['LBL_QUOTE'] = 'Isiro';
$app_strings['LBL_UNQUOTE'] = 'Unquote';
$app_strings['LBL_ALIGN'] = 'Align';
$app_strings['LBL_ALIGN_LEFT'] = 'Osi';
$app_strings['LBL_ALIGN_CENTER'] = 'Center';
$app_strings['LBL_ALIGN_RIGHT'] = 'Otun';
$app_strings['LBL_JUSTIFY'] = 'Justify';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'Text Direction: Left to Right';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'Text Direction: Right to Left';
$app_strings['LBL_CLEAR_FORMATTING'] = 'Clear Formatting';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'Unsubscribe Link';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'Indent Text Left';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'Indent Text Right';

// Day and Time labels
$app_strings['LBL_SUN'] = 'Ojo-Aiku';
$app_strings['LBL_MON'] = 'Ojo-Aje';
$app_strings['LBL_TUE'] = 'Ojo-Ishegun';
$app_strings['LBL_WED'] = 'Ojoru';
$app_strings['LBL_THU'] = 'Ojobo';
$app_strings['LBL_FRI'] = 'Ojo-Eti';
$app_strings['LBL_SAT'] = 'Ojo-Abameta';
$app_strings['LBL_ALL'] = 'Every Day';
$app_strings['LBL_EVERY'] = 'Every';
$app_strings['LBL_ON_THE'] = 'On the';
$app_strings['LBL_RANGE'] = 'si';
$app_strings['LBL_FROM'] = 'Lati';
$app_strings['LBL_AND'] = 'and';
$app_strings['LBL_MINS'] = 'Min';
$app_strings['LBL_MINUTES'] = 'iseju';
$app_strings['LBL_HOUR'] = 'wakati';
$app_strings['LBL_HOUR_SING'] = 'wakati';
$app_strings['LBL_OFTEN'] = 'As often as possible.';
$app_strings['LBL_MIN_MARK'] = 'minute mark';
$app_strings['LBL_INBOUND_EMAIL'] = 'Imeeli t\'on wole';

$app_strings['LBL_LEGEND'] = 'Legend';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'Email Marketing is not Un Scheduled cannot schedule';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'Incorrect record id';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'Test Entries Deleted.';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'Unable to retrieve Email Marketing ID';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'Error Deleting Test Entries. See logs for more info';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'Section key not defined';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'Does a Bounce Email exist?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'Is Outbound Email Connected?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'Eto';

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
$app_strings['LBL_INACTIVE'] = 'Aiṣiṣẹ';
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

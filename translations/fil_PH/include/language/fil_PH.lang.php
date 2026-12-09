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
    'language_pack_name' => 'Filipino (Philippines) - fil_PH',
    'moduleList' => array(
        'Home' => 'Home',
        'ResourceCalendar' => 'Ang kalendaryong mapagkukunan',
        'Contacts' => 'Mga Kontak',
        'Accounts' => 'Mga account',
        'Alerts' => 'Ang mga alerto',
        'Opportunities' => 'Mga oportunidad',
        'Cases' => 'Mga kaso',
        'Notes' => 'Mga tandaan',
        'Calls' => 'Mga tawag',
        'TemplateSectionLine' => 'Ang linya ng seksiyon ng template',
        'Calls_Reschedule' => 'Ang Tawag ay Binago ang Oras',
        'Emails' => 'Mga Email',
        'EAPM' => 'Ang EAPM',
        'Meetings' => 'Mga pagpupulong',
        'Tasks' => 'Mga gawain',
        'Calendar' => 'Kalendaryo',
        'Leads' => 'Ang mga naggagabay',
        'Currencies' => 'Mga Pera',
        'Activities' => 'Ang mga ginagawa',
        'Bugs' => 'Mga bug',
        'Feeds' => 'Ang RSS',
        'iFrames' => 'Aking mga site',
        'TimePeriods' => 'Mga itinakdang oras',
        'ContractTypes' => 'Mga uri ng kontrata',
        'Schedulers' => 'Mga Iskedyul',
        'Project' => 'Mga proyekto',
        'ProjectTask' => 'Mga gawain sa Proyekto',
        'Campaigns' => 'Kampanya',
        'CampaignLog' => 'Ang Kampanya ay Log',
        'Documents' => 'Ang Mga dokumento',
        'DocumentRevisions' => 'Rebisyon ng mga dokumento',
        'Connectors' => 'Ang mga konektor',
        'Roles' => 'Mga tungkulin',
        'Notifications' => 'Notipikasyon',
        'Sync' => 'Sync',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'Ang mga gumagamit',
        'Employees' => 'Mga Empleyado',
        'Administration' => 'Ang pangangasiwa',
        'ACLRoles' => 'Mga tungkulin',
        'InboundEmail' => 'Inbound Email Accounts',
        'Releases' => 'Mga Nabitawan',
        'Prospects' => 'Mga target',
        'Queues' => 'Ang Mga pila',
        'EmailMarketing' => 'Ang Email Maketing',
        'EmailTemplates' => 'Ang mga template sa email',
        'ProspectLists' => 'Ang mga target sa mga talaan',
        'SavedSearch' => 'I-seyb ang mga paghahanap',
        'UpgradeWizard' => 'Ang wizard ay i-upgrade',
        'Trackers' => 'Ang mga tracker',
        'TrackerSessions' => 'Ang mga sesyon ng tracker',
        'TrackerQueries' => 'Ang mga query ng tracker',
        'FAQ' => 'FAQ',
        'Newsletters' => 'Ang mga bagong sulat',
        'SugarFeed' => 'SuiteCRM Feed',
        'SugarFavorites' => 'Ang mga paborito ng SuiteCRM',

        'OAuthKeys' => 'Ang mga susi ng mamimili sa OAuth',
        'OAuthTokens' => 'Ang mga token ng OAuth',
        'OAuth2Clients' => 'Ang mga kliyente ng OAuth',
        'OAuth2Tokens' => 'Ang mga token ng OAuth',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Tirahan',
        'Dashboard' => 'Dashboard',
        'Contacts' => 'Kontak',
        'Accounts' => 'Ang akawnt',
        'Opportunities' => 'Oportunidad',
        'Cases' => 'Ang kaso',
        'Notes' => 'Tandaan',
        'Calls' => 'Tawag',
        'Emails' => 'Ang email',
        'EmailTemplates' => 'Ang template ng email',
        'Meetings' => 'Ang Pagpupulong',
        'Tasks' => 'Tunkulin',
        'Calendar' => 'Kalendaryo',
        'Leads' => 'Ang humantong',
        'Activities' => 'Aktibidad',
        'History' => 'Kasaysayan',
        'Bugs' => 'Bug',
        'KBDocuments' => 'KBdokumento',
        'Feeds' => 'Ang RSS',
        'iFrames' => 'Aking mga site',
        'TimePeriods' => 'Ang haba ng oras',
        'Project' => 'Ang proyekto',
        'ProjectTask' => 'Ang gawain sa proyekto',
        'Prospects' => 'Ang target',
        'Campaigns' => 'Ang kampanya',
        'Documents' => 'Dokumento',
        'Sync' => 'Sync',
        'Users' => 'Gumagamit',
        'SugarFavorites' => 'Ang mga paborito ng SuiteCRM',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Oo',
        '2' => 'Hindi',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Analyst',
        'Competitor' => 'Ang katunggali',
        'Customer' => 'Mga kustomer',
        'Integrator' => 'Integrasyon',
        'Investor' => 'Kapitalista',
        'Partner' => 'Kasama',
        'Press' => 'Pindutin',
        'Prospect' => 'Ang pag-asa',
        'Reseller' => 'I-reseller',
        'Other' => 'At iba pa',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'Kasuutan',
        'Banking' => 'Pagbabangko',
        'Biotechnology' => 'Biotechnology',
        'Chemicals' => 'Ang mga Kemikal',
        'Communications' => 'Ang mga Komunikasyon',
        'Construction' => 'Konstruksiyon',
        'Consulting' => 'Pagkonsulta',
        'Education' => 'Edukasyon',
        'Electronics' => 'Ang Mga Elektronik',
        'Energy' => 'Enerhiya',
        'Engineering' => 'Inhinyero',
        'Entertainment' => 'Aliwan',
        'Environmental' => 'Kapaligiran',
        'Finance' => 'Pananalapi',
        'Government' => 'Gobyerno',
        'Healthcare' => 'Pangangalagang pangkalusugan',
        'Hospitality' => 'Kagandahang-loob',
        'Insurance' => 'Seguro',
        'Machinery' => 'Makinarya',
        'Manufacturing' => 'Pagmamanupaktura',
        'Media' => 'Medya',
        'Not For Profit' => 'Hindi para sa kapakinabangan',
        'Recreation' => 'Libangan',
        'Retail' => 'Tingian',
        'Shipping' => 'Pagpapadala',
        'Technology' => 'Teknolohiya',
        'Telecommunications' => 'Telekomunikasyon',
        'Transportation' => 'Transportasyon',
        'Utilities' => 'Mga Utility',
        'Other' => 'At iba pa',
    ),
    'lead_source_default_key' => 'Binuo sa sarili',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Malamig na tawag',
        'Existing Customer' => 'Umiiral na mga Customer',
        'Self Generated' => 'Binuo sa sarili',
        'Employee' => 'Empleyado',
        'Partner' => 'Kasama',
        'Public Relations' => 'Pakikipag-ugnayan sa mga',
        'Direct Mail' => 'Direkta ang mail',
        'Conference' => 'Kumperensya',
        'Trade Show' => 'Ang trade ay ipakita',
        'Web Site' => 'Ang web site',
        'Word of mouth' => 'Ang bali-balita',
        'Email' => 'Ang email',
        'Campaign' => 'Ang kampanya',
        'Other' => 'At iba pa',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Ang umiiral na negosyo',
        'New Business' => 'Ang bagong negosyo',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Kita',
        'Investment' => 'Pamumuhunan',
        'Expected_Revenue' => 'Ang kita na inaasahan',
        'Budget' => 'Badyet',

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
    'opportunity_relationship_type_default_key' => 'Pangunahing gumagawa ng desisyon',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Ang desisyon ng pangunahing paggawa',
        'Business Decision Maker' => 'Ang disisyon ng paggawa sa negosyo',
        'Business Evaluator' => 'Ang evaluator ng negosyo',
        'Technical Decision Maker' => 'Ang disisyon ng tagagawa sa teknikal',
        'Technical Evaluator' => 'Ang evaluator ng teknikal',
        'Executive Sponsor' => 'Ehekutibong Sponsor',
        'Influencer' => 'Ang taga impluwensya',
        'Other' => 'At iba pa',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Ang kontakt na pangunahin',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Ang kontakt na pangunahin',
        'Alternate Contact' => 'Ang kahaliling kontak',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'Net 15',
        'Net 30' => 'Net 30',
    ),
    'sales_stage_default_key' => 'Nagpapag-asa',
    'sales_stage_dom' => array(
        'Prospecting' => 'Ang pag-asa',
        'Qualification' => 'Kwalipikasyon',
        'Needs Analysis' => 'Nangangailangan ng pagsusuri',
        'Value Proposition' => 'Ang halaga ng panukala',
        'Id. Decision Makers' => 'Ang pagkilala sa mga paggawa ng disisyon',
        'Perception Analysis' => 'Pananaw sa Pagsusuri',
        'Proposal/Price Quote' => 'Panukala/Presyong sipi',
        'Negotiation/Review' => 'Negosasyon/Pagsusuri',
        'Closed Won' => 'Sarado na nanalo',
        'Closed Lost' => 'Sarado na nawala',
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
        'Call' => 'Tawag',
        'Meeting' => 'Ang Pagpupulong',
        'Task' => 'Tunkulin',
        'Email' => 'Ang email',
        'Note' => 'Tandaan',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'G.',
        'Ms.' => 'Bb.',
        'Mrs.' => 'Gng.',
        'Miss' => 'Binibini',
        'Dr.' => 'Dr.',
        'Prof.' => 'Prof.',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Pretty URL (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 minuto bago',
        300 => '5 minuto bago',
        600 => '10 minuto bago',
        900 => '15 minuto bago',
        1800 => '30 minuto bago',
        3600 => '1 oras bago',
        7200 => '2 oras bago',
        10800 => '3 oras bago',
        18000 => '5 oras bago',
        86400 => 'Isang araw bago',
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
        3600 => 'Isang oras',
        7200 => 'Dalawang oras',
        10800 => 'Tatlong oras',
        18000 => '5 hours',
        86400 => 'Isang araw',
    ),

    'task_priority_default' => 'Katamtaman',
    'task_priority_dom' => array(
        'High' => 'Mataas',
        'Medium' => 'Katamtaman',
        'Low' => 'Mababa',
    ),
    'task_status_default' => 'Hindi sinimulan',
    'task_status_dom' => array(
        'Not Started' => 'Hindi sinimulan',
        'In Progress' => 'Isinasagawa',
        'Completed' => 'Kumpleto',
        'Pending Input' => 'Input ng Nakabinbin',
        'Deferred' => 'Pinagpaliban',
    ),
    'meeting_status_default' => 'Binalak',
    'meeting_status_dom' => array(
        'Planned' => 'Binalak',
        'Held' => 'Ginanap',
        'Not Held' => 'Hindi ginanap',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'Webex',
    ),
    'meeting_type_dom' => array(
        'Other' => 'At iba pa',
        'Sugar' => 'SuiteCRM',
    ),
    'call_status_default' => 'Binalak',
    'call_status_dom' => array(
        'Planned' => 'Binalak',
        'Held' => 'Ginanap',
        'Not Held' => 'Hindi ginanap',
    ),
    'call_direction_default' => 'I-papalabas',
    'call_direction_dom' => array(
        'Inbound' => 'I-papasok',
        'Outbound' => 'I-papalabas',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'Bago',
        'Assigned' => 'Inatasan',
        'In Process' => 'Nag Proseso',
        'Converted' => 'Naka-convert',
        'Recycled' => 'Resikulo',
        'Dead' => 'Patay',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'Mataas',
        'P2' => 'Katamtaman',
        'P3' => 'Mababa',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Regular na gumagamit',
        'Administrator' => 'Administrator',
    ),
    'user_status_dom' => array(
        'Active' => 'Aktibo',
        'Inactive' => 'Hindi aktibo',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'Email kowd',
    ),
    'employee_status_dom' => array(
        'Active' => 'Aktibo',
        'Terminated' => 'Tinapos na',
        'Leave of Absence' => 'Umalis ng kawalan',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'MSN',
        'Yahoo!' => 'Yahoo!',
        'AOL' => 'AOL',
    ),
    'project_task_priority_options' => array(
        'High' => 'Mataas',
        'Medium' => 'Katamtaman',
        'Low' => 'Low',
    ),
    'project_task_priority_default' => 'Katamtaman',

    'project_task_status_options' => array(
        'Not Started' => 'Hindi sinimulan',
        'In Progress' => 'Isinasagawa',
        'Completed' => 'Kumpleto',
        'Pending Input' => 'Input ng Nakabinbin',
        'Deferred' => 'Pinagpaliban',
    ),
    'project_task_utilization_options' => array(
        '0' => 'wala',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => 'Isang daan',
    ),

    'project_status_dom' => array(
        'Draft' => 'Ang draft',
        'In Review' => 'Na sa pagsusuri',
        'Underway' => 'Isinasagawa',
        'On_Hold' => 'Sa hawak',
        'Completed' => 'Kumpleto',
    ),
    'project_status_default' => 'Ang draft',

    'project_duration_units_dom' => array(
        'Days' => 'Mga araw',
        'Hours' => 'Mga oras',
    ),

    'activity_status_type_dom' => array(
        '' => '– Wala –',
        'active' => 'Aktibo',
        'inactive' => 'Hindi aktibo',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Mga account',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Ang akawnt',
        'Opportunities' => 'Oportunidad',
        'Cases' => 'Ang kaso',
        'Leads' => 'Ang humantong',
        'Contacts' => 'Kontak', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Bug',
        'Project' => 'Ang proyekto',

        'Prospects' => 'Ang target',
        'ProjectTask' => 'Ang gawain sa proyekto',

        'Tasks' => 'Tunkulin',

        'AOS_Contracts' => 'Kontrata',
        'AOS_Invoices' => 'Invoice',
        'AOS_Quotes' => 'Kowt',
        'AOS_Products' => 'Produkto',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Ang akawnt',
        'Contacts' => 'Kontak',
        'Opportunities' => 'Oportunidad',
        'Campaigns' => 'Ang kampanya',
        'Tasks' => 'Tunkulin',
        'Emails' => 'Ang email',

        'Bugs' => 'Bug',
        'Project' => 'Ang proyekto',
        'ProjectTask' => 'Ang gawain sa proyekto',
        'Prospects' => 'Ang target',
        'Cases' => 'Ang kaso',
        'Leads' => 'Ang humantong',

        'Meetings' => 'Ang Pagpupulong',
        'Calls' => 'Tawag',

        'AOS_Contracts' => 'Kontrata',
        'AOS_Invoices' => 'Invoice',
        'AOS_Quotes' => 'Kowt',
        'AOS_Products' => 'Produkto',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Ang akawnt',
        'Contacts' => 'Kontak',
        'Tasks' => 'Tunkulin',
        'Opportunities' => 'Oportunidad',

        'Bugs' => 'Bug',
        'Cases' => 'Ang kaso',
        'Leads' => 'Ang humantong',

        'Project' => 'Ang proyekto',
        'ProjectTask' => 'Ang gawain sa proyekto',

        'Prospects' => 'Ang target',

        'AOS_Contracts' => 'Kontrata',
        'AOS_Invoices' => 'Invoice',
        'AOS_Quotes' => 'Kowt',
        'AOS_Products' => 'Produkto',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Siping-banggit',
        'AOS_Invoices' => 'Ang mga invoice',
        'AOS_Contracts' => 'Mga kontrata',
    ),
    'issue_priority_default_key' => 'Katamtaman',
    'issue_priority_dom' => array(
        'Urgent' => 'Madalian',
        'High' => 'Mataas',
        'Medium' => 'Katamtaman',
        'Low' => 'Mababa',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Tanggapin apa saja',
        'Duplicate' => 'Kopyahin',
        'Closed' => 'Pagsara',
        'Out of Date' => 'Paso',
        'Invalid' => 'Hindi wastong',
    ),

    'issue_status_default_key' => 'Bago',
    'issue_status_dom' => array(
        'New' => 'Bago',
        'Assigned' => 'Inatasan',
        'Closed' => 'Pagsara',
        'Pending' => 'Naghihintay',
        'Rejected' => 'Tinanggihan',
    ),

    'bug_priority_default_key' => 'Katamtaman',
    'bug_priority_dom' => array(
        'Urgent' => 'Madalian',
        'High' => 'Mataas',
        'Medium' => 'Katamtaman',
        'Low' => 'Mababa',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Tanggapin apa saja',
        'Duplicate' => 'Kopyahin',
        'Fixed' => 'Naayos na',
        'Out of Date' => 'Paso',
        'Invalid' => 'Hindi wastong',
        'Later' => 'Mamaya',
    ),
    'bug_status_default_key' => 'Bago',
    'bug_status_dom' => array(
        'New' => 'Bago',
        'Assigned' => 'Inatasan',
        'Closed' => 'Pagsara',
        'Pending' => 'Naghihintay',
        'Rejected' => 'Tinanggihan',
    ),
    'bug_type_default_key' => 'Bug',
    'bug_type_dom' => array(
        'Defect' => 'Depekto',
        'Feature' => 'Tampok',
    ),
    'case_type_dom' => array(
        'Administration' => 'Ang pangangasiwa',
        'Product' => 'Produkto',
        'User' => 'Gumagamit',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Panloob',
        'Forum' => 'Porum',
        'Web' => 'Web',
        'InboundEmail' => 'Ang email',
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
        'Accounts' => 'Mga account',
        'Activities' => 'Ang mga ginagawa',
        'Bugs' => 'Ang mga bug',
        'Calendar' => 'Kalendaryo',
        'Calls' => 'Ang mga tawag',
        'Campaigns' => 'Kampanya',
        'Cases' => 'Mga kaso',
        'Contacts' => 'Mga Kontak',
        'Currencies' => 'Mga Pera',
        'Dashboard' => 'Dashboard',
        'Documents' => 'Ang Mga dokumento',
        'Emails' => 'Ang mga Email',
        'Feeds' => 'Pinakain',
        'Forecasts' => 'Ang mga pagtataya',
        'Help' => 'Tulong',
        'Home' => 'Tirahan',
        'Leads' => 'Ang mga naggagabay',
        'Meetings' => 'Ang mga pagpupulong',
        'Notes' => 'Mga tandaan',
        'Opportunities' => 'Mga oportunidad',
        'Outlook Plugin' => 'Outlook Plugin',
        'Projects' => 'Mga proyekto',
        'Quotes' => 'Siping-banggit',
        'Releases' => 'Mga Nabitawan',
        'RSS' => 'Ang RSS',
        'Studio' => 'Ang studyo',
        'Upgrade' => 'I-upgrade',
        'Users' => 'Ang mga gumagamit',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Pagpaplano',
        'Active' => 'Aktibo',
        'Inactive' => 'Hindi aktibo',
        'Complete' => 'Kumpleto',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Ang mga telesale',
        'Mail' => 'Ang mail',
        'Email' => 'Ang email',
        'Print' => 'I-print',
        'Web' => 'Web',
        'Radio' => 'Radyo',
        'Television' => 'Telebisyon',
        'NewsLetter' => 'Bagong sulat',
        'Survey' => 'Pag-aaral',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Lingguhan',
        'Monthly' => 'Buwanang',
        'Quarterly' => 'Kada tatlong buwan',
        'Annually' => 'Taun-taon',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'Enero',
        '2' => 'Pebrero',
        '3' => 'Marso',
        '4' => 'Abril',
        '5' => 'Mayo',
        '6' => 'Hunyo',
        '7' => 'Hulyo',
        '8' => 'Agosto',
        '9' => 'Setyembre',
        '10' => 'Oktubre',
        '11' => 'Nobyembre',
        '12' => 'Disyembre',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'Enero',
        '2' => 'Pebrero',
        '3' => 'Marso',
        '4' => 'Abril',
        '5' => 'Mayo',
        '6' => 'Hunyo',
        '7' => 'Hulyo',
        '8' => 'Agosto',
        '9' => 'Setyembre',
        '10' => 'Oktubre',
        '11' => 'Nobyembre',
        '12' => 'Desyembre',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Linggo',
        '2' => 'Lunes',
        '3' => 'Martes',
        '4' => 'Miyerkules',
        '5' => 'Huwebes',
        '6' => 'Biyernes',
        '7' => 'Sabado',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Linggo',
        '2' => 'Lunes',
        '3' => 'Martes',
        '4' => 'Miyerkules',
        '5' => 'Huwebes',
        '6' => 'Biyernes',
        '7' => 'Sabado',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'am',
        'pm' => 'pm',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'AM',
        'PM' => 'PM',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Personalidad',
        'group' => 'Grupo',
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
        'personal' => 'Personalidad',
        'group' => 'Grupo',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Personalidad',
        'group' => 'Grupo',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Naghihintay',
        'running' => 'Ang tumatakbo',
        'failed' => 'Nabigo',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Kumpleto'
    ],

    'dom_processes_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Naghihintay',
        'running' => 'Ang tumatakbo',
        'failed' => 'Nabigo',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Kumpleto'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'Queueing',
        'processing' => 'Nasaproseso',
        'finalizing' => 'Finalizing',
        'completed' => 'Kumpleto',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'Personalidad',
        'group' => 'Grupo',
        'system' => 'Sistema',
        'system-override' => 'System Override',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Aktibo',
        'Inactive' => 'Hindi aktibo',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Multi Word Search',
      'single' => 'Single Word Search',
    ],

    'dom_email_types' => array(
        'out' => 'Nagpadala',
        'archived' => 'Ang naka-archive',
        'draft' => 'Ang draft',
        'inbound' => 'I-papasok',
        'campaign' => 'Ang kampanya',
    ),
    'dom_email_status' => array(
        'archived' => 'Ang naka-archived',
        'closed' => 'Pagsara',
        'draft' => 'Sa draft',
        'read' => 'Basahin',
        'replied' => 'Ang sumagot',
        'sent' => 'Nagpadala',
        'send_error' => 'Ang mali ay ipinadala',
        'unread' => 'Di pa nabasa',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Ang naka-archived',
    ),

    'dom_email_server_type' => array(
        '' => '– Wala –',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '– Wala –',
        'createcase' => 'Lumikha ng kaso',
        'bounce' => 'Tumalbog ang hinahawakan',
    ),
    'dom_email_distribution' => array(
        '' => '– Wala –',
        'direct' => 'Direktang ibigay sa',
        'roundRobin' => 'Ikot- Robin',
        'leastBusy' => 'Hindi gaanong abala',
    ),
    'dom_email_errors' => array(
        1 => 'Pumili lng ng isang manggagamit kung derektang nkalaang aytems.',
        2 => 'Kailangan mong mag-assign ng nka-check ng mga item kapag tuwirang pag-aatas ng mga item.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Oo',
        'bool_false' => 'Hindi',
    ),
    'dom_int_bool' => array(
        1 => 'Oo',
        0 => 'Hindi',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Oo',
        '0' => 'Hindi',
    ),
    'dom_switch_bool' => array(
        'on' => 'Oo',
        'off' => 'Hindi',
        '' => 'Hindi',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'Ang email ng kliyente sa SuiteCRM',
        'mailto' => 'Ang panlabas na email ng kliyente',
    ),

    'dom_editor_type' => array(
        'none' => 'Direkta sa HTML',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Ang pormat ng email ay default',
        'html' => 'HTML Email',
        'plain' => 'Ang payak na text sa email',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Ang nakalipas na tumakbong oras, Hindi napatupad',
        'ready' => 'Handa',
        'in progress' => 'Isinasagawa',
        'failed' => 'Nabigo',
        'completed' => 'Kumpleto',
        'no curl' => 'Hindi tumatakbo: Walang magagamit na cURL',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Aktibo',
        'Inactive' => 'Hindi aktibo',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Mga minuto',
        'hour' => 'Mga oras',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Ang kalakalan',
        'Knowledege Base' => 'Kaalaman Base',
        'Sales' => 'Ang mga Benta',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Ang naka-archived',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'Panggarantiya sa marketing',
        'Product Brochures' => 'Mga polyeto ng produkto',
        'FAQ' => 'FAQ',
    ),

    'document_status_dom' => array(
        'Active' => 'Aktibo',
        'Draft' => 'Ang draft',
        'FAQ' => 'FAQ',
        'Expired' => 'Pagkawalangbisa',
        'Under Review' => 'Nasa ilalim ng pagsusuri',
        'Pending' => 'Naghihintay',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Pagsamahin ang Mail',
        'eula' => 'EULA',
        'nda' => 'NDA',
        'license' => 'Ang kasunduan sa lisensya',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Tanggapin',
        'decline' => 'Tanggihan',
        'tentative' => 'Pansamantalang',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Tanggapin apa saja',
        'decline' => 'Tinanggihan',
        'tentative' => 'Pansamantalang',
        'none' => 'Wala',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => 'labing lima',
        '30' => '30',
        '45' => 'apatnapu\'t lima',
    ),
    'repeat_type_dom' => array(
        '' => 'Wala',
        'Daily' => 'Araw-araw',
        'Weekly' => 'Lingguhan',
        'Monthly' => 'Buwanang',
        'Yearly' => 'Taunan',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => '(mga) araw',
        'Weekly' => '(mga) linggo',
        'Monthly' => 'buwan(mga)',
        'Yearly' => 'taon(mga)',
    ),

    'duration_dom' => array(
        '' => 'Wala',
        '900' => 'Labing limang minuto',
        '1800' => '30 minuto',
        '2700' => 'apat naput limang minuto',
        '3600' => 'Isang oras',
        '5400' => '1.5 na oras',
        '7200' => 'Dalawang oras',
        '10800' => 'Tatlong oras',
        '21600' => 'Anim na oras',
        '86400' => 'Isang araw',
        '172800' => 'Dalawang araw',
        '259200' => 'Tatlong araw',
        '604800' => 'Isang linggo',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Default ',
        'seed' => 'Binhi',
        'exempt_domain' => 'Listahan ng panunupil - sa pamamagitan ng Domain',
        'exempt_address' => 'Pagpigil ng listahan sa pamamagitan ng email Address',
        'exempt' => 'Pagpigil ng listahan sa pamamagitan ng Id',
        'test' => 'Pagsusulit',
    ),

    'email_settings_num_dom' => array(
        '10' => 'Sampu',
        '20' => 'bente',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Aktibo',
        'draft' => 'Ang draft',
        'scheduled' => 'Naka-iskedyul',
        'pending_send' => 'Pending Send',
        'aborted' => 'Aborted',
        'sending' => 'Sending',
        'sent' => 'Nagpadala',
        'paused' => 'Paused',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Prevent sending to duplicate records and email addresses',
        'record' => 'Prevent sending to duplicate records',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'Hindi sinimulan',
        'in_progress' => 'Isinasagawa',
        'finished' => 'Natapos',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legacy',
        'marketing' => 'Ang kalakalan',
        'survey' => 'Pag-aaral',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'Tumalbog ang mensahe, iba pa',
        'invalid email' => 'Tumalbog ang mensahe, Di wastong Email',
        'link' => 'Mag click sa pamamagitan ng link',
        'viewed' => 'Tinignan ang mensahe',
        'removed' => 'Sumali sa labas',
        'lead' => 'Humantong sa nilikha',
        'contact' => 'Koneksyon ay nalikha',
        'blocked' => 'Pinigilan sa pamamagitan ng address o domain',
        'Survey' => 'Survey answered',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Mga Kontak',
        'Users' => 'Ang mga gumagamit',
        'Prospects' => 'Ang Mga target',
        'Leads' => 'Ang mga naggagabay',
        'Accounts' => 'Mga account',
    ),
    'merge_operators_dom' => array(
        'like' => 'Ang mga Naglalaman',
        'exact' => 'Eksakto',
        'start' => 'May mga nagsisimula',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Oo',
        'false' => 'Hindi',
        'required' => 'Kinakailangan',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Huwag paganahin',
        1 => 'Paganahin',
        2 => 'Ang salaan',
        3 => 'Default selected filter',
        4 => 'Only filter',
    ),

    'projects_priority_options' => array(
        'high' => 'Mataas',
        'medium' => 'Katamtaman',
        'low' => 'Mababa',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Hindi sinimulan',
        'inprogress' => 'Isinasagawa',
        'completed' => 'Kumpleto',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Ang legend ay palawakin',
        'collapselegend' => 'Ang pagbagsak ng legend',
        'clickfordrilldown' => 'I-click para sa drilldown',
        'detailview' => 'Ang mga detalye ay higit pa...',
        'piechart' => 'Ang pie tsart',
        'groupchart' => 'Tsart ng grupo',
        'stackedchart' => 'Ang tsart ay isinalansan',
        'barchart' => 'Ang bar tsart',
        'horizontalbarchart' => 'Ang bar tsart ay pahalang',
        'linechart' => 'Ang linya ng tsart',
        'noData' => 'Ang data ay hindi magagamit',
        'print' => 'I-print',
        'pieWedgeName' => 'ang mga bahagi',
    ),
    'release_status_dom' => array(
        'Active' => 'Aktibo',
        'Inactive' => 'Hindi aktibo',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Nag-iisang Sipi (&#39;)',
        '"' => 'Dobleng Sipi (&#34;)',
        '' => 'Wala',
        'other' => 'Iba pa:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '.',
        ':' => ':',
        '|' => '|',
        'other' => 'Iba pa:',
    ),
    'link_target_dom' => array(
        '_blank' => 'Ang bagong window',
        '_self' => 'Ang parehong window',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Huwag i-aouto-refresh',
        '30' => 'Mga Kada tatlumpong segundo',
        '60' => 'Ang Bawat isang minuto',
        '180' => 'Ang Bawat tatlong minuto',
        '300' => 'Mga Kada limang minuto',
        '600' => 'Kada sampung minuto',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Hindi kailanman',
        '30' => 'Mga Kada tatlumpong segundo',
        '60' => 'Ang Bawat isang minuto',
        '180' => 'Ang Bawat tatlong minuto',
        '300' => 'Mga Kada limang minuto',
        '600' => 'Mga Kada sampung minuto',
    ),
    'date_range_search_dom' => array(
        '=' => 'Ang mga Katumbas',
        'not_equal' => 'Hindi sa',
        'greater_than' => 'Pagkatapos',
        'less_than' => 'Bago',
        'last_7_days' => 'Pagkatapos ng pitong araw',
        'next_7_days' => 'Susunod na pitong araw',
        'last_30_days' => 'Mga huling tatlumpong araw',
        'next_30_days' => 'Susunod na 30 araw',
        'last_month' => 'Noong nakaraang buwan',
        'this_month' => 'Sa buwang ito',
        'next_month' => 'Sa susunod na buwan',
        'last_year' => 'Noong nakaraang taon',
        'this_year' => 'Sa taong ito',
        'next_year' => 'Sunod na Taon',
        'between' => 'Nasa pagitan ng',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Ang mga Katumbas',
        'not_equal' => 'Hindi tumumbas',
        'greater_than' => 'Mas malaki kaysa',
        'greater_than_equals' => 'Mas malaki o katumbas ng',
        'less_than' => 'Mas mababa sa',
        'less_than_equals' => 'Mas mababa sa o katumbas ng',
        'between' => 'Nasa pagitan ng',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Kopya',
        'move' => 'Ilipat',
        'donothing' => 'Walang gawin',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Results',
    'ERR_SEARCH_INVALID_QUERY' => 'An error has occurred while performing the search. Your query syntax might not be valid.',
    'ERR_SEARCH_NO_RESULTS' => 'No results matching your search criteria. Try broadening your search.',
    'LBL_SEARCH_PERFORMED_IN' => 'Search performed in',
    'LBL_EMAIL_CODE' => 'Ang kowd ng email:',
    'LBL_SEND' => 'Ang Pinadala',
    'LBL_SEND_BUTTON_TITLE' => 'Ang Pinadala',
    'LBL_LOGOUT' => 'I-logout',
    'LBL_LOGOUT_SUCCESS' => 'Logout Success',
    'LBL_LOGGED_OUT_MESSAGE' => 'You have been logged out',
    'LBL_LOGIN_AGAIN' => 'To login again ',
    'LBL_TOUR_NEXT' => 'Susunod',
    'LBL_TOUR_SKIP' => 'Laktawan',
    'LBL_TOUR_BACK' => 'Bumalik',
    'LBL_TOUR_TAKE_TOUR' => 'Kunin ang tour',
    'LBL_MOREDETAIL' => 'Ang higit pa na detalye', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'I-edit ang inline', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'Tingnan', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Ang salaan', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Idagdag', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Idagdag ang email address', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Itago/Ipakita', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Tanggalin', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Malinaw', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'ang vCard', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Tanggalin', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Alisin ang email address', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'I-out ang Opt',
    'LBL_ID_FF_INVALID' => 'Ang ginawa ay di-wasto',
    'LBL_ADD' => 'Idagdag', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Ang logo ng kumpanya', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Ang mga konektor popup',
    'LBL_CLOSEINLINE' => 'Ang pagsasara',
    'LBL_VIEWINLINE' => 'Tingnan',
    'LBL_INFOINLINE' => 'Ang impormasyon',
    'LBL_PRINT' => 'I-print',
    'LBL_HELP' => 'Tulong',
    'LBL_ID_FF_SELECT' => 'Piliin',
    'DEFAULT' => 'Pangunahin',
    'LBL_SORT' => 'Ayusin ang pagkakasunod-sunod',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Paganahin ng SMTP sa SSL O TLS?',
    'LBL_NO_ACTION' => 'Sa pamamagitan ng pangalang iyon walang pagkilos:%s',
    'LBL_NO_SHORTCUT_MENU' => 'Ang magagamit ay walang mga aksyon.',
    'LBL_NO_DATA' => 'Walang data',

    'LBL_ROUTING_FLAGGED' => 'i-set ang watawat',
    'LBL_ROUTING_TO' => 'sa',
    'LBL_ROUTING_TO_ADDRESS' => 'sa address',
    'LBL_ROUTING_WITH_TEMPLATE' => 'may template',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Ang rekord na ito ay kasalukuyang naglalaman ng mga halaga sa mga patlang ng telepono sa opisina at address. Upang i-overwrite ang mga halagang ito kasama ang sumusunod na opisina ng telepono at address ng akawnt na iyong pinili, pindutin ang "ok". Upang panatilihin ang mga kasalukuyang halaga, pindutin ang "kanselahin".',
    'LBL_DROP_HERE' => '[Dito i-drop]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'I-prefill ang Gmail&#153; ng mga default',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Ang pangalan',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Ang pagpapalabas ng mail sa mga katangian ng server',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'Ang Password ng SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'Ang port ng SMTTP',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'Ang server ng SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'Ang username ng SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Default',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Babala: Nawawala ang username at password para sa mga papalabas na mail akawnt.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Please set an External OAuth Connection.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Warning: A password has not been set.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Warning: Missing credentials',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'I-set up ang mga mail akawnt upang tingnan ang mga paparating na email mula sa iyong mga email akawnt.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Magbigay impormasyon sa SMTP mail server ng gamitin para sa pagpapalabas ng email sa mail akawnt.',
    'ERR_TIMEOUT' => "Pwersahang kabiguang sa timeout",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Tapos na',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Malinaw',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Para Kay: ',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Cc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Bcc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'Sa/Cc/Bcc',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'E-mail address',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'I-filter',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Ang pangalan',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Walang mga address ang natagpuan',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'I-seyb at maglagay sa address book',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Ang mga tagatanggap ng email ay piliin',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Ang libro ng address',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Babala! Ang papalabas na akawnt na sinusubukan mong tanggalin ay nauugnay sa isang umiiral na inbound ng akawnt. Sigurado kaba na gusto mong ipagpatuloy?',
    'LBL_EMAIL_ADDRESSES' => 'Ang mga email address',
    'LBL_EMAIL' => 'Ang email',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'E-mail address',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'Iyong nakumpirma na napili ang iyong email address sa: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Ang email adress ay hindi makumpirma',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'I-import sa SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Ang pagtatalaga',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Nakalakip',
    'LBL_EMAIL_ATTACHMENT' => 'Nakalakip',
    'LBL_EMAIL_ATTACHMENTS' => 'Galing sa loka na sistema',
    'LBL_EMAIL_ATTACHMENTS2' => 'Mula sa mga dokumento ng SuiteCRM',
    'LBL_EMAIL_ATTACHMENTS3' => 'Ang Mga Attachment ng Template',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Ang payl',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Dokumento',
    'LBL_EMAIL_BCC' => 'BCC',
    'LBL_EMAIL_CANCEL' => 'Kanselahin',
    'LBL_EMAIL_CC' => 'CC',
    'LBL_EMAIL_CHARSET' => 'I-set ang karakter',
    'LBL_EMAIL_CHECK' => 'Tignan ang mail',
    'LBL_EMAIL_CHECKING_NEW' => 'Sinusuri para sa bagong email',
    'LBL_EMAIL_CHECKING_DESC' => 'Isang saglit pakiusap... <br><br>kung ito ay ang unang tseke para sa mail akawnt, Sa ilang oras maaaring tumagal.',
    'LBL_EMAIL_CLOSE' => 'Ang pagsasara',
    'LBL_EMAIL_COFFEE_BREAK' => 'Sinusuri para sa bagong email. <br><br>ang mga malalaking mail akawnt ay maaaring tumagal ng isang malaking oras.',

    'LBL_EMAIL_COMPOSE' => 'Ang email',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Pakiusap ipasok ang (mga) tatanggapin para sa email na ito.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Ang katawan nitong email ay walang laman. Magpadala pa rin?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Ang email na ito ay walang paksa. Magpadala pa rin?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(walang paksa)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Pakiusap magpasok ng wastong email sa address para sa, CC and BCC ng mga patlang',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Itapon itong email?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Sigurado kaba na gusto mong burahin itong lagda?',

    'LBL_EMAIL_SENT_SUCCESS' => 'Magpadala ng email',

    'LBL_EMAIL_CREATE_NEW' => '--lumikha sa seyb--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Maramihan',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Walang laman',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Naipadala sa petsa ng nagpadala',
    'LBL_EMAIL_DATE_TODAY' => 'Sa araw na ito',
    'LBL_EMAIL_DELETE' => 'Tanggalin',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Ang mga minsahe ay napiling tanggalin?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Ang email ay matagumpay na natanggal.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Nagtatanggal ng mga mensahe',
    'LBL_EMAIL_DETAILS' => 'Mga detalye',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Tanging pangunahing address ay gagamitin kapag nagtatrabaho sa mga kontak.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Ang pag-alis ng basura',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Ang pagtanggal ng pagpapalabas ng server',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Ang mga paglilinis ng payl sa cache',
    'LBL_EMAIL_EMPTY_MSG' => 'Walang mga email na ipinakita.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Ang email ay walang mga address sa ipinakita.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Ang pangalan ng polder ay dapat na iiba at hindi walang laman. Pakiusap subukan ulit.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Hindi maaaring tanggalin ang polder. Alin mang polder o ang anak nitong mga email o sa mail box na nauugnay dito.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Hindi matukoy sa nilalayon ng polder mula sa konteksto. Subukan muli.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Pakiusap Suriin ang iyong mga setting.',
    'LBL_EMAIL_ERROR_DESC' => 'Pagkakamali ay natukoy: ',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'Wala kang access sa lugar na ito. Kontakin ang iyong site administrator para makakuha ng access.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'Ang Suitecrm na polder ang mga pangalan ay dapat na naiiba.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Pakiusap ang pamantayan sa paghahanap ay ipasok ang ilan.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Isang Error Ang Naganap',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Mula sa server ang minsahe ay tinanggal',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Ang alinman sa minsahe ay inalis mula sa server o lumipat sa ibang polder',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Ang mail server ay nabigo sa koneksyon. Pakiusap kontakin ang iyong administrator',
    'LBL_EMAIL_ERROR_MOVE' => 'Ang paglipat ng email sa pagitan ng mga server at/o ang mga mail akawnt ay hindi suportado sa oras na ito.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Ang mga mali ay ilipat',
    'LBL_EMAIL_ERROR_NAME' => 'Ang pangalan ay kinakailangan.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Ang kinalaingan mula sa address. pakiusap ipasok ang wastong email address.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Pakiusap magigay ng payl.',
    'LBL_EMAIL_ERROR_SERVER' => 'Ang mail address ay kinakailangan.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Ang mail akawnt ay maaaring hindi nai-seyb.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'May naganap na mali habang nakikipag-usap sa mail server.',
    'LBL_EMAIL_ERROR_USER' => 'Kinakailangan i-login ang pangalan.',
    'LBL_EMAIL_ERROR_PORT' => 'Ang mail server port ay kinakailangan.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'Ang kinakailangan sa server ng protocol.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Ang polder na sinusubaybayan ay kinakailngan.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Ang basura ng polder ay kinakailangan.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Itong impormasyong ay hindi magagamit',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Ang mail server ay walang papalabas na tinukoy.',
    'LBL_EMAIL_ERROR_SENDING' => 'Ang email ay mali ang pagpapadala. Pakiusap kontakin ang administrator para sa tulong.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Ang mga polder',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Idagdag',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Ang bagong polder ay nagdagdag',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Ang polder ay palitan ng pangalan',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'I-seyb',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Ang polder na ito ay nagdagdag sa',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Ang polder na ito ay hindi nagbago',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Sigurado ka bang gusto mong tanggalin ang polder na ito? \nHindi maaaring baligtarin ang prosesong ito.\nAng mga pagtanggal ng polder ay mag-cascade sa lahat ng nakapaloob na mga polder.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Ang bagong pangalan ng polder',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Pakiusap pumili ng polder bago magsagawa ng aksyon na ito.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Ang polder ng pamamahala',

    'LBL_EMAIL_FORWARD' => 'Sulong',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Nai-download [[count]] ng [[count]] mga email',
    'LBL_EMAIL_FROM' => 'Mula',
    'LBL_EMAIL_GROUP' => 'grupo',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Grupo',
    'LBL_EMAIL_HOME_FOLDER' => 'Tirahan',
    'LBL_EMAIL_IE_DELETE' => 'Ang mail akawnt ay tanggalin',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Nagbubura ng lagda',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Sigurado kana bang gusto mong tanggalin itong mga mail akawnt?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Ang pagtanggal ay matagumpay.',
    'LBL_EMAIL_IE_SAVE' => 'Ang impormasyon ng mail akawnt ay nagse-seyb',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Ang pag-import ng email',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Mag-import sa SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Ang mga setting ay i-import',
    'LBL_EMAIL_INVALID' => 'Hindi wastong',
    'LBL_EMAIL_LOADING' => 'Kumakarga...',
    'LBL_EMAIL_MARK' => 'Markahan',
    'LBL_EMAIL_MARK_FLAGGED' => 'Ang bilang ng naka-flag',
    'LBL_EMAIL_MARK_READ' => 'Ang bilang ay basahin',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'Ang bilang ng naka-flag',
    'LBL_EMAIL_MARK_UNREAD' => 'Ang bilang ng di nabasa',
    'LBL_EMAIL_ASSIGN_TO' => 'Ini-assign sa',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Ang lumikha ng polder',
    'LBL_EMAIL_MENU_COMPOSE' => 'Bumuno sa',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Ang polder ay tanggalin',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Ang basura ay alisin',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'I-synchronize',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Ang mga payl ay i-clear sa cache',
    'LBL_EMAIL_MENU_REMOVE' => 'Tanggalin',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Ang polder ay palitan ng pangalan',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Ang pagpapalit ng pangalan ng polder',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Pakiusap gumawa ng pagpili bago subukan ang operasyong ito.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Lumikha ng polder (remote sa SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Ang polder ay burahin (remote o sa SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Ang iyong mga mail akawnt ay alisan lahat ng basura ang mga polder',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Markahan ang mga email na nabasa',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Ang mga email na may marka ay i-unflagged',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Ang polder ay palitan ng pangalan sa (remote o sa SuiteCRM)',

    'LBL_EMAIL_MESSAGES' => 'ang mga mensahe',

    'LBL_EMAIL_ML_NAME' => 'Maglista ng pangalan',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Ang mga listahan ng address ay piliin',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Ang mga listahan ng address ay magagamit',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-click</b>upang pumili ng maraming<br />(Ginagamit ng mga gumagamit ng Mac<b>CMD-Click</b>)',

    'LBL_EMAIL_NO' => 'Hindi',
    'LBL_EMAIL_NOT_SENT' => 'Hindi ma-proseso ng system ang iyong kahilingan. Mangyaring makipag-ugnay sa administrator ng Sistema.',

    'LBL_EMAIL_OK' => 'Ok',
    'LBL_EMAIL_ONE_MOMENT' => 'Pakiusap isang saglit...',
    'LBL_EMAIL_OPEN_ALL' => 'Marami ang mga mensahe na bukas',
    'LBL_EMAIL_OPTIONS' => 'Mga pagpipilian',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Nabuo ng mabilis',
    'LBL_EMAIL_OPT_OUT' => 'Sumali sa labas',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Nag-opt out at di-wasto',
    'LBL_EMAIL_PERFORMING_TASK' => 'Ang gawaing pagganap',
    'LBL_EMAIL_PRIMARY' => 'Primarya',
    'LBL_EMAIL_PRINT' => 'I-print',

    'LBL_EMAIL_QC_BUGS' => 'Bug',
    'LBL_EMAIL_QC_CASES' => 'Ang kaso',
    'LBL_EMAIL_QC_LEADS' => 'Ang humantong',
    'LBL_EMAIL_QC_CONTACTS' => 'Kontak',
    'LBL_EMAIL_QC_TASKS' => 'Tunkulin',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Oportunidad',
    'LBL_EMAIL_QUICK_CREATE' => 'Madaling gumawa',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Muling pagtatayo ng mga polder',
    'LBL_EMAIL_RELATE_TO' => 'Mag-ugnay',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Ang mga relasyon ay tignan',
    'LBL_EMAIL_RECORD' => 'I-record ang email',
    'LBL_EMAIL_REMOVE' => 'Tanggalin',
    'LBL_EMAIL_REPLY' => 'Sagot',
    'LBL_EMAIL_REPLY_ALL' => 'Sagutin lahat',
    'LBL_EMAIL_REPLY_TO' => 'Sumagot kay',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Ang pagkuha ng mensahe',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Ang pagkuha ng email na nakatala',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Pakiusap piliin ang nagiisang email na talaan',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Ang module ay bumalik sa nakaraan?',
    'LBL_EMAIL_REVERT' => 'Ibalik',
    'LBL_EMAIL_RELATE_EMAIL' => 'Mag-ugnay ng email',

    'LBL_EMAIL_RULES_TITLE' => 'Ang pamamahala ng panuntunan',

    'LBL_EMAIL_SAVE' => 'I-seyb',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'I-seyb at sumagot',
    'LBL_EMAIL_SAVE_DRAFT' => 'I-seyb ang draft',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Mula sa petsa',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Hanggang sa petsa',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Walang mga resulta ang tumutugma ang kriterya ng paghahanap.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Ang mga resulta ng paghahanap',

    'LBL_EMAIL_SELECT' => 'Piliin',

    'LBL_EMAIL_SEND' => 'Ang ipinadala',
    'LBL_EMAIL_SENDING_EMAIL' => 'Magpadala ng email',

    'LBL_EMAIL_SETTINGS' => 'Ang mga setting',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Mga Setting ng Email',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Ang mga mail akawnt',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'I-clear ang form',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Suriin para sa bagong mail',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Mula sa Lugar',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Ang pagsubok para sa abiso ng email address:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Pangalan mula sa',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Sumagot sa address',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Ang mga mail akawnt ay lahat na i-synchronize',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Ang email ay ipinadala sa tinukoy na email address gamit ang ibinigay na palabas ng mga mail setting. Pakiusap suriin upang makita kung natanggap ang email upang ma-verify ang mga setting ng tama.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'Ang SMTP log ay tingnan ng buo',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Magsagawa ng buo ang singkronisasyon? \nAng mga malaking akawnt ay maaaring tumagal ng mga ilang minuto.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'I-click ang shift key o ang Ctrl key ay pumili ng maramihang mga polder.',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Kalahatan',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Ang mga polder ay lumikha ng grupo',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Ang polder ay i-edit ng grupo',

    'LBL_EMAIL_SETTINGS_NAME' => 'Ang pangalan ng mail akawnt',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Pumili ng numero sa mga email sa bawat pahina ng inbox. Itong setting maaaring mangailangan ng pahina i-refresh upang magkabisa.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Ang pagkuha ng mail akawnt',
    'LBL_EMAIL_SETTINGS_SAVED' => 'Ang mga setting ay nai-seyb.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Magpadala lamang ng teksto ng mga email',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Ang mga email kada pahina',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Ang mga setting ng biswal',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Mga preperensya',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Ang mga polder ay magagamit ng gumagamit',
    'LBL_EMAIL_ERROR_PREPEND' => 'An email error occurred:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'Ang pagpapalabas ng mail server ay napili para sa mail akawnt na hindi wasto ang iyong ginagamit. Suriin ang mga setting o pumili ng ibang mail server para sa mail akawnt.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Ang pagpalabas ng mail server ay hindi isinaayos ang mga pinadalang email. Pakiusap isaayos ang pagpalabas ng mail server o piliin ang pagpalabas ng mail server para sa mail akawnt ng mga setting na ginagamit mo >> mail akawnt.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'I-default ang lagda',
    'LBL_EMAIL_SIGNATURES' => 'Ang mga Lagda',
    'LBL_SMTPTYPE_GMAIL' => 'Ang Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Ang yahoo! Mail',
    'LBL_SMTPTYPE_EXCHANGE' => 'Ang Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'At iba pa',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[Mga Remote na Folder]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[SuiteCRM Mga Folder]',
    'LBL_EMAIL_SUBJECT' => 'Ang paksa',
    'LBL_EMAIL_SUCCESS' => 'Tagumpay',
    'LBL_EMAIL_SUITE_FOLDER' => 'Ang polder ng SuiteCRM',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Walang laman ang katawan ng email template',
    'LBL_EMAIL_TEMPLATES' => 'Ang mga template',
    'LBL_EMAIL_TO' => 'Para kay',
    'LBL_EMAIL_VIEW' => 'Tingnan',
    'LBL_EMAIL_VIEW_HEADERS' => 'Ang mga header ay ipinahayag',
    'LBL_EMAIL_VIEW_RAW' => 'Ang email ay ipinahayag ng raw',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Hindi suportado ang tampok na ito kapag ginamit sa POP3.',
    'LBL_DEFAULT_LINK_TEXT' => 'Ang teksto ng link ay default.',
    'LBL_EMAIL_YES' => 'Oo',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Pagpapadala ng susubukang email',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Ang email ay susubukan ng ipinadala',
    'LBL_EMAIL_MESSAGE_NO' => 'Numero ng mensahe.',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'I-import ang naipasa',
    'LBL_EMAIL_IMPORT_FAIL' => 'Ang pag-import ay nabigo dahil sa alinmang mensahe ay na-import na o tinanggal mula sa server',

    'LBL_LINK_NONE' => 'Wala',
    'LBL_LINK_ALL' => 'Lahat',
    'LBL_LINK_RECORDS' => 'Ang mga talaan',
    'LBL_LINK_SELECT' => 'Piliin',
    'LBL_LINK_ACTIONS' => 'ACTIONS',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Kompirmado',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Gusto mong isira itong #modyul#?',
    'LBL_INVALID_FILE_EXTENSION' => 'Ang payl ay di-wasto ang ekstensyon',

    'ERR_AJAX_LOAD' => 'Ang pagkakamali ay nangyari:',
    'ERR_AJAX_LOAD_FAILURE' => 'Ang kahilingan ng iyong pinoproseso ay nagkaroon ng kamalian, pakiusap subukang muli sa ibang pagkakataon.',
    'ERR_AJAX_LOAD_FOOTER' => 'Kung ang mga mali na ito ay nagpapatuloy, pakiusap wag paganahin ang iyong Ajax na nagkaroon ng administrator para sa iyong modyul',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'Ang decimal separator ay hindi pwedeng gaamitin ng parehong karakter bilang sa mga libu-libong separator.\\n\\n pakiusap ang mga halaga ay baguhin.',
    'ERR_DELETE_RECORD' => 'Tinukoy dapat ng numero ng talaan upang ang kontak ay tanggalin.',
    'ERR_EXPORT_DISABLED' => 'Hindi pinagana ang pag-export.',
    'ERR_EXPORT_TYPE' => 'Ang maling export ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'ang email address ay hindi wasto.',
    'ERR_INVALID_FILE_REFERENCE' => 'Ang payl ng sanggunian ay di-wasto',
    'ERR_NO_HEADER_ID' => 'Ang temang ito ay hindi magagamit ang tampok.',
    'ERR_NOT_ADMIN' => 'Ang pangangasiwa sa pag-access ay di-awtorisado.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'You are not authorized to view this page. Please contact your system administrator.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'You are not authorized to view this page. Redirecting to Home Page...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Ang patlang na kinakailangan ay nawawala:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Ang patlang na kinakailangan ay di-wasto:',
    'ERR_INVALID_VALUE' => 'Ang halaga ay di-wasto:',
    'ERR_NO_SUCH_FILE' => 'Hindi umiiral sa sistema ang payl',
    'ERR_NO_SINGLE_QUOTE' => 'Hindi maaring gamitin ang iisang sipi ng marka para sa ',
    'ERR_NOTHING_SELECTED' => 'Pakiusap bago magpatuloy gumawa ng pagpili.',
    'ERR_SELF_REPORTING' => 'Ang gumagamit ay hindi maaaring mag-ulat sakanya o sa sarili.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Ang patlang ay walang tugma: ',
    'ERR_SQS_NO_MATCH' => 'Walang tugma',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Pakiusap tukuyin ang \'susi\' ng indeks sa mga displayParam na katangian ng kahulugan para sa Meta-Data',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Mali: Nakatalaga sa ibang kontak ang pangalan ng portal.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Hindi tugma sa katumpakan na halaga ang patlang na halaga',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Kapag sinusubukang i-seyb ang panlabas na akawnt ay may naganap na pagkakamali.',
    'ERR_NO_DB' => 'Ang database ay hindi makakonekta. Pakiusap para sa mga detalye sumangguni sa suitecrm.log.',
    'ERR_DB_FAIL' => 'Ang kabiguan ng database. Pakiusap para sa mga detalye sumangguni sa suitecrm.log.',
    'ERR_DB_VERSION' => 'Ang SuiteCRM {0} tanging maging ginamit lamang sa mga payl sa Suitecrm {1} ng database.',

    'LBL_ACCOUNT' => 'Ang akawnt',
    'LBL_ACCOUNTS' => 'Ang mga akawant',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Ang mga ginagawa',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Ang buod ay tingnan',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'Ang buod ay tingnan',
    'LBL_ADD_BUTTON' => 'Idagdag',
    'LBL_ADD_DOCUMENT' => 'Magdagdag ng dokumento',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Ang listahan ng mga target ay nagdagdag',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Magdagdag ng mga kontak sa target na listahan',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'I-click para magsara',
    'LBL_ADDITIONAL_DETAILS' => 'Ang mga detalye na idinagdag',
    'LBL_ADMIN' => 'Ang admin',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'I-archive',
    'LBL_ASSIGNED_TO_USER' => 'Itinalaga para sa gumagamit',
    'LBL_ASSIGNED_TO' => 'Ini-assign sa:',
    'LBL_BACK' => 'Bumalik',
    'LBL_BILLING_ADDRESS' => 'Ang pagsingil ng address',
    'LBL_QUICK_CREATE' => 'Gumawa ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Open Source CRM',
    'LBL_BUGS' => 'Mga bug',
    'LBL_BY' => 'sa pamamagitan ng',
    'LBL_CALLS' => 'Ang Mga tawag',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Ang mga kampaya ng email ipinadala ang Queued',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Ipadala',
    'LBL_CASE' => 'Ang kaso',
    'LBL_CASES' => 'Ang Mga kaso',
    'LBL_CHANGE_PASSWORD' => 'Ang password ay palitan',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Tsart',
    'LBL_QUICK_CHARTS' => 'Quick Charts',
    'LBL_QUICK_HISTORY' => 'Timeline',
    'LBL_CHECKALL' => 'Tingnan lahat',
    'LBL_CITY' => 'Syudad',
    'LBL_CLEAR_BUTTON_LABEL' => 'Malinaw',
    'LBL_CLEAR_BUTTON_TITLE' => 'Malinaw',
    'LBL_CLEARALL' => 'Burahin lahat',
    'LBL_CLOSE_BUTTON_TITLE' => 'Ang pagsasara',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Isara at lumikha ng bago',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Isara at lumikha ng bago',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Open Items',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Bumuo ng Email',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Bumuo ng Email',
    'LBL_SEARCH_DROPDOWN_YES' => 'Oo',
    'LBL_SEARCH_DROPDOWN_NO' => 'Hindi',
    'LBL_CONTACT_LIST' => 'Ang listahan ng kontak',
    'LBL_CONTACT' => 'Kontak',
    'LBL_CONTACTS' => 'Ang Mga Kontak',
    'LBL_CONTRACT' => 'Kontrata',
    'LBL_CONTRACTS' => 'Mga kontrata',
    'LBL_COUNTRY' => 'Bansa:',
    'LBL_CREATE_BUTTON_LABEL' => 'Lumikha',
    'LBL_CREATED_BY_USER' => 'Inilikha ng tagagamit',
    'LBL_CREATED_BY' => 'Ito ay nalikha sa pamamagitan ng',
    'LBL_CREATED_USER' => 'Inilikha ng tagagamit',
    'LBL_CREATED' => 'Inilikha sa pamamagitan ng',
    'LBL_CURRENT_USER_FILTER' => 'Aking mga item',
    'LBL_CURRENCY' => 'Ang pera:',
    'LBL_DOCUMENTS' => 'Ang Mga dokumento',
    'LBL_DATE_ENTERED' => 'Ang Petsa na nilikha:',
    'LBL_DATE_MODIFIED' => 'Petsang binago:',
    'LBL_EDIT_BUTTON' => 'I-edit',
    'LBL_DUPLICATE_BUTTON' => 'Kopyahin',
    'LBL_DELETE_BUTTON' => 'Tanggalin',
    'LBL_DELETE' => 'Tanggalin',
    'LBL_DELETED' => 'Ang pagkabura',
    'LBL_LIMIT' => 'Limit: ',
    'LBL_DIRECT_REPORTS' => 'Direktang mga ulat',
    'LBL_DONE_BUTTON_LABEL' => 'Tapos na',
    'LBL_DONE_BUTTON_TITLE' => 'Tapos na',
    'LBL_FAVORITES' => 'Mga paborito',
    'LBL_VCARD' => 'ang vCard',
    'LBL_EMPTY_VCARD' => 'Pakiusap pumili ng vCard payl',
    'LBL_EMPTY_REQUIRED_VCARD' => 'ang vCard ay walang lahat ng kinakailangang patlang para sa mudyul na ito. Pakiusap isangguni sa suitecrm. Sa mga delaye i-log.',
    'LBL_VCARD_ERROR_FILESIZE' => 'Ang na-uplowd na payl ay lumagpas sa 30000 ng limitasyon ng laki ng byte na tinukoy sa form ng HTML.',
    'LBL_VCARD_ERROR_DEFAULT' => 'Ang vCard payl ay nagkaroon ng mali sa pag-upload. Pakiusap sumangguni sa suitecrm.log para sa mga detalye.',
    'LBL_IMPORT_VCARD' => 'Ang vCard ay i-import:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'I-import ang vCard',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'I-import ang vCard',
    'LBL_VIEW_BUTTON' => 'Tingnan',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Ang email bilang PDF',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'Ang email bilang PDF',
    'LBL_EMAILS' => 'Ang Mga Email',
    'LBL_EMPLOYEES' => 'Ang Mga Empleyado',
    'LBL_ENTER_DATE' => 'Ipasok ang petsa',
    'LBL_EXPORT' => 'I-eksport',
    'LBL_FAVORITES_FILTER' => 'Aking mga paborito',
    'LBL_GO_BUTTON_LABEL' => 'Pumunta',
    'LBL_HIDE' => 'Itago',
    'LBL_HISTORY' => 'Kasaysayan',
    'LBL_NEW' => 'Bago',
    'LBL_ID' => 'Ang ID',
    'LBL_IMPORT' => 'I-import',
    'LBL_IMPORT_STARTED' => 'Nag-simulang i-import: ',
    'LBL_LAST_VIEWED' => 'Tinignan ng nakaraan',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Mga naggagabay',
    'LBL_LESS' => 'mas kaunti',
    'LBL_CAMPAIGN' => 'Kampanya:',
    'LBL_CAMPAIGNS' => 'Ang mga Kampanya',
    'LBL_CAMPAIGNLOG' => 'Ang Kampanya ay Log',
    'LBL_CAMPAIGN_CONTACT' => 'Ang mga Kampanya',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'Wala',
    'LBL_CAMPAIGN_CHARTS' => 'Campaign Charts',
    'LBL_EMAIL_MARKETING_CHARTS' => 'Email Marketing Charts',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Pila ng Mensahe',
    'LBL_CAMPAIGN_SEND_STATUS' => 'Campaign Send Status',
    'LBL_CAMPAIGN_SEND_ERROR_THRESHOLD_EXCEEDED' => 'Error threshold per batch (%d) reached: %s',
    'LBL_CAMPAIGN_SEND_FAILURE_THRESHOLD_EXCEEDED' => 'Failure threshold per batch of %d exceeded',
    'LBL_EMAIL_MARKETING_SEND_STATUS' => 'Email Marketing Send Status',
    'LBL_CAMPAIGN_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Campaign Response By Recipient Activity',
    'LBL_EMAIL_MARKETING_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Email Marketing Response By Recipient Activity',
    'LBL_LOG_ENTRIES_TARGETED_TITLE' => 'Sent/Attempted',
    'LBL_LOG_ENTRIES_SEND_ERROR_TITLE' => 'Mga Mensaheng Tumalbog, Iba pa',
    'LBL_LOG_ENTRIES_BOUNCED_TITLE' => 'Bounced Messages',
    'LBL_LOG_ENTRIES_INVALID_EMAIL_TITLE' => 'Mga Mensaheng Tumalbog, Hindi wastong Email',
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'Mag click sa pamamagitan ng link',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'Tinignan ang mensahe',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Sumali sa labas',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Humantong sa nilikha',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Ang mga naggagabay',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Mga oportunidad',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Koneksyon ay nalikha',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'Tema:',
    'LBL_FOUND_IN_RELEASE' => 'Ang paglabas ay natagpuan',
    'LBL_FIXED_IN_RELEASE' => 'Ang paglabas ay inayos',
    'LBL_IN_EVERYWHERE' => 'In Everywhere',
    'LBL_LIST_ACCOUNT_NAME' => 'Pangalan ng Akawnt',
    'LBL_LIST_ASSIGNED_USER' => 'Gumagamit',
    'LBL_LIST_CONTACT_NAME' => 'Pangalan ng kontak',
    'LBL_LIST_CONTACT_ROLE' => 'Makipag-ugnay sa tungkulin',
    'LBL_LIST_DATE_ENTERED' => 'Ang petsa ng pagkakalikha',
    'LBL_LIST_EMAIL' => 'Ang email',
    'LBL_LIST_NAME' => 'Ang pangalan',
    'LBL_LIST_OF' => 'ng',
    'LBL_LIST_PHONE' => 'Telepono',
    'LBL_LIST_RELATED_TO' => 'Ini-ugnay sa',
    'LBL_LIST_USER_NAME' => 'Ang Pangalan ng Gumagamit',
    'LBL_LISTVIEW_NO_SELECTED' => 'Pakiusap pumili ng hindi bababa ng isa sa talaan para mapagpatuloy.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Pakiusap pumili ng hindi bababa sa dalawa para mapagpatuloy.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Ang mga talaan na napili',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Napili: ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'David',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Livingstone',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Dr.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'Code Monkey Extraordinaire',
    'LBL_COPY' => 'Kopya',
    'LBL_CANCEL' => 'Kanselahin',
    'LBL_CONFIRM' => 'Kompirmado',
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
    'LBL_VERIFY' => 'Alamin kung',
    'LBL_RESEND' => 'Muling ipadala',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Kamalian sa pagkuha ng talaan. Ang talaan na ito ay maaaring tanggalin o hindi ka maaaring awtorisahan na tingnan ito.',
    'LBL_PROFILE' => 'Propayl',
    'LBL_PROFILE_EDIT' => 'Edit Profile',
    'LBL_MAILMERGE' => 'Pagsamahin ang Mail',
    'LBL_MASS_UPDATE' => 'Mass Update',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Walang mga patlang na magagamit para sa operasyon ng Mass Update',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Mag-opt out ng Primary Email',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Mag-opt out ng Primary Email',
    'LBL_MEETINGS' => 'Ang Mga pagpupulong',
    'LBL_MEETING_GO_BACK' => 'Bumalik sa pulong',
    'LBL_MEMBERS' => 'Ang Mga miyembro',
    'LBL_MEMBER_OF' => 'Miyembro sa',
    'LBL_MODIFIED_BY_USER' => 'Binago sa pamamagitan ng tagagamit',
    'LBL_MODIFIED_USER' => 'Binago sa pamamagitan ng tagagamit',
    'LBL_MODIFIED' => 'Binago ni',
    'LBL_MODIFIED_NAME' => 'Ito ay ibinago sa pamamagitan ng pangalan',
    'LBL_MORE' => 'Marami',
    'LBL_MY_ACCOUNT' => 'Aking Mga Setting',
    'LBL_NAME' => 'Ang pangalan',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Lumikha',
    'LBL_NEW_BUTTON_TITLE' => 'Lumikha',
    'LBL_EDIT' => 'I-edit',
    'LBL_NEXT_BUTTON_LABEL' => 'Susunod',
    'LBL_NONE' => '– Wala –',
    'LBL_NOTES' => 'Mga tandaan',
    'LBL_OPPORTUNITIES' => 'Ang Mga oportunidad',
    'LBL_OPPORTUNITY_NAME' => 'Pangalan ng Oportunidad',
    'LBL_OPPORTUNITY' => 'Oportunidad',
    'LBL_OR' => 'O',
    'LBL_PANEL_OVERVIEW' => 'Buod',
    'LBL_PANEL_ASSIGNMENT' => 'At ibang',
    'LBL_PANEL_ADVANCED' => 'MORE INFORMATION',
    'LBL_PARENT_TYPE' => 'Uri ng magulang',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Postal kowd:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Pangunahing lugar ng lungsod:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Pangunahing tirahan sa bansa:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Pangunahing lugar nf Postal Code:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Pangunahing Estado ng lugar:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Pangunahing tirahan sa kalye 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Pangunahing tirahan sa kalye 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Pangunahing Kalye ng lugar:',
    'LBL_PRIMARY_ADDRESS' => 'Pangunahing lugar:',

    'LBL_PROSPECTS' => 'Ang Mga prospect',
    'LBL_PRODUCTS' => 'Produkto',
    'LBL_PROJECT_TASKS' => 'Mga gawain sa Proyekto',
    'LBL_PROJECTS' => 'Ang mga proyekto',
    'LBL_QUOTES' => 'Siping-banggit',

    'LBL_RELATED' => 'Kaugnay',
    'LBL_RELATED_RECORDS' => 'Kaugnay nga mga tala',
    'LBL_REMOVE' => 'Tanggalin',
    'LBL_REPORTS_TO' => 'Mga Ulat Upang',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Nagpapahiwatig ng kinakailangang field',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Tapos na',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Buong Form',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Buong Form',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'I-save & Lumikha ng Bago',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'I-save & Lumikha ng Bago',
    'LBL_SAVE_OBJECT' => 'I-seyb ang {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Paghahanap',
    'LBL_SEARCH_BUTTON_TITLE' => 'Paghahanap',
    'LBL_FILTER' => 'Ang salaan',
    'LBL_CLEAR_FILTER' => 'Clear Filter',
    'LBL_FILTER_MODULES' => 'Filter Modules',
    'LBL_SEARCH' => 'Paghahanap',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'higit pa',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Di-wastong pormat ng payl, maaaring i-upload lamang ang payl ng larawan.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Piliin',
    'LBL_SELECT_BUTTON_TITLE' => 'Piliin',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Mag-browse ng Mga Dokumento',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Mag-browse ng Mga Dokumento',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Piliin ang kontak',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Piliin ang kontak',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'PUMILI MULA sa mga Ulat',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Piliin ang Mga Ulat',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Pumili ng User',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Pumili ng gumagamit',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Clear Selection',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Clear Selection',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Clear Selection',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Clear Selection',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Pumili ng file',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Pumili ng file',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Clear File',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Clear File',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Pumili ng gumagamit',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Pumili ng gumagamit',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'I-clear ang gumagamit',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'I-clear ang gumagamit',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Pumili ng halaga',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Pumili ng halaga',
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
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Piliin ang kontak',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Piliin ang kontak',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Clear Contact',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Clear Contact',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Select Team',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Select Team',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Clear Team',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Clear Team',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Ang mga mapagkukunang ginagamit upang bumuo ng pahinang ito (mga query, mga payl)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'ang mga segundo.',
    'LBL_SERVER_RESPONSE_TIME' => 'Oras ng tugon ng server:',
    'LBL_SERVER_MEMORY_BYTES' => 'ang mga byte',
    'LBL_SERVER_MEMORY_USAGE' => 'Paggamit ng Server ng Memorya: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Paggamit: - modyul: {0} - pagkilos: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Paggamit ng Memory Server Peak: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Address ng Pagpapadala',
    'LBL_SHOW' => 'Ipakita',
    'LBL_STATE' => 'Estado:',
    'LBL_STATUS_UPDATED' => 'Na-update ang iyong Katayuan para sa kaganapang ito!',
    'LBL_STATUS' => 'Katayuan:',
    'LBL_STREET' => 'Kalye',
    'LBL_SUBJECT' => 'Ang paksa',

    'LBL_INBOUNDEMAIL_ID' => 'I-Inbound ang Email ID',

    'LBL_ALL_SCHEDULERS' => 'All Schedulers',
    'LBL_LEGACY_SCHEDULERS' => 'Legacy Schedulers',
    'LBL_SCHEDULERS' => 'Mga Iskedyul',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Running Legacy Schedulers',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Legacy Schedulers run successfully!',
    'LBL_RUN_SCHEDULERS' => 'Running Schedulers',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Not all Schedulers were successful. See Logs.',
    'LBL_PASSED' => 'Passed',
    'LBL_FAILED' => 'Nabigo',

    'LBL_SCENARIO_SALES' => 'Ang mga Benta',
    'LBL_SCENARIO_MARKETING' => 'Ang kalakalan',
    'LBL_SCENARIO_FINANCE' => 'Pananalapi',
    'LBL_SCENARIO_SERVICE' => 'Serbisyo',
    'LBL_SCENARIO_PROJECT' => 'Pamamahala ng Proyekto',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Pinadadali ng mga sitwasyong ito sa pamamahala ng pagbebenta sa mga item',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Pinadadali ng mga sitwasyong ito sa pamamahala ng pangangalakal sa mga item',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Pinadadali ng mga sitwasyong ito sa pamamahala ng kaugnayan sa pananalapi sa mga item',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Pinadadali ng mga sitwasyong ito sa pamamahala ng kaugnay na serbisyo sa mga item',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Pinadadali ng mga sitwasyong ito sa pamamahala ng kaugnay na proyekto sa mga item',

    'LBL_SYNC' => 'Sync',
    'LBL_TABGROUP_ALL' => 'Lahat',
    'LBL_TABGROUP_ACTIVITIES' => 'Ang mga ginagawa',
    'LBL_TABGROUP_COLLABORATION' => 'Kolaborasyon',
    'LBL_TABGROUP_MARKETING' => 'Ang kalakalan',
    'LBL_TABGROUP_OTHER' => 'At iba pa',
    'LBL_TABGROUP_SALES' => 'Ang mga Benta',
    'LBL_TABGROUP_SUPPORT' => 'Suporta',
    'LBL_TASKS' => 'Ang mga gawain',
    'LBL_THOUSANDS_SYMBOL' => 'K',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'I-archieve ang email',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'I-archive ang email',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'I-undelete',
    'LBL_UNDELETE_BUTTON_TITLE' => 'I-undelete',
    'LBL_UNDELETE_BUTTON' => 'I-undelete',
    'LBL_UNDELETE' => 'I-undelete',
    'LBL_UNSYNC' => 'I-unsync',
    'LBL_UPDATE' => 'I-update',
    'LBL_USER_LIST' => 'Ang listahan ng gumagamit',
    'LBL_USERS' => 'Ang mga gumagamit',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Ang umiiral sa email na papasok ay sinusuri...',
    'LBL_VERIFY_PORTAL_NAME' => 'Ang umiiral na pangalan ng portal ay sinusuri...',
    'LBL_VIEW_IMAGE' => 'tingnan',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Nabigong lumikha ng portal user',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Nilikhang portal user',

    'LNK_ABOUT' => 'Tungkol sa',
    'LNK_ADVANCED_FILTER' => 'Advanced na nasala',
    'LNK_BASIC_FILTER' => 'Mabilis na nasala',
    'LBL_ADVANCED_SEARCH' => 'Advanced na Filter',
    'LBL_QUICK_FILTER' => 'Mabilis na filter',
    'LBL_BASIC_FILTER' => 'Basic Filter',
    'LBL_QUICK' => 'Quick',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Ipakita lahat',
    'LNK_CLOSE' => 'Ang pagsasara',
    'LBL_MODIFY_CURRENT_FILTER' => 'Binago an kasulukuyang filter',
    'LNK_SAVED_VIEWS' => 'Mga Pagpipilian sa Layout',
    'LNK_DELETE' => 'Tanggalin',
    'LNK_EDIT' => 'I-edit',
    'LNK_GET_LATEST' => 'Kumuha ng pinakabago',
    'LNK_GET_LATEST_TOOLTIP' => 'Ang pinakabagong bersyon ay palitan',
    'LNK_HELP' => 'Tulong',
    'LNK_CREATE' => 'Lumikha',
    'LNK_LIST_END' => 'Katapusan',
    'LNK_LIST_NEXT' => 'Susunod',
    'LNK_LIST_PREVIOUS' => 'Nakaraan',
    'LNK_LIST_RETURN' => 'Ang listahan ay bumalik',
    'LNK_LIST_START' => 'Simula',
    'LNK_LOAD_SIGNED' => 'Tanda',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Ang lumagda sa dokumento ay pinalitan',
    'LNK_PRINT' => 'I-print',
    'LNK_BACKTOTOP' => 'Bumalik sa itaas',
    'LNK_REMOVE' => 'Tanggalin',
    'LNK_RESUME' => 'Ipagpatuloy',
    'LNK_VIEW_CHANGE_LOG' => 'Mag log sa pananaw ng pagbabago',
    'LBL_CHANGE_LOG' => 'Baguhin ang log',

    'NTC_CLICK_BACK' => 'Paki-click ang pindutan ng back browser at ayusin ang mali.',
    'NTC_DATE_FORMAT' => '(yyyy-mm-dd)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Sigurado ka bang na gusto mong burahin ang ulat na ito?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_TEMPLATE_IS_USED' => 'Ang template ay ginamit sa hindi bababa sa isang email marketing rekord. Gusto mo ba talagang burahin ito?',
    'NTC_TEMPLATES_IS_USED' => 'Ang mga sumusunod na template ay ginagamit sa mga talaan sa kalakalan sa email. Sigurado ka ba na gusto mong tanggalin ang mga ito?' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'Sigurado ka bang na gusto mong burahin ang ulat na ito?',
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
    'NTC_DELETE_CONFIRMATION_NUM' => 'Sigurado kabang gusto mong burahin ang ',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Sigurado kabang gusto mong i-update ang ',
    'NTC_DELETE_SELECTED_RECORDS' => ' napiling talaan?',
    'NTC_LOGIN_MESSAGE' => 'Pakiusap ilagay ang iyong pangalaan at password.',
    'NTC_NO_ITEMS_DISPLAY' => 'wala',
    'NTC_REMOVE_CONFIRMATION' => 'Sigurado ka bang gusto mong alisin ang relasyon na ito? Tanging ang relasyon ay aalisin. Ang talaan ay hindi tatanggalin.',
    'NTC_REQUIRED' => 'Ang mga Nagpapahiwatig ng kinakailangang field',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Maligayang pagdating',
    'NTC_YEAR_FORMAT' => '(yyyy)',
    'WARN_UNSAVED_CHANGES' => 'Iiwan mo ang talaan na ito nang hindi sine-seyb ang anumang mga pagbabagong iyong ginawa sa talaan. Sigurado ka ba na gusto mong lumayo sa mga talaang ito?',
    'ERROR_NO_RECORD' => 'Kamalian sa pagkuha ng talaan. Ang talaan na ito ay maaaring tanggalin o hindi ka maaaring awtorisahan na tingnan ito.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<b> Babala: </b> Hindi na suportado ang bersyon ng iyong browser o gumagamit ka ng hindi sinusuportahang browser. <p></p> Ang mga sumusunod na bersyon ng browser ay inirerekomenda: <p></p><ul><li> Internet Explorer 10 (hindi sinusuportahan ang view ng compatibility)<li> Firefox 32.0<li>Safari 5.1<li>Chrome 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Babala:</b>Ang iyong browser ay nasa view ng pagiging tugma sa IE na hindi suportado.',
    'ERROR_TYPE_NOT_VALID' => 'Mali. Hindi wasto ang uri na ito.',
    'ERROR_NO_BEAN' => 'Nabigong kumuha ng bean.',
    'LBL_DUP_MERGE' => 'Maghanap ng mga duplicate',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Pamahalaan ang mga subscription',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Pamahalaan ang mga Subscription para sa ',
    // Ajax status strings
    'LBL_LOADING' => 'Nag-lolowding...',
    'LBL_SEARCHING' => 'Naghahanap...',
    'LBL_SAVING_LAYOUT' => 'Pag-seyb ng Layout...',
    'LBL_SAVED_LAYOUT' => 'Na-seyb ang layout.',
    'LBL_SAVED' => 'Nai-save',
    'LBL_SAVING' => 'Pagliligtas sa',
    'LBL_DISPLAY_COLUMNS' => 'Magpakita ng mga haligi',
    'LBL_HIDE_COLUMNS' => 'Itago ang mga kolum',
    'LBL_COLUMNS' => 'Mga hanay',
    'LBL_SEARCH_CRITERIA' => 'Magpakita ng mga haligi',
    'LBL_SAVED_VIEWS' => 'Nai-seyb na mga pananaw',
    'LBL_PROCESSING_REQUEST' => 'Nasaproseso...',
    'LBL_REQUEST_PROCESSED' => 'Tapos na',
    'LBL_AJAX_FAILURE' => 'Kabiguan ng ajax',
    'LBL_MERGE_DUPLICATES' => 'Pagsamahin',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Aking mga filter',
    'LBL_SEARCH_POPULATE_ONLY' => 'Magsagawa ng paghahanap gamit ang form sa itaas',
    'LBL_DETAILVIEW' => 'Tingnan ang detalye',
    'LBL_LISTVIEW' => 'Tumanaw ng listahan',
    'LBL_EDITVIEW' => 'I-edit ang mga View',
    'LBL_BILLING_STREET' => 'Ang Kalye:',
    'LBL_SHIPPING_STREET' => 'Ang Kalye:',
    'LBL_SEARCHFORM' => 'Maghanap ng form',
    'LBL_SAVED_SEARCH_ERROR' => 'Paki-usap magbigay ng isang pangalan para sa makita na ito.',
    'LBL_DISPLAY_LOG' => 'Ang Pagpapakita sa Log',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'Sistema',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Tapos na ang oras ng session',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Ang iyong sesyon ay malapit nang mag-timeout sa loob ng 2 minuto. Paki-usap i-save ang iyong trabaho.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Ang iyong session ay tapos na.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Ang Pagpupulong',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Ang Tawag',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Ang Oras: ',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Ang Lokasyon: ',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Deskripsyon: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Katayuan: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Na may kaugnayan sa: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Kaganapan',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Hindi naka-set ang kaganapan.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Ang lokasyon ay hindi naka set.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Ang umpisa ng petsa ay hindi natukoy.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Walang resulta na nakita.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Walang mga resultang nahanap... Marahil siguro ay palitan ang iyong pamantayan ng paghahanap at uliting muli?',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Walang mga resultang nahanap para sa <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Lumikha <item1> bilang bago <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'o palitan ang iyong pamantayan ng paghahanap',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'Sa kasalukuyan ay wala kang mga tala na na-save. <item2> o <item3> isa ngayon.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Idagdag sa aking mga paborito',
    'LBL_CREATE_CONTACT' => 'Gumawa ng kontak',
    'LBL_CREATE_CASE' => 'Lumikha ng kaso',
    'LBL_CREATE_NOTE' => 'Lumikha ng talaan',
    'LBL_CREATE_OPPORTUNITY' => 'Gumawa ng oportunidad',
    'LBL_SCHEDULE_CALL' => 'Log Call',
    'LBL_SCHEDULE_MEETING' => 'Iskedyul ng meeting',
    'LBL_CREATE_TASK' => 'Gumawa ng gawain',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Bumuo ng form',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'I-save ang web form',
    'LBL_AVAILABLE_FIELDS' => 'Mga magagamit na patlang',
    'LBL_FIRST_FORM_COLUMN' => 'Unang haligi ng form',
    'LBL_SECOND_FORM_COLUMN' => 'Pangalawang haligi ng form',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Nawawalang kailangan field: Itinalaga para',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Nawawalang kailangan field: Kampanyang may kaugnayan',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Lilikhain na web form ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'Pagsusumite ng form na ito ay makakalikha ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Idagdag ang lahat ng mga field',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Itakdang muli ang lahat ng mga field',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Alisin ang lahat ng mga field',
    'LBL_NEXT_BTN' => 'Susunod',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Ang mga sumusunod lamang na suportadong mga attachment na uri ng imahe ang maaaring i-embed: JPG, PNG.',
    'LBL_TRAINING' => 'Community Forum',
    'ERR_MSSQL_DB_CONTEXT' => 'Palitan ang konteksto ng database sa',
    'ERR_MSSQL_WARNING' => 'Babala:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Kamalian: Payl [[file]] ay nawawala. Hindi maaaring lumikha dahil walang nararapat na HTML paul ang nahanap.',
    'ERR_CANNOT_FIND_MODULE' => 'Kamalian: Modyul [module] ay hindi umiiral.',
    'LBL_ALT_ADDRESS' => 'Ibang lugar:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Kamalian: Mayroong hindi pantay na bilang ng mga argumento para sa \'susi\' at \'kopya\' na mga elemento sa displayParams na array.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'Kalahatan',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Mga filter',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Ang aking mga item lamang',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Paksa',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Ipakita ang mga hanay',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'Iyonang naabot ang pinaka mataas na bilang ng SuiteCRM na mga dashlet na itinakda ng iyong administrator. Mangyaring alisin ang SuiteCRM na dashlet para makapagdagdag pa.',
    'LBL_ADDING_DASHLET' => 'Nagdadagdag ng SuiteCRM na dashlet...',
    'LBL_ADDED_DASHLET' => 'Ang SuiteCRM na dashlet ay nadagdag',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Sigurado ka bang guto mong alisin ang SuiteCRM na dashlet?',
    'LBL_REMOVING_DASHLET' => 'Inaalis ang SuiteCRM na dashlet...',
    'LBL_REMOVED_DASHLET' => 'Ang SuiteCRM na dashlet ay naalis na',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Naglo-loading ang pahina, mangyaring maghintay...',

    'LBL_RELOAD_PAGE' => 'Pakiusap <a href="javascript: window.location.reload()">i-reload ang bintana</a> para magamit ang SuiteCRM na dashlet.',
    'LBL_ADD_DASHLETS' => 'Magdagdag ng mga dashlet',
    'LBL_CLOSE_DASHLETS' => 'Ang pagsasara',
    'LBL_OPTIONS' => 'Mga pagpipilian',
    'LBL_1_COLUMN' => 'Isang haligi',
    'LBL_2_COLUMN' => 'Dalawang haligi',
    'LBL_3_COLUMN' => 'Tatlong haligi',
    'LBL_PAGE_NAME' => 'Pangalan ng pahina',

    'LBL_SEARCH_RESULTS' => 'Ang mga Resulta ng paghahanap',
    'LBL_SEARCH_MODULES' => 'Mga modyul',
    'LBL_SEARCH_TOOLS' => 'Mga kagamitan',
    'LBL_SEARCH_HELP_TITLE' => 'Maghanap ng mga tip',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Walang larawan',

    'LBL_MODULE' => 'Modyul',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Kopyahin ang address mula sa kaliwa:',
    'LBL_SAVE_AND_CONTINUE' => 'I-seyb at magpatuloy',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>maramihang Pagpipiliang mga Kontrol</strong></p><ul><li>Mag klik sa mga halaga upang magpili ng katangian.</li><li>Ctrl-i-click&nbsp;upang&nbsp;pumili ng maramihan. Ang mga user ng Mac ay gumagamit ng i-CMD-click.</li> <li>Upang piliin ang lahat ng mga halaga sa pagitan ng dalawang mga katangian,&nbsp;i-click ang unang halaga&nbsp;at pagkatapos i-shift-click ang huling value.</li></ul><p><strong>advanced na paghahanap at mga Pagpipilian na layout</strong><br><br>gamit ang<b>naka-save na paghahanap at layout</b>Pagpipilian,pwede mong I-save ang isang set ng mga parameter ng paghahanap at/o isang pasadyang view ng listahan na layout upang maging mabilis ang pagkamit ng inaasam na mga resulta na hinahanap sa hinaharap. Pwede mong i-save ang isang hindi limitadong bilang ng pasyadang mga paghahanap at mga layout. lahat ng naka-save na paghahanap ay lalabas sa pamamahitan ng pangalan sa naka-save na listahan ng mga paghahanap,kasama ang huling na-load na na-save na paghahanap na lumalabas sa itaas ng listahan.<br><br>Upang ipasadya ang layout ng listahan ng pagtingin, gamitin at itago ang mga kolum at ipakita ang mga kahon ng mga kolum upang pumili kung anung mga field ang ipapakita sa mga resulta ng paghahanap,Halimbawa,Pwede mong tignan o itago ang mga detalye katulad ng pangalan ng rekord,at mga naka-assign na user,at naka-assign na team sa mga resulta ng pahahanap. Upang magdagdag ng isang kolum sa listahan ng pagtingin,piliin ang field sa listahan ng itago ang mga kolum at gamitin ang kaliwang arrow upang gumalaw ito papunta sa listahan ng ipakita ang mga kolum.Upang tanggalin ang isang kolum sa view ng listahan, piliin ito sa listahan ng mga ipakita na mga kolum at gamitin ang kanan na arrow upang ilipat ito sa listahan ng nakatago na mga kolum.<br><br>kung i-save mo ang mga setting ng layout.<br><br>Upang mag save at ma-update ng isang paghahanap at/o layout:<ol><li>Pagpasok ng pangalan para sa mga resulta ng paghahanap sa<b>i-save itong paghahanap bilang</b> field at i-click ang<b>i-save</b>.Ang pangalan ngayun ay naka-display sa naka-save na listahan ng paghahanap katabi ng <b>i-clear</b> na button.</li><li> Upang tignan ang naka-save na paghahanap,i-select ito mula sa naka-save na listahan ng mga paghahanap Ang mga resulta ng paghahanap ay naka-dispay sa view ng listahan.</li><li>Upang i-update ang mga pagaari ng naka-save na paghahanap, piliin ang naka-save na paghahanap mula sa listahan, maglagay ng bagong krayterya ng paghahanap at/o mga pagpipilian ng layout sa lugar ng advanced na paghahanap,at i-klik ang<b>i-update</b>kasunod ng <b>baguhin ang kasalukuyang paghahanap</b>.</li><li> Upang mag-delete ng naka-save na paghahanap,piliin ito sa listahan ng naka-save na mga pahahanap,i-klik ang <b>i-delete</b> na kasunod ng<b>baguhin ang kasalukuyang paghahanap</b>,at pagkatapos i-klik ang <b>OK</b>upang i-komperma ang pagtatanggal.</li></ol><p><strong>Tips</strong><br><br>Sa pamamagitan ng paggamit ng % bilang isang wildcard na operator pwede mong gawin ang iyong mga paghahanap na maging mas-malaki.Halimbawa imbis na paghahanap ng mga resulta na katulad ng "Apples" pwede mong palitan ang yung paghahanap sa \'Apples%" kung saan pwedeng mag tugma ang lahat ng mga resulta na nagsisimula sa salita na Apples pero pwede din na maglalaman ng ibang mga titik.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Kamalian: Tanong na limitasyon ng $limit naabot para $module modyul.',
    'ERROR_NOTIFY_OVERRIDE' => 'Kamalian: Tagamasid ng pananaliksik->notify() ay kailangang nai-override.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Kamalian: Hindi maaaring lumikha ng monitor dahil ang metadata na payl ay walang laman o ang payl ay hindi umiiral.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Mali: Walang monitor na isinasaayos para sa pangalang hinihiling',
    'ERR_UNDEFINED_METRIC' => 'Mali: Hindi maitakda ang halaga para sa hindi natukoy na panukat',
    'ERR_STORE_FILE_MISSING' => 'Mali: Ang pagpapatupad ng tindahan ay hindi mahanap ng payl',

    'LBL_MONITOR_ID' => 'I-monitor ang Id',
    'LBL_USER_ID' => 'Id ng gumagamit',
    'LBL_MODULE_NAME' => 'Pangalan ng modyul',
    'LBL_ITEM_ID' => 'Ang item id',
    'LBL_ITEM_SUMMARY' => 'Ang buod ng item',
    'LBL_ACTION' => 'Aksyon',
    'LBL_SESSION_ID' => 'Ang sesyon ng id',
    'LBL_BREADCRUMBSTACK_CREATED' => 'Ang Breadcrumbstack ay lumikha para sa gumagamit ng id {0}',
    'LBL_VISIBLE' => 'Ang talaan ay nakikita',
    'LBL_DATE_LAST_ACTION' => 'Petsa ng huling aksyon',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'ay hindi bago',
    'MSG_IS_MORE_THAN' => 'ay higit sa',
    'MSG_SHOULD_BE' => 'dapat na',
    'MSG_OR_GREATER' => 'o mas mataas',

    'LBL_LIST' => 'Lista',
    'LBL_CREATE_BUG' => 'Lumikha ng Bug',

    'LBL_OBJECT_IMAGE' => 'ang bagay na larawan',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Pumili ng petsa',

    'LBL_VALIDATE_RANGE' => 'wala sa wastong hanay',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Pakiusap piliin angparehong simula at petsa ng hanay ng pagtatapos',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Pakiusap piliin angparehong simula at pagtatapos ng mga entry sa hanay',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'Lahat',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Mali: ang dami ng bilang ng bean parameter ay hindi tumutugma sa mga resulta ng hanay na bilang.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Mali: Ang pagmamapa ay nawawala para makapasok sa modyul.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Mali: Ang data ay hindi nakuha para sa {0} konektor. Ang kasalukuyan ay hindi maaaring ma-access ang serbisyo o maaaring hindi wasto ang pagsasaayos. Ang mensahe ng konektor ay mali:
({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'Para sa pinakamainam na karanasan gamit ang IIS / FastCGI sapi, itakda ang fastcgi.logging sa 0 sa iyong php.ini payl.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Ang pangalan',
    'LBL_COLLECTION_PRIMARY' => 'Primarya',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Ang kinakailangan na patlang ay walang laman',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Itinatalaga sa',
    'LBL_DESCRIPTION' => 'Ang deskripsyon',

    'LBL_YESTERDAY' => 'kahapon',
    'LBL_TODAY' => 'ngayon',
    'LBL_TOMORROW' => 'bukas',
    'LBL_NEXT_WEEK' => 'susunod na linggo',
    'LBL_NEXT_MONDAY' => 'susunod na lunes',
    'LBL_NEXT_FRIDAY' => 'sa susunod na biyernes',
    'LBL_TWO_WEEKS' => 'dalawang linggo',
    'LBL_NEXT_MONTH' => 'sa susunod na buwan',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'unang araw sa susunod na buwan',
    'LBL_THREE_MONTHS' => 'mga tatlong buwan',
    'LBL_SIXMONTHS' => 'mga anim na buwan',
    'LBL_NEXT_YEAR' => 'sunod na taon',

    //Datetimecombo fields
    'LBL_HOURS' => 'Mga oras',
    'LBL_MINUTES' => 'Ang mga minuto',
    'LBL_MERIDIEM' => 'Meridiem',
    'LBL_DATE' => 'Petsa',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Awto-refresh',

    'LBL_DURATION_DAY' => 'araw',
    'LBL_DURATION_HOUR' => ' oras',
    'LBL_DURATION_MINUTE' => 'minuto',
    'LBL_DURATION_DAYS' => 'mga araw',
    'LBL_DURATION_HOURS' => 'Ang tagal ng mga oras',
    'LBL_DURATION_MINUTES' => 'Ang tagal ng mga minuto',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Pumili ng buwan',
    'LBL_ENTER_YEAR' => 'Ang pagpasok ng taon',
    'LBL_ENTER_VALID_YEAR' => 'Pakiusap magpasok ng wastong taon',

    //File write error label
    'ERR_FILE_WRITE' => 'Mali: Ang payl ay hindi maisulat {0}. pakiusap ang systema ay suriin at ang mga pahintulot ng web server.',
    'ERR_FILE_NOT_FOUND' => 'Mali: Ang payl ay hindi ma-lowd {0}. pakiusap ang sistema ay suriin at ang mga pahintulot ng web server.',

    'LBL_AND' => 'At',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Ang panlabas na pinagmumulan sa payl',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Seguridad',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
"Ito ay isang halimbawa na angkat na payl kung saan nabibigay ng isang halimbawa sa inaasahang mga nilalaman ng isang payl na handa para sa pag angkat."
"Ang payl ay isang comma-delimited .csv payl, gamit ang dalawang mga sipi bilang isang field qualifier."

"Ang ulunan na hilera ay ang pinakataas na hilera sa payl at naglalaman ng mga label ng field tulad ng makikita mo sa aplikasyon."
"Ang mga label ay naginagamit para sa Pagmamapa ng mga datos ng payl sa mga field ng aplikasyon."

"Paalala: Ang mga pangalan ng database ay pwede ring magamit sa ulunan ng hilera. Ito ay nakakatulong kapag ikaw ay gumagamit ng phpMyAdmin o ibang database tool upang magbigay ng isang exported na listahan ng datos para i-import."
"Ang kolum order ay hindi kritikal pag ang Import na proseso ay nagtugma sa datos na tamang mga field base sa ulunan na hilera"

"Upang magamit ang payl na ito bilang isang template, gawin ang mga sumusunod:"
"1. tanggalin ang sample na mga hilera ng datos"
"2. tanggalin ang tulong na teksto na binabasa mo ngayun"
"3. Ilagay ang yung sariling datos sa wastong mga hilera at mga kolum"
"4. i-save ang payl sa isang kilalang lokasyon ng iyong sistema"
"5. I-click ang angkat na opsyon mula sa menu ng aksiyon sa aplikasyon at piliin ang payl na ia-upload"   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Wala sa kasalukuyan ng mga notipikasyon',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Error while trying to mark notifications as read',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Error while trying to get the value',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'Ang pagpapasya ay pinagsunod-sunod',
    'LBL_ALT_SORT_ASC' => 'Ang pataas ay pinagsunod',
    'LBL_ALT_SORT' => 'Ayusin ang pagkakasunod-sunod',
    'LBL_ALT_SHOW_OPTIONS' => 'Ipakita ang mag pagpipilian',
    'LBL_ALT_HIDE_OPTIONS' => 'Itago ang mga opsyon',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Sa kaliwa ng listahan ilipat ang napiling tala',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Sa listahan sa kanan ilipat ang napiling tala',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Sa pagpasok ilipat ang napiling listahan na ipinapakita sa order',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Sa pagpasok ilipat pababa ang napiling listahan ng order',
    'LBL_ALT_INFO' => 'Impormasyon',
    'MSG_DUPLICATE' => 'Ang {0} talaan na iyong nilikha ay maaaring gayahin ang isang {0} talaan na mayroon ng mga umiiral. {1} Ang katulad ng mga pangalan na nakalista sa ibaba ay naglalaman na mga talaan.<br>i-click ng lumikha {1} upang ipagpatuloy ang paglikha ng bagong ito {0}, o pumili ng isang umiiral na {0} nakalista sa ibaba.',
    'MSG_SHOW_DUPLICATES' => 'Ang {0} talaan ng iyong lilikhain maaring kopyahin ng {0} mga umiiral na talaan. {1} Mag kapareho ang mga pangalan na nakalista sa ibaba na naglalaman ng mga talaan. i-click i-seyb upang ipagpatuloy ang paglikha ng bagong ito {0}, o i-click ang kanselahin upang bumalik sa modyul nang hindi ginagawa ang {0}.',
    'LBL_EMAIL_TITLE' => 'ang email address',
    'LBL_EMAIL_OPT_TITLE' => 'ang email address sumali palabas',
    'LBL_EMAIL_INV_TITLE' => 'ang email address ay hindi wasto',
    'LBL_EMAIL_PRIM_TITLE' => 'Gumawa ng pangunahing Email Address',
    'LBL_SELECT_ALL_TITLE' => 'Piliin ang lahat',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Ang hilerang ito ay piliin',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'Mali: Nagkaroon ng isang mali habang nag-upload. maling kowd: {0} -{1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'Mali: Nagkaroon ng isang kamalian habang nag-upload. maling kowd: {0} -{1}. Ang pag-upload_maxsize ay {2} ',
    'UPLOAD_ERROR_HOME_TEXT' => 'Error: Nagkaroon ng error habang nag-upload, Paki-kontak ng isang administrator para sa tulong.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Laki ng pag-upload ({0} bytes) lumampas sa pinapayagang pinakamalaki: {1} bytes',
    'UPLOAD_REQUEST_ERROR' => 'Isang mali ang naganap. Pakiusap i-refresh ang iyong pahina at ulitin uli.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'I-edit',
    'LBL_EDIT_BUTTON_TITLE' => 'I-edit',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Kopyahin',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Kopyahin',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'd',
    'LBL_DELETE_BUTTON_LABEL' => 'Tanggalin',
    'LBL_DELETE_BUTTON_TITLE' => 'Tanggalin',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Bulk aksyon',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Aksyon',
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
    'LBL_SAVE_BUTTON_LABEL' => 'I-seyb',
    'LBL_NEW_EM_SURVEY' => 'New Survey Email',
    'LBL_NEW_EM_TRANSACTIONAL' => 'New Transactional Email',
    'LBL_NEW_EM_MARKETING' => 'New Marketing Email',
    'LBL_NEW_SURVEY' => 'New Survey',
    'LBL_WEB_TO_LEAD' => 'New Web to Person Form',
    'LBL_TYPE' => 'Uri',
    'LBL_DATE_START' => 'Date Start',
    'LBL_SEND_DATE' => 'Ipadala ang petsa',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Iskedyul',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Unable to unschedule as not scheduled',
    'LBL_SAVE_BUTTON_TITLE' => 'I-seyb',
    'LBL_SAVE_CONTINUE_LABEL' => 'Save And Continue',
    'LBL_CANCEL_BUTTON_KEY' => 'l',
    'LBL_CANCEL_BUTTON_LABEL' => 'Kanselahin',
    'LBL_CANCEL_BUTTON_TITLE' => 'Kanselahin',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => 'Pito',
    'LBL_ADV_SEARCH_LNK_KEY' => 'Walo',
    'LBL_FIRST_INPUT_SEARCH_KEY' => 'Siyam',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Annual Revenue By Accounts',
    'PIPELINE_BY_SALES_STAGE' => 'Pipeline sa pamamagitan ng sales stage',
    'LEADS_BY_SOURCE' => 'Leads By Source',
    'LEADS_BY_STATUS' => 'Leads By Status',
    'ACCOUNT_TYPES_PER_MONTH' => 'New Accounts by Month',

    'ERR_CONNECTOR_NOT_ARRAY' => 'ang konektor array sa {0} mali ay hindi nilinaw o walang laman at hindi na magagamit.',
    'ERR_SUHOSIN' => 'Ang pag-uplowd ng stream ay hinarangan sa pamamagitan ng suhosin. pakiusap idagdag &quot;i-uplowd&quot; sa suhosin.tagapagpatupad.isama.whitelist (Tignan ang suitecrm.log para sa karagdagang impormasyon)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Ang masamang tugon mula sa server',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Kowt',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Ang presyo ng pagbebenta',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Mano-mano',
        '5' => 'Kada limang minuto',
        '15' => 'Kada labing limang minuto',
        '30' => 'Mga Kada tatlumpung minuto',
        '60' => 'Kada oras',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Ang isang paalala ay walang laman o hindi tama.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Ang paalala ay hindi nakatakda para sa isang popup o email.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Walang paalala para sa mga inanyayahan.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Ang mga inanyayahan ay hindi kasama sa anumang paalala, gusto mo bang alisin ang paalala?',
    'LBL_DELETE_REMINDER' => 'Ang paalala ay tanggalin',
    'LBL_OK' => 'Ayos',
    'LBL_PROCEED' => 'Proceed',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Ang mga haligiay pumili',
    'LBL_COLUMN_CHOOSER' => 'Ang tagapili ng haligi',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Ang mga pagbabago ay i-seyb',
    'LBL_DISPLAYED' => 'Ang ipinapakita',
    'LBL_HIDDEN' => 'Nakatago',
    'ERR_EMPTY_COLUMNS_LIST' => 'Kahit na, Ang isang elemento ay kinakailangan',

    'LBL_FILTER_HEADER_TITLE' => 'Ang salaan',

    'LBL_CATEGORY' => 'Kategorya',
    'LBL_LIST_CATEGORY' => 'Kategorya',
    'ERR_FACTOR_TPL_INVALID' => 'Hindi pwede ang Factor na pagpapatunay na mensahe, Paki-kontak sa iyong administrator.',
    'LBL_SUBTHEMES' => 'Estilo',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Madaling araw',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Araw',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Gabi',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Gabi',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Tanghali',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Ang draft ay balewalain',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Ang email na ito ay tatanggalan ng operasyon, gusto mo bang ipagpatuloy?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Exit compose dialog',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'By leaving the compose dialog all entered information will be lost, do you wish to continue?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Ang email template ay mag-aaply',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Ang mga patlang ng katawan at paksa ng email ay susuriin ng operasyon, gusto mo bang ipagpatuloy?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Kumpirmadong Opt In',
    'LBL_OPT_IN_TITLE' => 'Sa Opt',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Kumpirmadong Opt In petsa',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Kumpirmadong Opt In petsa ng pagdala',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Kumpirmadong Opt In Bigong petsa',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Kumpirmahina ng Opt sa Token',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Opt In Template ng Email ay hindi nakakumpigura. Paki-setup sa mga setting ng Email.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Opt In ay nangangailangan ng email na may kaugnayan sa Account/Contact/Lead/Target',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Hindi-inheritable na grupo',
    'LBL_PRIMARY_GROUP' => "Primaryang grupo",

    // footer
    'LBL_SUITE_TOP' => 'Sa itaas ay bumalik',
    'LBL_SUITE_SUPERCHARGED' => 'Nasubrahan ng charge ng SuiteCRM',
    'LBL_SUITE_POWERED_BY' => 'Pinatatakbo ng SugarCRM',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'Ang programang ito ay libreng software; pwede mong i-redistribute ito at/o baguhin ito sa ilalim ng mga termino ng GNU Affero GeneralP Public License bersyon 3 bilang nai-publish ng Free Software Foundation, kabilang ang karagdagang pahintulot na naset sa harap ng ulunan ng source code.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'I-reset ang password',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Magpadala ng Kumpirmahin ang Opt in na Email',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Kumpirmahin ang Opt In na Email na pagpapadala lang para sa Accounts/Contacts/Leads/Prospects',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Kumpirmahin ang Opt in na Email na pagpapadala ay hindi gumagana, paganahin ang Kumpirmahin ang Opt in na opsyon sa mga setting ng Email o makipag-ugnayan sa iyong Administrator.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Kumpirmahin ang Opt In na Email na pagpapadala ay hindi posible dahil ang kontak ay hindi pangunahing Email Address',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Kumpirmahin ang Opt In na Email na pagpapadala ay nabigo',
    'LBL_CONFIRM_EMAIL_SENT' => 'Kumpirmahin ang Opt In na Email ay naipadala ng matagumpay',

    'LBL_SEND_TEST_EMAIL' => 'Ang email ay susubukang magpadala',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Please select the Email Addresses / User(s) and/or Target List(s) to send to.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'Email sent successfully',
    'LBL_PROSPECT_LIST_NAME' => 'Mga listahan ng target',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'DISPLAYED',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'HIDDEN',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Ang pagsasara',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'I-save ang mga pagbabago',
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
    'LBL_ENABLE' => 'Paganahin',
    'LBL_ENABLED' => 'Paganahin',
    'LBL_DISABLE' => 'Di-paganahin',
    'LBL_GENERATED' => 'Generated',
    'LBL_REGENERATE_CODES' => 'Regenerate',
    'LBL_REGENERATED_BACKUP_CODES' => 'Backup Codes Regenerated'

);

$app_list_strings['moduleList']['Library'] = 'Bahay aklatan';
$app_list_strings['moduleList']['EmailAddresses'] = 'Email address';
$app_list_strings['project_priority_default'] = 'Katamtaman';
$app_list_strings['project_priority_options'] = array(
    'High' => 'Mataas',
    'Medium' => 'Katamtaman',
    'Low' => 'Mababa',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Pagpayag',
    'contract' => 'Kontrata',
    'legal_obligation' => 'Ang legal na obligasyon',
    'protection_of_interest' => 'Pangangalaga ng interes',
    'public_interest' => 'Ang pampublikong interes',
    'legitimate_interest' => 'Ang lehitimong interes',
    'withdrawn' => 'Nakaurong',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Website',
    'phone' => 'Telepono',
    'given_to_user' => 'Ibinigay ng User',
    'email' => 'Ang email',
    'third_party' => 'Ikatlong Partido',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Kaalaman Base';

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
    'BOUVET ISLAND' => 'BOUVET',
    'BRAZIL' => 'BRAZIL',
    'BRITISH ANTARCTICA TERRITORY' => 'BRITISH ANTARCTICA TERITORYO',
    'BRITISH INDIAN OCEAN TERRITORY' => 'TERITORYO NG KARAGATAN NG BRITISH INDIAN',
    'BRITISH VIRGIN ISLANDS' => 'Mga Isla ng BRITISH VIRGIN',
    'BRITISH WEST INDIES' => 'BRITISH WEST INDIES',
    'BRUNEI' => 'BRUNEI',
    'BULGARIA' => 'BULGARIA',
    'BURKINA FASO' => 'BURKINA',
    'BURUNDI' => 'BURUNDI',
    'CAMBODIA' => 'CAMBODIA',
    'CAMEROON' => 'CAMEROON',
    'CANADA' => 'CANADA',
    'CANAL ZONE' => 'Purok ng daluyan',
    'CANARY ISLAND' => 'Isla ng CANARY',
    'CAPE VERDI ISLANDS' => 'Mga Isla ng CAPE VERDI',
    'CAYMAN ISLANDS' => 'Mga Isla ng CAYMAN',
    'CHAD' => 'CHAD',
    'CHANNEL ISLAND UK' => 'CHANNEL ISLAND UK',
    'CHILE' => 'CHILE',
    'CHINA' => 'Tsina',
    'CHRISTMAS ISLAND' => 'Isla ng CHRISTMAS',
    'COCOS (KEELING) ISLAND' => 'Isla ng COCOS (KEELING)',
    'COLOMBIA' => 'COLOMBIA',
    'COMORO ISLANDS' => 'Mga isla ng COMORO',
    'CONGO' => 'CONGO',
    'CONGO KINSHASA' => 'CONGO KINSHASA',
    'COOK ISLANDS' => 'Mga isla ng COOK',
    'COSTA RICA' => 'COSTA RICA',
    'CROATIA' => 'CROATIA',
    'CUBA' => 'CUBA',
    'CURACAO' => 'CURACAO',
    'CYPRUS' => 'CYPRUS',
    'CZECH REPUBLIC' => 'Republika ng CZECH',
    'DAHOMEY' => 'DAHOMEY',
    'DENMARK' => 'DENMARK',
    'DJIBOUTI' => 'DJIBOUTI',
    'DOMINICA' => 'DOMINICA',
    'DOMINICAN REPUBLIC' => 'Republika ng DOMINICAN',
    'DUBAI' => 'DUBAI',
    'ECUADOR' => 'ECUADOR',
    'EGYPT' => 'Ehipto',
    'EL SALVADOR' => 'El SALVADOR',
    'EQUATORIAL GUINEA' => 'EQUATORIAL GUINEA',
    'ESTONIA' => 'ESTONIA',
    'ETHIOPIA' => 'ETHIOPIA',
    'FAEROE ISLANDS' => 'Mga isla ng FAEROE',
    'FALKLAND ISLANDS' => 'Mga isla ng FALKLAND',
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
    'IRAQ' => 'V',
    'IRELAND' => 'Ireland',
    'ISRAEL' => 'Israel',
    'ITALY' => 'Italy',
    'IVORY COAST' => 'Baybayin ng ivory',
    'JAMAICA' => 'Jamaica',
    'JAPAN' => 'Japan',
    'JORDAN' => 'Jordan',
    'KAZAKHSTAN' => 'Kazakhstan',
    'KENYA' => 'Kenya',
    'KOREA' => 'Korea',
    'KOREA, SOUTH' => 'TImog Korea',
    'KUWAIT' => 'Kuwait',
    'KYRGYZSTAN' => 'Kyrgzstan',
    'LAOS' => 'Laos',
    'LATVIA' => 'Latvia',
    'LEBANON' => 'Lebanon',
    'LEEWARD ISLANDS' => 'Isla ng Leeward',
    'LESOTHO' => 'Lesotho',
    'LIBYA' => 'Libya',
    'LIECHTENSTEIN' => 'Liechtenstein',
    'LITHUANIA' => 'Lithuania',
    'LUXEMBOURG' => 'Luxembourg',
    'MACAO' => 'Macao',
    'MACEDONIA' => 'Macedonia',
    'MADAGASCAR' => 'Madagascar',
    'MALAWI' => 'Malawi',
    'MALAYSIA' => 'MALAYSIA',
    'MALDIVES' => 'MALDIVES',
    'MALI' => 'MALI',
    'MALTA' => 'MALTA',
    'MARTINIQUE' => 'MARTINIQUE',
    'MAURITANIA' => 'Mauritania',
    'MAURITIUS' => 'MAURITIUS',
    'MELANESIA' => 'MELANESIA',
    'MEXICO' => 'Mehiko',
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
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'Niyutral na purok ng NETHERLANDS ANTILLES',
    'NEW CALADONIA' => 'NEW CALADONIA',
    'NEW HEBRIDES' => 'NEW HEBRIDES',
    'NEW ZEALAND' => 'NEW ZEALAND',
    'NICARAGUA' => 'NICARAGUA',
    'NIGER' => 'NIGER',
    'NIGERIA' => 'NIGERIA',
    'NORFOLK ISLAND' => 'Isla ng NORFOLK',
    'NORWAY' => 'NORWAY',
    'OMAN' => 'OMAN',
    'OTHER' => 'At ibang',
    'PACIFIC ISLAND' => 'Isla ng PACIFIC',
    'PAKISTAN' => 'PAKISTAN',
    'PANAMA' => 'PANAMA',
    'PAPUA NEW GUINEA' => 'PAPUA NEW GUINEA',
    'PARAGUAY' => 'PARAGUAY',
    'PERU' => 'PERU',
    'PHILIPPINES' => 'Pilipinas',
    'POLAND' => 'POLAND',
    'PORTUGAL' => 'PORTUGAL',
    'PORTUGUESE TIMOR' => 'SILANGANG TIMOR',
    'PUERTO RICO' => 'PUERTO RICO',
    'QATAR' => 'QATAR',
    'REPUBLIC OF BELARUS' => 'REPUBLIKA ng BELARUS',
    'REPUBLIC OF SOUTH AFRICA' => 'REPUBLIKA ng timog afrika',
    'REUNION' => 'PAGSASAMA-SAMA MULI',
    'ROMANIA' => 'ROMANIA',
    'RUSSIA' => 'RUSSIA',
    'RWANDA' => 'RWANDA',
    'RYUKYU ISLANDS' => 'KAPULUAN NG RYUKYU',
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
    'SOUTH YEMEN' => 'TIMOG YEMEN',
    'SPAIN' => 'ESPANYA',
    'SPANISH SAHARA' => 'SPANISH SAHARA',
    'SRI LANKA' => 'SRI LANKA',
    'ST. KITTS AND NEVIS' => 'ST. KITTS AND NEVIS',
    'ST. LUCIA' => 'ST. LUCIA',
    'SUDAN' => 'SUDAN',
    'SURINAM' => 'SURINAM',
    'SW AFRICA' => 'SW Africa',
    'SWAZILAND' => 'SWAZILAND',
    'SWEDEN' => 'SWEDEN',
    'SWITZERLAND' => 'SWITZERLAND',
    'SYRIA' => 'SYRIA',
    'TAIWAN' => 'TAIWAN',
    'TAJIKISTAN' => 'Tajikistan',
    'TANZANIA' => 'Tanzania',
    'THAILAND' => 'Thailand',
    'TONGA' => 'Tonga',
    'TRINIDAD' => 'Trinidad',
    'TUNISIA' => 'Tunisia',
    'TURKEY' => 'TURKEY',
    'UGANDA' => 'UGANDA',
    'UKRAINE' => 'UKRAINE',
    'UNITED ARAB EMIRATES' => 'United Arab Emirates',
    'UNITED KINGDOM' => 'United Kingdom',
    'URUGUAY' => 'URUGUAY',
    'US PACIFIC ISLAND' => 'US Pacific Island',
    'US VIRGIN ISLANDS' => 'U. S. VIRGIN ISLANDS',
    'USA' => 'USA',
    'UZBEKISTAN' => 'Uzbekistan',
    'VANUATU' => 'Vanuatu',
    'VATICAN CITY' => 'Vatican City',
    'VENEZUELA' => 'Venezuela',
    'VIETNAM' => 'Vietnam',
    'WAKE ISLAND' => 'Isla ng Karamdaman',
    'WEST INDIES' => 'West Indies',
    'WESTERN SAHARA' => 'Kanlurang Sahara',
    'YEMEN' => 'Yemen',
    'ZAIRE' => 'Zaire',
    'ZAMBIA' => 'Zambia',
    'ZIMBABWE' => 'Zimbabwe',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'Big-5 (Taiwan at Hong Kong)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS Cyrillic)',
    'CP1252' => 'CCP1252 (MS Western European & US)',
    'EUC-CN' => 'EUC-CN (Pinasimple Chinese GB2312)',
    'EUC-JP' => 'EUC-JP (Unix Hapon)',
    'EUC-KR' => 'EUC-KR (Korean)',
    'EUC-TW' => 'EUC_TW (taiwanese)',
    'ISO-2022-JP' => 'ISO-2022-JP (Japanese)',
    'ISO-2022-KR' => 'ISO-2022-KR (Korean)',
    'ISO-8859-1' => 'ISO-8859-1 (Kanlurang Europa at US)',
    'ISO-8859-2' => 'ISO-8859-2 (Gitna at Silangang Europa)',
    'ISO-8859-3' => 'ISO-8859-3 (Latin 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Latin 4)',
    'ISO-8859-5' => 'ISO-8859-5 (Cyrillic)',
    'ISO-8859-6' => 'ISO-8859-6 (Arabic)',
    'ISO-8859-7' => 'ISO-8859-7 (Greyigo)',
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
    'Africa/Banjul' => 'Africa/Bangui',
    'Africa/Accra' => 'Africa/Asmera',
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
    'Africa/Lagos' => 'Africa/Lagos',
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
    'Africa/Tunis' => 'Ang Africa/Tunis',
    'Africa/Kampala' => 'Ang Africa/Kampala',
    'Africa/Lusaka' => 'Ang Africa/Lusaka',
    'Africa/Harare' => 'Ang Africa/Harare',
    'Antarctica/Casey' => 'Ang Antarctica/Casey',
    'Antarctica/Davis' => 'Ang Antarctica/Davis',
    'Antarctica/Mawson' => 'Ang Antarctica/Mawson',
    'Indian/Kerguelen' => 'Ang Indian/Kerguelen',
    'Antarctica/DumontDUrville' => 'Ang Antarctica/DumontDUrville',
    'Antarctica/Syowa' => 'Ang Antarctica/Syowa',
    'Antarctica/Vostok' => 'Ang Antarctica/Vostok',
    'Antarctica/Rothera' => 'Ang Antarctica/Rothera',
    'Antarctica/Palmer' => 'Ang Antarctica/Palmer',
    'Antarctica/McMurdo' => 'Ang Antarctica/McMurdo',
    'Asia/Kabul' => 'Ang Asya/Kabul',
    'Asia/Yerevan' => 'Ang Asya/Yereven',
    'Asia/Baku' => 'Ang Asya/Baku',
    'Asia/Bahrain' => 'Ang Asya/Bahrain',
    'Asia/Dhaka' => 'Ang Asya/Dhaka',
    'Asia/Thimphu' => 'Ang Asya/Thimphu',
    'Indian/Chagos' => 'Ang Indian/Chagos',
    'Asia/Brunei' => 'Ang Asya/Brunei',
    'Asia/Rangoon' => 'Ang Asya/Rangoon',
    'Asia/Phnom_Penh' => 'Ang Asya/Phnom Penh',
    'Asia/Beijing' => 'Ang Asya/Beijing',
    'Asia/Harbin' => 'Ang Asya/Harbin',
    'Asia/Shanghai' => 'Ang Asya/Shanghai',
    'Asia/Chongqing' => 'Ang Asya/Chongqing',
    'Asia/Urumqi' => 'Ang Asya/Urumqi',
    'Asia/Kashgar' => 'Ang Asya/Kashgar',
    'Asia/Hong_Kong' => 'Ang Asya/Hong Kong',
    'Asia/Taipei' => 'Ang Asya/Taipei',
    'Asia/Macau' => 'Ang Asya/Macau',
    'Asia/Nicosia' => 'Ang Asya/Nicosia',
    'Asia/Tbilisi' => 'Ang Asya/Tbilisi',
    'Asia/Dili' => 'Ang Asya/Dili',
    'Asia/Calcutta' => 'Ang Asya/Calcutta',
    'Asia/Jakarta' => 'Ang Asya/Jakarta',
    'Asia/Pontianak' => 'Ang Asya/Pontianak',
    'Asia/Makassar' => 'Ang Asya/Makassar',
    'Asia/Jayapura' => 'Ang Asya/Jayapura',
    'Asia/Tehran' => 'Ang Asya/Tehran',
    'Asia/Baghdad' => 'Ang Asya/Baghdad',
    'Asia/Jerusalem' => 'Ang Asya/Jerusalem',
    'Asia/Tokyo' => 'Ang Asya/Tokyo',
    'Asia/Amman' => 'Ang Asya/Amman',
    'Asia/Almaty' => 'Ang Asya/Almaty',
    'Asia/Qyzylorda' => 'Ang Asya/Qzylorda',
    'Asia/Aqtobe' => 'Ang Asya/Aqtobe',
    'Asia/Aqtau' => 'Ang Asya/Aqtau',
    'Asia/Oral' => 'Ang Asya/Oral',
    'Asia/Bishkek' => 'Ang Asya/Bishkek',
    'Asia/Seoul' => 'Ang Asya/Seoul',
    'Asia/Pyongyang' => 'Ang Asya/Pyongyang',
    'Asia/Kuwait' => 'Ang Asya/Kuwait',
    'Asia/Vientiane' => 'Ang Asya/Vientiane',
    'Asia/Beirut' => 'Ang Asya/Beirut',
    'Asia/Kuala_Lumpur' => 'Ang Asya/Kuala Lumpur',
    'Asia/Kuching' => 'Ang Asya/Kuching',
    'Indian/Maldives' => 'Indian/Maldives',
    'Asia/Hovd' => 'Ang Asya/Hovd',
    'Asia/Ulaanbaatar' => 'Ang Asya/Ulaanbaatar',
    'Asia/Choibalsan' => 'Ang Asya/Choibalsan',
    'Asia/Katmandu' => 'Ang Asya/Katmandu',
    'Asia/Muscat' => 'Ang Asya/Macau',
    'Asia/Karachi' => 'Ang Asya/Karachi',
    'Asia/Gaza' => 'Ang Asya/Gaza',
    'Asia/Manila' => 'Ang Asya/Manila',
    'Asia/Qatar' => 'Ang Asya/Qatar',
    'Asia/Riyadh' => 'Ang Asya/Riyadh',
    'Asia/Singapore' => 'Ang Asya/Singapore',
    'Asia/Colombo' => 'Ang Asya/Colombo',
    'Asia/Damascus' => 'Ang Asya/Damasco',
    'Asia/Dushanbe' => 'Ang Asya/Dushanbe',
    'Asia/Bangkok' => 'Ang Asya/Bangkok',
    'Asia/Ashgabat' => 'Ang Asya/Ashgabat',
    'Asia/Dubai' => 'Ang Asya/Dubai',
    'Asia/Samarkand' => 'Ang Asya/Samarkand',
    'Asia/Tashkent' => 'Ang Asya/Tashkent',
    'Asia/Saigon' => 'Ang Asya/Saigon',
    'Asia/Aden' => 'Ang Asya/Aden',
    'Australia/Darwin' => 'Australia/Darwin',
    'Australia/Perth' => 'Australia Perth',
    'Australia/Brisbane' => 'Australia/Brisbane',
    'Australia/Lindeman' => 'Australia/Lindeman',
    'Australia/Adelaide' => 'Australia/Adelaide',
    'Australia/Hobart' => 'Australia/nagdurugtong sa Hobart',
    'Australia/Currie' => 'Australia/Currie',
    'Australia/Melbourne' => 'Australia/Melbourne',
    'Australia/Sydney' => 'Australia/Sydney',
    'Australia/Broken_Hill' => 'Australia/nasira burol',
    'Indian/Christmas' => 'Indian/Pasko',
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
    'Pacific/Kosrae' => 'Ang Pacific/Kosrae',
    'Pacific/Nauru' => 'Ang Pacific/Nauru',
    'Pacific/Noumea' => 'Ang Pacific/Noumea',
    'Pacific/Auckland' => 'Ang Pacific/Auckland
',
    'Pacific/Chatham' => 'Ang Pacific/Chatham
 ',
    'Pacific/Niue' => 'Ang Pacific/Niue',
    'Pacific/Norfolk' => 'Ang Pacific/Norfolk',
    'Pacific/Palau' => 'Ang Pacific/Palau
 ',
    'Pacific/Port_Moresby' => 'Ang Pacific/Port Moresby',
    'Pacific/Pitcairn' => 'Ang Pacific/Pitcairn',
    'Pacific/Pago_Pago' => 'Ang Pacific/Pago Pago',
    'Pacific/Apia' => 'Ang Pacific/Apia',
    'Pacific/Guadalcanal' => 'Ang Pacific/Guadalcanal',
    'Pacific/Fakaofo' => 'Ang Pacific/Fakaofo',
    'Pacific/Tongatapu' => 'Ang Pacific/Tongatapu',
    'Pacific/Funafuti' => 'Ang Pacific/Funafuti
 ',
    'Pacific/Johnston' => 'Ang Pacific/Johnston',
    'Pacific/Midway' => 'Pacific/Midway',
    'Pacific/Wake' => 'Ang Pacific/Wake
 ',
    'Pacific/Efate' => 'Ang Pacific/Efate',
    'Pacific/Wallis' => 'Ang Pacific/Wallis',
    'Europe/London' => 'Ang Europe/London
 ',
    'Europe/Dublin' => 'Ang Europe/Dublin
 
',
    'WET' => 'WET',
    'CET' => 'CET',
    'MET' => 'MET',
    'EET' => 'EET',
    'Europe/Tirane' => 'Ang Europe/Tirane',
    'Europe/Andorra' => 'Ang Europe/Andorra
 ',
    'Europe/Vienna' => 'Ang Europe/Vienna
',
    'Europe/Minsk' => 'Ang Europe/Minsk',
    'Europe/Brussels' => 'Ang Europe/Brussels
 ',
    'Europe/Sofia' => 'Ang Europe/Sofia',
    'Europe/Prague' => 'Ang Europe/Prague',
    'Europe/Copenhagen' => 'Ang Europe/Copenhagen',
    'Atlantic/Faeroe' => 'Ang Atlantic/Faeroe',
    'America/Danmarkshavn' => 'Ang America/Danmarkshavn',
    'America/Scoresbysund' => 'Ang America/Scoresbysund',
    'America/Godthab' => 'Ang America/Scoresbysund',
    'America/Thule' => 'Ang America/Thule',
    'Europe/Tallinn' => 'Ang Europe/Tallinn',
    'Europe/Helsinki' => 'Ang Europe/Helsinki',
    'Europe/Paris' => 'Ang Europe/Paris',
    'Europe/Berlin' => 'Ang Europe/Berlin',
    'Europe/Gibraltar' => 'Ang Europe/Gibraltar',
    'Europe/Athens' => 'Ang Europe/Athens',
    'Europe/Budapest' => 'Ang Europe/Budapest',
    'Atlantic/Reykjavik' => 'Ang Atlantic/Reykjavik
 ',
    'Europe/Rome' => 'Ang Europe/Rome
 ',
    'Europe/Riga' => 'Ang Europe/Riga
 ',
    'Europe/Vaduz' => 'Ang Europe/Vaduz',
    'Europe/Vilnius' => 'Ang Europe/Vilnius',
    'Europe/Luxembourg' => 'Ang Europe/Luxembourg',
    'Europe/Malta' => 'Ang Europe/Malta
 ',
    'Europe/Chisinau' => 'Ang Europe/Chisinau',
    'Europe/Monaco' => 'Ang Europe/Monaco',
    'Europe/Amsterdam' => 'Ang Europe/Amsterdam',
    'Europe/Oslo' => 'Ang Europe/Oslo',
    'Europe/Warsaw' => 'Ang Europe/Warsaw
 ',
    'Europe/Lisbon' => 'Ang Europe/Lisbon
 
',
    'Atlantic/Azores' => 'Ang Atlantic/Azores',
    'Atlantic/Madeira' => 'Ang Atlantic/Madeira',
    'Europe/Bucharest' => 'Ang Europe/Budapest',
    'Europe/Kaliningrad' => 'Ang Europe/Kaliningrad
',
    'Europe/Moscow' => 'Ang Europe/Moscow
 ',
    'Europe/Samara' => 'Ang Europe/Samara
 ',
    'Asia/Yekaterinburg' => 'Ang Asya/Yekaterinburg',
    'Asia/Omsk' => 'Ang Asya/Omsk',
    'Asia/Novosibirsk' => 'Ang Asya/Novosibirsk',
    'Asia/Krasnoyarsk' => 'Ang Asya/Krasnoyarsk',
    'Asia/Irkutsk' => 'Ang Asya/Irkutsk',
    'Asia/Yakutsk' => 'Ang Asya/Yakutsk',
    'Asia/Vladivostok' => 'Ang Asya/Vladivostok',
    'Asia/Sakhalin' => 'Ang Asya/Sakhalin',
    'Asia/Magadan' => 'Ang Asya/Magadan',
    'Asia/Kamchatka' => 'Ang Asya/Kamchatka',
    'Asia/Anadyr' => 'Ang Asya/Anadyr',
    'Europe/Belgrade' => 'Ang Europe/Belgrade',
    'Europe/Madrid' => 'Ang Europe/Madrid',
    'Africa/Ceuta' => 'Ang Africa/Ceuta',
    'Atlantic/Canary' => 'Ang Atlantic/Canary',
    'Europe/Stockholm' => 'Ang Europe/Stockholm',
    'Europe/Zurich' => 'Ang Europe/Zurich
 ',
    'Europe/Istanbul' => 'Ang Europe/Istanbul',
    'Europe/Kiev' => 'Ang Europe/Kiev',
    'Europe/Uzhgorod' => 'Ang Europe/Uzhgorod',
    'Europe/Zaporozhye' => 'Ang Europe/Zaporozhye',
    'Europe/Simferopol' => 'Ang Europe/Simferopol
 ',
    'America/New_York' => 'Ang America/New York
 ',
    'America/Chicago' => 'Ang America/Chicago
 ',
    'America/North_Dakota/Center' => 'Ang America/North Dakota/Center',
    'America/Denver' => 'Ang America/Denver
 ',
    'America/Los_Angeles' => 'Ang America/Los Angeles',
    'America/Juneau' => 'Ang America/Juneau
 ',
    'America/Yakutat' => 'Ang America/Yakutat
 ',
    'America/Anchorage' => 'Ang America/Anchorage
 ',
    'America/Nome' => 'Ang America/Nome',
    'America/Adak' => 'Ang America/Adak
 ',
    'Pacific/Honolulu' => 'Ang Pacific/Honolulu',
    'America/Phoenix' => 'Ang America/Phoenix',
    'America/Boise' => 'Ang America/Boise
 ',
    'America/Indiana/Indianapolis' => 'Ang America/Indiana/Indianapolis
 ',
    'America/Indiana/Marengo' => 'Ang America/Indiana/Marengo
 ',
    'America/Indiana/Knox' => 'Ang America/Indiana/Knox',
    'America/Indiana/Vevay' => 'Ang America/Indiana/Vevay
 ',
    'America/Kentucky/Louisville' => 'Ang America/Kentucky/Louisville
',
    'America/Kentucky/Monticello' => 'Ang America/Kentucky/Monticello',
    'America/Detroit' => 'Ang America/Detroit',
    'America/Menominee' => 'Ang America/Menominee',
    'America/St_Johns' => 'Ang America/St. Johns',
    'America/Goose_Bay' => 'Ang America/Goose_Bay',
    'America/Halifax' => 'Ang America/Halifax
 
',
    'America/Glace_Bay' => 'Ang America/Glace Bay',
    'America/Montreal' => 'Ang America/Montreal
 
',
    'America/Toronto' => 'Ang America/Toronto',
    'America/Thunder_Bay' => 'Ang America/Thunder Bay',
    'America/Nipigon' => 'Ang America/Nipigon',
    'America/Rainy_River' => 'Ang America/Rainy River',
    'America/Winnipeg' => 'Ang America/Winnipeg',
    'America/Regina' => 'Ang America/Regina',
    'America/Swift_Current' => 'Ang America/Swift Current',
    'America/Edmonton' => 'Ang America/Edmonton',
    'America/Vancouver' => 'Ang America/Vancouver',
    'America/Dawson_Creek' => 'Ang America/Dawson Creek',
    'America/Pangnirtung' => 'Ang America/Pangnirtung',
    'America/Iqaluit' => 'Ang America/Iqaluit',
    'America/Coral_Harbour' => 'Ang America/Coral Harbour
 
',
    'America/Rankin_Inlet' => 'Ang America/Rankin Inlet',
    'America/Cambridge_Bay' => 'Ang America/Cambridge Bay',
    'America/Yellowknife' => 'Ang America/Yellowknife',
    'America/Inuvik' => 'Ang America/Inuvik',
    'America/Whitehorse' => 'Ang America/Whitehorse',
    'America/Dawson' => 'Ang America/Dawson
 ',
    'America/Cancun' => 'Ang America/Cancun',
    'America/Merida' => 'Ang America/Merida',
    'America/Monterrey' => 'Ang America/Monterrey',
    'America/Mexico_City' => 'Ang America/Mexico City',
    'America/Chihuahua' => 'Ang America/Chihuahua',
    'America/Hermosillo' => 'Ang America/Hermosillo',
    'America/Mazatlan' => 'Ang America/Mazatlan',
    'America/Tijuana' => 'Ang America/Tijuana',
    'America/Anguilla' => 'Ang America/Anguilla 
',
    'America/Antigua' => 'Ang America/Antigua',
    'America/Nassau' => 'Ang America/Nassau',
    'America/Barbados' => 'Ang America/Barbados',
    'America/Belize' => 'Ang America/Belize
 ',
    'Atlantic/Bermuda' => 'Ang Atlantic/Bermuda',
    'America/Cayman' => 'Ang America/Cayman',
    'America/Costa_Rica' => 'Ang America/Costa Rica',
    'America/Havana' => 'Ang America/Havana',
    'America/Dominica' => 'Ang America/Dominica',
    'America/Santo_Domingo' => 'Ang America/Santo Domingo
 ',
    'America/El_Salvador' => 'Ang America/El Salvador',
    'America/Grenada' => 'Ang America/Grenada
 ',
    'America/Guadeloupe' => 'Ang America/Guadeloupe',
    'America/Guatemala' => 'Ang America/Guatemala',
    'America/Port-au-Prince' => 'Ang America/Port-au-Prince',
    'America/Tegucigalpa' => 'Ang America/Tegucigalpa',
    'America/Jamaica' => 'Ang America/Jamaica',
    'America/Martinique' => 'Ang America/Martinique',
    'America/Montserrat' => 'Ang America/Montserrat',
    'America/Managua' => 'Ang America/Managua',
    'America/Panama' => 'Ang America/Panama
 ',
    'America/Puerto_Rico' => 'Ang America/Puerto_Rico',
    'America/St_Kitts' => 'Ang America/St_Kitts',
    'America/St_Lucia' => 'Ang America/St_Lucia',
    'America/Miquelon' => 'Ang America/Miquelon',
    'America/St_Vincent' => 'Ang America/St. Vincent',
    'America/Grand_Turk' => 'Ang America/Grand Turk',
    'America/Tortola' => 'Ang America/Tortola',
    'America/St_Thomas' => 'Ang America/St. Thomas',
    'America/Argentina/Buenos_Aires' => 'Ang America/Argentina/Buenos Aires',
    'America/Argentina/Cordoba' => 'Ang America/Argentina/Cordoba',
    'America/Argentina/Tucuman' => 'Ang America/Argentina/Tucuman',
    'America/Argentina/La_Rioja' => 'Ang America/Argentina/La_Rioja',
    'America/Argentina/San_Juan' => 'Ang America/Argentina/San_Juan',
    'America/Argentina/Jujuy' => 'Ang America/Argentina/Jujuy',
    'America/Argentina/Catamarca' => 'Ang America/Argentina/Catamarca',
    'America/Argentina/Mendoza' => 'Ang America/Argentina/Mendoza',
    'America/Argentina/Rio_Gallegos' => 'Ang America/Argentina/Rio Gallegos',
    'America/Argentina/Ushuaia' => 'Ang America/Argentina/Ushuaia',
    'America/Aruba' => 'Ang America/Aruba',
    'America/La_Paz' => 'Ang America/La Paz',
    'America/Noronha' => 'Ang America/Noronha',
    'America/Belem' => 'Ang America/Belem',
    'America/Fortaleza' => 'Ang America/Fortaleza',
    'America/Recife' => 'Ang America/Recife',
    'America/Araguaina' => 'Ang America/Araguaina',
    'America/Maceio' => 'Ang America/Maceio',
    'America/Bahia' => 'Ang America/Bahia',
    'America/Sao_Paulo' => 'Ang America/Sao Paulo',
    'America/Campo_Grande' => 'Ang America/dito Grande',
    'America/Cuiaba' => 'Ang America/Cuiaba',
    'America/Porto_Velho' => 'Ang America/Porto_Velho',
    'America/Boa_Vista' => 'Ang America/Boa Vista',
    'America/Manaus' => 'Ang America/Manaus',
    'America/Eirunepe' => 'Ang America/Eirunepe',
    'America/Rio_Branco' => 'Ang America/Rio Branco',
    'America/Santiago' => 'Ang America/Santiago
 ',
    'Pacific/Easter' => 'Ang Pacific/Easter',
    'America/Bogota' => 'Ang America/Bogota',
    'America/Curacao' => 'Ang America/Curacao',
    'America/Guayaquil' => 'Ang America/Guayaquil
 
',
    'Pacific/Galapagos' => 'Ang Pacific/Galapagos',
    'Atlantic/Stanley' => 'Ang Atlantic/Stanley',
    'America/Cayenne' => 'Ang America/Cayenne',
    'America/Guyana' => 'Ang America/Guyana
 ',
    'America/Asuncion' => 'Ang America/Asuncion',
    'America/Lima' => 'Ang America/Lima',
    'Atlantic/South_Georgia' => 'Ang Atlantic/South Georgia',
    'America/Paramaribo' => 'Ang America/Paramaribo',
    'America/Port_of_Spain' => 'Ang America/Port-of-Spain',
    'America/Montevideo' => 'Ang America/Montevideo',
    'America/Caracas' => 'Ang America/Caracas',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'Webex',
    'GoToMeeting' => 'Pumunta sa pagpupulong',
    'IBMSmartCloud' => 'Ang IBM SmartCloud',
    'Google' => 'Google',
    'Box' => 'Box.net',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Mga kontak ng Google',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Ang Google Drive',
);
$app_list_strings['token_status'] = array(
    1 => 'Ang Hiling',
    2 => 'Akses',
    3 => 'Hindi wastong',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Ang kampanya',
    'email' => 'Ang email',
    'event' => 'Kaganapan',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Ang kampanya',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Ang kampanya',
    'email' => 'Ang email',
    'event' => 'Kaganapan',
    'system' => 'Sistema',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Kaalaman Base';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'Ang KB - kategorya';
$app_list_strings['aok_status_list']['Draft'] = 'Ang draft';
$app_list_strings['aok_status_list']['Expired'] = 'Pagkawalangbisa';
$app_list_strings['aok_status_list']['In_Review'] = 'Na sa pagsusuri';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Ang Pribado';
$app_list_strings['aok_status_list']['published_public'] = 'Publiko';

$app_list_strings['moduleList']['FP_events'] = 'Mga pangyayari';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Ang mga lokasyon';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Mga naimbitahan';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Hindi na imbitahan';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Dumalo';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Hindi dumalo';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Tanggapin ';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Tinanggihan';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Walang tugon';

$app_strings['LBL_STATUS_EVENT'] = 'Ang katayuan ay imbitahan';
$app_strings['LBL_ACCEPT_STATUS'] = 'Tanggapin ang estado';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Ang pahinang ito ay piliin';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Piliin ang lahat';
$app_strings['LBL_LISTVIEW_NONE'] = 'Wag piliin lahat';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Ang mga pangyayari ng kaso';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Ang mga kaso ay i-update';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '==========Pakiusap tumugon sa itaas ng linyang ito ==========';

//aop
$app_list_strings['case_state_default_key'] = 'Buksan';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Buksan',
        'Closed' => 'Pagsara',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'Bago',
        'Open_Assigned' => 'Inatasan',
        'Closed_Closed' => 'Pagsara',
        'Open_Pending Input' => 'Input ng Nakabinbin',
        'Closed_Rejected' => 'Tinanggihan',
        'Closed_Duplicate' => 'Kopyahin',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Nagiisang gumagamit',
        'Account' => 'Gumagamit ng akawant',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'Default na Sistema',
    'singleUser' => 'Nagiisaang gumagamit',
    'roundRobin' => 'Ikot- Robin',
    'leastBusy' => 'Hindi gaanong abala',
    'random' => 'Ang walang tiyak na layunin',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Mga ulat';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Ang mga kundisyon ng talaan';
$app_list_strings['moduleList']['AOR_Charts'] = 'Ang talaan ng mga tsart';
$app_list_strings['moduleList']['AOR_Fields'] = 'Ang talaan ng mga patlang';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Ang mga talaan na naka-iskedyul';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Ang katumbas na';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Hindi pantay na';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Mas malaki kaysa';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Mas mababa sa';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Mas malaki o katumabas ng';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Mas mababa o katumbas ng';
$app_list_strings['aor_operator_list']['Contains'] = 'Ang mga Naglalaman';
$app_list_strings['aor_operator_list']['Starts_With'] = 'May mga nagsisimula';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Nagtatapos sa mga';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'Taon o buwan o petsa';
$app_list_strings['aor_format_options']['m-d-Y'] = 'm-d-Y';
$app_list_strings['aor_format_options']['d-m-Y'] = 'd-m-Y';
$app_list_strings['aor_format_options']['Y/m/d'] = 'Y/m/d';
$app_list_strings['aor_format_options']['m/d/Y'] = 'm/d/Y';
$app_list_strings['aor_format_options']['d/m/Y'] = 'petsa o buwan o taon';
$app_list_strings['aor_format_options']['Y.m.d'] = 'Y.m.d';
$app_list_strings['aor_format_options']['m.d.Y'] = 'm.d.Y';
$app_list_strings['aor_format_options']['d.m.Y'] = 'd.m.Y';
$app_list_strings['aor_format_options']['Ymd'] = 'Ymd';
$app_list_strings['aor_format_options']['Y-m'] = 'Y-m';
$app_list_strings['aor_format_options']['Y'] = 'Y';
$app_list_strings['aor_condition_operator_list']['And'] = 'At';
$app_list_strings['aor_condition_operator_list']['OR'] = 'O';
$app_list_strings['aor_condition_type_list']['Value'] = 'Halaga';
$app_list_strings['aor_condition_type_list']['Field'] = 'Ang patlang';
$app_list_strings['aor_condition_type_list']['Date'] = 'Petsa';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Isa sa';
$app_list_strings['aor_condition_type_list']['Period'] = 'Panahon';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Ang gumagamit sa kasalukuyan';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Mga minuto';
$app_list_strings['aor_date_type_list']['hour'] = 'Mga oras';
$app_list_strings['aor_date_type_list']['day'] = 'Ang mga araw';
$app_list_strings['aor_date_type_list']['week'] = 'Mga linggo';
$app_list_strings['aor_date_type_list']['month'] = 'Mga buwan';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Ang mga oras sa negosyu';
$app_list_strings['aor_date_options']['now'] = 'Ngayon';
$app_list_strings['aor_date_options']['field'] = 'Ito ang patlang';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Pataas';
$app_list_strings['aor_sort_operator']['DESC'] = 'Pababa';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Bilangin';
$app_list_strings['aor_function_list']['MIN'] = 'Pinakamababa';
$app_list_strings['aor_function_list']['MAX'] = 'Pinakamataas';
$app_list_strings['aor_function_list']['SUM'] = 'Sam';
$app_list_strings['aor_function_list']['AVG'] = 'Average';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Bilangin';
$app_list_strings['aor_total_options']['SUM'] = 'Sam';
$app_list_strings['aor_total_options']['AVG'] = 'Average';
$app_list_strings['aor_chart_types']['bar'] = 'Ang bar tsart';
$app_list_strings['aor_chart_types']['line'] = 'Ang linya ng tsart';
$app_list_strings['aor_chart_types']['pie'] = 'Ang pie tsart';
$app_list_strings['aor_chart_types']['radar'] = 'Ang radar ng tsart';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Ang naka-stack na bar';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Ang nakapangkat na bar';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Buwanang';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Lingguhan';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Araw-araw';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Aktibo';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Hindi aktibo';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Ang email';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Gumagamit';
$app_list_strings['aor_email_type_list']['Users'] = 'Ang mga gumagamit';
$app_list_strings['aor_assign_options']['all'] = 'Ang lahat ng mga gumagamit';
$app_list_strings['aor_assign_options']['role'] = 'Ang lahat ng mga gumagamit ng kungkulin';
$app_list_strings['aor_assign_options']['security_group'] = 'Ang seguridad ng mga grupo ay gumagamit lahat';
$app_list_strings['date_time_period_list']['today'] = 'Sa araw na ito';
$app_list_strings['date_time_period_list']['yesterday'] = 'Kahapon';
$app_list_strings['date_time_period_list']['this_week'] = 'Ngayong linggo';
$app_list_strings['date_time_period_list']['last_week'] = 'Nakaraang linggo';
$app_list_strings['date_time_period_list']['last_month'] = 'Noong nakaraang buwan';
$app_list_strings['date_time_period_list']['this_month'] = 'Sa buwang ito';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Itong kuwarter';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Huling quarter';
$app_list_strings['date_time_period_list']['this_year'] = 'Sa taong ito';
$app_list_strings['date_time_period_list']['last_year'] = 'Nakaraang taon';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'sa';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'sa';
$app_strings['LBL_CRON_AT'] = 'sa';
$app_strings['LBL_CRON_RAW'] = 'Ang advans';
$app_strings['LBL_CRON_MIN'] = 'Minuto';
$app_strings['LBL_CRON_HOUR'] = 'Oras';
$app_strings['LBL_CRON_DAY'] = 'Araw';
$app_strings['LBL_CRON_MONTH'] = 'Buwan';
$app_strings['LBL_CRON_DOW'] = 'DOW';
$app_strings['LBL_CRON_DAILY'] = 'Araw-araw';
$app_strings['LBL_CRON_WEEKLY'] = 'Lingguhan';
$app_strings['LBL_CRON_MONTHLY'] = 'Buwanang';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Ang mga kontrata';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Ang mga invoice';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF- ng mga template';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Ang mga produkto - mga kategorya';
$app_list_strings['moduleList']['AOS_Products'] = 'Ang mga Produkto';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Ang linya ng mga item';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Ang mga grupo ng linya ng item';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Siping-banggit';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Analyst';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Ang katunggali';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Mga kustomer';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Integrasyon';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Kapitalista';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Kasama';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Pindutin';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Ang pag-asa';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'I-reseller';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'At iba pa';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Ang draft';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Ang negosasyon';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Naihatid';
$app_list_strings['quote_stage_dom']['On Hold'] = 'Sa hawak';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Nakumpirma';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Ang tinanggap ay sarado';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Sarado na nawala';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Sarado ang patay';
$app_list_strings['quote_term_dom']['Net 15'] = 'Nett 15';
$app_list_strings['quote_term_dom']['Net 30'] = 'Nett 30';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Naaprubahan';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Hindi naaprubahan';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7.5%';
$app_list_strings['vat_list']['17.5'] = '17.5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = 'Pct';
$app_list_strings['discount_list']['Amount'] = 'Amt';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Analyst';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Ang katunggali';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Mga kustomer';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Integrasyon';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Kapitalista';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Kasama';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Pindutin';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Ang pag-asa';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'I-reseller';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'At iba pa';
$app_list_strings['invoice_status_dom']['Paid'] = 'Bayad na';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Hindi bayad';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Kinansela';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Hindi na invoice';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Na invoice';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'Ang mga laptop';
$app_list_strings['product_category_dom']['Desktops'] = 'Ang mga desktop';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Ang mabuti';
$app_list_strings['product_type_dom']['Service'] = 'Paglilingkod';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Siping-banggit';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Ang mga invoice';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Mga kontrata';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Siping-banggit';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Ang mga invoice';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Mga kontrata';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Ang mga account';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Ang mga Kontak';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Ang mga naggagabay';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Hindi sinimulan';
$app_list_strings['contract_status_list']['In Progress'] = 'Isinasagawa';
$app_list_strings['contract_status_list']['Signed'] = 'Ang naka-sign';
$app_list_strings['contract_type_list']['Type'] = 'Ang Uri';
$app_strings['LBL_PRINT_AS_PDF'] = 'Ang print bilang PDS';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Pakiusap pumili ng isang template';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'Mali\nang mga tempalte ay walang natagpuan.\npakiusap pumunta sa PDF ng mga template ng modyul at lumikha ng isa';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Ang daloy ng trabaho';
$app_list_strings['moduleList']['AOW_Conditions'] = 'Ang mga kundisyon na daloy ng trabaho';
$app_list_strings['moduleList']['AOW_Processed'] = 'Ang proseso ng pag-audit';
$app_list_strings['moduleList']['AOW_Actions'] = 'Ang mga aksyon sa daloy ng trabaho';
$app_list_strings['aow_status_list']['Active'] = 'Aktibo';
$app_list_strings['aow_status_list']['Inactive'] = 'Hindi aktibo';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Ang katumbas na';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'Hindi pantay na';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Mas malaki kaysa';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Mas mababa sa';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Mas malaki o katumabas ng';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Mas mababa o katumbas ng';
$app_list_strings['aow_operator_list']['Contains'] = 'Naglalaman';
$app_list_strings['aow_operator_list']['Starts_With'] = 'May mga nagsisimula';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Nagtatapos sa mga';
$app_list_strings['aow_operator_list']['is_null'] = 'Ay walang bisa';
$app_list_strings['aow_process_status_list']['Complete'] = 'Kumpleto';
$app_list_strings['aow_process_status_list']['Running'] = 'Ang tumatakbo';
$app_list_strings['aow_process_status_list']['Pending'] = 'Naghihintay';
$app_list_strings['aow_process_status_list']['Failed'] = 'Nabigo';
$app_list_strings['aow_condition_operator_list']['And'] = 'At';
$app_list_strings['aow_condition_operator_list']['OR'] = 'O';
$app_list_strings['aow_condition_type_list']['Value'] = 'Halaga';
$app_list_strings['aow_condition_type_list']['Field'] = 'Ang patlang';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Ano mang pagbabago';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'Sa siguridad ng grupo';
$app_list_strings['aow_condition_type_list']['Date'] = 'Ang Petsa';
$app_list_strings['aow_condition_type_list']['Multi'] = 'Isa sa';
$app_list_strings['aow_action_type_list']['Value'] = 'Ang Halaga';
$app_list_strings['aow_action_type_list']['Field'] = 'Ang patlang';
$app_list_strings['aow_action_type_list']['Date'] = 'Ang Petsa';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Ang ng robin';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Ang mahigpit na tali';
$app_list_strings['aow_action_type_list']['Random'] = 'Ang walang tiyak na layunin';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Ang Halaga';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Ang patlang';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Ang mga minuto';
$app_list_strings['aow_date_type_list']['hour'] = 'Ang mga oras';
$app_list_strings['aow_date_type_list']['day'] = 'Ang mga araw';
$app_list_strings['aow_date_type_list']['week'] = 'Ang mga linggo';
$app_list_strings['aow_date_type_list']['month'] = 'Ang mga buwan';
$app_list_strings['aow_date_type_list']['year'] = 'Years';
$app_list_strings['aow_date_type_list']['business_hours'] = 'Ang mga oras sa negosyu';
$app_list_strings['aow_date_options']['now'] = 'Ngayon';
$app_list_strings['aow_date_options']['today'] = 'Sa araw na ito';
$app_list_strings['aow_date_options']['field'] = 'Ito ang patlang';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'Ang lahat ng mga gumagamit';
$app_list_strings['aow_assign_options']['role'] = 'Ang lahat ng mga gumagamit ng kungkulin';
$app_list_strings['aow_assign_options']['security_group'] = 'Ang seguridad ng mga grupo ay gumagamit lahat';
$app_list_strings['aow_email_type_list']['Email Address'] = 'Ang email';
$app_list_strings['aow_email_type_list']['Record Email'] = 'Ang talaan ng email';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Kaugnay ng patlang';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Gumagamit';
$app_list_strings['aow_email_type_list']['Users'] = 'Ang mga gumagamit';
$app_list_strings['aow_email_to_list']['to'] = 'Para kay';
$app_list_strings['aow_email_to_list']['cc'] = 'Cc';
$app_list_strings['aow_email_to_list']['bcc'] = 'Bcc';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Ang lahat ng mga talaan';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Ang mga bagong talaan';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Ang mga talaan ay nabago';
$app_list_strings['aow_run_when_list']['Always'] = 'Palagi';
$app_list_strings['aow_run_when_list']['On_Save'] = 'I-seyb lamang';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Ang Lamang sa Scheduler';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Ang mga proyekto - ng mga template';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Ang mga template ay naatasan ng proyekto';
$app_list_strings['relationship_type_list']['FS'] = 'Ang nasimulan ay tapusin';
$app_list_strings['relationship_type_list']['SS'] = 'Simula sa simula';
$app_list_strings['duration_unit_dom']['Days'] = 'Mga araw';
$app_list_strings['duration_unit_dom']['Hours'] = 'Ang mga oras';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Tingnan ang Gantt';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Tignan ang detalye';
$app_strings['LBL_CREATE_PROJECT'] = 'Nilikhang proyekto';

//gmaps
$app_strings['LBL_MAP'] = 'Mapa';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Ang longhitud';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Ang latitud';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Ang istado ng geocode';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Kinaroroonang pook';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Mga mapa';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Ang mga gumagawa ng mapa';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Ang mga lugar ng mapa';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Ang address cache ng mga mapa';

$app_list_strings['moduleList']['jjwp_Partners'] = 'Ang mga kososyo ng JJWP';

$app_list_strings['map_unit_type_list']['mi'] = 'Ang mga Milya';
$app_list_strings['map_unit_type_list']['km'] = 'Mga kilometro';

$app_list_strings['map_module_type_list']['Accounts'] = 'Ang mga akawnt';
$app_list_strings['map_module_type_list']['Contacts'] = 'Ang mga Kontak';
$app_list_strings['map_module_type_list']['Cases'] = 'Ang mga kaso';
$app_list_strings['map_module_type_list']['Leads'] = 'Ang mga naggagabay';
$app_list_strings['map_module_type_list']['Meetings'] = 'Ang mga pagpupulong';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Ang mga oportunidad';
$app_list_strings['map_module_type_list']['Project'] = 'Ang mga proyekto';
$app_list_strings['map_module_type_list']['Prospects'] = 'Ang mga target';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Ang akawnt';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Kontak';
$app_list_strings['map_relate_type_list']['Cases'] = 'Ang kaso';
$app_list_strings['map_relate_type_list']['Leads'] = 'Ang humantong';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Ang Pagpupulong';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Oportunidad';
$app_list_strings['map_relate_type_list']['Project'] = 'Ang proyekto';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Ang target';

$app_list_strings['marker_image_list']['accident'] = 'Aksidente';
$app_list_strings['marker_image_list']['administration'] = 'Ang pangangasiwa';
$app_list_strings['marker_image_list']['agriculture'] = 'Ang agrikultura';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Ang aircraft ay maliit';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Ang turismo ng eroplano';
$app_list_strings['marker_image_list']['airport'] = 'Ang paliparan';
$app_list_strings['marker_image_list']['amphitheater'] = 'Ang Amphitheater';
$app_list_strings['marker_image_list']['apartment'] = 'Paupahan';
$app_list_strings['marker_image_list']['aquarium'] = 'Ang akwaryum';
$app_list_strings['marker_image_list']['arch'] = 'Ang Arko';
$app_list_strings['marker_image_list']['atm'] = 'Atm';
$app_list_strings['marker_image_list']['audio'] = 'Ang audio';
$app_list_strings['marker_image_list']['bank'] = 'Bangko';
$app_list_strings['marker_image_list']['bank_euro'] = 'Bangko Euro';
$app_list_strings['marker_image_list']['bank_pound'] = 'Ang bangko libra';
$app_list_strings['marker_image_list']['bar'] = 'Ang Bar';
$app_list_strings['marker_image_list']['beach'] = 'Ang tabing -dagat';
$app_list_strings['marker_image_list']['beautiful'] = 'Maganda';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Ang Paradahan ng bisikleta';
$app_list_strings['marker_image_list']['big_city'] = 'Malaking Syudad';
$app_list_strings['marker_image_list']['bridge'] = 'Ang Tulay';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Ang modernong tulay';
$app_list_strings['marker_image_list']['bus'] = 'Ang Bus';
$app_list_strings['marker_image_list']['cable_car'] = 'Ang kable ng kotse';
$app_list_strings['marker_image_list']['car'] = 'Kotse';
$app_list_strings['marker_image_list']['car_rental'] = 'Ang upa sa kotse';
$app_list_strings['marker_image_list']['carrepair'] = 'Ang pagkukumpuni ng kotse';
$app_list_strings['marker_image_list']['castle'] = 'Ang kastilyo';
$app_list_strings['marker_image_list']['cathedral'] = 'Ang katedral';
$app_list_strings['marker_image_list']['chapel'] = 'Ang Kapilya';
$app_list_strings['marker_image_list']['church'] = 'Ang Simbahan';
$app_list_strings['marker_image_list']['city_square'] = 'Ang parisukat na lungsod';
$app_list_strings['marker_image_list']['cluster'] = 'Ang kumpol';
$app_list_strings['marker_image_list']['cluster_2'] = 'Ang dalawang kumpol';
$app_list_strings['marker_image_list']['cluster_3'] = 'Ang tatlong kumpol';
$app_list_strings['marker_image_list']['cluster_4'] = 'Ang apat na kumpol';
$app_list_strings['marker_image_list']['cluster_5'] = 'Ang limang kumpol';
$app_list_strings['marker_image_list']['coffee'] = 'Ang kape';
$app_list_strings['marker_image_list']['community_centre'] = 'Ang gitna ng komunidad';
$app_list_strings['marker_image_list']['company'] = 'Kompanya';
$app_list_strings['marker_image_list']['conference'] = 'Ang Kumperensya';
$app_list_strings['marker_image_list']['construction'] = 'Ang Konstruksiyon';
$app_list_strings['marker_image_list']['convenience'] = 'Ang Kaginhawahan';
$app_list_strings['marker_image_list']['court'] = 'Korte';
$app_list_strings['marker_image_list']['cruise'] = 'Ang maglayag';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Ang palitan ng pera';
$app_list_strings['marker_image_list']['customs'] = 'Ang mga pasadya';
$app_list_strings['marker_image_list']['cycling'] = 'Ang Pagbibisikleta';
$app_list_strings['marker_image_list']['dam'] = 'Ang Dam';
$app_list_strings['marker_image_list']['dentist'] = 'Dentista';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Ang Deptartment Store';
$app_list_strings['marker_image_list']['disability'] = 'Kapansanan';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Ang pakingan ay hindi pinagana';
$app_list_strings['marker_image_list']['doctor'] = 'Doktor';
$app_list_strings['marker_image_list']['dog_leash'] = 'Ang tali ng aso';
$app_list_strings['marker_image_list']['down'] = 'Pababa';
$app_list_strings['marker_image_list']['down_left'] = 'Ang pababa sa kaliwa';
$app_list_strings['marker_image_list']['down_right'] = 'Ang pababa sa kanan';
$app_list_strings['marker_image_list']['down_then_left'] = 'Bumaba pagkatapos ay sa kaliwa';
$app_list_strings['marker_image_list']['down_then_right'] = 'Pababa at pagkatapos ay ang kanan';
$app_list_strings['marker_image_list']['drugs'] = 'Droga';
$app_list_strings['marker_image_list']['elevator'] = 'Ang elevator';
$app_list_strings['marker_image_list']['embassy'] = 'Ang Embahada';
$app_list_strings['marker_image_list']['expert'] = 'Ang Dalubhasa';
$app_list_strings['marker_image_list']['factory'] = 'Ang Pabrika';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Ang Bumabagsak ang mga bato';
$app_list_strings['marker_image_list']['fast_food'] = 'Ang Mabilis na pagkain';
$app_list_strings['marker_image_list']['festival'] = 'Ang Festival';
$app_list_strings['marker_image_list']['fjord'] = 'Ang Fjord';
$app_list_strings['marker_image_list']['forest'] = 'Kagubatan';
$app_list_strings['marker_image_list']['fountain'] = 'Ang Bukal';
$app_list_strings['marker_image_list']['friday'] = 'Biyernes';
$app_list_strings['marker_image_list']['garden'] = 'Hardin';
$app_list_strings['marker_image_list']['gas_station'] = 'Ang Gas Station';
$app_list_strings['marker_image_list']['geyser'] = 'Ang Geyser';
$app_list_strings['marker_image_list']['gifts'] = 'Ang mga Kaloob';
$app_list_strings['marker_image_list']['gourmet'] = 'Ang Kritiko sa pagkain';
$app_list_strings['marker_image_list']['grocery'] = 'Ang Grocery';
$app_list_strings['marker_image_list']['hairsalon'] = 'Hairsalon';
$app_list_strings['marker_image_list']['helicopter'] = 'Elikoptero';
$app_list_strings['marker_image_list']['highway'] = 'Ang Highway';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Ang Makasaysayang Quarter';
$app_list_strings['marker_image_list']['home'] = 'Tirahan';
$app_list_strings['marker_image_list']['hospital'] = 'Ospital';
$app_list_strings['marker_image_list']['hostel'] = 'Ang Hostel';
$app_list_strings['marker_image_list']['hotel'] = 'Ang Hotel';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Ang Hotel 1 Star';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Ang mga star sa hotel 2';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Ang mga star sa hotel 3';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Ang mga star sa hotel 4';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Ang mga star sa hotel 5';
$app_list_strings['marker_image_list']['info'] = 'Impormasyon';
$app_list_strings['marker_image_list']['justice'] = 'Hustisya';
$app_list_strings['marker_image_list']['lake'] = 'Ang Lake';
$app_list_strings['marker_image_list']['laundromat'] = 'Ang labahan';
$app_list_strings['marker_image_list']['left'] = 'Kaliwa';
$app_list_strings['marker_image_list']['left_then_down'] = 'Kumaliwa pagkatapos bumaba';
$app_list_strings['marker_image_list']['left_then_up'] = 'Kumaliwa pagtapos umangat';
$app_list_strings['marker_image_list']['library'] = 'Bahay aklatan';
$app_list_strings['marker_image_list']['lighthouse'] = 'Bahay na umiilaw';
$app_list_strings['marker_image_list']['liquor'] = 'Alak';
$app_list_strings['marker_image_list']['lock'] = 'Kandado';
$app_list_strings['marker_image_list']['main_road'] = 'Ang pangunahing kalsada';
$app_list_strings['marker_image_list']['massage'] = 'Ang mensahe';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Ang tore ng mobile phone';
$app_list_strings['marker_image_list']['modern_tower'] = 'Ang toreng moderno';
$app_list_strings['marker_image_list']['monastery'] = 'Monasteryo';
$app_list_strings['marker_image_list']['monday'] = 'Lunes';
$app_list_strings['marker_image_list']['monument'] = 'Monumento';
$app_list_strings['marker_image_list']['mosque'] = 'Moske';
$app_list_strings['marker_image_list']['motorcycle'] = 'Motorsiklo';
$app_list_strings['marker_image_list']['museum'] = 'Museo';
$app_list_strings['marker_image_list']['music_live'] = 'Ang musika ay mabuhay';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Ang Langis bomba Jack';
$app_list_strings['marker_image_list']['pagoda'] = 'Pagoda';
$app_list_strings['marker_image_list']['palace'] = 'Ang palasyo';
$app_list_strings['marker_image_list']['panoramic'] = 'Malawak na tanawin';
$app_list_strings['marker_image_list']['park'] = 'Parke';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Ang parke at sumakay';
$app_list_strings['marker_image_list']['parking'] = 'Paradahan';
$app_list_strings['marker_image_list']['photo'] = 'Larawan';
$app_list_strings['marker_image_list']['picnic'] = 'Piknik';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Ang mga lugar na hindi na bisita';
$app_list_strings['marker_image_list']['places_visited'] = 'Ang mga lugar na binisita';
$app_list_strings['marker_image_list']['playground'] = 'Ang palaruan';
$app_list_strings['marker_image_list']['police'] = 'Pulis';
$app_list_strings['marker_image_list']['port'] = 'Ang port';
$app_list_strings['marker_image_list']['postal'] = 'Postal';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Ang papel sa linya ng kapangyarihan';
$app_list_strings['marker_image_list']['power_plant'] = 'Ang kapangyarihang halaman';
$app_list_strings['marker_image_list']['power_substation'] = 'Ang kapangyarihan ng substation';
$app_list_strings['marker_image_list']['public_art'] = 'Ang sining na pampubliko';
$app_list_strings['marker_image_list']['rain'] = 'Ulan';
$app_list_strings['marker_image_list']['real_estate'] = 'Ang tunay na ari-arian';
$app_list_strings['marker_image_list']['regroup'] = 'Ipangkat';
$app_list_strings['marker_image_list']['resort'] = 'Resort';
$app_list_strings['marker_image_list']['restaurant'] = 'Restawran';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Restawran ng african';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Ang restawrang barbecue';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Ang restawrang Buffet';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Ang restawran Chinese';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Ang restawran ng isda';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Ang restawran ng mga isdang Chip';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Ang restawran ng Gourmet';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Ang Restawran Griyego';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Ang Indian restawran';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Ang Italyano restawran';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Ang Restaurant Japanese';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Ang restawrang Kebab';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Ang Korean restawran';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Ang restawran ng Mediterranean';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Restawran ng Mexican';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Romantikong restawrant';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Ang restawrant ng Thai';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Ang restawran ng Turkish';
$app_list_strings['marker_image_list']['right'] = 'Kanan';
$app_list_strings['marker_image_list']['right_then_down'] = 'Kanan pagkatapos bumaba';
$app_list_strings['marker_image_list']['right_then_up'] = 'Kanan pagatapos bumaba';
$app_list_strings['marker_image_list']['saturday'] = 'Sabado';
$app_list_strings['marker_image_list']['school'] = 'Paaralan';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Pamilihan';
$app_list_strings['marker_image_list']['shore'] = 'Ang baybayin';
$app_list_strings['marker_image_list']['sight'] = 'Paningin';
$app_list_strings['marker_image_list']['small_city'] = 'Maliit na lungsod';
$app_list_strings['marker_image_list']['snow'] = 'Niyebe';
$app_list_strings['marker_image_list']['spaceport'] = 'Ang Spaceport';
$app_list_strings['marker_image_list']['speed_100'] = 'Isang daang bilis';
$app_list_strings['marker_image_list']['speed_110'] = 'Sampung bilis';
$app_list_strings['marker_image_list']['speed_120'] = 'Ang bilis na 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Ang bilis na 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Ang bilis na 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Ang bilis na 20';
$app_list_strings['marker_image_list']['speed_40'] = 'Ang bilis na 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Ang bilis na 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Ang bilis na 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Ang bilis na 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Ang bilis na 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Ang bilis na 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Ang Bilis ng umbok';
$app_list_strings['marker_image_list']['stadium'] = 'Ang Istadyum';
$app_list_strings['marker_image_list']['statue'] = 'Estatwa';
$app_list_strings['marker_image_list']['steam_train'] = 'Ang steam train';
$app_list_strings['marker_image_list']['stop'] = 'Tigil';
$app_list_strings['marker_image_list']['stoplight'] = 'Ang Stoplight';
$app_list_strings['marker_image_list']['subway'] = 'Ang Subway';
$app_list_strings['marker_image_list']['sun'] = 'Linggo';
$app_list_strings['marker_image_list']['sunday'] = 'Linggo';
$app_list_strings['marker_image_list']['supermarket'] = 'Ang Supermarket';
$app_list_strings['marker_image_list']['synagogue'] = 'Synagogue';
$app_list_strings['marker_image_list']['tapas'] = 'Tapas';
$app_list_strings['marker_image_list']['taxi'] = 'Taxi';
$app_list_strings['marker_image_list']['taxiway'] = 'Ang Taxiway';
$app_list_strings['marker_image_list']['teahouse'] = 'Ang Teahouse';
$app_list_strings['marker_image_list']['telephone'] = 'Telepono';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Ang Templo ng Hindu';
$app_list_strings['marker_image_list']['terrace'] = 'Ang Terrace';
$app_list_strings['marker_image_list']['text'] = 'Ang teksto';
$app_list_strings['marker_image_list']['theater'] = 'Teatro';
$app_list_strings['marker_image_list']['theme_park'] = 'Ang tema ng parke';
$app_list_strings['marker_image_list']['thursday'] = 'Huwebes';
$app_list_strings['marker_image_list']['toilets'] = 'Ang mga Inodoro';
$app_list_strings['marker_image_list']['toll_station'] = 'Ang Istasyon ng toll';
$app_list_strings['marker_image_list']['tower'] = 'Ang Tore';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Ang Camera sa pagpapatupad ng Trapiko';
$app_list_strings['marker_image_list']['train'] = 'Ang Tren';
$app_list_strings['marker_image_list']['tram'] = 'Ang tram';
$app_list_strings['marker_image_list']['truck'] = 'Ang Trak';
$app_list_strings['marker_image_list']['tuesday'] = 'Martes';
$app_list_strings['marker_image_list']['tunnel'] = 'Ang Lagusan';
$app_list_strings['marker_image_list']['turn_left'] = 'Bumaling sa kaliwa';
$app_list_strings['marker_image_list']['turn_right'] = 'Ibaling sa kanan';
$app_list_strings['marker_image_list']['university'] = 'Unibersidad';
$app_list_strings['marker_image_list']['up'] = 'Tumaas';
$app_list_strings['marker_image_list']['up_left'] = 'Ang kaliwa pataas';
$app_list_strings['marker_image_list']['up_right'] = 'Ang kanang pataas';
$app_list_strings['marker_image_list']['up_then_left'] = 'Pataas pagkatapos ay sa kaliwa';
$app_list_strings['marker_image_list']['up_then_right'] = 'Pataas pagkatapos ay kanan';
$app_list_strings['marker_image_list']['vespa'] = 'Vespa';
$app_list_strings['marker_image_list']['video'] = 'Ang Video';
$app_list_strings['marker_image_list']['villa'] = 'Ang Villa';
$app_list_strings['marker_image_list']['water'] = 'Tubig';
$app_list_strings['marker_image_list']['waterfall'] = 'Ang Talon';
$app_list_strings['marker_image_list']['watermill'] = 'Ang kiskisan ng tubig';
$app_list_strings['marker_image_list']['waterpark'] = 'Ang tubig sa parke';
$app_list_strings['marker_image_list']['watertower'] = 'Ang tubig sa tore';
$app_list_strings['marker_image_list']['wednesday'] = 'Miyerkules';
$app_list_strings['marker_image_list']['wifi'] = 'Wifi';
$app_list_strings['marker_image_list']['wind_turbine'] = '`Ang turbinang hangin';
$app_list_strings['marker_image_list']['windmill'] = 'Nagkiskisang hangin';
$app_list_strings['marker_image_list']['winery'] = 'Ang gawaan ng alak';
$app_list_strings['marker_image_list']['work_office'] = 'Ang trabaho sa opisina';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Ang site na pamana ng mundo';
$app_list_strings['marker_image_list']['zoo'] = 'Zoo';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Wala sa opisina';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'Sa isang pagpupulong';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'I-reschedule';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Pakiusap ipasok ang ini-reschedule na impormasyon';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Petsa:';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Dahilan:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Pakiusap ilagay ng wasto ang petsa';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Pakiusap pumili ng isang dahilan';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'I-reschedule';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Ang Kasaysayan ng pagtatangka ng tawag';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Ang mga pagtatangka ng tawag';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Ang Pamamahala ng Seguridad ng Suite';
$app_strings['LBL_SECURITYGROUP'] = 'Ang seguridad ng grupo';
$app_strings['LBL_ROLE'] = 'Tungkulin';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Paglalabas ng mga email akwant';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'External OAuth Connection';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'External OAuth Provider';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Ang mga detalye ng sosyal ng feed';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Ang salaan';

$app_strings['LBL_COLLECTION_TYPE'] = 'Uri';

$app_strings['LBL_ADD_TAB'] = 'Magdagdag ng mga Tab';
$app_strings['LBL_EDIT_TAB'] = 'I-edit ang tab';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SUITECRM DASHBOARD';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Ang pangalanng dashboard ay ipasok:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Ang mga nomero ng hali haligi:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Sigurado kabang gusto mong tanggalin ang';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'ang dashboard?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Idagdag ang pahina ng dashboard';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Alisin ang panganahing pahina ng dashboard';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Ang pahina ay palitan ng pangalan sa dashboard';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ACTIONS';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Ang mga gawain',
    'Meetings' => 'Ang mga pagpupulong',
    'Calls' => 'Ang mga tawag',
    'Notes' => 'Ang mga tandaan',
    'Emails' => 'Ang mga Email'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Ang editor ng bahagi ng template';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "Na-click mo ang layo mula sa patlang na iyong na-edit nang hindi na-i-seyb ito. 
I-click ang ok kung masaya ka na mawala ang iyong pagbabago, o kanselahin kung nais mong magpatuloy sa pag-edit";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "Nagkaroon ng mali sa pag-load ng patlang. Ang iyong sesyon ay mag-time out. Pakiusap mag-log in muli upang ayusin ito";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Ang mga oras sa negosyu';
$app_list_strings['business_hours_list']['0'] = '12 am';
$app_list_strings['business_hours_list']['1'] = '1 am';
$app_list_strings['business_hours_list']['2'] = '2 am';
$app_list_strings['business_hours_list']['3'] = '3 am';
$app_list_strings['business_hours_list']['4'] = '4am';
$app_list_strings['business_hours_list']['5'] = '5 am';
$app_list_strings['business_hours_list']['6'] = '6 am';
$app_list_strings['business_hours_list']['7'] = '7 am';
$app_list_strings['business_hours_list']['8'] = '8 am';
$app_list_strings['business_hours_list']['9'] = '9 am';
$app_list_strings['business_hours_list']['10'] = '10 am';
$app_list_strings['business_hours_list']['11'] = '11 am';
$app_list_strings['business_hours_list']['12'] = '12pm';
$app_list_strings['business_hours_list']['13'] = '1 pm';
$app_list_strings['business_hours_list']['14'] = '2 pm';
$app_list_strings['business_hours_list']['15'] = '3 pm';
$app_list_strings['business_hours_list']['16'] = '4 pm';
$app_list_strings['business_hours_list']['17'] = '5 pm';
$app_list_strings['business_hours_list']['18'] = '6 pm';
$app_list_strings['business_hours_list']['19'] = '7 pm';
$app_list_strings['business_hours_list']['20'] = '8 pm';
$app_list_strings['business_hours_list']['21'] = '9 pm';
$app_list_strings['business_hours_list']['22'] = '10 pm';
$app_list_strings['business_hours_list']['23'] = '11 pm';
$app_list_strings['day_list']['Monday'] = 'Lunes';
$app_list_strings['day_list']['Tuesday'] = 'Martes';
$app_list_strings['day_list']['Wednesday'] = 'Miyerkules';
$app_list_strings['day_list']['Thursday'] = 'Huwebes';
$app_list_strings['day_list']['Friday'] = 'Biyernes';
$app_list_strings['day_list']['Saturday'] = 'Sabado';
$app_list_strings['day_list']['Sunday'] = 'Linggo';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Liham';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Ang Legal';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Ang Larawan';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Ang Tanawin';


$app_list_strings['moduleList']['SurveyResponses'] = 'Ang mga tugon sa Survey';
$app_list_strings['moduleList']['Surveys'] = 'Ang mga pagsisiyasat';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Ang mga tugon ng Survey Quewtion';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Ang mga katanungan sa Survey';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Ang mga opsyon ng Survey Question';
$app_list_strings['survey_status_list']['Draft'] = 'Ang draft';
$app_list_strings['survey_status_list']['Public'] = 'Publiko';
$app_list_strings['survey_status_list']['Closed'] = 'Pagsara';
$app_list_strings['surveys_question_type']['Text'] = 'Ang teksto';
$app_list_strings['surveys_question_type']['Textbox'] = 'Ang Textbox';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Checkbox';
$app_list_strings['surveys_question_type']['Radio'] = 'Radyo';
$app_list_strings['surveys_question_type']['Dropdown'] = 'I-Dropdown';
$app_list_strings['surveys_question_type']['Multiselect'] = 'Multiselect';
$app_list_strings['surveys_question_type']['Matrix'] = 'Ang matrix';
$app_list_strings['surveys_question_type']['DateTime'] = 'Ang petsang oras';
$app_list_strings['surveys_question_type']['Date'] = 'Petsa';
$app_list_strings['surveys_question_type']['Scale'] = 'Ang Iskala';
$app_list_strings['surveys_question_type']['Rating'] = 'Marka';
$app_list_strings['surveys_matrix_options'][0] = 'Nasiyahan';
$app_list_strings['surveys_matrix_options'][1] = 'Hindi nasiyahan o hindi nasiyahan';
$app_list_strings['surveys_matrix_options'][2] = 'Hindi nasiyahan';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Kumpirmahin ang opt in Na Nakabinbin. Kumpirmahin ang pag-opt in hindi ipinadala';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Kumpirmahin ang opt sa pagpapadala ng email na nabigo';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Ang opt in Kumpirmahin ang Nakabinbin, Kumpirmahin ang opt in na ipinadala';
$app_strings['LBL_OPT_IN'] = 'Ang sumang-ayon sa';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Nakumpirma na sumali';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Sumali sa labas';
$app_strings['LBL_OPT_IN_INVALID'] = 'Hindi wastong';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Huwag paganahin',
    'opt-in' => 'Sa Opt',
    'confirmed-opt-in' => 'Kumpirmadong Opt In'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Hindi sumali sa',
    'opt-in' => 'Sa Opt',
    'confirmed-opt-in' => 'Kumpirmadong Opt In'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'Ang kumpirmang opt sa email ay naidagdag sa queue ng email para sa %s mga address ng email. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Hindi maipadala ang email sa %s sa mga address ng email. 
dahil hindi sila nagpasyang sumali. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s ang email address ay walang wastong id. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Nabigo ang dalawang Pagpapatunay ng Factor';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'Ipinadala ang dalawang factor na kowd ng pagpapatunay.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Ang dalawang Sanhi ng Pagpapatunay sa kowd ay nabigong ipadala.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Salamat sa pagsusumite ng iyong interes.';

$app_strings['ERR_IP_CHANGE'] = 'Ang iyong sesyon ay naputol dahil sa isang makabuluhang pagbabago sa iyong IP address';
$app_strings['ERR_RETURN'] = 'Bumalik sa Tahanan';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Ang Grant ng pasword',
    'client_credentials' => 'Mga kredensyal ng kliyente',
    'implicit' => 'Ang Lubos',
    'authorization_code' => 'Code ng Awtorisasyon'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => ' minuto ',
    'hour' => ' oras',
    'day' => 'ang mga araw',
    'week' => 'linggo',
    'month' => 'mga buwan',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Search (new)',
    'UnifiedSearch' => 'Global Unified Search (legacy)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Personalidad',
    'shared' => 'Naibahagi',
    'group' => 'Grupo',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'Konektado',
    'failed' => 'Nabigo',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'Isinasagawa',
    'success' => 'Tagumpay',
    'warning' => 'Babala',
    'error' => 'Mali',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'All meetings synced.',
    'up_to_date' => 'No new meetings to sync.',
    'meetings_failed' => 'Some meetings failed to sync. Check logs.',
    'sync_partial' => 'Some meetings synced. More pending due to limits.',
    'sync_failed' => 'No meetings synced. Check logs.',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'Ang JSON API ay mali';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'Nagkaroon ng pagkakamali sa JSON API.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'Ang beryson ng Api: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Mangyaring siguraduhin na napunan mo ang mga patlang na kinakailangan';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'Inaasahan na ang katawan ng kahilingan ng Json API na maging JSON';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Hindi maaaring ma-validate ang kahilingan na kargamento ng Json Api';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Hindi maaaring ma-validate ang pagtugon ng kargamento ng Json Api';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'Hindi nakahanap ang Json API ng mapagkukunan';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'Ang Json Api ay umaasang "Tinanggap" ng header upang maging palikasyon/vnd.api+json';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'ANg Json API ay umaasang ang "Tipo na Nilalaman" ng header ay maging aplikasyon/vnd.api+json';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'Ang mga abiso ng Desktop ay pinagana ngayon para sa web browser na ito.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'Ang mga abiso ng desktop ay hindi pinagana para sa web browser na ito. Gamitin ang iyong mga kagustuhan sa browser upang mapagana muli ang mga ito.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'Ang browser na ito ay hindi suportado ang mga abiso ng desktop.';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'There was an error: ';
$app_strings['LBL_CLICK_HERE'] = 'Pindutin dito';
$app_strings['LBL_TO_CONTINUE'] = ' to continue.';
$app_strings['LBL_OPT_OUT'] = 'I-out ang Opt';
$app_strings['LBL_INVALID_EMAIL'] = 'Hindi wastong';
$app_strings['LBL_PRIMARY'] = 'Primarya';
$app_strings['LBL_EMAIL_ADDRESS'] = 'E-mail address';

$app_strings['IMAP_HANDLER_ERROR'] = 'ERROR: {error}; key was: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: test settings changed to "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Invalid request, use "{var}" value.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Unknown error occurred, key "{key}" not saved.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Test settings does not exists.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Key not found.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Key saving error.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Unknown error';
$app_strings['LBL_SEARCH_TITLE']                   = 'Paghahanap';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Input Search Criteria';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Paghahanap';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Paghahanap';
$app_strings['LBL_SEARCH_QUERY']                   = 'Search query: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Results per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Engine: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Total result(s): ';
$app_strings['LBL_SEARCH_PREV'] = 'Nakaraan';
$app_strings['LBL_SEARCH_NEXT'] = 'Susunod';
$app_strings['LBL_SEARCH_PAGE'] = 'Page ';
$app_strings['LBL_SEARCH_OF'] = ' of ';
$app_strings['LBL_INSIGHTS'] = 'Insights';
$app_strings['LBL_CHARTS'] = 'Tsart';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Chart not found';
$app_strings['LBL_NO_DATA'] = 'Walang data';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Error occurred while fetching metadata';
$app_strings['LBL_TOTAL'] = 'Kabuuan';
$app_strings['LBL_ACTIONS'] = 'Ang mga Aksyon';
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
$app_strings['LBL_NONE_OUTSTANDING'] = 'Wala';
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
$app_strings['LBL_DEFAULT_TOTAL'] = 'Kabuuan';
$app_strings['AOS_Contracts'] = 'Mga kontrata';
$app_strings['AOS_Quotes'] = 'Siping-banggit';
$app_strings['AOS_Invoices'] = 'Ang mga invoice';
$app_strings['LBL_PHOTO'] = 'Larawan';
$app_strings['LBL_CASE_UPDATES'] = 'Ang mga kaso ay i-update';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Case Update Submitted';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Lumikha';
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
$app_strings['LBL_START'] = 'Simula';
$app_strings['LBL_END'] = 'Katapusan';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Bad config';


$app_strings['LBL_ACTION_SUCCESS'] = 'Action successful';

$app_strings['LBL_YES'] = 'Oo';
$app_strings['LBL_NO'] = 'Hindi';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Pataas';
$app_list_strings['sort_order']['desc'] = 'Pababa';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_LINK_UNLINK'] = 'Link / Unlink';
$app_strings['LBL_SAVE'] = 'I-seyb';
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
$app_strings['LBL_CREATE'] = "Lumikha";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'Gumamit ng Paunang Paghahanap';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'Gumamit ng Simpleng Paghahanap';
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

$app_strings['LBL_KEY'] = 'Susi';
$app_strings['LBL_VALUE'] = 'Halaga';
$app_strings['LBL_OPTIONAL'] = 'Optional';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Optional. Set to use a specific connection string';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Outbound Account';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Inbound Account';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'System Account';
$app_strings['LBL_FROM_SYSTEM'] = 'Send From System';
$app_strings['LBL_SIGNATURE'] = 'Lagda';
$app_strings['LBL_NEW_NOTIFICATION'] = "You have {{context.unread}} new notifications";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Kumpleto';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Completed With Failures';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Nabigo';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Due: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Notified: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Quick Actions';
$app_strings['LBL_RELATIONSHIPS'] = 'Mga relasyon';
$app_strings['LBL_SHOW_CC'] = 'Show Cc';
$app_strings['LBL_SHOW_BCC'] = 'Show Bcc';
$app_strings['LBL_CC'] = 'Cc';
$app_strings['LBL_BCC'] = 'Bcc';
$app_strings['LNK_NEW_EMAIL'] = 'Bagong email';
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
$app_strings['LBL_RELATED_TO'] = 'Nauugnay sa';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_LABEL'] = '{{fields.smtp_from_name}}';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_SUB_LABEL'] = '{{fields.smtp_from_addr}}';
$app_strings['LBL_SMALL'] = 'Small';
$app_strings['LBL_MEDIUM'] = 'Katamtaman';
$app_strings['LBL_NORMAL'] = 'Ang pangkaraniwan';
$app_strings['LBL_LARGE'] = 'Large';
$app_strings['LBL_HUGE'] = 'Huge';
$app_strings['LBL_DEFAULT'] = 'Default';
$app_strings['LBL_APPLY'] = 'Mag aplay';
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
$app_strings['LBL_ITALIC'] = 'Italiko';
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'Isingit ang Variable';
$app_strings['LBL_UNDERLINE'] = 'Underline';
$app_strings['LBL_STRIKETHROUGH'] = 'Strikethrough';
$app_strings['LBL_FONT_FACE'] = 'Font Face';
$app_strings['LBL_TEXT_SIZE'] = 'Text Size';
$app_strings['LBL_TEXT_COLOR'] = 'Text Color';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'Text Highlight';
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_UNORDERED_LIST'] = 'Unordered List';
$app_strings['LBL_ORDERED_LIST'] = 'Ordered List';
$app_strings['LBL_QUOTE'] = 'Kowt';
$app_strings['LBL_UNQUOTE'] = 'Unquote';
$app_strings['LBL_ALIGN'] = 'Align';
$app_strings['LBL_ALIGN_LEFT'] = 'Kaliwa';
$app_strings['LBL_ALIGN_CENTER'] = 'Center';
$app_strings['LBL_ALIGN_RIGHT'] = 'Kanan';
$app_strings['LBL_JUSTIFY'] = 'Justify';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'Text Direction: Left to Right';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'Text Direction: Right to Left';
$app_strings['LBL_CLEAR_FORMATTING'] = 'Clear Formatting';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'Unsubscribe Link';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'Indent Text Left';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'Indent Text Right';

// Day and Time labels
$app_strings['LBL_SUN'] = 'Linggo';
$app_strings['LBL_MON'] = 'Lunes';
$app_strings['LBL_TUE'] = 'Martes';
$app_strings['LBL_WED'] = 'Miyerkules';
$app_strings['LBL_THU'] = 'Huwebes';
$app_strings['LBL_FRI'] = 'Biyernes';
$app_strings['LBL_SAT'] = 'Sabado';
$app_strings['LBL_ALL'] = 'Bawat araw';
$app_strings['LBL_EVERY'] = 'Bawat';
$app_strings['LBL_ON_THE'] = 'On the';
$app_strings['LBL_RANGE'] = 'sa';
$app_strings['LBL_FROM'] = 'Galing sa';
$app_strings['LBL_AND'] = 'at';
$app_strings['LBL_MINS'] = 'Minuto';
$app_strings['LBL_MINUTES'] = 'mga minuto';
$app_strings['LBL_HOUR'] = 'mga oras';
$app_strings['LBL_HOUR_SING'] = 'oras';
$app_strings['LBL_OFTEN'] = 'As often as possible.';
$app_strings['LBL_MIN_MARK'] = 'minute mark';
$app_strings['LBL_INBOUND_EMAIL'] = 'May Dumarating na Elektronek na sulat';

$app_strings['LBL_LEGEND'] = 'Legend';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'Email Marketing is not Un Scheduled cannot schedule';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'Incorrect record id';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'Test Entries Deleted.';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'Unable to retrieve Email Marketing ID';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'Error Deleting Test Entries. See logs for more info';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'Section key not defined';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'Does a Bounce Email exist?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'Is Outbound Email Connected?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'Ang mga setting';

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
$app_strings['LBL_INACTIVE'] = 'Hindi aktibo';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'Charts and Subpanels currently displaying data generated from Test Emails.';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'File storage type not set for field. Unable to upload file.';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'File storage type is not valid for field. Unable to upload file.';
$app_strings['LBL_UPLOAD'] = 'I-upload';
$app_strings['LBL_UPLOAD_FAILED'] = 'Upload failed, please try again later';
$app_strings['LBL_UPLOADING'] = 'Uploading';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'Upload from files';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Maglakip ng mga dokumento';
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

$app_strings['LBL_DRAFTS'] = 'Mga draft';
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

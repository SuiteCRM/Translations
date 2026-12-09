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
    'language_pack_name' => 'Serbian (Latin) - sr_CS',
    'moduleList' => array(
        'Home' => 'Početna strana',
        'ResourceCalendar' => 'Kalendar resursa',
        'Contacts' => 'Contacts',
        'Accounts' => 'Accounts',
        'Alerts' => 'Upozorenja',
        'Opportunities' => 'Planirane prodaje',
        'Cases' => 'Slučajevi',
        'Notes' => 'Beleške',
        'Calls' => 'Pregledaj pozive',
        'TemplateSectionLine' => 'Linija sekcije šablona',
        'Calls_Reschedule' => 'Novi plan poziva',
        'Emails' => 'Email-ovi',
        'EAPM' => 'EAPM',
        'Meetings' => 'Pregledaj sastanke',
        'Tasks' => 'Pregledaj zadatke',
        'Calendar' => 'Kalendar',
        'Leads' => 'Leads',
        'Currencies' => 'Valute',
        'Activities' => 'Aktivnosti',
        'Bugs' => 'Defekti',
        'Feeds' => 'RSS',
        'iFrames' => 'Moji sajtovi',
        'TimePeriods' => 'Vremenski periodi',
        'ContractTypes' => 'Tipovi Ugovora',
        'Schedulers' => 'Zakazivači',
        'Project' => 'Projects',
        'ProjectTask' => 'Zadaci projekta',
        'Campaigns' => 'Kampanje',
        'CampaignLog' => 'Log kampanje',
        'Documents' => 'Documents',
        'DocumentRevisions' => 'Revizije dokumenta',
        'Connectors' => 'Konektori',
        'Roles' => 'Uloge',
        'Notifications' => 'Notifikacije',
        'Sync' => 'Sinhronizacija',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'Korisnici',
        'Employees' => 'Zaposleni',
        'Administration' => 'Administration',
        'ACLRoles' => 'Roles',
        'InboundEmail' => 'Inbound Email Accounts',
        'Releases' => 'Izdanja',
        'Prospects' => 'Ciljevi',
        'Queues' => 'Redovi',
        'EmailMarketing' => 'Marketing putem elektronskih poruka',
        'EmailTemplates' => 'Email šabloni',
        'ProspectLists' => 'Ciljevi - Liste',
        'SavedSearch' => 'Sačuvane pretrage',
        'UpgradeWizard' => 'Čarobnjak nadgradnje',
        'Trackers' => 'sistemi za praćenje',
        'TrackerSessions' => 'Sesije sistema za praćenje',
        'TrackerQueries' => 'Upiti za sisteme praćenja',
        'FAQ' => 'FAQ',
        'Newsletters' => 'Bilteni',
        'SugarFeed' => 'SuiteCRM Feed',
        'SugarFavorites' => 'Omiljeni',

        'OAuthKeys' => 'OAuth consumer ključevi',
        'OAuthTokens' => 'OAuth tokeni',
        'OAuth2Clients' => 'Oauth klijenti',
        'OAuth2Tokens' => 'OAuth Tokens',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Home',
        'Dashboard' => 'Kontrolna tabla',
        'Contacts' => 'Kontakt',
        'Accounts' => 'Kompanija',
        'Opportunities' => 'Prodajna prilika',
        'Cases' => 'Slučaj',
        'Notes' => 'Beleška',
        'Calls' => 'Poziv',
        'Emails' => 'Email',
        'EmailTemplates' => 'Email šablon',
        'Meetings' => 'Sastanak',
        'Tasks' => 'Zadaci',
        'Calendar' => 'Calendar',
        'Leads' => 'Potencijalni klijent',
        'Activities' => 'Aktivnost',
        'History' => 'History',
        'Bugs' => 'Praćenje defekata',
        'KBDocuments' => 'Baza Znanja',
        'Feeds' => 'RSS',
        'iFrames' => 'My Sites',
        'TimePeriods' => 'Vremenski period',
        'Project' => 'Projekat',
        'ProjectTask' => 'Projektni Zadatak',
        'Prospects' => 'Cilj',
        'Campaigns' => 'Kampanja',
        'Documents' => 'Document',
        'Sync' => 'Sync',
        'Users' => 'Korisnik',
        'SugarFavorites' => 'SuiteCRM Favorites',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Da',
        '2' => 'Ne',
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
        'Apparel' => 'Oprema',
        'Banking' => 'Bankarstvo',
        'Biotechnology' => 'Biotehnologija',
        'Chemicals' => 'Hemijska industrija',
        'Communications' => 'Komunikacije',
        'Construction' => 'Građevinarstvo',
        'Consulting' => 'Konsalting',
        'Education' => 'Obrazovanje',
        'Electronics' => 'Elektronika',
        'Energy' => 'Energetika',
        'Engineering' => 'Inženjering',
        'Entertainment' => 'Zabava',
        'Environmental' => 'Ekologija',
        'Finance' => 'Finansije',
        'Government' => 'Državna uprava',
        'Healthcare' => 'Zdravstvo',
        'Hospitality' => 'Ugostiteljstvo',
        'Insurance' => 'Osiguranje',
        'Machinery' => 'Mašinstvo',
        'Manufacturing' => 'Proizvodnja',
        'Media' => 'Mediji',
        'Not For Profit' => 'Neprofitna delatnost',
        'Recreation' => 'Rekreacija',
        'Retail' => 'Maloprodaja',
        'Shipping' => 'Dostava',
        'Technology' => 'Tehnologija',
        'Telecommunications' => 'Telekomunikacije',
        'Transportation' => 'Transport',
        'Utilities' => 'Komunalne usluge',
        'Other' => 'Other',
    ),
    'lead_source_default_key' => 'Self Generated',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Prvi poziv',
        'Existing Customer' => 'Postojeći klijent',
        'Self Generated' => 'Self Generated',
        'Employee' => 'Zaposleni',
        'Partner' => 'Partner',
        'Public Relations' => 'Odnosi sa javnošću',
        'Direct Mail' => 'Direktna pošta',
        'Conference' => 'Konferencija',
        'Trade Show' => 'Sajam',
        'Web Site' => 'Web Sajt',
        'Word of mouth' => 'Usmena preporuka',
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
        'Revenue' => 'Prihod',
        'Investment' => 'Ulaganje',
        'Expected_Revenue' => 'Očekivana dobit',
        'Budget' => 'Budžet',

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
        'Business Decision Maker' => 'Donosilac poslovnih odluka',
        'Business Evaluator' => 'Poslovni procenitelj',
        'Technical Decision Maker' => 'Donosilac tehničkih odluka',
        'Technical Evaluator' => 'Tehnički procenitelj',
        'Executive Sponsor' => 'Rukovodilac sponzorstva',
        'Influencer' => 'Od uticaja',
        'Other' => 'Other',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primary Contact',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Primary Contact',
        'Alternate Contact' => 'Alternativni kontakt',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => '15 dana',
        'Net 30' => '30 dana',
    ),
    'sales_stage_default_key' => 'Prospecting',
    'sales_stage_dom' => array(
        'Prospecting' => 'Prospecting',
        'Qualification' => 'Kvalifikacija',
        'Needs Analysis' => 'Analize potreba',
        'Value Proposition' => 'Preporučena cena',
        'Id. Decision Makers' => 'Identifikacija donosilaca odluke',
        'Perception Analysis' => 'Analiza sagledavanja',
        'Proposal/Price Quote' => 'Predlog/Cene ponuda',
        'Negotiation/Review' => 'Pregovori/Pregledi',
        'Closed Won' => 'Završeni osvojeni',
        'Closed Lost' => 'Završeni izgubljeni',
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
        'Mr.' => 'Gosp.',
        'Ms.' => 'Gđa.',
        'Mrs.' => 'Gđica.',
        'Miss' => 'Promašaj',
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
        60 => 'Minut pre',
        300 => '5 minuta pre',
        600 => '10 minuta pre',
        900 => '15 minuta pre',
        1800 => '30 minuta pre',
        3600 => 'Sat vremena pre',
        7200 => '2 sata pre',
        10800 => '3 sata pre',
        18000 => '5 sati pre',
        86400 => '1 dan pre',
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
        'In Progress' => 'U toku',
        'Completed' => 'Završen',
        'Pending Input' => 'Pending Input',
        'Deferred' => 'Odložen',
    ),
    'meeting_status_default' => 'Planned',
    'meeting_status_dom' => array(
        'Planned' => 'Planned',
        'Held' => 'Održan',
        'Not Held' => 'Nije održan',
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
        'Inbound' => 'Dolazni',
        'Outbound' => 'Outbound',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'New',
        'Assigned' => 'Assigned',
        'In Process' => 'Na čekanju?',
        'Converted' => 'Konvertovan',
        'Recycled' => 'Obnovljen',
        'Dead' => 'Zastareo',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'High',
        'P2' => 'Medium',
        'P3' => 'Low',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Redovni Korisnik',
        'Administrator' => 'Administrator:',
    ),
    'user_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Neaktivan',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'E-mail kod',
    ),
    'employee_status_dom' => array(
        'Active' => 'Active',
        'Terminated' => 'Prekinut',
        'Leave of Absence' => 'Odsustvo',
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
        '0' => 'nijedan',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Draft',
        'In Review' => 'Na pregledu',
        'Underway' => 'U toku',
        'On_Hold' => 'Na Čekanju',
        'Completed' => 'Completed',
    ),
    'project_status_default' => 'Draft',

    'project_duration_units_dom' => array(
        'Days' => 'Dani',
        'Hours' => 'Sati',
    ),

    'activity_status_type_dom' => array(
        '' => '--Prazno--',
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

        'AOS_Contracts' => 'Ugovor',
        'AOS_Invoices' => 'Račun',
        'AOS_Quotes' => 'Ponuda',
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
        'AOS_Quotes' => 'Ponude',
        'AOS_Invoices' => 'Računi',
        'AOS_Contracts' => 'Ugovori',
    ),
    'issue_priority_default_key' => 'Medium',
    'issue_priority_dom' => array(
        'Urgent' => 'Hitno',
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
        'Fixed' => 'Popravljeno',
        'Out of Date' => 'Out of Date',
        'Invalid' => 'Invalid',
        'Later' => 'Kasnije',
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
        'Defect' => 'Defekt',
        'Feature' => 'Funkcija',
    ),
    'case_type_dom' => array(
        'Administration' => 'Administration',
        'Product' => 'Product',
        'User' => 'Korisnik',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Interni',
        'Forum' => 'Forum',
        'Web' => 'Web',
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
        'Activities' => 'Aktivnosti',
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
        'Feeds' => 'Feed-ovi',
        'Forecasts' => 'Prognoze',
        'Help' => 'Pomoć',
        'Home' => 'Home',
        'Leads' => 'Leads',
        'Meetings' => 'Meetings',
        'Notes' => 'Notes',
        'Opportunities' => 'Opportunities',
        'Outlook Plugin' => 'Dodatak za Outlook',
        'Projects' => 'Projects',
        'Quotes' => 'Quotes',
        'Releases' => 'Releases',
        'RSS' => 'RSS',
        'Studio' => 'Studio',
        'Upgrade' => 'Nadgradi',
        'Users' => 'Users',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'U planu',
        'Active' => 'Active',
        'Inactive' => 'Inactive',
        'Complete' => 'Završeno',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Teleprodaja',
        'Mail' => 'Mail',
        'Email' => 'Email',
        'Print' => 'Štampaj',
        'Web' => 'Web',
        'Radio' => 'Radio',
        'Television' => 'Televizija',
        'NewsLetter' => 'Novosti',
        'Survey' => 'Anketa',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Nedeljno',
        'Monthly' => 'Mesečno',
        'Quarterly' => 'Kvartalno',
        'Annually' => 'Godišnje',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'Januar',
        '2' => 'Februar',
        '3' => 'Mart',
        '4' => 'April',
        '5' => 'Maj',
        '6' => 'Jun',
        '7' => 'Jul',
        '8' => 'Avgust',
        '9' => 'Septembar',
        '10' => 'Oktobar',
        '11' => 'Novembar',
        '12' => 'Decembar',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'Jan',
        '2' => 'Feb',
        '3' => 'Mar',
        '4' => 'Apr',
        '5' => 'May',
        '6' => 'Jun',
        '7' => 'Jul',
        '8' => 'Avg',
        '9' => 'Sep',
        '10' => 'Okt',
        '11' => 'Nov',
        '12' => 'Dec',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Nedelja',
        '2' => 'Ponedeljak',
        '3' => 'Utorak',
        '4' => 'Sreda',
        '5' => 'Četvrtak',
        '6' => 'Petak',
        '7' => 'Subota',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Ned',
        '2' => 'Pon',
        '3' => 'Uto',
        '4' => 'Sre',
        '5' => 'Čet',
        '6' => 'Pet',
        '7' => 'Sub',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'prepodne',
        'pm' => 'popodne',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'Pre podne',
        'PM' => 'Po podne',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Lični',
        'group' => 'Grupa',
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
        'system' => 'Sistem',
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
        'out' => 'Poslato',
        'archived' => 'Arhivirano',
        'draft' => 'Draft',
        'inbound' => 'Inbound',
        'campaign' => 'Campaign',
    ),
    'dom_email_status' => array(
        'archived' => 'Archived',
        'closed' => 'Closed',
        'draft' => 'U nacrtu',
        'read' => 'Pročitano',
        'replied' => 'Odgovoreno',
        'sent' => 'Sent',
        'send_error' => 'Pošalji Grešku',
        'unread' => 'Nepročitano',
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
        'createcase' => 'Kreiraj slučaj',
        'bounce' => 'Obrada vraćenih',
    ),
    'dom_email_distribution' => array(
        '' => '--None--',
        'direct' => 'Direktno dodeljeno',
        'roundRobin' => 'U krug',
        'leastBusy' => 'Najmanje zauzet',
    ),
    'dom_email_errors' => array(
        1 => 'Izaberite samo jednog korisnika pri direktnoj dodeli.',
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
        'sugar' => 'SuiteCRMEmail Klijent',
        'mailto' => 'External Email Klijent',
    ),

    'dom_editor_type' => array(
        'none' => 'Direktni HTML',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Podrazumevani Email Format',
        'html' => 'HTML Email',
        'plain' => 'Tekstualni Email',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Odrađeno u prošlosti, neizvršeno',
        'ready' => 'Spremno',
        'in progress' => 'In Progress',
        'failed' => 'Neuspešno',
        'completed' => 'Completed',
        'no curl' => 'Ne radi: cURL nije dostupan',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Inactive',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Minuti',
        'hour' => 'Hours',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Marketing',
        'Knowledege Base' => 'Knowledge Base',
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
        'mailmerge' => 'Spajanje Email-ova',
        'eula' => 'EULA',
        'nda' => 'NDA',
        'license' => 'Sporazum o licenci',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Prihvati',
        'decline' => 'Odbij',
        'tentative' => 'Neodlučen',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Accepted',
        'decline' => 'Odbijen',
        'tentative' => 'Tentative',
        'none' => 'Nijedna',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'None',
        'Daily' => 'Dnevno',
        'Weekly' => 'Weekly',
        'Monthly' => 'Monthly',
        'Yearly' => 'Godišnje',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'Dnevno',
        'Weekly' => 'Nedeljno',
        'Monthly' => 'Mesečno',
        'Yearly' => 'Godišnje',
    ),

    'duration_dom' => array(
        '' => 'None',
        '900' => '15 minuta',
        '1800' => '30 minuta',
        '2700' => '45 minuta',
        '3600' => '1 sat',
        '5400' => '1.5 sati',
        '7200' => '2 sata',
        '10800' => '3 sata',
        '21600' => '6 sati',
        '86400' => '1 dan',
        '172800' => '2 dana',
        '259200' => '3 dana',
        '604800' => '1 nedelja',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Automatsko-Kreiranje',
        'seed' => 'Seed',
        'exempt_domain' => 'Suppression List - By Domain',
        'exempt_address' => 'Suppression List - By Email Address',
        'exempt' => 'Suppression List - By Id',
        'test' => 'Test',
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
        'survey' => 'Anketa',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'Vraćene poruke, ostalo',
        'invalid email' => 'Vraćene poruke, nevažeći Email',
        'link' => 'Klik kroz link',
        'viewed' => 'Pregledana poruka',
        'removed' => 'Isključene opcije',
        'lead' => 'Kreirani potencijalni klijenti',
        'contact' => 'Kreirani kontakti',
        'blocked' => 'Suppressed by address or domain',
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
        'like' => 'Sadrži',
        'exact' => 'Tačno',
        'start' => 'Počinje na',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Yes',
        'false' => 'No',
        'required' => 'Neophodan',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Onemogućeno',
        1 => 'Omogućeno',
        2 => 'Pretraga',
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
        'expandlegend' => 'Proširi Legendu',
        'collapselegend' => 'Suzi Legendu',
        'clickfordrilldown' => 'Klikni da bi istražio',
        'detailview' => 'Detaljnije ...',
        'piechart' => 'Kružni dijagram',
        'groupchart' => 'Grupni dijagram',
        'stackedchart' => 'Naslagani dijagram',
        'barchart' => 'Dijagram stubaca',
        'horizontalbarchart' => 'Horizontalni dijagram stubaca',
        'linechart' => 'Linijski dijagram',
        'noData' => 'Podaci nisu dostupni',
        'print' => 'Print',
        'pieWedgeName' => 'sekcije',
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
        '\'' => 'Jednostruki navodnik ($#39;)',
        '"' => 'Dvostruki navodnik (&#34;)',
        '' => 'None',
        'other' => 'Drugi:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '.',
        ':' => ':',
        '|' => '|',
        'other' => 'Other:',
    ),
    'link_target_dom' => array(
        '_blank' => 'Novi prozor',
        '_self' => 'Isti prozor',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Ne osvežavaj automatski',
        '30' => 'Svakih 30 sekundi',
        '60' => 'Svaki minut',
        '180' => 'Svaka 3 minuta',
        '300' => 'Svakih 5 minuta',
        '600' => 'Svakih 10 minuta',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Nikada',
        '30' => 'Every 30 seconds',
        '60' => 'Every 1 minute',
        '180' => 'Every 3 minutes',
        '300' => 'Every 5 minutes',
        '600' => 'Every 10 minutes',
    ),
    'date_range_search_dom' => array(
        '=' => 'Jednako',
        'not_equal' => 'Nejednako',
        'greater_than' => 'Posle',
        'less_than' => 'Pre',
        'last_7_days' => 'Poslednjih 7 dana',
        'next_7_days' => 'Narednih 7 dana',
        'last_30_days' => 'Poslednjih 30 dana',
        'next_30_days' => 'Narednih 30 dana',
        'last_month' => 'Prošli mesec',
        'this_month' => 'Ovaj mesec',
        'next_month' => 'Sledeći mesec',
        'last_year' => 'Prošla godina',
        'this_year' => 'Ove godine',
        'next_year' => 'Sledeća godina',
        'between' => 'Između',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Equals',
        'not_equal' => 'Nejednako',
        'greater_than' => 'Veće od',
        'greater_than_equals' => 'Veće ili jednako',
        'less_than' => 'Manje od',
        'less_than_equals' => 'Manje ili jednako',
        'between' => 'Is Between',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Kopiraj',
        'move' => 'Pomeri',
        'donothing' => 'Ne uradi ništa',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Rezultati',
    'ERR_SEARCH_INVALID_QUERY' => 'Greška prilikom pretrage. Proverite sintaksu vašeg upita.',
    'ERR_SEARCH_NO_RESULTS' => 'Nema rezultata za zadati kriterijum pretrage. Proširite kriterijum.',
    'LBL_SEARCH_PERFORMED_IN' => 'Pretraga izvršena u',
    'LBL_EMAIL_CODE' => 'E-mail kod:',
    'LBL_SEND' => 'Pošalji',
    'LBL_SEND_BUTTON_TITLE' => 'Send',
    'LBL_LOGOUT' => 'Odjavi se',
    'LBL_LOGOUT_SUCCESS' => 'Logout Success',
    'LBL_LOGGED_OUT_MESSAGE' => 'You have been logged out',
    'LBL_LOGIN_AGAIN' => 'To login again ',
    'LBL_TOUR_NEXT' => 'Sledeći',
    'LBL_TOUR_SKIP' => 'Preskoči',
    'LBL_TOUR_BACK' => 'Nazad',
    'LBL_TOUR_TAKE_TOUR' => 'Pođi na obilazak',
    'LBL_MOREDETAIL' => 'Više detalja', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Izmeni', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'View', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Filter', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Dodaj', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Dodaj e-mail adresu', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Prikaži/Sakrij', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Obriši', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Obriši', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'vKarta', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Remove', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Ukloni e-mail adresu', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Nesaglasan/a',
    'LBL_ID_FF_INVALID' => 'Napravite nevažeći',
    'LBL_ADD' => 'Add', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Logo kompanije', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Popupi konektora',
    'LBL_CLOSEINLINE' => 'Close',
    'LBL_VIEWINLINE' => 'View',
    'LBL_INFOINLINE' => 'Informacije',
    'LBL_PRINT' => 'Print',
    'LBL_HELP' => 'Help',
    'LBL_ID_FF_SELECT' => 'Izaberi',
    'DEFAULT' => 'Osnovno',
    'LBL_SORT' => 'Sortiraj',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Omogući SMTP preko SSL ili TLS',
    'LBL_NO_ACTION' => 'Ne postoji radnja sa tim imenom: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Nema dostupnih akcija.',
    'LBL_NO_DATA' => 'Nema podataka',

    'LBL_ROUTING_FLAGGED' => 'podešavanje zastavice',
    'LBL_ROUTING_TO' => 'za',
    'LBL_ROUTING_TO_ADDRESS' => 'na adresu',
    'LBL_ROUTING_WITH_TEMPLATE' => 'sa šablonom',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Ovaj zapis trenutno sadrži vrednosti u poljima Poslovni telefon i Adresa. Da bi prepisali sve vrednosti sa sledećim Poslovnim telefonom i Adresom Kompanije koju ste izabrali, kliknite "OK". Da bi sačuvali trenutne vrednosti , kliknite na "Otkaži" .',
    'LBL_DROP_HERE' => '[Spusti ovde]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Podrazumevana podešavanja za Gmail™',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Naziv',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Svojstva odlaznog Mail servera',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'SMTP lozinka',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP Port',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'SMTP Server',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP korisničko ime',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Default',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Upozorenje: Nedostaju korisničko ime i lozinka za nalog odlazni mail nalog.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Please set an External OAuth Connection.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Warning: A password has not been set.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Warning: Missing credentials',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Podešavanje Mail naloga kako bi ste videli dolazne email poruke sa vaših email naloga.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Obezbedite informacije o SMTP mail serveru koji se koristi za odlaznu email poštu u mail nalozima.',
    'ERR_TIMEOUT' => "Forced failure on timeout",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Obavljeno',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Clear',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Za: ',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Cc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Bcc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'Za/Cc/Bcc',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'Email Address',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Filter',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Naziv',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Nema pronađenih adresa',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Snimi i dodaj u Adresar',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Izaberite Email primaoce',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Adresar',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Upozorenje! Odlazni mail nalog koji pokušavate da obrišete je povezan sa potojećim dolaznim mail nalogom. Da li ste sigurni da želite da nastavite?',
    'LBL_EMAIL_ADDRESSES' => 'Email Addresses',
    'LBL_EMAIL' => 'Email',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'Email Address',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'Potvrdili ste saglasnost za korišćenje vaše e-mail adrese: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Nije moguće potvrditi elektronsku poštu',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Uvezi u SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Dodeljeni zadatak',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Dodaj',
    'LBL_EMAIL_ATTACHMENT' => 'Attach',
    'LBL_EMAIL_ATTACHMENTS' => 'Sa lokalnog sistema',
    'LBL_EMAIL_ATTACHMENTS2' => 'Iz SuiteCRMdokumenata',
    'LBL_EMAIL_ATTACHMENTS3' => 'Šablon priloga',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Fajl',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Document',
    'LBL_EMAIL_BCC' => 'BCC',
    'LBL_EMAIL_CANCEL' => 'Otkaži',
    'LBL_EMAIL_CC' => 'CC',
    'LBL_EMAIL_CHARSET' => 'Skup karaktera',
    'LBL_EMAIL_CHECK' => 'Proveri poštu',
    'LBL_EMAIL_CHECKING_NEW' => 'Provera novih Email poruka',
    'LBL_EMAIL_CHECKING_DESC' => 'Sačekajte trenutak... <br><br>Ako je ovo prva provera za ovaj mail nalog, može potrajati.',
    'LBL_EMAIL_CLOSE' => 'Close',
    'LBL_EMAIL_COFFEE_BREAK' => 'Provera novih Email poruka<br><br>Veliki mail nalozi mogu da potraju mnogo vremena.',

    'LBL_EMAIL_COMPOSE' => 'Email',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Molim, unesite primaoce za ovaj email.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Ovaj email je prazan. Ipak poslati?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'ovaj email nema naslov. Ipak poslati?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(nema teme)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Molim unesite validne email adrese za Za, CC i BCC polja',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Odbaci ovu poruku?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Da li ste sigurni da želite da obrišete ovaj potpis?',

    'LBL_EMAIL_SENT_SUCCESS' => 'E-mail poslat',

    'LBL_EMAIL_CREATE_NEW' => '--Kreirano pri snimanju--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Višestruki',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Prazno',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Datum slanja od strane pošiljaoca',
    'LBL_EMAIL_DATE_TODAY' => 'Pregledaj kalendar',
    'LBL_EMAIL_DELETE' => 'Delete',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Obrisati izabrane poruke?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Email uspešno obrisan.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Brisanje poruke',
    'LBL_EMAIL_DETAILS' => 'Detalji',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Samo primarne adrese će biti korišćene pri radu sa Kontaktima.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Isprazni smeće',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Brisanje odlaznog servera',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Brisanje keš fajlova',
    'LBL_EMAIL_EMPTY_MSG' => 'Nema e-mail poruka za prikaz.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Nema e-mail adresa za prikaz.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Naziv foldera treba da bude jedinstveno i da nije prazno. Pokušajte ponovo.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Ne mogu da obrišem folder. Ili folder ili njegovi podfolderi imaju email poruke ili su povezani sa poštanskim sandučetom.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Ne mogu da izdvojim željeni folder iz konteksta. Probajte ponovo.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Molim, proverite Vaša podešavanja.',
    'LBL_EMAIL_ERROR_DESC' => 'Greške su pronađene:',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'Nemate pristup ovom delu. Kontaktirajte administratora vašeg sajta kako bi dobili mogućnost pristupa.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'Imena SuiteCRMfoldera moraju biti jedinstvena.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Unesite neki kriterijum za pretragu.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Desila se greška',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Poruka je obrisana sa servera.',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Poruka je obrisana sa servera ili prebačena u drugi folder.',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Veza sa mail serverom nije uspostavljena. Molim, kontaktirajte vašeg Administratora',
    'LBL_EMAIL_ERROR_MOVE' => 'Prebacivanje email pošte između servera i/ili email naloga trenutno nije podržano.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Greška pri prebacivanju',
    'LBL_EMAIL_ERROR_NAME' => 'Ime je obavezno.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Adresa pošiljaoca je obavezna. Molim unesite validnu email adresu.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Molim, dostavite fajl.',
    'LBL_EMAIL_ERROR_SERVER' => 'Adresa mail servera je obavezna.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Mail nalog možda nije sačuvan.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Došlo je do greške tokom komunikacije sa email serverom.',
    'LBL_EMAIL_ERROR_USER' => 'Korisničko ime je obavezno.',
    'LBL_EMAIL_ERROR_PORT' => 'Port mail servera je obavezan.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'Protokol servera je obavezan.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Nadgledani folder je obavezan.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Folder za otpatke je obavezan.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Ova informacija nije dostupna',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Nije naveden server za odlaznu poštu',
    'LBL_EMAIL_ERROR_SENDING' => 'Greška u slanju e-mail poruke. Kontaktirajte sistem administratora za asistenciju.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Direktorijum',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Add',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Dodaj novi folder',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Preimenuj folder',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Sačuvaj',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'dodaj ovaj folder u',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Ovaj folder ne može biti promenjen',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Da li ste sigurni da želite da obrišete ovaj folder?\nOvaj proces ne može biti vraćen na prethodno stanje.\nBrisanje foldera će obrisati sve njegove podfoldere.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Naziv novog foldera',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Molim, izaberite folder pre izvršenja ove akcije.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Upravljanje folderima',

    'LBL_EMAIL_FORWARD' => 'Prosledi',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Preuzeto [[count]] od [[total]] email poruka',
    'LBL_EMAIL_FROM' => 'Od',
    'LBL_EMAIL_GROUP' => 'grupni',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Group',
    'LBL_EMAIL_HOME_FOLDER' => 'Home',
    'LBL_EMAIL_IE_DELETE' => 'Brisanje mail naloga',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Brisanje potpisa',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Da li ste sigurni da želite da obrišete ovaj mail nalog?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Uspešno je obrisano.',
    'LBL_EMAIL_IE_SAVE' => 'Čuvanje informacije mail naloga',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Uvoz Email-a',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Uvoz u SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Podešavanje uvoza',
    'LBL_EMAIL_INVALID' => 'Invalid',
    'LBL_EMAIL_LOADING' => 'Učitavanje ...',
    'LBL_EMAIL_MARK' => 'Označi',
    'LBL_EMAIL_MARK_FLAGGED' => 'Kao Sa zastavicom',
    'LBL_EMAIL_MARK_READ' => 'Kao Pročitano',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'Kao Pročitano',
    'LBL_EMAIL_MARK_UNREAD' => 'Kao Nepročitano',
    'LBL_EMAIL_ASSIGN_TO' => 'Dodeli',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'kreiraj folder',
    'LBL_EMAIL_MENU_COMPOSE' => 'Sastavi za',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Obriši folder',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Isprazni smeće',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Sinhronizuj',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Obriši keš fajlove',
    'LBL_EMAIL_MENU_REMOVE' => 'Remove',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Rename Folder',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Preimenujem folder',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Molim, napravite izbor pre nego što pokušate ovu operaciju.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Kreiraj folder (na udaljenoj lokaciji ili u SuiteCRM-u)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Obriši folder (na udaljenoj lokaciji ili u SuiteCRM-u)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Isprazni sve foldere sa smećem za tvoje mail naloge',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Označi ovu email poruku(e)kao pročitane',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Označi ovu email poruku(e) bez zastavice',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Preimenuj folder (na udaljenoj lokaciji ili u SuiteCRM-u)',

    'LBL_EMAIL_MESSAGES' => 'poruke',

    'LBL_EMAIL_ML_NAME' => 'Naziv liste',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Izabrana lista adresa',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Dostupna lista adresa',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-Klik</b> za višestruko selektovanje<br />(Mac korisnici koriste <b>CMD-Klik</b>)',

    'LBL_EMAIL_NO' => 'No',
    'LBL_EMAIL_NOT_SENT' => 'Sistem ne može da obradi vaš zahtev. Molimo kontaktirajte administratora sistema.',

    'LBL_EMAIL_OK' => 'U redu',
    'LBL_EMAIL_ONE_MOMENT' => 'Samo trenutak, molim...',
    'LBL_EMAIL_OPEN_ALL' => 'Otvori višestruke poruke',
    'LBL_EMAIL_OPTIONS' => 'Opcije',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Brzo Sastavljenje',
    'LBL_EMAIL_OPT_OUT' => 'Opted Out',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Odjavi i nevažeći',
    'LBL_EMAIL_PERFORMING_TASK' => 'Izvršavanje zadatka',
    'LBL_EMAIL_PRIMARY' => 'Primarno',
    'LBL_EMAIL_PRINT' => 'Print',

    'LBL_EMAIL_QC_BUGS' => 'Bug',
    'LBL_EMAIL_QC_CASES' => 'Case',
    'LBL_EMAIL_QC_LEADS' => 'Lead',
    'LBL_EMAIL_QC_CONTACTS' => 'Contact',
    'LBL_EMAIL_QC_TASKS' => 'Task',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Opportunity',
    'LBL_EMAIL_QUICK_CREATE' => 'Brzo kreiranje',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Obnavljanje foldera',
    'LBL_EMAIL_RELATE_TO' => 'Veza',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Pregled veza',
    'LBL_EMAIL_RECORD' => 'Email zapis',
    'LBL_EMAIL_REMOVE' => 'Remove',
    'LBL_EMAIL_REPLY' => 'Odgovori',
    'LBL_EMAIL_REPLY_ALL' => 'Odgovori svima',
    'LBL_EMAIL_REPLY_TO' => 'Reply-to',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Preuzimanje poruke',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Preuzimanje Email zapisa',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Molim odaberite samo jedan email zapis',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Povratak na prethodni modul?',
    'LBL_EMAIL_REVERT' => 'Vrati',
    'LBL_EMAIL_RELATE_EMAIL' => 'Email se odnosi',

    'LBL_EMAIL_RULES_TITLE' => 'Upravljanje pravilima',

    'LBL_EMAIL_SAVE' => 'Save',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Sačuvaj & Odgovori',
    'LBL_EMAIL_SAVE_DRAFT' => 'Sačuvaj nacrt',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Datum od',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Datum do',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Nema rezultata na osnovu Vašeg kriterijuma za pretragu',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Rezultati pretrage',

    'LBL_EMAIL_SELECT' => 'Select',

    'LBL_EMAIL_SEND' => 'Send',
    'LBL_EMAIL_SENDING_EMAIL' => 'Slanje Email-a',

    'LBL_EMAIL_SETTINGS' => 'Podešavanja',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Email Settings',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Nalozi za Elektronsku Poštu',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Obriši formu',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Proveri za novi Email',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Adresa pošiljaoca',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Email adresa za Test obaveštenje:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Pošiljalac',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Odgovori na adresu',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Sinhronizuj sve Mail naloge',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Email je poslat na navedenu email adresu koristeći navedena podešavanja za odlaznu elektronsku poštu. Molim vas proverite da li je email primljen kako bi potvrdili da su podešavanja tačna.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'Pogledaj ceo SMTP log',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Pokrenuti potpunu sinhronizaciju?\nZa velike mail naloge sinhronizacija će možda trajati nekoliko minuta.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Kliknte na "Shift" ili "Ctrl" da bi izabrali više foldera.',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Opšte',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Kreiraj gupni folder',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Izmeni grupni folder',

    'LBL_EMAIL_SETTINGS_NAME' => 'Naziv Mail naloga',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Odaberi broj email poruka po strani u Dolaznim porukama. Ovo podešavanje može da zahteva osvežavanje strane da bi imalo efekta.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Preuzimanje mail naloga',
    'LBL_EMAIL_SETTINGS_SAVED' => 'Podešavanja su sačuvana.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Pošalji email poruke samo kao običan tekst',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Broj email poruka po strani',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Vizuelna podešavanja',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Podešavanja',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Dostupni korisnički folderi',
    'LBL_EMAIL_ERROR_PREPEND' => 'Greška u obradi el. pošte:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'Izabrani server za odlaznu elektronsku poštu za nalog koji koristite je nevažeći. Proverite podešavanja ili izaberite drugi server za elektronsku poštu za nalog koji koristite.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Server za odlaznu elektronsku poštu nije konfigurisan da bi slao email poruke. Molim vas odaberite ili dodajte server za odlaznu elektronsku poštu za nalog koji koristite u Podešavanja >> Mail nalog.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Podrazumevani potpis',
    'LBL_EMAIL_SIGNATURES' => 'Potpisi',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo! Mail',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Other',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Udaljeni Folderi ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[ SuiteCRMFolderi ]',
    'LBL_EMAIL_SUBJECT' => 'Naslov',
    'LBL_EMAIL_SUCCESS' => 'Uspešno',
    'LBL_EMAIL_SUITE_FOLDER' => 'SuiteCRM direktorijum',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Glavni deo email šablona je prazan',
    'LBL_EMAIL_TEMPLATES' => 'Šabloni',
    'LBL_EMAIL_TO' => 'Za',
    'LBL_EMAIL_VIEW' => 'View',
    'LBL_EMAIL_VIEW_HEADERS' => 'Prikaži Zaglavlja',
    'LBL_EMAIL_VIEW_RAW' => 'Prikaži izvorni Email',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Ova funkcija nije podržana kada se koristi POP3 protokol.',
    'LBL_DEFAULT_LINK_TEXT' => 'Podrazumevani link tekst.',
    'LBL_EMAIL_YES' => 'Yes',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Pošalji test Email',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Test Email je poslat',
    'LBL_EMAIL_MESSAGE_NO' => 'Nema poruka',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Uvoz je prošao',
    'LBL_EMAIL_IMPORT_FAIL' => 'Uvoz nije uspeo zato što je poruka već uvezena ili izbrisana sa servera',

    'LBL_LINK_NONE' => 'None',
    'LBL_LINK_ALL' => 'Svi',
    'LBL_LINK_RECORDS' => 'Zapisi',
    'LBL_LINK_SELECT' => 'Select',
    'LBL_LINK_ACTIONS' => 'ACTIONS',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Potvrdi',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Da li želite da zatvorite ovaj #modul#?',
    'LBL_INVALID_FILE_EXTENSION' => 'Ekstenzija fajla nije validna',

    'ERR_AJAX_LOAD' => 'Došlo je do greške:',
    'ERR_AJAX_LOAD_FAILURE' => 'Došlo je do greške u procesiranju Vašeg zahteva, molimo pokušajte kasnije.',
    'ERR_AJAX_LOAD_FOOTER' => 'Ukoliko se greška ponavlja, zamolite Vašeg administratora da onemogući Ajax za ovaj modul.',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'Decimalni separator ne može da koristi isti karakter kao i separator hiljad.\\n\\n  Molim vas promenite vrednosti.',
    'ERR_DELETE_RECORD' => 'Broj zapisa mora biti naznačen da bi kontakt bio obrisan.',
    'ERR_EXPORT_DISABLED' => 'Izvoz je onemogućen.',
    'ERR_EXPORT_TYPE' => 'Greška pri izvozu',
    'ERR_INVALID_EMAIL_ADDRESS' => 'nije važeća email adresa.',
    'ERR_INVALID_FILE_REFERENCE' => 'Nevažeća referenca fajla.',
    'ERR_NO_HEADER_ID' => 'Ovaj opcija je nedostupna u ovoj temi.',
    'ERR_NOT_ADMIN' => 'Neovlašćen pristup administraciji.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'You are not authorized to view this page. Please contact your system administrator.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'You are not authorized to view this page. Redirecting to Home Page...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Nedostaje obavezno polje:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Obavezno polje nije validno:',
    'ERR_INVALID_VALUE' => 'Nevažeća vrednost:',
    'ERR_NO_SUCH_FILE' => 'Fajl ne postoji u sistemu',
    'ERR_NO_SINGLE_QUOTE' => 'Ne možete koristiti jedan znak navodnika za označavanje',
    'ERR_NOTHING_SELECTED' => 'Molim, izaberite pre nego što nastavite dalje.',
    'ERR_SELF_REPORTING' => 'Korisnik ne može da podnese izveštaj sam sebi.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Nema podudaranja za polje:',
    'ERR_SQS_NO_MATCH' => 'Nema podudaranja',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Molim navedite &#39;key&#39; index u displayParams atributu za definisanje meta-podatka',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Greška: Ime portala je već dodeljeno drugom kontaktu.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Vrednost polja nije kompatibilna sa tačnom vrednošću',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Došlo je do greške pri pokušaju da sačuvate na spoljni nalog.',
    'ERR_NO_DB' => 'Neije moguće povezati se sa bazom podataka. Molimo Vas da pogledate suitecrm.log za detalje.',
    'ERR_DB_FAIL' => 'Greška sa bazom podataka. Molimo Vas da pogledate suitecrm.log za detalje.',
    'ERR_DB_VERSION' => 'SuiteCRM {0} fajlovi mogu biti korišćeni samo sa SuiteCRM {1} bazom podataka.',

    'LBL_ACCOUNT' => 'Account',
    'LBL_ACCOUNTS' => 'Accounts',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Aktivnosti',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Pogledaj sadržaj',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'View Summary',
    'LBL_ADD_BUTTON' => 'Add',
    'LBL_ADD_DOCUMENT' => 'Dodaj dokument',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Dodaj u listu ciljeva',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Dodaj Kontakt na listu Ciljeva.',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Klikni da zatvoriš',
    'LBL_ADDITIONAL_DETAILS' => 'Dodatni detalji',
    'LBL_ADMIN' => 'Administracija',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Arhiva',
    'LBL_ASSIGNED_TO_USER' => 'Dodeljeno korisniku',
    'LBL_ASSIGNED_TO' => 'Assigned to:',
    'LBL_BACK' => 'Back',
    'LBL_BILLING_ADDRESS' => 'Adresa naplate',
    'LBL_QUICK_CREATE' => 'Kreiraj ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Komercijalni CRM Otvorenog Koda',
    'LBL_BUGS' => 'Bugs',
    'LBL_BY' => 'od',
    'LBL_CALLS' => 'Calls',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Pošalji Email poruke Kapmanje za slanje',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Prosledi',
    'LBL_CASE' => 'Case',
    'LBL_CASES' => 'Cases',
    'LBL_CHANGE_PASSWORD' => 'Promena lozinke',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Charts',
    'LBL_QUICK_CHARTS' => 'Quick Charts',
    'LBL_QUICK_HISTORY' => 'Timeline',
    'LBL_CHECKALL' => 'Proveri sve',
    'LBL_CITY' => 'City',
    'LBL_CLEAR_BUTTON_LABEL' => 'Clear',
    'LBL_CLEAR_BUTTON_TITLE' => 'Clear',
    'LBL_CLEARALL' => 'Obriši sve',
    'LBL_CLOSE_BUTTON_TITLE' => 'Close',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Zatvori i kreiraj novi',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Close and Create New',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Open Items',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Sastavi elektronsku poruku',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Compose Email',
    'LBL_SEARCH_DROPDOWN_YES' => 'Yes',
    'LBL_SEARCH_DROPDOWN_NO' => 'No',
    'LBL_CONTACT_LIST' => 'Lista kontakata',
    'LBL_CONTACT' => 'Contact',
    'LBL_CONTACTS' => 'Contacts',
    'LBL_CONTRACT' => 'Contract',
    'LBL_CONTRACTS' => 'Contracts',
    'LBL_COUNTRY' => 'Country:',
    'LBL_CREATE_BUTTON_LABEL' => 'Kreiraj',
    'LBL_CREATED_BY_USER' => 'Created by User',
    'LBL_CREATED_BY' => 'Created By',
    'LBL_CREATED_USER' => 'Created by User',
    'LBL_CREATED' => 'Autor',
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
    'LBL_DIRECT_REPORTS' => 'Direktne odgovornosti',
    'LBL_DONE_BUTTON_LABEL' => 'Done',
    'LBL_DONE_BUTTON_TITLE' => 'Done',
    'LBL_FAVORITES' => 'Omiljeni',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'Molim odaberite fajl digitalne vizitkarte',
    'LBL_EMPTY_REQUIRED_VCARD' => 'vCard ne sadrži sva potrebna polja za ovaj modul. Za više detalja pogledajte suitecrm.log.',
    'LBL_VCARD_ERROR_FILESIZE' => 'Učitana datoteka prelazi 30000 bajtova, koliko je ograničenje određeno u HTML formularu.',
    'LBL_VCARD_ERROR_DEFAULT' => 'Desila se greška pri učitavanju vCard datoteke. Molimo vas da pogledate suitecrm.log za više detalja.',
    'LBL_IMPORT_VCARD' => 'Uvezi digitalnu vizitkartu',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Učitajj digitalnu vizitkartu',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Import vCard',
    'LBL_VIEW_BUTTON' => 'View',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Email kao PDF',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'Email as PDF',
    'LBL_EMAILS' => 'Emails',
    'LBL_EMPLOYEES' => 'Employees',
    'LBL_ENTER_DATE' => 'Unesite datum',
    'LBL_EXPORT' => 'Izvoz',
    'LBL_FAVORITES_FILTER' => 'My Favorites',
    'LBL_GO_BUTTON_LABEL' => 'Idi',
    'LBL_HIDE' => 'Sakrij',
    'LBL_HISTORY' => 'History',
    'LBL_NEW' => 'New',
    'LBL_ID' => 'ID',
    'LBL_IMPORT' => 'Uvezi',
    'LBL_IMPORT_STARTED' => 'Uvoz započet:',
    'LBL_LAST_VIEWED' => 'Poslednje pregledano',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Leads',
    'LBL_LESS' => 'manje',
    'LBL_CAMPAIGN' => 'Campaign:',
    'LBL_CAMPAIGNS' => 'Campaigns',
    'LBL_CAMPAIGNLOG' => 'Log kampanje',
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
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Leads',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Opportunities',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Contacts Created',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'Tema:',
    'LBL_FOUND_IN_RELEASE' => 'Nađen u izdanju',
    'LBL_FIXED_IN_RELEASE' => 'Popravljen u izdanju',
    'LBL_IN_EVERYWHERE' => 'In Everywhere',
    'LBL_LIST_ACCOUNT_NAME' => 'Account Name',
    'LBL_LIST_ASSIGNED_USER' => 'Korisnik',
    'LBL_LIST_CONTACT_NAME' => 'Ime kontakta',
    'LBL_LIST_CONTACT_ROLE' => 'Uloga kontakta',
    'LBL_LIST_DATE_ENTERED' => 'Date Created',
    'LBL_LIST_EMAIL' => 'Email',
    'LBL_LIST_NAME' => 'Naziv',
    'LBL_LIST_OF' => 'od',
    'LBL_LIST_PHONE' => 'Phone',
    'LBL_LIST_RELATED_TO' => 'Povezano sa',
    'LBL_LIST_USER_NAME' => 'Korisničko ime',
    'LBL_LISTVIEW_NO_SELECTED' => 'Molim, izaberite bar jedan zapis da bi nastavili.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Molim, izaberite bar dva zapisa da bi nastavili.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Izabrani zapisi',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Izabrani:',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'Petar',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Petrović',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Dr.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'junior programer',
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
    'LBL_VERIFY' => 'Verifikuj',
    'LBL_RESEND' => 'Pošalji ponovo',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Error retrieving record. This record may be deleted or you may not be authorized to view it.',
    'LBL_PROFILE' => 'Profil',
    'LBL_PROFILE_EDIT' => 'Edit Profile',
    'LBL_MAILMERGE' => 'Mail Merge',
    'LBL_MASS_UPDATE' => 'Višestruka promena',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Nije dostupno ni jedno polje za operaciju masovnog ažuriranja',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Odjavi primarni Email',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Primarni e-mail',
    'LBL_MEETINGS' => 'Meetings',
    'LBL_MEETING_GO_BACK' => 'Nazad na sastanak',
    'LBL_MEMBERS' => 'Članovi',
    'LBL_MEMBER_OF' => 'Član:',
    'LBL_MODIFIED_BY_USER' => 'Modified by User',
    'LBL_MODIFIED_USER' => 'Modified by User',
    'LBL_MODIFIED' => 'Promenio',
    'LBL_MODIFIED_NAME' => 'Modified By Name',
    'LBL_MORE' => 'Više',
    'LBL_MY_ACCOUNT' => 'Moja podešavanja',
    'LBL_NAME' => 'Naziv',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Kreiraj',
    'LBL_NEW_BUTTON_TITLE' => 'Create',
    'LBL_EDIT' => 'Edit',
    'LBL_NEXT_BUTTON_LABEL' => 'Next',
    'LBL_NONE' => '--None--',
    'LBL_NOTES' => 'Notes',
    'LBL_OPPORTUNITIES' => 'Opportunities',
    'LBL_OPPORTUNITY_NAME' => 'Ime prodajne prilike:',
    'LBL_OPPORTUNITY' => 'Opportunity',
    'LBL_OR' => 'ILI',
    'LBL_PANEL_OVERVIEW' => 'Pregled kompanije',
    'LBL_PANEL_ASSIGNMENT' => 'Ostalo',
    'LBL_PANEL_ADVANCED' => 'MORE INFORMATION',
    'LBL_PARENT_TYPE' => 'Matični tip',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Postal Code:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Grad primarne adrese:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Primary Address Country:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Poštanski broj primarne adrese:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Pokrajina primarne adrese:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Primary Address Street 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Primary Address Street 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Ulica primarne adrese:',
    'LBL_PRIMARY_ADDRESS' => 'Primarna adresa:',

    'LBL_PROSPECTS' => 'Prespektive',
    'LBL_PRODUCTS' => 'Proizvodi',
    'LBL_PROJECT_TASKS' => 'Project Tasks',
    'LBL_PROJECTS' => 'Projects',
    'LBL_QUOTES' => 'Quotes',

    'LBL_RELATED' => 'Povezan',
    'LBL_RELATED_RECORDS' => 'Povezani zapisi',
    'LBL_REMOVE' => 'Remove',
    'LBL_REPORTS_TO' => 'Izveštava',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Označava obavezno polje',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Done',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Pun formular',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Full Form',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Sačuvaj i kreiraj novi',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Save & Create New',
    'LBL_SAVE_OBJECT' => 'Sačuvaj {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Pretraga',
    'LBL_SEARCH_BUTTON_TITLE' => 'Search',
    'LBL_FILTER' => 'Filter',
    'LBL_CLEAR_FILTER' => 'Clear Filter',
    'LBL_FILTER_MODULES' => 'Filter Modules',
    'LBL_SEARCH' => 'Search',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'više',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Nevažeći format fajla, samo fajl slike se može poslati.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Select',
    'LBL_SELECT_BUTTON_TITLE' => 'Select',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Pregledaj dokumente',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Browse Documents',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Izaberi kontakt',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Select Contact',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'Izaberi iz izveštaja',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Izaberi izveštaje',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Izaberi korisnika',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Select User',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Obriši obeleženo',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Obriši obeleženo',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Obriši obeleženo',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Obriši izbor',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Izaberite fajl',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Select File',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Obriši fajl',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Obriši fajl',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Select User',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Select User',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Očisti korisnika',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Clear User',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Izaberi kompaniju',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Select Account',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Obriši nalog',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Obriši nalog',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Odaberi kampanju',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Odaberi kampanju',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Obriši kampanju',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Obriši kampanju',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Select Contact',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Select Contact',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Obriši kontakt',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Obriši kontakt',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Izaberi tim',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Izaberi tim',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Obriši tim',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Obriši tim',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Resursi korišćeni za izradu ove strane (upiti, fajlovi)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'sekundi.',
    'LBL_SERVER_RESPONSE_TIME' => 'Odziv servera:',
    'LBL_SERVER_MEMORY_BYTES' => 'Bajtova',
    'LBL_SERVER_MEMORY_USAGE' => 'Iskorišćenje memorije servera: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Korišćenje: - modul: {0} - akcija: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Najveće iskorišćenje memorije servera: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Adresa dostave',
    'LBL_SHOW' => 'Prikaži',
    'LBL_STATE' => 'State:',
    'LBL_STATUS_UPDATED' => 'Vaš status za ovaj događaj je ažuriran!',
    'LBL_STATUS' => 'Status:',
    'LBL_STREET' => 'Ulica',
    'LBL_SUBJECT' => 'Subject',

    'LBL_INBOUNDEMAIL_ID' => 'ID dolaznog Email-a',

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
    'LBL_SCENARIO_SERVICE' => 'Usluga',
    'LBL_SCENARIO_PROJECT' => 'Mendžment projekta',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Ovaj scenario pomaže upravljanje prodajom',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Ovaj scenario pomaže upravljanje marketingom',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Ovaj scenario pomaže upravljanje finansijama',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Ovaj scenario pomaže upravljanje uslugama',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Ovaj scenario pomaže upravljanje projektima',

    'LBL_SYNC' => 'Sync',
    'LBL_TABGROUP_ALL' => 'All',
    'LBL_TABGROUP_ACTIVITIES' => 'Aktivnosti',
    'LBL_TABGROUP_COLLABORATION' => 'Saradnja',
    'LBL_TABGROUP_MARKETING' => 'Marketing',
    'LBL_TABGROUP_OTHER' => 'Other',
    'LBL_TABGROUP_SALES' => 'Sales',
    'LBL_TABGROUP_SUPPORT' => 'Podrška',
    'LBL_TASKS' => 'Tasks',
    'LBL_THOUSANDS_SYMBOL' => 'K',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Arhiviraj elektronsku poruku',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Archive Email',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Poništi brisanje',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Undelete',
    'LBL_UNDELETE_BUTTON' => 'Undelete',
    'LBL_UNDELETE' => 'Undelete',
    'LBL_UNSYNC' => 'Poništi sinhronizovanje',
    'LBL_UPDATE' => 'Ažuriraj',
    'LBL_USER_LIST' => 'Lista korisnika',
    'LBL_USERS' => 'Users',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Proveravanje za postojeći Email unos...',
    'LBL_VERIFY_PORTAL_NAME' => 'Proveravanje za postojeći naziv portala...',
    'LBL_VIEW_IMAGE' => 'pregled',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Failed to create portal user',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Created portal user',

    'LNK_ABOUT' => 'O nama',
    'LNK_ADVANCED_FILTER' => 'Napredni filter',
    'LNK_BASIC_FILTER' => 'Brzi filter',
    'LBL_ADVANCED_SEARCH' => 'Advanced Filter',
    'LBL_QUICK_FILTER' => 'Quick Filter',
    'LBL_BASIC_FILTER' => 'Basic Filter',
    'LBL_QUICK' => 'Quick',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Prikaži sve',
    'LNK_CLOSE' => 'Close',
    'LBL_MODIFY_CURRENT_FILTER' => 'Izmeni trenutni filter',
    'LNK_SAVED_VIEWS' => 'Opcije za Izgled',
    'LNK_DELETE' => 'Delete',
    'LNK_EDIT' => 'Edit',
    'LNK_GET_LATEST' => 'Nabavi najnoviji',
    'LNK_GET_LATEST_TOOLTIP' => 'Zameni sa najnovijom verzijom',
    'LNK_HELP' => 'Help',
    'LNK_CREATE' => 'Create',
    'LNK_LIST_END' => 'Kraj',
    'LNK_LIST_NEXT' => 'Next',
    'LNK_LIST_PREVIOUS' => 'Prethodni',
    'LNK_LIST_RETURN' => 'Povratak na listu',
    'LNK_LIST_START' => 'Početak',
    'LNK_LOAD_SIGNED' => 'Potpis',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Zameni potpisanim dokumentom',
    'LNK_PRINT' => 'Print',
    'LNK_BACKTOTOP' => 'Nazad na vrh',
    'LNK_REMOVE' => 'Remove',
    'LNK_RESUME' => 'Nastavi',
    'LNK_VIEW_CHANGE_LOG' => 'Pogledaj dnevnik promena',
    'LBL_CHANGE_LOG' => 'Change Log',

    'NTC_CLICK_BACK' => 'Molim, kliknite na svom internet pretraživaču dugme za nazad da bi ispravili grešku.',
    'NTC_DATE_FORMAT' => '(dd-mm-yyyy)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Da li ste sigurni da želite da obrišete izabrane zapise?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_TEMPLATE_IS_USED' => 'Šablon je korišćen u makar jednom email marketing zapisu. Da li ste sigurni da hoćete da ga obrišete?',
    'NTC_TEMPLATES_IS_USED' => 'Prikazani šabloni se koriste za e-mail marketing. Da li ste sigurni da želite da ih obrišete?' . PHP_EOL,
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
    'NTC_DELETE_CONFIRMATION_NUM' => 'Da li ste sigurni da želite da obrišete',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Da li ste sigurni da želite da ažurirate',
    'NTC_DELETE_SELECTED_RECORDS' => 'izabrani zapis(i)?',
    'NTC_LOGIN_MESSAGE' => 'Molim, unesite svoje korisničko ime i lozinku.',
    'NTC_NO_ITEMS_DISPLAY' => 'none',
    'NTC_REMOVE_CONFIRMATION' => 'Da li ste sigurni da želite da uklonite ovu vezu? Samo veza će biti uklonjena. Zapis neće biti obrisan.',
    'NTC_REQUIRED' => 'Indicates required field',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Dobrodošli',
    'NTC_YEAR_FORMAT' => '(yyyy)',
    'WARN_UNSAVED_CHANGES' => 'Napuštate ovaj zapis bez da ste sačuvali izvršene izmene koje ste napravili. Da li ste sigurni da želite da napustite ovaj zapis?',
    'ERROR_NO_RECORD' => 'Greška pri preuzimanju zapisa. Ovaj zapis je obrisan ili Vi nemate dozvolu da ga pogledate.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Upozorenje</b>: Verzija Vašeg web pregledača više nije podržana ili koristite pregledač koji nije podržan.',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Upozorenje:</b> Vaš pregledač je u IE modu kompatibilnosti što nije podržano.',
    'ERROR_TYPE_NOT_VALID' => 'Greška. Ovaj tip nije validan.',
    'ERROR_NO_BEAN' => 'Neuspelo dohvatanje zrna.',
    'LBL_DUP_MERGE' => 'Nađi duplikate',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Upravljanje prijavljivanjima',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Upravljanje pretplatama za',
    // Ajax status strings
    'LBL_LOADING' => 'Loading...',
    'LBL_SEARCHING' => 'Pretraga u toku...',
    'LBL_SAVING_LAYOUT' => 'Čuvanje izgleda ...',
    'LBL_SAVED_LAYOUT' => 'Izgled je sačuvan.',
    'LBL_SAVED' => 'Sačuvano',
    'LBL_SAVING' => 'Čuvanje',
    'LBL_DISPLAY_COLUMNS' => 'Prikaži kolone',
    'LBL_HIDE_COLUMNS' => 'Sakrij kolone',
    'LBL_COLUMNS' => 'Columns',
    'LBL_SEARCH_CRITERIA' => 'Kriterijum pretrage',
    'LBL_SAVED_VIEWS' => 'Sačuvani pregledi',
    'LBL_PROCESSING_REQUEST' => 'Obrađuje se...',
    'LBL_REQUEST_PROCESSED' => 'Done',
    'LBL_AJAX_FAILURE' => 'Ajax greška',
    'LBL_MERGE_DUPLICATES' => 'Spoji',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Moji filteri',
    'LBL_SEARCH_POPULATE_ONLY' => 'Obavite pretragu koristeći formu pretraživanja iznad',
    'LBL_DETAILVIEW' => 'Pregled detalja',
    'LBL_LISTVIEW' => 'Pregled u vidu liste',
    'LBL_EDITVIEW' => 'Pregled za izmenu',
    'LBL_BILLING_STREET' => 'Ulica:',
    'LBL_SHIPPING_STREET' => 'Street:',
    'LBL_SEARCHFORM' => 'Forma pretrage',
    'LBL_SAVED_SEARCH_ERROR' => 'Molim, unesite naziv za ovaj prikaz.',
    'LBL_DISPLAY_LOG' => 'Dnevnik pregleda',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'System',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Sesija je istekla',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Vaša sesija će isteći za 2 minuta. Molim, sačuvajte svoj rad.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Vaša sesija je istekla.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Meeting',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Call',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Vreme:',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Lokacija:',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Opis: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Status:',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Povezano sa:',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Događaj',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Događaj nije određen.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Lokacija nije određena.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Datum početka nije određen.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Nije pronađen ni jedan rezultat.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Nema rezultata... Možda je pšotrebno da promenite kriterijume i pokušate ponovo?',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Nije pronađen rezultat za <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Kreiraj <item1> kao novi <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'ili promenite vaš kriterijum pretraživanja',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'Trenutno nemate ni jedan sačuvan zapis. <item2> ili <item3> sada.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Dodaj u Moje omiljene',
    'LBL_CREATE_CONTACT' => 'Kreiraj kontakt',
    'LBL_CREATE_CASE' => 'Create Case',
    'LBL_CREATE_NOTE' => 'Kreiraj belešku',
    'LBL_CREATE_OPPORTUNITY' => 'Kreiraj prodajnu priliku',
    'LBL_SCHEDULE_CALL' => 'Evidentiraj poziv',
    'LBL_SCHEDULE_MEETING' => 'Zakaži sastanak',
    'LBL_CREATE_TASK' => 'Kreiraj zadatak',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Generiši Formular',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Sačuvaj Formular za dodavanje potencijalnih klijenata preko web-a',
    'LBL_AVAILABLE_FIELDS' => 'Polja koja su na raspolaganju',
    'LBL_FIRST_FORM_COLUMN' => 'Prva kolona formulara',
    'LBL_SECOND_FORM_COLUMN' => 'Druga kolona formulara',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Nedostaje obavezno polje: Dodeljeno',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Nedostaje obavezno polje: Povezana kampanja',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Web formular za kreiranje ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'Slanje ovog formulara će napraviti ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Dodaj sva polja',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Ukloni sva polja',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Ukloni sva polja',
    'LBL_NEXT_BTN' => 'Next',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Moguće je dodavanje isključivo slika',
    'LBL_TRAINING' => 'Community Forum',
    'ERR_MSSQL_DB_CONTEXT' => 'Sadržaj baze je promenjen u',
    'ERR_MSSQL_WARNING' => 'Upozorenje:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Greška: Fajl [[file]] nedostaje. Kreiranje je nemoguće jer odgovarajući HTML fajl nedostaje.',
    'ERR_CANNOT_FIND_MODULE' => 'Greška: Modul [module] na postoji.',
    'LBL_ALT_ADDRESS' => 'Druga adresa:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Greška: Postoji nejednak broj argumenta za  &#39;key&#39; i &#39;copy&#39; elemente u displayParams nizu.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'Opšte',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Filteri',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Samo moje stavke',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Title',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Prikaži redove',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'Broj Vaših SuiteCRMdašleta dostigao je maksimum koji je podesio administrator. Molim, uklonite SuiteCRMdašlet kako bi dodali novi.',
    'LBL_ADDING_DASHLET' => 'Dodajem SuiteCRMdašlet ...',
    'LBL_ADDED_DASHLET' => 'SuiteCRMdašlet je dodat',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Da li ste sigurni da želite da uklonite SuiteCRMdašlet?',
    'LBL_REMOVING_DASHLET' => 'Uklanjam SuiteCRMdašlet...',
    'LBL_REMOVED_DASHLET' => 'SuiteCRMdašlet je uklonjen',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Stranica se učitava, molim sačekajte...',

    'LBL_RELOAD_PAGE' => 'Molim <a href=\"javascript: window.location.reload()\">otvorite ponovo prozor</a> da bi koristili ovaj SuiteCRMdašlet.',
    'LBL_ADD_DASHLETS' => 'Dodaj SuiteCRMdašlete',
    'LBL_CLOSE_DASHLETS' => 'Close',
    'LBL_OPTIONS' => 'Options',
    'LBL_1_COLUMN' => '1 Kolona',
    'LBL_2_COLUMN' => '2 Kolone',
    'LBL_3_COLUMN' => '3 Kolone',
    'LBL_PAGE_NAME' => 'Naziv stranice',

    'LBL_SEARCH_RESULTS' => 'Search Results',
    'LBL_SEARCH_MODULES' => 'Moduli',
    'LBL_SEARCH_TOOLS' => 'Alati',
    'LBL_SEARCH_HELP_TITLE' => 'Saveti za pretragu',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Nema slike',

    'LBL_MODULE' => 'Modul',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Kopiraj adresu s leva:',
    'LBL_SAVE_AND_CONTINUE' => 'Sačuvaj i nastavi',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Kontrole višestrukog odabira</strong></p><ul><li>Kliknite na vrednosti da označite atribut.</li><li>Ctrl-Klik&nbsp;da&nbsp;označite više atributa. Mac korisnici koriste CMD-klik.</li><li>Da označite sve vrednosti između 2 atributa,&nbsp;kliknite prvu vrednost&nbsp;a zatim shift-kliknite poslednju vrednost.</li></ul><p><strong>Opcije naprednog pretraživanja & prikaza</strong><br><br>Korišćenjem opcije <b>Sačuvana pretraga & prikaz</b>, možete sačuvati skup parametara pretrage i/ili prilagođenog prikaza liste rezultata kako biste ubuduće mogli brzo dobiti tražene rezultate pretrage. Broj različitih parametara pretrage i prikaza koje možete snimiti nije ograničen. Sve sačuvane pretrage prikazane su svojim nazivom u listi "Sačuvane pretrage", pri čemu se na vrhu nalazi poslednja učitana sačuvana pretraga.<br><br>Za prilagođavanje prikaza liste rezultata možete koristiti opcije "Sakrij kolone" i "Prikaži kolone" da označite koje polje će biti prikazano u rezultatima pretrage. Na primer, možete sakriti ili prikazati podatke kao što su naziv zapisa, dodeljeni korisnik ili dodeljeni tim. Da dodate kolonu u listu, označite polje iz liste "Sakrij kolone" i koristeći strelicu levo prebacite ga u listu "Prikaži kolone". Da izbacite kolonu iz liste, označite polje iz liste "Prikaži kolone" i koristeći strelicu desno prebacite ga u listu "Sakrij kolone".<br><br>Ukoliko sačuvate parametre prikaza, moći ćete da ih kasnije u bilo kom trenutku učitate da biste prikazali rezultate pretrage u željenom obliku.<br><br>Da sačuvate ili promenite parametre pretrage i/ili prikaza:<ol><li>Unesite naziv za trenutnu postavku parametara pretgrage i/ili prikaza u polje <b>Sačuvajte ovu pretragu kao</b> i kliknite <b>Sačuvaj</b>. Naziv će biti dodat u listu "Sačuvane pretrage" odmah do dugmeta <b>Izbriši</b>.</li><li>Da pokrenete sačuvanu pretragu, izaberite je iz liste "Sačuvane pretrage". Rezultati pretrage biće prikazani u formi liste.</li><li>Da izmenite parametre sačuvane pretrage, označite je u listi, izmenite parametre pretrage ili prikaza u sekciji "Napredna pretraga", i kliknite <b>Sačuvaj izmene</b> pored <b>Izmeni parametre trenutne pretrage</b>.</li><li>Da obrišete sačuvanu pretragu, označite je u listi, kliknite <b>Obriši</b> pored <b>Izmeni parametre trenutne pretrage</b>, a zatim klikinte <b>OK</b> da potvrdite brisanje.</li></ol><p><strong>Saveti</strong><br><br>Koristeći % kao džoker operator imate mogućnost da učinite širu pretragu. Na primer, umesto da samo traže rezultate koji jednake "jabuke" možete promeniti pretragu u "jabuke%" koja će prikazati sve rezultate koji počinju sa reči jabuke ali isto tako mogu da sadrže i druge karaktere.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Greška: Granica upita $limit je dostignuta za $module modul.',
    'ERROR_NOTIFY_OVERRIDE' => 'Greška: ResourceObserver->notify() treba da bude zamenjena.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Greška: Kreiranje monitora nije moguće jer je metadata fajl prazan ili ne postoji.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Greška: Na postoji monitor koji je konfigurisan za traženi naziv',
    'ERR_UNDEFINED_METRIC' => 'Greška: Nije moguće postaviti vrednost za nedefinisanu meru',
    'ERR_STORE_FILE_MISSING' => 'Greška: Nije moguće pronaći Store implementacioni fajl',

    'LBL_MONITOR_ID' => 'ID broj monitora',
    'LBL_USER_ID' => 'ID broj korisnika',
    'LBL_MODULE_NAME' => 'Ime modula',
    'LBL_ITEM_ID' => 'ID broj stavke',
    'LBL_ITEM_SUMMARY' => 'Sadržaj stavke',
    'LBL_ACTION' => 'Akcija',
    'LBL_SESSION_ID' => 'ID broj sesije',
    'LBL_BREADCRUMBSTACK_CREATED' => 'BreadCrumbStack kreiran za ID korisnika {0}',
    'LBL_VISIBLE' => 'Vidljiv zapis',
    'LBL_DATE_LAST_ACTION' => 'Datum poslednje akcije',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'nije pre',
    'MSG_IS_MORE_THAN' => 'je više od',
    'MSG_SHOULD_BE' => 'treba da bude',
    'MSG_OR_GREATER' => 'ili veće',

    'LBL_LIST' => 'Lista',
    'LBL_CREATE_BUG' => 'Kreiraj defekt',

    'LBL_OBJECT_IMAGE' => 'slika objekta',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Izaberite datum',

    'LBL_VALIDATE_RANGE' => 'nije u važećem dometu',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Molimo vas da odabrete datum početka i kraja',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Molimo vas da odabrete datume početka i kraja',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'All',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Greška: Broj niza bean parametra se ne podudara sa brojem niza rezultata.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Greška: Nedostaje unos mapirnja unos za module.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Greška: Ne mogu da se preuzmu podaci za {0} Konektor. Postoji mogućnost da je servis trenutno nedostupan ili su konfiguraciona podešavanja možda nevažeća. Poruke greške konektora: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'Za optimalno iskustvo korišćenja IIS/FastCGI sapi, podesite fastcgi.logging na 0 u php.ini fajlu.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Naziv',
    'LBL_COLLECTION_PRIMARY' => 'Primary',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Obavezno polje je prazno',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Assigned to',
    'LBL_DESCRIPTION' => 'Description',

    'LBL_YESTERDAY' => 'juče',
    'LBL_TODAY' => 'danas',
    'LBL_TOMORROW' => 'sutra',
    'LBL_NEXT_WEEK' => 'sledeće nedelje',
    'LBL_NEXT_MONDAY' => 'sledeći ponedeljak',
    'LBL_NEXT_FRIDAY' => 'sledeći petak',
    'LBL_TWO_WEEKS' => 'dve nedelje',
    'LBL_NEXT_MONTH' => 'sledećeg meseca',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'prvi dan meseca',
    'LBL_THREE_MONTHS' => 'tri meseca',
    'LBL_SIXMONTHS' => 'šest meseci',
    'LBL_NEXT_YEAR' => 'sledeća godina',

    //Datetimecombo fields
    'LBL_HOURS' => 'Hours',
    'LBL_MINUTES' => 'Minutes',
    'LBL_MERIDIEM' => 'Podne',
    'LBL_DATE' => 'Datum',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Automatski osveži',

    'LBL_DURATION_DAY' => 'dan',
    'LBL_DURATION_HOUR' => ' sat',
    'LBL_DURATION_MINUTE' => 'minut',
    'LBL_DURATION_DAYS' => 'dana',
    'LBL_DURATION_HOURS' => 'Trajanje sati',
    'LBL_DURATION_MINUTES' => 'Trajanje minuta',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Odaberite mesec',
    'LBL_ENTER_YEAR' => 'Unesite godinu',
    'LBL_ENTER_VALID_YEAR' => 'Molim, unesite validnu godinu',

    //File write error label
    'ERR_FILE_WRITE' => 'Greška: Nije moguće upisati u fajl {0}. Molimo proverite dozvole sistema i web servera.',
    'ERR_FILE_NOT_FOUND' => 'Greška: Nije moguće učitati fajl {0}. Molimo proverite dozvole sistema i web servera.',

    'LBL_AND' => 'i',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Fajl iz eksternog izvora',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Bezbednost',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '"Ovo je primer datoteke za uvoz koji predstavlja sadržaj datoteke spremne za uvoz." "Datoteka je .csv (vrednosti odvojene zarezom), koja koristi duple znake navoda kao kvalifikator polja." "Red sa zaglavljem je prvi red u datoteci i sadrži labele polja onakve kakve ih vidite u Vašoj aplikaciji." "Ove labele koriste se za mapiranje podataka u datoteci na polja u aplikaciji." "Napomene: Imena baza podataka mogu biti korišćena u redu sa zaglavljem. Ovo je korisno kad koristite phpMyAdmin ili neki drugi alat za rad sa bazama podataka da izvezete listu podataka za uvoz." "Redosled kolona nije bitan dok god proces uvoza može da mapira podatke na odgovarajuće redove na osnovu reda sa zaglavljem." "Da biste koristili ovu datoteku kao šablon, uradite sledeće:" "1. Uklonite primere podataka" "2. Uklonite pomoćni tekst koji upravo čitate" "3. Unesite sopstvene podatke u odgovarajuće redove i kolone" "4. Sačuvajte datoteku na poznatu lokaciju na Vašem sistemu" "5. Kliknite na opciju uvoza iz menija sa akcijama i odaberite datoteku za postavljanje"',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Nema obaveštenja',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Error while trying to mark notifications as read',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Error while trying to get the value',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'Sortiraj opadajuće',
    'LBL_ALT_SORT_ASC' => 'Sortiraj rastuće',
    'LBL_ALT_SORT' => 'Sort',
    'LBL_ALT_SHOW_OPTIONS' => 'Pokaži opcije',
    'LBL_ALT_HIDE_OPTIONS' => 'Sakrij Opcije',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Pomeri odabrani unos u listsu sa leve strane',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Pomeri odabrani unos u listsu sa desne strane',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Pomeri odabrani unos gore u redosledu prikazane liste',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Pomeri odabrani unos dole u redosledu prikazane liste',
    'LBL_ALT_INFO' => 'Informacija',
    'MSG_DUPLICATE' => 'Zapis {0} koji pokušavate da kreirate može biti duplikat {0} zapisa koji već postoji. {1} zapisi koji imaju slična imena izlistani su ispod.<br /><br><br />Kliknite na "Napravi {1}" da biste nastavili kreiranje ovog novog {0}, ili odaberite postojeći {0} iz liste ispod.',
    'MSG_SHOW_DUPLICATES' => 'Zapis {0} koji pokušavate da kreirate može biti duplikat {0} zapisa koji već postoji. {1} zapisi koji imaju slična imena izlistani su ispod.<br /><br><br />Kliknite na "Sačuvaj {1}" da biste nastavili kreiranje ovog novog {0}, ili kliknite na "Poništi" da biste se vratili na modul bez kreiranja {0}',
    'LBL_EMAIL_TITLE' => 'Email',
    'LBL_EMAIL_OPT_TITLE' => 'isključena email adresa',
    'LBL_EMAIL_INV_TITLE' => 'nevalidna email adresa',
    'LBL_EMAIL_PRIM_TITLE' => 'Napravite primarnu e-adresu',
    'LBL_SELECT_ALL_TITLE' => 'Odaberi sve',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Odaberi ovaj red',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'Greška: Došlo je do greške za vreme postavljanja datoteke. Šifra greške: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'Greška: Došlo je do greške za vreme postavljanja datoteke. Šifra greške: {0} - {1}. Maksimalna veličina datoteke za postavljanje je {2}',
    'UPLOAD_ERROR_HOME_TEXT' => 'Greška: Došlo je do greške za vreme postavljanja, molimo kontaktirajte administratora za pomoć.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Veličina datoteke za postavljanje ({0} bytes) prekoračila je dozvoljeni maksimum od {1} bajtova',
    'UPLOAD_REQUEST_ERROR' => 'Desila se greška. Molim osvežite vašu stranicu i probajte ponovo.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'E',
    'LBL_EDIT_BUTTON_LABEL' => 'Edit',
    'LBL_EDIT_BUTTON_TITLE' => 'Edit',
    'LBL_DUPLICATE_BUTTON_KEY' => 'U',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Duplicate',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Duplicate',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'D',
    'LBL_DELETE_BUTTON_LABEL' => 'Delete',
    'LBL_DELETE_BUTTON_TITLE' => 'Delete',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Bulk Action',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Akcija',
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
    'LBL_SAVE_BUTTON_KEY' => 'S',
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
    'LBL_CANCEL_BUTTON_KEY' => 'X',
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

    'ERR_CONNECTOR_NOT_ARRAY' => 'Niz konektora u {0} je loše definisan ili je prazan i nemoguće je koristiti ga.',
    'ERR_SUHOSIN' => 'Tok za postavljanje datoteka je blokirao Suhosin, molimo dodajte "upload" u suhosin.executor.include.whitelist (pogledajte suitecrm.log za više informacija)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Pogrešan odgovor od servera',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Quote',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Prodajna cena',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Ručno',
        '5' => 'Every 5 minutes',
        '15' => 'Svakih 15 minuta',
        '30' => 'Svakih 30 minuta',
        '60' => 'Svaki sat',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Podsetnik je prazan ili netačan.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Podsetnik nije određen ni kao popup prozor ni kao email.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Nema pozvanih za podsetnik.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Podsetnik ne uključuje ni jedno pozvano lice, da li želite da uklonite podsetnik?',
    'LBL_DELETE_REMINDER' => 'Izbriši podsetnik',
    'LBL_OK' => 'U redu',
    'LBL_PROCEED' => 'Proceed',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Izaberite kolone',
    'LBL_COLUMN_CHOOSER' => 'Izbor kolone',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Sačuvaj izmene',
    'LBL_DISPLAYED' => 'Prikazano',
    'LBL_HIDDEN' => 'Sakriven',
    'ERR_EMPTY_COLUMNS_LIST' => 'Najmanje jedan element je zahtevan',

    'LBL_FILTER_HEADER_TITLE' => 'Filter',

    'LBL_CATEGORY' => 'Category',
    'LBL_LIST_CATEGORY' => 'Category',
    'ERR_FACTOR_TPL_INVALID' => 'Autentikaciona poruka nije validna, kontaktirajte vašeg administratora.',
    'LBL_SUBTHEMES' => 'Stil',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Sumrak',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Dan',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Svitanje',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Noć',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Podne',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Zanemari draft',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Ova operacija će obrisati ovaj e-mail, da li želite da nastavite?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Zatvori dijalog',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'Napuštanjem dijaloga za sastavljanje sve unete informacije biće izgubljene, da li želite da nastavite?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Primeni e-mail šablon',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Ova operacija će pregaziti telo i naslov e-maila, da li želite da nastavite?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Potvrđena saglasnost',
    'LBL_OPT_IN_TITLE' => 'Saglasan/a',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Datum potvrđene saglasnosti',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Datum slanja potvrde saglasnosti',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Datum neizvršene potvrde saglasnosti',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Token potvrđene saglasnosti',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Šablon poruke za potvrdu saglasnosti nije konfigurisan. Molim podesite u e-mail podešavanjima.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Opt In requires the email to be related to Account/Contact/Lead/Target',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Non-Inheritable Group',
    'LBL_PRIMARY_GROUP' => "Primarna grupa",

    // footer
    'LBL_SUITE_TOP' => 'Back to top',
    'LBL_SUITE_SUPERCHARGED' => 'Unapredio SuiteCRM',
    'LBL_SUITE_POWERED_BY' => 'Zasnovano na SugarCRM',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'Ovaj program je besplatan softver; možete ga redistributirati i/ili modifikovati po pravilima GNU Affero Opšte javne licence verzije 3 koju je objavila Fondacija za besplatan softver (GNU Affero General Public License 3, Free Software Foundation), uključujući dodatna ovlaštenja data u zaglavlju otvorenog osnovnog koda.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Resetovanje Lozinke',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Send Confirm Opt In Email',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Confirm Opt In Email sending only for Accounts/Contacts/Leads/Prospects',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Confirm Opt In Email sending is disabled, enable Confirm Opt In option in Email Settings or contact your Administrator.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Opcija za potvrdu saglasnosti nije dostupna jer kontakt nema primarnu e-mail adresu',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Slanje zahteva za potvrdu saglasnosti neuspešno',
    'LBL_CONFIRM_EMAIL_SENT' => 'Slanje zahteva za potvrdu saglasnosti uspešno',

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

$app_list_strings['moduleList']['Library'] = 'Biblioteka';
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
    'consent' => 'Saglasnost',
    'contract' => 'Contract',
    'legal_obligation' => 'Zakonska obaveza',
    'protection_of_interest' => 'Zaštita interesa',
    'public_interest' => 'Javni interes',
    'legitimate_interest' => 'Legitimate interest',
    'withdrawn' => 'Povučen',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Web stranica',
    'phone' => 'Phone',
    'given_to_user' => 'Dodeljen korisniku',
    'email' => 'Email',
    'third_party' => 'Treća strana',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Knowledge Base';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'Abu Dabi',
    'ADEN' => 'Aden',
    'AFGHANISTAN' => 'Avganistan',
    'ALBANIA' => 'Albanija',
    'ALGERIA' => 'Alžir',
    'AMERICAN SAMOA' => 'Američka Samoa',
    'ANDORRA' => 'Andora',
    'ANGOLA' => 'Angola',
    'ANTARCTICA' => 'Antartik',
    'ANTIGUA' => 'Antigva',
    'ARGENTINA' => 'Argentina',
    'ARMENIA' => 'Jermenija',
    'ARUBA' => 'Aruba',
    'AUSTRALIA' => 'Australija',
    'AUSTRIA' => 'Austrija',
    'AZERBAIJAN' => 'Azerbejdžan',
    'BAHAMAS' => 'Bahami',
    'BAHRAIN' => 'Bahrein',
    'BANGLADESH' => 'Bangladeš',
    'BARBADOS' => 'Barbados',
    'BELARUS' => 'Belorusija',
    'BELGIUM' => 'Belgija',
    'BELIZE' => 'Belize',
    'BENIN' => 'Benin',
    'BERMUDA' => 'Bermudi',
    'BHUTAN' => 'Butan',
    'BOLIVIA' => 'Bolivija',
    'BOSNIA' => 'Bosna',
    'BOTSWANA' => 'Bocvana',
    'BOUVET ISLAND' => 'Ostrvo Buvet',
    'BRAZIL' => 'Brazil',
    'BRITISH ANTARCTICA TERRITORY' => 'Britanska teritorija na Antarktiku',
    'BRITISH INDIAN OCEAN TERRITORY' => 'Britanska teritorija na Indijskom okeanu',
    'BRITISH VIRGIN ISLANDS' => 'Britanska Devičanska ostrva',
    'BRITISH WEST INDIES' => 'Britanska teritorija zapadnog Indijskog okeana',
    'BRUNEI' => 'Brunej',
    'BULGARIA' => 'Bugarska',
    'BURKINA FASO' => 'Burkina Faso',
    'BURUNDI' => 'Burundi',
    'CAMBODIA' => 'Kambodža',
    'CAMEROON' => 'Kamerun',
    'CANADA' => 'Kanada',
    'CANAL ZONE' => 'Kanalska zona',
    'CANARY ISLAND' => 'Kanarska ostrva',
    'CAPE VERDI ISLANDS' => 'Ostrva Rt Verdi',
    'CAYMAN ISLANDS' => 'Kajmanska ostrva',
    'CHAD' => 'Čad',
    'CHANNEL ISLAND UK' => 'Britansko kanal ostrvo',
    'CHILE' => 'Čile',
    'CHINA' => 'Kina',
    'CHRISTMAS ISLAND' => 'Božićno ostrvo',
    'COCOS (KEELING) ISLAND' => 'Kokosova ostrva',
    'COLOMBIA' => 'Kolumbija',
    'COMORO ISLANDS' => 'Komorska ostrva',
    'CONGO' => 'Kongo',
    'CONGO KINSHASA' => 'Kongo Kinšasa',
    'COOK ISLANDS' => 'Kukovo ostrvo',
    'COSTA RICA' => 'Kostarika',
    'CROATIA' => 'Hrvatska',
    'CUBA' => 'Kuba',
    'CURACAO' => 'Kurakao',
    'CYPRUS' => 'Kipar',
    'CZECH REPUBLIC' => 'Češka Republika',
    'DAHOMEY' => 'Dahomeji',
    'DENMARK' => 'Danska',
    'DJIBOUTI' => 'Džibuti',
    'DOMINICA' => 'Dominika',
    'DOMINICAN REPUBLIC' => 'Dominikanska Republika',
    'DUBAI' => 'Dubai',
    'ECUADOR' => 'Ekvador',
    'EGYPT' => 'Egipat',
    'EL SALVADOR' => 'El Salvador',
    'EQUATORIAL GUINEA' => 'Ekvatorijalna Gvineja',
    'ESTONIA' => 'Estonija',
    'ETHIOPIA' => 'Etiopija',
    'FAEROE ISLANDS' => 'Farska ostrva',
    'FALKLAND ISLANDS' => 'Foklandska ostrva',
    'FIJI' => 'Fidži',
    'FINLAND' => 'Finska',
    'FRANCE' => 'Francuska',
    'FRENCH GUIANA' => 'Francuska Gvajana',
    'FRENCH POLYNESIA' => 'Francuska Polinezija',
    'GABON' => 'Gabon',
    'GAMBIA' => 'Gambija',
    'GEORGIA' => 'Džordžija',
    'GERMANY' => 'Nemačka',
    'GHANA' => 'Gana',
    'GIBRALTAR' => 'Gibraltar',
    'GREECE' => 'Grčka',
    'GREENLAND' => 'Grinland',
    'GUADELOUPE' => 'Gvadalupe',
    'GUAM' => 'Guam',
    'GUATEMALA' => 'Gvatemala',
    'GUINEA' => 'Gvineja',
    'GUYANA' => 'Gvajana',
    'HAITI' => 'Haiti',
    'HONDURAS' => 'Honduras',
    'HONG KONG' => 'Hong Kong',
    'HUNGARY' => 'Mađarska',
    'ICELAND' => 'Island',
    'IFNI' => 'Ifni',
    'INDIA' => 'Indija',
    'INDONESIA' => 'Indonezija',
    'IRAN' => 'Iran',
    'IRAQ' => 'Irak',
    'IRELAND' => 'Irska',
    'ISRAEL' => 'Izrael',
    'ITALY' => 'Italija',
    'IVORY COAST' => 'Obala Slonovače',
    'JAMAICA' => 'Jamajka',
    'JAPAN' => 'Japan',
    'JORDAN' => 'Jordan',
    'KAZAKHSTAN' => 'Kazahstan',
    'KENYA' => 'Kenija',
    'KOREA' => 'Koreja',
    'KOREA, SOUTH' => 'Južna Koreja',
    'KUWAIT' => 'Kuvajt',
    'KYRGYZSTAN' => 'Kirgistan',
    'LAOS' => 'Laos',
    'LATVIA' => 'Letonija',
    'LEBANON' => 'Liban',
    'LEEWARD ISLANDS' => 'Livardska ostrva',
    'LESOTHO' => 'Lesoto',
    'LIBYA' => 'Libija',
    'LIECHTENSTEIN' => 'Lihtenštajn',
    'LITHUANIA' => 'Litvanija',
    'LUXEMBOURG' => 'Luksemburg',
    'MACAO' => 'Makao',
    'MACEDONIA' => 'Makedonija',
    'MADAGASCAR' => 'Madagaskar',
    'MALAWI' => 'Malavi',
    'MALAYSIA' => 'Malezija',
    'MALDIVES' => 'Maldivi',
    'MALI' => 'Mali',
    'MALTA' => 'Malta',
    'MARTINIQUE' => 'Martinik',
    'MAURITANIA' => 'Mauritanija',
    'MAURITIUS' => 'Mauricijus',
    'MELANESIA' => 'Mikronezija',
    'MEXICO' => 'Meksiko',
    'MOLDOVIA' => 'Moldavija',
    'MONACO' => 'Monako',
    'MONGOLIA' => 'Mongolija',
    'MOROCCO' => 'Maroko',
    'MOZAMBIQUE' => 'Mozambik',
    'MYANAMAR' => 'Mijanamar',
    'NAMIBIA' => 'Nambija',
    'NEPAL' => 'Nepal',
    'NETHERLANDS' => 'NETHERLANDS',
    'NETHERLANDS ANTILLES' => 'Holandski Antili',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'Holandski Antili - Neutralna zona',
    'NEW CALADONIA' => 'Nova Kaladonija',
    'NEW HEBRIDES' => 'Novi Hebridi',
    'NEW ZEALAND' => 'Novi Zeland',
    'NICARAGUA' => 'Nikaragva',
    'NIGER' => 'Niger',
    'NIGERIA' => 'Nigerija',
    'NORFOLK ISLAND' => 'Ostrvo Norfolk',
    'NORWAY' => 'Norveška',
    'OMAN' => 'Oman',
    'OTHER' => 'OTHER',
    'PACIFIC ISLAND' => 'Pacifičko ostrvo',
    'PAKISTAN' => 'Pakistan',
    'PANAMA' => 'Panama',
    'PAPUA NEW GUINEA' => 'Papua Nova Gvineja',
    'PARAGUAY' => 'Paragvaj',
    'PERU' => 'Peru',
    'PHILIPPINES' => 'Filipini',
    'POLAND' => 'Poljska',
    'PORTUGAL' => 'Portugalija',
    'PORTUGUESE TIMOR' => 'Portugalski Timor',
    'PUERTO RICO' => 'Porto Riko',
    'QATAR' => 'Katar',
    'REPUBLIC OF BELARUS' => 'Beloruska Republika',
    'REPUBLIC OF SOUTH AFRICA' => 'Južnoafrička Republika',
    'REUNION' => 'Reunion',
    'ROMANIA' => 'Rumunija',
    'RUSSIA' => 'Rusija',
    'RWANDA' => 'Ruanda',
    'RYUKYU ISLANDS' => 'Ostrva Riukiu',
    'SABAH' => 'Sabah',
    'SAN MARINO' => 'San Marino',
    'SAUDI ARABIA' => 'Saudijska Arabija',
    'SENEGAL' => 'Senegal',
    'SERBIA' => 'Srbija',
    'SEYCHELLES' => 'Sejšeli',
    'SIERRA LEONE' => 'Siera Leone',
    'SINGAPORE' => 'Singapur',
    'SLOVAKIA' => 'Slovačka',
    'SLOVENIA' => 'Slovenija',
    'SOMALILIAND' => 'Somalilend',
    'SOUTH AFRICA' => 'Južna Afrika',
    'SOUTH YEMEN' => 'Južni Jemen',
    'SPAIN' => 'Španija',
    'SPANISH SAHARA' => 'Španska Sahara',
    'SRI LANKA' => 'Šri Lanka',
    'ST. KITTS AND NEVIS' => 'Sveti Kits i Nevis',
    'ST. LUCIA' => 'Sveta Lucija',
    'SUDAN' => 'Sudan',
    'SURINAM' => 'Surinam',
    'SW AFRICA' => 'Južnozapadna Afrika',
    'SWAZILAND' => 'Svazilend',
    'SWEDEN' => 'Švedska',
    'SWITZERLAND' => 'Švajcarska',
    'SYRIA' => 'Sirija',
    'TAIWAN' => 'Tajvan',
    'TAJIKISTAN' => 'Tadžikistan',
    'TANZANIA' => 'Tanzania',
    'THAILAND' => 'Tajland',
    'TONGA' => 'Tonga',
    'TRINIDAD' => 'Trinidad',
    'TUNISIA' => 'Tunis',
    'TURKEY' => 'Turska',
    'UGANDA' => 'Uganda',
    'UKRAINE' => 'Ukraina',
    'UNITED ARAB EMIRATES' => 'Ujedinjeni Arapski Emirati',
    'UNITED KINGDOM' => 'Velika Britanija',
    'URUGUAY' => 'Urugvaj',
    'US PACIFIC ISLAND' => 'Američko Pacifičko ostrvo',
    'US VIRGIN ISLANDS' => 'Američka Devičanska ostrva',
    'USA' => 'Sjedinjene Američke Države',
    'UZBEKISTAN' => 'Uzbekistan',
    'VANUATU' => 'Vanuatu',
    'VATICAN CITY' => 'Vatikan',
    'VENEZUELA' => 'Venecuela',
    'VIETNAM' => 'Vijetnam',
    'WAKE ISLAND' => 'Ostrvo Vejk',
    'WEST INDIES' => 'Zapadni Indijski okean',
    'WESTERN SAHARA' => 'Zapadna Sahara',
    'YEMEN' => 'Jemen',
    'ZAIRE' => 'Zair',
    'ZAMBIA' => 'Zambija',
    'ZIMBABWE' => 'Zimbabve',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'BIG-5 (Tajvan i Hongkong)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS ćirilica)',
    'CP1252' => 'CP1252 (MS Zapadna Evropa & US)',
    'EUC-CN' => 'EUC-CN (Pojednostavljen kineski GB2312)',
    'EUC-JP' => 'EUC-JP (Unix japanski)',
    'EUC-KR' => 'EUC-KR (Koreanski)',
    'EUC-TW' => 'EUC-TW (Tajvanski)',
    'ISO-2022-JP' => 'ISO-2022-JP (Japanese)',
    'ISO-2022-KR' => 'ISO-2022-KR (Koreanski)',
    'ISO-8859-1' => 'ISO-8859-1 (Zapadna Evropa i US)',
    'ISO-8859-2' => 'ISO-8859-2 (Centralna i istočna Evropa)',
    'ISO-8859-3' => 'ISO-8859-3 (Latinica 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Latinica 4)',
    'ISO-8859-5' => 'ISO-8859-5 (Ćirilica)',
    'ISO-8859-6' => 'ISO-8859-6 (Arapski)',
    'ISO-8859-7' => 'ISO-8859-7 (Grčki)',
    'ISO-8859-8' => 'ISO-8859-8 (Hebrejski)',
    'ISO-8859-9' => 'ISO-8859-9 (Latinica 5)',
    'ISO-8859-10' => 'ISO-8859-10 (Latinica 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Latinica 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Latinica 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Latinica 9)',
    'KOI8-R' => 'KOI8-R (Ruska ćirilica)',
    'KOI8-U' => 'KOI8-U (Ukrajinska ćirilica)',
    'SJIS' => '&#39;SJIS (MS Japanski)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'Afrika/Alžir',
    'Africa/Luanda' => 'Afrika/Luanda',
    'Africa/Porto-Novo' => 'Afrika/Porto-Novo',
    'Africa/Gaborone' => 'Afrika/Gaborone',
    'Africa/Ouagadougou' => 'Afrika/Uagadugu',
    'Africa/Bujumbura' => 'Afrika/Budžumbura',
    'Africa/Douala' => 'Afrika/Douala',
    'Atlantic/Cape_Verde' => 'Atlantik/Kejp_Verde',
    'Africa/Bangui' => 'Afrika/Banguj',
    'Africa/Ndjamena' => 'Afrika/Ndžamena',
    'Indian/Comoro' => 'Indijski_okean/Komori',
    'Africa/Kinshasa' => 'Afrika/Kinšasa',
    'Africa/Lubumbashi' => 'Afrika/Lubumbaši',
    'Africa/Brazzaville' => 'Afrika/Brazavil',
    'Africa/Abidjan' => 'Afrika/Abidžan',
    'Africa/Djibouti' => 'Afrika/Džibuti',
    'Africa/Cairo' => 'Afrika/Kairo',
    'Africa/Malabo' => 'Afrika/Malabo',
    'Africa/Asmera' => 'Afrika/Asmara',
    'Africa/Addis_Ababa' => 'Afrika/Adis_Abeba',
    'Africa/Libreville' => 'Afrika/Librevil',
    'Africa/Banjul' => 'Afrika/Bandžul',
    'Africa/Accra' => 'Afrika/Akra',
    'Africa/Conakry' => 'Afrika/Konarki',
    'Africa/Bissau' => 'Afrika/Bisao',
    'Africa/Nairobi' => 'Afrika/Najrobi',
    'Africa/Maseru' => 'Afrika/Maseru',
    'Africa/Monrovia' => 'Afrika/Monrovija',
    'Africa/Tripoli' => 'Afrika/Tripoli',
    'Indian/Antananarivo' => 'Indijski_okean/Antananarivo',
    'Africa/Blantyre' => 'Afrika/Blantire',
    'Africa/Bamako' => 'Afrika/Bamako',
    'Africa/Nouakchott' => 'Afrika/Nuakšot',
    'Indian/Mauritius' => 'Indijski_okean/Mauricijus',
    'Indian/Mayotte' => 'Indijski_okean/Majot',
    'Africa/Casablanca' => 'Afrika/Kazablanka',
    'Africa/El_Aaiun' => 'Afrika/El_Ajun',
    'Africa/Maputo' => 'Afrika/Maputo',
    'Africa/Windhoek' => 'Afrika/Vindhuk',
    'Africa/Niamey' => 'Afrika/Nijamej',
    'Africa/Lagos' => 'Afrika/Lagos',
    'Indian/Reunion' => 'Indijski_okean/Reinion',
    'Africa/Kigali' => 'Afrika/Kigali',
    'Atlantic/St_Helena' => 'Atlantik/Sv._Helena',
    'Africa/Sao_Tome' => 'Afrika/Sao_Tome',
    'Africa/Dakar' => 'Afrika/Dakar',
    'Indian/Mahe' => 'Indijski_okean/Mahe',
    'Africa/Freetown' => 'Afrika/Fritaun',
    'Africa/Mogadishu' => 'Afrika/Mogadiš',
    'Africa/Johannesburg' => 'Afrika/Johanesburg',
    'Africa/Khartoum' => 'Afrika/Kartum',
    'Africa/Mbabane' => 'Afrika/Mbabane',
    'Africa/Dar_es_Salaam' => 'Afrika/Dar_es_Salam',
    'Africa/Lome' => 'Afrika/Lome',
    'Africa/Tunis' => 'Afrika/Tunis',
    'Africa/Kampala' => 'Afrika/Kampala',
    'Africa/Lusaka' => 'Afrika/Lusaka',
    'Africa/Harare' => 'Afrika/Harare',
    'Antarctica/Casey' => 'Antarktik/Kejsi',
    'Antarctica/Davis' => 'Antarktik/Dejvis',
    'Antarctica/Mawson' => 'Antarktik/Moson',
    'Indian/Kerguelen' => 'Indijski_okean/Kergulen',
    'Antarctica/DumontDUrville' => 'Antarktik/DumontDUrville',
    'Antarctica/Syowa' => 'Antarktik/Sjova',
    'Antarctica/Vostok' => 'Antarktik/Vostok',
    'Antarctica/Rothera' => 'Antarktik/Rotera',
    'Antarctica/Palmer' => 'Antarktik/Palmer',
    'Antarctica/McMurdo' => 'Antarktik/MekMurdo',
    'Asia/Kabul' => 'Azija/Kabul',
    'Asia/Yerevan' => 'Azija/Jerevan',
    'Asia/Baku' => 'Azija/Baku',
    'Asia/Bahrain' => 'Azija/Bahrein',
    'Asia/Dhaka' => 'Azija/Daka',
    'Asia/Thimphu' => 'Azija/Timpu',
    'Indian/Chagos' => 'Indijski_okean/Čagos',
    'Asia/Brunei' => 'Azija/Brunej',
    'Asia/Rangoon' => 'Azija/Rangun',
    'Asia/Phnom_Penh' => 'Azija/Pnom_Pen',
    'Asia/Beijing' => 'Azija/Peking',
    'Asia/Harbin' => 'Azija/Harbin',
    'Asia/Shanghai' => 'Azija/Šangaj',
    'Asia/Chongqing' => 'Azija/Čonking',
    'Asia/Urumqi' => 'Azija/Urumqi',
    'Asia/Kashgar' => 'Azija/Kašgar',
    'Asia/Hong_Kong' => 'Azija/Hong_Kong',
    'Asia/Taipei' => 'Azija/Tajpej',
    'Asia/Macau' => 'Azija/Makao',
    'Asia/Nicosia' => 'Azija/Nikozija',
    'Asia/Tbilisi' => 'Azija/Tbilisi',
    'Asia/Dili' => 'Azija/Dili',
    'Asia/Calcutta' => 'Azija/Kalkuta',
    'Asia/Jakarta' => 'Azija/Džakarta',
    'Asia/Pontianak' => 'Azija/Pontianak',
    'Asia/Makassar' => 'Azija/Makasar',
    'Asia/Jayapura' => 'Azija/Džajapura',
    'Asia/Tehran' => 'Azija/Teheran',
    'Asia/Baghdad' => 'Azija/Bagdad',
    'Asia/Jerusalem' => 'Azija/Jerusalim',
    'Asia/Tokyo' => 'Azija/Tokijo',
    'Asia/Amman' => 'Azija/Aman',
    'Asia/Almaty' => 'Azija/Almati',
    'Asia/Qyzylorda' => 'Azija/Kizilorda',
    'Asia/Aqtobe' => 'Azija/Aktobe',
    'Asia/Aqtau' => 'Azija/Aktau',
    'Asia/Oral' => 'Azija/Oral',
    'Asia/Bishkek' => 'Azija/Biškek',
    'Asia/Seoul' => 'Azija/Seul',
    'Asia/Pyongyang' => 'Azija/Pjongjang',
    'Asia/Kuwait' => 'Azija/Kuvajt',
    'Asia/Vientiane' => 'Azija/Viijentijan',
    'Asia/Beirut' => 'Azija/Bejrut',
    'Asia/Kuala_Lumpur' => 'Azija/Kuala_Lumpur',
    'Asia/Kuching' => 'Azija/Kuačing',
    'Indian/Maldives' => 'Indijski_okean/Maldivi',
    'Asia/Hovd' => 'Azija/Hovd',
    'Asia/Ulaanbaatar' => 'Azija/Ulan_Bator',
    'Asia/Choibalsan' => 'Azija/Čojbalsan',
    'Asia/Katmandu' => 'Azija/Katmandu',
    'Asia/Muscat' => 'Azija/Muskat',
    'Asia/Karachi' => 'Azija/Karači',
    'Asia/Gaza' => 'Azija/Gaza',
    'Asia/Manila' => 'Azija/Manila',
    'Asia/Qatar' => 'Azija/Katar',
    'Asia/Riyadh' => 'Azija/Rijad',
    'Asia/Singapore' => 'Azija/Singapur',
    'Asia/Colombo' => 'Azija/Kolombo',
    'Asia/Damascus' => 'Azija/Damask',
    'Asia/Dushanbe' => 'Azija/Dušanbe',
    'Asia/Bangkok' => 'Azija/Bangkok',
    'Asia/Ashgabat' => 'Azija/Ašgabat',
    'Asia/Dubai' => 'Azija/Dubaji',
    'Asia/Samarkand' => 'Azija/Samarkand',
    'Asia/Tashkent' => 'Azija/Taškent',
    'Asia/Saigon' => 'Azija/Sajgon',
    'Asia/Aden' => 'Azija/Aden',
    'Australia/Darwin' => 'Australija/Darvin',
    'Australia/Perth' => 'Australija/Pert',
    'Australia/Brisbane' => 'Australija/Brizbejn',
    'Australia/Lindeman' => 'Australija/Lindeman',
    'Australia/Adelaide' => 'Australija/Adelejd',
    'Australia/Hobart' => 'Australija/Hobart',
    'Australia/Currie' => 'Australija/Kjuri',
    'Australia/Melbourne' => 'Australija/Melburn',
    'Australia/Sydney' => 'Australija/Sidnej',
    'Australia/Broken_Hill' => 'Australija/Broken_Hil',
    'Indian/Christmas' => 'Indijski_okean/Božićna_ostrva',
    'Pacific/Rarotonga' => 'Pacifik/Rarotonga',
    'Indian/Cocos' => 'Indijski_okean/Kokos',
    'Pacific/Fiji' => 'Pacifik/Fidži',
    'Pacific/Gambier' => 'Pacifik/Gambir',
    'Pacific/Marquesas' => 'Pacifik/Markezas',
    'Pacific/Tahiti' => 'Pacifik/Tahiti',
    'Pacific/Guam' => 'Pacifik/Guam',
    'Pacific/Tarawa' => 'Pacifik/Tarava',
    'Pacific/Enderbury' => 'Pacifik/Enderburi',
    'Pacific/Kiritimati' => 'Pacifik/Kiritimati',
    'Pacific/Saipan' => 'Pacifik/Saipan',
    'Pacific/Majuro' => 'Pacifik/Majuro',
    'Pacific/Kwajalein' => 'Pacifik/Kvadžalin',
    'Pacific/Truk' => 'Pacifik/Truk',
    'Pacific/Pohnpei' => 'Pacifik/Pohnpei',
    'Pacific/Kosrae' => 'Pacifik/Kosre',
    'Pacific/Nauru' => 'Pacifik/Nauru',
    'Pacific/Noumea' => 'Pacifik/Numea',
    'Pacific/Auckland' => 'Pacifik/Oklend',
    'Pacific/Chatham' => 'Pacifik/Čatam',
    'Pacific/Niue' => 'Pacifik/Niue',
    'Pacific/Norfolk' => 'Pacifik/Norfolk',
    'Pacific/Palau' => 'Pacifik/Palau',
    'Pacific/Port_Moresby' => 'Pacifik/Port_Morezbi',
    'Pacific/Pitcairn' => 'Pacifik/Pitkairn',
    'Pacific/Pago_Pago' => 'Pacifik/Pago_Pago',
    'Pacific/Apia' => 'Pacifik/Apia',
    'Pacific/Guadalcanal' => 'Pacifik/Gvadalkanal',
    'Pacific/Fakaofo' => 'Pacifik/Fakaofo',
    'Pacific/Tongatapu' => 'Pacifik/Tongatapu',
    'Pacific/Funafuti' => 'Pacifik/Funafuti',
    'Pacific/Johnston' => 'Pacifik/Džonston',
    'Pacific/Midway' => 'Pacifik/Midvej',
    'Pacific/Wake' => 'Pacifik/Vejk',
    'Pacific/Efate' => 'Pacifik/Efate',
    'Pacific/Wallis' => 'Pacifik/Valis',
    'Europe/London' => 'Evropa/London',
    'Europe/Dublin' => 'Evropa/Dablin',
    'WET' => 'WET',
    'CET' => 'CET',
    'MET' => 'MET',
    'EET' => 'EET',
    'Europe/Tirane' => 'Evropa/Tirana',
    'Europe/Andorra' => 'Evropa/Andora',
    'Europe/Vienna' => 'Evropa/Beč',
    'Europe/Minsk' => 'Evropa/Minsk',
    'Europe/Brussels' => 'Evropa/Brisel',
    'Europe/Sofia' => 'Evropa/Sofija',
    'Europe/Prague' => 'Evropa/Prag',
    'Europe/Copenhagen' => 'Evropa/Kopenhagen',
    'Atlantic/Faeroe' => 'Atlantik/Farska_ostrva',
    'America/Danmarkshavn' => 'Amerika/Danmarkšavn',
    'America/Scoresbysund' => 'Amerika/Skorzbisund',
    'America/Godthab' => 'Amerika/Godthab',
    'America/Thule' => 'Amerika/Tule',
    'Europe/Tallinn' => 'Evropa/Talin',
    'Europe/Helsinki' => 'Evropa/Helsinki',
    'Europe/Paris' => 'Evropa/Pariz',
    'Europe/Berlin' => 'Evropa/Berlin',
    'Europe/Gibraltar' => 'Evropa/Gibraltar',
    'Europe/Athens' => 'Evropa/Atina',
    'Europe/Budapest' => 'Evropa/Budimpešta',
    'Atlantic/Reykjavik' => 'Atlantik/Rejkjavik',
    'Europe/Rome' => 'Evropa/Rim',
    'Europe/Riga' => 'Evropa/Riga',
    'Europe/Vaduz' => 'Evropa/Vaduz',
    'Europe/Vilnius' => 'vropa/Vilnijus',
    'Europe/Luxembourg' => 'Evropa/Luksemburg',
    'Europe/Malta' => 'Evropa/Malta',
    'Europe/Chisinau' => 'Evropa/Kišinjev',
    'Europe/Monaco' => 'Evropa/Monako',
    'Europe/Amsterdam' => 'Evropa/Amstredam',
    'Europe/Oslo' => 'Evropa/Oslo',
    'Europe/Warsaw' => 'Evropa/Varšava',
    'Europe/Lisbon' => 'Evropa/Lisabon',
    'Atlantic/Azores' => 'Atlantik/Azori',
    'Atlantic/Madeira' => 'Atlantik/Madera',
    'Europe/Bucharest' => 'Evropa/Bukurešt',
    'Europe/Kaliningrad' => 'Evropa/Kaljiningrad',
    'Europe/Moscow' => 'Evropa/Moskva',
    'Europe/Samara' => 'Evropa/Samara',
    'Asia/Yekaterinburg' => 'Azija/Jekaterinburg',
    'Asia/Omsk' => 'Azija/Omsk',
    'Asia/Novosibirsk' => 'Azija/Novosibirsk',
    'Asia/Krasnoyarsk' => 'Azija/Krasnojarsk',
    'Asia/Irkutsk' => 'Azija/Irkutsk',
    'Asia/Yakutsk' => 'Azija/Jakutsk',
    'Asia/Vladivostok' => '&#39;Azija/Vladivostok',
    'Asia/Sakhalin' => 'Azija/Sahalin',
    'Asia/Magadan' => 'Azija/Magadan',
    'Asia/Kamchatka' => 'Azija/Kamčatka',
    'Asia/Anadyr' => 'Azija/Anadir',
    'Europe/Belgrade' => 'Evropa/Beograd',
    'Europe/Madrid' => 'Evropa/Madrid',
    'Africa/Ceuta' => 'Afrika/Seuta',
    'Atlantic/Canary' => 'Atlantik/Kanarska_ostrva',
    'Europe/Stockholm' => 'Evropa/Stokholm',
    'Europe/Zurich' => '&#39;Evropa/Cirih',
    'Europe/Istanbul' => 'Evropa/Istanbul',
    'Europe/Kiev' => 'Evropa/Kijev',
    'Europe/Uzhgorod' => 'Evropa/Užnogord',
    'Europe/Zaporozhye' => 'Evropa/Zaporožje',
    'Europe/Simferopol' => 'Evropa/Simferopolj',
    'America/New_York' => 'Amerika/Njujork',
    'America/Chicago' => 'Amerika/Čikago',
    'America/North_Dakota/Center' => 'Amerika/Severna_Dakota/Centar',
    'America/Denver' => 'Amerika/Denver',
    'America/Los_Angeles' => 'Amerika/Los_Anđeles',
    'America/Juneau' => 'Amerika/Žuno',
    'America/Yakutat' => 'Amerika/Jakutat',
    'America/Anchorage' => 'Amerika/Enkoridž',
    'America/Nome' => 'Amerika/Nom',
    'America/Adak' => 'Amerika/Adak',
    'Pacific/Honolulu' => 'Pacifik/Honolulu',
    'America/Phoenix' => 'Amerika/Feniks',
    'America/Boise' => 'Amerika/Boize',
    'America/Indiana/Indianapolis' => 'Amerika/Indijana/Indijanopolis',
    'America/Indiana/Marengo' => 'Amerika/Indijana/Marengo',
    'America/Indiana/Knox' => 'Amerika/Indijana/Noks',
    'America/Indiana/Vevay' => 'Amerika/Indijana/Vevaj',
    'America/Kentucky/Louisville' => 'Amerika/Kentaki/Luivil',
    'America/Kentucky/Monticello' => 'Amerika/Kentaki/Montičelo',
    'America/Detroit' => 'Amerika/Detroit',
    'America/Menominee' => 'Amerika/Menomini',
    'America/St_Johns' => 'Amerika/Sent_Džons',
    'America/Goose_Bay' => 'Amerika/Gus_Bej',
    'America/Halifax' => 'Amerika/Halifaks',
    'America/Glace_Bay' => 'Amerika/Glejs_Bej',
    'America/Montreal' => 'Amerika/Montreal',
    'America/Toronto' => 'Amerika/Toronto',
    'America/Thunder_Bay' => 'Amerika/Tander_Bej',
    'America/Nipigon' => 'Amerika/Nipigon',
    'America/Rainy_River' => 'Amerika/Rejni_River',
    'America/Winnipeg' => 'Amerika/Vinipeg',
    'America/Regina' => 'Amerika/Regina',
    'America/Swift_Current' => 'Amerika/Svift_Karent',
    'America/Edmonton' => 'Amerika/Edmonton',
    'America/Vancouver' => 'Amerika/Vankuver',
    'America/Dawson_Creek' => 'Amerika/Doson_Krik',
    'America/Pangnirtung' => 'Amerika/Pangnirtung',
    'America/Iqaluit' => 'Amerika/Ikalujt',
    'America/Coral_Harbour' => 'Amerika/Koral_Harbor',
    'America/Rankin_Inlet' => 'Amerika/Rankin_Inlet',
    'America/Cambridge_Bay' => 'Amerika/Kembridž_Bej',
    'America/Yellowknife' => 'Amerika/Jelounajf',
    'America/Inuvik' => 'Amerika/Inuvik',
    'America/Whitehorse' => 'Amerika/Vajthors',
    'America/Dawson' => 'Amerika/Doson',
    'America/Cancun' => 'Amerika/Kankun',
    'America/Merida' => 'Amerika/Merida',
    'America/Monterrey' => 'Amerika/Moterej',
    'America/Mexico_City' => 'Amerika/Meksiko_Siti',
    'America/Chihuahua' => 'Amerika/Čivava',
    'America/Hermosillo' => 'Amerika/Ermosiljo',
    'America/Mazatlan' => 'Amerika/Mazatlan',
    'America/Tijuana' => 'Amerika/Tihuana',
    'America/Anguilla' => 'Amerika/Angvila',
    'America/Antigua' => 'Amerika/Antigva',
    'America/Nassau' => 'Amerika/Nasau',
    'America/Barbados' => 'Amerika/Barbados',
    'America/Belize' => 'Amerika/Belize',
    'Atlantic/Bermuda' => 'Atlantik/Bermudi',
    'America/Cayman' => 'Amerika/Kajman',
    'America/Costa_Rica' => 'Amerika/Kostarika',
    'America/Havana' => 'Amerika/Havana',
    'America/Dominica' => 'Amerika/Dominika',
    'America/Santo_Domingo' => 'Amerika/Santo_Domingo',
    'America/El_Salvador' => 'Amerika/El_Salvador',
    'America/Grenada' => 'Amerika/Grenada',
    'America/Guadeloupe' => 'Amerika/Gvadelupe',
    'America/Guatemala' => 'Amerika/Gvatemala',
    'America/Port-au-Prince' => 'Amerika/Port-o-Prins',
    'America/Tegucigalpa' => 'Amerika/Tegucigalpa',
    'America/Jamaica' => 'Amerika/Jamajka',
    'America/Martinique' => 'Amerika/Martinik',
    'America/Montserrat' => 'Amerika/Montserat',
    'America/Managua' => 'Amerika/Managva',
    'America/Panama' => 'Amerika/Panama',
    'America/Puerto_Rico' => 'Amerika/Portoriko',
    'America/St_Kitts' => 'Amerika/Sv_Kits',
    'America/St_Lucia' => 'Amerika/Sv_Lucija',
    'America/Miquelon' => 'Amerika/Mikelon',
    'America/St_Vincent' => 'Amerika/Sv_Vinsent',
    'America/Grand_Turk' => 'Amerika/Grand_Turk',
    'America/Tortola' => 'Amerika/Tortola',
    'America/St_Thomas' => 'Amerika/Sv_Tomas',
    'America/Argentina/Buenos_Aires' => 'Amerika/Argentina/Buenos_Ajres',
    'America/Argentina/Cordoba' => 'Amerika/Argentina/Kordoba',
    'America/Argentina/Tucuman' => 'Amerika/Argentina/Tukuman',
    'America/Argentina/La_Rioja' => 'Amerika/Argentina/La_Rioha',
    'America/Argentina/San_Juan' => 'Amerika/Argentina/San_Huan',
    'America/Argentina/Jujuy' => 'Amerika/Argentina/Huhui',
    'America/Argentina/Catamarca' => 'Amerika/Argentina/Katamarka',
    'America/Argentina/Mendoza' => 'Amerika/Argentina/Mendoza',
    'America/Argentina/Rio_Gallegos' => 'Amerika/Argentina/Rio_Galjegos',
    'America/Argentina/Ushuaia' => 'Amerika/Argentina/Ušuaja',
    'America/Aruba' => 'Amerika/Aruba',
    'America/La_Paz' => 'Amerika/La_Paz',
    'America/Noronha' => 'Amerika/Noronja',
    'America/Belem' => 'Amerika/Belem',
    'America/Fortaleza' => 'Amerika/Fortaleza',
    'America/Recife' => 'Amerika/Resifi',
    'America/Araguaina' => 'Amerika/Aragvijana',
    'America/Maceio' => 'Amerika/Masejo',
    'America/Bahia' => 'Amerika/Baija',
    'America/Sao_Paulo' => 'Amerika/Sao_Paulo',
    'America/Campo_Grande' => 'Amerika/Kampo_Grande',
    'America/Cuiaba' => 'Amerika/Kujuba',
    'America/Porto_Velho' => 'Amerika/Porto_Velo',
    'America/Boa_Vista' => 'Amerika/Boa_Vista',
    'America/Manaus' => 'Amerika/Manaus',
    'America/Eirunepe' => 'Amerika/Ejrunepe',
    'America/Rio_Branco' => 'Amerika/Rio_Branko',
    'America/Santiago' => 'Amerika/Santiago',
    'Pacific/Easter' => 'Pacifik/Uskršnje_ostrvo',
    'America/Bogota' => 'Amerika/Bogota',
    'America/Curacao' => 'Amerika/Kurakao',
    'America/Guayaquil' => 'Amerika/Gvajakvil',
    'Pacific/Galapagos' => 'Pacifik/Galapagos',
    'Atlantic/Stanley' => 'Atlantik/Stenli',
    'America/Cayenne' => 'Amerika/Kajen',
    'America/Guyana' => 'Amerika/Gijana',
    'America/Asuncion' => 'Amerika/Asunsion',
    'America/Lima' => 'Amerika/Lima',
    'Atlantic/South_Georgia' => 'Atlantik/Južna_Džodžija',
    'America/Paramaribo' => 'Amerika/Paramaribo',
    'America/Port_of_Spain' => 'Amerika/Port_ov_Spejn',
    'America/Montevideo' => 'Amerika/Montevideo',
    'America/Caracas' => 'Amerika/Karakas',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'GoToMeeting',
    'IBMSmartCloud' => 'IBM SmartCloud',
    'Google' => 'Google Docs',
    'Box' => 'Box.net',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Google Docs',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Docs',
);
$app_list_strings['token_status'] = array(
    1 => 'Zahtev',
    2 => 'Pristup',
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
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Knowledge Base';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'Kategorije Baze znanja';
$app_list_strings['aok_status_list']['Draft'] = 'Draft';
$app_list_strings['aok_status_list']['Expired'] = 'Expired';
$app_list_strings['aok_status_list']['In_Review'] = 'In Review';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Privatni';
$app_list_strings['aok_status_list']['published_public'] = 'Javno';

$app_list_strings['moduleList']['FP_events'] = 'Događaji';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Lokacije';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Pozvan';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Nije pozvan';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Prisustvovao';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Nije prisustvovao';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Accepted';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Declined';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Bez odgovora';

$app_strings['LBL_STATUS_EVENT'] = 'Status poziva';
$app_strings['LBL_ACCEPT_STATUS'] = 'Prihvati status';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Ova strana';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Svi zapisi';
$app_strings['LBL_LISTVIEW_NONE'] = 'Nijedna';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Događaji za slučaj';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Ažuriranja slučaja';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '========== Molimo da odgovorite iznad ove linije ==========';

//aop
$app_list_strings['case_state_default_key'] = 'Otvoreno';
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
        'Single' => 'Jedan korisnik',
        'Account' => 'Korisnik računa',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'Podrazumevani predložak',
    'singleUser' => 'Jedan korisnik',
    'roundRobin' => 'Round-Robin',
    'leastBusy' => 'Least-Busy',
    'random' => 'Nasumično',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Izveštaji';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Uslovi za izveštaj';
$app_list_strings['moduleList']['AOR_Charts'] = 'Dijagrami izveštaja';
$app_list_strings['moduleList']['AOR_Fields'] = 'Polja izveštaja';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Zakazani izveštaji';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Jednako';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Nije jednako';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Greater Than';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Less Than';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Veće od ili jednako';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Manje od ili jednako';
$app_list_strings['aor_operator_list']['Contains'] = 'Contains';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Starts With';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Završava se sa';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'G-m-d';
$app_list_strings['aor_format_options']['m-d-Y'] = 'm-d-Y';
$app_list_strings['aor_format_options']['d-m-Y'] = 'd-m-Y';
$app_list_strings['aor_format_options']['Y/m/d'] = 'Y/m/d';
$app_list_strings['aor_format_options']['m/d/Y'] = 'm/d/Y';
$app_list_strings['aor_format_options']['d/m/Y'] = 'd/m/G';
$app_list_strings['aor_format_options']['Y.m.d'] = 'Y.m.d';
$app_list_strings['aor_format_options']['m.d.Y'] = 'm.d.Y';
$app_list_strings['aor_format_options']['d.m.Y'] = 'd.m.Y';
$app_list_strings['aor_format_options']['Ymd'] = 'Gmd';
$app_list_strings['aor_format_options']['Y-m'] = 'G-m';
$app_list_strings['aor_format_options']['Y'] = 'G';
$app_list_strings['aor_condition_operator_list']['And'] = 'And';
$app_list_strings['aor_condition_operator_list']['OR'] = 'OR';
$app_list_strings['aor_condition_type_list']['Value'] = 'Vrednost';
$app_list_strings['aor_condition_type_list']['Field'] = 'Polje';
$app_list_strings['aor_condition_type_list']['Date'] = 'Date';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Jedno od';
$app_list_strings['aor_condition_type_list']['Period'] = 'Period';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Trenutni korisnik';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Minutes';
$app_list_strings['aor_date_type_list']['hour'] = 'Hours';
$app_list_strings['aor_date_type_list']['day'] = 'Days';
$app_list_strings['aor_date_type_list']['week'] = 'Nedelje';
$app_list_strings['aor_date_type_list']['month'] = 'Meseci';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Radno vreme';
$app_list_strings['aor_date_options']['now'] = 'Sada';
$app_list_strings['aor_date_options']['field'] = 'Ovo polje';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Ascending';
$app_list_strings['aor_sort_operator']['DESC'] = 'Descending';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Broj';
$app_list_strings['aor_function_list']['MIN'] = 'Minimum';
$app_list_strings['aor_function_list']['MAX'] = 'Maksimum';
$app_list_strings['aor_function_list']['SUM'] = 'Zbir';
$app_list_strings['aor_function_list']['AVG'] = 'Prosek';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Count';
$app_list_strings['aor_total_options']['SUM'] = 'Sum';
$app_list_strings['aor_total_options']['AVG'] = 'Average';
$app_list_strings['aor_chart_types']['bar'] = 'Trakasti grafikon';
$app_list_strings['aor_chart_types']['line'] = 'Linijski dijagram';
$app_list_strings['aor_chart_types']['pie'] = 'Pita grafikon';
$app_list_strings['aor_chart_types']['radar'] = 'Radar grafikon';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Naslagane trake';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Grupisane trake';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Monthly';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Weekly';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Daily';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Active';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Inactive';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Korisnik';
$app_list_strings['aor_email_type_list']['Users'] = 'Users';
$app_list_strings['aor_assign_options']['all'] = 'SVI KORISNICI';
$app_list_strings['aor_assign_options']['role'] = 'SVI korisnici u ulozi';
$app_list_strings['aor_assign_options']['security_group'] = 'SVI korisnici u sigurnosnoj grupi';
$app_list_strings['date_time_period_list']['today'] = 'Today';
$app_list_strings['date_time_period_list']['yesterday'] = 'Juče';
$app_list_strings['date_time_period_list']['this_week'] = 'Ove nedelje';
$app_list_strings['date_time_period_list']['last_week'] = 'Poslednja nedelja';
$app_list_strings['date_time_period_list']['last_month'] = 'Last Month';
$app_list_strings['date_time_period_list']['this_month'] = 'This Month';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Ovaj kvartal';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Poslednji kvartal';
$app_list_strings['date_time_period_list']['this_year'] = 'Ove godine';
$app_list_strings['date_time_period_list']['last_year'] = 'Prošle godine';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'na';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'na';
$app_strings['LBL_CRON_AT'] = 'u';
$app_strings['LBL_CRON_RAW'] = 'Napredni';
$app_strings['LBL_CRON_MIN'] = 'Min';
$app_strings['LBL_CRON_HOUR'] = 'Sati';
$app_strings['LBL_CRON_DAY'] = 'Day';
$app_strings['LBL_CRON_MONTH'] = 'Mesec';
$app_strings['LBL_CRON_DOW'] = 'DOW';
$app_strings['LBL_CRON_DAILY'] = 'Daily';
$app_strings['LBL_CRON_WEEKLY'] = 'Weekly';
$app_strings['LBL_CRON_MONTHLY'] = 'Monthly';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Contracts';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Invoices';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF šabloni';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Proizvodi - Kategorije';
$app_list_strings['moduleList']['AOS_Products'] = 'Products';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Stavke';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Grupe stavki po linijama';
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
$app_list_strings['quote_stage_dom']['Negotiation'] = 'U pregovoru';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Isporučeno';
$app_list_strings['quote_stage_dom']['On Hold'] = 'On Hold';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Potvrđeno';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Zatvoreno prihvaćeno';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Closed Lost';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Zatvoreno napušteno';
$app_list_strings['quote_term_dom']['Net 15'] = 'Neto 15 dana';
$app_list_strings['quote_term_dom']['Net 30'] = 'Neto 30 dana';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Odobreno';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Neodobreno';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7.5%';
$app_list_strings['vat_list']['17.5'] = '17.5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = 'Proc';
$app_list_strings['discount_list']['Amount'] = 'Izn';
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
$app_list_strings['invoice_status_dom']['Paid'] = 'Plaćeno';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Nije plaćeno';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Otkazano';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Nije fakturisano';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Fakturisano';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'Laptopovi';
$app_list_strings['product_category_dom']['Desktops'] = 'Desktop';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Dobro';
$app_list_strings['product_type_dom']['Service'] = 'Service';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Quotes';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Invoices';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Contracts';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Quotes';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Invoices';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Contracts';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Accounts';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Contacts';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Leads';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Not Started';
$app_list_strings['contract_status_list']['In Progress'] = 'In Progress';
$app_list_strings['contract_status_list']['Signed'] = 'Potpisano';
$app_list_strings['contract_type_list']['Type'] = 'Tip';
$app_strings['LBL_PRINT_AS_PDF'] = 'Štampaj kao PDF';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Izaberite šablon';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'GREŠKA\nNisu pronađeni šabloni.\nMolimo da napravite iste u PDF šabloni modulu';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Automatske radnje';
$app_list_strings['moduleList']['AOW_Conditions'] = 'Uslovi procesa rada';
$app_list_strings['moduleList']['AOW_Processed'] = 'Nadgledanje procesa';
$app_list_strings['moduleList']['AOW_Actions'] = 'Akcije procesa rada';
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
$app_list_strings['aow_operator_list']['is_null'] = 'je prazno';
$app_list_strings['aow_process_status_list']['Complete'] = 'Complete';
$app_list_strings['aow_process_status_list']['Running'] = 'Uključena';
$app_list_strings['aow_process_status_list']['Pending'] = 'Pending';
$app_list_strings['aow_process_status_list']['Failed'] = 'Failed';
$app_list_strings['aow_condition_operator_list']['And'] = 'And';
$app_list_strings['aow_condition_operator_list']['OR'] = 'OR';
$app_list_strings['aow_condition_type_list']['Value'] = 'Value';
$app_list_strings['aow_condition_type_list']['Field'] = 'Field';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Svaka promena';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'U sigurnosnoj grupi';
$app_list_strings['aow_condition_type_list']['Date'] = 'Date';
$app_list_strings['aow_condition_type_list']['Multi'] = 'One of';
$app_list_strings['aow_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_action_type_list']['Date'] = 'Date';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'U krug';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Najmanje zauzet';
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
$app_list_strings['aow_email_type_list']['Record Email'] = 'Zabeleži email';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Povezano polje';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Korisnik';
$app_list_strings['aow_email_type_list']['Users'] = 'Users';
$app_list_strings['aow_email_to_list']['to'] = 'To';
$app_list_strings['aow_email_to_list']['cc'] = 'Cc';
$app_list_strings['aow_email_to_list']['bcc'] = 'Bcc';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Svi zapisi';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Novi zapisi';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Izmenjeni zapisi';
$app_list_strings['aow_run_when_list']['Always'] = 'Uvek';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Samo pri čuvanju';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Samo po planeru';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Projekti - Šabloni';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Šabloni za zadatke u projektima';
$app_list_strings['relationship_type_list']['FS'] = 'Od kraja do početka';
$app_list_strings['relationship_type_list']['SS'] = 'Od početka do kraja';
$app_list_strings['duration_unit_dom']['Days'] = 'Days';
$app_list_strings['duration_unit_dom']['Hours'] = 'Hours';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Prikaži Gantt tabelu';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Pregled detalja';
$app_strings['LBL_CREATE_PROJECT'] = 'Kreiraj projekat';

//gmaps
$app_strings['LBL_MAP'] = 'Mapa';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Geo. dužina';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Geo. širina';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Geokod status';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Address';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Mape';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Mape - Markeri';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Mape - Područja';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Mape - Sačuvane adrese';

$app_list_strings['moduleList']['jjwp_Partners'] = 'JJWP Partners';

$app_list_strings['map_unit_type_list']['mi'] = 'Milje';
$app_list_strings['map_unit_type_list']['km'] = 'Kilometri';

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

$app_list_strings['marker_image_list']['accident'] = 'Nezgoda';
$app_list_strings['marker_image_list']['administration'] = 'Administration';
$app_list_strings['marker_image_list']['agriculture'] = 'Poljoprivreda';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Mali avion';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Avioturizam';
$app_list_strings['marker_image_list']['airport'] = 'Aerodrom';
$app_list_strings['marker_image_list']['amphitheater'] = 'Amfiteatar';
$app_list_strings['marker_image_list']['apartment'] = 'Stan';
$app_list_strings['marker_image_list']['aquarium'] = 'Akvarijum';
$app_list_strings['marker_image_list']['arch'] = 'Luk';
$app_list_strings['marker_image_list']['atm'] = 'Bankomat';
$app_list_strings['marker_image_list']['audio'] = 'Audio';
$app_list_strings['marker_image_list']['bank'] = 'Banka';
$app_list_strings['marker_image_list']['bank_euro'] = 'Banka evro';
$app_list_strings['marker_image_list']['bank_pound'] = 'Banka funta';
$app_list_strings['marker_image_list']['bar'] = 'Bar';
$app_list_strings['marker_image_list']['beach'] = 'Plaža';
$app_list_strings['marker_image_list']['beautiful'] = 'Lepo';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Parkiralište za bicikle';
$app_list_strings['marker_image_list']['big_city'] = 'Velegrad';
$app_list_strings['marker_image_list']['bridge'] = 'Most';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Moderni most';
$app_list_strings['marker_image_list']['bus'] = 'Autobus';
$app_list_strings['marker_image_list']['cable_car'] = 'Žičara';
$app_list_strings['marker_image_list']['car'] = 'Automobil';
$app_list_strings['marker_image_list']['car_rental'] = 'Iznajmljivanje automobila';
$app_list_strings['marker_image_list']['carrepair'] = 'Popravka automobila';
$app_list_strings['marker_image_list']['castle'] = 'Dvorac';
$app_list_strings['marker_image_list']['cathedral'] = 'Katedrala';
$app_list_strings['marker_image_list']['chapel'] = 'Kapela';
$app_list_strings['marker_image_list']['church'] = 'Crkva';
$app_list_strings['marker_image_list']['city_square'] = 'Gradski trg';
$app_list_strings['marker_image_list']['cluster'] = 'Skup';
$app_list_strings['marker_image_list']['cluster_2'] = 'Skup 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Skup 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Skup 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Skup 5';
$app_list_strings['marker_image_list']['coffee'] = 'Kafa';
$app_list_strings['marker_image_list']['community_centre'] = 'Centar zajednice';
$app_list_strings['marker_image_list']['company'] = 'Kompanija';
$app_list_strings['marker_image_list']['conference'] = 'Conference';
$app_list_strings['marker_image_list']['construction'] = 'Construction';
$app_list_strings['marker_image_list']['convenience'] = 'Pogodnost';
$app_list_strings['marker_image_list']['court'] = 'Sud';
$app_list_strings['marker_image_list']['cruise'] = 'Krstarenje';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Menjačnica';
$app_list_strings['marker_image_list']['customs'] = 'Carina';
$app_list_strings['marker_image_list']['cycling'] = 'Bicikliranje';
$app_list_strings['marker_image_list']['dam'] = 'Brana';
$app_list_strings['marker_image_list']['dentist'] = 'Zubar';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Prodavnica';
$app_list_strings['marker_image_list']['disability'] = 'Invalidnost';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Prakiralište za invalide';
$app_list_strings['marker_image_list']['doctor'] = 'Doktor';
$app_list_strings['marker_image_list']['dog_leash'] = 'Povodac za pse';
$app_list_strings['marker_image_list']['down'] = 'Dole';
$app_list_strings['marker_image_list']['down_left'] = 'Dole levo';
$app_list_strings['marker_image_list']['down_right'] = 'Dole desno';
$app_list_strings['marker_image_list']['down_then_left'] = 'Dole pa levo';
$app_list_strings['marker_image_list']['down_then_right'] = 'Dole pa desno';
$app_list_strings['marker_image_list']['drugs'] = 'Lekovi';
$app_list_strings['marker_image_list']['elevator'] = 'Lift';
$app_list_strings['marker_image_list']['embassy'] = 'Ambasada';
$app_list_strings['marker_image_list']['expert'] = 'Stučnjak';
$app_list_strings['marker_image_list']['factory'] = 'Fabrika';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Padajuće kamenje';
$app_list_strings['marker_image_list']['fast_food'] = 'Brza hrana';
$app_list_strings['marker_image_list']['festival'] = 'Festival';
$app_list_strings['marker_image_list']['fjord'] = 'Fjord';
$app_list_strings['marker_image_list']['forest'] = 'Šuma';
$app_list_strings['marker_image_list']['fountain'] = 'Fontana';
$app_list_strings['marker_image_list']['friday'] = 'Friday';
$app_list_strings['marker_image_list']['garden'] = 'Vrt';
$app_list_strings['marker_image_list']['gas_station'] = 'Benzinska stanica';
$app_list_strings['marker_image_list']['geyser'] = 'Gejzir';
$app_list_strings['marker_image_list']['gifts'] = 'Pokloni';
$app_list_strings['marker_image_list']['gourmet'] = 'Gurman';
$app_list_strings['marker_image_list']['grocery'] = 'Namirnice';
$app_list_strings['marker_image_list']['hairsalon'] = 'Frizerski salon';
$app_list_strings['marker_image_list']['helicopter'] = 'Helikopter';
$app_list_strings['marker_image_list']['highway'] = 'Autoput';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Istorijska četvrt';
$app_list_strings['marker_image_list']['home'] = 'Home';
$app_list_strings['marker_image_list']['hospital'] = 'Bolnica';
$app_list_strings['marker_image_list']['hostel'] = 'Hostel';
$app_list_strings['marker_image_list']['hotel'] = 'Hotel';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Hotel 1 zvezdica';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Hotel 2 zvezdice';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Hote 3 zvezdice';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Hotel 4 zvezdice';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Hote 5 zvezdica';
$app_list_strings['marker_image_list']['info'] = 'Info';
$app_list_strings['marker_image_list']['justice'] = 'Pravo';
$app_list_strings['marker_image_list']['lake'] = 'Jezero';
$app_list_strings['marker_image_list']['laundromat'] = 'Praonica odeće';
$app_list_strings['marker_image_list']['left'] = 'Levo';
$app_list_strings['marker_image_list']['left_then_down'] = 'Levo pa dole';
$app_list_strings['marker_image_list']['left_then_up'] = 'Levo pa gore';
$app_list_strings['marker_image_list']['library'] = 'Library';
$app_list_strings['marker_image_list']['lighthouse'] = 'Svetionik';
$app_list_strings['marker_image_list']['liquor'] = 'Žestoka pića';
$app_list_strings['marker_image_list']['lock'] = 'Brava';
$app_list_strings['marker_image_list']['main_road'] = 'Glavni put';
$app_list_strings['marker_image_list']['massage'] = 'Masaža';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Toranj za mobitele';
$app_list_strings['marker_image_list']['modern_tower'] = 'Moderni toranj';
$app_list_strings['marker_image_list']['monastery'] = 'Manastir';
$app_list_strings['marker_image_list']['monday'] = 'Monday';
$app_list_strings['marker_image_list']['monument'] = 'Spomenik';
$app_list_strings['marker_image_list']['mosque'] = 'Džamija';
$app_list_strings['marker_image_list']['motorcycle'] = 'Motocikl';
$app_list_strings['marker_image_list']['museum'] = 'Muzej';
$app_list_strings['marker_image_list']['music_live'] = 'Živa muzika';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Crpilište nafte';
$app_list_strings['marker_image_list']['pagoda'] = 'Nadstrešnica';
$app_list_strings['marker_image_list']['palace'] = 'Palata';
$app_list_strings['marker_image_list']['panoramic'] = 'Panoramski';
$app_list_strings['marker_image_list']['park'] = 'Park';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Parkiraj i vozi';
$app_list_strings['marker_image_list']['parking'] = 'Parking';
$app_list_strings['marker_image_list']['photo'] = 'Photo';
$app_list_strings['marker_image_list']['picnic'] = 'Piknik';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Nije posećeno';
$app_list_strings['marker_image_list']['places_visited'] = 'Posećeno';
$app_list_strings['marker_image_list']['playground'] = 'Igralište';
$app_list_strings['marker_image_list']['police'] = 'Policija';
$app_list_strings['marker_image_list']['port'] = 'Port';
$app_list_strings['marker_image_list']['postal'] = 'Pošta';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Dalekovod';
$app_list_strings['marker_image_list']['power_plant'] = 'Elektrana';
$app_list_strings['marker_image_list']['power_substation'] = 'Trafostanica';
$app_list_strings['marker_image_list']['public_art'] = 'Javna umetnost';
$app_list_strings['marker_image_list']['rain'] = 'Kiša';
$app_list_strings['marker_image_list']['real_estate'] = 'Nekretnina';
$app_list_strings['marker_image_list']['regroup'] = 'Regrupisanje';
$app_list_strings['marker_image_list']['resort'] = 'Rizort';
$app_list_strings['marker_image_list']['restaurant'] = 'Restoran';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Afrički restoran';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Roštilj restoran';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Bife';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Kineski restoran';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Riblji restoran';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Riblji čips restoran';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Gurmanski restoran';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Grčki restoran';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Indijski restoran';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Italijanski restoran';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Japanski restoran';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Kebab restoran';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Korejski restoran';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Mediteranski restoran';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Meksički restoran';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Romantični restoran';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Tajlandski restoran';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Turski restoran';
$app_list_strings['marker_image_list']['right'] = 'Desno';
$app_list_strings['marker_image_list']['right_then_down'] = 'Desno pa dole';
$app_list_strings['marker_image_list']['right_then_up'] = 'Desno pa gore';
$app_list_strings['marker_image_list']['saturday'] = 'Saturday';
$app_list_strings['marker_image_list']['school'] = 'Škola';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Trgovački centar';
$app_list_strings['marker_image_list']['shore'] = 'Obala';
$app_list_strings['marker_image_list']['sight'] = 'Vidik';
$app_list_strings['marker_image_list']['small_city'] = 'Mali grad';
$app_list_strings['marker_image_list']['snow'] = 'Sneg';
$app_list_strings['marker_image_list']['spaceport'] = 'Svemirska luka';
$app_list_strings['marker_image_list']['speed_100'] = 'Brzina 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Brzina 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Brzina 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Brzina 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Brzina 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Brzina 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Brzina 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Brzina 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Brzina 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Brzina 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Brzina 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Brzina 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Ležeći policajac';
$app_list_strings['marker_image_list']['stadium'] = 'Stadion';
$app_list_strings['marker_image_list']['statue'] = 'Kip';
$app_list_strings['marker_image_list']['steam_train'] = 'Parni voz';
$app_list_strings['marker_image_list']['stop'] = 'Stop';
$app_list_strings['marker_image_list']['stoplight'] = 'Stop svetlo';
$app_list_strings['marker_image_list']['subway'] = 'Metro';
$app_list_strings['marker_image_list']['sun'] = 'Sun';
$app_list_strings['marker_image_list']['sunday'] = 'Sunday';
$app_list_strings['marker_image_list']['supermarket'] = 'Supermarket';
$app_list_strings['marker_image_list']['synagogue'] = 'Sinagoga';
$app_list_strings['marker_image_list']['tapas'] = 'Tapas';
$app_list_strings['marker_image_list']['taxi'] = 'Taksi';
$app_list_strings['marker_image_list']['taxiway'] = 'Put za taksi';
$app_list_strings['marker_image_list']['teahouse'] = 'Čajdžinica';
$app_list_strings['marker_image_list']['telephone'] = 'Telefon';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Hinduistički hram';
$app_list_strings['marker_image_list']['terrace'] = 'Terasa';
$app_list_strings['marker_image_list']['text'] = 'Tekst';
$app_list_strings['marker_image_list']['theater'] = 'Pozorište';
$app_list_strings['marker_image_list']['theme_park'] = 'Lunapark';
$app_list_strings['marker_image_list']['thursday'] = 'Thursday';
$app_list_strings['marker_image_list']['toilets'] = 'WC';
$app_list_strings['marker_image_list']['toll_station'] = 'Naplatna stanica';
$app_list_strings['marker_image_list']['tower'] = 'Toranj';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Saobraćajna kamera';
$app_list_strings['marker_image_list']['train'] = 'Voz';
$app_list_strings['marker_image_list']['tram'] = 'Tramvaj';
$app_list_strings['marker_image_list']['truck'] = 'Kamion';
$app_list_strings['marker_image_list']['tuesday'] = 'Tuesday';
$app_list_strings['marker_image_list']['tunnel'] = 'Tunel';
$app_list_strings['marker_image_list']['turn_left'] = 'Skrenite levo';
$app_list_strings['marker_image_list']['turn_right'] = 'Skrenite desno';
$app_list_strings['marker_image_list']['university'] = 'Univerzitet';
$app_list_strings['marker_image_list']['up'] = 'Gore';
$app_list_strings['marker_image_list']['up_left'] = 'Gore levo';
$app_list_strings['marker_image_list']['up_right'] = 'Gore desno';
$app_list_strings['marker_image_list']['up_then_left'] = 'Gore pa levo';
$app_list_strings['marker_image_list']['up_then_right'] = 'Gore pa desno';
$app_list_strings['marker_image_list']['vespa'] = 'Vespa';
$app_list_strings['marker_image_list']['video'] = 'Video';
$app_list_strings['marker_image_list']['villa'] = 'Vila';
$app_list_strings['marker_image_list']['water'] = 'Voda';
$app_list_strings['marker_image_list']['waterfall'] = 'Vodopad';
$app_list_strings['marker_image_list']['watermill'] = 'Mlin';
$app_list_strings['marker_image_list']['waterpark'] = 'Vodeni park';
$app_list_strings['marker_image_list']['watertower'] = 'Vodeni toranj';
$app_list_strings['marker_image_list']['wednesday'] = 'Wednesday';
$app_list_strings['marker_image_list']['wifi'] = 'Bežični internet';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Turbina za veetar';
$app_list_strings['marker_image_list']['windmill'] = 'Vetrenjača';
$app_list_strings['marker_image_list']['winery'] = 'Vinarija';
$app_list_strings['marker_image_list']['work_office'] = 'Kancelarija';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Svetska kulturna baština';
$app_list_strings['marker_image_list']['zoo'] = 'Zoološki vrt';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Izvan kancelarije';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'Na sastanku';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Ponovo zakaži';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Molim unesite podatke o ponovnom zakazivanju';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Datum';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Razlog:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Molim odaberite važeći datum';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Molim odaberite razlog';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Reschedule';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Istorija pokušaja pozivanja';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Pokušaji poziva';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Security Suite Management';
$app_strings['LBL_SECURITYGROUP'] = 'Sigurnosna grupa';
$app_strings['LBL_ROLE'] = 'Uloga';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Odlazni email nalozi';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'External OAuth Connection';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'External OAuth Provider';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Detalji društvenih kanala';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Filter';

$app_strings['LBL_COLLECTION_TYPE'] = 'Type';

$app_strings['LBL_ADD_TAB'] = 'Dodaj tab';
$app_strings['LBL_EDIT_TAB'] = 'Izmeni kartice';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SUITECRM DASHBOARD';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Ime Table:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Broj kolona:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Da li želite da obrišete';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'tablu?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Dodaj stranu Table';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Izbrišite trenutnu stranu Table';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Preimenuj stranu Tablee';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ACTIONS';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Tasks',
    'Meetings' => 'Meetings',
    'Calls' => 'Calls',
    'Notes' => 'Notes',
    'Emails' => 'Emails'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Editor šablona delova';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "Izašli ste sa polja koje ste menjali bez čuvanja izmena. Pritisnite OK ako želite da izbrište promene ili otkaži ako želite da nastavite izmene polja";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "Desila se greška pri učitavanju polja. Vaša sesija je istekla. Molimo vas da se ponovo prijavite";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Business Hours';
$app_list_strings['business_hours_list']['0'] = '00:00';
$app_list_strings['business_hours_list']['1'] = '01:00';
$app_list_strings['business_hours_list']['2'] = '02:00';
$app_list_strings['business_hours_list']['3'] = '03:00';
$app_list_strings['business_hours_list']['4'] = '04:00';
$app_list_strings['business_hours_list']['5'] = '05:00';
$app_list_strings['business_hours_list']['6'] = '06:00';
$app_list_strings['business_hours_list']['7'] = '07:00';
$app_list_strings['business_hours_list']['8'] = '08:00';
$app_list_strings['business_hours_list']['9'] = '09:00';
$app_list_strings['business_hours_list']['10'] = '10:00';
$app_list_strings['business_hours_list']['11'] = '11:00';
$app_list_strings['business_hours_list']['12'] = '12:00';
$app_list_strings['business_hours_list']['13'] = '13:00';
$app_list_strings['business_hours_list']['14'] = '14:00';
$app_list_strings['business_hours_list']['15'] = '15:00';
$app_list_strings['business_hours_list']['16'] = '16:00';
$app_list_strings['business_hours_list']['17'] = '17:00';
$app_list_strings['business_hours_list']['18'] = '18:00';
$app_list_strings['business_hours_list']['19'] = '19:00';
$app_list_strings['business_hours_list']['20'] = '20:00';
$app_list_strings['business_hours_list']['21'] = '21:00';
$app_list_strings['business_hours_list']['22'] = '22:00';
$app_list_strings['business_hours_list']['23'] = '23:00';
$app_list_strings['day_list']['Monday'] = 'Monday';
$app_list_strings['day_list']['Tuesday'] = 'Tuesday';
$app_list_strings['day_list']['Wednesday'] = 'Wednesday';
$app_list_strings['day_list']['Thursday'] = 'Thursday';
$app_list_strings['day_list']['Friday'] = 'Friday';
$app_list_strings['day_list']['Saturday'] = 'Saturday';
$app_list_strings['day_list']['Sunday'] = 'Sunday';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Pismo';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Pravni format';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Uspravno';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Vodoravno';


$app_list_strings['moduleList']['SurveyResponses'] = 'Anketni odgovori';
$app_list_strings['moduleList']['Surveys'] = 'Ankete';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Anketna pitanja i odgovori';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Anketna pitanja';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Opcije anketnih pitanja';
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

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Potvrda saglasnosti u toku, e-mail nije poslat';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Confirm opt in email sending failed';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Potvrda saglasnosti u toku, e-mail poslat';
$app_strings['LBL_OPT_IN'] = 'Saglasan/a';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Confirmed Opted in';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Opted Out';
$app_strings['LBL_OPT_IN_INVALID'] = 'Invalid';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Disabled',
    'opt-in' => 'Saglasan/a',
    'confirmed-opt-in' => 'Potvrđena saglasnost'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Not Opt In',
    'opt-in' => 'Saglasan/a',
    'confirmed-opt-in' => 'Potvrđena saglasnost'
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
    'minute' => 'minuta',
    'hour' => ' sati',
    'day' => 'days',
    'week' => 'nedelje',
    'month' => 'meseci',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Search (new)',
    'UnifiedSearch' => 'Global Unified Search (legacy)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Personal',
    'shared' => 'Zajednički',
    'group' => 'Group',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'Konektovan',
    'failed' => 'Failed',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'In Progress',
    'success' => 'Success',
    'warning' => 'Upozorenje',
    'error' => 'Greška:',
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
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Proverite unos u sva obavezna polja';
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
$app_strings['LBL_CLICK_HERE'] = 'Klikni ovde';
$app_strings['LBL_TO_CONTINUE'] = ' to continue.';
$app_strings['LBL_OPT_OUT'] = 'Nesaglasan/a';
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
$app_strings['LBL_NO_DATA'] = 'Nema podataka';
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

$app_strings['LBL_KEY'] = 'Taster';
$app_strings['LBL_VALUE'] = 'Value';
$app_strings['LBL_OPTIONAL'] = 'Optional';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Optional. Set to use a specific connection string';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Outbound Account';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Inbound Account';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'System Account';
$app_strings['LBL_FROM_SYSTEM'] = 'Send From System';
$app_strings['LBL_SIGNATURE'] = 'Potpis';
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
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Prikači dokumente';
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

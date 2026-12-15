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
    'language_pack_name' => ' Magyar (Hungarian) - hu_HU',
    'moduleList' => array(
        'Home' => 'Főoldal',
        'ResourceCalendar' => 'Erőforrásnaptár',
        'Contacts' => 'Kapcsolattartók',
        'Accounts' => 'Ügyfelek',
        'Alerts' => 'Riasztások',
        'Opportunities' => 'Lehetőségek',
        'Cases' => 'Üzenet központ',
        'Notes' => 'Jegyzetek',
        'Calls' => 'Hívások',
        'TemplateSectionLine' => 'Sablon szekcióelválasztó vonal',
        'Calls_Reschedule' => 'Hívások átütemezése',
        'Emails' => 'Email',
        'EAPM' => 'EAPM',
        'Meetings' => 'Találkozók',
        'Tasks' => 'Feladatok',
        'Calendar' => 'Naptár',
        'Leads' => 'Vezetők',
        'Currencies' => 'Pénznemek',
        'Activities' => 'Activities',
        'Bugs' => 'Hibajegyek',
        'Feeds' => 'RSS',
        'iFrames' => 'Portál',
        'TimePeriods' => 'Időszakok',
        'ContractTypes' => 'Szerződés típusok',
        'Schedulers' => 'Ütemező',
        'Project' => 'Projects',
        'ProjectTask' => 'Projektfeladatok',
        'Campaigns' => 'Kampányok',
        'CampaignLog' => 'Kampánynapló',
        'Documents' => 'Documents',
        'DocumentRevisions' => 'Dokumentum felülvizsgálata',
        'Connectors' => 'Csatlakozók',
        'Roles' => 'Szerepkörök',
        'Notifications' => 'Értesítések',
        'Sync' => 'Szinkronizálás',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'Felhasználók',
        'Employees' => 'Alkalmazottak',
        'Administration' => 'Administration',
        'ACLRoles' => 'Szerepkörök',
        'InboundEmail' => 'Beérkező email accountok',
        'Releases' => 'Kiadások',
        'Prospects' => 'Célok',
        'Queues' => 'Várólisták',
        'EmailMarketing' => 'Email marketing',
        'EmailTemplates' => 'Email sablonok',
        'ProspectLists' => 'Célok - Listák',
        'SavedSearch' => 'Mentett keresések',
        'UpgradeWizard' => 'Verziófrissítő varázsló',
        'Trackers' => 'Követők',
        'TrackerSessions' => 'Követő munkamenetek',
        'TrackerQueries' => 'Követő lekérdezések',
        'FAQ' => 'FAQ',
        'Newsletters' => 'Hírlevelek',
        'SugarFeed' => 'CRM hírek',
        'SugarFavorites' => 'Kedvencek',

        'OAuthKeys' => 'Oauth kulcsok',
        'OAuthTokens' => 'OAuth tokenek',
        'OAuth2Clients' => 'OAuth kliensek',
        'OAuth2Tokens' => 'OAuth Tokens',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Home',
        'Dashboard' => 'Műszerfal',
        'Contacts' => 'Kapcsolattartó',
        'Accounts' => 'Ügyfél',
        'Opportunities' => 'Lehetőség',
        'Cases' => 'Üzenet',
        'Notes' => 'Feljegyzés',
        'Calls' => 'Hívás',
        'Emails' => 'Email',
        'EmailTemplates' => 'Email sablom',
        'Meetings' => 'Találkozó',
        'Tasks' => 'Feladat',
        'Calendar' => 'Calendar',
        'Leads' => 'Érdeklődő',
        'Activities' => 'Tevékenység',
        'History' => 'Előzmények',
        'Bugs' => 'Hibajegy',
        'KBDocuments' => 'Tudásbázis',
        'Feeds' => 'RSS',
        'iFrames' => 'My Sites',
        'TimePeriods' => 'Időszak',
        'Project' => 'Projekt',
        'ProjectTask' => 'Projektfeladat',
        'Prospects' => 'Cél',
        'Campaigns' => 'Kampány',
        'Documents' => 'Document',
        'Sync' => 'Sync',
        'Users' => 'Felhasználó',
        'SugarFavorites' => 'SuiteCRM Favorites',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Igen',
        '2' => 'Nem',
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
        'Apparel' => 'Ruházat/konfekcióipar',
        'Banking' => 'Bank',
        'Biotechnology' => 'Biotechnológia',
        'Chemicals' => 'Vegyipar',
        'Communications' => 'Kommunikáció',
        'Construction' => 'Építőipar',
        'Consulting' => 'Tanácsadás',
        'Education' => 'Oktatás',
        'Electronics' => 'Elektronika',
        'Energy' => 'Energia szektor',
        'Engineering' => 'Mérnöki tevékenység',
        'Entertainment' => 'Szórakoztatóipar',
        'Environmental' => 'Környezetvédelem',
        'Finance' => 'Pénzügy',
        'Government' => 'Államigazgatás',
        'Healthcare' => 'Egészségügy',
        'Hospitality' => 'Vendéglátás',
        'Insurance' => 'Biztosítás',
        'Machinery' => 'Gépipar',
        'Manufacturing' => 'Gyártás',
        'Media' => 'Média',
        'Not For Profit' => 'Non-profit',
        'Recreation' => 'Szabadidő',
        'Retail' => 'Kiskereskedelem',
        'Shipping' => 'Csomagküldés',
        'Technology' => 'Technológia',
        'Telecommunications' => 'Távközlés',
        'Transportation' => 'Közlekedés',
        'Utilities' => 'Közművek',
        'Other' => 'Other',
    ),
    'lead_source_default_key' => 'Önálló megkeresés',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Hideg hívás',
        'Existing Customer' => 'Meglévő ügyfél',
        'Self Generated' => 'Self Generated',
        'Employee' => 'Alkalmazott',
        'Partner' => 'Partner',
        'Public Relations' => 'PR',
        'Direct Mail' => 'Levélreklám',
        'Conference' => 'Konferencia',
        'Trade Show' => 'Kiállítás',
        'Web Site' => 'Weboldal',
        'Word of mouth' => 'Személyes ajánlás',
        'Email' => 'Email',
        'Campaign' => 'Kampány',
        'Other' => 'Other',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Existing Business',
        'New Business' => 'New Business',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Bevétel',
        'Investment' => 'Befektetés',
        'Expected_Revenue' => 'Várható bevétel',
        'Budget' => 'Költségvetés',

    ),
    'subpanel_pagination_type' => [
        'pagination' => 'Tördelés',
        'load-more' => 'Olvass be többet'
    ],
    'listview_pagination_type' => [
        'pagination' => 'Tördelés',
        'load-more' => 'Továbbiak betöltése'
    ],
    'record_modal_pagination_type' => [
        'pagination' => 'Tördelés',
        'load-more' => 'Olvass be többet'
    ],
    //Note:  do not translate opportunity_relationship_type_default_key
//       it is the key for the default opportunity_relationship_type_dom value
    'opportunity_relationship_type_default_key' => 'Primary Decision Maker',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Primary Decision Maker',
        'Business Decision Maker' => 'Üzleti döntéshozó',
        'Business Evaluator' => 'Üzleti elemző',
        'Technical Decision Maker' => 'Technikai döntéshozó',
        'Technical Evaluator' => 'Technikai elemző',
        'Executive Sponsor' => 'Felelős vezető',
        'Influencer' => 'Befolyásoló',
        'Other' => 'Other',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primary Contact',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Primary Contact',
        'Alternate Contact' => 'Másodlagos kapcsolattartó',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'Nettó 15 nap',
        'Net 30' => 'Nettó 30 nap',
    ),
    'sales_stage_default_key' => 'Prospecting',
    'sales_stage_dom' => array(
        'Prospecting' => 'Prospecting',
        'Qualification' => 'Minősítés',
        'Needs Analysis' => 'Elemzést igényel',
        'Value Proposition' => 'Termékpozícionálás',
        'Id. Decision Makers' => 'Döntéshozók meghatározása',
        'Perception Analysis' => 'Hatáselemzés',
        'Proposal/Price Quote' => 'Árajánlat',
        'Negotiation/Review' => 'Tárgyalás/felülvizsgálat',
        'Closed Won' => 'Lezárt, megnyert',
        'Closed Lost' => 'Lezárt, elvesztett',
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
        'Mr.' => 'Úr',
        'Ms.' => 'Kisasszony',
        'Mrs.' => 'Asszony',
        'Miss' => 'Úrhölgy',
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
        60 => '1 perccel előtte',
        300 => '5 perccel előtte',
        600 => '10 perccel előtte',
        900 => '15 perccel előtte',
        1800 => '30 perccel előtte',
        3600 => '1 órával előtte',
        7200 => '2 órával előtte',
        10800 => '3 órával előtte',
        18000 => '5 órával előtte',
        86400 => '1 nappal előtte',
    ),

    // snooze for alerts
    'snooze_alert_timer' => array(
        60 => 'Szüneteltetés 1 percre',
        300 => 'Szüneteltetés 5 percre',
        600 => 'Szüneteltetés 10 percre',
        900 => 'Szüneteltetés 15 percre',
        1800 => 'Szüneteltetés 30 percre',
        3600 => 'Szüneteltetés 1 órára',
        7200 => 'Szüneteltetés 2 órára',
        10800 => 'Szüneteltetés 3 órára',
        18000 => 'Szüneteltetés 5 órára',
        86400 => 'Szüneteltetés 1 napra',
    ),

    'snooze_alert_timer_simple' => array(
        60 => '1 perc',
        300 => '5 perc',
        600 => '10 perc',
        900 => '15 perc',
        1800 => '30 perc',
        3600 => '1 hour',
        7200 => '2 hours',
        10800 => '3 hours',
        18000 => '5 óra',
        86400 => '1 day',
    ),

    'task_priority_default' => 'Medium',
    'task_priority_dom' => array(
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'task_status_default' => 'Nincs elkezdve',
    'task_status_dom' => array(
        'Not Started' => 'Not Started',
        'In Progress' => 'Folyamatban',
        'Completed' => 'Befejezve',
        'Pending Input' => 'Pending Input',
        'Deferred' => 'Elhalasztva',
    ),
    'meeting_status_default' => 'Tervezett',
    'meeting_status_dom' => array(
        'Planned' => 'Planned',
        'Held' => 'Megtartott',
        'Not Held' => 'Elmaradt',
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
        'Inbound' => 'Bejövő',
        'Outbound' => 'Outbound',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'New',
        'Assigned' => 'Assigned',
        'In Process' => 'Folyamatban',
        'Converted' => 'Konvertált',
        'Recycled' => 'Megújított',
        'Dead' => 'Halott',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'High',
        'P2' => 'Medium',
        'P3' => 'Low',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Normál Felhasználó',
        'Administrator' => 'Adminisztrátor',
    ),
    'user_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Inaktív',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'Email kód',
    ),
    'employee_status_dom' => array(
        'Active' => 'Active',
        'Terminated' => 'Elbocsátott',
        'Leave of Absence' => 'Rendkívüli szabadságon',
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
        '0' => 'semmi',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Vázlat',
        'In Review' => 'Felülvizsgálat alatt',
        'Underway' => 'Folyamatban',
        'On_Hold' => 'Várakozik',
        'Completed' => 'Completed',
    ),
    'project_status_default' => 'Vázlat',

    'project_duration_units_dom' => array(
        'Days' => 'Napok',
        'Hours' => 'Órák',
    ),

    'activity_status_type_dom' => array(
        '' => '--Semmi--',
        'active' => 'Active',
        'inactive' => 'Inactive',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Ügyfelek',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Ügyfél',
        'Opportunities' => 'Opportunity',
        'Cases' => 'Eset',
        'Leads' => 'Lead',
        'Contacts' => 'Kapcsolattartó', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Bug',
        'Project' => 'Project',

        'Prospects' => 'Target',
        'ProjectTask' => 'Project Task',

        'Tasks' => 'Task',

        'AOS_Contracts' => 'Szerződés',
        'AOS_Invoices' => 'Számla',
        'AOS_Quotes' => 'Árajánlat',
        'AOS_Products' => 'Product',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Ügyfél',
        'Contacts' => 'Kapcsolattartó',
        'Opportunities' => 'Opportunity',
        'Campaigns' => 'Kampány',
        'Tasks' => 'Task',
        'Emails' => 'Email',

        'Bugs' => 'Bug',
        'Project' => 'Project',
        'ProjectTask' => 'Project Task',
        'Prospects' => 'Target',
        'Cases' => 'Eset',
        'Leads' => 'Lead',

        'Meetings' => 'Meeting',
        'Calls' => 'Call',

        'AOS_Contracts' => 'Contract',
        'AOS_Invoices' => 'Invoice',
        'AOS_Quotes' => 'Quote',
        'AOS_Products' => 'Product',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Ügyfél',
        'Contacts' => 'Kapcsolattartó',
        'Tasks' => 'Task',
        'Opportunities' => 'Opportunity',

        'Bugs' => 'Bug',
        'Cases' => 'Eset',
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
        'AOS_Quotes' => 'Ajánlatok',
        'AOS_Invoices' => 'Számlák',
        'AOS_Contracts' => 'Szerződések',
    ),
    'issue_priority_default_key' => 'Medium',
    'issue_priority_dom' => array(
        'Urgent' => 'Sürgős',
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Accepted',
        'Duplicate' => 'Duplicate',
        'Closed' => 'Lezárt',
        'Out of Date' => 'Out of Date',
        'Invalid' => 'Invalid',
    ),

    'issue_status_default_key' => 'New',
    'issue_status_dom' => array(
        'New' => 'New',
        'Assigned' => 'Assigned',
        'Closed' => 'Lezárt',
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
        'Fixed' => 'Javított',
        'Out of Date' => 'Out of Date',
        'Invalid' => 'Invalid',
        'Later' => 'Később',
    ),
    'bug_status_default_key' => 'New',
    'bug_status_dom' => array(
        'New' => 'New',
        'Assigned' => 'Assigned',
        'Closed' => 'Lezárt',
        'Pending' => 'Pending',
        'Rejected' => 'Rejected',
    ),
    'bug_type_default_key' => 'Bug',
    'bug_type_dom' => array(
        'Defect' => 'Hiba',
        'Feature' => 'Szolgáltatás',
    ),
    'case_type_dom' => array(
        'Administration' => 'Administration',
        'Product' => 'Product',
        'User' => 'Felhasználó',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Belső',
        'Forum' => 'Fórum',
        'Web' => 'Internet',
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
        'Accounts' => 'Ügyfelek',
        'Activities' => 'Activities',
        'Bugs' => 'Bugs',
        'Calendar' => 'Calendar',
        'Calls' => 'Calls',
        'Campaigns' => 'Campaigns',
        'Cases' => 'Esetek',
        'Contacts' => 'Kapcsolattartók',
        'Currencies' => 'Currencies',
        'Dashboard' => 'Dashboard',
        'Documents' => 'Documents',
        'Emails' => 'Emails',
        'Feeds' => 'Hírek',
        'Forecasts' => 'Előrejelzések',
        'Help' => 'Súgó',
        'Home' => 'Home',
        'Leads' => 'Vezetők',
        'Meetings' => 'Meetings',
        'Notes' => 'Notes',
        'Opportunities' => 'Opportunities',
        'Outlook Plugin' => 'Outlook bővítmény',
        'Projects' => 'Projects',
        'Quotes' => 'Quotes',
        'Releases' => 'Releases',
        'RSS' => 'RSS',
        'Studio' => 'Stúdió',
        'Upgrade' => 'Frissítés',
        'Users' => 'Users',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Tervezés',
        'Active' => 'Active',
        'Inactive' => 'Inactive',
        'Complete' => 'Kész',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Teleshop',
        'Mail' => 'Mail',
        'Email' => 'Email',
        'Print' => 'Nyomtatás',
        'Web' => 'Web',
        'Radio' => 'Rádiógomb',
        'Television' => 'Televízió',
        'NewsLetter' => 'Hírlevél',
        'Survey' => 'Kérdőív',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Heti',
        'Monthly' => 'Havi',
        'Quarterly' => 'Negyedéves',
        'Annually' => 'Éves',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'Január',
        '2' => 'Február',
        '3' => 'Március',
        '4' => 'Április',
        '5' => 'Május',
        '6' => 'Június',
        '7' => 'Július',
        '8' => 'Augusztus',
        '9' => 'Szeptember',
        '10' => 'Október',
        '11' => 'November',
        '12' => 'December',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'jan',
        '2' => 'febr',
        '3' => 'márc',
        '4' => 'ápr',
        '5' => 'May',
        '6' => 'jún',
        '7' => 'júl',
        '8' => 'aug',
        '9' => 'szept',
        '10' => 'okt',
        '11' => 'nov',
        '12' => 'dec',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'vasárnap',
        '2' => 'hétfő',
        '3' => 'kedd',
        '4' => 'szerda',
        '5' => 'csütörtök',
        '6' => 'péntek',
        '7' => 'szombat',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'v',
        '2' => 'h',
        '3' => 'k',
        '4' => 'sze',
        '5' => 'cs',
        '6' => 'p',
        '7' => 'szo',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'de',
        'pm' => 'du',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'de.',
        'PM' => 'du.',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Személyes',
        'group' => 'Csoport',
        'bounce' => 'Visszapattanó',
    ],

    'dom_inbound_email_auth_types' => [
        'basic' => 'Alap azonosítás',
        'oauth' => 'OAuth',
    ],

    'dom_outbound_email_auth_types' => [
        'no_auth' => 'No Auth',
        'basic' => 'Alap azonosítás',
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
        'system' => 'Rendszer',
        'system-override' => 'Rendszer felülbírálása',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Active',
        'Inactive' => 'Inactive',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Többszavas keresés',
      'single' => 'Egyszavas keresés',
    ],

    'dom_email_types' => array(
        'out' => 'Küldött',
        'archived' => 'Archiválva',
        'draft' => 'Vázlat',
        'inbound' => 'Inbound',
        'campaign' => 'Kampány',
    ),
    'dom_email_status' => array(
        'archived' => 'Archived',
        'closed' => 'Lezárt',
        'draft' => 'Piszkozat',
        'read' => 'Olvasott',
        'replied' => 'Megválaszolva',
        'sent' => 'Sent',
        'send_error' => 'Hiba küldés',
        'unread' => 'Olvasatlan',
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
        'createcase' => 'Eset létrehozása',
        'bounce' => 'Visszapattanó emailek kezelése',
    ),
    'dom_email_distribution' => array(
        '' => '--None--',
        'direct' => 'Közvetlen hozzárendelés',
        'roundRobin' => 'Egyenletes',
        'leastBusy' => 'Legkevésbé foglalt',
    ),
    'dom_email_errors' => array(
        1 => 'Csak egy felhasználót válasszon közvetlen hozzárendelt elemeknél.',
        2 => 'Csak bejelölt elemeket jelölhet ki, amikor közvetlenül kijelöli az elemeket.',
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
        'sugar' => 'CRM Email ügyfél',
        'mailto' => 'Külső levelező kliens',
    ),

    'dom_editor_type' => array(
        'none' => 'Direct HTML',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Alapértelmezett email formátum',
        'html' => 'HTML Email',
        'plain' => 'Sima szöveges email',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Futási idő letelt, nem végrehajtott',
        'ready' => 'Kész',
        'in progress' => 'In Progress',
        'failed' => 'Sikertelen',
        'completed' => 'Completed',
        'no curl' => 'Nem fut: nincs elérhető cURL',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Inactive',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Percek',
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
        'Draft' => 'Vázlat',
        'FAQ' => 'FAQ',
        'Expired' => 'Expired',
        'Under Review' => 'Under Review',
        'Pending' => 'Pending',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Körlevél',
        'eula' => 'EULA',
        'nda' => 'NFÜ',
        'license' => 'Licencszerződés',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Elfogad',
        'decline' => 'Elutasít',
        'tentative' => 'Talán',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Accepted',
        'decline' => 'Elutasítva',
        'tentative' => 'Tentative',
        'none' => 'Egyik sem',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'None',
        'Daily' => 'Napi',
        'Weekly' => 'Weekly',
        'Monthly' => 'Monthly',
        'Yearly' => 'Éves',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'nap(ok)',
        'Weekly' => 'hét(ek)',
        'Monthly' => 'hónap(ok)',
        'Yearly' => 'év(ek)',
    ),

    'duration_dom' => array(
        '' => 'None',
        '900' => '15 perc',
        '1800' => '30 perc',
        '2700' => '45 perc',
        '3600' => '1 óra',
        '5400' => '1,5 óra',
        '7200' => '2 óra',
        '10800' => '3 óra',
        '21600' => '6 óra',
        '86400' => '1 nap',
        '172800' => '2 nap',
        '259200' => '3 nap',
        '604800' => '1 hét',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Alapértelmezett',
        'seed' => 'Mag',
        'exempt_domain' => 'Felfüggesztési lista - domainek szerint',
        'exempt_address' => 'Felfüggesztési lista - emailcímek szerint',
        'exempt' => 'Felfüggesztési lista - id szerint',
        'test' => 'Teszt',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Active',
        'draft' => 'Vázlat',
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
        'survey' => 'Kérdőív',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'Visszapattant üzenetek, egyéb',
        'invalid email' => 'Visszapattant üzenetek, érvénytelen eMail',
        'link' => 'Klikk a következő linkre',
        'viewed' => 'Megtekintett üzenet',
        'removed' => 'Elutasítva',
        'lead' => 'Létrehozott érdeklődők',
        'contact' => 'Kapcsolatok létrehozása',
        'blocked' => 'Felfüggesztve cím vagy domain alapján',
        'Survey' => 'A kérdőívet megválaszolta',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Kapcsolattartók',
        'Users' => 'Users',
        'Prospects' => 'Célcsoport',
        'Leads' => 'Vezetők',
        'Accounts' => 'Ügyfelek',
    ),
    'merge_operators_dom' => array(
        'like' => 'Tartalmaz',
        'exact' => 'Pontosan',
        'start' => 'Kezdődik',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Yes',
        'false' => 'No',
        'required' => 'Szükséges',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Tilt',
        1 => 'Engedélyez',
        2 => 'Keresés-nézet',
        3 => 'Alapértelmezett kiválasztott szűrő',
        4 => 'Csak szűrő',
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
        'expandlegend' => 'Feliratot kibont',
        'collapselegend' => 'Feliratot összezár',
        'clickfordrilldown' => 'Kattintson a kibontáshoz',
        'detailview' => 'További részletek...',
        'piechart' => 'Kördiagram',
        'groupchart' => 'Csoportdiagram',
        'stackedchart' => 'Halmozott diagram',
        'barchart' => 'Oszlopdiagram',
        'horizontalbarchart' => 'Sávdiagram',
        'linechart' => 'Vonaldiagram',
        'noData' => 'Nem áll rendelkezésre adat',
        'print' => 'Print',
        'pieWedgeName' => 'szakaszok',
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
        '\'' => 'Aposztróf (&#39;)',
        '"' => 'Idézőjel (&#34;)',
        '' => 'None',
        'other' => 'Egyéb:',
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
        '_blank' => 'Új ablak',
        '_self' => 'Ugyanabban az ablakban',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Nincs automatikus frissítés',
        '30' => '30 másodpercenként',
        '60' => '1 percenként',
        '180' => '3 percenként',
        '300' => '5 percenként',
        '600' => '10 percenként',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Soha',
        '30' => 'Every 30 seconds',
        '60' => 'Every 1 minute',
        '180' => 'Every 3 minutes',
        '300' => 'Every 5 minutes',
        '600' => 'Every 10 minutes',
    ),
    'date_range_search_dom' => array(
        '=' => 'Egyenlő',
        'not_equal' => 'Nem a',
        'greater_than' => 'Után',
        'less_than' => 'Előtt',
        'last_7_days' => 'Utolsó 7 nap',
        'next_7_days' => 'Következő 7 nap',
        'last_30_days' => 'Elmúlt 30 nap',
        'next_30_days' => 'Következő 30 nap',
        'last_month' => 'Múlt hónap',
        'this_month' => 'Aktuális hónap',
        'next_month' => 'Következő hónap',
        'last_year' => 'Múlt év',
        'this_year' => 'Aktuális év',
        'next_year' => 'Következő év',
        'between' => 'Között',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Equals',
        'not_equal' => 'Nem egyenlő',
        'greater_than' => 'Nagyobb mint',
        'greater_than_equals' => 'Nagyobb vagy egyenlő',
        'less_than' => 'Kisebb mint',
        'less_than_equals' => 'Kisebb vagy egyenlő',
        'between' => 'Is Between',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Másolás',
        'move' => 'Áthelyezés',
        'donothing' => 'Nem csinál semmit',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Eredmény',
    'ERR_SEARCH_INVALID_QUERY' => 'Hiba történt keresés végrehajtása közben. A keresőszintaxisa lehet nem érvényes.',
    'ERR_SEARCH_NO_RESULTS' => 'Nincs eredmény a keresési feltételeknek megfelelően. Próbálja meg bővíteni a keresési feltételeket.',
    'LBL_SEARCH_PERFORMED_IN' => 'Keresés az alábbiakban',
    'LBL_EMAIL_CODE' => 'Email kód:',
    'LBL_SEND' => 'Küldés',
    'LBL_SEND_BUTTON_TITLE' => 'Send',
    'LBL_LOGOUT' => 'Kijelentkezés',
    'LBL_LOGOUT_SUCCESS' => 'Sikeres kijelentkezés',
    'LBL_LOGGED_OUT_MESSAGE' => 'Kijelentkezett',
    'LBL_LOGIN_AGAIN' => 'Jelentkezzen be ismét ',
    'LBL_TOUR_NEXT' => 'Következő>',
    'LBL_TOUR_SKIP' => 'Kihagy',
    'LBL_TOUR_BACK' => '<Vissza',
    'LBL_TOUR_TAKE_TOUR' => 'Bemutató megtekintése',
    'LBL_MOREDETAIL' => 'További részletek', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Beágyazás szerkesztése', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'View', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Filter', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Hozzáadás', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'E-mail cím hozzáadása', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Elrejtés/megjelenítés', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Törlés', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Alaphelyzet', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'vCard', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Eltávolítás', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'E-mail cím eltávolítása', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Leiratkozás',
    'LBL_ID_FF_INVALID' => 'Érvénytelenítés',
    'LBL_ADD' => 'Add', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Céglogó', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Csatlakozó popupok',
    'LBL_CLOSEINLINE' => 'Bezárás',
    'LBL_VIEWINLINE' => 'View',
    'LBL_INFOINLINE' => 'Infó',
    'LBL_PRINT' => 'Print',
    'LBL_HELP' => 'Help',
    'LBL_ID_FF_SELECT' => 'Válasszon',
    'DEFAULT' => 'Alapvető',
    'LBL_SORT' => 'Rendezés',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'SMTP-SSL vagy TLS választható?',
    'LBL_NO_ACTION' => 'Nincs ilyen nevű tevékenység: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Műveletek nem állnak rendelkezésre.',
    'LBL_NO_DATA' => 'Nincs adat',

    'LBL_ROUTING_FLAGGED' => 'megjelölve',
    'LBL_ROUTING_TO' => 'eddig',
    'LBL_ROUTING_TO_ADDRESS' => 'címre',
    'LBL_ROUTING_WITH_TEMPLATE' => 'sablonnal',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Ez a rekord jelenleg tartalmazza a hivatal telefon és cím mezőkben szereplő értékeket. Amennyiben felülírja ezeket az értékeket a következő telefon, és a kiválasztott ügyfél címét, kattintson az "OK" gombra. Az aktuális értékek megőrzéséhez kattintson a "Mégse" gombra.',
    'LBL_DROP_HERE' => '[Húzza ide]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Alapértelmezett Gmail&#153; beállítások kitöltése',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Elnevezés',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Kimenő levelező-szerver tulajdonságok',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'SMTP jelszó',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP Port:',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'SMTP Mail szerver:',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP felhasználónév',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Default',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Figyelmeztetés: a kimenő email fióknál hiányzó felhasználónév és jelszó.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Kérlek állíts be egy külső OAuth kapcsolatot.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Figyelmeztetés: Jelszó nincs beállítva.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Figyelem: hiányzó azonosítók',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Levelező fiók beállítása az email fiókjába érkező levelek megtekintéséhez.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'SMTP levelező-szerver adatainak beállítása a levelező fiókok kimenő leveleinek használatához.',
    'ERR_TIMEOUT' => "Forced failure on timeout",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Kész',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Clear',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Címzett:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Cc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Bcc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'To/Cc/Bcc',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'Email:',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Filter',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Elnevezés',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Nincs cím találat',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Mentés és címjegyzékhez adás',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Email címzettek kiválasztása',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Címjegyzék',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Figyelmeztetés! A törölni kívánt kimenő fiók hozzá van rendelve egy meglévő bejövő fiókhoz. Biztosan folytatni kívánja?',
    'LBL_EMAIL_ADDRESSES' => 'Email Addresses',
    'LBL_EMAIL' => 'Email',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'Email:',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'Jóváhagyta, hogy a következő e-mail címmel feliratkozott: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Nem tudom ellenőrizni az e-mail címet',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Import a Crm rendszerbe',
    'LBL_EMAIL_ASSIGNMENT' => 'Hozzárendelés',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Csatolás',
    'LBL_EMAIL_ATTACHMENT' => 'Attach',
    'LBL_EMAIL_ATTACHMENTS' => 'Helyi rendszerből',
    'LBL_EMAIL_ATTACHMENTS2' => 'CRM dokumentumokból',
    'LBL_EMAIL_ATTACHMENTS3' => 'Sablon mellékletek',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Fájlnév',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Document',
    'LBL_EMAIL_BCC' => 'BCC',
    'LBL_EMAIL_CANCEL' => 'Mégsem',
    'LBL_EMAIL_CC' => 'CC',
    'LBL_EMAIL_CHARSET' => 'Karakterkészlet',
    'LBL_EMAIL_CHECK' => 'Email ellenőrzése',
    'LBL_EMAIL_CHECKING_NEW' => 'Új emailek ellenőrzése',
    'LBL_EMAIL_CHECKING_DESC' => 'Türelmet kérek, a feldolgozás folyamatban...<br><br>Ha épp most a levelező fiók legelső ellenőrzése zajlik, akkor ez a folyamat eltarthat kis ideig. <br> (Levélmennyiség függvényében pár perctől akár órákig is.)',
    'LBL_EMAIL_CLOSE' => 'Bezárás',
    'LBL_EMAIL_COFFEE_BREAK' => 'Új emailek ellenőrzése.<br><br>Nagy levelező fiókok esetében ez hosszabb ideig is eltarthat.',

    'LBL_EMAIL_COMPOSE' => 'Email',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Kérjük, írja be a címzett(ek)et.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Az üzenetnek nincs szövege.  Biztosan elküldi?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Az üzenetnek nincs tárgya. Biztosan elküldi?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(nincs tárgy)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Kérjük, érvényes email címet adjon meg a címzett, másolat és titkos másolat mezőknél',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Email elvetése?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Biztosan törli ezt az aláírást?',

    'LBL_EMAIL_SENT_SUCCESS' => 'Az emailt elküldtem',

    'LBL_EMAIL_CREATE_NEW' => '--Létrehozás mentéskor--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Többszörös',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Üres',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Küldés dátuma',
    'LBL_EMAIL_DATE_TODAY' => 'Ma',
    'LBL_EMAIL_DELETE' => 'Törlés',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Törli a kijelölt üzeneteket?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Email sikeresen törölve.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Üzenet törlése',
    'LBL_EMAIL_DETAILS' => 'Részletek',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Csak az elsődleges cím használható a kapcsolattartókkal végezhető műveletekhez.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Lomtár kiürítése',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Kimenő szerver törlése',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Gyorsítótár-fájlok törlése',
    'LBL_EMAIL_EMPTY_MSG' => 'Nincs megjeleníthető e-mail.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Nincs megjeleníthető e-mailcím.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Mappa neve egyedi kell legyen és semmiképpen nem üres. Kérjük, próbálja meg újra!',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Mappa nem törölhető. A mappa vagy almappa emaileket vagy hozzárendelt levelező fiókot tartalmazhat.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Nem lehet meghatározni a kívánt mappát az összefüggésből.  Próbálja újra.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Kérjük, ellenőrizze a beállításokat.',
    'LBL_EMAIL_ERROR_DESC' => 'A rendszer hibákat talált: ',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'Ön nem férhet hozzá ehhez az oldalhoz. A hozzáféréshez lépjen kapcsolatba a rendszergazdával.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'A CRM mappa neve egyedi kell legyen.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Kérjük, adjon meg néhány keresési feltételt.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Hiba történt',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Üzenet törölve a szerverről',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Az üzenet eltávolítva a szerverről vagy egy másik mappába áthelyezve',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Nem sikerült kapcsolódni a levelező-szerverhez. Lépjen kapcsolatba a rendszergazdával',
    'LBL_EMAIL_ERROR_MOVE' => 'Emailek áthelyezése szerver és/vagy levelezési fiókok között pillanatnyilag nem támogatott.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Áthelyezési hiba',
    'LBL_EMAIL_ERROR_NAME' => 'A név szükséges.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Feladó címe szükséges.  Adjon meg egy érvényes email címet.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Kérjük, adja meg a fájlt.',
    'LBL_EMAIL_ERROR_SERVER' => 'A levelező-szerver címe szükséges.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'A levelező fiók nem lett mentve.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'A levelező-szerverrel kommunikáció során hiba lépett fel.',
    'LBL_EMAIL_ERROR_USER' => 'Bejelentkezési név szükséges.',
    'LBL_EMAIL_ERROR_PORT' => 'A levelező-szerver port szükséges.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'A szerver protokoll szükséges.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Ellenőrizendő mappa szükséges.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Lomtár mappa szükséges.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Ez az információ nem áll rendelkezésre',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Nincs kimenő levelező-szerver megadva.',
    'LBL_EMAIL_ERROR_SENDING' => 'Hibaüzenet az e-mailben küldésekor. Kérjük, forduljon a rendszergazdához segítségért.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Mappák',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Add',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Új mappa hozzáadása',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Mappa átnevezése',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Mentés',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Kiválasztott mappa hozzáadása',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Ez a mappa nem módosítható',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Biztosan törölni szeretné ezt a mappát?\nEz folyamat nem visszafordítható.\nMappa törlése az összes almappát törli.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Új mappanév',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Kérjük, válasszon egy mappát a művelet végrehajtása előtt.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Mappakezelés',

    'LBL_EMAIL_FORWARD' => 'Továbbítás',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Letöltve [[count]] / [[total]] email',
    'LBL_EMAIL_FROM' => 'Feladó',
    'LBL_EMAIL_GROUP' => 'csoport',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Group',
    'LBL_EMAIL_HOME_FOLDER' => 'Home',
    'LBL_EMAIL_IE_DELETE' => 'Levelező fiók törlése',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Aláírás törlése',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Biztosan törölni szeretné ezt a levelező fiókot?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Törlés sikeres.',
    'LBL_EMAIL_IE_SAVE' => 'Levelező fiók adatainak mentése',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Email importálása',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Importálás SuiteCRM-be',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Beállítások importálása',
    'LBL_EMAIL_INVALID' => 'Invalid',
    'LBL_EMAIL_LOADING' => 'Betöltés ...',
    'LBL_EMAIL_MARK' => 'Megjelölés',
    'LBL_EMAIL_MARK_FLAGGED' => 'Megjelölt',
    'LBL_EMAIL_MARK_READ' => 'Olvasott',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'Jelöletlen',
    'LBL_EMAIL_MARK_UNREAD' => 'Olvasatlan',
    'LBL_EMAIL_ASSIGN_TO' => 'Hozzárendel',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Mappa létrehozása',
    'LBL_EMAIL_MENU_COMPOSE' => 'Új levél',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Mappa törlése',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Lomtár ürítése',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Szinkronizálás',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Gyorsítótár-fájlok törlése',
    'LBL_EMAIL_MENU_REMOVE' => 'Eltávolítás',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Rename Folder',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Mappa átnevezés',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Kérjük, a művelet végrehajtása előtt válasszon.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Mappa létrehozás (távoli vagy CRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Mappa törlés (távoli vagy CRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'A levelező fiók minden lomtár mappájának ürítése',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Email(ek) megjelölése olvasottként',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Email(ek) megjelölésének törlése',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Nevezze át a mappát (távoli vagy CRM)',

    'LBL_EMAIL_MESSAGES' => 'üzenetek',

    'LBL_EMAIL_ML_NAME' => 'Lista neve',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Kiválasztott lista címei',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Rendelkezésre álló lista címei',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl+kattintás</b> többszörös kiválasztás<br />(Mac felhasználóknak <b>CMD+kattintás</b>)',

    'LBL_EMAIL_NO' => 'No',
    'LBL_EMAIL_NOT_SENT' => 'Rendszer nem tudja feldolgozni a kérést. Kérjük, lépjen kapcsolatba a rendszergazdával.',

    'LBL_EMAIL_OK' => 'OK',
    'LBL_EMAIL_ONE_MOMENT' => 'Egy pillanat ...',
    'LBL_EMAIL_OPEN_ALL' => 'Több üzenet megnyitása',
    'LBL_EMAIL_OPTIONS' => 'Opciók',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Gyors levélírás',
    'LBL_EMAIL_OPT_OUT' => 'Opted Out',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Leiratkozott és érvénytelen',
    'LBL_EMAIL_PERFORMING_TASK' => 'Feladat végrehajtása',
    'LBL_EMAIL_PRIMARY' => 'Elsődleges',
    'LBL_EMAIL_PRINT' => 'Print',

    'LBL_EMAIL_QC_BUGS' => 'Bug',
    'LBL_EMAIL_QC_CASES' => 'Eset',
    'LBL_EMAIL_QC_LEADS' => 'Lead',
    'LBL_EMAIL_QC_CONTACTS' => 'Kapcsolattartó',
    'LBL_EMAIL_QC_TASKS' => 'Task',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Opportunity',
    'LBL_EMAIL_QUICK_CREATE' => 'Gyors létrehozás',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Mappák újraépítése',
    'LBL_EMAIL_RELATE_TO' => 'Összekapcsol',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Kapcsolatok megtekintése',
    'LBL_EMAIL_RECORD' => 'Email rekord',
    'LBL_EMAIL_REMOVE' => 'Eltávolítás',
    'LBL_EMAIL_REPLY' => 'Válasz',
    'LBL_EMAIL_REPLY_ALL' => 'Válasz mindenkinek',
    'LBL_EMAIL_REPLY_TO' => 'Válaszol',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Üzenet beolvasása',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Email rekord beolvasása',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Kérjük, csak egy email rekordot válasszon',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Visszatérés az előző modulhoz?',
    'LBL_EMAIL_REVERT' => 'Visszatérés',
    'LBL_EMAIL_RELATE_EMAIL' => 'Kapcsolódó e-mail',

    'LBL_EMAIL_RULES_TITLE' => 'Szabályok kezelése',

    'LBL_EMAIL_SAVE' => 'Save',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Mentés és válasz',
    'LBL_EMAIL_SAVE_DRAFT' => 'Piszkozat mentése',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Dátumtól',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Dátumig',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Nincs a keresési feltételeknek megfelelő találat.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Keresési eredmények',

    'LBL_EMAIL_SELECT' => 'Válassza ki',

    'LBL_EMAIL_SEND' => 'Send',
    'LBL_EMAIL_SENDING_EMAIL' => 'Email küldése',

    'LBL_EMAIL_SETTINGS' => 'Beállítások',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Email beállítások',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Mail fiókok',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Űrlap törlése',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Új üzenet ellenőrzése',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Feladó címe',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Email cím  a Teszt értesítéshez:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Feladó név',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Válaszcím',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Összes Email-fiók szinkronizálása',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Az imént megadott kimenő Email szerveren keresztül, a Teszt üzenet el lett elküldve a beállításban feltüntetett email címre. Kérjük, ellenőrizze, hogy az emailt megkapta! Így meggyőződhet a beállítások helyességéről.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'A teljes SMTP napló megtekintése',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Teljes szinkronizálást hajt végre?\nEz a folyamat nagyobb levelező fiókok esetén több percet is igénybe vehet.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Használja a Shift és Ctrl gombokat is az egérkattintás mellé több mappa kiválasztásához!',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Általános',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Mappacsoport létrehozása',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Mappacsoport szerkesztése',

    'LBL_EMAIL_SETTINGS_NAME' => 'Levelező fiók neve',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Adja meg a beérkező üzenetek mappához, az oldalanként megjelenítendő elemek számát! A beállítás érvénybe lépéséhez frissítse az oldalt.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Levelező fiók beolvasása',
    'LBL_EMAIL_SETTINGS_SAVED' => 'A változtatások mentése megtörtént.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Formázatlan (Text) szöveges üzenet küldése',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Emailek oldalanként',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Vizuális beállítások',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Tulajdonságok',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Rendelkezésre álló felhasználói mappák',
    'LBL_EMAIL_ERROR_PREPEND' => 'Email hiba lépett fel:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'Az aktuális levelező-fiókhoz választott kimenő levelező-szerver érvénytelen. Ellenőrizze a beállításokat vagy válasszon egy másik levelező-szervert a fiókhoz.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Az emailek küldéséhez nincs beállítva kimenő levelező szerver. Kérjük, állítson be egy kimenő levelező szervert vagy válasszon egy kimenő levelező szervert a fiókjához itt: Beállítások >> Levelező fiók.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Alapértelmezett aláírás',
    'LBL_EMAIL_SIGNATURES' => 'Aláírások',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo! Mail',
    'LBL_SMTPTYPE_EXCHANGE' => 'A Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Other',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Távoli mappák ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[CRM mappák]',
    'LBL_EMAIL_SUBJECT' => 'Tárgy',
    'LBL_EMAIL_SUCCESS' => 'Sikeres',
    'LBL_EMAIL_SUITE_FOLDER' => 'CRM mappa',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Email sablon törzs üres',
    'LBL_EMAIL_TEMPLATES' => 'Sablonok',
    'LBL_EMAIL_TO' => 'Címzett',
    'LBL_EMAIL_VIEW' => 'View',
    'LBL_EMAIL_VIEW_HEADERS' => 'Fejlécek megjelenítése',
    'LBL_EMAIL_VIEW_RAW' => 'Email nyers forrásának megjelenítése',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Ez a funkció nem támogatott POP3 használatakor.',
    'LBL_DEFAULT_LINK_TEXT' => 'Alapértelmezett hivatkozás szövege.',
    'LBL_EMAIL_YES' => 'Yes',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Teszt email küldése',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Teszt email elküldve',
    'LBL_EMAIL_MESSAGE_NO' => 'Üzenet szám',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Importálás befejezve',
    'LBL_EMAIL_IMPORT_FAIL' => 'Nem sikerült importálni, mert az üzenetet vagy már importálták vagy törlésre került  a szerveren',

    'LBL_LINK_NONE' => 'None',
    'LBL_LINK_ALL' => 'Minden',
    'LBL_LINK_RECORDS' => 'Rekordok',
    'LBL_LINK_SELECT' => 'Válassza ki',
    'LBL_LINK_ACTIONS' => 'MŰVELETEK',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Megerősítés',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Be szeretné zárni ezt a modult: #module#?',
    'LBL_INVALID_FILE_EXTENSION' => 'Érvénytelen fájlkiterjesztés',

    'ERR_AJAX_LOAD' => 'Hiba történt:',
    'ERR_AJAX_LOAD_FAILURE' => 'Hiba történt a kérelem feldolgozása közben. Kérjük, próbálja újra később.',
    'ERR_AJAX_LOAD_FOOTER' => 'Ha a hiba továbbra is fennáll, kérje meg rendszergazdát, hogy tiltsa le az Ajax-ot ehhez a modulhoz!',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'A tizedesjel nem lehet ugyanaz a karakter, mint az ezres elválasztó.\\n\\n Kérjük, változtassa meg az értékeket.',
    'ERR_DELETE_RECORD' => 'Adjon meg egy azonosítót a kapcsolat törléséhez!',
    'ERR_EXPORT_DISABLED' => 'Exportálás letiltva.',
    'ERR_EXPORT_TYPE' => 'Exportálási hiba ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'nem érvényes email cím.',
    'ERR_INVALID_FILE_REFERENCE' => 'Érvénytelen fájlhivatkozás',
    'ERR_NO_HEADER_ID' => 'Ez a funkció nem érhető el ennél a témánál.',
    'ERR_NOT_ADMIN' => 'Jogosulatlan hozzáférés az adminisztrációhoz.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'Nincs jogosultsága megtekinteni ezt az oldalt. Kérjük keresse a rendeszeradminisztrátort.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'Nincs jogosultsága megtekinteni ezt az oldalt. Átirányítom a főoldalra...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Hiányzó kötelező mező:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Érvénytelen kötelező mező:',
    'ERR_INVALID_VALUE' => 'Érvénytelen érték:',
    'ERR_NO_SUCH_FILE' => 'A fájl nem létezik a rendszerben',
    'ERR_NO_SINGLE_QUOTE' => 'Nem használható a szimpla idézőjel ',
    'ERR_NOTHING_SELECTED' => 'Kérjük, a művelet folytatása előtt válasszon!',
    'ERR_SELF_REPORTING' => 'Felhasználó nem jelenthet önmagának.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Nem egyezik a mezővel: ',
    'ERR_SQS_NO_MATCH' => 'Nincs egyezés',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Adja meg a "kulcs" indexet a displayParams attribútumban a Meta-adatok meghatározásánál',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Hiba: A portál már egy másik ügyfélhez rendelt.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Mező értéke nem kompatibilis a felbontás értékével',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Hiba történt a külső fiókba mentéskor.',
    'ERR_NO_DB' => 'Nem sikerült csatlakozni az adatbázishoz. Kérjük, a részletekért tekintse át a crm.log fájlt.',
    'ERR_DB_FAIL' => 'Adatbázis hiba. Kérjük, olvassa el a részleteket crm.log fájlban.',
    'ERR_DB_VERSION' => 'CRM {0} fájlok csak CRM {1} adatbázissal használhatóak.',

    'LBL_ACCOUNT' => 'Ügyfél',
    'LBL_ACCOUNTS' => 'Ügyfelek',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activities',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Összegzés megtekintése',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'View Summary',
    'LBL_ADD_BUTTON' => 'Add',
    'LBL_ADD_DOCUMENT' => 'Dokumentum hozzáadása',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Hozzáadás céllistához',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Névjegyek hozzáadása a céllistához',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Kattintson a bezáráshoz',
    'LBL_ADDITIONAL_DETAILS' => 'További részletek',
    'LBL_ADMIN' => 'Adminisztráció',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Archiválás',
    'LBL_ASSIGNED_TO_USER' => 'Felhasználóhoz rendelt',
    'LBL_ASSIGNED_TO' => 'Hozzárendelve:',
    'LBL_BACK' => 'Back',
    'LBL_BILLING_ADDRESS' => 'Számlázási cím',
    'LBL_QUICK_CREATE' => 'Létrehozás ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - nyílt forráskódú CRM',
    'LBL_BUGS' => 'Bugs',
    'LBL_BY' => 'által',
    'LBL_CALLS' => 'Calls',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Várakozási sorba állított Kampány-emailek küldése',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Elküld',
    'LBL_CASE' => 'Eset',
    'LBL_CASES' => 'Esetek',
    'LBL_CHANGE_PASSWORD' => 'Jelszó módosítása',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Diagramok',
    'LBL_QUICK_CHARTS' => 'Ábrák gyorsgomb',
    'LBL_QUICK_HISTORY' => 'Timeline',
    'LBL_CHECKALL' => 'Mindet jelöl',
    'LBL_CITY' => 'Város',
    'LBL_CLEAR_BUTTON_LABEL' => 'Clear',
    'LBL_CLEAR_BUTTON_TITLE' => 'Clear',
    'LBL_CLEARALL' => 'Összes törlése',
    'LBL_CLOSE_BUTTON_TITLE' => 'Bezárás',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Bezár és újat hoz létre',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Bezár és újat hoz létre',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Nyitott elemek',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Email írása',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Levélírás',
    'LBL_SEARCH_DROPDOWN_YES' => 'Yes',
    'LBL_SEARCH_DROPDOWN_NO' => 'No',
    'LBL_CONTACT_LIST' => 'Kapcsolattartó Lista',
    'LBL_CONTACT' => 'Kapcsolattartó',
    'LBL_CONTACTS' => 'Kapcsolattartók',
    'LBL_CONTRACT' => 'Contract',
    'LBL_CONTRACTS' => 'Contracts',
    'LBL_COUNTRY' => 'Country:',
    'LBL_CREATE_BUTTON_LABEL' => 'Létrehozás',
    'LBL_CREATED_BY_USER' => 'Felhasználó által létrehozva',
    'LBL_CREATED_BY' => 'Létrehozta',
    'LBL_CREATED_USER' => 'Felhasználó által létrehozva',
    'LBL_CREATED' => 'Létrehozta',
    'LBL_CURRENT_USER_FILTER' => 'Elemeim',
    'LBL_CURRENCY' => 'Currency:',
    'LBL_DOCUMENTS' => 'Documents',
    'LBL_DATE_ENTERED' => 'Létrehozás dátuma:',
    'LBL_DATE_MODIFIED' => 'Date Modified:',
    'LBL_EDIT_BUTTON' => 'Szerkesztés',
    'LBL_DUPLICATE_BUTTON' => 'Duplicate',
    'LBL_DELETE_BUTTON' => 'Törlés',
    'LBL_DELETE' => 'Törlés',
    'LBL_DELETED' => 'Deleted',
    'LBL_LIMIT' => 'Limit: ',
    'LBL_DIRECT_REPORTS' => 'Közvetlen felettesei',
    'LBL_DONE_BUTTON_LABEL' => 'Done',
    'LBL_DONE_BUTTON_TITLE' => 'Done',
    'LBL_FAVORITES' => 'Kedvencek',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'Kérjük, válasszon egy vCard fájlt',
    'LBL_EMPTY_REQUIRED_VCARD' => 'A vCard nem rendelkezik minden, az ehhez a modulhoz szükséges mezővel. Kérjük, a részletekért tekintse át a crm.log fájlt.',
    'LBL_VCARD_ERROR_FILESIZE' => 'A feltöltött fájl mérete meghaladja a HTML űrlapban megadott 30 000 byte méretkorlátot.',
    'LBL_VCARD_ERROR_DEFAULT' => 'Hiba történt a vCard fájl feltöltése közben. Kérjük, a részletekért tekintse át a crm.log fájlt.',
    'LBL_IMPORT_VCARD' => 'vCard importálása:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'vCard Importálása',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Import vCard',
    'LBL_VIEW_BUTTON' => 'View',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Email PDF tartalommal',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'Email as PDF',
    'LBL_EMAILS' => 'Emails',
    'LBL_EMPLOYEES' => 'Alkalmazottak',
    'LBL_ENTER_DATE' => 'Írja be a dátumot',
    'LBL_EXPORT' => 'Exportálás',
    'LBL_FAVORITES_FILTER' => 'Kedvenceim',
    'LBL_GO_BUTTON_LABEL' => 'Mehet',
    'LBL_HIDE' => 'Elrejtés',
    'LBL_HISTORY' => 'Előzmények',
    'LBL_NEW' => 'New',
    'LBL_ID' => 'ID',
    'LBL_IMPORT' => 'Importálás',
    'LBL_IMPORT_STARTED' => 'Importálás elkezdve: ',
    'LBL_LAST_VIEWED' => 'Nemrégiben nézett',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Vezetők',
    'LBL_LESS' => 'kevesebb',
    'LBL_CAMPAIGN' => 'Campaign:',
    'LBL_CAMPAIGNS' => 'Campaigns',
    'LBL_CAMPAIGNLOG' => 'Kampány napló',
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
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Vezetők',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Opportunities',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Contacts Created',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'Téma:',
    'LBL_FOUND_IN_RELEASE' => 'A kiadásban található',
    'LBL_FIXED_IN_RELEASE' => 'Kiadásban kijavítva',
    'LBL_IN_EVERYWHERE' => 'Mindenhol',
    'LBL_LIST_ACCOUNT_NAME' => 'Ügyfélnév',
    'LBL_LIST_ASSIGNED_USER' => 'Felhasználó',
    'LBL_LIST_CONTACT_NAME' => 'Kapcsolattartó név',
    'LBL_LIST_CONTACT_ROLE' => 'Kapcsolattartó szerepkör',
    'LBL_LIST_DATE_ENTERED' => 'Létrehova',
    'LBL_LIST_EMAIL' => 'Email',
    'LBL_LIST_NAME' => 'Elnevezés',
    'LBL_LIST_OF' => 'a',
    'LBL_LIST_PHONE' => 'Phone',
    'LBL_LIST_RELATED_TO' => 'Összefüggésben',
    'LBL_LIST_USER_NAME' => 'Felhasználónév',
    'LBL_LISTVIEW_NO_SELECTED' => 'Kérjük, válasszon legalább 1 rekordot a folytatáshoz.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Kérjük, válasszon legalább 2 rekordot a folytatáshoz.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Kiválasztott rekordok',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Kiválasztva: ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'Béla',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Kis',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Dr.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'Code Monkey Extraordinaire',
    'LBL_COPY' => 'Copy',
    'LBL_CANCEL' => 'Cancel',
    'LBL_CONFIRM' => 'Confirm',
    'LBL_SNOOZE' => 'Szüneteltetés',
    'LBL_SNOOZE_INLINE_CONFIRM' => 'Szüneteltet? ({{preferences.snooze_alert_timer|enum:snooze_alert_timer_simple}})',
    'LBL_DISMISS' => 'Bezár',
    'LBL_DISMISS_INLINE_CONFIRM' => 'Bezárjam?',
    'LBL_DISMISS_ALL_INLINE_CONFIRM' => 'Bezárjam az összeset?',
    'LBL_DISMISS_ALL_DRAFTS_CONFIRM' => 'Dismiss all?',
    'NTC_DISMISS_CONFIRMATION' => 'Biztos, be szeretné zárni ezt a figyelmeztetést?',
    'NTC_DISMISS_ALL_CONFIRMATION' => 'Biztos, be szeretne zárni minden figyelmeztetést?',
    'LBL_ALERT_DISMISS_SUCCESS' => 'Figyelmeztetést sikeresen bezártam',
    'LBL_ALERT_DISMISS_ERROR' => 'Hiba a figyelmeztetés bezárásakor',
    'LBL_ALERT_DISMISS_ALL_SUCCESS' => 'Figyelmeztetéseket sikeresen bezártam',
    'LBL_DISMISS_ALL' => 'Mindet bezár',
    'LBL_DISMISS_SUCCESS' => 'Successfully Dismissed',
    'LBL_VERIFY' => 'Ellenőrzés',
    'LBL_RESEND' => 'Újraküldés',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Error retrieving record. This record may be deleted or you may not be authorized to view it.',
    'LBL_PROFILE' => 'Profil',
    'LBL_PROFILE_EDIT' => 'Profil Szerkesztése',
    'LBL_MAILMERGE' => 'Mail Merge',
    'LBL_MASS_UPDATE' => 'Tömeges frissítés',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Nem áll rendelkezésre mező a tömeges frissítéshez',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Leiratkozott elsődleges email',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Elsődleges e-mail feliratkozás',
    'LBL_MEETINGS' => 'Meetings',
    'LBL_MEETING_GO_BACK' => 'Visszatérés találkozóhoz',
    'LBL_MEMBERS' => 'Tagok',
    'LBL_MEMBER_OF' => 'Tagság',
    'LBL_MODIFIED_BY_USER' => 'Felhasználó által módosítva',
    'LBL_MODIFIED_USER' => 'Felhasználó által módosítva',
    'LBL_MODIFIED' => 'Módosította',
    'LBL_MODIFIED_NAME' => 'Modified By Name',
    'LBL_MORE' => 'Kibont',
    'LBL_MY_ACCOUNT' => 'Beállításaim',
    'LBL_NAME' => 'Elnevezés',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Új',
    'LBL_NEW_BUTTON_TITLE' => 'Létrehozás',
    'LBL_EDIT' => 'Szerkesztés',
    'LBL_NEXT_BUTTON_LABEL' => 'Next',
    'LBL_NONE' => '--None--',
    'LBL_NOTES' => 'Notes',
    'LBL_OPPORTUNITIES' => 'Opportunities',
    'LBL_OPPORTUNITY_NAME' => 'Lehetőség neve',
    'LBL_OPPORTUNITY' => 'Opportunity',
    'LBL_OR' => 'VAGY',
    'LBL_PANEL_OVERVIEW' => 'Áttekintés',
    'LBL_PANEL_ASSIGNMENT' => 'EGYÉB',
    'LBL_PANEL_ADVANCED' => 'TÖBB INFORMÁCIÓ',
    'LBL_PARENT_TYPE' => 'Szülő típus',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Postal Code:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Elsődleges cím Város:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Primary Address Country:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Elsődleges cím Irányítószám:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Elsődleges cím megye:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Primary Address Street 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Primary Address Street 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Elsődleges cím Utca:',
    'LBL_PRIMARY_ADDRESS' => 'Elsődleges cím:',

    'LBL_PROSPECTS' => 'Kilátások',
    'LBL_PRODUCTS' => 'Termékek',
    'LBL_PROJECT_TASKS' => 'Project Tasks',
    'LBL_PROJECTS' => 'Projects',
    'LBL_QUOTES' => 'Quotes',

    'LBL_RELATED' => 'Kapcsolódó',
    'LBL_RELATED_RECORDS' => 'Kapcsolódó rekordok',
    'LBL_REMOVE' => 'Eltávolítás',
    'LBL_REPORTS_TO' => 'Jelentést tesz',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Megjelölt mezők kötelezőek',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Done',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Teljes képernyő',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Full Form',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Ment és újat hoz létre',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Save & Create New',
    'LBL_SAVE_OBJECT' => '{0} mentése',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Keresés',
    'LBL_SEARCH_BUTTON_TITLE' => 'Search',
    'LBL_FILTER' => 'Filter',
    'LBL_CLEAR_FILTER' => 'Szűrő törlése',
    'LBL_FILTER_MODULES' => 'Szűrőmodulok',
    'LBL_SEARCH' => 'Search',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'több',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Érvénytelen fájlformátum. Csak képfájl tölthető fel.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Válassza ki',
    'LBL_SELECT_BUTTON_TITLE' => 'Válassza ki',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Dokumentumok böngészése',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Browse Documents',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Kapcsolattartó kiválasztása',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Select Contact',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'Kiválasztás jelentésből',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Jelentés kiválasztása',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Felhasználó kiválasztása',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Select User',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Kijelölés törlése',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Kijelölés törlése',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Kijelölés törlése',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Kijelölés törlése',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Válasszon egy fájlt',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Select File',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'File tartalmának törlése',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'File tartalmának törlése',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Select User',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Select User',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Felhasználó törlése',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Clear User',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Cég választása',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Select Account',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Account Törlése',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Account Törlése',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Kampány kiválasztása',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Kampány kiválasztása',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Kampány törlése',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Kampány törlése',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Select Contact',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Select Contact',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Kontakt törlése',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Kontakt törlése',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Team kiválasztása',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Team kiválasztása',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Team eltávolitása',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Team eltávolitása',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Az oldal (lekérdezések, fájlok) létrehozásához használt erőforrások',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'másodperc.',
    'LBL_SERVER_RESPONSE_TIME' => 'Szerver válaszidő:',
    'LBL_SERVER_MEMORY_BYTES' => 'byte',
    'LBL_SERVER_MEMORY_USAGE' => 'Szerver memóriahasználat: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Használat: - modul: {0} - művelet: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Szerver memóriahasználat csúcsértéke: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Szállítási cím',
    'LBL_SHOW' => 'Mutat',
    'LBL_STATE' => 'State:',
    'LBL_STATUS_UPDATED' => 'Frissült az állapota erre az eseményre!',
    'LBL_STATUS' => 'Status:',
    'LBL_STREET' => 'Utca',
    'LBL_SUBJECT' => 'Subject',

    'LBL_INBOUNDEMAIL_ID' => 'Bejövő email ID',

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
    'LBL_SCENARIO_SERVICE' => 'Szervíz',
    'LBL_SCENARIO_PROJECT' => 'Projekt kezelés',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Ez a forgatókönyv feltételezi az értékesített tételek kezelését',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Ez a forgatókönyv feltételezi a marketing tételek kezelését',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Ez a forgatókönyv feltételezi a pénzügyi tételek kezelését',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Ez a forgatókönyv feltételezi a szolgáltatással kapcsolatos tételek kezelését',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Ez a forgatókönyv feltételezi a projekttel kapcsolatos tételek kezelését',

    'LBL_SYNC' => 'Sync',
    'LBL_TABGROUP_ALL' => 'All',
    'LBL_TABGROUP_ACTIVITIES' => 'Activities',
    'LBL_TABGROUP_COLLABORATION' => 'Együttműködés',
    'LBL_TABGROUP_MARKETING' => 'Marketing',
    'LBL_TABGROUP_OTHER' => 'Other',
    'LBL_TABGROUP_SALES' => 'Sales',
    'LBL_TABGROUP_SUPPORT' => 'Támogatás',
    'LBL_TASKS' => 'Tasks',
    'LBL_THOUSANDS_SYMBOL' => 'E',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Email archiválása',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Email archiválása',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Helyreállítás',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Undelete',
    'LBL_UNDELETE_BUTTON' => 'Undelete',
    'LBL_UNDELETE' => 'Undelete',
    'LBL_UNSYNC' => 'Unsync',
    'LBL_UPDATE' => 'Frissítés',
    'LBL_USER_LIST' => 'Felhasználói lista',
    'LBL_USERS' => 'Users',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Meglévő email bejegyzés ellenőrzése...',
    'LBL_VERIFY_PORTAL_NAME' => 'Meglévő portálnév ellenőrzése...',
    'LBL_VIEW_IMAGE' => 'nézet',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Failed to create portal user',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Created portal user',

    'LNK_ABOUT' => 'Névjegy',
    'LNK_ADVANCED_FILTER' => 'Speciális szűrő',
    'LNK_BASIC_FILTER' => 'Gyors szűrő',
    'LBL_ADVANCED_SEARCH' => 'Speciális szűrő',
    'LBL_QUICK_FILTER' => 'Gyors szűrő',
    'LBL_BASIC_FILTER' => 'Alap szűrő',
    'LBL_QUICK' => 'Gyorsan',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Összes megjelenítése',
    'LNK_CLOSE' => 'Bezárás',
    'LBL_MODIFY_CURRENT_FILTER' => 'Aktuális szűrő módosítása',
    'LNK_SAVED_VIEWS' => 'Elrendezés Beállítások',
    'LNK_DELETE' => 'Törlés',
    'LNK_EDIT' => 'Szerkesztés',
    'LNK_GET_LATEST' => 'Legújabbhoz',
    'LNK_GET_LATEST_TOOLTIP' => 'Felülírás a legutóbbi verzióval',
    'LNK_HELP' => 'Help',
    'LNK_CREATE' => 'Létrehozás',
    'LNK_LIST_END' => 'Vége',
    'LNK_LIST_NEXT' => 'Next',
    'LNK_LIST_PREVIOUS' => 'Előző',
    'LNK_LIST_RETURN' => 'Vissza a listához',
    'LNK_LIST_START' => 'Kezdés',
    'LNK_LOAD_SIGNED' => 'Aláír',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Felülírja az aláírt dokumentummal',
    'LNK_PRINT' => 'Print',
    'LNK_BACKTOTOP' => 'Vissza az elejére',
    'LNK_REMOVE' => 'Eltávolítás',
    'LNK_RESUME' => 'Folytatás',
    'LNK_VIEW_CHANGE_LOG' => 'Változások listájának megtekintése',
    'LBL_CHANGE_LOG' => 'Change Log',

    'NTC_CLICK_BACK' => 'Kattintson a böngésző vissza gombjára és javítsa a hibát.',
    'NTC_DATE_FORMAT' => '(éééé-hh-nn)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Biztosan törölni szeretné a kijelölt rekordo(ka)t?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Biztos beállítja a szüneteltetést?',
    'NTC_TEMPLATE_IS_USED' => 'A sablon legalább egy email marketing rekordhoz hozzárendelt. Biztosan törölni szeretné?',
    'NTC_TEMPLATES_IS_USED' => 'Az alábbi sablonokat használjuk e-mail marketing rekordokban. Biztosan törli ezeket?' . PHP_EOL,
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
    'NTC_DELETE_CONFIRMATION_NUM' => 'Biztosan törölni szeretné a ',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Biztosan frissíteni szeretné a ',
    'NTC_DELETE_SELECTED_RECORDS' => ' kiválasztott bejegyzés(ek)?',
    'NTC_LOGIN_MESSAGE' => 'Kérjük, adja meg a felhasználónevét és jelszavát.',
    'NTC_NO_ITEMS_DISPLAY' => 'none',
    'NTC_REMOVE_CONFIRMATION' => 'Biztosan el szeretné távolítani ezt a kapcsolatot? Csak a kapcsolatot töröljük a rekordot nem.',
    'NTC_REQUIRED' => 'Indicates required field',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Üdvözöljük',
    'NTC_YEAR_FORMAT' => '(éééé)',
    'WARN_UNSAVED_CHANGES' => 'Arra készül, hogy a változtatások mentése nélkül elhagyja ezt rekordot. Így elveszíti a most bevitt adatait. Biztosan mentés nélkül szeretne továbblépni?',
    'ERROR_NO_RECORD' => 'Hiba a rekord megjelenítésében. Ez a rekord vagy törölve lett, vagy ön nem rendelkezik megfelelő jogosultságokkal a megtekintéséhez.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Figyelmeztetés:</b> Vagy böngészője, vagy annak verziója nem támogatott.<p></p>A következőket javasoljuk, minimálisan szükséges verziószámmal feltüntetve:<p></p><ul><li>Internet Explorer 10 (kompatibilitási nézet nem támogatott)<li>Firefox 32.0<li>Safari 5.1<li>Chrome 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Figyelmeztetés:</b> Ön a böngészőjét kompatibilitási nézetben használja épp. Rendszerünk ezt nem támogatja, így megkérem tiltsa le böngészőjében a kompatibilitás nézet használatát!',
    'ERROR_TYPE_NOT_VALID' => 'Hiba. Ez a típus nem érvényes.',
    'ERROR_NO_BEAN' => 'Hiba: Nem sikerült lekérni a bean-t.',
    'LBL_DUP_MERGE' => 'Azonosak keresése',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Feliratkozások kezelése',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Feliratkozások kezelése: ',
    // Ajax status strings
    'LBL_LOADING' => 'Loading...',
    'LBL_SEARCHING' => 'Keresés...',
    'LBL_SAVING_LAYOUT' => 'Elrendezés mentése ...',
    'LBL_SAVED_LAYOUT' => 'Elrendezés mentve.',
    'LBL_SAVED' => 'Kész',
    'LBL_SAVING' => 'Mentés',
    'LBL_DISPLAY_COLUMNS' => 'Oszlopok megjelenítése',
    'LBL_HIDE_COLUMNS' => 'Oszlopok elrejtése',
    'LBL_COLUMNS' => 'Columns',
    'LBL_SEARCH_CRITERIA' => 'Keresési feltételek',
    'LBL_SAVED_VIEWS' => 'Mentett nézetek',
    'LBL_PROCESSING_REQUEST' => 'Feldolgozás...',
    'LBL_REQUEST_PROCESSED' => 'Done',
    'LBL_AJAX_FAILURE' => 'Ajax hiba',
    'LBL_MERGE_DUPLICATES' => 'Összefűzés',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Szűrőim',
    'LBL_SEARCH_POPULATE_ONLY' => 'Keresés a fenti keresési űrlap használatával',
    'LBL_DETAILVIEW' => 'Megtekintés-nézet',
    'LBL_LISTVIEW' => 'Lista nézet',
    'LBL_EDITVIEW' => 'Nézet szerkesztése',
    'LBL_BILLING_STREET' => 'Utca:',
    'LBL_SHIPPING_STREET' => 'Utca:',
    'LBL_SEARCHFORM' => 'Keresési űrlap',
    'LBL_SAVED_SEARCH_ERROR' => 'Kérjük, adjon meg egy nevet a nézethez.',
    'LBL_DISPLAY_LOG' => 'Napló megjelenítése',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'System',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Munkamenet-időkorlát túllépés',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'A munkamenete 2 percen belül lejár. Kérjük, mentse a munkáját.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'A munkamenete lejárt.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Meeting',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Call',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Idő: ',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Helyszín: ',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Leírás:',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Állapot:',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Kapcsolódik: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Esemény',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Esemény nincs beállítva.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Hely nincs beállítva.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Kezdő dátum nincs definiálva.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Nincs találat.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Nincs találat... Esetleg módosítsa a keresési feltételeket, majd próbálja újra!',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Nincs találat erre: <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => '<item1> létrehozása újként <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'vagy változtassa a keresési feltételeket',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'Jelenleg még nincs mentett rekordja. <item2> vagy <item3> most.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Hozzáadás a kedvencekhez',
    'LBL_CREATE_CONTACT' => 'Kapcsolat létrehozása',
    'LBL_CREATE_CASE' => 'Eset létrehozása',
    'LBL_CREATE_NOTE' => 'Feljegyzés létrehozása',
    'LBL_CREATE_OPPORTUNITY' => 'Lehetőség lérehozása',
    'LBL_SCHEDULE_CALL' => 'Hívások ütemezése',
    'LBL_SCHEDULE_MEETING' => 'Találkozók ütemezése',
    'LBL_CREATE_TASK' => 'Feladat lérehozása',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Űrlap létrehozása',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Webűrlap mentése',
    'LBL_AVAILABLE_FIELDS' => 'Elérhető mezők',
    'LBL_FIRST_FORM_COLUMN' => 'Első űrlap oszlop',
    'LBL_SECOND_FORM_COLUMN' => 'Második űrlap oszlop',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Hiányzó kötelező mező: Hozzárendelve',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Hiányzó kötelező mező: kapcsolódó kampány',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Webűrlap létrehozása ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'E formanyomtatvány elküldése létrehozza ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Összes mező hozzáadása',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Összes mező alaphelyzetbe állítása',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Összes mező eltávolítása',
    'LBL_NEXT_BTN' => 'Next',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Csak a következő típusú képek beágyazása támogatott mellékletként: JPG, PNG.',
    'LBL_TRAINING' => 'Közösségi fórum',
    'ERR_MSSQL_DB_CONTEXT' => 'Az adatbázis környezet megváltozott:',
    'ERR_MSSQL_WARNING' => 'Figyelem:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Hiba: [[file]] fájl hiányzik. Nem hozható létre, mert a megfelelő HTML fájl nem található.',
    'ERR_CANNOT_FIND_MODULE' => 'Hiba: [module] modul nem létezik.',
    'LBL_ALT_ADDRESS' => 'Egyéb Cím:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Hiba: egymástól eltérő számú paraméterek találhatóak a \'key\' és \'copy\' elemekhez a displayParams tömbben.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'Általános',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Szűrők',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Csak a saját tételeim',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Megnevezés',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Sorok megjelenítése',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'Vezérlőpultja megtelt. Ön az adminisztrátor által beállított Vezérlőelemszám limitet elérte. Kérjük, távolítson el meglévő Vezérlőelemeket!',
    'LBL_ADDING_DASHLET' => 'CRM vezérlőelem hozzáadás...',
    'LBL_ADDED_DASHLET' => 'CRM vezérlőelem a Vezérlőpulton',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Biztosan el szeretné távolítani a CRM Vezérlőelemet a Vezérlőpultról?',
    'LBL_REMOVING_DASHLET' => 'CRM Vezérlőelem eltávolítása...',
    'LBL_REMOVED_DASHLET' => 'SuiteCRM Dashlet removed',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Oldal betöltése, kis türelmet...',

    'LBL_RELOAD_PAGE' => 'Kérjük, frissítse a<a href="javascript: window.location.reload()"> ablakot</a> a vezérlőelem használatához!',
    'LBL_ADD_DASHLETS' => 'Vezérlőelem hozzáadás',
    'LBL_CLOSE_DASHLETS' => 'Bezárás',
    'LBL_OPTIONS' => 'Options',
    'LBL_1_COLUMN' => '1 oszlop',
    'LBL_2_COLUMN' => '2 oszlop',
    'LBL_3_COLUMN' => '3 oszlop',
    'LBL_PAGE_NAME' => 'Oldal neve',

    'LBL_SEARCH_RESULTS' => 'Search Results',
    'LBL_SEARCH_MODULES' => 'Modulok',
    'LBL_SEARCH_TOOLS' => 'Eszközök',
    'LBL_SEARCH_HELP_TITLE' => 'Keresési tippek',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Nincs kép',

    'LBL_MODULE' => 'Modul',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Cím másolása balról:',
    'LBL_SAVE_AND_CONTINUE' => 'Mentés és folytatás',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Többszörös kiválasztás vezrérlése</strong></p><ul><li>Kattintson a tulajdonságokra a kiválasztáshoz.</li><li>Ctrl-click&nbsp;to&nbsp; a több együttes kiválasztásához. Mac felhasználók használják a CMD-click -et.</li><li> Két intervallum közötti kiválasztáshoz,&nbsp; kattintson az első értékre&nbsp; és utána a shift-et nyomva-tartva kattintson az utolsó értékre.</li></ul><p><strong>Részletes kereső & megjelenítési opciók</strong><br><br> A <b>mentett keresés & megjelenítés</b> használatával, keresési paramétereket, és egyedi megjelenítéseket tudunk gyorsan előhívni a jövőben, amilyeneket szeretnénk. Végtelen mennyiségű megjelenítés és keresési paramétert tárolhatunk el. Minden mentett keresés név alapján jelenik meg a mentett keresések listájában, a legutolsó mentett keresés legfelül fog látszódni.<br><br>A lista megjelenítés módosításához használja a az oszlop elrejtése, oszlop megjelenítése opciókat, hogy melyik mezők legyenek láthatók az eredményben. Például el lehet rejteni olyan mezőket, mint Rekord neve, hozzárendelt felhasználó, hozzárendelt Team az eredmény megjelenítésekor. Az eredmény listához, ha új oszlopokat szeretnénk hozzáadni, azt a rejtett mezők listájából a megjelenítendő listájába kell a nyíllal helyeznünk. Egy oszlop eltávolításához a megjelenítendő oszlop listából a nyíllal a rejtett mezők listájába kell helyeznünk.<br><br> A megjelenítés mentése után, a megjelenítést bármikor betölthetjük a és alkalmazhatjuk az aktuális keresésünk eredményének megjelenítésekor.<br><br>A megjelenítés mentése és frissítéséhez:<ol><li> gépelje be a keresés nevét és válassza ki a <b>mentés mint...</b> mezőt és kattintson a <b>Mentés</b>mezőre.A mentés után a név mellett megjelenik a <b>Tartalom törlés</b> Gomb.</li><li>Egy mentett keresés megtekintéséhez válassza ki a megfelelőt a keresési listából. Az eredmény azonnal lista formájában megtekinthetők.</li><li>A mentett keresés tulajdonságainak módosításához válassza ki a megfelelőt, és a kritériumok módosítása után válassza ki a bővíttetett keresés részben a <b>Módosítás</b> gombot a <b>Aktuális keresés módosítása</b> mellett.</li><li>Egy mentett keresés törléséhez, válasza ki a megfelelőt, és kattintson rá a <b>Törlés</b> mezőre <b>Aktuális keresés módosítása</b> mellett, és válassza ki az <b>OK</b> gombot a törlés megerősítésére.</li></ol><p><strong>Tippek</strong><br><br>A % mint helyettesítő karakterrel nagyobb mennyiségű adatot érhet el. Például az "Alma" szó keresési eredménye helyett, kereshet az "Alma%" ra, ami nem csak a pontos szóeggyezés eredményeit mutatja, hanem az összes olyan rekordot, ami "Alma" val kezdődik.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Hiba: $limit keresési korlátot a $module modulra elértem.',
    'ERROR_NOTIFY_OVERRIDE' => 'Hiba: ResourceOberver->notify() felül kell bírálni.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Hiba: Figyelő nem létrehozható, mivel a metaadat fájl üres vagy nem létezik.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Hiba: a kért névre nincs figyelő beállítva',
    'ERR_UNDEFINED_METRIC' => 'Hiba: Nem sikerült értéket beállítani a nem definiált mérőszámhoz',
    'ERR_STORE_FILE_MISSING' => 'Hiba: Nem találom a Store implementációs fájlt',

    'LBL_MONITOR_ID' => 'Figyelő ID',
    'LBL_USER_ID' => 'Felhasználói ID',
    'LBL_MODULE_NAME' => 'Modul neve',
    'LBL_ITEM_ID' => 'Tétel ID',
    'LBL_ITEM_SUMMARY' => 'Tétel összesítő',
    'LBL_ACTION' => 'Akció',
    'LBL_SESSION_ID' => 'Munkamenet ID',
    'LBL_BREADCRUMBSTACK_CREATED' => 'BreadCrumbStack lett generálva a felhasználó azonosítóhoz {0}',
    'LBL_VISIBLE' => 'Rekord látható',
    'LBL_DATE_LAST_ACTION' => 'Utolsó művelet időpontja',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'nincs előtte',
    'MSG_IS_MORE_THAN' => 'több, mint',
    'MSG_SHOULD_BE' => 'kell lennie',
    'MSG_OR_GREATER' => 'vagy nagyobb',

    'LBL_LIST' => 'Listázás',
    'LBL_CREATE_BUG' => 'Hibajegy létrehozása',

    'LBL_OBJECT_IMAGE' => 'objektum képe',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Dátum kiválasztása',

    'LBL_VALIDATE_RANGE' => 'kívül esik az érvényes tartományon',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Kérjük, válassza ki a kezdő és befejező időpontokat',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Kérjük, válassza ki a kezdő és a befejező tartomány részeit',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'All',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Hiba: a vektor száma nem egyezik a Bean paraméter vektor darabszámával.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Hiba: Hiányzik a modul hozzárendelési bejegyzése.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Hiba: Nem sikerült lekérdezni a {0} csatlakozó adatait. Előfordulhat, hogy a szolgáltatás jelenleg elérhetetlen, vagy lehet, hogy érvénytelen a konfigurációs beállításokat. Csatlakozó hibaüzenet jelenik meg: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'Az optimális élményhez használjon IIS / FastCGI api-t, és állítsa a fstcgi.logging -ot 0-ra a php.ini-ben. ',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Elnevezés',
    'LBL_COLLECTION_PRIMARY' => 'Primary',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Üres kötelező mező',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Felelős',
    'LBL_DESCRIPTION' => 'Üzenet tartalma',

    'LBL_YESTERDAY' => 'tegnap',
    'LBL_TODAY' => 'ma',
    'LBL_TOMORROW' => 'holnap',
    'LBL_NEXT_WEEK' => 'jövő héten',
    'LBL_NEXT_MONDAY' => 'jövő hétfőn',
    'LBL_NEXT_FRIDAY' => 'jövő pénteken',
    'LBL_TWO_WEEKS' => 'két hét',
    'LBL_NEXT_MONTH' => 'következő hónap',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'következő hónap első napján',
    'LBL_THREE_MONTHS' => 'három hónap',
    'LBL_SIXMONTHS' => 'hat hónap',
    'LBL_NEXT_YEAR' => 'jövőre',

    //Datetimecombo fields
    'LBL_HOURS' => 'Hours',
    'LBL_MINUTES' => 'Minutes',
    'LBL_MERIDIEM' => 'Dél',
    'LBL_DATE' => 'Dátum',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Automatikus frissítés',

    'LBL_DURATION_DAY' => 'nap',
    'LBL_DURATION_HOUR' => ' óra',
    'LBL_DURATION_MINUTE' => 'perc',
    'LBL_DURATION_DAYS' => 'napok',
    'LBL_DURATION_HOURS' => 'Időtartam órákban',
    'LBL_DURATION_MINUTES' => 'Időtartam percekben',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Válassza ki a hónapot',
    'LBL_ENTER_YEAR' => 'Adja meg az évet',
    'LBL_ENTER_VALID_YEAR' => 'Adjon meg egy érvényes évet',

    //File write error label
    'ERR_FILE_WRITE' => 'Hiba: Nem lehet írni a fájlt: {0}.  Kérem, ellenőrizze a rendszer és a web szerver engedélyeket.',
    'ERR_FILE_NOT_FOUND' => 'Hiba: Nem sikerült betölteni a fájlt: {0}.  Kérjük, ellenőrizze a rendszer és a web szerver engedélyeket.',

    'LBL_AND' => 'És',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Fájl a külső erőforráson',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Biztonság',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
"Ez egy minta, mely tartalmaz egy példafájlt"
"A fájl vesszővel tagolt .csv típusú, melyben idézőjelek a mező határolók."

"A fejléc-sor a legfelső sor a fájlban, és tartalmazzák a mezőcímkéket."

"Megjegyzés: az adatbázis nevét is lehet használni a fejlécsorban. Ez akkor hasznos, ha használ phpMyAdmin-t"
"Az Oszlopsorrend nem kritikus, mivel az importálási folyamat az adatokat a megfelelő mezőkbe a fejléc-sor alapján helyezi."


"Ezt a fájlt sablonként a következőképpen használhatja:" "1. távolítsa el a mintát az adatsorok közül" "2. Távolítsa el a súgószöveget, amely éppen most olvasott""3. Mentse saját adatait a megfelelő sorokba és oszlopokba""4. Mentse a fájlt egy elérhető helyre""5. Kattintson a Műveletek menü az alkalmazásban az import lehetőségre, és válassza ki a feltöltendő fájlt"
   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Nincsenek aktuális értesítések',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Hiba az üzenetek olvasottra állításakor',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Hiba az érték betöltésekor',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'Rendezett, csökkenő',
    'LBL_ALT_SORT_ASC' => 'Rendezett, növekvő',
    'LBL_ALT_SORT' => 'Sort',
    'LBL_ALT_SHOW_OPTIONS' => 'Beállítások megjelenítése',
    'LBL_ALT_HIDE_OPTIONS' => 'Beállítások elrejtése',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Kijelölt tétel áthelyezése a lista bal oldalára',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Kijelölt tétel áthelyezése a lista jobb oldalára',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Kijelölt tétel áthelyezése a lista tetejére',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Kijelölt tétel áthelyezése a lista aljára',
    'LBL_ALT_INFO' => 'Információk',
    'MSG_DUPLICATE' => 'Lehet, hogy a {0} bejegyzés amelyet létrehozna már létezik és a rekord {0} rekord ismétlődése lenne. Hasonló neveket tartalmazó {1} rekordok alább láthatóak.<br>Kattintson a létrehozás {1} gombra egy új {0} létrehozásához vagy válassza a meglévő {0}-t az alább felsoroltakból.',
    'MSG_SHOW_DUPLICATES' => 'Lehet, hogy a {0} bejegyzés amelyet létrehozna már létezik és a {0} rekord ismétlődése. Hasonló neveket tartalmazó {1} rekordok alább láthatóak. <br>Kattintson a mentésre az új {0} létrehozásához vagy a mégse gombra a modulhoz történő visszatéréshez a {0} rekord létrehozása nélkül.',
    'LBL_EMAIL_TITLE' => 'Email',
    'LBL_EMAIL_OPT_TITLE' => 'Leiratkozó emailcím',
    'LBL_EMAIL_INV_TITLE' => 'Érvénytelen e-mail cím',
    'LBL_EMAIL_PRIM_TITLE' => 'Megjelölés Elsődleges E-mail címként',
    'LBL_SELECT_ALL_TITLE' => 'Összes kijelölése',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Sor kijelölése',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'Hiba: Nem sikerült a feltöltés. Hibakód: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'Hiba: Nem sikerült a feltöltés. Hibakód: {0} - {1}. Az upload_maxsize  {2}',
    'UPLOAD_ERROR_HOME_TEXT' => 'Hiba: Nem sikerült a a feltöltés, kérjük forduljon a rendszergazdához segítségért.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Feltöltés ({0} bájt) meghaladta a megengedett maximális méretet: {1} bájt',
    'UPLOAD_REQUEST_ERROR' => 'Hiba történt. Kérjük, frissítse a lapot, és próbálja újra.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'Szerkesztés',
    'LBL_EDIT_BUTTON_TITLE' => 'Szerkesztés',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Duplicate',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Duplicate',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'd',
    'LBL_DELETE_BUTTON_LABEL' => 'Törlés',
    'LBL_DELETE_BUTTON_TITLE' => 'Törlés',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Csoportos művelet',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Művelet',
    'LBL_TOO_FEW_SELECTED' => 'Érvénytelen számú rekord került kiválasztásra. Legalább {min} sz. rekordot ki kell választania.',
    'LBL_TOO_MANY_SELECTED' => 'Érvénytelen számú rekord került kiválasztásra. Legfeljebb {max} sz. rekordot ki kell választania.',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'Minden rekord nem kiválasztható ehhez a művelethez. Kérjük válasszon egyéni rekordokat.',
    'LBL_MISSING_HANDLER_DATA' => 'Váratlan hiba. A kötegelt műveletek kezelőadatai hiányoznak a válaszból',
    'LBL_MISSING_HANDLER' => 'Váratlan hiba. Nincs kezelő rendelve a kiválasztott kötegelt művelethez',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'Váratlan hiba. Hiányzó kötegelt művelet útvonal',
    'LBL_ACTION_ERROR' => 'Váratlan hiba a művelet hívásakor',
    'LBL_BULK_ACTION_ERROR' => 'Váratlan hiba a kötegelt művelet hívásakor',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'Rekordok törlése sikeresen megtörtént',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'Biztos, hogy frissíteni szeretné a kiválasztott rekord(ok)at?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'Minden rekord sikeresen frissítve',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'Részlegesen sikeres. Néhány rekord frissítése nem futott le, kérem nézze meg a log-ot',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'Nincs frissítésre váró mező',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'Nincs frissítésre váró rekord',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_ACLS' => 'Elégtelen jogosultság, mentés művelet nem engedélyezett',
    'LBL_UNEXPECTED_ERROR' => 'Váratlan hiba. Nem tudtam végrehajtani a műveletet.',
    'LBL_RECORD_DELETE_SUCCESS' => 'Rekord törlése sikeresen megtörtént',
    'LBL_RECORD_DELETE_ALL_SUCCESS' => 'Rekordok törlése sikeresen megtörtént',
    'LBL_RECORD_SNOOZE_SUCCESS' => 'Értesítések szüneteltetve',
    'LBL_ERROR_SAVING' => 'Hiba történt a rekord mentésekor',
    'LBL_SAVE_BUTTON_KEY' => 'S',
    'LBL_SAVE_BUTTON_LABEL' => 'Save',
    'LBL_NEW_EM_SURVEY' => 'New Survey Email',
    'LBL_NEW_EM_TRANSACTIONAL' => 'New Transactional Email',
    'LBL_NEW_EM_MARKETING' => 'New Marketing Email',
    'LBL_NEW_SURVEY' => 'New Survey',
    'LBL_WEB_TO_LEAD' => 'New Web to Person Form',
    'LBL_TYPE' => 'Type',
    'LBL_DATE_START' => 'Kezdő dátum',
    'LBL_SEND_DATE' => 'Send Date',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Ütemezés',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Unable to unschedule as not scheduled',
    'LBL_SAVE_BUTTON_TITLE' => 'Save',
    'LBL_SAVE_CONTINUE_LABEL' => 'Save And Continue',
    'LBL_CANCEL_BUTTON_KEY' => 'l',
    'LBL_CANCEL_BUTTON_LABEL' => 'Cancel',
    'LBL_CANCEL_BUTTON_TITLE' => 'Cancel',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Éves bevétel accountonként',
    'PIPELINE_BY_SALES_STAGE' => 'Folyamat az értékesítési szakaszban',
    'LEADS_BY_SOURCE' => 'Leadek forrásonként',
    'LEADS_BY_STATUS' => 'Leadek állapot szerint',
    'ACCOUNT_TYPES_PER_MONTH' => 'Új accountok havonta',

    'ERR_CONNECTOR_NOT_ARRAY' => '{0} konektor tömb helytelenül van meghatározva, vagy üres, és nem használható.',
    'ERR_SUHOSIN' => 'Feltöltés stream le van tiltva, a Suhosin, kérjük adja hozzá a "feltöltés" suhosin.executor.include.whitelist (további információért lásd: crm.log)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Rossz válasz a kiszolgálótól',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Quote',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Eladási ár',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Manuális',
        '5' => 'Every 5 minutes',
        '15' => '15 percenként',
        '30' => '30 percenként',
        '60' => 'Óránként',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Az Emlékeztető üres vagy helytelen.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Az emlékeztető módját nem állította be (felugró (popup) vagy email).',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Az emlékeztetőhöz nem tartozik meghívott.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Az emlékeztető nem tartalmaz meghívottat, el szeretné távolítani az emlékeztetőt?',
    'LBL_DELETE_REMINDER' => 'Emlékeztető törlése',
    'LBL_OK' => 'Ok',
    'LBL_PROCEED' => 'Folytatás',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Válassza ki az oszlopokat',
    'LBL_COLUMN_CHOOSER' => 'Oszlopválasztó',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Módosítások mentése',
    'LBL_DISPLAYED' => 'Megjelenítve',
    'LBL_HIDDEN' => 'Rejtett',
    'ERR_EMPTY_COLUMNS_LIST' => 'Legalább egy elem szükséges',

    'LBL_FILTER_HEADER_TITLE' => 'Filter',

    'LBL_CATEGORY' => 'Category',
    'LBL_LIST_CATEGORY' => 'Category',
    'ERR_FACTOR_TPL_INVALID' => 'A másodlagos hitelesítési üzenet hibás, kérem lépjen kapcsolatba az adminisztrátorral.',
    'LBL_SUBTHEMES' => 'Stílus',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Hajnal',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Nap',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Szürkület',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Éjszaka',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Dél',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Piszkozat elvetése',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Ez a művelet törli ezt az emailt, biztos folytatja?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Kilépés dialógusablak',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'A dialógusablakot elhagyva valamennyi bevitt információ elveszik. Biztos folytatja?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Emailsablon alkalmazása',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Ez a művelet felülírja az email szövegtörzs és tárgy mezőit. Biztos folytatja?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Jóváhagyott feliratkozás',
    'LBL_OPT_IN_TITLE' => 'Feliratkozás',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Jóváhagyott feliratkozás időpontja',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Jóváhagyott feliratkozás beküldés ideje',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Jóváhagyott feliratkozás sikertelen megerősítés időpontja',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Jóváhagyott feliratkozás tokenje',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Az emailsablon nincs beállítva. Kérem állítsa be az email beállításoknál.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'A feliratkozáshoz (opt-in) szükség van az emailcím összekapcsolásához Account/Contact/Lead/Target modulokkal',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Nem örökülhető csoport',
    'LBL_PRIMARY_GROUP' => "Elsődleges csoport",

    // footer
    'LBL_SUITE_TOP' => 'Back to top',
    'LBL_SUITE_SUPERCHARGED' => 'SuiteCRM kiegészítéssel',
    'LBL_SUITE_POWERED_BY' => 'SugarCRM alapokon',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'Ez a program ingyenes szoftver; sokszorosíthatja és/vagy módosíthatja a  GNU Affero General Public License 3. változat szerint, melyet a Free Software Foundation jelentetett meg, beleértve a további licenszengedélyeket is, melyek a forráskód fejlécében találhatóak. ',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Új jelszó generálása',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Feliratkozás megerősítő email küldése',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Feliratkozás megerősítő email küldése csak Accounts/Contacts/Leads/Prospects részére',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Feliratkozás megerősítő email küldése letiltva, engedélyezze a Feliratkozás megerősítés opciót az Email Beállításokban vagy lépjen kapcsolatba rendszergazdájával.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Feliratkozás megerősítő email küldése sikertelen, mivel a Contact nem rendelkezik Elsődleges Email Címmel',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Feliratkozás megerősítő email küldése sikertelen',
    'LBL_CONFIRM_EMAIL_SENT' => 'Feliratkozás megerősítő email sikeresen elküldve',

    'LBL_SEND_TEST_EMAIL' => 'Send Test Email',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Please select the Email Addresses / User(s) and/or Target List(s) to send to.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'Email sent successfully',
    'LBL_PROSPECT_LIST_NAME' => 'Céllista',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'MEGJELENÍTETT',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'REJTETT',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Bezárás',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'Save Changes',
    'LBL_COLUMN_SELECTOR_MODAL_TITLE' => 'Válassza ki az oszlopokat',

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

$app_list_strings['moduleList']['Library'] = 'Könyvtár';
$app_list_strings['moduleList']['EmailAddresses'] = 'Email:';
$app_list_strings['project_priority_default'] = 'Medium';
$app_list_strings['project_priority_options'] = array(
    'High' => 'High',
    'Medium' => 'Medium',
    'Low' => 'Low',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Hozzájárulás',
    'contract' => 'Contract',
    'legal_obligation' => 'Jogi kötelezettség',
    'protection_of_interest' => 'Érdekeinek védelmében',
    'public_interest' => 'Közérdekű',
    'legitimate_interest' => 'Jogos érdek',
    'withdrawn' => 'Visszavonva',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Honlap',
    'phone' => 'Phone',
    'given_to_user' => 'Felhasználónak átadva',
    'email' => 'Email',
    'third_party' => 'Harmadik fél',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Knowledge Base';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'ABU DHABI',
    'ADEN' => 'ADEN',
    'AFGHANISTAN' => 'Afganisztán',
    'ALBANIA' => 'Albánia',
    'ALGERIA' => 'Algéria',
    'AMERICAN SAMOA' => 'AMERIKAI SZAMOA',
    'ANDORRA' => 'ANDORRA',
    'ANGOLA' => 'ANGOLA',
    'ANTARCTICA' => 'ANTARKTISZ',
    'ANTIGUA' => 'ANTIGUA',
    'ARGENTINA' => 'Argentína',
    'ARMENIA' => 'Örményország',
    'ARUBA' => 'ARUBA',
    'AUSTRALIA' => 'Ausztrália',
    'AUSTRIA' => 'Ausztria',
    'AZERBAIJAN' => 'Azerbajdzsán',
    'BAHAMAS' => 'BAHAMA-SZIGETEK',
    'BAHRAIN' => 'Bahrein',
    'BANGLADESH' => 'BANGLADES',
    'BARBADOS' => 'BARBADOS',
    'BELARUS' => 'Fehéroroszország',
    'BELGIUM' => 'Belgium',
    'BELIZE' => 'Belize',
    'BENIN' => 'BENIN',
    'BERMUDA' => 'BERMUDA',
    'BHUTAN' => 'BHUTÁN',
    'BOLIVIA' => 'Bolívia',
    'BOSNIA' => 'BOSZNIA',
    'BOTSWANA' => 'BOTSWANA',
    'BOUVET ISLAND' => 'BOUVET-SZIGET',
    'BRAZIL' => 'Brazília',
    'BRITISH ANTARCTICA TERRITORY' => 'BRIT ANTARKTISZ TERÜLETÉN',
    'BRITISH INDIAN OCEAN TERRITORY' => 'BRIT INDIAI-ÓCEÁNI TERÜLET',
    'BRITISH VIRGIN ISLANDS' => 'BRIT VIRGIN-SZIGETEK',
    'BRITISH WEST INDIES' => 'BRIT NYUGAT-INDIA',
    'BRUNEI' => 'BRUNEI',
    'BULGARIA' => 'Bulgária',
    'BURKINA FASO' => 'BURKINA FASO',
    'BURUNDI' => 'BURUNDI',
    'CAMBODIA' => 'KAMBODZSA',
    'CAMEROON' => 'KAMERUN',
    'CANADA' => 'Kanada',
    'CANAL ZONE' => 'CSATORNA ÖVEZET',
    'CANARY ISLAND' => 'KANÁRI-SZIGETEK',
    'CAPE VERDI ISLANDS' => 'CAPE VERDI SZIGETEK',
    'CAYMAN ISLANDS' => 'KAJMÁN-SZIGETEK',
    'CHAD' => 'CSÁD',
    'CHANNEL ISLAND UK' => 'CSATORNA-SZIGETEK, BRIT',
    'CHILE' => 'Chile',
    'CHINA' => 'KÍNA',
    'CHRISTMAS ISLAND' => 'KARÁCSONY-SZIGET',
    'COCOS (KEELING) ISLAND' => 'KÓKUSZ-SZIGET',
    'COLOMBIA' => 'Kolumbia',
    'COMORO ISLANDS' => 'COMORE-SZIGETEK',
    'CONGO' => 'KONGÓ',
    'CONGO KINSHASA' => 'KONGÓ-KINSHASA',
    'COOK ISLANDS' => 'COOK-SZIGETEK',
    'COSTA RICA' => 'Costa Rica',
    'CROATIA' => 'Horvátország',
    'CUBA' => 'KUBA',
    'CURACAO' => 'CURACAO',
    'CYPRUS' => 'CIPRUS',
    'CZECH REPUBLIC' => 'Cseh Köztársaság',
    'DAHOMEY' => 'DAHOMEY',
    'DENMARK' => 'Dánia',
    'DJIBOUTI' => 'DZSIBUTI',
    'DOMINICA' => 'DOMINIKA',
    'DOMINICAN REPUBLIC' => 'Dominikai Köztársaság',
    'DUBAI' => 'DUBAI',
    'ECUADOR' => 'Ecuador',
    'EGYPT' => 'Egyiptom',
    'EL SALVADOR' => 'El Salvador',
    'EQUATORIAL GUINEA' => 'EGYENLÍTŐI-GUINEA',
    'ESTONIA' => 'Észtország',
    'ETHIOPIA' => 'ETIÓPIA',
    'FAEROE ISLANDS' => 'FERÖER-SZIGETEK',
    'FALKLAND ISLANDS' => 'FALKLAND-SZIGETEK',
    'FIJI' => 'FIDZSI-SZIGETEK',
    'FINLAND' => 'Finnország',
    'FRANCE' => 'Franciaország',
    'FRENCH GUIANA' => 'FRANCIA GUYANA',
    'FRENCH POLYNESIA' => 'FRANCIA POLINÉZIA',
    'GABON' => 'GABON',
    'GAMBIA' => 'GAMBIA',
    'GEORGIA' => 'Grúzia',
    'GERMANY' => 'Németország',
    'GHANA' => 'GHÁNA',
    'GIBRALTAR' => 'GIBRALTÁR',
    'GREECE' => 'Görögország',
    'GREENLAND' => 'GRÖNLAND',
    'GUADELOUPE' => 'GUADELOUPE',
    'GUAM' => 'GUAM',
    'GUATEMALA' => 'Guatemala',
    'GUINEA' => 'GUINEA',
    'GUYANA' => 'GUYANA',
    'HAITI' => 'HAITI',
    'HONDURAS' => 'Honduras',
    'HONG KONG' => 'HONG KONG',
    'HUNGARY' => 'Magyarország',
    'ICELAND' => 'Izland',
    'IFNI' => 'IFNI',
    'INDIA' => 'India',
    'INDONESIA' => 'Indonézia',
    'IRAN' => 'Irán',
    'IRAQ' => 'Irak',
    'IRELAND' => 'Írország',
    'ISRAEL' => 'Izrael',
    'ITALY' => 'Olaszország',
    'IVORY COAST' => 'ELEFÁNTCSONTPART',
    'JAMAICA' => 'Jamaica',
    'JAPAN' => 'Japán',
    'JORDAN' => 'Jordánia',
    'KAZAKHSTAN' => 'Kazahsztán',
    'KENYA' => 'Kenya',
    'KOREA' => 'Korea',
    'KOREA, SOUTH' => 'DÉL-KOREA',
    'KUWAIT' => 'Kuvait',
    'KYRGYZSTAN' => 'Kirgizisztán',
    'LAOS' => 'LAOSZ',
    'LATVIA' => 'Lettország',
    'LEBANON' => 'Libanon',
    'LEEWARD ISLANDS' => 'LEEWARD-SZIGETEK',
    'LESOTHO' => 'LESOTHO',
    'LIBYA' => 'Líbia',
    'LIECHTENSTEIN' => 'Liechtenstein',
    'LITHUANIA' => 'Litvánia',
    'LUXEMBOURG' => 'Luxemburg',
    'MACAO' => 'MAKAÓ',
    'MACEDONIA' => 'MACEDÓNIA',
    'MADAGASCAR' => 'MADAGASZKÁR',
    'MALAWI' => 'MALAWI',
    'MALAYSIA' => 'Malajzia',
    'MALDIVES' => 'MALDÍV-SZIGETEK',
    'MALI' => 'MALI',
    'MALTA' => 'Málta',
    'MARTINIQUE' => 'MARTINIQUE',
    'MAURITANIA' => 'MAURITÁNIA',
    'MAURITIUS' => 'MAURITIUS',
    'MELANESIA' => 'MELANÉZIA',
    'MEXICO' => 'Mexikó',
    'MOLDOVIA' => 'MOLDOVIA',
    'MONACO' => 'MONACO',
    'MONGOLIA' => 'Mongólia',
    'MOROCCO' => 'Marokkó',
    'MOZAMBIQUE' => 'MOZAMBIK',
    'MYANAMAR' => 'MYANAMAR',
    'NAMIBIA' => 'NAMÍBIA',
    'NEPAL' => 'Nepál',
    'NETHERLANDS' => 'HOLLANDIA',
    'NETHERLANDS ANTILLES' => 'HOLLAND ANTILLÁK',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'HOLLAND ANTILLÁK SEMLEGES ZÓNA',
    'NEW CALADONIA' => 'ÚJ CALADONIA',
    'NEW HEBRIDES' => 'ÚJ-HEBRIDÁK',
    'NEW ZEALAND' => 'Új-Zéland',
    'NICARAGUA' => 'Nicaragua',
    'NIGER' => 'NIGER',
    'NIGERIA' => 'NIGÉRIA',
    'NORFOLK ISLAND' => 'NORFOLK-SZIGET',
    'NORWAY' => 'Norvégia',
    'OMAN' => 'Omán',
    'OTHER' => 'OTHER',
    'PACIFIC ISLAND' => 'CSENDES-ÓCEÁNI SZIGET',
    'PAKISTAN' => 'PAKISZTÁN',
    'PANAMA' => 'Panama',
    'PAPUA NEW GUINEA' => 'PÁPUA ÚJ-GUINEA',
    'PARAGUAY' => 'Paraguay',
    'PERU' => 'Peru',
    'PHILIPPINES' => 'FÜLÖP-SZIGETEK',
    'POLAND' => 'Lengyelország',
    'PORTUGAL' => 'Portugália',
    'PORTUGUESE TIMOR' => 'KELET-TIMOR',
    'PUERTO RICO' => 'Puerto Rico',
    'QATAR' => 'Katar',
    'REPUBLIC OF BELARUS' => 'A BELARUSZ KÖZTÁRSASÁG',
    'REPUBLIC OF SOUTH AFRICA' => 'A DÉL-AFRIKAI KÖZTÁRSASÁG',
    'REUNION' => 'REUNION',
    'ROMANIA' => 'Románia',
    'RUSSIA' => 'Oroszország',
    'RWANDA' => 'RUANDA',
    'RYUKYU ISLANDS' => 'RYUKYU-SZIGETEK',
    'SABAH' => 'SABAH',
    'SAN MARINO' => 'SAN MARINO',
    'SAUDI ARABIA' => 'Szaúd-Arábia',
    'SENEGAL' => 'SZENEGÁL',
    'SERBIA' => 'Szerbia',
    'SEYCHELLES' => 'SEYCHELLE-SZIGETEK',
    'SIERRA LEONE' => 'SIERRA LEONE-I',
    'SINGAPORE' => 'Szingapúr',
    'SLOVAKIA' => 'Szlovákia',
    'SLOVENIA' => 'Szlovénia',
    'SOMALILIAND' => 'SOMALILIAND',
    'SOUTH AFRICA' => 'Dél-Afrika',
    'SOUTH YEMEN' => 'DÉL-JEMEN',
    'SPAIN' => 'Spanyolország',
    'SPANISH SAHARA' => 'SPANYOL SZAHARA',
    'SRI LANKA' => 'SRÍ LANKA',
    'ST. KITTS AND NEVIS' => 'ST. KITTS ÉS NEVIS',
    'ST. LUCIA' => 'ST. LUCIA',
    'SUDAN' => 'SZUDÁN',
    'SURINAM' => 'SURINAMEI',
    'SW AFRICA' => 'SW AFRIKA',
    'SWAZILAND' => 'SZVÁZIFÖLD',
    'SWEDEN' => 'Svédország',
    'SWITZERLAND' => 'Svájc',
    'SYRIA' => 'Szíria',
    'TAIWAN' => 'Tajvan',
    'TAJIKISTAN' => 'TÁDZSIKISZTÁN',
    'TANZANIA' => 'TANZÁNIA',
    'THAILAND' => 'Thaiföld',
    'TONGA' => 'TONGA',
    'TRINIDAD' => 'TRINIDAD',
    'TUNISIA' => 'Tunézia',
    'TURKEY' => 'Törökország',
    'UGANDA' => 'UGANDA',
    'UKRAINE' => 'Ukrajna',
    'UNITED ARAB EMIRATES' => 'EGYESÜLT ARAB EMÍRSÉGEK',
    'UNITED KINGDOM' => 'Egyesült Királyság',
    'URUGUAY' => 'Uruguay',
    'US PACIFIC ISLAND' => 'AMERIKAI CSENDES-ÓCEÁNI SZIGET',
    'US VIRGIN ISLANDS' => 'AMERIKAI VIRGIN-SZIGETEK',
    'USA' => 'AMERIKAI EGYESÜLT ÁLLAMOK',
    'UZBEKISTAN' => 'Üzbegisztán',
    'VANUATU' => 'VANUATU',
    'VATICAN CITY' => 'VATIKÁN',
    'VENEZUELA' => 'Venezuela',
    'VIETNAM' => 'VIETNAM',
    'WAKE ISLAND' => 'WAKE-SZIGET',
    'WEST INDIES' => 'NYUGAT-INDIA',
    'WESTERN SAHARA' => 'NYUGAT-SZAHARA',
    'YEMEN' => 'Jemen',
    'ZAIRE' => 'ZAIRE',
    'ZAMBIA' => 'ZAMBIA',
    'ZIMBABWE' => 'Zimbabwe',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'NAGY-5 (tajvani és Hong Kong)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS cirill betűs)',
    'CP1252' => 'CP1252 (MS Nyugat európai & U.S.)',
    'EUC-CN' => 'EUC-CN (egyszerűsített kínai GB2312)',
    'EUC-JP' => 'EUC-JP (Japán Unix)',
    'EUC-KR' => 'EUC-KR (koreai)',
    'EUC-TW' => 'EUC-TW (tajvani)',
    'ISO-2022-JP' => 'ISO-2022-JP (Japán)',
    'ISO-2022-KR' => 'ISO-2022-KR (koreai)',
    'ISO-8859-1' => 'ISO-8859-1 (Nyugat-európai és amerikai)',
    'ISO-8859-2' => 'ISO-8859-2 (Közép- és kelet-európai)',
    'ISO-8859-3' => 'ISO-8859-3 (Latin 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Latin 4)',
    'ISO-8859-5' => 'ISO-8859-5 (cirill betűs)',
    'ISO-8859-6' => 'ISO-8859-6 (arab)',
    'ISO-8859-7' => 'ISO-8859-7 (görög)',
    'ISO-8859-8' => 'ISO-8859-8 (héber)',
    'ISO-8859-9' => 'ISO-8859-9 (Latin-5)',
    'ISO-8859-10' => 'ISO-8859-10 (Latin 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Latin 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Latin 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Latin 9)',
    'KOI8-R' => 'KOI8-R (cirill betűs orosz)',
    'KOI8-U' => 'KOI8-U (cirill ukrán)',
    'SJIS' => 'SJIS (MS Japán)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'Afrika/Algír',
    'Africa/Luanda' => 'Afrika/Luanda',
    'Africa/Porto-Novo' => 'Afrika/Porto-Novo',
    'Africa/Gaborone' => 'Afrika/Gaborone',
    'Africa/Ouagadougou' => 'Afrika/Ouagadougou',
    'Africa/Bujumbura' => 'Afrika/Bujumbura',
    'Africa/Douala' => 'Afrika/Douala',
    'Atlantic/Cape_Verde' => 'Atlanti-óceán/Cape Verde',
    'Africa/Bangui' => 'Afrika/Bangui',
    'Africa/Ndjamena' => 'Afrika/Ndjamena',
    'Indian/Comoro' => 'Indiai-óceán/Comoro',
    'Africa/Kinshasa' => 'Afrika/Kinshasa',
    'Africa/Lubumbashi' => 'Afrika/Lubumbashi',
    'Africa/Brazzaville' => 'Afrika/Brazzaville',
    'Africa/Abidjan' => 'Afrika/Abidjan',
    'Africa/Djibouti' => 'Afrika/Dzsibuti',
    'Africa/Cairo' => 'Afrika/Kairó',
    'Africa/Malabo' => 'Afrika/Malabo',
    'Africa/Asmera' => 'Afrika/Asmera',
    'Africa/Addis_Ababa' => 'Afrika/Addis Ababa',
    'Africa/Libreville' => 'Afrika/Libreville',
    'Africa/Banjul' => 'Afrika/Banjul',
    'Africa/Accra' => 'Afrika/Accra',
    'Africa/Conakry' => 'Afrika/Conakry',
    'Africa/Bissau' => 'Afrika/Bissau',
    'Africa/Nairobi' => 'Afrika/Nairobi',
    'Africa/Maseru' => 'Afrika/Maseru',
    'Africa/Monrovia' => 'Afrika/Monrovia',
    'Africa/Tripoli' => 'Afrika/Tripoli',
    'Indian/Antananarivo' => 'Indiai-óceán/Antananarivo',
    'Africa/Blantyre' => 'Afrika/Blantyre',
    'Africa/Bamako' => 'Afrika/Bamako',
    'Africa/Nouakchott' => 'Afrika/Nouakchott',
    'Indian/Mauritius' => 'Indiai-óceán/Mauritius',
    'Indian/Mayotte' => 'Indiai-óceán/Mayotte',
    'Africa/Casablanca' => 'Afrika/Casablanca',
    'Africa/El_Aaiun' => 'Afrika/El_Aaiun',
    'Africa/Maputo' => 'Afrika/Maputo',
    'Africa/Windhoek' => 'Afrika/Windhoek',
    'Africa/Niamey' => 'Afrika/Niamey',
    'Africa/Lagos' => 'Afrika/Lagos',
    'Indian/Reunion' => 'Indiai-óceán/Reunion',
    'Africa/Kigali' => 'Afrika/Kigali',
    'Atlantic/St_Helena' => 'Atlanti-óceán/St_Helena',
    'Africa/Sao_Tome' => 'Afrika/Sao_Tome',
    'Africa/Dakar' => 'Afrika/Dakar',
    'Indian/Mahe' => 'Indiai-óceán/Mahe',
    'Africa/Freetown' => 'Afrika/Freetown',
    'Africa/Mogadishu' => 'Afrika/Mogadishu',
    'Africa/Johannesburg' => 'Afrika/Johannesburg',
    'Africa/Khartoum' => 'Afrika/Khartoum',
    'Africa/Mbabane' => 'Afrika/Mbabane',
    'Africa/Dar_es_Salaam' => 'Afrika/Dar_es_Salaam',
    'Africa/Lome' => 'Afrika/Lome',
    'Africa/Tunis' => 'Afrika/Tunis',
    'Africa/Kampala' => 'Afrika/Kampala',
    'Africa/Lusaka' => 'Afrika/Lusaka',
    'Africa/Harare' => 'Afrika/Harare',
    'Antarctica/Casey' => 'Antarktisz/Casey',
    'Antarctica/Davis' => 'Antarktisz/Davis',
    'Antarctica/Mawson' => 'Antarktisz/Mawson',
    'Indian/Kerguelen' => 'Indiai-óceán/Kerguelen',
    'Antarctica/DumontDUrville' => 'Antarktisz/DumontDUrville',
    'Antarctica/Syowa' => 'Antarktisz/Syowa',
    'Antarctica/Vostok' => 'Antarktisz/Vosztok',
    'Antarctica/Rothera' => 'Antarktisz/Rothera',
    'Antarctica/Palmer' => 'Antarktisz/Palmer',
    'Antarctica/McMurdo' => 'Antarktisz/McMurdo',
    'Asia/Kabul' => 'Ázsia/Kabul',
    'Asia/Yerevan' => 'Ázsia/Jereván',
    'Asia/Baku' => 'Ázsia/Baku',
    'Asia/Bahrain' => 'Ázsia/Bahrain',
    'Asia/Dhaka' => 'Ázsia/Dhaka',
    'Asia/Thimphu' => 'Ázsia/Thimphu',
    'Indian/Chagos' => 'Indiai-óceán/Chagos',
    'Asia/Brunei' => 'Ázsia/Brunei',
    'Asia/Rangoon' => 'Ázsia/Rangoon',
    'Asia/Phnom_Penh' => 'Ázsia/Phnom_Penh',
    'Asia/Beijing' => 'Ázsia/Peking',
    'Asia/Harbin' => 'Ázsia/Harbin',
    'Asia/Shanghai' => 'Ázsia/Sanghaj',
    'Asia/Chongqing' => 'Ázsia/Sanghaj',
    'Asia/Urumqi' => 'Ázsia/Urumqi',
    'Asia/Kashgar' => 'Ázsia/Kashgar',
    'Asia/Hong_Kong' => 'Ázsia/Hong_Kong',
    'Asia/Taipei' => 'Ázsia/Taipei',
    'Asia/Macau' => 'Ázsia/Makaó',
    'Asia/Nicosia' => 'Ázsia/Nicosia',
    'Asia/Tbilisi' => 'Ázsia/Tbiliszi',
    'Asia/Dili' => 'Ázsia/Dili',
    'Asia/Calcutta' => 'Ázsia/Calcutta',
    'Asia/Jakarta' => 'Ázsia/Jakarta',
    'Asia/Pontianak' => 'Ázsia/Pontianak',
    'Asia/Makassar' => 'Ázsia/Makassar',
    'Asia/Jayapura' => 'Ázsia/Jayapura',
    'Asia/Tehran' => 'Ázsia/Teherán',
    'Asia/Baghdad' => 'Ázsia/Bagdad',
    'Asia/Jerusalem' => 'Ázsia/Jeruzsálem',
    'Asia/Tokyo' => 'Ázsia/Tokió',
    'Asia/Amman' => 'Ázsia/Amman',
    'Asia/Almaty' => 'Ázsia/Almaty',
    'Asia/Qyzylorda' => 'Ázsia/Qyzylorda',
    'Asia/Aqtobe' => 'Ázsia/Aqtobe',
    'Asia/Aqtau' => 'Ázsia/Aktau',
    'Asia/Oral' => 'Ázsia/Oral',
    'Asia/Bishkek' => 'Ázsia/Bishkek',
    'Asia/Seoul' => 'Ázsia/Szöul',
    'Asia/Pyongyang' => 'Ázsia/Pyongyang',
    'Asia/Kuwait' => 'Ázsia/Kuvait',
    'Asia/Vientiane' => 'Ázsia/Vientiane',
    'Asia/Beirut' => 'Ázsia/Bejrút',
    'Asia/Kuala_Lumpur' => 'Ázsia/Kuala_Lumpur',
    'Asia/Kuching' => 'Ázsia/Kuching',
    'Indian/Maldives' => 'Indiai-óceán/Maldív-szigetek',
    'Asia/Hovd' => 'Ázsia/Hovd',
    'Asia/Ulaanbaatar' => 'Ázsia/Ulánbátor',
    'Asia/Choibalsan' => 'Ázsia/Csojbalszan',
    'Asia/Katmandu' => 'Ázsia/Katmandu',
    'Asia/Muscat' => 'Ázsia/Muscat',
    'Asia/Karachi' => 'Ázsia/Karachi',
    'Asia/Gaza' => 'Ázsia/Gáza',
    'Asia/Manila' => 'Ázsia/Manila',
    'Asia/Qatar' => 'Ázsia/Katar',
    'Asia/Riyadh' => 'Ázsia/Rijád',
    'Asia/Singapore' => 'Ázsia/Szingapúr',
    'Asia/Colombo' => 'Ázsia/Colombo',
    'Asia/Damascus' => 'Ázsia/Damaszkusz',
    'Asia/Dushanbe' => 'Ázsia/Dusanbe',
    'Asia/Bangkok' => 'Ázsia/Bangkok',
    'Asia/Ashgabat' => 'Ázsia/Ashgabat',
    'Asia/Dubai' => 'Ázsia/Dubai',
    'Asia/Samarkand' => 'Ázsia/Szamarkand',
    'Asia/Tashkent' => 'Ázsia/Taskent',
    'Asia/Saigon' => 'Ázsia/Saigon',
    'Asia/Aden' => 'Ázsia/Aden',
    'Australia/Darwin' => 'Ausztrália/Darwin',
    'Australia/Perth' => 'Ausztrália/Perth',
    'Australia/Brisbane' => 'Ausztrália/Brisbane',
    'Australia/Lindeman' => 'Ausztrália/Lindeman',
    'Australia/Adelaide' => 'Ausztrália/Adelaide',
    'Australia/Hobart' => 'Ausztrália/Hobart',
    'Australia/Currie' => 'Ausztrália/Currie',
    'Australia/Melbourne' => 'Ausztrália/Melbourne',
    'Australia/Sydney' => 'Ausztrália/Sydney',
    'Australia/Broken_Hill' => 'Ausztrália/Broken_Hill',
    'Indian/Christmas' => 'Indiai-óceán/Karácsony',
    'Pacific/Rarotonga' => 'Csendes-óceán/Rarotonga',
    'Indian/Cocos' => 'Indiai-óceán/Cocos',
    'Pacific/Fiji' => 'Csendes-óceán/Fidzsi-szigetek',
    'Pacific/Gambier' => 'Csendes-óceán/Gambier',
    'Pacific/Marquesas' => 'Csendes-óceán/Marquesas',
    'Pacific/Tahiti' => 'Csendes-óceán/Tahiti',
    'Pacific/Guam' => 'Csendes-óceán/Guam',
    'Pacific/Tarawa' => 'Csendes-óceán/Tarawa',
    'Pacific/Enderbury' => 'Csendes-óceán/Enderbury',
    'Pacific/Kiritimati' => 'Csendes-óceán/Kiritimati',
    'Pacific/Saipan' => 'Csendes-óceán/Saipan',
    'Pacific/Majuro' => 'Csendes-óceán/Majuro',
    'Pacific/Kwajalein' => 'Csendes-óceán/Kwajalein',
    'Pacific/Truk' => 'Csendes-óceán/Truk',
    'Pacific/Pohnpei' => 'Csendes-óceáni/Pohnpei',
    'Pacific/Kosrae' => 'Csendes-óceán/Kosrae',
    'Pacific/Nauru' => 'Csendes-óceán/Nauru',
    'Pacific/Noumea' => 'Csendes-óceán/Noumea',
    'Pacific/Auckland' => 'Csendes-óceán/Auckland',
    'Pacific/Chatham' => 'Csendes-óceán/Chatham',
    'Pacific/Niue' => 'Csendes-óceán/Niue',
    'Pacific/Norfolk' => 'Csendes-óceán/Norfolk',
    'Pacific/Palau' => 'Csendes-óceán/Palau',
    'Pacific/Port_Moresby' => 'Csendes-óceán/Port_Moresby',
    'Pacific/Pitcairn' => 'Csendes-óceán/Pitcairn',
    'Pacific/Pago_Pago' => 'Csendes-óceán/Pago_Pago',
    'Pacific/Apia' => 'Csendes-óceán/Apia',
    'Pacific/Guadalcanal' => 'Csendes-óceán/Guadalcanal',
    'Pacific/Fakaofo' => 'Csendes-óceán/Fakaofo',
    'Pacific/Tongatapu' => 'Csendes-óceán/Tongatapu',
    'Pacific/Funafuti' => 'Csendes-óceán/Funafuti',
    'Pacific/Johnston' => 'Csendes-óceán/Johnston',
    'Pacific/Midway' => 'Csendes-óceán/Midway',
    'Pacific/Wake' => 'Csendes-óceán/Wake',
    'Pacific/Efate' => 'Csendes-óceán/Efate',
    'Pacific/Wallis' => 'Csendes-óceán/Wallis',
    'Europe/London' => 'Európa/London',
    'Europe/Dublin' => 'Európa/Dublin',
    'WET' => 'WET',
    'CET' => 'CET',
    'MET' => 'MET',
    'EET' => 'Számított levegőben töltött idő',
    'Europe/Tirane' => 'Európa/Tirana',
    'Europe/Andorra' => 'Európa/Andorra',
    'Europe/Vienna' => 'Európa/Bécs',
    'Europe/Minsk' => 'Európa/Minszk',
    'Europe/Brussels' => 'Európa/Brüsszel',
    'Europe/Sofia' => 'Európa/Szófia',
    'Europe/Prague' => 'Európa/Prága',
    'Europe/Copenhagen' => 'Európa/Koppenhága',
    'Atlantic/Faeroe' => 'Atlanti-óceán/Feröer-',
    'America/Danmarkshavn' => 'Amerika/Danmarkshavn',
    'America/Scoresbysund' => 'Amerika/Scoresbysund',
    'America/Godthab' => 'Amerika/Godthab',
    'America/Thule' => 'Amerika/Thule',
    'Europe/Tallinn' => 'Európa/Tallin',
    'Europe/Helsinki' => 'Európa/Helsinki',
    'Europe/Paris' => 'Európa/Párizs',
    'Europe/Berlin' => 'Európa/Berlin',
    'Europe/Gibraltar' => 'Európa/Gibraltár',
    'Europe/Athens' => 'Európa/Athén',
    'Europe/Budapest' => 'Európa/Budapest',
    'Atlantic/Reykjavik' => 'Atlanti-óceán/Reykjavik',
    'Europe/Rome' => 'Európa/Róma',
    'Europe/Riga' => 'Európa/Riga',
    'Europe/Vaduz' => 'Európa/Vaduz',
    'Europe/Vilnius' => 'Európa/Vilnius',
    'Europe/Luxembourg' => 'Európa/Luxemburg',
    'Europe/Malta' => 'Európa/Málta',
    'Europe/Chisinau' => 'Európa/Chisinau',
    'Europe/Monaco' => 'Európa/Monaco',
    'Europe/Amsterdam' => 'Európa/Amszterdam',
    'Europe/Oslo' => 'Európa/Oslo',
    'Europe/Warsaw' => 'Európa/Varsó',
    'Europe/Lisbon' => 'Európa/Liszabon',
    'Atlantic/Azores' => 'Atlanti-óceán/Azori-szigetek',
    'Atlantic/Madeira' => 'Atlanti-óceán/Madeira',
    'Europe/Bucharest' => 'Európa/Bukarest',
    'Europe/Kaliningrad' => 'Európa/Kalinyingrád',
    'Europe/Moscow' => 'Európa/Moszkva',
    'Europe/Samara' => 'Európa/Samara',
    'Asia/Yekaterinburg' => 'Ázsia/Jekatyerinburg',
    'Asia/Omsk' => 'Ázsia/Omszk',
    'Asia/Novosibirsk' => 'Ázsia/Novoszibirszk',
    'Asia/Krasnoyarsk' => 'Ázsia/Krasznojarszk',
    'Asia/Irkutsk' => 'Ázsia/Irkutszk',
    'Asia/Yakutsk' => 'Ázsia/Jakutszk',
    'Asia/Vladivostok' => 'Ázsia/Vlagyivosztok',
    'Asia/Sakhalin' => 'Ázsia/Szahalin',
    'Asia/Magadan' => 'Ázsia/Magadan',
    'Asia/Kamchatka' => 'Ázsia/Kamcsatka',
    'Asia/Anadyr' => 'Ázsia/Anadir',
    'Europe/Belgrade' => 'Európa/Belgrád',
    'Europe/Madrid' => 'Európa/Madrid',
    'Africa/Ceuta' => 'Afrika/Ceuta',
    'Atlantic/Canary' => 'Atlanti-óceán/Kanári-szigetek',
    'Europe/Stockholm' => 'Európa/Stckholm',
    'Europe/Zurich' => 'Európa/Zürich',
    'Europe/Istanbul' => 'Európa/Isztambul',
    'Europe/Kiev' => 'Európa/Kijev',
    'Europe/Uzhgorod' => 'Európa/Ungvár',
    'Europe/Zaporozhye' => 'Európa/Zaporozsje',
    'Europe/Simferopol' => 'Európa/Szimferopol',
    'America/New_York' => 'Amerika/New-York',
    'America/Chicago' => 'Amerika/Chicago',
    'America/North_Dakota/Center' => 'Amerika/North_Dakota/központ',
    'America/Denver' => 'Amerika/Denver',
    'America/Los_Angeles' => 'Amerika/Los-Angeles',
    'America/Juneau' => 'Amerika/Juneau',
    'America/Yakutat' => 'Amerika/Yakutat',
    'America/Anchorage' => 'Amerika/Anchorage',
    'America/Nome' => 'Amerika/Nome',
    'America/Adak' => 'Amerika/Adak',
    'Pacific/Honolulu' => 'Csendes-óceán/Honolulu',
    'America/Phoenix' => 'Amerika/Phoenix',
    'America/Boise' => 'Amerika/Boise',
    'America/Indiana/Indianapolis' => 'Amerika/Indiana/Indianapolis',
    'America/Indiana/Marengo' => 'Amerika/Indiana/Marengo',
    'America/Indiana/Knox' => 'Amerika/Indiana/Knox',
    'America/Indiana/Vevay' => 'Amerika/Indiana/Vevay',
    'America/Kentucky/Louisville' => 'Amerika/Kentucky/Louisville',
    'America/Kentucky/Monticello' => 'Amerika/Kentucky/Monticello',
    'America/Detroit' => 'Amerika/Detroit',
    'America/Menominee' => 'Amerika/Menominee',
    'America/St_Johns' => 'Amerika/St_Johns',
    'America/Goose_Bay' => 'Amerika/Goose_Bay',
    'America/Halifax' => 'Amerika/Halifax',
    'America/Glace_Bay' => 'Amerika/Glace_Bay',
    'America/Montreal' => 'Amerika/Montreal',
    'America/Toronto' => 'Amerika/Toronto',
    'America/Thunder_Bay' => 'Amerika/Thunder_Bay',
    'America/Nipigon' => 'Amerika/Nipigon',
    'America/Rainy_River' => 'Amerika/Rainy_River',
    'America/Winnipeg' => 'Amerika/Winnipeg',
    'America/Regina' => 'Amerika/Regina',
    'America/Swift_Current' => 'Amerika/Swift_Current',
    'America/Edmonton' => 'Amerika/Edmonton',
    'America/Vancouver' => 'Amerika/Vancouver',
    'America/Dawson_Creek' => 'Amerika/Dawson_Creek',
    'America/Pangnirtung' => 'Amerika/Pangnirtung',
    'America/Iqaluit' => 'Amerika/Iqaluit',
    'America/Coral_Harbour' => 'Amerika/Coral_Harbour',
    'America/Rankin_Inlet' => 'Amerika/Rankin_Inlet',
    'America/Cambridge_Bay' => 'Amerika/Cambridge_Bay',
    'America/Yellowknife' => 'Amerika/Yellowknife',
    'America/Inuvik' => 'Amerika/Inuvik',
    'America/Whitehorse' => 'Amerika/Whitehorse',
    'America/Dawson' => 'Amerika/Dawson',
    'America/Cancun' => 'Amerika/Cancun',
    'America/Merida' => 'Amerika/Merida',
    'America/Monterrey' => 'Amerika/Monterrey',
    'America/Mexico_City' => 'Amerika/Mexico_City',
    'America/Chihuahua' => 'Amerika/Chihuahua',
    'America/Hermosillo' => 'Amerika/Hermosillo',
    'America/Mazatlan' => 'Amerika/Mazatlan',
    'America/Tijuana' => 'Amerika/Tijuana',
    'America/Anguilla' => 'Amerika/Anguilla',
    'America/Antigua' => 'Amerika/Antigua',
    'America/Nassau' => 'Amerika/Nassau',
    'America/Barbados' => 'Amerika/Barbados',
    'America/Belize' => 'Amerika/Belize',
    'Atlantic/Bermuda' => 'Atlanti-óceán/Bermuda',
    'America/Cayman' => 'Amerika/Cayman',
    'America/Costa_Rica' => 'Amerika/Costa_Rica',
    'America/Havana' => 'Amerika/Havanna',
    'America/Dominica' => 'Amerika/Dominika',
    'America/Santo_Domingo' => 'Amerika/Santo_Domingo',
    'America/El_Salvador' => 'Amerika/El_Salvador',
    'America/Grenada' => 'Amerika/Grenada',
    'America/Guadeloupe' => 'Amerika/Guadeloupe',
    'America/Guatemala' => 'Amerika/Guatemala',
    'America/Port-au-Prince' => 'Amerika/Port-au-Prince',
    'America/Tegucigalpa' => 'Amerika/Tegucigalpa',
    'America/Jamaica' => 'Amerika/Jamaica',
    'America/Martinique' => 'Amerika/Martinique',
    'America/Montserrat' => 'Amerika/Montserrat',
    'America/Managua' => 'Amerika/Managua',
    'America/Panama' => 'Amerika/Panama',
    'America/Puerto_Rico' => 'Amerika/Puerto_Rico',
    'America/St_Kitts' => 'Amerika/St_Kitts',
    'America/St_Lucia' => 'Amerika/St_Lucia',
    'America/Miquelon' => 'Amerika/Miquelon',
    'America/St_Vincent' => 'Amerika/St_Vincent',
    'America/Grand_Turk' => 'Amerika/Grand_Turk',
    'America/Tortola' => 'Amerika/Tortola',
    'America/St_Thomas' => 'Amerika/St_Thomas',
    'America/Argentina/Buenos_Aires' => 'Amerika/Argentína/Buenos_Aires',
    'America/Argentina/Cordoba' => 'Amerika/Argentína/Cordoba',
    'America/Argentina/Tucuman' => 'Amerika/Argentína/Tucuman',
    'America/Argentina/La_Rioja' => 'Amerika/Argentína/La_Rioja',
    'America/Argentina/San_Juan' => 'Amerika/Argentína/San_Juan',
    'America/Argentina/Jujuy' => 'Amerika/Argentína/Jujuy',
    'America/Argentina/Catamarca' => 'Amerika/Argentína/Catamarca',
    'America/Argentina/Mendoza' => 'Amerika/Argentína/Mendoza',
    'America/Argentina/Rio_Gallegos' => 'Amerika/Argentína/Rio_Gallegos',
    'America/Argentina/Ushuaia' => 'Amerika/Argentína/Ushuaia',
    'America/Aruba' => 'Amerika/Aruba',
    'America/La_Paz' => 'Amerika/La_Paz',
    'America/Noronha' => 'Amerika/Noronha',
    'America/Belem' => 'Amerika/Belem',
    'America/Fortaleza' => 'Amerika/Fortaleza',
    'America/Recife' => 'Amerika/Recife',
    'America/Araguaina' => 'Amerika/Araguaina',
    'America/Maceio' => 'Amerika/Maceio',
    'America/Bahia' => 'Amerika/Bahia',
    'America/Sao_Paulo' => 'Amerika/Sao_Paulo',
    'America/Campo_Grande' => 'Amerika/Campo_Grande',
    'America/Cuiaba' => 'Amerika/Cuiaba',
    'America/Porto_Velho' => 'Amerika/Porto_Velho',
    'America/Boa_Vista' => 'Amerika/Boa_Vista',
    'America/Manaus' => 'Amerika/Manaus',
    'America/Eirunepe' => 'Amerika/Manaus',
    'America/Rio_Branco' => 'Amerika/Rio_Branco',
    'America/Santiago' => 'Amerika/Santiago',
    'Pacific/Easter' => 'Csendes-óceán/Húsvét',
    'America/Bogota' => 'Amerika/Bogota',
    'America/Curacao' => 'Amerika/Curacao',
    'America/Guayaquil' => 'Amerika/Guayaquil',
    'Pacific/Galapagos' => 'Csendes-óceán/Galapagos',
    'Atlantic/Stanley' => 'Atlanti-óceán/Stanley',
    'America/Cayenne' => 'Amerika/Cayenne',
    'America/Guyana' => 'Amerika/Guyana',
    'America/Asuncion' => 'Amerika/Asuncion',
    'America/Lima' => 'Amerika/Lima',
    'Atlantic/South_Georgia' => 'Atlanti-óceán/South_Georgia',
    'America/Paramaribo' => 'Amerika/Paramaribo',
    'America/Port_of_Spain' => 'Amerika/Port_of_Spain',
    'America/Montevideo' => 'Amerika/Montevideo',
    'America/Caracas' => 'Amerika/Caracas',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'GoToMeeting',
    'IBMSmartCloud' => 'IBM SmartCloud',
    'Google' => 'Google',
    'Box' => 'Box.net',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Google Névjegyek',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Drive',
);
$app_list_strings['token_status'] = array(
    1 => 'Kérelem',
    2 => 'Hozzáférés',
    3 => 'Invalid',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Kampány',
    'email' => 'Email',
    'event' => 'Esemény',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Kampány',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Kampány',
    'email' => 'Email',
    'event' => 'Esemény',
    'system' => 'System',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Knowledge Base';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'TB - kategóriák';
$app_list_strings['aok_status_list']['Draft'] = 'Vázlat';
$app_list_strings['aok_status_list']['Expired'] = 'Expired';
$app_list_strings['aok_status_list']['In_Review'] = 'In Review';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Privát';
$app_list_strings['aok_status_list']['published_public'] = 'Nyilvános';

$app_list_strings['moduleList']['FP_events'] = 'Események';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Helyszínek';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Meghívott';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Nem hívott';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Résztvevő';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Nem vesz részt';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Accepted';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Declined';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Nincs válasz';

$app_strings['LBL_STATUS_EVENT'] = 'Meghívás állapota';
$app_strings['LBL_ACCEPT_STATUS'] = 'Status elfogadva';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Oldal kijelölése';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Teljes lista';
$app_strings['LBL_LISTVIEW_NONE'] = 'Kijelölés megszüntetése';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Üzenet szálak';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Teljes üzenetszál';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '=== Kérjük, válaszát e sor fölé írja!  ===';

//aop
$app_list_strings['case_state_default_key'] = 'Nyitva';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Megnyitás',
        'Closed' => 'Lezárt',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'New',
        'Open_Assigned' => 'Assigned',
        'Closed_Closed' => 'Lezárt',
        'Open_Pending Input' => 'Pending Input',
        'Closed_Rejected' => 'Rejected',
        'Closed_Duplicate' => 'Duplicate',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Felhasználó',
        'Account' => 'Fiók felhasználó',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'Rendszer alapbeállítás',
    'singleUser' => 'Egyetlen felhasználó',
    'roundRobin' => 'Round-Robin',
    'leastBusy' => 'Least-Busy',
    'random' => 'Véletlenszerűen',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Jelentések';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Jelentés feltételek';
$app_list_strings['moduleList']['AOR_Charts'] = 'Jelentés diagramok';
$app_list_strings['moduleList']['AOR_Fields'] = 'Jelentés mezők';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Ütemezett jelentések';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Egyenlő';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Nem egyenlő';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Greater Than';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Less Than';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Nagyobb vagy egyenlő';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Kisebb vagy egyenlő';
$app_list_strings['aor_operator_list']['Contains'] = 'Contains';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Starts With';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Végződik';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'É-h-n';
$app_list_strings['aor_format_options']['m-d-Y'] = 'h-n-É';
$app_list_strings['aor_format_options']['d-m-Y'] = 'n-h-É';
$app_list_strings['aor_format_options']['Y/m/d'] = 'É/h/n';
$app_list_strings['aor_format_options']['m/d/Y'] = 'h/n/É';
$app_list_strings['aor_format_options']['d/m/Y'] = 'Y/m/d';
$app_list_strings['aor_format_options']['Y.m.d'] = 'É.h.n';
$app_list_strings['aor_format_options']['m.d.Y'] = 'h.n.É';
$app_list_strings['aor_format_options']['d.m.Y'] = 'n.h.É';
$app_list_strings['aor_format_options']['Ymd'] = 'ÉHN';
$app_list_strings['aor_format_options']['Y-m'] = 'É-h';
$app_list_strings['aor_format_options']['Y'] = 'Y';
$app_list_strings['aor_condition_operator_list']['And'] = 'And';
$app_list_strings['aor_condition_operator_list']['OR'] = 'OR';
$app_list_strings['aor_condition_type_list']['Value'] = 'Érték';
$app_list_strings['aor_condition_type_list']['Field'] = 'Mező';
$app_list_strings['aor_condition_type_list']['Date'] = 'Date';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Egyik';
$app_list_strings['aor_condition_type_list']['Period'] = 'Időszak';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Aktuális felhasználó';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Minutes';
$app_list_strings['aor_date_type_list']['hour'] = 'Hours';
$app_list_strings['aor_date_type_list']['day'] = 'Days';
$app_list_strings['aor_date_type_list']['week'] = 'Hetek';
$app_list_strings['aor_date_type_list']['month'] = 'Hónapok';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Munkaórák';
$app_list_strings['aor_date_options']['now'] = 'Most';
$app_list_strings['aor_date_options']['field'] = 'Mező';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Növekvő';
$app_list_strings['aor_sort_operator']['DESC'] = 'Descending';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Számlál';
$app_list_strings['aor_function_list']['MIN'] = 'Minimum';
$app_list_strings['aor_function_list']['MAX'] = 'Maximum';
$app_list_strings['aor_function_list']['SUM'] = 'Összegez';
$app_list_strings['aor_function_list']['AVG'] = 'Átlagol';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Count';
$app_list_strings['aor_total_options']['SUM'] = 'Sum';
$app_list_strings['aor_total_options']['AVG'] = 'Average';
$app_list_strings['aor_chart_types']['bar'] = 'Oszlopdiagram';
$app_list_strings['aor_chart_types']['line'] = 'Vonaldiagram';
$app_list_strings['aor_chart_types']['pie'] = 'Kördiagram';
$app_list_strings['aor_chart_types']['radar'] = 'Radardiagram';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'halmozott sáv';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Csoportosított oszlop';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Monthly';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Weekly';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Daily';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Active';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Inactive';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Felhasználó';
$app_list_strings['aor_email_type_list']['Users'] = 'Users';
$app_list_strings['aor_assign_options']['all'] = 'Minden felhasználó';
$app_list_strings['aor_assign_options']['role'] = 'Minden felhasználó a szerepkörben';
$app_list_strings['aor_assign_options']['security_group'] = 'Minden felhasználó a biztonsági csoportban';
$app_list_strings['date_time_period_list']['today'] = 'Today';
$app_list_strings['date_time_period_list']['yesterday'] = 'Tegnap';
$app_list_strings['date_time_period_list']['this_week'] = 'Ezen a héten';
$app_list_strings['date_time_period_list']['last_week'] = 'múlt héten';
$app_list_strings['date_time_period_list']['last_month'] = 'Last Month';
$app_list_strings['date_time_period_list']['this_month'] = 'This Month';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Aktuális negyedév';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Elmúlt negyedév';
$app_list_strings['date_time_period_list']['this_year'] = 'Aktuális év';
$app_list_strings['date_time_period_list']['last_year'] = 'Előző év';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'ekkor';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = '-on';
$app_strings['LBL_CRON_AT'] = 'időpont';
$app_strings['LBL_CRON_RAW'] = 'Haladóknak';
$app_strings['LBL_CRON_MIN'] = 'Perc';
$app_strings['LBL_CRON_HOUR'] = 'Óra';
$app_strings['LBL_CRON_DAY'] = 'Day';
$app_strings['LBL_CRON_MONTH'] = 'Hónap';
$app_strings['LBL_CRON_DOW'] = 'A hét napjai';
$app_strings['LBL_CRON_DAILY'] = 'Daily';
$app_strings['LBL_CRON_WEEKLY'] = 'Weekly';
$app_strings['LBL_CRON_MONTHLY'] = 'Monthly';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Contracts';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Invoices';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF - Sablonok';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Termékek - Kategóriák';
$app_list_strings['moduleList']['AOS_Products'] = 'Products';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Tételek';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Tétel csoportok';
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
$app_list_strings['quote_stage_dom']['Draft'] = 'Vázlat';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Tárgyalás';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Teljesítve';
$app_list_strings['quote_stage_dom']['On Hold'] = 'On Hold';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Megerősített';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Lezárt, elfogadott';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Closed Lost';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Lezárt, érvénytelen';
$app_list_strings['quote_term_dom']['Net 15'] = 'Nettó 15 nap';
$app_list_strings['quote_term_dom']['Net 30'] = 'Nettó 30 nap';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Jóváhagyott';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Nem jóváhagyott';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0 %-os';
$app_list_strings['vat_list']['5.0'] = '5 %-os';
$app_list_strings['vat_list']['7.5'] = '7,5 %-os';
$app_list_strings['vat_list']['17.5'] = '17,5 %-os';
$app_list_strings['vat_list']['20.0'] = '20 %-os';
$app_list_strings['discount_list']['Percentage'] = 'Db.';
$app_list_strings['discount_list']['Amount'] = 'Menny.';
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
$app_list_strings['invoice_status_dom']['Paid'] = 'Fizetve';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Kifizetetlen';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Sztornó';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Nem számlázott';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Számlázott';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'Notebookok';
$app_list_strings['product_category_dom']['Desktops'] = 'Asztali számítógépek';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Haszon';
$app_list_strings['product_type_dom']['Service'] = 'Service';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Quotes';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Invoices';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Contracts';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Quotes';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Invoices';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Contracts';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Ügyfelek';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Kapcsolattartók';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Vezetők';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Not Started';
$app_list_strings['contract_status_list']['In Progress'] = 'In Progress';
$app_list_strings['contract_status_list']['Signed'] = 'Aláírt';
$app_list_strings['contract_type_list']['Type'] = 'Típus';
$app_strings['LBL_PRINT_AS_PDF'] = 'Nyomtatás PDF-ként';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Kérem, válasszon sablont';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'HIBA\nNincs sablon.\nA PDF sablonok modulban hozhat létre egyet!';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Munkafolyamat';
$app_list_strings['moduleList']['AOW_Conditions'] = 'Munkafolyamat feltételek';
$app_list_strings['moduleList']['AOW_Processed'] = 'Folyamat ellenőrzés';
$app_list_strings['moduleList']['AOW_Actions'] = 'Munkafolyamat események';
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
$app_list_strings['aow_operator_list']['is_null'] = 'Üres';
$app_list_strings['aow_process_status_list']['Complete'] = 'Complete';
$app_list_strings['aow_process_status_list']['Running'] = 'Futó';
$app_list_strings['aow_process_status_list']['Pending'] = 'Pending';
$app_list_strings['aow_process_status_list']['Failed'] = 'Failed';
$app_list_strings['aow_condition_operator_list']['And'] = 'And';
$app_list_strings['aow_condition_operator_list']['OR'] = 'OR';
$app_list_strings['aow_condition_type_list']['Value'] = 'Value';
$app_list_strings['aow_condition_type_list']['Field'] = 'Field';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Bármilyen változtatás';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'Biztonsági csoportban';
$app_list_strings['aow_condition_type_list']['Date'] = 'Date';
$app_list_strings['aow_condition_type_list']['Multi'] = 'One of';
$app_list_strings['aow_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_action_type_list']['Date'] = 'Date';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Egyenletes';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Legkevésbé foglalt';
$app_list_strings['aow_action_type_list']['Random'] = 'Random';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Minutes';
$app_list_strings['aow_date_type_list']['hour'] = 'Hours';
$app_list_strings['aow_date_type_list']['day'] = 'Days';
$app_list_strings['aow_date_type_list']['week'] = 'Weeks';
$app_list_strings['aow_date_type_list']['month'] = 'Months';
$app_list_strings['aow_date_type_list']['year'] = 'Év';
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
$app_list_strings['aow_email_type_list']['Record Email'] = 'Email mentése';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Kapcsolódó mező';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Felhasználó';
$app_list_strings['aow_email_type_list']['Users'] = 'Users';
$app_list_strings['aow_email_to_list']['to'] = 'To';
$app_list_strings['aow_email_to_list']['cc'] = 'Cc';
$app_list_strings['aow_email_to_list']['bcc'] = 'Bcc';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Minden tétel';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Új tételek';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Módosított tételek';
$app_list_strings['aow_run_when_list']['Always'] = 'Mindig';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Csak mentéskor';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Csak Az Ütemezőben';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Projektek - Sablonok';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Projekt esemény sablonok';
$app_list_strings['relationship_type_list']['FS'] = 'Befejezés indítása';
$app_list_strings['relationship_type_list']['SS'] = 'Kezdés indítás';
$app_list_strings['duration_unit_dom']['Days'] = 'Days';
$app_list_strings['duration_unit_dom']['Hours'] = 'Hours';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Gantt nézet';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Részletek megjelenítése';
$app_strings['LBL_CREATE_PROJECT'] = 'Projekt létrehozása';

//gmaps
$app_strings['LBL_MAP'] = 'Térkép';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Hosszúság';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Szélesség';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Geokód állapota';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Address';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Térképek';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Térképek - Jelölők';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Térképek - Területek';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Térkép - Cím gyorsítótár';

$app_list_strings['moduleList']['jjwp_Partners'] = 'JJWP-partnerek';

$app_list_strings['map_unit_type_list']['mi'] = 'Mérföld';
$app_list_strings['map_unit_type_list']['km'] = 'Kilométer';

$app_list_strings['map_module_type_list']['Accounts'] = 'Ügyfelek';
$app_list_strings['map_module_type_list']['Contacts'] = 'Kapcsolattartók';
$app_list_strings['map_module_type_list']['Cases'] = 'Esetek';
$app_list_strings['map_module_type_list']['Leads'] = 'Vezetők';
$app_list_strings['map_module_type_list']['Meetings'] = 'Meetings';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Opportunities';
$app_list_strings['map_module_type_list']['Project'] = 'Projects';
$app_list_strings['map_module_type_list']['Prospects'] = 'Célcsoport';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Ügyfél';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Kapcsolattartó';
$app_list_strings['map_relate_type_list']['Cases'] = 'Eset';
$app_list_strings['map_relate_type_list']['Leads'] = 'Lead';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Meeting';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Opportunity';
$app_list_strings['map_relate_type_list']['Project'] = 'Project';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Target';

$app_list_strings['marker_image_list']['accident'] = 'Baleset';
$app_list_strings['marker_image_list']['administration'] = 'Administration';
$app_list_strings['marker_image_list']['agriculture'] = 'Mezőgazdaság';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Kisrepülőgépek';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Légi turizmus';
$app_list_strings['marker_image_list']['airport'] = 'Repülőtér';
$app_list_strings['marker_image_list']['amphitheater'] = 'Amfiteátrum';
$app_list_strings['marker_image_list']['apartment'] = 'Lakás';
$app_list_strings['marker_image_list']['aquarium'] = 'Akvárium';
$app_list_strings['marker_image_list']['arch'] = 'Arch';
$app_list_strings['marker_image_list']['atm'] = 'Atm';
$app_list_strings['marker_image_list']['audio'] = 'Hang';
$app_list_strings['marker_image_list']['bank'] = 'Bank';
$app_list_strings['marker_image_list']['bank_euro'] = 'Bank Euro';
$app_list_strings['marker_image_list']['bank_pound'] = 'Bank font';
$app_list_strings['marker_image_list']['bar'] = 'Bár';
$app_list_strings['marker_image_list']['beach'] = 'Strand';
$app_list_strings['marker_image_list']['beautiful'] = 'Szép';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Kerékpár parkoló';
$app_list_strings['marker_image_list']['big_city'] = 'Nagyváros';
$app_list_strings['marker_image_list']['bridge'] = 'Híd';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Modern híd';
$app_list_strings['marker_image_list']['bus'] = 'Busz';
$app_list_strings['marker_image_list']['cable_car'] = 'Sikló';
$app_list_strings['marker_image_list']['car'] = 'Autó';
$app_list_strings['marker_image_list']['car_rental'] = 'Autókölcsönzés';
$app_list_strings['marker_image_list']['carrepair'] = 'Autójavító';
$app_list_strings['marker_image_list']['castle'] = 'Vár';
$app_list_strings['marker_image_list']['cathedral'] = 'Székesegyház';
$app_list_strings['marker_image_list']['chapel'] = 'Kápolna';
$app_list_strings['marker_image_list']['church'] = 'Templom';
$app_list_strings['marker_image_list']['city_square'] = 'Tér';
$app_list_strings['marker_image_list']['cluster'] = 'Csomópont';
$app_list_strings['marker_image_list']['cluster_2'] = '2. csomópont';
$app_list_strings['marker_image_list']['cluster_3'] = '3. csomópont';
$app_list_strings['marker_image_list']['cluster_4'] = '4. csomópont';
$app_list_strings['marker_image_list']['cluster_5'] = '5. csomópont';
$app_list_strings['marker_image_list']['coffee'] = 'Kávé';
$app_list_strings['marker_image_list']['community_centre'] = 'Közösségi központ';
$app_list_strings['marker_image_list']['company'] = 'Cég';
$app_list_strings['marker_image_list']['conference'] = 'Conference';
$app_list_strings['marker_image_list']['construction'] = 'Construction';
$app_list_strings['marker_image_list']['convenience'] = 'Pihenő';
$app_list_strings['marker_image_list']['court'] = 'Bíróság';
$app_list_strings['marker_image_list']['cruise'] = 'Hajókázás';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Valutaváltó';
$app_list_strings['marker_image_list']['customs'] = 'Vám';
$app_list_strings['marker_image_list']['cycling'] = 'Kerékpározás';
$app_list_strings['marker_image_list']['dam'] = 'Gát';
$app_list_strings['marker_image_list']['dentist'] = 'Fogorvos';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Áruház';
$app_list_strings['marker_image_list']['disability'] = 'Fogyatékosság';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Mozgássérült parkoló';
$app_list_strings['marker_image_list']['doctor'] = 'Orvos';
$app_list_strings['marker_image_list']['dog_leash'] = 'Kutya póráz';
$app_list_strings['marker_image_list']['down'] = 'Le';
$app_list_strings['marker_image_list']['down_left'] = 'Le balra';
$app_list_strings['marker_image_list']['down_right'] = 'Le jobbra';
$app_list_strings['marker_image_list']['down_then_left'] = 'Le majd balra';
$app_list_strings['marker_image_list']['down_then_right'] = 'Le majd jobbra';
$app_list_strings['marker_image_list']['drugs'] = 'Kábítószer';
$app_list_strings['marker_image_list']['elevator'] = 'Lift';
$app_list_strings['marker_image_list']['embassy'] = 'Nagykövetség';
$app_list_strings['marker_image_list']['expert'] = 'Szakértő';
$app_list_strings['marker_image_list']['factory'] = 'Gyár';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Kőomlás';
$app_list_strings['marker_image_list']['fast_food'] = 'Gyorsétterem';
$app_list_strings['marker_image_list']['festival'] = 'Fesztivál';
$app_list_strings['marker_image_list']['fjord'] = 'Fjord';
$app_list_strings['marker_image_list']['forest'] = 'Erdő';
$app_list_strings['marker_image_list']['fountain'] = 'Szökőkút';
$app_list_strings['marker_image_list']['friday'] = 'Friday';
$app_list_strings['marker_image_list']['garden'] = 'Kert';
$app_list_strings['marker_image_list']['gas_station'] = 'Benzinkút';
$app_list_strings['marker_image_list']['geyser'] = 'Gejzír';
$app_list_strings['marker_image_list']['gifts'] = 'Ajándékok';
$app_list_strings['marker_image_list']['gourmet'] = 'Ínyenc';
$app_list_strings['marker_image_list']['grocery'] = 'Élelmiszerbolt';
$app_list_strings['marker_image_list']['hairsalon'] = 'Fodrászat';
$app_list_strings['marker_image_list']['helicopter'] = 'Helikopter';
$app_list_strings['marker_image_list']['highway'] = 'Országút';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Történelmi negyed';
$app_list_strings['marker_image_list']['home'] = 'Home';
$app_list_strings['marker_image_list']['hospital'] = 'Kórház';
$app_list_strings['marker_image_list']['hostel'] = 'Diákszálló';
$app_list_strings['marker_image_list']['hotel'] = 'Szálloda';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Szálláshely 1 csillag';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Hotel 2 csillag';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Hotel 3 csillag';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Hotel 4 csillag';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Hotel 5 csillag';
$app_list_strings['marker_image_list']['info'] = 'Info';
$app_list_strings['marker_image_list']['justice'] = 'Bíróság';
$app_list_strings['marker_image_list']['lake'] = 'Tó';
$app_list_strings['marker_image_list']['laundromat'] = 'Önkiszolgáló mosoda';
$app_list_strings['marker_image_list']['left'] = 'Balra';
$app_list_strings['marker_image_list']['left_then_down'] = 'Balra majd le';
$app_list_strings['marker_image_list']['left_then_up'] = 'Balra majd fel';
$app_list_strings['marker_image_list']['library'] = 'Library';
$app_list_strings['marker_image_list']['lighthouse'] = 'Világítótorony';
$app_list_strings['marker_image_list']['liquor'] = 'Ital';
$app_list_strings['marker_image_list']['lock'] = 'Zár';
$app_list_strings['marker_image_list']['main_road'] = 'Főútvonal';
$app_list_strings['marker_image_list']['massage'] = 'Masszázs';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Mobil átjátszó torony';
$app_list_strings['marker_image_list']['modern_tower'] = 'Modern torony';
$app_list_strings['marker_image_list']['monastery'] = 'Kolostor';
$app_list_strings['marker_image_list']['monday'] = 'Monday';
$app_list_strings['marker_image_list']['monument'] = 'Emlékmű';
$app_list_strings['marker_image_list']['mosque'] = 'Mecset';
$app_list_strings['marker_image_list']['motorcycle'] = 'Motorkerékpár';
$app_list_strings['marker_image_list']['museum'] = 'Múzeum';
$app_list_strings['marker_image_list']['music_live'] = 'Élőzene';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Olajszivattyú';
$app_list_strings['marker_image_list']['pagoda'] = 'Pagoda';
$app_list_strings['marker_image_list']['palace'] = 'Palota';
$app_list_strings['marker_image_list']['panoramic'] = 'Körképszerű';
$app_list_strings['marker_image_list']['park'] = 'Park';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Sátatér';
$app_list_strings['marker_image_list']['parking'] = 'Parkoló';
$app_list_strings['marker_image_list']['photo'] = 'Photo';
$app_list_strings['marker_image_list']['picnic'] = 'Piknik';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Nem látogatott helyek';
$app_list_strings['marker_image_list']['places_visited'] = 'Meglátogatott helyek';
$app_list_strings['marker_image_list']['playground'] = 'Játszótér';
$app_list_strings['marker_image_list']['police'] = 'Rendőrség';
$app_list_strings['marker_image_list']['port'] = 'Port';
$app_list_strings['marker_image_list']['postal'] = 'Postai';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Távvezeték tartó oszlop';
$app_list_strings['marker_image_list']['power_plant'] = 'Erőmű';
$app_list_strings['marker_image_list']['power_substation'] = 'Elektromos alállomás';
$app_list_strings['marker_image_list']['public_art'] = 'Kiállítás';
$app_list_strings['marker_image_list']['rain'] = 'Eső';
$app_list_strings['marker_image_list']['real_estate'] = 'Ingatlan';
$app_list_strings['marker_image_list']['regroup'] = 'Újraosztályoz';
$app_list_strings['marker_image_list']['resort'] = 'Erőforrás';
$app_list_strings['marker_image_list']['restaurant'] = 'Étterem';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Afrikai étterem';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Grillező';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Büfé';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Kínai étterem';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Halas étterem';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Hal sütöde';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Ínyenc étterem';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Görög étterem';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Indiai étterem';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Olasz étterem';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Japán étterem';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Kebab';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Koreai étterem';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Mediterrán étterem';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Mexikói étterem';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Romantikus étterem';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Thai étterem';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Török étterem';
$app_list_strings['marker_image_list']['right'] = 'Jobb';
$app_list_strings['marker_image_list']['right_then_down'] = 'Jobb majd le';
$app_list_strings['marker_image_list']['right_then_up'] = 'Jobb majd fel';
$app_list_strings['marker_image_list']['saturday'] = 'Saturday';
$app_list_strings['marker_image_list']['school'] = 'Iskola';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Bevásárló központ';
$app_list_strings['marker_image_list']['shore'] = 'Part';
$app_list_strings['marker_image_list']['sight'] = 'Látvány';
$app_list_strings['marker_image_list']['small_city'] = 'Kisváros';
$app_list_strings['marker_image_list']['snow'] = 'Hó';
$app_list_strings['marker_image_list']['spaceport'] = 'Űrkikötő';
$app_list_strings['marker_image_list']['speed_100'] = 'Sebesség 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Sebesség 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Sebesség 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Sebesség 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Sebesség 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Sebesség 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Sebesség 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Sebesség 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Sebesség 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Sebesség 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Sebesség 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Sebesség 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Sebesség csúcs';
$app_list_strings['marker_image_list']['stadium'] = 'Stadion';
$app_list_strings['marker_image_list']['statue'] = 'Szobor';
$app_list_strings['marker_image_list']['steam_train'] = 'Gőzmozdony';
$app_list_strings['marker_image_list']['stop'] = 'Vége';
$app_list_strings['marker_image_list']['stoplight'] = 'Jelzőlámpa';
$app_list_strings['marker_image_list']['subway'] = 'Metró';
$app_list_strings['marker_image_list']['sun'] = 'Sun';
$app_list_strings['marker_image_list']['sunday'] = 'Sunday';
$app_list_strings['marker_image_list']['supermarket'] = 'Szupermarket';
$app_list_strings['marker_image_list']['synagogue'] = 'Zsinagóga';
$app_list_strings['marker_image_list']['tapas'] = 'Apiritiv';
$app_list_strings['marker_image_list']['taxi'] = 'Taxi';
$app_list_strings['marker_image_list']['taxiway'] = 'Taxiút';
$app_list_strings['marker_image_list']['teahouse'] = 'Teaház';
$app_list_strings['marker_image_list']['telephone'] = 'Telefon';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Hindu templom';
$app_list_strings['marker_image_list']['terrace'] = 'Terasz';
$app_list_strings['marker_image_list']['text'] = 'Szöveg';
$app_list_strings['marker_image_list']['theater'] = 'Színház';
$app_list_strings['marker_image_list']['theme_park'] = 'Vidámpark';
$app_list_strings['marker_image_list']['thursday'] = 'Thursday';
$app_list_strings['marker_image_list']['toilets'] = 'WC';
$app_list_strings['marker_image_list']['toll_station'] = 'Autópálya pihenő';
$app_list_strings['marker_image_list']['tower'] = 'Torony';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Közlekedési kamera';
$app_list_strings['marker_image_list']['train'] = 'Vonat';
$app_list_strings['marker_image_list']['tram'] = 'Villamos';
$app_list_strings['marker_image_list']['truck'] = 'Teherautó';
$app_list_strings['marker_image_list']['tuesday'] = 'Tuesday';
$app_list_strings['marker_image_list']['tunnel'] = 'Alagút';
$app_list_strings['marker_image_list']['turn_left'] = 'Fordulás balra';
$app_list_strings['marker_image_list']['turn_right'] = 'Jobbra';
$app_list_strings['marker_image_list']['university'] = 'Egyetem';
$app_list_strings['marker_image_list']['up'] = 'Fel';
$app_list_strings['marker_image_list']['up_left'] = 'Fordulás balra';
$app_list_strings['marker_image_list']['up_right'] = 'Fordulás jobbra';
$app_list_strings['marker_image_list']['up_then_left'] = 'Fel majd balra';
$app_list_strings['marker_image_list']['up_then_right'] = 'Fel majd jobbra';
$app_list_strings['marker_image_list']['vespa'] = 'Segédmotoros kerékpár';
$app_list_strings['marker_image_list']['video'] = 'Videó';
$app_list_strings['marker_image_list']['villa'] = 'Villa';
$app_list_strings['marker_image_list']['water'] = 'Víz';
$app_list_strings['marker_image_list']['waterfall'] = 'Vízesés';
$app_list_strings['marker_image_list']['watermill'] = 'Vizimalom';
$app_list_strings['marker_image_list']['waterpark'] = 'Vizipark';
$app_list_strings['marker_image_list']['watertower'] = 'Vizitorony';
$app_list_strings['marker_image_list']['wednesday'] = 'Wednesday';
$app_list_strings['marker_image_list']['wifi'] = 'WiFi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Szélerőmű';
$app_list_strings['marker_image_list']['windmill'] = 'Szélmalom';
$app_list_strings['marker_image_list']['winery'] = 'Pincészet';
$app_list_strings['marker_image_list']['work_office'] = 'Munkahely';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Világörökség';
$app_list_strings['marker_image_list']['zoo'] = 'Állatkert';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Irodán kívül';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'Találkozón';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Átütemezés';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Kérem adja meg az átütemezés adatait';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Dátum';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Indíték:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Valós dátumot adjon meg!';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Válasszon indítékot!';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Reschedule';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Hívási kísérletek története';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Hívási kísérletek';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Security Suite Management';
$app_strings['LBL_SECURITYGROUP'] = 'Biztonsági Csoportok';
$app_strings['LBL_ROLE'] = 'Szerepkör';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Kimenő E-mail fiókok';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'Külső OAuth csatlakozás';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'Külső OAuth szolgáltató';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Social Feed részletek';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Filter';

$app_strings['LBL_COLLECTION_TYPE'] = 'Type';

$app_strings['LBL_ADD_TAB'] = 'Fül hozzáadása';
$app_strings['LBL_EDIT_TAB'] = 'Fülek szerkesztése';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SuiteCRM vezérlőpanel';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Adja meg a Vezérlőpult nevét:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Oszlopok száma:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Biztos benne, hogy törli ';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'Vezérlőpultot?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Vezérlőpulthoz kiegészítés';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Aktuális Vezérlőpult törlése';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Veuzérlőpult átnevezése';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'MŰVELETEK';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Tasks',
    'Meetings' => 'Meetings',
    'Calls' => 'Calls',
    'Notes' => 'Notes',
    'Emails' => 'Emails'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Sablonrész szerkesztő';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "Elkattintott a mezőről, amelyet szerkesztett annak mentése nélkül. Kattintson az OK-ra, ha nem kívánja menteni a változtatásokat, Cancel-re a szerkesztés folytatásához";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "Hiba történt a mező beolvasásakor. Kapcsolata lehet túllépte a meghatározott időt. Kérjük jelentkezzen be ismét e hiba elhárításához";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Business Hours';
$app_list_strings['business_hours_list']['0'] = '0:00';
$app_list_strings['business_hours_list']['1'] = '1:00';
$app_list_strings['business_hours_list']['2'] = '2:00';
$app_list_strings['business_hours_list']['3'] = '3:00';
$app_list_strings['business_hours_list']['4'] = '4: 00';
$app_list_strings['business_hours_list']['5'] = '5:00';
$app_list_strings['business_hours_list']['6'] = '06: 00';
$app_list_strings['business_hours_list']['7'] = '07: 00';
$app_list_strings['business_hours_list']['8'] = '08: 00';
$app_list_strings['business_hours_list']['9'] = '09: 00';
$app_list_strings['business_hours_list']['10'] = '10: 00';
$app_list_strings['business_hours_list']['11'] = '11: 00';
$app_list_strings['business_hours_list']['12'] = '12: 00';
$app_list_strings['business_hours_list']['13'] = '13: 00';
$app_list_strings['business_hours_list']['14'] = '14: 00';
$app_list_strings['business_hours_list']['15'] = '15: 00';
$app_list_strings['business_hours_list']['16'] = '16: 00';
$app_list_strings['business_hours_list']['17'] = '17: 00';
$app_list_strings['business_hours_list']['18'] = '18: 00';
$app_list_strings['business_hours_list']['19'] = '19: 00';
$app_list_strings['business_hours_list']['20'] = '20: 00';
$app_list_strings['business_hours_list']['21'] = '21: 00';
$app_list_strings['business_hours_list']['22'] = '22: 00';
$app_list_strings['business_hours_list']['23'] = '23: 00';
$app_list_strings['day_list']['Monday'] = 'Monday';
$app_list_strings['day_list']['Tuesday'] = 'Tuesday';
$app_list_strings['day_list']['Wednesday'] = 'Wednesday';
$app_list_strings['day_list']['Thursday'] = 'Thursday';
$app_list_strings['day_list']['Friday'] = 'Friday';
$app_list_strings['day_list']['Saturday'] = 'Saturday';
$app_list_strings['day_list']['Sunday'] = 'Sunday';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Levél';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Jogi információk';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Álló';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Fekvő';


$app_list_strings['moduleList']['SurveyResponses'] = 'Válaszok';
$app_list_strings['moduleList']['Surveys'] = 'Kérdőív';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Kérdőív kérdéseinek válaszai';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Kérdőív Kérdések';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Kérdőív Kérdés Beállítások';
$app_list_strings['survey_status_list']['Draft'] = 'Vázlat';
$app_list_strings['survey_status_list']['Public'] = 'Public';
$app_list_strings['survey_status_list']['Closed'] = 'Lezárt';
$app_list_strings['surveys_question_type']['Text'] = 'Text';
$app_list_strings['surveys_question_type']['Textbox'] = 'Szövegdoboz';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Jelölő négyzet';
$app_list_strings['surveys_question_type']['Radio'] = 'Radio';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Legördülő lista';
$app_list_strings['surveys_question_type']['Multiselect'] = 'MultiSelect';
$app_list_strings['surveys_question_type']['Matrix'] = 'Mátrix';
$app_list_strings['surveys_question_type']['DateTime'] = 'DateTime';
$app_list_strings['surveys_question_type']['Date'] = 'Date';
$app_list_strings['surveys_question_type']['Scale'] = 'Méret';
$app_list_strings['surveys_question_type']['Rating'] = 'Minősítés:';
$app_list_strings['surveys_matrix_options'][0] = 'Elégedett';
$app_list_strings['surveys_matrix_options'][1] = 'Sem elégedett sem elégedtelen';
$app_list_strings['surveys_matrix_options'][2] = 'Nem elégedett';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Feliratkozás engedélyezése függőben, feliratkozási nyugta nem került kiküldésre';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Feliratkozás megerősítő email küldése sikertelen';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Feliratkozás engedélyezése függőben, feliratkozási nyugta nem került kiküldésre';
$app_strings['LBL_OPT_IN'] = 'Feliratkozott';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Jóváhagyott feliratkozás';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Opted Out';
$app_strings['LBL_OPT_IN_INVALID'] = 'Invalid';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Disabled',
    'opt-in' => 'Feliratkozás',
    'confirmed-opt-in' => 'Jóváhagyott feliratkozás'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Nem iratkozott fel',
    'opt-in' => 'Feliratkozás',
    'confirmed-opt-in' => 'Jóváhagyott feliratkozás'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'A feliratkozó emailt hozzáadtam az emailküldési sorhoz a %s emailcímekhez. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Nem tudok emailt küldeni a %s emalcímekre, mivel ezek nem iratkoztak fel. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s emalcím nem rendelkezik érvényes azonosítóval. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Kétlépcsős hitelesítés sikertelen';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'Kétlépcsős hitelesítés kódot elküldtem.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Kétlépcsős hitelesítés kódot elküldése sikertelen.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Köszönjük érdeklődését.';

$app_strings['ERR_IP_CHANGE'] = 'Kapcsolatát lezártam az IP cím jelentős változása miatt';
$app_strings['ERR_RETURN'] = 'Vissza a kezdőlapra';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Jelszóengedély',
    'client_credentials' => 'Ügyfél hitelesítő adatai',
    'implicit' => 'Implicit',
    'authorization_code' => 'Jóváhagyás kódja'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => ' percek ',
    'hour' => ' órák',
    'day' => 'days',
    'week' => 'hét',
    'month' => 'hónap',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Keresés (új)',
    'UnifiedSearch' => 'Globális Egyesített Keresésé (örökölt)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Personal',
    'shared' => 'Megosztott',
    'group' => 'Group',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'Hozzáférés érvényesítve',
    'failed' => 'Failed',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'In Progress',
    'success' => 'Success',
    'warning' => 'Figyelmeztetés',
    'error' => 'Hiba',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'All meetings synced.',
    'up_to_date' => 'No new meetings to sync.',
    'meetings_failed' => 'Some meetings failed to sync. Check logs.',
    'sync_partial' => 'Some meetings synced. More pending due to limits.',
    'sync_failed' => 'No meetings synced. Check logs.',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'JSON API hiba';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'JSON API hiba történt.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'Api változat: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Kérem ellenőrizze, hogy minden mezőt kitöltött-e';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'JSON API a kérés szövegtörzsét JSON formátumban várja';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Nem tudom ellenőrizni a Json Api Payload kérést';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Nem tudom ellenőrizni a Json Api Payload választ';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'Json API nem találja az erőforrást';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'A Json API arra számít, hogy az "Accept" fejléc application/vnd.api+json legyen';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'A Json API arra számít, hogy a "Content-Type" fejléc application/vnd.api+json legyen';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'Asztali értesítések engedélyezve vannak a böngészőnek.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'Az asztali értesítések le vannak tiltva ebben a böngészőben. Tekintse meg a böngészője beállításait, hogy újra engedélyezze őket.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'Ez a böngésző nem támogatja az asztali értesítéseket.';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'Hiba történt: ';
$app_strings['LBL_CLICK_HERE'] = 'Kattintson ide';
$app_strings['LBL_TO_CONTINUE'] = ' a folytatáshoz.';
$app_strings['LBL_OPT_OUT'] = 'Leiratkozás';
$app_strings['LBL_INVALID_EMAIL'] = 'Invalid';
$app_strings['LBL_PRIMARY'] = 'Primary';
$app_strings['LBL_EMAIL_ADDRESS'] = 'Email:';

$app_strings['IMAP_HANDLER_ERROR'] = 'Hiba: {error}; a kulcs: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: a tesztbeállítások meg lettek változtatva a "{key}" re';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Hibás kérés, használj "{var}" értéket.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Ismeretlen hiba, a kulcs "{key}" nem került mentésre.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Tesztbeállítások nem léteznek.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'A kulcs nem található.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Kulcs mentési hiba.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Ismeretlen hiba';
$app_strings['LBL_SEARCH_TITLE']                   = 'Search';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Adja meg a keresési feltételeket';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Search';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Search';
$app_strings['LBL_SEARCH_QUERY']                   = 'Keresés: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Results per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Kereső: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Végeredmény: ';
$app_strings['LBL_SEARCH_PREV'] = 'Previous';
$app_strings['LBL_SEARCH_NEXT'] = 'Next';
$app_strings['LBL_SEARCH_PAGE'] = 'Oldal ';
$app_strings['LBL_SEARCH_OF'] = ' a ';
$app_strings['LBL_INSIGHTS'] = 'Betekintés';
$app_strings['LBL_CHARTS'] = 'Diagramok';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Az ábrát nem találom';
$app_strings['LBL_NO_DATA'] = 'Nincs adat';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Hiba történt a metaadatok betöltésekor';
$app_strings['LBL_TOTAL'] = 'Összesen';
$app_strings['LBL_ACTIONS'] = 'Actions';
$app_strings['LBL_SELECT_SUBPANEL_BANNER'] = 'Válassza ki, melyik alpanelt szeretné látni';
$app_strings['LBL_SELECT_ITEM'] = 'Válasszon egy elemet';
$app_strings['LBL_ITEMS_SELECTED'] = 'Kijelölt elemek';
$app_strings['LBL_WIDGET_NOT_FOUND'] = 'Widget nem található';
$app_strings['LBL_BAD_CONFIG'] = 'Hibás beállítások';
$app_strings['LBL_CONFIG_BAD_CONTEXT'] = 'Hibás beállítások: a tartalom beállítása nem megfelelő';
$app_strings['LBL_CONFIG_NO_CONFIG'] = 'Hibás konfiguráció: hiányzó beállítások';
$app_strings['LBL_CONFIG_NO_STATISTICS_KEY'] = 'Hibás konfiguráció: hiányzó statisztika kulcs';
$app_strings['LBL_STATISTIC_ERROR'] = 'Hiba a statisztika betöltése közben';
$app_strings['LBL_STATISTIC_ERROR_DESC'] = 'Hiba a statisztika betöltése közben';
$app_strings['LBL_STATISTIC_ERROR_DESC_TOOLTIP'] = 'Hiba a statisztika betöltése közben. Kérjük lépjen kapcsolatba az adminisztrátorával';
$app_strings['LBL_AVERAGE_CLOSED_WON_PER_YEAR'] = 'Átlagos elnyert lehetőség évente';
$app_strings['LBL_OPPORTUNITIES_TOTAL'] = 'Teljes lehetőség érték';
$app_strings['LBL_CASE_TOTAL_DAYS_OPEN'] = 'Összes nyitvatartási nap';
$app_strings['LBL_DAYS_OPEN'] = 'Nyitvatartási nap';
$app_strings['LBL_DAYS_IN_SALE_STAGE'] = 'DAY(S) THIS OPPORTUNITY HAS BEEN AT THIS SALES STAGE';
$app_strings['LBL_STAT_DAYS'] = 'Nap(ok)';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'Lezárva évente';
$app_strings['LBL_WAS_OPEN'] = 'Ez az eset ennyi ideig volt nyitott';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'Ez az eset ennyi ideje nyitott';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'Esetek száma accountonként';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'Total Cases For This Account';
$app_strings['LBL_NONE_OUTSTANDING'] = 'None';
$app_strings['LBL_VALIDATION_ERROR_REQUIRED'] = 'Hiányzó szükséges mező: {{fields.field.label}}';
$app_strings['LBL_VALIDATION_ERROR_ATTACHMENT'] = 'File attachment(s) not valid.';
$app_strings['LBL_VALIDATION_ERROR_CURRENCY_FORMAT'] = "Hibás devizaformátum. Elvárt: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_INT_FORMAT'] = "Hibás egész számformátum. Elvárt: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_FLOAT_FORMAT'] = "Hibás lebegőpontos számformátum. Elvárt: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATE_FORMAT'] = "Hibás dátumformátum. Elvárt: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATETIME_FORMAT'] = "Hibás dátum/idő formátum. Elvárt: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_UNSUBSCRIBE_LINK'] = "Non-Transactional Emails must contain an unsubscribe link. Please add an opt out tracker, '{{ unsubscribe_link }}' or select the icon: ";
$app_strings['LBL_VALIDATION_ERROR_REMOVE_UNSUBSCRIBE_LINK'] = "Transactional Emails must NOT contain an unsubscribe link. Please remove '{{ unsubscribe_link }}'";
$app_strings['LBL_VALIDATION_ERROR_EMAIL_FORMAT'] = "Hibás emailformátum. Elvárt: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_PHONE_FORMAT'] = "Hibás telefon formátum.";
$app_strings['LBL_VALIDATION_ERROR_MIN'] = "Hibás érték. Az értékek nagyobbnak vagy egyenlőnek kell lennie a '{{context.min}}'-l";
$app_strings['LBL_VALIDATION_ERROR_VERSIONING'] = "Invalid format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_MAX'] = "Hibás érték. Az értékek alacsonyabbnak vagy egyenlőnek kell lennie a '{{context.max}}'-l";
$app_strings['LBL_MULTIPLE_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Only one Valid Email Address should be marked as primary";
$app_strings['LBL_DUPLICATE_EMAIL_VALIDATION_ERROR'] = "Ismétlődő emailcímek nem engedélyezettek";
$app_strings['LBL_NO_PRIMARY_EMAIL_VALIDATION_ERROR'] = "One Valid Email Address should be marked as primary";
$app_strings['LBL_NO_EM_ID'] = 'Unable to get Email Marketing ID';
$app_strings['LBL_VALIDATION_ERRORS'] = 'Ellenőrzési hibák történtek, nem tudom végrehajtani a műveletet.';
$app_strings['LBL_LOADING_IN_PROGRESS'] = 'A számítási művelet jelenleg folyamatban, kérem várjon néhány másodpercet, mielőtt újra megpróbálná.';
$app_strings['LBL_SELECT_EMAIL_FOR_TEST'] = 'Please Select Targets/ Users or Enter an Email';
$app_strings['LBL_TYPE_TO_SEARCH'] = 'Keresett típus...';
$app_strings['LBL_SEARCHING'] = 'keresés...';
$app_strings['LBL_NOT_FOUND'] = 'Nem található.';
$app_strings['LBL_SEARCH_ERROR'] = 'Keresési hiba.';
$app_strings['LBL_FOUND'] = 'Megtaláltam';
$app_strings['LBL_GET_RECORD_LIST_ERROR'] = 'Hiba történt a rekord betöltésekor';
$app_strings['LBL_NUMBER_OF_RECORDS'] = 'Rekordok száma';
$app_strings['LBL_FORWARD_SLASH'] = '/';
$app_strings['LBL_CASES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_INVOICES_INSIGHT'] = ' {{fields.invoices.value}} ( {{fields.default.value}} )';
$app_strings['LBL_CONTRACT_RENEWAL_TOOLTIP'] = 'Következő szerződésmegújítás időpontja';
$app_strings['LBL_INVOICES_OVERDUE_TOOLTIP'] = 'Az összes lejárt számla száma';
$app_strings['LBL_ACTIVITIES_NEXT_DATE_TOOLTIP'] = 'A következő interakció időpontja';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED_TOOLTIP'] = 'A legutóbb megkapott kampány időpontja';
$app_strings['LBL_OPEN_CASES_COUNT_TOOLTIP'] = 'Összes nyitott eset';
$app_strings['LBL_EVENTS_LAST_DATE_TOOLTIP'] = 'Legutóbbi eset dátuma';
$app_strings['LBL_HISTORY_LAST_DATE_TOOLTIP'] = 'Legutóbbi interakció dátuma';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM_TOOLTIP'] = 'A lehetőségek összesen';
$app_strings['LBL_QUOTES_EXPIRY_TOOLTIP'] = 'Következő árajánlat lejárati időpontja';
$app_strings['LBL_DEFAULT_TOTAL_TOOLTIP'] = 'Rekordok száma összesen';
$app_strings['LBL_CONTRACT_RENEWAL'] = 'Meghosszabbítás időpontja';
$app_strings['LBL_INVOICES_OVERDUE'] = 'Összes kintlévőség';
$app_strings['LBL_ACTIVITIES_NEXT_DATE'] = 'Következő tevékenység időpontja';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED'] = 'Utoljára részt vett';
$app_strings['LBL_OPEN_CASES_COUNT'] = 'Nyitott esetek';
$app_strings['LBL_EVENTS_LAST_DATE'] = 'Utolsó tevékenység, amin részt vett';
$app_strings['LBL_HISTORY_LAST_DATE'] = 'Uoltsó módosítás';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM'] = 'Teljes érték';
$app_strings['LBL_QUOTES_EXPIRY'] = 'Következő lejárati időpont';
$app_strings['LBL_DEFAULT_TOTAL'] = 'Összesen';
$app_strings['AOS_Contracts'] = 'Contracts';
$app_strings['AOS_Quotes'] = 'Quotes';
$app_strings['AOS_Invoices'] = 'Invoices';
$app_strings['LBL_PHOTO'] = 'Photo';
$app_strings['LBL_CASE_UPDATES'] = 'Teljes üzenetszál';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Eset frissítése elküldve';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Létrehozás';
$app_strings['LBL_CLEAR_FILTER'] = 'Szűrő törlése';
$app_strings['LBL_QUICK_FILTERS'] = 'Gyorsszűrő';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'A szűrőt sikeresen mentettem';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'Szűrő id nem létezik';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Szeretné, hogy folytassam a műveletet?';
$app_strings['LBL_SHOW_MORE'] = 'Mutass többet';
$app_strings['LBL_SHOW_LESS'] = 'Mutass kevesebbet';
$app_strings['LBL_LOAD_MORE'] = 'Továbbiak betöltése';
$app_strings['LBL_EMPTY'] = '-- Empty --';
$app_strings['LBL_OPERATOR'] = 'Operátor';
$app_strings['LBL_START'] = 'Start';
$app_strings['LBL_END'] = 'End';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Rossz beállítások';


$app_strings['LBL_ACTION_SUCCESS'] = 'Sikeres művelet';

$app_strings['LBL_YES'] = 'Yes';
$app_strings['LBL_NO'] = 'No';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Növekvő';
$app_list_strings['sort_order']['desc'] = 'Descending';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Hivatkozás';
$app_strings['LBL_LINK_UNLINK'] = 'Link / Unlink';
$app_strings['LBL_SAVE'] = 'Save';
$app_strings['LBL_UNLINK_RECORD'] = 'Rekord törlése';
$app_strings['LBL_DELETE_RECORD'] = 'Delete Record';
$app_strings['LBL_EDIT_RECORD'] = 'Rekord szerkesztése';
$app_strings['LBL_UNLINK_RELATIONSHIP_CONFIRM'] = 'Biztos, hogy törölné szeretné ezt a rekord kapcsolatot? Csak a kapcsolat törlése történik meg, a rekordot nem törlöm.';
$app_strings['LBL_UNLINK_RELATIONSHIP_SUCCESS'] = 'Rekord kapcsolat törlése sikeres.';
$app_strings['LBL_UNLINK_RELATIONSHIP_FAILED'] = 'Hiba történt a rekord kapcsolat törlésekor.';
$app_strings['LBL_ALL_RECORDS_UNLINKED'] = 'All records unlinked successfully';
$app_strings['LBL_SOME_RECORDS_UNLINKED_FAILED'] = 'There was an issue unlinking some records. See the logs for more.';
$app_strings['LBL_LINK_RELATIONSHIP_SUCCESS'] = 'Kapcsolat létrehozása sikeresen megtörtént.';
$app_strings['LBL_LINK_RELATIONSHIP_FAILED'] = 'Hiba történt a rekord kapcsolat létrehozásakor.';
$app_strings['LBL_MODULE_NOT_FOUND'] = 'Modul nem található.';
$app_strings['LBL_RECORD_NOT_FOUND'] = 'Rekord betöltése sikertelen';
$app_strings['LBL_FILE_NOT_FOUND'] = 'Unable to load file';
$app_strings['LBL_RELATIONSHIP_LOAD_ERROR'] = 'Nem tölthető be a kapcsolat';
$app_strings['LBL_NOT_LINKED'] = 'Nem szüntethető meg a kapcsolat. A rekordok nincsenek összekötve';
$app_strings['LBL_ACCESS_DENIED'] = 'Hozzáférés megtagadva';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_SUCCESS'] = 'A rekordok sikeresen felkerültek a céllistára.';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_FAILED'] = 'Hiba történt a rekordok céllistára történő felvitele közben.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_SUCCESS'] = 'Kontaktokat sikeresen hozzáadtam a céllistához.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_FAILED'] = 'Hiba történt a kontaktok céllistára történő felvitelekor.';
$app_strings['LBL_CHANGED_TO_TEXT'] = 'megváltoztatva';
$app_strings['LBL_RECORD_CHANGED'] = 'Rekord frissítve';
$app_strings['LBL_CREATE'] = "Létrehozás";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'Bővített keresőt használom';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'Alap keresőt használom';
$app_strings['LBL_NO_MODULE_SELECTED'] = 'Nincs modul kiválasztva';
$app_strings['LBL_CLOSE_MENU'] = 'Menü bezárása';
$app_strings['LOGIN_INCORRECT'] = 'Belépési adatok helytelenek, próbálja meg újra.';
$app_strings['LOGIN_TOO_MANY_FAILED'] = 'Túl sok sikertelen bejelentkezési próbálkozás. Próbálja újra később.';

// PDF Engines
$app_strings['LBL_LEGACY_MPDF_ENGINE'] = 'Kompatibilis MPDF motor';
$app_strings['LBL_TCPDF_ENGINE'] = 'TCPDF motor';


$app_strings['ERR_INVALID_FILE_NAME'] = 'Érvénytelen fájlnév:';
$app_strings['LBL_LOGGER_VALID_FILENAME_CHARACTERS'] = 'Ez csak alfanumerikus karakter lehet továbbá \'.\', \'-\'. és \'_\'';
$app_strings['LBL_LOGGER_INVALID_FILENAME'] = 'Érvénytelen importálnadó fájlnév';

$app_strings['LBL_PASSWORD_SET_NEW_VALUE_TO_RESET'] = 'Kódszó beállítva. Adjon meg egy értéket az új jelszó beállításához.';
$app_strings['LBL_VALUE_SET_PLACEHOLDER'] = 'Érték beállítva. Adjon meg egy új értéket a jelenlegi érték felülírásához.';

$app_strings['ERR_IMAP_OAUTH_CONNECTION_ERROR'] = 'Nem lehet kapcsolódni OAuth loginnal a Bejövő Email szerverhez. A kapcsolódáshoz: ';
$app_strings['WARN_OAUTH_TOKEN_SESSION_EXPIRED'] = 'Az IMAP OAuth kapcsolata lejárt, kérjük lépjen be ismét a kapcsolat létrehozásához: ';

$app_strings['ERR_OAUTH_CONNECTION_ERROR'] = 'Not able to connect using OAuth login. For connection: ';

$app_strings['LBL_KEY'] = 'Kulcs';
$app_strings['LBL_VALUE'] = 'Value';
$app_strings['LBL_OPTIONAL'] = 'Opcionális';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Opcionális. Állítsa be egy adott kapcsolat sztring használatához';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Kimenő account';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Bejövő account';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'Rendszer account';
$app_strings['LBL_FROM_SYSTEM'] = 'Küldés a rendszerből';
$app_strings['LBL_SIGNATURE'] = 'Aláírás';
$app_strings['LBL_NEW_NOTIFICATION'] = "Új értesítése van: {{context.unread}}";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Completed';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Completed With Failures';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Failed';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Esedékes: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Értesített: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Gyors műveletek';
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
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'Változó beszúrása';
$app_strings['LBL_UNDERLINE'] = 'Underline';
$app_strings['LBL_STRIKETHROUGH'] = 'Strikethrough';
$app_strings['LBL_FONT_FACE'] = 'Font Face';
$app_strings['LBL_TEXT_SIZE'] = 'Text Size';
$app_strings['LBL_TEXT_COLOR'] = 'Text Color';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'Text Highlight';
$app_strings['LBL_LINK'] = 'Hivatkozás';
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
$app_strings['LBL_RANGE'] = 'eddig';
$app_strings['LBL_FROM'] = 'From';
$app_strings['LBL_AND'] = 'és';
$app_strings['LBL_MINS'] = 'Min';
$app_strings['LBL_MINUTES'] = 'minutes';
$app_strings['LBL_HOUR'] = 'óra';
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
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Dokumentumok csatolása';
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

$app_strings['LBL_DRAFTS'] = 'Piszkozatok';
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
    '-3 months' => '3 Hónap',
    '-30 days' => '30 Nap',
    '-15 days' => '15 Nap',
    '-5 days' => '5 Nap',
    '-1 days' => '1 Nap',
    '0 days' => '0 Nap',
];

$app_strings['LBL_NOT_AUTHORIZED'] = 'Not authorized';

$app_strings['LBL_AUTOFILL_MISSING_RELATE_MODULE'] = 'Autofill failed: related module is not configured.';
$app_strings['LBL_AUTOFILL_MISSING_RELATE_ID'] = 'Autofill failed: no related record selected.';
$app_strings['LBL_AUTOFILL_MISSING_UPDATE_FIELDS'] = 'Autofill failed: no fields configured for update.';

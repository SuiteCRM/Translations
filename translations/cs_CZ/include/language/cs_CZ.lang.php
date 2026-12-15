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
    'language_pack_name' => 'Čeština (Czech) - cs_CZ',
    'moduleList' => array(
        'Home' => 'Domů',
        'ResourceCalendar' => 'Kalendář zdrojů',
        'Contacts' => 'Kontakty',
        'Accounts' => 'Firmy',
        'Alerts' => 'Upozornění',
        'Opportunities' => 'Příležitosti',
        'Cases' => 'Případy',
        'Notes' => 'Poznámky',
        'Calls' => 'Hovory',
        'TemplateSectionLine' => 'Šablona řádku sekce',
        'Calls_Reschedule' => 'Přeplánování hovorů',
        'Emails' => 'Email',
        'EAPM' => 'EAPM',
        'Meetings' => 'Schůzky',
        'Tasks' => 'Úkoly',
        'Calendar' => 'Kalendář',
        'Leads' => 'Iniciativy',
        'Currencies' => 'Měny',
        'Activities' => 'Aktivity',
        'Bugs' => 'Chyby',
        'Feeds' => 'RSS',
        'iFrames' => 'Portál',
        'TimePeriods' => 'Časové intervaly',
        'ContractTypes' => 'Typy smluv',
        'Schedulers' => 'Plánovače',
        'Project' => 'Projekty',
        'ProjectTask' => 'Úkoly projektu',
        'Campaigns' => 'Kampaně',
        'CampaignLog' => 'Protokol kampaně',
        'Documents' => 'Dokumenty',
        'DocumentRevisions' => 'Revize dokumentu',
        'Connectors' => 'Konektory',
        'Roles' => 'Role',
        'Notifications' => 'Oznámení',
        'Sync' => 'Synchronizace',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'Uživatelé',
        'Employees' => 'Zaměstnanci',
        'Administration' => 'Administrace',
        'ACLRoles' => 'Role',
        'InboundEmail' => 'Inbound Email Accounts',
        'Releases' => 'Vydání',
        'Prospects' => 'Cíle',
        'Queues' => 'Fronty',
        'EmailMarketing' => 'Emailový marketing',
        'EmailTemplates' => 'E-mail - šablony',
        'ProspectLists' => 'Cíle - Seznamy',
        'SavedSearch' => 'Uložená hledání',
        'UpgradeWizard' => 'Průvodce aktualizací',
        'Trackers' => 'Sledování',
        'TrackerSessions' => 'Relace Sledování',
        'TrackerQueries' => 'Dotazy Sledování',
        'FAQ' => 'Často kladené dotazy',
        'Newsletters' => 'Bulletin',
        'SugarFeed' => 'SuiteCRM kanál',
        'SugarFavorites' => 'SuiteCRM Oblíbené',

        'OAuthKeys' => 'OAuth zákaznické klíče',
        'OAuthTokens' => 'OAuth tokeny',
        'OAuth2Clients' => 'OAuth klienti',
        'OAuth2Tokens' => 'OAuth tokeny',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Domů',
        'Dashboard' => 'Nástěnka',
        'Contacts' => 'Kontakt',
        'Accounts' => 'Firma',
        'Opportunities' => 'Příležitost',
        'Cases' => 'Případ',
        'Notes' => 'Poznámky',
        'Calls' => 'Hovor',
        'Emails' => 'E-mail',
        'EmailTemplates' => 'Vzor zprávy',
        'Meetings' => 'Schůzky',
        'Tasks' => 'Úkol',
        'Calendar' => 'Kalendář',
        'Leads' => 'Iniciativa',
        'Activities' => 'Aktivita',
        'History' => 'Historie',
        'Bugs' => 'Chyba',
        'KBDocuments' => 'KBDocument',
        'Feeds' => 'RSS',
        'iFrames' => 'Můj web',
        'TimePeriods' => 'Časový interval',
        'Project' => 'Projekty',
        'ProjectTask' => 'Úkol projektu',
        'Prospects' => 'Cíl',
        'Campaigns' => 'Kampaň',
        'Documents' => 'Dokumenty',
        'Sync' => 'Synchronizace',
        'Users' => 'Uživatel',
        'SugarFavorites' => 'SuiteCRM Oblíbené',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Ano',
        '2' => 'Ne',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Analytik',
        'Competitor' => 'Konkurent',
        'Customer' => 'Zákazník',
        'Integrator' => 'Integrátor',
        'Investor' => 'Investor',
        'Partner' => 'Partner',
        'Press' => 'Tisk',
        'Prospect' => 'Možný zákazník',
        'Reseller' => 'Distributor',
        'Other' => 'Jiné',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'Oděvy',
        'Banking' => 'Bankovnictví',
        'Biotechnology' => 'Biotechnologie',
        'Chemicals' => 'Chemický průmysl',
        'Communications' => 'Komunikace',
        'Construction' => 'Stavebnictví',
        'Consulting' => 'Poradenství',
        'Education' => 'Vzdělávání',
        'Electronics' => 'Elektronika',
        'Energy' => 'Energie',
        'Engineering' => 'Strojírenství',
        'Entertainment' => 'Zábava',
        'Environmental' => 'Životní prostředí',
        'Finance' => 'Finance',
        'Government' => 'Vláda',
        'Healthcare' => 'Zdravotnictví',
        'Hospitality' => 'Pohostinství',
        'Insurance' => 'Pojištění',
        'Machinery' => 'Strojírenství',
        'Manufacturing' => 'Výroba',
        'Media' => 'Média',
        'Not For Profit' => 'Neziskovka',
        'Recreation' => 'Rekreace',
        'Retail' => 'Maloobchod',
        'Shipping' => 'Doprava',
        'Technology' => 'Technologie',
        'Telecommunications' => 'Telekomunikace',
        'Transportation' => 'Přeprava',
        'Utilities' => 'Nástroje',
        'Other' => 'Jiné',
    ),
    'lead_source_default_key' => 'Živnostník',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Vstupní hovor',
        'Existing Customer' => 'Stávající zákazník',
        'Self Generated' => 'Živnostník',
        'Employee' => 'Zaměstnanec',
        'Partner' => 'Partner',
        'Public Relations' => 'Styk s veřejností',
        'Direct Mail' => 'Direct Mail',
        'Conference' => 'Konference',
        'Trade Show' => 'Obchodní výstava',
        'Web Site' => 'Webové stránky',
        'Word of mouth' => 'Ústně',
        'Email' => 'Email',
        'Campaign' => 'Kampaň',
        'Other' => 'Jiné',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Stávající obchod',
        'New Business' => 'Nový obchod',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Výnos',
        'Investment' => 'Investice',
        'Expected_Revenue' => 'Očekávaný výnos',
        'Budget' => 'Rozpočet',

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
    'opportunity_relationship_type_default_key' => 'Primární decision maker',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Primární decision maker',
        'Business Decision Maker' => 'Obchodní decision maker',
        'Business Evaluator' => 'Hodnotitel obchodu',
        'Technical Decision Maker' => 'Technický decision maker',
        'Technical Evaluator' => 'Hodnotitel technický',
        'Executive Sponsor' => 'Výkonný sponzor',
        'Influencer' => 'Influencer',
        'Other' => 'Jiné',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primární kontakt',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Primární kontakt',
        'Alternate Contact' => 'Alternativní Kontakt',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'Netto 15',
        'Net 30' => 'Netto 30',
    ),
    'sales_stage_default_key' => 'Průzkum',
    'sales_stage_dom' => array(
        'Prospecting' => 'Průzkum',
        'Qualification' => 'Kvalifikace',
        'Needs Analysis' => 'Vyžaduje analýzu',
        'Value Proposition' => 'Hodnota nabídky',
        'Id. Decision Makers' => 'Identifikace decision makers',
        'Perception Analysis' => 'Analýza vnímání',
        'Proposal/Price Quote' => 'Návrh/Cenová nabídka',
        'Negotiation/Review' => 'Vyjednávání/přezkum',
        'Closed Won' => 'Uzavřeno Vyhráno',
        'Closed Lost' => 'Uzavřeno Ztráta',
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
        'Call' => 'Hovor',
        'Meeting' => 'Schůzky',
        'Task' => 'Úkol',
        'Email' => 'Email',
        'Note' => 'Poznámky',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'Pan',
        'Ms.' => 'Slečna',
        'Mrs.' => 'Paní',
        'Miss' => 'Slečna',
        'Dr.' => 'Ph.D.',
        'Prof.' => 'prof.',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Pretty URL (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 minutu před',
        300 => '5 minut před',
        600 => '10 minut před',
        900 => '15 minut před',
        1800 => '30 minut před',
        3600 => '1 hodinu před',
        7200 => '2 hodiny před',
        10800 => '3 hodiny před',
        18000 => '5 hodin před',
        86400 => '1 den předem',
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
        3600 => '1 hodinu',
        7200 => '2 hodiny',
        10800 => '3 hodiny',
        18000 => '5 hours',
        86400 => '1 den',
    ),

    'task_priority_default' => 'Střední',
    'task_priority_dom' => array(
        'High' => 'Vysoká',
        'Medium' => 'Střední',
        'Low' => 'Nízká',
    ),
    'task_status_default' => 'Nezapočato',
    'task_status_dom' => array(
        'Not Started' => 'Nezahájeno',
        'In Progress' => 'V procesu',
        'Completed' => 'Dokončeno',
        'Pending Input' => 'Čekající vstup',
        'Deferred' => 'Odloženo',
    ),
    'meeting_status_default' => 'Plánováno',
    'meeting_status_dom' => array(
        'Planned' => 'Plánováno',
        'Held' => 'Proběhlo',
        'Not Held' => 'Neproběhlo',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'WebEx',
    ),
    'meeting_type_dom' => array(
        'Other' => 'Jiné',
        'Sugar' => 'SuiteCRM',
    ),
    'call_status_default' => 'Plánováno',
    'call_status_dom' => array(
        'Planned' => 'Plánováno',
        'Held' => 'Proběhlo',
        'Not Held' => 'Neproběhlo',
    ),
    'call_direction_default' => 'Odchozí',
    'call_direction_dom' => array(
        'Inbound' => 'Příchozí',
        'Outbound' => 'Odchozí',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'Nový',
        'Assigned' => 'Přiřazeno',
        'In Process' => 'V procesu',
        'Converted' => 'Převedený',
        'Recycled' => 'Recyklováno',
        'Dead' => 'Mrtev',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'Vysoká',
        'P2' => 'Střední',
        'P3' => 'Nízká',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Běžný uživatel',
        'Administrator' => 'Administrátor',
    ),
    'user_status_dom' => array(
        'Active' => 'Aktivní',
        'Inactive' => 'Neaktivní',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'E-mailový kód',
    ),
    'employee_status_dom' => array(
        'Active' => 'Aktivní',
        'Terminated' => 'Ukončeno',
        'Leave of Absence' => 'Nepřítomnost',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'MSN',
        'Yahoo!' => 'Yahoo!',
        'AOL' => 'AOL',
    ),
    'project_task_priority_options' => array(
        'High' => 'Vysoká',
        'Medium' => 'Střední',
        'Low' => 'Low',
    ),
    'project_task_priority_default' => 'Střední',

    'project_task_status_options' => array(
        'Not Started' => 'Nezahájeno',
        'In Progress' => 'V procesu',
        'Completed' => 'Dokončeno',
        'Pending Input' => 'Čekající vstup',
        'Deferred' => 'Zpožděno',
    ),
    'project_task_utilization_options' => array(
        '0' => 'žádný',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Koncept',
        'In Review' => 'V přezkumu',
        'Underway' => 'Probíhá',
        'On_Hold' => 'Pozastavený',
        'Completed' => 'Dokončeno',
    ),
    'project_status_default' => 'Koncept',

    'project_duration_units_dom' => array(
        'Days' => 'Dny',
        'Hours' => 'Hodiny',
    ),

    'activity_status_type_dom' => array(
        '' => '--žádné--',
        'active' => 'Aktivní',
        'inactive' => 'Neaktivní',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Firmy',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Firma',
        'Opportunities' => 'Příležitost',
        'Cases' => 'Případ',
        'Leads' => 'Iniciativa',
        'Contacts' => 'Kontakt', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Chyba',
        'Project' => 'Projekt',

        'Prospects' => 'Cíl',
        'ProjectTask' => 'Úkol projektu',

        'Tasks' => 'Úkol',

        'AOS_Contracts' => 'Smlouva',
        'AOS_Invoices' => 'Faktura',
        'AOS_Quotes' => 'Nabídka',
        'AOS_Products' => 'Produkt',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Firma',
        'Contacts' => 'Kontakt',
        'Opportunities' => 'Příležitost',
        'Campaigns' => 'Kampaň',
        'Tasks' => 'Úkol',
        'Emails' => 'Email',

        'Bugs' => 'Chyba',
        'Project' => 'Projekt',
        'ProjectTask' => 'Úkol projektu',
        'Prospects' => 'Cíl',
        'Cases' => 'Případ',
        'Leads' => 'Iniciativa',

        'Meetings' => 'Schůzky',
        'Calls' => 'Hovor',

        'AOS_Contracts' => 'Smlouva',
        'AOS_Invoices' => 'Faktura',
        'AOS_Quotes' => 'Nabídka',
        'AOS_Products' => 'Produkt',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Firma',
        'Contacts' => 'Kontakt',
        'Tasks' => 'Úkol',
        'Opportunities' => 'Příležitost',

        'Bugs' => 'Chyba',
        'Cases' => 'Případ',
        'Leads' => 'Iniciativa',

        'Project' => 'Projekt',
        'ProjectTask' => 'Úkol projektu',

        'Prospects' => 'Cíl',

        'AOS_Contracts' => 'Smlouva',
        'AOS_Invoices' => 'Faktura',
        'AOS_Quotes' => 'Nabídka',
        'AOS_Products' => 'Produkt',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Nabídky',
        'AOS_Invoices' => 'Faktury',
        'AOS_Contracts' => 'Kontrakty',
    ),
    'issue_priority_default_key' => 'Střední',
    'issue_priority_dom' => array(
        'Urgent' => 'Naléhavá',
        'High' => 'Vysoká',
        'Medium' => 'Střední',
        'Low' => 'Nízká',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Přijato',
        'Duplicate' => 'Kopírovat',
        'Closed' => 'Uzavřeno',
        'Out of Date' => 'Neaktuální',
        'Invalid' => 'Neplatné',
    ),

    'issue_status_default_key' => 'Nový',
    'issue_status_dom' => array(
        'New' => 'Nový',
        'Assigned' => 'Přiřazeno',
        'Closed' => 'Uzavřeno',
        'Pending' => 'Čekající',
        'Rejected' => 'Zamítnuto',
    ),

    'bug_priority_default_key' => 'Střední',
    'bug_priority_dom' => array(
        'Urgent' => 'Naléhavá',
        'High' => 'Vysoká',
        'Medium' => 'Střední',
        'Low' => 'Nízká',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Přijato',
        'Duplicate' => 'Kopírovat',
        'Fixed' => 'Opraveno',
        'Out of Date' => 'Neaktuální',
        'Invalid' => 'Neplatné',
        'Later' => 'Později',
    ),
    'bug_status_default_key' => 'Nový',
    'bug_status_dom' => array(
        'New' => 'Nový',
        'Assigned' => 'Přiřazeno',
        'Closed' => 'Uzavřeno',
        'Pending' => 'Čekající',
        'Rejected' => 'Zamítnuto',
    ),
    'bug_type_default_key' => 'Chyba',
    'bug_type_dom' => array(
        'Defect' => 'Porucha',
        'Feature' => 'Funkce',
    ),
    'case_type_dom' => array(
        'Administration' => 'Administrace',
        'Product' => 'Produkt',
        'User' => 'Uživatel',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Vnitřní',
        'Forum' => 'Fórum',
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
        'Accounts' => 'Firmy',
        'Activities' => 'Aktivity',
        'Bugs' => 'Chyby',
        'Calendar' => 'Kalendář',
        'Calls' => 'Hovory',
        'Campaigns' => 'Kampaně',
        'Cases' => 'Případy',
        'Contacts' => 'Kontakty',
        'Currencies' => 'Měny',
        'Dashboard' => 'Nástěnka',
        'Documents' => 'Dokumenty',
        'Emails' => 'Pošta',
        'Feeds' => 'Feedy',
        'Forecasts' => 'Předpověď',
        'Help' => 'Nápověda',
        'Home' => 'Domů',
        'Leads' => 'Iniciativy',
        'Meetings' => 'Schůzky',
        'Notes' => 'Poznámky',
        'Opportunities' => 'Příležitosti',
        'Outlook Plugin' => 'Outlook Plugin',
        'Projects' => 'Projekty',
        'Quotes' => 'Nabídky',
        'Releases' => 'Vydání',
        'RSS' => 'RSS',
        'Studio' => 'Studio',
        'Upgrade' => 'Aktualizace',
        'Users' => 'Uživatelé',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Plánování',
        'Active' => 'Aktivní',
        'Inactive' => 'Neaktivní',
        'Complete' => 'Kompletní',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Prodej po telefonu',
        'Mail' => 'Pošta',
        'Email' => 'Email',
        'Print' => 'Tisk',
        'Web' => 'Web',
        'Radio' => 'Rádio',
        'Television' => 'Televize',
        'NewsLetter' => 'Buletin',
        'Survey' => 'Dotazník',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Týdně',
        'Monthly' => 'Měsíčně',
        'Quarterly' => 'Čtvrtletně',
        'Annually' => 'Ročně',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'Leden',
        '2' => 'Únor',
        '3' => 'Březen',
        '4' => 'Duben',
        '5' => 'Květen',
        '6' => 'Červen',
        '7' => 'Červenec',
        '8' => 'Srpen',
        '9' => 'Září',
        '10' => 'Říjen',
        '11' => 'Listopad',
        '12' => 'Prosinec',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'Led',
        '2' => 'Úno',
        '3' => 'Bře',
        '4' => 'Dub',
        '5' => 'Květen',
        '6' => 'Črv',
        '7' => 'Črn',
        '8' => 'Srp',
        '9' => 'Zář',
        '10' => 'Říj',
        '11' => 'Lis',
        '12' => 'Pro',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Neděle',
        '2' => 'Pondělí',
        '3' => 'Úterý',
        '4' => 'Středa',
        '5' => 'Čtvrtek',
        '6' => 'Pátek',
        '7' => 'Sobota',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Ne',
        '2' => 'Po',
        '3' => 'Út',
        '4' => 'St',
        '5' => 'Čt',
        '6' => 'Pá',
        '7' => 'So',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'dop.',
        'pm' => 'odp.',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'dopoledne',
        'PM' => 'odpoledne',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Osobní',
        'group' => 'Skupina',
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
        'group' => 'Skupina',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Personal',
        'group' => 'Skupina',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Čekající',
        'running' => 'Běžící',
        'failed' => 'Selhalo',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Dokončeno'
    ],

    'dom_processes_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Čekající',
        'running' => 'Běžící',
        'failed' => 'Selhalo',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Dokončeno'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'Queueing',
        'processing' => 'Processing',
        'finalizing' => 'Finalizing',
        'completed' => 'Dokončeno',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'Personal',
        'group' => 'Skupina',
        'system' => 'Správa',
        'system-override' => 'System Override',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Aktivní',
        'Inactive' => 'Neaktivní',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Víceslovné vyhledávání',
      'single' => 'Jednoslovné vyhledávání',
    ],

    'dom_email_types' => array(
        'out' => 'Odesláno',
        'archived' => 'Archivováno',
        'draft' => 'Koncept',
        'inbound' => 'Příchozí',
        'campaign' => 'Kampaň',
    ),
    'dom_email_status' => array(
        'archived' => 'Archivováno',
        'closed' => 'Uzavřeno',
        'draft' => 'V konceptu',
        'read' => 'Číst',
        'replied' => 'Odpovězeno',
        'sent' => 'Odesláno',
        'send_error' => 'Chyba při odesílání',
        'unread' => 'Nepřečteno',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Archivováno',
    ),

    'dom_email_server_type' => array(
        '' => '--Žádné--',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '--Žádné--',
        'createcase' => 'Přidat případ',
        'bounce' => 'Nedoručené emaily',
    ),
    'dom_email_distribution' => array(
        '' => '--Žádné--',
        'direct' => 'Přímé přirazení',
        'roundRobin' => 'Round-Robin',
        'leastBusy' => 'Nejméně vytížený',
    ),
    'dom_email_errors' => array(
        1 => 'Vyberte jen jednoho uživatele při Přímém přiřazování položek.',
        2 => 'Při Přímém přiřazování položek musíte přiřazovat jen zaškrtnuté položky.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Ano',
        'bool_false' => 'Ne',
    ),
    'dom_int_bool' => array(
        1 => 'Ano',
        0 => 'Ne',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Ano',
        '0' => 'Ne',
    ),
    'dom_switch_bool' => array(
        'on' => 'Ano',
        'off' => 'Ne',
        '' => 'Ne',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'Emailový klient SuiteCRM',
        'mailto' => 'Externí mailový klient',
    ),

    'dom_editor_type' => array(
        'none' => 'Přímé Html',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Výchozí formát e-mailu',
        'html' => 'HTML email',
        'plain' => 'Prostý textový email',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Minulý čas spuštění, nespuštěno',
        'ready' => 'Připraveno',
        'in progress' => 'V procesu',
        'failed' => 'Selhalo',
        'completed' => 'Dokončeno',
        'no curl' => 'Nespuštěno: cURL není dostupné',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Aktivní',
        'Inactive' => 'Neaktivní',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Minuty',
        'hour' => 'Hodiny',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Marketing',
        'Knowledege Base' => 'Znalostní báze',
        'Sales' => 'Prodej',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Archivováno',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'Nepřímý marketing',
        'Product Brochures' => 'Produktové letáky',
        'FAQ' => 'Často kladené dotazy',
    ),

    'document_status_dom' => array(
        'Active' => 'Aktivní',
        'Draft' => 'Koncept',
        'FAQ' => 'Často kladené dotazy',
        'Expired' => 'Vypršelo',
        'Under Review' => 'Probíhá přezkum',
        'Pending' => 'Čekající',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Spojování mailů',
        'eula' => 'EULA',
        'nda' => 'Smlouva o mlčenlivosti',
        'license' => 'Licenční ujednání',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Přijato',
        'decline' => 'Odmítnout',
        'tentative' => 'Předběžný',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Přijato',
        'decline' => 'Odmítnuté',
        'tentative' => 'Předběžný',
        'none' => 'Žádný',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'Žádný',
        'Daily' => 'Denně',
        'Weekly' => 'Týdně',
        'Monthly' => 'Měsíčně',
        'Yearly' => 'Ročně',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'dnů',
        'Weekly' => 'týdnů',
        'Monthly' => 'měsíců',
        'Yearly' => 'roků',
    ),

    'duration_dom' => array(
        '' => 'Žádný',
        '900' => '15 minut',
        '1800' => '30 minut',
        '2700' => '45 minut',
        '3600' => '1 hodinu',
        '5400' => '1,5 hodiny',
        '7200' => '2 hodiny',
        '10800' => '3 hodiny',
        '21600' => '6 hodin',
        '86400' => '1 den',
        '172800' => '2 dny',
        '259200' => '3 dny',
        '604800' => '1 týden',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Výchozí',
        'seed' => 'Zdroj',
        'exempt_domain' => 'Seznam blokací - dle domény',
        'exempt_address' => 'Seznam blokací - dle e-mailové adresy',
        'exempt' => 'Seznam blokací - dle id',
        'test' => 'Test',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Aktivní',
        'draft' => 'Koncept',
        'scheduled' => 'Naplánováno',
        'pending_send' => 'Pending Send',
        'aborted' => 'Aborted',
        'sending' => 'Sending',
        'sent' => 'Odesláno',
        'paused' => 'Paused',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Prevent sending to duplicate records and email addresses',
        'record' => 'Prevent sending to duplicate records',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'Nezahájeno',
        'in_progress' => 'V procesu',
        'finished' => 'Finished',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legacy',
        'marketing' => 'Marketing',
        'survey' => 'Dotazník',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'Nedoručené zprávy, další',
        'invalid email' => 'Nedoručené zprávy, neplatné emaily',
        'link' => 'Proklikávací odkaz',
        'viewed' => 'Přečtené zprávy',
        'removed' => 'Opted Out',
        'lead' => 'Vytvořené Iniciativy',
        'contact' => 'Kontakty vytvořeny',
        'blocked' => 'Zakázáno adresou nebo doménou',
        'Survey' => 'Survey answered',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Kontakty',
        'Users' => 'Uživatelé',
        'Prospects' => 'Cíle',
        'Leads' => 'Iniciativy',
        'Accounts' => 'Firmy',
    ),
    'merge_operators_dom' => array(
        'like' => 'Obsahuje',
        'exact' => 'Přesně',
        'start' => 'Začíná s',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Ano',
        'false' => 'Ne',
        'required' => 'Povinné',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Zablokováno',
        1 => 'Aktivní',
        2 => 'Hledání',
        3 => 'Výchozí vybraný filtr',
        4 => 'Pouze filtr',
    ),

    'projects_priority_options' => array(
        'high' => 'Vysoká',
        'medium' => 'Střední',
        'low' => 'Nízká',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Nezahájeno',
        'inprogress' => 'V procesu',
        'completed' => 'Dokončeno',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Rozbalit legendu',
        'collapselegend' => 'Sbalit legendu',
        'clickfordrilldown' => 'Kliknout pro rozbalení',
        'detailview' => 'Více podrobností...',
        'piechart' => 'Koláčový graf',
        'groupchart' => 'Skupinový graf',
        'stackedchart' => 'Seskupený graf',
        'barchart' => 'Sloupcový graf',
        'horizontalbarchart' => 'Vodorovný sloupcový graf',
        'linechart' => 'Čárový graf',
        'noData' => 'Data nejsou k dispozici',
        'print' => 'Tisk',
        'pieWedgeName' => 'sekce',
    ),
    'release_status_dom' => array(
        'Active' => 'Aktivní',
        'Inactive' => 'Neaktivní',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TSL',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Jednoduché uvozovky (&#39;)',
        '"' => 'Dvojité uvozovky (&#34;)',
        '' => 'Žádný',
        'other' => 'Jiné:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '.',
        ':' => ':',
        '|' => '|',
        'other' => 'Jiné:',
    ),
    'link_target_dom' => array(
        '_blank' => 'Nové okno',
        '_self' => 'Stejné okno',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Automaticky neaktualizovat',
        '30' => 'Každých 30 sekund',
        '60' => 'Každou 1 minutu',
        '180' => 'Každé 3 minuty',
        '300' => 'Každých 5 minut',
        '600' => 'Každých 10 minut',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Nikdy',
        '30' => 'Každých 30 vteřin',
        '60' => 'Každou 1 minutu',
        '180' => 'Každé 3 minuty',
        '300' => 'Každých 5 minut',
        '600' => 'Každých 10 minut',
    ),
    'date_range_search_dom' => array(
        '=' => 'Rovná se',
        'not_equal' => 'Není na',
        'greater_than' => 'Po',
        'less_than' => 'Před',
        'last_7_days' => 'Posledních 7 dní',
        'next_7_days' => 'Následujících 7 dní',
        'last_30_days' => 'Posledních 30 dní',
        'next_30_days' => 'Následujících 30 dní',
        'last_month' => 'Minulý měsíc',
        'this_month' => 'Aktuální měsíc',
        'next_month' => 'Následující měsíc',
        'last_year' => 'Minulý rok',
        'this_year' => 'Letos',
        'next_year' => 'Následující rok',
        'between' => 'Mezi',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Rovná se',
        'not_equal' => 'Není rovno',
        'greater_than' => 'Větší než',
        'greater_than_equals' => 'Větší nebo rovno',
        'less_than' => 'Menší než',
        'less_than_equals' => 'Menší nebo rovno',
        'between' => 'Mezi',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Kopírovat',
        'move' => 'Přesunout',
        'donothing' => 'Nedělat nic',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Výsledky',
    'ERR_SEARCH_INVALID_QUERY' => 'Při vyhledávání došlo k chybě. Syntaxe vašeho dotazu nemusí být správná.',
    'ERR_SEARCH_NO_RESULTS' => 'Žádné výsledky neodpovídají vašim kritériím vyhledávání. Zkuste rozšířit vyhledávání.',
    'LBL_SEARCH_PERFORMED_IN' => 'Vyhledávání provedeno v',
    'LBL_EMAIL_CODE' => 'E-mailový kód:',
    'LBL_SEND' => 'Odeslat',
    'LBL_SEND_BUTTON_TITLE' => 'Odeslat',
    'LBL_LOGOUT' => 'Odhlásit',
    'LBL_LOGOUT_SUCCESS' => 'Odhlášení bylo úspěšné',
    'LBL_LOGGED_OUT_MESSAGE' => 'Byli jste odhlášeni',
    'LBL_LOGIN_AGAIN' => 'To login again ',
    'LBL_TOUR_NEXT' => 'Další',
    'LBL_TOUR_SKIP' => 'Přeskočit',
    'LBL_TOUR_BACK' => 'Zpět',
    'LBL_TOUR_TAKE_TOUR' => 'Prohlídnout',
    'LBL_MOREDETAIL' => 'Více podrobností', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Editovat zde', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'Zobrazit', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Filtr', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Přidat', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Přidat e-mailovou adresu', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Skrýt/zobrazit', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Smazat', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Vyprázdnit', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'vCard', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Odebrat', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Odebrat e-mailovou adresu', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Opt Out',
    'LBL_ID_FF_INVALID' => 'Zneplatni',
    'LBL_ADD' => 'Přidat', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Logo společnosti', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Vyskakovací okna konektorů',
    'LBL_CLOSEINLINE' => 'Zavřít',
    'LBL_VIEWINLINE' => 'Zobrazit',
    'LBL_INFOINLINE' => 'Informace',
    'LBL_PRINT' => 'Tisk',
    'LBL_HELP' => 'Nápověda',
    'LBL_ID_FF_SELECT' => 'Označit',
    'DEFAULT' => 'Základní',
    'LBL_SORT' => 'Řazení',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Povolit SMTP přes SSL nebo TLS?',
    'LBL_NO_ACTION' => 'Neexistuje žádná akce se jménem: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Nejsou k dispozici žádné akce.',
    'LBL_NO_DATA' => 'Žádná data',

    'LBL_ROUTING_FLAGGED' => 'přiznaky',
    'LBL_ROUTING_TO' => 'k',
    'LBL_ROUTING_TO_ADDRESS' => 'na adresu',
    'LBL_ROUTING_WITH_TEMPLATE' => 'se šablonou',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Tento záznam nyní obsahuje hodnoty v polích Telefon do práce a Adresu. Pro přepsání těchto hodnot následujícím Telefonem do práce a Adresou Firmy, které jste zvolili, klikněte na "OK". Pro zachování současných hodnot, klikněte na "Zrušit".',
    'LBL_DROP_HERE' => '[Pustit zde]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Předvyplnit Gmail&#153; výchozí',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Název',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Vlastnosti serveru odchozí pošty',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'SMTP heslo',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP port',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'SMTP server',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP uživatelské jméno',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Výchozí',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Varování: Chybějící uživatelské jméno a heslo pro odchozí poštovní účet.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Please set an External OAuth Connection.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Warning: A password has not been set.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Warning: Missing credentials',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Nastavte e-mailové účty pro zobrazení příchozích e-mailů z vašich e-mailových účtů.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Zadejte informace o emailovém serveru SMTP pro odchozí e-mail.',
    'ERR_TIMEOUT' => "Forced failure on timeout",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Dokončeno',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Vyprázdnit',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Komu:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Kopie:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Skrytá kopie:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'Komu/Kopie/Skrytá',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'Emailová adresa',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Filtr',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Jméno',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Žádné adresy nenalezeny',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Uložit a přidat do adresáře',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Vyberte příjemce e-mailu',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Adresář',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Varování! Odchozí účet, který se pokoušíte smazat je propojen s existujícím příchozím účtem. Opravdu chcete pokračovat?',
    'LBL_EMAIL_ADDRESSES' => 'Email Addresses',
    'LBL_EMAIL' => 'Email',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'Emailová adresa',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'Potvrdil jste, že vaše e-mailová adresa je přihlášen k odběru: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'E-mailovou adresu nelze potvrdit',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Importovat do SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Přiřazení',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Připojit',
    'LBL_EMAIL_ATTACHMENT' => 'Připojit',
    'LBL_EMAIL_ATTACHMENTS' => 'Z místního systému',
    'LBL_EMAIL_ATTACHMENTS2' => 'Z SuiteCRM dokumentů',
    'LBL_EMAIL_ATTACHMENTS3' => 'Přílohy šablony',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Soubor',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Dokument',
    'LBL_EMAIL_BCC' => 'Skrytá kopie',
    'LBL_EMAIL_CANCEL' => 'Zrušit',
    'LBL_EMAIL_CC' => 'Kopie',
    'LBL_EMAIL_CHARSET' => 'Znaková sada',
    'LBL_EMAIL_CHECK' => 'Zkontrolovat poštu',
    'LBL_EMAIL_CHECKING_NEW' => 'Zjišťování nových emailů',
    'LBL_EMAIL_CHECKING_DESC' => 'Chvilku prosím... <br><br>Pokud je to první kontrola poštovního účtu, může to chvíli trvat.',
    'LBL_EMAIL_CLOSE' => 'Zavřít',
    'LBL_EMAIL_COFFEE_BREAK' => 'Kontrola nových emailů <br /><br />Velké emailové účty mohou trvat dlouho.',

    'LBL_EMAIL_COMPOSE' => 'Email',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Zadejte příjemce tohoto e-mailu.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Tělo emailu je prázdné. Přesto odeslat?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Email nemá předmět. Přesto odeslat?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(žádný předmět)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Zadejte prosím platnou adresu pro pole Komu, Kopie a Skrytá',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Zahodit tento e-mail?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Opravdu chcete smazat tento podpis?',

    'LBL_EMAIL_SENT_SUCCESS' => 'E-mail odeslán',

    'LBL_EMAIL_CREATE_NEW' => '--Vytvořit při uložení--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Vícenásobný',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Prázdný',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Datum odeslání odesílatelem',
    'LBL_EMAIL_DATE_TODAY' => 'Dnes',
    'LBL_EMAIL_DELETE' => 'Smazat',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Smazat vybrané zprávy?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'E-mail úspěšně smazán.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Mazání zprávy',
    'LBL_EMAIL_DETAILS' => 'Detaily',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Při práci s kontakty bude použita pouze Primární adresa.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Vysypávání koše',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Mazání odchozího serveru',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Vyprázdnit soubory mezipaměti',
    'LBL_EMAIL_EMPTY_MSG' => 'Žádné e-maily k zobrazení.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Žádné e-mailové adresy k zobrazení.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Název adresáře musí být jedinečný a nesmí být prázdný. Zkuste to prosím znovu.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Nelze smazat adresář. Adresář nebo jeho podadresář má propojeny s emailovou schránku.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Z kontextu nelze určit zamýšlený adresář. Zkuste to znovu.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Zkontrolujte prosím nastavení.',
    'LBL_EMAIL_ERROR_DESC' => 'Byly zjištěny chyby: ',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'Nemáte přístup do této sekce. Pro umožnění přístupu kontaktujte svého systémového administrátora.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'Názvy adresářů SuiteCRM musí být unikátní.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Zadejte prosím nějaká kritéria vyhledávání.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Došlo k chybě',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Zpráva byla odebrána ze serveru',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Zpráva byla ze serveru buď odebrána nebo přesunuta do jiné složky',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Připojení k poštovnímu serveru se nezdařilo. Kontaktujte prosím správce',
    'LBL_EMAIL_ERROR_MOVE' => 'Přesunování emailů mezi servery a/nebo emailovými učty není aktuálně podporováno.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Chyba přesunu',
    'LBL_EMAIL_ERROR_NAME' => 'Název je povinný.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Adresa "Od" je povinná. Zadejte prosím platnou e-mailovou adresu.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Vyberte prosím soubor.',
    'LBL_EMAIL_ERROR_SERVER' => 'Adresa mail serveru je povinná.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Emailový účet možná nebyl uložen.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Při komunikaci s poštovním serverem došlo k chybě.',
    'LBL_EMAIL_ERROR_USER' => 'Přihlašovací jméno je povinné.',
    'LBL_EMAIL_ERROR_PORT' => 'Port poštovního serveru je povinný.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'Protokol poštovního serveru je povinný.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Sledovaná složka je povinná.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Složka Koš je povinná.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Tato informace není dostupná',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Není zadán žádný server odchozí pošty.',
    'LBL_EMAIL_ERROR_SENDING' => 'Chyba při odesílání emailu. Obraťte se prosím na správce pro pomoc.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Složky',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Přidat',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Přidat novou složku',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Přejmenovat složku',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Uložit',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Přidat tuto složku do',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Tuto složku nelze změnit',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Opravdu chcete smazat tuto složku?\nTento krok nelze vzít zpět.\nMazání složek platí i pro všechny podsložky.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Nový název složky',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Před provedením této akce vyberte složku.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Správa složek',

    'LBL_EMAIL_FORWARD' => 'Přeposlat',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Staženo [[count]] z [[total]] e-mailů',
    'LBL_EMAIL_FROM' => 'Odesílatel',
    'LBL_EMAIL_GROUP' => 'skupina',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Skupina',
    'LBL_EMAIL_HOME_FOLDER' => 'Domů',
    'LBL_EMAIL_IE_DELETE' => 'Smazání poštovního účtu',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Smazání podpisu',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Opravdu chcete smazat tento e-mailový účet?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Smazání bylo úspěšné.',
    'LBL_EMAIL_IE_SAVE' => 'Ukládání informací o emailovém účtu',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Importování emailu',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Importovat do SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Nastavení importu',
    'LBL_EMAIL_INVALID' => 'Neplatné',
    'LBL_EMAIL_LOADING' => 'Nahrávání...',
    'LBL_EMAIL_MARK' => 'Označit',
    'LBL_EMAIL_MARK_FLAGGED' => 'Příznak',
    'LBL_EMAIL_MARK_READ' => 'Přečteno',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'Bez příznaku',
    'LBL_EMAIL_MARK_UNREAD' => 'Nepřečteno',
    'LBL_EMAIL_ASSIGN_TO' => 'Přiřadit k',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Vytvořit složku',
    'LBL_EMAIL_MENU_COMPOSE' => 'Napsat komu',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Smazat složku',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Vyprázdnit koš',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Synchronizovat',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Vyprázdnit soubory mezipaměti',
    'LBL_EMAIL_MENU_REMOVE' => 'Odebrat',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Přejmenovat složku',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Přejmenování složky',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Prosím vyberte před vyzkoušením této operace.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Vytvořit složku (vzdálenou nebo v SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Vytvořit složku (vzdálenou nebo v SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Vyprázdní koše vašich emailových účtů',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Označit tyto emaily jako přečtené',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Označit tyto emaily jako Bez příznaku',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Přejmenovat složku (vzdálenou nebo v SuiteCRM)',

    'LBL_EMAIL_MESSAGES' => 'zprávy',

    'LBL_EMAIL_ML_NAME' => 'Název seznamu',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Vybrané adresy seznamu',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Dostupné adresy seznamu',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-Klik</b> pro vícenásobný výběr<br />(Mac uživatelé <b>CMD-Klik</b>)',

    'LBL_EMAIL_NO' => 'Ne',
    'LBL_EMAIL_NOT_SENT' => 'Systém nemůže zpracovat Váš požadavek. Obraťte se na správce systému.',

    'LBL_EMAIL_OK' => 'OK',
    'LBL_EMAIL_ONE_MOMENT' => 'Chvilku strpení prosím...',
    'LBL_EMAIL_OPEN_ALL' => 'Otevřít více zpráv',
    'LBL_EMAIL_OPTIONS' => 'Volby',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Rychlé psaní',
    'LBL_EMAIL_OPT_OUT' => 'Opted Out',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Opt Out a neplatné',
    'LBL_EMAIL_PERFORMING_TASK' => 'Provádím úkol',
    'LBL_EMAIL_PRIMARY' => 'Primární',
    'LBL_EMAIL_PRINT' => 'Tisk',

    'LBL_EMAIL_QC_BUGS' => 'Chyba',
    'LBL_EMAIL_QC_CASES' => 'Případ',
    'LBL_EMAIL_QC_LEADS' => 'Iniciativa',
    'LBL_EMAIL_QC_CONTACTS' => 'Kontakt',
    'LBL_EMAIL_QC_TASKS' => 'Úkol',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Příležitost',
    'LBL_EMAIL_QUICK_CREATE' => 'Rychlé vytvoření',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Obnovení složek',
    'LBL_EMAIL_RELATE_TO' => 'Vazba',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Zobrazit vztahy',
    'LBL_EMAIL_RECORD' => 'Záznam emailu',
    'LBL_EMAIL_REMOVE' => 'Odebrat',
    'LBL_EMAIL_REPLY' => 'Odpovědět',
    'LBL_EMAIL_REPLY_ALL' => 'Odpovědět všem',
    'LBL_EMAIL_REPLY_TO' => 'Odpovědět komu',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Získávání zprávy',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Získávání záznamu emailu',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Vyberte prosím pouze jeden záznam emailu',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Návrat do předchozího modulu?',
    'LBL_EMAIL_REVERT' => 'Vrátit',
    'LBL_EMAIL_RELATE_EMAIL' => 'Související Email',

    'LBL_EMAIL_RULES_TITLE' => 'Správa pravidel',

    'LBL_EMAIL_SAVE' => 'Uložit',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Uložit a odpovědět',
    'LBL_EMAIL_SAVE_DRAFT' => 'Uložit koncept',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Datum od',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Datum do',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Žádné výsledky neodpovídají vašim kritériím vyhledávání.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Výsledky vyhledávání',

    'LBL_EMAIL_SELECT' => 'Vybrat',

    'LBL_EMAIL_SEND' => 'Odeslat',
    'LBL_EMAIL_SENDING_EMAIL' => 'Odesílání emailu',

    'LBL_EMAIL_SETTINGS' => 'Nastavení',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Email Settings',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Emailové účty',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Vyprázdnit formulář',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Zkontrolovat novou poštu',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Adresa Od',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'E-mailová adresa pro testovací oznámení:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Jméno odesílatele',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Odpovědět na adresu',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Synchronizovat všechny emailové účty',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Email byl odeslán na zadanou emailovou adresu pomocí zadaného nastavení odchozí pošty. Zkontrolujte, zda byl email doručen pro ověření správnosti nastavení.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'Zobrazit celý protokol SMTP',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Provézt celkovou synchronizaci?\nVelké emailové účty mohou trvat několik minut.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Klepněte na klávesu Shift nebo klávesu Ctrl  pro vybrání více složek.',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Obecné',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Vytvořit skupinové adresáře',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Upravit skupinový adresář',

    'LBL_EMAIL_SETTINGS_NAME' => 'Jméno',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Aktivace těchto nastavení může vyžadovat obnovu stránky.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Získávání emailového účtu',
    'LBL_EMAIL_SETTINGS_SAVED' => 'Nastavení bylo uloženo.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Odeslat email jako prostý text',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Počet emailů na stránce',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Vizuální nastavení',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Preference',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Dostupné uživatelské adresáře',
    'LBL_EMAIL_ERROR_PREPEND' => 'Došlo k chybě e-mailu:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'Zvolený server odchozí pošty pro emailový účet je neplatný. Zkontrolujte nastavení, nebo zvolte jiný poštovní server pro poštovní účet.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Odchozí poštovní server není nakonfigurován pro odesílání e-mailů. Nakonfigurujte server pro odchozí poštu nebo vyberte server odchozí pošty, který používáte v nastavení >> poštovní účet.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Výchozí podpis',
    'LBL_EMAIL_SIGNATURES' => 'Podpisy:',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo! Mail',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Jiné',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Vzdálené adresáře ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[ SuiteCRM adresáře]',
    'LBL_EMAIL_SUBJECT' => 'Předmět',
    'LBL_EMAIL_SUCCESS' => 'Úspěšně',
    'LBL_EMAIL_SUITE_FOLDER' => 'SuiteCRM adresář',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Text šablony e-mailu je prázdný',
    'LBL_EMAIL_TEMPLATES' => 'Šablony',
    'LBL_EMAIL_TO' => 'Příjemce',
    'LBL_EMAIL_VIEW' => 'Zobrazit',
    'LBL_EMAIL_VIEW_HEADERS' => 'Zobrazit záhlaví',
    'LBL_EMAIL_VIEW_RAW' => 'Zobrazit hrubý email',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Tato funkcionalita není pro POP3 podporována.',
    'LBL_DEFAULT_LINK_TEXT' => 'Výchozí text odkazu.',
    'LBL_EMAIL_YES' => 'Ano',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Odeslat zkušební E-mail',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Testovací E-mail odeslán',
    'LBL_EMAIL_MESSAGE_NO' => 'Zpráva č.',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Import úspěšný',
    'LBL_EMAIL_IMPORT_FAIL' => 'Import se nezdařil, protože zpráva je již importována nebo odstraněna ze serveru',

    'LBL_LINK_NONE' => 'Žádný',
    'LBL_LINK_ALL' => 'Všechno',
    'LBL_LINK_RECORDS' => 'Záznamy',
    'LBL_LINK_SELECT' => 'Vybrat',
    'LBL_LINK_ACTIONS' => 'AKCE',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Potvrdit',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Chcete uzavřít tento #module#?',
    'LBL_INVALID_FILE_EXTENSION' => 'Neplatná přípona souboru',

    'ERR_AJAX_LOAD' => 'Došlo k chybě:',
    'ERR_AJAX_LOAD_FAILURE' => 'Při zpracování vašeho požadavku došlo k chybě, opakujte akci později.',
    'ERR_AJAX_LOAD_FOOTER' => 'Pokud potíže potrvají, požádejte správce aby zakázal Ajax pro tento modul',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'Oddělovač desetinného místa se musí lišit od oddělovače tisíců.\\n\\n Změňte prosím hodnoty.',
    'ERR_DELETE_RECORD' => 'Pro smazání kontaktu musí být zadáno číslo záznamu.',
    'ERR_EXPORT_DISABLED' => 'Exporty zakázány',
    'ERR_EXPORT_TYPE' => 'Chyba Exportu ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'neplatná emailová adresa.',
    'ERR_INVALID_FILE_REFERENCE' => 'Neplatný odkaz na soubor',
    'ERR_NO_HEADER_ID' => 'Tato funkcionalita není v tomto motivu podporována.',
    'ERR_NOT_ADMIN' => 'Neautorizovaný přístup k administraci.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'Nemáte oprávnění k zobrazení této stránky. Obraťte se na správce systému.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'Nemáte oprávnění k zobrazení této stránky. Přesměrování na domovskou stránku...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Chybí povinné pole:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Neplatné povinné pole:',
    'ERR_INVALID_VALUE' => 'Neplatná hodnota:',
    'ERR_NO_SUCH_FILE' => 'Soubor v systému neexistuje.',
    'ERR_NO_SINGLE_QUOTE' => 'Nelze použít jednoduchou uvozovku pro ',
    'ERR_NOTHING_SELECTED' => 'Prosím vyberte si, než budeme pokračovat.',
    'ERR_SELF_REPORTING' => 'Uživatel nemůže reportovat sám sobě.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Žádné odpovídající položky pro pole:',
    'ERR_SQS_NO_MATCH' => 'Žádná shoda',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Pro definici meta-dat, prosím, určete klíč v atributu displayParams.',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Chyba: Název portálu je již přiřazen jinému kontaktu.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Pole hodnota není kompatibilní s přesností.',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Došlo k chybě při pokusu o uložení do externího účtu.',
    'ERR_NO_DB' => 'Nelze se připojit k databázi. Pro podrobnosti viz suitecrm.log (0).',
    'ERR_DB_FAIL' => 'Databáze selhala. Prosím zkontrolujte SuiteCRM chybový log pro více detailů.',
    'ERR_DB_VERSION' => 'SuiteCRM {0} soubory mohou být použity pouze s SuiteCRM {1} databází.',

    'LBL_ACCOUNT' => 'Firma',
    'LBL_ACCOUNTS' => 'Firmy',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Aktivity',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Zobrazit shrnutí',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'View Summary',
    'LBL_ADD_BUTTON' => 'Přidat',
    'LBL_ADD_DOCUMENT' => 'Přidat dokument',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Přidat do seznamu cílů',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Přidat kontakty do seznamu cílů',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Kliknutím uzavřete',
    'LBL_ADDITIONAL_DETAILS' => 'Další detaily',
    'LBL_ADMIN' => 'Admin',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Archiv',
    'LBL_ASSIGNED_TO_USER' => 'Přiřazeno uživateli',
    'LBL_ASSIGNED_TO' => 'Přiřazeno k:',
    'LBL_BACK' => 'Zpět',
    'LBL_BILLING_ADDRESS' => 'Účetní adresa',
    'LBL_QUICK_CREATE' => 'Vytvořit ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Open Source CRM',
    'LBL_BUGS' => 'Chyby',
    'LBL_BY' => 'od',
    'LBL_CALLS' => 'Hovory',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Odeslat emaily kampaně ve frontě',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Odeslat',
    'LBL_CASE' => 'Případ',
    'LBL_CASES' => 'Případy',
    'LBL_CHANGE_PASSWORD' => 'Změnit heslo',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Grafy',
    'LBL_QUICK_CHARTS' => 'Rychlé grafy',
    'LBL_QUICK_HISTORY' => 'Timeline',
    'LBL_CHECKALL' => 'Zatrhnout vše',
    'LBL_CITY' => 'Město',
    'LBL_CLEAR_BUTTON_LABEL' => 'Vyprázdnit',
    'LBL_CLEAR_BUTTON_TITLE' => 'Vyprázdnit',
    'LBL_CLEARALL' => 'Vyprázdnit vše',
    'LBL_CLOSE_BUTTON_TITLE' => 'Zavřít',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Zavřít a vytvořit nový',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Zavřít a vytvořit nový',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Otevřené položky',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Nová zpráva',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Compose Email',
    'LBL_SEARCH_DROPDOWN_YES' => 'Ano',
    'LBL_SEARCH_DROPDOWN_NO' => 'Ne',
    'LBL_CONTACT_LIST' => 'Seznam kontaktů',
    'LBL_CONTACT' => 'Kontakt',
    'LBL_CONTACTS' => 'Kontakty',
    'LBL_CONTRACT' => 'Smlouva',
    'LBL_CONTRACTS' => 'Smlouvy',
    'LBL_COUNTRY' => 'Kraj:',
    'LBL_CREATE_BUTTON_LABEL' => 'Přidat',
    'LBL_CREATED_BY_USER' => 'Vytvořeno dle Uživatele',
    'LBL_CREATED_BY' => 'Vytvořeno',
    'LBL_CREATED_USER' => 'Vytvořeno dle Uživatele',
    'LBL_CREATED' => 'Vytvořil',
    'LBL_CURRENT_USER_FILTER' => 'My Items',
    'LBL_CURRENCY' => 'Měna:',
    'LBL_DOCUMENTS' => 'Dokumenty',
    'LBL_DATE_ENTERED' => 'Datum vytvoření:',
    'LBL_DATE_MODIFIED' => 'Datum změny:',
    'LBL_EDIT_BUTTON' => 'Upravit',
    'LBL_DUPLICATE_BUTTON' => 'Kopírovat',
    'LBL_DELETE_BUTTON' => 'Smazat',
    'LBL_DELETE' => 'Smazat',
    'LBL_DELETED' => 'Vymazáno',
    'LBL_LIMIT' => 'Limit: ',
    'LBL_DIRECT_REPORTS' => 'Přímé Reporty',
    'LBL_DONE_BUTTON_LABEL' => 'Hotovo',
    'LBL_DONE_BUTTON_TITLE' => 'Hotovo',
    'LBL_FAVORITES' => 'Oblíbené položky',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'Prosím vyberte soubor vCard',
    'LBL_EMPTY_REQUIRED_VCARD' => 'vCard nemá všechna požadovaná pole pro tento modul. Pro více informací navštivte sugarcrm.log',
    'LBL_VCARD_ERROR_FILESIZE' => 'Nahraný soubor překračuje limit velikosti 30000 bajtů, který byl zadán v HTML formuláři.',
    'LBL_VCARD_ERROR_DEFAULT' => 'Došlo k chybě nahrávání souboru vCard. Pro více informací navštivte sugarcrm.log',
    'LBL_IMPORT_VCARD' => 'VCard import:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Importovat vCard',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Import vCard',
    'LBL_VIEW_BUTTON' => 'Zobrazit',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Odeslat jako PDF',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'Email as PDF',
    'LBL_EMAILS' => 'Pošta',
    'LBL_EMPLOYEES' => 'Zaměstnanci',
    'LBL_ENTER_DATE' => 'Vložit datum',
    'LBL_EXPORT' => 'Exportovat',
    'LBL_FAVORITES_FILTER' => 'My Favorites',
    'LBL_GO_BUTTON_LABEL' => 'GO',
    'LBL_HIDE' => 'Skrýt',
    'LBL_HISTORY' => 'Historie',
    'LBL_NEW' => 'Nový',
    'LBL_ID' => 'ID',
    'LBL_IMPORT' => 'Importovat',
    'LBL_IMPORT_STARTED' => 'Import spuštěn: ',
    'LBL_LAST_VIEWED' => 'Poslední prohlížené',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Iniciativy',
    'LBL_LESS' => 'méně',
    'LBL_CAMPAIGN' => 'Kampaň:',
    'LBL_CAMPAIGNS' => 'Kampaně',
    'LBL_CAMPAIGNLOG' => 'Protokol kampaně',
    'LBL_CAMPAIGN_CONTACT' => 'Kampaně',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'Žádný',
    'LBL_CAMPAIGN_CHARTS' => 'Campaign Charts',
    'LBL_EMAIL_MARKETING_CHARTS' => 'Email Marketing Charts',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Fronta zpráv',
    'LBL_CAMPAIGN_SEND_STATUS' => 'Campaign Send Status',
    'LBL_CAMPAIGN_SEND_ERROR_THRESHOLD_EXCEEDED' => 'Error threshold per batch (%d) reached: %s',
    'LBL_CAMPAIGN_SEND_FAILURE_THRESHOLD_EXCEEDED' => 'Failure threshold per batch of %d exceeded',
    'LBL_EMAIL_MARKETING_SEND_STATUS' => 'Email Marketing Send Status',
    'LBL_CAMPAIGN_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Campaign Response By Recipient Activity',
    'LBL_EMAIL_MARKETING_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Email Marketing Response By Recipient Activity',
    'LBL_LOG_ENTRIES_TARGETED_TITLE' => 'Sent/Attempted',
    'LBL_LOG_ENTRIES_SEND_ERROR_TITLE' => 'Nedoručené zprávy, další',
    'LBL_LOG_ENTRIES_BOUNCED_TITLE' => 'Bounced Messages',
    'LBL_LOG_ENTRIES_INVALID_EMAIL_TITLE' => 'Nedoručené zprávy, neplatné emaily',
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'Proklikávací odkaz',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'Přečtené zprávy',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Opted Out',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Vytvořené Iniciativy',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Iniciativy',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Příležitosti',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Kontakty vytvořeny',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'Motiv:',
    'LBL_FOUND_IN_RELEASE' => 'Nalezeno ve vydání',
    'LBL_FIXED_IN_RELEASE' => 'Opraveno ve vydání',
    'LBL_IN_EVERYWHERE' => 'In Everywhere',
    'LBL_LIST_ACCOUNT_NAME' => 'Název Firmy',
    'LBL_LIST_ASSIGNED_USER' => 'Uživatel',
    'LBL_LIST_CONTACT_NAME' => 'Název kontaktu',
    'LBL_LIST_CONTACT_ROLE' => 'Role kontaktu',
    'LBL_LIST_DATE_ENTERED' => 'Datum vytvoření',
    'LBL_LIST_EMAIL' => 'Email',
    'LBL_LIST_NAME' => 'Jméno',
    'LBL_LIST_OF' => 'z',
    'LBL_LIST_PHONE' => 'Telefon',
    'LBL_LIST_RELATED_TO' => 'Související s',
    'LBL_LIST_USER_NAME' => 'Uživatelské jméno',
    'LBL_LISTVIEW_NO_SELECTED' => 'Pro pokračování prosím vyberte alespoň 1 záznam.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Vyberte, prosím, alespoň dva záznamy.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Vybrané záznamy',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Vybrané:',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'Karel',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Novák',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Ph.D.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'CEO',
    'LBL_COPY' => 'Kopírovat',
    'LBL_CANCEL' => 'Zrušit',
    'LBL_CONFIRM' => 'Potvrdit',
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
    'LBL_VERIFY' => 'Ověřit',
    'LBL_RESEND' => 'Poslat znovu',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Error retrieving record. This record may be deleted or you may not be authorized to view it.',
    'LBL_PROFILE' => 'Profil',
    'LBL_PROFILE_EDIT' => 'Edit Profile',
    'LBL_MAILMERGE' => 'Spojování mailů',
    'LBL_MASS_UPDATE' => 'Hromadná aktualizace',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Pro operace hromadné aktualizace nejsou k dispozici žádná pole',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Opt out primární Email',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Opt In Primární e-mail',
    'LBL_MEETINGS' => 'Schůzky',
    'LBL_MEETING_GO_BACK' => 'Přejít zpět na schůzku',
    'LBL_MEMBERS' => 'Členové',
    'LBL_MEMBER_OF' => 'Člen',
    'LBL_MODIFIED_BY_USER' => 'Změněno Uživatelem',
    'LBL_MODIFIED_USER' => 'Změněno Uživatelem',
    'LBL_MODIFIED' => 'Změnil',
    'LBL_MODIFIED_NAME' => 'Změněno dle Jména',
    'LBL_MORE' => 'více',
    'LBL_MY_ACCOUNT' => 'Účet',
    'LBL_NAME' => 'Jméno',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Přidat',
    'LBL_NEW_BUTTON_TITLE' => 'Přidat',
    'LBL_EDIT' => 'Upravit',
    'LBL_NEXT_BUTTON_LABEL' => 'Další',
    'LBL_NONE' => '--Žádné--',
    'LBL_NOTES' => 'Poznámky',
    'LBL_OPPORTUNITIES' => 'Příležitosti',
    'LBL_OPPORTUNITY_NAME' => 'Název příležitosti',
    'LBL_OPPORTUNITY' => 'Příležitost',
    'LBL_OR' => 'NEBO',
    'LBL_PANEL_OVERVIEW' => 'Informace o klientovi',
    'LBL_PANEL_ASSIGNMENT' => 'Ostatní',
    'LBL_PANEL_ADVANCED' => 'VÍCE INFORMACÍ',
    'LBL_PARENT_TYPE' => 'Rodičovský typ',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'PSČ:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Primární adresa Město:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Primární adresa Kraj:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Primární adresa PSČ:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Primární adresa Kraj:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Primární adresa Ulice 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Primární adresa Ulice 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Primární adresa Ulice:',
    'LBL_PRIMARY_ADDRESS' => 'Primární adresa:',

    'LBL_PROSPECTS' => 'Možní zákazníci',
    'LBL_PRODUCTS' => 'Produkty',
    'LBL_PROJECT_TASKS' => 'Úkoly projektu',
    'LBL_PROJECTS' => 'Projekty',
    'LBL_QUOTES' => 'Nabídky',

    'LBL_RELATED' => 'Související',
    'LBL_RELATED_RECORDS' => 'Související záznamy',
    'LBL_REMOVE' => 'Odebrat',
    'LBL_REPORTS_TO' => 'Reporty k',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Označuje povinné pole',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Hotovo',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Celý formulář',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Full Form',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Uložit & Přidat nový',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Save & Create New',
    'LBL_SAVE_OBJECT' => 'Uložení {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Hledat',
    'LBL_SEARCH_BUTTON_TITLE' => 'Search',
    'LBL_FILTER' => 'Filtr',
    'LBL_CLEAR_FILTER' => 'Smazat filtr',
    'LBL_FILTER_MODULES' => 'Filter Modules',
    'LBL_SEARCH' => 'Search',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'více',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Neplatný formát souboru, lze odeslat pouze soubor s obrázkem.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Vybrat',
    'LBL_SELECT_BUTTON_TITLE' => 'Vybrat',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Procházet dokumenty',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Browse Documents',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Označit kontakt',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Select Contact',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'VYBRAT Z reportů',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Vybrat reporty',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Vybrat uživatele',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Vybrat uživatele',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Vyprázdnit výběr',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Vyprázdnit výběr',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Vyprázdnit výběr',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Vyprázdnit výběr',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Vybrat soubor',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Select File',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Vyprázdnit soubor',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Vyprázdnit soubor',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Vybrat uživatele',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Vybrat uživatele',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Vyprázdnit uživatele',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Vyprázdnit uživatele',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Zvolit účet',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Select Account',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Vyprázdnit Firmu',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Vyprázdnit Firmu',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Vybrat kampaň',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Vybrat kampaň',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Vyprázdnit kampaň',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Vyprázdnit kampaň',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Select Contact',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Select Contact',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Vyprázdnit kontakt',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Vyprázdnit kontakt',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Vybrat tým',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Vybrat tým',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Vyprázdnit tým',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Vyprázdnit tým',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Zdroje použity na vytvoření této stránky(dotazy, soubory)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'vteřin.',
    'LBL_SERVER_RESPONSE_TIME' => 'Doba odezvy serveru:',
    'LBL_SERVER_MEMORY_BYTES' => 'bajtů',
    'LBL_SERVER_MEMORY_USAGE' => 'Využití paměti serveru: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Použití:-modul: {0} - akce: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Špička využití paměti serveru: {0} ({1}).',
    'LBL_SHIPPING_ADDRESS' => 'Doručovací adresa',
    'LBL_SHOW' => 'Zobrazit ',
    'LBL_STATE' => 'Ve stavu:',
    'LBL_STATUS_UPDATED' => 'Váš Stav pro tuto událost byl aktualizován!',
    'LBL_STATUS' => 'Stav:',
    'LBL_STREET' => 'Ulice',
    'LBL_SUBJECT' => 'Subject',

    'LBL_INBOUNDEMAIL_ID' => 'Vstupní ID e-mailu',

    'LBL_ALL_SCHEDULERS' => 'All Schedulers',
    'LBL_LEGACY_SCHEDULERS' => 'Legacy Schedulers',
    'LBL_SCHEDULERS' => 'Plánovač',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Running Legacy Schedulers',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Legacy Schedulers run successfully!',
    'LBL_RUN_SCHEDULERS' => 'Running Schedulers',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Not all Schedulers were successful. See Logs.',
    'LBL_PASSED' => 'Passed',
    'LBL_FAILED' => 'Selhalo',

    'LBL_SCENARIO_SALES' => 'Prodej',
    'LBL_SCENARIO_MARKETING' => 'Marketing',
    'LBL_SCENARIO_FINANCE' => 'Finance',
    'LBL_SCENARIO_SERVICE' => 'Služba',
    'LBL_SCENARIO_PROJECT' => 'Řízení projektů',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Tento scénář umožňuje řízení prodeje zboží',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Tento scénář umožňuje řízení marketingových položek',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Tento scénář usnadňuje správu položek souvisejících s financemi',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Tento scénář usnadňuje správu služby a souvisejících položek',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Tento scénář usnadňuje správu projektu a souvisejících položek',

    'LBL_SYNC' => 'Synchronizace',
    'LBL_TABGROUP_ALL' => 'All',
    'LBL_TABGROUP_ACTIVITIES' => 'Aktivity',
    'LBL_TABGROUP_COLLABORATION' => 'Kolaborace',
    'LBL_TABGROUP_MARKETING' => 'Marketing',
    'LBL_TABGROUP_OTHER' => 'Jiné',
    'LBL_TABGROUP_SALES' => 'Prodej',
    'LBL_TABGROUP_SUPPORT' => 'Podpora',
    'LBL_TASKS' => 'Úkoly',
    'LBL_THOUSANDS_SYMBOL' => ' tis',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Archivovat zprávu',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Archive Email',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Obnovit',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Undelete',
    'LBL_UNDELETE_BUTTON' => 'Undelete',
    'LBL_UNDELETE' => 'Undelete',
    'LBL_UNSYNC' => 'Zrušit synchronizaci',
    'LBL_UPDATE' => 'Aktualizovat',
    'LBL_USER_LIST' => 'Seznam uživatelů',
    'LBL_USERS' => 'Uživatelé',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Kontrola existence emailového záznamu...',
    'LBL_VERIFY_PORTAL_NAME' => 'Kontrola existujícího názvu portálu...',
    'LBL_VIEW_IMAGE' => 'pohled',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Failed to create portal user',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Created portal user',

    'LNK_ABOUT' => 'O aplikaci',
    'LNK_ADVANCED_FILTER' => 'Rozšířený filtr',
    'LNK_BASIC_FILTER' => 'Rychlý filtr',
    'LBL_ADVANCED_SEARCH' => 'Rozšířený filtr',
    'LBL_QUICK_FILTER' => 'Rychlý filtr',
    'LBL_BASIC_FILTER' => 'Základní filtr',
    'LBL_QUICK' => 'Rychlý',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Zobrazit vše',
    'LNK_CLOSE' => 'Zavřít',
    'LBL_MODIFY_CURRENT_FILTER' => 'Upravit aktuální filtr',
    'LNK_SAVED_VIEWS' => 'Uložená hledání a rozvržení',
    'LNK_DELETE' => 'Smazat',
    'LNK_EDIT' => 'Upravit',
    'LNK_GET_LATEST' => 'Získat poslední',
    'LNK_GET_LATEST_TOOLTIP' => 'Nahradit poslední verzí',
    'LNK_HELP' => 'Nápověda',
    'LNK_CREATE' => 'Přidat',
    'LNK_LIST_END' => 'Konec',
    'LNK_LIST_NEXT' => 'Další',
    'LNK_LIST_PREVIOUS' => 'Předchozí',
    'LNK_LIST_RETURN' => 'Vrátit se na seznam',
    'LNK_LIST_START' => 'Začátek',
    'LNK_LOAD_SIGNED' => 'Podpis',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Nahradit podepsanými dokumenty',
    'LNK_PRINT' => 'Tisk',
    'LNK_BACKTOTOP' => 'Zpět na začátek',
    'LNK_REMOVE' => 'Odebrat',
    'LNK_RESUME' => 'Pokračovat',
    'LNK_VIEW_CHANGE_LOG' => 'Zobrazit historii změn',
    'LBL_CHANGE_LOG' => 'Protokol změn',

    'NTC_CLICK_BACK' => 'Prosím klikněte ve vyhledávači na tlačítko zpět a opravte chybu.',
    'NTC_DATE_FORMAT' => '(yyyy-mm-dd)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Opravdu chcete smazat vybrané záznamy?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_TEMPLATE_IS_USED' => 'Šablona je použita alespoň v jednom záznamu e-mailového marketingu. Opravdu ji chcete smazat?',
    'NTC_TEMPLATES_IS_USED' => 'Následující šablony jsou použity v záznamech e-mailové kampaně. Opravdu je chcete smazat?' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'Opravdu chcete smazat tento záznam?',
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
    'NTC_DELETE_CONFIRMATION_NUM' => 'Opravdu chcete smazat ',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Opravdu chcete aktualizovat ',
    'NTC_DELETE_SELECTED_RECORDS' => ' vybrané záznamy?',
    'NTC_LOGIN_MESSAGE' => 'Vložte prosím Vaše uživatelské jméno a heslo:',
    'NTC_NO_ITEMS_DISPLAY' => 'žádný',
    'NTC_REMOVE_CONFIRMATION' => 'Opravdu chcete odebrat tento vztah? Pouze vztah bude odstraněn. Záznam nebude smazán.',
    'NTC_REQUIRED' => 'Indicates required field',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Vítáme uživatele',
    'NTC_YEAR_FORMAT' => '(yyyy)',
    'WARN_UNSAVED_CHANGES' => 'Chystáte se opustit tento záznam bez uložení vámi provedených změn. Opravdu chcete tento záznam opustit?',
    'ERROR_NO_RECORD' => 'Chyba při otvírání záznamu. Záznam může být smazán nebo nemáte oprávnění k prohlížení.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Upozornění:</b> Verze prohlížeče již není podporována, nebo používáte nepodporovaný prohlížeč.<p></p> Jsou doporučeny následující verze prohlížeče: <p></p> <ul><li>Internet Explorer 10 (kompatibilní zobrazení není podporována) <li>Firefox 32.0 <li>Safari 5.1 <li>Chrome 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Upozornění:</b> Váš prohlížeč je v IE kompatibilním zobrazení, které není podporováno.',
    'ERROR_TYPE_NOT_VALID' => 'Chyba. Tento typ je neplatný.',
    'ERROR_NO_BEAN' => 'Nepodařilo se získat fazole.',
    'LBL_DUP_MERGE' => 'Najít kopie',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Spravovat předplatné',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Spravovat předplatné pro ',
    // Ajax status strings
    'LBL_LOADING' => 'Nahrávání...',
    'LBL_SEARCHING' => 'Vyhledávání...',
    'LBL_SAVING_LAYOUT' => 'Ukládání rozvržení...',
    'LBL_SAVED_LAYOUT' => 'Rozvržení bylo uloženo.',
    'LBL_SAVED' => 'Uloženo',
    'LBL_SAVING' => 'Ukládání',
    'LBL_DISPLAY_COLUMNS' => 'Zobrazit sloupce',
    'LBL_HIDE_COLUMNS' => 'Skrýt sloupce',
    'LBL_COLUMNS' => 'Sloupce',
    'LBL_SEARCH_CRITERIA' => 'Vyhledávací kritéria',
    'LBL_SAVED_VIEWS' => 'Uložené zobrazení',
    'LBL_PROCESSING_REQUEST' => 'Zpracovávání...',
    'LBL_REQUEST_PROCESSED' => 'Hotovo',
    'LBL_AJAX_FAILURE' => 'Selhání AJAXu',
    'LBL_MERGE_DUPLICATES' => 'Sloučit kopie',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Moje filtry',
    'LBL_SEARCH_POPULATE_ONLY' => 'Hledejte pomocí formuláře výše.',
    'LBL_DETAILVIEW' => 'Detailní zobrazení',
    'LBL_LISTVIEW' => 'Zobrazení seznamu',
    'LBL_EDITVIEW' => 'Upravit zobrazení',
    'LBL_BILLING_STREET' => 'Ulice:',
    'LBL_SHIPPING_STREET' => 'Street:',
    'LBL_SEARCHFORM' => 'Vyhledávací formulář',
    'LBL_SAVED_SEARCH_ERROR' => 'Doplňte prosím jméno náhledu.',
    'LBL_DISPLAY_LOG' => 'Zobrazit log',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'System',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Překročení časového limitu relace ',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Váš časový limit vyprší za 2 minuty. Uložte, prosím, Vaši práci.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Váš časový limit vypršel.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Schůzky',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Hovor',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Čas: ',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Umístění: ',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Popis: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Stav: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Souvisí: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Událost',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Událost není nastavena.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Není nastaveno umístění.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Není nastaven datum začátku.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Nebyly nalezeny žádné výsledky.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Nebyly nalezeny žádné výsledky... Možná zkuste změnit vyhledávací kritéria a opakujte akci?',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Žádné výsledky pro <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Vytvořit <item1>jako nové <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'nebo změňte vyhledávací kritéria',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'V současné době nemáte uloženy žádné záznamy. <item2> nebo <item3> teď.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Přidat k oblíbeným',
    'LBL_CREATE_CONTACT' => 'Přidat kontakt',
    'LBL_CREATE_CASE' => 'Vytvořit případ',
    'LBL_CREATE_NOTE' => 'Přidat poznámku',
    'LBL_CREATE_OPPORTUNITY' => 'Vytvořit příležitost',
    'LBL_SCHEDULE_CALL' => 'Zaznamenat hovor',
    'LBL_SCHEDULE_MEETING' => 'Naplánovat schůzku',
    'LBL_CREATE_TASK' => 'Vytvořit úkol',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Generovat formulář',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Uložit webový formulář',
    'LBL_AVAILABLE_FIELDS' => 'Dostupná pole',
    'LBL_FIRST_FORM_COLUMN' => 'Sloupec prvního formuláře',
    'LBL_SECOND_FORM_COLUMN' => 'Sloupec druhého formuláře',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Chybí požadované pole: Přiřazeno k',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Chybí povinné pole: Související kampaň',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Webový formulář k vytvoření ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'Odeslání tohoto formuláře vytvoří ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Přidat všechna pole',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Obnovit všechna pole',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Odebrat všechna pole',
    'LBL_NEXT_BTN' => 'Další',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Pouze přílohy typu obrázek mohou být vloženy.',
    'LBL_TRAINING' => 'Community Forum',
    'ERR_MSSQL_DB_CONTEXT' => 'Změňte databázový kontext na',
    'ERR_MSSQL_WARNING' => 'Varování:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Chyba: Soubor [[file]] nenalezen. Nelze vytvořit jelikož nebyl nalezen odpovídající Html soubor.',
    'ERR_CANNOT_FIND_MODULE' => 'Chyba: Modul [module] neexistuje.',
    'LBL_ALT_ADDRESS' => 'Jiná adresa:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Chyba: Odlišný počet argumentů pro &#039;klíčové&#034; a &#034;kopírované&#034; elementy v poli displayParams',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'General',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Filtry',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Pouze mé položky',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Nadpis',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Počet řádků',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'Dosáhli jste maximálního počtu Dashletů SuiteCRM nastaveného vaším administrátorem. Prosím odeberte Dashlet SuiteCRM pro přidání dalšího.',
    'LBL_ADDING_DASHLET' => 'Přidávání SuiteCRM Dashletu...',
    'LBL_ADDED_DASHLET' => 'SuiteCRM Dashlet přidán',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Opravdu chcete odebrat tento widget SuiteCRM?',
    'LBL_REMOVING_DASHLET' => 'Odstraňování SuiteCRM Dashletu...',
    'LBL_REMOVED_DASHLET' => 'Widget SuiteCRM odebrán',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Nahrávání stránky, čekejte prosím ...',

    'LBL_RELOAD_PAGE' => 'Prosím <a href="javascript: window.location.reload()">obnovte okno</a> pro použití tohoto SuiteCRM Dashletu.',
    'LBL_ADD_DASHLETS' => 'Přidat Dashlety',
    'LBL_CLOSE_DASHLETS' => 'Zavřít',
    'LBL_OPTIONS' => 'Možnosti',
    'LBL_1_COLUMN' => '1 sloupec',
    'LBL_2_COLUMN' => '2 sloupce',
    'LBL_3_COLUMN' => '3 sloupce',
    'LBL_PAGE_NAME' => 'Jméno stránky',

    'LBL_SEARCH_RESULTS' => 'Výsledky vyhledávání',
    'LBL_SEARCH_MODULES' => 'Moduly',
    'LBL_SEARCH_TOOLS' => 'Nástroje',
    'LBL_SEARCH_HELP_TITLE' => 'Vyhledávací typy',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Žádný obrázek',

    'LBL_MODULE' => 'Modul',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Kopírovat adresu vlevo:',
    'LBL_SAVE_AND_CONTINUE' => 'Uložit a pokračovat',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Multiselect kontroly</strong></p><ul><li>Kliknutím na hodnoty vyberte atribut.</li><li>Ctr-klik&nbsp;k&nbsp;vybrání více. Uživatelé Mac použijí CMD-klik.</li><li>Chcete-li vybrat všechny hodnoty mezi dvěma atributy,&nbsp; klikněte na první hodnotu&nbsp;a poté se stisknutým SHIFT na poslední hodnotu.</li></ul><p><strong>Možnosti Rozšířeného vyhledávání a rozložení</strong><br><br>Použitím možnosti <b>Uložená hledání a rozložení</b>, můžete uložit sadu parametrů vyhledávání a/nebo vlastní rozložení zobrazení seznamu k rychlému získání požadovaných výsledků vyhledávání v budoucnu. Můžete uložit neomezený počet vlastních vyhledávání a rozvržení. Všechna uložená vyhledávání se objeví v seznamu Uložené vyhledávání podle názvu a poslední načtené uložené vyhledávání se objeví v horní části seznamu.<br><br>Chcete-li přizpůsobit rozložení zobrazení seznamu, pomocí políček Skryté sloupce a Zobrazené sloupce vyberte, která pole se zobrazí ve výsledcích vyhledávání. Můžete například zobrazit nebo skrýt detaily, jako je název záznamu, přiřazený uživatel a přiřazený tým ve výsledcích vyhledávání. Chcete-li přidat sloupec do zobrazení seznamu, vyberte pole ze seznamu Skryté sloupce a pomocí šipky doleva jej přesuňte do seznamu Zobrazené sloupce. Chcete-li odstranit sloupec z zobrazení seznamu, vyberte jej ze seznamu Zobrazené sloupce a použijte šipku vpravo pro jeho přesunutí do seznamu Skryté sloupce.<br><br>Pokud uložíte nastavení rozvržení, budete je moci kdykoli načíst pro zobrazení výsledků vyhledávání v uživatelském rozvržení.<br><br>Uložení a aktualizace vyhledávání a / nebo rozvržení:<ol><li>Zadejte název výsledků hledání v poli <b>Ulož toto hledání jako</b> a klikněte na <b>Uložit</b>. Název se nyní zobrazí v seznamu Uložené vyhledávání vedle tlačítka <b>Smaž</b>.</li><li>Pro zobrazení požadovaného uloženého vyhledávání jej vyberte ze seznamu Uložené vyhledávání. Výsledky vyhledávání jdou zobrazen v zobrazeném seznamu.</li><li>Chcete-li aktualizovat vlastnosti uloženého vyhledávání, vyberte ze seznamu uložené vyhledávání, zadejte nová kritéria vyhledávání a/nebo možnosti zobrazení a klikněte na tlačítko <b>Aktualizuj</b> vedle <b>Upravit aktuální vyhledávání</b>.</li><li>Chcete-li odstranit uložené vyhledávání, vyberte jej v seznamu Uložené vyhledávání a klepněte na tlačítko <b>Vymazat</b> vedle <b>Upravit aktuální vyhledávání</b> a poté na tlačítko <b>OK</b> pro potvrzení smazání.</li></ol><p><strong>Tipy</strong><br><br>Pomocí operátoru %, jako zástupného znaku, můžete rozšířit vyhledávání. Například místo vyhledání výsledků, které se rovnají "auto", můžete změnit vyhledávání na "auto%", což by odpovídalo všem výsledkům, které začínají slovem auto, ale mohou obsahovat i jiné znaky.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Chyba: Bylo dosaženo limitu dotazu $limit pro modul $module.',
    'ERROR_NOTIFY_OVERRIDE' => 'Chyba: ResourceObserver->notify() musí být přetížen.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Chyba: Nelze vytvořit monitor, protože soubor metadat je prázdný, nebo soubor neexistuje.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Chyba: Není žádný monitor konfigurovaný pro požadovaný název',
    'ERR_UNDEFINED_METRIC' => 'Chyba: Nepodařilo se nastavit hodnotu pro nedefinovanou metriku',
    'ERR_STORE_FILE_MISSING' => 'Chyba: Nelze najít soubor implementace úložiště',

    'LBL_MONITOR_ID' => 'Id Monitoru',
    'LBL_USER_ID' => 'Id uživatele',
    'LBL_MODULE_NAME' => 'Jméno modulu',
    'LBL_ITEM_ID' => 'Id položky',
    'LBL_ITEM_SUMMARY' => 'Shrnutí položek',
    'LBL_ACTION' => 'Akce',
    'LBL_SESSION_ID' => 'Id relace',
    'LBL_BREADCRUMBSTACK_CREATED' => 'BreadCrumbStack vytvořen pro id uživatele {0}',
    'LBL_VISIBLE' => 'Viditelný záznam',
    'LBL_DATE_LAST_ACTION' => 'Datum poslední akce',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'není před',
    'MSG_IS_MORE_THAN' => 'je více než',
    'MSG_SHOULD_BE' => 'by mělo být',
    'MSG_OR_GREATER' => 'nebo vyšší',

    'LBL_LIST' => 'Seznam',
    'LBL_CREATE_BUG' => 'Vytvořit chybu',

    'LBL_OBJECT_IMAGE' => 'obraz objektu',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Vybrat datum',

    'LBL_VALIDATE_RANGE' => 'není v platném rozsahu',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Vyberte prosím oboje, jak počáteční a koncové datum rozsahu',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Vyberte obojí, počáteční i koncový rozsah vstupů',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'All',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Chyba: Délka pole bean parametrů neodpovídá délce pole výsledků.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Chyba: Chybí zadání mapování modulu.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Chyba: Nelze načíst data pro konektor {0}.  Služba může být v současné době nedostupná, nebo nastavení konfigurace může být neplatná.  Chybová zpráva konektoru: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'Pro optimální běh pod IIS/FastCGI sapi, nastavte v souboru php.ini hodnotu fastcgi.logging na 0.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Název',
    'LBL_COLLECTION_PRIMARY' => 'Primární',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Povinné pole je prázdné',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Přiřazeno k',
    'LBL_DESCRIPTION' => 'Popis',

    'LBL_YESTERDAY' => 'včera',
    'LBL_TODAY' => 'Dnes',
    'LBL_TOMORROW' => 'Zítra',
    'LBL_NEXT_WEEK' => 'následující týden',
    'LBL_NEXT_MONDAY' => 'příští pondělí',
    'LBL_NEXT_FRIDAY' => 'příští pátek',
    'LBL_TWO_WEEKS' => 'dva týdny',
    'LBL_NEXT_MONTH' => 'následující měsíc',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'první den příštího měsíce',
    'LBL_THREE_MONTHS' => 'tři měsíce',
    'LBL_SIXMONTHS' => 'šest měsíců',
    'LBL_NEXT_YEAR' => 'příští rok',

    //Datetimecombo fields
    'LBL_HOURS' => 'Hodiny',
    'LBL_MINUTES' => 'Minuty',
    'LBL_MERIDIEM' => 'Poledne',
    'LBL_DATE' => 'Datum',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Automatické obnovení',

    'LBL_DURATION_DAY' => 'den',
    'LBL_DURATION_HOUR' => 'hodina',
    'LBL_DURATION_MINUTE' => 'minuta',
    'LBL_DURATION_DAYS' => 'dny',
    'LBL_DURATION_HOURS' => 'Čas trvání (hodiny)',
    'LBL_DURATION_MINUTES' => 'Čas trvání (minuty)',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Zvolte měsíc',
    'LBL_ENTER_YEAR' => 'Zadejte rok',
    'LBL_ENTER_VALID_YEAR' => 'Zadejte platný rok',

    //File write error label
    'ERR_FILE_WRITE' => 'Chyba: Nelze zapsat soubor {0}. Zkontrolujte oprávnění systému a webového serveru.',
    'ERR_FILE_NOT_FOUND' => 'Chyba: Nelze nahrát soubor {0}. Zkontrolujte oprávnění systému a webového serveru.',

    'LBL_AND' => 'a',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Soubor z externího zdroje',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Bezpečnost',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
"Toto je ukázkový soubor importu, který ukazuje příklad očekávaného obsahu souboru připraveného k importu."
"Soubor je .csv oddělený čárkami, a dvojitými uvozovkami jako kvalifikátoru pole."

"První řádek obsahuje nadpisy polí jak je chcete vidět v aplikaci."
"Tyto nadpisy se používají pro mapování dat v souboru polím v aplikaci."

"Poznámky: názvy databáze mohou být také použit v řádku záhlaví. To je užitečné pokud používáte phpMyAdmin nebo jiný databázový nástroj pro získání exportovaného seznamu dat k importu."
"Pořadí sloupců není důležité, protože proces importu přiřadí data do příslušných polí na na základě řádky záhlaví."

"Chcete-li použít tento soubor jako šablonu, postupujte takto:"
"1. Odeberte data ukázkových řádků"
"2. Odeberte text nápovědy, který právě teď čtete"
"3. Vložte vlastní data do příslušných řádků a sloupců"
"4. Uložte soubor ve vašem počítači, abyste ho našel"
"5. Klepněte v aplikaci na možnost Import v nabídce Akce a vyberte soubor k nahrání"
   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Žádná aktuální oznámení',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Error while trying to mark notifications as read',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Error while trying to get the value',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'Seřazeno sestupně',
    'LBL_ALT_SORT_ASC' => 'Seřazeno vzestupně',
    'LBL_ALT_SORT' => 'Seřadit',
    'LBL_ALT_SHOW_OPTIONS' => 'Zobrazit možnosti',
    'LBL_ALT_HIDE_OPTIONS' => 'Skrýt možnosti',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Přesunout vybranou položku do seznamu vlevo',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Přesunout vybranou položku do seznamu vpravo',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Přesunout vybranou položku nahoru v pořadí zobrazených seznamů',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Přesunout vybranou položku dolů v pořadí zobrazených seznamů',
    'LBL_ALT_INFO' => 'Informace',
    'MSG_DUPLICATE' => 'Záznam {0} který se chystáte vytvořit může být duplicitní  k záznamu {0}, který již existuje. {1} záznamy, které obsahují podobné názvy jsou uvedeny níže.<br>, Klepněte na tlačítko vytvořit {1} Chcete-li pokračovat ve vytváření nového záznamu {0}, nebo zvolte existující {0} uvedené níže.',
    'MSG_SHOW_DUPLICATES' => 'Záznam {0} který se chystáte vytvořit může být duplicitní  k záznamu {0}, který již existuje. {1} záznamy, které obsahují podobné názvy jsou uvedeny níže.<br>, Klepněte na tlačítko uložit chcete-li pokračovat ve vytváření nového záznamu {0}, nebo klepněte na Storno pro návrat k modulu bez vytváření {0}.',
    'LBL_EMAIL_TITLE' => 'Email',
    'LBL_EMAIL_OPT_TITLE' => 'opted out e-mailová adresa',
    'LBL_EMAIL_INV_TITLE' => 'Neplatná e-mailová adresa',
    'LBL_EMAIL_PRIM_TITLE' => 'Nastavení primární emailové adresy',
    'LBL_SELECT_ALL_TITLE' => 'Vybrat vše',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Vyberat tento řádek',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'Chyba: Došlo k chybě při nahrávání. Kód chyby: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'Chyba: Došlo k chybě při nahrávání. Kód chyby: {0} - {1}. Upload_maxsize je {2} ',
    'UPLOAD_ERROR_HOME_TEXT' => 'Chyba: Došlo k chybě během nahrávání, požádejte správce systému o pomoc.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Velikost Uploadu ({0} bajtů) přesáhl povolené maximum: {1} bajtů',
    'UPLOAD_REQUEST_ERROR' => 'Došlo k chybě. Aktualizujte stránku a opakujte akci.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'E',
    'LBL_EDIT_BUTTON_LABEL' => 'Upravit',
    'LBL_EDIT_BUTTON_TITLE' => 'Upravit',
    'LBL_DUPLICATE_BUTTON_KEY' => 'U',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Kopírovat',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Kopírovat',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'D',
    'LBL_DELETE_BUTTON_LABEL' => 'Smazat',
    'LBL_DELETE_BUTTON_TITLE' => 'Smazat',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Hromadná akce',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Akce',
    'LBL_TOO_FEW_SELECTED' => 'Neplatný počet vybraných záznamů. Musíte vybrat minimálně {min} záznamů.',
    'LBL_TOO_MANY_SELECTED' => 'Neplatný počet vybraných záznamů. Musíte vybrat maximálně {max} záznamů.',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'Výběr všech záznamů není k dispozici pro tuto akci. Vyberte prosím jednotlivé záznamy.',
    'LBL_MISSING_HANDLER_DATA' => 'Neočekávaná chyba. Chybí hromadná data zpracovatele z odpovědi',
    'LBL_MISSING_HANDLER' => 'Neočekávaná chyba. Není definován žádný handler pro vybranou hromadnou akci',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'Neočekávaná chyba. Chybí hromadná akce',
    'LBL_ACTION_ERROR' => 'Neočekávaná chyba při volání akce',
    'LBL_BULK_ACTION_ERROR' => 'Neočekávaná chyba při volání hromadné akce',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'Záznam(my) byly úspěšně odstraněny',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'Opravdu chcete aktualizovat vybraný záznam(y)?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'Všechny záznamy byly úspěšně aktualizovány',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'Částečný úspěch. Některé záznamy nebyly aktualizovány. Zkontrolujte protokol',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'Žádná pole k aktualizaci',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'Žádné záznamy k aktualizaci',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_ACLS' => 'Nedostatečná oprávnění, uložení není povoleno',
    'LBL_UNEXPECTED_ERROR' => 'Neočekávaná chyba. Není možné provést akci.',
    'LBL_RECORD_DELETE_SUCCESS' => 'Záznam byl úspěšně odstraněn',
    'LBL_RECORD_DELETE_ALL_SUCCESS' => 'Records deleted successfully',
    'LBL_RECORD_SNOOZE_SUCCESS' => 'Notification Snoozed',
    'LBL_ERROR_SAVING' => 'Při ukládání záznamu došlo k chybě',
    'LBL_SAVE_BUTTON_KEY' => 'S',
    'LBL_SAVE_BUTTON_LABEL' => 'Uložit',
    'LBL_NEW_EM_SURVEY' => 'New Survey Email',
    'LBL_NEW_EM_TRANSACTIONAL' => 'New Transactional Email',
    'LBL_NEW_EM_MARKETING' => 'New Marketing Email',
    'LBL_NEW_SURVEY' => 'New Survey',
    'LBL_WEB_TO_LEAD' => 'New Web to Person Form',
    'LBL_TYPE' => 'Typ',
    'LBL_DATE_START' => 'Date Start',
    'LBL_SEND_DATE' => 'Send Date',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Plán',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Unable to unschedule as not scheduled',
    'LBL_SAVE_BUTTON_TITLE' => 'Uložit',
    'LBL_SAVE_CONTINUE_LABEL' => 'Save And Continue',
    'LBL_CANCEL_BUTTON_KEY' => 'X',
    'LBL_CANCEL_BUTTON_LABEL' => 'Zrušit',
    'LBL_CANCEL_BUTTON_TITLE' => 'Zrušit',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Roční příjmy podle účtů',
    'PIPELINE_BY_SALES_STAGE' => 'Pipeline By Sales Stage',
    'LEADS_BY_SOURCE' => 'Iniciativy podle zdroje',
    'LEADS_BY_STATUS' => 'Iniciativy podle stavu',
    'ACCOUNT_TYPES_PER_MONTH' => 'Nové účty podle měsíce',

    'ERR_CONNECTOR_NOT_ARRAY' => 'spojovací matice v {0} byla nesprávně definována nebo je prázdná a nelze ji použít.',
    'ERR_SUHOSIN' => 'Odesílání proudu je blokováno Suhosin, přidejte "upload" do suhosin.executor.include.whitelist (viz sugarcrm.log pro více informací)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Špatná odpověď serveru',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Nabídka',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Prodejní cena',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Manuálně',
        '5' => 'Každých 5 minut',
        '15' => 'Každých 15 minut',
        '30' => 'Každých 30 minut',
        '60' => 'Každou hodinu',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Upomínka je prázdná nebo nesprávná.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Upomínka není nastavena ani pro vyskakovací okno nebo e-mail.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Žádný z účastníku pro připomenutí.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Připomenutí nezahrnuje žádné pozvané, chcete odebrat připomenutí?',
    'LBL_DELETE_REMINDER' => 'Odstranit upomínku',
    'LBL_OK' => 'Ok',
    'LBL_PROCEED' => 'Pokračovat',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Vybrat sloupce',
    'LBL_COLUMN_CHOOSER' => 'Výběr sloupců',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Uložit změny',
    'LBL_DISPLAYED' => 'Zobrazených',
    'LBL_HIDDEN' => 'Skryté',
    'ERR_EMPTY_COLUMNS_LIST' => 'Je vyžadován alespoň jeden prvek',

    'LBL_FILTER_HEADER_TITLE' => 'Filtr',

    'LBL_CATEGORY' => 'Kategorie',
    'LBL_LIST_CATEGORY' => 'Kategorie',
    'ERR_FACTOR_TPL_INVALID' => 'Zpráva faktorového ověření je neplatná. Kontaktujte prosím správce.',
    'LBL_SUBTHEMES' => 'Styl',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Svítání',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Den',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Soumrak',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Noc',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Poledne',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Ignorovat koncept',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Tato operace smaže tento e-mail, chcete pokračovat?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Opustit dialogové okno',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'Opuštěním dialogového okna budou všechny zadané informace ztraceny, chcete pokračovat?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Použít šablonu e-mailu',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Tato operace přepíše pole těla a předmětu e-mailu, chcete pokračovat?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Potvrzené Opt In',
    'LBL_OPT_IN_TITLE' => 'Opt In',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Datum potvrzení Opt In',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Datum odeslání potvrzení Opt In',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Datum selhání potvrzení Opt In',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Potvrdit Opt In token',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Šablona e-mailu Opt In není nakonfigurována. Prosím nastavte ji v nastavení e-mailu.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Opt In vyžaduje, aby e-mail souvisel s Firmou/Kontaktem/Iniciativou/Cílem',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Neděditelná skupina',
    'LBL_PRIMARY_GROUP' => "Primární skupina",

    // footer
    'LBL_SUITE_TOP' => 'Back to top',
    'LBL_SUITE_SUPERCHARGED' => 'Provozováno na SuiteCRM',
    'LBL_SUITE_POWERED_BY' => 'Powered by SugarCRM',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'Tento program je svobodný software; můžete jej šířit a/nebo modifikovat podle podmínek GNU Affero General Public License verze 3 zveřejněné Free Software Foundation, včetně dodatečných oprávnění uvedených v záhlaví zdrojového kódu.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Resetovat heslo',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Poslat email s potvrzením Opt In',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Odesílání potvrzovacích e-mailů Opt In jen pro Firmy/Kontakty/Iniciativy/Možné zákazníky',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Odesílání potvrzovacích e-mailů Opt In je vypnuto, zapněte tuto možnost v Nastavení e-mailu nebo se obraťte na správce.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Odesílání potvrzovacího e-mailu Opt In není možné, protože Kontakt nemá Primární e-mailovou adresu',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Odeslání potvrzovacího e-mailu Opt In se nezdařilo',
    'LBL_CONFIRM_EMAIL_SENT' => 'Potvrzovací e-mail Opt In byl úspěšně odeslán',

    'LBL_SEND_TEST_EMAIL' => 'Send Test Email',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Please select the Email Addresses / User(s) and/or Target List(s) to send to.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'Email sent successfully',
    'LBL_PROSPECT_LIST_NAME' => 'Seznamy cílů',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'ZOBRAZENO',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'SKRYTO',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Zavřít',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'Save Changes',
    'LBL_COLUMN_SELECTOR_MODAL_TITLE' => 'Vybrat sloupce',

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
    'LBL_ENABLED' => 'Povoleno',
    'LBL_DISABLE' => 'Disable',
    'LBL_GENERATED' => 'Generated',
    'LBL_REGENERATE_CODES' => 'Regenerate',
    'LBL_REGENERATED_BACKUP_CODES' => 'Backup Codes Regenerated'

);

$app_list_strings['moduleList']['Library'] = 'Knihovna';
$app_list_strings['moduleList']['EmailAddresses'] = 'Emailová adresa';
$app_list_strings['project_priority_default'] = 'Střední';
$app_list_strings['project_priority_options'] = array(
    'High' => 'Vysoká',
    'Medium' => 'Střední',
    'Low' => 'Nízká',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Souhlas',
    'contract' => 'Smlouva',
    'legal_obligation' => 'Zákonné povinnosti',
    'protection_of_interest' => 'Ochrana zájmů',
    'public_interest' => 'Veřejný zájem',
    'legitimate_interest' => 'Oprávněný zájem',
    'withdrawn' => 'Staženo',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'WWW stránky',
    'phone' => 'Telefon',
    'given_to_user' => 'Dané uživateli',
    'email' => 'Email',
    'third_party' => 'Třetí strana',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Znalostní báze';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'Abu Dhabi',
    'ADEN' => 'Aden',
    'AFGHANISTAN' => 'Afghánistán',
    'ALBANIA' => 'Albánie',
    'ALGERIA' => 'Alžírsko',
    'AMERICAN SAMOA' => 'Americká Samoa',
    'ANDORRA' => 'Andorra',
    'ANGOLA' => 'Angola',
    'ANTARCTICA' => 'Antarktida',
    'ANTIGUA' => 'Antigua a Barbuda',
    'ARGENTINA' => 'Argentina',
    'ARMENIA' => 'Arménie',
    'ARUBA' => 'Aruba',
    'AUSTRALIA' => 'Austrálie',
    'AUSTRIA' => 'Rakousko',
    'AZERBAIJAN' => 'Ázerbájdžán',
    'BAHAMAS' => 'Bahamy',
    'BAHRAIN' => 'Bahrajn',
    'BANGLADESH' => 'Bangladéš',
    'BARBADOS' => 'Barbados',
    'BELARUS' => 'Bělorusko',
    'BELGIUM' => 'Belgie',
    'BELIZE' => 'Belize',
    'BENIN' => 'Benin',
    'BERMUDA' => 'Bermudy',
    'BHUTAN' => 'Bhútán',
    'BOLIVIA' => 'Bolívie',
    'BOSNIA' => 'Bosna a Hercegovina',
    'BOTSWANA' => 'Botswana',
    'BOUVET ISLAND' => 'Bouvetův ostrov',
    'BRAZIL' => 'Brazílie',
    'BRITISH ANTARCTICA TERRITORY' => 'Britské antarktické území',
    'BRITISH INDIAN OCEAN TERRITORY' => 'Britské indickooceánské území',
    'BRITISH VIRGIN ISLANDS' => 'Britské Panenské ostrovy',
    'BRITISH WEST INDIES' => 'Britská Západní Indie',
    'BRUNEI' => 'Brunej',
    'BULGARIA' => 'Bulharsko',
    'BURKINA FASO' => 'Burkina Faso',
    'BURUNDI' => 'Burundi',
    'CAMBODIA' => 'Kambodža',
    'CAMEROON' => 'Kamerun',
    'CANADA' => 'Kanada',
    'CANAL ZONE' => 'CANAL ZONE',
    'CANARY ISLAND' => 'Kanárské ostrovy',
    'CAPE VERDI ISLANDS' => 'Kapverdy',
    'CAYMAN ISLANDS' => 'Kajmanské ostrovy',
    'CHAD' => 'Čad',
    'CHANNEL ISLAND UK' => 'Normanské ostrovy',
    'CHILE' => 'Chile',
    'CHINA' => 'Čína',
    'CHRISTMAS ISLAND' => 'Vánoční ostrov',
    'COCOS (KEELING) ISLAND' => 'Kokosové ostrovy',
    'COLOMBIA' => 'Kolumbie',
    'COMORO ISLANDS' => 'Komorské ostrovy',
    'CONGO' => 'Kongo',
    'CONGO KINSHASA' => 'Demokratická republika Kongo',
    'COOK ISLANDS' => 'Cookovy ostrovy',
    'COSTA RICA' => 'Kostarika',
    'CROATIA' => 'Chorvatsko',
    'CUBA' => 'Kuba',
    'CURACAO' => 'Curaçao',
    'CYPRUS' => 'Kypr',
    'CZECH REPUBLIC' => 'Česká republika',
    'DAHOMEY' => 'Dahomey',
    'DENMARK' => 'Dánsko',
    'DJIBOUTI' => 'Džibutsko',
    'DOMINICA' => 'Dominika',
    'DOMINICAN REPUBLIC' => 'Dominikánská republika',
    'DUBAI' => 'Dubaj',
    'ECUADOR' => 'Ekvádor',
    'EGYPT' => 'Egypt',
    'EL SALVADOR' => 'Salvador',
    'EQUATORIAL GUINEA' => 'Rovníková Guinea',
    'ESTONIA' => 'Estonsko',
    'ETHIOPIA' => 'Etiopie',
    'FAEROE ISLANDS' => 'Faerské ostrovy',
    'FALKLAND ISLANDS' => 'Falklandy (Malvíny)',
    'FIJI' => 'Fidži',
    'FINLAND' => 'Finsko',
    'FRANCE' => 'Francie',
    'FRENCH GUIANA' => 'Francouzská Guyana',
    'FRENCH POLYNESIA' => 'Francouzská Polynésie',
    'GABON' => 'Gabon',
    'GAMBIA' => 'Gambie',
    'GEORGIA' => 'Gruzie',
    'GERMANY' => 'Německo',
    'GHANA' => 'Ghana',
    'GIBRALTAR' => 'Gibraltar',
    'GREECE' => 'Řecko',
    'GREENLAND' => 'Grónsko',
    'GUADELOUPE' => 'Guadeloupe',
    'GUAM' => 'Guam',
    'GUATEMALA' => 'Guatemala',
    'GUINEA' => 'Rovníková Guinea',
    'GUYANA' => 'Guyana',
    'HAITI' => 'Haiti',
    'HONDURAS' => 'Honduras',
    'HONG KONG' => 'Hongkong',
    'HUNGARY' => 'Maďarsko',
    'ICELAND' => 'Island',
    'IFNI' => 'Ifni',
    'INDIA' => 'Indie',
    'INDONESIA' => 'Indonésie',
    'IRAN' => 'Írán',
    'IRAQ' => 'Irák',
    'IRELAND' => 'Spojené království',
    'ISRAEL' => 'Izrael',
    'ITALY' => 'Itálie',
    'IVORY COAST' => 'Pobřeží slonoviny',
    'JAMAICA' => 'Jamajka',
    'JAPAN' => 'Japonsko',
    'JORDAN' => 'Jordánsko',
    'KAZAKHSTAN' => 'Kazachstán',
    'KENYA' => 'Keňa',
    'KOREA' => 'Korea',
    'KOREA, SOUTH' => 'Severní Korea',
    'KUWAIT' => 'Kuvajt',
    'KYRGYZSTAN' => 'Kyrgyzstán',
    'LAOS' => 'Laos',
    'LATVIA' => 'Lotyšsko',
    'LEBANON' => 'Libanon',
    'LEEWARD ISLANDS' => 'Závětrné ostrovy',
    'LESOTHO' => 'Lesotho',
    'LIBYA' => 'Libye',
    'LIECHTENSTEIN' => 'Lichtenštejnsko',
    'LITHUANIA' => 'Litva',
    'LUXEMBOURG' => 'Lucembursko',
    'MACAO' => 'Macao',
    'MACEDONIA' => 'Makedonie',
    'MADAGASCAR' => 'Madagaskar',
    'MALAWI' => 'Malawi',
    'MALAYSIA' => 'Malajsie',
    'MALDIVES' => 'Maledivy',
    'MALI' => 'Mali',
    'MALTA' => 'Malta',
    'MARTINIQUE' => 'Martinik',
    'MAURITANIA' => 'Mauritánie',
    'MAURITIUS' => 'Mauricius',
    'MELANESIA' => 'Melanésie',
    'MEXICO' => 'Mexiko',
    'MOLDOVIA' => 'Moldavsko',
    'MONACO' => 'Monako',
    'MONGOLIA' => 'Mongolsko',
    'MOROCCO' => 'Maroko',
    'MOZAMBIQUE' => 'Mosambik',
    'MYANAMAR' => 'Svazová republika Myanmar',
    'NAMIBIA' => 'Namibie',
    'NEPAL' => 'Nepál',
    'NETHERLANDS' => 'Nizozemsko',
    'NETHERLANDS ANTILLES' => 'Nizozemské Antily',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'Nizozemské Antily neutrální zóna',
    'NEW CALADONIA' => 'Nová Kaledonie',
    'NEW HEBRIDES' => 'NOVÉ HERBIDY',
    'NEW ZEALAND' => 'Nový Zéland',
    'NICARAGUA' => 'Nikaragua',
    'NIGER' => 'Niger',
    'NIGERIA' => 'Nigérie',
    'NORFOLK ISLAND' => 'Norfolk',
    'NORWAY' => 'Norsko',
    'OMAN' => 'Omán',
    'OTHER' => 'OTHER',
    'PACIFIC ISLAND' => 'PACIFICKÉ OSTROVY',
    'PAKISTAN' => 'Pákistán',
    'PANAMA' => 'Panama',
    'PAPUA NEW GUINEA' => 'Papua-Nová Guinea',
    'PARAGUAY' => 'Paraguay',
    'PERU' => 'Peru',
    'PHILIPPINES' => 'Filipíny',
    'POLAND' => 'Polsko',
    'PORTUGAL' => 'Portugalsko',
    'PORTUGUESE TIMOR' => 'Východní Timor',
    'PUERTO RICO' => 'Portoriko',
    'QATAR' => 'Portoriko',
    'REPUBLIC OF BELARUS' => 'Běloruská republika',
    'REPUBLIC OF SOUTH AFRICA' => 'Jihoafrická republika',
    'REUNION' => 'Réunion',
    'ROMANIA' => 'Rumunsko',
    'RUSSIA' => 'Rusko',
    'RWANDA' => 'Rwanda',
    'RYUKYU ISLANDS' => 'Rjúkjú',
    'SABAH' => 'SABAH',
    'SAN MARINO' => 'San Marino',
    'SAUDI ARABIA' => 'Saúdská Arábie',
    'SENEGAL' => 'Senegal',
    'SERBIA' => 'Srbsko',
    'SEYCHELLES' => 'Seychely',
    'SIERRA LEONE' => 'Sierra Leone',
    'SINGAPORE' => 'Singapur',
    'SLOVAKIA' => 'Slovensko',
    'SLOVENIA' => 'Slovinsko',
    'SOMALILIAND' => 'SOMÁLSKO',
    'SOUTH AFRICA' => 'Jihoafrická republika',
    'SOUTH YEMEN' => 'JIŽNÍ JEMEN',
    'SPAIN' => 'Španělsko',
    'SPANISH SAHARA' => 'ŠPANĚLSKÁ SAHARA',
    'SRI LANKA' => 'Šrí Lanka',
    'ST. KITTS AND NEVIS' => 'ST. KITTS A NEVIS',
    'ST. LUCIA' => 'ST. LUCIA',
    'SUDAN' => 'Súdán',
    'SURINAM' => 'Surinam',
    'SW AFRICA' => 'JIHOZÁPADNÍ AFRIKA',
    'SWAZILAND' => 'Svazijsko',
    'SWEDEN' => 'Švédsko',
    'SWITZERLAND' => 'Švýcarsko',
    'SYRIA' => 'Sýrie',
    'TAIWAN' => 'Tchaj-wan',
    'TAJIKISTAN' => 'Tádžikistán',
    'TANZANIA' => 'Tanzanie',
    'THAILAND' => 'Thajsko',
    'TONGA' => 'Tonga',
    'TRINIDAD' => 'Trinidad a Tobago',
    'TUNISIA' => 'Tunisko',
    'TURKEY' => 'Turecko',
    'UGANDA' => 'Uganda',
    'UKRAINE' => 'Ukrajina',
    'UNITED ARAB EMIRATES' => 'Spojené arabské emiráty',
    'UNITED KINGDOM' => 'Spojené království',
    'URUGUAY' => 'Uruguay',
    'US PACIFIC ISLAND' => 'USA PACIFICKÉ OSTROVY',
    'US VIRGIN ISLANDS' => 'USA PANENSKÉ OSTROVY',
    'USA' => 'Spojené státy americké',
    'UZBEKISTAN' => 'Uzbekistán',
    'VANUATU' => 'Vanuatu',
    'VATICAN CITY' => 'Vatikán',
    'VENEZUELA' => 'Venezuela',
    'VIETNAM' => 'Vietnam',
    'WAKE ISLAND' => 'OSTROV WAKE',
    'WEST INDIES' => 'ZÁPADNÍ INDIE',
    'WESTERN SAHARA' => 'Západní Sahara',
    'YEMEN' => 'Jemen',
    'ZAIRE' => 'ZAIR',
    'ZAMBIA' => 'Zambie',
    'ZIMBABWE' => 'Zimbabwe',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'BIG-5 (Tchaj-wan a Hong Kong)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS cyrilice)',
    'CP1252' => 'CP1252 (MS západní evropské & USA)',
    'EUC-CN' => 'EUC-CN (GB2312 zjednodušená čínština)',
    'EUC-JP' => 'EUC-JP (Unix japonština)',
    'EUC-KR' => 'EUC-KR (korejština)',
    'EUC-TW' => 'EUC-TW (Taiwan)',
    'ISO-2022-JP' => 'ISO-2022-JP (japonština)',
    'ISO-2022-KR' => 'ISO-2022-KR (korejština)',
    'ISO-8859-1' => 'ISO-8859-1 (západní Evropa a USA)',
    'ISO-8859-2' => 'ISO-8859-2 (střední a východní Evropa)',
    'ISO-8859-3' => 'ISO-8859-3 (Latin 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Latin 4)',
    'ISO-8859-5' => 'ISO-8859-5 (cyrilice)',
    'ISO-8859-6' => 'ISO-8859-6 (arabština)',
    'ISO-8859-7' => 'ISO-8859-7 (řečtina)',
    'ISO-8859-8' => 'ISO-8859-8 (hebrejština)',
    'ISO-8859-9' => 'ISO-8859-9 (Latin 5)',
    'ISO-8859-10' => 'ISO-8859-10 (Latin 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Latin 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Latin 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Latin 9)',
    'KOI8-R' => 'KOI8-R (Ruská cyrilice)',
    'KOI8-U' => 'KOI8-U (ukrajinská cyrilice)',
    'SJIS' => 'SJIS (MS v japonštině)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'Afrika/Alžír',
    'Africa/Luanda' => 'Afrika/Luanda',
    'Africa/Porto-Novo' => 'Afrika/Porto-Novo',
    'Africa/Gaborone' => 'Afrika/Gaborone',
    'Africa/Ouagadougou' => 'Afrika/Ouagadougou',
    'Africa/Bujumbura' => 'Afrika/Bujumbura',
    'Africa/Douala' => 'Afrika/Douala',
    'Atlantic/Cape_Verde' => 'Atlantik/Cape_Verde',
    'Africa/Bangui' => 'Afrika/Bangui',
    'Africa/Ndjamena' => 'Afrika/Ndjamena',
    'Indian/Comoro' => 'Indický oceán/Comoro',
    'Africa/Kinshasa' => 'Afrika/Kinshasa',
    'Africa/Lubumbashi' => 'Afrika/Lubumbashi',
    'Africa/Brazzaville' => 'Afrika/Brazzaville',
    'Africa/Abidjan' => 'Afrika/Abidžan',
    'Africa/Djibouti' => 'Afrika/Džibutsko',
    'Africa/Cairo' => 'Afrika/Káhira',
    'Africa/Malabo' => 'Afrika/Malabo',
    'Africa/Asmera' => 'Afrika/Asmera',
    'Africa/Addis_Ababa' => 'Afrika/Addis_Abeba',
    'Africa/Libreville' => 'Afrika/Libreville',
    'Africa/Banjul' => 'Afrika/Banjul',
    'Africa/Accra' => 'Afrika/Accra',
    'Africa/Conakry' => 'Afrika/Conakry',
    'Africa/Bissau' => 'Afrika/Bissau',
    'Africa/Nairobi' => 'Afrika/Nairobi',
    'Africa/Maseru' => 'Afrika/Maseru',
    'Africa/Monrovia' => 'Afrika/Monrovia',
    'Africa/Tripoli' => 'Afrika/Tripolis',
    'Indian/Antananarivo' => 'Indický oceán/Antananarivo',
    'Africa/Blantyre' => 'Afrika/Blantyre',
    'Africa/Bamako' => 'Afrika/Bamako',
    'Africa/Nouakchott' => 'Afrika/Nouakchott',
    'Indian/Mauritius' => 'Indický oceán/Mauricius',
    'Indian/Mayotte' => 'Indický oceán/Mayotte',
    'Africa/Casablanca' => 'Afrika/Casablanca',
    'Africa/El_Aaiun' => 'Afrika/El_Aaiun',
    'Africa/Maputo' => 'Afrika/Maputo',
    'Africa/Windhoek' => 'Afrika/Windhoek',
    'Africa/Niamey' => 'Afrika/Niamey',
    'Africa/Lagos' => 'Afrika/Lagos',
    'Indian/Reunion' => 'Indický oceán/Reunion',
    'Africa/Kigali' => 'Afrika/Kigali',
    'Atlantic/St_Helena' => 'Atlantik/St_Helena',
    'Africa/Sao_Tome' => 'Afrika/Sv_Tomáš',
    'Africa/Dakar' => 'Afrika/Dakar',
    'Indian/Mahe' => 'Indický oceán/Mahe',
    'Africa/Freetown' => 'Afrika/Freetown',
    'Africa/Mogadishu' => 'Afrika/Mogadišu',
    'Africa/Johannesburg' => 'Afrika/Johannesburg',
    'Africa/Khartoum' => 'Afrika/Chartúm',
    'Africa/Mbabane' => 'Afrika/Mbabane',
    'Africa/Dar_es_Salaam' => 'Afrika/Dar_es_Salaam',
    'Africa/Lome' => 'Afrika/Lome',
    'Africa/Tunis' => 'Afrika/Tunis',
    'Africa/Kampala' => 'Afrika/Kampala',
    'Africa/Lusaka' => 'Afrika/Lusaka',
    'Africa/Harare' => 'Afrika/Harare',
    'Antarctica/Casey' => 'Antarktida/Casey',
    'Antarctica/Davis' => 'Antarktida/Davis',
    'Antarctica/Mawson' => 'Antarktida/Mawson',
    'Indian/Kerguelen' => 'Indie/Kerguelen',
    'Antarctica/DumontDUrville' => 'Antarktida/DumontDUrville',
    'Antarctica/Syowa' => 'Antarktida/Syowa',
    'Antarctica/Vostok' => 'Antarktida/Vostok',
    'Antarctica/Rothera' => 'Antarktida/Rothera',
    'Antarctica/Palmer' => 'Antarktida/Palmer',
    'Antarctica/McMurdo' => 'Antarktida/McMurdo',
    'Asia/Kabul' => 'Asie/Kábul',
    'Asia/Yerevan' => 'Asie/Jerevan',
    'Asia/Baku' => 'Asie/Baku',
    'Asia/Bahrain' => 'Asie/Bahrajn',
    'Asia/Dhaka' => 'Asie/Dháka',
    'Asia/Thimphu' => 'Asie/Thimphu',
    'Indian/Chagos' => 'Indický oceán/Chagos',
    'Asia/Brunei' => 'Asie/Brunej',
    'Asia/Rangoon' => 'Asie/Rangún',
    'Asia/Phnom_Penh' => 'Asie/Phnom_Penh',
    'Asia/Beijing' => 'Asie/Peking',
    'Asia/Harbin' => 'Asie/Harbin',
    'Asia/Shanghai' => 'Asie/Šanghaj',
    'Asia/Chongqing' => 'Asie/Chongqing',
    'Asia/Urumqi' => 'Asie/Urumqi',
    'Asia/Kashgar' => 'Asie/Kašgar',
    'Asia/Hong_Kong' => 'Asie/Hong_Kong',
    'Asia/Taipei' => 'Asie/Tchaj-pej',
    'Asia/Macau' => 'Asie/Macau',
    'Asia/Nicosia' => 'Asie/Nicosia',
    'Asia/Tbilisi' => 'Asie/Tbilisi',
    'Asia/Dili' => 'Asie/Dílí',
    'Asia/Calcutta' => 'Asie/Kalkata',
    'Asia/Jakarta' => 'Asie/Jakarta',
    'Asia/Pontianak' => 'Asie/Pontianak',
    'Asia/Makassar' => 'Asie/Makassar',
    'Asia/Jayapura' => 'Asie/Jayapura',
    'Asia/Tehran' => 'Asie/Teherán',
    'Asia/Baghdad' => 'Asie/Bagdád',
    'Asia/Jerusalem' => 'Asie/Jeruzalém',
    'Asia/Tokyo' => 'Asie/Tokio',
    'Asia/Amman' => 'Asie/Amman',
    'Asia/Almaty' => 'Asie/Almaty',
    'Asia/Qyzylorda' => 'Asie/Qyzylorda',
    'Asia/Aqtobe' => 'Asie/Aqtobe',
    'Asia/Aqtau' => 'Asie/Aqtau',
    'Asia/Oral' => 'Asie/Oral',
    'Asia/Bishkek' => 'Asie/Biškek',
    'Asia/Seoul' => 'Asie/Soul',
    'Asia/Pyongyang' => 'Asie/Pchjongjang',
    'Asia/Kuwait' => 'Asie/Kuvajt',
    'Asia/Vientiane' => 'Asie/Vientiane',
    'Asia/Beirut' => 'Asie/Bejrút',
    'Asia/Kuala_Lumpur' => 'Asie/Kuala_Lumpur',
    'Asia/Kuching' => 'Asie/Kuching',
    'Indian/Maldives' => 'Indie/Maledivy',
    'Asia/Hovd' => 'Asie/Hovd',
    'Asia/Ulaanbaatar' => 'Asie/Ulaanbaatar',
    'Asia/Choibalsan' => 'Asie/Čojbalsan',
    'Asia/Katmandu' => 'Asie/Káthmándú',
    'Asia/Muscat' => 'Asie/Muscat',
    'Asia/Karachi' => 'Asie/Karáčí',
    'Asia/Gaza' => 'Asie/Gaza',
    'Asia/Manila' => 'Asie/Manila',
    'Asia/Qatar' => 'Asie/Katar',
    'Asia/Riyadh' => 'Asie/Rijád',
    'Asia/Singapore' => 'Asie Singapur',
    'Asia/Colombo' => 'Asie/Colombo',
    'Asia/Damascus' => 'Asie/Damašek',
    'Asia/Dushanbe' => 'Asie/Dushanbe',
    'Asia/Bangkok' => 'Asie/Bangkok',
    'Asia/Ashgabat' => 'Asie/Ašchabad',
    'Asia/Dubai' => 'Asie/Dubaj',
    'Asia/Samarkand' => 'Asie/Samarkand',
    'Asia/Tashkent' => 'Asie/Taškent',
    'Asia/Saigon' => 'Asie/Saigon',
    'Asia/Aden' => 'Asie/Aden',
    'Australia/Darwin' => 'Austrálie/Darwin',
    'Australia/Perth' => 'Austrálie/Perth',
    'Australia/Brisbane' => 'Austrálie/Brisbane',
    'Australia/Lindeman' => 'Austrálie/Lindeman',
    'Australia/Adelaide' => 'Austrálie/Adelaide',
    'Australia/Hobart' => 'Austrálie/Hobart',
    'Australia/Currie' => 'Austrálie/Currie',
    'Australia/Melbourne' => 'Austrálie/Melbourne',
    'Australia/Sydney' => 'Austrálie/Sydney',
    'Australia/Broken_Hill' => 'Austrálie/Broken_Hill',
    'Indian/Christmas' => 'Indický oceán/Vánoční_ostrov',
    'Pacific/Rarotonga' => 'Tichomoří/Rarotonga',
    'Indian/Cocos' => 'Indický oceán/Cocos',
    'Pacific/Fiji' => 'Tichomoří/Fidži',
    'Pacific/Gambier' => 'Tichomoří/Gambier',
    'Pacific/Marquesas' => 'Tichomoří/Markézy',
    'Pacific/Tahiti' => 'Tichomoří/Tahiti',
    'Pacific/Guam' => 'Tichomoří/Guam',
    'Pacific/Tarawa' => 'Tichomoří/Tarawa',
    'Pacific/Enderbury' => 'Tichomoří/Enderbury',
    'Pacific/Kiritimati' => 'Tichomoří/Kiritimati',
    'Pacific/Saipan' => 'Tichomoří/Saipan',
    'Pacific/Majuro' => 'Tichomoří/Majuro',
    'Pacific/Kwajalein' => 'Tichomoří/Kwajalein',
    'Pacific/Truk' => 'Tichomoří/Truk',
    'Pacific/Pohnpei' => 'Pacifik/Pohnpei',
    'Pacific/Kosrae' => 'Tichomoří/Kosrae',
    'Pacific/Nauru' => 'Tichomoří/Nauru',
    'Pacific/Noumea' => 'Tichomoří/Noumea',
    'Pacific/Auckland' => 'Tichomoří/Auckland',
    'Pacific/Chatham' => 'Tichomoří/Chatham',
    'Pacific/Niue' => 'Tichomoří/Niue',
    'Pacific/Norfolk' => 'Tichomoří/Norfolk',
    'Pacific/Palau' => 'Tichý oceán/Palau',
    'Pacific/Port_Moresby' => 'Tichomoří/Port_Moresby',
    'Pacific/Pitcairn' => 'Tichomoří/Pitcairn',
    'Pacific/Pago_Pago' => 'Tichomoří/Pago_Pago',
    'Pacific/Apia' => 'Tichomoří/Apia',
    'Pacific/Guadalcanal' => 'Tichomoří/Guadalcanal',
    'Pacific/Fakaofo' => 'Tichomoří/Fakaofo',
    'Pacific/Tongatapu' => 'Tichomoří/Tongatapu',
    'Pacific/Funafuti' => 'Tichomoří/Funafuti',
    'Pacific/Johnston' => 'Tichomoří/Johnston',
    'Pacific/Midway' => 'Tichomoří/Midway',
    'Pacific/Wake' => 'Tichomoří/Wake',
    'Pacific/Efate' => 'Tichomoří/Efate',
    'Pacific/Wallis' => 'Tichomoří/Wallis',
    'Europe/London' => 'Evropa/Londýn',
    'Europe/Dublin' => 'Evropa/Dublin',
    'WET' => 'Západoevropský čas',
    'CET' => 'Středoevropský čas',
    'MET' => 'Středoevropský čas',
    'EET' => 'Východoevropský čas',
    'Europe/Tirane' => 'Evropa/Tirane',
    'Europe/Andorra' => 'Evropa/Andorra',
    'Europe/Vienna' => 'Evropa/Vídeň',
    'Europe/Minsk' => 'Evropa/Minsk',
    'Europe/Brussels' => 'Evropa/Brusel',
    'Europe/Sofia' => 'Evropa/Sofia',
    'Europe/Prague' => 'Evropa/Praha',
    'Europe/Copenhagen' => 'Evropa/Kodaň',
    'Atlantic/Faeroe' => 'Atlantik/Faerské_ostrovy',
    'America/Danmarkshavn' => 'Amerika/Danmarkshavn',
    'America/Scoresbysund' => 'Amerika/Scoresbysund',
    'America/Godthab' => 'Amerika/Godthab',
    'America/Thule' => 'Amerika/Thule',
    'Europe/Tallinn' => 'Evropa/Tallinn',
    'Europe/Helsinki' => 'Evropa/Helsinki',
    'Europe/Paris' => 'Evropa/Paříž',
    'Europe/Berlin' => 'Evropa/Berlín',
    'Europe/Gibraltar' => 'Evropa/Gibraltar',
    'Europe/Athens' => 'Evropa/Atény',
    'Europe/Budapest' => 'Evropa/Budapešť',
    'Atlantic/Reykjavik' => 'Atlantik/Rejkjavík',
    'Europe/Rome' => 'Evropa/Řím',
    'Europe/Riga' => 'Evropa/Riga',
    'Europe/Vaduz' => 'Evropa/Vaduz',
    'Europe/Vilnius' => 'Evropa/Vilnius',
    'Europe/Luxembourg' => 'Evropa/Lucembursko',
    'Europe/Malta' => 'Evropa/Malta',
    'Europe/Chisinau' => 'Evropa/Kišiněv',
    'Europe/Monaco' => 'Evropa/Monako',
    'Europe/Amsterdam' => 'Evropa/Amsterdam',
    'Europe/Oslo' => 'Evropa/Oslo',
    'Europe/Warsaw' => 'Evropa/Varšava',
    'Europe/Lisbon' => 'Evropa/Lisabon',
    'Atlantic/Azores' => 'Atlantik/Azory',
    'Atlantic/Madeira' => 'Atlantik/Madeira',
    'Europe/Bucharest' => 'Evropa/Bukurešť',
    'Europe/Kaliningrad' => 'Evropa/Kaliningrad',
    'Europe/Moscow' => 'Evropa/Moskva',
    'Europe/Samara' => 'Evropa/Samara',
    'Asia/Yekaterinburg' => 'Asie/Jekatěrinburg',
    'Asia/Omsk' => 'Asie/Omsk',
    'Asia/Novosibirsk' => 'Asie/Novosibirsk',
    'Asia/Krasnoyarsk' => 'Asie/Krasnojarsk',
    'Asia/Irkutsk' => 'Asie/Irkutsk',
    'Asia/Yakutsk' => 'Asie/Jakutsk',
    'Asia/Vladivostok' => 'Asie/Vladivostok',
    'Asia/Sakhalin' => 'Asie/Sachalin',
    'Asia/Magadan' => 'Asie/Magadan',
    'Asia/Kamchatka' => 'Asie/Kamčatka',
    'Asia/Anadyr' => 'Asie/Anadyr',
    'Europe/Belgrade' => 'Evropa/Bělehrad',
    'Europe/Madrid' => 'Evropa/Madrid',
    'Africa/Ceuta' => 'Afrika/Ceuta',
    'Atlantic/Canary' => 'Atlantik/Kanárské ostrovy',
    'Europe/Stockholm' => 'Evropa/Stockholm',
    'Europe/Zurich' => 'Evropa/Zurich',
    'Europe/Istanbul' => 'Evropa/Istanbul',
    'Europe/Kiev' => 'Evropa/Kyjev',
    'Europe/Uzhgorod' => 'Evropa/Užhorod',
    'Europe/Zaporozhye' => 'Evropa/Zaporozhye',
    'Europe/Simferopol' => 'Evropa/Simferopol',
    'America/New_York' => 'Amerika/New_York',
    'America/Chicago' => 'Amerika/Chicago',
    'America/North_Dakota/Center' => 'Amerika/Severní_Dakota/Center',
    'America/Denver' => 'Amerika/Denver',
    'America/Los_Angeles' => 'Amerika/Los_Angeles',
    'America/Juneau' => 'Amerika/Juneau',
    'America/Yakutat' => 'Amerika/Yakutatsko',
    'America/Anchorage' => 'Amerika/Anchorage',
    'America/Nome' => 'Amerika/Nome',
    'America/Adak' => 'Amerika/Adak',
    'Pacific/Honolulu' => 'Tichomoří/Honolulu',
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
    'America/Belize' => 'Amerika Belize',
    'Atlantic/Bermuda' => 'Atlantik/Bermudy',
    'America/Cayman' => 'Amerika/Kajmanské ostrovy',
    'America/Costa_Rica' => 'Amerika/Costa_Rica',
    'America/Havana' => 'Amerika/Havana',
    'America/Dominica' => 'Amerika/Dominica',
    'America/Santo_Domingo' => 'Amerika/Santo_Domingo',
    'America/El_Salvador' => 'Amerika/El_Salvador',
    'America/Grenada' => 'Amerika/Grenada',
    'America/Guadeloupe' => 'Amerika/Guadeloupe',
    'America/Guatemala' => 'Amerika/Guatemala',
    'America/Port-au-Prince' => 'Amerika/Port-au-Prince',
    'America/Tegucigalpa' => 'Amerika/Tegucigalpa',
    'America/Jamaica' => 'Amerika/Jamajka',
    'America/Martinique' => 'Amerika/Martinik',
    'America/Montserrat' => 'Amerika/Montserrat',
    'America/Managua' => 'Amerika/Managua',
    'America/Panama' => 'Amerika/Panama',
    'America/Puerto_Rico' => 'Amerika/Puerto_Rico',
    'America/St_Kitts' => 'Amerika/Sv_Kryštof',
    'America/St_Lucia' => 'Amerika/Sv_Lucie',
    'America/Miquelon' => 'Amerika/Miquelon',
    'America/St_Vincent' => 'Amerika/St_Vincent',
    'America/Grand_Turk' => 'Amerika/Grand_Turk',
    'America/Tortola' => 'Amerika/Tortola',
    'America/St_Thomas' => 'Amerika/St_Thomas',
    'America/Argentina/Buenos_Aires' => 'Amerika/Argentina/Buenos_Aires',
    'America/Argentina/Cordoba' => 'Amerika/Argentina/Cordoba',
    'America/Argentina/Tucuman' => 'Amerika/Argentina/Tucuman',
    'America/Argentina/La_Rioja' => 'Amerika/Argentina/La_Rioja',
    'America/Argentina/San_Juan' => 'Amerika/Argentina/San_Juan',
    'America/Argentina/Jujuy' => 'Amerika/Argentina/Jujuy',
    'America/Argentina/Catamarca' => 'Amerika/Argentina/Catamarca',
    'America/Argentina/Mendoza' => 'Amerika/Argentina/Mendoza',
    'America/Argentina/Rio_Gallegos' => 'Amerika/Argentina/Rio_Gallegos',
    'America/Argentina/Ushuaia' => 'Amerika/Argentina/Ushuaia',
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
    'America/Eirunepe' => 'Amerika/Eirunepe',
    'America/Rio_Branco' => 'Amerika/Rio_Branco',
    'America/Santiago' => 'Amerika/Santiago',
    'Pacific/Easter' => 'Tichomoří/Velikonoční_ostrovy',
    'America/Bogota' => 'Amerika/Bogota',
    'America/Curacao' => 'Amerika/Curacao',
    'America/Guayaquil' => 'Amerika/Guayaquil',
    'Pacific/Galapagos' => 'Tichomoří/Galapágy',
    'Atlantic/Stanley' => 'Atlantik/Stanley',
    'America/Cayenne' => 'Amerika/Cayenne',
    'America/Guyana' => 'Amerika/Guyana',
    'America/Asuncion' => 'Amerika/Asunción',
    'America/Lima' => 'Amerika/Lima',
    'Atlantic/South_Georgia' => 'Atlantik/South_Georgia',
    'America/Paramaribo' => 'Amerika/Paramaribo',
    'America/Port_of_Spain' => 'Amerika/Port_of_Spain',
    'America/Montevideo' => 'Amerika/Montevideo',
    'America/Caracas' => 'Amerika/Caracas',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'Jít na setkání',
    'IBMSmartCloud' => 'IBM SmartCloud',
    'Google' => 'Google',
    'Box' => 'Box.net',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Kontakty Google',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Drive',
);
$app_list_strings['token_status'] = array(
    1 => 'Požadavek',
    2 => 'Přístup',
    3 => 'Neplatné',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Kampaň',
    'email' => 'Email',
    'event' => 'Událost',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Kampaň',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Kampaň',
    'email' => 'Email',
    'event' => 'Událost',
    'system' => 'System',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Znalostní báze';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'Kategorie znalostní databáze';
$app_list_strings['aok_status_list']['Draft'] = 'Koncept';
$app_list_strings['aok_status_list']['Expired'] = 'Vypršelo';
$app_list_strings['aok_status_list']['In_Review'] = 'V přezkumu';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Soukromé';
$app_list_strings['aok_status_list']['published_public'] = 'Veřejné';

$app_list_strings['moduleList']['FP_events'] = 'Události';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Místo';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Pozvaný';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Nepozvaný';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Zúčastnil se';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Nezúčastnil se';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Přijato';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Odmítnuté';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Žádná odpověď';

$app_strings['LBL_STATUS_EVENT'] = 'Stav pozvání';
$app_strings['LBL_ACCEPT_STATUS'] = 'Přijmout stav';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Vybrat tuto stránku';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Vybrat vše';
$app_strings['LBL_LISTVIEW_NONE'] = 'Žádný';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Události případu';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Aktualizace případu';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '=== Prosím odpovězte nad tímto řádkem ===';

//aop
$app_list_strings['case_state_default_key'] = 'Otevřené';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Otevřít',
        'Closed' => 'Uzavřeno',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'Nový',
        'Open_Assigned' => 'Přiřazeno',
        'Closed_Closed' => 'Uzavřeno',
        'Open_Pending Input' => 'Čekající vstup',
        'Closed_Rejected' => 'Zamítnuto',
        'Closed_Duplicate' => 'Kopírovat',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Jeden uživatel',
        'Account' => 'Uživatel účtu',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'Výchozí nastavení systému',
    'singleUser' => 'Jeden Uživatel',
    'roundRobin' => 'Round-Robin',
    'leastBusy' => 'Nejméně vytížený',
    'random' => 'Náhodně',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Reporty';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Podmínky reportu';
$app_list_strings['moduleList']['AOR_Charts'] = 'Grafy reportu';
$app_list_strings['moduleList']['AOR_Fields'] = 'Pole reportu';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Naplánované reporty';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Rovná se';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Nerovná se';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Větší než';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Menší než';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Větší nebo rovno';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Menší nebo rovno';
$app_list_strings['aor_operator_list']['Contains'] = 'Obsahuje';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Začíná s';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Končí na';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'R-m-d';
$app_list_strings['aor_format_options']['m-d-Y'] = 'm-d-R';
$app_list_strings['aor_format_options']['d-m-Y'] = 'd-m-R';
$app_list_strings['aor_format_options']['Y/m/d'] = 'R/m/d';
$app_list_strings['aor_format_options']['m/d/Y'] = 'm/d/R';
$app_list_strings['aor_format_options']['d/m/Y'] = 'd/m/R';
$app_list_strings['aor_format_options']['Y.m.d'] = 'R.m.d';
$app_list_strings['aor_format_options']['m.d.Y'] = 'm.d.R';
$app_list_strings['aor_format_options']['d.m.Y'] = 'd.m.R';
$app_list_strings['aor_format_options']['Ymd'] = 'Rmd';
$app_list_strings['aor_format_options']['Y-m'] = 'R-m';
$app_list_strings['aor_format_options']['Y'] = 'R';
$app_list_strings['aor_condition_operator_list']['And'] = 'And';
$app_list_strings['aor_condition_operator_list']['OR'] = 'NEBO';
$app_list_strings['aor_condition_type_list']['Value'] = 'Hodnota';
$app_list_strings['aor_condition_type_list']['Field'] = 'Pole';
$app_list_strings['aor_condition_type_list']['Date'] = 'Datum';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Jeden z';
$app_list_strings['aor_condition_type_list']['Period'] = 'Období';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Aktuální uživatel';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Minuty';
$app_list_strings['aor_date_type_list']['hour'] = 'Hodiny';
$app_list_strings['aor_date_type_list']['day'] = 'Dny';
$app_list_strings['aor_date_type_list']['week'] = 'Týdny';
$app_list_strings['aor_date_type_list']['month'] = 'Měsíce';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Otevírací hodiny';
$app_list_strings['aor_date_options']['now'] = 'Nyní';
$app_list_strings['aor_date_options']['field'] = 'Toto pole';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Vzestupně';
$app_list_strings['aor_sort_operator']['DESC'] = 'Sestupně';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Počet';
$app_list_strings['aor_function_list']['MIN'] = 'Minimální';
$app_list_strings['aor_function_list']['MAX'] = 'Maximální';
$app_list_strings['aor_function_list']['SUM'] = 'Součet';
$app_list_strings['aor_function_list']['AVG'] = 'Průměr';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Počet';
$app_list_strings['aor_total_options']['SUM'] = 'Součet';
$app_list_strings['aor_total_options']['AVG'] = 'Průměr';
$app_list_strings['aor_chart_types']['bar'] = 'Sloupcový graf';
$app_list_strings['aor_chart_types']['line'] = 'Linkový graf';
$app_list_strings['aor_chart_types']['pie'] = 'Koláčový graf';
$app_list_strings['aor_chart_types']['radar'] = 'Hvězdicový graf';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Skládaný pruh';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Seskupený pruh';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Měsíčně';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Týdně';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Denně';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Aktivní';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Neaktivní';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Uživatel';
$app_list_strings['aor_email_type_list']['Users'] = 'Uživatelé';
$app_list_strings['aor_assign_options']['all'] = 'Všichni Uživatelé';
$app_list_strings['aor_assign_options']['role'] = 'Všichni Uživatelé role';
$app_list_strings['aor_assign_options']['security_group'] = 'Všichni Uživatelé v Bezpečnostní skupině';
$app_list_strings['date_time_period_list']['today'] = 'Dnes';
$app_list_strings['date_time_period_list']['yesterday'] = 'Včera';
$app_list_strings['date_time_period_list']['this_week'] = 'Tento týden';
$app_list_strings['date_time_period_list']['last_week'] = 'Minulý týden';
$app_list_strings['date_time_period_list']['last_month'] = 'Minulý měsíc';
$app_list_strings['date_time_period_list']['this_month'] = 'Tento měsíc';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Aktuální čtvrtletí';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Minulé čtvrtletí';
$app_list_strings['date_time_period_list']['this_year'] = 'Tento rok';
$app_list_strings['date_time_period_list']['last_year'] = 'Minulý rok';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'na';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'na';
$app_strings['LBL_CRON_AT'] = 'v';
$app_strings['LBL_CRON_RAW'] = 'Rozšířené';
$app_strings['LBL_CRON_MIN'] = 'Minuty';
$app_strings['LBL_CRON_HOUR'] = 'Hodiny';
$app_strings['LBL_CRON_DAY'] = 'Den';
$app_strings['LBL_CRON_MONTH'] = 'Měsíc';
$app_strings['LBL_CRON_DOW'] = 'Dny týdnu';
$app_strings['LBL_CRON_DAILY'] = 'Denně';
$app_strings['LBL_CRON_WEEKLY'] = 'Týdně';
$app_strings['LBL_CRON_MONTHLY'] = 'Měsíčně';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Smlouvy';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Faktury';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF - šablony';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Produkty - Kategorie';
$app_list_strings['moduleList']['AOS_Products'] = 'Products';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Položky řádku';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Řada skupiny položek';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Nabídky';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Analytik';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Konkurent';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Zákazník';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Integrátor';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Investor';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Partner';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Tisk';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Možný zákazník';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'Distributor';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'Jiné';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Koncept';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Jednání';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Doručený';
$app_list_strings['quote_stage_dom']['On Hold'] = 'Pozastavený';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Potvrzeno';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Uzavřeno přijato';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Uzavřeno Ztráta';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Uzavřeno mrtvo';
$app_list_strings['quote_term_dom']['Net 15'] = 'Netto 15';
$app_list_strings['quote_term_dom']['Net 30'] = 'Netto 30';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Schváleno';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Neschváleno';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0 %';
$app_list_strings['vat_list']['5.0'] = '5 %';
$app_list_strings['vat_list']['7.5'] = '7,5 %';
$app_list_strings['vat_list']['17.5'] = '17,5 %';
$app_list_strings['vat_list']['20.0'] = '20 %';
$app_list_strings['discount_list']['Percentage'] = 'Procen.';
$app_list_strings['discount_list']['Amount'] = 'Obj.';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Analytik';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Konkurent';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Zákazník';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Integrátor';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Investor';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Partner';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Tisk';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Možný zákazník';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'Distributor';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'Jiné';
$app_list_strings['invoice_status_dom']['Paid'] = 'Uhrazeno';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Neuhrazeno';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Zrušeno';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Nefakturováno';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Fakturováno';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'Laptopy';
$app_list_strings['product_category_dom']['Desktops'] = 'Desktopy';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Dobrý';
$app_list_strings['product_type_dom']['Service'] = 'Service';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Nabídky';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Faktury';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Smlouvy';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Nabídky';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Faktury';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Smlouvy';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Firmy';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Kontakty';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Iniciativy';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Nezahájeno';
$app_list_strings['contract_status_list']['In Progress'] = 'V procesu';
$app_list_strings['contract_status_list']['Signed'] = 'Podepsáno';
$app_list_strings['contract_type_list']['Type'] = 'Typ';
$app_strings['LBL_PRINT_AS_PDF'] = 'Tisk jako PDF';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Prosím vyberte šablonu';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'Chyba\nNebyla nalezena šablona.\nProsí vytvořte PDF šablonu v modulu PDF šablon';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Workflow';
$app_list_strings['moduleList']['AOW_Conditions'] = 'Podmínky workflow';
$app_list_strings['moduleList']['AOW_Processed'] = 'Procesní audit';
$app_list_strings['moduleList']['AOW_Actions'] = 'Akce workflow';
$app_list_strings['aow_status_list']['Active'] = 'Aktivní';
$app_list_strings['aow_status_list']['Inactive'] = 'Neaktivní';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Equal To';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'Not Equal To';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Větší než';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Menší než';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Greater Than or Equal To';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Less Than or Equal To';
$app_list_strings['aow_operator_list']['Contains'] = 'Obsahuje';
$app_list_strings['aow_operator_list']['Starts_With'] = 'Začíná s';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Ends With';
$app_list_strings['aow_operator_list']['is_null'] = 'Je Null';
$app_list_strings['aow_process_status_list']['Complete'] = 'Kompletní';
$app_list_strings['aow_process_status_list']['Running'] = 'Běžící';
$app_list_strings['aow_process_status_list']['Pending'] = 'Čekající';
$app_list_strings['aow_process_status_list']['Failed'] = 'Selhalo';
$app_list_strings['aow_condition_operator_list']['And'] = 'And';
$app_list_strings['aow_condition_operator_list']['OR'] = 'NEBO';
$app_list_strings['aow_condition_type_list']['Value'] = 'Value';
$app_list_strings['aow_condition_type_list']['Field'] = 'Field';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Změna';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'V bezpečnostní skupině';
$app_list_strings['aow_condition_type_list']['Date'] = 'Datum';
$app_list_strings['aow_condition_type_list']['Multi'] = 'One of';
$app_list_strings['aow_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_action_type_list']['Date'] = 'Datum';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Round Robin';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Nejméně zaneprázdněný';
$app_list_strings['aow_action_type_list']['Random'] = 'Random';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Minuty';
$app_list_strings['aow_date_type_list']['hour'] = 'Hodiny';
$app_list_strings['aow_date_type_list']['day'] = 'Dny';
$app_list_strings['aow_date_type_list']['week'] = 'Weeks';
$app_list_strings['aow_date_type_list']['month'] = 'Months';
$app_list_strings['aow_date_type_list']['year'] = 'Years';
$app_list_strings['aow_date_type_list']['business_hours'] = 'Business Hours';
$app_list_strings['aow_date_options']['now'] = 'Nyní';
$app_list_strings['aow_date_options']['today'] = 'Dnes';
$app_list_strings['aow_date_options']['field'] = 'Toto pole';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'Všichni Uživatelé';
$app_list_strings['aow_assign_options']['role'] = 'Všichni Uživatelé role';
$app_list_strings['aow_assign_options']['security_group'] = 'Všichni Uživatelé v Bezpečnostní skupině';
$app_list_strings['aow_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aow_email_type_list']['Record Email'] = 'Zaznamenat email';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Související pole';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Uživatel';
$app_list_strings['aow_email_type_list']['Users'] = 'Uživatelé';
$app_list_strings['aow_email_to_list']['to'] = 'To';
$app_list_strings['aow_email_to_list']['cc'] = 'Kopie';
$app_list_strings['aow_email_to_list']['bcc'] = 'Skrytá kopie';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Všechny záznamy';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Nový záznam';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Změněný záznam';
$app_list_strings['aow_run_when_list']['Always'] = 'Vždy';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Pouze při uložení';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Pouze v plánovači';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Projekty - šablony';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Šablony úkolu projektu';
$app_list_strings['relationship_type_list']['FS'] = 'Od konce na začátek';
$app_list_strings['relationship_type_list']['SS'] = 'Od začátku na začátek';
$app_list_strings['duration_unit_dom']['Days'] = 'Dny';
$app_list_strings['duration_unit_dom']['Hours'] = 'Hodiny';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Zobrazit Ganttův diagram';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Zobrazit detail';
$app_strings['LBL_CREATE_PROJECT'] = 'Přidat projekt';

//gmaps
$app_strings['LBL_MAP'] = 'Mapa';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Zeměpisná délka';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Zeměpisná šířka';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Stav Geocode';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Adresa';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Mapy';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Mapy - značky';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Mapy - oblasti';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Mapy - cache adres';

$app_list_strings['moduleList']['jjwp_Partners'] = 'JJWP partneři';

$app_list_strings['map_unit_type_list']['mi'] = 'Míle';
$app_list_strings['map_unit_type_list']['km'] = 'Kilometry';

$app_list_strings['map_module_type_list']['Accounts'] = 'Firmy';
$app_list_strings['map_module_type_list']['Contacts'] = 'Kontakty';
$app_list_strings['map_module_type_list']['Cases'] = 'Případy';
$app_list_strings['map_module_type_list']['Leads'] = 'Iniciativy';
$app_list_strings['map_module_type_list']['Meetings'] = 'Schůzky';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Příležitosti';
$app_list_strings['map_module_type_list']['Project'] = 'Projekty';
$app_list_strings['map_module_type_list']['Prospects'] = 'Cíle';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Firma';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Kontakt';
$app_list_strings['map_relate_type_list']['Cases'] = 'Případ';
$app_list_strings['map_relate_type_list']['Leads'] = 'Iniciativa';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Schůzky';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Příležitost';
$app_list_strings['map_relate_type_list']['Project'] = 'Projekt';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Cíl';

$app_list_strings['marker_image_list']['accident'] = 'Nehoda';
$app_list_strings['marker_image_list']['administration'] = 'Administrace';
$app_list_strings['marker_image_list']['agriculture'] = 'Zemědělství';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Malé letadlo';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Letecká turistika';
$app_list_strings['marker_image_list']['airport'] = 'Letiště';
$app_list_strings['marker_image_list']['amphitheater'] = 'Přírodní divadlo';
$app_list_strings['marker_image_list']['apartment'] = 'Apartmány';
$app_list_strings['marker_image_list']['aquarium'] = 'Akvárium';
$app_list_strings['marker_image_list']['arch'] = 'Oblouk';
$app_list_strings['marker_image_list']['atm'] = 'Bankomat';
$app_list_strings['marker_image_list']['audio'] = 'Zvuk';
$app_list_strings['marker_image_list']['bank'] = 'Banka';
$app_list_strings['marker_image_list']['bank_euro'] = 'Banka Euro';
$app_list_strings['marker_image_list']['bank_pound'] = 'Banka Libra';
$app_list_strings['marker_image_list']['bar'] = 'Sloupec';
$app_list_strings['marker_image_list']['beach'] = 'Pláž';
$app_list_strings['marker_image_list']['beautiful'] = 'Krása';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Cyklo parkoviště';
$app_list_strings['marker_image_list']['big_city'] = 'Velké město';
$app_list_strings['marker_image_list']['bridge'] = 'Most';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Moderní most';
$app_list_strings['marker_image_list']['bus'] = 'Autobus';
$app_list_strings['marker_image_list']['cable_car'] = 'Lanovka';
$app_list_strings['marker_image_list']['car'] = 'Auto';
$app_list_strings['marker_image_list']['car_rental'] = 'Půjčovna aut';
$app_list_strings['marker_image_list']['carrepair'] = 'Autoservis';
$app_list_strings['marker_image_list']['castle'] = 'Zámek';
$app_list_strings['marker_image_list']['cathedral'] = 'Katedrála';
$app_list_strings['marker_image_list']['chapel'] = 'Kaple';
$app_list_strings['marker_image_list']['church'] = 'Kostel';
$app_list_strings['marker_image_list']['city_square'] = 'Náměstí';
$app_list_strings['marker_image_list']['cluster'] = 'Cluster';
$app_list_strings['marker_image_list']['cluster_2'] = 'Cluster 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Cluster 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Cluster 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Cluster 5';
$app_list_strings['marker_image_list']['coffee'] = 'Káva';
$app_list_strings['marker_image_list']['community_centre'] = 'Komunitní centrum';
$app_list_strings['marker_image_list']['company'] = 'Firma';
$app_list_strings['marker_image_list']['conference'] = 'Konference';
$app_list_strings['marker_image_list']['construction'] = 'Stavebnictví';
$app_list_strings['marker_image_list']['convenience'] = 'Pohodlí';
$app_list_strings['marker_image_list']['court'] = 'Soud';
$app_list_strings['marker_image_list']['cruise'] = 'Plavba';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Směnárna';
$app_list_strings['marker_image_list']['customs'] = 'Celní správa';
$app_list_strings['marker_image_list']['cycling'] = 'Cyklistika';
$app_list_strings['marker_image_list']['dam'] = 'Přehrada';
$app_list_strings['marker_image_list']['dentist'] = 'Zubař';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Obchodní dům';
$app_list_strings['marker_image_list']['disability'] = 'Ivalidita';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Parkování pro invalidy';
$app_list_strings['marker_image_list']['doctor'] = 'Doktor';
$app_list_strings['marker_image_list']['dog_leash'] = 'Vodítko';
$app_list_strings['marker_image_list']['down'] = 'Dolů';
$app_list_strings['marker_image_list']['down_left'] = 'Vlevo dolů';
$app_list_strings['marker_image_list']['down_right'] = 'Vpravo dolů';
$app_list_strings['marker_image_list']['down_then_left'] = 'Dolů a pak doleva';
$app_list_strings['marker_image_list']['down_then_right'] = 'Dolů a pak doprava';
$app_list_strings['marker_image_list']['drugs'] = 'Léky';
$app_list_strings['marker_image_list']['elevator'] = 'Výtah';
$app_list_strings['marker_image_list']['embassy'] = 'Ambasáda';
$app_list_strings['marker_image_list']['expert'] = 'Expert';
$app_list_strings['marker_image_list']['factory'] = 'Továrna';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Padající kamení';
$app_list_strings['marker_image_list']['fast_food'] = 'Rychlé občerstvení';
$app_list_strings['marker_image_list']['festival'] = 'Festival';
$app_list_strings['marker_image_list']['fjord'] = 'Fjord';
$app_list_strings['marker_image_list']['forest'] = 'Les';
$app_list_strings['marker_image_list']['fountain'] = 'Fontána';
$app_list_strings['marker_image_list']['friday'] = 'Pátek';
$app_list_strings['marker_image_list']['garden'] = 'Zahrada';
$app_list_strings['marker_image_list']['gas_station'] = 'Čerpací stanice';
$app_list_strings['marker_image_list']['geyser'] = 'Gejzír';
$app_list_strings['marker_image_list']['gifts'] = 'Dárky';
$app_list_strings['marker_image_list']['gourmet'] = 'Labužník';
$app_list_strings['marker_image_list']['grocery'] = 'Obchod s potravinami';
$app_list_strings['marker_image_list']['hairsalon'] = 'Kadeřnictví';
$app_list_strings['marker_image_list']['helicopter'] = 'Vrtulník';
$app_list_strings['marker_image_list']['highway'] = 'Dálnice';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Historické čtvrtletí';
$app_list_strings['marker_image_list']['home'] = 'Domů';
$app_list_strings['marker_image_list']['hospital'] = 'Nemocnice';
$app_list_strings['marker_image_list']['hostel'] = 'Hostel';
$app_list_strings['marker_image_list']['hotel'] = 'Hotel';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Hotel s 1 Hvězdou';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Hotel s 2 Hvězdami';
$app_list_strings['marker_image_list']['hotel_3_stars'] = '3 hvězdičkový hotel';
$app_list_strings['marker_image_list']['hotel_4_stars'] = '4 hvězdičkový hotel';
$app_list_strings['marker_image_list']['hotel_5_stars'] = '5 hvězdičkový hotel';
$app_list_strings['marker_image_list']['info'] = 'Informace';
$app_list_strings['marker_image_list']['justice'] = 'Spravedlnost';
$app_list_strings['marker_image_list']['lake'] = 'Jezero';
$app_list_strings['marker_image_list']['laundromat'] = 'Prádelna';
$app_list_strings['marker_image_list']['left'] = 'Vlevo';
$app_list_strings['marker_image_list']['left_then_down'] = 'Vlevo Poté Dolů';
$app_list_strings['marker_image_list']['left_then_up'] = 'Vlevo Poté Nahoru';
$app_list_strings['marker_image_list']['library'] = 'Library';
$app_list_strings['marker_image_list']['lighthouse'] = 'Maják';
$app_list_strings['marker_image_list']['liquor'] = 'Alkohol';
$app_list_strings['marker_image_list']['lock'] = 'Zámek';
$app_list_strings['marker_image_list']['main_road'] = 'Hlavní Silnice';
$app_list_strings['marker_image_list']['massage'] = 'Masáž';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Telefonní věž';
$app_list_strings['marker_image_list']['modern_tower'] = 'Moderní Věž';
$app_list_strings['marker_image_list']['monastery'] = 'Klášter';
$app_list_strings['marker_image_list']['monday'] = 'Pondělí';
$app_list_strings['marker_image_list']['monument'] = 'Památka';
$app_list_strings['marker_image_list']['mosque'] = 'Mešita';
$app_list_strings['marker_image_list']['motorcycle'] = 'Motocykl';
$app_list_strings['marker_image_list']['museum'] = 'Muzeum';
$app_list_strings['marker_image_list']['music_live'] = 'Živá Muzika';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Zvedák Olejového Čerpadla';
$app_list_strings['marker_image_list']['pagoda'] = 'Pagoda';
$app_list_strings['marker_image_list']['palace'] = 'Palác';
$app_list_strings['marker_image_list']['panoramic'] = 'Panoramický';
$app_list_strings['marker_image_list']['park'] = 'Park';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Zaparkuj a jeď';
$app_list_strings['marker_image_list']['parking'] = 'Parkoviště';
$app_list_strings['marker_image_list']['photo'] = 'Fotka';
$app_list_strings['marker_image_list']['picnic'] = 'Piknik';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Místa Nenavštívená';
$app_list_strings['marker_image_list']['places_visited'] = 'Místa Navštívená';
$app_list_strings['marker_image_list']['playground'] = 'Hřiště';
$app_list_strings['marker_image_list']['police'] = 'Policie';
$app_list_strings['marker_image_list']['port'] = 'Port';
$app_list_strings['marker_image_list']['postal'] = 'Poštovní';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Stožár';
$app_list_strings['marker_image_list']['power_plant'] = 'Elektrárna';
$app_list_strings['marker_image_list']['power_substation'] = 'Elektrická substanice';
$app_list_strings['marker_image_list']['public_art'] = 'Veřejné Umění';
$app_list_strings['marker_image_list']['rain'] = 'Déšť';
$app_list_strings['marker_image_list']['real_estate'] = 'Realitní kancelář';
$app_list_strings['marker_image_list']['regroup'] = 'Přeskupit';
$app_list_strings['marker_image_list']['resort'] = 'Letovisko';
$app_list_strings['marker_image_list']['restaurant'] = 'Restaurace';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Africká restaurace';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Barcecue restarace';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Bufet';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Čínská restaurace';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Rybí restaurace';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Restaurace Fish and Chips';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Gurmánská restaurace';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Řecká restaurace';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Indiánská restaurace';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Italská restaurace';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Japonská restaurace';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Kebab';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Korejská restaurace';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Středozemní restaurace';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Mexická restaurace';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Romantická restaurace';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Thaijská restaurace';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Turecká restaurace';
$app_list_strings['marker_image_list']['right'] = 'Vpravo';
$app_list_strings['marker_image_list']['right_then_down'] = 'Vpravo Poté Dolů';
$app_list_strings['marker_image_list']['right_then_up'] = 'Vpravo Poté Nahoru';
$app_list_strings['marker_image_list']['saturday'] = 'Sobota';
$app_list_strings['marker_image_list']['school'] = 'Škola';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Obchodní Centrum';
$app_list_strings['marker_image_list']['shore'] = 'Břeh';
$app_list_strings['marker_image_list']['sight'] = 'Pohled';
$app_list_strings['marker_image_list']['small_city'] = 'Malé Město';
$app_list_strings['marker_image_list']['snow'] = 'Sníh';
$app_list_strings['marker_image_list']['spaceport'] = 'Kosmodrom';
$app_list_strings['marker_image_list']['speed_100'] = 'Rychlost 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Rychlost 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Rychlost 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Rychlost 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Rychlost 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Rychlost 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Rychlost 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Rychlost 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Rychlost 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Rychlost 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Rychlost 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Rychlost 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Zpomalovací Pás';
$app_list_strings['marker_image_list']['stadium'] = 'Stadión';
$app_list_strings['marker_image_list']['statue'] = 'Socha';
$app_list_strings['marker_image_list']['steam_train'] = 'Parní Vlak';
$app_list_strings['marker_image_list']['stop'] = 'Zastavit';
$app_list_strings['marker_image_list']['stoplight'] = 'Semafor';
$app_list_strings['marker_image_list']['subway'] = 'Metro';
$app_list_strings['marker_image_list']['sun'] = 'Ne';
$app_list_strings['marker_image_list']['sunday'] = 'Neděle';
$app_list_strings['marker_image_list']['supermarket'] = 'Supermarket';
$app_list_strings['marker_image_list']['synagogue'] = 'Synagóga';
$app_list_strings['marker_image_list']['tapas'] = 'Tapas';
$app_list_strings['marker_image_list']['taxi'] = 'Taxi';
$app_list_strings['marker_image_list']['taxiway'] = 'Pojezdová dráha';
$app_list_strings['marker_image_list']['teahouse'] = 'Čajovna';
$app_list_strings['marker_image_list']['telephone'] = 'Telefon';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Hinduistický chrám';
$app_list_strings['marker_image_list']['terrace'] = 'Terasa';
$app_list_strings['marker_image_list']['text'] = 'Text';
$app_list_strings['marker_image_list']['theater'] = 'Divadlo';
$app_list_strings['marker_image_list']['theme_park'] = 'Motiv Park';
$app_list_strings['marker_image_list']['thursday'] = 'Čtvrtek';
$app_list_strings['marker_image_list']['toilets'] = 'Toalety';
$app_list_strings['marker_image_list']['toll_station'] = 'Mýtná brána';
$app_list_strings['marker_image_list']['tower'] = 'Věž';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Dopravní Vymáhací Kamera';
$app_list_strings['marker_image_list']['train'] = 'Vlak';
$app_list_strings['marker_image_list']['tram'] = 'Tramvaj';
$app_list_strings['marker_image_list']['truck'] = 'Nákladní auto';
$app_list_strings['marker_image_list']['tuesday'] = 'Úterý';
$app_list_strings['marker_image_list']['tunnel'] = 'Tunel';
$app_list_strings['marker_image_list']['turn_left'] = 'Odbočit Vlevo';
$app_list_strings['marker_image_list']['turn_right'] = 'Odbočit Vpravo';
$app_list_strings['marker_image_list']['university'] = 'Univerzitní';
$app_list_strings['marker_image_list']['up'] = 'Nahoru';
$app_list_strings['marker_image_list']['up_left'] = 'Nahoře Vlevo';
$app_list_strings['marker_image_list']['up_right'] = 'Nahoře Vpravo';
$app_list_strings['marker_image_list']['up_then_left'] = 'Nahoru Poté Vlevo';
$app_list_strings['marker_image_list']['up_then_right'] = 'Nahoru Poté Vpravo';
$app_list_strings['marker_image_list']['vespa'] = 'Vespa';
$app_list_strings['marker_image_list']['video'] = 'Video';
$app_list_strings['marker_image_list']['villa'] = 'Vila';
$app_list_strings['marker_image_list']['water'] = 'Voda';
$app_list_strings['marker_image_list']['waterfall'] = 'Vodopád';
$app_list_strings['marker_image_list']['watermill'] = 'Vodní Mlýn';
$app_list_strings['marker_image_list']['waterpark'] = 'Vodní park';
$app_list_strings['marker_image_list']['watertower'] = 'Vodárenský věž';
$app_list_strings['marker_image_list']['wednesday'] = 'Středa';
$app_list_strings['marker_image_list']['wifi'] = 'WiFi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Větrná Turbína';
$app_list_strings['marker_image_list']['windmill'] = 'Větrný mlýn';
$app_list_strings['marker_image_list']['winery'] = 'Vinné sklepy';
$app_list_strings['marker_image_list']['work_office'] = 'Pracovní Kancelář';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Světové dědictví UNESCO';
$app_list_strings['marker_image_list']['zoo'] = 'Zoo';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Mimo kancelář';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'Na schůzce';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Přeplánovat';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Prosím zadejte informace o přeplánování';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Datum:';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Důvod:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Prosím vyberte platné datum';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Prosím vyberte důvod';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Přeplánovat';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Historie pokusů o hovor';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Pokusy o Hovor';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Správa zabezpečení';
$app_strings['LBL_SECURITYGROUP'] = 'Bezpečnostní Skupina';
$app_strings['LBL_ROLE'] = 'Role';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Odchozí e-mailové účty';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'External OAuth Connection';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'External OAuth Provider';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Podrobnosti sociální stránky';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Filtr';

$app_strings['LBL_COLLECTION_TYPE'] = 'Typ';

$app_strings['LBL_ADD_TAB'] = 'Přidat záložku';
$app_strings['LBL_EDIT_TAB'] = 'Upravit záložky';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SUITECRM - Přehled';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Zadejte jméno Dashboardu:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Počet sloupců:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Opravdu chcete smazat';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'hlavní panel?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Přidat stránku do Dashboardu';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Odebrat aktuální stranu nástěnky';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Přejmenovat stránku Dashboardu';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'AKCE';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Úkoly',
    'Meetings' => 'Schůzky',
    'Calls' => 'Hovory',
    'Notes' => 'Poznámky',
    'Emails' => 'Pošta'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Editor části šablony';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "Klikli jste mimo pole, které jste editovali, bez uložení. Klikněte na tlačítko OK, pokud chcete odstranit změnu, nebo ZRUŠIT, pokud chcete pokračovat v úpravách";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "Při načítání pole došlo k chybě. Vaše přihlášení možná vypršelo. Přihlaste se, prosím, znova";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Business Hours';
$app_list_strings['business_hours_list']['0'] = '00:00';
$app_list_strings['business_hours_list']['1'] = '01:00';
$app_list_strings['business_hours_list']['2'] = '02:00';
$app_list_strings['business_hours_list']['3'] = '03:00';
$app_list_strings['business_hours_list']['4'] = '04:00';
$app_list_strings['business_hours_list']['5'] = '05:00';
$app_list_strings['business_hours_list']['6'] = '06:00';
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
$app_list_strings['day_list']['Monday'] = 'Pondělí';
$app_list_strings['day_list']['Tuesday'] = 'Úterý';
$app_list_strings['day_list']['Wednesday'] = 'Středa';
$app_list_strings['day_list']['Thursday'] = 'Čtvrtek';
$app_list_strings['day_list']['Friday'] = 'Pátek';
$app_list_strings['day_list']['Saturday'] = 'Sobota';
$app_list_strings['day_list']['Sunday'] = 'Neděle';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Letter';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Legal';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'na výšku';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'na šířku';


$app_list_strings['moduleList']['SurveyResponses'] = 'Odpovědi na dotazník';
$app_list_strings['moduleList']['Surveys'] = 'Dotazníky';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Odpovědi na otázku dotazníku';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Otázky dotazníku';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Volby otázky dotazníku';
$app_list_strings['survey_status_list']['Draft'] = 'Koncept';
$app_list_strings['survey_status_list']['Public'] = 'Veřejné';
$app_list_strings['survey_status_list']['Closed'] = 'Uzavřeno';
$app_list_strings['surveys_question_type']['Text'] = 'Text';
$app_list_strings['surveys_question_type']['Textbox'] = 'Textové pole';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Zaškrtávací políčko';
$app_list_strings['surveys_question_type']['Radio'] = 'Rádio';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Rozbalovací nabídka';
$app_list_strings['surveys_question_type']['Multiselect'] = 'Vícenásobný výběr';
$app_list_strings['surveys_question_type']['Matrix'] = 'Matice';
$app_list_strings['surveys_question_type']['DateTime'] = 'Datum a čas';
$app_list_strings['surveys_question_type']['Date'] = 'Datum';
$app_list_strings['surveys_question_type']['Scale'] = 'Měřítko';
$app_list_strings['surveys_question_type']['Rating'] = 'Hodnocení';
$app_list_strings['surveys_matrix_options'][0] = 'Spokojený';
$app_list_strings['surveys_matrix_options'][1] = 'Ani spokojen, ani nespokojen';
$app_list_strings['surveys_matrix_options'][2] = 'Nespokojen';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Čekající potvrzení Opt In, potvrzení Opt In neodesláno';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Odeslání potvrzovacího e-mailu Opt In selhalo';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Čekající potvrzení Opt In, potvrzení Opt In odesláno';
$app_strings['LBL_OPT_IN'] = 'Opted In';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Potvrzené Opt In';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Opted Out';
$app_strings['LBL_OPT_IN_INVALID'] = 'Neplatné';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Vypnuto',
    'opt-in' => 'Opt In',
    'confirmed-opt-in' => 'Potvrzené Opt In'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Opt In není',
    'opt-in' => 'Opt In',
    'confirmed-opt-in' => 'Potvrzené Opt In'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'Email s potvrzením Opt In byl přidán do e-mailové fronty pro %s e-mailových adres. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Nelze odeslat e-mail na %s e-mailových adres, protože nejsou přihlášeni k odběru. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s e-mailová adresa nemá platné ID. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Dvojúrovňové ověřování selhalo';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'Kód dvoufaktorového ověření byl odeslán.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Odeslání kódu dvoufaktorového ověření selhalo.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Děkujeme vám za váš zájem.';

$app_strings['ERR_IP_CHANGE'] = 'Vaše relace byla ukončena vzhledem k významné změně ve vaší IP adrese';
$app_strings['ERR_RETURN'] = 'Zpět Domů';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Udělení hesla',
    'client_credentials' => 'Pověření klienta',
    'implicit' => 'Implicitní',
    'authorization_code' => 'Autorizační kód'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => 'minuty',
    'hour' => 'hodiny',
    'day' => 'days',
    'week' => 'týdny',
    'month' => 'měsíce',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Hledat (nový)',
    'UnifiedSearch' => 'Globální jednotné vyhledávání (starší)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Personal',
    'shared' => 'Sdíleno',
    'group' => 'Skupina',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'Připojeno',
    'failed' => 'Selhalo',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'V procesu',
    'success' => 'Success',
    'warning' => 'Upozornění',
    'error' => 'Chyba:',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'All meetings synced.',
    'up_to_date' => 'No new meetings to sync.',
    'meetings_failed' => 'Some meetings failed to sync. Check logs.',
    'sync_partial' => 'Some meetings synced. More pending due to limits.',
    'sync_failed' => 'No meetings synced. Check logs.',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'Chyba JSON API';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'Došlo k chybě API JSON.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'Verze Api: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Ujistěte se, že jste vyplnili požadovaná pole';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'API JSON očekává, že tělo požadavku bude v JSON';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Nelze ověřit požadavek na vytížení API JSON';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Nelze ověřit odpověď na vytížení API JSON';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'API JSON nemůže najít zdroj';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'API JSON očekává, že záhlaví "Accept" bude application/vnd.api+json';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'API JSON očekává, že hodnota záhlaví "Content-Type" bude application/vnd.api+json';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'Oznámení na plochu jsou nyní pro tento webový prohlížeč zapnuta.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'Oznámení na plochu jsou pro tento webový prohlížeč zakázána. Použijte předvolby prohlížeče pro opětovné zapnutí.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'Tento prohlížeč nepodporuje upozornění na plochu.';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'Došlo k chybě: ';
$app_strings['LBL_CLICK_HERE'] = 'Klikněte zde';
$app_strings['LBL_TO_CONTINUE'] = ' pro pokračování.';
$app_strings['LBL_OPT_OUT'] = 'Odhlásit se';
$app_strings['LBL_INVALID_EMAIL'] = 'Neplatné';
$app_strings['LBL_PRIMARY'] = 'Primární';
$app_strings['LBL_EMAIL_ADDRESS'] = 'Emailová adresa';

$app_strings['IMAP_HANDLER_ERROR'] = 'CHYBA: {error}; klíč byl: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: nastavení testu změněno na "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Neplatný požadavek, použij hodnotu "{var}".';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Došlo k neznámě chybě, klíč "{key}" nebyl uložen.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Testovací nastavení neexistuje.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Klíč nenalezen.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Chyba při ukládání klíče.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Neznámá chyba';
$app_strings['LBL_SEARCH_TITLE']                   = 'Search';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Vstupní vyhledávací kritéria';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Search';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Search';
$app_strings['LBL_SEARCH_QUERY']                   = 'Vyhledávací dotaz: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Results per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Engine: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Celkem výsledů: ';
$app_strings['LBL_SEARCH_PREV'] = 'Previous';
$app_strings['LBL_SEARCH_NEXT'] = 'Další';
$app_strings['LBL_SEARCH_PAGE'] = 'Strana ';
$app_strings['LBL_SEARCH_OF'] = ' z ';
$app_strings['LBL_INSIGHTS'] = 'Přehledy';
$app_strings['LBL_CHARTS'] = 'Grafy';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Graf nebyl nalezen';
$app_strings['LBL_NO_DATA'] = 'Žádná data';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Při načítání metadat došlo k chybě';
$app_strings['LBL_TOTAL'] = 'Celkem';
$app_strings['LBL_ACTIONS'] = 'Actions';
$app_strings['LBL_SELECT_SUBPANEL_BANNER'] = 'Vyberte, které subpanely mají být zobrazeny';
$app_strings['LBL_SELECT_ITEM'] = 'Vyberte položku';
$app_strings['LBL_ITEMS_SELECTED'] = 'items selected';
$app_strings['LBL_WIDGET_NOT_FOUND'] = 'Widget nebyl nalezen';
$app_strings['LBL_BAD_CONFIG'] = 'Nesprávná konfigurace';
$app_strings['LBL_CONFIG_BAD_CONTEXT'] = 'Nesprávná konfigurace: kontext není správně nakonfigurován';
$app_strings['LBL_CONFIG_NO_CONFIG'] = 'Nesprávná konfigurace: chybí konfigurace';
$app_strings['LBL_CONFIG_NO_STATISTICS_KEY'] = 'Nesprávná konfigurace: chybí statistický klíč';
$app_strings['LBL_STATISTIC_ERROR'] = 'Chyba při načítání statistiky';
$app_strings['LBL_STATISTIC_ERROR_DESC'] = 'Chyba při načítání statistiky';
$app_strings['LBL_STATISTIC_ERROR_DESC_TOOLTIP'] = 'Chyba při načítání statistik. Obraťte se na správce';
$app_strings['LBL_AVERAGE_CLOSED_WON_PER_YEAR'] = 'Průměrný počet vyhraných Příležitostí za rok';
$app_strings['LBL_OPPORTUNITIES_TOTAL'] = 'Celková hodnota Příležitostí';
$app_strings['LBL_CASE_TOTAL_DAYS_OPEN'] = 'Celkový počet dnů otevření';
$app_strings['LBL_DAYS_OPEN'] = 'Dnů otevřeno';
$app_strings['LBL_DAYS_IN_SALE_STAGE'] = 'DAY(S) THIS OPPORTUNITY HAS BEEN AT THIS SALES STAGE';
$app_strings['LBL_STAT_DAYS'] = 'Dnů(í)';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'Uzavřené za rok';
$app_strings['LBL_WAS_OPEN'] = 'Tento případ byl otevřen';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'Tento případ byl otevřen';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'Počet případů na účet';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'Total Cases For This Account';
$app_strings['LBL_NONE_OUTSTANDING'] = 'Žádný';
$app_strings['LBL_VALIDATION_ERROR_REQUIRED'] = 'Chybí povinné pole: {{fields.field.label}}';
$app_strings['LBL_VALIDATION_ERROR_ATTACHMENT'] = 'File attachment(s) not valid.';
$app_strings['LBL_VALIDATION_ERROR_CURRENCY_FORMAT'] = "Neplatný formát měny. Očekáváno: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_INT_FORMAT'] = "Neplatný int formát. Očekáváno: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_FLOAT_FORMAT'] = "Neplatný float formát. Očekáváno: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATE_FORMAT'] = "Neplatný formát času. Očekáváno: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATETIME_FORMAT'] = "Neplatný formát času. Očekáváno: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_UNSUBSCRIBE_LINK'] = "Non-Transactional Emails must contain an unsubscribe link. Please add an opt out tracker, '{{ unsubscribe_link }}' or select the icon: ";
$app_strings['LBL_VALIDATION_ERROR_REMOVE_UNSUBSCRIBE_LINK'] = "Transactional Emails must NOT contain an unsubscribe link. Please remove '{{ unsubscribe_link }}'";
$app_strings['LBL_VALIDATION_ERROR_EMAIL_FORMAT'] = "Neplatný formát e-mailu. Očekáváno: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_PHONE_FORMAT'] = "Neplatný formát telefonu.";
$app_strings['LBL_VALIDATION_ERROR_MIN'] = "Neplatná hodnota. Hodnota musí být větší nebo rovna '{{context.min}}'";
$app_strings['LBL_VALIDATION_ERROR_VERSIONING'] = "Invalid format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_MAX'] = "Neplatná hodnota. Hodnota musí být menší nebo rovna '{{context.max}}'";
$app_strings['LBL_MULTIPLE_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Only one Valid Email Address should be marked as primary";
$app_strings['LBL_DUPLICATE_EMAIL_VALIDATION_ERROR'] = "Duplicitní e-mailové adresy nejsou povoleny";
$app_strings['LBL_NO_PRIMARY_EMAIL_VALIDATION_ERROR'] = "One Valid Email Address should be marked as primary";
$app_strings['LBL_NO_EM_ID'] = 'Unable to get Email Marketing ID';
$app_strings['LBL_VALIDATION_ERRORS'] = 'Došlo k chybám při ověření, nelze provést akci.';
$app_strings['LBL_LOADING_IN_PROGRESS'] = 'The calculation is currently in progress, please wait a few moments before trying again.';
$app_strings['LBL_SELECT_EMAIL_FOR_TEST'] = 'Please Select Targets/ Users or Enter an Email';
$app_strings['LBL_TYPE_TO_SEARCH'] = 'Zadejte hledaný text...';
$app_strings['LBL_SEARCHING'] = 'hledání...';
$app_strings['LBL_NOT_FOUND'] = 'Nenalezeno.';
$app_strings['LBL_SEARCH_ERROR'] = 'Chyba vyhledávání.';
$app_strings['LBL_FOUND'] = 'Nalezeno';
$app_strings['LBL_GET_RECORD_LIST_ERROR'] = 'Při načítání záznamů došlo k chybě';
$app_strings['LBL_NUMBER_OF_RECORDS'] = 'Počet záznamů';
$app_strings['LBL_FORWARD_SLASH'] = '/';
$app_strings['LBL_CASES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_INVOICES_INSIGHT'] = ' {{fields.invoices.value}} ( {{fields.default.value}} )';
$app_strings['LBL_CONTRACT_RENEWAL_TOOLTIP'] = 'Datum příští obnovy smlouvy';
$app_strings['LBL_INVOICES_OVERDUE_TOOLTIP'] = 'Celkový počet faktur po splatnosti';
$app_strings['LBL_ACTIVITIES_NEXT_DATE_TOOLTIP'] = 'Datum další interakce';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED_TOOLTIP'] = 'Datum poslední Kampaně přijato';
$app_strings['LBL_OPEN_CASES_COUNT_TOOLTIP'] = 'Celkový počet otevřených případů';
$app_strings['LBL_EVENTS_LAST_DATE_TOOLTIP'] = 'Datum poslední události';
$app_strings['LBL_HISTORY_LAST_DATE_TOOLTIP'] = 'Datum poslední interakce';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM_TOOLTIP'] = 'Celkový souhrn příležitostí';
$app_strings['LBL_QUOTES_EXPIRY_TOOLTIP'] = 'Datum vypršení další cenové nabídky';
$app_strings['LBL_DEFAULT_TOTAL_TOOLTIP'] = 'Celkový počet záznamů';
$app_strings['LBL_CONTRACT_RENEWAL'] = 'Datum obnovení';
$app_strings['LBL_INVOICES_OVERDUE'] = 'Celkem po splatnosti';
$app_strings['LBL_ACTIVITIES_NEXT_DATE'] = 'Next Activity Date';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED'] = 'Last Participated';
$app_strings['LBL_OPEN_CASES_COUNT'] = 'Otevřené případy';
$app_strings['LBL_EVENTS_LAST_DATE'] = 'Účastnil se poslední akce';
$app_strings['LBL_HISTORY_LAST_DATE'] = 'Poslední Touchpoint';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM'] = 'Celková hodnota';
$app_strings['LBL_QUOTES_EXPIRY'] = 'Next Expiration Date';
$app_strings['LBL_DEFAULT_TOTAL'] = 'Celkem';
$app_strings['AOS_Contracts'] = 'Smlouvy';
$app_strings['AOS_Quotes'] = 'Nabídky';
$app_strings['AOS_Invoices'] = 'Faktury';
$app_strings['LBL_PHOTO'] = 'Fotka';
$app_strings['LBL_CASE_UPDATES'] = 'Case Updates';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Aktualizace případu odeslána';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Přidat';
$app_strings['LBL_CLEAR_FILTER'] = 'Smazat filtr';
$app_strings['LBL_QUICK_FILTERS'] = 'Quick Filters';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'Filtr byl úspěšně uložen';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'Id filtru není definováno';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Chcete s touto akcí pokračovat?';
$app_strings['LBL_SHOW_MORE'] = 'Ukázat více';
$app_strings['LBL_SHOW_LESS'] = 'Ukázat méně';
$app_strings['LBL_LOAD_MORE'] = 'Load More';
$app_strings['LBL_EMPTY'] = '-- Empty --';
$app_strings['LBL_OPERATOR'] = 'Operator';
$app_strings['LBL_START'] = 'Začátek';
$app_strings['LBL_END'] = 'End';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Chybná konfigurace';


$app_strings['LBL_ACTION_SUCCESS'] = 'Akce byla úspěšná';

$app_strings['LBL_YES'] = 'Ano';
$app_strings['LBL_NO'] = 'Ne';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Vzestupně';
$app_list_strings['sort_order']['desc'] = 'Sestupně';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_LINK_UNLINK'] = 'Link / Unlink';
$app_strings['LBL_SAVE'] = 'Uložit';
$app_strings['LBL_UNLINK_RECORD'] = 'Odpojit záznam';
$app_strings['LBL_DELETE_RECORD'] = 'Delete Record';
$app_strings['LBL_EDIT_RECORD'] = 'Upravit záznam';
$app_strings['LBL_UNLINK_RELATIONSHIP_CONFIRM'] = 'Opravdu chcete odpojit tento záznam? Pouze vztah bude odpojen. Záznam nebude smazán.';
$app_strings['LBL_UNLINK_RELATIONSHIP_SUCCESS'] = 'Záznam byl úspěšně odpojen.';
$app_strings['LBL_UNLINK_RELATIONSHIP_FAILED'] = 'Při propojení této provazby došlo k chybě.';
$app_strings['LBL_ALL_RECORDS_UNLINKED'] = 'All records unlinked successfully';
$app_strings['LBL_SOME_RECORDS_UNLINKED_FAILED'] = 'There was an issue unlinking some records. See the logs for more.';
$app_strings['LBL_LINK_RELATIONSHIP_SUCCESS'] = 'Provazba byla úspěšně propojena.';
$app_strings['LBL_LINK_RELATIONSHIP_FAILED'] = 'Při propojení této provazby došlo k chybě.';
$app_strings['LBL_MODULE_NOT_FOUND'] = 'Modul nebyl nalezen.';
$app_strings['LBL_RECORD_NOT_FOUND'] = 'Záznam nelze načíst';
$app_strings['LBL_FILE_NOT_FOUND'] = 'Unable to load file';
$app_strings['LBL_RELATIONSHIP_LOAD_ERROR'] = 'Provazbu nelze načíst';
$app_strings['LBL_NOT_LINKED'] = 'Nelze odpojit. Záznamy nejsou propojeny';
$app_strings['LBL_ACCESS_DENIED'] = 'Přístup zamítnut';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_SUCCESS'] = 'Záznamy úspěšně přidány do cílového seznamu.';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_FAILED'] = 'Při přidávání záznamů do cílového seznamu došlo k chybě.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_SUCCESS'] = 'Kontakty byly úspěšně přidány do seznamu cílů.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_FAILED'] = 'Při přidávání kontaktů do cílového seznamu došlo k chybě.';
$app_strings['LBL_CHANGED_TO_TEXT'] = 'změněno na';
$app_strings['LBL_RECORD_CHANGED'] = 'Záznam aktualizován';
$app_strings['LBL_CREATE'] = "Přidat";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'Použít rozšířené vyhledávání';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'Použít základní vyhledávání';
$app_strings['LBL_NO_MODULE_SELECTED'] = 'Nebyl vybrán žádný modul';
$app_strings['LBL_CLOSE_MENU'] = 'Zavřít menu';
$app_strings['LOGIN_INCORRECT'] = 'Přihlašovací údaje jsou nesprávné, zkuste to prosím znovu.';
$app_strings['LOGIN_TOO_MANY_FAILED'] = 'Příliš mnoho neúspěšných pokusů o přihlášení. Zkuste to prosím později.';

// PDF Engines
$app_strings['LBL_LEGACY_MPDF_ENGINE'] = 'Legacy MPDF Engine';
$app_strings['LBL_TCPDF_ENGINE'] = 'TCPDF Engine';


$app_strings['ERR_INVALID_FILE_NAME'] = 'Neplatný název souboru:';
$app_strings['LBL_LOGGER_VALID_FILENAME_CHARACTERS'] = 'Toto může být pouze alfanumerické znaky plus \'.\' , \'-\' a \'_\'';
$app_strings['LBL_LOGGER_INVALID_FILENAME'] = 'Neplatný název importního souboru';

$app_strings['LBL_PASSWORD_SET_NEW_VALUE_TO_RESET'] = 'Password set. Enter value to set new password.';
$app_strings['LBL_VALUE_SET_PLACEHOLDER'] = 'Value set. Enter new value to override current one.';

$app_strings['ERR_IMAP_OAUTH_CONNECTION_ERROR'] = 'Not able to connect using OAuth login with Inbound Email server. For connection: ';
$app_strings['WARN_OAUTH_TOKEN_SESSION_EXPIRED'] = 'Your IMAP OAuth session has expired, please login again in the connection: ';

$app_strings['ERR_OAUTH_CONNECTION_ERROR'] = 'Not able to connect using OAuth login. For connection: ';

$app_strings['LBL_KEY'] = 'Klíč';
$app_strings['LBL_VALUE'] = 'Value';
$app_strings['LBL_OPTIONAL'] = 'Optional';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Optional. Set to use a specific connection string';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Outbound Account';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Inbound Account';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'System Account';
$app_strings['LBL_FROM_SYSTEM'] = 'Send From System';
$app_strings['LBL_SIGNATURE'] = 'Podpis';
$app_strings['LBL_NEW_NOTIFICATION'] = "You have {{context.unread}} new notifications";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Dokončeno';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Completed With Failures';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Selhalo';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Due: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Notified: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Quick Actions';
$app_strings['LBL_RELATIONSHIPS'] = 'Relationships';
$app_strings['LBL_SHOW_CC'] = 'Show Cc';
$app_strings['LBL_SHOW_BCC'] = 'Show Bcc';
$app_strings['LBL_CC'] = 'Kopie';
$app_strings['LBL_BCC'] = 'Skrytá kopie';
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
$app_strings['LBL_MEDIUM'] = 'Střední';
$app_strings['LBL_NORMAL'] = 'Normal';
$app_strings['LBL_LARGE'] = 'Large';
$app_strings['LBL_HUGE'] = 'Huge';
$app_strings['LBL_DEFAULT'] = 'Výchozí';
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
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'Vložte proměnou';
$app_strings['LBL_UNDERLINE'] = 'Underline';
$app_strings['LBL_STRIKETHROUGH'] = 'Strikethrough';
$app_strings['LBL_FONT_FACE'] = 'Font Face';
$app_strings['LBL_TEXT_SIZE'] = 'Text Size';
$app_strings['LBL_TEXT_COLOR'] = 'Text Color';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'Text Highlight';
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_UNORDERED_LIST'] = 'Unordered List';
$app_strings['LBL_ORDERED_LIST'] = 'Ordered List';
$app_strings['LBL_QUOTE'] = 'Nabídka';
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
$app_strings['LBL_SUN'] = 'Neděle';
$app_strings['LBL_MON'] = 'Pondělí';
$app_strings['LBL_TUE'] = 'Úterý';
$app_strings['LBL_WED'] = 'Středa';
$app_strings['LBL_THU'] = 'Čtvrtek';
$app_strings['LBL_FRI'] = 'Pátek';
$app_strings['LBL_SAT'] = 'Sobota';
$app_strings['LBL_ALL'] = 'Every Day';
$app_strings['LBL_EVERY'] = 'Každý';
$app_strings['LBL_ON_THE'] = 'Na';
$app_strings['LBL_RANGE'] = 'do';
$app_strings['LBL_FROM'] = 'Odesílatel';
$app_strings['LBL_AND'] = 'a';
$app_strings['LBL_MINS'] = 'Min';
$app_strings['LBL_MINUTES'] = 'minuty';
$app_strings['LBL_HOUR'] = 'hodin';
$app_strings['LBL_HOUR_SING'] = 'hodina';
$app_strings['LBL_OFTEN'] = 'Tak často jak je možné.';
$app_strings['LBL_MIN_MARK'] = 'značka minuty';
$app_strings['LBL_INBOUND_EMAIL'] = 'Příchozí e-mail';

$app_strings['LBL_LEGEND'] = 'Legend';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'Email Marketing is not Un Scheduled cannot schedule';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'Incorrect record id';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'Test Entries Deleted.';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'Unable to retrieve Email Marketing ID';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'Error Deleting Test Entries. See logs for more info';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'Section key not defined';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'Does a Bounce Email exist?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'Is Outbound Email Connected?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'Nastavení';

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
$app_strings['LBL_INACTIVE'] = 'Neaktivní';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'Charts and Subpanels currently displaying data generated from Test Emails.';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'File storage type not set for field. Unable to upload file.';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'File storage type is not valid for field. Unable to upload file.';
$app_strings['LBL_UPLOAD'] = 'Nahrát';
$app_strings['LBL_UPLOAD_FAILED'] = 'Upload failed, please try again later';
$app_strings['LBL_UPLOADING'] = 'Uploading';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'Upload from files';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Přiložit dokumenty';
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

$app_strings['LBL_DRAFTS'] = 'Koncepty';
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

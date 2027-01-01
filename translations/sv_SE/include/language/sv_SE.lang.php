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
    'language_pack_name' => 'Svenska (Sweden) - sv_SE',
    'moduleList' => array(
        'Home' => 'Hem',
        'ResourceCalendar' => 'Resurskalendern',
        'Contacts' => 'Kontakter',
        'Accounts' => 'Företag',
        'Alerts' => 'Varningar',
        'Opportunities' => 'Affärer',
        'Cases' => 'Ärenden',
        'Notes' => 'Anteckningar:',
        'Calls' => 'Telefonsamtal',
        'TemplateSectionLine' => 'Sektionsmall linje',
        'Calls_Reschedule' => 'Planera om samtal',
        'Emails' => 'E-post',
        'EAPM' => 'EAPM',
        'Meetings' => 'Möten',
        'Tasks' => 'Uppgifter',
        'Calendar' => 'Kalender',
        'Leads' => 'Leads',
        'Currencies' => 'Valutor',
        'Activities' => 'Aktiviteter',
        'Bugs' => 'Buggar',
        'Feeds' => 'RSS',
        'iFrames' => 'Portal',
        'TimePeriods' => 'Tidsperioder',
        'ContractTypes' => 'Kontrakts Typer',
        'Schedulers' => 'Schemaläggare',
        'Project' => 'Projekt',
        'ProjectTask' => 'Projektuppgifter',
        'Campaigns' => 'Kampanjer',
        'CampaignLog' => 'Kampanjlogg',
        'Documents' => 'Dokument',
        'DocumentRevisions' => 'Dokumentrevisioner',
        'Connectors' => '"Connectors"',
        'Roles' => 'Roller',
        'Notifications' => 'Meddelanden',
        'Sync' => 'Synk',
        'CalendarAccount' => 'Kalenderkonton',
        'Users' => 'Användare',
        'Employees' => 'Anställda',
        'Administration' => 'Administration',
        'ACLRoles' => 'Roller',
        'InboundEmail' => 'Inkommande e-postkonton',
        'Releases' => 'Utgåvor',
        'Prospects' => 'Objekt',
        'Queues' => 'Köer',
        'EmailMarketing' => 'Marknadsföring via E-post',
        'EmailTemplates' => 'E-postmallar',
        'ProspectLists' => 'Objekt i lista',
        'SavedSearch' => 'Sparade sökningar',
        'UpgradeWizard' => 'Uppdateringsguide',
        'Trackers' => 'Spårningar',
        'TrackerSessions' => 'Spårningssessioner',
        'TrackerQueries' => 'Spårningsförfrågningar',
        'FAQ' => 'Vanliga frågor',
        'Newsletters' => 'Nyhetsbrev',
        'SugarFeed' => 'SuiteCRM Flöde',
        'SugarFavorites' => 'SuiteCRM Favoriter',

        'OAuthKeys' => 'OAuth Konsument Nycklar',
        'OAuthTokens' => 'OAuth Tokens',
        'OAuth2Clients' => 'OAuth-klienter',
        'OAuth2Tokens' => 'OAuth-token',
        'OAuth2AuthCodes' => 'OAuth-auktoriseringskoder',
    ),

    'moduleListSingular' => array(
        'Home' => 'Hem',
        'Dashboard' => 'Kontrollpanel',
        'Contacts' => 'Kontakt',
        'Accounts' => 'Företag',
        'Opportunities' => 'Affärer',
        'Cases' => 'Ärenden',
        'Notes' => 'Anteckning',
        'Calls' => 'Samtal',
        'Emails' => 'E-post',
        'EmailTemplates' => 'E-postmall',
        'Meetings' => 'Möten',
        'Tasks' => 'Uppgifter',
        'Calendar' => 'Kalender',
        'Leads' => 'Lead',
        'Activities' => 'Aktiviteter',
        'History' => 'Historik',
        'Bugs' => 'Bugghantering',
        'KBDocuments' => 'Kunskapsbas',
        'Feeds' => 'RSS',
        'iFrames' => 'Mina webbplatser',
        'TimePeriods' => 'Tidsperioder',
        'Project' => 'Projekt',
        'ProjectTask' => 'Projektuppgifter',
        'Prospects' => 'Objekt',
        'Campaigns' => 'Kampanj',
        'Documents' => 'Dokument',
        'Sync' => 'Synkronisering',
        'Users' => 'Användare',
        'SugarFavorites' => 'SuiteCRM-favoriter',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Ja',
        '2' => 'Nej',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Analytiker',
        'Competitor' => 'Konkurrent',
        'Customer' => 'Kund',
        'Integrator' => 'Integratör',
        'Investor' => 'Investerare',
        'Partner' => 'Partner',
        'Press' => 'Press',
        'Prospect' => 'Utsikt',
        'Reseller' => 'Återförsäljare',
        'Other' => 'Annat',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'Konfektion',
        'Banking' => 'Bank',
        'Biotechnology' => 'Bioteknik',
        'Chemicals' => 'Kemi',
        'Communications' => 'Kommunikation',
        'Construction' => 'Bygg',
        'Consulting' => 'Konsult',
        'Education' => 'Utbildning',
        'Electronics' => 'Elektronik',
        'Energy' => 'Energi',
        'Engineering' => 'Ingenjör',
        'Entertainment' => 'Underhållning',
        'Environmental' => 'Miljö',
        'Finance' => 'Finans',
        'Government' => 'Offentlig förvaltning',
        'Healthcare' => 'Hälsovård',
        'Hospitality' => 'Gästfrihet',
        'Insurance' => 'Försäkring',
        'Machinery' => 'Mekanik',
        'Manufacturing' => 'Tillverkning',
        'Media' => 'Media',
        'Not For Profit' => 'Ideell verksamhet',
        'Recreation' => 'Rekreation',
        'Retail' => 'Detaljist',
        'Shipping' => 'Frakt',
        'Technology' => 'Teknik',
        'Telecommunications' => 'Telekommunikation',
        'Transportation' => 'Transport',
        'Utilities' => 'Verktyg',
        'Other' => 'Annat',
    ),
    'lead_source_default_key' => 'Självgenererad',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Kallsamtal',
        'Existing Customer' => 'Befintlig kund',
        'Self Generated' => 'Självgenererad',
        'Employee' => 'Anställd',
        'Partner' => 'Partner',
        'Public Relations' => 'PR',
        'Direct Mail' => 'Direktreklam',
        'Conference' => 'Konferens',
        'Trade Show' => 'Mässa',
        'Web Site' => 'Hemsida',
        'Word of mouth' => 'Muntligen',
        'Email' => 'E-post',
        'Campaign' => 'Kampanj',
        'Other' => 'Övrigt',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Befintlig affär',
        'New Business' => 'Ny affär',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Intäkter',
        'Investment' => 'Investering',
        'Expected_Revenue' => 'Förväntad Intäkt',
        'Budget' => 'Budget',

    ),
    'subpanel_pagination_type' => [
        'pagination' => 'Sidindelning',
        'load-more' => 'Ladda mer'
    ],
    'listview_pagination_type' => [
        'pagination' => 'Sidindelning',
        'load-more' => 'Ladda mer'
    ],
    'record_modal_pagination_type' => [
        'pagination' => 'Sidindelning',
        'load-more' => 'Ladda mer'
    ],
    //Note:  do not translate opportunity_relationship_type_default_key
//       it is the key for the default opportunity_relationship_type_dom value
    'opportunity_relationship_type_default_key' => 'Primär beslutsfattare',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Primär beslutsfattare',
        'Business Decision Maker' => 'Affärsmässig beslutsfattare',
        'Business Evaluator' => 'Affärsmässig utvärderare',
        'Technical Decision Maker' => 'Teknisk beslutsfattare',
        'Technical Evaluator' => 'Teknisk utvärderare',
        'Executive Sponsor' => 'Ledningsfinansiär',
        'Influencer' => 'Person med inflytande',
        'Other' => 'Övrigt',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primär kontakt',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Primär kontakt',
        'Alternate Contact' => 'Alternativ kontakt',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => '15 dagar netto',
        'Net 30' => '30 dagar netto',
    ),
    'sales_stage_default_key' => 'Prospektering',
    'sales_stage_dom' => array(
        'Prospecting' => 'Prospektering',
        'Qualification' => 'Kvalifikation',
        'Needs Analysis' => 'Kräver analys',
        'Value Proposition' => 'Föreslå värde',
        'Id. Decision Makers' => 'Identifiera Beslutsfattare',
        'Perception Analysis' => 'Analysera genomslag',
        'Proposal/Price Quote' => 'Offert',
        'Negotiation/Review' => 'Förhandling',
        'Closed Won' => 'Avslutad tagen',
        'Closed Lost' => 'Avslutad tappad',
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
        'Call' => 'Samtal',
        'Meeting' => 'Möte',
        'Task' => 'Uppgift',
        'Email' => 'E-post',
        'Note' => 'Anteckning',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'Herr',
        'Ms.' => 'Fröken',
        'Mrs.' => 'Fru',
        'Miss' => 'Fröken',
        'Dr.' => 'Dr',
        'Prof.' => 'Professor',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Sökvägsbaserad URL (/ep/)',
        'query_string' => 'Frågesträng (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 minut före',
        300 => '5 minuter före',
        600 => '10 minuter före',
        900 => '15 minuter före',
        1800 => '30 minuter före',
        3600 => '1 timme före',
        7200 => '2 timmar innan',
        10800 => '3 timmar innan',
        18000 => '5 timmar innan',
        86400 => '1 dag innan',
    ),

    // snooze for alerts
    'snooze_alert_timer' => array(
        60 => 'Skjut upp i 1 minut',
        300 => 'Skjut upp i 5 minuter',
        600 => 'Skjut upp i 10 minuter',
        900 => 'Skjut upp i 15 minuter',
        1800 => 'Skjut upp i 30 minuter',
        3600 => 'Skjut upp i 1 timme',
        7200 => 'Skjut upp i 2 timmar',
        10800 => 'Skjut upp i 3 timmar',
        18000 => 'Skjut upp i 5 timmar',
        86400 => 'Skjut upp i 1 dag',
    ),

    'snooze_alert_timer_simple' => array(
        60 => '1 min',
        300 => '5 min',
        600 => '10 min',
        900 => '15 min',
        1800 => '30 min',
        3600 => '1 timme',
        7200 => '2 timmar',
        10800 => '3 timmar',
        18000 => '5 timmar',
        86400 => '1 dag',
    ),

    'task_priority_default' => 'Medel',
    'task_priority_dom' => array(
        'High' => 'Hög',
        'Medium' => 'Medel',
        'Low' => 'Låg',
    ),
    'task_status_default' => 'Inte påbörjad',
    'task_status_dom' => array(
        'Not Started' => 'Inte påbörjad',
        'In Progress' => 'Under Pågående',
        'Completed' => 'Avslutad',
        'Pending Input' => 'Inväntar information',
        'Deferred' => 'Uppskjuten',
    ),
    'meeting_status_default' => 'Planerad',
    'meeting_status_dom' => array(
        'Planned' => 'Planerad',
        'Held' => 'Genomfört',
        'Not Held' => 'Ej genomfört',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'WebEx',
    ),
    'meeting_type_dom' => array(
        'Other' => 'Övrigt',
        'Sugar' => 'SuiteCRM',
    ),
    'call_status_default' => 'Planerad',
    'call_status_dom' => array(
        'Planned' => 'Planerad',
        'Held' => 'Genomfört',
        'Not Held' => 'Ej genomfört',
    ),
    'call_direction_default' => 'Utgående',
    'call_direction_dom' => array(
        'Inbound' => 'Inkommande',
        'Outbound' => 'Utgående',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'Ny',
        'Assigned' => 'Tilldelad',
        'In Process' => 'I Kö?',
        'Converted' => 'Konverterad',
        'Recycled' => 'Återanvänd',
        'Dead' => 'Död',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'Hög',
        'P2' => 'Medel',
        'P3' => 'Låg',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Vanlig användare',
        'Administrator' => 'Administratör',
    ),
    'user_status_dom' => array(
        'Active' => 'Aktiv',
        'Inactive' => 'Inaktiv',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'E-postkod',
    ),
    'employee_status_dom' => array(
        'Active' => 'Aktiv',
        'Terminated' => 'Slutat',
        'Leave of Absence' => 'Tjänstledig',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'MSN',
        'Yahoo!' => 'Yahoo!',
        'AOL' => 'AOL',
    ),
    'project_task_priority_options' => array(
        'High' => 'Hög',
        'Medium' => 'Medel',
        'Low' => 'Låg',
    ),
    'project_task_priority_default' => 'Medel',

    'project_task_status_options' => array(
        'Not Started' => 'Inte påbörjad',
        'In Progress' => 'Pågår',
        'Completed' => 'Slutförd',
        'Pending Input' => 'Inväntar information',
        'Deferred' => 'Uppskjuten',
    ),
    'project_task_utilization_options' => array(
        '0' => 'ingen',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Utkast',
        'In Review' => 'För Granskning',
        'Underway' => 'Pågående',
        'On_Hold' => 'Avvaktar',
        'Completed' => 'Slutförd',
    ),
    'project_status_default' => 'Utkast',

    'project_duration_units_dom' => array(
        'Days' => 'Dagar',
        'Hours' => 'Timmar',
    ),

    'activity_status_type_dom' => array(
        '' => '--Ingen--',
        'active' => 'Aktiv',
        'inactive' => 'Inaktiv',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Konton',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Företag',
        'Opportunities' => 'Affär',
        'Cases' => 'Ärende',
        'Leads' => 'Kundämne',
        'Contacts' => 'Kontakt', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Fel',
        'Project' => 'Projekt',

        'Prospects' => 'Mål',
        'ProjectTask' => 'Projektuppgift',

        'Tasks' => 'Uppgift',

        'AOS_Contracts' => 'Kontrakt',
        'AOS_Invoices' => 'Faktura',
        'AOS_Quotes' => 'Offert',
        'AOS_Products' => 'Produkt',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Företag',
        'Contacts' => 'Kontakt',
        'Opportunities' => 'Affär',
        'Campaigns' => 'Kampanj',
        'Tasks' => 'Uppgift',
        'Emails' => 'E-post',

        'Bugs' => 'Fel',
        'Project' => 'Projekt',
        'ProjectTask' => 'Projektuppgift',
        'Prospects' => 'Mål',
        'Cases' => 'Ärende',
        'Leads' => 'Kundämne',

        'Meetings' => 'Möte',
        'Calls' => 'Samtal',

        'AOS_Contracts' => 'Kontrakt',
        'AOS_Invoices' => 'Faktura',
        'AOS_Quotes' => 'Offert',
        'AOS_Products' => 'Produkt',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Företag',
        'Contacts' => 'Kontakt',
        'Tasks' => 'Uppgift',
        'Opportunities' => 'Affär',

        'Bugs' => 'Fel',
        'Cases' => 'Ärende',
        'Leads' => 'Kundämne',

        'Project' => 'Projekt',
        'ProjectTask' => 'Projektuppgift',

        'Prospects' => 'Mål',

        'AOS_Contracts' => 'Kontrakt',
        'AOS_Invoices' => 'Faktura',
        'AOS_Quotes' => 'Offert',
        'AOS_Products' => 'Produkt',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Offerter',
        'AOS_Invoices' => 'Fakturor',
        'AOS_Contracts' => 'Kontrakt',
    ),
    'issue_priority_default_key' => 'Medel',
    'issue_priority_dom' => array(
        'Urgent' => 'Akut',
        'High' => 'Hög',
        'Medium' => 'Medel',
        'Low' => 'Låg',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Godkänd',
        'Duplicate' => 'Duplicera',
        'Closed' => 'Avslutad',
        'Out of Date' => 'Utgången',
        'Invalid' => 'Ogiltig',
    ),

    'issue_status_default_key' => 'Ny',
    'issue_status_dom' => array(
        'New' => 'Ny',
        'Assigned' => 'Tilldelad',
        'Closed' => 'Avslutad',
        'Pending' => 'Väntande',
        'Rejected' => 'Avvisad',
    ),

    'bug_priority_default_key' => 'Medel',
    'bug_priority_dom' => array(
        'Urgent' => 'Brådskande',
        'High' => 'Hög',
        'Medium' => 'Medel',
        'Low' => 'Låg',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Godkänd',
        'Duplicate' => 'Duplicera',
        'Fixed' => 'Åtgärdad',
        'Out of Date' => 'Utgången',
        'Invalid' => 'Ogiltig',
        'Later' => 'Senare',
    ),
    'bug_status_default_key' => 'Ny',
    'bug_status_dom' => array(
        'New' => 'Ny',
        'Assigned' => 'Tilldelad',
        'Closed' => 'Stängd',
        'Pending' => 'Väntande',
        'Rejected' => 'Avvisad',
    ),
    'bug_type_default_key' => 'Fel',
    'bug_type_dom' => array(
        'Defect' => 'Defekt',
        'Feature' => 'Funktion',
    ),
    'case_type_dom' => array(
        'Administration' => 'Administration',
        'Product' => 'Produkt',
        'User' => 'Användare',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Intern',
        'Forum' => 'Forum',
        'Web' => 'Webb',
        'InboundEmail' => 'E-post',
    ),

    'file_field_storage_type_dom' => [
        'private-documents' => 'Privata dokument',
        'public-documents' => 'Offentliga dokument',
        'archived-documents' => 'Arkiverade dokument',
    ],


    'image_field_storage_type_dom' => [
        'private-images' => 'Privata bilder',
        'public-images' => 'Offentliga bilder',
    ],

    'product_category_default_key' => '',
    'product_category_dom' => array(
        '' => '',
        'Accounts' => 'Företag',
        'Activities' => 'Aktiviteter',
        'Bugs' => 'Fel',
        'Calendar' => 'Kalender',
        'Calls' => 'Samtal',
        'Campaigns' => 'Kampanjer',
        'Cases' => 'Ärenden',
        'Contacts' => 'Kontakter',
        'Currencies' => 'Valutor',
        'Dashboard' => 'Instrumentpanel',
        'Documents' => 'Dokument',
        'Emails' => 'E-post',
        'Feeds' => 'Flöden',
        'Forecasts' => 'Prognoser',
        'Help' => 'Hjälp',
        'Home' => 'Hem',
        'Leads' => 'Kundämnen',
        'Meetings' => 'Möten',
        'Notes' => 'Anteckningar',
        'Opportunities' => 'Affärsmöjligheter',
        'Outlook Plugin' => 'Outlook insticksmodul',
        'Projects' => 'Projekt',
        'Quotes' => 'Offerter',
        'Releases' => 'Utgåvor',
        'RSS' => 'RSS',
        'Studio' => 'Studio',
        'Upgrade' => 'Uppgradera',
        'Users' => 'Användare',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Planerar',
        'Active' => 'Aktiv',
        'Inactive' => 'Inaktiv',
        'Complete' => 'Klart',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Telemarketing',
        'Mail' => 'Post',
        'Email' => 'E-post',
        'Print' => 'Skriv ut',
        'Web' => 'Webb',
        'Radio' => 'Radio',
        'Television' => 'Television',
        'NewsLetter' => 'Nyhetsbrev',
        'Survey' => 'Enkät',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Veckovis',
        'Monthly' => 'Månadsvis',
        'Quarterly' => 'Kvartalsvis',
        'Annually' => 'Årsvis',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'Januari',
        '2' => 'Februari',
        '3' => 'Mars',
        '4' => 'April',
        '5' => 'Maj',
        '6' => 'Juni',
        '7' => 'Juli',
        '8' => 'Augusti',
        '9' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'December',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'Jan',
        '2' => 'Feb',
        '3' => 'Mar',
        '4' => 'Apr',
        '5' => 'Maj',
        '6' => 'Jun',
        '7' => 'Jul',
        '8' => 'Aug',
        '9' => 'Sep',
        '10' => 'Oct',
        '11' => 'Nov',
        '12' => 'Dec',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Söndag',
        '2' => 'Måndag',
        '3' => 'Tisdag',
        '4' => 'Onsdag',
        '5' => 'Torsdag',
        '6' => 'Fredag',
        '7' => 'Lördag',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Sön',
        '2' => 'Mån',
        '3' => 'Tis',
        '4' => 'Ons',
        '5' => 'Tor',
        '6' => 'Fre',
        '7' => 'Lör',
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
        'personal' => 'Personlig',
        'group' => 'Grupp',
        'bounce' => 'Studs',
    ],

    'dom_inbound_email_auth_types' => [
        'basic' => 'Grundläggande autentisering',
        'oauth' => 'OAuth',
    ],

    'dom_outbound_email_auth_types' => [
        'no_auth' => 'Ingen autentisering',
        'basic' => 'Grundläggande autentisering',
        'oauth' => 'OAuth',
    ],

    'dom_external_oauth_connection_types' => [
        'personal' => 'Personlig',
        'group' => 'Grupp',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Personlig',
        'group' => 'Grupp',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Bakgrundsprocess',
        'immediate' => 'Omedelbar',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Väntande',
        'running' => 'Körs',
        'failed' => 'Misslyckades',
        'completed_with_failures' => 'Slutförd med fel',
        'completed' => 'Slutförd'
    ],

    'dom_processes_types' => [
        'background' => 'Bakgrundsprocess',
        'immediate' => 'Omedelbar',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Väntande',
        'running' => 'Körs',
        'failed' => 'Misslyckades',
        'completed_with_failures' => 'Slutförd med fel',
        'completed' => 'Slutförd'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'Köar',
        'processing' => 'Bearbetar',
        'finalizing' => 'Slutför',
        'completed' => 'Slutförd',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'Personligt',
        'group' => 'Grupp',
        'system' => 'System',
        'system-override' => 'Åsidosättning av systeminställning',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Aktiv',
        'Inactive' => 'Inaktiv',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Flerordssökning',
      'single' => 'Enordssökning',
    ],

    'dom_email_types' => array(
        'out' => 'Skickad',
        'archived' => 'Arkiverad',
        'draft' => 'Utkast',
        'inbound' => 'Inkommande',
        'campaign' => 'Kampanj',
    ),
    'dom_email_status' => array(
        'archived' => 'Arkiverad',
        'closed' => 'Stängd',
        'draft' => 'Utkast',
        'read' => 'Läst',
        'replied' => 'Svarade',
        'sent' => 'Skickat',
        'send_error' => 'Fel vid skickning',
        'unread' => 'Oläst',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Arkiverad',
    ),

    'dom_email_server_type' => array(
        '' => '--Ingen--',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '--Ingen--',
        'createcase' => 'Skapa ärende',
        'bounce' => 'Studshantering',
    ),
    'dom_email_distribution' => array(
        '' => '--Ingen--',
        'direct' => 'Direkttilldelad',
        'roundRobin' => 'Round-Robin',
        'leastBusy' => 'Minst upptagen',
    ),
    'dom_email_errors' => array(
        1 => 'Välj en användare vid direkt tilldelning av objekt.',
        2 => 'Du måste allokera markerade objekt vid direkt tilldelning av objekt.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Ja',
        'bool_false' => 'Nej',
    ),
    'dom_int_bool' => array(
        1 => 'Ja',
        0 => 'Nej',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Ja',
        '0' => 'Nej',
    ),
    'dom_switch_bool' => array(
        'on' => 'Ja',
        'off' => 'Nej',
        '' => 'Nej',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'SuiteCRM Epostklient',
        'mailto' => 'Extern E-postklient',
    ),

    'dom_editor_type' => array(
        'none' => 'Direkt HTML',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Standard e-postformat',
        'html' => 'HTML E-post',
        'plain' => 'Textbaserad E-post',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Körtid passerad, ej körd',
        'ready' => 'Redo',
        'in progress' => 'Pågår',
        'failed' => 'Misslyckad',
        'completed' => 'Slutförd',
        'no curl' => 'Ej körd: Ingen cURL tillgänglig',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Aktiv',
        'Inactive' => 'Inaktiv',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Minuter',
        'hour' => 'Timmar',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Marknadsföring',
        'Knowledege Base' => 'Kunskapsbas',
        'Sales' => 'Försäljning',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Arkiverad',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'Marknadsföringsmaterial',
        'Product Brochures' => 'Produktbroschyrer',
        'FAQ' => 'Vanliga frågor',
    ),

    'document_status_dom' => array(
        'Active' => 'Aktiv',
        'Draft' => 'Utkast',
        'FAQ' => 'Vanliga frågor',
        'Expired' => 'Utgången',
        'Under Review' => 'Under granskning',
        'Pending' => 'Väntande',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Epost merge',
        'eula' => 'Licensavtal slutanvändare',
        'nda' => 'Sekretessavtal',
        'license' => 'Licensavtal',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Acceptera',
        'decline' => 'Nekad',
        'tentative' => 'Föreslagen',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Godkänd',
        'decline' => 'Nekad',
        'tentative' => 'Preliminär',
        'none' => 'Ingen',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'Ingen',
        'Daily' => 'Dagligen',
        'Weekly' => 'Veckovis',
        'Monthly' => 'Månadsvis',
        'Yearly' => 'Årligen',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'dag(ar)',
        'Weekly' => 'vecka/veckor',
        'Monthly' => 'månad(er)',
        'Yearly' => 'år',
    ),

    'duration_dom' => array(
        '' => 'Ingen',
        '900' => '15 minuter',
        '1800' => '30 minuter',
        '2700' => '45 minuter',
        '3600' => '1 timme',
        '5400' => '1,5 timme',
        '7200' => '2 timmar',
        '10800' => '3 timmar',
        '21600' => '6 timmar',
        '86400' => '1 dag',
        '172800' => '2 dagar',
        '259200' => '3 dagar',
        '604800' => '1 vecka',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Huvudsakligt',
        'seed' => 'Frö',
        'exempt_domain' => 'Uteslutningslista - efter domän',
        'exempt_address' => 'Uteslutningslista - efter E-postadress',
        'exempt' => 'Uteslutningslista - efter identitet',
        'test' => 'Test',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Aktiv',
        'draft' => 'Utkast',
        'scheduled' => 'Schemalagd',
        'pending_send' => 'Väntar på att skickas',
        'aborted' => 'Avbruten',
        'sending' => 'Skickar',
        'sent' => 'Skickad',
        'paused' => 'Pausad',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Förhindra utskick till dubblettposter och dubblettadresser',
        'record' => 'Förhindra utskick till dubblettposter',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'Inte påbörjad',
        'in_progress' => 'Pågående',
        'finished' => 'Slutförd',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Äldre',
        'marketing' => 'Marknadsföring',
        'survey' => 'Enkät',
        'transactional' => 'Transaktionsbaserad',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Skickat/skickförsök',
        'send error' => 'Studsade meddelanden, övrigt',
        'invalid email' => 'Studsade meddelanden, ogiltig E-post',
        'link' => 'Klick-thru-länk',
        'viewed' => 'Visade meddelanden',
        'removed' => 'Avstått',
        'lead' => 'Kundämnen skapade',
        'contact' => 'Skapade kontakter',
        'blocked' => 'Stoppad av adress eller domän',
        'Survey' => 'Besvarad enkät',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Kontakter',
        'Users' => 'Användare',
        'Prospects' => 'Mål',
        'Leads' => 'Kundämnen',
        'Accounts' => 'Företag',
    ),
    'merge_operators_dom' => array(
        'like' => 'Innerhåller',
        'exact' => 'Precis',
        'start' => 'Startas med',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Ja',
        'false' => 'Nej',
        'required' => 'Obligatorisk',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Ej medgiven',
        1 => 'Medgiven',
        2 => 'Sök',
        3 => 'Förvalt valt filter',
        4 => 'Endast filter',
    ),

    'projects_priority_options' => array(
        'high' => 'Hög',
        'medium' => 'Medel',
        'low' => 'Låg',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Inte påbörjad',
        'inprogress' => 'Pågår',
        'completed' => 'Slutförd',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Utöka Inskription',
        'collapselegend' => 'Dra samman Inskription',
        'clickfordrilldown' => 'Klicka för nerscrollning',
        'detailview' => 'Mer Detaljer...',
        'piechart' => 'Tårt Diagram',
        'groupchart' => 'Grupperings Diagram',
        'stackedchart' => 'Staplad Diagram',
        'barchart' => 'Stapeldiagram',
        'horizontalbarchart' => 'Horisontell bar graf',
        'linechart' => 'Linje Diagram',
        'noData' => 'Datum ej tillgängligt',
        'print' => 'Skriv ut',
        'pieWedgeName' => 'sektioner',
    ),
    'release_status_dom' => array(
        'Active' => 'Aktiv',
        'Inactive' => 'Inaktiv',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Enkel Komma (&#39;)',
        '"' => 'Dubbel Komma (&#34;)',
        '' => 'Ingen',
        'other' => 'Annat:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '.',
        ':' => ':',
        '|' => 'l',
        'other' => 'Annat:',
    ),
    'link_target_dom' => array(
        '_blank' => 'Nytt fönster',
        '_self' => 'Samma fönster',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => '(GMT - 1) Azores',
        '30' => 'Var 30:e sekund',
        '60' => 'Varje timme',
        '180' => 'Var 3:e minut',
        '300' => 'Var 5:e minut',
        '600' => 'Var 10:e minut',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Aldrig',
        '30' => 'Var 30:e sekund',
        '60' => 'Var 1:e minut',
        '180' => 'Var 3:e minut',
        '300' => 'Var 5:e minut',
        '600' => 'Var 10:e minut',
    ),
    'date_range_search_dom' => array(
        '=' => 'Är lika med',
        'not_equal' => 'Inte på',
        'greater_than' => 'Efter',
        'less_than' => 'Före',
        'last_7_days' => 'Senaste 7 dagarna',
        'next_7_days' => 'Nästa 7 dagar',
        'last_30_days' => 'Senaste 30 dagarna',
        'next_30_days' => 'Nästa 30 dagar',
        'last_month' => 'Senaste månaden',
        'this_month' => 'Den här månaden',
        'next_month' => 'Nästa månad',
        'last_year' => 'Senaste året',
        'this_year' => 'Det här året',
        'next_year' => 'Nästa år',
        'between' => 'Är Emellan',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Är lika med',
        'not_equal' => 'Är inte lika',
        'greater_than' => 'Större än',
        'greater_than_equals' => 'Större än eller lika med',
        'less_than' => 'Mindre än',
        'less_than_equals' => 'Mindre än eller lika med',
        'between' => 'Är mellan',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Kopiera',
        'move' => 'Flytta',
        'donothing' => 'Gör ingenting',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Sökresultat',
    'ERR_SEARCH_INVALID_QUERY' => 'Ett fel uppstod när sökningen utfördes. Frågesyntaxen kanske inte är giltig.',
    'ERR_SEARCH_NO_RESULTS' => 'Inget resultat som matchade din sökning. Prova att bredda din sökning.',
    'LBL_SEARCH_PERFORMED_IN' => 'Sökning genomförd i',
    'LBL_EMAIL_CODE' => 'E-postkod:',
    'LBL_SEND' => 'Skicka',
    'LBL_SEND_BUTTON_TITLE' => 'Skicka',
    'LBL_LOGOUT' => 'Logga ut',
    'LBL_LOGOUT_SUCCESS' => 'Utloggning lyckades',
    'LBL_LOGGED_OUT_MESSAGE' => 'Du har loggats ut',
    'LBL_LOGIN_AGAIN' => 'För att logga in igen ',
    'LBL_TOUR_NEXT' => 'Nästa',
    'LBL_TOUR_SKIP' => 'Skippa',
    'LBL_TOUR_BACK' => 'Tillbaka',
    'LBL_TOUR_TAKE_TOUR' => 'Ta turen',
    'LBL_MOREDETAIL' => 'Fler detaljer', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Redigera infogade', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'Visa', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Filter', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Lägg till', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Lägg till e-postadress', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Dölj/Visa', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Radera', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Rensa', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'vCard', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Ta bort', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Ta bort e-postadress', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Avanmälan',
    'LBL_ID_FF_INVALID' => 'Göra ogiltig',
    'LBL_ADD' => 'Lägg till', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Företagets logotyp', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Kontakter Popups',
    'LBL_CLOSEINLINE' => 'Stäng',
    'LBL_VIEWINLINE' => 'Visa',
    'LBL_INFOINLINE' => 'Info',
    'LBL_PRINT' => 'Skriv ut',
    'LBL_HELP' => 'Hjälp',
    'LBL_ID_FF_SELECT' => 'Markera',
    'DEFAULT' => 'Grundläggande',
    'LBL_SORT' => 'Sortera',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Aktivera SMTP över SSL eller TLS',
    'LBL_NO_ACTION' => 'Det finns ingen åtgärd med det namnet: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Det finns inga åtgärder tillgängliga.',
    'LBL_NO_DATA' => 'Inget data',

    'LBL_ROUTING_FLAGGED' => 'flagga satt',
    'LBL_ROUTING_TO' => 'till',
    'LBL_ROUTING_TO_ADDRESS' => 'till adress',
    'LBL_ROUTING_WITH_TEMPLATE' => 'med mall',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Du har redan värden i telefon och adress fälten. För att skriva över dessa med telefon/adress för kontot du har valt, klicka "OK". För att behålla de nuvarande värdena, klicka "Avbryt".',
    'LBL_DROP_HERE' => '[Släpp Här]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Förfyll Gmail Standard',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Namn',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Utgående epostserver',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'SMTP-lösenord',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP-port:',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'SMTP-Server',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP Användarnamn',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Standard',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Varning: Du har glömt att fylla i användarnamn och lösenord för utgående epost konto.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Ange en extern OAuth-anslutning.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Varning: Inget lösenord har angetts.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Varning: Inloggningsuppgifter saknas',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Sätt upp Epost Konton för att visa inkommande epost från dina epost konton.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Ange SMTP epost server information för att använda utgående epost i Epost Konton',
    'ERR_TIMEOUT' => "Tvingade fel vid timeout",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Klart',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Rensa',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Till:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Kopia:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Hemlig kopia:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'Till/Cc/Bcc',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'E-postadress',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Filter',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Namn',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Inga adresser hittades',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Spara & lägg till i adressboken',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Välj poster i adressboken',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Adressbok',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Varning! Det utgående kontot du försöker radera är associerat med ett existerande ingående konto. Är det säker på att vill fortsätta?',
    'LBL_EMAIL_ADDRESSES' => 'E-postadresser',
    'LBL_EMAIL' => 'E-post',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'E-postadress',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'Du har bekräftat att din emailadress har blivit inkluderad: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Kan inte bekräfta epostadress',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Importera till SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Tilldelning',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Bifoga fil till epost',
    'LBL_EMAIL_ATTACHMENT' => 'Bifoga',
    'LBL_EMAIL_ATTACHMENTS' => 'Bifoga fil',
    'LBL_EMAIL_ATTACHMENTS2' => 'Från SuiteCRM dokument',
    'LBL_EMAIL_ATTACHMENTS3' => 'Mallbilagor',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Fil',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Dokument',
    'LBL_EMAIL_BCC' => 'HEMLIG KOPIA',
    'LBL_EMAIL_CANCEL' => 'Ångra',
    'LBL_EMAIL_CC' => 'Kopia',
    'LBL_EMAIL_CHARSET' => 'Teckenuppsättning',
    'LBL_EMAIL_CHECK' => 'Kontrollera epost',
    'LBL_EMAIL_CHECKING_NEW' => 'Kontrollera ny epost',
    'LBL_EMAIL_CHECKING_DESC' => 'Kontrollerar ny epost. <br><br>Om detta är första kontrollen för epostkontot, kan det ta en liten stund.',
    'LBL_EMAIL_CLOSE' => 'Stäng',
    'LBL_EMAIL_COFFEE_BREAK' => 'Kontrollerar ny epost. <br><br>Stora epostkonton kan ta väldigt lång tid.',

    'LBL_EMAIL_COMPOSE' => 'E-post',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Var god ange mottagare för epostmeddelandet.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Epostmeddelandet saknar text. Skicka ändå?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Epostmeddelandet saknar Ämne. Skicka ändå?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(saknar ämne)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Var god skriv in korrekta epostadresser i Till, CC och BCC fälten',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Ta bort det här epostmeddelandet?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Är du säker på att du vill radera denna signatur?',

    'LBL_EMAIL_SENT_SUCCESS' => 'E-post skickat',

    'LBL_EMAIL_CREATE_NEW' => '--Skapa vid spara--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Multipla',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Tom',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Datum sänt av avsändaren',
    'LBL_EMAIL_DATE_TODAY' => 'Idag',
    'LBL_EMAIL_DELETE' => 'Ta bort',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Radera valda meddelanden?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Epostmeddande raderat.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Raderar meddelande',
    'LBL_EMAIL_DETAILS' => 'Detaljer',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Endast den primära adressen kommer att användas vid arbete med kontakter.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Töm papperskorgen',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Raderar utgående server',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Tömmer cache filer',
    'LBL_EMAIL_EMPTY_MSG' => 'Inga email att visa.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Inga emailadresser att visa.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Mappens namn måste vara unikt och inte tomt. Försök igen.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Kan inte radera katalogen. Katalogen eller underkatalogen har en mailbox associerad till den.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Kan inte hitta den föreslagna mappen från sammanhanget. Försök igen.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Var god kontrollera dina inställningar.',
    'LBL_EMAIL_ERROR_DESC' => 'Fel upptäcktes:',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'Du har inte tillträde till denna area. Kontakta administratören om du tror att du borde ha tillträde.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'SuiteCRM Mappnamn måste vara unika.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Var god fyll i sökkriterie.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Ett fel har uppstått.',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Meddelande raderat från servern.',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Meddelandet är borttaget från servern eller flyttat till en annan mapp.',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Det gick inte att ansluta till e-postservern. Kontakta din administratör.',
    'LBL_EMAIL_ERROR_MOVE' => 'Flytt av epost mellan servrar och/eller epostkonton stödjs ej för tillfället.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Fel vid flytt',
    'LBL_EMAIL_ERROR_NAME' => 'Namn är obligatoriskt',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Avsändaradress är obligatoriskt',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Vänligen ange en fil',
    'LBL_EMAIL_ERROR_SERVER' => 'En epostserveradress krävs.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Epostkontot har inte sparats.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Ett fel uppstod vid kommunicering med epostservern.',
    'LBL_EMAIL_ERROR_USER' => 'Inloggningsnamn är obligatoriskt.',
    'LBL_EMAIL_ERROR_PORT' => 'Epostserverport är obligatoriskt.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'Serverprotokoll är obligatoriskt.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Kontrollerad mapp krävs.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Papperskorgsmapp krävs.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Informationen är ej tillgänglig',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Ingen utgående epost server specificerad',
    'LBL_EMAIL_ERROR_SENDING' => 'Fel vid email-sändning. Kontakta administratören för hjälp.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Mappar',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Lägg till',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Lägg till ny katalog',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Döp om katalog',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Spara',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Lägg till katalogen i',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Denna katalog kan inte ändras',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Är du säker på att du vill radera den här katalogen? Detta kan ej ångras.\nRaderandet av katalogen kommer påverka alla underliggande kataloger.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Ny katalog.',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Var god välj en katalog innan du genomför denna åtgärd.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'SuiteCRM kataloghantering.',

    'LBL_EMAIL_FORWARD' => 'Vidarebefodra',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Nedladdade [[count]] av [[total] epostmeddelanden',
    'LBL_EMAIL_FROM' => 'Från',
    'LBL_EMAIL_GROUP' => 'grupp',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Grupp',
    'LBL_EMAIL_HOME_FOLDER' => 'Hem',
    'LBL_EMAIL_IE_DELETE' => 'Radera epostkonto',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Raderar signatur',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Är du säker på att du vill radera epostkontot?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Radering genomförd.',
    'LBL_EMAIL_IE_SAVE' => 'Sparar epostkontots information',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Importera epost',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Importera till SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Importera',
    'LBL_EMAIL_INVALID' => 'Ogiltig',
    'LBL_EMAIL_LOADING' => 'Laddar......',
    'LBL_EMAIL_MARK' => 'Markera',
    'LBL_EMAIL_MARK_FLAGGED' => 'Som flaggat',
    'LBL_EMAIL_MARK_READ' => 'Som läst',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'Som oflaggat',
    'LBL_EMAIL_MARK_UNREAD' => 'Som oläst',
    'LBL_EMAIL_ASSIGN_TO' => 'Tilldela till',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Skapa katalog',
    'LBL_EMAIL_MENU_COMPOSE' => 'Skapa till',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Radera mapp',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Töm papperskorgen',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Synkronisera',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Töm cache filer',
    'LBL_EMAIL_MENU_REMOVE' => 'Ta bort',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Byt namn på mapp',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Döper om katalog',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Var god gör ett urval innan du kan genomföra denna åtgärd.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Skapa en Mapp (externt eller i SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Ta bort en mapp (fjärr eller i SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Tömmer alla papperskorgar för dina epostkonton',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Markera dessa epostmeddelanden som lästa',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Markera denna epost som oflaggad',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Byta namn på en mapp (fjärr eller i SuiteCRM)',

    'LBL_EMAIL_MESSAGES' => 'meddelanden',

    'LBL_EMAIL_ML_NAME' => 'Listnamn',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Valda listadresser',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Tillgängliga listadresser',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-Klick</b> för att välja flera<br />(Mac användare använd <b>CMD-Click</b>)',

    'LBL_EMAIL_NO' => 'Nej',
    'LBL_EMAIL_NOT_SENT' => 'Systemet kan inte processa din begäran. Var snäll och kontakta din system administratör',

    'LBL_EMAIL_OK' => 'OK',
    'LBL_EMAIL_ONE_MOMENT' => 'Ett ögonblick...',
    'LBL_EMAIL_OPEN_ALL' => 'Öppna flera meddelanden',
    'LBL_EMAIL_OPTIONS' => 'Alternativ',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Snabb skapa',
    'LBL_EMAIL_OPT_OUT' => 'Avregistrerad',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Valt ut och ogiltiga',
    'LBL_EMAIL_PERFORMING_TASK' => 'Genomför uppgift',
    'LBL_EMAIL_PRIMARY' => 'Primär',
    'LBL_EMAIL_PRINT' => 'Skriv ut',

    'LBL_EMAIL_QC_BUGS' => 'Fel',
    'LBL_EMAIL_QC_CASES' => 'Ärende',
    'LBL_EMAIL_QC_LEADS' => 'Kundämne',
    'LBL_EMAIL_QC_CONTACTS' => 'Kontakt',
    'LBL_EMAIL_QC_TASKS' => 'Uppgift',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Affär',
    'LBL_EMAIL_QUICK_CREATE' => 'Snabbskapa',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Återuppbygger kataloger',
    'LBL_EMAIL_RELATE_TO' => 'Relatera',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Visa relationer',
    'LBL_EMAIL_RECORD' => 'Epost meddelanden',
    'LBL_EMAIL_REMOVE' => 'Ta bort',
    'LBL_EMAIL_REPLY' => 'Svara',
    'LBL_EMAIL_REPLY_ALL' => 'Svara alla',
    'LBL_EMAIL_REPLY_TO' => 'Svara till',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Tar emot meddelande',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Mottager epost meddelanden',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Var snäll och välj endast ett epost meddelande',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Återgå till tidigare modul?',
    'LBL_EMAIL_REVERT' => 'Återgå',
    'LBL_EMAIL_RELATE_EMAIL' => 'Relatera epost',

    'LBL_EMAIL_RULES_TITLE' => 'Regelhantering',

    'LBL_EMAIL_SAVE' => 'Spara',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Spara & svara',
    'LBL_EMAIL_SAVE_DRAFT' => 'Spara utkast',
    'LBL_EMAIL_DRAFT_SAVED' => 'Utkastet har sparats.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Från datum',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Till datum',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Inget resultat matchade det valda sökkriteriet',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Sökresultat',

    'LBL_EMAIL_SELECT' => 'Välj',

    'LBL_EMAIL_SEND' => 'Skicka',
    'LBL_EMAIL_SENDING_EMAIL' => 'Skickar epost',

    'LBL_EMAIL_SETTINGS' => 'Inställningar',
    'LBL_EMAIL_SETTINGS_TITLE' => 'E-postinställningar',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Epostkonton',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Rensa formulär',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Hämta ny epost',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Från Adress',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Epost adress för test meddelanden:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'Avsändaradress och/eller avsändarnamn har inte angetts',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Från Namn',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Svara till address',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Synkronisera alla epostkonton',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Ett epost meddelande skickades till angiven epost adress med hjälp av utgående server inställningar. Var snäll och kontrollera att epost meddelandet togs emot och att inställningarna är korrekta.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'Se full SMTP logg',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Genomföra en full synkronisering?\nStora epostkonton kan ta några minuter.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Håll nere shift eller ctrl för att markera multipla mappar.',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Allmän',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Skapa gruppkataloger',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Redigera gruppkatalog',

    'LBL_EMAIL_SETTINGS_NAME' => 'Namn',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Dessa inställningar kan kräva att sidan uppdateras för att de ska aktiveras.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Hämtar epostkonto',
    'LBL_EMAIL_SETTINGS_SAVED' => 'Inställningarna har sparats.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Skicka epost i oformaterad text',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Antal epostmeddelanden per sida',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Visuella inställningar',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Inställningar',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Tillgängliga kataloger',
    'LBL_EMAIL_ERROR_PREPEND' => 'Ett fel inträffade:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'Den utgående epost servern du valt för kontot är felaktig. Kontrollera inställningarna eller använd en annan epost server för epost kontot.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Det finns ingen utgående epost server konfigurerad. Var snäll och konfigurera en utgående epost server eller välj en befintlig epost server för kontot du använder i Inställningar >> Epost Konto',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Standard signatur',
    'LBL_EMAIL_SIGNATURES' => 'Signaturer:',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo! Mail',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Annat',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Fjärrkataloger ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[SuiteCRM mappar]',
    'LBL_EMAIL_SUBJECT' => 'Ämne',
    'LBL_EMAIL_SUCCESS' => 'Genomfört',
    'LBL_EMAIL_SUITE_FOLDER' => 'SuiteCRM mapp',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Epost mallen är tom',
    'LBL_EMAIL_TEMPLATES' => 'Mallar',
    'LBL_EMAIL_TO' => 'Till',
    'LBL_EMAIL_VIEW' => 'Visa',
    'LBL_EMAIL_VIEW_HEADERS' => 'Visa header',
    'LBL_EMAIL_VIEW_RAW' => 'Visa källa',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Den här funktionen stöds inte om du använder POP3.',
    'LBL_DEFAULT_LINK_TEXT' => 'Standard länk-text.',
    'LBL_EMAIL_YES' => 'Ja',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Skicka ett test meddelande',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Test meddelande skickat',
    'LBL_EMAIL_MESSAGE_NO' => 'Meddelande nummer',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Import utförd',
    'LBL_EMAIL_IMPORT_FAIL' => 'Importen har avslutats eftersom epost meddelandet redan är importerat eller borttaget från servern.',

    'LBL_LINK_NONE' => 'Ingen',
    'LBL_LINK_ALL' => 'Alla',
    'LBL_LINK_RECORDS' => 'Poster',
    'LBL_LINK_SELECT' => 'Välj',
    'LBL_LINK_ACTIONS' => 'ÅTGÄRDER',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Bekräfta:',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Vill du fortsätta stänga denna #mnodule#?',
    'LBL_INVALID_FILE_EXTENSION' => 'Ogiltig filnamnstillägg',

    'ERR_AJAX_LOAD' => 'Ett fel har uppstått:',
    'ERR_AJAX_LOAD_FAILURE' => 'Det gick inte behandla din begäran, försök igen vid ett senare tillfälle.',
    'ERR_AJAX_LOAD_FOOTER' => 'Om felet kvarstår, vänligen be administratören inaktivera Ajax för denna modul',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'Decimaltalsseparatorn kan inte vara samma tecken som för tusentalsseparatorn.\\n\\n Vänligen ändra värdena.',
    'ERR_DELETE_RECORD' => 'Ett postnummer måste specificeras för att ta bort kontakten.',
    'ERR_EXPORT_DISABLED' => 'Exporter avaktiverade',
    'ERR_EXPORT_TYPE' => 'Fel vid export',
    'ERR_INVALID_EMAIL_ADDRESS' => 'inte en giltig epostadress',
    'ERR_INVALID_FILE_REFERENCE' => 'Ogiltig filreferens',
    'ERR_NO_HEADER_ID' => 'Den här funktionen är inte tillgänglig i det här temat.',
    'ERR_NOT_ADMIN' => 'Obehörig åtkomst till administrationen.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'Du har inte behörighet att se denna sida. Kontakta din systemadministratör.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'Du har inte behörighet att se denna sida. Omdirigerar till startsidan...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Saknar obligatoriskt fält:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Felaktigt obligatoriskt fält:',
    'ERR_INVALID_VALUE' => 'Ogiltigt värde:',
    'ERR_NO_SUCH_FILE' => 'Filen existerar inte i systemet',
    'ERR_NO_SINGLE_QUOTE' => 'Kan inte använda enkelt citationstecken för',
    'ERR_NOTHING_SELECTED' => 'Vänligen gör ett urval innan du fortsätter.',
    'ERR_SELF_REPORTING' => 'En användare kan inte rapportera till sig själv.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Ingen matchning för fältet:',
    'ERR_SQS_NO_MATCH' => 'Ingen matchning',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Vänligen definiera \'key\' index i displayParams attributet för Meta-Data definitionen',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Error: Portalnamnet är redan tilldelad till en annan kontakt.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Fältvärdet har inte tillräckligt noggrannhet',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Ett fel uppstod vid sparning till det externa kontot.',
    'ERR_NO_DB' => 'Kan inte ansluta till databasen. Se suitecrm.log för detaljer (0).',
    'ERR_DB_FAIL' => 'Databasproblem. Se suitecrm.log för detaljer.',
    'ERR_DB_VERSION' => 'SuiteCRM {0} kan endast användas med en SuiteCRM {1} Databas.',

    'LBL_ACCOUNT' => 'Konto',
    'LBL_ACCOUNTS' => 'Konton',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Aktiviteter',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Se sammanställning',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'Visa sammanfattning',
    'LBL_ADD_BUTTON' => 'Lägg till',
    'LBL_ADD_DOCUMENT' => 'Lägg till dokument',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Lägg till i mållista',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Lägga till kontakter i mållistan',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Klicka för stäng',
    'LBL_ADDITIONAL_DETAILS' => 'Ytterligare detaljer',
    'LBL_ADMIN' => 'Administratör',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Arkiv',
    'LBL_ASSIGNED_TO_USER' => 'Tilldelad till användare',
    'LBL_ASSIGNED_TO' => 'Tilldelad till:',
    'LBL_BACK' => 'Tillbaka',
    'LBL_BILLING_ADDRESS' => 'Faktureringsadress',
    'LBL_QUICK_CREATE' => 'Skapa ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Open Source CRM',
    'LBL_BUGS' => 'Fel',
    'LBL_BY' => 'av',
    'LBL_CALLS' => 'Samtal',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Skicka köade kampanjmail',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Skicka nästa batch med e-postmeddelanden i kön',
    'LBL_SENT_NEXT_BATCH' => 'Batchen har skickats',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Lägg till',
    'LBL_CASE' => 'Ärende',
    'LBL_CASES' => 'Ärenden',
    'LBL_CHANGE_PASSWORD' => 'Ändra lösenord',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Diagram',
    'LBL_QUICK_CHARTS' => 'Snabbdiagram',
    'LBL_QUICK_HISTORY' => 'Tidslinje',
    'LBL_CHECKALL' => 'Kontrollera alla',
    'LBL_CITY' => 'Ort',
    'LBL_CLEAR_BUTTON_LABEL' => 'Rensa',
    'LBL_CLEAR_BUTTON_TITLE' => 'Rensa',
    'LBL_CLEARALL' => 'Rensa alla',
    'LBL_CLOSE_BUTTON_TITLE' => 'Stäng',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Stäng och skapa ny',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Stäng och skapa ny',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Öppna objekt',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Skriv E-post',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Skriv e-post',
    'LBL_SEARCH_DROPDOWN_YES' => 'Ja',
    'LBL_SEARCH_DROPDOWN_NO' => 'Nej',
    'LBL_CONTACT_LIST' => 'Kontaktlista',
    'LBL_CONTACT' => 'Kontakt',
    'LBL_CONTACTS' => 'Kontakter',
    'LBL_CONTRACT' => 'Kontrakt',
    'LBL_CONTRACTS' => 'Avtal',
    'LBL_COUNTRY' => 'Land:',
    'LBL_CREATE_BUTTON_LABEL' => 'Skapa',
    'LBL_CREATED_BY_USER' => 'Skapad av användare',
    'LBL_CREATED_BY' => 'Skapad av',
    'LBL_CREATED_USER' => 'Skapad av användare',
    'LBL_CREATED' => 'Skapad av',
    'LBL_CURRENT_USER_FILTER' => 'Mina objekt',
    'LBL_CURRENCY' => 'Valuta:',
    'LBL_DOCUMENTS' => 'Dokument',
    'LBL_DATE_ENTERED' => 'Datum skapat:',
    'LBL_DATE_MODIFIED' => 'Ändringsdatum:',
    'LBL_EDIT_BUTTON' => 'Redigera',
    'LBL_DUPLICATE_BUTTON' => 'Duplicera',
    'LBL_DELETE_BUTTON' => 'Ta bort',
    'LBL_DELETE' => 'Ta bort',
    'LBL_DELETED' => 'Borttagen',
    'LBL_LIMIT' => 'Gräns: ',
    'LBL_DIRECT_REPORTS' => 'Direkta rapporter',
    'LBL_DONE_BUTTON_LABEL' => 'Klar',
    'LBL_DONE_BUTTON_TITLE' => 'Klar',
    'LBL_FAVORITES' => 'Favoriter',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'Välj en vCard-fil',
    'LBL_EMPTY_REQUIRED_VCARD' => 'vCard har inte alla obligatoriska fält för denna modul. Se suitecrm.log för detaljer.',
    'LBL_VCARD_ERROR_FILESIZE' => 'Den uppladdade filen överskrider storleksgränsen 30000 byte som har angetts i HTML-formuläret.',
    'LBL_VCARD_ERROR_DEFAULT' => 'Det gick inte att överföra vCard-filen. Se suitecrm.log för detaljer.',
    'LBL_IMPORT_VCARD' => 'Importera vCard',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Importera vCard',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Importera vCard',
    'LBL_VIEW_BUTTON' => 'Visa',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Epost som PDF',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'E-posta som PDF',
    'LBL_EMAILS' => 'E-postmeddelanden',
    'LBL_EMPLOYEES' => 'Anställda',
    'LBL_ENTER_DATE' => 'Fyll i datum',
    'LBL_EXPORT' => 'Exportera',
    'LBL_FAVORITES_FILTER' => 'Mina favoriter',
    'LBL_GO_BUTTON_LABEL' => 'Gå',
    'LBL_HIDE' => 'Dölj',
    'LBL_HISTORY' => 'Historik',
    'LBL_NEW' => 'Ny',
    'LBL_ID' => 'ID',
    'LBL_IMPORT' => 'Importera',
    'LBL_IMPORT_STARTED' => 'Import startad:',
    'LBL_LAST_VIEWED' => 'Senast visade',
    'LBL_LAST_VIEWED_NO_RESULT' => 'Inga nyligen visade objekt',
    'LBL_LEADS' => 'Kundämnen',
    'LBL_LESS' => 'mindre',
    'LBL_CAMPAIGN' => 'Kampanj:',
    'LBL_CAMPAIGNS' => 'Kampanjer',
    'LBL_CAMPAIGNLOG' => 'Kampanj Logg',
    'LBL_CAMPAIGN_CONTACT' => 'Kampanjer',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'Ingen',
    'LBL_CAMPAIGN_CHARTS' => 'Kampanjdiagram',
    'LBL_EMAIL_MARKETING_CHARTS' => 'Diagram för e-postmarknadsföring',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Meddelandekö',
    'LBL_CAMPAIGN_SEND_STATUS' => 'Skickstatus för kampanj',
    'LBL_CAMPAIGN_SEND_ERROR_THRESHOLD_EXCEEDED' => 'Felgränsen per batch (%d) har uppnåtts: %s',
    'LBL_CAMPAIGN_SEND_FAILURE_THRESHOLD_EXCEEDED' => 'Felgränsen per batch på %d har överskridits',
    'LBL_EMAIL_MARKETING_SEND_STATUS' => 'Skickstatus för e-postmarknadsföring',
    'LBL_CAMPAIGN_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Kampanjsvar per mottagaraktivitet',
    'LBL_EMAIL_MARKETING_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Svar på e-postmarknadsföring per mottagaraktivitet',
    'LBL_LOG_ENTRIES_TARGETED_TITLE' => 'Skickade/försökta',
    'LBL_LOG_ENTRIES_SEND_ERROR_TITLE' => 'Studsade meddelanden, övriga',
    'LBL_LOG_ENTRIES_BOUNCED_TITLE' => 'Studsade meddelanden',
    'LBL_LOG_ENTRIES_INVALID_EMAIL_TITLE' => 'Studsade meddelanden, ogiltig e-postadress',
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'Klickad länk',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'Visat meddelande',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Avregistrerad',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Kundämnen skapade',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Kundämnen',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Möjligheter',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Skapade kontakter',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Undertryckta/blockerade',
    'LBL_THEME' => 'Tema:',
    'LBL_FOUND_IN_RELEASE' => 'Funnen i release',
    'LBL_FIXED_IN_RELEASE' => 'Fixad i release',
    'LBL_IN_EVERYWHERE' => 'Överallt',
    'LBL_LIST_ACCOUNT_NAME' => 'Kontonamn',
    'LBL_LIST_ASSIGNED_USER' => 'Användare',
    'LBL_LIST_CONTACT_NAME' => 'Kontaktnamn',
    'LBL_LIST_CONTACT_ROLE' => 'Kontaktroll',
    'LBL_LIST_DATE_ENTERED' => 'Datum Skapat',
    'LBL_LIST_EMAIL' => 'E-post',
    'LBL_LIST_NAME' => 'Namn',
    'LBL_LIST_OF' => 'av',
    'LBL_LIST_PHONE' => 'Telefon',
    'LBL_LIST_RELATED_TO' => 'Relaterad till',
    'LBL_LIST_USER_NAME' => 'Användarnamn',
    'LBL_LISTVIEW_NO_SELECTED' => 'Vänligen välj minst en post för att fortsätta.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Vänligen välj minst två poster för att fortsätta.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Valda poster',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Valda:',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'John',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Doe',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Dr.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'Code Monkey Extraordinaire',
    'LBL_COPY' => 'Kopiera',
    'LBL_CANCEL' => 'Avbryt',
    'LBL_CONFIRM' => 'Bekräfta',
    'LBL_SNOOZE' => 'Snooza',
    'LBL_SNOOZE_INLINE_CONFIRM' => 'Snooza? ({{preferences.snooze_alert_timer|enum:snooze_alert_timer_simple}})',
    'LBL_DISMISS' => 'Avfärda',
    'LBL_DISMISS_INLINE_CONFIRM' => 'Avfärda?',
    'LBL_DISMISS_ALL_INLINE_CONFIRM' => 'Avfärda alla?',
    'LBL_DISMISS_ALL_DRAFTS_CONFIRM' => 'Avfärda alla?',
    'NTC_DISMISS_CONFIRMATION' => 'Vill du avfärda den här aviseringen?',
    'NTC_DISMISS_ALL_CONFIRMATION' => 'Vill du avfärda alla aviseringar?',
    'LBL_ALERT_DISMISS_SUCCESS' => 'Aviseringen har avfärdats',
    'LBL_ALERT_DISMISS_ERROR' => 'Det gick inte att avfärda aviseringen',
    'LBL_ALERT_DISMISS_ALL_SUCCESS' => 'Aviseringarna har avfärdats',
    'LBL_DISMISS_ALL' => 'Avfärda alla',
    'LBL_DISMISS_SUCCESS' => 'Har avfärdats',
    'LBL_VERIFY' => 'Verifiera',
    'LBL_RESEND' => 'Skicka igen',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Det gick inte att hämta posten. Den kan vara borttagen eller så saknar du behörighet att visa den.',
    'LBL_PROFILE' => 'Profil',
    'LBL_PROFILE_EDIT' => 'Redigera profil',
    'LBL_MAILMERGE' => 'Kopplad utskrift',
    'LBL_MASS_UPDATE' => 'Mass Uppdatering',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Det finns inga fält tillgängliga för mass-uppdatering',
    'LBL_OPT_OUT_FLAG_PRIMARY' => '"Opt out" primär epost',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Anmäl Primär email',
    'LBL_MEETINGS' => 'Möten',
    'LBL_MEETING_GO_BACK' => 'Gå tillbaka till mötet',
    'LBL_MEMBERS' => 'Medlemmar',
    'LBL_MEMBER_OF' => 'Medlem av',
    'LBL_MODIFIED_BY_USER' => 'Ändrad av användare',
    'LBL_MODIFIED_USER' => 'Ändrad av användare',
    'LBL_MODIFIED' => 'Redigerad av',
    'LBL_MODIFIED_NAME' => 'Ändrad av namn',
    'LBL_MORE' => 'Mer',
    'LBL_MY_ACCOUNT' => 'Mitt konto',
    'LBL_NAME' => 'Namn',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Skapa',
    'LBL_NEW_BUTTON_TITLE' => 'Skapa',
    'LBL_EDIT' => 'Redigera',
    'LBL_NEXT_BUTTON_LABEL' => 'Nästa',
    'LBL_NONE' => '--Ingen--',
    'LBL_NOTES' => 'Anteckningar:',
    'LBL_OPPORTUNITIES' => 'Möjligheter',
    'LBL_OPPORTUNITY_NAME' => 'Affärsnamn',
    'LBL_OPPORTUNITY' => 'Möjlighet',
    'LBL_OR' => 'Eller',
    'LBL_PANEL_OVERVIEW' => 'Företagsinformation',
    'LBL_PANEL_ASSIGNMENT' => 'ANDRA',
    'LBL_PANEL_ADVANCED' => 'Mer information',
    'LBL_PARENT_TYPE' => 'Föräldrertyp',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Postnummer:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Primär adress Ort:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Primär adress, land:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Primär adress Postnummer:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Primär adress Landskap:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Primär adress, gata 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Primär adress, gata 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Primär adress Gata/Väg:',
    'LBL_PRIMARY_ADDRESS' => 'Primär Address:',

    'LBL_PROSPECTS' => 'Prospekts',
    'LBL_PRODUCTS' => 'Produkter',
    'LBL_PROJECT_TASKS' => 'Projektuppgifter',
    'LBL_PROJECTS' => 'Projekt',
    'LBL_QUOTES' => 'Offerter',

    'LBL_RELATED' => 'Relaterad',
    'LBL_RELATED_RECORDS' => 'Relaterade poster',
    'LBL_REMOVE' => 'Ta bort',
    'LBL_REPORTS_TO' => 'Rapporterar till',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Indikerar obligatoriskt fält',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Klar',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Fullt formulär',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Fullständigt formulär',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Spara & skapa ny',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Spara och skapa ny',
    'LBL_SAVE_OBJECT' => 'Spara {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'C',
    'LBL_SEARCH_BUTTON_LABEL' => 'Sök',
    'LBL_SEARCH_BUTTON_TITLE' => 'Sök',
    'LBL_FILTER' => 'Filter',
    'LBL_CLEAR_FILTER' => 'Rensa filter',
    'LBL_FILTER_MODULES' => 'Filtrera moduler',
    'LBL_SEARCH' => 'Sök',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'mera',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Ogiltigt filformat, endast bildfiler kan laddas upp.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Välj',
    'LBL_SELECT_BUTTON_TITLE' => 'Välj',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Bläddra bland dokument',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Bläddra bland dokument',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Välj kontakt',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Välj kontakt',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'Välj från rapporter',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Välj rapporter',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Välj användare',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Välj användare',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Rensa markeringar',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Rensa markeringar',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Rensa markeringar',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Rensa markeringar',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Välj Fil',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Välj fil',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Rensa filen',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Rensa filen',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Välj användare',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Välj användare',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Rensa användare',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Rensa användare',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Välj företag',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Välj konto',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Rensa konto',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Rensa konto',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Välj kampanj',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Välj kampanj',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Rensa kampanj',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Rensa kampanj',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Välj kontakt',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Välj kontakt',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Rensa kontakt',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Rensa kontakt',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Välj team',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Välj team',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Rensa team',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Rensa team',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Resurser som använts för att skapa den här sidan (queries, files)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'sekunder.',
    'LBL_SERVER_RESPONSE_TIME' => 'Server svarstid:',
    'LBL_SERVER_MEMORY_BYTES' => 'bytes',
    'LBL_SERVER_MEMORY_USAGE' => 'Server minne användning: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Användning: - modul: {0} - åtgärd: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Server topp minnesanvändning: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Leveransadress',
    'LBL_SHOW' => 'Visa',
    'LBL_STATE' => 'Delstat:',
    'LBL_STATUS_UPDATED' => 'Din status för detta event har blivit uppdaterad!',
    'LBL_STATUS' => 'Status:',
    'LBL_STREET' => 'Gata',
    'LBL_SUBJECT' => 'Ämne',

    'LBL_INBOUNDEMAIL_ID' => 'Inkommande epostid',

    'LBL_ALL_SCHEDULERS' => 'Alla schemaläggare',
    'LBL_LEGACY_SCHEDULERS' => 'Äldre schemaläggare',
    'LBL_SCHEDULERS' => 'Schemaläggare',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Kör äldre schemaläggare',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Äldre schemaläggare kördes utan fel!',
    'LBL_RUN_SCHEDULERS' => 'Kör schemaläggare',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Alla schemaläggare lyckades inte. Se loggarna.',
    'LBL_PASSED' => 'Godkänd',
    'LBL_FAILED' => 'Misslyckad',

    'LBL_SCENARIO_SALES' => 'Försäljning',
    'LBL_SCENARIO_MARKETING' => 'Marknadsföring',
    'LBL_SCENARIO_FINANCE' => 'Ekonomi',
    'LBL_SCENARIO_SERVICE' => 'Tjänst',
    'LBL_SCENARIO_PROJECT' => 'Projektledning',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Detta scenario underlättar hanteringen av försäljningsartiklar',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Detta scenario underlättar hanteringen av marknadsföring artiklar',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Detta scenario underlättar hanteringen av finans relaterade artiklar',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Detta scenario underlättar hanteringen av tjänsterelaterade artiklar',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Detta scenario underlättar hanteringen av projektretrelaterade artiklar',

    'LBL_SYNC' => 'Synkronisera',
    'LBL_TABGROUP_ALL' => 'Alla',
    'LBL_TABGROUP_ACTIVITIES' => 'Aktiviteter',
    'LBL_TABGROUP_COLLABORATION' => 'Samarbete',
    'LBL_TABGROUP_MARKETING' => 'Marknadsföring',
    'LBL_TABGROUP_OTHER' => 'Övrigt',
    'LBL_TABGROUP_SALES' => 'Försäljning',
    'LBL_TABGROUP_SUPPORT' => 'Marknad & Support Sida',
    'LBL_TASKS' => 'Uppgifter',
    'LBL_THOUSANDS_SYMBOL' => 'K',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Arkivera E-post',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Arkivera e-post',
    'LBL_TOO_MANY_ADDRESSES' => 'Du har valt för många e-postadresser.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Välj en adress att skicka till.',
    'LBL_NOT_ALL_SENT' => 'Alla e-postmeddelanden skickades inte. Se loggarna för mer information.',
    'LBL_NOT_VALID_TARGETS' => 'Inga mottagare har validerats för utskick.',
    'LBL_ALL_EMAILS_SENT' => 'Alla testmeddelanden har skickats',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Ångra radera',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Återställ',
    'LBL_UNDELETE_BUTTON' => 'Återställ',
    'LBL_UNDELETE' => 'Återställ',
    'LBL_UNSYNC' => 'Ångra synkronisering',
    'LBL_UPDATE' => 'Uppdatera',
    'LBL_USER_LIST' => 'Användarlista',
    'LBL_USERS' => 'Användare',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Söker efter befintliga mail entry...',
    'LBL_VERIFY_PORTAL_NAME' => 'Söker efter befintliga portalnamn...',
    'LBL_VIEW_IMAGE' => 'visa',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Det gick inte att skapa portalanvändaren',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Portalanvändaren har skapats',

    'LNK_ABOUT' => 'Om',
    'LNK_ADVANCED_FILTER' => 'Avancerat filter',
    'LNK_BASIC_FILTER' => 'Snabbfilter',
    'LBL_ADVANCED_SEARCH' => 'Avancerat filter',
    'LBL_QUICK_FILTER' => 'Snabbfilter',
    'LBL_BASIC_FILTER' => 'Grundläggande filter',
    'LBL_QUICK' => 'Snabb',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Visa alla',
    'LNK_CLOSE' => 'Stäng',
    'LBL_MODIFY_CURRENT_FILTER' => 'Ändra nuvarande filter',
    'LNK_SAVED_VIEWS' => 'Layoutalternativ',
    'LNK_DELETE' => 'Ta bort',
    'LNK_EDIT' => 'Redigera',
    'LNK_GET_LATEST' => 'Hämta senaste',
    'LNK_GET_LATEST_TOOLTIP' => 'Ersätt med nyaste versionen',
    'LNK_HELP' => 'Hjälp',
    'LNK_CREATE' => 'Skapa',
    'LNK_LIST_END' => 'Slut',
    'LNK_LIST_NEXT' => 'Nästa',
    'LNK_LIST_PREVIOUS' => 'Föregående',
    'LNK_LIST_RETURN' => 'Återgå till Lista',
    'LNK_LIST_START' => 'Första',
    'LNK_LOAD_SIGNED' => 'Signera',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Ersätt med signerat dokument',
    'LNK_PRINT' => 'Skriv ut',
    'LNK_BACKTOTOP' => 'Till toppen',
    'LNK_REMOVE' => 'Ta bort',
    'LNK_RESUME' => 'Återuppta',
    'LNK_VIEW_CHANGE_LOG' => 'Se ändringslogg',
    'LBL_CHANGE_LOG' => 'Ändringslogg',

    'NTC_CLICK_BACK' => 'Var god klicka på tillbakaknappen i webbläsaren för att åtgärda problemet.',
    'NTC_DATE_FORMAT' => '(åååå-mm-dd)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Är du säker på att du vill radera de valda posterna?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Skicka nästa batch med köade kampanjmeddelanden?',
    'NTC_SNOOZE_CONFIRMATION' => 'Vill du snooza?',
    'NTC_TEMPLATE_IS_USED' => 'Denna mall används i åtminstone en epost marknads post. Är du säker på att du vill ta bort den?',
    'NTC_TEMPLATES_IS_USED' => 'Följande mallar används i email marknadsföringsposter. Vill du verkligen ta bort dem?' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'Vill du ta bort den här posten?',
    'NTC_ABORT_CONFIRMATION' => 'Vill du avbryta?',
    'LBL_EMAIL_MARKETING_NOT_SENT' => 'Statusen för e-postmarknadsföring är inte Skickad och kan inte schemaläggas om',
    'NTC_RESUME_CONFIRMATION' => 'När utskicket återupptas köas misslyckade mottagare på nytt och sändningen fortsätter.',
    'LBL_EMAIL_MARKETING_NOT_PAUSED' => 'Statusen för e-postmarknadsföring är inte Pausad och kan inte återupptas',
    'LBL_CAMPAIGN_PAUSED_THRESHOLD' => 'Kampanjen har pausats —',
    'LBL_CAMPAIGN_PAUSED_DYNAMIC_LABEL' => '{{ fields.email-marketing-pause-reason.value }}',
    'NTC_SCHEDULE_CONFIRMATION' => "När kampanjen är schemalagd börjar utskicket när det schemalagda kördatumet har uppnåtts.",
    'NTC_DELETE_TEST_ENTRIES' => 'Schemaläggning tar bort testposter.',
    'NTC_DELETE_TEST_ENTRIES_CONFIRMATION' => 'Vill du ta bort testposterna?',
    'NTC_PROCEED' => 'Vill du fortsätta?',
    'NTC_UNSCHEDULE_CONFIRMATION' => 'Om schemaläggningen tas bort sätts statusen till "Utkast".',
    'NTC_UNSCHEDULE_CONFIRMATION_OTHER' => 'Utskicket startar inte igen förrän det har schemalagts på nytt.',
    'NTC_DELETE_CONFIRMATION_NUM' => 'Är du säker på att du vill radera',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Är du säker på att du vill uppdatera',
    'NTC_DELETE_SELECTED_RECORDS' => 'valda poster?',
    'NTC_LOGIN_MESSAGE' => 'Ange ditt användarnamn och lösenord.',
    'NTC_NO_ITEMS_DISPLAY' => 'ingen',
    'NTC_REMOVE_CONFIRMATION' => 'Är du säker på att du vill ta bort relationen?',
    'NTC_REQUIRED' => 'Anger obligatoriskt fält',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Välkommen',
    'NTC_YEAR_FORMAT' => '(åååå)',
    'WARN_UNSAVED_CHANGES' => 'Du håller på att stänga denna post utan att spara dina ändringar. Är du säker på att du vill lämna denna post?',
    'ERROR_NO_RECORD' => 'Fel vid hämtande av post. Posten är raderad eller så har du inte behörighet att visa den.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Använd ny e-postmall? (Detta skriver över den aktuella e-posttexten och ämnesfältet)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Varning:</b> Din webbläsarversion stöds inte längre eller du använder en webbläsare som inte stöds. <p></p> Följande webbläsarversioner rekommenderas: <p></p> <ul><li>Internet Explorer 10 (Kompatibilitetsvy stöds inte) <li>Firefox 32,0 <li>Safari 5.1 <li>Chrome 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Varning:</b> Din webbläsare är i IE Kompatibilitetsvyn som inte stöds.',
    'ERROR_TYPE_NOT_VALID' => 'Error. Den här typen är inte godkänd.',
    'ERROR_NO_BEAN' => 'Kunde inte hitta några bönor.',
    'LBL_DUP_MERGE' => 'Hitta kopior',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Hantera prenumerationer',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Hantera prenumerationer för',
    // Ajax status strings
    'LBL_LOADING' => 'Laddar...',
    'LBL_SEARCHING' => 'Söker...',
    'LBL_SAVING_LAYOUT' => 'Sparar layout...',
    'LBL_SAVED_LAYOUT' => 'Layouten har sparats.',
    'LBL_SAVED' => 'Sparat',
    'LBL_SAVING' => 'Sparar',
    'LBL_DISPLAY_COLUMNS' => 'Visa kolumner',
    'LBL_HIDE_COLUMNS' => 'Dölj kolumner',
    'LBL_COLUMNS' => 'Kolumner',
    'LBL_SEARCH_CRITERIA' => 'Sökvillkor',
    'LBL_SAVED_VIEWS' => 'Sparade vyer',
    'LBL_PROCESSING_REQUEST' => 'Bearbetar...',
    'LBL_REQUEST_PROCESSED' => 'Klar',
    'LBL_AJAX_FAILURE' => 'Ajax fel',
    'LBL_MERGE_DUPLICATES' => 'Sammanfoga',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Mina filter',
    'LBL_SEARCH_POPULATE_ONLY' => 'Genomför en sökning genom att använda sökformuläret ovan',
    'LBL_DETAILVIEW' => 'DetailView',
    'LBL_LISTVIEW' => 'ListView',
    'LBL_EDITVIEW' => 'Redigerings vy',
    'LBL_BILLING_STREET' => 'Fakturaadress:',
    'LBL_SHIPPING_STREET' => 'Gata:',
    'LBL_SEARCHFORM' => 'Sökformulär',
    'LBL_SAVED_SEARCH_ERROR' => 'Var god sätt ett namn för denna vy.',
    'LBL_DISPLAY_LOG' => 'Visa logg',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'System',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Session time-out',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Din session är på väg att gå ut om 2 minuter. Var god spara ditt arbete.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Din session har blivit inaktiv.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Möte',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Samtal',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Tid',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Plats',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Beskrivning: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Status: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Relaterad till: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nKlicka på OK för att visa samtalet eller på Avbryt för att avfärda meddelandet.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nKlicka på OK för att visa mötet eller på Avbryt för att avfärda meddelandet.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Aktivitet',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Händelsen har inte angetts.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Platsen har inte angetts.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Startdatumet är inte definierat.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Inga träffar hittades.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Inga resultat hittades... Ändra sökkriterier och försök igen?',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Inga resultat hittades för <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Skapa <item1>som en ny <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'eller ändra dina sökkriterier',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'Du har för närvarande inga poster sparas. <item2> eller <item3> en nu.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Lägg till i mina favoriter',
    'LBL_CREATE_CONTACT' => 'Skapa kontakt',
    'LBL_CREATE_CASE' => 'Skapa ärende',
    'LBL_CREATE_NOTE' => 'Skapa anteckning',
    'LBL_CREATE_OPPORTUNITY' => 'Skapa affär',
    'LBL_SCHEDULE_CALL' => 'Schemalägg samtal',
    'LBL_SCHEDULE_MEETING' => 'Schemalägg möte',
    'LBL_CREATE_TASK' => 'Skapa uppgift',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Generera formulär',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Spara webbformulär',
    'LBL_AVAILABLE_FIELDS' => 'Tillgängliga ält',
    'LBL_FIRST_FORM_COLUMN' => 'Första formuläret kolumn',
    'LBL_SECOND_FORM_COLUMN' => 'Andra formulär kolumnen',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Saknade obligatoriskt fält: Tilldelad till',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Saknade obligatoriskt fält: Relaterad kampanj',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Webbformulär att skapa ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'Att skicka detta formulär kommer att skapa ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Lägg till alla fält',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Återställ alla filter',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Ta bort alla fält',
    'LBL_NEXT_BTN' => 'Nästa',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Endast bilagor i form av bilder kan infogas.',
    'LBL_TRAINING' => 'Communityforum',
    'ERR_MSSQL_DB_CONTEXT' => 'Ändrade databas till',
    'ERR_MSSQL_WARNING' => 'Varning',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Fel: Filen [[file]] saknas.  Omöjligt att skapa, eftersom ingen matchande HTML fil hittades.',
    'ERR_CANNOT_FIND_MODULE' => 'Error: Modulen [module] existerar inte.',
    'LBL_ALT_ADDRESS' => 'Annan adress:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Fel: Det är ett ojämnt antal argument för \'key\' och \'copy\' elementen i displayParams array.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'Allmänt',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Filter',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Endast mina tilldelade objekt',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Rubrik',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Visa rader',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'Du har nått det maximala antalet SuiteCRM Dashlets din administratör har satt. Ta bort en SuiteCRM Dashlet för att lägga till mer.',
    'LBL_ADDING_DASHLET' => 'Lägg till dashlet...',
    'LBL_ADDED_DASHLET' => 'SuiteCRM Dashlet tillaggd',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Är du säker på att du vill ta bort den här Dashleten?',
    'LBL_REMOVING_DASHLET' => 'Ta bort dashlet...',
    'LBL_REMOVED_DASHLET' => 'SuiteCRM Dashlet removed',
    'LBL_MAX_DASHLET_COLUMNS' => "Högst %s kolumner kan visas.",
    'LBL_RETRIEVING_XML_DATA' => "Det uppstod ett problem när XML-data hämtades:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Laddar sidan, var god vänta...',

    'LBL_RELOAD_PAGE' => 'Vänligen <a href="javascript: window.location.reload()"> Ladda om fönstret</a> om du vill använda denna SuiteCRM Dashlet.',
    'LBL_ADD_DASHLETS' => 'Lägg till dashlet',
    'LBL_CLOSE_DASHLETS' => 'Stäng',
    'LBL_OPTIONS' => 'Alternativ',
    'LBL_1_COLUMN' => '1 kolumn',
    'LBL_2_COLUMN' => '2 kolumner',
    'LBL_3_COLUMN' => '3 kolumner',
    'LBL_PAGE_NAME' => 'Sidnamn',

    'LBL_SEARCH_RESULTS' => 'Sökresultat',
    'LBL_SEARCH_MODULES' => 'Moduler',
    'LBL_SEARCH_TOOLS' => 'Verktyg',
    'LBL_SEARCH_HELP_TITLE' => 'Söktips',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Ingen bild',

    'LBL_MODULE' => 'Modul',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Kopiera adress från vänster:',
    'LBL_SAVE_AND_CONTINUE' => 'Spara och fortsätt',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Flervalsboxar</strong></p><ul><li>Klicka på värdena för att välja ett attrbut.</li><li>Ctrl-klick för att välja fler. Mac användare, använd CMD-klick.</li><li>För att välja alla värden mellan två attribut,  klicka på värdet håll sedan nere shift för att slutligen klicka på det sista värdet.</li></ul><p><strong>Advancerad Sökning & Utseende</strong><br><br>Genom att använda alternativet<b>Sparade Sökningar</b>, har du möjlighet att spara en uppsättning sökparametrar tillsammans med ett anpassat utseende av Listvyn, för att framöver snabbt och enkelt kunna utföra den aktuella sökningen. Du har möjlighet att spara ett valfritt antal sökningar tillsammans med anpassade Listvyer. Alla sparade sökningar finns tillgängliga vid namn i listan för Sparade Sökningar, med den sista använda sökningar tillgänglig överst i listan.<br><br>För att anpassa utseendet av Listvyn, använd boxarna Dölj Kolumner, samt Visa Kolumner, för att välja de kolumner som skall visas tillsammans med dina sökresultat. Som exempel har du möjlighet att visa eller dölja detaljer, så som objektets namn, tilldelad användare, eller tilldelat team. För att lägga till en kolumn i Listvyn, välj det önskade fältet i listan Dölj Kolumner och klicka sedan på vänsterpilen för att flytta kolumnen över till listan Visa Kolumner. För att ta bort en kolumn ur Listvyn, välj aktuell kolumn i listan Visa Kolumner och använd sedan högerpilen för att flytta över den till listan Dölj Kolumner.<br><br>Om du väljer att spara inställningarna för utseendet kommer de att kunna visas i framtiden tillsammans med det aktuella sökresultatet..<br><br>För att spara och uppdatera en sökning och/eller utseende:<ol><li>Skriv ett namn för sökresultatet i fältet <b>Spara sökning som</b> och klicka därefter på <b>Spara</b>. Namnet för sökningen visas nu i den närliggande listan över Sparade Sökningar bredvid knappen <b>Rensa</b>.</li><li>För att visa en sparad sökning, välj den från listan Sparade Sökningar. Sökresultatet kommer då att visas i Listvyn.</li><li>För att uppdara inställningarna för en sparad sökning, välj den önskade sökningen från listan, ändra önskade parametrar och/eller utseende och klicka sedan på <b>Uppdatera</b> bredvid <b>Modifiera Aktuell Sökning</b>.</li><li>För att ta bort en sparad sökning, välj från listan Sparade Sökningar och klicka sedan på <b>Ta Bort</b> bredvid <b>Modifiera Aktuell Sökning</b>, och sedan på <b>OK</b>  för att bekräfta borttagningen.</li></ol>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Error: Query limit för $limit är överskriden för $module modul.',
    'ERROR_NOTIFY_OVERRIDE' => 'Error: ResourceObserver->notify() måste överskuggas.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Error: Kunde inte skapa monitor för metadatafilen är tom eller filen finns inte.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Error: Det finns ingen monitor konfigurerad för det efterfrågade namnet',
    'ERR_UNDEFINED_METRIC' => 'Error: Kan inte sätta värde på odefinerade metrics',
    'ERR_STORE_FILE_MISSING' => 'Error: Kan inte hitta Store implementationsfil',

    'LBL_MONITOR_ID' => 'Monitor ID',
    'LBL_USER_ID' => 'Användar ID',
    'LBL_MODULE_NAME' => 'Modulnamn',
    'LBL_ITEM_ID' => 'Sak Id',
    'LBL_ITEM_SUMMARY' => 'Sak-sammanfattning',
    'LBL_ACTION' => 'Handling',
    'LBL_SESSION_ID' => 'Session',
    'LBL_BREADCRUMBSTACK_CREATED' => '"BreadCrumbStack" skapad för användarid {0}',
    'LBL_VISIBLE' => 'Post synlig of Last Action',
    'LBL_DATE_LAST_ACTION' => 'Datum för senaste aktivitet',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'är inte före',
    'MSG_IS_MORE_THAN' => 'är mer än',
    'MSG_SHOULD_BE' => 'ska vara',
    'MSG_OR_GREATER' => 'eller större',

    'LBL_LIST' => 'Lista',
    'LBL_CREATE_BUG' => 'Skapa bugg',

    'LBL_OBJECT_IMAGE' => 'objektbild',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Välj datum',

    'LBL_VALIDATE_RANGE' => 'är inte inom angivet intervall',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Välj både en start- och slutdatum datumintervall',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Välj både en start- och slutdatum datumintervall',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'Alla',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Fel: List parametrarna stämmer inte överens med resultat listan.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Fel: Inga kopplingar för modul.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Fel: Kan ej hämta data för {0] "connector". Servicen är antingen inte tillgänglig eller konfigurationsinställningarna är felaktiga. "Connector" fel meddelande: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'För en optimal upplevelse använd IIS/FastCGI sapi, sätt fastcgi.loggin till 0 i din php.ini fil.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Namn',
    'LBL_COLLECTION_PRIMARY' => 'Primär',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Tomt obligatoriskt fält',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Tilldelad till',
    'LBL_DESCRIPTION' => 'Beskrivning',

    'LBL_YESTERDAY' => 'Igår',
    'LBL_TODAY' => 'idag',
    'LBL_TOMORROW' => 'i morgon',
    'LBL_NEXT_WEEK' => 'nästa vecka',
    'LBL_NEXT_MONDAY' => 'nästa måndag',
    'LBL_NEXT_FRIDAY' => 'nästa fredag',
    'LBL_TWO_WEEKS' => 'två veckor',
    'LBL_NEXT_MONTH' => 'nästa månad',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'första dagen nästa månad',
    'LBL_THREE_MONTHS' => 'tre månader',
    'LBL_SIXMONTHS' => 'sex månader',
    'LBL_NEXT_YEAR' => 'nästa år',

    //Datetimecombo fields
    'LBL_HOURS' => 'Timmar',
    'LBL_MINUTES' => 'Minuter',
    'LBL_MERIDIEM' => 'Meridiem',
    'LBL_DATE' => 'Datum',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Uppdatera automatiskt',

    'LBL_DURATION_DAY' => 'dag',
    'LBL_DURATION_HOUR' => 'timme',
    'LBL_DURATION_MINUTE' => 'minut',
    'LBL_DURATION_DAYS' => 'dagar',
    'LBL_DURATION_HOURS' => 'Varaktighet timmar',
    'LBL_DURATION_MINUTES' => 'Varaktighet minuter',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Välj månad',
    'LBL_ENTER_YEAR' => 'Ange år',
    'LBL_ENTER_VALID_YEAR' => 'Skriv in ett giltig år',

    //File write error label
    'ERR_FILE_WRITE' => 'Fel: Kunde inte skriva filen {0}.  Kontrollera systemet och webbserver-behörigheter.',
    'ERR_FILE_NOT_FOUND' => 'Fel: Kunde inte ladda filen {0}.  Kontrollera systemet och webbserver-behörigheter.',

    'LBL_AND' => 'a',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Fil finns på extern källa',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Säkerhet',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
"Detta är en exempelfil för importering som ger ett exempel på de förväntade innehållet i en fil som är redo för import." 
"Filen är en kommaseparerad CSV-fil, med dubbla citattecken som fältavgränsare." 

"Rubrikraden är den översta raden i filen och etiketterna finns fält som du vill se dem i programmet." 
"Dessa etiketter används för matchning av data i filen till fält i programmet." 

"OBS: databasnamn kan också användas i rubrikraden. Detta är användbart när du använder phpMyAdmin eller något annat databas för att tillhandahålla en exporterade listan av data som ska importeras." 
"Kolumnordning är inte kritisk som importprocessen matchar data i lämpliga fält baserat på rubrikraden." 

"Om du vill använda den här filen som en mall, gör följande:" 
"1. Ta bort raderna med exempeldata" 
"2. Ta bort hjälptexten som du läser just nu"
"3. Mata in din egna data i lämpliga rader och kolumner"
"4. Spara filen på datorn"
"5. Klicka på alternativet Import från åtgärder-menyn i programmet och välj filen att ladda upp"   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Inga aktuella meddelanden',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Det gick inte att markera aviseringarna som lästa',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Det gick inte att hämta värdet',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Det gick inte att uppdatera mallvariablerna',
    'LBL_ALT_SORT_DESC' => 'Sorterad fallande',
    'LBL_ALT_SORT_ASC' => 'Sorterad stigande',
    'LBL_ALT_SORT' => 'Sortera',
    'LBL_ALT_SHOW_OPTIONS' => 'Visa alternativ',
    'LBL_ALT_HIDE_OPTIONS' => 'Dölj Alternativ',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Flytta markerade poster till listan till vänster',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Flytta markerade poster till listan till höger',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Flytta upp markerad poster i den sorterade listan',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Flytta ner markerad poster i den sorterade listan',
    'LBL_ALT_INFO' => 'Information',
    'MSG_DUPLICATE' => '{0} posten du håller på att skapa kan vara en dubblett av en {0}-post som redan finns. {1} poster med liknande namn är listade nedan. <br>Klicka på skapa {1} att fortsätta att skapa denna nya {0}, eller Välj en befintlig {0} som anges nedan.',
    'MSG_SHOW_DUPLICATES' => '{0} posten du håller på att skapa kan vara en dubblett av en {0} post som redan finns. {1} poster med liknande namn är listade nedan.  Klicka på Spara om du vill fortsätta skapa den här nya {0}, eller klicka på Avbryt för att återgå till modulen utan att skapa {0}.',
    'LBL_EMAIL_TITLE' => 'e-postadress',
    'LBL_EMAIL_OPT_TITLE' => 'välj bort e-postadress',
    'LBL_EMAIL_INV_TITLE' => 'ogiltig e-postadress',
    'LBL_EMAIL_PRIM_TITLE' => 'Gör till primär e-postadress',
    'LBL_SELECT_ALL_TITLE' => 'Välj alla',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Välj denna rad',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'FEL: Ett fel uppstod under uppladdning. Felkod: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'FEL: Ett fel uppstod under uppladdning. Felkod: {0} - {1}. uppladdningsfunktionens max storlek är {2} ',
    'UPLOAD_ERROR_HOME_TEXT' => 'FEL: Det uppstod ett fel under din uppladdning, kontakta administratören för hjälp.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Uppladdningen ({0} bytes) överskred tillåten maximal storlek: {1} byte',
    'UPLOAD_REQUEST_ERROR' => 'Ett fel har uppstått. Ladda om din sida och försök igen.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'Redigera',
    'LBL_EDIT_BUTTON_TITLE' => 'Redigera',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Duplicera',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Duplicera',
    'LBL_DISABLE_USER_2FA' => 'Inaktivera tvåfaktorsautentisering',
    'LBL_DELETE_BUTTON_KEY' => 'd',
    'LBL_DELETE_BUTTON_LABEL' => 'Ta bort',
    'LBL_DELETE_BUTTON_TITLE' => 'Ta bort',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Massåtgärd',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Handling',
    'LBL_TOO_FEW_SELECTED' => 'Ogiltigt antal poster valda. Du måste välja minst {min} poster.',
    'LBL_TOO_MANY_SELECTED' => 'Ogiltigt antal poster valda. Du måste välja maximalt {max} poster.',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'Det går inte att välja alla. Välj enstaka.',
    'LBL_MISSING_HANDLER_DATA' => 'Oväntat fel. Data från massåtgärder saknas i svaret',
    'LBL_MISSING_HANDLER' => 'Oväntat fel. Ingen hanterare definierad för vald massåtgärd',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'Oväntat fel. Åtgärdsrutt saknas i massåtgärd',
    'LBL_ACTION_ERROR' => 'Oväntat fel vid anrop av åtgärd',
    'LBL_BULK_ACTION_ERROR' => 'Oväntat fel vid anrop av massåtgärd',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'Post(er) har raderats',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'Är du säker på att du vill uppdatera alla markerade poster?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'Alla poster har uppdaterats',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'Delvis lyckad. Vissa poster uppdaterades inte. Kontrollera loggen',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'Inga fält att uppdatera',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'Inga poster att uppdatera',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_ACLS' => 'Otillräcklig behörighet, Spara åtgärd tillåts inte',
    'LBL_UNEXPECTED_ERROR' => 'Oväntat fel. Ingen möjlighet att utföra åtgärd.',
    'LBL_RECORD_DELETE_SUCCESS' => 'Posten har raderats',
    'LBL_RECORD_DELETE_ALL_SUCCESS' => 'Posterna har tagits bort',
    'LBL_RECORD_SNOOZE_SUCCESS' => 'Aviseringen har snoozats',
    'LBL_ERROR_SAVING' => 'Ett fel uppstod när posten skulle sparas',
    'LBL_SAVE_BUTTON_KEY' => 'a',
    'LBL_SAVE_BUTTON_LABEL' => 'Spara',
    'LBL_NEW_EM_SURVEY' => 'Ny e-post för enkät',
    'LBL_NEW_EM_TRANSACTIONAL' => 'Ny transaktionell e-post',
    'LBL_NEW_EM_MARKETING' => 'Ny marknadsförings-e-post',
    'LBL_NEW_SURVEY' => 'Ny enkät',
    'LBL_WEB_TO_LEAD' => 'Nytt webb-till-person-formulär',
    'LBL_TYPE' => 'Typ',
    'LBL_DATE_START' => 'Startdatum',
    'LBL_SEND_DATE' => 'Skickdatum',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Schema',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Det går inte att ta bort schemaläggningen eftersom den inte är schemalagd',
    'LBL_SAVE_BUTTON_TITLE' => 'Spara',
    'LBL_SAVE_CONTINUE_LABEL' => 'Spara och fortsätt',
    'LBL_CANCEL_BUTTON_KEY' => 'l',
    'LBL_CANCEL_BUTTON_LABEL' => 'Avbryt',
    'LBL_CANCEL_BUTTON_TITLE' => 'Avbryt',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Årlig intäkt per konto',
    'PIPELINE_BY_SALES_STAGE' => 'Pipeline efter försäljningsfas',
    'LEADS_BY_SOURCE' => 'Leads per källa',
    'LEADS_BY_STATUS' => 'Leads per status',
    'ACCOUNT_TYPES_PER_MONTH' => 'Nya konton per månad',

    'ERR_CONNECTOR_NOT_ARRAY' => 'array {0} är felaktigt definierad eller är tom och inte kunde användas.',
    'ERR_SUHOSIN' => 'Strömmning (streaming) blockeras av Suhosin, Lägg till &quot;ladda upp &quot; till suhosin.executor.include.whitelist (se suitecrm.log för mer information)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Ogiltigt svar från servern',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Offert',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Försäljningspriset',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Manuellt',
        '5' => 'Var 5:e minut',
        '15' => 'Var 15:e minut',
        '30' => 'Var 30:e minut',
        '60' => 'Varje timme',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'En påminnelse är tom eller felaktig.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Påminnelse har varken en popup- eller e-post.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Ingen deltagare för påminnelse.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Påminnelse inkluderar inte alla inbjudna, vill du ta bort påminnelsen?',
    'LBL_DELETE_REMINDER' => 'Radera påminnelse',
    'LBL_OK' => 'Ok',
    'LBL_PROCEED' => 'Fortsätt',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Välj kolumner',
    'LBL_COLUMN_CHOOSER' => 'Kolumnväljare',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Spara ändringar',
    'LBL_DISPLAYED' => 'Visas',
    'LBL_HIDDEN' => 'Dold',
    'ERR_EMPTY_COLUMNS_LIST' => 'Åtminstone en del krävs',

    'LBL_FILTER_HEADER_TITLE' => 'Filter',

    'LBL_CATEGORY' => 'Kategori',
    'LBL_LIST_CATEGORY' => 'Kategori',
    'ERR_FACTOR_TPL_INVALID' => 'Autentiseringsmeddelandet är ogiltigt, kontakta din administratör.',
    'LBL_SUBTHEMES' => 'Stil',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Gryning',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Dag',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Skymning',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Natt',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Mitt på dagen',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Bortse från utkast till',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Den här åtgärden tar bort detta mail, vill du fortsätta?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Lämna dialogrutan',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'Genom att lämna dialogrutan kommer all information att förloras, vill du fortsätta?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Tillämpa en e-postmall',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Detta kommer att skriva över mejlets text och ämnesområden, vill du fortsätta?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Bekräfta anmälan',
    'LBL_OPT_IN_TITLE' => 'Anmäl dig',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Anmälan datum',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Anmälan skickad datum',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Anmälan misslyckades datum',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Bekräftelsekod',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Anmälningsmallen är inte konfigurerad. Ställ in i e-postinställningar.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Anmälan ska vara relaterat till någon av konto/kontakt/lead/mål',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Denna grupp går inte att ärva från',
    'LBL_PRIMARY_GROUP' => "Primär grupp",

    // footer
    'LBL_SUITE_TOP' => 'Tillbaka till toppen',
    'LBL_SUITE_SUPERCHARGED' => 'Med stöd av SuiteCRM',
    'LBL_SUITE_POWERED_BY' => 'Powered By SugarCRM',
    'LBL_SUITE_DESC1' => 'SuiteCRM har utvecklats och sammanställts av <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. Programmet tillhandahålls I BEFINTLIGT SKICK, utan garanti. Licensierat under AGPLv3.',
    'LBL_SUITE_DESC2' => 'Detta program är fri programvara; Du kan vidaredistribuera det och/eller modifiera det enligt villkoren i GNU Affero General Public License version 3 som publicerats av Free Software Foundation, inklusive ytterligare tillstånd som anges i rubriken källkod.',
    'LBL_SUITE_DESC3' => 'SuiteCRM är ett varumärke som tillhör SuiteCRM Ltd. Alla andra företags- och produktnamn kan vara varumärken som tillhör respektive företag.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Återställ lösenord',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Skicka anmälningsbekräftelse',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Bekräfta anmälan för konto/kontakt/lead/prospekt',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Utskick av bekräftelsemeddelanden för samtycke är inaktiverade. Aktivera alternativet för bekräftat samtycke i e-postinställningarna eller kontakta din administratör.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Det går inte att skicka ett bekräftelsemeddelande för samtycke eftersom kontakten saknar primär e-postadress.',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'E-postmeddelandet skickades inte',
    'LBL_CONFIRM_EMAIL_SENT' => 'E-postmeddelandet skickades',

    'LBL_SEND_TEST_EMAIL' => 'Skicka testmeddelande',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Välj de e-postadresser, användare och/eller mållistor som meddelandet ska skickas till.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'E-postmeddelandet har skickats',
    'LBL_PROSPECT_LIST_NAME' => 'Mållistor',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'VISADE',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'DOLDA',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Stäng',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'Spara ändringar',
    'LBL_COLUMN_SELECTOR_MODAL_TITLE' => 'Välj kolumner',

    // Two-Factor Authentication
    'LBL_ENTER_AUTH_APP_2FA_CODE' => 'Ange verifieringskoden från autentiseringsappen',
    'LBL_ENABLE_2FA_LABEL' => 'Aktivera tvåfaktorsautentisering',
    'LBL_BACKUP_CODES' => 'Återställnings-/reservkoder',
    'LBL_BACKUP_CODES_INFO' => 'Reservkoder är engångskoder som kan användas när du inte kan verifiera dig med autentiseringsappen.',
    'LBL_BACKUP_CODES_WARN' => ' VARNING: Koderna genereras bara en gång. Kopiera dem INNAN du verifierar, eftersom de inte visas igen.',
    'LBL_PROBLEMS_GENERATING_CODE' => 'Problem med att generera koden?',
    'LBL_BACKUP_CODES_FALLBACK_INSTRUCTIONS' => 'Använd en av reservkoderna (den upphör att gälla efter användning)',
    'LBL_OTP_SETUP' => 'Använd en OTP-autentiserare (engångslösenord) på mobilen eller datorn för att aktivera 2FA (tvåfaktorsautentisering)',
    'LBL_QR_CODE_HELP' => "Hämta en autentiseringsapp om du inte redan har gjort det, till exempel FreeOTP eller Google Authenticator. Använd appen för att skanna QR-koden.",
    'LBL_USE_SECRET' => "Går det inte att skanna QR-koden?",
    'LBL_USE_SECRET_DESC' => "Om du inte kan skanna QR-koden anger du den hemliga nyckeln nedan manuellt i autentiseringsappen.",
    'LBL_HIDE_SECRET' => "Dölj TOTP-hemlighet",
    'LBL_2FA_LOGIN_CANCEL' => 'Tvåfaktorsautentisering har avbrutits',

    'LBL_FACTOR_AUTH_DISABLE' => 'Tvåfaktorsautentisering har inaktiverats',
    'LBL_FACTOR_AUTH_SUCCESS' => 'Tvåfaktorsautentisering lyckades',
    'LBL_FACTOR_AUTH_FAIL' => "Tvåfaktorsautentisering misslyckades. Försök igen.",
    'LBL_FACTOR_AUTH_TOO_MANY_ATTEMPTS' => 'För många felaktiga koder. Försök igen senare.',

    'LBL_VERIFY_2FA' => 'Verifiera kod',
    'LBL_TWO_FACTOR_AUTH' => 'Tvåfaktorsautentisering',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD' => 'Autentiseringsapp',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD_DESCRIPTION' => 'Använd en autentiseringsapp för att generera koder för tvåfaktorsautentisering när du uppmanas',
    'LBL_ENABLE' => 'Aktivera',
    'LBL_ENABLED' => 'Aktiverad',
    'LBL_DISABLE' => 'Inaktivera',
    'LBL_GENERATED' => 'Genererad',
    'LBL_REGENERATE_CODES' => 'Generera på nytt',
    'LBL_REGENERATED_BACKUP_CODES' => 'Reservkoderna har genererats på nytt'

);

$app_list_strings['moduleList']['Library'] = 'Bibliotek';
$app_list_strings['moduleList']['EmailAddresses'] = 'E-postadress';
$app_list_strings['project_priority_default'] = 'Medel';
$app_list_strings['project_priority_options'] = array(
    'High' => 'Hög',
    'Medium' => 'Medel',
    'Low' => 'Låg',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Samtycke',
    'contract' => 'Kontrakt',
    'legal_obligation' => 'Rättslig skyldighet',
    'protection_of_interest' => 'Skydda intresse',
    'public_interest' => 'Allmänintresse',
    'legitimate_interest' => 'Berättigat intresse',
    'withdrawn' => 'Återkallad',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Hemsida',
    'phone' => 'Telefon',
    'given_to_user' => 'Givits till användaren',
    'email' => 'E-post',
    'third_party' => 'Tredje Part',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Kunskapsbas';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'FÖRENADE ARABEMIRATEN',
    'ADEN' => 'JEMEN',
    'AFGHANISTAN' => 'Afghanistan',
    'ALBANIA' => 'ALBANIEN',
    'ALGERIA' => 'ALGERIET',
    'AMERICAN SAMOA' => 'AMERIKANSKA SAMOA',
    'ANDORRA' => 'ANDORRA',
    'ANGOLA' => 'ANGOLA',
    'ANTARCTICA' => 'ANTARKTIK',
    'ANTIGUA' => 'ANTIGUA',
    'ARGENTINA' => 'Argentina',
    'ARMENIA' => 'ARMENIEN',
    'ARUBA' => 'ARUBA',
    'AUSTRALIA' => 'AUSTRALIEN',
    'AUSTRIA' => 'ÖSTERRIKE',
    'AZERBAIJAN' => 'Azerbajdzjan',
    'BAHAMAS' => 'BAHAMAS',
    'BAHRAIN' => 'Bahrain',
    'BANGLADESH' => 'BANGLADESH',
    'BARBADOS' => 'BARBADOS',
    'BELARUS' => 'VITRYSSLAND',
    'BELGIUM' => 'BELGIEN',
    'BELIZE' => 'Belize',
    'BENIN' => 'BENIN',
    'BERMUDA' => 'BERMUDASÖARNA',
    'BHUTAN' => 'BHUTAN',
    'BOLIVIA' => 'BOLIVIA',
    'BOSNIA' => 'BOSNIEN',
    'BOTSWANA' => 'BOTSWANA',
    'BOUVET ISLAND' => 'BOUVETÖN',
    'BRAZIL' => 'BRASILIEN',
    'BRITISH ANTARCTICA TERRITORY' => 'BRITTISKA ANTARKTISKA TERRITORIET',
    'BRITISH INDIAN OCEAN TERRITORY' => 'BRITTISKA INDISKA OCEAN TERRITORIET',
    'BRITISH VIRGIN ISLANDS' => 'BRITTISKA VIRGIN ISLANDS',
    'BRITISH WEST INDIES' => 'BRITTISKA VÄST INDIEN',
    'BRUNEI' => 'BRUNEI',
    'BULGARIA' => 'BULGARIEN',
    'BURKINA FASO' => 'BURKINA FASO',
    'BURUNDI' => 'BURUNDI',
    'CAMBODIA' => 'KAMBODJA',
    'CAMEROON' => 'KAMERUN',
    'CANADA' => 'KANADA',
    'CANAL ZONE' => 'KANALZONEN',
    'CANARY ISLAND' => 'KANARIEÖARNA',
    'CAPE VERDI ISLANDS' => 'KAP VERDI ÖARNA',
    'CAYMAN ISLANDS' => 'CAYMANÖARNA',
    'CHAD' => 'TCHAD',
    'CHANNEL ISLAND UK' => 'CHANNEL ISLAND UK',
    'CHILE' => 'CHILE',
    'CHINA' => 'KINA',
    'CHRISTMAS ISLAND' => 'JULÖN',
    'COCOS (KEELING) ISLAND' => 'COCOS (KEELING) Ö',
    'COLOMBIA' => 'COLOMBIA',
    'COMORO ISLANDS' => 'KOMORERNA',
    'CONGO' => 'KONGO',
    'CONGO KINSHASA' => 'KONGO KINSHASA',
    'COOK ISLANDS' => 'COOKÖARNA',
    'COSTA RICA' => 'COSTA RICA',
    'CROATIA' => 'KROATIEN',
    'CUBA' => 'KUBA',
    'CURACAO' => 'CURACAO',
    'CYPRUS' => 'CYPERN',
    'CZECH REPUBLIC' => 'TJECKIEN',
    'DAHOMEY' => 'DAHOME',
    'DENMARK' => 'DANMARK',
    'DJIBOUTI' => 'DJIBOUTI',
    'DOMINICA' => 'DOMINICA',
    'DOMINICAN REPUBLIC' => 'DOMINIKANSKA REPUBLIKEN',
    'DUBAI' => 'DUBAI',
    'ECUADOR' => 'ECUADOR',
    'EGYPT' => 'EGYPTEN',
    'EL SALVADOR' => 'EL SALVADOR',
    'EQUATORIAL GUINEA' => 'NYA GUINEA',
    'ESTONIA' => 'ESTLAND',
    'ETHIOPIA' => 'ETIOPIEN',
    'FAEROE ISLANDS' => 'FÄRÖARNA',
    'FALKLAND ISLANDS' => 'FALKLANDS ÖARNA',
    'FIJI' => 'FIJI',
    'FINLAND' => 'FINLAND',
    'FRANCE' => 'FRANKRIKE',
    'FRENCH GUIANA' => 'FRANSKA GUINEA',
    'FRENCH POLYNESIA' => 'FRANSKA POLYNESIEN',
    'GABON' => 'GABON',
    'GAMBIA' => 'GAMBIA',
    'GEORGIA' => 'GEORGIEN',
    'GERMANY' => 'TYSKLAND',
    'GHANA' => 'GHANA',
    'GIBRALTAR' => 'GIBRALTAR',
    'GREECE' => 'GREKLAND',
    'GREENLAND' => 'GRÖNLAND',
    'GUADELOUPE' => 'GUADELOUPE',
    'GUAM' => 'GUAM',
    'GUATEMALA' => 'GUATEMALA',
    'GUINEA' => 'GUINEA',
    'GUYANA' => 'GUYANA',
    'HAITI' => 'HAITI',
    'HONDURAS' => 'HONDURAS',
    'HONG KONG' => 'HONG KONG',
    'HUNGARY' => 'UNGERN',
    'ICELAND' => 'ISLAND',
    'IFNI' => 'IFNI',
    'INDIA' => 'INDIEN',
    'INDONESIA' => 'INDONESIEN',
    'IRAN' => 'IRAN',
    'IRAQ' => 'IRAK',
    'IRELAND' => 'IRLAND',
    'ISRAEL' => 'ISRAEL',
    'ITALY' => 'ITALIEN',
    'IVORY COAST' => 'ELFENBENSKUSTEN',
    'JAMAICA' => 'JAMAICA',
    'JAPAN' => 'JAPAN',
    'JORDAN' => 'JORDANIEN',
    'KAZAKHSTAN' => 'KAZAKHSTAN',
    'KENYA' => 'KENYA',
    'KOREA' => 'KOREA',
    'KOREA, SOUTH' => 'SYD KOREA',
    'KUWAIT' => 'KUWAIT',
    'KYRGYZSTAN' => 'KIRGIZTAN',
    'LAOS' => 'LAOS',
    'LATVIA' => 'LETTLAND',
    'LEBANON' => 'LIBANON',
    'LEEWARD ISLANDS' => 'LEEWARD ISLANDS',
    'LESOTHO' => 'LESOTHO',
    'LIBYA' => 'LIBYEN',
    'LIECHTENSTEIN' => 'LIECHTENSTEIN',
    'LITHUANIA' => 'LITAUEN',
    'LUXEMBOURG' => 'LUXEMBURG',
    'MACAO' => 'MACAO',
    'MACEDONIA' => 'MAKEKONIEN',
    'MADAGASCAR' => 'MADAGASKAR',
    'MALAWI' => 'MALAWI',
    'MALAYSIA' => 'MALAYSIA',
    'MALDIVES' => 'MALDIVERNA',
    'MALI' => 'MALI',
    'MALTA' => 'MALTA',
    'MARTINIQUE' => 'MARTINIQUE',
    'MAURITANIA' => 'MAURETANIEN',
    'MAURITIUS' => 'MAURITIUS',
    'MELANESIA' => 'MELANESIEN',
    'MEXICO' => 'Mexico',
    'MOLDOVIA' => 'MOLDAVIEN',
    'MONACO' => 'MONACO',
    'MONGOLIA' => 'MONGOLIET',
    'MOROCCO' => 'Marocko',
    'MOZAMBIQUE' => 'MOÇAMBIQUE',
    'MYANAMAR' => 'MYANAMAR',
    'NAMIBIA' => 'NAMIBIA',
    'NEPAL' => 'Nepal',
    'NETHERLANDS' => 'NEDERLÄNDERNA',
    'NETHERLANDS ANTILLES' => 'NEDERLÄNDERNA ANTILLES',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'NEDERLÄNDSKA ANTILLERNA NEUTRAL ZON',
    'NEW CALADONIA' => 'NYA KALEDONIEN',
    'NEW HEBRIDES' => 'NYA HEBRIDERNA',
    'NEW ZEALAND' => 'NYA ZEELAND',
    'NICARAGUA' => 'Nicaragua',
    'NIGER' => 'NIGER',
    'NIGERIA' => 'NIGERIEN',
    'NORFOLK ISLAND' => 'NORFOLKÖN',
    'NORWAY' => 'NORGE',
    'OMAN' => 'OMAN',
    'OTHER' => 'ANNAT',
    'PACIFIC ISLAND' => 'STILLAHAVSÖARNA',
    'PAKISTAN' => 'PAKISTAN',
    'PANAMA' => 'PANAMA',
    'PAPUA NEW GUINEA' => 'PAPUA NYA GUINEA',
    'PARAGUAY' => 'Paraguay',
    'PERU' => 'Peru',
    'PHILIPPINES' => 'FILIPPINERNA',
    'POLAND' => 'POLEN',
    'PORTUGAL' => 'Portugal',
    'PORTUGUESE TIMOR' => 'ÖSTTIMOR',
    'PUERTO RICO' => 'PUERTO RICO',
    'QATAR' => 'Qatar',
    'REPUBLIC OF BELARUS' => 'VITRYSSLAND',
    'REPUBLIC OF SOUTH AFRICA' => 'REPUBLIKEN SYDAFRIKA',
    'REUNION' => 'REUNION',
    'ROMANIA' => 'RUMÄNIEN',
    'RUSSIA' => 'RYSSLAND',
    'RWANDA' => 'RWANDA',
    'RYUKYU ISLANDS' => 'RYUKYUÖARNA',
    'SABAH' => 'SABAH',
    'SAN MARINO' => 'SAN MARINO',
    'SAUDI ARABIA' => 'SAUDI ARABIEN',
    'SENEGAL' => 'SENEGAL',
    'SERBIA' => 'SERBIEN',
    'SEYCHELLES' => 'SEYCHELLERNA',
    'SIERRA LEONE' => 'SIERRA LEONE',
    'SINGAPORE' => 'Singapore',
    'SLOVAKIA' => 'SLOVAKIEN',
    'SLOVENIA' => 'SLOVENIEN',
    'SOMALILIAND' => 'SOMALILIAND',
    'SOUTH AFRICA' => 'SYD AFRIKA',
    'SOUTH YEMEN' => 'SÖDRA YEMEN',
    'SPAIN' => 'SPAINIEN',
    'SPANISH SAHARA' => 'SPANSKA SAHARA',
    'SRI LANKA' => 'SRI LANKA',
    'ST. KITTS AND NEVIS' => 'ST KITTS OCH NEVIS',
    'ST. LUCIA' => 'ST. LUCIA',
    'SUDAN' => 'SUDAN',
    'SURINAM' => 'SURINAM',
    'SW AFRICA' => 'SW AFRIKA',
    'SWAZILAND' => 'SWAZILAND',
    'SWEDEN' => 'SVERIGE',
    'SWITZERLAND' => 'SCHWEIZ',
    'SYRIA' => 'Syrien',
    'TAIWAN' => 'Taiwan',
    'TAJIKISTAN' => 'TADZJIKISTAN',
    'TANZANIA' => 'TANZANIA',
    'THAILAND' => 'Thailand',
    'TONGA' => 'TONGA',
    'TRINIDAD' => 'TRINIDAD',
    'TUNISIA' => 'Tunisien',
    'TURKEY' => 'TURKIET',
    'UGANDA' => 'UGANDA',
    'UKRAINE' => 'UKRAINA',
    'UNITED ARAB EMIRATES' => 'FÖRENADE ARABEMIRATEN',
    'UNITED KINGDOM' => 'STORBRITANNIEN',
    'URUGUAY' => 'Uruguay',
    'US PACIFIC ISLAND' => 'USA STILLHAVSÖARNA',
    'US VIRGIN ISLANDS' => 'AMERIKANSKA JUNGFRUÖARNA',
    'USA' => 'USA',
    'UZBEKISTAN' => 'Uzbekistan',
    'VANUATU' => 'VANUATU',
    'VATICAN CITY' => 'VATIKANSTATEN',
    'VENEZUELA' => 'Venezuela',
    'VIETNAM' => 'VIETNAM',
    'WAKE ISLAND' => 'WAKE ISLAND',
    'WEST INDIES' => 'VÄSTINDIEN',
    'WESTERN SAHARA' => 'VÄSTSAHARA',
    'YEMEN' => 'Jemen',
    'ZAIRE' => 'ZAIRE',
    'ZAMBIA' => 'ZAMBIA',
    'ZIMBABWE' => 'Zimbabwe',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'BIG-5 (Taiwan och Hong Kong)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS kyrilliska)',
    'CP1252' => 'CP1252 (MS Västeuropeiska & U.S.)',
    'EUC-CN' => 'EUC-CN (förenklad kinesiska GB2312)',
    'EUC-JP' => 'EUC-JP (Unix japanska)',
    'EUC-KR' => 'EUC-KR (koreanska)',
    'EUC-TW' => 'EUC-TW (taiwanesiska)',
    'ISO-2022-JP' => 'ISO-2022-JP (japanska)',
    'ISO-2022-KR' => 'ISO-2022-KR (koreanska)',
    'ISO-8859-1' => 'ISO-8859-1 (västeuropeisk och amerikansk)',
    'ISO-8859-2' => 'ISO-8859-2 (centrala och östra Europeiska)',
    'ISO-8859-3' => 'ISO-8859-3 (Latin 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Latin 4)',
    'ISO-8859-5' => 'ISO-8859-5 (kyrillisk)',
    'ISO-8859-6' => 'ISO-8859-6 (arabiska)',
    'ISO-8859-7' => 'ISO-8859-7 (grekiska)',
    'ISO-8859-8' => 'ISO-8859-8 (hebreiska)',
    'ISO-8859-9' => 'ISO-8859-9 (Latin 5)',
    'ISO-8859-10' => 'ISO-8859-10 (Latin 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Latin 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Latin 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Latin 9)',
    'KOI8-R' => 'KOI8-R (kyrilliska ryska)',
    'KOI8-U' => 'KOI8-U (kyrilliska ukrainska)',
    'SJIS' => 'SJIS (MS japanska)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'Afrika/alger',
    'Africa/Luanda' => 'Afrika/Luanda',
    'Africa/Porto-Novo' => 'Afrika/Porto-Novo',
    'Africa/Gaborone' => 'Afrika/Gaborone',
    'Africa/Ouagadougou' => 'Afrika/Ouagadougou',
    'Africa/Bujumbura' => 'Afrika/Bujumbura',
    'Africa/Douala' => 'Afrika/Douala',
    'Atlantic/Cape_Verde' => 'Atlantic/Cape Verde',
    'Africa/Bangui' => 'Afrika/Bangui',
    'Africa/Ndjamena' => 'Afrika/Ndjamena',
    'Indian/Comoro' => 'Indiska/Komorisk',
    'Africa/Kinshasa' => 'Afrika/Kinshasa',
    'Africa/Lubumbashi' => 'Afrika/Lubumbashi',
    'Africa/Brazzaville' => 'Afrika/Brazzaville',
    'Africa/Abidjan' => 'Afrika/Abidjan',
    'Africa/Djibouti' => 'Afrika/Djibouti',
    'Africa/Cairo' => 'Afrika/Cairo',
    'Africa/Malabo' => 'Afrika/Malabo',
    'Africa/Asmera' => 'Afrika/Asmera',
    'Africa/Addis_Ababa' => 'Afrika/Addis Abeba',
    'Africa/Libreville' => 'Afrika/Libreville',
    'Africa/Banjul' => 'Afrika/Banjul',
    'Africa/Accra' => 'Afrika/Accra',
    'Africa/Conakry' => 'Afrika/Conakry',
    'Africa/Bissau' => 'Afrika/Bissau',
    'Africa/Nairobi' => 'Afrika/Nairobi',
    'Africa/Maseru' => 'Afrika/Maseru',
    'Africa/Monrovia' => 'Afrika/Monrovia',
    'Africa/Tripoli' => 'Afrika/Tripoli',
    'Indian/Antananarivo' => 'Indiska/Antananarivo',
    'Africa/Blantyre' => 'Afrika/Blantyre',
    'Africa/Bamako' => 'Afrika/Bamako',
    'Africa/Nouakchott' => 'Afrika/Nouakchott',
    'Indian/Mauritius' => 'Indian/Mauritius',
    'Indian/Mayotte' => 'Indian/Mayotte',
    'Africa/Casablanca' => 'Afrika/Casablanca',
    'Africa/El_Aaiun' => 'Afrika/El Aaiún',
    'Africa/Maputo' => 'Afrika/Malabo',
    'Africa/Windhoek' => 'Afrika/Windhoek',
    'Africa/Niamey' => 'Afrika/Ndjamena',
    'Africa/Lagos' => 'Afrika/Lagos',
    'Indian/Reunion' => 'Indian/Reunion',
    'Africa/Kigali' => 'Afrika/Kigali',
    'Atlantic/St_Helena' => 'Atlanten/St. Helena',
    'Africa/Sao_Tome' => 'Afrika/Sao Tome',
    'Africa/Dakar' => 'Afrika/Dakar',
    'Indian/Mahe' => 'Indian/Mahe',
    'Africa/Freetown' => 'Afrika/Freetown',
    'Africa/Mogadishu' => 'Afrika/Mogadishu',
    'Africa/Johannesburg' => 'Afrika/Johannesburg',
    'Africa/Khartoum' => 'Afrika/Khartoum',
    'Africa/Mbabane' => 'Afrika/Mbabane',
    'Africa/Dar_es_Salaam' => 'Afrika/Dar es Salaam',
    'Africa/Lome' => 'Afrika/Lome',
    'Africa/Tunis' => 'Afrika/Tunisien',
    'Africa/Kampala' => 'Afrika/Kampala',
    'Africa/Lusaka' => 'Afrika/Lusaka',
    'Africa/Harare' => 'Afrika/Harare',
    'Antarctica/Casey' => 'Antarktis/Casey',
    'Antarctica/Davis' => 'Antarktis/Davis',
    'Antarctica/Mawson' => 'Antarktis/Mawson',
    'Indian/Kerguelen' => 'Indian/Kerguelen',
    'Antarctica/DumontDUrville' => 'Antarktis/DumontDUrville',
    'Antarctica/Syowa' => 'Antarktis/Syowa',
    'Antarctica/Vostok' => 'Antarktis/Vostok',
    'Antarctica/Rothera' => 'Antarktis/Rothera',
    'Antarctica/Palmer' => 'Antarktis/Palmer',
    'Antarctica/McMurdo' => 'Antarktis/McMurdo',
    'Asia/Kabul' => 'Asien/Kabul',
    'Asia/Yerevan' => 'Asien/Yerevan',
    'Asia/Baku' => 'Asien/Baku',
    'Asia/Bahrain' => 'Asien/Bahrain',
    'Asia/Dhaka' => 'Asien/Dhaka',
    'Asia/Thimphu' => 'Asien/Thimphu',
    'Indian/Chagos' => 'Indian/Chagos',
    'Asia/Brunei' => 'Asien/Brunei',
    'Asia/Rangoon' => 'Asien/Rangoon',
    'Asia/Phnom_Penh' => 'Asien/Phnom Penh',
    'Asia/Beijing' => 'Asien/Beijing',
    'Asia/Harbin' => 'Asien/Harbin',
    'Asia/Shanghai' => 'Asien/Shanghai',
    'Asia/Chongqing' => 'Asien/Chongqing',
    'Asia/Urumqi' => 'Asien/Urumqi',
    'Asia/Kashgar' => 'Asien/Kashgar',
    'Asia/Hong_Kong' => 'Asien/Hong Kong',
    'Asia/Taipei' => 'Asien/Taipei',
    'Asia/Macau' => 'Asien/Macau',
    'Asia/Nicosia' => 'Asien/Nicosia',
    'Asia/Tbilisi' => 'Asien/Tbilisi',
    'Asia/Dili' => 'Asien/Dili',
    'Asia/Calcutta' => 'Asien/Calcutta',
    'Asia/Jakarta' => 'Asien/Jakarta',
    'Asia/Pontianak' => 'Asien/Pontianak',
    'Asia/Makassar' => 'Asien/Makassar',
    'Asia/Jayapura' => 'Asien/Jayapura',
    'Asia/Tehran' => 'Asien/Teheran',
    'Asia/Baghdad' => 'Asien/Bagdad',
    'Asia/Jerusalem' => 'Asien/Jerusalem',
    'Asia/Tokyo' => 'Asien/Tokyo',
    'Asia/Amman' => 'Asien/Amman',
    'Asia/Almaty' => 'Asien/Almaty',
    'Asia/Qyzylorda' => 'Asien/Qyzylorda',
    'Asia/Aqtobe' => 'Asien/Borås',
    'Asia/Aqtau' => 'Asien/Aqtau',
    'Asia/Oral' => 'Asien/Oral',
    'Asia/Bishkek' => 'Asien/Bishkek',
    'Asia/Seoul' => 'Asien/Seoul',
    'Asia/Pyongyang' => 'Asien/Pyongyang',
    'Asia/Kuwait' => 'Asien/Kuwait',
    'Asia/Vientiane' => 'Asien/Vientiane',
    'Asia/Beirut' => 'Asien/Beirut',
    'Asia/Kuala_Lumpur' => 'Asien/Kuala Lumpur',
    'Asia/Kuching' => 'Asien/Kuching',
    'Indian/Maldives' => 'Indiska/Maldiverna',
    'Asia/Hovd' => 'Asien/Hovd',
    'Asia/Ulaanbaatar' => 'Asien/Ulaanbaatar',
    'Asia/Choibalsan' => 'Asien/Tjojbalsan',
    'Asia/Katmandu' => 'Asien/Katmandu',
    'Asia/Muscat' => 'Asien/Muscat',
    'Asia/Karachi' => 'Asien/Karachi',
    'Asia/Gaza' => 'Asien/Gaza',
    'Asia/Manila' => 'Asien/Manila',
    'Asia/Qatar' => 'Asien/Qatar',
    'Asia/Riyadh' => 'Asien/Riyadh',
    'Asia/Singapore' => 'Asien/Singapore',
    'Asia/Colombo' => 'Asien/Colombo',
    'Asia/Damascus' => 'Asien/Damaskus',
    'Asia/Dushanbe' => 'Asien/Dushanbe',
    'Asia/Bangkok' => 'Asien/Bangkok',
    'Asia/Ashgabat' => 'Asien/Asjchabad',
    'Asia/Dubai' => 'Asien/Dubai',
    'Asia/Samarkand' => 'Asien/Samarkand',
    'Asia/Tashkent' => 'Asien/Tasjkent',
    'Asia/Saigon' => 'Asien/Saigon',
    'Asia/Aden' => 'Asien/Aden',
    'Australia/Darwin' => 'Australien/Darwin',
    'Australia/Perth' => 'Australien/Perth',
    'Australia/Brisbane' => 'Australien/Brisbane',
    'Australia/Lindeman' => 'Australien/Lindeman',
    'Australia/Adelaide' => 'Australien/Adelaide',
    'Australia/Hobart' => 'Australien/Hobart',
    'Australia/Currie' => 'Australien/Currie',
    'Australia/Melbourne' => 'Australien/Melbourne',
    'Australia/Sydney' => 'Australien/Sydney',
    'Australia/Broken_Hill' => 'Australien/Broken Hill',
    'Indian/Christmas' => 'Indiska oceanen/Christmas',
    'Pacific/Rarotonga' => 'Oceanien/Rarotonga',
    'Indian/Cocos' => 'Indiska oceanen/Cocos',
    'Pacific/Fiji' => 'Oceanien/Fiji',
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
    'Pacific/Guadalcanal' => 'Pacific/Guadal-kanalen',
    'Pacific/Fakaofo' => 'Pacific/Fakaofo',
    'Pacific/Tongatapu' => 'Pacific/Tongatapu',
    'Pacific/Funafuti' => 'Pacific/Funafuti',
    'Pacific/Johnston' => 'Pacific/Johnston',
    'Pacific/Midway' => 'Pacific/Midway',
    'Pacific/Wake' => 'Pacific/Wake',
    'Pacific/Efate' => 'Pacific/Efate',
    'Pacific/Wallis' => 'Pacific/Wallis',
    'Europe/London' => 'Europa/London',
    'Europe/Dublin' => 'Europa/Dublin',
    'WET' => 'WET',
    'CET' => 'CET',
    'MET' => 'MET',
    'EET' => 'EET',
    'Europe/Tirane' => 'Europa/Tiranë',
    'Europe/Andorra' => 'Europa/Andorra',
    'Europe/Vienna' => 'Europa/Wien',
    'Europe/Minsk' => 'Europa/Minsk',
    'Europe/Brussels' => 'Europa/Bryssel',
    'Europe/Sofia' => 'Europa/Sofia',
    'Europe/Prague' => 'Europa/Prag',
    'Europe/Copenhagen' => 'Europa/Köpenhamn',
    'Atlantic/Faeroe' => 'Atlantic/Färöarna',
    'America/Danmarkshavn' => 'America/Danmarkshavn',
    'America/Scoresbysund' => 'America/Scoresbysund',
    'America/Godthab' => 'America/Godthab',
    'America/Thule' => 'America/Thule',
    'Europe/Tallinn' => 'Europa/Tallinn',
    'Europe/Helsinki' => 'Europa/Helsingfors',
    'Europe/Paris' => 'Europa/Paris',
    'Europe/Berlin' => 'Europa/Berlin',
    'Europe/Gibraltar' => 'Europa/Gibraltar',
    'Europe/Athens' => 'Europa/Aten',
    'Europe/Budapest' => 'Europa/Budapest',
    'Atlantic/Reykjavik' => 'Atlantic/Reykjavik',
    'Europe/Rome' => 'Europa/Rom',
    'Europe/Riga' => 'Europa/Riga',
    'Europe/Vaduz' => 'Europa/Vaduz',
    'Europe/Vilnius' => 'Europa/Vilnius',
    'Europe/Luxembourg' => 'Europa/Luxemburg',
    'Europe/Malta' => 'Europa/Malta',
    'Europe/Chisinau' => 'Europa/Chişinău',
    'Europe/Monaco' => 'Europa/Monaco',
    'Europe/Amsterdam' => 'Europa/Amsterdam',
    'Europe/Oslo' => 'Europa/Oslo',
    'Europe/Warsaw' => 'Europa/Warszawa',
    'Europe/Lisbon' => 'Europa/Lissabon',
    'Atlantic/Azores' => 'Atlantic/Azorerna',
    'Atlantic/Madeira' => 'Atlantic/Madeira',
    'Europe/Bucharest' => 'Europa/Bukarest',
    'Europe/Kaliningrad' => 'Europa/Kaliningrad',
    'Europe/Moscow' => 'Europa/Moskva',
    'Europe/Samara' => 'Europa/Samara',
    'Asia/Yekaterinburg' => 'Asien/Yekaterinburg',
    'Asia/Omsk' => 'Asien/Omsk',
    'Asia/Novosibirsk' => 'Asien/Novosibirsk',
    'Asia/Krasnoyarsk' => 'Asien/Krasnoyarsk',
    'Asia/Irkutsk' => 'Asien/Irkutsk',
    'Asia/Yakutsk' => 'Asien/Yakutsk',
    'Asia/Vladivostok' => 'Asien/Vladivostok',
    'Asia/Sakhalin' => 'Asien/Sachalin',
    'Asia/Magadan' => 'Asien/Magadan',
    'Asia/Kamchatka' => 'Asien/Kamtjatka',
    'Asia/Anadyr' => 'Asien/Anadyr',
    'Europe/Belgrade' => 'Europa/Belgrad',
    'Europe/Madrid' => 'Europa/Madrid',
    'Africa/Ceuta' => 'Afrika/Ceuta',
    'Atlantic/Canary' => 'Atlantic/Canary',
    'Europe/Stockholm' => 'Europa/Stockholm',
    'Europe/Zurich' => 'Europa/Zürich',
    'Europe/Istanbul' => 'Europa/Istanbul',
    'Europe/Kiev' => 'Europa/Kiev',
    'Europe/Uzhgorod' => 'Europa/Uzhgorod',
    'Europe/Zaporozhye' => 'Europa/Zaporozhye',
    'Europe/Simferopol' => 'Europa/Simferopol',
    'America/New_York' => 'Amerika/New York',
    'America/Chicago' => 'Amerika/Chicago',
    'America/North_Dakota/Center' => 'Amerika/North Dakota/Center',
    'America/Denver' => 'Amerika/Denver',
    'America/Los_Angeles' => 'Amerika/Los Angeles',
    'America/Juneau' => 'Amerika/Juneau',
    'America/Yakutat' => 'Amerika/Yakutat',
    'America/Anchorage' => 'Amerika/Anchorage',
    'America/Nome' => 'Amerika/Nome',
    'America/Adak' => 'Amerika/Adak',
    'Pacific/Honolulu' => 'Pacific/Honolulu',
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
    'America/St_Johns' => 'Amerika/St. Johns',
    'America/Goose_Bay' => 'Amerika/Goose Bay',
    'America/Halifax' => 'Amerika/Halifax',
    'America/Glace_Bay' => 'Amerika/Glace Bay',
    'America/Montreal' => 'Amerika/Montreal',
    'America/Toronto' => 'Amerika/Toronto',
    'America/Thunder_Bay' => 'Amerika/Thunder Bay',
    'America/Nipigon' => 'Amerika/Nipigon',
    'America/Rainy_River' => 'Amerika/Rainy River',
    'America/Winnipeg' => 'Amerika/Winnipeg',
    'America/Regina' => 'Amerika/Regina',
    'America/Swift_Current' => 'Amerika/Swift Current',
    'America/Edmonton' => 'Amerika/Edmonton',
    'America/Vancouver' => 'Amerika/Vancouver',
    'America/Dawson_Creek' => 'Amerika/Dawson Creek',
    'America/Pangnirtung' => 'Amerika/Pangnirtung',
    'America/Iqaluit' => 'Amerika/Iqaluit',
    'America/Coral_Harbour' => 'Amerika/Coral Harbour',
    'America/Rankin_Inlet' => 'Amerika/Rankin Inlet',
    'America/Cambridge_Bay' => 'Amerika/Cambridge Bay',
    'America/Yellowknife' => 'Amerika/Yellowknife',
    'America/Inuvik' => 'Amerika/Inuvik',
    'America/Whitehorse' => 'Amerika/Whitehorse',
    'America/Dawson' => 'Amerika/Dawson',
    'America/Cancun' => 'Amerika/Cancun',
    'America/Merida' => 'Amerika/Merida',
    'America/Monterrey' => 'Amerika/Monterrey',
    'America/Mexico_City' => 'Amerika/Mexico City',
    'America/Chihuahua' => 'Amerika/Chihuahua',
    'America/Hermosillo' => 'Amerika/Hermosillo',
    'America/Mazatlan' => 'Amerika/Mazatlan',
    'America/Tijuana' => 'Amerika/Tijuana',
    'America/Anguilla' => 'Amerika/Anguilla',
    'America/Antigua' => 'Amerika/Antigua',
    'America/Nassau' => 'Amerika/Nassau',
    'America/Barbados' => 'Amerika/Barbados',
    'America/Belize' => 'Amerika/Belize',
    'Atlantic/Bermuda' => 'Atlanten/Bermuda',
    'America/Cayman' => 'Amerika/Cayman',
    'America/Costa_Rica' => 'Amerika/Costa Rica',
    'America/Havana' => 'Amerika/Havanna',
    'America/Dominica' => 'Amerika/Dominica',
    'America/Santo_Domingo' => 'Amerika/Santo Domingo',
    'America/El_Salvador' => 'Amerika/El Salvador',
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
    'America/St_Vincent' => 'Amerika/St. Vincent',
    'America/Grand_Turk' => 'Amerika/Grand Turk',
    'America/Tortola' => 'Amerika/Tortola',
    'America/St_Thomas' => 'Amerika/St. Thomas',
    'America/Argentina/Buenos_Aires' => 'Amerika/Argentina/Buenos Aires',
    'America/Argentina/Cordoba' => 'Amerika/Argentina/Cordoba',
    'America/Argentina/Tucuman' => 'Amerika/Argentina/Tucuman',
    'America/Argentina/La_Rioja' => 'Amerika/Argentina/La Rioja',
    'America/Argentina/San_Juan' => 'Amerika/Argentina/San Juan',
    'America/Argentina/Jujuy' => 'Amerika/Argentina/Jujuy',
    'America/Argentina/Catamarca' => 'Amerika/Argentina/Catamarca',
    'America/Argentina/Mendoza' => 'Amerika/Argentina/Mendoza',
    'America/Argentina/Rio_Gallegos' => 'Amerika/Argentina/Rio Gallegos',
    'America/Argentina/Ushuaia' => 'Amerika/Argentina/Ushuaia',
    'America/Aruba' => 'Amerika/Aruba',
    'America/La_Paz' => 'Amerika/La Paz',
    'America/Noronha' => 'Amerika/Noronha',
    'America/Belem' => 'Amerika/Belem',
    'America/Fortaleza' => 'Amerika/Fortaleza',
    'America/Recife' => 'Amerika/Recife',
    'America/Araguaina' => 'Amerika/Araguaina',
    'America/Maceio' => 'Amerika/Maceio',
    'America/Bahia' => 'Amerika/Bahia',
    'America/Sao_Paulo' => 'Amerika/Sao Paulo',
    'America/Campo_Grande' => 'Amerika/Campo Grande',
    'America/Cuiaba' => 'Amerika/Cuiaba',
    'America/Porto_Velho' => 'Amerika/Porto Velho',
    'America/Boa_Vista' => 'Amerika/Boa Vista',
    'America/Manaus' => 'Amerika/Manaus',
    'America/Eirunepe' => 'America/Eirunepe',
    'America/Rio_Branco' => 'Amerika/Rio Branco',
    'America/Santiago' => 'Amerika/Santiago',
    'Pacific/Easter' => 'Pacific/Easter',
    'America/Bogota' => 'Amerika/Bogota',
    'America/Curacao' => 'America/Curacao',
    'America/Guayaquil' => 'America/Guayaquil',
    'Pacific/Galapagos' => 'Pacific/Galapagos',
    'Atlantic/Stanley' => 'Atlanten/Stanley',
    'America/Cayenne' => 'America/Cayenne',
    'America/Guyana' => 'America/Guyana',
    'America/Asuncion' => 'Amerika/Asuncion',
    'America/Lima' => 'Amerika/Lima',
    'Atlantic/South_Georgia' => 'Atlanten/Sydgeorgien',
    'America/Paramaribo' => 'Amerika/Paramaribo',
    'America/Port_of_Spain' => 'Amerika/Port-of-Spain',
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
    'Google' => 'Google-kontakter',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Drive',
);
$app_list_strings['token_status'] = array(
    1 => 'Begäran',
    2 => 'Tillträde',
    3 => 'Ogiltig',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Kampanj',
    'email' => 'E-post',
    'event' => 'Händelse',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Kampanj',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Kampanj',
    'email' => 'E-post',
    'event' => 'Händelse',
    'system' => 'System',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Kunskapsbas';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'KB - kategorier';
$app_list_strings['aok_status_list']['Draft'] = 'Utkast';
$app_list_strings['aok_status_list']['Expired'] = 'Utgången';
$app_list_strings['aok_status_list']['In_Review'] = 'Under granskning';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Hemligt';
$app_list_strings['aok_status_list']['published_public'] = 'Publik';

$app_list_strings['moduleList']['FP_events'] = 'Händelser';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Platser';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Inbjuden';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Inte inbjuden';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Närvarade';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Inte närvarande';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Accepterad';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Avböjd';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Inget svar';

$app_strings['LBL_STATUS_EVENT'] = 'Inbjudningsstatus';
$app_strings['LBL_ACCEPT_STATUS'] = 'Acceptera status';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Den här sidan';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Alla poster';
$app_strings['LBL_LISTVIEW_NONE'] = 'Ingen';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Ärendehändelser';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Händelse uppdatering';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '=== Vänligen svara ovanför raden ===';

//aop
$app_list_strings['case_state_default_key'] = 'Öppen';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Öppna',
        'Closed' => 'Stängd',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'Ny',
        'Open_Assigned' => 'Tilldelad',
        'Closed_Closed' => 'Stängd',
        'Open_Pending Input' => 'Väntar på information',
        'Closed_Rejected' => 'Avvisad',
        'Closed_Duplicate' => 'Dubblett',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Enskild användare',
        'Account' => 'Användare',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'Systemdefault',
    'singleUser' => 'Enskild användare',
    'roundRobin' => 'Turordning',
    'leastBusy' => 'Minst upptagen',
    'random' => 'Slumpmässig',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Rapporter';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Rapportera villkor';
$app_list_strings['moduleList']['AOR_Charts'] = 'Rapport Diagram';
$app_list_strings['moduleList']['AOR_Fields'] = 'Rapportfält';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Schemalagda rapporter';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Lika med';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Inte Lika med';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Större än';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Mindre än';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Större än eller lika med';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Mindre än eller lika med';
$app_list_strings['aor_operator_list']['Contains'] = 'Innehåller';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Börjar med';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Slutar med';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'Y-m-d';
$app_list_strings['aor_format_options']['m-d-Y'] = 'm-d-Å';
$app_list_strings['aor_format_options']['d-m-Y'] = 'd-m-Å';
$app_list_strings['aor_format_options']['Y/m/d'] = 'Å/m/d';
$app_list_strings['aor_format_options']['m/d/Y'] = 'm/d/Å';
$app_list_strings['aor_format_options']['d/m/Y'] = 'd/m/Å';
$app_list_strings['aor_format_options']['Y.m.d'] = 'Å.m.d';
$app_list_strings['aor_format_options']['m.d.Y'] = 'm.d.Y';
$app_list_strings['aor_format_options']['d.m.Y'] = 'd.m.Y';
$app_list_strings['aor_format_options']['Ymd'] = 'ÅMD';
$app_list_strings['aor_format_options']['Y-m'] = 'Å-m';
$app_list_strings['aor_format_options']['Y'] = 'Å';
$app_list_strings['aor_condition_operator_list']['And'] = 'Och';
$app_list_strings['aor_condition_operator_list']['OR'] = 'ELLER';
$app_list_strings['aor_condition_type_list']['Value'] = 'Värde';
$app_list_strings['aor_condition_type_list']['Field'] = 'Fält';
$app_list_strings['aor_condition_type_list']['Date'] = 'Datum';
$app_list_strings['aor_condition_type_list']['Multi'] = 'En av';
$app_list_strings['aor_condition_type_list']['Period'] = 'Period';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Aktuell användare';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Minuter';
$app_list_strings['aor_date_type_list']['hour'] = 'Timmar';
$app_list_strings['aor_date_type_list']['day'] = 'Dagar';
$app_list_strings['aor_date_type_list']['week'] = 'Veckor';
$app_list_strings['aor_date_type_list']['month'] = 'Månader';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Öppettider';
$app_list_strings['aor_date_options']['now'] = 'Nu';
$app_list_strings['aor_date_options']['field'] = 'Det här fältet';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Stigande';
$app_list_strings['aor_sort_operator']['DESC'] = 'Fallande';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Räkna';
$app_list_strings['aor_function_list']['MIN'] = 'Minimum';
$app_list_strings['aor_function_list']['MAX'] = 'Maximalt';
$app_list_strings['aor_function_list']['SUM'] = 'Summa';
$app_list_strings['aor_function_list']['AVG'] = 'Medelvärde';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Antal';
$app_list_strings['aor_total_options']['SUM'] = 'Summa';
$app_list_strings['aor_total_options']['AVG'] = 'Genomsnitt';
$app_list_strings['aor_chart_types']['bar'] = 'Stapeldiagram';
$app_list_strings['aor_chart_types']['line'] = 'Linje Diagram';
$app_list_strings['aor_chart_types']['pie'] = 'Tårt Diagram';
$app_list_strings['aor_chart_types']['radar'] = 'Polärdiagram';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Staplad Diagram';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Grupperade bar';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Månadsvis';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Veckovis';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Dagligen';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Aktiv';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Inaktiv';
$app_list_strings['aor_email_type_list']['Email Address'] = 'E-post';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Användare';
$app_list_strings['aor_email_type_list']['Users'] = 'Användare';
$app_list_strings['aor_assign_options']['all'] = 'ALLA användare';
$app_list_strings['aor_assign_options']['role'] = 'ALLA anvndare i rollen';
$app_list_strings['aor_assign_options']['security_group'] = 'ALLA användare i säkerhetsgruppen';
$app_list_strings['date_time_period_list']['today'] = 'I dag';
$app_list_strings['date_time_period_list']['yesterday'] = 'Igår';
$app_list_strings['date_time_period_list']['this_week'] = 'Denna vecka';
$app_list_strings['date_time_period_list']['last_week'] = 'Förra veckan';
$app_list_strings['date_time_period_list']['last_month'] = 'Förra månaden';
$app_list_strings['date_time_period_list']['this_month'] = 'Den här månaden';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Det här kvartalet';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Senaste kvartalet';
$app_list_strings['date_time_period_list']['this_year'] = 'Detta år';
$app_list_strings['date_time_period_list']['last_year'] = 'Förra året';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'på den';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'på';
$app_strings['LBL_CRON_AT'] = 'på';
$app_strings['LBL_CRON_RAW'] = 'Avancerad';
$app_strings['LBL_CRON_MIN'] = 'Min';
$app_strings['LBL_CRON_HOUR'] = 'Timme';
$app_strings['LBL_CRON_DAY'] = 'Dag';
$app_strings['LBL_CRON_MONTH'] = 'Månad';
$app_strings['LBL_CRON_DOW'] = 'DOW';
$app_strings['LBL_CRON_DAILY'] = 'Dagligen';
$app_strings['LBL_CRON_WEEKLY'] = 'Veckovis';
$app_strings['LBL_CRON_MONTHLY'] = 'Månadsvis';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Avtal';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Fakturor';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF - mallar';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Produkter - Kategorier';
$app_list_strings['moduleList']['AOS_Products'] = 'Produkter';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Radposter';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Artikelgrupper';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Offerter';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Analytiker';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Konkurrent';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Kund';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Integratör';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Investerare';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Partner';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Press';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Prospekt';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'Återförsäljare';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'Annat';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Utkast';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Förhandling';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Levererad';
$app_list_strings['quote_stage_dom']['On Hold'] = 'Vilande';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Bekräftad';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Avslutad accepterad';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Stängd – förlorad';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Avslutad död';
$app_list_strings['quote_term_dom']['Net 15'] = 'Netto 15';
$app_list_strings['quote_term_dom']['Net 30'] = 'Netto 30';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Godkänd';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Inte godkänd';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7.5%';
$app_list_strings['vat_list']['17.5'] = '17.5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = 'Prc';
$app_list_strings['discount_list']['Amount'] = 'Bel';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Analytiker';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Konkurrent';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Kund';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Integratör';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Investerare';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Partner';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Press';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Prospekt';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'Återförsäljare';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'Annat';
$app_list_strings['invoice_status_dom']['Paid'] = 'Betald';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Obetald';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Avbruten';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Inte fakturerad';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Fakturerad';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'ÅÅÅÅ';
$app_list_strings['product_category_dom']['Laptops'] = 'Laptops';
$app_list_strings['product_category_dom']['Desktops'] = 'Skrivbord';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Bra';
$app_list_strings['product_type_dom']['Service'] = 'Tjänst';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Offerter';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Fakturor';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Avtal';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Offerter';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Fakturor';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Avtal';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Företag';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Kontakter';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Kundämnen';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Inte påbörjad';
$app_list_strings['contract_status_list']['In Progress'] = 'Pågående';
$app_list_strings['contract_status_list']['Signed'] = 'Signerat';
$app_list_strings['contract_type_list']['Type'] = 'Typ';
$app_strings['LBL_PRINT_AS_PDF'] = 'Skriv ut som PDF';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Välj en mall';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Det gick inte att generera PDF-dokumentet. Mer information finns i loggarna.';
$app_strings['LBL_NO_TEMPLATE'] = 'ERROR\nIngen mall funnen.\nVänligen gå till PDF-mallsmodulen och skapa en';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Workflow';
$app_list_strings['moduleList']['AOW_Conditions'] = 'Villkor för arbetsflöde';
$app_list_strings['moduleList']['AOW_Processed'] = 'Process-revision';
$app_list_strings['moduleList']['AOW_Actions'] = 'Arbetsflödesåtgärder';
$app_list_strings['aow_status_list']['Active'] = 'Aktiv';
$app_list_strings['aow_status_list']['Inactive'] = 'Inaktiv';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Lika med';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'Inte lika med';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Större än';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Mindre än';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Större än eller lika med';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Mindre än eller lika med';
$app_list_strings['aow_operator_list']['Contains'] = 'Innehåller';
$app_list_strings['aow_operator_list']['Starts_With'] = 'Börjar med';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Slutar med';
$app_list_strings['aow_operator_list']['is_null'] = 'Är Noll';
$app_list_strings['aow_process_status_list']['Complete'] = 'Slutförd';
$app_list_strings['aow_process_status_list']['Running'] = 'Kör';
$app_list_strings['aow_process_status_list']['Pending'] = 'Väntande';
$app_list_strings['aow_process_status_list']['Failed'] = 'Misslyckades';
$app_list_strings['aow_condition_operator_list']['And'] = 'Och';
$app_list_strings['aow_condition_operator_list']['OR'] = 'ELLER';
$app_list_strings['aow_condition_type_list']['Value'] = 'Värde';
$app_list_strings['aow_condition_type_list']['Field'] = 'Fält';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Någon förändring';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'I säkerhetsgrupp';
$app_list_strings['aow_condition_type_list']['Date'] = 'Datum';
$app_list_strings['aow_condition_type_list']['Multi'] = 'En av';
$app_list_strings['aow_action_type_list']['Value'] = 'Värde';
$app_list_strings['aow_action_type_list']['Field'] = 'Fält';
$app_list_strings['aow_action_type_list']['Date'] = 'Datum';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Round Robin';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Minst upptagen';
$app_list_strings['aow_action_type_list']['Random'] = 'Slumpmässig';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Värde';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Fält';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Minuter';
$app_list_strings['aow_date_type_list']['hour'] = 'Timmar';
$app_list_strings['aow_date_type_list']['day'] = 'Dagar';
$app_list_strings['aow_date_type_list']['week'] = 'Veckor';
$app_list_strings['aow_date_type_list']['month'] = 'Månader';
$app_list_strings['aow_date_type_list']['year'] = 'År';
$app_list_strings['aow_date_type_list']['business_hours'] = 'Arbetstid';
$app_list_strings['aow_date_options']['now'] = 'Nu';
$app_list_strings['aow_date_options']['today'] = 'I dag';
$app_list_strings['aow_date_options']['field'] = 'Det här fältet';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'ALLA användare';
$app_list_strings['aow_assign_options']['role'] = 'ALLA anvndare i rollen';
$app_list_strings['aow_assign_options']['security_group'] = 'ALLA användare i säkerhetsgruppen';
$app_list_strings['aow_email_type_list']['Email Address'] = 'E-post';
$app_list_strings['aow_email_type_list']['Record Email'] = 'Lagra Email';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Relaterade fält';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Användare';
$app_list_strings['aow_email_type_list']['Users'] = 'Användare';
$app_list_strings['aow_email_to_list']['to'] = 'Till';
$app_list_strings['aow_email_to_list']['cc'] = 'Cc';
$app_list_strings['aow_email_to_list']['bcc'] = 'Hemlig kopia';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Alla poster';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Nya poster';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Modifierade poster';
$app_list_strings['aow_run_when_list']['Always'] = 'Alltid';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Endast vid Spara';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Endast vid Schemaläggning';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Projekt - Mallar';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Projektuppgiftsmallar';
$app_list_strings['relationship_type_list']['FS'] = 'Fäst på Start';
$app_list_strings['relationship_type_list']['SS'] = 'Starta för att starta';
$app_list_strings['duration_unit_dom']['Days'] = 'Dagar';
$app_list_strings['duration_unit_dom']['Hours'] = 'Timmar';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Visa Gantt';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Visa detaljer';
$app_strings['LBL_CREATE_PROJECT'] = 'Skapa projekt';

//gmaps
$app_strings['LBL_MAP'] = 'Karta';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Längdgrad';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Breddgrad';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Geokodens tillstånd';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Adress';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Kartor';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Kartor - markörer';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Kartor - områden';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Kartor - adresscache';

$app_list_strings['moduleList']['jjwp_Partners'] = 'JJWP partners';

$app_list_strings['map_unit_type_list']['mi'] = 'Engelska mil';
$app_list_strings['map_unit_type_list']['km'] = 'Kilometer';

$app_list_strings['map_module_type_list']['Accounts'] = 'Företag';
$app_list_strings['map_module_type_list']['Contacts'] = 'Kontakter';
$app_list_strings['map_module_type_list']['Cases'] = 'Ärenden';
$app_list_strings['map_module_type_list']['Leads'] = 'Kundämnen';
$app_list_strings['map_module_type_list']['Meetings'] = 'Möten';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Affärsmöjligheter';
$app_list_strings['map_module_type_list']['Project'] = 'Projekt';
$app_list_strings['map_module_type_list']['Prospects'] = 'Mål';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Konto';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Kontakt';
$app_list_strings['map_relate_type_list']['Cases'] = 'Ärende';
$app_list_strings['map_relate_type_list']['Leads'] = 'Lead';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Möte';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Affärsmöjlighet';
$app_list_strings['map_relate_type_list']['Project'] = 'Projekt';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Mål';

$app_list_strings['marker_image_list']['accident'] = 'Olycka';
$app_list_strings['marker_image_list']['administration'] = 'Administration';
$app_list_strings['marker_image_list']['agriculture'] = 'Lantbruk';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Flygplan litet';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Flygplansturism';
$app_list_strings['marker_image_list']['airport'] = 'Flygfält';
$app_list_strings['marker_image_list']['amphitheater'] = 'Amfiteater';
$app_list_strings['marker_image_list']['apartment'] = 'Lägenhet';
$app_list_strings['marker_image_list']['aquarium'] = 'Akvarie';
$app_list_strings['marker_image_list']['arch'] = 'Båge';
$app_list_strings['marker_image_list']['atm'] = 'Bankomat';
$app_list_strings['marker_image_list']['audio'] = 'Ljud';
$app_list_strings['marker_image_list']['bank'] = 'Bank';
$app_list_strings['marker_image_list']['bank_euro'] = 'Bank Euro';
$app_list_strings['marker_image_list']['bank_pound'] = 'Bank Pund';
$app_list_strings['marker_image_list']['bar'] = 'List';
$app_list_strings['marker_image_list']['beach'] = 'Strand';
$app_list_strings['marker_image_list']['beautiful'] = 'Vacker';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Cykelparkering';
$app_list_strings['marker_image_list']['big_city'] = 'Storstad';
$app_list_strings['marker_image_list']['bridge'] = 'Bro';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Bro modern';
$app_list_strings['marker_image_list']['bus'] = 'Buss';
$app_list_strings['marker_image_list']['cable_car'] = 'Spårvagn';
$app_list_strings['marker_image_list']['car'] = 'Bil';
$app_list_strings['marker_image_list']['car_rental'] = 'Bilhyrning';
$app_list_strings['marker_image_list']['carrepair'] = 'Bilverkstad';
$app_list_strings['marker_image_list']['castle'] = 'Slott';
$app_list_strings['marker_image_list']['cathedral'] = 'Katedral';
$app_list_strings['marker_image_list']['chapel'] = 'Kapell';
$app_list_strings['marker_image_list']['church'] = 'Kyrka';
$app_list_strings['marker_image_list']['city_square'] = 'Stadsdel';
$app_list_strings['marker_image_list']['cluster'] = 'Kluster';
$app_list_strings['marker_image_list']['cluster_2'] = 'Kluster 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Kluster 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Kluster 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Kluster 5';
$app_list_strings['marker_image_list']['coffee'] = 'Kaffe';
$app_list_strings['marker_image_list']['community_centre'] = 'Föreningscenter';
$app_list_strings['marker_image_list']['company'] = 'Företag';
$app_list_strings['marker_image_list']['conference'] = 'Konferens';
$app_list_strings['marker_image_list']['construction'] = 'Byggnation';
$app_list_strings['marker_image_list']['convenience'] = 'Bekvämlighet';
$app_list_strings['marker_image_list']['court'] = 'Domstol';
$app_list_strings['marker_image_list']['cruise'] = 'Kryssning';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Valutaväxling';
$app_list_strings['marker_image_list']['customs'] = 'Tull';
$app_list_strings['marker_image_list']['cycling'] = 'Cyklar';
$app_list_strings['marker_image_list']['dam'] = 'Fördämning';
$app_list_strings['marker_image_list']['dentist'] = 'Tandläkare';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Varuhus';
$app_list_strings['marker_image_list']['disability'] = 'Funktionshinder';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Handikapparkering';
$app_list_strings['marker_image_list']['doctor'] = 'Läkare';
$app_list_strings['marker_image_list']['dog_leash'] = 'Hundkoppel';
$app_list_strings['marker_image_list']['down'] = 'Ned';
$app_list_strings['marker_image_list']['down_left'] = 'Ned-vänster';
$app_list_strings['marker_image_list']['down_right'] = 'Ned-höger';
$app_list_strings['marker_image_list']['down_then_left'] = 'Ner sedan vänster';
$app_list_strings['marker_image_list']['down_then_right'] = 'Ner sedan vänster';
$app_list_strings['marker_image_list']['drugs'] = 'Läkemedel';
$app_list_strings['marker_image_list']['elevator'] = 'Hiss';
$app_list_strings['marker_image_list']['embassy'] = 'Ambassaden';
$app_list_strings['marker_image_list']['expert'] = 'Expert';
$app_list_strings['marker_image_list']['factory'] = 'Fabriken';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Fallande stenar';
$app_list_strings['marker_image_list']['fast_food'] = 'Snabbmat';
$app_list_strings['marker_image_list']['festival'] = 'Festival';
$app_list_strings['marker_image_list']['fjord'] = 'Fjord';
$app_list_strings['marker_image_list']['forest'] = 'Skogen';
$app_list_strings['marker_image_list']['fountain'] = 'Fontän';
$app_list_strings['marker_image_list']['friday'] = 'Fredag';
$app_list_strings['marker_image_list']['garden'] = 'Trädgård';
$app_list_strings['marker_image_list']['gas_station'] = 'Bensinstation';
$app_list_strings['marker_image_list']['geyser'] = 'Geyser';
$app_list_strings['marker_image_list']['gifts'] = 'Gåvor';
$app_list_strings['marker_image_list']['gourmet'] = 'Gourmet';
$app_list_strings['marker_image_list']['grocery'] = 'Livsmedelsaffär';
$app_list_strings['marker_image_list']['hairsalon'] = 'Hairsalon';
$app_list_strings['marker_image_list']['helicopter'] = 'Helikopter';
$app_list_strings['marker_image_list']['highway'] = 'Motorväg';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Historiska kvarter';
$app_list_strings['marker_image_list']['home'] = 'Hem';
$app_list_strings['marker_image_list']['hospital'] = 'Sjukhus';
$app_list_strings['marker_image_list']['hostel'] = 'Hostel';
$app_list_strings['marker_image_list']['hotel'] = 'Hotel';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Hotel 1 stjärna';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Hotell 2 stjärnor';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Hotell 3 stjärnor';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Hotell 4 stjärnor';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Hotel 5 stjärnor';
$app_list_strings['marker_image_list']['info'] = 'Information';
$app_list_strings['marker_image_list']['justice'] = 'Rättvisa';
$app_list_strings['marker_image_list']['lake'] = 'Sjön';
$app_list_strings['marker_image_list']['laundromat'] = 'Tvättomat';
$app_list_strings['marker_image_list']['left'] = 'Vänster';
$app_list_strings['marker_image_list']['left_then_down'] = 'Vänster sedan ner';
$app_list_strings['marker_image_list']['left_then_up'] = 'Vänster sedan upp';
$app_list_strings['marker_image_list']['library'] = 'Bibliotek';
$app_list_strings['marker_image_list']['lighthouse'] = 'Fyr';
$app_list_strings['marker_image_list']['liquor'] = 'Starksprit';
$app_list_strings['marker_image_list']['lock'] = 'Lås';
$app_list_strings['marker_image_list']['main_road'] = 'Huvudled';
$app_list_strings['marker_image_list']['massage'] = 'Massage';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Mobilmast';
$app_list_strings['marker_image_list']['modern_tower'] = 'Modernt Torn';
$app_list_strings['marker_image_list']['monastery'] = 'Kloster';
$app_list_strings['marker_image_list']['monday'] = 'Måndag';
$app_list_strings['marker_image_list']['monument'] = 'Monument';
$app_list_strings['marker_image_list']['mosque'] = 'Moskén';
$app_list_strings['marker_image_list']['motorcycle'] = 'Motorcykel';
$app_list_strings['marker_image_list']['museum'] = 'Museum';
$app_list_strings['marker_image_list']['music_live'] = 'Musik Live';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Oljepumps Spak';
$app_list_strings['marker_image_list']['pagoda'] = 'Pagoda';
$app_list_strings['marker_image_list']['palace'] = 'Palats';
$app_list_strings['marker_image_list']['panoramic'] = 'Panoramautsikt';
$app_list_strings['marker_image_list']['park'] = 'Park';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Parkera och Åk';
$app_list_strings['marker_image_list']['parking'] = 'Parkering';
$app_list_strings['marker_image_list']['photo'] = 'Foto';
$app_list_strings['marker_image_list']['picnic'] = 'Picknick';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Obesökta platser';
$app_list_strings['marker_image_list']['places_visited'] = 'Besökta platser';
$app_list_strings['marker_image_list']['playground'] = 'Lekplats';
$app_list_strings['marker_image_list']['police'] = 'Polis';
$app_list_strings['marker_image_list']['port'] = 'Port';
$app_list_strings['marker_image_list']['postal'] = 'Post';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Kraftledningsstolpe';
$app_list_strings['marker_image_list']['power_plant'] = 'Kraftverk';
$app_list_strings['marker_image_list']['power_substation'] = 'Kraft Understation';
$app_list_strings['marker_image_list']['public_art'] = 'Offentlig konst';
$app_list_strings['marker_image_list']['rain'] = 'Regn';
$app_list_strings['marker_image_list']['real_estate'] = 'Fastigheter';
$app_list_strings['marker_image_list']['regroup'] = 'Omgruppera';
$app_list_strings['marker_image_list']['resort'] = 'Resort';
$app_list_strings['marker_image_list']['restaurant'] = 'Restaurang';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Restaurang afrikanskt';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Restaurang grill';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Restaurang buffé';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Restaurang kinesiskt';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Restaurang fisk';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Restaurang fish-n-chips';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Restaurang gourmet';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Restaurang grekisk';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Restaurang Indisk';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Italiensk Restaurang';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Restaurang japansk';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Restaurang Kebab';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Restaurang koreansk';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Restaurang Medelhavet';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Restaurang mexikanskt';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Restaurang romantiskt';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Restaurang thailändskt';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Restaurang turkiskt';
$app_list_strings['marker_image_list']['right'] = 'Höger';
$app_list_strings['marker_image_list']['right_then_down'] = 'Höger Sedan Ner';
$app_list_strings['marker_image_list']['right_then_up'] = 'Höger Sedan Upp';
$app_list_strings['marker_image_list']['saturday'] = 'Lördag';
$app_list_strings['marker_image_list']['school'] = 'Skola';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Köpcentrum';
$app_list_strings['marker_image_list']['shore'] = 'Strand';
$app_list_strings['marker_image_list']['sight'] = 'Syn';
$app_list_strings['marker_image_list']['small_city'] = 'Mindre stad';
$app_list_strings['marker_image_list']['snow'] = 'Snö';
$app_list_strings['marker_image_list']['spaceport'] = 'Rymdhamn';
$app_list_strings['marker_image_list']['speed_100'] = 'Hastighet 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Hastighet 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Hastighet 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Hastighet 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Hastighet 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Hastighet 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Hastighet 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Hastighet 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Hastighet 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Hastighet 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Hastighet 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Hastighet 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Vägbula';
$app_list_strings['marker_image_list']['stadium'] = 'Stadium';
$app_list_strings['marker_image_list']['statue'] = 'Staty';
$app_list_strings['marker_image_list']['steam_train'] = 'Ångtåg';
$app_list_strings['marker_image_list']['stop'] = 'Stopp';
$app_list_strings['marker_image_list']['stoplight'] = 'Stoppljus';
$app_list_strings['marker_image_list']['subway'] = 'Tunnelbana';
$app_list_strings['marker_image_list']['sun'] = 'Sol';
$app_list_strings['marker_image_list']['sunday'] = 'Söndag';
$app_list_strings['marker_image_list']['supermarket'] = 'Stormarknad';
$app_list_strings['marker_image_list']['synagogue'] = 'Synagoga';
$app_list_strings['marker_image_list']['tapas'] = 'Tapas';
$app_list_strings['marker_image_list']['taxi'] = 'Taxi';
$app_list_strings['marker_image_list']['taxiway'] = 'Taxibana';
$app_list_strings['marker_image_list']['teahouse'] = 'Tehus';
$app_list_strings['marker_image_list']['telephone'] = 'Telefon';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Hinduiska tempel';
$app_list_strings['marker_image_list']['terrace'] = 'Terrass';
$app_list_strings['marker_image_list']['text'] = 'Text';
$app_list_strings['marker_image_list']['theater'] = 'Teater';
$app_list_strings['marker_image_list']['theme_park'] = 'Nöjespark';
$app_list_strings['marker_image_list']['thursday'] = 'Torsdag';
$app_list_strings['marker_image_list']['toilets'] = 'Toaletter';
$app_list_strings['marker_image_list']['toll_station'] = 'Betalstation';
$app_list_strings['marker_image_list']['tower'] = 'Torn';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Hastighetskamera';
$app_list_strings['marker_image_list']['train'] = 'Tåg';
$app_list_strings['marker_image_list']['tram'] = 'Spårvagn';
$app_list_strings['marker_image_list']['truck'] = 'Lastbil';
$app_list_strings['marker_image_list']['tuesday'] = 'Tisdag';
$app_list_strings['marker_image_list']['tunnel'] = 'Tunnel';
$app_list_strings['marker_image_list']['turn_left'] = 'Sväng vänster';
$app_list_strings['marker_image_list']['turn_right'] = 'Sväng höger';
$app_list_strings['marker_image_list']['university'] = 'Universitet';
$app_list_strings['marker_image_list']['up'] = 'Upp';
$app_list_strings['marker_image_list']['up_left'] = 'Upp-vänster';
$app_list_strings['marker_image_list']['up_right'] = 'Upp Höger';
$app_list_strings['marker_image_list']['up_then_left'] = 'Upp sedan vänster';
$app_list_strings['marker_image_list']['up_then_right'] = 'Upp sedan höger';
$app_list_strings['marker_image_list']['vespa'] = 'Vespa';
$app_list_strings['marker_image_list']['video'] = 'Video';
$app_list_strings['marker_image_list']['villa'] = 'Villa';
$app_list_strings['marker_image_list']['water'] = 'Vatten';
$app_list_strings['marker_image_list']['waterfall'] = 'Vattenfall';
$app_list_strings['marker_image_list']['watermill'] = 'Vattenkvarn';
$app_list_strings['marker_image_list']['waterpark'] = 'Vattenpark';
$app_list_strings['marker_image_list']['watertower'] = 'Vattentorn';
$app_list_strings['marker_image_list']['wednesday'] = 'Onsdag';
$app_list_strings['marker_image_list']['wifi'] = 'Wifi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Vindkraftverk';
$app_list_strings['marker_image_list']['windmill'] = 'Väderkvarn';
$app_list_strings['marker_image_list']['winery'] = 'Vingård';
$app_list_strings['marker_image_list']['work_office'] = 'Kontor';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Världsarv';
$app_list_strings['marker_image_list']['zoo'] = 'Zoo';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Frånvarande';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'I ett möte';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Omplanera';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Vänligen ange ombokningsinformation';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Datum:';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Orsak:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Välj ett giltigt datum';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Välj en anledning';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Omplanera';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Tidigare uppringningsförsök';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Uppringningsförsök';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Hantering av Säkerhetssvit';
$app_strings['LBL_SECURITYGROUP'] = 'Säkerhetsgrupp';
$app_strings['LBL_ROLE'] = 'Roll';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Utgående e-postkonton';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'Extern OAuth-anslutning';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'Extern OAuth-leverantör';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migreringar';
$app_list_strings['moduleList']['Processes'] = 'Processer';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Asynkront aktivitetsobjekt';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processer';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Sociala Flödes Detaljer';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Filter';

$app_strings['LBL_COLLECTION_TYPE'] = 'Typ';

$app_strings['LBL_ADD_TAB'] = 'Lägg till fliken';
$app_strings['LBL_EDIT_TAB'] = 'Ändra flikar';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SUITECRM DASHBOARD';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Ange namnet på startsidan:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Antal kolumner:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Är du säker på att du vill radera';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'startsida?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Lägg till en Skrivbordssida';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Radera Aktuell Skrivbordssida';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Döp Om Skrivbordssida';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ÅTGÄRDER';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Uppgifter',
    'Meetings' => 'Möten',
    'Calls' => 'Samtal',
    'Notes' => 'Anteckningar:',
    'Emails' => 'E-postmeddelanden'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Mall-editor';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "Du har klickat bort från fältet du redigerade utan att spara. Klicka på ok om du vill förlora din förändring, eller Avbryt om du vill fortsätta att redigera";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "Ett fel har inträffat vid laddning av fältet. Din session kan ha gått ut. Vänligen logga in för att fixa detta";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Arbetstid';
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
$app_list_strings['business_hours_list']['22'] = '22:00';
$app_list_strings['business_hours_list']['23'] = '23:00';
$app_list_strings['day_list']['Monday'] = 'Måndag';
$app_list_strings['day_list']['Tuesday'] = 'Tisdag';
$app_list_strings['day_list']['Wednesday'] = 'Onsdag';
$app_list_strings['day_list']['Thursday'] = 'Torsdag';
$app_list_strings['day_list']['Friday'] = 'Fredag';
$app_list_strings['day_list']['Saturday'] = 'Lördag';
$app_list_strings['day_list']['Sunday'] = 'Söndag';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Brev';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Juridisk';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Porträtt';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Landskap';


$app_list_strings['moduleList']['SurveyResponses'] = 'Svar från undersökning';
$app_list_strings['moduleList']['Surveys'] = 'Enkäter';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Svar På Undersökningsfrågor';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Undersökningsfrågor';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Val Undersökningsfrågor';
$app_list_strings['survey_status_list']['Draft'] = 'Utkast';
$app_list_strings['survey_status_list']['Public'] = 'Offentlig';
$app_list_strings['survey_status_list']['Closed'] = 'Stängd';
$app_list_strings['surveys_question_type']['Text'] = 'Text';
$app_list_strings['surveys_question_type']['Textbox'] = 'Textruta';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Checkruta';
$app_list_strings['surveys_question_type']['Radio'] = 'Alternativknappar';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Nedrullningslista';
$app_list_strings['surveys_question_type']['Multiselect'] = 'Flerval';
$app_list_strings['surveys_question_type']['Matrix'] = 'Matris';
$app_list_strings['surveys_question_type']['DateTime'] = 'DateTime';
$app_list_strings['surveys_question_type']['Date'] = 'Datum';
$app_list_strings['surveys_question_type']['Scale'] = 'Skala';
$app_list_strings['surveys_question_type']['Rating'] = 'Betyg';
$app_list_strings['surveys_matrix_options'][0] = 'Nöjd';
$app_list_strings['surveys_matrix_options'][1] = 'Varken Nöjd eller Missnöjd';
$app_list_strings['surveys_matrix_options'][2] = 'Missnöjd';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Väntar på bekräfta välja i, bekräfta välja i skickas inte';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Bekräfta opt in e-post sändning misslyckades';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Väntande bekräfta välja i, bekräfta välja i skickat';
$app_strings['LBL_OPT_IN'] = 'Acceptera';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Bekräftad registrering';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Avregistrerad';
$app_strings['LBL_OPT_IN_INVALID'] = 'Ogiltig';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Inaktiverad',
    'opt-in' => 'Anmäl dig',
    'confirmed-opt-in' => 'Bekräfta anmälan'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Ej accepterat',
    'opt-in' => 'Anmäl dig',
    'confirmed-opt-in' => 'Bekräfta anmälan'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'Bekräftelsemeddelandet om samtycke har lagts i e-postkön för %s e-postadress(er). ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Det går inte att skicka e-post till %s e-postadress(er) eftersom mottagarna inte har gett sitt medgivande. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s emailadress saknar giltigt id. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Tvåfaktorsautentisering misslyckades';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'Två-faktors autentiseringskod skickad.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Två-faktors autentiseringskod kunde ej skickas.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Tack för din intresseanmälan.';

$app_strings['ERR_IP_CHANGE'] = 'Din session terminerades på grund av betydande förändring av din IP-adress';
$app_strings['ERR_RETURN'] = 'Återvänd hem';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Bevilja Lösenord',
    'client_credentials' => 'Klient-inloggningsuppgifter',
    'implicit' => 'Absolut',
    'authorization_code' => 'Auktoriseringskod'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => 'minuter',
    'hour' => 'timmar',
    'day' => 'dagar',
    'week' => 'veckor',
    'month' => 'månader',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Sök (ny)',
    'UnifiedSearch' => 'Global Unifierad Sökning (kompatibilitet)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Personlig',
    'shared' => 'Delad',
    'group' => 'Grupp',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Aldrig testad',
    'success' => 'Ansluten',
    'failed' => 'Misslyckades',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'Pågående',
    'success' => 'Lyckades',
    'warning' => 'Varning',
    'error' => 'Fel',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'Alla möten har synkroniserats.',
    'up_to_date' => 'Inga nya möten att synkronisera.',
    'meetings_failed' => 'Vissa möten kunde inte synkroniseras. Kontrollera loggarna.',
    'sync_partial' => 'Vissa möten har synkroniserats. Fler väntar på grund av begränsningar.',
    'sync_failed' => 'Inga möten har synkroniserats. Kontrollera loggarna.',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'JSON API Error';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'JSON API Error har inträffat.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'API version: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Vänligen kontrollera att erforderliga fält är ifyllda';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'Json API förväntar sig att huvuddelen av begäran är JSON';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Det gick inte att validera Json Api Betalförfrågan';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Det gick inte att validera Json Api Betalförfrågan Svar';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'Json API kan inte hitta resurs';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'Json API förväntar sig "Acceptera" huvud att vara application/vnd.api+json';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'Json API förväntar sig att headern "Content-Type" ska vara application/vnd.api+json';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'Skrivbordsaviseringar är nu aktiverade för den här webbläsaren.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'Skrivbordsaviseringar är inaktiverade för den här webbläsaren. Använd dina webbläsarinställningar för att aktivera dem igen.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'Denna webbläsare stöder inte skrivbordsmeddelanden.';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'Ett fel har uppstått: ';
$app_strings['LBL_CLICK_HERE'] = 'Klicka här';
$app_strings['LBL_TO_CONTINUE'] = ' för att fortsätta.';
$app_strings['LBL_OPT_OUT'] = 'Avanmälan';
$app_strings['LBL_INVALID_EMAIL'] = 'Ogiltig';
$app_strings['LBL_PRIMARY'] = 'Primär';
$app_strings['LBL_EMAIL_ADDRESS'] = 'E-postadress';

$app_strings['IMAP_HANDLER_ERROR'] = 'FEL: {error}; nyckeln var: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: testinställningar ändrade till "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Ogiltig begäran, använd "{var}" värde.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Okänt fel uppstod, nyckeln "{key}" sparades inte.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Testinställningarna finns inte.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Nyckeln hittades inte.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Fel vid sparande av nyckel.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Okänt fel';
$app_strings['LBL_SEARCH_TITLE']                   = 'Sök';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Ange sökkriterier';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Sök';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Sök';
$app_strings['LBL_SEARCH_QUERY']                   = 'Sökfråga: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Resultat per modul: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Motor: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Antal resultat: ';
$app_strings['LBL_SEARCH_PREV'] = 'Föregående';
$app_strings['LBL_SEARCH_NEXT'] = 'Nästa';
$app_strings['LBL_SEARCH_PAGE'] = 'Sida ';
$app_strings['LBL_SEARCH_OF'] = ' av ';
$app_strings['LBL_INSIGHTS'] = 'Insikter';
$app_strings['LBL_CHARTS'] = 'Diagram';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Diagram hittades inte';
$app_strings['LBL_NO_DATA'] = 'Inget data';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Ett fel uppstod vid hämtning av metadata';
$app_strings['LBL_TOTAL'] = 'Summa';
$app_strings['LBL_ACTIONS'] = 'Åtgärder';
$app_strings['LBL_SELECT_SUBPANEL_BANNER'] = 'Välj vilka underpaneler som ska visas';
$app_strings['LBL_SELECT_ITEM'] = 'Välj ett objekt';
$app_strings['LBL_ITEMS_SELECTED'] = 'valda objekt';
$app_strings['LBL_WIDGET_NOT_FOUND'] = 'Sidkomponent kunde inte hittas';
$app_strings['LBL_BAD_CONFIG'] = 'Felaktig konfiguration';
$app_strings['LBL_CONFIG_BAD_CONTEXT'] = 'Felaktig konfiguration: kontexten är inte korrekt konfigurerad';
$app_strings['LBL_CONFIG_NO_CONFIG'] = 'Felaktig konfiguration: saknad konfiguration';
$app_strings['LBL_CONFIG_NO_STATISTICS_KEY'] = 'Felaktig konfiguration: nyckel för saknad statistik';
$app_strings['LBL_STATISTIC_ERROR'] = 'Fel vid inläsning av statistik';
$app_strings['LBL_STATISTIC_ERROR_DESC'] = 'Fel vid inläsning av statistik';
$app_strings['LBL_STATISTIC_ERROR_DESC_TOOLTIP'] = 'Fel vid inläsning av statistik. Kontakta administratören';
$app_strings['LBL_AVERAGE_CLOSED_WON_PER_YEAR'] = 'Genomsnittligt Vunna Möjligheter Per År';
$app_strings['LBL_OPPORTUNITIES_TOTAL'] = 'Totalt Möjlighetsvärde';
$app_strings['LBL_CASE_TOTAL_DAYS_OPEN'] = 'Totalt antal dagar öppna';
$app_strings['LBL_DAYS_OPEN'] = 'Dagar öppna';
$app_strings['LBL_DAYS_IN_SALE_STAGE'] = 'DAG(AR) SOM DEN HÄR AFFÄRSMÖJLIGHETEN HAR VARIT I DET HÄR FÖRSÄLJNINGSSTEGET';
$app_strings['LBL_STAT_DAYS'] = 'Dag(ar)';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'Stängt per år';
$app_strings['LBL_WAS_OPEN'] = 'Detta ärende var öppet för';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'Detta ärende var öppet för';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'Antal ärenden per konto';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'Totalt antal ärenden för det här kontot';
$app_strings['LBL_NONE_OUTSTANDING'] = 'Ingen';
$app_strings['LBL_VALIDATION_ERROR_REQUIRED'] = 'Obligatoriskt fält saknas: {{fields.field.label}}';
$app_strings['LBL_VALIDATION_ERROR_ATTACHMENT'] = 'En eller flera filbilagor är ogiltiga.';
$app_strings['LBL_VALIDATION_ERROR_CURRENCY_FORMAT'] = "Ogiltigt valutaformat. Förväntat: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_INT_FORMAT'] = "Otillåtet heltalsformat. Förväntade: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_FLOAT_FORMAT'] = "Otillåtet flyttalsformat. Förväntade: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATE_FORMAT'] = "Otillåtet datumformat. Förväntade: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATETIME_FORMAT'] = "Otillåtet datum/tidsformat. Förväntade: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_UNSUBSCRIBE_LINK'] = "Icke-transaktionella e-postmeddelanden måste innehålla en avregistreringslänk. Lägg till en spårningslänk för avregistrering, '{{ unsubscribe_link }}' eller välj ikonen: ";
$app_strings['LBL_VALIDATION_ERROR_REMOVE_UNSUBSCRIBE_LINK'] = "Transaktionella e-postmeddelanden får inte innehålla en avregistreringslänk. Ta bort '{{ unsubscribe_link }}'";
$app_strings['LBL_VALIDATION_ERROR_EMAIL_FORMAT'] = "Otillåtet e-postformat. Förväntade: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_PHONE_FORMAT'] = "Ogiltigt telefonnummer.";
$app_strings['LBL_VALIDATION_ERROR_MIN'] = "Ogiltigt värde. Värdet måste vara större än eller lika med '{{context.min}}'";
$app_strings['LBL_VALIDATION_ERROR_VERSIONING'] = "Ogiltigt format. Förväntat: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_MAX'] = "Ogiltigt värde. Värdet måste vara mindre än eller lika med '{{context.max}}'";
$app_strings['LBL_MULTIPLE_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Endast en giltig e-postadress ska vara markerad som primär";
$app_strings['LBL_DUPLICATE_EMAIL_VALIDATION_ERROR'] = "Flera poster med samma e-postadress är inte tillåtna";
$app_strings['LBL_NO_PRIMARY_EMAIL_VALIDATION_ERROR'] = "En giltig e-postadress ska vara markerad som primär";
$app_strings['LBL_NO_EM_ID'] = 'Det gick inte att hämta e-postmarknadsförings-ID';
$app_strings['LBL_VALIDATION_ERRORS'] = 'Det finns valideringsfel, kan inte utföra åtgärder.';
$app_strings['LBL_LOADING_IN_PROGRESS'] = 'Beräkningen pågår. Vänta en stund innan du försöker igen.';
$app_strings['LBL_SELECT_EMAIL_FOR_TEST'] = 'Välj mål/användare eller ange en e-postadress';
$app_strings['LBL_TYPE_TO_SEARCH'] = 'Skriv för att söka...';
$app_strings['LBL_SEARCHING'] = 'söker...';
$app_strings['LBL_NOT_FOUND'] = 'Hittades inte.';
$app_strings['LBL_SEARCH_ERROR'] = 'Fel vid sökning.';
$app_strings['LBL_FOUND'] = 'Hittad';
$app_strings['LBL_GET_RECORD_LIST_ERROR'] = 'Ett fel uppstod vid hämtning av poster';
$app_strings['LBL_NUMBER_OF_RECORDS'] = 'Antal poster';
$app_strings['LBL_FORWARD_SLASH'] = '/';
$app_strings['LBL_CASES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_INVOICES_INSIGHT'] = ' {{fields.invoices.value}} ( {{fields.default.value}} )';
$app_strings['LBL_CONTRACT_RENEWAL_TOOLTIP'] = 'Datum för nästa kontraktsförnyelse';
$app_strings['LBL_INVOICES_OVERDUE_TOOLTIP'] = 'Totalt antal förfallna fakturor';
$app_strings['LBL_ACTIVITIES_NEXT_DATE_TOOLTIP'] = 'Datum för nästa interaktion';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED_TOOLTIP'] = 'Datum för den senaste mottagna kampanjen';
$app_strings['LBL_OPEN_CASES_COUNT_TOOLTIP'] = 'Totalt antal öppna fall';
$app_strings['LBL_EVENTS_LAST_DATE_TOOLTIP'] = 'Datum för den senaste händelsen';
$app_strings['LBL_HISTORY_LAST_DATE_TOOLTIP'] = 'Datum för den senaste interaktionen';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM_TOOLTIP'] = 'Totalt antal möjligheter';
$app_strings['LBL_QUOTES_EXPIRY_TOOLTIP'] = 'Datum för nästa offerts förfallodatum';
$app_strings['LBL_DEFAULT_TOTAL_TOOLTIP'] = 'Totalt antal poster';
$app_strings['LBL_CONTRACT_RENEWAL'] = 'Förnyelsedatum';
$app_strings['LBL_INVOICES_OVERDUE'] = 'Totalt försenat';
$app_strings['LBL_ACTIVITIES_NEXT_DATE'] = 'Datum för nästa aktivitet';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED'] = 'Senast medverkande';
$app_strings['LBL_OPEN_CASES_COUNT'] = 'Öppna fall';
$app_strings['LBL_EVENTS_LAST_DATE'] = 'Deltog senast i event';
$app_strings['LBL_HISTORY_LAST_DATE'] = 'Senaste interaktion';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM'] = 'Totalt värde';
$app_strings['LBL_QUOTES_EXPIRY'] = 'Nästa förfallodatum';
$app_strings['LBL_DEFAULT_TOTAL'] = 'Summa';
$app_strings['AOS_Contracts'] = 'Kontrakt';
$app_strings['AOS_Quotes'] = 'Offerter';
$app_strings['AOS_Invoices'] = 'Fakturor';
$app_strings['LBL_PHOTO'] = 'Foto';
$app_strings['LBL_CASE_UPDATES'] = 'Händelse uppdatering';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Uppdatering gjord';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Skapa';
$app_strings['LBL_CLEAR_FILTER'] = 'Rensa filter';
$app_strings['LBL_QUICK_FILTERS'] = 'Snabbfilter';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'Filtret sparats';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'Filter-id inte definierad';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Vill du fortsätta med åtgärden?';
$app_strings['LBL_SHOW_MORE'] = 'Visa mer';
$app_strings['LBL_SHOW_LESS'] = 'Visa mindre';
$app_strings['LBL_LOAD_MORE'] = 'Ladda mer';
$app_strings['LBL_EMPTY'] = '-- Tom --';
$app_strings['LBL_OPERATOR'] = 'Operatör';
$app_strings['LBL_START'] = 'Starta';
$app_strings['LBL_END'] = 'Slut';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Felaktig konfiguration';


$app_strings['LBL_ACTION_SUCCESS'] = 'Åtgärden lyckades';

$app_strings['LBL_YES'] = 'Ja';
$app_strings['LBL_NO'] = 'Nej';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Stigande';
$app_list_strings['sort_order']['desc'] = 'Fallande';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Länka';
$app_strings['LBL_LINK_UNLINK'] = 'Länka/avlänka';
$app_strings['LBL_SAVE'] = 'Spara';
$app_strings['LBL_UNLINK_RECORD'] = 'Avlänka post';
$app_strings['LBL_DELETE_RECORD'] = 'Ta bort post';
$app_strings['LBL_EDIT_RECORD'] = 'Redigera post';
$app_strings['LBL_UNLINK_RELATIONSHIP_CONFIRM'] = 'Är du säker på att du vill avlänka denna post? Endast relationen kommer att kopplas bort. Posten kommer inte att raderas.';
$app_strings['LBL_UNLINK_RELATIONSHIP_SUCCESS'] = 'Posterna är inte längre länkade.';
$app_strings['LBL_UNLINK_RELATIONSHIP_FAILED'] = 'Det uppstod ett fel vid avlänkning av posten.';
$app_strings['LBL_ALL_RECORDS_UNLINKED'] = 'Alla poster har avlänkats';
$app_strings['LBL_SOME_RECORDS_UNLINKED_FAILED'] = 'Vissa poster kunde inte avlänkas. Mer information finns i loggarna.';
$app_strings['LBL_LINK_RELATIONSHIP_SUCCESS'] = 'Förhållandet kopplat framgångsrikt.';
$app_strings['LBL_LINK_RELATIONSHIP_FAILED'] = 'Det gick inte att länka denna relation.';
$app_strings['LBL_MODULE_NOT_FOUND'] = 'Modulen hittades inte.';
$app_strings['LBL_RECORD_NOT_FOUND'] = 'Det går inte att ladda post';
$app_strings['LBL_FILE_NOT_FOUND'] = 'Det gick inte att läsa in filen';
$app_strings['LBL_RELATIONSHIP_LOAD_ERROR'] = 'Det går inte att ladda relation';
$app_strings['LBL_NOT_LINKED'] = 'Det går inte att avlänka. Poster är inte länkade';
$app_strings['LBL_ACCESS_DENIED'] = 'Åtkomst nekad';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_SUCCESS'] = 'Poster lades till i mållistan.';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_FAILED'] = 'Det gick inte att lägga till poster i mållistan.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_SUCCESS'] = 'Kontakter lades till i mållistan.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_FAILED'] = 'Det gick inte att lägga till kontakter i mållistan.';
$app_strings['LBL_CHANGED_TO_TEXT'] = 'ändrad till';
$app_strings['LBL_RECORD_CHANGED'] = 'Post uppdaterad';
$app_strings['LBL_CREATE'] = "Skapa";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'Använd avancerad sök';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'Använd enkel sök';
$app_strings['LBL_NO_MODULE_SELECTED'] = 'Ingen modul markerad';
$app_strings['LBL_CLOSE_MENU'] = 'Stäng menyn';
$app_strings['LOGIN_INCORRECT'] = 'Felaktiga inloggningsuppgifter. Försök igen.';
$app_strings['LOGIN_TOO_MANY_FAILED'] = 'För många misslyckade inloggningsförsök. Försök igen senare.';

// PDF Engines
$app_strings['LBL_LEGACY_MPDF_ENGINE'] = 'Äldre MPDF-motor';
$app_strings['LBL_TCPDF_ENGINE'] = 'TCPDF motor';


$app_strings['ERR_INVALID_FILE_NAME'] = 'Ogiltigt filnamn:';
$app_strings['LBL_LOGGER_VALID_FILENAME_CHARACTERS'] = 'Endast alfanumeriska tecken samt ”.”, ”-” och ”_” är tillåtna';
$app_strings['LBL_LOGGER_INVALID_FILENAME'] = 'Ogiltigt filnamn för import';

$app_strings['LBL_PASSWORD_SET_NEW_VALUE_TO_RESET'] = 'Lösenordet är angivet. Ange ett värde för att välja ett nytt lösenord.';
$app_strings['LBL_VALUE_SET_PLACEHOLDER'] = 'Värdet är angivet. Ange ett nytt värde för att ersätta det nuvarande.';

$app_strings['ERR_IMAP_OAUTH_CONNECTION_ERROR'] = 'Det går inte att ansluta med OAuth-inloggning till servern för inkommande e-post. För anslutningen: ';
$app_strings['WARN_OAUTH_TOKEN_SESSION_EXPIRED'] = 'Din IMAP OAuth-session har upphört. Logga in igen i anslutningen: ';

$app_strings['ERR_OAUTH_CONNECTION_ERROR'] = 'Det går inte att ansluta med OAuth-inloggning. För anslutningen: ';

$app_strings['LBL_KEY'] = 'Nyckel';
$app_strings['LBL_VALUE'] = 'Värde';
$app_strings['LBL_OPTIONAL'] = 'Valfri';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Valfritt. Ange för att använda en specifik anslutningssträng';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Utgående konto';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Inkommande konto';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'Systemkonto';
$app_strings['LBL_FROM_SYSTEM'] = 'Skicka från system';
$app_strings['LBL_SIGNATURE'] = 'Signatur';
$app_strings['LBL_NEW_NOTIFICATION'] = "Du har {{context.unread}} nya aviseringar";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Slutförd';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Slutförd med fel';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Misslyckades';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Förfallodatum: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Aviserad: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Snabbåtgärder';
$app_strings['LBL_RELATIONSHIPS'] = 'Relationer';
$app_strings['LBL_SHOW_CC'] = 'Visa Cc';
$app_strings['LBL_SHOW_BCC'] = 'Visa Bcc';
$app_strings['LBL_CC'] = 'Cc';
$app_strings['LBL_BCC'] = 'Bcc';
$app_strings['LNK_NEW_EMAIL'] = 'Ny e-post';
$app_strings['LBL_INSERT_TEMPLATE'] = 'Infoga mall';
$app_strings['LBL_MISSING_RECORD_DATA'] = 'Saknade postdata';
$app_strings['LBL_MISSING_FIELDS_DATA'] = 'Saknade fältdata';
$app_strings['LBL_WRONG_MODULE_PROVIDED'] = 'Fel modul har angetts';
$app_strings['LBL_NO_TEMPLATE_ID_PROVIDED'] = 'Inget mall-ID har angetts';
$app_strings['LBL_TEMPLATE_NOT_FOUND'] = 'Mallen hittades inte';
$app_strings['LBL_EMAIL_MODAL_DYNAMIC_TITLE'] = 'Ny e-post{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_EMAIL_MODAL_DRAFT_DYNAMIC_TITLE'] = 'Utkast{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_CLOSE_EMAIL_MODAL'] = 'Vill du kasta det här e-postmeddelandet? (Ändringarna går förlorade)';
$app_strings['LBL_RELATED_TO_DYNAMIC'] = '{{fields.parent_type.value|uppercase}}';
$app_strings['LBL_RELATED_TO'] = 'Relaterad till';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_LABEL'] = '{{fields.smtp_from_name}}';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_SUB_LABEL'] = '{{fields.smtp_from_addr}}';
$app_strings['LBL_SMALL'] = 'Liten';
$app_strings['LBL_MEDIUM'] = 'Medel';
$app_strings['LBL_NORMAL'] = 'Normal';
$app_strings['LBL_LARGE'] = 'Stor';
$app_strings['LBL_HUGE'] = 'Mycket stor';
$app_strings['LBL_DEFAULT'] = 'Standard';
$app_strings['LBL_APPLY'] = 'Tillämpa';
$app_strings['LBL_INSERT_LINK_URL_DESCRIPTION'] = 'Infoga URL eller e-postadress:';
$app_strings['LBL_INSERT_LINK_PLACEHOLDER'] = 't.ex.: https://www.exempel.se';

$app_strings['LBL_COLOR_BLACK'] = 'Svart';
$app_strings['LBL_COLOR_FIREBRICK'] = 'Eldtegelröd';
$app_strings['LBL_COLOR_RED'] = 'Röd';
$app_strings['LBL_COLOR_SALMON'] = 'Laxrosa';
$app_strings['LBL_COLOR_BLUSH'] = 'Rosig';
$app_strings['LBL_COLOR_DARK_RED'] = 'Mörkröd';
$app_strings['LBL_COLOR_BROWN'] = 'Brun';
$app_strings['LBL_COLOR_DARK_ORANGE'] = 'Mörkorange';
$app_strings['LBL_COLOR_ORANGE'] = 'Orange';
$app_strings['LBL_COLOR_ANTIQUE_WHITE'] = 'Antikvit';
$app_strings['LBL_COLOR_SADDLE_BROWN'] = 'Sadelbrun';
$app_strings['LBL_COLOR_GOLDENROD'] = 'Gyllene';
$app_strings['LBL_COLOR_GOLD'] = 'Guld';
$app_strings['LBL_COLOR_YELLOW'] = 'Gul';
$app_strings['LBL_COLOR_LIGHT_YELLOW'] = 'Ljusgul';
$app_strings['LBL_COLOR_DARK_SLATE_GRAY'] = 'Mörk skiffergrå';
$app_strings['LBL_COLOR_DARK_GREEN'] = 'Mörkgrön';
$app_strings['LBL_COLOR_GREEN'] = 'Grön';
$app_strings['LBL_COLOR_LIME'] = 'Limegrön';
$app_strings['LBL_COLOR_HONEYDEW'] = 'Honungsdagg';
$app_strings['LBL_COLOR_TEAL'] = 'Blågrön';
$app_strings['LBL_COLOR_TURQUOISE'] = 'Turkos';
$app_strings['LBL_COLOR_AQUA'] = 'Aqua';
$app_strings['LBL_COLOR_PALE_TURQUOISE'] = 'Ljusturkos';
$app_strings['LBL_COLOR_AZURE'] = 'Azurblå';
$app_strings['LBL_COLOR_NAVY_BLUE'] = 'Marinblå';
$app_strings['LBL_COLOR_MEDIUM_BLUE'] = 'Mellanblå';
$app_strings['LBL_COLOR_BLUE'] = 'Blå';
$app_strings['LBL_COLOR_LIGHT_BLUE'] = 'Ljusblå';
$app_strings['LBL_COLOR_ALICE_BLUE'] = 'Aliceblå';
$app_strings['LBL_COLOR_INDIGO'] = 'Indigo';
$app_strings['LBL_COLOR_PATRIARCH_PURPLE'] = 'Patriarklila';
$app_strings['LBL_COLOR_VIOLET_PURPLE'] = 'Violettlila';
$app_strings['LBL_COLOR_PLUM'] = 'Plommonlila';
$app_strings['LBL_COLOR_LAVENDER'] = 'Lavendel';
$app_strings['LBL_COLOR_DIM_GRAY'] = 'Dämpad grå';
$app_strings['LBL_COLOR_GRAY'] = 'Grå';
$app_strings['LBL_COLOR_DARK_GRAY'] = 'Mörkgrå';
$app_strings['LBL_COLOR_LIGHT_GRAY'] = 'Ljusgrå';
$app_strings['LBL_COLOR_WHITE'] = 'Vit';

$app_strings['LBL_BOLD'] = 'Fet';
$app_strings['LBL_ITALIC'] = 'Kursiv';
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'Infoga variabel';
$app_strings['LBL_UNDERLINE'] = 'Understruken';
$app_strings['LBL_STRIKETHROUGH'] = 'Genomstruken';
$app_strings['LBL_FONT_FACE'] = 'Typsnitt';
$app_strings['LBL_TEXT_SIZE'] = 'Textstorlek';
$app_strings['LBL_TEXT_COLOR'] = 'Textfärg';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'Textmarkering';
$app_strings['LBL_LINK'] = 'Länka';
$app_strings['LBL_UNORDERED_LIST'] = 'Punktlista';
$app_strings['LBL_ORDERED_LIST'] = 'Numrerad lista';
$app_strings['LBL_QUOTE'] = 'Citat';
$app_strings['LBL_UNQUOTE'] = 'Ta bort citat';
$app_strings['LBL_ALIGN'] = 'Justera';
$app_strings['LBL_ALIGN_LEFT'] = 'Vänster';
$app_strings['LBL_ALIGN_CENTER'] = 'Centrera';
$app_strings['LBL_ALIGN_RIGHT'] = 'Höger';
$app_strings['LBL_JUSTIFY'] = 'Marginaljustera';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'Textriktning: vänster till höger';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'Textriktning: höger till vänster';
$app_strings['LBL_CLEAR_FORMATTING'] = 'Rensa formatering';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'Avregistreringslänk';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'Minska indrag';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'Öka indrag';

// Day and Time labels
$app_strings['LBL_SUN'] = 'Söndag';
$app_strings['LBL_MON'] = 'Måndag';
$app_strings['LBL_TUE'] = 'Tisdag';
$app_strings['LBL_WED'] = 'Onsdag';
$app_strings['LBL_THU'] = 'Torsdag';
$app_strings['LBL_FRI'] = 'Fredag';
$app_strings['LBL_SAT'] = 'Lördag';
$app_strings['LBL_ALL'] = 'Varje dag';
$app_strings['LBL_EVERY'] = 'Varje';
$app_strings['LBL_ON_THE'] = 'Den';
$app_strings['LBL_RANGE'] = 'till';
$app_strings['LBL_FROM'] = 'Från';
$app_strings['LBL_AND'] = 'och';
$app_strings['LBL_MINS'] = 'Min';
$app_strings['LBL_MINUTES'] = 'minuter';
$app_strings['LBL_HOUR'] = 'timmar';
$app_strings['LBL_HOUR_SING'] = 'timme';
$app_strings['LBL_OFTEN'] = 'Så ofta som möjligt.';
$app_strings['LBL_MIN_MARK'] = 'minutmarkering';
$app_strings['LBL_INBOUND_EMAIL'] = 'Inkommande e-post';

$app_strings['LBL_LEGEND'] = 'Förklaring';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'E-postmarknadsföringen kan inte schemaläggas eftersom den inte är avschemalagd';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'Felaktigt post-ID';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'Testposter har tagits bort.';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'Det gick inte att hämta ID:t för e-postmarknadsföringen';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'Det gick inte att ta bort testposterna. Mer information finns i loggarna';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'Sektionsnyckel har inte definierats';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'Finns det ett studsmeddelande?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'Är utgående e-post ansluten?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'Inställningar';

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

$app_strings['LBL_CRON_LAST_RUN'] = 'Senaste lyckade körning';
$app_strings['LBL_CRON_LAST_USER_TO_RUN'] = 'Senaste användare som körde schemaläggarna';
$app_strings['LBL_LAST_RUN_VALUE'] = '{{ fields.lastRun.value }}';
$app_strings['LBL_LAST_USER_RUN_VALUE'] = '{{ fields.user.value }}';
$app_strings['LBL_RUN_USER_INVALID'] = 'Den här användaren ingår inte i konfigurationsinställningen `allowed_cron_users`. Därför lyckades inte den senaste körningen';
$app_strings['LBL_SCHEDULERS_NEVER_RUN'] = 'Schemaläggarna har aldrig körts.';
$app_strings['LBL_MARKETING_ITEMS_PER_RUN'] = 'Antal marknadsföringsobjekt per körning';
$app_strings['LBL_EMAILS_PER_RUN'] = 'Antal kampanjmeddelanden per körning';
$app_strings['LBL_TRACKERS_ENABLED'] = 'Spårning aktiverad';
$app_strings['LBL_TRACKER_LINKS_ENABLED'] = 'Spårningslänkar aktiverade';

$app_strings['LBL_MARKETING_ITEMS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_marketing_items_per_run.value }}';
$app_strings['LBL_EMAILS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_per_run.value }}';
$app_strings['LBL_EMAILS_MAX_RETRIES'] = 'Maximalt antal försök för kampanjmeddelanden';
$app_strings['LBL_EMAILS_MAX_RETRIES_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_max_retries.value }}';
$app_strings['LBL_EMAILS_THRESHOLD'] = 'Feltröskel per batch för kampanjmeddelanden';
$app_strings['LBL_EMAILS_THRESHOLD_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_threshold.value }}';
$app_strings['LBL_TRACKERS_ENABLED_DYNAMIC_LABEL'] = '{{ fields.trackers_enabled.value }}';
$app_strings['LBL_UNSUBSCRIBE'] = 'Avregistrera';
$app_strings['LBL_INACTIVE'] = 'Inaktiv';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'Diagram och underpaneler visar för närvarande data som genererats från testmeddelanden.';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'Fillagringstypen är inte angiven för fältet. Det går inte att ladda upp filen.';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'Fillagringstypen är inte giltig för fältet. Det går inte att ladda upp filen.';
$app_strings['LBL_UPLOAD'] = 'Ladda upp';
$app_strings['LBL_UPLOAD_FAILED'] = 'Uppladdningen misslyckades. Försök igen senare';
$app_strings['LBL_UPLOADING'] = 'Laddar upp';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'Ladda upp från filer';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Bifoga dokument';
$app_strings['LBL_FILE_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'Klicka eller dra en fil hit för att ladda upp den';
$app_strings['LBL_ATTACHMENTS_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'Dra och släpp en fil här för att ladda upp den';
$app_strings['LBL_SOME_ATTACHMENTS_FAILED'] = 'Vissa bilagor kunde inte laddas upp. Mer information finns i loggarna.';
$app_strings['LBL_UPLOAD_IMAGE'] = 'Ladda upp bild';
$app_strings['LBL_DOWNLOAD_IMAGE'] = 'Hämta bild';
$app_strings['LBL_PREVIEW_IMAGE'] = 'Förhandsvisa bild';
$app_strings['LBL_UPLOAD_IMAGE_DESCRIPTION'] = 'Klicka eller dra en bild hit för att ladda upp den';
$app_strings['LBL_INVALID_PROCESS_OPTIONS'] = 'Ogiltiga processalternativ. Mer information finns i loggarna.';
$app_strings['LBL_TEMPORARY'] = 'Tillfällig';
$app_strings['LBL_MAX_FILE_SIZE_EXCEEDED'] = 'Filen överskrider den högsta tillåtna storleken.';
$app_strings['LBL_UNSUPPORTED_IMAGE_TYPE'] = 'Bildtypen stöds inte.';
$app_strings['LBL_UNSUPPORTED_FILE_TYPE'] = 'Filtypen stöds inte.';
$app_strings['LBL_UNSUPPORTED_IMAGE_FILE_TYPE'] = 'Den här bildtypen stöds inte.';
$app_strings['LBL_MALWARE_DETECTED'] = 'Skadlig programvara upptäcktes i den uppladdade filen. Uppladdningen har avvisats.';

$app_strings['LBL_DEFAULT_OUTBOUND_NOT_SET'] = 'Det gick inte att hämta standardkontot för utgående e-post';
$app_strings['LBL_SMTP_UNABLE_TO_CONNECT']='Det går inte att ansluta till SMTP-servern med de aktuella inställningarna för utgående e-post.';
$app_strings['LBL_DEFAULT_OUTBOUND_NOT_CONFIGURED'] = 'Kontot för utgående e-post är inte korrekt konfigurerat.';

$app_strings['LBL_CRON_UNRECOMMENDED_USER'] = 'Du kör för närvarande som root. Det rekommenderas inte. Vill du fortsätta (y,n)? ';
$app_strings['LBL_UNKNOWN_USER'] = 'Okänd användare';

$app_strings['LBL_DRAFTS'] = 'Utkast';
$app_strings['LBL_DRAFT_ITEM_LAST_MODIFIED'] = '{{fields.date_modified.value}}';
$app_strings['LBL_DRAFT_ITEM_TO_EMPTY'] = 'Inga mottagare';
$app_strings['LBL_DRAFT_ITEM_TO'] = '{{fields.to_addrs_names.valueList|filter:primary=true:attributeKey=name}}';
$app_strings['LBL_DRAFT_ITEM_TO_ICON'] = '{{fields.to_icon_type.value}}';
$app_strings['LBL_DRAFTS_TOTAL'] = '{{fields.count.value}}';
$app_strings['LBL_DRAFTS_DELETED_SUCCESSFULLY'] = 'Utkast har tagits bort.';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'Utkastet har tagits bort.';
$app_strings['LBL_DRAFTS_DELETED_UNSUCCESSFULLY'] = 'Det gick inte att ta bort utkasten. Mer information finns i loggarna.';
$app_strings['LBL_DRAFT_DELETED_UNSUCCESSFULLY'] = 'Det gick inte att ta bort utkastet. Mer information finns i loggarna.';
$app_strings['LBL_OPEN_DRAFT'] = 'Öppna utkast';
$app_strings['LBL_DELETE_DRAFT'] = 'Ta bort utkast';
$app_strings['LBL_UNABLE_TO_GET_DRAFT_ID'] = 'Det gick inte att hämta utkastets ID.';
$app_strings['LBL_UNABLE_TO_DELETE_DRAFT'] = 'Det gick inte att ta bort utkastet.';
$app_strings['LBL_EMAIL_NOT_DRAFT'] = 'E-postmeddelandet är inte längre ett utkast.';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'Utkastet har tagits bort.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'Du kan inte ta bort den senaste revisionen av ett dokument.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Det går inte att hitta dokumentet för att ta bort revisionen eftersom inget dokument-ID har angetts.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Det går inte att hitta dokumentrevisionen att ta bort eftersom inget post-ID har angetts.';
$app_strings['LBL_DELETE_REVISION_CONFIRM'] = 'Vill du ta bort den här revisionen?';
$app_strings['LBL_DOCUMENT_NOT_FOUND'] = 'Dokumentet hittades inte.';
$app_strings['LBL_EMAIL_ATTACHMENT_DOCUMENT_DELETED'] = 'Ett eller flera bifogade dokument har tagits bort och kan inte skickas.';
$app_strings['LBL_EMAIL_ATTACHMENT_NOT_ACCESSIBLE'] = 'Du saknar åtkomst till en eller flera bilagor, så meddelandet skickades inte.';

$app_strings['LBL_DISMISS_INVALID_STATUS'] = 'Den här posten kan inte avfärdas medan den fortfarande pågår.';
$app_strings['LBL_DISMISS_FAILED'] = 'Det gick inte att avfärda. Försök igen.';
$app_strings['LBL_RERUN_NOT_ELIGIBLE'] = 'Den här posten kan inte köras igen. Den har kanske inte slutförts med fel, eller så stöds inte omkörning.';
$app_strings['LBL_RETRY_FAILED_NOT_ELIGIBLE'] = 'Den här posten kan inte försökas igen. Den har kanske inte slutförts med fel, eller så stöds inte nytt försök.';
$app_strings['LBL_ASYNC_TASK_UNSUPPORTED_MODULE'] = 'Den här modulen stöder inte asynkrona aktivitetsåtgärder.';
$app_strings['LBL_RERUN_SUCCESS'] = 'Aktiviteten har köats på nytt och startar om från början.';
$app_strings['LBL_RETRY_FAILED_SUCCESS'] = 'Misslyckade objekt har köats på nytt för bearbetning.';

$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_SIBLING_RUNNING'] = 'Den här migreringen kan inte köras medan "Migrate Google Calendar Users Sync" väntar eller körs.';
$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_USERS_SIBLING_RUNNING'] = 'Den här migreringen kan inte köras medan "Migrate Google Calendar Sync" väntar eller körs.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'Du kan inte ta bort den senaste revisionen av ett dokument.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Det går inte att hitta dokumentet för att ta bort revisionen eftersom inget dokument-ID har angetts.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Det går inte att hitta dokumentrevisionen att ta bort eftersom inget post-ID har angetts.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'Du kan inte ta bort den senaste revisionen av ett dokument.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Det går inte att hitta dokumentet för att ta bort revisionen eftersom inget dokument-ID har angetts.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Det går inte att hitta dokumentrevisionen att ta bort eftersom inget post-ID har angetts.';

$app_list_strings['email_import_timeframe_start_dom'] = [
    '-1 year' => '1 år',
    '-6 months' => '6 månader',
    '-3 months' => '3 månader',
    '-30 days' => '30 dagar',
    '-15 days' => '15 dagar',
    '-5 days' => '5 dagar',
    '-1 days' => '1 dag',
    '0 days' => '0 dagar',
];

$app_strings['LBL_NOT_AUTHORIZED'] = 'Obehörig';

$app_strings['LBL_AUTOFILL_MISSING_RELATE_MODULE'] = 'Autofyllning misslyckades: relaterad modul är inte konfigurerad.';
$app_strings['LBL_AUTOFILL_MISSING_RELATE_ID'] = 'Autofyllning misslyckades: ingen relaterad post vald.';
$app_strings['LBL_AUTOFILL_MISSING_UPDATE_FIELDS'] = 'Autofyllning misslyckades: inga fält konfigurerade för uppdatering.';

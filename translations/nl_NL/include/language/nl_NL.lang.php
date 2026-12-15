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
    'language_pack_name' => 'Netherlands (Dutch) - nl_NL',
    'moduleList' => array(
        'Home' => 'Start',
        'ResourceCalendar' => 'Bron agenda',
        'Contacts' => 'Contactpersonen',
        'Accounts' => 'Organisaties',
        'Alerts' => 'Waarschuwingen',
        'Opportunities' => 'Kansen',
        'Cases' => 'Verzoeken',
        'Notes' => 'Notities',
        'Calls' => 'Telefoongesprekken',
        'TemplateSectionLine' => 'Sjabloon sectie lijn',
        'Calls_Reschedule' => 'Oproepen opnieuw plannen',
        'Emails' => 'E-mails',
        'EAPM' => 'EAPM',
        'Meetings' => 'Afspraken',
        'Tasks' => 'Taken',
        'Calendar' => 'Agenda',
        'Leads' => 'Kansen',
        'Currencies' => 'Valuta',
        'Activities' => 'Activiteiten',
        'Bugs' => 'Fouten',
        'Feeds' => 'RSS',
        'iFrames' => 'Portal',
        'TimePeriods' => 'Termijnen',
        'ContractTypes' => 'Contract Typen',
        'Schedulers' => 'Taakplanners',
        'Project' => 'Projecten',
        'ProjectTask' => 'Project taak',
        'Campaigns' => 'Campagnes',
        'CampaignLog' => 'Campage logboek',
        'Documents' => 'Documenten',
        'DocumentRevisions' => 'Document revisie',
        'Connectors' => 'Connector instellingen',
        'Roles' => 'Rollen',
        'Notifications' => 'Berichten',
        'Sync' => 'Synchroniseer',
        'CalendarAccount' => 'Kalender Accounts',
        'Users' => 'Gebruikers',
        'Employees' => 'Personeel',
        'Administration' => 'Administratie',
        'ACLRoles' => 'Rollen',
        'InboundEmail' => 'Inkomende Email Accounts',
        'Releases' => 'Uitgave',
        'Prospects' => 'Doelen',
        'Queues' => 'Wachtrij',
        'EmailMarketing' => 'E-mail marketing',
        'EmailTemplates' => 'Email - Sjablonen',
        'ProspectLists' => 'Verzendlijsten',
        'SavedSearch' => 'Opgeslagen Zoekopdrachten',
        'UpgradeWizard' => 'Upgradewizard',
        'Trackers' => 'Traceerbare URL"s',
        'TrackerSessions' => 'Tracker Sessies',
        'TrackerQueries' => 'Tracker queries',
        'FAQ' => 'Veelgestelde vragen (FAQ)',
        'Newsletters' => 'Nieuwsbrief',
        'SugarFeed' => 'SuiteCRM feed',
        'SugarFavorites' => 'SuiteCRM Favorieten',

        'OAuthKeys' => 'OAuth consument sleutels',
        'OAuthTokens' => 'OAuth Tokens',
        'OAuth2Clients' => 'OAuth Clients',
        'OAuth2Tokens' => 'OAuth Tokens',
        'OAuth2AuthCodes' => 'OAuth Autorisatie code',
    ),

    'moduleListSingular' => array(
        'Home' => 'Start',
        'Dashboard' => 'Controlepaneel',
        'Contacts' => 'Contactpersoon',
        'Accounts' => 'Opdrachtgever',
        'Opportunities' => 'Kans',
        'Cases' => 'Verzoek',
        'Notes' => 'Notitie',
        'Calls' => 'Telefoongesprekken',
        'Emails' => 'E-mails',
        'EmailTemplates' => 'Email template',
        'Meetings' => 'Afspraak',
        'Tasks' => 'Taken',
        'Calendar' => 'Agenda',
        'Leads' => 'Lead',
        'Activities' => 'Activiteiten',
        'History' => 'Geschiedenis',
        'Bugs' => 'Bugs',
        'KBDocuments' => 'Kennisbank',
        'Feeds' => 'RSS',
        'iFrames' => 'Mijn sites',
        'TimePeriods' => 'Tijd Perioden',
        'Project' => 'Project',
        'ProjectTask' => 'Project Taken',
        'Prospects' => 'Doelen',
        'Campaigns' => 'Campagnes',
        'Documents' => 'Document',
        'Sync' => 'Synchroniseren',
        'Users' => 'Gebruiker',
        'SugarFavorites' => 'SuiteCRM Favorieten',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Ja',
        '2' => 'Nee',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Analist',
        'Competitor' => 'Concurrent',
        'Customer' => 'Klant',
        'Integrator' => 'Integrator',
        'Investor' => 'Investeerder',
        'Partner' => 'Partner',
        'Press' => 'Pers',
        'Prospect' => 'Prospect',
        'Reseller' => 'Wederverkoper',
        'Other' => 'Overige',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'Kleding',
        'Banking' => 'Banken',
        'Biotechnology' => 'Biotechnologie',
        'Chemicals' => 'Chemisch',
        'Communications' => 'Communicatie',
        'Construction' => 'Bouw',
        'Consulting' => 'Advies',
        'Education' => 'Opleidingen',
        'Electronics' => 'Electronica',
        'Energy' => 'Energie',
        'Engineering' => 'Ingenieurswerk',
        'Entertainment' => 'Ontspanning',
        'Environmental' => 'Milieu',
        'Finance' => 'Financieel',
        'Government' => 'Overheid',
        'Healthcare' => 'Gezondheidszorg',
        'Hospitality' => 'Horeca',
        'Insurance' => 'Verzekeringen',
        'Machinery' => 'Machines',
        'Manufacturing' => 'Fabricage',
        'Media' => 'Media',
        'Not For Profit' => 'Non-profit',
        'Recreation' => 'Recreatie',
        'Retail' => 'Detailhandel',
        'Shipping' => 'Verzendkosten',
        'Technology' => 'Technologie',
        'Telecommunications' => 'Telecommunicatie',
        'Transportation' => 'Transport',
        'Utilities' => 'Nutsbedrijven',
        'Other' => 'Overige',
    ),
    'lead_source_default_key' => 'Zelf gegenereerd',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Koude acquisitie',
        'Existing Customer' => 'Bestaande klant',
        'Self Generated' => 'Zelf gegenereerd',
        'Employee' => 'Werknemer',
        'Partner' => 'Partner',
        'Public Relations' => 'PR',
        'Direct Mail' => 'Direct mail',
        'Conference' => 'Conferentie',
        'Trade Show' => 'Beurs',
        'Web Site' => 'Website',
        'Word of mouth' => 'Mond tot mond',
        'Email' => 'E-mail',
        'Campaign' => 'Campagne',
        'Other' => 'Overige',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Bestaande business',
        'New Business' => 'Nieuwe business',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Opbrengst',
        'Investment' => 'Investering',
        'Expected_Revenue' => 'Verwachtte opbrengst',
        'Budget' => 'Budget',

    ),
    'subpanel_pagination_type' => [
        'pagination' => 'Paginering',
        'load-more' => 'Meer laden'
    ],
    'listview_pagination_type' => [
        'pagination' => 'Paginering',
        'load-more' => 'Meer laden'
    ],
    'record_modal_pagination_type' => [
        'pagination' => 'Paginering',
        'load-more' => 'Meer laden'
    ],
    //Note:  do not translate opportunity_relationship_type_default_key
//       it is the key for the default opportunity_relationship_type_dom value
    'opportunity_relationship_type_default_key' => 'Primaire besluitvormer',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Primaire besluitvormer',
        'Business Decision Maker' => 'Zakelijke besluitvormer',
        'Business Evaluator' => 'Zakelijke evaluatie',
        'Technical Decision Maker' => 'Technisch besluitvormer',
        'Technical Evaluator' => 'Technische Evaluatie',
        'Executive Sponsor' => 'Sponsor',
        'Influencer' => 'Beinvloeder',
        'Other' => 'Overige',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primaire contactpersoon',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Primaire contactpersoon',
        'Alternate Contact' => 'Alternatief Contactpersoon',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => '15 dagen',
        'Net 30' => '30 dagen',
    ),
    'sales_stage_default_key' => 'Klantwerving',
    'sales_stage_dom' => array(
        'Prospecting' => 'Klantwerving',
        'Qualification' => 'Kwalificatie',
        'Needs Analysis' => 'Behoefte analyse',
        'Value Proposition' => 'Maken van propositie',
        'Id. Decision Makers' => 'Identificeer besluitmakers',
        'Perception Analysis' => 'Perceptie analyse',
        'Proposal/Price Quote' => 'Offerte/Prijsvoorstel',
        'Negotiation/Review' => 'Onderhandeling',
        'Closed Won' => 'Gewonnen',
        'Closed Lost' => 'Verloren',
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
        'Call' => 'Telefoongesprek',
        'Meeting' => 'Afspraak',
        'Task' => 'Taak',
        'Email' => 'E-mail',
        'Note' => 'Notitie',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'Dhr.',
        'Ms.' => 'Juffrouw.',
        'Mrs.' => 'Mevr.',
        'Miss' => 'Mej',
        'Dr.' => 'Dr.',
        'Prof.' => 'Prof.',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Best URL (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 minuut ervoor',
        300 => '5 minuten ervoor',
        600 => '10 minuten ervoor',
        900 => '15 minuten ervoor',
        1800 => '30 minuten ervoor',
        3600 => '1 uur ervoor',
        7200 => '2 uur ervoor',
        10800 => '3 uur ervoor',
        18000 => '5 uur ervoor',
        86400 => '1 dag ervoor',
    ),

    // snooze for alerts
    'snooze_alert_timer' => array(
        60 => 'Uitstellen voor 1 minuut',
        300 => 'Uitstellen voor 5 minuten',
        600 => 'Uitstellen voor 10 minuten',
        900 => 'Uitstellen voor 15 minuten',
        1800 => 'Uitstellen voor 30 minuten',
        3600 => 'Uitstellen voor 1 uur',
        7200 => 'Uitstellen voor 2 uren',
        10800 => 'Uitstellen voor 3 uren',
        18000 => 'Uitstellen voor 5 uren',
        86400 => 'Uitstellen voor 1 dag',
    ),

    'snooze_alert_timer_simple' => array(
        60 => '1 minuut',
        300 => '5 minuten',
        600 => '10 minuten',
        900 => '15 minuten',
        1800 => '30 minuten',
        3600 => '1 uur',
        7200 => '2 uur',
        10800 => '3 uur',
        18000 => '5 uur',
        86400 => '1 dag',
    ),

    'task_priority_default' => 'Middel',
    'task_priority_dom' => array(
        'High' => 'Hoog',
        'Medium' => 'Middel',
        'Low' => 'Laag',
    ),
    'task_status_default' => 'Niet gestart',
    'task_status_dom' => array(
        'Not Started' => 'Niet gestart',
        'In Progress' => 'In Bewerking',
        'Completed' => 'Compleet',
        'Pending Input' => 'Wacht op invoer',
        'Deferred' => 'Uitgestelt',
    ),
    'meeting_status_default' => 'Gepland',
    'meeting_status_dom' => array(
        'Planned' => 'Gepland',
        'Held' => 'Gehouden',
        'Not Held' => 'Niet Gehouden',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'WebEx',
    ),
    'meeting_type_dom' => array(
        'Other' => 'Overige',
        'Sugar' => 'SuiteCRM',
    ),
    'call_status_default' => 'Gepland',
    'call_status_dom' => array(
        'Planned' => 'Gepland',
        'Held' => 'Gehouden',
        'Not Held' => 'Niet gehouden',
    ),
    'call_direction_default' => 'Uitgaand',
    'call_direction_dom' => array(
        'Inbound' => 'Inkomend',
        'Outbound' => 'Uitgaand',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'Nieuw',
        'Assigned' => 'Toegewezen',
        'In Process' => 'In wachtrij?',
        'Converted' => 'Geconverteerd',
        'Recycled' => 'Opnieuw',
        'Dead' => 'Dood',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'Hoog',
        'P2' => 'Middel',
        'P3' => 'Laag',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Normale gebruiker',
        'Administrator' => 'Beheerder',
    ),
    'user_status_dom' => array(
        'Active' => 'Actief',
        'Inactive' => 'Inactief',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'E-mail Code',
    ),
    'employee_status_dom' => array(
        'Active' => 'Actief',
        'Terminated' => 'Beeindigd',
        'Leave of Absence' => 'Afwezig',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'MSN',
        'Yahoo!' => 'Yahoo!',
        'AOL' => 'AOL',
    ),
    'project_task_priority_options' => array(
        'High' => 'Hoog',
        'Medium' => 'Middel',
        'Low' => 'Laag',
    ),
    'project_task_priority_default' => 'Middel',

    'project_task_status_options' => array(
        'Not Started' => 'Niet gestart',
        'In Progress' => 'In behandeling',
        'Completed' => 'Voltooid',
        'Pending Input' => 'Wacht op invoer',
        'Deferred' => 'Uitgesteld',
    ),
    'project_task_utilization_options' => array(
        '0' => 'geen',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Concept',
        'In Review' => 'Wacht op review',
        'Underway' => 'Onderweg',
        'On_Hold' => 'In de wacht',
        'Completed' => 'Voltooid',
    ),
    'project_status_default' => 'Concept',

    'project_duration_units_dom' => array(
        'Days' => 'Dagen',
        'Hours' => 'Uren',
    ),

    'activity_status_type_dom' => array(
        '' => '--Geen--',
        'active' => 'Actief',
        'inactive' => 'Inactief',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Organisaties',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Organisatie',
        'Opportunities' => 'Kans',
        'Cases' => 'Verzoek',
        'Leads' => 'Lead',
        'Contacts' => 'Contactpersoon', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Fout',
        'Project' => 'Project',

        'Prospects' => 'Doel',
        'ProjectTask' => 'Projecttaak',

        'Tasks' => 'Taak',

        'AOS_Contracts' => 'Contract',
        'AOS_Invoices' => 'Factuur',
        'AOS_Quotes' => 'Offerte',
        'AOS_Products' => 'Product',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Organisatie',
        'Contacts' => 'Contactpersoon',
        'Opportunities' => 'Kans',
        'Campaigns' => 'Campagne',
        'Tasks' => 'Taak',
        'Emails' => 'E-mail',

        'Bugs' => 'Fout',
        'Project' => 'Project',
        'ProjectTask' => 'Projecttaak',
        'Prospects' => 'Doel',
        'Cases' => 'Verzoek',
        'Leads' => 'Lead',

        'Meetings' => 'Afspraak',
        'Calls' => 'Telefoongesprek',

        'AOS_Contracts' => 'Contract',
        'AOS_Invoices' => 'Factuur',
        'AOS_Quotes' => 'Offerte',
        'AOS_Products' => 'Product',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Organisatie',
        'Contacts' => 'Contactpersoon',
        'Tasks' => 'Taak',
        'Opportunities' => 'Kans',

        'Bugs' => 'Fout',
        'Cases' => 'Verzoek',
        'Leads' => 'Lead',

        'Project' => 'Project',
        'ProjectTask' => 'Projecttaak',

        'Prospects' => 'Doel',

        'AOS_Contracts' => 'Contract',
        'AOS_Invoices' => 'Factuur',
        'AOS_Quotes' => 'Offerte',
        'AOS_Products' => 'Product',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Offertes',
        'AOS_Invoices' => 'Facturen',
        'AOS_Contracts' => 'Contracten',
    ),
    'issue_priority_default_key' => 'Middel',
    'issue_priority_dom' => array(
        'Urgent' => 'Dringend',
        'High' => 'Hoog',
        'Medium' => 'Middel',
        'Low' => 'Laag',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Geaccepteerd',
        'Duplicate' => 'Duplicaat',
        'Closed' => 'Gesloten',
        'Out of Date' => 'Verouderd',
        'Invalid' => 'Ongeldig',
    ),

    'issue_status_default_key' => 'Nieuw',
    'issue_status_dom' => array(
        'New' => 'Nieuw',
        'Assigned' => 'Toegewezen',
        'Closed' => 'Gesloten',
        'Pending' => 'Lopende',
        'Rejected' => 'Afgewezen',
    ),

    'bug_priority_default_key' => 'Middel',
    'bug_priority_dom' => array(
        'Urgent' => 'Urgent',
        'High' => 'Hoog',
        'Medium' => 'Middel',
        'Low' => 'Laag',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Geaccepteerd',
        'Duplicate' => 'Duplicaat',
        'Fixed' => 'Opgelost',
        'Out of Date' => 'Verouderd',
        'Invalid' => 'Ongeldig',
        'Later' => 'Later',
    ),
    'bug_status_default_key' => 'Nieuw',
    'bug_status_dom' => array(
        'New' => 'Nieuw',
        'Assigned' => 'Toegewezen',
        'Closed' => 'Gesloten',
        'Pending' => 'Lopende',
        'Rejected' => 'Afgewezen',
    ),
    'bug_type_default_key' => 'Fout',
    'bug_type_dom' => array(
        'Defect' => 'Gebroken',
        'Feature' => 'Uitbreiding',
    ),
    'case_type_dom' => array(
        'Administration' => 'Administratie',
        'Product' => 'Product',
        'User' => 'Gebruiker',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Intern',
        'Forum' => 'Discussieforums',
        'Web' => 'Web',
        'InboundEmail' => 'E-mail',
    ),

    'file_field_storage_type_dom' => [
        'private-documents' => 'Privé Documenten',
        'public-documents' => 'Openbare documenten',
        'archived-documents' => 'Gearchiveerde documenten',
    ],


    'image_field_storage_type_dom' => [
        'private-images' => 'Privé afbeeldingen',
        'public-images' => 'Openbare afbeeldingen',
    ],

    'product_category_default_key' => '',
    'product_category_dom' => array(
        '' => '',
        'Accounts' => 'Organisaties',
        'Activities' => 'Activiteiten',
        'Bugs' => 'Fouten',
        'Calendar' => 'Agenda',
        'Calls' => 'Telefoongesprekken',
        'Campaigns' => 'Campagnes',
        'Cases' => 'Verzoeken',
        'Contacts' => 'Contactpersonen',
        'Currencies' => 'Valuta',
        'Dashboard' => 'Dashboard',
        'Documents' => 'Documenten',
        'Emails' => 'E-mails',
        'Feeds' => 'Feed',
        'Forecasts' => 'Vooruitzichten',
        'Help' => 'Hulp',
        'Home' => 'Start',
        'Leads' => 'Kansen',
        'Meetings' => 'Afspraken',
        'Notes' => 'Notities',
        'Opportunities' => 'Kansen',
        'Outlook Plugin' => 'Outlook plugin',
        'Projects' => 'Projecten',
        'Quotes' => 'Offertes',
        'Releases' => 'Releases',
        'RSS' => 'RSS',
        'Studio' => 'Studio',
        'Upgrade' => 'Upgrade',
        'Users' => 'Gebruikers',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Planning',
        'Active' => 'Actief',
        'Inactive' => 'Inactief',
        'Complete' => 'Voltooid',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Telesales',
        'Mail' => 'E-mail',
        'Email' => 'E-mail',
        'Print' => 'Afdrukken',
        'Web' => 'Internet',
        'Radio' => 'Radio',
        'Television' => 'Televisie',
        'NewsLetter' => 'Nieuwsbrief',
        'Survey' => 'Enquête',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Wekelijks',
        'Monthly' => 'Maandelijks',
        'Quarterly' => 'Per Kwartaal',
        'Annually' => 'Jaarlijk',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'januari',
        '2' => 'februari',
        '3' => 'Maart',
        '4' => 'April',
        '5' => 'Mei',
        '6' => 'Juni',
        '7' => 'Juli',
        '8' => 'Augustus',
        '9' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'December',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'jan',
        '2' => 'feb',
        '3' => 'mar',
        '4' => 'apr',
        '5' => 'Mei',
        '6' => 'jun',
        '7' => 'jul',
        '8' => 'aug',
        '9' => 'sep',
        '10' => 'oct',
        '11' => 'nov',
        '12' => 'dec',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Zondag',
        '2' => 'Maandag',
        '3' => 'Dinsdag',
        '4' => 'Woensdag',
        '5' => 'Donderdag',
        '6' => 'Vrijdag',
        '7' => 'Zaterdag',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Zon',
        '2' => 'maa',
        '3' => 'din',
        '4' => 'woe',
        '5' => 'don',
        '6' => 'vrij',
        '7' => 'zat',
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
        'personal' => 'Persoonlijke',
        'group' => 'Groep',
        'bounce' => 'Terugkaatsen',
    ],

    'dom_inbound_email_auth_types' => [
        'basic' => 'Basis authenticatie',
        'oauth' => 'OAuth',
    ],

    'dom_outbound_email_auth_types' => [
        'no_auth' => 'No Auth',
        'basic' => 'Basis authenticatie',
        'oauth' => 'OAuth',
    ],

    'dom_external_oauth_connection_types' => [
        'personal' => 'Persoonlijk',
        'group' => 'Groep',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Persoonlijk',
        'group' => 'Groep',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Achtergrond proces',
        'immediate' => 'Onmiddelijk',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initieel',
        'pending' => 'In afwachting',
        'running' => 'Actief',
        'failed' => 'Mislukt',
        'completed_with_failures' => 'Voltooid met mislukkingen',
        'completed' => 'Voltooid'
    ],

    'dom_processes_types' => [
        'background' => 'Achtergrondproces',
        'immediate' => 'Onmiddelijk',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initieel',
        'pending' => 'In afwachting',
        'running' => 'Actief',
        'failed' => 'Mislukt',
        'completed_with_failures' => 'Voltooid met mislukkingen',
        'completed' => 'Voltooid'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'In de wachtrij plaatsen',
        'processing' => 'Verwerken',
        'finalizing' => 'Afronden',
        'completed' => 'Voltooid',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'Persoonlijk',
        'group' => 'Groep',
        'system' => 'Systeembeheer',
        'system-override' => 'Systeem overschrijven',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Actief',
        'Inactive' => 'Inactief',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Multi-woord zoeken',
      'single' => 'Zoeken met één woord',
    ],

    'dom_email_types' => array(
        'out' => 'Verzonden',
        'archived' => 'Gearchiveerd',
        'draft' => 'Concept',
        'inbound' => 'Inkomend',
        'campaign' => 'Campagne',
    ),
    'dom_email_status' => array(
        'archived' => 'Gearchiveerd',
        'closed' => 'Gesloten',
        'draft' => 'In concept',
        'read' => 'Gelezen',
        'replied' => 'Beantwoord',
        'sent' => 'Verzonden',
        'send_error' => 'Fout bij verzenden',
        'unread' => 'Ongelezen',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Gearchiveerd',
    ),

    'dom_email_server_type' => array(
        '' => '--Geen--',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '--Geen--',
        'createcase' => 'Nieuw verzoek',
        'bounce' => 'Bounce handling',
    ),
    'dom_email_distribution' => array(
        '' => '--Geen--',
        'direct' => 'Direct toegewezen',
        'roundRobin' => 'Round-robin',
        'leastBusy' => 'Minst druk',
    ),
    'dom_email_errors' => array(
        1 => 'Selecteer slechts één gebruiker bij directe toewijzing van items.',
        2 => 'U moet alleen gecontroleerde items toewijzen wanneer items direct worden toegewezen.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Ja',
        'bool_false' => 'Nee',
    ),
    'dom_int_bool' => array(
        1 => 'Ja',
        0 => 'Nee',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Ja',
        '0' => 'Nee',
    ),
    'dom_switch_bool' => array(
        'on' => 'Ja',
        'off' => 'Nee',
        '' => 'Nee',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'SuiteCRM E-mailprogramma',
        'mailto' => 'Andere E-mail Client',
    ),

    'dom_editor_type' => array(
        'none' => 'Directe HTML',
        'tinymce' => 'Tiny MCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Standaard e-mailformaat',
        'html' => 'HTML E-mail',
        'plain' => 'Plain Text E-mail',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'De starttijd ligt in het verleden, taak niet uitgevoerd.',
        'ready' => 'Gereed',
        'in progress' => 'In behandeling',
        'failed' => 'Mislukt',
        'completed' => 'Voltooid',
        'no curl' => 'Niet Uitgevoerd: Geen cURL beschikbaar',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Actief',
        'Inactive' => 'Inactief',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Minuten',
        'hour' => 'Uren',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Marketing',
        'Knowledege Base' => 'Kennisbank ',
        'Sales' => 'Verkoop',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Gearchiveerd',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'Marketing bijkomstigheden',
        'Product Brochures' => 'Productbrochures',
        'FAQ' => 'Veelgestelde vragen (FAQ)',
    ),

    'document_status_dom' => array(
        'Active' => 'Actief',
        'Draft' => 'Concept',
        'FAQ' => 'Veelgestelde vragen (FAQ)',
        'Expired' => 'Verlopen',
        'Under Review' => 'Wordt beoordeeld',
        'Pending' => 'In afwachting',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Mail merge',
        'eula' => 'EULA',
        'nda' => 'NDA',
        'license' => 'Licentie overeenkomst',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Geaccepteerd',
        'decline' => 'Afgewezen',
        'tentative' => 'Voorlopig',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Geaccepteerd',
        'decline' => 'Weiger',
        'tentative' => 'Voorlopig',
        'none' => 'Geen',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'Geen',
        'Daily' => 'Dagelijks',
        'Weekly' => 'Wekelijks',
        'Monthly' => 'Maandelijks',
        'Yearly' => 'Jaarlijks',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'dag(en)',
        'Weekly' => 'week(en)',
        'Monthly' => 'maand(en)',
        'Yearly' => 'jaar(en)',
    ),

    'duration_dom' => array(
        '' => 'Geen',
        '900' => '15 minuten',
        '1800' => '30 minuten',
        '2700' => '45 minuten',
        '3600' => '1 uur',
        '5400' => '1.5 uren',
        '7200' => '2 uren',
        '10800' => '3 uren',
        '21600' => '6 uren',
        '86400' => '1 dag',
        '172800' => '2 dagen',
        '259200' => '3 dagen',
        '604800' => '1 week',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Standaard',
        'seed' => 'Controle',
        'exempt_domain' => 'Uitsluitingen - Per domein',
        'exempt_address' => 'Uitsluitingen - Per e-mail adres',
        'exempt' => 'Uitsluitingen - Per ID',
        'test' => 'Test',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Actief',
        'draft' => 'Ontwerp',
        'scheduled' => 'Gepland',
        'pending_send' => 'In afwachting van verzending',
        'aborted' => 'Afgebroken',
        'sending' => 'Bezig met verzenden',
        'sent' => 'Verstuurd',
        'paused' => 'Gepauzeerd',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Voorkom verzenden naar dubbele records en e-mailadressen',
        'record' => 'Voorkom verzenden naar dubbele records',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'Niet gestart',
        'in_progress' => 'In Behandeling',
        'finished' => 'Voltooid',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legacy',
        'marketing' => 'Marketing',
        'survey' => 'Enquête',
        'transactional' => 'Transactionele',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Verstuurd/Geprobeerd',
        'send error' => 'Bounced, reden onbekend',
        'invalid email' => 'Bounced, fout e-mailadres',
        'link' => 'Link aangeklikt',
        'viewed' => 'Bekeken emails',
        'removed' => 'Afgemeld',
        'lead' => 'Leads aangemaakt',
        'contact' => 'Contactpersonen aangemaakt',
        'blocked' => 'Onderdrukt door het adres of domein',
        'Survey' => 'Enquête beantwoord',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Contactpersonen',
        'Users' => 'Gebruikers',
        'Prospects' => 'Doelen',
        'Leads' => 'Leads',
        'Accounts' => 'Organisaties',
    ),
    'merge_operators_dom' => array(
        'like' => 'Bevat',
        'exact' => 'Is precies',
        'start' => 'Begint met',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Ja',
        'false' => 'Nee',
        'required' => 'Verplicht',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Gedeactiveerd',
        1 => 'Geactiveerd',
        2 => 'Filter',
        3 => 'Standaard geselecteerd filter',
        4 => 'Alleen filter',
    ),

    'projects_priority_options' => array(
        'high' => 'Hoog',
        'medium' => 'Middel',
        'low' => 'Laag',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Niet gestart',
        'inprogress' => 'In behandeling',
        'completed' => 'Voltooid',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Legenda uitklappen',
        'collapselegend' => 'Legenda inklappen',
        'clickfordrilldown' => 'Klikken voor drilldown',
        'detailview' => 'Detailview...',
        'piechart' => 'Cirkeldiagram',
        'groupchart' => 'Groepsdiagram',
        'stackedchart' => 'Gestapelde grafiek',
        'barchart' => 'Staafdiagram',
        'horizontalbarchart' => 'Horizontale Staafdiagram',
        'linechart' => 'Lijndiagram',
        'noData' => 'Data niet beschikbaar',
        'print' => 'Druk af',
        'pieWedgeName' => 'secties',
    ),
    'release_status_dom' => array(
        'Active' => 'Actief',
        'Inactive' => 'Inactief',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Enkelvoudige quote (&#39;)',
        '"' => 'Dubbele aanhalingstekens (&#34;)',
        '' => 'Geen',
        'other' => 'Ander:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '.',
        ':' => ':',
        '|' => '|',
        'other' => 'Overige:',
    ),
    'link_target_dom' => array(
        '_blank' => 'Nieuw window',
        '_self' => 'Zelfde window',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Niet automatisch verversen',
        '30' => 'Elke 30 seconden',
        '60' => 'Iedere 1 minuut',
        '180' => 'Iedere 3 minuten',
        '300' => 'Iedere 5 minuten',
        '600' => 'Iedere 10 minuten',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Nooit',
        '30' => 'Elke 30 seconden',
        '60' => 'Elke 1 minuut',
        '180' => 'Elke 3 minuten',
        '300' => 'Elke 5 minuten',
        '600' => 'Elke 10 minuten',
    ),
    'date_range_search_dom' => array(
        '=' => 'Gelijk',
        'not_equal' => 'Niet op',
        'greater_than' => 'Na',
        'less_than' => 'Voor',
        'last_7_days' => 'Afgelopen 7 dagen',
        'next_7_days' => 'Aankomende 7 dagen',
        'last_30_days' => 'Afgelopen 30 dagen',
        'next_30_days' => 'Aankomende 30 dagen',
        'last_month' => 'Afgelopen maand',
        'this_month' => 'Deze maand',
        'next_month' => 'Volgende maand',
        'last_year' => 'Afgelopen jaar',
        'this_year' => 'Dit jaar',
        'next_year' => 'Volgend jaar',
        'between' => 'Is tussen',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Gelijk aan',
        'not_equal' => 'Is niet gelijk',
        'greater_than' => 'Groter dan',
        'greater_than_equals' => 'groter dan of gelijk aan',
        'less_than' => 'Kleiner dan',
        'less_than_equals' => 'minder dan of geljk aan',
        'between' => 'Is tussen',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Kopie',
        'move' => 'Verplaatsen',
        'donothing' => 'Doe niets ',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Resultaten',
    'ERR_SEARCH_INVALID_QUERY' => 'Er is een fout opgetreden tijdens het zoeken. Mogelijk is de query syntax niet geldig.',
    'ERR_SEARCH_NO_RESULTS' => 'Er zijn geen resultaten die aan uw zoekcriteria voldoen. Probeer de zoekopdracht te verbreden.',
    'LBL_SEARCH_PERFORMED_IN' => 'Zoekopdracht uitgevoerd in',
    'LBL_EMAIL_CODE' => 'E-mail Code:',
    'LBL_SEND' => 'Verzenden',
    'LBL_SEND_BUTTON_TITLE' => 'Verzenden',
    'LBL_LOGOUT' => 'Uitloggen',
    'LBL_LOGOUT_SUCCESS' => 'Uitloggen succesvol',
    'LBL_LOGGED_OUT_MESSAGE' => 'U bent uitgelogd',
    'LBL_LOGIN_AGAIN' => 'Om opnieuw in te loggen ',
    'LBL_TOUR_NEXT' => 'Volgende',
    'LBL_TOUR_SKIP' => 'Overslaan',
    'LBL_TOUR_BACK' => 'Terug',
    'LBL_TOUR_TAKE_TOUR' => 'Neem de rondleiding',
    'LBL_MOREDETAIL' => 'Meer details', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Bewerk inline', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'Bekijk', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Filter', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Toevoegen', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Emailadres toevoegen', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Verberg/Bekijk', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Verwijderen', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Wissen', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'vCard', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Verwijder', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Emailadres verwijderen', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Afgemeld',
    'LBL_ID_FF_INVALID' => 'Ongeldig maken',
    'LBL_ADD' => 'Voeg toe', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Bedrijfslogo', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Verbindingslijnen Popups',
    'LBL_CLOSEINLINE' => 'Sluit',
    'LBL_VIEWINLINE' => 'Bekijk',
    'LBL_INFOINLINE' => 'Informatie',
    'LBL_PRINT' => 'Druk af',
    'LBL_HELP' => 'Help',
    'LBL_ID_FF_SELECT' => 'Selecteer',
    'DEFAULT' => 'Basis',
    'LBL_SORT' => 'Sorteer',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Inschakelen SMTP over SSL of TLS?',
    'LBL_NO_ACTION' => 'Er is geen actie door die naam: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Er zijn geen acties beschikbaar.',
    'LBL_NO_DATA' => 'Geen data',

    'LBL_ROUTING_FLAGGED' => 'gemarkeerd',
    'LBL_ROUTING_TO' => 'tot',
    'LBL_ROUTING_TO_ADDRESS' => 'naar adres',
    'LBL_ROUTING_WITH_TEMPLATE' => 'met sjabloon',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'U heeft momenteel waarden in het formulier voor de telefoonnummers en adres velden. Om deze waarden te  overschrijven met de telefoon / adres gegevens van de het bedrijf dat u heeft geselecteerd, klikt u op \"OK\". Om de huidige waarden te behouden, klikt u op \"Annuleren\".',
    'LBL_DROP_HERE' => '[Sleep hier naartoe]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Stel Gmail standaardwaarden in',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Naam',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Uitgaan e-mail server',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'SMTP wachtwoord',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP Poort',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'SMTP server',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP Gebruikersnaam',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Standaard',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Waarschuwing: Ontbrekende gebruikersnaam en wachtwoord voor uitgaande e-mail account.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Stel een externe OAuth verbinding in.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Waarschuwing: er is geen wachtwoord ingesteld.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Waarschuwing: Ontbrekende credentials',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Instellen van Mail-accounts om binnenkomende e-mails van uw e-mailaccounts te bekijken.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Geef SMTP-mailserver informatie in voor gebruik van uitgaande e-mail in Mail Accounts.',
    'ERR_TIMEOUT' => "Geforceerde fout bij time-out",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Klaar',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Wis',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Aan:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Cc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Bcc',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'Aan/Cc/Bcc',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'E-mailadres',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Filter',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Naam',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Geen adres gevonden',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Opslaan & Toevoegen aan adresboek',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Selecteer e-mail items',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Adresboek',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Let op! De uitgaande account die u probeert te verwijderen is gekoppeld aan een bestaande inkomende account. Weet u zeker dat u wilt doorgaan?',
    'LBL_EMAIL_ADDRESSES' => 'E-mail adressen',
    'LBL_EMAIL' => 'E-mail',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'E-mailadres',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'U heeft bevestigd dat uw mailadres gebruikt mag worden: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Bevestigen van emailadres mislukt',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Importeer in SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Taak',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Toevoegen',
    'LBL_EMAIL_ATTACHMENT' => 'Bijvoegen',
    'LBL_EMAIL_ATTACHMENTS' => 'Van locale computer',
    'LBL_EMAIL_ATTACHMENTS2' => 'Van SuiteCRM documenten',
    'LBL_EMAIL_ATTACHMENTS3' => 'Sjabloon toevoegen',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Bestand',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Document',
    'LBL_EMAIL_BCC' => 'BCC',
    'LBL_EMAIL_CANCEL' => 'Annuleren',
    'LBL_EMAIL_CC' => 'CC',
    'LBL_EMAIL_CHARSET' => 'Tekenset',
    'LBL_EMAIL_CHECK' => 'Haal e-mail',
    'LBL_EMAIL_CHECKING_NEW' => 'Controleren op nieuw e-mail',
    'LBL_EMAIL_CHECKING_DESC' => 'Een moment a.u.b... <br><br>De eerste keer kan dit even duren.',
    'LBL_EMAIL_CLOSE' => 'Sluit',
    'LBL_EMAIL_COFFEE_BREAK' => 'Controleren op nieuw e-mail. <br><br>Grote e-mails kunnen even duren.',

    'LBL_EMAIL_COMPOSE' => 'E-mail',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Vul a.u.b. minstens een ontvanger in.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Deze e-mail heeft geen body. Toch verzenden?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Deze e-mail heeft geen onderwerp. Toch verzenden?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(Geen onderwerp)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Vul a.u.b. een geldig adres voor Naar, CC en BCC in.',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Deze e-mail annuleren?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Weet u zeker dat u deze handtekening wilt verwijderen?',

    'LBL_EMAIL_SENT_SUCCESS' => 'E-mail is verzonden',

    'LBL_EMAIL_CREATE_NEW' => '--Maken bij opslaan--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Meerdere',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Leeg',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Datum verzonden door verzender',
    'LBL_EMAIL_DATE_TODAY' => 'Vandaag',
    'LBL_EMAIL_DELETE' => 'Verwijder',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Verwijder geselecteerde berichten?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'E-mail verwijderd.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'E-mail verwijderen...',
    'LBL_EMAIL_DETAILS' => 'Details',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Alleen het primaire adres zal worden gebruikt.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Prullenbak verwijderen...',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Verwijderen uitgaande server',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Verwijderen cache bestanden',
    'LBL_EMAIL_EMPTY_MSG' => 'Geen mails om weer te geven.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Geen e-mailadressen om weer te geven.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Map naam moet uniek zijn en niet leeg. Probeer het opnieuw',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Kan map niet verwijderen. Deze map (of een submap hiervan) heeft een associatie met een e-mail account.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Kan de bedoelde mapnaam niet uit de context halen. Probeer opnieuw.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Check a.u.b. uw instellingen.',
    'LBL_EMAIL_ERROR_DESC' => 'Er zijn fouten opgetreden: ',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'Je hebt geen toegangsrechten tot deze plek. Neem contact op met de beheerder als je toegang zou moeten hebben.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'SuiteCRM map namen moeten unique zijn',
    'LBL_EMAIL_ERROR_EMPTY' => 'Vul a.u.b. zoekcriteria in.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Er is een fout opgetreden',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Bericht van de server verwijderd.',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Of verwijderd van de server of verplaatst naar een andere map.',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'De verbinding met e-mail server is mislukt. Raadpleeg de systeembeheerder.',
    'LBL_EMAIL_ERROR_MOVE' => 'Verplaatsen tussen servers wordt momenteel niet ondersteund.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Fout bij verplaatsen',
    'LBL_EMAIL_ERROR_NAME' => 'Een naam is verplicht',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => '"Van" adres is verplicht.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Geef a.u.b. een bestand op.',
    'LBL_EMAIL_ERROR_SERVER' => 'Een e-mail server adres is verplicht',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Deze e-mail account is wellicht niet opgeslagen.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Fout bij communicatie met de server.',
    'LBL_EMAIL_ERROR_USER' => 'Een login naam is verplicht.',
    'LBL_EMAIL_ERROR_PORT' => 'Een e-mail server poort is verplicht.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'Een server protocol is verplicht.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Gemonitorde map is verplicht.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Prullenbak map is verplicht.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Deze informatie is niet beschikbaar.',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Geen uitgaande mail server opgegeven.',
    'LBL_EMAIL_ERROR_SENDING' => 'Fout bij het verzenden van de Email. Neem contact op met uw beheerder voor hulp.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Mappen',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Voeg toe',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Nieuwe map toevoegen',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Map hernoemen',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Opslaan',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Deze map toevoegen aan',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Deze map niet worden gewijzigd',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Weet u zeker dat u deze map wilt verwijderen?\nDit proces kan niet ongedaan gemaakt worden.\nMap verwijderingen zullen ook alle onderliggende mappen verwijderen.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Nieuwe mapnaam',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Selecteer a.u.b. eerst een map voordat u doorgaat.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Mappen beheren',

    'LBL_EMAIL_FORWARD' => 'Doorsturen',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Gedownload [[count]] van [[total]] e-mails',
    'LBL_EMAIL_FROM' => 'Van',
    'LBL_EMAIL_GROUP' => 'groep',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Groep',
    'LBL_EMAIL_HOME_FOLDER' => 'Start',
    'LBL_EMAIL_IE_DELETE' => 'E-mail account verwijderen...',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Handtekening verwijderen',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Weet u zeker dat u dit e-mail account wilt verwijderen?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Verwijderen succesvol.',
    'LBL_EMAIL_IE_SAVE' => 'E-mail account informatie opslaan...',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'E-mails importeren...',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Importeren in SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Import instellingen',
    'LBL_EMAIL_INVALID' => 'Ongeldig',
    'LBL_EMAIL_LOADING' => 'Laden...',
    'LBL_EMAIL_MARK' => 'Markeren',
    'LBL_EMAIL_MARK_FLAGGED' => 'Als belangrijk',
    'LBL_EMAIL_MARK_READ' => 'Als gelezen',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'Als niet belangrijk',
    'LBL_EMAIL_MARK_UNREAD' => 'Als ongelezen',
    'LBL_EMAIL_ASSIGN_TO' => 'Toewijzen aan',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Maak map',
    'LBL_EMAIL_MENU_COMPOSE' => 'Opstellen naar',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Verwijder map',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Leeg prullenbak',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Synchroniseer',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Cache bestanden verwijderen',
    'LBL_EMAIL_MENU_REMOVE' => 'Verwijder',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Hernoem map',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Map hernoemen...',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Maak a.u.b. een selectie voordat u deze aktie uitvoert.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Aanmaken map (remote of in SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Verwijder een map (remote of in SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Verwijdert alle prullenbakken van uw account.',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Markeer deze e-mails als gelezen',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Markeer deze e-mails als niet belangrijk',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Hernoemen map (remote of in SuiteCRM)',

    'LBL_EMAIL_MESSAGES' => 'berichten',

    'LBL_EMAIL_ML_NAME' => 'Lijst naam',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Geselecteerde adreslijsten',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Beschikbare adreslijsten',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-Click</b> om meerdere te selecteren<br />(Mac: <b>CMD-Click</b>)',

    'LBL_EMAIL_NO' => 'Nee',
    'LBL_EMAIL_NOT_SENT' => 'Systeem is niet in staat om uw aanvraag te verwerken. Neem contact op met de systeembeheerder.',

    'LBL_EMAIL_OK' => 'OK ',
    'LBL_EMAIL_ONE_MOMENT' => 'Even geduld aub...',
    'LBL_EMAIL_OPEN_ALL' => 'Open meerdere berichten',
    'LBL_EMAIL_OPTIONS' => 'Opties',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Snel samenstellen',
    'LBL_EMAIL_OPT_OUT' => 'Opted out',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Niet deelnemer en ongeldig',
    'LBL_EMAIL_PERFORMING_TASK' => 'Taak uitvoeren...',
    'LBL_EMAIL_PRIMARY' => 'Primaire',
    'LBL_EMAIL_PRINT' => 'Druk af',

    'LBL_EMAIL_QC_BUGS' => 'Fout',
    'LBL_EMAIL_QC_CASES' => 'Verzoek',
    'LBL_EMAIL_QC_LEADS' => 'Kans',
    'LBL_EMAIL_QC_CONTACTS' => 'Contactpersonen',
    'LBL_EMAIL_QC_TASKS' => 'Taak',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Kans',
    'LBL_EMAIL_QUICK_CREATE' => 'Snel aanmaken',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Mappen opnieuw opbouwen',
    'LBL_EMAIL_RELATE_TO' => 'Relateren',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Bekijk Relaties',
    'LBL_EMAIL_RECORD' => 'E-mail record',
    'LBL_EMAIL_REMOVE' => 'Verwijder',
    'LBL_EMAIL_REPLY' => 'Beantwoord',
    'LBL_EMAIL_REPLY_ALL' => 'Alleen beantwoorden',
    'LBL_EMAIL_REPLY_TO' => 'Beantwoord-aan',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Bericht ophalen',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Ophalen e-mail record',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Selecteer slechts één email',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Terug naar de vorige module?',
    'LBL_EMAIL_REVERT' => 'Terugdraaien',
    'LBL_EMAIL_RELATE_EMAIL' => 'Relateer e-mail',

    'LBL_EMAIL_RULES_TITLE' => 'Regel beheer',

    'LBL_EMAIL_SAVE' => 'Opslaan',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Opslaan & beantwoorden',
    'LBL_EMAIL_SAVE_DRAFT' => 'Concept opslaan',
    'LBL_EMAIL_DRAFT_SAVED' => 'Concept is opgeslagen.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Datum vanaf',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Datum tot',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Geen resultaten.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Zoekresultaten',

    'LBL_EMAIL_SELECT' => 'Selecteer',

    'LBL_EMAIL_SEND' => 'Verzend',
    'LBL_EMAIL_SENDING_EMAIL' => 'E-mail versturen',

    'LBL_EMAIL_SETTINGS' => 'Instellingen',
    'LBL_EMAIL_SETTINGS_TITLE' => 'E-mail Instellingen',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Mailaccounts',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Formulier legen',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Checken op nieuwe e-mail',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Van adres',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'E-mail adres voor test bericht:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'Van adres en/of van naam niet ingesteld',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'From name',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Antwoord aan adres',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Synchroniseer alle e-mail accounts',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Een e-mail is verzonden naar het opgegeven e-mailadres met behulp van de opgegeven uitgaande e-mail instellingen. Controleer of de e-mail ontvangen is om te controleren of de instellingen correct zijn.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'Zie volledige SMTP-logboek',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Volledig synchronisatie uitvoeren?\nDit kan even duren bij grote e-mails (5 minuten).',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Klik op Shift of Control om meerdere mappen te selecteren. ',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Algemeen',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Maak groep map',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Wijzig groep map',

    'LBL_EMAIL_SETTINGS_NAME' => 'Naam',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Deze wijzigingen vereisen een complete refresh (F5) voordat ze actief worden.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'E-mail account ophalen...',
    'LBL_EMAIL_SETTINGS_SAVED' => 'De instellingen zijn opgeslagen.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Verzend e-mail als platte tekst',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Aantal e-mails per pagina',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Visuele instellingen',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Voorkeuren',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Beschikbare gebruikersmappen',
    'LBL_EMAIL_ERROR_PREPEND' => 'Er is een email fout opgetreden:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'De geselecteerde uitgaande mailserver voor het e-mail account dat u gebruikt, is ongeldig. Controleer de instellingen of selecteer een ander e-mail server voor het e-mail account.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Er is geen uitgaande mail server geconfigureerd voor uitgaande e-mail voor het e-mail account dat u gebruikt. Selecteer of voeg een uitgaande mail server voor dit e-mail account toe.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Standaard ondertekening',
    'LBL_EMAIL_SIGNATURES' => 'Handtekeningen',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo mail',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Overige',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Mappen op afstand ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[ SuiteCRM mappen ]',
    'LBL_EMAIL_SUBJECT' => 'Onderwerp',
    'LBL_EMAIL_SUCCESS' => 'Succesvol',
    'LBL_EMAIL_SUITE_FOLDER' => 'SuiteCRM Map',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'E-mail sjabloon is leeg',
    'LBL_EMAIL_TEMPLATES' => 'Sjablonen',
    'LBL_EMAIL_TO' => 'Aan',
    'LBL_EMAIL_VIEW' => 'Bekijk',
    'LBL_EMAIL_VIEW_HEADERS' => 'Laat headers zien',
    'LBL_EMAIL_VIEW_RAW' => 'Laat ruwe e-mail zien',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Deze functie is niet beschikbaar icm POP3',
    'LBL_DEFAULT_LINK_TEXT' => 'Standaard hyperlink tekst.',
    'LBL_EMAIL_YES' => 'Ja',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Stuur test e-mail',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Test e-mail verzonden',
    'LBL_EMAIL_MESSAGE_NO' => 'Bericht geen',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Import geslaagd',
    'LBL_EMAIL_IMPORT_FAIL' => 'Import is mislukt omdat ofwel het bericht al is ingevoerd of verwijderd van de server',

    'LBL_LINK_NONE' => 'Geen',
    'LBL_LINK_ALL' => 'Alles',
    'LBL_LINK_RECORDS' => 'Items',
    'LBL_LINK_SELECT' => 'Selecteer',
    'LBL_LINK_ACTIONS' => 'Acties',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Bevestig',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Wilt u deze #module# sluiten?',
    'LBL_INVALID_FILE_EXTENSION' => 'Ongeldige bestands extensie',

    'ERR_AJAX_LOAD' => 'Er is een fout opgetreden:',
    'ERR_AJAX_LOAD_FAILURE' => 'Er was een fout bij het verwerken van uw request, probeer het later nog eens.',
    'ERR_AJAX_LOAD_FOOTER' => 'Als deze fout zich blijft voordoen, laat uw beheerder danAjax voor deze module uitschakelen',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'Het decimaalteken mag niet gelijk zijn aan het scheidingsteken voor de duizendtallen.\\n\\n Wijzig de waarden.',
    'ERR_DELETE_RECORD' => 'Er moet een record nummer zijn gespecificeerd om deze RSS Nieuwsfeed te verwijderen',
    'ERR_EXPORT_DISABLED' => 'Exporteren is uitgeschakeld.',
    'ERR_EXPORT_TYPE' => 'Fout bij exporteren ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'Dit is geen geldig E-mailadres.',
    'ERR_INVALID_FILE_REFERENCE' => 'Ongeldige bestandsreferentie',
    'ERR_NO_HEADER_ID' => 'Deze functie is niet beschikbaar in dit thema.',
    'ERR_NOT_ADMIN' => 'Ongeauthoriseerde toegang tot configuratie',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'U bent niet bevoegd om deze pagina te bekijken. Neem contact op met de systeembeheerder.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'U bent niet bevoegd om deze pagina te bekijken. Doorsturen naar de startpagina...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Verplicht veld ontbreekt:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Ongeldig verplicht veld:',
    'ERR_INVALID_VALUE' => 'Ongeldige waarden:',
    'ERR_NO_SUCH_FILE' => 'Bestand bestaat niet op systeem',
    'ERR_NO_SINGLE_QUOTE' => 'Kan het enkele aanhalingsteken niet gebruiken voor',
    'ERR_NOTHING_SELECTED' => 'Maak een selectie voor je doorgaat.',
    'ERR_SELF_REPORTING' => 'Een gebruiker kan niet naar zichzelf rapporteren.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Geen match voor veld: ',
    'ERR_SQS_NO_MATCH' => 'Geen match',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Geef \'sleutel\' index in displayParams kenmerk voor de definitie van de Meta-Data',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Fout: De naam van de Portal is al toegewezen aan een ander contactpersoon.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Waarde voldoet niet aan opgegeven precisie',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Er is een fout opgetreden bij het opslaan op de externe relatie.',
    'ERR_NO_DB' => 'Geen verbinding met de database mogelijk. Kijk voor details in de error log van SuiteCRM',
    'ERR_DB_FAIL' => 'Database fout. Kijk voor details in de error log van SuiteCRM',
    'ERR_DB_VERSION' => 'SuiteCRM {0} bestanden mogen alleen worden gebruikt met een SuiteCRM {1} database.',

    'LBL_ACCOUNT' => 'Organisatie',
    'LBL_ACCOUNTS' => 'Organisaties',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activiteiten',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Bekijk samenvatting',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'Bekijk samenvatting',
    'LBL_ADD_BUTTON' => 'Toevoegen',
    'LBL_ADD_DOCUMENT' => 'Document Toevoegen',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'Lijst',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Voeg toe aan de verzendlijst',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Contactpersonen toevoegen aan de verzendlijst',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Klik om te Sluiten',
    'LBL_ADDITIONAL_DETAILS' => 'Aanvullende details',
    'LBL_ADMIN' => 'Configuratie',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Archiveer',
    'LBL_ASSIGNED_TO_USER' => 'Toegewezen aan gebruiker',
    'LBL_ASSIGNED_TO' => 'Toegewezen aan:',
    'LBL_BACK' => 'Terug',
    'LBL_BILLING_ADDRESS' => 'Factuur adres',
    'LBL_QUICK_CREATE' => 'Nieuwe ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Open Source CRM',
    'LBL_BUGS' => 'Fouten',
    'LBL_BY' => 'door',
    'LBL_CALLS' => 'Telefoongesprekken',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Verzend de campage e-mail in de wachtrij',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Verzend volgende batch van in wachtrij geplaatste e-mails',
    'LBL_SENT_NEXT_BATCH' => 'Batch met succes verzonden',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Verstuur',
    'LBL_CASE' => 'Verzoek',
    'LBL_CASES' => 'Verzoeken',
    'LBL_CHANGE_PASSWORD' => 'Verander wachtwoord',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Grafieken',
    'LBL_QUICK_CHARTS' => 'Quick Charts',
    'LBL_QUICK_HISTORY' => 'Tijdlijn',
    'LBL_CHECKALL' => 'Controleer alles',
    'LBL_CITY' => 'Plaats',
    'LBL_CLEAR_BUTTON_LABEL' => 'Wis',
    'LBL_CLEAR_BUTTON_TITLE' => 'Wis',
    'LBL_CLEARALL' => 'Wis alles',
    'LBL_CLOSE_BUTTON_TITLE' => 'Sluit',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Sluiten en nieuwe maken',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Sluiten en nieuwe maken',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Open items',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'E-mail opstellen',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'E-mail opstellen',
    'LBL_SEARCH_DROPDOWN_YES' => 'Ja',
    'LBL_SEARCH_DROPDOWN_NO' => 'Nee',
    'LBL_CONTACT_LIST' => 'Contactpersonen',
    'LBL_CONTACT' => 'Contactpersoon',
    'LBL_CONTACTS' => 'Contactpersonen',
    'LBL_CONTRACT' => 'Contract',
    'LBL_CONTRACTS' => 'Contracten',
    'LBL_COUNTRY' => 'Land:',
    'LBL_CREATE_BUTTON_LABEL' => 'Maak aan',
    'LBL_CREATED_BY_USER' => 'Aangemaakt door gebruiker',
    'LBL_CREATED_BY' => 'Aangemaakt door',
    'LBL_CREATED_USER' => 'Aangemaakt door gebruiker',
    'LBL_CREATED' => 'Aangemaakt door',
    'LBL_CURRENT_USER_FILTER' => 'Mijn items',
    'LBL_CURRENCY' => 'Valuta:',
    'LBL_DOCUMENTS' => 'Documenten',
    'LBL_DATE_ENTERED' => 'Aangemaakt op:',
    'LBL_DATE_MODIFIED' => 'Datum gewijzigd:',
    'LBL_EDIT_BUTTON' => 'Bewerk',
    'LBL_DUPLICATE_BUTTON' => 'Dupliceren',
    'LBL_DELETE_BUTTON' => 'Verwijder',
    'LBL_DELETE' => 'Verwijder',
    'LBL_DELETED' => 'Verwijderd',
    'LBL_LIMIT' => 'Limiet: ',
    'LBL_DIRECT_REPORTS' => 'Rapporteert aan',
    'LBL_DONE_BUTTON_LABEL' => 'Gereed',
    'LBL_DONE_BUTTON_TITLE' => 'Gereed',
    'LBL_FAVORITES' => 'Favorieten',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'Selecteer a.u.n een vCard bestand',
    'LBL_EMPTY_REQUIRED_VCARD' => 'vCard heeft niet alle verplichte velden voor deze module. Kijk in de suitecrm.log voor details.',
    'LBL_VCARD_ERROR_FILESIZE' => 'Het geuploade bestand is groter dan 30000 bytes de bestandslimiet welke is gespecificeerd in het HTML formulier.',
    'LBL_VCARD_ERROR_DEFAULT' => 'Er was een fout met het uploaden van het vCard bestand. Kijk in de suitecrm.log voor details.',
    'LBL_IMPORT_VCARD' => 'Importeer vCard:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Importeer vCard',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Importeer vCard',
    'LBL_VIEW_BUTTON' => 'Bekijk',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'E-mail als PDF',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'E-mail als PDF',
    'LBL_EMAILS' => 'E-mails',
    'LBL_EMPLOYEES' => 'Werknemers',
    'LBL_ENTER_DATE' => 'Geef datum',
    'LBL_EXPORT' => 'Exporteren',
    'LBL_FAVORITES_FILTER' => 'Mijn favorieten',
    'LBL_GO_BUTTON_LABEL' => 'Ga',
    'LBL_HIDE' => 'Verberg',
    'LBL_HISTORY' => 'Geschiedenis',
    'LBL_NEW' => 'Nieuw',
    'LBL_ID' => 'ID',
    'LBL_IMPORT' => 'Importeer',
    'LBL_IMPORT_STARTED' => 'Importeren gestart: ',
    'LBL_LAST_VIEWED' => 'Laatst bekeken',
    'LBL_LAST_VIEWED_NO_RESULT' => 'Geen recent bekeken items',
    'LBL_LEADS' => 'Leads',
    'LBL_LESS' => 'minder',
    'LBL_CAMPAIGN' => 'Campagne:',
    'LBL_CAMPAIGNS' => 'Campagnes',
    'LBL_CAMPAIGNLOG' => 'Campagnes Log',
    'LBL_CAMPAIGN_CONTACT' => 'Campagnes',
    'LBL_CAMPAIGN_ID' => 'campagne_id',
    'LBL_CAMPAIGN_NONE' => 'Geen',
    'LBL_CAMPAIGN_CHARTS' => 'Campagne grafieken',
    'LBL_EMAIL_MARKETING_CHARTS' => 'E-mail marketing grafieken',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Berichten wachtrij',
    'LBL_CAMPAIGN_SEND_STATUS' => 'Campagne verzend status',
    'LBL_CAMPAIGN_SEND_ERROR_THRESHOLD_EXCEEDED' => 'Foutdrempelwaarde per batch (%d) bereikt: %s',
    'LBL_CAMPAIGN_SEND_FAILURE_THRESHOLD_EXCEEDED' => 'Foutdrempelwaarde per batch %d overschreden',
    'LBL_EMAIL_MARKETING_SEND_STATUS' => 'E-mail Marketing Verzend Status',
    'LBL_CAMPAIGN_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Campagne Reactie per activiteit van ontvanger',
    'LBL_EMAIL_MARKETING_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'E-mail Marketing Reactie per ontvanger',
    'LBL_LOG_ENTRIES_TARGETED_TITLE' => 'Verstuurd/Geprobeerd',
    'LBL_LOG_ENTRIES_SEND_ERROR_TITLE' => 'Bounced Messages, Overig',
    'LBL_LOG_ENTRIES_BOUNCED_TITLE' => 'Bounced berichten',
    'LBL_LOG_ENTRIES_INVALID_EMAIL_TITLE' => 'Bounced berichten, ongeldig e-mailadres',
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'Link klik-thru',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'Bekeken bericht',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Afgemeld',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Gemaakte Leads',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Leads',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Verkoopkansen',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Contactpersonen aangemaakt',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Toegepast/Geblokkeerd',
    'LBL_THEME' => 'Thema:',
    'LBL_FOUND_IN_RELEASE' => 'Gevonden in release',
    'LBL_FIXED_IN_RELEASE' => 'Gefixt in release',
    'LBL_IN_EVERYWHERE' => 'Overal in',
    'LBL_LIST_ACCOUNT_NAME' => 'Organisatienaam',
    'LBL_LIST_ASSIGNED_USER' => 'Gebruiker',
    'LBL_LIST_CONTACT_NAME' => 'Naam contactpersoon',
    'LBL_LIST_CONTACT_ROLE' => 'Rol contactpersoon',
    'LBL_LIST_DATE_ENTERED' => 'Aangemaakt op',
    'LBL_LIST_EMAIL' => 'E-mail',
    'LBL_LIST_NAME' => 'Naam',
    'LBL_LIST_OF' => 'van',
    'LBL_LIST_PHONE' => 'Telefoon',
    'LBL_LIST_RELATED_TO' => 'Gerelateerd aan',
    'LBL_LIST_USER_NAME' => 'Gebruikersnaam',
    'LBL_LISTVIEW_NO_SELECTED' => 'Selecteer minimaal 1 rij om door te gaan.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Selecteer a.u.b. minstens 2 om verder te gaan.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Geselecteerde records',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Geselecteerd: ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'Jan',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Janssen',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Dr.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'CEO',
    'LBL_COPY' => 'Kopiëren',
    'LBL_CANCEL' => 'Annuleer',
    'LBL_CONFIRM' => 'Bevestig',
    'LBL_SNOOZE' => 'Uitstellen',
    'LBL_SNOOZE_INLINE_CONFIRM' => 'Uitstellen? ({{preferences.snooze_alert_timer|enum:snooze_alert_timer_simple}})',
    'LBL_DISMISS' => 'Uitschakelen',
    'LBL_DISMISS_INLINE_CONFIRM' => 'Uitschakelen?',
    'LBL_DISMISS_ALL_INLINE_CONFIRM' => 'Alles uitschakelen?',
    'LBL_DISMISS_ALL_DRAFTS_CONFIRM' => 'Alles negeren?',
    'NTC_DISMISS_CONFIRMATION' => 'Weet je zeker dat je deze waarschuwing wilt uitschakelen?',
    'NTC_DISMISS_ALL_CONFIRMATION' => 'Weet je zeker dat je alle waarschuwingen wilt uitschakelen?',
    'LBL_ALERT_DISMISS_SUCCESS' => 'Waarschuwing succesvol uitgeschakeld',
    'LBL_ALERT_DISMISS_ERROR' => 'Fout tijdens het uitschakelen van een waarschuwing',
    'LBL_ALERT_DISMISS_ALL_SUCCESS' => 'Waarschuwingen succesvol uitgeschakeld',
    'LBL_DISMISS_ALL' => 'Schakel alles uit',
    'LBL_DISMISS_SUCCESS' => 'Succesvol verwijderd',
    'LBL_VERIFY' => 'Verifieer',
    'LBL_RESEND' => 'Verstuur opnieuw',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Fout bij ophalen van record. Deze record kan worden verwijderd of u kunt niet gemachtigd zijn om het te bekijken.',
    'LBL_PROFILE' => 'Profiel',
    'LBL_PROFILE_EDIT' => 'Profiel bewerken',
    'LBL_MAILMERGE' => 'Mail Samenvoegen',
    'LBL_MASS_UPDATE' => 'Massa update',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Er zijn geen velden beschikbaar voor de mass update opdracht',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Opt-out primaire e-mailadres',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Opt-in primaire e-mailadres',
    'LBL_MEETINGS' => 'Afspraken',
    'LBL_MEETING_GO_BACK' => 'Ga terug naar de afspraak',
    'LBL_MEMBERS' => 'Leden',
    'LBL_MEMBER_OF' => 'Lid van',
    'LBL_MODIFIED_BY_USER' => 'Gewijzigd door gebruiker',
    'LBL_MODIFIED_USER' => 'Gewijzigd door gebruiker',
    'LBL_MODIFIED' => 'Gewijzigd door',
    'LBL_MODIFIED_NAME' => 'Gewijzigd door naam',
    'LBL_MORE' => 'Meer',
    'LBL_MY_ACCOUNT' => 'Mijn account',
    'LBL_NAME' => 'Naam',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Nieuw',
    'LBL_NEW_BUTTON_TITLE' => 'Maak aan',
    'LBL_EDIT' => 'Bewerken',
    'LBL_NEXT_BUTTON_LABEL' => 'Volgende',
    'LBL_NONE' => '--Geen--',
    'LBL_NOTES' => 'Notities',
    'LBL_OPPORTUNITIES' => 'Kansen',
    'LBL_OPPORTUNITY_NAME' => 'Kans naam',
    'LBL_OPPORTUNITY' => 'Kans',
    'LBL_OR' => 'OF',
    'LBL_PANEL_OVERVIEW' => 'Relatiegegevens',
    'LBL_PANEL_ASSIGNMENT' => 'OVERIGE',
    'LBL_PANEL_ADVANCED' => 'Meer informatie',
    'LBL_PARENT_TYPE' => 'Parent type',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Postcode:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Plaats:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Primair adres land:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Postcode:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Primair provincie:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Primair adres straat 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Primair adres straat 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Straat + Huisnummer:',
    'LBL_PRIMARY_ADDRESS' => 'Hoofdadres:',

    'LBL_PROSPECTS' => 'Prospecten',
    'LBL_PRODUCTS' => 'Producten',
    'LBL_PROJECT_TASKS' => 'Projecttaken',
    'LBL_PROJECTS' => 'Projecten',
    'LBL_QUOTES' => 'Offertes',

    'LBL_RELATED' => 'Gerelateerd',
    'LBL_RELATED_RECORDS' => 'Gerelateerde records',
    'LBL_REMOVE' => 'Verwijder',
    'LBL_REPORTS_TO' => 'Leidinggevende',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Vereist een verplicht veld',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Gereed',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Volledig formulier',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Volledig Formulier',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Opslaan en nieuwe aanmaken',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Opslaan en nieuwe maken',
    'LBL_SAVE_OBJECT' => 'Opslaan {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Sluit',
    'LBL_SEARCH_BUTTON_LABEL' => 'Zoeken',
    'LBL_SEARCH_BUTTON_TITLE' => 'Zoeken',
    'LBL_FILTER' => 'Filter',
    'LBL_CLEAR_FILTER' => 'Filter wissen',
    'LBL_FILTER_MODULES' => 'Modules filteren',
    'LBL_SEARCH' => 'Zoeken',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'meer',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Ongeldig bestands formaat, alleen een afbeelding kan worden opgeslagen.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Selecteer',
    'LBL_SELECT_BUTTON_TITLE' => 'Selecteer',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Bladeren in documenten',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Blader door documenten',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Selecteer contactpersoon',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Selecteer contactpersoon',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'Selecteer uit rapporten',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Selecteer rapporten',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Selecteer gebruiker',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Selecteer gebruiker',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Wis selectie',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Wis selectie',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Wis selectie',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Wis selectie',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Selecteer bestand',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Selecteer bestand',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Bestand wissen',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Bestand wissen',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Selecteer gebruiker',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Selecteer gebruiker',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Wissen gebruiker',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Wis gebruiker',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Kies een relatie',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Selecteer organisatie',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Account wissen',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Organisatie wissen',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Selecteer campagne',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Selecteer campagne',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Campagne wissen',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Campagne wissen',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Selecteer contactpersoon',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Selecteer contactpersoon',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Contact wissen',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Contactpersoon wissen',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Team selecteren',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Team selecteren',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Team wissen',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Team wissen',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Items gebruikt om deze pagina te maken (queries, bestanden)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'seconden.',
    'LBL_SERVER_RESPONSE_TIME' => 'Server reactie tijd:',
    'LBL_SERVER_MEMORY_BYTES' => 'bytes',
    'LBL_SERVER_MEMORY_USAGE' => 'Server geheugen gebruik: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Gebruik: - module: {0} - actie: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Server hoogste geheugen verbruik: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Verzend adres',
    'LBL_SHOW' => 'Toon',
    'LBL_STATE' => 'Staat:',
    'LBL_STATUS_UPDATED' => 'Je status voor deze gebeurtenis is bijgewerkt!',
    'LBL_STATUS' => 'Status:',
    'LBL_STREET' => 'Straat',
    'LBL_SUBJECT' => 'Onderwerp',

    'LBL_INBOUNDEMAIL_ID' => 'Inkomend e-mail Id',

    'LBL_ALL_SCHEDULERS' => 'Alle Schedulers',
    'LBL_LEGACY_SCHEDULERS' => 'Oude Schedulers',
    'LBL_SCHEDULERS' => 'Planners',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Lopende Legacy Schedulers',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Legacy Schedulers lopen succesvol!',
    'LBL_RUN_SCHEDULERS' => 'Lopende Schedulers',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Niet alle Schedulers waren succesvol. Zie Logs.',
    'LBL_PASSED' => 'Geslaagd',
    'LBL_FAILED' => 'Mislukt',

    'LBL_SCENARIO_SALES' => 'Verkoop',
    'LBL_SCENARIO_MARKETING' => 'Marketing',
    'LBL_SCENARIO_FINANCE' => 'Financiën',
    'LBL_SCENARIO_SERVICE' => 'Dienst',
    'LBL_SCENARIO_PROJECT' => 'Projectmanagement',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Dit scenario vergemakkelijkt het beheer van verkoopartikelen',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Dit scenario vergemakkelijkt het beheer van marketing artikelen',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Dit scenario vergemakkelijkt het beheer van Financiën aanverwante artikelen',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Dit scenario vergemakkelijkt het beheer van dienst aanverwante artikelen',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Dit scenario vergamekelijkt het beheer van aan het project aanverwante items',

    'LBL_SYNC' => 'Synchroniseer',
    'LBL_TABGROUP_ALL' => 'Alle',
    'LBL_TABGROUP_ACTIVITIES' => 'Activiteiten',
    'LBL_TABGROUP_COLLABORATION' => 'Samenwerking',
    'LBL_TABGROUP_MARKETING' => 'Marketing',
    'LBL_TABGROUP_OTHER' => 'Overige',
    'LBL_TABGROUP_SALES' => 'Verkoop',
    'LBL_TABGROUP_SUPPORT' => 'Ondersteuning',
    'LBL_TASKS' => 'Taken',
    'LBL_THOUSANDS_SYMBOL' => 'K',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'E-mail archiveren',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Archiveer e-mail',
    'LBL_TOO_MANY_ADDRESSES' => 'U heeft te veel e-mailadressen geselecteerd.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Selecteer een adres waarnaar u wilt versturen.',
    'LBL_NOT_ALL_SENT' => 'Niet alle e-mails verzonden. Zie logs voor meer info.',
    'LBL_NOT_VALID_TARGETS' => 'Geen doelen gevalideerd om naar te verzenden.',
    'LBL_ALL_EMAILS_SENT' => 'Alle test e-mails met succes verzonden',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Verwijderen ongedaan maken',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Verwijderen ongedaan maken',
    'LBL_UNDELETE_BUTTON' => 'Verwijderen ongedaan maken',
    'LBL_UNDELETE' => 'Verwijderen ongedaan maken',
    'LBL_UNSYNC' => 'Niet Synchroniseren',
    'LBL_UPDATE' => 'Bijwerken',
    'LBL_USER_LIST' => 'Gebruikers',
    'LBL_USERS' => 'Gebruikers',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Kijken of emailadres bestaat...',
    'LBL_VERIFY_PORTAL_NAME' => 'Kijken of portal naam bestaat...',
    'LBL_VIEW_IMAGE' => 'Toon',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Fout bij het aanmaken van portalgebruiker',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Portaalgebruiker aangemaakt',

    'LNK_ABOUT' => 'Over ons',
    'LNK_ADVANCED_FILTER' => 'Geavanceerd filter',
    'LNK_BASIC_FILTER' => 'Snelfilter',
    'LBL_ADVANCED_SEARCH' => 'Geavanceerd filter',
    'LBL_QUICK_FILTER' => 'Snel filteren',
    'LBL_BASIC_FILTER' => 'Basis Filter',
    'LBL_QUICK' => 'Snel',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Toon alles',
    'LNK_CLOSE' => 'Sluit',
    'LBL_MODIFY_CURRENT_FILTER' => 'Huidig filter wijzigen',
    'LNK_SAVED_VIEWS' => 'Lay-out opties',
    'LNK_DELETE' => 'Verwijder',
    'LNK_EDIT' => 'Bewerk',
    'LNK_GET_LATEST' => 'Haal nieuwste',
    'LNK_GET_LATEST_TOOLTIP' => 'Vervang met laatste versie',
    'LNK_HELP' => 'Help',
    'LNK_CREATE' => 'Maak aan',
    'LNK_LIST_END' => 'Eind',
    'LNK_LIST_NEXT' => 'Volgende',
    'LNK_LIST_PREVIOUS' => 'Vorige',
    'LNK_LIST_RETURN' => 'Ga terug naar de lijst',
    'LNK_LIST_START' => 'Start',
    'LNK_LOAD_SIGNED' => 'Teken',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Vervang met ondertekend document',
    'LNK_PRINT' => 'Druk af',
    'LNK_BACKTOTOP' => 'Terug naar boven',
    'LNK_REMOVE' => 'Verwijder',
    'LNK_RESUME' => 'Vervolg',
    'LNK_VIEW_CHANGE_LOG' => 'Bekijk wijzigings log',
    'LBL_CHANGE_LOG' => 'Logboek wijzigen',

    'NTC_CLICK_BACK' => 'Klikt u a.u.b. op de [terug] knop in uw browser en los het probleem op.',
    'NTC_DATE_FORMAT' => '(jjjj-mm-dd 24:00)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Weet je zeker dat je de geselecteerde records wilt verwijderen?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Verzend de volgende reeks van in de wachtrij geplaatste campagne e-mails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Weet u zeker dat u wilt uitstellen?',
    'NTC_TEMPLATE_IS_USED' => 'Het sjabloon wordt gebruikt in ten minste één e-mail marketing. Weet u zeker dat u het wilt verwijderen?',
    'NTC_TEMPLATES_IS_USED' => 'De volgende sjablonen gebruiken in e-mailmarketing records. Weet u zeker dat u wilt verwijderen?' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'Weet je zeker dat je dit item wilt verwijderen?',
    'NTC_ABORT_CONFIRMATION' => 'Weet u zeker dat u wilt annuleren?',
    'LBL_EMAIL_MARKETING_NOT_SENT' => 'E-mail marketing status is niet verzonden, kan niet opnieuw worden gepland',
    'NTC_RESUME_CONFIRMATION' => 'Hervatten zal mislukte ontvangers opnieuw in de wachtrij zetten en doorgaan met verzenden.',
    'LBL_EMAIL_MARKETING_NOT_PAUSED' => 'E-mail marketing status is niet gepauzeerd, kan niet worden hervat',
    'LBL_CAMPAIGN_PAUSED_THRESHOLD' => 'Deze campagne is gepauzeerd -',
    'LBL_CAMPAIGN_PAUSED_DYNAMIC_LABEL' => '{{ fields.email-marketing-pause-reason.value }}',
    'NTC_SCHEDULE_CONFIRMATION' => "Wanneer gepland, zal het verzendproces beginnen zodra de geplande uitvoerdatum is bereikt.",
    'NTC_DELETE_TEST_ENTRIES' => 'Plannen zal testberichten verwijderen.',
    'NTC_DELETE_TEST_ENTRIES_CONFIRMATION' => 'Weet u zeker dat u de testitems wilt verwijderen?',
    'NTC_PROCEED' => 'Wilt u doorgaan?',
    'NTC_UNSCHEDULE_CONFIRMATION' => 'Het ontplannen zet de status op "Concept".',
    'NTC_UNSCHEDULE_CONFIRMATION_OTHER' => 'Het proces van verzenden zal niet langer beginnen, tenzij opnieuw is gepland.',
    'NTC_DELETE_CONFIRMATION_NUM' => 'Weet u zeker dat u deze items wilt verwijderen?',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Weet u zeker dat u deze items wilt updaten?',
    'NTC_DELETE_SELECTED_RECORDS' => ' geselecteerde record(s)?',
    'NTC_LOGIN_MESSAGE' => 'Eerst inloggen a.u.b.',
    'NTC_NO_ITEMS_DISPLAY' => 'geen',
    'NTC_REMOVE_CONFIRMATION' => 'Weet je zeker dat je deze Relatie wilt verwijderen?',
    'NTC_REQUIRED' => 'Geeft verplicht veld aan',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Welkom',
    'NTC_YEAR_FORMAT' => '(jjjj)',
    'WARN_UNSAVED_CHANGES' => 'U staat op het punt dit record te verlaten zonder de wijzigingen op te slaan die u heeft gemaakt bij dit record. Bent u zeker dat u weg wilt navigeren van deze pagina?',
    'ERROR_NO_RECORD' => 'Fout bij ophalen van record. De record bestaat niet, of u heeft geen toegang.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Nieuw E-mail sjabloon toepassen? (Dit overschrijft uw huidige e-mail bericht en onderwerp veld)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Waarschuwing:</b> Your browser version is no longer supported or you are using an unsupported browser.<p></p>The following browser versions are recommended:<p></p><ul><li>Internet Explorer 10 (compatibility view not supported)<li>Firefox 24.0<li>Safari 5.1<li>Chrome 29</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Waarschuwing:</b> Your browser is in IE compatibility view which is not supported.',
    'ERROR_TYPE_NOT_VALID' => 'Fout. Dit type is niet geldig.',
    'ERROR_NO_BEAN' => 'Mislukt om een bean te krijgen.',
    'LBL_DUP_MERGE' => 'Vind duplicaten',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Beheren aanmeldingen nieuwsbrieven',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Aanmeldingen beheren voor ',
    // Ajax status strings
    'LBL_LOADING' => 'Laden ...',
    'LBL_SEARCHING' => 'Zoeken...',
    'LBL_SAVING_LAYOUT' => 'Layout opslaan ...',
    'LBL_SAVED_LAYOUT' => 'Layout is opgeslagen.',
    'LBL_SAVED' => 'Opgeslagen',
    'LBL_SAVING' => 'Opslaan ...',
    'LBL_DISPLAY_COLUMNS' => 'Kolommen weergeven',
    'LBL_HIDE_COLUMNS' => 'Kolommen verbergen',
    'LBL_COLUMNS' => 'Kolommen',
    'LBL_SEARCH_CRITERIA' => 'Zoekcriteria',
    'LBL_SAVED_VIEWS' => 'Opgeslagen weergaven',
    'LBL_PROCESSING_REQUEST' => 'Verwerken...',
    'LBL_REQUEST_PROCESSED' => 'Gereed',
    'LBL_AJAX_FAILURE' => 'Ajax programma fout',
    'LBL_MERGE_DUPLICATES' => 'Samenvoegen',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Mijn Filters',
    'LBL_SEARCH_POPULATE_ONLY' => 'Voer een zoekopdracht uit met bovenstaand formulier',
    'LBL_DETAILVIEW' => 'Gedetailleerd overzicht',
    'LBL_LISTVIEW' => 'Overzicht lijst',
    'LBL_EDITVIEW' => 'Wijzigings view',
    'LBL_BILLING_STREET' => 'Straat:',
    'LBL_SHIPPING_STREET' => 'Straat:',
    'LBL_SEARCHFORM' => 'Zoeken',
    'LBL_SAVED_SEARCH_ERROR' => 'Geef alstublieft een naam voor deze view.',
    'LBL_DISPLAY_LOG' => 'Laat log zien',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'Systeem',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Sessie timeout',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Uw sessie zal over 2 minuten verlopen! Sla a.u.b. uw werk op.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Uw sessie is verlopen',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Afspraak',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Telefoongesprek',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Tijd: ',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Locatie: ',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Omschrijving: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Status: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Gerelateerd aan: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nKlik OK om deze oproep te bekijken of klik op Annuleren om dit bericht te negeren.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nKlik op OK om deze vergadering te bekijken of klik op Annuleren om dit bericht te negeren.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Evenement',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Gebeurtenis is niet ingesteld.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Locatie niet ingesteld.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Start datum onbekend.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Geen resultaten gevonden.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Geen resultaten gevonden... Misschien verander uw zoekcriteria en probeer het opnieuw?',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Geen resultaat gevonden voor <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Aanmaken <item1> als een nieuw <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'of wijzig uw zoekcriteria',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'U heeft op dit moment geen records opgeslagen. <item2> of <item3> een nu.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Toevoegen aan mijn favorieten',
    'LBL_CREATE_CONTACT' => 'Nieuw contactpersoon',
    'LBL_CREATE_CASE' => 'Nieuw verzoek',
    'LBL_CREATE_NOTE' => 'Nieuwe notitie',
    'LBL_CREATE_OPPORTUNITY' => 'Nieuwe kans',
    'LBL_SCHEDULE_CALL' => 'Nieuw telefoongesprek',
    'LBL_SCHEDULE_MEETING' => 'Vergadering plannen',
    'LBL_CREATE_TASK' => 'Nieuwe taak',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Genereer formulier',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Webformulier opslaan',
    'LBL_AVAILABLE_FIELDS' => 'Beschikbare velden',
    'LBL_FIRST_FORM_COLUMN' => 'Eerste kolom van de vorm',
    'LBL_SECOND_FORM_COLUMN' => 'Tweede vorm kolom',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Verplicht veld ontbreekt: Toegewezen aan',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Verplicht veld ontbreekt: Gerelateerde Campagne',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Webformulier maken ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'Als je dit formulier verzend, zal het gemaakt worden ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Alle velden toevoegen',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Reset alle velden',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Verwijder alle velden',
    'LBL_NEXT_BTN' => 'Volgende',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Alleen afbeeldingen kunnen worden ingevoegd',
    'LBL_TRAINING' => 'Community Forum',
    'ERR_MSSQL_DB_CONTEXT' => 'Database context is veranderd naar',
    'ERR_MSSQL_WARNING' => 'Waarschuwing:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Fout: Bestand [[file]] ontbreekt.  Kan het niet maken omdat er geen overeenkomstige HTML-bestand is gevonden.',
    'ERR_CANNOT_FIND_MODULE' => 'Fout: Module [module] bestaat niet.',
    'LBL_ALT_ADDRESS' => 'Ander adres:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Fout: Er zijn een ongelijk aantal elementen van het \'key\' en \'copy\' in het displayParams array.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'Algemeen',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Filters',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Alleen mijn items',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Titel',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Toon rijen',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'U heeft het maximum aantal van SuiteCRM Dashlets door uw beheerder ingesteld. Verwijder een SuiteCRM Dashlet om meer toe te voegen.',
    'LBL_ADDING_DASHLET' => 'Bezig met het toevoegen van een SuiteCRM Dashlet ...',
    'LBL_ADDED_DASHLET' => 'SuiteCRM Dashlet toegevoegd',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Weet u zeker dat u deze SuiteCRM Dashlet wilt verwijderen?',
    'LBL_REMOVING_DASHLET' => 'Bezig met het verwijderen van een SuiteCRM Dashlet ...',
    'LBL_REMOVED_DASHLET' => 'SuiteCRM Dashlet verwijderd',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximaal aantal %s kolommen kunnen worden weergegeven.",
    'LBL_RETRIEVING_XML_DATA' => "Er was een probleem bij het ophalen van de XML-gegevens:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Pagina wordt geladen, een moment...',

    'LBL_RELOAD_PAGE' => '<a href="javascript: window.location.reload()">Vernieuw dit scherm</a> om deze SuiteCRM Dashlet te gebruiken.',
    'LBL_ADD_DASHLETS' => 'Dashlet toevoegen',
    'LBL_CLOSE_DASHLETS' => 'Sluit',
    'LBL_OPTIONS' => 'Opties',
    'LBL_1_COLUMN' => '1 kolom',
    'LBL_2_COLUMN' => '2 kolommen',
    'LBL_3_COLUMN' => '3 kolommen',
    'LBL_PAGE_NAME' => 'Pagina naam',

    'LBL_SEARCH_RESULTS' => 'Zoekresultaten',
    'LBL_SEARCH_MODULES' => 'Modulen',
    'LBL_SEARCH_TOOLS' => 'Gereedschappen',
    'LBL_SEARCH_HELP_TITLE' => 'Zoek Tips',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Geen afbeelding',

    'LBL_MODULE' => 'Module',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Kopieer adres van links:',
    'LBL_SAVE_AND_CONTINUE' => 'Opslaan en doorgaan',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Multiselect besturingselementen</strong></p><ul><li>Klik op de waarden om een kenmerk te selecteren.</li><li>Ctrl-Klik&nbsp;tot&nbsp;u voor meerdere. Mac-gebruikers gebruiken CMD-klik.</li><li>Selecteer alle waarden tussen twee kenmerken,&nbsp; klik op de eerste waarde&nbsp;en vervolgens shift + klikken op laatste waarde.</li></ul><p><strong>Geavanceerd Filter & Opmaak opties</strong><br><br>met behulp van de <b>Mijn Filter &</b> indelingsoptie, kunt u een aantal zoekparameters en/of een aangepaste indeling van de lijstweergave kiezen om snel de gewenste zoekresultatente krijgen in de toekomst. U kunt een onbeperkt aantal aangepaste zoekopdrachten en lay-outs opslaan. Alle opgeslagen zoekopdrachten worden weergegeven door de naam in de lijst met opgeslagen zoekopdrachten met de laatste opgeslagen zoekopdracht verschijnen aan de bovenkant van de lijst geladen.<br><br>om de indeling van de lijstweergave aanpassen, kunt de vakken kolommen verbergen en weergeven van kolommen selecteren welke velden worden weergegeven in de zoekresultaten. Bijvoorbeeld, u kunt weergeven of verbergen van details, zoals de recordnaam en toegewezen gebruiker, en toegewezen team in de zoek resultaten. Als u wilt een kolom toevoegen aan lijstweergave, selecteer het veld in de lijst kolommen verbergen en gebruik de pijl-links om het te verplaatsen naar de lijst weergegeven kolommen. Als u wilt een kolom verwijderen uit de lijstweergave, selecteer het in de lijst weergegeven kolommen en gebruik de pijl-rechts om deze te verplaatsen naar de lijst kolommen verbergen.<br>-<br>Als u indelingsinstellingen opslaat, kunt u deze laden ze op elk gewenst moment om de zoekresultaten weergeven in de aangepaste indeling.<br>,<br>, Opslaan en bijwerken van een zoekopdracht en/of lay-out:<ol><li>Voer een naam in voor de zoekresultaten in de <b>deze zoekopdracht opslaan als</b> veld en klik op <b>opslaan</b>. De naam wordt nu weergegeven in de lijst met opgeslagen zoekopdrachten grenzend aan de <b>duidelijk</b> knop.</li><li>om weer een opgeslagen zoekactie, te selecteren uit de lijst met opgeslagen zoekopdrachten. De zoekresultaten worden weergegeven in de lijstweergave.</li><li>aan het bijwerken van de eigenschappen van een opgeslagen zoekactie, selecteert u de opgeslagen search uit de lijst, voer de nieuwe zoekcriteria en/of lay-out opties in het gebied Geavanceerd filter, en klik op <b></b> naast <b>huidige zoekopdracht wijzigen</b>bijwerken</li><li>om een opgeslagen zoekactie te verwijderen, selecteert u deze in de lijst van opgeslagen zoekopdrachten, klikt u op <b>verwijderen</b> naast <b>wijzigen huidige</b>zoeken, en klik vervolgens op <b>OK</b> om de verwijdering te bevestigen.</li></ol><p><strong>tips</strong><br><br>met behulp van de % als wildcard operator kunt u uw zoekopdracht verbreden. Bijvoorbeeld in plaats van alleen op zoek naar resultaten die gelijk "Apples" u kunt uw zoekopdracht naar "Appels %", die zou overeenkomen met alle resultaten die beginnen met het woord appels maar ook andere tekens kunnen bevatten.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Fout: Query limiet van $limit gehaald voor $module module.',
    'ERROR_NOTIFY_OVERRIDE' => 'Fout: ResourceObserver->notify() moet overschreven worden.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Fout: Unable to create monitor because metadata file is empty or file does not exist.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Fout: There is no monitor configured for requested name',
    'ERR_UNDEFINED_METRIC' => 'Fout: Unable to set value for undefined metric',
    'ERR_STORE_FILE_MISSING' => 'Fout: Unable to find Store implementation file',

    'LBL_MONITOR_ID' => 'Monitor ID',
    'LBL_USER_ID' => 'Gebruikers-ID',
    'LBL_MODULE_NAME' => 'Module naam',
    'LBL_ITEM_ID' => 'Item ID',
    'LBL_ITEM_SUMMARY' => 'Item samenvatting',
    'LBL_ACTION' => 'Actie',
    'LBL_SESSION_ID' => 'Sessie ID',
    'LBL_BREADCRUMBSTACK_CREATED' => 'BreadCrumbStack gemaakt voor de user-id {0}',
    'LBL_VISIBLE' => 'Record zichtbaar',
    'LBL_DATE_LAST_ACTION' => 'Datum laatste aktie',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'is niet voor',
    'MSG_IS_MORE_THAN' => 'is groter dan',
    'MSG_SHOULD_BE' => 'moet zijn',
    'MSG_OR_GREATER' => 'of groter',

    'LBL_LIST' => 'Lijst',
    'LBL_CREATE_BUG' => 'Nieuwe bug',

    'LBL_OBJECT_IMAGE' => 'Afbeeling object',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Selecteer datum',

    'LBL_VALIDATE_RANGE' => 'valt niet binnen het geldige bereik',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Kies a.u.b. een start en eind datum binnen het bereik',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Kies a.u.b. een start en eind bereik',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'Alle',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Fout: De Array count van de bean parameter komt niet overeen met de Array count van het resultaat.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Fout: Ontbrekende mapping ingave van de module.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Fout: Kan geen gegevens voor connector {0} binnen halen. De service is momenteel niet toegankelijk of de configuratie-instellingen zijn ongeldig. Connector foutmelding: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'Voor een optimale ervaring met IIS / FastCGI sapi, stel fastcgi.logging op 0 in je php.ini bestand.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Naam',
    'LBL_COLLECTION_PRIMARY' => 'Primaire',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Leeg veld moet worden ingevuld',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Toegewezen aan',
    'LBL_DESCRIPTION' => 'Omschrijving',

    'LBL_YESTERDAY' => 'gisteren',
    'LBL_TODAY' => 'vandaag',
    'LBL_TOMORROW' => 'morgen',
    'LBL_NEXT_WEEK' => 'volgende week',
    'LBL_NEXT_MONDAY' => 'volgende week maandag',
    'LBL_NEXT_FRIDAY' => 'volgende week vrijdag',
    'LBL_TWO_WEEKS' => 'twee weken',
    'LBL_NEXT_MONTH' => 'volgende maand',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'eerste dag van volgende maand',
    'LBL_THREE_MONTHS' => 'drie maanden',
    'LBL_SIXMONTHS' => 'zes maanden',
    'LBL_NEXT_YEAR' => 'volgend jaar',

    //Datetimecombo fields
    'LBL_HOURS' => 'Uren',
    'LBL_MINUTES' => 'Minuten',
    'LBL_MERIDIEM' => 'Meridiem',
    'LBL_DATE' => 'Datum',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Automatisch verversen',

    'LBL_DURATION_DAY' => 'dag',
    'LBL_DURATION_HOUR' => ' uur',
    'LBL_DURATION_MINUTE' => 'minuut',
    'LBL_DURATION_DAYS' => 'dagen',
    'LBL_DURATION_HOURS' => 'Duur uren',
    'LBL_DURATION_MINUTES' => 'Duur minuten',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Kies maand',
    'LBL_ENTER_YEAR' => 'Voer jaar in',
    'LBL_ENTER_VALID_YEAR' => 'Voer a.u.b. een geldig jaar in',

    //File write error label
    'ERR_FILE_WRITE' => 'Fout: Kon niet schrijven naar bestand {0}. Controlleer systeem en webserver permissies.',
    'ERR_FILE_NOT_FOUND' => 'Fout: Kon bestand niet laden {0}. Controlleer systeem en webserver permissies.',

    'LBL_AND' => 'En',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Bestand op externe bron',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Beveiliging',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '"Dit is een voorbeeld import bestand dat een voorbeeld van de te verwachten inhoud van een bestand dat klaar is voor import"."Het bestand is een door komma\'s gescheiden CSV-bestand, met behulp van aanhalingstekens als de veld qualifier."

"De kopregel is de bovenste rij in het bestand en bevat de veld labels zoals u ze zou zien in de toepassing."
"Deze labels worden gebruikt voor het mappen van de gegevens in het bestand naar de velden in de applicatie."

"Opmerkingen: De database namen kunnen ook worden gebruikt in de kopregel Dit is handig wanneer u gebruik maakt van phpMyAdmin of een andere database tool om een geëxporteerde lijst met gegevens te importeren."
"De kolom volgorde is niet belangrijk omdat het import proces de gegevens naar de juiste velden matched op basis van de kopregel."


"Om dit bestand te gebruiken als een sjabloon, doet u het volgende:"
"1. Verwijder de voorbeeld rijen met gegevens"
"2. Verwijder de hulp tekst die u nu leest."
"3. Voer uw eigen gegevens in de juiste rijen en.. kolommen"
"4. Sla het bestand op een bekende locatie op uw systeem "
"5. Klik op de importeren optie in het menu Acties in de toepassing en kies het bestand om te uploaden"   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Er zijn geen huidige notificaties',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Fout bij het markeren van meldingen als gelezen',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Fout bij het ophalen van de waarde',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Bijwerken van sjabloonvariabelen mislukt',
    'LBL_ALT_SORT_DESC' => 'Sorteer aflopend',
    'LBL_ALT_SORT_ASC' => 'Sorteer oplopend',
    'LBL_ALT_SORT' => 'Sorteer',
    'LBL_ALT_SHOW_OPTIONS' => 'Toon opties',
    'LBL_ALT_HIDE_OPTIONS' => 'Verbergen opties',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Verplaats geselecteerde item naar de rechter lijst',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Verplaats geselecteerde item naar de linker lijst',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Verplaats geselecteerde item omhoog in de getoonde lijst volgorde',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Verplaats geselecteerde item omlaag in de getoonde lijst volgorde',
    'LBL_ALT_INFO' => 'Informatie',
    'MSG_DUPLICATE' => 'De {0} record die u gaat maken creëert misschien een duplicaat van een {0} record dat al bestaat. {1} records met vergelijkbare namen worden hieronder vermeld. Klik op {1} om door te gaan het creëren van deze nieuwe {0}, of selecteer een bestaande {0} hieronder vermeld.',
    'MSG_SHOW_DUPLICATES' => 'De {0} record die u gaat maken creëert misschien een duplicaat van een {0} record dat al bestaat. {1} records met vergelijkbare namen worden hieronder vermeld. Klik op Opslaan om door te gaan het creëren van deze nieuwe {0}, of klik op Annuleer om terug te keren naar de module zonder de {0} te creëren.',
    'LBL_EMAIL_TITLE' => 'e-mail adres',
    'LBL_EMAIL_OPT_TITLE' => 'opt out email adres',
    'LBL_EMAIL_INV_TITLE' => 'ongeldig email adres',
    'LBL_EMAIL_PRIM_TITLE' => 'Primaire e-mailadres maken',
    'LBL_SELECT_ALL_TITLE' => 'Selecteer alles',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Selecteer deze rij',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'Fout: Er was een fout tijden het uploaden. Fout code: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'Fout: Er was een fout tijden het uploaden. Fout code: {0} - {1}. De upload_maxsize is {2} ',
    'UPLOAD_ERROR_HOME_TEXT' => 'Fout: Er was een fout tijden het uploaden, neem kontakt op met de beheerder voor help.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Grote van de upload ({0} bytes) overtreft het toegestane maximum: {1} bytes',
    'UPLOAD_REQUEST_ERROR' => 'Er is een fout opgetreden. Ververs de pagana (F5) en probeer het opnieuw.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'Bewerk',
    'LBL_EDIT_BUTTON_TITLE' => 'Bewerk',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Dupliceer',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Dupliceer',
    'LBL_DISABLE_USER_2FA' => '2FA uitschakelen',
    'LBL_DELETE_BUTTON_KEY' => 'D',
    'LBL_DELETE_BUTTON_LABEL' => 'Verwijder',
    'LBL_DELETE_BUTTON_TITLE' => 'Verwijder',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Bulkactie',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Actie',
    'LBL_TOO_FEW_SELECTED' => 'Ongeldig aantal records geselecteerd. U moet een minimum van {min} records selecteren.',
    'LBL_TOO_MANY_SELECTED' => 'Ongeldig aantal records geselecteerd. U moet een minimum van {max} records selecteren.',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'Selecteren van alle records is niet beschikbaar voor deze actie. Selecteer individuele records.',
    'LBL_MISSING_HANDLER_DATA' => 'Onverwachte fout. Ontbrekende bulk actie gegevensverwerker uit reactie',
    'LBL_MISSING_HANDLER' => 'Onverwachte fout. Geen verwerker gedefinieerd voor de gekozen bulk actie',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'Onverwachte fout. Ontbrekende bulk actie route',
    'LBL_ACTION_ERROR' => 'Onverwachte fout bij aanroepen actie',
    'LBL_BULK_ACTION_ERROR' => 'Onverwachte fout bij aanroepen actie',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'Record(s) succesvol verwijderd',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'Weet u zeker dat u de geselecteerde records wilt bijwerken?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'Alle records met succes bijgewerkt',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'Gedeeltelijk succes. Sommige records zijn niet bijgewerkt. Controleer het logboek',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'Geen velden om bij te werken',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'Geen records om te updaten',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_ACLS' => 'Onvoldoende rechten, opslaan actie niet toegestaan',
    'LBL_UNEXPECTED_ERROR' => 'Onverwachte fout. Geen mogelijkheid om actie uit te voeren.',
    'LBL_RECORD_DELETE_SUCCESS' => 'Record succesvol verwijderd',
    'LBL_RECORD_DELETE_ALL_SUCCESS' => 'Records succesvol verwijderd',
    'LBL_RECORD_SNOOZE_SUCCESS' => 'Notificatie uitgesteld',
    'LBL_ERROR_SAVING' => 'Fout opgetreden tijdens het opslaan van record',
    'LBL_SAVE_BUTTON_KEY' => 'S',
    'LBL_SAVE_BUTTON_LABEL' => 'Opslaan',
    'LBL_NEW_EM_SURVEY' => 'Nieuwe enquête e-mail',
    'LBL_NEW_EM_TRANSACTIONAL' => 'Nieuwe transactionele e-mail',
    'LBL_NEW_EM_MARKETING' => 'Nieuwe marketing e-mail',
    'LBL_NEW_SURVEY' => 'Nieuwe enquête',
    'LBL_WEB_TO_LEAD' => 'Nieuw Web naar Persoon Formulier',
    'LBL_TYPE' => 'Type',
    'LBL_DATE_START' => 'Startdatum',
    'LBL_SEND_DATE' => 'Verzend datum',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Planning',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Niet mogelijk om te ontplannen als niet gepland',
    'LBL_SAVE_BUTTON_TITLE' => 'Opslaan',
    'LBL_SAVE_CONTINUE_LABEL' => 'Opslaan en doorgaan',
    'LBL_CANCEL_BUTTON_KEY' => 'X',
    'LBL_CANCEL_BUTTON_LABEL' => 'Annuleer',
    'LBL_CANCEL_BUTTON_TITLE' => 'Annuleer',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Jaarlijkse omzet per Account',
    'PIPELINE_BY_SALES_STAGE' => 'Pijplijn per verkoopstadium',
    'LEADS_BY_SOURCE' => 'Leads per bron',
    'LEADS_BY_STATUS' => 'Leads per Status',
    'ACCOUNT_TYPES_PER_MONTH' => 'Nieuwe accounts per maand',

    'ERR_CONNECTOR_NOT_ARRAY' => 'connector matrix in {0} zijn onjuist gedefinieerd of leeg en kan niet gebruikt worden.',
    'ERR_SUHOSIN' => 'Upload stream wordt geblokkeerd door Suhosin, voeg &quot;upload&quot; toe aan suhosin.executor.include.whitelist (Zie suitecrm.log voor meer informatie)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Slechte reactie van de server',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Offerte',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Verkoop prijs',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Handmatig',
        '5' => 'Elke 5 minuten',
        '15' => 'Elke 15 minuten',
        '30' => 'Elke 30 minuten',
        '60' => 'Elk uur',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Een herinnering is leeg of niet correct.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Herinnering is niet ingesteld voor een popup of email',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Geen genodigden voor herinnering',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Herinnering omvat niet alle genodigden, wilt u de herinnering verwijderen?',
    'LBL_DELETE_REMINDER' => 'Herinnering verwijderen',
    'LBL_OK' => 'Oké',
    'LBL_PROCEED' => 'Doorgaan',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Kies kolommen',
    'LBL_COLUMN_CHOOSER' => 'Kolomkiezer',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Wijzigingen opslaan',
    'LBL_DISPLAYED' => 'Weergegeven',
    'LBL_HIDDEN' => 'Verborgen',
    'ERR_EMPTY_COLUMNS_LIST' => 'In ieder geval één element vereist',

    'LBL_FILTER_HEADER_TITLE' => 'Filter',

    'LBL_CATEGORY' => 'Categorie',
    'LBL_LIST_CATEGORY' => 'Categorie',
    'ERR_FACTOR_TPL_INVALID' => 'Factor verificatie bericht is ongeldig, neem contact op met uw beheerder.',
    'LBL_SUBTHEMES' => 'Stijl',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Dauw',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Dag',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Schemer',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Nacht',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Middag',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Concept verwijderen',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Deze actie zal de e-mail verwijderen, weet u zeker dat u wilt doorgaan?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Afsluiten dialoogvenster samenstellen',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'Door het verlaten van de dialoogvenster zullen alle ingevoerde gegevens verloren gaan, wilt u blijven?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Een E-mail sjabloon toepassen',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Deze actie zal het berichtveld overschrijven, wilt u doorgaan?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Bevestigde Opt-In',
    'LBL_OPT_IN_TITLE' => 'Opt-in',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Bevestig Opt-In datum',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Bevestig Opt-In verzonden datum',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Bevestigde Opt-In fail datum',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Bevestig Opt-In Token',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Opt In e-mail template is niet geconfigureerd. Configureer de e-mailinstellingen.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Opt In vereist het e-mailbericht verband houden met Account/Contact/Lead/Target',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Niet-erfbare groep',
    'LBL_PRIMARY_GROUP' => "Primaire Groep",

    // footer
    'LBL_SUITE_TOP' => 'Terug naar boven',
    'LBL_SUITE_SUPERCHARGED' => 'Supercharged door SuiteCRM',
    'LBL_SUITE_POWERED_BY' => 'Powered door SugarCRM',
    'LBL_SUITE_DESC1' => 'SuiteCRM is geschreven en samengesteld door <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. Het programma wordt geleverd AS IS, zonder garantie. Licentie verkregen onder AGPLv3.',
    'LBL_SUITE_DESC2' => 'Dit programma is vrije software; u kunt het herdistribueren en/of aanpassen onder de voorwaarden van de GNU Affero General Public License, versie 3, zoals gepubliceerd door de Free Software Foundation, met inbegrip van de aanvullende machtiging uiteengezet in de koptekst van de bron-code.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is een handelsmerk van SuiteCRM Ltd. Alle andere bedrijfs- en productnamen kunnen handelsmerken zijn van de betreffende bedrijven waarmee ze verbonden zijn.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Reset wachtwoord',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Verzenden opt-in email bevestigen',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Opt-In E-mail verzenden alleen voor Accounts/contactpersonen/Leads/vooruitzichten bevestigen',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Bevestigen van de Opt-In E-mail verzenden is uitgeschakeld, bevestigen Opt In optie in e-mailinstellingen inschakelen of neem contact op met uw beheerder.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Verzenden van bevestigings Opt-In E-mail is niet mogelijk omdat het Contact geen primaire e-mailadres heeft',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Verzenden van bevestigings Opt-In E-mail is mislukt',
    'LBL_CONFIRM_EMAIL_SENT' => 'Bevestigings opt-In E-mail is verzonden',

    'LBL_SEND_TEST_EMAIL' => 'Testmail verzenden',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Selecteer de e-mailadressen / gebruiker(s) en/of doelenlijst(en) om naar te verzenden.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'E-mail succesvol verzonden',
    'LBL_PROSPECT_LIST_NAME' => 'Verzendlijsten',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'GETOOND',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'VERBORGEN',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Afsluiten',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'Wijzigingen opslaan',
    'LBL_COLUMN_SELECTOR_MODAL_TITLE' => 'Kolommen kiezen',

    // Two-Factor Authentication
    'LBL_ENTER_AUTH_APP_2FA_CODE' => 'Voer de verificatie code van uw authenticatie app in',
    'LBL_ENABLE_2FA_LABEL' => 'Tweestaps verificatie inschakelen',
    'LBL_BACKUP_CODES' => 'Recovery/Backup Codes',
    'LBL_BACKUP_CODES_INFO' => 'Back-up codes zijn eenmalige wachtwoorden wanneer u niet kunt verifiëren via uw Authenticatie app.',
    'LBL_BACKUP_CODES_WARN' => ' WAARSCHUWING: Deze codes worden slechts één keer gegenereerd. Kopieer VOOR verificatie omdat deze niet opnieuw zal worden weergegeven.',
    'LBL_PROBLEMS_GENERATING_CODE' => 'Problemen bij het genereren van de code?',
    'LBL_BACKUP_CODES_FALLBACK_INSTRUCTIONS' => 'Gebruik een van de back-up codes (het verloopt nadat het is gebruikt)',
    'LBL_OTP_SETUP' => 'Gebruik een OTP (eenmalig wachtwoord) authenticator op je mobiel of computer om 2FA (Two-Factor Authentication) in te schakelen.',
    'LBL_QR_CODE_HELP' => "Als u dat nog niet gedaan heeft, download dan een Authenticator applicatie (zoals FreeOTP of Google Authenticator). Gebruik die app om de QR code te scannen.",
    'LBL_USE_SECRET' => "Niet mogelijk om de QR Code te scannen?",
    'LBL_USE_SECRET_DESC' => "Als u de QR-code niet kunt scannen, vul dan het onderstaande geheim handmatig in uw authenticatie app.",
    'LBL_HIDE_SECRET' => "Verberg TOTP geheim",
    'LBL_2FA_LOGIN_CANCEL' => 'Authenticatie in twee stappen geannuleerd',

    'LBL_FACTOR_AUTH_DISABLE' => 'Authenticatie in twee stappen is uitgeschakeld',
    'LBL_FACTOR_AUTH_SUCCESS' => 'Authenticatie in twee stappen is geslaagd',
    'LBL_FACTOR_AUTH_FAIL' => "Authenticatie in twee stappen mislukt. Probeer het opnieuw.",
    'LBL_FACTOR_AUTH_TOO_MANY_ATTEMPTS' => 'Te veel onjuiste codes. Probeer het later opnieuw.',

    'LBL_VERIFY_2FA' => 'Verifieer code',
    'LBL_TWO_FACTOR_AUTH' => 'Authenticatie in twee stappen',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD' => 'Authenticator app',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD_DESCRIPTION' => 'Gebruik een authenticatie app om 2-factor authenticatie codes te genereren wanneer dit wordt gevraagd',
    'LBL_ENABLE' => 'Inschakelen',
    'LBL_ENABLED' => 'Ingeschakeld',
    'LBL_DISABLE' => 'Uitschakelen',
    'LBL_GENERATED' => 'Gegenereerd',
    'LBL_REGENERATE_CODES' => 'Opnieuw genereren',
    'LBL_REGENERATED_BACKUP_CODES' => 'Reservekopie codes opnieuw gegenereerd'

);

$app_list_strings['moduleList']['Library'] = 'Bibliotheek';
$app_list_strings['moduleList']['EmailAddresses'] = 'E-mailadres';
$app_list_strings['project_priority_default'] = 'Middel';
$app_list_strings['project_priority_options'] = array(
    'High' => 'Hoog',
    'Medium' => 'Middel',
    'Low' => 'Laag',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Toestemming',
    'contract' => 'Contract',
    'legal_obligation' => 'Wettelijke verplichting',
    'protection_of_interest' => 'Bescherming van belang',
    'public_interest' => 'Openbaar belang',
    'legitimate_interest' => 'Rechtmatig belang',
    'withdrawn' => 'Ingetrokken',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Website',
    'phone' => 'Telefoon',
    'given_to_user' => 'Gegeven aan de gebruiker',
    'email' => 'E-mail',
    'third_party' => 'Derde partij',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Kennisbank ';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'ABU DHABI',
    'ADEN' => 'ADEN',
    'AFGHANISTAN' => 'Afghanistan',
    'ALBANIA' => 'Albanië',
    'ALGERIA' => 'Algerije',
    'AMERICAN SAMOA' => 'AMERIKAANS-SAMOA',
    'ANDORRA' => 'ANDORRA',
    'ANGOLA' => 'ANGOLA',
    'ANTARCTICA' => 'ANTARCTICA',
    'ANTIGUA' => 'ANTIGUA',
    'ARGENTINA' => 'Argentinië',
    'ARMENIA' => 'Armenië',
    'ARUBA' => 'ARUBA',
    'AUSTRALIA' => 'Australië',
    'AUSTRIA' => 'Oostenrijk',
    'AZERBAIJAN' => 'Azerbeidzjan',
    'BAHAMAS' => 'BAHAMA \'S',
    'BAHRAIN' => 'Bahrein',
    'BANGLADESH' => 'BANGLADESH',
    'BARBADOS' => 'BARBADOS',
    'BELARUS' => 'Wit-Rusland',
    'BELGIUM' => 'Belgie',
    'BELIZE' => 'Belize',
    'BENIN' => 'BENIN',
    'BERMUDA' => 'BERMUDA',
    'BHUTAN' => 'BHUTAN',
    'BOLIVIA' => 'Bolivië',
    'BOSNIA' => 'BOSNIË',
    'BOTSWANA' => 'BOTSWANA',
    'BOUVET ISLAND' => 'BOUVET EILAND',
    'BRAZIL' => 'Brazilië',
    'BRITISH ANTARCTICA TERRITORY' => 'BRITS TERRITORIUM IN ANTARCTICA',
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
    'CROATIA' => 'KROATIË',
    'CUBA' => 'CUBA',
    'CURACAO' => 'CURACAO',
    'CYPRUS' => 'CYPRUS',
    'CZECH REPUBLIC' => 'Tsjechische Republiek',
    'DAHOMEY' => 'DAHOMEY',
    'DENMARK' => 'Denemarken',
    'DJIBOUTI' => 'DJIBOUTI',
    'DOMINICA' => 'DOMINICA',
    'DOMINICAN REPUBLIC' => 'DOMINICAANSE REPUBLIEK',
    'DUBAI' => 'DUBAI',
    'ECUADOR' => 'ECUADOR',
    'EGYPT' => 'EGYPTE',
    'EL SALVADOR' => 'EL SALVADOR',
    'EQUATORIAL GUINEA' => 'EQUATORIAAL-GUINEA',
    'ESTONIA' => 'ESTLAND',
    'ETHIOPIA' => 'ETHIOPIË',
    'FAEROE ISLANDS' => 'FAERÖER',
    'FALKLAND ISLANDS' => 'FALKLAND EILANDEN',
    'FIJI' => 'FIJI',
    'FINLAND' => 'FINLAND',
    'FRANCE' => 'FRANKRIJK',
    'FRENCH GUIANA' => 'FRANS-GUYANA',
    'FRENCH POLYNESIA' => 'FRANS-POLYNESIË',
    'GABON' => 'GABON',
    'GAMBIA' => 'GAMBIA',
    'GEORGIA' => 'GEORGIË',
    'GERMANY' => 'Duitsland',
    'GHANA' => 'GHANA',
    'GIBRALTAR' => 'GIBRALTAR',
    'GREECE' => 'GRIEKENLAND',
    'GREENLAND' => 'GROENLAND',
    'GUADELOUPE' => 'GUADELOUPE',
    'GUAM' => 'GUAM',
    'GUATEMALA' => 'GUATEMALA',
    'GUINEA' => 'GUINEE',
    'GUYANA' => 'GUYANA',
    'HAITI' => 'HAÏTI',
    'HONDURAS' => 'HONDURAS',
    'HONG KONG' => 'HONG KONG',
    'HUNGARY' => 'HONGARIJE',
    'ICELAND' => 'IJSLAND',
    'IFNI' => 'IFNI',
    'INDIA' => 'INDIA',
    'INDONESIA' => 'INDONESIE',
    'IRAN' => 'IRAN',
    'IRAQ' => 'IRAK',
    'IRELAND' => 'IERLAND',
    'ISRAEL' => 'ISRAEL',
    'ITALY' => 'ITALIE',
    'IVORY COAST' => 'IVOOR KUST',
    'JAMAICA' => 'JAMAICA',
    'JAPAN' => 'JAPAN',
    'JORDAN' => 'JORDANIE',
    'KAZAKHSTAN' => 'KAZAKHSTAN',
    'KENYA' => 'KENIA',
    'KOREA' => 'KOREA',
    'KOREA, SOUTH' => 'ZUID KOREA',
    'KUWAIT' => 'KOEWEIT',
    'KYRGYZSTAN' => 'KYRGYZSTAN',
    'LAOS' => 'LAOS',
    'LATVIA' => 'LETLAND',
    'LEBANON' => 'LIBANON',
    'LEEWARD ISLANDS' => 'LEEWARD EILANDEN',
    'LESOTHO' => 'LESOTHO',
    'LIBYA' => 'LIBIË',
    'LIECHTENSTEIN' => 'LIECHTENSTEIN',
    'LITHUANIA' => 'LITOUWEN',
    'LUXEMBOURG' => 'LUXEMBURG',
    'MACAO' => 'MACAO',
    'MACEDONIA' => 'MACEDONIË',
    'MADAGASCAR' => 'MADAGASKAR',
    'MALAWI' => 'MALAWI',
    'MALAYSIA' => 'MALEISIË',
    'MALDIVES' => 'MALEDIVEN',
    'MALI' => 'MALI',
    'MALTA' => 'MALTA',
    'MARTINIQUE' => 'MARTINIQUE',
    'MAURITANIA' => 'MAURITANIË',
    'MAURITIUS' => 'MAURITIUS',
    'MELANESIA' => 'MELANESIË',
    'MEXICO' => 'MEXICO',
    'MOLDOVIA' => 'MOLDAVIË',
    'MONACO' => 'MONACO',
    'MONGOLIA' => 'MOGOLIË',
    'MOROCCO' => 'MAROCCO',
    'MOZAMBIQUE' => 'MOZAMBIQUE',
    'MYANAMAR' => 'MYANAMAR',
    'NAMIBIA' => 'NAMIBIE',
    'NEPAL' => 'NEPAL',
    'NETHERLANDS' => 'Nederland',
    'NETHERLANDS ANTILLES' => 'NEDERLANDSE ANTILLEN',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'NEDERLANDSE ANTILLEN NEUTRALE ZONE',
    'NEW CALADONIA' => 'NIEUWE CALADONIA',
    'NEW HEBRIDES' => 'NIEUWE HEBRIDEN',
    'NEW ZEALAND' => 'NIEUW-ZEELAND',
    'NICARAGUA' => 'NICARAGUA',
    'NIGER' => 'NIGER',
    'NIGERIA' => 'NIGERIA',
    'NORFOLK ISLAND' => 'NORFOLK ISLAND',
    'NORWAY' => 'NOORWEGEN',
    'OMAN' => 'OMAN',
    'OTHER' => 'ANDERE',
    'PACIFIC ISLAND' => 'PACIFIC EILAND',
    'PAKISTAN' => 'PAKISTAN',
    'PANAMA' => 'PANAMA',
    'PAPUA NEW GUINEA' => 'PAPOEA-NIEUW-GUINEA',
    'PARAGUAY' => 'PARAGUAY',
    'PERU' => 'PERU',
    'PHILIPPINES' => 'FILIPPIJNEN',
    'POLAND' => 'POLEN',
    'PORTUGAL' => 'PORTUGAL',
    'PORTUGUESE TIMOR' => 'OOST-TIMOR',
    'PUERTO RICO' => 'PUERTO RICO',
    'QATAR' => 'QATAR',
    'REPUBLIC OF BELARUS' => 'REPUBLIEK BELARUS',
    'REPUBLIC OF SOUTH AFRICA' => 'REPUBLIEK VAN ZUID-AFRIKA',
    'REUNION' => 'REÜNIE',
    'ROMANIA' => 'ROEMENIË',
    'RUSSIA' => 'RUSLAND',
    'RWANDA' => 'RWANDA',
    'RYUKYU ISLANDS' => 'RIUKIU-EILANDEN',
    'SABAH' => 'SABAH',
    'SAN MARINO' => 'SAN MARINO',
    'SAUDI ARABIA' => 'SAUDI-ARABIË',
    'SENEGAL' => 'SENEGAL',
    'SERBIA' => 'SERVIË',
    'SEYCHELLES' => 'SEYCHELLEN',
    'SIERRA LEONE' => 'SIERRA LEONE',
    'SINGAPORE' => 'SINGAPORE',
    'SLOVAKIA' => 'SLOWAKIJE',
    'SLOVENIA' => 'SLOVENIË',
    'SOMALILIAND' => 'SOMALILIAND',
    'SOUTH AFRICA' => 'ZUID-AFRIKA',
    'SOUTH YEMEN' => 'ZUID-JEMEN',
    'SPAIN' => 'SPANJE',
    'SPANISH SAHARA' => 'SPAANSE SAHARA',
    'SRI LANKA' => 'SRI LANKA',
    'ST. KITTS AND NEVIS' => 'ST. KITTS EN NEVIS',
    'ST. LUCIA' => 'ST. LUCIA',
    'SUDAN' => 'SOEDAN',
    'SURINAM' => 'SURINAME',
    'SW AFRICA' => 'SW AFRIKA',
    'SWAZILAND' => 'SWAZILAND',
    'SWEDEN' => 'ZWEDEN',
    'SWITZERLAND' => 'ZWITSERLAND',
    'SYRIA' => 'SYRIË',
    'TAIWAN' => 'TAIWAN',
    'TAJIKISTAN' => 'TADZJIKISTAN',
    'TANZANIA' => 'TANZANIA',
    'THAILAND' => 'THAILAND',
    'TONGA' => 'TONGA',
    'TRINIDAD' => 'TRINIDAD',
    'TUNISIA' => 'TUNESIË',
    'TURKEY' => 'TURKIJE',
    'UGANDA' => 'OEGANDA',
    'UKRAINE' => 'OEKRAÏNE',
    'UNITED ARAB EMIRATES' => 'VERENIGDE ARABISCHE EMIRATEN',
    'UNITED KINGDOM' => 'VERENIGD KONINKRIJK',
    'URUGUAY' => 'URUGUAY',
    'US PACIFIC ISLAND' => 'AMERIKAANSE PACIFIC ISLAND',
    'US VIRGIN ISLANDS' => 'AMERIKAANSE MAAGDENEILANDEN',
    'USA' => 'VERENIGDE STATEN',
    'UZBEKISTAN' => 'OEZBEKISTAN',
    'VANUATU' => 'VANUATU',
    'VATICAN CITY' => 'VATICAANSTAD',
    'VENEZUELA' => 'VENUZUELA',
    'VIETNAM' => 'VIETNAM',
    'WAKE ISLAND' => 'WAKE EILAND',
    'WEST INDIES' => 'WEST-INDIË',
    'WESTERN SAHARA' => 'WESTELIJKE SAHARA',
    'YEMEN' => 'JEMEN',
    'ZAIRE' => 'ZAÏRE',
    'ZAMBIA' => 'ZAMBIA',
    'ZIMBABWE' => 'ZIMBABWE',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'BIG-5 (Taiwan en Hongkong)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'Cp1251 (MS cyrillisch)',
    'CP1252' => 'CP1252 (MS West Europese & U.S.)',
    'EUC-CN' => 'EUC-CN (vereenvoudigde Chinees GB2312)',
    'EUC-JP' => 'EUC-JP (Japans Unix)',
    'EUC-KR' => 'EUC-KR (Koreaans)',
    'EUC-TW' => 'EUC-TW (Taiwanees)',
    'ISO-2022-JP' => 'ISO-2022-JP (Japans)',
    'ISO-2022-KR' => 'ISO-2022-KR (Koreaans)',
    'ISO-8859-1' => 'ISO-8859-1 (West-Europees en VS)',
    'ISO-8859-2' => 'ISO-8859-2 (Centraal- en Oost-Europese)',
    'ISO-8859-3' => 'ISO-8859-3 (Latijn 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Latijnse 4)',
    'ISO-8859-5' => 'ISO-8859-5 (cyrillisch)',
    'ISO-8859-6' => 'ISO-8859-6 (Arabisch)',
    'ISO-8859-7' => 'ISO-8859-7 (Grieks)',
    'ISO-8859-8' => 'ISO-8859-8 (Hebreeuws)',
    'ISO-8859-9' => 'ISO-8859-9 (Latijn 5)',
    'ISO-8859-10' => 'ISO-8859-10 (Latijnse 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Latijnse 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Latijnse 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Latijnse 9)',
    'KOI8-R' => 'KOI8-R (Cyrillisch Russisch)',
    'KOI8-U' => 'KOI8-U (Cyrillisch Oekraine)',
    'SJIS' => 'SJIS (MS Japans)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'Afrika/Algiers',
    'Africa/Luanda' => 'Afrika/Luanda',
    'Africa/Porto-Novo' => 'Afrika/Porto-Novo',
    'Africa/Gaborone' => 'Afrika/Gaborone',
    'Africa/Ouagadougou' => 'Afrika/Ouagadougou',
    'Africa/Bujumbura' => 'Afrika/Bujumbura',
    'Africa/Douala' => 'Afrika/Douala',
    'Atlantic/Cape_Verde' => 'Atlantic/Kaapverdië',
    'Africa/Bangui' => 'Afrika/Bangui',
    'Africa/Ndjamena' => 'Afrika/Ndjamena',
    'Indian/Comoro' => 'Indische/Comorese',
    'Africa/Kinshasa' => 'Afrika/Kinshasa',
    'Africa/Lubumbashi' => 'Afrika/Lubumbashi',
    'Africa/Brazzaville' => 'Afrika/Brazzaville',
    'Africa/Abidjan' => 'Afrika/Abidjan',
    'Africa/Djibouti' => 'Afrika/Djiboutiaanse',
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
    'Indian/Antananarivo' => 'Indische/Antananarivo',
    'Africa/Blantyre' => 'Afrika/Blantyre',
    'Africa/Bamako' => 'Afrika/Bamako',
    'Africa/Nouakchott' => 'Afrika/Nouakchott',
    'Indian/Mauritius' => 'Indische/Mauritiaanse',
    'Indian/Mayotte' => 'Indische/Mayotte',
    'Africa/Casablanca' => 'Afrika/Casablanca',
    'Africa/El_Aaiun' => 'Afrika/El Aaiún',
    'Africa/Maputo' => 'Afrika/Maputo',
    'Africa/Windhoek' => 'Afrika/Windhoek',
    'Africa/Niamey' => 'Afrika/Niamey',
    'Africa/Lagos' => 'Afrika/Lagos',
    'Indian/Reunion' => 'Indische/reünie',
    'Africa/Kigali' => 'Afrika/Kigali',
    'Atlantic/St_Helena' => 'ATLANTIC/ST.HELENA',
    'Africa/Sao_Tome' => 'Afrika/Sao Tome',
    'Africa/Dakar' => 'Afrika/Dakar',
    'Indian/Mahe' => 'Indische/Mahe',
    'Africa/Freetown' => 'Afrika/Freetown',
    'Africa/Mogadishu' => 'Afrika/Mogadishu',
    'Africa/Johannesburg' => 'Afrika/Johannesburg',
    'Africa/Khartoum' => 'Afrika/Khartoum',
    'Africa/Mbabane' => 'Afrika/Mbabane',
    'Africa/Dar_es_Salaam' => 'Afrika/Dar es Salaam',
    'Africa/Lome' => 'Afrika/Lome',
    'Africa/Tunis' => 'Afrika/Tunesie',
    'Africa/Kampala' => 'Afrika/Kampala',
    'Africa/Lusaka' => 'Afrika/Lusaka',
    'Africa/Harare' => 'Afrika/Harare',
    'Antarctica/Casey' => 'Antarctica/Casey',
    'Antarctica/Davis' => 'Antarctica/Davis',
    'Antarctica/Mawson' => 'Antarctica/Mawson',
    'Indian/Kerguelen' => 'Indische/Kerguelen',
    'Antarctica/DumontDUrville' => 'Antarctica/Dumont Durville',
    'Antarctica/Syowa' => 'Antarctica/Syowa',
    'Antarctica/Vostok' => 'Antarctica/Vostok',
    'Antarctica/Rothera' => 'Antarctica/Rothera',
    'Antarctica/Palmer' => 'Antarctica/Palmer',
    'Antarctica/McMurdo' => 'Antarctica/McMurdo',
    'Asia/Kabul' => 'Azië/Kabul',
    'Asia/Yerevan' => 'Azië/Yerevan',
    'Asia/Baku' => 'Azië/Bakoe',
    'Asia/Bahrain' => 'Azië/Bahrein',
    'Asia/Dhaka' => 'Azië/Dhaka',
    'Asia/Thimphu' => 'Azië/Thimphu',
    'Indian/Chagos' => 'India/Chagos',
    'Asia/Brunei' => 'Azië/Brunei',
    'Asia/Rangoon' => 'Azië/Rangoon',
    'Asia/Phnom_Penh' => 'Azië/Phnom Penh',
    'Asia/Beijing' => 'Azië/Beijing',
    'Asia/Harbin' => 'Azië/Harbin',
    'Asia/Shanghai' => 'Azië/Shanghai',
    'Asia/Chongqing' => 'Azië/Chongqing',
    'Asia/Urumqi' => 'Azië/Urumqi',
    'Asia/Kashgar' => 'Azië/Kashgar',
    'Asia/Hong_Kong' => 'Azië/Hong Kong',
    'Asia/Taipei' => 'Azië/Taipei',
    'Asia/Macau' => 'Azië/Macau',
    'Asia/Nicosia' => 'Azië/Nicosia',
    'Asia/Tbilisi' => 'Azië/Tbilisi',
    'Asia/Dili' => 'Azië/Dili',
    'Asia/Calcutta' => 'Azië/Calcutta',
    'Asia/Jakarta' => 'Azië/Jakarta',
    'Asia/Pontianak' => 'Azië/Pontianak',
    'Asia/Makassar' => 'Azië/Makassar',
    'Asia/Jayapura' => 'Azië/Jayapura',
    'Asia/Tehran' => 'Azië/Teheran',
    'Asia/Baghdad' => 'Azië/Bagdad',
    'Asia/Jerusalem' => 'Azië/Jeruzalem',
    'Asia/Tokyo' => 'Azië/Tokyo',
    'Asia/Amman' => 'Azië/Amman',
    'Asia/Almaty' => 'Azië/Almaty',
    'Asia/Qyzylorda' => 'Azië/Qyzylorda',
    'Asia/Aqtobe' => 'Azië/Aqtobe',
    'Asia/Aqtau' => 'Azië/Aqtau',
    'Asia/Oral' => 'Azië/Oral',
    'Asia/Bishkek' => 'Azië/Bisjkek',
    'Asia/Seoul' => 'Azië/Seoul',
    'Asia/Pyongyang' => 'Azië/Pyongyang',
    'Asia/Kuwait' => 'Azië/Koeweit',
    'Asia/Vientiane' => 'Azië/Vientiane',
    'Asia/Beirut' => 'Azië/Beiroet',
    'Asia/Kuala_Lumpur' => 'Azië/Kuala Lumpur',
    'Asia/Kuching' => 'Azië/Kuching',
    'Indian/Maldives' => 'Indische/Maldiven',
    'Asia/Hovd' => 'Azië/Hovd',
    'Asia/Ulaanbaatar' => 'Azië/Ulaanbaatar',
    'Asia/Choibalsan' => 'Azië/Tsjojbalsan',
    'Asia/Katmandu' => 'Azië/Katmandu',
    'Asia/Muscat' => 'Azië/Muscat',
    'Asia/Karachi' => 'Azië/Karachi',
    'Asia/Gaza' => 'Azië/Gaza',
    'Asia/Manila' => 'Azië/Manilla',
    'Asia/Qatar' => 'Azië/Qatar',
    'Asia/Riyadh' => 'Azië/Riyadh',
    'Asia/Singapore' => 'Azië/Singapore',
    'Asia/Colombo' => 'Azië/Colombo',
    'Asia/Damascus' => 'Azië/Damascus',
    'Asia/Dushanbe' => 'Azië/Dushanbe',
    'Asia/Bangkok' => 'Azië/Bangkok',
    'Asia/Ashgabat' => 'Azië/Ashgabat',
    'Asia/Dubai' => 'Azië/Dubai',
    'Asia/Samarkand' => 'Azië/Samarkand',
    'Asia/Tashkent' => 'Azië/Tasjkent',
    'Asia/Saigon' => 'Azië/Saigon',
    'Asia/Aden' => 'Azië/Aden',
    'Australia/Darwin' => 'Australië/Darwin',
    'Australia/Perth' => 'Australië/Perth',
    'Australia/Brisbane' => 'Australië/Brisbane',
    'Australia/Lindeman' => 'Australië/Lindeman',
    'Australia/Adelaide' => 'Australië/Adelaide',
    'Australia/Hobart' => 'Australië/Hobart',
    'Australia/Currie' => 'Australië/Currie',
    'Australia/Melbourne' => 'Australië/Melbourne',
    'Australia/Sydney' => 'Australië/Sydney',
    'Australia/Broken_Hill' => 'Australië/Broken Hill',
    'Indian/Christmas' => 'India/Kerst',
    'Pacific/Rarotonga' => 'Pacific/Rarotonga',
    'Indian/Cocos' => 'India/Cocos',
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
    'Europe/London' => 'Europa/London',
    'Europe/Dublin' => 'Europa/Dublin',
    'WET' => 'NAT',
    'CET' => 'CET',
    'MET' => 'MET',
    'EET' => 'EET',
    'Europe/Tirane' => 'Europa/Tirane',
    'Europe/Andorra' => 'Europa/Andorra',
    'Europe/Vienna' => 'Europa/Wenen',
    'Europe/Minsk' => 'Europa/Minsk',
    'Europe/Brussels' => 'Europa/Brussel',
    'Europe/Sofia' => 'Europa/Sofia',
    'Europe/Prague' => 'Europa/Praag',
    'Europe/Copenhagen' => 'Europa/Kopenhagen',
    'Atlantic/Faeroe' => 'Atlantic/Faeroe',
    'America/Danmarkshavn' => 'Amerika/Danmarkshavn',
    'America/Scoresbysund' => 'Amerika/Scoresbysund',
    'America/Godthab' => 'Amerika/Godthab',
    'America/Thule' => 'Amerika/Thule',
    'Europe/Tallinn' => 'Europa/Tallinn',
    'Europe/Helsinki' => 'Europa/Helsinki',
    'Europe/Paris' => 'Europa/Parijs',
    'Europe/Berlin' => 'Europa/Berlijn',
    'Europe/Gibraltar' => 'Europa/Gibraltar',
    'Europe/Athens' => 'Europa/Athene',
    'Europe/Budapest' => 'Europa/Boedapest',
    'Atlantic/Reykjavik' => 'Atlantisch/Reykjavik',
    'Europe/Rome' => 'Europa/Rome',
    'Europe/Riga' => 'Europa/Riga',
    'Europe/Vaduz' => 'Europa/Vaduz',
    'Europe/Vilnius' => 'Europa/Vilnius',
    'Europe/Luxembourg' => 'Europa/Luxemburg',
    'Europe/Malta' => 'Europa/Malta',
    'Europe/Chisinau' => 'Europa/Chisinau',
    'Europe/Monaco' => 'Europa/Monaco',
    'Europe/Amsterdam' => 'Europa/Amsterdam',
    'Europe/Oslo' => 'Europa/Oslo',
    'Europe/Warsaw' => 'Europa/Warschau',
    'Europe/Lisbon' => 'Europa/Lissabon',
    'Atlantic/Azores' => 'Atlantisch/Azoren',
    'Atlantic/Madeira' => 'Atlantisch/Madeira',
    'Europe/Bucharest' => 'Europa/Bucharest',
    'Europe/Kaliningrad' => 'Europa/Kaliningrad',
    'Europe/Moscow' => 'Europa/Moskou',
    'Europe/Samara' => 'Europa/Samara',
    'Asia/Yekaterinburg' => 'Azië/Jekaterinenburg',
    'Asia/Omsk' => 'Azië/Omsk',
    'Asia/Novosibirsk' => 'Azië/Novosibirsk',
    'Asia/Krasnoyarsk' => 'Azië/Krasnojarsk',
    'Asia/Irkutsk' => 'Azië/Irkoetsk',
    'Asia/Yakutsk' => 'Azië/Yakutsk',
    'Asia/Vladivostok' => 'Azië/Vladivostok',
    'Asia/Sakhalin' => 'Azië/Sachalin',
    'Asia/Magadan' => 'Azië/Magadan',
    'Asia/Kamchatka' => 'Azië/Kamtsjatka',
    'Asia/Anadyr' => 'Azië/Anadyr',
    'Europe/Belgrade' => 'Europa/Belgrado',
    'Europe/Madrid' => 'Europa/Madrid',
    'Africa/Ceuta' => 'Afrika/Ceuta',
    'Atlantic/Canary' => 'Atlantisch/Canarische',
    'Europe/Stockholm' => 'Europa/Stockholm',
    'Europe/Zurich' => 'Europa/Zurich',
    'Europe/Istanbul' => 'Europa/Istanbul',
    'Europe/Kiev' => 'Europa/Kiev',
    'Europe/Uzhgorod' => 'Europa/Oezjhorod',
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
    'America/Nipigon' => 'Amerika/Nipigonmeer',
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
    'America/Mexico_City' => 'Amerika/Mexico Stad',
    'America/Chihuahua' => 'Amerika/Chihuahua',
    'America/Hermosillo' => 'Amerika/Hermosillo',
    'America/Mazatlan' => 'Amerika/Mazatlan',
    'America/Tijuana' => 'Amerika/Tijuana',
    'America/Anguilla' => 'Amerika/Anguilla',
    'America/Antigua' => 'Amerika/Antigua',
    'America/Nassau' => 'Amerika/Nassau',
    'America/Barbados' => 'Amerika/Barbadaanse',
    'America/Belize' => 'Amerika/Belize',
    'Atlantic/Bermuda' => 'Atlantisch/Bermuda',
    'America/Cayman' => 'Amerika/Cayman',
    'America/Costa_Rica' => 'Amerika/Costa Rica',
    'America/Havana' => 'Amerika/Havana',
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
    'America/St_Kitts' => 'Amerika/St. Kitts',
    'America/St_Lucia' => 'Amerika/St. Lucia',
    'America/Miquelon' => 'Amerika/Miquelon',
    'America/St_Vincent' => 'Amerika/St. Vincent',
    'America/Grand_Turk' => 'Amerika/Grand Turk',
    'America/Tortola' => 'Amerika/Tortola',
    'America/St_Thomas' => 'Amerika/St. Thomas',
    'America/Argentina/Buenos_Aires' => 'Amerika/Argentinië/Buenos Aires',
    'America/Argentina/Cordoba' => 'Amerika/Argentinië/Cordoba',
    'America/Argentina/Tucuman' => 'Amerika/Argentina/Tucuman',
    'America/Argentina/La_Rioja' => 'Amerika/Argentinië/La_Rioja',
    'America/Argentina/San_Juan' => 'Amerika/Argentinië/San_Juan',
    'America/Argentina/Jujuy' => 'Amerika/Argentinië/Jujuy',
    'America/Argentina/Catamarca' => 'Amerika/Argentinië/Catamarca',
    'America/Argentina/Mendoza' => 'Amerika/Argentinië/Mendoza',
    'America/Argentina/Rio_Gallegos' => 'Amerika/Argentinië/Rio Gallegos',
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
    'America/Porto_Velho' => 'Amerika/Porto_Velho',
    'America/Boa_Vista' => 'Amerika/Boa Vista',
    'America/Manaus' => 'Amerika/Manaus',
    'America/Eirunepe' => 'Amerika/Eirunepe',
    'America/Rio_Branco' => 'Amerika/Rio Branco',
    'America/Santiago' => 'Amerika/Santiago',
    'Pacific/Easter' => 'Pacific/Pasen',
    'America/Bogota' => 'Amerika/Bogota',
    'America/Curacao' => 'Amerika/Curacao',
    'America/Guayaquil' => 'Amerika/Guayaquil',
    'Pacific/Galapagos' => 'Pacific/Galapagos',
    'Atlantic/Stanley' => 'Atlantisch/Stanley',
    'America/Cayenne' => 'Amerika/Cayenne',
    'America/Guyana' => 'Amerika/Guyaanse',
    'America/Asuncion' => 'Amerika/Asuncion',
    'America/Lima' => 'Amerika/Lima',
    'Atlantic/South_Georgia' => 'Atlantisch/South Georgia',
    'America/Paramaribo' => 'Amerika/Paramaribo',
    'America/Port_of_Spain' => 'Amerika/Port-van-Spain',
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
    'Google' => 'Google contactpersonen',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Drive',
);
$app_list_strings['token_status'] = array(
    1 => 'Verzoek',
    2 => 'Toegang',
    3 => 'Ongeldig',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Campagne',
    'email' => 'E-mail',
    'event' => 'Evenement',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Campagne',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Campagne',
    'email' => 'E-mail',
    'event' => 'Evenement',
    'system' => 'Systeem',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Kennisbank ';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'KB-Categorieën';
$app_list_strings['aok_status_list']['Draft'] = 'Concept';
$app_list_strings['aok_status_list']['Expired'] = 'Verlopen';
$app_list_strings['aok_status_list']['In_Review'] = 'In Behandeling';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Prive';
$app_list_strings['aok_status_list']['published_public'] = 'Openbare';

$app_list_strings['moduleList']['FP_events'] = 'Evenementen';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Locaties';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Uitgenodigd';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Niet uitgenodigd';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Bijwonen';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Niet deelgenomen';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Geaccepteerd';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Afgewezen';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Geen Antwoord';

$app_strings['LBL_STATUS_EVENT'] = 'Status uitnodiging';
$app_strings['LBL_ACCEPT_STATUS'] = 'Accepteer status';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Huidige pagina';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Complete lijst';
$app_strings['LBL_LISTVIEW_NONE'] = 'geen';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Verzoeken gebeurtenissen';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Verzoeklijst bijwerken';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '========== Reageer boven deze lijn ==========';

//aop
$app_list_strings['case_state_default_key'] = 'Open';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Open',
        'Closed' => 'Gesloten',
    );
$app_list_strings['case_status_default_key'] = 'Open nieuw';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'Nieuw',
        'Open_Assigned' => 'Toegewezen',
        'Closed_Closed' => 'Gesloten',
        'Open_Pending Input' => 'Wacht op invoer',
        'Closed_Rejected' => 'Afgewezen',
        'Closed_Duplicate' => 'Duplicaat',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Enige gebruiker',
        'Account' => 'Account gebruiker',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'Standaardinstelling',
    'singleUser' => 'Enige Gebruiker',
    'roundRobin' => 'Round-Robin',
    'leastBusy' => 'Minst bezet',
    'random' => 'Willekeurig',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Rapporten';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Rapport condities';
$app_list_strings['moduleList']['AOR_Charts'] = 'Rapportage grafieken';
$app_list_strings['moduleList']['AOR_Fields'] = 'Rapport velden';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Geplande rapporten';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Gelijk aan';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Niet gelijk aan';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Groter dan';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Minder dan';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Groter dan of gelijk aan';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Kleiner dan of gelijk aan';
$app_list_strings['aor_operator_list']['Contains'] = 'Bevat';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Begint met';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Eindigt met';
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
$app_list_strings['aor_format_options']['Ymd'] = 'Jmd';
$app_list_strings['aor_format_options']['Y-m'] = 'Y-m';
$app_list_strings['aor_format_options']['Y'] = 'Y';
$app_list_strings['aor_condition_operator_list']['And'] = 'EN';
$app_list_strings['aor_condition_operator_list']['OR'] = 'OF';
$app_list_strings['aor_condition_type_list']['Value'] = 'Waarde';
$app_list_strings['aor_condition_type_list']['Field'] = 'Veld';
$app_list_strings['aor_condition_type_list']['Date'] = 'Datum';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Een van ';
$app_list_strings['aor_condition_type_list']['Period'] = 'Periode';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Huidige gebruiker';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Minuten';
$app_list_strings['aor_date_type_list']['hour'] = 'Uren';
$app_list_strings['aor_date_type_list']['day'] = 'Dagen';
$app_list_strings['aor_date_type_list']['week'] = 'Weken';
$app_list_strings['aor_date_type_list']['month'] = 'Maanden';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Kantoor uren';
$app_list_strings['aor_date_options']['now'] = 'Nu';
$app_list_strings['aor_date_options']['field'] = 'Dit veld';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Oplopend';
$app_list_strings['aor_sort_operator']['DESC'] = 'Aflopend';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Tellen';
$app_list_strings['aor_function_list']['MIN'] = 'Minimum';
$app_list_strings['aor_function_list']['MAX'] = 'Maximum';
$app_list_strings['aor_function_list']['SUM'] = 'Som';
$app_list_strings['aor_function_list']['AVG'] = 'Gemiddelde';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Aantal';
$app_list_strings['aor_total_options']['SUM'] = 'Som';
$app_list_strings['aor_total_options']['AVG'] = 'Gemiddelde';
$app_list_strings['aor_chart_types']['bar'] = 'Staaf diagram';
$app_list_strings['aor_chart_types']['line'] = 'Lijn diagram';
$app_list_strings['aor_chart_types']['pie'] = 'Taart diagram';
$app_list_strings['aor_chart_types']['radar'] = 'Radar diagram';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Gestapelde balk';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Gegroepeerde balk';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Maandelijks';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Wekelijks';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Dagelijks';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Actief';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Inactief';
$app_list_strings['aor_email_type_list']['Email Address'] = 'E-mail';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Gebruiker';
$app_list_strings['aor_email_type_list']['Users'] = 'Gebruikers';
$app_list_strings['aor_assign_options']['all'] = 'Alle gebruikers';
$app_list_strings['aor_assign_options']['role'] = 'Alle gebruikers in rol';
$app_list_strings['aor_assign_options']['security_group'] = 'Alle gebruikers in SecurityGroup';
$app_list_strings['date_time_period_list']['today'] = 'Vandaag';
$app_list_strings['date_time_period_list']['yesterday'] = 'Gisteren';
$app_list_strings['date_time_period_list']['this_week'] = 'Deze week';
$app_list_strings['date_time_period_list']['last_week'] = 'Vorige week';
$app_list_strings['date_time_period_list']['last_month'] = 'Vorige Maand';
$app_list_strings['date_time_period_list']['this_month'] = 'Deze maand';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Aankomend kwartaal';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Afgelopen kwartaal';
$app_list_strings['date_time_period_list']['this_year'] = 'Dit jaar';
$app_list_strings['date_time_period_list']['last_year'] = 'Afgelopen jaar';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = '-';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'aan';
$app_strings['LBL_CRON_AT'] = 'op';
$app_strings['LBL_CRON_RAW'] = 'Geavanceerd';
$app_strings['LBL_CRON_MIN'] = 'Min';
$app_strings['LBL_CRON_HOUR'] = 'Uur';
$app_strings['LBL_CRON_DAY'] = 'Dag';
$app_strings['LBL_CRON_MONTH'] = 'Maand';
$app_strings['LBL_CRON_DOW'] = 'DOW';
$app_strings['LBL_CRON_DAILY'] = 'Dagelijks';
$app_strings['LBL_CRON_WEEKLY'] = 'Wekelijks';
$app_strings['LBL_CRON_MONTHLY'] = 'Maandelijks';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Contracten';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Facturen';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF - sjablonen';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Productcategorieën';
$app_list_strings['moduleList']['AOS_Products'] = 'Producten';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Lijn items';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Post groepen';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Offertes';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Analist';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Concurrent';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Klant';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Integrator';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Investeerder';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Partner';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Pers';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Prospect';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'Wederverkoper';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'Overige';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Concept';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Onderhandelingen';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Uitgeleverd';
$app_list_strings['quote_stage_dom']['On Hold'] = 'In de wacht';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Bevestigd';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Gesloten geaccepteerde';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Gesloten verloren';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Gesloten niet meer actief';
$app_list_strings['quote_term_dom']['Net 15'] = '15 dagen';
$app_list_strings['quote_term_dom']['Net 30'] = '30 dagen';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Goedgekeurd';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Niet goedgekeurd';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7,5%';
$app_list_strings['vat_list']['17.5'] = '17,5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = '%';
$app_list_strings['discount_list']['Amount'] = 'Aantal';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Analist';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Concurrent';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Klant';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Integrator';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Investeerder';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Partner';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Pers';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Prospect';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'Wederverkoper';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'Overige';
$app_list_strings['invoice_status_dom']['Paid'] = 'Betaald';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Onbetaald';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Geannuleerd';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Niet Gefactureerd';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Gefactureerd';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'JJJJ';
$app_list_strings['product_category_dom']['Laptops'] = 'Laptops';
$app_list_strings['product_category_dom']['Desktops'] = 'Desktops';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Goed';
$app_list_strings['product_type_dom']['Service'] = 'Dienst';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Offertes';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Facturen';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Contracten';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Offertes';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Facturen';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Contracten';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Organisaties';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Contactpersonen';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Leads';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Niet gestart';
$app_list_strings['contract_status_list']['In Progress'] = 'In behandeling';
$app_list_strings['contract_status_list']['Signed'] = 'Ondertekend';
$app_list_strings['contract_type_list']['Type'] = 'Type';
$app_strings['LBL_PRINT_AS_PDF'] = 'Printen als PDF';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Selecteer een Sjabloon a.u.b.';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Kan PDF-documenten niet genereren. Zie logs voor meer info.';
$app_strings['LBL_NO_TEMPLATE'] = 'ERROR\nGeen templates gevonden.\nGa a.u.b. naar de PDF templates module en maak er een aan';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Workflow';
$app_list_strings['moduleList']['AOW_Conditions'] = 'WorkFlow condities';
$app_list_strings['moduleList']['AOW_Processed'] = 'Proces audit';
$app_list_strings['moduleList']['AOW_Actions'] = 'WorkFlow Acties';
$app_list_strings['aow_status_list']['Active'] = 'Actief';
$app_list_strings['aow_status_list']['Inactive'] = 'Inactief';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Gelijk aan';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'Niet gelijk aan';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Groter dan';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Kleiner dan';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Groter dan of gelijk aan';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Kleiner dan of gelijk aan';
$app_list_strings['aow_operator_list']['Contains'] = 'Bevat';
$app_list_strings['aow_operator_list']['Starts_With'] = 'Begint met';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Eindigt op';
$app_list_strings['aow_operator_list']['is_null'] = 'Is null';
$app_list_strings['aow_process_status_list']['Complete'] = 'Voltooid';
$app_list_strings['aow_process_status_list']['Running'] = 'Lopend';
$app_list_strings['aow_process_status_list']['Pending'] = 'In afwachting';
$app_list_strings['aow_process_status_list']['Failed'] = 'Mislukt';
$app_list_strings['aow_condition_operator_list']['And'] = 'EN';
$app_list_strings['aow_condition_operator_list']['OR'] = 'OF';
$app_list_strings['aow_condition_type_list']['Value'] = 'Waarde';
$app_list_strings['aow_condition_type_list']['Field'] = 'Veld';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Elke wijziging';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'In autorisatiegroep';
$app_list_strings['aow_condition_type_list']['Date'] = 'Datum';
$app_list_strings['aow_condition_type_list']['Multi'] = 'Een van';
$app_list_strings['aow_action_type_list']['Value'] = 'Waarde';
$app_list_strings['aow_action_type_list']['Field'] = 'Veld';
$app_list_strings['aow_action_type_list']['Date'] = 'Datum';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Round-robin';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Minst druk';
$app_list_strings['aow_action_type_list']['Random'] = 'Willekeurig';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Waarde';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Veld';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Minuten';
$app_list_strings['aow_date_type_list']['hour'] = 'Uren';
$app_list_strings['aow_date_type_list']['day'] = 'Dagen';
$app_list_strings['aow_date_type_list']['week'] = 'Weken';
$app_list_strings['aow_date_type_list']['month'] = 'Maanden';
$app_list_strings['aow_date_type_list']['year'] = 'Jaren';
$app_list_strings['aow_date_type_list']['business_hours'] = 'Kantooruren';
$app_list_strings['aow_date_options']['now'] = 'Nu';
$app_list_strings['aow_date_options']['today'] = 'Vandaag';
$app_list_strings['aow_date_options']['field'] = 'Dit veld';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'ALLE gebruikers';
$app_list_strings['aow_assign_options']['role'] = 'ALLE gebruikers in rol';
$app_list_strings['aow_assign_options']['security_group'] = 'ALLE gebruikers in de beveiligingsgroep';
$app_list_strings['aow_email_type_list']['Email Address'] = 'E-mail';
$app_list_strings['aow_email_type_list']['Record Email'] = 'Registreer E-mail';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Gerelateerd veld';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Gebruiker';
$app_list_strings['aow_email_type_list']['Users'] = 'Gebruikers';
$app_list_strings['aow_email_to_list']['to'] = 'Aan';
$app_list_strings['aow_email_to_list']['cc'] = 'Cc';
$app_list_strings['aow_email_to_list']['bcc'] = 'Bcc';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Alle records';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Nieuwe Records';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Gewijzigde Records';
$app_list_strings['aow_run_when_list']['Always'] = 'Altijd';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Allen bij opslaan';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Alleen in de planner';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Project-sjablonen';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Project taak sjablonen';
$app_list_strings['relationship_type_list']['FS'] = 'Van einde tot start';
$app_list_strings['relationship_type_list']['SS'] = 'Start tot start';
$app_list_strings['duration_unit_dom']['Days'] = 'Dagen';
$app_list_strings['duration_unit_dom']['Hours'] = 'Uren';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Toon Gantt-diagram';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Bekijk gegevens';
$app_strings['LBL_CREATE_PROJECT'] = 'Nieuw project';

//gmaps
$app_strings['LBL_MAP'] = 'Kaart';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Lengtegraad';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Breedtegraad';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Geocode Status';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Adres';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Kaarten';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Kaarten - markeringen';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Kaarten - gebieden';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Kaarten - adres Cache';

$app_list_strings['moduleList']['jjwp_Partners'] = 'JJWP Partners';

$app_list_strings['map_unit_type_list']['mi'] = 'Mijlen';
$app_list_strings['map_unit_type_list']['km'] = 'Kilometer';

$app_list_strings['map_module_type_list']['Accounts'] = 'Organisaties';
$app_list_strings['map_module_type_list']['Contacts'] = 'Contactpersonen';
$app_list_strings['map_module_type_list']['Cases'] = 'Verzoeken';
$app_list_strings['map_module_type_list']['Leads'] = 'Leads';
$app_list_strings['map_module_type_list']['Meetings'] = 'Afspraken';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Kansen';
$app_list_strings['map_module_type_list']['Project'] = 'Projecten';
$app_list_strings['map_module_type_list']['Prospects'] = 'Doelen';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Organisatie';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Contactpersonen';
$app_list_strings['map_relate_type_list']['Cases'] = 'Verzoek';
$app_list_strings['map_relate_type_list']['Leads'] = 'Lead';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Afspraak';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Kans';
$app_list_strings['map_relate_type_list']['Project'] = 'Project';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Doel';

$app_list_strings['marker_image_list']['accident'] = 'Ongeluk';
$app_list_strings['marker_image_list']['administration'] = 'Administratie';
$app_list_strings['marker_image_list']['agriculture'] = 'Landbouw';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Vliegtuig klein';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Vliegtuig toerisme';
$app_list_strings['marker_image_list']['airport'] = 'Vliegveld';
$app_list_strings['marker_image_list']['amphitheater'] = 'Amfitheater';
$app_list_strings['marker_image_list']['apartment'] = 'Appartement';
$app_list_strings['marker_image_list']['aquarium'] = 'Aquarium';
$app_list_strings['marker_image_list']['arch'] = 'Boog';
$app_list_strings['marker_image_list']['atm'] = 'Pinnen';
$app_list_strings['marker_image_list']['audio'] = 'Geluid';
$app_list_strings['marker_image_list']['bank'] = 'Bank';
$app_list_strings['marker_image_list']['bank_euro'] = 'Bank Euro';
$app_list_strings['marker_image_list']['bank_pound'] = 'Bank Pond';
$app_list_strings['marker_image_list']['bar'] = 'Balk';
$app_list_strings['marker_image_list']['beach'] = 'Strand';
$app_list_strings['marker_image_list']['beautiful'] = 'Mooi';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Fietsen parkeerplaats';
$app_list_strings['marker_image_list']['big_city'] = 'Grote Stad';
$app_list_strings['marker_image_list']['bridge'] = 'Brug';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Brug Modern';
$app_list_strings['marker_image_list']['bus'] = 'Bus';
$app_list_strings['marker_image_list']['cable_car'] = 'Kabelbaan';
$app_list_strings['marker_image_list']['car'] = 'Auto';
$app_list_strings['marker_image_list']['car_rental'] = 'Auto verhuur';
$app_list_strings['marker_image_list']['carrepair'] = 'Garage';
$app_list_strings['marker_image_list']['castle'] = 'Kasteel';
$app_list_strings['marker_image_list']['cathedral'] = 'Kathedraal';
$app_list_strings['marker_image_list']['chapel'] = 'Kapel';
$app_list_strings['marker_image_list']['church'] = 'Kerk';
$app_list_strings['marker_image_list']['city_square'] = 'Stadsplein';
$app_list_strings['marker_image_list']['cluster'] = 'Cluster';
$app_list_strings['marker_image_list']['cluster_2'] = 'Cluster 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Cluster 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Cluster 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Cluster 5';
$app_list_strings['marker_image_list']['coffee'] = 'Koffie';
$app_list_strings['marker_image_list']['community_centre'] = 'Buurthuis';
$app_list_strings['marker_image_list']['company'] = 'Bedrijf';
$app_list_strings['marker_image_list']['conference'] = 'Conferentie';
$app_list_strings['marker_image_list']['construction'] = 'Constructie';
$app_list_strings['marker_image_list']['convenience'] = 'Gemak';
$app_list_strings['marker_image_list']['court'] = 'Rechtbank';
$app_list_strings['marker_image_list']['cruise'] = 'Cruise';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Geldwissel';
$app_list_strings['marker_image_list']['customs'] = 'Douane';
$app_list_strings['marker_image_list']['cycling'] = 'Fiets';
$app_list_strings['marker_image_list']['dam'] = 'Dam';
$app_list_strings['marker_image_list']['dentist'] = 'Tandarts';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Warenhuis';
$app_list_strings['marker_image_list']['disability'] = 'Invaliden';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Invaliden parkeerplaats';
$app_list_strings['marker_image_list']['doctor'] = 'Dokter';
$app_list_strings['marker_image_list']['dog_leash'] = 'Hondenlijn';
$app_list_strings['marker_image_list']['down'] = 'Beneden';
$app_list_strings['marker_image_list']['down_left'] = 'Links beneden';
$app_list_strings['marker_image_list']['down_right'] = 'Rechts beneden';
$app_list_strings['marker_image_list']['down_then_left'] = 'Beneden dan links';
$app_list_strings['marker_image_list']['down_then_right'] = 'Beneden dan rechts';
$app_list_strings['marker_image_list']['drugs'] = 'Medicijnen';
$app_list_strings['marker_image_list']['elevator'] = 'Lift';
$app_list_strings['marker_image_list']['embassy'] = 'Ambassade';
$app_list_strings['marker_image_list']['expert'] = 'Deskundige';
$app_list_strings['marker_image_list']['factory'] = 'Fabriek';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Vallende stenen';
$app_list_strings['marker_image_list']['fast_food'] = 'Fastfood';
$app_list_strings['marker_image_list']['festival'] = 'Festival';
$app_list_strings['marker_image_list']['fjord'] = 'Fjord';
$app_list_strings['marker_image_list']['forest'] = 'Bos';
$app_list_strings['marker_image_list']['fountain'] = 'Fontijn';
$app_list_strings['marker_image_list']['friday'] = 'Vrijdag';
$app_list_strings['marker_image_list']['garden'] = 'Tuin';
$app_list_strings['marker_image_list']['gas_station'] = 'Benzine Station';
$app_list_strings['marker_image_list']['geyser'] = 'Geiser';
$app_list_strings['marker_image_list']['gifts'] = 'Cadeaus';
$app_list_strings['marker_image_list']['gourmet'] = 'Gastronomische';
$app_list_strings['marker_image_list']['grocery'] = 'Kruidenierswinkel';
$app_list_strings['marker_image_list']['hairsalon'] = 'Kapper';
$app_list_strings['marker_image_list']['helicopter'] = 'Helikopter';
$app_list_strings['marker_image_list']['highway'] = 'Snelweg';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Historische wijk';
$app_list_strings['marker_image_list']['home'] = 'Start';
$app_list_strings['marker_image_list']['hospital'] = 'Ziekenhuis';
$app_list_strings['marker_image_list']['hostel'] = 'Hostel';
$app_list_strings['marker_image_list']['hotel'] = 'Hotel';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Hotel 1 Ster';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Hotel 2 Sterren';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Hotel 3 Sterren';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Hotel 4 Sterren';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Hotel 5 Sterren';
$app_list_strings['marker_image_list']['info'] = 'Informatie';
$app_list_strings['marker_image_list']['justice'] = 'Gerechtigheid';
$app_list_strings['marker_image_list']['lake'] = 'Meer';
$app_list_strings['marker_image_list']['laundromat'] = 'Wasserij';
$app_list_strings['marker_image_list']['left'] = 'Links';
$app_list_strings['marker_image_list']['left_then_down'] = 'Links dan naar beneden';
$app_list_strings['marker_image_list']['left_then_up'] = 'Links dan naar boven';
$app_list_strings['marker_image_list']['library'] = 'Bibliotheek';
$app_list_strings['marker_image_list']['lighthouse'] = 'Vuurtoren';
$app_list_strings['marker_image_list']['liquor'] = 'Slijterij';
$app_list_strings['marker_image_list']['lock'] = 'Sluis';
$app_list_strings['marker_image_list']['main_road'] = 'Hoofdweg';
$app_list_strings['marker_image_list']['massage'] = 'Bericht';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Mobiele telefoonmast';
$app_list_strings['marker_image_list']['modern_tower'] = 'Moderne toren';
$app_list_strings['marker_image_list']['monastery'] = 'Klooster';
$app_list_strings['marker_image_list']['monday'] = 'Maandag';
$app_list_strings['marker_image_list']['monument'] = 'Monument';
$app_list_strings['marker_image_list']['mosque'] = 'Moskee';
$app_list_strings['marker_image_list']['motorcycle'] = 'Motorfiets';
$app_list_strings['marker_image_list']['museum'] = 'Museum';
$app_list_strings['marker_image_list']['music_live'] = 'Muziek Live';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Hefboom van de oliepomp';
$app_list_strings['marker_image_list']['pagoda'] = 'Pagode';
$app_list_strings['marker_image_list']['palace'] = 'Paleis';
$app_list_strings['marker_image_list']['panoramic'] = 'Panorama';
$app_list_strings['marker_image_list']['park'] = 'Park';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Carpool';
$app_list_strings['marker_image_list']['parking'] = 'Parkeerplaats';
$app_list_strings['marker_image_list']['photo'] = 'Foto';
$app_list_strings['marker_image_list']['picnic'] = 'Picknick';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Plaatsen niet bezocht';
$app_list_strings['marker_image_list']['places_visited'] = 'Plaatsen bezocht';
$app_list_strings['marker_image_list']['playground'] = 'Speelplaats';
$app_list_strings['marker_image_list']['police'] = 'Politie';
$app_list_strings['marker_image_list']['port'] = 'Poort';
$app_list_strings['marker_image_list']['postal'] = 'Post';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Hoogspanningsmast';
$app_list_strings['marker_image_list']['power_plant'] = 'Elektriciteitscentrale';
$app_list_strings['marker_image_list']['power_substation'] = 'Elektriciteit verdeelstation';
$app_list_strings['marker_image_list']['public_art'] = 'Publieke kunst';
$app_list_strings['marker_image_list']['rain'] = 'Regen';
$app_list_strings['marker_image_list']['real_estate'] = 'Makelaar';
$app_list_strings['marker_image_list']['regroup'] = 'Hergroeperen';
$app_list_strings['marker_image_list']['resort'] = 'Her sorteren';
$app_list_strings['marker_image_list']['restaurant'] = 'Restaurant';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Restaurant Afrikaans';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Restaurant, Barbecue';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Restaurant Buffet';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Restaurant Chinees';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Restaurant Vis';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Restaurant Vis/Friet';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Gourmet Restaurant';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Restaurant Grieks';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Restaurant Indiaas';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Restaurant Italiaans';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Restaurant Japans';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Restaurant Kebab';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Restaurant Koreaans';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Restaurant Mediterraans';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Restaurant Mexicaans';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Restaurant Romantisch';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Restaurant Thais';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Restaurant Turks';
$app_list_strings['marker_image_list']['right'] = 'Rechts';
$app_list_strings['marker_image_list']['right_then_down'] = 'Rechts dan naar beneden';
$app_list_strings['marker_image_list']['right_then_up'] = 'Rechts dan naar boven';
$app_list_strings['marker_image_list']['saturday'] = 'Zaterdag';
$app_list_strings['marker_image_list']['school'] = 'School';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Winkelcentrum';
$app_list_strings['marker_image_list']['shore'] = 'Kust';
$app_list_strings['marker_image_list']['sight'] = 'Zicht';
$app_list_strings['marker_image_list']['small_city'] = 'Kleine stad';
$app_list_strings['marker_image_list']['snow'] = 'Sneeuw';
$app_list_strings['marker_image_list']['spaceport'] = 'Ruimtehaven';
$app_list_strings['marker_image_list']['speed_100'] = 'Snelheid 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Snelheid 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Snelheid 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Snelheid 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Snelheid 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Snelheid 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Snelheid 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Snelheid 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Snelheid 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Snelheid 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Snelheid 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Snelheid 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Verkeersdrempel';
$app_list_strings['marker_image_list']['stadium'] = 'Stadion';
$app_list_strings['marker_image_list']['statue'] = 'Standbeeld';
$app_list_strings['marker_image_list']['steam_train'] = 'Stoomtrein';
$app_list_strings['marker_image_list']['stop'] = 'Stop';
$app_list_strings['marker_image_list']['stoplight'] = 'Stoplicht';
$app_list_strings['marker_image_list']['subway'] = 'Metro';
$app_list_strings['marker_image_list']['sun'] = 'Zon';
$app_list_strings['marker_image_list']['sunday'] = 'Zondag';
$app_list_strings['marker_image_list']['supermarket'] = 'Supermarkt';
$app_list_strings['marker_image_list']['synagogue'] = 'Synagoge';
$app_list_strings['marker_image_list']['tapas'] = 'Tapas';
$app_list_strings['marker_image_list']['taxi'] = 'Taxi';
$app_list_strings['marker_image_list']['taxiway'] = 'Taxibaan';
$app_list_strings['marker_image_list']['teahouse'] = 'Theehuis';
$app_list_strings['marker_image_list']['telephone'] = 'Telefoon';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Tempel Hindoe';
$app_list_strings['marker_image_list']['terrace'] = 'Terras';
$app_list_strings['marker_image_list']['text'] = 'Tekst';
$app_list_strings['marker_image_list']['theater'] = 'Theater';
$app_list_strings['marker_image_list']['theme_park'] = 'Thema Park';
$app_list_strings['marker_image_list']['thursday'] = 'Donderdag';
$app_list_strings['marker_image_list']['toilets'] = 'Toiletten';
$app_list_strings['marker_image_list']['toll_station'] = 'Tol station';
$app_list_strings['marker_image_list']['tower'] = 'Toren';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Verkeerscamera';
$app_list_strings['marker_image_list']['train'] = 'Trein';
$app_list_strings['marker_image_list']['tram'] = 'Tram';
$app_list_strings['marker_image_list']['truck'] = 'Vrachtwagen';
$app_list_strings['marker_image_list']['tuesday'] = 'Dinsdag';
$app_list_strings['marker_image_list']['tunnel'] = 'Tunnel';
$app_list_strings['marker_image_list']['turn_left'] = 'Linksaf';
$app_list_strings['marker_image_list']['turn_right'] = 'Rechtsaf';
$app_list_strings['marker_image_list']['university'] = 'Universiteit';
$app_list_strings['marker_image_list']['up'] = 'Boven';
$app_list_strings['marker_image_list']['up_left'] = 'Naar boven links';
$app_list_strings['marker_image_list']['up_right'] = 'Naar boven rechts';
$app_list_strings['marker_image_list']['up_then_left'] = 'Naar boven dan naar links';
$app_list_strings['marker_image_list']['up_then_right'] = 'Naar boven dan naar rechts';
$app_list_strings['marker_image_list']['vespa'] = 'Vespa';
$app_list_strings['marker_image_list']['video'] = 'Video';
$app_list_strings['marker_image_list']['villa'] = 'Villa';
$app_list_strings['marker_image_list']['water'] = 'Water';
$app_list_strings['marker_image_list']['waterfall'] = 'Waterval';
$app_list_strings['marker_image_list']['watermill'] = 'Watermolen';
$app_list_strings['marker_image_list']['waterpark'] = 'Waterpark';
$app_list_strings['marker_image_list']['watertower'] = 'Watertoren';
$app_list_strings['marker_image_list']['wednesday'] = 'Woensdag';
$app_list_strings['marker_image_list']['wifi'] = 'WiFi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Windturbine';
$app_list_strings['marker_image_list']['windmill'] = 'Windmolen';
$app_list_strings['marker_image_list']['winery'] = 'Wijnmakerij';
$app_list_strings['marker_image_list']['work_office'] = 'Kantoor';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Werelderfgoed';
$app_list_strings['marker_image_list']['zoo'] = 'Dierentuin';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Buiten kantoor';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'In een Afspraak';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Opnieuw plannen';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Voer informatie in voor het verzetten';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Datum:';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Reden:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Selecteer een geldige datum';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Selecteer reden';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Afspraak verzetten';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Bel pogingen geschiedenis';
$app_strings['LBL_RESCHEDULE_COUNT'] = '\'Bel pogingen';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Security Suite Management';
$app_strings['LBL_SECURITYGROUP'] = 'Veiligheidsgroep';
$app_strings['LBL_ROLE'] = 'Rol';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Uitgaande e-mailaccounts';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'Externe OAuth verbinding';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'Externe OAuth Provider';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migraties';
$app_list_strings['moduleList']['Processes'] = 'Processen';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Taak Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processen';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Social Feed detail';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Filter';

$app_strings['LBL_COLLECTION_TYPE'] = 'Type';

$app_strings['LBL_ADD_TAB'] = 'Tabblad aanmaken ';
$app_strings['LBL_EDIT_TAB'] = 'Wijzig tabs';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SuiteCRM Dashboard';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Geef Dashboard naam';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Aantal Kolommen';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Weet u zeker dat u wilt verwijderen de';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'Dashboard?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Aanmaken Dashboard pagina';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Verwijder huidige Dashboard pagina';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Hernoem Dashboard pagina';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ACTIES';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Taken',
    'Meetings' => 'Afspraken',
    'Calls' => 'Telefoongesprekken',
    'Notes' => 'Notities',
    'Emails' => 'E-mails'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Sjabloon deel Editor';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "U wilt een gewijzigd veld sluiten zonder op te slaan. Klik ok indien u deze wijzigingen niet wenst op te slaan of annuleren indien u verder wilt met bewerken";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "Er was een fout bij het laden van het veld. Uw sessie kan zijn verlopen. Log opnieuw in om dit te bevestigen";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Kantooruren';
$app_list_strings['business_hours_list']['0'] = '0:00  uur';
$app_list_strings['business_hours_list']['1'] = '01:00 uur';
$app_list_strings['business_hours_list']['2'] = '02:00 uur';
$app_list_strings['business_hours_list']['3'] = '03:00 uur';
$app_list_strings['business_hours_list']['4'] = '04:00 uur';
$app_list_strings['business_hours_list']['5'] = '05:00 uur';
$app_list_strings['business_hours_list']['6'] = '06:00 uur';
$app_list_strings['business_hours_list']['7'] = '07:00 uur';
$app_list_strings['business_hours_list']['8'] = '08:00 uur';
$app_list_strings['business_hours_list']['9'] = '09:00 uur';
$app_list_strings['business_hours_list']['10'] = '10:00 uur';
$app_list_strings['business_hours_list']['11'] = '11:00 uur';
$app_list_strings['business_hours_list']['12'] = '12:00 uur';
$app_list_strings['business_hours_list']['13'] = '13:00 uur';
$app_list_strings['business_hours_list']['14'] = '14:00 uur';
$app_list_strings['business_hours_list']['15'] = '15:00 uur';
$app_list_strings['business_hours_list']['16'] = '16:00 uur';
$app_list_strings['business_hours_list']['17'] = '17:00 uur';
$app_list_strings['business_hours_list']['18'] = '18:00 uur';
$app_list_strings['business_hours_list']['19'] = '19:00 uur';
$app_list_strings['business_hours_list']['20'] = '20:00 uur';
$app_list_strings['business_hours_list']['21'] = '21:00 uur';
$app_list_strings['business_hours_list']['22'] = '22:00 uur';
$app_list_strings['business_hours_list']['23'] = '23:00 uur';
$app_list_strings['day_list']['Monday'] = 'Maandag';
$app_list_strings['day_list']['Tuesday'] = 'Dinsdag';
$app_list_strings['day_list']['Wednesday'] = 'Woensdag';
$app_list_strings['day_list']['Thursday'] = 'Donderdag';
$app_list_strings['day_list']['Friday'] = 'Vrijdag';
$app_list_strings['day_list']['Saturday'] = 'Zaterdag';
$app_list_strings['day_list']['Sunday'] = 'Zondag';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Brief';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Juridisch';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Portret';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Landschap';


$app_list_strings['moduleList']['SurveyResponses'] = 'Enquête antwoorden';
$app_list_strings['moduleList']['Surveys'] = 'Enquêtes';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Enquête vraag antwoorden';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Enquête vragen';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Enquête vraag opties';
$app_list_strings['survey_status_list']['Draft'] = 'Concept';
$app_list_strings['survey_status_list']['Public'] = 'Openbaar';
$app_list_strings['survey_status_list']['Closed'] = 'Gesloten';
$app_list_strings['surveys_question_type']['Text'] = 'Tekst';
$app_list_strings['surveys_question_type']['Textbox'] = 'TekstBox';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Selecteer box';
$app_list_strings['surveys_question_type']['Radio'] = 'Keuzerondje';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Dropdown';
$app_list_strings['surveys_question_type']['Multiselect'] = 'MultiSelect';
$app_list_strings['surveys_question_type']['Matrix'] = 'Matrix';
$app_list_strings['surveys_question_type']['DateTime'] = 'DateTime';
$app_list_strings['surveys_question_type']['Date'] = 'Datum';
$app_list_strings['surveys_question_type']['Scale'] = 'Schaal';
$app_list_strings['surveys_question_type']['Rating'] = 'Beoordeling';
$app_list_strings['surveys_matrix_options'][0] = 'Tevreden';
$app_list_strings['surveys_matrix_options'][1] = 'Tevreden noch ontevreden';
$app_list_strings['surveys_matrix_options'][2] = 'Ontevreden';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Nog in afwachting van bevestigde opt-in, opt-in bevestiging niet verzonden';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Verzenden van bevestigs Opt-In E-mail is mislukt';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'In afwachting van bevestigen opt-in, opt-in bevestiging verzonden';
$app_strings['LBL_OPT_IN'] = 'Opted-in';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Bevestigde Opt-In';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Opted out';
$app_strings['LBL_OPT_IN_INVALID'] = 'Ongeldig';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Uitgeschakeld',
    'opt-in' => 'Opt-in',
    'confirmed-opt-in' => 'Bevestigde Opt-In'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Niet aanmelden',
    'opt-in' => 'Opt-in',
    'confirmed-opt-in' => 'Bevestigde Opt-In'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'De bevestigings opt-in e-mail is toegevoegd aan de wachtrij van de e-mail voor %s email adres(sen). ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Niet in staat om e-mail te verzenden naar %s email adres(sen), omdat ze niet zijn aangemeld. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s e-mailadres beschikken niet over een geldig id. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Twee Factor verificatie is mislukt';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'Twee factor verificatie code verzonden.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Two-Factor verificatie code kon niet worden verzonden.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Dank u voor het indienen van uw interesse.';

$app_strings['ERR_IP_CHANGE'] = 'De sessie is beëindigd als gevolg van een wijziging in uw IP-adres.';
$app_strings['ERR_RETURN'] = 'Terug naar beginpagina';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Wachtwoord toekennen',
    'client_credentials' => 'Klant gegevens',
    'implicit' => 'Impliciete',
    'authorization_code' => 'Autorisatie code'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => 'minuten',
    'hour' => ' uren',
    'day' => 'dagen',
    'week' => 'weken',
    'month' => 'maanden',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Zoek (nieuw)',
    'UnifiedSearch' => 'Algeheel zoeken (verouderd)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Persoonlijk',
    'shared' => 'Gedeeld',
    'group' => 'Groep',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Nooit getest',
    'success' => 'Verbonden',
    'failed' => 'Mislukt',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'In behandeling',
    'success' => 'Geslaagd',
    'warning' => 'Waarschuwing',
    'error' => 'Foutmelding',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'Alle vergaderingen gesynchroniseerd.',
    'up_to_date' => 'Geen nieuwe vergaderingen om te synchroniseren.',
    'meetings_failed' => 'Sommige vergaderingen konden niet worden gesynchroniseerd. Controleer logs.',
    'sync_partial' => 'Sommige vergaderingen gesynchroniseerd. Meer in behandeling vanwege beperkingen.',
    'sync_failed' => 'Geen vergaderingen gesynchroniseerd. Controleer logs.',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'JSON API fout';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'JSON API fout opgetreden.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'API versie: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Zorg ervoor dat u de verplichte velden invult';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'JSON API verwacht body van de aanvraag als JSON';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Niet in staat om de Json Api Payload Request te valideren';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Niet in staat om de Json Api Payload Response te valideren';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'JSON API kan resource niet vinden';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'JSON API verwacht dat de "Accept" header "application/vnd.api+json" is';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'JSON API verwacht dat de "Content-Type" header "application/vnd.api+json" is';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'Bureaublad notificaties zijn nu ingeschakeld voor deze webbrowser.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'Bureaublad notificaties zijn uitgeschakeld voor deze webbrowser. Wijzig je browser voorkeuren om ze weer in te schakelen.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'Deze browser ondersteunt geen bureaublad notificaties.';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'Er is een fout opgetreden: ';
$app_strings['LBL_CLICK_HERE'] = 'Klik hier';
$app_strings['LBL_TO_CONTINUE'] = ' om verder te gaan.';
$app_strings['LBL_OPT_OUT'] = 'Opt-Out';
$app_strings['LBL_INVALID_EMAIL'] = 'Ongeldig';
$app_strings['LBL_PRIMARY'] = 'Primair';
$app_strings['LBL_EMAIL_ADDRESS'] = 'Email adres';

$app_strings['IMAP_HANDLER_ERROR'] = 'FOUT: {error}; sleutel was: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: test instellingen aangepast tot "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Ongeldige aanvraag, gebruik "{var}" waarde.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Onbekende fout opgetreden, sleutel "{key}" niet opgeslagen.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Test instellingen bestaan niet.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Sleutel niet gevonden.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Fout bij opslaan van de sleutel.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Onbekende fout';
$app_strings['LBL_SEARCH_TITLE']                   = 'Zoeken';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Voer zoekcriteria in';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Zoeken';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Zoeken';
$app_strings['LBL_SEARCH_QUERY']                   = 'Zoekopdracht: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Resultaten per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Zoekmachine: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Aantal resultaten: ';
$app_strings['LBL_SEARCH_PREV'] = 'Vorige';
$app_strings['LBL_SEARCH_NEXT'] = 'Volgende';
$app_strings['LBL_SEARCH_PAGE'] = 'Pagina ';
$app_strings['LBL_SEARCH_OF'] = ' van ';
$app_strings['LBL_INSIGHTS'] = 'Inzichten';
$app_strings['LBL_CHARTS'] = 'Grafieken';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Grafiek niet gevonden';
$app_strings['LBL_NO_DATA'] = 'Geen data';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Fout opgetreden bij het ophalen van metadata';
$app_strings['LBL_TOTAL'] = 'Totaal';
$app_strings['LBL_ACTIONS'] = 'Acties';
$app_strings['LBL_SELECT_SUBPANEL_BANNER'] = 'Selecteer welke subpanelen u wilt bekijken';
$app_strings['LBL_SELECT_ITEM'] = 'Selecteer item';
$app_strings['LBL_ITEMS_SELECTED'] = 'geselecteerde items';
$app_strings['LBL_WIDGET_NOT_FOUND'] = 'Widget niet gevonden';
$app_strings['LBL_BAD_CONFIG'] = 'Onjuiste configuratie';
$app_strings['LBL_CONFIG_BAD_CONTEXT'] = 'Onjuiste configuratie: context niet juist geconfigureerd';
$app_strings['LBL_CONFIG_NO_CONFIG'] = 'Onjuiste configuratie: ontbrekende configuratie';
$app_strings['LBL_CONFIG_NO_STATISTICS_KEY'] = 'Onjuiste configuratie: ontbrekende statistieken sleutel';
$app_strings['LBL_STATISTIC_ERROR'] = 'Fout bij laden statistieken';
$app_strings['LBL_STATISTIC_ERROR_DESC'] = 'Fout bij laden statistieken';
$app_strings['LBL_STATISTIC_ERROR_DESC_TOOLTIP'] = 'Fout bij het laden van statistiek. Neem contact op met uw beheerder';
$app_strings['LBL_AVERAGE_CLOSED_WON_PER_YEAR'] = 'Gemiddelde gewonnen kans per jaar';
$app_strings['LBL_OPPORTUNITIES_TOTAL'] = 'Totale Kans Waarde';
$app_strings['LBL_CASE_TOTAL_DAYS_OPEN'] = 'Totaal aantal open dagen';
$app_strings['LBL_DAYS_OPEN'] = 'Dagen geopend';
$app_strings['LBL_DAYS_IN_SALE_STAGE'] = 'DAG(EN) DAT DEZE OPPORTUNITY IN DEZE VERKOOP FASE IS';
$app_strings['LBL_STAT_DAYS'] = 'Dag(en)';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'Gesloten per jaar';
$app_strings['LBL_WAS_OPEN'] = 'Deze zaak is open voor';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'Deze zaak is open geweest voor';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'Aantal zaken per account';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'Aantal Bezoekverslagen voor deze Relatie';
$app_strings['LBL_NONE_OUTSTANDING'] = 'Geen';
$app_strings['LBL_VALIDATION_ERROR_REQUIRED'] = 'Verplicht veld ontbreekt: {{fields.field.label}}';
$app_strings['LBL_VALIDATION_ERROR_ATTACHMENT'] = 'Bestandbijlage(n) niet geldig.';
$app_strings['LBL_VALIDATION_ERROR_CURRENCY_FORMAT'] = "Ongeldig valuta formaat. Verwacht: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_INT_FORMAT'] = "Ongeldig int formaat. Verwacht: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_FLOAT_FORMAT'] = "Ongeldig float formaat. Verwacht: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATE_FORMAT'] = "Ongeldig datum formaat. Verwacht: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATETIME_FORMAT'] = "Ongeldig datumtijd formaat. Verwacht: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_UNSUBSCRIBE_LINK'] = "Niet-transactionele e-mails moeten een afmeldlink bevatten. Voeg een opt out tracker toe,{{ unsubscribe_link }}' of selecteer het pictogram: ";
$app_strings['LBL_VALIDATION_ERROR_REMOVE_UNSUBSCRIBE_LINK'] = "Transactionele e-mails mogen geen afmeldlink bevatten. Verwijder{{ unsubscribe_link }}'";
$app_strings['LBL_VALIDATION_ERROR_EMAIL_FORMAT'] = "Ongeldig e-mailformaat. Verwacht: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_PHONE_FORMAT'] = "Ongeldig telefoonformaat.";
$app_strings['LBL_VALIDATION_ERROR_MIN'] = "Ongeldige waarde. Waarde moet groter of gelijk zijn aan '{{context.min}}'";
$app_strings['LBL_VALIDATION_ERROR_VERSIONING'] = "Ongeldig formaat. Verwacht: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_MAX'] = "Ongeldige waarde. Waarde moet kleiner of gelijk zijn aan '{{context.max}}'";
$app_strings['LBL_MULTIPLE_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Slechts één geldig e-mailadres moet worden gemarkeerd als primair";
$app_strings['LBL_DUPLICATE_EMAIL_VALIDATION_ERROR'] = "Dubbele e-mailadressen zijn niet toegestaan";
$app_strings['LBL_NO_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Een geldig e-mailadres moet worden gemarkeerd als primair";
$app_strings['LBL_NO_EM_ID'] = 'Kan E-mail Marketing ID niet ophalen';
$app_strings['LBL_VALIDATION_ERRORS'] = 'Er zijn validatiefouten, het niet mogelijk om actie uit te voeren.';
$app_strings['LBL_LOADING_IN_PROGRESS'] = 'De berekening is bezig, wacht even voordat u het opnieuw probeert.';
$app_strings['LBL_SELECT_EMAIL_FOR_TEST'] = 'Selecteer Targets/ Gebruikers of voer een e-mail in';
$app_strings['LBL_TYPE_TO_SEARCH'] = 'Type om te zoeken...';
$app_strings['LBL_SEARCHING'] = 'bezig met zoeken...';
$app_strings['LBL_NOT_FOUND'] = 'Niet gevonden.';
$app_strings['LBL_SEARCH_ERROR'] = 'Zoek fout.';
$app_strings['LBL_FOUND'] = 'Gevonden';
$app_strings['LBL_GET_RECORD_LIST_ERROR'] = 'Fout bij het ophalen van records';
$app_strings['LBL_NUMBER_OF_RECORDS'] = 'Het aantal records';
$app_strings['LBL_FORWARD_SLASH'] = '/';
$app_strings['LBL_CASES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_INVOICES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_CONTRACT_RENEWAL_TOOLTIP'] = 'Datum van de volgende Contract verlenging';
$app_strings['LBL_INVOICES_OVERDUE_TOOLTIP'] = 'Totaal aantal achterstallige facturen';
$app_strings['LBL_ACTIVITIES_NEXT_DATE_TOOLTIP'] = 'Datum van de volgende interactie';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED_TOOLTIP'] = 'Datum van de meest recente Campagne ontvangen';
$app_strings['LBL_OPEN_CASES_COUNT_TOOLTIP'] = 'Totaal aantal open zaken';
$app_strings['LBL_EVENTS_LAST_DATE_TOOLTIP'] = 'Datum van het meest recente evenement';
$app_strings['LBL_HISTORY_LAST_DATE_TOOLTIP'] = 'Datum van de meest recente interactie';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM_TOOLTIP'] = 'Totaal som van kansen';
$app_strings['LBL_QUOTES_EXPIRY_TOOLTIP'] = 'Datum waarop de volgende offerte vervalt';
$app_strings['LBL_DEFAULT_TOTAL_TOOLTIP'] = 'Totaal aantal Records';
$app_strings['LBL_CONTRACT_RENEWAL'] = 'Verlengingsdatum';
$app_strings['LBL_INVOICES_OVERDUE'] = 'Totaal achterstallig';
$app_strings['LBL_ACTIVITIES_NEXT_DATE'] = 'Volgende activiteit datum';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED'] = 'Laatst deelgenomen';
$app_strings['LBL_OPEN_CASES_COUNT'] = 'Open Zaken';
$app_strings['LBL_EVENTS_LAST_DATE'] = 'Laatste evenement bezocht';
$app_strings['LBL_HISTORY_LAST_DATE'] = 'Laatste Touchpoint';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM'] = 'Totale waarde';
$app_strings['LBL_QUOTES_EXPIRY'] = 'Volgende vervaldatum';
$app_strings['LBL_DEFAULT_TOTAL'] = 'Totaal';
$app_strings['AOS_Contracts'] = 'Contracten';
$app_strings['AOS_Quotes'] = 'Offertes';
$app_strings['AOS_Invoices'] = 'Facturen';
$app_strings['LBL_PHOTO'] = 'Foto';
$app_strings['LBL_CASE_UPDATES'] = 'Verzoek bijwerken';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Zaak update verzonden';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Maak aan';
$app_strings['LBL_CLEAR_FILTER'] = 'Filter wissen';
$app_strings['LBL_QUICK_FILTERS'] = 'Quick Filters';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'Filter succesvol opgeslagen';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'Filter ID niet gedefinieerd';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Wilt u doorgaan met deze actie?';
$app_strings['LBL_SHOW_MORE'] = 'Meer tonen';
$app_strings['LBL_SHOW_LESS'] = 'Minder tonen';
$app_strings['LBL_LOAD_MORE'] = 'Meer laden';
$app_strings['LBL_EMPTY'] = '-- Leeg --';
$app_strings['LBL_OPERATOR'] = 'Operator';
$app_strings['LBL_START'] = 'Start';
$app_strings['LBL_END'] = 'Einde';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Verkeerde configuratie';


$app_strings['LBL_ACTION_SUCCESS'] = 'Actie succesvol';

$app_strings['LBL_YES'] = 'Ja';
$app_strings['LBL_NO'] = 'Nee';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Oplopend';
$app_list_strings['sort_order']['desc'] = 'Aflopend';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_LINK_UNLINK'] = 'Koppeling / Ontkoppelen';
$app_strings['LBL_SAVE'] = 'Opslaan';
$app_strings['LBL_UNLINK_RECORD'] = 'Ontkoppel Record';
$app_strings['LBL_DELETE_RECORD'] = 'Record verwijderen';
$app_strings['LBL_EDIT_RECORD'] = 'Bewerken Record';
$app_strings['LBL_UNLINK_RELATIONSHIP_CONFIRM'] = 'Weet u zeker dat u dit record wilt ontkoppelen? Alleen de relatie wordt ontkoppeld. Het record zal niet worden verwijderd.';
$app_strings['LBL_UNLINK_RELATIONSHIP_SUCCESS'] = 'Record met succes ontkoppeld.';
$app_strings['LBL_UNLINK_RELATIONSHIP_FAILED'] = 'Er is een fout opgetreden bij het ontkoppelen van dit record.';
$app_strings['LBL_ALL_RECORDS_UNLINKED'] = 'Alle records zijn met succes ontkoppeld';
$app_strings['LBL_SOME_RECORDS_UNLINKED_FAILED'] = 'Er was een probleem met het ontkoppelen van sommige records. Zie de logs voor meer.';
$app_strings['LBL_LINK_RELATIONSHIP_SUCCESS'] = 'Relationship succesvol gekoppeld.';
$app_strings['LBL_LINK_RELATIONSHIP_FAILED'] = 'Er is een fout opgetreden bij het koppelen van deze Relatie.';
$app_strings['LBL_MODULE_NOT_FOUND'] = 'Module niet gevonden.';
$app_strings['LBL_RECORD_NOT_FOUND'] = 'Kan record niet laden';
$app_strings['LBL_FILE_NOT_FOUND'] = 'Kan bestand niet laden';
$app_strings['LBL_RELATIONSHIP_LOAD_ERROR'] = 'Kan relationship niet laden';
$app_strings['LBL_NOT_LINKED'] = 'Niet mogelijk om te ontkoppelen. Records zijn niet gekoppeld';
$app_strings['LBL_ACCESS_DENIED'] = 'Toegang geweigerd';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_SUCCESS'] = 'Records succesvol aan doellijst toegevoegd.';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_FAILED'] = 'Er is een fout opgetreden bij het toevoegen van records aan de doellijst.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_SUCCESS'] = 'Contactpersonen met succes aan de doellijst toegevoegd.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_FAILED'] = 'Er is een fout opgetreden bij het toevoegen van contacten aan de doellijst.';
$app_strings['LBL_CHANGED_TO_TEXT'] = 'gewijzigd naar';
$app_strings['LBL_RECORD_CHANGED'] = 'Record bijgewerkt';
$app_strings['LBL_CREATE'] = "Maak aan";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'Gebruik geavanceerd zoeken';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'Gebruik standaard zoeken';
$app_strings['LBL_NO_MODULE_SELECTED'] = 'Geen module geselecteerd';
$app_strings['LBL_CLOSE_MENU'] = 'Menu sluiten';
$app_strings['LOGIN_INCORRECT'] = 'Inloggegevens onjuist, probeer het opnieuw.';
$app_strings['LOGIN_TOO_MANY_FAILED'] = 'Te veel mislukte inlogpogingen, probeer het later opnieuw.';

// PDF Engines
$app_strings['LBL_LEGACY_MPDF_ENGINE'] = 'Legacy MPDF generator';
$app_strings['LBL_TCPDF_ENGINE'] = 'TCPDF generator';


$app_strings['ERR_INVALID_FILE_NAME'] = 'Ongeldige bestandsnaam:';
$app_strings['LBL_LOGGER_VALID_FILENAME_CHARACTERS'] = 'Dit kan alleen alfanumerieke tekens zijn, plus \'.\' , \'-\' en \'_\'';
$app_strings['LBL_LOGGER_INVALID_FILENAME'] = 'Ongeldige importbestandsnaam';

$app_strings['LBL_PASSWORD_SET_NEW_VALUE_TO_RESET'] = 'Wachtwoord ingesteld. Voer waarde in om een nieuw wachtwoord in te stellen.';
$app_strings['LBL_VALUE_SET_PLACEHOLDER'] = 'Waarde ingesteld. Voer nieuwe waarde in om de huidige te overschrijven.';

$app_strings['ERR_IMAP_OAUTH_CONNECTION_ERROR'] = 'Niet in staat om verbinding te maken met OAuth login met inkomende e-mail server. Voor verbinding: ';
$app_strings['WARN_OAUTH_TOKEN_SESSION_EXPIRED'] = 'Uw IMAP OAuth sessie is verlopen, gelieve opnieuw in te loggen in de verbinding: ';

$app_strings['ERR_OAUTH_CONNECTION_ERROR'] = 'Niet in staat om verbinding te maken met OAuth inlog. Voor verbinding: ';

$app_strings['LBL_KEY'] = 'Id';
$app_strings['LBL_VALUE'] = 'Waarde';
$app_strings['LBL_OPTIONAL'] = 'Optioneel';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Optioneel. Stel in om een specifieke connectie string te gebruiken';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Uitgaande Account';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Inkomende Account';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'Systeem Account';
$app_strings['LBL_FROM_SYSTEM'] = 'Verzenden vanaf systeem';
$app_strings['LBL_SIGNATURE'] = 'Handtekening';
$app_strings['LBL_NEW_NOTIFICATION'] = "Je hebt {{context.unread}} nieuwe meldingen";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Voltooid';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Voltooid met mislukkingen';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Mislukt';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Vervaldatum: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Gemeld: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Quick Actions';
$app_strings['LBL_RELATIONSHIPS'] = 'Relaties';
$app_strings['LBL_SHOW_CC'] = 'Toon CC';
$app_strings['LBL_SHOW_BCC'] = 'Toon Bcc';
$app_strings['LBL_CC'] = 'Cc';
$app_strings['LBL_BCC'] = 'Bcc';
$app_strings['LNK_NEW_EMAIL'] = 'Nieuwe e-mail';
$app_strings['LBL_INSERT_TEMPLATE'] = 'Insert Template';
$app_strings['LBL_MISSING_RECORD_DATA'] = 'Ontbrekende Record Data';
$app_strings['LBL_MISSING_FIELDS_DATA'] = 'Ontbrekende veld gegevens';
$app_strings['LBL_WRONG_MODULE_PROVIDED'] = 'Verkeerde module opgegeven';
$app_strings['LBL_NO_TEMPLATE_ID_PROVIDED'] = 'Geen template id opgegeven';
$app_strings['LBL_TEMPLATE_NOT_FOUND'] = 'Template niet gevonden';
$app_strings['LBL_EMAIL_MODAL_DYNAMIC_TITLE'] = 'Nieuwe E-mail{{fields.name.valueľprefix:\' - \'}}';
$app_strings['LBL_EMAIL_MODAL_DRAFT_DYNAMIC_TITLE'] = 'Concept{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_CLOSE_EMAIL_MODAL'] = 'Weet u zeker dat u deze e-mail wilt verwijderen? (Wijzigingen zullen verloren gaan)';
$app_strings['LBL_RELATED_TO_DYNAMIC'] = '{{fields.parent_type.value|uppercase}}';
$app_strings['LBL_RELATED_TO'] = 'Gerelateerd aan';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_LABEL'] = '{{fields.smtp_from_name}}';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_SUB_LABEL'] = '{{fields.smtp_from_addr}}';
$app_strings['LBL_SMALL'] = 'Klein';
$app_strings['LBL_MEDIUM'] = 'Medium';
$app_strings['LBL_NORMAL'] = 'Normaal';
$app_strings['LBL_LARGE'] = 'Groot';
$app_strings['LBL_HUGE'] = 'Enorme';
$app_strings['LBL_DEFAULT'] = 'Standaard';
$app_strings['LBL_APPLY'] = 'Toepassen';
$app_strings['LBL_INSERT_LINK_URL_DESCRIPTION'] = 'Insert URL or email:';
$app_strings['LBL_INSERT_LINK_PLACEHOLDER'] = 'bijvoorbeeld: https://www.voorbeeld.com';

$app_strings['LBL_COLOR_BLACK'] = 'Zwart';
$app_strings['LBL_COLOR_FIREBRICK'] = 'Firebrick';
$app_strings['LBL_COLOR_RED'] = 'Rood';
$app_strings['LBL_COLOR_SALMON'] = 'Zalm';
$app_strings['LBL_COLOR_BLUSH'] = 'Blush';
$app_strings['LBL_COLOR_DARK_RED'] = 'Donker Rood';
$app_strings['LBL_COLOR_BROWN'] = 'Bruin';
$app_strings['LBL_COLOR_DARK_ORANGE'] = 'Donker Oranje';
$app_strings['LBL_COLOR_ORANGE'] = 'Oranje';
$app_strings['LBL_COLOR_ANTIQUE_WHITE'] = 'Antiek wit';
$app_strings['LBL_COLOR_SADDLE_BROWN'] = 'Zadel Bruin';
$app_strings['LBL_COLOR_GOLDENROD'] = 'Gouden Staaf';
$app_strings['LBL_COLOR_GOLD'] = 'Goud';
$app_strings['LBL_COLOR_YELLOW'] = 'Geel';
$app_strings['LBL_COLOR_LIGHT_YELLOW'] = 'Licht Geel';
$app_strings['LBL_COLOR_DARK_SLATE_GRAY'] = 'Donker Grijs';
$app_strings['LBL_COLOR_DARK_GREEN'] = 'Donker Groen';
$app_strings['LBL_COLOR_GREEN'] = 'Groen';
$app_strings['LBL_COLOR_LIME'] = 'Lichtgroen';
$app_strings['LBL_COLOR_HONEYDEW'] = 'Honeydew';
$app_strings['LBL_COLOR_TEAL'] = 'Groenblauw';
$app_strings['LBL_COLOR_TURQUOISE'] = 'Turquoise';
$app_strings['LBL_COLOR_AQUA'] = 'Aqua';
$app_strings['LBL_COLOR_PALE_TURQUOISE'] = 'Pale Turquoise';
$app_strings['LBL_COLOR_AZURE'] = 'Azure';
$app_strings['LBL_COLOR_NAVY_BLUE'] = 'Marine blauw';
$app_strings['LBL_COLOR_MEDIUM_BLUE'] = 'Middel blauw';
$app_strings['LBL_COLOR_BLUE'] = 'Blauw';
$app_strings['LBL_COLOR_LIGHT_BLUE'] = 'Lichtblauw';
$app_strings['LBL_COLOR_ALICE_BLUE'] = 'Alice blauw';
$app_strings['LBL_COLOR_INDIGO'] = 'Indigo';
$app_strings['LBL_COLOR_PATRIARCH_PURPLE'] = 'Patriarch paars';
$app_strings['LBL_COLOR_VIOLET_PURPLE'] = 'Paars Paars';
$app_strings['LBL_COLOR_PLUM'] = 'Pruim';
$app_strings['LBL_COLOR_LAVENDER'] = 'Lavender';
$app_strings['LBL_COLOR_DIM_GRAY'] = 'Dim Grijs';
$app_strings['LBL_COLOR_GRAY'] = 'Grijs';
$app_strings['LBL_COLOR_DARK_GRAY'] = 'Donker grijs';
$app_strings['LBL_COLOR_LIGHT_GRAY'] = 'Lichtgrijs';
$app_strings['LBL_COLOR_WHITE'] = 'Wit';

$app_strings['LBL_BOLD'] = 'Vet';
$app_strings['LBL_ITALIC'] = 'Italic';
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'Variabele invoegen';
$app_strings['LBL_UNDERLINE'] = 'Onderstrepen';
$app_strings['LBL_STRIKETHROUGH'] = 'Doorhalen';
$app_strings['LBL_FONT_FACE'] = 'Font Face';
$app_strings['LBL_TEXT_SIZE'] = 'Tekstgrootte';
$app_strings['LBL_TEXT_COLOR'] = 'Tekst kleur';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'Tekst accentuering';
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_UNORDERED_LIST'] = 'Ongeordende lijst';
$app_strings['LBL_ORDERED_LIST'] = 'Geordende lijst';
$app_strings['LBL_QUOTE'] = 'Offerte';
$app_strings['LBL_UNQUOTE'] = 'Unquote';
$app_strings['LBL_ALIGN'] = 'Positioneer';
$app_strings['LBL_ALIGN_LEFT'] = 'Links';
$app_strings['LBL_ALIGN_CENTER'] = 'Gecentreerd';
$app_strings['LBL_ALIGN_RIGHT'] = 'Rechts';
$app_strings['LBL_JUSTIFY'] = 'Uitlijnen';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'Tekst richting: links naar rechts';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'Tekst richting: van rechts naar links';
$app_strings['LBL_CLEAR_FORMATTING'] = 'Opmaak wissen';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'Link opzeggen';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'Inspringen tekst links';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'Inspringen tekst rechts';

// Day and Time labels
$app_strings['LBL_SUN'] = 'Zondag';
$app_strings['LBL_MON'] = 'Maandag';
$app_strings['LBL_TUE'] = 'Dinsdag';
$app_strings['LBL_WED'] = 'Woensdag';
$app_strings['LBL_THU'] = 'Donderdag';
$app_strings['LBL_FRI'] = 'Vrijdag';
$app_strings['LBL_SAT'] = 'Zaterdag';
$app_strings['LBL_ALL'] = 'Elke dag';
$app_strings['LBL_EVERY'] = 'elke ';
$app_strings['LBL_ON_THE'] = 'Op de';
$app_strings['LBL_RANGE'] = 'naar';
$app_strings['LBL_FROM'] = 'Van';
$app_strings['LBL_AND'] = 'en';
$app_strings['LBL_MINS'] = 'Min';
$app_strings['LBL_MINUTES'] = 'minuten';
$app_strings['LBL_HOUR'] = 'uren';
$app_strings['LBL_HOUR_SING'] = ' uur';
$app_strings['LBL_OFTEN'] = ' Zo vaak mogelijk';
$app_strings['LBL_MIN_MARK'] = ' minuutaanwijzing';
$app_strings['LBL_INBOUND_EMAIL'] = 'Inkomende e-mails';

$app_strings['LBL_LEGEND'] = 'Legenda';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'E-mail Marketing is niet Un Scheduled kan niet plannen';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'Onjuiste record-id';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'Test items verwijderd.';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'Kan emailmarketing-ID niet ophalen';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'Fout bij het verwijderen van test items. Zie logs voor meer info';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'Sectieknop niet gedefinieerd';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'Bestaat een Bounce E-mail?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'Is uitgaande E-mail verbonden?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'Instellingen';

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

$app_strings['LBL_CRON_LAST_RUN'] = 'Laatste succesvolle uitgevoering';
$app_strings['LBL_CRON_LAST_USER_TO_RUN'] = 'Laatste gebruiker om schedulers uit te voeren';
$app_strings['LBL_LAST_RUN_VALUE'] = '{{ fields.lastRun.value }}';
$app_strings['LBL_LAST_USER_RUN_VALUE'] = '{{ fields.user.value }}';
$app_strings['LBL_RUN_USER_INVALID'] = 'Deze gebruiker maakt geen deel uit van de `allowed_cron_users` configuratie. Daarom was de laatste uitvoering niet succesvol';
$app_strings['LBL_SCHEDULERS_NEVER_RUN'] = 'Schedulers zijn nog nooit uitgevoerd.';
$app_strings['LBL_MARKETING_ITEMS_PER_RUN'] = 'Campagne marketing items per Run';
$app_strings['LBL_EMAILS_PER_RUN'] = 'Campagne E-mails per Run';
$app_strings['LBL_TRACKERS_ENABLED'] = 'Trackers ingeschakeld';
$app_strings['LBL_TRACKER_LINKS_ENABLED'] = 'Tracker Links Ingeschakeld';

$app_strings['LBL_MARKETING_ITEMS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_marketing_items_per_run.value }}';
$app_strings['LBL_EMAILS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_per_run.value }}';
$app_strings['LBL_EMAILS_MAX_RETRIES'] = 'Campagne E-mails Max pogingen';
$app_strings['LBL_EMAILS_MAX_RETRIES_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_max_retries.value }}';
$app_strings['LBL_EMAILS_THRESHOLD'] = 'Campagne E-mailfout drempelwaarde per batch';
$app_strings['LBL_EMAILS_THRESHOLD_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_threshold.value }}';
$app_strings['LBL_TRACKERS_ENABLED_DYNAMIC_LABEL'] = '{{ fields.trackers_enabled.value }}';
$app_strings['LBL_UNSUBSCRIBE'] = 'Afmelden';
$app_strings['LBL_INACTIVE'] = 'Inactief';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'Grafieken en subpanelen worden momenteel op basis van test-e-mails weergegeven.';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'Opslagtype bestand niet ingesteld voor het veld. Kan bestand niet uploaden.';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'Het bestandsopslag type is niet geldig voor het veld. Kan het bestand niet uploaden.';
$app_strings['LBL_UPLOAD'] = 'Uploaden';
$app_strings['LBL_UPLOAD_FAILED'] = 'Upload mislukt, probeer het later opnieuw';
$app_strings['LBL_UPLOADING'] = 'Aan het uploaden';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'Uploaden uit bestanden';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Documenten bijvoegen';
$app_strings['LBL_FILE_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'Klik of sleep een bestand naar hier om te uploaden';
$app_strings['LBL_ATTACHMENTS_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'Sleep een bestand naar hier om te uploaden';
$app_strings['LBL_SOME_ATTACHMENTS_FAILED'] = 'Sommige bijlagen konden niet worden geüpload. Zie logs voor meer informatie.';
$app_strings['LBL_UPLOAD_IMAGE'] = 'Afbeelding uploaden';
$app_strings['LBL_DOWNLOAD_IMAGE'] = 'Afbeelding downloaden';
$app_strings['LBL_PREVIEW_IMAGE'] = 'Afbeelding voorvertonen';
$app_strings['LBL_UPLOAD_IMAGE_DESCRIPTION'] = 'Klik of sleep een afbeelding om te uploaden';
$app_strings['LBL_INVALID_PROCESS_OPTIONS'] = 'Ongeldige procesopties. Zie logs voor meer informatie.';
$app_strings['LBL_TEMPORARY'] = 'Tijdelijk';
$app_strings['LBL_MAX_FILE_SIZE_EXCEEDED'] = 'Het bestand overschrijdt de maximaal toegestane grootte.';
$app_strings['LBL_UNSUPPORTED_IMAGE_TYPE'] = 'Het image type wordt niet ondersteund.';
$app_strings['LBL_UNSUPPORTED_FILE_TYPE'] = 'Het bestands type wordt niet ondersteund.';
$app_strings['LBL_UNSUPPORTED_IMAGE_FILE_TYPE'] = 'Dit afbeeldingstype wordt niet ondersteund.';
$app_strings['LBL_MALWARE_DETECTED'] = 'Malware gedetecteerd in geüploade bestand. De upload is afgewezen.';

$app_strings['LBL_DEFAULT_OUTBOUND_NOT_SET'] = 'Kan standaard uitgaande e-mail niet ophalen';
$app_strings['LBL_SMTP_UNABLE_TO_CONNECT']='Kan geen verbinding maken met SMTP-server met de huidige uitgaande e-mailinstellingen.';
$app_strings['LBL_DEFAULT_OUTBOUND_NOT_CONFIGURED'] = 'Uitgaande e-mailaccount niet correct geconfigureerd.';

$app_strings['LBL_CRON_UNRECOMMENDED_USER'] = 'U draait momenteel als root, dit wordt NIET aanbevolen, wilt u doorgaan (y,n)? ';
$app_strings['LBL_UNKNOWN_USER'] = 'Onbekende gebruiker';

$app_strings['LBL_DRAFTS'] = 'Concepten';
$app_strings['LBL_DRAFT_ITEM_LAST_MODIFIED'] = '{{fields.date_modified.value}}';
$app_strings['LBL_DRAFT_ITEM_TO_EMPTY'] = 'Geen geadresseerde(n)';
$app_strings['LBL_DRAFT_ITEM_TO'] = '{{fields.to_addrs_names.valueList|filter:primary=true:attributeKey=name}}';
$app_strings['LBL_DRAFT_ITEM_TO_ICON'] = '{{fields.to_icon_type.value}}';
$app_strings['LBL_DRAFTS_TOTAL'] = '{{fields.count.value}}';
$app_strings['LBL_DRAFTS_DELETED_SUCCESSFULLY'] = 'Concepten succesvol verwijderd.';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'Concept succesvol verwijderd.';
$app_strings['LBL_DRAFTS_DELETED_UNSUCCESSFULLY'] = 'Concepten niet succesvol verwijderd. Zie logs voor meer informatie.';
$app_strings['LBL_DRAFT_DELETED_UNSUCCESSFULLY'] = 'Concept niet succesvol verwijderd. Zie logs voor meer informatie.';
$app_strings['LBL_OPEN_DRAFT'] = 'Open concept';
$app_strings['LBL_DELETE_DRAFT'] = 'Verwijder concept';
$app_strings['LBL_UNABLE_TO_GET_DRAFT_ID'] = 'Kan concept-ID niet ophalen.';
$app_strings['LBL_UNABLE_TO_DELETE_DRAFT'] = 'Kan concept niet verwijderen.';
$app_strings['LBL_EMAIL_NOT_DRAFT'] = 'E-mail is niet langer een concept.';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'Concept succesvol verwijderd.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'U kunt de laatste revisie van een document niet verwijderen.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Kan het te verwijderen document niet vinden, geen document-id beschikbaar.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Kan de te verwijderen documentrevisie niet vinden, geen record-id beschikbaar.';
$app_strings['LBL_DELETE_REVISION_CONFIRM'] = 'Weet u zeker dat u deze revisie wil vewijderen?';
$app_strings['LBL_DOCUMENT_NOT_FOUND'] = 'Document niet gevonden.';
$app_strings['LBL_EMAIL_ATTACHMENT_DOCUMENT_DELETED'] = 'Een of meer bijgevoegde documenten zijn verwijderd en kunnen niet worden verzonden.';
$app_strings['LBL_EMAIL_ATTACHMENT_NOT_ACCESSIBLE'] = 'U hebt geen toegang tot een of meer van de bijlagen, daarom is de e-mail niet verzonden.';

$app_strings['LBL_DISMISS_INVALID_STATUS'] = 'Dit record kan niet worden afgewezen terwijl het nog bezig is.';
$app_strings['LBL_DISMISS_FAILED'] = 'Afwijzen mislukt. Probeer het opnieuw.';
$app_strings['LBL_RERUN_NOT_ELIGIBLE'] = 'Dit record komt niet in aanmerking voor opnieuw uitvoeren. Het is mogelijk niet voltooid met fouten of opnieuw uitvoeren wordt mogelijk niet ondersteund.';
$app_strings['LBL_RETRY_FAILED_NOT_ELIGIBLE'] = 'Dit record komt niet in aanmerking voor opnieuw proberen. Het is mogelijk niet voltooid met fouten of opnieuw uitvoeren wordt mogelijk niet ondersteund.';
$app_strings['LBL_ASYNC_TASK_UNSUPPORTED_MODULE'] = 'Deze module ondersteunt geen async taak acties.';
$app_strings['LBL_RERUN_SUCCESS'] = 'Taak is opnieuw in de wachtrij geplaatst en zal vanaf het begin opnieuw starten.';
$app_strings['LBL_RETRY_FAILED_SUCCESS'] = 'Mislukte items zijn opnieuw in de wachtrij geplaatst voor verwerking.';

$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_SIBLING_RUNNING'] = 'Kan deze migratie niet uitvoeren terwijl "Google Calendar Users Sync" momenteel in afwachting is / actief is.';
$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_USERS_SIBLING_RUNNING'] = 'Kan deze migratie niet uitvoeren terwijl "Google Calendar Sync" momenteel in afwachting is / actief is.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'U kunt de laatste revisie van een document niet verwijderen.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Kan het te verwijderen document niet vinden, geen document-id beschikbaar.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Kan de te verwijderen documentrevisie niet vinden, geen record-id beschikbaar.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'U kunt de laatste revisie van een document niet verwijderen.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Kan het te verwijderen document niet vinden, geen document-id beschikbaar.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Kan de te verwijderen documentrevisie niet vinden, geen record-id beschikbaar.';

$app_list_strings['email_import_timeframe_start_dom'] = [
    '-1 year' => '1 jaar',
    '-6 months' => '6 maanden',
    '-3 months' => '3 maanden',
    '-30 days' => '30 dagen',
    '-15 days' => '15 dagen',
    '-5 days' => '5 dagen',
    '-1 days' => '1 dag',
    '0 days' => '0 Dagen',
];

$app_strings['LBL_NOT_AUTHORIZED'] = 'Niet geautoriseerd';

$app_strings['LBL_AUTOFILL_MISSING_RELATE_MODULE'] = 'Automatisch invullen mislukt: gerelateerde module is niet geconfigureerd.';
$app_strings['LBL_AUTOFILL_MISSING_RELATE_ID'] = 'Automatisch invullen mislukt: geen gerelateerd record geselecteerd.';
$app_strings['LBL_AUTOFILL_MISSING_UPDATE_FIELDS'] = 'Automatisch invullen mislukt: geen velden geconfigureerd om bij te werken.';

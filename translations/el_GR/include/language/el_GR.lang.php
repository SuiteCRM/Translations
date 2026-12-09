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
    'language_pack_name' => 'Ελληνικά (Greek) - el_GR',
    'moduleList' => array(
        'Home' => 'Αρχική Σελίδα',
        'ResourceCalendar' => 'Ημερολόγιο Πόρων',
        'Contacts' => 'Contacts',
        'Accounts' => 'Λογαριασμοί',
        'Alerts' => 'Ειδοποιήσεις',
        'Opportunities' => 'Ευκαιρίες',
        'Cases' => 'Αιτήσεις Υποστήριξης',
        'Notes' => 'Σημειώσεις',
        'Calls' => 'Κλήσεις',
        'TemplateSectionLine' => 'Διαχωριστικό Ενότητας Προτύπου',
        'Calls_Reschedule' => 'Επαναπρογραμματισμός Κλήσεων',
        'Emails' => 'Emails',
        'EAPM' => 'EAPM',
        'Meetings' => 'Συναντήσεις',
        'Tasks' => 'Υποχρεώσεις',
        'Calendar' => 'Ημερολόγιο',
        'Leads' => 'Δυνητικοί Πελάτες',
        'Currencies' => 'Νομίσματα',
        'Activities' => 'Activities',
        'Bugs' => 'Σφάλματα',
        'Feeds' => 'RSS',
        'iFrames' => 'Ιστοσελίδες Μου',
        'TimePeriods' => 'Χρονικές Περίοδοι',
        'ContractTypes' => 'Τύποι Συμβάσεων',
        'Schedulers' => 'Χρονοδιαγράμματα',
        'Project' => 'Projects',
        'ProjectTask' => 'Εργασίες',
        'Campaigns' => 'Καμπάνιες',
        'CampaignLog' => 'Ημερολόγιο καμπάνιας',
        'Documents' => 'Documents',
        'DocumentRevisions' => 'Αναθεωρήσεις Εγγράφων',
        'Connectors' => 'Συνδέσεις',
        'Roles' => 'Ρόλοι',
        'Notifications' => 'Ειδοποιήσεις',
        'Sync' => 'Συγχρονισμό',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'Χρήστες',
        'Employees' => 'Υπαλληλοι',
        'Administration' => 'Διαχείριση',
        'ACLRoles' => 'Roles',
        'InboundEmail' => 'Λογαριασμοί Εισερχομένων Email',
        'Releases' => 'Αναβαθμίσεις',
        'Prospects' => 'Στόχοι',
        'Queues' => 'Ουρά Αναμονής',
        'EmailMarketing' => 'Email Μάρκετινγκ',
        'EmailTemplates' => 'Πρότυπα Email',
        'ProspectLists' => 'Στόχοι - Λίστες',
        'SavedSearch' => 'Αποθηκευμένες Αναζητήσεις',
        'UpgradeWizard' => 'Αναβάθμιση Οδηγού',
        'Trackers' => 'Σημεία Εντοπισμού',
        'TrackerSessions' => 'Συνεδρίες Σημείων Εντοπισμού',
        'TrackerQueries' => 'Ερωτήματα Σημείων Εντοπισμού',
        'FAQ' => 'FAQ',
        'Newsletters' => 'Ενημερωτικά Δελτία',
        'SugarFeed' => 'Ροή Ενημερώσεων SuiteCRM',
        'SugarFavorites' => 'Αγαπημένα',

        'OAuthKeys' => 'Ανοιχτή Εξουσιοδότηση Κλειδιά Καταναλωτών',
        'OAuthTokens' => 'OAuth Tokens',
        'OAuth2Clients' => 'Πελάτες OAuth',
        'OAuth2Tokens' => 'OAuth Tokens',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Αρχή',
        'Dashboard' => 'Πίνακας Εργαλείων',
        'Contacts' => 'Επαφή',
        'Accounts' => 'Λογαριασμός',
        'Opportunities' => 'Ευκαιρία πώλησης',
        'Cases' => 'Αίτηση υποστήριξης',
        'Notes' => 'Σημέιωση',
        'Calls' => 'Τηλεφωνική Κλήση',
        'Emails' => 'Email',
        'EmailTemplates' => 'Πρότυπο email',
        'Meetings' => 'Συνάντηση',
        'Tasks' => 'Εργασία',
        'Calendar' => 'Ημερολόγιο',
        'Leads' => 'Δυνητικού Πελάτη',
        'Activities' => 'Δραστηριότητα',
        'History' => 'History',
        'Bugs' => 'Σφάλμα',
        'KBDocuments' => 'Έγγραφο Βάσης Γνώσεων',
        'Feeds' => 'RSS',
        'iFrames' => 'Ιστοσελίδες Μου',
        'TimePeriods' => 'Χρονική Περίοδος',
        'Project' => 'Έργα',
        'ProjectTask' => 'Εργασία Έργου',
        'Prospects' => 'Στόχο',
        'Campaigns' => 'Καμπάνια',
        'Documents' => 'Έγγραφο',
        'Sync' => 'Συγχρονισμό',
        'Users' => 'Χειριστή',
        'SugarFavorites' => 'SuiteCRM Αγαπημένα',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Ναι',
        '2' => 'Όχι',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Analyst',
        'Competitor' => 'Competitor',
        'Customer' => 'Customer',
        'Integrator' => 'Integrator',
        'Investor' => 'Investor',
        'Partner' => 'Συνεργάτη',
        'Press' => 'Press',
        'Prospect' => 'Προοπτική',
        'Reseller' => 'Reseller',
        'Other' => 'Άλλο:',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'Ένδυση',
        'Banking' => 'Τράπεζες',
        'Biotechnology' => 'Βιοτεχνολογία',
        'Chemicals' => 'Χημικά',
        'Communications' => 'Επικοινωνίες',
        'Construction' => 'Κατασκευές',
        'Consulting' => 'Σύμβουλοι',
        'Education' => 'Εκπαίδευση',
        'Electronics' => 'Ηλεκτρονικά',
        'Energy' => 'Ενέργεια',
        'Engineering' => 'Μηχανολογικός Εξοπλισμός',
        'Entertainment' => 'Ψυχαγωγία',
        'Environmental' => 'Περιβαλλοντολογικά',
        'Finance' => 'Οικονομικά',
        'Government' => 'Δημόσιο',
        'Healthcare' => 'Υγεία',
        'Hospitality' => 'Ξενοδοχειακά',
        'Insurance' => 'Ασφάλειες',
        'Machinery' => 'Μηχανήματα',
        'Manufacturing' => 'Βιομηχανία',
        'Media' => 'Μέσα Ενημέρωσης',
        'Not For Profit' => 'Μη Κερδοσκοπικός Οργανισμός',
        'Recreation' => 'Διασκέδαση',
        'Retail' => 'Λιανική Πώληση',
        'Shipping' => 'Μεταφορές',
        'Technology' => 'Τεχνολογία',
        'Telecommunications' => 'Τηλεπικοινωνίες',
        'Transportation' => 'Μεταφορές',
        'Utilities' => 'Κοινωφελής Επιχείρηση',
        'Other' => 'Άλλο:',
    ),
    'lead_source_default_key' => 'Αυτοδημιούργητος',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Ψυχρό Τηλεφώνημα',
        'Existing Customer' => 'Δυνητικό Πελάτη',
        'Self Generated' => 'Αυτοδημιούργητος',
        'Employee' => 'Εργαζόμενος',
        'Partner' => 'Συνεργάτη',
        'Public Relations' => 'Δημόσιες Σχέσεις',
        'Direct Mail' => 'Άμεση Αλληλογραφία',
        'Conference' => 'Συνέδριο',
        'Trade Show' => 'Εμπορική Έκθεση',
        'Web Site' => 'Ιστοσελίδα',
        'Word of mouth' => 'Από στόμα σε στόμα',
        'Email' => 'Email',
        'Campaign' => 'Εκστρατεία',
        'Other' => 'Άλλο:',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Υφιστάμενο Πελατολόγιο',
        'New Business' => 'Νέο Πελατολόγιο',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Έσοδα',
        'Investment' => 'Επένδυση',
        'Expected_Revenue' => 'Αναμενόμενα Έσοδα',
        'Budget' => 'Προϋπολογισμός ',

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
    'opportunity_relationship_type_default_key' => 'Βασικός Υπεύθυνος',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Βασικός Υπεύθυνος',
        'Business Decision Maker' => 'Υπεύθυνος Επιχείρησης',
        'Business Evaluator' => 'Εκτιμητής Επιχείρησης',
        'Technical Decision Maker' => 'Τεχνικός Υπεύθυνος',
        'Technical Evaluator' => 'Τεχνικός Αξιολογητής',
        'Executive Sponsor' => 'Άμεσα Ενδιαφερόμενος',
        'Influencer' => 'Επηρεάζων',
        'Other' => 'Άλλο:',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primary Contact',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Primary Contact',
        'Alternate Contact' => 'Εναλλακτική Επαφή',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'Καθαρό Κέρδος 15',
        'Net 30' => 'Καθαρό Κέρδος 30',
    ),
    'sales_stage_default_key' => 'Έρευνα',
    'sales_stage_dom' => array(
        'Prospecting' => 'Έρευνα',
        'Qualification' => 'Προσόν',
        'Needs Analysis' => 'Ανάλυση Αναγκών',
        'Value Proposition' => 'Αξία Πρότασης',
        'Id. Decision Makers' => 'Αναγνώριση αποφάσεων',
        'Perception Analysis' => 'Ανάλυση',
        'Proposal/Price Quote' => 'Πρόταση/Οικονομική Προσφορά',
        'Negotiation/Review' => 'Σε Διαπραγμάτευση/Αναθεώρηση',
        'Closed Won' => 'Έκλεισε Κερδισμένη',
        'Closed Lost' => 'Έκλεισε Χαμένη',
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
        'Call' => 'Τηλεφωνική Κλήση',
        'Meeting' => 'Συνάντηση',
        'Task' => 'Task',
        'Email' => 'Email',
        'Note' => 'Σημείωση',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'Κύριος',
        'Ms.' => 'Κυρία',
        'Mrs.' => 'Δεσποινίς',
        'Miss' => 'Δις',
        'Dr.' => 'Mr.',
        'Prof.' => 'Καθ.',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Pretty URL (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 λεπτό πριν',
        300 => '5 λεπτά πριν',
        600 => '10 λεπτά πριν',
        900 => '15 λεπτά πριν',
        1800 => '30 λεπτά πριν',
        3600 => '1 ώρα πριν',
        7200 => '2 ώρες πριν',
        10800 => '3 ώρες πριν',
        18000 => '5 ώρες πριν',
        86400 => '1 ημέρα πριν',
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
        3600 => '1 ώρα',
        7200 => '2 hours',
        10800 => '3 hours',
        18000 => '5 hours',
        86400 => '1 day',
    ),

    'task_priority_default' => 'Μεσαία',
    'task_priority_dom' => array(
        'High' => 'High',
        'Medium' => 'Μεσαία',
        'Low' => 'Low',
    ),
    'task_status_default' => 'Δεν έχει ξεκινήσει',
    'task_status_dom' => array(
        'Not Started' => 'Δεν έχει Αρχίσει',
        'In Progress' => 'Σε εξέλιξη',
        'Completed' => 'Ολοκληρωμένη',
        'Pending Input' => 'Εκκρεμής',
        'Deferred' => 'Αναβαλλόμενη',
    ),
    'meeting_status_default' => 'Προγραμματισμένη',
    'meeting_status_dom' => array(
        'Planned' => 'Προγραμματισμένη',
        'Held' => 'Πραγματοποιήθηκε',
        'Not Held' => 'Δεν Πραγματοποιήθηκε',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'WebEx',
    ),
    'meeting_type_dom' => array(
        'Other' => 'Άλλο:',
        'Sugar' => 'SuiteCRM',
    ),
    'call_status_default' => 'Προγραμματισμένη',
    'call_status_dom' => array(
        'Planned' => 'Προγραμματισμένη',
        'Held' => 'Πραγματοποιήθηκε',
        'Not Held' => 'Δεν Πραγματοποιήθηκε',
    ),
    'call_direction_default' => 'Outbound',
    'call_direction_dom' => array(
        'Inbound' => 'Εισερχόμενη',
        'Outbound' => 'Outbound',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'Νέος',
        'Assigned' => 'Assigned',
        'In Process' => 'Σε Εξέλιξη',
        'Converted' => 'Μετατράπηκε',
        'Recycled' => 'Ανακυκλώθηκε',
        'Dead' => 'Νεκρός',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'High',
        'P2' => 'Μεσαία',
        'P3' => 'Low',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Τακτικός Χειριστής',
        'Administrator' => 'Διαχειριστής',
    ),
    'user_status_dom' => array(
        'Active' => 'Ενεργή',
        'Inactive' => 'Ανενεργή',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'Κωδικός email',
    ),
    'employee_status_dom' => array(
        'Active' => 'Ενεργή',
        'Terminated' => 'Απολυμένος',
        'Leave of Absence' => 'Αδειούχος',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'MSN',
        'Yahoo!' => 'Yahoo!',
        'AOL' => 'AOL',
    ),
    'project_task_priority_options' => array(
        'High' => 'High',
        'Medium' => 'Μεσαία',
        'Low' => 'Low',
    ),
    'project_task_priority_default' => 'Μεσαία',

    'project_task_status_options' => array(
        'Not Started' => 'Δεν έχει Αρχίσει',
        'In Progress' => 'Σε εξέλιξη',
        'Completed' => 'Ολοκληρωμένη',
        'Pending Input' => 'Εκκρεμής',
        'Deferred' => 'Αναβαλλόμενη',
    ),
    'project_task_utilization_options' => array(
        '0' => 'κανένα',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Draft',
        'In Review' => 'Σε Αναθεώρηση',
        'Underway' => 'Σε Εξέλιξη',
        'On_Hold' => 'Εν αναμονή',
        'Completed' => 'Ολοκληρωμένη',
    ),
    'project_status_default' => 'Draft',

    'project_duration_units_dom' => array(
        'Days' => 'Ημέρες',
        'Hours' => 'Ώρες',
    ),

    'activity_status_type_dom' => array(
        '' => '--Κανένα--',
        'active' => 'Ενεργή',
        'inactive' => 'Ανενεργή',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Λογαριασμοί',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Λογαριασμό',
        'Opportunities' => 'Ευκαιρία',
        'Cases' => 'Υπόθεση',
        'Leads' => 'Δυνητικό Πελάτη',
        'Contacts' => 'Επαφή', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Σφάλμα Σημ. Εντοπισμού',
        'Project' => 'Έργο',

        'Prospects' => 'Στόχο',
        'ProjectTask' => 'Project Task',

        'Tasks' => 'Task',

        'AOS_Contracts' => 'Συμβόλαιο',
        'AOS_Invoices' => 'Τιμολόγιο',
        'AOS_Quotes' => 'Προσφορά',
        'AOS_Products' => 'Προϊόν',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Λογαριασμό',
        'Contacts' => 'Επαφή',
        'Opportunities' => 'Ευκαιρία',
        'Campaigns' => 'Εκστρατεία',
        'Tasks' => 'Task',
        'Emails' => 'Email',

        'Bugs' => 'Σφάλμα Σημ. Εντοπισμού',
        'Project' => 'Έργο',
        'ProjectTask' => 'Project Task',
        'Prospects' => 'Στόχο',
        'Cases' => 'Υπόθεση',
        'Leads' => 'Δυνητικό Πελάτη',

        'Meetings' => 'Συνάντηση',
        'Calls' => 'Τηλεφωνική Κλήση',

        'AOS_Contracts' => 'Contract',
        'AOS_Invoices' => 'Invoice',
        'AOS_Quotes' => 'Quote',
        'AOS_Products' => 'Προϊόν',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Λογαριασμό',
        'Contacts' => 'Επαφή',
        'Tasks' => 'Task',
        'Opportunities' => 'Ευκαιρία',

        'Bugs' => 'Σφάλμα Σημ. Εντοπισμού',
        'Cases' => 'Υπόθεση',
        'Leads' => 'Δυνητικό Πελάτη',

        'Project' => 'Έργο',
        'ProjectTask' => 'Project Task',

        'Prospects' => 'Στόχο',

        'AOS_Contracts' => 'Contract',
        'AOS_Invoices' => 'Invoice',
        'AOS_Quotes' => 'Quote',
        'AOS_Products' => 'Προϊόν',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Υπομνήματα',
        'AOS_Invoices' => 'Τιμολόγια ',
        'AOS_Contracts' => 'Συμβόλαια',
    ),
    'issue_priority_default_key' => 'Μεσαία',
    'issue_priority_dom' => array(
        'Urgent' => 'Επείγων',
        'High' => 'High',
        'Medium' => 'Μεσαία',
        'Low' => 'Low',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Αποδεκτό',
        'Duplicate' => 'Αντίγραφο',
        'Closed' => 'Κλειστό',
        'Out of Date' => 'Ληγμένο Χρονικά',
        'Invalid' => 'Διαθέσιμη',
    ),

    'issue_status_default_key' => 'Νέος',
    'issue_status_dom' => array(
        'New' => 'Νέος',
        'Assigned' => 'Assigned',
        'Closed' => 'Κλειστό',
        'Pending' => 'Σε Εκκρεμότητα',
        'Rejected' => 'Rejected',
    ),

    'bug_priority_default_key' => 'Μεσαία',
    'bug_priority_dom' => array(
        'Urgent' => 'Επείγων',
        'High' => 'High',
        'Medium' => 'Μεσαία',
        'Low' => 'Low',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Αποδεκτό',
        'Duplicate' => 'Αντίγραφο',
        'Fixed' => 'Διορθωμένο',
        'Out of Date' => 'Ληγμένο Χρονικά',
        'Invalid' => 'Διαθέσιμη',
        'Later' => 'Αργότερα',
    ),
    'bug_status_default_key' => 'Νέος',
    'bug_status_dom' => array(
        'New' => 'Νέος',
        'Assigned' => 'Assigned',
        'Closed' => 'Κλειστό',
        'Pending' => 'Σε Εκκρεμότητα',
        'Rejected' => 'Rejected',
    ),
    'bug_type_default_key' => 'Σφάλμα Σημ. Εντοπισμού',
    'bug_type_dom' => array(
        'Defect' => 'Ελαττωματικό',
        'Feature' => 'Ιδιόμορφο',
    ),
    'case_type_dom' => array(
        'Administration' => 'Διαχείριση',
        'Product' => 'Προϊόν',
        'User' => 'Χειριστή',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Εσωτερική',
        'Forum' => 'Φόρουμ',
        'Web' => 'Διαδίκτυο',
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
        'Accounts' => 'Λογαριασμοί',
        'Activities' => 'Activities',
        'Bugs' => 'Σφάλμα Σημείου Εντοπισμού',
        'Calendar' => 'Ημερολόγιο',
        'Calls' => 'Τηλεφωνικές Κλήσεις',
        'Campaigns' => 'Εκστρατείες',
        'Cases' => 'Υποθέσεις',
        'Contacts' => 'Contacts',
        'Currencies' => 'Currencies',
        'Dashboard' => 'Πίνακα Εργαλείων',
        'Documents' => 'Documents',
        'Emails' => 'Emails',
        'Feeds' => 'Feeds',
        'Forecasts' => 'Προβλέψεις',
        'Help' => 'Βοήθεια',
        'Home' => 'Αρχή',
        'Leads' => 'Δυνητικοί Πελάτες',
        'Meetings' => 'Meetings',
        'Notes' => 'Σημειώσεις:',
        'Opportunities' => 'Ευκαιρίες',
        'Outlook Plugin' => 'Σύνδεση με Outlook',
        'Projects' => 'Projects',
        'Quotes' => 'Προσφορές',
        'Releases' => 'Αναβαθμίσεις',
        'RSS' => 'RSS',
        'Studio' => 'Στούντιο',
        'Upgrade' => 'Αναβάθμιση',
        'Users' => 'Χειριστές',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Προγραμματισμένη',
        'Active' => 'Ενεργή',
        'Inactive' => 'Ανενεργή',
        'Complete' => 'Ολοκληρωμένο',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Τηλεφωνικές Πωλήσεις',
        'Mail' => 'Αλληλογραφία',
        'Email' => 'Email',
        'Print' => 'Εκτύπωση',
        'Web' => 'Διαδίκτυο',
        'Radio' => 'Ραδιόφωνο',
        'Television' => 'Τηλεόραση',
        'NewsLetter' => 'Ενημερωτικά Δελτία',
        'Survey' => 'Έρευνα',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Εβδομαδιαία',
        'Monthly' => 'Μηνιαία',
        'Quarterly' => 'Τριμηνιαία',
        'Annually' => 'Ετήσια',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'Ιανουάριος',
        '2' => 'Φεβρουάριος',
        '3' => 'Μάρτιος',
        '4' => 'Απρίλιος',
        '5' => 'Μάιος',
        '6' => 'Ιούνιος',
        '7' => 'Ιούλιος',
        '8' => 'Αύγουστος',
        '9' => 'Σεπτέμβριος',
        '10' => 'Οκτώβριος',
        '11' => 'Νοέμβριος',
        '12' => 'Δεκέμβριος',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'Ιαν',
        '2' => 'Φεβ',
        '3' => 'Μαρ',
        '4' => 'Απρ',
        '5' => 'Μάιος',
        '6' => 'Ιουν',
        '7' => 'Ιούλ',
        '8' => 'Αυγ',
        '9' => 'Σεπ',
        '10' => 'Οκτ',
        '11' => 'Νοε',
        '12' => 'Δεκ',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Κυριακή',
        '2' => 'Δευτέρα',
        '3' => 'Τρίτη',
        '4' => 'Τετάρτη',
        '5' => 'Πέμπτη',
        '6' => 'Παρασκευή',
        '7' => 'Σάββατο',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Κυρ',
        '2' => 'Δευτ',
        '3' => 'Τρ',
        '4' => 'Τετ',
        '5' => 'Πέμ',
        '6' => 'Παρ',
        '7' => 'Σάβ',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'π.μ',
        'pm' => 'μ.μ',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'πμ',
        'PM' => 'μμ',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Προσωπικά',
        'group' => 'Ομάδα χρήστη',
        'bounce' => 'Αναπήδηση',
    ],

    'dom_inbound_email_auth_types' => [
        'basic' => 'Βασική Πιστοποίηση',
        'oauth' => 'Oauth',
    ],

    'dom_outbound_email_auth_types' => [
        'no_auth' => 'No Auth',
        'basic' => 'Βασική Πιστοποίηση',
        'oauth' => 'Oauth',
    ],

    'dom_external_oauth_connection_types' => [
        'personal' => 'Personal',
        'group' => 'Γκρουπ',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Personal',
        'group' => 'Γκρουπ',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Σε Εκκρεμότητα',
        'running' => 'Running',
        'failed' => 'Failed',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Ολοκληρωμένη'
    ],

    'dom_processes_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Σε Εκκρεμότητα',
        'running' => 'Running',
        'failed' => 'Failed',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Ολοκληρωμένη'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'Queueing',
        'processing' => 'Επεξεργασία',
        'finalizing' => 'Finalizing',
        'completed' => 'Ολοκληρωμένη',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'Personal',
        'group' => 'Γκρουπ',
        'system' => 'Σύστημα',
        'system-override' => 'Παράκαμψη Συστήματος',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Ενεργή',
        'Inactive' => 'Ανενεργή',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Multi Word Search',
      'single' => 'Single Word Search',
    ],

    'dom_email_types' => array(
        'out' => 'Απεσταλμένο',
        'archived' => 'Αρχειθετημένα',
        'draft' => 'Draft',
        'inbound' => 'Inbound',
        'campaign' => 'Εκστρατεία',
    ),
    'dom_email_status' => array(
        'archived' => 'Αρχειοθετημένο',
        'closed' => 'Κλειστό',
        'draft' => 'Σε Πρόχειρο',
        'read' => 'Αναγνωσμένο',
        'replied' => 'Απαντήθηκε',
        'sent' => 'Απεσταλμένο',
        'send_error' => 'Λάθος Αποστολής',
        'unread' => 'Μη Αναγνωσμένο',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Αρχειοθετημένο',
    ),

    'dom_email_server_type' => array(
        '' => '-κανένα-',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '-κανένα-',
        'createcase' => 'Δημιουργία Υπόθεσης',
        'bounce' => 'Μετάθεση',
    ),
    'dom_email_distribution' => array(
        '' => '-κανένα-',
        'direct' => 'Απευθείας Ανάθεση',
        'roundRobin' => 'Κατόπιν Ψηφοφορίας',
        'leastBusy' => 'Λιγότερο-Απασχολημένο',
    ),
    'dom_email_errors' => array(
        1 => 'Επιλέξτε μόνον έναν χρήστη κατά την απευθείας ανάθεση στοιχείων.',
        2 => 'Πρέπει να αντιστοιχίσετε μόνο στοιχεία που ελέγχονται κατά την απευθείας ανάθεση στοιχείων.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Ναί',
        'bool_false' => 'κανένα',
    ),
    'dom_int_bool' => array(
        1 => 'Ναί',
        0 => 'κανένα',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Ναί',
        '0' => 'κανένα',
    ),
    'dom_switch_bool' => array(
        'on' => 'Ναί',
        'off' => 'κανένα',
        '' => 'κανένα',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'SuiteCRM',
        'mailto' => 'Εξωτερικό Email Client',
    ),

    'dom_editor_type' => array(
        'none' => 'Απευθείας HTML',
        'tinymce' => 'Μικροσκοπικό MCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Προεπιλεγμένη Μορφή Email',
        'html' => 'Email σε HTML μορφή',
        'plain' => 'Απλό Κείμενο Email',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Δεν Εκτελέστηκε',
        'ready' => 'Έτοιμο',
        'in progress' => 'Σε εξέλιξη',
        'failed' => 'Απέτυχε',
        'completed' => 'Ολοκληρωμένη',
        'no curl' => 'Καμία Εκτέλεση: Δεν υπάρχει διαθέσιμο cURL',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Ενεργή',
        'Inactive' => 'Ανενεργή',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Λεπτά',
        'hour' => 'Hours',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Μάρκετινγκ',
        'Knowledege Base' => 'Βάση Γνώσεων',
        'Sales' => 'Sales',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Αρχειοθετημένο',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'Υλικό Μάρκετινγκ',
        'Product Brochures' => 'Φυλλάδια Προϊόντων',
        'FAQ' => 'FAQ',
    ),

    'document_status_dom' => array(
        'Active' => 'Ενεργή',
        'Draft' => 'Draft',
        'FAQ' => 'FAQ',
        'Expired' => 'Ληγμένο',
        'Under Review' => 'Σε Ανασκόπηση',
        'Pending' => 'Σε Εκκρεμότητα',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Συγχώνευση Ταχυδρομείου',
        'eula' => 'Άδεια Χρήσης Τελικού Χρήστη',
        'nda' => 'NDA',
        'license' => 'Άδεια Χρήσης',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Αποδοχή',
        'decline' => 'Απορριπτέα',
        'tentative' => 'Διερευνητική',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Αποδεκτό',
        'decline' => 'Απορρίφθηκε',
        'tentative' => 'Διερευνητική',
        'none' => 'Κανένα',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'Κανένας',
        'Daily' => 'Καθημερινά',
        'Weekly' => 'Weekly',
        'Monthly' => 'Monthly',
        'Yearly' => 'Ετήσια',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'ημέρα(ες)',
        'Weekly' => 'εβδομάδα(ες)',
        'Monthly' => 'μήνα(ες)',
        'Yearly' => 'έτος(η)',
    ),

    'duration_dom' => array(
        '' => 'Κανένας',
        '900' => '15 λεπτά',
        '1800' => '30 λεπτά',
        '2700' => '45 λεπτά',
        '3600' => '1 ώρα',
        '5400' => '1.5 ώρες',
        '7200' => '2 ώρες',
        '10800' => '3 ώρες',
        '21600' => '6 ώρες',
        '86400' => '1 ημέρα',
        '172800' => '2 ημέρες',
        '259200' => '3 ημέρες',
        '604800' => '1 εβδομάδα',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Προεπιλογή',
        'seed' => 'Seed',
        'exempt_domain' => 'Λίστα Καταστολής - Ανά Περιοχή',
        'exempt_address' => 'Λίστα Καταστολής - Ανά Διεύθυνση Email',
        'exempt' => 'Λίστα Καταστολής - Ανά Ταυτότητα',
        'test' => 'Δοκιμή',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Ενεργή',
        'draft' => 'Draft',
        'scheduled' => 'Scheduled',
        'pending_send' => 'Pending Send',
        'aborted' => 'Aborted',
        'sending' => 'Sending',
        'sent' => 'Απεσταλμένο',
        'paused' => 'Paused',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Prevent sending to duplicate records and email addresses',
        'record' => 'Prevent sending to duplicate records',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'Δεν έχει Αρχίσει',
        'in_progress' => 'Σε εξέλιξη',
        'finished' => 'Finished',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legacy',
        'marketing' => 'Μάρκετινγκ',
        'survey' => 'Έρευνα',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'Σφαλμένα Μηνύματα, Άλλο',
        'invalid email' => 'Σφαλμένα Μηνύματα, Άκυρο Email',
        'link' => 'Πατήστε στον σύνδεσμο-thru',
        'viewed' => 'Προβολή Μηνυμάτων',
        'removed' => 'Αποχωρημένο',
        'lead' => 'Δημιουργία Δυνητικών Πελατών',
        'contact' => 'Δημιουργία Επαφών',
        'blocked' => 'Κατασταλμένη ανά διεύθυνση ή περιοχή',
        'Survey' => 'Survey answered',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Contacts',
        'Users' => 'Χειριστές',
        'Prospects' => 'Targets',
        'Leads' => 'Δυνητικοί Πελάτες',
        'Accounts' => 'Λογαριασμοί',
    ),
    'merge_operators_dom' => array(
        'like' => 'Περιέχει',
        'exact' => 'Ακριβώς',
        'start' => 'Έναρξη Με',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Ναί',
        'false' => 'κανένα',
        'required' => 'Απαιτείται',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Ανενεργό',
        1 => 'Ενεργό',
        2 => 'Αναζήτηση',
        3 => 'Προεπιλεγμένο φίλτρο',
        4 => 'Only filter',
    ),

    'projects_priority_options' => array(
        'high' => 'High',
        'medium' => 'Μεσαία',
        'low' => 'Low',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Δεν έχει Αρχίσει',
        'inprogress' => 'Σε εξέλιξη',
        'completed' => 'Ολοκληρωμένη',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Επέκταση Υπομνήματος',
        'collapselegend' => 'Σύμπτυξη Υπομνήματος',
        'clickfordrilldown' => 'Πατήστε για Drilldown',
        'detailview' => 'Περισσότερες Λεπτομέρειες...',
        'piechart' => 'Γράφημα Πίτας',
        'groupchart' => 'Γράφημα Γκρουπ',
        'stackedchart' => 'Συσσωρευμένο Γράφημα',
        'barchart' => 'Μπάρα Γραφήματος',
        'horizontalbarchart' => 'Οριζόντια Μπάρα Γραφήματος',
        'linechart' => 'Γραμμή Γραφήματος',
        'noData' => 'Δεν υπάρχουν διαθέσιμα Δεδομένα',
        'print' => 'Εκτύπωση',
        'pieWedgeName' => 'τμήματα',
    ),
    'release_status_dom' => array(
        'Active' => 'Ενεργή',
        'Inactive' => 'Ανενεργή',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Μονά Εισαγωγικά (&#39;)',
        '"' => 'Διπλά Εισαγωγικά (&#34;)',
        '' => 'Κανένας',
        'other' => 'Άλλο:',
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
        '_blank' => 'Νέο Παράθυρο',
        '_self' => 'Ίδιο Παράθυρο',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Μη αυτόματη ανανέωση',
        '30' => 'Κάθε 30 δευτερόλεπτα',
        '60' => 'Κάθε 1 λεπτό',
        '180' => 'Κάθε 3 λεπτά',
        '300' => 'Κάθε 5 λεπτά',
        '600' => 'Κάθε 10 λεπτά',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Ποτέ',
        '30' => 'Κάθε 30 δευτερόλεπτα',
        '60' => 'Κάθε 1 λεπτό',
        '180' => 'Every 3 minutes',
        '300' => 'Κάθε 5 λεπτά',
        '600' => 'Κάθε 10 λεπτά',
    ),
    'date_range_search_dom' => array(
        '=' => 'Ισούται',
        'not_equal' => 'Δεν Ισούται',
        'greater_than' => 'μετά από',
        'less_than' => 'Πριν',
        'last_7_days' => 'Τελευταίες 7 Ημέρες',
        'next_7_days' => 'Επόμενες 7 Ημέρες',
        'last_30_days' => 'Τελευταίες 30 Ημέρες',
        'next_30_days' => 'Επόμενες 30 Ημέρες',
        'last_month' => 'Τελευταίο Μήνα',
        'this_month' => 'Αυτόν τον Μήνα',
        'next_month' => 'Επόμενος μήνας',
        'last_year' => 'Τελευταίο Έτος',
        'this_year' => 'Αυτό το Έτος',
        'next_year' => 'Επόμενο έτος',
        'between' => 'είναι Μεταξύ',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Equals',
        'not_equal' => 'Δεν Ισούται',
        'greater_than' => 'Μεγαλύτερο Από',
        'greater_than_equals' => 'Μεγαλύτερο ή Ίσο με',
        'less_than' => 'Λιγότερο Από',
        'less_than_equals' => 'Μικρότερο ή Ίσο με',
        'between' => 'είναι Μεταξύ',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Αντιγραφή',
        'move' => 'Μετακίνηση',
        'donothing' => 'Καμία ενέργεια',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Αποτελέσματα',
    'ERR_SEARCH_INVALID_QUERY' => 'Ένα σφάλμα παρουσιάστηκε κατά την αναζήτηση. Η σύνταξη της αναζήτησης μπορεί να μην είναι έγκυρη.',
    'ERR_SEARCH_NO_RESULTS' => 'Δεν υπάρχουν αποτελέσματα με αυτά τα κριτήρια. Διερύνετε την αναζήτησή σας.',
    'LBL_SEARCH_PERFORMED_IN' => 'Η αναζήτηση πραγματοποιήθηκε σε',
    'LBL_EMAIL_CODE' => 'Κωδικός email:',
    'LBL_SEND' => 'Αποστολή',
    'LBL_SEND_BUTTON_TITLE' => 'Send',
    'LBL_LOGOUT' => 'Έξοδος',
    'LBL_LOGOUT_SUCCESS' => 'Επιτυχής Αποσύνδεση',
    'LBL_LOGGED_OUT_MESSAGE' => 'Έχετε αποσυνδεθεί',
    'LBL_LOGIN_AGAIN' => 'Για να συνδεθείτε ξανά ',
    'LBL_TOUR_NEXT' => 'Επόμενο',
    'LBL_TOUR_SKIP' => 'Μετάβαση',
    'LBL_TOUR_BACK' => 'Προηγούμενο',
    'LBL_TOUR_TAKE_TOUR' => 'Πάρτε την περιοδεία',
    'LBL_MOREDETAIL' => 'Περισσότερες Λεπτομέρειες', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Ευθύγραμμη Επεξεργασία', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'View', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Filter', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Προσθήκη', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Προσθέστε διεύθυνση ηλεκτρονικού ταχυδρομείου', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Απόκρυψη/Εμφάνιση', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Διαγραφή', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Εκκαθάριση', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'vCard', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Remove', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Αφαιρέστε διεύθυνση ηλεκτρονικού ταχυδρομείου', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Επιλογή εξόδου',
    'LBL_ID_FF_INVALID' => 'Ακυρώστε',
    'LBL_ADD' => 'Add', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Λογότυπο Επιχείρησης', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Γέφυρες',
    'LBL_CLOSEINLINE' => 'Close',
    'LBL_VIEWINLINE' => 'View',
    'LBL_INFOINLINE' => 'Πληροφορίες',
    'LBL_PRINT' => 'Εκτύπωση',
    'LBL_HELP' => 'Help',
    'LBL_ID_FF_SELECT' => 'Επιλογή',
    'DEFAULT' => 'Βασική',
    'LBL_SORT' => 'Ταξινόμιση',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Ενεργοποίηση SMPT με SSL ή TLS;',
    'LBL_NO_ACTION' => 'Δεν υπάρχει καμία ενέργεια με αυτό το όνομα: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Δεν υπάρχουν διαθέσιμες ενέργειες.',
    'LBL_NO_DATA' => 'Κανένα Δεδομένο',

    'LBL_ROUTING_FLAGGED' => 'καθορισμός σημαιών',
    'LBL_ROUTING_TO' => 'σε',
    'LBL_ROUTING_TO_ADDRESS' => 'σε διεύθυνση',
    'LBL_ROUTING_WITH_TEMPLATE' => 'μαζί με πρότυπο',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Αυτή η εγγραφή περιέχει τρέχουσες αξίες στα πεδία Διευθύνσεων και στο πεδίο Τηλέφωνο Γραφείου. Για να επανεγγράψετε αυτές τις αξίες με το ακόλουθο Τηλέφωνο Γραφείου και την Διεύθυνση του Λογαριασμού που επιλέξατε, πατήστε το κουμπί "Εντάξει". Για να διατηρήσετε τις τρέχουσες αξίες, πατήστε το κουμπί "Ακύρωση".',
    'LBL_DROP_HERE' => '[Πτώση Εδώ]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Προπληρωμή Προεπιλογών Gmail™',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Όνομα',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Ιδιότητες Διακομιστή Εξερχόμενου Ταχυδρομείου',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'Κωδικός SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'Θύρα SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'Διακομιστής SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'Όνομα Χειριστή SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Default',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Προειδοποίηση: Λείπει το όνομα χειριστή και ο κωδικός πρόσβασης για τον εξερχόμενο λογαριασμό ταχυδρομείου.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Please set an External OAuth Connection.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Warning: A password has not been set.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Προειδοποίηση: Λείπουν διαπιστευτήρια',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Ρύθμιση Λογαριασμών Ταχυδρομείου για να δείτε τα εισερχόμενα μηνύματα από τους λογαριασμούς των email σας.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Παροχή πληροφοριών SMTP διακομιστή ταχυδρομείου για να χρησιμοποιήσετε τα εξερχόμενα email σε Λογαριασμούς Ταχυδρομείου.',
    'ERR_TIMEOUT' => "Forced failure on timeout",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Ολοκληρώθηκε',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Εκκαθάριση',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Προς:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Κοιν:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Κρυφή Κοιν:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'Σε/ Κοινοποίηση/Κρυφή Κοινοποίηση',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'Διευθύνσεις Email',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Filter',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Όνομα',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Δεν Βρέθηκε Διεύθυνση',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Αποθήκευση και Προσθήκη στο Βιβλίο Διευθύνσεων',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Επιλογή Email Παραληπτών',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Βιβλίο Διεύθυνσης',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Προειδοποίηση! Ο εξερχόμενος λογαριασμός που προσπαθείτε να διαγράψετε συνδέεται σε έναν υφιστάμενο εισερχόμενο λογαριασμό. Είστε βέβαιοι ότι θέλετε να συνεχίσετε;',
    'LBL_EMAIL_ADDRESSES' => 'Email Addresses',
    'LBL_EMAIL' => 'Email',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'Διευθύνσεις Email',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'Έχετε επιβεβαιώσει ότι η διεύθυνση e-mail σας έχει εγγραφεί σε: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Αδυναμία επιβεβαίωσης διεύθυνσης e-mail',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Εισαγωγή Email στο SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Ανατεθεισα εργασια',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Επισύναψη',
    'LBL_EMAIL_ATTACHMENT' => 'Επισύναψη',
    'LBL_EMAIL_ATTACHMENTS' => 'Από Τοπικό Σύστημα',
    'LBL_EMAIL_ATTACHMENTS2' => 'Από SuiteCRM Έγγραφα',
    'LBL_EMAIL_ATTACHMENTS3' => 'Επισυνάψεις Πρότυπων',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Αρχείο',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Έγγραφο',
    'LBL_EMAIL_BCC' => 'Κρυφή Κοινοποίηση:',
    'LBL_EMAIL_CANCEL' => 'Άκυρο',
    'LBL_EMAIL_CC' => 'Κοινοποίηση',
    'LBL_EMAIL_CHARSET' => 'Σύνολο Χαρακτήρων',
    'LBL_EMAIL_CHECK' => 'Έλεγχος email',
    'LBL_EMAIL_CHECKING_NEW' => 'Έλεγχος για Νέο Email',
    'LBL_EMAIL_CHECKING_DESC' => 'Ένα λεπτό παρακαλώ... <br><br>Εάν αυτός είναι ο πρώτος έλεγχος για τον λογαριασμό ταχυδρομείου, μπορεί να πάρει κάποιο χρόνο.',
    'LBL_EMAIL_CLOSE' => 'Close',
    'LBL_EMAIL_COFFEE_BREAK' => 'Έλεγχος για Νέο Email. <br><br>Οι μεγάλοι λογαριασμοί ταχυδρομείου μπορούν να πάρουν ένα ιδιαίτερο χρονικό διάστημα.',

    'LBL_EMAIL_COMPOSE' => 'Email',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Παρακαλώ εισάγετε τον παραλήπτη(ες) για αυτό το email.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Το σώμα αυτού του email είναι άδειο. Αποστολή ούτως ή άλλως;',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Αυτό το email δεν έχει θέμα. Αποστολή ούτως ή άλλως;',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(χωρίς θέμα)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Παρακαλώ εισάγετε διαθέσιμη διεύθυνση email στα πεδία Σε, Κοινοποίηση, και Κρυφή Κοινοποίηση',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Απόρριψη αυτού του email;',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Είστε βέβαιοι ότι θέλετε να διαγράψετε αυτήν την υπογραφή;',

    'LBL_EMAIL_SENT_SUCCESS' => 'Έγινε αποστολή μηνύματος',

    'LBL_EMAIL_CREATE_NEW' => '--Δημιουργία Στην Αποθήκευση--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Πολλαπλά ',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Άδειο',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Ημερομηνία Αποστολής από Αποστολέα',
    'LBL_EMAIL_DATE_TODAY' => 'Σήμερα',
    'LBL_EMAIL_DELETE' => 'Διαγραφή',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Διαγραφή επιλεγμένων μηνυμάτων;',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Επιτυχής διαγραφή Email.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Διαγραφή Μηνύματος',
    'LBL_EMAIL_DETAILS' => 'Λεπτομέρειες',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Μόνο η Κύρια Διεύθυνση θα χρησιμοποιηθεί κατά την εργασία με Επαφές.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Άδειος Κάδος Απορριμμάτων',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Διαγραφή εξερχόμενου διακομιστή',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Εκκαθάριση αρχείων cache',
    'LBL_EMAIL_EMPTY_MSG' => 'Δεν υπάρχουν e-mails για εμφάνιση.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Δεν υπάρχουν e-mails για εμφάνιση.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Το όνομα του φακέλου να είναι μοναδικό και όχι κενό. Παρακαλώ δοκιμάστε ξανά.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Δεν μπορείτε να διαγράψετε ένα φάκελο. Ο φάκελος ή τα παιδιά του, έχουν emails ή μια ταχυδρομική θυρίδα που συνδέεται με αυτόν.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Δεν μπορεί να προσδιορίσει το προβλεπόμενο από το φάκελο πλαίσιο. Δοκιμάστε ξανά.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Παρακαλώ ελέγξτε τις ρυθμίσεις σας.',
    'LBL_EMAIL_ERROR_DESC' => 'Ανιχνεύθηκαν λάθη:',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'Δεν έχετε πρόσβαση σε αυτή την περιοχή. Παρακαλώ επικοινωνήστε με τον διαχειριστή του προγράμματος αν πιστεύετε πως πρέπει να έχετε πρόσβαση.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'Τα ονόματα των φακέλων SuiteCRM πρέπει να είναι μοναδικά.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Παρακαλώ εισάγετε μερικά κριτήρια αναζήτησης.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Παρουσιάστηκε λάθος',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Το μήνυμα Αφαιρέθηκε από τον Διακομιστή',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Είτε μήνυμα που Αφαιρείται από τον διακομιστή είτε που κινείται προς έναν διαφορετικό φάκελο',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Η σύνδεση στον διακομιστή απέτυχε. Παρακαλώ επικοινωνήστε με τον Διαχειριστή σας',
    'LBL_EMAIL_ERROR_MOVE' => 'Η μετακίνηση του email μεταξύ των διακομιστών ή/και των λογαριασμών ταχυδρομείου δεν υποστηρίζεται αυτή τη στιγμή.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Λάθος Μετακίνησης',
    'LBL_EMAIL_ERROR_NAME' => 'Υποχρεωτικό όνομα.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Από τη διεύθυνση απαιτείται. Παρακαλώ εισάγετε μια έγκυρη διεύθυνση email.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Παρακαλώ παρέχετε ένα αρχείο.',
    'LBL_EMAIL_ERROR_SERVER' => 'Απαιτείται η διεύθυνση ταχυδρομείου του διακομιστή.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Ο λογαριασμός ταχυδρομείου μπορεί να μην έχει αποθηκευτεί.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Ένα λάθος έχει εμφανιστεί κατά την επικοινωνία με τον διακομιστή του ταχυδρομείου.',
    'LBL_EMAIL_ERROR_USER' => 'Υποχρεωτικό όνομα σύνδεσης.',
    'LBL_EMAIL_ERROR_PORT' => 'Υποχρεωτική η θύρα ταχυδρομείου του διακομιστή.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'Υποχρεωτικό πρωτόκολλο του διακομιστή.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Υποχρεωτικός ο Ελεγχόμενος Φάκελος.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Υποχρεωτικός ο Φάκελος Απορριμμάτων.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Η πληροφορία δεν είναι διαθέσιμη',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Δεν έχει προσδιοριστεί εξερχόμενος διακομιστής ταχυδρομείου.',
    'LBL_EMAIL_ERROR_SENDING' => 'Σφάλμα αποστολής Email. Επικοινωνήστε με το διαχειριστή σας για βοήθεια.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Φάκελοι',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Add',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Προσθήκη Νέου Φακέλου',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Μετονομασία Φακέλου',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Αποθήκευση',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Προσθήκη του Φακέλου σε',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Αυτός ο φάκελος δεν μπορεί να αλλάξει',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Είστε βέβαιοι ότι θέλετε να διαγράψετε αυτόν τον φάκελο; Αυτή η διαδικασία δεν μπορεί να αναστραφεί. Οι διαγραφές φακέλων θα πέσουν σε όλους τους αλληλένδετους φακέλους.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Νέο Όνομα Φακέλου',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Παρακαλώ επιλέξτε ένα φάκελο πριν από την εκτέλεση αυτής της δράσης.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Διαχείριση Φακέλων',

    'LBL_EMAIL_FORWARD' => 'Προώθηση',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Έγινε λήψη [[count]] από [[total]] emails',
    'LBL_EMAIL_FROM' => 'Από',
    'LBL_EMAIL_GROUP' => 'γκρουπ',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Γκρουπ',
    'LBL_EMAIL_HOME_FOLDER' => 'Αρχή',
    'LBL_EMAIL_IE_DELETE' => 'Διαγραφή Λογαριασμού Ταχυδρομείου',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Διαγραφή υπογραφής',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Είστε βέβαιοι ότι θέλετε να διαγράψετε αυτόν τον λογαριασμό ταχυδρομείου;',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Επιτυχής διαγραφή',
    'LBL_EMAIL_IE_SAVE' => 'Αποθήκευση Πληροφορίας Λογαριασμού Ταχυδρομείου',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Εισαγωγή Email',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Εισαγωγή στο SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Ρυθμίσεις Εισαγωγής',
    'LBL_EMAIL_INVALID' => 'Διαθέσιμη',
    'LBL_EMAIL_LOADING' => 'Φόρτωση ......',
    'LBL_EMAIL_MARK' => 'Σημειωμένο',
    'LBL_EMAIL_MARK_FLAGGED' => 'Με Σημαία',
    'LBL_EMAIL_MARK_READ' => 'Ως Αναγνωσμένο',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'Χωρίς Σημαία',
    'LBL_EMAIL_MARK_UNREAD' => 'Ως Μη Αναγνωσμένο',
    'LBL_EMAIL_ASSIGN_TO' => 'Ανατέθηκε Σε',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Δημιουργία Φακέλου',
    'LBL_EMAIL_MENU_COMPOSE' => 'Σύνταξη Email σε',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Διαγραφή Φακέλου',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Άδειος Κάδος Απορριμμάτων',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Συγχρονισμός',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Εκκαθάριση αρχείων cache',
    'LBL_EMAIL_MENU_REMOVE' => 'Remove',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Rename Folder',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Μετονομασία Φακέλου',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Παρακαλώ κάντε μια επιλογή πριν δοκιμάσετε αυτή τη λειτουργία.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Δημιουργία Φακέλου (απομακρυσμένα ή στο SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Διαγραφή Φακέλου (απομακρυσμένα ή στο SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Σβήνει όλους τους φακέλους Απορριμμάτων για τους λογαριασμούς ταχυδρομείου σας',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Σημειώστε αυτό το email(s) ως αναγνωσμένο',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Σημειώστε αυτό το email(s) χωρίς σημαία',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Μετονομασία Φακέλου (απομακρυσμένα ή στο SuiteCRM)',

    'LBL_EMAIL_MESSAGES' => 'μηνύματα',

    'LBL_EMAIL_ML_NAME' => 'Όνομα Λίστας',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Επιλογή Λίστας Διευθύνσεων',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Διαθέσιμη Λίστα Διευθύνσεων',

    'LBL_EMAIL_MULTISELECT' => '<b>Ctrl-Click</b> για να επιλέξετε πολλαπλές<br />(οι χρήστες Mac χρησιμοποιούν <b>CMD-Click</b>)',

    'LBL_EMAIL_NO' => 'κανένα',
    'LBL_EMAIL_NOT_SENT' => 'Το σύστημα δεν είναι ικανό να επεξεργαστεί το αίτημα σας. Παρακαλώ επικοινωνήστε με τον Διαχειριστή του συστήματος.',

    'LBL_EMAIL_OK' => 'Εντάξει',
    'LBL_EMAIL_ONE_MOMENT' => 'Μια στιγμή παρακαλώ...',
    'LBL_EMAIL_OPEN_ALL' => 'Άνοιγμα Πολλαπλών Μηνυμάτων',
    'LBL_EMAIL_OPTIONS' => 'Επιλογές',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Γρήγορη Σύνταξη Email',
    'LBL_EMAIL_OPT_OUT' => 'Αποχωρημένο Email',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Αποχωρημένο και Άκυρο Email',
    'LBL_EMAIL_PERFORMING_TASK' => 'Εκτέλεση Εργασίας',
    'LBL_EMAIL_PRIMARY' => 'Βασική Διεύθυνση Email',
    'LBL_EMAIL_PRINT' => 'Εκτύπωση',

    'LBL_EMAIL_QC_BUGS' => 'Σφάλμα Σημ. Εντοπισμού',
    'LBL_EMAIL_QC_CASES' => 'Υπόθεση',
    'LBL_EMAIL_QC_LEADS' => 'Δυνητικός Πελάτης',
    'LBL_EMAIL_QC_CONTACTS' => 'Επαφή',
    'LBL_EMAIL_QC_TASKS' => 'Task',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Ευκαιρία',
    'LBL_EMAIL_QUICK_CREATE' => 'Γρήγορη δημιουργία',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Επαναδόμηση Φακέλων',
    'LBL_EMAIL_RELATE_TO' => 'Αφορά',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Προβολή Σχέσεων',
    'LBL_EMAIL_RECORD' => 'Εγγραφή Email',
    'LBL_EMAIL_REMOVE' => 'Remove',
    'LBL_EMAIL_REPLY' => 'Απάντηση',
    'LBL_EMAIL_REPLY_ALL' => 'Απάντηση σε όλους',
    'LBL_EMAIL_REPLY_TO' => 'Απάντηση-σε',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Ανάκτηση Μηνύματος',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Ανάκτηση Εγγραφής Email',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Παρακαλώ επιλέξτε μόνο μία εγγραφή email',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Επιστροφή στην Προηγούμενη Ενότητα;',
    'LBL_EMAIL_REVERT' => 'Επαναφορά',
    'LBL_EMAIL_RELATE_EMAIL' => 'Σχετικό Email',

    'LBL_EMAIL_RULES_TITLE' => 'Διαχείριση Κανόνα',

    'LBL_EMAIL_SAVE' => 'Save',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Αποθήκευση και Απάντηση',
    'LBL_EMAIL_SAVE_DRAFT' => 'Αποθήκευση Πρόχειρου',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Από Ημερομηνία',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Μέχρι Ημερομηνία',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Δεν βρέθηκαν αποτελέσματα να ταιριάζουν με τα κριτήρια αναζήτησης σας.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Αναζήτηση Αποτελεσμάτων',

    'LBL_EMAIL_SELECT' => 'Select',

    'LBL_EMAIL_SEND' => 'Send',
    'LBL_EMAIL_SENDING_EMAIL' => 'Αποστολή Email',

    'LBL_EMAIL_SETTINGS' => 'Ρυθμίσεις',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Ρυθμίσεις Email',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Λογαριασμοί Mail',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Εκκαθάριση Φόρμας',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Έλεγχος για Νέο Ταχυδρομείο',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Από Διεύθυνση',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Διεύθυνση Email Για Δοκιμή Ειδοποίησης:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Όνομα Από',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Απάντηση σε Διεύθυνση',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Συγχρονισμός Όλων των Λογαριασμών Ταχυδρομείου',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Ένα μήνυμα email εστάλη στην καθορισμένη διεύθυνση email χρησιμοποιώντας τις ρυθμίσεις που παρέχει το εξερχόμενα ταχυδρομείο. Παρακαλώ ελέγξτε αν το email ελήφθη για να βεβαιωθείτε ότι οι ρυθμίσεις είναι σωστές.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'Δείτε το πλήρες αρχείο καταγραφής SMTP',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Εκτέλεση πλήρη συγχρονισμού;/Μεγάλος λογαριασμός ηλεκτρονικού ταχυδρομείου μπορεί να διαρκέσει μερικά λεπτά.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Πατήστε το κλειδί Shift ή το κλειδί Ctrl για να επιλέξετε πολλαπλούς φακέλους.',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Γενικά',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Δημιουργία Φακέλων Γκρουπ',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Επεξεργασία Φακέλου Γκρουπ',

    'LBL_EMAIL_SETTINGS_NAME' => 'Όνομα Λογαριασμού Email:',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Επιλέξτε τον αριθμό των μηνυμάτων emails ανά σελίδα στα Εισερχόμενα. Αυτή η ρύθμιση ενδέχεται να απαιτεί ανανέωση της σελίδας, ώστε να τεθεί σε ισχύ.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Ανάκτηση Λογαριαμού Ταχυδρομείου',
    'LBL_EMAIL_SETTINGS_SAVED' => 'Οι ρυθμίσεις σας έχουν αποθηκευτεί.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Αποστολή Μόνο Απλών Κειμένων Emails',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Emails ανά Σελίδα',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Οπτικές Ρυθμίσεις',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Προτιμήσεις',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Διαθέσιμοι Φάκελοι Χειριστών',
    'LBL_EMAIL_ERROR_PREPEND' => 'Ένα σφάλμα email παρουσιάστηκε:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'Ο Εξερχόμενος διακομιστής ταχυδρομείου που έχει επιλεγεί για το λογαριασμό ηλεκτρονικού ταχυδρομείου που χρησιμοποιείτε είναι άκυρος. Ελέγξτε τις ρυθμίσεις ή επιλέξτε έναν διαφορετικό διακομιστή ταχυδρομείου για το λογαριασμό ηλεκτρονικού ταχυδρομείου.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Ο Εξερχόμενος διακομιστής ταχυδρομείου δεν έχει ρυθμιστεί να στείλει email. Παρακαλούμε να ρυθμίσετε τις παραμέτρους ενός διακομιστή εξερχόμενου ταχυδρομείου ή επιλέξτε ένα διακομιστή εξερχόμενου ταχυδρομείου για το λογαριασμό ηλεκτρονικού ταχυδρομείου που χρησιμοποιείτε στις Ρυθμίσεις >> Λογαριασμός Ταχυδρομείου.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Προεπιλεγμένη υπογραφή',
    'LBL_EMAIL_SIGNATURES' => 'Υπογραφές',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo! Mail',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Άλλο:',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Απομακρυσμένοι Φάκελοι ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[ SuiteCRM Φάκελοι ]',
    'LBL_EMAIL_SUBJECT' => 'Θέμα',
    'LBL_EMAIL_SUCCESS' => 'Επιτυχία',
    'LBL_EMAIL_SUITE_FOLDER' => 'Φάκελος SuiteCRM',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Σώμα Προτύπου Email είναι άδειο.',
    'LBL_EMAIL_TEMPLATES' => 'Πρότυπα',
    'LBL_EMAIL_TO' => 'Προς',
    'LBL_EMAIL_VIEW' => 'View',
    'LBL_EMAIL_VIEW_HEADERS' => 'Εμφάνιση Επικεφαλίδων',
    'LBL_EMAIL_VIEW_RAW' => 'Εμφάνιση Ακατέργαστου Email',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Αυτό το χαρακτηριστικό δεν υποστηρίζεται όταν χρησιμοποιείται με POP3.',
    'LBL_DEFAULT_LINK_TEXT' => 'Προεπιλογή κείμενο συνδέσμου.',
    'LBL_EMAIL_YES' => 'Ναί',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Αποστολή Δοκιμαστικού Email',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Απεστάλη Δοκιμαστικό Email',
    'LBL_EMAIL_MESSAGE_NO' => 'Όχι Μήνυμα',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Επιτυχής Εισαγωγή',
    'LBL_EMAIL_IMPORT_FAIL' => 'Η εισαγωγή απέτυχε, επειδή είτε το μήνυμα έχει ήδη εισαχθεί ή διαγραφεί από το διακομιστή',

    'LBL_LINK_NONE' => 'Κανένα',
    'LBL_LINK_ALL' => 'Όλα',
    'LBL_LINK_RECORDS' => 'Εγγραφές',
    'LBL_LINK_SELECT' => 'Select',
    'LBL_LINK_ACTIONS' => 'ΕΝΕΡΓΕΙΕΣ',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Επιβεβαίωση:',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Θέλετε να κλείσετε αυτήν την #ενότητα#;',
    'LBL_INVALID_FILE_EXTENSION' => 'Διαθέσιμη Επέκταση Αρχείου',

    'ERR_AJAX_LOAD' => 'Ένα λάθος έχει εμφανιστεί.',
    'ERR_AJAX_LOAD_FAILURE' => 'Υπήρξε λάθος κατά την επεξεργασία του αιτήματός σας, δοκιμάστε ξανά αργότερα.',
    'ERR_AJAX_LOAD_FOOTER' => 'Αν αυτό το σφάλμα επιμένει, παρακαλούμε να απενεργοποιήσετε τον διαχειριστή Ajax για αυτήν την ενότητα',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'Η υποδιαστολή δεν μπορεί να χρησιμοποιεί τον ίδιο χαρακτήρα ως διαχωριστικό χιλιάδων. Παρακαλώ αλλάξτε τις αξίες.',
    'ERR_DELETE_RECORD' => 'Απαιτείται αριθμός εγγραφής για τη διαγραφή της επαφής.',
    'ERR_EXPORT_DISABLED' => 'Δεν επιτρέπεται εξαγωγή δεδομένων.',
    'ERR_EXPORT_TYPE' => 'Λάθος κατά την εξαγωγή δεδομένων.',
    'ERR_INVALID_EMAIL_ADDRESS' => 'άκυρη διεύθυνση email.',
    'ERR_INVALID_FILE_REFERENCE' => 'Άκυρη Αναφορά Αρχείου',
    'ERR_NO_HEADER_ID' => 'Αυτο το χαρακτηριστικό δεν είναι διαθέσιμο σε αυτό το θέμα.',
    'ERR_NOT_ADMIN' => 'Μη εξουσιοδοτημένη πρόσβαση στη διαχείριση.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'Δεν επιτρέπεται η πρόσβαση σε αυτή τη σελίδα. Παρακαλώ επικοινωνήστε με το διαχειριστή.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'Δεν επιτρέπεται η πρόσβαση σε αυτή τη σελίδα. Ανακατεύθυνση στην Αρχική Σελίδα...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Λείπει υποχρεωτικό πεδίο:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Άκυρο υποχρεωτικό πεδίο:',
    'ERR_INVALID_VALUE' => 'Άκυρη Αξία:',
    'ERR_NO_SUCH_FILE' => 'Το αρχείο δεν υπάρχει στο σύστημα',
    'ERR_NO_SINGLE_QUOTE' => 'Τα απλά εισαγωγικά δεν μπορούν να χρησιμοποιηθούν για ',
    'ERR_NOTHING_SELECTED' => 'Παρακαλώ κάντε μια επιλογή πριν προχωρήσετε.',
    'ERR_SELF_REPORTING' => 'Ο χειριστής δεν μπορεί να υποβάλει αναφορά στον εαυτό του.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Καμία αντιστοιχία για το πεδίο:',
    'ERR_SQS_NO_MATCH' => 'Καμία Αντιστοιχία',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Παρακαλώ καθορίστε "κλειδί" ευρετηρίου στην ιδιότητα displayParams για τον προορισμό Μετα-Δεδομένων',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Λάθος: Το Όνομα του Rortal είναι ανατεθειμένο σε άλλη επαφή.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Η αξία του πεδίου δεν είναι συμβατή με την ακριβής αξία',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Παρουσιάστηκε σφάλμα όταν προσπαθήσατε να αποθηκεύσετε τον εξωτερικό λογαριασμό.',
    'ERR_NO_DB' => 'Δεν μπόρεσε να συνδεθεί με την βάση δεδομένων. Παρακαλώ ανατρέξτε  για λεπτόμερειες στο suitecrm.log.',
    'ERR_DB_FAIL' => 'Αποτυχία Βάσης Δεδομένων. Παρακαλώ ανατρέξτε για λεπτομέρειες στο suitecrm.log.',
    'ERR_DB_VERSION' => 'SuiteCRM {0} Τα Αρχεία Μπορούν να Χρησιμοποιηθούν Μόνο με SuiteCRM {1}Βάση Δεδομένων.',

    'LBL_ACCOUNT' => 'Λογαριασμό',
    'LBL_ACCOUNTS' => 'Λογαριασμοί',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activities',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Προβολή Περίληψης',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'Προβολή Περίληψης',
    'LBL_ADD_BUTTON' => 'Add',
    'LBL_ADD_DOCUMENT' => 'Προσθήκη Εγγράφου',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Προσθήκη σε λίστα στόχων',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Πρόσθεση Επαφών στην Λίστα Στόχων',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Πατήστε για Κλείσιμο',
    'LBL_ADDITIONAL_DETAILS' => 'Πρόσθετες Λεπτομέρειες',
    'LBL_ADMIN' => 'Διαχειριστής',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Αρχειοθέτηση',
    'LBL_ASSIGNED_TO_USER' => 'Ανατέθηκε σε Χειριστή',
    'LBL_ASSIGNED_TO' => 'Ανατέθηκε σε:',
    'LBL_BACK' => 'Πίσω',
    'LBL_BILLING_ADDRESS' => 'Διεύθυνση Χρέωσης',
    'LBL_QUICK_CREATE' => 'Δημιουργία ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Ανοιχτού Κώδικα CRM',
    'LBL_BUGS' => 'Σφάλμα Σημείου Εντοπισμού',
    'LBL_BY' => 'από',
    'LBL_CALLS' => 'Τηλεφωνικές Κλήσεις',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Αποστολή Emails Εκστρατείας από Ουρά Αναμονής',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Υποβολή',
    'LBL_CASE' => 'Υπόθεση',
    'LBL_CASES' => 'Υποθέσεις',
    'LBL_CHANGE_PASSWORD' => 'Αλλαγή Κωδικού Πρόσβασης',
    'LBL_CHARSET' => 'Windows-1253',
    'LBL_CHARTS' => 'Charts',
    'LBL_QUICK_CHARTS' => 'Γρήγορα Γραφήματα',
    'LBL_QUICK_HISTORY' => 'Χρονοδιάγραμμα',
    'LBL_CHECKALL' => 'Επιλογή Όλων',
    'LBL_CITY' => 'City',
    'LBL_CLEAR_BUTTON_LABEL' => 'Εκκαθάριση',
    'LBL_CLEAR_BUTTON_TITLE' => 'Εκκαθάριση',
    'LBL_CLEARALL' => 'Εκκαθάριση Όλων',
    'LBL_CLOSE_BUTTON_TITLE' => 'Close',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Κλείσιμο και Δημιουργία Νέου',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Κλείσιμο και Δημιουργία Νέου',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Ανοιχτά Αντικείμενα',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Σύνταξη email',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Σύνταξη Email',
    'LBL_SEARCH_DROPDOWN_YES' => 'Ναί',
    'LBL_SEARCH_DROPDOWN_NO' => 'κανένα',
    'LBL_CONTACT_LIST' => 'Λϊστα Επαφών',
    'LBL_CONTACT' => 'Επαφή',
    'LBL_CONTACTS' => 'Contacts',
    'LBL_CONTRACT' => 'Contract',
    'LBL_CONTRACTS' => 'Συμβάσεις',
    'LBL_COUNTRY' => 'Χώρα',
    'LBL_CREATE_BUTTON_LABEL' => 'Δημιουργία',
    'LBL_CREATED_BY_USER' => 'Δημιουργήθηκε από Χειριστή',
    'LBL_CREATED_BY' => 'Δημιουργήθηκε Από',
    'LBL_CREATED_USER' => 'Δημιουργήθηκε από Χειριστή',
    'LBL_CREATED' => 'Δημιουργήθηκε από',
    'LBL_CURRENT_USER_FILTER' => 'Τα αντικείμενα μου',
    'LBL_CURRENCY' => 'Νόμισμα',
    'LBL_DOCUMENTS' => 'Documents',
    'LBL_DATE_ENTERED' => 'Ημερομηνία Δημιουργίας:',
    'LBL_DATE_MODIFIED' => 'Ημερομηνία Τροποποίησης:',
    'LBL_EDIT_BUTTON' => 'Επεξεργασία',
    'LBL_DUPLICATE_BUTTON' => 'Αντίγραφο',
    'LBL_DELETE_BUTTON' => 'Διαγραφή',
    'LBL_DELETE' => 'Διαγραφή',
    'LBL_DELETED' => 'Διαγράφηκε',
    'LBL_LIMIT' => 'Limit: ',
    'LBL_DIRECT_REPORTS' => 'Απευθείας αναφορές',
    'LBL_DONE_BUTTON_LABEL' => 'Ολοκληρώθηκε',
    'LBL_DONE_BUTTON_TITLE' => 'Ολοκληρώθηκε',
    'LBL_FAVORITES' => 'Αγαπημένα',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'Παρακαλώ επιλέξτε ένα αρχείο vCard',
    'LBL_EMPTY_REQUIRED_VCARD' => 'Η vCard δεν έχει όλα τα απαιτούμενα πεδία για αυτή την ενότητα. Παρακαλώ ελέγξτε το suitecrm.log για πληροφορίες.',
    'LBL_VCARD_ERROR_FILESIZE' => 'Το αρχείο υπερβαίνει το όριο μεγέθους 30000 bytes που καθορίστηκε στην φόρμα της σελίδας.',
    'LBL_VCARD_ERROR_DEFAULT' => 'Υπήρξε σφάλμα κατά την εισαγωγή του αρχείου vCard. Παρακαλώ ελέγξτε το suitecrm.log για πληροφορίες.',
    'LBL_IMPORT_VCARD' => 'Εισαγωγή vCard:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Εισαγωγή vCard',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Import vCard',
    'LBL_VIEW_BUTTON' => 'View',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Email σε PDF',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'Email σε PDF',
    'LBL_EMAILS' => 'Emails',
    'LBL_EMPLOYEES' => 'Eργαζόμενοι',
    'LBL_ENTER_DATE' => 'Εισάγετε ημ/νία',
    'LBL_EXPORT' => 'Εξαγωγή',
    'LBL_FAVORITES_FILTER' => 'Τα Αγαπημένα μου',
    'LBL_GO_BUTTON_LABEL' => 'Πηγαίνετε',
    'LBL_HIDE' => 'Απόκρυψη',
    'LBL_HISTORY' => 'History',
    'LBL_NEW' => 'Νέος',
    'LBL_ID' => 'Ταυτότητα',
    'LBL_IMPORT' => 'Εισαγωγή',
    'LBL_IMPORT_STARTED' => 'Έναρξη Εισαγωγής:',
    'LBL_LAST_VIEWED' => 'Τελευταία Προβολή',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Δυνητικοί Πελάτες',
    'LBL_LESS' => 'λιγότερο',
    'LBL_CAMPAIGN' => 'Εκστρατεία:',
    'LBL_CAMPAIGNS' => 'Εκστρατείες',
    'LBL_CAMPAIGNLOG' => 'Σύνδεση Εκστρατείας',
    'LBL_CAMPAIGN_CONTACT' => 'Εκστρατείες',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'Κανένας',
    'LBL_CAMPAIGN_CHARTS' => 'Campaign Charts',
    'LBL_EMAIL_MARKETING_CHARTS' => 'Email Marketing Charts',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Ουρά Αναμονής Μηνύματος',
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
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'Πατήστε στον σύνδεσμο-thru',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'Προβολή Μηνυμάτων',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Αποχωρημένο',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Δημιουργία Δυνητικών Πελατών',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Δυνητικοί Πελάτες',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Ευκαιρίες',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Δημιουργία Επαφών',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'Θέμα:',
    'LBL_FOUND_IN_RELEASE' => 'Βρέθηκε στην Αναβάθμιση',
    'LBL_FIXED_IN_RELEASE' => 'Επιδιόρθωση στην Αναβάθμιση',
    'LBL_IN_EVERYWHERE' => 'In Everywhere',
    'LBL_LIST_ACCOUNT_NAME' => 'Όνομα Λογαριασμού',
    'LBL_LIST_ASSIGNED_USER' => 'Χειριστής',
    'LBL_LIST_CONTACT_NAME' => 'Όνομα Επαφής',
    'LBL_LIST_CONTACT_ROLE' => 'Ρόλος Επαφής',
    'LBL_LIST_DATE_ENTERED' => 'Ημ/νία καταχώρησης',
    'LBL_LIST_EMAIL' => 'Email',
    'LBL_LIST_NAME' => 'Όνομα',
    'LBL_LIST_OF' => 'από',
    'LBL_LIST_PHONE' => 'Τηλέφωνο',
    'LBL_LIST_RELATED_TO' => 'Σχετικά με',
    'LBL_LIST_USER_NAME' => 'Όνομα Χειριστή',
    'LBL_LISTVIEW_NO_SELECTED' => 'Παρακαλώ επιλέξτε τουλάχιστον 1 εγγραφή για να προχωρήσετε.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Παρακαλώ επιλέξτε τουλάχιστον 2 εγγραφές για να προχωρήσετε.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Επιλεγμένες Εγγραφές',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Επιλεγμένα:',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'John',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Doe',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Δρ.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'Συνθηματικός Κώδικας',
    'LBL_COPY' => 'Copy',
    'LBL_CANCEL' => 'Ακύρωση',
    'LBL_CONFIRM' => 'Επιβεβαίωση:',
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
    'LBL_VERIFY' => 'Επαλήθευση',
    'LBL_RESEND' => 'Αποστολή ξανά',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Λάθος κατά την ανάκτηση εγγραφής. Αυτή η εγγραφή μπορεί να διαγράφηκε ή ίσως δεν επιτρέπεται να την δείτε.',
    'LBL_PROFILE' => 'Προφίλ',
    'LBL_PROFILE_EDIT' => 'Edit Profile',
    'LBL_MAILMERGE' => 'Συγχώνευση Ταχυδρομείου',
    'LBL_MASS_UPDATE' => 'Μαζική ενημέρωση',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Δεν υπάρχουν διαθέσιμα πεδία για τη λειτουργία Μαζικής Ενημέρωσης',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Αποχωρημένο Βασικό Email',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Εγγραφή με κύριο e-mail',
    'LBL_MEETINGS' => 'Meetings',
    'LBL_MEETING_GO_BACK' => 'Επιστροφή στην συνάντηση',
    'LBL_MEMBERS' => 'Μέλη',
    'LBL_MEMBER_OF' => 'Μέλως των',
    'LBL_MODIFIED_BY_USER' => 'Τροποποιήθηκε από Χειριστή',
    'LBL_MODIFIED_USER' => 'Τροποποιήθηκε από Χειριστή',
    'LBL_MODIFIED' => 'Τροποποιήθηκε από',
    'LBL_MODIFIED_NAME' => 'Τροποποιήθηκε Από',
    'LBL_MORE' => 'Περισσότερα',
    'LBL_MY_ACCOUNT' => 'Ρυθμίσεις Μου',
    'LBL_NAME' => 'Όνομα',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Δημιουργία',
    'LBL_NEW_BUTTON_TITLE' => 'Δημιουργία Στόχου',
    'LBL_EDIT' => 'Επεξεργασία',
    'LBL_NEXT_BUTTON_LABEL' => 'Επόμενη',
    'LBL_NONE' => '-κανένα-',
    'LBL_NOTES' => 'Σημειώσεις:',
    'LBL_OPPORTUNITIES' => 'Ευκαιρίες',
    'LBL_OPPORTUNITY_NAME' => 'Όνομα ευκαιρίας πώλησης',
    'LBL_OPPORTUNITY' => 'Ευκαιρία',
    'LBL_OR' => 'Ή',
    'LBL_PANEL_OVERVIEW' => 'Επισκόπηση',
    'LBL_PANEL_ASSIGNMENT' => 'ΑΛΛΟ',
    'LBL_PANEL_ADVANCED' => 'ΠΕΡΙΣΣΟΤΕΡΕΣ ΠΛΗΡΟΦΟΡΙΕΣ',
    'LBL_PARENT_TYPE' => 'Τύπος αρχικού',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Τ.Κ:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Πόλη Κύριας Διεύθυνσης:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Κύρια Διεύθυνση, Χώρα:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'ΤΚ Κύριας Διεύθυνσης:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Περιοχή Κύριας Διεύθυνσης:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Κύρια Διεύθυνση, Οδός 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Κύρια Διεύθυνση, Οδός 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Οδός Κύριας Διεύθυνσης:',
    'LBL_PRIMARY_ADDRESS' => 'Διεύθυνση Κύριας Διεύθυνσης:',

    'LBL_PROSPECTS' => 'Προοπτικές',
    'LBL_PRODUCTS' => 'Προϊόντα',
    'LBL_PROJECT_TASKS' => 'Εργασίες Έργων',
    'LBL_PROJECTS' => 'Projects',
    'LBL_QUOTES' => 'Προσφορές',

    'LBL_RELATED' => 'Συσχετισμός',
    'LBL_RELATED_RECORDS' => 'Σχετικές Εγγραφές',
    'LBL_REMOVE' => 'Remove',
    'LBL_REPORTS_TO' => 'Αναφέρεται σε',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Υποδεικνύει υποχρεωτικό πεδίο',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Ολοκληρώθηκε',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Πλήρης Φόρμα',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Πλήρης Φόρμα',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Αποθήκευση και Δημιουργία Νέας',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Αποθήκευση και Δημιουργία Νέας',
    'LBL_SAVE_OBJECT' => 'Αποθήκευση {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Αναζήτηση',
    'LBL_SEARCH_BUTTON_TITLE' => 'Search',
    'LBL_FILTER' => 'Filter',
    'LBL_CLEAR_FILTER' => 'Clear Filter',
    'LBL_FILTER_MODULES' => 'Filter Modules',
    'LBL_SEARCH' => 'Search',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'περισσότερα',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'άκυρη μορφή αρχείου, μόνο αρχείο εικόνας μπορεί να φορτωθεί.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Select',
    'LBL_SELECT_BUTTON_TITLE' => 'Select',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Ξεφύλλισμα Εγγράφων',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Ξεφύλλισμα Εγγράφων',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Επιλογή Επαφής',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Επιλογή Επαφής',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'Επιλογή από Αναφορές',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Επιλογή Αναφορών',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Επιλογή Χειριστή',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Επιλογή Χειριστή',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Καθαρισμός επιλογής',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Καθαρισμός επιλογής',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Καθαρισμός επιλογής',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Καθαρισμός επιλογής',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Επιλογή Αρχείου',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Επιλογή Αρχείου',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Καθαρισμός Αρχείου',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Καθαρισμός Αρχείου',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Επιλογή Χειριστή',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Επιλογή Χειριστή',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Εκκαθάριση Χειριστή',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Εκκαθάριση Χειριστή',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Επιλέξτε λογαριασμό',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Select Account',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Καθαρισμός Λογαριασμού',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Καθαρισμός Λογαριασμού',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Επιλογή Καμπάνιας',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Επιλογή Καμπάνιας',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Καθαρισμός Καμπάνιας',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Καθαρισμός Καμπάνιας',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Επιλογή Επαφής',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Επιλογή Επαφής',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Καθαρισμός Επαφής',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Καθαρισμός Επαφής',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Επιλογή Ομάδας',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Επιλογή Ομάδας',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Καθαρισμός Ομάδας',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Καθαρισμός Ομάδας',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Πόροι χρησιμοποιούνται για την κατασκευή αυτής της σελίδας (ερωτήματα, πεδία)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'δευτερόλεπτα.',
    'LBL_SERVER_RESPONSE_TIME' => 'Χρόνος Απόκρισης διακομιστή:',
    'LBL_SERVER_MEMORY_BYTES' => 'bytes',
    'LBL_SERVER_MEMORY_USAGE' => 'Χρήση Μνήμης Διακομιστή: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Χρήση: - ενότητα: {0} - δράση: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Χρήση Διακομιστή Μνήμης Peak: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Διεύθυνση Αποστολής',
    'LBL_SHOW' => 'Εμφάνιση',
    'LBL_STATE' => 'State:',
    'LBL_STATUS_UPDATED' => 'Η Κατάσταση σας για αυτό το συμβάν έχει ενημερωθεί!',
    'LBL_STATUS' => 'Κατάσταση',
    'LBL_STREET' => 'Οδός',
    'LBL_SUBJECT' => 'Subject',

    'LBL_INBOUNDEMAIL_ID' => 'Ταυτότητα Εισερχόμενου Email',

    'LBL_ALL_SCHEDULERS' => 'All Schedulers',
    'LBL_LEGACY_SCHEDULERS' => 'Legacy Schedulers',
    'LBL_SCHEDULERS' => 'Προγραμματισμένες Εργασίες',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Running Legacy Schedulers',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Legacy Schedulers run successfully!',
    'LBL_RUN_SCHEDULERS' => 'Running Schedulers',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Not all Schedulers were successful. See Logs.',
    'LBL_PASSED' => 'Passed',
    'LBL_FAILED' => 'Failed',

    'LBL_SCENARIO_SALES' => 'Sales',
    'LBL_SCENARIO_MARKETING' => 'Μάρκετινγκ',
    'LBL_SCENARIO_FINANCE' => 'Finance',
    'LBL_SCENARIO_SERVICE' => 'Υπηρεσία',
    'LBL_SCENARIO_PROJECT' => 'Διαχείριση Έργου',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Το σενάριο αυτό διευκολύνει τη διαχείριση των στοιχείων πωλήσεων',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Το σενάριο αυτό διευκολύνει τη διαχείριση των στοιχείων μάρκετινγκ',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Το σενάριο αυτό διευκολύνει τη διαχείριση των οικονομικών στοιχείων',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Το σενάριο αυτό διευκολύνει τη διαχείριση των υπηρεσιακών στοιχείων',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Το σενάριο αυτό διευκολύνει τη διαχείριση των στοιχείων έργων',

    'LBL_SYNC' => 'Συγχρονισμό',
    'LBL_TABGROUP_ALL' => 'Όλα',
    'LBL_TABGROUP_ACTIVITIES' => 'Activities',
    'LBL_TABGROUP_COLLABORATION' => 'Συνεργασία',
    'LBL_TABGROUP_MARKETING' => 'Μάρκετινγκ',
    'LBL_TABGROUP_OTHER' => 'Άλλο',
    'LBL_TABGROUP_SALES' => 'Sales',
    'LBL_TABGROUP_SUPPORT' => 'Υποστήριξη',
    'LBL_TASKS' => 'Εργασίες',
    'LBL_THOUSANDS_SYMBOL' => 'K',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Αρχειοθέτηση Email',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Αρχειοθέτηση Email',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Ακύρωση Διαγραφής',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Ακύρωση Διαγραφής',
    'LBL_UNDELETE_BUTTON' => 'Ακύρωση Διαγραφής',
    'LBL_UNDELETE' => 'Ακύρωση Διαγραφής',
    'LBL_UNSYNC' => 'Ακύρωση Συγχρονισμού',
    'LBL_UPDATE' => 'Ενημέρωση',
    'LBL_USER_LIST' => 'Κατάλογος χρηστών',
    'LBL_USERS' => 'Χειριστές',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Έλεγχος για υπάρχουσα καταχώρηση email...',
    'LBL_VERIFY_PORTAL_NAME' => 'Έλεγχος για υπάρχουσα καταχώρηση ονόματος portal...',
    'LBL_VIEW_IMAGE' => 'προβολή',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Failed to create portal user',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Created portal user',

    'LNK_ABOUT' => 'Σχετικά',
    'LNK_ADVANCED_FILTER' => 'Σύνθετη Αναζήτηση',
    'LNK_BASIC_FILTER' => 'Γρήγορη Αναζήτηση',
    'LBL_ADVANCED_SEARCH' => 'Σύνθετη Αναζήτηση',
    'LBL_QUICK_FILTER' => 'Γρήγορη Αναζήτηση',
    'LBL_BASIC_FILTER' => 'Βασικό Φίλτρο',
    'LBL_QUICK' => 'Γρήγορα',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Εμφάνιση Όλων',
    'LNK_CLOSE' => 'Close',
    'LBL_MODIFY_CURRENT_FILTER' => 'Επεξεργασία Τρέχον Αναζήτησης',
    'LNK_SAVED_VIEWS' => 'Επιλογες εμφανισης',
    'LNK_DELETE' => 'Διαγραφή',
    'LNK_EDIT' => 'Επεξεργασία',
    'LNK_GET_LATEST' => 'Λάβετε την πιο πρόσφατη',
    'LNK_GET_LATEST_TOOLTIP' => 'Αντικατάσταση με την πιο πρόσφατη έκδοση',
    'LNK_HELP' => 'Help',
    'LNK_CREATE' => 'Δημιουργία Στόχου',
    'LNK_LIST_END' => 'Τέλος',
    'LNK_LIST_NEXT' => 'Επόμενη',
    'LNK_LIST_PREVIOUS' => 'Προηγούμενο',
    'LNK_LIST_RETURN' => 'Επιστρoφή στην Λίστα',
    'LNK_LIST_START' => 'Έναρξη',
    'LNK_LOAD_SIGNED' => 'Υπογραφή',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Αντικατάσταση με υπογεγραμμένο έγγραφο',
    'LNK_PRINT' => 'Εκτύπωση',
    'LNK_BACKTOTOP' => 'Επιστροφή στην κορυφή',
    'LNK_REMOVE' => 'Remove',
    'LNK_RESUME' => 'Επανάληψη',
    'LNK_VIEW_CHANGE_LOG' => 'Προβολή Αλλαγής Σύνδεσης',
    'LBL_CHANGE_LOG' => 'Αλλαγή Σύνδεσης:',

    'NTC_CLICK_BACK' => 'Για να διορθωθεί το λάθος, παρακαλώ πατήστε το προηγούμενο πλήκτρο του browser.',
    'NTC_DATE_FORMAT' => '(ΕΕΕΕ-ΜΜ-ΜΜ)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Είστε βέβαιοι ότι θέλετε να διαγράψετε την επιλεγμένη εγγραφή(ες);',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_TEMPLATE_IS_USED' => 'Το πρότυπο χρησιμοποιείται σε τουλάχιστον μία εγγραφή email μάρκετινγκ. Είστε βέβαιοι ότι θέλετε να το διαγράψετε;',
    'NTC_TEMPLATES_IS_USED' => 'Τα ακόλουθα πρότυπα χρησιμοποιούντε στις εγγραφές email marketing. Είστε σίγουρος ότι θέλετε να τα διαγράψετε;' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'Είστε βέβαιοι ότι θέλετε να διαγράψετε αυτή την εγγραφή;',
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
    'NTC_DELETE_CONFIRMATION_NUM' => 'Είστε βέβαιοι ότι θέλετε να διαγράψετε αυτή την',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Είστε βέβαιοι ότι θέλετε να ενημερώσετε αυτή την',
    'NTC_DELETE_SELECTED_RECORDS' => 'επιλεγμένη(ες) εγγραφή(ές);',
    'NTC_LOGIN_MESSAGE' => 'Παρακαλώ εισάγετε το όνομα χειριστή σας και τον κωδικό πρόσβασης σας.',
    'NTC_NO_ITEMS_DISPLAY' => 'κανένα',
    'NTC_REMOVE_CONFIRMATION' => 'Είστε βέβαιοι ότι θέλετε να αφαιρέσετε αυτή την σχέση; Μόνο η σχέση θα αφαιρεθεί. Το αρχείο δεν θα διαγραφεί.',
    'NTC_REQUIRED' => 'Υποδεικνύει υποχρεωτικό πεδίο',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Καλώς Ήλθατε',
    'NTC_YEAR_FORMAT' => '(εεεε)',
    'WARN_UNSAVED_CHANGES' => 'Είστε έτοιμοι να αφήσετε αυτήν την εγγραφή, χωρίς να αποθηκεύσετε τυχόν αλλαγές που μπορεί να γίνουν στο αρχείο. Είστε βέβαιοι ότι θέλετε να φύγετε από αυτήν την εγγραφή;',
    'ERROR_NO_RECORD' => 'Λάθος κατά την ανάκτηση εγγραφής. Αυτή η εγγραφή μπορεί να διαγράφηκε ή ίσως δεν επιτρέπεται να την δείτε.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<p><b>Προειδοποίηση:</b>Το πρόγραμμα του browser ή η έκδοση του προγράμματος του browser που χρησιμοποιείτε, δεν υποστηρίζεται.</p><p>Συνιστώνται οι ακόλουθες εκδόσεις προγραμμάτων περιήγησης</p><ul><li>Internet Explorer 9</li><li>Mozilla Firefox 14, 15 </li><li>Safari 6</li><li>Google Chrome 22 (ή πιο πρόσφατη έκδοση)</li></ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Προειδοποίηση:</b> Ο browser σας είναι σε IE συμβατότητα, η οποία δεν υποστηρίζεται.',
    'ERROR_TYPE_NOT_VALID' => 'Λάθος: Ο τύπος αυτός είναι άκυρος.',
    'ERROR_NO_BEAN' => 'Απέτυχε να πάρει bean.',
    'LBL_DUP_MERGE' => 'Εύρεση Αντιγράφων',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Διαχείριση Συνδρομών',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Διαχείριση Συνδρομών για',
    // Ajax status strings
    'LBL_LOADING' => 'Λήψη...',
    'LBL_SEARCHING' => 'Αναζήτηση...',
    'LBL_SAVING_LAYOUT' => 'Αποθήκευση Διάταξης...',
    'LBL_SAVED_LAYOUT' => 'Η Διάταξη έχει αποθηκευτεί.',
    'LBL_SAVED' => 'Αποθηκεύτηκε',
    'LBL_SAVING' => 'Αποθήκευση',
    'LBL_DISPLAY_COLUMNS' => 'Εμφάνιση Στηλών',
    'LBL_HIDE_COLUMNS' => 'Απόκρυψη Στηλών',
    'LBL_COLUMNS' => 'Columns',
    'LBL_SEARCH_CRITERIA' => 'Κριτήρια αναζήτησης',
    'LBL_SAVED_VIEWS' => 'Αποθηκευμένες Προβολές',
    'LBL_PROCESSING_REQUEST' => 'Επεξεργασία...',
    'LBL_REQUEST_PROCESSED' => 'Ολοκληρώθηκε',
    'LBL_AJAX_FAILURE' => 'Ajax αποτυχία',
    'LBL_MERGE_DUPLICATES' => 'Συγχώνευση',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Οι Αναζητήσεις μου',
    'LBL_SEARCH_POPULATE_ONLY' => 'Εκτελέστε μια αναζήτηση χρησιμοποιώντας την παραπάνω φόρμα αναζήτησης',
    'LBL_DETAILVIEW' => 'Προβολή Λεπτομερειών',
    'LBL_LISTVIEW' => 'Προβολή Λίστας',
    'LBL_EDITVIEW' => 'Επεξεργασία',
    'LBL_BILLING_STREET' => 'Οδός:',
    'LBL_SHIPPING_STREET' => 'Street:',
    'LBL_SEARCHFORM' => 'Φόρμα Αναζήτησης',
    'LBL_SAVED_SEARCH_ERROR' => 'Παρακαλώ δώστε ένα όνομα.',
    'LBL_DISPLAY_LOG' => 'Καταγραφή Σύνδεσης',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'System',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Λήξη Χρονικού Ορίου Σύνδεσης',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Λήξη Χρονικού Ορίου Σύνδεσης σε περίπου 2 λεπτά. Παρακαλώ αποθηκεύστε τις εργασίες σας.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Έληξε το Χρονικό Όριο της Σύνδεσης.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Συνάντηση',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Τηλεφωνική Κλήση',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Ώρα:',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Τοποθεσία:',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Περιγραφή: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Κατάσταση: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Σχετίζεται Με:',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Γεγονός',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Δεν έχει οριστεί συμβάν.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Δεν έχει οριστεί τοποθεσία.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Δεν έχει οριστεί ημερομηνία έναρξης.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Δεν βρέθηκαν αποτελέσματα.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Δεν βρέθηκαν αποτελέσματα... Αλλάξτε τα κριτήρια αναζήτησης και δοκιμάστε ξανά;',
    'MSG_LIST_VIEW_NO_RESULTS' => 'δεν βρέθηκαν αποτελέσματα για <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Δημιουργήστε το <item1> σαν νέο <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'ή αλλάξτε τα κριτήρια αναζήτησης',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'Δεν έχετε αποθυκευμένες εγγραφές. Επιλέξτε <item2> ή <item3>.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Προσθήκη στα Αγαπημένα Μου',
    'LBL_CREATE_CONTACT' => 'Δημιουργία Επαφής',
    'LBL_CREATE_CASE' => 'Δημιουργία Υπόθεσης',
    'LBL_CREATE_NOTE' => 'Δημιουργία Σημείωσης',
    'LBL_CREATE_OPPORTUNITY' => 'Δημιουργία ευκαιρίας πώλησης',
    'LBL_SCHEDULE_CALL' => 'Προγραμματισμός Κλήσης',
    'LBL_SCHEDULE_MEETING' => 'Προγραμματισμός Συνάντησης',
    'LBL_CREATE_TASK' => 'Δημιουργία Εργασίας',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Δημιουργία Φόρμας',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Αποθήκευση Διαδικτύου στην Φόρμα Δυνητικού Πελάτη',
    'LBL_AVAILABLE_FIELDS' => 'Διαθέσιμα πεδία',
    'LBL_FIRST_FORM_COLUMN' => 'Πρώτη Στήλη Φόρμας',
    'LBL_SECOND_FORM_COLUMN' => 'Δεύτερη Στήλη Φόρμας',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Έλλειψη απαιτούμενου πεδίου: Ανατέθηκε σε',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Έλλειψη απαιτούμενου πεδίου: Σχετιζόμενη καμπάνια',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Φόρμα Web προς δημιουργία ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'Η υποβολή αυτής της φόρμας θα δημιουργήσει ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Προσθήκη Όλων των Πεδίων',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Επαναφορά όλων των Πεδίων',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Αφαίρεση Όλων των Πεδίων',
    'LBL_NEXT_BTN' => 'Επόμενη',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Μόνο συνημμένος τύπος εικόνας μπορεί να ενσωματωθεί',
    'LBL_TRAINING' => 'Community Forum',
    'ERR_MSSQL_DB_CONTEXT' => 'Άλλαξε το πλαίσιο της βάσης δεδομένων',
    'ERR_MSSQL_WARNING' => 'Προειδοποίηση:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Λάθος: Πεδίο [[file]] λείπει. Δεν είναι δυνατή η δημιουργία γιατί δεν βρέθηκε αντίστοιχο αρχείο HTML.',
    'ERR_CANNOT_FIND_MODULE' => 'Λάθος: Η Ενότητα [ενότητα] δεν υπάρχει.',
    'LBL_ALT_ADDRESS' => 'Άλλη Διεύθυνση:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Λάθος: Υπάρχει ένας άνισος αριθμός των επιχειρημάτων για το &#39;κλειδί&#39;  και την &#39;αντιγραφή&#39; στοιχείων στην εμφάνιση Params array.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'General',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Φίλτρα',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Μόνο οι Ομάδες Μου',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Τίτλος:',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Εμφάνιση Γραμμών',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'Έχετε φτάσει στον μέγιστο αριθμό των Πινάκων Στοιχείων SuiteCRM που σας έχει ορίσει ο διαχειριστής. Παρακαλώ αφαιρέσετε έναν Πίνακα Στοιχείων για να προσθέσετε έναν νέο.',
    'LBL_ADDING_DASHLET' => 'Προσθήκη Πίνακα Στοιχείων SuiteCRM ...',
    'LBL_ADDED_DASHLET' => 'Προστέθηκε Πίνακας Στοιχείων SuiteCRM',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Είστε βέβαιοι ότι θέλτε να αφαιρέσετε τον Πίνακα Στοιχείων SuiteCRM;',
    'LBL_REMOVING_DASHLET' => 'Αφαίρεση Πίνακα Στοιχείων SuiteCRM ...',
    'LBL_REMOVED_DASHLET' => 'Αφαιρέθηκε Πίνακας Στοιχείων SuiteCRM',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Φόρτωση σελίδας, παρακαλώ περιμένετε...',

    'LBL_RELOAD_PAGE' => 'Παρακαλώ <a href="javascript: window.location.reload()">ξαναφορτώστε το παράθυρο</a> για να χρησιμοποιήσετε αυτόν τον Πίνακα Στοιχείων SuiteCRM.',
    'LBL_ADD_DASHLETS' => 'Προσθήκη Dashlets',
    'LBL_CLOSE_DASHLETS' => 'Close',
    'LBL_OPTIONS' => 'Options',
    'LBL_1_COLUMN' => '1 Στήλη',
    'LBL_2_COLUMN' => '2 Στήλες',
    'LBL_3_COLUMN' => '3 Στήλες',
    'LBL_PAGE_NAME' => 'Όνομα Σελίδας',

    'LBL_SEARCH_RESULTS' => 'Αναζήτηση Αποτελεσμάτων',
    'LBL_SEARCH_MODULES' => 'Ενότητες',
    'LBL_SEARCH_TOOLS' => 'Εργαλεία',
    'LBL_SEARCH_HELP_TITLE' => 'Συμβουλές Αναζήτησης',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Καμία Εικόνα',

    'LBL_MODULE' => 'Στοιχείο',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Αντιγραφή διεύθυνσης από αριστερά:',
    'LBL_SAVE_AND_CONTINUE' => 'Αποθήκευση και Συνέχεια',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Πολλαπλές επιλογές Χειριστηρίων</strong></p><ul><li>Πατήστε στις τιμές για να επιλέξετε ένα χαρακτηριστικό.</li><li>Ctrl-click για επιλογή πολλαπλών επιλογών. Οι Mac χειριστές χρησιμοποιούν CMD-click.</li><li>Για να επιλέξετε όλες τις τιμές μεταξύ των δύο χαρακτηριστικών, πατήστε την πρώτη τιμή, και μετά shift-click τελευταία τιμή.</li></ul><p><strong>Σύνθετη Αναζήτηση & Επιλογές Διάταξης</strong><br><br>Χρησιμοποιώντας την επιλογή <b>Αποθηκευμένη Αναζήτηση & Διάταξη</b>, μπορείτε να σώσετε ένα σύνολο παραμέτρων αναζήτησης και/ή μία προσαρμοσμένη διάταξη Προβολή Λίστας, προκειμένου να επιτευχθούν πιο  γρήγορα τα επιθυμητά αποτελέσματα αναζήτησης στο μέλλον. Μπορείτε να αποθηκεύσετε έναν απεριόριστο αριθμό προσαρμοσμένων αναζητήσεων και διατάξεων. Όλες οι Αποθηκευμένες Αναζητήσεις εμφανίζονται ανά όνομα στην λίστα Αποθηκευμένες Αναζητήσεις, και η τελευταία φορτωμένη αποθηκευμένη αναζήτηση εμφανίζεται στην κορυφή της λίστας.<br><br>Για να προσαρμόσετε την διάταξη της Προβολής Λίστας, χρησιμοποιήστε τα κουτιά στην Απόκρυψη Στηλών και Εμφάνιση Στηλών, για να επιλέξετε ποια πεδία θα εμφανίζονται στα αποτελέσματα αναζήτησης. Για παράδειγμα, μπορείτε να εμφανίσετε ή να αποκρύψετε λεπτομέρειες όπως το όνομα εγγραφής, τον ανατεθειμένο χειριστή, την ανατεθειμένο ομάδα, στα αποτελέσματα αναζητήσεων. Για να προσθέσετε μια στήλη στην Προβολή Λίστας, επιλέξτε το πεδίο από την λίστα Απόκρυψη Στηλών  και χρησιμοποιήστε το αριστερό βέλος για να μετακινηθείτε στην λίστα Εμφάνιση Στηλών. Για να αφαιρέσετε μία στήλη από την Προβολή Λίστας, επιλέξτε την από την λίστα Εμφάνιση Στηλων και χρησιμοποιήστε το δεξί βέλος για να μετακινηθείτε στην λίστα Εμφάνιση Στηλών.<br><br>Αν αποθηκεύσετε τις ρυθμίσεις διάταξης, θα είστε σε θέση να τις φορτώσετε ανά πάσα στιγμή, να δείτε τα αποτελέσματα της αναζήτησης στην προσαρμοσμένη διάταξη.<br><br>Για να αποθηκεύσετε και να ενημερώσετε μια αναζήτηση και/ή διάταξη:<ol><li>Εισάγετε ένα όνομα για τα αποτελέσματα αναζήτησης στο πεδίο <b>Απόθήκευση αυτής της αναζήτησης ως</b> και πατήστε <b>Αποθήκευση</b>.Το όνομα τώρα εμφανίζεται στην λίστα Αποθηκευμένη Αναζήτηση δίπλα στο κουμπί <b>Εκκαθάριση</b>.</li><li> Για προβολή της αποθηκευμένης αναζήτησης, επιλέξτε την από την λίστα Αποθηκευμένη Αναζήτηση. Τα αποτελέσματα αναζήτησης εμφανίζονται στην Προβολή Λίστας.</li><li>Για να ενημερώσετε τις ιδιότητες μίας αποθηκευμένης αναζήτησης, επιλέξτε την αποθηκευμένη αναζήτηση από τη λίστα, πληκτρολογήστε τα νέα κριτήρια αναζήτησης και/ή επιλογές διάταξης στην περιοχή Σύνθετη Αναζήτηση, και πατήστε <b>Ενημέρωση</b> δίπλα στο <b>Τροποποίηση Τρέχουσας Αναζήτησης</b>.</li><li>Για να διαγράψετε μία αποθηκευμένη αναζήτηση, επιλέξτε την από την λίστα Αποθηκευμένη Αναζήτηση, πατήστε <b>Διαγραφή</b>δίπλα στο <b>Τροποποίηση Τρέχουσας Αναζήτησης</b>, και μετά πατήστε <b>Εντάξει</b> για να επιβεβαιώσετε τη διαγραφή.</li></ol><p><strong>Συμβουλές</strong><br><br>Χρησιμοποιώντας το % ως μπαλαντέρ, μπορείτε να κάνετε την αναζήτησή σας πιο ευρεία.  Για παράδειγμα, αντί να ψάχνετε για αποτέλεσμα που ισούται με "Apples",  θα μπορούσατε να αλλάξετε την αναζήτηση σε "Apples%" το οποίο θα ταιριάζει με όλα τα αποτελέσματα που ξεκινούν με τη λέξη Apples αλλά θα μπορούσε να περιέχει επίσης και άλλους χαρακτήρες.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Λάθος:  Όριο ερωτήματος του $ορίου επιτεύχθηκε για $ενότητα ενότητα.',
    'ERROR_NOTIFY_OVERRIDE' => 'Λάθος: Ο Παρατηρητής Πόρων->ειδοποίησης() πρέπει να αντικατασταθεί.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Λάθος: Δεν είναι δυνατή η δημιουργία οθόνης, διότι το αρχείο μεταδεδομένων είναι άδειο ή το αρχείο δεν υπάρχει.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Λάθος: Δεν έχει ρυθμιστεί οθόνη για το ζητούμενο όνομα',
    'ERR_UNDEFINED_METRIC' => 'Λάθος: Δεν είναι δυνατή η τιμή για απροσδιόριστο μετρικό',
    'ERR_STORE_FILE_MISSING' => 'Λάθος: Ανίκανο να βρει το αρχείο εφαρμογής',

    'LBL_MONITOR_ID' => 'Ταυτότητα Οθόνης',
    'LBL_USER_ID' => 'Ταυτότητα Χειριστή',
    'LBL_MODULE_NAME' => 'Όνομα Ενότητας',
    'LBL_ITEM_ID' => 'ταυτότητα ομάδας',
    'LBL_ITEM_SUMMARY' => 'Περίληψη στοιχείου',
    'LBL_ACTION' => 'Ενέργεια',
    'LBL_SESSION_ID' => 'Ταυτότητα Περιόδου Σύνδεσης',
    'LBL_BREADCRUMBSTACK_CREATED' => 'BreadCrumbStack δημιουργήθηκε για την ταυτότητα χειριστή {0}',
    'LBL_VISIBLE' => 'Ορατή Καταγραφή',
    'LBL_DATE_LAST_ACTION' => 'Ημερομηνία Τελευταίας Δράσης',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'δεν είναι πριν από',
    'MSG_IS_MORE_THAN' => 'είναι περισσότερο από',
    'MSG_SHOULD_BE' => 'πρέπει να είναι',
    'MSG_OR_GREATER' => 'ή μεγαλύτερη',

    'LBL_LIST' => 'Κατάλογος',
    'LBL_CREATE_BUG' => 'Δημιουργία σφάλματος',

    'LBL_OBJECT_IMAGE' => 'εικόνα αντικειμένου',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Επιλογή Ημερομηνίας',

    'LBL_VALIDATE_RANGE' => 'δεν είναι εντός του εύρους, έγκυρο',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Παρακαλώ επιλέξτε ένα εύρος ημερομηνιών έναρξης και λήξης',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Παρακαλώ επιλέξτε και τα δύο, έναρξη και λήξη στις καταχωρήσεις',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'Όλες',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Λάθος: Η καταμέτρηση Array της παραμέτρου bean, δεν ταιριάζει με την καταμέτρηση Array των αποτελεσμάτων.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Λάθος: Λείπει η χαρτογράφηση εισόδου για την ενότητα.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Λάθος: Ανίκανο να ανακτήσει τα δεδομένα {0} Γέφυρας.  Η υπηρεσία μπορεί επί του παρόντος να είναι μη διαθέσιμη ή οι ρυθμίσεις ενδέχεται να είναι άκυρες.  Μήνυμα σφάλματος Γέφυρας: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'Για βέλτιστη εμπειρία χρησιμοποιώντας IIS/FastCGI sapi, καθορίστε fastcgi.logging σε 0 στο δικό σας php.ini αρχείο.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Όνομα',
    'LBL_COLLECTION_PRIMARY' => 'Βασική',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Απαιτείται κενό πεδίο',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Ανατέθηκε σε',
    'LBL_DESCRIPTION' => 'Περιγραφή',

    'LBL_YESTERDAY' => 'χθες',
    'LBL_TODAY' => 'σήμερα',
    'LBL_TOMORROW' => 'αύριο',
    'LBL_NEXT_WEEK' => 'επόμενη εβδομάδα',
    'LBL_NEXT_MONDAY' => 'επόμενη Δευτέρα',
    'LBL_NEXT_FRIDAY' => 'επόμενη Παρασκευή',
    'LBL_TWO_WEEKS' => 'δύο εβδομάδες',
    'LBL_NEXT_MONTH' => 'επόμενο μήνα',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'πρώτη ημέρα του επόμενου μήνα',
    'LBL_THREE_MONTHS' => 'τρείς μήνες',
    'LBL_SIXMONTHS' => 'έξι μήνες',
    'LBL_NEXT_YEAR' => 'επόμενο έτος',

    //Datetimecombo fields
    'LBL_HOURS' => 'Hours',
    'LBL_MINUTES' => 'Minutes',
    'LBL_MERIDIEM' => 'Μεσημβρία',
    'LBL_DATE' => 'Ημ/νία',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Αυτόματη Ανανέωση',

    'LBL_DURATION_DAY' => 'ημέρα',
    'LBL_DURATION_HOUR' => 'ώρα',
    'LBL_DURATION_MINUTE' => 'λεπτό',
    'LBL_DURATION_DAYS' => 'ημέρες',
    'LBL_DURATION_HOURS' => 'Διάρκεια ώρες',
    'LBL_DURATION_MINUTES' => 'Διάρκεια λεπτά',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Επιλογή Μήνα',
    'LBL_ENTER_YEAR' => 'Εισαγωγή Έτους',
    'LBL_ENTER_VALID_YEAR' => 'Παρακαλώ εισάγετε έγκυρο έτος',

    //File write error label
    'ERR_FILE_WRITE' => 'Λάθος: Δεν μπόρεσε να γράψει το αρχείο {0}. Παρακαλώ ελέγξτε το σύστημα και τα δικαιώματα διαδικτύου του διακομιστή.',
    'ERR_FILE_NOT_FOUND' => 'Λάθος: Δεν μπόρεσε να φορτώσει το αρχείο {0}. Παρακαλώ ελέγξτε το σύστημα και τα δικαιώματα διαδικτύου του διακομιστή.',

    'LBL_AND' => 'Και',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Αρχείο από εξωτερική πηγή',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Ασφάλεια',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '"Αυτό είναι ένα δείγμα εισαγωγής αρχείου, που παρέχει ένα παράδειγμα περιεχομένου ενός αρχείου που είναι έτοιμο για την εισαγωγή."<br />"Το αρχείο είναι οριοθετημένο με κόμματα .csv αρχείο, χρησιμοποιώντας διπλά εισαγωγικά ως προσδιοριστικό πεδίο."<br /><br />" Η γραμμή επικεφαλίδας είναι η κορυφαία γραμμή στο αρχείο, και περιέχει τις ετικέτες πεδίου όπως θα τα δείτε στην εφαρμογή."<br />"Αυτές οι ετικέτες χρησιμοποιούνται για τη χαρτογράφηση των δεδομένων στο αρχείο στα πεδία της εφαρμογής."<br /><br />"Σημειώσεις: Τα ονόματα της βάσης δεδομένων θα μπορούσε επίσης να χρησιμοποιηθούν στη γραμμή επικεφαλίδας. Αυτό είναι χρήσιμο όταν χρησιμοποιείτε το phpMyAdmin ή άλλο εργαλείο της βάσης δεδομένων, για να παρέχει μια εξαγώμενη λίστα των δεδομένων στην εισαγωγή."<br />"Η σειρά της στήλης δεν είναι κρίσιμη καθώς η διαδικασία εισαγωγής ταιριάζει με τα δεδομένα στα κατάλληλα πεδία, με βάση τη γραμμή επικεφαλίδας."<br /><br /><br />"Για να χρησιμοποιήσετε το αρχείο ως πρότυπο, κάντε τα ακόλουθα:"<br />"1. Αφαιρέστε τις σειρές δειγμάτων των δεδομένων"<br />"2. Αφαιρέστε το βοηθητικό κείμενο που διαβάζετε αυτήν την στιγμή"<br />"3. Εισάγετε τα δεδομένα σας στις σχετικές σειρές και στήλες"<br />"4. Αποθηκεύστε το αρχείο σε γνωστή τοποθεσία στο σύστημά σας"<br />"5. Πατήστε την επιλογή Εισαγωγή από το μενού Ενέργειες της εφαρμογής και επιλέξτε το αρχείο για να φορτώσετε"',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Δεν υπάρχουν τρέχουσες ειδοποιήσεις',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Error while trying to mark notifications as read',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Error while trying to get the value',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'Ταξινόμιση Φθίνουσα',
    'LBL_ALT_SORT_ASC' => 'Ταξινομημένα σε Αύξουσα Σειρά',
    'LBL_ALT_SORT' => 'Είδος',
    'LBL_ALT_SHOW_OPTIONS' => 'Εμφάνιση Επιλογών',
    'LBL_ALT_HIDE_OPTIONS' => 'Απόκρυψη Επιλογών',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Μετακίνηση επιλεγμένης εισόδου στην λίστα στα αριστερά',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Μετακίνηση επιλεγμένης εισόδου στην λίστα στα δεξιά',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Μετακίνηση επιλεγμένης εισόδου επάνω στην εμφανιζόμενη σειρά λίστας',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Μετακίνηση επιλεγμένης εισόδου κάτω στην εμφανιζόμενη σειρά λίστας',
    'LBL_ALT_INFO' => 'Πληροφορία',
    'MSG_DUPLICATE' => 'Η εγγραφή {0} που είναι να δημιουργήσετε, πιθανά είναι αντίγραφο εγγραφής {0} που ήδη υπάρχει. {1} Οι εγγραφές που περιέχουν παρόμοια ονόματα, αναφέρονται παρακάτω.<br>Πατήστε Δημιουργία {1}να συνεχίσει τη δημιουργία αυτής της νέας {0}, ή επιλέξτε μία υφιστάμενη λίστα {0} που αναφέρεται παρακάτω.',
    'MSG_SHOW_DUPLICATES' => 'Η εγγραφή λογαριασμού που πρόκειται να δημιουργήσετε θα μπορούσε να είναι αντίγραφο εγγραφής. {1} . Τα αρχεία που περιέχουν παρόμοια ονόματα που αναφέρονται παρακάτω<br>Πατήστε το κουμπί Αποθήκευση για να συνεχιστεί η δημιουργία αυτής της εγγραφής {0}, ή πατήστε Ακύρωση για να επιστρέψετε στην ενότητα χωρίς τη δημιουργία εγγραφής {0}.',
    'LBL_EMAIL_TITLE' => 'Διεύθυνση Email',
    'LBL_EMAIL_OPT_TITLE' => 'αποχωρημένη διεύθυνση email',
    'LBL_EMAIL_INV_TITLE' => 'άκυρη διεύθυνση email',
    'LBL_EMAIL_PRIM_TITLE' => 'Ορισμός κύριας διεύθυνσης e-mail',
    'LBL_SELECT_ALL_TITLE' => 'Επιλογή όλων',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Επιλογή αυτής της σειρά',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'ΛΑΘΟΣ: Υπήρξε ένα σφάλμα κατά τη διάρκεια φόρτωσης. Λάθος κώδικας: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'ΛΑΘΟΣ: Υπήρξε ένα σφάλμα κατά τη διάρκεια φόρτωσης. Λάθος κώδικας: {0} - {1}. Το μέγιστο μέγεθος_φόρτωσης είναι {2}',
    'UPLOAD_ERROR_HOME_TEXT' => 'ΛΑΘΟΣ: Υπήρξε ένα σφάλμα κατά τη διάρκεια της αποστολής σας, παρακαλώ επικοινωνήστε με έναν διαχειριστή για βοήθεια.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Μέγεθος Φόρτωσης Αρχείου ({0} bytes) Μέγιστη Επιτρεπόμενη Υπέρβαση: {1} bytes',
    'UPLOAD_REQUEST_ERROR' => 'Ένα λάθος έχει εμφανιστεί. Παρακαλώ ανανεώστε τη σελίδα σας και προσπαθήστε πάλι.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'Επεξεργασία',
    'LBL_EDIT_BUTTON_TITLE' => 'Επεξεργασία',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Αντίγραφο',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Αντίγραφο',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'd',
    'LBL_DELETE_BUTTON_LABEL' => 'Διαγραφή',
    'LBL_DELETE_BUTTON_TITLE' => 'Διαγραφή',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Μαζικές Ενέργειες',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Δράση',
    'LBL_TOO_FEW_SELECTED' => 'Μη έγκυρος αριθμός εγγραφών επιλέχθηκαν. Πρέπει να επιλέξετε το ελάχιστο {min} εγγραφές.',
    'LBL_TOO_MANY_SELECTED' => 'Μη έγκυρος αριθμός εγγραφών επιλέχθηκαν. Πρέπει να επιλέξετε το πολύ {max} εγγραφές.',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'Η επιλογή όλων των εγγραφών δεν είναι διαθέσιμη για αυτή την ενέργεια. Παρακαλώ επιλέξτε μεμονωμένες εγγραφές.',
    'LBL_MISSING_HANDLER_DATA' => 'Αναπάντεχο σφάλμα. Missing bulk action handler data from response',
    'LBL_MISSING_HANDLER' => 'Αναπάντεχο σφάλμα. Δεν ορίστηκε χειριστής για την ενέργεια μαζικής επιλογής',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'Αναπάντεχο σφάλμα. Λείπει η διαδρομή μαζικής ενέργειας',
    'LBL_ACTION_ERROR' => 'Unexpected error when calling action',
    'LBL_BULK_ACTION_ERROR' => 'Unexpected error when calling Bulk Action',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'Record(s) deleted successfully',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'Are you sure you want to update the selected record(s)?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'All Record(s) updated successfully',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'Partial success. Some records were not updated. please check log',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'Χωρίς πεδία προς ανανέωση',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'Χωρίς εγγραφές προς ανανέωση',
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
    'LBL_CANCEL_BUTTON_LABEL' => 'Ακύρωση',
    'LBL_CANCEL_BUTTON_TITLE' => 'Ακύρωση',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Annual Revenue By Accounts',
    'PIPELINE_BY_SALES_STAGE' => 'Διαδρομή από Στάδιο Πωλήσεων',
    'LEADS_BY_SOURCE' => 'Leads By Source',
    'LEADS_BY_STATUS' => 'Leads By Status',
    'ACCOUNT_TYPES_PER_MONTH' => 'New Accounts by Month',

    'ERR_CONNECTOR_NOT_ARRAY' => 'σύνδεση σειράς {0} ορίστηκε λανθασμένη ή είναι άδεια και δεν μπορεί να χρησιμοποιηθεί.',
    'ERR_SUHOSIN' => 'Η μεταφόρτωση του ρεύματος είναι αποκλεισμένη από το Suhosin, παρακαλώ προσθέστε "μεταφόρτωση" στο suhosin.executor.include.whitelist (Δείτε sugarcrm.log για περισσότερες πληροφορίες)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Κακή ανταπόκριση από το διακομιστή',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Quote',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Τιμή Πώλησης',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Χειροκίνητα',
        '5' => 'Κάθε 5 λεπτά',
        '15' => 'Κάθε 15 λεπτά',
        '30' => 'Κάθε 30 λεπτά',
        '60' => 'Κάθε ώρα',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Μια υπενθύμιση είναι κενή ή εσφαλμένη.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Η υπενθύμιση δεν έχει οριστεί για Email ή ειδοποίηση αναδυόμενου παράθυρου.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Δεν υπάρχουν προσκεκλημένοι για την υπενθύμιση.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Η υπενθύμιση δεν περιλαμβάνει προσκεκλημένους, θέλετε να την καταργήσετε;',
    'LBL_DELETE_REMINDER' => 'Διαγραφή Υπενθύμησης',
    'LBL_OK' => 'Ok',
    'LBL_PROCEED' => 'Proceed',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Επιλέξτε στήλες',
    'LBL_COLUMN_CHOOSER' => 'Επιλογέας στήλης',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Αποθήκευση αλλαγών',
    'LBL_DISPLAYED' => 'Εμφανίζεται',
    'LBL_HIDDEN' => 'Κρυφή',
    'ERR_EMPTY_COLUMNS_LIST' => 'Απαιτείτε τουλάχιστον ένα στοιχείο',

    'LBL_FILTER_HEADER_TITLE' => 'Filter',

    'LBL_CATEGORY' => 'Category',
    'LBL_LIST_CATEGORY' => 'Category',
    'ERR_FACTOR_TPL_INVALID' => 'Ο παράγοντας πιστοποίησης μηνύματος είναι άκυρος, παρακαλούμε επικοινωνήστε με τον διαχειριστή σας.',
    'LBL_SUBTHEMES' => 'Στυλ',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Ανατολή',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Ημέρα',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Δύση',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Νύχτα',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Μεσημέρι',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Αγνόηση προχείρου',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Αυτή η λειτουργία θα διαγράψει αυτό το email, είστε βέβαιοι ότι θέλετε να συνεχίσετε;',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Exit compose dialog',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'By leaving the compose dialog all entered information will be lost, do you wish to continue?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Εφαρμογή ενός προτύπου e-mail',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Η λειτουργία θα αντικαταστήσει το κείμενο του e-mail και το θέμα του, θέλετε να συνεχίσετε;',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Εγγραφή επιβεβαιώθηκε',
    'LBL_OPT_IN_TITLE' => 'Αιτηθείτε',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Ημερομηνία επιβεβαίωσης εγγραφής',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Ημερομηνία αποστολής επιβεβαίωσης εγγραφής',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Ημερομηνία αποτυχίας επιβεβαίωσης εγγραφής',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Αναγνωριστικό επιβεβαίωσης εγγραφής',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Opt In Email Template is not configured. Please set up in email settings.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Opt In requires the email to be related to Account/Contact/Lead/Target',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Non-Inheritable Group',
    'LBL_PRIMARY_GROUP' => "Κύρια Ομάδα",

    // footer
    'LBL_SUITE_TOP' => 'Επιστροφή στην κορυφή',
    'LBL_SUITE_SUPERCHARGED' => 'Υπερτροφοδοτούμενο από το SuiteCRM',
    'LBL_SUITE_POWERED_BY' => 'Μηχανισμός της SuiteCRM',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'Αυτό το πρόγραμμα είναι ελεύθερου κώδικα. Μπορεί να αναπαραχθεί και να διαμοιραστεί ή/και να τροποποιηθεί υπό τους όρους της GNU Affero γενικής άδειας δημόσιας χρήσης έκδοση 3 όπως δημοσιεύεται από το ίδρυμα ελεύθερου λογισμικού, συμπεριλαμβανομένης της επιπλέον άδειας που ορίζεται στην κεφαλίδα του πηγαίου κώδικα.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Επαναφορά Κωδικού Πρόσβασης',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Send Confirm Opt In Email',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Confirm Opt In Email sending only for Accounts/Contacts/Leads/Prospects',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Confirm Opt In Email sending is disabled, enable Confirm Opt In option in Email Settings or contact your Administrator.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Επιβεβαίωση ότι δεν είναι δυνατή η αποστολή μέσω Email, επειδή η επαφή δεν έχει κύρια διεύθυνση ηλεκτρονικού ταχυδρομείου',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Η επιβεβαίωση της αποστολής μέσω Email απέτυχε',
    'LBL_CONFIRM_EMAIL_SENT' => 'Επιβεβαίωση επιτυχούς αποστολής Email',

    'LBL_SEND_TEST_EMAIL' => 'Send Test Email',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Please select the Email Addresses / User(s) and/or Target List(s) to send to.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'Email sent successfully',
    'LBL_PROSPECT_LIST_NAME' => 'Λίστες Στόχων',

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
    'LBL_ENABLE' => 'Ενεργοποιημένο',
    'LBL_ENABLED' => 'Ενεργοποιημένο',
    'LBL_DISABLE' => 'Απενεργοποιημενο',
    'LBL_GENERATED' => 'Generated',
    'LBL_REGENERATE_CODES' => 'Regenerate',
    'LBL_REGENERATED_BACKUP_CODES' => 'Backup Codes Regenerated'

);

$app_list_strings['moduleList']['Library'] = 'Βιβλιοθήκη';
$app_list_strings['moduleList']['EmailAddresses'] = 'Διευθύνσεις Email';
$app_list_strings['project_priority_default'] = 'Μεσαία';
$app_list_strings['project_priority_options'] = array(
    'High' => 'High',
    'Medium' => 'Μεσαία',
    'Low' => 'Low',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Συγκατάθεση',
    'contract' => 'Contract',
    'legal_obligation' => 'Νομική υποχρέωση',
    'protection_of_interest' => 'Προστασία συμφερόντων',
    'public_interest' => 'Δημόσιο ενδιαφέρον',
    'legitimate_interest' => 'Νόμιμο ενδιαφέρον',
    'withdrawn' => 'Αποτραβηγμένος',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Ιστοσελίδα',
    'phone' => 'Τηλέφωνο:',
    'given_to_user' => 'Δόθηκε στον χρήστη',
    'email' => 'Email',
    'third_party' => 'Τρίτο μέρος',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Βάση Γνώσεων';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'ΑΜΠΟΥ ΝΤΑΜΠΙ',
    'ADEN' => 'ΆΝΤΕΝ',
    'AFGHANISTAN' => 'ΑΦΓΑΝΙΣΤΑΝ',
    'ALBANIA' => 'ΑΛΒΑΝΙΑ',
    'ALGERIA' => 'ΑΛΓΕΡΙΑ',
    'AMERICAN SAMOA' => 'ΑΜΕΡΙΚΑΝΙΚΗ ΣΑΜΟΑ',
    'ANDORRA' => 'ΑΝΔΟΡΡΑ',
    'ANGOLA' => 'ΑΝΓΚΟΛΑ',
    'ANTARCTICA' => 'ΑΝΤΑΡΤΙΚΗ',
    'ANTIGUA' => 'ΑΝΤΙΓΚΟΥΑ',
    'ARGENTINA' => 'ΑΡΓΕΝΤΙΝΗ',
    'ARMENIA' => 'ΑΡΜΕΝΙΑ',
    'ARUBA' => 'ΑΡΟΥΜΠΑ',
    'AUSTRALIA' => 'ΑΥΣΤΡΑΛΙΑ',
    'AUSTRIA' => 'ΑΥΣΤΡΙΑ',
    'AZERBAIJAN' => 'ΑΖΕΡΜΠΑΪΖΑΝ',
    'BAHAMAS' => 'ΜΠΑΧΑΜΕΣ',
    'BAHRAIN' => 'ΜΠΑΧΡΕΪΝ',
    'BANGLADESH' => 'ΜΠΑΝΓΚΛΑΝΤΕΣ',
    'BARBADOS' => 'ΒΑΡΒΑΡΟΣ',
    'BELARUS' => 'ΛΕΥΚΟΡΩΣΙΑ',
    'BELGIUM' => 'ΒΕΛΓΙΟ',
    'BELIZE' => 'ΜΠΕΛΙΖ',
    'BENIN' => 'ΜΠΕΝΙΝ',
    'BERMUDA' => 'ΒΕΡΜΟΥΔΑ',
    'BHUTAN' => 'ΜΠΟΥΤΑΝ',
    'BOLIVIA' => 'ΒΟΛΙΒΙΑ',
    'BOSNIA' => 'ΒΟΣΙΝΙΑ',
    'BOTSWANA' => 'ΜΠΟΤΣΟΥΑΝΑ',
    'BOUVET ISLAND' => 'ΝΗΣΟΣ ΜΠΟΥΒΕ',
    'BRAZIL' => 'ΒΡΑΖΙΛΙΑ',
    'BRITISH ANTARCTICA TERRITORY' => 'ΒΡΕΤΑΝΙΚΟ ΕΔΑΦΟΣ ΑΝΤΑΡΚΤΙΚΗ',
    'BRITISH INDIAN OCEAN TERRITORY' => 'ΒΡΕΤΑΝΙΚΟ ΈΔΑΦΟΣ ΙΝΔΙΚΟΥ ΩΚΕΑΝΟΥ',
    'BRITISH VIRGIN ISLANDS' => 'ΒΡΕΤΑΝΙΚΕΣ ΠΑΡΘΕΝΟΙ ΝΗΣΟΙ',
    'BRITISH WEST INDIES' => 'ΝΗΣΙΑ ΔΥΤΙΚΗΣ ΒΡΕΤΑΝΙΑΣ',
    'BRUNEI' => 'ΜΠΡΟΥΝΕΪ',
    'BULGARIA' => 'ΒΟΥΛΓΑΡΙΑ',
    'BURKINA FASO' => 'ΜΠΟΥΡΚΙΝΑ ΦΑΣΟ',
    'BURUNDI' => 'ΜΠΟΥΡΟΥΝΤΙ',
    'CAMBODIA' => 'ΚΑΜΠΟΤΖΗ',
    'CAMEROON' => 'ΚΑΜΕΡΟΥΝ',
    'CANADA' => 'ΚΑΝΑΔΑ',
    'CANAL ZONE' => 'ΖΩΝΗ ΤΗΣ ΔΙΩΡΥΓΑΣ',
    'CANARY ISLAND' => 'ΚΑΝΑΡΙΑ ΝΗΣΙΑ',
    'CAPE VERDI ISLANDS' => 'ΚΑΠΕ ΒΕΡΝΤΙ ΝΗΣΙΑ',
    'CAYMAN ISLANDS' => 'ΝΗΣΙΑ ΚΑΪΜΑΝ',
    'CHAD' => 'ΤΣΑΝΤ',
    'CHANNEL ISLAND UK' => 'ΚΑΝΑΛΙ ΝΗΣΙΩΝ ΗΝΩΜΕΝΟ ΒΑΣΙΛΕΙΟ',
    'CHILE' => 'ΧΙΛΗ',
    'CHINA' => 'ΚΙΝΑ',
    'CHRISTMAS ISLAND' => 'ΝΗΣΙΑ ΧΡΙΣΤΟΥΓΕΝΝΩΝ',
    'COCOS (KEELING) ISLAND' => 'ΚΟΚΟΣ ΝΗΣΙΑ',
    'COLOMBIA' => 'ΚΟΛΟΜΒΙΑ',
    'COMORO ISLANDS' => 'ΚΟΜΟΡΟ ΝΗΣΙΑ',
    'CONGO' => 'ΚΟΝΓΚΟ',
    'CONGO KINSHASA' => 'ΚΟΝΓΚΟ ΚΙΝΣΑΣΑ',
    'COOK ISLANDS' => 'ΝΗΣΟΙ ΚΟΥΚ',
    'COSTA RICA' => 'ΚΟΣΤΑ ΡΙΚΑ',
    'CROATIA' => 'ΚΡΟΑΤΙΑ',
    'CUBA' => 'ΚΟΥΒΑ',
    'CURACAO' => 'ΚΟΥΡΑΚΑΟ',
    'CYPRUS' => 'ΚΥΠΡΟΣ',
    'CZECH REPUBLIC' => 'ΔΗΜΟΚΡΑΤΙΑ ΤΗΣ ΤΣΕΧΙΑΣ',
    'DAHOMEY' => 'ΝΤΑΧΟΜΕΥ',
    'DENMARK' => 'ΔΑΝΙΑ',
    'DJIBOUTI' => 'ΤΖΙΜΠΟΥΤΙ',
    'DOMINICA' => 'ΔΟΜΙΝΙΚΑ',
    'DOMINICAN REPUBLIC' => 'ΔΟΜΙΝΙΚΟΣ ΔΗΜΟΚΡΑΤΙΑ',
    'DUBAI' => 'ΝΤΟΥΜΠΑΪ',
    'ECUADOR' => 'ΙΣΗΜΕΡΙΝΟΣ',
    'EGYPT' => 'ΑΙΓΥΠΤΟΣ',
    'EL SALVADOR' => 'ΕΛ ΣΑΛΒΑΔΟΡ',
    'EQUATORIAL GUINEA' => 'ΙΣΗΜΕΡΙΝΗΣ ΓΟΥΪΝΕΑΣ',
    'ESTONIA' => 'ΕΣΘΟΝΙΑ',
    'ETHIOPIA' => 'ΑΙΘΙΟΠΙΑ',
    'FAEROE ISLANDS' => 'ΝΗΣΟΙ ΦΕΡΟΕ',
    'FALKLAND ISLANDS' => 'ΝΗΣΙΑ ΦΩΚΛΑΝΤΤ',
    'FIJI' => 'ΦΙΤΖΙ',
    'FINLAND' => 'ΦΙΝΛΑΝΔΙΑ',
    'FRANCE' => 'ΓΑΛΛΙΑ',
    'FRENCH GUIANA' => 'ΓΑΛΛΙΚΗ ΓΟΥΪΑΝΑ',
    'FRENCH POLYNESIA' => 'ΓΑΛΛΙΚΗ ΓΟΥΪΑΝΑ',
    'GABON' => 'ΓΚΑΜΠΟΝ',
    'GAMBIA' => 'ΓΚΑΜΒΙΑ',
    'GEORGIA' => 'ΓΕΩΡΓΙΑ',
    'GERMANY' => 'ΓΕΡΜΑΝΙΑ',
    'GHANA' => 'ΓΚΑΝΑ',
    'GIBRALTAR' => 'ΓΙΒΡΑΛΤΑΡ',
    'GREECE' => 'ΕΛΛΑΔΑ',
    'GREENLAND' => 'ΓΡΟΙΛΑΝΔΙΑ',
    'GUADELOUPE' => 'ΓΟΥΑΔΕΛΟΥΠΗ',
    'GUAM' => 'ΓΚΟΥΑΜ',
    'GUATEMALA' => 'ΓΟΥΑΤΕΜΑΛΑ',
    'GUINEA' => 'ΓΟΥΪΝΕΑ',
    'GUYANA' => 'ΓΚΟΥΪΑΝΑ',
    'HAITI' => 'ΑΪΤΗ',
    'HONDURAS' => 'ΟΝΔΟΥΡΑ',
    'HONG KONG' => 'ΧΟΝΓΚ ΚΟΝΓΚ',
    'HUNGARY' => 'ΟΥΓΓΑΡΙΑ',
    'ICELAND' => 'ΙΣΛΑΝΔΙΑ',
    'IFNI' => 'ΙΝΦΙ',
    'INDIA' => 'ΙΝΔΙΑ',
    'INDONESIA' => 'ΙΝΔΟΝΗΣΙΑ',
    'IRAN' => 'ΙΡΑΝ',
    'IRAQ' => 'ΙΡΑΚ',
    'IRELAND' => 'ΙΡΛΑΝΔΙΑ',
    'ISRAEL' => 'ΙΣΡΑΗΛ',
    'ITALY' => 'ΙΤΑΛΙΑ',
    'IVORY COAST' => 'ΑΚΤΗ ΕΛΕΦΑΝΤΟΣΤΟΥ',
    'JAMAICA' => 'ΤΖΑΜΑΪΚΑ',
    'JAPAN' => 'ΙΑΠΩΝΙΑ',
    'JORDAN' => 'ΙΟΡΔΑΝΙΑ',
    'KAZAKHSTAN' => 'ΚΑΖΑΚΣΤΑΝ',
    'KENYA' => 'ΚΕΝΥΑ',
    'KOREA' => 'ΚΟΡΕΑ',
    'KOREA, SOUTH' => 'ΝΟΤΙΑ ΚΟΡΕΑ',
    'KUWAIT' => 'ΚΟΥΒΕΪΤ',
    'KYRGYZSTAN' => 'ΚΟΥΡΔΙΣΤΑΝ',
    'LAOS' => 'ΛΑΟΣ',
    'LATVIA' => 'ΛΕΤΟΝΙΑ',
    'LEBANON' => 'ΛΙΒΑΝΟΣ',
    'LEEWARD ISLANDS' => 'ΥΠΗΝΕΜΑ ΝΗΣΙΑ',
    'LESOTHO' => 'ΛΕΣΟΤΟ',
    'LIBYA' => 'ΛΙΒΥΗ',
    'LIECHTENSTEIN' => 'ΛΙΧΤΕΝΣΤΑΪΝ',
    'LITHUANIA' => 'ΛΙΘΟΥΑΝΙΑ',
    'LUXEMBOURG' => 'ΛΟΥΞΕΜΒΟΥΡΓΟ',
    'MACAO' => 'ΜΑΚΑΟ',
    'MACEDONIA' => 'ΜΑΚΕΔΟΝΙΑ',
    'MADAGASCAR' => 'ΜΑΔΑΓΑΣΚΑΡΗ',
    'MALAWI' => 'ΜΑΛΑΟΥΙ',
    'MALAYSIA' => 'ΜΑΛΑΙΣΙΑ',
    'MALDIVES' => 'ΜΑΛΔΙΒΕΣ',
    'MALI' => 'ΜΑΛΙ',
    'MALTA' => 'ΜΑΛΤΑ',
    'MARTINIQUE' => 'ΜΑΡΤΙΝΙΚΑ',
    'MAURITANIA' => 'ΜΑΥΡΙΤΑΝΙΑ',
    'MAURITIUS' => 'ΜΑΥΡΙΚΙΟΣ',
    'MELANESIA' => 'ΜΕΛΑΝΕΣΙΑ',
    'MEXICO' => 'ΜΕΞΙΚΟ',
    'MOLDOVIA' => 'ΜΟΛΔΑΒΙΑ',
    'MONACO' => 'ΜΟΝΑΚΟ',
    'MONGOLIA' => 'ΜΟΓΓΟΛΙΑ',
    'MOROCCO' => 'ΜΑΡΟΚΟ',
    'MOZAMBIQUE' => 'ΜΟΖΑΜΒΙΚΗ',
    'MYANAMAR' => 'ΜΙΑΝΜΑΡ',
    'NAMIBIA' => 'ΝΑΜΙΜΠΙΑ',
    'NEPAL' => 'ΝΕΠΑΛ',
    'NETHERLANDS' => 'ΚΑΤΩ ΧΩΡΕΣ',
    'NETHERLANDS ANTILLES' => 'ΟΛΛΑΝΔΙΚΕΣ ΑΝΤΙΛΛΕΣ',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'ΟΛΛΑΝΔΙΚΕΣ ΑΝΤΙΛΛΕΣ ΟΥΔΕΤΕΡΗ ΖΩΝΗ',
    'NEW CALADONIA' => 'ΝΕΑ ΚΑΛΑΔΟΝΙΑ',
    'NEW HEBRIDES' => 'ΝΕΕΣ ΕΒΡΙΔΕΣ',
    'NEW ZEALAND' => 'ΝΕΑ ΖΗΛΑΝΔΙΑ',
    'NICARAGUA' => 'ΝΙΚΑΡΑΓΟΥΑ',
    'NIGER' => 'ΝΙΓΗΡΑΣ',
    'NIGERIA' => 'ΝΙΓΗΡΙΑ',
    'NORFOLK ISLAND' => 'ΝΗΣΙ ΝΟΡΦΟΛΚ',
    'NORWAY' => 'ΝΟΡΒΗΓΙΑ',
    'OMAN' => 'ΟΜΑΝ',
    'OTHER' => 'ΑΛΛΟ',
    'PACIFIC ISLAND' => 'ΝΗΣΙΑ ΤΟΥ ΕΙΡΗΝΙΚΟΥ',
    'PAKISTAN' => 'ΠΑΚΙΣΤΑΝ',
    'PANAMA' => 'ΠΑΝΑΜΑ',
    'PAPUA NEW GUINEA' => 'ΠΑΠΟΥΑ ΝΕΑ ΓΟΥΙΝΕΑ',
    'PARAGUAY' => 'ΠΑΡΑΓΟΥΑΗ',
    'PERU' => 'ΠΕΟΡΥ',
    'PHILIPPINES' => 'ΦΙΛΙΠΠΙΝΕΣ',
    'POLAND' => 'ΠΟΛΩΝΙΑ',
    'PORTUGAL' => 'ΠΟΡΤΟΛΑΛΙΑ',
    'PORTUGUESE TIMOR' => 'ΠΟΡΤΟΓΑΛΙΚΗ ΤΙΜΟΡ',
    'PUERTO RICO' => 'ΠΟΥΕΡΤΟ ΡΙΚΟ',
    'QATAR' => 'ΚΑΤΑΡ',
    'REPUBLIC OF BELARUS' => 'ΔΗΜΟΚΡΑΤΙΑ ΤΗΣ ΛΕΥΚΟΡΩΣΙΑΣ',
    'REPUBLIC OF SOUTH AFRICA' => 'ΔΗΜΟΚΡΑΤΙΑΣ ΤΗΣ ΝΟΤΙΟΥ ΑΦΡΙΚΗΣ',
    'REUNION' => 'ΡΕΟΥΝΙΟΝ',
    'ROMANIA' => 'ΡΟΥΜΑΝΙΑ',
    'RUSSIA' => 'ΡΩΣΙΑ',
    'RWANDA' => 'ΡΟΥΑΝΤΑ',
    'RYUKYU ISLANDS' => 'ΝΗΣΙΑ  ΡΥΟΥΚΥΟΥ',
    'SABAH' => 'ΣΑΒΑΗ',
    'SAN MARINO' => 'ΣΑΝ ΜΑΡΙΝΟ',
    'SAUDI ARABIA' => 'ΣΑΟΥΔΙΚΗ ΑΡΑΒΙΑ',
    'SENEGAL' => 'ΣΕΝΕΓΑΛΗ',
    'SERBIA' => 'ΣΕΡΒΙΑ',
    'SEYCHELLES' => 'ΣΕΫΧΕΛΛΕΣ',
    'SIERRA LEONE' => 'ΣΙΕΡΡΑ ΛΕΟΝΕ',
    'SINGAPORE' => 'ΣΙΓΚΑΠΟΥΡΗ',
    'SLOVAKIA' => 'ΣΛΟΒΑΚΙΑ',
    'SLOVENIA' => 'ΣΛΟΒΕΝΙΑ',
    'SOMALILIAND' => 'ΣΟΜΑΛΙΛΑΝΔΗ',
    'SOUTH AFRICA' => 'ΝΟΤΙΑ ΑΦΡΙΚΗ',
    'SOUTH YEMEN' => 'ΝΟΤΙΑ ΥΕΜΕΝΗ',
    'SPAIN' => 'ΙΣΠΑΝΙΑ',
    'SPANISH SAHARA' => 'ΙΣΠΑΝΙΚΗ ΣΑΧΑΡΑ',
    'SRI LANKA' => 'ΣΡΙ ΛΑΝΚΑ',
    'ST. KITTS AND NEVIS' => 'ΑΓΙΟΣ ΧΡΙΣΤΟΦΟΡΟΣ ΚΑΙ ΝΕΒΙΣ ΟΔΟΣ',
    'ST. LUCIA' => 'ΟΔΟΣ ΛΟΥΙΣΙΑ',
    'SUDAN' => 'ΣΟΥΔΑΝ',
    'SURINAM' => 'ΣΟΥΡΙΝΑΜ',
    'SW AFRICA' => 'NOTIODYTIKH AFRIKH',
    'SWAZILAND' => 'ΖΟΥΑΖΙΛΑΝΔΗ',
    'SWEDEN' => 'ΣΟΥΗΔΙΑ',
    'SWITZERLAND' => 'ΕΛΒΕΤΙΑ',
    'SYRIA' => 'ΣΥΡΙΑ',
    'TAIWAN' => 'ΤΑΪΒΑΝ',
    'TAJIKISTAN' => 'ΤΑΤΖΙΚΙΣΤΑΝ',
    'TANZANIA' => 'ΤΑΝΖΑΝΙΑ',
    'THAILAND' => 'ΤΑΪΛΑΝΔΗ',
    'TONGA' => 'ΤΟΝΓΚΑ',
    'TRINIDAD' => 'ΤΡΙΝΙΝΤΑΝΤ',
    'TUNISIA' => 'ΤΥΝΗΣΙΑ',
    'TURKEY' => 'ΤΟΥΡΚΙΑ',
    'UGANDA' => 'ΟΥΓΚΑΝΤΑ',
    'UKRAINE' => 'ΟΥΚΡΑΝΙΑ',
    'UNITED ARAB EMIRATES' => 'ΗΝΩΜΕΝΑ ΑΡΑΒΙΚΑ ΕΜΙΡΑΤΑ',
    'UNITED KINGDOM' => 'ΗΝΩΜΕΝΟ ΒΑΣΙΛΕΙΟ',
    'URUGUAY' => 'ΟΥΡΟΥΓΟΥΑΗ',
    'US PACIFIC ISLAND' => 'ΗΠΑ ΝΗΣΙΑ ΤΟΥ ΕΙΡΗΝΙΚΟΥ',
    'US VIRGIN ISLANDS' => 'ΑΜΕΡΙΚΑΝΙΚΕΣ ΠΑΡΘΕΝΟΙ ΝΗΣΟΙ',
    'USA' => 'ΗΠΑ',
    'UZBEKISTAN' => 'ΟΥΖΜΠΕΚΙΣΤΑΝ',
    'VANUATU' => 'ΒΑΝΟΥΑΤΟΥ',
    'VATICAN CITY' => 'ΠΟΛΗ ΤΟΥ ΒΑΤΙΚΑΝΟΥ',
    'VENEZUELA' => 'ΒΕΝΕΖΟΥΕΛΑ',
    'VIETNAM' => 'ΒΙΕΤΝΑΜ',
    'WAKE ISLAND' => 'ΝΗΣΟΣ ΓΟΥΕΪΚ',
    'WEST INDIES' => 'ΔΥΤΙΚΗ ΙΝΔΙΑ',
    'WESTERN SAHARA' => 'ΔΥΤΙΚΗ ΣΑΧΑΡΑ',
    'YEMEN' => 'ΥΕΜΕΝΗ',
    'ZAIRE' => 'ΖΑΪΡ',
    'ZAMBIA' => 'ΖΑΜΠΙΑ',
    'ZIMBABWE' => 'ΖΙΜΠΑΜΠΟΥΕ',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'ΜΕΓΑΛΟ-5 (Ταϊβάν και Χονγκ Κονγκ)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS Κυριλλικά)',
    'CP1252' => 'CP1252 (Κράτη μέλη της Δυτικής Ευρώπης)',
    'EUC-CN' => 'EUC-CN (Απλοποιημένα Κινέζικα GB2312)',
    'EUC-JP' => 'EUC-JP (Unix Ιαπωνικά)',
    'EUC-KR' => 'EUC-KR (Κορεάτικα)',
    'EUC-TW' => 'EUC-TW (Ταϊβανέζικα)',
    'ISO-2022-JP' => 'ISO-2022-JP (Ιαπωνικά)',
    'ISO-2022-KR' => 'ISO-2022-KR (Κορεάτικα)',
    'ISO-8859-1' => 'ISO-8859-1 (Δυτικής Ευρώπης και ΗΠΑ)',
    'ISO-8859-2' => 'ISO-8859-2 (Κεντρικής και Ανατολικής Ευρώπης)',
    'ISO-8859-3' => 'ISO-8859-3 (Λατινικά 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Λατινικά 4)',
    'ISO-8859-5' => 'ISO-8859-5 (Κυριλλικά)',
    'ISO-8859-6' => 'ISO-8859-6 Αραβικά)',
    'ISO-8859-7' => 'ISO-8859-7 (Ελληνικά)',
    'ISO-8859-8' => 'ISO-8859-8 (Εβραϊκά)',
    'ISO-8859-9' => 'ISO-8859-9 (Λατινικά 5)',
    'ISO-8859-10' => 'ISO-8859-10 (Λατινικά 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Λατινικά 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Λατινικά 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Λατινικά 9)',
    'KOI8-R' => 'KOI8-R (Κυριλλική Ρωσική)',
    'KOI8-U' => 'KOI8-U (Κυριλλική Ουκρανική)',
    'SJIS' => 'SJIS (MS Ιαπωνικά)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'Αφρική/Αλγέρι',
    'Africa/Luanda' => 'Αφρική/Λουάντα',
    'Africa/Porto-Novo' => 'Αφρική/Πόρτο-Νόβο',
    'Africa/Gaborone' => 'Αφρική/Γκαμπορόνε',
    'Africa/Ouagadougou' => 'Αφρική/Ουαγκαντούγκου',
    'Africa/Bujumbura' => 'Αφρική/Μπουζουμπούρα',
    'Africa/Douala' => 'Αφρική/Ντουάλα',
    'Atlantic/Cape_Verde' => 'Ατλαντικού/Πράσινο_Ακρωτήριο',
    'Africa/Bangui' => 'Αφρική/Μπανγκουί',
    'Africa/Ndjamena' => 'Αφρική/Ντζαμένα',
    'Indian/Comoro' => 'Ινδικό/Κομόρες',
    'Africa/Kinshasa' => 'Αφρική/Κινσάσα',
    'Africa/Lubumbashi' => 'Αφρική/Λουμπουμπάσι',
    'Africa/Brazzaville' => 'Αφρική/Μπραζαβίλ',
    'Africa/Abidjan' => 'Αφρική/Αμπιτζάν',
    'Africa/Djibouti' => 'Αφρική/Τζιμπουτί',
    'Africa/Cairo' => 'Αφρική/Κάιρο',
    'Africa/Malabo' => 'Αφρική/Μαλάμπο',
    'Africa/Asmera' => 'Αφρική/Ασμέρα',
    'Africa/Addis_Ababa' => 'Αφρική/Αντίς_Αμπέμπα',
    'Africa/Libreville' => 'Αφρική/Λιμπρεβίλ',
    'Africa/Banjul' => 'Αφρική/Μπαντζούλ',
    'Africa/Accra' => 'Αφρική/Άκρα',
    'Africa/Conakry' => 'Αφρική/Κόνακρι',
    'Africa/Bissau' => 'Αφρική/Μπισσάου',
    'Africa/Nairobi' => 'Αφρική/Ναϊρόμπι',
    'Africa/Maseru' => 'Αφρική/Μασερού',
    'Africa/Monrovia' => 'Αφρική/Μονρόβια',
    'Africa/Tripoli' => 'Αφρική/Τρίπολη',
    'Indian/Antananarivo' => 'Ινδικός/Ανταναναρίβο',
    'Africa/Blantyre' => 'Αφρική/Μπλαντίρε',
    'Africa/Bamako' => 'Αφρική/Μπαμάκο',
    'Africa/Nouakchott' => 'Αφρική/Νουαξότ',
    'Indian/Mauritius' => 'Ινδικός/Μαυρίκιος',
    'Indian/Mayotte' => 'Ινδικός/Μαγιότ',
    'Africa/Casablanca' => 'Αφρική/Καζαμπλάνκα',
    'Africa/El_Aaiun' => 'Αφρική/Ελ_Αγιούν',
    'Africa/Maputo' => 'Αφρική/Μαπούτο',
    'Africa/Windhoek' => 'Αφρική/Γουίντχουκ',
    'Africa/Niamey' => 'Αφρική/Νιαμέι',
    'Africa/Lagos' => 'Αφρική/Λαγός',
    'Indian/Reunion' => 'Αφρική/Ρεουνιόν',
    'Africa/Kigali' => 'Αφρική/Κιγκάλι',
    'Atlantic/St_Helena' => 'Ατλαντικός/Αγία_Ελένη',
    'Africa/Sao_Tome' => 'Αφρική/Σάο_Τομέ',
    'Africa/Dakar' => 'Αφρική/Ντακάρ',
    'Indian/Mahe' => 'Ινδικός/Μαέ',
    'Africa/Freetown' => 'Αφρική/Φρίταουν',
    'Africa/Mogadishu' => 'Αφρική/Μογκαντίσου',
    'Africa/Johannesburg' => 'Αφρική/Γιοχάνεσμπουργκ',
    'Africa/Khartoum' => 'Αφρική/Χαρτούμ',
    'Africa/Mbabane' => 'Αφρική/Μπαμπάνε',
    'Africa/Dar_es_Salaam' => 'Αφρική/Νταρ_ες_Σαλάμ',
    'Africa/Lome' => 'Αφρική/Λομέ',
    'Africa/Tunis' => 'Αφρική/Τύνιδα',
    'Africa/Kampala' => 'Αφρική/Καμπάλα',
    'Africa/Lusaka' => 'Αφρική/Λουσάκα',
    'Africa/Harare' => 'Αφρική/Χαράρε',
    'Antarctica/Casey' => 'Ανταρκτική/Κάσεϊ',
    'Antarctica/Davis' => 'Ανταρκτική/Ντέιβις',
    'Antarctica/Mawson' => 'Ανταρκτική/Μοσόν',
    'Indian/Kerguelen' => 'Ινδικός/Κεργκελέν',
    'Antarctica/DumontDUrville' => 'Ανταρκτική/Ντουμόν',
    'Antarctica/Syowa' => 'Ανταρκτική/Σιόβα',
    'Antarctica/Vostok' => 'Ανταρκτική/Βοστόκ',
    'Antarctica/Rothera' => 'Ανταρκτική/Ροθέρα',
    'Antarctica/Palmer' => 'Ανταρκτική/Παλμέρ',
    'Antarctica/McMurdo' => 'Ανταρκτική/McMurdo',
    'Asia/Kabul' => 'Ασία/Καμπούλ',
    'Asia/Yerevan' => 'Ασία/Ερεβάν',
    'Asia/Baku' => 'Ασία/Μπακού',
    'Asia/Bahrain' => 'Ασία/Μπαχρέιν',
    'Asia/Dhaka' => 'Ασία/Ντάκα',
    'Asia/Thimphu' => 'Ασία/Τιμπού',
    'Indian/Chagos' => 'Ινδικός/Τσάγκος',
    'Asia/Brunei' => 'Ασία/Μπρουνέι',
    'Asia/Rangoon' => 'Ασία/Ρανγκούν',
    'Asia/Phnom_Penh' => 'Ασία/Πνομ_Πενχ',
    'Asia/Beijing' => 'Ασία/Πεκίνο',
    'Asia/Harbin' => 'Ασία/Χαρμπίν',
    'Asia/Shanghai' => 'Ασία/Σαγκάη',
    'Asia/Chongqing' => 'Ασία/Τσονγκκίνγκ',
    'Asia/Urumqi' => 'Ασία/Ουρούμκι',
    'Asia/Kashgar' => 'Ασία/Κάσι',
    'Asia/Hong_Kong' => 'Ασία/Χονγκ_Χονγκ',
    'Asia/Taipei' => 'Ασία/Ταϊπέι',
    'Asia/Macau' => 'Ασία/Μακάου',
    'Asia/Nicosia' => 'Ασία/Λευκωσία',
    'Asia/Tbilisi' => 'Ασία/Τιφλίδα',
    'Asia/Dili' => 'Ασία/Ντίλι',
    'Asia/Calcutta' => 'Ασία/Καλκούτα',
    'Asia/Jakarta' => 'Ασία/Τζακάρτα',
    'Asia/Pontianak' => 'Ασία/Ποντιανάκ',
    'Asia/Makassar' => 'Ασία/Μακασσάρ',
    'Asia/Jayapura' => 'Ασία/Τζαγιαπούρα',
    'Asia/Tehran' => 'Ασία/Τεχεράνη',
    'Asia/Baghdad' => 'Ασία/Τεχεράνη',
    'Asia/Jerusalem' => 'Ασία/Βαγδάτη',
    'Asia/Tokyo' => 'Ασία/Τόκυο',
    'Asia/Amman' => 'Ασία/Αμμάν',
    'Asia/Almaty' => 'Ασία/Αλμάτι',
    'Asia/Qyzylorda' => 'Ασία/Qyzylorda',
    'Asia/Aqtobe' => 'Ασία/Ακτόμπ',
    'Asia/Aqtau' => 'Ασία/Ακτάου',
    'Asia/Oral' => 'Ασία/Οράλ',
    'Asia/Bishkek' => 'Ασία/Μπισκέκ',
    'Asia/Seoul' => 'Ασία/Σεούλ',
    'Asia/Pyongyang' => 'Ασία/Πιονγκγιάνγκ',
    'Asia/Kuwait' => 'Ασία/Κουβέιτ',
    'Asia/Vientiane' => 'Ασία/Βιεντιάν',
    'Asia/Beirut' => 'Ασία/Βηρυτός',
    'Asia/Kuala_Lumpur' => 'Ασία/Κουάλα Λουμπούρ',
    'Asia/Kuching' => 'Ασία/Κουτσίνγκ',
    'Indian/Maldives' => 'Ινδικός/Μαλδίβες',
    'Asia/Hovd' => 'Ααία/Χοβντ',
    'Asia/Ulaanbaatar' => 'Ασία/Ουλάν Μπατόρ',
    'Asia/Choibalsan' => 'Ασία/Σουαμπαλσάν',
    'Asia/Katmandu' => 'Ασία/Κατμαντού',
    'Asia/Muscat' => 'Ασία/Μουσκάτ',
    'Asia/Karachi' => 'Ασία/Καράτσι',
    'Asia/Gaza' => 'Ασία/Γάζα',
    'Asia/Manila' => 'Ασία/Μανίλα',
    'Asia/Qatar' => 'Ασία/Κατάρ',
    'Asia/Riyadh' => 'Ασία/Ριάντ',
    'Asia/Singapore' => 'Ασία/Σιγκαπούρη',
    'Asia/Colombo' => 'Ασία/Κολόμπο',
    'Asia/Damascus' => 'Ασία/Δαμασκός',
    'Asia/Dushanbe' => 'Ασία/Ντουσάνμπι',
    'Asia/Bangkok' => 'Ασία/Μπανγκόκ',
    'Asia/Ashgabat' => 'Ασία/Ασγκαμπάτ',
    'Asia/Dubai' => 'Ασία/Ντουμπάι',
    'Asia/Samarkand' => 'Ασία/Σαμαρκάνδη',
    'Asia/Tashkent' => 'Ασία/Τασκένδη',
    'Asia/Saigon' => 'Ασία/Σαϊγκόν',
    'Asia/Aden' => 'Ασία/Άντεν',
    'Australia/Darwin' => 'Αυστραλία/Δαρβίνος',
    'Australia/Perth' => 'Αυστραλία/Περθ',
    'Australia/Brisbane' => 'Αυστραλία/Μπρίσμπαν',
    'Australia/Lindeman' => 'Αυστραλία/Lindeman',
    'Australia/Adelaide' => 'Αυστραλία/Αδελαΐδα',
    'Australia/Hobart' => 'Αυστραλία/Χόμπαρτ',
    'Australia/Currie' => 'Αυστραλία/Currie',
    'Australia/Melbourne' => 'Αυστραλία/Μελβούρνη',
    'Australia/Sydney' => 'Αυστραλία/Σίδνεϊ',
    'Australia/Broken_Hill' => 'Αυστραλία/Μπρόκεν_Χιλ',
    'Indian/Christmas' => 'Ινδικός/Χριστούγεννα',
    'Pacific/Rarotonga' => 'Ειρηνικός/',
    'Indian/Cocos' => 'Ινδικός/Κόκος',
    'Pacific/Fiji' => 'Ειρηνικός/Φίτζι',
    'Pacific/Gambier' => 'Ειρηνικός/Γκάμπιερ',
    'Pacific/Marquesas' => 'Ειρηνικός/Μαρκέσας',
    'Pacific/Tahiti' => 'Ειρηνικός/Ταϊτή',
    'Pacific/Guam' => 'Ειρηνικός/Γκουάμ',
    'Pacific/Tarawa' => 'Ειρηνικός/Ταράουα',
    'Pacific/Enderbury' => 'Ειρηνικός/Εντέρμπουρι',
    'Pacific/Kiritimati' => 'Ειρηνικός/Κιριτιμάτι',
    'Pacific/Saipan' => 'Ειρηνικός/Σαϊπάν',
    'Pacific/Majuro' => 'Ειρηνικός/Μαζούρο',
    'Pacific/Kwajalein' => 'Ειρηνικός/Kwajalein',
    'Pacific/Truk' => 'Ειρηνικός/Τρουκ',
    'Pacific/Pohnpei' => 'Ειρηνικός/Πονπέι',
    'Pacific/Kosrae' => 'Ειρηνικός/Κοσράε',
    'Pacific/Nauru' => 'Ειρηνικός/Ναούρου',
    'Pacific/Noumea' => 'Ειρηνικός/Νουμέα',
    'Pacific/Auckland' => 'Ειρηνικός/Όκλαντ',
    'Pacific/Chatham' => 'Ειρηνικός/',
    'Pacific/Niue' => 'Ειρηνικός/Νιούε',
    'Pacific/Norfolk' => 'Ειρηνικός/Νόρφολκ',
    'Pacific/Palau' => 'Ειρηνικός/Παλάου',
    'Pacific/Port_Moresby' => 'Ειρηνικός/Πορτ Μόρεσμπι',
    'Pacific/Pitcairn' => 'Ειρηνικός/Πίτκερν',
    'Pacific/Pago_Pago' => 'Ειρηνικός/Πάγκο_Πάγκο',
    'Pacific/Apia' => 'Ειρηνικός/Άπια',
    'Pacific/Guadalcanal' => 'Ειρηνικός/Γκουανταλκανάλ',
    'Pacific/Fakaofo' => 'Ειρηνικός/',
    'Pacific/Tongatapu' => 'Ειρηνικός/Τονγκατάπου',
    'Pacific/Funafuti' => 'Ειρηνικός/Φουναφούτι',
    'Pacific/Johnston' => 'Ειρηνικός/Johnston',
    'Pacific/Midway' => 'Ειρηνικός/Μίντγουεϊ',
    'Pacific/Wake' => 'Ειρηνικός/Γουέικ',
    'Pacific/Efate' => 'Ειρηνικός/Εφάτε',
    'Pacific/Wallis' => 'Ειρηνικός/Γουάλις',
    'Europe/London' => 'Ευρώπη/Λονδίνο',
    'Europe/Dublin' => 'Ευρώπη/Δουβλίνο',
    'WET' => 'Υγρός',
    'CET' => 'Ώρα Κεντρικής Ευρώπης',
    'MET' => 'MET',
    'EET' => 'EET',
    'Europe/Tirane' => 'Ευρώπη/Τίρανα',
    'Europe/Andorra' => 'Ευρώπη/Ανδόρα',
    'Europe/Vienna' => 'Ευρώπη/Βιέννη',
    'Europe/Minsk' => 'Ευρώπη/Μινσκ',
    'Europe/Brussels' => 'Ευρώπη/Βρυξέλλες',
    'Europe/Sofia' => 'Ευρώπη/Σόφια',
    'Europe/Prague' => 'Ευρώπη/Πράγα',
    'Europe/Copenhagen' => 'Ευρώπη/Κοπεγχάγη',
    'Atlantic/Faeroe' => 'Ατλαντικός/Φερόε',
    'America/Danmarkshavn' => 'Αμερική/Ντάνμαρκσαβν',
    'America/Scoresbysund' => 'Αμερική/Scoresbysund',
    'America/Godthab' => 'Αμερική/Godthab',
    'America/Thule' => 'Αμερική/Θούλη',
    'Europe/Tallinn' => 'Ευρώπη/Ταλίν',
    'Europe/Helsinki' => 'Ευρώπη/Ελσίνκι',
    'Europe/Paris' => 'Ευρώπη/Παρίσι',
    'Europe/Berlin' => 'Ευρώπη/Βερολίνο',
    'Europe/Gibraltar' => 'Ευρώπη/Γιβραλτάρ',
    'Europe/Athens' => 'Ευρώπη/Αθήνα',
    'Europe/Budapest' => 'Ευρώπη/Βουδαπέστη',
    'Atlantic/Reykjavik' => 'Ατλαντικός/Ρέικιαβικ',
    'Europe/Rome' => 'Ευρώπη/Ρώμη',
    'Europe/Riga' => 'Ευρώπη/Ρίγα',
    'Europe/Vaduz' => 'Ευρώπη/Βαντούζ',
    'Europe/Vilnius' => 'Ευρώπη/Βίλνιους',
    'Europe/Luxembourg' => 'Ευρώπη/Λουξεμβούργο',
    'Europe/Malta' => 'Ευρώπη/Μάλτα',
    'Europe/Chisinau' => 'Ευρώπη/Κισινάου',
    'Europe/Monaco' => 'Ευρώπη/Μονακό',
    'Europe/Amsterdam' => 'Ευρώπη/Άμστερνταμ',
    'Europe/Oslo' => 'Ευρώπη/Όσλο',
    'Europe/Warsaw' => 'Ευρώπη/Βαρσοβία',
    'Europe/Lisbon' => 'Ευρώπη/Λισαβόνα',
    'Atlantic/Azores' => 'Ατλαντικός/Αζόρες',
    'Atlantic/Madeira' => 'Ατλαντικός/Μαδέρα',
    'Europe/Bucharest' => 'Ευρώπη/Βουκουρέστι',
    'Europe/Kaliningrad' => 'Ευρώπη/Καλίνινγκραντ',
    'Europe/Moscow' => 'Ευρώπη/Μόσχα',
    'Europe/Samara' => 'Ευρώπη/Σαμάρα',
    'Asia/Yekaterinburg' => 'Ασία/Εκατερίνενμπουργκ',
    'Asia/Omsk' => 'Ασία/Ομσκ',
    'Asia/Novosibirsk' => 'Ασία/Νοβοσιμπίρσκ',
    'Asia/Krasnoyarsk' => 'Ασία/Κρασνογιάρσκ',
    'Asia/Irkutsk' => 'Ασία/Ιρκούτσκ',
    'Asia/Yakutsk' => 'Ασία/Γιάκουτσκ',
    'Asia/Vladivostok' => 'Ασία/Βλαδιβοστόκ',
    'Asia/Sakhalin' => 'Ασία/Σαχαλίνη',
    'Asia/Magadan' => 'Ασία/Μαγκαντάν',
    'Asia/Kamchatka' => 'Ασία/Καμτσάτκα',
    'Asia/Anadyr' => 'Ασία/Αναντίρ',
    'Europe/Belgrade' => 'Ευρώπη/Βελιγράδι',
    'Europe/Madrid' => 'Ευρώπη/Μαδρίτη',
    'Africa/Ceuta' => 'Αφρική/Θέουτα',
    'Atlantic/Canary' => 'Ατλαντικός/Κανάρι',
    'Europe/Stockholm' => 'Ευρώπη/Στοκχόλμη',
    'Europe/Zurich' => 'Ευρώπη/Ζυρίχη',
    'Europe/Istanbul' => 'Ευρώπη/Κωνσταντινούπολη',
    'Europe/Kiev' => 'Ευρώπη/Κίεβο',
    'Europe/Uzhgorod' => 'Ευρώπη/Ούζγκοροντ',
    'Europe/Zaporozhye' => 'Ευρώπη/Ζαπορίζια',
    'Europe/Simferopol' => 'Ευρώπη/Συμφερούπολη',
    'America/New_York' => 'Αμερική/Νέα_Υόρκη',
    'America/Chicago' => 'Αμερική/Σικάγο',
    'America/North_Dakota/Center' => 'Αμερική/',
    'America/Denver' => 'Αμερική/Ντένβερ',
    'America/Los_Angeles' => 'Αμερική/Λος Άντζελες',
    'America/Juneau' => 'Αμερική/Τζούνο',
    'America/Yakutat' => 'Αμερική/Γιακούτατ',
    'America/Anchorage' => 'Αμερική/Άνκορατζ',
    'America/Nome' => 'Αμερική/Νόουμ',
    'America/Adak' => 'Αμερική/Αλάσκα',
    'Pacific/Honolulu' => 'Αμερική/Χονολουλού',
    'America/Phoenix' => 'Αμερική/Phoenix',
    'America/Boise' => 'Αμερική/Μπουάζ',
    'America/Indiana/Indianapolis' => 'Αμερική/Ιντιάνα/Ινδιανάπολη',
    'America/Indiana/Marengo' => 'Αμερική/Ιντιάνα/Μαρένγκο',
    'America/Indiana/Knox' => 'Αμερική/Ιντιάνα/Νοξ',
    'America/Indiana/Vevay' => 'Αμερική/Ινδία/Vevay',
    'America/Kentucky/Louisville' => 'Αμερική/Κεντάκι/Λούισβιλ',
    'America/Kentucky/Monticello' => 'Αμερική/Κεντάκι/Μοντισέλλο',
    'America/Detroit' => 'Αμερική/Detroit',
    'America/Menominee' => 'Αμερική/Μενομίνι',
    'America/St_Johns' => 'Αμερική/Αγ_Ιωάννη',
    'America/Goose_Bay' => 'Αμερική/Γκους Μπέι',
    'America/Halifax' => 'Αμερική/Halifax',
    'America/Glace_Bay' => 'Αμερική/Glace_Bay',
    'America/Montreal' => 'Αμερική/Μόντρεαλ',
    'America/Toronto' => 'Αμερική/Τορόντο',
    'America/Thunder_Bay' => 'Αμερική/Θάντερ_Μπέι',
    'America/Nipigon' => 'Αμερική/Νίπιγκον',
    'America/Rainy_River' => 'Αμερική/Ρέινι_Ρίβερ',
    'America/Winnipeg' => 'Αμερική/Γουίνιπεγκ',
    'America/Regina' => 'Αμερική/Ρετζίνα',
    'America/Swift_Current' => 'Αμερική/Swift_Current',
    'America/Edmonton' => 'Αμερική/Έντμοντον',
    'America/Vancouver' => 'Αμερική/Βανκούβερ',
    'America/Dawson_Creek' => 'Αμερική/Κολπίσκος_Dawson',
    'America/Pangnirtung' => 'Αμερική/Pangnirtung',
    'America/Iqaluit' => 'Αμερική/Ικάλουτι',
    'America/Coral_Harbour' => 'Αμερική/Coral_Harbour',
    'America/Rankin_Inlet' => 'Αμερική/Ρέινκιν_Ίνλετ',
    'America/Cambridge_Bay' => 'Αμερική/Κέμπριτζ_Μπέι',
    'America/Yellowknife' => 'Αμερική/Γέλοουναϊφ',
    'America/Inuvik' => 'Αμερική/Ινουβίκ',
    'America/Whitehorse' => 'Αμερική/Ουάιτχορς',
    'America/Dawson' => 'Αμερική/Dawson',
    'America/Cancun' => 'Αμερική/Κανκούν',
    'America/Merida' => 'Αμερική/Μερίδα',
    'America/Monterrey' => 'Αμερική/Μοντερέι',
    'America/Mexico_City' => 'Αμερική/Μεξικό_Πόλη',
    'America/Chihuahua' => 'Αμερική/Τσιουάουα',
    'America/Hermosillo' => 'Αμερική/Ερμόσιλλο',
    'America/Mazatlan' => 'Αμερική/Μαζατλάν',
    'America/Tijuana' => 'Αμερική/Τιχουάνα',
    'America/Anguilla' => 'Αμερική/Ανγκουίλα',
    'America/Antigua' => 'Αμερική/Αντίγκουα',
    'America/Nassau' => 'Αμερική/Νασσάου',
    'America/Barbados' => 'Αμερική/Μπαρμπάντος',
    'America/Belize' => 'Αμερική/Μπελίζ',
    'Atlantic/Bermuda' => 'Αμερική/Βερμούδα',
    'America/Cayman' => 'Αμερική/Καϋμάν',
    'America/Costa_Rica' => 'Αμερική/Κόστα_Ρίκα',
    'America/Havana' => 'Αμερική/Χαβάνα',
    'America/Dominica' => 'Αμερική/Ντομίνικα',
    'America/Santo_Domingo' => 'Αμερική/Σάντο_Ντομίνγκο',
    'America/El_Salvador' => 'Αμερική/Ελ_Σαλβαδόρ',
    'America/Grenada' => 'Αμερική/Γρενάδα',
    'America/Guadeloupe' => 'Αμερική/Γουαδελούπη',
    'America/Guatemala' => 'Αμερική/Γουατεμάλα',
    'America/Port-au-Prince' => 'Αμερική/Πορτ-ο-Πρενς',
    'America/Tegucigalpa' => 'Αμερική/Τεγκουσιγκάλπα',
    'America/Jamaica' => 'Αμερική/Τζαμάικα',
    'America/Martinique' => 'Αμερική/Μαρτινίκα',
    'America/Montserrat' => 'Αμερική/Μοντσεράτ',
    'America/Managua' => 'Αμερική/Μανάγκουα',
    'America/Panama' => 'Αμερική/Παναμά',
    'America/Puerto_Rico' => 'Αμερική/Πουέρτο_Ρίκο',
    'America/St_Kitts' => 'Αμερική/Άγ_Χριστόφορος',
    'America/St_Lucia' => 'Αμερική/Αγ_Λουκία',
    'America/Miquelon' => 'Αμερική/Μικελόν',
    'America/St_Vincent' => 'Αμερική/Αγ_Βικέντιος',
    'America/Grand_Turk' => 'Αμερική/Γκράντ_Τούρκ',
    'America/Tortola' => 'Αμερική/Τορτόλα',
    'America/St_Thomas' => 'Αμερική/Αγ_Θωμάς',
    'America/Argentina/Buenos_Aires' => 'Αμερική/Αργεντινή/Μπουένος Άιρες',
    'America/Argentina/Cordoba' => 'Αμερική//Αργεντινή/Κόρντομπα',
    'America/Argentina/Tucuman' => 'Αμερική/Αργεντινή/Τουκουμάν',
    'America/Argentina/La_Rioja' => 'Αμερική/Αργεντινή/Λα_Ριόχα',
    'America/Argentina/San_Juan' => 'Αμερική/Αργεντινή/Σαν_Χουάν',
    'America/Argentina/Jujuy' => 'Αμερική/Αργεντινή/Χουχούι',
    'America/Argentina/Catamarca' => 'Αμερική/Αργεντινή/Καταμάρκα',
    'America/Argentina/Mendoza' => 'Αμερική/Αργεντινή/Μεντόζα',
    'America/Argentina/Rio_Gallegos' => 'Αμερική/Αργεντινή/Ρίο_Γκαλέγκος',
    'America/Argentina/Ushuaia' => 'Αμερική/Αργεντινή/Ushuaia',
    'America/Aruba' => 'Αμερική/Αρούμπα',
    'America/La_Paz' => 'Αμερική/Λα_Παζ',
    'America/Noronha' => 'Αμερική/Νορόνα',
    'America/Belem' => 'Αμερική/Μπέλεμ',
    'America/Fortaleza' => 'Αμερική/Φορταλέζα',
    'America/Recife' => 'Αμερική/Ρεσίφε',
    'America/Araguaina' => 'Αμερική/Αραγουάινα',
    'America/Maceio' => 'Αμερική/Μασέιο',
    'America/Bahia' => 'Αμερική/Bahia',
    'America/Sao_Paulo' => 'Αμερική/Σάο Πάολο',
    'America/Campo_Grande' => 'Αμερική/Κάμπο_Γκράντε',
    'America/Cuiaba' => 'Αμερική/Cuiaba',
    'America/Porto_Velho' => 'Αμερική/Πόρτο_Βέλο',
    'America/Boa_Vista' => 'Αμερική/Μπόα Βίστα',
    'America/Manaus' => 'Αμερική/Μανάους',
    'America/Eirunepe' => 'Αμερική/Eirunepe',
    'America/Rio_Branco' => 'Αμερική/Ρίο_Μπράνκο',
    'America/Santiago' => 'Αμερική/Σαντιάγο',
    'Pacific/Easter' => 'Ειρηνικός/Πάσχα',
    'America/Bogota' => 'Αμερική/Μπογκοτά',
    'America/Curacao' => 'Αμερική/Κουρασάο',
    'America/Guayaquil' => 'Αμερική/Γκουαγιακίλ',
    'Pacific/Galapagos' => 'Αμερική/Γκαλαπάγκος',
    'Atlantic/Stanley' => 'Ατλαντικός/Στάνλεϊ',
    'America/Cayenne' => 'Αμερική/Καγιέν',
    'America/Guyana' => 'Αμερική/Γουιάνα',
    'America/Asuncion' => 'Αμερική/Ασουνσιόν',
    'America/Lima' => 'Αμερική/Λίμα',
    'Atlantic/South_Georgia' => 'Αμερική/Νότια Γεωργία',
    'America/Paramaribo' => 'Αμερική/Παραμαρίμπο',
    'America/Port_of_Spain' => 'Αμερική/Λιμάνι της Ισπανίας',
    'America/Montevideo' => 'Αμερική/Μοντεβιδέο',
    'America/Caracas' => 'Αμερική/Καράκας',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'Μετάβαση σε Συνάντηση',
    'IBMSmartCloud' => 'IBM SmartCloud',
    'Google' => 'Google',
    'Box' => 'Box.net',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Google Επαφές',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Έγγραφα',
);
$app_list_strings['token_status'] = array(
    1 => 'Αίτημα',
    2 => 'Πρόσβαση',
    3 => 'Διαθέσιμη',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Εκστρατεία',
    'email' => 'Email',
    'event' => 'Event',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Εκστρατεία',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Εκστρατεία',
    'email' => 'Email',
    'event' => 'Event',
    'system' => 'System',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Βάση Γνώσεων';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'ΓΒ - Κατηγορίες';
$app_list_strings['aok_status_list']['Draft'] = 'Draft';
$app_list_strings['aok_status_list']['Expired'] = 'Ληγμένο';
$app_list_strings['aok_status_list']['In_Review'] = 'Σε Αναθεώρηση';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Ιδιωτική';
$app_list_strings['aok_status_list']['published_public'] = 'Δημόσια';

$app_list_strings['moduleList']['FP_events'] = 'Γεγονότα';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Τοποθεσίες';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Προσκεκλημένοι';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Απρόσκλητος';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Παρεβρέθησαν ';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Δεν παρεβρέθησαν';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Αποδεκτό';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Απορριπτέα';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Δεν Απάντησε';

$app_strings['LBL_STATUS_EVENT'] = 'Κατάσταση Πρόσκλησης';
$app_strings['LBL_ACCEPT_STATUS'] = 'Αποδοχή κατάστασης';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Επιλογή Τρέχουσας Σελίδας';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Επιλογή Όλων';
$app_strings['LBL_LISTVIEW_NONE'] = 'Αποεπιλογή Όλων';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Γεγονότα Υπόθεσης';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Ενημερώσεις Υποθέσεων';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '=== Παρακαλώ απαντήστε πάνω από αυτή τη γραμμή ===';

//aop
$app_list_strings['case_state_default_key'] = 'Άνοιγμα';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Άνοιγμα',
        'Closed' => 'Κλειστό',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'Νέος',
        'Open_Assigned' => 'Assigned',
        'Closed_Closed' => 'Κλειστό',
        'Open_Pending Input' => 'Εκκρεμής',
        'Closed_Rejected' => 'Rejected',
        'Closed_Duplicate' => 'Αντίγραφο',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Μοναδικός Χρήστης',
        'Account' => 'Χρήστης Λογαριασμού',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'Προεπιλογή Συστήματος',
    'singleUser' => 'Μοναδικός χρήστης',
    'roundRobin' => 'Κατόπιν Ψηφοφορίας',
    'leastBusy' => 'Λιγότερο-Απασχολημένο',
    'random' => 'Τυχαία ',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Αναφορές';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Αναφορά Συνθηκών';
$app_list_strings['moduleList']['AOR_Charts'] = 'Αναφορές Γραφημάτων';
$app_list_strings['moduleList']['AOR_Fields'] = 'Αναφορά Πεδία';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Προγραμματισμένες Αναφορές';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Ίσο Με';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Όχι Ίσο Με';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Greater Than';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Λιγότερο Από';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Μεγαλύτερο ή Ίσο Με';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Μικρότερο ή Ίσο Με';
$app_list_strings['aor_operator_list']['Contains'] = 'Contains';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Έναρξη Με';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Τελειώνει με';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'Ε-μ-η';
$app_list_strings['aor_format_options']['m-d-Y'] = 'μήνας-ημέρα-έτος';
$app_list_strings['aor_format_options']['d-m-Y'] = 'ημέρα-μήνας-έτος';
$app_list_strings['aor_format_options']['Y/m/d'] = 'Έτος-μήνας-ημέρα';
$app_list_strings['aor_format_options']['m/d/Y'] = 'μήνας/ημέρα/έτος';
$app_list_strings['aor_format_options']['d/m/Y'] = 'η/μ/Ε';
$app_list_strings['aor_format_options']['Y.m.d'] = 'Έτος.μήνας.ημέρα';
$app_list_strings['aor_format_options']['m.d.Y'] = 'μήνας.ημέρα.έτος';
$app_list_strings['aor_format_options']['d.m.Y'] = 'ημέρα.μήνας.έτος';
$app_list_strings['aor_format_options']['Ymd'] = 'Εμη';
$app_list_strings['aor_format_options']['Y-m'] = 'Ε-μ';
$app_list_strings['aor_format_options']['Y'] = 'Έτος';
$app_list_strings['aor_condition_operator_list']['And'] = 'And';
$app_list_strings['aor_condition_operator_list']['OR'] = 'Ή';
$app_list_strings['aor_condition_type_list']['Value'] = 'Τιμή';
$app_list_strings['aor_condition_type_list']['Field'] = 'Πεδίο';
$app_list_strings['aor_condition_type_list']['Date'] = 'Ημερομηνία';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Ενα από';
$app_list_strings['aor_condition_type_list']['Period'] = 'Περίοδος';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Τρέχων Χρήστης';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Minutes';
$app_list_strings['aor_date_type_list']['hour'] = 'Hours';
$app_list_strings['aor_date_type_list']['day'] = 'Ημέρες';
$app_list_strings['aor_date_type_list']['week'] = 'Εβδομάδες';
$app_list_strings['aor_date_type_list']['month'] = 'Μήνες';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Ώρες Εργασίας';
$app_list_strings['aor_date_options']['now'] = 'Τώρα';
$app_list_strings['aor_date_options']['field'] = 'Αυτό το Πεδίο';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Αύξουσα';
$app_list_strings['aor_sort_operator']['DESC'] = 'Φθίνουσα';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Αρίθμηση';
$app_list_strings['aor_function_list']['MIN'] = 'Ελάχιστο';
$app_list_strings['aor_function_list']['MAX'] = 'Μέγιστο';
$app_list_strings['aor_function_list']['SUM'] = 'Άθροισμα';
$app_list_strings['aor_function_list']['AVG'] = 'Μέση Τιμή';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Αρίθμηση';
$app_list_strings['aor_total_options']['SUM'] = 'Sum';
$app_list_strings['aor_total_options']['AVG'] = 'Average';
$app_list_strings['aor_chart_types']['bar'] = 'Γράφημα Κολώνες';
$app_list_strings['aor_chart_types']['line'] = 'Γράφημα γραμμών';
$app_list_strings['aor_chart_types']['pie'] = 'Γράφημα Πίτα';
$app_list_strings['aor_chart_types']['radar'] = 'Γράφημα Ραντάρ';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Σωρευμένη γραμμή';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Ομαδοποιημένη γραμμή';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Monthly';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Weekly';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Daily';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Ενεργή';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Ανενεργή';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Χειριστή';
$app_list_strings['aor_email_type_list']['Users'] = 'Χειριστές';
$app_list_strings['aor_assign_options']['all'] = 'ΟΛΟΙ οι Χρήστες';
$app_list_strings['aor_assign_options']['role'] = 'ΌΛΟΙ οι Χρήστες στον Ρόλο';
$app_list_strings['aor_assign_options']['security_group'] = 'ΟΛΟΙ οι Χρήστες στην Ομάδα Ασφάλειας';
$app_list_strings['date_time_period_list']['today'] = 'Today';
$app_list_strings['date_time_period_list']['yesterday'] = 'Χθες';
$app_list_strings['date_time_period_list']['this_week'] = 'Αυτή την εβδομάδα';
$app_list_strings['date_time_period_list']['last_week'] = 'Προηγούμενη εβδομάδα';
$app_list_strings['date_time_period_list']['last_month'] = 'Τελευταίο Μήνα';
$app_list_strings['date_time_period_list']['this_month'] = 'Αυτόν τον Μήνα';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Αυτό το Τρίμηνο';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Τελευταίο Τρίμηνο';
$app_list_strings['date_time_period_list']['this_year'] = 'Αυτό το έτος';
$app_list_strings['date_time_period_list']['last_year'] = 'Το περασμένο έτος';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = '-';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'επι';
$app_strings['LBL_CRON_AT'] = 'σε';
$app_strings['LBL_CRON_RAW'] = 'Σύνθετη';
$app_strings['LBL_CRON_MIN'] = 'Λεπτά';
$app_strings['LBL_CRON_HOUR'] = 'Ώρα ';
$app_strings['LBL_CRON_DAY'] = 'Day';
$app_strings['LBL_CRON_MONTH'] = 'Μήνας';
$app_strings['LBL_CRON_DOW'] = 'ΜΤΕ';
$app_strings['LBL_CRON_DAILY'] = 'Daily';
$app_strings['LBL_CRON_WEEKLY'] = 'Weekly';
$app_strings['LBL_CRON_MONTHLY'] = 'Monthly';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Συμβάσεις';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Invoices';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF - Πρότυπα';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Προϊόντα - Κατηγορίες';
$app_list_strings['moduleList']['AOS_Products'] = 'Products';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Είδη Σειράς';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Ομάδες Ειδών-Τεμαχίων';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Προσφορές';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Analyst';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Competitor';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Customer';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Integrator';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Investor';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Συνεργάτη';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Press';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Προοπτική';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'Reseller';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'Άλλο:';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Draft';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Σε Διαπραγμάτευση';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Παραδομένη';
$app_list_strings['quote_stage_dom']['On Hold'] = 'On Hold';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Επιβεβαιωμένη';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Έκλεισε Κερδισμένη';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Έκλεισε Χαμένη';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Νεκρή';
$app_list_strings['quote_term_dom']['Net 15'] = 'Μετρητά 15 μέρες';
$app_list_strings['quote_term_dom']['Net 30'] = 'Μετρητά 30 μέρες';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Εγκεκριμένο';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Μη Εγκεκριμένο';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7,5%';
$app_list_strings['vat_list']['17.5'] = '17,5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = 'Ποσοστό';
$app_list_strings['discount_list']['Amount'] = 'Ποσό';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Analyst';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Competitor';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Customer';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Integrator';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Investor';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Συνεργάτη';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Press';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Προοπτική';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'Reseller';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'Άλλο:';
$app_list_strings['invoice_status_dom']['Paid'] = 'Πληρωμένο';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Απλήρωτο';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Ακυρωθέν';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Μη Τιμολογημένο';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Τιμολογημένο ';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'ΥΥΥΥ';
$app_list_strings['product_category_dom']['Laptops'] = 'Φορητοί Υπολογιστές';
$app_list_strings['product_category_dom']['Desktops'] = 'Σταθεροί Υπολογιστές';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Εγκυρο';
$app_list_strings['product_type_dom']['Service'] = 'Service';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Προσφορές';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Invoices';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Συμβάσεις';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Προσφορές';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Invoices';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Συμβάσεις';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Λογαριασμοί';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Contacts';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Δυνητικοί Πελάτες';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Δεν έχει Αρχίσει';
$app_list_strings['contract_status_list']['In Progress'] = 'Σε εξέλιξη';
$app_list_strings['contract_status_list']['Signed'] = 'Υπογεγραμμένο ';
$app_list_strings['contract_type_list']['Type'] = 'Τύπος';
$app_strings['LBL_PRINT_AS_PDF'] = 'Εκτύπωση σε PDF';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Παρακαλούμε Επιλέξετε ένα Πρότυπο';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'Σφάλμα\nΔεν βρέθηκε πρότυπο.\nΠαρακαλώ δημιουργήστε ένα στο module των προτύπων PDF';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Ροή Εργασίας';
$app_list_strings['moduleList']['AOW_Conditions'] = 'Συνθήκες Ροής Εργασίας';
$app_list_strings['moduleList']['AOW_Processed'] = 'Ελεγχος Διαδικασιας';
$app_list_strings['moduleList']['AOW_Actions'] = 'Ενέργειες Ροής Εργασίας';
$app_list_strings['aow_status_list']['Active'] = 'Ενεργή';
$app_list_strings['aow_status_list']['Inactive'] = 'Ανενεργή';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Equal To';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'Not Equal To';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Greater Than';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Λιγότερο Από';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Greater Than or Equal To';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Less Than or Equal To';
$app_list_strings['aow_operator_list']['Contains'] = 'Contains';
$app_list_strings['aow_operator_list']['Starts_With'] = 'Έναρξη Με';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Τελειώνει με';
$app_list_strings['aow_operator_list']['is_null'] = 'είναι Άκυρο';
$app_list_strings['aow_process_status_list']['Complete'] = 'Ολοκληρωμένη';
$app_list_strings['aow_process_status_list']['Running'] = 'Εκτελείται';
$app_list_strings['aow_process_status_list']['Pending'] = 'Σε Εκκρεμότητα';
$app_list_strings['aow_process_status_list']['Failed'] = 'Failed';
$app_list_strings['aow_condition_operator_list']['And'] = 'And';
$app_list_strings['aow_condition_operator_list']['OR'] = 'Ή';
$app_list_strings['aow_condition_type_list']['Value'] = 'Αξία';
$app_list_strings['aow_condition_type_list']['Field'] = 'Field';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Ολες οι Αλλαγές';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'ΟμάδαΑσφαλίας';
$app_list_strings['aow_condition_type_list']['Date'] = 'Ημερομηνία';
$app_list_strings['aow_condition_type_list']['Multi'] = 'One of';
$app_list_strings['aow_action_type_list']['Value'] = 'Αξία';
$app_list_strings['aow_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_action_type_list']['Date'] = 'Ημερομηνία';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Κατόπιν ψηφοφορίας';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Εξυπηρέτηση Με Βάση Τον Λιγότερο Απασχολημένο';
$app_list_strings['aow_action_type_list']['Random'] = 'Random';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Αξία';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Minutes';
$app_list_strings['aow_date_type_list']['hour'] = 'Hours';
$app_list_strings['aow_date_type_list']['day'] = 'Ημέρες';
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
$app_list_strings['aow_email_type_list']['Record Email'] = 'Καταγραφή Emails';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Συσχετιζόμενο Πεδίο';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Χειριστή';
$app_list_strings['aow_email_type_list']['Users'] = 'Χειριστές';
$app_list_strings['aow_email_to_list']['to'] = 'Προς';
$app_list_strings['aow_email_to_list']['cc'] = 'Κοιν';
$app_list_strings['aow_email_to_list']['bcc'] = 'Κρυφή Κοιν';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Όλες οι Εγγραφές';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Νέες Εγγραφές';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Τροποποιημένες Εγγραφές';
$app_list_strings['aow_run_when_list']['Always'] = 'Πάντα';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Μόνο κατά την αποθήκευση';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Χρονοδιάγραμμα μόνο';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Έργα - Πρότυπα';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Πρότυπα  Προγράμματος Εργασίας';
$app_list_strings['relationship_type_list']['FS'] = 'Τέλος σε Αρχή';
$app_list_strings['relationship_type_list']['SS'] = 'Αρχή σε Αρχή';
$app_list_strings['duration_unit_dom']['Days'] = 'Ημέρες';
$app_list_strings['duration_unit_dom']['Hours'] = 'Hours';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Προβολή Gantt';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Προβολή Λεπτομερειών';
$app_strings['LBL_CREATE_PROJECT'] = 'Δημιουργία Project';

//gmaps
$app_strings['LBL_MAP'] = 'Χάρτης';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Γεωγραφικό μήκος';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Γεωγραφικό πλάτος';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Κατάσταση Γεωκώδικα';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Address';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Χάρτες';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Χάρτες - Σημάδια';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Χάρτες - Περιοχές';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Χάρτες - Αποθηκευμένες Διευθύνσεις στην μνήμη Cache';

$app_list_strings['moduleList']['jjwp_Partners'] = 'Συνεργάτες JJWP';

$app_list_strings['map_unit_type_list']['mi'] = 'Μίλια';
$app_list_strings['map_unit_type_list']['km'] = 'Χιλιόμετρα';

$app_list_strings['map_module_type_list']['Accounts'] = 'Λογαριασμοί';
$app_list_strings['map_module_type_list']['Contacts'] = 'Contacts';
$app_list_strings['map_module_type_list']['Cases'] = 'Υποθέσεις';
$app_list_strings['map_module_type_list']['Leads'] = 'Δυνητικοί Πελάτες';
$app_list_strings['map_module_type_list']['Meetings'] = 'Meetings';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Ευκαιρίες';
$app_list_strings['map_module_type_list']['Project'] = 'Projects';
$app_list_strings['map_module_type_list']['Prospects'] = 'Targets';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Λογαριασμό';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Επαφή';
$app_list_strings['map_relate_type_list']['Cases'] = 'Υπόθεση';
$app_list_strings['map_relate_type_list']['Leads'] = 'Δυνητικό Πελάτη';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Συνάντηση';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Ευκαιρία';
$app_list_strings['map_relate_type_list']['Project'] = 'Έργο';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Στόχο';

$app_list_strings['marker_image_list']['accident'] = 'Ατύχημα';
$app_list_strings['marker_image_list']['administration'] = 'Διαχείριση';
$app_list_strings['marker_image_list']['agriculture'] = 'Αγροτικό';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Αεροσκάφος Μικρό';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Αεροπλάνο Τουριστικό';
$app_list_strings['marker_image_list']['airport'] = 'Αεροδρόμιο';
$app_list_strings['marker_image_list']['amphitheater'] = 'Αμφιθέατρο';
$app_list_strings['marker_image_list']['apartment'] = 'Διαμέρισμα';
$app_list_strings['marker_image_list']['aquarium'] = 'Ενυδρίο';
$app_list_strings['marker_image_list']['arch'] = 'Αψίδα';
$app_list_strings['marker_image_list']['atm'] = 'ΑΤΜ';
$app_list_strings['marker_image_list']['audio'] = 'Ήχος';
$app_list_strings['marker_image_list']['bank'] = 'Τράπεζα';
$app_list_strings['marker_image_list']['bank_euro'] = 'Τράπεζα Ευρώ';
$app_list_strings['marker_image_list']['bank_pound'] = 'Τράπεζα Λίρα';
$app_list_strings['marker_image_list']['bar'] = 'Μπάρ';
$app_list_strings['marker_image_list']['beach'] = 'Παραλία';
$app_list_strings['marker_image_list']['beautiful'] = 'Όμορφο';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Παρκάρισμα Ποδήλατου';
$app_list_strings['marker_image_list']['big_city'] = 'Μεγάλη Πόλη';
$app_list_strings['marker_image_list']['bridge'] = 'Γέφυρα';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Μοντέρνα Γέφυρα';
$app_list_strings['marker_image_list']['bus'] = 'Λεωφορείο';
$app_list_strings['marker_image_list']['cable_car'] = 'Τελεφερίκ';
$app_list_strings['marker_image_list']['car'] = 'Αυτοκίνητο';
$app_list_strings['marker_image_list']['car_rental'] = 'Ενοικίαση Αυτοκινήτων';
$app_list_strings['marker_image_list']['carrepair'] = 'Επισκευή Αυτοκινήτων';
$app_list_strings['marker_image_list']['castle'] = 'Κάστρο';
$app_list_strings['marker_image_list']['cathedral'] = 'Καθεδρικός Ναός';
$app_list_strings['marker_image_list']['chapel'] = 'Παρεκκλήσι';
$app_list_strings['marker_image_list']['church'] = 'Εκκλησία';
$app_list_strings['marker_image_list']['city_square'] = 'Πλατεία';
$app_list_strings['marker_image_list']['cluster'] = 'Συστάδα';
$app_list_strings['marker_image_list']['cluster_2'] = 'Συστάδα 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Συστάδα 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Συστάδα 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Συστάδα 5';
$app_list_strings['marker_image_list']['coffee'] = 'Καφές';
$app_list_strings['marker_image_list']['community_centre'] = 'Κοινοτικό Κέντρο';
$app_list_strings['marker_image_list']['company'] = 'Εταιρεία';
$app_list_strings['marker_image_list']['conference'] = 'Conference';
$app_list_strings['marker_image_list']['construction'] = 'Construction';
$app_list_strings['marker_image_list']['convenience'] = 'Ευκολία';
$app_list_strings['marker_image_list']['court'] = 'Δικαστήριο';
$app_list_strings['marker_image_list']['cruise'] = 'Κρουαζιέρα';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Ανταλακτήριο Συναλλάγματος';
$app_list_strings['marker_image_list']['customs'] = 'Τελωνείο';
$app_list_strings['marker_image_list']['cycling'] = 'Ποδηλασία';
$app_list_strings['marker_image_list']['dam'] = 'Φράγμα';
$app_list_strings['marker_image_list']['dentist'] = 'Oδοντίατρος';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Πολυκατάστημα';
$app_list_strings['marker_image_list']['disability'] = 'Αναπηρία';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Πάρκινγκ για Αναπήρους';
$app_list_strings['marker_image_list']['doctor'] = 'Γιατρός';
$app_list_strings['marker_image_list']['dog_leash'] = 'Λουρί Σκύλου';
$app_list_strings['marker_image_list']['down'] = 'Κάτω';
$app_list_strings['marker_image_list']['down_left'] = 'Κάτω Αριστερά';
$app_list_strings['marker_image_list']['down_right'] = 'Κάτω Δεξιά';
$app_list_strings['marker_image_list']['down_then_left'] = 'Κάτω Και Μετά Αριστερά';
$app_list_strings['marker_image_list']['down_then_right'] = 'Κάτω Και Μετά Δεξιά';
$app_list_strings['marker_image_list']['drugs'] = 'Ναρκωτικά';
$app_list_strings['marker_image_list']['elevator'] = 'Ανελκυστήρας';
$app_list_strings['marker_image_list']['embassy'] = 'Πρεσβεία';
$app_list_strings['marker_image_list']['expert'] = 'Εμπειρογνώμονας';
$app_list_strings['marker_image_list']['factory'] = 'Εργοστάσιο';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Πτώση Βράχων';
$app_list_strings['marker_image_list']['fast_food'] = 'Γρήγορο Φαγητό';
$app_list_strings['marker_image_list']['festival'] = 'Φεστιβάλ';
$app_list_strings['marker_image_list']['fjord'] = 'Φιόρδ';
$app_list_strings['marker_image_list']['forest'] = 'Δάσος';
$app_list_strings['marker_image_list']['fountain'] = 'Συντριβάνι';
$app_list_strings['marker_image_list']['friday'] = 'Friday';
$app_list_strings['marker_image_list']['garden'] = 'Κήπος';
$app_list_strings['marker_image_list']['gas_station'] = 'Βενζινάδικο';
$app_list_strings['marker_image_list']['geyser'] = 'Θερμοπίδακας';
$app_list_strings['marker_image_list']['gifts'] = 'Δώρα';
$app_list_strings['marker_image_list']['gourmet'] = 'Γκουρμέ';
$app_list_strings['marker_image_list']['grocery'] = 'Παντοπωλείο';
$app_list_strings['marker_image_list']['hairsalon'] = 'Κομμωτήριο';
$app_list_strings['marker_image_list']['helicopter'] = 'Ελικόπτερο';
$app_list_strings['marker_image_list']['highway'] = 'Αυτοκινητόδρομος';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Ιστορική Συνοικία';
$app_list_strings['marker_image_list']['home'] = 'Αρχή';
$app_list_strings['marker_image_list']['hospital'] = 'Νοσοκομείο';
$app_list_strings['marker_image_list']['hostel'] = 'Xόστελ ';
$app_list_strings['marker_image_list']['hotel'] = 'Ξενοδοχείο';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Ξενοδοχείο 1 Αστέρων';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Ξενοδοχείο 2 Αστέρων';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Ξενοδοχείο 3 Αστέρων';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Ξενοδοχείο 4 Αστέρων';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Ξενοδοχείο 5 Αστέρων';
$app_list_strings['marker_image_list']['info'] = 'Info';
$app_list_strings['marker_image_list']['justice'] = 'Δικαιοσύνη';
$app_list_strings['marker_image_list']['lake'] = 'Λίμνη';
$app_list_strings['marker_image_list']['laundromat'] = 'Αυτόματο Πλυντήριο';
$app_list_strings['marker_image_list']['left'] = 'Αριστερά';
$app_list_strings['marker_image_list']['left_then_down'] = 'Αριστερά Και Μετά Κάτω';
$app_list_strings['marker_image_list']['left_then_up'] = 'Αριστερά Και Μετά Πάνω';
$app_list_strings['marker_image_list']['library'] = 'Library';
$app_list_strings['marker_image_list']['lighthouse'] = 'Φάρος';
$app_list_strings['marker_image_list']['liquor'] = 'Κάβα';
$app_list_strings['marker_image_list']['lock'] = 'Κλειδαριά';
$app_list_strings['marker_image_list']['main_road'] = 'Κύριος Δρόμος';
$app_list_strings['marker_image_list']['massage'] = 'Μασάζ';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Πύργος Κινητής τηλέφωνίας ';
$app_list_strings['marker_image_list']['modern_tower'] = 'Σύγχρονος Πύργος';
$app_list_strings['marker_image_list']['monastery'] = 'Μοναστήρι';
$app_list_strings['marker_image_list']['monday'] = 'Monday';
$app_list_strings['marker_image_list']['monument'] = 'Μνημείο';
$app_list_strings['marker_image_list']['mosque'] = 'Τζαμί';
$app_list_strings['marker_image_list']['motorcycle'] = 'Μοτοσυκλέτα';
$app_list_strings['marker_image_list']['museum'] = 'Μουσείο';
$app_list_strings['marker_image_list']['music_live'] = 'Ζωντανή Μουσική';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Αντλία Εξόρυξης Πετρελαίου';
$app_list_strings['marker_image_list']['pagoda'] = 'Παγόδα';
$app_list_strings['marker_image_list']['palace'] = 'Παλάτι';
$app_list_strings['marker_image_list']['panoramic'] = 'Πανοραμική';
$app_list_strings['marker_image_list']['park'] = 'Πάρκο';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Πάρκαρε Και Ταξίδεψε';
$app_list_strings['marker_image_list']['parking'] = 'Χώρος Στάθμευσης';
$app_list_strings['marker_image_list']['photo'] = 'Photo';
$app_list_strings['marker_image_list']['picnic'] = 'Πικνίκ';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Μέρη Που Δεν Έχω Επισκεφτεί';
$app_list_strings['marker_image_list']['places_visited'] = 'Μέρη Που Έχω Επισκεφτεί';
$app_list_strings['marker_image_list']['playground'] = 'Παιδική Χαρά';
$app_list_strings['marker_image_list']['police'] = 'Αστυνομία';
$app_list_strings['marker_image_list']['port'] = 'Θύρα';
$app_list_strings['marker_image_list']['postal'] = 'Ταχυδρομίκός';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Πυλώνας Ηλεκτρικού Ρεύματος';
$app_list_strings['marker_image_list']['power_plant'] = 'Εργοστάσιο Παραγωγής Ενέργειας';
$app_list_strings['marker_image_list']['power_substation'] = 'Υποσταθμός Ηλεκτρικού Ρεύματος';
$app_list_strings['marker_image_list']['public_art'] = 'Δημόσια Τέχνη';
$app_list_strings['marker_image_list']['rain'] = 'Βροχή';
$app_list_strings['marker_image_list']['real_estate'] = 'Μεσιτικό Γραφείο';
$app_list_strings['marker_image_list']['regroup'] = 'Ανασύνταξη';
$app_list_strings['marker_image_list']['resort'] = 'Θέρετρο';
$app_list_strings['marker_image_list']['restaurant'] = 'Εστιατόριο';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Εστιατόριο Αφρικανικής Κουζίνας';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Εστιατόριο Ψησταριά';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Εστιατόριο με Μπουφέ';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Εστιατόριο Κινέζικης Κουζίνας';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Εστιατόριο Θαλασσινών';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Εστιατόριο Fish Chips';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Εστιατόριο Γκουρμέ';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Εστιατόριο Ελληνικής Κουζίνας';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Εστιατόριο Ινδικής Κουζίνας';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Εστιατόριο Ιταλικής Κουζίνας';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Εστιατόριο Ιαπωνικής Κουζίνας';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Εστιατόριο Κεμπάπ';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Εστιατόριο Κορεατικής Κουζίνας';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Εστιατόριο Μεσογειακής Κουζίνας';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Εστιατόριο Μεξικάνικης Κουζίνας';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Εστιατόριο Ρομαντικό';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Εστιατόριο Ταϊλανδέζικης Κουζίνας';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Εστιατόριο Τουρκικής Κουζίνας';
$app_list_strings['marker_image_list']['right'] = 'Δεξιά';
$app_list_strings['marker_image_list']['right_then_down'] = 'Δεξιά Και Μετά Κάτω';
$app_list_strings['marker_image_list']['right_then_up'] = 'Δεξιά Και Μετά Πάνω';
$app_list_strings['marker_image_list']['saturday'] = 'Σάββατο';
$app_list_strings['marker_image_list']['school'] = 'Σχολείο';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Εμπορικό Κέντρο';
$app_list_strings['marker_image_list']['shore'] = 'Ακτή';
$app_list_strings['marker_image_list']['sight'] = 'Αξιοθέατο';
$app_list_strings['marker_image_list']['small_city'] = 'Μικρή Πόλη';
$app_list_strings['marker_image_list']['snow'] = 'Χιόνι';
$app_list_strings['marker_image_list']['spaceport'] = 'Διαστημοδρόμειο';
$app_list_strings['marker_image_list']['speed_100'] = 'Ταχύτητα 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Ταχύτητα 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Ταχύτητα 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Ταχύτητα 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Ταχύτητα 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Ταχύτητα 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Ταχύτητα 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Ταχύτητα 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Ταχύτητα 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Ταχύτητα 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Ταχύτητα 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Ταχύτητα 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Σαμαράκια';
$app_list_strings['marker_image_list']['stadium'] = 'Στάδιο';
$app_list_strings['marker_image_list']['statue'] = 'Άγαλμα';
$app_list_strings['marker_image_list']['steam_train'] = 'Ατμοκίνητο Τρένο';
$app_list_strings['marker_image_list']['stop'] = 'Στόπ';
$app_list_strings['marker_image_list']['stoplight'] = 'Φωτεινός Σηματοδότης';
$app_list_strings['marker_image_list']['subway'] = 'Μετρό';
$app_list_strings['marker_image_list']['sun'] = 'Sun';
$app_list_strings['marker_image_list']['sunday'] = 'Sunday';
$app_list_strings['marker_image_list']['supermarket'] = 'Σουπερμάρκετ';
$app_list_strings['marker_image_list']['synagogue'] = 'Συναγωγή';
$app_list_strings['marker_image_list']['tapas'] = 'Τάπας';
$app_list_strings['marker_image_list']['taxi'] = 'Ταξί';
$app_list_strings['marker_image_list']['taxiway'] = 'Αεροδιάδρομος';
$app_list_strings['marker_image_list']['teahouse'] = 'Τεϊοπωλείο';
$app_list_strings['marker_image_list']['telephone'] = 'Τηλέφωνο';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Ινδουιστικός Ναός';
$app_list_strings['marker_image_list']['terrace'] = 'Ταράτσα';
$app_list_strings['marker_image_list']['text'] = 'Κείμενο';
$app_list_strings['marker_image_list']['theater'] = 'Θέατρο';
$app_list_strings['marker_image_list']['theme_park'] = 'Θεματικό Πάρκο';
$app_list_strings['marker_image_list']['thursday'] = 'Thursday';
$app_list_strings['marker_image_list']['toilets'] = 'Τουαλέτες';
$app_list_strings['marker_image_list']['toll_station'] = 'Διόδια';
$app_list_strings['marker_image_list']['tower'] = 'Πύργος';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Κάμερα Τροχαίας';
$app_list_strings['marker_image_list']['train'] = 'Τρένο';
$app_list_strings['marker_image_list']['tram'] = 'Τράμ';
$app_list_strings['marker_image_list']['truck'] = 'Φορτηγό';
$app_list_strings['marker_image_list']['tuesday'] = 'Tuesday';
$app_list_strings['marker_image_list']['tunnel'] = 'Τούνελ';
$app_list_strings['marker_image_list']['turn_left'] = 'Στροφή Αριστερά';
$app_list_strings['marker_image_list']['turn_right'] = 'Στροφή Δεξιά';
$app_list_strings['marker_image_list']['university'] = 'Πανεπιστήμιο';
$app_list_strings['marker_image_list']['up'] = 'Πάνω';
$app_list_strings['marker_image_list']['up_left'] = 'Πάνω Και Αριστερά';
$app_list_strings['marker_image_list']['up_right'] = 'Πάνω Και Δεξιά';
$app_list_strings['marker_image_list']['up_then_left'] = 'Πάνω Και Μετά Αριστερά';
$app_list_strings['marker_image_list']['up_then_right'] = 'Πάνω Και Μετά Δεξιά';
$app_list_strings['marker_image_list']['vespa'] = 'Vespa';
$app_list_strings['marker_image_list']['video'] = 'Βίντεο';
$app_list_strings['marker_image_list']['villa'] = 'Βίλα';
$app_list_strings['marker_image_list']['water'] = 'Νερό';
$app_list_strings['marker_image_list']['waterfall'] = 'Καταρράκτης';
$app_list_strings['marker_image_list']['watermill'] = 'Νερόμυλος';
$app_list_strings['marker_image_list']['waterpark'] = 'Πάρκο Νερού';
$app_list_strings['marker_image_list']['watertower'] = 'Πύργος Νερού';
$app_list_strings['marker_image_list']['wednesday'] = 'Wednesday';
$app_list_strings['marker_image_list']['wifi'] = 'Wi-Fi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Ανεμογεννήτρια';
$app_list_strings['marker_image_list']['windmill'] = 'Ανεμόμυλος';
$app_list_strings['marker_image_list']['winery'] = 'Οινοποιείο';
$app_list_strings['marker_image_list']['work_office'] = 'Γραφείο Εργασίας';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Μνημείο Παγκόσμιας Πολιτιστικής Κληρονομιάς';
$app_list_strings['marker_image_list']['zoo'] = 'Ζωολογικός Κήπος';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Εκτός Γραφείου';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'Σε συνάντηση';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Επαναπρογραμματισμός';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Καταχωρήστε πληροφορίες ενανασχεδιασμού';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Ημερομηνία:';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Λόγος:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Παρακαλώ εισάγετε έγκυρη ημ/νία';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Παρακαλώ επιλέξτε ένα λόγο';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Reschedule';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Ιστορικό Τηλεφωνικών κλήσεων';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Προσπάθειες Κλήσης';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Διαχείριση ασφαλείας Suite';
$app_strings['LBL_SECURITYGROUP'] = 'Ομάδα Ασφαλείας';
$app_strings['LBL_ROLE'] = 'Ρόλος';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Λογαριασμοί Εξερχομένων Email';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'External OAuth Connection';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'External OAuth Provider';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Ροή μέσων κοινωνικής δικτύωσης';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Filter';

$app_strings['LBL_COLLECTION_TYPE'] = 'Type';

$app_strings['LBL_ADD_TAB'] = 'Προσθήκη Καρτέλας';
$app_strings['LBL_EDIT_TAB'] = 'Επεξεργασία Καρτελών';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SUITECRM DASHBOARD';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Δώστε Όνομα στο Ταμπλό:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Αριθμός Στηλών';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Είστε βέβαιοι ότι θέλετε να διαγράψετε το';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'Ταμπλό?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Προσθήκη Ταμπλό';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Διαγραφή Τρέχοντος Ταμπλό';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Μετονομασία Ταμπλό';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ΕΝΕΡΓΕΙΕΣ';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Εργασίες',
    'Meetings' => 'Meetings',
    'Calls' => 'Τηλεφωνικές Κλήσεις',
    'Notes' => 'Σημειώσεις:',
    'Emails' => 'Emails'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Επεξεργαστής Τμημάτων Προτύπων';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "Απομακρυνθήκατε από το πεδίο της επεξεργασίας χωρίς να αποθηκεύσετε τις αλλαγές. Κάντε κλικ στο κουμπί OK εάν επιθυμείτε να χαθούν οι αλλαγές ή ακύρωση εάν επιθυμείτε να συνεχίσετε την επεξεργασία";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "Παρουσιάστηκε σφάλμα κατά τη φόρτωση του πεδίου. Μπορεί να έχει λήξει η συνεδρία σας. Παρακαλούμε συνδεθείτε ξανά για να διορθώσετε αυτό το πρόβλημα";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Business Hours';
$app_list_strings['business_hours_list']['0'] = '12 π.μ.';
$app_list_strings['business_hours_list']['1'] = '1 π.μ.';
$app_list_strings['business_hours_list']['2'] = '2 π.μ.';
$app_list_strings['business_hours_list']['3'] = '3 π.μ.';
$app_list_strings['business_hours_list']['4'] = '4 π.μ.';
$app_list_strings['business_hours_list']['5'] = '5 π.μ.';
$app_list_strings['business_hours_list']['6'] = '6 π.μ.';
$app_list_strings['business_hours_list']['7'] = '7 π.μ.';
$app_list_strings['business_hours_list']['8'] = '8 π.μ.';
$app_list_strings['business_hours_list']['9'] = '9 π.μ.';
$app_list_strings['business_hours_list']['10'] = '10 π.μ.';
$app_list_strings['business_hours_list']['11'] = '11 π.μ.';
$app_list_strings['business_hours_list']['12'] = '12 μ.μ.';
$app_list_strings['business_hours_list']['13'] = '1 μ.μ.';
$app_list_strings['business_hours_list']['14'] = '2 μ.μ.';
$app_list_strings['business_hours_list']['15'] = '3 μ.μ.';
$app_list_strings['business_hours_list']['16'] = '4 μ.μ.';
$app_list_strings['business_hours_list']['17'] = '5 μ.μ.';
$app_list_strings['business_hours_list']['18'] = '6 μ.μ.';
$app_list_strings['business_hours_list']['19'] = '7 μ.μ.';
$app_list_strings['business_hours_list']['20'] = '8 μ.μ.';
$app_list_strings['business_hours_list']['21'] = '9 μ.μ.';
$app_list_strings['business_hours_list']['22'] = '10 μ.μ.';
$app_list_strings['business_hours_list']['23'] = '11 μ.μ.';
$app_list_strings['day_list']['Monday'] = 'Monday';
$app_list_strings['day_list']['Tuesday'] = 'Tuesday';
$app_list_strings['day_list']['Wednesday'] = 'Wednesday';
$app_list_strings['day_list']['Thursday'] = 'Thursday';
$app_list_strings['day_list']['Friday'] = 'Friday';
$app_list_strings['day_list']['Saturday'] = 'Σάββατο';
$app_list_strings['day_list']['Sunday'] = 'Sunday';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Επιστολή';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Νομικές πληροφορίες';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Προφίλ';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Τοπίο';


$app_list_strings['moduleList']['SurveyResponses'] = 'Ερευνητικές απαντήσεις';
$app_list_strings['moduleList']['Surveys'] = 'Ερευνες';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Απαντήσεις σε ερωτήσεις έρευνας';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Ερωτήσεις έρευνας';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Επιλογές ερωτήσεων έρευνας';
$app_list_strings['survey_status_list']['Draft'] = 'Draft';
$app_list_strings['survey_status_list']['Public'] = 'Δημόσια';
$app_list_strings['survey_status_list']['Closed'] = 'Κλειστό';
$app_list_strings['surveys_question_type']['Text'] = 'Text';
$app_list_strings['surveys_question_type']['Textbox'] = 'Πλαίσιο κειμένου';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Κουτί Ελέγχου';
$app_list_strings['surveys_question_type']['Radio'] = 'Radio';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Αναπτυσσόμενο μενού';
$app_list_strings['surveys_question_type']['Multiselect'] = 'Πολυεπιλογή';
$app_list_strings['surveys_question_type']['Matrix'] = 'Πίνακας';
$app_list_strings['surveys_question_type']['DateTime'] = 'Ημερομηνία ώρα';
$app_list_strings['surveys_question_type']['Date'] = 'Ημερομηνία';
$app_list_strings['surveys_question_type']['Scale'] = 'Κλίμακα';
$app_list_strings['surveys_question_type']['Rating'] = 'Rating';
$app_list_strings['surveys_matrix_options'][0] = 'Ικανοποιημένος';
$app_list_strings['surveys_matrix_options'][1] = 'Neither Satisfied nor Dissatisfied';
$app_list_strings['surveys_matrix_options'][2] = 'Δυσαρεστημένος';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Εκκρεμεί η επιβεβαίωση συμμετοχής, η Επιβεβαίωση συμμετοχής δεν εστάλη';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Confirm opt in email sending failed';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Εκκρεμεί η επιβεβαίωση συμμετοχής, η Επιβεβαίωση συμμετοχής εστάλη';
$app_strings['LBL_OPT_IN'] = 'Συμμετέχει';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Confirmed Opted in';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Αποχωρημένο';
$app_strings['LBL_OPT_IN_INVALID'] = 'Διαθέσιμη';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Απενεργοποιημένο',
    'opt-in' => 'Αιτηθείτε',
    'confirmed-opt-in' => 'Εγγραφή επιβεβαιώθηκε'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Not Opt In',
    'opt-in' => 'Αιτηθείτε',
    'confirmed-opt-in' => 'Εγγραφή επιβεβαιώθηκε'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'The confirm opt in email has been added to the email queue for %s email address(es). ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Unable to send email to %s email address(es), because they are not opted in. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s email address do not have a valid id. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Two Factor Authentication failed';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'Two Factor Authentication code sent.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Two Factor Authentication code failed to send.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Thank you for submitting your interest.';

$app_strings['ERR_IP_CHANGE'] = 'Your session was terminated due to a significant change in your IP address';
$app_strings['ERR_RETURN'] = 'Επιστροφή στην Αρχική';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Password Grant',
    'client_credentials' => 'Client Credentials',
    'implicit' => 'Implicit',
    'authorization_code' => 'Κωδικός Εξουσιοδότησης'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => 'λεπτά',
    'hour' => 'ώρες',
    'day' => 'ημέρες',
    'week' => 'εβδομάδες',
    'month' => 'μήνες',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Αναζήτηση (νέα)',
    'UnifiedSearch' => 'Global Unified Search (legacy)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Personal',
    'shared' => 'Κοινόχρηστα',
    'group' => 'Γκρουπ',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'Συνδεδεμένο',
    'failed' => 'Failed',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'Σε εξέλιξη',
    'success' => 'Success',
    'warning' => 'Προειδοποίηση',
    'error' => 'Λάθος',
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

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'Παρουσιάστηκε ένα σφάλμα: ';
$app_strings['LBL_CLICK_HERE'] = 'Πατήστε εδώ';
$app_strings['LBL_TO_CONTINUE'] = ' για συνέχεια.';
$app_strings['LBL_OPT_OUT'] = 'Επιλογή εξόδου';
$app_strings['LBL_INVALID_EMAIL'] = 'Διαθέσιμη';
$app_strings['LBL_PRIMARY'] = 'Βασική Διεύθυνση Email';
$app_strings['LBL_EMAIL_ADDRESS'] = 'Διευθύνσεις Email';

$app_strings['IMAP_HANDLER_ERROR'] = 'ERROR: {error}; key was: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: test settings changed to "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Invalid request, use "{var}" value.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Unknown error occurred, key "{key}" not saved.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Test settings does not exists.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Key not found.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Key saving error.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Άγνωστο σφάλμα';
$app_strings['LBL_SEARCH_TITLE']                   = 'Search';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Κριτήρια αναζήτησης εισαγωγής';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Search';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Search';
$app_strings['LBL_SEARCH_QUERY']                   = 'Ερώτημα αναζήτησης: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Results per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Μηχανή: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Σύνολο αποτελεσμάτων: ';
$app_strings['LBL_SEARCH_PREV'] = 'Προηγούμενη';
$app_strings['LBL_SEARCH_NEXT'] = 'Επόμενη';
$app_strings['LBL_SEARCH_PAGE'] = 'Σελίδα ';
$app_strings['LBL_SEARCH_OF'] = ' από ';
$app_strings['LBL_INSIGHTS'] = 'Insights';
$app_strings['LBL_CHARTS'] = 'Charts';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Το γράφημα δεν βρέθηκε';
$app_strings['LBL_NO_DATA'] = 'Κανένα Δεδομένο';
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
$app_strings['LBL_STAT_DAYS'] = 'Ημέρα(ες)';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'Closed Per Year';
$app_strings['LBL_WAS_OPEN'] = 'This Case was Open For';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'This Case has been Open For';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'Number of Cases Per Account';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'Total Cases For This Account';
$app_strings['LBL_NONE_OUTSTANDING'] = 'Κανένας';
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
$app_strings['AOS_Contracts'] = 'Συμβάσεις';
$app_strings['AOS_Quotes'] = 'Προσφορές';
$app_strings['AOS_Invoices'] = 'Invoices';
$app_strings['LBL_PHOTO'] = 'Photo';
$app_strings['LBL_CASE_UPDATES'] = 'Ενημερώσεις Υποθέσεων';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Case Update Submitted';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Δημιουργία Στόχου';
$app_strings['LBL_CLEAR_FILTER'] = 'Clear Filter';
$app_strings['LBL_QUICK_FILTERS'] = 'Quick Filters';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'Filter successfully saved';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'Filter id not defined';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Do you want to proceed with action?';
$app_strings['LBL_SHOW_MORE'] = 'Show more';
$app_strings['LBL_SHOW_LESS'] = 'Show less';
$app_strings['LBL_LOAD_MORE'] = 'Load More';
$app_strings['LBL_EMPTY'] = '-- Empty --';
$app_strings['LBL_OPERATOR'] = 'Χειριστής';
$app_strings['LBL_START'] = 'Έναρξη';
$app_strings['LBL_END'] = 'End';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Bad config';


$app_strings['LBL_ACTION_SUCCESS'] = 'Action successful';

$app_strings['LBL_YES'] = 'Ναί';
$app_strings['LBL_NO'] = 'κανένα';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Αύξουσα';
$app_list_strings['sort_order']['desc'] = 'Φθίνουσα';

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
$app_strings['LBL_CREATE'] = "Δημιουργία Στόχου";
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

$app_strings['LBL_KEY'] = 'Κλειδί';
$app_strings['LBL_VALUE'] = 'Αξία';
$app_strings['LBL_OPTIONAL'] = 'Optional';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Optional. Set to use a specific connection string';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Outbound Account';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Inbound Account';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'System Account';
$app_strings['LBL_FROM_SYSTEM'] = 'Send From System';
$app_strings['LBL_SIGNATURE'] = 'Υπογραφή';
$app_strings['LBL_NEW_NOTIFICATION'] = "You have {{context.unread}} new notifications";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Ολοκληρωμένη';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Completed With Failures';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Failed';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Due: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Notified: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Quick Actions';
$app_strings['LBL_RELATIONSHIPS'] = 'Relationships';
$app_strings['LBL_SHOW_CC'] = 'Show Cc';
$app_strings['LBL_SHOW_BCC'] = 'Show Bcc';
$app_strings['LBL_CC'] = 'Κοιν';
$app_strings['LBL_BCC'] = 'Κρυφή Κοιν';
$app_strings['LNK_NEW_EMAIL'] = 'Nέο Email';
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
$app_strings['LBL_MEDIUM'] = 'Μεσαία';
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
$app_strings['LBL_SAT'] = 'Σάββατο';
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
$app_strings['LBL_INACTIVE'] = 'Ανενεργή';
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

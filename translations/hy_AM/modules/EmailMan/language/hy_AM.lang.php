<?php
/**
 *
 * SugarCRM Community Edition is a customer relationship management program developed by
 * SugarCRM, Inc. Copyright (C) 2004-2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SalesAgility Ltd.
 * Copyright (C) 2011 - 2019 SalesAgility Ltd.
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

$mod_strings = array(
    'LBL_SEND_DATE_TIME' => 'Ուղարկման ամսաթիվը',
    'LBL_SEND_ON' => 'Send On',
    'LBL_IN_QUEUE' => 'In Process',
    'LBL_IN_QUEUE_DATE' => 'Հերթում տեղաբախշման ամսաթիվը',

    'ERR_INT_ONLY_EMAIL_PER_RUN' => 'Օգտագործիր միայն ամբողջ թվի արժեքներ որոշակիացնելու ուղարկված նամակների թիվը մեկ փաթեթում',

    'LBL_ATTACHMENT_AUDIT' => ' ուղարկված է։ Այն չի կրկնօրինակվել լոկալ, սկավառակի տարածքը խնայելու համար։',
    'LBL_CONFIGURE_SETTINGS' => 'Կարգավորել էլ-փոստի կարգավորումները',
    'LBL_CUSTOM_LOCATION' => 'User Defined',
    'LBL_DEFAULT_LOCATION' => 'Default',

    'LBL_EMAIL_DEFAULT_DELETE_ATTACHMENTS' => 'Ջնջել նշումները և կցված ֆայլերը հեռացված նամակների հետ',
    'LBL_EMAIL_WARNING_NOTIFICATIONS' => 'Email warning notifications',
    'LBL_EMAIL_ENABLE_CONFIRM_OPT_IN' => 'Opt In Settings',
    'LBL_EMAIL_ENABLE_SEND_OPT_IN' => 'Automatically Send Opt In Email',
    'LBL_EMAIL_CONFIRM_OPT_IN_TEMPLATE_ID' => 'Confirm Opt In Email Template',
    'LBL_DRAFTS_POPUP' => 'Enable Drafts Popup',
    'LBL_LEGACY_EMAIL_COMPOSE_BEHAVIOR' => 'Enable Legacy Email Compose Behaviour',
    'LBL_EMAIL_OUTBOUND_CONFIGURATION' => 'Ելքային նամակների կարգավորումներ',
    'LBL_EMAILS_PER_RUN' => 'Number of emails processed/sent per batch:',
    'LBL_CAMPAIGN_MAX_RETRIES' => 'Maximum send retries per recipient on failure:',
    'LBL_CAMPAIGN_THRESHOLD' => 'Error threshold per batch (campaign pauses when reached, 0 to disable):',
    'LBL_CAMPAIGN_MARKETING_RECORDS_PER_RUN' => 'Number of emails marketing records to process per run:',
    'LBL_TRACKERS_ENABLED' => 'Trackers enabled:',
    'LBL_TRACKER_LINKS_ENABLED' => 'Tracker Links Enabled',
    'LBL_ID' => 'Id',
    'LBL_LIST_CAMPAIGN' => 'Campaign',
    'LBL_LIST_FORM_TITLE' => 'Սպասողների ցուցակ',
    'LBL_LIST_FROM_NAME' => 'From Name',
    'LBL_LIST_IN_QUEUE' => 'In Process',
    'LBL_LIST_MESSAGE_NAME' => 'Փոստառաքման հաղորդագրություն',
    'LBL_LIST_RECIPIENT_EMAIL' => 'Recipient Email',
    'LBL_LIST_RECIPIENT_NAME' => 'Recipient Name',
    'LBL_LIST_SEND_ATTEMPTS' => 'Ուղարկման փորձեր',
    'LBL_LIST_SEND_DATE_TIME' => 'Ուղարկել',
    'LBL_LIST_USER_NAME' => 'User Name',
    'LBL_LOCATION_ONLY' => 'Location',
    'LBL_LOCATION_TRACK' => 'Արշավներին հետևող ֆայլերի գտնվելու տեղը (campaign_tracker.php-ի նման)',
    'LBL_CAMP_MESSAGE_COPY' => 'Keep copies of campaign messages:',
    'LBL_CAMP_MESSAGE_COPY_DESC' => 'Would you like to store complete copies of <bold>EACH</bold> email message sent during all campaigns?  <bold>We recommend and default to no</bold>. Choosing no will store only the template that is sent and the needed variables to recreate the individual message.',
    'LBL_MAIL_SENDTYPE' => 'Mail Transfer Agent:',
    'LBL_MAIL_SMTPAUTH_REQ' => 'Օգտագործել SMTP իսկորոշումը',
    'LBL_MAIL_SMTPPASS' => 'Password:',
    'LBL_MAIL_SMTPPORT' => 'SMTP Port:',
    'LBL_MAIL_SMTPSERVER' => 'SMTP Mail սերվեր․',
    'LBL_MAIL_SMTPUSER' => 'Օգտանուն․',
    'LBL_CHOOSE_EMAIL_PROVIDER' => 'Ընտրեք Ձեր էլ-փոստի մատակարարին',
    'LBL_YAHOOMAIL_SMTPPASS' => 'Yahoo! էլ-փոստ-գաղտնաբառ',
    'LBL_YAHOOMAIL_SMTPUSER' => 'Yahoo! էլ-փոստ ID',
    'LBL_GMAIL_SMTPPASS' => 'Gmail գաղտնաբառ',
    'LBL_GMAIL_SMTPUSER' => 'Gmail էլ-փոստի հասցե',
    'LBL_EXCHANGE_SMTPPASS' => 'Exchange - գաղտնաբառ',
    'LBL_EXCHANGE_SMTPUSER' => 'Exchange - Օգտանուն',
    'LBL_EXCHANGE_SMTPPORT' => 'Exchange - սերվերի պորտ',
    'LBL_EXCHANGE_SMTPSERVER' => 'Exchange սերվեր',
    'LBL_EMAIL_LINK_TYPE' => 'Էլ-փոստի կլիենտ',
    'LBL_MARKETING_ID' => 'Marketing Id',
    'LBL_LIST_MARKETING_NAME' => 'Marketing Name',
    'LBL_MODULE_ID' => 'EmailMan',
    'LBL_MODULE_NAME' => 'Email Settings',
    'LBL_MODULE_TITLE' => 'Ելքային էլ-փոստի հերթականության կառավարում',
    'LBL_NOTIFICATION_ON_DESC' => 'Երբ միացված է, էլ-նամակ է ուղարկվում օգտվողներին, եթե գրառումները նշանակված են նրանց:',
    'LBL_NOTIFY_FROMADDRESS' => '"From" Address:',
    'LBL_NOTIFY_FROMNAME' => '"From" Name:',
    'LBL_NOTIFY_ON' => 'Ծանուցումների բաժանում',
    'LBL_NOTIFY_TITLE' => 'Էլ-փոստի ընտրանքներ',
    'LBL_OUTBOUND_EMAIL_TITLE' => 'Ելքային էլ-փոստի ընտրանքներ',
    'LBL_RELATED_ID' => 'Related Id',
    'LBL_RELATED_TYPE' => 'Related Type',
    'LBL_SEARCH_FORM_TITLE' => 'Որոնման հերթ',
    'TRACKING_ENTRIES_LOCATION_DEFAULT_VALUE' => 'Value of Config.php setting site_url',
    'TXT_REMOVE_ME_ALT' => 'Հեռացրեք ինքներդ ձեզ այս էլ-փոստի ցուցակից, գնացեք',
    'TXT_REMOVE_ME_CLICK' => 'սեղմեք այստեղ',
    'TXT_REMOVE_ME' => 'Ինչպես հեռացնել ձեզ էլեկտրոնային փոստի ցուցակից',
    'LBL_NOTIFY_SEND_FROM_ASSIGNING_USER' => 'Send notification from the email address of the assigning user',

    'LBL_SECURITY_TITLE' => 'Էլ․փոստի անվտանգության կարգավորումները ',
    'LBL_SECURITY_DESC' => 'Նշել այն պիտակները, որոնք չեն թույլատրվում մուտքային էլ-փոստում կամ չեն ցուցադրվում էլ-փոստի մոդուլում։',
    'LBL_SECURITY_APPLET' => 'Applet պիտակ',
    'LBL_SECURITY_BASE' => 'Ստանդարտ պիտակ',
    'LBL_SECURITY_EMBED' => 'Ներդրված պիտակ',
    'LBL_SECURITY_FORM' => 'Պիտակի ձևը',
    'LBL_SECURITY_FRAME' => 'Պիտակի կառուցվածքը',
    'LBL_SECURITY_FRAMESET' => 'Frameset պիտակ',
    'LBL_SECURITY_IFRAME' => 'iFrame պիտակ',
    'LBL_SECURITY_IMPORT' => 'Ներմուծման պիտակ',
    'LBL_SECURITY_LAYER' => 'Layer պիտակ',
    'LBL_SECURITY_LINK' => 'Հղման պիտակ',
    'LBL_SECURITY_OBJECT' => 'Օբյեկտի հատկորոշիչը',
    'LBL_SECURITY_OUTLOOK_DEFAULTS' => 'Ընտրել Outlook-ի լռելյան անվտանգության նվազագույն կարգավորումները (հնարավոր է սխալ կողմում է ցուցադրվել)',
    'LBL_SECURITY_STYLE' => 'Style պիտակ',
    'LBL_SECURITY_TOGGLE_ALL' => 'Միացնել բոլոր ընտրանքները',
    'LBL_SECURITY_XMP' => 'Xmp պիտակ',
    'LBL_YES' => 'Yes',
    'LBL_NO' => 'No',
    'LBL_PREPEND_TEST' => '[Թեստ]․ ',
    'LBL_SEND_ATTEMPTS' => 'Send Attempts',
    'LBL_OUTGOING_SECTION_HELP' => 'Կարգավորել լռելյայն ելից փոստի սերվերը, ծանուցումները, այդ թվում`գործընթացի զգուշացումները ուղարկելու համար։',
    'LBL_ALLOW_DEFAULT_SELECTION' => "Users may send as this account's identity:",
    'LBL_ALLOW_DEFAULT_SELECTION_HELP' => 'Երբ ընտրված է այս ընտրանքը, բոլոր օգտվողները կկարողանան ուղարկել նամակներ, օգտագործելով նույն ելքային<br> փոստի հաշիվ, որն օգտագործվում է համակարգի ծանուցումները և հիշեցումները ուղարկելու համար։ Եթե այդ ընտրանքը չի ընտրված, Հայաստանում օգտվողները կարող են օգտագործել ելքային փոստի սերվերը այն պայմանով, եթե տրամադրեն իրենց հաշվի տվյալները։',
    'LBL_FROM_ADDRESS_HELP' => 'Երբ միացված է, նշանակվող օգտագործողի/ների անունը և էլ-փոստի հասցեն կցուցադրվի էլ-փոստի դաշտում։ Այս ֆունկցիան չի կարող աշխատել, եթե SMTP սերվերը թույլ չի տալիս ուղարկել տարբեր նամակներ, որոնց ուղարկողի հասցեն տարբերվում է սերվերի հասցեից։',
    'LBL_HELP' => 'Help' /*for 508 compliance fix*/,
    'LBL_OUTBOUND_EMAIL_ACCOUNT_VIEW' => 'View Outbound Email Accounts',
    'LBL_WEB_TO_LEAD_TITLE' => 'Web to Lead Options',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS' => 'Web to Lead allowed redirect hosts',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_HELP' => 'Only the host names listed here (one per row, for example www.example.com) may be redirected to after a Web to Lead form is submitted. When the list is empty, Web to Lead forms are not redirected.',
    'LBL_WEB_TO_LEAD_ADD_HOST' => 'Add host',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOST_INVALID' => 'Enter a host name only, for example www.example.com',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_IGNORED' => 'Campaign Settings saved. Ignored invalid Web to Lead redirect host(s): %s',
    'LBL_SYSTEM_OUTBOUND_EMAIL_ACCOUNT' => 'System Outbound Email Account',
    'LBL_ALLOW_SEND_AS_USER' => 'Users may send as themselves:',
    'LBL_ALLOW_SEND_AS_USER_DESC' => 'When enabled, <b>all</b> users can send email using the outgoing mail server, using their own primary email address as the &quot;From:&quot; address.<br>This feature might not work with SMTP servers that do not allow sending from a different email account than the server account.',
    'LBL_EMAIL_IMPORT_CONFIGURATION' => 'Email Import Configuration',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD' => 'Threshold for Number of Emails Imported Per Run (per Mailbox)',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD_DESC' => 'Threshold of emails to import per run. Default is 25. Each run will go through each day in the mailbox within the set timeframe, from oldest to most recent. It will import all emails on each day until the total emails imported on this run exceeds the threshold. Once met, the job will stop and mark the last day imported, starting there on the next run.',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START' => 'Starting Point for New Mailbox Imports',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START_DESC' => 'Period of time from which emails will start being imported. For example, selecting 30 Days will start with emails from 30 days ago and move forward from there.',
    'LBL_EMAIL_IMPORT_FETCH_UNREAD_ONLY' => 'Only fetch unread emails when importing',
);

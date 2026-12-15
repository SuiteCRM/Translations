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
    'LBL_SEND_DATE_TIME' => 'Išsiuntimo data',
    'LBL_SEND_ON' => 'Send On',
    'LBL_IN_QUEUE' => 'Progrese',
    'LBL_IN_QUEUE_DATE' => 'Eilėje data',

    'ERR_INT_ONLY_EMAIL_PER_RUN' => 'Naudoti tik sveikus skaičius nurodant siunčiamų laiškų skaičių per vieną kartą',

    'LBL_ATTACHMENT_AUDIT' => 'išsiųsta. Kopija archyve neišsaugota siekiant sutaupyti disko vietą.',
    'LBL_CONFIGURE_SETTINGS' => 'Konfigūruoti el. pašto nustatymus',
    'LBL_CUSTOM_LOCATION' => 'Vartotojo pasirinktas',
    'LBL_DEFAULT_LOCATION' => 'Numatytas',

    'LBL_EMAIL_DEFAULT_DELETE_ATTACHMENTS' => 'Ištrinti susijusius užrašus ir prisegtus, kai ištrinamas pats laiškas',
    'LBL_EMAIL_WARNING_NOTIFICATIONS' => 'Email warning notifications',
    'LBL_EMAIL_ENABLE_CONFIRM_OPT_IN' => 'Opt In Settings',
    'LBL_EMAIL_ENABLE_SEND_OPT_IN' => 'Automatically Send Opt In Email',
    'LBL_EMAIL_CONFIRM_OPT_IN_TEMPLATE_ID' => 'Confirm Opt In Email Template',
    'LBL_DRAFTS_POPUP' => 'Enable Drafts Popup',
    'LBL_LEGACY_EMAIL_COMPOSE_BEHAVIOR' => 'Enable Legacy Email Compose Behaviour',
    'LBL_EMAIL_OUTBOUND_CONFIGURATION' => 'Išeinančių laiškų nustatymas',
    'LBL_EMAILS_PER_RUN' => 'Number of emails processed/sent per batch:',
    'LBL_CAMPAIGN_MAX_RETRIES' => 'Maximum send retries per recipient on failure:',
    'LBL_CAMPAIGN_THRESHOLD' => 'Error threshold per batch (campaign pauses when reached, 0 to disable):',
    'LBL_CAMPAIGN_MARKETING_RECORDS_PER_RUN' => 'Number of emails marketing records to process per run:',
    'LBL_TRACKERS_ENABLED' => 'Trackers enabled:',
    'LBL_TRACKER_LINKS_ENABLED' => 'Tracker Links Enabled',
    'LBL_ID' => 'Id',
    'LBL_LIST_CAMPAIGN' => 'Kampanija',
    'LBL_LIST_FORM_TITLE' => 'Eilė',
    'LBL_LIST_FROM_NAME' => 'Siuntėjo vardas',
    'LBL_LIST_IN_QUEUE' => 'Vykdomas',
    'LBL_LIST_MESSAGE_NAME' => 'Marketingo laiškas',
    'LBL_LIST_RECIPIENT_EMAIL' => 'Gavėjo el. paštas',
    'LBL_LIST_RECIPIENT_NAME' => 'Recipient Name',
    'LBL_LIST_SEND_ATTEMPTS' => 'Siuntimo bandymai',
    'LBL_LIST_SEND_DATE_TIME' => 'Išsiųsta',
    'LBL_LIST_USER_NAME' => 'Vartotojas vardas',
    'LBL_LOCATION_ONLY' => 'Location',
    'LBL_LOCATION_TRACK' => 'Kampanijos nuorodų sekimo failas (kaip campaign_tracker.php)',
    'LBL_CAMP_MESSAGE_COPY' => 'Kaupti išsiųstų kampanijų laiškų kopijas:',
    'LBL_CAMP_MESSAGE_COPY_DESC' => 'Ar norėtumėte kaupti išsiųstų kampanijų laiškų kopijas visoms kampanijoms?  Mes rekomenduojame nekaupti. Pasirinkus nekaupti bus saugomi tik šablonai ir kintamieji reikalingi perkurti žinutę.',
    'LBL_MAIL_SENDTYPE' => 'Pašto siuntimo agentas:',
    'LBL_MAIL_SMTPAUTH_REQ' => 'Naudoti SMTP identifikaciją?',
    'LBL_MAIL_SMTPPASS' => 'Identifikuojamas slaptažodis',
    'LBL_MAIL_SMTPPORT' => 'SMTP Port:',
    'LBL_MAIL_SMTPSERVER' => 'SMTP pašto serveris:',
    'LBL_MAIL_SMTPUSER' => 'Vartoto vardas:',
    'LBL_CHOOSE_EMAIL_PROVIDER' => 'Pasirinkite savo pašto tiekėją',
    'LBL_YAHOOMAIL_SMTPPASS' => 'Yahoo! pašto slaptažodis',
    'LBL_YAHOOMAIL_SMTPUSER' => 'Yahoo! pašto ID',
    'LBL_GMAIL_SMTPPASS' => 'Gmail slaptažodis',
    'LBL_GMAIL_SMTPUSER' => 'Gmail pašto adresas',
    'LBL_EXCHANGE_SMTPPASS' => 'Exchange slaptažodis',
    'LBL_EXCHANGE_SMTPUSER' => 'Exchange vartotojo vardas',
    'LBL_EXCHANGE_SMTPPORT' => 'Exchange serverio portas',
    'LBL_EXCHANGE_SMTPSERVER' => 'Exchange serveris',
    'LBL_EMAIL_LINK_TYPE' => 'Pašto klientas',
    'LBL_MARKETING_ID' => 'Marketingo id',
    'LBL_LIST_MARKETING_NAME' => 'Marketing Name',
    'LBL_MODULE_ID' => 'EmailMan',
    'LBL_MODULE_NAME' => 'Pašto nustatymai.',
    'LBL_MODULE_TITLE' => 'Laiškų paruoštų išsiuntimui eilės valdymas',
    'LBL_NOTIFICATION_ON_DESC' => 'Siųsti elektroninius perspėjamus vartotojams, kai jiems yra priskiriami nauji įrašai.',
    'LBL_NOTIFY_FROMADDRESS' => '"From" Address:',
    'LBL_NOTIFY_FROMNAME' => '"From" Name:',
    'LBL_NOTIFY_ON' => 'Perspėjimas apie naujus paskyrimus',
    'LBL_NOTIFY_TITLE' => 'Pašto nustatymai',
    'LBL_OUTBOUND_EMAIL_TITLE' => 'Išeinančio pašto nustatymai',
    'LBL_RELATED_ID' => 'Related Id',
    'LBL_RELATED_TYPE' => 'Related Type',
    'LBL_SEARCH_FORM_TITLE' => 'Eilės paieška',
    'TRACKING_ENTRIES_LOCATION_DEFAULT_VALUE' => 'Config.php reikšmė nustatanti  site_url',
    'TXT_REMOVE_ME_ALT' => 'Mes gerbiame Jūsų privatumą. Jei šį laišką gavote per klaidą ar nenorite gauti naujienų ir specialių pasiūlymų elektroniniu paštu, spauskite apačioje esančią nuorodą',
    'TXT_REMOVE_ME_CLICK' => 'spauskite čia',
    'TXT_REMOVE_ME' => 'Mes gerbiame Jūsų privatumą. Jei šį laišką gavote per klaidą ar nenorite gauti naujienų ir specialių pasiūlymų elektroniniu paštu, spauskite apačioje esančią nuorodą',
    'LBL_NOTIFY_SEND_FROM_ASSIGNING_USER' => 'Send notification from the email address of the assigning user',

    'LBL_SECURITY_TITLE' => 'Pašto saugumo nustatymai',
    'LBL_SECURITY_DESC' => 'Pažymėkite ko nerodyti pašto modulyje.',
    'LBL_SECURITY_APPLET' => 'Applet žymė',
    'LBL_SECURITY_BASE' => 'Base žymė',
    'LBL_SECURITY_EMBED' => 'Embed žymė',
    'LBL_SECURITY_FORM' => 'Form žymė',
    'LBL_SECURITY_FRAME' => 'Frame žymė',
    'LBL_SECURITY_FRAMESET' => 'Frameset žymė',
    'LBL_SECURITY_IFRAME' => 'iFrame žymė',
    'LBL_SECURITY_IMPORT' => 'Import žymė',
    'LBL_SECURITY_LAYER' => 'Layer žymė',
    'LBL_SECURITY_LINK' => 'Link žymė',
    'LBL_SECURITY_OBJECT' => 'Object žymė',
    'LBL_SECURITY_OUTLOOK_DEFAULTS' => 'Pasirinkite minimalius Outlook apsaugos nustatymus',
    'LBL_SECURITY_STYLE' => 'Style žymė',
    'LBL_SECURITY_TOGGLE_ALL' => 'Perjungti visus pasirinkimus',
    'LBL_SECURITY_XMP' => 'Xmp žymė',
    'LBL_YES' => 'Yes',
    'LBL_NO' => '--Tuščia--',
    'LBL_PREPEND_TEST' => '[Testas]:',
    'LBL_SEND_ATTEMPTS' => 'Bandymai siųsti',
    'LBL_OUTGOING_SECTION_HELP' => 'Prašome suvesti išeinančio pašto serverio nustatymus, kad būtų galima siųsti el. perspėjimus.',
    'LBL_ALLOW_DEFAULT_SELECTION' => "Users may send as this account's identity:",
    'LBL_ALLOW_DEFAULT_SELECTION_HELP' => 'Kai pasirinksite šią opciją, visi vartotojai galės siųsti laiškus naudodamiesi bendru sistemos išeinančiu pašto klientu.<br> Kitu atveju vartotojai turės siųsti laiškus per savo nustatytą išeinantį pašto klientą.',
    'LBL_FROM_ADDRESS_HELP' => 'Kai įjungta nuostata, priskiriamo vartotojo vardas ir jo pašto adresas bus įtrauktas į Siuntėjo lauką. Šis pasirinkimas gali neveikti su SMTP serveriu tam tikrose situacijose.',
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

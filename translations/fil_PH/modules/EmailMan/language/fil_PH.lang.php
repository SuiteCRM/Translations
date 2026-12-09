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
    'LBL_SEND_DATE_TIME' => 'Ipadala ang petsa',
    'LBL_SEND_ON' => 'I-on ang pagpadla',
    'LBL_IN_QUEUE' => 'Nag Proseso',
    'LBL_IN_QUEUE_DATE' => 'Nailinyang Petsa',

    'ERR_INT_ONLY_EMAIL_PER_RUN' => 'Gumamit lamang ng mga halaga na integer upang tukuyin ang bilang ng mga email na naipadala sa bawat batch',

    'LBL_ATTACHMENT_AUDIT' => ' naipadala. ito ay hindi lokal na naduplika upang i-conserve ang paggamit ng disk.',
    'LBL_CONFIGURE_SETTINGS' => 'I-configure ang mga setting ng email',
    'LBL_CUSTOM_LOCATION' => 'Tumutukoy sa Gumagamit',
    'LBL_DEFAULT_LOCATION' => 'Default',

    'LBL_EMAIL_DEFAULT_DELETE_ATTACHMENTS' => 'I-delete ang mga kaugnay na mga note & mga maglalakip kasama ang mga natanggal na mga email',
    'LBL_EMAIL_WARNING_NOTIFICATIONS' => 'Email warning notifications',
    'LBL_EMAIL_ENABLE_CONFIRM_OPT_IN' => 'Mga setting ng Opt In',
    'LBL_EMAIL_ENABLE_SEND_OPT_IN' => 'Awtomatikong mag-padala ng Opt In email',
    'LBL_EMAIL_CONFIRM_OPT_IN_TEMPLATE_ID' => 'I-confirm ang Template ng Opt In Email',
    'LBL_DRAFTS_POPUP' => 'Enable Drafts Popup',
    'LBL_LEGACY_EMAIL_COMPOSE_BEHAVIOR' => 'Enable Legacy Email Compose Behaviour',
    'LBL_EMAIL_OUTBOUND_CONFIGURATION' => 'Kumpigurasyon ng Outgoing Mail',
    'LBL_EMAILS_PER_RUN' => 'Number of emails processed/sent per batch:',
    'LBL_CAMPAIGN_MAX_RETRIES' => 'Maximum send retries per recipient on failure:',
    'LBL_CAMPAIGN_THRESHOLD' => 'Error threshold per batch (campaign pauses when reached, 0 to disable):',
    'LBL_CAMPAIGN_MARKETING_RECORDS_PER_RUN' => 'Number of emails marketing records to process per run:',
    'LBL_TRACKERS_ENABLED' => 'Trackers enabled:',
    'LBL_TRACKER_LINKS_ENABLED' => 'Tracker Links Enabled',
    'LBL_ID' => 'Id',
    'LBL_LIST_CAMPAIGN' => 'Ang kampanya',
    'LBL_LIST_FORM_TITLE' => 'Pila',
    'LBL_LIST_FROM_NAME' => 'Pangalan mula sa',
    'LBL_LIST_IN_QUEUE' => 'Nag Proseso',
    'LBL_LIST_MESSAGE_NAME' => 'Marketing na mensahe',
    'LBL_LIST_RECIPIENT_EMAIL' => 'Ang email ay tumatanggap',
    'LBL_LIST_RECIPIENT_NAME' => 'Ang pangalan na tutanggap',
    'LBL_LIST_SEND_ATTEMPTS' => 'Mga attempt sa pagpadala',
    'LBL_LIST_SEND_DATE_TIME' => 'I-on ang pagpadla',
    'LBL_LIST_USER_NAME' => 'Ang Pangalan ng Gumagamit',
    'LBL_LOCATION_ONLY' => 'Lokasyon',
    'LBL_LOCATION_TRACK' => 'Lokasyon ng mga file na nagta-track ng kampanya (tulad ng campaign_tracker.php)',
    'LBL_CAMP_MESSAGE_COPY' => 'Panatilihin ang kopya ng mga mensahe ng kampanya:',
    'LBL_CAMP_MESSAGE_COPY_DESC' => 'Gusto mo bang mag-imbak ng kumpletong mga kopya ng <bold>EACH</bold>email na mensahing napadala sa panahon ng lahat ng kampanya? <bold>Inirekomenda namin at idine-default na walang</bold>. Pagpili ng wala ay mag-iimbak lamang ng template na ipinadala at ang mga kinakailangang variable para gawing muli ang indibidwal na mensahe.',
    'LBL_MAIL_SENDTYPE' => 'Ahente sa Paglilipat ng Mail:',
    'LBL_MAIL_SMTPAUTH_REQ' => 'Gamitin ang SMTP na pagpapatunay:',
    'LBL_MAIL_SMTPPASS' => 'Password:',
    'LBL_MAIL_SMTPPORT' => 'Ang Port ng SMTP:',
    'LBL_MAIL_SMTPSERVER' => 'Server ng SMTP Mail:',
    'LBL_MAIL_SMTPUSER' => 'Pangalan ng user:',
    'LBL_CHOOSE_EMAIL_PROVIDER' => 'Pumili ng taga-provide ng iyong Email',
    'LBL_YAHOOMAIL_SMTPPASS' => 'Yahoo! Password ng Mail',
    'LBL_YAHOOMAIL_SMTPUSER' => 'Yahoo! ID ng Mail',
    'LBL_GMAIL_SMTPPASS' => 'Password ng Gmail',
    'LBL_GMAIL_SMTPUSER' => 'Email Address ng Gmail',
    'LBL_EXCHANGE_SMTPPASS' => 'Magpalit ng Password',
    'LBL_EXCHANGE_SMTPUSER' => 'Magpalit ng Pangalan ng user',
    'LBL_EXCHANGE_SMTPPORT' => 'Magpalit ng Port ng Server',
    'LBL_EXCHANGE_SMTPSERVER' => 'Magpalit ng Server',
    'LBL_EMAIL_LINK_TYPE' => 'Email ng kliyente',
    'LBL_MARKETING_ID' => 'Id ng marketing',
    'LBL_LIST_MARKETING_NAME' => 'Pangalan ng marketing',
    'LBL_MODULE_ID' => 'EmailMan',
    'LBL_MODULE_NAME' => 'Mga Setting ng Email',
    'LBL_MODULE_TITLE' => 'Pamamahala ng pila ng Outbound Email',
    'LBL_NOTIFICATION_ON_DESC' => 'Kapag nai-enable, ang mga email ay naipasa sa mga user kapag ang mga rekord ay nai-assigne sa kanila.',
    'LBL_NOTIFY_FROMADDRESS' => '"Mula sa" Lugar:',
    'LBL_NOTIFY_FROMNAME' => '"Pinagmulan" ng pangalan:',
    'LBL_NOTIFY_ON' => 'Mga notipikasyon ng tungkulin',
    'LBL_NOTIFY_TITLE' => 'Mga opsyon ng email',
    'LBL_OUTBOUND_EMAIL_TITLE' => 'Mga opsyon ng outbound email',
    'LBL_RELATED_ID' => 'Ang id na kaugnay nito',
    'LBL_RELATED_TYPE' => 'Uri ng nauugnay',
    'LBL_SEARCH_FORM_TITLE' => 'Paghahanap ng pila',
    'TRACKING_ENTRIES_LOCATION_DEFAULT_VALUE' => 'Halaga ng Config.php setting sa site_url',
    'TXT_REMOVE_ME_ALT' => 'Upang matanggal ang iyong sarili mula sa listahan ng email na ito pumunta sa',
    'TXT_REMOVE_ME_CLICK' => 'mag-click dito',
    'TXT_REMOVE_ME' => 'Upang matanggal ang iyong sarili mula sa listahan ng email na ito ',
    'LBL_NOTIFY_SEND_FROM_ASSIGNING_USER' => 'Ang itinalagang gumagamit ay nagpadala ng abiso mula sa direksyon ng email',

    'LBL_SECURITY_TITLE' => 'Mga setting ng siguradidad ng email',
    'LBL_SECURITY_DESC' => 'I-check ang sumusunod na kailangang hindi pinapayagan sa pamamagitan ng inboundEmail o naka-displey sa modyul ng mga email.',
    'LBL_SECURITY_APPLET' => 'Tag ng applet',
    'LBL_SECURITY_BASE' => 'Tag ng base',
    'LBL_SECURITY_EMBED' => 'I-embed ang tag',
    'LBL_SECURITY_FORM' => 'Tag ng form',
    'LBL_SECURITY_FRAME' => 'Tag ng frame',
    'LBL_SECURITY_FRAMESET' => 'Tag ng Frameset',
    'LBL_SECURITY_IFRAME' => 'tag ng iFrame',
    'LBL_SECURITY_IMPORT' => 'Tag ng Import',
    'LBL_SECURITY_LAYER' => 'Tag ng layer',
    'LBL_SECURITY_LINK' => 'Tag ng link',
    'LBL_SECURITY_OBJECT' => 'Tag ng object',
    'LBL_SECURITY_OUTLOOK_DEFAULTS' => 'Piliin ang outlook default minimum security security (errs sa gilid ng tamang displey).',
    'LBL_SECURITY_STYLE' => 'Tag ng style',
    'LBL_SECURITY_TOGGLE_ALL' => 'I-toggle lahat na mga opsyon',
    'LBL_SECURITY_XMP' => 'Tag ng Xmp',
    'LBL_YES' => 'Oo',
    'LBL_NO' => 'Hindi',
    'LBL_PREPEND_TEST' => '[Test]: ',
    'LBL_SEND_ATTEMPTS' => 'Mga attempt sa pagpadala',
    'LBL_OUTGOING_SECTION_HELP' => 'I-configure ang default outgoing mail server para sa pagpapadala ng mga notification ng email, kasama na ang mga alert ng workflow.',
    'LBL_ALLOW_DEFAULT_SELECTION' => "Users may send as this account's identity:",
    'LBL_ALLOW_DEFAULT_SELECTION_HELP' => 'Kapag ang opsyon na ito ay napili, lahat ng mga user ay pwedeng pagpa ng mga email gamit ang parehong outgoing<br>mail account na ginamit upang magpadala ng mga notipikasyon at mga alerto ng sistema. kapag ang opsyon ay hindi napili,<br> mga user ay maari paring gamitin ang server ng outgoing mail pagkatapos nilang mag-provide ng impormasyon ng sariling account.',
    'LBL_FROM_ADDRESS_HELP' => 'Kapag nai-enable, ang pangalan ng assigning user at email address ay masasama sa From frield ng email. ang feature na ito ay maaring hindi mag work sa mga server ng SMTP na hindi pupamayag sa pagpapadala sa ibang email account kaysa sa server account.',
    'LBL_HELP' => 'Tulong' /*for 508 compliance fix*/,
    'LBL_OUTBOUND_EMAIL_ACCOUNT_VIEW' => 'Tingnan ang papalabas ng mga email akwant',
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

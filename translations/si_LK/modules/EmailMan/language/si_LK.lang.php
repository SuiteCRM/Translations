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
    'LBL_SEND_DATE_TIME' => 'දිනය යවන්න',
    'LBL_SEND_ON' => 'Send On',
    'LBL_IN_QUEUE' => 'In Process',
    'LBL_IN_QUEUE_DATE' => 'පේළි දිනය',

    'ERR_INT_ONLY_EMAIL_PER_RUN' => 'කණ්ඩායම එක් යවන ඊමේල් සංඛ්යාව නියම කිරීමට පමණක් පූර්ණ සංඛ්යාමය අගයන් භාවිතා කරන්න',

    'LBL_ATTACHMENT_AUDIT' => 'යවන ලදී. එය තැටියට භාවිතය සංරක්ෂණය කිරීම සඳහා එක්කෝ කොබැඳි නැත්නම් ස්ථානීකව නොපවතියි, දෙබිඩි නැත.',
    'LBL_CONFIGURE_SETTINGS' => 'විද්යුත් සැකසුම් සකසන්න',
    'LBL_CUSTOM_LOCATION' => 'User Defined',
    'LBL_DEFAULT_LOCATION' => 'Default',

    'LBL_EMAIL_DEFAULT_DELETE_ATTACHMENTS' => 'මකාදැමුවා විද්යුත් තැපැල් පණිවුඩ සමග සම්බන්ධ සටහන් සහ ඇමුණුම් Delete',
    'LBL_EMAIL_WARNING_NOTIFICATIONS' => 'Email warning notifications',
    'LBL_EMAIL_ENABLE_CONFIRM_OPT_IN' => 'Opt In Settings',
    'LBL_EMAIL_ENABLE_SEND_OPT_IN' => 'Automatically Send Opt In Email',
    'LBL_EMAIL_CONFIRM_OPT_IN_TEMPLATE_ID' => 'Confirm Opt In Email Template',
    'LBL_DRAFTS_POPUP' => 'Enable Drafts Popup',
    'LBL_LEGACY_EMAIL_COMPOSE_BEHAVIOR' => 'Enable Legacy Email Compose Behaviour',
    'LBL_EMAIL_OUTBOUND_CONFIGURATION' => 'පිටතට යන තැපැල් වින්යාස',
    'LBL_EMAILS_PER_RUN' => 'Number of emails processed/sent per batch:',
    'LBL_CAMPAIGN_MAX_RETRIES' => 'Maximum send retries per recipient on failure:',
    'LBL_CAMPAIGN_THRESHOLD' => 'Error threshold per batch (campaign pauses when reached, 0 to disable):',
    'LBL_CAMPAIGN_MARKETING_RECORDS_PER_RUN' => 'Number of emails marketing records to process per run:',
    'LBL_TRACKERS_ENABLED' => 'Trackers enabled:',
    'LBL_TRACKER_LINKS_ENABLED' => 'Tracker Links Enabled',
    'LBL_ID' => 'Id',
    'LBL_LIST_CAMPAIGN' => 'ව්යාපාරය',
    'LBL_LIST_FORM_TITLE' => 'පෝලිමේ',
    'LBL_LIST_FROM_NAME' => 'නම සිට',
    'LBL_LIST_IN_QUEUE' => 'In Process',
    'LBL_LIST_MESSAGE_NAME' => 'අලෙවි පණිවුඩය',
    'LBL_LIST_RECIPIENT_EMAIL' => 'Recipient Email',
    'LBL_LIST_RECIPIENT_NAME' => 'Recipient Name',
    'LBL_LIST_SEND_ATTEMPTS' => 'උත්සාහ යවන්න',
    'LBL_LIST_SEND_DATE_TIME' => 'දින යවන්න',
    'LBL_LIST_USER_NAME' => 'පරිශීලක නාමය',
    'LBL_LOCATION_ONLY' => 'Location',
    'LBL_LOCATION_TRACK' => '(ව්යාපාරය tracker.php වැනි) ව්යාපාරය ගැනීමේ ගොනු පිහිටීම',
    'LBL_CAMP_MESSAGE_COPY' => 'Keep copies of campaign messages:',
    'LBL_CAMP_MESSAGE_COPY_DESC' => 'Would you like to store complete copies of <bold>EACH</bold> email message sent during all campaigns?  <bold>We recommend and default to no</bold>. Choosing no will store only the template that is sent and the needed variables to recreate the individual message.',
    'LBL_MAIL_SENDTYPE' => 'Mail Transfer Agent:',
    'LBL_MAIL_SMTPAUTH_REQ' => 'SMTP සත්යාපනය භාවිතා කරන්න:',
    'LBL_MAIL_SMTPPASS' => 'Password:',
    'LBL_MAIL_SMTPPORT' => 'SMTP තොට:',
    'LBL_MAIL_SMTPSERVER' => 'SMTP තැපැල් සේවාදායකය:',
    'LBL_MAIL_SMTPUSER' => 'පරිශීලක නාමය:',
    'LBL_CHOOSE_EMAIL_PROVIDER' => 'ඔබගේ විද්යුත් සපයන්නා තෝරා ගන්න',
    'LBL_YAHOOMAIL_SMTPPASS' => 'යාහු! තැපැල් මුරපදය',
    'LBL_YAHOOMAIL_SMTPUSER' => 'යාහු! තැපැල් හැඳුනුම්පත',
    'LBL_GMAIL_SMTPPASS' => 'ජීමේල් මුරපදය',
    'LBL_GMAIL_SMTPUSER' => 'ජීමේල් විද්යුත් තැපැල් ලිපිනය',
    'LBL_EXCHANGE_SMTPPASS' => 'විනිමය මුරපදය',
    'LBL_EXCHANGE_SMTPUSER' => 'විනිමය පරිශීලක නාමය',
    'LBL_EXCHANGE_SMTPPORT' => 'විනිමය සේවාදායකය වරාය',
    'LBL_EXCHANGE_SMTPSERVER' => 'විනිමය සේවාදායකය',
    'LBL_EMAIL_LINK_TYPE' => 'විද්යුත් සේවාලාභියා',
    'LBL_MARKETING_ID' => 'Marketing Id',
    'LBL_LIST_MARKETING_NAME' => 'Marketing Name',
    'LBL_MODULE_ID' => 'EmailMan',
    'LBL_MODULE_NAME' => 'වි-තැපෑලේ සැකසුම්',
    'LBL_MODULE_TITLE' => 'බැහැරගත විද්යුත් පෝලිමේ කළමනාකරණ',
    'LBL_NOTIFICATION_ON_DESC' => 'වාර්තා ඔවුන්ට පවරා විට සක්රීය ඊ-තැපැල් පරිශීලකයන් වෙත එවූ විට.',
    'LBL_NOTIFY_FROMADDRESS' => '"From" Address:',
    'LBL_NOTIFY_FROMNAME' => '"From" Name:',
    'LBL_NOTIFY_ON' => 'පැවරුම නිවේදන',
    'LBL_NOTIFY_TITLE' => 'විද්යුත් විකල්ප',
    'LBL_OUTBOUND_EMAIL_TITLE' => 'බැහැරගත විද්යුත් විකල්ප',
    'LBL_RELATED_ID' => 'Related Id',
    'LBL_RELATED_TYPE' => 'සබැඳි වර්ගය',
    'LBL_SEARCH_FORM_TITLE' => 'පෝලිමේ සොයන්න',
    'TRACKING_ENTRIES_LOCATION_DEFAULT_VALUE' => 'Value of Config.php setting site_url',
    'TXT_REMOVE_ME_ALT' => 'මෙම ඊ-තැපැල් ලැයිස්තුව සිට ඔබ ඉවත් කිරීම සඳහා යන්න',
    'TXT_REMOVE_ME_CLICK' => 'මෙහි ක්ලික් කරන්න',
    'TXT_REMOVE_ME' => 'මෙම ඊ-තැපැල් ලැයිස්තුව සිට ඔබ ඉවත් කිරීම සඳහා',
    'LBL_NOTIFY_SEND_FROM_ASSIGNING_USER' => 'Send notification from the email address of the assigning user',

    'LBL_SECURITY_TITLE' => 'විද්යුත් ආරක්ෂක සැකසුම්',
    'LBL_SECURITY_DESC' => 'රට තුළට පැමිණෙන සංචාරකයින්ට විද්යුත් හරහා අවසර දී හෝ විද්යුත් තැපැල් පණිවුඩ මොඩියුලය ප්රදර්ශනය නොකළ යුතු බව පහත සඳහන් පරීක්ෂා කරන්න.',
    'LBL_SECURITY_APPLET' => 'යෙදුමිත්ත ටැගය',
    'LBL_SECURITY_BASE' => 'මූලික ටැගය',
    'LBL_SECURITY_EMBED' => 'embed ටැගය',
    'LBL_SECURITY_FORM' => 'ආකෘතිය ටැගය',
    'LBL_SECURITY_FRAME' => 'රාමු ටැගය',
    'LBL_SECURITY_FRAMESET' => 'Frameset ටැගය',
    'LBL_SECURITY_IFRAME' => 'iFrame ටැගය',
    'LBL_SECURITY_IMPORT' => 'ආනයන ටැගය',
    'LBL_SECURITY_LAYER' => 'ස්ථරය ටැගය',
    'LBL_SECURITY_LINK' => 'ලින්ක් ටැගය',
    'LBL_SECURITY_OBJECT' => 'වස්තූන් ටැගය',
    'LBL_SECURITY_OUTLOOK_DEFAULTS' => 'ඉදිරි දැක්මක් සහිතව තෝරන්න (නිවැරදි ප්රදර්ශනය පැත්තේ අයෙකුට අමතකවුණත්) අවම ආරක්ෂක සැකසුම් පැහැර.',
    'LBL_SECURITY_STYLE' => 'ස්ටයිල් ටැගය',
    'LBL_SECURITY_TOGGLE_ALL' => 'සියලුම විකල්ප ටොගල් කරන්න',
    'LBL_SECURITY_XMP' => 'Xmp ටැගය',
    'LBL_YES' => 'ඔව්',
    'LBL_NO' => 'නැහැ',
    'LBL_PREPEND_TEST' => '[ටෙස්ට්]:',
    'LBL_SEND_ATTEMPTS' => 'Send Attempts',
    'LBL_OUTGOING_SECTION_HELP' => 'කාර්ය ප්රවාහ ඇඟවීම් ඇතුළු විද්යුත් තැපැල් දැන්වීම්, යැවීම සඳහා පෙරනිමි පිටතට යන තැපැල් සේවාදායකය මානන්න.',
    'LBL_ALLOW_DEFAULT_SELECTION' => "Users may send as this account's identity:",
    'LBL_ALLOW_DEFAULT_SELECTION_HELP' => 'මෙම විකල්පය තෝරාගත විට, සියළු පරිශීලකයන් හට පද්ධතිය දැනුම්දීම් හා පණිවිඩ යැවීමට භාවිතා එම ධූරයෙන් ඉවත්ව යන <br> තැපැල් ගිණුම භාවිතා ඊ-තැපැල් යැවීමට හැකි වනු ඇත. එම විකල්පය තෝරා ගෙන නොමැති නම්, <br> පරිශීලකයන් තවමත් තමන්ගේ ගිණුම් තොරතුරු ලබා පසු පිටතට යන තැපැල් සේවාදායකය භාවිතා කළ හැකිය.',
    'LBL_FROM_ADDRESS_HELP' => 'මෙය සක්රිය කල ඇති විට, පැවරීම පරිශීලකයන් නම හා ඊ-මේල් ලිපිනය ඊමේල් සිට ක්ෂේත්රයේ ඇතුළත් වනු ඇත. මෙම ලක්ෂණය සේවාදායකය ගිණුමක් වඩා වෙනස් ඊ-තැපැල් ගිණුම සිට යැවීම ඉඩ නැති බව SMTP සේවාදායක සමඟ වැඩ නොකරන විය හැක. ',
    'LBL_HELP' => ' උදව්' /*for 508 compliance fix*/,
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

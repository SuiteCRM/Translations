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
    'LBL_SEND_DATE_TIME' => 'Дата відправки',
    'LBL_SEND_ON' => 'Send On',
    'LBL_IN_QUEUE' => 'In Process',
    'LBL_IN_QUEUE_DATE' => 'Дата внесення в чергу',

    'ERR_INT_ONLY_EMAIL_PER_RUN' => 'Тільки цілі значення дозволені для вказання кількості листів, що відправляються одночасно при пакетній розсилці',

    'LBL_ATTACHMENT_AUDIT' => ' було відправлено. Копія на локальний комп&#039; ютер не була зроблена з метою економії вільного місця на жорсткому диску.',
    'LBL_CONFIGURE_SETTINGS' => 'Параметри електронної пошти',
    'LBL_CUSTOM_LOCATION' => 'User Defined',
    'LBL_DEFAULT_LOCATION' => 'За замовчуванням',

    'LBL_EMAIL_DEFAULT_DELETE_ATTACHMENTS' => 'Видаляти відповідні замітки і вкладення при видаленні E-mail-повідомлень',
    'LBL_EMAIL_WARNING_NOTIFICATIONS' => 'Сповіщення електронною поштою',
    'LBL_EMAIL_ENABLE_CONFIRM_OPT_IN' => 'Налаштування дозволу на маркетингове листування',
    'LBL_EMAIL_ENABLE_SEND_OPT_IN' => 'Автоматично відсилати електронний лист з запитом дозволу',
    'LBL_EMAIL_CONFIRM_OPT_IN_TEMPLATE_ID' => 'Шаблон електронного листа з підтвердженням дозволу',
    'LBL_DRAFTS_POPUP' => 'Enable Drafts Popup',
    'LBL_LEGACY_EMAIL_COMPOSE_BEHAVIOR' => 'Обрати застарілий редактор електронних листів',
    'LBL_EMAIL_OUTBOUND_CONFIGURATION' => 'Налаштування сервера вихідної пошти',
    'LBL_EMAILS_PER_RUN' => 'Number of emails processed/sent per batch:',
    'LBL_CAMPAIGN_MAX_RETRIES' => 'Maximum send retries per recipient on failure:',
    'LBL_CAMPAIGN_THRESHOLD' => 'Error threshold per batch (campaign pauses when reached, 0 to disable):',
    'LBL_CAMPAIGN_MARKETING_RECORDS_PER_RUN' => 'Number of emails marketing records to process per run:',
    'LBL_TRACKERS_ENABLED' => 'Trackers enabled:',
    'LBL_TRACKER_LINKS_ENABLED' => 'Tracker Links Enabled',
    'LBL_ID' => 'Id',
    'LBL_LIST_CAMPAIGN' => 'Campaign',
    'LBL_LIST_FORM_TITLE' => 'Черга',
    'LBL_LIST_FROM_NAME' => 'From Name',
    'LBL_LIST_IN_QUEUE' => 'In Process',
    'LBL_LIST_MESSAGE_NAME' => 'Маркетингове повідомлення',
    'LBL_LIST_RECIPIENT_EMAIL' => 'Електронна пошта одержувача',
    'LBL_LIST_RECIPIENT_NAME' => 'Recipient Name',
    'LBL_LIST_SEND_ATTEMPTS' => 'Спроб відправити',
    'LBL_LIST_SEND_DATE_TIME' => 'Відправити',
    'LBL_LIST_USER_NAME' => 'User Name',
    'LBL_LOCATION_ONLY' => 'Location',
    'LBL_LOCATION_TRACK' => 'Розташування файлів трекера маркетингових кампаній (campaign_trackerv2.php, removeme.php і image.php)',
    'LBL_CAMP_MESSAGE_COPY' => 'Keep copies of campaign messages:',
    'LBL_CAMP_MESSAGE_COPY_DESC' => 'Would you like to store complete copies of <bold>EACH</bold> email message sent during all campaigns?  <bold>We recommend and default to no</bold>. Choosing no will store only the template that is sent and the needed variables to recreate the individual message.',
    'LBL_MAIL_SENDTYPE' => 'Mail Transfer Agent:',
    'LBL_MAIL_SMTPAUTH_REQ' => 'SMTP-сервер вимагає авторизації',
    'LBL_MAIL_SMTPPASS' => 'Password:',
    'LBL_MAIL_SMTPPORT' => 'SMTP Port:',
    'LBL_MAIL_SMTPSERVER' => 'SMTP сервер:',
    'LBL_MAIL_SMTPUSER' => 'SMTP-логін',
    'LBL_CHOOSE_EMAIL_PROVIDER' => 'Виберіть поштову службу',
    'LBL_YAHOOMAIL_SMTPPASS' => 'Yahoo! - пароль',
    'LBL_YAHOOMAIL_SMTPUSER' => 'Yahoo! - обліковий запис пошти',
    'LBL_GMAIL_SMTPPASS' => 'Gmail - пароль',
    'LBL_GMAIL_SMTPUSER' => 'Gmail - обліковий запис пошти',
    'LBL_EXCHANGE_SMTPPASS' => 'Exchange - пароль',
    'LBL_EXCHANGE_SMTPUSER' => 'Exchange - логін:',
    'LBL_EXCHANGE_SMTPPORT' => 'Exchange - порт серверу',
    'LBL_EXCHANGE_SMTPSERVER' => 'Exchange - сервер',
    'LBL_EMAIL_LINK_TYPE' => 'Клієнтська програма електронної пошти',
    'LBL_MARKETING_ID' => 'Marketing Id',
    'LBL_LIST_MARKETING_NAME' => 'Marketing Name',
    'LBL_MODULE_ID' => 'EmailMan',
    'LBL_MODULE_NAME' => 'Налаштування електронної пошти',
    'LBL_MODULE_TITLE' => 'Управління чергою вихідних повідомлень',
    'LBL_NOTIFICATION_ON_DESC' => 'Якщо опція активна, користувачам відправляються повідомлення, коли за ними закріплюються записи.',
    'LBL_NOTIFY_FROMADDRESS' => '"From" Address:',
    'LBL_NOTIFY_FROMNAME' => '"From" Name:',
    'LBL_NOTIFY_ON' => 'Повідомлення про призначення',
    'LBL_NOTIFY_TITLE' => 'Параметри електронної пошти',
    'LBL_OUTBOUND_EMAIL_TITLE' => 'Опції вихідних розсилок',
    'LBL_RELATED_ID' => 'Related Id',
    'LBL_RELATED_TYPE' => 'Related Type',
    'LBL_SEARCH_FORM_TITLE' => 'Швидкий пошук',
    'TRACKING_ENTRIES_LOCATION_DEFAULT_VALUE' => 'Value of Config.php setting site_url',
    'TXT_REMOVE_ME_ALT' => 'Для того, щоб видалити себе з цього списку розсилки, перейдіть на ',
    'TXT_REMOVE_ME_CLICK' => 'натисніть тут',
    'TXT_REMOVE_ME' => 'Для того, щоб видалити себе зі списку розсилки',
    'LBL_NOTIFY_SEND_FROM_ASSIGNING_USER' => 'Надсилати повідомлення з електронної адреси пов\'язаного користувача',

    'LBL_SECURITY_TITLE' => 'Налаштування безпеки електронної пошти',
    'LBL_SECURITY_DESC' => 'Виберіть HTML-теги, заборонені до використання при відправці і відображенні листів у модулі E-mail.',
    'LBL_SECURITY_APPLET' => 'Включення аплету',
    'LBL_SECURITY_BASE' => 'Тег <base>',
    'LBL_SECURITY_EMBED' => 'Включення об&#039;єкта',
    'LBL_SECURITY_FORM' => 'Форми',
    'LBL_SECURITY_FRAME' => 'Фрейм',
    'LBL_SECURITY_FRAMESET' => 'Набір фреймів',
    'LBL_SECURITY_IFRAME' => 'Плаваючий фрейм',
    'LBL_SECURITY_IMPORT' => 'Запити імпорту',
    'LBL_SECURITY_LAYER' => 'Шари',
    'LBL_SECURITY_LINK' => 'Посилання',
    'LBL_SECURITY_OBJECT' => 'Об&#039;єкти',
    'LBL_SECURITY_OUTLOOK_DEFAULTS' => 'Виберіть мінімальні установки безпеки Outlook (помилки з боку коректного відображення).',
    'LBL_SECURITY_STYLE' => 'Користувальницькі стилі',
    'LBL_SECURITY_TOGGLE_ALL' => 'Включити всі опції',
    'LBL_SECURITY_XMP' => 'Xmp-об&#039;єкти',
    'LBL_YES' => 'Так',
    'LBL_NO' => 'No',
    'LBL_PREPEND_TEST' => '[Тест]: ',
    'LBL_SEND_ATTEMPTS' => 'Send Attempts',
    'LBL_OUTGOING_SECTION_HELP' => 'Налаштувати сервер вихідної пошти за замовчуванням для відправлення e-mail-повідомлень, включаючи повідомлення робочого процесу.',
    'LBL_ALLOW_DEFAULT_SELECTION' => "Користувачі можуть відсилати пошту від імені цього облікового запису:",
    'LBL_ALLOW_DEFAULT_SELECTION_HELP' => 'При виборі даної опції всі користувачі зможуть надсилати електронну пошту (включаючи автоматичні повідомлення про призначення записів та системні повідомлення) з використанням вказаного тут стандартного сервера вихідної пошти. В іншому випадку кожному користувачу при налаштуванні облікового запису електронної пошти необхідно вручну ввести налаштування сервера вихідної пошти.',
    'LBL_FROM_ADDRESS_HELP' => 'Коли опція включена, призначувані ім&#039;я користувача (- ів) та електронні адреси будуть включені в поле "Від" електронного листа, що створюється. Ця опція може не працювати з серверами SMTP, які не дозволяють відправку з облікового запису, що відрізняється від облікового запису сервера.',
    'LBL_HELP' => 'Help' /*for 508 compliance fix*/,
    'LBL_OUTBOUND_EMAIL_ACCOUNT_VIEW' => 'Переглянути облікові записи вихідної пошти',
    'LBL_WEB_TO_LEAD_TITLE' => 'Web to Lead Options',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS' => 'Web to Lead allowed redirect hosts',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_HELP' => 'Only the host names listed here (one per row, for example www.example.com) may be redirected to after a Web to Lead form is submitted. When the list is empty, Web to Lead forms are not redirected.',
    'LBL_WEB_TO_LEAD_ADD_HOST' => 'Add host',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOST_INVALID' => 'Enter a host name only, for example www.example.com',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_IGNORED' => 'Campaign Settings saved. Ignored invalid Web to Lead redirect host(s): %s',
    'LBL_SYSTEM_OUTBOUND_EMAIL_ACCOUNT' => 'System Outbound Email Account',
    'LBL_ALLOW_SEND_AS_USER' => 'Користувачі можуть відправляти пошту від власного імені:',
    'LBL_ALLOW_SEND_AS_USER_DESC' => 'Коли увімкнено, <b>всі</b> користувачі можуть відсилати електронну пошту через сервер вихідної пошти, зі своєю основною поштовою адресою у полі "Відправник".<br>Ця можливість не працює з SMTP серверами, які забороняють відправку пошти від іншого домену, ніж ім\'я домену самого сервера.',
    'LBL_EMAIL_IMPORT_CONFIGURATION' => 'Email Import Configuration',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD' => 'Threshold for Number of Emails Imported Per Run (per Mailbox)',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD_DESC' => 'Threshold of emails to import per run. Default is 25. Each run will go through each day in the mailbox within the set timeframe, from oldest to most recent. It will import all emails on each day until the total emails imported on this run exceeds the threshold. Once met, the job will stop and mark the last day imported, starting there on the next run.',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START' => 'Starting Point for New Mailbox Imports',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START_DESC' => 'Period of time from which emails will start being imported. For example, selecting 30 Days will start with emails from 30 days ago and move forward from there.',
    'LBL_EMAIL_IMPORT_FETCH_UNREAD_ONLY' => 'Only fetch unread emails when importing',
);

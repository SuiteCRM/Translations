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
    'LBL_SEND_DATE_TIME' => '送信日',
    'LBL_SEND_ON' => 'Send On',
    'LBL_IN_QUEUE' => 'In Process',
    'LBL_IN_QUEUE_DATE' => 'キューに入った日',

    'ERR_INT_ONLY_EMAIL_PER_RUN' => 'バッチごとの送信メール数の値は整数である必要があります',

    'LBL_ATTACHMENT_AUDIT' => ' は送信されました。ディスク使用を節約するため、ローカルでは複製されていません。',
    'LBL_CONFIGURE_SETTINGS' => '設定',
    'LBL_CUSTOM_LOCATION' => 'ユーザーが設定',
    'LBL_DEFAULT_LOCATION' => 'Default',

    'LBL_EMAIL_DEFAULT_DELETE_ATTACHMENTS' => 'Eメールの削除の際に関連ノートと添付ファイルを削除',
    'LBL_EMAIL_WARNING_NOTIFICATIONS' => 'メール通知',
    'LBL_EMAIL_ENABLE_CONFIRM_OPT_IN' => 'オプトインの設定',
    'LBL_EMAIL_ENABLE_SEND_OPT_IN' => 'オプトイン Eメールの自動送信',
    'LBL_EMAIL_CONFIRM_OPT_IN_TEMPLATE_ID' => 'オプトインの確認用Eメールテンプレート',
    'LBL_DRAFTS_POPUP' => 'Enable Drafts Popup',
    'LBL_LEGACY_EMAIL_COMPOSE_BEHAVIOR' => 'Enable Legacy Email Compose Behaviour',
    'LBL_EMAIL_OUTBOUND_CONFIGURATION' => '送信Eメールの設定',
    'LBL_EMAILS_PER_RUN' => 'Number of emails processed/sent per batch:',
    'LBL_CAMPAIGN_MAX_RETRIES' => 'Maximum send retries per recipient on failure:',
    'LBL_CAMPAIGN_THRESHOLD' => 'Error threshold per batch (campaign pauses when reached, 0 to disable):',
    'LBL_CAMPAIGN_MARKETING_RECORDS_PER_RUN' => 'Number of emails marketing records to process per run:',
    'LBL_TRACKERS_ENABLED' => 'Trackers enabled:',
    'LBL_TRACKER_LINKS_ENABLED' => 'Tracker Links Enabled',
    'LBL_ID' => 'Id',
    'LBL_LIST_CAMPAIGN' => 'Campaign',
    'LBL_LIST_FORM_TITLE' => 'メールキュー一覧',
    'LBL_LIST_FROM_NAME' => 'From Name',
    'LBL_LIST_IN_QUEUE' => 'In Process',
    'LBL_LIST_MESSAGE_NAME' => 'マーケティングメッセージ',
    'LBL_LIST_RECIPIENT_EMAIL' => 'Recipient Email',
    'LBL_LIST_RECIPIENT_NAME' => 'Recipient Name',
    'LBL_LIST_SEND_ATTEMPTS' => '送信回数',
    'LBL_LIST_SEND_DATE_TIME' => '送信日',
    'LBL_LIST_USER_NAME' => 'ユーザー名',
    'LBL_LOCATION_ONLY' => 'Location',
    'LBL_LOCATION_TRACK' => 'キャンペーントラッキングファイルの場所（例: campaign_tracker.php）',
    'LBL_CAMP_MESSAGE_COPY' => 'Keep copies of campaign messages:',
    'LBL_CAMP_MESSAGE_COPY_DESC' => 'すべてのキャンペーンで送った<bold>すべての</bold>Eメールメッセージの完全なコピーを保存しますか？<bold>いいえを推奨します。</bold> いいえを選ぶと送られたテンプレートのみ保存され、個々のメッセージで必要な変数は再生成されます。',
    'LBL_MAIL_SENDTYPE' => 'Mail Transfer Agent:',
    'LBL_MAIL_SMTPAUTH_REQ' => 'SMTP認証を利用',
    'LBL_MAIL_SMTPPASS' => 'Password:',
    'LBL_MAIL_SMTPPORT' => 'SMTP Port:',
    'LBL_MAIL_SMTPSERVER' => 'SMTPサーバー名:',
    'LBL_MAIL_SMTPUSER' => 'SMTPユーザー名:',
    'LBL_CHOOSE_EMAIL_PROVIDER' => '電子メールプロバイダを選択',
    'LBL_YAHOOMAIL_SMTPPASS' => 'Yahoo!メールパスワード',
    'LBL_YAHOOMAIL_SMTPUSER' => 'Yahoo!メールID',
    'LBL_GMAIL_SMTPPASS' => 'Gmailパスワード',
    'LBL_GMAIL_SMTPUSER' => 'Gmail電子メールアドレス',
    'LBL_EXCHANGE_SMTPPASS' => 'Exchangeパスワード',
    'LBL_EXCHANGE_SMTPUSER' => 'Exchangeユーザー名',
    'LBL_EXCHANGE_SMTPPORT' => 'Exchangeサーバーポート',
    'LBL_EXCHANGE_SMTPSERVER' => 'Exchangeサーバー',
    'LBL_EMAIL_LINK_TYPE' => '電子メールクライアント',
    'LBL_MARKETING_ID' => 'Marketing Id',
    'LBL_LIST_MARKETING_NAME' => 'Marketing Name',
    'LBL_MODULE_ID' => 'メールマネージャ',
    'LBL_MODULE_NAME' => 'Email Settings',
    'LBL_MODULE_TITLE' => 'メールキューの管理',
    'LBL_NOTIFICATION_ON_DESC' => 'レコードがアサインされた際に通知を送信',
    'LBL_NOTIFY_FROMADDRESS' => '"From" Address:',
    'LBL_NOTIFY_FROMNAME' => '"From" Name:',
    'LBL_NOTIFY_ON' => '通知を有効',
    'LBL_NOTIFY_TITLE' => '電子メール通知の設定',
    'LBL_OUTBOUND_EMAIL_TITLE' => 'アウトバウンドメールの設定',
    'LBL_RELATED_ID' => 'Related Id',
    'LBL_RELATED_TYPE' => 'Related Type',
    'LBL_SEARCH_FORM_TITLE' => 'メールキュー検索',
    'TRACKING_ENTRIES_LOCATION_DEFAULT_VALUE' => 'Value of Config.php setting site_url',
    'TXT_REMOVE_ME_ALT' => 'この電子メールリストからあなた自身を除外するにはこちら',
    'TXT_REMOVE_ME_CLICK' => 'ここをクリック',
    'TXT_REMOVE_ME' => 'この電子メールリストからあなた自身を除外するには',
    'LBL_NOTIFY_SEND_FROM_ASSIGNING_USER' => '割り当てられたユーザーの電子メールアドレスから通知を送信する',

    'LBL_SECURITY_TITLE' => '電子メールのセキュリティ設定',
    'LBL_SECURITY_DESC' => '以下のタグのうち、メール表示時に無効にするものをチェックしてください。',
    'LBL_SECURITY_APPLET' => 'Appletタグ',
    'LBL_SECURITY_BASE' => 'Baseタグ',
    'LBL_SECURITY_EMBED' => 'Embedタグ',
    'LBL_SECURITY_FORM' => 'Formタグ',
    'LBL_SECURITY_FRAME' => 'Frameタグ',
    'LBL_SECURITY_FRAMESET' => 'Framesetタグ',
    'LBL_SECURITY_IFRAME' => 'iFrameタグ',
    'LBL_SECURITY_IMPORT' => 'Importタグ',
    'LBL_SECURITY_LAYER' => 'Layerタグ',
    'LBL_SECURITY_LINK' => 'Linkタグ',
    'LBL_SECURITY_OBJECT' => 'Objectタグ',
    'LBL_SECURITY_OUTLOOK_DEFAULTS' => 'Outlookで作成されたメールを正しく表示するための、必要最低限のセキュリティ設定を選択します。',
    'LBL_SECURITY_STYLE' => 'Styleタグ',
    'LBL_SECURITY_TOGGLE_ALL' => 'すべてのタグを選択します。',
    'LBL_SECURITY_XMP' => 'Xmpタグ',
    'LBL_YES' => 'はい',
    'LBL_NO' => 'No',
    'LBL_PREPEND_TEST' => '[テスト]: ',
    'LBL_SEND_ATTEMPTS' => 'Send Attempts',
    'LBL_OUTGOING_SECTION_HELP' => 'ワークフローの通知を含む電子メールによる通知を送信するメールサーバーの設定を行います。',
    'LBL_ALLOW_DEFAULT_SELECTION' => "ユーザーはこのアカウントのIDとして送信することができます:",
    'LBL_ALLOW_DEFAULT_SELECTION_HELP' => 'このオプションが選択された場合、すべてのユーザーは同じ送信アカウントから<br>通知や通知を送信することが可能になります。このオプションを選択しない場合でも、<br>ユーザーは自身の送信アカウントを設定することによって当該送信サーバーから電子メールを送信できます。\'',
    'LBL_FROM_ADDRESS_HELP' => '有効の場合、アサイン先ユーザー名と電子メールアドレスがFromフィールドにセットされます。ただし、メールアカウントと異なるアドレスからメールを送信できないSMTPでは利用できません。',
    'LBL_HELP' => 'Help' /*for 508 compliance fix*/,
    'LBL_OUTBOUND_EMAIL_ACCOUNT_VIEW' => '送信メール アカウントを表示',
    'LBL_WEB_TO_LEAD_TITLE' => 'Web to Lead Options',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS' => 'Web to Lead allowed redirect hosts',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_HELP' => 'Only the host names listed here (one per row, for example www.example.com) may be redirected to after a Web to Lead form is submitted. When the list is empty, Web to Lead forms are not redirected.',
    'LBL_WEB_TO_LEAD_ADD_HOST' => 'Add host',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOST_INVALID' => 'Enter a host name only, for example www.example.com',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_IGNORED' => 'Campaign Settings saved. Ignored invalid Web to Lead redirect host(s): %s',
    'LBL_SYSTEM_OUTBOUND_EMAIL_ACCOUNT' => 'System Outbound Email Account',
    'LBL_ALLOW_SEND_AS_USER' => 'ユーザーは自分自身として送信することができます:',
    'LBL_ALLOW_SEND_AS_USER_DESC' => '有効にすると、<b>すべての</b>ユーザーが自分のメインのメールアドレスを&quot;差出人&quot;として使用し、送信メールサーバーを使用してメールを送信できます。<br>この機能は、サーバー アカウントとは異なるメール アカウントからの送信を許可しないSMTPサーバーでは機能しない可能性があります。',
    'LBL_EMAIL_IMPORT_CONFIGURATION' => 'Email Import Configuration',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD' => 'Threshold for Number of Emails Imported Per Run (per Mailbox)',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD_DESC' => 'Threshold of emails to import per run. Default is 25. Each run will go through each day in the mailbox within the set timeframe, from oldest to most recent. It will import all emails on each day until the total emails imported on this run exceeds the threshold. Once met, the job will stop and mark the last day imported, starting there on the next run.',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START' => 'Starting Point for New Mailbox Imports',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START_DESC' => 'Period of time from which emails will start being imported. For example, selecting 30 Days will start with emails from 30 days ago and move forward from there.',
    'LBL_EMAIL_IMPORT_FETCH_UNREAD_ONLY' => 'Only fetch unread emails when importing',
);

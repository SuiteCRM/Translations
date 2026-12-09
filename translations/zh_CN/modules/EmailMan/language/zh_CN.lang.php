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
    'LBL_SEND_DATE_TIME' => '发送日期/时间',
    'LBL_SEND_ON' => '发送时间',
    'LBL_IN_QUEUE' => '处理中',
    'LBL_IN_QUEUE_DATE' => '队列日期',

    'ERR_INT_ONLY_EMAIL_PER_RUN' => '每一批发送过的电子邮件数量只可以是整数',

    'LBL_ATTACHMENT_AUDIT' => '已发送。它未重复占用磁盘空间。',
    'LBL_CONFIGURE_SETTINGS' => '邮件设置',
    'LBL_CUSTOM_LOCATION' => '用户自定义',
    'LBL_DEFAULT_LOCATION' => '默认',

    'LBL_EMAIL_DEFAULT_DELETE_ATTACHMENTS' => '删除邮件同时删除附件',
    'LBL_EMAIL_WARNING_NOTIFICATIONS' => 'Email警告通知',
    'LBL_EMAIL_ENABLE_CONFIRM_OPT_IN' => '确认参加的设置',
    'LBL_EMAIL_ENABLE_SEND_OPT_IN' => '自动发送确认参加邮件',
    'LBL_EMAIL_CONFIRM_OPT_IN_TEMPLATE_ID' => '在邮件模版里确认参加',
    'LBL_DRAFTS_POPUP' => '启用草稿弹窗',
    'LBL_LEGACY_EMAIL_COMPOSE_BEHAVIOR' => '启用旧电子邮件创建行为',
    'LBL_EMAIL_OUTBOUND_CONFIGURATION' => '系统邮件发送设置',
    'LBL_EMAILS_PER_RUN' => '每批次处理/发送的邮件数：',
    'LBL_CAMPAIGN_MAX_RETRIES' => '发送失败时每个收件人的最大重试次数：',
    'LBL_CAMPAIGN_THRESHOLD' => '每批次错误阈值（达到时营销活动暂停，0 为禁用）：',
    'LBL_CAMPAIGN_MARKETING_RECORDS_PER_RUN' => '每次运行处理的邮件营销记录数：',
    'LBL_TRACKERS_ENABLED' => '启用追踪器：',
    'LBL_TRACKER_LINKS_ENABLED' => '已启用追踪链接',
    'LBL_ID' => '编号',
    'LBL_LIST_CAMPAIGN' => '营销活动',
    'LBL_LIST_FORM_TITLE' => '队列列表',
    'LBL_LIST_FROM_NAME' => '发件人名称',
    'LBL_LIST_IN_QUEUE' => '处理中',
    'LBL_LIST_MESSAGE_NAME' => '营销信息',
    'LBL_LIST_RECIPIENT_EMAIL' => '收件人 Email',
    'LBL_LIST_RECIPIENT_NAME' => '收件人',
    'LBL_LIST_SEND_ATTEMPTS' => '发送尝试',
    'LBL_LIST_SEND_DATE_TIME' => '发送日期/时间',
    'LBL_LIST_USER_NAME' => '用户名',
    'LBL_LOCATION_ONLY' => '地点',
    'LBL_LOCATION_TRACK' => '营销活动追踪文件的位置（类似 campaign_tracker.php）',
    'LBL_CAMP_MESSAGE_COPY' => '保留营销活动邮件副本：',
    'LBL_CAMP_MESSAGE_COPY_DESC' => '是否要保存所有营销活动中发送的<bold>每一封</bold>邮件的完整副本？<bold>我们建议并默认选择“否”</bold>。选择“否”将仅保存所发送的模板以及重建单封邮件所需的变量。',
    'LBL_MAIL_SENDTYPE' => '邮件传输代理：',
    'LBL_MAIL_SMTPAUTH_REQ' => '需要身份验证',
    'LBL_MAIL_SMTPPASS' => '密码：',
    'LBL_MAIL_SMTPPORT' => 'SMTP 端口：',
    'LBL_MAIL_SMTPSERVER' => '服务器地址',
    'LBL_MAIL_SMTPUSER' => '用户名',
    'LBL_CHOOSE_EMAIL_PROVIDER' => '邮件提供商',
    'LBL_YAHOOMAIL_SMTPPASS' => '密码',
    'LBL_YAHOOMAIL_SMTPUSER' => '用户名',
    'LBL_GMAIL_SMTPPASS' => '密码',
    'LBL_GMAIL_SMTPUSER' => '用户名',
    'LBL_EXCHANGE_SMTPPASS' => '密码',
    'LBL_EXCHANGE_SMTPUSER' => '用户名',
    'LBL_EXCHANGE_SMTPPORT' => '端口',
    'LBL_EXCHANGE_SMTPSERVER' => '服务器地址',
    'LBL_EMAIL_LINK_TYPE' => '邮件客户端',
    'LBL_MARKETING_ID' => '营销活动',
    'LBL_LIST_MARKETING_NAME' => '营销活动',
    'LBL_MODULE_ID' => 'EmailMan',
    'LBL_MODULE_NAME' => 'Email 设置',
    'LBL_MODULE_TITLE' => '邮件发送队列管理',
    'LBL_NOTIFICATION_ON_DESC' => '当启用时，会邮件通知负责人。',
    'LBL_NOTIFY_FROMADDRESS' => '“发件人”地址：',
    'LBL_NOTIFY_FROMNAME' => '“发件人”名称：',
    'LBL_NOTIFY_ON' => '启用通知提醒',
    'LBL_NOTIFY_TITLE' => '邮件通知提醒选项',
    'LBL_OUTBOUND_EMAIL_TITLE' => '邮件发送选项',
    'LBL_RELATED_ID' => '关联ID',
    'LBL_RELATED_TYPE' => '关联类型',
    'LBL_SEARCH_FORM_TITLE' => '搜索',
    'TRACKING_ENTRIES_LOCATION_DEFAULT_VALUE' => 'Config.php 中 site_url 设置的值',
    'TXT_REMOVE_ME_ALT' => '要将自己从邮件列表中移除，请到',
    'TXT_REMOVE_ME_CLICK' => '点击此处',
    'TXT_REMOVE_ME' => '要将自己从邮件列表中移除',
    'LBL_NOTIFY_SEND_FROM_ASSIGNING_USER' => '从负责人用户的邮箱地址发送通知',

    'LBL_SECURITY_TITLE' => '邮件安全设置',
    'LBL_SECURITY_DESC' => '选择不允许在在收件箱或在邮件模块中显示的 HTML 标签。',
    'LBL_SECURITY_APPLET' => 'applet 标签',
    'LBL_SECURITY_BASE' => 'base 标签',
    'LBL_SECURITY_EMBED' => 'embed 标签',
    'LBL_SECURITY_FORM' => 'form 标签',
    'LBL_SECURITY_FRAME' => 'frame 标签',
    'LBL_SECURITY_FRAMESET' => 'frameset 标签',
    'LBL_SECURITY_IFRAME' => 'iframe 标签',
    'LBL_SECURITY_IMPORT' => 'import 标签',
    'LBL_SECURITY_LAYER' => 'layer 标签',
    'LBL_SECURITY_LINK' => 'link 标签',
    'LBL_SECURITY_OBJECT' => 'object 标签',
    'LBL_SECURITY_OUTLOOK_DEFAULTS' => '选择 Outlook 默认最低安全设置。',
    'LBL_SECURITY_STYLE' => 'style 标签',
    'LBL_SECURITY_TOGGLE_ALL' => '选中所有标签选项',
    'LBL_SECURITY_XMP' => 'xmp 标签',
    'LBL_YES' => '是',
    'LBL_NO' => '无',
    'LBL_PREPEND_TEST' => '[测试]: ',
    'LBL_SEND_ATTEMPTS' => '发送尝试次数',
    'LBL_OUTGOING_SECTION_HELP' => '设置系统默认的邮件发送账户，用来发送通知、工作流提醒等。',
    'LBL_ALLOW_DEFAULT_SELECTION' => "能以这个账户的身份发送的用户:",
    'LBL_ALLOW_DEFAULT_SELECTION_HELP' => '此邮件账户是用于发送通知、工作流提醒等。<br />勾选此项，允许所有用户通过此邮件账户对外发送电子邮件。<br />不勾选此项，用户需要配置自己的邮件账户来发送这些信息。',
    'LBL_FROM_ADDRESS_HELP' => '当选中时，指定的用户姓名和电子邮件地址将出现在电子邮件的发件人选项中。该需要SMTP服务器支持。',
    'LBL_HELP' => '帮助' /*for 508 compliance fix*/,
    'LBL_OUTBOUND_EMAIL_ACCOUNT_VIEW' => '查看发件邮箱账户',
    'LBL_WEB_TO_LEAD_TITLE' => 'Web to Lead 选项',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS' => 'Web to Lead 允许的重定向主机',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_HELP' => '提交 Web to Lead 表单后，只能重定向到此处列出的主机名（每行一个，例如 www.example.com）。列表为空时，Web to Lead 表单不会被重定向。',
    'LBL_WEB_TO_LEAD_ADD_HOST' => '添加主机',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOST_INVALID' => '请仅输入主机名，例如 www.example.com',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_IGNORED' => '营销活动设置已保存。已忽略无效的 Web to Lead 重定向主机：%s',
    'LBL_SYSTEM_OUTBOUND_EMAIL_ACCOUNT' => '系统发件邮箱账户',
    'LBL_ALLOW_SEND_AS_USER' => '能以他们自己的身份发送的用户：',
    'LBL_ALLOW_SEND_AS_USER_DESC' => '启用后, <b>所有用户可以使用发送邮件服务器发送电子邮件, 使用自己的主电子邮件地址作为“发件人”地址。<br>此功能可能不适用于不允许从服务器帐户以外的电子邮件帐户发送邮件的 smtp 服务器。',
    'LBL_EMAIL_IMPORT_CONFIGURATION' => '邮件导入配置',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD' => '每次运行导入邮件数量的阈值（每个邮箱）',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD_DESC' => '每次运行导入邮件的阈值。默认值为 25。每次运行将在设定的时间范围内按从最早到最近的顺序逐日处理邮箱，导入每天的所有邮件，直到本次运行导入的邮件总数超过阈值。达到阈值后，任务将停止并标记最后导入的日期，下次运行从该日期开始。',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START' => '新邮箱导入的起始点',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START_DESC' => '开始导入邮件的时间段。例如，选择 30 天将从 30 天前的邮件开始，并向后依次导入。',
    'LBL_EMAIL_IMPORT_FETCH_UNREAD_ONLY' => '导入时仅获取未读邮件',
);

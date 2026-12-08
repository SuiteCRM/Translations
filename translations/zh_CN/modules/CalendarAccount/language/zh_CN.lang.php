<?php
/**
 * SuiteCRM is a customer relationship management program developed by SuiteCRM Ltd.
 * Copyright (C) 2025 SuiteCRM Ltd.
 *
 * This program is free software; you can redistribute it and/or modify it under
 * the terms of the GNU Affero General Public License version 3 as published by the
 * Free Software Foundation with the addition of the following permission added
 * to Section 15 as permitted in Section 7(a): FOR ANY PART OF THE COVERED WORK
 * IN WHICH THE COPYRIGHT IS OWNED BY SUITECRM, SUITECRM DISCLAIMS THE
 * WARRANTY OF NON INFRINGEMENT OF THIRD PARTY RIGHTS.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT
 * ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS
 * FOR A PARTICULAR PURPOSE. See the GNU Affero General Public License for more
 * details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 *
 * In accordance with Section 7(b) of the GNU Affero General Public License
 * version 3, these Appropriate Legal Notices must retain the display of the
 * "Supercharged by SuiteCRM" logo. If the display of the logos is not reasonably
 * feasible for technical reasons, the Appropriate Legal Notices must display
 * the words "Supercharged by SuiteCRM".
 */

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$mod_strings = [
    // System fields
    'LBL_ASSIGNED_TO_ID' => '负责人ID',
    'LBL_ASSIGNED_TO_NAME' => '分配给',
    'LBL_DATE_ENTERED' => '创建日期',
    'LBL_DATE_MODIFIED' => '修改日期',
    'LBL_MODIFIED' => '修改人',
    'LBL_MODIFIED_NAME' => '修改人姓名',
    'LBL_CREATED' => '创建人',
    'LBL_CREATED_USER' => '创建人',
    'LBL_MODIFIED_USER' => '修改人',
    'LBL_DESCRIPTION' => '说明',
    'LBL_DELETED' => '已删除',

    // Security groups
    'LBL_SECURITYGROUPS' => '用户组列表',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => '用户组',

    // List view labels
    'LBL_LIST_NAME' => '追踪器',
    'LBL_LIST_DELETE' => '删除',
    'LBL_EDIT_BUTTON' => '编辑',
    'LBL_REMOVE' => '删除',
    'LBL_ASCENDING' => '升序',
    'LBL_DESCENDING' => '降序',

    // Email opt-in labels
    'LBL_OPT_IN' => '选择参加',
    'LBL_OPT_IN_PENDING_EMAIL_NOT_SENT' => '等待确认加入中，确认加入不发送',
    'LBL_OPT_IN_PENDING_EMAIL_SENT' => '等待确认加入中，加入确认已发送',
    'LBL_OPT_IN_CONFIRMED' => '已加入',

    // Subpanel titles
    'LBL_HISTORY_SUBPANEL_TITLE' => '历史记录',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => '活动',
    'LBL_CALENDARACCOUNT_SUBPANEL_TITLE' => '日历账户',
    'LBL_MEETINGS_SUBPANEL_TITLE' => '已同步会议',

    // Import links
    'LNK_IMPORT_CALENDARACCOUNT' => '导入日历账户',

    // Additional menu links
    'LNK_LIST_CREATE_NEW_GROUP' => '创建群组',
    'LNK_LIST_CREATE_NEW_PERSONAL' => '创建个人日历账户',
    'LNK_LIST_INBOUND_EMAILS' => '入站邮件',
    'LNK_LIST_OUTBOUND_EMAILS' => '出站邮件',
    'LNK_LIST_EXTERNAL_OAUTH_PROVIDERS' => '外部 OAuth 提供程序',
    'LNK_LIST_EXTERNAL_OAUTH_CONNECTIONS' => '外部 OAuth 连接',

    // Basic module labels
    'LBL_MODULE_NAME' => '日历账户',
    'LBL_MODULE_TITLE' => '日历账户',
    'LBL_LIST_FORM_TITLE' => '日历账户列表',
    'LBL_SEARCH_FORM_TITLE' => '搜索日历账户',
    'LBL_NEW_FORM_TITLE' => '新建日历账户',
    'LBL_HOMEPAGE_TITLE' => '我的日历账户',

    // Navigation links
    'LNK_NEW_RECORD' => '创建日历账户',
    'LNK_LIST' => '查看日历账户',

    // Standard fields
    'LBL_NAME' => '名称',
    'LBL_ID' => 'ID',
    'LBL_TYPE' => '类型',
    'LBL_SOURCE' => '日历来源',

    // OAuth2 Fields
    'LBL_OAUTH_CONNECTION' => 'OAuth 连接',
    'LBL_CONNECT_OAUTH' => '连接 OAuth',

    // Basic Auth Fields
    'LBL_USERNAME' => '用户名',
    'LBL_PASSWORD' => '更改密码',
    'LBL_SERVER_URL' => '服务器 URL',
    'LBL_TEST_CONNECTION' => '测试连接',

    // API Key Fields
    'LBL_API_KEY' => 'API 密钥',
    'LBL_API_ENDPOINT' => 'API 端点',
    'LBL_VALIDATE_API' => '验证 API',

    // Calendar User Fields
    'LBL_CALENDAR_USER_ID' => '日历用户 ID',
    'LBL_CALENDAR_USER_NAME' => '日历用户',
    'LBL_CALENDAR_USER' => '日历用户',

    // Auth Actions
    'LBL_AUTH_ACTIONS' => '认证操作',

    // Panel Labels
    'LBL_SYNC_STATUS' => '同步状态',

    // Connection Status Fields
    'LBL_LAST_CONNECTION_STATUS' => '测试成功',
    'LBL_LAST_CONNECTION_TEST' => '上次连接测试',
    'LBL_LAST_SYNC_ATTEMPT_DATE' => '上次同步尝试',
    'LBL_LAST_SYNC_ATTEMPT_STATUS' => '同步状态',
    'LBL_LAST_SYNC_ATTEMPT_MESSAGE' => '同步消息',
    'LBL_LAST_SYNC_DATE' => '上次同步日期',
    'LBL_EXTERNAL_CALENDAR_ID' => '外部日历 ID',
    'LBL_DUPLICATE_EXTERNAL_CALENDAR' => '此外部日历已连接到账户',

    // Sync Actions
    'LBL_SYNC_NOW' => '立即同步',
    'LBL_SYNC_NOW_TITLE' => '立即同步此日历账户',
    'LBL_SYNC_NOW_CONFIRM' => '确定要立即同步此日历账户吗？',
    'LBL_NO_ACCOUNT_ID' => '未提供日历账户 ID',
    'LBL_SYNCING' => '正在同步...',
    'LBL_NETWORK_ERROR' => '同步日历账户时发生网络错误，请重试。',
    'LBL_UNKNOWN' => '未知',
    'LBL_NOW' => '现在',
    'LBL_SYNC_SUCCESS' => '日历同步已成功完成',
    'LBL_SYNC_FAILED' => '同步失败',
    'LBL_SYNC_FAILED_DEFAULT' => '日历同步失败。请查看日志了解详情。',
    'LBL_SYNC_RESPONSE_ERROR' => '处理同步响应时出错。请查看日志了解详情。',
    'LBL_SYNC_IN_PROGRESS' => '同步已在进行中，请稍候...',
    'LBL_SYNC_IN_PROGRESS_MESSAGE' => '正在同步日历事件，可能需要一些时间...',
    'LBL_PLEASE_WAIT' => '请稍候',
    // Permission and validation messages
    'LBL_NO_ACCESS' => '您没有执行此操作的权限。',
    'LBL_ALREADY_HAS_PERSONAL_ACCOUNT' => '此用户已有个人日历账户。',
    'LBL_ADMIN_ONLY_GROUP_ACCOUNT' => '只有管理员可以创建群组日历账户。',
    'LBL_CALENDAR_USER_OWNERSHIP_REQUIRED' => 'Only administrators can create or edit calendar accounts for other users.',

    // Authentication validation messages
    'LBL_OAUTH_CONNECTION_REQUIRED' => '请先选择 OAuth 连接。',
    'LBL_BASIC_AUTH_FIELDS_REQUIRED' => '请填写所有基本认证字段（用户名、密码、服务器 URL）。',
    'LBL_API_KEY_REQUIRED' => '请输入 API 密钥。',
    'LBL_USING_SAVED_API_KEY' => '正在使用之前保存的 API 密钥。',
    'LBL_UNKNOWN_AUTH_METHOD' => '未知的认证方法',
    'LBL_SELECT_CALENDAR_SOURCE_FIRST' => '请先选择日历来源。',

    // Connection test messages
    'LBL_CALENDAR' => '日程安排',
    'LBL_SUCCESSFUL' => '成功',
    'LBL_FAILED' => '失败',
    'LBL_CONNECTION_TEST' => '连接测试',
    'LBL_YES' => '是',
    'LBL_NO' => '无',
    'LBL_FOUND_CALENDARS' => '找到 {count} 个日历。',
    'LBL_CONNECTION_TEST_RESPONSE_ERROR' => '处理连接测试响应时出错。请查看日志了解详情。',
    'LBL_CONNECTION_TEST_HTTP_ERROR' => '连接测试失败，HTTP 状态',
    'LBL_CONNECTION_NETWORK_ERROR' => '测试日历连接时发生网络错误，请重试。',
    'LBL_CONNECTION_TEST_SUCCESS_MESSAGE' => '连接测试已成功完成。<br>您的凭据有效，日历可以访问。',
    'LBL_DUPLICATE_CALENDAR_ERROR' => '此日历已连接到账户',

    // Authentication method error messages
    'LBL_AUTH_METHOD_ERROR' => '确定认证方法时出错',
    'LBL_AUTH_METHOD_PARSE_ERROR' => '解析认证方法响应时出错',
    'LBL_AUTH_METHOD_GET_ERROR' => '获取来源的认证方法时出错',

    // Dialog labels
    'LBL_NOTIFICATION' => '通知',
    'LBL_CONFIRM' => '确认',
    'LBL_ARE_YOU_SURE' => '确定吗？',

    // Sync status enum translations
    'LBL_SYNC_STATUS_IN_PROGRESS' => '处理中',
    'LBL_SYNC_STATUS_SUCCESS' => '成功',
    'LBL_SYNC_STATUS_WARNING' => '警告',
    'LBL_SYNC_STATUS_ERROR' => '错误',

    // Sync message enum translations
    'LBL_SYNC_MSG_SYNC_COMPLETE' => '所有会议已同步。',
    'LBL_SYNC_MSG_UP_TO_DATE' => '没有需要同步的新会议。',
    'LBL_SYNC_MSG_MEETINGS_FAILED' => '部分会议同步失败。请检查日志。',
    'LBL_SYNC_MSG_SYNC_PARTIAL' => '部分会议已同步。由于限制，其余待处理。',
    'LBL_SYNC_MSG_SYNC_ERROR' => '同步错误，请查看日志。',
    'LBL_SYNC_MSG_TOKEN_EXPIRED' => '认证令牌已过期。',
    'LBL_SYNC_MSG_CONNECTION_ERROR' => '连接错误。',
    'LBL_SYNC_MSG_CALENDAR_NOT_FOUND' => '未找到日历。',

    // Relationship labels
    'LBL_MEETINGS' => '会议',
];
<?php
/**
 * SuiteCRM is a customer relationship management program developed by SuiteCRM Ltd.
 * Copyright (C) 2026 SuiteCRM Ltd.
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

/**
 * Shared language labels for all async task modules.
 * Module-specific labels (module name strings, action confirmation/success messages)
 * are defined in each module's own language file, where they override these defaults.
 *
 * This file is automatically merged into inheriting modules by LanguageManager
 * when VardefManager::createVardef() lists 'asynctask' in the templates array.
 */
$mod_strings = [

    // Standard record field labels
    'LBL_ASSIGNED_TO_ID' => '负责人ID',
    'LBL_ASSIGNED_TO_NAME' => '分配给',
    'LBL_ID' => 'ID',
    'LBL_DATE_ENTERED' => '创建日期',
    'LBL_DATE_MODIFIED' => '修改日期',
    'LBL_MODIFIED' => '修改人',
    'LBL_MODIFIED_NAME' => '修改人姓名',
    'LBL_CREATED' => '创建人',
    'LBL_DESCRIPTION' => '说明',
    'LBL_DELETED' => '已删除',
    'LBL_NAME' => '名称',
    'LBL_CREATED_USER' => '创建人',
    'LBL_MODIFIED_USER' => '修改人',
    'LBL_LIST_NAME' => '追踪器',
    'LBL_EDIT_BUTTON' => '编辑',
    'LBL_REMOVE' => '删除',
    'LBL_LIST_DELETE' => '删除',
    'LBL_HISTORY_SUBPANEL_TITLE' => '历史记录',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => '活动',

    // Async task field labels
    'LBL_DATA' => '数据',
    'LBL_TYPE' => '类型',
    'LBL_ESTIMATED_RUN_TIME' => '预计运行时间',
    'LBL_STATUS' => '状态',
    'LBL_SERVICE_KEY' => '服务密钥',
    'LBL_LAST_RUN_DATETIME' => '上次运行',
    'LBL_ATTACHMENTS' => '备忘录',
    'LBL_PHASE' => '阶段',
    'LBL_OWNER' => '负责人',

    // Progress field labels
    'LBL_PROGRESS' => '进度',
    'LBL_PROGRESS_PERCENT' => '百分比',
    'LBL_PROGRESS_COMPLETED' => '已完成',
    'LBL_PROGRESS_FAILED' => '失败',
    'LBL_PROGRESS_PERCENT_TPL' => '{{fields.progress.attributes.percent|default:-}}% ({{fields.progress.attributes.completed|default:-}} successful, {{fields.progress.attributes.failed|default:-}} failed / {{fields.progress.attributes.total|default:-}} total)',
    'LBL_PROGRESS_NOT_STARTED' => '未开始',
    'LBL_PROGRESS_QUEUING_TPL' => '排队中：{{fields.progress.attributes.total|default:0}} 个项目已入队',

    // Action labels — button text (shared across modules)
    'LBL_RETRY' => '重试',
    'LBL_RERUN' => '重新运行',
    'LBL_DISMISS' => '关闭',
    'LBL_DELETE' => '删除',
    'LBL_DELETE_COMPLETED_CONFIRMATION' => '确定要删除此已完成的任务吗？',
    'LBL_DELETE_COMPLETED_WITH_FAILURES_CONFIRMATION' => '此任务已完成但有失败项。删除它将移除所有任务数据，包括失败项详情。确定要继续吗？',
    'LBL_DELETE_FAILED_CONFIRMATION' => '此任务已失败。删除它将移除所有任务数据，包括错误详情。确定要继续吗？',

    // Retry action messages (shared — generic phrasing)
    'LBL_RETRY_CONFIRMATION' => '确定要重试吗？这将把所有失败项重新排队处理。',
    'LBL_RETRY_SUCCESS' => '失败项已重新排队处理。',

    // Retry-failed action messages (shared)
    'LBL_RETRY_FAILED' => '重试失败',
    'LBL_RETRY_FAILED_CONFIRMATION' => '确定要重试吗？这将把所有失败项重新排队处理。',
    'LBL_RETRY_FAILED_SUCCESS' => '失败项已重新排队处理。',

    // Capability flag field labels
    'LBL_ALLOW_FAILURE_RETRY_ACTION' => '允许失败重试操作',
    'LBL_ALLOW_FAILURE_RERUN_ACTION' => '允许失败重新运行操作',

    // Subpanel
    'LBL_FAILED_ITEMS' => '失败项',
    'LBL_COMPLETED_ITEMS' => '已完成项',
];

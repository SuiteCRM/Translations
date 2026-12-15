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
 * along with this program.  If not, see http://www.gnu.org/licenses.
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
 * Module-specific labels for ManualMigrationTasks.
 * Shared async task labels are inherited from the asynctask template language file.
 */
$mod_strings = [

    // Module naming
    'LBL_LIST_FORM_TITLE' => '迁移列表',
    'LBL_MODULE_NAME' => '迁移',
    'LBL_MODULE_TITLE' => '迁移',
    'LBL_HOMEPAGE_TITLE' => '我的迁移',
    'LNK_NEW_RECORD' => '创建迁移',
    'LNK_LIST' => '查看迁移',
    'LBL_SEARCH_FORM_TITLE' => '搜索迁移',
    'LBL_NEW_FORM_TITLE' => '新建迁移',

    // Module-specific trigger action
    'LBL_RUN_MIGRATION' => '运行迁移',
    'LBL_RUN_MIGRATION_CONFIRMATION' => '确定要运行此迁移吗？',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => '确定要从头重新运行此迁移吗？所有现有项目将被移除，迁移将重新开始。',
    'LBL_RERUN_SUCCESS' => '迁移已重新排队，将从头开始重新运行。',
    'LBL_DISMISS_CONFIRMATION' => '确定要忽略此迁移任务吗？这将移除该任务及其所有关联数据。',
    'LBL_DISMISS_SUCCESS' => '迁移任务已成功忽略。',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => '此迁移通过消息队列工作进程在后台运行。它分批处理项目，不会阻塞界面。',
    'LBL_TYPE_IMMEDIATE_HELP' => '此迁移在触发时立即运行。它在单个请求中处理所有项目，数据集较大时可能耗时较长。',


    // Messenger setup widget
    'LBL_MESSENGER_SETUP' => '后台任务配置',
    'LBL_MESSENGER_SETUP_DESC1' => '迁移任务在后台处理。',
    'LBL_MESSENGER_SETUP_DESC2' => '为确保这些任务成功完成，请确保 Symfony Messenger 工作进程正在运行。',
    'LBL_MESSENGER_SETUP_DESC3' => '如果没有活动的工作进程，任务将保持"待处理"状态。',
    'LBL_MESSENGER_SETUP_DOC_LINK' => '查看设置指南（Supervisor、systemd、Cron）',
];

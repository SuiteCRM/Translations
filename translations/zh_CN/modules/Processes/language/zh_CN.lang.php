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
 * Module-specific labels for Processes.
 * Shared async task labels are inherited from the asynctask template language file.
 */
$mod_strings = [

    // Module naming
    'LBL_LIST_FORM_TITLE' => '流程列表',
    'LBL_MODULE_NAME' => '流程',
    'LBL_MODULE_TITLE' => '流程',
    'LBL_HOMEPAGE_TITLE' => '我的流程',
    'LNK_NEW_RECORD' => '创建流程',
    'LNK_LIST' => '查看流程',
    'LBL_SEARCH_FORM_TITLE' => '搜索流程',
    'LBL_NEW_FORM_TITLE' => '新建流程',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => '确定要从头重新运行此流程吗？所有现有项目将被移除，流程将重新启动。',
    'LBL_RERUN_SUCCESS' => '流程已重新排队，并将从头开始运行。',
    'LBL_DISMISS_CONFIRMATION' => '确定要忽略此流程吗？这将移除该流程及其所有关联数据。',
    'LBL_DISMISS_SUCCESS' => '流程已成功忽略。',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => '此流程通过消息队列工作进程在后台运行。它分批处理项目，不会阻塞用户界面。',
    'LBL_TYPE_IMMEDIATE_HELP' => '此流程在触发时立即运行。它在单个请求中处理所有项目，对于大型数据集可能耗时较长。',
];

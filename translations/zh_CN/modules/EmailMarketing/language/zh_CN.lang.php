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
    'LBL_REPLY_ADDR' => '设置回复地址',
    'LBL_REPLY_NAME' => '设置回复名称',

    'LBL_MODULE_NAME' => '邮件营销',
    'LBL_MODULE_TITLE' => '邮件营销',
    'LBL_LIST_FORM_TITLE' => '邮件营销活动',
    'LBL_NAME' => '名称',
    'LBL_LIST_NAME' => '追踪器',
    'LBL_LIST_FROM_ADDR' => '发件人地址',
    'LBL_LIST_DATE_START' => '开始日期',
    'LBL_LIST_TEMPLATE_NAME' => '模板名称',
    'LBL_LIST_STATUS' => '状态',
    'LBL_STATUS' => '状态',
    'LBL_QUEUEING_STATUS' => '队列状态',
    'LBL_STATUS_TEXT' => '状态',
    'LBL_TEMPLATE_NAME' => '模板名称',
    'LBL_DATE_ENTERED' => '创建日期',
    'LBL_DATE_MODIFIED' => '修改日期',
    'LBL_MODIFIED' => '修改人',
    'LBL_CREATED' => '创建人',
    'LBL_MESSAGE_FOR' => '发送此消息给：',

    'LBL_FROM_NAME' => '发件人名称',
    'LBL_FROM_ADDR' => '发件人地址',
    'LBL_DATE_START' => '开始日期',
    'LBL_SEND_DATE' => '发送日期',
    'LBL_SCHEDULED_START_DATE' => '计划运行日期',
    'LBL_CHECK_DUPLICATE' => '重复处理',
    'LBL_TIME_START' => '开始时间',
    'LBL_START_DATE_TIME' => '开始日期/时间',
    'LBL_TEMPLATE' => '邮件模板',
    'LBL_TEMPLATE_SELECTED' => '模板',

    'LBL_MODIFIED_BY' => '修改人： ',
    'LBL_CREATED_BY' => '创建人： ',

    'LNK_NEW_CAMPAIGN' => '创建营销活动',
    'LNK_CAMPAIGN_LIST' => '营销活动',
    'LBL_RELATED_CAMPAIGN' => '相关营销活动',
    'LNK_NEW_PROSPECT_LIST' => '创建目标列表',
    'LNK_PROSPECT_LIST_LIST' => '目标群体列表',
    'LNK_NEW_PROSPECT' => '创建目标对象',
    'LNK_PROSPECT_LIST' => '查看目标对象',
    'LBL_DEFAULT_SUBPANEL_TITLE' => '邮件营销',
    'LBL_CREATE_EMAIL_TEMPLATE' => '创建',
    'LBL_EDIT_EMAIL_TEMPLATE' => '编辑',
    'LBL_FROM_MAILBOX' => '从邮箱',
    'LBL_FROM_MAILBOX_NAME' => '使用邮箱',
    'LBL_OUTBOUND_EMAIL_ACCOUNT_NAME' => '邮件发送账户',
    'LBL_FROM' => '发件人地址',
    'LBL_PROSPECT_LIST_SUBPANEL_TITLE' => '目标群体列表',
    'LBL_ALL_PROSPECT_LISTS' => '选择营销活动中的所有目标群体。',
    'LBL_RELATED_PROSPECT_LISTS' => '所有与此关联的目标群体。',
    'LBL_PROSPECT_LIST_NAME' => '目标群体名称',
    'LBL_TARGET_LISTS' => '目标列表',

    'LBL_LIST_PROSPECT_LIST_NAME' => '目标群体',
    'LBL_MODULE_SEND_TEST' => '营销活动：发送测试',
    'LBL_MODULE_SEND_EMAILS' => '营销活动：发送邮件',
    'LBL_SCHEDULE_MESSAGE_TEST' => '请选择您想要测试的营销活动信息：',
    'LBL_SCHEDULE_MESSAGE_EMAILS' => '请选择您想要发送的营销活动信息：',
    'LBL_SCHEDULE_BUTTON_TITLE' => '发送',
    'LBL_SEND_BUTTON_LABEL' => '发送',
    'LBL_SCHEDULE_BUTTON_LABEL' => '任务计划',
    'LBL_ERROR_ON_MARKETING' => '缺少必填字段',

    'LBL_CAMPAIGN_ID' => '营销活动ID',
    'LBL_OUTBOUND_EMAIL_ACOUNT_ID' => '邮件发送账户ID',
    'LBL_EMAIL_TEMPLATE' => '模板名称',
    'LBL_PROSPECT_LISTS' => '目标群体',
    'LBL_OVERVIEW' => '基本',
    'LBL_EMAIL_CONFIG' => 'Email 设置',
    'LBL_CONFIGS' => '配置',
    'LBL_EMAIL' => '邮箱',
    'LBL_BODY' => '说明',
    'LBL_MARKETING_TYPE' => '营销类型',
    'LBL_SURVEY' => '调查问卷',
    'LBL_SCHEDULE' => '任务计划',
    'LBL_RESUME' => '恢复',
    'LBL_PAUSE_REASON' => '暂停原因',
    'LBL_DELETE_TEST_ENTRIES' => '删除测试条目',
    'LBL_UNSCHEDULE' => '取消计划',
    'LBL_ABORT' => '中止',
    'LBL_USERS' => '多个用户',
    'LBL_SEND_TEST_EMAIL' => '发送测试邮件',
    'LBL_SELECT_RECORDS_WITH_EMAILS' => '请选择带有邮箱的记录',
    'LBL_MESSAGE_QUEUE_TITLE' => '消息队列',
    'LBL_SCHEDULED_START_DATE_HELP' => '发送将分批处理。这可能需要几分钟/几小时。',
    'LBL_TARGET_LISTS_HELP' => '营销收件人。位于营销活动屏蔽列表中的收件人将被阻止。',
    'LBL_STATUS_DRAFT_NOT_SEND_HELP' => '营销流程仅在计划后才会开始。',
    'LBL_TYPE_MARKETING_HELP' => '收件人需进行拒绝接收验证。',
    'LBL_TYPE_LEGACY_HELP' => '这是旧版邮件营销记录，仅用于保存历史数据。',
    'LBL_TYPE_TRANSACTIONAL_HELP' => '收件人无需进行拒绝接收验证。',

    'LBL_SCHEDULER_WIDGET' => '邮件营销诊断',
    'LBL_OOTB_SEND_EMAIL_TO_QUEUE' => '将营销活动邮件加入队列',
    'LBL_OOTB_BOUNCE' => '运行夜间处理退回的营销活动邮件',
    'LBL_OOTB_SEND_EMAIL_FROM_QUEUE' => '发送营销活动邮件',
    'LBL_SCHEDULERS' => '任务计划',
    'LBL_INBOUND_EMAIL' => '邮件接收账户',

    'LBL_TRACKERS_ENABLED' => '已启用追踪器',
    'LBL_TRACKER_LINKS_ENABLED' => '已启用追踪链接',
    'LBL_TRACKERS_ENABLED_FOOTNOTE' => '启用后，链接将被替换为监控点击的追踪链接。',
    'LBL_TRACKERS_DISABLED_FOOTNOTE' => '禁用后，链接将不会被替换为监控点击的追踪链接。',
    'LBL_TRACKERS_DISABLED_GLOBALLY_FOOTNOTE' => '追踪器已全局禁用。邮件查看和点击将不会被追踪。',
    'LBL_HAS_TEST_DATA' => '有测试数据',
);

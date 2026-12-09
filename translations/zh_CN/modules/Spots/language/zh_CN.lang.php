<?php
/**
 *
 * SugarCRM Community Edition is a customer relationship management program developed by
 * SugarCRM, Inc. Copyright (C) 2004-2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SuiteCRM Ltd.
 * Copyright (C) 2011 - 2025 SuiteCRM Ltd.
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
    'LBL_ASSIGNED_TO_ID' => '负责人ID',
    'LBL_ASSIGNED_TO_NAME' => '分配给',
    'LBL_SECURITYGROUPS' => '用户组列表',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => '用户组',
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
    'LBL_LIST_FORM_TITLE' => '数据透视列表',
    'LBL_MODULE_NAME' => '数据透视',
    'LBL_MODULE_TITLE' => '数据透视',
    'LBL_HOMEPAGE_TITLE' => '数据分析',
    'LNK_NEW_RECORD' => '创建数据透视',
    'LNK_LIST' => '查看数据透视',
    'LBL_SEARCH_FORM_TITLE' => '搜索数据透视',
    'LBL_HISTORY_SUBPANEL_TITLE' => '历史记录',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => '活动',
    'LBL_NEW_FORM_TITLE' => '新建数据透视',
    'LBL_CONFIG' => '配置',
    'LBL_TYPE' => '分析区域',
    'LNK_SPOT_LIST' => '查看 Spots',
    'LNK_SPOT_CREATE' => '创建 Spot',

    //Analytics
    'LBL_AN_CONFIGURATION' => '配置',

    'LBL_AN_UNSUPPORTED_DB' => '抱歉，Suite Spots 目前仅支持 MySQL 和 MS SQL',

    //Analytics labels for accounts pivot
    'LBL_AN_ACCOUNTS_ACCOUNT_NAME' => '追踪器',
    'LBL_AN_ACCOUNTS_ACCOUNT_TYPE' => '客户类型',
    'LBL_AN_ACCOUNTS_ACCOUNT_INDUSTRY' => '行业',
    'LBL_AN_ACCOUNTS_ACCOUNT_BILLING_COUNTRY' => '账单国家',

    //Analytics labels for leads pivot
    'LBL_AN_LEADS_ASSIGNED_USER' => '负责人',
    'LBL_AN_LEADS_STATUS' => '状态',
    'LBL_AN_LEADS_LEAD_SOURCE' => '线索来源',
    'LBL_AN_LEADS_CAMPAIGN_NAME' => '营销活动名称',
    'LBL_AN_LEADS_YEAR' => '年',
    'LBL_AN_LEADS_QUARTER' => '季度',
    'LBL_AN_LEADS_MONTH' => '月',
    'LBL_AN_LEADS_WEEK' => '周',
    'LBL_AN_LEADS_DAY' => '日',

    //Analytics labels for sales pivot
    'LBL_AN_SALES_ACCOUNT_NAME' => '客户名称',
    'LBL_AN_SALES_OPPORTUNITY_NAME' => '商机名称',
    'LBL_AN_SALES_ASSIGNED_USER' => '负责人',
    'LBL_AN_SALES_OPPORTUNITY_TYPE' => '商机类型',
    'LBL_AN_SALES_LEAD_SOURCE' => '线索来源',
    'LBL_AN_SALES_AMOUNT' => '金额(默认货币)',
    'LBL_AN_SALES_STAGE' => '销售阶段',
    'LBL_AN_SALES_PROBABILITY' => '概率',
    'LBL_AN_SALES_DATE' => '销售日期',
    'LBL_AN_SALES_QUARTER' => '销售季度',
    'LBL_AN_SALES_MONTH' => '销售月份',
    'LBL_AN_SALES_WEEK' => '销售周',
    'LBL_AN_SALES_DAY' => '销售日',
    'LBL_AN_SALES_YEAR' => '销售年份',
    'LBL_AN_SALES_CAMPAIGN' => '营销活动',

    //Analytics labels for service pivot
    'LBL_AN_SERVICE_ACCOUNT_NAME' => '客户名称',
    'LBL_AN_SERVICE_STATE' => '省份',
    'LBL_AN_SERVICE_STATUS' => '状态',
    'LBL_AN_SERVICE_PRIORITY' => '优先级',
    'LBL_AN_SERVICE_CREATED_DAY' => '创建日',
    'LBL_AN_SERVICE_CREATED_WEEK' => '创建周',
    'LBL_AN_SERVICE_CREATED_MONTH' => '创建月',
    'LBL_AN_SERVICE_CREATED_QUARTER' => '创建季度',
    'LBL_AN_SERVICE_CREATED_YEAR' => '创建年份',
    'LBL_AN_SERVICE_CONTACT_NAME' => '联系人',
    'LBL_AN_SERVICE_ASSIGNED_TO' => '负责人',

    //Analytics labels for the activities pivot
    'LBL_AN_ACTIVITIES_TYPE' => '类型',
    'LBL_AN_ACTIVITIES_NAME' => '追踪器',
    'LBL_AN_ACTIVITIES_STATUS' => '状态',
    'LBL_AN_ACTIVITIES_ASSIGNED_TO' => '负责人',

    //Analytics labels for the marketing pivot
    'LBL_AN_MARKETING_STATUS' => '状态',
    'LBL_AN_MARKETING_TYPE' => '类型',
    'LBL_AN_MARKETING_BUDGET' => '预算',
    'LBL_AN_MARKETING_EXPECTED_COST' => '预计成本',
    'LBL_AN_MARKETING_EXPECTED_REVENUE' => '预计收入',
    'LBL_AN_MARKETING_OPPORTUNITY_NAME' => '商机名称',
    'LBL_AN_MARKETING_OPPORTUNITY_AMOUNT' => '金额',
    'LBL_AN_MARKETING_OPPORTUNITY_SALES_STAGE' => '商机销售阶段',
    'LBL_AN_MARKETING_OPPORTUNITY_ASSIGNED_TO' => '商机负责人',
    'LBL_AN_MARKETING_ACCOUNT_NAME' => '客户名称',

    //Analytics labels for the marketing activities pivot
    'LBL_AN_MARKETINGACTIVITY_CAMPAIGN_NAME' => '营销活动名称',
    'LBL_AN_MARKETINGACTIVITY_ACTIVITY_DATE' => '活动日期',
    'LBL_AN_MARKETINGACTIVITY_ACTIVITY_TYPE' => '活动类型',
    'LBL_AN_MARKETINGACTIVITY_RELATED_TYPE' => '关联类型',
    'LBL_AN_MARKETINGACTIVITY_RELATED_ID' => '关联ID',

    //Analytics labels for the quotes pivot
    'LBL_AN_QUOTES_OPPORTUNITY_NAME' => '商机名称',
    'LBL_AN_QUOTES_OPPORTUNITY_TYPE' => '类型',
    'LBL_AN_QUOTES_OPPORTUNITY_LEAD_SOURCE' => '商机线索来源',
    'LBL_AN_QUOTES_OPPORTUNITY_SALES_STAGE' => '商机销售阶段',
    'LBL_AN_QUOTES_ACCOUNT_NAME' => '客户名称',
    'LBL_AN_QUOTES_CONTACT_NAME' => '联系人',
    'LBL_AN_QUOTES_ITEM_NAME' => '项目名称',
    'LBL_AN_QUOTES_ITEM_TYPE' => '项目类型',
    'LBL_AN_QUOTES_ITEM_CATEGORY' => '项目类别',
    'LBL_AN_QUOTES_ITEM_QTY' => '项目数量',
    'LBL_AN_QUOTES_ITEM_LIST_PRICE' => '项目标价',
    'LBL_AN_QUOTES_ITEM_SALE_PRICE' => '项目售价',
    'LBL_AN_QUOTES_ITEM_COST_PRICE' => '项目成本价',
    'LBL_AN_QUOTES_ITEM_DISCOUNT_PRICE' => '项目折扣价',
    'LBL_AN_QUOTES_ITEM_DISCOUNT_AMOUNT' => '折扣金额',
    'LBL_AN_QUOTES_ITEM_TOTAL' => '项目合计',
    'LBL_AN_QUOTES_GRAND_TOTAL' => '总计',
    'LBL_AN_QUOTES_ASSIGNED_TO' => '负责人',
    'LBL_AN_QUOTES_DATE_CREATED' => '创建日期',
    'LBL_AN_QUOTES_DAY_CREATED' => '创建日',
    'LBL_AN_QUOTES_WEEK_CREATED' => '创建周',
    'LBL_AN_QUOTES_MONTH_CREATED' => '创建月',
    'LBL_AN_QUOTES_QUARTER_CREATED' => '创建季度',
    'LBL_AN_QUOTES_YEAR_CREATED' => '创建年份',

    //Error message when there are multiple values for the label
    'LBL_AN_DUPLICATE_LABEL_FOR_SUBAREA' => '确定透视子区域的标签时出错',
);

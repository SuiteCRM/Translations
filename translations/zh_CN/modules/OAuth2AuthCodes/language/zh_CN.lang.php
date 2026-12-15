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
    'LBL_MODULE_NAME' => 'OAuth2 授权码',
    'LBL_MODULE_TITLE' => 'OAuth2 授权码',
    'LBL_MODULE_ID'=> 'OAuth2 授权码',
    'LBL_CLIENT' => '客户端',
    'LBL_SCOPES' => '范围',
    'LBL_AUTO_AUTHORIZE' => '自动批准',
    'LBL_USER' => '授权用户',
    'LBL_OAUTH_AUTHORIZE_AND_SAVE' => '授权',
    'LBL_OAUTH_AUTHORIZE_ONCE' => '仅授权一次',
    'LBL_OAUTH_ABORT' => '拒绝',
    'LBL_OAUTH_CLIENT' => '客户端：',
    'LBL_OAUTH_WHO_IS_REQUESTING' => '请求方（客户端）：',
    'LBL_AUTH_CODE_EXPIRES' => '授权码过期时间',
    'LBL_OAUTH_REDIRECT' => '重定向 URL',
    'LBL_CURRENT_USER' => '用户',
    'LBL_OAUTH_REQUESTED_PERMISSIONS' => '请求的权限',
    'LBL_OAUTH_ACCESS_TO_USER_INFO' => '访问您在 CRM 中可见的所有信息',
    'LBL_OAUTH_INFO_1' => '此应用程序正在请求访问您的 SuiteCRM 账户。',
    'LBL_OAUTH_INFO_2' => '如果您不认识或不信任该客户端，则不应授予访问权限。',
    'LBL_OAUTH_BACK_TO_HOME' => '<< 点击此处返回仪表盘。',
    'LBL_INVALID_REQUEST' => '无效请求',
    'LBL_DELETE_BUTTON_LABEL' => '撤销并删除',
    'LBL_DELETE_BUTTON_TITLE' => '撤销并删除',
    'LBL_DELETE' => '撤销并删除',
    'LBL_DELETE_CONFIRMATION' => '确定要删除此记录吗？客户端将不再获得授权码。',

    'LNK_OAUTH2_TOKEN_LIST'=> '列出 oauth2 令牌',
    'LNK_OAUTH2_CLIENT_LIST' => '列出Oauth2 客户端',
    'LNK_OAUTH2_AUTHCODE_LIST' => 'OAuth2 授权码列表',

    'LNK_NEW_OAUTH2_CLIENT' => '创建OAuth2客户端',
    'LNK_NEW_OAUTH2_PASSWORD_CLIENT' => '新密码客户端',
    'LNK_NEW_OAUTH2_CREDENTIALS_CLIENT' => '新的客户端凭据客户端',
    'LNK_NEW_OAUTH2_IMPLICIT_CLIENT' => '新的隐式客户端',
    'LNK_NEW_OAUTH2_AUTHORIZATION_CLIENT' => '新的授权客户端',

    'LBL_OAUTH_AUTHORIZATION_REQUESTED' => '授权请求',
    'LBL_OAUTH_AUTHORIZE' => '授权',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS' => '模块数据',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS_DESC' => '授予对您有权访问的所有模块数据的完全访问权限',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS' => '个人用户数据',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS_DESC' => '授予对姓名和邮箱地址等个人用户数据的访问权限',
    'LBL_OAUTH_AUTHORIZING_WILL_REDIRECT' => '授权后将重定向至：',
    'LBL_OAUTH_NOTE' => '注意：',
    'LBL_OAUTH_CLIENT_INFO_DESCRIPTION' => '想要访问您的账户',
    'LBL_OAUTH_CLIENT_INFO' => '客户端信息',
];

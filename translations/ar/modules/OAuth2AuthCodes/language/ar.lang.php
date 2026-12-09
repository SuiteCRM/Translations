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
    'LBL_MODULE_NAME' => 'رموز تفويض OAuth2',
    'LBL_MODULE_TITLE' => 'رموز تفويض OAuth2',
    'LBL_MODULE_ID'=> 'رموز تفويض OAuth2',
    'LBL_CLIENT' => 'تطبيق',
    'LBL_SCOPES' => 'النطاقات',
    'LBL_AUTO_AUTHORIZE' => 'الموافقة تلقائيًا',
    'LBL_USER' => 'المستخدم المفوِّض',
    'LBL_OAUTH_AUTHORIZE_AND_SAVE' => 'تفويض',
    'LBL_OAUTH_AUTHORIZE_ONCE' => 'تفويض مرة واحدة',
    'LBL_OAUTH_ABORT' => 'رفض',
    'LBL_OAUTH_CLIENT' => 'العميل:',
    'LBL_OAUTH_WHO_IS_REQUESTING' => 'الجهة الطالبة (العميل):',
    'LBL_AUTH_CODE_EXPIRES' => 'انتهاء صلاحية رمز التفويض',
    'LBL_OAUTH_REDIRECT' => 'رابط إعادة التوجيه',
    'LBL_CURRENT_USER' => 'المستخدم',
    'LBL_OAUTH_REQUESTED_PERMISSIONS' => 'الأذونات المطلوبة',
    'LBL_OAUTH_ACCESS_TO_USER_INFO' => 'الوصول إلى جميع المعلومات التي يمكنك الاطلاع عليها في النظام',
    'LBL_OAUTH_INFO_1' => 'يطلب هذا التطبيق الوصول إلى حسابك في SuiteCRM.',
    'LBL_OAUTH_INFO_2' => 'إذا كنت لا تعرف العميل أو لا تثق به، فلا تمنحه حق الوصول.',
    'LBL_OAUTH_BACK_TO_HOME' => '>> انقر هنا للعودة إلى لوحة التحكم.',
    'LBL_INVALID_REQUEST' => 'طلب غير صالح',
    'LBL_DELETE_BUTTON_LABEL' => 'إلغاء وحذف',
    'LBL_DELETE_BUTTON_TITLE' => 'إلغاء وحذف',
    'LBL_DELETE' => 'إلغاء وحذف',
    'LBL_DELETE_CONFIRMATION' => 'هل أنت متأكد من حذف هذا السجل؟ لن يُمنح العميل رمز تفويض بعد الآن.',

    'LNK_OAUTH2_TOKEN_LIST'=> 'إدراج رموز OAuth2 المميزة',
    'LNK_OAUTH2_CLIENT_LIST' => 'إدراج تطبيقات OAuth2',
    'LNK_OAUTH2_AUTHCODE_LIST' => 'قائمة رموز تفويض OAuth2',

    'LNK_NEW_OAUTH2_CLIENT' => 'إنشاء تطبيق OAuth2',
    'LNK_NEW_OAUTH2_PASSWORD_CLIENT' => 'تطبيق كلمة المرور الجديدة',
    'LNK_NEW_OAUTH2_CREDENTIALS_CLIENT' => 'تطبيق جديد لوثائق تفويض التطبيق',
    'LNK_NEW_OAUTH2_IMPLICIT_CLIENT' => 'تطبيق ضمني جديد',
    'LNK_NEW_OAUTH2_AUTHORIZATION_CLIENT' => 'تطبيق تفويض جديد',

    'LBL_OAUTH_AUTHORIZATION_REQUESTED' => 'تم طلب التفويض',
    'LBL_OAUTH_AUTHORIZE' => 'تفويض',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS' => 'بيانات الوحدات',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS_DESC' => 'يمنح وصولاً كاملاً إلى بيانات جميع الوحدات المتاحة لك',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS' => 'البيانات الشخصية للمستخدم',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS_DESC' => 'يمنح الوصول إلى البيانات الشخصية للمستخدم مثل الاسم وعنوان البريد الإلكتروني',
    'LBL_OAUTH_AUTHORIZING_WILL_REDIRECT' => 'سيؤدي التفويض إلى إعادة التوجيه إلى:',
    'LBL_OAUTH_NOTE' => 'الملاحظة:',
    'LBL_OAUTH_CLIENT_INFO_DESCRIPTION' => 'يريد الوصول إلى حسابك',
    'LBL_OAUTH_CLIENT_INFO' => 'معلومات العميل',
];

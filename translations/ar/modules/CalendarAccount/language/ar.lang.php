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
    'LBL_ASSIGNED_TO_ID' => 'معرف المستخدم المُكلف',
    'LBL_ASSIGNED_TO_NAME' => 'أُسند إلى',
    'LBL_DATE_ENTERED' => 'تاريخ الإنشاء',
    'LBL_DATE_MODIFIED' => 'تاريخ التعديل',
    'LBL_MODIFIED' => 'عُدل بواسطة',
    'LBL_MODIFIED_NAME' => 'قام بالتعديل',
    'LBL_CREATED' => 'أنشئ بواسطة',
    'LBL_CREATED_USER' => 'تم الإنشاء بواسطة المستخدم',
    'LBL_MODIFIED_USER' => 'عُدل بواسطة المستخدم',
    'LBL_DESCRIPTION' => 'الوصف',
    'LBL_DELETED' => 'محذوف',

    // Security groups
    'LBL_SECURITYGROUPS' => 'المجموعات الأمنية',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'المجموعات الأمنية',

    // List view labels
    'LBL_LIST_NAME' => 'الاسم',
    'LBL_LIST_DELETE' => 'حذف',
    'LBL_EDIT_BUTTON' => 'حرر',
    'LBL_REMOVE' => 'إزالة',
    'LBL_ASCENDING' => 'تصاعدي',
    'LBL_DESCENDING' => 'تنازلي',

    // Email opt-in labels
    'LBL_OPT_IN' => 'مشترك',
    'LBL_OPT_IN_PENDING_EMAIL_NOT_SENT' => 'قيد انتظار إرسال تأكيد اشتراك البريد الالكتروني، لم يتم إرسال تأكيد اشتراك البريد الالكتروني',
    'LBL_OPT_IN_PENDING_EMAIL_SENT' => 'قيد انتظار إرسال تأكيد اشتراك البريد الإلكتروني، تم إرسال تأكيد اشتراك البريد الالكتروني',
    'LBL_OPT_IN_CONFIRMED' => 'مفعل',

    // Subpanel titles
    'LBL_HISTORY_SUBPANEL_TITLE' => 'عرض التاريخ',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'الأنشطة',
    'LBL_CALENDARACCOUNT_SUBPANEL_TITLE' => 'حسابات التقويم',
    'LBL_MEETINGS_SUBPANEL_TITLE' => 'الاجتماعات المتزامنة',

    // Import links
    'LNK_IMPORT_CALENDARACCOUNT' => 'استيراد حسابات التقويم',

    // Additional menu links
    'LNK_LIST_CREATE_NEW_GROUP' => 'إنشاء مجموعة جديدة',
    'LNK_LIST_CREATE_NEW_PERSONAL' => 'إنشاء حساب تقويم شخصي',
    'LNK_LIST_INBOUND_EMAILS' => 'البريد الإلكتروني الوارد',
    'LNK_LIST_OUTBOUND_EMAILS' => 'البريد الإلكتروني الصادر',
    'LNK_LIST_EXTERNAL_OAUTH_PROVIDERS' => 'مزودو OAuth الخارجيين',
    'LNK_LIST_EXTERNAL_OAUTH_CONNECTIONS' => 'اتصالات OAuth الخارجية',

    // Basic module labels
    'LBL_MODULE_NAME' => 'حسابات التقويم',
    'LBL_MODULE_TITLE' => 'حسابات التقويم',
    'LBL_LIST_FORM_TITLE' => 'قائمة حسابات التقويم',
    'LBL_SEARCH_FORM_TITLE' => 'بحث في حسابات التقويم',
    'LBL_NEW_FORM_TITLE' => 'حساب تقويم جديد',
    'LBL_HOMEPAGE_TITLE' => 'حسابات التقويم الخاصة بي',

    // Navigation links
    'LNK_NEW_RECORD' => 'إنشاء حساب تقويم',
    'LNK_LIST' => 'عرض حسابات التقويم',

    // Standard fields
    'LBL_NAME' => 'الاسم',
    'LBL_ID' => 'المُعرف',
    'LBL_TYPE' => 'النوع',
    'LBL_SOURCE' => 'مصدر التقويم',

    // OAuth2 Fields
    'LBL_OAUTH_CONNECTION' => 'اتصال OAuth',
    'LBL_CONNECT_OAUTH' => 'الاتصال عبر OAuth',

    // Basic Auth Fields
    'LBL_USERNAME' => 'اسم المستخدم',
    'LBL_PASSWORD' => 'كلمة السر',
    'LBL_SERVER_URL' => 'عنوان URL للخادم',
    'LBL_TEST_CONNECTION' => 'اختبار الاتصال',

    // API Key Fields
    'LBL_API_KEY' => 'مفتاح API',
    'LBL_API_ENDPOINT' => 'نقطة نهاية API',
    'LBL_VALIDATE_API' => 'التحقق من API',

    // Calendar User Fields
    'LBL_CALENDAR_USER_ID' => 'معرف مستخدم التقويم',
    'LBL_CALENDAR_USER_NAME' => 'مستخدم التقويم',
    'LBL_CALENDAR_USER' => 'مستخدم التقويم',

    // Auth Actions
    'LBL_AUTH_ACTIONS' => 'إجراءات المصادقة',

    // Panel Labels
    'LBL_SYNC_STATUS' => 'حالة المزامنة',

    // Connection Status Fields
    'LBL_LAST_CONNECTION_STATUS' => 'نجح الاختبار',
    'LBL_LAST_CONNECTION_TEST' => 'آخر اختبار اتصال',
    'LBL_LAST_SYNC_ATTEMPT_DATE' => 'آخر محاولة مزامنة',
    'LBL_LAST_SYNC_ATTEMPT_STATUS' => 'حالة المزامنة',
    'LBL_LAST_SYNC_ATTEMPT_MESSAGE' => 'رسالة المزامنة',
    'LBL_LAST_SYNC_DATE' => 'تاريخ آخر مزامنة',
    'LBL_EXTERNAL_CALENDAR_ID' => 'معرف التقويم الخارجي',
    'LBL_DUPLICATE_EXTERNAL_CALENDAR' => 'هذا التقويم الخارجي متصل بالفعل بالحساب',

    // Sync Actions
    'LBL_SYNC_NOW' => 'مزامنة الآن',
    'LBL_SYNC_NOW_TITLE' => 'مزامنة حساب التقويم هذا الآن',
    'LBL_SYNC_NOW_CONFIRM' => 'هل أنت متأكد من رغبتك في مزامنة حساب التقويم هذا الآن؟',
    'LBL_NO_ACCOUNT_ID' => 'لم يتم تقديم معرف حساب التقويم',
    'LBL_SYNCING' => 'جارٍ المزامنة...',
    'LBL_NETWORK_ERROR' => 'حدث خطأ في الشبكة أثناء مزامنة حساب التقويم. الرجاء المحاولة مرة أخرى.',
    'LBL_UNKNOWN' => 'مجهول',
    'LBL_NOW' => 'الآن',
    'LBL_SYNC_SUCCESS' => 'اكتملت مزامنة التقويم بنجاح',
    'LBL_SYNC_FAILED' => 'فشلت المزامنة',
    'LBL_SYNC_FAILED_DEFAULT' => 'فشلت مزامنة التقويم. الرجاء التحقق من السجلات لمعرفة التفاصيل.',
    'LBL_SYNC_RESPONSE_ERROR' => 'حدث خطأ أثناء معالجة استجابة المزامنة. الرجاء التحقق من السجلات لمعرفة التفاصيل.',
    'LBL_SYNC_IN_PROGRESS' => 'المزامنة قيد التنفيذ بالفعل. الرجاء الانتظار...',
    'LBL_SYNC_IN_PROGRESS_MESSAGE' => 'جارٍ مزامنة أحداث التقويم. قد يستغرق ذلك بعض الوقت...',
    'LBL_PLEASE_WAIT' => 'الرجاء الانتظار',
    // Permission and validation messages
    'LBL_NO_ACCESS' => 'ليس لديك إذن لتنفيذ هذا الإجراء.',
    'LBL_ALREADY_HAS_PERSONAL_ACCOUNT' => 'لدى هذا المستخدم حساب تقويم شخصي بالفعل.',
    'LBL_ADMIN_ONLY_GROUP_ACCOUNT' => 'يمكن للمشرفين فقط إنشاء حسابات تقويم جماعية.',
    'LBL_CALENDAR_USER_OWNERSHIP_REQUIRED' => 'Only administrators can create or edit calendar accounts for other users.',

    // Authentication validation messages
    'LBL_OAUTH_CONNECTION_REQUIRED' => 'الرجاء تحديد اتصال OAuth أولاً.',
    'LBL_BASIC_AUTH_FIELDS_REQUIRED' => 'الرجاء ملء جميع حقول المصادقة الأساسية (اسم المستخدم وكلمة المرور وعنوان URL للخادم).',
    'LBL_API_KEY_REQUIRED' => 'الرجاء إدخال مفتاح API.',
    'LBL_USING_SAVED_API_KEY' => 'استخدام مفتاح API المحفوظ سابقاً.',
    'LBL_UNKNOWN_AUTH_METHOD' => 'طريقة مصادقة غير معروفة',
    'LBL_SELECT_CALENDAR_SOURCE_FIRST' => 'الرجاء تحديد مصدر التقويم أولاً.',

    // Connection test messages
    'LBL_CALENDAR' => 'التقويم',
    'LBL_SUCCESSFUL' => 'ناجح',
    'LBL_FAILED' => 'فشل',
    'LBL_CONNECTION_TEST' => 'اختبار الاتصال',
    'LBL_YES' => 'نعم',
    'LBL_NO' => 'لا',
    'LBL_FOUND_CALENDARS' => 'تم العثور على {count} تقويمات.',
    'LBL_CONNECTION_TEST_RESPONSE_ERROR' => 'حدث خطأ أثناء معالجة استجابة اختبار الاتصال. الرجاء التحقق من السجلات لمعرفة التفاصيل.',
    'LBL_CONNECTION_TEST_HTTP_ERROR' => 'فشل اختبار الاتصال برمز حالة HTTP',
    'LBL_CONNECTION_NETWORK_ERROR' => 'حدث خطأ في الشبكة أثناء اختبار اتصال التقويم. الرجاء المحاولة مرة أخرى.',
    'LBL_CONNECTION_TEST_SUCCESS_MESSAGE' => 'اكتمل اختبار الاتصال بنجاح.<br>بيانات اعتمادك صالحة ويمكن الوصول إلى التقويم.',
    'LBL_DUPLICATE_CALENDAR_ERROR' => 'هذا التقويم متصل بالفعل بالحساب',

    // Authentication method error messages
    'LBL_AUTH_METHOD_ERROR' => 'خطأ في تحديد طريقة المصادقة',
    'LBL_AUTH_METHOD_PARSE_ERROR' => 'خطأ في تحليل استجابة طريقة المصادقة',
    'LBL_AUTH_METHOD_GET_ERROR' => 'خطأ في الحصول على طريقة المصادقة للمصدر',

    // Dialog labels
    'LBL_NOTIFICATION' => 'إشعار',
    'LBL_CONFIRM' => 'تأكيدذ',
    'LBL_ARE_YOU_SURE' => 'هل أنت متأكد؟',

    // Sync status enum translations
    'LBL_SYNC_STATUS_IN_PROGRESS' => 'جاري التنفيذ',
    'LBL_SYNC_STATUS_SUCCESS' => 'ناجح',
    'LBL_SYNC_STATUS_WARNING' => 'تحذير',
    'LBL_SYNC_STATUS_ERROR' => 'خطأ',

    // Sync message enum translations
    'LBL_SYNC_MSG_SYNC_COMPLETE' => 'تمت مزامنة جميع الاجتماعات.',
    'LBL_SYNC_MSG_UP_TO_DATE' => 'لا توجد اجتماعات جديدة للمزامنة.',
    'LBL_SYNC_MSG_MEETINGS_FAILED' => 'فشلت مزامنة بعض الاجتماعات. تحقق من السجلات.',
    'LBL_SYNC_MSG_SYNC_PARTIAL' => 'تمت مزامنة بعض الاجتماعات. البقية معلقة بسبب الحدود.',
    'LBL_SYNC_MSG_SYNC_ERROR' => 'خطأ في المزامنة. تحقق من السجلات.',
    'LBL_SYNC_MSG_TOKEN_EXPIRED' => 'انتهت صلاحية رمز المصادقة.',
    'LBL_SYNC_MSG_CONNECTION_ERROR' => 'خطأ في الاتصال.',
    'LBL_SYNC_MSG_CALENDAR_NOT_FOUND' => 'لم يتم العثور على التقويم.',

    // Relationship labels
    'LBL_MEETINGS' => 'الاجتماعات',
];
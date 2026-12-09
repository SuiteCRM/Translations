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
    'LBL_ASSIGNED_TO_ID' => 'معرف المستخدم المُكلف',
    'LBL_ASSIGNED_TO_NAME' => 'أُسند إلى',
    'LBL_ID' => 'المُعرف',
    'LBL_DATE_ENTERED' => 'تاريخ الإنشاء',
    'LBL_DATE_MODIFIED' => 'تاريخ التعديل',
    'LBL_MODIFIED' => 'عُدل بواسطة',
    'LBL_MODIFIED_NAME' => 'قام بالتعديل',
    'LBL_CREATED' => 'أنشئ بواسطة',
    'LBL_DESCRIPTION' => 'الوصف',
    'LBL_DELETED' => 'محذوف',
    'LBL_NAME' => 'الاسم',
    'LBL_CREATED_USER' => 'تم الإنشاء بواسطة المستخدم',
    'LBL_MODIFIED_USER' => 'عُدل بواسطة المستخدم',
    'LBL_LIST_NAME' => 'الاسم',
    'LBL_EDIT_BUTTON' => 'حرر',
    'LBL_REMOVE' => 'إزالة',
    'LBL_LIST_DELETE' => 'حذف',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'عرض التاريخ',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'الأنشطة',

    // Async task field labels
    'LBL_DATA' => 'البيانات',
    'LBL_TYPE' => 'النوع',
    'LBL_ESTIMATED_RUN_TIME' => 'الوقت المقدر للتشغيل',
    'LBL_STATUS' => 'الحالة',
    'LBL_SERVICE_KEY' => 'مفتاح الخدمة',
    'LBL_LAST_RUN_DATETIME' => 'آخر تشغيل',
    'LBL_ATTACHMENTS' => 'المرفقات',
    'LBL_PHASE' => 'المرحلة',
    'LBL_OWNER' => 'المالك',

    // Progress field labels
    'LBL_PROGRESS' => 'التقدم',
    'LBL_PROGRESS_PERCENT' => 'النسبة المئوية',
    'LBL_PROGRESS_COMPLETED' => 'أُنجزت',
    'LBL_PROGRESS_FAILED' => 'فشل',
    'LBL_PROGRESS_PERCENT_TPL' => '{{fields.progress.attributes.percent|default:-}}% ({{fields.progress.attributes.completed|default:-}} successful, {{fields.progress.attributes.failed|default:-}} failed / {{fields.progress.attributes.total|default:-}} total)',
    'LBL_PROGRESS_NOT_STARTED' => 'لم تبدأ',
    'LBL_PROGRESS_QUEUING_TPL' => 'قيد الإضافة إلى قائمة الانتظار: تمت إضافة {{fields.progress.attributes.total|default:0}} عنصر',

    // Action labels — button text (shared across modules)
    'LBL_RETRY' => 'إعادة المحاولة',
    'LBL_RERUN' => 'إعادة التشغيل',
    'LBL_DISMISS' => 'تجاهل',
    'LBL_DELETE' => 'حذف',
    'LBL_DELETE_COMPLETED_CONFIRMATION' => 'هل أنت متأكد من حذف هذه المهمة المكتملة؟',
    'LBL_DELETE_COMPLETED_WITH_FAILURES_CONFIRMATION' => 'اكتملت هذه المهمة مع وجود إخفاقات. سيؤدي حذفها إلى إزالة جميع بيانات المهمة بما في ذلك تفاصيل العناصر الفاشلة. هل أنت متأكد من المتابعة؟',
    'LBL_DELETE_FAILED_CONFIRMATION' => 'فشلت هذه المهمة. سيؤدي حذفها إلى إزالة جميع بيانات المهمة بما في ذلك تفاصيل الأخطاء. هل أنت متأكد من المتابعة؟',

    // Retry action messages (shared — generic phrasing)
    'LBL_RETRY_CONFIRMATION' => 'هل أنت متأكد من إعادة المحاولة؟ سيؤدي ذلك إلى إعادة وضع جميع العناصر الفاشلة في قائمة الانتظار للمعالجة.',
    'LBL_RETRY_SUCCESS' => 'تمت إعادة وضع العناصر الفاشلة في قائمة الانتظار للمعالجة.',

    // Retry-failed action messages (shared)
    'LBL_RETRY_FAILED' => 'إعادة محاولة الفاشل',
    'LBL_RETRY_FAILED_CONFIRMATION' => 'هل أنت متأكد من إعادة المحاولة؟ سيؤدي ذلك إلى إعادة وضع جميع العناصر الفاشلة في قائمة الانتظار للمعالجة.',
    'LBL_RETRY_FAILED_SUCCESS' => 'تمت إعادة وضع العناصر الفاشلة في قائمة الانتظار للمعالجة.',

    // Capability flag field labels
    'LBL_ALLOW_FAILURE_RETRY_ACTION' => 'السماح بإجراء إعادة محاولة الفشل',
    'LBL_ALLOW_FAILURE_RERUN_ACTION' => 'السماح بإجراء إعادة تشغيل الفشل',

    // Subpanel
    'LBL_FAILED_ITEMS' => 'العناصر الفاشلة',
    'LBL_COMPLETED_ITEMS' => 'العناصر المكتملة',
];

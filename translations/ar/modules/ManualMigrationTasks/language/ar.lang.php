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
    'LBL_LIST_FORM_TITLE' => 'قائمة الترحيلات',
    'LBL_MODULE_NAME' => 'عمليات الترحيل',
    'LBL_MODULE_TITLE' => 'عمليات الترحيل',
    'LBL_HOMEPAGE_TITLE' => 'ترحيلاتي',
    'LNK_NEW_RECORD' => 'إنشاء ترحيلات',
    'LNK_LIST' => 'عرض الترحيلات',
    'LBL_SEARCH_FORM_TITLE' => 'بحث في الترحيلات',
    'LBL_NEW_FORM_TITLE' => 'ترحيلات جديدة',

    // Module-specific trigger action
    'LBL_RUN_MIGRATION' => 'تشغيل الترحيل',
    'LBL_RUN_MIGRATION_CONFIRMATION' => 'هل أنت متأكد من تشغيل هذا الترحيل؟',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'هل أنت متأكد من إعادة تشغيل هذا الترحيل من البداية؟ ستتم إزالة جميع العناصر الحالية وسيعاد بدء الترحيل.',
    'LBL_RERUN_SUCCESS' => 'تمت إعادة الترحيل إلى قائمة الانتظار وسيبدأ من البداية.',
    'LBL_DISMISS_CONFIRMATION' => 'هل أنت متأكد من تجاهل مهمة الترحيل هذه؟ سيؤدي ذلك إلى إزالتها وجميع البيانات المرتبطة بها.',
    'LBL_DISMISS_SUCCESS' => 'تم تجاهل مهمة الترحيل بنجاح.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'يعمل هذا الترحيل في الخلفية عبر عامل قائمة انتظار الرسائل. يعالج العناصر على دفعات ولا يحجب واجهة المستخدم.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'يعمل هذا الترحيل فور تشغيله. يعالج جميع العناصر في طلب واحد وقد يستغرق وقتاً أطول مع مجموعات البيانات الكبيرة.',


    // Messenger setup widget
    'LBL_MESSENGER_SETUP' => 'إعدادات المهام الخلفية',
    'LBL_MESSENGER_SETUP_DESC1' => 'تتم معالجة مهام الترحيل في الخلفية.',
    'LBL_MESSENGER_SETUP_DESC2' => 'لضمان اكتمال هذه المهام بنجاح، الرجاء التأكد من تشغيل عامل Symfony Messenger.',
    'LBL_MESSENGER_SETUP_DESC3' => 'بدون عامل نشط، ستبقى المهام في حالة "Pending".',
    'LBL_MESSENGER_SETUP_DOC_LINK' => 'عرض دليل الإعداد (Supervisor, systemd, Cron)',
];

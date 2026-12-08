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
    'LBL_LIST_FORM_TITLE' => 'قائمة العمليات',
    'LBL_MODULE_NAME' => 'العمليات',
    'LBL_MODULE_TITLE' => 'العمليات',
    'LBL_HOMEPAGE_TITLE' => 'عملياتي',
    'LNK_NEW_RECORD' => 'إنشاء عملية',
    'LNK_LIST' => 'عرض العمليات',
    'LBL_SEARCH_FORM_TITLE' => 'بحث في العمليات',
    'LBL_NEW_FORM_TITLE' => 'عملية جديدة',

    // Rerun/dismiss confirmation messages (reference this module by name)
    'LBL_RERUN_CONFIRMATION' => 'هل أنت متأكد من أنك تريد إعادة تشغيل هذه العملية من البداية؟ ستتم إزالة جميع العناصر الحالية وستُعاد العملية من جديد.',
    'LBL_RERUN_SUCCESS' => 'أُعيد وضع العملية في قائمة الانتظار وستبدأ من البداية.',
    'LBL_DISMISS_CONFIRMATION' => 'هل أنت متأكد من أنك تريد تجاهل هذه العملية؟ سيؤدي ذلك إلى إزالتها وإزالة جميع البيانات المرتبطة بها.',
    'LBL_DISMISS_SUCCESS' => 'تم تجاهل العملية بنجاح.',

    // Type footnotes
    'LBL_TYPE_BACKGROUND_HELP' => 'تعمل هذه العملية في الخلفية عبر عامل قائمة الرسائل. تعالج العناصر على دفعات ولا تحجب واجهة المستخدم.',
    'LBL_TYPE_IMMEDIATE_HELP' => 'تعمل هذه العملية فور تشغيلها. تعالج جميع العناصر في طلب واحد وقد تستغرق وقتاً أطول مع مجموعات البيانات الكبيرة.',
];

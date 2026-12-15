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
    'LNK_NEW_CALL' => 'Log Call',
    'LNK_NEW_MEETING' => 'Schedule Meeting',
    'LNK_NEW_TASK' => 'Create Task',
    'LNK_NEW_NOTE' => 'Create Note or Attachment',
    'LNK_NEW_EMAIL' => 'Archive Email',
    'LNK_CALL_LIST' => 'Calls',
    'LNK_MEETING_LIST' => 'Meetings',
    'LNK_TASK_LIST' => 'Tasks',
    'LNK_NOTE_LIST' => 'Notes',
    'LBL_ADD_FIELD' => 'Lisa väli:',
    'LBL_SEARCH_FORM_TITLE' => 'Mooduli otsing',
    'COLUMN_TITLE_NAME' => 'Välja nimi',
    'COLUMN_TITLE_DISPLAY_LABEL' => 'Kuva nimetus',
    'COLUMN_TITLE_LABEL_VALUE' => 'Nimetuse väärtus',
    'COLUMN_TITLE_LABEL' => 'Süsteemi nimetus',
    'COLUMN_TITLE_DATA_TYPE' => 'Andmetüüp',
    'COLUMN_TITLE_MAX_SIZE' => 'Maksimaalne suurus',
    'COLUMN_TITLE_HELP_TEXT' => 'Abitekst',
    'COLUMN_TITLE_COMMENT_TEXT' => 'Kommentaar',
    'COLUMN_TITLE_REQUIRED_OPTION' => 'Nõutud väli',
    'COLUMN_TITLE_DEFAULT_VALUE' => 'Vaikeväärtus',
    'COLUMN_TITLE_FRAME_HEIGHT' => 'Raami kõrgus',
    'COLUMN_TITLE_HTML_CONTENT' => 'HTML',
    'COLUMN_TITLE_URL' => 'URL',
    'COLUMN_TITLE_AUDIT' => 'Audit',
    'COLUMN_TITLE_MIN_VALUE' => 'Min. väärtus',
    'COLUMN_TITLE_MAX_VALUE' => 'Maks. väärtus',
    'COLUMN_TITLE_LABEL_ROWS' => 'Read',
    'COLUMN_TITLE_LABEL_COLS' => 'Veerud',
    'COLUMN_TITLE_DISPLAYED_ITEM_COUNT' => '# üksust kuvatud',
    'COLUMN_TITLE_AUTOINC_NEXT' => 'Auto Increment Next Value',
    'COLUMN_DISABLE_NUMBER_FORMAT' => 'Keela formaat',
    'COLUMN_TITLE_ENABLE_RANGE_SEARCH' => 'Enable Range Search',
    'LBL_DROP_DOWN_LIST' => 'Rippmenüü loend',
    'LBL_RADIO_FIELDS' => 'Raadioväljad',
    'LBL_MULTI_SELECT_LIST' => 'Multivaliku loend',
    'COLUMN_TITLE_PRECISION' => 'Täpsus',
    'LBL_MODULE' => 'Module',
    'LBL_RELATIONSHIP' => 'Relationship',
    'COLUMN_TITLE_MASS_UPDATE' => 'Mass Update',
    'COLUMN_TITLE_IMPORTABLE' => 'Imporditav',
    'COLUMN_TITLE_DUPLICATE_MERGE' => 'Duplicate Merge',
    'LBL_LABEL' => 'Label',
    'LBL_DATA_TYPE' => 'Data Type',
    'LBL_DEFAULT_VALUE' => 'Vaikeväärtus',
    'ERR_RESERVED_FIELD_NAME' => "Reserveeritud võtmesõna",
    'ERR_SELECT_FIELD_TYPE' => 'Palun vali välja tüüp',
    'ERR_FIELD_NAME_ALREADY_EXISTS' => 'Välja nimi juba eksisteerib',
    'LBL_BTN_ADD' => 'Add',
    'LBL_BTN_EDIT' => 'Edit',
    'LBL_GENERATE_URL' => 'Genereeri URL',
    'LBL_CALCULATED' => 'Kalkuleeritud väärtus',
    'LBL_LINK_TARGET' => 'Ava link',
    'LBL_IMAGE_WIDTH' => 'Laius',
    'LBL_IMAGE_HEIGHT' => 'Kõrgus',
    'LBL_IMAGE_BORDER' => 'Border',
    'LBL_HELP' => 'Help' /*for 508 compliance fix*/,
    'COLUMN_TITLE_INLINE_EDIT_TEXT' => 'Inline Edit',
    'COLUMN_TITLE_PARENT_ENUM' => 'Parent DropDown',
    'LBL_INSERT_FIELD' => 'Insert Field',
    'LBL_UPLOAD_MAXSIZE' => 'Max Size (in Bytes)',
    'LBL_STORAGE_TYPE' => 'Storage Type',
    'LBL_METADATA' => 'Metadata',
    'LBL_ALLOW_PREVIEW' => 'Allow Preview',
    'LBL_CREATE_THUMBNAIL' => 'Create Thumbnail',
    'LBL_SHOW_THUMBNAIL' => 'Show Thumbnail',
    'LBL_THUMBNAIL_WIDTH' => 'Thumbnail Width',
    'LBL_THUMBNAIL_HEIGHT' => 'Thumbnail Height',
    'LBL_THUMBNAIL_CONFIG' => 'Thumbnail Config',
);

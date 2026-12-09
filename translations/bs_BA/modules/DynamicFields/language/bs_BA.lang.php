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
    'LNK_NEW_CALL' => 'Zabilježite tel.poziv',
    'LNK_NEW_MEETING' => 'Zakaži sastanak',
    'LNK_NEW_TASK' => 'Kreirajte zadatak',
    'LNK_NEW_NOTE' => 'Kreiraj bilješku ili attachment',
    'LNK_NEW_EMAIL' => 'Arhiviraj email',
    'LNK_CALL_LIST' => 'Pozivi',
    'LNK_MEETING_LIST' => 'Sastanci',
    'LNK_TASK_LIST' => 'Zadaci',
    'LNK_NOTE_LIST' => 'Bilješke',
    'LBL_ADD_FIELD' => 'Dodaj polje:',
    'LBL_SEARCH_FORM_TITLE' => 'Pretraga modula',
    'COLUMN_TITLE_NAME' => 'Naziv polja',
    'COLUMN_TITLE_DISPLAY_LABEL' => 'Oznaka prikaza',
    'COLUMN_TITLE_LABEL_VALUE' => 'Vrijednost oznake',
    'COLUMN_TITLE_LABEL' => 'Oznaka sustava',
    'COLUMN_TITLE_DATA_TYPE' => 'Tip podatka',
    'COLUMN_TITLE_MAX_SIZE' => 'Maks veličina',
    'COLUMN_TITLE_HELP_TEXT' => 'Tekst pomoći',
    'COLUMN_TITLE_COMMENT_TEXT' => 'Tekst komentara',
    'COLUMN_TITLE_REQUIRED_OPTION' => 'Potrebno polje',
    'COLUMN_TITLE_DEFAULT_VALUE' => 'Zadana vrijednost',
    'COLUMN_TITLE_FRAME_HEIGHT' => 'IFrame Height',
    'COLUMN_TITLE_HTML_CONTENT' => 'HTML',
    'COLUMN_TITLE_URL' => 'Default URL',
    'COLUMN_TITLE_AUDIT' => 'Audit',
    'COLUMN_TITLE_MIN_VALUE' => 'Min Value',
    'COLUMN_TITLE_MAX_VALUE' => 'Max Value',
    'COLUMN_TITLE_LABEL_ROWS' => 'Rows',
    'COLUMN_TITLE_LABEL_COLS' => 'Columns',
    'COLUMN_TITLE_DISPLAYED_ITEM_COUNT' => '# Items displayed',
    'COLUMN_TITLE_AUTOINC_NEXT' => 'Auto Increment Next Value',
    'COLUMN_DISABLE_NUMBER_FORMAT' => 'Disable Format',
    'COLUMN_TITLE_ENABLE_RANGE_SEARCH' => 'Enable Range Search',
    'LBL_DROP_DOWN_LIST' => 'Drop Down List',
    'LBL_RADIO_FIELDS' => 'Radio Fields',
    'LBL_MULTI_SELECT_LIST' => 'Multi Select List',
    'COLUMN_TITLE_PRECISION' => 'Precision',
    'LBL_MODULE' => 'Modul',
    'LBL_RELATIONSHIP' => 'Relationship',
    'COLUMN_TITLE_MASS_UPDATE' => 'Masovno ažuriranje',
    'COLUMN_TITLE_IMPORTABLE' => 'Importable',
    'COLUMN_TITLE_DUPLICATE_MERGE' => 'Duplicate Merge',
    'LBL_LABEL' => 'Label',
    'LBL_DATA_TYPE' => 'Tip podatka',
    'LBL_DEFAULT_VALUE' => 'Zadana vrijednost',
    'ERR_RESERVED_FIELD_NAME' => "Reserved Keyword",
    'ERR_SELECT_FIELD_TYPE' => 'Please Select a Field Type',
    'ERR_FIELD_NAME_ALREADY_EXISTS' => 'Field Name already exists',
    'LBL_BTN_ADD' => 'Dodaj',
    'LBL_BTN_EDIT' => 'Uredi',
    'LBL_GENERATE_URL' => 'Generate URL',
    'LBL_CALCULATED' => 'Calculated Value',
    'LBL_LINK_TARGET' => 'Open Link In',
    'LBL_IMAGE_WIDTH' => 'Width',
    'LBL_IMAGE_HEIGHT' => 'Height',
    'LBL_IMAGE_BORDER' => 'Granica',
    'LBL_HELP' => 'Pomoć' /*for 508 compliance fix*/,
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

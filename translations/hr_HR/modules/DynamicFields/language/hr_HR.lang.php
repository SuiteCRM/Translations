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
    'COLUMN_TITLE_DEFAULT_VALUE' => 'Zadana veličina',
    'COLUMN_TITLE_FRAME_HEIGHT' => 'IFrame visina',
    'COLUMN_TITLE_HTML_CONTENT' => 'HTML',
    'COLUMN_TITLE_URL' => 'Zadani URL',
    'COLUMN_TITLE_AUDIT' => 'Audit',
    'COLUMN_TITLE_MIN_VALUE' => 'Min vrijednost',
    'COLUMN_TITLE_MAX_VALUE' => 'Maks vrijednost',
    'COLUMN_TITLE_LABEL_ROWS' => 'Redovi',
    'COLUMN_TITLE_LABEL_COLS' => 'Stupci',
    'COLUMN_TITLE_DISPLAYED_ITEM_COUNT' => '# prikazanih predmeta',
    'COLUMN_TITLE_AUTOINC_NEXT' => 'Automatski povećaj sljedeću vrijednost',
    'COLUMN_DISABLE_NUMBER_FORMAT' => 'Onemogući format',
    'COLUMN_TITLE_ENABLE_RANGE_SEARCH' => 'Omogući domet pretraživanja',
    'LBL_DROP_DOWN_LIST' => 'Padajuća lista',
    'LBL_RADIO_FIELDS' => 'Radio polja',
    'LBL_MULTI_SELECT_LIST' => 'Lista višestrukog odabira',
    'COLUMN_TITLE_PRECISION' => 'Precision',
    'LBL_MODULE' => 'Module',
    'LBL_RELATIONSHIP' => 'Veza',
    'COLUMN_TITLE_MASS_UPDATE' => 'Mass Update',
    'COLUMN_TITLE_IMPORTABLE' => 'Importable',
    'COLUMN_TITLE_DUPLICATE_MERGE' => 'Dupliciraj spajanje',
    'LBL_LABEL' => 'Label',
    'LBL_DATA_TYPE' => 'Data Type',
    'LBL_DEFAULT_VALUE' => 'Default Value',
    'ERR_RESERVED_FIELD_NAME' => "Rezervirana ključna riječ",
    'ERR_SELECT_FIELD_TYPE' => 'Molim odaberite tip polja',
    'ERR_FIELD_NAME_ALREADY_EXISTS' => 'Naziv polja već postoji',
    'LBL_BTN_ADD' => 'Add',
    'LBL_BTN_EDIT' => 'Edit',
    'LBL_GENERATE_URL' => 'Generiraj URL',
    'LBL_CALCULATED' => 'Izračunata vrijednost',
    'LBL_LINK_TARGET' => 'Otvori poveznicu u',
    'LBL_IMAGE_WIDTH' => 'Širina',
    'LBL_IMAGE_HEIGHT' => 'Visina',
    'LBL_IMAGE_BORDER' => 'Border',
    'LBL_HELP' => 'Help' /*for 508 compliance fix*/,
    'COLUMN_TITLE_INLINE_EDIT_TEXT' => 'Inline Edit',
    'COLUMN_TITLE_PARENT_ENUM' => 'Matični padajući izbornik',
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

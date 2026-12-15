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
    'LNK_NEW_CALL' => 'Suplanuoti skambutį',
    'LNK_NEW_MEETING' => 'Schedule Meeting',
    'LNK_NEW_TASK' => 'Create Task',
    'LNK_NEW_NOTE' => 'Create Note or Attachment',
    'LNK_NEW_EMAIL' => 'Archyvuoti laišką',
    'LNK_CALL_LIST' => 'Calls',
    'LNK_MEETING_LIST' => 'Meetings',
    'LNK_TASK_LIST' => 'Tasks',
    'LNK_NOTE_LIST' => 'Notes',
    'LBL_ADD_FIELD' => 'Pridėti lauką:',
    'LBL_SEARCH_FORM_TITLE' => 'Modulis paieškai',
    'COLUMN_TITLE_NAME' => 'Lauko pavadinimas',
    'COLUMN_TITLE_DISPLAY_LABEL' => 'Rodyti etiketę',
    'COLUMN_TITLE_LABEL_VALUE' => 'Reikšmė',
    'COLUMN_TITLE_LABEL' => 'Sisteminis pavadinimas',
    'COLUMN_TITLE_DATA_TYPE' => 'Duomenų tipas',
    'COLUMN_TITLE_MAX_SIZE' => 'Maksimalus dydis',
    'COLUMN_TITLE_HELP_TEXT' => 'Pagalbos tekstas',
    'COLUMN_TITLE_COMMENT_TEXT' => 'Komentarai',
    'COLUMN_TITLE_REQUIRED_OPTION' => 'Privalomas laukas',
    'COLUMN_TITLE_DEFAULT_VALUE' => 'Numatyta reikšmė',
    'COLUMN_TITLE_FRAME_HEIGHT' => 'IFrame aukštis',
    'COLUMN_TITLE_HTML_CONTENT' => 'HTML',
    'COLUMN_TITLE_URL' => 'Numatytas adresas',
    'COLUMN_TITLE_AUDIT' => 'Audit',
    'COLUMN_TITLE_MIN_VALUE' => 'Minimali reikšmė',
    'COLUMN_TITLE_MAX_VALUE' => 'Maksimali reikšmė',
    'COLUMN_TITLE_LABEL_ROWS' => 'Eilutės',
    'COLUMN_TITLE_LABEL_COLS' => 'Stulpeliai',
    'COLUMN_TITLE_DISPLAYED_ITEM_COUNT' => '# įrašų rodoma',
    'COLUMN_TITLE_AUTOINC_NEXT' => 'Automatiškai auganti reikšmė',
    'COLUMN_DISABLE_NUMBER_FORMAT' => 'Neaktyvus formatas',
    'COLUMN_TITLE_ENABLE_RANGE_SEARCH' => 'Įjungti paiešką su intervalais',
    'LBL_DROP_DOWN_LIST' => 'Iššokantis sąrašas',
    'LBL_RADIO_FIELDS' => 'Perjungiami laukai',
    'LBL_MULTI_SELECT_LIST' => 'Daugiamatis sąrašas',
    'COLUMN_TITLE_PRECISION' => 'Tikslumas',
    'LBL_MODULE' => 'Module',
    'LBL_RELATIONSHIP' => 'Relationship',
    'COLUMN_TITLE_MASS_UPDATE' => 'Mass Update',
    'COLUMN_TITLE_IMPORTABLE' => 'Importuojamas',
    'COLUMN_TITLE_DUPLICATE_MERGE' => 'Dublikatų apjungimas',
    'LBL_LABEL' => 'Etiketė',
    'LBL_DATA_TYPE' => 'Data Type',
    'LBL_DEFAULT_VALUE' => 'Default Value',
    'ERR_RESERVED_FIELD_NAME' => "Rezervuotas raktažodis",
    'ERR_SELECT_FIELD_TYPE' => 'Pasirinkite lauko tipą',
    'ERR_FIELD_NAME_ALREADY_EXISTS' => 'Toks lauko pavadinimas jau egzistuoja',
    'LBL_BTN_ADD' => 'Įdėti',
    'LBL_BTN_EDIT' => 'Redaguoti',
    'LBL_GENERATE_URL' => 'Generuoti adresą',
    'LBL_CALCULATED' => 'Apskaičiuota reikšmė',
    'LBL_LINK_TARGET' => 'Atidaryti nuorodą',
    'LBL_IMAGE_WIDTH' => 'Plotis',
    'LBL_IMAGE_HEIGHT' => 'Aukštis',
    'LBL_IMAGE_BORDER' => 'Border',
    'LBL_HELP' => 'Help' /*for 508 compliance fix*/,
    'COLUMN_TITLE_INLINE_EDIT_TEXT' => 'Inline redagavimas',
    'COLUMN_TITLE_PARENT_ENUM' => 'Šaltinis išplečiamasis sąrašas',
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

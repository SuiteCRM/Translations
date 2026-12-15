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
    'LNK_NEW_CALL' => 'Logga samtal',
    'LNK_NEW_MEETING' => 'Schemalägg möte',
    'LNK_NEW_TASK' => 'Skapa uppgift',
    'LNK_NEW_NOTE' => 'Skapa anteckning eller bilaga',
    'LNK_NEW_EMAIL' => 'Arkivera e-post',
    'LNK_CALL_LIST' => 'Samtal',
    'LNK_MEETING_LIST' => 'Möten',
    'LNK_TASK_LIST' => 'Uppgifter',
    'LNK_NOTE_LIST' => 'Anteckningar',
    'LBL_ADD_FIELD' => 'Lägg till fält',
    'LBL_SEARCH_FORM_TITLE' => 'Sök moduler',
    'COLUMN_TITLE_NAME' => 'Fältnamn',
    'COLUMN_TITLE_DISPLAY_LABEL' => 'Visa etikett',
    'COLUMN_TITLE_LABEL_VALUE' => 'Label värde',
    'COLUMN_TITLE_LABEL' => 'Systemetikett',
    'COLUMN_TITLE_DATA_TYPE' => 'Data typ',
    'COLUMN_TITLE_MAX_SIZE' => 'Max storlek',
    'COLUMN_TITLE_HELP_TEXT' => 'Hjälptext',
    'COLUMN_TITLE_COMMENT_TEXT' => 'Kommentars text',
    'COLUMN_TITLE_REQUIRED_OPTION' => 'Obligatoriskt fält',
    'COLUMN_TITLE_DEFAULT_VALUE' => 'Standardvärde',
    'COLUMN_TITLE_FRAME_HEIGHT' => 'IFrame höjd',
    'COLUMN_TITLE_HTML_CONTENT' => 'HTML',
    'COLUMN_TITLE_URL' => 'Standard URL',
    'COLUMN_TITLE_AUDIT' => 'Granskning',
    'COLUMN_TITLE_MIN_VALUE' => 'Min värde',
    'COLUMN_TITLE_MAX_VALUE' => 'Max värde',
    'COLUMN_TITLE_LABEL_ROWS' => 'Rader',
    'COLUMN_TITLE_LABEL_COLS' => 'Kolumner',
    'COLUMN_TITLE_DISPLAYED_ITEM_COUNT' => '# Poster visare',
    'COLUMN_TITLE_AUTOINC_NEXT' => 'Öka automatiskt till nästa värde',
    'COLUMN_DISABLE_NUMBER_FORMAT' => 'Inaktivera format',
    'COLUMN_TITLE_ENABLE_RANGE_SEARCH' => 'Aktivera intervallsökning',
    'LBL_DROP_DOWN_LIST' => 'Rullgardinsmeny',
    'LBL_RADIO_FIELDS' => 'Envalsknapp',
    'LBL_MULTI_SELECT_LIST' => 'Multiselekteringslista',
    'COLUMN_TITLE_PRECISION' => 'Precision',
    'LBL_MODULE' => 'Modul',
    'LBL_RELATIONSHIP' => 'Relationship',
    'COLUMN_TITLE_MASS_UPDATE' => 'Massuppdatering',
    'COLUMN_TITLE_IMPORTABLE' => 'Importerbar',
    'COLUMN_TITLE_DUPLICATE_MERGE' => 'Dublicera sammanfogning',
    'LBL_LABEL' => 'Etikett',
    'LBL_DATA_TYPE' => 'Datatyp',
    'LBL_DEFAULT_VALUE' => 'Standardvärde',
    'ERR_RESERVED_FIELD_NAME' => "Reserverat nyckelord",
    'ERR_SELECT_FIELD_TYPE' => 'Vänligen välj fält typ',
    'ERR_FIELD_NAME_ALREADY_EXISTS' => 'Fältnamn finns redan',
    'LBL_BTN_ADD' => 'Lägg till',
    'LBL_BTN_EDIT' => 'Redigera',
    'LBL_GENERATE_URL' => 'Generera URL',
    'LBL_CALCULATED' => 'Beräknad värde',
    'LBL_LINK_TARGET' => 'Öppna länk i',
    'LBL_IMAGE_WIDTH' => 'Bredd',
    'LBL_IMAGE_HEIGHT' => 'Höjd',
    'LBL_IMAGE_BORDER' => 'Kantlinje',
    'LBL_HELP' => 'Hjälp' /*for 508 compliance fix*/,
    'COLUMN_TITLE_INLINE_EDIT_TEXT' => 'Direktredigering',
    'COLUMN_TITLE_PARENT_ENUM' => 'Överordnad DropDown',
    'LBL_INSERT_FIELD' => 'Infoga fält',
    'LBL_UPLOAD_MAXSIZE' => 'Maximal storlek (i byte)',
    'LBL_STORAGE_TYPE' => 'Lagringstyp',
    'LBL_METADATA' => 'Metadata',
    'LBL_ALLOW_PREVIEW' => 'Tillåt förhandsvisning',
    'LBL_CREATE_THUMBNAIL' => 'Skapa miniatyrbild',
    'LBL_SHOW_THUMBNAIL' => 'Visa miniatyrbild',
    'LBL_THUMBNAIL_WIDTH' => 'Miniatyrbildsbredd',
    'LBL_THUMBNAIL_HEIGHT' => 'Miniatyrbildshöjd',
    'LBL_THUMBNAIL_CONFIG' => 'Konfiguration av miniatyrbild',
);

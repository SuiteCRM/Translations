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
    'LNK_NEW_CALL' => 'Anruf protokollieren',
    'LNK_NEW_MEETING' => 'Besprechung planen',
    'LNK_NEW_TASK' => 'Aufgabe erstellen',
    'LNK_NEW_NOTE' => 'Notiz oder Anhang erstellen',
    'LNK_NEW_EMAIL' => 'E-Mail archivieren',
    'LNK_CALL_LIST' => 'Anrufe',
    'LNK_MEETING_LIST' => 'Besprechungen',
    'LNK_TASK_LIST' => 'Aufgaben',
    'LNK_NOTE_LIST' => 'Notizen',
    'LBL_ADD_FIELD' => 'Feld hinzufügen:',
    'LBL_SEARCH_FORM_TITLE' => 'Modul suchen',
    'COLUMN_TITLE_NAME' => 'Feldname',
    'COLUMN_TITLE_DISPLAY_LABEL' => 'Anzeigebezeichnung',
    'COLUMN_TITLE_LABEL_VALUE' => 'Label Wert',
    'COLUMN_TITLE_LABEL' => 'Systembezeichnung',
    'COLUMN_TITLE_DATA_TYPE' => 'Datentyp',
    'COLUMN_TITLE_MAX_SIZE' => 'Max. Größe',
    'COLUMN_TITLE_HELP_TEXT' => 'Hilfe Text',
    'COLUMN_TITLE_COMMENT_TEXT' => 'Kommentar Text',
    'COLUMN_TITLE_REQUIRED_OPTION' => 'Benötigtes Feld',
    'COLUMN_TITLE_DEFAULT_VALUE' => 'Standardwert',
    'COLUMN_TITLE_FRAME_HEIGHT' => 'IFrame-Höhe',
    'COLUMN_TITLE_HTML_CONTENT' => 'HTML',
    'COLUMN_TITLE_URL' => 'Standard URL',
    'COLUMN_TITLE_AUDIT' => 'Audit',
    'COLUMN_TITLE_MIN_VALUE' => 'Min. Wert',
    'COLUMN_TITLE_MAX_VALUE' => 'Max. Wert',
    'COLUMN_TITLE_LABEL_ROWS' => 'Zeilen',
    'COLUMN_TITLE_LABEL_COLS' => 'Spalten',
    'COLUMN_TITLE_DISPLAYED_ITEM_COUNT' => '# Elemente angezeigt',
    'COLUMN_TITLE_AUTOINC_NEXT' => 'Nächsten Wert automatisch hochzählen',
    'COLUMN_DISABLE_NUMBER_FORMAT' => 'Format deaktivieren',
    'COLUMN_TITLE_ENABLE_RANGE_SEARCH' => 'Von Bis Suche aktivieren',
    'LBL_DROP_DOWN_LIST' => 'Auswahlmenü',
    'LBL_RADIO_FIELDS' => 'Radio Felder',
    'LBL_MULTI_SELECT_LIST' => 'Mehrfach Auswahlliste',
    'COLUMN_TITLE_PRECISION' => 'Genauigkeit',
    'LBL_MODULE' => 'Modul',
    'LBL_RELATIONSHIP' => 'Beziehung',
    'COLUMN_TITLE_MASS_UPDATE' => 'Massenaktualisierung',
    'COLUMN_TITLE_IMPORTABLE' => 'Importierbar',
    'COLUMN_TITLE_DUPLICATE_MERGE' => 'Kopien zusammenführen',
    'LBL_LABEL' => 'Bezeichnung',
    'LBL_DATA_TYPE' => 'Datentyp',
    'LBL_DEFAULT_VALUE' => 'Standardwert',
    'ERR_RESERVED_FIELD_NAME' => "Reservierter Schlüsselbegriff",
    'ERR_SELECT_FIELD_TYPE' => 'Bitte einen Feldtyp auswählen',
    'ERR_FIELD_NAME_ALREADY_EXISTS' => 'Der Feldname existiert bereits',
    'LBL_BTN_ADD' => 'Hinzufügen',
    'LBL_BTN_EDIT' => 'Bearbeiten',
    'LBL_GENERATE_URL' => 'URL erzeugen',
    'LBL_CALCULATED' => 'Berechneter Wert',
    'LBL_LINK_TARGET' => 'Link öffnen In',
    'LBL_IMAGE_WIDTH' => 'Breite',
    'LBL_IMAGE_HEIGHT' => 'Höhe',
    'LBL_IMAGE_BORDER' => 'Rahmen',
    'LBL_HELP' => 'Hilfe' /*for 508 compliance fix*/,
    'COLUMN_TITLE_INLINE_EDIT_TEXT' => 'Inline-Edit',
    'COLUMN_TITLE_PARENT_ENUM' => 'Übergeordnetes Auswahlmenü',
    'LBL_INSERT_FIELD' => 'Feld einfügen',
    'LBL_UPLOAD_MAXSIZE' => 'Maximale Größe (in Bytes)',
    'LBL_STORAGE_TYPE' => 'Speichertyp',
    'LBL_METADATA' => 'Metadaten',
    'LBL_ALLOW_PREVIEW' => 'Vorschau zulassen',
    'LBL_CREATE_THUMBNAIL' => 'Vorschaubild erstellen',
    'LBL_SHOW_THUMBNAIL' => 'Vorschaubild anzeigen',
    'LBL_THUMBNAIL_WIDTH' => 'Breite des Vorschaubilds',
    'LBL_THUMBNAIL_HEIGHT' => 'Höhe des Vorschaubilds',
    'LBL_THUMBNAIL_CONFIG' => 'Konfiguration des Vorschaubilds',
);

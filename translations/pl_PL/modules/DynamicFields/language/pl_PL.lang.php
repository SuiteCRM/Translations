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
    'LNK_NEW_CALL' => 'Utwórz Rozmowę telefoniczną',
    'LNK_NEW_MEETING' => 'Zaplanuj spotkanie',
    'LNK_NEW_TASK' => 'Utwórz zadanie',
    'LNK_NEW_NOTE' => 'Utwórz notatkę lub załącznik',
    'LNK_NEW_EMAIL' => 'Archiwum email',
    'LNK_CALL_LIST' => 'Rozmowy telefoniczne',
    'LNK_MEETING_LIST' => 'Spotkania',
    'LNK_TASK_LIST' => 'Zadania',
    'LNK_NOTE_LIST' => 'Notatki',
    'LBL_ADD_FIELD' => 'Dodaj pole:',
    'LBL_SEARCH_FORM_TITLE' => 'Wyszukiwanie modułu',
    'COLUMN_TITLE_NAME' => 'Nazwa pola',
    'COLUMN_TITLE_DISPLAY_LABEL' => 'Pokaż etykietę',
    'COLUMN_TITLE_LABEL_VALUE' => 'Wartość etykiety',
    'COLUMN_TITLE_LABEL' => 'Nazwa systemowa',
    'COLUMN_TITLE_DATA_TYPE' => 'Typ danych',
    'COLUMN_TITLE_MAX_SIZE' => 'Rozmiar maksymalny',
    'COLUMN_TITLE_HELP_TEXT' => 'Tekst pomocy',
    'COLUMN_TITLE_COMMENT_TEXT' => 'Tekst Komentarza',
    'COLUMN_TITLE_REQUIRED_OPTION' => 'Pole obowiązkowe',
    'COLUMN_TITLE_DEFAULT_VALUE' => 'Wartość domyślna',
    'COLUMN_TITLE_FRAME_HEIGHT' => 'Wysokość ramki IFrame',
    'COLUMN_TITLE_HTML_CONTENT' => 'HTML',
    'COLUMN_TITLE_URL' => 'Domyślny adres URL',
    'COLUMN_TITLE_AUDIT' => 'Historia modyfikacji',
    'COLUMN_TITLE_MIN_VALUE' => 'Wartość minimalna',
    'COLUMN_TITLE_MAX_VALUE' => 'Wartość maksymalna',
    'COLUMN_TITLE_LABEL_ROWS' => 'Wiersze',
    'COLUMN_TITLE_LABEL_COLS' => 'Kolumny',
    'COLUMN_TITLE_DISPLAYED_ITEM_COUNT' => '# Elementów wyświetlono',
    'COLUMN_TITLE_AUTOINC_NEXT' => 'Automatyczne Zwiększa Następną wartość ',
    'COLUMN_DISABLE_NUMBER_FORMAT' => 'Wyłącz format',
    'COLUMN_TITLE_ENABLE_RANGE_SEARCH' => 'Włącz przedział wyszukiwania',
    'LBL_DROP_DOWN_LIST' => 'Lista wyboru',
    'LBL_RADIO_FIELDS' => 'Przyciski typu radio',
    'LBL_MULTI_SELECT_LIST' => 'Lista wielokrotnego wyboru',
    'COLUMN_TITLE_PRECISION' => 'Precyzja',
    'LBL_MODULE' => 'Moduł',
    'LBL_RELATIONSHIP' => 'Zależności',
    'COLUMN_TITLE_MASS_UPDATE' => 'Aktualizacja masowa',
    'COLUMN_TITLE_IMPORTABLE' => 'Importowalne',
    'COLUMN_TITLE_DUPLICATE_MERGE' => 'Scal duplikaty',
    'LBL_LABEL' => 'Etykieta',
    'LBL_DATA_TYPE' => 'Typ danych',
    'LBL_DEFAULT_VALUE' => 'Wartość domyślna',
    'ERR_RESERVED_FIELD_NAME' => "Zarezerwowane słowa kluczowe",
    'ERR_SELECT_FIELD_TYPE' => 'Wybierz typ pola',
    'ERR_FIELD_NAME_ALREADY_EXISTS' => 'Pole już istnieje',
    'LBL_BTN_ADD' => 'Dodaj',
    'LBL_BTN_EDIT' => 'Edytuj',
    'LBL_GENERATE_URL' => 'Generowanie URL',
    'LBL_CALCULATED' => 'Obliczona wartość',
    'LBL_LINK_TARGET' => 'Otwórz link w',
    'LBL_IMAGE_WIDTH' => 'Szerokość',
    'LBL_IMAGE_HEIGHT' => 'Wysokość',
    'LBL_IMAGE_BORDER' => 'Obramowanie',
    'LBL_HELP' => 'Pomoc' /*for 508 compliance fix*/,
    'COLUMN_TITLE_INLINE_EDIT_TEXT' => 'Edycja poza widokiem edycji',
    'COLUMN_TITLE_PARENT_ENUM' => 'Macierzysta lista rozwijana',
    'LBL_INSERT_FIELD' => 'Dodaj pole',
    'LBL_UPLOAD_MAXSIZE' => 'Maksymalny rozmiar (w bajtach)',
    'LBL_STORAGE_TYPE' => 'Typ przechowywania',
    'LBL_METADATA' => 'Metadane',
    'LBL_ALLOW_PREVIEW' => 'Zezwól na podgląd',
    'LBL_CREATE_THUMBNAIL' => 'Utwórz miniaturę',
    'LBL_SHOW_THUMBNAIL' => 'Pokaż miniaturę',
    'LBL_THUMBNAIL_WIDTH' => 'Szerokość miniatury',
    'LBL_THUMBNAIL_HEIGHT' => 'Wysokość miniatury',
    'LBL_THUMBNAIL_CONFIG' => 'Konfiguracja miniatur',
);

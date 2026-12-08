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
    'LBL_EDIT_LAYOUT' => 'Edycja szablonu',
    'LBL_EDIT_FIELDS' => 'Edytuj Pola Osobiste',
    'LBL_SELECT_FILE' => 'Wybierz plik',
    'LBL_MODULE_TITLE' => 'Edytor modułów',
    'LBL_TOOLBOX' => 'Przybornik',
    'LBL_SUITE_FIELDS_STAGE' => 'SuiteCRM pola (kliknij elementy aby je dodać do obszaru tymczasowego)',
    'LBL_VIEW_SUITE_FIELDS' => 'Przeglądaj pola SuiteCRM',
    'LBL_FAILED_TO_SAVE' => 'Nie udało się zapisać',
    'LBL_CONFIRM_UNSAVE' => 'Wszystkie zmiany zostaną pominięte. Czy na pewno chcesz kontynuować?',
    'LBL_PUBLISHING' => 'Publikowanie...',
    'LBL_PUBLISHED' => 'Opublikowany',
    'LBL_FAILED_PUBLISHED' => 'Nie udało się opublikować',
    'LBL_DROP_HERE' => '[Upuść tutaj]',

//CUSTOM FIELDS
    'LBL_NAME' => 'Nazwa',
    'LBL_LABEL' => 'Etykieta',
    'LBL_MASS_UPDATE' => 'Aktualizacja masowa',
    'LBL_DEFAULT_VALUE' => 'Wartość domyślna',
    'LBL_REQUIRED' => 'Wymagane',
    'LBL_DATA_TYPE' => 'Typ',


    'LBL_HISTORY' => 'Historia',

//WIZARDS

//STUDIO WIZARD
    'LBL_SW_WELCOME' => '<h2>Witamy w Edytorze modułów!</h2><br> Co chciałbyś dziś zrobić?<br><b> Wybierz poniższe opcje.</b>',
    'LBL_SW_EDIT_MODULE' => 'Edytuj Moduł',
    'LBL_SW_EDIT_DROPDOWNS' => 'Edytuj Listy Drop-Down',
    'LBL_SW_EDIT_TABS' => 'Konfiguruj Zakładki',
    'LBL_SW_RENAME_TABS' => 'Zmień Nazwy Zakładek',
    'LBL_SW_EDIT_GROUPTABS' => 'Konfiguruj Zakładki Grupowe ',
    'LBL_SW_EDIT_PORTAL' => 'Edytuj Portal',
    'LBL_SW_REPAIR_CUSTOMFIELDS' => 'Napraw Pola Osobiste',
    'LBL_SW_MIGRATE_CUSTOMFIELDS' => 'Migruj pola niestandardowe',

// JS LABELS
    'LBL_REBUILD_JAVASCRIPT_LANG_DESC_SHORT' => 'Odbudowuje wersje javascript plików językowych',
    'LBL_REBUILD_JAVASCRIPT_LANG_DESC' => 'Usunięcie wersji javascript plików językowych spowoduje ich odbudowanie w razie potrzeby.',


//Manager Backups History
    'LBL_MB_DELETE' => 'Usuń',

//EDIT DROP DOWNS
    'LBL_ED_CREATE_DROPDOWN' => 'Utwórz Listę Drop Down',
    'LBL_DROPDOWN_NAME' => 'Nazwa Dropdown:',
    'LBL_DROPDOWN_LANGUAGE' => 'Język Dropdown:',
    'LBL_TABGROUP_LANGUAGE' => 'Język:',

//END WIZARDS

//DROP DOWN EDITOR
    'LBL_DD_DISPALYVALUE' => 'Wyświetl Wartość',
    'LBL_DD_DATABASEVALUE' => 'Wartości Bazy Danych',
    'LBL_DD_ALL' => 'Wszystkie',

//BUTTONS
    'LBL_BTN_SAVE' => 'Zapisz',
    'LBL_BTN_CANCEL' => 'Anuluj',
    'LBL_BTN_SAVEPUBLISH' => 'Zapisz & Publikuj',
    'LBL_BTN_HISTORY' => 'Historia',
    'LBL_BTN_ADDROWS' => 'Dodaj wiersze',
    'LBL_BTN_UNDO' => 'Cofnij',
    'LBL_BTN_REDO' => 'Przywróć',
    'LBL_BTN_ADDCUSTOMFIELD' => 'Dodaj pole niestandardowe',
    'LBL_BTN_TABINDEX' => 'Edytuj Tabbing Order',

//TABS
    'LBL_MODULES' => 'Moduł',
    'LBL_MODULE_NAME' => 'Administracja',
    'LBL_CONFIGURE_GROUP_TABS' => 'Konfiguracja filtrów menu modułów',
    'LBL_GROUP_TAB_WELCOME' => 'Poniższe filtry będą wyświetlane na liście Więcej w menu modułu aby użytkownicy mogli przeglądać grupy zakładek w menu. Przeciągnij i upuść moduły do i z filtrów. Uwaga: puste filtry nie będą wyświetlane w menu.',
    'LBL_RENAME_TAB_WELCOME' => 'Aby zmienić nazwę zakładki, kliknij na dowolną zakładkę, wyświetlisz jej zawartość w tabelce poniżej.',
    'LBL_DELETE_MODULE' => 'Usuń&nbsp;moduł&nbsp;<br />z&nbsp;filtra',
    'LBL_TAB_GROUP_LANGUAGE_HELP' => 'Wybierz dostępny język, edytuj etykiety grupy i kliknij Zapisz i Udostępnij, aby zastosować etykiety w wybranym języku.',
    'LBL_ADD_GROUP' => 'Dodaj Filtr',
    'LBL_NEW_GROUP' => 'Nowa Grupa',
    'LBL_RENAME_TABS' => 'Zmień nazwy modułów',

//ERRORS
    'ERROR_INVALID_KEY_VALUE' => "Błąd: Nieprawidłowa wartość klucza: [']",

//SUGAR PORTAL
    'LBL_SAVE' => 'Zapisz' /*for 508 compliance fix*/,
    'LBL_UNDO' => 'Cofnij' /*for 508 compliance fix*/,
    'LBL_REDO' => 'Przywróć' /*for 508 compliance fix*/,
    'LBL_INLINE' => 'W linii' /*for 508 compliance fix*/,
    'LBL_DELETE' => 'Usuń' /*for 508 compliance fix*/,
    'LBL_ADD_FIELD' => 'Dodaj pole' /*for 508 compliance fix*/,
    'LBL_MAXIMIZE' => 'Maksymalizuj' /*for 508 compliance fix*/,
    'LBL_MINIMIZE' => 'Minimalizuj' /*for 508 compliance fix*/,
    'LBL_PUBLISH' => 'Publikuj' /*for 508 compliance fix*/,
    'LBL_ADDROWS' => 'Dodaj wiersze' /*for 508 compliance fix*/,
    'LBL_ADDFIELD' => 'Dodaj pole' /*for 508 compliance fix*/,
    'LBL_EDIT' => 'Edytuj' /*for 508 compliance fix*/,

    'LBL_LANGUAGE_TOOLTIP' => 'Wybierz język do edycji.',
    'LBL_SINGULAR' => 'Pojedyncza Etykieta',
    'LBL_PLURAL' => 'Liczba mnoga dla etykiety',
    'LBL_RENAME_MOD_SAVE_HELP' => 'Kliknij <b>Zapisz</b> aby zatwierdzić zmiany.'

);

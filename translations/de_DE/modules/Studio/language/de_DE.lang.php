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
    'LBL_EDIT_LAYOUT' => 'Layout bearbeiten',
    'LBL_EDIT_FIELDS' => 'Benutzerdefinierte Felder bearbeiten',
    'LBL_SELECT_FILE' => 'Datei auswählen',
    'LBL_MODULE_TITLE' => 'Studio',
    'LBL_TOOLBOX' => 'Werkzeugkasten',
    'LBL_SUITE_FIELDS_STAGE' => 'SuiteCRM Felder (klicken Sie auf das Element um es zum Arbeitsbereich hinzuzufügen)',
    'LBL_VIEW_SUITE_FIELDS' => 'SuiteCRM Felder anzeigen',
    'LBL_FAILED_TO_SAVE' => 'Speichern fehlgeschlagen',
    'LBL_CONFIRM_UNSAVE' => 'Änderungen werden nicht gespeichert. Möchten Sie wirklich fortfahren?',
    'LBL_PUBLISHING' => 'Veröffentlichen ...',
    'LBL_PUBLISHED' => 'Veröffentlicht',
    'LBL_FAILED_PUBLISHED' => 'Veröffentlichen fehlgeschlagen',
    'LBL_DROP_HERE' => '[Hierher ziehen]',

//CUSTOM FIELDS
    'LBL_NAME' => 'Name',
    'LBL_LABEL' => 'Bezeichnung',
    'LBL_MASS_UPDATE' => 'Massenaktualisierung',
    'LBL_DEFAULT_VALUE' => 'Standardwert',
    'LBL_REQUIRED' => 'Erforderlich',
    'LBL_DATA_TYPE' => 'Typ',


    'LBL_HISTORY' => 'Verlauf',

//WIZARDS

//STUDIO WIZARD
    'LBL_SW_WELCOME' => '<h2>Willkommen im Studio!</h2><br> Was möchten Sie heute machen?<br><b> Bitte wählen Sie eine der folgenden Optionen.</b>',
    'LBL_SW_EDIT_MODULE' => 'Modul bearbeiten',
    'LBL_SW_EDIT_DROPDOWNS' => 'Auswahlmenüs bearbeiten',
    'LBL_SW_EDIT_TABS' => 'Konfigurieren Sie die Registerkarten',
    'LBL_SW_RENAME_TABS' => 'Reiter umbenennen',
    'LBL_SW_EDIT_GROUPTABS' => 'Gruppen-Reiter konfigurieren',
    'LBL_SW_EDIT_PORTAL' => 'Portal bearbeiten',
    'LBL_SW_REPAIR_CUSTOMFIELDS' => 'Benutzerdefinierte Felder reparieren',
    'LBL_SW_MIGRATE_CUSTOMFIELDS' => 'Benutzerdefinierte Felder migrieren',

// JS LABELS
    'LBL_REBUILD_JAVASCRIPT_LANG_DESC_SHORT' => 'Erstellt JavaScript-Versionen der Sprachdateien neu',
    'LBL_REBUILD_JAVASCRIPT_LANG_DESC' => 'Die JavaScript-Versionen der Sprachdateien werden entfernt und bei Bedarf neu erstellt.',


//Manager Backups History
    'LBL_MB_DELETE' => 'Löschen',

//EDIT DROP DOWNS
    'LBL_ED_CREATE_DROPDOWN' => 'Auswahlmenü erstellen',
    'LBL_DROPDOWN_NAME' => 'Auswahlmenü Name:',
    'LBL_DROPDOWN_LANGUAGE' => 'Auswahlmenü Sprache:',
    'LBL_TABGROUP_LANGUAGE' => 'Sprache:',

//END WIZARDS

//DROP DOWN EDITOR
    'LBL_DD_DISPALYVALUE' => 'Wert anzeigen',
    'LBL_DD_DATABASEVALUE' => 'Datenbankwert',
    'LBL_DD_ALL' => 'Alle',

//BUTTONS
    'LBL_BTN_SAVE' => 'Speichern',
    'LBL_BTN_CANCEL' => 'Abbrechen',
    'LBL_BTN_SAVEPUBLISH' => 'Speichern & Veröffentlichen',
    'LBL_BTN_HISTORY' => 'Verlauf',
    'LBL_BTN_ADDROWS' => 'Zeilen hinzufügen',
    'LBL_BTN_UNDO' => 'Rückgängig',
    'LBL_BTN_REDO' => 'Wiederholen',
    'LBL_BTN_ADDCUSTOMFIELD' => 'Benutzerdefiniertes Feld hinzufügen',
    'LBL_BTN_TABINDEX' => 'Reihenfolge der Reiter bearbeiten',

//TABS
    'LBL_MODULES' => 'Module',
    'LBL_MODULE_NAME' => 'Administration',
    'LBL_CONFIGURE_GROUP_TABS' => 'Modulmenü-Filter konfigurieren',
    'LBL_GROUP_TAB_WELCOME' => 'Die Filter unten werden in derWeitere" Liste im Modulmenü angezeigt. Ändern Sie diese über die Drag-and-Drop Funktion. Leere Filter werden nicht im Menü angezeigt."',
    'LBL_RENAME_TAB_WELCOME' => 'Auf eine Reiterbeschreibung in der Tabelle klicken, um den Reiter umzubenennen.',
    'LBL_DELETE_MODULE' => 'Modul&nbsp;entfernen<br />aus&nbsp;Filter',
    'LBL_TAB_GROUP_LANGUAGE_HELP' => 'Wählen Sie eine verfügbare Sprache, bearbeiten Sie die Anzeigenamen für die Gruppe und klicken Sie auf Speichern & Einspielen, um die Anzeigenamen in der gewählten Sprache anzuwenden.',
    'LBL_ADD_GROUP' => 'Filter hinzufügen',
    'LBL_NEW_GROUP' => 'Neue Gruppe',
    'LBL_RENAME_TABS' => 'Module umbenennen',

//ERRORS
    'ERROR_INVALID_KEY_VALUE' => "Fehler: Ungültiger Schlüsselwert: [']",

//SUGAR PORTAL
    'LBL_SAVE' => 'Speichern' /*for 508 compliance fix*/,
    'LBL_UNDO' => 'Rückgängig' /*for 508 compliance fix*/,
    'LBL_REDO' => 'Wiederholen' /*for 508 compliance fix*/,
    'LBL_INLINE' => 'Inline' /*for 508 compliance fix*/,
    'LBL_DELETE' => 'Löschen' /*for 508 compliance fix*/,
    'LBL_ADD_FIELD' => 'Feld hinzufügen' /*for 508 compliance fix*/,
    'LBL_MAXIMIZE' => 'Maximieren' /*for 508 compliance fix*/,
    'LBL_MINIMIZE' => 'Minimieren' /*for 508 compliance fix*/,
    'LBL_PUBLISH' => 'Publizieren' /*for 508 compliance fix*/,
    'LBL_ADDROWS' => 'Zeilen hinzufügen' /*for 508 compliance fix*/,
    'LBL_ADDFIELD' => 'Feld hinzufügen' /*for 508 compliance fix*/,
    'LBL_EDIT' => 'Bearbeiten' /*for 508 compliance fix*/,

    'LBL_LANGUAGE_TOOLTIP' => 'Zu bearbeitende Sprache auswählen.',
    'LBL_SINGULAR' => 'Bezeichnung Einzahl',
    'LBL_PLURAL' => 'Bezeichnung Mehrzahl',
    'LBL_RENAME_MOD_SAVE_HELP' => 'Klicken Sie auf <b>Speichern,</b> um die Änderungen zu speichern.'

);

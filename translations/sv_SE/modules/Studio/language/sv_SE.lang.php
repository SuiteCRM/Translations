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
    'LBL_EDIT_LAYOUT' => 'Redigera layout',
    'LBL_EDIT_FIELDS' => 'Redigera anpassade fält',
    'LBL_SELECT_FILE' => 'Välj fil',
    'LBL_MODULE_TITLE' => 'Studio',
    'LBL_TOOLBOX' => 'Verktygslåda',
    'LBL_SUITE_FIELDS_STAGE' => 'SuiteCRM fält (klicka på objekt för att lägga till dem i mellanlagringsområdet)',
    'LBL_VIEW_SUITE_FIELDS' => 'Visa SuiteCRM fält',
    'LBL_FAILED_TO_SAVE' => 'Det gick inte att spara',
    'LBL_CONFIRM_UNSAVE' => 'Alla ändringar sparas inte. Är du säker på att du vill fortsätta?',
    'LBL_PUBLISHING' => 'Publicerar…',
    'LBL_PUBLISHED' => 'Publicerad',
    'LBL_FAILED_PUBLISHED' => 'Det gick inte att publicera',
    'LBL_DROP_HERE' => '[Släpp här]',

//CUSTOM FIELDS
    'LBL_NAME' => 'Namn',
    'LBL_LABEL' => 'Etikett',
    'LBL_MASS_UPDATE' => 'Massuppdatering',
    'LBL_DEFAULT_VALUE' => 'Standardvärde',
    'LBL_REQUIRED' => 'Obligatoriskt',
    'LBL_DATA_TYPE' => 'Typ',


    'LBL_HISTORY' => 'Historik',

//WIZARDS

//STUDIO WIZARD
    'LBL_SW_WELCOME' => '<h2>Välkommen till Studio!</h2><br> Vad vill du göra i dag?<br><b> Välj ett av alternativen nedan.</b>',
    'LBL_SW_EDIT_MODULE' => 'Redigera en modul',
    'LBL_SW_EDIT_DROPDOWNS' => 'Redigera listrutor',
    'LBL_SW_EDIT_TABS' => 'Konfigurera flikar',
    'LBL_SW_RENAME_TABS' => 'Byt namn på flikar',
    'LBL_SW_EDIT_GROUPTABS' => 'Konfigurera gruppflikar',
    'LBL_SW_EDIT_PORTAL' => 'Redigera portal',
    'LBL_SW_REPAIR_CUSTOMFIELDS' => 'Reparera anpassade fält',
    'LBL_SW_MIGRATE_CUSTOMFIELDS' => 'Migrera anpassade fält',

// JS LABELS
    'LBL_REBUILD_JAVASCRIPT_LANG_DESC_SHORT' => 'Bygger om JavaScript versioner av språkfiler',
    'LBL_REBUILD_JAVASCRIPT_LANG_DESC' => 'Tar bort JavaScript versioner av språkfiler och bygger om dem vid behov.',


//Manager Backups History
    'LBL_MB_DELETE' => 'Ta bort',

//EDIT DROP DOWNS
    'LBL_ED_CREATE_DROPDOWN' => 'Skapa en listruta',
    'LBL_DROPDOWN_NAME' => 'Listrutans namn:',
    'LBL_DROPDOWN_LANGUAGE' => 'Listrutans språk:',
    'LBL_TABGROUP_LANGUAGE' => 'Språk:',

//END WIZARDS

//DROP DOWN EDITOR
    'LBL_DD_DISPALYVALUE' => 'Visningsvärde',
    'LBL_DD_DATABASEVALUE' => 'Databasvärde',
    'LBL_DD_ALL' => 'Alla',

//BUTTONS
    'LBL_BTN_SAVE' => 'Spara',
    'LBL_BTN_CANCEL' => 'Avbryt',
    'LBL_BTN_SAVEPUBLISH' => 'Spara och driftsätt',
    'LBL_BTN_HISTORY' => 'Historik',
    'LBL_BTN_ADDROWS' => 'Lägg till rader',
    'LBL_BTN_UNDO' => 'Ångra',
    'LBL_BTN_REDO' => 'Gör om',
    'LBL_BTN_ADDCUSTOMFIELD' => 'Lägg till anpassat fält',
    'LBL_BTN_TABINDEX' => 'Redigera tabbordning',

//TABS
    'LBL_MODULES' => 'Moduler',
    'LBL_MODULE_NAME' => 'Administration',
    'LBL_CONFIGURE_GROUP_TABS' => 'Konfigurera modulmenyfilter',
    'LBL_GROUP_TAB_WELCOME' => 'Filtren nedan visas i merlistan i modulmenyn så att användare kan visa grupper av moduler i menyn. Dra och släpp moduler till och från filtren. Observera: tomma filter visas inte i menyn.',
    'LBL_RENAME_TAB_WELCOME' => 'Klicka på en fliks visningsvärde i tabellen nedan för att byta namn på fliken.',
    'LBL_DELETE_MODULE' => 'Ta bort&nbsp;modul<br />från&nbsp;filter',
    'LBL_TAB_GROUP_LANGUAGE_HELP' => 'Välj ett tillgängligt språk, redigera gruppetiketterna och klicka på Spara och driftsätt för att använda etiketterna för det valda språket.',
    'LBL_ADD_GROUP' => 'Lägg till filter',
    'LBL_NEW_GROUP' => 'Ny grupp',
    'LBL_RENAME_TABS' => 'Byt namn på moduler',

//ERRORS
    'ERROR_INVALID_KEY_VALUE' => "Fel: Ogiltigt nyckelvärde: [']",

//SUGAR PORTAL
    'LBL_SAVE' => 'Spara' /*for 508 compliance fix*/,
    'LBL_UNDO' => 'Ångra' /*for 508 compliance fix*/,
    'LBL_REDO' => 'Gör om' /*for 508 compliance fix*/,
    'LBL_INLINE' => 'Inbäddad' /*for 508 compliance fix*/,
    'LBL_DELETE' => 'Ta bort' /*for 508 compliance fix*/,
    'LBL_ADD_FIELD' => 'Lägg till fält' /*for 508 compliance fix*/,
    'LBL_MAXIMIZE' => 'Maximera' /*for 508 compliance fix*/,
    'LBL_MINIMIZE' => 'Minimera' /*for 508 compliance fix*/,
    'LBL_PUBLISH' => 'Publicera' /*for 508 compliance fix*/,
    'LBL_ADDROWS' => 'Lägg till rader' /*for 508 compliance fix*/,
    'LBL_ADDFIELD' => 'Lägg till fält' /*for 508 compliance fix*/,
    'LBL_EDIT' => 'Redigera' /*for 508 compliance fix*/,

    'LBL_LANGUAGE_TOOLTIP' => 'Välj språket som ska redigeras.',
    'LBL_SINGULAR' => 'Etikett i singular',
    'LBL_PLURAL' => 'Etikett i plural',
    'LBL_RENAME_MOD_SAVE_HELP' => 'Klicka på <b>Spara</b> för att tillämpa ändringarna.'

);

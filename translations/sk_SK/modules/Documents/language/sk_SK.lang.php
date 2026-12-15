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
    //module
    'LBL_MODULE_NAME' => 'Dokumenty',
    'LBL_MODULE_TITLE' => 'Dokumenty',
    'LNK_NEW_DOCUMENT' => 'Vytvoriť dokument',
    'LNK_DOCUMENT_LIST' => 'Zobraziť dokumenty',
    'LBL_DOC_REV_HEADER' => 'Revízie dokumentov',
    'LBL_NEW_REVISION' => 'Add Revision',
    'LBL_FILENAME_REVISION_HINT' => 'Remove and replace this file to create a new revision.',
    'LBL_SEARCH_FORM_TITLE' => 'Vyhľadávanie dokumentov',
    //vardef labels
    'LBL_NAME' => 'Názov dokumentu',
    'LBL_DESCRIPTION' => 'Popis:',
    'LBL_CATEGORY' => 'Kategória',
    'LBL_SUBCATEGORY' => 'Pod kategória',
    'LBL_STATUS' => 'Stav:',
    'LBL_CREATED_BY' => 'Vytvoril',
    'LBL_DATE_ENTERED' => 'Dátum vytvorenia',
    'LBL_DATE_MODIFIED' => 'Dátum úpravy',
    'LBL_DELETED' => 'Vymazaný',
    'LBL_MODIFIED' => 'Zmenil ID',
    'LBL_MODIFIED_USER' => 'Zmenené podľa',
    'LBL_CREATED' => 'Vytvoril',
    'LBL_REVISIONS' => 'Revízie',
    'LBL_RELATED_DOCUMENT_ID' => 'Súvisiace ID dokumentu',
    'LBL_RELATED_DOCUMENT_REVISION_ID' => 'Dokumenty súvisiace s revíziou ID',
    'LBL_IS_TEMPLATE' => 'Je šablóna',
    'LBL_TEMPLATE_TYPE' => 'Typ dokumentu:',
    'LBL_ASSIGNED_TO_NAME' => 'Pridelený k',
    'LBL_REVISION_NAME' => 'Číslo revízie',
    'LBL_MIME' => 'Typ MIME',
    'LBL_REVISION' => 'Revízia',
    'LBL_DOCUMENT' => 'Súvisiaci dokument',
    'LBL_LATEST_REVISION' => 'Posledná revízia',
    'LBL_CHANGE_LOG' => 'Záznam zmien',
    'LBL_ACTIVE_DATE' => 'Dátum zverejnenia',
    'LBL_EXPIRATION_DATE' => 'Dátum expirácie',
    'LBL_FILE_EXTENSION' => 'Prípona súboru',
    'LBL_LAST_REV_MIME_TYPE' => 'Posledná revízia typu MIME',
    'LBL_CAT_OR_SUBCAT_UNSPEC' => 'Nešpecifikované',
    'LBL_HOMEPAGE_TITLE' => 'Moje dokumenty',
    //quick search
    'LBL_NEW_FORM_TITLE' => 'Nový dokument',
    //document edit and detail view
    'LBL_DOC_NAME' => 'Názov dokumentu:',
    'LBL_FILENAME' => 'Príloha:',
    'LBL_LIST_FILENAME' => 'Súbor:',
    'LBL_DOC_VERSION' => 'Revízia:',
    'LBL_FILE_UPLOAD' => 'Súbor:',

    'LBL_CATEGORY_VALUE' => 'Kategória:',
    'LBL_LIST_CATEGORY' => 'Kategória',
    'LBL_SUBCATEGORY_VALUE' => 'Pod kategória:',
    'LBL_DOC_STATUS' => 'Stav:',
    'LBL_LAST_REV_CREATOR' => 'Revidoval:',
    'LBL_LASTEST_REVISION_NAME' => 'Názov poslednej revízie:',
    'LBL_SELECTED_REVISION_NAME' => 'Vybraný názov revízie:',
    'LBL_CONTRACT_STATUS' => 'Stav kontraktu',
    'LBL_CONTRACT_NAME' => 'Názov Kontraktu:',
    'LBL_DET_RELATED_DOCUMENT' => 'Viazaný dokument:',
    'LBL_DET_RELATED_DOCUMENT_VERSION' => "Revízia viazaného dokumentu:",
    'LBL_DET_IS_TEMPLATE' => 'Šablóna? :',
    'LBL_DET_TEMPLATE_TYPE' => 'Typ dokumentu:',
    'LBL_DOC_DESCRIPTION' => 'Popis:',
    'LBL_DOC_ACTIVE_DATE' => 'Dátum zverejnenia:',
    'LBL_DOC_EXP_DATE' => 'Dátum expirácie:',

    //document list view.
    'LBL_LIST_FORM_TITLE' => 'Zoznam dokumentov',
    'LBL_LIST_DOCUMENT' => 'Dokumenty',
    'LBL_LIST_SUBCATEGORY' => 'Pod kategória',
    'LBL_LIST_REVISION' => 'Revízia',
    'LBL_LIST_LAST_REV_CREATOR' => 'Zverejnil:',
    'LBL_LIST_LAST_REV_DATE' => 'Dátum revízie',
    'LBL_LIST_VIEW_DOCUMENT' => 'Zobraziť',
    'LBL_LIST_ACTIVE_DATE' => 'Dátum zverejnenia',
    'LBL_LIST_EXP_DATE' => 'Dátum expirácie',
    'LBL_LIST_STATUS' => 'Stav',
    'LBL_LINKED_ID' => 'linkové ID',
    'LBL_SELECTED_REVISION_ID' => 'Vybrané ID revízie',
    'LBL_LATEST_REVISION_ID' => 'ID poslednej revízie',
    'LBL_SELECTED_REVISION_FILENAME' => 'Názov súboru vybranej revízie',
    'LBL_FILE_URL' => 'Súbor URL',

    //document search form.
    'LBL_SF_CATEGORY' => 'Kategória:',
    'LBL_SF_SUBCATEGORY' => 'Pod kategórie:',

    'DEF_CREATE_LOG' => 'Dokument vytvorený',

    //error messages
    'ERR_DOC_NAME' => 'Názov dokumentu',
    'ERR_DOC_ACTIVE_DATE' => 'Dátum zverejnenia',
    'ERR_FILENAME' => 'Názov súboru',
    'ERR_DOC_VERSION' => 'Verzia dokumentu',
    'ERR_DELETE_CONFIRM' => 'Chcete vymazať túto revíziu dokumentu?',
    'ERR_DELETE_LATEST_VERSION' => 'Nemáte oprávnenia k výmazu poslednej revízie dokumentu.',
    'LNK_NEW_MAIL_MERGE' => 'Hromadná korešpondencia',
    'ERR_MISSING_FILE' => 'Tento dokument neobsahue súbor, pravdepodbne z dôvodu chyby pri nahrávaní. Prosím opakujte odoslanie súboru alebo sa obráťte na správcu systému.',

    //sub-panel vardefs.
    'LBL_LIST_DOCUMENT_NAME' => 'Názov',
    'LBL_LIST_IS_TEMPLATE' => 'Šablóna?',
    'LBL_LIST_TEMPLATE_TYPE' => 'Typ dokumentu',
    'LBL_LAST_REV_CREATE_DATE' => 'Dátum vytvorenia poslednej revízie',
    'LBL_CONTRACTS' => 'Zmluvy',
    'LBL_CREATED_USER' => 'Vytvorené užívateľom',
    'LBL_DOCUMENT_INFORMATION' => 'OVERVIEW', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_DOC_ID' => 'ID zdroja dokumentu',
    'LBL_DOC_TYPE' => 'Zdroj',
    'LBL_DOC_TYPE_POPUP' => 'Vyberte zdroj, cez ktorý bude tento dokument nahraný<br />a z ktorého bude k dispozícii.',
    'LBL_DOC_URL' => 'URL zdroja dokumentu',
    'LBL_SEARCH_EXTERNAL_DOCUMENT' => 'Názov súboru',
    'LBL_EXTERNAL_DOCUMENT_NOTE' => 'Prvých 20 naposledy zmenených súborov je zobrazených v zostupnom poradí v zozname nižšie. Pomocou vyhľadávania, aby sa našli ďalšie súbory.',
    'LBL_LIST_EXT_DOCUMENT_NAME' => 'Názov súboru',
    'ERR_INVALID_EXTERNAL_API_ACCESS' => 'Užívateľ sa pokúsil o prístup k neplatnému externému rozhraniu API ({0})',
    'ERR_INVALID_EXTERNAL_API_LOGIN' => 'Prihlásiť sa nepodarilo pre externé rozhrania API ({0})',

    // Links around the world
    'LBL_ACCOUNTS_SUBPANEL_TITLE' => 'Firmy',
    'LBL_CONTACTS_SUBPANEL_TITLE' => 'Kontakty',
    'LBL_OPPORTUNITIES_SUBPANEL_TITLE' => 'Príležitosti',
    'LBL_CASES_SUBPANEL_TITLE' => 'Prípady',
    'LBL_BUGS_SUBPANEL_TITLE' => 'Chyby',
    'LBL_DOCUMENTS_SUBPANEL_TITLE' => 'Dokumenty',
    'LBL_LEADS_SUBPANEL_TITLE' => 'Iniciatívy',

    'LBL_AOS_CONTRACTS' => 'Zmluvy',

    'LBL_REV_LIST_REVISION' => 'Revízia:',
    'LBL_REV_LIST_ENTERED' => 'Dátum vytvorenia',
    'LBL_REV_LIST_CREATED' => 'Vytvoril',
    'LBL_REV_LIST_LOG' => 'Zmena protokolu',
    'LBL_REV_LIST_FILENAME' => 'Súbor',
);

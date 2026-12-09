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
    'LBL_MODULE_NAME' => 'Documenten',
    'LBL_MODULE_TITLE' => 'Documenten: Start',
    'LNK_NEW_DOCUMENT' => 'Nieuw document',
    'LNK_DOCUMENT_LIST' => 'Bekijk Documenten',
    'LBL_DOC_REV_HEADER' => 'Documentrevisies',
    'LBL_NEW_REVISION' => 'Voeg revisie toe',
    'LBL_FILENAME_REVISION_HINT' => 'Verwijder en vervang dit bestand om een nieuwe revisie te maken.',
    'LBL_SEARCH_FORM_TITLE' => 'Documenten zoeken',
    //vardef labels
    'LBL_NAME' => 'Documentnaam',
    'LBL_DESCRIPTION' => 'Omschrijving',
    'LBL_CATEGORY' => 'Categorie',
    'LBL_SUBCATEGORY' => 'Subcategorie',
    'LBL_STATUS' => 'Status',
    'LBL_CREATED_BY' => 'Aangemaakt door',
    'LBL_DATE_ENTERED' => 'Aangemaakt op',
    'LBL_DATE_MODIFIED' => 'Datum gewijzigd',
    'LBL_DELETED' => 'Verwijderd',
    'LBL_MODIFIED' => 'Gewijzigd door ID',
    'LBL_MODIFIED_USER' => 'Gewijzigd door',
    'LBL_CREATED' => 'Aangemaakt door',
    'LBL_REVISIONS' => 'Revisies',
    'LBL_RELATED_DOCUMENT_ID' => 'Gerelateerd document ID',
    'LBL_RELATED_DOCUMENT_REVISION_ID' => 'Gerelateerd document revisie ID',
    'LBL_IS_TEMPLATE' => 'Is een sjabloon',
    'LBL_TEMPLATE_TYPE' => 'Documenttype',
    'LBL_ASSIGNED_TO_NAME' => 'Toegewezen aan:',
    'LBL_REVISION_NAME' => 'Revisienummer',
    'LBL_MIME' => 'Mime type',
    'LBL_REVISION' => 'Revisie',
    'LBL_DOCUMENT' => 'Gerelateerd document',
    'LBL_LATEST_REVISION' => 'Laatste revisie',
    'LBL_CHANGE_LOG' => 'Logboek',
    'LBL_ACTIVE_DATE' => 'Publicatiedatum',
    'LBL_EXPIRATION_DATE' => 'Vervaldatum',
    'LBL_FILE_EXTENSION' => 'Bestandsextensie',
    'LBL_LAST_REV_MIME_TYPE' => 'Laatste wijziging MIME-type',
    'LBL_CAT_OR_SUBCAT_UNSPEC' => 'Niet opgegeven',
    'LBL_HOMEPAGE_TITLE' => 'Mijn documenten',
    //quick search
    'LBL_NEW_FORM_TITLE' => 'Nieuw document',
    //document edit and detail view
    'LBL_DOC_NAME' => 'Documentnaam:',
    'LBL_FILENAME' => 'Bestand:',
    'LBL_LIST_FILENAME' => 'Bestand:',
    'LBL_DOC_VERSION' => 'Revisie:',
    'LBL_FILE_UPLOAD' => 'Bestand:',

    'LBL_CATEGORY_VALUE' => 'Categorie:',
    'LBL_LIST_CATEGORY' => 'Categorie',
    'LBL_SUBCATEGORY_VALUE' => 'Subcategorie:',
    'LBL_DOC_STATUS' => 'Status:',
    'LBL_LAST_REV_CREATOR' => 'Revisie gemaakte door:',
    'LBL_LASTEST_REVISION_NAME' => 'Laatste revisie naam:',
    'LBL_SELECTED_REVISION_NAME' => 'Geselecteerde revisie naam:',
    'LBL_CONTRACT_STATUS' => 'Contractstatus:',
    'LBL_CONTRACT_NAME' => 'Contractnaam:',
    'LBL_DET_RELATED_DOCUMENT' => 'Gerelateerd document:',
    'LBL_DET_RELATED_DOCUMENT_VERSION' => "Gerelateerd document revisie:",
    'LBL_DET_IS_TEMPLATE' => 'Sjabloon:',
    'LBL_DET_TEMPLATE_TYPE' => 'Documenttype:',
    'LBL_DOC_DESCRIPTION' => 'Omschrijving:',
    'LBL_DOC_ACTIVE_DATE' => 'Publicatiedatum:',
    'LBL_DOC_EXP_DATE' => 'Vervaldatum:',

    //document list view.
    'LBL_LIST_FORM_TITLE' => 'Documentenlijst',
    'LBL_LIST_DOCUMENT' => 'Document',
    'LBL_LIST_SUBCATEGORY' => 'Subcategorie',
    'LBL_LIST_REVISION' => 'Revisie',
    'LBL_LIST_LAST_REV_CREATOR' => 'Gepubliceerd door',
    'LBL_LIST_LAST_REV_DATE' => 'Revisiedatum',
    'LBL_LIST_VIEW_DOCUMENT' => 'Bekijk',
    'LBL_LIST_ACTIVE_DATE' => 'Publicatiedatum',
    'LBL_LIST_EXP_DATE' => 'Vervaldatum',
    'LBL_LIST_STATUS' => 'Status',
    'LBL_LINKED_ID' => 'Verbonden id',
    'LBL_SELECTED_REVISION_ID' => 'Geselecteerde revisie id',
    'LBL_LATEST_REVISION_ID' => 'Laatste herziening id',
    'LBL_SELECTED_REVISION_FILENAME' => 'Geselecteerde revisie bestandsnaam',
    'LBL_FILE_URL' => 'Bestand url',

    //document search form.
    'LBL_SF_CATEGORY' => 'Categorie:',
    'LBL_SF_SUBCATEGORY' => 'Subcategorie:',

    'DEF_CREATE_LOG' => 'Document gemaakt',

    //error messages
    'ERR_DOC_NAME' => 'Documentnaam',
    'ERR_DOC_ACTIVE_DATE' => 'Publicatiedatum',
    'ERR_FILENAME' => 'Bestandsnaam',
    'ERR_DOC_VERSION' => 'Documentversie',
    'ERR_DELETE_CONFIRM' => 'Wilt u deze revisie van dit document verwijderen?',
    'ERR_DELETE_LATEST_VERSION' => 'Je hebt geen toestemming om de laatste revisie van een document te verwijderen.',
    'LNK_NEW_MAIL_MERGE' => 'Mail Samenvoegen',
    'ERR_MISSING_FILE' => 'Dit document mist een bestand, waarschijnlijk door een fout tijdens het uploaden.  Probeer het bestand nogmaals te uploaden of neem contact op met de beheerder.',

    //sub-panel vardefs.
    'LBL_LIST_DOCUMENT_NAME' => 'Naam',
    'LBL_LIST_IS_TEMPLATE' => 'Sjabloon?',
    'LBL_LIST_TEMPLATE_TYPE' => 'Documenttype',
    'LBL_LAST_REV_CREATE_DATE' => 'Laatste revisie gemaakt op',
    'LBL_CONTRACTS' => 'Contracten',
    'LBL_CREATED_USER' => 'Gebruiker aangemaakt',
    'LBL_DOCUMENT_INFORMATION' => 'OVERZICHT', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_DOC_ID' => 'Document bron ID',
    'LBL_DOC_TYPE' => 'Bron',
    'LBL_DOC_TYPE_POPUP' => 'Selecteer een bron waarop dit document wordt geüpload <br> en van waaruit het beschikbaar zal zijn.',
    'LBL_DOC_URL' => 'Document bron URL',
    'LBL_SEARCH_EXTERNAL_DOCUMENT' => 'Bestandsnaam',
    'LBL_EXTERNAL_DOCUMENT_NOTE' => 'De eerste 20 meest recent gewijzigde bestanden worden weergegeven in aflopende volgorde in de lijst hieronder. Gebruik de zoekfunctie om andere bestanden te vinden.',
    'LBL_LIST_EXT_DOCUMENT_NAME' => 'Bestandsnaam',
    'ERR_INVALID_EXTERNAL_API_ACCESS' => 'De login controle is mislukt voor API ({0})',
    'ERR_INVALID_EXTERNAL_API_LOGIN' => 'De login controle mislukt voor externe API ({0})',

    // Links around the world
    'LBL_ACCOUNTS_SUBPANEL_TITLE' => 'Organisaties',
    'LBL_CONTACTS_SUBPANEL_TITLE' => 'Contactpersonen',
    'LBL_OPPORTUNITIES_SUBPANEL_TITLE' => 'Kansen',
    'LBL_CASES_SUBPANEL_TITLE' => 'Verzoeken',
    'LBL_BUGS_SUBPANEL_TITLE' => 'Fouten',
    'LBL_DOCUMENTS_SUBPANEL_TITLE' => 'Documenten',
    'LBL_LEADS_SUBPANEL_TITLE' => 'Kansen',

    'LBL_AOS_CONTRACTS' => 'Contracten',

    'LBL_REV_LIST_REVISION' => 'Revisie',
    'LBL_REV_LIST_ENTERED' => 'Aangemaakt op',
    'LBL_REV_LIST_CREATED' => 'Aangemaakt door',
    'LBL_REV_LIST_LOG' => 'Logboek',
    'LBL_REV_LIST_FILENAME' => 'Bestand',
);

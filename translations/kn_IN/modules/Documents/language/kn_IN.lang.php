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
    'LBL_MODULE_NAME' => 'ದಾಸ್ತವೇಜುಗಳು',
    'LBL_MODULE_TITLE' => 'ದಾಸ್ತವೇಜು: ಮುಖಪುಟ',
    'LNK_NEW_DOCUMENT' => 'ದಾಸ್ತವೇಜು ರಚಿಸಿ',
    'LNK_DOCUMENT_LIST' => 'View Documents',
    'LBL_DOC_REV_HEADER' => 'ದಾಸ್ತವೇಜಿನ ಪರಿಷ್ಕರಣೆಗಳು',
    'LBL_NEW_REVISION' => 'Add Revision',
    'LBL_FILENAME_REVISION_HINT' => 'Remove and replace this file to create a new revision.',
    'LBL_SEARCH_FORM_TITLE' => 'ದಾಸ್ತವೇಜು ಹುಡುಕಿ',
    //vardef labels
    'LBL_NAME' => 'ದಾಸ್ತವೇಜಿನ ಹೆಸರು',
    'LBL_DESCRIPTION' => 'ವಿವರಣೆ',
    'LBL_CATEGORY' => 'ವರ್ಗ',
    'LBL_SUBCATEGORY' => 'ಉಪವರ್ಗ',
    'LBL_STATUS' => 'ಸ್ಥಿತಿ',
    'LBL_CREATED_BY' => 'Created by',
    'LBL_DATE_ENTERED' => 'ರಚಿಸಲಾದ ದಿನಾಂಕ',
    'LBL_DATE_MODIFIED' => 'ತಿದ್ದಲಾದ ದಿನಾಂಕ',
    'LBL_DELETED' => 'ಅಳಿಸಲಾಗಿದೆ',
    'LBL_MODIFIED' => 'Modified by ID',
    'LBL_MODIFIED_USER' => 'Modified by',
    'LBL_CREATED' => 'Created by',
    'LBL_REVISIONS' => 'Revisions',
    'LBL_RELATED_DOCUMENT_ID' => 'Related Document ID',
    'LBL_RELATED_DOCUMENT_REVISION_ID' => 'Related Document Revision ID',
    'LBL_IS_TEMPLATE' => 'ಒಂದು ಟೆಂಪ್ಲೇಟ್ ಆಗಿದೆ',
    'LBL_TEMPLATE_TYPE' => 'ದಾಸ್ತವೇಜಿನ ಮಾದರಿ',
    'LBL_ASSIGNED_TO_NAME' => 'ಇವರಿಗೆ ನಿಯೋಜಿಸಲಾಗಿದೆ:',
    'LBL_REVISION_NAME' => 'ಪರಿಷ್ಕರಣೆ ಸಂಖ್ಯೆ',
    'LBL_MIME' => 'ಮೈಮ್ ವಿಧ',
    'LBL_REVISION' => 'ಪರಿಷ್ಕರಣೆ',
    'LBL_DOCUMENT' => 'ಸಂಬಂಧಿಸಿದ ದಾಸ್ತವೇಜು',
    'LBL_LATEST_REVISION' => 'ಇತ್ತೀಚಿನ ಪರಿಷ್ಕರಣೆ',
    'LBL_CHANGE_LOG' => 'ಬದಲಾವಣೆಯ ದಾಖಲೆ',
    'LBL_ACTIVE_DATE' => 'ಪ್ರಕಟಣೆಯ ದಿನಾಂಕ',
    'LBL_EXPIRATION_DATE' => 'ಮುಕ್ತಾಯದ ದಿನಾಂಕ',
    'LBL_FILE_EXTENSION' => 'ಫೈಲ್ ವಿಸ್ತರಣೆ',
    'LBL_LAST_REV_MIME_TYPE' => 'Last revision MIME type',
    'LBL_CAT_OR_SUBCAT_UNSPEC' => 'ಅನಿರ್ಣೀತ',
    'LBL_HOMEPAGE_TITLE' => 'My Documents',
    //quick search
    'LBL_NEW_FORM_TITLE' => 'ಹೊಸ ದಾಸ್ತವೇಜು',
    //document edit and detail view
    'LBL_DOC_NAME' => 'ದಾಸ್ತವೇಜಿನ ಹೆಸರು:',
    'LBL_FILENAME' => 'ಕಡತ:',
    'LBL_LIST_FILENAME' => 'ಕಡತ:',
    'LBL_DOC_VERSION' => 'ಪರಿಷ್ಕರಣೆ:',
    'LBL_FILE_UPLOAD' => 'ಕಡತ:',

    'LBL_CATEGORY_VALUE' => 'ವರ್ಗ:',
    'LBL_LIST_CATEGORY' => 'ವರ್ಗ',
    'LBL_SUBCATEGORY_VALUE' => 'ಉಪವರ್ಗ:',
    'LBL_DOC_STATUS' => 'ಸ್ಥಿತಿ:',
    'LBL_LAST_REV_CREATOR' => 'Revision Created By:',
    'LBL_LASTEST_REVISION_NAME' => 'Latest revision name:',
    'LBL_SELECTED_REVISION_NAME' => 'Selected revision name:',
    'LBL_CONTRACT_STATUS' => 'Contract status:',
    'LBL_CONTRACT_NAME' => 'Contract name:',
    'LBL_DET_RELATED_DOCUMENT' => 'Related Document:',
    'LBL_DET_RELATED_DOCUMENT_VERSION' => "Related Document Revision:",
    'LBL_DET_IS_TEMPLATE' => 'Template? :',
    'LBL_DET_TEMPLATE_TYPE' => 'ದಾಸ್ತವೇಜಿನ ಮಾದರಿ:',
    'LBL_DOC_DESCRIPTION' => 'ವಿವರಣೆ:',
    'LBL_DOC_ACTIVE_DATE' => 'ಪ್ರಕಟಣೆ ದಿನಾಂಕ:',
    'LBL_DOC_EXP_DATE' => 'ಮುಕ್ತಾಯ ದಿನಾಂಕ:',

    //document list view.
    'LBL_LIST_FORM_TITLE' => 'ದಾಸ್ತವೇಜಿನ ಪಟ್ಟಿ',
    'LBL_LIST_DOCUMENT' => 'ದಾಸ್ತವೇಜು',
    'LBL_LIST_SUBCATEGORY' => 'ಉಪವರ್ಗ',
    'LBL_LIST_REVISION' => 'ಪರಿಷ್ಕರಣೆ',
    'LBL_LIST_LAST_REV_CREATOR' => 'ಪ್ರಕಟಿಸಿದವರು',
    'LBL_LIST_LAST_REV_DATE' => 'ಪರಿಷ್ಕರಣೆ ದಿನಾಂಕ',
    'LBL_LIST_VIEW_DOCUMENT' => 'ವೀಕ್ಷಣ',
    'LBL_LIST_ACTIVE_DATE' => 'ಪ್ರಕಟಣೆಯ ದಿನಾಂಕ',
    'LBL_LIST_EXP_DATE' => 'ಮುಕ್ತಾಯದ ದಿನಾಂಕ',
    'LBL_LIST_STATUS' => 'ಸ್ಥಿತಿ',
    'LBL_LINKED_ID' => 'Linked id',
    'LBL_SELECTED_REVISION_ID' => 'Selected revision id',
    'LBL_LATEST_REVISION_ID' => 'Latest revision id',
    'LBL_SELECTED_REVISION_FILENAME' => 'Selected revision filename',
    'LBL_FILE_URL' => 'File url',

    //document search form.
    'LBL_SF_CATEGORY' => 'ವರ್ಗ:',
    'LBL_SF_SUBCATEGORY' => 'ಉಪವರ್ಗ:',

    'DEF_CREATE_LOG' => 'ದಾಸ್ತವೇಜು ರಚಿಸಲಾಗಿದೆ',

    //error messages
    'ERR_DOC_NAME' => 'ದಾಸ್ತವೇಜಿನ ಹೆಸರು',
    'ERR_DOC_ACTIVE_DATE' => 'ಪ್ರಕಟಣೆಯ ದಿನಾಂಕ',
    'ERR_FILENAME' => 'ಕಡತದ ಹೆಸರು',
    'ERR_DOC_VERSION' => 'Document Version',
    'ERR_DELETE_CONFIRM' => 'Do you want to delete this document revision?',
    'ERR_DELETE_LATEST_VERSION' => 'You are not allowed to delete the latest revision of a document.',
    'LNK_NEW_MAIL_MERGE' => 'Mail Merge',
    'ERR_MISSING_FILE' => 'This document is missing a file, most likely due to  an error during upload. Please retry uploading the file or contact your administrator.',

    //sub-panel vardefs.
    'LBL_LIST_DOCUMENT_NAME' => 'ಹೆಸರು',
    'LBL_LIST_IS_TEMPLATE' => 'Template?',
    'LBL_LIST_TEMPLATE_TYPE' => 'ದಾಸ್ತವೇಜಿನ ಮಾದರಿ',
    'LBL_LAST_REV_CREATE_DATE' => 'Last Revision Create Date',
    'LBL_CONTRACTS' => 'ಒಪ್ಪಂದಗಳು',
    'LBL_CREATED_USER' => 'Created User',
    'LBL_DOCUMENT_INFORMATION' => 'OVERVIEW', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_DOC_ID' => 'Document Source ID',
    'LBL_DOC_TYPE' => 'Source',
    'LBL_DOC_TYPE_POPUP' => 'Select a source to which this document will be uploaded<br> and from which it will be available.',
    'LBL_DOC_URL' => 'Document Source URL',
    'LBL_SEARCH_EXTERNAL_DOCUMENT' => 'ಕಡತದ ಹೆಸರು',
    'LBL_EXTERNAL_DOCUMENT_NOTE' => 'The first 20 most recently modified files are displayed in descending order in the list below. Use the Search to find other files.',
    'LBL_LIST_EXT_DOCUMENT_NAME' => 'ಕಡತದ ಹೆಸರು',
    'ERR_INVALID_EXTERNAL_API_ACCESS' => 'The user attempted to access an invalid external API ({0})',
    'ERR_INVALID_EXTERNAL_API_LOGIN' => 'The login check failed for external API ({0})',

    // Links around the world
    'LBL_ACCOUNTS_SUBPANEL_TITLE' => 'ಖಾತೆಗಳು',
    'LBL_CONTACTS_SUBPANEL_TITLE' => 'ಸಂಪರ್ಕಗಳು',
    'LBL_OPPORTUNITIES_SUBPANEL_TITLE' => 'ಅವಕಾಶಗಳು',
    'LBL_CASES_SUBPANEL_TITLE' => 'ಪ್ರಕರಣಗಳು',
    'LBL_BUGS_SUBPANEL_TITLE' => 'ದೋಷಗಳು',
    'LBL_DOCUMENTS_SUBPANEL_TITLE' => 'ದಾಸ್ತವೇಜುಗಳು',
    'LBL_LEADS_SUBPANEL_TITLE' => 'ಲೀಡ್ಸ್',

    'LBL_AOS_CONTRACTS' => 'ಒಪ್ಪಂದಗಳು',

    'LBL_REV_LIST_REVISION' => 'ಪರಿಷ್ಕರಣೆ',
    'LBL_REV_LIST_ENTERED' => 'ರಚಿಸಲಾದ ದಿನಾಂಕ',
    'LBL_REV_LIST_CREATED' => 'Created by',
    'LBL_REV_LIST_LOG' => 'ಬದಲಾವಣೆಯ ದಾಖಲೆ',
    'LBL_REV_LIST_FILENAME' => 'File',
);

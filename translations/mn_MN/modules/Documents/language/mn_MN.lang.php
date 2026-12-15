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
    'LBL_MODULE_NAME' => 'Баримтууд',
    'LBL_MODULE_TITLE' => 'Баримтууд: Үндсэн',
    'LNK_NEW_DOCUMENT' => 'Баримт Үүсгэх',
    'LNK_DOCUMENT_LIST' => 'Баримт харах',
    'LBL_DOC_REV_HEADER' => 'Баримтын түүх',
    'LBL_NEW_REVISION' => 'Add Revision',
    'LBL_FILENAME_REVISION_HINT' => 'Remove and replace this file to create a new revision.',
    'LBL_SEARCH_FORM_TITLE' => 'Баримт Хайх',
    //vardef labels
    'LBL_NAME' => 'Баримтын Нэр',
    'LBL_DESCRIPTION' => 'Тайлбар',
    'LBL_CATEGORY' => 'Категори',
    'LBL_SUBCATEGORY' => 'Дэд Категори',
    'LBL_STATUS' => 'Төлөв',
    'LBL_CREATED_BY' => 'Үүсгэсэн',
    'LBL_DATE_ENTERED' => 'Үүссэн Огноо',
    'LBL_DATE_MODIFIED' => 'Өөрчилсөн',
    'LBL_DELETED' => 'Устгасан',
    'LBL_MODIFIED' => 'Өөрчилсөн',
    'LBL_MODIFIED_USER' => 'Өөрчилсөн',
    'LBL_CREATED' => 'Үүсгэсэн',
    'LBL_REVISIONS' => 'Хувилбар',
    'LBL_RELATED_DOCUMENT_ID' => 'Холбогдох баримтын ID',
    'LBL_RELATED_DOCUMENT_REVISION_ID' => 'Холбогдох баримтын хувилбарын ID',
    'LBL_IS_TEMPLATE' => 'Энэ бол Загвар',
    'LBL_TEMPLATE_TYPE' => 'Баримтын Төрөл',
    'LBL_ASSIGNED_TO_NAME' => 'Хариуцагч:',
    'LBL_REVISION_NAME' => 'Хувилбарын дугаар',
    'LBL_MIME' => 'MIME төрөл',
    'LBL_REVISION' => 'Хувилбар',
    'LBL_DOCUMENT' => 'Холбогдох Баримт',
    'LBL_LATEST_REVISION' => 'Сүүлчийн Хувилбар',
    'LBL_CHANGE_LOG' => 'Өөрчлөлтийн Лог',
    'LBL_ACTIVE_DATE' => 'Нийтэлсэн огноо',
    'LBL_EXPIRATION_DATE' => 'Дуусах хугацаа',
    'LBL_FILE_EXTENSION' => 'Файлын өргөтгөл',
    'LBL_LAST_REV_MIME_TYPE' => 'Last revision MIME type',
    'LBL_CAT_OR_SUBCAT_UNSPEC' => 'Тодорхойлоогүй',
    'LBL_HOMEPAGE_TITLE' => 'Миний баримтууд',
    //quick search
    'LBL_NEW_FORM_TITLE' => 'Шинэ Баримт',
    //document edit and detail view
    'LBL_DOC_NAME' => 'Баримтын Нэр:',
    'LBL_FILENAME' => 'Файл:',
    'LBL_LIST_FILENAME' => 'Файл:',
    'LBL_DOC_VERSION' => 'Хувилбар:',
    'LBL_FILE_UPLOAD' => 'Файл:',

    'LBL_CATEGORY_VALUE' => 'Категори:',
    'LBL_LIST_CATEGORY' => 'Категори',
    'LBL_SUBCATEGORY_VALUE' => 'Дэд Категори:',
    'LBL_DOC_STATUS' => 'Төлөв:',
    'LBL_LAST_REV_CREATOR' => 'Хувилбар үүсгэсэн:',
    'LBL_LASTEST_REVISION_NAME' => 'Сүүлчийн хувилбарын нэр:',
    'LBL_SELECTED_REVISION_NAME' => 'Сонгосон хувилбарын нэр:',
    'LBL_CONTRACT_STATUS' => 'Гэрээний төлөв:',
    'LBL_CONTRACT_NAME' => 'Гэрээний нэр:',
    'LBL_DET_RELATED_DOCUMENT' => 'Холбогдох баримт:',
    'LBL_DET_RELATED_DOCUMENT_VERSION' => "Холбогдох баримтын хувилбар:",
    'LBL_DET_IS_TEMPLATE' => 'Загвар? :',
    'LBL_DET_TEMPLATE_TYPE' => 'Баримтын Төрөл:',
    'LBL_DOC_DESCRIPTION' => 'Тайлбар:',
    'LBL_DOC_ACTIVE_DATE' => 'Нийтэлсэн огноо:',
    'LBL_DOC_EXP_DATE' => 'Дуусах хугацаа:',

    //document list view.
    'LBL_LIST_FORM_TITLE' => 'Баримтын Жагсаалт',
    'LBL_LIST_DOCUMENT' => 'Баримт',
    'LBL_LIST_SUBCATEGORY' => 'Дэд Категори',
    'LBL_LIST_REVISION' => 'Хувилбар',
    'LBL_LIST_LAST_REV_CREATOR' => 'Нийтэлсэн',
    'LBL_LIST_LAST_REV_DATE' => 'Хувилбарын огноо',
    'LBL_LIST_VIEW_DOCUMENT' => 'Харах',
    'LBL_LIST_ACTIVE_DATE' => 'Нийтэлсэн огноо',
    'LBL_LIST_EXP_DATE' => 'Дуусах хугацаа',
    'LBL_LIST_STATUS' => 'Төлөв',
    'LBL_LINKED_ID' => 'Холбогдсон id',
    'LBL_SELECTED_REVISION_ID' => 'Сонгосон хувилбарын id',
    'LBL_LATEST_REVISION_ID' => 'Сүүлчийн хувилбарын id',
    'LBL_SELECTED_REVISION_FILENAME' => 'Сонгосон хувилбарын файлын нэр',
    'LBL_FILE_URL' => 'File url',

    //document search form.
    'LBL_SF_CATEGORY' => 'Категори:',
    'LBL_SF_SUBCATEGORY' => 'Дэд Категори:',

    'DEF_CREATE_LOG' => 'Баримт Үүсгэсэн',

    //error messages
    'ERR_DOC_NAME' => 'Баримтын Нэр',
    'ERR_DOC_ACTIVE_DATE' => 'Нийтэлсэн огноо',
    'ERR_FILENAME' => 'Файлын нэр',
    'ERR_DOC_VERSION' => 'Баримтын хувилбар',
    'ERR_DELETE_CONFIRM' => 'Do you want to delete this document revision?',
    'ERR_DELETE_LATEST_VERSION' => 'You are not allowed to delete the latest revision of a document.',
    'LNK_NEW_MAIL_MERGE' => 'Мэйл Нэгтгэх',
    'ERR_MISSING_FILE' => 'This document is missing a file, most likely due to  an error during upload. Please retry uploading the file or contact your administrator.',

    //sub-panel vardefs.
    'LBL_LIST_DOCUMENT_NAME' => 'Нэр',
    'LBL_LIST_IS_TEMPLATE' => 'Template?',
    'LBL_LIST_TEMPLATE_TYPE' => 'Баримтын Төрөл',
    'LBL_LAST_REV_CREATE_DATE' => 'Last Revision Create Date',
    'LBL_CONTRACTS' => 'Гэрээ',
    'LBL_CREATED_USER' => 'Үүсгэсэн хэрэглэгч',
    'LBL_DOCUMENT_INFORMATION' => 'OVERVIEW', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_DOC_ID' => 'Баримтын эхийн ID',
    'LBL_DOC_TYPE' => 'Эх',
    'LBL_DOC_TYPE_POPUP' => 'Select a source to which this document will be uploaded<br> and from which it will be available.',
    'LBL_DOC_URL' => 'Эх баримтын ID',
    'LBL_SEARCH_EXTERNAL_DOCUMENT' => 'Файлын нэр',
    'LBL_EXTERNAL_DOCUMENT_NOTE' => 'The first 20 most recently modified files are displayed in descending order in the list below. Use the Search to find other files.',
    'LBL_LIST_EXT_DOCUMENT_NAME' => 'Файлын нэр',
    'ERR_INVALID_EXTERNAL_API_ACCESS' => 'The user attempted to access an invalid external API ({0})',
    'ERR_INVALID_EXTERNAL_API_LOGIN' => 'The login check failed for external API ({0})',

    // Links around the world
    'LBL_ACCOUNTS_SUBPANEL_TITLE' => 'Байгууллагууд',
    'LBL_CONTACTS_SUBPANEL_TITLE' => 'Харилцагч',
    'LBL_OPPORTUNITIES_SUBPANEL_TITLE' => 'Боломжууд /Opp/',
    'LBL_CASES_SUBPANEL_TITLE' => 'Кейсүүд',
    'LBL_BUGS_SUBPANEL_TITLE' => 'Прог-ын Алдаа',
    'LBL_DOCUMENTS_SUBPANEL_TITLE' => 'Баримтууд',
    'LBL_LEADS_SUBPANEL_TITLE' => 'Сонирхогчид',

    'LBL_AOS_CONTRACTS' => 'Гэрээ',

    'LBL_REV_LIST_REVISION' => 'Хувилбар',
    'LBL_REV_LIST_ENTERED' => 'Үүссэн Огноо',
    'LBL_REV_LIST_CREATED' => 'Үүсгэсэн',
    'LBL_REV_LIST_LOG' => 'Өөрчлөлтийн Лог',
    'LBL_REV_LIST_FILENAME' => 'Файл',
);

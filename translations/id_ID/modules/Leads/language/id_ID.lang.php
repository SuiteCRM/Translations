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
    //DON'T CONVERT THESE THEY ARE MAPPINGS
    'db_last_name' => 'LBL_LIST_LAST_NAME',
    'db_first_name' => 'LBL_LIST_FIRST_NAME',
    'db_title' => 'LBL_LIST_TITLE',
    'db_email1' => 'LBL_LIST_EMAIL_ADDRESS',
    'db_account_name' => 'LBL_LIST_ACCOUNT_NAME',
    'db_email2' => 'LBL_LIST_EMAIL_ADDRESS',
    //END DON'T CONVERT

    'ERR_DELETE_RECORD' => 'Sejumlah catatan harus ditentukan untuk menghapus memimpin.',
    'LBL_ACCOUNT_DESCRIPTION' => 'Deskripsi Account',
    'LBL_ACCOUNT_ID' => 'Account ID',
    'LBL_ACCOUNT_NAME' => 'Nama Akun:',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activities',
    'LBL_ADDRESS_INFORMATION' => 'Address Information',
    'LBL_ALT_ADDRESS_CITY' => 'Alt Alamat Kota',
    'LBL_ALT_ADDRESS_COUNTRY' => 'Alt Alamat Negara',
    'LBL_ALT_ADDRESS_POSTALCODE' => 'Alt Alamat Kode Pos',
    'LBL_ALT_ADDRESS_STATE' => 'Alt Alamat Negara',
    'LBL_ALT_ADDRESS_STREET_2' => 'Alt Alamat Jalan 2',
    'LBL_ALT_ADDRESS_STREET_3' => 'Alt Alamat Jalan 3',
    'LBL_ALT_ADDRESS_STREET' => 'Alt Alamat Jalan',
    'LBL_ALTERNATE_ADDRESS' => 'Other Address:',
    'LBL_ALT_ADDRESS' => 'Other Address:',
    'LBL_ANY_ADDRESS' => 'Alamat Apapun:',
    'LBL_ANY_EMAIL' => 'Any Email:',
    'LBL_ANY_PHONE' => 'Any Phone:',
    'LBL_ASSIGNED_TO_NAME' => 'Ditugaskan kepada',
    'LBL_ASSIGNED_TO_ID' => 'Assigned User:',
    'LBL_CITY' => 'City:',
    'LBL_CONTACT_ID' => 'Kontak ID',
    'LBL_CONTACT_INFORMATION' => 'OVERVIEW', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_CONTACT_NAME' => 'Nama Lead:',
    'LBL_CONTACT_OPP_FORM_TITLE' => 'Peluang Lead:',
    'LBL_CONTACT_ROLE' => 'Role:',
    'LBL_CONTACT' => 'Pengantar:',
    'LBL_CONVERTED_ACCOUNT' => 'Account di konversi:',
    'LBL_CONVERTED_CONTACT' => 'Kontak dikonversi:',
    'LBL_CONVERTED_OPP' => 'Peluang dikonversi:',
    'LBL_CONVERTED' => 'Converted',
    'LBL_CONVERTLEAD_BUTTON_KEY' => 'V',
    'LBL_CONVERTLEAD_TITLE' => 'Mengkonversi Lead [Alt + V]',
    'LBL_CONVERTLEAD' => 'Convert Lead',
    'LBL_CONVERTLEAD_WARNING' => 'Peringatan: Status dari Lead yang Anda akan konversi adalah "Converted". Record Kontak dan/atau Account mungkin sudah dibuat dari Lead. Jika Anda ingin melanjutkan dengan mengkonversi Lead ini, klik Save. Untuk kembali ke Lead tanpa melakukan konversi,klik Cancel.',
    'LBL_CONVERTLEAD_WARNING_INTO_RECORD' => ' Kontak yang mungkin: ',
    'LBL_COUNTRY' => 'Country:',
    'LBL_CREATED_NEW' => 'Baru dibuat sebuah ',
    'LBL_CREATED_ACCOUNT' => 'Created a new account',
    'LBL_CREATED_CALL' => 'Created a new call',
    'LBL_CREATED_CONTACT' => 'Created a new contact',
    'LBL_CREATED_MEETING' => 'Created a new meeting',
    'LBL_CREATED_OPPORTUNITY' => 'Created a new opportunity',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Leads',
    'LBL_DEPARTMENT' => 'Department:',
    'LBL_DESCRIPTION' => 'Description:',
    'LBL_DO_NOT_CALL' => 'Do Not Call:',
    'LBL_DOCUMENTS_SUBPANEL_TITLE' => 'Dokumen',
    'LBL_DUPLICATE' => 'Lead terdekat',
    'LBL_EMAIL_ADDRESS' => 'Alamat Surel:',
    'LBL_EMAIL_OPT_OUT' => 'Email Opt Out:',
    'LBL_EXISTING_ACCOUNT' => 'Used an existing account',
    'LBL_EXISTING_CONTACT' => 'Used an existing contact',
    'LBL_EXISTING_OPPORTUNITY' => 'Used an existing opportunity',
    'LBL_FAX_PHONE' => 'Fax:',
    'LBL_FIRST_NAME' => 'First Name:',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'History',
    'LBL_HOME_PHONE' => 'Home Phone:',
    'LBL_IMPORT_VCARD' => 'Import vCard',
    'LBL_VCARD' => 'vCard',
    'LBL_IMPORT_VCARDTEXT' => 'otomatis membuat petunjuk baru dengan mengimpor vCard dari sistem file Anda.',
    'LBL_INVALID_EMAIL' => 'Invalid Email:',
    'LBL_INVITEE' => 'Direct Reports',
    'LBL_LAST_NAME' => 'Last Name:',
    'LBL_LEAD_SOURCE_DESCRIPTION' => 'Deskripsi Sumber Lead:',
    'LBL_LEAD_SOURCE' => 'Lead Source:',
    'LBL_LIST_ACCEPT_STATUS' => 'Accept Status',
    'LBL_LIST_ACCOUNT_NAME' => 'Nama Akun',
    'LBL_LIST_CONTACT_NAME' => 'Nama Lead',
    'LBL_LIST_CONTACT_ROLE' => 'Role',
    'LBL_LIST_DATE_ENTERED' => 'Tanggal Dibuat',
    'LBL_LIST_EMAIL_ADDRESS' => 'Surel',
    'LBL_LIST_FIRST_NAME' => 'First Name',
    'LBL_LIST_FORM_TITLE' => 'Daftar Lead',
    'LBL_LIST_LAST_NAME' => 'Last Name',
    'LBL_LIST_LEAD_SOURCE_DESCRIPTION' => 'Deskripsi sumber lead',
    'LBL_LIST_LEAD_SOURCE' => 'Sumber Lead ',
    'LBL_LIST_MY_LEADS' => 'Lead saya',
    'LBL_LIST_NAME' => 'Nama ',
    'LBL_LIST_PHONE' => 'Office Phone',
    'LBL_LIST_REFERED_BY' => 'yang dimaksud Oleh',
    'LBL_LIST_STATUS' => 'Status',
    'LBL_LIST_TITLE' => 'Pekerjaan',
    'LBL_MOBILE_PHONE' => 'Handphone:',
    'LBL_MODULE_NAME' => 'Leads',
    'LBL_MODULE_TITLE' => 'Lead: Home',
    'LBL_NAME' => 'Name:',
    'LBL_NEW_FORM_TITLE' => 'Lead baru',
    'LBL_OFFICE_PHONE' => 'Office Phone:',
    'LBL_OPP_NAME' => 'Opportunity Name:',
    'LBL_OPPORTUNITY_AMOUNT' => 'Jumlah Peluang:',
    'LBL_OPPORTUNITY_ID' => 'Peluang ID',
    'LBL_OPPORTUNITY_NAME' => 'Opportunity Name:',
    'LBL_OTHER_EMAIL_ADDRESS' => 'Surel lainnya:',
    'LBL_OTHER_PHONE' => 'Other Phone:',
    'LBL_PHONE' => 'Phone:',
    'LBL_PORTAL_APP' => 'Portal Applikasi',
    'LBL_PORTAL_INFORMATION' => 'Portal Information',
    'LBL_PORTAL_NAME' => 'Portal Name:',
    'LBL_POSTAL_CODE' => 'Postal Code:',
    'LBL_STREET' => 'Street',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Alamat Kota Utama',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Alamat Negara Utama',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Alamat Kode Pos Utama',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Alamat Negara Bagian Utama',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Alamat Jalan Utama 2',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Alamat Jalan 3 Utama',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Alamat Jalan Utama',
    'LBL_PRIMARY_ADDRESS' => 'Primary Address:',
    'LBL_REFERED_BY' => 'dimaksud Oleh:',
    'LBL_REPORTS_TO_ID' => 'Laporan Untuk ID',
    'LBL_REPORTS_TO' => 'Reports To:',
    'LBL_SALUTATION' => 'Salam',
    'LBL_MODIFIED' => 'Modified By',
    'LBL_CREATED' => 'Created By',
    'LBL_SEARCH_FORM_TITLE' => 'Cari Lead',
    'LBL_SELECT_CHECKED_BUTTON_LABEL' => 'Pilih Lead yang dipilih',
    'LBL_SELECT_CHECKED_BUTTON_TITLE' => 'Select Checked Leads',
    'LBL_STATE' => 'State/Region:',
    'LBL_STATUS_DESCRIPTION' => 'Deskripsi Status:',
    'LBL_STATUS' => 'Status:',
    'LBL_TITLE' => 'Pekerjaan:',
    'LNK_IMPORT_VCARD' => 'Buat Lead Dari vCard',
    'LNK_LEAD_LIST' => 'Lihat Lead',
    'LNK_NEW_ACCOUNT' => 'Buat Account',
    'LNK_NEW_APPOINTMENT' => 'Create Appointment',
    'LNK_NEW_CONTACT' => 'Create Contact',
    'LNK_NEW_LEAD' => 'Create Lead',
    'LNK_NEW_NOTE' => 'Create Note',
    'LNK_NEW_TASK' => 'Create Task',
    'LNK_NEW_CASE' => 'Create Case',
    'LNK_NEW_CALL' => 'Log Call',
    'LNK_NEW_MEETING' => 'Schedule Meeting',
    'LNK_NEW_OPPORTUNITY' => 'Create Opportunity',
    'LNK_SELECT_ACCOUNTS' => ' <b>OR</b> Pilih Acccount',
    'LNK_SELECT_CONTACTS' => ' <b>ATAU</b> Pilih Kontak',
    'NTC_DELETE_CONFIRMATION' => 'Are you sure you want to delete this record?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_REMOVE_CONFIRMATION' => 'Apakah anda yakin ingin menghapus Lead ini dari kasus ini?',
    'LBL_CAMPAIGN_LIST_SUBPANEL_TITLE' => 'Campaigns',
    'LBL_CAMPAIGN' => 'Campaign:',
    'LBL_LIST_ASSIGNED_TO_NAME' => 'Pengguna yang ditugaskan',
    'LBL_PROSPECT_LIST' => 'Prospect List',
    'LBL_CAMPAIGN_LEAD' => 'Campaigns',
    'LBL_BIRTHDATE' => 'Birthdate:',
    'LBL_ASSISTANT_PHONE' => 'Assistant Phone',
    'LBL_ASSISTANT' => 'Assistant',
    'LBL_CREATED_USER' => 'Created User',
    'LBL_MODIFIED_USER' => 'Modified User',
    'LBL_CAMPAIGNS' => 'Campaigns',
    'LBL_CONVERT_MODULE_NAME' => 'Module',
    'LBL_CONVERT_REQUIRED' => 'Wajib',
    'LBL_CONVERT_SELECT' => 'Mengijinkan Pilihan',
    'LBL_CONVERT_COPY' => 'Salin Data',
    'LBL_CONVERT_EDIT' => 'Sunting',
    'LBL_CONVERT_DELETE' => 'Delete',
    'LBL_CONVERT_ADD_MODULE' => 'Tambah Module',
    'LBL_CREATE' => 'Create',
    'LBL_SELECT' => ' <b>ATAU</b> Pilih',
    'LBL_WEBSITE' => 'Situs',
    'LNK_IMPORT_LEADS' => 'Impor Lead',
//Convert lead tooltips
    'LBL_MODULE_TIP' => 'Modul untuk membuat record baru dalam.',
    'LBL_REQUIRED_TIP' => 'Modul yang diperlukan harus dibuat atau dipilih sebelum lead dikonversi.',
    'LBL_COPY_TIP' => 'Jika di-cek, field ada lead akan dicopy ke field dengan nama yang sama di record yang baru dibuat.',
    'LBL_SELECTION_TIP' => 'Modul dengan field terkait dalam Kontak akan bisa dipilih daripada membuat saat proses konversi lead.',
    'LBL_EDIT_TIP' => 'Ubah layout konversi untuk modul ini.',
    'LBL_DELETE_TIP' => 'Hapus modul ini dari layout konversi.',

    'LBL_ACTIVITIES_MOVE' => 'Pindahkan Aktifitas ke',
    'LBL_ACTIVITIES_COPY' => 'Salin Aktifitas ke',
    'LBL_ACTIVITIES_MOVE_HELP' => "Pilih record yang bergerak Memimpin kegiatan. Tugas, Panggilan, Pertemuan, Catatan dan Email akan dipindahkan ke catatan yang dipilih(s).",
    'LBL_ACTIVITIES_COPY_HELP' => "Pilih record(s) untuk yang dapat digunakan untuk membuat salinan dari Memimpin kegiatan. Tugas-Tugas baru, Panggilan, Pertemuan dan Catatan akan dibuat untuk masing-masing dari catatan yang dipilih(s). Email akan terkait dengan catatan yang dipilih(s).",
    //For export labels
    'LBL_CAMPAIGN_ID' => 'Campaign ID',
    'LBL_EDITLAYOUT' => 'Sunting Tata Letak' /*for 508 compliance fix*/,
    'LBL_ENTERDATE' => 'Enter Date' /*for 508 compliance fix*/,
    'LBL_LOADING' => 'Memuat' /*for 508 compliance fix*/,
    'LBL_EDIT_INLINE' => 'Sunting' /*for 508 compliance fix*/,
    'LBL_FP_EVENTS_LEADS_1_FROM_FP_EVENTS_TITLE' => 'Acara',
);

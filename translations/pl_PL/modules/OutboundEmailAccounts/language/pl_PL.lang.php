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
    'LBL_ASSIGNED_TO_ID' => 'ID przydzielonego użytkownika',
    'LBL_ASSIGNED_TO_NAME' => 'Przypisany Do',
    'LBL_ID' => 'ID',
    'LBL_DATE_ENTERED' => 'Data utworzenia',
    'LBL_DATE_MODIFIED' => 'Data Modyfikacji',
    'LBL_MODIFIED' => 'Zmodyfikowane przez',
    'LBL_MODIFIED_NAME' => 'Nazwa użytkownika modyfikującego',
    'LBL_CREATED' => 'Utworzone przez',
    'LBL_DESCRIPTION' => 'Opis',
    'LBL_DELETED' => 'Usunięte',
    'LBL_NAME' => 'Nazwa',
    'LBL_CREATED_USER' => 'Utworzony przez Użytkownika',
    'LBL_MODIFIED_USER' => 'Zmodyfikowany przez użytkownika',
    'LBL_LIST_NAME' => 'Nazwa dokument',
    'LBL_EDIT_BUTTON' => 'Edytuj',
    'LBL_REMOVE' => 'Usuń',
    'LBL_LIST_FORM_TITLE' => 'Lista kont e-mail poczty wychodzącej',
    'LBL_MODULE_NAME' => 'Konta poczty wychodzącej',
    'LBL_MODULE_TITLE' => 'Konta poczty wychodzącej',
    'LBL_HOMEPAGE_TITLE' => 'Moje konta poczty wychodzącej',
    'LNK_NEW_RECORD' => 'Utwórz konta e-mail poczty wychodzącej',

    'LNK_LIST_CREATE_NEW_PERSONAL' => 'Nowe konto osobiste',
    'LNK_LIST_CREATE_NEW_GROUP' => 'Nowe konto grupowe',
    'LNK_LIST_CREATE_SYSTEM_OVERRIDE_GROUP' => 'New System Override Outbound Email Account',

    'LNK_LIST' => 'Konta poczty wychodzącej',
    'LNK_LIST_INBOUND_EMAIL_ACCOUNTS' => 'Konta e-mail poczty przychodzącej',
    'LBL_SEARCH_FORM_TITLE' => 'Szukaj kont poczty wychodzącej',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Przeglądaj historię',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Działania',
    'LBL_NEW_FORM_TITLE' => 'Nowe konta e-mail poczty wychodzącej',
    'LBL_USERNAME' => 'Nazwa użytkownika',
    'LBL_PASSWORD' => 'Hasło',
    'LBL_SMTP_SERVERNAME' => 'Nazwa serwera SMTP',
    'LBL_SMTP_AUTH' => 'SMTP Auth',
    'LBL_SMTP_PORT' => 'Port SMTP',
    'LBL_SMTP_PROTOCOL' => 'Protokół SMTP',
    'LBL_EDITVIEW_PANEL1' => 'Ustawienia konta',
    'LBL_OUTBOUND_CONFIGURATION' => 'Konfiguracja wychodząca',
    'LBL_CONNECTION_CONFIGURATION' => 'Konfiguracja serwera',
    'LBL_CHANGE_PASSWORD' => 'Zmiana hasła',
    'LBL_SEND_TEST_EMAIL' => 'Wyślij wiadomość testową',

    // for outbound email dialog
    'LBL_MISSING_DEFAULT_OUTBOUND_SMTP_SETTINGS' => 'Administrator jeszcze nie ustawił domyślnego wychodzącego konta. Nie można wysłać wiadomość testowych.',
    'LBL_MAIL_SMTPAUTH_REQ' => 'Użyj uwierzytelniania SMTP?',
    'LBL_MAIL_SMTPPASS' => 'Hasło',
    'LBL_MAIL_SMTPPORT' => 'Port',
    'LBL_MAIL_SMTPSERVER' => 'Serwer',
    'LBL_MAIL_SMTPUSER' => 'Nazwa użytkownika',
    'LBL_MAIL_SMTP_SETTINGS' => 'Specyfikacje serwera SMTP',
    'LBL_CHOOSE_EMAIL_PROVIDER' => 'Wybierz dostawcę poczty e-mail:',
    'LBL_YAHOOMAIL_SMTPPASS' => 'Hasło Yahoo! Mail:',
    'LBL_YAHOOMAIL_SMTPUSER' => 'ID Yahoo! Mail:',
    'LBL_GMAIL_SMTPPASS' => 'Hasło Gmail:',
    'LBL_GMAIL_SMTPUSER' => 'Adres e-mail na Gmailu:',
    'LBL_EXCHANGE_SMTPPASS' => 'Zamień hasło:',
    'LBL_EXCHANGE_SMTPUSER' => 'Zamień nazwę użytkownika:',
    'LBL_EXCHANGE_SMTPPORT' => 'Zamień port serwera:',
    'LBL_EXCHANGE_SMTPSERVER' => 'Zamień serwer:',

    'LBL_TYPE' => 'Typ',
    'LBL_MAIL_SENDTYPE' => 'Typ wysyłki poczty',
    'LBL_MAIL_SMTPSSL' => 'Poczta e-mail - SMTP/SSL',
    'LBL_SMTP_FROM_NAME' => 'Nazwa nadawcy',
    'LBL_SMTP_FROM_ADDR' => 'Adres "Od"',
    'LBL_REPLY_TO_NAME' => 'Nazwa "Odpowiedź do"',
    'LBL_REPLY_TO_ADDR' => 'Adres "Odpowiedź do"',

    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Grupy bezpieczeństwa',

    'LBL_OWNER' => 'Właściciel',
    'LBL_OWNER_NAME' => 'Właściciel',
    'LBL_IS_DEFAULT' => 'Domyślny',
    'LBL_IS_PERSONAL' => 'Jest osobiste',
    'LBL_SET_AS_DEFAULT_BUTTON' => 'Ustaw jako domyślny',

    'LBL_AUTH_TYPE' => 'Typ uwierzytelniania',

    'LBL_EXTERNAL_OAUTH_CONNECTION' => 'Połączenie zewnętrzne OAuth',
    'LBL_EXTERNAL_OAUTH_CONNECTION_ID' => 'Identyfikator połączenia zewnętrznego OAuth',
    'LBL_EXTERNAL_OAUTH_CONNECTION_NAME' => 'Połączenie zewnętrzne OAuth',
    'LNK_EXTERNAL_OAUTH_CONNECTIONS' => 'Zewnętrzne połączenia OAuth',

    'LBL_ERROR_OUTBOUND_EMAIL_SYSTEM_EXISTS' => 'Systemowe konto poczty wychodzącej już istnieje. Usuń je przed utworzeniem nowego.',
    'LBL_ERROR_OUTBOUND_EMAIL_SYSTEM_IS_NOT_GROUP' => 'Podczas konfigurowania systemowego konta wychodzącego z użyciem OAuth należy wybrać zewnętrzne połączenie OAuth typu grupowego',
    'LBL_ERROR_OUTBOUND_EMAIL_CONNECTION_TYPE_MISMATCH' => 'Podczas konfigurowania konta wychodzącego z użyciem OAuth należy wybrać zewnętrzne połączenie OAuth tego samego typu co konto poczty wychodzącej (grupowe lub osobiste)',
);

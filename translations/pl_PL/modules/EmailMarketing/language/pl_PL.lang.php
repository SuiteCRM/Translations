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
    'LBL_REPLY_ADDR' => 'Adres "Odpowiedź do": ',
    'LBL_REPLY_NAME' => 'Nazwa "Odpowiedź do": ',

    'LBL_MODULE_NAME' => 'Marketing e-mailowy',
    'LBL_MODULE_TITLE' => 'Mailing marketingowy: Strona główna',
    'LBL_LIST_FORM_TITLE' => 'Mailing marketingowy kampanie',
    'LBL_NAME' => 'Nazwa',
    'LBL_LIST_NAME' => 'Nazwa dokument',
    'LBL_LIST_FROM_ADDR' => 'Adres nadawcy',
    'LBL_LIST_DATE_START' => 'Data Rozpoczęcia',
    'LBL_LIST_TEMPLATE_NAME' => 'Szablon e-mail',
    'LBL_LIST_STATUS' => 'Status',
    'LBL_STATUS' => 'Status',
    'LBL_QUEUEING_STATUS' => 'Status kolejkowania',
    'LBL_STATUS_TEXT' => 'Status:',
    'LBL_TEMPLATE_NAME' => 'Nazwa szablonu',
    'LBL_DATE_ENTERED' => 'Data wprowadzenia',
    'LBL_DATE_MODIFIED' => 'Data Modyfikacji',
    'LBL_MODIFIED' => 'Zmodyfikowane przez: ',
    'LBL_CREATED' => 'Utworzone przez: ',
    'LBL_MESSAGE_FOR' => 'Wyślij tę wiadomość do:',

    'LBL_FROM_NAME' => 'Nazwa nadawcy: ',
    'LBL_FROM_ADDR' => 'Adres "Od": ',
    'LBL_DATE_START' => 'Data rozpoczęcia',
    'LBL_SEND_DATE' => 'Data wysyłki',
    'LBL_SCHEDULED_START_DATE' => 'Zaplanowana data uruchomienia',
    'LBL_CHECK_DUPLICATE' => 'Obsługa duplikatów',
    'LBL_TIME_START' => 'Czas rozpoczęcia',
    'LBL_START_DATE_TIME' => 'Data i Czas Rozpoczęcia: ',
    'LBL_TEMPLATE' => 'Szablon e-mail: ',
    'LBL_TEMPLATE_SELECTED' => 'Szablon',

    'LBL_MODIFIED_BY' => 'Zmodyfikowane przez: ',
    'LBL_CREATED_BY' => 'Utworzone przez: ',

    'LNK_NEW_CAMPAIGN' => 'Utwórz kampanię reklamową',
    'LNK_CAMPAIGN_LIST' => 'Kampanie',
    'LBL_RELATED_CAMPAIGN' => 'Powiązana kampania',
    'LNK_NEW_PROSPECT_LIST' => 'Utwórz grupę docelowych odbiorców',
    'LNK_PROSPECT_LIST_LIST' => 'Lista docelowych odbiorców',
    'LNK_NEW_PROSPECT' => 'Utwórz cel',
    'LNK_PROSPECT_LIST' => 'Docelowi odbiorcy',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Marketing e-mailowy',
    'LBL_CREATE_EMAIL_TEMPLATE' => 'Utwórz',
    'LBL_EDIT_EMAIL_TEMPLATE' => 'Edytuj',
    'LBL_FROM_MAILBOX' => 'Ze Skrzynki',
    'LBL_FROM_MAILBOX_NAME' => 'Użyj skrzynki pocztowej:',
    'LBL_OUTBOUND_EMAIL_ACCOUNT_NAME' => 'Konto poczty wychodzącej:',
    'LBL_FROM' => 'Od',
    'LBL_PROSPECT_LIST_SUBPANEL_TITLE' => 'Lista docelowych odbiorców',
    'LBL_ALL_PROSPECT_LISTS' => 'Wszystkie listy grup odbiorców w kampanii reklamowej.',
    'LBL_RELATED_PROSPECT_LISTS' => 'Wszystkie listy grup odbiorców powiązane z tą wiadmością.',
    'LBL_PROSPECT_LIST_NAME' => 'Nazwa listy docelowych odbiorców',
    'LBL_TARGET_LISTS' => 'Lista(y) docelowa(e)',

    'LBL_LIST_PROSPECT_LIST_NAME' => 'Listy docelowych odbiorców',
    'LBL_MODULE_SEND_TEST' => 'Kampania: wyślij wiadomość testową',
    'LBL_MODULE_SEND_EMAILS' => 'Kampania: wyślij wiadomości email',
    'LBL_SCHEDULE_MESSAGE_TEST' => 'Wybierz wiadomości kampanii, które chcesz przetestować:',
    'LBL_SCHEDULE_MESSAGE_EMAILS' => 'Wybierz wiadomości kampanii, dla których chcesz zaplanować wysyłkę z określoną datą i godziną rozpoczęcia:',
    'LBL_SCHEDULE_BUTTON_TITLE' => 'Wyślij',
    'LBL_SEND_BUTTON_LABEL' => 'Wyślij',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Zaplanuj',
    'LBL_ERROR_ON_MARKETING' => 'Brakujące pola wymagane',

    'LBL_CAMPAIGN_ID' => 'ID Kampanii reklamowej',
    'LBL_OUTBOUND_EMAIL_ACOUNT_ID' => 'ID konta e-mail poczty wychodzącej',
    'LBL_EMAIL_TEMPLATE' => 'Szablon e-mail',
    'LBL_PROSPECT_LISTS' => 'Lista perspektyw',
    'LBL_OVERVIEW' => 'Podstawowe',
    'LBL_EMAIL_CONFIG' => 'Ustawienia poczty e-mail',
    'LBL_CONFIGS' => 'KONFIGURACJA',
    'LBL_EMAIL' => 'E-MAIL',
    'LBL_BODY' => 'Treść',
    'LBL_MARKETING_TYPE' => 'Typ marketingu',
    'LBL_SURVEY' => 'Ankieta',
    'LBL_SCHEDULE' => 'Zaplanuj',
    'LBL_RESUME' => 'Wznów',
    'LBL_PAUSE_REASON' => 'Powód wstrzymania',
    'LBL_DELETE_TEST_ENTRIES' => 'Usuń wpisy testowe',
    'LBL_UNSCHEDULE' => 'Usuń z harmonogramu',
    'LBL_ABORT' => 'Przerwij',
    'LBL_USERS' => 'Użytkownicy',
    'LBL_SEND_TEST_EMAIL' => 'Wyślij wiadomość testową',
    'LBL_SELECT_RECORDS_WITH_EMAILS' => 'Wybierz rekordy z adresami e-mail',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Kolejka wiadomości',
    'LBL_SCHEDULED_START_DATE_HELP' => 'Wysyłka będzie przetwarzana partiami. Może to potrwać od kilku minut do kilku godzin.',
    'LBL_TARGET_LISTS_HELP' => 'Odbiorcy marketingu. Odbiorcy z list wykluczeń kampanii zostaną zablokowani.',
    'LBL_STATUS_DRAFT_NOT_SEND_HELP' => 'Proces marketingowy rozpocznie się dopiero po zaplanowaniu.',
    'LBL_TYPE_MARKETING_HELP' => 'Odbiorcy podlegają weryfikacji rezygnacji z subskrypcji.',
    'LBL_TYPE_LEGACY_HELP' => 'To jest starszy rekord marketingu e-mail, istniejący w celach danych historycznych.',
    'LBL_TYPE_TRANSACTIONAL_HELP' => 'Odbiorcy NIE podlegają weryfikacji rezygnacji z subskrypcji.',

    'LBL_SCHEDULER_WIDGET' => 'Diagnostyka marketingu e-mail',
    'LBL_OOTB_SEND_EMAIL_TO_QUEUE' => 'Umieść e-maile kampanii w kolejce',
    'LBL_OOTB_BOUNCE' => 'Wykonaj nocny proces odbitej poczty kampanii mailowej',
    'LBL_OOTB_SEND_EMAIL_FROM_QUEUE' => 'Wyślij e-maile kampanii',
    'LBL_SCHEDULERS' => 'Planery',
    'LBL_INBOUND_EMAIL' => 'Email',

    'LBL_TRACKERS_ENABLED' => 'Śledzenie włączone',
    'LBL_TRACKER_LINKS_ENABLED' => 'Śledzenie linków włączone',
    'LBL_TRACKERS_ENABLED_FOOTNOTE' => 'Po włączeniu linki zostaną zastąpione linkami śledzącymi, które monitorują kliknięcia.',
    'LBL_TRACKERS_DISABLED_FOOTNOTE' => 'Po wyłączeniu linki NIE zostaną zastąpione linkami śledzącymi, które monitorują kliknięcia.',
    'LBL_TRACKERS_DISABLED_GLOBALLY_FOOTNOTE' => 'Śledzenie wyłączone globalnie. Wyświetlenia i kliknięcia e-maili nie będą śledzone.',
    'LBL_HAS_TEST_DATA' => 'Zawiera dane testowe',
);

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
    'LBL_SEND_DATE_TIME' => 'Wyślij Datę',
    'LBL_SEND_ON' => 'Wyślij dnia',
    'LBL_IN_QUEUE' => 'W trakcie',
    'LBL_IN_QUEUE_DATE' => 'Data kolejkowania',

    'ERR_INT_ONLY_EMAIL_PER_RUN' => 'Tylko cyfry są dozwolone przy określaniu Liczby wiadomości wysyłanych w serii',

    'LBL_ATTACHMENT_AUDIT' => ' zostały wysłane. Nie zostały zduplikowane lokalnie, by nie zajmować miejsca na dysku.',
    'LBL_CONFIGURE_SETTINGS' => 'Konfiguruj',
    'LBL_CUSTOM_LOCATION' => 'Zdefiniowane przez użytkownika',
    'LBL_DEFAULT_LOCATION' => 'Domyślny',

    'LBL_EMAIL_DEFAULT_DELETE_ATTACHMENTS' => 'Usuń połączone notatki i załączniki połączone z usuniętymi e-mailami',
    'LBL_EMAIL_WARNING_NOTIFICATIONS' => 'Ostrzeżenia e-mail',
    'LBL_EMAIL_ENABLE_CONFIRM_OPT_IN' => 'Ustawienia zgody na przetwarzanie danych osobowych',
    'LBL_EMAIL_ENABLE_SEND_OPT_IN' => 'Automatycznie wyślij e-mail w sprawie zgody na przetwarzanie danych osobowych',
    'LBL_EMAIL_CONFIRM_OPT_IN_TEMPLATE_ID' => 'Szablon email potwierdzenia zgody na przetwarzanie danych osobowych',
    'LBL_DRAFTS_POPUP' => 'Włącz wyskakujące okno wersji roboczych',
    'LBL_LEGACY_EMAIL_COMPOSE_BEHAVIOR' => 'Włącz dawne zasady działania edytora e-mail',
    'LBL_EMAIL_OUTBOUND_CONFIGURATION' => 'Konfiguracja poczty wychodzącej',
    'LBL_EMAILS_PER_RUN' => 'Liczba wiadomości e-mail przetwarzanych/wysyłanych w jednej partii:',
    'LBL_CAMPAIGN_MAX_RETRIES' => 'Maksymalna liczba ponownych prób wysyłki do odbiorcy w przypadku błędu:',
    'LBL_CAMPAIGN_THRESHOLD' => 'Próg błędów na partię (kampania zostanie wstrzymana po jego osiągnięciu, 0 aby wyłączyć):',
    'LBL_CAMPAIGN_MARKETING_RECORDS_PER_RUN' => 'Liczba rekordów marketingu e-mail do przetworzenia w jednym uruchomieniu:',
    'LBL_TRACKERS_ENABLED' => 'Śledzenie włączone:',
    'LBL_TRACKER_LINKS_ENABLED' => 'Śledzenie linków włączone',
    'LBL_ID' => 'Id',
    'LBL_LIST_CAMPAIGN' => 'Kampanie',
    'LBL_LIST_FORM_TITLE' => 'Oczekujące',
    'LBL_LIST_FROM_NAME' => 'Od',
    'LBL_LIST_IN_QUEUE' => 'W trakcie',
    'LBL_LIST_MESSAGE_NAME' => 'Wiadomość marketingowa',
    'LBL_LIST_RECIPIENT_EMAIL' => 'E-mail odbiorcy',
    'LBL_LIST_RECIPIENT_NAME' => 'Nazwa odbiorcy',
    'LBL_LIST_SEND_ATTEMPTS' => 'Próba wysłania',
    'LBL_LIST_SEND_DATE_TIME' => 'Wysłane O',
    'LBL_LIST_USER_NAME' => 'Nazwa Użytkownika',
    'LBL_LOCATION_ONLY' => 'Lokalizacja',
    'LBL_LOCATION_TRACK' => 'Lokalizacja pliku śledzenia trwania kampanii (jak campaign_tracker.php)',
    'LBL_CAMP_MESSAGE_COPY' => 'Zachowuj kopie wiadomości kampanii:',
    'LBL_CAMP_MESSAGE_COPY_DESC' => 'Czy chcesz przechowywać pełne kopie <bold>KAŻDEJ</bold> wiadomości e-mail wysłanej w ramach wszystkich kampanii?  <bold>Zalecamy i domyślnie ustawiamy opcję nie</bold>. Wybranie opcji nie spowoduje zapisania tylko wysyłanego szablonu i zmiennych potrzebnych do odtworzenia pojedynczej wiadomości.',
    'LBL_MAIL_SENDTYPE' => 'Agent transferu poczty:',
    'LBL_MAIL_SMTPAUTH_REQ' => 'Użyj uwierzytelniania SMTP:',
    'LBL_MAIL_SMTPPASS' => 'Hasło:',
    'LBL_MAIL_SMTPPORT' => 'Port SMTP:',
    'LBL_MAIL_SMTPSERVER' => 'Serwer poczty SMTP:',
    'LBL_MAIL_SMTPUSER' => 'Nazwa użytkownika SMTP:',
    'LBL_CHOOSE_EMAIL_PROVIDER' => 'Wybierz dostawcę poczty e-mail',
    'LBL_YAHOOMAIL_SMTPPASS' => 'Yahoo! Mail Hasło',
    'LBL_YAHOOMAIL_SMTPUSER' => 'Yahoo! Mail użytkonika',
    'LBL_GMAIL_SMTPPASS' => 'Gmail Hasło',
    'LBL_GMAIL_SMTPUSER' => 'Adres e-mail na Gmailu',
    'LBL_EXCHANGE_SMTPPASS' => 'Exchange Hasło',
    'LBL_EXCHANGE_SMTPUSER' => 'Exchange Nazwa użytkownika',
    'LBL_EXCHANGE_SMTPPORT' => 'Exchange Port',
    'LBL_EXCHANGE_SMTPSERVER' => 'Exchange Serwer',
    'LBL_EMAIL_LINK_TYPE' => 'Klient poczty e-mail',
    'LBL_MARKETING_ID' => 'Id marketingowe',
    'LBL_LIST_MARKETING_NAME' => 'Nazwa marketingu',
    'LBL_MODULE_ID' => 'EmailiMan',
    'LBL_MODULE_NAME' => 'Ustawienia poczty e-mail',
    'LBL_MODULE_TITLE' => 'Zarządzanie kolejkowaniem masowej wysyłki',
    'LBL_NOTIFICATION_ON_DESC' => 'Wysyłaj powiadomienie e-mailem, gdy rekordy są przydzielane użytkownikowi.',
    'LBL_NOTIFY_FROMADDRESS' => 'Adres "Od":',
    'LBL_NOTIFY_FROMNAME' => 'Nazwa "Od":',
    'LBL_NOTIFY_ON' => 'Powiadomienia włączone?',
    'LBL_NOTIFY_TITLE' => 'Opcje poczty e-mail',
    'LBL_OUTBOUND_EMAIL_TITLE' => 'Opcje dla wiadomości wychodzących',
    'LBL_RELATED_ID' => 'Powiązane ID',
    'LBL_RELATED_TYPE' => 'Powiązany typ',
    'LBL_SEARCH_FORM_TITLE' => 'Przeszukaj oczekujące',
    'TRACKING_ENTRIES_LOCATION_DEFAULT_VALUE' => 'Wartość ustawienia site_url z Config.php',
    'TXT_REMOVE_ME_ALT' => 'Aby usunąć siebie z listy wysyłkowej idź do',
    'TXT_REMOVE_ME_CLICK' => 'kliknij tutaj',
    'TXT_REMOVE_ME' => 'Aby usunąć siebie z tej listy wysyłkowej ',
    'LBL_NOTIFY_SEND_FROM_ASSIGNING_USER' => 'Wyślij powiadomienie z adresu e-mail użytkownika przypisującego rekord',

    'LBL_SECURITY_TITLE' => 'Ustawienia zabezpieczeń wiadomości pocztowych',
    'LBL_SECURITY_DESC' => 'Poniżej zaznacz elementy, które NIE powinny być dozwolone w poczcie przychodzącej, lub wyświetlane w Module Poczty.',
    'LBL_SECURITY_APPLET' => 'Znacznik apletu',
    'LBL_SECURITY_BASE' => 'Znacznik podstawowy',
    'LBL_SECURITY_EMBED' => 'Znacznik osadzony',
    'LBL_SECURITY_FORM' => 'Znacznik formularza',
    'LBL_SECURITY_FRAME' => 'Znacznik ramki',
    'LBL_SECURITY_FRAMESET' => 'Znacznik zestawu ramek',
    'LBL_SECURITY_IFRAME' => 'Znacznik iFrame',
    'LBL_SECURITY_IMPORT' => 'Znacznik importu',
    'LBL_SECURITY_LAYER' => 'Znacznik warstwy',
    'LBL_SECURITY_LINK' => 'Znacznik linku',
    'LBL_SECURITY_OBJECT' => 'Znacznik obiektu',
    'LBL_SECURITY_OUTLOOK_DEFAULTS' => 'Wybierz domyślne minimalne środki bezpieczeństwa Outlooka (błędy na prawidłowo wyświetlonej stronie).',
    'LBL_SECURITY_STYLE' => 'Znacznik stylu',
    'LBL_SECURITY_TOGGLE_ALL' => 'Zaznacz wszystko',
    'LBL_SECURITY_XMP' => 'Znacznik Xmp',
    'LBL_YES' => 'Tak',
    'LBL_NO' => 'Nie',
    'LBL_PREPEND_TEST' => '[Test]: ',
    'LBL_SEND_ATTEMPTS' => 'Próby wysłania',
    'LBL_OUTGOING_SECTION_HELP' => 'Konfiguracja domyślna serwera poczty wychodzącej do wysyłania powiadomień, w tym powiadomień obiegu informacji.',
    'LBL_ALLOW_DEFAULT_SELECTION' => "Użytkownicy mogą wysyłać używając tożsamości tego konta:",
    'LBL_ALLOW_DEFAULT_SELECTION_HELP' => 'Kiedy ta opcja jest zaznaczona, użytkownicy będą mogli wysyłać e-maile przy użyciu tego samego konta poczty wychodzącej, które używane jest do wysyłania powiadomień systemowych i alertów.<br> Jeśli opcja nie jest zaznaczona, użytkownicy będą mogli korzystać z serwera poczty wychodzącej po podaniu swoich danych.',
    'LBL_FROM_ADDRESS_HELP' => 'Po włączeniu tej opcji nazwisko i adres e-mail przydzielonych użytkowników zostanie uwzględniony w polu Od wiadomości e-mail. Ta funkcja może nie działać z serwerami SMTP, które nie pozwalają wysyłanie z innego konta e-mail niż konto serwera.',
    'LBL_HELP' => 'Pomoc' /*for 508 compliance fix*/,
    'LBL_OUTBOUND_EMAIL_ACCOUNT_VIEW' => 'Przeglądaj konta poczty wychodzącej',
    'LBL_WEB_TO_LEAD_TITLE' => 'Opcje Web to Lead',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS' => 'Dozwolone hosty przekierowań Web to Lead',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_HELP' => 'Tylko wymienione tutaj nazwy hostów (po jednej w wierszu, na przykład www.example.com) mogą być celem przekierowania po przesłaniu formularza Web to Lead. Gdy lista jest pusta, formularze Web to Lead nie są przekierowywane.',
    'LBL_WEB_TO_LEAD_ADD_HOST' => 'Dodaj host',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOST_INVALID' => 'Wprowadź tylko nazwę hosta, na przykład www.example.com',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_IGNORED' => 'Zapisano ustawienia kampanii. Zignorowano nieprawidłowe hosty przekierowań Web to Lead: %s',
    'LBL_SYSTEM_OUTBOUND_EMAIL_ACCOUNT' => 'Systemowe konto poczty wychodzącej',
    'LBL_ALLOW_SEND_AS_USER' => 'Użytkownicy mogą wysyłać jako oni sami:',
    'LBL_ALLOW_SEND_AS_USER_DESC' => 'Gdy opcja jest włączona, <b>wszyscy</b> użytkownicy mogą wysyłać wiadomości e-mail, za pomocą serwera poczty wychodzącej, przy użyciu adresu e-mail jako &quot;od:&quot; adres.<br>Funkcja ta może nie działać z serwerami SMTP, które nie zezwalają na wysyłanie z innego konta e-mail niż konto serwera.',
    'LBL_EMAIL_IMPORT_CONFIGURATION' => 'Konfiguracja importu wiadomości e-mail',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD' => 'Limit liczby wiadomości e-mail importowanych podczas jednego uruchomienia (na skrzynkę)',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD_DESC' => 'Limit wiadomości e-mail importowanych podczas jednego uruchomienia. Domyślnie 25. Każde uruchomienie przetworzy kolejne dni w skrzynce w ustawionym przedziale czasu, od najstarszego do najnowszego. Zaimportuje wszystkie wiadomości z każdego dnia, aż łączna liczba zaimportowanych wiadomości w tym uruchomieniu przekroczy limit. Po jego osiągnięciu zadanie zatrzyma się i zapamięta ostatni zaimportowany dzień, od którego zacznie przy następnym uruchomieniu.',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START' => 'Punkt początkowy importu nowych skrzynek',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START_DESC' => 'Okres, od którego rozpocznie się import wiadomości e-mail. Na przykład wybranie 30 dni rozpocznie import od wiadomości sprzed 30 dni i będzie przebiegał do przodu.',
    'LBL_EMAIL_IMPORT_FETCH_UNREAD_ONLY' => 'Podczas importu pobieraj tylko nieprzeczytane wiadomości e-mail',
);

<?php
/**
 * SuiteCRM is a customer relationship management program developed by SuiteCRM Ltd.
 * Copyright (C) 2025 SuiteCRM Ltd.
 *
 * This program is free software; you can redistribute it and/or modify it under
 * the terms of the GNU Affero General Public License version 3 as published by the
 * Free Software Foundation with the addition of the following permission added
 * to Section 15 as permitted in Section 7(a): FOR ANY PART OF THE COVERED WORK
 * IN WHICH THE COPYRIGHT IS OWNED BY SUITECRM, SUITECRM DISCLAIMS THE
 * WARRANTY OF NON INFRINGEMENT OF THIRD PARTY RIGHTS.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT
 * ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS
 * FOR A PARTICULAR PURPOSE. See the GNU Affero General Public License for more
 * details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 *
 * In accordance with Section 7(b) of the GNU Affero General Public License
 * version 3, these Appropriate Legal Notices must retain the display of the
 * "Supercharged by SuiteCRM" logo. If the display of the logos is not reasonably
 * feasible for technical reasons, the Appropriate Legal Notices must display
 * the words "Supercharged by SuiteCRM".
 */

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$mod_strings = [
    // System fields
    'LBL_ASSIGNED_TO_ID' => 'Identyfikator przydzielonego użytkownika',
    'LBL_ASSIGNED_TO_NAME' => 'Przypisany Do',
    'LBL_DATE_ENTERED' => 'Data utworzenia',
    'LBL_DATE_MODIFIED' => 'Data Modyfikacji',
    'LBL_MODIFIED' => 'Zmodyfikowane przez',
    'LBL_MODIFIED_NAME' => 'Nazwa użytkownika modyfikującego',
    'LBL_CREATED' => 'Utworzone przez',
    'LBL_CREATED_USER' => 'Utworzony przez Użytkownika',
    'LBL_MODIFIED_USER' => 'Zmodyfikowany przez użytkownika',
    'LBL_DESCRIPTION' => 'Opis',
    'LBL_DELETED' => 'Usunięte',

    // Security groups
    'LBL_SECURITYGROUPS' => 'Grupy bezpieczeństwa',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Grupy bezpieczeństwa',

    // List view labels
    'LBL_LIST_NAME' => 'Nazwa dokument',
    'LBL_LIST_DELETE' => 'Usuń',
    'LBL_EDIT_BUTTON' => 'Edytuj',
    'LBL_REMOVE' => 'Usuń',
    'LBL_ASCENDING' => 'Rosnąco',
    'LBL_DESCENDING' => 'Malejąco',

    // Email opt-in labels
    'LBL_OPT_IN' => 'Zgoda na przetwarzanie danych osobowych',
    'LBL_OPT_IN_PENDING_EMAIL_NOT_SENT' => 'Oczekuje na potwierdzenie zgody, potwierdzenie nie wysłane',
    'LBL_OPT_IN_PENDING_EMAIL_SENT' => 'Oczekuje na potwierdzenie zgody, potwierdzenie nie wysłane',
    'LBL_OPT_IN_CONFIRMED' => 'Zgoda wyrażona',

    // Subpanel titles
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Przeglądaj historię',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Działania',
    'LBL_CALENDARACCOUNT_SUBPANEL_TITLE' => 'Konta kalendarza',
    'LBL_MEETINGS_SUBPANEL_TITLE' => 'Zsynchronizowane spotkania',

    // Import links
    'LNK_IMPORT_CALENDARACCOUNT' => 'Importuj konta kalendarza',

    // Additional menu links
    'LNK_LIST_CREATE_NEW_GROUP' => 'Utwórz nową grupę',
    'LNK_LIST_CREATE_NEW_PERSONAL' => 'Utwórz osobiste konto kalendarza',
    'LNK_LIST_INBOUND_EMAILS' => 'Wiadomości przychodzące',
    'LNK_LIST_OUTBOUND_EMAILS' => 'Wiadomości wychodzące',
    'LNK_LIST_EXTERNAL_OAUTH_PROVIDERS' => 'Zewnętrzni dostawcy OAuth',
    'LNK_LIST_EXTERNAL_OAUTH_CONNECTIONS' => 'Zewnętrzne połączenia OAuth',

    // Basic module labels
    'LBL_MODULE_NAME' => 'Konta kalendarza',
    'LBL_MODULE_TITLE' => 'Konta kalendarza',
    'LBL_LIST_FORM_TITLE' => 'Lista kont kalendarza',
    'LBL_SEARCH_FORM_TITLE' => 'Szukaj kont kalendarza',
    'LBL_NEW_FORM_TITLE' => 'Nowe konto kalendarza',
    'LBL_HOMEPAGE_TITLE' => 'Moje konta kalendarza',

    // Navigation links
    'LNK_NEW_RECORD' => 'Utwórz konto kalendarza',
    'LNK_LIST' => 'Wyświetl konta kalendarza',

    // Standard fields
    'LBL_NAME' => 'Nazwa',
    'LBL_ID' => 'ID',
    'LBL_TYPE' => 'Typ',
    'LBL_SOURCE' => 'Źródło kalendarza',

    // OAuth2 Fields
    'LBL_OAUTH_CONNECTION' => 'Połączenie OAuth',
    'LBL_CONNECT_OAUTH' => 'Połącz OAuth',

    // Basic Auth Fields
    'LBL_USERNAME' => 'Nazwa użytkownika',
    'LBL_PASSWORD' => 'Hasło',
    'LBL_SERVER_URL' => 'URL serwera',
    'LBL_TEST_CONNECTION' => 'Testuj połączenie',

    // API Key Fields
    'LBL_API_KEY' => 'Klucz API',
    'LBL_API_ENDPOINT' => 'Punkt końcowy API',
    'LBL_VALIDATE_API' => 'Zweryfikuj API',

    // Calendar User Fields
    'LBL_CALENDAR_USER_ID' => 'ID użytkownika kalendarza',
    'LBL_CALENDAR_USER_NAME' => 'Użytkownik kalendarza',
    'LBL_CALENDAR_USER' => 'Użytkownik kalendarza',

    // Auth Actions
    'LBL_AUTH_ACTIONS' => 'Akcje uwierzytelniania',

    // Panel Labels
    'LBL_SYNC_STATUS' => 'Status synchronizacji',

    // Connection Status Fields
    'LBL_LAST_CONNECTION_STATUS' => 'Test zakończony pomyślnie',
    'LBL_LAST_CONNECTION_TEST' => 'Ostatni test połączenia',
    'LBL_LAST_SYNC_ATTEMPT_DATE' => 'Ostatnia próba synchronizacji',
    'LBL_LAST_SYNC_ATTEMPT_STATUS' => 'Status synchronizacji',
    'LBL_LAST_SYNC_ATTEMPT_MESSAGE' => 'Komunikat synchronizacji',
    'LBL_LAST_SYNC_DATE' => 'Data ostatniej synchronizacji',
    'LBL_EXTERNAL_CALENDAR_ID' => 'ID kalendarza zewnętrznego',
    'LBL_DUPLICATE_EXTERNAL_CALENDAR' => 'Ten kalendarz zewnętrzny jest już połączony z kontem',

    // Sync Actions
    'LBL_SYNC_NOW' => 'Synchronizuj teraz',
    'LBL_SYNC_NOW_TITLE' => 'Synchronizuj to konto kalendarza teraz',
    'LBL_SYNC_NOW_CONFIRM' => 'Czy na pewno chcesz teraz zsynchronizować to konto kalendarza?',
    'LBL_NO_ACCOUNT_ID' => 'Nie podano ID konta kalendarza',
    'LBL_SYNCING' => 'Synchronizowanie...',
    'LBL_NETWORK_ERROR' => 'Wystąpił błąd sieci podczas synchronizacji konta kalendarza. Spróbuj ponownie.',
    'LBL_UNKNOWN' => 'Nieznany',
    'LBL_NOW' => 'teraz',
    'LBL_SYNC_SUCCESS' => 'Synchronizacja kalendarza zakończona pomyślnie',
    'LBL_SYNC_FAILED' => 'Synchronizacja nie powiodła się',
    'LBL_SYNC_FAILED_DEFAULT' => 'Synchronizacja kalendarza nie powiodła się. Sprawdź logi, aby poznać szczegóły.',
    'LBL_SYNC_RESPONSE_ERROR' => 'Wystąpił błąd podczas przetwarzania odpowiedzi synchronizacji. Sprawdź logi, aby poznać szczegóły.',
    'LBL_SYNC_IN_PROGRESS' => 'Synchronizacja jest już w toku. Proszę czekać...',
    'LBL_SYNC_IN_PROGRESS_MESSAGE' => 'Synchronizowanie zdarzeń kalendarza. To może chwilę potrwać...',
    'LBL_PLEASE_WAIT' => 'Proszę czekać',
    // Permission and validation messages
    'LBL_NO_ACCESS' => 'Nie masz uprawnień do wykonania tej akcji.',
    'LBL_ALREADY_HAS_PERSONAL_ACCOUNT' => 'Ten użytkownik ma już osobiste konto kalendarza.',
    'LBL_ADMIN_ONLY_GROUP_ACCOUNT' => 'Tylko administratorzy mogą tworzyć grupowe konta kalendarza.',
    'LBL_CALENDAR_USER_OWNERSHIP_REQUIRED' => 'Tylko administratorzy mogą tworzyć lub edytować konta kalendarza innych użytkowników.',

    // Authentication validation messages
    'LBL_OAUTH_CONNECTION_REQUIRED' => 'Najpierw wybierz połączenie OAuth.',
    'LBL_BASIC_AUTH_FIELDS_REQUIRED' => 'Wypełnij wszystkie pola podstawowego uwierzytelniania (nazwa użytkownika, hasło, URL serwera).',
    'LBL_API_KEY_REQUIRED' => 'Wprowadź klucz API.',
    'LBL_USING_SAVED_API_KEY' => 'Używany jest wcześniej zapisany klucz API.',
    'LBL_UNKNOWN_AUTH_METHOD' => 'Nieznana metoda uwierzytelniania',
    'LBL_SELECT_CALENDAR_SOURCE_FIRST' => 'Najpierw wybierz źródło kalendarza.',

    // Connection test messages
    'LBL_CALENDAR' => 'Kalendarz',
    'LBL_SUCCESSFUL' => 'Pomyślnie',
    'LBL_FAILED' => 'Nieudany',
    'LBL_CONNECTION_TEST' => 'Test połączenia',
    'LBL_YES' => 'Tak',
    'LBL_NO' => 'Nie',
    'LBL_FOUND_CALENDARS' => 'Znaleziono kalendarzy: {count}.',
    'LBL_CONNECTION_TEST_RESPONSE_ERROR' => 'Wystąpił błąd podczas przetwarzania odpowiedzi testu połączenia. Sprawdź logi, aby poznać szczegóły.',
    'LBL_CONNECTION_TEST_HTTP_ERROR' => 'Test połączenia nie powiódł się ze statusem HTTP',
    'LBL_CONNECTION_NETWORK_ERROR' => 'Wystąpił błąd sieci podczas testowania połączenia z kalendarzem. Spróbuj ponownie.',
    'LBL_CONNECTION_TEST_SUCCESS_MESSAGE' => 'Test połączenia zakończony pomyślnie.<br>Twoje dane uwierzytelniające są prawidłowe, a kalendarz jest dostępny.',
    'LBL_DUPLICATE_CALENDAR_ERROR' => 'Ten kalendarz jest już połączony z kontem',

    // Authentication method error messages
    'LBL_AUTH_METHOD_ERROR' => 'Błąd podczas ustalania metody uwierzytelniania',
    'LBL_AUTH_METHOD_PARSE_ERROR' => 'Błąd podczas analizowania odpowiedzi metody uwierzytelniania',
    'LBL_AUTH_METHOD_GET_ERROR' => 'Błąd podczas pobierania metody uwierzytelniania dla źródła',

    // Dialog labels
    'LBL_NOTIFICATION' => 'Powiadomienie',
    'LBL_CONFIRM' => 'Potwierdź',
    'LBL_ARE_YOU_SURE' => 'Czy jesteś pewien?',

    // Sync status enum translations
    'LBL_SYNC_STATUS_IN_PROGRESS' => 'W realizacji',
    'LBL_SYNC_STATUS_SUCCESS' => 'Zakończone powodzeniem',
    'LBL_SYNC_STATUS_WARNING' => 'Ostrzeżenie',
    'LBL_SYNC_STATUS_ERROR' => 'Błąd',

    // Sync message enum translations
    'LBL_SYNC_MSG_SYNC_COMPLETE' => 'Zsynchronizowano wszystkie spotkania.',
    'LBL_SYNC_MSG_UP_TO_DATE' => 'Brak nowych spotkań do synchronizacji.',
    'LBL_SYNC_MSG_MEETINGS_FAILED' => 'Nie udało się zsynchronizować niektórych spotkań. Sprawdź logi.',
    'LBL_SYNC_MSG_SYNC_PARTIAL' => 'Zsynchronizowano część spotkań. Pozostałe oczekują z powodu limitów.',
    'LBL_SYNC_MSG_SYNC_ERROR' => 'Błąd synchronizacji. Sprawdź logi.',
    'LBL_SYNC_MSG_TOKEN_EXPIRED' => 'Token uwierzytelniający wygasł.',
    'LBL_SYNC_MSG_CONNECTION_ERROR' => 'Błąd połączenia.',
    'LBL_SYNC_MSG_CALENDAR_NOT_FOUND' => 'Nie znaleziono kalendarza.',

    // Relationship labels
    'LBL_MEETINGS' => 'Spotkania',
];
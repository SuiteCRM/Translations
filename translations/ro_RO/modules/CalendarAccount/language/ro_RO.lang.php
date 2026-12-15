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
    'LBL_ASSIGNED_TO_ID' => 'Id atribuit utilizatorului',
    'LBL_ASSIGNED_TO_NAME' => 'Atrbuit lui',
    'LBL_DATE_ENTERED' => 'Data intrare',
    'LBL_DATE_MODIFIED' => 'Data modificare',
    'LBL_MODIFIED' => 'Modificat de',
    'LBL_MODIFIED_NAME' => 'Modificat de Nume',
    'LBL_CREATED' => 'Creat de',
    'LBL_CREATED_USER' => 'Creat de utilizator',
    'LBL_MODIFIED_USER' => 'Modificat de utilizator',
    'LBL_DESCRIPTION' => 'Descriere: ',
    'LBL_DELETED' => 'Șters',

    // Security groups
    'LBL_SECURITYGROUPS' => 'Grupuri securitate',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Grupuri de securitate',

    // List view labels
    'LBL_LIST_NAME' => 'Prenume',
    'LBL_LIST_DELETE' => 'Ștergeți',
    'LBL_EDIT_BUTTON' => 'Editați',
    'LBL_REMOVE' => 'Înlătură',
    'LBL_ASCENDING' => 'Ascendent',
    'LBL_DESCENDING' => 'Descendent',

    // Email opt-in labels
    'LBL_OPT_IN' => 'Înscrieți-vă',
    'LBL_OPT_IN_PENDING_EMAIL_NOT_SENT' => 'În așteptare confirmarea înscrierii, confirmarea înscrierii nu a fost trimisă',
    'LBL_OPT_IN_PENDING_EMAIL_SENT' => 'În așteptare Confirmare înscriere, Confirmare înscriere trimisă',
    'LBL_OPT_IN_CONFIRMED' => 'Utilizatorul s-a înscris',

    // Subpanel titles
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Vezi istoric',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activitati',
    'LBL_CALENDARACCOUNT_SUBPANEL_TITLE' => 'Conturi calendar',
    'LBL_MEETINGS_SUBPANEL_TITLE' => 'Întâlniri sincronizate',

    // Import links
    'LNK_IMPORT_CALENDARACCOUNT' => 'Importă conturi de calendar',

    // Additional menu links
    'LNK_LIST_CREATE_NEW_GROUP' => 'Creează grup nou',
    'LNK_LIST_CREATE_NEW_PERSONAL' => 'Creează cont personal de calendar',
    'LNK_LIST_INBOUND_EMAILS' => 'E-mailuri primite',
    'LNK_LIST_OUTBOUND_EMAILS' => 'E-mailuri trimise',
    'LNK_LIST_EXTERNAL_OAUTH_PROVIDERS' => 'Furnizori externi OAuth',
    'LNK_LIST_EXTERNAL_OAUTH_CONNECTIONS' => 'Conexiuni OAuth externe',

    // Basic module labels
    'LBL_MODULE_NAME' => 'Conturi calendar',
    'LBL_MODULE_TITLE' => 'Conturi calendar',
    'LBL_LIST_FORM_TITLE' => 'Listă conturi de calendar',
    'LBL_SEARCH_FORM_TITLE' => 'Caută conturi de calendar',
    'LBL_NEW_FORM_TITLE' => 'Cont de calendar nou',
    'LBL_HOMEPAGE_TITLE' => 'Conturile mele de calendar',

    // Navigation links
    'LNK_NEW_RECORD' => 'Creează cont de calendar',
    'LNK_LIST' => 'Vizualizează conturile de calendar',

    // Standard fields
    'LBL_NAME' => 'Nume: ',
    'LBL_ID' => 'ID-ul',
    'LBL_TYPE' => 'Tip',
    'LBL_SOURCE' => 'Sursă calendar',

    // OAuth2 Fields
    'LBL_OAUTH_CONNECTION' => 'Conexiune OAuth',
    'LBL_CONNECT_OAUTH' => 'Conectează OAuth',

    // Basic Auth Fields
    'LBL_USERNAME' => 'Nume utilizator',
    'LBL_PASSWORD' => 'Parolă',
    'LBL_SERVER_URL' => 'URL server',
    'LBL_TEST_CONNECTION' => 'Testează conexiunea',

    // API Key Fields
    'LBL_API_KEY' => 'Cheie API',
    'LBL_API_ENDPOINT' => 'Endpoint API',
    'LBL_VALIDATE_API' => 'Validează API',

    // Calendar User Fields
    'LBL_CALENDAR_USER_ID' => 'ID utilizator calendar',
    'LBL_CALENDAR_USER_NAME' => 'Utilizator calendar',
    'LBL_CALENDAR_USER' => 'Utilizator calendar',

    // Auth Actions
    'LBL_AUTH_ACTIONS' => 'Acțiuni de autentificare',

    // Panel Labels
    'LBL_SYNC_STATUS' => 'Stare sincronizare',

    // Connection Status Fields
    'LBL_LAST_CONNECTION_STATUS' => 'Test reușit',
    'LBL_LAST_CONNECTION_TEST' => 'Ultimul test de conexiune',
    'LBL_LAST_SYNC_ATTEMPT_DATE' => 'Ultima încercare de sincronizare',
    'LBL_LAST_SYNC_ATTEMPT_STATUS' => 'Stare sincronizare',
    'LBL_LAST_SYNC_ATTEMPT_MESSAGE' => 'Mesaj sincronizare',
    'LBL_LAST_SYNC_DATE' => 'Data ultimei sincronizări',
    'LBL_EXTERNAL_CALENDAR_ID' => 'ID calendar extern',
    'LBL_DUPLICATE_EXTERNAL_CALENDAR' => 'Acest calendar extern este deja conectat la contul',

    // Sync Actions
    'LBL_SYNC_NOW' => 'Sincronizează acum',
    'LBL_SYNC_NOW_TITLE' => 'Sincronizează acest cont de calendar acum',
    'LBL_SYNC_NOW_CONFIRM' => 'Sigur doriți să sincronizați acest cont de calendar acum?',
    'LBL_NO_ACCOUNT_ID' => 'Nu a fost furnizat niciun ID de cont de calendar',
    'LBL_SYNCING' => 'Se sincronizează...',
    'LBL_NETWORK_ERROR' => 'A apărut o eroare de rețea la sincronizarea contului de calendar. Vă rugăm să încercați din nou.',
    'LBL_UNKNOWN' => 'Necunoscut',
    'LBL_NOW' => 'acum',
    'LBL_SYNC_SUCCESS' => 'Sincronizarea calendarului s-a finalizat cu succes',
    'LBL_SYNC_FAILED' => 'Sincronizarea a eșuat',
    'LBL_SYNC_FAILED_DEFAULT' => 'Sincronizarea calendarului a eșuat. Verificați jurnalele pentru detalii.',
    'LBL_SYNC_RESPONSE_ERROR' => 'A apărut o eroare la procesarea răspunsului de sincronizare. Verificați jurnalele pentru detalii.',
    'LBL_SYNC_IN_PROGRESS' => 'Sincronizarea este deja în curs. Vă rugăm așteptați...',
    'LBL_SYNC_IN_PROGRESS_MESSAGE' => 'Se sincronizează evenimentele din calendar. Aceasta poate dura ceva timp...',
    'LBL_PLEASE_WAIT' => 'Vă rugăm așteptați',
    // Permission and validation messages
    'LBL_NO_ACCESS' => 'Nu aveți permisiunea de a efectua această acțiune.',
    'LBL_ALREADY_HAS_PERSONAL_ACCOUNT' => 'Acest utilizator are deja un cont personal de calendar.',
    'LBL_ADMIN_ONLY_GROUP_ACCOUNT' => 'Doar administratorii pot crea conturi de calendar de grup.',
    'LBL_CALENDAR_USER_OWNERSHIP_REQUIRED' => 'Numai administratorii pot crea sau edita conturi de calendar pentru alți utilizatori.',

    // Authentication validation messages
    'LBL_OAUTH_CONNECTION_REQUIRED' => 'Vă rugăm să selectați mai întâi o conexiune OAuth.',
    'LBL_BASIC_AUTH_FIELDS_REQUIRED' => 'Vă rugăm să completați toate câmpurile de autentificare de bază (nume utilizator, parolă, URL server).',
    'LBL_API_KEY_REQUIRED' => 'Vă rugăm să introduceți o cheie API.',
    'LBL_USING_SAVED_API_KEY' => 'Se folosește cheia API salvată anterior.',
    'LBL_UNKNOWN_AUTH_METHOD' => 'Metodă de autentificare necunoscută',
    'LBL_SELECT_CALENDAR_SOURCE_FIRST' => 'Vă rugăm să selectați mai întâi o sursă de calendar.',

    // Connection test messages
    'LBL_CALENDAR' => 'Calendar',
    'LBL_SUCCESSFUL' => 'Terminare cu succes',
    'LBL_FAILED' => 'Eșuat',
    'LBL_CONNECTION_TEST' => 'Test conexiune',
    'LBL_YES' => 'Da',
    'LBL_NO' => 'Nu',
    'LBL_FOUND_CALENDARS' => 'S-au găsit {count} calendare.',
    'LBL_CONNECTION_TEST_RESPONSE_ERROR' => 'A apărut o eroare la procesarea răspunsului testului de conexiune. Verificați jurnalele pentru detalii.',
    'LBL_CONNECTION_TEST_HTTP_ERROR' => 'Testul de conexiune a eșuat cu starea HTTP',
    'LBL_CONNECTION_NETWORK_ERROR' => 'A apărut o eroare de rețea la testarea conexiunii la calendar. Vă rugăm să încercați din nou.',
    'LBL_CONNECTION_TEST_SUCCESS_MESSAGE' => 'Testul de conexiune s-a finalizat cu succes.<br>Datele dvs. de autentificare sunt valide, iar calendarul este accesibil.',
    'LBL_DUPLICATE_CALENDAR_ERROR' => 'Acest calendar este deja conectat la contul',

    // Authentication method error messages
    'LBL_AUTH_METHOD_ERROR' => 'Eroare la determinarea metodei de autentificare',
    'LBL_AUTH_METHOD_PARSE_ERROR' => 'Eroare la analizarea răspunsului metodei de autentificare',
    'LBL_AUTH_METHOD_GET_ERROR' => 'Eroare la obținerea metodei de autentificare pentru sursă',

    // Dialog labels
    'LBL_NOTIFICATION' => 'Notificare',
    'LBL_CONFIRM' => 'Confirmă',
    'LBL_ARE_YOU_SURE' => 'Sigur?',

    // Sync status enum translations
    'LBL_SYNC_STATUS_IN_PROGRESS' => 'În curs',
    'LBL_SYNC_STATUS_SUCCESS' => 'Succes',
    'LBL_SYNC_STATUS_WARNING' => 'Avertizare',
    'LBL_SYNC_STATUS_ERROR' => 'Eroare',

    // Sync message enum translations
    'LBL_SYNC_MSG_SYNC_COMPLETE' => 'Toate întâlnirile au fost sincronizate.',
    'LBL_SYNC_MSG_UP_TO_DATE' => 'Nu există întâlniri noi de sincronizat.',
    'LBL_SYNC_MSG_MEETINGS_FAILED' => 'Unele întâlniri nu s-au sincronizat. Verificați jurnalele.',
    'LBL_SYNC_MSG_SYNC_PARTIAL' => 'Unele întâlniri au fost sincronizate. Altele sunt în așteptare din cauza limitelor.',
    'LBL_SYNC_MSG_SYNC_ERROR' => 'Eroare de sincronizare. Verificați jurnalele.',
    'LBL_SYNC_MSG_TOKEN_EXPIRED' => 'Tokenul de autentificare a expirat.',
    'LBL_SYNC_MSG_CONNECTION_ERROR' => 'Eroare de conexiune.',
    'LBL_SYNC_MSG_CALENDAR_NOT_FOUND' => 'Calendarul nu a fost găsit.',

    // Relationship labels
    'LBL_MEETINGS' => 'Întâlniri',
];
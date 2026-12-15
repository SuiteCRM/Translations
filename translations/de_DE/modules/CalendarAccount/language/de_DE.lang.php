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
    'LBL_ASSIGNED_TO_ID' => 'Zugewiesene Benutzer-ID',
    'LBL_ASSIGNED_TO_NAME' => 'Zugewiesen an',
    'LBL_DATE_ENTERED' => 'Erstellt am',
    'LBL_DATE_MODIFIED' => 'Geändert am',
    'LBL_MODIFIED' => 'Geändert von',
    'LBL_MODIFIED_NAME' => 'Geändert von (Name)',
    'LBL_CREATED' => 'Erstellt von',
    'LBL_CREATED_USER' => 'Erstellt vom Benutzer',
    'LBL_MODIFIED_USER' => 'Geändert von Benutzer',
    'LBL_DESCRIPTION' => 'Beschreibung',
    'LBL_DELETED' => 'Gelöscht',

    // Security groups
    'LBL_SECURITYGROUPS' => 'Sicherheitsgruppen',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Sicherheitsgruppen',

    // List view labels
    'LBL_LIST_NAME' => 'Name',
    'LBL_LIST_DELETE' => 'Löschen',
    'LBL_EDIT_BUTTON' => 'Bearbeiten',
    'LBL_REMOVE' => 'Entfernen',
    'LBL_ASCENDING' => 'Aufsteigend',
    'LBL_DESCENDING' => 'Absteigend',

    // Email opt-in labels
    'LBL_OPT_IN' => 'Einwilligung',
    'LBL_OPT_IN_PENDING_EMAIL_NOT_SENT' => 'Einwilligung ausstehend, Bestätigung der Einwilligung nicht gesendet',
    'LBL_OPT_IN_PENDING_EMAIL_SENT' => 'Einwilligung ausstehend, Bestätigung der Einwilligung gesendet',
    'LBL_OPT_IN_CONFIRMED' => 'Opt-in bestätigt',

    // Subpanel titles
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Verlauf anzeigen',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Aktivitäten',
    'LBL_CALENDARACCOUNT_SUBPANEL_TITLE' => 'Kalenderkonten',
    'LBL_MEETINGS_SUBPANEL_TITLE' => 'Synchronisierte Meetings',

    // Import links
    'LNK_IMPORT_CALENDARACCOUNT' => 'Kalenderkonten importieren',

    // Additional menu links
    'LNK_LIST_CREATE_NEW_GROUP' => 'Neue Gruppe erstellen',
    'LNK_LIST_CREATE_NEW_PERSONAL' => 'Persönliches Kalenderkonto erstellen',
    'LNK_LIST_INBOUND_EMAILS' => 'Eingehende E-Mails',
    'LNK_LIST_OUTBOUND_EMAILS' => 'Ausgehende E-Mails',
    'LNK_LIST_EXTERNAL_OAUTH_PROVIDERS' => 'Externe OAuth-Anbieter',
    'LNK_LIST_EXTERNAL_OAUTH_CONNECTIONS' => 'Externe OAuth-Verbindungen',

    // Basic module labels
    'LBL_MODULE_NAME' => 'Kalenderkonten',
    'LBL_MODULE_TITLE' => 'Kalenderkonten',
    'LBL_LIST_FORM_TITLE' => 'Kalenderkontenliste',
    'LBL_SEARCH_FORM_TITLE' => 'Kalenderkonten suchen',
    'LBL_NEW_FORM_TITLE' => 'Neues Kalenderkonto',
    'LBL_HOMEPAGE_TITLE' => 'Meine Kalenderkonten',

    // Navigation links
    'LNK_NEW_RECORD' => 'Kalenderkonto erstellen',
    'LNK_LIST' => 'Kalenderkonten anzeigen',

    // Standard fields
    'LBL_NAME' => 'Name',
    'LBL_ID' => 'ID',
    'LBL_TYPE' => 'Typ',
    'LBL_SOURCE' => 'Kalenderquelle',

    // OAuth2 Fields
    'LBL_OAUTH_CONNECTION' => 'OAuth-Verbindung',
    'LBL_CONNECT_OAUTH' => 'OAuth verbinden',

    // Basic Auth Fields
    'LBL_USERNAME' => 'Benutzername',
    'LBL_PASSWORD' => 'Passwort',
    'LBL_SERVER_URL' => 'Server-URL',
    'LBL_TEST_CONNECTION' => 'Verbindung testen',

    // API Key Fields
    'LBL_API_KEY' => 'API-Schlüssel',
    'LBL_API_ENDPOINT' => 'API-Endpunkt',
    'LBL_VALIDATE_API' => 'API validieren',

    // Calendar User Fields
    'LBL_CALENDAR_USER_ID' => 'Kalenderbenutzer-ID',
    'LBL_CALENDAR_USER_NAME' => 'Kalenderbenutzer',
    'LBL_CALENDAR_USER' => 'Kalenderbenutzer',

    // Auth Actions
    'LBL_AUTH_ACTIONS' => 'Authentifizierungsaktionen',

    // Panel Labels
    'LBL_SYNC_STATUS' => 'Synchronisierungsstatus',

    // Connection Status Fields
    'LBL_LAST_CONNECTION_STATUS' => 'Test erfolgreich',
    'LBL_LAST_CONNECTION_TEST' => 'Letzter Verbindungstest',
    'LBL_LAST_SYNC_ATTEMPT_DATE' => 'Letzter Synchronisierungsversuch',
    'LBL_LAST_SYNC_ATTEMPT_STATUS' => 'Synchronisierungsstatus',
    'LBL_LAST_SYNC_ATTEMPT_MESSAGE' => 'Synchronisierungsmeldung',
    'LBL_LAST_SYNC_DATE' => 'Datum der letzten Synchronisierung',
    'LBL_EXTERNAL_CALENDAR_ID' => 'ID des externen Kalenders',
    'LBL_DUPLICATE_EXTERNAL_CALENDAR' => 'Dieser externe Kalender ist bereits mit dem Konto verbunden',

    // Sync Actions
    'LBL_SYNC_NOW' => 'Jetzt synchronisieren',
    'LBL_SYNC_NOW_TITLE' => 'Dieses Kalenderkonto jetzt synchronisieren',
    'LBL_SYNC_NOW_CONFIRM' => 'Möchten Sie dieses Kalenderkonto wirklich jetzt synchronisieren?',
    'LBL_NO_ACCOUNT_ID' => 'Keine Kalenderkonto-ID angegeben',
    'LBL_SYNCING' => 'Synchronisierung läuft...',
    'LBL_NETWORK_ERROR' => 'Beim Synchronisieren des Kalenderkontos ist ein Netzwerkfehler aufgetreten. Bitte versuchen Sie es erneut.',
    'LBL_UNKNOWN' => 'Unbekannt',
    'LBL_NOW' => 'jetzt',
    'LBL_SYNC_SUCCESS' => 'Kalendersynchronisierung erfolgreich abgeschlossen',
    'LBL_SYNC_FAILED' => 'Synchronisierung fehlgeschlagen',
    'LBL_SYNC_FAILED_DEFAULT' => 'Die Kalendersynchronisierung ist fehlgeschlagen. Details finden Sie in den Protokollen.',
    'LBL_SYNC_RESPONSE_ERROR' => 'Beim Verarbeiten der Synchronisierungsantwort ist ein Fehler aufgetreten. Details finden Sie in den Protokollen.',
    'LBL_SYNC_IN_PROGRESS' => 'Synchronisierung läuft bereits. Bitte warten...',
    'LBL_SYNC_IN_PROGRESS_MESSAGE' => 'Kalenderereignisse werden synchronisiert. Dies kann eine Weile dauern...',
    'LBL_PLEASE_WAIT' => 'Bitte warten',
    // Permission and validation messages
    'LBL_NO_ACCESS' => 'Sie haben keine Berechtigung, diese Aktion auszuführen.',
    'LBL_ALREADY_HAS_PERSONAL_ACCOUNT' => 'Dieser Benutzer hat bereits ein persönliches Kalenderkonto.',
    'LBL_ADMIN_ONLY_GROUP_ACCOUNT' => 'Nur Administratoren können Gruppenkalenderkonten erstellen.',
    'LBL_CALENDAR_USER_OWNERSHIP_REQUIRED' => 'Nur Administratoren können Kalenderkonten für andere Benutzer erstellen oder bearbeiten.',

    // Authentication validation messages
    'LBL_OAUTH_CONNECTION_REQUIRED' => 'Bitte wählen Sie zuerst eine OAuth-Verbindung aus.',
    'LBL_BASIC_AUTH_FIELDS_REQUIRED' => 'Bitte füllen Sie alle Felder für die Basisauthentifizierung aus (Benutzername, Passwort, Server-URL).',
    'LBL_API_KEY_REQUIRED' => 'Bitte geben Sie einen API-Schlüssel ein.',
    'LBL_USING_SAVED_API_KEY' => 'Zuvor gespeicherter API-Schlüssel wird verwendet.',
    'LBL_UNKNOWN_AUTH_METHOD' => 'Unbekannte Authentifizierungsmethode',
    'LBL_SELECT_CALENDAR_SOURCE_FIRST' => 'Bitte wählen Sie zuerst eine Kalenderquelle aus.',

    // Connection test messages
    'LBL_CALENDAR' => 'Kalender',
    'LBL_SUCCESSFUL' => 'Erfolgreich',
    'LBL_FAILED' => 'Fehlgeschlagen',
    'LBL_CONNECTION_TEST' => 'Verbindungstest',
    'LBL_YES' => 'Ja',
    'LBL_NO' => 'Nein',
    'LBL_FOUND_CALENDARS' => '{count} Kalender gefunden.',
    'LBL_CONNECTION_TEST_RESPONSE_ERROR' => 'Beim Verarbeiten der Antwort des Verbindungstests ist ein Fehler aufgetreten. Details finden Sie in den Protokollen.',
    'LBL_CONNECTION_TEST_HTTP_ERROR' => 'Verbindungstest mit HTTP-Status fehlgeschlagen',
    'LBL_CONNECTION_NETWORK_ERROR' => 'Beim Testen der Kalenderverbindung ist ein Netzwerkfehler aufgetreten. Bitte versuchen Sie es erneut.',
    'LBL_CONNECTION_TEST_SUCCESS_MESSAGE' => 'Verbindungstest erfolgreich abgeschlossen.<br>Ihre Zugangsdaten sind gültig und der Kalender ist erreichbar.',
    'LBL_DUPLICATE_CALENDAR_ERROR' => 'Dieser Kalender ist bereits mit dem Konto verbunden',

    // Authentication method error messages
    'LBL_AUTH_METHOD_ERROR' => 'Fehler beim Ermitteln der Authentifizierungsmethode',
    'LBL_AUTH_METHOD_PARSE_ERROR' => 'Fehler beim Auswerten der Antwort zur Authentifizierungsmethode',
    'LBL_AUTH_METHOD_GET_ERROR' => 'Fehler beim Abrufen der Authentifizierungsmethode für die Quelle',

    // Dialog labels
    'LBL_NOTIFICATION' => 'Benachrichtigung',
    'LBL_CONFIRM' => 'Bestätigen',
    'LBL_ARE_YOU_SURE' => 'Sind Sie sicher?',

    // Sync status enum translations
    'LBL_SYNC_STATUS_IN_PROGRESS' => 'In Bearbeitung',
    'LBL_SYNC_STATUS_SUCCESS' => 'Erfolg',
    'LBL_SYNC_STATUS_WARNING' => 'Warnung',
    'LBL_SYNC_STATUS_ERROR' => 'Fehler',

    // Sync message enum translations
    'LBL_SYNC_MSG_SYNC_COMPLETE' => 'Alle Meetings synchronisiert.',
    'LBL_SYNC_MSG_UP_TO_DATE' => 'Keine neuen Meetings zu synchronisieren.',
    'LBL_SYNC_MSG_MEETINGS_FAILED' => 'Einige Meetings konnten nicht synchronisiert werden. Prüfen Sie die Protokolle.',
    'LBL_SYNC_MSG_SYNC_PARTIAL' => 'Einige Meetings synchronisiert. Weitere ausstehend aufgrund von Limits.',
    'LBL_SYNC_MSG_SYNC_ERROR' => 'Synchronisierungsfehler. Prüfen Sie die Protokolle.',
    'LBL_SYNC_MSG_TOKEN_EXPIRED' => 'Authentifizierungstoken abgelaufen.',
    'LBL_SYNC_MSG_CONNECTION_ERROR' => 'Verbindungsfehler.',
    'LBL_SYNC_MSG_CALENDAR_NOT_FOUND' => 'Kalender nicht gefunden.',

    // Relationship labels
    'LBL_MEETINGS' => 'Besprechungen',
];
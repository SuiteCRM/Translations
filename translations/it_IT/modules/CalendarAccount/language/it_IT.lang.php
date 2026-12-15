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
    'LBL_ASSIGNED_TO_ID' => 'Id Utente Assegnato',
    'LBL_ASSIGNED_TO_NAME' => 'Assegnato a:',
    'LBL_DATE_ENTERED' => 'Data Creazione',
    'LBL_DATE_MODIFIED' => 'Data Modifica',
    'LBL_MODIFIED' => 'Modificato Da',
    'LBL_MODIFIED_NAME' => 'Modificato da Nome',
    'LBL_CREATED' => 'Creato da',
    'LBL_CREATED_USER' => 'Creato dall\'utente',
    'LBL_MODIFIED_USER' => 'Modificato dall\'utente',
    'LBL_DESCRIPTION' => 'Descrizione',
    'LBL_DELETED' => 'Eliminato',

    // Security groups
    'LBL_SECURITYGROUPS' => 'Gruppi di Sicurezza',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Gruppi di Sicurezza',

    // List view labels
    'LBL_LIST_NAME' => 'Nome Contatto',
    'LBL_LIST_DELETE' => 'Cancella',
    'LBL_EDIT_BUTTON' => 'Modifica',
    'LBL_REMOVE' => 'Cancella',
    'LBL_ASCENDING' => 'Crescente',
    'LBL_DESCENDING' => 'Decrescente',

    // Email opt-in labels
    'LBL_OPT_IN' => 'Iscrizione',
    'LBL_OPT_IN_PENDING_EMAIL_NOT_SENT' => 'In attesa di Conferma dell\'iscrizione, Conferma iscrizione non inviata',
    'LBL_OPT_IN_PENDING_EMAIL_SENT' => 'In attesa di Conferma dell\'iscrizione, Conferma iscrizione inviata',
    'LBL_OPT_IN_CONFIRMED' => 'Iscritto',

    // Subpanel titles
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Vedi log cambiamenti',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Attività',
    'LBL_CALENDARACCOUNT_SUBPANEL_TITLE' => 'Account Calendario',
    'LBL_MEETINGS_SUBPANEL_TITLE' => 'Riunioni sincronizzate',

    // Import links
    'LNK_IMPORT_CALENDARACCOUNT' => 'Importa Account calendario',

    // Additional menu links
    'LNK_LIST_CREATE_NEW_GROUP' => 'Crea nuovo gruppo',
    'LNK_LIST_CREATE_NEW_PERSONAL' => 'Crea Account calendario personale',
    'LNK_LIST_INBOUND_EMAILS' => 'Email in entrata',
    'LNK_LIST_OUTBOUND_EMAILS' => 'Email in uscita',
    'LNK_LIST_EXTERNAL_OAUTH_PROVIDERS' => 'Provider OAuth Esterni',
    'LNK_LIST_EXTERNAL_OAUTH_CONNECTIONS' => 'Connessioni OAuth Esterne',

    // Basic module labels
    'LBL_MODULE_NAME' => 'Account Calendario',
    'LBL_MODULE_TITLE' => 'Account Calendario',
    'LBL_LIST_FORM_TITLE' => 'Elenco Account calendario',
    'LBL_SEARCH_FORM_TITLE' => 'Cerca Account calendario',
    'LBL_NEW_FORM_TITLE' => 'Nuovo Account calendario',
    'LBL_HOMEPAGE_TITLE' => 'I miei Account calendario',

    // Navigation links
    'LNK_NEW_RECORD' => 'Crea Account calendario',
    'LNK_LIST' => 'Visualizza Account calendario',

    // Standard fields
    'LBL_NAME' => 'Nome',
    'LBL_ID' => 'ID',
    'LBL_TYPE' => 'Tipo',
    'LBL_SOURCE' => 'Origine del calendario',

    // OAuth2 Fields
    'LBL_OAUTH_CONNECTION' => 'Connessione OAuth',
    'LBL_CONNECT_OAUTH' => 'Connetti OAuth',

    // Basic Auth Fields
    'LBL_USERNAME' => 'Utente per Autenticazione',
    'LBL_PASSWORD' => 'Password',
    'LBL_SERVER_URL' => 'URL del server',
    'LBL_TEST_CONNECTION' => 'Verifica connessione',

    // API Key Fields
    'LBL_API_KEY' => 'Chiave API',
    'LBL_API_ENDPOINT' => 'Endpoint API',
    'LBL_VALIDATE_API' => 'Convalida API',

    // Calendar User Fields
    'LBL_CALENDAR_USER_ID' => 'ID utente del calendario',
    'LBL_CALENDAR_USER_NAME' => 'Utente del calendario',
    'LBL_CALENDAR_USER' => 'Utente del calendario',

    // Auth Actions
    'LBL_AUTH_ACTIONS' => 'Azioni di autenticazione',

    // Panel Labels
    'LBL_SYNC_STATUS' => 'Stato della sincronizzazione',

    // Connection Status Fields
    'LBL_LAST_CONNECTION_STATUS' => 'Verifica riuscita',
    'LBL_LAST_CONNECTION_TEST' => 'Ultima verifica della connessione',
    'LBL_LAST_SYNC_ATTEMPT_DATE' => 'Ultimo tentativo di sincronizzazione',
    'LBL_LAST_SYNC_ATTEMPT_STATUS' => 'Stato della sincronizzazione',
    'LBL_LAST_SYNC_ATTEMPT_MESSAGE' => 'Messaggio di sincronizzazione',
    'LBL_LAST_SYNC_DATE' => 'Data dell\'ultima sincronizzazione',
    'LBL_EXTERNAL_CALENDAR_ID' => 'ID del calendario esterno',
    'LBL_DUPLICATE_EXTERNAL_CALENDAR' => 'Questo calendario esterno è già connesso all\'account',

    // Sync Actions
    'LBL_SYNC_NOW' => 'Sincronizza ora',
    'LBL_SYNC_NOW_TITLE' => 'Sincronizza ora questo Account calendario',
    'LBL_SYNC_NOW_CONFIRM' => 'Vuoi sincronizzare ora questo Account calendario?',
    'LBL_NO_ACCOUNT_ID' => 'Nessun ID dell\'Account calendario fornito',
    'LBL_SYNCING' => 'Sincronizzazione in corso...',
    'LBL_NETWORK_ERROR' => 'Si è verificato un errore di rete durante la sincronizzazione dell\'Account calendario. Riprova.',
    'LBL_UNKNOWN' => 'Sconosciuto',
    'LBL_NOW' => 'adesso',
    'LBL_SYNC_SUCCESS' => 'Sincronizzazione del calendario completata con successo',
    'LBL_SYNC_FAILED' => 'Sincronizzazione non riuscita',
    'LBL_SYNC_FAILED_DEFAULT' => 'Sincronizzazione del calendario non riuscita. Controlla i log per i dettagli.',
    'LBL_SYNC_RESPONSE_ERROR' => 'Si è verificato un errore durante l\'elaborazione della risposta di sincronizzazione. Controlla i log per i dettagli.',
    'LBL_SYNC_IN_PROGRESS' => 'Sincronizzazione già in corso. Attendi...',
    'LBL_SYNC_IN_PROGRESS_MESSAGE' => 'Sincronizzazione degli eventi del calendario in corso. Potrebbe richiedere del tempo...',
    'LBL_PLEASE_WAIT' => 'Attendi',
    // Permission and validation messages
    'LBL_NO_ACCESS' => 'Non hai il permesso di eseguire questa azione.',
    'LBL_ALREADY_HAS_PERSONAL_ACCOUNT' => 'Questo utente ha già un Account calendario personale.',
    'LBL_ADMIN_ONLY_GROUP_ACCOUNT' => 'Solo gli amministratori possono creare Account calendario di gruppo.',
    'LBL_CALENDAR_USER_OWNERSHIP_REQUIRED' => 'Solo gli amministratori possono creare o modificare gli account calendario di altri utenti.',

    // Authentication validation messages
    'LBL_OAUTH_CONNECTION_REQUIRED' => 'Seleziona prima una connessione OAuth.',
    'LBL_BASIC_AUTH_FIELDS_REQUIRED' => 'Compila tutti i campi di autenticazione di base (nome utente, password, URL del server).',
    'LBL_API_KEY_REQUIRED' => 'Inserisci una chiave API.',
    'LBL_USING_SAVED_API_KEY' => 'Utilizzo della chiave API salvata in precedenza.',
    'LBL_UNKNOWN_AUTH_METHOD' => 'Metodo di autenticazione sconosciuto',
    'LBL_SELECT_CALENDAR_SOURCE_FIRST' => 'Seleziona prima un\'origine del calendario.',

    // Connection test messages
    'LBL_CALENDAR' => 'Calendario',
    'LBL_SUCCESSFUL' => 'Riuscito',
    'LBL_FAILED' => 'Fallito',
    'LBL_CONNECTION_TEST' => 'Verifica della connessione',
    'LBL_YES' => 'Sì',
    'LBL_NO' => 'No',
    'LBL_FOUND_CALENDARS' => 'Trovati {count} calendari.',
    'LBL_CONNECTION_TEST_RESPONSE_ERROR' => 'Si è verificato un errore durante l\'elaborazione della risposta della verifica della connessione. Controlla i log per i dettagli.',
    'LBL_CONNECTION_TEST_HTTP_ERROR' => 'Verifica della connessione non riuscita con stato HTTP',
    'LBL_CONNECTION_NETWORK_ERROR' => 'Si è verificato un errore di rete durante la verifica della connessione al calendario. Riprova.',
    'LBL_CONNECTION_TEST_SUCCESS_MESSAGE' => 'Verifica della connessione completata con successo.<br>Le tue credenziali sono valide e il calendario è accessibile.',
    'LBL_DUPLICATE_CALENDAR_ERROR' => 'Questo calendario è già connesso all\'account',

    // Authentication method error messages
    'LBL_AUTH_METHOD_ERROR' => 'Errore nella determinazione del metodo di autenticazione',
    'LBL_AUTH_METHOD_PARSE_ERROR' => 'Errore nell\'analisi della risposta del metodo di autenticazione',
    'LBL_AUTH_METHOD_GET_ERROR' => 'Errore nel recupero del metodo di autenticazione per l\'origine',

    // Dialog labels
    'LBL_NOTIFICATION' => 'Notifica',
    'LBL_CONFIRM' => 'Conferma',
    'LBL_ARE_YOU_SURE' => 'Sei sicuro?',

    // Sync status enum translations
    'LBL_SYNC_STATUS_IN_PROGRESS' => 'In corso',
    'LBL_SYNC_STATUS_SUCCESS' => 'Successo',
    'LBL_SYNC_STATUS_WARNING' => 'Avviso',
    'LBL_SYNC_STATUS_ERROR' => 'Errore:',

    // Sync message enum translations
    'LBL_SYNC_MSG_SYNC_COMPLETE' => 'Tutte le riunioni sincronizzate.',
    'LBL_SYNC_MSG_UP_TO_DATE' => 'Nessuna nuova riunione da sincronizzare.',
    'LBL_SYNC_MSG_MEETINGS_FAILED' => 'Alcune riunioni non sono state sincronizzate. Controlla i log.',
    'LBL_SYNC_MSG_SYNC_PARTIAL' => 'Alcune riunioni sono state sincronizzate. Alcune sono attesa a causa di limiti.',
    'LBL_SYNC_MSG_SYNC_ERROR' => 'Errore di sincronizzazione. Controlla i log.',
    'LBL_SYNC_MSG_TOKEN_EXPIRED' => 'Token di autenticazione scaduto.',
    'LBL_SYNC_MSG_CONNECTION_ERROR' => 'Errore di connessione.',
    'LBL_SYNC_MSG_CALENDAR_NOT_FOUND' => 'Calendario non trovato.',

    // Relationship labels
    'LBL_MEETINGS' => 'Appuntamenti',
];
<?php
/**
 *
 * SugarCRM Community Edition is a customer relationship management program developed by
 * SugarCRM, Inc. Copyright (C) 2004-2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SuiteCRM Ltd.
 * Copyright (C) 2011 - 2025 SuiteCRM Ltd.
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


    'LBL_RE' => 'RE:',

    'ERR_BAD_LOGIN_PASSWORD' => 'Nome Utente o Password Non Corretti',
    'ERR_INI_ZLIB' => 'Non è possibile bloccare temporaneamente la compressione Zlib. Le "Impostazioni Test" potrebbero essere incomplete.',
    'ERR_NO_IMAP' => 'Nessuna libreria IMAP trovata. Si prega di risolvere questo problema prima di continuare con le email in ingresso',
    'ERR_NO_OPTS_SAVED' => 'Nessuna impostazione ottimale è stata salvata con la vostra casella di posta in ingresso. Si prega di rivedere le impostazioni.',
    'ERR_TEST_MAILBOX' => 'Si prega di controllare le impostazioni e di riprovare.',
    'ERR_INVALID_PORT' => 'Porta non Valida',

    'LBL_ASSIGN_TO_USER' => 'Assegna all´Utente',
    'LBL_AUTOREPLY' => 'Modello di Risposta Automatica',
    'LBL_AUTOREPLY_HELP' => 'Seleziona una risposta automatica per notificare i mittenti dell´email che il loro messaggio è stato ricevuto.',
    'LBL_BASIC' => 'Configurazione Base',
    'LBL_CASE_MACRO' => 'Macro Reclamo',
    'LBL_CASE_MACRO_DESC' => 'Regolare la macro che sarà analizzata ed usata per collegare la email importata ad un Reclamo.',
    'LBL_CASE_MACRO_DESC2' => 'Imposta questo con qualsiasi valore, ma mantieni il <b>"%1"</b>',
    'LBL_CLOSE_POPUP' => 'Chiudi finestra',
    'LBL_CREATE_TEMPLATE' => 'Crea',
    'LBL_DELETE_SEEN' => 'Cancella le email lette dopo l´importazione',
    'LBL_EDIT_TEMPLATE' => 'Modifica',
    'LBL_EMAIL_OPTIONS' => 'Opzioni di gestione della posta elettronica',
    'LBL_EMAIL_BOUNCE_OPTIONS' => 'Opzioni di gestione Bounce-mail',
    'LBL_FILTER_DOMAIN_DESC' => 'Non inviare risposte automatiche a questo dominio.',
    'LBL_ASSIGN_TO_GROUP_FOLDER_DESC' => 'Assegnando un account email ad una cartella di gruppo si disabilita l´importazione automatica delle email.',
    'LBL_FILTER_DOMAIN' => 'Nessuna risposta automatica a questo dominio',
    'LBL_FIND_SSL_WARN' => '<br>Testare SSL può richiedere molto tempo. Si prega di essere pazienti.<br>',
    'LBL_FROM_ADDR' => 'Indirizzo Mittente',
    'LBL_FROM_ADDR_DESC' => 'L\'ndirizzo email fornito potrebbe non comparire nella sezione "Da" dell\'email inviata a causa di restrizioni imposte dal provider del servizio posta. In questi casi verrà utilizzato l\'indirizzo email impostato nel server di posta in uscita.', // as long as XTemplate doesn't support output escaping, transform quotes to html-entities right here (bug #48913)
    'LBL_FROM_NAME' => '"Da" Nome',
    'LBL_GROUP_QUEUE' => 'Assegna al Gruppo',
    'LBL_HOME' => 'Pagina iniziale',
    'LBL_LIST_MAILBOX_TYPE' => 'Utilizzo Casella di posta elettronica',
    'LBL_LIST_NAME' => 'Nome:',
    'LBL_LIST_GLOBAL_PERSONAL' => 'Tipo',
    'LBL_LIST_SERVER_URL' => 'Server Mail:',
    'LBL_SERVER_ADDRESS' => 'Indirizzo del server',
    'LBL_LIST_STATUS' => 'Stato',
    'LBL_LOGIN' => 'Utente per Autenticazione',
    'LBL_USERNAME' => 'Utente per Autenticazione',
    'LBL_MAILBOX_DEFAULT' => 'POSTA IN ARRIVO',
    'LBL_MAILBOX_SSL' => 'Utilizza SSL',
    'LBL_MAILBOX_TYPE' => 'Azioni Possibili',
    'LBL_DISTRIBUTION_METHOD' => 'Metodo di distribuzione',
    'LBL_CREATE_CASE_REPLY_TEMPLATE' => 'Creare un modello di risposta al reclamo',
    'LBL_CREATE_CASE_REPLY_TEMPLATE_HELP' => 'Seleziona una risposta automatica per notificare i mittenti dell´email che è stato creato un reclamo. L´oggetto dell´email contiene il numero del reclamo così come impostato nel campo Macro. Questa risposta viene inviata solamente quando il destinatario ha ricevuto la prima email.',
    'LBL_MAILBOX' => 'Cartella controllata',
    'LBL_PRIMARY_FOLDER' => 'Cartella principale',
    'LBL_TRASH_FOLDER' => 'Cestino',
    'LBL_SENT_FOLDER' => 'Cartelle Inviate',
    'LBL_SELECT' => 'Selezionare',
    'LBL_MARK_READ_NO' => 'Messaggi contrassegnati come cancellati dopo l´importazione',
    'LBL_MARK_READ_YES' => 'Email lasciata sul server dopo l´importazione',
    'LBL_MARK_READ' => 'Lascia Messaggi sul Server',
    'LBL_MAX_AUTO_REPLIES' => 'Numero di Risposte Automatiche',
    'LBL_MAX_AUTO_REPLIES_DESC' => 'Selezionare il numero massimo di risposte automatiche da inviare ad un unico indirizzo mail in 24 ore.',
    'LBL_PERSONAL_MODULE_NAME' => 'Account Mail Personale',
    'LBL_CREATE_CASE' => 'Crea Reclamo da Email',
    'LBL_CREATE_CASE_HELP' => 'Seleziona di creare automaticamente in SuiteCRM records del reclamo da emails in entrata.',
    'LBL_MODULE_NAME' => 'Configurazione Posta in Entrata',
    'LBL_BOUNCE_MODULE_NAME' => 'Casella per la gestione delle bounced emails',
    'LBL_MODULE_TITLE' => 'Posta in Arrivo',
    'LBL_NAME' => 'Nome',
    'LBL_NONE' => '--Nessuno--',
    'LBL_ONLY_SINCE_NO' => 'No. Verifica tutti i messaggi sul server.',
    'LBL_ONLY_SINCE_YES' => 'Sì.',
    'LBL_PASSWORD' => 'Password',
    'LBL_EMAIL_PASSWORD' => 'Password',
    'LBL_POP3_SUCCESS' => 'La verifica della connession POP3 ha dato esito positivo.',
    'LBL_POPUP_TITLE' => 'Impostazioni Test',
    'LBL_SELECT_SUBSCRIBED_FOLDERS' => 'Selezionare le cartelle sottoscritte',
    'LBL_SELECT_TRASH_FOLDERS' => 'Selezionare il cestino',
    'LBL_SELECT_SENT_FOLDERS' => 'Selezionare Cartelle inviate',
    'LBL_DELETED_FOLDERS_LIST' => 'Le seguenti cartelle %s o non esistono o sono state cancellate dal server',
    'LBL_PORT' => 'Porta dell´email Server',
    'LBL_REPLY_TO_NAME' => '"Rispondi a" Nome',
    'LBL_REPLY_TO_ADDR' => '"Rispondi a" Indirizzo',
    'LBL_SAME_AS_ABOVE' => 'Utilizzo Da Nome/Indirizzo',
    'LBL_SERVER_OPTIONS' => 'Impostazioni Avanzate',
    'LBL_SERVER_TYPE' => 'Protocollo email',
    'LBL_SERVER_PORT' => 'Porta dell´email Server',
    'LBL_SERVER_URL' => 'Indirizzo email',
    'LBL_SSL_DESC' => 'Se il server mail supporta le connessioni socket sicure, abilitandolo forzerai le connessioni SSL quando importerai le email.',
    'LBL_ASSIGN_TO_TEAM_DESC' => 'Il gruppo selezionato ha accesso all´account email. Se la cartella di gruppo è selezionata, il gruppo assegnato alla cartella di gruppo annullerà il gruppo selezionato.',
    'LBL_SSL' => 'Utilizza SSL',
    'LBL_STATUS' => 'Stato',
    'LBL_EMAIL_BODY_FILTERING' => 'Tipo di Filtro Corpo Email',
    'LBL_SYSTEM_DEFAULT' => 'Predefinito di sistema',
    'LBL_TEST_BUTTON_TITLE' => 'Test',
    'LBL_TEST_SETTINGS' => 'Prova Impostazioni',
    'LBL_TEST_CONNECTION_SETTINGS' => 'Prova Impostazioni di Connessione',
    'LBL_TEST_SUCCESSFUL' => 'Connessione completata con successo.',
    'LBL_TEST_WAIT_MESSAGE' => 'Un momento prego...',
    'LBL_WARN_IMAP_TITLE' => 'Avviso IMAP',
    'LBL_WARN_IMAP' => 'Avvisi:',
    'LBL_WARN_NO_IMAP' => 'Il PHP di questo sistema non ha le librerie IMAP (--with-imap=/path/to/imap_c-client_library). Contatta l´amministratore del server per risolvere il problema.',

    'LNK_LIST_CREATE_NEW_PERSONAL' => 'Nuovo Account email in entrata personale',
    'LNK_LIST_CREATE_NEW_GROUP' => 'Nuovo Account email in entrata di gruppo',
    'LNK_LIST_CREATE_NEW_CASES_TYPE' => 'Nuovo Account email per la gestione dei Reclami',
    'LNK_LIST_CREATE_NEW_BOUNCE' => 'Nuovo Account email per la gestione dei rimbalzi',
    'LNK_LIST_MAILBOXES' => 'Account di posta elettronica in entrata',
    'LNK_LIST_OUTBOUND_EMAILS' => 'Account di posta elettronica in uscita',
    'LNK_LIST_SCHEDULER' => 'Schedulazioni',
    'LNK_SEED_QUEUES' => 'Code seed dai Team',
    'LBL_GROUPFOLDER_ID' => 'Id Cartella di Gruppo',

    'LBL_ALLOW_OUTBOUND_GROUP_USAGE' => 'Permettere agli utenti di inviare email usando il Nome e l´Indirizzo "Da"',
    'LBL_ALLOW_OUTBOUND_GROUP_USAGE_DESC' => 'Quando questa opzione viene selezionata, il nome e l´indirizzo email del mittente associati a questo account email di gruppo appariranno come opzione del campo Da nelle email degli utenti che hanno accesso all´account email di gruppo.',
    'LBL_STATUS_ACTIVE' => 'Attivo',
    'LBL_STATUS_INACTIVE' => 'Inattivo',
    'LBL_IS_PERSONAL' => 'Personale',
    'LBL_IS_GROUP' => 'gruppo',
    'LBL_ENABLE_AUTO_IMPORT' => 'Importa emails automaticamente',
    'LBL_WARNING_CHANGING_AUTO_IMPORT' => 'Attenzione: stai modificando l´impostazione dell´import automatico che potrebbe comportare perdita di dati.',
    'LBL_WARNING_CHANGING_AUTO_IMPORT_WITH_CREATE_CASE' => 'Attenzione: l´import automatico deve essere attivato quando si creano automaticamente i reclami.',
    'LBL_LIST_TITLE_MY_DRAFTS' => 'Bozze',
    'LBL_LIST_TITLE_MY_INBOX' => 'Posta in arrivo',
    'LBL_LIST_TITLE_MY_SENT' => 'Email Inviata',
    'LBL_LIST_TITLE_MY_ARCHIVES' => 'Email Archiviate',
    'LNK_MY_DRAFTS' => 'Bozze',
    'LNK_MY_INBOX' => 'Emails',
    'LNK_VIEW_MY_INBOX' => 'Vedi Email',
    'LNK_QUICK_REPLY' => 'Rispondi',
    'LNK_SENT_EMAIL_LIST' => 'Email Inviate',
    'LBL_EDIT_LAYOUT' => 'Modifica Layout' /*for 508 compliance fix*/,
    'LBL_TYPE_DIFFERENT' => 'Il tipo di connessione OAuth esterna deve essere LO STESSO del tipo di Account email in entrata',

    'LBL_MODIFIED_BY' => 'Modificato Da',
    'LBL_SERVICE' => 'Servizio',
    'LBL_STORED_OPTIONS' => 'Opzioni Salvate',
    'LBL_GROUP_ID' => 'ID Gruppo',

    'LBL_OUTBOUND_CONFIGURATION' => 'Configurazione Email in uscita',
    'LBL_CONNECTION_CONFIGURATION' => 'Configurazione Server',
    'LBL_AUTO_REPLY_CONFIGURATION' => 'Configurazione Risposta Automatica',
    'LBL_CASE_CONFIGURATION' => 'Configurazione Reclamo',
    'LBL_GROUP_CONFIGURATION' => 'Configurazione Gruppo',

    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Gruppi di Sicurezza',


    'LBL_OUTBOUND_EMAIL_ACCOUNT' => 'Account Email In Uscita',
    'LBL_OUTBOUND_EMAIL_ACCOUNT_ID' => 'Id Account Email In Uscita',
    'LBL_OUTBOUND_EMAIL_ACCOUNT_NAME' => 'Account Email In Uscita',

    'LBL_AUTOREPLY_EMAIL_TEMPLATE' => 'Modello Email di Risposta Automatica',
    'LBL_AUTOREPLY_EMAIL_TEMPLATE_ID' => 'Modello Email di Risposta Automatica',
    'LBL_AUTOREPLY_EMAIL_TEMPLATE_NAME' => 'Modello Email di Risposta Automatica',

    'LBL_CASE_EMAIL_TEMPLATE' => 'Modello Email',
    'LBL_CASE_EMAIL_TEMPLATE_ID' => 'Modello Email',
    'LBL_CASE_EMAIL_TEMPLATE_NAME' => 'Modello Email',

    'LBL_PROTOCOL' => 'Protocollo',
    'LBL_CONNECTION_STRING' => 'Stringa di Connessione',
    'LBL_DISTRIB_METHOD' => 'Metodo di distribuzione',
    'LBL_DISTRIB_OPTIONS' => 'Opzioni di Distribuzione',

    'LBL_DISTRIBUTION_USER' => 'Utente Distribuzione',
    'LBL_DISTRIBUTION_USER_ID' => 'Id utente distribuzione',
    'LBL_DISTRIBUTION_USER_NAME' => 'Utente Distribuzione',

    'LBL_EXTERNAL_OAUTH_CONNECTION' => 'Connessione OAuth Esterna',
    'LBL_EXTERNAL_OAUTH_CONNECTION_ID' => 'Id di connessione OAuth esterna',
    'LBL_EXTERNAL_OAUTH_CONNECTION_NAME' => 'Connessione OAuth Esterna',
    'LNK_EXTERNAL_OAUTH_CONNECTIONS' => 'Connessioni OAuth Esterne',

    'LBL_TYPE' => 'Tipo',
    'LBL_AUTH_TYPE' => 'Tipo Autenticazione',
    'LBL_IS_DEFAULT' => 'Predefinita',
    'LBL_SIGNATURE' => 'Firma',

    'LBL_OWNER_NAME' => 'Proprietario',

    'LBL_SET_AS_DEFAULT_BUTTON' => 'Imposta come predefinito',

    'LBL_MOVE_MESSAGES_TO_TRASH_AFTER_IMPORT' => 'Eliminare i messaggi dopo l\'importazione?',
    'LBL_LAST_IMPORT_RUN_DATETIME' => 'Data/ora dell\'ultima importazione',
    'LBL_MAILBOX_LAST_IMPORTED_DAYS' => 'Data dell\'ultima importazione per casella di posta',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD' => 'Email da importare per esecuzione',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START' => 'Inizio dell\'intervallo di importazione',
    'LBL_EMAIL_IMPORT_UNREAD_ONLY' => 'Importa solo le email non lette'
);

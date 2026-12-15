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
    'LBL_MODULE_NAME' => 'Codici di autorizzazione OAuth2',
    'LBL_MODULE_TITLE' => 'Codici di autorizzazione OAuth2',
    'LBL_MODULE_ID'=> 'Codici di autorizzazione OAuth2',
    'LBL_CLIENT' => 'Cliente',
    'LBL_SCOPES' => 'Ambiti',
    'LBL_AUTO_AUTHORIZE' => 'Approva automaticamente',
    'LBL_USER' => 'Utente autorizzante',
    'LBL_OAUTH_AUTHORIZE_AND_SAVE' => 'Autorizzare',
    'LBL_OAUTH_AUTHORIZE_ONCE' => 'Autorizza una volta',
    'LBL_OAUTH_ABORT' => 'Rifiutato',
    'LBL_OAUTH_CLIENT' => 'Client:',
    'LBL_OAUTH_WHO_IS_REQUESTING' => 'Chi sta effettuando la richiesta (Client):',
    'LBL_AUTH_CODE_EXPIRES' => 'Scadenza del codice di autorizzazione',
    'LBL_OAUTH_REDIRECT' => 'Reindirizzamento URL',
    'LBL_CURRENT_USER' => 'Assegnato a',
    'LBL_OAUTH_REQUESTED_PERMISSIONS' => 'Permessi richiesti',
    'LBL_OAUTH_ACCESS_TO_USER_INFO' => 'Accesso a tutte le informazioni che puoi vedere nel CRM',
    'LBL_OAUTH_INFO_1' => 'Questa applicazione richiede l\'accesso al tuo account SuiteCRM.',
    'LBL_OAUTH_INFO_2' => 'Se non conosci il client o non ti fidi, non dovresti concedere l\'accesso.',
    'LBL_OAUTH_BACK_TO_HOME' => '<< Clicca qui per tornare alla dashboard.',
    'LBL_INVALID_REQUEST' => 'Richiesta non valida',
    'LBL_DELETE_BUTTON_LABEL' => 'Revoca ed elimina',
    'LBL_DELETE_BUTTON_TITLE' => 'Revoca ed elimina',
    'LBL_DELETE' => 'Revoca ed elimina',
    'LBL_DELETE_CONFIRMATION' => 'Vuoi eliminare questo record? Al client non verrà più concesso un codice di autorizzazione.',

    'LNK_OAUTH2_TOKEN_LIST'=> 'Lista Token OAuth2',
    'LNK_OAUTH2_CLIENT_LIST' => 'Lista Clienti OAuth2',
    'LNK_OAUTH2_AUTHCODE_LIST' => 'Elenco codici di autorizzazione OAuth2',

    'LNK_NEW_OAUTH2_CLIENT' => 'Crea Clienti OAuth2',
    'LNK_NEW_OAUTH2_PASSWORD_CLIENT' => 'Nuova Password Cliente',
    'LNK_NEW_OAUTH2_CREDENTIALS_CLIENT' => 'Nuova Credenziale Cliente',
    'LNK_NEW_OAUTH2_IMPLICIT_CLIENT' => 'Nuovo Cliente implicito',
    'LNK_NEW_OAUTH2_AUTHORIZATION_CLIENT' => 'Nuova Autorizzazione Cliente',

    'LBL_OAUTH_AUTHORIZATION_REQUESTED' => 'Autorizzazione richiesta',
    'LBL_OAUTH_AUTHORIZE' => 'Autorizzare',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS' => 'Dati dei moduli',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS_DESC' => 'Concede l\'accesso completo ai dati di tutti i moduli a cui hai accesso',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS' => 'Dati personali dell\'utente',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS_DESC' => 'Concede l\'accesso ai dati personali dell\'utente, come nome e indirizzo email',
    'LBL_OAUTH_AUTHORIZING_WILL_REDIRECT' => 'L\'autorizzazione reindirizzerà a:',
    'LBL_OAUTH_NOTE' => 'Nota:',
    'LBL_OAUTH_CLIENT_INFO_DESCRIPTION' => 'vuole accedere al tuo account',
    'LBL_OAUTH_CLIENT_INFO' => 'Informazioni sul client',
];

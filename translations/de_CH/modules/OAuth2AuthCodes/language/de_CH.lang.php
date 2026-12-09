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
    'LBL_MODULE_NAME' => 'OAuth2-Autorisierungscodes',
    'LBL_MODULE_TITLE' => 'OAuth2-Autorisierungscodes',
    'LBL_MODULE_ID'=> 'OAuth2-Autorisierungscodes',
    'LBL_CLIENT' => 'Benutzer',
    'LBL_SCOPES' => 'Geltungsbereiche',
    'LBL_AUTO_AUTHORIZE' => 'Automatisch genehmigen',
    'LBL_USER' => 'Autorisierender Benutzer',
    'LBL_OAUTH_AUTHORIZE_AND_SAVE' => 'Autorisieren',
    'LBL_OAUTH_AUTHORIZE_ONCE' => 'Einmal autorisieren',
    'LBL_OAUTH_ABORT' => 'Ablehnen',
    'LBL_OAUTH_CLIENT' => 'Client:',
    'LBL_OAUTH_WHO_IS_REQUESTING' => 'Wer fordert an (Client):',
    'LBL_AUTH_CODE_EXPIRES' => 'Ablauf des Autorisierungscodes',
    'LBL_OAUTH_REDIRECT' => 'Umleitungs-URL',
    'LBL_CURRENT_USER' => 'Benutzer',
    'LBL_OAUTH_REQUESTED_PERMISSIONS' => 'Angeforderte Berechtigungen',
    'LBL_OAUTH_ACCESS_TO_USER_INFO' => 'Zugriff auf alle Informationen, die Sie im CRM sehen können',
    'LBL_OAUTH_INFO_1' => 'Diese Anwendung fordert Zugriff auf Ihr SuiteCRM-Konto an.',
    'LBL_OAUTH_INFO_2' => 'Wenn Sie den Client nicht kennen oder ihm nicht vertrauen, sollten Sie keinen Zugriff gewähren.',
    'LBL_OAUTH_BACK_TO_HOME' => '<< Klicken Sie hier, um zum Dashboard zurückzukehren.',
    'LBL_INVALID_REQUEST' => 'Ungültige Anfrage',
    'LBL_DELETE_BUTTON_LABEL' => 'Widerrufen und löschen',
    'LBL_DELETE_BUTTON_TITLE' => 'Widerrufen und löschen',
    'LBL_DELETE' => 'Widerrufen und löschen',
    'LBL_DELETE_CONFIRMATION' => 'Sind Sie sicher, dass Sie diesen Datensatz löschen möchten? Dem Client wird kein Autorisierungscode mehr gewährt.',

    'LNK_OAUTH2_TOKEN_LIST'=> 'Liste OAuth2 Tokens',
    'LNK_OAUTH2_CLIENT_LIST' => 'Liste OAuth2 Clients',
    'LNK_OAUTH2_AUTHCODE_LIST' => 'OAuth2-Autorisierungscodes auflisten',

    'LNK_NEW_OAUTH2_CLIENT' => 'OAuth2 Client erstellen',
    'LNK_NEW_OAUTH2_PASSWORD_CLIENT' => 'Erstelle neues Benutzerpasswort',
    'LNK_NEW_OAUTH2_CREDENTIALS_CLIENT' => 'Erstelle neue Benutzerdaten',
    'LNK_NEW_OAUTH2_IMPLICIT_CLIENT' => 'Neuen impliziten OAuth2 Client erstellen',
    'LNK_NEW_OAUTH2_AUTHORIZATION_CLIENT' => 'Neuen authorisierten OAuth2 Client erstellen',

    'LBL_OAUTH_AUTHORIZATION_REQUESTED' => 'Autorisierung angefordert',
    'LBL_OAUTH_AUTHORIZE' => 'Autorisieren',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS' => 'Moduldaten',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS_DESC' => 'Gewährt vollen Zugriff auf die Daten aller Module, auf die Sie Zugriff haben',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS' => 'Persönliche Benutzerdaten',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS_DESC' => 'Gewährt Zugriff auf persönliche Benutzerdaten wie Name und E-Mail-Adresse',
    'LBL_OAUTH_AUTHORIZING_WILL_REDIRECT' => 'Die Autorisierung leitet weiter zu:',
    'LBL_OAUTH_NOTE' => 'Hinweis:',
    'LBL_OAUTH_CLIENT_INFO_DESCRIPTION' => 'möchte auf Ihr Konto zugreifen',
    'LBL_OAUTH_CLIENT_INFO' => 'Client-Informationen',
];

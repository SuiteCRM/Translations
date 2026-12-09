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

$mod_strings = [
    'LBL_MODULE_NAME' => 'OAuth2 Clients',
    'LBL_MODULE_TITLE' => 'OAuth2 Clients',
    'LBL_MODULE_ID' => 'OAuth2 Clients',
    'LBL_IS_CONFIDENTIAL' => 'ist vertraulich',
    'LBL_SECRET' => 'Schlüssel',
    'LBL_SECRET_HASHED' => 'Geheimen Schlüssel ändern',
    'LBL_LEAVE_BLANK' => 'Feld frei lassen ausser bei Änderung',
    'LBL_REMEMBER_SECRET' => 'Bitte notieren Sie den geheimen Schlüssel, da dieser nach dem Speichern nicht mehr verfügbar sein wird.',
    'LBL_REDIRECT_URL' => 'Umleitungs-URL',
    'LBL_ALLOWED_GRANT_TYPE' => 'Erlaubte Zugriffsberechtigungen',
    'LBL_DURATION_AMOUNT' => 'Dauer (Anzahl)',
    'LBL_DURATION_UNIT' => 'Dauer (Einheit)',
    'LBL_DURATION_VALUE' => 'Dauer',
    'LBL_USER' => 'Verknüpfter Benutzer',

    'LBL_OAUTHTOKENS_SUBPANEL_TITLE' => 'Aktive OAuth2 Tokens',
    'LBL_TOKEN_ID' => 'Kennung (Token)',
    'LBL_DATE_ENTERED' => 'Erstellungsdatum',
    'LBL_ACCESS_TOKEN_EXPIRES' => 'Ablauf der Zugangskennung (Token)',
    'LBL_REFRESH_TOKEN_EXPIRES' => 'Erneuerung des Ablaufs der Zugangskennung (Token)',

    'LNK_OAUTH2_TOKEN_LIST'=> 'Liste OAuth2 Tokens',
    'LNK_OAUTH2_CLIENT_LIST' => 'Liste OAuth2 Clients',
    'LNK_OAUTH2_AUTHCODE_LIST' => 'OAuth2-Autorisierungscodes auflisten',

    'LNK_NEW_OAUTH2_CLIENT' => 'OAuth2 Client erstellen',
    'LNK_NEW_OAUTH2_PASSWORD_CLIENT' => 'Erstelle neues Benutzerpasswort',
    'LNK_NEW_OAUTH2_CREDENTIALS_CLIENT' => 'Erstelle neue Benutzerdaten',
    'LNK_NEW_OAUTH2_IMPLICIT_CLIENT' => 'Neuen impliziten OAuth2 Client erstellen',
    'LNK_NEW_OAUTH2_AUTHORIZATION_CLIENT' => 'Neuen authorisierten OAuth2 Client erstellen',

];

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
    'LBL_MODULE_NAME' => 'Coduri de autorizare OAuth2',
    'LBL_MODULE_TITLE' => 'Coduri de autorizare OAuth2',
    'LBL_MODULE_ID'=> 'Coduri de autorizare OAuth2',
    'LBL_CLIENT' => 'Client',
    'LBL_SCOPES' => 'Domenii',
    'LBL_AUTO_AUTHORIZE' => 'Aprobă automat',
    'LBL_USER' => 'Utilizator care autorizează',
    'LBL_OAUTH_AUTHORIZE_AND_SAVE' => 'Autorizați',
    'LBL_OAUTH_AUTHORIZE_ONCE' => 'Autorizează o singură dată',
    'LBL_OAUTH_ABORT' => 'Refuză',
    'LBL_OAUTH_CLIENT' => 'Client:',
    'LBL_OAUTH_WHO_IS_REQUESTING' => 'Cine solicită (client):',
    'LBL_AUTH_CODE_EXPIRES' => 'Expirarea codului de autorizare',
    'LBL_OAUTH_REDIRECT' => 'URL de redirecționare',
    'LBL_CURRENT_USER' => 'Utilizator',
    'LBL_OAUTH_REQUESTED_PERMISSIONS' => 'Permisiuni solicitate',
    'LBL_OAUTH_ACCESS_TO_USER_INFO' => 'Acces la toate informațiile pe care le puteți vedea în CRM',
    'LBL_OAUTH_INFO_1' => 'Această aplicație solicită acces la contul dvs. SuiteCRM.',
    'LBL_OAUTH_INFO_2' => 'Dacă nu cunoașteți sau nu aveți încredere în client, nu ar trebui să acordați accesul.',
    'LBL_OAUTH_BACK_TO_HOME' => '<< Faceți clic aici pentru a reveni la panoul de control.',
    'LBL_INVALID_REQUEST' => 'Solicitare nevalidă',
    'LBL_DELETE_BUTTON_LABEL' => 'Revocă și șterge',
    'LBL_DELETE_BUTTON_TITLE' => 'Revocă și șterge',
    'LBL_DELETE' => 'Revocă și șterge',
    'LBL_DELETE_CONFIRMATION' => 'Sigur doriți să ștergeți această înregistrare? Clientului nu i se va mai acorda un cod de autorizare.',

    'LNK_OAUTH2_TOKEN_LIST'=> 'Listă Token-uri OAuth2',
    'LNK_OAUTH2_CLIENT_LIST' => 'Lista de clienți OAuth2',
    'LNK_OAUTH2_AUTHCODE_LIST' => 'Listă coduri de autorizare OAuth2',

    'LNK_NEW_OAUTH2_CLIENT' => 'Creare client OAuth2',
    'LNK_NEW_OAUTH2_PASSWORD_CLIENT' => 'Client parolă nouă',
    'LNK_NEW_OAUTH2_CREDENTIALS_CLIENT' => 'Client nou cu autentificare proprie',
    'LNK_NEW_OAUTH2_IMPLICIT_CLIENT' => 'Client implicit nou',
    'LNK_NEW_OAUTH2_AUTHORIZATION_CLIENT' => 'Client de autorizare nou',

    'LBL_OAUTH_AUTHORIZATION_REQUESTED' => 'Autorizare solicitată',
    'LBL_OAUTH_AUTHORIZE' => 'Autorizați',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS' => 'Datele modulelor',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS_DESC' => 'Acordă acces complet la datele tuturor modulelor la care aveți acces',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS' => 'Date personale ale utilizatorului',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS_DESC' => 'Acordă acces la datele personale ale utilizatorului, precum numele și adresa de e-mail',
    'LBL_OAUTH_AUTHORIZING_WILL_REDIRECT' => 'Autorizarea va redirecționa către:',
    'LBL_OAUTH_NOTE' => 'Notă:',
    'LBL_OAUTH_CLIENT_INFO_DESCRIPTION' => 'dorește să acceseze contul dvs.',
    'LBL_OAUTH_CLIENT_INFO' => 'Informații client',
];

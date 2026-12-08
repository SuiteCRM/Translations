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
    'LBL_MODULE_NAME' => 'Codes d\'autorisation OAuth2',
    'LBL_MODULE_TITLE' => 'Codes d\'autorisation OAuth2',
    'LBL_MODULE_ID'=> 'Codes d\'autorisation OAuth2',
    'LBL_CLIENT' => 'Client',
    'LBL_SCOPES' => 'Scopes',
    'LBL_AUTO_AUTHORIZE' => 'Approuver automatiquement',
    'LBL_USER' => 'Utilisateur autorisant',
    'LBL_OAUTH_AUTHORIZE_AND_SAVE' => 'Autoriser',
    'LBL_OAUTH_AUTHORIZE_ONCE' => 'Autoriser une fois',
    'LBL_OAUTH_ABORT' => 'Refuser',
    'LBL_OAUTH_CLIENT' => 'Client :',
    'LBL_OAUTH_WHO_IS_REQUESTING' => 'Demandeur (client) :',
    'LBL_AUTH_CODE_EXPIRES' => 'Expiration du code d\'autorisation',
    'LBL_OAUTH_REDIRECT' => 'URL de redirection',
    'LBL_CURRENT_USER' => 'Utilisateur',
    'LBL_OAUTH_REQUESTED_PERMISSIONS' => 'Autorisations demandées',
    'LBL_OAUTH_ACCESS_TO_USER_INFO' => 'Accès à toutes les informations que vous pouvez voir dans le CRM',
    'LBL_OAUTH_INFO_1' => 'Cette application demande l\'accès à votre compte SuiteCRM.',
    'LBL_OAUTH_INFO_2' => 'Si vous ne connaissez pas ou ne faites pas confiance au client, vous ne devriez pas accorder l\'accès.',
    'LBL_OAUTH_BACK_TO_HOME' => '<< Cliquez ici pour retourner au tableau de bord.',
    'LBL_INVALID_REQUEST' => 'Requête invalide',
    'LBL_DELETE_BUTTON_LABEL' => 'Révoquer et supprimer',
    'LBL_DELETE_BUTTON_TITLE' => 'Révoquer et supprimer',
    'LBL_DELETE' => 'Révoquer et supprimer',
    'LBL_DELETE_CONFIRMATION' => 'Voulez-vous vraiment supprimer cet enregistrement ? Le client ne se verra plus accorder de code d\'autorisation.',

    'LNK_OAUTH2_TOKEN_LIST'=> 'Liste des jetons OAuth2',
    'LNK_OAUTH2_CLIENT_LIST' => 'Liste des clients OAuth2',
    'LNK_OAUTH2_AUTHCODE_LIST' => 'Liste des codes d\'autorisation OAuth2',

    'LNK_NEW_OAUTH2_CLIENT' => 'Créer client OAuth2 ',
    'LNK_NEW_OAUTH2_PASSWORD_CLIENT' => 'Nouveau mot de passe client',
    'LNK_NEW_OAUTH2_CREDENTIALS_CLIENT' => 'Nouveau certificat du client',
    'LNK_NEW_OAUTH2_IMPLICIT_CLIENT' => 'Nouveau client tacite',
    'LNK_NEW_OAUTH2_AUTHORIZATION_CLIENT' => 'Nouvelle autorisation du client',

    'LBL_OAUTH_AUTHORIZATION_REQUESTED' => 'Autorisation demandée',
    'LBL_OAUTH_AUTHORIZE' => 'Autoriser',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS' => 'Données des modules',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS_DESC' => 'Accorde un accès complet aux données de tous les modules auxquels vous avez accès',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS' => 'Données personnelles de l\'utilisateur',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS_DESC' => 'Accorde l\'accès aux données personnelles de l\'utilisateur, telles que le nom et l\'adresse e-mail',
    'LBL_OAUTH_AUTHORIZING_WILL_REDIRECT' => 'L\'autorisation redirigera vers :',
    'LBL_OAUTH_NOTE' => 'Remarque :',
    'LBL_OAUTH_CLIENT_INFO_DESCRIPTION' => 'souhaite accéder à votre compte',
    'LBL_OAUTH_CLIENT_INFO' => 'Informations sur le client',
];

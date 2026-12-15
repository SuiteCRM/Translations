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
    'LBL_MODULE_NAME' => 'Códigos de autorización OAuth2',
    'LBL_MODULE_TITLE' => 'Códigos de autorización OAuth2',
    'LBL_MODULE_ID'=> 'Códigos de autorización OAuth2',
    'LBL_CLIENT' => 'Cliente',
    'LBL_SCOPES' => 'Alcance',
    'LBL_AUTO_AUTHORIZE' => 'Aprobar automáticamente',
    'LBL_USER' => 'Usuario autorizador',
    'LBL_OAUTH_AUTHORIZE_AND_SAVE' => 'Autorizar',
    'LBL_OAUTH_AUTHORIZE_ONCE' => 'Autorizar una vez',
    'LBL_OAUTH_ABORT' => 'Rechazar',
    'LBL_OAUTH_CLIENT' => 'Cliente:',
    'LBL_OAUTH_WHO_IS_REQUESTING' => 'Quién realiza la solicitud (Cliente):',
    'LBL_AUTH_CODE_EXPIRES' => 'Caducidad del código de autorización',
    'LBL_OAUTH_REDIRECT' => 'Redirigir URL',
    'LBL_CURRENT_USER' => 'Usuario',
    'LBL_OAUTH_REQUESTED_PERMISSIONS' => 'Permisos solicitados',
    'LBL_OAUTH_ACCESS_TO_USER_INFO' => 'Acceso a toda la información que puede ver en el CRM',
    'LBL_OAUTH_INFO_1' => 'Esta aplicación está solicitando acceso a su cuenta de SuiteCRM.',
    'LBL_OAUTH_INFO_2' => 'En caso de que no conozca o no confíe en el cliente, no debe conceder acceso.',
    'LBL_OAUTH_BACK_TO_HOME' => '<< Haga clic aquí para volver al panel.',
    'LBL_INVALID_REQUEST' => 'Solicitud no válida',
    'LBL_DELETE_BUTTON_LABEL' => 'Revocar y eliminar',
    'LBL_DELETE_BUTTON_TITLE' => 'Revocar y eliminar',
    'LBL_DELETE' => 'Revocar y eliminar',
    'LBL_DELETE_CONFIRMATION' => '¿Está seguro de que desea eliminar este registro? No se volverá a conceder un código de autorización al cliente.',

    'LNK_OAUTH2_TOKEN_LIST'=> 'Lista de tokens OAuth2',
    'LNK_OAUTH2_CLIENT_LIST' => 'Lista de clientes OAuth2',
    'LNK_OAUTH2_AUTHCODE_LIST' => 'Lista de códigos de autorización OAuth2',

    'LNK_NEW_OAUTH2_CLIENT' => 'Crear cliente OAuth2',
    'LNK_NEW_OAUTH2_PASSWORD_CLIENT' => 'Nuevo cliente de contraseña',
    'LNK_NEW_OAUTH2_CREDENTIALS_CLIENT' => 'Nuevo cliente de credenciales de cliente',
    'LNK_NEW_OAUTH2_IMPLICIT_CLIENT' => 'Nuevo cliente implícito',
    'LNK_NEW_OAUTH2_AUTHORIZATION_CLIENT' => 'Nuevo cliente de autorización',

    'LBL_OAUTH_AUTHORIZATION_REQUESTED' => 'Autorización solicitada',
    'LBL_OAUTH_AUTHORIZE' => 'Autorizar',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS' => 'Datos de módulos',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS_DESC' => 'Concede acceso completo a los datos de todos los módulos a los que tiene acceso',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS' => 'Datos personales del usuario',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS_DESC' => 'Concede acceso a datos personales del usuario como el nombre y la dirección de correo electrónico',
    'LBL_OAUTH_AUTHORIZING_WILL_REDIRECT' => 'La autorización redirigirá a:',
    'LBL_OAUTH_NOTE' => 'Nota:',
    'LBL_OAUTH_CLIENT_INFO_DESCRIPTION' => 'desea acceder a su cuenta',
    'LBL_OAUTH_CLIENT_INFO' => 'Información del cliente',
];

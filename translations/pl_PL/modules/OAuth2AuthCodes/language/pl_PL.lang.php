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
    'LBL_MODULE_NAME' => 'Kody autoryzacji OAuth2',
    'LBL_MODULE_TITLE' => 'Kody autoryzacji OAuth2',
    'LBL_MODULE_ID'=> 'Kody autoryzacji OAuth2',
    'LBL_CLIENT' => 'Klient',
    'LBL_SCOPES' => 'Zakresy',
    'LBL_AUTO_AUTHORIZE' => 'Zatwierdzaj automatycznie',
    'LBL_USER' => 'Autoryzujący użytkownik',
    'LBL_OAUTH_AUTHORIZE_AND_SAVE' => 'Autoryzuj',
    'LBL_OAUTH_AUTHORIZE_ONCE' => 'Autoryzuj jednorazowo',
    'LBL_OAUTH_ABORT' => 'Odrzuć',
    'LBL_OAUTH_CLIENT' => 'Klient:',
    'LBL_OAUTH_WHO_IS_REQUESTING' => 'Kto prosi o dostęp (klient):',
    'LBL_AUTH_CODE_EXPIRES' => 'Wygaśnięcie kodu autoryzacji',
    'LBL_OAUTH_REDIRECT' => 'Przekierowanie URL',
    'LBL_CURRENT_USER' => 'Przydzielony do',
    'LBL_OAUTH_REQUESTED_PERMISSIONS' => 'Żądane uprawnienia',
    'LBL_OAUTH_ACCESS_TO_USER_INFO' => 'Dostęp do wszystkich informacji widocznych w CRM',
    'LBL_OAUTH_INFO_1' => 'Ta aplikacja prosi o dostęp do Twojego konta SuiteCRM.',
    'LBL_OAUTH_INFO_2' => 'Jeśli nie znasz klienta lub mu nie ufasz, nie udzielaj dostępu.',
    'LBL_OAUTH_BACK_TO_HOME' => '<< Kliknij tutaj, aby wrócić do pulpitu.',
    'LBL_INVALID_REQUEST' => 'Nieprawidłowe żądanie',
    'LBL_DELETE_BUTTON_LABEL' => 'Odwołaj i usuń',
    'LBL_DELETE_BUTTON_TITLE' => 'Odwołaj i usuń',
    'LBL_DELETE' => 'Odwołaj i usuń',
    'LBL_DELETE_CONFIRMATION' => 'Czy na pewno chcesz usunąć ten rekord? Klient nie otrzyma już kodu autoryzacji.',

    'LNK_OAUTH2_TOKEN_LIST'=> 'Lista tokenów uwierzytelniania OAuth2',
    'LNK_OAUTH2_CLIENT_LIST' => 'Lista klientów OAuth2',
    'LNK_OAUTH2_AUTHCODE_LIST' => 'Lista kodów autoryzacji OAuth2',

    'LNK_NEW_OAUTH2_CLIENT' => 'Utwórz klienta OAuth2',
    'LNK_NEW_OAUTH2_PASSWORD_CLIENT' => 'Nowe hasło klienta',
    'LNK_NEW_OAUTH2_CREDENTIALS_CLIENT' => 'Nowy klient poświadczeń',
    'LNK_NEW_OAUTH2_IMPLICIT_CLIENT' => 'Nowy klient niejawny',
    'LNK_NEW_OAUTH2_AUTHORIZATION_CLIENT' => 'Nowy klient autoryzacyjny',

    'LBL_OAUTH_AUTHORIZATION_REQUESTED' => 'Żądanie autoryzacji',
    'LBL_OAUTH_AUTHORIZE' => 'Autoryzuj',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS' => 'Dane modułów',
    'LBL_OAUTH2_GRANT_MODULE_ACCESS_DESC' => 'Przyznaje pełny dostęp do danych wszystkich modułów, do których masz dostęp',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS' => 'Osobiste dane użytkownika',
    'LBL_OAUTH2_GRANT_USER_DATA_ACCESS_DESC' => 'Przyznaje dostęp do osobistych danych użytkownika, takich jak imię i nazwisko oraz adres e-mail',
    'LBL_OAUTH_AUTHORIZING_WILL_REDIRECT' => 'Autoryzacja spowoduje przekierowanie do:',
    'LBL_OAUTH_NOTE' => 'Uwaga:',
    'LBL_OAUTH_CLIENT_INFO_DESCRIPTION' => 'chce uzyskać dostęp do Twojego konta',
    'LBL_OAUTH_CLIENT_INFO' => 'Informacje o kliencie',
];

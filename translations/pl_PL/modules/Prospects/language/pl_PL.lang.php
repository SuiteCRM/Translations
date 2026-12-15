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

$mod_strings = array(
    'LBL_MODULE_NAME' => 'Targety',
    'LBL_MODULE_ID' => 'Targety',
    'LBL_INVITEE' => 'Podwładni',
    'LBL_MODULE_TITLE' => 'Docelowi odbiorcy: Strona główna',
    'LBL_SEARCH_FORM_TITLE' => 'Wyszukiwanie docelowego odbiorcy',
    'LBL_LIST_FORM_TITLE' => 'Grupy docelowe',
    'LBL_NEW_FORM_TITLE' => 'Utwórz docelowego odbiorcę',
    'LBL_LIST_NAME' => 'Nazwa dokument',
    'LBL_LIST_LAST_NAME' => 'Nazwisko',
    'LBL_LIST_TITLE' => 'Stanowisko',
    'LBL_LIST_EMAIL_ADDRESS' => 'E-mail',
    'LBL_LIST_PHONE' => 'Telefon',
    'LBL_LIST_FIRST_NAME' => 'Imię',
    'LBL_ASSIGNED_TO_NAME' => 'Przypisany Do',
    'LBL_ASSIGNED_TO_ID' => 'Przypisane do:',
    'LBL_CAMPAIGN_ID' => 'ID Kampanii reklamowej',
    'LBL_EXISTING_ACCOUNT' => 'Użyto istniejącego kontrahenta',
    'LBL_CREATED_ACCOUNT' => 'Utworzono nowego kontrahenta',
    'LBL_CREATED_CALL' => 'Utworzono nową rozmowę telefoniczną',
    'LBL_CREATED_MEETING' => 'Utworzono nowe spotkanie',
    'LBL_NAME' => 'Nazwa:',
    'LBL_PROSPECT_INFORMATION' => 'Przegląd', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_MORE_INFORMATION' => 'Więcej informacji',
    'LBL_FIRST_NAME' => 'Imię:',
    'LBL_OFFICE_PHONE' => 'Telefon służbowy:',
    'LBL_ANY_PHONE' => 'Dowolny telefon:',
    'LBL_PHONE' => 'Telefon:',
    'LBL_LAST_NAME' => 'Nazwisko:',
    'LBL_MOBILE_PHONE' => 'Telefon komórkowy:',
    'LBL_HOME_PHONE' => 'Telefon domowy:',
    'LBL_OTHER_PHONE' => 'Inny telefon:',
    'LBL_FAX_PHONE' => 'Faks:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Ulica adresu głównego:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Miasto adresu głównego:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Kraj adresu podstawowego:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Województwo adresu głównego:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Kod pocztowy adresu głównego:',
    'LBL_ALT_ADDRESS_STREET' => 'Alternatywny adres - ulica:',
    'LBL_ALT_ADDRESS_CITY' => 'Alternatywny adres - miasto:',
    'LBL_ALT_ADDRESS_COUNTRY' => 'Alternatywny adres - kraj:',
    'LBL_ALT_ADDRESS_STATE' => 'Alternatywny adres - województwo:',
    'LBL_ALT_ADDRESS_POSTALCODE' => 'Alternatywny adres - kod pocztowy:',
    'LBL_TITLE' => 'Stanowisko:',
    'LBL_DEPARTMENT' => 'Dział:',
    'LBL_BIRTHDATE' => 'Data urodzenia:',
    'LBL_EMAIL_ADDRESS' => 'Adres e-mail:',
    'LBL_OTHER_EMAIL_ADDRESS' => 'Dodatkowy adres e-mail:',
    'LBL_ANY_EMAIL' => 'Dowolny e-mail:',
    'LBL_ASSISTANT' => 'Asystent:',
    'LBL_ASSISTANT_PHONE' => 'Telefon asystenta:',
    'LBL_DO_NOT_CALL' => 'Nie dzwonić:',
    'LBL_EMAIL_OPT_OUT' => 'Rezygnacja z e-mail:',
    'LBL_PRIMARY_ADDRESS' => 'Adres główny:',
    'LBL_ALTERNATE_ADDRESS' => 'Inny adres:',
    'LBL_ANY_ADDRESS' => 'Dowolny adres:',
    'LBL_CITY' => 'Miasto:',
    'LBL_STATE' => 'Województwo/region:',
    'LBL_POSTAL_CODE' => 'Kod pocztowy:',
    'LBL_COUNTRY' => 'Kraj:',
    'LBL_ADDRESS_INFORMATION' => 'Informacja adresowa',
    'LBL_DESCRIPTION' => 'Opis: ',
    'LBL_OPP_NAME' => 'Nazwa szansy sprzedaży:',
    'LBL_IMPORT_VCARD' => 'Importuj vCard',
    'LBL_IMPORT_VCARDTEXT' => 'Automatycznie utwórz nowy kontakt, importując vCard z systemu plików.',
    'LBL_DUPLICATE' => 'Możliwa duplikaty docelowych odbiorców',
    'MSG_SHOW_DUPLICATES' => 'Docelowy odbiorca o podobnych dany już istnieje w systemie. Lista z podobnymi danymi znajduje się poniżej.<br>Kliknij przycisk Zapisz, aby kontynuować tworzenie nowego Docelowego odbiorcy, lub przycisk Anuluj aby przerwać tworzenie.',
    'MSG_DUPLICATE' => 'Docelowy odbiorca o podobnych dany już istnieje w systemie. Lista z podobnymi danymi znajduje się poniżej.<br>Kliknij przycisk Zapisz, aby kontynuować tworzenie, lub przycisk Anuluj lub przycisk Anuluj aby przerwać tworzenie.',
    'LNK_IMPORT_VCARD' => 'Utwórz z vCard',
    'LNK_NEW_ACCOUNT' => 'Utwórz Kontrahenta',
    'LNK_NEW_OPPORTUNITY' => 'Utwórz Szanse Sprzedaży',
    'LNK_NEW_CASE' => 'Utwórz sprawę',
    'LNK_NEW_NOTE' => 'Utwórz notatkę lub załącznik',
    'LNK_NEW_CALL' => 'Utwórz Rozmowę telefoniczną',
    'LNK_NEW_EMAIL' => 'Archiwum email',
    'LNK_NEW_MEETING' => 'Zaplanuj spotkanie',
    'LNK_NEW_TASK' => 'Utwórz zadanie',
    'LNK_NEW_APPOINTMENT' => 'Utwórz spotkanie',
    'LNK_IMPORT_PROSPECTS' => 'Importuj docelowych odbiorców',
    'NTC_DELETE_CONFIRMATION' => 'Czy na pewno chcesz usunąć ten wpis?',
    'NTC_SNOOZE_CONFIRMATION' => 'Czy na pewno chcesz wyciszyć?',
    'NTC_REMOVE_CONFIRMATION' => 'Czy na pewno chcesz usunąć ten kontakt z zgłoszenia?',
    'ERR_DELETE_RECORD' => 'Aby usunąć Kontakt musisz określić numer wpisu.',
    'LBL_SALUTATION' => 'Zwrot grzecznościowy',
    'LBL_CREATED_OPPORTUNITY' => 'Utworzono nowe Szanse Sprzedaży',
    'LNK_SELECT_ACCOUNT' => "Wybierz kontrahenta",
    'LNK_NEW_PROSPECT' => 'Utwórz cel',
    'LNK_PROSPECT_LIST' => 'Przeglądaj docelowych odbiorców',
    'LNK_NEW_CAMPAIGN' => 'Utwórz kampanię reklamową',
    'LNK_CAMPAIGN_LIST' => 'Kampanie',
    'LNK_NEW_PROSPECT_LIST' => 'Utwórz grupę docelowych odbiorców',
    'LNK_PROSPECT_LIST_LIST' => 'Lista docelowych odbiorców',
    'LBL_SELECT_CHECKED_BUTTON_LABEL' => 'Wybierz zaznaczonych docelowych odbiorców',
    'LBL_SELECT_CHECKED_BUTTON_TITLE' => 'Wybierz zaznaczone cele',
    'LBL_INVALID_EMAIL' => 'Niepoprawny adres email:',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Targety',
    'LBL_PROSPECT_LIST' => 'Grupy docelowe',
    'LBL_CONVERT_BUTTON_TITLE' => 'Konwertuj docelowych odbiorców',
    'LBL_CONVERT_BUTTON_LABEL' => 'Konwertuj cel',
    'LNK_NEW_CONTACT' => 'Nowy kontakt',
    'LBL_CREATED_CONTACT' => "Utworzono nowy kontakt",
    'LBL_CAMPAIGNS' => 'Kampanie',
    'LBL_CAMPAIGN_LIST_SUBPANEL_TITLE' => 'Dziennik kampanii',
    'LBL_TRACKER_KEY' => 'Klucz śledzenia',
    'LBL_LEAD_ID' => 'ID Potencjalnego Klienta',
    'LBL_CONVERTED_LEAD' => 'Przekonwertowani potencjalni klienci',
    'LBL_ACCOUNT_NAME' => 'Nazwa kontrahenta',
    'LBL_EDIT_ACCOUNT_NAME' => 'Nazwa kontrahenta:',
    'LBL_CREATED_USER' => 'Utworzony przez',
    'LBL_MODIFIED_USER' => 'Zmodyfikowany przez',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Historia',
    //For export labels
    'LBL_FP_EVENTS_PROSPECTS_1_FROM_FP_EVENTS_TITLE' => 'Wydarzenia',
);

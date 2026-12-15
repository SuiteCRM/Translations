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
    'ERR_DELETE_RECORD' => 'Indiquez le numéro d\'enregistrement pour supprimer le contact.',
    'LBL_ACCOUNT_ID' => 'Compte ID:',
    'LBL_ACCOUNT_NAME' => 'Nom du compte:',
    'LBL_CAMPAIGN' => 'Campagne:',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activités à réaliser',
    'LBL_ADDRESS_INFORMATION' => 'Information Adresse',
    'LBL_ALT_ADDRESS_CITY' => 'Adresse secondaire - Ville:',
    'LBL_ALT_ADDRESS_COUNTRY' => 'Adresse secondaire - Pays:',
    'LBL_ALT_ADDRESS_POSTALCODE' => 'Adresse Secondaire - Code Postal:',
    'LBL_ALT_ADDRESS_STATE' => 'Adresse secondaire - Province:',
    'LBL_ALT_ADDRESS_STREET_2' => 'Autre Adresse Rue 2 :',
    'LBL_ALT_ADDRESS_STREET_3' => 'Autre Adresse Rue 3 :',
    'LBL_ALT_ADDRESS_STREET' => 'Adresse secondaire - Rue:',
    'LBL_ALTERNATE_ADDRESS' => 'Adresse secondaire:',
    'LBL_ALT_ADDRESS' => 'Autre adresse:',
    'LBL_ANY_ADDRESS' => 'Toutes les Adresse:',
    'LBL_ANY_EMAIL' => 'Tous les E-mails:',
    'LBL_ANY_PHONE' => 'Tous les Téléphone:',
    'LBL_ASSIGNED_TO_NAME' => 'Assigné à :',
    'LBL_ASSIGNED_TO_ID' => 'Utilisateur Assigné',
    'LBL_ASSISTANT_PHONE' => 'Téléphone Assistant:',
    'LBL_ASSISTANT' => 'Assistant:',
    'LBL_BIRTHDATE' => 'Date de Naissance :',
    'LBL_CITY' => 'Ville :',
    'LBL_CAMPAIGN_ID' => 'Campagne ID',
    'LBL_CONTACT_INFORMATION' => 'Aperçu', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_CONTACT_NAME' => 'Nom du Contact:',
    'LBL_CONTACT_OPP_FORM_TITLE' => 'Contact-Opportunité:',
    'LBL_CONTACT_ROLE' => 'Rôle :',
    'LBL_CONTACT' => 'Contact:',
    'LBL_COUNTRY' => 'Pays:',
    'LBL_CREATED_ACCOUNT' => 'Nouveau Compte créé',
    'LBL_CREATED_CALL' => 'Nouvel Appel créé',
    'LBL_CREATED_CONTACT' => 'Nouveau Contact créé',
    'LBL_CREATED_MEETING' => 'Nouvelle Réunion créée',
    'LBL_CREATED_OPPORTUNITY' => 'Nouvelle Opportunité créée',
    'LBL_DATE_MODIFIED' => 'Date Modification:',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Contacts',
    'LBL_DEPARTMENT' => 'Service:',
    'LBL_DESCRIPTION' => 'Déscription :',
    'LBL_DIRECT_REPORTS_SUBPANEL_TITLE' => 'Supérieur Immédiat',
    'LBL_DO_NOT_CALL' => 'Ne pas Appeler:',
    'LBL_DUPLICATE' => 'Doublon Contacts Possible',
    'LBL_EMAIL_ADDRESS' => 'Adresse Email :',
    'LBL_EMAIL_OPT_OUT' => 'Email Désinscription:',
    'LBL_EXISTING_ACCOUNT' => 'Compte existant utilisé',
    'LBL_EXISTING_CONTACT' => 'Contact existant utilisé',
    'LBL_EXISTING_OPPORTUNITY' => 'Opportunité existante utilisée',
    'LBL_FAX_PHONE' => 'Fax:',
    'LBL_FIRST_NAME' => 'Prénom:',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Historique et activités terminées',
    'LBL_HOME_PHONE' => 'Accueil:',
    'LBL_ID' => 'ID:',
    'LBL_IMPORT_VCARD' => 'Importer une vCard',
    'LBL_VCARD' => 'vCard',
    'LBL_IMPORT_VCARDTEXT' => 'Créer automatiquement un nouveau contact en important une vCard de votre fichier système.',
    'LBL_INVALID_EMAIL' => 'Email non valide:',
    'LBL_INVITEE' => 'Rapports directs',
    'LBL_LAST_NAME' => 'Nom de Famille:',
    'LBL_LEAD_SOURCE' => 'Origine du Prospect :',
    'LBL_LIST_ACCEPT_STATUS' => 'Statut',
    'LBL_LIST_ACCOUNT_NAME' => 'Nom de Compte',
    'LBL_LIST_CONTACT_NAME' => 'Nom du contact',
    'LBL_LIST_CONTACT_ROLE' => 'Rôle',
    'LBL_LIST_EMAIL_ADDRESS' => 'Email',
    'LBL_LIST_FIRST_NAME' => 'Prénom',
    'LBL_LIST_FORM_TITLE' => 'Liste Contact',
    'LBL_LIST_LAST_NAME' => 'Nom',
    'LBL_LIST_NAME' => 'Nom',
    'LBL_LIST_PHONE' => 'Téléphone du bureau',
    'LBL_LIST_TITLE' => 'Fonction',
    'LBL_MOBILE_PHONE' => 'Téléphone Mobile:',
    'LBL_MODIFIED' => 'Modifié Par:',
    'LBL_MODULE_NAME' => 'Contacts',
    'LBL_MODULE_TITLE' => 'Contacts: Accueil',
    'LBL_NAME' => 'Nom :',
    'LBL_NEW_FORM_TITLE' => 'Nouveau Contact',
    'LBL_NOTE_SUBJECT' => 'Sujet de la Note',
    'LBL_OFFICE_PHONE' => 'Téléphone du bureau :',
    'LBL_OPP_NAME' => 'Nom Opportunité:',
    'LBL_OPPORTUNITY_ROLE_ID' => 'Rôle Opportunité ID:',
    'LBL_OPPORTUNITY_ROLE' => 'Rôle Opportunité',
    'LBL_OTHER_EMAIL_ADDRESS' => 'Email autre:',
    'LBL_OTHER_PHONE' => 'Téléphone Autre:',
    'LBL_PHONE' => 'Téléphone :',
    'LBL_PORTAL_APP' => 'Application Portail:',
    'LBL_PORTAL_INFORMATION' => 'Information Portail',
    'LBL_PORTAL_NAME' => 'Nom Portail:',
    'LBL_STREET' => 'Rue',
    'LBL_POSTAL_CODE' => 'Code postal :',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Ville Adresse Principale:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Pays Adresse Principale:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Code Postal Adresse Principale:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Province Adresse Principale:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Adresse Principale Rue 2 :',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Adresse Principale Rue 3 :',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Adresse Principale - Rue:',
    'LBL_PRIMARY_ADDRESS' => 'Adresse principale:',
    'LBL_PRODUCTS_TITLE' => 'Produits',
    'LBL_REPORTS_TO_ID' => 'ID Supérieur Immédiat:',
    'LBL_REPORTS_TO' => 'Supérieur Immédiat:',
    'LBL_RESOURCE_NAME' => 'Nom Resource',
    'LBL_SALUTATION' => 'Civilité:',
    'LBL_SAVE_CONTACT' => 'Sauvegarder Contact',
    'LBL_SEARCH_FORM_TITLE' => 'Recherche Contact',
    'LBL_SELECT_CHECKED_BUTTON_LABEL' => 'Sélectionner Contacts Cochés',
    'LBL_SELECT_CHECKED_BUTTON_TITLE' => 'Sélectionner Contacts Cochés',
    'LBL_STATE' => 'État ou région :',
    'LBL_SYNC_CONTACT' => 'Synchroniser vers Outlook&reg;:',
    'LBL_PROSPECT_LIST' => 'Liste de suspects',
    'LBL_TITLE' => 'Intitulé du poste :',
    'LNK_CONTACT_LIST' => 'Voir Contacts',
    'LNK_IMPORT_VCARD' => 'Créer Contact de vCard',
    'LNK_NEW_ACCOUNT' => 'Créer Compte',
    'LNK_NEW_APPOINTMENT' => 'Planifier Rendez-vous',
    'LNK_NEW_CALL' => 'Enregistrer Appel',
    'LNK_NEW_CASE' => 'Créé Ticket',
    'LNK_NEW_CONTACT' => 'Créer Contact',
    'LNK_NEW_EMAIL' => 'Archiver Email',
    'LNK_NEW_MEETING' => 'Planifier Réunion',
    'LNK_NEW_NOTE' => 'Créer Note',
    'LNK_NEW_OPPORTUNITY' => 'Créer une Opportunité',
    'LNK_NEW_TASK' => 'Créer Tâche',
    'LNK_SELECT_ACCOUNT' => "Choisir Compte",
    'NTC_DELETE_CONFIRMATION' => 'Voulez-vous vraiment supprimer cet enregistrement?',
    'NTC_SNOOZE_CONFIRMATION' => 'Êtes-vous sûr de vouloir reporter ?',
    'NTC_OPPORTUNITY_REQUIRES_ACCOUNT' => 'Créer une opportunité nécessite un Compte associé.\n Merci de le créer ou de le sélectionner.',
    'NTC_REMOVE_CONFIRMATION' => 'Etes vous sûr de vouloir supprimer ce contact de ce ticket?',

    'LBL_LEADS_SUBPANEL_TITLE' => 'Prospects',
    'LBL_OPPORTUNITIES_SUBPANEL_TITLE' => 'Opportunités',
    'LBL_DOCUMENTS_SUBPANEL_TITLE' => 'Documents',
    'LBL_COPY_ADDRESS_CHECKED_PRIMARY' => 'Copier vers Adresse Principale',
    'LBL_COPY_ADDRESS_CHECKED_ALT' => 'Copier vers Autre Adresse',

    'LBL_CASES_SUBPANEL_TITLE' => 'Tickets',
    'LBL_BUGS_SUBPANEL_TITLE' => 'Bogues',
    'LBL_PROJECTS_SUBPANEL_TITLE' => 'Projets',
    'LBL_PROJECTS_RESOURCES' => 'Ressources Projets',
    'LBL_CAMPAIGNS' => 'Campagnes',
    'LBL_CAMPAIGN_LIST_SUBPANEL_TITLE' => 'Campagnes',
    'LBL_LIST_CITY' => 'Ville',
    'LBL_LIST_STATE' => 'Région',
    'LBL_HOMEPAGE_TITLE' => 'Mes Contacts',
    'LBL_OPPORTUNITIES' => 'Opportunités',

    'LBL_CONTACTS_SUBPANEL_TITLE' => 'Contacts',
    'LBL_PROJECT_SUBPANEL_TITLE' => 'Projets',
    'LNK_IMPORT_CONTACTS' => 'Importer Contacts',

    // SNIP
    'LBL_USER_SYNC' => 'Synchro Utilisateur',

    'LBL_FP_EVENTS_CONTACTS_FROM_FP_EVENTS_TITLE' => 'Événements',

    'LBL_AOP_CASE_UPDATES' => 'Mises à jour du Ticket',
    'LBL_CREATE_PORTAL_USER' => 'Créer Portail Utilisateur',
    'LBL_ENABLE_PORTAL_USER' => 'Activer Portail Utilisateur',
    'LBL_DISABLE_PORTAL_USER' => 'Désactiver Portail Utilisateur',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Échec de création du portail utilisateur',
    'LBL_ENABLE_PORTAL_USER_FAILED' => 'Échec d\'activation du portail utilisateur',
    'LBL_DISABLE_PORTAL_USER_FAILED' => 'Échec de désactivation du portail utilisateur',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Portail utilisateur créée',
    'LBL_ENABLE_PORTAL_USER_SUCCESS' => 'Portail utilisateur activé',
    'LBL_DISABLE_PORTAL_USER_SUCCESS' => 'Portail utilisateur désactivé',
    'LBL_FAILED_TO_CONNECT_JOOMLA' => 'Impossible de créer un utilisateur du portail, impossible de se connecter à Joomla',
    'LBL_ERROR_CONTACT_ID_OR_EMAIL_EMPTY' => 'L\'ID du contact ou l\'courriel est vide',
    'LBL_NO_JOOMLA_URL' => 'Aucun URL spécifiée pour le portail',
    'LBL_PORTAL_USER_TYPE' => 'Type Portail Utilisateur',
    'LBL_PORTAL_ACCOUNT_DISABLED' => 'Compte Désactivé',
    'LBL_JOOMLA_ACCOUNT_ID' => 'ID Compte Joumla',
    'LBL_AOP_DISABLED' => 'AOP est désactivé, veuillez l\'activer dans les paramètres',

    'LBL_AOS_CONTRACTS' => 'Contrats',
    'LBL_AOS_INVOICES' => 'Factures',
    'LBL_AOS_QUOTES' => 'Devis',
    'LBL_PROJECT_CONTACTS_1_FROM_PROJECT_TITLE' => 'Contacts Projet depuis le nom du Projet',
    'LBL_LAST_MEETING' => 'Votre dernière interaction a été une réunion le :',
    'LBL_LAST_CALL' => 'Votre dernière interaction a été un appel le :',
    'LBL_LAST_EMAIL' => 'Votre dernière interaction a été un email sur :',
    'LBL_NO_INTERACTION' => 'Vous n\'avez pas encore interagi avec ce contact.',

    'LBL_LIST_INVITE_STATUS' => 'Statut Invitation',
);

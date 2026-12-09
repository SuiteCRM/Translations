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
    // System fields
    'LBL_ASSIGNED_TO_ID' => 'Identifiant de l\'utilisateur assigné',
    'LBL_ASSIGNED_TO_NAME' => 'Assigné à',
    'LBL_DATE_ENTERED' => 'Date de création',
    'LBL_DATE_MODIFIED' => 'Date de modification',
    'LBL_MODIFIED' => 'Modifié par',
    'LBL_MODIFIED_NAME' => 'Modifié par (Nom)',
    'LBL_CREATED' => 'Créé par',
    'LBL_CREATED_USER' => 'Créé par l\'utilisateur',
    'LBL_MODIFIED_USER' => 'Modifié par l\'utilisateur',
    'LBL_DESCRIPTION' => 'Description',
    'LBL_DELETED' => 'Supprimé',

    // Security groups
    'LBL_SECURITYGROUPS' => 'Groupes de sécurité',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Groupes de sécurité',

    // List view labels
    'LBL_LIST_NAME' => 'Nom',
    'LBL_LIST_DELETE' => 'Supprimer',
    'LBL_EDIT_BUTTON' => 'Modifier',
    'LBL_REMOVE' => 'Supprimer',
    'LBL_ASCENDING' => 'Croissant',
    'LBL_DESCENDING' => 'Décroissant',

    // Email opt-in labels
    'LBL_OPT_IN' => 'Consentement',
    'LBL_OPT_IN_PENDING_EMAIL_NOT_SENT' => 'Dans l\'attente de la confirmation de consentement, confirmation de consentement non envoyée',
    'LBL_OPT_IN_PENDING_EMAIL_SENT' => 'Dans l\'attente de la confirmation de consentement, confirmation de consentement envoyée',
    'LBL_OPT_IN_CONFIRMED' => 'Validé',

    // Subpanel titles
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Afficher l\'historique',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activités',
    'LBL_CALENDARACCOUNT_SUBPANEL_TITLE' => 'Comptes calendrier',
    'LBL_MEETINGS_SUBPANEL_TITLE' => 'Réunions synchronisées',

    // Import links
    'LNK_IMPORT_CALENDARACCOUNT' => 'Importer des comptes calendrier',

    // Additional menu links
    'LNK_LIST_CREATE_NEW_GROUP' => 'Créer un nouveau groupe',
    'LNK_LIST_CREATE_NEW_PERSONAL' => 'Créer un compte calendrier personnel',
    'LNK_LIST_INBOUND_EMAILS' => 'E-mails entrants',
    'LNK_LIST_OUTBOUND_EMAILS' => 'E-mails sortants',
    'LNK_LIST_EXTERNAL_OAUTH_PROVIDERS' => 'Fournisseurs OAuth Externes',
    'LNK_LIST_EXTERNAL_OAUTH_CONNECTIONS' => 'Connexions OAuth Externe',

    // Basic module labels
    'LBL_MODULE_NAME' => 'Comptes calendrier',
    'LBL_MODULE_TITLE' => 'Comptes calendrier',
    'LBL_LIST_FORM_TITLE' => 'Liste des comptes calendrier',
    'LBL_SEARCH_FORM_TITLE' => 'Rechercher des comptes calendrier',
    'LBL_NEW_FORM_TITLE' => 'Nouveau compte calendrier',
    'LBL_HOMEPAGE_TITLE' => 'Mes comptes calendrier',

    // Navigation links
    'LNK_NEW_RECORD' => 'Créer un compte calendrier',
    'LNK_LIST' => 'Afficher les comptes calendrier',

    // Standard fields
    'LBL_NAME' => 'Nom',
    'LBL_ID' => 'ID',
    'LBL_TYPE' => 'Type',
    'LBL_SOURCE' => 'Source du calendrier',

    // OAuth2 Fields
    'LBL_OAUTH_CONNECTION' => 'Connexion OAuth',
    'LBL_CONNECT_OAUTH' => 'Connecter OAuth',

    // Basic Auth Fields
    'LBL_USERNAME' => 'Nom d\'utilisateur',
    'LBL_PASSWORD' => 'Mot de passe',
    'LBL_SERVER_URL' => 'URL du serveur',
    'LBL_TEST_CONNECTION' => 'Tester la connexion',

    // API Key Fields
    'LBL_API_KEY' => 'Clé API',
    'LBL_API_ENDPOINT' => 'Point de terminaison API',
    'LBL_VALIDATE_API' => 'Valider l\'API',

    // Calendar User Fields
    'LBL_CALENDAR_USER_ID' => 'ID de l\'utilisateur du calendrier',
    'LBL_CALENDAR_USER_NAME' => 'Utilisateur du calendrier',
    'LBL_CALENDAR_USER' => 'Utilisateur du calendrier',

    // Auth Actions
    'LBL_AUTH_ACTIONS' => 'Actions d\'authentification',

    // Panel Labels
    'LBL_SYNC_STATUS' => 'Statut de synchronisation',

    // Connection Status Fields
    'LBL_LAST_CONNECTION_STATUS' => 'Test réussi',
    'LBL_LAST_CONNECTION_TEST' => 'Dernier test de connexion',
    'LBL_LAST_SYNC_ATTEMPT_DATE' => 'Dernière tentative de synchronisation',
    'LBL_LAST_SYNC_ATTEMPT_STATUS' => 'Statut de synchronisation',
    'LBL_LAST_SYNC_ATTEMPT_MESSAGE' => 'Message de synchronisation',
    'LBL_LAST_SYNC_DATE' => 'Date de dernière synchronisation',
    'LBL_EXTERNAL_CALENDAR_ID' => 'ID du calendrier externe',
    'LBL_DUPLICATE_EXTERNAL_CALENDAR' => 'Ce calendrier externe est déjà connecté au compte',

    // Sync Actions
    'LBL_SYNC_NOW' => 'Synchroniser maintenant',
    'LBL_SYNC_NOW_TITLE' => 'Synchroniser ce compte calendrier maintenant',
    'LBL_SYNC_NOW_CONFIRM' => 'Voulez-vous vraiment synchroniser ce compte calendrier maintenant ?',
    'LBL_NO_ACCOUNT_ID' => 'Aucun ID de compte calendrier fourni',
    'LBL_SYNCING' => 'Synchronisation en cours...',
    'LBL_NETWORK_ERROR' => 'Une erreur réseau s\'est produite lors de la synchronisation du compte calendrier. Veuillez réessayer.',
    'LBL_UNKNOWN' => 'Inconnu',
    'LBL_NOW' => 'maintenant',
    'LBL_SYNC_SUCCESS' => 'La synchronisation du calendrier s\'est terminée avec succès',
    'LBL_SYNC_FAILED' => 'Échec de la synchronisation',
    'LBL_SYNC_FAILED_DEFAULT' => 'La synchronisation du calendrier a échoué. Veuillez consulter les journaux pour plus de détails.',
    'LBL_SYNC_RESPONSE_ERROR' => 'Une erreur s\'est produite lors du traitement de la réponse de synchronisation. Veuillez consulter les journaux pour plus de détails.',
    'LBL_SYNC_IN_PROGRESS' => 'Une synchronisation est déjà en cours. Veuillez patienter...',
    'LBL_SYNC_IN_PROGRESS_MESSAGE' => 'Synchronisation des événements du calendrier en cours. Cela peut prendre un certain temps...',
    'LBL_PLEASE_WAIT' => 'Veuillez patienter',
    // Permission and validation messages
    'LBL_NO_ACCESS' => 'Vous n\'avez pas l\'autorisation d\'effectuer cette action.',
    'LBL_ALREADY_HAS_PERSONAL_ACCOUNT' => 'Cet utilisateur possède déjà un compte calendrier personnel.',
    'LBL_ADMIN_ONLY_GROUP_ACCOUNT' => 'Seuls les administrateurs peuvent créer des comptes calendrier de groupe.',
    'LBL_CALENDAR_USER_OWNERSHIP_REQUIRED' => 'Seuls les administrateurs peuvent créer ou modifier les comptes de calendrier d\'autres utilisateurs.',

    // Authentication validation messages
    'LBL_OAUTH_CONNECTION_REQUIRED' => 'Veuillez d\'abord sélectionner une connexion OAuth.',
    'LBL_BASIC_AUTH_FIELDS_REQUIRED' => 'Veuillez renseigner tous les champs d\'authentification de base (nom d\'utilisateur, mot de passe, URL du serveur).',
    'LBL_API_KEY_REQUIRED' => 'Veuillez saisir une clé API.',
    'LBL_USING_SAVED_API_KEY' => 'Utilisation de la clé API enregistrée précédemment.',
    'LBL_UNKNOWN_AUTH_METHOD' => 'Méthode d\'authentification inconnue',
    'LBL_SELECT_CALENDAR_SOURCE_FIRST' => 'Veuillez d\'abord sélectionner une source de calendrier.',

    // Connection test messages
    'LBL_CALENDAR' => 'Calendrier',
    'LBL_SUCCESSFUL' => 'Réussi',
    'LBL_FAILED' => 'Échec',
    'LBL_CONNECTION_TEST' => 'Test de connexion',
    'LBL_YES' => 'Oui',
    'LBL_NO' => 'Non',
    'LBL_FOUND_CALENDARS' => '{count} calendriers trouvés.',
    'LBL_CONNECTION_TEST_RESPONSE_ERROR' => 'Une erreur s\'est produite lors du traitement de la réponse du test de connexion. Veuillez consulter les journaux pour plus de détails.',
    'LBL_CONNECTION_TEST_HTTP_ERROR' => 'Le test de connexion a échoué avec le statut HTTP',
    'LBL_CONNECTION_NETWORK_ERROR' => 'Une erreur réseau s\'est produite lors du test de la connexion au calendrier. Veuillez réessayer.',
    'LBL_CONNECTION_TEST_SUCCESS_MESSAGE' => 'Le test de connexion s\'est terminé avec succès.<br>Vos identifiants sont valides et le calendrier est accessible.',
    'LBL_DUPLICATE_CALENDAR_ERROR' => 'Ce calendrier externe est déjà connecté au compte',

    // Authentication method error messages
    'LBL_AUTH_METHOD_ERROR' => 'Erreur lors de la détermination de la méthode d\'authentification',
    'LBL_AUTH_METHOD_PARSE_ERROR' => 'Erreur lors de l\'analyse de la réponse de la méthode d\'authentification',
    'LBL_AUTH_METHOD_GET_ERROR' => 'Erreur lors de la récupération de la méthode d\'authentification de la source',

    // Dialog labels
    'LBL_NOTIFICATION' => 'Notification',
    'LBL_CONFIRM' => 'Confirmer',
    'LBL_ARE_YOU_SURE' => 'Êtes-vous sûr ?',

    // Sync status enum translations
    'LBL_SYNC_STATUS_IN_PROGRESS' => 'En cours',
    'LBL_SYNC_STATUS_SUCCESS' => 'Succès',
    'LBL_SYNC_STATUS_WARNING' => 'Avertissement',
    'LBL_SYNC_STATUS_ERROR' => 'Erreur',

    // Sync message enum translations
    'LBL_SYNC_MSG_SYNC_COMPLETE' => 'Toutes les réunions sont synchronisées.',
    'LBL_SYNC_MSG_UP_TO_DATE' => 'Aucune nouvelle réunion à synchroniser.',
    'LBL_SYNC_MSG_MEETINGS_FAILED' => 'La synchronisation de certaines réunions a échoué. Consultez les journaux.',
    'LBL_SYNC_MSG_SYNC_PARTIAL' => 'Certaines réunions ont été synchronisées. Les autres sont en attente en raison des limites.',
    'LBL_SYNC_MSG_SYNC_ERROR' => 'Erreur de synchronisation. Consultez les journaux.',
    'LBL_SYNC_MSG_TOKEN_EXPIRED' => 'Le jeton d\'authentification a expiré.',
    'LBL_SYNC_MSG_CONNECTION_ERROR' => 'Erreur de connexion.',
    'LBL_SYNC_MSG_CALENDAR_NOT_FOUND' => 'Calendrier introuvable.',

    // Relationship labels
    'LBL_MEETINGS' => 'Réunions',
];
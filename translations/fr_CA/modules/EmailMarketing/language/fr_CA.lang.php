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
    'LBL_REPLY_ADDR' => 'Adresse Réponse: ',
    'LBL_REPLY_NAME' => 'Nom Réponse: ',

    'LBL_MODULE_NAME' => 'Email Marketing',
    'LBL_MODULE_TITLE' => 'Email Marketing: Accueil',
    'LBL_LIST_FORM_TITLE' => 'Campagnes Email Marketing',
    'LBL_NAME' => 'Nom',
    'LBL_LIST_NAME' => 'Nom',
    'LBL_LIST_FROM_ADDR' => 'Email Expéditeur',
    'LBL_LIST_DATE_START' => 'Date Début',
    'LBL_LIST_TEMPLATE_NAME' => 'Modèle Email',
    'LBL_LIST_STATUS' => 'Statut',
    'LBL_STATUS' => 'Statut',
    'LBL_QUEUEING_STATUS' => 'Statut de la file d\'attente',
    'LBL_STATUS_TEXT' => 'Statut :',
    'LBL_TEMPLATE_NAME' => 'Nom Modèle',
    'LBL_DATE_ENTERED' => 'Date de création',
    'LBL_DATE_MODIFIED' => 'Date de modification',
    'LBL_MODIFIED' => 'Modifié par:',
    'LBL_CREATED' => 'Créé par: ',
    'LBL_MESSAGE_FOR' => 'Destinataires :',

    'LBL_FROM_NAME' => 'Nom Expéditeur: ',
    'LBL_FROM_ADDR' => 'Email Expéditeur: ',
    'LBL_DATE_START' => 'Date Début',
    'LBL_SEND_DATE' => 'Date Envoi',
    'LBL_SCHEDULED_START_DATE' => 'Date d\'exécution planifiée',
    'LBL_CHECK_DUPLICATE' => 'Traitement des doublons',
    'LBL_TIME_START' => 'Heure Début',
    'LBL_START_DATE_TIME' => 'Date et Heure Début: ',
    'LBL_TEMPLATE' => 'Modèle Email: ',
    'LBL_TEMPLATE_SELECTED' => 'Modèle',

    'LBL_MODIFIED_BY' => 'Modifié par: ',
    'LBL_CREATED_BY' => 'Créé par : ',

    'LNK_NEW_CAMPAIGN' => 'Créer Campagne',
    'LNK_CAMPAIGN_LIST' => 'Campagnes',
    'LBL_RELATED_CAMPAIGN' => 'Campagne associée',
    'LNK_NEW_PROSPECT_LIST' => 'Nouvelle Liste de Suspects',
    'LNK_PROSPECT_LIST_LIST' => 'Listes des Suspects',
    'LNK_NEW_PROSPECT' => 'Créer Cible',
    'LNK_PROSPECT_LIST' => 'Cibles',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Email Marketing',
    'LBL_CREATE_EMAIL_TEMPLATE' => 'Créer',
    'LBL_EDIT_EMAIL_TEMPLATE' => 'Modifier',
    'LBL_FROM_MAILBOX' => 'Depuis Boite Messagerie',
    'LBL_FROM_MAILBOX_NAME' => 'Utiliser Boîte Messagerie:',
    'LBL_OUTBOUND_EMAIL_ACCOUNT_NAME' => 'Compte Email sortant:',
    'LBL_FROM' => 'De',
    'LBL_PROSPECT_LIST_SUBPANEL_TITLE' => 'Listes Cible',
    'LBL_ALL_PROSPECT_LISTS' => 'Sélectionner pour choisir tous les Listes Cible dans la campagne.',
    'LBL_RELATED_PROSPECT_LISTS' => 'Toutes les listes de cibles liées à ce message.',
    'LBL_PROSPECT_LIST_NAME' => 'Nom de la Liste Cible',
    'LBL_TARGET_LISTS' => 'Liste(s) de cibles',

    'LBL_LIST_PROSPECT_LIST_NAME' => 'Listes Ciblées',
    'LBL_MODULE_SEND_TEST' => 'Campagne : Envoyer Test',
    'LBL_MODULE_SEND_EMAILS' => 'Campagne : Envoyer Emails',
    'LBL_SCHEDULE_MESSAGE_TEST' => 'Veuillez sélectionner les messages de la campagne que vous souhaitez tester:',
    'LBL_SCHEDULE_MESSAGE_EMAILS' => 'Veuillez sélectionner les messages de la campagne que vous souhaitez planifier pour la distribution à la date et l\'heure de début spécifiées:',
    'LBL_SCHEDULE_BUTTON_TITLE' => 'Envoyer',
    'LBL_SEND_BUTTON_LABEL' => 'Envoyer',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Plan Exécution',
    'LBL_ERROR_ON_MARKETING' => 'Champs obligatoires manquants',

    'LBL_CAMPAIGN_ID' => 'Campagne ID',
    'LBL_OUTBOUND_EMAIL_ACOUNT_ID' => 'ID Compte Email Sortant',
    'LBL_EMAIL_TEMPLATE' => 'Modèle Email',
    'LBL_PROSPECT_LISTS' => 'Listes Prospect',
    'LBL_OVERVIEW' => 'Vue Globale',
    'LBL_EMAIL_CONFIG' => 'Paramètres Email',
    'LBL_CONFIGS' => 'CONFIGURATIONS',
    'LBL_EMAIL' => 'Email',
    'LBL_BODY' => 'Corps',
    'LBL_MARKETING_TYPE' => 'Type de marketing',
    'LBL_SURVEY' => 'Sondage',
    'LBL_SCHEDULE' => 'Plan Exécution',
    'LBL_RESUME' => 'Reprendre',
    'LBL_PAUSE_REASON' => 'Motif de la pause',
    'LBL_DELETE_TEST_ENTRIES' => 'Supprimer Enregistrements Test',
    'LBL_UNSCHEDULE' => 'Annuler la planification',
    'LBL_ABORT' => 'Abandonner',
    'LBL_USERS' => 'Utilisateurs',
    'LBL_SEND_TEST_EMAIL' => 'Envoyer Email Test',
    'LBL_SELECT_RECORDS_WITH_EMAILS' => 'Veuillez sélectionner des enregistrements avec des courriels',
    'LBL_MESSAGE_QUEUE_TITLE' => 'File d\'attente Message',
    'LBL_SCHEDULED_START_DATE_HELP' => 'L\'envoi sera traité par lots. Cela peut prendre des minutes, voire des heures.',
    'LBL_TARGET_LISTS_HELP' => 'Destinataires du marketing. Les destinataires figurant dans les listes de suppression de la campagne seront bloqués.',
    'LBL_STATUS_DRAFT_NOT_SEND_HELP' => 'Le processus marketing ne démarrera que lorsqu\'il sera planifié.',
    'LBL_TYPE_MARKETING_HELP' => 'Les destinataires sont soumis à la validation du désabonnement.',
    'LBL_TYPE_LEGACY_HELP' => 'Il s\'agit d\'un enregistrement de marketing par courriel hérité, conservé à des fins d\'historique.',
    'LBL_TYPE_TRANSACTIONAL_HELP' => 'Les destinataires ne sont PAS soumis à la validation du désabonnement.',

    'LBL_SCHEDULER_WIDGET' => 'Diagnostic du marketing par courriel',
    'LBL_OOTB_SEND_EMAIL_TO_QUEUE' => 'Mettre en file d\'attente les courriels de campagne',
    'LBL_OOTB_BOUNCE' => 'Lancer Process Nocturne de Gestion des Messages Rejetés des Campagnes Email',
    'LBL_OOTB_SEND_EMAIL_FROM_QUEUE' => 'Envoyer les courriels de campagne',
    'LBL_SCHEDULERS' => 'Planificateurs',
    'LBL_INBOUND_EMAIL' => 'Emails Entrants',

    'LBL_TRACKERS_ENABLED' => 'Trackers activés',
    'LBL_TRACKER_LINKS_ENABLED' => 'Liens de suivi activés',
    'LBL_TRACKERS_ENABLED_FOOTNOTE' => 'Lorsque cette option est activée, les liens seront remplacés par des liens de suivi qui surveillent les clics.',
    'LBL_TRACKERS_DISABLED_FOOTNOTE' => 'Lorsque cette option est désactivée, les liens ne seront PAS remplacés par des liens de suivi qui surveillent les clics.',
    'LBL_TRACKERS_DISABLED_GLOBALLY_FOOTNOTE' => 'Trackers désactivés globalement. Les ouvertures et les clics des courriels ne seront pas suivis.',
    'LBL_HAS_TEST_DATA' => 'Contient des données de test',
);

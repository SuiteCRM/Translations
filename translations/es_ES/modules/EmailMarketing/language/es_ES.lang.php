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
    'LBL_REPLY_ADDR' => 'Dirección de "Responder a":',
    'LBL_REPLY_NAME' => 'Nombre de "Responder A": ',

    'LBL_MODULE_NAME' => 'Marketing por correo electrónico',
    'LBL_MODULE_TITLE' => 'Marketing por Email: Inicio',
    'LBL_LIST_FORM_TITLE' => 'Campañas de Marketing por Email',
    'LBL_NAME' => 'Nombre',
    'LBL_LIST_NAME' => 'Nombre',
    'LBL_LIST_FROM_ADDR' => 'Email Remitente',
    'LBL_LIST_DATE_START' => 'Fecha de Inicio',
    'LBL_LIST_TEMPLATE_NAME' => 'Plantilla de correo electrónico',
    'LBL_LIST_STATUS' => 'Estado',
    'LBL_STATUS' => 'Estado',
    'LBL_QUEUEING_STATUS' => 'Estado de la cola',
    'LBL_STATUS_TEXT' => 'Estado:',
    'LBL_TEMPLATE_NAME' => 'Nombre de la plantilla',
    'LBL_DATE_ENTERED' => 'Fecha de creación',
    'LBL_DATE_MODIFIED' => 'Fecha de Modificación',
    'LBL_MODIFIED' => 'Modificado por:',
    'LBL_CREATED' => 'Creado por:',
    'LBL_MESSAGE_FOR' => 'Enviar este mensaje a:',

    'LBL_FROM_NAME' => 'Nombre del Remitente: ',
    'LBL_FROM_ADDR' => 'Dirección Email Remitente:',
    'LBL_DATE_START' => 'Fecha de Inicio',
    'LBL_SEND_DATE' => 'Fecha de envío',
    'LBL_SCHEDULED_START_DATE' => 'Fecha de ejecución programada',
    'LBL_CHECK_DUPLICATE' => 'Gestión de duplicados',
    'LBL_TIME_START' => 'Hora de Inicio',
    'LBL_START_DATE_TIME' => 'Fecha y Hora de Inicio:',
    'LBL_TEMPLATE' => 'Plantilla de Email:',
    'LBL_TEMPLATE_SELECTED' => 'Plantilla',

    'LBL_MODIFIED_BY' => 'Modificado por: ',
    'LBL_CREATED_BY' => 'Creado por: ',

    'LNK_NEW_CAMPAIGN' => 'Crear campaña',
    'LNK_CAMPAIGN_LIST' => 'Campañas',
    'LBL_RELATED_CAMPAIGN' => 'Campaña relacionada',
    'LNK_NEW_PROSPECT_LIST' => 'Crear lista de público objetivo',
    'LNK_PROSPECT_LIST_LIST' => 'Listas de público objetivo',
    'LNK_NEW_PROSPECT' => 'Crear público objetivo',
    'LNK_PROSPECT_LIST' => 'Público Objetivo',
    'LBL_DEFAULT_SUBPANEL_TITLE' => 'Marketing por correo electrónico',
    'LBL_CREATE_EMAIL_TEMPLATE' => 'Nuevo',
    'LBL_EDIT_EMAIL_TEMPLATE' => 'Editar',
    'LBL_FROM_MAILBOX' => 'De buzón',
    'LBL_FROM_MAILBOX_NAME' => 'Usar buzón:',
    'LBL_OUTBOUND_EMAIL_ACCOUNT_NAME' => 'Cuenta de correo electrónico saliente:',
    'LBL_FROM' => 'Desde',
    'LBL_PROSPECT_LIST_SUBPANEL_TITLE' => 'Listas de público objetivo',
    'LBL_ALL_PROSPECT_LISTS' => 'Seleccionar Todas las listas de público objetivo de la campaña.',
    'LBL_RELATED_PROSPECT_LISTS' => 'Todas las listas de público objetivo relacionadas con este mensaje.',
    'LBL_PROSPECT_LIST_NAME' => 'Nombre de la lista de público objetivo',
    'LBL_TARGET_LISTS' => 'Lista(s) de público objetivo',

    'LBL_LIST_PROSPECT_LIST_NAME' => 'Listas de destino',
    'LBL_MODULE_SEND_TEST' => 'Campaña: Enviar Prueba',
    'LBL_MODULE_SEND_EMAILS' => 'Campaña: Enviar correos electrónicos',
    'LBL_SCHEDULE_MESSAGE_TEST' => 'Por favor, seleccione los mensajes de la campaña que le gustaría probar:',
    'LBL_SCHEDULE_MESSAGE_EMAILS' => 'Por favor, seleccione los mensajes de la campaña que desea programar para su distribución en la fecha y hora de inicio especificadas:',
    'LBL_SCHEDULE_BUTTON_TITLE' => 'Enviar',
    'LBL_SEND_BUTTON_LABEL' => 'Enviar',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Programar',
    'LBL_ERROR_ON_MARKETING' => 'Faltan campos obligatorios',

    'LBL_CAMPAIGN_ID' => 'ID de campaña',
    'LBL_OUTBOUND_EMAIL_ACOUNT_ID' => 'ID cuenta de correo Saliente',
    'LBL_EMAIL_TEMPLATE' => 'Plantilla de correo electrónico',
    'LBL_PROSPECT_LISTS' => 'Listas de Público Objetivo',
    'LBL_OVERVIEW' => 'Básico',
    'LBL_EMAIL_CONFIG' => 'Configuración de correo electrónico',
    'LBL_CONFIGS' => 'CONFIGURACIÓN',
    'LBL_EMAIL' => 'EMAIL',
    'LBL_BODY' => 'Cuerpo',
    'LBL_MARKETING_TYPE' => 'Tipo de marketing',
    'LBL_SURVEY' => 'Encuesta',
    'LBL_SCHEDULE' => 'Programar',
    'LBL_RESUME' => 'Reanudar',
    'LBL_PAUSE_REASON' => 'Motivo de pausa',
    'LBL_DELETE_TEST_ENTRIES' => 'Eliminar entradas de prueba',
    'LBL_UNSCHEDULE' => 'Desprogramar',
    'LBL_ABORT' => 'Cancelar',
    'LBL_USERS' => 'Usuarios',
    'LBL_SEND_TEST_EMAIL' => 'Enviar correo de prueba',
    'LBL_SELECT_RECORDS_WITH_EMAILS' => 'Seleccione registros con correos electrónicos',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Cola de mensajes',
    'LBL_SCHEDULED_START_DATE_HELP' => 'El envío se procesará por lotes. Esto puede tardar minutos u horas.',
    'LBL_TARGET_LISTS_HELP' => 'Destinatarios de marketing. Los destinatarios en las listas de supresión de la campaña serán bloqueados.',
    'LBL_STATUS_DRAFT_NOT_SEND_HELP' => 'El proceso de marketing solo comenzará cuando esté programado.',
    'LBL_TYPE_MARKETING_HELP' => 'Los destinatarios están sujetos a la validación de exclusión voluntaria.',
    'LBL_TYPE_LEGACY_HELP' => 'Este es un registro de marketing por correo electrónico heredado y existe con fines de datos históricos.',
    'LBL_TYPE_TRANSACTIONAL_HELP' => 'Los destinatarios NO están sujetos a la validación de exclusión voluntaria.',

    'LBL_SCHEDULER_WIDGET' => 'Diagnóstico de marketing por correo electrónico',
    'LBL_OOTB_SEND_EMAIL_TO_QUEUE' => 'Poner en cola correos de campaña',
    'LBL_OOTB_BOUNCE' => 'Ejecutar procesamiento nocturno de correos rebotados de campaña',
    'LBL_OOTB_SEND_EMAIL_FROM_QUEUE' => 'Enviar correos de campaña',
    'LBL_SCHEDULERS' => 'Planificadores',
    'LBL_INBOUND_EMAIL' => 'Correo entrante',

    'LBL_TRACKERS_ENABLED' => 'Rastreadores habilitados',
    'LBL_TRACKER_LINKS_ENABLED' => 'Enlaces de seguimiento habilitados',
    'LBL_TRACKERS_ENABLED_FOOTNOTE' => 'Cuando está habilitado, los enlaces se reemplazarán por enlaces de seguimiento que supervisan los clics.',
    'LBL_TRACKERS_DISABLED_FOOTNOTE' => 'Cuando está deshabilitado, los enlaces NO se reemplazarán por enlaces de seguimiento que supervisan los clics.',
    'LBL_TRACKERS_DISABLED_GLOBALLY_FOOTNOTE' => 'Rastreadores deshabilitados globalmente. No se realizará el seguimiento de las aperturas ni de los clics en los correos electrónicos.',
    'LBL_HAS_TEST_DATA' => 'Tiene datos de prueba',
);

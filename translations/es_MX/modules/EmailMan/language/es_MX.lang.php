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
    'LBL_SEND_DATE_TIME' => 'Fecha de envío',
    'LBL_SEND_ON' => 'Enviar el',
    'LBL_IN_QUEUE' => 'En proceso',
    'LBL_IN_QUEUE_DATE' => 'Fecha de puesta en cola',

    'ERR_INT_ONLY_EMAIL_PER_RUN' => 'Utilice únicamente valores enteros para especificar el número de e-Mails enviados por lote',

    'LBL_ATTACHMENT_AUDIT' => ' ha sido enviado.  No se ha duplicado en local para minimizar la utilización de espacio en el disco duro',
    'LBL_CONFIGURE_SETTINGS' => 'Configurar',
    'LBL_CUSTOM_LOCATION' => 'Definido por el usuario',
    'LBL_DEFAULT_LOCATION' => 'Por Defecto',

    'LBL_EMAIL_DEFAULT_DELETE_ATTACHMENTS' => 'Eliminar archivos adjuntos y notas relacionadas junto a los e-Mails borrados',
    'LBL_EMAIL_WARNING_NOTIFICATIONS' => 'Enviar notificaciones por correo',
    'LBL_EMAIL_ENABLE_CONFIRM_OPT_IN' => 'Configuraciones de Autorización',
    'LBL_EMAIL_ENABLE_SEND_OPT_IN' => 'Enviar mensaje de autorización automáticamente',
    'LBL_EMAIL_CONFIRM_OPT_IN_TEMPLATE_ID' => 'Plantilla de e-mail de confirmación de autorización',
    'LBL_DRAFTS_POPUP' => 'Habilitar ventana emergente de borradores',
    'LBL_LEGACY_EMAIL_COMPOSE_BEHAVIOR' => 'Habilitar el comportamiento de la composición del correo antiguo',
    'LBL_EMAIL_OUTBOUND_CONFIGURATION' => 'Configuración de e-Mail Saliente',
    'LBL_EMAILS_PER_RUN' => 'Número de correos electrónicos procesados/enviados por lote:',
    'LBL_CAMPAIGN_MAX_RETRIES' => 'Máximo de reintentos de envío por destinatario en caso de error:',
    'LBL_CAMPAIGN_THRESHOLD' => 'Umbral de errores por lote (la campaña se pausa al alcanzarlo, 0 para deshabilitar):',
    'LBL_CAMPAIGN_MARKETING_RECORDS_PER_RUN' => 'Número de registros de marketing por correo electrónico que se procesarán por ejecución:',
    'LBL_TRACKERS_ENABLED' => 'Rastreadores habilitados:',
    'LBL_TRACKER_LINKS_ENABLED' => 'Ligas de rastreo habilitadas',
    'LBL_ID' => 'Id',
    'LBL_LIST_CAMPAIGN' => 'Campaña',
    'LBL_LIST_FORM_TITLE' => 'Cola',
    'LBL_LIST_FROM_NAME' => 'Nombre del remitente',
    'LBL_LIST_IN_QUEUE' => 'En proceso',
    'LBL_LIST_MESSAGE_NAME' => 'Mensaje de marketing',
    'LBL_LIST_RECIPIENT_EMAIL' => 'Correo electrónico del destinatario',
    'LBL_LIST_RECIPIENT_NAME' => 'Nombre del Destinatario',
    'LBL_LIST_SEND_ATTEMPTS' => 'Intentos de envío',
    'LBL_LIST_SEND_DATE_TIME' => 'Enviar el',
    'LBL_LIST_USER_NAME' => 'Nombre de usuario',
    'LBL_LOCATION_ONLY' => 'Ubicación',
    'LBL_LOCATION_TRACK' => 'Ubicación de los archivos de seguimiento de campaña (como campaign_tracker.php)',
    'LBL_CAMP_MESSAGE_COPY' => 'Conservar copias de los mensajes de campaña:',
    'LBL_CAMP_MESSAGE_COPY_DESC' => '¿Desea guardar copias completas de <bold>CADA</bold> mensaje de email enviado durante todas las campañas?  <bold>Se recomienda el valor por defecto de no hacerlo</bold>.  Si elige no, sólo se guardará la plantilla enviada y las variables para recrear el mensaje individual.',
    'LBL_MAIL_SENDTYPE' => 'Agente de transferencia de correo:',
    'LBL_MAIL_SMTPAUTH_REQ' => 'Usar autenticación SMTP:',
    'LBL_MAIL_SMTPPASS' => 'Contraseña:',
    'LBL_MAIL_SMTPPORT' => 'Puerto SMTP:',
    'LBL_MAIL_SMTPSERVER' => 'Servidor SMTP:',
    'LBL_MAIL_SMTPUSER' => 'Usuario:',
    'LBL_CHOOSE_EMAIL_PROVIDER' => 'Elija su proveedor de e-Mail',
    'LBL_YAHOOMAIL_SMTPPASS' => 'Contraseña de Yahoo! Mail',
    'LBL_YAHOOMAIL_SMTPUSER' => 'ID de Yahoo! Mail',
    'LBL_GMAIL_SMTPPASS' => 'Contraseña de Gmail',
    'LBL_GMAIL_SMTPUSER' => 'Usuario de Gmail',
    'LBL_EXCHANGE_SMTPPASS' => 'Contraseña de Exchange',
    'LBL_EXCHANGE_SMTPUSER' => 'Nombre de usuario de Exchange',
    'LBL_EXCHANGE_SMTPPORT' => 'Puerto del servidor Exchange',
    'LBL_EXCHANGE_SMTPSERVER' => 'Servidor Exchange',
    'LBL_EMAIL_LINK_TYPE' => 'Cliente de mensajería a utilizar',
    'LBL_MARKETING_ID' => 'ID de marketing',
    'LBL_LIST_MARKETING_NAME' => 'Nombre del marketing',
    'LBL_MODULE_ID' => 'EmailMan',
    'LBL_MODULE_NAME' => 'Configuración de correo electrónico',
    'LBL_MODULE_TITLE' => 'Administración de cola de e-Mail saliente',
    'LBL_NOTIFICATION_ON_DESC' => 'Cuando esté habilitado, se enviarán e-Mails a los usuarios cuando se les asignen registros',
    'LBL_NOTIFY_FROMADDRESS' => 'Dirección del Remitente:',
    'LBL_NOTIFY_FROMNAME' => 'Nombre del Remitente:',
    'LBL_NOTIFY_ON' => 'Notificaciones de asignación',
    'LBL_NOTIFY_TITLE' => 'Opciones de e-Mail',
    'LBL_OUTBOUND_EMAIL_TITLE' => 'Opciones de e-Mail saliente',
    'LBL_RELATED_ID' => 'Id relacionado',
    'LBL_RELATED_TYPE' => 'Tipo relacionado',
    'LBL_SEARCH_FORM_TITLE' => 'Búsqueda en cola',
    'TRACKING_ENTRIES_LOCATION_DEFAULT_VALUE' => 'Valor del ajuste site_url de Config.php',
    'TXT_REMOVE_ME_ALT' => 'Para borrar su suscripción a esta lista de e-Mail vaya a',
    'TXT_REMOVE_ME_CLICK' => 'haga click aquí',
    'TXT_REMOVE_ME' => 'Para borrar su suscripción a esta lista de e-Mail',
    'LBL_NOTIFY_SEND_FROM_ASSIGNING_USER' => 'Enviar notificación desde la dirección de correo electrónico del usuario que asigna',

    'LBL_SECURITY_TITLE' => 'Configuración de seguridad de e-Mail',
    'LBL_SECURITY_DESC' => 'Marque aquello que NO debería ser permitido en el e-Mail entrante o mostradas en el módulo de e-Mails',
    'LBL_SECURITY_APPLET' => 'Etiqueta Applet',
    'LBL_SECURITY_BASE' => 'Etiqueta Base',
    'LBL_SECURITY_EMBED' => 'Etiqueta Embed',
    'LBL_SECURITY_FORM' => 'Etiqueta Form',
    'LBL_SECURITY_FRAME' => 'Etiqueta Frame',
    'LBL_SECURITY_FRAMESET' => 'Etiqueta Drameset',
    'LBL_SECURITY_IFRAME' => 'Etiqueta iFrame',
    'LBL_SECURITY_IMPORT' => 'Etiqueta Import',
    'LBL_SECURITY_LAYER' => 'Etiqueta Layer',
    'LBL_SECURITY_LINK' => 'Etiqueta Link',
    'LBL_SECURITY_OBJECT' => 'Etiqueta Object',
    'LBL_SECURITY_OUTLOOK_DEFAULTS' => 'Seleccionar la configuración mínima de seguridad predeterminada en Outlook (errores en la visualización del contenido)',
    'LBL_SECURITY_STYLE' => 'Etiqueta Style',
    'LBL_SECURITY_TOGGLE_ALL' => 'Inverser toutes les options',
    'LBL_SECURITY_XMP' => 'Etiqueta Xmp',
    'LBL_YES' => 'Sí',
    'LBL_NO' => 'No',
    'LBL_PREPEND_TEST' => '[Prueba]:',
    'LBL_SEND_ATTEMPTS' => 'Intentos de envío',
    'LBL_OUTGOING_SECTION_HELP' => 'Configurar el servidor de e-Mail saliente predeterminado para enviar notificaciones de e-Mail, incluyendo alertas del flujo de trabajo',
    'LBL_ALLOW_DEFAULT_SELECTION' => "Los usuarios pueden enviar como identidad, esta cuenta:",
    'LBL_ALLOW_DEFAULT_SELECTION_HELP' => 'Cuando esta opción está seleccionada, todos los usuarios podrán enviar e-Mails utilizando la misma<br> cuenta de e-Mail saliente para enviar notificaciones del sistema y alertas.  Si la opción no está seleccionada,<br> los usuarios podrán utilizar el servidor de e-Mail saliente una vez proporcionen la información sobre su propia cuenta',
    'LBL_FROM_ADDRESS_HELP' => 'Cuando está habilitada, el nombre de usuario de asignación y el e-Mail serán incluídos en el campo "De" del e-Mail. Esta característica no funcionará con servidores SMTP que no permitan enviar de una cuenta diferente de e-Mail que la de la cuenta de dicho servidor',
    'LBL_HELP' => 'Ayuda' /*for 508 compliance fix*/,
    'LBL_OUTBOUND_EMAIL_ACCOUNT_VIEW' => 'Ver cuentas de correo electrónico saliente',
    'LBL_WEB_TO_LEAD_TITLE' => 'Opciones de Web to Lead',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS' => 'Hosts de redirección permitidos de Web to Lead',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_HELP' => 'Solo se puede redirigir a los nombres de host indicados aquí (uno por fila, por ejemplo www.example.com) después de enviar un formulario Web to Lead. Cuando la lista está vacía, los formularios Web to Lead no se redirigen.',
    'LBL_WEB_TO_LEAD_ADD_HOST' => 'Agregar host',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOST_INVALID' => 'Ingrese solo un nombre de host, por ejemplo www.example.com',
    'LBL_WEB_TO_LEAD_ALLOWED_REDIRECT_HOSTS_IGNORED' => 'Configuración de campañas guardada. Se ignoraron los hosts de redirección de Web to Lead no válidos: %s',
    'LBL_SYSTEM_OUTBOUND_EMAIL_ACCOUNT' => 'Cuenta de correo electrónico saliente del sistema',
    'LBL_ALLOW_SEND_AS_USER' => 'Los usuarios pueden enviar como ellos mismos:',
    'LBL_ALLOW_SEND_AS_USER_DESC' => 'Cuando está habilitado, <b> todos </b> los usuarios pueden enviar correos electrónicos utilizando el servidor de correo saliente, utilizando su propia dirección de correo electrónico principal como &quot; De: &quot; dirección. <br> Es posible que esta función no funcione con servidores SMTP que no permiten el envío desde una cuenta de correo electrónico diferente a la cuenta del servidor.',
    'LBL_EMAIL_IMPORT_CONFIGURATION' => 'Configuración de importación de correo electrónico',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD' => 'Umbral de correos electrónicos importados por ejecución (por buzón)',
    'LBL_EMAIL_IMPORT_PER_RUN_THRESHOLD_DESC' => 'Umbral de correos electrónicos a importar por ejecución. El valor predeterminado es 25. Cada ejecución recorrerá cada día del buzón dentro del período establecido, del más antiguo al más reciente. Importará todos los correos electrónicos de cada día hasta que el total de correos importados en esta ejecución supere el umbral. Una vez alcanzado, el trabajo se detendrá y marcará el último día importado, y continuará desde ahí en la siguiente ejecución.',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START' => 'Punto de inicio para importaciones de buzones nuevos',
    'LBL_EMAIL_IMPORT_TIMEFRAME_START_DESC' => 'Período a partir del cual se comenzarán a importar los correos electrónicos. Por ejemplo, al seleccionar 30 días se comenzará con los correos de hace 30 días y se avanzará desde ahí.',
    'LBL_EMAIL_IMPORT_FETCH_UNREAD_ONLY' => 'Obtener solo los correos electrónicos no leídos al importar',
);

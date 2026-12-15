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
    'LBL_MODULE_NAME' => 'Tarefas',
    'LBL_MODULE_TITLE' => ' Tarefas: entrada',
    'LBL_SEARCH_FORM_TITLE' => ' Pesquisar tarefas',
    'LBL_LIST_FORM_TITLE' => ' Lista de tarefas',
    'LBL_NEW_FORM_TITLE' => ' Criar tarefa',
    'LBL_LIST_CLOSE' => 'Fechar',
    'LBL_LIST_SUBJECT' => 'Assunto',
    'LBL_LIST_CONTACT' => 'Contacto',
    'LBL_LIST_PRIORITY' => 'Prioridade',
    'LBL_LIST_RELATED_TO' => 'Relacionado com',
    'LBL_LIST_DUE_DATE' => 'Data-limite',
    'LBL_LIST_DUE_TIME' => 'Hora limite',
    'LBL_SUBJECT' => 'Assunto:',
    'LBL_STATUS' => 'Situação:',
    'LBL_DUE_DATE' => 'Data-limite:',
    'LBL_DUE_TIME' => 'Hora limite:',
    'LBL_PRIORITY' => 'Prioridade:',
    'LBL_DUE_DATE_AND_TIME' => 'Data e hora limite:',
    'LBL_START_DATE_AND_TIME' => 'Data e hora de início:',
    'LBL_START_DATE' => 'Data de início:',
    'LBL_LIST_START_DATE' => 'Data de início',
    'LBL_START_TIME' => 'Hora de início:',
    'DATE_FORMAT' => '(aaaa-mm-dd)',
    'LBL_DAYS_UNTIL_DUE_TASK' => 'O prazo desta tarefa é',
    'LBL_DAYS_OVERDUE' => 'Esta tarefa está atrasada em ',
    'LBL_TASK_COMPLETED' => 'Esta tarefa está concluída',
    'LBL_NONE' => 'Nenhum',
    'LBL_CONTACT' => 'Contacto:',
    'LBL_EMAIL_ADDRESS' => 'Endereço de email:',
    'LBL_PHONE' => 'Telefone:',
    'LBL_EMAIL' => 'Endereço de email:',
    'LBL_DESCRIPTION' => 'Descrição:',
    'LBL_NAME' => 'Nome:',
    'LBL_CONTACT_NAME' => 'Nome do contacto: ',
    'LBL_LIST_STATUS' => 'Situação',
    'LBL_DATE_DUE_FLAG' => 'Sem data-limite',
    'LBL_DATE_START_FLAG' => 'Sem data de início',
    'LBL_LIST_MY_TASKS' => 'Minhas tarefas em aberto',
    'LNK_NEW_TASK' => 'Criar tarefa',
    'LNK_TASK_LIST' => 'Ver tarefas',
    'LNK_IMPORT_TASKS' => 'Importar tarefas',
    'LBL_LIST_ASSIGNED_TO_NAME' => 'Utilizador atribuído',
    'LBL_ASSIGNED_TO_NAME' => 'Atribuído a:',
    'LBL_LIST_DATE_MODIFIED' => 'Data de alteração',
    'LBL_CONTACT_ID' => 'ID do contacto:',
    'LBL_PARENT_ID' => 'ID do registo principal:',
    'LBL_CONTACT_PHONE' => 'Telefone de contacto:',
    'LBL_PARENT_TYPE' => 'Tipo de hospedeiro:',
    'LBL_TASK_INFORMATION' => 'Visão geral', //No need to be translated in all caps. Translation used just in menu action items when using the SuiteP template
    'LBL_EDITLAYOUT' => 'Editar disposição' /*for 508 compliance fix*/,
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Notas',
    //For export labels
    'LBL_DATE_DUE' => 'Data-limite',
    'LBL_RELATED_TO' => 'Relacionado com:',
);

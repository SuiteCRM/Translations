<?php
/**
 *
 * SugarCRM Community Edition is a customer relationship management program developed by
 * SugarCRM, Inc. Copyright (C) 2004-2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SuiteCRM Ltd.
 * Copyright (C) 2011 - 2025 SuiteCRM Ltd.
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
    'LBL_ASSIGNED_TO_ID' => 'ID do utilizador atribuído',
    'LBL_ASSIGNED_TO_NAME' => 'Atribuído a',
    'LBL_SECURITYGROUPS' => 'Grupos de segurança',
    'LBL_SECURITYGROUPS_SUBPANEL_TITLE' => 'Grupos de segurança',
    'LBL_ID' => 'ID',
    'LBL_DATE_ENTERED' => 'Data de criação',
    'LBL_DATE_MODIFIED' => 'Data de alteração',
    'LBL_MODIFIED' => 'Alterado por',
    'LBL_MODIFIED_NAME' => 'Alterado por (nome)',
    'LBL_CREATED' => 'Criado por',
    'LBL_DESCRIPTION' => 'Descrição',
    'LBL_DELETED' => 'Eliminado',
    'LBL_NAME' => 'Nome',
    'LBL_CREATED_USER' => 'Criado pelo utilizador',
    'LBL_MODIFIED_USER' => 'Alterado pelo utilizador',
    'LBL_LIST_NAME' => 'Nome',
    'LBL_EDIT_BUTTON' => 'Editar',
    'LBL_REMOVE' => 'Remover',
    'LBL_LIST_FORM_TITLE' => 'Lista de tabela dinâmica',
    'LBL_MODULE_NAME' => 'Tabela dinâmica',
    'LBL_MODULE_TITLE' => 'Tabela dinâmica',
    'LBL_HOMEPAGE_TITLE' => 'Tabelas dinâmicas - Próprio',
    'LNK_NEW_RECORD' => 'Tabela dinâmica - Criar',
    'LNK_LIST' => 'Tabela dinâmica - Ver',
    'LBL_SEARCH_FORM_TITLE' => 'Tabela dinâmica - Pesquisar',
    'LBL_HISTORY_SUBPANEL_TITLE' => 'Ver histórico',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Atividades',
    'LBL_NEW_FORM_TITLE' => 'Nova tabela dinâmica',
    'LBL_CONFIG' => 'Configuração',
    'LBL_TYPE' => 'Área de análise',
    'LNK_SPOT_LIST' => 'Ver spots',
    'LNK_SPOT_CREATE' => 'Criar spot',

    //Analytics
    'LBL_AN_CONFIGURATION' => 'Configuração',

    'LBL_AN_UNSUPPORTED_DB' => 'Lamentamos, mas os Suite Spots estão atualmente configurados apenas para MySQL e MS SQL',

    //Analytics labels for accounts pivot
    'LBL_AN_ACCOUNTS_ACCOUNT_NAME' => 'Nome',
    'LBL_AN_ACCOUNTS_ACCOUNT_TYPE' => 'Tipo de conta',
    'LBL_AN_ACCOUNTS_ACCOUNT_INDUSTRY' => 'Indústria',
    'LBL_AN_ACCOUNTS_ACCOUNT_BILLING_COUNTRY' => 'País de faturação',

    //Analytics labels for leads pivot
    'LBL_AN_LEADS_ASSIGNED_USER' => 'Utilizador atribuído',
    'LBL_AN_LEADS_STATUS' => 'Situação',
    'LBL_AN_LEADS_LEAD_SOURCE' => 'Origem do potencial',
    'LBL_AN_LEADS_CAMPAIGN_NAME' => 'Nome da campanha',
    'LBL_AN_LEADS_YEAR' => 'Ano',
    'LBL_AN_LEADS_QUARTER' => 'Trimestre',
    'LBL_AN_LEADS_MONTH' => 'Mês',
    'LBL_AN_LEADS_WEEK' => 'Semana',
    'LBL_AN_LEADS_DAY' => 'Dia',

    //Analytics labels for sales pivot
    'LBL_AN_SALES_ACCOUNT_NAME' => 'Nome da conta',
    'LBL_AN_SALES_OPPORTUNITY_NAME' => 'Nome da oportunidade',
    'LBL_AN_SALES_ASSIGNED_USER' => 'Utilizador atribuído',
    'LBL_AN_SALES_OPPORTUNITY_TYPE' => 'TipoDaOportunidade',
    'LBL_AN_SALES_LEAD_SOURCE' => 'Origem do potencial',
    'LBL_AN_SALES_AMOUNT' => 'Valor',
    'LBL_AN_SALES_STAGE' => 'Fase da venda',
    'LBL_AN_SALES_PROBABILITY' => 'Probabilidade',
    'LBL_AN_SALES_DATE' => 'Data de venda',
    'LBL_AN_SALES_QUARTER' => 'Trimestre da venda',
    'LBL_AN_SALES_MONTH' => 'Mês da venda',
    'LBL_AN_SALES_WEEK' => 'Semana da venda',
    'LBL_AN_SALES_DAY' => 'Dia da venda',
    'LBL_AN_SALES_YEAR' => 'Ano da venda',
    'LBL_AN_SALES_CAMPAIGN' => 'Campanha',

    //Analytics labels for service pivot
    'LBL_AN_SERVICE_ACCOUNT_NAME' => 'Nome da conta',
    'LBL_AN_SERVICE_STATE' => 'Estado',
    'LBL_AN_SERVICE_STATUS' => 'Situação',
    'LBL_AN_SERVICE_PRIORITY' => 'Prioridade',
    'LBL_AN_SERVICE_CREATED_DAY' => 'Dia de criação',
    'LBL_AN_SERVICE_CREATED_WEEK' => 'Semana de criação',
    'LBL_AN_SERVICE_CREATED_MONTH' => 'Mês de criação',
    'LBL_AN_SERVICE_CREATED_QUARTER' => 'Trimestre de criação',
    'LBL_AN_SERVICE_CREATED_YEAR' => 'Ano de criação',
    'LBL_AN_SERVICE_CONTACT_NAME' => 'Nome do contacto',
    'LBL_AN_SERVICE_ASSIGNED_TO' => 'Utilizador atribuído',

    //Analytics labels for the activities pivot
    'LBL_AN_ACTIVITIES_TYPE' => 'Tipo',
    'LBL_AN_ACTIVITIES_NAME' => 'Nome',
    'LBL_AN_ACTIVITIES_STATUS' => 'Situação',
    'LBL_AN_ACTIVITIES_ASSIGNED_TO' => 'Utilizador atribuído',

    //Analytics labels for the marketing pivot
    'LBL_AN_MARKETING_STATUS' => 'Situação',
    'LBL_AN_MARKETING_TYPE' => 'Tipo',
    'LBL_AN_MARKETING_BUDGET' => 'Orçamento',
    'LBL_AN_MARKETING_EXPECTED_COST' => 'Custo previsto',
    'LBL_AN_MARKETING_EXPECTED_REVENUE' => 'Receita estimada',
    'LBL_AN_MARKETING_OPPORTUNITY_NAME' => 'Nome da oportunidade',
    'LBL_AN_MARKETING_OPPORTUNITY_AMOUNT' => 'Valor da oportunidade',
    'LBL_AN_MARKETING_OPPORTUNITY_SALES_STAGE' => 'Oportunidade - Fase da venda',
    'LBL_AN_MARKETING_OPPORTUNITY_ASSIGNED_TO' => 'Oportunidade atribuída a',
    'LBL_AN_MARKETING_ACCOUNT_NAME' => 'Nome da conta',

    //Analytics labels for the marketing activities pivot
    'LBL_AN_MARKETINGACTIVITY_CAMPAIGN_NAME' => 'Nome da campanha',
    'LBL_AN_MARKETINGACTIVITY_ACTIVITY_DATE' => 'Data da atividade',
    'LBL_AN_MARKETINGACTIVITY_ACTIVITY_TYPE' => 'Tipo de atividade',
    'LBL_AN_MARKETINGACTIVITY_RELATED_TYPE' => 'Tipo relacionado',
    'LBL_AN_MARKETINGACTIVITY_RELATED_ID' => 'ID relacionado',

    //Analytics labels for the quotes pivot
    'LBL_AN_QUOTES_OPPORTUNITY_NAME' => 'Nome da oportunidade',
    'LBL_AN_QUOTES_OPPORTUNITY_TYPE' => 'Tipo de oportunidade',
    'LBL_AN_QUOTES_OPPORTUNITY_LEAD_SOURCE' => 'Origem do lead da oportunidade',
    'LBL_AN_QUOTES_OPPORTUNITY_SALES_STAGE' => 'Oportunidade — Fase da venda',
    'LBL_AN_QUOTES_ACCOUNT_NAME' => 'Nome da conta',
    'LBL_AN_QUOTES_CONTACT_NAME' => 'Nome do contacto',
    'LBL_AN_QUOTES_ITEM_NAME' => 'Nome do item',
    'LBL_AN_QUOTES_ITEM_TYPE' => 'Tipo de item',
    'LBL_AN_QUOTES_ITEM_CATEGORY' => 'Categoria do item',
    'LBL_AN_QUOTES_ITEM_QTY' => 'Quantidade do item',
    'LBL_AN_QUOTES_ITEM_LIST_PRICE' => 'Preço de lista do item',
    'LBL_AN_QUOTES_ITEM_SALE_PRICE' => 'Preço de venda do item',
    'LBL_AN_QUOTES_ITEM_COST_PRICE' => 'Preço de custo do item',
    'LBL_AN_QUOTES_ITEM_DISCOUNT_PRICE' => 'Preço de desconto do item',
    'LBL_AN_QUOTES_ITEM_DISCOUNT_AMOUNT' => 'Valor do desconto',
    'LBL_AN_QUOTES_ITEM_TOTAL' => 'Total do item',
    'LBL_AN_QUOTES_GRAND_TOTAL' => 'Total final',
    'LBL_AN_QUOTES_ASSIGNED_TO' => 'Utilizador atribuído',
    'LBL_AN_QUOTES_DATE_CREATED' => 'Data de criação',
    'LBL_AN_QUOTES_DAY_CREATED' => 'Criado no dia',
    'LBL_AN_QUOTES_WEEK_CREATED' => 'Criado na semana',
    'LBL_AN_QUOTES_MONTH_CREATED' => 'Criado no mês',
    'LBL_AN_QUOTES_QUARTER_CREATED' => 'Criação - Trimestre',
    'LBL_AN_QUOTES_YEAR_CREATED' => 'Criado no ano',

    //Error message when there are multiple values for the label
    'LBL_AN_DUPLICATE_LABEL_FOR_SUBAREA' => 'Erro ao confirmar o rótulo para a subzona da tabela dinâmica',
);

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

$mod_strings['LBL_MAP'] = 'Mapear';
$mod_strings['LBL_MODULE_NAME'] = 'Mapas';
$mod_strings['LBL_MODULE_TITLE'] = 'Mapas: entrada';
$mod_strings['LBL_MODULE_ID'] = 'Mapas';
$mod_strings['LBL_LIST_FORM_TITLE'] = 'Entradas de mapas';
$mod_strings['LBL_MAP_CUSTOM_MARKER'] = 'Marcador personalizado';
$mod_strings['LBL_MAP_CUSTOM_AREA'] = 'Área personalizada';
$mod_strings['LBL_HOMEPAGE_TITLE'] = 'Minhas entradas de mapa';

$mod_strings['LBL_FLEX_RELATE'] = 'Relacionado com (Centro):';
$mod_strings['LBL_MODULE_TYPE'] = 'Tipo de módulo a exibir:';
$mod_strings['LBL_DISTANCE'] = 'Distância (raio):';
$mod_strings['LBL_UNIT_TYPE'] = 'Tipo de unidade:';

$mod_strings['LBL_MAP_DISPLAY'] = 'Exibir mapa';
$mod_strings['LBL_MAP_LEGEND'] = 'Legenda:';
$mod_strings['LBL_MAP_USER_GROUPS'] = 'Grupos:';
$mod_strings['LBL_MAP_GROUP'] = 'Grupo';
$mod_strings['LBL_MAP_TYPE'] = 'Tipo';
$mod_strings['LBL_MAP_ASSIGNED_TO'] = 'Atribuído a:';
$mod_strings['LBL_MAP_GET_DIRECTIONS'] = 'Obter direções';
$mod_strings['LBL_MAP_GOOGLE_MAPS_VIEW'] = 'Vista de mapas Google';

$mod_strings['LNK_NEW_MAP'] = 'Adicionar mapa';
$mod_strings['LNK_NEW_RECORD'] = 'Adicionar novo mapa';
$mod_strings['LNK_MAP_LIST'] = 'Listar mapas';

$mod_strings['LBL_MAP_ADDRESS_TEST'] = 'Teste de geocodificação';
$mod_strings['LBL_MAP_QUICK_RADIUS'] = 'Mapa rápido de raio';
$mod_strings['LBL_MAP_NULL_GROUP_NAME'] = 'Nenhum';
$mod_strings['LBL_MAP_ADDRESS'] = 'Endereço';
$mod_strings['LBL_MAP_PROCESS'] = 'Processar!';

$mod_strings['LBL_MAP_LAST_STATUS'] = 'Última situação do geocódigo';
$mod_strings['LBL_GEOCODED_COUNTS'] = 'Total de módulos geocodifcados';
$mod_strings['LBL_CRON_URL'] = 'URL do Cron:';
$mod_strings['LBL_MODULE_HEADING'] = 'Módulo';

$mod_strings['LBL_N/A'] = 'n/a';
$mod_strings['LBL_ZERO_RESULTS'] = 'Sem resultados';
$mod_strings['LBL_OK'] = 'Ok';
$mod_strings['LBL_INVALID_REQUEST'] = 'Pedido inválido';
$mod_strings['LBL_APPROXIMATE'] = 'Aproximado';
$mod_strings['LBL_EMPTY'] = 'Vazio';

$mod_strings['LBL_MODULE_TOTAL_HEADING'] = 'Total';
$mod_strings['LBL_MODULE_RESET_HEADING'] = 'Repor';
$mod_strings['LBL_GEOCODED_COUNTS_DESCRIPTION'] = 'A tabela abaixo apresentada mostra o número de objetos de módulo geocodificados, agrupados por resposta de geocodificação. Note que o limite padrão de utilização do Google Maps é 2500 solicitações por dia. Este módulo irá armazenar em cache, durante o processamento, as informações de geocodificação de endereços de forma a reduzir o número total de solicitações necessárias.';

$mod_strings['LBL_CRON_INSTRUCTIONS'] = 'Para processar os pedidos de geocodificação é recomendável configurar uma tarefa Cron noturna. Um ponto de entrada personalizado foi criado para essa finalidade e pode ser acedido sem autenticação. O URL abaixo mostrado destina-se a ser usado numa tarefa administrativa agendada. Por favor, consulte a documentação para obter mais informações.';
$mod_strings['LBL_EXPORT_ADDRESS_URL'] = 'Exportar URL';
$mod_strings['LBL_EXPORT_INSTRUCTIONS'] = 'Use os endereços abaixo para exportar endereços completos que precisem de informações de geocodificação. Em seguida, use uma ferramenta de geocodificação em lote, online ou off-line, para geocodificar os endereços. Quando tiver terminado a geocodificação, importe os endereços para o módulo de Cache de endereços a ser utilizado com seus mapas. Note que o módulo de Cache de endereços é opcional. Todas as informações de geocodificação são armazenadas no módulo representativo.';
$mod_strings['LBL_ADDRESS_CACHE'] = 'Cache de endereços';
$mod_strings['LBL_ADD_TO_TARGET_LIST'] = 'Adicionar à lista de alvos';
$mod_strings['LBL_ADD_TO_TARGET_LIST_PROCESSING'] = 'A processar...';


$mod_strings['LBL_CONFIG_TITLE'] = 'Definições de configuração';
$mod_strings['LBL_CONFIG_SAVED'] = 'As configurações foram guardadas com êxito!';
$mod_strings['LBL_BILLING_ADDRESS'] = 'Endereço de faturação';
$mod_strings['LBL_SHIPPING_ADDRESS'] = 'Endereço de entrega';
$mod_strings['LBL_PRIMARY_ADDRESS'] = 'Endereço principal';
$mod_strings['LBL_ALTERNATIVE_ADDRESS'] = 'Endereço alternativo';
$mod_strings['LBL_ADDRESS_FLEX_RELATE'] = 'Relação flexível';
$mod_strings['LBL_ADDRESS_ADDRESS'] = 'Endereço (simples, utilizadores)';
$mod_strings['LBL_ADDRESS_CUSTOM'] = 'Personalizado (Lógica de controlador personalizado)';
$mod_strings['LBL_ENABLED'] = 'Ativado';
$mod_strings['LBL_DISABLED'] = 'Desativado';
$mod_strings['LBL_DEFAULT'] = 'Predefinido:';
$mod_strings['LBL_CONFIG_DEFAULT'] = 'Predefinido:';

$mod_strings['LBL_CONFIG_VALID_GEOCODE_MODULES'] = 'Módulos Geocódigo válidos:';
$mod_strings['LBL_CONFIG_VALID_GEOCODE_TABLES'] = 'Tabela de geocódigos válidas:';
$mod_strings['LBL_CONFIG_ADDRESS_TYPE_SETTINGS_TITLE'] = "Configurações do tipo de endereço: define os tipos de endereço dos módulos utilizados na geocodificação de endereços. Valores permitidos​​: 'faturação'; 'envio'; 'principal'; 'alt'; 'flexível_relacionado'";
$mod_strings['LBL_CONFIG_ADDRESS_TYPE_FOR'] = 'Tipo de endereço para ';
$mod_strings['LBL_CONFIG_ADDRESS_TYPE_FOR_ACCOUNTS'] = 'Tipo de endereço para contas:';
$mod_strings['LBL_CONFIG_ADDRESS_TYPE_FOR_CONTACTS'] = 'Tipo de endereço para contactos:';
$mod_strings['LBL_CONFIG_ADDRESS_TYPE_FOR_LEADS'] = 'Tipo de endereço para pistas:';
$mod_strings['LBL_CONFIG_ADDRESS_TYPE_FOR_OPPORTUNITIES'] = 'Tipo de endereço para oportunidades:';
$mod_strings['LBL_CONFIG_OF_RELATED_ACCOUNT'] = '(da conta relacionada)';
$mod_strings['LBL_CONFIG_ADDRESS_TYPE_FOR_CASES'] = 'Tipo de endereço para ocorrências:';
$mod_strings['LBL_CONFIG_ADDRESS_TYPE_FOR_PROJECTS'] = 'Tipo de endereço para projetos:';
$mod_strings['LBL_CONFIG_OF_RELATED_ACCOUNT_OPPORTUNITY'] = '(da conta/oportunidade relacionada)';
$mod_strings['LBL_CONFIG_ADDRESS_TYPE_FOR_MEETINGS'] = 'Tipo de endereço para reuniões:';
$mod_strings['LBL_CONFIG_ADDRESS_TYPE_FOR_PROSPECTS'] = 'Tipo de endereço dos clientes potenciais/alvos:';
$mod_strings['LBL_CONFIG_RELATED_OBJECT_THRU_FLEX_RELATE'] = 'Objetos relacionados através de campos de relacionamento flexível';

$mod_strings['LBL_CONFIG_MARKER_GROUP_FIELD_SETTINGS_TITLE'] = "Configurações do Campo Grupo Marcadores: Define o \"campo\" para ser utilizado como o parâmetro de grupo ao exibir marcadores num mapa. Exemplos: assigned_user_name, industry, status, sales_stage, priority";
$mod_strings['LBL_CONFIG_GROUP_FIELD_FOR'] = 'Campo de grupo para ';
$mod_strings['LBL_CONFIG_GROUP_FIELD_FOR_ACCOUNTS'] = 'Campo de grupo para contas:';
$mod_strings['LBL_CONFIG_GROUP_FIELD_FOR_CONTACTS'] = 'Campo de grupo para contactos';
$mod_strings['LBL_CONFIG_GROUP_FIELD_FOR_LEADS'] = 'Campo de grupo para pistas';
$mod_strings['LBL_CONFIG_GROUP_FIELD_FOR_OPPORTUNITIES'] = 'Campo de grupo para oportunidades';
$mod_strings['LBL_CONFIG_GROUP_FIELD_FOR_CASES'] = 'Campo de grupo para ocorrências:';
$mod_strings['LBL_CONFIG_GROUP_FIELD_FOR_PROJECTS'] = 'Campo de grupo para projetos:';
$mod_strings['LBL_CONFIG_GROUP_FIELD_FOR_MEETINGS'] = 'Campo de grupo para reuniões:';
$mod_strings['LBL_CONFIG_GROUP_FIELD_FOR_PROSPECTS'] = 'Campo de grupo para clientes potenciais/alvos:';

$mod_strings['LBL_CONFIG_GEOCODING_SETTINGS_TITLE'] = 'Configurações Geocodificação/Google';
$mod_strings['LBL_CONFIG_GEOCODING_API_URL_TITLE'] = 'URL da API de Geocodificação';
$mod_strings['LBL_CONFIG_GEOCODING_API_URL_DESC'] = 'URL da API V3 do Google Maps ou Proxy';
$mod_strings['LBL_CONFIG_GEOCODING_API_SECRET_TITLE'] = 'Frase secreta para o Proxy:';
$mod_strings['LBL_CONFIG_GEOCODING_API_SECRET_DESC'] = 'Frase secreta para ser utilizado na comparação MD5 com proxy.';
$mod_strings['LBL_CONFIG_GEOCODING_LIMIT_TITLE'] = 'Limite de geocodificação:';
$mod_strings['LBL_CONFIG_GEOCODING_LIMIT_DESC'] = "'geocoding_limit' define o limite da pesquisa ao selecionar registos para geocodificar.";
$mod_strings['LBL_CONFIG_GOOGLE_GEOCODING_LIMIT_TITLE'] = 'Limite de geocodificação Google';
$mod_strings['LBL_CONFIG_GOOGLE_GEOCODING_LIMIT_DESC'] = "'google_geocoding_limit' define o limite de pedidos na geocodificação utilizando a API do Google Maps.";
$mod_strings['LBL_CONFIG_EXPORT_ADDRESSES_LIMIT_TITLE'] = 'Limite de endereços para exportação';
$mod_strings['LBL_CONFIG_EXPORT_ADDRESSES_LIMIT_DESC'] = "'export_addresses_limit' define o limite da consulta ao selecionar registos para exportar.";
$mod_strings['LBL_CONFIG_ALLOW_APPROXIMATE_LOCATION_TYPE_TITLE'] = "Permitir tipos de localização 'APROXIMADOS':";
$mod_strings['LBL_CONFIG_ALLOW_APPROXIMATE_LOCATION_TYPE_DESC'] = "'allow_approximate_location_type' - permite que tipos de locais 'APROXIMADO' sejam considerados 'OK' como resultados da geocodificação.";

$mod_strings['LBL_CONFIG_ADDRESS_CACHE_SETTINGS_TITLE'] = 'Configurações da cache de endereços:';
$mod_strings['LBL_CONFIG_ADDRESS_CACHE_GET_ENABLED_TITLE'] = 'Ativar a cache de endereços (Get):';
$mod_strings['LBL_CONFIG_ADDRESS_CACHE_GET_ENABLED_DESC'] = "'address_cache_get_enabled' permite que o módulo de cache de endereços obtenha dados da tabela de cache.";
$mod_strings['LBL_CONFIG_ADDRESS_CACHE_SAVE_ENABLED_TITLE'] = 'Ativar gravação de cache de endereços (Guardar):';
$mod_strings['LBL_CONFIG_ADDRESS_CACHE_SAVE_ENABLED_DESC'] = "'address_cache_save_enabled' permite que o módulo de endereços de cache guarde dados na tabela de cache.";

$mod_strings['LBL_CONFIG_LOGIC_HOOKS_SETTINGS_TITLE'] = 'Configurações do Logic Hooks';
$mod_strings['LBL_CONFIG_LOGIC_HOOKS_ENABLED_TITLE'] = 'Ativar todas as funcionalidades Logic Hooks:';
$mod_strings['LBL_CONFIG_LOGIC_HOOKS_ENABLED_DESC'] = "'logic_hooks_enabled' permite a atualização automática do Logic Hooks com base em objetos relacionados. Recomenda-se a sua desativação quando estiver a atualizar o SuiteCRM.";

$mod_strings['LBL_CONFIG_MARKER_MAPPING_SETTINGS_TITLE'] = 'Configurações do marcador/mapeamento:';
$mod_strings['LBL_CONFIG_MAP_MARKERS_LIMIT_TITLE'] = "Limite de marcadores no mapa:";
$mod_strings['LBL_CONFIG_MAP_MARKERS_LIMIT_DESC'] = "'map_markers_limit' define o limite da consulta ao selecionar os registos a serem exibidos num mapa.";
$mod_strings['LBL_CONFIG_MAP_DEFAULT_CENTER_LATITUDE_TITLE'] = "Centro predefinido para latitude do mapa:";
$mod_strings['LBL_CONFIG_MAP_DEFAULT_CENTER_LATITUDE_DESC'] = "'map_default_center_latitude' define a posição do centro predefinido da latitude para os mapas.";
$mod_strings['LBL_CONFIG_MAP_DEFAULT_CENTER_LONGITUDE_TITLE'] = "Centro padrão da longitude do mapa:";
$mod_strings['LBL_CONFIG_MAP_DEFAULT_CENTER_LONGITUDE_DESC'] = "'map_default_center_longitude' define a posição do centro padrão da longitude para os mapas.";
$mod_strings['LBL_CONFIG_MAP_DEFAULT_UNIT_TYPE_TITLE'] = "Tipo de unidade padrão do mapa:";
$mod_strings['LBL_CONFIG_MAP_DEFAULT_UNIT_TYPE_DESC'] = "'map_default_unit_type' define o tipo de unidade de medida padrão para os cálculos de distâncias. Valores: 'mi' (milhas) ou 'km' (quilómetros).";
$mod_strings['LBL_CONFIG_MAP_DEFAULT_DISTANCE_TITLE'] = "Distância predefinida do mapa:";
$mod_strings['LBL_CONFIG_MAP_DEFAULT_DISTANCE_DESC'] = "'map_default_distance' define a distância padrão utilizada para mapas baseadas na distância.";
$mod_strings['LBL_CONFIG_MAP_DUPLICATE_MARKER_ADJUSTMENT_TITLE'] = "Ajustamento dos marcadores duplicados no mapa:";
$mod_strings['LBL_CONFIG_MAP_DUPLICATE_MARKER_ADJUSTMENT_DESC'] = "'map_duplicate_marker_adjustment' define o ajustamento a ser adicionado à longitude e latitude nos casos de marcadores duplicados numa posição.";
$mod_strings['LBL_CONFIG_MAP_CLUSTER_GRID_SIZE_TITLE'] = "Tamanho da grelha de marcadores de agrupamentos:";
$mod_strings['LBL_CONFIG_MAP_CLUSTER_GRID_SIZE_DESC'] = "'map_clusterer_grid_size' é utilizado para definir o tamanho da grelha para o cálculo os agrupamentos do mapa ";
$mod_strings['LBL_CONFIG_MAP_MARKERS_CLUSTERER_MAX_ZOOM_TITLE'] = "Zoom máximo do agrupamento de marcadores no mapa:";
$mod_strings['LBL_CONFIG_MAP_MARKERS_CLUSTERER_MAX_ZOOM_DESC'] = "'map_clusterer_max_zoom' é utilizado para definir o nível máximo de zoom, a partir do qual o agrupamento não será aplicado.";
$mod_strings['LBL_CONFIG_CUSTOM_CONTROLLER_DESC'] = "Nota Importante: Todas as configurações guardadas podem ser encontrados na tabela 'config' dentro da categoria 'jjwg'. Não deverá utilizar um ficheiro personalizado controller.php para substituir as configurações.";
$mod_strings['LBL_JJWG_MAPS_JJWG_AREAS_FROM_JJWG_AREAS_TITLE'] = 'Áreas';
$mod_strings['LBL_JJWG_MAPS_JJWG_MARKERS_FROM_JJWG_MARKERS_TITLE'] = 'Marcadores';
$mod_strings['LBL_PARENT_ID'] = 'ID hospedeiro';
$mod_strings['LBL_JJWP_PARTNERS'] = 'Parceiros JJWP';
$mod_strings['LBL_GET_GOOGLE_API_KEY'] = 'Obter uma chave';
$mod_strings['LBL_GOOGLE_API_KEY'] = 'Chave de API do Google';
$mod_strings['LBL_ERROR_NO_GOOGLE_API_KEY'] = 'Por favor, defina a chave API da Google no painel administrativo do Google Maps.';

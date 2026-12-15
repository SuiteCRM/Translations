{*
/**
 *
 SugarCRM Community Edition es un programa de administración de las relaciones con los clientes, desarrollado por
 SugarCRM, Inc. Copyright (C) 2004-2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SalesAgility Ltd.
 * Copyright (C) 2011 - 2019 SalesAgility Ltd.
 *
 * Este programa es software libre, puedes redistribuirlo y/o modificarlo bajo
 * los términos de la GNU Affero General Public License, versión 3 publicada por la
 * Free Software Foundation con la inclusión del siguiente permiso adicional
 * a la Sección 15 según lo permitido en la Sección 7(a): PARA CUALQUIER PARTE DE LA OBRA DERIVADA
 * EN LA QUE LOS DERECHOS DE AUTOR SEAN PROPIEDAD DE SUGARCRM, SUGARCRM EXCLUYE TODA GARANTÍA
 * DE NO INFRACCIÓN DE DERECHOS DE TERCEROS.
 *
 * Este programa se distribuye con la esperanza de que sea útil, pero SIN
 * NINGUNA GARANTÍA; ni siquiera la garantía implícita de COMERCIABILIDAD o IDONEIDAD
 * PARA UN PROPÓSITO PARTICULAR. Consulte la Licencia Pública General GNU Affero para más
 * detalles.
 *
 * Deberías haber recibido una copia de la Licencia Pública General GNU Affero junto con
 * este programa; si no es así, consulte http://www.gnu.org/licenses o escriba a la Free
 * Software Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA
 * 02110-1301 EE. UU.
 *
 * Puedes ponerte en contacto con la sede central de SugarCRM, Inc. en 10050 North Wolfe Road,
 * SW2-130, Cupertino, CA 95014, EE. UU. o en la dirección de correo electrónico contact@sugarcrm.com.
 *
 * Las interfaces interactivas de usuario en versiones modificadas del código fuente y del código objeto
 * de este programa deben mostrar los Avisos Legales Adecuados, tal como se requiere en la
 * Sección 5 de la Licencia Pública General GNU Affero versión 3.
 *
 * De acuerdo con la Sección 7(b) de la Licencia Pública General GNU Affero versión 3,
 * estos Avisos Legales Adecuados deben mantener visible el logotipo de "Powered by
 * SugarCRM" y el logotipo de "Supercharged by SuiteCRM". Si mostrar los logotipos no es
 técnicamente viable por razones justificadas, los Avisos Legales Adecuados deberán
 * • mostrar las leyendas "Powered by SugarCRM" y "Supercharged by SuiteCRM".
 */
*}
<table border='0' cellpadding='0' cellspacing='0' width='100%'>
    <tr>
        <td width='99%'>
            <input type="hidden" class="sugar_field" id="{{$displayParams.key}}_address_street"
                   value="{$fields.{{$displayParams.key}}_address_street.value|escape:'html_entity_decode'|escape:'html'|url2html|nl2br}">
            <input type="hidden" class="sugar_field" id="{{$displayParams.key}}_address_city"
                   value="{$fields.{{$displayParams.key}}_address_city.value|escape:'html_entity_decode'|escape:'html'|url2html|nl2br}">
            <input type="hidden" class="sugar_field" id="{{$displayParams.key}}_address_state"
                   value="{$fields.{{$displayParams.key}}_address_state.value|escape:'html_entity_decode'|escape:'html'|url2html|nl2br}">
            <input type="hidden" class="sugar_field" id="{{$displayParams.key}}_address_country"
                   value="{$fields.{{$displayParams.key}}_address_country.value|escape:'html_entity_decode'|escape:'html'|url2html|nl2br}">
            <input type="hidden" class="sugar_field" id="{{$displayParams.key}}_address_postalcode"
                   value="{$fields.{{$displayParams.key}}_address_postalcode.value|escape:'html_entity_decode'|escape:'html'|url2html|nl2br}">
            {$fields.{{$displayParams.key}}_address_street.value|escape:'html_entity_decode'|escape:'html'|url2html|nl2br}
            <br>
            {$fields.{{$displayParams.key}}_address_city.value|escape:'html_entity_decode'|escape:'html'|url2html|nl2br} {$fields.{{$displayParams.key}}_address_state.value|escape:'html_entity_decode'|strip_tags|url2html|nl2br}
            &nbsp;&nbsp;{$fields.{{$displayParams.key}}_address_postalcode.value|escape:'html_entity_decode'|strip_tags|url2html|nl2br}
            <br>
            {$fields.{{$displayParams.key}}_address_country.value|escape:'html_entity_decode'|escape:'html'|url2html|nl2br}
        </td>
        {{if !empty($displayParams.enableConnectors)}}
        <td class="dataField">
            {{sugarvar_connector view='DetailView'}}
        </td>
        {{/if}}
        <td class='dataField' width='1%'>
            {{*
            Este es un código personalizado que puedes configurar para mostrar en la segunda columna de la dirección
            de la tabla.  Un ejemplo es el botón «Copiar» que aparece en la vista de detalle de Cuentas.
            Consulta modules/Accounts/views/view.detail.php para ver cómo se establece el valor
            *}}
            {$custom_code_{{$displayParams.key}}}
        </td>
    </tr>
</table>
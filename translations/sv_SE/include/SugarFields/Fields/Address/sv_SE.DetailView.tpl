{*
/**
 *
 * SugarCRM Community Edition är ett program för kundrelationshantering som utvecklats av
 * SugarCRM, Inc. Copyright © 2004–2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SalesAgility Ltd.
 * Copyright (C) 2011 - 2019 SalesAgility Ltd.
 *
 * Det här programmet är fri programvara. Du får vidaredistribuera och/eller ändra det enligt
 * villkoren i GNU Affero General Public License, version 3, som publicerats av
 * Free Software Foundation, med följande tillstånd tillagt
 * till avsnitt 15 enligt avsnitt 7(a): FÖR ALLA DELAR AV DET OMFATTADE VERKET
 * SOM SUGARCRM INNEHAR UPPHOVSRÄTTEN TILL FRISKRIVER SIG SUGARCRM FRÅN GARANTIN
 * ATT TREDJE PARTS RÄTTIGHETER INTE KRÄNKS.
 *
 * Programmet distribueras i hopp om att det ska vara till nytta, men UTAN
 * NÅGON GARANTI, inte ens underförstådd garanti om SÄLJBARHET eller LÄMPLIGHET
 * FÖR ETT VISST ÄNDAMÅL. Mer information finns i GNU Affero General Public License.
 * details.
 *
 * Du bör ha fått en kopia av GNU Affero General Public License tillsammans med
 * programmet. Om inte, se http://www.gnu.org/licenses eller skriv till Free
 * Software Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA
 * 02110-1301 USA.
 *
 * You can contact SugarCRM, Inc. huvudkontor på 10050 North Wolfe Road,
 * SW2-130, Cupertino, CA 95014, USA. eller via e-post till contact@sugarcrm.com.
 *
 * De interaktiva användargränssnitten i ändrade versioner av käll- och objektkoden
 * till detta program måste visa tillämpliga juridiska meddelanden enligt
 * avsnitt 5 i GNU Affero General Public License, version 3.
 *
 * Enligt avsnitt 7(b) i GNU Affero General Public License, version 3,
 * måste dessa tillämpliga juridiska meddelanden fortsätta visa logotyperna ”Powered by
 * SugarCRM” och ”Supercharged by SuiteCRM”. Om visningen av logotyperna inte
 * tekniskt rimligt möjligt, måste de tillämpliga juridiska meddelandena
 * visa orden ”Powered by SugarCRM” och ”Supercharged by SuiteCRM”.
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
            Det här är anpassad kod som du kan ange för att visa i adressens andra kolumn
            tabell.  Ett exempel är knappen ”Kopiera” i detaljvyn för konton.
            Se modules/Accounts/views/view.detail.php för att se vilket värde som anges
            *}}
            {$custom_code_{{$displayParams.key}}}
        </td>
    </tr>
</table>
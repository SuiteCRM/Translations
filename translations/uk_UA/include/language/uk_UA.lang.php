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

//the left value is the key stored in the db and the right value is ie display value
//to translate, only modify the right value in each key/value pair
$app_list_strings = array(
//e.g. auf Deutsch 'Contacts'=>'Contakten',
    'language_pack_name' => 'український (Ukrainian) - uk_UA',
    'moduleList' => array(
        'Home' => 'Головна',
        'ResourceCalendar' => 'Діаграма ресурсів',
        'Contacts' => 'Contacts',
        'Accounts' => 'Контрагенти',
        'Alerts' => 'Сповіщення',
        'Opportunities' => 'Угоди',
        'Cases' => 'Звернення',
        'Notes' => 'Нотатки',
        'Calls' => 'Дзвінки',
        'TemplateSectionLine' => 'Шаблонна секція строки',
        'Calls_Reschedule' => 'Перепланувати дзвінки',
        'Emails' => 'Електронні листи',
        'EAPM' => 'EAPM',
        'Meetings' => 'Зустрічі',
        'Tasks' => 'Завдання',
        'Calendar' => 'Календар',
        'Leads' => 'Leads',
        'Currencies' => 'Валюта',
        'Activities' => 'Activities',
        'Bugs' => 'Помилки',
        'Feeds' => 'RSS',
        'iFrames' => 'Мої сайти',
        'TimePeriods' => 'Звітні періоди',
        'ContractTypes' => 'Типи угод',
        'Schedulers' => 'Планувальник завдань',
        'Project' => 'Projects',
        'ProjectTask' => 'Проектні завдання',
        'Campaigns' => 'Маркет. кампанії',
        'CampaignLog' => 'Журнал маркет. кампанії',
        'Documents' => 'Documents',
        'DocumentRevisions' => 'Версії документів',
        'Connectors' => 'Підключення',
        'Roles' => 'Ролі',
        'Notifications' => 'Повідомлення',
        'Sync' => 'Синхронізація',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'Користувачі',
        'Employees' => 'Співробітники',
        'Administration' => 'Administration',
        'ACLRoles' => 'Roles',
        'InboundEmail' => 'Облікові записи вхідної пошти',
        'Releases' => 'Версії',
        'Prospects' => 'Огляд потенційних клієнтів',
        'Queues' => 'Черги',
        'EmailMarketing' => 'Маркетинг через електронну пошту',
        'EmailTemplates' => 'Шаблони ел. пошти',
        'ProspectLists' => 'Цілі - список',
        'SavedSearch' => 'Збережені пошуки',
        'UpgradeWizard' => 'Майстер оновлення',
        'Trackers' => 'Трекери',
        'TrackerSessions' => 'Сесії трекера',
        'TrackerQueries' => 'Запити трекера',
        'FAQ' => 'FAQ',
        'Newsletters' => 'Огляд рекламних проспектів',
        'SugarFeed' => 'SuiteCRM канал',
        'SugarFavorites' => 'SuiteCRM уподобання',

        'OAuthKeys' => 'Клієнтські OAuth ключі',
        'OAuthTokens' => 'Токени OAuth',
        'OAuth2Clients' => 'Клієнти OAuth',
        'OAuth2Tokens' => 'OAuth Tokens',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Home',
        'Dashboard' => 'Робочий стіл',
        'Contacts' => 'Контакт',
        'Accounts' => 'Контрагент',
        'Opportunities' => 'Угода',
        'Cases' => 'Звернення',
        'Notes' => 'Замітка',
        'Calls' => 'Дзвінок',
        'Emails' => 'Електронна пошта',
        'EmailTemplates' => 'Шаблон листа',
        'Meetings' => 'Зустріч',
        'Tasks' => 'Завдання',
        'Calendar' => 'Calendar',
        'Leads' => 'Попередній контакт',
        'Activities' => 'Захід',
        'History' => 'History',
        'Bugs' => 'Відстеження помилок',
        'KBDocuments' => 'База знань',
        'Feeds' => 'RSS',
        'iFrames' => 'My Sites',
        'TimePeriods' => 'Проміжок часу',
        'Project' => 'Проект',
        'ProjectTask' => 'Завдання проекту',
        'Prospects' => 'Адресат',
        'Campaigns' => 'Маркетингова кампанія',
        'Documents' => 'Document',
        'Sync' => 'Sync',
        'Users' => 'User',
        'SugarFavorites' => 'SuiteCRM Favorites',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Так',
        '2' => 'Ні',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Analyst',
        'Competitor' => 'Competitor',
        'Customer' => 'Customer',
        'Integrator' => 'Integrator',
        'Investor' => 'Investor',
        'Partner' => 'Partner',
        'Press' => 'Press',
        'Prospect' => 'Prospect',
        'Reseller' => 'Reseller',
        'Other' => 'Інше',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'Одяг',
        'Banking' => 'Банківська справа',
        'Biotechnology' => 'Біотехнології',
        'Chemicals' => 'Хімічна промисловість',
        'Communications' => 'Комунікації',
        'Construction' => 'Будівництво',
        'Consulting' => 'Консалтинг',
        'Education' => 'Освіта',
        'Electronics' => 'Електронне обладнання',
        'Energy' => 'Енергетика',
        'Engineering' => 'Інженерія',
        'Entertainment' => 'Розваги',
        'Environmental' => 'Екологія',
        'Finance' => 'Фінанси',
        'Government' => 'Уряд',
        'Healthcare' => 'Охорона здоров&#039;я',
        'Hospitality' => 'Готельна справа',
        'Insurance' => 'Страхування',
        'Machinery' => 'Машинобудування',
        'Manufacturing' => 'Виробництво',
        'Media' => 'Медіа',
        'Not For Profit' => 'Некомерційна діяльність',
        'Recreation' => 'Відпочинок',
        'Retail' => 'Торгівля',
        'Shipping' => 'Вантажні перевезення',
        'Technology' => 'Технології',
        'Telecommunications' => 'Телекомунікації',
        'Transportation' => 'Транспортні перевезення',
        'Utilities' => 'Комунальні системи',
        'Other' => 'Інше',
    ),
    'lead_source_default_key' => 'Self Generated',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Холодний дзвінок',
        'Existing Customer' => 'Існуючий клієнт',
        'Self Generated' => 'Self Generated',
        'Employee' => 'Співробітник',
        'Partner' => 'Partner',
        'Public Relations' => 'PR-діяльність',
        'Direct Mail' => 'Пряма розсилка',
        'Conference' => 'Конференція',
        'Trade Show' => 'Спеціалізована виставка',
        'Web Site' => 'Веб-сайт',
        'Word of mouth' => 'Усна рекомендація',
        'Email' => 'Електронна пошта',
        'Campaign' => 'Campaign',
        'Other' => 'Інше',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Existing Business',
        'New Business' => 'New Business',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Дохід',
        'Investment' => 'Інвестиції',
        'Expected_Revenue' => 'Очікуваний дохід',
        'Budget' => 'Бюджет',

    ),
    'subpanel_pagination_type' => [
        'pagination' => 'Розбивка на сторінки',
        'load-more' => 'Завантажити ще'
    ],
    'listview_pagination_type' => [
        'pagination' => 'Розбивка на сторінки',
        'load-more' => 'Завантажити ще'
    ],
    'record_modal_pagination_type' => [
        'pagination' => 'Розбивка на сторінки',
        'load-more' => 'Завантажити ще'
    ],
    //Note:  do not translate opportunity_relationship_type_default_key
//       it is the key for the default opportunity_relationship_type_dom value
    'opportunity_relationship_type_default_key' => 'Primary Decision Maker',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Primary Decision Maker',
        'Business Decision Maker' => 'Відповідальний за бізнес-рішення',
        'Business Evaluator' => 'Бізнес-експерт',
        'Technical Decision Maker' => 'Відповідальний за технічні рішення',
        'Technical Evaluator' => 'Технічний оцінювач',
        'Executive Sponsor' => 'Генеральний поручитель',
        'Influencer' => 'Що робить вплив',
        'Other' => 'Інше',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primary Contact',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Primary Contact',
        'Alternate Contact' => 'Альтернативний контакт',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'Нетто 15',
        'Net 30' => 'Нетто 30',
    ),
    'sales_stage_default_key' => 'Prospecting',
    'sales_stage_dom' => array(
        'Prospecting' => 'Просіювання кандидатів',
        'Qualification' => 'Кваліфікація',
        'Needs Analysis' => 'Аналіз потреб',
        'Value Proposition' => 'Пропозиція цінності',
        'Id. Decision Makers' => 'Визначення людей що приймають рішення',
        'Perception Analysis' => 'Аналіз реакції',
        'Proposal/Price Quote' => 'Комерц. пропозиція/Виставлення рахунку',
        'Negotiation/Review' => 'Узгодження/Перегляд',
        'Closed Won' => 'Успішно закрито',
        'Closed Lost' => 'Закрито без успіху',
    ),
    'sales_probability_dom' => // keys must be the same as sales_stage_dom
        array(
            'Prospecting' => '10',
            'Qualification' => '20',
            'Needs Analysis' => '25',
            'Value Proposition' => '30',
            'Id. Decision Makers' => '40',
            'Perception Analysis' => '50',
            'Proposal/Price Quote' => '65',
            'Negotiation/Review' => '80',
            'Closed Won' => '100',
            'Closed Lost' => '0',
        ),
    'activity_dom' => array(
        'Call' => 'Call',
        'Meeting' => 'Meeting',
        'Task' => 'Task',
        'Email' => 'Електронна пошта',
        'Note' => 'Note',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'Пан',
        'Ms.' => 'Пані',
        'Mrs.' => 'Пані',
        'Miss' => 'Міс',
        'Dr.' => 'Д-р',
        'Prof.' => 'Проф.',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Pretty URL (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 хвилина до',
        300 => '5 хвилин до',
        600 => '10 хвилин до',
        900 => '15 хвилин до',
        1800 => '30 хвилин до',
        3600 => '1 година до',
        7200 => '2 години до',
        10800 => '3 години до',
        18000 => '5 годин до',
        86400 => '1 день до',
    ),

    // snooze for alerts
    'snooze_alert_timer' => array(
        60 => 'Відкласти на 1 хвилину',
        300 => 'Відкласти на 5 хвилин',
        600 => 'Відкласти на 10 хвилин',
        900 => 'Відкласти на 15 хвилин',
        1800 => 'Відкласти на 30 хвилин',
        3600 => 'Відкласти на 1 годину',
        7200 => 'Відкласти на 2 години',
        10800 => 'Відкласти на 3 години',
        18000 => 'Відкласти на 5 годин',
        86400 => 'Відкласти на 1 день',
    ),

    'snooze_alert_timer_simple' => array(
        60 => '1 хвилина',
        300 => '5 хвилин',
        600 => '10 хвилин',
        900 => '15 хвилин',
        1800 => '30 хвилин',
        3600 => '1 година',
        7200 => '2 години',
        10800 => '3 години',
        18000 => '5 годин',
        86400 => '1 день',
    ),

    'task_priority_default' => 'Medium',
    'task_priority_dom' => array(
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'task_status_default' => 'Not Started',
    'task_status_dom' => array(
        'Not Started' => 'Not Started',
        'In Progress' => 'У процесі',
        'Completed' => 'Завершено',
        'Pending Input' => 'Pending Input',
        'Deferred' => 'Відкладено',
    ),
    'meeting_status_default' => 'Planned',
    'meeting_status_dom' => array(
        'Planned' => 'Planned',
        'Held' => 'Відбулася',
        'Not Held' => 'Не відбулася',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'WebEx',
    ),
    'meeting_type_dom' => array(
        'Other' => 'Інше',
        'Sugar' => 'SuiteCRM',
    ),
    'call_status_default' => 'Planned',
    'call_status_dom' => array(
        'Planned' => 'Planned',
        'Held' => 'Held',
        'Not Held' => 'Not Held',
    ),
    'call_direction_default' => 'Outbound',
    'call_direction_dom' => array(
        'Inbound' => 'Вхідний',
        'Outbound' => 'Outbound',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'New',
        'Assigned' => 'Assigned',
        'In Process' => 'У процесі',
        'Converted' => 'Перетворено',
        'Recycled' => 'Повторний',
        'Dead' => 'Загублений',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'High',
        'P2' => 'Medium',
        'P3' => 'Low',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Звичайний користувач',
        'Administrator' => 'Адміністратор',
    ),
    'user_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Неактивна',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'Код на вашій електронній пошті',
    ),
    'employee_status_dom' => array(
        'Active' => 'Active',
        'Terminated' => 'Звільнено',
        'Leave of Absence' => 'У відпустці',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'MSN',
        'Yahoo!' => 'Yahoo!',
        'AOL' => 'AOL',
    ),
    'project_task_priority_options' => array(
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'project_task_priority_default' => 'Medium',

    'project_task_status_options' => array(
        'Not Started' => 'Not Started',
        'In Progress' => 'In Progress',
        'Completed' => 'Completed',
        'Pending Input' => 'Pending Input',
        'Deferred' => 'Deferred',
    ),
    'project_task_utilization_options' => array(
        '0' => 'немає',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Draft',
        'In Review' => 'У розгляді',
        'Underway' => 'Реалізується',
        'On_Hold' => 'Ведеться',
        'Completed' => 'Completed',
    ),
    'project_status_default' => 'Draft',

    'project_duration_units_dom' => array(
        'Days' => 'Днів',
        'Hours' => 'Годин',
    ),

    'activity_status_type_dom' => array(
        '' => '--Не вибрано--',
        'active' => 'Active',
        'inactive' => 'Inactive',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Accounts',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Account',
        'Opportunities' => 'Opportunity',
        'Cases' => 'Case',
        'Leads' => 'Lead',
        'Contacts' => 'Контакт', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Bug',
        'Project' => 'Project',

        'Prospects' => 'Target',
        'ProjectTask' => 'Project Task',

        'Tasks' => 'Task',

        'AOS_Contracts' => 'Угода',
        'AOS_Invoices' => 'Рахунок',
        'AOS_Quotes' => 'Пропозиція',
        'AOS_Products' => 'Product',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Account',
        'Contacts' => 'Контакт',
        'Opportunities' => 'Opportunity',
        'Campaigns' => 'Campaign',
        'Tasks' => 'Task',
        'Emails' => 'Електронна пошта',

        'Bugs' => 'Bug',
        'Project' => 'Project',
        'ProjectTask' => 'Project Task',
        'Prospects' => 'Target',
        'Cases' => 'Case',
        'Leads' => 'Lead',

        'Meetings' => 'Meeting',
        'Calls' => 'Call',

        'AOS_Contracts' => 'Договір',
        'AOS_Invoices' => 'Рахунок',
        'AOS_Quotes' => 'Пропозиція',
        'AOS_Products' => 'Product',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Account',
        'Contacts' => 'Контакт',
        'Tasks' => 'Task',
        'Opportunities' => 'Opportunity',

        'Bugs' => 'Bug',
        'Cases' => 'Case',
        'Leads' => 'Lead',

        'Project' => 'Project',
        'ProjectTask' => 'Project Task',

        'Prospects' => 'Target',

        'AOS_Contracts' => 'Договір',
        'AOS_Invoices' => 'Рахунок',
        'AOS_Quotes' => 'Пропозиція',
        'AOS_Products' => 'Product',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Комерційні пропозиції',
        'AOS_Invoices' => 'Рахунок-фактура',
        'AOS_Contracts' => 'Угоди',
    ),
    'issue_priority_default_key' => 'Medium',
    'issue_priority_dom' => array(
        'Urgent' => 'Строковий',
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Accepted',
        'Duplicate' => 'Duplicate',
        'Closed' => 'Closed',
        'Out of Date' => 'Out of Date',
        'Invalid' => 'Invalid',
    ),

    'issue_status_default_key' => 'New',
    'issue_status_dom' => array(
        'New' => 'New',
        'Assigned' => 'Assigned',
        'Closed' => 'Closed',
        'Pending' => 'Pending',
        'Rejected' => 'Rejected',
    ),

    'bug_priority_default_key' => 'Medium',
    'bug_priority_dom' => array(
        'Urgent' => 'Urgent',
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Accepted',
        'Duplicate' => 'Duplicate',
        'Fixed' => 'Виправлена',
        'Out of Date' => 'Out of Date',
        'Invalid' => 'Invalid',
        'Later' => 'Відкладена',
    ),
    'bug_status_default_key' => 'New',
    'bug_status_dom' => array(
        'New' => 'New',
        'Assigned' => 'Assigned',
        'Closed' => 'Closed',
        'Pending' => 'Pending',
        'Rejected' => 'Rejected',
    ),
    'bug_type_default_key' => 'Bug',
    'bug_type_dom' => array(
        'Defect' => 'Помилка',
        'Feature' => 'Особливість',
    ),
    'case_type_dom' => array(
        'Administration' => 'Administration',
        'Product' => 'Product',
        'User' => 'User',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Внутрішній запит',
        'Forum' => 'Форум',
        'Web' => 'Веб-реклама',
        'InboundEmail' => 'Електронна пошта',
    ),

    'file_field_storage_type_dom' => [
        'private-documents' => 'Private Documents',
        'public-documents' => 'Public Documents',
        'archived-documents' => 'Archived Documents',
    ],


    'image_field_storage_type_dom' => [
        'private-images' => 'Private Images',
        'public-images' => 'Public Images',
    ],

    'product_category_default_key' => '',
    'product_category_dom' => array(
        '' => '',
        'Accounts' => 'Контрагенти',
        'Activities' => 'Activities',
        'Bugs' => 'Bugs',
        'Calendar' => 'Calendar',
        'Calls' => 'Calls',
        'Campaigns' => 'Campaigns',
        'Cases' => 'Cases',
        'Contacts' => 'Contacts',
        'Currencies' => 'Currencies',
        'Dashboard' => 'Робочий стіл',
        'Documents' => 'Documents',
        'Emails' => 'Emails',
        'Feeds' => 'Канали',
        'Forecasts' => 'Прогноз',
        'Help' => 'Довідка',
        'Home' => 'Home',
        'Leads' => 'Leads',
        'Meetings' => 'Meetings',
        'Notes' => 'Notes',
        'Opportunities' => 'Opportunities',
        'Outlook Plugin' => 'Outlook-плагін',
        'Projects' => 'Projects',
        'Quotes' => 'Комерційні пропозиції',
        'Releases' => 'Releases',
        'RSS' => 'RSS',
        'Studio' => 'Студія',
        'Upgrade' => 'Оновлення',
        'Users' => 'Users',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Планується',
        'Active' => 'Active',
        'Inactive' => 'Inactive',
        'Complete' => 'Готово',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Продажі по телефону',
        'Mail' => 'Поштова розсилка',
        'Email' => 'Електронна пошта',
        'Print' => 'Друк',
        'Web' => 'Web',
        'Radio' => 'Радіо',
        'Television' => 'Телебачення',
        'NewsLetter' => 'Рекламний проспект',
        'Survey' => 'Опитування',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Щотижня',
        'Monthly' => 'Щомісяця',
        'Quarterly' => 'Щокварталу',
        'Annually' => 'Щорічно',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'Січень',
        '2' => 'Лютий',
        '3' => 'Березень',
        '4' => 'Квітень',
        '5' => 'Тра',
        '6' => 'Червень',
        '7' => 'Липень',
        '8' => 'Серпень',
        '9' => 'Вересень',
        '10' => 'Жовтень',
        '11' => 'Листопад',
        '12' => 'Грудень',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'Січ',
        '2' => 'Лют',
        '3' => 'Бер',
        '4' => 'Кві',
        '5' => 'May',
        '6' => 'Чер',
        '7' => 'Лип',
        '8' => 'Сер',
        '9' => 'Вер',
        '10' => 'Жов',
        '11' => 'Лис',
        '12' => 'Гру',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Неділя',
        '2' => 'Понеділок',
        '3' => 'Вівторок',
        '4' => 'Середа',
        '5' => 'Четвер',
        '6' => 'П\'ятниця',
        '7' => 'Субота',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Нд',
        '2' => 'Пн',
        '3' => 'Вт',
        '4' => 'Ср',
        '5' => 'Чт',
        '6' => 'Пт',
        '7' => 'Сб',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'дня',
        'pm' => 'am',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'AM ',
        'PM' => 'PM',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Особистий',
        'group' => 'Група',
        'bounce' => 'Відхилення електронної пошти',
    ],

    'dom_inbound_email_auth_types' => [
        'basic' => 'Авторизація по паролю (Basic)',
        'oauth' => 'OAuth',
    ],

    'dom_outbound_email_auth_types' => [
        'no_auth' => 'No Auth',
        'basic' => 'Авторизація по паролю (Basic)',
        'oauth' => 'OAuth',
    ],

    'dom_external_oauth_connection_types' => [
        'personal' => 'Personal',
        'group' => 'Group',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Personal',
        'group' => 'Group',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Pending',
        'running' => 'Виконується',
        'failed' => 'Failed',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Completed'
    ],

    'dom_processes_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Pending',
        'running' => 'Виконується',
        'failed' => 'Failed',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Completed'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'Queueing',
        'processing' => 'Processing',
        'finalizing' => 'Finalizing',
        'completed' => 'Completed',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'Personal',
        'group' => 'Group',
        'system' => 'Система',
        'system-override' => 'Перевизначено системою',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Active',
        'Inactive' => 'Inactive',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Пошук декількох слів',
      'single' => 'Пошук одного слова',
    ],

    'dom_email_types' => array(
        'out' => 'Відправлено',
        'archived' => 'Архів',
        'draft' => 'Draft',
        'inbound' => 'Inbound',
        'campaign' => 'Campaign',
    ),
    'dom_email_status' => array(
        'archived' => 'Archived',
        'closed' => 'Closed',
        'draft' => 'В чернетки',
        'read' => 'Прочитано',
        'replied' => 'Дано відповідь',
        'sent' => 'Sent',
        'send_error' => 'Помилка відправки',
        'unread' => 'Непрочитано',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Archived',
    ),

    'dom_email_server_type' => array(
        '' => '--None--',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '--None--',
        'createcase' => 'Нове звернення',
        'bounce' => 'Обробка повернення',
    ),
    'dom_email_distribution' => array(
        '' => '--None--',
        'direct' => 'Пряме призначення',
        'roundRobin' => 'У циклі',
        'leastBusy' => 'Найменш зайнятої',
    ),
    'dom_email_errors' => array(
        1 => 'Виберіть лише одиного користувача, коли призначаєте товари напряму.',
        2 => 'Слід призначати тільки перевірені товари при призначенні їх напряму.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Так',
        'bool_false' => 'No',
    ),
    'dom_int_bool' => array(
        1 => 'Так',
        0 => 'No',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Так',
        '0' => 'No',
    ),
    'dom_switch_bool' => array(
        'on' => 'Так',
        'off' => 'No',
        '' => 'No',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'Поштовий клієнт SuiteCRM',
        'mailto' => 'Зовнішній поштовий клієнт',
    ),

    'dom_editor_type' => array(
        'none' => 'Стандартний редактор HTML',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Формат електронної пошти за замовчуванням',
        'html' => 'HTML-повідомлення',
        'plain' => 'Текстове повідомлення',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Час запуску пройшов, не виконуємо.',
        'ready' => 'Готово',
        'in progress' => 'In Progress',
        'failed' => 'Невдало',
        'completed' => 'Completed',
        'no curl' => 'Не запущено: cURL не доступний',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Inactive',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Хвилин',
        'hour' => 'Hours',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Marketing',
        'Knowledege Base' => 'Knowledge Base',
        'Sales' => 'Sales',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Archived',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'Marketing Collateral',
        'Product Brochures' => 'Product Brochures',
        'FAQ' => 'FAQ',
    ),

    'document_status_dom' => array(
        'Active' => 'Active',
        'Draft' => 'Draft',
        'FAQ' => 'FAQ',
        'Expired' => 'Expired',
        'Under Review' => 'Under Review',
        'Pending' => 'Pending',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Об&#039;єднання пошти',
        'eula' => 'Угода користувача (EULA)',
        'nda' => 'Угоду про нерозголошення (NDA)',
        'license' => 'Ліцензійна угода',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Приймаю',
        'decline' => 'Відхилено',
        'tentative' => 'Під питанням',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Accepted',
        'decline' => 'Відхилено',
        'tentative' => 'Tentative',
        'none' => 'Немає',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'None',
        'Daily' => 'Щодня',
        'Weekly' => 'Weekly',
        'Monthly' => 'Monthly',
        'Yearly' => 'Щороку',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'день(дні)',
        'Weekly' => 'тиждень(тиждні)',
        'Monthly' => 'місяць(місяці)',
        'Yearly' => 'рік(роки)',
    ),

    'duration_dom' => array(
        '' => 'None',
        '900' => '15 хвилин',
        '1800' => '30 хвилин',
        '2700' => '45 хвилин',
        '3600' => '1 година',
        '5400' => '1,5 години',
        '7200' => '2 години',
        '10800' => '3 години',
        '21600' => '6 годин',
        '86400' => '1 день',
        '172800' => '2 дні',
        '259200' => '3 дні',
        '604800' => '1 тиждень',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'За замовчуванням',
        'seed' => 'Першоджерело',
        'exempt_domain' => 'Виняток - по домену',
        'exempt_address' => 'Виняток - по email-адресі',
        'exempt' => 'Виняток - по ID',
        'test' => 'Тест',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Active',
        'draft' => 'Draft',
        'scheduled' => 'Scheduled',
        'pending_send' => 'Pending Send',
        'aborted' => 'Aborted',
        'sending' => 'Sending',
        'sent' => 'Sent',
        'paused' => 'Paused',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Prevent sending to duplicate records and email addresses',
        'record' => 'Prevent sending to duplicate records',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'Not Started',
        'in_progress' => 'In Progress',
        'finished' => 'Finished',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legacy',
        'marketing' => 'Marketing',
        'survey' => 'Опитування',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'Не доставлені (ін.)',
        'invalid email' => 'Не доставлені (неверн. адр).',
        'link' => 'Переходи по посиланнях',
        'viewed' => 'Переглянуті',
        'removed' => 'Ті, що відписалися',
        'lead' => 'Створені попер. конт.',
        'contact' => 'Створені контакти',
        'blocked' => 'Заблоковані',
        'Survey' => 'Опитування пройдене',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Contacts',
        'Users' => 'Users',
        'Prospects' => 'Targets',
        'Leads' => 'Leads',
        'Accounts' => 'Контрагенти',
    ),
    'merge_operators_dom' => array(
        'like' => 'Містить',
        'exact' => 'Точна відповідність',
        'start' => 'Починається з',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Так',
        'false' => 'No',
        'required' => 'Необхідно',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Заблокований',
        1 => 'Доступний',
        2 => 'Пошук',
        3 => 'Обраний фільтр за замовчуванням',
        4 => 'Тільки фільтр',
    ),

    'projects_priority_options' => array(
        'high' => 'High',
        'medium' => 'Medium',
        'low' => 'Low',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Not Started',
        'inprogress' => 'In Progress',
        'completed' => 'Completed',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Розгорнути легенду',
        'collapselegend' => 'Згорнути легенду',
        'clickfordrilldown' => 'Натисніть для перегляду деталей',
        'detailview' => 'Докладно...',
        'piechart' => 'Кругова діаграма',
        'groupchart' => 'Група діаграм',
        'stackedchart' => 'Діаграма з накопиченням',
        'barchart' => 'Гістограма',
        'horizontalbarchart' => 'Горизонтальна гістограма',
        'linechart' => 'Лінійна діаграма',
        'noData' => 'Немає даних',
        'print' => 'Print',
        'pieWedgeName' => 'секції',
    ),
    'release_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Inactive',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Одинарні лапки (\')',
        '"' => 'Подвійні лапки (")',
        '' => 'None',
        'other' => 'Інший:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '.',
        ':' => ':',
        '|' => '|',
        'other' => 'Other:',
    ),
    'link_target_dom' => array(
        '_blank' => 'Нова сторінка',
        '_self' => 'Поточна сторінка',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Не авто-оновлювати',
        '30' => 'Кожні 30 секунд',
        '60' => 'Кожну хвилину',
        '180' => 'Кожні 3 хвилини',
        '300' => 'Кожні 5 хвилин',
        '600' => 'Кожні 10 хвилин',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Ніколи',
        '30' => 'Every 30 seconds',
        '60' => 'Every 1 minute',
        '180' => 'Every 3 minutes',
        '300' => 'Every 5 minutes',
        '600' => 'Every 10 minutes',
    ),
    'date_range_search_dom' => array(
        '=' => 'Рівно',
        'not_equal' => 'Нерівно',
        'greater_than' => 'Більше, ніж',
        'less_than' => 'Менше, ніж',
        'last_7_days' => 'Минулі 7 днів',
        'next_7_days' => 'Наступні 7 днів',
        'last_30_days' => 'Останні 30 днів',
        'next_30_days' => 'Наступні 30 днів',
        'last_month' => 'Минулий місяць',
        'this_month' => 'Цей місяць',
        'next_month' => 'Наступний місяць',
        'last_year' => 'Минулий рік',
        'this_year' => 'Цей рік',
        'next_year' => 'Наступний рік',
        'between' => 'Між',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Equals',
        'not_equal' => 'Не дорівнює',
        'greater_than' => 'Більше, ніж',
        'greater_than_equals' => 'Більше або дорівнює',
        'less_than' => 'Менше ніж',
        'less_than_equals' => 'Менше або дорівнює',
        'between' => 'Is Between',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Копіювати',
        'move' => 'Перемістити',
        'donothing' => 'Нічого не робити',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Результати',
    'ERR_SEARCH_INVALID_QUERY' => 'Виникла помилка під час пошуку. Можливо, ваш запит не відповідає вимогам системи пошуку.',
    'ERR_SEARCH_NO_RESULTS' => 'Пошук за обраними вами критеріями не приніс результатів. Спробуйте розширити свій пошук.',
    'LBL_SEARCH_PERFORMED_IN' => 'Пошук виконано у',
    'LBL_EMAIL_CODE' => 'Код на вашій електронній пошті:',
    'LBL_SEND' => 'Відправити',
    'LBL_SEND_BUTTON_TITLE' => 'Send',
    'LBL_LOGOUT' => 'Вийти',
    'LBL_LOGOUT_SUCCESS' => 'Вихід здійснено успішно',
    'LBL_LOGGED_OUT_MESSAGE' => 'Ви вийшли з системи',
    'LBL_LOGIN_AGAIN' => 'Увійти знову ',
    'LBL_TOUR_NEXT' => 'Далі',
    'LBL_TOUR_SKIP' => 'Пропустити',
    'LBL_TOUR_BACK' => 'Назад',
    'LBL_TOUR_TAKE_TOUR' => 'Почати знайомство з системою',
    'LBL_MOREDETAIL' => 'Детальніше', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Inline редагування', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'View', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Фільтер', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Додати', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Додати адресу електронної пошти', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Показати/Приховати', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Видалення', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Очистити', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'Візитна картка (vCard)', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Remove', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Видалити адресу електронної пошти', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Відмовитися від розсилання',
    'LBL_ID_FF_INVALID' => 'Зробити недійсним',
    'LBL_ADD' => 'Add', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Логотип компанії', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Підключення',
    'LBL_CLOSEINLINE' => 'Close',
    'LBL_VIEWINLINE' => 'View',
    'LBL_INFOINLINE' => 'Інформація',
    'LBL_PRINT' => 'Print',
    'LBL_HELP' => 'Help',
    'LBL_ID_FF_SELECT' => 'Вибрати',
    'DEFAULT' => 'Базові',
    'LBL_SORT' => 'Сортувати',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Включити шифрування (SSL або TLS)',
    'LBL_NO_ACTION' => 'Немає такої дії з іменем: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Немає доступних дій',
    'LBL_NO_DATA' => 'Немає даних',

    'LBL_ROUTING_FLAGGED' => 'вказати значення (прапор)',
    'LBL_ROUTING_TO' => 'у',
    'LBL_ROUTING_TO_ADDRESS' => 'адреси',
    'LBL_ROUTING_WITH_TEMPLATE' => 'з шаблону',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Це актуальні записи в значеннях полів офісного телефону та адреси. Перезаписати ці значення парами значень офісного телефону та адреси вибраного облікового запису, натисніть "ОК". Залишити поточні значення, натисніть "Cancel".',
    'LBL_DROP_HERE' => '[Перемістити сюди]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Використовувати налаштування Gmail™',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Назва',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Параметри сервера вихідної пошти',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'Пароль до SMTP',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP-порт',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'Сервер вихідної пошти',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP-логін',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'За замовчуванням',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Увага: Відсутня ім\'я користувача та пароль для вихідного облікового запису електронної пошти.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Будь ласка, під\'єднайтеся до зовнішньої служби OAuth.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Попередження: Пароль не було обрано.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Попередження: Не надані дані для авторизації',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Налаштувати облікові записи електронної пошти, щоб переглядати вхідні повідомлення електронної пошти з Ваших облікових записів електронної пошти.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Надати інформацію щодо поштового серверу SMTP, яка використовується для вихідної пошти в поштових облікових записах.',
    'ERR_TIMEOUT' => "Примусово завершитися з помилкою, якщо виникне тайм-аут",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Готово',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Clear',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Кому:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Копія:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Прихована копія:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'Кому/Копія/Прихована копія',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'Адреса електронної пошти',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Фільтер',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Назва',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Адресу не знайдено',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Зберегти та додати до адресної книги',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Виберіть одержувачів електронної пошти',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Адресна книга',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Увага! Обліковий запис сервера для відправлення пошти, який ви намагаєтесь видалити, пов\'язаний із існуючим обліковим записом вхідної пошти. Чи бажаєте продовжити?',
    'LBL_EMAIL_ADDRESSES' => 'Адреси електронної пошти',
    'LBL_EMAIL' => 'Розсилка електронною поштою',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'Адреса електронної пошти',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'Ви дали дозвіл на маркетингове листування на вашу адресу: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Не вдалося підтвердити адресу електронної пошти',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Імпорт до SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Призначення відповідального',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Вкласти файл до листа',
    'LBL_EMAIL_ATTACHMENT' => 'Вкладений файл',
    'LBL_EMAIL_ATTACHMENTS' => 'З Вашого комп\'ютера',
    'LBL_EMAIL_ATTACHMENTS2' => 'З документів, що знаходяться в SuiteCRM',
    'LBL_EMAIL_ATTACHMENTS3' => 'Шаблон вкладення',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Файл',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Document',
    'LBL_EMAIL_BCC' => 'Прихована копія',
    'LBL_EMAIL_CANCEL' => 'Скасування',
    'LBL_EMAIL_CC' => 'Копія',
    'LBL_EMAIL_CHARSET' => 'Кодування',
    'LBL_EMAIL_CHECK' => 'Перевірити пошту',
    'LBL_EMAIL_CHECKING_NEW' => 'Перевірка наявності нових повідомлень електронної пошти',
    'LBL_EMAIL_CHECKING_DESC' => 'Будь ласка зачекайте... <br><br>Якщо це перша перевірка облікового запису, то вона може тривати деякий час.',
    'LBL_EMAIL_CLOSE' => 'Close',
    'LBL_EMAIL_COFFEE_BREAK' => 'Перевірка наявності нових повідомлень електронної пошти. <br><br>Велика кількість повідомлень потребує певного часу для обробки.',

    'LBL_EMAIL_COMPOSE' => 'Електронна пошта',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Будь ласка, введіть одержувача(ів) для цього повідомлення.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Тіло цього листа порожнє. Надіслати цей лист?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'У цього повідомлення немає теми. Надіслати його таким?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(немає теми)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Будь ласка, введіть дійсну адресу електронної пошти для до полів Копія і Прихована Копія',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Закрити цей лист без збереження?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Ви дійсно бажаєте видалити цей підпис?',

    'LBL_EMAIL_SENT_SUCCESS' => 'Повідомлення надіслано',

    'LBL_EMAIL_CREATE_NEW' => '--Створити при збереженні--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Кілька',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Пусто',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Відправленно',
    'LBL_EMAIL_DATE_TODAY' => 'Сьогодні',
    'LBL_EMAIL_DELETE' => 'Delete',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Видалити вибрані повідомлення?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Повідомлення успішно видалені.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Видалення повідомлення',
    'LBL_EMAIL_DETAILS' => 'Подробиці',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'Тільки основну адресу буде використано при роботі з контактами.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Очистити кошик',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Видалення сервера вихідної пошти',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Очищення кешу пошти',
    'LBL_EMAIL_EMPTY_MSG' => 'Немає листів для відображення.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Тут будуть адреси електронної пошти, але зараз жодної адреси не додано.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Ім\'я папки повинне бути унікальним і не пустим. Будь ласка, спробуйте ще раз.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Не можна видалити папку. Папка або її вміст містить повідомлення  або зв\'язаний обліковий завис email',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Не вдалося визначити цільову папку з контексту.  Спробуй ще раз.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Будь ласка перевірте налаштування.',
    'LBL_EMAIL_ERROR_DESC' => 'Виявлені помилки: ',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'У Вас немає доступу до цієї сторінки. Зв&#039;яжіться з вашим системним адміністратором для отримання відповідних прав.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'Імена папок SuiteCRM повинні бути унікальними.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Будь ласка, введіть слово для пошуку.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Відбулася помилка',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Повідомлення видалено з сервера',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Листа було видалено з сервера, або переміщено в іншу теку',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Не вдалося підключитися до поштового сервера. Будь ласка, зверніться до адміністратора',
    'LBL_EMAIL_ERROR_MOVE' => 'Переміщення електронної пошти між серверами та/або обліковими записами не підтримується.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Помилка переміщення',
    'LBL_EMAIL_ERROR_NAME' => 'Будь ласка, вкажіть ім\'я.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Потрібно вказати від кого буде відправлено листа. Будь ласка, введіть діючу адресу електронної пошти.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Будь ласка, надайте файл.',
    'LBL_EMAIL_ERROR_SERVER' => 'Необхідна адреса поштового сервера.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Обліковий запис пошти може не бути збережений.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Сталася помилка під час бесіди нашого сервера з поштовим.',
    'LBL_EMAIL_ERROR_USER' => 'Потрібно ім\'я для входу.',
    'LBL_EMAIL_ERROR_PORT' => 'Потрібен порт поштового сервера.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'Потрібно обрати протокол сервера.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Потрібна тека, яка підлягає спостереженню.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Необхідно вказати теку Кошика для сміття.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Ця інформація недоступна',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Не визначено сервер для вихідної пошти.',
    'LBL_EMAIL_ERROR_SENDING' => 'Помилка надсилання листа. Будь ласка, зверніться до адміністратора по допомогу.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Теки',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Add',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Додати нову теку',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Перейменувати теку',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Зберегти',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Додати цю теку до',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Ця тека не може бути змінена',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Чи бажаєте видалити цю теку?\nЦю операцію скасувати не буде можливо.\nВидалення теки призведе до видалення всіх вкладених тек.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Назва нової теки',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Будь ласка, виберіть теку перед виконанням цієї дії.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Керування теками',

    'LBL_EMAIL_FORWARD' => 'Переслати',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Завантажено [[count]] з [[total]] листів',
    'LBL_EMAIL_FROM' => 'Від',
    'LBL_EMAIL_GROUP' => 'групова',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Group',
    'LBL_EMAIL_HOME_FOLDER' => 'Home',
    'LBL_EMAIL_IE_DELETE' => 'Видалення облікового запису електронної пошти',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Видалення підпису',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Ви впевнені, що ви хотіли б видалити цей обліковий запис електронної пошти?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Видалення успішно.',
    'LBL_EMAIL_IE_SAVE' => 'Збереження інформації щодо облікового запису пошти',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Імпортування листів електронної пошти',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Імпорт листів до SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Імпорт налаштувань',
    'LBL_EMAIL_INVALID' => 'Invalid',
    'LBL_EMAIL_LOADING' => 'Завантаження......',
    'LBL_EMAIL_MARK' => 'Помітити',
    'LBL_EMAIL_MARK_FLAGGED' => 'Позначити як',
    'LBL_EMAIL_MARK_READ' => 'Як прочитане',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'Як не позначене',
    'LBL_EMAIL_MARK_UNREAD' => 'Як непрочитане',
    'LBL_EMAIL_ASSIGN_TO' => 'Відповідальна особа',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Створити теку',
    'LBL_EMAIL_MENU_COMPOSE' => 'Написати листа',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Видалити теку',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Очистити кошик',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Синхронізувати',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Видалити файли кешу',
    'LBL_EMAIL_MENU_REMOVE' => 'Remove',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Перейменувати папку',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Перейменування теки',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Будь ласка, зробіть необхідний вибір перед виконанням цієї операції.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Створити папку (на віддаленому комп\'ютері або в SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Видалити теку (на віддаленому комп\'ютері або в SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Очищує всі кошики для вашого облікового запису',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Відмітити повідомлення як прочитане(-і)',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Видалити відмітку з повідомлення(ь)',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Перейменувати папку (на віддаленому комп\'ютері або в SuiteCRM)',

    'LBL_EMAIL_MESSAGES' => 'повідомлення',

    'LBL_EMAIL_ML_NAME' => 'Назва списку розсилки',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Вибрані адреси розсилки',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Доступні адреси розсилки',

    'LBL_EMAIL_MULTISELECT' => 'Утримуйте <b>Ctrl</b>, щоб вибрати кілька позиції< br />(<b>CMD</b> для користувачів Mac)',

    'LBL_EMAIL_NO' => 'No',
    'LBL_EMAIL_NOT_SENT' => 'Система не в змозі виконати ваш запит. Будь ласка, зв&#039;яжіться з системним адміністратором.',

    'LBL_EMAIL_OK' => 'Гаразд',
    'LBL_EMAIL_ONE_MOMENT' => 'Будь ласка, зачекайте...',
    'LBL_EMAIL_OPEN_ALL' => 'Відкрити декілька повідомлень',
    'LBL_EMAIL_OPTIONS' => 'Опції',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Швидке створення повідомлення',
    'LBL_EMAIL_OPT_OUT' => 'Opted Out',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Не писати/Не вірна адреса',
    'LBL_EMAIL_PERFORMING_TASK' => 'Виконання завдання',
    'LBL_EMAIL_PRIMARY' => 'Основний',
    'LBL_EMAIL_PRINT' => 'Print',

    'LBL_EMAIL_QC_BUGS' => 'Bug',
    'LBL_EMAIL_QC_CASES' => 'Case',
    'LBL_EMAIL_QC_LEADS' => 'Lead',
    'LBL_EMAIL_QC_CONTACTS' => 'Контакт',
    'LBL_EMAIL_QC_TASKS' => 'Task',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Opportunity',
    'LBL_EMAIL_QUICK_CREATE' => 'Швидке створення',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Перебудова папок',
    'LBL_EMAIL_RELATE_TO' => 'Відноситься до',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Перегляд відносин',
    'LBL_EMAIL_RECORD' => 'Дані email',
    'LBL_EMAIL_REMOVE' => 'Remove',
    'LBL_EMAIL_REPLY' => 'Відповісти',
    'LBL_EMAIL_REPLY_ALL' => 'Відповісти всім',
    'LBL_EMAIL_REPLY_TO' => 'Для авто-відповідей',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Отримання повідомлення',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Отримання даниз запису електронної пошти',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Будь ласка, виберіть лише один запис електронної пошти',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Повернутися до попереднього модуля?',
    'LBL_EMAIL_REVERT' => 'Повернути',
    'LBL_EMAIL_RELATE_EMAIL' => 'Відноситься до електронної пошти',

    'LBL_EMAIL_RULES_TITLE' => 'Керування правилами',

    'LBL_EMAIL_SAVE' => 'Save',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Зберегти та відповісти',
    'LBL_EMAIL_SAVE_DRAFT' => 'Зберегти чернетку',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Дата від',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Дата поки',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Відсутні результати, що відповідають введеним критеріям пошуку.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Результати пошуку',

    'LBL_EMAIL_SELECT' => 'Select',

    'LBL_EMAIL_SEND' => 'Send',
    'LBL_EMAIL_SENDING_EMAIL' => 'Відсилання електронної пошти',

    'LBL_EMAIL_SETTINGS' => 'Налаштування',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Налаштування електронної пошти',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Облікові записи електронної пошти',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Очистити форму',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Перевірити наявність нової пошти',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Від (адреса)',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Адреса електронної пошти для тестових сповіщень:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Від (ім&#039;я)',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Відповідь на адресу',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Синхронізуйте всі облікові записи електронної пошти',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Лист було надіслано на вказану адресу електронної пошти за допомогою встановлених параметрів вихідної пошти. Будь ласка перевірте, чи було повідомлення електронної пошти отримано для перевірки правильності налаштувань.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'Дивіться повний журнал SMTP',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Виконати повну синхронізацію? \n Синхронізація великих поштових скриньок може тривати кілька хвилин.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Натисніть клавішу Shift або клавішу Ctrl для вибору декількох папок.',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Основні налаштування',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Створення групових тек',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Редагувати групову теку',

    'LBL_EMAIL_SETTINGS_NAME' => 'Ім\'я облікового запису пошти',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Виберіть кількість листів на сторінку в папці Вхідні. Встановлення цього параметру може вимагати оновлення сторінки для того, щоб зміни вступили в силу.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Обліковий запис для приймання листів',
    'LBL_EMAIL_SETTINGS_SAVED' => 'Налаштування збережено.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Відправляти листи без форматування, як текст',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Кількість листів на сторінці',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Налаштування відображення',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Налаштування',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Доступні теки користувача',
    'LBL_EMAIL_ERROR_PREPEND' => 'Сталася помилка пошти:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'Сервер вихідної пошти, обраний для вашого облікового запису пошти, є недійсним. Перевірте параметри або виберіть інший сервер для вихідної пошти.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Сервер вихідної електронної пошти не налаштовано. Будь ласка, додайте сервер вихідної пошти або виберіть сервер вихідної пошти для вашого облікового запису в розділі Налаштування >> Обліковий запис електронної пошти.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Підпис в кінці листа',
    'LBL_EMAIL_SIGNATURES' => 'Підписи',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo! Mail',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Інше',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[Віддалені папки]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[папки SuiteCRM ]',
    'LBL_EMAIL_SUBJECT' => 'Тема',
    'LBL_EMAIL_SUCCESS' => 'Успішно',
    'LBL_EMAIL_SUITE_FOLDER' => 'папки SuiteCRM',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Шаблон повідомлення порожній',
    'LBL_EMAIL_TEMPLATES' => 'Шаблони',
    'LBL_EMAIL_TO' => 'Кому',
    'LBL_EMAIL_VIEW' => 'View',
    'LBL_EMAIL_VIEW_HEADERS' => 'Відображати заголовки',
    'LBL_EMAIL_VIEW_RAW' => 'Відобразити Raw email',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Ця функція не підтримується під час використання з POP3.',
    'LBL_DEFAULT_LINK_TEXT' => 'Текст посилання за замовчуванням.',
    'LBL_EMAIL_YES' => 'Так',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Відправити тестове повідомлення',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Тестове повідомлення надіслано',
    'LBL_EMAIL_MESSAGE_NO' => 'Повідомлення №',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Імпорт завершенно',
    'LBL_EMAIL_IMPORT_FAIL' => 'Імпортувати не вдалося, оскільки повідомлення вже імпортовано або видалено із сервера',

    'LBL_LINK_NONE' => 'None',
    'LBL_LINK_ALL' => 'Всі',
    'LBL_LINK_RECORDS' => 'Записи',
    'LBL_LINK_SELECT' => 'Select',
    'LBL_LINK_ACTIONS' => 'ДІЇ',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Підтвердити',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Закрити цей модуль #module#?',
    'LBL_INVALID_FILE_EXTENSION' => 'Неправильне розширення файлу',

    'ERR_AJAX_LOAD' => 'Сталася помилка:',
    'ERR_AJAX_LOAD_FAILURE' => 'Сталася помилка обробки вашого запиту, будь ласка, спробуйте ще раз.',
    'ERR_AJAX_LOAD_FOOTER' => 'Якщо ця помилка не зникне, будь ласка, зверніться до вашого адміністратора, аби він відключив Ajax для цього модуля',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'Не можна використовувати однаковий символ для десяткового роздільника і для тисяч.\\n\\n Будь ласка, змініть один з символів на інший.',
    'ERR_DELETE_RECORD' => 'Ви повинні вказати номер запису перед видаленням контакту.',
    'ERR_EXPORT_DISABLED' => 'Експорт заборонений.',
    'ERR_EXPORT_TYPE' => 'Помилка експорту ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'не дійсна адреса електронної пошти.',
    'ERR_INVALID_FILE_REFERENCE' => 'Хибне посилання на файл',
    'ERR_NO_HEADER_ID' => 'Ця функція недоступна в цій темі.',
    'ERR_NOT_ADMIN' => 'Несанкціонований доступ до адміністрування.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'У вас немає привілей для перегляду цієї сторінки.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'Ви не авторизовані для перегляду цієї сторінки. Переспрямування до домашньої сторінки...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Відсутнє обов\'язкове поле:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Неприпустиме обов\'язкове поле:',
    'ERR_INVALID_VALUE' => 'Неприпустиме значення:',
    'ERR_NO_SUCH_FILE' => 'Файл не існує в системі',
    'ERR_NO_SINGLE_QUOTE' => 'Не можна використовувати одинарні лапки для',
    'ERR_NOTHING_SELECTED' => 'Будь ласка, перш ніж продовжити, зробіть вибір.',
    'ERR_SELF_REPORTING' => 'Користувач не може підпорядковуватись сам собі.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Немає співпадінь для поля: ',
    'ERR_SQS_NO_MATCH' => 'Відповідність відсутня',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Будь ласка, вкажіть індекс \'key\' в атрибуті displayParams для визначення метаданих',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Помилка: Назву порталу вже призначено іншому контакту.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Значення в полі несумісне із необхідною точністю значення',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Сталася помилка при збереженні зовнішнього облікового запису.',
    'ERR_NO_DB' => 'Не вдалося під\'єднатися до бази даних. Будь ласка, перегляньте звіт suitecrm.log для подробиць.',
    'ERR_DB_FAIL' => 'Збій бази даних. Будь ласка, зверніться до suitecrm.log для деталей.',
    'ERR_DB_VERSION' => 'Файли SuiteCRM {0} можуть використовуватися лише з базою даних SuiteCRM {1}.',

    'LBL_ACCOUNT' => 'Account',
    'LBL_ACCOUNTS' => 'Контрагенти',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Activities',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Переглянути звіт',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'Переглянути звіт',
    'LBL_ADD_BUTTON' => 'Add',
    'LBL_ADD_DOCUMENT' => 'Додати документ',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Додати до цільового списку',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Додати контакти до цільового списку',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Закрити',
    'LBL_ADDITIONAL_DETAILS' => 'Додаткова інформація',
    'LBL_ADMIN' => 'Адміністрування',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Архів',
    'LBL_ASSIGNED_TO_USER' => 'Відповідальна особа',
    'LBL_ASSIGNED_TO' => 'Відповідальна особа:',
    'LBL_BACK' => 'Back',
    'LBL_BILLING_ADDRESS' => 'Адреса для доставки рахунків',
    'LBL_QUICK_CREATE' => 'Створити ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Open Source CRM',
    'LBL_BUGS' => 'Bugs',
    'LBL_BY' => 'Автор:',
    'LBL_CALLS' => 'Calls',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Надіслати маркетингові листи, що чекали у черзі',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Відправити',
    'LBL_CASE' => 'Case',
    'LBL_CASES' => 'Cases',
    'LBL_CHANGE_PASSWORD' => 'Змінити пароль',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Charts',
    'LBL_QUICK_CHARTS' => 'Швидкі діаграми',
    'LBL_QUICK_HISTORY' => 'Хронологія',
    'LBL_CHECKALL' => 'Відмітити всі',
    'LBL_CITY' => 'City',
    'LBL_CLEAR_BUTTON_LABEL' => 'Clear',
    'LBL_CLEAR_BUTTON_TITLE' => 'Clear',
    'LBL_CLEARALL' => 'Очистити все',
    'LBL_CLOSE_BUTTON_TITLE' => 'Close',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Закрити і створити новий',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Закрити і створити новий',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Відкриті об\'єкти',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Написати листа',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Compose Email',
    'LBL_SEARCH_DROPDOWN_YES' => 'Так',
    'LBL_SEARCH_DROPDOWN_NO' => 'No',
    'LBL_CONTACT_LIST' => 'Список контактів',
    'LBL_CONTACT' => 'Контакт',
    'LBL_CONTACTS' => 'Contacts',
    'LBL_CONTRACT' => 'Договір',
    'LBL_CONTRACTS' => 'Угоди',
    'LBL_COUNTRY' => 'Country:',
    'LBL_CREATE_BUTTON_LABEL' => 'Створити',
    'LBL_CREATED_BY_USER' => 'Created by User',
    'LBL_CREATED_BY' => 'Ким створено',
    'LBL_CREATED_USER' => 'Created by User',
    'LBL_CREATED' => 'Створено',
    'LBL_CURRENT_USER_FILTER' => 'Мої об\'єкти',
    'LBL_CURRENCY' => 'Currency:',
    'LBL_DOCUMENTS' => 'Documents',
    'LBL_DATE_ENTERED' => 'Date Created:',
    'LBL_DATE_MODIFIED' => 'Date Modified:',
    'LBL_EDIT_BUTTON' => 'Edit',
    'LBL_DUPLICATE_BUTTON' => 'Duplicate',
    'LBL_DELETE_BUTTON' => 'Delete',
    'LBL_DELETE' => 'Delete',
    'LBL_DELETED' => 'Deleted',
    'LBL_LIMIT' => 'Limit: ',
    'LBL_DIRECT_REPORTS' => 'Підлеглі:',
    'LBL_DONE_BUTTON_LABEL' => 'Done',
    'LBL_DONE_BUTTON_TITLE' => 'Done',
    'LBL_FAVORITES' => 'Обране',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'Виберіть файл візитівки vCard',
    'LBL_EMPTY_REQUIRED_VCARD' => 'vCard не має усіх обов\'язкових полів цього модуля. Будь ласка, зверніться до звіту suitecrm.log за подробицями.',
    'LBL_VCARD_ERROR_FILESIZE' => 'Завантажений файл перевищує обмеження розміру 30000 байтів, який було вказано в HTML формі.',
    'LBL_VCARD_ERROR_DEFAULT' => 'Помилка при завантаженні файлу vCard. Будь ласка, зверніться до звіту suitecrm.log за подробицями.',
    'LBL_IMPORT_VCARD' => 'Імпорт vCard:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Імпортування vCard',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Import vCard',
    'LBL_VIEW_BUTTON' => 'View',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Надіслати як PDF',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'Надіслати як PDF',
    'LBL_EMAILS' => 'Emails',
    'LBL_EMPLOYEES' => 'Employees',
    'LBL_ENTER_DATE' => 'Введіть дату',
    'LBL_EXPORT' => 'Експорт',
    'LBL_FAVORITES_FILTER' => 'Мої вподобання',
    'LBL_GO_BUTTON_LABEL' => 'Перехід',
    'LBL_HIDE' => 'Приховати',
    'LBL_HISTORY' => 'History',
    'LBL_NEW' => 'New',
    'LBL_ID' => 'ID',
    'LBL_IMPORT' => 'Імпорт',
    'LBL_IMPORT_STARTED' => 'Імпорт розпочато: ',
    'LBL_LAST_VIEWED' => 'Нещодавно переглянуті',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Leads',
    'LBL_LESS' => 'менше',
    'LBL_CAMPAIGN' => 'Campaign:',
    'LBL_CAMPAIGNS' => 'Campaigns',
    'LBL_CAMPAIGNLOG' => 'Журнал маркетингових кампаній',
    'LBL_CAMPAIGN_CONTACT' => 'Campaigns',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'None',
    'LBL_CAMPAIGN_CHARTS' => 'Campaign Charts',
    'LBL_EMAIL_MARKETING_CHARTS' => 'Email Marketing Charts',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Message Queue',
    'LBL_CAMPAIGN_SEND_STATUS' => 'Campaign Send Status',
    'LBL_CAMPAIGN_SEND_ERROR_THRESHOLD_EXCEEDED' => 'Error threshold per batch (%d) reached: %s',
    'LBL_CAMPAIGN_SEND_FAILURE_THRESHOLD_EXCEEDED' => 'Failure threshold per batch of %d exceeded',
    'LBL_EMAIL_MARKETING_SEND_STATUS' => 'Email Marketing Send Status',
    'LBL_CAMPAIGN_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Campaign Response By Recipient Activity',
    'LBL_EMAIL_MARKETING_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Email Marketing Response By Recipient Activity',
    'LBL_LOG_ENTRIES_TARGETED_TITLE' => 'Sent/Attempted',
    'LBL_LOG_ENTRIES_SEND_ERROR_TITLE' => 'Bounced Messages, Other',
    'LBL_LOG_ENTRIES_BOUNCED_TITLE' => 'Bounced Messages',
    'LBL_LOG_ENTRIES_INVALID_EMAIL_TITLE' => 'Bounced Messages, Invalid Email',
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'Click-thru Link',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'Viewed Message',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Opted Out',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Створені попередніми конт.',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Leads',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Opportunities',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Contacts Created',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'Тема',
    'LBL_FOUND_IN_RELEASE' => 'Знайдено у версії',
    'LBL_FIXED_IN_RELEASE' => 'Виправлено у версії',
    'LBL_IN_EVERYWHERE' => 'Всюди',
    'LBL_LIST_ACCOUNT_NAME' => 'Контрагент',
    'LBL_LIST_ASSIGNED_USER' => 'User',
    'LBL_LIST_CONTACT_NAME' => 'Контактна особа',
    'LBL_LIST_CONTACT_ROLE' => 'Роль контакту',
    'LBL_LIST_DATE_ENTERED' => 'Дата створення',
    'LBL_LIST_EMAIL' => 'Електронна пошта',
    'LBL_LIST_NAME' => 'Назва',
    'LBL_LIST_OF' => 'з',
    'LBL_LIST_PHONE' => 'Phone',
    'LBL_LIST_RELATED_TO' => 'Відноситься до',
    'LBL_LIST_USER_NAME' => 'Логін',
    'LBL_LISTVIEW_NO_SELECTED' => 'Будь ласка, оберіть принаймні 1 запис, щоб продовжити.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Будь ласка, оберіть принаймні 2 записи, щоб продовжити.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Обрані записи',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Обрані: ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'Петро',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Петров',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Dr.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'Особлива Почесна Мавпа',
    'LBL_COPY' => 'Copy',
    'LBL_CANCEL' => 'Cancel',
    'LBL_CONFIRM' => 'Підтвердити',
    'LBL_SNOOZE' => 'Відкласти',
    'LBL_SNOOZE_INLINE_CONFIRM' => 'Відкласти? ({{preferences.snooze_alert_timer|enum:snooze_alert_timer_simple}})',
    'LBL_DISMISS' => 'Відхилити',
    'LBL_DISMISS_INLINE_CONFIRM' => 'Чи бажаєте відхилити?',
    'LBL_DISMISS_ALL_INLINE_CONFIRM' => 'Чи бажаєте відхилити всі?',
    'LBL_DISMISS_ALL_DRAFTS_CONFIRM' => 'Dismiss all?',
    'NTC_DISMISS_CONFIRMATION' => 'Чи бажаєте відхилити це тривожне сповіщення?',
    'NTC_DISMISS_ALL_CONFIRMATION' => 'Чи бажаєте відхилити всі сповіщення?',
    'LBL_ALERT_DISMISS_SUCCESS' => 'Тривожне сповіщення відхилене',
    'LBL_ALERT_DISMISS_ERROR' => 'Не вдалося відхилити тривожне сповіщення',
    'LBL_ALERT_DISMISS_ALL_SUCCESS' => 'Тривожні сповіщення були відхилені',
    'LBL_DISMISS_ALL' => 'Відхилити всі',
    'LBL_DISMISS_SUCCESS' => 'Successfully Dismissed',
    'LBL_VERIFY' => 'Перевірка',
    'LBL_RESEND' => 'Надіслати повторно',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Помилка завантаження запису. Можливо, цей запис був видалений, або ви не маєте дозволу на його перегляд.',
    'LBL_PROFILE' => 'Профіль',
    'LBL_PROFILE_EDIT' => 'Редагувати профіль',
    'LBL_MAILMERGE' => 'Mail Merge',
    'LBL_MASS_UPDATE' => 'Групове оновлення',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Немає полів, доступних для операції масового оновлення',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Відкликати дозвіл на отримання маркетингової пошти на основну адресу',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Дати дозвіл на маркетингове листування на основну адресу',
    'LBL_MEETINGS' => 'Meetings',
    'LBL_MEETING_GO_BACK' => 'Повернутися до зустрічі',
    'LBL_MEMBERS' => 'Учасники',
    'LBL_MEMBER_OF' => 'Входить до',
    'LBL_MODIFIED_BY_USER' => 'Modified by User',
    'LBL_MODIFIED_USER' => 'Modified by User',
    'LBL_MODIFIED' => 'Автор змін',
    'LBL_MODIFIED_NAME' => 'Змінено користувачем (за іменем)',
    'LBL_MORE' => 'Більше',
    'LBL_MY_ACCOUNT' => 'Мої налаштування',
    'LBL_NAME' => 'Назва',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Створити',
    'LBL_NEW_BUTTON_TITLE' => 'Create',
    'LBL_EDIT' => 'Edit',
    'LBL_NEXT_BUTTON_LABEL' => 'Next',
    'LBL_NONE' => '--None--',
    'LBL_NOTES' => 'Notes',
    'LBL_OPPORTUNITIES' => 'Opportunities',
    'LBL_OPPORTUNITY_NAME' => 'Угода:',
    'LBL_OPPORTUNITY' => 'Opportunity',
    'LBL_OR' => 'АБО',
    'LBL_PANEL_OVERVIEW' => 'ОГЛЯД',
    'LBL_PANEL_ASSIGNMENT' => 'Інше',
    'LBL_PANEL_ADVANCED' => 'БІЛЬШЕ ІНФОРМАЦІЇ',
    'LBL_PARENT_TYPE' => 'Тип початкового запису',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Postal Code:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Основна адреса - місто:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Primary Address Country:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Основна адреса - індекс:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Основна адреса - область:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Primary Address Street 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Primary Address Street 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Основна адреса - вулиця:',
    'LBL_PRIMARY_ADDRESS' => 'Основна адреса:',

    'LBL_PROSPECTS' => 'Потенційні клієнти',
    'LBL_PRODUCTS' => 'Товари',
    'LBL_PROJECT_TASKS' => 'Project Tasks',
    'LBL_PROJECTS' => 'Projects',
    'LBL_QUOTES' => 'Комерційні пропозиції',

    'LBL_RELATED' => 'Відноситься до',
    'LBL_RELATED_RECORDS' => 'Пов\'язані записи',
    'LBL_REMOVE' => 'Remove',
    'LBL_REPORTS_TO' => 'Керівник',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Позначає обов\'язкове поле',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Done',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Повна форма',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Повна форма',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Зберегти і створити ще',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Зберегти і створити ще',
    'LBL_SAVE_OBJECT' => 'Зберегти {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Знайти',
    'LBL_SEARCH_BUTTON_TITLE' => 'Search',
    'LBL_FILTER' => 'Фільтр',
    'LBL_CLEAR_FILTER' => 'Очистити фільтр',
    'LBL_FILTER_MODULES' => 'Фільтр модулів',
    'LBL_SEARCH' => 'Search',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'більше',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Невірний формат файлу, приймаються лише файли зображень.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Select',
    'LBL_SELECT_BUTTON_TITLE' => 'Select',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Перегляд документів',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Перегляд документів',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Виберіть контакт',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Виберіть контакт',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'Вибрати із звітів',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Виберіть звіти',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Виберіть Користувача',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Виберіть Користувача',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Очистити виділене',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Очистити виділене',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Очистити виділене',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Очистити виділене',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Вибір файлу',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Select File',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Очистити файл',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Очистити файл',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Виберіть Користувача',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Виберіть Користувача',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Очистити користувача',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Очистити користувача',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Вибір клієнта',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Вибір Контрагента',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Очистити рахунок',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Очистити рахунок',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Обрати маркетингову кампанію',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Обрати маркетингову кампанію',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Очистити маркетингову кампанію',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Очистити маркетингову кампанію',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Виберіть контакт',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Виберіть контакт',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Очистити контакт',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Очистити контакт',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Виберіть команду',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Виберіть команду',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Очистити команду',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Очистити команду',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Ресурси, що використовуються для створення цієї сторінки (запити, файли)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'секунд.',
    'LBL_SERVER_RESPONSE_TIME' => 'Час відповіді сервера:',
    'LBL_SERVER_MEMORY_BYTES' => 'байт',
    'LBL_SERVER_MEMORY_USAGE' => 'Використання пам\'яті сервера: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Використання: - модуль: {0} - дія: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Використання (пікове) пам\'яті сервера: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Адреса доставки',
    'LBL_SHOW' => 'Показати ',
    'LBL_STATE' => 'State:',
    'LBL_STATUS_UPDATED' => 'Ваш вибір стосовно цієї події було оновлено!',
    'LBL_STATUS' => 'Status:',
    'LBL_STREET' => 'Вулиця',
    'LBL_SUBJECT' => 'Subject',

    'LBL_INBOUNDEMAIL_ID' => 'Ідентифікатор вхідного листа',

    'LBL_ALL_SCHEDULERS' => 'All Schedulers',
    'LBL_LEGACY_SCHEDULERS' => 'Legacy Schedulers',
    'LBL_SCHEDULERS' => 'Schedulers',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Running Legacy Schedulers',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Legacy Schedulers run successfully!',
    'LBL_RUN_SCHEDULERS' => 'Running Schedulers',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Not all Schedulers were successful. See Logs.',
    'LBL_PASSED' => 'Passed',
    'LBL_FAILED' => 'Failed',

    'LBL_SCENARIO_SALES' => 'Sales',
    'LBL_SCENARIO_MARKETING' => 'Marketing',
    'LBL_SCENARIO_FINANCE' => 'Finance',
    'LBL_SCENARIO_SERVICE' => 'Послуги',
    'LBL_SCENARIO_PROJECT' => 'Управління проєктами',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Цей сценарій сприяє управлінню позиціями продажу',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Цей сценарій сприяє управлінню маркетинговими елементами',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Цей сценарій сприяє управлінню елементами, пов\'язаними з фінансами',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Цей сценарій сприяє управлінню елементами, пов\'язаними з сервісом',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Цей сценарій сприяє управлінню елементами, пов\'язаними з проєктом',

    'LBL_SYNC' => 'Sync',
    'LBL_TABGROUP_ALL' => 'All',
    'LBL_TABGROUP_ACTIVITIES' => 'Activities',
    'LBL_TABGROUP_COLLABORATION' => 'Співпраця',
    'LBL_TABGROUP_MARKETING' => 'Marketing',
    'LBL_TABGROUP_OTHER' => 'Інше',
    'LBL_TABGROUP_SALES' => 'Sales',
    'LBL_TABGROUP_SUPPORT' => 'Підтримка',
    'LBL_TASKS' => 'Tasks',
    'LBL_THOUSANDS_SYMBOL' => 'тис.',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Відправити листа в архів',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Відправити листа в архів',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Відновити видалене',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Відновити видалене',
    'LBL_UNDELETE_BUTTON' => 'Відновити видалене',
    'LBL_UNDELETE' => 'Відновити видалене',
    'LBL_UNSYNC' => 'Розсинхронізоване',
    'LBL_UPDATE' => 'Оновити',
    'LBL_USER_LIST' => 'Список користувачів',
    'LBL_USERS' => 'Users',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Перевірка чи є запис електронної пошти...',
    'LBL_VERIFY_PORTAL_NAME' => 'Перевірка чи існує ім\'я порталу...',
    'LBL_VIEW_IMAGE' => 'перегляд',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Не вдалося створити користувача порталу',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Створений користувач порталу',

    'LNK_ABOUT' => 'Про нас',
    'LNK_ADVANCED_FILTER' => 'Розширений фільтр',
    'LNK_BASIC_FILTER' => 'Експрес фільтр',
    'LBL_ADVANCED_SEARCH' => 'Розширений фільтр',
    'LBL_QUICK_FILTER' => 'Експрес фільтр',
    'LBL_BASIC_FILTER' => 'Спрощений фільтр',
    'LBL_QUICK' => 'Швидко',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Показати всі',
    'LNK_CLOSE' => 'Close',
    'LBL_MODIFY_CURRENT_FILTER' => 'Змінити поточний фільтр',
    'LNK_SAVED_VIEWS' => 'Налаштування зовнішнього вигляду',
    'LNK_DELETE' => 'Delete',
    'LNK_EDIT' => 'Edit',
    'LNK_GET_LATEST' => 'Отримати найсвіжіше',
    'LNK_GET_LATEST_TOOLTIP' => 'Замінити останню версію',
    'LNK_HELP' => 'Help',
    'LNK_CREATE' => 'Create',
    'LNK_LIST_END' => 'Кінець',
    'LNK_LIST_NEXT' => 'Next',
    'LNK_LIST_PREVIOUS' => 'Попереднє',
    'LNK_LIST_RETURN' => 'Повернутися до списку',
    'LNK_LIST_START' => 'Вперед',
    'LNK_LOAD_SIGNED' => 'Підпис',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Замінити підписаним документом',
    'LNK_PRINT' => 'Print',
    'LNK_BACKTOTOP' => 'Вгору',
    'LNK_REMOVE' => 'Remove',
    'LNK_RESUME' => 'Продовжити',
    'LNK_VIEW_CHANGE_LOG' => 'Відображати список змін',
    'LBL_CHANGE_LOG' => 'Журнал змін',

    'NTC_CLICK_BACK' => 'Натисніть кнопку браузера "Назад" та ииправте помилку.',
    'NTC_DATE_FORMAT' => '(рррр-мм-дд)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Чи бажаєте видалити обрані записи?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Чи бажаєте відкласти сповіщення?',
    'NTC_TEMPLATE_IS_USED' => 'Шаблон використовується принаймні в одному запису маркетингової розсилки. Чи все ж бажаєте видалити його?',
    'NTC_TEMPLATES_IS_USED' => 'Наступні шаблони використовуються в записах маркетингової розсилки. Чи все ж бажаєте їх видалити?' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'Are you sure you want to delete this record?',
    'NTC_ABORT_CONFIRMATION' => 'Are you sure you want to abort?',
    'LBL_EMAIL_MARKETING_NOT_SENT' => 'Email Marketing status is not Sent, cannot reschedule',
    'NTC_RESUME_CONFIRMATION' => 'Resuming will re-queue failed recipients and continue sending.',
    'LBL_EMAIL_MARKETING_NOT_PAUSED' => 'Email Marketing status is not Paused, cannot resume',
    'LBL_CAMPAIGN_PAUSED_THRESHOLD' => 'This campaign has been paused —',
    'LBL_CAMPAIGN_PAUSED_DYNAMIC_LABEL' => '{{ fields.email-marketing-pause-reason.value }}',
    'NTC_SCHEDULE_CONFIRMATION' => "When Scheduled, The Sending Process will begin once the Scheduled Run Date has been reached.",
    'NTC_DELETE_TEST_ENTRIES' => 'Scheduling will Delete Test Entries.',
    'NTC_DELETE_TEST_ENTRIES_CONFIRMATION' => 'Are you sure you want to delete test entries?',
    'NTC_PROCEED' => 'Would you like to proceed?',
    'NTC_UNSCHEDULE_CONFIRMATION' => 'Unscheduling will set the Status to "Draft".',
    'NTC_UNSCHEDULE_CONFIRMATION_OTHER' => 'The Sending Process will no longer begin, unless Re-Scheduled.',
    'NTC_DELETE_CONFIRMATION_NUM' => 'Ви впевнені, що бажаєте видалити ',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Ви дійсно бажаєте оновити ',
    'NTC_DELETE_SELECTED_RECORDS' => ' вибрані записи?',
    'NTC_LOGIN_MESSAGE' => 'Будь ласка, введіть ім\'я користувача та пароль.',
    'NTC_NO_ITEMS_DISPLAY' => 'none',
    'NTC_REMOVE_CONFIRMATION' => 'Ви дійсно бажаєте видалити це відношення? Лише зв’язок буде видалено, але записи, на які посилався зв\'язок видалено не буде.',
    'NTC_REQUIRED' => 'Позначає обов\'язкове поле',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Ласкаво просимо',
    'NTC_YEAR_FORMAT' => '(РРРР)',
    'WARN_UNSAVED_CHANGES' => 'Ви збираєтесь покинути сторінку редагування запису без збереження. Чи бажаєте покинути зроблені зміни?',
    'ERROR_NO_RECORD' => 'Помилка отримання запису. Можливо, запис був видалений, або ви можете не мати дозволу на перегляд.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Попередження:</b> Ваша версія браузеру не підтримується, або застаріла.<p></p>Рекомендуємо такі версії (щонайменше):<p></p><ul><li>Internet Explorer 10<li>Firefox 32.0<li>Safari 5.1<li>Chrome 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Увага:</b> Ваш браузер працює в режимі сумісності з IE, який не підтримується.',
    'ERROR_TYPE_NOT_VALID' => 'Помилка. Цей тип недійсний.',
    'ERROR_NO_BEAN' => 'Не вдалося отримати Bean.',
    'LBL_DUP_MERGE' => 'Знайти дублікати',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Управління підписками',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Керувати підписками для ',
    // Ajax status strings
    'LBL_LOADING' => 'Завантаження...',
    'LBL_SEARCHING' => 'Йде пошук...',
    'LBL_SAVING_LAYOUT' => 'Збереження макету...',
    'LBL_SAVED_LAYOUT' => 'Макет збережений.',
    'LBL_SAVED' => 'Збережено',
    'LBL_SAVING' => 'Збереження',
    'LBL_DISPLAY_COLUMNS' => 'Відобразити стовпці',
    'LBL_HIDE_COLUMNS' => 'Приховати стовпці',
    'LBL_COLUMNS' => 'Columns',
    'LBL_SEARCH_CRITERIA' => 'Критерії пошуку',
    'LBL_SAVED_VIEWS' => 'Збережені покази',
    'LBL_PROCESSING_REQUEST' => 'Обробка...',
    'LBL_REQUEST_PROCESSED' => 'Done',
    'LBL_AJAX_FAILURE' => 'Помилка Ajax',
    'LBL_MERGE_DUPLICATES' => 'Об&#039;єднати',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Мої фільтри',
    'LBL_SEARCH_POPULATE_ONLY' => 'Виконайте пошук за допомогою форми пошуку вище',
    'LBL_DETAILVIEW' => 'Перегляд',
    'LBL_LISTVIEW' => 'Список',
    'LBL_EDITVIEW' => 'Редагувати показ',
    'LBL_BILLING_STREET' => 'Вулиця:',
    'LBL_SHIPPING_STREET' => 'Вулиця:',
    'LBL_SEARCHFORM' => 'Форма пошуку',
    'LBL_SAVED_SEARCH_ERROR' => 'Будь ласка, вкажіть як назвати цей показ.',
    'LBL_DISPLAY_LOG' => 'Відобразити журнал',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'System',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Час сесії без активності',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Ваша сесія закінчиться через 2 хвилини. Будь ласка, збережіть вашу роботу.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Час вашої сесії закінчився.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Meeting',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Call',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Час: ',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Розташування: ',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Опис: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Статус: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Відноситься до: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Подія',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Подія не настроєно.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Розташування не настроєно.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Дата початку не визначено.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Результатів не знайдено.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Результатів не знайдено... Можливо змінити критерії пошуку і повторити спробу?',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Результатів не знайдено для <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Створити <item1>, як новий <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'або змініть умови пошуку',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'Наразі немає збережених записів. <item2> або <item3>.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Додати в Мої уподобання',
    'LBL_CREATE_CONTACT' => 'Новий контакт',
    'LBL_CREATE_CASE' => 'Create Case',
    'LBL_CREATE_NOTE' => 'Нова примітка або вкладення',
    'LBL_CREATE_OPPORTUNITY' => 'Нова угода',
    'LBL_SCHEDULE_CALL' => 'Призначити дзвінок',
    'LBL_SCHEDULE_MEETING' => 'Призначити зустріч',
    'LBL_CREATE_TASK' => 'Створити завдання',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Створення форми',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Зберегти веб-форму',
    'LBL_AVAILABLE_FIELDS' => 'Доступні поля',
    'LBL_FIRST_FORM_COLUMN' => 'Перший стовпчик форми',
    'LBL_SECOND_FORM_COLUMN' => 'Другий стовпчик форми',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Відсутнє обов\'язкове поле: Відповідальна особа',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Відсутнє обов\'язкове поле: Пов\'язана маркетингова кампанія',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Веб-форма для створення ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'При відправленні цієї форми буде створено ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Додати всі поля',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Скинути всі поля',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Видалити всі поля',
    'LBL_NEXT_BTN' => 'Next',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Лише наступні види зображень можуть бути вкладені в листа: JPG, PNG.',
    'LBL_TRAINING' => 'Форум спільноти',
    'ERR_MSSQL_DB_CONTEXT' => 'Контекст бази даних змінено на',
    'ERR_MSSQL_WARNING' => 'Попередження:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Помилка: відсутній файл [[file]]. Неможливо створити, оскільки не було знайдено відповідного HTML-файлу.',
    'ERR_CANNOT_FIND_MODULE' => 'Помилка: модуль [module] не існує.',
    'LBL_ALT_ADDRESS' => 'Додаткова адреса:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Помилка: в масиві displayParams подано нерівну кількість аргументів для \'key\' та \'copy\'.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'General',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Фільтри',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Тільки мої записи',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Title',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Відображати рядки',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'Ви досягли максимальної кількості індикаторів SuiteCRM, кількість обмежена адміністратором. Будь-ласка, видаліть один з індикаторів SuiteCRM для створення нового.',
    'LBL_ADDING_DASHLET' => 'Додавання індикатора SuiteCRM...',
    'LBL_ADDED_DASHLET' => 'Додано індикатор SuiteCRM',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Чи бажаєте видалити цей індикатор SuiteCRM?',
    'LBL_REMOVING_DASHLET' => 'Видалення індикатора SuiteCRM...',
    'LBL_REMOVED_DASHLET' => 'SuiteCRM Dashlet removed',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Завантаження сторінки, будь ласка, зачекайте...',

    'LBL_RELOAD_PAGE' => 'Будь ласка, <a href="javascript: window.location.reload()">перезавантажте вікно</a> щоб почати використання цього індикатора SuiteCRM.',
    'LBL_ADD_DASHLETS' => 'Додати індикатор',
    'LBL_CLOSE_DASHLETS' => 'Close',
    'LBL_OPTIONS' => 'Options',
    'LBL_1_COLUMN' => '1 стовпчик',
    'LBL_2_COLUMN' => '2 стовпчик',
    'LBL_3_COLUMN' => '3 стовпчик',
    'LBL_PAGE_NAME' => 'Назва сторінки',

    'LBL_SEARCH_RESULTS' => 'Search Results',
    'LBL_SEARCH_MODULES' => 'Модулі',
    'LBL_SEARCH_TOOLS' => 'Різне',
    'LBL_SEARCH_HELP_TITLE' => 'Підказки для пошуку',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Немає зображення',

    'LBL_MODULE' => 'Модуль',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Копіювати адресу зліва:',
    'LBL_SAVE_AND_CONTINUE' => 'Зберегти та продовжити',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Елементи з багатьма варіантами вибору</strong></p><ul><li>Натисніть на значення, для вибору.</li><li>Ctrl-клік&nbsp;аби&nbsp;обрати декілька значень. Користувачі Mac можуть використовувати ⌘-клік.</li><li>Для вибору всіх значень поміж двома атрибутами,&nbsp; натисніть перше значення&nbsp;і тоді shift-клік на останнє.</li></ul><p><strong>Розширений пошук і Макети</strong><br><br>Використовуючи <b>Збережений пошук і макети</b>, можна зберігати набір параметрів пошуку, і макет показу списку, для того, щоб у майбутньому швидко до нього знову перейти. Можна зберегти стільки пошуків і макетів, скільки вам потрібно без обмежень. Все збережені пошуки можна знайти за іменем у списку Збережених Пошуків, де останній вжитий пошук буде на початку списку.<br><br>Для налаштування макету списку, використовуйте галочки Приховати стовпці та Показати стовпці. Наприклад, можно сховати або показати в результатах пошуку ім\'я записів, призначених користувачів, команди. Щоб додати стовпець до списку, оберіть поле у списку Прихованих стовпців, та натисніть стрілку вліво, яка перенесе поле у інший список. Так само, стрілка вправо перенесе видимий стовпець у приховані.<br><br>Якшо ви зберігаете налаштування макету, їх можна буде завантажити в будь-який час пізніше при перегляді результатів пошуку.<br><br>Для оновлення збережених налаштувань і макету:<ol><li>Введіть ім\'я для результатів пошуку у полі <b>Зберегти цей пошук як</b> і натисніть <b>Зберегти</b>. Ім\'я теперь з\'явиться у збережених пошуках, поруч із кнопкою <b>Очистити</b>.</li><li>Для перегляду збереженого пошуку, оберіть його із списку збережених. Результати будуть показані у списку результатів.</li><li>Для оновлення збереженого пошуку, виберіть його зі списку збережених, змініть умови пошуку і параметри макету у додаткових налаштуваннях, натисніть <b>Оновити</b> поруч із <b>Змінити поточний пошук</b>.</li><li>Для видалення збереженого пошуку, оберіть його у списку збережених, натисніть <b>Видалити</b> поруч з <b>Змінити поточний пошук</b>, а тоді натисніть <b>OK</b> для підтвердження.</li></ol><p><strong>Підказки</strong><br><br>Використовуйте % як символ, що співпадає з будь-яким текстом для розширення вашого пошуку. Наприклад, замість пошуку "Яблук" можна змінити зразок пошуку на "Яблу%", що співпаде з яблуком, яблуками, яблучним і так далі.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Помилка: Ліміт запитів $limit досягнутий для модуля $module.',
    'ERROR_NOTIFY_OVERRIDE' => 'Помилка: потрібно перевизначати ResourceObserver->notify().',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Помилка: неможливо створити спостережник через те, що файл метаданих порожній або відсутній.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Помилка: для запитаного імені не налаштовано спостережник',
    'ERR_UNDEFINED_METRIC' => 'Помилка: неможливо встановити значення для невизначеної метрики',
    'ERR_STORE_FILE_MISSING' => 'Помилка: Не вдалося знайти модуль підтримки цього типу сховища даних',

    'LBL_MONITOR_ID' => 'Код спостережника',
    'LBL_USER_ID' => 'Код користувача',
    'LBL_MODULE_NAME' => 'Назва модуля',
    'LBL_ITEM_ID' => 'Код товару',
    'LBL_ITEM_SUMMARY' => 'Стислий опис товару',
    'LBL_ACTION' => 'Дія',
    'LBL_SESSION_ID' => 'Код сесії',
    'LBL_BREADCRUMBSTACK_CREATED' => 'Створено BreadCrumbStack для користувача id {0}',
    'LBL_VISIBLE' => 'Запис видимий',
    'LBL_DATE_LAST_ACTION' => 'Дата останньої дії',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'не раніше ніж',
    'MSG_IS_MORE_THAN' => 'не більше ніж',
    'MSG_SHOULD_BE' => 'має бути',
    'MSG_OR_GREATER' => 'або більше ніж',

    'LBL_LIST' => 'Список',
    'LBL_CREATE_BUG' => 'Нова помилка',

    'LBL_OBJECT_IMAGE' => 'зображення об\'єкта',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Виберіть дату',

    'LBL_VALIDATE_RANGE' => 'не знаходиться в дозволених межах',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Будь ласка, виберіть дати початку і кінця',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Будь ласка, виберіть початок та кінець діапазону',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'All',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Помилка: Кількість масивів параметру bean не відповідає кількості масивів результатів.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Помилка: Відсутнє поле відображення для модуля.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Помилка: Неможливо отримати дані для {0} Connector. Служба в даний час недоступна, або налаштування конфігурації можуть бути некоректні. Повідомлення про помилку: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'Для оптимального використання IIS / FastCGI SAPI, встановіть параметр fastcgi.logging файл php.ini рівним 0.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Назва',
    'LBL_COLLECTION_PRIMARY' => 'Основний',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Порожнє обов\'язкове поле',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Відповідальна особа',
    'LBL_DESCRIPTION' => 'Опис',

    'LBL_YESTERDAY' => 'вчора',
    'LBL_TODAY' => 'сьогодні',
    'LBL_TOMORROW' => 'завтра',
    'LBL_NEXT_WEEK' => 'наступний тиждень',
    'LBL_NEXT_MONDAY' => 'наступний понеділок',
    'LBL_NEXT_FRIDAY' => 'наступна п\'ятниця',
    'LBL_TWO_WEEKS' => 'два тижні',
    'LBL_NEXT_MONTH' => 'наступний місяць',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'перший день наступного місяця',
    'LBL_THREE_MONTHS' => 'три місяці',
    'LBL_SIXMONTHS' => 'шість місяців',
    'LBL_NEXT_YEAR' => 'наступного року',

    //Datetimecombo fields
    'LBL_HOURS' => 'Hours',
    'LBL_MINUTES' => 'Minutes',
    'LBL_MERIDIEM' => 'Після опівдня',
    'LBL_DATE' => 'Дата',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Автооновлення',

    'LBL_DURATION_DAY' => 'день',
    'LBL_DURATION_HOUR' => 'година',
    'LBL_DURATION_MINUTE' => 'хв.',
    'LBL_DURATION_DAYS' => 'днів',
    'LBL_DURATION_HOURS' => 'Тривалість (у годинах)',
    'LBL_DURATION_MINUTES' => 'Тривалість (у хвилинах)',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Оберіть місяць',
    'LBL_ENTER_YEAR' => 'Введіть рік',
    'LBL_ENTER_VALID_YEAR' => 'Будь ласка, введіть рік',

    //File write error label
    'ERR_FILE_WRITE' => 'Помилка: Не можу записати файл {0}. Будь ласка, перевірте права доступу системи та вебсервера.',
    'ERR_FILE_NOT_FOUND' => 'Помилка: Не вдалося прочитати файл {0}. Будь ласка, перевірте права доступу системи та вебсервера.',

    'LBL_AND' => 'Та',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Файл на зовнішньому джерелі',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Безпека',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
"Це зразок файлу імпорту, який надає приклад очікуваного вмісту файлу, готового до імпорту."
"Цей файл є файлом .csv із роздільниками-комами, у якому в якості роздільника поля використовуються подвійні лапки."

"Рядок заголовка є верхнім рядком у файлі та містить мітки полів, як ви бачите їх у програмі."
"Ці мітки використовуються для зіставлення даних у файлі з полями в програмі."

"Примітки: імена бази даних також можна використовувати в рядку заголовка. Це корисно, коли ви використовуєте phpMyAdmin або інший інструмент бази даних, щоб надати експортований список даних для імпорту."
"Порядок стовпців не є критичним, оскільки процес імпорту зіставляє дані з відповідними полями на основі рядка заголовка."


"Щоб використовувати цей файл як шаблон, виконайте наступне:"
"1. Видаліть зразки рядків даних"
"2. Видаліть текст довідки, який ви зараз читаєте"
"3. Введіть власні дані у відповідні рядки та стовпці"
"4. Збережіть файл у відомому місці розташуванні у вашої системи"
"5. Натисніть опцію \'Імпорт\' у меню \'Дії\' програми та виберіть файл для завантаження"
   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Немає нових сповіщень',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Помилка при спробі позначити сповіщення, як прочитані',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Помилка при спробі отримати значення',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'Впорядковано за спаданням',
    'LBL_ALT_SORT_ASC' => 'Впорядковано за зростанням',
    'LBL_ALT_SORT' => 'Sort',
    'LBL_ALT_SHOW_OPTIONS' => 'Показати опції',
    'LBL_ALT_HIDE_OPTIONS' => 'Сховати опції',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Перемістити вибраний запис до списку ліворуч',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Перемістити обраний запис до списку праворуч',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Перемістити обраний запис вище, згідно з порядком показу',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Перемістити обраний запис нижче, згідно з порядком показу',
    'LBL_ALT_INFO' => 'Інформація',
    'MSG_DUPLICATE' => 'Запис {0}, який ви збираєтесь створити, може бути дублікатом запису, який вже існує. Записи ({1}), що містять подібні імена, перераховані нижче.<br>Натисніть Створити {1}, щоб все одно додати новий запис {0}, або виберіть один з наявних записів нижче.',
    'MSG_SHOW_DUPLICATES' => 'Запис {0}, який ви збираєтесь створити, може бути дублікатом запису, який вже існує. Записи ({1}), що містять подібні імена, перераховані нижче. Натисніть Зберегти {1}, щоб все одно виконати цю дію створення {0}, або натисніть Скасувати, аби не створювати дублікат.',
    'LBL_EMAIL_TITLE' => 'електронна пошта',
    'LBL_EMAIL_OPT_TITLE' => 'електронна пошта, на яку ви не дали згоди отримувати розсилання',
    'LBL_EMAIL_INV_TITLE' => 'Хибна адреса email',
    'LBL_EMAIL_PRIM_TITLE' => 'Обрати цю адресу електронної пошти головною',
    'LBL_SELECT_ALL_TITLE' => 'Обрати все',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Обрати цей рядок',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'Помилка: Трапилася невдача під час завантаження. Код помилки: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'Помилка: Трапилася невдача під час завантаження. Код помилки: {0} - {1}. Максимальний розмір завантажень, згідно з налаштуваннями сервера {2} ',
    'UPLOAD_ERROR_HOME_TEXT' => 'Помилка: Трапилася невдача при завантаженні файлу. Будь ласка, зверніться до адміністратора по допомогу.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Розмір завантаження ({0} байтів) перевищено дозволений максимум: {1} байтів',
    'UPLOAD_REQUEST_ERROR' => 'Сталася помилка. Будь ласка, оновіть сторінку та спробуйте ще раз.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'Edit',
    'LBL_EDIT_BUTTON_TITLE' => 'Edit',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Duplicate',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Duplicate',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'd',
    'LBL_DELETE_BUTTON_LABEL' => 'Delete',
    'LBL_DELETE_BUTTON_TITLE' => 'Delete',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Масова обробка даних',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Дія',
    'LBL_TOO_FEW_SELECTED' => 'Недостатня кількість обраних записів, будь ласка, оберіть щонайменше {min} записів.',
    'LBL_TOO_MANY_SELECTED' => 'Забагато обраних записів, будь ласка, оберіть не більше ніж {max} записів.',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'Дану дію не можна виконати над усіма записами. Будь ласка, оберіть окремі записи.',
    'LBL_MISSING_HANDLER_DATA' => 'Несподівана помилка. Програма масової обробки даних не повернула результат',
    'LBL_MISSING_HANDLER' => 'Несподівана помилка. Для масової обробки не зареєстрована програма, яка буде виконувати цю дію',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'Несподівана помилка. Пропущено маршрут даних для масової обробки',
    'LBL_ACTION_ERROR' => 'Несподівана помилка під час виклику дії',
    'LBL_BULK_ACTION_ERROR' => 'Несподівана помилка під час виклику масової обробки',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'Записи було видалено',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'Чи бажаєте видалити вибрані записи?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'Всі записи було оновлено',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'Частковий успіх. Деякі записи не були оновлені. Будь ласка, перевірте журнал звіту',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'Немає полів для оновлення',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'Немає записів для оновлення',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_ACLS' => 'Недостатньо привілей, дія "Збереження" не дозволяється',
    'LBL_UNEXPECTED_ERROR' => 'Несподівана помилка. Не вдалося виконати дію.',
    'LBL_RECORD_DELETE_SUCCESS' => 'Запис успішно видалено',
    'LBL_RECORD_DELETE_ALL_SUCCESS' => 'Записи було видалено',
    'LBL_RECORD_SNOOZE_SUCCESS' => 'Сповіщення було відкладене',
    'LBL_ERROR_SAVING' => 'Сталася помилка під час збереження запису',
    'LBL_SAVE_BUTTON_KEY' => 'a',
    'LBL_SAVE_BUTTON_LABEL' => 'Save',
    'LBL_NEW_EM_SURVEY' => 'New Survey Email',
    'LBL_NEW_EM_TRANSACTIONAL' => 'New Transactional Email',
    'LBL_NEW_EM_MARKETING' => 'New Marketing Email',
    'LBL_NEW_SURVEY' => 'New Survey',
    'LBL_WEB_TO_LEAD' => 'New Web to Person Form',
    'LBL_TYPE' => 'Type',
    'LBL_DATE_START' => 'Дата початку',
    'LBL_SEND_DATE' => 'Send Date',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Розклад',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Unable to unschedule as not scheduled',
    'LBL_SAVE_BUTTON_TITLE' => 'Save',
    'LBL_SAVE_CONTINUE_LABEL' => 'Save And Continue',
    'LBL_CANCEL_BUTTON_KEY' => 'l',
    'LBL_CANCEL_BUTTON_LABEL' => 'Cancel',
    'LBL_CANCEL_BUTTON_TITLE' => 'Cancel',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Щорічний дохід по Контрагентах',
    'PIPELINE_BY_SALES_STAGE' => 'Pipeline By Sales Stage',
    'LEADS_BY_SOURCE' => 'Ліди за джерелом',
    'LEADS_BY_STATUS' => 'Ліди за статусом',
    'ACCOUNT_TYPES_PER_MONTH' => 'Нові Контрагенти по місяцях',

    'ERR_CONNECTOR_NOT_ARRAY' => 'масив конекторів у {0} визначено неправильно або пустий і не може бути використаний.',
    'ERR_SUHOSIN' => 'Потік завантаження заблокований Suhosin, будь ласка, додайте &quot;upload&quot; до білого списку suhosin.executor.include.whitelist (дивіться звіт suitecrm.log)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Недобра відповідь від сервера',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Пропозиція',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Ціна продажу',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Вручну',
        '5' => 'Every 5 minutes',
        '15' => 'Кожні 15 хвилин',
        '30' => 'Кожні 30 хвилин',
        '60' => 'Щогодини',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Нагадування пусте або неправильне.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Нагадування не встановлено для спливаючого вікна або електронної пошти.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Немає запрошених гостей, хто б отримував нагадування.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Нагадування не містить запрошених гостей, бажаєте видалити нагадування?',
    'LBL_DELETE_REMINDER' => 'Видалити нагадування',
    'LBL_OK' => 'OК',
    'LBL_PROCEED' => 'Далі',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Виберіть стовпці',
    'LBL_COLUMN_CHOOSER' => 'Вибір стовпчика',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Зберегти зміни',
    'LBL_DISPLAYED' => 'Показується',
    'LBL_HIDDEN' => 'Приховані',
    'ERR_EMPTY_COLUMNS_LIST' => 'Принаймні, необхідний один елемент',

    'LBL_FILTER_HEADER_TITLE' => 'Фільтр',

    'LBL_CATEGORY' => 'Category',
    'LBL_LIST_CATEGORY' => 'Category',
    'ERR_FACTOR_TPL_INVALID' => 'Недійсне повідомлення двофакторної автентифікації, будь ласка, зверніться до адміністратора.',
    'LBL_SUBTHEMES' => 'Стиль',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Схід сонця',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'День',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Сутінки',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Ніч',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Полудень',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Відкинути чернетку',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Ця операція видалить цей лист, продовжити?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Вийти з діалогу написання листа',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'Якщо вийти з діалогу, то вся введена вами інформація буде втрачена, чи бажаєте вийти?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Застосування шаблону',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Тема і вміст листа будуть замінені даними з шаблону. Ви хочете продовжити?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Підтверджено дозвіл на маркетингове листування',
    'LBL_OPT_IN_TITLE' => 'Дозвіл на маркетингове листування',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Дата підтвердження дозволу',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Дата відправлення запиту на отримання дозволу',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Дата відмови від дачі дозволу',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Код підтвердження дозволу на маркетингове листування',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Не налаштовано шаблон листів для отримання дозволу на маркетингове листування. Будь ласка, виберіть шаблон листа.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Отримання дозволу на маркетингове листування потребує, аби електронна адреса була пов\'язана з Контрагентом, Контактною Особою, Попереднім Контактом або Маркетинговою ціллю',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Група, яка не спадкується',
    'LBL_PRIMARY_GROUP' => "Основной группой",

    // footer
    'LBL_SUITE_TOP' => 'Вгору',
    'LBL_SUITE_SUPERCHARGED' => 'Силу цьому сайту дає SuiteCRM',
    'LBL_SUITE_POWERED_BY' => 'Розроблено SugarCRM',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'Ця програма є безплатним програмним забезпеченням; ви можете перерозподілити його і/або змінити його на умовах GNU Affero General Public License версії 3, як опубліковану Фондом Free Software включаючи додаткові дозволи, надані в вихідному коді.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Скидання пароля',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Надіслати підтвердження дозволу на маркетингове листування електронною поштою',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Підтвердіть відправлення дозволу на маркетингові листування тільки для Контрагентів, Контактних осіб, Попередніх Контактів або Потенційних клієнтів',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Підтвердження відправлення дозволів на маркетингові листування вимкнено, увімкніть опцію "Підтверджувати маркетингове листування" в налаштуваннях електронної пошти або зверніться до адміністратора.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Підтвердження відправлення дозволів на маркетингове листування неможливе, оскільки контакт не має електронної адреси',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Підтвердження відправлення дозволів на маркетингове листування не вдалося',
    'LBL_CONFIRM_EMAIL_SENT' => 'Підтвердження відправлення дозволів на маркетингове листування було надіслане успішно',

    'LBL_SEND_TEST_EMAIL' => 'Відправити тестове повідомлення',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Please select the Email Addresses / User(s) and/or Target List(s) to send to.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'Email sent successfully',
    'LBL_PROSPECT_LIST_NAME' => 'Target Lists',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'ПОКАЗАНЕ',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'ПРИХОВАНЕ',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Close',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'Save Changes',
    'LBL_COLUMN_SELECTOR_MODAL_TITLE' => 'Виберіть стовпці',

    // Two-Factor Authentication
    'LBL_ENTER_AUTH_APP_2FA_CODE' => 'Please enter the verification code from your authenticator app',
    'LBL_ENABLE_2FA_LABEL' => 'Enable Two-Factor Authentication',
    'LBL_BACKUP_CODES' => 'Recovery/Backup Codes',
    'LBL_BACKUP_CODES_INFO' => 'Backup codes are one time passcodes to use when you are unable to verify via your Authenticator app.',
    'LBL_BACKUP_CODES_WARN' => ' WARNING: These codes are only generated once. Please copy BEFORE verifying as these will not be displayed again.',
    'LBL_PROBLEMS_GENERATING_CODE' => 'Problems generating the code?',
    'LBL_BACKUP_CODES_FALLBACK_INSTRUCTIONS' => 'Use one of the backup codes (it expires after being used)',
    'LBL_OTP_SETUP' => 'Use a OTP (one time password) authenticator on your mobile or computer to enable 2FA (Two-Factor Authentication)',
    'LBL_QR_CODE_HELP' => "If you haven't already, please download an Authenticator Application (such as FreeOTP or Google Authenticator). Use that app to scan the QR code.",
    'LBL_USE_SECRET' => "Unable to scan the QR Code?",
    'LBL_USE_SECRET_DESC' => "If you are unable to scan the QR code, please enter the secret below manually into your authenticator app.",
    'LBL_HIDE_SECRET' => "Hide TOTP Secret",
    'LBL_2FA_LOGIN_CANCEL' => 'Two Factor Authentication cancelled',

    'LBL_FACTOR_AUTH_DISABLE' => 'Two Factor Authentication was Disabled',
    'LBL_FACTOR_AUTH_SUCCESS' => 'Two Factor Authentication was Successful',
    'LBL_FACTOR_AUTH_FAIL' => "Two Factor Authentication failed. Try again.",
    'LBL_FACTOR_AUTH_TOO_MANY_ATTEMPTS' => 'Too many incorrect codes. Try again later.',

    'LBL_VERIFY_2FA' => 'Verify Code',
    'LBL_TWO_FACTOR_AUTH' => 'Two Factor Authentication',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD' => 'Authenticator app',
    'LBL_TWO_FACTOR_AUTH_APP_METHOD_DESCRIPTION' => 'Use an authentication app to generate 2-factor authentication codes when prompted',
    'LBL_ENABLE' => 'Enable',
    'LBL_ENABLED' => 'Enabled',
    'LBL_DISABLE' => 'Disable',
    'LBL_GENERATED' => 'Generated',
    'LBL_REGENERATE_CODES' => 'Regenerate',
    'LBL_REGENERATED_BACKUP_CODES' => 'Backup Codes Regenerated'

);

$app_list_strings['moduleList']['Library'] = 'Бібліотека';
$app_list_strings['moduleList']['EmailAddresses'] = 'Адреса електронної пошти';
$app_list_strings['project_priority_default'] = 'Medium';
$app_list_strings['project_priority_options'] = array(
    'High' => 'High',
    'Medium' => 'Medium',
    'Low' => 'Low',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Згода',
    'contract' => 'Угода',
    'legal_obligation' => 'Юридичне зобов\'язання',
    'protection_of_interest' => 'Захист інтересів',
    'public_interest' => 'Суспільний інтерес',
    'legitimate_interest' => 'Законний інтерес',
    'withdrawn' => 'Відкликано',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Сайт',
    'phone' => 'Phone',
    'given_to_user' => 'Надано користувачеві',
    'email' => 'Розсилка електронною поштою',
    'third_party' => 'Третя сторона',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Knowledge Base';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'АБУ-ДАБІ',
    'ADEN' => 'АДЕН',
    'AFGHANISTAN' => 'АФГАНІСТАН',
    'ALBANIA' => 'АЛБАНІЯ',
    'ALGERIA' => 'АЛЖИР',
    'AMERICAN SAMOA' => 'АМЕРИКАНСЬКЕ САМОА',
    'ANDORRA' => 'АНДОРРА',
    'ANGOLA' => 'АНГОЛА',
    'ANTARCTICA' => 'АНТАРКТИДА',
    'ANTIGUA' => 'АНТИГУА',
    'ARGENTINA' => 'АРГЕНТИНА',
    'ARMENIA' => 'ВІРМЕНІЯ',
    'ARUBA' => 'АРУБА',
    'AUSTRALIA' => 'АВСТРАЛІЯ',
    'AUSTRIA' => 'АВСТРІЯ',
    'AZERBAIJAN' => 'АЗЕРБАЙДЖАН',
    'BAHAMAS' => 'БАГАМСЬКІ ОСТРОВИ',
    'BAHRAIN' => 'БАХРЕЙН',
    'BANGLADESH' => 'БАНГЛАДЕШ',
    'BARBADOS' => 'БАРБАДОС',
    'BELARUS' => 'БІЛОРУСЬ',
    'BELGIUM' => 'БЕЛЬГІЯ',
    'BELIZE' => 'БЕЛІЗ',
    'BENIN' => 'БЕНІН',
    'BERMUDA' => 'БЕРМУДСЬКІ ОСТРОВИ',
    'BHUTAN' => 'БУТАН',
    'BOLIVIA' => 'БОЛІВІЯ',
    'BOSNIA' => 'БОСНІЯ',
    'BOTSWANA' => 'БОТСВАНА',
    'BOUVET ISLAND' => 'ОСТРІВ БУВе',
    'BRAZIL' => 'БРАЗИЛІЯ',
    'BRITISH ANTARCTICA TERRITORY' => 'БРИТАНСЬКА АНТАРКТИЧНА ТЕРИТОРІЯ',
    'BRITISH INDIAN OCEAN TERRITORY' => 'БРИТАНСЬКА ТЕРИТОРІЯ В ІНДІЙСЬКОМУ ОКЕАНІ',
    'BRITISH VIRGIN ISLANDS' => 'ВІРГІНСЬКІ ОСТРОВИ - ВЕЛИКОБРИТАНІЯ',
    'BRITISH WEST INDIES' => 'Британські вест-індійські території',
    'BRUNEI' => 'БРУНЕЙ',
    'BULGARIA' => 'БОЛГАРІЯ',
    'BURKINA FASO' => 'БУРКІНА-ФАСО',
    'BURUNDI' => 'БУРУНДІ',
    'CAMBODIA' => 'КАМБОДЖА',
    'CAMEROON' => 'КАМЕРУН',
    'CANADA' => 'КАНАДА',
    'CANAL ZONE' => 'ЗОНА ПАНАМСЬКОГО КАНАЛУ',
    'CANARY ISLAND' => 'КАНАРСЬКІ ОСТРОВИ',
    'CAPE VERDI ISLANDS' => 'РЕСПУБЛІКА КАБО-ВЕРДЕ',
    'CAYMAN ISLANDS' => 'КАЙМАНОВІ ОСТРОВИ',
    'CHAD' => 'ЧАД',
    'CHANNEL ISLAND UK' => 'НОРМАНДСЬКІ ОСТРОВИ',
    'CHILE' => 'ЧИЛІ',
    'CHINA' => 'КИТАЙ',
    'CHRISTMAS ISLAND' => 'ОСТРІВ РІЗДВА',
    'COCOS (KEELING) ISLAND' => 'КОКОСОВІ ОСТРОВИ',
    'COLOMBIA' => 'КОЛУМБІЯ',
    'COMORO ISLANDS' => 'КОМОРСЬКІ ОСТРОВИ',
    'CONGO' => 'КОНГО',
    'CONGO KINSHASA' => 'КОНГО КІНШАСА',
    'COOK ISLANDS' => 'ОСТРОВИ КУКА',
    'COSTA RICA' => 'КОСТА-РІКА',
    'CROATIA' => 'ХОРВАТІЯ',
    'CUBA' => 'КУБА',
    'CURACAO' => 'КЮРАСАО',
    'CYPRUS' => 'КІПР',
    'CZECH REPUBLIC' => 'ЧЕХІЯ',
    'DAHOMEY' => 'ДАГОМЕЯ',
    'DENMARK' => 'ДАНІЯ',
    'DJIBOUTI' => 'ФРАНК',
    'DOMINICA' => 'ДОМІНІКА',
    'DOMINICAN REPUBLIC' => 'ДОМІНІКАНСЬКА РЕСПУБЛІКА',
    'DUBAI' => 'ДУБАЙ',
    'ECUADOR' => 'ЕКВАДОР',
    'EGYPT' => 'ЄГИПЕТ',
    'EL SALVADOR' => 'САЛЬВАДОР',
    'EQUATORIAL GUINEA' => 'ЕКВАТОРІАЛЬНА ГВІНЕЯ',
    'ESTONIA' => 'ЕСТОНІЯ',
    'ETHIOPIA' => 'ЕФІОПІЯ',
    'FAEROE ISLANDS' => 'ФАРЕРСЬКІ ОСТРОВИ',
    'FALKLAND ISLANDS' => 'ФОЛКЛЕНДСЬКІ ОСТРОВИ',
    'FIJI' => 'ФІДЖІ',
    'FINLAND' => 'ФІНЛЯНДІЯ',
    'FRANCE' => 'ФРАНЦІЯ',
    'FRENCH GUIANA' => 'ФРАНЦУЗЬКА ГВІАНА',
    'FRENCH POLYNESIA' => 'ФРАНЦУЗЬКА ПОЛІНЕЗІЯ',
    'GABON' => 'ГАБОН',
    'GAMBIA' => 'ГАМБІЯ',
    'GEORGIA' => 'ГРУЗІЯ',
    'GERMANY' => 'НІМЕЧЧИНА',
    'GHANA' => 'ГАНА',
    'GIBRALTAR' => 'ГІБРАЛТАР',
    'GREECE' => 'ГРЕЦІЯ',
    'GREENLAND' => 'ГРЕНЛАНДІЯ',
    'GUADELOUPE' => 'ГВАДЕЛУПА',
    'GUAM' => 'ГУАМ',
    'GUATEMALA' => 'ГВАТЕМАЛА',
    'GUINEA' => 'ГВІНЕЯ',
    'GUYANA' => 'ГАЙАНА',
    'HAITI' => 'ГАЇТІ',
    'HONDURAS' => 'ГОНДУРАС',
    'HONG KONG' => 'ГОНКОНГ',
    'HUNGARY' => 'УГОРЩИНА',
    'ICELAND' => 'ІСЛАНДІЯ',
    'IFNI' => 'ІФНИ',
    'INDIA' => 'ІНДІЯ',
    'INDONESIA' => 'ІНДОНЕЗІЯ',
    'IRAN' => 'ІРАН',
    'IRAQ' => 'ІРАК',
    'IRELAND' => 'ІРЛАНДІЯ',
    'ISRAEL' => 'ІЗРАЇЛЬ',
    'ITALY' => 'ІТАЛІЯ',
    'IVORY COAST' => 'БЕРЕГ СЛОНОВОЇ КІСТКИ',
    'JAMAICA' => 'ЯМАЙКА',
    'JAPAN' => 'ЯПОНІЯ',
    'JORDAN' => 'ЙОРДАНІЯ',
    'KAZAKHSTAN' => 'КАЗАХСТАН',
    'KENYA' => 'КЕНІЯ',
    'KOREA' => 'КНДР',
    'KOREA, SOUTH' => 'ПІВДЕННА КОРЕЯ',
    'KUWAIT' => 'КУВЕЙТ',
    'KYRGYZSTAN' => 'КИРГИЗІЯ',
    'LAOS' => 'ЛАОС',
    'LATVIA' => 'ЛАТВІЯ',
    'LEBANON' => 'ЛІВАН',
    'LEEWARD ISLANDS' => 'ПІДВІТРЯНІ ОСТРОВИ',
    'LESOTHO' => 'ЛЕСОТО',
    'LIBYA' => 'ЛІВІЯ',
    'LIECHTENSTEIN' => 'ЛІХТЕНШТЕЙН',
    'LITHUANIA' => 'ЛИТВА',
    'LUXEMBOURG' => 'ЛЮКСЕМБУРГ',
    'MACAO' => 'МАКАО',
    'MACEDONIA' => 'МАКЕДОНІЯ',
    'MADAGASCAR' => 'МАДАГАСКАР',
    'MALAWI' => 'МАЛАВІ',
    'MALAYSIA' => 'МАЛАЙЗІЯ',
    'MALDIVES' => 'МАЛЬДІВСЬКІ ОСТРОВИ',
    'MALI' => 'МАЛІ',
    'MALTA' => 'МАЛЬТА',
    'MARTINIQUE' => 'МАРТІНІКА',
    'MAURITANIA' => 'МАВРИТАНІЯ',
    'MAURITIUS' => 'МАВРИКІЙ',
    'MELANESIA' => 'МЕЛАНЕЗІЯ',
    'MEXICO' => 'МЕКСИКА',
    'MOLDOVIA' => 'МОЛДОВА',
    'MONACO' => 'МОНАКО',
    'MONGOLIA' => 'МОНГОЛІЯ',
    'MOROCCO' => 'МАРОККО',
    'MOZAMBIQUE' => 'МОЗАМБІК',
    'MYANAMAR' => 'М&#039;ЯНМА',
    'NAMIBIA' => 'НАМІБІЯ',
    'NEPAL' => 'НЕПАЛ',
    'NETHERLANDS' => 'НІДЕРЛАНДИ',
    'NETHERLANDS ANTILLES' => 'НІДЕРЛАНДСЬКІ АНТИЛЬСЬКІ ОСТРОВИ',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'НІДЕРЛАНДСЬКІ АНТИЛЬСЬКІ ОСТРОВИ - НЕЙТРАЛЬНА ЗОНА',
    'NEW CALADONIA' => 'НОВА КАЛЕДОНІЯ',
    'NEW HEBRIDES' => 'НОВІ ГЕБРІДИ',
    'NEW ZEALAND' => 'НОВА ЗЕЛАНДІЯ',
    'NICARAGUA' => 'НІКАРАГУА',
    'NIGER' => 'НІГЕР',
    'NIGERIA' => 'НІГЕРІЯ',
    'NORFOLK ISLAND' => 'НОРМАНДСЬКІ ОСТРОВИ',
    'NORWAY' => 'НОРВЕГІЯ',
    'OMAN' => 'ОМАН',
    'OTHER' => 'OTHER',
    'PACIFIC ISLAND' => 'МАРІАНСЬКІ ОСТРОВИ',
    'PAKISTAN' => 'ПАКИСТАН',
    'PANAMA' => 'ПАНАМА',
    'PAPUA NEW GUINEA' => 'ПАПУА-НОВА ГВІНЕЯ',
    'PARAGUAY' => 'ПАРАГВАЙ',
    'PERU' => 'ПЕРУ',
    'PHILIPPINES' => 'ФІЛІППІНИ',
    'POLAND' => 'ПОЛЬЩА',
    'PORTUGAL' => 'ПОРТУГАЛІЯ',
    'PORTUGUESE TIMOR' => 'Східний Тімор',
    'PUERTO RICO' => 'ПУЕРТО-РІКО',
    'QATAR' => 'КАТАР',
    'REPUBLIC OF BELARUS' => 'БІЛОРУСЬ',
    'REPUBLIC OF SOUTH AFRICA' => 'ПАР',
    'REUNION' => 'РЕЮНЬЙОН',
    'ROMANIA' => 'РУМУНІЯ',
    'RUSSIA' => 'РОСІЯ',
    'RWANDA' => 'РУАНДА',
    'RYUKYU ISLANDS' => 'ОСТРОВИ РЮКЮ (НАНСЕЙ)',
    'SABAH' => 'САБАХ (МАЛАЙЗІЯ)',
    'SAN MARINO' => 'САН-МАРИНО',
    'SAUDI ARABIA' => 'САУДІВСЬКА АРАВІЯ',
    'SENEGAL' => 'СЕНЕГАЛ',
    'SERBIA' => 'СЕРБІЯ',
    'SEYCHELLES' => 'СЕЙШЕЛЬСЬКІ ОСТРОВИ',
    'SIERRA LEONE' => 'СЬЄРРА-ЛЕОНЕ',
    'SINGAPORE' => 'СІНГАПУР',
    'SLOVAKIA' => 'СЛОВАЧЧИНА',
    'SLOVENIA' => 'СЛОВЕНІЯ',
    'SOMALILIAND' => 'СОМАЛІ',
    'SOUTH AFRICA' => 'ПІВДЕННА АФРИКА',
    'SOUTH YEMEN' => 'ПІВДЕННИЙ ЄМЕН',
    'SPAIN' => 'ІСПАНІЯ',
    'SPANISH SAHARA' => 'ЗАХІДНА САХАРА',
    'SRI LANKA' => 'Шрі-Ланка',
    'ST. KITTS AND NEVIS' => 'СЕНТ-КІТС І НЕВІС',
    'ST. LUCIA' => 'СЕНТ-ЛЮСІЯ',
    'SUDAN' => 'СУДАН',
    'SURINAM' => 'СУРИНАМ',
    'SW AFRICA' => 'НАМІБІЯ',
    'SWAZILAND' => 'СВАЗІЛЕНД',
    'SWEDEN' => 'ШВЕЦІЯ',
    'SWITZERLAND' => 'ШВЕЙЦАРІЯ',
    'SYRIA' => 'СИРІЯ',
    'TAIWAN' => 'ТАЙВАНЬ',
    'TAJIKISTAN' => 'ТАДЖИКИСТАН',
    'TANZANIA' => 'ТАНЗАНІЯ',
    'THAILAND' => 'ТАЇЛАНД',
    'TONGA' => 'ТОНГА',
    'TRINIDAD' => 'ТРИНІДАД',
    'TUNISIA' => 'ТУНІС',
    'TURKEY' => 'ТУРЕЧЧИНА',
    'UGANDA' => 'УГАНДА',
    'UKRAINE' => 'УКРАЇНА',
    'UNITED ARAB EMIRATES' => 'ОАЕ',
    'UNITED KINGDOM' => 'ВЕЛИКОБРИТАНІЯ',
    'URUGUAY' => 'УРУГВАЙ',
    'US PACIFIC ISLAND' => 'МАРІАНСЬКІ ОСТРОВИ-США',
    'US VIRGIN ISLANDS' => 'ВІРГІНСЬКІ ОСТРОВИ-США',
    'USA' => 'США',
    'UZBEKISTAN' => 'УЗБЕКИСТАН',
    'VANUATU' => 'ВАНУАТУ',
    'VATICAN CITY' => 'ВАТИКАН',
    'VENEZUELA' => 'ВЕНЕСУЕЛА',
    'VIETNAM' => 'В&#039;ЄТНАМ',
    'WAKE ISLAND' => 'ОКЕАНІЯ',
    'WEST INDIES' => 'Вест-Індія',
    'WESTERN SAHARA' => 'ЗАХІДНА САХАРА',
    'YEMEN' => 'ЄМЕН',
    'ZAIRE' => 'ЗАЇР',
    'ZAMBIA' => 'ЗАМБІЯ',
    'ZIMBABWE' => 'ЗІМБАБВЕ',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'BIG-5 (Тайвань і Гонконг)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS кирилиця)',
    'CP1252' => 'CP1252 (MS Західна Європа і США)',
    'EUC-CN' => 'EUC-CN (Спрощений китайський GB2312)',
    'EUC-JP' => 'EUC-JP (Unix японська)',
    'EUC-KR' => 'EUC-KR (Корейська)',
    'EUC-TW' => 'EUC-TW (Тайванський)',
    'ISO-2022-JP' => 'ISO-2022-JP (Японська)',
    'ISO-2022-KR' => 'ISO-2022-KR (Корейська)',
    'ISO-8859-1' => 'ISO-8859-1 (Західна Європа і США)',
    'ISO-8859-2' => 'ISO-8859-2 (Центральна і Східна Європа)',
    'ISO-8859-3' => 'ISO-8859-3 (Латиниця 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Латиниця 4)',
    'ISO-8859-5' => 'ISO-8859-5 (Кирилиця)',
    'ISO-8859-6' => 'ISO 8859-6 (арабська)',
    'ISO-8859-7' => 'ISO-8859-7 (Грецький)',
    'ISO-8859-8' => 'ISO-8859-8 (Іврит)',
    'ISO-8859-9' => 'ISO-8859-9 (Латиниця 5)',
    'ISO-8859-10' => 'ISO-8859-10 (Латиниця 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Латиниця 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Латиниця 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Латиниця 9)',
    'KOI8-R' => 'KOI8-R (Російська кирилиця)',
    'KOI8-U' => 'KOI8-U (Українська кирилиця)',
    'SJIS' => 'SJIS (MS японська)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'Африка/Алжир',
    'Africa/Luanda' => 'Африка/Луанда',
    'Africa/Porto-Novo' => 'Африка/Порто-Ново',
    'Africa/Gaborone' => 'Африка/Габороне',
    'Africa/Ouagadougou' => 'Африка/Уагадугу',
    'Africa/Bujumbura' => 'Африка/Бужумбура',
    'Africa/Douala' => 'Африка/Douala (Дуала)',
    'Atlantic/Cape_Verde' => 'Атлантика/Cape_Verde (Капо-Верде)',
    'Africa/Bangui' => 'Африка/Бангі',
    'Africa/Ndjamena' => 'Африка/Ndjamena (Нджамена)',
    'Indian/Comoro' => 'Індія/Comoro (Коморо)',
    'Africa/Kinshasa' => 'Африка/Кіншаса',
    'Africa/Lubumbashi' => 'Африка/Lubumbashi (Лубумбаші)',
    'Africa/Brazzaville' => 'Африка/Браззавіль',
    'Africa/Abidjan' => 'Африка/Абіджан',
    'Africa/Djibouti' => 'Африка/Франк',
    'Africa/Cairo' => 'Африка/Каїр',
    'Africa/Malabo' => 'Африка/Малабо',
    'Africa/Asmera' => 'Африка/Asmera (Асмера)',
    'Africa/Addis_Ababa' => 'Африка/Аддіс-Абеба',
    'Africa/Libreville' => 'Африка/Лібревіль',
    'Africa/Banjul' => 'Африка/Банджул',
    'Africa/Accra' => 'Африка/Аккра',
    'Africa/Conakry' => 'Африка/Конакрі',
    'Africa/Bissau' => 'Африка/Бісау',
    'Africa/Nairobi' => 'Африка/Найробі',
    'Africa/Maseru' => 'Африка/Масеру',
    'Africa/Monrovia' => 'Африка/Монровія',
    'Africa/Tripoli' => 'Африка/Тріполі',
    'Indian/Antananarivo' => 'Індія/Антананаріву',
    'Africa/Blantyre' => 'Африка/Blantyre (Блантир)',
    'Africa/Bamako' => 'Африка/Бамако',
    'Africa/Nouakchott' => 'Африка/Нуакшот',
    'Indian/Mauritius' => 'Індія/Маврикій',
    'Indian/Mayotte' => 'Індія/Mayotte',
    'Africa/Casablanca' => 'Африка/Касабланка',
    'Africa/El_Aaiun' => 'Африка/El_Aaiun (Ель-Ааяюн)',
    'Africa/Maputo' => 'Африка/Мапуто',
    'Africa/Windhoek' => 'Африка/Віндгук',
    'Africa/Niamey' => 'Африка/Ніамей',
    'Africa/Lagos' => 'Африка/Лагос',
    'Indian/Reunion' => 'Індія/Reunion (Реюніон)',
    'Africa/Kigali' => 'Африка/Kigali',
    'Atlantic/St_Helena' => 'Атлантика/St. Helena (Свята Хелена)',
    'Africa/Sao_Tome' => 'Африка/Сан-Томі',
    'Africa/Dakar' => 'Африка/Дакар',
    'Indian/Mahe' => 'Індія/Mahe (Махе)',
    'Africa/Freetown' => 'Африка/Фрітаун',
    'Africa/Mogadishu' => 'Африка/Могадішо',
    'Africa/Johannesburg' => 'Африка/Йоганнесбург',
    'Africa/Khartoum' => 'Африка/Хартум',
    'Africa/Mbabane' => 'Африка/Мбабане',
    'Africa/Dar_es_Salaam' => 'Африка/Дар-ес-Саламі',
    'Africa/Lome' => 'Африка/Ломе',
    'Africa/Tunis' => 'Африка/Туніс',
    'Africa/Kampala' => 'Африка/Кампала',
    'Africa/Lusaka' => 'Африка/Лусака',
    'Africa/Harare' => 'Африка/Хараре',
    'Antarctica/Casey' => 'Антарктика/Casey (Кейзі)',
    'Antarctica/Davis' => 'Антарктика/Davis (Девіс)',
    'Antarctica/Mawson' => 'Антарктика/Mawson (Мейсон)',
    'Indian/Kerguelen' => 'Індія/Kerguelen (Кергелен)',
    'Antarctica/DumontDUrville' => 'Антарктика/DumontDUrville (Дюмон Дюрвіль)',
    'Antarctica/Syowa' => 'Антарктика/Syowa (Сйова)',
    'Antarctica/Vostok' => 'Антарктика/Восток',
    'Antarctica/Rothera' => 'Антарктика/Rothera (Палмер)',
    'Antarctica/Palmer' => 'Антарктика/Palmer (Палмер)',
    'Antarctica/McMurdo' => 'Антарктика/McMurdo (Макмурдо)',
    'Asia/Kabul' => 'Азія/Кабул',
    'Asia/Yerevan' => 'Азія/Єреван',
    'Asia/Baku' => 'Азія/Баку',
    'Asia/Bahrain' => 'Азія/Бахрейн',
    'Asia/Dhaka' => 'Азія/Дакка',
    'Asia/Thimphu' => 'Азія/Тхімпху',
    'Indian/Chagos' => 'Індія/Chagos (Чагос)',
    'Asia/Brunei' => 'Азія/Бруней',
    'Asia/Rangoon' => 'Азія/Рангун (Ягон)',
    'Asia/Phnom_Penh' => 'Азія/Пномпень',
    'Asia/Beijing' => 'Азія/Пекін',
    'Asia/Harbin' => 'Азія/Харбін',
    'Asia/Shanghai' => 'Азія/Шанхай',
    'Asia/Chongqing' => 'Азія/Chongqing (Чонгкінг)',
    'Asia/Urumqi' => 'Азія/Urumqi (Урумкі)',
    'Asia/Kashgar' => 'Азія/Kashgar (Кашгар)',
    'Asia/Hong_Kong' => 'Азія/Гонконг',
    'Asia/Taipei' => 'Азія/Тайбей',
    'Asia/Macau' => 'Азія/Macau (Макау)',
    'Asia/Nicosia' => 'Азія/Нікосія',
    'Asia/Tbilisi' => 'Азія/Тбілісі',
    'Asia/Dili' => 'Азія/Ділі',
    'Asia/Calcutta' => 'Азія/Калькутта',
    'Asia/Jakarta' => 'Азія/Джакарта',
    'Asia/Pontianak' => 'Азія/Pontianak (Понтьянак)',
    'Asia/Makassar' => 'Азія/Makassar (Макассар)',
    'Asia/Jayapura' => 'Азія/Джаяпура (Джаяпура)',
    'Asia/Tehran' => 'Азія/Тегеран',
    'Asia/Baghdad' => 'Азія/Багдад',
    'Asia/Jerusalem' => 'Азія/Єрусалим',
    'Asia/Tokyo' => 'Азія/Токіо',
    'Asia/Amman' => 'Азія/Амман',
    'Asia/Almaty' => 'Азія/Алмати',
    'Asia/Qyzylorda' => 'Азія/Qyzylorda (Квизилорда)',
    'Asia/Aqtobe' => 'Азія/Aqtobe (Актобе)',
    'Asia/Aqtau' => 'Азія/Актау (Актау)',
    'Asia/Oral' => 'Азія/Oral (Кричав)',
    'Asia/Bishkek' => 'Азія/Бішкек',
    'Asia/Seoul' => 'Азія/Сеул',
    'Asia/Pyongyang' => 'Азія/Пхеньян',
    'Asia/Kuwait' => 'Азія/Кувейт',
    'Asia/Vientiane' => 'Азія/В&#039;єнтьян',
    'Asia/Beirut' => 'Азія/Бейрут',
    'Asia/Kuala_Lumpur' => 'Азія/Куала-Лумпур',
    'Asia/Kuching' => 'Азія/Kuching',
    'Indian/Maldives' => 'Індія/Мальдіви',
    'Asia/Hovd' => 'Азія/Hovd (Ховд)',
    'Asia/Ulaanbaatar' => 'Азія/Ulaanbaatar (Улаанбатаар)',
    'Asia/Choibalsan' => 'Азія/Choibalsan (Чоибалсан)',
    'Asia/Katmandu' => 'Азія/Катманду',
    'Asia/Muscat' => 'Азія/Маскат',
    'Asia/Karachi' => 'Азія/Карачі',
    'Asia/Gaza' => 'Азія/Газу',
    'Asia/Manila' => 'Азія/Маніла',
    'Asia/Qatar' => 'Азія/Катар',
    'Asia/Riyadh' => 'Азія/Ріяд',
    'Asia/Singapore' => 'Азія/Сінгапур',
    'Asia/Colombo' => 'Азія/Коломбо',
    'Asia/Damascus' => 'Азія/Дамаск',
    'Asia/Dushanbe' => 'Азія/Душанбе',
    'Asia/Bangkok' => 'Азія/Бангкок',
    'Asia/Ashgabat' => 'Азія/Ашгабат',
    'Asia/Dubai' => 'Азія/Дубаї',
    'Asia/Samarkand' => 'Азія/Самарканд',
    'Asia/Tashkent' => 'Азія/Ташкент',
    'Asia/Saigon' => 'Азія/Сайгон',
    'Asia/Aden' => 'Азія/Аден',
    'Australia/Darwin' => 'Австралія/Дарвін',
    'Australia/Perth' => 'Австралія/Перт',
    'Australia/Brisbane' => 'Австралія/Брісбен',
    'Australia/Lindeman' => 'Австралія/Lindeman (Линдемен)',
    'Australia/Adelaide' => 'Австралія/Аделаїда',
    'Australia/Hobart' => 'Австралія/Хобарт',
    'Australia/Currie' => 'Австралія/Currie (Каррі)',
    'Australia/Melbourne' => 'Австралія/Мельбурн',
    'Australia/Sydney' => 'Австралія/Сідней',
    'Australia/Broken_Hill' => 'Австралія/Broken_Hill (Броукен Хілл)',
    'Indian/Christmas' => 'Індія/Christmas (Різдво)',
    'Pacific/Rarotonga' => 'Тихоокеанський регіон/Раротонга',
    'Indian/Cocos' => 'Індія/Cocos (Кокос)',
    'Pacific/Fiji' => 'Тихоокеанський регіон/Фіджі',
    'Pacific/Gambier' => 'Тихоокеанський регіон/Gambier (Гамбьєр)',
    'Pacific/Marquesas' => 'Тихоокеанський регіон/Маркізькі острови',
    'Pacific/Tahiti' => 'Тихоокеанський регіон/Таїті',
    'Pacific/Guam' => 'Тихоокеанський регіон/Гуам',
    'Pacific/Tarawa' => 'Тихоокеанський регіон/Тарава',
    'Pacific/Enderbury' => 'Тихоокеанський регіон/Enderbury (Эндербери)',
    'Pacific/Kiritimati' => 'Тихоокеанський регіон/Kiritimati (Киритимати)',
    'Pacific/Saipan' => 'Тихоокеанський регіон/Сайпан',
    'Pacific/Majuro' => 'Тихоокеанський регіон/Majuro (Маюро)',
    'Pacific/Kwajalein' => 'Тихоокеанський регіон/Kwajalein (Квайялейн)',
    'Pacific/Truk' => 'Тихоокеанський регіон/Truk (Трук)',
    'Pacific/Pohnpei' => 'Тихоокеанський регіон/Понпей',
    'Pacific/Kosrae' => 'Тихоокеанський регіон/Kosrae (Косрае)',
    'Pacific/Nauru' => 'Тихоокеанський регіон/Науру',
    'Pacific/Noumea' => 'Тихоокеанський регіон/Нумєа',
    'Pacific/Auckland' => 'Тихоокеанський регіон/Окленд',
    'Pacific/Chatham' => 'Тихоокеанський регіон/Чатем',
    'Pacific/Niue' => 'Тихоокеанський регіон/Ніуе',
    'Pacific/Norfolk' => 'Тихоокеанський регіон/Норфолк',
    'Pacific/Palau' => 'Тихоокеанський регіон/Палау',
    'Pacific/Port_Moresby' => 'Тихоокеанський регіон/Порт-Морсбі',
    'Pacific/Pitcairn' => 'Тихоокеанський регіон/Pitcairn (Піткерн)',
    'Pacific/Pago_Pago' => 'Тихоокеанський регіон/Паго-Паго',
    'Pacific/Apia' => 'Тихоокеанський регіон/Апіа',
    'Pacific/Guadalcanal' => 'Тихоокеанський регіон/Гуадалканал',
    'Pacific/Fakaofo' => 'Тихоокеанський регіон/Ґамб&#039;єр (Факаофо)',
    'Pacific/Tongatapu' => 'Тихоокеанський регіон/Tongatapu (Тонгатапу)',
    'Pacific/Funafuti' => 'Тихоокеанський регіон/Фунафуті',
    'Pacific/Johnston' => 'Тихоокеанський регіон/Johnston (Джонстон)',
    'Pacific/Midway' => 'Тихоокеанський регіон/Острова Мідуей',
    'Pacific/Wake' => 'Тихоокеанський регіон/Wake (Уейк)',
    'Pacific/Efate' => 'Тихоокеанський регіон/Efate (Ефате)',
    'Pacific/Wallis' => 'Тихоокеанський регіон/Wallis (Уолліс)',
    'Europe/London' => 'Європа/Лондон',
    'Europe/Dublin' => 'Європа/Дублін',
    'WET' => 'WET (Western European Time - західноєвропейський час)',
    'CET' => 'CET (Central European Time - центральноєвропейський час)',
    'MET' => 'MET (Middle European Time - середньоєвропейський час)',
    'EET' => 'EET (East European Time - східноєвропейський час)',
    'Europe/Tirane' => 'Європа/Тирана',
    'Europe/Andorra' => 'Європа/Андорра',
    'Europe/Vienna' => 'Європа/Відень',
    'Europe/Minsk' => 'Європа/Мінськ',
    'Europe/Brussels' => 'Європа/Брюссель',
    'Europe/Sofia' => 'Європа/Софія',
    'Europe/Prague' => 'Європа/Прага',
    'Europe/Copenhagen' => 'Європа/Копенгаген',
    'Atlantic/Faeroe' => 'Атлантика/Faeroe (Фарерські)',
    'America/Danmarkshavn' => 'Америка/Danmarkshavn (Данмаркшавн)',
    'America/Scoresbysund' => 'Америка/Scoresbysund (Скорсбі)',
    'America/Godthab' => 'Америка/Godthab (Годтаб)',
    'America/Thule' => 'Америка/Thule (Тул)',
    'Europe/Tallinn' => 'Європа/Таллін',
    'Europe/Helsinki' => 'Європа/Гельсінкі',
    'Europe/Paris' => 'Європа/Париж',
    'Europe/Berlin' => 'Європа/Берлін',
    'Europe/Gibraltar' => 'Європа/Гібралтар',
    'Europe/Athens' => 'Європа/Афіни',
    'Europe/Budapest' => 'Європа/Будапешт',
    'Atlantic/Reykjavik' => 'Атлантика/Рейк&#039;явік',
    'Europe/Rome' => 'Європа/Рим',
    'Europe/Riga' => 'Європа/Рига',
    'Europe/Vaduz' => 'Європа/Вадуц',
    'Europe/Vilnius' => 'Європа/Вільнюс',
    'Europe/Luxembourg' => 'Європа/Люксембург',
    'Europe/Malta' => 'Європа/Мальта',
    'Europe/Chisinau' => 'Європа/Кишинів',
    'Europe/Monaco' => 'Європа/Монако',
    'Europe/Amsterdam' => 'Європа/Амстердам',
    'Europe/Oslo' => 'Європа/Осло',
    'Europe/Warsaw' => 'Європа/Варшава',
    'Europe/Lisbon' => 'Європа/Лісабон',
    'Atlantic/Azores' => 'Атлантика/Азорські острови',
    'Atlantic/Madeira' => 'Атлантика/Madeira (Мадейра)',
    'Europe/Bucharest' => 'Європа/Бухарест',
    'Europe/Kaliningrad' => 'Європа/Калінінград',
    'Europe/Moscow' => 'Європа/Москва',
    'Europe/Samara' => 'Європа/Самара',
    'Asia/Yekaterinburg' => 'Азія/Єкатеринбург',
    'Asia/Omsk' => 'Азія/Омськ',
    'Asia/Novosibirsk' => 'Азія/Новосибірськ',
    'Asia/Krasnoyarsk' => 'Азія/Красноярськ',
    'Asia/Irkutsk' => 'Азія/Іркутськ',
    'Asia/Yakutsk' => 'Азія/Якутськ',
    'Asia/Vladivostok' => 'Азія/Владивосток',
    'Asia/Sakhalin' => 'Азія/Сахалін',
    'Asia/Magadan' => 'Азія/Магадан',
    'Asia/Kamchatka' => 'Азія/Камчатка',
    'Asia/Anadyr' => 'Азія/Анадир',
    'Europe/Belgrade' => 'Європа/Белград',
    'Europe/Madrid' => 'Європа/Мадрид',
    'Africa/Ceuta' => 'Африка/Ceuta (Кеута)',
    'Atlantic/Canary' => 'Атлинтика/Канарські острови',
    'Europe/Stockholm' => 'Європа/Стокгольм',
    'Europe/Zurich' => 'Європа/Цюріх',
    'Europe/Istanbul' => 'Європа/Стамбул',
    'Europe/Kiev' => 'Європа/Київ',
    'Europe/Uzhgorod' => 'Європа/Ужгород',
    'Europe/Zaporozhye' => 'Європа/Запоріжжя',
    'Europe/Simferopol' => 'Європа/Сімферополь',
    'America/New_York' => 'Америка/Нью-Йорк',
    'America/Chicago' => 'Америка/Чикаго',
    'America/North_Dakota/Center' => 'Америка/Північна Дакота/Center (Центр)',
    'America/Denver' => 'Америка/Денвер',
    'America/Los_Angeles' => 'Америка/Лос-Анджелес',
    'America/Juneau' => 'Америка/Джуно',
    'America/Yakutat' => 'Америка/Yakutat (Якутат)',
    'America/Anchorage' => 'Америка/Anchorage (Анкораж)',
    'America/Nome' => 'Америка/Ном',
    'America/Adak' => 'Америка/Adak (Адак)',
    'Pacific/Honolulu' => 'Тихоокеанський регіон/Гонолулу',
    'America/Phoenix' => 'Америка/Фенікс',
    'America/Boise' => 'Америка/Бойсе',
    'America/Indiana/Indianapolis' => 'Америка/Indiana/Індіанаполіс',
    'America/Indiana/Marengo' => 'Америка/Indiana/Marengo (Маренго)',
    'America/Indiana/Knox' => 'Америка/Indiana/Knox (Кнокс)',
    'America/Indiana/Vevay' => 'Америка/Indiana/Vevay (Вевай)',
    'America/Kentucky/Louisville' => 'Америка/Кентуккі/Луїсвілл',
    'America/Kentucky/Monticello' => 'Америка/Кентуккі/Monticello (Монтичелло)',
    'America/Detroit' => 'Америка/Детройт',
    'America/Menominee' => 'Америка/Menominee (Меноміні)',
    'America/St_Johns' => 'Америка/St_Johns (Сент-Джонс)',
    'America/Goose_Bay' => 'Америка/Goose_Bay (Гуз Бей)',
    'America/Halifax' => 'Америка/Галіфакс',
    'America/Glace_Bay' => 'Америка/Glace_Bay (Глейс Бей)',
    'America/Montreal' => 'Америка/Монреаль',
    'America/Toronto' => 'Америка/Торонто',
    'America/Thunder_Bay' => 'Америка/Thunder_Bay (Санде Бей)',
    'America/Nipigon' => 'Америка/Ніпіґон',
    'America/Rainy_River' => 'Америка/Rainy_River (Рейни Ріве)',
    'America/Winnipeg' => 'Америка/Вінніпег',
    'America/Regina' => 'Америка/Риджайна',
    'America/Swift_Current' => 'Америка/Swift_Current (Свіфт Карент)',
    'America/Edmonton' => 'Америка/Едмонтон',
    'America/Vancouver' => 'Америка/Ванкувер',
    'America/Dawson_Creek' => 'Америка/Доусон-Крік',
    'America/Pangnirtung' => 'Америка/Панґніртунґ',
    'America/Iqaluit' => 'Америка/Ікалуіт',
    'America/Coral_Harbour' => 'Америка/Coral_Harbour (Корал Харбор)',
    'America/Rankin_Inlet' => 'Америка/Rankin_Inlet (Ранкін Інлет)',
    'America/Cambridge_Bay' => 'Америка/Cambridge_Bay (Кембрижд Бей)',
    'America/Yellowknife' => 'Америка/Yellowknife (Йелоу Найф)',
    'America/Inuvik' => 'Америка/Inuvik (Інувік)',
    'America/Whitehorse' => 'Америка/Whitehorse (Уайтхорс)',
    'America/Dawson' => 'Америка/Dawson (Доусон)',
    'America/Cancun' => 'Америка/Cancun (Канкун)',
    'America/Merida' => 'Америка/Merida (Меріда)',
    'America/Monterrey' => 'Америка/Монтеррей',
    'America/Mexico_City' => 'Америка/Мехіко',
    'America/Chihuahua' => 'Америка/Chihuahua (Чихуахуа)',
    'America/Hermosillo' => 'Америка/Hermosillo (Ермосільо)',
    'America/Mazatlan' => 'Америка/Mazatlan (Мазатлан)',
    'America/Tijuana' => 'Америка/Tijuana (Тіхуана)',
    'America/Anguilla' => 'Америка/Anguilla (Анкилла)',
    'America/Antigua' => 'Америка/Антигуа',
    'America/Nassau' => 'Америка/Нассау',
    'America/Barbados' => 'Америка/Барбадос',
    'America/Belize' => 'Америка/Беліз',
    'Atlantic/Bermuda' => 'Атлантика/Бермудські острови',
    'America/Cayman' => 'Америка/Кайманові острови',
    'America/Costa_Rica' => 'Америка/Коста-Ріка',
    'America/Havana' => 'Америка/Гавана',
    'America/Dominica' => 'Америка/Домініка',
    'America/Santo_Domingo' => 'Америка/Санто-Домінго',
    'America/El_Salvador' => 'Америка/Сальвадор',
    'America/Grenada' => 'Америка/Гренада',
    'America/Guadeloupe' => 'Америка/Гваделупа',
    'America/Guatemala' => 'Америка/Гватемала',
    'America/Port-au-Prince' => 'Америка/Порт-о-Пренс',
    'America/Tegucigalpa' => 'Америка/Тегусігальпа',
    'America/Jamaica' => 'Америка/Ямайка',
    'America/Martinique' => 'Америка/Мартініка',
    'America/Montserrat' => 'Америка/Montserrat (Монтсеррат)',
    'America/Managua' => 'Америка/Манагуа',
    'America/Panama' => 'Америка/Панама',
    'America/Puerto_Rico' => 'Америка/Пуерто-Ріко',
    'America/St_Kitts' => 'Америка/Сент-Китс',
    'America/St_Lucia' => 'Америка/Сент-Люсія',
    'America/Miquelon' => 'Америка/Miquelon (Мікелон)',
    'America/St_Vincent' => 'Америка/Сент-Вінсент',
    'America/Grand_Turk' => 'Америка/Grand_Turk (Гранд-Турк)',
    'America/Tortola' => 'Америка/Tortola (Тортола)',
    'America/St_Thomas' => 'Америка/St_Thomas (Сент Томас)',
    'America/Argentina/Buenos_Aires' => 'Америка/Аргентина/Буенос-Айрес',
    'America/Argentina/Cordoba' => 'Америка/Аргентина/Кордова',
    'America/Argentina/Tucuman' => 'Америка/Аргентина/Tucuman (Тукуман)',
    'America/Argentina/La_Rioja' => 'Америка/Аргентина/La_Rioja (Ла Риойя)',
    'America/Argentina/San_Juan' => 'Америка/Аргентина/Сан-Хуан',
    'America/Argentina/Jujuy' => 'Америка/Аргентина/Jujuy (Джуйю)',
    'America/Argentina/Catamarca' => 'Америка/Аргентина/Catamarca (Катамарка)',
    'America/Argentina/Mendoza' => 'Америка/Аргентина/Mendoza (Мендоза)',
    'America/Argentina/Rio_Gallegos' => 'Америка/Аргентина/Rio_Gallegos (Ріо-Галлегос)',
    'America/Argentina/Ushuaia' => 'Америка/Аргентина/Ушуая (Ушуайя)',
    'America/Aruba' => 'Америка/Аруба',
    'America/La_Paz' => 'Америка/Ла-Пас',
    'America/Noronha' => 'Америка/Noronha (Норонья)',
    'America/Belem' => 'Америка/Belem',
    'America/Fortaleza' => 'Америка/Fortaleza (Форталеза)',
    'America/Recife' => 'Америка/Ресифі',
    'America/Araguaina' => 'Америка/Araguaina (Арагуйяна)',
    'America/Maceio' => 'Америка/Maceio (Масейо)',
    'America/Bahia' => 'Америка/Bahia (Бахья)',
    'America/Sao_Paulo' => 'Америка/Сан-Паулу',
    'America/Campo_Grande' => 'Америка/Campo_Grande (Кампо Гранде)',
    'America/Cuiaba' => 'Америка/Cuiaba (Куйяба)',
    'America/Porto_Velho' => 'Америка/Porto_Velho (Порто Велхо)',
    'America/Boa_Vista' => 'Америка/Boa_Vista (Боа Vista)',
    'America/Manaus' => 'Америка/Манаус',
    'America/Eirunepe' => 'Америка/Ірунепе (Ейрунепе)',
    'America/Rio_Branco' => 'Америка/Rio_Branco (Ріо-Бранко)',
    'America/Santiago' => 'Америка/Сантьяго',
    'Pacific/Easter' => 'Тихоокеанський регіон/О. Пасхи',
    'America/Bogota' => 'Америка/Богота',
    'America/Curacao' => 'Америка/Кюрасао',
    'America/Guayaquil' => 'Америка/Гуаякіль',
    'Pacific/Galapagos' => 'Тихоокеанський регіон/Черепашачі острови',
    'Atlantic/Stanley' => 'Атлантика/Stanley (Стенлі)',
    'America/Cayenne' => 'Америка/Cayenne',
    'America/Guyana' => 'Америка/Гайана',
    'America/Asuncion' => 'Америка/Асунсьйон',
    'America/Lima' => 'Америка/Ліма',
    'Atlantic/South_Georgia' => 'Атлантика/South_Georgia (Саус Джорджія)',
    'America/Paramaribo' => 'Америка/Парамарібо',
    'America/Port_of_Spain' => 'Америка/Порт-оф-Спейн',
    'America/Montevideo' => 'Америка/Монтевідео',
    'America/Caracas' => 'Америка/Каракас',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'GoToMeeting',
    'IBMSmartCloud' => 'IBM SmartCloud',
    'Google' => 'Google Docs',
    'Box' => 'Box.net',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Google Контакти',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Диск',
);
$app_list_strings['token_status'] = array(
    1 => 'Запит',
    2 => 'Доступ до модуля',
    3 => 'Invalid',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Campaign',
    'email' => 'Електронна пошта',
    'event' => 'Подія',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Campaign',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Campaign',
    'email' => 'Електронна пошта',
    'event' => 'Подія',
    'system' => 'System',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Knowledge Base';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'База знань - Категорії';
$app_list_strings['aok_status_list']['Draft'] = 'Draft';
$app_list_strings['aok_status_list']['Expired'] = 'Expired';
$app_list_strings['aok_status_list']['In_Review'] = 'In Review';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Приватний';
$app_list_strings['aok_status_list']['published_public'] = 'Публічний';

$app_list_strings['moduleList']['FP_events'] = 'Події';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Місця';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Запрошено';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Не запрошено';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Відвідано';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Не відвідано';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Accepted';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Відхилено';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Немає відповіді';

$app_strings['LBL_STATUS_EVENT'] = 'Стан запрошення';
$app_strings['LBL_ACCEPT_STATUS'] = 'Підтвердження';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Вибрати цю сторінку';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Обрати всі';
$app_strings['LBL_LISTVIEW_NONE'] = 'Не вибирати жодного';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Події Звернень';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Оновлення у Зверненнях';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '============ Будь ласка, дайте відповідь вище цього рядка ========';

//aop
$app_list_strings['case_state_default_key'] = 'Open';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Відкрито',
        'Closed' => 'Closed',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'New',
        'Open_Assigned' => 'Assigned',
        'Closed_Closed' => 'Closed',
        'Open_Pending Input' => 'Pending Input',
        'Closed_Rejected' => 'Rejected',
        'Closed_Duplicate' => 'Duplicate',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Один користувач',
        'Account' => 'Користувач контрагента',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'За замовчуванням',
    'singleUser' => 'Один користувач',
    'roundRobin' => 'Round-Robin',
    'leastBusy' => 'Least-Busy',
    'random' => 'Випадково',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Звіти';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Умови Звіта';
$app_list_strings['moduleList']['AOR_Charts'] = 'Графіки звітів';
$app_list_strings['moduleList']['AOR_Fields'] = 'Поля Звіта';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Заплановані звіти';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Дорівнює';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Не дорівнює';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Greater Than';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Less Than';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Більше або дорівнює';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Менше або дорівнює';
$app_list_strings['aor_operator_list']['Contains'] = 'Contains';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Starts With';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Закінчується на';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'Рік-місяць-день 2024-05-30';
$app_list_strings['aor_format_options']['m-d-Y'] = 'місяць-день-рік 05-30-2024';
$app_list_strings['aor_format_options']['d-m-Y'] = 'день-місяць-рік 30-05-2024';
$app_list_strings['aor_format_options']['Y/m/d'] = 'Рік/місяць/день 2024/05/30';
$app_list_strings['aor_format_options']['m/d/Y'] = 'місяць/день/рік 05/30/2024';
$app_list_strings['aor_format_options']['d/m/Y'] = 'день/місяць/рік 30/05/2024';
$app_list_strings['aor_format_options']['Y.m.d'] = 'рік.місяць.день 2024.05.30';
$app_list_strings['aor_format_options']['m.d.Y'] = 'місяць.день.рік 05.30.2024';
$app_list_strings['aor_format_options']['d.m.Y'] = 'день.місяць.рік 30.05.2024';
$app_list_strings['aor_format_options']['Ymd'] = 'рікмісяцьдень 20240530';
$app_list_strings['aor_format_options']['Y-m'] = 'Рік-місяць 2024-05';
$app_list_strings['aor_format_options']['Y'] = 'Рік';
$app_list_strings['aor_condition_operator_list']['And'] = 'Та';
$app_list_strings['aor_condition_operator_list']['OR'] = 'АБО';
$app_list_strings['aor_condition_type_list']['Value'] = 'Значення';
$app_list_strings['aor_condition_type_list']['Field'] = 'Поле';
$app_list_strings['aor_condition_type_list']['Date'] = 'Date';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Один з';
$app_list_strings['aor_condition_type_list']['Period'] = 'Період';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Поточний користувач';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Minutes';
$app_list_strings['aor_date_type_list']['hour'] = 'Hours';
$app_list_strings['aor_date_type_list']['day'] = 'Days';
$app_list_strings['aor_date_type_list']['week'] = 'Тижнів';
$app_list_strings['aor_date_type_list']['month'] = 'Місяців';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Робочі години';
$app_list_strings['aor_date_options']['now'] = 'Зараз';
$app_list_strings['aor_date_options']['field'] = 'Це поле';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'За зростанням';
$app_list_strings['aor_sort_operator']['DESC'] = 'За спаданням';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Кількість';
$app_list_strings['aor_function_list']['MIN'] = 'Мінімум';
$app_list_strings['aor_function_list']['MAX'] = 'Максимум';
$app_list_strings['aor_function_list']['SUM'] = 'Сума';
$app_list_strings['aor_function_list']['AVG'] = 'Середнє';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Кількість';
$app_list_strings['aor_total_options']['SUM'] = 'Сума';
$app_list_strings['aor_total_options']['AVG'] = 'Середнє';
$app_list_strings['aor_chart_types']['bar'] = 'Гістограма';
$app_list_strings['aor_chart_types']['line'] = 'Лінійний графік';
$app_list_strings['aor_chart_types']['pie'] = 'Кругова діаграма';
$app_list_strings['aor_chart_types']['radar'] = 'Пелюсткова діаграма';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Гістограма з накопиченням';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Згрупована діаграма';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Monthly';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Weekly';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Щодня';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Active';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Inactive';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Розсилка електронною поштою';
$app_list_strings['aor_email_type_list']['Specify User'] = 'User';
$app_list_strings['aor_email_type_list']['Users'] = 'Users';
$app_list_strings['aor_assign_options']['all'] = 'Всі користувачі';
$app_list_strings['aor_assign_options']['role'] = 'ВСІ користувачі у ролі';
$app_list_strings['aor_assign_options']['security_group'] = 'ВСІ Користувачі у групі безпеки';
$app_list_strings['date_time_period_list']['today'] = 'Today';
$app_list_strings['date_time_period_list']['yesterday'] = 'Вчора';
$app_list_strings['date_time_period_list']['this_week'] = 'Цього тижня';
$app_list_strings['date_time_period_list']['last_week'] = 'Минулий тиждень';
$app_list_strings['date_time_period_list']['last_month'] = 'Last Month';
$app_list_strings['date_time_period_list']['this_month'] = 'This Month';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Цей квартал';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Минулий квартал';
$app_list_strings['date_time_period_list']['this_year'] = 'Цього року';
$app_list_strings['date_time_period_list']['last_year'] = 'Минулого року';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'на';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'на';
$app_strings['LBL_CRON_AT'] = 'в';
$app_strings['LBL_CRON_RAW'] = 'Розширені';
$app_strings['LBL_CRON_MIN'] = 'хв.';
$app_strings['LBL_CRON_HOUR'] = 'год.';
$app_strings['LBL_CRON_DAY'] = 'Day';
$app_strings['LBL_CRON_MONTH'] = 'Місяць';
$app_strings['LBL_CRON_DOW'] = 'День тижня';
$app_strings['LBL_CRON_DAILY'] = 'Щодня';
$app_strings['LBL_CRON_WEEKLY'] = 'Weekly';
$app_strings['LBL_CRON_MONTHLY'] = 'Monthly';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Угоди';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Рахунки';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'Шаблони для PDF';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Товари та категорії';
$app_list_strings['moduleList']['AOS_Products'] = 'Товари';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Позиція';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Групи позицій';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Комерційні пропозиції';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Analyst';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Competitor';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Customer';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Integrator';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Investor';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Partner';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Press';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Prospect';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'Reseller';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'Інше';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Draft';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Узгодження';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Доставлено';
$app_list_strings['quote_stage_dom']['On Hold'] = 'On Hold';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Підтверджено';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Прийнято та закрито';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Closed Lost';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Закрито з припиненням';
$app_list_strings['quote_term_dom']['Net 15'] = 'Термін оплати Net 15';
$app_list_strings['quote_term_dom']['Net 30'] = 'Термін оплати Net 30';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Схвалено';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Не схвалено';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7.5%';
$app_list_strings['vat_list']['17.5'] = '17.5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = 'Проценти';
$app_list_strings['discount_list']['Amount'] = 'Кількість';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Analyst';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Competitor';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Customer';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Integrator';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Investor';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Partner';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Press';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Prospect';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'Reseller';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'Інше';
$app_list_strings['invoice_status_dom']['Paid'] = 'Сплачено';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Не сплачено';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Скасовано';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Не виставлено рахунків';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Виставлений рахунок';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'Ноутбуки';
$app_list_strings['product_category_dom']['Desktops'] = 'Комп\'ютери';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Товари';
$app_list_strings['product_type_dom']['Service'] = 'Послуги';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Комерційні пропозиції';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Рахунки';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Угоди';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Комерційні пропозиції';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Рахунки';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Угоди';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Контрагенти';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Contacts';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Leads';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Not Started';
$app_list_strings['contract_status_list']['In Progress'] = 'In Progress';
$app_list_strings['contract_status_list']['Signed'] = 'Підписано';
$app_list_strings['contract_type_list']['Type'] = 'Тип';
$app_strings['LBL_PRINT_AS_PDF'] = 'Роздрукувати в PDF';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Будь ласка, оберіть шаблон';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'Помилка\nШаблони не знайдено.\nБудь ласка, перейдіть до сторінки шаблонів PDF і створіть один новий';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Робочий процес';
$app_list_strings['moduleList']['AOW_Conditions'] = 'Умови бізнес-процесу';
$app_list_strings['moduleList']['AOW_Processed'] = 'Аудит процесу';
$app_list_strings['moduleList']['AOW_Actions'] = 'Дії в робочому процесі';
$app_list_strings['aow_status_list']['Active'] = 'Active';
$app_list_strings['aow_status_list']['Inactive'] = 'Inactive';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Дорівнює';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'Не дорівнює';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Greater Than';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Less Than';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Більше або дорівнює';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Менше або дорівнює';
$app_list_strings['aow_operator_list']['Contains'] = 'Contains';
$app_list_strings['aow_operator_list']['Starts_With'] = 'Starts With';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Закінчується на';
$app_list_strings['aow_operator_list']['is_null'] = 'Без дати';
$app_list_strings['aow_process_status_list']['Complete'] = 'Complete';
$app_list_strings['aow_process_status_list']['Running'] = 'Виконується';
$app_list_strings['aow_process_status_list']['Pending'] = 'Pending';
$app_list_strings['aow_process_status_list']['Failed'] = 'Failed';
$app_list_strings['aow_condition_operator_list']['And'] = 'Та';
$app_list_strings['aow_condition_operator_list']['OR'] = 'АБО';
$app_list_strings['aow_condition_type_list']['Value'] = 'Value';
$app_list_strings['aow_condition_type_list']['Field'] = 'Field';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Будь-які зміни';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'У групі безпеки';
$app_list_strings['aow_condition_type_list']['Date'] = 'Date';
$app_list_strings['aow_condition_type_list']['Multi'] = 'Один з';
$app_list_strings['aow_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_action_type_list']['Date'] = 'Date';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Перебирати варіанти по колу';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Найменш зайнятий';
$app_list_strings['aow_action_type_list']['Random'] = 'Випадково';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Value';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Field';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Minutes';
$app_list_strings['aow_date_type_list']['hour'] = 'Hours';
$app_list_strings['aow_date_type_list']['day'] = 'Days';
$app_list_strings['aow_date_type_list']['week'] = 'Weeks';
$app_list_strings['aow_date_type_list']['month'] = 'Months';
$app_list_strings['aow_date_type_list']['year'] = 'Років';
$app_list_strings['aow_date_type_list']['business_hours'] = 'Робочі години';
$app_list_strings['aow_date_options']['now'] = 'Зараз';
$app_list_strings['aow_date_options']['today'] = 'Today';
$app_list_strings['aow_date_options']['field'] = 'Це поле';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'Всі користувачі';
$app_list_strings['aow_assign_options']['role'] = 'ВСІ користувачі у ролі';
$app_list_strings['aow_assign_options']['security_group'] = 'ВСІ Користувачі у групі безпеки';
$app_list_strings['aow_email_type_list']['Email Address'] = 'Електронна пошта';
$app_list_strings['aow_email_type_list']['Record Email'] = 'Записати листа';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Пов\'язане поле';
$app_list_strings['aow_email_type_list']['Specify User'] = 'User';
$app_list_strings['aow_email_type_list']['Users'] = 'Users';
$app_list_strings['aow_email_to_list']['to'] = 'To';
$app_list_strings['aow_email_to_list']['cc'] = 'Копія';
$app_list_strings['aow_email_to_list']['bcc'] = 'Прихована копія';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Всі записи';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Нові записи';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Змінені записи';
$app_list_strings['aow_run_when_list']['Always'] = 'Завжди';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Лише при збереженні';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Лише в планувальнику';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Проєкти - Шаблони';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Шаблони проєктних завдань';
$app_list_strings['relationship_type_list']['FS'] = 'З кінця до початку';
$app_list_strings['relationship_type_list']['SS'] = 'З початку до початку';
$app_list_strings['duration_unit_dom']['Days'] = 'Days';
$app_list_strings['duration_unit_dom']['Hours'] = 'Hours';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Показ діаграми Ганта';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Докладно';
$app_strings['LBL_CREATE_PROJECT'] = 'Новий проект';

//gmaps
$app_strings['LBL_MAP'] = 'Мапа';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Довгота';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Широта';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Стан географічного кодування';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Address';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Мапи';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Мапи - Відмітки';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Мапи - Регіони';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Мапи - Адресний кеш';

$app_list_strings['moduleList']['jjwp_Partners'] = 'JJWP Партнери';

$app_list_strings['map_unit_type_list']['mi'] = 'Милі';
$app_list_strings['map_unit_type_list']['km'] = 'Кілометри';

$app_list_strings['map_module_type_list']['Accounts'] = 'Контрагенти';
$app_list_strings['map_module_type_list']['Contacts'] = 'Contacts';
$app_list_strings['map_module_type_list']['Cases'] = 'Cases';
$app_list_strings['map_module_type_list']['Leads'] = 'Leads';
$app_list_strings['map_module_type_list']['Meetings'] = 'Meetings';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Opportunities';
$app_list_strings['map_module_type_list']['Project'] = 'Projects';
$app_list_strings['map_module_type_list']['Prospects'] = 'Targets';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Account';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Контакт';
$app_list_strings['map_relate_type_list']['Cases'] = 'Case';
$app_list_strings['map_relate_type_list']['Leads'] = 'Lead';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Meeting';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Opportunity';
$app_list_strings['map_relate_type_list']['Project'] = 'Project';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Target';

$app_list_strings['marker_image_list']['accident'] = 'Нещасний випадок';
$app_list_strings['marker_image_list']['administration'] = 'Administration';
$app_list_strings['marker_image_list']['agriculture'] = 'Сільське господарство';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Малі літальні апарати';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Авіатуризм';
$app_list_strings['marker_image_list']['airport'] = 'Аеропорт';
$app_list_strings['marker_image_list']['amphitheater'] = 'Амфітеатр';
$app_list_strings['marker_image_list']['apartment'] = 'Житловий будинок';
$app_list_strings['marker_image_list']['aquarium'] = 'Акваріум';
$app_list_strings['marker_image_list']['arch'] = 'Арка';
$app_list_strings['marker_image_list']['atm'] = 'Банкомат';
$app_list_strings['marker_image_list']['audio'] = 'Аудіо';
$app_list_strings['marker_image_list']['bank'] = 'Банк';
$app_list_strings['marker_image_list']['bank_euro'] = 'Банк €';
$app_list_strings['marker_image_list']['bank_pound'] = 'Банк £';
$app_list_strings['marker_image_list']['bar'] = 'Бар';
$app_list_strings['marker_image_list']['beach'] = 'Пляж';
$app_list_strings['marker_image_list']['beautiful'] = 'Краєвид';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Велопарковка';
$app_list_strings['marker_image_list']['big_city'] = 'Велике місто';
$app_list_strings['marker_image_list']['bridge'] = 'Міст';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Сучасний міст';
$app_list_strings['marker_image_list']['bus'] = 'Автобус';
$app_list_strings['marker_image_list']['cable_car'] = 'Канатна дорога';
$app_list_strings['marker_image_list']['car'] = 'Авто';
$app_list_strings['marker_image_list']['car_rental'] = 'Оренда авто';
$app_list_strings['marker_image_list']['carrepair'] = 'Автомайстерня';
$app_list_strings['marker_image_list']['castle'] = 'Замок';
$app_list_strings['marker_image_list']['cathedral'] = 'Храм';
$app_list_strings['marker_image_list']['chapel'] = 'Каплиця';
$app_list_strings['marker_image_list']['church'] = 'Церква';
$app_list_strings['marker_image_list']['city_square'] = 'Міська площа';
$app_list_strings['marker_image_list']['cluster'] = 'Скупчення';
$app_list_strings['marker_image_list']['cluster_2'] = 'Скупчення 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Скупчення 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Скупчення 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Скупчення 5';
$app_list_strings['marker_image_list']['coffee'] = 'Кава';
$app_list_strings['marker_image_list']['community_centre'] = 'Громадський центр';
$app_list_strings['marker_image_list']['company'] = 'Компанія';
$app_list_strings['marker_image_list']['conference'] = 'Conference';
$app_list_strings['marker_image_list']['construction'] = 'Construction';
$app_list_strings['marker_image_list']['convenience'] = 'Зручність';
$app_list_strings['marker_image_list']['court'] = 'Суд';
$app_list_strings['marker_image_list']['cruise'] = 'Круїзи';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Обмін валют';
$app_list_strings['marker_image_list']['customs'] = 'Митниця';
$app_list_strings['marker_image_list']['cycling'] = 'Їзда на велосипеді';
$app_list_strings['marker_image_list']['dam'] = 'Гребля';
$app_list_strings['marker_image_list']['dentist'] = 'Стоматолог';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Господарчий магазин';
$app_list_strings['marker_image_list']['disability'] = 'Інвалідність';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Паркування інвалідів';
$app_list_strings['marker_image_list']['doctor'] = 'Лікар';
$app_list_strings['marker_image_list']['dog_leash'] = 'Собаки на поводку';
$app_list_strings['marker_image_list']['down'] = 'Вниз';
$app_list_strings['marker_image_list']['down_left'] = 'Вниз-ліворуч';
$app_list_strings['marker_image_list']['down_right'] = 'Вниз-праворуч';
$app_list_strings['marker_image_list']['down_then_left'] = 'Вниз тоді ліворуч';
$app_list_strings['marker_image_list']['down_then_right'] = 'Вниз тоді праворуч';
$app_list_strings['marker_image_list']['drugs'] = 'Ліки';
$app_list_strings['marker_image_list']['elevator'] = 'Ліфт';
$app_list_strings['marker_image_list']['embassy'] = 'Посольство';
$app_list_strings['marker_image_list']['expert'] = 'Експерт';
$app_list_strings['marker_image_list']['factory'] = 'Фабрика';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Падіння каміння';
$app_list_strings['marker_image_list']['fast_food'] = 'Фаст-фуд';
$app_list_strings['marker_image_list']['festival'] = 'Фестиваль';
$app_list_strings['marker_image_list']['fjord'] = 'Фйорд';
$app_list_strings['marker_image_list']['forest'] = 'Ліс';
$app_list_strings['marker_image_list']['fountain'] = 'Фонтан';
$app_list_strings['marker_image_list']['friday'] = 'П\'ятниця';
$app_list_strings['marker_image_list']['garden'] = 'Сад';
$app_list_strings['marker_image_list']['gas_station'] = 'Заправка';
$app_list_strings['marker_image_list']['geyser'] = 'Гейзер';
$app_list_strings['marker_image_list']['gifts'] = 'Подарунки';
$app_list_strings['marker_image_list']['gourmet'] = 'Для гурманів';
$app_list_strings['marker_image_list']['grocery'] = 'Продуктовий магазин';
$app_list_strings['marker_image_list']['hairsalon'] = 'Парикмахерська';
$app_list_strings['marker_image_list']['helicopter'] = 'Вертоліт';
$app_list_strings['marker_image_list']['highway'] = 'Шосе';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Старий квартал';
$app_list_strings['marker_image_list']['home'] = 'Home';
$app_list_strings['marker_image_list']['hospital'] = 'Лікарня';
$app_list_strings['marker_image_list']['hostel'] = 'Гостел';
$app_list_strings['marker_image_list']['hotel'] = 'Готель';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Готель 1 зірка';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Готель 2 зірки';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Готель 3 зірки';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Готель 4 зірки';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Готель 5 зірок';
$app_list_strings['marker_image_list']['info'] = 'Info';
$app_list_strings['marker_image_list']['justice'] = 'Правосуддя';
$app_list_strings['marker_image_list']['lake'] = 'Озеро';
$app_list_strings['marker_image_list']['laundromat'] = 'Автомати для прання';
$app_list_strings['marker_image_list']['left'] = 'Ліворуч';
$app_list_strings['marker_image_list']['left_then_down'] = 'Ліворуч тоді вниз';
$app_list_strings['marker_image_list']['left_then_up'] = 'Ліворуч-вверх';
$app_list_strings['marker_image_list']['library'] = 'Бібліотека';
$app_list_strings['marker_image_list']['lighthouse'] = 'Маяк';
$app_list_strings['marker_image_list']['liquor'] = 'Алкоголь';
$app_list_strings['marker_image_list']['lock'] = 'Блокування';
$app_list_strings['marker_image_list']['main_road'] = 'Головна дорога';
$app_list_strings['marker_image_list']['massage'] = 'Масаж';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Телефонна вежа';
$app_list_strings['marker_image_list']['modern_tower'] = 'Сучасна вежа';
$app_list_strings['marker_image_list']['monastery'] = 'Монастир';
$app_list_strings['marker_image_list']['monday'] = 'Monday';
$app_list_strings['marker_image_list']['monument'] = 'Монумент';
$app_list_strings['marker_image_list']['mosque'] = 'Мечеть';
$app_list_strings['marker_image_list']['motorcycle'] = 'Мотоцикли';
$app_list_strings['marker_image_list']['museum'] = 'Музей';
$app_list_strings['marker_image_list']['music_live'] = 'Музика наживо';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Нафтовий насос';
$app_list_strings['marker_image_list']['pagoda'] = 'Пагода';
$app_list_strings['marker_image_list']['palace'] = 'Палац';
$app_list_strings['marker_image_list']['panoramic'] = 'Панорамний краєвид';
$app_list_strings['marker_image_list']['park'] = 'Парк';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Паркування і пересадка на суспільний транспорт';
$app_list_strings['marker_image_list']['parking'] = 'Паркування';
$app_list_strings['marker_image_list']['photo'] = 'Photo';
$app_list_strings['marker_image_list']['picnic'] = 'Пікнік';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Місця, які не відвідані';
$app_list_strings['marker_image_list']['places_visited'] = 'Відвідані місця';
$app_list_strings['marker_image_list']['playground'] = 'Ігровий майданчик';
$app_list_strings['marker_image_list']['police'] = 'Поліція';
$app_list_strings['marker_image_list']['port'] = 'Порт';
$app_list_strings['marker_image_list']['postal'] = 'Пошта';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Стовп електропередач';
$app_list_strings['marker_image_list']['power_plant'] = 'Електростанція';
$app_list_strings['marker_image_list']['power_substation'] = 'Електрична підстанція';
$app_list_strings['marker_image_list']['public_art'] = 'Галерея мистецтв';
$app_list_strings['marker_image_list']['rain'] = 'Дощ';
$app_list_strings['marker_image_list']['real_estate'] = 'Нерухомість';
$app_list_strings['marker_image_list']['regroup'] = 'Місце перегрупування';
$app_list_strings['marker_image_list']['resort'] = 'Курорт';
$app_list_strings['marker_image_list']['restaurant'] = 'Ресторан';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Ресторан, африканський';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Ресторан, гриль';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Ресторан, їж досхочу';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Ресторан, китайський';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Ресторан, рибний';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Ресторан, риба та картопля фрі';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Ресторан, для гурманів';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Ресторан, грецький';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Ресторан, індійський';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Ресторан, італійський';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Ресторан, японський';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Ресторан, кебаб гриль';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Ресторан, корейський';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Ресторан, середземноморський';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Ресторан, мексиканський';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Ресторан, романтичний';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Ресторан, тайський';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Ресторан, турецький';
$app_list_strings['marker_image_list']['right'] = 'Праворуч';
$app_list_strings['marker_image_list']['right_then_down'] = 'Праворуч тоді вниз';
$app_list_strings['marker_image_list']['right_then_up'] = 'Праворуч тоді вгору';
$app_list_strings['marker_image_list']['saturday'] = 'Saturday';
$app_list_strings['marker_image_list']['school'] = 'Школа';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Торгівельний центр';
$app_list_strings['marker_image_list']['shore'] = 'Узбережжя';
$app_list_strings['marker_image_list']['sight'] = 'Краєвид';
$app_list_strings['marker_image_list']['small_city'] = 'Мале місто';
$app_list_strings['marker_image_list']['snow'] = 'Сніг';
$app_list_strings['marker_image_list']['spaceport'] = 'Космодром';
$app_list_strings['marker_image_list']['speed_100'] = 'Швидкість 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Швидкість 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Швидкість 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Швидкість 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Швидкість 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Швидкість 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Швидкість 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Швидкість 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Швидкість 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Швидкість 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Швидкість 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Швидкість 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Лежачий поліцейський';
$app_list_strings['marker_image_list']['stadium'] = 'Стадіон';
$app_list_strings['marker_image_list']['statue'] = 'Статуя';
$app_list_strings['marker_image_list']['steam_train'] = 'Паровий потяг';
$app_list_strings['marker_image_list']['stop'] = 'Знак зупинки';
$app_list_strings['marker_image_list']['stoplight'] = 'Світлофор для зупинки';
$app_list_strings['marker_image_list']['subway'] = 'Метро';
$app_list_strings['marker_image_list']['sun'] = 'Sun';
$app_list_strings['marker_image_list']['sunday'] = 'Sunday';
$app_list_strings['marker_image_list']['supermarket'] = 'Супермаркет';
$app_list_strings['marker_image_list']['synagogue'] = 'Синагога';
$app_list_strings['marker_image_list']['tapas'] = 'Тапас, іспанські закуски';
$app_list_strings['marker_image_list']['taxi'] = 'Таксі';
$app_list_strings['marker_image_list']['taxiway'] = 'Полоса руху таксі';
$app_list_strings['marker_image_list']['teahouse'] = 'Чайний дім';
$app_list_strings['marker_image_list']['telephone'] = 'Телефон';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Індуїстський храм';
$app_list_strings['marker_image_list']['terrace'] = 'Тераса';
$app_list_strings['marker_image_list']['text'] = 'Текст';
$app_list_strings['marker_image_list']['theater'] = 'Театр';
$app_list_strings['marker_image_list']['theme_park'] = 'Тематичний парк розваг';
$app_list_strings['marker_image_list']['thursday'] = 'Thursday';
$app_list_strings['marker_image_list']['toilets'] = 'Туалет';
$app_list_strings['marker_image_list']['toll_station'] = 'Станція оплати за проїзд';
$app_list_strings['marker_image_list']['tower'] = 'Вежа';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Камера дорожнього руху';
$app_list_strings['marker_image_list']['train'] = 'Потяг';
$app_list_strings['marker_image_list']['tram'] = 'Трамвай';
$app_list_strings['marker_image_list']['truck'] = 'Вантажівка';
$app_list_strings['marker_image_list']['tuesday'] = 'Tuesday';
$app_list_strings['marker_image_list']['tunnel'] = 'Тунель';
$app_list_strings['marker_image_list']['turn_left'] = 'Повернути ліворуч';
$app_list_strings['marker_image_list']['turn_right'] = 'Повернути праворуч';
$app_list_strings['marker_image_list']['university'] = 'Університет';
$app_list_strings['marker_image_list']['up'] = 'Вгору';
$app_list_strings['marker_image_list']['up_left'] = 'Вгору-ліворуч';
$app_list_strings['marker_image_list']['up_right'] = 'Вгору-праворуч';
$app_list_strings['marker_image_list']['up_then_left'] = 'Вгору тоді ліворуч';
$app_list_strings['marker_image_list']['up_then_right'] = 'Вгору тоді праворуч';
$app_list_strings['marker_image_list']['vespa'] = 'Vespa';
$app_list_strings['marker_image_list']['video'] = 'Відео';
$app_list_strings['marker_image_list']['villa'] = 'Вілла';
$app_list_strings['marker_image_list']['water'] = 'Вода';
$app_list_strings['marker_image_list']['waterfall'] = 'Водоспад';
$app_list_strings['marker_image_list']['watermill'] = 'Водяний млин';
$app_list_strings['marker_image_list']['waterpark'] = 'Аквапарк';
$app_list_strings['marker_image_list']['watertower'] = 'Водяна вежа';
$app_list_strings['marker_image_list']['wednesday'] = 'Wednesday';
$app_list_strings['marker_image_list']['wifi'] = 'Wi-Fi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Вітрогенератор';
$app_list_strings['marker_image_list']['windmill'] = 'Вітряк';
$app_list_strings['marker_image_list']['winery'] = 'Виноробня';
$app_list_strings['marker_image_list']['work_office'] = 'Робочий офіс';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Світова спадщина ЮНЕСКО';
$app_list_strings['marker_image_list']['zoo'] = 'Зоопарк';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Не в офісі сьогодні';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'На зустрічі';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Перепланувати';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Будь ласка, введіть інформацію для перепланування';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Дата';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Причина:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Будь ласка, оберіть дату';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Оберіть причину';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Reschedule';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Історія спроб дзвінків';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Спроби дзвінка';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Управління пакетом безпеки';
$app_strings['LBL_SECURITYGROUP'] = 'Управління Групами';
$app_strings['LBL_ROLE'] = 'Роль';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Облікові записи вихідної електронної пошти';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'Зовнішнє OAuth підключення';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'Зовнішній OAuth постачальник';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Підключення до сервісу соціальних мереж';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Фільтер';

$app_strings['LBL_COLLECTION_TYPE'] = 'Type';

$app_strings['LBL_ADD_TAB'] = 'Додати вкладку';
$app_strings['LBL_EDIT_TAB'] = 'Правити вкладки';
$app_strings['LBL_SUITE_DASHBOARD'] = 'РОБОЧИЙ СТІЛ SUITECRM';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Введіть назву робочого столу:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Кількість стовпчиків:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Чи бажаєте видалити';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'робочий стіл?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Додати сторінку до робочого столу';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Видалити поточну сторінку робочого столу';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Перейменувати сторінку робочого столу';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ДІЇ';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Tasks',
    'Meetings' => 'Meetings',
    'Calls' => 'Calls',
    'Notes' => 'Notes',
    'Emails' => 'Emails'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Редактор частин шаблону';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "Ви клікнули поза межами поля, яке ви редагували, не зберігаючи його. Натисніть Ок, аби втратити зміни або Скасувати, для продовження редагування";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "Помилка при завантаженні поля. Можливо, ваш сеанс завершився. Будь ласка, увійдіть знову, щоб виправити цю проблему";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Робочі години';
$app_list_strings['business_hours_list']['0'] = '00:00 північ';
$app_list_strings['business_hours_list']['1'] = '01:00';
$app_list_strings['business_hours_list']['2'] = '02:00';
$app_list_strings['business_hours_list']['3'] = '03:00';
$app_list_strings['business_hours_list']['4'] = '04:00';
$app_list_strings['business_hours_list']['5'] = '5:00';
$app_list_strings['business_hours_list']['6'] = '6:00';
$app_list_strings['business_hours_list']['7'] = '7:00';
$app_list_strings['business_hours_list']['8'] = '8:00';
$app_list_strings['business_hours_list']['9'] = '9:00';
$app_list_strings['business_hours_list']['10'] = '10:00';
$app_list_strings['business_hours_list']['11'] = '11:00';
$app_list_strings['business_hours_list']['12'] = '12:00 полудень';
$app_list_strings['business_hours_list']['13'] = '13:00';
$app_list_strings['business_hours_list']['14'] = '14:00';
$app_list_strings['business_hours_list']['15'] = '15:00';
$app_list_strings['business_hours_list']['16'] = '16:00';
$app_list_strings['business_hours_list']['17'] = '17:00';
$app_list_strings['business_hours_list']['18'] = '18:00';
$app_list_strings['business_hours_list']['19'] = '19:00';
$app_list_strings['business_hours_list']['20'] = '20:00';
$app_list_strings['business_hours_list']['21'] = '21:00';
$app_list_strings['business_hours_list']['22'] = '22:00';
$app_list_strings['business_hours_list']['23'] = '23:00';
$app_list_strings['day_list']['Monday'] = 'Monday';
$app_list_strings['day_list']['Tuesday'] = 'Tuesday';
$app_list_strings['day_list']['Wednesday'] = 'Wednesday';
$app_list_strings['day_list']['Thursday'] = 'Thursday';
$app_list_strings['day_list']['Friday'] = 'П\'ятниця';
$app_list_strings['day_list']['Saturday'] = 'Saturday';
$app_list_strings['day_list']['Sunday'] = 'Sunday';
$app_list_strings['pdf_page_size_dom']['A4'] = 'Папір A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Папір Letter';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Папір Legal';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Книжкова';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Альбомна';


$app_list_strings['moduleList']['SurveyResponses'] = 'Відповіді опитування';
$app_list_strings['moduleList']['Surveys'] = 'Опитування';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Відповіді на опитування';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Запитання опитування';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Варіанти відповідей опитування';
$app_list_strings['survey_status_list']['Draft'] = 'Draft';
$app_list_strings['survey_status_list']['Public'] = 'Публічний';
$app_list_strings['survey_status_list']['Closed'] = 'Closed';
$app_list_strings['surveys_question_type']['Text'] = 'Текст';
$app_list_strings['surveys_question_type']['Textbox'] = 'Текстове поле';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Прапорець';
$app_list_strings['surveys_question_type']['Radio'] = 'Radio';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Випадаючий список';
$app_list_strings['surveys_question_type']['Multiselect'] = 'Вибір декількох варіантів одночасно';
$app_list_strings['surveys_question_type']['Matrix'] = 'Матриця';
$app_list_strings['surveys_question_type']['DateTime'] = 'Дата й час';
$app_list_strings['surveys_question_type']['Date'] = 'Date';
$app_list_strings['surveys_question_type']['Scale'] = 'Масштаб';
$app_list_strings['surveys_question_type']['Rating'] = 'Рейтинг';
$app_list_strings['surveys_matrix_options'][0] = 'Вдоволений';
$app_list_strings['surveys_matrix_options'][1] = 'Не можу сказати напевно';
$app_list_strings['surveys_matrix_options'][2] = 'Невдоволений';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Очікується підтвердження дозволу на маркетингове листування, підтвердження не відправлено';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Не вдалося відправлення підтвердження дозволу на маркетингове листування';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Очікується підтвердження дозволу на маркетингове листування, підтвердження відправлено';
$app_strings['LBL_OPT_IN'] = 'Дозвіл на маркетингове листування отримано';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Підтверджено дозвіл на маркетингове листування';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Opted Out';
$app_strings['LBL_OPT_IN_INVALID'] = 'Invalid';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Disabled',
    'opt-in' => 'Дати дозвіл на маркетингове листування',
    'confirmed-opt-in' => 'Підтверджено дозвіл на маркетингове листування'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Не дозволяється маркетингове листування',
    'opt-in' => 'Дати дозвіл на маркетингове листування',
    'confirmed-opt-in' => 'Підтверджено дозвіл на маркетингове листування'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'Лист з підтвердженням дозволу на маркетингове листування було додано в чергу вихідних листів для адреси %s. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Не вдалося надіслати листа на %s, оскільки вони не дали дозвіл на маркетингові листування. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s електронна адреса не має id. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Двофакторна автентифікація не була успішною';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'Код для двофакторної автентифікації було відіслано.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Не вдалося відіслати код двофакторної автентифікації.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Дякуємо за вашу зацікавленість.';

$app_strings['ERR_IP_CHANGE'] = 'Ваша сесія була перервана через значну зміну IP-адреси';
$app_strings['ERR_RETURN'] = 'Повернутися на головну';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Вхід через OAuth по паролю',
    'client_credentials' => 'Облікові дані клієнта',
    'implicit' => 'Прихований',
    'authorization_code' => 'Код дозволу'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => 'хвилин',
    'hour' => 'годин',
    'day' => 'days',
    'week' => 'тижнів',
    'month' => 'місяців',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Пошук (новий)',
    'UnifiedSearch' => 'Глобальний єдиний пошук (застарілий)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Personal',
    'shared' => 'Зведений',
    'group' => 'Group',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'Доступ підтверджено',
    'failed' => 'Failed',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'In Progress',
    'success' => 'Success',
    'warning' => 'Попередження',
    'error' => 'Помилка',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'All meetings synced.',
    'up_to_date' => 'No new meetings to sync.',
    'meetings_failed' => 'Some meetings failed to sync. Check logs.',
    'sync_partial' => 'Some meetings synced. More pending due to limits.',
    'sync_failed' => 'No meetings synced. Check logs.',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'Помилка JSON API';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'Сталася помилка JSON API.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'API версія: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Будь ласка, переконайтеся, що ви заповнили обов\'язкові поля';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'Json API очікує, що тіло запиту матиме формат JSON';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Не вдалося перевірити коректність тіла запиту Json API';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Не вдалося перевірити коректність відповіді на запит Json API Payload';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'Json API не може знайти ресурс';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'Json API очікує, що заголовок "Accept" буде дорівнювати application/vnd.api+json';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'Json API очікує, що заголовок "Content-Type" буде дорівнювати application/vnd.api+json';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'Сповіщення на робочому столі увімкнені для цього браузера.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'Сповіщення вимкнені для цього браузера. В налаштуваннях браузера можна їх знову увімкнути.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'Цей браузер не підтримує сповіщення на робочому столі.';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'Сталася помилка: ';
$app_strings['LBL_CLICK_HERE'] = 'Клацніть тут';
$app_strings['LBL_TO_CONTINUE'] = ' аби продовжити.';
$app_strings['LBL_OPT_OUT'] = 'Відмовитися від маркетингової пошти';
$app_strings['LBL_INVALID_EMAIL'] = 'Invalid';
$app_strings['LBL_PRIMARY'] = 'Основний';
$app_strings['LBL_EMAIL_ADDRESS'] = 'Адреса електронної пошти';

$app_strings['IMAP_HANDLER_ERROR'] = 'Помилка: {error}; значення ключа: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: тестові налаштування було змінено на "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Невірний запит, використовуйте значення "{var}".';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Сталася невідома помилка, ключ "{key}" не збережено.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Тестові налаштування не існують.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Ключ не знайдено.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Помилка збереження ключа.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Невідома помилка';
$app_strings['LBL_SEARCH_TITLE']                   = 'Search';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Введіть Критерії пошуку';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Search';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Search';
$app_strings['LBL_SEARCH_QUERY']                   = 'Пошуковий запит: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Results per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Система пошуку: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Всього результатів: ';
$app_strings['LBL_SEARCH_PREV'] = 'Previous';
$app_strings['LBL_SEARCH_NEXT'] = 'Next';
$app_strings['LBL_SEARCH_PAGE'] = 'Сторінка ';
$app_strings['LBL_SEARCH_OF'] = ' з ';
$app_strings['LBL_INSIGHTS'] = 'Аналітика';
$app_strings['LBL_CHARTS'] = 'Charts';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Графік не знайдено';
$app_strings['LBL_NO_DATA'] = 'Немає даних';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Сталася помилка при отриманні метаданих';
$app_strings['LBL_TOTAL'] = 'Всього';
$app_strings['LBL_ACTIONS'] = 'Дії';
$app_strings['LBL_SELECT_SUBPANEL_BANNER'] = 'Виберіть, які вкладені панелі показувати';
$app_strings['LBL_SELECT_ITEM'] = 'Оберіть елемент';
$app_strings['LBL_ITEMS_SELECTED'] = 'елементів вибрано';
$app_strings['LBL_WIDGET_NOT_FOUND'] = 'Віджет не знайдено';
$app_strings['LBL_BAD_CONFIG'] = 'Неправильна конфігурація';
$app_strings['LBL_CONFIG_BAD_CONTEXT'] = 'Неправильна конфігурація: контекст не налаштований належним чином';
$app_strings['LBL_CONFIG_NO_CONFIG'] = 'Неправильна конфігурація: відсутня конфігурація';
$app_strings['LBL_CONFIG_NO_STATISTICS_KEY'] = 'Неправильна конфігурація: відсутній ключ від статистики';
$app_strings['LBL_STATISTIC_ERROR'] = 'Помилка при завантаженні статистики';
$app_strings['LBL_STATISTIC_ERROR_DESC'] = 'Помилка при завантаженні статистики';
$app_strings['LBL_STATISTIC_ERROR_DESC_TOOLTIP'] = 'Помилка завантаження статистики. Будь ласка, зверніться до адміністратора';
$app_strings['LBL_AVERAGE_CLOSED_WON_PER_YEAR'] = 'Середня кількість виграних Можливостей на рік';
$app_strings['LBL_OPPORTUNITIES_TOTAL'] = 'Загальна вартість Можливостей';
$app_strings['LBL_CASE_TOTAL_DAYS_OPEN'] = 'Всього відкрито днів';
$app_strings['LBL_DAYS_OPEN'] = 'Відкритих днів';
$app_strings['LBL_DAYS_IN_SALE_STAGE'] = 'DAY(S) THIS OPPORTUNITY HAS BEEN AT THIS SALES STAGE';
$app_strings['LBL_STAT_DAYS'] = 'Днів';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'Закрито протягом року';
$app_strings['LBL_WAS_OPEN'] = 'Це звернення було відкрите протягом';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'Це звернення залишається відкрите протягом';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'Кількість Звернень по Контрагентах';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'Total Cases For This Account';
$app_strings['LBL_NONE_OUTSTANDING'] = 'None';
$app_strings['LBL_VALIDATION_ERROR_REQUIRED'] = 'Відсутнє обов\'язкове поле: {{fields.field.label}}';
$app_strings['LBL_VALIDATION_ERROR_ATTACHMENT'] = 'File attachment(s) not valid.';
$app_strings['LBL_VALIDATION_ERROR_CURRENCY_FORMAT'] = "Невірний формат коду валюти. Очікується: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_INT_FORMAT'] = "Невірний формат цілого числа. Очікується: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_FLOAT_FORMAT'] = "Невірний формат дійсного числа. Очікується: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATE_FORMAT'] = "Невірний формат дати. Очікується: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATETIME_FORMAT'] = "Невірний формат дати та часу. Очікується: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_UNSUBSCRIBE_LINK'] = "Non-Transactional Emails must contain an unsubscribe link. Please add an opt out tracker, '{{ unsubscribe_link }}' or select the icon: ";
$app_strings['LBL_VALIDATION_ERROR_REMOVE_UNSUBSCRIBE_LINK'] = "Transactional Emails must NOT contain an unsubscribe link. Please remove '{{ unsubscribe_link }}'";
$app_strings['LBL_VALIDATION_ERROR_EMAIL_FORMAT'] = "Невірний формат електронної поштової адреси. Очікується: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_PHONE_FORMAT'] = "Неправильний формат номера телефону.";
$app_strings['LBL_VALIDATION_ERROR_MIN'] = "Неприпустиме значення. Значення має бути більше або рівним '{{context.min}}";
$app_strings['LBL_VALIDATION_ERROR_VERSIONING'] = "Invalid format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_MAX'] = "Неприпустиме значення. Значення повинно бути менше або рівним '{{context.max}}";
$app_strings['LBL_MULTIPLE_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Only one Valid Email Address should be marked as primary";
$app_strings['LBL_DUPLICATE_EMAIL_VALIDATION_ERROR'] = "Не можна використовувати адресу електронної пошти одну й ту саму двічі";
$app_strings['LBL_NO_PRIMARY_EMAIL_VALIDATION_ERROR'] = "One Valid Email Address should be marked as primary";
$app_strings['LBL_NO_EM_ID'] = 'Unable to get Email Marketing ID';
$app_strings['LBL_VALIDATION_ERRORS'] = 'При перевірці були знайдені помилки, дію не вдалося виконати.';
$app_strings['LBL_LOADING_IN_PROGRESS'] = 'Обчислення триває, будь ласка, зачекайте кілька хвилин перед повторною спробою.';
$app_strings['LBL_SELECT_EMAIL_FOR_TEST'] = 'Please Select Targets/ Users or Enter an Email';
$app_strings['LBL_TYPE_TO_SEARCH'] = 'Шукати...';
$app_strings['LBL_SEARCHING'] = 'виконується пошук...';
$app_strings['LBL_NOT_FOUND'] = 'Не знайдено.';
$app_strings['LBL_SEARCH_ERROR'] = 'Помилка пошуку.';
$app_strings['LBL_FOUND'] = 'Знайдено';
$app_strings['LBL_GET_RECORD_LIST_ERROR'] = 'Сталася помилка при отриманні записів';
$app_strings['LBL_NUMBER_OF_RECORDS'] = 'Кількість записів';
$app_strings['LBL_FORWARD_SLASH'] = '/';
$app_strings['LBL_CASES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_INVOICES_INSIGHT'] = ' {{fields.invoices.value}} ( {{fields.default.value}} )';
$app_strings['LBL_CONTRACT_RENEWAL_TOOLTIP'] = 'Дата наступного поновлення угоди';
$app_strings['LBL_INVOICES_OVERDUE_TOOLTIP'] = 'Загальна кількість прострочених рахунків';
$app_strings['LBL_ACTIVITIES_NEXT_DATE_TOOLTIP'] = 'Дата наступної взаємодії';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED_TOOLTIP'] = 'Дата останньої Маркетингової Кампанії, що була отримана';
$app_strings['LBL_OPEN_CASES_COUNT_TOOLTIP'] = 'Загальна кількість відкритих Звернень';
$app_strings['LBL_EVENTS_LAST_DATE_TOOLTIP'] = 'Дата останньої події';
$app_strings['LBL_HISTORY_LAST_DATE_TOOLTIP'] = 'Дата останньої взаємодії';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM_TOOLTIP'] = 'Загальна сума Можливостей';
$app_strings['LBL_QUOTES_EXPIRY_TOOLTIP'] = 'Дата наступного закінчення пропозиції';
$app_strings['LBL_DEFAULT_TOTAL_TOOLTIP'] = 'Загальна кількість записів';
$app_strings['LBL_CONTRACT_RENEWAL'] = 'Дата поновлення';
$app_strings['LBL_INVOICES_OVERDUE'] = 'Загальна кількість прострочених';
$app_strings['LBL_ACTIVITIES_NEXT_DATE'] = 'Дата наступної активності';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED'] = 'Останній раз брали участь';
$app_strings['LBL_OPEN_CASES_COUNT'] = 'Відкриті звернення';
$app_strings['LBL_EVENTS_LAST_DATE'] = 'Остання подія, що була відвідана';
$app_strings['LBL_HISTORY_LAST_DATE'] = 'Остання точка дотику';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM'] = 'Загальна цінність';
$app_strings['LBL_QUOTES_EXPIRY'] = 'Наступна дата закінчення';
$app_strings['LBL_DEFAULT_TOTAL'] = 'Всього';
$app_strings['AOS_Contracts'] = 'Угоди';
$app_strings['AOS_Quotes'] = 'Комерційні пропозиції';
$app_strings['AOS_Invoices'] = 'Рахунки';
$app_strings['LBL_PHOTO'] = 'Photo';
$app_strings['LBL_CASE_UPDATES'] = 'Оновлення у Зверненнях';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Оновлення до Звернення відправлено';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Create';
$app_strings['LBL_CLEAR_FILTER'] = 'Очистити фільтр';
$app_strings['LBL_QUICK_FILTERS'] = 'Швидкі фільтри';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'Фільтр збережено';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'Id фільтра не визначено';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Ви хочете продовжити дію?';
$app_strings['LBL_SHOW_MORE'] = 'Показати більше';
$app_strings['LBL_SHOW_LESS'] = 'Показати менше';
$app_strings['LBL_LOAD_MORE'] = 'Завантажити ще';
$app_strings['LBL_EMPTY'] = '-- Empty --';
$app_strings['LBL_OPERATOR'] = 'Оператор';
$app_strings['LBL_START'] = 'Start';
$app_strings['LBL_END'] = 'Кінець';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Помилкові налаштування';


$app_strings['LBL_ACTION_SUCCESS'] = 'Дію виконано';

$app_strings['LBL_YES'] = 'Так';
$app_strings['LBL_NO'] = 'No';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'За зростанням';
$app_list_strings['sort_order']['desc'] = 'За спаданням';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_LINK_UNLINK'] = 'Link / Unlink';
$app_strings['LBL_SAVE'] = 'Save';
$app_strings['LBL_UNLINK_RECORD'] = 'Від\'єднати запис';
$app_strings['LBL_DELETE_RECORD'] = 'Delete Record';
$app_strings['LBL_EDIT_RECORD'] = 'Редагувати запис';
$app_strings['LBL_UNLINK_RELATIONSHIP_CONFIRM'] = 'Ви дійсно бажаєте від\'єднати цей запис? Тільки зв\'язок буде від\'єднано, сам запис залишиться.';
$app_strings['LBL_UNLINK_RELATIONSHIP_SUCCESS'] = 'Запис від\'єднано.';
$app_strings['LBL_UNLINK_RELATIONSHIP_FAILED'] = 'Сталася помилка під час від\'єднання цього запису.';
$app_strings['LBL_ALL_RECORDS_UNLINKED'] = 'All records unlinked successfully';
$app_strings['LBL_SOME_RECORDS_UNLINKED_FAILED'] = 'There was an issue unlinking some records. See the logs for more.';
$app_strings['LBL_LINK_RELATIONSHIP_SUCCESS'] = 'Відносини між записами установлені, записи тепер пов\'язані.';
$app_strings['LBL_LINK_RELATIONSHIP_FAILED'] = 'Сталася помилка під час приєднання цього запису.';
$app_strings['LBL_MODULE_NOT_FOUND'] = 'Модуль не знайдено.';
$app_strings['LBL_RECORD_NOT_FOUND'] = 'Не вдалося завантажити запис';
$app_strings['LBL_FILE_NOT_FOUND'] = 'Unable to load file';
$app_strings['LBL_RELATIONSHIP_LOAD_ERROR'] = 'Не вдалося завантажити відношення між записами';
$app_strings['LBL_NOT_LINKED'] = 'Не вдалося від’єднати записи. На цей час записи не пов’язані між собою';
$app_strings['LBL_ACCESS_DENIED'] = 'Доступ заборонений';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_SUCCESS'] = 'Записи додано в цільовий список.';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_FAILED'] = 'Сталася помилка при додаванні записів до списку цілей.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_SUCCESS'] = 'Контактних Осіб додано до списку цілей.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_FAILED'] = 'Сталася помилка при додаванні Контактних осіб до списку цілей.';
$app_strings['LBL_CHANGED_TO_TEXT'] = 'змінено на';
$app_strings['LBL_RECORD_CHANGED'] = 'Запис оновлено';
$app_strings['LBL_CREATE'] = "Create";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'Використовувати розширений пошук';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'Використовувати спрощений пошук';
$app_strings['LBL_NO_MODULE_SELECTED'] = 'Жодного модуля не обрано';
$app_strings['LBL_CLOSE_MENU'] = 'Закрити меню';
$app_strings['LOGIN_INCORRECT'] = 'Невірні дані для входу, будь ласка, спробуйте ще.';
$app_strings['LOGIN_TOO_MANY_FAILED'] = 'Забагато невдалих спроб входу в систему, спробуйте пізніше.';

// PDF Engines
$app_strings['LBL_LEGACY_MPDF_ENGINE'] = 'Застаріла програма створення PDF (MPDF)';
$app_strings['LBL_TCPDF_ENGINE'] = 'Програма створення PDF (TCPDF)';


$app_strings['ERR_INVALID_FILE_NAME'] = 'Невірне ім\'я файлу:';
$app_strings['LBL_LOGGER_VALID_FILENAME_CHARACTERS'] = 'Можна використовувати тільки літери та цифрові символи, а також крапку, дефіс та знак підкреслювання';
$app_strings['LBL_LOGGER_INVALID_FILENAME'] = 'Неприпустима назва файла імпорту';

$app_strings['LBL_PASSWORD_SET_NEW_VALUE_TO_RESET'] = 'Встановлення паролю. Введіть новий пароль.';
$app_strings['LBL_VALUE_SET_PLACEHOLDER'] = 'Значення встановлене. Введіть нове значення, аби замінити його.';

$app_strings['ERR_IMAP_OAUTH_CONNECTION_ERROR'] = 'Не вдалося під\'єднатися за допомогою OAuth до сервера вхідної пошти. Для під\'єднання: ';
$app_strings['WARN_OAUTH_TOKEN_SESSION_EXPIRED'] = 'Ваша сесія IMAP OAuth закінчилась. Будь ласка, увійдіть знову: ';

$app_strings['ERR_OAUTH_CONNECTION_ERROR'] = 'Not able to connect using OAuth login. For connection: ';

$app_strings['LBL_KEY'] = 'Ключ';
$app_strings['LBL_VALUE'] = 'Value';
$app_strings['LBL_OPTIONAL'] = 'Необов\'язкове';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Необов\'язкове поле. Задайте особливе значення коду підключення, якщо необхідно';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Обліковий запис вихідної пошти';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Обліковий запис вхідної пошти';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'Обліковий запис системи';
$app_strings['LBL_FROM_SYSTEM'] = 'Надіслати від імені системи';
$app_strings['LBL_SIGNATURE'] = 'Підпис';
$app_strings['LBL_NEW_NOTIFICATION'] = "Маєте {{context.unread}} непрочитаних нових сповіщень";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Completed';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Completed With Failures';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Failed';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Термін до: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Сповіщено: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Швидкі дії';
$app_strings['LBL_RELATIONSHIPS'] = 'Зв’язки';
$app_strings['LBL_SHOW_CC'] = 'Show Cc';
$app_strings['LBL_SHOW_BCC'] = 'Show Bcc';
$app_strings['LBL_CC'] = 'Копія';
$app_strings['LBL_BCC'] = 'Прихована копія';
$app_strings['LNK_NEW_EMAIL'] = 'Написати листа';
$app_strings['LBL_INSERT_TEMPLATE'] = 'Insert Template';
$app_strings['LBL_MISSING_RECORD_DATA'] = 'Missing Record Data';
$app_strings['LBL_MISSING_FIELDS_DATA'] = 'Missing Fields Data';
$app_strings['LBL_WRONG_MODULE_PROVIDED'] = 'Wrong module provided';
$app_strings['LBL_NO_TEMPLATE_ID_PROVIDED'] = 'No template id provided';
$app_strings['LBL_TEMPLATE_NOT_FOUND'] = 'Template not found';
$app_strings['LBL_EMAIL_MODAL_DYNAMIC_TITLE'] = 'New Email{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_EMAIL_MODAL_DRAFT_DYNAMIC_TITLE'] = 'Draft{{fields.name.value|prefix:\' - \'}}';
$app_strings['LBL_CLOSE_EMAIL_MODAL'] = 'Are you sure you wish to discard this Email? (Changes will be lost)';
$app_strings['LBL_RELATED_TO_DYNAMIC'] = '{{fields.parent_type.value|uppercase}}';
$app_strings['LBL_RELATED_TO'] = 'Related To';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_LABEL'] = '{{fields.smtp_from_name}}';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_SUB_LABEL'] = '{{fields.smtp_from_addr}}';
$app_strings['LBL_SMALL'] = 'Small';
$app_strings['LBL_MEDIUM'] = 'Medium';
$app_strings['LBL_NORMAL'] = 'Normal';
$app_strings['LBL_LARGE'] = 'Large';
$app_strings['LBL_HUGE'] = 'Huge';
$app_strings['LBL_DEFAULT'] = 'За замовчуванням';
$app_strings['LBL_APPLY'] = 'Apply';
$app_strings['LBL_INSERT_LINK_URL_DESCRIPTION'] = 'Insert URL or email:';
$app_strings['LBL_INSERT_LINK_PLACEHOLDER'] = 'e.g.: https://www.example.com';

$app_strings['LBL_COLOR_BLACK'] = 'Black';
$app_strings['LBL_COLOR_FIREBRICK'] = 'Firebrick';
$app_strings['LBL_COLOR_RED'] = 'Red';
$app_strings['LBL_COLOR_SALMON'] = 'Salmon';
$app_strings['LBL_COLOR_BLUSH'] = 'Blush';
$app_strings['LBL_COLOR_DARK_RED'] = 'Dark Red';
$app_strings['LBL_COLOR_BROWN'] = 'Brown';
$app_strings['LBL_COLOR_DARK_ORANGE'] = 'Dark Orange';
$app_strings['LBL_COLOR_ORANGE'] = 'Orange';
$app_strings['LBL_COLOR_ANTIQUE_WHITE'] = 'Antique White';
$app_strings['LBL_COLOR_SADDLE_BROWN'] = 'Saddle Brown';
$app_strings['LBL_COLOR_GOLDENROD'] = 'Golden Rod';
$app_strings['LBL_COLOR_GOLD'] = 'Gold';
$app_strings['LBL_COLOR_YELLOW'] = 'Yellow';
$app_strings['LBL_COLOR_LIGHT_YELLOW'] = 'Light Yellow';
$app_strings['LBL_COLOR_DARK_SLATE_GRAY'] = 'Dark Slate Grey';
$app_strings['LBL_COLOR_DARK_GREEN'] = 'Dark Green';
$app_strings['LBL_COLOR_GREEN'] = 'Green';
$app_strings['LBL_COLOR_LIME'] = 'Lime';
$app_strings['LBL_COLOR_HONEYDEW'] = 'Honeydew';
$app_strings['LBL_COLOR_TEAL'] = 'Teal';
$app_strings['LBL_COLOR_TURQUOISE'] = 'Turquoise';
$app_strings['LBL_COLOR_AQUA'] = 'Aqua';
$app_strings['LBL_COLOR_PALE_TURQUOISE'] = 'Pale Turquoise';
$app_strings['LBL_COLOR_AZURE'] = 'Azure';
$app_strings['LBL_COLOR_NAVY_BLUE'] = 'Navy Blue';
$app_strings['LBL_COLOR_MEDIUM_BLUE'] = 'Medium Blue';
$app_strings['LBL_COLOR_BLUE'] = 'Blue';
$app_strings['LBL_COLOR_LIGHT_BLUE'] = 'Light Blue';
$app_strings['LBL_COLOR_ALICE_BLUE'] = 'Alice Blue';
$app_strings['LBL_COLOR_INDIGO'] = 'Indigo';
$app_strings['LBL_COLOR_PATRIARCH_PURPLE'] = 'Patriarch Purple';
$app_strings['LBL_COLOR_VIOLET_PURPLE'] = 'Violet Purple';
$app_strings['LBL_COLOR_PLUM'] = 'Plum';
$app_strings['LBL_COLOR_LAVENDER'] = 'Lavender';
$app_strings['LBL_COLOR_DIM_GRAY'] = 'Dim Gray';
$app_strings['LBL_COLOR_GRAY'] = 'Gray';
$app_strings['LBL_COLOR_DARK_GRAY'] = 'Dark Gray';
$app_strings['LBL_COLOR_LIGHT_GRAY'] = 'Light Gray';
$app_strings['LBL_COLOR_WHITE'] = 'White';

$app_strings['LBL_BOLD'] = 'Bold';
$app_strings['LBL_ITALIC'] = 'Italic';
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'Вставити змінну';
$app_strings['LBL_UNDERLINE'] = 'Underline';
$app_strings['LBL_STRIKETHROUGH'] = 'Strikethrough';
$app_strings['LBL_FONT_FACE'] = 'Font Face';
$app_strings['LBL_TEXT_SIZE'] = 'Text Size';
$app_strings['LBL_TEXT_COLOR'] = 'Text Color';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'Text Highlight';
$app_strings['LBL_LINK'] = 'Link';
$app_strings['LBL_UNORDERED_LIST'] = 'Unordered List';
$app_strings['LBL_ORDERED_LIST'] = 'Ordered List';
$app_strings['LBL_QUOTE'] = 'Пропозиція';
$app_strings['LBL_UNQUOTE'] = 'Unquote';
$app_strings['LBL_ALIGN'] = 'Align';
$app_strings['LBL_ALIGN_LEFT'] = 'Ліворуч';
$app_strings['LBL_ALIGN_CENTER'] = 'Center';
$app_strings['LBL_ALIGN_RIGHT'] = 'Праворуч';
$app_strings['LBL_JUSTIFY'] = 'Justify';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'Text Direction: Left to Right';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'Text Direction: Right to Left';
$app_strings['LBL_CLEAR_FORMATTING'] = 'Clear Formatting';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'Unsubscribe Link';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'Indent Text Left';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'Indent Text Right';

// Day and Time labels
$app_strings['LBL_SUN'] = 'Sunday';
$app_strings['LBL_MON'] = 'Monday';
$app_strings['LBL_TUE'] = 'Tuesday';
$app_strings['LBL_WED'] = 'Wednesday';
$app_strings['LBL_THU'] = 'Thursday';
$app_strings['LBL_FRI'] = 'П\'ятниця';
$app_strings['LBL_SAT'] = 'Saturday';
$app_strings['LBL_ALL'] = 'Every Day';
$app_strings['LBL_EVERY'] = 'Кожні';
$app_strings['LBL_ON_THE'] = 'Раз на';
$app_strings['LBL_RANGE'] = 'до';
$app_strings['LBL_FROM'] = 'з';
$app_strings['LBL_AND'] = 'і';
$app_strings['LBL_MINS'] = 'хв.';
$app_strings['LBL_MINUTES'] = 'хвилин';
$app_strings['LBL_HOUR'] = 'годин';
$app_strings['LBL_HOUR_SING'] = 'година';
$app_strings['LBL_OFTEN'] = 'Так часто, як можливо.';
$app_strings['LBL_MIN_MARK'] = 'на початку хвилини';
$app_strings['LBL_INBOUND_EMAIL'] = 'Вхідні електронні листи';

$app_strings['LBL_LEGEND'] = 'Legend';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'Email Marketing is not Un Scheduled cannot schedule';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'Incorrect record id';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'Test Entries Deleted.';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'Unable to retrieve Email Marketing ID';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'Error Deleting Test Entries. See logs for more info';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'Section key not defined';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'Does a Bounce Email exist?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'Is Outbound Email Connected?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'Налаштування';

$app_strings['LBL_SEND_FROM_QUEUE_DYNAMIC_LABEL'] = '{{ fields.send-from-queue.value }}';
$app_strings['LBL_EMAIL_TO_QUEUE_DYNAMIC_LABEL'] = '{{ fields.email-to-queue.value }}';
$app_strings['LBL_POLL_BOUNCED_CAMPAIGN_DYNAMIC_LABEL'] = '{{ fields.pollMonitoredInboxesForBouncedCampaignEmails.value }}';

$app_strings['LBL_CRON_LINUX_DESC1_DYNAMIC'] = '{{ fields.desc1.value }}';
$app_strings['LBL_CRON_LINUX_DESC2_DYNAMIC'] = '{{ fields.desc2.value }}';
$app_strings['LBL_CRON_LINUX_DESC3_DYNAMIC'] = '{{ fields.desc3.value }}';
$app_strings['LBL_CRON_LINUX_DESC4_DYNAMIC'] = '{{ fields.desc4.value }}';
$app_strings['LBL_CRON_LINUX_DESC5_DYNAMIC'] = '{{ fields.desc5.value }}';
$app_strings['LBL_CRON_LINUX_DESC6_DYNAMIC'] = '{{ fields.desc6.value }}';
$app_strings['LBL_CRON_LINUX_DESC7_DYNAMIC'] = '{{ fields.desc7.value }}';
$app_strings['LBL_CRON_LINUX_DESC8_DYNAMIC'] = '{{ fields.desc8.value }}';

$app_strings['LBL_CRON_WIN_DESC1_DYNAMIC'] = '{{ fields.desc1.value }}';
$app_strings['LBL_CRON_WIN_DESC2_DYNAMIC'] = '{{ fields.desc2.value }}';
$app_strings['LBL_CRON_WIN_DESC3_DYNAMIC'] = '{{ fields.desc3.value }}';
$app_strings['LBL_CRON_WIN_DESC4_DYNAMIC'] = '{{ fields.desc4.value }}';
$app_strings['LBL_CRON_WIN_DESC5_DYNAMIC'] = '{{ fields.desc5.value }}';

$app_strings['LBL_CRON_LAST_RUN'] = 'Last successful run';
$app_strings['LBL_CRON_LAST_USER_TO_RUN'] = 'Last user to run schedulers';
$app_strings['LBL_LAST_RUN_VALUE'] = '{{ fields.lastRun.value }}';
$app_strings['LBL_LAST_USER_RUN_VALUE'] = '{{ fields.user.value }}';
$app_strings['LBL_RUN_USER_INVALID'] = 'This user is not part of `allowed_cron_users` config setting. Therefore the last run was not successful';
$app_strings['LBL_SCHEDULERS_NEVER_RUN'] = 'Schedulers have never been run.';
$app_strings['LBL_MARKETING_ITEMS_PER_RUN'] = 'Campaign Marketing Items Per Run';
$app_strings['LBL_EMAILS_PER_RUN'] = 'Campaign Emails Per Run';
$app_strings['LBL_TRACKERS_ENABLED'] = 'Trackers Enabled';
$app_strings['LBL_TRACKER_LINKS_ENABLED'] = 'Tracker Links Enabled';

$app_strings['LBL_MARKETING_ITEMS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_marketing_items_per_run.value }}';
$app_strings['LBL_EMAILS_PER_RUN_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_per_run.value }}';
$app_strings['LBL_EMAILS_MAX_RETRIES'] = 'Campaign Emails Max Retries';
$app_strings['LBL_EMAILS_MAX_RETRIES_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_max_retries.value }}';
$app_strings['LBL_EMAILS_THRESHOLD'] = 'Campaign Emails Error Threshold Per Batch';
$app_strings['LBL_EMAILS_THRESHOLD_DYNAMIC_LABEL'] = '{{ fields.campaign_emails_threshold.value }}';
$app_strings['LBL_TRACKERS_ENABLED_DYNAMIC_LABEL'] = '{{ fields.trackers_enabled.value }}';
$app_strings['LBL_UNSUBSCRIBE'] = 'Відписатись';
$app_strings['LBL_INACTIVE'] = 'Inactive';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'Charts and Subpanels currently displaying data generated from Test Emails.';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'File storage type not set for field. Unable to upload file.';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'File storage type is not valid for field. Unable to upload file.';
$app_strings['LBL_UPLOAD'] = 'Upload';
$app_strings['LBL_UPLOAD_FAILED'] = 'Upload failed, please try again later';
$app_strings['LBL_UPLOADING'] = 'Uploading';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'Upload from files';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Прикріпити документи';
$app_strings['LBL_FILE_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'Click or drag a file here to upload';
$app_strings['LBL_ATTACHMENTS_FIELD_UPLOAD_BUTTON_DESCRIPTION'] = 'Drag and drop a file here to upload';
$app_strings['LBL_SOME_ATTACHMENTS_FAILED'] = 'Some attachments failed to upload. See logs for more info.';
$app_strings['LBL_UPLOAD_IMAGE'] = 'Upload Image';
$app_strings['LBL_DOWNLOAD_IMAGE'] = 'Download Image';
$app_strings['LBL_PREVIEW_IMAGE'] = 'Preview Image';
$app_strings['LBL_UPLOAD_IMAGE_DESCRIPTION'] = 'Click or drag an image here to upload';
$app_strings['LBL_INVALID_PROCESS_OPTIONS'] = 'Invalid process options. See logs for more info.';
$app_strings['LBL_TEMPORARY'] = 'Temporary';
$app_strings['LBL_MAX_FILE_SIZE_EXCEEDED'] = 'The file exceeds the maximum allowed size.';
$app_strings['LBL_UNSUPPORTED_IMAGE_TYPE'] = 'The image type is not supported.';
$app_strings['LBL_UNSUPPORTED_FILE_TYPE'] = 'The file type is not supported.';
$app_strings['LBL_UNSUPPORTED_IMAGE_FILE_TYPE'] = 'This image type is not supported.';
$app_strings['LBL_MALWARE_DETECTED'] = 'Malware detected in uploaded file. The upload has been rejected.';

$app_strings['LBL_DEFAULT_OUTBOUND_NOT_SET'] = 'Unable to retrieve Default Outbound Email';
$app_strings['LBL_SMTP_UNABLE_TO_CONNECT']='Unable to connect to SMTP server with the current Outbound Email settings.';
$app_strings['LBL_DEFAULT_OUTBOUND_NOT_CONFIGURED'] = 'Outbound Email Account not correctly configured.';

$app_strings['LBL_CRON_UNRECOMMENDED_USER'] = 'You are currently running as root, this is NOT recommended, would you like to continue (y,n)? ';
$app_strings['LBL_UNKNOWN_USER'] = 'Unknown User';

$app_strings['LBL_DRAFTS'] = 'Чернетки';
$app_strings['LBL_DRAFT_ITEM_LAST_MODIFIED'] = '{{fields.date_modified.value}}';
$app_strings['LBL_DRAFT_ITEM_TO_EMPTY'] = 'No Recipient(s)';
$app_strings['LBL_DRAFT_ITEM_TO'] = '{{fields.to_addrs_names.valueList|filter:primary=true:attributeKey=name}}';
$app_strings['LBL_DRAFT_ITEM_TO_ICON'] = '{{fields.to_icon_type.value}}';
$app_strings['LBL_DRAFTS_TOTAL'] = '{{fields.count.value}}';
$app_strings['LBL_DRAFTS_DELETED_SUCCESSFULLY'] = 'Drafts Deleted Successfully.';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'Draft Deleted Successfully.';
$app_strings['LBL_DRAFTS_DELETED_UNSUCCESSFULLY'] = 'Drafts Not Deleted Successfully. See logs for more info.';
$app_strings['LBL_DRAFT_DELETED_UNSUCCESSFULLY'] = 'Draft Not Deleted Successfully. See logs for more info.';
$app_strings['LBL_OPEN_DRAFT'] = 'Open Draft';
$app_strings['LBL_DELETE_DRAFT'] = 'Delete Draft';
$app_strings['LBL_UNABLE_TO_GET_DRAFT_ID'] = 'Unable to retrieve Draft ID.';
$app_strings['LBL_UNABLE_TO_DELETE_DRAFT'] = 'Unable to delete draft.';
$app_strings['LBL_EMAIL_NOT_DRAFT'] = 'Email is no longer a draft.';
$app_strings['LBL_DRAFT_DELETED_SUCCESSFULLY'] = 'Draft Deleted Successfully.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'You cannot delete the latest revision of a document.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Cannot find document to delete revision, no document id provided.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Cannot find docuemnt revision to delete, no record id provided.';
$app_strings['LBL_DELETE_REVISION_CONFIRM'] = 'Are you sure you want to delete this revision?';
$app_strings['LBL_DOCUMENT_NOT_FOUND'] = 'Document not found.';
$app_strings['LBL_EMAIL_ATTACHMENT_DOCUMENT_DELETED'] = 'One or more attached documents have been deleted and cannot be sent.';
$app_strings['LBL_EMAIL_ATTACHMENT_NOT_ACCESSIBLE'] = 'You do not have access to one or more of the attachments, so the email was not sent.';

$app_strings['LBL_DISMISS_INVALID_STATUS'] = 'This record cannot be dismissed while it is still in progress.';
$app_strings['LBL_DISMISS_FAILED'] = 'Failed to dismiss. Please try again.';
$app_strings['LBL_RERUN_NOT_ELIGIBLE'] = 'This record is not eligible for re-run. It may not have completed with failures or re-run may not be supported.';
$app_strings['LBL_RETRY_FAILED_NOT_ELIGIBLE'] = 'This record is not eligible for retry. It may not have completed with failures or retry may not be supported.';
$app_strings['LBL_ASYNC_TASK_UNSUPPORTED_MODULE'] = 'This module does not support async task actions.';
$app_strings['LBL_RERUN_SUCCESS'] = 'Task has been re-queued and will restart from the beginning.';
$app_strings['LBL_RETRY_FAILED_SUCCESS'] = 'Failed items have been re-queued for processing.';

$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_SIBLING_RUNNING'] = 'Cannot run this migration while "Migrate Google Calendar Users Sync" is currently pending / running.';
$app_strings['LBL_MIGRATE_GOOGLE_CALENDAR_SYNC_USERS_SIBLING_RUNNING'] = 'Cannot run this migration while "Migrate Google Calendar Sync" is currently pending / running.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'You cannot delete the latest revision of a document.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Cannot find document to delete revision, no document id provided.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Cannot find docuemnt revision to delete, no record id provided.';

$app_strings['LBL_CANNOT_DELETE_LATEST_REVISION'] = 'You cannot delete the latest revision of a document.';
$app_strings['LBL_NO_DOCUMENT_ID_PROVIDED'] = 'Cannot find document to delete revision, no document id provided.';
$app_strings['LBL_NO_RECORD_ID_PROVIDED'] = 'Cannot find docuemnt revision to delete, no record id provided.';

$app_list_strings['email_import_timeframe_start_dom'] = [
    '-1 year' => '1 Year',
    '-6 months' => '6 Months',
    '-3 months' => '3 Months',
    '-30 days' => '30 Days',
    '-15 days' => '15 Days',
    '-5 days' => '5 Days',
    '-1 days' => '1 Day',
    '0 days' => '0 Days',
];

$app_strings['LBL_NOT_AUTHORIZED'] = 'Not authorized';

$app_strings['LBL_AUTOFILL_MISSING_RELATE_MODULE'] = 'Autofill failed: related module is not configured.';
$app_strings['LBL_AUTOFILL_MISSING_RELATE_ID'] = 'Autofill failed: no related record selected.';
$app_strings['LBL_AUTOFILL_MISSING_UPDATE_FIELDS'] = 'Autofill failed: no fields configured for update.';

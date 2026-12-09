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
    'language_pack_name' => 'Русский (Russian) - ru_RU',
    'moduleList' => array(
        'Home' => 'Главная',
        'ResourceCalendar' => 'Диаграмма ресурсов',
        'Contacts' => 'Контакты',
        'Accounts' => 'Контрагенты',
        'Alerts' => 'Уведомления',
        'Opportunities' => 'Сделки',
        'Cases' => 'Обращения',
        'Notes' => 'Описание',
        'Calls' => 'Звонки',
        'TemplateSectionLine' => 'Фрагменты шаблонов',
        'Calls_Reschedule' => 'Отложенные звонки',
        'Emails' => 'E-mail',
        'EAPM' => 'Внешние учётные записи (EAPM)',
        'Meetings' => 'Встречи',
        'Tasks' => 'Задачи',
        'Calendar' => 'Календарь',
        'Leads' => 'Предварит. контакты',
        'Currencies' => 'Валюта',
        'Activities' => 'Мероприятия',
        'Bugs' => 'Ошибки',
        'Feeds' => 'RSS-ленты',
        'iFrames' => 'Мои сайты',
        'TimePeriods' => 'Периоды времени',
        'ContractTypes' => 'Типы контрактов',
        'Schedulers' => 'Планировщик',
        'Project' => 'Проекты',
        'ProjectTask' => 'Проектные задачи',
        'Campaigns' => 'Маркет. кампании',
        'CampaignLog' => 'Журнал маркет. кампании',
        'Documents' => 'Documents',
        'DocumentRevisions' => 'История',
        'Connectors' => 'Подключения',
        'Roles' => 'Роли',
        'Notifications' => 'Уведомления',
        'Sync' => 'Синхронизация',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'Пользователи',
        'Employees' => 'Сотрудники',
        'Administration' => 'Администрирование',
        'ACLRoles' => 'Роли',
        'InboundEmail' => 'Учётные записи исходящей почты',
        'Releases' => 'Версии',
        'Prospects' => 'Адресаты',
        'Queues' => 'Очереди',
        'EmailMarketing' => 'Рассылки E-mail',
        'EmailTemplates' => 'Шаблоны эл. почты',
        'ProspectLists' => 'Цели - списки',
        'SavedSearch' => 'Настройка отображения результатов фильтрации',
        'UpgradeWizard' => 'Мастер обновления',
        'Trackers' => 'Трекеры',
        'TrackerSessions' => 'Сессии трекера',
        'TrackerQueries' => 'Запросы трекера',
        'FAQ' => 'FAQ',
        'Newsletters' => 'Бюллетени',
        'SugarFeed' => 'Лента событий',
        'SugarFavorites' => 'Избранное',

        'OAuthKeys' => 'Клиентские ключи OAuth',
        'OAuthTokens' => 'OAuth-токены',
        'OAuth2Clients' => 'Клиенты OAuth',
        'OAuth2Tokens' => 'OAuth-токены',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Главная',
        'Dashboard' => 'Диаграммы',
        'Contacts' => 'Контакт',
        'Accounts' => 'Контрагент',
        'Opportunities' => 'Сделка',
        'Cases' => 'Обращение',
        'Notes' => 'Заметка',
        'Calls' => 'Звонок',
        'Emails' => 'Отправить E-mail',
        'EmailTemplates' => 'Шаблон E-mail',
        'Meetings' => 'Встреча',
        'Tasks' => 'Задача',
        'Calendar' => 'Calendar',
        'Leads' => 'Предварит. контакт',
        'Activities' => 'Мероприятие',
        'History' => 'История',
        'Bugs' => 'Ошибка',
        'KBDocuments' => 'База знаний',
        'Feeds' => 'RSS',
        'iFrames' => 'My Sites',
        'TimePeriods' => 'Периоды времени',
        'Project' => 'Проект',
        'ProjectTask' => 'Проектная задача',
        'Prospects' => 'Адресат',
        'Campaigns' => 'Маркет. кампания',
        'Documents' => 'Документ',
        'Sync' => 'Синхронизация',
        'Users' => 'Пользователь',
        'SugarFavorites' => 'Избранное',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Да',
        '2' => 'Нет',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Аналитик',
        'Competitor' => 'Конкурент',
        'Customer' => 'Клиент',
        'Integrator' => 'Интегратор',
        'Investor' => 'Инвестор',
        'Partner' => 'Партнёр',
        'Press' => 'Пресса',
        'Prospect' => 'Потенциальный клиент',
        'Reseller' => 'Реселлер',
        'Other' => 'Другое',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'Одежда',
        'Banking' => 'Банковское дело',
        'Biotechnology' => 'Биотехнологии',
        'Chemicals' => 'Химическая промышленность',
        'Communications' => 'Связь',
        'Construction' => 'Строительство',
        'Consulting' => 'Консалтинг',
        'Education' => 'Образование',
        'Electronics' => 'Электроника',
        'Energy' => 'Энергетика',
        'Engineering' => 'Инженерия',
        'Entertainment' => 'Развлечения',
        'Environmental' => 'Экология',
        'Finance' => 'Финансы',
        'Government' => 'Правительство',
        'Healthcare' => 'Здравоохранение',
        'Hospitality' => 'Гостиничное дело',
        'Insurance' => 'Страхование',
        'Machinery' => 'Машиностроение',
        'Manufacturing' => 'Производство',
        'Media' => 'Медиа',
        'Not For Profit' => 'Неприбыльные',
        'Recreation' => 'Отдых',
        'Retail' => 'Торговля',
        'Shipping' => 'Доставка',
        'Technology' => 'Технологии',
        'Telecommunications' => 'Телекоммуникации',
        'Transportation' => 'Транспорт',
        'Utilities' => 'Коммунальные услуги',
        'Other' => 'Другое',
    ),
    'lead_source_default_key' => 'Self Generated',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Холодный прозвон',
        'Existing Customer' => 'Существующий клиент',
        'Self Generated' => 'Self Generated',
        'Employee' => 'Сотрудник',
        'Partner' => 'Партнёр',
        'Public Relations' => 'PR-деятельность',
        'Direct Mail' => 'Прямая рассылка',
        'Conference' => 'Конференция',
        'Trade Show' => 'Спец.выставка',
        'Web Site' => 'Веб-сайт',
        'Word of mouth' => 'Разговор',
        'Email' => 'E-mail',
        'Campaign' => 'Промоакция',
        'Other' => 'Другое',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Existing Business',
        'New Business' => 'New Business',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Доход',
        'Investment' => 'Инвестиции',
        'Expected_Revenue' => 'Ожидаемый доход',
        'Budget' => 'Бюджет',

    ),
    'subpanel_pagination_type' => [
        'pagination' => 'Постраничный вывод',
        'load-more' => 'Загрузить ещё'
    ],
    'listview_pagination_type' => [
        'pagination' => 'Постраничный вывод',
        'load-more' => 'Загрузить ещё'
    ],
    'record_modal_pagination_type' => [
        'pagination' => 'Постраничный вывод',
        'load-more' => 'Загрузить ещё'
    ],
    //Note:  do not translate opportunity_relationship_type_default_key
//       it is the key for the default opportunity_relationship_type_dom value
    'opportunity_relationship_type_default_key' => 'Ответственный за основные решения',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Ответственный за основные решения',
        'Business Decision Maker' => 'Ответственный за бизнес-решения',
        'Business Evaluator' => 'Бизнес-оценщик',
        'Technical Decision Maker' => 'Ответственный за тех. решения',
        'Technical Evaluator' => 'Технический оценщик',
        'Executive Sponsor' => 'Генеральный спонсор',
        'Influencer' => 'Влияющий',
        'Other' => 'Другое',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Primary Contact',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Primary Contact',
        'Alternate Contact' => 'Альтернативный контакт',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'Нетто 15',
        'Net 30' => 'Нетто 30',
    ),
    'sales_stage_default_key' => 'Prospecting',
    'sales_stage_dom' => array(
        'Prospecting' => 'Prospecting',
        'Qualification' => 'Оценка',
        'Needs Analysis' => 'Анализ потребностей',
        'Value Proposition' => 'Предложение ценности',
        'Id. Decision Makers' => 'Выявление лиц принимающих решения',
        'Perception Analysis' => 'Анализ реакции',
        'Proposal/Price Quote' => 'Ком. предложение /Выставление счёта',
        'Negotiation/Review' => 'Согласование /Пересмотр',
        'Closed Won' => 'Закрыто с успехом /Товар отгружен',
        'Closed Lost' => 'Закрыто с потерями /Товар возвращён',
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
        'Meeting' => 'Встреча',
        'Task' => 'Задача',
        'Email' => 'E-mail',
        'Note' => 'Note',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'Г-н.',
        'Ms.' => 'Г-жа.',
        'Mrs.' => 'тов.',
        'Miss' => 'Мисс',
        'Dr.' => 'Гн.',
        'Prof.' => 'проф.',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Pretty URL (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => 'за 1 минуту',
        300 => 'за 5 минут',
        600 => 'за 10 минут',
        900 => 'за 15 минут',
        1800 => 'за 30 минут',
        3600 => 'за 1 час',
        7200 => 'за 2 часа',
        10800 => 'за 3 часа',
        18000 => 'за 5 часов',
        86400 => 'за 1 день',
    ),

    // snooze for alerts
    'snooze_alert_timer' => array(
        60 => 'Отложить на 1 минуту',
        300 => 'Отложить на 5 минут',
        600 => 'Отложить на 10 минут',
        900 => 'Отложить на 15 минут',
        1800 => 'Отложить на 30 минут',
        3600 => 'Отложить на 1 час',
        7200 => 'Отложить на 2 часа',
        10800 => 'Отложить на 3 часа',
        18000 => 'Отложить на 5 часов',
        86400 => 'Отложить на 1 день',
    ),

    'snooze_alert_timer_simple' => array(
        60 => '1 мин',
        300 => '5 мин',
        600 => '10 мин',
        900 => '15 мин',
        1800 => '30 мин',
        3600 => '1 hour',
        7200 => '2 hours',
        10800 => '3 hours',
        18000 => '5 часов',
        86400 => '1 day',
    ),

    'task_priority_default' => 'Medium',
    'task_priority_dom' => array(
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'task_status_default' => 'Проект',
    'task_status_dom' => array(
        'Not Started' => 'Проект',
        'In Progress' => 'В процессе...',
        'Completed' => 'Завершена',
        'Pending Input' => 'Ожидание решения',
        'Deferred' => 'Отложена',
    ),
    'meeting_status_default' => 'Planned',
    'meeting_status_dom' => array(
        'Planned' => 'Planned',
        'Held' => 'Состоялась',
        'Not Held' => 'Не состоялась',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'WebEx',
    ),
    'meeting_type_dom' => array(
        'Other' => 'Другое',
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
        'Inbound' => 'Входящий',
        'Outbound' => 'Outbound',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'Новый',
        'Assigned' => 'Назначенный',
        'In Process' => 'Выполняется..',
        'Converted' => 'Преобразован',
        'Recycled' => 'Повторный',
        'Dead' => '"Мёртвый"',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'High',
        'P2' => 'Medium',
        'P3' => 'Low',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Обычный пользователь',
        'Administrator' => 'Администратор',
    ),
    'user_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Не активна',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'Код из эл. письма',
    ),
    'employee_status_dom' => array(
        'Active' => 'Active',
        'Terminated' => 'Уволен',
        'Leave of Absence' => 'В отпуске',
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
        'Not Started' => 'Проект',
        'In Progress' => 'В процессе исполнения',
        'Completed' => 'Completed',
        'Pending Input' => 'Ожидание решения',
        'Deferred' => 'Deferred',
    ),
    'project_task_utilization_options' => array(
        '0' => 'Нет установленных пакетов',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Черновик',
        'In Review' => 'На рассмотрении',
        'Underway' => 'Реализуется',
        'On_Hold' => 'Приостановлен',
        'Completed' => 'Completed',
    ),
    'project_status_default' => 'Черновик',

    'project_duration_units_dom' => array(
        'Days' => 'дней',
        'Hours' => 'часов',
    ),

    'activity_status_type_dom' => array(
        '' => '--не выбрано--',
        'active' => 'Active',
        'inactive' => 'Неактивен',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Контрагенты',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Контрагент',
        'Opportunities' => 'Сделка',
        'Cases' => 'Обращение',
        'Leads' => 'Предварит. контакт',
        'Contacts' => 'Контакт', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Bug',
        'Project' => 'Проект',

        'Prospects' => 'Адресат',
        'ProjectTask' => 'Project Task',

        'Tasks' => 'Задача',

        'AOS_Contracts' => 'Договор',
        'AOS_Invoices' => 'Счёт',
        'AOS_Quotes' => 'Предложение',
        'AOS_Products' => 'Продукция',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Контрагент',
        'Contacts' => 'Контакт',
        'Opportunities' => 'Сделка',
        'Campaigns' => 'Промоакция',
        'Tasks' => 'Задача',
        'Emails' => 'E-mail',

        'Bugs' => 'Bug',
        'Project' => 'Проект',
        'ProjectTask' => 'Project Task',
        'Prospects' => 'Адресат',
        'Cases' => 'Обращение',
        'Leads' => 'Предварит. контакт',

        'Meetings' => 'Встреча',
        'Calls' => 'Call',

        'AOS_Contracts' => 'Договор',
        'AOS_Invoices' => 'Счёт',
        'AOS_Quotes' => 'Предложение',
        'AOS_Products' => 'Продукция',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Контрагент',
        'Contacts' => 'Контакт',
        'Tasks' => 'Задача',
        'Opportunities' => 'Сделка',

        'Bugs' => 'Bug',
        'Cases' => 'Обращение',
        'Leads' => 'Предварит. контакт',

        'Project' => 'Проект',
        'ProjectTask' => 'Project Task',

        'Prospects' => 'Адресат',

        'AOS_Contracts' => 'Договор',
        'AOS_Invoices' => 'Счёт',
        'AOS_Quotes' => 'Предложение',
        'AOS_Products' => 'Продукция',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Предложения',
        'AOS_Invoices' => 'Счета',
        'AOS_Contracts' => 'Договоры',
    ),
    'issue_priority_default_key' => 'Medium',
    'issue_priority_dom' => array(
        'Urgent' => 'Неотложный',
        'High' => 'High',
        'Medium' => 'Medium',
        'Low' => 'Low',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Принято',
        'Duplicate' => 'Дублировать',
        'Closed' => 'Закрыто',
        'Out of Date' => 'Out of Date',
        'Invalid' => 'Недействительно',
    ),

    'issue_status_default_key' => 'Новый',
    'issue_status_dom' => array(
        'New' => 'Новый',
        'Assigned' => 'Назначенный',
        'Closed' => 'Закрыто',
        'Pending' => 'Ожидание решения',
        'Rejected' => 'Отклонённое',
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
        'Accepted' => 'Принято',
        'Duplicate' => 'Дублировать',
        'Fixed' => 'Исправлено',
        'Out of Date' => 'Out of Date',
        'Invalid' => 'Недействительно',
        'Later' => 'Отложено',
    ),
    'bug_status_default_key' => 'Новый',
    'bug_status_dom' => array(
        'New' => 'Новый',
        'Assigned' => 'Назначенный',
        'Closed' => 'Закрыто',
        'Pending' => 'Ожидание решения',
        'Rejected' => 'Отклонённое',
    ),
    'bug_type_default_key' => 'Bug',
    'bug_type_dom' => array(
        'Defect' => 'Ошибка',
        'Feature' => 'Особенность',
    ),
    'case_type_dom' => array(
        'Administration' => 'Администрирование',
        'Product' => 'Продукция',
        'User' => 'Пользователь',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Внутренний',
        'Forum' => 'Форум',
        'Web' => 'Веб',
        'InboundEmail' => 'E-mail',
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
        'Accounts' => 'Контрагенты',
        'Activities' => 'Мероприятия',
        'Bugs' => 'Ошибки',
        'Calendar' => 'Calendar',
        'Calls' => 'Звонки',
        'Campaigns' => 'Маркет. кампании',
        'Cases' => 'Обращения',
        'Contacts' => 'Контакты',
        'Currencies' => 'Currencies',
        'Dashboard' => 'Dashboard',
        'Documents' => 'Documents',
        'Emails' => 'E-mail',
        'Feeds' => 'RSS-ленты',
        'Forecasts' => 'Прогнозы',
        'Help' => 'Помощь',
        'Home' => 'Главная',
        'Leads' => 'Предварит. контакты',
        'Meetings' => 'Встречи',
        'Notes' => 'Заметки',
        'Opportunities' => 'Сделки',
        'Outlook Plugin' => 'Outlook-плагин',
        'Projects' => 'Проекты',
        'Quotes' => 'Предложения',
        'Releases' => 'Releases',
        'RSS' => 'RSS',
        'Studio' => 'Студия',
        'Upgrade' => 'Обновление',
        'Users' => 'Пользователи',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Планируется',
        'Active' => 'Active',
        'Inactive' => 'Неактивен',
        'Complete' => 'Готово',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Продажи по телефону',
        'Mail' => 'Почтовая рассылка',
        'Email' => 'Рассылка E-mail',
        'Print' => 'Печатать...',
        'Web' => 'Web',
        'Radio' => 'Радио',
        'Television' => 'Телевидение',
        'NewsLetter' => 'Информационный бюллетень',
        'Survey' => 'Опрос',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Неделям',
        'Monthly' => 'Месяцам',
        'Quarterly' => 'Кварталам',
        'Annually' => 'Ежегодно',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => 'Январь',
        '2' => 'Февраль',
        '3' => 'Март',
        '4' => 'Апрель',
        '5' => 'Май',
        '6' => 'Июнь',
        '7' => 'Июль',
        '8' => 'Август',
        '9' => 'Сентябрь',
        '10' => 'Октябрь',
        '11' => 'Ноябрь',
        '12' => 'Декабрь',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => 'Янв',
        '2' => 'Фев',
        '3' => 'Мар',
        '4' => 'Апр',
        '5' => 'Май',
        '6' => 'Июн',
        '7' => 'Июл',
        '8' => 'Авг',
        '9' => 'Сен',
        '10' => 'Окт',
        '11' => 'Ноя',
        '12' => 'Дек',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Воскресенье',
        '2' => 'Понедельник',
        '3' => 'Вторник',
        '4' => 'Среда',
        '5' => 'Четверг',
        '6' => 'Пятница',
        '7' => 'Суббота',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Вс',
        '2' => 'Пн',
        '3' => 'Вт',
        '4' => 'Ср',
        '5' => 'Чт',
        '6' => 'Пт',
        '7' => 'Сб',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'AM',
        'pm' => 'PM',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'Дня',
        'PM' => 'Вечера',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Персональная',
        'group' => 'Группировка',
        'bounce' => 'Отказ',
    ],

    'dom_inbound_email_auth_types' => [
        'basic' => 'Базовая авторизация',
        'oauth' => 'OAuth',
    ],

    'dom_outbound_email_auth_types' => [
        'no_auth' => 'No Auth',
        'basic' => 'Базовая авторизация',
        'oauth' => 'OAuth',
    ],

    'dom_external_oauth_connection_types' => [
        'personal' => 'Персональная',
        'group' => 'Групповая',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Персональная',
        'group' => 'Групповая',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Ожидание решения',
        'running' => 'Running',
        'failed' => 'Неудачно',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Completed'
    ],

    'dom_processes_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Ожидание решения',
        'running' => 'Running',
        'failed' => 'Неудачно',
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
        'user' => 'Персональная',
        'group' => 'Групповая',
        'system' => 'Система',
        'system-override' => 'System Override',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Active',
        'Inactive' => 'Неактивен',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Поиск по нескольким словам',
      'single' => 'Поиск по одному слову',
    ],

    'dom_email_types' => array(
        'out' => 'Отправлено',
        'archived' => 'Архив',
        'draft' => 'Черновик',
        'inbound' => 'Inbound',
        'campaign' => 'Промоакция',
    ),
    'dom_email_status' => array(
        'archived' => 'Архив',
        'closed' => 'Закрыто',
        'draft' => 'Черновик',
        'read' => 'Прочитано',
        'replied' => 'Дан ответ',
        'sent' => 'Sent',
        'send_error' => 'Ошибка отправки',
        'unread' => 'Не прочитано',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Архив',
    ),

    'dom_email_server_type' => array(
        '' => '--не выбрано--',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => 'Нет',
        'createcase' => 'Создать обращение',
        'bounce' => 'Обработка возврата',
    ),
    'dom_email_distribution' => array(
        '' => '--не выбрано--',
        'direct' => 'Прямое назначение',
        'roundRobin' => 'В цикле',
        'leastBusy' => 'Наименее занятой',
    ),
    'dom_email_errors' => array(
        1 => 'Выберите только одного пользователя, когда назначаете элементы напрямую.',
        2 => 'Вы можете привязать только выделенные элементы.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Да',
        'bool_false' => 'Нет',
    ),
    'dom_int_bool' => array(
        1 => 'Да',
        0 => 'Нет',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Да',
        '0' => 'Нет',
    ),
    'dom_switch_bool' => array(
        'on' => 'Да',
        'off' => 'Нет',
        '' => 'Нет',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'Почтовый клиент SuiteCRM',
        'mailto' => 'Внешний почтовый клиент',
    ),

    'dom_editor_type' => array(
        'none' => 'Прямой HTML',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Формат по умолчанию',
        'html' => 'HTML-сообщение',
        'plain' => 'Текстовое сообщение',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Время запуска прошло, не выполняем.',
        'ready' => 'Готово',
        'in progress' => 'В процессе исполнения',
        'failed' => 'Неудачно',
        'completed' => 'Completed',
        'no curl' => 'Не запускалось: cURL не доступен',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Неактивен',
    ),

    'scheduler_period_dom' => array(
        'min' => 'минут',
        'hour' => 'Часов',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Маркетинг',
        'Knowledege Base' => 'Knowledge Base',
        'Sales' => 'Продажи',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Архив',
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
        'Draft' => 'Черновик',
        'FAQ' => 'FAQ',
        'Expired' => 'Expired',
        'Under Review' => 'Under Review',
        'Pending' => 'Ожидание решения',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Слияние',
        'eula' => 'Пользовательское соглашение (EULA)',
        'nda' => 'Соглашение о неразглашении (NDA)',
        'license' => 'Лицензионное соглашение',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Принять',
        'decline' => 'Отклонить',
        'tentative' => 'Под вопросом',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Принято',
        'decline' => 'Отклонено',
        'tentative' => 'Tentative',
        'none' => 'Нет',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => '--не выбрано--',
        'Daily' => 'Ежедневно',
        'Weekly' => 'Еженедельно',
        'Monthly' => 'Ежемесячно',
        'Yearly' => 'Ежегодно',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'дней',
        'Weekly' => 'недель',
        'Monthly' => 'месяцев',
        'Yearly' => 'лет',
    ),

    'duration_dom' => array(
        '' => '--не выбрано--',
        '900' => '15 минут',
        '1800' => '30 минут',
        '2700' => '45 минут',
        '3600' => '1 час',
        '5400' => '1.5 часа',
        '7200' => '2 часа',
        '10800' => '3 часа',
        '21600' => '6 часов',
        '86400' => '1 день',
        '172800' => '2 дня',
        '259200' => '3 дня',
        '604800' => '1 неделя',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'По умолчанию',
        'seed' => 'Начальный',
        'exempt_domain' => 'Исключение - по домену',
        'exempt_address' => 'Исключение - по email-адресу',
        'exempt' => 'Исключение - по ID',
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
        'draft' => 'Черновик',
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
        'not_started' => 'Проект',
        'in_progress' => 'В процессе исполнения',
        'finished' => 'Finished',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legacy',
        'marketing' => 'Маркетинг',
        'survey' => 'Опрос',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'Ошибки - другое',
        'invalid email' => 'Ошибки - неверный адрес',
        'link' => 'Адресаты, перешедшие по ссылкам в полученном сообщении',
        'viewed' => 'Просмотренные сообщения',
        'removed' => 'Адресаты, отписавшиеся от рассылки',
        'lead' => 'Созданные предварительные контакты',
        'contact' => 'Созданные контакты',
        'blocked' => 'Заблокированные адресаты',
        'Survey' => 'Заполнить анкету',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Контакты',
        'Users' => 'Пользователи',
        'Prospects' => 'Адресаты',
        'Leads' => 'Предварит. контакты',
        'Accounts' => 'Контрагенты',
    ),
    'merge_operators_dom' => array(
        'like' => 'Содержит',
        'exact' => 'Точное соответствие',
        'start' => 'Начинается с',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Да',
        'false' => 'Нет',
        'required' => 'Требуется',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Заблокирован',
        1 => 'Доступен',
        2 => 'Фильтры',
        3 => 'Выбранный фильтр по умолчанию',
        4 => 'Only filter',
    ),

    'projects_priority_options' => array(
        'high' => 'High',
        'medium' => 'Medium',
        'low' => 'Low',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Проект',
        'inprogress' => 'В процессе исполнения',
        'completed' => 'Completed',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Показать легенду',
        'collapselegend' => 'Свернуть легенду',
        'clickfordrilldown' => 'Нажмите для просмотра деталей',
        'detailview' => 'Подробно...',
        'piechart' => 'Круговая диаграмма',
        'groupchart' => 'Группа диаграммы',
        'stackedchart' => 'Диаграмма с накоплением',
        'barchart' => 'Гистограмма',
        'horizontalbarchart' => 'Горизонтальная гистограмма',
        'linechart' => 'Линейная диаграмма',
        'noData' => 'Данные отсутствуют',
        'print' => 'Печатать...',
        'pieWedgeName' => 'секции',
    ),
    'release_status_dom' => array(
        'Active' => 'Active',
        'Inactive' => 'Неактивен',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Одинарная кавычка (&#39;)',
        '"' => 'Двойная кавычка (&#34;)',
        '' => '--не выбрано--',
        'other' => 'Другое:',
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
        '_blank' => 'Новой странице',
        '_self' => 'Текущей странице',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Не обновлять',
        '30' => 'Каждые 30 секунд',
        '60' => 'Каждую минуту',
        '180' => 'Каждые 3 минуты',
        '300' => 'Каждые 5 минут',
        '600' => 'Каждые 10 минут',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Никогда',
        '30' => 'Every 30 seconds',
        '60' => 'Every 1 minute',
        '180' => 'Every 3 minutes',
        '300' => 'Every 5 minutes',
        '600' => 'Every 10 minutes',
    ),
    'date_range_search_dom' => array(
        '=' => 'Равно',
        'not_equal' => 'Не равно',
        'greater_than' => 'после',
        'less_than' => 'До',
        'last_7_days' => 'Прошедшие 7 дней',
        'next_7_days' => 'Следующие 7 дней',
        'last_30_days' => 'Прошедшие 30 дней',
        'next_30_days' => 'Следующие 30 дней',
        'last_month' => 'Прошлый месяц',
        'this_month' => 'Этот месяц',
        'next_month' => 'Следующий месяц',
        'last_year' => 'Прошлый год',
        'this_year' => 'Этот год',
        'next_year' => 'Следующий год',
        'between' => 'Между',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Equals',
        'not_equal' => 'Не равно',
        'greater_than' => 'Больше',
        'greater_than_equals' => 'Больше или равно',
        'less_than' => 'Меньше',
        'less_than_equals' => 'Меньше или равно',
        'between' => 'Is Between',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Копировать',
        'move' => 'Перемещать',
        'donothing' => 'Оставить "как есть"',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Результат',
    'ERR_SEARCH_INVALID_QUERY' => 'Во время выполнения поиска произошла ошибка. Синтаксис запроса может быть недопустимым.',
    'ERR_SEARCH_NO_RESULTS' => 'Нет результатов совпадений с условиями поиска. Попробуйте расширить свой поиск.',
    'LBL_SEARCH_PERFORMED_IN' => 'Поиск выполняется в',
    'LBL_EMAIL_CODE' => 'Код из эл. письма:',
    'LBL_SEND' => 'Отправить',
    'LBL_SEND_BUTTON_TITLE' => 'Отправить',
    'LBL_LOGOUT' => 'Выход',
    'LBL_LOGOUT_SUCCESS' => 'Выход выполнен успешно',
    'LBL_LOGGED_OUT_MESSAGE' => 'Вы вышли из системы',
    'LBL_LOGIN_AGAIN' => 'Войти снова ',
    'LBL_TOUR_NEXT' => 'Вперёд',
    'LBL_TOUR_SKIP' => 'Пропустить',
    'LBL_TOUR_BACK' => 'Назад',
    'LBL_TOUR_TAKE_TOUR' => 'Начать знакомство с системой',
    'LBL_MOREDETAIL' => 'Подробнее', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Редактирование в тексте', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'Отображать', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Фильтр', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Добавить', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Добавить адрес эл. почты', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Скрыть/Отобразить', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Удаление', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Очистить', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'Визитная карточка (vCard)', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Удалить', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Удалить адрес эл. почты', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Отказаться',
    'LBL_ID_FF_INVALID' => 'Сделать недействительными',
    'LBL_ADD' => 'Добавить', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Логотип', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Подключения',
    'LBL_CLOSEINLINE' => 'Закрытие',
    'LBL_VIEWINLINE' => 'Отображать',
    'LBL_INFOINLINE' => 'Детали',
    'LBL_PRINT' => 'Печатать...',
    'LBL_HELP' => 'Help',
    'LBL_ID_FF_SELECT' => 'Обзор',
    'DEFAULT' => 'ОСНОВНОЙ',
    'LBL_SORT' => 'Сортировка',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'Включить SSL/TLS?',
    'LBL_NO_ACTION' => 'Нет никаких действий для этого имени: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Нет доступных действий.',
    'LBL_NO_DATA' => 'Данные отсутствуют',

    'LBL_ROUTING_FLAGGED' => 'установленный флаг',
    'LBL_ROUTING_TO' => 'по',
    'LBL_ROUTING_TO_ADDRESS' => 'адрес',
    'LBL_ROUTING_WITH_TEMPLATE' => 'с помощью шаблона',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'Поля с адресными и телефонными данными текущего контрагента уже содержат значения. Для перезаписи  существующих данных данными выбранного контрагента нажмите кнопку "OK". Для сохранения текущих значений нажмите кнопку "Отмена".',
    'LBL_DROP_HERE' => '[Переместить сюда]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Установить параметры Gmail&#153;',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Название',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Параметры сервера исходящей почты',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'Пароль',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP-порт',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'Сервер исходящей почты',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP-логин',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Стандартная',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Внимание: отсутствует логин и пароль для сервера исходящей почты.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Пожалуйста, установите внешнее соединение OAuth.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Внимание: Пароль не был установлен.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Предупреждение: Отсутствуют учетные данные',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Настройте учётные записи электронной почты для просмотра входящих писем.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Укажите настройки SMTP-сервера, который будет использоваться для отправки исходящей почты.',
    'ERR_TIMEOUT' => "Forced failure on timeout",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Готово',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Очистить',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'Кому:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Копия:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Скрытая копия:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'Кому/Копия/Скрытая копия',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'E-mail',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Фильтр',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Название',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Адреса не обнаружены',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Сохранить и добавить в адресную книгу',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Выбор получателей',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Адресная книга',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Внимание! Удаляемые настройки сервера исходящей почты связаны с существующей учётной записью. Все равно продолжить?',
    'LBL_EMAIL_ADDRESSES' => 'Адрес электронной почты',
    'LBL_EMAIL' => 'Отправить E-mail',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'Адрес электронной почты',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'Вы подтвердили, что ваш адрес электронной почты был выбран: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Невозможно подтвердить адрес электронной почты',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'Импорт в SuiteCRM',
    'LBL_EMAIL_ASSIGNMENT' => 'Назначение',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Добавить вложение',
    'LBL_EMAIL_ATTACHMENT' => 'Attach',
    'LBL_EMAIL_ATTACHMENTS' => 'Вложения',
    'LBL_EMAIL_ATTACHMENTS2' => 'Добавить документы SuiteCRM',
    'LBL_EMAIL_ATTACHMENTS3' => 'Вложения шаблона',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Файл',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Документ',
    'LBL_EMAIL_BCC' => 'Скрытая',
    'LBL_EMAIL_CANCEL' => 'Отмена',
    'LBL_EMAIL_CC' => 'Копия',
    'LBL_EMAIL_CHARSET' => 'Кодировка',
    'LBL_EMAIL_CHECK' => 'Проверить почту',
    'LBL_EMAIL_CHECKING_NEW' => 'Проверка новых E-mail',
    'LBL_EMAIL_CHECKING_DESC' => 'Пожалуйста, подождите...<br><br>Если это первая проверка почтовой учётной записи, то она может занять некоторое время.',
    'LBL_EMAIL_CLOSE' => 'Закрытие',
    'LBL_EMAIL_COFFEE_BREAK' => 'Обработка почтовых ящиков большого объёма занимает значительное время. Пожалуйста, подождите.',

    'LBL_EMAIL_COMPOSE' => 'E-mail',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Письмо не содержит получателей.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Тело письма пустое. Все равно отправить?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Не указана тема письма. Все равно отправить?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(без темы)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'Пожалуйста, введите правильный почтовый адрес в поля КОМУ, КОПИЯ и СКРЫТАЯ КОПИЯ',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Закрыть E-mail без сохранения изменений?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Вы действительно хотите удалить эту подпись?',

    'LBL_EMAIL_SENT_SUCCESS' => 'Емайл отправлен',

    'LBL_EMAIL_CREATE_NEW' => '--Создать поверх сохранения--',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Мультивыбор',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Пусто',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Отправлено',
    'LBL_EMAIL_DATE_TODAY' => 'Сегодня',
    'LBL_EMAIL_DELETE' => 'Удалить',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Удалить выбранные сообщения?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Письма успешно удалены.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Удаление сообщения',
    'LBL_EMAIL_DETAILS' => 'Подробности',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => 'При работе с Контактами будет использоваться только основной адрес.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Очистка корзины',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Удаление сервера исходящей почты',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Очистка почтового кэша',
    'LBL_EMAIL_EMPTY_MSG' => 'Писем нет.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Нет адресов эл. почты.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Название папки должно быть уникальным и непустым. Исправьте ошибку и попробуйте ещё раз.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Невозможно удалить папку. Папка или её подпапки содержат письма или имеют связанный с ними почтовый ящик.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Невозможно определить означенную папку. Попробуйте ещё раз.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Пожалуйста, проверьте параметры.',
    'LBL_EMAIL_ERROR_DESC' => 'Обнаружены ошибки: ',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'У Вас нет доступа к данной странице. Свяжитесь с вашим системным администратором для получения соответствующих прав.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'Названия папок должны быть уникальными.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Пожалуйста, укажите критерий поиска.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Произошла ошибка',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Сообщение удалено с сервера',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Сообщение было удалено с сервера или перемещено в другую папку',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Нет возможности соединиться с почтовым сервером. Свяжитесь с администратором для устранения проблемы.',
    'LBL_EMAIL_ERROR_MOVE' => 'Перемещение писем между серверами и/или учётными записями в настоящее время не поддерживается.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Ошибка перемещения',
    'LBL_EMAIL_ERROR_NAME' => 'Необходимо ввести название.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Необходимо ввести адрес отправителя в правильном формате.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Пожалуйста, укажите файл.',
    'LBL_EMAIL_ERROR_SERVER' => 'Необходимо указать адрес почтового сервера.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Учётная запись, возможно, не сохранена.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Ошибка соединения с почтовым сервером.',
    'LBL_EMAIL_ERROR_USER' => 'Необходимо ввести логин.',
    'LBL_EMAIL_ERROR_PORT' => 'Необходимо указать порт почтового сервера.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'Необходимо указать протокол почтового сервера.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Необходимо указать проверяемую папку.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Необходимо указать папку корзины.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Информация недоступна',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Не указан сервер исходящей почты.',
    'LBL_EMAIL_ERROR_SENDING' => 'Ошибка отправки почты. Обратитесь к администратору за помощью.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . ' Папки',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Добавить',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Добавить новую папку',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Переименовать папку',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Сохранить',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Добавить эту папку в',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Невозможно сменить эту папку',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Вы действительно хотите удалить эту папку?\nЭта операция не может быть отменена.\nУдаление папки приведёт к удалению всех содержащихся в ней папок.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Имя новой папки',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Выберите папку прежде чем выполнить эту операцию.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Управление папками',

    'LBL_EMAIL_FORWARD' => 'Переслать',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Загружено [[count]] из [[total]] писем',
    'LBL_EMAIL_FROM' => 'От',
    'LBL_EMAIL_GROUP' => 'Групповая',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Групповая',
    'LBL_EMAIL_HOME_FOLDER' => 'Главная',
    'LBL_EMAIL_IE_DELETE' => 'Удаление учётной записи',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Удаление подписи',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Вы действительно хотите удалить эту учётную запись?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Удаление успешно завершено.',
    'LBL_EMAIL_IE_SAVE' => 'Сохранение учётной записи',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Импортирование E-mail',
    'LBL_EMAIL_IMPORT_EMAIL' => 'Импорт писем в SuiteCRM',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Параметры импорта',
    'LBL_EMAIL_INVALID' => 'Недействительно',
    'LBL_EMAIL_LOADING' => 'Загрузка ...',
    'LBL_EMAIL_MARK' => 'Пометить',
    'LBL_EMAIL_MARK_FLAGGED' => 'как ВАЖНОЕ',
    'LBL_EMAIL_MARK_READ' => 'как прочитанное',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'как ОБЫЧНОЕ',
    'LBL_EMAIL_MARK_UNREAD' => 'как непрочитанное',
    'LBL_EMAIL_ASSIGN_TO' => 'Назначить',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Создать папку',
    'LBL_EMAIL_MENU_COMPOSE' => 'Создать...',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Удалить папку',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Очистить корзину',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Синхронизировать',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Очистить кэш',
    'LBL_EMAIL_MENU_REMOVE' => 'Удалить',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Rename Folder',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Переименование папки',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Сделайте необходимый выбор перед выполнением данной операции',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Создать папку (удалённо или в SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Удалить папку (удалённо или в SuiteCRM)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Очистить все папки-корзины для вашей учётной записи',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Пометить указанные E-mail как прочтённые',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Снять отметку с указанных E-mail',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Переименовать папку(удалённо или в SuiteCRM)',

    'LBL_EMAIL_MESSAGES' => 'сообщения',

    'LBL_EMAIL_ML_NAME' => 'Название рассылки',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Выбранные адреса рассылки',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Доступные адреса рассылки',

    'LBL_EMAIL_MULTISELECT' => 'Используйте <b>Ctrl-Click</b> для выбора нескольких позиций<br />(<b>CMD-Click</b> для пользователей Mac)',

    'LBL_EMAIL_NO' => 'Нет',
    'LBL_EMAIL_NOT_SENT' => 'Система не в состоянии выполнить ваш запрос. Пожалуйста, свяжитесь с системным администратором.',

    'LBL_EMAIL_OK' => 'Готово',
    'LBL_EMAIL_ONE_MOMENT' => 'Пожалуйста, подождите...',
    'LBL_EMAIL_OPEN_ALL' => 'Открыть в отдельной вкладке',
    'LBL_EMAIL_OPTIONS' => 'Параметры',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Быстрое создание E-mail',
    'LBL_EMAIL_OPT_OUT' => 'Не писать',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Не писать/Неверный адрес',
    'LBL_EMAIL_PERFORMING_TASK' => 'Выполнение задачи',
    'LBL_EMAIL_PRIMARY' => 'Основной ',
    'LBL_EMAIL_PRINT' => 'Печатать...',

    'LBL_EMAIL_QC_BUGS' => 'Bug',
    'LBL_EMAIL_QC_CASES' => 'Обращение',
    'LBL_EMAIL_QC_LEADS' => 'Предв. контакт',
    'LBL_EMAIL_QC_CONTACTS' => 'Контакт',
    'LBL_EMAIL_QC_TASKS' => 'Задача',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Сделка',
    'LBL_EMAIL_QUICK_CREATE' => 'Быстрое создание',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Перестройка дерева папок',
    'LBL_EMAIL_RELATE_TO' => 'Относится к',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Просмотр связей',
    'LBL_EMAIL_RECORD' => 'Данные E-mail',
    'LBL_EMAIL_REMOVE' => 'Удалить',
    'LBL_EMAIL_REPLY' => 'Ответить',
    'LBL_EMAIL_REPLY_ALL' => 'Ответить всем',
    'LBL_EMAIL_REPLY_TO' => 'Для автоответа',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Получение сообщения',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Получение данных E-mail',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Пожалуйста, выберите только одно E-mail',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Вернуться к предыдущему модулю?',
    'LBL_EMAIL_REVERT' => 'Вернуть',
    'LBL_EMAIL_RELATE_EMAIL' => 'Связать E-mail',

    'LBL_EMAIL_RULES_TITLE' => 'Управление правилами',

    'LBL_EMAIL_SAVE' => 'Сохранить',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Сохранить и ответить',
    'LBL_EMAIL_SAVE_DRAFT' => 'Сохранить черновик',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Дата С',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Дата По',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'По вашему запросу ничего не обнаружено.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Результаты поиска',

    'LBL_EMAIL_SELECT' => 'Обзор',

    'LBL_EMAIL_SEND' => 'Отправить',
    'LBL_EMAIL_SENDING_EMAIL' => 'Отправка E-mail',

    'LBL_EMAIL_SETTINGS' => 'Настройка календаря',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Настройка E-mail',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Учётные записи электронной почты',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Очистить форму',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Проверять почту',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Адрес отправителя',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Адрес E-mail для тестового уведомления:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Имя отправителя',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Также пересылать на адрес',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Синхронизировать все учётные записи',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'Письмо было отправлено на указанный адрес с использованием настроек сервера исходящей почты. Убедитесь, что письмо было получено.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'Полный журнал SMTP',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Выполнить полную синхронизацию?\nЭто может занять несколько минут.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Нажмите на клавишу Shift или Ctrl для выбора нескольких папок ',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Основные настройки',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Создание групповых папок',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Редактировать групповую папку',

    'LBL_EMAIL_SETTINGS_NAME' => 'Название',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Выберите количество входящих писем, отображаемых на странице. Для применения этих настроек, возможно, потребуется обновить страницу.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Получение учётной записи',
    'LBL_EMAIL_SETTINGS_SAVED' => 'Настройки были сохранены.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Отправлять в текстовом формате',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Количество E-mail на странице',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Настройка отображения',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Настройки',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Имеющиеся локальные папки',
    'LBL_EMAIL_ERROR_PREPEND' => 'Произошла ошибка электронной почты:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'Неверные параметры сервера исходящей почты для данной учётной записи. Проверьте указанные параметры или выберите другой сервер исходящей почты.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'Сервер исходящей почты не настроен для отправки электронной почты. Настройте необходимые параметры или выберите другой сервер исходящей почты, если он указан в настройках учётной записи модуля "E-mail".',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Подпись по умолчанию',
    'LBL_EMAIL_SIGNATURES' => 'Подписи',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo! Почта',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange',
    'LBL_SMTPTYPE_OTHER' => 'Другое',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Удалённые папки ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[ Папки SuiteCRM ]',
    'LBL_EMAIL_SUBJECT' => 'Ошибка',
    'LBL_EMAIL_SUCCESS' => 'Готово',
    'LBL_EMAIL_SUITE_FOLDER' => 'Папка SuiteCRM',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Шаблон письма пуст',
    'LBL_EMAIL_TEMPLATES' => 'Выбор шаблона',
    'LBL_EMAIL_TO' => 'Кому:',
    'LBL_EMAIL_VIEW' => 'Отображать',
    'LBL_EMAIL_VIEW_HEADERS' => 'Заголовок E-mail',
    'LBL_EMAIL_VIEW_RAW' => 'Исходный текст E-mail',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'Данная возможность не поддерживается при использовании POP3.',
    'LBL_DEFAULT_LINK_TEXT' => 'Текст ссылки по умолчанию.',
    'LBL_EMAIL_YES' => 'Да',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Тестирование',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Тестовое письмо отправлено',
    'LBL_EMAIL_MESSAGE_NO' => 'Сообщение №',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Импорт успешно завершён',
    'LBL_EMAIL_IMPORT_FAIL' => 'Импорт не удался, поскольку сообщение было либо импортировано ранее, либо оно было удалено с сервера',

    'LBL_LINK_NONE' => '--не выбрано--',
    'LBL_LINK_ALL' => 'Все',
    'LBL_LINK_RECORDS' => 'Записи',
    'LBL_LINK_SELECT' => 'Обзор',
    'LBL_LINK_ACTIONS' => 'ДЕЙСТВИЯ',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Подтверждение',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Вы действительно хотите закрыть это мероприятие?',
    'LBL_INVALID_FILE_EXTENSION' => 'Неверное расширение файла',

    'ERR_AJAX_LOAD' => 'ОШИБКА:',
    'ERR_AJAX_LOAD_FAILURE' => 'В процессе обработки запроса произошла ошибка, попробуйте ещё раз.',
    'ERR_AJAX_LOAD_FOOTER' => 'При возникновении данной ошибки уведомите администратора системы о необходимости отключения ajax-технологии для текущего модуля.',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'В качестве десятичного разделителя не может быть использован тот же символ, что и при разделении разрядов.\\n\\n  Пожалуйста, измените значения.',
    'ERR_DELETE_RECORD' => 'Для удаления контакта вы должны указать номер записи.',
    'ERR_EXPORT_DISABLED' => 'Экспорт выключен.',
    'ERR_EXPORT_TYPE' => 'Ошибка, экспорт не выполнен. ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'Неверный адрес e-mail.',
    'ERR_INVALID_FILE_REFERENCE' => 'INVALID FILE REFERENCE.',
    'ERR_NO_HEADER_ID' => 'Данная возможность недоступна в этой теме.',
    'ERR_NOT_ADMIN' => 'Неавторизованный доступ к панели администратора.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'У вас нет прав для просмотра этой страницы. Пожалуйста, обратитесь к системному администратору.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'Вы не авторизованы для просмотра этой страницы. Перенаправление на главную страницу...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Пропущено обязательное поле:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Неверное значение обязательного поля:',
    'ERR_INVALID_VALUE' => 'Неверное значение:',
    'ERR_NO_SUCH_FILE' => 'Файл не существует.',
    'ERR_NO_SINGLE_QUOTE' => 'Нельзя использовать одинарную кавычку для ',
    'ERR_NOTHING_SELECTED' => 'Пожалуйста, сделайте выбор перед тем, как продолжить.',
    'ERR_SELF_REPORTING' => 'Сотрудник не может отчитываться перед самим собой.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Нет соответствия для поля: ',
    'ERR_SQS_NO_MATCH' => 'Не выбрано',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Пожалуйста, укажите индекс «ключ» в displayParams атрибуте для определения мета-данных',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Ошибка: Название уже назначено другому пользователю.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Неверное значение поля',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'Ошибка сохранения внешней учётной записи.',
    'ERR_NO_DB' => 'Невозможно установить соединение с базой данных. Более подробная информация находится в файле suitecrm.log (0).',
    'ERR_DB_FAIL' => 'Ошибка базы данных. Более подробная информация находится в файле suitecrm.log.',
    'ERR_DB_VERSION' => 'SuiteCRM версии {0} работает только с базой данных версии {1}.',

    'LBL_ACCOUNT' => 'Контрагент',
    'LBL_ACCOUNTS' => 'Контрагенты',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Мероприятия',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'И',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Краткий отчёт',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'View Summary',
    'LBL_ADD_BUTTON' => 'Добавить',
    'LBL_ADD_DOCUMENT' => 'Добавить документ',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Добавить в список адресатов',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Добавить контакты в список адресатов',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Закрыть',
    'LBL_ADDITIONAL_DETAILS' => 'Подробности',
    'LBL_ADMIN' => 'Администрирование',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Архивация',
    'LBL_ASSIGNED_TO_USER' => 'Назначить пользователю',
    'LBL_ASSIGNED_TO' => 'Ответственное лицо:',
    'LBL_BACK' => 'Back',
    'LBL_BILLING_ADDRESS' => 'Расчётный адрес',
    'LBL_QUICK_CREATE' => 'Создать ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Open Source CRM',
    'LBL_BUGS' => 'Ошибки',
    'LBL_BY' => 'кем',
    'LBL_CALLS' => 'Звонки',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Разослать очередь сообщений',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Отправить',
    'LBL_CASE' => 'Обращение',
    'LBL_CASES' => 'Обращения',
    'LBL_CHANGE_PASSWORD' => 'Изменить пароль',
    'LBL_CHARSET' => 'utf-8',
    'LBL_CHARTS' => 'Диаграммы',
    'LBL_QUICK_CHARTS' => 'Быстрые диаграммы',
    'LBL_QUICK_HISTORY' => 'Ресурсы',
    'LBL_CHECKALL' => 'Проверить все',
    'LBL_CITY' => 'City',
    'LBL_CLEAR_BUTTON_LABEL' => 'Очистить',
    'LBL_CLEAR_BUTTON_TITLE' => 'Очистить',
    'LBL_CLEARALL' => 'Очистить все',
    'LBL_CLOSE_BUTTON_TITLE' => 'Закрытие',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Закрыть и создать копию',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Close and Create New',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Открыть элементы',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Создать E-mail',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Новое письмо',
    'LBL_SEARCH_DROPDOWN_YES' => 'Да',
    'LBL_SEARCH_DROPDOWN_NO' => 'Нет',
    'LBL_CONTACT_LIST' => 'Список контактов',
    'LBL_CONTACT' => 'Контакт',
    'LBL_CONTACTS' => 'Контакты',
    'LBL_CONTRACT' => 'Договор',
    'LBL_CONTRACTS' => 'Договоры',
    'LBL_COUNTRY' => 'Country:',
    'LBL_CREATE_BUTTON_LABEL' => 'Создать',
    'LBL_CREATED_BY_USER' => 'Создано',
    'LBL_CREATED_BY' => 'Создано',
    'LBL_CREATED_USER' => 'Создано',
    'LBL_CREATED' => 'Создано',
    'LBL_CURRENT_USER_FILTER' => 'Мои записи',
    'LBL_CURRENCY' => 'Currency:',
    'LBL_DOCUMENTS' => 'Documents',
    'LBL_DATE_ENTERED' => 'Date Created:',
    'LBL_DATE_MODIFIED' => 'Date Modified:',
    'LBL_EDIT_BUTTON' => 'Редактировать',
    'LBL_DUPLICATE_BUTTON' => 'Дублировать',
    'LBL_DELETE_BUTTON' => 'Удалить',
    'LBL_DELETE' => 'Удалить',
    'LBL_DELETED' => 'Удалено',
    'LBL_LIMIT' => 'Limit: ',
    'LBL_DIRECT_REPORTS' => 'Подчинённые',
    'LBL_DONE_BUTTON_LABEL' => 'Done',
    'LBL_DONE_BUTTON_TITLE' => 'Done',
    'LBL_FAVORITES' => 'Избранное',
    'LBL_VCARD' => 'Визитная карточка (vCard)',
    'LBL_EMPTY_VCARD' => 'Пожалуйста, укажите файл vCard',
    'LBL_EMPTY_REQUIRED_VCARD' => 'vCard не содержит всех полей, необходимых для текущего модуля. Подробная информация находится в файле suitecrm.log.',
    'LBL_VCARD_ERROR_FILESIZE' => 'Размер загружаемого файла vCard превышает допустимый лимит в 30000 байт.',
    'LBL_VCARD_ERROR_DEFAULT' => 'При загрузке файла vCard произошла ошибка. Подробная информация содержится в файле suitecrm.log.',
    'LBL_IMPORT_VCARD' => 'Импорт из vCard:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Импортирование vCard',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Import vCard',
    'LBL_VIEW_BUTTON' => 'Отображать',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'Отправить в формате PDF',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'Email as PDF',
    'LBL_EMAILS' => 'E-mail',
    'LBL_EMPLOYEES' => 'Employees',
    'LBL_ENTER_DATE' => 'Укажите дату',
    'LBL_EXPORT' => 'Экспорт',
    'LBL_FAVORITES_FILTER' => 'Избранное',
    'LBL_GO_BUTTON_LABEL' => 'Поехали ...',
    'LBL_HIDE' => 'Скрыть',
    'LBL_HISTORY' => 'История',
    'LBL_NEW' => 'Новый',
    'LBL_ID' => 'ID',
    'LBL_IMPORT' => 'Импорт',
    'LBL_IMPORT_STARTED' => 'Импорт начат: ',
    'LBL_LAST_VIEWED' => 'Последние просмотры',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Предварительные контакты',
    'LBL_LESS' => 'меньше',
    'LBL_CAMPAIGN' => 'Campaign:',
    'LBL_CAMPAIGNS' => 'Маркет. кампании',
    'LBL_CAMPAIGNLOG' => 'Журнал маркет. кампании',
    'LBL_CAMPAIGN_CONTACT' => 'Маркет. кампании',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'Нет',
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
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Кол-во отписок',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Созданные предв. контакты',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Предварительные контакты',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Сделки',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Contacts Created',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'Тема:',
    'LBL_FOUND_IN_RELEASE' => 'Обнаружено в версии',
    'LBL_FIXED_IN_RELEASE' => 'Исправлено в версии',
    'LBL_IN_EVERYWHERE' => 'Везде',
    'LBL_LIST_ACCOUNT_NAME' => 'Account Name',
    'LBL_LIST_ASSIGNED_USER' => 'Пользователь',
    'LBL_LIST_CONTACT_NAME' => 'Контактное лицо',
    'LBL_LIST_CONTACT_ROLE' => 'Контактная роль',
    'LBL_LIST_DATE_ENTERED' => 'Дата создания',
    'LBL_LIST_EMAIL' => 'E-mail',
    'LBL_LIST_NAME' => 'Название',
    'LBL_LIST_OF' => 'из',
    'LBL_LIST_PHONE' => 'Тел.',
    'LBL_LIST_RELATED_TO' => 'Относится к',
    'LBL_LIST_USER_NAME' => 'Логин',
    'LBL_LISTVIEW_NO_SELECTED' => 'Пожалуйста, выберите хотя бы одну запись',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Выберите не менее 2 записей.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Выбранные записи',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Выбрано: ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'Афиноген',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'Пупкин',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'доц.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'Обращение',
    'LBL_COPY' => 'Copy',
    'LBL_CANCEL' => 'Отказаться',
    'LBL_CONFIRM' => 'Confirm',
    'LBL_SNOOZE' => 'Отложить',
    'LBL_SNOOZE_INLINE_CONFIRM' => 'Snooze? ({{preferences.snooze_alert_timer|enum:snooze_alert_timer_simple}})',
    'LBL_DISMISS' => 'Отклонить',
    'LBL_DISMISS_INLINE_CONFIRM' => 'Отклонить?',
    'LBL_DISMISS_ALL_INLINE_CONFIRM' => 'Отклонить все?',
    'LBL_DISMISS_ALL_DRAFTS_CONFIRM' => 'Dismiss all?',
    'NTC_DISMISS_CONFIRMATION' => 'Вы уверены, что хотите отменить это оповещение?',
    'NTC_DISMISS_ALL_CONFIRMATION' => 'Вы уверены, что хотите отменить все оповещения?',
    'LBL_ALERT_DISMISS_SUCCESS' => 'Оповещение успешно отклонено',
    'LBL_ALERT_DISMISS_ERROR' => 'Ошибка при попытке отклонить оповещение',
    'LBL_ALERT_DISMISS_ALL_SUCCESS' => 'Оповещения успешно отклонены',
    'LBL_DISMISS_ALL' => 'Отклонить все',
    'LBL_DISMISS_SUCCESS' => 'Successfully Dismissed',
    'LBL_VERIFY' => 'Проверить',
    'LBL_RESEND' => 'Отправить заново',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Ошибка получения записи. Вероятно, эта запись была удалена или у вас недостаточно прав для её просмотра.',
    'LBL_PROFILE' => 'Профиль',
    'LBL_PROFILE_EDIT' => 'Редактировать профиль',
    'LBL_MAILMERGE' => 'Mail Merge',
    'LBL_MASS_UPDATE' => 'Массовое обновление',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'Не найдены обновляемые поля',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Не писать на E-mail:',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Выберите первичный адрес эл. почты',
    'LBL_MEETINGS' => 'Встречи',
    'LBL_MEETING_GO_BACK' => 'Назад, к Встрече',
    'LBL_MEMBERS' => 'Члены',
    'LBL_MEMBER_OF' => 'Состоит в',
    'LBL_MODIFIED_BY_USER' => 'Изменено',
    'LBL_MODIFIED_USER' => 'Изменено',
    'LBL_MODIFIED' => 'Изменено',
    'LBL_MODIFIED_NAME' => 'Изменено',
    'LBL_MORE' => 'Дополнительные поля>>',
    'LBL_MY_ACCOUNT' => 'Мои настройки',
    'LBL_NAME' => 'Название',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Создать',
    'LBL_NEW_BUTTON_TITLE' => 'Создать',
    'LBL_EDIT' => 'Править',
    'LBL_NEXT_BUTTON_LABEL' => 'Далее',
    'LBL_NONE' => '--не выбрано--',
    'LBL_NOTES' => 'Заметки',
    'LBL_OPPORTUNITIES' => 'Сделки',
    'LBL_OPPORTUNITY_NAME' => 'Сделка',
    'LBL_OPPORTUNITY' => 'Сделка',
    'LBL_OR' => 'ИЛИ',
    'LBL_PANEL_OVERVIEW' => 'Основная информация',
    'LBL_PANEL_ASSIGNMENT' => 'Другое',
    'LBL_PANEL_ADVANCED' => 'БОЛЬШЕ ИНФОРМАЦИИ',
    'LBL_PARENT_TYPE' => 'Тип родителя',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Postal Code:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Основной адрес - город:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Primary Address Country:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Основной адрес - индекс:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Основной адрес - область:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Primary Address Street 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Primary Address Street 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Основной адрес - улица:',
    'LBL_PRIMARY_ADDRESS' => 'Основной адрес:',

    'LBL_PROSPECTS' => 'Адресаты',
    'LBL_PRODUCTS' => 'Товары',
    'LBL_PROJECT_TASKS' => 'Проектные задачи',
    'LBL_PROJECTS' => 'Проекты',
    'LBL_QUOTES' => 'Предложения',

    'LBL_RELATED' => 'Относится к',
    'LBL_RELATED_RECORDS' => 'Связанные записи',
    'LBL_REMOVE' => 'Удалить',
    'LBL_REPORTS_TO' => 'Руководитель',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Поля, обязательные для заполнения',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Done',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Показать все поля формы',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Full Form',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Сохранить и создать новую',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Save & Create New',
    'LBL_SAVE_OBJECT' => 'Сохранить {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Найти',
    'LBL_SEARCH_BUTTON_TITLE' => 'Найти',
    'LBL_FILTER' => 'Фильтр',
    'LBL_CLEAR_FILTER' => 'Clear Filter',
    'LBL_FILTER_MODULES' => 'Filter Modules',
    'LBL_SEARCH' => 'Найти',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'далее',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Неверный формат файла. Могут быть загружены только изображения.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Обзор',
    'LBL_SELECT_BUTTON_TITLE' => 'Обзор',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Обзор документов',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Browse Documents',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Выбрать контакт',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Выбрать контакт',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'Выбрать отчёт',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Выбрать отчёт',
    'LBL_SELECT_USER_BUTTON_KEY' => 'П',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Выбрать пользователя',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Select User',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Очистить выделение',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Очистить выделение',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Очистить выделение',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Очистить выделение',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Выбрать файл',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Выбрать файл',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Очистить файл',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Очистить файл',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'П',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Select User',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Select User',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Удалить пользователя',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Clear User',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Выбор контрагента',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Выбор контрагента',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Очистить аккаунт',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Очистить аккаунт',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Выберите Кампанию',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Выберите Кампанию',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Очистить кампанию',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Очистить кампанию',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Выбрать контакт',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Выбрать контакт',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Удалить контакт',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Удалить контакт',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Выбрать команду',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Выбрать команду',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Очистить команду',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Очистить команду',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Ресурсы, использованные для создания данной страницы (запросы, файлы)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'сек.',
    'LBL_SERVER_RESPONSE_TIME' => '<br>Время ответа сервера:',
    'LBL_SERVER_MEMORY_BYTES' => 'байт',
    'LBL_SERVER_MEMORY_USAGE' => 'Потребление памяти сервером: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Потребление: - модулем: {0} - действием: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Пиковое потребление памяти сервером: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Отгрузочный адрес',
    'LBL_SHOW' => 'Показать',
    'LBL_STATE' => 'State:',
    'LBL_STATUS_UPDATED' => 'Ваш статус для этого события был обновлён!',
    'LBL_STATUS' => 'Статус:',
    'LBL_STREET' => 'Улица',
    'LBL_SUBJECT' => 'Тема',

    'LBL_INBOUNDEMAIL_ID' => 'ID входящего E-mail',

    'LBL_ALL_SCHEDULERS' => 'All Schedulers',
    'LBL_LEGACY_SCHEDULERS' => 'Legacy Schedulers',
    'LBL_SCHEDULERS' => 'Планировщик',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Running Legacy Schedulers',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Legacy Schedulers run successfully!',
    'LBL_RUN_SCHEDULERS' => 'Running Schedulers',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Not all Schedulers were successful. See Logs.',
    'LBL_PASSED' => 'Passed',
    'LBL_FAILED' => 'Неудачно',

    'LBL_SCENARIO_SALES' => 'Продажи',
    'LBL_SCENARIO_MARKETING' => 'Маркетинг',
    'LBL_SCENARIO_FINANCE' => 'Finance',
    'LBL_SCENARIO_SERVICE' => 'Услуги',
    'LBL_SCENARIO_PROJECT' => 'Проекты',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'Управление сделками',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'Управление маркетинговыми кампаниями',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'Управление продажами',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'Управление пользовательскими обращениями',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'Управление проектами',

    'LBL_SYNC' => 'Синхронизация',
    'LBL_TABGROUP_ALL' => 'Все',
    'LBL_TABGROUP_ACTIVITIES' => 'Мероприятия',
    'LBL_TABGROUP_COLLABORATION' => 'Совместная работа',
    'LBL_TABGROUP_MARKETING' => 'Маркетинг',
    'LBL_TABGROUP_OTHER' => 'Другое',
    'LBL_TABGROUP_SALES' => 'Продажи',
    'LBL_TABGROUP_SUPPORT' => 'Поддержка',
    'LBL_TASKS' => 'Задачи',
    'LBL_THOUSANDS_SYMBOL' => ' тыс.',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Отправить E-mail в архив',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Отправить E-mail в архив',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Восстановить',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Undelete',
    'LBL_UNDELETE_BUTTON' => 'Undelete',
    'LBL_UNDELETE' => 'Undelete',
    'LBL_UNSYNC' => 'Рассинхронизация',
    'LBL_UPDATE' => 'Обновить',
    'LBL_USER_LIST' => 'Выбор пользователей',
    'LBL_USERS' => 'Пользователи',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Проверка адреса E-mail...',
    'LBL_VERIFY_PORTAL_NAME' => 'Проверка названия портала...',
    'LBL_VIEW_IMAGE' => 'вид',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Failed to create portal user',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Пользователь портала успешно создан',

    'LNK_ABOUT' => 'Справка',
    'LNK_ADVANCED_FILTER' => 'Расширенный фильтр',
    'LNK_BASIC_FILTER' => 'Быстрый фильтр',
    'LBL_ADVANCED_SEARCH' => 'Расширенный фильтр',
    'LBL_QUICK_FILTER' => 'Быстрый фильтр',
    'LBL_BASIC_FILTER' => 'Основной фильтр',
    'LBL_QUICK' => 'Быстро',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Отобразить всё',
    'LNK_CLOSE' => 'Закрытие',
    'LBL_MODIFY_CURRENT_FILTER' => 'Выбранный фильтр',
    'LNK_SAVED_VIEWS' => 'Параметры макета',
    'LNK_DELETE' => 'Удалить',
    'LNK_EDIT' => 'Править',
    'LNK_GET_LATEST' => 'Получить последнюю версию',
    'LNK_GET_LATEST_TOOLTIP' => 'Заменить последней версией',
    'LNK_HELP' => 'Help',
    'LNK_CREATE' => 'Создать',
    'LNK_LIST_END' => 'Прекратить',
    'LNK_LIST_NEXT' => 'Далее',
    'LNK_LIST_PREVIOUS' => 'Пред.',
    'LNK_LIST_RETURN' => 'Вернуться к списку',
    'LNK_LIST_START' => 'Вперёд',
    'LNK_LOAD_SIGNED' => 'Подпись',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Заменить подписанным документом',
    'LNK_PRINT' => 'Печатать...',
    'LNK_BACKTOTOP' => 'Наверх',
    'LNK_REMOVE' => 'Удалить',
    'LNK_RESUME' => 'Продолжить',
    'LNK_VIEW_CHANGE_LOG' => 'Просмотр журнала изменений',
    'LBL_CHANGE_LOG' => 'Журнал изменений:',

    'NTC_CLICK_BACK' => 'Пожалуйста, нажмите на кнопку возврата в браузере и исправьте ошибку.',
    'NTC_DATE_FORMAT' => '(гггг-мм-дд)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Вы действительно хотите удалить выбранные(ую) записи(ь)?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Вы уверены, что хотите отложить?',
    'NTC_TEMPLATE_IS_USED' => 'Данный шаблон используется как минимум в одной рассылке. Вы действительно хотите его удалить?',
    'NTC_TEMPLATES_IS_USED' => 'Эти шаблоны используются в e-mail маркетинге. Вы уверены, что хотите их удалить?' . PHP_EOL,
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
    'NTC_DELETE_CONFIRMATION_NUM' => 'Вы действительно хотите удалить ',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Вы действительно хотите обновить ',
    'NTC_DELETE_SELECTED_RECORDS' => ' выбранные записи?',
    'NTC_LOGIN_MESSAGE' => 'Пожалуйста, введите Ваш логин и пароль.',
    'NTC_NO_ITEMS_DISPLAY' => 'Нет установленных пакетов',
    'NTC_REMOVE_CONFIRMATION' => 'Вы действительно хотите удалить эту связь? (При удалении связей данные не удаляются)',
    'NTC_REQUIRED' => '-  поля, обязательные для заполнения',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Добро пожаловать',
    'NTC_YEAR_FORMAT' => '(гггг) ',
    'WARN_UNSAVED_CHANGES' => 'Вы покидаете данную страницу без сохранения внесённых изменений. Продолжить?',
    'ERROR_NO_RECORD' => 'Ошибка получения записи. Вероятно, эта запись была удалена или у вас недостаточно прав для её просмотра.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Предупреждение:</b> Данная версия браузера не поддерживается.<p></p>Рекомендуются следующие версии браузеров:<p></p><ul><li>Internet Explorer 11 (режим совместимости не поддерживается)<li>Firefox 32.0<li>Safari 5.1<li>Chrome 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Предупреждение:</b> Браузер открыт в режиме совместимости с IE, данный режим не поддерживается.',
    'ERROR_TYPE_NOT_VALID' => 'Ошибка. Недопустимый тип.',
    'ERROR_NO_BEAN' => 'Отсутствует вывод.',
    'LBL_DUP_MERGE' => 'Поиск дубликатов',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Управление подписками',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Управление подписками для ',
    // Ajax status strings
    'LBL_LOADING' => 'Загрузка...',
    'LBL_SEARCHING' => 'Поиск...',
    'LBL_SAVING_LAYOUT' => 'Сохранение макета...',
    'LBL_SAVED_LAYOUT' => 'Макет сохранён',
    'LBL_SAVED' => 'Сохранено',
    'LBL_SAVING' => 'Сохраняется',
    'LBL_DISPLAY_COLUMNS' => 'Отображаемые колонки',
    'LBL_HIDE_COLUMNS' => 'Скрытые колонки',
    'LBL_COLUMNS' => 'Символов в строке',
    'LBL_SEARCH_CRITERIA' => 'Критерии поиска',
    'LBL_SAVED_VIEWS' => 'Сохраненные представления',
    'LBL_PROCESSING_REQUEST' => 'Добавление...',
    'LBL_REQUEST_PROCESSED' => 'Done',
    'LBL_AJAX_FAILURE' => 'Ошибка Ajax',
    'LBL_MERGE_DUPLICATES' => 'Объединить',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Мои фильтры',
    'LBL_SEARCH_POPULATE_ONLY' => 'Выполните поиск, используя вышеуказанную форму',
    'LBL_DETAILVIEW' => 'Форма просмотра',
    'LBL_LISTVIEW' => 'Форма списка',
    'LBL_EDITVIEW' => 'Форма редактирования',
    'LBL_BILLING_STREET' => 'Улица:',
    'LBL_SHIPPING_STREET' => 'Street:',
    'LBL_SEARCHFORM' => 'Форма поиска',
    'LBL_SAVED_SEARCH_ERROR' => 'Пожалуйста, укажите название сохраняемого условия.',
    'LBL_DISPLAY_LOG' => 'Показать журнал',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'Система',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Продолжительность сессии',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Ваша сессия закончится через 2 минуты. Пожалуйста, сохраните результаты работы.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Время вашей сессии истекло.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Встреча',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Call',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Время: ',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Место: ',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Описание: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Статус: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Относится к: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Событие',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Событие не задано',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Не указано место встречи.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Не указана дата начала.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Ничего не обнаружено.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Результаты не найдены... Возможно, измените критерии поиска и попробуйте еще раз?',
    'MSG_LIST_VIEW_NO_RESULTS' => 'Ничего не обнаружено с названием <item1>',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => 'Создать <item1>, как новый <item2>',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'или измените критерии поиска',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'Записи не обнаружены. Вы можете либо <item2> новую запись, либо выполнить <item3> записей.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Добавить в Избранное',
    'LBL_CREATE_CONTACT' => 'Создать контакт',
    'LBL_CREATE_CASE' => 'Создать обращение',
    'LBL_CREATE_NOTE' => 'Создать заметку',
    'LBL_CREATE_OPPORTUNITY' => 'Создать сделку',
    'LBL_SCHEDULE_CALL' => 'Назначить звонок',
    'LBL_SCHEDULE_MEETING' => 'Назначить встречу',
    'LBL_CREATE_TASK' => 'Создать задачу',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Создать веб-форму',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Сохранить веб-форму',
    'LBL_AVAILABLE_FIELDS' => 'Доступные поля',
    'LBL_FIRST_FORM_COLUMN' => 'Первая колонка веб-формы',
    'LBL_SECOND_FORM_COLUMN' => 'Вторая колонка веб-формы',
    'LBL_ASSIGNED_TO_REQUIRED' => 'Пропущено обязательное поле: Ответственный(ая)',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => 'Пропущено обязательное поле: Связь с маркетинговой кампанией',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Форма создания записи в модуле ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'В результате отправки этой формы будет создана запись в модуле ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Добавить все поля',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Удалить все поля',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Удалить все поля',
    'LBL_NEXT_BTN' => 'Далее',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Возможно добавить только графическое вложение',
    'LBL_TRAINING' => 'Форум сообщества',
    'ERR_MSSQL_DB_CONTEXT' => 'Состояние БД изменилось:',
    'ERR_MSSQL_WARNING' => 'Предупреждение:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Ошибка: Файл [[file]] отсутствует. Невозможно создать, т.к. не был найден соответствующий HTML файл.',
    'ERR_CANNOT_FIND_MODULE' => 'Ошибка: Модуль [module] не существует.',
    'LBL_ALT_ADDRESS' => 'Другой адрес:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Ошибка: Существует неравное количество аргументов для «key» и «copy» элементов в массиве displayParams.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'Основные настройки',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Фильтры',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Мои записи:',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Статья',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Отображать строк:',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'У вас установлено максимальное количество дашлетов, разрешённое администратором. Необходимо удалить один из дашлетов для добавления нового.',
    'LBL_ADDING_DASHLET' => 'Добавление дашлета ...',
    'LBL_ADDED_DASHLET' => 'Дашлет добавлен',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Вы действительно хотите удалить этот дашлет?',
    'LBL_REMOVING_DASHLET' => 'Удаление дашлета ...',
    'LBL_REMOVED_DASHLET' => 'Дашлет удалён',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Загрузка страницы...',

    'LBL_RELOAD_PAGE' => 'Пожалуйста, <a href="javascript: window.location.reload()">обновите эту страницу</a> для использования этого дашлета.',
    'LBL_ADD_DASHLETS' => 'Добавить дашлет',
    'LBL_CLOSE_DASHLETS' => 'Закрытие',
    'LBL_OPTIONS' => 'Options',
    'LBL_1_COLUMN' => '1 колонка',
    'LBL_2_COLUMN' => '2 колонки',
    'LBL_3_COLUMN' => '3 колонки',
    'LBL_PAGE_NAME' => 'Название страницы',

    'LBL_SEARCH_RESULTS' => 'Search Results',
    'LBL_SEARCH_MODULES' => 'Модули',
    'LBL_SEARCH_TOOLS' => 'Разное',
    'LBL_SEARCH_HELP_TITLE' => 'Настройка отображения результатов поиска и управление сохранёнными условиями поиска',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Нет изображения',

    'LBL_MODULE' => 'Модуль',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Копировать адрес слева:',
    'LBL_SAVE_AND_CONTINUE' => 'Сохранить и продолжить',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Выбор нескольких элементов</strong></p><ul><li>Для выбора необходимого элемента списка нажмите на нём.</li><li>Для выбора нескольких непоследовательных элементов списка нажмите на них, удерживая клавишу <b>Ctrl</b> (CMD-Click для пользователей Mac).</li><li>Для выбора нескольких последовательных элементов списка нажмите на начальном и конечном выбираемых элементах списка, удерживая клавишу <b>Shift</b>. </li></ul><p><strong>Расширенный поиск и настройка макета результатов поиска  </strong><br><br>Используя ссылку <b>Настройка отображения результатов поиска</b>, вы можете сохранять указанные параметры поиска и / или настраивать макеты результатов поиска для быстрого получения желаемых результатов поиска в дальнейшем. Вы можете сохранять неограниченное количество различных вариантов поиска и макетов результатов поиска. Названия всех сохраненных условий поиска отображаются в соответствующем комбобоксе, последнее выбранное условие поиска всегда отображается первым в списке комбобокса.<br><br> Для настойки макета результатов поиска используйте списки с отображаемыми и скрытыми колонками. Например, в результатах поиска вы можете отображать или скрывать такие колонки как дату создания или изменения записи, ответственного пользователя и т.д. Для настройки отображения необходимых результатов поиска выберите соответствующие элементы в правом / левом списке и воспользуйтесь стрелками для перемещения элементов между ними.<br><br> Для сохранения и обновления параметров поиска и / или сохранения настроек макета результатов поиска:<ol><li>Укажите название сохраняемых параметров в поле <b>Сохранить условия поиска</b> и нажмите кнопку <b>Сохранить</b>. Указанное название будет отображено в комбобоксе справа от кнопки <b>Очистить</b>.</li><li>Для применения сохранённых параметров выберите необходимое название из комбобокса <b>Сохраненные условия поиска</b>, результат поиска тут же будет отображён на экране.</li><li> Для изменения ранее сохраненных параметров выберите необходимое название из комбобокса, измените параметры поиска  и / или настройки макета результатов поиска на странице <b>Расширенного поиска</b> и нажмите на кнопку <b>Обновить</b>.</li><li>Для удаления сохраненных параметров выберите необходимое название из комбобокса <b>Сохраненные условия поиска</b>, нажмите на кнопку <b>Удалить</b> и подтвердите свой выбор нажатием кнопки <b>OK</b>.</li></ol><p><strong>Совет</strong><br><br> Используйте символ <b>%</b> в качестве маски поиска. Например, если необходимо найти записи, начинающиеся со слова <b>Яблоко</b>, введите <b>Яблоко%</b> в качестве критерия поиска.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Ошибка: Достигнут предел запроса $limit для модуля $module.',
    'ERROR_NOTIFY_OVERRIDE' => 'Ошибка: ResourceObserver->notify() должен быть отменён.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Ошибка: Невозможно создать обзор потому что файл метаданных не существует.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Ошибка: Для запрашиваемого имени обзор не сконфигурирован.',
    'ERR_UNDEFINED_METRIC' => 'Ошибка: Невозможно сохранить значение для неопределённого измерения',
    'ERR_STORE_FILE_MISSING' => 'Ошибка: Невозможно найти файл внедрения хранилища.',

    'LBL_MONITOR_ID' => 'Id монитора',
    'LBL_USER_ID' => 'ID пользователя',
    'LBL_MODULE_NAME' => 'Название модуля',
    'LBL_ITEM_ID' => 'Id элемента',
    'LBL_ITEM_SUMMARY' => 'Описание пункта',
    'LBL_ACTION' => 'Действие',
    'LBL_SESSION_ID' => 'Идентификатор сеанса',
    'LBL_BREADCRUMBSTACK_CREATED' => 'BreadCrumbStack создан для ID пользователя {0}',
    'LBL_VISIBLE' => 'Запись видима',
    'LBL_DATE_LAST_ACTION' => 'Дата последнего действия',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => 'не перед',
    'MSG_IS_MORE_THAN' => 'более чем',
    'MSG_SHOULD_BE' => 'должно быть',
    'MSG_OR_GREATER' => 'или больше',

    'LBL_LIST' => 'Список',
    'LBL_CREATE_BUG' => 'Добавить ошибку',

    'LBL_OBJECT_IMAGE' => 'изображение объекта',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Выбор даты',

    'LBL_VALIDATE_RANGE' => 'находится все корректного диапазона дат',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Укажите начальную и конечную даты диапазона',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Укажите начальное и конечное значение диапазона',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'Все',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Ошибка: Значение bean параметра массива не соответствует значению массива количества результатов.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Ошибка: Не указано подключение для модуля.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Ошибка: Невозможно получить данные подключения {0}. Возможно, сервис в данный момент недоступен или у вас установлены неверные параметры подключения. Сообщение об ошибке: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'Для оптимального использования IIS / FastCGI SAPI, установите параметр fastcgi.logging в файле php.ini равным 0.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Название',
    'LBL_COLLECTION_PRIMARY' => 'Основной ',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Не заполнено требуемое поле',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Ответственное лицо',
    'LBL_DESCRIPTION' => 'Описание',

    'LBL_YESTERDAY' => 'вчера',
    'LBL_TODAY' => 'сегодня',
    'LBL_TOMORROW' => 'завтра',
    'LBL_NEXT_WEEK' => 'след. неделя',
    'LBL_NEXT_MONDAY' => 'след. понедельник',
    'LBL_NEXT_FRIDAY' => 'след. пятница',
    'LBL_TWO_WEEKS' => 'две недели',
    'LBL_NEXT_MONTH' => 'след. месяц',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'первый день след. месяца',
    'LBL_THREE_MONTHS' => 'три месяца',
    'LBL_SIXMONTHS' => 'шесть месяцев',
    'LBL_NEXT_YEAR' => 'след. год',

    //Datetimecombo fields
    'LBL_HOURS' => 'Часов',
    'LBL_MINUTES' => 'мин.',
    'LBL_MERIDIEM' => 'пополудни',
    'LBL_DATE' => 'Дата',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Автообновление:',

    'LBL_DURATION_DAY' => 'день недели',
    'LBL_DURATION_HOUR' => ' час',
    'LBL_DURATION_MINUTE' => 'минута',
    'LBL_DURATION_DAYS' => 'дней',
    'LBL_DURATION_HOURS' => 'Продолжительность, часов',
    'LBL_DURATION_MINUTES' => 'Продолжительность, минут',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Выберите месяц',
    'LBL_ENTER_YEAR' => 'Введите год',
    'LBL_ENTER_VALID_YEAR' => 'Введите правильное значение года',

    //File write error label
    'ERR_FILE_WRITE' => 'Ошибка: Нельзя записать файл {0}. Проверьте права доступа.',
    'ERR_FILE_NOT_FOUND' => 'Ошибка: Нельзя загрузить файл {0}. Проверьте права доступа.',

    'LBL_AND' => 'И',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Файл во внешнем источнике',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Безопасность',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => ' 

Это пример файла, содержащего данные, подготовленные к импорту.
Файл представляет собой текст, содержащий запятые в качестве обычного разделителя и двойные кавычки в качестве ограничителя полей.

Самая верхняя строка представляет собой строку заголовков и содержит названия полей, которые будут отображены в системе.
Названия полей будут использоваться для корректного отображения содержимого файла в соответствующих полях системы.

Примечание:
Названия полей, содержащихся в БД также могут быть использованы в строке заголовка. Это может быть полезно, когда используются средства администрирования СУБД, например PhpMyAdmin или любой другой соответствующий инструментарий для экспорта данных, предназначенных для последующего импорта.
Порядок расположения столбцов в файле не имеет решающего значения, так как данные будут импортироваться в систему в соответствии с порядком следования полей в строке заголовка.


Для использования данного файла в качестве шаблона, выполните следующие действия:
1. Удалите строки с демонстрационными данными
2. Удалите текст справки, который вы сейчас читаете
3. Заполните файл необходимыми рабочими данными
4. Сохраните данный файл в определенной папке
5. Из меню модуля запустите процесс импорта и выберите только что сохранённый файл в качестве источника данных для загрузки

   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Уведомления отсутствуют',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Ошибка при попытке пометить уведомления как прочитанные',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Ошибка при попытке получить значение',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'Нисходящая сортировка',
    'LBL_ALT_SORT_ASC' => 'Восходящая сортировка',
    'LBL_ALT_SORT' => 'Sort',
    'LBL_ALT_SHOW_OPTIONS' => 'Показать параметры',
    'LBL_ALT_HIDE_OPTIONS' => 'Скрыть параметры',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Перемещение выбранного элемента в левую колонку',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Перемещение выбранного элемента в правую колонку',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Перемещение выбранного элемента выше по списку',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Перемещение выбранного элемента ниже по списку',
    'LBL_ALT_INFO' => 'Детали',
    'MSG_DUPLICATE' => 'Запись {0} возможно, дублирует уже существующую запись. Схожие записи приведены в списке.<br>Нажмите на кнопку <b>Создать</b> для создания новой записи или выберите существующую запись из списка.',
    'MSG_SHOW_DUPLICATES' => 'Запись {0} возможно, дублирует уже существующую запись. Схожие записи приведены в списке. Нажмите на кнопку <b>Сохранить</b> для создания новой записи или на кнопку <b>Отказаться</b> для возврата в модуль без создания новой записи.',
    'LBL_EMAIL_TITLE' => 'адрес E-mail',
    'LBL_EMAIL_OPT_TITLE' => 'адрес для отписки',
    'LBL_EMAIL_INV_TITLE' => 'Неверный адрес E-mail',
    'LBL_EMAIL_PRIM_TITLE' => 'Сделать основной адрес электронной почты',
    'LBL_SELECT_ALL_TITLE' => 'Выбрать всё',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Выбрать текущую запись',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'ВНИМАНИЕ: В процессе загрузки произошла ошибка. Код ошибки: {0} - {1}.',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'ВНИМАНИЕ: В процессе загрузки произошла ошибка. Код ошибки: {0} - {1}. Максимально допустимый размер загружаемого файла (upload_maxsize) составляет {2} байт.',
    'UPLOAD_ERROR_HOME_TEXT' => 'ВНИМАНИЕ: В процессе загрузки произошла ошибка, для решения вопроса свяжитесь с системным администратором.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Размер загружаемого файла ({0} байт) превышает допустимый максимум: {1} байт',
    'UPLOAD_REQUEST_ERROR' => 'Произошла ошибка. Обновите страницу и попробуйте ещё раз.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'Править',
    'LBL_EDIT_BUTTON_TITLE' => 'Править',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Дублировать',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Дублировать',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'd',
    'LBL_DELETE_BUTTON_LABEL' => 'Удалить',
    'LBL_DELETE_BUTTON_TITLE' => 'Удалить',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Массовые действия',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Действие',
    'LBL_TOO_FEW_SELECTED' => 'Выбрано недопустимое количество записей. Вы должны выбрать минимум {min} записей.',
    'LBL_TOO_MANY_SELECTED' => 'Выбрано недопустимое количество записей. Вы должны выбрать максимум {max} записей.',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'Выделение всех записей недоступно для этого действия. Пожалуйста, выберите отдельные записи.',
    'LBL_MISSING_HANDLER_DATA' => 'Непредвиденная ошибка. Отсутствуют данные для обработки массовых действий из ответа',
    'LBL_MISSING_HANDLER' => 'Непредвиденная ошибка. Не определён обработчик для массового действия',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'Неожиданная ошибка. Отсутствует маршрут для массового действия',
    'LBL_ACTION_ERROR' => 'Непредвиденная ошибка при вызове действия',
    'LBL_BULK_ACTION_ERROR' => 'Непредвиденная ошибка при вызове массовых действий',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'Записи успешно удалены',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'Вы уверены, что хотите удалить выбранные записи?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'Все записи успешно обновлены',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'Частичный успех. Некоторые записи не были обновлены. Пожалуйста, проверьте логи',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'Нет полей для обновления',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'Нет записей для обновления',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_ACLS' => 'Невозможно сохранить. Недостаточно прав доступа',
    'LBL_UNEXPECTED_ERROR' => 'Непредвиденная ошибка. Действие невозможно.',
    'LBL_RECORD_DELETE_SUCCESS' => 'Запись успешно удалена',
    'LBL_RECORD_DELETE_ALL_SUCCESS' => 'Записи успешно удалены.',
    'LBL_RECORD_SNOOZE_SUCCESS' => 'Уведомление отложено',
    'LBL_ERROR_SAVING' => 'Произошла ошибка при сохранении записи',
    'LBL_SAVE_BUTTON_KEY' => 'a',
    'LBL_SAVE_BUTTON_LABEL' => 'Сохранить',
    'LBL_NEW_EM_SURVEY' => 'New Survey Email',
    'LBL_NEW_EM_TRANSACTIONAL' => 'New Transactional Email',
    'LBL_NEW_EM_MARKETING' => 'New Marketing Email',
    'LBL_NEW_SURVEY' => 'New Survey',
    'LBL_WEB_TO_LEAD' => 'New Web to Person Form',
    'LBL_TYPE' => 'Тип',
    'LBL_DATE_START' => 'Date Start',
    'LBL_SEND_DATE' => 'Send Date',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Schedule',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Unable to unschedule as not scheduled',
    'LBL_SAVE_BUTTON_TITLE' => 'Сохранить',
    'LBL_SAVE_CONTINUE_LABEL' => 'Save And Continue',
    'LBL_CANCEL_BUTTON_KEY' => 'l',
    'LBL_CANCEL_BUTTON_LABEL' => 'Отказаться',
    'LBL_CANCEL_BUTTON_TITLE' => 'Отказаться',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Годовой доход по Контрагентам',
    'PIPELINE_BY_SALES_STAGE' => 'Диаграмма стадий общих продаж',
    'LEADS_BY_SOURCE' => 'Предварительные контакты по источникам',
    'LEADS_BY_STATUS' => 'Предварительные обращения по статусу',
    'ACCOUNT_TYPES_PER_MONTH' => 'Новые Контрагенты по месяцам',

    'ERR_CONNECTOR_NOT_ARRAY' => 'разъем массив в {0} были определены неверно или является пустым и не могут быть использованы.',
    'ERR_SUHOSIN' => 'Загрузка была заблокирована модулем Suhosin, необходимо добавить &quot;upload&quot; в параметр  suhosin.executor.include.whitelist (детали описаны в файле журнала: suitecrm.log)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Некорректный ответ сервера',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Предложение',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Цена за единицу',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Вручную',
        '5' => 'Every 5 minutes',
        '15' => 'Каждые 15 минут',
        '30' => 'Каждые 30 минут',
        '60' => 'Каждый час',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Неверное или незаполненное напоминание.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Напоминание не настроено.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Нет приглашённых.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Напоминание не включает в себя все приглашенные, вы хотите удалить напоминание?',
    'LBL_DELETE_REMINDER' => 'Удаление напоминания',
    'LBL_OK' => 'Готово',
    'LBL_PROCEED' => 'Продолжить',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Выбор колонок',
    'LBL_COLUMN_CHOOSER' => 'Выбор столбца',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Сохранить изменения',
    'LBL_DISPLAYED' => 'Отображается',
    'LBL_HIDDEN' => 'Скрытые поля',
    'ERR_EMPTY_COLUMNS_LIST' => 'По крайней мере один элемент обязательным',

    'LBL_FILTER_HEADER_TITLE' => 'Фильтр',

    'LBL_CATEGORY' => 'Категория',
    'LBL_LIST_CATEGORY' => 'Категория',
    'ERR_FACTOR_TPL_INVALID' => 'Неверное сообщение двухфакторной аутентификации, свяжитесь с администратором.',
    'LBL_SUBTHEMES' => 'Стиль',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Рассветная',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'День',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Сумеречная',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Ночная',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Полуденная',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Удалить черновик',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Эта операция удалит это письмо, вы действительно этого хотите?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Диалог окончания создания',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'Если вы выйдете из этого диалога, вся введённая информация не сохранится. Вы уверены?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Применение шаблона',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Тема и содержимое письма будут заменены данными из шаблона. Продолжить?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Выбор подтверждён',
    'LBL_OPT_IN_TITLE' => 'Выбрать среди',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Дата подтверждения выбора',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Дата отправки подтверждения',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Дата ошибки отправки подтверждения',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Подтвердить Маркер Подписки',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Не задан шаблон подтверждения по эл. почте. Пожалуйста, проверьте настройки эл. почты.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Эл. письмо должно относиться к Аккаунту/Контакту/Потенциальному клиенту/Цели',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Ненаследуемая группа',
    'LBL_PRIMARY_GROUP' => "Основная группа",

    // footer
    'LBL_SUITE_TOP' => 'Наверх',
    'LBL_SUITE_SUPERCHARGED' => 'Улучшено SuiteCRM',
    'LBL_SUITE_POWERED_BY' => 'Работает на SugarCRM',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'Эта программа — свободное программное обеспечение; по условиям лицензии GNU Affero General Public версии 3, опубликованной Фондом свободного программного обеспечения, вы можете распространять её и/или изменять её, включая указание дополнительных разрешений в заголовках исходного кода.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Сменить пароль',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Отправить подтверждающее эл. письмо',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Подтверждающее письмо отсылается только Аккаунтам/Контактам/Потенциальным клиентам/Изучающим комм. предложение',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Отправка подтверждающих писем отключена, включите её в настройках эл. почты или обратитесь к администратору.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Отправка подтверждающего письма невозможна, т. к. у контакта не задан адрес эл. почты',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Подтверждающее письмо не отправлено',
    'LBL_CONFIRM_EMAIL_SENT' => 'Подтверждающее письмо успешно отправлено',

    'LBL_SEND_TEST_EMAIL' => 'Отправка тестового письма',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Please select the Email Addresses / User(s) and/or Target List(s) to send to.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'Email sent successfully',
    'LBL_PROSPECT_LIST_NAME' => 'Target Lists',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'ОТОБРАЖАЕТСЯ',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'СКРЫТЫЙ',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Закрытие',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'Сохранить изменения',
    'LBL_COLUMN_SELECTOR_MODAL_TITLE' => 'Выберите столбцы',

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

$app_list_strings['moduleList']['Library'] = 'Библиотека';
$app_list_strings['moduleList']['EmailAddresses'] = 'Адрес электронной почты';
$app_list_strings['project_priority_default'] = 'Medium';
$app_list_strings['project_priority_options'] = array(
    'High' => 'High',
    'Medium' => 'Medium',
    'Low' => 'Low',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Согласие',
    'contract' => 'Договор',
    'legal_obligation' => 'Юридические обязательства',
    'protection_of_interest' => 'Защита интересов',
    'public_interest' => 'Общественный интерес',
    'legitimate_interest' => 'Законный интерес',
    'withdrawn' => 'Снят',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Веб-сайт',
    'phone' => 'Телефон',
    'given_to_user' => 'Предоставить пользователю',
    'email' => 'Электронная почта',
    'third_party' => 'Третья сторона',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Knowledge Base';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'АБУ-ДАБИ',
    'ADEN' => 'АДЕН',
    'AFGHANISTAN' => 'АФГАНИСТАН',
    'ALBANIA' => 'АЛБАНИЯ',
    'ALGERIA' => 'АЛЖИР',
    'AMERICAN SAMOA' => 'ВОСТОЧНОЕ САМОА',
    'ANDORRA' => 'АНДОРРА',
    'ANGOLA' => 'АНГОЛА',
    'ANTARCTICA' => 'АНТАРКТИДА',
    'ANTIGUA' => 'АНТИГУА',
    'ARGENTINA' => 'АРГЕНТИНА',
    'ARMENIA' => 'АРМЕНИЯ',
    'ARUBA' => 'АРУБА',
    'AUSTRALIA' => 'АВСТРАЛИЯ',
    'AUSTRIA' => 'АВСТРИЯ',
    'AZERBAIJAN' => 'АЗЕРБАЙДЖАН',
    'BAHAMAS' => 'БАГАМСКИЕ ОСТРОВА',
    'BAHRAIN' => 'БАХРЕЙН',
    'BANGLADESH' => 'БАНГЛАДЕШ',
    'BARBADOS' => 'БАРБАДОС',
    'BELARUS' => 'БЕЛАРУССИЯ',
    'BELGIUM' => 'БЕЛЬГИЯ',
    'BELIZE' => 'БЕЛИЗ',
    'BENIN' => 'БЕНИН',
    'BERMUDA' => 'БЕРМУДСКИЕ ОСТРОВА',
    'BHUTAN' => 'БУТАН',
    'BOLIVIA' => 'БОЛИВИЯ',
    'BOSNIA' => 'БОСНИЯ',
    'BOTSWANA' => 'БОТСВАНА',
    'BOUVET ISLAND' => 'ОСТРОВ БОВЕ',
    'BRAZIL' => 'БРАЗИЛИЯ',
    'BRITISH ANTARCTICA TERRITORY' => 'БРИТАНСКАЯ АНТАРКТИЧЕСКАЯ ТЕРРИТОРИЯ',
    'BRITISH INDIAN OCEAN TERRITORY' => 'БРИТАНСКАЯ ТЕРРИТОРИЯ В ИНДИЙСКОМ ОКЕАНЕ',
    'BRITISH VIRGIN ISLANDS' => 'ВИРГИНСКИЕ ОСТРОВА - ВЕЛИКОБРИТАНИЯ',
    'BRITISH WEST INDIES' => 'КАРИБСКИЕ ОСТРОВА - ВЕЛИКОБРИТАНИЯ',
    'BRUNEI' => 'БРУНЕЙ',
    'BULGARIA' => 'БОЛГАРИЯ',
    'BURKINA FASO' => 'БУРКИНА-ФАСО',
    'BURUNDI' => 'БУРУНДИ',
    'CAMBODIA' => 'КАМБОДЖИЯ',
    'CAMEROON' => 'КАМЕРУН',
    'CANADA' => 'КАНАДА',
    'CANAL ZONE' => 'ЗОНА ПАНАМСКОГО КАНАЛА',
    'CANARY ISLAND' => 'КАНАРСКИЕ ОСТРОВА',
    'CAPE VERDI ISLANDS' => 'ОСТРОВА ЗЕЛЁНОГО МЫСА',
    'CAYMAN ISLANDS' => 'КАЙМАНОВЫ ОСТРОВА',
    'CHAD' => 'ЧАД',
    'CHANNEL ISLAND UK' => 'НОРМАНДСКИЕ ОСТРОВА',
    'CHILE' => 'ЧИЛИ',
    'CHINA' => 'КИТАЙ',
    'CHRISTMAS ISLAND' => 'ОСТРОВ РОЖДЕСТВА',
    'COCOS (KEELING) ISLAND' => 'КОКОСОВЫЕ ОСТРОВА',
    'COLOMBIA' => 'КОЛУМБИЯ',
    'COMORO ISLANDS' => 'КОМОРСКИЕ ОСТРОВА',
    'CONGO' => 'КОНГО',
    'CONGO KINSHASA' => 'ЗАИР',
    'COOK ISLANDS' => 'ОСТРОВА КУКА',
    'COSTA RICA' => 'КОСТА-РИКА',
    'CROATIA' => 'ХОРВАТИЯ',
    'CUBA' => 'КУБА',
    'CURACAO' => 'КЮРАСАО',
    'CYPRUS' => 'КИПР',
    'CZECH REPUBLIC' => 'ЧЕХИЯ',
    'DAHOMEY' => 'БЕНИН',
    'DENMARK' => 'ДАНИЯ',
    'DJIBOUTI' => 'ДЖИБУТИ',
    'DOMINICA' => 'ДОМИНИКА',
    'DOMINICAN REPUBLIC' => 'ДОМИНИКАНСКАЯ РЕСПУБЛИКА',
    'DUBAI' => 'ДУБАЙ',
    'ECUADOR' => 'ЭКВАДОР',
    'EGYPT' => 'ЕГИПЕТ',
    'EL SALVADOR' => 'САЛЬВАДОР',
    'EQUATORIAL GUINEA' => 'ЭКВАТОРИАЛЬНАЯ ГВИНЕЯ',
    'ESTONIA' => 'ЭСТОНИЯ',
    'ETHIOPIA' => 'ЭФИОПИЯ',
    'FAEROE ISLANDS' => 'ФАРЕРСКИЕ ОСТРОВА',
    'FALKLAND ISLANDS' => 'ФОЛКЛЕНДСКИЕ ОСТРОВА',
    'FIJI' => 'ФИДЖИ',
    'FINLAND' => 'ФИНЛЯНДИЯ',
    'FRANCE' => 'ФРАНЦИЯ',
    'FRENCH GUIANA' => 'ФРАНЦУЗСКАЯ ГВИАНА',
    'FRENCH POLYNESIA' => 'ФРАНЦУЗСКАЯ ПОЛИНЕЗИЯ',
    'GABON' => 'ГАБОН',
    'GAMBIA' => 'ГАМБИЯ',
    'GEORGIA' => 'ГРУЗИЯ',
    'GERMANY' => 'ГЕРМАНИЯ',
    'GHANA' => 'ГАНА',
    'GIBRALTAR' => 'ГИБРАЛТАР',
    'GREECE' => 'ГРЕЦИЯ',
    'GREENLAND' => 'ГРЕНЛАНДИЯ',
    'GUADELOUPE' => 'ГВАДЕЛУПА',
    'GUAM' => 'ГУАМ',
    'GUATEMALA' => 'ГВАТЕМАЛА',
    'GUINEA' => 'ГВИНЕЯ',
    'GUYANA' => 'ГАЙАНА',
    'HAITI' => 'ГАИТИ',
    'HONDURAS' => 'ГОНДУРАС',
    'HONG KONG' => 'ГОНКОНГ',
    'HUNGARY' => 'ВЕНГРИЯ',
    'ICELAND' => 'ИСЛАНДИЯ',
    'IFNI' => 'ИФНИ',
    'INDIA' => 'ИНДИЯ',
    'INDONESIA' => 'ИНДОНЕЗИЯ',
    'IRAN' => 'ИРАН',
    'IRAQ' => 'ИРАК',
    'IRELAND' => 'ИРЛАНДИЯ',
    'ISRAEL' => 'ИЗРАИЛЬ',
    'ITALY' => 'ИТАЛИЯ',
    'IVORY COAST' => 'БЕРЕГ СЛОНОВОЙ КОСТИ',
    'JAMAICA' => 'ЯМАЙКА',
    'JAPAN' => 'ЯПОНИЯ',
    'JORDAN' => 'ИОРДАНИЯ',
    'KAZAKHSTAN' => 'КАЗАХСТАН',
    'KENYA' => 'КЕНИЯ',
    'KOREA' => 'КНДР',
    'KOREA, SOUTH' => 'ЮЖНАЯ КОРЕЯ',
    'KUWAIT' => 'КУВЕЙТ',
    'KYRGYZSTAN' => 'КИРГИЗИЯ',
    'LAOS' => 'ЛАОС',
    'LATVIA' => 'ЛАТВИЯ',
    'LEBANON' => 'ЛЕВАН',
    'LEEWARD ISLANDS' => 'ПОДВЕТРЕННЫЕ ОСТРОВА',
    'LESOTHO' => 'ЛЕСОТО',
    'LIBYA' => 'ЛИВИЯ',
    'LIECHTENSTEIN' => 'ЛИХТЕНШТЕЙН',
    'LITHUANIA' => 'ЛИТВА',
    'LUXEMBOURG' => 'ЛЮКСЕМБУРГ',
    'MACAO' => 'МАКАО',
    'MACEDONIA' => 'МАКЕДОНИЯ',
    'MADAGASCAR' => 'МАДАГАСКАР',
    'MALAWI' => 'МАЛАВИ',
    'MALAYSIA' => 'МАЛАЙЗИЯ',
    'MALDIVES' => 'МАЛЬДИВЫ',
    'MALI' => 'МАЛИ',
    'MALTA' => 'МАЛЬТА',
    'MARTINIQUE' => 'МАРТИНИКА',
    'MAURITANIA' => 'МАВРИТАНИЯ',
    'MAURITIUS' => 'МАВРИКИЙ',
    'MELANESIA' => 'МЕЛАНЕЗИЯ',
    'MEXICO' => 'МЕКСИКА',
    'MOLDOVIA' => 'МОЛДАВИЯ',
    'MONACO' => 'МОНАКО',
    'MONGOLIA' => 'МОНГОЛИЯ',
    'MOROCCO' => 'МАРОККО',
    'MOZAMBIQUE' => 'МОЗАМБИК',
    'MYANAMAR' => 'МЬЯНМА',
    'NAMIBIA' => 'НАМИБИЯ',
    'NEPAL' => 'НЕПАЛ',
    'NETHERLANDS' => 'НИДЕРЛАНДЫ',
    'NETHERLANDS ANTILLES' => 'АНТИЛЬСКИЕ ОСТРОВА',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'АНТИЛЬСКИЕ ОСТРОВА-НЕЙТРАЛЬНАЯ ЗОНА',
    'NEW CALADONIA' => 'НОВАЯ КАЛЕДОНИЯ',
    'NEW HEBRIDES' => 'НОВЫЕ ГЕБРИДЫ',
    'NEW ZEALAND' => 'НОВАЯ ЗЕЛАНДИЯ',
    'NICARAGUA' => 'НИКАРАГУА',
    'NIGER' => 'НИГЕР',
    'NIGERIA' => 'НИГЕРИЯ',
    'NORFOLK ISLAND' => 'НОРФОЛКСКИЕ ОСТРОВА',
    'NORWAY' => 'НОРВЕГИЯ',
    'OMAN' => 'ОМАН',
    'OTHER' => 'РАЗНОЕ',
    'PACIFIC ISLAND' => 'МАРИАНСКИЕ ОСТРОВА',
    'PAKISTAN' => 'ПАКИСТАН',
    'PANAMA' => 'ПАНАМА',
    'PAPUA NEW GUINEA' => 'ПАПУА-НОВАЯ ГВИНЕЯ',
    'PARAGUAY' => 'ПАРАГВАЙ',
    'PERU' => 'ПЕРУ',
    'PHILIPPINES' => 'ФИЛИПИНЫ',
    'POLAND' => 'ПОЛЬША',
    'PORTUGAL' => 'ПОРТУГАЛИЯ',
    'PORTUGUESE TIMOR' => 'ВОСТОЧНЫЙ ТИМОР',
    'PUERTO RICO' => 'ПУЭРТО-РИКО',
    'QATAR' => 'КАТАР',
    'REPUBLIC OF BELARUS' => 'БЕЛАРУСЬ',
    'REPUBLIC OF SOUTH AFRICA' => 'ЮЖНО-АФРИКАНСКАЯ РЕСПУБЛИКА',
    'REUNION' => 'РЕЮНЬОН',
    'ROMANIA' => 'РУМЫНИЯ',
    'RUSSIA' => 'РОССИЯ',
    'RWANDA' => 'РУАНДА',
    'RYUKYU ISLANDS' => 'ОСТРОВА РЮКЮ (НАНСЕЙ)',
    'SABAH' => 'МАЛАЙЗИЯ',
    'SAN MARINO' => 'САН-МАРИНО',
    'SAUDI ARABIA' => 'САУДОВСКАЯ АРАВИЯ',
    'SENEGAL' => 'СЕНЕГАЛ',
    'SERBIA' => 'СЕРБИЯ',
    'SEYCHELLES' => 'СЕЙШЕЛЬСКИЕ ОСТРОВА',
    'SIERRA LEONE' => 'СЬЕРРА-ЛЕОНЕ ',
    'SINGAPORE' => 'СИНГАПУР',
    'SLOVAKIA' => 'СЛОВАКИЯ',
    'SLOVENIA' => 'СЛОВЕНИЯ',
    'SOMALILIAND' => 'СОМАЛИ',
    'SOUTH AFRICA' => 'ЮЖНАЯ АФРИКА',
    'SOUTH YEMEN' => 'ЮЖНЫЙ ЙЕМЕН',
    'SPAIN' => 'ИСПАНИЯ',
    'SPANISH SAHARA' => 'ЗАПАДНАЯ САХАРА',
    'SRI LANKA' => 'ШРИ-ЛАНКА',
    'ST. KITTS AND NEVIS' => 'СЕНТ-КИТС И НЕВИС',
    'ST. LUCIA' => 'СЕНТ-ЛЮСИЯ',
    'SUDAN' => 'СУДАН',
    'SURINAM' => 'СУРИНАМ',
    'SW AFRICA' => 'НАМИБИЯ',
    'SWAZILAND' => 'СВАЗИЛЕНД',
    'SWEDEN' => 'ШВЕЦИЯ',
    'SWITZERLAND' => 'ШВЕЙЦАРИЯ',
    'SYRIA' => 'СИРИЯ',
    'TAIWAN' => 'ТАЙВАНЬ',
    'TAJIKISTAN' => 'ТАДЖИКИСТАН',
    'TANZANIA' => 'ТАНЗАНИЯ',
    'THAILAND' => 'ТАИЛАНД',
    'TONGA' => 'ТОНГА',
    'TRINIDAD' => 'ТРИНИДАД',
    'TUNISIA' => 'ТУНИС',
    'TURKEY' => 'ТУРЦИЯ',
    'UGANDA' => 'УГАНДА',
    'UKRAINE' => 'УКРАИНА',
    'UNITED ARAB EMIRATES' => 'ОАЭ',
    'UNITED KINGDOM' => 'ВЕЛИКОБРИТАНИЯ',
    'URUGUAY' => 'УРУГВАЙ',
    'US PACIFIC ISLAND' => 'МАРИАНСКИЕ ОСТРОВА-США',
    'US VIRGIN ISLANDS' => 'ВИРГИНСКИЕ ОСТРОВА-США',
    'USA' => 'США',
    'UZBEKISTAN' => 'УЗБЕКИСТАН',
    'VANUATU' => 'ВАНУАТУ',
    'VATICAN CITY' => 'ВАТИКАН',
    'VENEZUELA' => 'ВЕНЕСУЭЛА',
    'VIETNAM' => 'ВЬЕТНАМ',
    'WAKE ISLAND' => 'ОКЕАНИЯ',
    'WEST INDIES' => 'КАРИБСКИЕ ОСТРОВА',
    'WESTERN SAHARA' => 'ЗАПАДНАЯ САХАРА',
    'YEMEN' => 'ЙЕМЕН',
    'ZAIRE' => 'ЗАИР',
    'ZAMBIA' => 'ЗАМБИЯ',
    'ZIMBABWE' => 'ЗИМБАБВЕ',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'BIG-5 (Тайвань и Гонконг)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS кириллица)',
    'CP1252' => 'CP1252 (MS Западная Европа и США)',
    'EUC-CN' => 'EUC-CN (Упрощенный китайский GB2312)',
    'EUC-JP' => 'EUC-JP (Unix японский)',
    'EUC-KR' => 'EUC-KR (Корейский)',
    'EUC-TW' => 'EUC-TW (Тайваньский)',
    'ISO-2022-JP' => 'ISO-2022-JP (Японский)',
    'ISO-2022-KR' => 'ISO-2022-KR (Корейский)',
    'ISO-8859-1' => 'ISO-8859-1 (Западная Европа и США)',
    'ISO-8859-2' => 'ISO-8859-2 (Центральная и Восточная Европа)',
    'ISO-8859-3' => 'ISO-8859-3 (Латиница 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Латиница 4)',
    'ISO-8859-5' => 'ISO-8859-5 (Кириллица)',
    'ISO-8859-6' => 'ISO-8859-6 (Арабский)',
    'ISO-8859-7' => 'ISO-8859-7 (Греческий)',
    'ISO-8859-8' => 'ISO-8859-8 (Иврит)',
    'ISO-8859-9' => 'ISO-8859-9 (Латиница 5)',
    'ISO-8859-10' => 'ISO-8859-10 (Латиница 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Латиница 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Латиница 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Латиница 9)',
    'KOI8-R' => 'KOI8-R (Русская кириллица)',
    'KOI8-U' => 'KOI8-U (Украинская кириллица)',
    'SJIS' => 'SJIS (MS японский)',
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
    'Atlantic/Cape_Verde' => 'Атлантика/Cape Verde (Кейп Верд)',
    'Africa/Bangui' => 'Африка/Банги',
    'Africa/Ndjamena' => 'Африка/Ndjamena (Нджамена)',
    'Indian/Comoro' => 'Индия/Comoro (Коморо)',
    'Africa/Kinshasa' => 'Африка/Киншаса',
    'Africa/Lubumbashi' => 'Африка/Lubumbashi (Лубумбаши)',
    'Africa/Brazzaville' => 'Африка/Браззавиль',
    'Africa/Abidjan' => 'Африка/Абиджан',
    'Africa/Djibouti' => 'Африка/Джибути',
    'Africa/Cairo' => 'Африка/Каир',
    'Africa/Malabo' => 'Африка/Малабо',
    'Africa/Asmera' => 'Африка/Asmera (Асмера)',
    'Africa/Addis_Ababa' => 'Африка/Аддис Абеба',
    'Africa/Libreville' => 'Африка/Либревиль',
    'Africa/Banjul' => 'Африка/Банджул',
    'Africa/Accra' => 'Африка/Аккра',
    'Africa/Conakry' => 'Африка/Конакри',
    'Africa/Bissau' => 'Африка/Бисау',
    'Africa/Nairobi' => 'Африка/Найроби',
    'Africa/Maseru' => 'Африка/Масеру',
    'Africa/Monrovia' => 'Африка/Монровия',
    'Africa/Tripoli' => 'Африка/Триполи',
    'Indian/Antananarivo' => 'Индия/Антананариву',
    'Africa/Blantyre' => 'Африка/Blantyre (Блантир)',
    'Africa/Bamako' => 'Африка/Бамако',
    'Africa/Nouakchott' => 'Африка/Нуакшот',
    'Indian/Mauritius' => 'Индия/Маврикий',
    'Indian/Mayotte' => 'Индия/Mayotte',
    'Africa/Casablanca' => 'Африка/Касабланка',
    'Africa/El_Aaiun' => 'Африка/El_Aaiun (Эль-Ааяюн)',
    'Africa/Maputo' => 'Африка/Мапуто',
    'Africa/Windhoek' => 'Африка/Виндхук',
    'Africa/Niamey' => 'Африка/Ниамей',
    'Africa/Lagos' => 'Африка/Лагос',
    'Indian/Reunion' => 'Индия/Reunion (Реюнион)',
    'Africa/Kigali' => 'Африка/Кигали',
    'Atlantic/St_Helena' => 'Атлантика/St. Helena (Сент Хелена)',
    'Africa/Sao_Tome' => 'Африка/Сан-Томе',
    'Africa/Dakar' => 'Африка/Дакар',
    'Indian/Mahe' => 'Индия/Mahe (Махе)',
    'Africa/Freetown' => 'Африка/Фритаун',
    'Africa/Mogadishu' => 'Африка/Могадишо',
    'Africa/Johannesburg' => 'Африка/Йоханнесбург',
    'Africa/Khartoum' => 'Африка/Хартум',
    'Africa/Mbabane' => 'Африка/Мбабане',
    'Africa/Dar_es_Salaam' => 'Африка/Дар-эс-Салам',
    'Africa/Lome' => 'Африка/Ломе',
    'Africa/Tunis' => 'Африка/Тунис',
    'Africa/Kampala' => 'Африка/Кампала',
    'Africa/Lusaka' => 'Африка/Лусака',
    'Africa/Harare' => 'Африка/Хараре',
    'Antarctica/Casey' => 'Антарктика/Casey (Кейзи)',
    'Antarctica/Davis' => 'Антарктика/Davis (Дэвис)',
    'Antarctica/Mawson' => 'Антарктика/Mawson (Мэйсон)',
    'Indian/Kerguelen' => 'Индия/Kerguelen (Кергелен)',
    'Antarctica/DumontDUrville' => 'Антарктика/DumontDUrville (ДюмонДЮрвилль)',
    'Antarctica/Syowa' => 'Антарктика/Syowa (Сйова)',
    'Antarctica/Vostok' => 'Антарктика/Восток',
    'Antarctica/Rothera' => 'Антарктика/Rothera (Ротера)',
    'Antarctica/Palmer' => 'Антарктика/Palmer (Палмер)',
    'Antarctica/McMurdo' => 'Антарктика/McMurdo (Макмурдо)',
    'Asia/Kabul' => 'Азия/Кабул',
    'Asia/Yerevan' => 'Азия/Ереван',
    'Asia/Baku' => 'Азия/Баку',
    'Asia/Bahrain' => 'Азия/Бахрейн',
    'Asia/Dhaka' => 'Азия/Дакка',
    'Asia/Thimphu' => 'Азия/Тхимпху',
    'Indian/Chagos' => 'Индия/Chagos (Чагос)',
    'Asia/Brunei' => 'Азия/Бруней',
    'Asia/Rangoon' => 'Азия/Рангун (Ягон)',
    'Asia/Phnom_Penh' => 'Азия/Пномпень',
    'Asia/Beijing' => 'Азия/Пекин',
    'Asia/Harbin' => 'Азия/Харбин',
    'Asia/Shanghai' => 'Азия/Шанхай',
    'Asia/Chongqing' => 'Азия/Chongqing (Чонгкинг)',
    'Asia/Urumqi' => 'Азия/Urumqi (Урумки)',
    'Asia/Kashgar' => 'Азия/Kashgar (Кашгар)',
    'Asia/Hong_Kong' => 'Азия/Гонконг',
    'Asia/Taipei' => 'Азия/Тайбэй',
    'Asia/Macau' => 'Азия/Macau (Макау)',
    'Asia/Nicosia' => 'Азия/Никосия',
    'Asia/Tbilisi' => 'Азия/Тбилиси',
    'Asia/Dili' => 'Азия/Дили',
    'Asia/Calcutta' => 'Азия/Калькутта',
    'Asia/Jakarta' => 'Азия/Джакарта',
    'Asia/Pontianak' => 'Азия/Pontianak (Понтьянак)',
    'Asia/Makassar' => 'Азия/Makassar (Макассар)',
    'Asia/Jayapura' => 'Азия/Jayapura (Джаяпура)',
    'Asia/Tehran' => 'Азия/Тегеран',
    'Asia/Baghdad' => 'Азия/Багдад',
    'Asia/Jerusalem' => 'Азия/Иерусалим',
    'Asia/Tokyo' => 'Азия/Токио',
    'Asia/Amman' => 'Азия/Амман',
    'Asia/Almaty' => 'Азия/Алматы',
    'Asia/Qyzylorda' => 'Азия/Qyzylorda (Квизилорда)',
    'Asia/Aqtobe' => 'Азия/Aqtobe (Актобе)',
    'Asia/Aqtau' => 'Азия/Aqtau (Актау)',
    'Asia/Oral' => 'Азия/Oral (Орал)',
    'Asia/Bishkek' => 'Азия/Бишкек',
    'Asia/Seoul' => 'Азия/Сеул',
    'Asia/Pyongyang' => 'Азия/Пхеньян',
    'Asia/Kuwait' => 'Азия/Кувейт',
    'Asia/Vientiane' => 'Азия/Вьентьян',
    'Asia/Beirut' => 'Азия/Бейрут',
    'Asia/Kuala_Lumpur' => 'Азия/Куала-Лумпур',
    'Asia/Kuching' => 'Азия/Кучинг',
    'Indian/Maldives' => 'Индия/Мальдивы',
    'Asia/Hovd' => 'Азия/Hovd (Ховд)',
    'Asia/Ulaanbaatar' => 'Азия/Ulaanbaatar (Улаанбатаар)',
    'Asia/Choibalsan' => 'Азия/Choibalsan (Чоибалсан)',
    'Asia/Katmandu' => 'Азия/Катманду',
    'Asia/Muscat' => 'Азия/Маскат',
    'Asia/Karachi' => 'Азия/Карачи',
    'Asia/Gaza' => 'Азия/Газа',
    'Asia/Manila' => 'Азия/Манила',
    'Asia/Qatar' => 'Азия/Катар',
    'Asia/Riyadh' => 'Азия/Эр-Рияд',
    'Asia/Singapore' => 'Азия/Сингапур',
    'Asia/Colombo' => 'Азия/Коломбо',
    'Asia/Damascus' => 'Азия/Дамаск',
    'Asia/Dushanbe' => 'Азия/Душанбе',
    'Asia/Bangkok' => 'Азия/Бангкок',
    'Asia/Ashgabat' => 'Азия/Ашгабат',
    'Asia/Dubai' => 'Азия/Дубаи',
    'Asia/Samarkand' => 'Азия/Самарканд',
    'Asia/Tashkent' => 'Азия/Ташкент',
    'Asia/Saigon' => 'Азия/Сайгон',
    'Asia/Aden' => 'Азия/Аден',
    'Australia/Darwin' => 'Австралия/Дарвин',
    'Australia/Perth' => 'Австралия/Перт',
    'Australia/Brisbane' => 'Австралия/Брисбен',
    'Australia/Lindeman' => 'Австралия/Lindeman (Линдемен)',
    'Australia/Adelaide' => 'Австралия/Аделаида',
    'Australia/Hobart' => 'Австралия/Хобарт',
    'Australia/Currie' => 'Австралия/Currie (Керри)',
    'Australia/Melbourne' => 'Австралия/Мельбурн',
    'Australia/Sydney' => 'Австралия/Сидней',
    'Australia/Broken_Hill' => 'Австралия/Broken_Hill (Броукен Хилл)',
    'Indian/Christmas' => 'Индия/Christmas (Кристмас)',
    'Pacific/Rarotonga' => 'Тихоокеанский регион/Раротонга',
    'Indian/Cocos' => 'Индия/Cocos (Кокос)',
    'Pacific/Fiji' => 'Тихоокеанский регион/Фиджи',
    'Pacific/Gambier' => 'Тихоокеанский регион/Gambier (Гамбьер)',
    'Pacific/Marquesas' => 'Тихоокеанский регион/Маркизские острова',
    'Pacific/Tahiti' => 'Тихоокеанский регион/Таити',
    'Pacific/Guam' => 'Тихоокеанский регион/Гуам',
    'Pacific/Tarawa' => 'Тихоокеанский регион/Тарава',
    'Pacific/Enderbury' => 'Тихоокеанский регион/Enderbury (Эндербери)',
    'Pacific/Kiritimati' => 'Тихоокеанский регион/Kiritimati (Киритимати)',
    'Pacific/Saipan' => 'Тихоокеанский регион/Сайпан',
    'Pacific/Majuro' => 'Тихоокеанский регион/Majuro (Маюро)',
    'Pacific/Kwajalein' => 'Тихоокеанский регион/Kwajalein (Квайялейн)',
    'Pacific/Truk' => 'Тихоокеанский регион/Truk (Трук)',
    'Pacific/Pohnpei' => 'Тихого океана/Понпеи',
    'Pacific/Kosrae' => 'Тихоокеанский регион/Kosrae (Косрае)',
    'Pacific/Nauru' => 'Тихоокеанский регион/Науру',
    'Pacific/Noumea' => 'Тихоокеанский регион/Нумеа',
    'Pacific/Auckland' => 'Тихоокеанский регион/Окленд',
    'Pacific/Chatham' => 'Тихоокеанский регион/Чатем',
    'Pacific/Niue' => 'Тихоокеанский регион/Ниуэ',
    'Pacific/Norfolk' => 'Тихоокеанский регион/Норфолк',
    'Pacific/Palau' => 'Тихоокеанский регион/Палау',
    'Pacific/Port_Moresby' => 'Тихоокеанский регион/Порт-Морсби',
    'Pacific/Pitcairn' => 'Тихоокеанский регион/Pitcairn (Питкаирн)',
    'Pacific/Pago_Pago' => 'Тихоокеанский регион/Паго-Паго',
    'Pacific/Apia' => 'Тихоокеанский регион/Апиа',
    'Pacific/Guadalcanal' => 'Тихоокеанский регион/Гуадалканал',
    'Pacific/Fakaofo' => 'Тихоокеанский регион/Fakaofo (Факаофо)',
    'Pacific/Tongatapu' => 'Тихоокеанский регион/Tongatapu (Тонгатапу)',
    'Pacific/Funafuti' => 'Тихоокеанский регион/Фунафути',
    'Pacific/Johnston' => 'Тихоокеанский регион/Johnston (Джонстон)',
    'Pacific/Midway' => 'Тихоокеанский регион/Острова Мидуэй',
    'Pacific/Wake' => 'Тихоокеанский регион/Wake (Уэйк)',
    'Pacific/Efate' => 'Тихоокеанский регион/Efate (Ифейт)',
    'Pacific/Wallis' => 'Тихоокеанский регион/Wallis (Воллис)',
    'Europe/London' => 'Европа/Лондон',
    'Europe/Dublin' => 'Европа/Дублин',
    'WET' => 'WET (западноевропейское время)',
    'CET' => 'CET (центральноевропейское время)',
    'MET' => 'MET (среднеевропейское время)',
    'EET' => 'EET (восточноевропейское поясное время)',
    'Europe/Tirane' => 'Европа/Тирана',
    'Europe/Andorra' => 'Европа/Андорра',
    'Europe/Vienna' => 'Европа/Вена',
    'Europe/Minsk' => 'Европа/Минск',
    'Europe/Brussels' => 'Европа/Брюссель',
    'Europe/Sofia' => 'Европа/София',
    'Europe/Prague' => 'Европа/Прага',
    'Europe/Copenhagen' => 'Европа/Копенгаген',
    'Atlantic/Faeroe' => 'Атлантика/Faeroe (Фаерое)',
    'America/Danmarkshavn' => 'Америка/Danmarkshavn (Данмаркшавн)',
    'America/Scoresbysund' => 'Америка/Scoresbysund (Скорсбисунд)',
    'America/Godthab' => 'Америка/Godthab (Годтаб)',
    'America/Thule' => 'Америка/Thule (Тул)',
    'Europe/Tallinn' => 'Европа/Таллин',
    'Europe/Helsinki' => 'Европа/Хельсинки',
    'Europe/Paris' => 'Европа/Париж',
    'Europe/Berlin' => 'Европа/Берлин',
    'Europe/Gibraltar' => 'Европа/Гибралтар',
    'Europe/Athens' => 'Европа/Афины',
    'Europe/Budapest' => 'Европа/Будапешт',
    'Atlantic/Reykjavik' => 'Атлантика/Рейкьявик',
    'Europe/Rome' => 'Европа/Рим',
    'Europe/Riga' => 'Европа/Рига',
    'Europe/Vaduz' => 'Европа/Вадуц',
    'Europe/Vilnius' => 'Европа/Вильнюс',
    'Europe/Luxembourg' => 'Европа/Люксембург',
    'Europe/Malta' => 'Европа/Мальта',
    'Europe/Chisinau' => 'Европа/Кишинёв',
    'Europe/Monaco' => 'Европа/Монако',
    'Europe/Amsterdam' => 'Европа/Амстердам',
    'Europe/Oslo' => 'Европа/Осло',
    'Europe/Warsaw' => 'Европа/Варшава',
    'Europe/Lisbon' => 'Европа/Лиссабон',
    'Atlantic/Azores' => 'Атлантика/Азорские острова',
    'Atlantic/Madeira' => 'Атлантика/Madeira (Мадейра)',
    'Europe/Bucharest' => 'Европа/Бухарест',
    'Europe/Kaliningrad' => 'Европа/Калининград',
    'Europe/Moscow' => 'Европа/Москва',
    'Europe/Samara' => 'Европа/Самара',
    'Asia/Yekaterinburg' => 'Азия/Екатеринбург',
    'Asia/Omsk' => 'Азия/Омск',
    'Asia/Novosibirsk' => 'Азия/Новосибирск',
    'Asia/Krasnoyarsk' => 'Азия/Красноярск',
    'Asia/Irkutsk' => 'Азия/Иркутск',
    'Asia/Yakutsk' => 'Азия/Якутск',
    'Asia/Vladivostok' => 'Азия/Владивосток',
    'Asia/Sakhalin' => 'Азия/Сахалин',
    'Asia/Magadan' => 'Азия/Магадан',
    'Asia/Kamchatka' => 'Азия/Камчатка',
    'Asia/Anadyr' => 'Азия/Анадырь',
    'Europe/Belgrade' => 'Европа/Белград',
    'Europe/Madrid' => 'Европа/Мадрид',
    'Africa/Ceuta' => 'Африка/Ceuta (Кеута)',
    'Atlantic/Canary' => 'Атлинтика/ Канарские острова',
    'Europe/Stockholm' => 'Европа/Стокгольм',
    'Europe/Zurich' => 'Европа/Цюрих',
    'Europe/Istanbul' => 'Европа/Стамбул',
    'Europe/Kiev' => 'Европа/Киев',
    'Europe/Uzhgorod' => 'Европа/Ужгород',
    'Europe/Zaporozhye' => 'Европа/Запорожье',
    'Europe/Simferopol' => 'Европа/Симферополь',
    'America/New_York' => 'Америка/Нью-Йорк',
    'America/Chicago' => 'Америка/Чикаго',
    'America/North_Dakota/Center' => 'Америка/Северная Дакота/Center (Сентер)',
    'America/Denver' => 'Америка/Денвер',
    'America/Los_Angeles' => 'Америка/Лос-Анджелес',
    'America/Juneau' => 'Америка/Джуно',
    'America/Yakutat' => 'Америка/Yakutat (Якутат)',
    'America/Anchorage' => 'Америка/Anchorage (Анкораж)',
    'America/Nome' => 'Америка/Ном',
    'America/Adak' => 'Америка/Adak (Адак)',
    'Pacific/Honolulu' => 'Тихоокеанский регион/Гонолулу',
    'America/Phoenix' => 'Америка/Феникс',
    'America/Boise' => 'Америка/Бойсе',
    'America/Indiana/Indianapolis' => 'Америка/Индиана/Индианаполис',
    'America/Indiana/Marengo' => 'Америка/Индиана/Marengo (Маренго)',
    'America/Indiana/Knox' => 'Америка/Индиана/Knox (Кнокс)',
    'America/Indiana/Vevay' => 'Америка/Индиана/Vevay (Вевай)',
    'America/Kentucky/Louisville' => 'Америка/Кентукки/Луисвилл',
    'America/Kentucky/Monticello' => 'Америка/Кентукки/Monticello (Монтиселло)',
    'America/Detroit' => 'Америка/Детройт',
    'America/Menominee' => 'Америка/Menominee (Меномини)',
    'America/St_Johns' => 'Америка/St. Johns (Сент Джонс)',
    'America/Goose_Bay' => 'Америка/Goose Bay (Гуз Бей)',
    'America/Halifax' => 'Америка/Галифакс',
    'America/Glace_Bay' => 'Америка/Glace Bay (Глейс Бей)',
    'America/Montreal' => 'Америка/Монреаль',
    'America/Toronto' => 'Америка/Торонто',
    'America/Thunder_Bay' => 'Америка/Thunder Bay (Санде Бей)',
    'America/Nipigon' => 'Америка/Нипигон',
    'America/Rainy_River' => 'Америка/Rainy River (Рейни Риве)',
    'America/Winnipeg' => 'Америка/Виннипег',
    'America/Regina' => 'Америка/Риджайна',
    'America/Swift_Current' => 'Америка/Swift Current (Свифт Карент)',
    'America/Edmonton' => 'Америка/Эдмонтон',
    'America/Vancouver' => 'Америка/Ванкувер',
    'America/Dawson_Creek' => 'Америка/Dawson Creek (Доусон Крик)',
    'America/Pangnirtung' => 'Америка/Pangnirtung (Пангнитунг)',
    'America/Iqaluit' => 'Америка/Икалуит',
    'America/Coral_Harbour' => 'Америка/Coral Harbour (Корал Харбор)',
    'America/Rankin_Inlet' => 'Америка/Rankin Inlet (Ранкин Инлет)',
    'America/Cambridge_Bay' => 'Америка/Cambridge Bay (Кембрижд Бей)',
    'America/Yellowknife' => 'Америка/Yellowknife (Йелоу Найф)',
    'America/Inuvik' => 'Америка/Inuvik (Инувик)',
    'America/Whitehorse' => 'Америка/Whitehorse (Уайтхорс)',
    'America/Dawson' => 'Америка/Dawson (Доусон)',
    'America/Cancun' => 'Америка/Cancun (Канкун)',
    'America/Merida' => 'Америка/Merida (Мерида)',
    'America/Monterrey' => 'Америка/Монтеррей',
    'America/Mexico_City' => 'Америка/Мехико',
    'America/Chihuahua' => 'Америка/Chihuahua (Чихуахуа)',
    'America/Hermosillo' => 'Америка/Hermosillo (Гермосилло)',
    'America/Mazatlan' => 'Америка/Mazatlan (Мазатлан)',
    'America/Tijuana' => 'Америка/Tijuana (Тихуана)',
    'America/Anguilla' => 'Америка/Anguilla (Анкилла)',
    'America/Antigua' => 'Америка/Антигуа',
    'America/Nassau' => 'Америка/Нассау',
    'America/Barbados' => 'Америка/Барбадос',
    'America/Belize' => 'Америка/Белиз',
    'Atlantic/Bermuda' => 'Атлантика/Бермудские острова',
    'America/Cayman' => 'Америка/Каймановы острова',
    'America/Costa_Rica' => 'Америка/Коста-Рика',
    'America/Havana' => 'Америка/Гавана',
    'America/Dominica' => 'Америка/Доминика',
    'America/Santo_Domingo' => 'Америка/Санто-Доминго',
    'America/El_Salvador' => 'Америка/Сальвадор',
    'America/Grenada' => 'Америка/Гренада',
    'America/Guadeloupe' => 'Америка/Гваделупа',
    'America/Guatemala' => 'Америка/Гватемала',
    'America/Port-au-Prince' => 'Америка/Порт-о-Пренс',
    'America/Tegucigalpa' => 'Америка/Тегусигальпа',
    'America/Jamaica' => 'Америка/Ямайка',
    'America/Martinique' => 'Америка/Мартиника',
    'America/Montserrat' => 'Америка/Montserrat (Монтсеррат)',
    'America/Managua' => 'Америка/Манагуа',
    'America/Panama' => 'Америка/Панама',
    'America/Puerto_Rico' => 'Америка/Пуэрто-Рико',
    'America/St_Kitts' => 'Америка/Сент-Китс',
    'America/St_Lucia' => 'Америка/Сент-Люсия',
    'America/Miquelon' => 'Америка/Miquelon (Микелон)',
    'America/St_Vincent' => 'Америка/Сент-Винсент',
    'America/Grand_Turk' => 'Америка/Grand_Turk (Гранд-Турк)',
    'America/Tortola' => 'Америка/Tortola (Тортола)',
    'America/St_Thomas' => 'Америка/St. Thomas (Сент Томас)',
    'America/Argentina/Buenos_Aires' => 'Америка/Аргентина/Буэнос-Айрес',
    'America/Argentina/Cordoba' => 'Америка/Аргентина/Кордова',
    'America/Argentina/Tucuman' => 'Америка/Аргентина/Tucuman (Тукуман)',
    'America/Argentina/La_Rioja' => 'Америка/Аргентина/La Rioja (Ла Риойя)',
    'America/Argentina/San_Juan' => 'Америка/Аргентина/Сан-Хуан',
    'America/Argentina/Jujuy' => 'Америка/Аргентина/Jujuy (Джуйю)',
    'America/Argentina/Catamarca' => 'Америка/Аргентина/Catamarca (Катамарка)',
    'America/Argentina/Mendoza' => 'Америка/Аргентина/Mendoza (Мендоза)',
    'America/Argentina/Rio_Gallegos' => 'Америка/Аргентина/Rio Gallegos (Рио-Галлегос)',
    'America/Argentina/Ushuaia' => 'Америка/Аргентина/Ushuaia (Ушуайя)',
    'America/Aruba' => 'Америка/Аруба',
    'America/La_Paz' => 'Америка/Ла-Пас',
    'America/Noronha' => 'Америка/Noronha (Норонха)',
    'America/Belem' => 'Америка/Белен',
    'America/Fortaleza' => 'Америка/Fortaleza (Форталеза)',
    'America/Recife' => 'Америка/Ресифи',
    'America/Araguaina' => 'Америка/Araguaina (Арагуйяна)',
    'America/Maceio' => 'Америка/Maceio (Масейо)',
    'America/Bahia' => 'Америка/Bahia (Бахья)',
    'America/Sao_Paulo' => 'Америка/Сан-Паулу',
    'America/Campo_Grande' => 'Америка/Campo_Grande (Кампо Гранде)',
    'America/Cuiaba' => 'Америка/Cuiaba (Куйяба)',
    'America/Porto_Velho' => 'Америка/Porto Velho (Порто Велхо)',
    'America/Boa_Vista' => 'Америка/Boa_Vista (Боа Виста)',
    'America/Manaus' => 'Америка/Манаус',
    'America/Eirunepe' => 'Америка/Eirunepe (Ейрунепе)',
    'America/Rio_Branco' => 'Америка/Rio Branco (Рио-Бранко)',
    'America/Santiago' => 'Америка/Сантьяго',
    'Pacific/Easter' => 'Тихоокеанский регион/О. Пасхи',
    'America/Bogota' => 'Америка/Богота',
    'America/Curacao' => 'Америка/Кюрасао',
    'America/Guayaquil' => 'Америка/Гуаякиль',
    'Pacific/Galapagos' => 'Тихоокеанский регион/Черепашьи острова',
    'Atlantic/Stanley' => 'Атлантика/Stanley (Стенли)',
    'America/Cayenne' => 'Америка/Кайенна',
    'America/Guyana' => 'Америка/Гайана',
    'America/Asuncion' => 'Америка/Асунсьон',
    'America/Lima' => 'Америка/Лима',
    'Atlantic/South_Georgia' => 'Атлантика/South Georgia (Саус Джорджия)',
    'America/Paramaribo' => 'Америка/Парамарибо',
    'America/Port_of_Spain' => 'Америка/Порт-оф-Спейн',
    'America/Montevideo' => 'Америка/Монтевидео',
    'America/Caracas' => 'Америка/Каракас',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'Suite',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'GoToMeeting',
    'IBMSmartCloud' => 'IBM SmartCloud',
    'Google' => 'Google',
    'Box' => 'Box.NET',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Google Контакты',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Диск',
);
$app_list_strings['token_status'] = array(
    1 => 'Токен запроса',
    2 => 'Доступ к модулю',
    3 => 'Недействительно',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Промоакция',
    'email' => 'E-mail',
    'event' => 'Событие',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Промоакция',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Промоакция',
    'email' => 'E-mail',
    'event' => 'Событие',
    'system' => 'Система',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Knowledge Base';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'KB - категории';
$app_list_strings['aok_status_list']['Draft'] = 'Черновик';
$app_list_strings['aok_status_list']['Expired'] = 'Expired';
$app_list_strings['aok_status_list']['In_Review'] = 'In Review';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Не опубликована';
$app_list_strings['aok_status_list']['published_public'] = 'Опубликована';

$app_list_strings['moduleList']['FP_events'] = 'События';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Места';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Приглашён';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Не приглашён';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Участвовал';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Не участвовал';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Принято';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Отклонено';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Ответ не получен';

$app_strings['LBL_STATUS_EVENT'] = 'Статус приглашения';
$app_strings['LBL_ACCEPT_STATUS'] = 'Статус приглашения';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Текущая страница';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Все записи';
$app_strings['LBL_LISTVIEW_NONE'] = 'Отменить выбор';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'События обращения';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Обновления обращения';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '========== Пожалуйста, пишите ответ выше этой линии ==========';

//aop
$app_list_strings['case_state_default_key'] = 'Открыто';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Открыто',
        'Closed' => 'Закрыто',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'Новый',
        'Open_Assigned' => 'Назначенный',
        'Closed_Closed' => 'Закрыто',
        'Open_Pending Input' => 'Ожидание решения',
        'Closed_Rejected' => 'Отклонённое',
        'Closed_Duplicate' => 'Дублировать',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Указанный пользователь',
        'Account' => 'Учётная запись пользователя',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'По умолчанию',
    'singleUser' => 'Указанный пользователь',
    'roundRobin' => 'Round-Robin',
    'leastBusy' => 'Least-Busy',
    'random' => 'Случайный',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Отчёты';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Условия отчёта';
$app_list_strings['moduleList']['AOR_Charts'] = 'Графики отчетов';
$app_list_strings['moduleList']['AOR_Fields'] = 'Поля отчёта';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Отчёты по расписанию';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Равно';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'НЕ равно';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Больше';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Меньше';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Больше или равно';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Меньше или равно';
$app_list_strings['aor_operator_list']['Contains'] = 'Содержит';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Начинается с';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Оканчивается на';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'Г-м-д';
$app_list_strings['aor_format_options']['m-d-Y'] = 'm-d-Y';
$app_list_strings['aor_format_options']['d-m-Y'] = 'd-m-Y';
$app_list_strings['aor_format_options']['Y/m/d'] = 'Y/m/d';
$app_list_strings['aor_format_options']['m/d/Y'] = 'm/d/Y';
$app_list_strings['aor_format_options']['d/m/Y'] = 'д/м/Г';
$app_list_strings['aor_format_options']['Y.m.d'] = 'Y.m.d';
$app_list_strings['aor_format_options']['m.d.Y'] = 'm.d.Y';
$app_list_strings['aor_format_options']['d.m.Y'] = 'd.m.Y';
$app_list_strings['aor_format_options']['Ymd'] = 'Гмд';
$app_list_strings['aor_format_options']['Y-m'] = 'Г-м';
$app_list_strings['aor_format_options']['Y'] = 'Y';
$app_list_strings['aor_condition_operator_list']['And'] = 'И';
$app_list_strings['aor_condition_operator_list']['OR'] = 'ИЛИ';
$app_list_strings['aor_condition_type_list']['Value'] = 'Значение';
$app_list_strings['aor_condition_type_list']['Field'] = 'Поле';
$app_list_strings['aor_condition_type_list']['Date'] = 'Дата';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Мультивыбор';
$app_list_strings['aor_condition_type_list']['Period'] = 'Период';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Текущий пользователь';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'мин.';
$app_list_strings['aor_date_type_list']['hour'] = 'Часов';
$app_list_strings['aor_date_type_list']['day'] = 'Дней';
$app_list_strings['aor_date_type_list']['week'] = 'недель';
$app_list_strings['aor_date_type_list']['month'] = 'Месяцев';
$app_list_strings['aor_date_type_list']['business_hours'] = 'График работы';
$app_list_strings['aor_date_options']['now'] = 'Сейчас';
$app_list_strings['aor_date_options']['field'] = 'Это поле';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Восходящая';
$app_list_strings['aor_sort_operator']['DESC'] = 'Нисходящая';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Количество';
$app_list_strings['aor_function_list']['MIN'] = 'МИНИМУМ';
$app_list_strings['aor_function_list']['MAX'] = 'МАКСИМУМ';
$app_list_strings['aor_function_list']['SUM'] = 'СУММА';
$app_list_strings['aor_function_list']['AVG'] = 'СРЕДНЕЕ';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Количество';
$app_list_strings['aor_total_options']['SUM'] = 'СУММА';
$app_list_strings['aor_total_options']['AVG'] = 'СРЕДНЕЕ';
$app_list_strings['aor_chart_types']['bar'] = 'Линейчатая диаграмма';
$app_list_strings['aor_chart_types']['line'] = 'График';
$app_list_strings['aor_chart_types']['pie'] = 'Круговая диаграмма';
$app_list_strings['aor_chart_types']['radar'] = 'Лепестковая диаграмма';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Гистограмма с накоплением';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Гистограмма с группировкой';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Ежемесячно';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Еженедельно';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Ежедневно';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Active';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Неактивен';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Email';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Пользователь';
$app_list_strings['aor_email_type_list']['Users'] = 'Пользователи';
$app_list_strings['aor_assign_options']['all'] = 'ВСЕ пользователи';
$app_list_strings['aor_assign_options']['role'] = 'ВСЕ пользователи из Роли';
$app_list_strings['aor_assign_options']['security_group'] = 'ВСЕ пользователи из Группы';
$app_list_strings['date_time_period_list']['today'] = 'Сегодня';
$app_list_strings['date_time_period_list']['yesterday'] = 'Вчера';
$app_list_strings['date_time_period_list']['this_week'] = 'На этой неделе';
$app_list_strings['date_time_period_list']['last_week'] = 'на прошлой неделе';
$app_list_strings['date_time_period_list']['last_month'] = 'Прошлый месяц';
$app_list_strings['date_time_period_list']['this_month'] = 'Этот месяц';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Этот квартал';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Прошлый квартал';
$app_list_strings['date_time_period_list']['this_year'] = 'В этом году';
$app_list_strings['date_time_period_list']['last_year'] = 'В прошлом году';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'число';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'в';
$app_strings['LBL_CRON_AT'] = 'в';
$app_strings['LBL_CRON_RAW'] = 'Дополнительно';
$app_strings['LBL_CRON_MIN'] = 'Мин.';
$app_strings['LBL_CRON_HOUR'] = 'Час';
$app_strings['LBL_CRON_DAY'] = 'День';
$app_strings['LBL_CRON_MONTH'] = 'Месяц';
$app_strings['LBL_CRON_DOW'] = 'День недели';
$app_strings['LBL_CRON_DAILY'] = 'Ежедневно';
$app_strings['LBL_CRON_WEEKLY'] = 'Еженедельно';
$app_strings['LBL_CRON_MONTHLY'] = 'Ежемесячно';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Договоры';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Счета';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF - шаблоны';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Продукция - категории';
$app_list_strings['moduleList']['AOS_Products'] = 'Товары';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Позиции';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Группа позиций';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Предложения';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Аналитик';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Конкурент';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Клиент';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Интегратор';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Инвестор';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Партнёр';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Пресса';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Потенциальный клиент';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'Реселлер';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'Другое';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Черновик';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Согласование';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Поставлено';
$app_list_strings['quote_stage_dom']['On Hold'] = 'Приостановлен';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Подтверждено';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Принято и закрыто';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Закрыто с потерями /Товар возвращён';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Закрыто с прекращением';
$app_list_strings['quote_term_dom']['Net 15'] = 'Net 15';
$app_list_strings['quote_term_dom']['Net 30'] = 'Net 30';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Утверждено';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Не утверждено';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0.0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7,5%';
$app_list_strings['vat_list']['17.5'] = '17,5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = 'Процент';
$app_list_strings['discount_list']['Amount'] = 'Сумма';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Аналитик';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Конкурент';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Клиент';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Интегратор';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Инвестор';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Партнёр';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Пресса';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Потенциальный клиент';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'Реселлер';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'Другое';
$app_list_strings['invoice_status_dom']['Paid'] = 'Оплачен';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Не оплачен';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Аннулирован';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Не преобразовано в счёт';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Преобразовано в счёт';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'Ноутбуки';
$app_list_strings['product_category_dom']['Desktops'] = 'Системные блоки';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Товар';
$app_list_strings['product_type_dom']['Service'] = 'Услуги';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Предложения';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Счета';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Договоры';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Предложения';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Счета';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Договоры';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Контрагенты';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Контакты';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Предварительные контакты';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Проект';
$app_list_strings['contract_status_list']['In Progress'] = 'В процессе';
$app_list_strings['contract_status_list']['Signed'] = 'Подписан';
$app_list_strings['contract_type_list']['Type'] = 'Тип';
$app_strings['LBL_PRINT_AS_PDF'] = 'Сохранить в PDF';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Пожалуйста, выберите шаблон';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'ОШИБКА\nШаблоны не обнаружены.\nОткройте модуль PDF-шаблонов и создайте необходимый шаблон.';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'Процессы';
$app_list_strings['moduleList']['AOW_Conditions'] = 'Условия';
$app_list_strings['moduleList']['AOW_Processed'] = 'Контроль процессов';
$app_list_strings['moduleList']['AOW_Actions'] = 'Действия';
$app_list_strings['aow_status_list']['Active'] = 'Active';
$app_list_strings['aow_status_list']['Inactive'] = 'Неактивен';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Равно';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'НЕ равно';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Больше';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Меньше';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Больше или равно';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Меньше или равно';
$app_list_strings['aow_operator_list']['Contains'] = 'Содержит';
$app_list_strings['aow_operator_list']['Starts_With'] = 'Начинается с';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Оканчивается на';
$app_list_strings['aow_operator_list']['is_null'] = 'Без даты';
$app_list_strings['aow_process_status_list']['Complete'] = 'Завершена';
$app_list_strings['aow_process_status_list']['Running'] = 'Выполняется';
$app_list_strings['aow_process_status_list']['Pending'] = 'Ожидание решения';
$app_list_strings['aow_process_status_list']['Failed'] = 'Неудачно';
$app_list_strings['aow_condition_operator_list']['And'] = 'И';
$app_list_strings['aow_condition_operator_list']['OR'] = 'ИЛИ';
$app_list_strings['aow_condition_type_list']['Value'] = 'Значение';
$app_list_strings['aow_condition_type_list']['Field'] = 'Поле';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Изменение';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'Состоит в Группе пользователей';
$app_list_strings['aow_condition_type_list']['Date'] = 'Дата';
$app_list_strings['aow_condition_type_list']['Multi'] = 'Мультивыбор';
$app_list_strings['aow_action_type_list']['Value'] = 'Значение';
$app_list_strings['aow_action_type_list']['Field'] = 'Поле';
$app_list_strings['aow_action_type_list']['Date'] = 'Дата';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Назначение в цикле';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Назначение наименее занятого';
$app_list_strings['aow_action_type_list']['Random'] = 'Случайный';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Значение';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Поле';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'мин.';
$app_list_strings['aow_date_type_list']['hour'] = 'Часов';
$app_list_strings['aow_date_type_list']['day'] = 'Дней';
$app_list_strings['aow_date_type_list']['week'] = 'недель';
$app_list_strings['aow_date_type_list']['month'] = 'Месяцев';
$app_list_strings['aow_date_type_list']['year'] = 'Years';
$app_list_strings['aow_date_type_list']['business_hours'] = 'График работы';
$app_list_strings['aow_date_options']['now'] = 'Сейчас';
$app_list_strings['aow_date_options']['today'] = 'Сегодня';
$app_list_strings['aow_date_options']['field'] = 'Это поле';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'ВСЕ пользователи';
$app_list_strings['aow_assign_options']['role'] = 'ВСЕ пользователи из Роли';
$app_list_strings['aow_assign_options']['security_group'] = 'ВСЕ пользователи из Группы';
$app_list_strings['aow_email_type_list']['Email Address'] = 'Электронная почта';
$app_list_strings['aow_email_type_list']['Record Email'] = 'Отобранной записи';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Связанной записи';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Пользователь';
$app_list_strings['aow_email_type_list']['Users'] = 'Пользователи';
$app_list_strings['aow_email_to_list']['to'] = 'Адресат';
$app_list_strings['aow_email_to_list']['cc'] = 'Копия';
$app_list_strings['aow_email_to_list']['bcc'] = 'Скрытая копия';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Всех записей';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Создаваемых записей';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Изменяемых записей';
$app_list_strings['aow_run_when_list']['Always'] = 'Всегда';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Только при сохранении записи';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Только по расписанию в Планировщике';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Проекты - шаблоны';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Шаблоны проектных задач';
$app_list_strings['relationship_type_list']['FS'] = 'Окончание-Начало';
$app_list_strings['relationship_type_list']['SS'] = 'Начало-Окончание';
$app_list_strings['duration_unit_dom']['Days'] = 'Дней';
$app_list_strings['duration_unit_dom']['Hours'] = 'Часов';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Диаграмма Ганта';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Показать подробности';
$app_strings['LBL_CREATE_PROJECT'] = 'Создать проект';

//gmaps
$app_strings['LBL_MAP'] = 'Карта';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Долгота';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Широта';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Геокод';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Адрес';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Карты';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Карты - маркеры';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Карты - районы';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Карты - адрес кэш';

$app_list_strings['moduleList']['jjwp_Partners'] = 'Партнёры JJWP';

$app_list_strings['map_unit_type_list']['mi'] = 'Мили';
$app_list_strings['map_unit_type_list']['km'] = 'Километры';

$app_list_strings['map_module_type_list']['Accounts'] = 'Контрагенты';
$app_list_strings['map_module_type_list']['Contacts'] = 'Контакты';
$app_list_strings['map_module_type_list']['Cases'] = 'Обращения';
$app_list_strings['map_module_type_list']['Leads'] = 'Предварительные контакты';
$app_list_strings['map_module_type_list']['Meetings'] = 'Встречи';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Сделки';
$app_list_strings['map_module_type_list']['Project'] = 'Проекты';
$app_list_strings['map_module_type_list']['Prospects'] = 'Адресаты';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Контрагент';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Контакт';
$app_list_strings['map_relate_type_list']['Cases'] = 'Обращение';
$app_list_strings['map_relate_type_list']['Leads'] = 'Предварит. контакт';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Встреча';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Сделка';
$app_list_strings['map_relate_type_list']['Project'] = 'Проект';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Адресат';

$app_list_strings['marker_image_list']['accident'] = 'Авария';
$app_list_strings['marker_image_list']['administration'] = 'Администрирование';
$app_list_strings['marker_image_list']['agriculture'] = 'Сельское хозяйство';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Малая авиация';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Аэротуризм';
$app_list_strings['marker_image_list']['airport'] = 'Аэропорт';
$app_list_strings['marker_image_list']['amphitheater'] = 'Амфитеатр';
$app_list_strings['marker_image_list']['apartment'] = 'Апартаменты';
$app_list_strings['marker_image_list']['aquarium'] = 'Аквариум';
$app_list_strings['marker_image_list']['arch'] = 'Арка';
$app_list_strings['marker_image_list']['atm'] = 'Банкомат';
$app_list_strings['marker_image_list']['audio'] = 'Аудиотехника';
$app_list_strings['marker_image_list']['bank'] = 'Банк';
$app_list_strings['marker_image_list']['bank_euro'] = 'Банк (евро)';
$app_list_strings['marker_image_list']['bank_pound'] = 'Банк (фунты)';
$app_list_strings['marker_image_list']['bar'] = 'Бар';
$app_list_strings['marker_image_list']['beach'] = 'Пляж';
$app_list_strings['marker_image_list']['beautiful'] = 'Красота';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Велосипедная парковка';
$app_list_strings['marker_image_list']['big_city'] = 'Большой город';
$app_list_strings['marker_image_list']['bridge'] = 'Мост';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Мост подвесной';
$app_list_strings['marker_image_list']['bus'] = 'Автобус';
$app_list_strings['marker_image_list']['cable_car'] = 'Фуникулёр';
$app_list_strings['marker_image_list']['car'] = 'Автомобиль';
$app_list_strings['marker_image_list']['car_rental'] = 'Прокат автомобилей';
$app_list_strings['marker_image_list']['carrepair'] = 'Авторемонт';
$app_list_strings['marker_image_list']['castle'] = 'Замок';
$app_list_strings['marker_image_list']['cathedral'] = 'Кафедральный собор';
$app_list_strings['marker_image_list']['chapel'] = 'Часовня';
$app_list_strings['marker_image_list']['church'] = 'Церковь';
$app_list_strings['marker_image_list']['city_square'] = 'Городская площадь';
$app_list_strings['marker_image_list']['cluster'] = 'Оборудование';
$app_list_strings['marker_image_list']['cluster_2'] = 'Оборудование 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Оборудование 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Оборудование 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Оборудование 5';
$app_list_strings['marker_image_list']['coffee'] = 'Кофе';
$app_list_strings['marker_image_list']['community_centre'] = 'Клуб';
$app_list_strings['marker_image_list']['company'] = 'Компания';
$app_list_strings['marker_image_list']['conference'] = 'Конференция';
$app_list_strings['marker_image_list']['construction'] = 'Строительство';
$app_list_strings['marker_image_list']['convenience'] = 'Комфорт';
$app_list_strings['marker_image_list']['court'] = 'Суд';
$app_list_strings['marker_image_list']['cruise'] = 'Круиз';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Обмен валюты';
$app_list_strings['marker_image_list']['customs'] = 'Таможня';
$app_list_strings['marker_image_list']['cycling'] = 'Велоспорт';
$app_list_strings['marker_image_list']['dam'] = 'Дамба';
$app_list_strings['marker_image_list']['dentist'] = 'Зубной врач';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Универсальный магазин';
$app_list_strings['marker_image_list']['disability'] = 'Инвалидность';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Парковка для инвалидов';
$app_list_strings['marker_image_list']['doctor'] = 'Врач';
$app_list_strings['marker_image_list']['dog_leash'] = 'Выгул собак';
$app_list_strings['marker_image_list']['down'] = 'Вниз';
$app_list_strings['marker_image_list']['down_left'] = 'Нижний левый';
$app_list_strings['marker_image_list']['down_right'] = 'Нижний правый';
$app_list_strings['marker_image_list']['down_then_left'] = 'Вниз и налево';
$app_list_strings['marker_image_list']['down_then_right'] = 'Вниз и направо';
$app_list_strings['marker_image_list']['drugs'] = 'Лекарства';
$app_list_strings['marker_image_list']['elevator'] = 'Лифт';
$app_list_strings['marker_image_list']['embassy'] = 'Посольство';
$app_list_strings['marker_image_list']['expert'] = 'Специалист';
$app_list_strings['marker_image_list']['factory'] = 'Фабрика';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Обвал';
$app_list_strings['marker_image_list']['fast_food'] = 'Предприятие быстрого питания';
$app_list_strings['marker_image_list']['festival'] = 'Фестиваль';
$app_list_strings['marker_image_list']['fjord'] = 'Фьорд';
$app_list_strings['marker_image_list']['forest'] = 'Лес';
$app_list_strings['marker_image_list']['fountain'] = 'Фонтан';
$app_list_strings['marker_image_list']['friday'] = 'Пятница';
$app_list_strings['marker_image_list']['garden'] = 'Сад';
$app_list_strings['marker_image_list']['gas_station'] = 'Бензоколонка';
$app_list_strings['marker_image_list']['geyser'] = 'Гейзер';
$app_list_strings['marker_image_list']['gifts'] = 'Подарки';
$app_list_strings['marker_image_list']['gourmet'] = 'Гурман';
$app_list_strings['marker_image_list']['grocery'] = 'Продовольственный магазин';
$app_list_strings['marker_image_list']['hairsalon'] = 'Парикмахерская';
$app_list_strings['marker_image_list']['helicopter'] = 'Вертолёт';
$app_list_strings['marker_image_list']['highway'] = 'Шоссе';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Исторический квартал';
$app_list_strings['marker_image_list']['home'] = 'Главная';
$app_list_strings['marker_image_list']['hospital'] = 'Больница';
$app_list_strings['marker_image_list']['hostel'] = 'Хостел';
$app_list_strings['marker_image_list']['hotel'] = 'Отель';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Отель, 1 звезда';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Отель, 2 звезды';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Отель, 3 звезды';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Отель, 4 звезды';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Отель, 5 звёзд';
$app_list_strings['marker_image_list']['info'] = 'Детали';
$app_list_strings['marker_image_list']['justice'] = 'Юстиция';
$app_list_strings['marker_image_list']['lake'] = 'Озеро';
$app_list_strings['marker_image_list']['laundromat'] = 'Прачечная самообслуживания';
$app_list_strings['marker_image_list']['left'] = 'Налево';
$app_list_strings['marker_image_list']['left_then_down'] = 'Налево и вниз';
$app_list_strings['marker_image_list']['left_then_up'] = 'Налево и вверх';
$app_list_strings['marker_image_list']['library'] = 'Библиотека';
$app_list_strings['marker_image_list']['lighthouse'] = 'Маяк';
$app_list_strings['marker_image_list']['liquor'] = 'Спиртные напитки';
$app_list_strings['marker_image_list']['lock'] = 'Замок';
$app_list_strings['marker_image_list']['main_road'] = 'Основная дорога';
$app_list_strings['marker_image_list']['massage'] = 'Массаж';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Вышка сотовой связи';
$app_list_strings['marker_image_list']['modern_tower'] = 'Высотное здание';
$app_list_strings['marker_image_list']['monastery'] = 'Монастырь';
$app_list_strings['marker_image_list']['monday'] = 'Понедельник';
$app_list_strings['marker_image_list']['monument'] = 'Памятник';
$app_list_strings['marker_image_list']['mosque'] = 'Мечеть';
$app_list_strings['marker_image_list']['motorcycle'] = 'Мотоцикл';
$app_list_strings['marker_image_list']['museum'] = 'Музей';
$app_list_strings['marker_image_list']['music_live'] = 'Живая музыка';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Нефтяной насос-качалка';
$app_list_strings['marker_image_list']['pagoda'] = 'Пагода';
$app_list_strings['marker_image_list']['palace'] = 'Дворец';
$app_list_strings['marker_image_list']['panoramic'] = 'Панорама';
$app_list_strings['marker_image_list']['park'] = 'Парк';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Перехватывающая парковка';
$app_list_strings['marker_image_list']['parking'] = 'Парковка';
$app_list_strings['marker_image_list']['photo'] = 'Фото';
$app_list_strings['marker_image_list']['picnic'] = 'Пикник';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Непосещённые места';
$app_list_strings['marker_image_list']['places_visited'] = 'Посещённые места';
$app_list_strings['marker_image_list']['playground'] = 'Детская площадка';
$app_list_strings['marker_image_list']['police'] = 'Отделение полиции';
$app_list_strings['marker_image_list']['port'] = 'Порт';
$app_list_strings['marker_image_list']['postal'] = 'Почта';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Линия электропередачи';
$app_list_strings['marker_image_list']['power_plant'] = 'Электростанция';
$app_list_strings['marker_image_list']['power_substation'] = 'Электрическая подстанция';
$app_list_strings['marker_image_list']['public_art'] = 'Публичное искусство';
$app_list_strings['marker_image_list']['rain'] = 'Дождь';
$app_list_strings['marker_image_list']['real_estate'] = 'Недвижимость';
$app_list_strings['marker_image_list']['regroup'] = 'Перегруппировка';
$app_list_strings['marker_image_list']['resort'] = 'Курорт';
$app_list_strings['marker_image_list']['restaurant'] = 'Ресторан';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Ресторан (Африканский)';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Ресторан (Мясной)';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Ресторан (Шведский стол)';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Ресторан (Китайский)';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Ресторан (Рыбный)';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Ресторан (Рыбные чипсы)';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Ресторан (для гурманов)';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Ресторан (Греческий)';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Ресторан (Индийский)';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Ресторан (Итальянский)';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Ресторан (Японский)';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Ресторан (Кебаб)';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Ресторан (Корейский)';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Ресторан (Средиземноморский)';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Ресторан (Мексиканский)';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Ресторан (Романтический)';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Ресторан (Тайский)';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Ресторан (Турецкий)';
$app_list_strings['marker_image_list']['right'] = 'Направо';
$app_list_strings['marker_image_list']['right_then_down'] = 'Направо и вниз';
$app_list_strings['marker_image_list']['right_then_up'] = 'Направо и вверх';
$app_list_strings['marker_image_list']['saturday'] = 'Суббота';
$app_list_strings['marker_image_list']['school'] = 'Школа';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Торговый пассаж';
$app_list_strings['marker_image_list']['shore'] = 'Берег';
$app_list_strings['marker_image_list']['sight'] = 'Достопримечательность';
$app_list_strings['marker_image_list']['small_city'] = 'Небольшой город';
$app_list_strings['marker_image_list']['snow'] = 'Снег';
$app_list_strings['marker_image_list']['spaceport'] = 'Космодром';
$app_list_strings['marker_image_list']['speed_100'] = 'Ограничение скорости - 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Ограничение скорости - 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Ограничение скорости - 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Ограничение скорости - 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Ограничение скорости - 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Ограничение скорости - 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Ограничение скорости - 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Ограничение скорости - 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Ограничение скорости - 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Ограничение скорости - 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Ограничение скорости - 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Ограничение скорости - 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Лежачий полицейский';
$app_list_strings['marker_image_list']['stadium'] = 'Стадион';
$app_list_strings['marker_image_list']['statue'] = 'Статуя';
$app_list_strings['marker_image_list']['steam_train'] = 'Паровоз';
$app_list_strings['marker_image_list']['stop'] = 'Стоп';
$app_list_strings['marker_image_list']['stoplight'] = 'Светофор';
$app_list_strings['marker_image_list']['subway'] = 'Метро';
$app_list_strings['marker_image_list']['sun'] = 'Вс';
$app_list_strings['marker_image_list']['sunday'] = 'Воскресенье';
$app_list_strings['marker_image_list']['supermarket'] = 'Супермаркет';
$app_list_strings['marker_image_list']['synagogue'] = 'Синагога';
$app_list_strings['marker_image_list']['tapas'] = 'Тапас';
$app_list_strings['marker_image_list']['taxi'] = 'Такси';
$app_list_strings['marker_image_list']['taxiway'] = 'Рулёжная дорожка';
$app_list_strings['marker_image_list']['teahouse'] = 'Чайный домик';
$app_list_strings['marker_image_list']['telephone'] = 'Телефон';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Индийский храм';
$app_list_strings['marker_image_list']['terrace'] = 'Терраса';
$app_list_strings['marker_image_list']['text'] = 'Текст';
$app_list_strings['marker_image_list']['theater'] = 'Театр';
$app_list_strings['marker_image_list']['theme_park'] = 'Тематический парк';
$app_list_strings['marker_image_list']['thursday'] = 'Четверг';
$app_list_strings['marker_image_list']['toilets'] = 'Туалет';
$app_list_strings['marker_image_list']['toll_station'] = 'Телефонная станция';
$app_list_strings['marker_image_list']['tower'] = 'Башня';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Камера ГИБДД';
$app_list_strings['marker_image_list']['train'] = 'Поезд';
$app_list_strings['marker_image_list']['tram'] = 'Трамвай';
$app_list_strings['marker_image_list']['truck'] = 'Грузовик';
$app_list_strings['marker_image_list']['tuesday'] = 'Вторник';
$app_list_strings['marker_image_list']['tunnel'] = 'Туннель';
$app_list_strings['marker_image_list']['turn_left'] = 'Повернуть налево';
$app_list_strings['marker_image_list']['turn_right'] = 'Повернуть направо';
$app_list_strings['marker_image_list']['university'] = 'Университет';
$app_list_strings['marker_image_list']['up'] = 'Вверх';
$app_list_strings['marker_image_list']['up_left'] = 'Верхний левый';
$app_list_strings['marker_image_list']['up_right'] = 'Верхний правый';
$app_list_strings['marker_image_list']['up_then_left'] = 'Вверх и налево';
$app_list_strings['marker_image_list']['up_then_right'] = 'Вверх и направо';
$app_list_strings['marker_image_list']['vespa'] = 'Скутер';
$app_list_strings['marker_image_list']['video'] = 'Видеотехника';
$app_list_strings['marker_image_list']['villa'] = 'Особняк';
$app_list_strings['marker_image_list']['water'] = 'Вода';
$app_list_strings['marker_image_list']['waterfall'] = 'Водопад';
$app_list_strings['marker_image_list']['watermill'] = 'Мельница (водяная)';
$app_list_strings['marker_image_list']['waterpark'] = 'Аквапарк';
$app_list_strings['marker_image_list']['watertower'] = 'Водонапорная башня';
$app_list_strings['marker_image_list']['wednesday'] = 'Среда';
$app_list_strings['marker_image_list']['wifi'] = 'Wi-Fi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Ветротурбина';
$app_list_strings['marker_image_list']['windmill'] = 'Мельница (ветровая)';
$app_list_strings['marker_image_list']['winery'] = 'Винный завод';
$app_list_strings['marker_image_list']['work_office'] = 'Офис';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Объект всемирного наследия';
$app_list_strings['marker_image_list']['zoo'] = 'Зоопарк';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Сотрудник отсутствует';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'Сотрудник занят';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Отложенные звонки';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Заполните следующие поля:';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Дата:';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Причина:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Укажите правильную дату';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Укажите причину, по которой звонок отложен';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Отложенные звонки';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'История дозвона';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Попыток дозвона';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Расширенные настройки безопасности';
$app_strings['LBL_SECURITYGROUP'] = 'Группы пользователей';
$app_strings['LBL_ROLE'] = 'Роль';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Серверы исходящей почты (SMTP)';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'Внешнее OAuth соединение';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'Внешний OAuth провайдер';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'Facebook';
$app_strings['TWITTER_USER_C'] = 'Twitter';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Подробности';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Фильтр';

$app_strings['LBL_COLLECTION_TYPE'] = 'Тип';

$app_strings['LBL_ADD_TAB'] = 'Добавить страницу';
$app_strings['LBL_EDIT_TAB'] = 'Удалить страницу';
$app_strings['LBL_SUITE_DASHBOARD'] = 'ДОСКА SUITECRM';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Название страницы:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Количество колонок на странице:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Вы действительно хотите удалить страницу';
$app_strings['LBL_DELETE_DASHBOARD2'] = '?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Добавление новой страницы на закладку';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Удаление страницы с закладки';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Переименование страницы';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ДЕЙСТВИЯ';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Задачи',
    'Meetings' => 'Встречи',
    'Calls' => 'Звонки',
    'Notes' => 'Заметки',
    'Emails' => 'E-mail'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Редактор фрагментов шаблонов';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "Данные редактируемого поля не сохранены. При нажатии на кнопку ОК все изменённые данные будут утеряны, при нажатии на кнопку 'Отмена' вы сможете продолжить редактирование поля";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "Ошибка получения данных. Вероятно, сеанс закончился и необходимо заново войти в систему";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'График работы';
$app_list_strings['business_hours_list']['0'] = '0:00';
$app_list_strings['business_hours_list']['1'] = '1:00';
$app_list_strings['business_hours_list']['2'] = '2:00';
$app_list_strings['business_hours_list']['3'] = '3:00';
$app_list_strings['business_hours_list']['4'] = '4:00';
$app_list_strings['business_hours_list']['5'] = '5:00';
$app_list_strings['business_hours_list']['6'] = '6:00';
$app_list_strings['business_hours_list']['7'] = '7:00';
$app_list_strings['business_hours_list']['8'] = '8:00';
$app_list_strings['business_hours_list']['9'] = '9:00';
$app_list_strings['business_hours_list']['10'] = '10:00';
$app_list_strings['business_hours_list']['11'] = '11:00';
$app_list_strings['business_hours_list']['12'] = '12:00';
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
$app_list_strings['day_list']['Monday'] = 'Понедельник';
$app_list_strings['day_list']['Tuesday'] = 'Вторник';
$app_list_strings['day_list']['Wednesday'] = 'Среда';
$app_list_strings['day_list']['Thursday'] = 'Четверг';
$app_list_strings['day_list']['Friday'] = 'Пятница';
$app_list_strings['day_list']['Saturday'] = 'Суббота';
$app_list_strings['day_list']['Sunday'] = 'Воскресенье';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Письмо';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Правовая информация';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Книжная';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Альбомная';


$app_list_strings['moduleList']['SurveyResponses'] = 'Ответы анкетирования';
$app_list_strings['moduleList']['Surveys'] = 'Анкеты';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Ответы на вопросы анкеты';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Вопросы анкеты';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Параметры вопроса анкеты';
$app_list_strings['survey_status_list']['Draft'] = 'Черновик';
$app_list_strings['survey_status_list']['Public'] = 'Опубликована';
$app_list_strings['survey_status_list']['Closed'] = 'Закрыто';
$app_list_strings['surveys_question_type']['Text'] = 'Текст';
$app_list_strings['surveys_question_type']['Textbox'] = 'Текстовое поле';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Флажок';
$app_list_strings['surveys_question_type']['Radio'] = 'Радио';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Раскрывающийся список';
$app_list_strings['surveys_question_type']['Multiselect'] = 'Выбрать несколько';
$app_list_strings['surveys_question_type']['Matrix'] = 'Матрица';
$app_list_strings['surveys_question_type']['DateTime'] = 'Дата и время';
$app_list_strings['surveys_question_type']['Date'] = 'Дата';
$app_list_strings['surveys_question_type']['Scale'] = 'Шкала';
$app_list_strings['surveys_question_type']['Rating'] = 'Рейтинг:';
$app_list_strings['surveys_matrix_options'][0] = 'Удовлетворены';
$app_list_strings['surveys_matrix_options'][1] = 'Ни так, ни эдак';
$app_list_strings['surveys_matrix_options'][2] = 'Неудовлетворены';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Ваш выбор ожидает подтверждения, подтверждение не отправлено';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Подтверждающее письмо не отправлено';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Ваш выбор ожидает подтверждения, подтверждение отправлено';
$app_strings['LBL_OPT_IN'] = 'Выбранный';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Выбор подтверждён';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Кол-во отписок';
$app_strings['LBL_OPT_IN_INVALID'] = 'Недействительно';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Выкл.',
    'opt-in' => 'Выбрать среди',
    'confirmed-opt-in' => 'Выбор подтверждён'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Отказаться',
    'opt-in' => 'Выбрать среди',
    'confirmed-opt-in' => 'Выбор подтверждён'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'Подтверждающее письмо добавлено в очередь отправки для адреса эл. почты %s. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Невозможно отправить письмо на неподтверждённый адрес %s. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = 'Адрес эл. почты %s не содержит допустимого Id. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Не получилось пройти двухфакторную аутентификацию';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'Код двухфактурной аутентификации отправлен.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Код двухфакторной аутентификации НЕ отправлен.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Спасибо за проявленный интерес.';

$app_strings['ERR_IP_CHANGE'] = 'Ваш сеанс работы был завершен, так как изменился IP адрес.';
$app_strings['ERR_RETURN'] = 'Вернуться назад';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Предоставление Пароля',
    'client_credentials' => 'Учетные данные',
    'implicit' => 'Неявные',
    'authorization_code' => 'Код авторизации'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => ' минут(ы) ',
    'hour' => ' час.',
    'day' => 'дней',
    'week' => 'недели',
    'month' => 'месяц',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Поиск (новый)',
    'UnifiedSearch' => 'Глобальный унифицированный поиск (старый)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Персональная',
    'shared' => 'Сводный',
    'group' => 'Групповая',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'Соединение установлено',
    'failed' => 'Неудачно',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'В процессе исполнения',
    'success' => 'Success',
    'warning' => 'Предупреждение',
    'error' => 'Ошибка',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'All meetings synced.',
    'up_to_date' => 'No new meetings to sync.',
    'meetings_failed' => 'Some meetings failed to sync. Check logs.',
    'sync_partial' => 'Some meetings synced. More pending due to limits.',
    'sync_failed' => 'No meetings synced. Check logs.',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'Ошибка API JSON';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'Произошла ошибка API JSON.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'Версия Api: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Пожалуйста, убедитесь, что вы заполните необходимые поля';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'JSON API ожидает, что тело запроса быть JSON';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Не удалось проверить запрос полезных данных Api Json';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Не удалось проверить ответ полезных данных Api Json';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'JSON API не может найти ресурс';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'JSON API ожидает, что заголовок "Принять", является application/vnd.api+json';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'JSON API ожидает, что заголовок "Content-Type", является application/vnd.api+json';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'Уведомления на рабочем столе теперь включены для этого браузера.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'Уведомления рабочего стола отключены для данного браузера. Используйте настройки вашего браузера чтобы включить их снова.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'Этот браузер не поддерживает уведомления на рабочем столе.';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'Произошла ошибка: ';
$app_strings['LBL_CLICK_HERE'] = 'Нажмите здесь';
$app_strings['LBL_TO_CONTINUE'] = ' для продолжения.';
$app_strings['LBL_OPT_OUT'] = 'Отказаться';
$app_strings['LBL_INVALID_EMAIL'] = 'Недействительно';
$app_strings['LBL_PRIMARY'] = 'Основной ';
$app_strings['LBL_EMAIL_ADDRESS'] = 'Адрес электронной почты';

$app_strings['IMAP_HANDLER_ERROR'] = 'Ошибка: {error}; ключ был: "{key}".';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: тестовые параметры изменены на "{key}"';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Недопустимый запрос, используйте значение "{var}".';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Произошла неизвестная ошибка, ключ "{key}" не сохраняются.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Параметры тестирования не существует.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Ключ не найден.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Ошибка сохранения ключа.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Неизвестная ошибка';
$app_strings['LBL_SEARCH_TITLE']                   = 'Найти';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Введите критерии поиска';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Найти';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Найти';
$app_strings['LBL_SEARCH_QUERY']                   = 'Поисковой запрос: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Results per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Движок: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Всего результатов: ';
$app_strings['LBL_SEARCH_PREV'] = 'Пред.';
$app_strings['LBL_SEARCH_NEXT'] = 'Далее';
$app_strings['LBL_SEARCH_PAGE'] = 'Страница ';
$app_strings['LBL_SEARCH_OF'] = ' из ';
$app_strings['LBL_INSIGHTS'] = 'Прогнозы';
$app_strings['LBL_CHARTS'] = 'Диаграммы';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Диаграмма не найдена';
$app_strings['LBL_NO_DATA'] = 'Данные отсутствуют';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Произошла ошибка при получении метаданных';
$app_strings['LBL_TOTAL'] = 'Итоговая строка';
$app_strings['LBL_ACTIONS'] = 'Действия';
$app_strings['LBL_SELECT_SUBPANEL_BANNER'] = 'Выберите субпанели для просмотра';
$app_strings['LBL_SELECT_ITEM'] = 'Выберите элемент';
$app_strings['LBL_ITEMS_SELECTED'] = 'items selected';
$app_strings['LBL_WIDGET_NOT_FOUND'] = 'Виджет не найден';
$app_strings['LBL_BAD_CONFIG'] = 'Некорректная конфигурация';
$app_strings['LBL_CONFIG_BAD_CONTEXT'] = 'Неверная конфигурация: контекст неправильно настроен';
$app_strings['LBL_CONFIG_NO_CONFIG'] = 'Некорректная конфигурация: отсутствует конфигурация';
$app_strings['LBL_CONFIG_NO_STATISTICS_KEY'] = 'Некорректная конфигурация: отсутствует ключ статистики';
$app_strings['LBL_STATISTIC_ERROR'] = 'Ошибка загрузки статистики';
$app_strings['LBL_STATISTIC_ERROR_DESC'] = 'Ошибка загрузки статистики';
$app_strings['LBL_STATISTIC_ERROR_DESC_TOOLTIP'] = 'Ошибка загрузки статистики. Обратитесь к администратору';
$app_strings['LBL_AVERAGE_CLOSED_WON_PER_YEAR'] = 'Средняя вероятность победы в год';
$app_strings['LBL_OPPORTUNITIES_TOTAL'] = 'Общая стоимость сделки';
$app_strings['LBL_CASE_TOTAL_DAYS_OPEN'] = 'Открыто дней всего';
$app_strings['LBL_DAYS_OPEN'] = 'Открыто дней';
$app_strings['LBL_DAYS_IN_SALE_STAGE'] = 'DAY(S) THIS OPPORTUNITY HAS BEEN AT THIS SALES STAGE';
$app_strings['LBL_STAT_DAYS'] = 'Дней(дня)';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'Закрыто за год';
$app_strings['LBL_WAS_OPEN'] = 'Это дело было открыто для';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'Это дело открыто для';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'Количество обращений на аккаунт';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'Total Cases For This Account';
$app_strings['LBL_NONE_OUTSTANDING'] = 'Нет';
$app_strings['LBL_VALIDATION_ERROR_REQUIRED'] = 'Отсутствует обязательное поле: {{fields.field.label}}';
$app_strings['LBL_VALIDATION_ERROR_ATTACHMENT'] = 'File attachment(s) not valid.';
$app_strings['LBL_VALIDATION_ERROR_CURRENCY_FORMAT'] = "Неверный формат валюты. Ожидается: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_INT_FORMAT'] = "Неверный формат int. Ожидается: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_FLOAT_FORMAT'] = "Неверный формат с плавающей запятой. Ожидается: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATE_FORMAT'] = "Неверный формат даты. Ожидается: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATETIME_FORMAT'] = "Неверный формат даты и времени. Ожидается: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_UNSUBSCRIBE_LINK'] = "Non-Transactional Emails must contain an unsubscribe link. Please add an opt out tracker, '{{ unsubscribe_link }}' or select the icon: ";
$app_strings['LBL_VALIDATION_ERROR_REMOVE_UNSUBSCRIBE_LINK'] = "Transactional Emails must NOT contain an unsubscribe link. Please remove '{{ unsubscribe_link }}'";
$app_strings['LBL_VALIDATION_ERROR_EMAIL_FORMAT'] = "Неверный формат электронной почты. Ожидается: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_PHONE_FORMAT'] = "Неверный формат телефона.";
$app_strings['LBL_VALIDATION_ERROR_MIN'] = "Неверное значение. Значение должно быть больше или равно '{{context.min}}'";
$app_strings['LBL_VALIDATION_ERROR_VERSIONING'] = "Invalid format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_MAX'] = "Неверное значение. Значение должно быть меньше или равно '{{context.max}}'";
$app_strings['LBL_MULTIPLE_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Only one Valid Email Address should be marked as primary";
$app_strings['LBL_DUPLICATE_EMAIL_VALIDATION_ERROR'] = "Повторяющиеся адреса электронной почты не допускаются";
$app_strings['LBL_NO_PRIMARY_EMAIL_VALIDATION_ERROR'] = "One Valid Email Address should be marked as primary";
$app_strings['LBL_NO_EM_ID'] = 'Unable to get Email Marketing ID';
$app_strings['LBL_VALIDATION_ERRORS'] = 'Есть ошибки проверки, невозможно выполнить действие.';
$app_strings['LBL_LOADING_IN_PROGRESS'] = 'The calculation is currently in progress, please wait a few moments before trying again.';
$app_strings['LBL_SELECT_EMAIL_FOR_TEST'] = 'Please Select Targets/ Users or Enter an Email';
$app_strings['LBL_TYPE_TO_SEARCH'] = 'Введите для поиска...';
$app_strings['LBL_SEARCHING'] = 'Поиск...';
$app_strings['LBL_NOT_FOUND'] = 'Не найден.';
$app_strings['LBL_SEARCH_ERROR'] = 'Ошибка поиска.';
$app_strings['LBL_FOUND'] = 'Найдено';
$app_strings['LBL_GET_RECORD_LIST_ERROR'] = 'Ошибка при получении записей';
$app_strings['LBL_NUMBER_OF_RECORDS'] = 'Количество записей';
$app_strings['LBL_FORWARD_SLASH'] = '/';
$app_strings['LBL_CASES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_INVOICES_INSIGHT'] = ' {{fields.invoices.value}} ( {{fields.default.value}} )';
$app_strings['LBL_CONTRACT_RENEWAL_TOOLTIP'] = 'Дата следующего продления контракта';
$app_strings['LBL_INVOICES_OVERDUE_TOOLTIP'] = 'Общее количество просроченных счетов';
$app_strings['LBL_ACTIVITIES_NEXT_DATE_TOOLTIP'] = 'Дата следующего взаимодействия';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED_TOOLTIP'] = 'Дата самой последней полученной кампании';
$app_strings['LBL_OPEN_CASES_COUNT_TOOLTIP'] = 'Общее количество открытых обращений';
$app_strings['LBL_EVENTS_LAST_DATE_TOOLTIP'] = 'Дата последнего события';
$app_strings['LBL_HISTORY_LAST_DATE_TOOLTIP'] = 'Дата последнего взаимодействия';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM_TOOLTIP'] = 'Общая сумма сделок';
$app_strings['LBL_QUOTES_EXPIRY_TOOLTIP'] = 'Дата следующего истечения котировки';
$app_strings['LBL_DEFAULT_TOTAL_TOOLTIP'] = 'Общее количество записей';
$app_strings['LBL_CONTRACT_RENEWAL'] = 'Дата продления';
$app_strings['LBL_INVOICES_OVERDUE'] = 'Всего просрочено';
$app_strings['LBL_ACTIVITIES_NEXT_DATE'] = 'Дата следующего мероприятия';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED'] = 'Последний раз участвовал';
$app_strings['LBL_OPEN_CASES_COUNT'] = 'Открытые обращения';
$app_strings['LBL_EVENTS_LAST_DATE'] = 'Последнее посещенное мероприятие';
$app_strings['LBL_HISTORY_LAST_DATE'] = 'Последняя точка соприкосновения';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM'] = 'Общая стоимость';
$app_strings['LBL_QUOTES_EXPIRY'] = 'Дата следующего истечения срока';
$app_strings['LBL_DEFAULT_TOTAL'] = 'Итоговая строка';
$app_strings['AOS_Contracts'] = 'Договоры';
$app_strings['AOS_Quotes'] = 'Предложения';
$app_strings['AOS_Invoices'] = 'Счета';
$app_strings['LBL_PHOTO'] = 'Фото';
$app_strings['LBL_CASE_UPDATES'] = 'Обновления обращения';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Обновление обращения отправлено';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Создать';
$app_strings['LBL_CLEAR_FILTER'] = 'Clear Filter';
$app_strings['LBL_QUICK_FILTERS'] = 'Быстрые фильтры';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'Фильтр успешно сохранен';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'ID фильтра не определен';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Вы хотите продолжить действие?';
$app_strings['LBL_SHOW_MORE'] = 'Показать больше';
$app_strings['LBL_SHOW_LESS'] = 'Показать меньше';
$app_strings['LBL_LOAD_MORE'] = 'Загрузить ещё';
$app_strings['LBL_EMPTY'] = '-- Empty --';
$app_strings['LBL_OPERATOR'] = 'Оператор сравнения';
$app_strings['LBL_START'] = 'Начало';
$app_strings['LBL_END'] = 'Конец';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Плохая конфигурация';


$app_strings['LBL_ACTION_SUCCESS'] = 'Действие выполнено успешно';

$app_strings['LBL_YES'] = 'Да';
$app_strings['LBL_NO'] = 'Нет';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Восходящая';
$app_list_strings['sort_order']['desc'] = 'Нисходящая';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Ссылка';
$app_strings['LBL_LINK_UNLINK'] = 'Link / Unlink';
$app_strings['LBL_SAVE'] = 'Сохранить';
$app_strings['LBL_UNLINK_RECORD'] = 'Отменить связь с записью';
$app_strings['LBL_DELETE_RECORD'] = 'Delete Record';
$app_strings['LBL_EDIT_RECORD'] = 'Редактировать запись';
$app_strings['LBL_UNLINK_RELATIONSHIP_CONFIRM'] = 'Вы действительно хотите отменить связь с этой записью? Только отношения будут разорваны. Запись не будет удалена.';
$app_strings['LBL_UNLINK_RELATIONSHIP_SUCCESS'] = 'Запись успешно отключена.';
$app_strings['LBL_UNLINK_RELATIONSHIP_FAILED'] = 'При отмене связи с этой записью произошла ошибка.';
$app_strings['LBL_ALL_RECORDS_UNLINKED'] = 'All records unlinked successfully';
$app_strings['LBL_SOME_RECORDS_UNLINKED_FAILED'] = 'There was an issue unlinking some records. See the logs for more.';
$app_strings['LBL_LINK_RELATIONSHIP_SUCCESS'] = 'Отношения установились успешно.';
$app_strings['LBL_LINK_RELATIONSHIP_FAILED'] = 'При связывании этого отношения произошла ошибка.';
$app_strings['LBL_MODULE_NOT_FOUND'] = 'Модуль не найден.';
$app_strings['LBL_RECORD_NOT_FOUND'] = 'Невозможно загрузить запись';
$app_strings['LBL_FILE_NOT_FOUND'] = 'Unable to load file';
$app_strings['LBL_RELATIONSHIP_LOAD_ERROR'] = 'Невозможно загрузить отношения';
$app_strings['LBL_NOT_LINKED'] = 'Невозможно отменить связь. Записи не связаны';
$app_strings['LBL_ACCESS_DENIED'] = 'В доступе отказано';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_SUCCESS'] = 'Записи успешно добавлены в целевой список.';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_FAILED'] = 'При добавлении записей в целевой список произошла ошибка.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_SUCCESS'] = 'Контакты успешно добавлены в целевой список.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_FAILED'] = 'При добавлении контактов в целевой список произошла ошибка.';
$app_strings['LBL_CHANGED_TO_TEXT'] = 'изменился на';
$app_strings['LBL_RECORD_CHANGED'] = 'Запись обновлена';
$app_strings['LBL_CREATE'] = "Создать";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'Использовать расширенный поиск';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'Использовать базовый поиск';
$app_strings['LBL_NO_MODULE_SELECTED'] = 'Модуль не выбран';
$app_strings['LBL_CLOSE_MENU'] = 'Закрыть меню';
$app_strings['LOGIN_INCORRECT'] = 'Неверный пароль. Пожалуйста, попробуйте снова.';
$app_strings['LOGIN_TOO_MANY_FAILED'] = 'Слишком много неудачных попыток входа. Пожалуйста, повторите позже.';

// PDF Engines
$app_strings['LBL_LEGACY_MPDF_ENGINE'] = 'Устаревший механизм MPDF';
$app_strings['LBL_TCPDF_ENGINE'] = 'Механизм TCPDF';


$app_strings['ERR_INVALID_FILE_NAME'] = 'Неверное имя файла';
$app_strings['LBL_LOGGER_VALID_FILENAME_CHARACTERS'] = 'Это может быть только буквенно-цифровые символы, плюс \'.\' , \'-\' и \'_\'';
$app_strings['LBL_LOGGER_INVALID_FILENAME'] = 'Неверное имя файла импорта';

$app_strings['LBL_PASSWORD_SET_NEW_VALUE_TO_RESET'] = 'Пароль установлен. Введите значение для установки нового пароля.';
$app_strings['LBL_VALUE_SET_PLACEHOLDER'] = 'Значение. Введите новое значение для изменения текущего.';

$app_strings['ERR_IMAP_OAUTH_CONNECTION_ERROR'] = 'Не удалось подключиться, используя OAuth логин, с сервером входящей почты. Для подключения: ';
$app_strings['WARN_OAUTH_TOKEN_SESSION_EXPIRED'] = 'Время IMAP OAuth сессии истекло. Пожалуйста, подключитесь снова: ';

$app_strings['ERR_OAUTH_CONNECTION_ERROR'] = 'Not able to connect using OAuth login. For connection: ';

$app_strings['LBL_KEY'] = 'Ключ';
$app_strings['LBL_VALUE'] = 'Значение';
$app_strings['LBL_OPTIONAL'] = 'Не обязательно';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Необязательно. Используйте специальную строку подключения';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Учётная запись исходящей почты';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Учётная запись исходящей почты';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'Системные иконки';
$app_strings['LBL_FROM_SYSTEM'] = 'Отправить из системы';
$app_strings['LBL_SIGNATURE'] = 'Подпись';
$app_strings['LBL_NEW_NOTIFICATION'] = "У вас  {{context.unread}} новых уведомлений";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Completed';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Completed With Failures';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Неудачно';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Due: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Notified: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Быстрые действия';
$app_strings['LBL_RELATIONSHIPS'] = 'Relationships';
$app_strings['LBL_SHOW_CC'] = 'Show Cc';
$app_strings['LBL_SHOW_BCC'] = 'Show Bcc';
$app_strings['LBL_CC'] = 'Cc';
$app_strings['LBL_BCC'] = 'Bcc';
$app_strings['LNK_NEW_EMAIL'] = 'New Email';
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
$app_strings['LBL_RELATED_TO'] = 'Связано с';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_LABEL'] = '{{fields.smtp_from_name}}';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_SUB_LABEL'] = '{{fields.smtp_from_addr}}';
$app_strings['LBL_SMALL'] = 'Small';
$app_strings['LBL_MEDIUM'] = 'Medium';
$app_strings['LBL_NORMAL'] = 'Normal';
$app_strings['LBL_LARGE'] = 'Large';
$app_strings['LBL_HUGE'] = 'Huge';
$app_strings['LBL_DEFAULT'] = 'Стандартная';
$app_strings['LBL_APPLY'] = 'Применить';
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
$app_strings['LBL_INSERT_TEMPLATE_VARIABLE'] = 'Insert Variable';
$app_strings['LBL_UNDERLINE'] = 'Underline';
$app_strings['LBL_STRIKETHROUGH'] = 'Strikethrough';
$app_strings['LBL_FONT_FACE'] = 'Font Face';
$app_strings['LBL_TEXT_SIZE'] = 'Text Size';
$app_strings['LBL_TEXT_COLOR'] = 'Text Color';
$app_strings['LBL_TEXT_HIGHLIGHT'] = 'Text Highlight';
$app_strings['LBL_LINK'] = 'Ссылка';
$app_strings['LBL_UNORDERED_LIST'] = 'Unordered List';
$app_strings['LBL_ORDERED_LIST'] = 'Ordered List';
$app_strings['LBL_QUOTE'] = 'Предложение';
$app_strings['LBL_UNQUOTE'] = 'Unquote';
$app_strings['LBL_ALIGN'] = 'Align';
$app_strings['LBL_ALIGN_LEFT'] = 'Left';
$app_strings['LBL_ALIGN_CENTER'] = 'Center';
$app_strings['LBL_ALIGN_RIGHT'] = 'Right';
$app_strings['LBL_JUSTIFY'] = 'Justify';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'Text Direction: Left to Right';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'Text Direction: Right to Left';
$app_strings['LBL_CLEAR_FORMATTING'] = 'Clear Formatting';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'Unsubscribe Link';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'Indent Text Left';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'Indent Text Right';

// Day and Time labels
$app_strings['LBL_SUN'] = 'Воскресенье';
$app_strings['LBL_MON'] = 'Понедельник';
$app_strings['LBL_TUE'] = 'Вторник';
$app_strings['LBL_WED'] = 'Среда';
$app_strings['LBL_THU'] = 'Четверг';
$app_strings['LBL_FRI'] = 'Пятница';
$app_strings['LBL_SAT'] = 'Суббота';
$app_strings['LBL_ALL'] = 'Every Day';
$app_strings['LBL_EVERY'] = 'Каждые';
$app_strings['LBL_ON_THE'] = 'On the';
$app_strings['LBL_RANGE'] = 'to';
$app_strings['LBL_FROM'] = 'От';
$app_strings['LBL_AND'] = 'и';
$app_strings['LBL_MINS'] = 'Min';
$app_strings['LBL_MINUTES'] = ' минут(ы) ';
$app_strings['LBL_HOUR'] = 'часов';
$app_strings['LBL_HOUR_SING'] = 'час';
$app_strings['LBL_OFTEN'] = 'As often as possible.';
$app_strings['LBL_MIN_MARK'] = 'minute mark';
$app_strings['LBL_INBOUND_EMAIL'] = 'Входящие E-mail';

$app_strings['LBL_LEGEND'] = 'Legend';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'Email Marketing is not Un Scheduled cannot schedule';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'Incorrect record id';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'Test Entries Deleted.';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'Unable to retrieve Email Marketing ID';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'Error Deleting Test Entries. See logs for more info';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'Section key not defined';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'Does a Bounce Email exist?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'Is Outbound Email Connected?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'Settings';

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
$app_strings['LBL_UNSUBSCRIBE'] = 'Unsubscribe';
$app_strings['LBL_INACTIVE'] = 'Неактивен';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'Charts and Subpanels currently displaying data generated from Test Emails.';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'File storage type not set for field. Unable to upload file.';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'File storage type is not valid for field. Unable to upload file.';
$app_strings['LBL_UPLOAD'] = 'Upload';
$app_strings['LBL_UPLOAD_FAILED'] = 'Upload failed, please try again later';
$app_strings['LBL_UPLOADING'] = 'Uploading';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'Upload from files';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Прикрепите документы';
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

$app_strings['LBL_DRAFTS'] = 'Черновики';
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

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
    'language_pack_name' => 'Монгол хэл (Mongolian) - MN',
    'moduleList' => array(
        'Home' => 'Нүүр',
        'ResourceCalendar' => 'Нөөцийн календар',
        'Contacts' => 'Харилцагчид',
        'Accounts' => 'Байгууллагууд',
        'Alerts' => 'Анхааруулга',
        'Opportunities' => 'Боломжууд /Opp/',
        'Cases' => 'Кейсүүд',
        'Notes' => 'Тэмдэглэлүүд',
        'Calls' => 'Дуудлагууд',
        'TemplateSectionLine' => 'Загвар Хязгаарлагч Шугам',
        'Calls_Reschedule' => 'Дуудлага Дахин Төлөвлөх',
        'Emails' => 'Е-мэйлүүд',
        'EAPM' => 'EAPM',
        'Meetings' => 'Уулзалтууд',
        'Tasks' => 'Ажлууд',
        'Calendar' => 'Календар',
        'Leads' => 'Сонирхогчид',
        'Currencies' => 'Вальют',
        'Activities' => 'Үйл ажиллагаа',
        'Bugs' => 'Прог-ын Алдаа',
        'Feeds' => 'RSS-зурвас',
        'iFrames' => 'Миний ВЭБ-үүд',
        'TimePeriods' => 'Хугацаа',
        'ContractTypes' => 'Гэрээний Төрлүүд',
        'Schedulers' => 'Төлөвлөгч',
        'Project' => 'Төслүүд',
        'ProjectTask' => 'Төслийн Ажлууд',
        'Campaigns' => 'Компанит ажлууд',
        'CampaignLog' => 'Компанит Ажлын Лог',
        'Documents' => 'Баримтууд',
        'DocumentRevisions' => 'Баримтын түүх',
        'Connectors' => 'Холбогч',
        'Roles' => 'Үүргүүд',
        'Notifications' => 'Мэдэгдлүүд',
        'Sync' => 'Синхрон хийх',
        'CalendarAccount' => 'Calendar Accounts',
        'Users' => 'Хэрэглэгчид',
        'Employees' => 'Ажилтнууд',
        'Administration' => 'Админы хэсэг',
        'ACLRoles' => 'Үүргүүд',
        'InboundEmail' => 'Inbound Email Accounts',
        'Releases' => 'Хувилбар',
        'Prospects' => 'Зорилт',
        'Queues' => 'Дараалал',
        'EmailMarketing' => 'Е-майл Маркетинг',
        'EmailTemplates' => 'E-мэйлийн Загварууд',
        'ProspectLists' => 'Зорилт - Жагсаалт',
        'SavedSearch' => 'Хадгалсан Хайлтууд',
        'UpgradeWizard' => 'Прог.Шинэчлэх',
        'Trackers' => 'Тракер',
        'TrackerSessions' => 'Тракерийн Сэшн',
        'TrackerQueries' => 'Тракерийн Асуулга',
        'FAQ' => 'Асуулт&Хариулт',
        'Newsletters' => 'Мэдээллийн хуудас',
        'SugarFeed' => 'Мэдээний зурвас',
        'SugarFavorites' => 'Дуртай',

        'OAuthKeys' => 'OAuth Хэрэглэгчийн Түлхүүр',
        'OAuthTokens' => 'OAuth Токен',
        'OAuth2Clients' => 'OAuth Клиент',
        'OAuth2Tokens' => 'OAuth Токен',
        'OAuth2AuthCodes' => 'OAuth Authorization Codes',
    ),

    'moduleListSingular' => array(
        'Home' => 'Нүүр',
        'Dashboard' => 'Хянах самбар',
        'Contacts' => 'Харилцагч',
        'Accounts' => 'Байгууллага',
        'Opportunities' => 'Боломж /Opp/',
        'Cases' => 'Кейс',
        'Notes' => 'Тэмдэглэл',
        'Calls' => 'Дуудлага',
        'Emails' => 'Е-мэйл',
        'EmailTemplates' => 'E-мэйлийн загвар',
        'Meetings' => 'Уулзалт',
        'Tasks' => 'Ажил',
        'Calendar' => 'Календар',
        'Leads' => 'Сонирхсон',
        'Activities' => 'Үйл ажиллагаа',
        'History' => 'Түүх',
        'Bugs' => 'Прог-ын Алдаа',
        'KBDocuments' => 'МСДокумент',
        'Feeds' => 'RSS-зурвас',
        'iFrames' => 'Миний ВЭБ-үүд',
        'TimePeriods' => 'Хугацаа',
        'Project' => 'Төсөл',
        'ProjectTask' => 'Төслийн Ажил',
        'Prospects' => 'Зорилт',
        'Campaigns' => 'Компанит ажил',
        'Documents' => 'Баримт',
        'Sync' => 'Синхрон хийх',
        'Users' => 'Хэрэглэгч',
        'SugarFavorites' => 'Дуртай',

    ),

    'checkbox_dom' => array(
        '' => '',
        '1' => 'Тийм',
        '2' => 'Үгүй',
    ),

    //e.g. en français 'Analyst'=>'Analyste',
    'account_type_dom' => array(
        '' => '',
        'Analyst' => 'Аналист',
        'Competitor' => 'Өрсөлдөгч',
        'Customer' => 'Үйлчлүүлэгч',
        'Integrator' => 'Интегратор',
        'Investor' => 'Хөрөнгө оруулагч',
        'Partner' => 'Хамтрагч',
        'Press' => 'Хэвлэл мэдээлэл',
        'Prospect' => 'Боломжит харилцагч',
        'Reseller' => 'Гэрээт борлуулагч',
        'Other' => 'Бусад',
    ),
    //e.g. en español 'Apparel'=>'Ropa',
    'industry_dom' => array(
        '' => '',
        'Apparel' => 'Бэлэн хувцас',
        'Banking' => 'Банс санхүү',
        'Biotechnology' => 'Биотехнологи',
        'Chemicals' => 'Хими',
        'Communications' => 'Харилцаа холбоо',
        'Construction' => 'Барилга',
        'Consulting' => 'Зөвлөх',
        'Education' => 'Боловсрол',
        'Electronics' => 'Электроник',
        'Energy' => 'Эрчим хүч',
        'Engineering' => 'Инженеринг',
        'Entertainment' => 'Урлаг',
        'Environmental' => 'Байгал орчин',
        'Finance' => 'Санхүү',
        'Government' => 'Төрийн байгууллага',
        'Healthcare' => 'Эрүүл мэнд',
        'Hospitality' => 'Үйлчилгээ',
        'Insurance' => 'Даатгал',
        'Machinery' => 'Машин тоног төхөөрөмж',
        'Manufacturing' => 'Үйлдвэрлэл',
        'Media' => 'Хэвлэл мэдээлэл',
        'Not For Profit' => 'Ашгийн бус',
        'Recreation' => 'Урлан, амралт, зугаалга, алжаал тайлах',
        'Retail' => 'Жижиглэн худалдаа',
        'Shipping' => 'Илгээмж',
        'Technology' => 'Технологи',
        'Telecommunications' => 'Харилцаа холбоо',
        'Transportation' => 'Тээвэр',
        'Utilities' => 'Хэрэглээ (цахилгаа, ус, бохир, цэвэрлэгээ гм)',
        'Other' => 'Бусад',
    ),
    'lead_source_default_key' => 'Өөрөө ирсэн',
    'lead_source_dom' => array(
        '' => '',
        'Cold Call' => 'Хүйтэн дуудлага',
        'Existing Customer' => 'Одоогийн хэрэглэгч',
        'Self Generated' => 'Өөрөө ирсэн',
        'Employee' => 'Ажилтан',
        'Partner' => 'Хамтрагч',
        'Public Relations' => 'Олон нийтийн харилцаа',
        'Direct Mail' => 'Шуудангийн захиа',
        'Conference' => 'Конференц',
        'Trade Show' => 'Үзэсгэлэн худалдаа',
        'Web Site' => 'Вэб сайт',
        'Word of mouth' => 'Ам дамжсан яриа',
        'Email' => 'Е-мэйл',
        'Campaign' => 'Компанит ажил',
        'Other' => 'Бусад',
    ),
    'opportunity_type_dom' => array(
        '' => '',
        'Existing Business' => 'Үйл ажиллагаа явуулж буй бизнес',
        'New Business' => 'Шинэ бизнес',
    ),
    'roi_type_dom' => array(
        'Revenue' => 'Борлуулалт',
        'Investment' => 'Хөрөнгө оруулалт',
        'Expected_Revenue' => 'Хүлээгдэж буй борлуулалт',
        'Budget' => 'Төсөв',

    ),
    'subpanel_pagination_type' => [
        'pagination' => 'Pagination',
        'load-more' => 'Load More'
    ],
    'listview_pagination_type' => [
        'pagination' => 'Pagination',
        'load-more' => 'Load More'
    ],
    'record_modal_pagination_type' => [
        'pagination' => 'Pagination',
        'load-more' => 'Load More'
    ],
    //Note:  do not translate opportunity_relationship_type_default_key
//       it is the key for the default opportunity_relationship_type_dom value
    'opportunity_relationship_type_default_key' => 'Гол шийдвэр гаргагч',
    'opportunity_relationship_type_dom' => array(
        '' => '',
        'Primary Decision Maker' => 'Гол шийдвэр гаргагч',
        'Business Decision Maker' => 'Бизнес талаас шийдвэр гаргагч',
        'Business Evaluator' => 'Бизнес талаас дүгнэлт гаргагч',
        'Technical Decision Maker' => 'Техник талаас дүгнэлт гаргагч',
        'Technical Evaluator' => 'Техник талаас дүгнэлт гаргагч',
        'Executive Sponsor' => 'Спонсорлох захирал',
        'Influencer' => 'Нөлөөлөгч хүн',
        'Other' => 'Бусад',
    ),
    //Note:  do not translate case_relationship_type_default_key
//       it is the key for the default case_relationship_type_dom value
    'case_relationship_type_default_key' => 'Гол холбоо барих',
    'case_relationship_type_dom' => array(
        '' => '',
        'Primary Contact' => 'Гол холбоо барих',
        'Alternate Contact' => 'Өөр холбоо барих',
    ),
    'payment_terms' => array(
        '' => '',
        'Net 15' => 'Net 15',
        'Net 30' => 'Net 30',
    ),
    'sales_stage_default_key' => 'Сонирхсон',
    'sales_stage_dom' => array(
        'Prospecting' => 'Сонирхсон',
        'Qualification' => 'Үнэлэлт дүгнэлт',
        'Needs Analysis' => 'Судлах хэрэгтэй',
        'Value Proposition' => 'Үнэ цэнэ хэлцэл',
        'Id. Decision Makers' => 'Шийдвэр гаргагч хайж байна',
        'Perception Analysis' => 'Реакцид анализ хийх',
        'Proposal/Price Quote' => 'Санал/Үнэ',
        'Negotiation/Review' => 'Тохиролцох/Ярилцах',
        'Closed Won' => 'Хаагдсан Амжилттай',
        'Closed Lost' => 'Хаагдсан Алдсан',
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
        'Call' => 'Дуудлага',
        'Meeting' => 'Уулзалт',
        'Task' => 'Ажил',
        'Email' => 'Е-мэйл',
        'Note' => 'Тэмдэглэл',
    ),
    'salutation_dom' => array(
        '' => '',
        'Mr.' => 'Ноён.',
        'Ms.' => 'Хатагтай.',
        'Mrs.' => 'Хатагтай.',
        'Miss' => 'Хатагтай.',
        'Dr.' => 'Доктор.',
        'Prof.' => 'Профессор.',
    ),

    'redirect_uri_type_dom' => [
        'pretty_url' => 'Pretty URL (/ep/)',
        'query_string' => 'Query String (index.php?entryPoint=)'
    ],

    //time is in seconds; the greater the time the longer it takes;
    'reminder_max_time' => 90000,
    'reminder_time_options' => array(
        60 => '1 минутын өмнө',
        300 => '5 минутын өмнө',
        600 => '10 минутын өмнө',
        900 => '15 минутын өмнө',
        1800 => '30 минутын өмнө',
        3600 => '1 цагийн өмнө',
        7200 => '2 цагийн өмнө',
        10800 => '3 цагийн өмнө',
        18000 => '5 цагийн өмнө',
        86400 => '1 өдрийн өмнө',
    ),

    // snooze for alerts
    'snooze_alert_timer' => array(
        60 => 'Snooze for 1 minute',
        300 => 'Snooze for 5 minutes',
        600 => 'Snooze for 10 minutes',
        900 => 'Snooze for 15 minutes',
        1800 => 'Snooze for 30 minutes',
        3600 => 'Snooze for 1 hour',
        7200 => 'Snooze for 2 hours',
        10800 => 'Snooze for 3 hours',
        18000 => 'Snooze for 5 hours',
        86400 => 'Snooze for 1 day',
    ),

    'snooze_alert_timer_simple' => array(
        60 => '1 min',
        300 => '5 mins',
        600 => '10 mins',
        900 => '15 mins',
        1800 => '30 mins',
        3600 => '1 цаг',
        7200 => '2 цаг',
        10800 => '3 цаг',
        18000 => '5 hours',
        86400 => '1 өдөр',
    ),

    'task_priority_default' => 'Дундаж',
    'task_priority_dom' => array(
        'High' => 'Өндөр',
        'Medium' => 'Дундаж',
        'Low' => 'Бага',
    ),
    'task_status_default' => 'Эхлээгүй',
    'task_status_dom' => array(
        'Not Started' => 'Эхлээгүй',
        'In Progress' => 'Ажиллаж байна',
        'Completed' => 'Дууссан',
        'Pending Input' => 'Шийдвэр хүлээж байна',
        'Deferred' => 'Хойшлуулсан',
    ),
    'meeting_status_default' => 'Төлөвлөсөн',
    'meeting_status_dom' => array(
        'Planned' => 'Төлөвлөсөн',
        'Held' => 'Болсон',
        'Not Held' => 'Болоогүй',
    ),
    'extapi_meeting_password' => array(
        'WebEx' => 'WebEx',
    ),
    'meeting_type_dom' => array(
        'Other' => 'Бусад',
        'Sugar' => 'SuiteCRM',
    ),
    'call_status_default' => 'Төлөвлөсөн',
    'call_status_dom' => array(
        'Planned' => 'Төлөвлөсөн',
        'Held' => 'Болсон',
        'Not Held' => 'Болоогүй',
    ),
    'call_direction_default' => 'Гарах дуудлага',
    'call_direction_dom' => array(
        'Inbound' => 'Ирсэн дуудлага',
        'Outbound' => 'Гарах дуудлага',
    ),
    'lead_status_dom' => array(
        '' => '',
        'New' => 'Шинэ',
        'Assigned' => 'Хуваарилсан',
        'In Process' => 'Ажиллаж байна',
        'Converted' => 'Хувиргасан',
        'Recycled' => 'Дахивар',
        'Dead' => '"Үхсэн"',
    ),
    'case_priority_default_key' => 'P2',
    'case_priority_dom' => array(
        'P1' => 'Өндөр',
        'P2' => 'Дундаж',
        'P3' => 'Бага',
    ),
    'user_type_dom' => array(
        'RegularUser' => 'Энгийн Хэрэглэгчид',
        'Administrator' => 'Администратор',
    ),
    'user_status_dom' => array(
        'Active' => 'Идэвхитэй',
        'Inactive' => 'Идэвхигүй',
    ),
    'user_factor_auth_interface_dom' => array(
        'FactorAuthEmailCode' => 'Е-Майл код',
    ),
    'employee_status_dom' => array(
        'Active' => 'Идэвхитэй',
        'Terminated' => 'Ажлаас гарсан',
        'Leave of Absence' => 'Чөлөөтэй',
    ),
    'messenger_type_dom' => array(
        '' => '',
        'MSN' => 'MSN',
        'Yahoo!' => 'Yahoo!',
        'AOL' => 'AOL',
    ),
    'project_task_priority_options' => array(
        'High' => 'Өндөр',
        'Medium' => 'Дундаж',
        'Low' => 'Low',
    ),
    'project_task_priority_default' => 'Дундаж',

    'project_task_status_options' => array(
        'Not Started' => 'Эхлээгүй',
        'In Progress' => 'Ажиллаж байна',
        'Completed' => 'Дууссан',
        'Pending Input' => 'Шийдвэр хүлээж байна',
        'Deferred' => 'Хойшлуулсан',
    ),
    'project_task_utilization_options' => array(
        '0' => 'байхгүй',
        '25' => '25',
        '50' => '50',
        '75' => '75',
        '100' => '100',
    ),

    'project_status_dom' => array(
        'Draft' => 'Ноорог',
        'In Review' => 'Хяналт хийгдэж байна',
        'Underway' => 'Хийгдэж байна',
        'On_Hold' => 'Хүлээгдсэн',
        'Completed' => 'Дууссан',
    ),
    'project_status_default' => 'Ноорог',

    'project_duration_units_dom' => array(
        'Days' => 'Өдөр',
        'Hours' => 'Цаг',
    ),

    'activity_status_type_dom' => array(
        '' => '--Байхгүй--',
        'active' => 'Идэвхитэй',
        'inactive' => 'Идэвхигүй',
    ),

    // Note:  do not translate record_type_default_key
    //        it is the key for the default record_type_module value
    'record_type_default_key' => 'Байгууллагууд',
    'record_type_display' => array(
        '' => '',
        'Accounts' => 'Байгууллага',
        'Opportunities' => 'Боломж /Opp/',
        'Cases' => 'Кейс',
        'Leads' => 'Сонирхсон',
        'Contacts' => 'Харилцагч', // cn (11/22/2005) added to support Emails

        'Bugs' => 'Прог-ын Алдаа',
        'Project' => 'Төсөл',

        'Prospects' => 'Зорилт',
        'ProjectTask' => 'Төслийн Ажил',

        'Tasks' => 'Ажил',

        'AOS_Contracts' => 'Гэрээ',
        'AOS_Invoices' => 'Нэхэмжлэх',
        'AOS_Quotes' => 'Үнийн санал',
        'AOS_Products' => 'Бараа бүтээгдэхүүн',

    ),

    'record_type_display_notes' => array(
        'Accounts' => 'Байгууллага',
        'Contacts' => 'Харилцагч',
        'Opportunities' => 'Боломж /Opp/',
        'Campaigns' => 'Компанит ажил',
        'Tasks' => 'Ажил',
        'Emails' => 'Е-мэйл',

        'Bugs' => 'Прог-ын Алдаа',
        'Project' => 'Төсөл',
        'ProjectTask' => 'Төслийн Ажил',
        'Prospects' => 'Зорилт',
        'Cases' => 'Кейс',
        'Leads' => 'Сонирхсон',

        'Meetings' => 'Уулзалт',
        'Calls' => 'Дуудлага',

        'AOS_Contracts' => 'Гэрээ',
        'AOS_Invoices' => 'Нэхэмжлэх',
        'AOS_Quotes' => 'Үнийн санал',
        'AOS_Products' => 'Бараа бүтээгдэхүүн',
    ),

    'parent_type_display' => array(
        'Accounts' => 'Байгууллага',
        'Contacts' => 'Харилцагч',
        'Tasks' => 'Ажил',
        'Opportunities' => 'Боломж /Opp/',

        'Bugs' => 'Прог-ын Алдаа',
        'Cases' => 'Кейс',
        'Leads' => 'Сонирхсон',

        'Project' => 'Төсөл',
        'ProjectTask' => 'Төслийн Ажил',

        'Prospects' => 'Зорилт',

        'AOS_Contracts' => 'Гэрээ',
        'AOS_Invoices' => 'Нэхэмжлэх',
        'AOS_Quotes' => 'Үнийн санал',
        'AOS_Products' => 'Бараа бүтээгдэхүүн',

    ),
    'parent_line_items' => array(
        'AOS_Quotes' => 'Үнийн Санал',
        'AOS_Invoices' => 'Нэхэмжлэх',
        'AOS_Contracts' => 'Гэрээ',
    ),
    'issue_priority_default_key' => 'Дундаж',
    'issue_priority_dom' => array(
        'Urgent' => 'Яаралтай',
        'High' => 'Өндөр',
        'Medium' => 'Дундаж',
        'Low' => 'Бага',
    ),
    'issue_resolution_default_key' => '',
    'issue_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Зөвшөөрсөн',
        'Duplicate' => 'Давхардсан',
        'Closed' => 'Хаагдсан',
        'Out of Date' => 'Хугацаа дууссан',
        'Invalid' => 'Хүчингүй',
    ),

    'issue_status_default_key' => 'Шинэ',
    'issue_status_dom' => array(
        'New' => 'Шинэ',
        'Assigned' => 'Хуваарилсан',
        'Closed' => 'Хаагдсан',
        'Pending' => 'Хүлээгдсэн',
        'Rejected' => 'Татгалзсан',
    ),

    'bug_priority_default_key' => 'Дундаж',
    'bug_priority_dom' => array(
        'Urgent' => 'Яаралтай',
        'High' => 'Өндөр',
        'Medium' => 'Дундаж',
        'Low' => 'Бага',
    ),
    'bug_resolution_default_key' => '',
    'bug_resolution_dom' => array(
        '' => '',
        'Accepted' => 'Зөвшөөрсөн',
        'Duplicate' => 'Давхардсан',
        'Fixed' => 'Засагдсан',
        'Out of Date' => 'Хугацаа дууссан',
        'Invalid' => 'Хүчингүй',
        'Later' => 'Дараа хийх',
    ),
    'bug_status_default_key' => 'Шинэ',
    'bug_status_dom' => array(
        'New' => 'Шинэ',
        'Assigned' => 'Хуваарилсан',
        'Closed' => 'Хаагдсан',
        'Pending' => 'Хүлээгдсэн',
        'Rejected' => 'Татгалзсан',
    ),
    'bug_type_default_key' => 'Прог-ын Алдаа',
    'bug_type_dom' => array(
        'Defect' => 'Дифэкт-Алдаа',
        'Feature' => 'Шинэ функц',
    ),
    'case_type_dom' => array(
        'Administration' => 'Админы хэсэг',
        'Product' => 'Бараа бүтээгдэхүүн',
        'User' => 'Хэрэглэгч',
    ),

    'source_default_key' => '',
    'source_dom' => array(
        '' => '',
        'Internal' => 'Дотоод',
        'Forum' => 'Форум',
        'Web' => 'Веб',
        'InboundEmail' => 'Е-мэйл',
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
        'Accounts' => 'Байгууллагууд',
        'Activities' => 'Үйл ажиллагаа',
        'Bugs' => 'Прог-ын Алдаа',
        'Calendar' => 'Календар',
        'Calls' => 'Дуудлагууд',
        'Campaigns' => 'Компанит ажлууд',
        'Cases' => 'Кейсүүд',
        'Contacts' => 'Харилцагчид',
        'Currencies' => 'Вальют',
        'Dashboard' => 'Хянах самбар',
        'Documents' => 'Баримтууд',
        'Emails' => 'Е-мэйлүүд',
        'Feeds' => 'Мэдээ',
        'Forecasts' => 'Урьдчилсан төлөв',
        'Help' => 'Тусламж',
        'Home' => 'Нүүр',
        'Leads' => 'Сонирхогчид',
        'Meetings' => 'Уулзалтууд',
        'Notes' => 'Тэмдэглэлүүд',
        'Opportunities' => 'Боломжууд /Opp/',
        'Outlook Plugin' => 'Outlook Plugin',
        'Projects' => 'Төслүүд',
        'Quotes' => 'Үнийн Санал',
        'Releases' => 'Хувилбар',
        'RSS' => 'RSS-зурвас',
        'Studio' => 'Студио',
        'Upgrade' => 'Шинэчлэх',
        'Users' => 'Хэрэглэгчид',
    ),
    /*Added entries 'Queued' and 'Sending' for 4.0 release..*/
    'campaign_status_dom' => array(
        'Planning' => 'Төлөвлөж байна',
        'Active' => 'Идэвхитэй',
        'Inactive' => 'Идэвхигүй',
        'Complete' => 'Дууссан',
        //'In Queue' => 'In Queue',
        //'Sending' => 'Sending',
    ),
    'campaign_type_dom' => array(
        '' => '',
        'Telesales' => 'Утсан борлуулалт',
        'Mail' => 'Уламжлалт шуудан',
        'Email' => 'Е-мэйл',
        'Print' => 'Хэвлэх',
        'Web' => 'Веб',
        'Radio' => 'Радио',
        'Television' => 'ТВ',
        'NewsLetter' => 'Мэдээллийн хуудас',
        'Survey' => 'Судалгаа',
    ),

    'newsletter_frequency_dom' => array(
        '' => '',
        'Weekly' => 'Долоо хоног тутамд',
        'Monthly' => 'Сар тутамд',
        'Quarterly' => 'Улирал тутамд',
        'Annually' => 'Жил тутамд',
    ),

    'notifymail_sendtype' => array(
        'SMTP' => 'SMTP',
    ),
    'dom_cal_month_long' => array(
        '0' => '',
        '1' => '1-р сар',
        '2' => '2-р сар',
        '3' => '3-р сар',
        '4' => '4-р сар',
        '5' => '5-р сар',
        '6' => '6-р сар',
        '7' => '7-р сар',
        '8' => '8-р сар',
        '9' => '9-р сар',
        '10' => '10-р сар',
        '11' => '11-р сар',
        '12' => '12-р сар',
    ),
    'dom_cal_month_short' => array(
        '0' => '',
        '1' => '1-р сар',
        '2' => '2-р сар',
        '3' => '3-р сар',
        '4' => '4-р сар',
        '5' => '5-р сар',
        '6' => '6-р сар',
        '7' => '7-р сар',
        '8' => '8-р сар',
        '9' => '9-р сар',
        '10' => '10-р сар',
        '11' => '11-р сар',
        '12' => '12-р сар',
    ),
    'dom_cal_day_long' => array(
        '0' => '',
        '1' => 'Ням',
        '2' => 'Даваа',
        '3' => 'Мягмар',
        '4' => 'Лхагва',
        '5' => 'Пүрэв',
        '6' => 'Баасан',
        '7' => 'Бямба',
    ),
    'dom_cal_day_short' => array(
        '0' => '',
        '1' => 'Ня',
        '2' => 'Да',
        '3' => 'Мя',
        '4' => 'Лх',
        '5' => 'Пү',
        '6' => 'Ба',
        '7' => 'Бя',
    ),
    'dom_meridiem_lowercase' => array(
        'am' => 'am',
        'pm' => 'pm',
    ),
    'dom_meridiem_uppercase' => array(
        'AM' => 'AM',
        'PM' => 'PM',
    ),

    'dom_inbound_email_account_types' => [
        'personal' => 'Хувийн',
        'group' => 'Групп',
        'bounce' => 'Bounce',
    ],

    'dom_inbound_email_auth_types' => [
        'basic' => 'Basic Auth',
        'oauth' => 'OAuth',
    ],

    'dom_outbound_email_auth_types' => [
        'no_auth' => 'No Auth',
        'basic' => 'Basic Auth',
        'oauth' => 'OAuth',
    ],

    'dom_external_oauth_connection_types' => [
        'personal' => 'Хувийн',
        'group' => 'Групп',
    ],

    'dom_external_oauth_provider_types' => [
        'personal' => 'Хувийн',
        'group' => 'Групп',
    ],

    'dom_manual_migration_tasks_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_manual_migration_tasks_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Хүлээгдсэн',
        'running' => 'Ажиллаж байна',
        'failed' => 'Амжилтгүй',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Дууссан'
    ],

    'dom_processes_types' => [
        'background' => 'Background Process',
        'immediate' => 'Immediate',
    ],

    'dom_processes_statuses' => [
        'initial' => 'Initial',
        'pending' => 'Хүлээгдсэн',
        'running' => 'Ажиллаж байна',
        'failed' => 'Амжилтгүй',
        'completed_with_failures' => 'Completed With Failures',
        'completed' => 'Дууссан'
    ],

    'dom_async_task_phases' => [
        '' => '',
        'queueing' => 'Queueing',
        'processing' => 'Processing',
        'finalizing' => 'Finalizing',
        'completed' => 'Дууссан',
    ],

    'dom_outbound_email_account_types' => [
        'user' => 'Хувийн',
        'group' => 'Групп',
        'system' => 'Систем',
        'system-override' => 'System Override',
    ],

    'dom_inbound_email_account_status' => [
        'Active' => 'Идэвхитэй',
        'Inactive' => 'Идэвхигүй',
    ],

    'dom_email_body_filtering_option' => [
      'multi' => 'Multi Word Search',
      'single' => 'Single Word Search',
    ],

    'dom_email_types' => array(
        'out' => 'Илгээсэн',
        'archived' => 'Архивлагдсан',
        'draft' => 'Ноорог',
        'inbound' => 'Ирсэн мэйл',
        'campaign' => 'Компанит ажил',
    ),
    'dom_email_status' => array(
        'archived' => 'Архивлагдсан',
        'closed' => 'Хаагдсан',
        'draft' => 'Ноорог байдалтай',
        'read' => 'Уншсан',
        'replied' => 'Хариулсан',
        'sent' => 'Илгээсэн',
        'send_error' => 'Алдааг Илгээх',
        'unread' => 'Уншаагүй',
    ),
    'dom_email_archived_status' => array(
        'archived' => 'Архивлагдсан',
    ),

    'dom_email_server_type' => array(
        '' => '--Байхгүй--',
        'imap' => 'IMAP',
    ),
    'dom_mailbox_type' => array(/*''           => '--None Specified--',*/
        'pick' => '--Байхгүй--',
        'createcase' => 'Кейс Нээх',
        'bounce' => 'Хариутай Ажиллах',
    ),
    'dom_email_distribution' => array(
        '' => '--Байхгүй--',
        'direct' => 'Шууд Томилох',
        'roundRobin' => 'Циклээр давтах',
        'leastBusy' => 'Арай завтайд',
    ),
    'dom_email_errors' => array(
        1 => 'Шууд Тохоох үед зөвхөн нэг хэрэглэгч сонгоно.',
        2 => 'Шууд Тохоох үед зөвхөн сонгогдсон зүйлийг сонгоно.
You must assign Only Checked Items when Direct Assigning items.',
    ),
    'dom_email_bool' => array(
        'bool_true' => 'Тийм',
        'bool_false' => 'Үгүй',
    ),
    'dom_int_bool' => array(
        1 => 'Тийм',
        0 => 'Үгүй',
    ),
    'dom_int_bool_string' => array(
        '1' => 'Тийм',
        '0' => 'Үгүй',
    ),
    'dom_switch_bool' => array(
        'on' => 'Тийм',
        'off' => 'Үгүй',
        '' => 'Үгүй',
    ),

    'dom_email_link_type' => array(
        'sugar' => 'CRM-ийн Е-Майл',
        'mailto' => 'Өөр Е-Майл ПХ ашиглах',
    ),

    'dom_editor_type' => array(
        'none' => 'Шууд HTML',
        'tinymce' => 'TinyMCE',
    ),

    'dom_email_editor_option' => array(
        '' => 'Стандарт Е-Майлын Загвар',
        'html' => 'HTML Майл',
        'plain' => 'Текст Майл',
    ),

    'schedulers_times_dom' => array(
        'not run' => 'Цаг өнгөрсөн, Ажиллаагүй',
        'ready' => 'Бэлэн',
        'in progress' => 'Ажиллаж байна',
        'failed' => 'Амжилтгүй',
        'completed' => 'Дууссан',
        'no curl' => 'Not Run: No cURL available',
    ),

    'scheduler_status_dom' => array(
        'Active' => 'Идэвхитэй',
        'Inactive' => 'Идэвхигүй',
    ),

    'scheduler_period_dom' => array(
        'min' => 'Минут',
        'hour' => 'Цаг',
    ),
    'document_category_dom' => array(
        '' => '',
        'Marketing' => 'Маркетинг',
        'Knowledege Base' => 'Мэдлэгийн Сан (МС)',
        'Sales' => 'Борлуулалт',
    ),

    'email_category_dom' => array(
        '' => '',
        'Archived' => 'Архивлагдсан',
        // TODO: add more categories here...
    ),

    'document_subcategory_dom' => array(
        '' => '',
        'Marketing Collateral' => 'Маркетинг',
        'Product Brochures' => 'Барааны Танилцуулга Боршур',
        'FAQ' => 'Асуулт&Хариулт',
    ),

    'document_status_dom' => array(
        'Active' => 'Идэвхитэй',
        'Draft' => 'Ноорог',
        'FAQ' => 'Асуулт&Хариулт',
        'Expired' => 'Хугацаа дууссан',
        'Under Review' => 'Хянаж байгаа',
        'Pending' => 'Хүлээгдсэн',
    ),
    'document_template_type_dom' => array(
        '' => '',
        'mailmerge' => 'Мэйл Нэгтгэх',
        'eula' => 'EULA',
        'nda' => 'NDA - Нууц хадгалах гэрээ',
        'license' => 'Лицензийн гэрээ',
    ),
    'dom_meeting_accept_options' => array(
        'accept' => 'Зөвшөөрөх',
        'decline' => 'Татгалзах',
        'tentative' => 'Урьдчилсан',
    ),
    'dom_meeting_accept_status' => array(
        'accept' => 'Зөвшөөрсөн',
        'decline' => 'Татгалзсан',
        'tentative' => 'Урьдчилсан',
        'none' => 'Байхгүй',
    ),
    'duration_intervals' => array(
        '0' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ),
    'repeat_type_dom' => array(
        '' => 'Байхгүй',
        'Daily' => 'Өдөр тутам',
        'Weekly' => 'Долоо хоног тутамд',
        'Monthly' => 'Сар тутамд',
        'Yearly' => 'Жил тутамд',
    ),

    'repeat_intervals' => array(
        '' => '',
        'Daily' => 'өдөр',
        'Weekly' => 'долоо хоног',
        'Monthly' => 'сар',
        'Yearly' => 'жил',
    ),

    'duration_dom' => array(
        '' => 'Байхгүй',
        '900' => '15 минут',
        '1800' => '30 минут',
        '2700' => '45 минут',
        '3600' => '1 цаг',
        '5400' => '1.5 цаг',
        '7200' => '2 цаг',
        '10800' => '3 цаг',
        '21600' => '6 цаг',
        '86400' => '1 өдөр',
        '172800' => '2 өдөр',
        '259200' => '3 өдөр',
        '604800' => '1 долоо хоног',
    ),


//prospect list type dom
    'prospect_list_type_dom' => array(
        'default' => 'Өгөгдмөл',
        'seed' => 'Үр тариалах',
        'exempt_domain' => 'Хасах Жагсаалт - Домайнээр',
        'exempt_address' => 'Хасах Жагсаалт - Майл Хаягаар',
        'exempt' => 'Хасах Жагсаалт - ID-аар',
        'test' => 'Туршилт',
    ),

    'email_settings_num_dom' => array(
        '10' => '10',
        '20' => '20',
        '50' => '50',
    ),
    'email_marketing_status_dom' => array(
        '' => '',
        'active' => 'Идэвхитэй',
        'draft' => 'Ноорог',
        'scheduled' => 'Хуваарьт орсон',
        'pending_send' => 'Pending Send',
        'aborted' => 'Aborted',
        'sending' => 'Sending',
        'sent' => 'Илгээсэн',
        'paused' => 'Paused',
    ),
    'email_marketing_duplicate_dom' => [
        'email' => 'Prevent sending to duplicate records and email addresses',
        'record' => 'Prevent sending to duplicate records',
    ],
    'email_marketing_queueing_status_dom' => array(
        'not_started' => 'Эхлээгүй',
        'in_progress' => 'Ажиллаж байна',
        'finished' => 'Finished',
    ),
    'email_marketing_type_dom' => array(
        'legacy' => 'Legacy',
        'marketing' => 'Маркетинг',
        'survey' => 'Судалгаа',
        'transactional' => 'Transactional',
    ),

    'campainglog_activity_type_dom' => array(
        '' => '',
        'targeted' => 'Sent/Attempted',
        'send error' => 'Алдаа, Бусад',
        'invalid email' => 'Алдаа, Буруу майл хаяг',
        'link' => 'Линк дээр дарсан',
        'viewed' => 'Майл Үзсэн',
        'removed' => 'Хассан',
        'lead' => 'Сонирхогч Үүссэн',
        'contact' => 'Харилцагч Үүссэн',
        'blocked' => 'Хаяг, домайнээр хассан',
        'Survey' => 'Survey answered',
    ),

    'campainglog_target_type_dom' => array(
        'Contacts' => 'Харилцагчид',
        'Users' => 'Хэрэглэгчид',
        'Prospects' => 'Зорилт',
        'Leads' => 'Сонирхогчид',
        'Accounts' => 'Байгууллагууд',
    ),
    'merge_operators_dom' => array(
        'like' => 'Агуулсан',
        'exact' => 'Яг таарсан',
        'start' => 'Эхлэл',
    ),

    'custom_fields_importable_dom' => array(
        'true' => 'Тийм',
        'false' => 'Үгүй',
        'required' => 'Шаардлагатай',
    ),

    'custom_fields_merge_dup_dom' => array(
        0 => 'Идэвхгүй',
        1 => 'Идэвхтэй',
        2 => 'Шүүлтүүр',
        3 => 'Default selected filter',
        4 => 'Only filter',
    ),

    'projects_priority_options' => array(
        'high' => 'Өндөр',
        'medium' => 'Дундаж',
        'low' => 'Бага',
    ),

    'projects_status_options' => array(
        'notstarted' => 'Эхлээгүй',
        'inprogress' => 'Ажиллаж байна',
        'completed' => 'Дууссан',
    ),
    // strings to pass to Flash charts
    'chart_strings' => array(
        'expandlegend' => 'Тайлбар томсгох',
        'collapselegend' => 'Тайлбар багасгах',
        'clickfordrilldown' => 'Дарж нарийвчлан харах',
        'detailview' => 'Дэлгэрэнгүй...',
        'piechart' => 'Дугуй диаграм',
        'groupchart' => 'Групп Диаграм',
        'stackedchart' => 'Давхардсан диаграм',
        'barchart' => 'Баганат диаграм',
        'horizontalbarchart' => 'Хэвтээ баганат диаграм',
        'linechart' => 'Шугаман диаграм',
        'noData' => 'Өгөгдөл байхгүй',
        'print' => 'Хэвлэх',
        'pieWedgeName' => 'хэсэг',
    ),
    'release_status_dom' => array(
        'Active' => 'Идэвхитэй',
        'Inactive' => 'Идэвхигүй',
    ),
    'email_settings_for_ssl' => array(
        '0' => '',
        '1' => 'SSL',
        '2' => 'TLS',
    ),
    'import_enclosure_options' => array(
        '\'' => 'Дан Апостроф (\')',
        '"' => 'Хос Апостроф (")',
        '' => 'Байхгүй',
        'other' => 'Бусад:',
    ),
    'import_delimeter_options' => array(
        ',' => ',',
        ';' => ';',
        '\t' => '\t',
        '.' => '.',
        ':' => ':',
        '|' => '|',
        'other' => 'Бусад:',
    ),
    'link_target_dom' => array(
        '_blank' => 'Шинэ цонх',
        '_self' => 'Энэ цонхонд',
    ),
    'dashlet_auto_refresh_options' => array(
        '-1' => 'Бүү авто-шинэчил',
        '30' => '30 сек тутамд',
        '60' => '1 мин тутамд',
        '180' => '3 мин тутамд',
        '300' => '5 мин тутамд',
        '600' => '10 мин тутамд',
    ),
    'dashlet_auto_refresh_options_admin' => array(
        '-1' => 'Үгүй',
        '30' => '30 сек тутамд',
        '60' => '1 мин тутамд',
        '180' => '3 мин тутамд',
        '300' => '5 мин тутамд',
        '600' => '10 мин тутамд',
    ),
    'date_range_search_dom' => array(
        '=' => 'Тэнцүү',
        'not_equal' => 'Энд биш',
        'greater_than' => 'Дараа',
        'less_than' => 'Өмнө',
        'last_7_days' => 'Өнгөрсөн 7 өдөр',
        'next_7_days' => 'Ирэх 7 өдөр',
        'last_30_days' => 'Сүүлийн 30 өдөр',
        'next_30_days' => 'Ирэх 30 өдөр',
        'last_month' => 'Сүүлчийн сар',
        'this_month' => 'Энэ сар',
        'next_month' => 'Ирэх Сар',
        'last_year' => 'Өнгөрсөн жил',
        'this_year' => 'Энэ жил',
        'next_year' => 'Ирэх Жил',
        'between' => 'Хооронд',
    ),
    'numeric_range_search_dom' => array(
        '=' => 'Тэнцүү',
        'not_equal' => 'Тэнцүү биш',
        'greater_than' => 'Их',
        'greater_than_equals' => 'Их буюу тэнцүү',
        'less_than' => 'Бага',
        'less_than_equals' => 'Бага буюу тэнцүү',
        'between' => 'Хооронд',
    ),
    'lead_conv_activity_opt' => array(
        'copy' => 'Хуулбарлах',
        'move' => 'Зөөх',
        'donothing' => 'Үйлдэл хийхгүй',
    ),
);

$app_strings = array(
    'LBL_SEARCH_RESULTS_TITLE' => 'Үр дүн',
    'ERR_SEARCH_INVALID_QUERY' => 'Хайлт хийхэд алдаа гарлаа. Таны Күэри буруу байж магад, шалгана уу.',
    'ERR_SEARCH_NO_RESULTS' => 'Таны шүүлтээр хариу олдсонгүй. Та хайлтын хүрээгээ өргөн болгож үзнэ үү. 
No results matching your search criteria. Try broadening your search.',
    'LBL_SEARCH_PERFORMED_IN' => 'Хайлт хийсэн хүрээ',
    'LBL_EMAIL_CODE' => 'Е-Майл код:',
    'LBL_SEND' => 'Илгээх',
    'LBL_SEND_BUTTON_TITLE' => 'Илгээх',
    'LBL_LOGOUT' => 'Гарах',
    'LBL_LOGOUT_SUCCESS' => 'Logout Success',
    'LBL_LOGGED_OUT_MESSAGE' => 'You have been logged out',
    'LBL_LOGIN_AGAIN' => 'To login again ',
    'LBL_TOUR_NEXT' => 'Дараахи',
    'LBL_TOUR_SKIP' => 'Алгасах',
    'LBL_TOUR_BACK' => 'Буцах',
    'LBL_TOUR_TAKE_TOUR' => 'Аялал эхлүүлэе',
    'LBL_MOREDETAIL' => 'Дэлгэрэнгүй', /*for 508 compliance fix*/
    'LBL_EDIT_INLINE' => 'Шууд засах', /*for 508 compliance fix*/
    'LBL_VIEW_INLINE' => 'Харах', /*for 508 compliance fix*/
    'LBL_BASIC_SEARCH' => 'Шүүлтүүр', /*for 508 compliance fix*/
    'LBL_Blank' => ' ', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD' => 'Нэмэх', /*for 508 compliance fix*/
    'LBL_ID_FF_ADD_EMAIL' => 'Е-Майл хаяг нэмэх', /*for 508 compliance fix*/
    'LBL_HIDE_SHOW' => 'Далдлах/Үзүүлэх', /*for 508 compliance fix*/
    'LBL_DELETE_INLINE' => 'Устгах', /*for 508 compliance fix*/
    'LBL_ID_FF_CLEAR' => 'Цэвэрлэх', /*for 508 compliance fix*/
    'LBL_ID_FF_VCARD' => 'vCard', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE' => 'Хасах', /*for 508 compliance fix*/
    'LBL_ID_FF_REMOVE_EMAIL' => 'Е-Майл хаяг хасах', /*for 508 compliance fix*/
    'LBL_ID_FF_OPT_OUT' => 'Хасах',
    'LBL_ID_FF_INVALID' => 'Хүчингүй болгох',
    'LBL_ADD' => 'Нэмэх', /*for 508 compliance fix*/
    'LBL_COMPANY_LOGO' => 'Компаний Лого', /*for 508 compliance fix*/
    'LBL_CONNECTORS_POPUPS' => 'Connectors Popups',
    'LBL_CLOSEINLINE' => 'Хаах',
    'LBL_VIEWINLINE' => 'Харах',
    'LBL_INFOINLINE' => 'Мэдээлэл',
    'LBL_PRINT' => 'Хэвлэх',
    'LBL_HELP' => 'Тусламж',
    'LBL_ID_FF_SELECT' => 'Сонгох',
    'DEFAULT' => 'Үндсэн',
    'LBL_SORT' => 'Сортлох',
    'LBL_EMAIL_SMTP_SSL_OR_TLS' => 'SMTP over SSL or TLS ашиглах?',
    'LBL_NO_ACTION' => 'Ийм нэртэй үйлдэл алга: %s',
    'LBL_NO_SHORTCUT_MENU' => 'Үйлдэл байхгүй.',
    'LBL_NO_DATA' => 'Өгөгдөл байхгүй',

    'LBL_ROUTING_FLAGGED' => 'тохируулсан',
    'LBL_ROUTING_TO' => 'хаашаа',
    'LBL_ROUTING_TO_ADDRESS' => 'илгээх хаяг',
    'LBL_ROUTING_WITH_TEMPLATE' => 'загвар ашиглах',

    'NTC_OVERWRITE_ADDRESS_PHONE_CONFIRM' => 'This record currently contains values in the Office Phone and Address fields. To overwrite these values with the following Office Phone and Address of the Account that you selected, click "OK". To keep the current values, click "Cancel".',
    'LBL_DROP_HERE' => '[Энд унагаа]',
    'LBL_EMAIL_ACCOUNTS_GMAIL_DEFAULTS' => 'Gmail ашиглах&#153; Үндсэн',
    'LBL_EMAIL_ACCOUNTS_NAME' => 'Нэр',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND' => 'Майл илгээх серверийн тохиргоо',
    'LBL_EMAIL_ACCOUNTS_SMTPPASS' => 'SMTP Нууц үг',
    'LBL_EMAIL_ACCOUNTS_SMTPPORT' => 'SMTP Порт',
    'LBL_EMAIL_ACCOUNTS_SMTPSERVER' => 'SMTP Сервер',
    'LBL_EMAIL_ACCOUNTS_SMTPUSER' => 'SMTP Хэрэглэгчийн нэр',
    'LBL_EMAIL_ACCOUNTS_SMTPDEFAULT' => 'Өгөгдмөл',
    'LBL_EMAIL_WARNING_MISSING_USER_CREDS' => 'Анхаар: Майл илгээх тохиргоонд нэр нууц үг хоосон байна.',
    'LBL_OAUTH_CONNECTION_NOT_SET' => 'Please set an External OAuth Connection.',
    'LBL_EMAIL_PASSWORD_NOT_SET' => 'Warning: A password has not been set.',
    'LBL_EMAIL_WARNING_MISSING_CREDS' => 'Warning: Missing credentials',
    'LBL_EMAIL_ACCOUNTS_SUBTITLE' => 'Set up Mail Accounts to view incoming emails from your email accounts.',
    'LBL_EMAIL_ACCOUNTS_OUTBOUND_SUBTITLE' => 'Мэйл илгээхийн тулд SMTP серверийн тохиргоог оруулна уу.',
    'ERR_TIMEOUT' => "Forced failure on timeout",
    'LBL_EMAIL_ADDRESS_BOOK_ADD' => 'Дуусгах',
    'LBL_EMAIL_ADDRESS_BOOK_CLEAR' => 'Цэвэрлэх',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_TO' => 'To:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_CC' => 'Cc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADD_BCC' => 'Bcc:',
    'LBL_EMAIL_ADDRESS_BOOK_ADRRESS_TYPE' => 'To/Cc/Bcc',
    'LBL_EMAIL_ADDRESS_BOOK_EMAIL_ADDR' => 'Мэйл Хаяг',
    'LBL_EMAIL_ADDRESS_BOOK_FILTER' => 'Шүүлтүүр',
    'LBL_EMAIL_ADDRESS_BOOK_NAME' => 'Нэр',
    'LBL_EMAIL_ADDRESS_BOOK_NOT_FOUND' => 'Мэйл хаяг алга',
    'LBL_EMAIL_ADDRESS_BOOK_SAVE_AND_ADD' => 'Хадгал & Хаягыг хадгалж ав',
    'LBL_EMAIL_ADDRESS_BOOK_SELECT_TITLE' => 'Мэйл Хүлээн Авагч Сонгох',
    'LBL_EMAIL_ADDRESS_BOOK_TITLE' => 'Хаягийн дэвтэр',
    'LBL_EMAIL_REMOVE_SMTP_WARNING' => 'Анхаар! Таны устгах гэсэн мэйл илгээх хаягтай уягдсан байна. Та устгах үйлдэл хийхдээ илтгэлтэй байна уу?',
    'LBL_EMAIL_ADDRESSES' => 'Мэйл хаяг',
    'LBL_EMAIL' => 'Е-мэйл',
    'LBL_EMAIL_ADDRESS_PRIMARY' => 'Мэйл Хаяг',
    'LBL_EMAIL_ADDRESS_OPT_IN' => 'Та майл хүлээж авахыг зөвшөөрсөн байна: ',
    'LBL_EMAIL_ADDRESS_OPT_IN_ERR' => 'Таны мэйл хаягыг батлагаажуулж чадахгүй байна',
    'LBL_EMAIL_ARCHIVE_TO_SUITE' => 'SuiteCRM-д оруулах',
    'LBL_EMAIL_ASSIGNMENT' => 'Хуваарилсан',
    'LBL_EMAIL_ATTACH_FILE_TO_EMAIL' => 'Дайх',
    'LBL_EMAIL_ATTACHMENT' => 'Дайх',
    'LBL_EMAIL_ATTACHMENTS' => 'Өөрийн компьютерээс оруулах',
    'LBL_EMAIL_ATTACHMENTS2' => 'SuiteCRM-ээс баримт оруулах',
    'LBL_EMAIL_ATTACHMENTS3' => 'Дайх загвар',
    'LBL_EMAIL_ATTACHMENTS_FILE' => 'Файл',
    'LBL_EMAIL_ATTACHMENTS_DOCUMENT' => 'Баримт',
    'LBL_EMAIL_BCC' => 'BCC',
    'LBL_EMAIL_CANCEL' => 'Цуцлах',
    'LBL_EMAIL_CC' => 'CC',
    'LBL_EMAIL_CHARSET' => 'Мэйлын Үсгийг сан (Character set) тохиргоо',
    'LBL_EMAIL_CHECK' => 'Мэйл шалгах',
    'LBL_EMAIL_CHECKING_NEW' => 'Шинэ мэйл шалгаж байна',
    'LBL_EMAIL_CHECKING_DESC' => 'Түр хүлээнээ үү... <br><br>Анх удаа мэйл шалгаж байгаа бол бага зэрэг удаж магадгүй.',
    'LBL_EMAIL_CLOSE' => 'Хаах',
    'LBL_EMAIL_COFFEE_BREAK' => 'Шинэ мэйл шалгаж байна. <br><br>Олон мэйлтэй бол удахыг анхаарна уу.',

    'LBL_EMAIL_COMPOSE' => 'Е-мэйл',
    'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS' => 'Хүлээн авагчийн майл хаягыг оруулна уу.',
    'LBL_EMAIL_COMPOSE_NO_BODY' => 'Майл хоосон байна. Илгээхэд итгэлтэй байна уу?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT' => 'Майл гарчиггүй байна. Илгээхэд итгэлтэй байна уу?',
    'LBL_EMAIL_COMPOSE_NO_SUBJECT_LITERAL' => '(гарчиггүй)',
    'LBL_EMAIL_COMPOSE_INVALID_ADDRESS' => 'To, CC, BCC талбарт зөв майл хаяг оруулна уу',

    'LBL_EMAIL_CONFIRM_CLOSE' => 'Майлыг устгах уу?',
    'LBL_EMAIL_CONFIRM_DELETE_SIGNATURE' => 'Та энэ гарын үсгийг устгахыг хүсч байна уу?',

    'LBL_EMAIL_SENT_SUCCESS' => 'Е-мэйл илгээгдсэн',

    'LBL_EMAIL_CREATE_NEW' => 'Хадгалах үед үүсгэх',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS' => 'Олон сонголт',
    'LBL_EMAIL_MULT_GROUP_FOLDER_ACCOUNTS_EMPTY' => 'Хоосон',
    'LBL_EMAIL_DATE_SENT_BY_SENDER' => 'Илгээсэн огноо',
    'LBL_EMAIL_DATE_TODAY' => 'Өнөөдөр',
    'LBL_EMAIL_DELETE' => 'Устгах',
    'LBL_EMAIL_DELETE_CONFIRM' => 'Сонгосон мэйлүүдийг устгах уу?',
    'LBL_EMAIL_DELETE_SUCCESS' => 'Мэйлийг амжилттай устгав.',
    'LBL_EMAIL_DELETING_MESSAGE' => 'Мэйлийг устгаж байна',
    'LBL_EMAIL_DETAILS' => 'Дэлгэрэнгүй',

    'LBL_EMAIL_EDIT_CONTACT_WARN' => '"Харилцагч"-тай харилцахад зөвхөн үндсэн хаягийг ашиглана.',

    'LBL_EMAIL_EMPTYING_TRASH' => 'Хогийн сав суллах',
    'LBL_EMAIL_DELETING_OUTBOUND' => 'Мэйл илгээх серверийг устгаж байна',
    'LBL_EMAIL_CLEARING_CACHE_FILES' => 'Кэш файл устгаж байна. (түр санамжууд бөгөөд аюулгүй)',
    'LBL_EMAIL_EMPTY_MSG' => 'Харуулах мэйл алга.',
    'LBL_EMAIL_EMPTY_ADDR_MSG' => 'Харуулах мэйл хаяг алга.',

    'LBL_EMAIL_ERROR_ADD_GROUP_FOLDER' => 'Хавтасны нэр давхцалгүй мөн нэргүй байж болохгүй. Дахин оролдоно уу.',
    'LBL_EMAIL_ERROR_DELETE_GROUP_FOLDER' => 'Хавтсыг устгах боломжгүй. Энэ болон доторхи хавтас мэйлтэй эсвэл мэйл хайрцаг холбоотой байна.',
    'LBL_EMAIL_ERROR_CANNOT_FIND_NODE' => 'Cannot determine the intended folder from context. Try again.',
    'LBL_EMAIL_ERROR_CHECK_IE_SETTINGS' => 'Та тохиргоогоо шалгана уу.',
    'LBL_EMAIL_ERROR_DESC' => 'Алдаа гарлаа: ',
    'LBL_EMAIL_DELETE_ERROR_DESC' => 'Та хандах эрхгүй байна. Админтайгаа холбогдоно уу.',
    'LBL_EMAIL_ERROR_DUPE_FOLDER_NAME' => 'SuiteCRM-ийн хавтасны нэр давхардаж болохгүй.',
    'LBL_EMAIL_ERROR_EMPTY' => 'Хайлт хийх утга оруулна уу.',
    'LBL_EMAIL_ERROR_GENERAL_TITLE' => 'Алдаа гарсан байна',
    'LBL_EMAIL_ERROR_MESSAGE_DELETED' => 'Мессежийн серверээс устгав',
    'LBL_EMAIL_ERROR_IMAP_MESSAGE_DELETED' => 'Мессежийг устгасан эсвэл өөр хатваст зөөсөн байх',
    'LBL_EMAIL_ERROR_MAILSERVERCONNECTION' => 'Мэйл серверт хандахад алдаа гарлаа. Админтай холбогдоно уу',
    'LBL_EMAIL_ERROR_MOVE' => 'Мэйлийг сэрвэр, майл хаяг хооронд зөөхөд алдаа гарлаа.',
    'LBL_EMAIL_ERROR_MOVE_TITLE' => 'Зөөх алдаа',
    'LBL_EMAIL_ERROR_NAME' => 'Гарчиг шаардлагатай.',
    'LBL_EMAIL_ERROR_FROM_ADDRESS' => 'Илгээгчийн хаяг оруулна уу. Зөв майл хаяг байхыг анхаарна уу.',
    'LBL_EMAIL_ERROR_NO_FILE' => 'Файлыг оруулна уу.',
    'LBL_EMAIL_ERROR_SERVER' => 'Мэйл серверийн хаяг оруулна уу.',
    'LBL_EMAIL_ERROR_SAVE_ACCOUNT' => 'Мэйл хаяг хадгалагж чадсангүй.',
    'LBL_EMAIL_ERROR_TIMEOUT' => 'Мэйл сервертэй холбогдоход алдаа гарлаа.',
    'LBL_EMAIL_ERROR_USER' => 'Нэвтрэх нэр оруулна уу.',
    'LBL_EMAIL_ERROR_PORT' => 'Порт оруулна уу.',
    'LBL_EMAIL_ERROR_PROTOCOL' => 'Протокол оруулна уу.',
    'LBL_EMAIL_ERROR_MONITORED_FOLDER' => 'Шалгах хавтсыг оруулна уу.',
    'LBL_EMAIL_ERROR_TRASH_FOLDER' => 'Хогийн сав хавтас зааж өгнө үү.',
    'LBL_EMAIL_ERROR_VIEW_RAW_SOURCE' => 'Энэ мэдээлэл олдохгүй байна',
    'LBL_EMAIL_ERROR_NO_OUTBOUND' => 'Мэйл илгээх сервер олдсонгүй.',
    'LBL_EMAIL_ERROR_SENDING' => 'Мэйл илгээхэд алдаа гарлаа. Админдаа хандана уу.',
    'LBL_EMAIL_FOLDERS' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', '') . 'Хавтасууд',
    'LBL_EMAIL_FOLDERS_SHORT' => SugarThemeRegistry::current()->getImage('icon_email_folder', 'align=absmiddle border=0', null, null, '.gif', ''),
    'LBL_EMAIL_FOLDERS_ADD' => 'Нэмэх',
    'LBL_EMAIL_FOLDERS_ADD_DIALOG_TITLE' => 'Шинэ Хавтас Нэмэх',
    'LBL_EMAIL_FOLDERS_RENAME_DIALOG_TITLE' => 'Хавтасны нэр өөрчлөх',
    'LBL_EMAIL_FOLDERS_ADD_NEW_FOLDER' => 'Хадгалах',
    'LBL_EMAIL_FOLDERS_ADD_THIS_TO' => 'Энэ хавтастыг хаана нэмэх',
    'LBL_EMAIL_FOLDERS_CHANGE_HOME' => 'Энэ хавтсыг өөрчлөх боломжгүй',
    'LBL_EMAIL_FOLDERS_DELETE_CONFIRM' => 'Та энэ хавтсыг устгахад итгэлтэй байна уу?\nЭнэ үйлдлийг буцаах боломжгүй.\nДоторхи бүх хавтас хамт устгагдах болно.',
    'LBL_EMAIL_FOLDERS_NEW_FOLDER' => 'Шинэ Хавтсын Нэр',
    'LBL_EMAIL_FOLDERS_NO_VALID_NODE' => 'Энэ үйлдлийг хийхийн тулд хавтасаа сонгоно уу.',
    'LBL_EMAIL_FOLDERS_TITLE' => 'Хавтас Удирдах',

    'LBL_EMAIL_FORWARD' => 'Өөр хүнд илгээх',
    'LBL_EMAIL_DELIMITER' => '::;::',
    'LBL_EMAIL_DOWNLOAD_STATUS' => 'Нийт [[total]] -с [[count]] мэйл татсан',
    'LBL_EMAIL_FROM' => 'Илгээгч',
    'LBL_EMAIL_GROUP' => 'групп',
    'LBL_EMAIL_UPPER_CASE_GROUP' => 'Групп',
    'LBL_EMAIL_HOME_FOLDER' => 'Нүүр',
    'LBL_EMAIL_IE_DELETE' => 'Мэйл хаягыг устгаж байна',
    'LBL_EMAIL_IE_DELETE_SIGNATURE' => 'Гарын үсэг устгаж байна',
    'LBL_EMAIL_IE_DELETE_CONFIRM' => 'Энэ мэйл хаягыг устгахад итгэлтэй байна уу?',
    'LBL_EMAIL_IE_DELETE_SUCCESSFUL' => 'Амжилттай устгав.',
    'LBL_EMAIL_IE_SAVE' => 'Имэйлын тохиргоог хадгалж байна',
    'LBL_EMAIL_IMPORTING_EMAIL' => 'Имэйл татаж байна',
    'LBL_EMAIL_IMPORT_EMAIL' => 'SuiteCRM рүү импортлох',
    'LBL_EMAIL_IMPORT_SETTINGS' => 'Тохиргоог Импортлож байна',
    'LBL_EMAIL_INVALID' => 'Хүчингүй',
    'LBL_EMAIL_LOADING' => 'Ачааллаж байна...',
    'LBL_EMAIL_MARK' => 'Тэмдэглэх',
    'LBL_EMAIL_MARK_FLAGGED' => 'Тэмдэглэгдсэн',
    'LBL_EMAIL_MARK_READ' => 'Уншсан гэж тэмдэглэх',
    'LBL_EMAIL_MARK_UNFLAGGED' => 'Үл тэмдэглэх',
    'LBL_EMAIL_MARK_UNREAD' => 'Уншаагүй гэж тэмдэглэх',
    'LBL_EMAIL_ASSIGN_TO' => 'Хариуцагч',

    'LBL_EMAIL_MENU_ADD_FOLDER' => 'Хавтас Үүсгэх',
    'LBL_EMAIL_MENU_COMPOSE' => 'Мэйл илгээх',
    'LBL_EMAIL_MENU_DELETE_FOLDER' => 'Хавтас Устгах',
    'LBL_EMAIL_MENU_EMPTY_TRASH' => 'Хогийн сав суллах',
    'LBL_EMAIL_MENU_SYNCHRONIZE' => 'Ижилтгэх',
    'LBL_EMAIL_MENU_CLEAR_CACHE' => 'Кэш файл устгах. (түр санамжууд бөгөөд аюулгүй)',
    'LBL_EMAIL_MENU_REMOVE' => 'Устгах',
    'LBL_EMAIL_MENU_RENAME_FOLDER' => 'Хавтасны нэр өөрчлөх',
    'LBL_EMAIL_MENU_RENAMING_FOLDER' => 'Хавтасны нэр өөрчилж байна',
    'LBL_EMAIL_MENU_MAKE_SELECTION' => 'Энэ үйлдлийн өмнө сонголтоо хийнэ үү.',

    'LBL_EMAIL_MENU_HELP_ADD_FOLDER' => 'Хавтас үүсгэх (Мэйл серверт эсвэл SuiteCRM дээр)',
    'LBL_EMAIL_MENU_HELP_DELETE_FOLDER' => 'Хавтас устгах (Мэйл серверт эсвэл SuiteCRM дээр)',
    'LBL_EMAIL_MENU_HELP_EMPTY_TRASH' => 'Бүх мэйлын хогийн савыг суллаж устгана',
    'LBL_EMAIL_MENU_HELP_MARK_READ' => 'Уншсан болгож тэмдэглэх',
    'LBL_EMAIL_MENU_HELP_MARK_UNFLAGGED' => 'Мэйлын тэмдэглэгээг арилгах',
    'LBL_EMAIL_MENU_HELP_RENAME_FOLDER' => 'Хавтасны нэр өөрчлөх (Мэйл серверт эсвэл SuiteCRM дээр)',

    'LBL_EMAIL_MESSAGES' => 'mессежүүд',

    'LBL_EMAIL_ML_NAME' => 'Жагсаалтын нэр',
    'LBL_EMAIL_ML_ADDRESSES_1' => 'Сонгосон жагсаалтын хаягууд',
    'LBL_EMAIL_ML_ADDRESSES_2' => 'Боломжтой жагсаалтын хаягууд',

    'LBL_EMAIL_MULTISELECT' => 'Олон сонголт хийх бол <b>Ctrl-Click</b> дарна уу<br />(Мак хэрэглэг <b>CMD-Click</b>)',

    'LBL_EMAIL_NO' => 'Үгүй',
    'LBL_EMAIL_NOT_SENT' => 'Систем таны хүсэлтийг биелүүлэх боломжгүй байна. Админд хандана уу.',

    'LBL_EMAIL_OK' => 'ОК',
    'LBL_EMAIL_ONE_MOMENT' => 'Түр хүлээнэ үү...',
    'LBL_EMAIL_OPEN_ALL' => 'Олон мессеж нээж байна',
    'LBL_EMAIL_OPTIONS' => 'Тохиргоо',
    'LBL_EMAIL_QUICK_COMPOSE' => 'Үтэр үүсгэх',
    'LBL_EMAIL_OPT_OUT' => 'Хассан',
    'LBL_EMAIL_OPT_OUT_AND_INVALID' => 'Сонгогдоогүй боловч алдаатай',
    'LBL_EMAIL_PERFORMING_TASK' => 'Үйлдлийг хийж байна',
    'LBL_EMAIL_PRIMARY' => 'Үндсэн',
    'LBL_EMAIL_PRINT' => 'Хэвлэх',

    'LBL_EMAIL_QC_BUGS' => 'Прог-ын Алдаа',
    'LBL_EMAIL_QC_CASES' => 'Кейс',
    'LBL_EMAIL_QC_LEADS' => 'Сонирхсон',
    'LBL_EMAIL_QC_CONTACTS' => 'Харилцагч',
    'LBL_EMAIL_QC_TASKS' => 'Ажил',
    'LBL_EMAIL_QC_OPPORTUNITIES' => 'Боломж /Opp/',
    'LBL_EMAIL_QUICK_CREATE' => 'Үтэр үүсгэх',

    'LBL_EMAIL_REBUILDING_FOLDERS' => 'Хавтсуудыг дахин үүсгэж байна',
    'LBL_EMAIL_RELATE_TO' => 'Холбох',
    'LBL_EMAIL_VIEW_RELATIONSHIPS' => 'Холбоосыг харах',
    'LBL_EMAIL_RECORD' => 'Мэйл бичлэг',
    'LBL_EMAIL_REMOVE' => 'Устгах',
    'LBL_EMAIL_REPLY' => 'Хариулах',
    'LBL_EMAIL_REPLY_ALL' => 'Бүгдэд Хариулах',
    'LBL_EMAIL_REPLY_TO' => 'Хариулах',
    'LBL_EMAIL_RETRIEVING_MESSAGE' => 'Мэйлыг татаж байна',
    'LBL_EMAIL_RETRIEVING_RECORD' => 'Мэйл бичлэгийг татаж байна',
    'LBL_EMAIL_SELECT_ONE_RECORD' => 'Зөвхөн нэг мэйл сонгоно уу',
    'LBL_EMAIL_RETURN_TO_VIEW' => 'Өмнөх модульруу буцах уу?',
    'LBL_EMAIL_REVERT' => 'Буцаан сэргээх',
    'LBL_EMAIL_RELATE_EMAIL' => 'Мэйлыг холбох',

    'LBL_EMAIL_RULES_TITLE' => 'Дүрмийн тохиргоо',

    'LBL_EMAIL_SAVE' => 'Хадгалах',
    'LBL_EMAIL_SAVE_AND_REPLY' => 'Хадгалах & Илгээх',
    'LBL_EMAIL_SAVE_DRAFT' => 'Ноорог Хадгалах',
    'LBL_EMAIL_DRAFT_SAVED' => 'Draft has been saved.',

    'LBL_EMAIL_SEARCH' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null, null,    '.gif', ''),
    'LBL_EMAIL_SEARCH_SHORT' => SugarThemeRegistry::current()->getImage('Search', 'align=absmiddle border=0', null,        null, '.gif', ''),
    'LBL_EMAIL_SEARCH_DATE_FROM' => 'Хэзээнээс',
    'LBL_EMAIL_SEARCH_DATE_UNTIL' => 'Хэзээ хүртэл',
    'LBL_EMAIL_SEARCH_NO_RESULTS' => 'Үр дүн олдсонгүй.',
    'LBL_EMAIL_SEARCH_RESULTS_TITLE' => 'Хайлтын Үр дүнгүүд',

    'LBL_EMAIL_SELECT' => 'Сонгох',

    'LBL_EMAIL_SEND' => 'Илгээх',
    'LBL_EMAIL_SENDING_EMAIL' => 'И-мэйл илгээж байна',

    'LBL_EMAIL_SETTINGS' => 'Тохиргоо',
    'LBL_EMAIL_SETTINGS_TITLE' => 'Мэйлийн тохиргоо',
    'LBL_EMAIL_SETTINGS_ACCOUNTS' => 'Мэйл хаягын тохиргоо',
    'LBL_EMAIL_SETTINGS_ADD_ACCOUNT' => 'Форм цэвэрлэх',
    'LBL_EMAIL_SETTINGS_CHECK_INTERVAL' => 'Шинэ майл шалгах',
    'LBL_EMAIL_SETTINGS_FROM_ADDR' => 'Илгээгчийн хаяг',
    'LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR' => 'Тест хүлээн авах мэйл:',
    'LBL_EMAIL_SETTINGS_FROM_ADDR_NOT_SET' => 'From address and/or From name not set',
    'LBL_EMAIL_SETTINGS_FROM_NAME' => 'Илгээгчийн нэр',
    'LBL_EMAIL_SETTINGS_REPLY_TO_ADDR' => 'Хариу авах хаяг',
    'LBL_EMAIL_SETTINGS_FULL_SYNC' => 'Бүх мэйлийг ижилтгэх',
    'LBL_EMAIL_TEST_NOTIFICATION_SENT' => 'An email was sent to the specified email address using the provided outgoing mail settings. Please check to see if the email was received to verify the settings are correct.',
    'LBL_EMAIL_TEST_SEE_FULL_SMTP_LOG' => 'SMTP -ийн дэлгэрэнгүй ЛОГ-оо харна уу',
    'LBL_EMAIL_SETTINGS_FULL_SYNC_WARN' => 'Бүрэн синк хийх үү?\nОлон мэйлтэй бол удахыг анхаарна уу.',
    'LBL_EMAIL_SUBSCRIPTION_FOLDER_HELP' => 'Олон сонголт хийх бол Shift эсвэл Ctrl товч ашиглана уу.',
    'LBL_EMAIL_SETTINGS_GENERAL' => 'Ерөнхий',
    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_CREATE' => 'Групп Хавтас Үүсгэх',

    'LBL_EMAIL_SETTINGS_GROUP_FOLDERS_EDIT' => 'Групп Хавтас Засах',

    'LBL_EMAIL_SETTINGS_NAME' => 'Мэйл Аккаунтын Нэр',
    'LBL_EMAIL_SETTINGS_REQUIRE_REFRESH' => 'Select the number of emails per page in the Inbox. This setting might require a page refresh in order to take effect.',
    'LBL_EMAIL_SETTINGS_RETRIEVING_ACCOUNT' => 'Мэйл Аккаунтыг уншиж байна',
    'LBL_EMAIL_SETTINGS_SAVED' => 'Тохиргоог хадгалав.',
    'LBL_EMAIL_SETTINGS_SEND_EMAIL_AS' => 'Мэйлыг энгийн Текст хэлбэрээр илгээх',
    'LBL_EMAIL_SETTINGS_SHOW_NUM_IN_LIST' => 'Хуудсанд харуулах Мэйлын тоо',
    'LBL_EMAIL_SETTINGS_TITLE_LAYOUT' => 'Харагдуулах тохиргоо',
    'LBL_EMAIL_SETTINGS_TITLE_PREFERENCES' => 'Тохиргоо',
    'LBL_EMAIL_SETTINGS_USER_FOLDERS' => 'Буй хэрэглэгчийн хавтас',
    'LBL_EMAIL_ERROR_PREPEND' => 'Майлтэй холбоотой алдаа гарлаа:',
    'LBL_EMAIL_INVALID_PERSONAL_OUTBOUND' => 'The outbound mail server selected for the mail account you are using is invalid. Check the settings or select a different mail server for the mail account.',
    'LBL_EMAIL_INVALID_SYSTEM_OUTBOUND' => 'An outgoing mail server is not configured to send emails. Please configure an outgoing mail server or select an outgoing mail server for the mail account that you are using in Settings >> Mail Account.',
    'LBL_DEFAULT_EMAIL_SIGNATURES' => 'Үндсэн гарын үсэг',
    'LBL_EMAIL_SIGNATURES' => 'Гарын үсгүүд',
    'LBL_SMTPTYPE_GMAIL' => 'Gmail',
    'LBL_SMTPTYPE_YAHOO' => 'Yahoo! мэйл',
    'LBL_SMTPTYPE_EXCHANGE' => 'Microsoft Exchange мэйл',
    'LBL_SMTPTYPE_OTHER' => 'Бусад',
    'LBL_EMAIL_SPACER_MAIL_SERVER' => '[ Гадна Хавтас ]',
    'LBL_EMAIL_SPACER_LOCAL_FOLDER' => '[ SuiteCRM Хавтас ]',
    'LBL_EMAIL_SUBJECT' => 'Гарчиг',
    'LBL_EMAIL_SUCCESS' => 'Амжилттай',
    'LBL_EMAIL_SUITE_FOLDER' => 'SuiteCRM Хавтас',
    'LBL_EMAIL_TEMPLATE_EDIT_PLAIN_TEXT' => 'Мэйлын загварын бие хоосон байна',
    'LBL_EMAIL_TEMPLATES' => 'Загварууд',
    'LBL_EMAIL_TO' => 'To',
    'LBL_EMAIL_VIEW' => 'Харах',
    'LBL_EMAIL_VIEW_HEADERS' => 'Гарчиг Үзүүлэх',
    'LBL_EMAIL_VIEW_RAW' => 'Боловсруулагүй байдлаар харах',
    'LBL_EMAIL_VIEW_UNSUPPORTED' => 'POP3 ашиглах үед энэ функц боломжгүй.',
    'LBL_DEFAULT_LINK_TEXT' => 'Холбоосын үндсэн текст.',
    'LBL_EMAIL_YES' => 'Тийм',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS' => 'Тест мэйл илгээх',
    'LBL_EMAIL_TEST_OUTBOUND_SETTINGS_SENT' => 'Тест майл илгээв',
    'LBL_EMAIL_MESSAGE_NO' => 'Мэйл No.',
    'LBL_EMAIL_IMPORT_SUCCESS' => 'Импорт амжилттай боллоо',
    'LBL_EMAIL_IMPORT_FAIL' => 'Import Failed because either the message is already imported or deleted from server',

    'LBL_LINK_NONE' => 'Байхгүй',
    'LBL_LINK_ALL' => 'Бүгд',
    'LBL_LINK_RECORDS' => 'Бичлэг',
    'LBL_LINK_SELECT' => 'Сонгох',
    'LBL_LINK_ACTIONS' => 'ACTIONS',
    'LBL_CLOSE_ACTIVITY_HEADER' => 'Батлах',
    'LBL_CLOSE_ACTIVITY_CONFIRM' => 'Do you want to close this #module#?',
    'LBL_INVALID_FILE_EXTENSION' => 'Файлын өргөтгөл буруу',

    'ERR_AJAX_LOAD' => 'Алдаа гарлаа:',
    'ERR_AJAX_LOAD_FAILURE' => 'Таны хүсэлтийг боловсруулахад алдаа гарав, дараа дахин оролдоно уу.',
    'ERR_AJAX_LOAD_FOOTER' => 'Хэрэв энэ алдаа давтагдаж байх ахуул, админдаа хандаж энэ модулийн Ajax-ийг хаалгана уу',
    'ERR_DECIMAL_SEP_EQ_THOUSANDS_SEP' => 'The decimal separator cannot use the same character as the thousands separator.\\n\\n  Please change the values.',
    'ERR_DELETE_RECORD' => 'A record number must be specified to delete the contact.',
    'ERR_EXPORT_DISABLED' => 'Exports Disabled.',
    'ERR_EXPORT_TYPE' => 'Error exporting ',
    'ERR_INVALID_EMAIL_ADDRESS' => 'мэйл хаяг алдаатай.',
    'ERR_INVALID_FILE_REFERENCE' => 'Файл олдохгүй байна',
    'ERR_NO_HEADER_ID' => 'This feature is unavailable in this theme.',
    'ERR_NOT_ADMIN' => 'Unauthorized access to administration.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS' => 'You are not authorized to view this page. Please contact your system administrator.',
    'ERR_UNAUTHORIZED_PAGE_ACCESS_TO_HOME_PAGE' => 'You are not authorized to view this page. Redirecting to Home Page...',
    'ERR_MISSING_REQUIRED_FIELDS' => 'Заавал бөглөх талбар хоосон:',
    'ERR_INVALID_REQUIRED_FIELDS' => 'Дутуу шаардлагатай талбар:',
    'ERR_INVALID_VALUE' => 'Буруу өгөгдөл:',
    'ERR_NO_SUCH_FILE' => 'Файл олдсонгүй',
    'ERR_NO_SINGLE_QUOTE' => 'Дан хашилт ашиглах боломжгүй ',
    'ERR_NOTHING_SELECTED' => 'Сонголтоо хийж цааш үргэлжлүүлнэ үү.',
    'ERR_SELF_REPORTING' => 'Хэрэглэгч өөртөө тайлагнах боломжгүй.',
    'ERR_SQS_NO_MATCH_FIELD' => 'Талбарт таарах утга олдсогүй: ',
    'ERR_SQS_NO_MATCH' => 'Олдсонгүй',
    'ERR_ADDRESS_KEY_NOT_SPECIFIED' => 'Please specify \'key\' index in displayParams attribute for the Meta-Data definition',
    'ERR_EXISTING_PORTAL_USERNAME' => 'Error: The Portal Name is already assigned to another contact.',
    'ERR_COMPATIBLE_PRECISION_VALUE' => 'Field value is not compatible with precision value',
    'ERR_EXTERNAL_API_SAVE_FAIL' => 'An error occurred when trying to save to the external account.',
    'ERR_NO_DB' => 'Баазтай холбогдож чадсангүй. suitecrm.log файлыг нээж үзнэ үү (0).',
    'ERR_DB_FAIL' => 'Баазын алдаа гарав. suitecrm.log файлыг шалгана уу.',
    'ERR_DB_VERSION' => 'SuiteCRM {0} Files May Only Be Used With A SuiteCRM {1} Database.',

    'LBL_ACCOUNT' => 'Байгууллага',
    'LBL_ACCOUNTS' => 'Байгууллагууд',
    'LBL_ACTIVITIES_SUBPANEL_TITLE' => 'Үйл ажиллагаа',
    'LBL_ACCUMULATED_HISTORY_BUTTON_KEY' => 'H',
    'LBL_ACCUMULATED_HISTORY_BUTTON_LABEL' => 'Товч харах',
    'LBL_ACCUMULATED_HISTORY_BUTTON_TITLE' => 'Товч харах',
    'LBL_ADD_BUTTON' => 'Нэмэх',
    'LBL_ADD_DOCUMENT' => 'Баримт Нэмэх',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_KEY' => 'L',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL' => 'Зорилтот хэр. жагсаалтад нэмэх',
    'LBL_ADD_TO_PROSPECT_LIST_BUTTON_LABEL_ACCOUNTS_CONTACTS' => 'Харилцагчдийг зорилтот хэ. жагсаалтад оруулах',
    'LBL_ADDITIONAL_DETAILS_CLOSE_TITLE' => 'Товшиж хаана уу',
    'LBL_ADDITIONAL_DETAILS' => 'Нэмэлт мэдээлэлэл',
    'LBL_ADMIN' => 'Aдмин',
    'LBL_ALT_HOT_KEY' => '',
    'LBL_ARCHIVE' => 'Архивлах',
    'LBL_ASSIGNED_TO_USER' => 'Хариуцагч',
    'LBL_ASSIGNED_TO' => 'Хариуцагч:',
    'LBL_BACK' => 'Буцах',
    'LBL_BILLING_ADDRESS' => 'Төлбөр хийх хаяг',
    'LBL_QUICK_CREATE' => 'Үүсгэх ',
    'LBL_BROWSER_TITLE' => 'SuiteCRM - Нээлттэй эхтэй CRM',
    'LBL_BUGS' => 'Прог-ын Алдаа',
    'LBL_BY' => '-',
    'LBL_CALLS' => 'Дуудлагууд',
    'LBL_CAMPAIGNS_SEND_QUEUED' => 'Дараалалд орсон компанит ажлын майлыг илгээх',
    'LBL_CAMPAIGNS_SEND_NEXT_BATCH' => 'Send Next Batch of Queued Emails',
    'LBL_SENT_NEXT_BATCH' => 'Batch sent successfully',
    'LBL_SUBMIT_BUTTON_LABEL' => 'Илгээх',
    'LBL_CASE' => 'Кейс',
    'LBL_CASES' => 'Кейсүүд',
    'LBL_CHANGE_PASSWORD' => 'Нууц үгээ солих',
    'LBL_CHARSET' => 'UTF-8',
    'LBL_CHARTS' => 'Диаграм',
    'LBL_QUICK_CHARTS' => 'Quick Charts',
    'LBL_QUICK_HISTORY' => 'Timeline',
    'LBL_CHECKALL' => 'Бүгдийг сонгох',
    'LBL_CITY' => 'Хот',
    'LBL_CLEAR_BUTTON_LABEL' => 'Цэвэрлэх',
    'LBL_CLEAR_BUTTON_TITLE' => 'Цэвэрлэх',
    'LBL_CLEARALL' => 'Бүгдийг арилгах',
    'LBL_CLOSE_BUTTON_TITLE' => 'Хаах',
    'LBL_CLOSE_AND_CREATE_BUTTON_LABEL' => 'Хаах & Шинийг үүсгэх',
    'LBL_CLOSE_AND_CREATE_BUTTON_TITLE' => 'Хаах & Шинийг үүсгэх',
    'LBL_CLOSE_AND_CREATE_BUTTON_KEY' => 'C',
    'LBL_OPEN_ITEMS' => 'Open Items',
    'LBL_COMPOSE_EMAIL_BUTTON_KEY' => 'L',
    'LBL_COMPOSE_EMAIL_BUTTON_LABEL' => 'Мэйл бичих',
    'LBL_COMPOSE_EMAIL_BUTTON_TITLE' => 'Мэйл бичих',
    'LBL_SEARCH_DROPDOWN_YES' => 'Тийм',
    'LBL_SEARCH_DROPDOWN_NO' => 'Үгүй',
    'LBL_CONTACT_LIST' => 'Харилцагчийн жагсаалт',
    'LBL_CONTACT' => 'Харилцагч',
    'LBL_CONTACTS' => 'Харилцагчид',
    'LBL_CONTRACT' => 'Гэрээ',
    'LBL_CONTRACTS' => 'Гэрээ',
    'LBL_COUNTRY' => 'Улс:',
    'LBL_CREATE_BUTTON_LABEL' => 'Үүсгэх',
    'LBL_CREATED_BY_USER' => 'Үүсгэсэн',
    'LBL_CREATED_BY' => 'Үүсгэсэн',
    'LBL_CREATED_USER' => 'Үүсгэсэн',
    'LBL_CREATED' => 'Үүсгэсэн',
    'LBL_CURRENT_USER_FILTER' => 'Миний зүйлс',
    'LBL_CURRENCY' => 'Вальют:',
    'LBL_DOCUMENTS' => 'Баримтууд',
    'LBL_DATE_ENTERED' => 'Үүссэн:',
    'LBL_DATE_MODIFIED' => 'Өөрчилсөн:',
    'LBL_EDIT_BUTTON' => 'Засах',
    'LBL_DUPLICATE_BUTTON' => 'Давхардсан',
    'LBL_DELETE_BUTTON' => 'Устгах',
    'LBL_DELETE' => 'Устгах',
    'LBL_DELETED' => 'Устгасан',
    'LBL_LIMIT' => 'Limit: ',
    'LBL_DIRECT_REPORTS' => 'Шууд удирдлага',
    'LBL_DONE_BUTTON_LABEL' => 'Дуусгах',
    'LBL_DONE_BUTTON_TITLE' => 'Дуусгах',
    'LBL_FAVORITES' => 'Дуртай',
    'LBL_VCARD' => 'vCard',
    'LBL_EMPTY_VCARD' => 'vCard файлаа сонгоно уу',
    'LBL_EMPTY_REQUIRED_VCARD' => 'vCard does not have all the required fields for this module. Please refer to suitecrm.log for details.',
    'LBL_VCARD_ERROR_FILESIZE' => 'The uploaded file exceeds the 30000 bytes size limit which was specified in the HTML form.',
    'LBL_VCARD_ERROR_DEFAULT' => 'There was an error uploading the vCard file. Please refer to suitecrm.log for details.',
    'LBL_IMPORT_VCARD' => 'Нэрийн хуудсыг импортлох:',
    'LBL_IMPORT_VCARD_BUTTON_LABEL' => 'Нэрийн хуудсыг импортлох',
    'LBL_IMPORT_VCARD_BUTTON_TITLE' => 'Нэрийн хуудсыг импортлох',
    'LBL_VIEW_BUTTON' => 'Харах',
    'LBL_EMAIL_PDF_BUTTON_LABEL' => 'PDF форматаар мэйлдэх',
    'LBL_EMAIL_PDF_BUTTON_TITLE' => 'PDF форматаар мэйлдэх',
    'LBL_EMAILS' => 'Е-мэйлүүд',
    'LBL_EMPLOYEES' => 'Ажилтнууд',
    'LBL_ENTER_DATE' => 'Оруулсан',
    'LBL_EXPORT' => 'Экспорт',
    'LBL_FAVORITES_FILTER' => 'Надад таалагдсан зүйлс',
    'LBL_GO_BUTTON_LABEL' => 'Цааш',
    'LBL_HIDE' => 'Нуух',
    'LBL_HISTORY' => 'Түүх',
    'LBL_NEW' => 'Шинэ',
    'LBL_ID' => 'ID',
    'LBL_IMPORT' => 'Импортлох',
    'LBL_IMPORT_STARTED' => 'Эхэлсэнээр импортлох: ',
    'LBL_LAST_VIEWED' => 'Саяхан зочилсон',
    'LBL_LAST_VIEWED_NO_RESULT' => 'No Recently Viewed Items',
    'LBL_LEADS' => 'Сонирхогчид',
    'LBL_LESS' => 'хураангүй',
    'LBL_CAMPAIGN' => 'Компанит ажил:',
    'LBL_CAMPAIGNS' => 'Компанит ажлууд',
    'LBL_CAMPAIGNLOG' => 'Компанит Ажлын Лог',
    'LBL_CAMPAIGN_CONTACT' => 'Компанит ажлууд',
    'LBL_CAMPAIGN_ID' => 'campaign_id',
    'LBL_CAMPAIGN_NONE' => 'Байхгүй',
    'LBL_CAMPAIGN_CHARTS' => 'Campaign Charts',
    'LBL_EMAIL_MARKETING_CHARTS' => 'Email Marketing Charts',
    'LBL_MESSAGE_QUEUE_TITLE' => 'Мессежний дараалал',
    'LBL_CAMPAIGN_SEND_STATUS' => 'Campaign Send Status',
    'LBL_CAMPAIGN_SEND_ERROR_THRESHOLD_EXCEEDED' => 'Error threshold per batch (%d) reached: %s',
    'LBL_CAMPAIGN_SEND_FAILURE_THRESHOLD_EXCEEDED' => 'Failure threshold per batch of %d exceeded',
    'LBL_EMAIL_MARKETING_SEND_STATUS' => 'Email Marketing Send Status',
    'LBL_CAMPAIGN_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Campaign Response By Recipient Activity',
    'LBL_EMAIL_MARKETING_RESPONSE_BY_RECIPIENT_ACTIVITY' => 'Email Marketing Response By Recipient Activity',
    'LBL_LOG_ENTRIES_TARGETED_TITLE' => 'Sent/Attempted',
    'LBL_LOG_ENTRIES_SEND_ERROR_TITLE' => 'Очоогүй мессеж, бусад',
    'LBL_LOG_ENTRIES_BOUNCED_TITLE' => 'Bounced Messages',
    'LBL_LOG_ENTRIES_INVALID_EMAIL_TITLE' => 'Очоогүй мессеж, Буруу мэйл',
    'LBL_LOG_ENTRIES_LINK_TITLE' => 'Линк дээр дарсан',
    'LBL_LOG_ENTRIES_VIEWED_TITLE' => 'Майл Үзсэн',
    'LBL_LOG_ENTRIES_REMOVED_TITLE' => 'Хассан',
    'LBL_LOG_ENTRIES_LEAD_TITLE' => 'Сонирхогч Үүссэн',
    'LBL_CAMPAIGN_LEAD_SUBPANEL_TITLE' => 'Сонирхогчид',
    'LBL_OPPORTUNITY_SUBPANEL_TITLE' => 'Боломжууд /Opp/',
    'LBL_LOG_ENTRIES_CONTACT_TITLE' => 'Харилцагч Үүссэн',
    'LBL_LOG_ENTRIES_BLOCKED_TITLE' => 'Suppressed/Blocked',
    'LBL_THEME' => 'Хэлбэр:',
    'LBL_FOUND_IN_RELEASE' => 'Found In Release',
    'LBL_FIXED_IN_RELEASE' => 'Fixed In Release',
    'LBL_IN_EVERYWHERE' => 'In Everywhere',
    'LBL_LIST_ACCOUNT_NAME' => 'Байгууллагын Нэр',
    'LBL_LIST_ASSIGNED_USER' => 'Хэрэглэгч',
    'LBL_LIST_CONTACT_NAME' => 'Харилцагчийн Нэр',
    'LBL_LIST_CONTACT_ROLE' => 'Харилцагчийн Үүрэг',
    'LBL_LIST_DATE_ENTERED' => 'Үүссэн Огноо',
    'LBL_LIST_EMAIL' => 'Е-мэйл',
    'LBL_LIST_NAME' => 'Нэр',
    'LBL_LIST_OF' => '-н',
    'LBL_LIST_PHONE' => 'Утас',
    'LBL_LIST_RELATED_TO' => 'Хамааралтай',
    'LBL_LIST_USER_NAME' => 'Хэрэглэгчийн Нэр',
    'LBL_LISTVIEW_NO_SELECTED' => 'Дор хаяж 1 бичлэг сонгоод үргэлжлүүлнэ үү.',
    'LBL_LISTVIEW_TWO_REQUIRED' => 'Дор хаяж 2 бичлэг сонгоод үргэлжлүүлнэ үү.',
    'LBL_LISTVIEW_OPTION_SELECTED' => 'Сонгосон Бичлэгүүд',
    'LBL_LISTVIEW_SELECTED_OBJECTS' => 'Сонгогдсон: ',

    'LBL_LOCALE_NAME_EXAMPLE_FIRST' => 'ӨөрийнНэр',
    'LBL_LOCALE_NAME_EXAMPLE_LAST' => 'ЭцгийНэр',
    'LBL_LOCALE_NAME_EXAMPLE_SALUTATION' => 'Доктор.',
    'LBL_LOCALE_NAME_EXAMPLE_TITLE' => 'Code Monkey Extraordinaire',
    'LBL_COPY' => 'Хуулбарлах',
    'LBL_CANCEL' => 'Цуцлах',
    'LBL_CONFIRM' => 'Батлах',
    'LBL_SNOOZE' => 'Snooze',
    'LBL_SNOOZE_INLINE_CONFIRM' => 'Snooze? ({{preferences.snooze_alert_timer|enum:snooze_alert_timer_simple}})',
    'LBL_DISMISS' => 'Dismiss',
    'LBL_DISMISS_INLINE_CONFIRM' => 'Dismiss?',
    'LBL_DISMISS_ALL_INLINE_CONFIRM' => 'Dismiss All?',
    'LBL_DISMISS_ALL_DRAFTS_CONFIRM' => 'Dismiss all?',
    'NTC_DISMISS_CONFIRMATION' => 'Are you sure you want to dismiss this alert?',
    'NTC_DISMISS_ALL_CONFIRMATION' => 'Are you sure you want to dismiss all alerts?',
    'LBL_ALERT_DISMISS_SUCCESS' => 'Alert dismissed successfully',
    'LBL_ALERT_DISMISS_ERROR' => 'Error while trying to dismiss alert',
    'LBL_ALERT_DISMISS_ALL_SUCCESS' => 'Alerts dismissed successfully',
    'LBL_DISMISS_ALL' => 'Dismiss All',
    'LBL_DISMISS_SUCCESS' => 'Successfully Dismissed',
    'LBL_VERIFY' => 'Шалгах',
    'LBL_RESEND' => 'Дахин илгээх',
    'LBL_RECORD_DOES_NOT_EXIST' => 'Error retrieving record. This record may be deleted or you may not be authorized to view it.',
    'LBL_PROFILE' => 'Профайл',
    'LBL_PROFILE_EDIT' => 'Edit Profile',
    'LBL_MAILMERGE' => 'Мэйл Нэгтгэх',
    'LBL_MASS_UPDATE' => 'Бөөнөөр Шинэчлэх',
    'LBL_NO_MASS_UPDATE_FIELDS_AVAILABLE' => 'There are no fields available for the Mass Update operation',
    'LBL_OPT_OUT_FLAG_PRIMARY' => 'Үндсэн мэйлыг ашиглахгүй',
    'LBL_OPT_IN_FLAG_PRIMARY' => 'Үндсэн мэйлыг ашиглах',
    'LBL_MEETINGS' => 'Уулзалтууд',
    'LBL_MEETING_GO_BACK' => 'Уулзалтруу буцах',
    'LBL_MEMBERS' => 'Гишүүд',
    'LBL_MEMBER_OF' => 'Гишүүнчлэл',
    'LBL_MODIFIED_BY_USER' => 'Өөрчилсөн',
    'LBL_MODIFIED_USER' => 'Өөрчилсөн',
    'LBL_MODIFIED' => 'Өөрчилсөн',
    'LBL_MODIFIED_NAME' => 'Өөрчилсөн',
    'LBL_MORE' => 'Илүү',
    'LBL_MY_ACCOUNT' => 'Миний тохиргоо',
    'LBL_NAME' => 'Нэр',
    'LBL_NEW_BUTTON_KEY' => 'N',
    'LBL_NEW_BUTTON_LABEL' => 'Үүсгэх',
    'LBL_NEW_BUTTON_TITLE' => 'Үүсгэх',
    'LBL_EDIT' => 'Засах',
    'LBL_NEXT_BUTTON_LABEL' => 'Дараахи',
    'LBL_NONE' => '--Байхгүй--',
    'LBL_NOTES' => 'Тэмдэглэлүүд',
    'LBL_OPPORTUNITIES' => 'Боломжууд /Opp/',
    'LBL_OPPORTUNITY_NAME' => 'Боломжийн Нэршил',
    'LBL_OPPORTUNITY' => 'Боломж /Opp/',
    'LBL_OR' => 'ЭСВЭЛ',
    'LBL_PANEL_OVERVIEW' => 'Тойм',
    'LBL_PANEL_ASSIGNMENT' => 'БУСАД',
    'LBL_PANEL_ADVANCED' => 'MORE INFORMATION',
    'LBL_PARENT_TYPE' => 'Эцэг компаний төрөл',
    'LBL_PARENT_FIELD_DYNAMIC_LABEL' => '{{fields.parent_type.value}}',
    'LBL_PERCENTAGE_SYMBOL' => '%',
    'LBL_POSTAL_CODE' => 'Шуудангийн код:',
    'LBL_PRIMARY_ADDRESS_CITY' => 'Үндсэн хаяг - Хот:',
    'LBL_PRIMARY_ADDRESS_COUNTRY' => 'Үндсэн хаяг - Улс:',
    'LBL_PRIMARY_ADDRESS_POSTALCODE' => 'Үндсэн хаяг - Шуудангийн код:',
    'LBL_PRIMARY_ADDRESS_STATE' => 'Үндсэн хаяг - Муж:',
    'LBL_PRIMARY_ADDRESS_STREET_2' => 'Үндсэн хаяг - Гудамж 2:',
    'LBL_PRIMARY_ADDRESS_STREET_3' => 'Үндсэн хаяг - Гудамж 3:',
    'LBL_PRIMARY_ADDRESS_STREET' => 'Үндсэн хаяг - Гудамж:',
    'LBL_PRIMARY_ADDRESS' => 'Үндсэн хаяг:',

    'LBL_PROSPECTS' => 'Боломжит харилцагчид',
    'LBL_PRODUCTS' => 'Бүтээгдэхүүн',
    'LBL_PROJECT_TASKS' => 'Төслийн Ажлууд',
    'LBL_PROJECTS' => 'Төслүүд',
    'LBL_QUOTES' => 'Үнийн Санал',

    'LBL_RELATED' => 'Холбоотой',
    'LBL_RELATED_RECORDS' => 'Холбоотой бичлэгүүд',
    'LBL_REMOVE' => 'Устгах',
    'LBL_REPORTS_TO' => 'Шууд удирдлага',
    'LBL_REQUIRED_SYMBOL' => '*',
    'LBL_REQUIRED_TITLE' => 'Шаардагдах талбарыг үзүүлнэ',
    'LBL_EMAIL_DONE_BUTTON_LABEL' => 'Дуусгах',
    'LBL_FULL_FORM_BUTTON_KEY' => 'L',
    'LBL_FULL_FORM_BUTTON_LABEL' => 'Бүрэн мэдээлэл',
    'LBL_FULL_FORM_BUTTON_TITLE' => 'Бүрэн мэдээлэл',
    'LBL_SAVE_NEW_BUTTON_LABEL' => 'Хадгал & Шинээр үүсгэх',
    'LBL_SAVE_NEW_BUTTON_TITLE' => 'Хадгал & Шинээр үүсгэх',
    'LBL_SAVE_OBJECT' => 'Хадгал {0}',
    'LBL_SEARCH_BUTTON_KEY' => 'Q',
    'LBL_SEARCH_BUTTON_LABEL' => 'Хайлт',
    'LBL_SEARCH_BUTTON_TITLE' => 'Хайлт',
    'LBL_FILTER' => 'Шүүлтүүр',
    'LBL_CLEAR_FILTER' => 'Clear Filter',
    'LBL_FILTER_MODULES' => 'Filter Modules',
    'LBL_SEARCH' => 'Хайлт',
    'LBL_SEARCH_ALT' => '',
    'LBL_SEARCH_MORE' => 'илүү',
    'LBL_UPLOAD_IMAGE_FILE_INVALID' => 'Invalid file format, only image file can be uploaded.',
    'LBL_SELECT_BUTTON_KEY' => 'T',
    'LBL_SELECT_BUTTON_LABEL' => 'Сонгох',
    'LBL_SELECT_BUTTON_TITLE' => 'Сонгох',
    'LBL_BROWSE_DOCUMENTS_BUTTON_LABEL' => 'Баримт олох',
    'LBL_BROWSE_DOCUMENTS_BUTTON_TITLE' => 'Баримт олох',
    'LBL_SELECT_CONTACT_BUTTON_KEY' => 'T',
    'LBL_SELECT_CONTACT_BUTTON_LABEL' => 'Харилцагч Сонгох',
    'LBL_SELECT_CONTACT_BUTTON_TITLE' => 'Харилцагч Сонгох',
    'LBL_SELECT_REPORTS_BUTTON_LABEL' => 'SELECT FROM Reports',
    'LBL_SELECT_REPORTS_BUTTON_TITLE' => 'Тайлан сонго',
    'LBL_SELECT_USER_BUTTON_KEY' => 'U',
    'LBL_SELECT_USER_BUTTON_LABEL' => 'Хэрэглэгч Сонгох',
    'LBL_SELECT_USER_BUTTON_TITLE' => 'Хэрэглэгч Сонгох',
    // Clear buttons take up too many keys, lets default the relate and collection ones to be empty
    'LBL_ACCESSKEY_CLEAR_RELATE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_RELATE_TITLE' => 'Cонголтыг арилгах',
    'LBL_ACCESSKEY_CLEAR_RELATE_LABEL' => 'Cонголтыг арилгах',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_TITLE' => 'Cонголтыг арилгах',
    'LBL_ACCESSKEY_CLEAR_COLLECTION_LABEL' => 'Cонголтыг арилгах',
    'LBL_ACCESSKEY_SELECT_FILE_KEY' => 'F',
    'LBL_ACCESSKEY_SELECT_FILE_TITLE' => 'Файл сонго',
    'LBL_ACCESSKEY_SELECT_FILE_LABEL' => 'Файл сонго',
    'LBL_ACCESSKEY_CLEAR_FILE_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_FILE_TITLE' => 'Файлыг хоослох',
    'LBL_ACCESSKEY_CLEAR_FILE_LABEL' => 'Файлыг хоослох',

    'LBL_ACCESSKEY_SELECT_USERS_KEY' => 'U',
    'LBL_ACCESSKEY_SELECT_USERS_TITLE' => 'Хэрэглэгч Сонгох',
    'LBL_ACCESSKEY_SELECT_USERS_LABEL' => 'Хэрэглэгч Сонгох',
    'LBL_ACCESSKEY_CLEAR_USERS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_USERS_TITLE' => 'Хэрэглэгч Арилгах',
    'LBL_ACCESSKEY_CLEAR_USERS_LABEL' => 'Хэрэглэгч Арилгах',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_KEY' => 'A',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_TITLE' => 'Аккаунт сонго',
    'LBL_ACCESSKEY_SELECT_ACCOUNTS_LABEL' => 'Аккаунтыг Сонгох',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_TITLE' => 'Аккаунт Хоослох',
    'LBL_ACCESSKEY_CLEAR_ACCOUNTS_LABEL' => 'Аккаунт Хоослох',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_KEY' => 'M',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_TITLE' => 'Компанит Ажил Сонго',
    'LBL_ACCESSKEY_SELECT_CAMPAIGNS_LABEL' => 'Компанит Ажил Сонго',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_TITLE' => 'Компанит Ажил Цэвэрлэх',
    'LBL_ACCESSKEY_CLEAR_CAMPAIGNS_LABEL' => 'Компанит Ажил Цэвэрлэх',
    'LBL_ACCESSKEY_SELECT_CONTACTS_KEY' => 'C',
    'LBL_ACCESSKEY_SELECT_CONTACTS_TITLE' => 'Харилцагч Сонгох',
    'LBL_ACCESSKEY_SELECT_CONTACTS_LABEL' => 'Харилцагч Сонгох',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_TITLE' => 'Контакт хоослох',
    'LBL_ACCESSKEY_CLEAR_CONTACTS_LABEL' => 'Контакт хоослох',
    'LBL_ACCESSKEY_SELECT_TEAMSET_KEY' => 'Z',
    'LBL_ACCESSKEY_SELECT_TEAMSET_TITLE' => 'Баг сонго',
    'LBL_ACCESSKEY_SELECT_TEAMSET_LABEL' => 'Баг сонго',
    'LBL_ACCESSKEY_CLEAR_TEAMS_KEY' => ' ',
    'LBL_ACCESSKEY_CLEAR_TEAMS_TITLE' => 'Баг хоослох',
    'LBL_ACCESSKEY_CLEAR_TEAMS_LABEL' => 'Баг хоослох',
    'LBL_SERVER_RESPONSE_RESOURCES' => 'Resources used to construct this page (queries, files)',
    'LBL_SERVER_RESPONSE_TIME_SECONDS' => 'секунд.',
    'LBL_SERVER_RESPONSE_TIME' => 'Серверт зарцуулсан хугацаа:',
    'LBL_SERVER_MEMORY_BYTES' => 'байт',
    'LBL_SERVER_MEMORY_USAGE' => 'Серверын санах ой: {0} ({1})',
    'LBL_SERVER_MEMORY_LOG_MESSAGE' => 'Хэрэглээ: - модуль: {0} - үйлдэл: {1}',
    'LBL_SERVER_PEAK_MEMORY_USAGE' => 'Серверын оргил санах ойн хэрэглээ: {0} ({1})',
    'LBL_SHIPPING_ADDRESS' => 'Бараа илгээх хаяг',
    'LBL_SHOW' => 'Үзүүлэх',
    'LBL_STATE' => 'Төлөв:',
    'LBL_STATUS_UPDATED' => 'Таны төлөвийг шинэчлэв!',
    'LBL_STATUS' => 'Төлөв:',
    'LBL_STREET' => 'Гудамж',
    'LBL_SUBJECT' => 'Гарчиг',

    'LBL_INBOUNDEMAIL_ID' => 'Ирсэн мэйл ID',

    'LBL_ALL_SCHEDULERS' => 'All Schedulers',
    'LBL_LEGACY_SCHEDULERS' => 'Legacy Schedulers',
    'LBL_SCHEDULERS' => 'Төлөвлөгч',
    'LBL_RUN_LEGACY_SCHEDULERS' => 'Running Legacy Schedulers',
    'LBL_LEGACY_SCHEDULERS_RUN_SUCCESSFULLY' => 'Legacy Schedulers run successfully!',
    'LBL_RUN_SCHEDULERS' => 'Running Schedulers',
    'LBL_LEGACY_SCHEDULER_FAILED' => 'Not all Schedulers were successful. See Logs.',
    'LBL_PASSED' => 'Passed',
    'LBL_FAILED' => 'Амжилтгүй',

    'LBL_SCENARIO_SALES' => 'Борлуулалт',
    'LBL_SCENARIO_MARKETING' => 'Маркетинг',
    'LBL_SCENARIO_FINANCE' => 'Санхүү',
    'LBL_SCENARIO_SERVICE' => 'Үйлчилгээ',
    'LBL_SCENARIO_PROJECT' => 'Төслийн Удирдлага',

    'LBL_SCENARIO_SALES_DESCRIPTION' => 'This scenario facilitates the management of sales items',
    'LBL_SCENARIO_MAKETING_DESCRIPTION' => 'This scenario facilitates the management of marketing items',
    'LBL_SCENARIO_FINANCE_DESCRIPTION' => 'This scenario facilitates the management of finance related items',
    'LBL_SCENARIO_SERVICE_DESCRIPTION' => 'This scenario facilitates the management of service related items',
    'LBL_SCENARIO_PROJECT_DESCRIPTION' => 'This scenario facilitates the management of project related items',

    'LBL_SYNC' => 'Синхрон хийх',
    'LBL_TABGROUP_ALL' => 'Бүгд',
    'LBL_TABGROUP_ACTIVITIES' => 'Үйл ажиллагаа',
    'LBL_TABGROUP_COLLABORATION' => 'Багийн Ажиллагаа',
    'LBL_TABGROUP_MARKETING' => 'Маркетинг',
    'LBL_TABGROUP_OTHER' => 'Бусад',
    'LBL_TABGROUP_SALES' => 'Борлуулалт',
    'LBL_TABGROUP_SUPPORT' => 'БорДар.Үйлчилгээ',
    'LBL_TASKS' => 'Ажлууд',
    'LBL_THOUSANDS_SYMBOL' => 'K',
    'LBL_TRACK_EMAIL_BUTTON_LABEL' => 'Мэйл Архивлах',
    'LBL_TRACK_EMAIL_BUTTON_TITLE' => 'Мэйл Архивлах',
    'LBL_TOO_MANY_ADDRESSES' => 'You have selected too many email addresses.',
    'LBL_NO_ADDRESSES_SELECTED' => 'Please select an address to send to.',
    'LBL_NOT_ALL_SENT' => 'Not all Emails sent. See logs for more info.',
    'LBL_NOT_VALID_TARGETS' => 'No targets validated to send to.',
    'LBL_ALL_EMAILS_SENT' => 'All test Emails sent successfully',
    'LBL_UNDELETE_BUTTON_LABEL' => 'Сэргээх',
    'LBL_UNDELETE_BUTTON_TITLE' => 'Сэргээх',
    'LBL_UNDELETE_BUTTON' => 'Сэргээх',
    'LBL_UNDELETE' => 'Сэргээх',
    'LBL_UNSYNC' => 'Синк таслах',
    'LBL_UPDATE' => 'Шинэчлэх',
    'LBL_USER_LIST' => 'Хэрэглэгчийн жагсаалт',
    'LBL_USERS' => 'Хэрэглэгчид',
    'LBL_VERIFY_EMAIL_ADDRESS' => 'Checking for existing email entry...',
    'LBL_VERIFY_PORTAL_NAME' => 'Checking for existing portal name...',
    'LBL_VIEW_IMAGE' => 'харах',
    'LBL_CREATE_PORTAL_USER_FAILED' => 'Failed to create portal user',
    'LBL_CREATE_PORTAL_USER_SUCCESS' => 'Created portal user',

    'LNK_ABOUT' => 'Тухай',
    'LNK_ADVANCED_FILTER' => 'Дэвшмэл филтер',
    'LNK_BASIC_FILTER' => 'Түргэн филтерр',
    'LBL_ADVANCED_SEARCH' => 'Дэвшмэл филтер',
    'LBL_QUICK_FILTER' => 'Түргэн филтер',
    'LBL_BASIC_FILTER' => 'Basic Filter',
    'LBL_QUICK' => 'Quick',
    'LNK_SEARCH_NONFTS_VIEW_ALL' => 'Бүгдийг Харуул',
    'LNK_CLOSE' => 'Хаах',
    'LBL_MODIFY_CURRENT_FILTER' => 'Одоох шүүлтийг өөрчлөх',
    'LNK_SAVED_VIEWS' => 'Үзэгдэц',
    'LNK_DELETE' => 'Устгах',
    'LNK_EDIT' => 'Засах',
    'LNK_GET_LATEST' => 'Сүүлийн хувилбар авах',
    'LNK_GET_LATEST_TOOLTIP' => 'Сүүлийн хувилбараар солих',
    'LNK_HELP' => 'Тусламж',
    'LNK_CREATE' => 'Үүсгэх',
    'LNK_LIST_END' => 'Төгсгөл',
    'LNK_LIST_NEXT' => 'Дараахи',
    'LNK_LIST_PREVIOUS' => 'Өмнөх',
    'LNK_LIST_RETURN' => 'Жагсаалтруу буцах',
    'LNK_LIST_START' => 'Эхлэх',
    'LNK_LOAD_SIGNED' => 'Гарын үсэг',
    'LNK_LOAD_SIGNED_TOOLTIP' => 'Replace with signed document',
    'LNK_PRINT' => 'Хэвлэх',
    'LNK_BACKTOTOP' => 'Дээш буцах',
    'LNK_REMOVE' => 'Устгах',
    'LNK_RESUME' => 'Үргэлжлүүлэх',
    'LNK_VIEW_CHANGE_LOG' => 'Өөрчлөлтийн түүх харах',
    'LBL_CHANGE_LOG' => 'Өөрчлөлтийн Лог',

    'NTC_CLICK_BACK' => 'Бровзерийн буцах товчийг дарж алдаагаа засна уу.',
    'NTC_DATE_FORMAT' => '(онон-са-өд)',
    'NTC_DELETE_CONFIRMATION_MULTIPLE' => 'Та сонгогдсон мэдээллийг устгахыг хүсч байна уу?',
    'NTC_SEND_QUEUED_CAMPAIGN_EMAILS' => 'Send Next Batch of Queued Campaign Emails?',
    'NTC_SNOOZE_CONFIRMATION' => 'Are you sure you want to snooze?',
    'NTC_TEMPLATE_IS_USED' => 'The template is used in at least one email marketing record. Are you sure you want to delete it?',
    'NTC_TEMPLATES_IS_USED' => 'The following templates are used in email marketing records. Are you sure you want to delete them?' . PHP_EOL,
    'NTC_DELETE_CONFIRMATION' => 'Та энэ мэдээллийг устгахыг хүсч байна уу?',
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
    'NTC_DELETE_CONFIRMATION_NUM' => 'Та энэ мэдээллийг устгахыг хүсч байна уу ',
    'NTC_UPDATE_CONFIRMATION_NUM' => 'Та энэ мэдээллийг шинэчлэхийг хүсч байна уу ',
    'NTC_DELETE_SELECTED_RECORDS' => ' сонгосон Бичлэг(үүд)?',
    'NTC_LOGIN_MESSAGE' => 'Нэр, нууц үгээ оруулна уу.',
    'NTC_NO_ITEMS_DISPLAY' => 'байхгүй',
    'NTC_REMOVE_CONFIRMATION' => 'Та энэ холбоосыг устгах гэж байна уу? Зөвхөн холбоос арилна. Уг бичлэг устахгүй.',
    'NTC_REQUIRED' => 'Шаардагдах талбарыг үзүүлнэ',
    'NTC_TIME_FORMAT' => '(24:00)',
    'NTC_WELCOME' => 'Мэндчилгээ',
    'NTC_YEAR_FORMAT' => '(онон)',
    'WARN_UNSAVED_CHANGES' => 'Та энэ бичлэгт хийсэн өөрчлөлтөө хадгалаагүй байна. Өөрчлөлтийг "хадгалахгүй" өөр тийш шилжих гэж буйдаа итгэлтэй байна уу?',
    'ERROR_NO_RECORD' => 'Error retrieving record. This record may be deleted or you may not be authorized to view it.',
    'LBL_TEMPLATE_CONFIRMATION' => 'Apply new Email Template? (This will override your current email body and subject field)',
    'WARN_BROWSER_VERSION_WARNING' => '<b>Анхаар:</b> Таны бровзер хуучирч энэ програмтай зохицохгүй. <p></p>Дараахи бровзер ашиглахыг зөвлөж байна:<p></p><ul><li>Internet Explorer 10 (compatibility view not supported)<li>Firefox 32.0<li>Safari 5.1<li>Chrome 37</ul>',
    'WARN_BROWSER_IE_COMPATIBILITY_MODE_WARNING' => '<b>Анхаар:</b> Таны бровзер IE compatibility view горимд байгаа тул таарахгүй.',
    'ERROR_TYPE_NOT_VALID' => 'Алдаа гарлаа. Энэ "Төрөл" буруу байна.',
    'ERROR_NO_BEAN' => 'Bean уншиж чадсангүй.',
    'LBL_DUP_MERGE' => 'Давхардал олох',
    'LBL_MANAGE_SUBSCRIPTIONS' => 'Гишүүнчлэл тохируулах',
    'LBL_MANAGE_SUBSCRIPTIONS_FOR' => 'Гишүүнчлэл тохируулах: ',
    // Ajax status strings
    'LBL_LOADING' => 'Ачааллаж байна...',
    'LBL_SEARCHING' => 'Хайлт хийж байна...',
    'LBL_SAVING_LAYOUT' => 'Дүрслэлийг хадгалж байна...',
    'LBL_SAVED_LAYOUT' => 'Дүрслэлийг хадгалсан.',
    'LBL_SAVED' => 'Хадгалсан',
    'LBL_SAVING' => 'Хадгалж байна',
    'LBL_DISPLAY_COLUMNS' => 'Харуулах мэдээлэл',
    'LBL_HIDE_COLUMNS' => 'Далдлах мэдээлэл',
    'LBL_COLUMNS' => 'Columns',
    'LBL_SEARCH_CRITERIA' => 'Хайлт хийх шүүлт',
    'LBL_SAVED_VIEWS' => 'Хадгалсан үзэх хэлбэр',
    'LBL_PROCESSING_REQUEST' => 'Боловсруулж байна...',
    'LBL_REQUEST_PROCESSED' => 'Дууссан',
    'LBL_AJAX_FAILURE' => 'Ajax -ийн алдаа',
    'LBL_MERGE_DUPLICATES' => 'Нэгтгэх',
    'LBL_SAVED_FILTER_SHORTCUT' => 'Миний шүүлт',
    'LBL_SEARCH_POPULATE_ONLY' => 'Дээрхи формын дагуу хайлт хийх',
    'LBL_DETAILVIEW' => 'Дэлгэрэнгүй үзэх',
    'LBL_LISTVIEW' => 'Жагсаалтаар үзэх',
    'LBL_EDITVIEW' => 'Засварлах цонх',
    'LBL_BILLING_STREET' => 'Гудамж:',
    'LBL_SHIPPING_STREET' => 'Гудамж:',
    'LBL_SEARCHFORM' => 'Хайх цонх',
    'LBL_SAVED_SEARCH_ERROR' => 'Энэ харагдах байдалд нэр өгнө үү.',
    'LBL_DISPLAY_LOG' => 'Лог харах',
    'ERROR_JS_ALERT_SYSTEM_CLASS' => 'Систем',
    'ERROR_JS_ALERT_TIMEOUT_TITLE' => 'Холболтын цаг дууссан',
    'ERROR_JS_ALERT_TIMEOUT_MSG_1' => 'Таны холболт 2 минутын дараа тасрах гэж байна. Та ажлаа хадгалж авна уу.',
    'ERROR_JS_ALERT_TIMEOUT_MSG_2' => 'Таны холболтын цаг дууссан байна.',
    'MSG_JS_ALERT_MTG_REMINDER_AGENDA' => "\nAgenda: ",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING' => 'Уулзалт',
    'MSG_JS_ALERT_MTG_REMINDER_CALL' => 'Дуудлага',
    'MSG_JS_ALERT_MTG_REMINDER_TIME' => 'Цаг: ',
    'MSG_JS_ALERT_MTG_REMINDER_LOC' => 'Хаана: ',
    'MSG_JS_ALERT_MTG_REMINDER_DESC' => 'Тайлбар: ',
    'MSG_JS_ALERT_MTG_REMINDER_STATUS' => 'Төлөв: ',
    'MSG_JS_ALERT_MTG_REMINDER_RELATED_TO' => 'Холбоотой: ',
    'MSG_JS_ALERT_MTG_REMINDER_CALL_MSG' => "\nClick OK to view this call or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_MEETING_MSG' => "\nClick OK to view this meeting or click Cancel to dismiss this message.",
    'MSG_JS_ALERT_MTG_REMINDER_NO_EVENT_NAME' => 'Үйл явдал',
    'MSG_JS_ALERT_MTG_REMINDER_NO_DESCRIPTION' => 'Үйл явлыг оруулаагүй байна.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_LOCATION' => 'Хаана болох байршлыг оруулаагүй байна.',
    'MSG_JS_ALERT_MTG_REMINDER_NO_START_DATE' => 'Хэзээ эхлэхийг оруулаагүй байна.',
    'MSG_LIST_VIEW_NO_RESULTS_BASIC' => 'Үр дүн олдсонгүй.',
    'MSG_LIST_VIEW_NO_RESULTS_CHANGE_CRITERIA' => 'Үр дүн олдсонгүй... Та хайлтын шалгуураа өөрчлөөд үзвэл болж магадгүй?',
    'MSG_LIST_VIEW_NO_RESULTS' => '<item1> -ны/ний үр дүн олдсонгүй',
    'MSG_LIST_VIEW_NO_RESULTS_SUBMSG' => '<item1> -ийг шинэ <item2> -ээр үүсгэх',
    'MSG_LIST_VIEW_CHANGE_SEARCH' => 'эсвэл хайлтын шалгуураа өөрчлөх',
    'MSG_EMPTY_LIST_VIEW_NO_RESULTS' => 'You currently have no records saved. <item2> or <item3> one now.',

    // contextMenu strings
    'LBL_ADD_TO_FAVORITES' => 'Дуртай хаягуудад нэмэх',
    'LBL_CREATE_CONTACT' => 'Харилцагч үүсгэх',
    'LBL_CREATE_CASE' => 'Кейс Нээх',
    'LBL_CREATE_NOTE' => 'Тэмдэглэл үүсгэх',
    'LBL_CREATE_OPPORTUNITY' => 'Боломж Үүсгэх',
    'LBL_SCHEDULE_CALL' => 'Дуудлага бүртгэх',
    'LBL_SCHEDULE_MEETING' => 'Уулзалт товлох',
    'LBL_CREATE_TASK' => 'Ажил үүсгэх',
    //web to lead
    'LBL_GENERATE_WEB_TO_LEAD_FORM' => 'Форм үүсгэх',
    'LBL_SAVE_WEB_TO_LEAD_FORM' => 'Вэб формыг хадгалах',
    'LBL_AVAILABLE_FIELDS' => 'Боломжит талбарууд',
    'LBL_FIRST_FORM_COLUMN' => 'Формын эхний багана',
    'LBL_SECOND_FORM_COLUMN' => 'Формын хоёр дахь багана',
    'LBL_ASSIGNED_TO_REQUIRED' => '"Хариуцагч" талбарыг бөглөнө үү',
    'LBL_RELATED_CAMPAIGN_REQUIRED' => '"Холбоотой компанит ажил" талбарыг бөглөнө үү',
    'LBL_TYPE_OF_PERSON_FOR_FORM' => 'Вэб форм ашиглан үүсгэх ',
    'LBL_TYPE_OF_PERSON_FOR_FORM_DESC' => 'Энэ формыг илгээхэд үүсэх нь ',

    'LBL_ADD_ALL_LEAD_FIELDS' => 'Бүх талбарыг нэм',
    'LBL_RESET_ALL_LEAD_FIELDS' => 'Бүх талбарыг цуцлах',
    'LBL_REMOVE_ALL_LEAD_FIELDS' => 'Бүх талбарыг арилгах',
    'LBL_NEXT_BTN' => 'Дараахи',
    'LBL_ONLY_IMAGE_ATTACHMENT' => 'Only the following supported image type attachments can be embedded: JPG, PNG.',
    'LBL_TRAINING' => 'Community Forum',
    'ERR_MSSQL_DB_CONTEXT' => 'Changed database context to',
    'ERR_MSSQL_WARNING' => 'Анхаар:',

    //Meta-Data framework
    'ERR_CANNOT_CREATE_METADATA_FILE' => 'Error: File [[file]] is missing. Unable to create because no corresponding HTML file was found.',
    'ERR_CANNOT_FIND_MODULE' => 'Error: Module [module] does not exist.',
    'LBL_ALT_ADDRESS' => 'Бусад хаяг:',
    'ERR_SMARTY_UNEQUAL_RELATED_FIELD_PARAMETERS' => 'Error: There are an unequal number of arguments for the \'key\' and \'copy\' elements in the displayParams array.',

    /* MySugar Framework (for Home and Dashboard) */
    'LBL_DASHLET_CONFIGURE_GENERAL' => 'Ерөнхий',
    'LBL_DASHLET_CONFIGURE_FILTERS' => 'Шүүлт',
    'LBL_DASHLET_CONFIGURE_MY_ITEMS_ONLY' => 'Зөвхөн миний зүйлс',
    'LBL_DASHLET_CONFIGURE_TITLE' => 'Самбарын нэр',
    'LBL_DASHLET_CONFIGURE_DISPLAY_ROWS' => 'Үзэгдэх мөр',

    // MySugar status strings
    'LBL_MAX_DASHLETS_REACHED' => 'You have reached the maximum number of SuiteCRM Dashlets your administrator has set. Please remove a SuiteCRM Dashlet to add more.',
    'LBL_ADDING_DASHLET' => 'SuiteCRM самбар нэмж байна...',
    'LBL_ADDED_DASHLET' => 'SuiteCRM самбар нэмэв',
    'LBL_REMOVE_DASHLET_CONFIRM' => 'Та энэ SuiteCRM самбарыг хаахад итгэлтэй байна уу?',
    'LBL_REMOVING_DASHLET' => 'SuiteCRM самбар хааж байна...',
    'LBL_REMOVED_DASHLET' => 'SuiteCRM самбар хаав',
    'LBL_MAX_DASHLET_COLUMNS' => "Maximum of %s columns can be displayed.",
    'LBL_RETRIEVING_XML_DATA' => "There was a problem retrieving the XML data:\n",

    // MySugar Menu Options

    'LBL_LOADING_PAGE' => 'Хуудсыг ачааллаж байна, түр хүлээнэ үү...',

    'LBL_RELOAD_PAGE' => 'Please <a href="javascript: window.location.reload()">reload the window</a> to use this SuiteCRM Dashlet.',
    'LBL_ADD_DASHLETS' => 'Самбар нэмэх',
    'LBL_CLOSE_DASHLETS' => 'Хаах',
    'LBL_OPTIONS' => 'Тохиргоо',
    'LBL_1_COLUMN' => '1 багана',
    'LBL_2_COLUMN' => '2 багана',
    'LBL_3_COLUMN' => '3 багана',
    'LBL_PAGE_NAME' => 'Хуудасны нэр',

    'LBL_SEARCH_RESULTS' => 'Хайлтын Үр дүнгүүд',
    'LBL_SEARCH_MODULES' => 'Модулиуд',
    'LBL_SEARCH_TOOLS' => 'Багажууд',
    'LBL_SEARCH_HELP_TITLE' => 'Хайх зөвлөмж',
    /* End MySugar Framework strings */

    'LBL_NO_IMAGE' => 'Зураг байхгүй',

    'LBL_MODULE' => 'Модуль',

    //adding a label for address copy from left
    'LBL_COPY_ADDRESS_FROM_LEFT' => 'Зүүн талаас хаяг хуул:',
    'LBL_SAVE_AND_CONTINUE' => 'Хадгалж үргэлжлүүлэх',

    'LBL_SEARCH_HELP_TEXT' => '<p><br /><strong>Multiselect controls</strong></p><ul><li>Click on the values to select an attribute.</li><li>Ctrl-click&nbsp;to&nbsp;select multiple. Mac users use CMD-click.</li><li>To select all values between two attributes,&nbsp; click first value&nbsp;and then shift-click last value.</li></ul><p><strong>Advanced Search & Layout Options</strong><br><br>Using the <b>Saved Search & Layout</b> option, you can save a set of search parameters and/or a custom List View layout in order to quickly obtain the desired search results in the future. You can save an unlimited number of custom searches and layouts. All saved searches appear by name in the Saved Searches list, with the last loaded saved search appearing at the top of the list.<br><br>To customize the List View layout, use the Hide Columns and Display Columns boxes to select which fields to display in the search results. For example, you can view or hide details such as the record name, and assigned user, and assigned team in the search results. To add a column to List View, select the field from the Hide Columns list and use the left arrow to move it to the Display Columns list. To remove a column from List View, select it from the Display Columns list and use the right arrow to move it to the Hide Columns list.<br><br>If you save layout settings, you will be able to load them at any time to view the search results in the custom layout.<br><br>To save and update a search and/or layout:<ol><li>Enter a name for the search results in the <b>Save this search as</b> field and click <b>Save</b>.The name now displays in the Saved Searches list adjacent to the <b>Clear</b> button.</li><li>To view a saved search, select it from the Saved Searches list. The search results are displayed in the List View.</li><li>To update the properties of a saved search, select the saved search from the list, enter the new search criteria and/or layout options in the Advanced Search area, and click <b>Update</b> next to <b>Modify Current Search</b>.</li><li>To delete a saved search, select it in the Saved Searches list, click <b>Delete</b> next to <b>Modify Current Search</b>, and then click <b>OK</b> to confirm the deletion.</li></ol><p><strong>Tips</strong><br><br>By using the % as a wildcard operator you can make your search more broad. For example instead of just searching for results that equal "Apples" you could change your search to "Apples%" which would match all results that start with the word Apples but could contain other characters as well.</p>',

    //resource management
    'ERR_QUERY_LIMIT' => 'Error: Query limit of $limit reached for $module module.',
    'ERROR_NOTIFY_OVERRIDE' => 'Error: ResourceObserver->notify() needs to be overridden.',

    //tracker labels
    'ERR_MONITOR_FILE_MISSING' => 'Error: Unable to create monitor because metadata file is empty or file does not exist.',
    'ERR_MONITOR_NOT_CONFIGURED' => 'Error: There is no monitor configured for requested name',
    'ERR_UNDEFINED_METRIC' => 'Error: Unable to set value for undefined metric',
    'ERR_STORE_FILE_MISSING' => 'Error: Unable to find Store implementation file',

    'LBL_MONITOR_ID' => 'Монитор Id',
    'LBL_USER_ID' => 'Хэрэглэгчийн ID',
    'LBL_MODULE_NAME' => 'Модулийн нэр',
    'LBL_ITEM_ID' => 'Элементийн ID',
    'LBL_ITEM_SUMMARY' => 'Товч харах',
    'LBL_ACTION' => 'Үйлдэл',
    'LBL_SESSION_ID' => 'Холболтын ID',
    'LBL_BREADCRUMBSTACK_CREATED' => 'BreadCrumbStack created for user id {0}',
    'LBL_VISIBLE' => 'Бичлэг харагдах',
    'LBL_DATE_LAST_ACTION' => 'Сүүлд үйлдэл хийсэн огноо',

    //jc:#12287 - For javascript validation messages
    'MSG_IS_NOT_BEFORE' => '-с өмнө биш',
    'MSG_IS_MORE_THAN' => '-с илүү',
    'MSG_SHOULD_BE' => 'байх',
    'MSG_OR_GREATER' => 'эсвэл их',

    'LBL_LIST' => 'Жагсаалт',
    'LBL_CREATE_BUG' => 'Прог.-н алдаа бүртгэх',

    'LBL_OBJECT_IMAGE' => 'обьектийн зураг',
    //jchi #12300
    'LBL_MASSUPDATE_DATE' => 'Огноог сонгоно уу',

    'LBL_VALIDATE_RANGE' => '-нь зөвшөөрөгдөх хүрээнээс хэтэрсэн байна',
    'LBL_CHOOSE_START_AND_END_DATES' => 'Эхлэл, төгсгөл огноог сонгоно уу',
    'LBL_CHOOSE_START_AND_END_ENTRIES' => 'Эхлэл, төгсгөл хүрээг сонгоно уу',

    //jchi #  20776
    'LBL_DROPDOWN_LIST_ALL' => 'Бүгд',

    //Connector
    'ERR_CONNECTOR_FILL_BEANS_SIZE_MISMATCH' => 'Error: The Array count of the bean parameter does not match the Array count of the results.',
    'ERR_MISSING_MAPPING_ENTRY_FORM_MODULE' => 'Error: Missing mapping entry for module.',
    'ERROR_UNABLE_TO_RETRIEVE_DATA' => 'Error: Unable to retrieve data for {0} Connector. The service may currently be inaccessible or the configuration settings may be invalid. Connector error message: ({1}).',

    // fastcgi checks
    'LBL_FASTCGI_LOGGING' => 'For optimal experience using IIS/FastCGI sapi, set fastcgi.logging to 0 in your php.ini file.',

    //Collection Field
    'LBL_COLLECTION_NAME' => 'Нэр',
    'LBL_COLLECTION_PRIMARY' => 'Үндсэн',
    'ERROR_MISSING_COLLECTION_SELECTION' => 'Шаардлагатай талбар хоосон байна',

    //MB -Fixed Bug #32812 -Max
    'LBL_ASSIGNED_TO_NAME' => 'Хариуцагч',
    'LBL_DESCRIPTION' => 'Тайлбар',

    'LBL_YESTERDAY' => 'өчигдөр',
    'LBL_TODAY' => 'өнөөдөр',
    'LBL_TOMORROW' => 'маргааш',
    'LBL_NEXT_WEEK' => 'ирэх долоо хоног',
    'LBL_NEXT_MONDAY' => 'ирэх Даваа гариг',
    'LBL_NEXT_FRIDAY' => 'ирэх Баасан гариг',
    'LBL_TWO_WEEKS' => 'хоёр долоо хоног',
    'LBL_NEXT_MONTH' => 'ирэх сар',
    'LBL_FIRST_DAY_OF_NEXT_MONTH' => 'дараа сарын эхний өдөр',
    'LBL_THREE_MONTHS' => 'гурван сар',
    'LBL_SIXMONTHS' => 'зургаан сар',
    'LBL_NEXT_YEAR' => 'ирэх жил',

    //Datetimecombo fields
    'LBL_HOURS' => 'Цаг',
    'LBL_MINUTES' => 'Минут',
    'LBL_MERIDIEM' => 'Үд дунд',
    'LBL_DATE' => 'Огноо',
    'LBL_DASHLET_CONFIGURE_AUTOREFRESH' => 'Автоматаар шинэчлэх',

    'LBL_DURATION_DAY' => 'өдөр',
    'LBL_DURATION_HOUR' => 'цаг',
    'LBL_DURATION_MINUTE' => 'минут',
    'LBL_DURATION_DAYS' => 'өдөр',
    'LBL_DURATION_HOURS' => 'Үргэлжилсэн цаг',
    'LBL_DURATION_MINUTES' => 'Үргэлжилсэн минут',

    //Calendar widget labels
    'LBL_CHOOSE_MONTH' => 'Сар сонгох',
    'LBL_ENTER_YEAR' => 'Жил оруулах',
    'LBL_ENTER_VALID_YEAR' => 'Зөв он оруулна уу',

    //File write error label
    'ERR_FILE_WRITE' => 'Алдаа: {0} файлд бичиж чадсангүй. Системийн болон вэб серверийн эрх (permission)-ийг шалгана уу.',
    'ERR_FILE_NOT_FOUND' => 'Алдаа: {0} файлыг ачааллаж чадсангүй. Систем болон вэб серверийн эрх (permission) -ийг шалгана уу.',

    'LBL_AND' => 'Бас',

    // File fields
    'LBL_SEARCH_EXTERNAL_API' => 'Гадна буй файл',
    'LBL_EXTERNAL_SECURITY_LEVEL' => 'Нууцлал',

    //IMPORT SAMPLE TEXT
    'LBL_IMPORT_SAMPLE_FILE_TEXT' => '
"This is a sample import file which provides an example of the expected contents of a file that is ready for import."
"The file is a comma-delimited .csv file, using double-quotes as the field qualifier."

"The header row is the top-most row in the file and contains the field labels as you would see them in the application."
"These labels are used for mapping the data in the file to the fields in the application."

"Notes: The database names could also be used in the header row. This is useful when you are using phpMyAdmin or another database tool to provide an exported list of data to import."
"The column order is not critical as the import process matches the data to the appropriate fields based on the header row."


"To use this file as a template, do the following:"
"1. Remove the sample rows of data"
"2. Remove the help text that you are reading right now"
"3. Input your own data into the appropriate rows and columns"
"4. Save the file to a known location on your system"
"5. Click on the Import option from the Actions menu in the application and choose the file to upload"
   ',
    //define labels to be used for overriding local values during import/export

    'LBL_NOTIFICATIONS_NONE' => 'Одоогоор санамж алга',
    'ERR_NOTIFICATIONS_MARK_AS_READ' => 'Error while trying to mark notifications as read',
    'ERR_FIELD_LOGIC_BACKEND_CALCULATION' => 'Error while trying to get the value',
    'LBL_FAILED_TO_UPDATE_TEMPLATE_VARIABLES' => 'Failed to update template variables',
    'LBL_ALT_SORT_DESC' => 'Буурахаар эрэмлэв',
    'LBL_ALT_SORT_ASC' => 'Өсөхөөр эрэмбэлэв',
    'LBL_ALT_SORT' => 'Сортлох',
    'LBL_ALT_SHOW_OPTIONS' => 'Тохиргоо үзүүлэх',
    'LBL_ALT_HIDE_OPTIONS' => 'Тохиргоо нуух',
    'LBL_ALT_MOVE_COLUMN_LEFT' => 'Сонгосон зүйлээ зүүн талын лист рүү зөөнө үү',
    'LBL_ALT_MOVE_COLUMN_RIGHT' => 'Сонгосон зүйлээ баруун талын лист рүү зөөнө үү',
    'LBL_ALT_MOVE_COLUMN_UP' => 'Сонгосон зүйлээ дэлгэцэнд үзүүлэх эрэмбийн дагуу дээр зөөж байрлуулна уу',
    'LBL_ALT_MOVE_COLUMN_DOWN' => 'Сонгосон зүйлээ үзүүлэх дарааллын дагуу доош зөөнө үү',
    'LBL_ALT_INFO' => 'Мэдээлэл',
    'MSG_DUPLICATE' => 'The {0} record you are about to create might be a duplicate of an {0} record that already exists. {1} records containing similar names are listed below.<br>Click Create {1} to continue creating this new {0}, or select an existing {0} listed below.',
    'MSG_SHOW_DUPLICATES' => 'The {0} record you are about to create might be a duplicate of a {0} record that already exists. {1} records containing similar names are listed below. Click Save to continue creating this new {0}, or click Cancel to return to the module without creating the {0}.',
    'LBL_EMAIL_TITLE' => 'мэйл хаяг',
    'LBL_EMAIL_OPT_TITLE' => 'ашиглахгүй мэйл хаяг',
    'LBL_EMAIL_INV_TITLE' => 'буруу майл хаяг',
    'LBL_EMAIL_PRIM_TITLE' => 'Үндсэн мэйл хаяг болгох',
    'LBL_SELECT_ALL_TITLE' => 'Бүгдийг сонгох',
    'LBL_SELECT_THIS_ROW_TITLE' => 'Энэ мөрийг сонгох',

    //for upload errors
    'UPLOAD_ERROR_TEXT' => 'ERROR: There was an error during upload. Error code: {0} - {1}',
    'UPLOAD_ERROR_TEXT_SIZEINFO' => 'ERROR: There was an error during upload. Error code: {0} - {1}. The upload_maxsize is {2} ',
    'UPLOAD_ERROR_HOME_TEXT' => 'ERROR: There was an error during your upload, please contact an administrator for help.',
    'UPLOAD_MAXIMUM_EXCEEDED' => 'Оруулах файлын хэмжээ ({0} bytes) зөвшөөрөгдсөн: {1} bytes дээж хэмжээнээс хэтрэв',
    'UPLOAD_REQUEST_ERROR' => 'Алдаа гарав. Хуудсыг refresh хийж дахин оролдож үзнэ үү.',

    //508 used Access Keys
    'LBL_EDIT_BUTTON_KEY' => 'i',
    'LBL_EDIT_BUTTON_LABEL' => 'Засах',
    'LBL_EDIT_BUTTON_TITLE' => 'Засах',
    'LBL_DUPLICATE_BUTTON_KEY' => 'u',
    'LBL_DUPLICATE_BUTTON_LABEL' => 'Давхардсан',
    'LBL_DUPLICATE_BUTTON_TITLE' => 'Давхардсан',
    'LBL_DISABLE_USER_2FA' => 'Disable 2FA',
    'LBL_DELETE_BUTTON_KEY' => 'd',
    'LBL_DELETE_BUTTON_LABEL' => 'Устгах',
    'LBL_DELETE_BUTTON_TITLE' => 'Устгах',
    'LBL_BULK_ACTION_BUTTON_LABEL' => 'Багц Үйлдэл',
    'LBL_BULK_ACTION_BUTTON_LABEL_MOBILE' => 'Үйлдэл',
    'LBL_TOO_FEW_SELECTED' => 'Invalid number of records selected. You must select a minimum of {min} records.',
    'LBL_TOO_MANY_SELECTED' => 'Invalid number of records selected. You must select a maximum of {max} records.',
    'LBL_SELECT_ALL_NOT_ALLOWED' => 'Selecting all records is not available for this action. Please select individual records.',
    'LBL_MISSING_HANDLER_DATA' => 'Unexpected error. Missing bulk action handler data from response',
    'LBL_MISSING_HANDLER' => 'Unexpected error. No handler defined for the select bulk action',
    'LBL_MISSING_HANDLER_DATA_ROUTE' => 'Unexpected error. Missing bulk action route',
    'LBL_ACTION_ERROR' => 'Unexpected error when calling action',
    'LBL_BULK_ACTION_ERROR' => 'Unexpected error when calling Bulk Action',
    'LBL_BULK_ACTION_DELETE_SUCCESS' => 'Record(s) deleted successfully',
    'LBL_BULK_ACTION_MASS_UPDATE_CONFIRMATION' => 'Are you sure you want to update the selected record(s)?',
    'LBL_BULK_ACTION_MASS_UPDATE_SUCCESS' => 'All Record(s) updated successfully',
    'LBL_BULK_ACTION_MASS_UPDATE_PARTIAL_SUCCESS' => 'Partial success. Some records were not updated. please check log',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_FIELDS' => 'No fields to update',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_RECORDS' => 'No records to update',
    'LBL_BULK_ACTION_MASS_UPDATE_NO_ACLS' => 'Insufficient Privilege, Save action not allowed',
    'LBL_UNEXPECTED_ERROR' => 'Unexpected error. No able to perform action.',
    'LBL_RECORD_DELETE_SUCCESS' => 'Record deleted successfully',
    'LBL_RECORD_DELETE_ALL_SUCCESS' => 'Records deleted successfully',
    'LBL_RECORD_SNOOZE_SUCCESS' => 'Notification Snoozed',
    'LBL_ERROR_SAVING' => 'Error occurred while saving record',
    'LBL_SAVE_BUTTON_KEY' => 'a',
    'LBL_SAVE_BUTTON_LABEL' => 'Хадгалах',
    'LBL_NEW_EM_SURVEY' => 'New Survey Email',
    'LBL_NEW_EM_TRANSACTIONAL' => 'New Transactional Email',
    'LBL_NEW_EM_MARKETING' => 'New Marketing Email',
    'LBL_NEW_SURVEY' => 'New Survey',
    'LBL_WEB_TO_LEAD' => 'New Web to Person Form',
    'LBL_TYPE' => 'Төрөл',
    'LBL_DATE_START' => 'Date Start',
    'LBL_SEND_DATE' => 'Илгээсэн огноо',
    'LBL_SCHEDULE_BUTTON_LABEL' => 'Schedule',
    'LBL_UNABLE_TO_UNSCHEDULE' => 'Unable to unschedule as not scheduled',
    'LBL_SAVE_BUTTON_TITLE' => 'Хадгалах',
    'LBL_SAVE_CONTINUE_LABEL' => 'Save And Continue',
    'LBL_CANCEL_BUTTON_KEY' => 'l',
    'LBL_CANCEL_BUTTON_LABEL' => 'Цуцлах',
    'LBL_CANCEL_BUTTON_TITLE' => 'Цуцлах',
    'LBL_FIRST_INPUT_EDIT_VIEW_KEY' => '7',
    'LBL_ADV_SEARCH_LNK_KEY' => '8',
    'LBL_FIRST_INPUT_SEARCH_KEY' => '9',

    'ANNUAL_REVENUE_BY_ACCOUNTS' => 'Annual Revenue By Accounts',
    'PIPELINE_BY_SALES_STAGE' => 'Борлуулалтын хоолой, борлуулалтын шатаар',
    'LEADS_BY_SOURCE' => 'Leads By Source',
    'LEADS_BY_STATUS' => 'Leads By Status',
    'ACCOUNT_TYPES_PER_MONTH' => 'New Accounts by Month',

    'ERR_CONNECTOR_NOT_ARRAY' => 'connector array in {0} been defined incorrectly or is empty and could not be used.',
    'ERR_SUHOSIN' => 'Upload stream is blocked by Suhosin, please add &quot;upload&quot; to suhosin.executor.include.whitelist (See suitecrm.log for more information)',
    'ERR_BAD_RESPONSE_FROM_SERVER' => 'Серверээс алдаатай хариу ирэв',
    'LBL_ACCOUNT_PRODUCT_QUOTE_LINK' => 'Үнийн санал',
    'LBL_ACCOUNT_PRODUCT_SALE_PRICE' => 'Борлуулах үнэ',
    'LBL_EMAIL_CHECK_INTERVAL_DOM' => array(
        '-1' => 'Гараар',
        '5' => '5 мин тутамд',
        '15' => '15 мин тутам',
        '30' => '30 мин тутамд',
        '60' => 'Цаг тутам',
    ),

    'ERR_A_REMINDER_IS_EMPTY_OR_INCORRECT' => 'Сэрүүлэг хоосон эсвэл алдаатай байна.',
    'ERR_REMINDER_IS_NOT_SET_POPUP_OR_EMAIL' => 'Дэлгэцээр, майлээр сэрүүлэг очихоор тохируулагдаагүй байна.',
    'ERR_NO_INVITEES_FOR_REMINDER' => 'Сэрүүлэгт урьсан хүн алга.',
    'LBL_DELETE_REMINDER_CONFIRM' => 'Сэрүүлэгт хамт орсон хүн алга, та сэрүүлгийг усгах хүсэлтэй байна уу?',
    'LBL_DELETE_REMINDER' => 'Сэрүүлгийг устгах',
    'LBL_OK' => 'Ок',
    'LBL_PROCEED' => 'Proceed',

    'LBL_COLUMNS_FILTER_HEADER_TITLE' => 'Баганыг сонгох',
    'LBL_COLUMN_CHOOSER' => 'Багана сонгогч',
    'LBL_SAVE_CHANGES_BUTTON_TITLE' => 'Өөрчлөлтийг хадгалах',
    'LBL_DISPLAYED' => 'Үзүүлсэн',
    'LBL_HIDDEN' => 'Хаасан',
    'ERR_EMPTY_COLUMNS_LIST' => 'Дор хаяж нэг элемент шаардлагатай',

    'LBL_FILTER_HEADER_TITLE' => 'Шүүлтүүр',

    'LBL_CATEGORY' => 'Категори',
    'LBL_LIST_CATEGORY' => 'Категори',
    'ERR_FACTOR_TPL_INVALID' => 'Фактор нэвтрэлтийн мессеж алдаатай байна, Админдаа хандана уу.',
    'LBL_SUBTHEMES' => 'Загвар',
    'LBL_SUBTHEME_OPTIONS_DAWN' => 'Үүр',
    'LBL_SUBTHEME_OPTIONS_DAY' => 'Өдөр',
    'LBL_SUBTHEME_OPTIONS_DUSK' => 'Үдэш',
    'LBL_SUBTHEME_OPTIONS_NIGHT' => 'Шөнө',
    'LBL_SUBTHEME_OPTIONS_NOON' => 'Үдийн 12 цаг',

    'LBL_CONFIRM_DISREGARD_DRAFT_TITLE' => 'Нооргийг устгах',
    'LBL_CONFIRM_DISREGARD_DRAFT_BODY' => 'Энэ үйдэл энэ мэйлийг устгах болно, та зөвшөөрч байна уу?',
    'LBL_CONFIRM_DISREGARD_EMAIL_TITLE' => 'Мэйл бичих цонхыг хаах',
    'LBL_CONFIRM_DISREGARD_EMAIL_BODY' => 'Энэ цонхыг хаахад энд оруулсан мэдээлэл устах болно, хаах уу?',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_TITLE' => 'Мэйлын загвар тусгаж оруулах',
    'LBL_CONFIRM_APPLY_EMAIL_TEMPLATE_BODY' => 'Энэ үйлдэл мэйлын Гарчиг, үндсэн Текстийг дарах болно, үргэлжлүүлэх үү?',

    'LBL_CONFIRM_OPT_IN_TITLE' => 'Баталгаажсан сонголт',
    'LBL_OPT_IN_TITLE' => 'Оруулах',
    'LBL_CONFIRM_OPT_IN_DATE' => 'Сонголт баталгаажсан огноо',
    'LBL_CONFIRM_OPT_IN_SENT_DATE' => 'Сонголт баталгаажилт илгээсэн огноо',
    'LBL_CONFIRM_OPT_IN_FAIL_DATE' => 'Сонголт баталгаажилт амжилтгүй болсон огноо',
    'LBL_CONFIRM_OPT_IN_TOKEN' => 'Сонголт баталгаажсан Токен',
    'ERR_OPT_IN_TPL_NOT_SET' => 'Opt In мэйлын загвар темплейт тохируулагдаагүй байна. Мэйлын тохироо хэсэгт орж тохируулна уу.',
    'ERR_OPT_IN_RELATION_INCORRECT' => 'Opt In нь уг мэйл хаяг ямар нэг Харилцагч байгууллага/Хүн/Сонирхол/Зорилт (Account/Contact/Lead/Target) -д хамааралтай байхыг шаарддаг',

    'LBL_SECURITYGROUP_NONINHERITABLE' => 'Уламжлуулж болохгүй Групп',
    'LBL_PRIMARY_GROUP' => "Үндсэн групп",

    // footer
    'LBL_SUITE_TOP' => 'Дээш буцах',
    'LBL_SUITE_SUPERCHARGED' => 'SuiteCRM-ээр цэнэглэгдсэн',
    'LBL_SUITE_POWERED_BY' => 'SugarCRM-д суурилагдсан',
    'LBL_SUITE_DESC1' => 'SuiteCRM has been written and assembled by <a href="https://suitecrm.com/">SuiteCRM Ltd</a>. The Program is provided AS IS, without warranty. Licensed under AGPLv3.',
    'LBL_SUITE_DESC2' => 'This program is free software; you can redistribute it and/or modify it under the terms of the GNU Affero General Public License version 3 as published by the Free Software Foundation, including the additional permission set forth in the source code header.',
    'LBL_SUITE_DESC3' => 'SuiteCRM is a trademark of SuiteCRM Ltd. All other company and product names may be trademarks of the respective companies with which they are associated.',
    'LBL_GENERATE_PASSWORD_BUTTON_TITLE' => 'Нууц үг шинэчлэх',
    'LBL_SEND_CONFIRM_OPT_IN_EMAIL' => 'Opt In зөвшөөрөл авах мэйл илгээх',
    'LBL_CONFIRM_OPT_IN_ONLY_FOR_PERSON' => 'Confirm Opt In Email sending only for Accounts/Contacts/Leads/Prospects',
    'LBL_CONFIRM_OPT_IN_IS_DISABLED' => 'Confirm Opt In Email sending is disabled, enable Confirm Opt In option in Email Settings or contact your Administrator.',
    'LBL_CONTACT_HAS_NO_PRIMARY_EMAIL' => 'Confirm Opt In Email sending is not possible because the Contact has not Primary Email Address',
    'LBL_CONFIRM_EMAIL_SENDING_FAILED' => 'Confirm Opt In Email sending failed',
    'LBL_CONFIRM_EMAIL_SENT' => 'Confirm Opt In Email sent successfully',

    'LBL_SEND_TEST_EMAIL' => 'Тест мэйл илгээх',
    'LBL_SEND_TEST_EMAIL_DESC' => 'Please select the Email Addresses / User(s) and/or Target List(s) to send to.',
    'LBL_EMAIL_SENT_SUCCESSFULLY' => 'Email sent successfully',
    'LBL_PROSPECT_LIST_NAME' => 'Зорилтын жасгаалт',

    //List View Column Selector Modal
    'LBL_COLUMN_SELECTOR_DISPLAYED_COLS' => 'DISPLAYED',
    'LBL_COLUMN_SELECTOR_HIDDEN_COLS' => 'HIDDEN',
    'LBL_COLUMN_SELECTOR_CLOSE_BUTTON' => 'Хаах',
    'LBL_COLUMN_SELECTOR_SAVE_BUTTON' => 'Save Changes',
    'LBL_COLUMN_SELECTOR_MODAL_TITLE' => 'Choose Columns',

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
    'LBL_ENABLED' => 'Идэвхтэй',
    'LBL_DISABLE' => 'Disable',
    'LBL_GENERATED' => 'Generated',
    'LBL_REGENERATE_CODES' => 'Regenerate',
    'LBL_REGENERATED_BACKUP_CODES' => 'Backup Codes Regenerated'

);

$app_list_strings['moduleList']['Library'] = 'Номын сан';
$app_list_strings['moduleList']['EmailAddresses'] = 'Мэйл хаяг';
$app_list_strings['project_priority_default'] = 'Дундаж';
$app_list_strings['project_priority_options'] = array(
    'High' => 'Өндөр',
    'Medium' => 'Дундаж',
    'Low' => 'Бага',
);

//GDPR lawful basis options
$app_list_strings['lawful_basis_dom'] = array(
    '' => '',
    'consent' => 'Зөвшөөрөл',
    'contract' => 'Гэрээ',
    'legal_obligation' => 'Хууль эрх зүйн хариуцлага',
    'protection_of_interest' => 'Protection of interest',
    'public_interest' => 'Нийтийн ашиг сонирхол',
    'legitimate_interest' => 'Хууль ёсны ашиг сонирхол',
    'withdrawn' => 'Татгалзал',
);
//End GDPR lawful basis options

//GDPR lawful basis source options
$app_list_strings['lawful_basis_source_dom'] = array(
    '' => '',
    'website' => 'Вэбсайт',
    'phone' => 'Утас',
    'given_to_user' => 'Хэрэглэгчид өгсөн',
    'email' => 'Е-мэйл',
    'third_party' => 'Гуравдагч тал',
);
//End GDPR lawful basis source options

$app_list_strings['moduleList']['KBDocuments'] = 'Мэдлэгийн Сан (МС)';

$app_list_strings['countries_dom'] = array(
    '' => '',
    'ABU DHABI' => 'АБУ-ДАБИ',
    'ADEN' => 'АДЕН',
    'AFGHANISTAN' => 'АФГАНИСТАН',
    'ALBANIA' => 'АЛБАНИ',
    'ALGERIA' => 'АЛЖИР',
    'AMERICAN SAMOA' => 'АМЕРИКИЙН СОМАО',
    'ANDORRA' => 'АНДОРРА',
    'ANGOLA' => 'АНГОЛЬ',
    'ANTARCTICA' => 'АНТРАКТИК',
    'ANTIGUA' => 'АНТИГУА',
    'ARGENTINA' => 'АРГЕНТИН',
    'ARMENIA' => 'АРМЕНИ',
    'ARUBA' => 'АРУБА',
    'AUSTRALIA' => 'АВСТРАЛИ',
    'AUSTRIA' => 'АВСТРИ',
    'AZERBAIJAN' => 'АЗЕРБАЖАН',
    'BAHAMAS' => 'БАХАМ',
    'BAHRAIN' => 'БАХРАЙ',
    'BANGLADESH' => 'БАНГЛАДЕШ',
    'BARBADOS' => 'БАРБАДОС',
    'BELARUS' => 'БЕЛАРУС',
    'BELGIUM' => 'БЕЛЬГИ',
    'BELIZE' => 'БЕЛИЗ',
    'BENIN' => 'БЕНИН',
    'BERMUDA' => 'БЕРМУД',
    'BHUTAN' => 'БУТАН',
    'BOLIVIA' => 'БОЛИВ',
    'BOSNIA' => 'БОСНИ',
    'BOTSWANA' => 'БОТСВАНИ',
    'BOUVET ISLAND' => 'БОВИЕТЫН АРЛУУД',
    'BRAZIL' => 'БРАЗИЛ',
    'BRITISH ANTARCTICA TERRITORY' => 'BRITISH ANTARCTICA TERRITORY',
    'BRITISH INDIAN OCEAN TERRITORY' => 'BRITISH INDIAN OCEAN TERRITORY',
    'BRITISH VIRGIN ISLANDS' => 'BRITISH VIRGIN ISLANDS',
    'BRITISH WEST INDIES' => 'BRITISH WEST INDIES',
    'BRUNEI' => 'БРУНЕЙ',
    'BULGARIA' => 'БОЛГАР',
    'BURKINA FASO' => 'БУРКИНА-ФАСО',
    'BURUNDI' => 'БУРУНДИ',
    'CAMBODIA' => 'КАМБОДЖ',
    'CAMEROON' => 'КАМЕРУН',
    'CANADA' => 'КАНАДА',
    'CANAL ZONE' => 'КАНАЛЫН БҮС',
    'CANARY ISLAND' => 'КАНАРЫН АРЛУУД',
    'CAPE VERDI ISLANDS' => 'CAPE VERDI ISLANDS',
    'CAYMAN ISLANDS' => 'КАЙМАНЫ АРЛУУД',
    'CHAD' => 'ЧАД',
    'CHANNEL ISLAND UK' => 'CHANNEL ISLAND UK',
    'CHILE' => 'ЧИЛ',
    'CHINA' => 'ХЯТАД',
    'CHRISTMAS ISLAND' => 'CHRISTMAS ISLAND',
    'COCOS (KEELING) ISLAND' => 'КОКОСЫН АРЛУУД',
    'COLOMBIA' => 'КОЛУМБ',
    'COMORO ISLANDS' => 'КОМОРЫН АРЛУУД',
    'CONGO' => 'КОНГО',
    'CONGO KINSHASA' => 'ЗАЙР',
    'COOK ISLANDS' => 'COOK ISLANDS',
    'COSTA RICA' => 'КОСТА-РИКА',
    'CROATIA' => 'ХОРВАТИ',
    'CUBA' => 'КУБА',
    'CURACAO' => 'КЮРАСАО',
    'CYPRUS' => 'КИПР',
    'CZECH REPUBLIC' => 'ЧЕХИ',
    'DAHOMEY' => 'БЕНИН',
    'DENMARK' => 'ДАНИ',
    'DJIBOUTI' => 'ДЖИБУТИ',
    'DOMINICA' => 'ДОМИНИК',
    'DOMINICAN REPUBLIC' => 'ДОМИНИК БНУ',
    'DUBAI' => 'ДУБАЙ',
    'ECUADOR' => 'ЭКВАДОР',
    'EGYPT' => 'ЕГИПЕТ',
    'EL SALVADOR' => 'САЛЬВАДОР',
    'EQUATORIAL GUINEA' => 'ЭКВАТОРИЙН ГВИНЕА',
    'ESTONIA' => 'ЭСТОНИ',
    'ETHIOPIA' => 'ЭТИОП',
    'FAEROE ISLANDS' => 'ФАРЕРЙИН АРЛУУД',
    'FALKLAND ISLANDS' => 'ФОЛКЛАНДЫН АРЛУУД',
    'FIJI' => 'ФИЖИ',
    'FINLAND' => 'ФИНЛЯНДИ',
    'FRANCE' => 'ФРАНЦ',
    'FRENCH GUIANA' => 'ФРАНЦ ГВИАНА',
    'FRENCH POLYNESIA' => 'ФРАНЦЫН ПОЛИНЕЗ',
    'GABON' => 'ГАБОН',
    'GAMBIA' => 'ГАМБИЯ',
    'GEORGIA' => 'ГРҮЖ',
    'GERMANY' => 'ГЕРМАН',
    'GHANA' => 'ГАНА',
    'GIBRALTAR' => 'ГИБРАЛТАР',
    'GREECE' => 'ГРЕК',
    'GREENLAND' => 'ГРЕНЛАНД',
    'GUADELOUPE' => 'ГУАДЕЛУП',
    'GUAM' => 'ГУАМ',
    'GUATEMALA' => 'ГВАТЕМАЛ',
    'GUINEA' => 'ГВИНЕЯ',
    'GUYANA' => 'ГАЙАНА',
    'HAITI' => 'ГАЙТИ',
    'HONDURAS' => 'ГОНДУРАС',
    'HONG KONG' => 'ХОНКОНГ',
    'HUNGARY' => 'УНГАР',
    'ICELAND' => 'ИСЛАНД',
    'IFNI' => 'ИФНИ',
    'INDIA' => 'ЭНЭТХЭГ',
    'INDONESIA' => 'ИНДОНЕЗ',
    'IRAN' => 'ИРАН',
    'IRAQ' => 'ИРАК',
    'IRELAND' => 'ИРЛАНД',
    'ISRAEL' => 'ИЗРАИЛЬ',
    'ITALY' => 'ИТАЛИ',
    'IVORY COAST' => 'ЗААНЫ ЯСАН ЭРЭГ',
    'JAMAICA' => 'ЯМАЙКА',
    'JAPAN' => 'ЯПОН',
    'JORDAN' => 'ИОРДАН',
    'KAZAKHSTAN' => 'КАЗАХСТАН',
    'KENYA' => 'КЕНИ',
    'KOREA' => 'СОЛОНГОС ХОЙД',
    'KOREA, SOUTH' => 'СОЛОНГОС ӨМНӨД',
    'KUWAIT' => 'КУВЕЙТ',
    'KYRGYZSTAN' => 'КИРГИЗ',
    'LAOS' => 'ЛАОС',
    'LATVIA' => 'ЛАТВИ',
    'LEBANON' => 'ЛЕВАН',
    'LEEWARD ISLANDS' => 'LEEWARD ISLANDS',
    'LESOTHO' => 'ЛЕСОТО',
    'LIBYA' => 'ЛИВИ',
    'LIECHTENSTEIN' => 'ЛИХТЕНШТЕЙН',
    'LITHUANIA' => 'ЛИТВ',
    'LUXEMBOURG' => 'ЛЮКСЕМБУРГ',
    'MACAO' => 'МАКАО',
    'MACEDONIA' => 'МАКЕДОНИ',
    'MADAGASCAR' => 'МАДАГАСКАР',
    'MALAWI' => 'МАЛАВИ',
    'MALAYSIA' => 'МАЛАЙЗ',
    'MALDIVES' => 'МАЛЬДИВ',
    'MALI' => 'МАЛИ',
    'MALTA' => 'МАЛЬТА',
    'MARTINIQUE' => 'МАРТИНИКА',
    'MAURITANIA' => 'МАВРИТАНИ',
    'MAURITIUS' => 'МАВРИКИЙ',
    'MELANESIA' => 'МЕЛАНЕЗИ',
    'MEXICO' => 'МЕКСИК',
    'MOLDOVIA' => 'МОЛДАВ',
    'MONACO' => 'МОНАКО',
    'MONGOLIA' => 'МОНГОЛ',
    'MOROCCO' => 'МАРОККО',
    'MOZAMBIQUE' => 'МОЗАМБИК',
    'MYANAMAR' => 'МЯНМАР',
    'NAMIBIA' => 'НАМИБИА',
    'NEPAL' => 'НЕПАЛ',
    'NETHERLANDS' => 'НИДЕРЛАНД',
    'NETHERLANDS ANTILLES' => 'НИДЕРЛАНД АНТИЛЛЕС',
    'NETHERLANDS ANTILLES NEUTRAL ZONE' => 'NETHERLANDS ANTILLES NEUTRAL ZONE',
    'NEW CALADONIA' => 'ШИНЭ КАЛЕДОНИА',
    'NEW HEBRIDES' => 'ШИНЭ ГЕБРИД',
    'NEW ZEALAND' => 'ШИНЭ ЗЕЛАНД',
    'NICARAGUA' => 'НИКАРАГУА',
    'NIGER' => 'НИГЕР',
    'NIGERIA' => 'НИГЕРИ',
    'NORFOLK ISLAND' => 'НОРФОЛКИЙН АРЛУУД',
    'NORWAY' => 'НОРВЕГИ',
    'OMAN' => 'ОМАН',
    'OTHER' => 'БУСАД',
    'PACIFIC ISLAND' => 'НОМХОН ДАЛАЙН АРАЛ',
    'PAKISTAN' => 'ПАКИСТАН',
    'PANAMA' => 'ПАНАМА',
    'PAPUA NEW GUINEA' => 'ПАПУА-ШИНЭ ГВИНЕЙ',
    'PARAGUAY' => 'ПАРАГВАЙ',
    'PERU' => 'ПЕРУ',
    'PHILIPPINES' => 'ФИЛИПИН',
    'POLAND' => 'ПОЛЬШ',
    'PORTUGAL' => 'ПОРТУГАЛ',
    'PORTUGUESE TIMOR' => 'ЗҮҮН ТИМОР',
    'PUERTO RICO' => 'ПОРТЕ РИКО',
    'QATAR' => 'КАТАР',
    'REPUBLIC OF BELARUS' => 'БЕЛАРУС',
    'REPUBLIC OF SOUTH AFRICA' => 'ӨМНӨД АФРИКИЙН БНУ',
    'REUNION' => 'РЕЮНИОН',
    'ROMANIA' => 'РУМЫН',
    'RUSSIA' => 'ОРОС',
    'RWANDA' => 'РВАНДА',
    'RYUKYU ISLANDS' => 'РЮКЮ АРЛУУД',
    'SABAH' => 'САБАХ МАЛАЙЗ',
    'SAN MARINO' => 'САН-МАРИНО',
    'SAUDI ARABIA' => 'САУДЫН АРАБ',
    'SENEGAL' => 'СЕНЕГАЛ',
    'SERBIA' => 'СЕРБ',
    'SEYCHELLES' => 'СЕЙШЕЛИЙН АРЛУУД',
    'SIERRA LEONE' => 'СЬЕРРА-ЛЕОНЕ ',
    'SINGAPORE' => 'СИНГАПУР',
    'SLOVAKIA' => 'СЛОВАК',
    'SLOVENIA' => 'СЛОВЕН',
    'SOMALILIAND' => 'СОМАЛИ',
    'SOUTH AFRICA' => 'ӨМНӨД АФРИК',
    'SOUTH YEMEN' => 'ӨМНӨД ЙЕМЕН',
    'SPAIN' => 'ИСПАНИ',
    'SPANISH SAHARA' => 'БАРУУН САХАР',
    'SRI LANKA' => 'ШРИ ЛАНКА',
    'ST. KITTS AND NEVIS' => 'СЕНТ-КИТС БОЛОН НЕВИС',
    'ST. LUCIA' => 'СЕНТ-ЛЮСИА',
    'SUDAN' => 'СУДАН',
    'SURINAM' => 'СУРИНАМ',
    'SW AFRICA' => 'НАМИБИЯ',
    'SWAZILAND' => 'СВАЗИЛАНД',
    'SWEDEN' => 'ШВЕД',
    'SWITZERLAND' => 'ШВЕЙЦАРИ',
    'SYRIA' => 'СИРИ',
    'TAIWAN' => 'ТАЙВАН',
    'TAJIKISTAN' => 'ТАДЖИКИСТАН',
    'TANZANIA' => 'ТАНЗАНИ',
    'THAILAND' => 'ТАЙЛАНД',
    'TONGA' => 'ТОНГА',
    'TRINIDAD' => 'ТРИНИДАД',
    'TUNISIA' => 'ТУНИС',
    'TURKEY' => 'ТУРК',
    'UGANDA' => 'УГАНДА',
    'UKRAINE' => 'УКРАЙН',
    'UNITED ARAB EMIRATES' => 'АРАБЫН НЭГДСЭН ЭМИРАТ',
    'UNITED KINGDOM' => 'АНГЛИ',
    'URUGUAY' => 'УРУГВАЙ',
    'US PACIFIC ISLAND' => 'US PACIFIC ISLAND',
    'US VIRGIN ISLANDS' => 'US VIRGIN ISLANDS',
    'USA' => 'АНУ',
    'UZBEKISTAN' => 'УЗБЕКИСТАН',
    'VANUATU' => 'ВАНУАТУ',
    'VATICAN CITY' => 'ВАТИКАН',
    'VENEZUELA' => 'ВЕНЕСУЭЛ',
    'VIETNAM' => 'ВЬЕТНАМ',
    'WAKE ISLAND' => 'WAKE ISLAND',
    'WEST INDIES' => 'WEST INDIES',
    'WESTERN SAHARA' => 'БАРУУН САХАР',
    'YEMEN' => 'ЙЕМЕН',
    'ZAIRE' => 'ЗАЙР',
    'ZAMBIA' => 'ЗАМБИ',
    'ZIMBABWE' => 'ZIMBABWE /бмр орчуулав/',
);

$app_list_strings['charset_dom'] = array(
    'BIG-5' => 'BIG-5 (Taiwan and Hong Kong)',
    /*'CP866'     => 'CP866', // ms-dos Cyrillic */
    /*'CP949'     => 'CP949 (Microsoft Korean)', */
    'CP1251' => 'CP1251 (MS Cyrillic)',
    'CP1252' => 'CP1252 (MS Western European & US)',
    'EUC-CN' => 'EUC-CN (Simplified Chinese GB2312)',
    'EUC-JP' => 'EUC-JP (Unix Japanese)',
    'EUC-KR' => 'EUC-KR (Korean)',
    'EUC-TW' => 'EUC-TW (Taiwanese)',
    'ISO-2022-JP' => 'ISO-2022-JP (Japanese)',
    'ISO-2022-KR' => 'ISO-2022-KR (Korean)',
    'ISO-8859-1' => 'ISO-8859-1 (Western European and US)',
    'ISO-8859-2' => 'ISO-8859-2 (Central and Eastern European)',
    'ISO-8859-3' => 'ISO-8859-3 (Latin 3)',
    'ISO-8859-4' => 'ISO-8859-4 (Latin 4)',
    'ISO-8859-5' => 'ISO-8859-5 (Cyrillic)',
    'ISO-8859-6' => 'ISO-8859-6 (Arabic)',
    'ISO-8859-7' => 'ISO-8859-7 (Greek)',
    'ISO-8859-8' => 'ISO-8859-8 (Hebrew)',
    'ISO-8859-9' => 'ISO-8859-9 (Latin 5)',
    'ISO-8859-10' => 'ISO-8859-10 (Latin 6)',
    'ISO-8859-13' => 'ISO-8859-13 (Latin 7)',
    'ISO-8859-14' => 'ISO-8859-14 (Latin 8)',
    'ISO-8859-15' => 'ISO-8859-15 (Latin 9)',
    'KOI8-R' => 'KOI8-R (Cyrillic Russian)',
    'KOI8-U' => 'KOI8-U (Cyrillic Ukranian)',
    'SJIS' => 'SJIS (MS Japanese)',
    'UTF-8' => 'UTF-8',
);

$app_list_strings['timezone_dom'] = array(

    'Africa/Algiers' => 'Africa/Algiers',
    'Africa/Luanda' => 'Africa/Luanda',
    'Africa/Porto-Novo' => 'Africa/Porto-Novo',
    'Africa/Gaborone' => 'Africa/Gaborone',
    'Africa/Ouagadougou' => 'Africa/Ouagadougou',
    'Africa/Bujumbura' => 'Africa/Bujumbura',
    'Africa/Douala' => 'Africa/Douala',
    'Atlantic/Cape_Verde' => 'Atlantic/Cape Verde',
    'Africa/Bangui' => 'Africa/Bangui',
    'Africa/Ndjamena' => 'Africa/Ndjamena',
    'Indian/Comoro' => 'Indian/Comoro',
    'Africa/Kinshasa' => 'Africa/Kinshasa',
    'Africa/Lubumbashi' => 'Africa/Lubumbashi',
    'Africa/Brazzaville' => 'Africa/Brazzaville',
    'Africa/Abidjan' => 'Africa/Abidjan',
    'Africa/Djibouti' => 'Africa/Djibouti',
    'Africa/Cairo' => 'Africa/Cairo',
    'Africa/Malabo' => 'Africa/Malabo',
    'Africa/Asmera' => 'Africa/Asmera',
    'Africa/Addis_Ababa' => 'Africa/Addis Ababa',
    'Africa/Libreville' => 'Africa/Libreville',
    'Africa/Banjul' => 'Africa/Banjul',
    'Africa/Accra' => 'Africa/Accra',
    'Africa/Conakry' => 'Africa/Conakry',
    'Africa/Bissau' => 'Africa/Bissau',
    'Africa/Nairobi' => 'Africa/Nairobi',
    'Africa/Maseru' => 'Africa/Maseru',
    'Africa/Monrovia' => 'Africa/Monrovia',
    'Africa/Tripoli' => 'Africa/Tripoli',
    'Indian/Antananarivo' => 'Indian/Antananarivo',
    'Africa/Blantyre' => 'Africa/Blantyre',
    'Africa/Bamako' => 'Africa/Bamako',
    'Africa/Nouakchott' => 'Africa/Nouakchott',
    'Indian/Mauritius' => 'Indian/Mauritius',
    'Indian/Mayotte' => 'Indian/Mayotte',
    'Africa/Casablanca' => 'Africa/Casablanca',
    'Africa/El_Aaiun' => 'Africa/El Aaiun',
    'Africa/Maputo' => 'Africa/Maputo',
    'Africa/Windhoek' => 'Africa/Windhoek',
    'Africa/Niamey' => 'Africa/Niamey',
    'Africa/Lagos' => 'Africa/Lagos',
    'Indian/Reunion' => 'Indian/Reunion',
    'Africa/Kigali' => 'Africa/Kigali',
    'Atlantic/St_Helena' => 'Atlantic/St. Helena',
    'Africa/Sao_Tome' => 'Africa/Sao Tome',
    'Africa/Dakar' => 'Africa/Dakar',
    'Indian/Mahe' => 'Энэтхэг/Махе',
    'Africa/Freetown' => 'Африк/Фритаун',
    'Africa/Mogadishu' => 'Африк/Могадиш',
    'Africa/Johannesburg' => 'Африк/Йоханнесбург',
    'Africa/Khartoum' => 'Africa/Khartoum',
    'Africa/Mbabane' => 'Africa/Mbabane',
    'Africa/Dar_es_Salaam' => 'Africa/Dar es Salaam',
    'Africa/Lome' => 'Africa/Lome',
    'Africa/Tunis' => 'Africa/Tunis',
    'Africa/Kampala' => 'Africa/Kampala',
    'Africa/Lusaka' => 'Africa/Lusaka',
    'Africa/Harare' => 'Africa/Harare',
    'Antarctica/Casey' => 'Antarctica/Casey',
    'Antarctica/Davis' => 'Antarctica/Davis',
    'Antarctica/Mawson' => 'Antarctica/Mawson',
    'Indian/Kerguelen' => 'Indian/Kerguelen',
    'Antarctica/DumontDUrville' => 'Antarctica/DumontDUrville',
    'Antarctica/Syowa' => 'Antarctica/Syowa',
    'Antarctica/Vostok' => 'Antarctica/Vostok',
    'Antarctica/Rothera' => 'Antarctica/Rothera',
    'Antarctica/Palmer' => 'Antarctica/Palmer',
    'Antarctica/McMurdo' => 'Antarctica/McMurdo',
    'Asia/Kabul' => 'Ази/Кабул',
    'Asia/Yerevan' => 'Ази/Ереван',
    'Asia/Baku' => 'Ази/Баку',
    'Asia/Bahrain' => 'Asia/Bahrain',
    'Asia/Dhaka' => 'Asia/Dhaka',
    'Asia/Thimphu' => 'Asia/Thimphu',
    'Indian/Chagos' => 'Indian/Chagos',
    'Asia/Brunei' => 'Asia/Brunei',
    'Asia/Rangoon' => 'Asia/Rangoon',
    'Asia/Phnom_Penh' => 'Asia/Phnom Penh',
    'Asia/Beijing' => 'Ази/Бээжин',
    'Asia/Harbin' => 'Ази/Харбин',
    'Asia/Shanghai' => 'Ази/Шанхай',
    'Asia/Chongqing' => 'Ази/Чонгчинг',
    'Asia/Urumqi' => 'Азия/Өрөмч',
    'Asia/Kashgar' => 'Ази/Кашгар',
    'Asia/Hong_Kong' => 'Ази/Хонконг',
    'Asia/Taipei' => 'Ази/Тайпэй',
    'Asia/Macau' => 'Ази/Макау',
    'Asia/Nicosia' => 'Asia/Nicosia',
    'Asia/Tbilisi' => 'Asia/Tbilisi',
    'Asia/Dili' => 'Asia/Dili',
    'Asia/Calcutta' => 'Asia/Calcutta',
    'Asia/Jakarta' => 'Asia/Jakarta',
    'Asia/Pontianak' => 'Asia/Pontianak',
    'Asia/Makassar' => 'Asia/Makassar',
    'Asia/Jayapura' => 'Asia/Jayapura',
    'Asia/Tehran' => 'Ази/Тегеран',
    'Asia/Baghdad' => 'Asia/Baghdad',
    'Asia/Jerusalem' => 'Asia/Jerusalem',
    'Asia/Tokyo' => 'Ази/Токио',
    'Asia/Amman' => 'Ази/Амман',
    'Asia/Almaty' => 'Ази/Алмата',
    'Asia/Qyzylorda' => 'Asia/Qyzylorda',
    'Asia/Aqtobe' => 'Ази/Aqtobe (Актобе)',
    'Asia/Aqtau' => 'Ази/Aqtau (Актау)',
    'Asia/Oral' => 'Ази/Oral (Орал)',
    'Asia/Bishkek' => 'Ази/Бишкек',
    'Asia/Seoul' => 'Ази/Сөүл',
    'Asia/Pyongyang' => 'Ази/Пхеняан',
    'Asia/Kuwait' => 'Ази/Кувейт',
    'Asia/Vientiane' => 'Ази/Вьентьян',
    'Asia/Beirut' => 'Ази/Бейрут',
    'Asia/Kuala_Lumpur' => 'Ази/Куала-Лумпур',
    'Asia/Kuching' => 'Ази/Кучинг',
    'Indian/Maldives' => 'Indian/Maldives',
    'Asia/Hovd' => 'Ази/Ховд',
    'Asia/Ulaanbaatar' => 'Ази/Улаанбатаар',
    'Asia/Choibalsan' => 'Ази/Чойбалсан',
    'Asia/Katmandu' => 'Ази/Катманду',
    'Asia/Muscat' => 'Ази/Маскат',
    'Asia/Karachi' => 'Ази/Карачи',
    'Asia/Gaza' => 'Ази/Газа',
    'Asia/Manila' => 'Ази/Манила',
    'Asia/Qatar' => 'Ази/Катар',
    'Asia/Riyadh' => 'Ази/Эр-Рияд',
    'Asia/Singapore' => 'Ази/Сингапур',
    'Asia/Colombo' => 'Ази/Коломбо',
    'Asia/Damascus' => 'Ази/Дамаск',
    'Asia/Dushanbe' => 'Ази/Душанбе',
    'Asia/Bangkok' => 'Ази/Бангкок',
    'Asia/Ashgabat' => 'Ази/Ашгабат',
    'Asia/Dubai' => 'Ази/Дубаи',
    'Asia/Samarkand' => 'Ази/Самарканд',
    'Asia/Tashkent' => 'Ази/Ташкент',
    'Asia/Saigon' => 'Ази/Сайгон',
    'Asia/Aden' => 'Ази/Аден',
    'Australia/Darwin' => 'Australia/Darwin',
    'Australia/Perth' => 'Australia/Perth',
    'Australia/Brisbane' => 'Australia/Brisbane',
    'Australia/Lindeman' => 'Australia/Lindeman',
    'Australia/Adelaide' => 'Australia/Adelaide',
    'Australia/Hobart' => 'Australia/Hobart',
    'Australia/Currie' => 'Australia/Currie',
    'Australia/Melbourne' => 'Australia/Melbourne',
    'Australia/Sydney' => 'Australia/Sydney',
    'Australia/Broken_Hill' => 'Australia/Broken Hill',
    'Indian/Christmas' => 'Indian/Christmas',
    'Pacific/Rarotonga' => 'Pacific/Rarotonga',
    'Indian/Cocos' => 'Indian/Cocos',
    'Pacific/Fiji' => 'Pacific/Fiji',
    'Pacific/Gambier' => 'Pacific/Gambier',
    'Pacific/Marquesas' => 'Pacific/Marquesas',
    'Pacific/Tahiti' => 'Pacific/Tahiti',
    'Pacific/Guam' => 'Pacific/Guam',
    'Pacific/Tarawa' => 'Pacific/Tarawa',
    'Pacific/Enderbury' => 'Pacific/Enderbury',
    'Pacific/Kiritimati' => 'Pacific/Kiritimati',
    'Pacific/Saipan' => 'Pacific/Saipan',
    'Pacific/Majuro' => 'Pacific/Majuro',
    'Pacific/Kwajalein' => 'Pacific/Kwajalein',
    'Pacific/Truk' => 'Pacific/Truk',
    'Pacific/Pohnpei' => 'Pacific/Pohnpei',
    'Pacific/Kosrae' => 'Pacific/Kosrae',
    'Pacific/Nauru' => 'Pacific/Nauru',
    'Pacific/Noumea' => 'Pacific/Noumea',
    'Pacific/Auckland' => 'Pacific/Auckland',
    'Pacific/Chatham' => 'Pacific/Chatham',
    'Pacific/Niue' => 'Pacific/Niue',
    'Pacific/Norfolk' => 'Pacific/Norfolk',
    'Pacific/Palau' => 'Pacific/Palau',
    'Pacific/Port_Moresby' => 'Pacific/Port Moresby',
    'Pacific/Pitcairn' => 'Pacific/Pitcairn',
    'Pacific/Pago_Pago' => 'Pacific/Pago Pago',
    'Pacific/Apia' => 'Pacific/Apia',
    'Pacific/Guadalcanal' => 'Pacific/Guadalcanal',
    'Pacific/Fakaofo' => 'Pacific/Fakaofo',
    'Pacific/Tongatapu' => 'Pacific/Tongatapu',
    'Pacific/Funafuti' => 'Pacific/Funafuti',
    'Pacific/Johnston' => 'Pacific/Johnston',
    'Pacific/Midway' => 'Pacific/Midway',
    'Pacific/Wake' => 'Pacific/Wake',
    'Pacific/Efate' => 'Pacific/Efate',
    'Pacific/Wallis' => 'Pacific/Wallis',
    'Europe/London' => 'Европ/Лондон',
    'Europe/Dublin' => 'Европ/Дублин',
    'WET' => 'Баруун Европ',
    'CET' => 'Төв Европ',
    'MET' => 'MET',
    'EET' => 'EET',
    'Europe/Tirane' => 'Europe/Tirane',
    'Europe/Andorra' => 'Europe/Andorra',
    'Europe/Vienna' => 'Европ/Вена',
    'Europe/Minsk' => 'Европ/Минск',
    'Europe/Brussels' => 'Европ/Брюссель',
    'Europe/Sofia' => 'Европ/Софи',
    'Europe/Prague' => 'Европ/Прага',
    'Europe/Copenhagen' => 'Европ/Копенгаген',
    'Atlantic/Faeroe' => 'Atlantic/Faeroe',
    'America/Danmarkshavn' => 'America/Danmarkshavn',
    'America/Scoresbysund' => 'America/Scoresbysund',
    'America/Godthab' => 'America/Godthab',
    'America/Thule' => 'America/Thule',
    'Europe/Tallinn' => 'Европ/Таллин',
    'Europe/Helsinki' => 'Европ/Хельсинк',
    'Europe/Paris' => 'Европ/Парис',
    'Europe/Berlin' => 'Европ/Берлин',
    'Europe/Gibraltar' => 'Европ/Гибралтар',
    'Europe/Athens' => 'Европ/Афин',
    'Europe/Budapest' => 'Европ/Будапешт',
    'Atlantic/Reykjavik' => 'Atlantic/Reykjavik',
    'Europe/Rome' => 'Европ/Ром',
    'Europe/Riga' => 'Европ/Рига',
    'Europe/Vaduz' => 'Европ/Вадуз',
    'Europe/Vilnius' => 'Европ/Вильнюс',
    'Europe/Luxembourg' => 'Европ/Люксембург',
    'Europe/Malta' => 'Европ/Мальт',
    'Europe/Chisinau' => 'Европ/Кишинёв',
    'Europe/Monaco' => 'Европ/Монако',
    'Europe/Amsterdam' => 'Европ/Амстердам',
    'Europe/Oslo' => 'Europe/Oslo',
    'Europe/Warsaw' => 'Europe/Warsaw',
    'Europe/Lisbon' => 'Europe/Lisbon',
    'Atlantic/Azores' => 'Atlantic/Azores',
    'Atlantic/Madeira' => 'Atlantic/Madeira',
    'Europe/Bucharest' => 'Europe/Bucharest',
    'Europe/Kaliningrad' => 'Europe/Kaliningrad',
    'Europe/Moscow' => 'Europe/Moscow',
    'Europe/Samara' => 'Europe/Samara',
    'Asia/Yekaterinburg' => 'Ази/Екатеринбург',
    'Asia/Omsk' => 'Ази/Омск',
    'Asia/Novosibirsk' => 'Ази/Новосибирск',
    'Asia/Krasnoyarsk' => 'Ази/Красноярск',
    'Asia/Irkutsk' => 'Ази/Иркутск',
    'Asia/Yakutsk' => 'Ази/Якутск',
    'Asia/Vladivostok' => 'Ази/Владивосток',
    'Asia/Sakhalin' => 'Ази/Сахалин',
    'Asia/Magadan' => 'Ази/Магадан',
    'Asia/Kamchatka' => 'Ази/Камчатка',
    'Asia/Anadyr' => 'Ази/Анадырь',
    'Europe/Belgrade' => 'Europe/Belgrade',
    'Europe/Madrid' => 'Europe/Madrid',
    'Africa/Ceuta' => 'Africa/Ceuta',
    'Atlantic/Canary' => 'Atlantic/Canary',
    'Europe/Stockholm' => 'Europe/Stockholm',
    'Europe/Zurich' => 'Europe/Zurich',
    'Europe/Istanbul' => 'Europe/Istanbul',
    'Europe/Kiev' => 'Europe/Kiev',
    'Europe/Uzhgorod' => 'Europe/Uzhgorod',
    'Europe/Zaporozhye' => 'Europe/Zaporozhye',
    'Europe/Simferopol' => 'Europe/Simferopol',
    'America/New_York' => 'America/New York',
    'America/Chicago' => 'America/Chicago',
    'America/North_Dakota/Center' => 'America/North Dakota/Center',
    'America/Denver' => 'America/Denver',
    'America/Los_Angeles' => 'America/Los Angeles',
    'America/Juneau' => 'America/Juneau',
    'America/Yakutat' => 'America/Yakutat',
    'America/Anchorage' => 'America/Anchorage',
    'America/Nome' => 'America/Nome',
    'America/Adak' => 'America/Adak',
    'Pacific/Honolulu' => 'Pacific/Honolulu',
    'America/Phoenix' => 'America/Phoenix',
    'America/Boise' => 'America/Boise',
    'America/Indiana/Indianapolis' => 'America/Indiana/Indianapolis',
    'America/Indiana/Marengo' => 'America/Indiana/Marengo',
    'America/Indiana/Knox' => 'America/Indiana/Knox',
    'America/Indiana/Vevay' => 'America/Indiana/Vevay',
    'America/Kentucky/Louisville' => 'America/Kentucky/Louisville',
    'America/Kentucky/Monticello' => 'America/Kentucky/Monticello',
    'America/Detroit' => 'Америк/Детройт',
    'America/Menominee' => 'Америк/Меноминээ',
    'America/St_Johns' => 'America/St. Johns',
    'America/Goose_Bay' => 'America/Goose_Bay',
    'America/Halifax' => 'America/Halifax',
    'America/Glace_Bay' => 'America/Glace Bay',
    'America/Montreal' => 'America/Montreal',
    'America/Toronto' => 'America/Toronto',
    'America/Thunder_Bay' => 'America/Thunder Bay',
    'America/Nipigon' => 'America/Nipigon',
    'America/Rainy_River' => 'America/Rainy River',
    'America/Winnipeg' => 'America/Winnipeg',
    'America/Regina' => 'America/Regina',
    'America/Swift_Current' => 'America/Swift Current',
    'America/Edmonton' => 'America/Edmonton',
    'America/Vancouver' => 'America/Vancouver',
    'America/Dawson_Creek' => 'America/Dawson Creek',
    'America/Pangnirtung' => 'America/Pangnirtung',
    'America/Iqaluit' => 'America/Iqaluit',
    'America/Coral_Harbour' => 'America/Coral Harbour',
    'America/Rankin_Inlet' => 'America/Rankin Inlet',
    'America/Cambridge_Bay' => 'America/Cambridge Bay',
    'America/Yellowknife' => 'America/Yellowknife',
    'America/Inuvik' => 'America/Inuvik',
    'America/Whitehorse' => 'America/Whitehorse',
    'America/Dawson' => 'America/Dawson',
    'America/Cancun' => 'America/Cancun',
    'America/Merida' => 'America/Merida',
    'America/Monterrey' => 'America/Monterrey',
    'America/Mexico_City' => 'America/Mexico City',
    'America/Chihuahua' => 'America/Chihuahua',
    'America/Hermosillo' => 'America/Hermosillo',
    'America/Mazatlan' => 'America/Mazatlan',
    'America/Tijuana' => 'America/Tijuana',
    'America/Anguilla' => 'America/Anguilla',
    'America/Antigua' => 'America/Antigua',
    'America/Nassau' => 'America/Nassau',
    'America/Barbados' => 'America/Barbados',
    'America/Belize' => 'America/Belize',
    'Atlantic/Bermuda' => 'Atlantic/Bermuda',
    'America/Cayman' => 'America/Cayman',
    'America/Costa_Rica' => 'America/Costa Rica',
    'America/Havana' => 'America/Havana',
    'America/Dominica' => 'America/Dominica',
    'America/Santo_Domingo' => 'America/Santo Domingo',
    'America/El_Salvador' => 'America/El Salvador',
    'America/Grenada' => 'America/Grenada',
    'America/Guadeloupe' => 'America/Guadeloupe',
    'America/Guatemala' => 'America/Guatemala',
    'America/Port-au-Prince' => 'America/Port-au-Prince',
    'America/Tegucigalpa' => 'America/Tegucigalpa',
    'America/Jamaica' => 'America/Jamaica',
    'America/Martinique' => 'America/Martinique',
    'America/Montserrat' => 'America/Montserrat',
    'America/Managua' => 'America/Managua',
    'America/Panama' => 'America/Panama',
    'America/Puerto_Rico' => 'America/Puerto_Rico',
    'America/St_Kitts' => 'America/St_Kitts',
    'America/St_Lucia' => 'America/St_Lucia',
    'America/Miquelon' => 'America/Miquelon',
    'America/St_Vincent' => 'America/St. Vincent',
    'America/Grand_Turk' => 'America/Grand Turk',
    'America/Tortola' => 'America/Tortola',
    'America/St_Thomas' => 'America/St. Thomas',
    'America/Argentina/Buenos_Aires' => 'America/Argentina/Buenos Aires',
    'America/Argentina/Cordoba' => 'America/Argentina/Cordoba',
    'America/Argentina/Tucuman' => 'America/Argentina/Tucuman',
    'America/Argentina/La_Rioja' => 'America/Argentina/La_Rioja',
    'America/Argentina/San_Juan' => 'America/Argentina/San_Juan',
    'America/Argentina/Jujuy' => 'America/Argentina/Jujuy',
    'America/Argentina/Catamarca' => 'America/Argentina/Catamarca',
    'America/Argentina/Mendoza' => 'America/Argentina/Mendoza',
    'America/Argentina/Rio_Gallegos' => 'America/Argentina/Rio Gallegos',
    'America/Argentina/Ushuaia' => 'America/Argentina/Ushuaia',
    'America/Aruba' => 'America/Aruba',
    'America/La_Paz' => 'America/La Paz',
    'America/Noronha' => 'America/Noronha',
    'America/Belem' => 'America/Belem',
    'America/Fortaleza' => 'America/Fortaleza',
    'America/Recife' => 'America/Recife',
    'America/Araguaina' => 'America/Araguaina',
    'America/Maceio' => 'America/Maceio',
    'America/Bahia' => 'America/Bahia',
    'America/Sao_Paulo' => 'America/Sao Paulo',
    'America/Campo_Grande' => 'America/Campo Grande',
    'America/Cuiaba' => 'America/Cuiaba',
    'America/Porto_Velho' => 'America/Porto_Velho',
    'America/Boa_Vista' => 'America/Boa Vista',
    'America/Manaus' => 'America/Manaus',
    'America/Eirunepe' => 'America/Eirunepe',
    'America/Rio_Branco' => 'America/Rio Branco',
    'America/Santiago' => 'America/Santiago',
    'Pacific/Easter' => 'Pacific/Easter',
    'America/Bogota' => 'America/Bogota',
    'America/Curacao' => 'America/Curacao',
    'America/Guayaquil' => 'America/Guayaquil',
    'Pacific/Galapagos' => 'Pacific/Galapagos',
    'Atlantic/Stanley' => 'Atlantic/Stanley',
    'America/Cayenne' => 'America/Cayenne',
    'America/Guyana' => 'America/Guyana',
    'America/Asuncion' => 'America/Asuncion',
    'America/Lima' => 'America/Lima',
    'Atlantic/South_Georgia' => 'Atlantic/South Georgia',
    'America/Paramaribo' => 'America/Paramaribo',
    'America/Port_of_Spain' => 'America/Port-of-Spain',
    'America/Montevideo' => 'America/Montevideo',
    'America/Caracas' => 'America/Caracas',
);

$app_list_strings['eapm_list'] = array(
    'Sugar' => 'SuiteCRM',
    'WebEx' => 'WebEx',
    'GoToMeeting' => 'GoToMeeting',
    'IBMSmartCloud' => 'IBM SmartCloud',
    'Google' => 'Google',
    'Box' => 'Box.net',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
);
$app_list_strings['eapm_list_import'] = array(
    'Google' => 'Google Contacts',
);
$app_list_strings['eapm_list_documents'] = array(
    'Google' => 'Google Drive',
);
$app_list_strings['token_status'] = array(
    1 => 'Хүсэлт',
    2 => 'Хандалт',
    3 => 'Хүчингүй',
);

$app_list_strings ['emailTemplates_type_list'] = array(
    '' => '',
    'campaign' => 'Компанит ажил',
    'email' => 'Е-мэйл',
    'event' => 'Үйл явдал',
);

$app_list_strings ['emailTemplates_type_list_campaigns'] = array(
    '' => '',
    'campaign' => 'Компанит ажил',
);

$app_list_strings ['emailTemplates_type_list_no_workflow'] = array(
    '' => '',
    'campaign' => 'Компанит ажил',
    'email' => 'Е-мэйл',
    'event' => 'Үйл явдал',
    'system' => 'Систем',
);

// knowledge base
$app_list_strings['moduleList']['AOK_KnowledgeBase'] = 'Мэдлэгийн Сан (МС)';
$app_list_strings['moduleList']['AOK_Knowledge_Base_Categories'] = 'МС - Категори';
$app_list_strings['aok_status_list']['Draft'] = 'Ноорог';
$app_list_strings['aok_status_list']['Expired'] = 'Хугацаа дууссан';
$app_list_strings['aok_status_list']['In_Review'] = 'Хяналт хийгдэж байна';
//$app_list_strings['aok_status_list']['Published'] = 'Published';
$app_list_strings['aok_status_list']['published_private'] = 'Хувийн (нийтлээгүй)';
$app_list_strings['aok_status_list']['published_public'] = 'Нийтэд нийтэлсэн';

$app_list_strings['moduleList']['FP_events'] = 'Үйл явдлууд';
$app_list_strings['moduleList']['FP_Event_Locations'] = 'Байршил';

//events
$app_list_strings['fp_event_invite_status_dom']['Invited'] = 'Урьсан';
$app_list_strings['fp_event_invite_status_dom']['Not Invited'] = 'Уриагүй';
$app_list_strings['fp_event_invite_status_dom']['Attended'] = 'Оролцсон';
$app_list_strings['fp_event_invite_status_dom']['Not Attended'] = 'Оролцоогүй';
$app_list_strings['fp_event_status_dom']['Accepted'] = 'Зөвшөөрсөн';
$app_list_strings['fp_event_status_dom']['Declined'] = 'Татгалзсан';
$app_list_strings['fp_event_status_dom']['No Response'] = 'Хариу өгөөгүй';

$app_strings['LBL_STATUS_EVENT'] = 'Урьсан төлөв';
$app_strings['LBL_ACCEPT_STATUS'] = 'Урилга зөвшөөрсөн төлөв';
$app_strings['LBL_LISTVIEW_OPTION_CURRENT'] = 'Энэ хуудсыг сонгох';
$app_strings['LBL_LISTVIEW_OPTION_ENTIRE'] = 'Бүгдийг Сонго';
$app_strings['LBL_LISTVIEW_NONE'] = 'Сонголтыг цуцлах';

$app_list_strings['moduleList']['AOP_Case_Events'] = 'Case Events';
$app_list_strings['moduleList']['AOP_Case_Updates'] = 'Кейс шинэчлэх';
$app_strings['LBL_AOP_EMAIL_REPLY_DELIMITER'] = '========== Хариугаа энэ шугамнаас дээш бичнэ үү ==========';

//aop
$app_list_strings['case_state_default_key'] = 'Нээлттэй';
$app_list_strings['case_state_dom'] =
    array(
        'Open' => 'Нээлттэй',
        'Closed' => 'Хаагдсан',
    );
$app_list_strings['case_status_default_key'] = 'Open_New';
$app_list_strings['case_status_dom'] =
    array(
        'Open_New' => 'Шинэ',
        'Open_Assigned' => 'Хуваарилсан',
        'Closed_Closed' => 'Хаагдсан',
        'Open_Pending Input' => 'Шийдвэр хүлээж байна',
        'Closed_Rejected' => 'Татгалзсан',
        'Closed_Duplicate' => 'Давхардсан',
    );
$app_list_strings['contact_portal_user_type_dom'] =
    array(
        'Single' => 'Нэг хэрэглэгч',
        'Account' => 'Компаний хэрэглэгч',
    );
$app_list_strings['dom_email_distribution_for_auto_create'] = array(
    'AOPDefault' => 'System Default',
    'singleUser' => 'Нэг хэрэглэгч',
    'roundRobin' => 'Циклээр давтах',
    'leastBusy' => 'Арай завтайд',
    'random' => 'Санамсаргүй',
);

//aor
$app_list_strings['moduleList']['AOR_Reports'] = 'Тайлангууд';
$app_list_strings['moduleList']['AOR_Conditions'] = 'Тайлангийн нөхцөлүүд';
$app_list_strings['moduleList']['AOR_Charts'] = 'Тайлангийн графикууд';
$app_list_strings['moduleList']['AOR_Fields'] = 'Тайлангийн талбарууд';
$app_list_strings['moduleList']['AOR_Scheduled_Reports'] = 'Хугацаат тайлангууд';
$app_list_strings['aor_operator_list']['Equal_To'] = 'Тэнцүү';
$app_list_strings['aor_operator_list']['Not_Equal_To'] = 'Тэнцүү биш';
$app_list_strings['aor_operator_list']['Greater_Than'] = 'Их';
$app_list_strings['aor_operator_list']['Less_Than'] = 'Бага';
$app_list_strings['aor_operator_list']['Greater_Than_or_Equal_To'] = 'Илүү буюу тэнцүү';
$app_list_strings['aor_operator_list']['Less_Than_or_Equal_To'] = 'Бага буюу тэнцүү';
$app_list_strings['aor_operator_list']['Contains'] = 'Агуулсан';
$app_list_strings['aor_operator_list']['Starts_With'] = 'Эхлэл';
$app_list_strings['aor_operator_list']['Ends_With'] = 'Үүгээр төгссөн';
$app_list_strings['aor_format_options'][''] = '';
$app_list_strings['aor_format_options']['Y-m-d'] = 'О-с-ө';
$app_list_strings['aor_format_options']['m-d-Y'] = 'сар-өдөр-он';
$app_list_strings['aor_format_options']['d-m-Y'] = 'өдөр-сар-он';
$app_list_strings['aor_format_options']['Y/m/d'] = 'Он/сар/өдөр';
$app_list_strings['aor_format_options']['m/d/Y'] = 'сар/өдөр/он';
$app_list_strings['aor_format_options']['d/m/Y'] = 'өдөр/сар/он';
$app_list_strings['aor_format_options']['Y.m.d'] = 'он.сар.өдөр';
$app_list_strings['aor_format_options']['m.d.Y'] = 'сар.өдөр.он';
$app_list_strings['aor_format_options']['d.m.Y'] = 'өдөр.сар.он';
$app_list_strings['aor_format_options']['Ymd'] = 'Осө';
$app_list_strings['aor_format_options']['Y-m'] = 'Он-сар';
$app_list_strings['aor_format_options']['Y'] = 'Он';
$app_list_strings['aor_condition_operator_list']['And'] = 'Бас';
$app_list_strings['aor_condition_operator_list']['OR'] = 'ЭСВЭЛ';
$app_list_strings['aor_condition_type_list']['Value'] = 'Утга';
$app_list_strings['aor_condition_type_list']['Field'] = 'Талбар';
$app_list_strings['aor_condition_type_list']['Date'] = 'Огноо';
$app_list_strings['aor_condition_type_list']['Multi'] = 'Нэг нь';
$app_list_strings['aor_condition_type_list']['Period'] = 'Үе';
$app_list_strings['aor_condition_type_list']['CurrentUserID'] = 'Одоогийн Хэрэглэгч';
$app_list_strings['aor_date_type_list'][''] = '';
$app_list_strings['aor_date_type_list']['minute'] = 'Минут';
$app_list_strings['aor_date_type_list']['hour'] = 'Цаг';
$app_list_strings['aor_date_type_list']['day'] = 'Өдөр';
$app_list_strings['aor_date_type_list']['week'] = '7 хоног';
$app_list_strings['aor_date_type_list']['month'] = 'Сар';
$app_list_strings['aor_date_type_list']['business_hours'] = 'Ажлын цаг';
$app_list_strings['aor_date_options']['now'] = 'Одоо';
$app_list_strings['aor_date_options']['field'] = 'Энэ талбар';
$app_list_strings['aor_date_operator']['now'] = '';
$app_list_strings['aor_date_operator']['plus'] = '+';
$app_list_strings['aor_date_operator']['minus'] = '-';
$app_list_strings['aor_sort_operator'][''] = '';
$app_list_strings['aor_sort_operator']['ASC'] = 'Өсөх';
$app_list_strings['aor_sort_operator']['DESC'] = 'Буурах';
$app_list_strings['aor_function_list'][''] = '';
$app_list_strings['aor_function_list']['COUNT'] = 'Тоо';
$app_list_strings['aor_function_list']['MIN'] = 'Хамгийн бага';
$app_list_strings['aor_function_list']['MAX'] = 'Хамгийн их';
$app_list_strings['aor_function_list']['SUM'] = 'Нийлбэр';
$app_list_strings['aor_function_list']['AVG'] = 'Дундаж';
$app_list_strings['aor_total_options'][''] = '';
$app_list_strings['aor_total_options']['COUNT'] = 'Тоо';
$app_list_strings['aor_total_options']['SUM'] = 'Нийлбэр';
$app_list_strings['aor_total_options']['AVG'] = 'Дундаж';
$app_list_strings['aor_chart_types']['bar'] = 'Баганат диаграм';
$app_list_strings['aor_chart_types']['line'] = 'Шугаман диаграм';
$app_list_strings['aor_chart_types']['pie'] = 'Дугуй диаграм';
$app_list_strings['aor_chart_types']['radar'] = 'Радар диаграм';
$app_list_strings['aor_chart_types']['stacked_bar'] = 'Давхардсан диаграм';
$app_list_strings['aor_chart_types']['grouped_bar'] = 'Групплэсэн багана';
$app_list_strings['aor_scheduled_report_schedule_types']['monthly'] = 'Сар тутамд';
$app_list_strings['aor_scheduled_report_schedule_types']['weekly'] = 'Долоо хоног тутамд';
$app_list_strings['aor_scheduled_report_schedule_types']['daily'] = 'Өдөр тутам';
$app_list_strings['aor_scheduled_reports_status_dom']['active'] = 'Идэвхитэй';
$app_list_strings['aor_scheduled_reports_status_dom']['inactive'] = 'Идэвхигүй';
$app_list_strings['aor_email_type_list']['Email Address'] = 'Е-мэйл';
$app_list_strings['aor_email_type_list']['Specify User'] = 'Хэрэглэгч';
$app_list_strings['aor_email_type_list']['Users'] = 'Хэрэглэгчид';
$app_list_strings['aor_assign_options']['all'] = 'Бүх хэрэглэгч';
$app_list_strings['aor_assign_options']['role'] = 'Дүр бүхий бүх хэрэглэгчид';
$app_list_strings['aor_assign_options']['security_group'] = 'Нууцлалын группын Бүх хэрэглэглэгчид';
$app_list_strings['date_time_period_list']['today'] = 'Өнөөдөр';
$app_list_strings['date_time_period_list']['yesterday'] = 'Өчигдөр';
$app_list_strings['date_time_period_list']['this_week'] = 'Энэ долоо хоног';
$app_list_strings['date_time_period_list']['last_week'] = 'Өнгөрсөн долоо хоног';
$app_list_strings['date_time_period_list']['last_month'] = 'Сүүлчийн сар';
$app_list_strings['date_time_period_list']['this_month'] = 'Энэ сар';
$app_list_strings['date_time_period_list']['this_quarter'] = 'Энэ улирал';
$app_list_strings['date_time_period_list']['last_quarter'] = 'Сүүлийн улирал';
$app_list_strings['date_time_period_list']['this_year'] = 'Энэ жил';
$app_list_strings['date_time_period_list']['last_year'] = 'Өнгөрсөн жил';
$app_strings['LBL_CRON_ON_THE_MONTHDAY'] = 'сар өдөр';
$app_strings['LBL_CRON_ON_THE_WEEKDAY'] = 'гаригт';
$app_strings['LBL_CRON_AT'] = '-д';
$app_strings['LBL_CRON_RAW'] = 'Ахисан';
$app_strings['LBL_CRON_MIN'] = 'Мин';
$app_strings['LBL_CRON_HOUR'] = 'Цаг';
$app_strings['LBL_CRON_DAY'] = 'Өдөр';
$app_strings['LBL_CRON_MONTH'] = 'Сар';
$app_strings['LBL_CRON_DOW'] = 'Гариг';
$app_strings['LBL_CRON_DAILY'] = 'Өдөр тутам';
$app_strings['LBL_CRON_WEEKLY'] = 'Долоо хоног тутамд';
$app_strings['LBL_CRON_MONTHLY'] = 'Сар тутамд';

//aos
$app_list_strings['moduleList']['AOS_Contracts'] = 'Гэрээ';
$app_list_strings['moduleList']['AOS_Invoices'] = 'Нэхэмжлэх';
$app_list_strings['moduleList']['AOS_PDF_Templates'] = 'PDF - Загвар';
$app_list_strings['moduleList']['AOS_Product_Categories'] = 'Бараа - Категори';
$app_list_strings['moduleList']['AOS_Products'] = 'Бүтээгдэхүүн';
$app_list_strings['moduleList']['AOS_Products_Quotes'] = 'Мөр дэх зүйлс';
$app_list_strings['moduleList']['AOS_Line_Item_Groups'] = 'Мөр дэх зүйлийн Групп';
$app_list_strings['moduleList']['AOS_Quotes'] = 'Үнийн Санал';
$app_list_strings['aos_quotes_type_dom'][''] = '';
$app_list_strings['aos_quotes_type_dom']['Analyst'] = 'Аналист';
$app_list_strings['aos_quotes_type_dom']['Competitor'] = 'Өрсөлдөгч';
$app_list_strings['aos_quotes_type_dom']['Customer'] = 'Үйлчлүүлэгч';
$app_list_strings['aos_quotes_type_dom']['Integrator'] = 'Интегратор';
$app_list_strings['aos_quotes_type_dom']['Investor'] = 'Хөрөнгө оруулагч';
$app_list_strings['aos_quotes_type_dom']['Partner'] = 'Хамтрагч';
$app_list_strings['aos_quotes_type_dom']['Press'] = 'Хэвлэл мэдээлэл';
$app_list_strings['aos_quotes_type_dom']['Prospect'] = 'Боломжит харилцагч';
$app_list_strings['aos_quotes_type_dom']['Reseller'] = 'Гэрээт борлуулагч';
$app_list_strings['aos_quotes_type_dom']['Other'] = 'Бусад';
$app_list_strings['template_ddown_c_list'][''] = '';
$app_list_strings['quote_stage_dom']['Draft'] = 'Ноорог';
$app_list_strings['quote_stage_dom']['Negotiation'] = 'Тохиролцох';
$app_list_strings['quote_stage_dom']['Delivered'] = 'Хүргэгдсэн';
$app_list_strings['quote_stage_dom']['On Hold'] = 'Хүлээгдсэн';
$app_list_strings['quote_stage_dom']['Confirmed'] = 'Батлагдсан';
$app_list_strings['quote_stage_dom']['Closed Accepted'] = 'Хаагдсан - Зөвшөөрөгдсөн';
$app_list_strings['quote_stage_dom']['Closed Lost'] = 'Хаагдсан Алдсан';
$app_list_strings['quote_stage_dom']['Closed Dead'] = 'Хаагдсан - Үхсэн';
$app_list_strings['quote_term_dom']['Net 15'] = 'Nett 15';
$app_list_strings['quote_term_dom']['Net 30'] = 'Nett 30';
$app_list_strings['quote_term_dom'][''] = '';
$app_list_strings['approval_status_dom']['Approved'] = 'Батлагдсан';
$app_list_strings['approval_status_dom']['Not Approved'] = 'Батлагдаагүй';
$app_list_strings['approval_status_dom'][''] = '';
$app_list_strings['vat_list']['0.0'] = '0%';
$app_list_strings['vat_list']['5.0'] = '5%';
$app_list_strings['vat_list']['7.5'] = '7.5%';
$app_list_strings['vat_list']['17.5'] = '17.5%';
$app_list_strings['vat_list']['20.0'] = '20%';
$app_list_strings['discount_list']['Percentage'] = 'Хувь';
$app_list_strings['discount_list']['Amount'] = 'Дүн';
$app_list_strings['aos_invoices_type_dom'][''] = '';
$app_list_strings['aos_invoices_type_dom']['Analyst'] = 'Аналист';
$app_list_strings['aos_invoices_type_dom']['Competitor'] = 'Өрсөлдөгч';
$app_list_strings['aos_invoices_type_dom']['Customer'] = 'Үйлчлүүлэгч';
$app_list_strings['aos_invoices_type_dom']['Integrator'] = 'Интегратор';
$app_list_strings['aos_invoices_type_dom']['Investor'] = 'Хөрөнгө оруулагч';
$app_list_strings['aos_invoices_type_dom']['Partner'] = 'Хамтрагч';
$app_list_strings['aos_invoices_type_dom']['Press'] = 'Хэвлэл мэдээлэл';
$app_list_strings['aos_invoices_type_dom']['Prospect'] = 'Боломжит харилцагч';
$app_list_strings['aos_invoices_type_dom']['Reseller'] = 'Гэрээт борлуулагч';
$app_list_strings['aos_invoices_type_dom']['Other'] = 'Бусад';
$app_list_strings['invoice_status_dom']['Paid'] = 'Төлсөн';
$app_list_strings['invoice_status_dom']['Unpaid'] = 'Төлөөгүй';
$app_list_strings['invoice_status_dom']['Cancelled'] = 'Цуцлагдсан';
$app_list_strings['invoice_status_dom'][''] = '';
$app_list_strings['quote_invoice_status_dom']['Not Invoiced'] = 'Нэхэмжлэх гаргаагүй';
$app_list_strings['quote_invoice_status_dom']['Invoiced'] = 'Нэхэмжилсэн';
$app_list_strings['product_code_dom']['XXXX'] = 'XXXX';
$app_list_strings['product_code_dom']['YYYY'] = 'YYYY';
$app_list_strings['product_category_dom']['Laptops'] = 'Нотбүк';
$app_list_strings['product_category_dom']['Desktops'] = 'Ширээний ПС';
$app_list_strings['product_category_dom'][''] = '';
$app_list_strings['product_type_dom']['Good'] = 'Сайн';
$app_list_strings['product_type_dom']['Service'] = 'Үйлчилгээ';
$app_list_strings['product_quote_parent_type_dom']['AOS_Quotes'] = 'Үнийн Санал';
$app_list_strings['product_quote_parent_type_dom']['AOS_Invoices'] = 'Нэхэмжлэл';
$app_list_strings['product_quote_parent_type_dom']['AOS_Contracts'] = 'Гэрээ';
$app_list_strings['pdf_template_type_dom']['AOS_Quotes'] = 'Үнийн Санал';
$app_list_strings['pdf_template_type_dom']['AOS_Invoices'] = 'Нэхэмжлэл';
$app_list_strings['pdf_template_type_dom']['AOS_Contracts'] = 'Гэрээ';
$app_list_strings['pdf_template_type_dom']['Accounts'] = 'Байгууллагууд';
$app_list_strings['pdf_template_type_dom']['Contacts'] = 'Харилцагчид';
$app_list_strings['pdf_template_type_dom']['Leads'] = 'Сонирхогчид';
$app_list_strings['pdf_template_sample_dom'][''] = '';
$app_list_strings['contract_status_list']['Not Started'] = 'Эхлээгүй';
$app_list_strings['contract_status_list']['In Progress'] = 'Ажиллаж байна';
$app_list_strings['contract_status_list']['Signed'] = 'Гарын үсэг зурсан';
$app_list_strings['contract_type_list']['Type'] = 'Төрөл';
$app_strings['LBL_PRINT_AS_PDF'] = 'PDF хэлбэрээр хэвлэх';
$app_strings['LBL_SELECT_TEMPLATE'] = 'Загвар сонгоно уу';
$app_string['LBL_PDF_GENERATION_FAILED'] = 'Unable to generate PDF document. See logs for more info.';
$app_strings['LBL_NO_TEMPLATE'] = 'ERROR\nNo templates found.\nPlease go to the PDF templates module and create one';

//aow
$app_list_strings['moduleList']['AOW_WorkFlow'] = 'АжлынУрсгал';
$app_list_strings['moduleList']['AOW_Conditions'] = 'АжлынУрсгалын Нөхцөл';
$app_list_strings['moduleList']['AOW_Processed'] = 'Процесс Аудит';
$app_list_strings['moduleList']['AOW_Actions'] = 'АжлынУрсгалын Үйлдэл';
$app_list_strings['aow_status_list']['Active'] = 'Идэвхитэй';
$app_list_strings['aow_status_list']['Inactive'] = 'Идэвхигүй';
$app_list_strings['aow_operator_list']['Equal_To'] = 'Тэнцүү';
$app_list_strings['aow_operator_list']['Not_Equal_To'] = 'Тэнцүү биш';
$app_list_strings['aow_operator_list']['Greater_Than'] = 'Их';
$app_list_strings['aow_operator_list']['Less_Than'] = 'Бага';
$app_list_strings['aow_operator_list']['Greater_Than_or_Equal_To'] = 'Илүү буюу тэнцүү';
$app_list_strings['aow_operator_list']['Less_Than_or_Equal_To'] = 'Бага буюу тэнцүү';
$app_list_strings['aow_operator_list']['Contains'] = 'Агуулсан';
$app_list_strings['aow_operator_list']['Starts_With'] = 'Эхлэл';
$app_list_strings['aow_operator_list']['Ends_With'] = 'Үүгээр төгссөн';
$app_list_strings['aow_operator_list']['is_null'] = 'Нулл байна';
$app_list_strings['aow_process_status_list']['Complete'] = 'Дууссан';
$app_list_strings['aow_process_status_list']['Running'] = 'Ажиллаж байна';
$app_list_strings['aow_process_status_list']['Pending'] = 'Хүлээгдсэн';
$app_list_strings['aow_process_status_list']['Failed'] = 'Амжилтгүй';
$app_list_strings['aow_condition_operator_list']['And'] = 'Бас';
$app_list_strings['aow_condition_operator_list']['OR'] = 'ЭСВЭЛ';
$app_list_strings['aow_condition_type_list']['Value'] = 'Утга';
$app_list_strings['aow_condition_type_list']['Field'] = 'Талбар';
$app_list_strings['aow_condition_type_list']['Any_Change'] = 'Ямар нэг өөрчлөлт';
$app_list_strings['aow_condition_type_list']['SecurityGroup'] = 'НууцлалынГруппт';
$app_list_strings['aow_condition_type_list']['Date'] = 'Огноо';
$app_list_strings['aow_condition_type_list']['Multi'] = 'Нэг нь';
$app_list_strings['aow_action_type_list']['Value'] = 'Утга';
$app_list_strings['aow_action_type_list']['Field'] = 'Талбар';
$app_list_strings['aow_action_type_list']['Date'] = 'Огноо';
$app_list_strings['aow_action_type_list']['Round_Robin'] = 'Round Robin';
$app_list_strings['aow_action_type_list']['Least_Busy'] = 'Арай завтайд';
$app_list_strings['aow_action_type_list']['Random'] = 'Санамсаргүй';
$app_list_strings['aow_rel_action_type_list']['Value'] = 'Утга';
$app_list_strings['aow_rel_action_type_list']['Field'] = 'Талбар';
$app_list_strings['aow_date_type_list'][''] = '';
$app_list_strings['aow_date_type_list']['minute'] = 'Минут';
$app_list_strings['aow_date_type_list']['hour'] = 'Цаг';
$app_list_strings['aow_date_type_list']['day'] = 'Өдөр';
$app_list_strings['aow_date_type_list']['week'] = '7 хоног';
$app_list_strings['aow_date_type_list']['month'] = 'Сар';
$app_list_strings['aow_date_type_list']['year'] = 'Years';
$app_list_strings['aow_date_type_list']['business_hours'] = 'Ажлын цаг';
$app_list_strings['aow_date_options']['now'] = 'Одоо';
$app_list_strings['aow_date_options']['today'] = 'Өнөөдөр';
$app_list_strings['aow_date_options']['field'] = 'Энэ талбар';
$app_list_strings['aow_date_operator']['now'] = '';
$app_list_strings['aow_date_operator']['plus'] = '+';
$app_list_strings['aow_date_operator']['minus'] = '-';
$app_list_strings['aow_assign_options']['all'] = 'Бүх хэрэглэгч';
$app_list_strings['aow_assign_options']['role'] = 'Дүр бүхий бүх хэрэглэгчид';
$app_list_strings['aow_assign_options']['security_group'] = 'Нууцлалын группын Бүх хэрэглэглэгчид';
$app_list_strings['aow_email_type_list']['Email Address'] = 'Е-мэйл';
$app_list_strings['aow_email_type_list']['Record Email'] = 'Мэйл тэмдэглэл';
$app_list_strings['aow_email_type_list']['Related Field'] = 'Холбоотой талбар';
$app_list_strings['aow_email_type_list']['Specify User'] = 'Хэрэглэгч';
$app_list_strings['aow_email_type_list']['Users'] = 'Хэрэглэгчид';
$app_list_strings['aow_email_to_list']['to'] = 'To';
$app_list_strings['aow_email_to_list']['cc'] = 'Cc';
$app_list_strings['aow_email_to_list']['bcc'] = 'Bcc';
$app_list_strings['aow_run_on_list']['All_Records'] = 'Бүх бичлэг';
$app_list_strings['aow_run_on_list']['New_Records'] = 'Шинэ бичлэг';
$app_list_strings['aow_run_on_list']['Modified_Records'] = 'Өөрчлөгдсөн бичлэг';
$app_list_strings['aow_run_when_list']['Always'] = 'Тогтмол';
$app_list_strings['aow_run_when_list']['On_Save'] = 'Зөвхөн хадгалах үед';
$app_list_strings['aow_run_when_list']['In_Scheduler'] = 'Зөвхөн төлөвлөгөөт хуваарийн дагуу';

//gant
$app_list_strings['moduleList']['AM_ProjectTemplates'] = 'Төсөл - Загварууд';
$app_list_strings['moduleList']['AM_TaskTemplates'] = 'Төслийн ажлын загварууд';
$app_list_strings['relationship_type_list']['FS'] = 'Төгсгөлөөс эхлэлрүү';
$app_list_strings['relationship_type_list']['SS'] = 'Эхлэх-Эхлэл';
$app_list_strings['duration_unit_dom']['Days'] = 'Өдөр';
$app_list_strings['duration_unit_dom']['Hours'] = 'Цаг';
$app_strings['LBL_GANTT_BUTTON_LABEL'] = 'Гантт хүснэгт үзэх';
$app_strings['LBL_DETAIL_BUTTON_LABEL'] = 'Дэлгэрэнгүй';
$app_strings['LBL_CREATE_PROJECT'] = 'Төсөл үүсгэх';

//gmaps
$app_strings['LBL_MAP'] = 'Газрын зураг';

$app_strings['LBL_JJWG_MAPS_LNG'] = 'Уртраг';
$app_strings['LBL_JJWG_MAPS_LAT'] = 'Өргөрөг';
$app_strings['LBL_JJWG_MAPS_GEOCODE_STATUS'] = 'Geocode төлөв';
$app_strings['LBL_JJWG_MAPS_ADDRESS'] = 'Хаяг';

$app_list_strings['moduleList']['jjwg_Maps'] = 'Газрын зургууд';
$app_list_strings['moduleList']['jjwg_Markers'] = 'Газрын зураг-Тэмдэглэлүүд';
$app_list_strings['moduleList']['jjwg_Areas'] = 'Газрын зураг-Бүсүүд';
$app_list_strings['moduleList']['jjwg_Address_Cache'] = 'Газрын зураг-Хаягийн кэйш';

$app_list_strings['moduleList']['jjwp_Partners'] = 'JJWP Partners';

$app_list_strings['map_unit_type_list']['mi'] = 'Милээр';
$app_list_strings['map_unit_type_list']['km'] = 'Километер';

$app_list_strings['map_module_type_list']['Accounts'] = 'Байгууллагууд';
$app_list_strings['map_module_type_list']['Contacts'] = 'Харилцагчид';
$app_list_strings['map_module_type_list']['Cases'] = 'Кейсүүд';
$app_list_strings['map_module_type_list']['Leads'] = 'Сонирхогчид';
$app_list_strings['map_module_type_list']['Meetings'] = 'Уулзалтууд';
$app_list_strings['map_module_type_list']['Opportunities'] = 'Боломжууд /Opp/';
$app_list_strings['map_module_type_list']['Project'] = 'Төслүүд';
$app_list_strings['map_module_type_list']['Prospects'] = 'Зорилт';

$app_list_strings['map_relate_type_list']['Accounts'] = 'Байгууллага';
$app_list_strings['map_relate_type_list']['Contacts'] = 'Харилцагч';
$app_list_strings['map_relate_type_list']['Cases'] = 'Кейс';
$app_list_strings['map_relate_type_list']['Leads'] = 'Сонирхсон';
$app_list_strings['map_relate_type_list']['Meetings'] = 'Уулзалт';
$app_list_strings['map_relate_type_list']['Opportunities'] = 'Боломж /Opp/';
$app_list_strings['map_relate_type_list']['Project'] = 'Төсөл';
$app_list_strings['map_relate_type_list']['Prospects'] = 'Зорилт';

$app_list_strings['marker_image_list']['accident'] = 'Осол аваар';
$app_list_strings['marker_image_list']['administration'] = 'Админы хэсэг';
$app_list_strings['marker_image_list']['agriculture'] = 'Хөдөө аж ахуй';
$app_list_strings['marker_image_list']['aircraft_small'] = 'Жижиг онгоц';
$app_list_strings['marker_image_list']['airplane_tourism'] = 'Агаарын аялал';
$app_list_strings['marker_image_list']['airport'] = 'Нисэх буудал';
$app_list_strings['marker_image_list']['amphitheater'] = 'Амфитеатр';
$app_list_strings['marker_image_list']['apartment'] = 'Орон сууц';
$app_list_strings['marker_image_list']['aquarium'] = 'Аквариум';
$app_list_strings['marker_image_list']['arch'] = 'Арк';
$app_list_strings['marker_image_list']['atm'] = 'АТМ Банкны';
$app_list_strings['marker_image_list']['audio'] = 'Дууны хэрэгсэл';
$app_list_strings['marker_image_list']['bank'] = 'Банк';
$app_list_strings['marker_image_list']['bank_euro'] = 'Банк (евро)';
$app_list_strings['marker_image_list']['bank_pound'] = 'Банк (фунт стерлинг)';
$app_list_strings['marker_image_list']['bar'] = 'Бар';
$app_list_strings['marker_image_list']['beach'] = 'Наран шарлага';
$app_list_strings['marker_image_list']['beautiful'] = 'Гоо сайхан';
$app_list_strings['marker_image_list']['bicycle_parking'] = 'Дугуйн зогсоол';
$app_list_strings['marker_image_list']['big_city'] = 'Том хот';
$app_list_strings['marker_image_list']['bridge'] = 'Гүүр';
$app_list_strings['marker_image_list']['bridge_modern'] = 'Гүүр орчин үеийн';
$app_list_strings['marker_image_list']['bus'] = 'Автобус';
$app_list_strings['marker_image_list']['cable_car'] = 'Cable Car';
$app_list_strings['marker_image_list']['car'] = 'Автомашин';
$app_list_strings['marker_image_list']['car_rental'] = 'Машин түрээс';
$app_list_strings['marker_image_list']['carrepair'] = 'Авто засвар';
$app_list_strings['marker_image_list']['castle'] = 'Цайз';
$app_list_strings['marker_image_list']['cathedral'] = 'Cathedral Сүм';
$app_list_strings['marker_image_list']['chapel'] = 'Chapel Жижиг сүм';
$app_list_strings['marker_image_list']['church'] = 'Church Сүм';
$app_list_strings['marker_image_list']['city_square'] = 'City Square Хот';
$app_list_strings['marker_image_list']['cluster'] = 'Кластер';
$app_list_strings['marker_image_list']['cluster_2'] = 'Кластер 2';
$app_list_strings['marker_image_list']['cluster_3'] = 'Кластер 3';
$app_list_strings['marker_image_list']['cluster_4'] = 'Кластер 4';
$app_list_strings['marker_image_list']['cluster_5'] = 'Кластер 5';
$app_list_strings['marker_image_list']['coffee'] = 'Кафе';
$app_list_strings['marker_image_list']['community_centre'] = 'Нийтийн төв';
$app_list_strings['marker_image_list']['company'] = 'Компани';
$app_list_strings['marker_image_list']['conference'] = 'Конференци';
$app_list_strings['marker_image_list']['construction'] = 'Барилга';
$app_list_strings['marker_image_list']['convenience'] = 'Дэлгүүр';
$app_list_strings['marker_image_list']['court'] = 'Шүүх';
$app_list_strings['marker_image_list']['cruise'] = 'Усан онгоц';
$app_list_strings['marker_image_list']['currency_exchange'] = 'Валют арилжаа';
$app_list_strings['marker_image_list']['customs'] = 'Гааль';
$app_list_strings['marker_image_list']['cycling'] = 'Дугуйн зам';
$app_list_strings['marker_image_list']['dam'] = 'Далан';
$app_list_strings['marker_image_list']['dentist'] = 'Шүдны эмч';
$app_list_strings['marker_image_list']['deptartment_store'] = 'Их дэлгүүр';
$app_list_strings['marker_image_list']['disability'] = 'Хөгжлийн бэрхшээлтэй';
$app_list_strings['marker_image_list']['disabled_parking'] = 'Хөгжлийн бэрхшээлтэй хүний зогсоол';
$app_list_strings['marker_image_list']['doctor'] = 'Эмч';
$app_list_strings['marker_image_list']['dog_leash'] = 'Нохойн уяа';
$app_list_strings['marker_image_list']['down'] = 'Доош';
$app_list_strings['marker_image_list']['down_left'] = 'Зүүн доош';
$app_list_strings['marker_image_list']['down_right'] = 'Баруун доош';
$app_list_strings['marker_image_list']['down_then_left'] = 'Доош, зүүн';
$app_list_strings['marker_image_list']['down_then_right'] = 'Доош, баруун';
$app_list_strings['marker_image_list']['drugs'] = 'Эмийн сан';
$app_list_strings['marker_image_list']['elevator'] = 'Цахилгаан шат';
$app_list_strings['marker_image_list']['embassy'] = 'Элчин сайд';
$app_list_strings['marker_image_list']['expert'] = 'Эксперт';
$app_list_strings['marker_image_list']['factory'] = 'Үйлдвэр';
$app_list_strings['marker_image_list']['falling_rocks'] = 'Чулуу унах';
$app_list_strings['marker_image_list']['fast_food'] = 'Түргэн хоол';
$app_list_strings['marker_image_list']['festival'] = 'Фестивал';
$app_list_strings['marker_image_list']['fjord'] = 'Мөрөн тохой';
$app_list_strings['marker_image_list']['forest'] = 'Ой';
$app_list_strings['marker_image_list']['fountain'] = 'Усан оргилуур';
$app_list_strings['marker_image_list']['friday'] = 'Баасан';
$app_list_strings['marker_image_list']['garden'] = 'Цэцэрлэгт хүрээлэн';
$app_list_strings['marker_image_list']['gas_station'] = 'ШТС';
$app_list_strings['marker_image_list']['geyser'] = 'Усан оргилуун';
$app_list_strings['marker_image_list']['gifts'] = 'Бэлэг';
$app_list_strings['marker_image_list']['gourmet'] = 'Нарийн идээний дэлгүүр';
$app_list_strings['marker_image_list']['grocery'] = 'Хүнсны дэлгүүр';
$app_list_strings['marker_image_list']['hairsalon'] = 'Үсчин';
$app_list_strings['marker_image_list']['helicopter'] = 'Нисдэг тэрэг';
$app_list_strings['marker_image_list']['highway'] = 'Хурдны зам';
$app_list_strings['marker_image_list']['historical_quarter'] = 'Түүхэн газар';
$app_list_strings['marker_image_list']['home'] = 'Нүүр';
$app_list_strings['marker_image_list']['hospital'] = 'Эмнэлэг';
$app_list_strings['marker_image_list']['hostel'] = 'Буурчийн газар';
$app_list_strings['marker_image_list']['hotel'] = 'Зочид буудал';
$app_list_strings['marker_image_list']['hotel_1_star'] = 'Зочид буудал, 1 одтой';
$app_list_strings['marker_image_list']['hotel_2_stars'] = 'Зочид буудал, 2 одтой';
$app_list_strings['marker_image_list']['hotel_3_stars'] = 'Зочид буудал, 3 одтой';
$app_list_strings['marker_image_list']['hotel_4_stars'] = 'Зочид буудал, 4 одтой';
$app_list_strings['marker_image_list']['hotel_5_stars'] = 'Зочид буудал, 5 одтой';
$app_list_strings['marker_image_list']['info'] = 'Мэдээлэл';
$app_list_strings['marker_image_list']['justice'] = 'Шүүх';
$app_list_strings['marker_image_list']['lake'] = 'Нуур';
$app_list_strings['marker_image_list']['laundromat'] = 'Автомат угаалгын газар';
$app_list_strings['marker_image_list']['left'] = 'Зүүн';
$app_list_strings['marker_image_list']['left_then_down'] = 'Зүүн, дараа нь доош';
$app_list_strings['marker_image_list']['left_then_up'] = 'Зүүн дараа нь дээш';
$app_list_strings['marker_image_list']['library'] = 'Номын сан';
$app_list_strings['marker_image_list']['lighthouse'] = 'Гэрэлт цамхаг';
$app_list_strings['marker_image_list']['liquor'] = 'Ликёр';
$app_list_strings['marker_image_list']['lock'] = 'Цоож';
$app_list_strings['marker_image_list']['main_road'] = 'Үндсэн зам';
$app_list_strings['marker_image_list']['massage'] = 'Массаж';
$app_list_strings['marker_image_list']['mobile_phone_tower'] = 'Үүрэн холбооны цамхаг';
$app_list_strings['marker_image_list']['modern_tower'] = 'Орчин үеийн цамхаг';
$app_list_strings['marker_image_list']['monastery'] = 'Сүм дугана';
$app_list_strings['marker_image_list']['monday'] = 'Даваа';
$app_list_strings['marker_image_list']['monument'] = 'Хөшөө дурсгал';
$app_list_strings['marker_image_list']['mosque'] = 'Лалын сүм';
$app_list_strings['marker_image_list']['motorcycle'] = 'Мотоцикл';
$app_list_strings['marker_image_list']['museum'] = 'Музей';
$app_list_strings['marker_image_list']['music_live'] = 'Амьд хөгжим';
$app_list_strings['marker_image_list']['oil_pump_jack'] = 'Нефтийн цахмаг';
$app_list_strings['marker_image_list']['pagoda'] = 'Суврага';
$app_list_strings['marker_image_list']['palace'] = 'Ордон';
$app_list_strings['marker_image_list']['panoramic'] = 'Панорам';
$app_list_strings['marker_image_list']['park'] = 'Парк';
$app_list_strings['marker_image_list']['park_and_ride'] = 'Park And Ride';
$app_list_strings['marker_image_list']['parking'] = 'Зогсоол';
$app_list_strings['marker_image_list']['photo'] = 'Фото';
$app_list_strings['marker_image_list']['picnic'] = 'Пикник';
$app_list_strings['marker_image_list']['places_unvisited'] = 'Очоогүй газар';
$app_list_strings['marker_image_list']['places_visited'] = 'Очсон газар';
$app_list_strings['marker_image_list']['playground'] = 'Тоглоомын талбар';
$app_list_strings['marker_image_list']['police'] = 'Цагдаа';
$app_list_strings['marker_image_list']['port'] = 'Порт';
$app_list_strings['marker_image_list']['postal'] = 'Шуудан';
$app_list_strings['marker_image_list']['power_line_pole'] = 'Цахилгаан дамжуулах шугам';
$app_list_strings['marker_image_list']['power_plant'] = 'Цахилгаан станц';
$app_list_strings['marker_image_list']['power_substation'] = 'Дэд цахилгаан дамжуулах станц';
$app_list_strings['marker_image_list']['public_art'] = 'Нийтийн үзмэр';
$app_list_strings['marker_image_list']['rain'] = 'Бороо';
$app_list_strings['marker_image_list']['real_estate'] = 'Үл хөдлөх зууч';
$app_list_strings['marker_image_list']['regroup'] = 'Дахин групплэх';
$app_list_strings['marker_image_list']['resort'] = 'Ресорт амралт';
$app_list_strings['marker_image_list']['restaurant'] = 'Ресторант';
$app_list_strings['marker_image_list']['restaurant_african'] = 'Африк ресторан';
$app_list_strings['marker_image_list']['restaurant_barbecue'] = 'Ресторан шорлог';
$app_list_strings['marker_image_list']['restaurant_buffet'] = 'Буфет ресторан';
$app_list_strings['marker_image_list']['restaurant_chinese'] = 'Хятад ресторан';
$app_list_strings['marker_image_list']['restaurant_fish'] = 'Загасны ресторан';
$app_list_strings['marker_image_list']['restaurant_fish_chips'] = 'Загасны ресторан';
$app_list_strings['marker_image_list']['restaurant_gourmet'] = 'Ресторан (нарийн хоол)';
$app_list_strings['marker_image_list']['restaurant_greek'] = 'Ресторан (Грек)';
$app_list_strings['marker_image_list']['restaurant_indian'] = 'Ресторан (Энэтхэг)';
$app_list_strings['marker_image_list']['restaurant_italian'] = 'Ресторан (Итали)';
$app_list_strings['marker_image_list']['restaurant_japanese'] = 'Ресторан (Япон)';
$app_list_strings['marker_image_list']['restaurant_kebab'] = 'Ресторан (Кебаб)';
$app_list_strings['marker_image_list']['restaurant_korean'] = 'Ресторан (Солонгос)';
$app_list_strings['marker_image_list']['restaurant_mediterranean'] = 'Ресторан (Дундад тэнгис)';
$app_list_strings['marker_image_list']['restaurant_mexican'] = 'Ресторан (Мексик)';
$app_list_strings['marker_image_list']['restaurant_romantic'] = 'Ресторан (Романтик)';
$app_list_strings['marker_image_list']['restaurant_thai'] = 'Ресторан (Тайланд)';
$app_list_strings['marker_image_list']['restaurant_turkish'] = 'Ресторан (Турк)';
$app_list_strings['marker_image_list']['right'] = 'Баруун';
$app_list_strings['marker_image_list']['right_then_down'] = 'Баруун, доош';
$app_list_strings['marker_image_list']['right_then_up'] = 'Баруун, дээш';
$app_list_strings['marker_image_list']['saturday'] = 'Бямба';
$app_list_strings['marker_image_list']['school'] = 'Сургууль';
$app_list_strings['marker_image_list']['shopping_mall'] = 'Шоппинг моол';
$app_list_strings['marker_image_list']['shore'] = 'Эрэг';
$app_list_strings['marker_image_list']['sight'] = 'Үзэгдэц';
$app_list_strings['marker_image_list']['small_city'] = 'Жижиг Хот';
$app_list_strings['marker_image_list']['snow'] = 'Цас';
$app_list_strings['marker_image_list']['spaceport'] = 'Сансарын буудал';
$app_list_strings['marker_image_list']['speed_100'] = 'Хурд 100';
$app_list_strings['marker_image_list']['speed_110'] = 'Хурд 110';
$app_list_strings['marker_image_list']['speed_120'] = 'Хурд 120';
$app_list_strings['marker_image_list']['speed_130'] = 'Хурд 130';
$app_list_strings['marker_image_list']['speed_20'] = 'Хурд 20';
$app_list_strings['marker_image_list']['speed_30'] = 'Хурд 30';
$app_list_strings['marker_image_list']['speed_40'] = 'Хурд 40';
$app_list_strings['marker_image_list']['speed_50'] = 'Хурд 50';
$app_list_strings['marker_image_list']['speed_60'] = 'Хурд 60';
$app_list_strings['marker_image_list']['speed_70'] = 'Хурд 70';
$app_list_strings['marker_image_list']['speed_80'] = 'Хурд 80';
$app_list_strings['marker_image_list']['speed_90'] = 'Хурд 90';
$app_list_strings['marker_image_list']['speed_hump'] = 'Хурд сааруулагч';
$app_list_strings['marker_image_list']['stadium'] = 'Стадион';
$app_list_strings['marker_image_list']['statue'] = 'Хөшөө';
$app_list_strings['marker_image_list']['steam_train'] = 'Уурын Галт тэрэг';
$app_list_strings['marker_image_list']['stop'] = 'Зогс';
$app_list_strings['marker_image_list']['stoplight'] = 'Зогс гэрэл';
$app_list_strings['marker_image_list']['subway'] = 'Метро';
$app_list_strings['marker_image_list']['sun'] = 'Ня';
$app_list_strings['marker_image_list']['sunday'] = 'Ням';
$app_list_strings['marker_image_list']['supermarket'] = 'Супермаркет';
$app_list_strings['marker_image_list']['synagogue'] = 'Жүүдийн сүм';
$app_list_strings['marker_image_list']['tapas'] = 'Тапас (Испани зууш)';
$app_list_strings['marker_image_list']['taxi'] = 'Такси';
$app_list_strings['marker_image_list']['taxiway'] = 'Төлбөртэй зам';
$app_list_strings['marker_image_list']['teahouse'] = 'Цайны газар';
$app_list_strings['marker_image_list']['telephone'] = 'Утас';
$app_list_strings['marker_image_list']['temple_hindu'] = 'Сүм, Энэтхэг';
$app_list_strings['marker_image_list']['terrace'] = 'Террас';
$app_list_strings['marker_image_list']['text'] = 'Текст';
$app_list_strings['marker_image_list']['theater'] = 'Театр';
$app_list_strings['marker_image_list']['theme_park'] = 'Theme Park';
$app_list_strings['marker_image_list']['thursday'] = 'Пүрэв';
$app_list_strings['marker_image_list']['toilets'] = 'Toilets';
$app_list_strings['marker_image_list']['toll_station'] = 'Toll Station';
$app_list_strings['marker_image_list']['tower'] = 'Tower';
$app_list_strings['marker_image_list']['traffic_enforcement_camera'] = 'Traffic Enforcement Camera';
$app_list_strings['marker_image_list']['train'] = 'Train';
$app_list_strings['marker_image_list']['tram'] = 'Tram';
$app_list_strings['marker_image_list']['truck'] = 'Truck';
$app_list_strings['marker_image_list']['tuesday'] = 'Мягмар';
$app_list_strings['marker_image_list']['tunnel'] = 'Tunnel';
$app_list_strings['marker_image_list']['turn_left'] = 'Turn Left';
$app_list_strings['marker_image_list']['turn_right'] = 'Turn Right';
$app_list_strings['marker_image_list']['university'] = 'University';
$app_list_strings['marker_image_list']['up'] = 'Up';
$app_list_strings['marker_image_list']['up_left'] = 'Up Left';
$app_list_strings['marker_image_list']['up_right'] = 'Up Right';
$app_list_strings['marker_image_list']['up_then_left'] = 'Up Then Left';
$app_list_strings['marker_image_list']['up_then_right'] = 'Up Then Right';
$app_list_strings['marker_image_list']['vespa'] = 'Vespa';
$app_list_strings['marker_image_list']['video'] = 'Video';
$app_list_strings['marker_image_list']['villa'] = 'Villa';
$app_list_strings['marker_image_list']['water'] = 'Water';
$app_list_strings['marker_image_list']['waterfall'] = 'Waterfall';
$app_list_strings['marker_image_list']['watermill'] = 'Watermill';
$app_list_strings['marker_image_list']['waterpark'] = 'Waterpark';
$app_list_strings['marker_image_list']['watertower'] = 'Watertower';
$app_list_strings['marker_image_list']['wednesday'] = 'Лхагва';
$app_list_strings['marker_image_list']['wifi'] = 'WiFi';
$app_list_strings['marker_image_list']['wind_turbine'] = 'Салхин станц';
$app_list_strings['marker_image_list']['windmill'] = 'Салхин тээрэм';
$app_list_strings['marker_image_list']['winery'] = 'Вино үйлдвэр';
$app_list_strings['marker_image_list']['work_office'] = 'Ажлын Оффис';
$app_list_strings['marker_image_list']['world_heritage_site'] = 'Дэлхийн өв газар';
$app_list_strings['marker_image_list']['zoo'] = 'Зоо парк';

//Reschedule
$app_list_strings['call_reschedule_dom'][''] = '';
$app_list_strings['call_reschedule_dom']['Out of Office'] = 'Гадуур ажилтай';
$app_list_strings['call_reschedule_dom']['In a Meeting'] = 'Уулзалттай';

$app_strings['LBL_RESCHEDULE_LABEL'] = 'Дахин төлөвлөх';
$app_strings['LBL_RESCHEDULE_TITLE'] = 'Дахин төлөвлөх мэдээллээ оруулна уу';
$app_strings['LBL_RESCHEDULE_DATE'] = 'Огноо:';
$app_strings['LBL_RESCHEDULE_REASON'] = 'Шалтгаан:';
$app_strings['LBL_RESCHEDULE_ERROR1'] = 'Зөв огноо оруулна уу';
$app_strings['LBL_RESCHEDULE_ERROR2'] = 'Шалтгааныг сонгоно уу';

$app_strings['LBL_RESCHEDULE_PANEL'] = 'Дахин төлөвлөх';
$app_strings['LBL_RESCHEDULE_HISTORY'] = 'Залгасан оролдлогын түүх';
$app_strings['LBL_RESCHEDULE_COUNT'] = 'Залгасан оролдлого';

//SecurityGroups
$app_list_strings['moduleList']['SecurityGroups'] = 'Security Suite Management';
$app_strings['LBL_SECURITYGROUP'] = 'Security Group';
$app_strings['LBL_ROLE'] = 'Үүрэг';

$app_list_strings['moduleList']['OutboundEmailAccounts'] = 'Мэйл илгээх Аккаунт';
$app_list_strings['moduleList']['ExternalOAuthConnection'] = 'External OAuth Connection';
$app_list_strings['moduleList']['ExternalOAuthProvider'] = 'External OAuth Provider';
$app_list_strings['moduleList']['ManualMigrationTasks'] = 'Migrations';
$app_list_strings['moduleList']['Processes'] = 'Processes';
$app_list_strings['moduleList']['AsyncTaskItems'] = 'Async Task Item';

$app_strings['LNK_USER_MENU_PROCESSES'] = 'Processes';

//social
$app_strings['FACEBOOK_USER_C'] = 'Фэйсбүүк';
$app_strings['TWITTER_USER_C'] = 'Твиттер';
$app_strings['LBL_PANEL_SOCIAL_FEED'] = 'Social Feed Details';

$app_strings['LBL_SUBPANEL_FILTER_LABEL'] = 'Шүүлтүүр';

$app_strings['LBL_COLLECTION_TYPE'] = 'Төрөл';

$app_strings['LBL_ADD_TAB'] = 'Таб нэмэх';
$app_strings['LBL_EDIT_TAB'] = 'Таб засах';
$app_strings['LBL_SUITE_DASHBOARD'] = 'SUITECRM DASHBOARD';
$app_strings['LBL_ENTER_DASHBOARD_NAME'] = 'Хянах самбарын нэр оруул:';
$app_strings['LBL_NUMBER_OF_COLUMNS'] = 'Баганы тоо:';
$app_strings['LBL_DELETE_DASHBOARD1'] = 'Are you sure you want to delete the';
$app_strings['LBL_DELETE_DASHBOARD2'] = 'хянах самбар?';
$app_strings['LBL_ADD_DASHBOARD_PAGE'] = 'Хянах самбар нэмэх';
$app_strings['LBL_DELETE_DASHBOARD_PAGE'] = 'Одоогийн хянах самбар устгах';
$app_strings['LBL_RENAME_DASHBOARD_PAGE'] = 'Хянах самбарын нэр солих';
$app_strings['LBL_SUITE_DASHBOARD_ACTIONS'] = 'ACTIONS';

$app_list_strings['collection_temp_list'] = array(
    'Tasks' => 'Ажлууд',
    'Meetings' => 'Уулзалтууд',
    'Calls' => 'Дуудлагууд',
    'Notes' => 'Тэмдэглэлүүд',
    'Emails' => 'Е-мэйлүүд'
);

$app_list_strings['moduleList']['TemplateEditor'] = 'Template Part Editor';
$app_strings['LBL_CONFIRM_CANCEL_INLINE_EDITING'] = "You have clicked away from the field you were editing without saving it. Click ok if you're happy to lose your change, or cancel if you would like to continue editing";
$app_strings['LBL_LOADING_ERROR_INLINE_EDITING'] = "There was an error loading the field. Your session may have timed out. Please log in again to fix this";

$app_list_strings['moduleList']['AOBH_BusinessHours'] = 'Ажлын цаг';
$app_list_strings['business_hours_list']['0'] = '12am';
$app_list_strings['business_hours_list']['1'] = '1am';
$app_list_strings['business_hours_list']['2'] = '2am';
$app_list_strings['business_hours_list']['3'] = '3am';
$app_list_strings['business_hours_list']['4'] = '4am';
$app_list_strings['business_hours_list']['5'] = '5am';
$app_list_strings['business_hours_list']['6'] = '6am';
$app_list_strings['business_hours_list']['7'] = '7am';
$app_list_strings['business_hours_list']['8'] = '8am';
$app_list_strings['business_hours_list']['9'] = '9am';
$app_list_strings['business_hours_list']['10'] = '10am';
$app_list_strings['business_hours_list']['11'] = '11am';
$app_list_strings['business_hours_list']['12'] = '12pm';
$app_list_strings['business_hours_list']['13'] = '1pm';
$app_list_strings['business_hours_list']['14'] = '2pm';
$app_list_strings['business_hours_list']['15'] = '3pm';
$app_list_strings['business_hours_list']['16'] = '4pm';
$app_list_strings['business_hours_list']['17'] = '5pm';
$app_list_strings['business_hours_list']['18'] = '18:00';
$app_list_strings['business_hours_list']['19'] = '19:00';
$app_list_strings['business_hours_list']['20'] = '20:00';
$app_list_strings['business_hours_list']['21'] = '21:00';
$app_list_strings['business_hours_list']['22'] = '22:00';
$app_list_strings['business_hours_list']['23'] = '23:00';
$app_list_strings['day_list']['Monday'] = 'Даваа';
$app_list_strings['day_list']['Tuesday'] = 'Мягмар';
$app_list_strings['day_list']['Wednesday'] = 'Лхагва';
$app_list_strings['day_list']['Thursday'] = 'Пүрэв';
$app_list_strings['day_list']['Friday'] = 'Баасан';
$app_list_strings['day_list']['Saturday'] = 'Бямба';
$app_list_strings['day_list']['Sunday'] = 'Ням';
$app_list_strings['pdf_page_size_dom']['A4'] = 'A4';
$app_list_strings['pdf_page_size_dom']['Letter'] = 'Letter';
$app_list_strings['pdf_page_size_dom']['Legal'] = 'Legal';
$app_list_strings['pdf_orientation_dom']['Portrait'] = 'Босоо';
$app_list_strings['pdf_orientation_dom']['Landscape'] = 'Хэвтээ';


$app_list_strings['moduleList']['SurveyResponses'] = 'Судалгааны хариулт';
$app_list_strings['moduleList']['Surveys'] = 'Судалгаа';
$app_list_strings['moduleList']['SurveyQuestionResponses'] = 'Судалгааны асуултын хариулт';
$app_list_strings['moduleList']['SurveyQuestions'] = 'Судалгааны асуулт';
$app_list_strings['moduleList']['SurveyQuestionOptions'] = 'Судалгааны асуултын тохиргоо';
$app_list_strings['survey_status_list']['Draft'] = 'Ноорог';
$app_list_strings['survey_status_list']['Public'] = 'Нийтэд нийтэлсэн';
$app_list_strings['survey_status_list']['Closed'] = 'Хаагдсан';
$app_list_strings['surveys_question_type']['Text'] = 'Текст';
$app_list_strings['surveys_question_type']['Textbox'] = 'Текст хэсэг';
$app_list_strings['surveys_question_type']['Checkbox'] = 'Сонголт хэсэг';
$app_list_strings['surveys_question_type']['Radio'] = 'Радио';
$app_list_strings['surveys_question_type']['Dropdown'] = 'Олноос сонгох';
$app_list_strings['surveys_question_type']['Multiselect'] = 'Олон сонголт';
$app_list_strings['surveys_question_type']['Matrix'] = 'Матриц';
$app_list_strings['surveys_question_type']['DateTime'] = 'ОгнооЦаг';
$app_list_strings['surveys_question_type']['Date'] = 'Огноо';
$app_list_strings['surveys_question_type']['Scale'] = 'Харьцаа';
$app_list_strings['surveys_question_type']['Rating'] = 'Үнэлгээ';
$app_list_strings['surveys_matrix_options'][0] = 'Сэтгэл ханамжтай';
$app_list_strings['surveys_matrix_options'][1] = 'Сэтгэл ханамжтай ханамжгүй аль нь ч биш';
$app_list_strings['surveys_matrix_options'][2] = 'Сэтгэл ханамжгүй';

$app_strings['LBL_OPT_IN_PENDING_EMAIL_NOT_SENT'] = 'Хүлээгдэж буй "Opt in" буюу харилцагчийн зөвшөөрөл, илгээгдээгүй "Opt in"';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_FAILED'] = 'Confirm opt in email sending failed';
$app_strings['LBL_OPT_IN_PENDING_EMAIL_SENT'] = 'Хүлээгдэж буй "Opt in" буюу харилцагчийн зөвшөөрөл, илгээсэн "Opt in"';
$app_strings['LBL_OPT_IN'] = 'Сонгосон';
$app_strings['LBL_OPT_IN_CONFIRMED'] = 'Confirmed Opted in';
$app_strings['LBL_OPT_IN_OPT_OUT'] = 'Хассан';
$app_strings['LBL_OPT_IN_INVALID'] = 'Хүчингүй';

/** @see SugarEmailAddress */
$app_list_strings['email_settings_opt_in_dom'] = array(
    'not-opt-in' => 'Идэвхгүй',
    'opt-in' => 'Оруулах',
    'confirmed-opt-in' => 'Баталгаажсан сонголт'
);

$app_list_strings['email_confirmed_opt_in_dom'] = array(
    'not-opt-in' => 'Not Opt In',
    'opt-in' => 'Оруулах',
    'confirmed-opt-in' => 'Баталгаажсан сонголт'
);

$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL'] = 'The confirm opt in email has been added to the email queue for %s email address(es). ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_NOT_OPT_IN'] = 'Unable to send email to %s email address(es), because they are not opted in. ';
$app_strings['RESPONSE_SEND_CONFIRM_OPT_IN_EMAIL_MISSING_EMAIL_ADDRESS_ID'] = '%s мэйл хаягт зөв Id -гүй. ';

$app_strings['ERR_TWO_FACTOR_FAILED'] = 'Хос хүчин зүйлт баталгаажуулалт амжилтгүй байна';
$app_strings['ERR_TWO_FACTOR_CODE_SENT'] = 'Хос хүчин зүйлт баталгаажуулалтын код илгээв.';
$app_strings['ERR_TWO_FACTOR_CODE_FAILED'] = 'Хос хүчин зүйлт баталгаажуулалтын код илгээхэд алдаа гарав.';
$app_strings['LBL_THANKS_FOR_SUBMITTING'] = 'Санал хүсэлтээ илгээсэнд баярлалаа.';

$app_strings['ERR_IP_CHANGE'] = 'Таны АйПи хаяг өөрчлөгдсөн тул холболтыг салгав';
$app_strings['ERR_RETURN'] = 'Үндсэн цэсрүү буцах';


$app_list_strings['oauth2_grant_type_dom'] = array(
    'password' => 'Нууц үгний грант',
    'client_credentials' => 'Хэрэглэгчийн нууцлал',
    'implicit' => 'Implicit',
    'authorization_code' => 'Зөвшөөрлийн код'
);

$app_list_strings['oauth2_duration_units'] = [
    'minute' => 'минут',
    'hour' => 'цаг',
    'day' => 'өдөр',
    'week' => '7 хоног',
    'month' => 'сар',
];

$app_list_strings['search_controllers'] = [
    'Search' => 'Хайлт (шинэ)',
    'UnifiedSearch' => 'Global Unified Search (legacy)'
];

// Calendar Account Types dropdown
$app_list_strings['calendar_account_types'] = [
    'personal' => 'Хувийн',
    'shared' => 'Хуваалцсан',
    'group' => 'Групп',
];

// Calendar Connection Status dropdown
$app_list_strings['calendar_connection_status_list'] = [
    'never_tested' => 'Never Tested',
    'success' => 'Connected',
    'failed' => 'Амжилтгүй',
];

// Calendar Sync Attempt Status dropdown
$app_list_strings['sync_attempt_status_list'] = [
    '' => '',
    'in_progress' => 'Ажиллаж байна',
    'success' => 'Амжилттай',
    'warning' => 'Анхааруулга',
    'error' => 'Алдаа',
];

$app_list_strings['sync_attempt_message_list'] = [
    '' => '',
    'sync_complete' => 'All meetings synced.',
    'up_to_date' => 'No new meetings to sync.',
    'meetings_failed' => 'Some meetings failed to sync. Check logs.',
    'sync_partial' => 'Some meetings synced. More pending due to limits.',
    'sync_failed' => 'No meetings synced. Check logs.',
];

$app_strings['LBL_DEFAULT_API_ERROR_TITLE'] = 'JSON API Алдаа';
$app_strings['LBL_DEFAULT_API_ERROR_DETAIL'] = 'JSON API Алдаа гарав.';
$app_strings['LBL_API_EXCEPTION_DETAIL'] = 'Api Version: 8';
$app_strings['LBL_BAD_REQUEST_EXCEPTION_DETAIL'] = 'Заавал бөглөх талбарыг бөглөнө үү';
$app_strings['LBL_EMPTY_BODY_EXCEPTION_DETAIL'] = 'Json API expects body of the request to be JSON';
$app_strings['LBL_INVALID_JSON_API_REQUEST_EXCEPTION_DETAIL'] = 'Unable to validate the Json Api Payload Request';
$app_strings['LBL_INVALID_JSON_API_RESPONSE_EXCEPTION_DETAIL'] = 'Unable to validate the Json Api Payload Response';
$app_strings['LBL_MODULE_NOT_FOUND_EXCEPTION_DETAIL'] = 'Json API cannot find resource';
$app_strings['LBL_NOT_ACCEPTABLE_EXCEPTION_DETAIL'] = 'Json API expects the "Accept" header to be application/vnd.api+json';
$app_strings['LBL_UNSUPPORTED_MEDIA_TYPE_EXCEPTION_DETAIL'] = 'Json API expects the "Content-Type" header to be application/vnd.api+json';

$app_strings['MSG_BROWSER_NOTIFICATIONS_ENABLED'] = 'Энэ хөтөч дээр санамж гарахаар тохирлуулагдав.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_DISABLED'] = 'Энэ хөтөч дээр санамж гарахыг болиулав. Хөтөчийн тохиргоонд орж эргэж нээж болно.';
$app_strings['MSG_BROWSER_NOTIFICATIONS_UNSUPPORTED'] = 'Энэ хөтөч дээр санамж үзүүлэх боломжгүй.';

$app_strings['LBL_THERE_WAS_AN_ERR'] = 'Алдаа гарлаа: ';
$app_strings['LBL_CLICK_HERE'] = 'Энд дар';
$app_strings['LBL_TO_CONTINUE'] = ' үргэлжлүүнэ үү.';
$app_strings['LBL_OPT_OUT'] = 'Хасах';
$app_strings['LBL_INVALID_EMAIL'] = 'Хүчингүй';
$app_strings['LBL_PRIMARY'] = 'Үндсэн';
$app_strings['LBL_EMAIL_ADDRESS'] = 'Мэйл Хаяг';

$app_strings['IMAP_HANDLER_ERROR'] = 'Алдаа: {error}; түлхүүр: "{key}" байв.';
$app_strings['IMAP_HANDLER_SUCCESS'] = 'OK: Тестийн тохиргоог "{key}" болгож өөрчлөв';
$app_strings['IMAP_HANDLER_ERROR_INVALID_REQUEST'] = 'Алдаатай хүсэлт, "{var}" утгыг ашиглана уу.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN_BY_KEY'] = 'Тодорхойлогдоогүй алдаа, "{key}" түлхүүрийг хадгалж чадсангүй.';
$app_strings['IMAP_HANDLER_ERROR_NO_TEST_SET'] = 'Тестийн тохиргоо олдсонгүй.';
$app_strings['IMAP_HANDLER_ERROR_NO_KEY'] = 'Түлхүүр олдсонгүй.';
$app_strings['IMAP_HANDLER_ERROR_KEY_SAVE'] = 'Түлхүүр хадгалахад алдаа гарлаа.';
$app_strings['IMAP_HANDLER_ERROR_UNKNOWN'] = 'Тодорхойлогдоогүй алдаа';
$app_strings['LBL_SEARCH_TITLE']                   = 'Хайлт';
$app_strings['LBL_SEARCH_TEXT_FIELD_TITLE_ATTR']   = 'Хайлт хийх утгаа оруулах';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_TITLE_ATTR'] = 'Хайлт';
$app_strings['LBL_SEARCH_SUBMIT_FIELD_VALUE']      = 'Хайлт';
$app_strings['LBL_SEARCH_QUERY']                   = 'Хайлтын күэри: ';
$app_strings['LBL_SEARCH_RESULTS_PER_PAGE']        = 'Results per module: ';
$app_strings['LBL_SEARCH_ENGINE']                  = 'Хайлтын мотор: ';
$app_strings['LBL_SEARCH_TOTAL'] = 'Нийт үр дүн: ';
$app_strings['LBL_SEARCH_PREV'] = 'Өмнөх';
$app_strings['LBL_SEARCH_NEXT'] = 'Дараахи';
$app_strings['LBL_SEARCH_PAGE'] = 'Хуудас ';
$app_strings['LBL_SEARCH_OF'] = ' нийт ';
$app_strings['LBL_INSIGHTS'] = 'Insights';
$app_strings['LBL_CHARTS'] = 'Диаграм';
$app_strings['LBL_CHART_NOT_FOUND'] = 'Chart not found';
$app_strings['LBL_NO_DATA'] = 'Өгөгдөл байхгүй';
$app_strings['LBL_ERROR_FETCHING_METADATA'] = 'Error occurred while fetching metadata';
$app_strings['LBL_TOTAL'] = 'Нийт';
$app_strings['LBL_ACTIONS'] = 'Үйлдэл';
$app_strings['LBL_SELECT_SUBPANEL_BANNER'] = 'Select which subpanels to view';
$app_strings['LBL_SELECT_ITEM'] = 'Select an item';
$app_strings['LBL_ITEMS_SELECTED'] = 'items selected';
$app_strings['LBL_WIDGET_NOT_FOUND'] = 'Widget not found';
$app_strings['LBL_BAD_CONFIG'] = 'Incorrect configuration';
$app_strings['LBL_CONFIG_BAD_CONTEXT'] = 'Incorrect configuration: context not properly configured';
$app_strings['LBL_CONFIG_NO_CONFIG'] = 'Incorrect configuration: missing config';
$app_strings['LBL_CONFIG_NO_STATISTICS_KEY'] = 'Incorrect configuration: missing statistics key';
$app_strings['LBL_STATISTIC_ERROR'] = 'Error loading statistic';
$app_strings['LBL_STATISTIC_ERROR_DESC'] = 'Error loading statistic';
$app_strings['LBL_STATISTIC_ERROR_DESC_TOOLTIP'] = 'Error loading statistic. Please contact your administrator';
$app_strings['LBL_AVERAGE_CLOSED_WON_PER_YEAR'] = 'Average Won Opportunity Per Year';
$app_strings['LBL_OPPORTUNITIES_TOTAL'] = 'Total Opportunity Value';
$app_strings['LBL_CASE_TOTAL_DAYS_OPEN'] = 'Total Days Open';
$app_strings['LBL_DAYS_OPEN'] = 'Days Open';
$app_strings['LBL_DAYS_IN_SALE_STAGE'] = 'DAY(S) THIS OPPORTUNITY HAS BEEN AT THIS SALES STAGE';
$app_strings['LBL_STAT_DAYS'] = 'Day(s)';
$app_strings['LBL_CLOSED_PER_YEAR'] = 'Closed Per Year';
$app_strings['LBL_WAS_OPEN'] = 'This Case was Open For';
$app_strings['LBL_HAS_BEEN_OPEN'] = 'This Case has been Open For';
$app_strings['LBL_NUMBER_OF_CASES_PER_ACCOUNT'] = 'Number of Cases Per Account';
$app_strings['LBL_TOTAL_CASES_FOR_THIS_ACCOUNT'] = 'Total Cases For This Account';
$app_strings['LBL_NONE_OUTSTANDING'] = 'Байхгүй';
$app_strings['LBL_VALIDATION_ERROR_REQUIRED'] = 'Missing required field: {{fields.field.label}}';
$app_strings['LBL_VALIDATION_ERROR_ATTACHMENT'] = 'File attachment(s) not valid.';
$app_strings['LBL_VALIDATION_ERROR_CURRENCY_FORMAT'] = "Invalid currency format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_INT_FORMAT'] = "Invalid int format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_FLOAT_FORMAT'] = "Invalid float format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATE_FORMAT'] = "Invalid date format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_DATETIME_FORMAT'] = "Invalid datetime format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_UNSUBSCRIBE_LINK'] = "Non-Transactional Emails must contain an unsubscribe link. Please add an opt out tracker, '{{ unsubscribe_link }}' or select the icon: ";
$app_strings['LBL_VALIDATION_ERROR_REMOVE_UNSUBSCRIBE_LINK'] = "Transactional Emails must NOT contain an unsubscribe link. Please remove '{{ unsubscribe_link }}'";
$app_strings['LBL_VALIDATION_ERROR_EMAIL_FORMAT'] = "Invalid email format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_PHONE_FORMAT'] = "Invalid phone format.";
$app_strings['LBL_VALIDATION_ERROR_MIN'] = "Invalid value. Value must greater or equal to '{{context.min}}'";
$app_strings['LBL_VALIDATION_ERROR_VERSIONING'] = "Invalid format. Expected: '{{context.expected}}'";
$app_strings['LBL_VALIDATION_ERROR_MAX'] = "Invalid value. Value must smaller or equal to '{{context.max}}'";
$app_strings['LBL_MULTIPLE_PRIMARY_EMAIL_VALIDATION_ERROR'] = "Only one Valid Email Address should be marked as primary";
$app_strings['LBL_DUPLICATE_EMAIL_VALIDATION_ERROR'] = "Duplicate email addresses are not allowed";
$app_strings['LBL_NO_PRIMARY_EMAIL_VALIDATION_ERROR'] = "One Valid Email Address should be marked as primary";
$app_strings['LBL_NO_EM_ID'] = 'Unable to get Email Marketing ID';
$app_strings['LBL_VALIDATION_ERRORS'] = 'There are validation errors, unable to perform action.';
$app_strings['LBL_LOADING_IN_PROGRESS'] = 'The calculation is currently in progress, please wait a few moments before trying again.';
$app_strings['LBL_SELECT_EMAIL_FOR_TEST'] = 'Please Select Targets/ Users or Enter an Email';
$app_strings['LBL_TYPE_TO_SEARCH'] = 'Type to search...';
$app_strings['LBL_SEARCHING'] = 'searching...';
$app_strings['LBL_NOT_FOUND'] = 'Not found.';
$app_strings['LBL_SEARCH_ERROR'] = 'Search error.';
$app_strings['LBL_FOUND'] = 'Found';
$app_strings['LBL_GET_RECORD_LIST_ERROR'] = 'Error occurred while retrieving records';
$app_strings['LBL_NUMBER_OF_RECORDS'] = 'The Number of Records';
$app_strings['LBL_FORWARD_SLASH'] = '/';
$app_strings['LBL_CASES_INSIGHT'] = ' {{fields.cases.value}} ( {{fields.default.value}} )';
$app_strings['LBL_INVOICES_INSIGHT'] = ' {{fields.invoices.value}} ( {{fields.default.value}} )';
$app_strings['LBL_CONTRACT_RENEWAL_TOOLTIP'] = 'Date of the next Contract Renewal';
$app_strings['LBL_INVOICES_OVERDUE_TOOLTIP'] = 'Total number of Overdue Invoices';
$app_strings['LBL_ACTIVITIES_NEXT_DATE_TOOLTIP'] = 'Date of the next interaction';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED_TOOLTIP'] = 'Date of the most recent Campaign received';
$app_strings['LBL_OPEN_CASES_COUNT_TOOLTIP'] = 'Total number of Open Cases';
$app_strings['LBL_EVENTS_LAST_DATE_TOOLTIP'] = 'Date of the most recent Event';
$app_strings['LBL_HISTORY_LAST_DATE_TOOLTIP'] = 'Date of the most recent interaction';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM_TOOLTIP'] = 'Total Sum of Opportunities';
$app_strings['LBL_QUOTES_EXPIRY_TOOLTIP'] = 'Date of the next Quote Expiration';
$app_strings['LBL_DEFAULT_TOTAL_TOOLTIP'] = 'Total number of records';
$app_strings['LBL_CONTRACT_RENEWAL'] = 'Renewal Date';
$app_strings['LBL_INVOICES_OVERDUE'] = 'Total Overdue';
$app_strings['LBL_ACTIVITIES_NEXT_DATE'] = 'Next Activity Date';
$app_strings['LBL_CAMPAIGN_LAST_RECEIVED'] = 'Last Participated';
$app_strings['LBL_OPEN_CASES_COUNT'] = 'Open Cases';
$app_strings['LBL_EVENTS_LAST_DATE'] = 'Last Event Attended';
$app_strings['LBL_HISTORY_LAST_DATE'] = 'Last Touchpoint';
$app_strings['LBL_OPPORTUNITIES_TOTAL_SUM'] = 'Total Value';
$app_strings['LBL_QUOTES_EXPIRY'] = 'Next Expiration Date';
$app_strings['LBL_DEFAULT_TOTAL'] = 'Нийт';
$app_strings['AOS_Contracts'] = 'Гэрээ';
$app_strings['AOS_Quotes'] = 'Үнийн Санал';
$app_strings['AOS_Invoices'] = 'Нэхэмжлэл';
$app_strings['LBL_PHOTO'] = 'Фото';
$app_strings['LBL_CASE_UPDATES'] = 'Кейсийн шинэ мэдээ';
$app_strings['LBL_CASE_UPDATE_SUBMITTED'] = 'Case Update Submitted';
$app_strings['LBL_SUMMARY_DEFAULT'] = "{{fields.name.value}}";
$app_strings['LBL_SUMMARY_PERSON'] = "{{fields.salutation.value}} {{fields.first_name.value}} {{fields.last_name.value}}";
$app_strings['LBL_REVISION_FILENAME'] = "{{fields.document_name.value}} - v{{fields.revision.value}}";
$app_strings['LBL_SUMMARY_DOCUMENT'] = "{{fields.document_name.value}}";
$app_strings['LBL_CREATE'] = 'Үүсгэх';
$app_strings['LBL_CLEAR_FILTER'] = 'Clear Filter';
$app_strings['LBL_QUICK_FILTERS'] = 'Quick Filters';
$app_strings['LBL_SAVED_FILTER_SAVED'] = 'Filter successfully saved';
$app_strings['LBL_FILTER_ID_NOT_DEFINED'] = 'Filter id not defined';
$app_strings['LBL_GENERIC_CONFIRMATION'] = 'Do you want to proceed with action?';
$app_strings['LBL_SHOW_MORE'] = 'Show more';
$app_strings['LBL_SHOW_LESS'] = 'Show less';
$app_strings['LBL_LOAD_MORE'] = 'Load More';
$app_strings['LBL_EMPTY'] = '-- Empty --';
$app_strings['LBL_OPERATOR'] = 'Үйлдэл';
$app_strings['LBL_START'] = 'Эхлэх';
$app_strings['LBL_END'] = 'Төгсгөл';
$app_strings['LBL_LINE_ITEMS_FIELD_CONFIG'] = 'Bad config';


$app_strings['LBL_ACTION_SUCCESS'] = 'Action successful';

$app_strings['LBL_YES'] = 'Тийм';
$app_strings['LBL_NO'] = 'Үгүй';

$app_list_strings['sort_order'] = [];
$app_list_strings['sort_order']['asc'] = 'Өсөх';
$app_list_strings['sort_order']['desc'] = 'Буурах';

// Labels used by subpanel unlink relationship process
$app_strings['LBL_LINK'] = 'Линк';
$app_strings['LBL_LINK_UNLINK'] = 'Link / Unlink';
$app_strings['LBL_SAVE'] = 'Хадгалах';
$app_strings['LBL_UNLINK_RECORD'] = 'Unlink Record';
$app_strings['LBL_DELETE_RECORD'] = 'Delete Record';
$app_strings['LBL_EDIT_RECORD'] = 'Edit Record';
$app_strings['LBL_UNLINK_RELATIONSHIP_CONFIRM'] = 'Are you sure you want to unlink this record? Only the relationship will be unlinked. The record will not be deleted.';
$app_strings['LBL_UNLINK_RELATIONSHIP_SUCCESS'] = 'Record unlinked successfully.';
$app_strings['LBL_UNLINK_RELATIONSHIP_FAILED'] = 'There was an error unlinking this record.';
$app_strings['LBL_ALL_RECORDS_UNLINKED'] = 'All records unlinked successfully';
$app_strings['LBL_SOME_RECORDS_UNLINKED_FAILED'] = 'There was an issue unlinking some records. See the logs for more.';
$app_strings['LBL_LINK_RELATIONSHIP_SUCCESS'] = 'Relationship linked successfully.';
$app_strings['LBL_LINK_RELATIONSHIP_FAILED'] = 'There was an error linking this Relationship.';
$app_strings['LBL_MODULE_NOT_FOUND'] = 'Module not found.';
$app_strings['LBL_RECORD_NOT_FOUND'] = 'Unable to load record';
$app_strings['LBL_FILE_NOT_FOUND'] = 'Unable to load file';
$app_strings['LBL_RELATIONSHIP_LOAD_ERROR'] = 'Unable to load relationship';
$app_strings['LBL_NOT_LINKED'] = 'Unable to unlink. Records are not linked';
$app_strings['LBL_ACCESS_DENIED'] = 'Access Denied';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_SUCCESS'] = 'Records added to target list successfully.';
$app_strings['LBL_ADD_RECORDS_TO_TARGET_LIST_FAILED'] = 'There was an error adding records to target list.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_SUCCESS'] = 'Contacts added to target list successfully.';
$app_strings['LBL_ADD_CONTACTS_TO_TARGET_LIST_FAILED'] = 'There was an error adding contacts to target list.';
$app_strings['LBL_CHANGED_TO_TEXT'] = 'changed to';
$app_strings['LBL_RECORD_CHANGED'] = 'Record Updated';
$app_strings['LBL_CREATE'] = "Үүсгэх";
$app_strings['LBL_USE_ADVANCED_SEARCH'] = 'Ахисан түвшний Хайлт';
$app_strings['LBL_USE_BASIC_SEARCH'] = 'Энгийн Хайлт';
$app_strings['LBL_NO_MODULE_SELECTED'] = 'No module selected';
$app_strings['LBL_CLOSE_MENU'] = 'Close Menu';
$app_strings['LOGIN_INCORRECT'] = 'Login credentials incorrect, please try again.';
$app_strings['LOGIN_TOO_MANY_FAILED'] = 'Too many failed login attempts, please try again later.';

// PDF Engines
$app_strings['LBL_LEGACY_MPDF_ENGINE'] = 'Legacy MPDF Engine';
$app_strings['LBL_TCPDF_ENGINE'] = 'TCPDF Engine';


$app_strings['ERR_INVALID_FILE_NAME'] = 'Invalid file name:';
$app_strings['LBL_LOGGER_VALID_FILENAME_CHARACTERS'] = 'This can only be alphanumeric characters, plus \'.\' , \'-\' and \'_\'';
$app_strings['LBL_LOGGER_INVALID_FILENAME'] = 'Invalid import file name';

$app_strings['LBL_PASSWORD_SET_NEW_VALUE_TO_RESET'] = 'Password set. Enter value to set new password.';
$app_strings['LBL_VALUE_SET_PLACEHOLDER'] = 'Value set. Enter new value to override current one.';

$app_strings['ERR_IMAP_OAUTH_CONNECTION_ERROR'] = 'Not able to connect using OAuth login with Inbound Email server. For connection: ';
$app_strings['WARN_OAUTH_TOKEN_SESSION_EXPIRED'] = 'Your IMAP OAuth session has expired, please login again in the connection: ';

$app_strings['ERR_OAUTH_CONNECTION_ERROR'] = 'Not able to connect using OAuth login. For connection: ';

$app_strings['LBL_KEY'] = 'Key';
$app_strings['LBL_VALUE'] = 'Утга';
$app_strings['LBL_OPTIONAL'] = 'Optional';
$app_strings['LBL_OPTIONAL_CONNECTION_STRING'] = 'Optional. Set to use a specific connection string';
$app_strings['LBL_OUTBOUND_ACCOUNT'] = 'Outbound Account';
$app_strings['LBL_INBOUND_ACCOUNT'] = 'Inbound Account';
$app_strings['LBL_SYSTEM_ACCOUNT'] = 'System Account';
$app_strings['LBL_FROM_SYSTEM'] = 'Send From System';
$app_strings['LBL_SIGNATURE'] = 'Гарын үсэг';
$app_strings['LBL_NEW_NOTIFICATION'] = "You have {{context.unread}} new notifications";
$app_strings['LBL_ALERT_STATUS_COMPLETED'] = 'Дууссан';
$app_strings['LBL_ALERT_STATUS_COMPLETED_WITH_FAILURES'] = 'Completed With Failures';
$app_strings['LBL_ALERT_STATUS_FAILED'] = 'Амжилтгүй';
$app_strings['LBL_NOTIFICATION_ITEM_DATE'] = 'Due: {{fields.date_start.value}}';
$app_strings['LBL_NOTIFICATION_ITEM_DATE_ENTERED'] = 'Notified: {{fields.snooze.value}}';
$app_strings['LBL_QUICK_ACTIONS'] = 'Quick Actions';
$app_strings['LBL_RELATIONSHIPS'] = 'Relationships';
$app_strings['LBL_SHOW_CC'] = 'Show Cc';
$app_strings['LBL_SHOW_BCC'] = 'Show Bcc';
$app_strings['LBL_CC'] = 'Cc';
$app_strings['LBL_BCC'] = 'Bcc';
$app_strings['LNK_NEW_EMAIL'] = 'Шинэ мэйл';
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
$app_strings['LBL_RELATED_TO'] = 'Холбоотой';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_LABEL'] = '{{fields.smtp_from_name}}';
$app_strings['LBL_OUTBOUND_EMAIL_NAME_COMPOSE_SUB_LABEL'] = '{{fields.smtp_from_addr}}';
$app_strings['LBL_SMALL'] = 'Small';
$app_strings['LBL_MEDIUM'] = 'Дундаж';
$app_strings['LBL_NORMAL'] = 'Энгийн';
$app_strings['LBL_LARGE'] = 'Large';
$app_strings['LBL_HUGE'] = 'Huge';
$app_strings['LBL_DEFAULT'] = 'Өгөгдмөл';
$app_strings['LBL_APPLY'] = 'Ашиглах';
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
$app_strings['LBL_LINK'] = 'Линк';
$app_strings['LBL_UNORDERED_LIST'] = 'Unordered List';
$app_strings['LBL_ORDERED_LIST'] = 'Ordered List';
$app_strings['LBL_QUOTE'] = 'Үнийн санал';
$app_strings['LBL_UNQUOTE'] = 'Unquote';
$app_strings['LBL_ALIGN'] = 'Align';
$app_strings['LBL_ALIGN_LEFT'] = 'Зүүн';
$app_strings['LBL_ALIGN_CENTER'] = 'Center';
$app_strings['LBL_ALIGN_RIGHT'] = 'Баруун';
$app_strings['LBL_JUSTIFY'] = 'Justify';
$app_strings['LBL_TEXT_LEFT_TO_RIGHT'] = 'Text Direction: Left to Right';
$app_strings['LBL_TEXT_RIGHT_TO_LEFT'] = 'Text Direction: Right to Left';
$app_strings['LBL_CLEAR_FORMATTING'] = 'Clear Formatting';
$app_strings['LBL_INJECT_UNSUBSCRIBE'] = 'Unsubscribe Link';
$app_strings['LBL_TEXT_INDENT_LEFT'] = 'Indent Text Left';
$app_strings['LBL_TEXT_INDENT_RIGHT'] = 'Indent Text Right';

// Day and Time labels
$app_strings['LBL_SUN'] = 'Ням';
$app_strings['LBL_MON'] = 'Даваа';
$app_strings['LBL_TUE'] = 'Мягмар';
$app_strings['LBL_WED'] = 'Лхагва';
$app_strings['LBL_THU'] = 'Пүрэв';
$app_strings['LBL_FRI'] = 'Баасан';
$app_strings['LBL_SAT'] = 'Бямба';
$app_strings['LBL_ALL'] = 'Өдөр бүр';
$app_strings['LBL_EVERY'] = 'бүх';
$app_strings['LBL_ON_THE'] = 'Сард өдөрт';
$app_strings['LBL_RANGE'] = 'хаашаа';
$app_strings['LBL_FROM'] = 'Илгээгч';
$app_strings['LBL_AND'] = 'ба';
$app_strings['LBL_MINS'] = 'Мин';
$app_strings['LBL_MINUTES'] = 'минут';
$app_strings['LBL_HOUR'] = 'цаг';
$app_strings['LBL_HOUR_SING'] = 'цаг';
$app_strings['LBL_OFTEN'] = 'Тогтмол.';
$app_strings['LBL_MIN_MARK'] = 'минут';
$app_strings['LBL_INBOUND_EMAIL'] = 'Ирсэн мэйл';

$app_strings['LBL_LEGEND'] = 'Legend';

$app_strings['LBL_EMAIL_MARKETING_NOT_UNSCHEDULED'] = 'Email Marketing is not Un Scheduled cannot schedule';
$app_strings['LBL_INCORRECT_RECORD_ID'] = 'Incorrect record id';

$app_strings['LBL_TEST_ENTRIES_DELETED'] = 'Test Entries Deleted.';
$app_strings['LBL_UNABLE_TO_GET_ID'] = 'Unable to retrieve Email Marketing ID';
$app_strings['LBL_UNABLE_TO_DELETE_TEST_ENTRIES'] = 'Error Deleting Test Entries. See logs for more info';
$app_strings['LBL_SECTION_KEY_NOT_DEFINED'] = 'Section key not defined';
$app_strings['LBL_DOES_BOUNCE_EXIST'] = 'Does a Bounce Email exist?';
$app_strings['LBL_IS_OUTBOUND_CONNECTED'] = 'Is Outbound Email Connected?';
$app_strings['LBL_CAMPAIGN_SETTINGS'] = 'Тохиргоо';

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
$app_strings['LBL_INACTIVE'] = 'Идэвхигүй';
$app_strings['LBL_DISPLAYING_TEST_EMAIL_MARKETING_DATA'] = 'Charts and Subpanels currently displaying data generated from Test Emails.';
$app_strings['LBL_DASH_SYMBOL'] = '-';
$app_strings['LBL_FIELD_STORAGE_NOT_SET'] = 'File storage type not set for field. Unable to upload file.';
$app_strings['LBL_FIELD_STORAGE_INVALID_TYPE'] = 'File storage type is not valid for field. Unable to upload file.';
$app_strings['LBL_UPLOAD'] = 'Upload';
$app_strings['LBL_UPLOAD_FAILED'] = 'Upload failed, please try again later';
$app_strings['LBL_UPLOADING'] = 'Uploading';
$app_strings['LBL_UPLOAD_FROM_FILES'] = 'Upload from files';
$app_strings['LBL_ATTACH_DOCUMENTS'] = 'Баримт хавсаргах';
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

$app_strings['LBL_DRAFTS'] = 'Нооргууд';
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

<?php
/**
 * Конфигурация сайта «Ваш Подъёмник» (PHP-версия для shared-хостинга).
 *
 * Секреты и контакты можно переопределить переменными окружения
 * (SetEnv в .htaccess) — см. README.md.
 *
 * ВАЖНО О РЕКВИЗИТАХ. Поля COMPANY_LEGAL_NAME / COMPANY_INN / COMPANY_OGRNIP
 * заполняются ТОЛЬКО реальными данными из ЕГРИП. Пока значения пусты, сайт
 * не публикует ИНН/ОГРНИП и показывает на /requisites, что сведения о
 * государственной регистрации предоставляются по запросу: выдуманные или
 * неверные реквизиты хуже, чем их отсутствие (ст. 5 ч. 3 ФЗ «О рекламе»,
 * ст. 10 Закона «О защите прав потребителей»). После получения выписки
 * ЕГРИП задайте значения здесь или через SetEnv.
 */

declare(strict_types=1);

define('SITE_URL', rtrim(getenv('SITE_URL') ?: 'https://vashpodemnik61.ru', '/'));
define('SITE_NAME', 'Ваш Подъёмник');
define('SITE_BUILD_DATE', '2026-12-09');

define('CONTACT_EMAIL', getenv('CONTACT_EMAIL') ?: 'info@vashpodemnik61.ru');
define('CONTACT_PHONE', getenv('CONTACT_PHONE') ?: '+7 (952) 603-57-85'); // реальный номер компании;
                                                          // пусто — блок телефона не выводится
define('CONTACT_PHONE_2', getenv('CONTACT_PHONE_2') ?: '+7 (951) 827-00-24'); // второй номер компании;
                                                          // показывается рядом с основным (см. contact_phones() в lib/seo.php);
                                                          // пусто — второй номер не выводится
define('CONTACT_HOURS', getenv('CONTACT_HOURS') ?: 'Пн–Пт 09:00–18:00, Сб 10:00–15:00');
                                                          // Схема (openingHours) строится автоматически, см. lib/seo.php::opening_hours_schema()

// Автор материалов (E-E-A-T): руководитель производства, ИП Терзиев Юрий
// Георгиевич (полное наименование и ОГРНИП — из ЕГРИП, см. ниже; основной вид
// деятельности по ЕГРИП — производство подъёмно-транспортного оборудования).
// Имя реального ответственного за производство, а не выдуманный автор.
// Задаётся через SetEnv CONTENT_AUTHOR_NAME.
define('CONTENT_AUTHOR_NAME', getenv('CONTENT_AUTHOR_NAME') ?: 'Терзиев Юрий Георгиевич');
define('CONTENT_AUTHOR_ROLE', getenv('CONTENT_AUTHOR_ROLE') ?: 'Руководитель производства грузовых подъёмников, индивидуальный предприниматель');
// Отдельный адрес для обращений по персональным данным (если не задан — CONTACT_EMAIL)
define('PRIVACY_EMAIL', getenv('PRIVACY_EMAIL') ?: CONTACT_EMAIL);
// ФИО лица, ответственного за организацию обработки ПД. Публикуется, только если задано.
// Ответственный — сам ИП (он же оператор); назначение оформляется приказом,
// шаблон — в docs/rkn-filing/. Если ответственным назначен другой человек,
// задайте его ФИО через SetEnv PRIVACY_OFFICER.
define('PRIVACY_OFFICER', getenv('PRIVACY_OFFICER') ?: 'Терзиев Юрий Георгиевич');
// Номер записи в реестре операторов Роскомнадзора (если оператор зарегистрирован).
define('RKN_REGISTRY_NUMBER', getenv('RKN_REGISTRY_NUMBER') ?: '');

// Мессенджер MAX (max.ru). Прямой ссылки «по номеру», как wa.me у WhatsApp, у MAX нет:
// ссылка на человека — это профиль вида https://max.ru/u/<код> (профиль → «Пригласить друзей»).
// Пока MAX_PROFILE_URL пуст, ссылка MAX ведёт на веб-версию мессенджера, а номер показывается текстом.
define('MAX_PROFILE_URL', getenv('MAX_PROFILE_URL') ?: '');
define('MAX_WEB_URL', 'https://max.ru/');

// Отображаемое название (бренд). Юридическое наименование — отдельно, только из ЕГРИП.
define('COMPANY_NAME', getenv('COMPANY_NAME') ?: '«Ваш Подъёмник»');
// Пример корректного значения: 'Индивидуальный предприниматель Иванов Иван Иванович'
define('COMPANY_LEGAL_NAME', getenv('COMPANY_LEGAL_NAME') ?: 'Индивидуальный предприниматель Терзиев Юрий Георгиевич');
// Для ИП: ИНН — 12 цифр, ОГРНИП — 15 цифр. Значения проверяются по контрольным суммам.
// ИНН из публичной выписки ЕГРИП (агрегаторы РБК Компании и ЗаЧестныйБизнес,
// сверка по ОГРНИП 325619600043065 и ФИО, контрольная сумма валидна, 09.12.2026).
define('COMPANY_INN', getenv('COMPANY_INN') ?: '616121120539');
define('COMPANY_OGRNIP', getenv('COMPANY_OGRNIP') ?: '325619600043065');
// Место нахождения (город/адрес из ЕГРИП). Полный адрес желательно указать полностью.
define('COMPANY_ADDRESS', getenv('COMPANY_ADDRESS') ?: 'г. Ростов-на-Дону, ул. Королёва, д. 1А, корп. 8');
define('COMPANY_CITY', getenv('COMPANY_CITY') ?: 'Ростов-на-Дону');
define('COMPANY_REGION', getenv('COMPANY_REGION') ?: 'Ростовская область');
define('COMPANY_POSTAL_CODE', getenv('COMPANY_POSTAL_CODE') ?: ''); // почтовый индекс из ЕГРИП, напр. '344000'
// Геокоординаты производства (для schema geo). Заполняются ТОЧНЫМИ координатами
// по адресу из ЕГРИП (через Яндекс.Карты/2ГИС). Пусто — geo не публикуется:
// координаты центра города zamiast адреса публиковать нельзя.
define('COMPANY_GEO_LAT', getenv('COMPANY_GEO_LAT') ?: '');
define('COMPANY_GEO_LON', getenv('COMPANY_GEO_LON') ?: '');

// Профили компании на картах/справочниках (для sameAs и ссылок в футере).
// Только РЕАЛЬНЫЕ URL созданных и подтверждённых карточек — выдуманные ссылки
// хуже, чем их отсутствие. Когда владелец создаст карточки в Яндекс Бизнесе и
// 2ГИС, сюда вписываются прямые URL профилей (или SetEnv), и сайт сам подставит
// их в футер, блок отзывов и sameAs в schema.org.
define('PROFILE_2GIS_URL', getenv('PROFILE_2GIS_URL') ?: '');
define('PROFILE_YANDEX_MAPS_URL', getenv('PROFILE_YANDEX_MAPS_URL') ?: '');
define('PROFILE_GOOGLE_BUSINESS_URL', getenv('PROFILE_GOOGLE_BUSINESS_URL') ?: '');
// Страница продавца «ВашПодъемник61» на Авито (рейтинг 5,0, 23 отзыва на 09.12.2026).
// Источник публикуемых на сайте текстов отзывов — см. lib/reviews.php.
define('AVITO_PROFILE_URL', getenv('AVITO_PROFILE_URL') ?: 'https://www.avito.ru/brands/i110148647/all?sellerId=6cd3af7c9f3e5087e36eac1968f375ad');

// Поисковые ссылки на карты по названию и адресу компании. Используются как
// запасной вариант, пока прямые URL профилей (выше) не заданы: ведут на
// результаты поиска по компании, а не на выдуманную карточку с чужим ID.
define('MAPS_SEARCH_YANDEX_URL', 'https://yandex.ru/maps/?text=%D0%92%D0%B0%D1%88%20%D0%9F%D0%BE%D0%B4%D1%8A%D1%91%D0%BC%D0%BD%D0%B8%D0%BA%2C%20%D0%A0%D0%BE%D1%81%D1%82%D0%BE%D0%B2-%D0%BD%D0%B0-%D0%94%D0%BE%D0%BD%D1%83');
define('MAPS_SEARCH_2GIS_URL', 'https://2gis.ru/rostov/search/%D0%92%D0%B0%D1%88%20%D0%9F%D0%BE%D0%B4%D1%8A%D1%91%D0%BC%D0%BD%D0%B8%D0%BA');
define('MAPS_SEARCH_GOOGLE_URL', 'https://www.google.com/maps/search/?api=1&query=%D0%92%D0%B0%D1%88+%D0%9F%D0%BE%D0%B4%D1%8A%D1%91%D0%BC%D0%BD%D0%B8%D0%BA+%D0%A0%D0%BE%D1%81%D1%82%D0%BE%D0%B2-%D0%BD%D0%B0-%D0%94%D0%BE%D0%BD%D1%83');

// Хостинг-провайдер (обработчик ПД по поручению оператора). Серверы должны быть в РФ.
// Фактический хостинг сайта — REG.RU (подтверждено по DNS: server160.hosting.reg.ru,
// г. Москва). Перед подачей уведомления сверьте полное юридическое наименование
// и адрес ЦОД с договором в панели REG.RU (см. docs/rkn-filing/).
define('HOSTING_PROVIDER', getenv('HOSTING_PROVIDER') ?: 'ООО «Рег.ру» (хостинг REG.RU), серверы которого расположены на территории Российской Федерации (г. Москва)');

// Сроки хранения (месяцы). Заявки старше срока удаляются автоматически в админке.
define('SUBMISSION_RETENTION_MONTHS', (int) (getenv('SUBMISSION_RETENTION_MONTHS') ?: 12));
define('CONSENT_EVENT_RETENTION_MONTHS', 36);

// Версии юридических документов. Меняются при каждой правке текста; версия
// сохраняется вместе с фактом согласия (доказательство согласия — ч. 3 ст. 9 152-ФЗ).
define('PRIVACY_VERSION', '2026.11-1');
define('TERMS_VERSION', '2026.11-1');
define('CONSENT_VERSION', '2026.11-1');
define('MARKETING_CONSENT_VERSION', '2026.11-1');
define('COOKIE_POLICY_VERSION', '2026.11-1');
define('OFFER_VERSION', '2026.11-1');

// Имя cookie с настройками согласия на cookie (JSON, см. lib/consent.php).
define('COOKIE_CONSENT_NAME', 'vp_consent');
// Устаревший cookie прежнего баннера: читается только для миграции.
define('COOKIE_LEGACY_NAME', 'vashpodemnik61_cookie_ok');

define('DATA_DIR', __DIR__ . '/data');
define('UPLOADS_DIR', __DIR__ . '/uploads');
define('WORKS_DIR', __DIR__ . '/works');
define('ARTICLES_DIR', __DIR__ . '/lib/articles');

// Верификация поисковиков (мета-теги в <head> появятся, только если заданы)
define('YANDEX_VERIFICATION', getenv('YANDEX_VERIFICATION') ?: '4b931ebc5feefeb9');
define('GOOGLE_VERIFICATION', getenv('GOOGLE_VERIFICATION') ?: '');

// Счётчик Яндекс.Метрики (если пусто — ничего не выводится). Загружается только
// после согласия на аналитические cookie. Google Analytics намеренно не поддерживается:
// передача данных в США требует уведомления РКН о трансграничной передаче (ст. 12 152-ФЗ)
// и несовместима с требованием локализации (ч. 5 ст. 18 152-ФЗ).
define('YANDEX_METRIKA_ID', getenv('YANDEX_METRIKA_ID') ?: (getenv('NEXT_PUBLIC_YM_ID') ?: ''));

// SERVER_NAME для ссылок в письмах/логах не используется — не добавляйте сюда секреты.
define('DB_PATH', DATA_DIR . '/site.sqlite');

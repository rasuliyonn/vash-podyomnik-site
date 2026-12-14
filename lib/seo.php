<?php
/**
 * SEO/JSON-LD helpers.
 * Все функции возвращают строки, безопасные для вывода (или чистые JSON-LD).
 */

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/company.php';

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Все публикуемые телефоны компании: основной (CONTACT_PHONE) и второй
 * (CONTACT_PHONE_2) — без пустых значений и дублей (дубль определяется
 * по цифрам номера, чтобы один номер в разной записи не показывался дважды).
 * @return string[]
 */
function contact_phones(): array
{
    $phones = [];
    $seen = [];
    $candidates = [CONTACT_PHONE, defined('CONTACT_PHONE_2') ? (string) CONTACT_PHONE_2 : ''];
    foreach ($candidates as $phone) {
        $phone = trim($phone);
        $key = preg_replace('/\D/', '', $phone) ?? '';
        if ($phone === '' || $key === '' || isset($seen[$key])) {
            continue;
        }
        $seen[$key] = true;
        $phones[] = $phone;
    }
    return $phones;
}

/** Телефоны одной строкой для текстов и meta-описаний: «+7 …, +7 …». */
function contact_phones_text(string $sep = ', '): string
{
    return implode($sep, contact_phones());
}

/** Абсолютный URL из относительного пути. */
function abs_url(string $path): string
{
    if ($path === '/' || $path === '') {
        return SITE_URL . '/';
    }
    return SITE_URL . '/' . ltrim($path, '/');
}

/** Сокращение до $max символов по границе слова (для meta description). */
function meta_truncate(string $s, int $max = 160): string
{
    if (mb_strlen($s) <= $max) {
        return $s;
    }
    $cut = mb_substr($s, 0, $max);
    $pos = mb_strrpos($cut, ' ');
    if ($pos !== false && $pos >= (int) ($max * 0.6)) {
        $cut = mb_substr($cut, 0, $pos);
    }
    return rtrim($cut, " \t\n\r\0\x0B,;.—–-«»()\"'") . '…';
}

/**
 * Часы работы CONTACT_HOURS → формат schema.org openingHours (Mo-Fr 08:00-18:00).
 * Поддерживает русские записи («Пн–Пт 08:00–18:00, Сб 09:00–15:00»,
 * «Ежедневно 09:00–20:00») и уже готовые английские. Пусто/не распозналось — [].
 */
function opening_hours_schema(string $raw): array
{
    $raw = trim($raw);
    if ($raw === '') {
        return [];
    }
    $dayMap = [
        'Пн' => 'Mo', 'Вт' => 'Tu', 'Ср' => 'We', 'Чт' => 'Th', 'Пт' => 'Fr', 'Сб' => 'Sa', 'Вс' => 'Su',
        'Mo' => 'Mo', 'Tu' => 'Tu', 'We' => 'We', 'Th' => 'Th', 'Fr' => 'Fr', 'Sa' => 'Sa', 'Su' => 'Su',
        'Понедельник' => 'Mo', 'Вторник' => 'Tu', 'Среда' => 'We', 'Четверг' => 'Th',
        'Пятница' => 'Fr', 'Суббота' => 'Sa', 'Воскресенье' => 'Su',
    ];
    $normalize = static function (string $s) use ($dayMap): string {
        $s = trim(str_replace(['–', '—'], '-', $s));
        foreach ($dayMap as $ru => $en) {
            $s = (string) preg_replace('/\b' . preg_quote($ru, '/') . '\b/u', $en, $s);
        }
        $s = (string) preg_replace('/Ежедневно/iu', 'Mo-Su', $s);
        $s = (string) preg_replace('/\s+/', ' ', $s);
        return $s;
    };
    $out = [];
    foreach (explode(',', $raw) as $part) {
        $part = $normalize($part);
        if ($part !== '' && preg_match('/^(Mo|Tu|We|Th|Fr|Sa|Su)(?:\s*-\s*(Mo|Tu|We|Th|Fr|Sa|Su))?\s+(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})$/', $part, $m)) {
            $out[] = $m[1] . (!empty($m[2]) ? '-' . $m[2] : '') . ' ' . $m[3] . '-' . $m[4];
        }
    }
    return $out;
}

/** Дата ISO (2026-11-26) → русское отображение («26 ноября 2026»). */
function format_date_ru(string $iso): string
{
    $months = ['', 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})/', trim($iso), $m)) {
        return $iso;
    }
    $month = (int) $m[2];
    return ltrim($m[3], '0') . ' ' . ($months[$month] ?? '') . ' ' . $m[1];
}

/** Автор материалов как Person (E-E-A-T): имя + роль + связь с организацией. */
function author_person(): array
{
    return [
        '@type' => 'Person',
        '@id' => SITE_URL . '/#author',
        'name' => CONTENT_AUTHOR_NAME,
        'jobTitle' => CONTENT_AUTHOR_ROLE,
        'url' => SITE_URL . '/o-kompanii#ekspert',
        'worksFor' => ['@id' => SITE_URL . '/#organization'],
    ];
}

/** Organization + LocalBusiness (единый граф сущности бренда). */
function organization_jsonld(): array
{
    $org = [
        '@type' => ['Organization', 'LocalBusiness'],
        '@id' => SITE_URL . '/#organization',
        'name' => SITE_NAME,
        'legalName' => COMPANY_LEGAL_NAME !== '' ? COMPANY_LEGAL_NAME : SITE_NAME,
        'url' => SITE_URL . '/',
        'logo' => [
            '@type' => 'ImageObject',
            'url' => abs_url('/assets/apple-touch-icon.png'), // растр 180×180 (Google не индексирует SVG-логотипы надёжно)
            'width' => 180,
            'height' => 180,
        ],
        'image' => abs_url('/assets/og-cover.png'),
        'email' => CONTACT_EMAIL,
        'founder' => author_person(),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => COMPANY_CITY,
            'addressRegion' => COMPANY_REGION,
            'addressCountry' => 'RU',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'contactType' => 'sales',
            'email' => CONTACT_EMAIL,
            'areaServed' => 'RU',
            'availableLanguage' => ['Russian'],
        ],
        'areaServed' => [
            '@type' => 'Country',
            'name' => 'Россия',
        ],
        'knowsAbout' => [
            'грузовые подъёмники',
            'мачтовые подъёмники',
            'шахтные подъёмники',
            'консольные подъёмники',
        ],
    ];
    // Улица добавляется только если в адресе указано что-то кроме города:
    // дублировать «г. Ростов-на-Дону» в streetAddress и addressLocality нельзя.
    $address = trim((string) COMPANY_ADDRESS);
    if ($address !== '' && mb_stripos($address, COMPANY_CITY) === false) {
        $org['address']['streetAddress'] = $address;
    }
    if (defined('COMPANY_POSTAL_CODE') && trim((string) COMPANY_POSTAL_CODE) !== '') {
        $org['address']['postalCode'] = trim((string) COMPANY_POSTAL_CODE);
    }
    // Геокоординаты — только точные (из профиля на картах), центр города не подставляем.
    if (defined('COMPANY_GEO_LAT') && defined('COMPANY_GEO_LON')) {
        $lat = trim((string) COMPANY_GEO_LAT);
        $lon = trim((string) COMPANY_GEO_LON);
        if ($lat !== '' && $lon !== '' && is_numeric($lat) && is_numeric($lon)
            && (float) $lat >= -90 && (float) $lat <= 90
            && (float) $lon >= -180 && (float) $lon <= 180) {
            $org['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => (float) $lat, 'longitude' => (float) $lon];
        }
    }
    // ИНН публикуется только после проверки формата и контрольной суммы.
    if (company_inn_value() !== '') {
        $org['taxID'] = company_inn_value();
    }
    $phones = contact_phones();
    if ($phones !== []) {
        $org['telephone'] = count($phones) === 1 ? $phones[0] : $phones;
        $contactPoints = [];
        foreach ($phones as $phone) {
            $point = $org['contactPoint'];
            $point['telephone'] = $phone;
            $contactPoints[] = $point;
        }
        $org['contactPoint'] = count($contactPoints) === 1 ? $contactPoints[0] : $contactPoints;
    }
    // sameAs: только реально созданные профили (URL с http(s)://). Общую
    // MAX_WEB_URL сюда не добавляем — это не профиль компании.
    $sameAs = [];
    foreach (['MAX_PROFILE_URL', 'PROFILE_2GIS_URL', 'PROFILE_YANDEX_MAPS_URL', 'PROFILE_GOOGLE_BUSINESS_URL'] as $const) {
        if (defined($const)) {
            $url = trim((string) constant($const));
            if ($url !== '' && (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'))) {
                $sameAs[] = $url;
            }
        }
    }
    if ($sameAs !== []) {
        $org['sameAs'] = array_values(array_unique($sameAs));
    }
    $openingHours = opening_hours_schema((string) CONTACT_HOURS);
    if ($openingHours !== []) {
        $org['openingHours'] = $openingHours;
    }

    return ['@context' => 'https://schema.org', '@graph' => [$org]];
}

function website_jsonld(): array
{
    return [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => SITE_URL . '/#website',
        'url' => SITE_URL . '/',
        'name' => SITE_NAME,
        'inLanguage' => 'ru',
        'publisher' => ['@id' => SITE_URL . '/#organization'],
    ];
}

/** Хлебные крошки: [['name' => ..., 'path' => ...], ...] */
function breadcrumb_jsonld(array $crumbs): array
{
    $items = [];
    foreach ($crumbs as $i => $crumb) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $crumb['name'],
            'item' => abs_url($crumb['path']),
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $items,
    ];
}

function itemlist_jsonld(string $name, array $urls): array
{
    $items = [];
    $position = 0;
    foreach ($urls as $url) {
        $position++;
        $items[] = ['@type' => 'ListItem', 'position' => $position, 'url' => abs_url($url)];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => $name,
        'itemListElement' => $items,
    ];
}

function service_jsonld(string $name, string $description, string $path, ?array $areaServed = null, ?array $dates = null): array
{
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'serviceType' => $name,
        'name' => $name,
        'description' => $description,
        'url' => abs_url($path),
        'provider' => ['@id' => SITE_URL . '/#organization'],
        'author' => author_person(),
        'areaServed' => $areaServed ?? ['@type' => 'Country', 'name' => 'Россия'],
    ];
    if (!empty($dates['date'])) {
        $data['datePublished'] = $dates['date'];
    }
    if (!empty($dates['dateModified'])) {
        $data['dateModified'] = $dates['dateModified'];
    }
    return $data;
}

/** Число слов в тексте (unicode-aware, для Article wordCount). */
function word_count_ru(string $html): int
{
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);
    return is_array($words) ? count($words) : 0;
}

function article_jsonld(array $article): array
{
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'mainEntityOfPage' => abs_url('/blog/' . $article['slug']),
        'headline' => $article['title'],
        'description' => $article['description'],
        'datePublished' => $article['date'],
        'dateModified' => $article['updated'] ?? $article['dateModified'] ?? $article['date'],
        'inLanguage' => 'ru',
        'image' => [
            '@type' => 'ImageObject',
            'url' => abs_url('/assets/og-cover.png'),
            'width' => 1200,
            'height' => 630,
        ],
        'author' => author_person(),
        'publisher' => ['@id' => SITE_URL . '/#organization'],
        'articleSection' => $article['category'] ?? 'Гайды',
    ];
    if (!empty($article['body'])) {
        $data['wordCount'] = word_count_ru((string) $article['body']);
    }
    return $data;
}

/** FAQPage из плоского списка [['q'=>..., 'a'=>...], ...] */
function faq_jsonld(array $items): array
{
    $entities = [];
    foreach ($items as $item) {
        $entities[] = [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $entities,
    ];
}

function jsonld_script(array $data): string
{
    return '<script type="application/ld+json">' .
        json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) .
        '</script>' . "\n";
}

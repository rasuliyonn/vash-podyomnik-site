<?php
/**
 * Общий каркас страниц: <head>, шапка, футер, аналитика, cookie.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/company.php';
require_once __DIR__ . '/consent.php';

function nav_links(): array
{
    return [
        ['href' => '/oborudovanie', 'label' => 'Оборудование'],
        ['href' => '/nashi-raboty', 'label' => 'Наши работы'],
        ['href' => '/voprosy', 'label' => 'Вопросы'],
        ['href' => '/blog', 'label' => 'Блог'],
        ['href' => '/kontakty', 'label' => 'Контакты'],
    ];
}

/** Текущий путь без query string (для форм и журнала согласий). */
function current_path(): string
{
    $path = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    return is_string($path) && $path !== '' ? $path : '/';
}

function logo_src(): string
{
    return '/assets/logo.svg';
}

/** href для tel: — из отображаемого телефона (+7 (952) 603-57-85 → +79526035785). */
function tel_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^+0-9]/', '', $phone);
}

/** Ссылки tel: по всем телефонам компании (contact_phones) через разделитель. */
function contact_phone_links_html(string $sep = ', '): string
{
    $links = [];
    foreach (contact_phones() as $phone) {
        $links[] = '<a href="' . e(tel_href($phone)) . '">' . e($phone) . '</a>';
    }
    return implode($sep, $links);
}

/**
 * Ссылка на мессенджер MAX. Прямой ссылки «по номеру» у MAX нет, поэтому без
 * MAX_PROFILE_URL ведём на веб-версию мессенджера (там контакт ищется по номеру).
 */
function max_href(): string
{
    return MAX_PROFILE_URL !== '' ? MAX_PROFILE_URL : MAX_WEB_URL;
}

/** Профили компании на картах/справочниках (ссылки для футера и sameAs). */
function profile_links(): array
{
    $out = [];
    if (defined('PROFILE_2GIS_URL') && trim((string) PROFILE_2GIS_URL) !== '') {
        $out[] = ['href' => trim((string) PROFILE_2GIS_URL), 'label' => '2ГИС'];
    }
    if (defined('PROFILE_YANDEX_MAPS_URL') && trim((string) PROFILE_YANDEX_MAPS_URL) !== '') {
        $out[] = ['href' => trim((string) PROFILE_YANDEX_MAPS_URL), 'label' => 'Яндекс.Карты'];
    }
    if (defined('PROFILE_GOOGLE_BUSINESS_URL') && trim((string) PROFILE_GOOGLE_BUSINESS_URL) !== '') {
        $out[] = ['href' => trim((string) PROFILE_GOOGLE_BUSINESS_URL), 'label' => 'Google Business'];
    }
    return $out;
}

/**
 * Ссылки компании на картах для футера, контактов и блока отзывов.
 * Сначала — реальные URL подтверждённых карточек (PROFILE_*_URL); пока
 * владелец их не задал, используются поисковые URL карт по названию и
 * адресу компании (MAPS_SEARCH_*_URL) — без выдуманных ID карточек.
 */
function company_map_links(): array
{
    $real = profile_links();
    if ($real !== []) {
        return $real;
    }
    $out = [];
    if (defined('MAPS_SEARCH_2GIS_URL') && MAPS_SEARCH_2GIS_URL !== '') {
        $out[] = ['href' => MAPS_SEARCH_2GIS_URL, 'label' => '2ГИС'];
    }
    if (defined('MAPS_SEARCH_YANDEX_URL') && MAPS_SEARCH_YANDEX_URL !== '') {
        $out[] = ['href' => MAPS_SEARCH_YANDEX_URL, 'label' => 'Яндекс.Карты'];
    }
    if (defined('MAPS_SEARCH_GOOGLE_URL') && MAPS_SEARCH_GOOGLE_URL !== '') {
        $out[] = ['href' => MAPS_SEARCH_GOOGLE_URL, 'label' => 'Google Карты'];
    }
    return $out;
}

/** Ссылка в футере без циклической ссылки на текущую страницу. */
function footer_link(string $href, string $label): string
{
    if ($href === current_path()) {
        return '<a aria-current="page">' . e($label) . '</a>';
    }
    return '<a href="' . e($href) . '">' . e($label) . '</a>';
}

/**
 * Блок «Эксперт и автор» (E-E-A-T): реальное ответственное лицо компании,
 * роль и подтверждённые сведения о производстве. Без выдуманных фото,
 * сертификатов и стажа: на странице «О компании» блок расширен фотографией
 * оборудования собственного производства.
 */
function author_block_html(bool $expanded = false): string
{
    $initials = '';
    foreach ((array) preg_split('/\s+/u', CONTENT_AUTHOR_NAME) as $word) {
        if ($word !== '') {
            $initials .= mb_strtoupper(mb_substr((string) $word, 0, 1));
        }
        if (mb_strlen($initials) >= 2) {
            break;
        }
    }
    $html = '<section class="author-block" id="ekspert" aria-labelledby="authorBlockTitle">'
        . '<div class="author-avatar" aria-hidden="true">' . e($initials) . '</div>'
        . '<div class="author-info">'
        . '<h2 class="author-block-title" id="authorBlockTitle">Эксперт и автор материалов</h2>'
        . '<p class="author-name">' . e(CONTENT_AUTHOR_NAME) . '</p>'
        . '<p class="author-role">' . e(CONTENT_AUTHOR_ROLE) . '</p>'
        . '<p>Производство компании находится в Ростове-на-Дону; основной вид деятельности по ЕГРИП — производство подъёмно-транспортного оборудования (ОКВЭД 28.22), государственная регистрация — с 25 февраля 2025 года. Подбирает параметры подъёмников под объект и отвечает за производство мачтовых, шахтных и консольных моделей; состав документов о соответствии для конкретной модели фиксируется в договоре.</p>';
    if ($expanded) {
        $html .= '<figure class="author-photo"><img src="/assets/equipment-shaftnye.webp" width="533" height="800" alt="Шахтный грузовой подъёмник собственного производства «Ваш Подъёмник»" loading="lazy"></figure>';
    } else {
        $html .= '<p><a class="text-link" href="/o-kompanii#ekspert">Подробнее об эксперте — на странице «О компании»</a></p>';
    }
    $html .= '</div></section>';
    return $html;
}

/**
 * Знак компании, встроенный SVG (прозрачный фон, для тёмного интерфейса).
 */
function brand_mark_svg(): void
{
    ?><svg class="brand-mark" viewBox="0 0 64 64" width="46" height="46" aria-hidden="true" focusable="false">
    <rect x="11" y="12" width="6" height="32" fill="#F4F4F2"/>
    <rect x="47" y="12" width="6" height="32" fill="#F4F4F2"/>
    <path d="M32 3 L19.5 20.5 H27.5 V44 H36.5 V20.5 H44.5 Z" fill="#F4F4F2"/>
    <rect x="6" y="49" width="52" height="9" fill="#D3191D"/>
  </svg><?php
}

function render_header(string $canonicalPath = ''): void
{
    $here = current_path();
    $isHome = $canonicalPath === '/' || $here === '/';
    ?>
<a class="skip-link" href="#top">Перейти к содержимому</a>
<header class="site-header">
  <?php if ($isHome): ?>
  <span class="brand" aria-current="page">
    <?php brand_mark_svg(); ?>
    <span>
      <b>ВАШ ПОДЪЁМНИК</b>
      <small>Ростов-на-Дону · вся Россия</small>
    </span>
  </span>
  <?php else: ?>
  <a class="brand" href="/">
    <?php brand_mark_svg(); ?>
    <span>
      <b>ВАШ ПОДЪЁМНИК</b>
      <small>Ростов-на-Дону · вся Россия</small>
    </span>
  </a>
  <?php endif; ?>
  <nav aria-label="Основная навигация">
    <?php foreach (nav_links() as $link): ?>
    <?php if ($link['href'] === $here): ?><a aria-current="page"><?= e($link['label']) ?></a><?php else: ?><a href="<?= e($link['href']) ?>"><?= e($link['label']) ?></a><?php endif; ?>
    <?php endforeach; ?>
  </nav>
  <div class="header-actions">
    <?php $headerPhones = contact_phones(); if ($headerPhones !== []): ?><span class="header-phones"><?php foreach ($headerPhones as $headerPhone): ?><a class="header-phone" href="<?= e(tel_href($headerPhone)) ?>"><?= e($headerPhone) ?></a><?php endforeach; ?></span><?php endif; ?>
    <?php if ($here === '/raschet'): ?><span class="header-cta" aria-current="page"><span class="header-cta-label"><span class="header-cta-long">Получить </span>расчёт</span><span class="header-cta-arrow" aria-hidden="true">↗</span></span><?php else: ?><a class="header-cta" href="/raschet"><span class="header-cta-label"><span class="header-cta-long">Получить </span>расчёт</span><span class="header-cta-arrow" aria-hidden="true">↗</span></a><?php endif; ?>
  </div>
</header>
<nav class="mobile-bottom-nav" aria-label="Мобильная навигация">
  <?php foreach (nav_links() as $link): ?>
  <?php if ($link['href'] === $here): ?><a aria-current="page"><?= e($link['label']) ?></a><?php else: ?><a href="<?= e($link['href']) ?>"><?= e($link['label']) ?></a><?php endif; ?>
  <?php endforeach; ?>
  <?php if ($here === '/raschet'): ?><span class="mobile-nav-cta" aria-current="page"><span><span class="nav-cta-long">Получить </span>расчёт</span></span><?php else: ?><a href="/raschet" class="mobile-nav-cta"><span><span class="nav-cta-long">Получить </span>расчёт</span></a><?php endif; ?>
</nav>
<?php
}

/** Список юридических документов (единый источник для футера и страниц). */
function legal_document_links(): array
{
    return [
        ['href' => '/privacy', 'label' => 'Политика обработки персональных данных'],
        ['href' => '/consent', 'label' => 'Согласие на обработку персональных данных'],
        ['href' => '/cookies', 'label' => 'Политика использования cookie'],
        ['href' => '/terms', 'label' => 'Пользовательское соглашение'],
        ['href' => '/offer', 'label' => 'Условия заказа, оплаты и возврата'],
        ['href' => '/marketing', 'label' => 'Согласие на рекламные сообщения'],
        ['href' => '/requisites', 'label' => 'Реквизиты и информация о продавце'],
        ['href' => '/otzyv-soglasiya', 'label' => 'Отозвать согласие / обращение по ПД'],
    ];
}

function render_footer(): void
{
    ?>
<footer>
  <div class="footer-main">
    <div>
      <div class="brand footer-brand">
        <?php brand_mark_svg(); ?>
        <span>
          <b>ВАШ ПОДЪЁМНИК</b>
          <small>Производство грузовых подъёмников</small>
        </span>
      </div>
      <h2>Поднимем вашу задачу<br><em>на нужный уровень</em></h2>
    </div>
    <div class="footer-action">
      <p>Расскажите о задаче и уточните возможность расчёта для вашего объекта.</p>
      <?php if (current_path() === '/raschet'): ?><span class="primary-button" aria-current="page">Рассчитать стоимость<span aria-hidden="true">↗</span></span><?php else: ?><a class="primary-button" href="/raschet">Рассчитать стоимость<span aria-hidden="true">↗</span></a><?php endif; ?>
    </div>
  </div>
  <div class="footer-cols">
    <div>
      <h3>Оборудование</h3>
      <?= footer_link('/oborudovanie', 'Каталог оборудования') ?>
      <?= footer_link('/gruzovye-podemniki-po-proektu', 'По индивидуальному проекту') ?>
      <?= footer_link('/equipment/mastovye', 'Мачтовые подъёмники') ?>
      <?= footer_link('/equipment/shaftnye', 'Шахтные подъёмники') ?>
      <?= footer_link('/equipment/konsolnye', 'Консольные подъёмники') ?>
    </div>
    <div>
      <h3>Компания</h3>
      <?= footer_link('/o-kompanii', 'О компании') ?>
      <?= footer_link('/montazh-gruzovogo-podemnika', 'Монтаж подъёмников') ?>
      <?= footer_link('/rostov-na-donu', 'Подъёмники в Ростове-на-Дону') ?>
      <?= footer_link('/nashi-raboty', 'Наши работы') ?>
      <?= footer_link('/voprosy', 'Вопросы и ответы') ?>
      <?= footer_link('/blog', 'Блог') ?>
      <?= footer_link('/top-articles', 'Топ статей') ?>
      <?= footer_link('/raschet', 'Расчёт стоимости') ?>
      <?= footer_link('/kontakty', 'Контакты') ?>
    </div>
    <div>
      <h3>Документы</h3>
      <?php foreach (legal_document_links() as $doc): ?>
      <?= footer_link($doc['href'], $doc['label']) ?>
      <?php endforeach; ?>
    </div>
    <div>
      <h3>Производитель</h3>
      <p class="footer-nap">
        <?= company_requisites_html(true) ?>
        <?php foreach (contact_phones() as $footerPhone): ?><br><a href="<?= e(tel_href($footerPhone)) ?>"><?= e($footerPhone) ?></a><?php endforeach; ?>
        <?php if (MAX_PROFILE_URL !== ''): ?><br><a href="<?= e(MAX_PROFILE_URL) ?>" rel="noopener noreferrer">Мессенджер MAX</a><?php endif; ?>
        <?php if (CONTACT_HOURS !== ''): ?><br><?= e(CONTACT_HOURS) ?><?php endif; ?>
        <br><a href="<?= e('mailto:' . CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>
        <?php $mapLinks = company_map_links(); if ($mapLinks !== []): ?><br>Компания на картах: <?php foreach ($mapLinks as $mi => $mapLink): ?><?= $mi > 0 ? ' · ' : '' ?><a href="<?= e($mapLink['href']) ?>" rel="noopener noreferrer"><?= e($mapLink['label']) ?></a><?php endforeach; ?><?php if (current_path() !== '/kontakty'): ?> · <a href="/kontakty#reviews">Отзывы</a><?php endif; ?><?php endif; ?>
      </p>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 · Ростов-на-Дону · Отправка по России по согласованию</span>
    <div class="footer-links">
      <?= footer_link('/privacy', 'Политика конфиденциальности') ?>
      <?= footer_link('/terms', 'Пользовательское соглашение') ?>
      <?= footer_link('/cookies', 'Cookie') ?>
      <button type="button" class="footer-cookie-settings" id="cookieSettingsOpen">Настройки cookie</button>
      <?= footer_link('/', 'НА ГЛАВНУЮ ↑') ?>
    </div>
  </div>
</footer>
<?php
}

/**
 * Аналитика: только Яндекс.Метрика и только после согласия на аналитические cookie.
 * GA4/Google Tag не используются — данные не передаются за пределы РФ.
 */
function render_analytics(): void
{
    if (!consent_analytics_allowed()) {
        return;
    }
    $id = (int) YANDEX_METRIKA_ID;
    // webvisor отключён: запись ввода в формы — это персональные данные.
    echo '<script>(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})(window,document,"script","https://mc.yandex.ru/metrika/tag.js","ym");ym(' . $id . ',"init",{clickmap:true,trackLinks:true,accurateTrackBounce:true,anonymizeIP:true});</script>' . "\n";
    echo '<noscript><div><img src="https://mc.yandex.ru/watch/' . $id . '" style="position:absolute;left:-9999px" alt=""></div></noscript>' . "\n";
}

/**
 * Баннер cookie с выбором категорий. Необязательные скрипты не загружаются
 * до сохранения согласия; выбор можно изменить кнопкой в футере.
 */
function render_cookie_banner(): void
{
    $state = consent_state();
    $hidden = $state['set'] ? ' hidden' : '';
    $ymId = YANDEX_METRIKA_ID !== '' ? (string) (int) YANDEX_METRIKA_ID : '';
    ?>
    <div class="cookie-notice" id="cookieNotice" role="dialog" aria-modal="false" aria-labelledby="cookieNoticeTitle" aria-describedby="cookieNoticeText" data-analytics="<?= $state['analytics'] ? '1' : '0' ?>" data-ym-id="<?= e($ymId) ?>"<?= $hidden ?>>
      <div class="cookie-notice-body">
        <p class="cookie-notice-title" id="cookieNoticeTitle">Файлы cookie</p>
        <p id="cookieNoticeText">Необходимые файлы cookie обеспечивают работу сайта. Аналитические cookie (Яндекс.Метрика) помогают понять, как используется сайт, и включаются только с вашего согласия. Подробнее — в <?php if (current_path() === '/cookies'): ?>Политике использования cookie (вы открыли её на этой странице).<?php else: ?><a href="/cookies">Политике использования cookie</a><?php endif; ?>.</p>
        <div class="cookie-notice-settings" id="cookieNoticeSettings" hidden>
          <label class="cookie-option">
            <input type="checkbox" checked disabled>
            <span><b>Необходимые</b> — всегда включены: сохранение выбора cookie, защита форм и админки.</span>
          </label>
          <label class="cookie-option">
            <input type="checkbox" id="cookieOptAnalytics">
            <span><b>Аналитические</b> — Яндекс.Метрика: обезличенная статистика посещений.</span>
          </label>
        </div>
      </div>
      <div class="cookie-notice-actions">
        <button type="button" class="cookie-notice-accept" id="cookieNoticeAcceptAll">Принять все</button>
        <button type="button" class="cookie-notice-reject" id="cookieNoticeAcceptNecessary">Только необходимые</button>
        <button type="button" class="cookie-notice-settings-btn" id="cookieNoticeSettingsToggle" aria-expanded="false">Настроить</button>
        <button type="button" class="cookie-notice-accept" id="cookieNoticeSave" hidden>Сохранить выбор</button>
        <?php if (current_path() !== '/cookies'): ?><a class="cookie-notice-more" href="/cookies">Что это значит</a><?php endif; ?>
      </div>
      <noscript><p class="cookie-notice-noscript">Без JavaScript аналитика не загружается. Настройки cookie можно изменить, включив JavaScript.</p></noscript>
    </div>
    <?php
}

/**
 * Начало страницы.
 * @param string $title Заголовок страницы (без суффикса, он добавится)
 * @param string $description Мета-описание
 * @param string $canonicalPath Абсолютный путь (/blog/post) для canonical/OG
 * @param array  $options og_type ('website'|'article'), jsonld (array of arrays), noindex (bool), h1_class
 */
function page_start(string $title, string $description, string $canonicalPath, array $options = []): void
{
    $ogType = $options['og_type'] ?? 'website';
    $jsonld = $options['jsonld'] ?? [];
    $noindex = (bool) ($options['noindex'] ?? false);
    $fullTitle = $title === '' ? SITE_NAME : $title . ' — ' . SITE_NAME;
    $canonical = abs_url($canonicalPath);
    $ogImage = abs_url('/assets/og-cover.png');
    ?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if ($noindex): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<meta name="theme-color" content="#070909">
<link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/apple-touch-icon.png">
<link rel="preload" href="/assets/fonts/pt-sans-narrow-700-cyrillic.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/pt-sans-400-cyrillic.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/site.css?v=11">
<link rel="stylesheet" href="/assets/responsive.css?v=4">
<meta property="og:type" content="<?= e($ogType) ?>">
<meta property="og:locale" content="ru_RU">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($fullTitle) ?>">
<meta name="twitter:description" content="<?= e($description) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<?php if (YANDEX_VERIFICATION !== ''): ?><meta name="yandex-verification" content="<?= e(YANDEX_VERIFICATION) ?>"><?php endif; ?>
<?php if (GOOGLE_VERIFICATION !== ''): ?><meta name="google-site-verification" content="<?= e(GOOGLE_VERIFICATION) ?>"><?php endif; ?>
<link rel="alternate" type="application/rss+xml" title="Блог «Ваш Подъёмник»" href="<?= abs_url('/blog/rss.xml') ?>">
<link rel="llms-txt" href="<?= abs_url('/llms.txt') ?>">
<?php
    echo jsonld_script(organization_jsonld());
    echo jsonld_script(website_jsonld());
    foreach ($jsonld as $block) {
        echo jsonld_script($block);
    }
    ?>
</head>
<body>
<?php
    render_header($canonicalPath);
}

function page_end(): void
{
    render_footer();
    render_cookie_banner();
    echo '<script src="/assets/app.js?v=3" defer></script>' . "\n";
    echo '<script src="/assets/cookie-consent.js" defer></script>' . "\n";
    render_analytics();
    echo "</body>\n</html>\n";
}

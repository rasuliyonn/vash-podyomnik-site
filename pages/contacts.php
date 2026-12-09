<?php
/**
 * Контакты: /kontakty — реквизиты, адрес, embedded-форма заявки.
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/render.php';
require_once __DIR__ . '/../lib/reviews.php';

$jsonld = [
    breadcrumb_jsonld([
        ['name' => 'Главная', 'path' => '/'],
        ['name' => 'Контакты', 'path' => '/kontakty'],
    ]),
];

page_start(
    'Контакты в Ростове-на-Дону',
    'Контакты «Ваш Подъёмник»: телефон +7 (952) 603-57-85, мессенджер MAX, email info@vashpodemnik61.ru, производство в Ростове-на-Дону. Форма заявки на расчёт стоимости.',
    '/kontakty',
    ['jsonld' => $jsonld]
);
?>
<main id="top">
  <div class="page-slim" style="padding-bottom: 0">
    <nav class="breadcrumb" aria-label="Хлебные крошки">
      <a href="/">Главная</a><span aria-hidden="true">›</span><span aria-current="page">Контакты</span>
    </nav>

    <h1>Контакты <em>«Ваш Подъёмник»</em></h1>
    <p class="blog-lead">Оставьте заявку и укажите известные параметры объекта. Детали и возможность подготовки расчёта уточняются отдельно. Производство находится в Ростове-на-Дону; отправка по России или поставка с монтажом под ключ согласуются для заказа.</p>

    <div class="contact-rows">
      <div class="contact-row">
        <small>Адрес производства</small>
        <span><?= e(COMPANY_ADDRESS) ?></span>
      </div>
      <div class="contact-row">
        <small>Email</small>
        <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>
      </div>
      <?php if (CONTACT_PHONE !== ''): ?>
      <div class="contact-row">
        <small>Телефон</small>
        <a href="<?= e(tel_href(CONTACT_PHONE)) ?>"><?= e(CONTACT_PHONE) ?></a>
      </div>
      <?php endif; ?>
      <?php if (CONTACT_PHONE !== '' || MAX_PROFILE_URL !== ''): ?>
      <div class="contact-row">
        <small>Мессенджер MAX</small>
        <a href="<?= e(max_href()) ?>" rel="noopener"><?= e(CONTACT_PHONE !== '' ? CONTACT_PHONE : 'Написать в MAX') ?></a>
      </div>
      <?php endif; ?>
      <?php if (CONTACT_HOURS !== ''): ?>
      <div class="contact-row">
        <small>Часы работы</small>
        <span><?= e(CONTACT_HOURS) ?></span>
      </div>
      <?php endif; ?>
      <div class="contact-row">
        <small>Реквизиты</small>
        <span><?= company_requisites_html(false) ?><br><a href="/requisites">Подробнее о продавце</a></span>
      </div>
    </div>

    <?php /* Отзывы: публикуются только реальные тексты с карточек компании на
        картах — выдуманные отзывы сокращают доверие и нарушают требования к
        достоверности рекламы. Когда владелец задаст прямые URL карточек
        (PROFILE_YANDEX_MAPS_URL / PROFILE_2GIS_URL), ссылки поведут сразу на
        отзывы; пока используются поисковые URL по названию компании. */ ?>
    <?php $mapLinks = company_map_links(); if ($mapLinks !== []): ?>
    <section class="reviews-block" id="reviews" aria-labelledby="reviewsTitle">
      <h2 id="reviewsTitle">Отзывы о компании</h2>
      <p>На Авито у продавца «ВашПодъемник61» — рейтинг 5,0 из 5 по 23 отзывам. Ниже — отзывы о производстве, установке и консультациях по подъёмникам с этой страницы; тексты приведены без изменений, как опубликованы на Авито. Отзывы также можно оставить на карточках компании на Яндекс.Картах и в 2ГИС — там же адрес производства. Если вы уже заказывали у нас подъёмник, будем признательны за отзыв: он помогает другим заказчикам выбрать подрядчика.</p>
      <div class="reviews-list">
        <?php foreach (company_reviews() as $review): ?>
        <figure class="review-card">
          <?php if (!empty($review['score'])): ?><p class="review-stars"><span aria-hidden="true"><?= str_repeat('★', (int) $review['score']) ?><?= str_repeat('☆', 5 - (int) $review['score']) ?></span><span class="visually-hidden">Оценка автора: <?= (int) $review['score'] ?> из 5</span></p><?php endif; ?>
          <blockquote>«<?= e($review['text']) ?>»</blockquote>
          <figcaption><b><?= e($review['author']) ?></b> · <?= e($review['date']) ?> · отзыв на Авито</figcaption>
        </figure>
        <?php endforeach; ?>
      </div>
      <div class="reviews-block-actions">
        <?php $avitoUrl = avito_profile_url(); if ($avitoUrl !== ''): ?>
        <a class="primary-button" href="<?= e($avitoUrl) ?>" rel="noopener noreferrer">Все отзывы на Авито<span aria-hidden="true"> ↗</span></a>
        <?php endif; ?>
        <?php foreach ($mapLinks as $mapLink): ?>
        <a class="primary-button dark" href="<?= e($mapLink['href']) ?>" rel="noopener noreferrer">Отзывы на <?= e($mapLink['label']) ?><span aria-hidden="true"> ↗</span></a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if (CONTACT_PHONE === ''): ?>
    <p class="prose-note" style="margin-top: 18px">Телефон на сайте пока не опубликован — быстрее всего ответим по email или через форму ниже. Если хотите, чтобы мы добавили телефон и часы работы, напишите нам на <?= e(CONTACT_EMAIL) ?>.</p>
    <?php endif; ?>
  </div>

  <?php require __DIR__ . '/partials/calculator.php'; ?>
</main>
<?php page_end(); ?>

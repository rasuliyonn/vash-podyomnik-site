<?php
/**
 * Главная страница.
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/render.php';
require_once __DIR__ . '/../lib/content.php';
require_once __DIR__ . '/../lib/equipment.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/blog.php';
require_once __DIR__ . '/../lib/works_images.php';
require_once __DIR__ . '/../lib/reviews.php';

$c = site_content();
$works = works_list();
$worksCount = count($works);
$topArticles = blog_top_articles();

$jsonld = [
    faq_jsonld($c['faq']['items']),
];

page_start(
    'Грузовые подъёмники в Ростове-на-Дону',
    'Мачтовые, шахтные и консольные подъёмники в Ростове-на-Дону. Отправка по России или поставка с монтажом под ключ по согласованию. Базовый ценовой ориентир — от 89 000 ₽; применимость цены и комплектация уточняются для конкретного заказа.',
    '/',
    ['jsonld' => $jsonld]
);
?>
<main id="top">

  <section class="hero" style="background-image: linear-gradient(90deg,rgba(5,7,7,.97) 0%,rgba(5,7,7,.9) 30%,rgba(5,7,7,.55) 55%,rgba(5,7,7,.12) 80%),linear-gradient(0deg,rgba(0,0,0,.42),rgba(0,0,0,.06)),url('/assets/hero-real.webp')">
    <div class="hero-copy">
      <div class="eyebrow"><?= e($c['hero']['eyebrow']) ?></div>
      <h1><?= e($c['hero']['h1']) ?> подъёмники<br><em><?= e($c['hero']['h1em']) ?></em></h1>
      <p class="hero-lead"><?= e($c['hero']['lead']) ?></p>
      <small class="hero-price-note">*Базовый ценовой ориентир от 89 000 ₽; применимость и комплектность уточняются для конкретного заказа.</small>
      <div class="hero-actions">
        <a class="primary-button" href="/raschet"><?= e($c['hero']['ctaPrimary']) ?><span aria-hidden="true">→</span></a>
        <a class="text-link" href="/oborudovanie"><?= e($c['hero']['ctaSecondary']) ?><span aria-hidden="true">↓</span></a>
      </div>
      <div class="hero-metrics" role="group" aria-label="Ключевые преимущества">
        <?php foreach ($c['hero']['metrics'] as $m): ?>
        <div>
          <strong><?= e($m['value']) ?></strong>
          <span style="white-space: pre-line"><?= e($m['label']) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="hero-visual" role="img" aria-label="Промышленное подъёмное оборудование">
      <div class="visual-label top">
        <p style="white-space: pre-line"><?= e($c['hero']['visualTop']) ?></p>
      </div>
      <div class="visual-label bottom">
        <p style="white-space: pre-line"><?= e($c['hero']['visualBottom']) ?></p>
        <span>↗</span>
      </div>
      <div class="capacity-card">
        <small><?= e($c['hero']['capacityLabel']) ?></small>
        <b><?= e($c['hero']['capacityValue']) ?></b>
        <i></i>
      </div>
    </div>
  </section>

  <section class="trust-strip" aria-label="Условия оборудования и заказа">
    <?php foreach ($c['trust_strip'] as $i => $item): ?>
    <?php if ($i > 0): ?><span>◆</span><?php endif; ?>
    <p><?= e($item) ?></p>
    <?php endforeach; ?>
  </section>

  <section class="section equipment" id="equipment">
    <div class="section-heading">
      <div>
        <p><?= e($c['equipment_section']['label']) ?></p>
      </div>
      <h2><em><?= e($c['equipment_section']['heading']) ?></em><br><?= e($c['equipment_section']['headingEm']) ?></h2>
    </div>

    <div class="equipment-grid">
      <?php foreach ($c['equipment_cards'] as $item): ?>
      <a class="equipment-card" href="/equipment/<?= e($item['slug']) ?>">
        <div class="card-top">
          <span aria-hidden="true">↗</span>
        </div>
        <?php if (is_file(__DIR__ . '/../assets/equipment-' . $item['slug'] . '.webp')): ?>
        <img src="/assets/equipment-<?= e($item['slug']) ?>.webp" alt="<?= e($item['title']) ?> — грузовой подъёмник производства «Ваш Подъёмник»" loading="lazy">
        <?php endif; ?>
        <h3><?= e($item['title']) ?></h3>
        <p><?= e($item['text']) ?></p>
        <div class="tags">
          <?php foreach ($item['tags'] as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="section-more-links">
      <a class="text-link" href="/oborudovanie">Каталог оборудования и сравнение типов<span aria-hidden="true"> →</span></a>
      <a class="text-link" href="/gruzovye-podemniki-po-proektu">Подъёмник по индивидуальному проекту<span aria-hidden="true"> →</span></a>
      <a class="text-link" href="/montazh-gruzovogo-podemnika">Монтаж под ключ<span aria-hidden="true"> →</span></a>
      <a class="text-link" href="/rostov-na-donu">Производство в Ростове-на-Дону<span aria-hidden="true"> →</span></a>
    </div>
  </section>

  <section class="object-section">
    <div class="object-image" role="img" aria-label="Реальный шахтный грузовой подъёмник в облицовке производственного здания">
      <div class="image-caption">
        <span><?= e($c['object_section']['location']) ?></span>
        <span><?= e($c['object_section']['productionLabel']) ?></span>
      </div>
    </div>
    <div class="object-copy">
      <p class="kicker"><?= e($c['object_section']['kicker']) ?></p>
      <h2><?= e($c['object_section']['heading']) ?></h2>
      <p class="object-lead"><?= e($c['object_section']['lead']) ?></p>
      <div class="object-list">
        <?php foreach ($c['object_section']['items'] as $i => $item): ?>
        <div>
          <span aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <p><?= e($item) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
      <a class="primary-button dark" href="/raschet"><?= e($c['object_section']['cta']) ?><span aria-hidden="true">→</span></a>
    </div>
  </section>

  <section class="section process" id="process">
    <div class="section-heading compact">
      <div>
        <p>КАК МЫ РАБОТАЕМ</p>
      </div>
      <h2><?= e($c['process']['headingMain']) ?><br><em><?= e($c['process']['headingEm']) ?></em></h2>
    </div>

    <div class="timeline">
      <?php foreach ($c['process']['steps'] as $step): ?>
      <article>
        <div class="timeline-dot"></div>
        <h3><?= e($step['title']) ?></h3>
        <p><?= e($step['text']) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section works" id="works">
    <div class="works-heading">
      <div class="works-heading-left">
        <p>ПОРТФОЛИО</p>
        <h2>Наши <em>работы</em></h2>
      </div>
      <div class="works-heading-right">
        <span class="works-count"><?= $worksCount ?></span>
        <span class="works-count-label">выполненных<br>объектов</span>
        <span class="works-scroll-hint">прокрутите →</span>
      </div>
    </div>
    <div class="works-gallery" data-gallery>
      <button class="works-arrow works-arrow-prev" type="button" aria-label="Назад" data-gallery-prev>
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M12.5 4L7 10L12.5 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
      <div class="works-strip" data-gallery-strip>
        <?php foreach ($works as $i => $work): ?>
        <button class="works-card" type="button" data-lightbox-index="<?= $i ?>" aria-label="Наша работа">
          <?= works_picture($work['url'], 'Выполненный объект' . ($work['caption'] !== '' ? ' — ' . $work['caption'] : ''), '(max-width: 700px) 60vw, 280px') ?>
        </button>
        <?php endforeach; ?>
      </div>
      <button class="works-arrow works-arrow-next" type="button" aria-label="Вперёд" data-gallery-next>
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M7.5 4L13 10L7.5 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
    </div>
    <div class="section-more">
      <a class="text-link" href="/nashi-raboty">Все работы и объекты<span aria-hidden="true"> →</span></a>
    </div>
  </section>

  <section class="guarantees" id="guarantees">
    <div class="guarantee-title">
      <p>ПОЧЕМУ НАМ ДОВЕРЯЮТ</p>
      <h2><?= e($c['guarantees']['heading']) ?><br><em><?= e($c['guarantees']['headingEm']) ?></em></h2>
    </div>
    <div class="guarantee-grid">
      <?php foreach ($c['guarantees']['items'] as $item): ?>
      <article>
        <h3><?= e($item['title']) ?></h3>
        <p><?= e($item['text']) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section reviews" id="reviews">
    <div class="section-heading compact">
      <div>
        <p>НЕЗАВИСИМЫЕ ПЛОЩАДКИ</p>
        <h2>Отзывы <em>о компании</em></h2>
      </div>
    </div>
    <p class="blog-lead" style="font-size: 16px; max-width: 760px">На Авито у продавца «ВашПодъемник61» — рейтинг 5,0 из 5 по 23 отзывам. Ниже — отзывы клиентов о производстве и установке подъёмников оттуда; переход по ссылкам ведёт на страницы с полными списками отзывов, адресом производства и формой своего отзыва после заказа.</p>
    <div class="reviews-list">
      <?php foreach (array_slice(company_reviews(), 0, 3) as $review): ?>
      <figure class="review-card">
        <?php if (!empty($review['score'])): ?><p class="review-stars"><span aria-hidden="true"><?= str_repeat('★', (int) $review['score']) ?><?= str_repeat('☆', 5 - (int) $review['score']) ?></span><span class="visually-hidden">Оценка автора: <?= (int) $review['score'] ?> из 5</span></p><?php endif; ?>
        <blockquote>«<?= e($review['text']) ?>»</blockquote>
        <figcaption><b><?= e($review['author']) ?></b> · <?= e($review['date']) ?> · отзыв на Авито</figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <div class="section-more-links">
      <?php if (avito_profile_url() !== ''): ?><a class="text-link" href="<?= e(avito_profile_url()) ?>" rel="noopener noreferrer">Все отзывы на Авито<span aria-hidden="true"> ↗</span></a><?php endif; ?>
      <a class="text-link" href="/kontakty#reviews">Отзывы о компании на сайте<span aria-hidden="true"> →</span></a>
      <?php $mapLinks = company_map_links(); if ($mapLinks !== []): ?><?php foreach ($mapLinks as $mapLink): ?><a class="text-link" href="<?= e($mapLink['href']) ?>" rel="noopener noreferrer">Отзывы в <?= e($mapLink['label']) === 'Яндекс.Карты' ? 'Яндекс.Картах' : e($mapLink['label']) ?><span aria-hidden="true"> ↗</span></a><?php endforeach; ?><?php endif; ?>
    </div>
  </section>

  <?php require __DIR__ . '/partials/calculator.php'; ?>

  <section class="faq-section">
    <div class="faq-heading">
      <p>ЧАСТЫЕ ВОПРОСЫ</p>
      <h2><?= e($c['faq']['heading']) ?></h2>
    </div>
    <div class="faq-list" data-faq>
      <?php foreach ($c['faq']['items'] as $i => $item): ?>
      <article<?= $i === 0 ? ' class="open"' : '' ?>>
        <h3 class="faq-q-title">
        <button type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
          <span aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <b><?= e($item['q']) ?></b>
          <i aria-hidden="true"><?= $i === 0 ? '−' : '+' ?></i>
        </button>
        </h3>
        <div class="faq-answer"><p><?= e($item['a']) ?></p></div>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="section-more">
      <a class="text-link" href="/voprosy">Все 28 вопросов и ответов<span aria-hidden="true"> →</span></a>
    </div>
  </section>

  <?php if ($topArticles): ?>
  <section class="top-articles" id="top-articles">
    <div class="top-articles-head">
      <h2 class="top-articles-heading">ТОП СТАТЕЙ</h2>
    </div>
    <div class="top-articles-grid">
      <?php foreach ($topArticles as $i => $a): ?>
      <a class="top-article" href="/blog/<?= e($a['slug']) ?>" aria-label="Топ статья: <?= e($a['title']) ?>">
        <span class="top-article-cat"><?= e($a['category'] ?? 'Гайды') ?></span>
        <b class="top-article-title"><?= e($a['title']) ?></b>
        <p class="top-article-lead"><?= e($a['description']) ?></p>
        <span class="top-article-meta"><?= e($a['date']) ?> · <?= (int) ($a['readMin'] ?? 8) ?> мин чтения</span>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="section-more">
      <a class="text-link" href="/blog">Полный список статей блога<span aria-hidden="true"> →</span></a>
    </div>
  </section>
  <?php endif; ?>

</main>
<?php page_end(); ?>

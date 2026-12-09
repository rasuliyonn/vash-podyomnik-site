<?php
/**
 * Вопросы и ответы: /voprosy — 28 вопросов, 7 групп, FAQPage JSON-LD.
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/render.php';
require_once __DIR__ . '/../lib/faq.php';

$groups = faq_groups();
$flat = faq_items();

$jsonld = [
    breadcrumb_jsonld([
        ['name' => 'Главная', 'path' => '/'],
        ['name' => 'Вопросы и ответы', 'path' => '/voprosy'],
    ]),
    faq_jsonld($flat),
];

page_start(
    'Вопросы и ответы о грузовых подъёмниках',
    'Ответы о цене, индивидуальных сроках и договоре, монтаже в действующее здание, документах, гарантии и доставке по России.',
    '/voprosy',
    ['jsonld' => $jsonld]
);
?>
<main class="faq-page" id="top">
  <nav class="breadcrumb" aria-label="Хлебные крошки">
    <a href="/">Главная</a><span aria-hidden="true">›</span><span aria-current="page">Вопросы и ответы</span>
  </nav>

  <h1>Вопросы и <em>ответы</em></h1>
  <p class="blog-lead">Собрали ответы на частые вопросы о заказе, документах, характеристиках, гарантии и обслуживании. Параметры и применимые требования уточняются для конкретной модели. Не нашли свой вопрос? <a href="/kontakty">Напишите нам</a>.</p>

  <?php foreach ($groups as $group): ?>
  <section class="faq-group">
    <h2><?= e($group['title']) ?></h2>
    <div class="faq-list" data-faq>
      <?php foreach ($group['items'] as $i => $item): ?>
      <article<?= $i === 0 ? ' class="open"' : '' ?>>
        <h3 class="faq-q-title">
        <button type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
          <b><?= e($item['q']) ?></b>
          <i aria-hidden="true"><?= $i === 0 ? '−' : '+' ?></i>
        </button>
        </h3>
        <div class="faq-answer"><p><?= e($item['a']) ?></p></div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endforeach; ?>

  <div class="section-more" style="margin-top: 40px">
    <a class="primary-button" href="/raschet">Получить расчёт<span aria-hidden="true"> →</span></a>
  </div>
</main>
<?php page_end(); ?>

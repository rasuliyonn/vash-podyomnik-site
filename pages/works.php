<?php
/**
 * Портфолио: /nashi-raboty
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/render.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/works_images.php';

$works = works_list();
$count = count($works);

$jsonld = [
    breadcrumb_jsonld([
        ['name' => 'Главная', 'path' => '/'],
        ['name' => 'Наши работы', 'path' => '/nashi-raboty'],
    ]),
    [
        '@context' => 'https://schema.org',
        '@type' => 'ImageGallery',
        'name' => 'Выполненные объекты «Ваш Подъёмник»',
        'image' => array_map(fn($w) => abs_url($w['url']), array_slice($works, 0, 50)),
    ],
];

page_start(
    'Наши работы — выполненные объекты по России',
    "Портфолио «Ваш Подъёмник»: фотографии объектов — склады, производства и другие площадки. Возможность и состав поставки с монтажом согласуются для конкретного заказа.",
    '/nashi-raboty',
    ['jsonld' => $jsonld]
);
?>
<main class="works-page" id="top">
  <nav class="breadcrumb" aria-label="Хлебные крошки">
    <a href="/">Главная</a><span aria-hidden="true">›</span><span aria-current="page">Наши работы</span>
  </nav>

  <h1>Наши <em>работы</em></h1>
  <p class="blog-lead"><?= $count ?> фотографий объектов компании. Каждый заказ и характеристики оборудования уточняются индивидуально по условиям объекта и проекту.</p>

  <div class="hero-metrics" style="margin: 30px 0 0" aria-label="Ключевые факты">
    <div><strong><?= $count ?></strong><span>объектов<br>сдано</span></div>
    <div><strong>индивидуально</strong><span>сроки<br>по договору</span></div>
    <div><strong>по РФ</strong><span>отправка или<br>монтаж по согласованию</span></div>
  </div>

  <div class="prose" style="max-width: none; font-size: 15px; margin-top: 28px">
    <p>На странице представлены фотографии объектов компании. Тип и характеристики оборудования для каждого заказа следует сверять с технической документацией конкретной модели.</p>
    <p>Решение для нового объекта определяется индивидуально по планировке, грузу, маршруту и условиям эксплуатации.</p>
    <p>Нужна информация для своего объекта? Оставьте заявку с описанием задачи; возможность установки, параметры оборудования и состав работ уточняются индивидуально. Нажмите на любое фото, чтобы увеличить его.</p>
  </div>

  <div class="works-grid" data-works-grid>
    <?php foreach ($works as $i => $work): ?>
    <button class="works-cell" type="button" data-lightbox-index="<?= $i ?>">
      <?= works_picture($work['url'], 'Фотография объекта ' . ($i + 1) . ($work['caption'] !== '' ? ' — ' . $work['caption'] : ''), '(max-width: 640px) 50vw, (max-width: 1000px) 33vw, 25vw', $i < 4) ?>
    </button>
    <?php endforeach; ?>
  </div>

  <div class="section-more" style="margin-top: 44px">
    <a class="primary-button" href="/raschet">Обсудить ваш объект<span aria-hidden="true"> →</span></a>
  </div>
</main>
<?php page_end(); ?>

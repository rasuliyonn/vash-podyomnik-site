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

  <div class="hero-metrics" role="group" style="margin: 30px 0 0" aria-label="Ключевые факты">
    <div><strong><?= $count ?></strong><span>объектов<br>сдано</span></div>
    <div><strong>индивидуально</strong><span>сроки<br>по договору</span></div>
    <div><strong>по РФ</strong><span>отправка или<br>монтаж по согласованию</span></div>
  </div>

  <div class="prose" style="max-width: none; font-size: 15px; margin-top: 28px">
    <p>На странице представлены фотографии объектов компании. Тип и характеристики оборудования для каждого заказа следует сверять с технической документацией конкретной модели.</p>
    <p>Решение для нового объекта определяется индивидуально по планировке, грузу, маршруту и условиям эксплуатации.</p>
    <p>Нужна информация для своего объекта? Оставьте заявку с описанием задачи; возможность установки, параметры оборудования и состав работ уточняются индивидуально. Нажмите на любое фото, чтобы увеличить его.</p>
    <p>В портфолио представлены подъёмники для разных типов объектов: складов и логистических центров, производственных цехов, торговых и административных зданий, ресторанов и кафе, а также частных домов и коттеджей. Для каждого объекта тип подъёмника — мачтовый, шахтный или консольный — подбирается по массе и габаритам груза, высоте подъёма, количеству остановок и условиям здания, а не из типового каталога.</p>
    <p>Фотографии показывают оборудование на реальных объектах заказчиков, в том числе открытые грузовые платформы без шахты, шахтные подъёмники в облицовке и малые сервисные модели для ресторанов и магазинов. Если на вашем объекте похожие условия — планировка, проём или маршрут груза, — можно прислать фото и параметры объекта: по ним инженер предварительно оценит тип конструкции и ограничения перед расчётом.</p>
  </div>

  <div class="works-grid" data-works-grid>
    <?php foreach ($works as $i => $work): ?>
    <button class="works-cell" type="button" data-lightbox-index="<?= $i ?>">
      <?= works_picture($work['url'], 'Фотография объекта ' . ($i + 1) . ($work['caption'] !== '' ? ' — ' . $work['caption'] : ''), '(max-width: 640px) 50vw, (max-width: 1000px) 33vw, 25vw', $i < 4) ?>
    </button>
    <?php endforeach; ?>
  </div>

  <?php $mapLinks = company_map_links(); if ($mapLinks !== []): ?>
    <p class="prose-note" style="max-width: none; font-size: 15px; margin-top: 32px">Отзывы заказчиков об изготовлении и монтаже подъёмников опубликованы на независимых площадках: <?php foreach ($mapLinks as $mapLink): ?><?php $platform = ['Яндекс.Карты' => 'на Яндекс.Картах', '2ГИС' => 'в 2ГИС', 'Google Карты' => 'на Google Картах', 'Google Business' => 'в Google Business'][$mapLink['label']] ?? ('на площадке «' . $mapLink['label'] . '»'); ?><a href="<?= e($mapLink['href']) ?>" rel="noopener noreferrer">отзывы <?= e($platform) ?></a> · <?php endforeach; ?>там же указаны адрес производства и режим работы компании.</p>
  <?php endif; ?>

  <div class="section-more" style="margin-top: 44px">
    <a class="primary-button" href="/raschet">Обсудить ваш объект<span aria-hidden="true"> →</span></a>
  </div>
</main>
<?php page_end(); ?>

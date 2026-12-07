<?php
/**
 * Каталог оборудования: /oborudovanie
 * Подтверждённые типы оборудования, сравнение и ссылки на карточки.
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/render.php';
require_once __DIR__ . '/../lib/content.php';
require_once __DIR__ . '/../lib/equipment.php';

$c = site_content();
$items = equipment_all();
$eq_urls = [];
foreach ($items as $slug => $item) {
    $eq_urls[] = '/equipment/' . $slug;
}

$jsonld = [
    breadcrumb_jsonld([
        ['name' => 'Главная', 'path' => '/'],
        ['name' => 'Оборудование', 'path' => '/oborudovanie'],
    ]),
    itemlist_jsonld('Оборудование производства «Ваш Подъёмник»', $eq_urls),
    service_jsonld('Производство грузовых подъёмников', 'Мачтовые, шахтные и консольные подъёмники. Отправка оборудования по России или поставка с монтажом согласуются для конкретного проекта.', '/oborudovanie'),
];

page_start(
    'Каталог мачтовых, шахтных и консольных подъёмников',
    'Изготовление мачтовых, шахтных и консольных грузовых подъёмников в Ростове-на-Дону. Отправка по России или поставка с монтажом под ключ согласуются для конкретного заказа; стоимость уточняется по параметрам модели и объекта.',
    '/oborudovanie',
    ['jsonld' => $jsonld]
);
?>
<main class="catalog-page" id="top">
  <nav class="breadcrumb" aria-label="Хлебные крошки">
    <a href="/">Главная</a><span aria-hidden="true">›</span><span aria-current="page">Оборудование</span>
  </nav>

  <h1>Каталог <em>оборудования</em></h1>
  <p class="blog-lead">Изготавливаем мачтовые, шахтные и консольные подъёмники. Базовый ценовой ориентир — от 89 000 ₽; применимость цены и комплектность уточняют для конкретного заказа. По России согласуются отправка оборудования или поставка с монтажом под ключ. Параметры оборудования и статус документов о соответствии необходимо проверить для конкретной модели до заказа.</p>

  <div class="equipment-grid" style="margin-top: 40px">
    <?php foreach ($c['equipment_cards'] as $card): ?>
    <a class="equipment-card" href="/equipment/<?= e($card['slug']) ?>">
      <div class="card-top">
        <span><?= e($card['number']) ?></span>
        <span aria-hidden="true">↗</span>
      </div>
      <div class="lift-symbol symbol-<?= e($card['number']) ?>" aria-hidden="true">
        <i></i><i></i><i></i>
      </div>
      <h2 style="font-size: 22px; margin: 0 0 10px"><?= e($card['title']) ?></h2>
      <p><?= e($card['text']) ?></p>
      <div class="tags">
        <?php foreach ($card['tags'] as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?>
      </div>
    </a>
    <?php endforeach; ?>
  </div>

  <h2 class="page-title" style="font-size: 30px; margin-top: 64px">Сравнение типов</h2>
  <div class="compare-wrap">
    <table class="compare-table">
      <thead>
        <tr>
          <th>Тип</th>
          <th>Грузоподъёмность</th>
          <th>Высота подъёма</th>
          <th>Монтаж</th>
          <th>Кому подходит</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td data-label="Тип"><a href="/equipment/shaftnye">Шахтные подъёмники</a></td>
          <td data-label="Грузоподъёмность">Уточняется для конкретной модели</td>
          <td data-label="Высота подъёма">Уточняется для конкретного объекта</td>
          <td data-label="Монтаж">Решение и комплектность определяются по проекту</td>
          <td data-label="Кому подходит">Применимость проверяется по параметрам груза и объекта</td>
        </tr>
        <tr>
          <td data-label="Тип"><a href="/equipment/konsolnye">Консольные подъёмники</a></td>
          <td data-label="Грузоподъёмность">Уточняется для конкретной модели</td>
          <td data-label="Высота подъёма">Уточняется для конкретного объекта</td>
          <td data-label="Монтаж">Условия установки проверяются по проекту</td>
          <td data-label="Кому подходит">Применимость проверяется по параметрам груза и объекта</td>
        </tr>
        <tr>
          <td data-label="Тип"><a href="/equipment/mastovye">Мачтовые подъёмники</a></td>
          <td data-label="Грузоподъёмность">Уточняется для конкретной модели</td>
          <td data-label="Высота подъёма">Уточняется для конкретного объекта</td>
          <td data-label="Монтаж">Схема и комплектность уточняются по объекту</td>
          <td data-label="Кому подходит">Зависит от маршрута груза и условий площадки</td>
        </tr>
      </tbody>
    </table>
  </div>

  <h2 class="page-title" style="font-size: 30px; margin-top: 64px">Не уверены, что выбрать?</h2>
  <p class="blog-lead" style="font-size: 16px">Для подбора потребуется сопоставить параметры груза, здания и задачи с характеристиками конкретной модели. Полезные статьи: <a href="/blog/shaftnyj-vs-konsolnyj">«Шахтный или консольный»</a>, <a href="/blog/kak-vybrat-gruzovoj-podemnik">«Как выбрать грузовой подъёмник»</a>, <a href="/blog/podemnik-ili-gruzovoj-lift">«Подъёмник или грузовой лифт»</a>. Ответы на типовые вопросы — на странице <a href="/voprosy">«Вопросы и ответы»</a>. Нужен подъёмник под нестандартные параметры — <a href="/gruzovye-podemniki-po-proektu">изготовление по индивидуальному проекту</a>; монтаж на объекте — <a href="/montazh-gruzovogo-podemnika">монтаж под ключ</a>.</p>

  <div class="section-more" style="margin-top: 30px">
    <a class="primary-button" href="/raschet">Получить расчёт<span aria-hidden="true"> →</span></a>
  </div>
</main>
<?php page_end(); ?>

<?php
/**
 * О компании: /o-kompanii
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/render.php';
require_once __DIR__ . '/../lib/content.php';

$c = site_content();

$jsonld = [
    breadcrumb_jsonld([
        ['name' => 'Главная', 'path' => '/'],
        ['name' => 'О компании', 'path' => '/o-kompanii'],
    ]),
];

page_start(
    'О компании — производство в Ростове-на-Дону',
    'ИП «Ваш Подъёмник» изготавливает грузовые подъёмники в Ростове-на-Дону; отправка по России или поставка с монтажом под ключ согласуются для конкретного заказа.',
    '/o-kompanii',
    ['jsonld' => $jsonld]
);
?>
<main class="page-slim" id="top">
  <nav class="breadcrumb" aria-label="Хлебные крошки">
    <a href="/">Главная</a><span aria-hidden="true">›</span><span aria-current="page">О компании</span>
  </nav>

  <h1>О <em>компании</em></h1>
  <p class="blog-lead">«Ваш Подъёмник» изготавливает мачтовые, шахтные и консольные подъёмники в Ростове-на-Дону. Отправка оборудования или поставка с монтажом под ключ по России согласуются для конкретного заказа.</p>

  <div class="two-col">
    <div class="contact-rows" style="margin-top: 0">
      <div class="contact-row">
        <small>Вид организации</small>
        <span><?= e(COMPANY_LEGAL_NAME !== '' ? COMPANY_LEGAL_NAME : 'Индивидуальный предприниматель') ?></span>
      </div>
      <div class="contact-row">
        <small>Реквизиты</small>
        <span><?= company_requisites_html(false) ?><br><a href="/requisites">Сведения о продавце</a></span>
      </div>
      <div class="contact-row">
        <small>Адрес</small>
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
    </div>

    <div>
      <h2 class="page-title" style="font-size: 26px; margin-top: 0">Производство и подход</h2>
      <div class="prose" style="max-width: none; font-size: 15px">
        <p>Оборудование изготавливается на производственной площадке в Ростове-на-Дону. Состав заказа, характеристики модели, документы, сроки и выполняемые работы согласуются до заключения договора.</p>
        <p>Стоимость рассчитывается индивидуально; ориентир для базового исполнения — от <strong>89 000 ₽</strong>, применимость и комплектность подтверждаются расчётом. Сроки, состав поставки и работ, а также применимые документы о соответствии необходимо согласовать для конкретной модели до заказа.</p>
        <p>По России можно согласовать отправку оборудования или поставку с монтажом под ключ. Возможность и состав работ уточняются для конкретного заказа.</p>
      </div>
      <div class="prose" style="max-width: none; font-size: 15px; margin-top: 18px">
        <p><strong>Чем мы отличаемся от поставщиков типового оборудования:</strong></p>
        <ul>
          <li>Подбираем тип и параметры по массе и габаритам груза, зданию и условиям эксплуатации; значения фиксируются в документах конкретной модели.</li>
          <li>Согласуем стоимость, сроки и состав поставки до заключения договора.</li>
          <li>Изготавливаем мачтовые, шахтные и консольные грузовые подъёмники; доставка и монтаж согласуются отдельно.</li>
          <li>Вопросы обслуживания и ремонта рассматриваются по запросу для конкретного оборудования.</li>
        </ul>
        <p>Продавцом выступает индивидуальный предприниматель; сведения о государственной регистрации — на странице <a href="/requisites">«Реквизиты и информация о продавце»</a>. В портфолио представлены фотографии объектов компании.</p>
      </div>
    </div>
  </div>

  <?= author_block_html(true) ?>

  <h2 class="page-title" style="font-size: 26px; margin-top: 54px">Как мы работаем</h2>
  <div class="timeline" style="margin-top: 22px">
    <?php foreach ($c['process']['steps'] as $step): ?>
    <article>
      <div class="timeline-dot"></div>
      <h3><?= e($step['title']) ?></h3>
      <p><?= e($step['text']) ?></p>
    </article>
    <?php endforeach; ?>
  </div>

  <div class="section-more" style="margin-top: 40px">
    <a class="primary-button" href="/raschet">Получить расчёт<span aria-hidden="true"> →</span></a>
    <a class="text-link" href="/nashi-raboty">Смотреть наши работы<span aria-hidden="true"> →</span></a>
  </div>
</main>
<?php page_end(); ?>

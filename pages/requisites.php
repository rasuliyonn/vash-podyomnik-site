<?php
/**
 * Реквизиты и информация о продавце / операторе персональных данных.
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/legal.php';

$jsonld = [
    breadcrumb_jsonld([
        ['name' => 'Главная', 'path' => '/'],
        ['name' => 'Реквизиты и информация о продавце', 'path' => '/requisites'],
    ]),
];

page_start(
    'Реквизиты и информация о продавце',
    'Сведения о продавце и операторе персональных данных «Ваш Подъёмник»: наименование, адрес, контакты, государственная регистрация, режим работы.',
    '/requisites',
    ['jsonld' => $jsonld]
);
?>
<main class="legal-page" id="top">
  <nav class="breadcrumb" aria-label="Хлебные крошки">
    <a href="/">Главная</a><span aria-hidden="true">›</span><span aria-current="page">Реквизиты и информация о продавце</span>
  </nav>

  <article class="legal-doc">
    <div class="legal-doc-head">
      <h1>Реквизиты и информация о продавце</h1>
      <p class="legal-doc-meta">Информация по ст. 9 Закона РФ «О защите прав потребителей» и ст. 18.1 Федерального закона № 152-ФЗ</p>
    </div>

    <section>
      <h2>1. Продавец и оператор персональных данных</h2>
      <p>1.1. Наименование: <?= e(company_display_name()) ?>. Организационно-правовая форма: индивидуальный предприниматель.</p>
      <p>1.2. Адрес: <?= e(COMPANY_ADDRESS) ?>.</p>
      <p>1.3. Контакты:<?php if (CONTACT_PHONE !== ''): ?> телефон <a href="<?= e(tel_href(CONTACT_PHONE)) ?>"><?= e(CONTACT_PHONE) ?></a>,<?php endif; ?> электронная почта <a href="<?= e('mailto:' . CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a><?php if (PRIVACY_EMAIL !== CONTACT_EMAIL): ?>, по вопросам персональных данных — <a href="<?= e('mailto:' . PRIVACY_EMAIL) ?>"><?= e(PRIVACY_EMAIL) ?></a><?php endif; ?>.</p>
      <?php if (CONTACT_HOURS !== ''): ?><p>1.4. Режим работы: <?= e(CONTACT_HOURS) ?>.</p><?php endif; ?>
      <p>1.5. Основной вид деятельности: изготовление грузовых подъёмников; отправка по России или монтаж под ключ по согласованию.</p>
    </section>

    <section>
      <h2>2. Сведения о государственной регистрации</h2>
      <?php if (company_inn_value() !== '' || company_ogrnip_value() !== ''): ?>
        <?php if (company_inn_value() !== ''): ?><p>2.1. ИНН: <?= e(company_inn_value()) ?>.</p><?php endif; ?>
        <?php if (company_ogrnip_value() !== ''): ?><p>2.2. ОГРНИП: <?= e(company_ogrnip_value()) ?>.</p><?php endif; ?>
        <p>2.3. Проверить сведения о государственной регистрации индивидуального предпринимателя можно в Едином государственном реестре индивидуальных предпринимателей (ЕГРИП) на сайте ФНС России: <a href="https://egrul.nalog.ru/" target="_blank" rel="noopener noreferrer">egrul.nalog.ru</a>.</p>
        <?php if (company_inn_value() === ''): ?>
          <?php if (preg_replace('/\D/', '', (string) COMPANY_INN) !== ''): ?>
            <p>2.4. Указанное значение ИНН не прошло проверку контрольной суммы и не публикуется.</p>
          <?php else: ?>
            <p>2.4. ИНН: сведения предоставляются по запросу на <a href="<?= e('mailto:' . CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a> и указываются в проекте договора.</p>
          <?php endif; ?>
        <?php endif; ?>
      <?php else: ?>
        <p>Сведения о государственной регистрации индивидуального предпринимателя предоставляются по запросу на <a href="<?= e('mailto:' . CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a> и указываются в проекте договора.</p>
        <p>Проверить факт государственной регистрации можно в Едином государственном реестре индивидуальных предпринимателей (ЕГРИП) на сайте ФНС России: <a href="https://egrul.nalog.ru/" target="_blank" rel="noopener noreferrer">egrul.nalog.ru</a>.</p>
      <?php endif; ?>
    </section>

    <section>
      <h2>3. Банковские реквизиты</h2>
      <p>3.1. Банковские реквизиты для оплаты по договору предоставляются в счёте и договоре. Публикация полных платёжных реквизитов на общедоступном сайте не требуется и не осуществляется в целях безопасности расчётов.</p>
    </section>

    <section>
      <h2>4. Персональные данные</h2>
      <p>4.1. Оператор персональных данных: <?= e(legal_operator_text()) ?>.</p>
      <p>4.2. <?= company_rkn_note() ?></p>
      <p>4.3. <?php if (PRIVACY_OFFICER !== ''): ?>Ответственное лицо за организацию обработки персональных данных: <?= e(PRIVACY_OFFICER) ?>.<?php else: ?>Обращения по вопросам обработки персональных данных принимаются по адресу <a href="<?= e('mailto:' . PRIVACY_EMAIL) ?>"><?= e(PRIVACY_EMAIL) ?></a>; обработку организует лицо, назначенное оператором (ч. 1 ст. 18.1 Закона о персональных данных).<?php endif; ?></p>
      <p>4.4. Документы: <a href="/privacy">Политика обработки персональных данных</a>, <a href="/consent">Согласие на обработку персональных данных</a>, <a href="/cookies">Политика использования cookie</a>, <a href="/otzyv-soglasiya">порядок отзыва согласия</a>.</p>
    </section>

    <section>
      <h2>5. Информация о товарах и услугах</h2>
      <p>5.1. Характеристики оборудования, порядок заказа, цена, оплата, сроки, доставка, гарантия и возврат описаны на страницах <a href="/oborudovanie">«Оборудование»</a> и <a href="/offer">«Условия заказа, оплаты и возврата»</a>.</p>
      <p>5.2. Претензии и обращения принимаются по контактам, указанным в разделе 1. Срок рассмотрения — 10 календарных дней, если законом не установлен иной срок.</p>
    </section>

    <?php legal_related_links('/requisites'); ?>
    <?php legal_doc_footer(); ?>
  </article>
</main>
<?php page_end(); ?>

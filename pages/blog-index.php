<?php
/**
 * Блог: индекс /blog
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/render.php';
require_once __DIR__ . '/../lib/blog.php';

$articles = blog_articles();
$tops = blog_top_articles();
// ТОП-статьи вначале (блок «ТОП СТАТЬИ» и ItemList), затем — остальные, с бейджем
$articles = array_merge($tops, array_values(array_filter($articles, fn($a) => !article_is_top($a))));
$count = count($articles);
$categories = blog_categories();

// Пагинация: на /blog не выводятся сразу все статьи (было >100 ссылок на
// странице). Полный список остаётся в sitemap.xml, страницы блога связаны
// ссылками «Предыдущая/Следующая».
$perPage = 24;
$totalPages = max(1, (int) ceil($count / $perPage));
$pageNum = (int) ($_GET['page'] ?? 1);
if ($pageNum < 1 || $pageNum > $totalPages) {
    $_SERVER['SCRIPT_NAME'] = '/404';
    require __DIR__ . '/not-found.php';
    return;
}
$pageArticles = array_slice($articles, ($pageNum - 1) * $perPage, $perPage);
$urls = array_map(fn($a) => '/blog/' . $a['slug'], $pageArticles);
$canonicalPath = $pageNum === 1 ? '/blog' : '/blog?page=' . $pageNum;

// Уникальные title/H1/description для каждой страницы пагинации: одинаковые
// значения на /blog?page=2..N аудит помечает как дубли H1. Отличие страницы —
// её номер и состав статей на ней (разделы материалов).
$pageFrom = ($pageNum - 1) * $perPage + 1;
$pageTo = min($count, $pageNum * $perPage);
$pageCategories = [];
foreach ($pageArticles as $pageArticle) {
    $pageCategory = (string) ($pageArticle['category'] ?? '');
    if ($pageCategory !== '' && !in_array($pageCategory, $pageCategories, true)) {
        $pageCategories[] = $pageCategory;
    }
}
$blogTitle = $pageNum === 1
    ? 'Блог о грузовых подъёмниках — гайды и статьи'
    : 'Блог о грузовых подъёмниках — страница ' . $pageNum . ' из ' . $totalPages . ': гайды и статьи';
$blogDescription = $pageNum === 1
    ? 'Статьи о выборе, монтаже, эксплуатации и документах для грузовых подъёмников. Материалы компании «Ваш Подъёмник» из Ростова-на-Дону.'
    : meta_truncate('Страница ' . $pageNum . ' из ' . $totalPages . ' блога «Ваш Подъёмник»: статьи разделов ' . implode(', ', array_slice($pageCategories, 0, 4)) . ' о выборе, монтаже и эксплуатации грузовых подъёмников.', 160);

$jsonld = [
    breadcrumb_jsonld([
        ['name' => 'Главная', 'path' => '/'],
        ['name' => 'Блог', 'path' => '/blog'],
    ]),
    itemlist_jsonld('Статьи блога «Ваш Подъёмник»', $urls),
];

page_start(
    $blogTitle,
    $blogDescription,
    $canonicalPath,
    ['jsonld' => $jsonld]
);
?>
<main class="blog-index" id="top">
  <nav class="breadcrumb" aria-label="Хлебные крошки">
    <a href="/">Главная</a><span aria-hidden="true">›</span><span aria-current="page">Блог</span>
  </nav>

  <?php if ($tops && $pageNum === 1): ?>
  <section class="top-articles blog-top" id="top-articles">
    <h2 class="top-articles-heading">ТОП СТАТЬИ</h2>
    <div class="top-articles-grid">
      <?php foreach ($tops as $i => $a): ?>
      <a class="top-article" href="/blog/<?= e($a['slug']) ?>" aria-label="Топ статья: <?= e($a['title']) ?>">
        <span class="top-article-cat"><?= e($a['category'] ?? 'Гайды') ?></span>
        <b class="top-article-title"><?= e($a['title']) ?></b>
        <p class="top-article-lead"><?= e($a['description']) ?></p>
        <span class="top-article-meta"><?= e(format_date_ru((string) $a['date'])) ?> · <?= (int) ($a['readMin'] ?? 8) ?> мин чтения</span>
      </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($pageNum === 1): ?>
  <h1>Блог о <em>грузовых подъёмниках</em></h1>
  <?php else: ?>
  <h1>Блог о <em>грузовых подъёмниках</em> — страница <?= $pageNum ?></h1>
  <?php endif; ?>
  <p class="blog-lead">Материалы о выборе, производстве, поставке и эксплуатации грузовых подъёмников: параметры, стоимость, документы и условия работ. <?= $count ?> статей.<?php if ($pageNum > 1): ?> Страница <?= $pageNum ?> из <?= $totalPages ?>: статьи с <?= $pageFrom ?> по <?= $pageTo ?>.<?php endif; ?></p>

  <p class="blog-meta" style="margin-top: 16px">
    <?php foreach ($categories as $cat => $n): ?>
    <span><?= e($cat) ?> · <?= (int) $n ?></span>
    <?php endforeach; ?>
  </p>

  <div class="blog-grid">
    <?php foreach ($pageArticles as $article): ?>
    <a class="blog-card" href="/blog/<?= e($article['slug']) ?>">
      <div class="blog-card-head">
        <span class="blog-cat"><?= e($article['category']) ?></span>
        <?php if (article_is_top($article)): ?><span class="blog-card-badge">Топ</span><?php endif; ?>
      </div>
      <h2><?= e($article['title']) ?></h2>
      <p><?= e($article['description']) ?></p>
      <span class="blog-card-foot blog-meta" style="margin: 0">
        <span><?= e(format_date_ru((string) $article['date'])) ?></span>
        <span><?= (int) $article['readMin'] ?> мин</span>
      </span>
    </a>
    <?php endforeach; ?>
  </div>

  <?php if ($totalPages > 1): ?>
  <?php /* Номерная пагинация на каждой странице блога: без неё статьи со
        страниц ?page=5..10 достижимы только цепочкой «Следующая» (глубина
        вложений до 11 кликов от главной). Ссылки на все страницы держат
        любую статью на глубине не более 3 кликов. */ ?>
  <nav class="blog-pagination" aria-label="Страницы блога">
    <?php if ($pageNum > 1): ?><a href="<?= $pageNum === 2 ? '/blog' : '/blog?page=' . ($pageNum - 1) ?>">← Предыдущая</a><?php else: ?><span aria-hidden="true"></span><?php endif; ?>
    <ol class="blog-pagination-pages">
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
      <?php if ($p === $pageNum): ?>
      <li><span aria-current="page"><?= $p ?><span class="visually-hidden"> (текущая страница)</span></span></li>
      <?php else: ?>
      <li><a href="<?= $p === 1 ? '/blog' : '/blog?page=' . $p ?>" aria-label="Страница <?= $p ?> блога"><?= $p ?></a></li>
      <?php endif; ?>
      <?php endfor; ?>
    </ol>
    <?php if ($pageNum < $totalPages): ?><a href="/blog?page=<?= $pageNum + 1 ?>">Следующая →</a><?php else: ?><span aria-hidden="true"></span><?php endif; ?>
  </nav>
  <?php endif; ?>

  <div class="section-more" style="margin-top: 44px">
    <a class="primary-button" href="/raschet">Получить расчёт<span aria-hidden="true"> →</span></a>
  </div>
</main>
<?php page_end(); ?>

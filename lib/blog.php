<?php
/**
 * Загрузка статей блога из lib/articles/*.php (каждая статья — файл, возвращающий массив).
 */

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

function blog_articles(): array
{
    static $articles = null;
    if ($articles !== null) {
        return $articles;
    }

    $articles = [];
    foreach ((array) glob(ARTICLES_DIR . '/*.php') as $file) {
        $article = require $file;
        if (is_array($article) && !empty($article['slug'])) {
            $articles[$article['slug']] = $article;
        }
    }

    uasort($articles, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));

    return $articles;
}

function blog_find(string $slug): ?array
{
    // Быстрый путь: файл статьи называется точно по slug, поэтому не нужно
    // загружать все статьи ради одной (экономия TTFB на страницах статей).
    if (preg_match('/^[a-z0-9-]+$/', $slug)) {
        $file = ARTICLES_DIR . '/' . $slug . '.php';
        if (is_file($file)) {
            $article = require $file;
            if (is_array($article) && ($article['slug'] ?? null) === $slug) {
                return $article;
            }
        }
    }
    $articles = blog_articles();
    return $articles[$slug] ?? null;
}

/**
 * Статьи-флаги «ТОП СТАТЕЙ» (featured articles). blog_articles() уже
 * отсортирована по дате DESC, поэтому ТОП-список — свежие сначала.
 */
function blog_top_articles(): array
{
    $tops = [];
    foreach (blog_articles() as $article) {
        if (!empty($article['top'])) {
            $tops[] = $article;
        }
    }
    return $tops;
}

function article_is_top(array $article): bool
{
    return !empty($article['top']);
}

function blog_categories(): array
{
    $cats = [];
    foreach (blog_articles() as $article) {
        $cat = $article['category'] ?? 'Гайды';
        $cats[$cat] = ($cats[$cat] ?? 0) + 1;
    }
    ksort($cats);
    return $cats;
}

function blog_article_count(): int
{
    return count(blog_articles());
}

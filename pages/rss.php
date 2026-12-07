<?php
/**
 * RSS 2.0 feed for blog articles at /blog/rss.xml.
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/blog.php';
require_once __DIR__ . '/../lib/seo.php';

$articles = array_slice(blog_articles(), 0, 50);
$latestTimestamp = 0;
foreach ($articles as $article) {
    $date = (string) ($article['updated'] ?? $article['date'] ?? '');
    $timestamp = strtotime($date . ' 12:00:00 UTC');
    if ($timestamp !== false) {
        $latestTimestamp = max($latestTimestamp, $timestamp);
    }
}

header('Content-Type: application/rss+xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
echo '<channel>' . "\n";
echo '<title>' . htmlspecialchars('Блог «Ваш Подъёмник»', ENT_QUOTES | ENT_XML1, 'UTF-8') . '</title>' . "\n";
echo '<link>' . htmlspecialchars(abs_url('/blog'), ENT_QUOTES | ENT_XML1, 'UTF-8') . '</link>' . "\n";
echo '<description>' . htmlspecialchars('Статьи о выборе грузовых подъёмников, стоимости, монтаже, документах и безопасной эксплуатации.', ENT_QUOTES | ENT_XML1, 'UTF-8') . '</description>' . "\n";
echo '<language>ru-RU</language>' . "\n";
if ($latestTimestamp > 0) {
    echo '<lastBuildDate>' . gmdate('D, d M Y H:i:s', $latestTimestamp) . ' GMT</lastBuildDate>' . "\n";
}
echo '<atom:link href="' . htmlspecialchars(abs_url('/blog/rss.xml'), ENT_QUOTES | ENT_XML1, 'UTF-8') . '" rel="self" type="application/rss+xml"/>' . "\n";
foreach ($articles as $article) {
    $link = abs_url('/blog/' . $article['slug']);
    $updated = (string) ($article['updated'] ?? $article['date'] ?? '');
    $timestamp = strtotime($updated . ' 12:00:00 UTC');
    if ($timestamp === false) {
        $timestamp = strtotime((string) ($article['date'] ?? '') . ' 12:00:00 UTC');
    }
    if ($timestamp === false) {
        continue;
    }
    $pubDate = gmdate('D, d M Y H:i:s', $timestamp) . ' GMT';
    $title = htmlspecialchars((string) ($article['title'] ?? ''), ENT_QUOTES | ENT_XML1, 'UTF-8');
    $description = htmlspecialchars((string) ($article['description'] ?? ''), ENT_QUOTES | ENT_XML1, 'UTF-8');
    $safeLink = htmlspecialchars($link, ENT_QUOTES | ENT_XML1, 'UTF-8');
    echo '<item>' . "\n";
    echo '<title>' . $title . '</title>' . "\n";
    echo '<link>' . $safeLink . '</link>' . "\n";
    echo '<guid isPermaLink="true">' . $safeLink . '</guid>' . "\n";
    echo '<pubDate>' . $pubDate . '</pubDate>' . "\n";
    echo '<description>' . $description . '</description>' . "\n";
    echo '</item>' . "\n";
}
echo '</channel>' . "\n";
echo '</rss>' . "\n";

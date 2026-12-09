<?php
/**
 * <picture> для фото работ: AVIF/WebP/JPG + srcset с превью -480 и мастером,
 * width/height из lib/works_image_meta.php (генерируется scripts/works-optimize.py).
 * Нужен против CLS и для отдачи лёгких изображений на /nashi-raboty и главной.
 *
 * Все файлы (мастера и превью, AVIF/WebP/JPG) оптимизируются скриптом до
 * размера не более ~100 КБ. Полноразмерная версия для лайтбокса передаётся
 * через data-full и загружается только по клику пользователя (assets/app.js).
 */

declare(strict_types=1);

require_once __DIR__ . '/seo.php';

/** @return array<string, array{0:int,1:int}> Карта '/works/work-N.jpg' => [width, height] */
function works_image_meta_map(): array
{
    static $map = null;
    if ($map === null) {
        $file = __DIR__ . '/works_image_meta.php';
        $map = is_file($file) ? (array) require $file : [];
    }
    return $map;
}

/**
 * Рендерим <picture> для фото работы.
 *
 * @param string $url    Путь к мастеру (/works/work-N.jpg)
 * @param string $alt    Альт-текст
 * @param string $sizes  Атрибут sizes (зависит от контекста: сетка или горизонтальная лента)
 * @param bool   $eager  true для первых изображений (LCP): loading=eager + fetchpriority=high
 */
function works_picture(string $url, string $alt, string $sizes, bool $eager = false): string
{
    $meta = works_image_meta_map();
    [$w, $h] = $meta[$url] ?? [0, 0];

    $info = pathinfo($url);
    $dir = $info['dirname'] === '.' ? '' : rtrim((string) $info['dirname'], '/');
    $base = (string) $info['filename'];

    // Файлы на диске (превью -480 и мастер в разных форматах генерирует
    // scripts/works-optimize.py; для загруженных через админку фото форматов
    // может не быть — тогда остаётся только JPG).
    $root = __DIR__ . '/..';
    $fsPath = static fn(string $webPath): string => $root . $webPath;
    $thumb480 = static fn(string $ext): string => $dir . '/' . $base . '-480.' . $ext;
    $master = static fn(string $ext): string => $dir . '/' . $base . '.' . $ext;

    $hasAvif = is_file($fsPath($master('avif')));
    $hasWebp = is_file($fsPath($master('webp')));
    $hasThumbAvif = $hasAvif && is_file($fsPath($thumb480('avif')));
    $hasThumbWebp = $hasWebp && is_file($fsPath($thumb480('webp')));
    $hasThumbJpg = is_file($fsPath($thumb480('jpg')));

    // Реальные дескрипторы вместо выдуманных 480w/1920w: превью -480 имеет
    // максимальную сторону 480px, поэтому его ширина зависит от пропорций
    // (для вертикальных снимков это ~150–230px, а не 480px).
    $masterDescriptor = $w > 0 ? $w . 'w' : '1920w';
    if ($w > 0 && $h > 0) {
        $thumbW = max($w, $h) <= 480 ? $w : (int) round($w * 480 / max($w, $h));
    } else {
        $thumbW = 480;
    }
    $thumbDescriptor = $thumbW . 'w';

    $sources = '';
    if ($hasAvif) {
        $srcset = ($hasThumbAvif ? e($thumb480('avif')) . ' ' . $thumbDescriptor . ', ' : '') . e($master('avif')) . ' ' . $masterDescriptor;
        $sources .= '<source type="image/avif" srcset="' . $srcset . '" sizes="' . e($sizes) . '">';
    }
    if ($hasWebp) {
        $srcset = ($hasThumbWebp ? e($thumb480('webp')) . ' ' . $thumbDescriptor . ', ' : '') . e($master('webp')) . ' ' . $masterDescriptor;
        $sources .= '<source type="image/webp" srcset="' . $srcset . '" sizes="' . e($sizes) . '">';
    }

    $loading = $eager ? 'eager' : 'lazy';
    $fetch = $eager ? ' fetchpriority="high"' : '';
    $dims = ($w > 0 && $h > 0) ? ' width="' . $w . '" height="' . $h . '"' : '';
    $imgSrcset = ($hasThumbJpg ? e($thumb480('jpg')) . ' ' . $thumbDescriptor . ', ' : '') . e($url) . ' ' . $masterDescriptor;

    // Полный размер для лайтбокса: предпочитаем AVIF, затем WebP, иначе JPG.
    $full = $hasAvif ? $master('avif') : ($hasWebp ? $master('webp') : $url);

    return '<picture>' . $sources
        . '<img src="' . e($url) . '" srcset="' . $imgSrcset . '" sizes="' . e($sizes) . '"' . $dims
        . ' data-full="' . e($full) . '"'
        . ' alt="' . e($alt) . '" loading="' . $loading . '" decoding="async"' . $fetch . ' draggable="false">'
        . '</picture>';
}

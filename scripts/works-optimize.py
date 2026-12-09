#!/usr/bin/env python3
"""
Оптимизация фото работ для веба (аудит 6.7: изображения тяжелее 100 КБ).

Для каждого works/work-*.jpg подбирается ширина мастера так, чтобы КАЖДЫЙ
файл — JPG, WebP и AVIF — был не больше лимита (по умолчанию 98 КБ):
ширина перебирается от MAX_WIDTH вниз (1200, 1080, ...), кодирование
JPG q78 / WebP q72 повторяется до укладывания в лимит, затем один раз
кодируется AVIF q52. Шумные снимки закономерно получают меньшую ширину,
спокойные кадры остаются широкими.

Дополнительно для каждого мастера создаются превью work-N-480.jpg/.webp/.avif
(max сторона 480px) для srcset в сетках и пишется lib/works_image_meta.php
с размерами мастера (width/height против CLS).

Использование:
  python scripts/works-optimize.py            # оптимизировать и переписать файлы
  python scripts/works-optimize.py --dry-run  # только показать план и размеры в памяти

Требует Pillow с поддержкой AVIF (python -m pip install Pillow).
"""

from __future__ import annotations

import argparse
import io
import os
import sys

from PIL import Image, ImageOps

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
WORKS_DIR = os.path.join(ROOT, 'works')
META_FILE = os.path.join(ROOT, 'lib', 'works_image_meta.php')

TARGET_BYTES = 98 * 1024
WIDTH_STEPS = [1200, 1080, 960, 880, 800, 720, 640, 560, 480, 420, 360]
# Ступени качества (JPEG, WebP): сначала пробуем уложиться в лимит
# снижением качества на той же ширине, потом уменьшаем ширину.
QUALITY_STEPS = [(78, 72), (72, 66), (66, 60)]
MASTER_JPEG_QUALITY = 78
MASTER_WEBP_QUALITY = 72
MASTER_AVIF_QUALITY = 52
THUMB_SIDE = 480
THUMB_JPEG_QUALITY = 74
THUMB_WEBP_QUALITY = 74
THUMB_AVIF_QUALITY = 50

META_HEADER = """<?php
/**
 * Размеры фото работ (width/height в пикселях). Генерируется scripts/works-optimize.py. Не редактировать вручную.
 */

declare(strict_types=1);

return """


def encode(im: Image.Image, fmt: str, quality: int) -> bytes:
    buf = io.BytesIO()
    if fmt == 'WEBP':
        im.save(buf, 'WEBP', quality=quality, method=6)
    elif fmt == 'AVIF':
        im.save(buf, 'AVIF', quality=quality, speed=6)
    else:
        im.save(buf, 'JPEG', quality=quality, optimize=True, progressive=True)
    return buf.getvalue()


def resized_to_width(im: Image.Image, width: int) -> Image.Image:
    if im.width <= width:
        return im.copy()
    ratio = width / im.width
    return im.resize((width, round(im.height * ratio)), Image.LANCZOS)


def pick_master(im: Image.Image):
    """Подобрать ширину и качество: JPG и WebP должны уложиться в TARGET_BYTES."""
    best = None
    for width in WIDTH_STEPS:
        if width >= im.width and best is not None:
            continue
        cand = resized_to_width(im, width if width < im.width else im.width)
        fits = False
        for jpeg_q, webp_q in QUALITY_STEPS:
            jpg = encode(cand, 'JPEG', jpeg_q)
            webp = encode(cand, 'WEBP', webp_q)
            best = (cand, jpg, webp)
            if len(jpg) <= TARGET_BYTES and len(webp) <= TARGET_BYTES:
                fits = True
                break
        if fits:
            break
    cand, jpg, webp = best
    avif = encode(cand, 'AVIF', MASTER_AVIF_QUALITY)
    if len(avif) > TARGET_BYTES:
        avif = encode(cand, 'AVIF', 42)
    return cand, {'jpg': jpg, 'webp': webp, 'avif': avif}


def make_thumb(im: Image.Image) -> Image.Image:
    if max(im.size) > THUMB_SIDE:
        ratio = THUMB_SIDE / max(im.size)
        return im.resize((round(im.width * ratio), round(im.height * ratio)), Image.LANCZOS)
    return im.copy()


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument('--dry-run', action='store_true',
                        help='ничего не писать, только показать размеры в памяти')
    args = parser.parse_args()

    names = sorted(
        f for f in os.listdir(WORKS_DIR)
        if f.lower().endswith('.jpg') and not f.endswith('-480.jpg')
    )
    meta: dict[str, tuple[int, int]] = {}
    total_before = 0
    total_after = 0
    over = []

    for name in names:
        path = os.path.join(WORKS_DIR, name)
        before = os.path.getsize(path)
        total_before += before
        with Image.open(path) as opened:
            im = ImageOps.exif_transpose(opened).convert('RGB')
            master, encoded = pick_master(im)
            thumb = make_thumb(master)
            thumb_encoded = {
                'jpg': encode(thumb, 'JPEG', THUMB_JPEG_QUALITY),
                'webp': encode(thumb, 'WEBP', THUMB_WEBP_QUALITY),
                'avif': encode(thumb, 'AVIF', THUMB_AVIF_QUALITY),
            }
        meta['/works/' + name] = [master.width, master.height]
        sizes = {ext: len(data) for ext, data in encoded.items()}
        total_after += sizes['jpg']
        bad = {e: s for e, s in sizes.items() if s > TARGET_BYTES}
        if bad:
            over.append((name, bad))
        print(f"{name}: {before // 1024}KB -> "
              f"w={master.width} jpg={sizes['jpg'] // 1024}KB "
              f"webp={sizes['webp'] // 1024}KB avif={sizes['avif'] // 1024}KB")
        if not args.dry_run:
            stem = path[:-4]
            for ext, data in encoded.items():
                with open(f'{stem}.{ext}', 'wb') as fh:
                    fh.write(data)
            for ext, data in thumb_encoded.items():
                with open(f'{stem}-480.{ext}', 'wb') as fh:
                    fh.write(data)

    print(f"files={len(names)} before={total_before / 1e6:.1f}MB "
          f"after(jpg masters)={total_after / 1e6:.1f}MB over-limit={len(over)}")
    for name, bad in over:
        print("OVER:", name, {e: s // 1024 for e, s in bad.items()})

    if not args.dry_run:
        with open(META_FILE, 'w', encoding='utf-8', newline='\n') as fh:
            fh.write(META_HEADER)
            fh.write('[\n')
            for src, (w, h) in sorted(meta.items()):
                fh.write(f"    '{src}' => [{w}, {h}],\n")
            fh.write("];\n")
        print('meta written:', META_FILE)
    return 0


if __name__ == '__main__':
    sys.exit(main())

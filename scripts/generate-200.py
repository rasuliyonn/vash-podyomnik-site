#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Create missing articles from the numbered questions in docs/200-voprosov.md.
Existing articles are left untouched; repeated runs do not create duplicate slugs.
"""
from __future__ import annotations

import html
import re
from datetime import date
from pathlib import Path

BASE = Path(__file__).resolve().parent.parent
ART_DIR = BASE / "lib" / "articles"
QUESTIONS_FILE = BASE / "docs" / "200-voprosov.md"

TRANSLIT = dict(zip(
    "абвгдеёжзийклмнопрстуфхцчшщъыьэюя",
    ["a", "b", "v", "g", "d", "e", "e", "zh", "z", "i", "y", "k", "l", "m", "n", "o", "p", "r", "s", "t", "u", "f", "h", "c", "ch", "sh", "sch", "", "y", "", "e", "yu", "ya"],
))

CATEGORY_GUIDANCE = {
    "Выбор": (
        "Сначала зафиксируйте назначение, груз, маршрут и ограничения здания. "
        "Подходящую модель и её характеристики подтверждают по документации изготовителя.",
        ["Опишите груз, тару и способ подачи.", "Укажите маршрут, уровни и известные габариты.", "Отметьте ограничения места установки и условия среды.", "Сверьте предлагаемую модель и комплектацию с документацией."],
        "Критерии из статьи помогают описать задачу, но не заменяют проверку конкретной модели и объекта.",
        ["kak-vybrat-gruzovoj-podemnik", "raschet-gruzopodemnosti-i-gabaritov", "shaftnyj-vs-konsolnyj"],
    ),
    "Стоимость и расчёт": (
        "Стоимость зависит от модели, комплектации, объекта, логистики и согласованного состава работ. "
        "Сравнивайте письменные предложения при одинаковых исходных данных.",
        ["Запросите состав предложения по отдельным позициям.", "Уточните, включены ли доставка и работы на площадке.", "Отдельно проверьте исключения и условия изменения стоимости.", "Не считайте ориентир подтверждённой ценой заказа."],
        "Этот перечень не является сметой. Стоимость подтверждают для конкретной модели, комплектации и заказа.",
        ["stoimost-gruzovogo-podemnika", "sroki-izgotovleniya-podemnika", "stoimost-montazha-gruzovogo-podemnika"],
    ),
    "Монтаж и сроки": (
        "Состав и продолжительность работ зависят от модели, готовности площадки и договорённостей сторон. "
        "До заказа письменно согласуйте этапы и границы ответственности.",
        ["Уточните требования модели к площадке и доступу.", "Разделите подготовительные и монтажные работы.", "Согласуйте этапы, условия начала и критерии приёмки.", "Не принимайте универсальный срок без графика по конкретному объекту."],
        "Этот список не заменяет проект и план работ; условия монтажа оцениваются для конкретной площадки.",
        ["sroki-izgotovleniya-podemnika", "montazh-v-dejstvuyushchee-zdanie", "vvod-v-ekspluataciyu-podemnika"],
    ),
    "Документы и нормы": (
        "Перечень документов и применимых требований определяется для конкретного изделия. "
        "Сверяйте обозначение модели и документы; правовые вопросы проверяйте у компетентного специалиста.",
        ["Сверьте изготовителя и модель по маркировке.", "Запросите список документов, применимых к изделию.", "Уточните статус оформления документов до заказа.", "Сверьте действующие требования с компетентным специалистом."],
        "Общие сведения не определяют документы и обязанности для любого подъёмника; проверяйте требования для конкретной модели.",
        ["sertifikat-i-dokumenty", "tr-ts-011-2011", "vvod-v-ekspluataciyu-podemnika"],
    ),
    "Эксплуатация и сервис": (
        "Порядок использования и обслуживания следует руководству конкретной модели и условиям эксплуатации. "
        "При неисправности прекратите использование и обратитесь к квалифицированному специалисту.",
        ["Найдите в руководстве правила эксплуатации и обслуживания.", "Не превышайте ограничения, указанные изготовителем.", "Записывайте замечания и историю обслуживания.", "При неисправности не обходите защиту и поручите диагностику специалисту."],
        "Материал не заменяет руководство конкретной модели; технические работы поручайте квалифицированному специалисту.",
        ["tehnicheskoe-obsluzhivanie-podemnika", "modernizaciya-gruzovogo-podemnika", "kogda-nuzhna-polnaya-diagnostika-podemnika"],
    ),
    "Объекты": (
        "Назначение здания помогает сформулировать задачу, но не подтверждает пригодность оборудования. "
        "Проверьте груз, маршрут, площадку и документы конкретной модели.",
        ["Опишите тип здания и условия площадки.", "Укажите массу, габариты и способ подачи груза.", "Отметьте маршрут и ограничения доступа.", "Подтвердите возможность применения конкретной модели."],
        "Назначение объекта само по себе не подтверждает возможность установки; решение проверяют для конкретной модели и площадки.",
        ["podemnik-dlya-sklada", "kak-vybrat-gruzovoj-podemnik", "shaftnyj-vs-konsolnyj"],
    ),
    "Типы и сравнение": (
        "Сравнивайте конкретные модели по назначению, документации, ограничениям здания и комплектации. "
        "Название типа само по себе не подтверждает пригодность.",
        ["Сверьте назначение и ограничения каждой модели.", "Сравните маршрут, габариты и условия эксплуатации.", "Уточните комплектность и применимые документы.", "Не переносите свойства отдельной модели на весь тип оборудования."],
        "Термины и категории могут различаться у производителей; ориентируйтесь на документацию конкретных моделей.",
        ["shaftnyj-vs-konsolnyj", "podemnik-ili-gruzovoj-lift", "gruzovaya-platforma-podemnik"],
    ),
    "Безопасность": (
        "Эксплуатация должна соответствовать руководству конкретной модели и действующим требованиям. "
        "Не отключайте защитные устройства; обслуживание поручайте квалифицированным специалистам.",
        ["Сверьте правила с руководством конкретной модели.", "Не отключайте блокировки и другие защитные устройства.", "Ограничьте доступ в опасную зону.", "При неисправности прекратите использование и обратитесь к специалисту."],
        "Общие рекомендации не заменяют руководство модели и оценку установки; не обходите защитные устройства.",
        ["tehnicheskoe-obsluzhivanie-podemnika", "vvod-v-ekspluataciyu-podemnika", "kak-vybrat-gruzovoj-podemnik"],
    ),
    "Практика": (
        "Для обсуждения задачи соберите известные сведения о грузе, маршруте и объекте. "
        "Неизвестные параметры отметьте отдельно; возможность и условия работ согласуются для конкретного заказа.",
        ["Соберите известные сведения о грузе и маршруте.", "Подготовьте план или фотографии, если они доступны.", "Отдельно отметьте неизвестные данные и ограничения.", "Уточните возможность и условия работ до оформления заказа."],
        "Материал помогает подготовить вопросы, но не является техническим или правовым заключением.",
        ["raschet-gruzopodemnosti-i-gabaritov", "stoimost-gruzovogo-podemnika", "montazh-v-dejstvuyushchee-zdanie"],
    ),
}


def slugify(value: str) -> str:
    result = []
    for char in value.lower():
        if char in TRANSLIT:
            result.append(TRANSLIT[char])
        elif char.isascii() and char.isalnum():
            result.append(char)
        elif char in " ,:;—-–/().«»\"":
            result.append("-")
    return re.sub(r"-+", "-", "".join(result)).strip("-") or "article"


def php_string(value: str) -> str:
    return "'" + value.replace("\\", "\\\\").replace("'", "\\'") + "'"


def esc(value: str) -> str:
    return html.escape(value, quote=True)


def read_topics() -> list[tuple[str, str]]:
    category = "Практика"
    topics: list[tuple[str, str]] = []
    for line in QUESTIONS_FILE.read_text(encoding="utf-8").splitlines():
        heading = re.match(r"^##\s+(.+?)\s*$", line)
        if heading:
            category = heading.group(1)
            continue
        question = re.match(r"^\d+\.\s+(.+?)\s*$", line)
        if question:
            topics.append((question.group(1), category))
    if len(topics) != 200 or len({title for title, _ in topics}) != 200:
        raise ValueError(f"Expected 200 unique questions, got {len(topics)}")
    return topics


def existing_articles() -> tuple[set[str], set[str]]:
    slugs: set[str] = set()
    titles: set[str] = set()
    for path in ART_DIR.glob("*.php"):
        slugs.add(path.stem)
        match = re.search(r"'title'\s*=>\s*'((?:\\\\.|[^'])*)'", path.read_text(encoding="utf-8"))
        if match:
            titles.add(match.group(1).replace("\\'", "'").replace("\\\\", "\\"))
    return slugs, titles


def build_article(title: str, category: str, slug: str, related: list[str]) -> str:
    guidance, points, disclaimer, _ = CATEGORY_GUIDANCE.get(category, CATEGORY_GUIDANCE["Практика"])
    safe_title = esc(title)
    point_html = "\n".join(f"<li>{esc(item)}</li>" for item in points)
    related_php = ", ".join(php_string(item) for item in related)
    description = f"{title}: что проверить, какие исходные данные собрать и что уточнить для конкретной модели и объекта."
    faq = [
        (f"Что важно учесть по теме «{title}»?", guidance),
        ("Какие сведения подготовить для обсуждения?", "Укажите только известные данные о грузе, маршруте, здании и месте установки. Неизвестные параметры отметьте для уточнения."),
        ("Как согласуются стоимость и условия работ?", "Модель, комплектация, стоимость, сроки, доставка и состав работ уточняются для конкретной заявки и фиксируются в согласованных документах."),
    ]
    faq_php = ",\n        ".join(
        "['q' => " + php_string(question) + ", 'a' => " + php_string(answer) + "]"
        for question, answer in faq
    )
    today = date.today().isoformat()
    body = f"""<p>Статья «{safe_title}» помогает сформулировать вопросы перед выбором или обсуждением подъёмного оборудования. Решение зависит от конкретной задачи, документации модели и условий объекта.</p>
<p>{esc(guidance)}</p>
<h2>Что проверить</h2>
<ul>
{point_html}
</ul>
<h2>Какие данные подготовить</h2>
<p>Соберите известную информацию о грузе, маршруте, здании и месте установки. План или фотографии можно приложить, если они доступны. Неизвестные размеры и условия отметьте отдельно; необходимость замера, выезда и других работ согласуется для конкретного заказа.</p>
<h2>Стоимость, сроки и состав предложения</h2>
<p>Стоимость и сроки зависят от выбранной модели, комплектации, готовности объекта, логистики и согласованных работ. Запросите письменный состав предложения и проверьте, что входит в поставку, а что оплачивается отдельно. Условия отправки оборудования по России или монтажа под ключ согласуются индивидуально.</p>
<p><strong>Важно:</strong> {esc(disclaimer)}</p>
<div class="article-cta" style="margin-top: 36px; padding: 28px; border: 1px solid #e5e7eb; border-radius: 16px; background: #f8fafc;">
<h2>Обсудить задачу и рассчитать стоимость</h2>
<p>Укажите известные параметры и ограничения объекта. Возможность и условия подготовки предложения уточняются для конкретной заявки.</p>
<p style="display: flex; gap: 12px; flex-wrap: wrap; margin: 16px 0 0;">
<a class="primary-button" href="/raschet">Оставить заявку</a>
<a class="primary-button dark" href="/raschet#calculation">Рассчитать стоимость</a>
</p>
</div>"""
    tags = [title.lower()[:55], category.lower(), "грузовой подъёмник", "расчёт стоимости"]
    tag_php = ", ".join(php_string(tag) for tag in tags)
    return f"""<?php
return [
    'slug' => {php_string(slug)},
    'title' => {php_string(title)},
    'description' => {php_string(description)},
    'category' => {php_string(category)},
    'tags' => [{tag_php}],
    'date' => {php_string(today)},
    'updated' => {php_string(today)},
    'readMin' => 3,
    'body' => <<<'HTML'
{body}
HTML
    ,
    'faq' => [
        {faq_php},
    ],
    'related' => [{related_php}],
];
"""


def main() -> None:
    topics = read_topics()
    ART_DIR.mkdir(parents=True, exist_ok=True)
    slugs, titles = existing_articles()
    written = 0
    for title, category in topics:
        if title in titles:
            continue
        slug = slugify(title)
        base = slug
        suffix = 2
        while slug in slugs:
            slug = f"{base}-{suffix}"
            suffix += 1
        related = [slug for slug in CATEGORY_GUIDANCE.get(category, CATEGORY_GUIDANCE["Практика"])[3] if slug in slugs]
        content = build_article(title, category, slug, related)
        (ART_DIR / f"{slug}.php").write_text(content, encoding="utf-8", newline="\n")
        slugs.add(slug)
        titles.add(title)
        written += 1
    print(f"Questions: {len(topics)}; new articles written: {written}; existing articles kept unchanged.")


if __name__ == "__main__":
    main()

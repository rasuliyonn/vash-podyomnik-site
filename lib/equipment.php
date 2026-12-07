<?php
/**
 * Данные по типам оборудования (порт STATIC из Next-версии)
 * + наложение переопределений из SQLite (правки через /upravlenie/equipment).
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function equipment_static(): array
{
    return [
        'mastovye' => [
            'title' => 'Мачтовые подъёмники',
            'description' => 'Мачтовые грузовые подъёмники для вертикального перемещения грузов. Параметры конструкции, грузоподъёмность и высота подъёма определяются расчётом для конкретного объекта.',
            'features' => [
                'Конструкция и комплектация по проекту',
                'Параметры уточняются по грузу и условиям объекта',
                'Отправка по России или монтаж под ключ по согласованию',
            ],
            'advantages' => [
                'Индивидуальный расчёт',
                'Учет параметров груза и площадки',
                'Согласование документов для конкретной модели',
            ],
            'applications' => [
                'Объекты с необходимостью вертикального перемещения грузов',
            ],
            'techSpecs' => [
                ['name' => 'Грузоподъёмность', 'value' => 'Уточняется для конкретной модели'],
                ['name' => 'Высота подъёма', 'value' => 'Уточняется для конкретного объекта'],
            ],
        ],
        'shaftnye' => [
            'title' => 'Шахтные подъёмники',
            'description' => 'Шахтные грузовые подъёмники для вертикального перемещения грузов. Конструкцию и размещение определяют по параметрам груза, здания и согласованному проекту.',
            'features' => [
                'Конструкция и размещение определяются проектом',
                'Характеристики уточняются для конкретной модели',
            ],
            'advantages' => [
                'Расчёт под параметры груза и здания',
                'Комплектация согласуется до заказа',
                'Документы уточняются для конкретной модели',
            ],
            'applications' => [
                'Склады и логистические центры',
                'Производственные предприятия',
                'Торговые объекты',
            ],
            'techSpecs' => [
                ['name' => 'Грузоподъёмность', 'value' => 'Уточняется для конкретной модели'],
                ['name' => 'Высота подъёма', 'value' => 'Уточняется для конкретного объекта'],
            ],
        ],
        'konsolnye' => [
            'title' => 'Консольные подъёмники',
            'description' => 'Консольные грузовые подъёмники. Возможность установки, опоры, проёмы и характеристики оборудования проверяются для конкретного объекта и проекта.',
            'features' => [
                'Возможность установки проверяется по объекту',
                'Параметры и комплектация определяются проектом',
            ],
            'advantages' => [
                'Расчёт с учетом особенностей объекта',
                'Согласование состава поставки и работ до заказа',
            ],
            'applications' => [
                'Объекты, для которых подтверждена возможность консольного решения',
            ],
            'techSpecs' => [
                ['name' => 'Грузоподъёмность', 'value' => 'Уточняется для конкретной модели'],
                ['name' => 'Высота подъёма', 'value' => 'Уточняется для конкретного объекта'],
            ],
        ],
        // Архивное определение: этот тип не входит в публичный подтверждённый каталог.
        'servisnye' => [
            'title' => 'Архивная категория — тип не подтверждён',
            'description' => 'Эта категория не входит в публичный подтверждённый перечень оборудования компании. Не используйте её как актуальное предложение.',
            'features' => [],
            'advantages' => [],
            'applications' => [],
            'techSpecs' => [],
        ],
        // Архивное определение: этот тип не входит в публичный подтверждённый каталог.
        'kottedzhnye' => [
            'title' => 'Архивная категория — тип не подтверждён',
            'description' => 'Эта категория не входит в публичный подтверждённый перечень оборудования компании. Не используйте её как актуальное предложение.',
            'features' => [],
            'advantages' => [],
            'applications' => [],
            'techSpecs' => [],
        ],
        // Архивное определение: этот тип не входит в публичный подтверждённый каталог.
        'platformy' => [
            'title' => 'Архивная категория — тип не подтверждён',
            'description' => 'Эта категория не входит в публичный подтверждённый перечень оборудования компании. Не используйте её как актуальное предложение.',
            'features' => [],
            'advantages' => [],
            'applications' => [],
            'techSpecs' => [],
        ],
    ];
}

/** Возвращает оборудование по slug с учётом переопределений из БД (или null). */
function equipment_get(string $slug): ?array
{
    if (!in_array($slug, equipment_order(), true)) {
        return null;
    }

    $static = equipment_static()[$slug] ?? null;
    if ($static === null) {
        return null;
    }

    $data = $static;
    $data['slug'] = $slug;
    $data['videoUrl'] = null;
    $data['visible'] = true;
    $data['images'] = [];
    $data['documents'] = [];

    try {
        $stmt = db()->prepare('SELECT * FROM equipment_types WHERE slug = :slug AND visible = 1 LIMIT 1');
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
    } catch (Throwable $e) {
        $row = false;
    }

    if ($row) {
        if (trim((string) $row['title']) !== '') $data['title'] = $row['title'];
        if (trim((string) $row['description']) !== '') $data['description'] = $row['description'];
        $features = json_decode((string) $row['features_json'], true);
        if (is_array($features) && $features) $data['features'] = array_values(array_filter(array_map('trim', $features)));
        $advantages = json_decode((string) $row['advantages_json'], true);
        if (is_array($advantages) && $advantages) $data['advantages'] = array_values(array_filter(array_map('trim', $advantages)));
        $applications = json_decode((string) $row['applications_json'], true);
        if (is_array($applications) && $applications) $data['applications'] = array_values(array_filter(array_map('trim', $applications)));
        $techSpecs = json_decode((string) $row['tech_specs_json'], true);
        if (is_array($techSpecs) && $techSpecs) {
            $clean = [];
            foreach ($techSpecs as $spec) {
                if (is_array($spec) && isset($spec['name'])) {
                    $clean[] = ['name' => (string) $spec['name'], 'value' => (string) ($spec['value'] ?? '')];
                }
            }
            if ($clean) $data['techSpecs'] = $clean;
        }
        $data['videoUrl'] = $row['video_url'] ?: null;

        $imgStmt = db()->prepare('SELECT id, url, caption FROM equipment_images WHERE equipment_id = :id ORDER BY sort_order ASC, id ASC');
        $imgStmt->execute([':id' => $row['id']]);
        $data['images'] = $imgStmt->fetchAll();

        $docStmt = db()->prepare('SELECT id, url, name, doc_type, size_kb FROM equipment_documents WHERE equipment_id = :id ORDER BY id ASC');
        $docStmt->execute([':id' => $row['id']]);
        $data['documents'] = $docStmt->fetchAll();
    }

    return $data;
}

/** Все типы оборудования (для каталога, sitemap и админки). Порядок фиксирован. */
function equipment_order(): array
{
    return ['mastovye', 'shaftnye', 'konsolnye'];
}

function equipment_all(): array
{
    $items = [];
    foreach (equipment_order() as $slug) {
        $data = equipment_get($slug);
        if ($data !== null) {
            $items[$slug] = $data;
        }
    }
    return $items;
}

<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$slug  = (string)($_GET['p'] ?? '');
$poles = poles();
if (!isset($poles[$slug])) not_found();

$pdo = db();

$st = $pdo->prepare("SELECT c.id, c.name, c.name_en, c.slug, COUNT(i.id) AS n FROM categories c
    JOIN items i ON i.category_id = c.id AND i.status = 'published'
    WHERE c.pole = ? GROUP BY c.id, c.name, c.name_en, c.slug, c.is_default ORDER BY c.is_default DESC, c.name");
$st->execute([$slug]);
$cats = $st->fetchAll();
$total = array_sum(array_column($cats, 'n'));
$active = null;
foreach ($cats as $c) if ($c['slug'] === (string)($_GET['cat'] ?? '')) $active = $c;

$sql = "SELECT i.id, i.category_id, i.title, i.title_en, i.maker, i.summary, i.summary_en, i.price,
        (SELECT file FROM item_images m WHERE m.item_id = i.id ORDER BY m.position, m.id LIMIT 1) AS cover
        FROM items i WHERE i.pole = ? AND i.status = 'published'" . ($active ? ' AND i.category_id = ?' : '') . '
        ORDER BY i.created_at DESC, i.id DESC';
$st = $pdo->prepare($sql);
$st->execute($active ? [$slug, $active['id']] : [$slug]);
$items = $st->fetchAll();

$groups = [];
foreach ($cats as $c) {
    if ($active && $c['id'] !== $active['id']) continue;
    $own = array_values(array_filter($items, fn($it) => (int)$it['category_id'] === (int)$c['id']));
    if ($own) $groups[] = ['cat' => $c, 'items' => $own];
}

$pole = $poles[$slug];
render('pole', ['slug' => $slug, 'pole' => $pole, 'count' => (int)$total, 'cats' => $cats, 'active' => $active, 'groups' => $groups], seo_for($slug) + [
    'current'    => $slug,
    'main_attrs' => ' style="--hue:var(' . $pole['hue'] . ')"',
]);

<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$pdo = db();
$st = $pdo->prepare("SELECT i.*, c.name AS cat_name, c.name_en AS cat_name_en, c.slug AS cat_slug FROM items i JOIN categories c ON c.id = i.category_id WHERE i.id = ? AND i.status = 'published'");
$st->execute([(int)($_GET['id'] ?? 0)]);
$item = $st->fetch();
if (!$item) not_found();

$resa = ['ok' => false, 'errors' => [], 'form' => resa_blank()];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resa = resa_handle($item);
    if ($resa['ok']) { header('Location: /produit.php?id=' . (int)$item['id'] . '&merci=1#reserver'); exit; }
}

$poles = poles();
$slug = $item['pole'];
$pole = $poles[$slug];
$images = item_images((int)$item['id']);

$cover = '(SELECT file FROM item_images m WHERE m.item_id = i.id ORDER BY m.position, m.id LIMIT 1) AS cover';
$sug = [];
$q = $pdo->prepare("SELECT i.id, i.title, i.title_en, i.maker, i.summary, i.summary_en, i.price, $cover FROM items i
    WHERE i.status = 'published' AND i.category_id = ? AND i.id <> ? ORDER BY i.created_at DESC, i.id DESC LIMIT 3");
$q->execute([$item['category_id'], $item['id']]);
$sug = $q->fetchAll();
if (count($sug) < 3) {
    $ids = array_merge([(int)$item['id']], array_map('intval', array_column($sug, 'id')));
    $q = $pdo->prepare("SELECT i.id, i.title, i.title_en, i.maker, i.summary, i.summary_en, i.price, $cover FROM items i
        WHERE i.status = 'published' AND i.pole = ? AND i.id NOT IN (" . implode(',', $ids) . ') ORDER BY i.created_at DESC, i.id DESC LIMIT ' . (3 - count($sug)));
    $q->execute([$slug]);
    $sug = array_merge($sug, $q->fetchAll());
}

render('product', [
    'item' => $item, 'slug' => $slug, 'pole' => $pole, 'images' => $images,
    'specs' => specs_decode($item['specs']), 'specsEn' => specs_decode($item['specs_en'] ?? ''), 'sug' => $sug,
    'resa' => $resa, 'thanks' => isset($_GET['merci']) && $_SERVER['REQUEST_METHOD'] === 'GET',
], [
    'title'       => seo_title($item['title'] . ' · Seveo ' . html_entity_decode($pole['short'][0])),
    'description' => seo_desc($item['summary'] !== '' ? $item['summary'] : (string)$item['description'], [
        'Découvrez cette référence du pôle Seveo ' . html_entity_decode($pole['short'][0]) . ' et envoyez une demande de réservation en ligne.',
        'Demande de réservation en ligne.',
    ]),
    'canonical'   => '/produit.php?id=' . (int)$item['id'],
    'image'       => $images ? image_url($images[0]['file']) : pole_image($slug),
    'current'     => $slug,
    'main_attrs'  => ' style="--hue:var(' . $pole['hue'] . ')"',
]);

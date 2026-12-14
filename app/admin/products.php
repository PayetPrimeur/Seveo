<?php
require_admin();
$poles = poles();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $item = item_get((int)($_POST['id'] ?? 0));
    if (($_POST['do'] ?? '') === 'delete' && $item) {
        item_delete((int)$item['id']);
        flash('Produit « ' . $item['title'] . ' » supprimé.');
    }
    redirect('/admin/produits.php');
}

$fp = (string)($_GET['pole'] ?? '');
$fc = (int)($_GET['cat'] ?? 0);
$fs = (string)($_GET['status'] ?? '');
$where = []; $args = [];
if (isset($poles[$fp])) { $where[] = 'i.pole = ?'; $args[] = $fp; } else { $fp = ''; }
if ($fc > 0 && ($c = category_get($fc)) && ($fp === '' || $c['pole'] === $fp)) { $where[] = 'i.category_id = ?'; $args[] = $fc; } else { $fc = 0; }
if (in_array($fs, ['published', 'hidden'], true)) { $where[] = 'i.status = ?'; $args[] = $fs; } else { $fs = ''; }

$st = $pdo->prepare('SELECT i.*, c.name AS cat_name,
        (SELECT file FROM item_images m WHERE m.item_id = i.id ORDER BY m.position, m.id LIMIT 1) AS cover
        FROM items i JOIN categories c ON c.id = i.category_id'
        . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY i.created_at DESC, i.id DESC');
$st->execute($args);

$cats = [];
foreach ($poles as $slug => $p) $cats[$slug] = categories_of($slug);

admin_render('products', ['items' => $st->fetchAll(), 'poles' => $poles, 'cats' => $cats, 'fp' => $fp, 'fc' => $fc, 'fs' => $fs, 'flash' => flash_pull()], 'Produits');

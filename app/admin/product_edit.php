<?php
require_admin();
$poles = poles();
$pdo = db();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$item = $id > 0 ? item_get($id) : null;
if ($id > 0 && !$item) { flash('Ce produit n’existe plus.'); redirect('/admin/produits.php'); }

$errors = [];
$form = [
    'category_id' => (int)($item['category_id'] ?? ($_GET['cat'] ?? 0)),
    'title'       => $item['title'] ?? '',
    'maker'       => $item['maker'] ?? '',
    'price'       => $item ? price_input($item['price']) : '',
    'summary'     => $item['summary'] ?? '',
    'description' => $item['description'] ?? '',
    'specs'       => $item ? specs_to_text(specs_decode($item['specs'])) : '',
    'status'      => $item['status'] ?? 'published',
    'title_en'       => $item['title_en'] ?? '',
    'summary_en'     => $item['summary_en'] ?? '',
    'description_en' => $item['description_en'] ?? '',
    'specs_en'       => $item ? specs_to_text(specs_decode($item['specs_en'] ?? '')) : '',
];
if (!$item && $form['category_id'] > 0 && !category_get($form['category_id'])) $form['category_id'] = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        flash('Envoi trop volumineux pour le serveur (limite : ' . ini_get('post_max_size') . '). Ajoutez moins de photos à la fois.');
        redirect($item ? '/admin/produit.php?id=' . $item['id'] : '/admin/produit.php');
    }
    csrf_check();
    $do = (string)($_POST['do'] ?? 'save');

    if ($item && in_array($do, ['photo_up', 'photo_down', 'photo_delete'], true)) {
        $imgId = (int)($_POST['image'] ?? 0);
        item_images_renumber((int)$item['id']);
        $imgs = item_images((int)$item['id']);
        $idx = null;
        foreach ($imgs as $i => $im) if ((int)$im['id'] === $imgId) $idx = $i;
        if ($idx !== null) {
            if ($do === 'photo_delete') {
                $pdo->prepare('DELETE FROM item_images WHERE id = ? AND item_id = ?')->execute([$imgId, $item['id']]);
                image_delete_files($imgs[$idx]['file']);
                item_images_renumber((int)$item['id']);
                flash('Photo supprimée.');
            } else {
                $j = $do === 'photo_up' ? $idx - 1 : $idx + 1;
                if (isset($imgs[$j])) {
                    $up = $pdo->prepare('UPDATE item_images SET position = ? WHERE id = ?');
                    $up->execute([$j, $imgs[$idx]['id']]);
                    $up->execute([$idx, $imgs[$j]['id']]);
                }
            }
            $pdo->prepare('UPDATE items SET updated_at = ? WHERE id = ?')->execute([now(), $item['id']]);
        }
        redirect('/admin/produit.php?id=' . $item['id'] . '#photos');
    }

    $form['category_id'] = (int)($_POST['category_id'] ?? 0);
    $form['title']       = trim((string)($_POST['title'] ?? ''));
    $form['maker']       = trim((string)($_POST['maker'] ?? ''));
    $form['price']       = trim((string)($_POST['price'] ?? ''));
    $form['summary']     = trim((string)($_POST['summary'] ?? ''));
    $form['description'] = trim((string)($_POST['description'] ?? ''));
    $form['specs']       = (string)($_POST['specs'] ?? '');
    $form['status']      = ($_POST['status'] ?? '') === 'hidden' ? 'hidden' : 'published';
    $form['title_en']       = trim((string)($_POST['title_en'] ?? ''));
    $form['summary_en']     = trim((string)($_POST['summary_en'] ?? ''));
    $form['description_en'] = trim((string)($_POST['description_en'] ?? ''));
    $form['specs_en']       = (string)($_POST['specs_en'] ?? '');

    $cat = category_get($form['category_id']);
    if (!$cat) $errors['category_id'] = 'Choisissez une catégorie.';
    if ($form['title'] === '') $errors['title'] = 'Le titre est obligatoire.';
    elseif (mb_strlen($form['title']) > 150) $errors['title'] = 'Titre trop long (150 caractères maximum).';
    if (mb_strlen($form['maker']) > 120) $errors['maker'] = 'Nom trop long (120 caractères maximum).';
    $price = price_parse($form['price']);
    if ($price === false) $errors['price'] = 'Prix invalide (exemples : 25 ou 24,90).';
    if (mb_strlen($form['summary']) > 300) $errors['summary'] = 'Description courte trop longue (300 caractères maximum).';
    if (mb_strlen($form['description']) > 10000) $errors['description'] = 'Description trop longue (10 000 caractères maximum).';
    $specs = specs_parse($form['specs']);
    if (mb_strlen($form['title_en']) > 150) $errors['title_en'] = 'English title too long (150 characters maximum).';
    if (mb_strlen($form['summary_en']) > 300) $errors['summary_en'] = 'English summary too long (300 characters maximum).';
    if (mb_strlen($form['description_en']) > 10000) $errors['description_en'] = 'English description too long (10,000 characters maximum).';
    $specsEn = specs_parse($form['specs_en']);

    if (!$errors) {
        $specsJson = json_encode($specs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $args = [$cat['pole'], $cat['id'], $form['title'], $form['maker'], $form['summary'], $form['description'], $specsJson, $price, $form['status'], now()];
        $en = [$form['title_en'], $form['summary_en'], $form['description_en'], json_encode($specsEn, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)];
        if ($item) {
            $pdo->prepare('UPDATE items SET pole=?, category_id=?, title=?, maker=?, summary=?, description=?, specs=?, price=?, status=?, updated_at=?, title_en=?, summary_en=?, description_en=?, specs_en=? WHERE id=?')
                ->execute([...$args, ...$en, $item['id']]);
            $itemId = (int)$item['id'];
        } else {
            $pdo->prepare('INSERT INTO items (pole, category_id, title, maker, summary, description, specs, price, status, updated_at, created_at, title_en, summary_en, description_en, specs_en) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([...$args, now(), ...$en]);
            $itemId = (int)$pdo->lastInsertId();
        }

        $msgs = [];
        $files = $_FILES['photos'] ?? null;
        $got = 0; $added = 0;
        if ($files && is_array($files['name'])) {
            $existing = count(item_images($itemId));
            $pos = $existing;
            $ins = $pdo->prepare('INSERT INTO item_images (item_id, file, position, created_at) VALUES (?,?,?,?)');
            foreach ($files['name'] as $k => $name) {
                if ((int)$files['error'][$k] === UPLOAD_ERR_NO_FILE) continue;
                $got++;
                if ($existing + $added >= IMG_MAX_PER_ITEM) { $msgs[] = 'Maximum ' . IMG_MAX_PER_ITEM . ' photos par produit : les suivantes n’ont pas été ajoutées.'; break; }
                [$file, $err] = image_process((string)$files['tmp_name'][$k], (int)$files['error'][$k], (string)$name);
                if ($err) { $msgs[] = $err; continue; }
                $ins->execute([$itemId, $file, $pos++, now()]);
                $added++;
            }
        }
        $msg = ($item ? 'Produit enregistré.' : 'Produit créé.') . ($added ? ' ' . $added . ' photo(s) ajoutée(s).' : '');
        if ($msgs) $msg .= ' ⚠ ' . implode(' ', $msgs);
        flash($msg);
        redirect('/admin/produit.php?id=' . $itemId . ($got ? '#photos' : ''));
    }
}

$groups = [];
foreach ($poles as $slug => $p) $groups[$slug] = categories_of($slug);
$images = $item ? item_images((int)$item['id']) : [];
admin_render('product_edit', [
    'item' => $item, 'form' => $form, 'errors' => $errors, 'poles' => $poles, 'groups' => $groups,
    'images' => $images, 'flash' => flash_pull(),
], $item ? 'Modifier un produit' : 'Nouveau produit');

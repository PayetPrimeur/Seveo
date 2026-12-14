<?php
require_admin();
$poles = poles();
$errors = [];
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $do = (string)($_POST['do'] ?? '');
    $pole = (string)($_POST['pole'] ?? '');
    $cat = category_get((int)($_POST['id'] ?? 0));

    if ($do === 'add' && isset($poles[$pole])) {
        [$name, $slug, $err] = category_check_name($pole, (string)($_POST['name'] ?? ''));
        [$nameEn, $errEn] = en_short((string)($_POST['name_en'] ?? ''), 60, 'Nom anglais');
        $err = $err ?? $errEn;
        if ($err) {
            $errors['add:' . $pole] = $err;
        } else {
            $max = (int)$pdo->query('SELECT COALESCE(MAX(position),0) FROM categories')->fetchColumn();
            $pdo->prepare('INSERT INTO categories (pole, name, name_en, slug, is_default, position, created_at) VALUES (?,?,?,?,0,?,?)')
                ->execute([$pole, $name, $nameEn, $slug, $max + 1, now()]);
            flash('Catégorie « ' . $name . ' » créée.');
            redirect('/admin/categories.php#' . $pole);
        }
    } elseif ($do === 'rename' && $cat) {
        [$name, $slug, $err] = category_check_name($cat['pole'], (string)($_POST['name'] ?? ''), (int)$cat['id']);
        [$nameEn, $errEn] = en_short((string)($_POST['name_en'] ?? ''), 60, 'Nom anglais');
        $err = $err ?? $errEn;
        if ($err) {
            $errors['cat:' . $cat['id']] = $err;
        } else {
            $pdo->prepare('UPDATE categories SET name = ?, name_en = ?, slug = ? WHERE id = ?')->execute([$name, $nameEn, $slug, $cat['id']]);
            flash('Catégorie renommée en « ' . $name . ' ».');
            redirect('/admin/categories.php#' . $cat['pole']);
        }
    } elseif ($do === 'delete' && $cat) {
        if ((int)$cat['is_default'] === 1) {
            $errors['cat:' . $cat['id']] = 'La catégorie principale d’un pôle ne peut pas être supprimée (mais vous pouvez la renommer).';
        } else {
            $default = category_default_id($cat['pole']);
            $pdo->beginTransaction();
            $moved = $pdo->prepare('UPDATE items SET category_id = ?, updated_at = ? WHERE category_id = ?');
            $moved->execute([$default, now(), $cat['id']]);
            $n = $moved->rowCount();
            $pdo->prepare('DELETE FROM categories WHERE id = ? AND is_default = 0')->execute([$cat['id']]);
            $pdo->commit();
            $dn = category_get($default)['name'] ?? '';
            flash('Catégorie « ' . $cat['name'] . ' » supprimée.' . ($n > 0 ? ' ' . $n . ' produit(s) déplacé(s) vers « ' . $dn . ' ».' : ''));
            redirect('/admin/categories.php#' . $cat['pole']);
        }
    }
}

$data = [];
foreach ($poles as $slug => $p) $data[$slug] = categories_of($slug);
admin_render('categories', ['poles' => $poles, 'data' => $data, 'errors' => $errors, 'flash' => flash_pull(), 'old' => $_POST], 'Catégories');

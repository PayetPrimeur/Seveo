<?php
require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $do = (string)($_POST['do'] ?? '');
    if ($do === 'done' || $do === 'new') {
        $pdo->prepare('UPDATE reservations SET status = ? WHERE id = ?')->execute([$do, $id]);
    } elseif ($do === 'delete') {
        $pdo->prepare('DELETE FROM reservations WHERE id = ?')->execute([$id]);
        flash('Demande supprimée.');
    }
    redirect('/admin/demandes.php' . (($_POST['f'] ?? '') === 'new' ? '?status=new' : ''));
}

$only = ($_GET['status'] ?? '') === 'new';
$rows = $pdo->query('SELECT r.*, i.pole FROM reservations r LEFT JOIN items i ON i.id = r.item_id'
    . ($only ? " WHERE r.status = 'new'" : '') . ' ORDER BY r.created_at DESC, r.id DESC LIMIT 300')->fetchAll();
admin_render('reservations', ['rows' => $rows, 'only' => $only, 'flash' => flash_pull()], 'Demandes');

<?php
$pdo = db();
$counts = [
    'items'        => (int)$pdo->query('SELECT COUNT(*) FROM items')->fetchColumn(),
    'categories'   => (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    'messages'     => (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn(),
    'reservations' => (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'new'")->fetchColumn(),
];
admin_render('dashboard', ['counts' => $counts, 'flash' => flash_pull()], 'Tableau de bord');

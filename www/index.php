<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$contact = ['ok' => false, 'errors' => [], 'form' => contact_blank()];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact = contact_handle();
    if ($contact['ok']) { header('Location: /?merci=1#contact'); exit; }
}

render('home', ['poles' => poles(), 'contact' => $contact, 'thanks' => isset($_GET['merci']) && $_SERVER['REQUEST_METHOD'] === 'GET'], seo_for('home') + [
    'current'     => 'home',
]);

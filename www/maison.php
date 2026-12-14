<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

render('maison', [], seo_for('maison') + [
    'current'     => 'maison',
]);

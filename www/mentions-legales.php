<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

render('legal_mentions', [], seo_for('mentions') + ['current' => 'mentions']);

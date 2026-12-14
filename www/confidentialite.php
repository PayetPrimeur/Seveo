<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

render('legal_privacy', [], seo_for('confidentialite') + ['current' => 'confidentialite']);

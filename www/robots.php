<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\nDisallow: /admin/\nSitemap: " . rtrim((string)config('site_url', ''), '/') . "/sitemap.xml\n";

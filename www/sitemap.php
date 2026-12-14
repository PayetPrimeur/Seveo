<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$base = rtrim((string)config('site_url', ''), '/');
$urls = ['/', '/la-maison', '/contact'];
foreach (array_keys(poles()) as $s) $urls[] = '/' . $s;
foreach (array_keys(seo_keywords()) as $k) foreach (array_keys(seo_cities()) as $c) if (seo_page_exists($k, $c)) $urls[] = seo_page_url($k, $c);
$urls[] = '/mentions-legales';
$urls[] = '/confidentialite';

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) echo '  <url><loc>' . e($base . $u) . '</loc></url>' . "\n";
echo '</urlset>' . "\n";

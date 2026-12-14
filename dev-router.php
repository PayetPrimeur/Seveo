<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$file = __DIR__ . '/www' . $path;
if ($path !== '/' && is_file($file) && !str_starts_with(basename($file), '.')) return false;
if (is_dir($file) && is_file(rtrim($file, '/') . '/index.php')) {
    $_SERVER['SCRIPT_NAME'] = rtrim($path, '/') . '/index.php';
    require rtrim($file, '/') . '/index.php';
    return true;
}
if (preg_match('#^/aqua/?$#', $path)) { header('Location: /environnement', true, 301); return true; }
if (preg_match('#^/(bien-etre|living)/?$#', $path)) { header('Location: /', true, 301); return true; }
if (preg_match('#^/(wine|terra|environnement)/?$#', $path, $m)) { $_GET['p'] = $m[1]; require __DIR__ . '/www/pole.php'; return true; }
if (preg_match('#^/la-maison/?$#', $path)) { require __DIR__ . '/www/maison.php'; return true; }
if (preg_match('#^/contact/?$#', $path)) { require __DIR__ . '/www/contact.php'; return true; }
if (preg_match('#^/(mentions-legales|confidentialite)/?$#', $path, $m)) { require __DIR__ . '/www/' . $m[1] . '.php'; return true; }
if ($path === '/sitemap.xml') { require __DIR__ . '/www/sitemap.php'; return true; }
if ($path === '/robots.txt') { require __DIR__ . '/www/robots.php'; return true; }
if (preg_match('#^/([a-z-]+)/(bordeaux|chablis|bourgogne|loire)/?$#', $path, $m)) { $_GET['k'] = $m[1]; $_GET['v'] = $m[2]; require __DIR__ . '/www/seo.php'; return true; }
if ($path === '/') { require __DIR__ . '/www/index.php'; return true; }
require __DIR__ . '/www/404.php';
return true;

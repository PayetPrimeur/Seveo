<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$k = (string)($_GET['k'] ?? '');
$c = (string)($_GET['v'] ?? '');
if (!seo_page_exists($k, $c)) not_found();

$kw   = seo_keywords()[$k];
$city = seo_cities()[$c];
$pole = poles()[$kw['pole']];

render('seo', ['k' => $k, 'c' => $c, 'kw' => $kw, 'city' => $city, 'pole' => $pole, 'paras' => preg_split('/\n\s*\n/', seo_text($k, $c))], seo_page_meta($k, $c) + [
    'current'    => 'seo',
    'image'      => pole_image($kw['pole']),
    'main_attrs' => ' style="--hue:var(' . $pole['hue'] . ')"',
]);

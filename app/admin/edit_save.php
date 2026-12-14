<?php
require_admin();
header('Content-Type: application/json; charset=utf-8');

function ve_out(array $d, int $code = 200): never
{
    http_response_code($code);
    echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') ve_out(['error' => 'Méthode non autorisée.'], 405);
session_start_secure();
if (empty($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], (string)($_POST['_csrf'] ?? ''))) {
    ve_out(['error' => 'Session expirée : rechargez la page et recommencez.'], 403);
}

$do = (string)($_POST['do'] ?? '');
$slot = (string)($_POST['slot'] ?? '');

if ($do === 'text') {
    $fr = trim((string)($_POST['fr'] ?? ''));
    $en = trim((string)($_POST['en'] ?? ''));

    if (preg_match('/^seo\.([a-z0-9-]+)\.([a-z0-9-]+)$/', $slot, $m) && isset(seo_keywords()[$m[1]]) && isset(seo_cities()[$m[2]])) {
        [, $k, $c] = $m;
        $fr = preg_replace("/\r\n?/", "\n", $fr);
        $n = mb_strlen(str_replace(["\r", "\n", '*'], '', $fr));
        if ($n < SEO_TEXT_MIN) ve_out(['error' => 'Texte trop court : ' . $n . ' caractères (minimum ' . SEO_TEXT_MIN . ').'], 422);
        if ($n > SEO_TEXT_MAX) ve_out(['error' => 'Texte trop long : ' . $n . ' caractères (maximum ' . SEO_TEXT_MAX . ').'], 422);
        $default = trim((string)(seo_texts()[$k][$c] ?? ''));
        if ($fr === $default) site_text_reset($slot); else site_text_save($slot, $fr, '');
        $html = '';
        foreach (preg_split('/\n\s*\n/', $fr) as $p) $html .= '<p>' . text_html($p) . '</p>';
        ve_out(['ok' => true, 'html' => $html, 'rawFr' => $fr]);
    }

    $defs = site_text_defs();
    if (!isset($defs[$slot])) ve_out(['error' => 'Texte inconnu.'], 404);
    $d = $defs[$slot];
    if (!$d['long']) { $fr = preg_replace('/\s+/u', ' ', $fr); $en = preg_replace('/\s+/u', ' ', $en); }
    if ($fr === '') ve_out(['error' => 'Le texte français ne peut pas être vide.'], 422);
    $lf = mb_strlen(str_replace('*', '', $fr));
    $le = mb_strlen(str_replace('*', '', $en));
    if ($lf > $d['max']) ve_out(['error' => 'Texte français trop long : ' . $lf . ' caractères (maximum ' . $d['max'] . ').'], 422);
    if ($le > $d['max']) ve_out(['error' => 'Texte anglais trop long : ' . $le . ' caractères (maximum ' . $d['max'] . ').'], 422);
    if ($fr === $d['fr'] && $en === $d['en']) site_text_reset($slot); else site_text_save($slot, $fr, $en);
    [$cf, $ce] = site_text($slot);
    ve_out(['ok' => true, 'fr' => text_html($cf), 'en' => text_html($ce), 'rawFr' => $cf, 'rawEn' => $ce]);
}

if (in_array($do, ['icon', 'icon_upload', 'icon_reset'], true)) {
    $defs = site_text_defs();
    if (!preg_match('/_icon$/', $slot) || !isset($defs[$slot])) ve_out(['error' => 'Icône inconnue.'], 404);
    if ($do === 'icon_reset') {
        site_image_reset($slot);
        site_text_reset($slot);
    } elseif ($do === 'icon_upload') {
        $f = $_FILES['photo'] ?? null;
        if (!$f || (int)$f['error'] === UPLOAD_ERR_NO_FILE) ve_out(['error' => 'Choisissez d’abord une image.'], 422);
        [$file, $err] = logo_process($f, 256);
        if ($err) ve_out(['error' => str_replace(['un logo', 'du logo', 'Logo'], ['une image', 'de l’image', 'Image'], $err)], 422);
        site_image_set($slot, $file);
    } else {
        $key = (string)($_POST['icon'] ?? '');
        if (!isset(icon_choices()[$key])) ve_out(['error' => 'Choisissez une icône de la liste.'], 422);
        site_image_reset($slot);
        if ($key === $defs[$slot]['fr']) site_text_reset($slot); else site_text_save($slot, $key, $key);
    }
    ve_out(['ok' => true, 'html' => icon_html($slot)]);
}

if ($do === 'image' || $do === 'image_reset') {
    $slots = site_image_slots();
    if (!isset($slots[$slot]) || !preg_match('/^(pole|home-panel|founder|seo)-/', $slot)) ve_out(['error' => 'Photo inconnue.'], 404);
    if ($do === 'image_reset') {
        site_image_reset($slot);
        ve_out(['ok' => true, 'url' => site_image($slot)]);
    }
    $f = $_FILES['photo'] ?? null;
    if (!$f || (int)$f['error'] === UPLOAD_ERR_NO_FILE) ve_out(['error' => 'Choisissez d’abord une photo.'], 422);
    [$file, $err] = image_process((string)$f['tmp_name'], (int)$f['error'], (string)$f['name']);
    if ($err) ve_out(['error' => $err], 422);
    site_image_set($slot, $file);
    ve_out(['ok' => true, 'url' => site_image($slot)]);
}

ve_out(['error' => 'Action inconnue.'], 400);

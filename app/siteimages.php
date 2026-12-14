<?php
declare(strict_types=1);

function site_image_slots(): array
{
    $s = [];
    foreach (poles() as $slug => $p) {
        $s['pole-' . $slug] = [
            'group' => 'Les pôles', 'label' => 'Seveo ' . html_entity_decode($p['short'][0]),
            'default' => '/assets/' . $p['image'], 'fallback' => null,
            'hint' => 'Photo horizontale. Affichée en haut de la page du pôle et dans les blocs « autres pôles ».',
        ];
        $n = 'Seveo ' . html_entity_decode($p['short'][0]);
        $s['home-panel-' . $slug] = [
            'group' => 'Accueil', 'label' => 'Panneau : ' . $n, 'default' => null, 'fallback' => 'pole-' . $slug,
            'hint' => 'Grande photo de fond du panneau du pôle sur l’accueil. Sans photo, celle de la page du pôle est utilisée.',
        ];
    }
    $s['founder-damien'] = ['group' => 'La maison', 'label' => 'Portrait de Damien', 'default' => '/assets/damien.jpg', 'fallback' => null, 'hint' => 'Photo verticale (portrait), le visage au centre.'];
    $s['founder-sacha']  = ['group' => 'La maison', 'label' => 'Portrait de Sacha',  'default' => '/assets/sacha.jpg',  'fallback' => null, 'hint' => 'Photo verticale (portrait), le visage au centre.'];
    foreach (seo_keywords() as $k => $kw) {
        $s['seo-' . $k] = [
            'group' => 'Pages de référencement', 'label' => $kw['label'],
            'default' => null, 'fallback' => 'pole-' . $kw['pole'],
            'hint' => 'Petite image sous le bouton « Nous contacter » des pages « ' . $kw['label'] . ' ». Sans photo, celle du pôle est utilisée.',
        ];
    }
    return $s;
}

function site_images_map(bool $reload = false): array
{
    static $map = null;
    if ($map === null || $reload) {
        $map = [];
        try {
            foreach (db()->query('SELECT slot, file FROM site_images') as $r) {
                if (image_name_ok((string)$r['file']) || media_name_ok((string)$r['file']) || logo_name_ok((string)$r['file'])) $map[$r['slot']] = $r['file'];
            }
        } catch (Throwable) {
            $map = [];
        }
    }
    return $map;
}

function site_image(string $slot): string
{
    $slots = site_image_slots();
    $map = site_images_map();
    if (isset($map[$slot])) return image_url($map[$slot]);
    $d = $slots[$slot] ?? null;
    if (!$d) return '/assets/hero-grapes.jpg';
    if ($d['default'] !== null) return $d['default'];
    return site_image((string)$d['fallback']);
}

function pole_image(string $slug): string
{
    return site_image('pole-' . $slug);
}

function home_image(string $kind, string $slug): string
{
    return site_image('home-' . $kind . '-' . $slug);
}

function site_image_set(string $slot, string $file): void
{
    $pdo = db();
    $old = site_images_map(true)[$slot] ?? null;
    $pdo->prepare('DELETE FROM site_images WHERE slot = ?')->execute([$slot]);
    $pdo->prepare('INSERT INTO site_images (slot, file, updated_at) VALUES (?, ?, ?)')->execute([$slot, $file, now()]);
    if ($old) media_delete($old);
    site_images_map(true);
}

function site_image_reset(string $slot): void
{
    $old = site_images_map(true)[$slot] ?? null;
    db()->prepare('DELETE FROM site_images WHERE slot = ?')->execute([$slot]);
    if ($old) media_delete($old);
    site_images_map(true);
}

const VIDEO_MAX_BYTES = 15 * 1024 * 1024;

function media_name_ok(string $f): bool
{
    return $f === 'off' || (bool)preg_match('/^[a-f0-9]{24}\.(mp4|webm)$/', $f);
}

function media_delete(string $f): void
{
    if (image_name_ok($f)) { image_delete_files($f); return; }
    if (logo_name_ok($f)) { @unlink(uploads_dir() . '/' . $f); return; }
    if (preg_match('/^[a-f0-9]{24}\.(mp4|webm)$/', $f)) @unlink(uploads_dir() . '/' . $f);
}

function home_video(): ?array
{
    $f = site_images_map()['home-video'] ?? null;
    if ($f === 'off') return null;
    if ($f === null) return ['src' => '/assets/hero.mp4', 'type' => 'video/mp4'];
    return ['src' => '/uploads/' . $f, 'type' => str_ends_with($f, '.webm') ? 'video/webm' : 'video/mp4'];
}

function video_process(array $f): array
{
    $err = (int)($f['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($err !== UPLOAD_ERR_OK) return [null, upload_error_message($err)];
    $tmp = (string)$f['tmp_name'];
    if (!is_uploaded_file($tmp)) return [null, 'Fichier invalide.'];
    $size = (int)@filesize($tmp);
    if ($size <= 0) return [null, 'Fichier vide.'];
    if ($size > VIDEO_MAX_BYTES) return [null, 'Vidéo trop lourde (maximum 15 Mo). Compressez-la avant de l’envoyer.'];
    $ext = strtolower(pathinfo((string)$f['name'], PATHINFO_EXTENSION));
    $head = (string)@file_get_contents($tmp, false, null, 0, 12);
    $isMp4 = substr($head, 4, 4) === 'ftyp';
    $isWebm = substr($head, 0, 4) === "\x1A\x45\xDF\xA3";
    if (!(($ext === 'mp4' && $isMp4) || ($ext === 'webm' && $isWebm))) return [null, 'Format non accepté : envoyez une vidéo MP4 (H.264) ou WebM.'];
    $dir = uploads_dir();
    if (!is_dir($dir) || !is_writable($dir)) return [null, 'Le dossier des photos n’est pas accessible en écriture.'];
    $name = bin2hex(random_bytes(12)) . '.' . $ext;
    if (!move_uploaded_file($tmp, $dir . '/' . $name)) return [null, 'Enregistrement impossible.'];
    @chmod($dir . '/' . $name, 0644);
    return [$name, null];
}

function logo_name_ok(string $f): bool
{
    return (bool)preg_match('/^[a-f0-9]{24}\.png$/', $f);
}

function logo_mode(): string
{
    $m = site_text('logo.mode')[0] ?? 'text';
    return $m === 'image' && isset(site_images_map()['logo']) && logo_name_ok(site_images_map()['logo']) ? 'image' : 'text';
}

function logo_html(string $extra = '', bool $role = true): string
{
    $cls = 'logo' . ($extra !== '' ? ' ' . $extra : '');
    if (logo_mode() === 'image') {
        return '<img class="' . e($cls) . ' logo-img" src="/uploads/' . e(site_images_map()['logo']) . '" alt="D&amp;S Seveo">';
    }
    return '<svg class="' . e($cls) . '" viewBox="0 0 300 135"' . ($role ? ' role="img" aria-label="D&amp;S Seveo"' : '') . '><use href="#ds-seveo"></use></svg>';
}

function logo_process(array $f): array
{
    $err = (int)($f['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($err !== UPLOAD_ERR_OK) return [null, upload_error_message($err)];
    $tmp = (string)$f['tmp_name'];
    if (!is_uploaded_file($tmp) && !(defined('IMG_TEST_MODE') && IMG_TEST_MODE)) return [null, 'Fichier invalide.'];
    if (!extension_loaded('gd')) return [null, 'Le traitement des images n’est pas disponible sur ce serveur (extension GD manquante).'];
    $size = (int)@filesize($tmp);
    if ($size <= 0) return [null, 'Fichier vide.'];
    if ($size > 4 * 1024 * 1024) return [null, 'Logo trop lourd (4 Mo maximum).'];
    $info = @getimagesize($tmp);
    $types = [IMAGETYPE_JPEG => 'jpeg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if ($info === false || !isset($types[$info[2]])) return [null, 'Format non accepté : envoyez un logo en PNG (fond transparent de préférence), WebP ou JPG.'];
    [$w, $h] = $info;
    if ($w < 40 || $h < 20 || $w * $h > IMG_MAX_PIXELS) return [null, 'Dimensions du logo non valides.'];
    $loader = 'imagecreatefrom' . $types[$info[2]];
    if (!function_exists($loader)) return [null, 'Format non pris en charge par ce serveur.'];
    $src = @$loader($tmp);
    if (!$src) return [null, 'Image illisible ou abîmée.'];
    $max = 900;
    $r = min(1.0, $max / max($w, $h));
    $nw = max(1, (int)round($w * $r)); $nh = max(1, (int)round($h * $r));
    $dst = imagecreatetruecolor($nw, $nh);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    $dir = uploads_dir();
    if (!is_dir($dir) || !is_writable($dir)) return [null, 'Le dossier des images n’est pas accessible en écriture.'];
    $name = bin2hex(random_bytes(12)) . '.png';
    $ok = imagepng($dst, $dir . '/' . $name, 7);
    unset($src, $dst);
    return $ok ? [$name, null] : [null, 'Enregistrement impossible.'];
}

function logo_sprite(): string
{
    return <<<'SVG'
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="ds-seveo" viewBox="0 0 300 135">
    <text x="153" y="36" font-size="30" text-anchor="middle" fill="currentColor" letter-spacing="6" font-family="'Josefin Sans', Jost, Futura, sans-serif" font-weight="300">D&amp;S</text>
    <text x="150" y="116" font-size="68" text-anchor="middle" fill="currentColor" textLength="252" lengthAdjust="spacing" font-family="'Josefin Sans', Jost, Futura, sans-serif" font-weight="600">SEVEO</text>
  </symbol>
</svg>
SVG;
}

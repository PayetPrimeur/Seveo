<?php
require_admin();
$defs = site_text_defs();
$imgSlots = site_image_slots();
$cities = seo_cities();
$errors = [];
$old = ['fr' => [], 'en' => []];
$videoError = null;
$logoError = null;

$sections = [];
$sections['logo'] = ['title' => 'Logo', 'prefix' => [], 'photos' => [], 'logo' => true];
$sections['accueil'] = ['title' => 'Accueil', 'prefix' => ['home.'], 'photos' => array_merge(...array_map(fn($s) => ['home-panel-' . $s], array_keys(poles()))), 'video' => true];
$sections['maison'] = ['title' => 'La maison', 'prefix' => ['maison.'], 'photos' => ['founder-damien', 'founder-sacha']];
$sections['contact'] = ['title' => 'Contact', 'prefix' => ['contact.'], 'photos' => []];
$sections['communs'] = ['title' => 'Blocs communs', 'prefix' => ['quals.', 'cta.'], 'photos' => [], 'note' => 'Engagements (accueil et La maison) et bandeau « Parlons de votre projet » en bas des pages.'];
foreach (poles() as $slug => $p) {
    $sections[$slug] = ['title' => 'Seveo ' . html_entity_decode($p['short'][0]), 'prefix' => ['pole.' . $slug . '.'], 'photos' => ['pole-' . $slug], 'note' => 'La photo du pôle sert sur l’accueil, dans les blocs « autres pôles » et en haut de la page du pôle.'];
}
foreach ($sections as $id => &$sec) {
    $sec['slots'] = [];
    foreach ($defs as $slot => $d) foreach ($sec['prefix'] as $pre) if (str_starts_with($slot, $pre)) $sec['slots'][] = $slot;
}
unset($sec);

$seoGroups = [];
foreach (seo_keywords() as $k => $kw) {
    $seoGroups['seo-' . $k] = [];
    foreach ($cities as $c => $city) $seoGroups['seo-' . $k][] = 'seo.' . $k . '.' . $c;
}

function content_len_seo(string $t): int
{
    return mb_strlen(str_replace(["\r", "\n", '*'], '', $t));
}

$openGroup = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $do = (string)($_POST['do'] ?? '');
    $go = fn(string $a) => redirect('/admin/contenu.php#' . $a);

    if ($do === 'logo_save') {
        $mode = ($_POST['logo_mode'] ?? 'text') === 'image' ? 'image' : 'text';
        $lf = $_FILES['logo'] ?? null;
        $has = isset(site_images_map()['logo']);
        if ($lf && (int)$lf['error'] !== UPLOAD_ERR_NO_FILE) {
            [$ln, $lerr] = logo_process($lf);
            if ($lerr) { $logoError = $lerr; }
            else { site_image_set('logo', $ln); $has = true; }
        }
        if (!$logoError && $mode === 'image' && !$has) $logoError = 'Choisissez d’abord le fichier de votre logo.';
        if (!$logoError) {
            if ($mode === 'text') site_text_reset('logo.mode'); else site_text_save('logo.mode', 'image', '');
            flash($mode === 'image' ? 'Logo image enregistré.' : 'Logo texte rétabli.');
            $go('logo');
        }
        $openGroup = 'logo';
    }
    if ($do === 'logo_remove') { site_image_reset('logo'); site_text_reset('logo.mode'); flash('Logo image supprimé : le logo texte s’affiche.'); $go('logo'); }
    if ($do === 'video_reset') { site_image_reset('home-video'); flash('Vidéo d’origine rétablie.'); $go('accueil'); }
    if ($do === 'video_off') { site_image_set('home-video', 'off'); flash('Vidéo retirée : la photo de la bannière s’affiche.'); $go('accueil'); }
    if ($do === 'video_upload') {
        $vf = $_FILES['video'] ?? null;
        if (!$vf || (int)$vf['error'] === UPLOAD_ERR_NO_FILE) {
            $videoError = 'Choisissez d’abord une vidéo.';
        } else {
            [$vn, $verr] = video_process($vf);
            if ($verr) $videoError = $verr; else { site_image_set('home-video', $vn); flash('Vidéo de la bannière mise à jour.'); $go('accueil'); }
        }
        $openGroup = 'accueil';
    } elseif (isset($_POST['slot'])) {
        $slot = (string)$_POST['slot'];
        if (!isset($imgSlots[$slot])) redirect('/admin/contenu.php');
        if ($do === 'reset') {
            site_image_reset($slot);
            flash('Photo d’origine rétablie pour « ' . $imgSlots[$slot]['label'] . ' ».');
            $go($slot);
        }
        $f = $_FILES['photo'] ?? null;
        if (!$f || (int)$f['error'] === UPLOAD_ERR_NO_FILE) {
            $errors['img:' . $slot] = 'Choisissez d’abord une photo.';
        } else {
            [$file, $err] = image_process((string)$f['tmp_name'], (int)$f['error'], (string)$f['name']);
            if ($err) {
                $errors['img:' . $slot] = $err;
            } else {
                site_image_set($slot, $file);
                flash('Photo mise à jour : « ' . $imgSlots[$slot]['label'] . ' ».');
                $go($slot);
            }
        }
        $openGroup = $slot;
    } elseif (isset($_POST['group'])) {
        $gid = (string)$_POST['group'];
        $isSeo = isset($seoGroups[$gid]);
        $slots = $isSeo ? $seoGroups[$gid] : ($sections[$gid]['slots'] ?? []);
        if (!$slots) redirect('/admin/contenu.php');

        $resetSlot = (string)($_POST['reset'] ?? '');
        if ($resetSlot !== '' && in_array($resetSlot, $slots, true)) {
            site_text_reset($resetSlot);
            flash('Texte d’origine rétabli.');
            $go($gid);
        }

        $todo = [];
        foreach ($slots as $slot) {
            $fr = trim((string)($_POST['fr'][$slot] ?? ''));
            $en = trim((string)($_POST['en'][$slot] ?? ''));
            $old['fr'][$slot] = $fr; $old['en'][$slot] = $en;
            if ($isSeo) {
                $n = content_len_seo($fr);
                if ($n < SEO_TEXT_MIN) { $errors[$slot] = 'Texte trop court : ' . $n . ' caractères (minimum ' . SEO_TEXT_MIN . ').'; continue; }
                if ($n > SEO_TEXT_MAX) { $errors[$slot] = 'Texte trop long : ' . $n . ' caractères (maximum ' . SEO_TEXT_MAX . ').'; continue; }
                $todo[$slot] = [preg_replace("/\r\n?/", "\n", $fr), ''];
                continue;
            }
            $d = $defs[$slot];
            if (str_ends_with($slot, '_icon')) {
                if (!isset(icon_choices()[$fr])) { $errors[$slot] = 'Choisissez une icône de la liste.'; continue; }
                $todo[$slot] = [$fr, $fr];
                continue;
            }
            if (!$d['long']) { $fr = preg_replace('/\s+/u', ' ', $fr); $en = preg_replace('/\s+/u', ' ', $en); }
            if ($fr === '') { $errors[$slot] = 'Le texte français ne peut pas être vide (utilisez « Texte d’origine » pour le rétablir).'; continue; }
            $lf = mb_strlen(str_replace('*', '', $fr)); $le = mb_strlen(str_replace('*', '', $en));
            if ($lf > $d['max']) { $errors[$slot] = 'Texte français trop long : ' . $lf . ' caractères (maximum ' . $d['max'] . ').'; continue; }
            if ($le > $d['max']) { $errors[$slot] = 'Texte anglais trop long : ' . $le . ' caractères (maximum ' . $d['max'] . ').'; continue; }
            $todo[$slot] = [$fr, $en];
        }
        if (!$errors) {
            $changed = 0;
            foreach ($todo as $slot => [$fr, $en]) {
                if ($isSeo) {
                    [, $k, $c] = explode('.', $slot);
                    $default = trim((string)(seo_texts()[$k][$c] ?? ''));
                    $current = seo_text($k, $c); $defaultEn = ''; $currentEn = '';
                } else {
                    $default = $defs[$slot]['fr']; $defaultEn = $defs[$slot]['en'];
                    [$current, $currentEn] = site_text($slot);
                }
                if ($fr === $current && ($isSeo || $en === $currentEn)) continue;
                if ($fr === $default && $en === $defaultEn) site_text_reset($slot); else site_text_save($slot, $fr, $en);
                $changed++;
            }
            flash($changed > 0 ? 'Textes enregistrés (' . $changed . ' modifié' . ($changed > 1 ? 's' : '') . ').' : 'Aucune modification.');
            $go($gid);
        }
        $openGroup = $gid;
    }
}

$imgMap = site_images_map(true);
admin_render('content', [
    'defs' => $defs, 'sections' => $sections, 'seoGroups' => $seoGroups, 'imgSlots' => $imgSlots, 'imgMap' => $imgMap,
    'errors' => $errors, 'logoError' => $logoError, 'old' => $old, 'videoError' => $videoError, 'videoCur' => $imgMap['home-video'] ?? null,
    'flash' => flash_pull(), 'openGroup' => $openGroup, 'cities' => $cities,
], 'Contenu du site');

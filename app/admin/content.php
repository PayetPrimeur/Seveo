<?php
require_admin();
$videoError = null;
$logoError = null;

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
    if ($do === 'video_reset') { site_image_reset('home-video'); flash('Vidéo d’origine rétablie.'); $go('video'); }
    if ($do === 'video_off') { site_image_set('home-video', 'off'); flash('Vidéo retirée : la photo de la bannière s’affiche.'); $go('video'); }
    if ($do === 'video_upload') {
        $vf = $_FILES['video'] ?? null;
        if (!$vf || (int)$vf['error'] === UPLOAD_ERR_NO_FILE) {
            $videoError = 'Choisissez d’abord une vidéo.';
        } else {
            [$vn, $verr] = video_process($vf);
            if ($verr) $videoError = $verr; else { site_image_set('home-video', $vn); flash('Vidéo de la bannière mise à jour.'); $go('video'); }
        }
        $openGroup = 'video';
    }
}

$imgMap = site_images_map(true);
admin_render('content', [
    'imgMap' => $imgMap, 'logoError' => $logoError, 'videoError' => $videoError, 'videoCur' => $imgMap['home-video'] ?? null,
    'flash' => flash_pull(),
], 'Logo et vidéo');

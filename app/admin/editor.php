<?php
require_admin();
$pages = [['/', 'Accueil'], ['/la-maison', 'La maison']];
foreach (poles() as $slug => $p) $pages[] = ['/' . $slug, 'Seveo ' . html_entity_decode($p['short'][0])];
$seoPages = [];
foreach (seo_keywords() as $k => $kw) foreach (seo_cities() as $c => $city) $seoPages[] = [seo_page_url($k, $c), $kw['label'] . ' · ' . ucfirst($c)];
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Contenu du site · Administration</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/editor.css')) ?>">
</head>
<body class="vs">
<header class="vs-bar">
  <a class="vs-back" href="/admin/">← Administration</a>
  <strong class="vs-title">Contenu du site</strong>
  <label class="vs-page">Page
    <select id="vs-page">
      <optgroup label="Pages">
        <?php foreach ($pages as [$u, $l]): ?><option value="<?= e($u) ?>"><?= e($l) ?></option><?php endforeach ?>
      </optgroup>
      <optgroup label="Pages de référencement">
        <?php foreach ($seoPages as [$u, $l]): ?><option value="<?= e($u) ?>"><?= e($l) ?></option><?php endforeach ?>
      </optgroup>
    </select>
  </label>
  <div class="vs-dev" role="group" aria-label="Aperçu">
    <button type="button" data-dev="desktop" aria-pressed="true">Ordinateur</button>
    <button type="button" data-dev="mobile" aria-pressed="false">Mobile</button>
  </div>
  <a class="vs-link" href="/admin/contenu.php">Logo et vidéo</a>
  <a class="vs-link" id="vs-view" href="/" target="_blank" rel="noopener">Voir le site</a>
  <span class="vs-hint">Cliquez sur un texte ou une photo pour le modifier. Les changements sont enregistrés tout de suite.</span>
</header>
<div class="vs-stage" id="vs-stage">
  <iframe id="vs-frame" src="/?edit=1" title="Aperçu du site"></iframe>
</div>
<script nonce="<?= CSP_NONCE ?>" src="<?= e(asset('js/editor-shell.js')) ?>"></script>
</body>
</html>

<div class="bar"><h1>Logo et vidéo</h1><a class="btn" href="/admin/editeur.php">Modifier les textes et les photos du site</a></div>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<p class="hint">Cette page sert uniquement au logo et à la vidéo de la bannière d’accueil. Les textes et les photos du site se modifient directement sur le site, dans « Contenu du site ».</p>

<section class="adm-sec adm-page" id="logo">
  <h2>Logo</h2>
  <form method="post" enctype="multipart/form-data" class="photo-card" id="logo-form">
    <?= csrf_field() ?><input type="hidden" name="do" value="logo_save">
    <div class="logo-preview"><?= logo_html('', false) ?></div>
    <fieldset class="logo-mode">
      <legend>Type de logo</legend>
      <label for="lm-text"><input type="radio" name="logo_mode" id="lm-text" value="text"<?= logo_mode() === 'text' ? ' checked' : '' ?>> Texte (« D&amp;S SEVEO » en lettres)</label>
      <label for="lm-image"><input type="radio" name="logo_mode" id="lm-image" value="image"<?= logo_mode() === 'image' ? ' checked' : '' ?>> Image (mon logo)</label>
    </fieldset>
    <p class="hint">Logo en PNG à fond transparent (idéal), WebP ou JPG, 4 Mo maximum. Il s’affiche dans l’en-tête, sur l’accueil et en bas de page. Un logo horizontal ou carré, d’au moins 400 pixels de large, donne le meilleur rendu.</p>
    <?php if ($logoError): ?><p class="err" role="alert"><?= e($logoError) ?></p><?php endif ?>
    <input type="file" name="logo" accept="image/png,image/webp,image/jpeg" aria-label="Fichier du logo">
    <div class="photo-actions">
      <button class="btn btn-save" type="submit">Enregistrer le logo</button>
      <?php if (isset($imgMap['logo'])): ?><button class="btn del" type="submit" name="do" value="logo_remove" formnovalidate>Supprimer l’image</button><?php endif ?>
    </div>
  </form>
</section>

<section class="adm-sec adm-page" id="accueil">
  <h2>Vidéo de la bannière d’accueil</h2>
  <form method="post" enctype="multipart/form-data" class="photo-card" id="video">
    <?= csrf_field() ?>
    <strong>Vidéo de la bannière</strong>
    <p class="hint">Vidéo MP4 (H.264) ou WebM, 15 Mo maximum (idéalement moins de 8 Mo pour que le site reste rapide), sans son, de 10 à 30 secondes en 1280 × 720. <?= $videoCur === 'off' ? 'Actuellement : aucune vidéo (la photo s’affiche).' : ($videoCur ? 'Actuellement : votre vidéo.' : 'Actuellement : vidéo provisoire fournie avec le site.') ?></p>
    <?php if ($videoError): ?><p class="err" role="alert"><?= e($videoError) ?></p><?php endif ?>
    <input type="file" name="video" accept="video/mp4,video/webm" aria-label="Nouvelle vidéo de la bannière">
    <div class="photo-actions">
      <button class="btn" name="do" value="video_upload" type="submit">Remplacer la vidéo</button>
      <?php if ($videoCur !== 'off'): ?><button class="btn del" name="do" value="video_off" type="submit" formnovalidate>Retirer la vidéo</button><?php endif ?>
      <?php if ($videoCur !== null): ?><button class="btn" name="do" value="video_reset" type="submit" formnovalidate>Vidéo d’origine</button><?php endif ?>
    </div>
  </form>
</section>

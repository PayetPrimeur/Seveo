<div class="bar"><h1>Produits</h1><a class="btn" href="/admin/produit.php">+ Nouveau produit</a></div>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>

<form method="get" class="filters">
  <label>Pôle
    <select name="pole" data-autosubmit="reset-cat">
      <option value="">Tous</option>
      <?php foreach ($poles as $slug => $p): ?><option value="<?= e($slug) ?>"<?= $fp === $slug ? ' selected' : '' ?>><?= html_entity_decode($p['short'][0]) ?></option><?php endforeach ?>
    </select></label>
  <label>Catégorie
    <select name="cat" data-autosubmit="1">
      <option value="0">Toutes</option>
      <?php foreach ($cats as $slug => $list): if ($fp !== '' && $fp !== $slug) continue; foreach ($list as $c): ?>
        <option value="<?= (int)$c['id'] ?>"<?= $fc === (int)$c['id'] ? ' selected' : '' ?>><?= $fp === '' ? e(html_entity_decode($poles[$slug]['short'][0]) . ' · ') : '' ?><?= e($c['name']) ?></option>
      <?php endforeach; endforeach ?>
    </select></label>
  <label>État
    <select name="status" data-autosubmit="1">
      <option value="">Tous</option>
      <option value="published"<?= $fs === 'published' ? ' selected' : '' ?>>Publiés</option>
      <option value="hidden"<?= $fs === 'hidden' ? ' selected' : '' ?>>Masqués</option>
    </select></label>
  <noscript><button class="btn" type="submit">Filtrer</button></noscript>
</form>

<?php if (!$items): ?>
  <p class="hint">Aucun produit pour le moment. Cliquez sur « Nouveau produit » pour commencer.</p>
<?php endif ?>
<?php foreach ($items as $it): ?>
<div class="row prow">
  <?php if ($it['cover']): ?><img src="<?= e(image_url($it['cover'], true)) ?>" alt="" loading="lazy"><?php else: ?><span class="noimg" aria-hidden="true">Sans photo</span><?php endif ?>
  <div>
    <strong><?= e($it['title']) ?></strong>
    <small><?= e(html_entity_decode($poles[$it['pole']]['short'][0] ?? $it['pole'])) ?> · <?= e($it['cat_name']) ?><?= $it['maker'] !== '' ? ' · ' . e($it['maker']) : '' ?></small>
    <small><?= $it['price'] !== null ? e(price_fmt($it['price'])) : 'Prix non indiqué' ?><?= $it['status'] === 'hidden' ? ' · <b class="tag-hidden">Masqué</b>' : '' ?><?= $it['title_en'] === '' ? ' · <span class="tag-noen">EN : à traduire</span>' : '' ?></small>
  </div>
  <div>
    <a class="btn" href="/admin/produit.php?id=<?= (int)$it['id'] ?>">Modifier</a>
    <form method="post" data-confirm-form="Supprimer définitivement « <?= e($it['title']) ?> » et ses photos ?">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
      <button class="btn del" name="do" value="delete" type="submit">Supprimer</button>
    </form>
  </div>
</div>
<?php endforeach ?>

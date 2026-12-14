<div class="bar"><h1>Catégories</h1><a class="btn" href="/admin/produits.php">Voir les produits</a></div>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<p class="hint">Le nom anglais est facultatif (sinon le français s’affiche). Chaque pôle a une catégorie principale (renommable, jamais supprimable). Créez-en d’autres pour séparer des produits du même pôle mais de types différents. Si vous supprimez une catégorie, ses produits passent dans la catégorie principale.</p>

<?php foreach ($poles as $slug => $p): ?>
<section class="adm-sec" id="<?= e($slug) ?>">
  <h2><?= html_entity_decode($p['short'][0]) ?></h2>
  <?php foreach ($data[$slug] as $c): $k = 'cat:' . $c['id']; ?>
  <div class="catrow">
    <form method="post" class="catform">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
      <input type="text" name="name" maxlength="60" required aria-label="Nom de la catégorie en français" placeholder="Français"
             value="<?= e(isset($errors[$k]) && ($old['id'] ?? '') == $c['id'] && isset($old['name']) ? $old['name'] : $c['name']) ?>">
      <input type="text" name="name_en" maxlength="60" aria-label="Nom de la catégorie en anglais" placeholder="English"
             value="<?= e(isset($errors[$k]) && ($old['id'] ?? '') == $c['id'] && isset($old['name_en']) ? $old['name_en'] : $c['name_en']) ?>">
      <button class="btn" name="do" value="rename" type="submit">Renommer</button>
    </form>
    <span class="catmeta"><?= (int)$c['n'] ?> produit<?= $c['n'] > 1 ? 's' : '' ?><?= $c['is_default'] ? ' · principale' : '' ?></span>
    <?php if (!$c['is_default']): ?>
    <form method="post" data-confirm-form="Supprimer la catégorie « <?= e($c['name']) ?> » ?<?= $c['n'] > 0 ? ' Ses ' . (int)$c['n'] . ' produit(s) seront déplacés dans la catégorie principale.' : '' ?>">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
      <button class="btn del" name="do" value="delete" type="submit">Supprimer</button>
    </form>
    <?php endif ?>
  </div>
  <?php if (isset($errors[$k])): ?><p class="err" role="alert"><?= e($errors[$k]) ?></p><?php endif ?>
  <?php endforeach ?>

  <form method="post" class="catform add">
    <?= csrf_field() ?><input type="hidden" name="pole" value="<?= e($slug) ?>">
    <input type="text" name="name" maxlength="60" required placeholder="Nouvelle catégorie…" aria-label="Nouvelle catégorie en français"
           value="<?= e(isset($errors['add:' . $slug]) ? ($old['name'] ?? '') : '') ?>">
    <input type="text" name="name_en" maxlength="60" placeholder="English name" aria-label="Nom anglais de la nouvelle catégorie"
           value="<?= e(isset($errors['add:' . $slug]) ? ($old['name_en'] ?? '') : '') ?>">
    <button class="btn" name="do" value="add" type="submit">Ajouter</button>
  </form>
  <?php if (isset($errors['add:' . $slug])): ?><p class="err" role="alert"><?= e($errors['add:' . $slug]) ?></p><?php endif ?>
</section>
<?php endforeach ?>

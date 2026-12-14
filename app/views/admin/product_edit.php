<?php
$max = IMG_MAX_PER_ITEM; ?>
<div class="bar"><h1><?= $item ? 'Modifier le produit' : 'Nouveau produit' ?></h1><a class="btn" href="/admin/produits.php">← Tous les produits</a></div>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<?php if ($errors): ?><p class="err" role="alert">Le produit n’est pas enregistré : corrigez les champs signalés ci-dessous<?= !$item ? ' (puis sélectionnez à nouveau vos photos)' : '' ?>.</p><?php endif ?>

<form method="post" enctype="multipart/form-data" class="pform">
  <?= csrf_field() ?>
  <input type="hidden" name="do" value="save">
  <?php if ($item): ?><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><?php endif ?>

  <label>Pôle et catégorie *
    <select name="category_id" required>
      <option value="">— Choisir —</option>
      <?php foreach ($poles as $slug => $p): ?>
        <optgroup label="<?= e(html_entity_decode($p['short'][0])) ?>">
          <?php foreach ($groups[$slug] as $c): ?>
            <option value="<?= (int)$c['id'] ?>"<?= $form['category_id'] === (int)$c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach ?>
        </optgroup>
      <?php endforeach ?>
    </select>
    <?php if (isset($errors['category_id'])): ?><span class="err"><?= e($errors['category_id']) ?></span><?php endif ?>
  </label>

  <div class="two">
    <label>Fabricant / producteur
      <input type="text" name="maker" maxlength="120" value="<?= e($form['maker']) ?>">
      <?php if (isset($errors['maker'])): ?><span class="err"><?= e($errors['maker']) ?></span><?php endif ?>
    </label>
    <label>Prix (€)
      <input type="text" name="price" inputmode="decimal" placeholder="ex. 24,90" value="<?= e($form['price']) ?>">
      <?php if (isset($errors['price'])): ?><span class="err"><?= e($errors['price']) ?></span><?php endif ?>
    </label>
  </div>

  <?php $enErr = isset($errors['title_en']) || isset($errors['summary_en']) || isset($errors['description_en']); ?>
  <div class="langtabs" data-tabs>
    <div class="tabbar" role="tablist" aria-label="Langue du texte">
      <button type="button" role="tab" id="tab-fr" aria-controls="pane-fr" aria-selected="<?= $enErr ? 'false' : 'true' ?>" data-tab="fr">Français</button>
      <button type="button" role="tab" id="tab-en" aria-controls="pane-en" aria-selected="<?= $enErr ? 'true' : 'false' ?>" data-tab="en">English<?= $form['title_en'] === '' ? ' <em class="tabwarn" title="Pas encore traduit">·</em>' : '' ?></button>
    </div>

    <div class="pane" id="pane-fr" role="tabpanel" aria-labelledby="tab-fr"<?= $enErr ? ' hidden' : '' ?>>
      <label>Titre *
        <input type="text" name="title" maxlength="150" required value="<?= e($form['title']) ?>">
        <?php if (isset($errors['title'])): ?><span class="err"><?= e($errors['title']) ?></span><?php endif ?>
      </label>

      <label>Description courte (affichée sur la carte, 300 caractères max.)
        <textarea name="summary" rows="2" maxlength="300"><?= e($form['summary']) ?></textarea>
        <?php if (isset($errors['summary'])): ?><span class="err"><?= e($errors['summary']) ?></span><?php endif ?>
      </label>

      <label>Description complète (fiche produit)
        <textarea name="description" rows="8"><?= e($form['description']) ?></textarea>
        <?php if (isset($errors['description'])): ?><span class="err"><?= e($errors['description']) ?></span><?php endif ?>
      </label>

      <label>Caractéristiques (une par ligne, sous la forme « Libellé : valeur »)
        <textarea name="specs" rows="5" placeholder="Capacité : 5 L&#10;Matière : inox"><?= e($form['specs']) ?></textarea>
      </label>

    </div>

    <div class="pane" id="pane-en" role="tabpanel" aria-labelledby="tab-en"<?= $enErr ? '' : ' hidden' ?>>
      <p class="hint">Texte affiché quand le visiteur choisit « EN ». Si un champ reste vide, le français s’affiche à la place.</p>
      <label>Title
        <input type="text" name="title_en" maxlength="150" value="<?= e($form['title_en']) ?>">
        <?php if (isset($errors['title_en'])): ?><span class="err"><?= e($errors['title_en']) ?></span><?php endif ?>
      </label>
      <label>Short description (shown on the card, 300 characters max.)
        <textarea name="summary_en" rows="2" maxlength="300"><?= e($form['summary_en']) ?></textarea>
        <?php if (isset($errors['summary_en'])): ?><span class="err"><?= e($errors['summary_en']) ?></span><?php endif ?>
      </label>
      <label>Full description (product page)
        <textarea name="description_en" rows="8"><?= e($form['description_en']) ?></textarea>
        <?php if (isset($errors['description_en'])): ?><span class="err"><?= e($errors['description_en']) ?></span><?php endif ?>
      </label>
      <label>Characteristics (one per line, as “Label: value”)
        <textarea name="specs_en" rows="5" placeholder="Capacity: 5 L&#10;Material: stainless steel"><?= e($form['specs_en']) ?></textarea>
      </label>
    </div>
  </div>

  <label>État
    <select name="status">
      <option value="published"<?= $form['status'] === 'published' ? ' selected' : '' ?>>Publié (visible sur le site)</option>
      <option value="hidden"<?= $form['status'] === 'hidden' ? ' selected' : '' ?>>Masqué (brouillon, non visible)</option>
    </select>
  </label>

  <label>Ajouter des photos (JPG, PNG ou WebP — 8 Mo max. chacune, <?= $max ?> par produit)
    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
    <span class="hint">La première photo sert d’image principale. Plusieurs photos = diaporama sur la fiche produit.</span>
  </label>

  <div><button class="btn" type="submit"><?= $item ? 'Enregistrer' : 'Créer le produit' ?></button></div>
</form>

<?php if ($item): ?>
<section class="adm-sec" id="photos">
  <h2>Photos (<?= count($images) ?>/<?= $max ?>)</h2>
  <?php if (!$images): ?><p class="hint">Aucune photo. Ajoutez-en avec le champ ci-dessus, puis « Enregistrer ».</p><?php endif ?>
  <div class="photos">
  <?php foreach ($images as $i => $im): ?>
    <figure class="ph">
      <img src="<?= e(image_url($im['file'], true)) ?>" alt="Photo <?= $i + 1 ?>" loading="lazy">
      <figcaption><?= $i === 0 ? 'Principale' : 'Photo ' . ($i + 1) ?></figcaption>
      <form method="post" class="phbtn">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><input type="hidden" name="image" value="<?= (int)$im['id'] ?>">
        <button class="btn" name="do" value="photo_up" type="submit" aria-label="Déplacer vers la gauche"<?= $i === 0 ? ' disabled' : '' ?>>←</button>
        <button class="btn" name="do" value="photo_down" type="submit" aria-label="Déplacer vers la droite"<?= $i === count($images) - 1 ? ' disabled' : '' ?>>→</button>
        <button class="btn del" name="do" value="photo_delete" type="submit" data-confirm="Supprimer cette photo ?">Supprimer</button>
      </form>
    </figure>
  <?php endforeach ?>
  </div>
</section>
<?php endif ?>
<script nonce="<?= CSP_NONCE ?>">
(function(){var box=document.querySelector("[data-tabs]");if(!box)return;
var tabs=[].slice.call(box.querySelectorAll("[data-tab]"));
function show(k){tabs.forEach(function(t){var on=t.dataset.tab===k;t.setAttribute("aria-selected",String(on));document.getElementById("pane-"+t.dataset.tab).hidden=!on})}
tabs.forEach(function(t){t.addEventListener("click",function(){show(t.dataset.tab)})});
box.closest("form").addEventListener("invalid",function(e){var p=e.target.closest(".pane");if(p&&p.hidden)show(p.id.replace("pane-",""))},true)})();
</script>

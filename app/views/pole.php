<section class="hero phero">
  <img class="hero-bg" src="<?= e(pole_image($slug)) ?>" alt="" aria-hidden="true">
  <div class="shell hero-in">
    <?= tr('p', $pole['eyebrow'][0], $pole['eyebrow'][1], ['class' => 'eyebrow reveal']) ?>
    <?= tr('h1', 'Seveo <span>' . $pole['short'][0] . '</span>', 'Seveo <span>' . $pole['short'][1] . '</span>', ['class' => 'reveal d2']) ?>
    <?= tx('p', 'pole.' . $slug . '.lead', ['class' => 'hero-lead reveal d3']) ?>
    <ul class="tags reveal d4">
      <?php foreach ($pole['tags'] as $t): ?><?= tr('li', $t[0], $t[1]) ?><?php endforeach ?>
    </ul>
    <div class="hero-act"><?= tr('a', 'Nous contacter', 'Contact us', ['class' => 'btn btn-cta reveal d5', 'href' => '/contact']) ?></div>
  </div>
</section>

<section class="shell pro">
  <div class="pcta">
    <div class="pcta-copy">
      <?= tx('p', 'pole.' . $slug . '.cta_text') ?>
      <?= tr('a', 'Nous contacter', 'Contact us', ['class' => 'pcta-link', 'href' => '/contact']) ?>
    </div>
    <?= tx('h2', 'pole.' . $slug . '.cta_title') ?>
  </div>
  <?php if (count($cats) > 1): ?>
  <nav class="cfilter" aria-label="Catégories">
    <a href="/<?= e($slug) ?>#products"<?= !$active ? ' aria-current="true"' : '' ?>>Tous</a>
    <?php foreach ($cats as $c): ?>
      <a href="/<?= e($slug) ?>?cat=<?= e($c['slug']) ?>#products"<?= $active && $active['id'] === $c['id'] ? ' aria-current="true"' : '' ?>><?= trdb('span', $c['name'], $c['name_en']) ?></a>
    <?php endforeach ?>
  </nav>
  <?php endif ?>
  <div id="products" class="crows">
    <?php if ($count === 0): ?>
      <?= tr('p', 'Les produits de ce pôle arrivent bientôt.', 'Products for this division are coming soon.', ['class' => 'pempty']) ?>
    <?php endif ?>
    <?php foreach ($groups as $g): $items = $g['items']; ?>
    <section class="crow">
      <?php if (count($cats) > 1): ?><h2 class="crow-title"><?= trdb('span', $g['cat']['name'], $g['cat']['name_en']) ?></h2><?php endif ?>
      <div class="cslider" data-cslider>
  <button type="button" class="cs-btn cs-prev" aria-label="Produits précédents" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 5-7 7 7 7"/></svg></button>
        <div class="pgrid">
          <?php foreach ($items as $it) require __DIR__ . '/card.php'; ?>
        </div>
  <button type="button" class="cs-btn cs-next" aria-label="Produits suivants" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 5 7 7-7 7"/></svg></button>
      </div>
    </section>
    <?php endforeach ?>
  </div>
</section>

<?php require __DIR__ . '/_opoles.php'; ?>

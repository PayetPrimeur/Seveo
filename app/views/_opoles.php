<section class="opoles">
  <div class="shell">
    <div class="sec-head">
      <div>
        <?= tr('p', 'Continuer la visite', 'Keep exploring', ['class' => 'eyebrow']) ?>
        <?php if (isset($slug)): ?><?= tr('h2', 'Découvrez les autres pôles', 'Discover our other divisions') ?><?php else: ?><?= tr('h2', 'Découvrez nos trois pôles', 'Discover our three divisions') ?><?php endif ?>
      </div>
    </div>
    <?php $nOther = count(poles()) - (isset($slug) ? 1 : 0); ?>
    <div class="opoles-grid <?= $nOther >= 5 ? 'five' : ($nOther === 4 ? 'four' : ($nOther === 2 ? 'two' : '')) ?>">
      <?php foreach (poles() as $os => $op): if (isset($slug) && $os === $slug) continue; $n = 'Seveo <span>' . $op['short'][0] . '</span>'; $nEn = 'Seveo <span>' . $op['short'][1] . '</span>'; ?>
      <a class="opole" href="/<?= e($os) ?>" style="--hue:var(<?= e($op['hue']) ?>)">
        <img src="<?= e(pole_image($os)) ?>" alt="" aria-hidden="true" loading="lazy"<?= img_attr('pole-' . $os) ?>>
        <span class="opole-shade" aria-hidden="true"></span>
        <span class="opole-in">
          <?= tr('span', $op['eyebrow'][0], $op['eyebrow'][1], ['class' => 'eyebrow']) ?>
          <?= tr('strong', $n, $nEn) ?>
          <?= tr('span', 'Découvrir le pôle', 'Explore', ['class' => 'opole-cta']) ?>
        </span>
      </a>
      <?php endforeach ?>
    </div>
  </div>
</section>

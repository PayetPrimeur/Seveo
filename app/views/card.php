<?php  $url = '/produit.php?id=' . (int)$it['id']; ?>
<article class="pcard">
  <a class="pcard-img" href="<?= e($url) ?>" tabindex="-1" aria-hidden="true">
    <?php if ($it['cover']): ?><img src="<?= e(image_url($it['cover'], true)) ?>" alt="" loading="lazy"><?php else: ?><span class="pcard-noimg"></span><?php endif ?>
  </a>
  <div class="pcard-body">
    <?php if ($it['maker'] !== ''): ?><span class="pcard-maker"><?= e($it['maker']) ?></span><?php endif ?>
    <h3><a href="<?= e($url) ?>"><?= trdb('span', $it['title'], $it['title_en'] ?? '') ?></a></h3>
    <?php if ($it['summary'] !== ''): ?><?= trdb('p', $it['summary'], $it['summary_en'] ?? '', ['class' => 'pcard-sum']) ?><?php endif ?>
    <?php if ($it['price'] !== null): ?><span class="pcard-price"><?= e(price_fmt($it['price'])) ?></span><?php endif ?>
    <div class="pole-foot"><a class="btn" href="<?= e($url) ?>"><?= tr('span', 'En savoir plus', 'Learn more') ?></a></div>
  </div>
</article>

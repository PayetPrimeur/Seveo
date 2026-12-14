<section class="shell sheet-wrap">
  <p><a class="sheet-back" href="/<?= e($slug) ?>#products">← <?= tr('span', 'Seveo ' . $pole['short'][0], 'Seveo ' . $pole['short'][1]) ?></a></p>
  <div class="sheet">
    <div class="sheet-media">
    <?php if (count($images) > 1): ?>
      <div class="slider" data-slider>
        <div class="slides" tabindex="0" role="group" aria-label="Photos de <?= e($item['title']) ?>">
          <?php foreach ($images as $i => $im): ?>
            <img src="<?= e(image_url($im['file'])) ?>" alt="<?= e($item['title']) ?> — photo <?= $i + 1 ?>"<?= $i > 0 ? ' loading="lazy"' : '' ?>>
          <?php endforeach ?>
        </div>
        <button type="button" class="sl-btn sl-prev" aria-label="Photo précédente">‹</button>
        <button type="button" class="sl-btn sl-next" aria-label="Photo suivante">›</button>
        <span class="sl-count" aria-live="polite">1 / <?= count($images) ?></span>
      </div>
    <?php elseif ($images): ?>
      <img class="sheet-img" src="<?= e(image_url($images[0]['file'])) ?>" alt="<?= e($item['title']) ?>">
    <?php else: ?>
      <div class="sheet-img pcard-noimg"></div>
    <?php endif ?>
    </div>

    <div class="sheet-info">
      <span class="pcard-maker"><?= tr('span', e(html_entity_decode($pole['short'][0])), e(html_entity_decode($pole['short'][1]))) ?> · <?= trdb('span', $item['cat_name'], $item['cat_name_en']) ?><?= $item['maker'] !== '' ? ' · ' . e($item['maker']) : '' ?></span>
      <?= trdb('h1', $item['title'], $item['title_en']) ?>
      <?php if ($item['price'] !== null): ?><span class="pcard-price"><?= e(price_fmt($item['price'])) ?></span><?php endif ?>
      <?php if ($item['summary'] !== ''): ?><p><strong><?= trdb('span', $item['summary'], $item['summary_en']) ?></strong></p><?php endif ?>
      <?php if ($item['description'] !== ''): ?><?= trdb('p', $item['description'], $item['description_en'], [], true) ?><?php endif ?>
      <?php if ($specs): ?>
      <dl class="specs">
        <?php foreach ($specs as $i => $s): $en = $specsEn[$i] ?? null; $useEn = $en && count($specsEn) === count($specs); ?>
          <?php if (($s['k'] ?? '') !== ''): ?><?= trdb('dt', $s['k'], $useEn ? ($en['k'] ?? '') : '') ?><?= trdb('dd', $s['v'] ?? '', $useEn ? ($en['v'] ?? '') : '') ?>
          <?php else: ?><?= trdb('dd', $s['v'] ?? '', $useEn ? ($en['v'] ?? '') : '', ['style' => 'grid-column:1/-1']) ?><?php endif ?>
        <?php endforeach ?>
      </dl>
      <?php endif ?>
      <a class="btn" href="#reserver" id="reserver-btn"><?= tr('span', 'Réserver', 'Reserve') ?></a>
    </div>
  </div>
</section>

<?php if ($sug): ?>
<section class="shell pro sugg">
  <?= tr('h2', 'Vous aimerez aussi', 'You may also like') ?>
  <div class="pgrid">
    <?php foreach ($sug as $it) require __DIR__ . '/card.php'; ?>
  </div>
</section>
<?php endif ?>

<section class="shell resa" id="reserver">
  <div class="resa-box">
    <?= tr('h2', 'Réserver ce produit', 'Reserve this product') ?>
    <?php if ($thanks): ?>
      <p class="resa-ok" role="status"><?= tr('span', 'Merci ! Votre demande est bien envoyée, nous vous répondons rapidement.', 'Thank you! Your request has been sent, we will get back to you shortly.') ?></p>
    <?php else: $f = $resa['form']; $er = $resa['errors']; ?>
      <?= tr('p', 'Aucun paiement en ligne : envoyez votre demande, nous vous recontactons pour confirmer.', 'No online payment: send your request and we will contact you to confirm.', ['class' => 'resa-hint']) ?>
      <?php if (isset($er['_'])): ?><p class="resa-err" role="alert"><?= e($er['_']) ?></p><?php endif ?>
      <form method="post" action="/produit.php?id=<?= (int)$item['id'] ?>#reserver" class="resa-form" novalidate>
        <input type="hidden" name="t" value="<?= e(resa_token()) ?>">
        <div class="resa-trap" aria-hidden="true"><label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <label><?= tr('span', 'Nom *', 'Name *') ?>
          <input type="text" name="name" required maxlength="120" autocomplete="name" value="<?= e($f['name']) ?>">
          <?php if (isset($er['name'])): ?><span class="resa-err"><?= e($er['name']) ?></span><?php endif ?></label>
        <label><?= tr('span', 'E-mail *', 'Email *') ?>
          <input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= e($f['email']) ?>">
          <?php if (isset($er['email'])): ?><span class="resa-err"><?= e($er['email']) ?></span><?php endif ?></label>
        <label><?= tr('span', 'Téléphone', 'Phone') ?>
          <input type="tel" name="phone" maxlength="40" autocomplete="tel" value="<?= e($f['phone']) ?>">
          <?php if (isset($er['phone'])): ?><span class="resa-err"><?= e($er['phone']) ?></span><?php endif ?></label>
        <div class="resa-two">
          <label><?= tr('span', 'Date souhaitée', 'Preferred date') ?>
            <input type="date" name="desired_date" min="<?= e(date('Y-m-d')) ?>" value="<?= e($f['desired_date']) ?>">
            <?php if (isset($er['desired_date'])): ?><span class="resa-err"><?= e($er['desired_date']) ?></span><?php endif ?></label>
          <label><?= tr('span', 'Quantité / personnes', 'Quantity / people') ?>
            <input type="number" name="quantity" min="1" max="999" value="<?= e($f['quantity']) ?>">
            <?php if (isset($er['quantity'])): ?><span class="resa-err"><?= e($er['quantity']) ?></span><?php endif ?></label>
        </div>
        <label><?= tr('span', 'Message', 'Message') ?>
          <textarea name="message" rows="4" maxlength="2000"><?= e($f['message']) ?></textarea>
          <?php if (isset($er['message'])): ?><span class="resa-err"><?= e($er['message']) ?></span><?php endif ?></label>
        <?php require __DIR__ . '/_consent.php'; ?>
        <?php require __DIR__ . '/_captcha.php'; ?>
        <div><button class="btn" type="submit"><?= tr('span', 'Envoyer ma demande', 'Send my request') ?></button></div>
      </form>
    <?php endif ?>
  </div>
</section>

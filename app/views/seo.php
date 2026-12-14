<section class="hero phero">
  <img class="hero-bg" src="<?= e(pole_image($kw['pole'])) ?>" alt="" aria-hidden="true"<?= img_attr('pole-' . $kw['pole']) ?>>
  <div class="shell hero-in">
    <?= tr('p', $pole['eyebrow'][0], $pole['eyebrow'][1], ['class' => 'eyebrow reveal']) ?>
    <h1 class="reveal d2"><?= e($kw['label'] . ' ' . $city['in']) ?> <em>· D&amp;S Seveo</em></h1>
    <p class="hero-lead reveal d3"><?= e(ucfirst($kw['lead']) . ' ' . $city['in'] . '.') ?></p>
    <div class="hero-act"><?= btn_tr('a', 'contact', ['class' => 'btn btn-cta reveal d5', 'href' => '/contact']) ?></div>
  </div>
</section>

<section class="seo-body">
  <div class="shell seo-in">
    <h2><?= e($kw['long'] . ' ' . $city['in'] . ' avec D&S Seveo') ?></h2>
    <div class="seo-paras"<?php if (edit_mode()): $sl = 'seo.' . $k . '.' . $c; ?> data-slot="<?= e($sl) ?>" data-seo="1" data-raw-fr="<?= e(seo_text($k, $c)) ?>" data-min="<?= SEO_TEXT_MIN ?>" data-max="<?= SEO_TEXT_MAX ?>" data-label="Texte de la page"<?php endif ?>><?php foreach ($paras as $p): ?><p><?= text_html($p) ?></p><?php endforeach ?></div>
    <?= btn_tr('a', 'contact', ['class' => 'btn btn-cta', 'href' => '/contact']) ?>
    <figure class="seo-fig">
      <img src="<?= e(site_image('seo-' . $k)) ?>"<?= img_attr('seo-' . $k) ?> alt="<?= e($kw['label'] . ' ' . $city['in'] . ' · D&S Seveo') ?>" loading="lazy">
    </figure>
  </div>
</section>

<section class="seo-contact">
  <div class="shell seo-contact-in">
    <p class="eyebrow">Nos coordonnées</p>
    <h2>Parlons de votre projet <?= e($city['in']) ?></h2>
    <?php require __DIR__ . '/_contact_info.php'; ?>
  </div>
</section>

<section class="seo-links" aria-label="Toutes nos prestations">
  <div class="shell">
    <div class="sec-head"><div>
      <p class="eyebrow">Continuer la visite</p>
      <h2>Toutes nos prestations</h2>
    </div></div>
    <div class="seo-rows">
      <?php foreach (seo_keywords() as $ok => $okw): ?>
      <div class="seo-row">
        <strong><?= e($okw['label']) ?></strong>
        <ul>
          <?php foreach (seo_cities() as $oc => $ocity): ?>
          <li><a href="<?= e(seo_page_url($ok, $oc)) ?>"<?= ($ok === $k && $oc === $c) ? ' aria-current="page"' : '' ?>><?= e($ocity['name']) ?></a></li>
          <?php endforeach ?>
        </ul>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</section>

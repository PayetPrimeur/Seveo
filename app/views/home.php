<section class="hero">
  <?php $hv = home_video(); ?>
  <?php if ($hv): ?><video class="hero-bg hero-video" autoplay muted loop playsinline preload="metadata" poster="/assets/hero-grapes.jpg" aria-hidden="true" tabindex="-1"><source src="<?= e($hv['src']) ?>" type="<?= e($hv['type']) ?>"></video><?php else: ?><img class="hero-bg" src="/assets/hero-grapes.jpg" alt="" aria-hidden="true"><?php endif ?>
  <div class="shell hero-in">
    <?= logo_html('reveal') ?>
    <?= tr('p',
        '<span><b>S</b>olutions</span><span><b>E</b>fficacité</span><span><b>V</b>aleur</span><span><b>E</b>xcellence</span><span><b>O</b>uverture</span>',
        '<span><b>S</b>olutions</span><span><b>E</b>fficiency</span><span><b>V</b>alue</span><span><b>E</b>xcellence</span><span><b>O</b>penness</span>',
        ['class' => 'baseline reveal d2']) ?>
    <?= tx('h1', 'home.hero_title', ['class' => 'reveal d3']) ?>
    <?= tx('p', 'home.hero_lead', ['class' => 'hero-lead reveal d3']) ?>
    <div class="hero-poles reveal d4">
      <?php foreach ($poles as $slug => $p): ?>
        <?= tr('a', 'Seveo ' . $p['short'][0], 'Seveo ' . $p['short'][1], ['href' => '/' . $slug]) ?>
      <?php endforeach ?>
    </div>
    <div class="hero-act"><?= tr('a', 'Nous contacter', 'Contact us', ['class' => 'btn btn-cta reveal d5', 'href' => '#contact']) ?></div>
  </div>
</section>

<section class="intro">
  <div class="shell intro-grid">
    <div class="intro-copy">
      <?= tx('p', 'home.intro_eyebrow', ['class' => 'eyebrow']) ?>
      <?= tx('h2', 'home.intro_title') ?>
      <?= tx('p', 'home.intro_text') ?>
      <div class="founders">
        <?php foreach (['damien' => ['Damien', 'Portrait de Damien', 'Portrait of Damien'], 'sacha' => ['Sacha', 'Portrait de Sacha', 'Portrait of Sacha']] as $f => [$nm, $altFr, $altEn]): ?>
        <div class="founder">
          <img src="<?= e(site_image('founder-' . $f)) ?>" alt="<?= $altFr ?>" data-fr-alt="<?= $altFr ?>" data-en-alt="<?= $altEn ?>" width="66" height="66" loading="lazy">
          <div><div class="name"><?= $nm ?></div><?= tx('div', 'maison.' . $f . '_role', ['class' => 'role']) ?></div>
        </div>
        <?php endforeach ?>
      </div>
      <div class="intro-act">
        <?= tr('a', 'Nous contacter', 'Contact us', ['class' => 'btn btn-cta', 'href' => '#contact']) ?>
        <?= tr('a', 'Découvrir la maison', 'Meet the team', ['class' => 'panel-link', 'href' => '/la-maison']) ?>
      </div>
    </div>
    <div class="intro-visual">
      <?php foreach ($poles as $slug => $p): ?>
      <a class="iv" href="/<?= e($slug) ?>" style="--hue:var(<?= e($p['hue']) ?>)">
        <img src="<?= e(pole_image($slug)) ?>" alt="<?= e($p['alt'][0]) ?>" data-fr-alt="<?= e($p['alt'][0]) ?>" data-en-alt="<?= e($p['alt'][1]) ?>" loading="lazy">
        <?= tr('span', 'Seveo ' . $p['short'][0], 'Seveo ' . $p['short'][1], ['class' => 'iv-name']) ?>
      </a>
      <?php endforeach ?>
    </div>
  </div>
  <div class="shell">
    <ul class="hist-stats intro-stats">
      <li class="hist-stat"><b><span data-count="5">5</span>+</b><?= tx('span', 'maison.stat1') ?></li>
      <li class="hist-stat"><b><span data-count="2">2</span></b><?= tx('span', 'maison.stat2') ?></li>
      <li class="hist-stat"><b><span data-count="3">3</span></b><?= tx('span', 'maison.stat3') ?></li>
    </ul>
  </div>
</section>

<section class="poles shell" id="poles">
  <div class="sec-head">
    <div>
      <?= tr('p', 'Nos pôles', 'Our divisions', ['class' => 'eyebrow']) ?>
      <?= tx('h2', 'home.poles_title') ?>
    </div>
    <?= tx('p', 'home.poles_text') ?>
  </div>

  <div class="panels" data-panels>
    <?php foreach ($poles as $slug => $p): $name = 'Seveo <span>' . $p['short'][0] . '</span>'; $nameEn = 'Seveo <span>' . $p['short'][1] . '</span>'; ?>
    <article class="panel" id="<?= e($slug) ?>" style="--hue:var(<?= e($p['hue']) ?>)">
      <img class="panel-bg" src="<?= e(home_image('panel', $slug)) ?>" alt="<?= e($p['alt'][0]) ?>" data-fr-alt="<?= e($p['alt'][0]) ?>" data-en-alt="<?= e($p['alt'][1]) ?>" loading="lazy">
      <span class="panel-shade" aria-hidden="true"></span>
      <?= tr('span', $name, $nameEn, ['class' => 'panel-v', 'aria-hidden' => 'true']) ?>
      <div class="panel-in">
        <div class="panel-top"><span class="dot"></span><?= tr('span', $p['eyebrow'][0], $p['eyebrow'][1], ['class' => 'eyebrow']) ?></div>
        <?= tr('h3', $name, $nameEn) ?>
        <div class="panel-more">
          <?= tx('p', 'pole.' . $slug . '.lead', ['class' => 'panel-lead']) ?>
          <ul class="tags">
            <?php foreach ($p['tags'] as $t): ?><?= tr('li', $t[0], $t[1]) ?><?php endforeach ?>
          </ul>
          <div class="panel-foot">
            <?= tr('a', 'Découvrir le pôle', 'Explore', ['class' => 'panel-link', 'href' => '/' . $slug]) ?>
            <?php if ($p['source']): ?><span class="pole-src"><?= e($p['source']) ?></span><?php endif ?>
          </div>
        </div>
      </div>
    </article>
    <?php endforeach ?>
  </div>
</section>

<?php require __DIR__ . '/_quals.php'; ?>

<section class="contact" id="contact">
  <canvas class="particles" aria-hidden="true"></canvas>
  <div class="shell contact-in">
    <div class="contact-copy">
      <?= tr('p', 'Nous écrire', 'Contact us', ['class' => 'eyebrow']) ?>
      <?= tx('h2', 'home.contact_title') ?>
      <?= tx('p', 'home.contact_text') ?>
    </div>
    <div class="contact-box">
      <?php $formAction = '/#contact'; require __DIR__ . '/_contact_form.php'; ?>
    </div>
  </div>
</section>

<section class="endband" aria-label="D&amp;S Seveo">
  <div class="shell end-in">
    <div class="end-copy">
      <?= logo_html() ?>
      <?= tx('h2', 'home.end_title') ?>
      <?= tx('p', 'home.end_text') ?>
      <div class="end-act">
        <?php $endMail = (string)config('contact_email', ''); $endPhone = (string)config('contact_phone', ''); ?>
        <?= tr('a', 'Nous écrire', 'Write to us', ['class' => 'btn btn-cta', 'href' => $endMail !== '' ? 'mailto:' . $endMail : '/contact']) ?>
        <?php if ($endPhone !== ''): ?><?= tr('a', 'Nous appeler', 'Call us', ['class' => 'panel-link', 'href' => 'tel:' . preg_replace('/[^\d+]/', '', $endPhone)]) ?>
        <?php else: ?><?= tr('a', 'Découvrir nos pôles', 'Explore our divisions', ['class' => 'panel-link', 'href' => '#poles']) ?><?php endif ?>
      </div>
    </div>
    <dl class="end-info">
      <div><?= tr('dt', 'Adresse', 'Address') ?><dd><?= e(legal('address')) ?></dd></div>
      <?php if ($endMail !== ''): ?><div><?= tr('dt', 'E-mail', 'Email') ?><dd><a href="mailto:<?= e($endMail) ?>"><?= e($endMail) ?></a></dd></div><?php endif ?>
      <?php if ($endPhone !== ''): ?><div><?= tr('dt', 'Téléphone', 'Phone') ?><dd><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $endPhone)) ?>"><?= e($endPhone) ?></a></dd></div><?php endif ?>
      <div><?= tr('dt', 'Société', 'Company') ?><dd><?= e(legal('company')) ?> · <?= e(legal('form')) ?></dd></div>
      <div><?= tr('dt', 'SIRET', 'SIRET') ?><dd><?= e(legal('siret')) ?></dd></div>
      <div><?= tr('dt', 'Réponse', 'Reply') ?><?= tr('dd', 'Sous deux jours ouvrés', 'Within two working days') ?></div>
    </dl>
  </div>
</section>

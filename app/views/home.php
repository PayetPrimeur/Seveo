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
  </div>
</section>

<section class="intro">
  <div class="shell">
    <div class="intro-copy">
      <?= tx('p', 'home.intro_eyebrow', ['class' => 'eyebrow']) ?>
      <?= tx('h2', 'home.intro_title') ?>
      <?= tx('p', 'home.intro_text') ?>
    </div>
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

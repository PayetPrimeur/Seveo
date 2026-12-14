<section class="hero phero hero-xl">
  <img class="hero-bg" src="/assets/hero-grapes.jpg" alt="" aria-hidden="true">
  <div class="shell hero-in">
    <?= tr('p', 'La maison', 'About us', ['class' => 'eyebrow reveal']) ?>
    <?= tx('h1', 'maison.hero_title', ['class' => 'reveal d2']) ?>
    <?= tx('p', 'maison.hero_lead', ['class' => 'hero-lead reveal d3']) ?>
    <div class="hero-act"><?= btn_tr('a', 'contact', ['class' => 'btn btn-cta reveal d5', 'href' => '/contact']) ?></div>
  </div>
</section>

<section class="hist" id="histoire">
  <div class="shell hist-in">
    <?= tr('p', 'Notre histoire', 'Our story', ['class' => 'eyebrow']) ?>
    <?= tx('h2', 'maison.hist_title') ?>
    <?= tx('p', 'maison.hist_text', ['class' => 'hist-lead']) ?>
    <ul class="hist-stats">
      <li class="hist-stat"><b><?= stat_num('maison.stat1_num') ?></b><?= tx('span', 'maison.stat1') ?></li>
      <li class="hist-stat"><b><?= stat_num('maison.stat2_num') ?></b><?= tx('span', 'maison.stat2') ?></li>
      <li class="hist-stat"><b><?= stat_num('maison.stat3_num') ?></b><?= tx('span', 'maison.stat3') ?></li>
    </ul>
  </div>
</section>

<section class="crea">
  <div class="shell">
    <div class="sec-head">
      <div>
        <?= tr('p', 'Les créateurs', 'The founders', ['class' => 'eyebrow']) ?>
        <?= tx('h2', 'maison.crea_title') ?>
      </div>
    </div>
    <?= tx('p', 'maison.crea_lead', ['class' => 'crea-lead']) ?>
    <div class="founders founders-big">
      <?php foreach (['damien' => ['Damien', 'Portrait de Damien, président-directeur général de D&amp;S Seveo', 'Portrait of Damien, chairman and CEO of D&amp;S Seveo'], 'sacha' => ['Sacha', 'Portrait de Sacha, associé de D&amp;S Seveo', 'Portrait of Sacha, partner at D&amp;S Seveo']] as $f => [$nm, $altFr, $altEn]): ?>
      <div class="founder">
        <img src="<?= e(site_image('founder-' . $f)) ?>" alt="<?= $altFr ?>" data-fr-alt="<?= $altFr ?>" data-en-alt="<?= $altEn ?>" width="132" height="132" loading="lazy"<?= img_attr('founder-' . $f) ?>>
        <div><div class="name"><?= $nm ?></div><?= tx('div', 'maison.' . $f . '_role', ['class' => 'role']) ?></div>
      </div>
      <?php endforeach ?>
    </div>
    <div class="profiles">
      <?php foreach (['damien' => 'Damien', 'sacha' => 'Sacha'] as $f => $nm): ?>
      <article class="profile">
        <h3><?= $nm ?></h3>
        <?= tx('p', 'maison.' . $f . '_role', ['class' => 'profile-role']) ?>
        <ul class="profile-list">
          <?php for ($n = 1; $n <= 3; $n++): ?>
          <li>
            <?= icon_svg(site_text('maison.' . $f . '_' . $n . '_icon')[0]) ?>
            <div>
              <?= tx('strong', 'maison.' . $f . '_' . $n . '_title') ?>
              <?= tx('span', 'maison.' . $f . '_' . $n . '_text') ?>
            </div>
          </li>
          <?php endfor ?>
        </ul>
      </article>
      <?php endforeach ?>
    </div>
    <?= tx('p', 'maison.crea_foot', ['class' => 'crea-foot']) ?>
  </div>
</section>

<?php $qualsHead = true; require __DIR__ . '/_quals.php'; ?>
<?php require __DIR__ . '/_cta.php'; ?>

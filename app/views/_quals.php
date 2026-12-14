<section class="quals" aria-label="Nos engagements">
  <?php if (!empty($qualsHead)): ?>
  <div class="shell"><div class="sec-head" style="padding-top:clamp(40px,7vh,72px)">
    <div><?= tr('p', 'Nos engagements', 'Our commitments', ['class' => 'eyebrow']) ?><?= tx('h2', 'quals.title') ?></div>
  </div></div>
  <?php endif ?>
  <div class="shell quals-in">
    <article class="qual">
      <span class="qual-ico" aria-hidden="true"><?= icon_slot('quals.1_icon') ?></span>
      <?= tx('h3', 'quals.1_title') ?>
      <?= tx('p', 'quals.1_text') ?>
    </article>
    <article class="qual">
      <span class="qual-ico" aria-hidden="true"><?= icon_slot('quals.2_icon') ?></span>
      <?= tx('h3', 'quals.2_title') ?>
      <?= tx('p', 'quals.2_text') ?>
    </article>
    <article class="qual">
      <span class="qual-ico" aria-hidden="true"><?= icon_slot('quals.3_icon') ?></span>
      <?= tx('h3', 'quals.3_title') ?>
      <?= tx('p', 'quals.3_text') ?>
    </article>
  </div>
</section>

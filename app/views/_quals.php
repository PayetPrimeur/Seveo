<section class="quals" aria-label="Nos engagements">
  <?php if (!empty($qualsHead)): ?>
  <div class="shell"><div class="sec-head" style="padding-top:clamp(40px,7vh,72px)">
    <div><?= tr('p', 'Nos engagements', 'Our commitments', ['class' => 'eyebrow']) ?><?= tx('h2', 'quals.title') ?></div>
  </div></div>
  <?php endif ?>
  <div class="shell quals-in">
    <article class="qual">
      <span class="qual-ico" aria-hidden="true"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="20" cy="20" r="12"/><path d="M29 29l11 11"/><path d="M14.5 20.5l4 4 7-8"/></svg></span>
      <?= tx('h3', 'quals.1_title') ?>
      <?= tx('p', 'quals.1_text') ?>
    </article>
    <article class="qual">
      <span class="qual-ico" aria-hidden="true"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 39C9 20 21 9 40 8c0 19-10 31-27 31"/><path d="M9 39l17-17"/></svg></span>
      <?= tx('h3', 'quals.2_title') ?>
      <?= tx('p', 'quals.2_text') ?>
    </article>
    <article class="qual">
      <span class="qual-ico" aria-hidden="true"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 28v-4a15 15 0 0 1 30 0v4"/><rect x="7" y="26" width="7" height="12" rx="3"/><rect x="34" y="26" width="7" height="12" rx="3"/><path d="M37.5 38c0 4-4 6-11 6"/></svg></span>
      <?= tx('h3', 'quals.3_title') ?>
      <?= tx('p', 'quals.3_text') ?>
    </article>
  </div>
</section>

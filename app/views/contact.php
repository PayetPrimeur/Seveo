<?php
$mail  = (string)config('contact_email', '');
$phone = (string)config('contact_phone', '');
?>
<section class="hero phero">
  <img class="hero-bg" src="/assets/wine.jpg" alt="" aria-hidden="true">
  <div class="shell hero-in">
    <?= tr('p', 'Contact', 'Contact', ['class' => 'eyebrow reveal']) ?>
    <?= tx('h1', 'contact.hero_title', ['class' => 'reveal d2']) ?>
    <?= tx('p', 'contact.hero_lead', ['class' => 'hero-lead reveal d3']) ?>
  </div>
</section>

<section class="contact contact-page" id="contact">
  <canvas class="particles" aria-hidden="true"></canvas>
  <div class="shell contact-wrap">
    <div class="contact-top">
      <div class="contact-copy">
        <?= tr('p', 'Nous écrire', 'Contact us', ['class' => 'eyebrow']) ?>
        <?= tx('h2', 'contact.title') ?>
        <?= tx('p', 'contact.text') ?>
      </div>
      <?php require __DIR__ . '/_contact_info.php'; ?>
    </div>

    <div class="contact-box" id="formulaire">
      <?php require __DIR__ . '/_contact_form.php'; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/_opoles.php'; ?>

<?php  $co = legal('company'); $mail = (string)config('contact_email', ''); $phone = (string)config('contact_phone', ''); ?>
<section class="hero phero">
  <img class="hero-bg" src="/assets/hero-grapes.jpg" alt="" aria-hidden="true">
  <div class="shell hero-in">
    <?= tr('p', 'Informations légales', 'Legal information', ['class' => 'eyebrow reveal']) ?>
    <?= tr('h1', 'Mentions <em>légales</em>', 'Legal <em>notice</em>', ['class' => 'reveal d2']) ?>
  </div>
</section>

<section class="shell legal">
  <?= tr('h2', 'Éditeur du site', 'Site publisher') ?>
  <p>
    <strong><?= e($co) ?></strong>, <?= e(legal('form')) ?> — <?= tr('span', 'capital de', 'share capital of') ?> <?= e(legal('capital')) ?><br>
    <?= tr('span', 'Siège social :', 'Registered office:') ?> <?= e(legal('address')) ?><br>
    SIRET : <?= e(legal('siret')) ?> — <?= e(legal('rcs')) ?><br>
    <?php if (legal('vat') !== ''): ?><?= tr('span', 'TVA intracommunautaire :', 'VAT number:') ?> <?= e(legal('vat')) ?><br><?php endif ?>
    E-mail : <a href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a><?php if ($phone !== ''): ?><br><?= tr('span', 'Téléphone :', 'Phone:') ?> <?= e($phone) ?><?php endif ?>
  </p>

  <?= tr('h2', 'Directeur de la publication', 'Publication director') ?>
  <p><?= e(legal('director')) ?></p>

  <?= tr('h2', 'Hébergeur', 'Hosting') ?>
  <?= tr('p', 'OVH SAS, 2 rue Kellermann, 59100 Roubaix, France — <a href="https://www.ovhcloud.com" rel="noopener" target="_blank">www.ovhcloud.com</a>.', 'OVH SAS, 2 rue Kellermann, 59100 Roubaix, France — <a href="https://www.ovhcloud.com" rel="noopener" target="_blank">www.ovhcloud.com</a>.') ?>

  <?= tr('h2', 'Propriété intellectuelle', 'Intellectual property') ?>
  <?= tr('p', "L'ensemble du contenu du site (textes, photographies, logo, marques, mise en page) est la propriété de D&amp;S Seveo ou de ses partenaires et est protégé par le droit de la propriété intellectuelle. Toute reproduction, représentation ou diffusion, totale ou partielle, sans autorisation écrite préalable est interdite.",
         'All content on this site (texts, photographs, logo, trademarks, layout) belongs to D&amp;S Seveo or its partners and is protected by intellectual property law. Any reproduction, representation or distribution, in whole or in part, without prior written permission is prohibited.') ?>

  <?= tr('h2', 'Responsabilité', 'Liability') ?>
  <?= tr('p', "Les informations présentées (descriptions, caractéristiques, prix) sont données à titre indicatif et peuvent être modifiées sans préavis. Le site ne propose pas de vente en ligne : une demande de réservation n'engage ni le visiteur ni D&amp;S Seveo tant qu'elle n'a pas été confirmée par écrit. D&amp;S Seveo ne saurait être tenue responsable des contenus des sites tiers vers lesquels le site pourrait renvoyer.",
         'The information shown (descriptions, specifications, prices) is indicative and may change without notice. The site does not sell online: a reservation request commits neither the visitor nor D&amp;S Seveo until confirmed in writing. D&amp;S Seveo cannot be held responsible for the content of third-party sites the site may link to.') ?>

  <?= tr('h2', 'Données personnelles et cookies', 'Personal data and cookies') ?>
  <?= tr('p', 'Le traitement de vos données est détaillé dans notre <a href="/confidentialite">politique de confidentialité</a>.', 'How your data is processed is described in our <a href="/confidentialite">privacy policy</a>.') ?>

  <?= tr('h2', 'Droit applicable', 'Governing law') ?>
  <?= tr('p', 'Le site est soumis au droit français. En cas de litige, les tribunaux français sont compétents.', 'This site is governed by French law. In the event of a dispute, the French courts have jurisdiction.') ?>
</section>

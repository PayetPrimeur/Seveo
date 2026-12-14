<?php  $co = legal('company'); $dpo = legal('dpo_email'); ?>
<section class="hero phero">
  <img class="hero-bg" src="/assets/hero-grapes.jpg" alt="" aria-hidden="true">
  <div class="shell hero-in">
    <?= tr('p', 'Vos données', 'Your data', ['class' => 'eyebrow reveal']) ?>
    <?= tr('h1', 'Politique de <em>confidentialité</em>', '<em>Privacy</em> policy', ['class' => 'reveal d2']) ?>
  </div>
</section>

<section class="shell legal">
  <?= tr('p', 'Cette page explique, simplement, quelles données personnelles nous collectons, pourquoi, combien de temps nous les gardons et comment exercer vos droits, conformément au Règlement général sur la protection des données (RGPD).',
              'This page explains, in plain words, which personal data we collect, why, how long we keep it and how to exercise your rights, in line with the General Data Protection Regulation (GDPR).') ?>

  <?= tr('h2', 'Responsable du traitement', 'Data controller') ?>
  <p><strong><?= e($co) ?></strong>, <?= e(legal('address')) ?> — <a href="mailto:<?= e($dpo) ?>"><?= e($dpo) ?></a></p>

  <?= tr('h2', 'Données collectées et finalités', 'Data collected and purposes') ?>
  <ul>
    <?= tr('li', '<strong>Formulaire de contact</strong> : nom, e-mail, téléphone (facultatif), sujet et message. Finalité : répondre à votre demande. Base légale : votre consentement (vous envoyez volontairement le formulaire) et notre intérêt légitime à répondre aux sollicitations.',
                 '<strong>Contact form</strong>: name, email, phone (optional), topic and message. Purpose: to answer your request. Legal basis: your consent (you submit the form voluntarily) and our legitimate interest in replying to enquiries.') ?>
    <?= tr('li', '<strong>Demande de réservation d\'un produit</strong> : nom, e-mail, téléphone, message et produit concerné. Finalité : traiter votre demande et vous recontacter. Base légale : mesures précontractuelles prises à votre demande.',
                 '<strong>Product reservation request</strong>: name, email, phone, message and product concerned. Purpose: to handle your request and get back to you. Legal basis: pre-contractual steps taken at your request.') ?>
    <?= tr('li', '<strong>Protection contre le spam</strong> : une empreinte chiffrée et irréversible de votre adresse IP (jamais l\'adresse elle-même) sert à limiter le nombre d\'envois. Base légale : intérêt légitime (sécurité du site).',
                 '<strong>Spam protection</strong>: an encrypted, irreversible fingerprint of your IP address (never the address itself) is used to limit the number of submissions. Legal basis: legitimate interest (site security).') ?>
  </ul>

  <?= tr('h2', 'Durée de conservation', 'Retention period') ?>
  <?= tr('p', 'Vos messages et demandes sont conservés le temps de traiter votre demande, puis au maximum 3 ans après le dernier échange. Vous pouvez demander leur suppression à tout moment.',
              'Your messages and requests are kept while we handle your request, then for a maximum of 3 years after our last exchange. You can ask for them to be deleted at any time.') ?>

  <?= tr('h2', 'Destinataires', 'Recipients') ?>
  <?= tr('p', 'Vos données sont réservées à l\'équipe de D&amp;S Seveo. Elles sont hébergées en France par OVH SAS, notre sous-traitant technique (hébergement du site, de la base de données et de la messagerie). Nous ne vendons ni ne louons vos données.',
              'Your data is reserved for the D&amp;S Seveo team. It is hosted in France by OVH SAS, our technical processor (site, database and email hosting). We never sell or rent your data.') ?>

  <?= tr('h2', 'Cookies et traceurs', 'Cookies and trackers') ?>
  <?= tr('p', 'Ce site n\'utilise aucun cookie publicitaire ni outil de mesure d\'audience. Seul est enregistré, dans votre navigateur, votre choix de langue (FR/EN), strictement nécessaire au fonctionnement du site : il ne demande donc pas de consentement. Un cookie technique de session est utilisé uniquement dans l\'espace d\'administration, réservé à l\'équipe.',
              'This site uses no advertising cookies or audience-measurement tools. Only your language choice (FR/EN) is stored in your browser, strictly necessary for the site to work, so no consent is required. A technical session cookie is used only in the administration area, reserved for the team.') ?>
  <?= tr('p', 'Les polices de caractères sont chargées depuis Google Fonts : votre navigateur contacte alors les serveurs de Google, qui reçoivent votre adresse IP.',
              'Fonts are loaded from Google Fonts: your browser then contacts Google\'s servers, which receive your IP address.') ?>

  <?= tr('h2', 'Vos droits', 'Your rights') ?>
  <?= tr('p', 'Vous disposez d\'un droit d\'accès, de rectification, d\'effacement, de limitation, d\'opposition et de portabilité de vos données. Pour les exercer, écrivez-nous à <a href="mailto:' . e($dpo) . '">' . e($dpo) . '</a> : nous répondons dans un délai d\'un mois. Si vous estimez, après nous avoir contactés, que vos droits ne sont pas respectés, vous pouvez introduire une réclamation auprès de la CNIL (<a href="https://www.cnil.fr" rel="noopener" target="_blank">www.cnil.fr</a>).',
              'You have the right to access, rectify, erase, restrict, object to and port your data. To exercise them, write to <a href="mailto:' . e($dpo) . '">' . e($dpo) . '</a>: we reply within one month. If, after contacting us, you believe your rights are not respected, you can lodge a complaint with the CNIL (<a href="https://www.cnil.fr" rel="noopener" target="_blank">www.cnil.fr</a>).') ?>

  <?= tr('h2', 'Sécurité', 'Security') ?>
  <?= tr('p', 'Le site est servi en HTTPS, l\'accès à l\'administration est protégé par mot de passe et les formulaires sont protégés contre les abus.',
              'The site is served over HTTPS, access to the administration area is password-protected and the forms are protected against abuse.') ?>

  <?= tr('p', 'Dernière mise à jour : ' . date('d/m/Y') . '.', 'Last updated: ' . date('d/m/Y') . '.') ?>
</section>

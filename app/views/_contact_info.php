<?php
$mail  = (string)config('contact_email', '');
$phone = (string)config('contact_phone', '');
?>
      <ul class="contact-info">
        <li>
          <span class="ci-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
          <div><?= tr('span', 'E-mail', 'Email', ['class' => 'ci-label']) ?><a href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a></div>
        </li>
        <?php if ($phone !== ''): ?>
        <li>
          <span class="ci-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span>
          <div><?= tr('span', 'Téléphone', 'Phone', ['class' => 'ci-label']) ?><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a></div>
        </li>
        <?php endif ?>
      </ul>

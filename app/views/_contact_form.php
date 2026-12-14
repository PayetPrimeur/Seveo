<?php if ($thanks): ?>
      <p class="resa-ok" role="status"><?= tr('span', 'Merci ! Votre message est bien envoyé, nous vous répondons sous deux jours ouvrés.', 'Thank you! Your message has been sent, we will reply within two working days.') ?></p>
    <?php else: $f = $contact['form']; $er = $contact['errors']; ?>
      <?php if (isset($er['_'])): ?><p class="resa-err" role="alert"><?= e($er['_']) ?></p><?php endif ?>
      <form method="post" action="<?= e($formAction ?? '/contact#formulaire') ?>" class="resa-form" novalidate>
        <input type="hidden" name="t" value="<?= e(resa_token()) ?>">
        <div class="resa-trap" aria-hidden="true"><label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="resa-two">
          <label><?= tr('span', 'Nom *', 'Name *') ?>
            <input type="text" name="name" required maxlength="120" autocomplete="name" value="<?= e($f['name']) ?>">
            <?php if (isset($er['name'])): ?><span class="resa-err"><?= e($er['name']) ?></span><?php endif ?></label>
          <label><?= tr('span', 'E-mail *', 'Email *') ?>
            <input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= e($f['email']) ?>">
            <?php if (isset($er['email'])): ?><span class="resa-err"><?= e($er['email']) ?></span><?php endif ?></label>
        </div>
        <div class="resa-two">
          <label><?= tr('span', 'Téléphone', 'Phone') ?>
            <input type="tel" name="phone" maxlength="40" autocomplete="tel" value="<?= e($f['phone']) ?>">
            <?php if (isset($er['phone'])): ?><span class="resa-err"><?= e($er['phone']) ?></span><?php endif ?></label>
          <label><?= tr('span', 'Sujet', 'Topic') ?>
            <select name="topic">
              <?php foreach (contact_topics() as $k => $lbl): ?><option value="<?= e((string)$k) ?>"<?= $f['topic'] === (string)$k ? ' selected' : '' ?>><?= e($lbl) ?></option><?php endforeach ?>
            </select></label>
        </div>
        <label><?= tr('span', 'Message *', 'Message *') ?>
          <textarea name="message" rows="5" required maxlength="3000"><?= e($f['message']) ?></textarea>
          <?php if (isset($er['message'])): ?><span class="resa-err"><?= e($er['message']) ?></span><?php endif ?></label>
        <?php require __DIR__ . '/_consent.php'; ?>
        <?php require __DIR__ . '/_captcha.php'; ?>
        <div><button class="btn" type="submit"><?= tr('span', 'Envoyer le message', 'Send message') ?></button></div>
      </form>
    <?php endif ?>

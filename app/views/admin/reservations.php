<div class="bar"><h1>Demandes de réservation</h1>
  <a class="btn" href="/admin/demandes.php<?= $only ? '' : '?status=new' ?>"><?= $only ? 'Voir toutes' : 'Seulement les nouvelles' ?></a></div>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<p class="hint">Chaque demande est aussi envoyée par e-mail. Cette liste en garde une copie de sécurité.</p>
<?php if (!$rows): ?><p class="hint">Aucune demande pour le moment.</p><?php endif ?>
<?php foreach ($rows as $r): ?>
<article class="resa-row<?= $r['status'] === 'new' ? ' is-new' : '' ?>">
  <div class="resa-head">
    <strong><?= e($r['item_title']) ?></strong>
    <span class="rtag <?= $r['status'] === 'new' ? 'rtag-new' : '' ?>"><?= $r['status'] === 'new' ? 'Nouvelle' : 'Traitée' ?></span>
    <?php if (!(int)$r['email_sent']): ?><span class="rtag rtag-warn" title="L'e-mail n'est pas parti : vérifiez la section « mail » de la configuration">E-mail non envoyé</span><?php endif ?>
    <small><?= e(date('d/m/Y H:i', strtotime($r['created_at']))) ?></small>
  </div>
  <dl class="resa-dl">
    <dt>Nom</dt><dd><?= e($r['name']) ?></dd>
    <dt>E-mail</dt><dd><a class="lnk" href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></dd>
    <?php if ($r['phone'] !== ''): ?><dt>Téléphone</dt><dd><a class="lnk" href="tel:<?= e(preg_replace('/[^0-9+]/', '', $r['phone'])) ?>"><?= e($r['phone']) ?></a></dd><?php endif ?>
    <dt>Quantité</dt><dd><?= (int)$r['quantity'] ?></dd>
    <?php if ($r['desired_date']): ?><dt>Date souhaitée</dt><dd><?= e(date('d/m/Y', strtotime($r['desired_date']))) ?></dd><?php endif ?>
    <?php if ($r['message'] !== ''): ?><dt>Message</dt><dd><?= nl2br(e($r['message'])) ?></dd><?php endif ?>
  </dl>
  <form method="post" class="resa-act">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="f" value="<?= $only ? 'new' : '' ?>">
    <?php if ($r['status'] === 'new'): ?><button class="btn" name="do" value="done" type="submit">Marquer comme traitée</button>
    <?php else: ?><button class="btn" name="do" value="new" type="submit">Remettre en nouvelle</button><?php endif ?>
    <button class="btn del" name="do" value="delete" type="submit" data-confirm="Supprimer cette demande ?">Supprimer</button>
  </form>
</article>
<?php endforeach ?>

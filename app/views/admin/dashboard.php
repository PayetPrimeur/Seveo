<h1>Tableau de bord</h1>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<div class="cards">
  <a class="card" href="/admin/produits.php"><b><?= (int)$counts['items'] ?></b><span>Produits</span><span class="soon">Gérer →</span></a>
  <a class="card" href="/admin/categories.php"><b><?= (int)$counts['categories'] ?></b><span>Catégories</span><span class="soon">Gérer →</span></a>
  <a class="card" href="/admin/messages.php?status=new"><b><?= (int)$counts['messages'] ?></b><span>Nouveaux messages de contact</span><span class="soon">Voir →</span></a>
  <a class="card" href="/admin/demandes.php?status=new"><b><?= (int)$counts['reservations'] ?></b><span>Nouvelles demandes de réservation</span><span class="soon">Voir →</span></a>
</div>
<p class="hint">Ajoutez vos produits depuis « Produits ». Utilisez « Sécurité » pour changer le mot de passe ou l’adresse e-mail.</p>

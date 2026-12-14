<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> · Administration</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600;700&family=Jost:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="adm">
<?= logo_sprite() ?>
<header class="adm-top">
  <div class="shell">
    <strong>Administration</strong>
    <?php if ($logged): ?>
    <nav aria-label="Administration">
      <a href="/admin/">Tableau de bord</a>
      <a href="/admin/produits.php">Produits</a>
      <a href="/admin/categories.php">Catégories</a>
      <a href="/admin/editeur.php">Contenu du site</a>
      <a href="/admin/contenu.php">Logo et vidéo</a>
      <a href="/admin/reseaux.php">Réseaux</a>
      <a href="/admin/messages.php">Messages<?= $newMsg > 0 ? ' (' . $newMsg . ')' : '' ?></a>
      <a href="/admin/demandes.php">Demandes<?= $newResa > 0 ? ' (' . $newResa . ')' : '' ?></a>
      <a href="/admin/securite.php">Sécurité</a>
      <a href="/" target="_blank" rel="noopener">Voir le site</a>
      <form method="post" action="/admin/deconnexion.php"><?= csrf_field() ?><button class="btn" type="submit">Déconnexion</button></form>
    </nav>
    <?php endif ?>
  </div>
</header>
<main class="shell adm-in">
<?= $content ?>
</main>
<script nonce="<?= CSP_NONCE ?>">
document.addEventListener('submit',function(e){var m=e.target.getAttribute('data-confirm-form');if(m&&!confirm(m))e.preventDefault()});
document.addEventListener('change',function(e){var a=e.target.getAttribute('data-autosubmit');if(!a)return;var f=e.target.form;if(a==='reset-cat'&&f.cat)f.cat.value='';f.submit()});
document.addEventListener('click',function(e){var b=e.target.closest('[data-confirm]');if(b&&!confirm(b.getAttribute('data-confirm')))e.preventDefault()});
</script>
</body>
</html>

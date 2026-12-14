<?php
if (edit_mode() && !headers_sent()) { header('Cache-Control: no-store'); header('X-Robots-Tag: noindex, nofollow'); }
$title   = $page['title'] ?? config('site_name', 'D&S Seveo');
$current = $page['current'] ?? '';
$poles   = poles();
?>
<!doctype html>
<html lang="fr"<?= edit_mode() ? ' class="ve"' : '' ?>>
<head>
<meta charset="utf-8">
<script nonce="<?= CSP_NONCE ?>">document.documentElement.classList.add("js")</script>
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($title) ?></title>
<?php
$base  = rtrim((string)config('site_url', ''), '/');
$path  = $page['canonical'] ?? (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$canon = $base . $path;
$ogimg = $base . ($page['image'] ?? '/assets/hero-grapes.jpg');
?>
<?php if (!empty($page['description'])): ?><meta name="description" content="<?= e($page['description']) ?>"><?php endif ?>
<?php if (!empty($page['noindex'])): ?><meta name="robots" content="noindex,follow"><?php else: ?><link rel="canonical" href="<?= e($canon) ?>"><?php endif ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(config('site_name', 'D&S Seveo')) ?>">
<meta property="og:locale" content="fr_FR">
<meta property="og:title" content="<?= e($title) ?>">
<?php if (!empty($page['description'])): ?><meta property="og:description" content="<?= e($page['description']) ?>"><?php endif ?>
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e($ogimg) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600;700&family=Jost:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<?php if (edit_mode()): ?><link rel="stylesheet" href="<?= e(asset('css/editor.css')) ?>"><?php endif ?>
<?php if ($current === 'home'): ?><?= org_jsonld() ?><?php endif ?>
</head>
<body>
<?= logo_sprite() ?>

<header class="nav">
  <div class="shell nav-in">
    <a href="/" aria-label="D&amp;S Seveo"><?= logo_html('', false) ?></a>
    <nav class="nav-links" id="menu" aria-label="Navigation principale">
      <a href="/"<?= $current === 'home' ? ' aria-current="page"' : '' ?>>Seveo</a>
      <?= tr('a', 'La maison', 'About us', ['href' => '/la-maison'] + ($current === 'maison' ? ['aria-current' => 'page'] : [])) ?>
      <div class="dd">
        <?= tr('button', 'Nos pôles', 'Our divisions', ['type' => 'button', 'class' => 'dd-btn' . (isset($poles[$current]) ? ' is-current' : ''), 'aria-haspopup' => 'true', 'aria-expanded' => 'false']) ?>
        <ul class="dd-menu">
          <?php foreach ($poles as $slug => $p): ?>
          <li style="--c:var(<?= e($p['hue']) ?>)"><a href="/<?= e($slug) ?>"<?= $current === $slug ? ' aria-current="page"' : '' ?>><?= tr('span', 'Seveo ' . $p['short'][0], 'Seveo ' . $p['short'][1]) ?></a></li>
          <?php endforeach ?>
        </ul>
      </div>
      <?= tr('a', 'Nous écrire', 'Contact us', ['href' => '/contact', 'class' => 'nav-cta'] + ($current === 'contact' ? ['aria-current' => 'page'] : [])) ?>
      <?= social_render('social-nav') ?>
      <span class="lang">
        <button type="button" data-lang="fr" aria-pressed="true">FR</button>
        <span aria-hidden="true">/</span>
        <button type="button" data-lang="en" aria-pressed="false">EN</button>
      </span>
    </nav>
    <button type="button" class="burger" aria-label="Menu" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span></button>
  </div>
</header>

<main id="top"<?= $page['main_attrs'] ?? '' ?>>
<?= $content ?>
</main>

<footer class="foot">
  <div class="shell foot-in">
    <?= logo_html() ?>
    <?= tr('p', '© ' . date('Y') . ' D&amp;S Seveo. Tous droits réservés.', '© ' . date('Y') . ' D&amp;S Seveo. All rights reserved.') ?>
    <nav aria-label="Pied de page">
      <?= tr('a', 'Nos pôles', 'Our divisions', ['href' => '/#poles']) ?>
      <?= tr('a', 'La maison', 'About us', ['href' => '/la-maison']) ?>
      <?= tr('a', 'Contact', 'Contact', ['href' => '/contact']) ?>
      <?= tr('a', 'Mentions légales', 'Legal notice', ['href' => '/mentions-legales']) ?>
      <?= tr('a', 'Confidentialité (RGPD)', 'Privacy (GDPR)', ['href' => '/confidentialite']) ?>
    </nav>
  </div>
  <?= social_render('social-foot') !== '' ? '<div class="shell foot-social">' . social_render('social-foot') . '</div>' : '' ?>
  <div class="shell foot-sk">
    <details>
      <?= tr('summary', 'Recherches fréquentes', 'Popular searches') ?>
      <ul>
        <?php foreach (seo_keywords() as $sk => $sv): ?><li><a href="<?= e(seo_page_url($sk, 'bordeaux')) ?>"><?= e($sv['label']) ?></a></li><?php endforeach ?>
      </ul>
    </details>
  </div>
</footer>
<script nonce="<?= CSP_NONCE ?>" src="<?= e(asset('js/site.js')) ?>"></script>
<?php if (edit_mode()): ?><script nonce="<?= CSP_NONCE ?>" type="application/json" id="ve-icons"><?= icon_library_json() ?></script><script nonce="<?= CSP_NONCE ?>" src="<?= e(asset('js/editor.js')) ?>" data-csrf="<?= e(csrf_token()) ?>"></script><?php endif ?>
</body>
</html>

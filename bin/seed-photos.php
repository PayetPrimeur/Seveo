<?php
if (PHP_SAPI !== 'cli') exit('Ce script se lance en ligne de commande (voir ajouter-photos.bat).');
define('IMG_TEST_MODE', true);
require dirname(__DIR__) . '/app/bootstrap.php';

$products = [
    ['wine', 'Amphores Demetra', 'Demetra', 'Demetra amphorae', 'demetra.jpg',
     'Amphores en terre cuite pour vinifier et élever vos vins.', 'Terracotta amphorae for making and ageing your wines.'],
    ['terra', 'Poterie Jamet', 'Poterie Jamet', 'Poterie Jamet', 'poterie-jamet.jpg',
     'Poteries en terre cuite non émaillée : ollas, abreuvoirs à abeilles, lombricomposteurs et plus encore.', 'Unglazed terracotta pottery: ollas, bee waterers, worm composters and more.'],
    ['environnement', 'Aqua-Osmose', 'Aqua-Osmose', 'Aqua-Osmose', 'aqua-osmose.jpg',
     'Traitement naturel de l’eau des bassins et des baignades biologiques.', 'Natural water treatment for ponds and natural swimming pools.'],
    ['environnement', 'Grunton Classic', 'Biomanity', 'Grunton Classic', 'grunton-classic.jpg',
     'Amendement organo-minéral en granulés qui retient l’eau dans le sol : maraîchage, arboriculture, viticulture, pelouses et horticulture.', 'Granular organo-mineral soil conditioner that holds water in the soil: market gardening, orchards, vines, lawns and horticulture.'],
    ['environnement', 'Grunton Protect', 'Biomanity', 'Grunton Protect', 'grunton-protect.jpg',
     'Amendement organo-minéral enrichi en fer, pour les pelouses et les plantes acidophiles.', 'Iron-enriched organo-mineral soil conditioner for lawns and acid-loving plants.'],
    ['environnement', 'KiSwell (bientôt disponible)', 'Biomanity', 'KiSwell (coming soon)', 'kiswell.jpg',
     'Hydrorétenteur biosourcé et biodégradable, bientôt disponible. Écrivez-nous pour être informé de son arrivée.', 'Bio-based, biodegradable water retainer, coming soon. Write to us to be told when it arrives.'],
    ['environnement', 'Vetsorb A', 'Biomanity', 'Vetsorb A', 'vetsorb-a.jpg',
     'Poudre minérale à la zéolithe : moins d’ammoniac et d’odeurs dans les bâtiments d’élevage.', 'Zeolite mineral powder: less ammonia and fewer odours in livestock buildings.'],
    ['environnement', 'Vetsorb B', 'Biomanity', 'Vetsorb B', 'vetsorb-b.jpg',
     'Litière minérale anti-agglomérante, pour garder la litière sèche et confortable.', 'Anti-caking mineral bedding that keeps litter dry and comfortable.'],
    ['environnement', 'Vetsorb Dry Bed', 'Biomanity', 'Vetsorb Dry Bed', 'vetsorb-dry-bed.jpg',
     'Granulés pour litière de volailles, pour aider à prévenir la dermatite des pattes.', 'Granules for poultry bedding, to help prevent foot pad dermatitis.'],
];

$pdo = db();
$created = 0; $photos = 0; $had = 0;
foreach ($products as [$pole, $title, $maker, $titleEn, $file, $summary, $summaryEn]) {
    $st = $pdo->prepare('SELECT id FROM items WHERE pole = ? AND title = ?');
    $st->execute([$pole, $title]);
    $id = (int)$st->fetchColumn();
    if (!$id) {
        $cat = category_default_id($pole);
        $desc = $summary . "\n\nContactez-nous pour connaître les modèles, les conditionnements et les disponibilités.";
        $descEn = $summaryEn . "\n\nContact us to find out about models, packaging and availability.";
        $pdo->prepare('INSERT INTO items (pole, category_id, title, maker, summary, description, specs, price, status, created_at, updated_at, title_en, summary_en, description_en, specs_en) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([$pole, $cat, $title, $maker, $summary, $desc, '[]', null, 'published', now(), now(), $titleEn, $summaryEn, $descEn, '[]']);
        $id = (int)$pdo->lastInsertId();
        $created++;
    }
    if (count(item_images($id)) > 0) { $had++; continue; }
    $path = __DIR__ . '/photos/' . $file;
    if (!is_file($path)) { echo "Photo introuvable : $file\n"; continue; }
    $tmp = tempnam(sys_get_temp_dir(), 'sv');
    copy($path, $tmp);
    [$saved, $err] = image_process($tmp, UPLOAD_ERR_OK, $file);
    @unlink($tmp);
    if ($err) { echo "$title : $err\n"; continue; }
    $pdo->prepare('INSERT INTO item_images (item_id, file, position, created_at) VALUES (?,?,?,?)')->execute([$id, $saved, 0, now()]);
    $photos++;
}
echo "$created produit(s) créé(s), $photos photo(s) ajoutée(s), $had produit(s) avaient déjà une photo.\n";

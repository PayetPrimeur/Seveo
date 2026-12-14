<?php
if (PHP_SAPI !== 'cli') exit('Ce script se lance en ligne de commande (voir ajouter-produits.bat).');
require dirname(__DIR__) . '/app/bootstrap.php';

$price = '10.00';
$list = [
    'wine' => [
        ['Amphores Demetra', 'Demetra', 'Amphores en terre cuite pour vinifier et élever vos vins.'],
        ['Amphores Jamet', 'Poterie Jamet', 'Amphores en terre cuite pour la vinification et l’élevage.'],
        ['Fûts Bossuet', 'Bossuet', 'Fûts pour l’élevage de vos vins.'],
        ['Emballages Dupin', 'Dupin', 'Emballages pour vos bouteilles et vos expéditions.'],
    ],
    'terra' => [
        ["Ollas d'irrigation", 'Poterie Jamet', "Jarres en terre cuite non émaillée, enterrées près des plantes : l'arrosage se régule tout seul."],
        ['Lombricomposteurs', 'Poterie Jamet', 'Lombricomposteurs en terre cuite pour transformer vos déchets de cuisine en compost.'],
        ['Abreuvoirs à abeilles', 'Poterie Jamet', 'Abreuvoirs en terre cuite pour offrir de l’eau aux abeilles et aux pollinisateurs.'],
        ['Cloches', 'Poterie Jamet', 'Cloches en terre cuite pour protéger et faire avancer vos cultures.'],
        ['Tours de culture', 'Poterie Jamet', 'Tours de culture en terre cuite pour cultiver en hauteur.'],
    ],
    'environnement' => [
        ['Aqua-Osmose', 'Aqua-Osmose', 'Traitement naturel de l’eau des bassins et des baignades biologiques.'],
        ['Grunton', 'Biomanity', 'Amendement organo-minéral en granulés qui retient l’eau dans le sol.'],
        ['Vetsorb', 'Biomanity', 'Litières et substrats minéraux pour assainir les bâtiments d’élevage.'],
        ['Miscanthus', '', 'Miscanthus pour le paillage et la litière.'],
    ],
];

$en = [
    'Amphores Demetra' => ['Demetra amphorae', 'Terracotta amphorae for making and ageing your wines.'],
    'Amphores Jamet' => ['Jamet amphorae', 'Terracotta amphorae for winemaking and ageing.'],
    'Fûts Bossuet' => ['Bossuet barrels', 'Barrels for ageing your wines.'],
    'Emballages Dupin' => ['Dupin packaging', 'Packaging for your bottles and shipments.'],
    'Ollas d\'irrigation' => ['Irrigation ollas', 'Unglazed terracotta jars buried next to the plants: watering regulates itself.'],
    'Lombricomposteurs' => ['Worm composters', 'Terracotta worm composters that turn your kitchen waste into compost.'],
    'Abreuvoirs à abeilles' => ['Bee waterers', 'Terracotta waterers that give bees and pollinators somewhere to drink.'],
    'Cloches' => ['Cloches', 'Terracotta cloches to protect your crops and bring them on.'],
    'Tours de culture' => ['Growing towers', 'Terracotta growing towers for growing upwards.'],
    'Aqua-Osmose' => ['Aqua-Osmose', 'Natural water treatment for ponds and natural swimming pools.'],
    'Grunton' => ['Grunton', 'Organo-mineral granular soil conditioner that holds water in the soil.'],
    'Vetsorb' => ['Vetsorb', 'Mineral bedding and substrates to keep livestock buildings healthy.'],
    'Miscanthus' => ['Miscanthus', 'Miscanthus for mulching and bedding.'],
];

$pdo = db();
$added = 0; $skipped = 0; $translated = 0;
foreach ($list as $pole => $items) {
    $cat = category_default_id($pole);
    foreach (array_reverse($items) as [$title, $maker, $summary]) {
        [$titleEn, $summaryEn] = $en[$title] ?? ['', ''];
        $descEn = $summaryEn !== '' ? $summaryEn . "\n\nContact us to find out about models and availability." : '';
        $st = $pdo->prepare('SELECT id, title_en FROM items WHERE pole = ? AND title = ?');
        $st->execute([$pole, $title]);
        if ($row = $st->fetch()) {
            $skipped++;
            if ($row['title_en'] === '' && $titleEn !== '') {
                $pdo->prepare('UPDATE items SET title_en = ?, summary_en = ?, description_en = ?, specs_en = ? WHERE id = ?')->execute([$titleEn, $summaryEn, $descEn, '[]', $row['id']]);
                $translated++;
            }
            continue;
        }
        $pdo->prepare('INSERT INTO items (pole, category_id, title, maker, summary, description, specs, price, status, created_at, updated_at, title_en, summary_en, description_en, specs_en) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([$pole, $cat, $title, $maker, $summary, $summary . "\n\nContactez-nous pour connaître les modèles et les disponibilités.", '[]', $price, 'published', now(), now(), $titleEn, $summaryEn, $descEn, '[]']);
        $added++;
    }
}
echo "$added produit(s) ajouté(s), $skipped déjà présent(s), $translated traduit(s) en anglais.\n";
echo "Ouvrez l'administration > Produits pour ajouter les photos et modifier les textes.\n";

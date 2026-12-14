<?php
if (PHP_SAPI !== 'cli') exit('Ce script se lance en ligne de commande (voir ajouter-produits.bat).');
require dirname(__DIR__) . '/app/bootstrap.php';

$ask = "Contactez-nous pour connaître les prix, les finitions et les délais.";
$askEn = 'Contact us for prices, finishes and lead times.';

$catalogue = [
    'environnement' => [
        'maker' => 'La Ferme du Miscanthus',
        'cats' => [
            ['Paillage', 'Mulching', [
                ['Paillage de miscanthus', 'Miscanthus mulch',
                 'Copeaux de miscanthus pour protéger et nourrir vos plantations toute l’année.',
                 'Miscanthus chips to protect and feed your plantings all year round.',
                 "Les copeaux de miscanthus forment un paillage naturel pour le jardin, le potager et les massifs. Ils améliorent la structure et la fertilité du sol, protègent les plantes du froid, des limaces et du dessèchement, limitent les mauvaises herbes et donnent un rendu naturel et décoratif.\n\nUne plante cultivée sans engrais ni produit chimique, produite en Bourgogne-Franche-Comté.",
                 "Miscanthus chips make a natural mulch for gardens, vegetable patches and flower beds. They improve soil structure and fertility, protect plants from cold, slugs and drying out, keep weeds down and give a natural, decorative finish.\n\nA plant grown without fertiliser or chemicals, produced in Burgundy-Franche-Comté.",
                 [['Matière', 'Copeaux de miscanthus'], ['Usage', 'Jardin, potager, massifs'], ['Origine', 'Bourgogne-Franche-Comté']],
                 [['Material', 'Miscanthus chips'], ['Use', 'Garden, vegetable patch, flower beds'], ['Origin', 'Burgundy-Franche-Comté']]],
            ]],
            ['Litières', 'Animal bedding', [
                ['Litière de miscanthus pour chats', 'Miscanthus cat litter',
                 'Une litière douce, sans poussière et très absorbante, compostable.',
                 'A soft, dust-free, highly absorbent litter that can be composted.',
                 "Cette litière de miscanthus est douce pour les pattes, sans poussière et très absorbante. Elle se composte une fois usagée : un geste simple pour l’environnement.",
                 "This miscanthus litter is gentle on paws, dust-free and highly absorbent. Once used it can be composted: a simple gesture for the environment.",
                 [['Matière', 'Miscanthus'], ['Usage', 'Litière pour chats'], ['Fin de vie', 'Compostable']],
                 [['Material', 'Miscanthus'], ['Use', 'Cat litter'], ['End of life', 'Compostable']]],
                ['Litière de miscanthus pour volailles', 'Miscanthus poultry bedding',
                 'Absorbe l’humidité et les odeurs, et aide à limiter puces, acariens et poux.',
                 'Absorbs moisture and odours and helps keep fleas, mites and lice down.',
                 "Dans le poulailler, la litière de miscanthus absorbe l’humidité et les odeurs. Elle aide à limiter la présence de puces, d’acariens et de poux, pour des volailles plus confortables.",
                 "In the hen house, miscanthus bedding absorbs moisture and odours. It helps keep fleas, mites and lice down, for more comfortable poultry.",
                 [['Matière', 'Miscanthus'], ['Usage', 'Poulailler']],
                 [['Material', 'Miscanthus'], ['Use', 'Hen house']]],
                ['Litière de miscanthus pour chevaux et bovins', 'Miscanthus bedding for horses and cattle',
                 'Une litière hypoallergénique, facile à nettoyer et à évacuer.',
                 'A hypoallergenic bedding that is easy to clean and remove.',
                 "Pour les boxes et les stabulations, la litière de miscanthus est hypoallergénique, sans poussière et très absorbante. Elle se nettoie et s’évacue facilement.",
                 "For stalls and cattle housing, miscanthus bedding is hypoallergenic, dust-free and highly absorbent. It is easy to clean and to remove.",
                 [['Matière', 'Miscanthus'], ['Usage', 'Boxes, stabulations']],
                 [['Material', 'Miscanthus'], ['Use', 'Stalls, cattle housing']]],
            ]],
            ['Professionnels', 'Professionals', [
                ['Miscanthus en vrac ou ensaché', 'Miscanthus in bulk or bagged',
                 'Pour revendeurs, paysagistes, centres équestres et éleveurs : en vrac ou ensaché, prêt à vendre.',
                 'For resellers, landscapers, riding centres and breeders: in bulk or bagged, ready to sell.',
                 "La Ferme du Miscanthus fournit les professionnels : paysagistes, centres équestres, agriculteurs, éleveurs, jardineries et revendeurs. Le miscanthus est livré en vrac ou ensaché, prêt à être commercialisé, avec des solutions adaptées aux besoins des chantiers et des projets de grande ampleur.",
                 "La Ferme du Miscanthus supplies professionals: landscapers, riding centres, farmers, breeders, garden centres and resellers. Miscanthus is delivered in bulk or bagged, ready to be sold, with solutions suited to the needs of large sites and projects.",
                 [['Conditionnement', 'Vrac ou ensaché'], ['Pour', 'Revendeurs, paysagistes, éleveurs']],
                 [['Packaging', 'Bulk or bagged'], ['For', 'Resellers, landscapers, breeders']]],
            ]],
        ],
    ],
];

$pdo = db();
$specs = fn(array $s) => json_encode(array_map(fn($r) => ['k' => $r[0], 'v' => $r[1]], $s), JSON_UNESCAPED_UNICODE);
$added = 0; $skipped = 0;
foreach ($catalogue as $pole => $def) {
    foreach ($def['cats'] as [$catName, $catEn, $items]) {
        $slug = slugify($catName);
        $st = $pdo->prepare('SELECT id FROM categories WHERE pole = ? AND slug = ?');
        $st->execute([$pole, $slug]);
        $catId = (int)$st->fetchColumn();
        if (!$catId) {
            $pdo->prepare('INSERT INTO categories (pole, name, slug, is_default, created_at, name_en) VALUES (?,?,?,0,?,?)')->execute([$pole, $catName, $slug, now(), $catEn]);
            $catId = (int)$pdo->lastInsertId();
        }
        foreach (array_reverse($items) as [$t, $tEn, $sum, $sumEn, $desc, $descEn, $sp, $spEn]) {
            $st = $pdo->prepare('SELECT id FROM items WHERE pole = ? AND title = ?');
            $st->execute([$pole, $t]);
            if ($st->fetchColumn()) { $skipped++; continue; }
            $pdo->prepare('INSERT INTO items (pole, category_id, title, maker, summary, description, specs, price, status, created_at, updated_at, title_en, summary_en, description_en, specs_en) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$pole, $catId, $t, $def['maker'], $sum, $desc . "\n\n" . $ask, $specs($sp), null, 'published', now(), now(), $tEn, $sumEn, $descEn . "\n\n" . $askEn, $specs($spEn)]);
            $added++;
        }
    }
}
echo "$added produit(s) ajouté(s), $skipped déjà présent(s).\n";
echo "Ouvrez l'administration > Produits pour ajouter les photos et les prix.\n";

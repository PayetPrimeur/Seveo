<?php
declare(strict_types=1);

function poles(): array
{
    return [
        'wine' => [
            'hue' => '--wine', 'image' => 'wine.jpg', 'source' => null,
            'short'   => ['Wine', 'Wine'],
            'eyebrow' => ['Vigne &amp; chai', 'Vineyard &amp; cellar'],
            'lead'    => [
                "Amphores Jamet et Demetra, fûts Bossuet et emballages Dupin. Nous travaillons avec plusieurs fabricants pour trouver la terre, la forme et le volume qui conviennent à votre cuvée.",
                'Jamet and Demetra amphorae, Bossuet barrels and Dupin packaging. We work with several makers to find the clay, the shape and the volume that suit your cuvée.',
            ],
            'tags' => [['Amphores Demetra', 'Demetra amphorae'], ['Amphores Jamet', 'Jamet amphorae'], ['Fûts Bossuet', 'Bossuet barrels'], ['Emballages Dupin', 'Dupin packaging']],
            'alt'  => ['Jarres en terre cuite alignées dans un chai, devant des rangées de barriques', 'Terracotta wine jars lined up in a cellar in front of rows of barrels'],
        ],
        'terra' => [
            'hue' => '--terra', 'image' => 'terra.jpg', 'source' => 'Poterie Jamet',
            'short'   => ['Terra', 'Terra'],
            'eyebrow' => ['Jardin &amp; potager', 'Garden &amp; vegetable patch'],
            'lead'    => [
                "Tout l'accessoire en terre cuite de la Poterie Jamet : ollas d'irrigation, lombricomposteurs, abreuvoirs à abeilles, cloches et tours de culture. Argile non émaillée, arrosage qui se régule tout seul.",
                'The full terracotta range from Poterie Jamet: irrigation ollas, worm composters, bee waterers, cloches and growing towers. Unglazed clay, watering that regulates itself.',
            ],
            'tags' => [["38 modèles d'ollas, de 0,5 à 35 L", '38 olla models, 0.5 to 35 L'], ['Lombricomposteurs', 'Worm composters'], ['Abreuvoirs à abeilles', 'Bee waterers'], ['Ornementation', 'Ornamental ware']],
            'alt'  => ['Poterie Jamet en terre cuite, avec des branches d’olivier au premier plan', 'Jamet terracotta pot with olive branches in the foreground'],
        ],
        'environnement' => [
            'hue' => '--env', 'image' => 'environnement.jpg', 'source' => 'Aqua-Osmose · Biomanity',
            'short'   => ['Environnement', 'Environment'],
            'eyebrow' => ['Eau, sol &amp; élevage', 'Water, soil &amp; livestock'],
            'lead'    => [
                "Des solutions naturelles pour l'eau, le sol et l'élevage : Aqua-Osmose pour les bassins et les baignades biologiques, Biomanity pour les sols et les litières avec les gammes Grunton et Vetsorb, et le miscanthus.",
                'Natural solutions for water, soil and livestock: Aqua-Osmose for ponds and natural pools, Biomanity for soils and bedding with the Grunton and Vetsorb ranges, and miscanthus.',
            ],
            'tags' => [['Traitement de l’eau', 'Water treatment'], ['Grunton : sols et pelouses', 'Grunton: soils and lawns'], ['Vetsorb : litières d’élevage', 'Vetsorb: livestock bedding'], ['Miscanthus', 'Miscanthus']],
            'alt'  => ['Goutte d’eau tombant dans une eau calme, avec ses ondes concentriques', 'A water drop falling into still water, with its concentric ripples'],
        ],
    ];
}

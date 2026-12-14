<?php
declare(strict_types=1);

function seo_cities(): array
{
    return [
        'bordeaux'  => ['name' => 'Bordeaux',  'in' => 'à Bordeaux'],
        'chablis'   => ['name' => 'Chablis',   'in' => 'à Chablis'],
        'bourgogne' => ['name' => 'Bourgogne', 'in' => 'en Bourgogne'],
        'loire'     => ['name' => 'Loire',     'in' => 'en Loire'],
    ];
}

function seo_keywords(): array
{
    return [
        'jarres'           => ['label' => 'Jarres',            'long' => 'Jarres de vinification',               'pole' => 'wine',      'lead' => 'jarres de vinification et d’élevage choisies auprès de fabricants sélectionnés'],
        'amphores'         => ['label' => 'Amphores',          'long' => 'Amphores pour le vin',                 'pole' => 'wine',      'lead' => 'amphores en terre cuite pour la vinification et l’élevage de vos vins'],
        'ceramique'        => ['label' => 'Céramique',         'long' => 'Céramique pour le vin',                'pole' => 'wine',      'lead' => 'contenants en céramique et terre cuite choisis pour le chai'],
        'vin'              => ['label' => 'Vin',               'long' => 'Équipement de chai pour le vin',       'pole' => 'wine',      'lead' => 'amphores, jarres, fûts et emballages pour les professionnels du vin'],
        'poterie'          => ['label' => 'Poterie',           'long' => 'Poterie en terre cuite',               'pole' => 'terra',     'lead' => 'poterie en terre cuite non émaillée pour le jardin et le potager'],
        'ollas'            => ['label' => 'Ollas',             'long' => 'Ollas d’irrigation',                   'pole' => 'terra',     'lead' => 'ollas d’irrigation en terre cuite, de 0,5 à 35 litres, pour arroser moins et mieux'],
        'filtration-eau'   => ['label' => 'Filtration de l’eau', 'long' => 'Filtration de l’eau pour bassins',   'pole' => 'environnement', 'lead' => 'analyse, bactéries naturelles et filtration sur mesure avec les solutions Aqua Osmose'],
        'bassins'          => ['label' => 'Bassins',           'long' => 'Bassins et baignades naturelles',      'pole' => 'environnement', 'lead' => 'solutions Aqua Osmose pour bassins, baignades biologiques et aquariums'],
        'hydroretenteur'   => ['label' => 'Hydrorétenteur',    'long' => 'Hydrorétenteur pour le sol',            'pole' => 'environnement', 'lead' => 'hydrorétenteurs Grunton de Biomanity pour garder l’eau dans le sol et arroser moins'],
        'litiere-elevage'  => ['label' => 'Litière d’élevage', 'long' => 'Litière minérale pour élevage',         'pole' => 'environnement', 'lead' => 'litières et substrats minéraux Vetsorb de Biomanity pour assainir les bâtiments d’élevage'],
    ];
}

function seo_texts(): array
{
    static $t = null;
    if ($t === null) {
        $raw = @file_get_contents(APP_DIR . '/data/seo_texts.json');
        $t = $raw ? (json_decode($raw, true) ?: []) : [];
    }
    return $t;
}

function seo_page_exists(string $k, string $c): bool
{
    return isset(seo_keywords()[$k], seo_cities()[$c], seo_texts()[$k][$c]);
}

function seo_page_url(string $k, string $c): string
{
    return '/' . $k . '/' . $c;
}

function seo_page_meta(string $k, string $c): array
{
    $kw = seo_keywords()[$k];
    $city = seo_cities()[$c];
    $desc = seo_desc($kw['long'] . ' ' . $city['in'] . ' : ' . $kw['lead'] . '.', [
        'Conseil de Damien et Sacha, de la sélection à la mise en service.',
        'Réponse sous deux jours ouvrés.',
    ]);
    return ['title' => seo_title($kw['long'] . ' ' . $city['in']), 'description' => $desc];
}

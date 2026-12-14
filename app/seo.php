<?php
declare(strict_types=1);

const SEO_TITLE_MAX = 60;
const SEO_DESC_MIN = 120;
const SEO_DESC_MAX = 155;

function seo_name(): string
{
    return (string)config('site_name', 'D&S Seveo');
}

function seo_cut(string $t, int $max): string
{
    $t = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($t))) ?? '');
    if (mb_strlen($t) <= $max) return $t;
    $c = mb_substr($t, 0, $max - 1);
    $sp = mb_strrpos($c, ' ');
    if ($sp !== false && $sp > $max * 0.6) $c = mb_substr($c, 0, $sp);
    return rtrim($c, " ,;:.–-") . '…';
}

function seo_title(string $subject): string
{
    $suffix = ' | ' . seo_name();
    return seo_cut($subject, SEO_TITLE_MAX - mb_strlen($suffix)) . $suffix;
}

function seo_desc(string $text, array $fillers = []): string
{
    $name = seo_name();
    $d = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($text))) ?? '');
    if ($d !== '' && !preg_match('/[.!?…]$/u', $d)) $d .= '.';
    if (mb_stripos($d, $name) === false) $d = ($d === '' ? '' : $d . ' ') . 'Chez ' . $name . '.';
    foreach ($fillers as $f) {
        if (mb_strlen($d) >= SEO_DESC_MIN) break;
        $d .= ' ' . $f;
    }
    return seo_cut($d, SEO_DESC_MAX);
}

function seo_pages(): array
{
    return [
        'home' => [
            'Amphores, ollas et solutions naturelles',
            "D&S Seveo réunit trois pôles : Wine, Terra et Environnement. Des fabricants choisis un à un, des matières durables et un vrai accompagnement.",
        ],
        'maison' => [
            'La maison : notre histoire et nos engagements',
            "Découvrez l'histoire de D&S Seveo, ses deux associés Damien et Sacha, et nos engagements : fabricants choisis, matières durables, accompagnement complet.",
        ],
        'contact' => [
            'Contact et demande de renseignements',
            "Contactez D&S Seveo par e-mail, par téléphone ou avec le formulaire : une question, un conseil ou un projet ? Nous répondons sous deux jours ouvrés.",
        ],
        'wine' => [
            'Seveo Wine : amphores, fûts et emballages',
            "Seveo Wine, le pôle vin de D&S Seveo : amphores Jamet et Demetra, fûts Bossuet et emballages Dupin choisis auprès de fabricants sélectionnés.",
        ],
        'terra' => [
            'Seveo Terra : ollas et poterie pour le jardin',
            "Seveo Terra, le pôle jardin de D&S Seveo : ollas d'irrigation, lombricomposteurs, abreuvoirs à abeilles et poteries en terre cuite non émaillée.",
        ],
        'environnement' => [
            'Seveo Environnement : eau, sol et élevage',
            "Seveo Environnement, le pôle de D&S Seveo : Aqua-Osmose pour les bassins, Biomanity pour les sols et les litières, et le miscanthus. Solutions naturelles.",
        ],
        'mentions' => [
            'Mentions légales du site',
            "Mentions légales du site D&S Seveo : éditeur, directeur de la publication, hébergeur, propriété intellectuelle et responsabilité. Informations légales complètes.",
        ],
        'confidentialite' => [
            'Politique de confidentialité (RGPD)',
            "Politique de confidentialité de D&S Seveo : données collectées par les formulaires, durée de conservation, vos droits RGPD et comment les exercer.",
        ],
        '404' => ['Page introuvable (erreur 404)', "Cette page de D&S Seveo n'existe pas ou a été déplacée. Retournez à l'accueil pour découvrir nos trois pôles : Wine, Terra et Environnement."],
    ];
}

function seo_for(string $key): array
{
    [$subject, $desc] = seo_pages()[$key];
    return ['title' => seo_title($subject), 'description' => seo_desc($desc)];
}

function org_jsonld(): string
{
    $base = rtrim((string)config('site_url', ''), '/');
    $d = ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => seo_name(), 'legalName' => 'SAS D&S SEVEO', 'url' => $base . '/'];
    $mail = (string)config('contact_email', '');
    if ($mail !== '' && !str_contains($mail, 'exemple.fr')) $d['email'] = $mail;
    $tel = (string)config('contact_phone', '');
    if ($tel !== '' && !str_contains($tel, '00 00 00')) $d['telephone'] = $tel;
    if (preg_match('/^(.+?),\s*(\d{5})\s+(.+)$/u', legal('address'), $m)) {
        $d['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $m[1], 'postalCode' => $m[2], 'addressLocality' => $m[3], 'addressCountry' => 'FR'];
    }
    $same = array_values(social_links());
    if ($same) $d['sameAs'] = $same;
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
}

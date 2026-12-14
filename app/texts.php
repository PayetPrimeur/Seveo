<?php
declare(strict_types=1);

function site_text_defs(): array
{
    static $d = null;
    if ($d !== null) return $d;
    $rows = [
        ['home.hero_title', 'Accueil', 'Titre de la bannière', 'Trois univers, une même *exigence*.', 'Three worlds, one *standard*.'],
        ['home.hero_lead', 'Accueil', 'Texte de la bannière', "Trois pôles, une seule maison. Des fabricants choisis un à un, des matières qui traversent le temps, et un accompagnement qui ne s'arrête pas à la livraison.", 'Three divisions, one house. Makers chosen one by one, materials built to last, and a partnership that does not end at delivery.'],
        ['btn.contact', 'Boutons', 'Bouton « Nous contacter » (partout sur le site)', 'Nous contacter', 'Contact us'],
        ['btn.more', 'Boutons', 'Bouton des cartes produits', 'En savoir plus', 'Learn more'],
        ['btn.reserve', 'Boutons', 'Bouton de réservation (fiche produit)', 'Réserver', 'Reserve'],
        ['btn.pole', 'Boutons', 'Bouton des pôles (accueil)', 'Découvrir le pôle', 'Explore'],
        ['btn.house', 'Boutons', 'Bouton « La maison » (accueil)', 'Découvrir la maison', 'Meet the team'],
        ['btn.write', 'Boutons', 'Bouton du bandeau de fin : écrire', 'Nous écrire', 'Write to us'],
        ['btn.call', 'Boutons', 'Bouton du bandeau de fin : appeler', 'Nous appeler', 'Call us'],
        ['btn.poles', 'Boutons', 'Bouton du bandeau de fin : pôles', 'Découvrir nos pôles', 'Explore our divisions'],
        ['home.end_title', 'Accueil', 'Bandeau de fin : titre', 'D&S Seveo, *à votre écoute*', 'D&S Seveo, *at your service*'],
        ['home.end_text', 'Accueil', 'Bandeau de fin : texte', 'Un projet, une question, un besoin de conseil ? Damien et Sacha vous répondent sous deux jours ouvrés.', 'A project, a question, need some advice? Damien and Sacha will get back to you within two working days.'],
        ['home.intro_eyebrow', 'Accueil', 'Petit titre du bloc de présentation', 'Bienvenue chez Seveo', 'Welcome to Seveo'],
        ['home.intro_title', 'Accueil', 'Titre du bloc de présentation', 'Une maison, *trois univers*', 'One house, *three worlds*'],
        ['home.intro_text', 'Accueil', 'Texte du bloc de présentation', 'D&S Seveo est née sur le terrain, après plus de 5 années passées à équiper des chais. Damien, président, et Sacha, associé, vous conseillent des produits sélectionnés et vous accompagnent du choix jusqu’à la mise en service.', 'D&S Seveo was born in the field, after more than 5 years spent equipping cellars. Damien, president, and Sacha, partner, advise you on carefully selected products and support you from the choice to commissioning.'],
        ['home.poles_title', 'Accueil', 'Titre de la liste des pôles', 'Les trois Seveo', 'The three Seveo'],
        ['home.poles_text', 'Accueil', 'Texte de la liste des pôles', 'Chaque pôle a son univers, ses fabricants et ses spécialistes. Choisissez le vôtre.', 'Each division has its own world, its makers and its specialists. Pick yours.'],
        ['home.contact_title', 'Accueil', 'Titre du bloc formulaire', 'Parlons de votre projet', "Let's talk about your project"],
        ['home.contact_text', 'Accueil', 'Texte du bloc formulaire', 'Un chai à équiper, un potager à irriguer, un bassin à rééquilibrer, des séances à organiser ? Écrivez-nous ce que vous cherchez : nous répondons sous deux jours ouvrés.', 'A cellar to equip, a garden to irrigate, a pond to rebalance, sessions to arrange? Tell us what you are looking for — we reply within two working days.'],

        ['maison.hero_title', 'La maison', 'Titre de la bannière', 'Deux associés, *trois métiers*.', 'Two partners, *three trades*.'],
        ['maison.hero_lead', 'La maison', 'Texte de la bannière', "Bienvenue chez D&S Seveo : une maison à taille humaine, née de la passion du vin, de la terre, de l'eau et du vivant.", 'Welcome to D&S Seveo: a human-sized house, born from a passion for wine, earth, water and the living world.'],
        ['maison.hist_title', 'La maison', 'Titre « Notre histoire »', 'Née sur le *terrain*', 'Born in the *field*'],
        ['maison.hist_text', 'La maison', 'Texte « Notre histoire »', 'D&S Seveo est née sur le terrain, après plus de 5 années passées à équiper des chais. Damien, président, et Sacha, associé, vous conseillent des produits sélectionnés et vous accompagnent du choix jusqu’à la mise en service.', 'D&S Seveo was born in the field, after more than 5 years spent equipping cellars. Damien, president, and Sacha, partner, advise you on carefully selected products and support you from the choice to commissioning.'],
        ['maison.stat1_num', 'La maison', 'Chiffre clé 1 (le nombre)', '5+', '5+'],
        ['maison.stat1', 'La maison', 'Chiffre clé 1 (le texte)', 'années à équiper des chais', 'years equipping cellars'],
        ['maison.stat2_num', 'La maison', 'Chiffre clé 2 (le nombre)', '2', '2'],
        ['maison.stat2', 'La maison', 'Chiffre clé 2 (le texte)', 'associés à votre écoute', 'partners at your service'],
        ['maison.stat3_num', 'La maison', 'Chiffre clé 3 (le nombre)', '3', '3'],
        ['maison.stat3', 'La maison', 'Chiffre clé 3 (le texte)', 'pôles, une même exigence', 'divisions, one standard'],
        ['maison.crea_title', 'La maison', 'Titre « Les créateurs »', 'Deux parcours, une même passion', 'Two paths, one shared passion'],
        ['maison.crea_lead', 'La maison', 'Phrase sous le titre des créateurs', 'Le goût du vin, le savoir-faire des amphores et une même vision de la qualité et du bien-être.', 'The taste of wine, amphora know-how and a shared vision of quality and well-being.'],
        ['maison.damien_role', 'La maison', 'Damien : fonction', 'Président-directeur général', 'Chairman and CEO'],
        ['maison.damien_1_icon', 'La maison', 'Damien : icône 1', 'vin', 'vin'],
        ['maison.damien_1_title', 'La maison', 'Damien : titre 1', 'Univers viticole', 'Wine world'],
        ['maison.damien_1_text', 'La maison', 'Damien : texte 1', 'Passion du vin et des amphores', 'A passion for wine and amphorae'],
        ['maison.damien_2_icon', 'La maison', 'Damien : icône 2', 'poignee', 'poignee'],
        ['maison.damien_2_title', 'La maison', 'Damien : titre 2', 'Savoir-faire', 'Know-how'],
        ['maison.damien_2_text', 'La maison', 'Damien : texte 2', 'Expérience et sélection exigeante', 'Experience and a demanding selection'],
        ['maison.damien_3_icon', 'La maison', 'Damien : icône 3', 'cadre', 'cadre'],
        ['maison.damien_3_title', 'La maison', 'Damien : titre 3', 'Art de vivre', 'Art of living'],
        ['maison.damien_3_text', 'La maison', 'Damien : texte 3', 'Sport et bien-être', 'Sport and well-being'],
        ['maison.sacha_role', 'La maison', 'Sacha : fonction', 'Associé', 'Partner'],
        ['maison.sacha_1_icon', 'La maison', 'Sacha : icône 1', 'vin', 'vin'],
        ['maison.sacha_1_title', 'La maison', 'Sacha : titre 1', 'Univers viticole', 'Wine world'],
        ['maison.sacha_1_text', 'La maison', 'Sacha : texte 1', 'Passion du vin et des amphores', 'A passion for wine and amphorae'],
        ['maison.sacha_2_icon', 'La maison', 'Sacha : icône 2', 'feuille', 'feuille'],
        ['maison.sacha_2_title', 'La maison', 'Sacha : titre 2', 'Culture du produit', 'Product culture'],
        ['maison.sacha_2_text', 'La maison', 'Sacha : texte 2', 'Qualité, matières et durabilité', 'Quality, materials and sustainability'],
        ['maison.sacha_3_icon', 'La maison', 'Sacha : icône 3', 'cadre', 'cadre'],
        ['maison.sacha_3_title', 'La maison', 'Sacha : titre 3', 'Art de vivre', 'Art of living'],
        ['maison.sacha_3_text', 'La maison', 'Sacha : texte 3', 'Sport et bien-être', 'Sport and well-being'],
        ['maison.crea_foot', 'La maison', 'Phrase sous les deux cartes', 'Une même exigence, des sensibilités complémentaires.', 'The same standard, complementary sensibilities.'],

        ['contact.hero_title', 'Contact', 'Titre de la bannière', 'Écrivez-nous, nous *vous répondons*.', 'Write to us, we *will reply*.'],
        ['contact.hero_lead', 'Contact', 'Texte de la bannière', 'Un projet, une question, un conseil : nous sommes à votre écoute.', 'A project, a question, some advice: we are listening.'],
        ['contact.title', 'Contact', 'Titre du bloc', 'Parlons de votre projet', "Let's talk about your project"],
        ['contact.text', 'Contact', 'Texte du bloc', 'Un chai à équiper, un potager à irriguer, un bassin à rééquilibrer, des séances à organiser ? Dites-nous ce que vous cherchez : nous répondons sous deux jours ouvrés.', 'A cellar to equip, a garden to irrigate, a pond to rebalance, sessions to arrange? Tell us what you are looking for — we reply within two working days.'],

        ['quals.title', 'Engagements (accueil et La maison)', 'Titre « Nos engagements »', 'Ce que nous vous promettons', 'What we promise you'],
        ['quals.1_icon', 'Engagements (accueil et La maison)', 'Engagement 1 : icône', 'loupe', 'loupe'],
        ['quals.1_title', 'Engagements (accueil et La maison)', 'Engagement 1 : titre', 'Fabricants choisis un à un', 'Makers chosen one by one'],
        ['quals.1_text', 'Engagements (accueil et La maison)', 'Engagement 1 : texte', 'Chaque produit vient d’un fabricant que nous avons sélectionné pour la qualité de son travail.', 'Every product comes from a maker we have selected for the quality of their work.'],
        ['quals.2_icon', 'Engagements (accueil et La maison)', 'Engagement 2 : icône', 'pousse', 'pousse'],
        ['quals.2_title', 'Engagements (accueil et La maison)', 'Engagement 2 : titre', 'Matières qui durent', 'Materials built to last'],
        ['quals.2_text', 'Engagements (accueil et La maison)', 'Engagement 2 : texte', 'Terre cuite non émaillée, fûts, solutions naturelles : des produits pensés pour traverser le temps.', 'Unglazed terracotta, barrels, natural solutions: products made to stand the test of time.'],
        ['quals.3_icon', 'Engagements (accueil et La maison)', 'Engagement 3 : icône', 'casque', 'casque'],
        ['quals.3_title', 'Engagements (accueil et La maison)', 'Engagement 3 : titre', 'Un accompagnement complet', 'Support all the way'],
        ['quals.3_text', 'Engagements (accueil et La maison)', 'Engagement 3 : texte', 'Nous vous conseillons avant le choix et restons à vos côtés après la livraison.', 'We advise you before you choose and stay by your side after delivery.'],

        ['cta.title', 'Bandeau « Parlons de votre projet » (bas des pages)', 'Titre', 'Parlons de votre projet', "Let's talk about your project"],
        ['cta.text', 'Bandeau « Parlons de votre projet » (bas des pages)', 'Texte', 'Une question, un conseil, un devis ? Notre équipe vous répond sous deux jours ouvrés.', 'A question, some advice, a quote? Our team replies within two working days.'],
    ];
    foreach (poles() as $slug => $p) {
        $rows[] = ['pole.' . $slug . '.lead', 'Textes des pôles', 'Seveo ' . html_entity_decode($p['short'][0]) . ' : texte de présentation', html_entity_decode($p['lead'][0]), html_entity_decode($p['lead'][1])];
    }
    $ctaT = ['wine' => ['Un projet autour de Seveo Wine ?', 'A project with Seveo Wine?'], 'terra' => ['Un projet autour de Seveo Terra ?', 'A project with Seveo Terra?'], 'environnement' => ['Un projet autour de Seveo Environnement ?', 'A project with Seveo Environment?']];
    $ctaX = [
        'wine' => ['Un chai à équiper ? Parlons de vos cuvées.', 'A cellar to equip? Let’s talk about your wines.'],
        'terra' => ['Un jardin à irriguer ? Parlons de vos cultures.', 'A garden to irrigate? Let’s talk about your crops.'],
        'environnement' => ['Un bassin, un sol ou un élevage à améliorer ? Parlons-en.', 'A pond, a soil or a herd to improve? Let’s talk.'],
    ];
    foreach (poles() as $slug => $p) {
        $n = html_entity_decode($p['short'][0]);
        $rows[] = ['pole.' . $slug . '.cta_title', 'Textes des pôles', 'Seveo ' . $n . ' : titre du bloc « Nous contacter »', $ctaT[$slug][0], $ctaT[$slug][1]];
        $rows[] = ['pole.' . $slug . '.cta_text', 'Textes des pôles', 'Seveo ' . $n . ' : petit texte du bloc « Nous contacter »', $ctaX[$slug][0], $ctaX[$slug][1]];
    }

    $bold = [
        'home.hero_lead' => [['fabricants choisis un à un', 'accompagnement'], ['Makers chosen one by one', 'partnership']],
        'home.intro_text' => [['plus de 5 années', 'jusqu’à la mise en service'], ['more than 5 years', 'to commissioning']],
        'home.poles_text' => [['Choisissez le vôtre'], ['Pick yours']],
        'home.contact_text' => [['deux jours ouvrés'], ['two working days']],
        'maison.hero_lead' => [['taille humaine'], ['human-sized']],
        'maison.hist_text' => [['plus de 5 années', 'jusqu’à la mise en service'], ['more than 5 years', 'to commissioning']],
        'contact.hero_lead' => [['à votre écoute'], ['listening']],
        'contact.text' => [['deux jours ouvrés'], ['two working days']],
        'quals.1_text' => [['sélectionné'], ['selected']],
        'quals.2_text' => [['traverser le temps'], ['stand the test of time']],
        'quals.3_text' => [['après la livraison'], ['after delivery']],
        'cta.text' => [['deux jours ouvrés'], ['two working days']],
        'pole.wine.lead' => [['plusieurs fabricants'], ['several makers']],
        'pole.terra.lead' => [['Poterie Jamet', 'Argile non émaillée'], ['Poterie Jamet', 'Unglazed clay']],
        'pole.environnement.lead' => [['Aqua-Osmose', 'Biomanity'], ['Aqua-Osmose', 'Biomanity']],
        'pole.wine.cta_text' => [['Un chai à équiper'], ['A cellar to equip']],
        'pole.terra.cta_text' => [['Un jardin à irriguer'], ['A garden to irrigate']],
        'pole.environnement.cta_text' => [['à améliorer'], ['to improve']],
    ];
    foreach ($rows as $i => $r) {
        if (!isset($bold[$r[0]])) continue;
        foreach ([3 => 0, 4 => 1] as $col => $k) {
            foreach ($bold[$r[0]][$k] as $ph) {
                $pos = mb_strpos($rows[$i][$col], $ph);
                if ($pos !== false) $rows[$i][$col] = mb_substr($rows[$i][$col], 0, $pos) . '**' . $ph . '**' . mb_substr($rows[$i][$col], $pos + mb_strlen($ph));
            }
        }
    }
    $d = [];
    foreach ($rows as [$slot, $group, $label, $fr, $en]) {
        $max = (int)(ceil(mb_strlen(str_replace('*', '', $fr)) * 1.3 / 10) * 10);
        $d[$slot] = ['group' => $group, 'label' => $label, 'fr' => $fr, 'en' => $en, 'max' => max(30, $max), 'long' => mb_strlen($fr) > 90];
    }
    return $d;
}

function icon_choices(): array
{
    return [
        'vin' => 'Verre de vin',
        'poignee' => 'Poignée de main',
        'feuille' => 'Feuille',
        'cadre' => 'Paysage',
        'montagne' => 'Montagne',
        'coeur' => 'Cœur',
        'etoile' => 'Étoile',
        'bouclier' => 'Bouclier',
        'boussole' => 'Boussole',
        'poisson' => 'Poisson',
        'goutte' => 'Goutte d’eau',
        'soleil' => 'Soleil',
        'outil' => 'Outil',
        'equipe' => 'Équipe',
        'medaille' => 'Médaille',
        'velo' => 'Sport',
        'loupe' => 'Loupe',
        'pousse' => 'Jeune pousse',
        'casque' => 'Casque d’écoute',
    ];
}

function icon_svg(string $key): string
{
    static $paths = [
        'vin' => '<path d="M8 3h8l-.6 6.2a3.4 3.4 0 0 1-6.8 0L8 3z"/><path d="M12 12.6V20M8.5 21h7"/>',
        'poignee' => '<path d="m11 17 2 2a1.4 1.4 0 0 0 2-2"/><path d="m14 14 2.5 2.5a1.4 1.4 0 0 0 2-2L15.8 11"/><path d="M3 8l4-3 4.5 1.2a2 2 0 0 1 .9 3.4L10 12a1.4 1.4 0 0 0 2 2l2.5-2.4 3 .5L21 8l-4-3-3.5.6"/><path d="m21 8-.5 6.5M3 8l.5 6.5L8 18"/>',
        'feuille' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.6 5.4-7.4C9.2 12.7 11 12 13 12"/>',
        'cadre' => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="m7 15 3-4 3 3 4-5"/>',
        'montagne' => '<path d="m3 20 6.5-11 3.7 6 2.3-3.500L21 20z"/>',
        'coeur' => '<path d="M12 20.500S3.5 15.2 3.5 9a4.5 4.5 0 0 1 8.5-2 4.5 4.5 0 0 1 8.5 2c0 6.2-8.5 11.5-8.5 11.500z"/>',
        'etoile' => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.100L12 17l-5.4 2.9 1-6.100L3.2 9.500l6.1-.9z"/>',
        'bouclier' => '<path d="M12 3 4.5 6v5.500c0 4.6 3.1 8 7.5 9.5 4.4-1.5 7.5-4.9 7.5-9.500V6z"/><path d="m9 12 2.2 2.200L15.5 10"/>',
        'boussole' => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
        'poisson' => '<path d="M3 12c3-5 8-6 12-4l3 4-3 4c-4 2-9 1-12-4z"/><path d="m18 12 3-3v6z"/><circle cx="8.5" cy="11" r=".6"/>',
        'goutte' => '<path d="M12 3s6 6.3 6 11a6 6 0 0 1-12 0c0-4.7 6-11 6-11z"/>',
        'soleil' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.900l1.4 1.400M17.7 17.700l1.4 1.400M2 12h2M20 12h2M4.9 19.100l1.4-1.400M17.7 6.300l1.4-1.4"/>',
        'outil' => '<path d="M14.7 6.300a4 4 0 0 0 5 5L21 12.600a1 1 0 0 1 0 1.400l-7 7a1 1 0 0 1-1.4 0L3 11.400V3h8.400z"/><circle cx="7.5" cy="7.5" r="1"/>',
        'equipe' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.700a3.5 3.5 0 0 1 0 6.600M18 14a6.5 6.5 0 0 1 3.5 6"/>',
        'medaille' => '<circle cx="12" cy="9" r="5.5"/><path d="m8.5 14 -1.5 7 5-2.5 5 2.5-1.5-7"/>',
        'velo' => '<path d="M3 12h4l3-7 4 14 3-7h4"/>',
        'loupe' => '<circle cx="10" cy="10" r="6"/><path d="M14.500 14.500 20 20"/><path d="m7.250 10.250 2 2 3.500-4"/>',
        'pousse' => '<path d="M4.500 19.500C4.500 10 10.500 4.500 20 4c0 9.500-5 15.500-13.500 15.500"/><path d="M4.500 19.500 13 11"/>',
        'casque' => '<path d="M4.500 14v-2a7.500 7.500 0 0 1 15 0v2"/><rect x="3.500" y="13" width="3.500" height="6" rx="1.500"/><rect x="17" y="13" width="3.500" height="6" rx="1.500"/><path d="M18.750 19c0 2-2 3-5.500 3"/>',
    ];
    $p = $paths[$key] ?? $paths['etoile'];
    return '<svg class="ico" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}

function site_texts_map(bool $reload = false): array
{
    static $map = null;
    if ($map === null || $reload) {
        $map = [];
        try {
            foreach (db()->query('SELECT slot, fr, en FROM site_texts') as $r) $map[$r['slot']] = ['fr' => (string)$r['fr'], 'en' => (string)$r['en']];
        } catch (Throwable) {
            $map = [];
        }
    }
    return $map;
}

function site_text(string $slot): array
{
    $m = site_texts_map();
    if (isset($m[$slot]) && $m[$slot]['fr'] !== '') {
        return [$m[$slot]['fr'], $m[$slot]['en'] !== '' ? $m[$slot]['en'] : $m[$slot]['fr']];
    }
    $d = site_text_defs()[$slot] ?? null;
    return $d ? [$d['fr'], $d['en']] : ['', ''];
}

function text_html(string $s): string
{
    $h = htmlspecialchars($s, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $h = preg_replace('/\*\*(.+?)\*\*/us', '<strong>$1</strong>', $h) ?? $h;
    return preg_replace('/\*([^*\n]+)\*/u', '<em>$1</em>', $h) ?? $h;
}

function edit_mode(): bool
{
    static $m = null;
    if ($m === null) $m = PHP_SAPI !== 'cli' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && ($_GET['edit'] ?? '') === '1' && is_logged_in();
    return $m;
}

function ve_text_attrs(string $slot, string $fr, string $en): array
{
    $d = site_text_defs()[$slot] ?? ['label' => $slot, 'max' => 200, 'long' => false];
    return ['data-slot' => $slot, 'data-raw-fr' => $fr, 'data-raw-en' => $en, 'data-max' => (string)$d['max'], 'data-long' => $d['long'] ? '1' : '0', 'data-label' => $d['label']];
}

function tx(string $tag, string $slot, array $attrs = []): string
{
    [$fr, $en] = site_text($slot);
    if (edit_mode()) $attrs += ve_text_attrs($slot, $fr, $en);
    return tr($tag, text_html($fr), text_html($en), $attrs);
}

function stat_num(string $slot): string
{
    [$fr] = site_text($slot);
    $attrs = [];
    if (!edit_mode() && preg_match('/^\d{1,4}/', trim($fr), $m)) $attrs['data-count'] = $m[0];
    return tx('span', $slot, $attrs);
}

function icon_html(string $slot): string
{
    $file = site_images_map()[$slot] ?? null;
    if ($file !== null && logo_name_ok($file)) return '<img class="ico ico-img" src="' . e(image_url($file)) . '" alt="" width="24" height="24" loading="lazy">';
    return icon_svg(site_text($slot)[0]);
}

function icon_slot(string $slot): string
{
    $html = icon_html($slot);
    if (!edit_mode()) return $html;
    $d = site_text_defs()[$slot] ?? ['label' => $slot];
    return '<span class="ve-ico" role="button" tabindex="0" data-icon-slot="' . e($slot) . '" data-icon-label="' . e($d['label']) . '" title="Changer l’icône">' . $html . '</span>';
}

function icon_library_json(): string
{
    $o = [];
    foreach (icon_choices() as $k => $l) $o[$k] = ['label' => $l, 'svg' => icon_svg($k)];
    return json_encode($o, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
}

function btn_tr(string $tag, string $key, array $attrs = []): string
{
    return tx($tag, 'btn.' . $key, $attrs);
}

function img_attr(string $slot): string
{
    if (!edit_mode()) return '';
    $d = site_image_slots()[$slot] ?? null;
    return ' data-img-slot="' . e($slot) . '" data-img-label="' . e($d['label'] ?? $slot) . '"';
}

function site_text_save(string $slot, string $fr, string $en): void
{
    $pdo = db();
    $pdo->prepare('DELETE FROM site_texts WHERE slot = ?')->execute([$slot]);
    $pdo->prepare('INSERT INTO site_texts (slot, fr, en, updated_at) VALUES (?, ?, ?, ?)')->execute([$slot, $fr, $en, now()]);
    site_texts_map(true);
}

function site_text_reset(string $slot): void
{
    db()->prepare('DELETE FROM site_texts WHERE slot = ?')->execute([$slot]);
    site_texts_map(true);
}

const SEO_TEXT_MIN = 800;
const SEO_TEXT_MAX = 1600;

function seo_text(string $k, string $c): string
{
    $m = site_texts_map();
    $s = 'seo.' . $k . '.' . $c;
    if (isset($m[$s]) && $m[$s]['fr'] !== '') return $m[$s]['fr'];
    return (string)(seo_texts()[$k][$c] ?? '');
}

<?php
// Configuration du site. Ce fichier est un modèle : « php bin/init.php » en crée une copie (app/config.php)
// avec une clé d'installation aléatoire. Ne mettez JAMAIS app/config.php dans un dépôt public.
return [
    // 'dev' sur votre ordinateur, 'production' en ligne (cache les messages d'erreur techniques)
    'env' => 'dev',

    'site_name'     => 'D&S Seveo',
    'contact_email' => 'contact@exemple.fr',   // adresse qui reçoit les messages du site et les réservations (affichée sur la page Contact)
    'contact_phone' => '+33 5 00 00 00 00',    // numéro affiché sur la page Contact (laissez '' pour ne pas l'afficher)

    // Base de données. En local : SQLite (aucune installation). En ligne (OVH) : MySQL, voir le bloc ci-dessous.
    'db' => [
        'driver' => 'sqlite',
        'path'   => __DIR__ . '/../storage/dev.sqlite',
    ],
    /* En ligne, remplacez le bloc 'db' par :
    'db' => [
        'driver' => 'mysql',
        'host'   => 'xxxxx.mysql.db',   // fourni par OVH à la création de la base
        'name'   => 'xxxxx',
        'user'   => 'xxxxx',
        'pass'   => 'xxxxx',
    ],
    */

    // Adresse publique du site, utilisée dans les liens envoyés par e-mail (OBLIGATOIRE en ligne), sans « / » final
    'site_url' => 'http://localhost:8000',

    // À mettre à true UNIQUEMENT si l'hébergeur place le site derrière un proxy qui renseigne X-Forwarded-For
    // (vérifiez dans /check.php que l'adresse IP détectée est bien la vôtre)
    'trust_proxy' => false,

    // E-mails. 'log' = écrits dans storage/logs/mail.log (local, rien ne part).
    // En ligne : créez une adresse e-mail sur le domaine (espace client OVH) et utilisez le bloc SMTP ci-dessous.
    'mail' => ['driver' => 'log'],
    /* En ligne :
    'mail' => [
        'driver'     => 'smtp',
        'host'       => 'ssl0.ovh.net',            // ou smtp.mail.ovh.net selon l'offre (voir l'espace client)
        'port'       => 465,
        'encryption' => 'ssl',
        'user'       => 'reservations@votre-domaine.fr',
        'pass'       => 'mot de passe de cette adresse e-mail',
        'from'       => 'reservations@votre-domaine.fr',   // doit être une adresse de votre domaine
        'from_name'  => 'D&S Seveo',
    ],
    */

    // Adresses qui reçoivent les demandes de réservation et les messages du formulaire de contact (par défaut : contact_email)
    // 'reservation_to' => 'client@exemple.fr',
    // 'contact_to'     => 'client@exemple.fr',

    // Mentions légales (page /mentions-legales et /confidentialite) : à compléter avec les informations réelles de l'entreprise.
    'legal' => [
        'company'   => 'D&S Seveo',                 // raison sociale
        'form'      => 'SAS (société par actions simplifiée)',                       // forme juridique (SAS, SARL, EURL, …)
        'capital'   => '5 000,00 €',                      // capital social
        'address'   => '9 bis rue du Professeur Démons, 33140 Villenave d’Ornon',
        'siret'     => '107 658 965 00010',         // numéro SIRET
        'rcs'       => 'R.C.S. Bordeaux 107 658 965',  // immatriculation
        'vat'       => 'FR81 107 658 965',            // TVA intracommunautaire ('' si aucune)
        'director'  => 'Damien, président',                   // directeur de la publication (nom et prénom)
        'dpo_email' => '',                          // e-mail pour les demandes RGPD ('' = contact_email)
    ],

    // Clé d'installation : protège la page de diagnostic (/check.php) et, à l'étape 2, la première configuration
    'install_key' => '__INSTALL_KEY__',
];

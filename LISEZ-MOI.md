# D&S Seveo — site en PHP 

## Organisation des dossiers
- `www/`     → ce qui est visible sur Internet (pages, images, CSS). Sur OVH : le dossier `www` de l'hébergement.
- `app/`     → le code privé du site (jamais accessible depuis le web).
- `storage/` → fichiers privés (journal d'erreurs, base de test).
- `bin/`, `dev-router.php` → outils pour tester sur votre ordinateur.

## Tester sur votre ordinateur (gratuit, rien à acheter)
### Le plus simple (Windows avec WAMP) : un double-clic
1. Dézippez le projet dans un dossier à vous (par exemple `C:\seveo-php`), pas dans le dossier `www` de WAMP.
2. Démarrez WAMP (l'icône doit être verte).
3. Double-cliquez sur **demarrer.bat**. Une fenêtre noire s'ouvre : laissez-la ouverte.
4. Ouvrez http://localhost:8000 dans votre navigateur. Pour arrêter : fermez la fenêtre noire.
La clé d'installation se trouve dans le fichier `app/config.php` (ligne `install_key`). Diagnostic : http://localhost:8000/check.php?key=VOTRE_CLE

### Autre méthode (terminal)
`php bin/init.php` puis `php -S localhost:8000 -t www dev-router.php`
(avec WAMP, remplacez `php` par le chemin complet, par exemple `C:\wamp64\bin\php\php8.3.0\php.exe`).

En local la base est par défaut un simple fichier (SQLite). Pour tester avec MySQL, créez une base dans phpMyAdmin et remplacez le bloc `db` de `app/config.php` (voir les commentaires du fichier `app/config.sample.php`).

## Ce qui est en place
**Étape 1 :** pages (accueil, /wine /terra /environnement, 404), menu déroulant, FR/EN, base de données, page de diagnostic `/check.php?key=...`.

**Étape 2 : accès administrateur**
- Adresse : `/admin/` (aucun lien depuis le site).
- **Première configuration** : à la première visite, la page demande la clé d'installation (ligne `install_key` de `app/config.php`), une adresse e-mail et un mot de passe de 12 caractères minimum. Le client les choisit lui-même : personne d'autre ne les connaît. Dès que c'est fait, cette page disparaît définitivement.
- **Connexion** par mot de passe. Après 3 erreurs : blocage de 2 minutes, puis 4, 8, 16 minutes… (1 heure maximum). Pendant un blocage, même le bon mot de passe est refusé.
- **Mot de passe oublié** : un lien valable 30 minutes, utilisable une seule fois, est envoyé à l'adresse e-mail de l'administration (2 minutes minimum entre deux demandes, 5 par jour). En local (mode `dev`), le lien s'affiche à l'écran et dans `storage/logs/mail.log` ; l'envoi réel par e-mail sera ajouté à l'étape 6.
- **Sécurité** (menu de l'admin) : changer le mot de passe ou l'adresse e-mail. Changer le mot de passe déconnecte toutes les autres sessions.
- Session : déconnexion après 2 h d'inactivité (8 h au maximum). Le mot de passe n'est jamais stocké en clair, ni dans le code : seule une empreinte (Argon2id) est dans la base.

### Donner le site au client
1. Mettez le site en ligne **sans** créer de mot de passe vous-même.
2. Transmettez au client, par un canal privé (téléphone, message), la clé d'installation (ligne `install_key` de `app/config.php`).
3. Il ouvre `/admin/`, saisit la clé, son e-mail et son mot de passe. Vous ne connaissez jamais son mot de passe.
4. S'il perd à la fois son mot de passe et l'accès à son e-mail : dans phpMyAdmin, vider la table `admin` rouvre la page de première configuration (la clé d'installation est alors à nouveau nécessaire).

### À régler avant la mise en ligne
- `site_url` dans `app/config.php` : l'adresse publique du site (obligatoire, c'est elle qui est utilisée dans les liens envoyés par e-mail).
- `env` à `'production'`.
- Supprimer `www/check.php` une fois la mise en ligne vérifiée (ou la laisser : elle exige la clé).

**Étape 3 : gestion des catégories, produits et photos** (menu de l'administration : Produits / Catégories)
- Catégories : une principale par pôle (renommable, non supprimable) + autant d'autres que voulu. Supprimer une catégorie déplace ses produits dans la principale.
- Produits : pôle + catégorie (un seul menu groupé par pôle), titre, fabricant, prix, description courte (carte), description complète, caractéristiques (« Libellé : valeur », une par ligne), état publié/masqué. Liste filtrable par pôle, catégorie, état.
- Photos : 1 à 8 par produit (JPG/PNG/WebP, 8 Mo max.). Chaque photo est reconstruite par le serveur (type vérifié, métadonnées supprimées, réduite à 1600 px + miniature 640 px). La première est l'image principale ; flèches ← → pour l'ordre. Supprimer un produit ou une photo efface aussi les fichiers.
- **Étape 4 :** les produits publiés s’affichent sur les pages pôle (cartes, filtre par catégorie s’il y en a plusieurs). Le bouton « Voir la fiche » mène à la fiche produit (étape 5).
- Limites d'envoi : voir `/check.php` (upload_max_filesize / post_max_size). Si le serveur est limité, ajoutez les photos une ou deux à la fois.

## Prochaines étapes (les étapes 2 et 3 sont faites)
4. Catalogue — 5. Fiche produit, slider, suggestions — 6. Réservation par e-mail — 7. Mise en ligne OVH.

## Pages « La maison » et « Contact »

- **/la-maison** : bandeau d'accueil, « Notre histoire » avec les photos de Damien et Sacha, « Nos engagements » (3 blocs) et un bandeau « Besoin de plus d'information ? » qui mène à la page Contact.
- **/contact** : bandeau, titre + texte à gauche, e-mail et téléphone à droite, formulaire en dessous. Les messages arrivent toujours dans l'administration (Messages) et par e-mail.
- Le numéro affiché se règle dans `app/config.php` : ligne `'contact_phone' => '+33 5 00 00 00 00',` (à ajouter si elle n'existe pas ; mettre `''` pour le cacher). L'e-mail affiché est `contact_email`.
- L'accueil garde les 5 pôles, les engagements et le formulaire de contact. Dans le menu, « Seveo » mène à l'accueil et « Nos pôles » ouvre le menu déroulant.
- Chaque page de pôle se termine par trois cartes vers les autres pôles.
- Un petit trait doré plat est affiché sous les titres h3 (engagements, cartes produit, panneaux de l'accueil), pas dans les bannières.

## Référencement (SEO)

- Les titres et descriptions sont dans `app/seo.php` (pages fixes : accueil, la maison, contact, 5 pôles) ; les fiches produit les fabriquent à partir du titre et du résumé du produit.
- Règles respectées partout : titre de 30 à 60 caractères, description de 120 à 155 caractères, « D&S Seveo » présent dans les deux. Une description trop courte est complétée automatiquement, une trop longue est coupée proprement.
- Chaque page a aussi une adresse canonique et les balises de partage (Open Graph) ; la page 404 et l'administration ne sont pas indexées. Pensez à renseigner `site_url` dans `app/config.php` une fois en ligne.

## Mentions légales et RGPD

- Pages **/mentions-legales** et **/confidentialite**, liées dans le bas de chaque page. Les formulaires (contact, accueil et réservation) ont une case à cocher obligatoire « J'ai lu et j'accepte la politique de confidentialité » (contrôlée aussi côté serveur).
- Les informations de l'entreprise (forme juridique, capital, adresse, SIRET, RCS, TVA, directeur de la publication) se renseignent dans `app/config.php`, bloc `'legal'` (voir `config.sample.php`). Tant qu'elles ne sont pas remplies, la page affiche « [… à compléter] ».
- À faire valider par le client (et idéalement un juriste) : durée de conservation (3 ans), hébergeur, informations de l'entreprise.
- Rappel : les polices viennent de Google Fonts (indiqué dans la politique). Pour être 100 % conforme sans le dire, on peut les héberger sur le site.
- La page Contact se termine aussi par les cartes des 5 pôles.
- Sur les pages de pôle, les produits s'affichent 4 par ligne (3, 2 ou 1 sur petits écrans) ; au-delà, une seule ligne défile avec des flèches ou au doigt.
- Sur une page de pôle, chaque catégorie a sa propre ligne (avec son titre) ; une ligne de plus de 4 produits devient un slider. Le filtre en haut permet de n'afficher qu'une catégorie.
- L'accueil a une présentation « Une maison, cinq univers » avec cinq arches photo (un par pôle), juste sous la bannière.

## Trois pôles : Wine, Terra, Environnement

- Le site compte trois pôles, définis dans `app/poles.php` : Seveo Wine (amphores Jamet et Demetra, fûts Bossuet, emballages Dupin), Seveo Terra (poteries Jamet) et Seveo Environnement (Aqua-Osmose, Biomanity avec Grunton et Vetsorb, miscanthus).
- `/aqua` renvoie automatiquement vers `/environnement` ; `/bien-etre` et `/living` renvoient vers l'accueil.
- Les anciens pôles Bien-être et Living sont retirés du site. La migration `008_trois_poles` déplace les produits Aqua vers Environnement et supprime ceux de Bien-être et Living.
- Les images de bannière sont dans `www/assets/` (`wine.jpg`, `terra.jpg`, `environnement.jpg`) ; elles viennent des visuels du client et seront à remplacer par des photos HD sans texte.
- Pages de référencement : remplacement de « bien-être » et « mobilier de luxe » par « hydrorétenteur » et « litière d'élevage » (8 textes dans `app/data/seo_texts.json`).

- Les trois formulaires ont une question anti-spam (« combien font x + y ? » avec 4 réponses à choisir, x et y entre 0 et 9), vérifiée côté serveur (`app/captcha.php`).

## Produits Miscanthus et L'Escarpolette, page La maison

- `ajouter-produits.bat` ajoute aussi (sans doublon) 6 produits La Ferme du Miscanthus dans Terra (catégories Paillage, Litières, Professionnels) et 10 produits L'Escarpolette dans Living (Balançoires, Fauteuils & canapés, Tables & chaises), en français et en anglais, sans prix ni photo : à compléter dans l'administration > Produits.
- La page La maison contient maintenant « Notre histoire » puis « Les créateurs » (Damien et Sacha, photo + texte). Les textes sont dans `app/views/maison.php`.

## Pages de référencement (mots-clés et villes)

- 40 pages (10 mots-clés × 4 villes : Bordeaux, Chablis, Bourgogne, Loire), adresses du type `/jarres/bordeaux`, absentes du menu.
- Chaque page : bannière avec le mot-clé, la ville et « D&S Seveo » en titre, texte unique de plus de 800 caractères, bouton « Nous contacter », petite image, coordonnées, puis liens vers toutes les autres pages.
- Les textes sont dans `app/data/seo_texts.json` ; les mots-clés et villes dans `app/seo_pages.php`.
- Le bouton « Recherches fréquentes » sous le pied de page affiche la liste des mots-clés (vers la page Bordeaux).
- `/sitemap.xml` et `/robots.txt` sont générés automatiquement (renseignez `site_url` dans `app/config.php`).

## Photos du site (administration)

- Rubrique **Contenu** de l'administration (photos et textes regroupés par page) : remplacer les photos des 5 pôles, les portraits de Damien et Sacha et la petite image de chaque mot-clé des pages de référencement.
- « Photo d'origine » rétablit l'image fournie avec le site. Les photos des produits se changent depuis chaque fiche produit.
- Une photo de pôle sert partout où ce pôle apparaît (accueil, blocs « autres pôles », haut de la page du pôle). Les bannières des pages La maison, Contact, Accueil et pages légales restent fixes.
- Les photos sont enregistrées en JPEG (1600 px maximum) ; la table `site_images` est créée automatiquement.

## Textes du site (administration)

- Même rubrique **Contenu** : titres et paragraphes de l'accueil, de La maison, de Contact, des engagements, du bandeau « Parlons de votre projet » et des présentations de chaque pôle, en français et en anglais (l'anglais est facultatif).
- Chaque champ a une limite de caractères (compteur affiché sous le champ) pour ne pas déformer la mise en page. Pour mettre un mot en doré dans un titre : `*mot*` ; pour mettre des mots importants en gras dans un texte : `**mot**` (les étoiles ne comptent pas dans la limite de caractères).
- Les 40 textes des pages de référencement s'y modifient aussi (entre 800 et 1600 caractères).
- Les textes modifiés sont stockés dans la table `site_texts` (créée automatiquement).

## Réseaux sociaux (administration)

- Rubrique **Réseaux** de l'administration : Facebook, LinkedIn, X, Instagram et YouTube. Un réseau dont l'adresse est renseignée s'affiche en icône dans l'en-tête (et dans le menu sur mobile) et dans le pied de page ; un champ vide n'affiche rien.
- Chaque lien doit être en https et pointer vers le bon réseau (un lien vers un autre site est refusé). Pour ajouter un autre réseau plus tard, il suffit d'ajouter une ligne dans `app/social.php`.

## Bloc « Nous contacter » des pages de pôle

- Au-dessus des catégories de chaque pôle : un bloc avec le titre à droite et, à gauche, un petit texte et le bouton « Nous contacter ». Les textes se modifient dans l'administration, rubrique Contenu (section du pôle concerné).
- La page d'accueil contient aussi des données structurées (Organization) pour Google : nom, adresse, e-mail, téléphone et réseaux sociaux renseignés.

## Vidéo de la bannière d'accueil

- La bannière de l'accueil lit une vidéo en boucle, sans son. Une vidéo provisoire (diaporama des 5 pôles, `www/assets/hero.mp4`) est fournie.
- Dans l'administration, rubrique **Contenu**, section Accueil : « Remplacer la vidéo » (MP4 H.264 ou WebM, 15 Mo maximum), « Retirer la vidéo » (la photo s'affiche à la place) ou « Vidéo d'origine ».
- La vidéo ne se charge pas sur mobile, sur connexion lente, si le visiteur a demandé moins d'animations ou active l'économie de données (la photo s'affiche alors), et se met en pause hors de l'écran.
- Selon l'hébergement, la taille d'envoi maximale de PHP peut limiter le fichier (voir `check.php`) : en cas de refus, compressez la vidéo ou envoyez-la par FTP dans `www/assets/hero.mp4`.

## Rubrique Contenu (administration)

- Une seule page, `/admin/contenu.php`, regroupe textes et photos par page du site : Accueil (avec la vidéo), La maison (avec les portraits), Contact, Blocs communs, un bloc par pôle (textes + photo) et les pages de référencement.
- Une barre d'ancres reste fixée en haut de l'écran pendant le défilement : un clic mène à la page voulue, et la page en cours est mise en évidence.
- Les anciennes adresses /admin/photos.php et /admin/textes.php redirigent vers cette page.

## En-têtes de sécurité

- Ajoutés dans `app/bootstrap.php` : CSP (seuls les scripts du site, avec un jeton unique par page, sont exécutés ; polices Google autorisées), Permissions-Policy (caméra, micro, localisation coupés), HSTS (envoyé automatiquement quand le site est en https), COOP, X-Content-Type-Options, Referrer-Policy.
- Conséquence : pas de JavaScript écrit directement dans les attributs HTML (`onclick=` ...). Utilisez les fichiers JS ou une balise `<script nonce="<?= CSP_NONCE ?>">`. Si vous ajoutez un service externe (carte, analytics, vidéo YouTube), il faudra l'autoriser dans la ligne `Content-Security-Policy` de `app/bootstrap.php`.

## Éditeur de texte (administration)

- Chaque champ de texte a des boutons : **G** (gras) et, pour les titres, **Doré**. On sélectionne les mots puis on clique, plus besoin de taper des étoiles.
- En coulisse, le format reste `**gras**` et `*doré*` : les textes déjà enregistrés et l'affichage du site ne changent pas.
- Le texte collé est nettoyé automatiquement (mise en forme supprimée). Dans les titres, la touche Entrée est désactivée.
- Si JavaScript est désactivé, les champs redeviennent de simples champs avec les étoiles.

## Photos de l'accueil séparées des pages pôles

- Dans Contenu > Accueil, chaque pôle a deux photos propres à l'accueil : « Arche » (présentation des 5 pôles) et « Panneau » (grande photo de fond).
- La photo de la page du pôle (section du pôle) reste indépendante : elle sert en haut de la page du pôle, dans les blocs « autres pôles », sur les fiches produits et les pages de référencement.
- Tant qu'aucune photo n'est ajoutée à l'accueil, la photo du pôle est utilisée.

## Animations de texte

- Titres (h1, h2, h3) uniquement : apparition lettre par lettre avec un flou qui se précise (mot par mot au-delà de 140 caractères). Les paragraphes gardent leur apparition douce habituelle.
- Le code est dans `www/js/site.js` (bloc « TXT_OFF ») et `www/css/style.css` (fin du fichier, classes `.ta`, `.tw`, `.tc`).
- Désactivées si le visiteur a demandé de réduire les animations. Sans effet sur le référencement (le texte reste le même dans la page).
- Non appliquées aux fiches produits, aux formulaires, au menu, au pied de page ni aux panneaux de l'accueil.

## Logo (administration)

- Contenu > Logo : choix entre « Texte » (D&S SEVEO en lettres, sans ellipse) et « Image » (PNG à fond transparent conseillé, WebP ou JPG, 4 Mo max.). L'image s'affiche dans l'en-tête, sur l'accueil et en bas de page. « Supprimer l'image » revient au logo texte.
- Le bloc des 5 arches (photos + phrases) de l'accueil a été retiré : il reste le bloc de présentation puis les 5 panneaux des pôles.

## Polices

- Titres, logo texte, prix et chiffres : **Josefin Sans** (sans empattement). Textes courants, menus et boutons : **Jost**. Chargées depuis Google Fonts (`app/views/layout.php`), variables `--display`, `--logo` et `--body` en haut de `www/css/style.css`.

## Page La maison : profils avec icônes

- Chaque associé (Damien, Sacha) a une carte avec sa fonction et 3 lignes « icône + titre + texte ». Une phrase s'affiche au-dessus et une en dessous.
- Tout se modifie dans l'administration, page « Contenu », section « La maison » : textes FR/EN, fonction, photos et, pour chaque ligne, le choix de l'icône dans une liste de 15 (verre de vin, poignée de main, feuille, paysage, montagne, cœur, étoile, bouclier, boussole, poisson, goutte d'eau, soleil, outil, équipe, médaille, sport).
- Pour ajouter une icône à la liste, il faut ajouter une ligne dans `icon_choices()` et `icon_svg()` (`app/texts.php`).

## Bouton « Nous contacter » et bloc de présentation de l'accueil

- Toutes les bannières (accueil, La maison, pôles, pages de référencement) ont un bouton « Nous contacter » : sur l'accueil il mène au formulaire en bas de page, ailleurs à `/contact`.
- Le bloc « Une maison, trois univers » de l'accueil contient le texte, les deux associés (photo, nom, fonction) et deux liens. Les photos des pôles et les chiffres clés n'y sont plus (déjà présents ailleurs sur la page). Les textes et photos se modifient dans « Contenu » (accueil, La maison et chaque pôle).

## Photos des produits du client

- Les visuels envoyés par le client (retouchés : texte retiré, taille doublée) sont dans `bin/photos/`.
- `ajouter-photos.bat` (double-clic, après `demarrer.bat`) crée les produits correspondants s'ils n'existent pas (Amphores Demetra, Poterie Jamet, Aqua-Osmose, Grunton Classic, Grunton Protect, KiSwell, Vetsorb A, Vetsorb B, Vetsorb Dry Bed) et leur ajoute la photo. Un produit qui a déjà une photo n'est pas modifié. Prix « sur demande ».
- L'image de bannière de Seveo Wine est de nouveau l'ancienne (jarres dans un chai).

## Bandeau de fin de l'accueil

- Sous le formulaire de contact, un bandeau reprend le logo, un titre et un texte (modifiables dans « Contenu » > Accueil), les boutons « Nous écrire » et « Nous appeler », et les coordonnées : adresse, e-mail, téléphone.
- L'adresse vient du bloc `legal` de `app/config.php` ; l'e-mail et le téléphone de `contact_email` et `contact_phone`. Sans téléphone, la ligne et le bouton « Nous appeler » disparaissent.

## Contenu du site : modification en direct

- Dans l'administration, « Contenu du site » (`/admin/editeur.php`) affiche le vrai site. Le client clique sur un texte, un bouton ou une photo, modifie, et le changement est enregistré tout de suite sur le site en ligne.
- Une barre en haut permet de changer de page (accueil, La maison, les pôles, les pages de référencement) et de voir le rendu sur ordinateur ou sur mobile.
- Texte : une fenêtre propose le français et l'anglais, avec les boutons G (gras) et Doré. Les limites de caractères sont les mêmes qu'avant. Pages de référencement : un clic sur le texte ouvre le texte complet (800 à 1 600 caractères).
- Photo : un bouton « Photo » apparaît sur chaque photo modifiable (pôles, accueil, portraits, pages de référencement) ; on peut aussi remettre la photo d'origine.
- Boutons : seul le texte se change, jamais la destination. Un même libellé sert partout (par exemple « Nous contacter » change dans toutes les bannières). Les boutons d'envoi des formulaires, le menu, le pied de page et les mentions légales ne sont pas modifiables.
- Les produits, le logo, la vidéo d'accueil, les coordonnées et les réseaux restent dans leurs pages d'administration (« Produits », « Logo et vidéo », etc.).
- Technique : le mode édition est le site avec `?edit=1`, réservé à un administrateur connecté. Le fichier `www/js/editor.js` gère les clics, `app/admin/edit_save.php` enregistre (vérifications de session, de longueur et de format).

- La page « Logo et vidéo » (`/admin/contenu.php`) ne sert plus qu'au logo et à la vidéo de la bannière d'accueil. Les anciennes adresses `/admin/photos.php` et `/admin/textes.php` mènent à « Contenu du site ».

- Les trois chiffres clés de la page « La maison » (nombre et texte) se modifient dans « Contenu du site ». Le nombre peut s'écrire avec un signe (ex. « 12+ ») : il s'anime à l'affichage.

- Les icônes (blocs « Nos engagements » et profils de la page « La maison ») se changent dans « Contenu du site » : un clic sur l'icône permet d'envoyer sa propre image (PNG, WebP ou JPG, de préférence sur fond transparent) ou de choisir un pictogramme prêt à l'emploi, et de rétablir l'icône d'origine.

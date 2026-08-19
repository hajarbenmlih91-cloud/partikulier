# Partikulier — Documentation du thème WordPress

**Auteur :** Manus AI · **Version :** 1.2.0 · **Date :** 14 août 2026

Partikulier est un thème WordPress complet pour portail immobilier de particuliers. Il permet à n'importe qui de publier une annonce gratuitement en deux minutes, sans inscription préalable. Le thème a été conçu comme une plateforme autonome : un seul plugin est nécessaire (**Estatik**), et tout le reste — SEO, cache, conversion AVIF, données structurées, compatibilité LLM — est intégré directement dans le thème, sans jQuery et sans bibliothèque externe.

## 1. Philosophie du thème

Le thème repose sur quatre piliers. Premièrement, la **vitesse** : toutes les images uploadées sont converties automatiquement en AVIF, le cache de pages (HTML, Gzip, Brotli) est géré par le thème lui-même, le JavaScript est réduit à environ 3 ko de code vanilla sans jQuery, et les optimisations PageSpeed (preload, preconnect, lazy-loading natif, compression HTML) sont actives par défaut. L'objectif est un score PageSpeed Insights à 100 sur mobile et desktop.

Deuxièmement, la **lisibilité SEO et LLM** : le thème émet du schema.org JSON-LD complet (RealEstateListing, ItemList, WebSite + SearchAction, BreadcrumbList, RealEstateAgent), génère automatiquement sitemap.xml et robots.txt, construit un maillage géographique (pages villes et régions), et produit un HTML sémantique que les moteurs et les modèles de langage (ChatGPT, Perplexity, Gemini) peuvent lire sans exécuter de JavaScript.

Troisièmement, la **simplicité opérationnelle** : le visiteur publie son annonce depuis un formulaire front-end sans créer de compte ; le thème génère l'utilisateur en coulisse et lui envoie un e-mail de confirmation.

Quatrièmement, un **design e-commerce transposé à l'immobilier**, calqué sur les thèmes e-commerce « Woo Shop » de Royal Elementor (Royal Addons) : topbar sombre, header blanc avec barre de recherche centrale encadrée et icônes à droite, navigation en majuscules, hero photo plein cadre avec moteur de recherche posé dessus, bande de services en 4 icônes, cartes d'annonces façon « cartes produit » (prix visible en badge, bouton favoris, bouton « Voir l'annonce »), section catégories, bannières promo en deux colonnes et footer sombre multi-colonnes. La palette est sobre et rapide : orange signature `#F85525`, fond de cartes `#F6F7F8`, typographie système sans aucune police web à charger.

## 2. Architecture du thème

| Dossier / Fichier | Rôle |
|---|---|
| `style.css` + `readme.txt` | En-tête WordPress officiel (requis pour la détection du thème) |
| `functions.php` | Chargement modulaire des 11 modules |
| `inc/class-theme-setup.php` | Supports de thème, menus, tailles d'images dédiées (`pk-card`, `pk-hero`…) |
| `inc/class-scripts.php` | Chargement des assets, `pkConfig` (AJAX, nonce), preload CSS, DNS prefetch |
| `inc/class-optimization.php` | Déqueue du bloat WordPress (emoji, oEmbed, dashicons, jQuery), compression HTML, self-preconnect |
| `inc/class-seo.php` | Titres, meta description, canonical, robots, Open Graph et Twitter Cards |
| `inc/class-jsonld.php` | Génération JSON-LD @graph (RealEstateListing, ItemList, WebSite, SearchAction, RealEstateAgent, breadcrumbs) |
| `inc/class-sitemap.php` | sitemap.xml et robots.txt virtuels, purge automatique |
| `inc/class-cache.php` | Cache de page fichier (HTML + .gz + .br), purge automatique à chaque modification de contenu |
| `inc/class-avif.php` | Conversion AVIF à l'upload + balises `<picture>` `<source type="image/avif">` à l'affichage |
| `inc/class-geo.php` | Fil d'Ariane, URLs villes/régions, localisation lisible des annonces, maillage géographique |
| `inc/class-form.php` | Formulaire de dépôt d'annonce front-end (AJAX + fallback sans JS) |
| `inc/class-estatik.php` | Détection ESTATIK, overrides de templates, déqueue du CSS Estatik, méta-generator |
| `templates/` | front-page, archive, single, page, 404, search, header, footer, dépôt d'annonce |
| `estatik4/front/` | Overrides des templates ESTATIK (convention officielle du plugin) |
| `assets/css/style.css` | Feuille de style complète (mobile-first, zéro framework) |
| `assets/js/main.js` | Menu mobile, dropzone photos, soumission AJAX (vanilla JS) |

## 3. Installation pas à pas

### 3.1 Prérequis

Le thème nécessite WordPress 6.0+, PHP 7.4+ (PHP 8.x recommandé) et l'extension GD ou Imagick pour la conversion AVIF. Vérifiez dans votre hébergement que votre serveur supporte AVIF : dans l'administration WordPress, allez dans **Médias**, uploadez un JPG, et le thème convertira automatiquement l'original et toutes ses tailles en `.avif` dans `wp-content/uploads/`.

### 3.2 Étapes d'installation

1. Installez et activez **Estatik** (plugins.wordpress.org/estatik, gratuit). C'est le seul plugin requis.
2. Uploadez le dossier `partikulier` dans `wp-content/themes/`, ou importez le zip depuis **Apparence → Thèmes → Ajouter → Importer un thème**.
3. Activez le thème **Partikulier**.
4. Allez dans **Réglages → Permaliens** et choisissez « Nom de la publication » (ou « Nom de la publication avec catégorie »), puis cliquez sur **Enregistrer**. C'est indispensable pour les URLs propres des annonces et des villes.
5. Créez une page nommée **« Déposer une annonce »** dont le slug est `deposer-une-annonce`. Dans le bloc Page, sélectionnez le modèle **« Déposer une annonce »**.
5 bis. Créez une page **« Mes annonces »** dont le slug est `mes-annonces` avec le modèle **« Mes annonces »** : c'est l'espace où les annonceurs gèrent leurs annonces (statistiques, marquer vendu/loué, modifier, supprimer).
6. Configurez les types et actions dans **Estatik → Settings** : ajoutez les types de biens (Appartement, Maison, Terrain, Parking…) et les actions (Vendre, Louer).
7. Créez votre menu principal (**Apparence → Menus**) : Accueil, Annonces, Déposer une annonce, Mentions légales. Cochez « Menu principal ». Créez un second menu « Menu pied de page » (mentions légales).
8. Optionnel : uploadez votre logo via **Apparence → Personnaliser → Identité du site** ; le thème l'utilise dans le header et dans le JSON-LD `logo`.

### 3.3 Pages à créer pour un démarrage complet

| Page | Titre recommandé | Slug | Template |
|---|---|---|---|
| Accueil | (laisser vide) | `/` | front-page.php automatique |
| Dépôt d'annonce | Déposer une annonce | `deposer-une-annonce` | Déposer une annonce |
| Mentions légales | Mentions légales | `mentions-legales` | Page par défaut |
| Politique de confidentialité | Confidentialité | `confidentialite` | Page par défaut |

Les pages d'annonces, archives par ville/région/type et résultats de recherche sont générées automatiquement par le thème ; vous n'avez rien d'autre à créer.

## 4. Le formulaire de dépôt d'annonce gratuit

Le cœur du site est la page `/deposer-une-annonce/`. Tout visiteur peut publier une annonce sans créer de compte : le formulaire demande le titre, l'action (vendre/louer), le type de bien, le prix, la ville, la surface, le nombre de chambres, le nombre de salons, le nombre de salles de bains, la présence d'une terrasse et sa superficie si nécessaire, la description et jusqu'à **15 photos** (dropzone avec glisser-déposer et aperçu). La section contact a été volontairement réduite au strict nécessaire : **le nom** (obligatoire) et **au moins un** des deux — e-mail ou téléphone — puis un choix en deux boutons : **Propriétaire** ou **Mandataire**. Si l'annonceur ne fournit que son téléphone, le thème crée un compte utilisateur technique interne (e-mail fictif `@partikulier.local`) et l'annonceur accède à ses annonces via la connexion classique du site ; un vrai e-mail déclenche en plus un e-mail de confirmation avec lien vers l'espace personnel.

Côté serveur, `Partikulier_Form::process()` valide les champs, stocke le contact dans les métas `_pk_owner_name`, `_pk_owner_email`, `_pk_owner_phone` et `_pk_owner_role` (proprietaire|mandataire), crée ou réutilise un utilisateur WordPress, insère l'annonce en type `estate_property` (compatible ESTATIK), remplit les métas natives `es_price`, `es_size`, `es_rooms`, `es_bedrooms`, `es_bathrooms`, ainsi que les métas de précision `_pk_bedrooms_label`, `_pk_living_rooms`, `_pk_living_rooms_label`, `_pk_bathrooms_label`, `_pk_terrace` et `_pk_terrace_surface`. Il assigne les taxonomies `es_property_type`, `es_property_action` et `es_property_city`, téléverse les photos dans la galerie `es_property_gallery` (avec la première en image mise en avant) et initialise le statut `_pk_status = actif` avec un compteur de vues `_pk_views = 0`.

### Correspondance des champs avec Estatik

| Champ visible dans le dépôt | Métadonnée enregistrée | Utilisation |
|---|---|---|
| Nombre de chambres | `es_bedrooms` + `_pk_bedrooms_label` | Compatibilité Estatik et libellé Studio/3 chambres ou plus |
| Nombre de salons | `_pk_living_rooms` + `_pk_living_rooms_label` | Affichage Partikulier et JSON-LD |
| Nombre total indicatif de pièces | `es_rooms` | Compatibilité avec les recherches Estatik existantes |
| Nombre de salles de bains | `es_bathrooms` + `_pk_bathrooms_label` | Fiche et cartes d’annonce |
| Terrasse | `_pk_terrace` | Valeur Oui/Non |
| Superficie de terrasse | `_pk_terrace_surface` | Affichage conditionnel en m² |

Les cartes d’archive Estatik, la carte Woo-style du thème, la fiche v4 et le fallback WordPress lisent cette même correspondance. Le JSON-LD expose également les nombres de pièces, chambres et salles de bains, ainsi que la terrasse dans `additionalProperty`.

Le fonctionnement est progressif : avec JavaScript, la soumission est en AJAX (fetch + FormData, `pk_submit_listing`) ; sans JavaScript, le formulaire fonctionne en POST classique vers `admin-ajax.php` avec la même validation serveur.

Chaque image uploadée déclenche la conversion AVIF immédiate (original + toutes les tailles) via `Partikulier_AVIF`.

## 5. L'espace propriétaire (Mes annonces)

Une fois l'annonce publiée, l'annonceur accède à son espace personnel sur `/mes-annonces/` (lien « Mon espace » dans le header et la topbar dès qu'il est connecté). La page `/mes-annonces/` utilise le modèle de page « Mes annonces » : si l'utilisateur n'est pas connecté, il est redirigé vers la page de connexion avec retour automatique vers son espace après authentification.

L'espace affiche trois statistiques en haut (nombre d'annonces, annonces en ligne, vues totales) puis la liste des annonces de l'utilisateur avec miniature, date, nombre de vues, badge de statut et les actions suivantes.

| Action | Effet |
|---|---|
| Marquer vendu | `es-action-vendu` + statut `vendu` : badge noir « VENDU » sur la fiche et la carte, fiche grisée, contacts désactivés |
| Marquer loué | Idem avec statut `loue` |
| Réactiver | Remet le statut `actif` |
| Supprimer | Passe l'annonce à la corbeille WordPress (restaurable) |
| Modifier | Retour au formulaire avec les champs pré-remplis |

Seul le propriétaire de l'annonce (ou un administrateur) peut effectuer ces actions : `Partikulier_Dashboard::handle_manage()` vérifie le nonce `pk_manage_listing`, la connexion et l'auteur du post avant toute action. Le compteur de vues est unique par visiteur et par annonce (cookie 24 h) via l'action AJAX `pk_views_counter`, et s'affiche sur la fiche annonce ainsi que dans l'espace propriétaire.

Pour activer l'espace : créez une page **« Mes annonces »** avec le slug `mes-annonces` et le modèle **« Mes annonces »**, puis publiez.

## 6. Performance : viser PageSpeed Insights 100

Le thème intègre sa propre stratégie de cache, sans LiteSpeed ni WP Rocket. À la première visite anonyme, la page est rendue puis stockée en fichier statique dans `wp-content/cache/paikulier/` sous trois formats : HTML brut, `.gz` et `.br`. Les visites suivantes sont servies directement par PHP avant le chargement de WordPress complet (`plugins_loaded`), et le serveur peut même servir les variantes compressées si `mod_brotli`/`mod_deflate` n'est pas actif au niveau Apache. La purge est automatique : modification d'une annonce, d'une page, d'un commentaire, purge du cache, du sitemap et des transients. Les requêtes avec paramètres (recherches, pages de pagination) ne sont pas cachées, ce qui garantit des résultats toujours frais.

| Optimisation | Implémentation |
|---|---|
| Zéro jQuery | `wp_deregister_script('jquery')` + tout le JS en vanilla (~3 ko) |
| AVIF | Conversion à l'upload, `<picture><source type="image/avif">` automatique |
| CSS | Un seul fichier, enqueued sans blocage de rendu, preload sur accueil et fiches bien |
| JS | Un seul fichier, `defer`, aucune dépendance |
| Bloat WordPress | Emoji, oEmbed, RSD, shortlink, dashicons, query strings supprimés |
| HTML | Compression avec préservation des blocs `pre`, `textarea`, `script`, `style` |
| Lazy-loading | `loading="lazy"` natif sur toutes les images hors première vue, `fetchpriority="high"` sur le LCP |
| Preconnect/preload | Self-preconnect, DNS prefetch Google Maps (uniquement si carte ESTATIK active) |
| Cache page | HTML + Gzip + Brotli, purge auto, exclusions AJAX/connexion/feeds/queries |

**Note importante pour PageSpeed 100** : le thème atteint 100 lorsque le serveur permet la compression (Brotli ou Gzip activés dans Apache/Nginx). Sur un hébergement basique, activez `mod_deflate` ou `mod_brotli` ; le cache du thème sert déjà les fichiers `.gz`/`.br` générés, ce qui compense la plupart des configurations. Désactivez tout plugin de page builder, tout second plugin de cache et tout plugin SEO pour ne pas interférer.

## 7. SEO, données structurées et lisibilité par les LLM

### 7.1 Données structurées JSON-LD

Chaque page émet un graphe JSON-LD dans `<head>` via `wp_head`. Sur une fiche annonce, le graphe contient `RealEstateListing` (nom, description, prix avec devise, adresse postale, caractéristiques via `additionalProperty`, galerie, date de publication, agent vendeur), associé à un `RealEstateAgent` et à une `BreadcrumbList`. Sur les archives, le thème émet un `ItemList` paginé avec `position` et `url` pour chaque annonce. Sur toutes les pages, `WebSite` avec `SearchAction` permet à Google et aux LLM de comprendre la recherche interne du site.

### 7.2 SEO géographique

Le thème construit automatiquement un maillage local : l'accueil liste les 12 villes les plus actives et les 8 régions les plus actives (taxonomies `es_property_city` et `es_property_state` d'Estatik, triées par nombre d'annonces) ; chaque annonce affiche un fil d'Ariane (Accueil › Villes › Paris › Appartement 3 pièces) ; chaque fiche propose un lien « Voir les autres annonces dans cette ville » ; les titres des archives sont générés en « Annonces immobilières à {ville} ». Ce maillage est précisément ce que les moteurs et les LLM utilisent pour répondre aux requêtes locales du type « appartement à vendre à Lyon ».

### 7.3 Sitemap et robots.txt sans plugin

Le thème sert un sitemap.xml virtuel à `https://votre-site.com/sitemap.xml` contenant la page d'accueil, toutes les pages publiques, jusqu'à 5 000 annonces publiées (avec priorité et fréquence de mise à jour adaptées : les annonces récentes sont prioritaires) et les taxonomies géographiques. Le robots.txt est également servi virtuellement avec les directives `Sitemap:` et l'autorisation des bots d'IA (GPTBot, ClaudeBot, PerplexityBot) pour maximiser la visibilité auprès des LLM.

### 7.4 Pourquoi c'est lisible par les LLM

Les assistants d'IA privilégient les sites dont le contenu est directement extractible : HTML sémantique sans rendu JS obligatoire, microdonnées `itemscope`/`itemprop` dans le corps des pages (en plus du JSON-LD), descriptions méta complètes, URLs descriptives, et contenu textuel riche dans les descriptions d'annonces. Le thème interdit les plugins qui injectent du rendu JS bloquant et supprime tout le « bruit » (emoji, generator, oEmbed) qui dilue le signal.

## 8. Intégration ESTATIK (un seul plugin)

Le thème ne crée aucun post type concurrent : il utilise intégralement `estate_property` et les taxonomies d'Estatik (`es_property_type`, `es_property_action`, `es_property_city`, `es_property_state`…), ce qui garantit que les annonces déposées via le formulaire du thème apparaissent dans toutes les vues ESTATIK et réciproquement.

| Composant ESTATIK | Behaviour du thème |
|---|---|
| Templates frontend | Surcharge via `estatik4/front/` (convention officielle : template-overriding-example) renforcée par les filtres `es_template_path` et `es_template_file` |
| Fiche annonce unique | `estatik4/front/property/single.php` : design Partikulier, galerie AVIF, caractéristiques, carte contact |
| Cartes archive | `estatik4/front/property/content-archive.php` : carte épurée avec prix, localisation, surface, pièces |
| Archive complète | `estatik4/front/property/archive.php` : délègue au template maison avec pagination et fil d'Ariane |
| Recherche hero | `estatik4/front/shortcodes/search/main.php` : barre native optimisée (action, type, ville, budget) |
| Galerie images | Les filtres `es_listing_gallery_img`, `es_archive_image`, `es_single_image` réécrivent les URLs vers les AVIF |
| Assets du plugin | CSS Estatik désactivé (le thème fournit le sien, plus léger) ; le JS de recherche AJAX est conservé |

Si un jour vous souhaitez afficher une carte interactive, activez la clé Google Maps dans ESTATIK ; le thème affichera automatiquement les DNS prefetch correspondants.

## 9. Personnalisation rapide

La personnalisation visuelle passe par les variables CSS dans `assets/css/style.css` (bloc `:root`) : `--pk-violet`, `--pk-orange`, `--pk-amber`, `--pk-coral`, `--pk-ink`, `--pk-radius`, `--pk-container`. Modifiez ces huit variables et tout le site s'harmonise. Les menus utilisent le walker natif du thème (classes BEM, dropdowns en CSS pur, aucun JS requis pour les menus desktop). Le logo se configure via Personnaliser → Identité du site et alimente automatiquement le JSON-LD `logo`.

## 10. Dépannage

| Symptôme | Cause probable | Solution |
|---|---|---|
| Les images ne se convertissent pas en AVIF | GD/Imagick sans support AVIF sur le serveur | Installer l'extension AVIF (`sudo apt install php-gd` avec libavif) ou demander à l'hébergeur PHP 8.2+ |
| Page blanche après activation | Permalinks non régénérés | Réglages → Permaliens → Enregistrer |
| Page 404 sur une annonce | Permalinks ou conflit d'un ancien plugin immobilier | Purger les permaliens, désactiver les anciens plugins CPT |
| Le cache ne se vide pas | Cron désactivé sur l'hébergement | Ajouter une vraie cron system ou vider `wp-content/cache/partikulier/` |
| Score PageSpeed < 90 mobile | Police custom ou plugin tiers | Le thème utilise la pile système ; retirez tout plugin injectant du JS/CSS |
| ESTATIK non détecté | Plugin éteint ou nom de dossier modifié | Le thème affiche un bandeau admin avec lien d'activation et active automatiquement le plugin s'il est installé |

## 10. Licence

GPLv2 ou ultérieur, comme l'exige la GPL de WordPress. Vous êtes libre de modifier et redistribuer le thème.

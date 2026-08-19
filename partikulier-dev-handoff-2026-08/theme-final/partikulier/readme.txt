=== Partikulier ===

Contributors: partikulier
Tags: real-estate, property, listings, immobilier, performance, avif
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Portail immobilier de particuliers. Annonces gratuites, ultra-rapide, SEO et LLM-ready.

== Description ==

Partikulier est un theme WordPress dedie aux portails immobiliers entre particuliers.
Il est concu pour fonctionner avec un seul plugin : **Estatik** (gratuit, sur wordpress.org).

Caracteristiques :

* Deposez d'annonce gratuite en 2 minutes, sans inscription prealable
* Conversion automatique de toutes les images uploadees en AVIF (jusqu'a -50 % de poids)
* Cache de pages integre au theme (HTML + Gzip + Brotli) — pas besoin de plugin de cache
* Schema.org JSON-LD complet (RealEstateListing, ItemList, WebSite, SearchAction, BreadcrumbList, RealEstateAgent)
* Sitemap.xml et robots.txt generes automatiquement, sans plugin SEO
* SEO geographique : pages villes/regions auto-generees, fil d'Ariane, URLs propres
* Contenu lisible par les LLM (structure semantique, donnees structurees, pas de JS bloquant)
* Zero jQuery : ~3 ko de JavaScript vanilla
* Optimisations PageSpeed : preload, preconnect, lazy-loading natif, compression HTML
* Design moderne inspire des kits premium : degrade violet/orange, vague SVG, cartes epurees

== Installation ==

1. Installez et activez le plugin **Estatik** (un seul plugin requis).
2. Uploadez le theme dans `wp-content/themes/partikulier/` ou via Apparence > Themes > Ajouter.
3. Activez le theme Partikulier.
4. Reglages > Permaliens : choisissez "Nom de la publication" puis Sauvegarder.
5. Creez la page **Deposer une annonce** (slug `deposer-une-annonce`) avec le template "Deposer une annonce".
6. Reglages > Lecture : page d'accueil = "Vos dernieres annonces" (laissez la page d'accueil a vide pour que le theme utilise front-page.php).
7. Apparence > Menus : creez le menu "Menu principal" (Accueil, Annonces, Deposer une annonce, Mentions legales).

== Configuration ESTATIK ==

* Estatik > Settings : activez les types (appartement, maison, terrain...) et les actions (vendre, louer).
* Creez au moins une ville par annonce (Estatik > Addresses ou via le formulaire du theme).
* Le theme surcharge automatiquement les templates d'Estatik via le dossier `estatik4/front/`.

== Changelog ==

= 1.3.0 =
* Panneau "Partikulier — Textes du site" dans Apparence > Personnaliser : modifiez tous les titres, bandes de services et libelles du theme sans toucher au code
* Les noms d'onglets du menu se gerent via Apparence > Menus (menu standard WordPress)
* Purge automatique du cache apres modification des textes du personnaliseur

= 1.2.0 =
* Premiere version
* Formulaire de depot d'annonce gratuit
* Conversion AVIF automatique
* Cache de pages integre
* JSON-LD complet + sitemap

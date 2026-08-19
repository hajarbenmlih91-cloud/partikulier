# Changelog Partikulier

## Release finale de reprise — 20 août 2026

Cette release regroupe le thème WordPress actuellement installé dans le staging local et la refonte du back-office métier. Le shell admin Partikulier possède une Vue d’ensemble, des KPI, des raccourcis, un bandeau commun, un fil d’Ariane, un bouton de retour, un lien « Voir le site », une navigation métier réduite et une zone d’administration technique séparée.

Les écrans métier validés dans le staging local sont Vue d’ensemble, Leads WhatsApp, Annonces à valider, Demandes de mot de passe et Paramètres n8n–WhatsApp. Les corrections incluent la réparation des sous-menus WordPress, le déplacement de l’enregistrement dans le hook `admin_menu`, la suppression du refus d’accès et le renforcement responsive contre les marges natives de `wp-admin`.

Le dashboard autonome React associé comprend les leads, les annonces, les historiques, les paramètres, la recherche et les filtres leads, l’export CSV, les confirmations/toasts, les tendances KPI 7/30/90 jours, les comparaisons avec la période précédente et les exports CSV/PDF. Cette partie est livrée séparément dans le projet WebDev ; le thème WordPress reste la référence pour le site public et le back-office WordPress.

## Versions précédentes importantes

| Version | Objet |
|---|---|
| v3 | Référence visuelle et fonctionnelle du thème avant la refonte de conformité |
| v4 | Corrections de conformité Google, SEO trilingue et tests de non-régression |
| v5.0–v5.5 | Traduction, personnalisation du site, hero, textes alternatifs et contrôles admin |
| v5.5.7 | Validation Hostinger documentée, Polylang, hreflang, sitemap et routes publiques |
| v5.7.1 | Réglages WhatsApp/n8n, leads, compatibilité et shell admin initial |
| Release de reprise 2026-08 | Shell admin métier, menu corrigé, routes protégées et documentation développeur |

## Sécurité et limites

Aucun secret de production n’est inclus. Les tests réels Meta, WhatsApp Business, n8n de production et Hostinger doivent être rejoués avec des accès fournis séparément. Les données de leads du kit sont destinées à la documentation et au staging ; elles ne constituent pas un export de production.

## Règle de modification

Toute modification doit préserver le design public, être appliquée sur staging, être testée sur Chromium, Firefox et WebKit lorsque disponibles, puis être documentée avec le résultat, les fichiers touchés, les routes testées et une nouvelle empreinte SHA-256.

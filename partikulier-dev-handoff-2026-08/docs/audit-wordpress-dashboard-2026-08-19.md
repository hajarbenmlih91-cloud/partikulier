# Audit UX/UI du back-office WordPress local — 19 août 2026

## Environnement observé

Instance locale : `http://127.0.0.1:8090`, WordPress 7.0.4, thème Partikulier actif, Estatik et Polylang visibles dans le menu. Accès administrateur local effectué avec un compte de test uniquement dans le sandbox.

## Constats fonctionnels

La navigation directe vers `/wp-admin/` a d’abord affiché la page d’accueil publique, alors que `/wp-admin/index.php` a bien ouvert la vue d’ensemble WordPress. Cela crée une ambiguïté majeure entre le site public et le back-office. Une fois authentifié, le lien du nom du site dans la barre supérieure renvoie vers l’accueil public, mais l’interface ne fournit pas de retour métier clair vers le dashboard Partikulier.

Le menu administrateur contient simultanément les entrées WordPress natives, Estatik, Partikulier, Personnalisation du site, Leads WhatsApp, Polylang et de nombreuses options techniques. Pour un administrateur métier, cette densité fait perdre le point d’entrée principal.

## Écran Leads WhatsApp

URL observée : `/wp-admin/admin.php?page=pk-whatsapp-leads`.

L’écran contient quatre KPI : 3 leads connus, 2 à traiter, 0 accord annonces similaires et 0 contacts propriétaires aujourd’hui. Il contient des filtres de statut de suivi, d’accord annonces similaires et de recherche par annonce/référence, puis un tableau avec lead, intérêt, accord/quota et suivi.

Les données fonctionnelles sont présentes et lisibles, mais la composition reste très proche d’une page WordPress classique : absence d’en-tête métier avec fil d’Ariane, absence de bouton « Retour au dashboard », absence de bouton « Voir le site », absence de navigation contextuelle entre Vue d’ensemble, Leads, Annonces et Paramètres. Les contrôles d’action sont dispersés dans les lignes et les états vides ne construisent pas de prochaine action.

## Vue d’ensemble WordPress

La vue d’ensemble native affiche les panneaux WordPress génériques, les mises à jour, l’état de santé, les publications et notifications Polylang. Elle ne constitue pas une vue d’ensemble Partikulier : les KPI leads, annonces à valider, demandes de mot de passe et alertes n8n n’y sont pas regroupés. La densité visuelle et la coexistence de plusieurs systèmes donnent une impression d’outil technique plutôt que de dashboard métier.

## Diagnostic UX/UI

Le problème signalé par l’utilisateur est confirmé. Le back-office actuel n’est pas suffisamment orienté tâche. Le défaut prioritaire n’est pas la présence des données, mais l’absence d’un shell métier cohérent : navigation persistante, retours explicites, accueil admin dédié, hiérarchie des priorités et séparation claire entre opérations quotidiennes et réglages WordPress.

## Priorités recommandées

1. Créer un accueil admin Partikulier dédié avec KPI métier et raccourcis d’action.
2. Ajouter dans chaque écran Partikulier un bandeau commun avec logo/nom, fil d’Ariane, bouton « Vue d’ensemble », bouton « Voir le site » et bouton retour.
3. Regrouper dans une navigation métier réduite : Vue d’ensemble, Leads WhatsApp, Annonces à valider, Demandes de mot de passe, Paramètres n8n–WhatsApp.
4. Laisser les menus WordPress/Estatik/Polylang accessibles dans une zone « Administration technique », mais ne plus les laisser dominer l’expérience métier.
5. Ajouter des états vides guidés, confirmations d’action et liens de sortie explicites.

Ces constats proviennent de la navigation réelle dans l’instance locale et non du seul preview React.

## Vérification après refonte du shell

L’accueil `admin.php?page=partikulier` affiche maintenant un accueil Partikulier dédié avec quatre KPI réellement calculés dans la base locale : 3 annonces à valider, 2 leads à traiter, 0 demande de mot de passe et 0 alerte n8n. Les raccourcis « Traiter les leads WhatsApp », « Vérifier les annonces » et « Gérer l’automatisation » sont visibles et utilisables.

L’écran `admin.php?page=pk-whatsapp-leads` affiche le même bandeau, le logo Partikulier, le fil d’Ariane, les boutons « Retour » et « Voir le site », ainsi que la navigation métier persistante. Les données et filtres existants sont conservés.

La page `admin.php?page=pk-site-customization` affiche également le shell commun et conserve le formulaire de personnalisation ainsi que son aperçu en direct. La zone « Administration technique » regroupe les raccourcis Estatik, Polylang, Personnalisation et Réglages WordPress.

La navigation native WordPress reste visible dans la barre latérale globale, mais la navigation métier Partikulier est désormais regroupée dans un espace sombre indépendant. Cette coexistence est fonctionnelle ; une étape ultérieure pourrait réduire visuellement la barre WordPress native si l’objectif est un mode opérateur totalement immersif.

Les fichiers PHP modifiés passent `php -l` sans erreur. Aucun fichier du site public n’a été modifié.

## Correction de navigation finale

Sur l’accueil Partikulier, le bouton « Retour » ne reprend plus un référent pouvant être la page courante. Il mène maintenant explicitement au tableau de bord WordPress (`/wp-admin/index.php`). Sur les écrans métier secondaires, le référent reste utilisé lorsqu’il est valide ; sinon le retour mène à la Vue d’ensemble Partikulier.

Cette correction a été vérifiée dans le HTML réel : le lien affiché sur l’accueil pointe bien vers `http://127.0.0.1:8090/wp-admin/index.php`. Les KPI restent visibles et la navigation métier reste inchangée.

## Archive de reprise

Une archive du thème WordPress local après la refonte admin a été créée : `partikulier-theme-admin-shell-2026-08-19.zip`.

Empreinte SHA-256 : `421647f7e9413a8675ba7af95b03d513f548e4299801445999f7db7884047896`.

## Renforcement mobile

Le shell admin applique désormais une marge adaptée à l’interface mobile de WordPress, supprime le padding gauche natif de `#wpcontent`, réduit l’espacement général sous 782 px et conserve une navigation empilée sous 600 px. La syntaxe PHP et la présence des règles responsive ont été vérifiées après modification.

La validation visuelle mobile authentifiée reste à effectuer avec un viewport mobile réel ; elle n’est pas déclarée comme terminée sur la seule présence des media queries.

## Correction finale du menu métier — 19 août 2026

Le premier correctif du menu Vue d’ensemble avait introduit une notice WordPress, puis un refus d’accès sur les écrans « Demandes de mot de passe » et « Paramètres n8n–WhatsApp ». La cause était double : une ligne de sous-menu incomplète, puis l’enregistrement des écrans effectué hors du hook `admin_menu`.

Le shell a été corrigé pour fournir le titre attendu dans chaque ligne `$submenu` et enregistrer les deux écrans via `register_pages()` attaché à `admin_menu`. Les tests réels dans le wp-admin local sont maintenant concluants :

- `admin.php?page=partikulier` : Vue d’ensemble accessible, sans erreur critique ;
- `admin.php?page=pk-password-requests` : écran accessible avec shell commun, état vide guidé et retour vers la Vue d’ensemble ;
- `admin.php?page=pk-whatsapp-settings` : écran accessible avec shell commun et lien vers les réglages sécurisés ;
- les liens natifs du sous-menu Partikulier produisent désormais des URLs `admin.php?page=...` valides ;
- syntaxe PHP validée sur `inc/class-admin-shell.php`.

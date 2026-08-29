# Partikulier.com — Kit de reprise développeur

**Date du kit :** 20 août 2026  
**Périmètre :** thème WordPress final, back-office métier Partikulier, documentation WhatsApp/n8n et prompts d’audit senior.  
**Règle de sécurité :** ce kit ne contient aucun mot de passe, token WhatsApp, secret n8n, accès Hostinger, cookie WordPress ou donnée personnelle de production.

## 1. Ce que contient ce dossier

| Chemin | Contenu | Usage |
|---|---|---|
| `theme-final/partikulier/` | Copie du thème actuellement installé et validé dans le WordPress local | À zipper ou copier dans `wp-content/themes/partikulier/` |
| `audit-prompts/` | Dix prompts d’audit prêts à copier dans Claude | Audits séparés avec environnement réel isolé et preuves obligatoires |
| `docs/audit-senior-dev-2026-08.md` | Rapport d'audit Senior Developer & preuves de test runtime | Lire les refactorisations et l'audit SEO IA générative |
| `docs/audit-wordpress-dashboard-2026-08-19.md` | Constats et recette du vrai back-office local | Comprendre les corrections du shell admin |
| `docs/partikulier-theme-admin-shell-2026-08-19.zip` | Archive documentaire du shell admin | Référence historique, pas le paquet principal à installer |
| `CHANGELOG.md` | Historique fonctionnel et limites connues | Lire avant toute modification |
| `INSTALL.md` | Installation locale/staging, tests et retour arrière | Procédure reproductible |
| `CHECKSUMS.sha256` | Empreintes SHA-256 des livrables | Vérifier l’intégrité après transfert |

## 2. Installation WordPress recommandée

Installez une copie de staging avec PHP 8.3, MySQL/MariaDB compatible et WordPress récent. Activez d’abord le thème seul, puis installez Estatik et Polylang dans des versions compatibles. Ne supprimez jamais le thème précédent avant d’avoir sauvegardé les fichiers, la base, les médias et les réglages.

Depuis la racine WordPress, le thème final peut être installé ainsi :

```bash
unzip partikulier-theme-final-2026-08.zip -d wp-content/themes/
wp theme activate partikulier
wp theme list
wp plugin list
wp rewrite flush --hard
```

Le thème attend Estatik pour les annonces immobilières et Polylang si les variantes linguistiques sont activées. Le thème ne remplace pas les plugins et ne doit pas supprimer leurs données. Les secrets n8n/WhatsApp doivent être configurés dans l’interface d’administration ou dans l’environnement sécurisé de staging, jamais dans les fichiers du thème.

## 3. Parcours à valider avant production

Un développeur doit vérifier l’accueil, la recherche, l’archive, la fiche annonce, la galerie mobile, le dépôt, la validation WhatsApp, le contact propriétaire, les favoris, l’espace propriétaire, FAQ, Contact et les trois langues. Dans le back-office, il doit vérifier Vue d’ensemble, Leads WhatsApp, Annonces à valider, Demandes de mot de passe, Paramètres n8n–WhatsApp et Personnalisation du site.

Pour chaque modification, la règle est : sauvegarde, modification limitée, lint PHP, tests fonctionnels sur staging, recette desktop/mobile, vérification des logs et nouvelle archive. Le design public est sous contrainte de non-régression.

## 4. Intégration WhatsApp/n8n

La documentation de flux est intégrée au thème dans `docs/whatsapp-n8n-setup.md` et `docs/leads-admin-guide.md`. Le développeur doit utiliser un faux webhook local avant tout test Meta réel. Les signatures HMAC, l’idempotence, les quotas, le refus des agents, le nom du demandeur, le consentement aux annonces similaires, le suivi optionnel du Channel et l’export des leads doivent être testés séparément.

Aucun mot de passe ne doit être envoyé ou journalisé en clair par n8n. Toute demande d’identifiants doit être authentifiée par le numéro WhatsApp et soumise aux limites et validations prévues. Les données absentes doivent rester explicitement « non précisé » et ne jamais être inventées.

## 5. Architecture du thème

Les fonctions sont séparées dans `inc/`. Les modules importants sont `class-admin-shell.php` pour le shell métier WordPress, `class-leads-admin.php` pour les leads, `class-automation-bridge.php` pour le pont n8n, `class-security.php` pour les contrôles, `class-seo.php` et `class-jsonld.php` pour le SEO, `class-localization.php` pour les langues, `class-estatik.php` pour la compatibilité Estatik et `class-avif.php` pour les images.

Avant d’ajouter un module, rechercher le hook existant dans `functions.php` et respecter les conventions de nonce, capacité, échappement et localisation. Ne pas réécrire une fonction existante sans test de non-régression.

## 6. Limites connues

Le kit ne contient pas l’instance de production, les identifiants administrateur, les secrets de fournisseur, les médias privés ni une copie de base de données réelle. Estatik et Polylang doivent être téléchargés depuis leurs sources officielles dans l’environnement du développeur. Les tests Meta/WhatsApp réels nécessitent des accès séparés et une validation contrôlée.

## 7. Première journée recommandée

Commencez par vérifier `CHECKSUMS.sha256`, lire `CHANGELOG.md`, installer la sandbox, activer le thème et lancer les tests de routes. Exécutez ensuite les prompts d’audit 1 et 2, puis sauvegardez les rapports avant toute correction. Les corrections doivent être appliquées lot par lot avec une nouvelle recette après chaque lot.

## 8. Critère de reprise

Un développeur dispose de suffisamment d’informations pour installer le thème, comprendre les modules, reproduire le back-office local, auditer les flux, identifier les secrets manquants et proposer des corrections. Il ne doit pas déduire de ce kit que les secrets de production sont disponibles ou que les tests Meta ont été réalisés.

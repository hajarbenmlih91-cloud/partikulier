# Procédure d’installation et de reprise

## Préconditions

Utiliser une copie de staging isolée. Vérifier PHP 8.3 ou la version supportée par le site, WordPress, MySQL/MariaDB, WP-CLI, Chromium et au moins un moteur Firefox/WebKit. Installer Estatik et Polylang depuis leurs sources officielles ; ne pas inclure de plugins téléchargés dans le kit. Préparer une sauvegarde complète de la base, `wp-content/uploads`, des plugins et du thème actuellement actif.

## Vérifier le paquet

Après transfert, comparer le fichier reçu à `CHECKSUMS.sha256` :

```bash
sha256sum -c CHECKSUMS.sha256
```

Si une empreinte échoue, arrêter l’installation et demander un nouveau transfert. Ne jamais installer un ZIP dont le hash ne correspond pas.

## Installer le thème

Depuis la racine du WordPress de staging :

```bash
wp maintenance-mode activate
mv wp-content/themes/partikulier wp-content/themes/partikulier.backup-$(date +%Y%m%d-%H%M%S) 2>/dev/null || true
unzip -q partikulier-theme-final-2026-08.zip -d wp-content/themes/
wp theme activate partikulier
wp plugin list
wp rewrite flush --hard
wp maintenance-mode deactivate
```

Si l’archive est structurée avec `wp-content/themes/partikulier/`, utilisez directement la racine du paquet. Si elle contient `partikulier/`, copiez ce dossier dans `wp-content/themes/` et confirmez que `style.css` se trouve bien à `wp-content/themes/partikulier/style.css`.

## Vérifications PHP et WordPress

```bash
find wp-content/themes/partikulier -name '*.php' -print0 | xargs -0 -n1 php -l
wp theme status partikulier
wp option get home
wp option get siteurl
wp rewrite list
```

Ouvrir ensuite les pages publiques et admin suivantes : `/`, `/annonces/`, une fiche Estatik, `/deposer-une-annonce/`, `/faq/`, `/contact/`, `wp-admin/admin.php?page=partikulier`, `wp-admin/admin.php?page=pk-whatsapp-leads`, `wp-admin/admin.php?page=pk-password-requests` et `wp-admin/admin.php?page=pk-whatsapp-settings`.

## Recette fonctionnelle

Tester une recherche, les filtres d’archive, la galerie mobile, le formulaire de dépôt, la génération du titre, les validations obligatoires, l’ouverture WhatsApp, la validation d’annonce, le rejet, l’export leads, les filtres par date/rôle/consentement, la personnalisation éditoriale et le sélecteur FR/AR/EN. Tester également les états vides et les retours vers l’accueil admin, le site public et la page précédente.

Pour n8n, commencer avec le faux webhook documenté dans le thème. Vérifier signature invalide, événement dupliqué, rôle agent refusé, quota atteint, consentement OUI/NON, STOP et absence de données inventées. Ne basculer vers Meta qu’après validation de la sandbox et configuration des secrets hors dépôt.

## Responsive et performance

Capturer les parcours à 1280×720 et sur un viewport mobile représentatif. Contrôler absence de débordement, navigation accessible, boutons atteignables, galerie exploitable, textes RTL et absence de régression du header. Mesurer ensuite les pages publiques avec Lighthouse/PageSpeed sur staging ; les résultats ne doivent pas être attribués à une production non testée.

## Retour arrière

En cas d’erreur, ne pas supprimer la sauvegarde. Réactiver le thème précédent avec `wp theme activate <ancien-slug>`, restaurer la base si une migration a été exécutée, puis remettre les médias et plugins selon la sauvegarde. Conserver les logs et l’empreinte du paquet défaillant pour le rapport.

## Rapport de livraison

Le développeur doit fournir la date, l’environnement, les versions PHP/WordPress/Estatik/Polylang, les fichiers modifiés, les commandes exécutées, les routes testées, les navigateurs utilisés, les erreurs rencontrées, les captures utiles, le statut de chaque scénario et le SHA-256 du nouveau paquet.

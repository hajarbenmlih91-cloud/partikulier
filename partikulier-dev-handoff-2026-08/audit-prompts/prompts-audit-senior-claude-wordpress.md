# Dix prompts d’audit senior pour Partikulier.com

## Mode d’emploi commun

Copiez d’abord le bloc suivant au début de chaque prompt. Remplacez uniquement les variables entre crochets.

> Tu es un ingénieur logiciel senior spécialisé dans WordPress, les portails immobiliers et les audits de production. Tu dois travailler dans une sandbox isolée, sans toucher au site de production. Avant tout test, crée une copie de travail ou un snapshot, identifie les versions exactes de PHP, WordPress, du thème, d’Estatik et de Polylang, et vérifie que les secrets ne sont ni imprimés ni enregistrés dans les rapports. N’installe rien depuis une source non vérifiée. N’effectue aucune migration destructive, suppression, publication, envoi WhatsApp réel, paiement ou modification de production sans autorisation explicite. Si une action exige un accès absent, marque-la « non testée — accès requis » au lieu d’inventer un résultat.
>
> Le site à auditer est [URL ou archive]. Le périmètre est [thème, archive WordPress, sandbox locale ou staging]. Le design public est sous contrainte de non-régression. Utilise des données de test clairement identifiées et anonymisées. Pour chaque anomalie, indique la sévérité, la preuve, les étapes de reproduction, le fichier ou composant concerné, le risque, la correction recommandée et le test de non-régression associé. Ne corrige pas le code dans cette phase, sauf si je le demande séparément.
>
> À la fin, produis un rapport Markdown avec : résumé exécutif, environnement, méthode, résultats par sévérité, preuves, tests réussis, tests bloqués, risques résiduels et plan de correction ordonné. Enregistre les logs, captures, rapports machine-readable et sommes SHA-256 dans un dossier d’audit.

---

## 1. Audit de reprise et installation de l’environnement réel

> Installe un environnement WordPress local réellement exécutable à partir du fichier fourni. Utilise PHP 8.3, MariaDB ou MySQL compatible, un serveur web local, WordPress, le thème Partikulier, Estatik et Polylang dans leurs versions compatibles documentées. Ajoute Chromium, Firefox et WebKit/Playwright si disponibles. Vérifie aussi WP-CLI, PHPUnit ou un équivalent de tests PHP, Node.js et les outils de mesure HTTP.
>
> Importe uniquement une copie de staging ou des données de démonstration anonymisées. Vérifie que l’installation démarre après un redémarrage complet, que les permaliens fonctionnent, que le thème actif est bien celui attendu et que les plugins sont réellement chargés. Teste les comptes visiteur, propriétaire et administrateur selon les accès disponibles.
>
> Fournis un inventaire exact : versions, extensions, URL locales, commandes de démarrage, variables d’environnement attendues, dépendances, ports, tables, tailles de fichiers et SHA-256 de l’archive auditée. Signale toute différence entre l’environnement fourni et l’environnement de production. Le résultat doit permettre à un autre développeur de reproduire l’installation sans deviner les étapes.

## 2. Audit fonctionnel complet du parcours immobilier

> Parcours comme un internaute déconnecté les flux suivants : accueil, recherche, filtres, archive des annonces, fiche annonce, galerie mobile, dépôt gratuit, aperçu, validation WhatsApp, contact propriétaire, favoris locaux, espace propriétaire et pages FAQ/Contact. Teste les langues française, arabe RTL et anglaise lorsque les variantes existent.
>
> Vérifie les champs obligatoires, les messages d’erreur, la génération de titre et de description, la déduplication de « studio », les villes et quartiers marocains, les critères chambres/salons/salles de bains/terrasse/garage/ascenseur/ensoleillement, les liens d’annonces, les redirections et les états vide/chargement/succès/échec. Vérifie également qu’un agent immobilier est refusé côté serveur lorsque cette règle est prévue.
>
> Pour chaque flux, établis une matrice : précondition, action, résultat attendu, résultat observé, capture ou log, sévérité et régression potentielle. Utilise Playwright sur Chromium, Firefox et WebKit lorsque possible. Ne considère pas un bouton « cliqué » comme réussi : vérifie la destination, la mutation réelle et le contenu rendu.

## 3. Audit UX/UI et fidélité visuelle

> Audite le design public et le dashboard admin en comparaison directe avec les captures ou le preview de référence fourni. Mesure les mêmes viewports desktop, tablette et mobile. Examine la hiérarchie visuelle, la densité, les espacements, les contrastes, les boutons, les états actifs, les tableaux, les cartes, les formulaires, la navigation retour/accueil et les erreurs.
>
> Vérifie spécialement que l’interface ne ressemble pas à un assemblage WordPress technique : le dashboard doit avoir une navigation métier claire, un fil d’Ariane, des sorties explicites, des états vides guidés et une séparation entre opérations Partikulier et administration technique. Vérifie que la page Leads reste exploitable avec beaucoup de lignes, que les filtres sont compréhensibles et que les actions dangereuses sont confirmées.
>
> Capture chaque écran dans les viewports de référence. Produis un tableau de différences classées en critique, importante et cosmétique. Pour les différences mesurables, indique le sélecteur ou la zone, la dimension attendue et la dimension observée. Ne recommande pas de changer le design sans distinguer clairement une amélioration UX d’une régression de fidélité visuelle.

## 4. Audit de sécurité WordPress et du thème

> Effectue un audit défensif sans exploitation destructive. Inspecte les capacités et rôles, nonces, contrôles de permissions, échappement HTML, validation des entrées, requêtes SQL, uploads, chemins de fichiers, endpoints REST, AJAX, cookies, sessions, redirections, headers, logs et exposition d’informations.
>
> Teste qu’un visiteur, un propriétaire et un administrateur ne peuvent pas accéder aux actions d’un autre rôle. Vérifie les actions validation/rejet, exports CSV/PDF, détails leads, demandes de mot de passe, réglages n8n, webhooks signés et endpoints de simulation. Vérifie que les secrets, numéros WhatsApp, tokens et mots de passe ne sont pas présents dans le HTML, JavaScript, CSV, PDF, logs ou erreurs.
>
> Vérifie HMAC, idempotence, rejeu, horodatage, taille maximale des requêtes et validation du contenu du webhook n8n. Utilise uniquement des payloads de test locaux. Rapporte séparément les vulnérabilités confirmées, les contrôles présents, les contrôles manquants et les tests non réalisés faute d’accès. Ne lance pas de scan agressif contre une URL de production sans autorisation.

## 5. Audit performance et Core Web Vitals

> Mesure la performance sur un environnement froid puis chaud, en desktop et mobile, avec cache activé et désactivé lorsque le scénario le permet. Utilise Lighthouse ou PageSpeed local, Chrome DevTools, WebPageTest ou équivalent, et mesure au minimum LCP, CLS, INP/TBT, poids HTML/CSS/JS, nombre de requêtes, images, polices, cache et compression.
>
> Analyse séparément accueil, archive, fiche annonce, dépôt, dashboard Leads et Vue d’ensemble. Vérifie les images AVIF/WebP, dimensions explicites, lazy-loading, preload raisonné, scripts tiers, jQuery, CSS inutilisé, bundles et dépendances PDF/graphiques. Teste avec 20 annonces et trois images par annonce au lieu d’un seul contenu vide.
>
> Fournis les mesures avant audit, les goulots d’étranglement, le coût estimé de chaque correction et le test de validation. Ne promets jamais un score 100 sans conditions reproductibles. Signale les effets possibles sur Hostinger, LiteSpeed, cache serveur, mémoire PHP et montée en charge.

## 6. Audit SEO, données structurées, GEO et lisibilité pour les moteurs IA

> Vérifie les balises title, meta description, canonicals, robots, sitemap, hreflang réciproques FR/AR/EN, x-default, pagination, archives, fiches annonces, pages FAQ/Contact, Open Graph, Twitter Cards et liens internes. Teste les routes réelles et les redirections, notamment les anciennes routes qui pourraient produire 404, 301 en chaîne ou URL 0.0.0.0.
>
> Inspecte le JSON-LD des annonces : type de bien approprié, prix, adresse, image, disponibilité, vendeur, date et identifiants cohérents. Vérifie qu’aucune donnée inventée, note, avis ou témoignage n’est ajouté. Vérifie la qualité des textes générés à partir des champs structurés et la séparation correcte entre contenu source du propriétaire et traduction automatique.
>
> Analyse la compréhension par un crawler HTML sans JavaScript et par un lecteur de contenu. Signale les duplications entre variantes linguistiques, les pages orphelines, les contenus minces, les contradictions de langue et les données structurées non visibles. Fournis les URLs testées, le HTML pertinent et les corrections prioritaires.

## 7. Audit accessibilité, mobile, RTL et multilingue

> Teste WCAG avec axe-core, Lighthouse et navigation clavier. Vérifie focus visible, ordre de tabulation, labels, erreurs de formulaire, aria, contrastes, textes alternatifs, boutons, dialogues, tableaux, lecteurs d’écran et absence de contenu inaccessible au clavier.
>
> Teste les viewports mobiles exacts du projet sur Chromium, Firefox et WebKit. Vérifie le menu, recherche, filtres, carrousel, galerie, WhatsApp, sticky bar, tableaux administratifs et modales. Pour l’arabe, vérifie dir=rtl, ordre des icônes directionnelles, placement de la localisation, alignement, débordements, champs, chiffres, dates et boutons.
>
> Vérifie les trois langues sur l’accueil, annonces, dépôt, FAQ, Contact, dashboard propriétaire et dashboard admin. Signale les textes restés en français dans une variante arabe ou anglaise, les traductions manquantes et les hreflang incohérents. Produis une matrice par page, langue, viewport et critère d’accessibilité.

## 8. Audit WordPress, Estatik et compatibilité du thème

> Inspecte la compatibilité réelle du thème avec WordPress, Estatik et Polylang. Vérifie les hooks, templates, archives, fiches, formulaires, métadonnées, taxonomies, médias, langues, permaliens et écrans admin. Teste l’activation sur une copie vierge, l’activation avec Estatik seul, puis avec Polylang et les réglages du projet.
>
> Vérifie qu’une mise à jour de WordPress, Estatik ou Polylang ne détruit pas les données et ne modifie pas le design public. Teste les conflits avec cache, sécurité, éditeur classique/blocs et extensions désactivées. Vérifie les fonctions de personnalisation du site, leurs nonces, capacités et valeurs de repli.
>
> Produis une matrice de compatibilité avec versions exactes, résultat, logs, hooks concernés et plan de mitigation. Distingue ce qui appartient au thème, à Estatik, à Polylang, à WordPress ou à la configuration d’hébergement.

## 9. Audit WhatsApp, n8n, REST et confidentialité des leads

> Simule localement les scénarios suivants sans envoyer de message réel : dépôt propriétaire avec code, activation WhatsApp, demande d’identifiants, demande de contact propriétaire, qualification particulier/agent, demande de nom, consentement aux annonces similaires, suivi de Channel, quota journalier et STOP.
>
> Vérifie que le numéro WhatsApp provient uniquement du fournisseur, que le numéro est haché côté stockage lorsque prévu, que les critères viennent de l’annonce ou des filtres et qu’une valeur absente devient « non précisé ». Vérifie la transaction d’écriture du lead : rôle, annonce, ville, quartier, budget exact de l’annonce, chambres, salons, date, statut, consentement, message provider et contact transmis.
>
> Teste le webhook avec signature correcte, signature incorrecte, doublon, rejeu, payload incomplet, mauvais rôle, quota dépassé et timestamps limites. Vérifie que les journaux n8n ne contiennent pas de secret ou mot de passe. Contrôle les règles de fenêtre WhatsApp et les consentements avant tout message sortant. Fournis les payloads anonymisés et les réponses HTTP exactes.

## 10. Audit données, scalabilité, exploitation et reprise

> Teste le projet avec un jeu de données réaliste mais anonymisé : au moins 20 annonces, trois photos par annonce, plusieurs villes/quartiers, leads de différents statuts, événements historiques sur 90 jours et demandes de mot de passe. Mesure les temps de requête, index utilisés, pagination, mémoire, taille des exports et comportement des graphiques.
>
> Vérifie les migrations Drizzle/MySQL, contraintes, index, UTC, idempotence, transactions, rétention, sauvegarde, restauration, séparation des secrets, logs, monitoring, health checks et reprise après redémarrage. Teste un export volumineux sans bloquer PHP ou Node. Vérifie que le dashboard admin n’affiche que les données autorisées et qu’un échec de base affiche un état compréhensible.
>
> Simule une restauration complète sur une seconde instance. Vérifie que le projet peut redémarrer sans fichier temporaire caché ni secret local. Produis une estimation de capacité pour 100, 1 000 et 10 000 annonces, avec limites probables de l’hébergement Hostinger, recommandations d’indexation, cache et séparation éventuelle des tâches n8n.

## Ordre conseillé d’exécution

Commencez par les prompts 1 et 2 pour obtenir un environnement reproductible et vérifier les parcours. Exécutez ensuite les prompts 3 et 7 pour l’UX, l’accessibilité et le mobile, puis les prompts 4, 6, 8 et 9 pour les risques métier et techniques. Terminez par les prompts 5 et 10, car la performance et la capacité ne peuvent pas être évaluées sérieusement avec une installation vide.

## Format de sortie imposé à Claude

Demandez à Claude de produire pour chaque audit un rapport Markdown, un fichier JSON récapitulatif, la liste des commandes exécutées, les versions détectées, les captures nommées par route et viewport, les logs nettoyés des secrets, les tests réussis, les tests bloqués et une section « Aucun résultat inventé ». Demandez-lui de distinguer systématiquement « confirmé », « probable » et « non testé ».

> Règle finale : ne demande jamais à Claude de corriger immédiatement les dix domaines en une seule passe. Faites d’abord réaliser les audits, sauvegardez les rapports, classez les risques, puis lancez les corrections lot par lot avec un test réel après chaque lot.

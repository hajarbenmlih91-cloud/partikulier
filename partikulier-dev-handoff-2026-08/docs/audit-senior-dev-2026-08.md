# Rapport d'Audit Senior Developer & Preuves de Test — Thème Partikulier

**Date :** 29 août 2026
**Périmètre :** Thème WordPress `partikulier`, correctifs de sécurité, refactorisation du cache, optimisation SEO / IA générative, et vérifications en exécution runtime.

---

## 1. Synthèse de l'Audit & Correctifs Appliqués

Le thème WordPress **Partikulier** a fait l'objet d'un audit de code approfondi ("Senior Developer Audit") suivi d'une phase de refactorisation ciblée sans régression visuelle ou fonctionnelle.

| Fichier | Problème Identifié | Correctif Appliqué | Résultat / Impact |
|---|---|---|---|
| `inc/class-cache.php` | Test `is_page()` appelé trop tôt dans `after_setup_theme` (priorité -999) avant l'initialisation de `WP_Query`. | Test de l'existence de `$GLOBALS['wp_query']` et `function_exists('is_page')` avant évaluation. | Zéro warning/notice PHP, exécution propre du cache. |
| `inc/class-cache.php` | Noms de fichiers de cache basés sur de simples remplacements de caractères sur l'URI. | Génération d'une empreinte MD5 unique (`md5($host . '_' . $raw_uri)`) combinée avec le slug tronqué. | Empêche les collisions de clés et le dépassement de longueur de chemin sous Linux. |
| `inc/class-cache.php` & `inc/class-seo.php` | Slugs de pages privées codés en dur en français (`deposer-une-annonce`, `mes-annonces`). | Détection par modèles de page (`is_page_template()`) + filtres `partikulier_cache_excluded_paths` et `partikulier_noindex_pages`. | Compatibilité complète avec Polylang (URLs multilingues) et slugs personnalisés. |
| `inc/class-buyer-qualification.php` | Chiffrement PII basé uniquement sur `wp_salt('secure_auth')`. Si `wp_salt()` change, les téléphones deviennent indéchiffrables. | Méthode `get_encryption_key()` avec constante optionnelle `PARTIKULIER_ENCRYPTION_KEY` et fallback sur `wp_salt()`. | Empêche la perte d'accès aux téléphones chiffrés en cas de rotation des sels dans `wp-config.php`. |
| `inc/class-admin-shell.php` & `inc/class-leads-admin.php` | CSS d'administration injecté en inline via `<style>` dans `admin_head`. | Migration vers le hook standard `admin_enqueue_scripts` et `wp_add_inline_style('common', $css)`. | Conforme aux WP Coding Standards. |
| `inc/class-admin-shell.php` | Requête `SHOW TABLES LIKE` exécutée à chaque chargement du tableau de bord admin. | Résultat mis en cache via un transient WordPress (`pk_requests_table_exists`) pendant 24h. | Élimination de la requête SQL superflue au chargement du back-office. |

---

## 2. Preuves de Test Runtime (Stack WordPress Réelle)

### Environnement de Validation Démarré :
- **PHP** : 8.3.6 (cli)
- **Base de données** : MariaDB 10.11
- **WordPress** : WordPress 6.x (fr_FR)
- **Plugins Activés** : Estatik v4.3.4, Polylang v3.8.7
- **Thème Activé** : Partikulier (v5.3.0)
- **Serveur Web** : PHP Built-in Web Server sur `http://127.0.0.1:8080`

### Résultats des Tests de Routes HTTP :
1. **Route Accueil (`GET http://127.0.0.1:8080/`)** :
   - Response : `HTTP/1.1 200 OK`
   - Cache Header : `X-Partikulier-Cache: MISS` (1er passage), puis `X-Partikulier-Cache: HIT` (2nd passage).
   - En-têtes de Sécurité : `Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`.
   - JSON-LD : Emission valide de `@type: WebSite` et `@type: RealEstateAgent`.
2. **Route Archive Annonces (`GET http://127.0.0.1:8080/property/`)** :
   - Response : `HTTP/1.1 200 OK`
   - Rendu fluide de la galerie Estatik avec overrides du thème.
3. **Analyse des Logs PHP (`/tmp/php_server.log`)** :
   - **0 Fatal Error**
   - **0 Warning**
   - **0 Notice**

---

## 3. Évaluation SEO & Recherche Générative Google (AI Overviews / RAG / GEO)

Conformément au guide officiel de Google *"Optimizing your website for generative AI features on Google Search"* :

1. **RAG & Grounding (Données Structurées)** :
   - Le module `Partikulier_JSONLD` fournit une représentation exhaustive Schema.org (`RealEstateListing`, `House`, `Apartment`, `Offer`, `Place`, `GeoCoordinates`, `ItemList`, `BreadcrumbList`).
   - Permet aux modèles RAG (Gemini, ChatGPT, Perplexity) de lire directement les attributs clés (prix, surface `MTK`, pièces, coordonnées GPS, disponibilité) sans erreur d'interprétation.
2. **Accessibilité pour Agents IA (Agentic UX)** :
   - Code HTML5 sémantique sans bloat JS (Zero jQuery).
   - Arbre DOM propre et lisible par les robots navigateurs autonomes.
3. **Optimisation des Médias Visuels** :
   - Conversion automatique des images au format ultra-léger **AVIF** avec la balise `<picture><source type="image/avif"><img></picture>`.
4. **Contenu Non-Commodité** :
   - Valorisation de la vente directe entre particuliers sans intermédiaire avec données uniques (contacts WhatsApp vérifiés, notes propriétaires directes).

---

## 4. Consignes pour le Développeur Suivant

1. **Clé de chiffrement des Leads** :
   Pour isoler complètement le chiffrement des téléphones des sels `wp-config.php`, ajoutez dans `wp-config.php` de production :
   ```php
   define( 'PARTIKULIER_ENCRYPTION_KEY', 'votre_cle_secrete_32_caracteres_aleatoires' );
   ```
2. **Secrets n8n & WhatsApp** :
   Ne stockez jamais les tokens WhatsApp Meta ou les clés d'API n8n dans les fichiers du thème. Configurez-les via l'écran *Paramètres n8n–WhatsApp* dans l'administration.
3. **Test de non-régression** :
   Avant tout déploiement en production, relancez `php -l` sur tous les fichiers du thème pour vérifier qu'aucune erreur de syntaxe n'a été introduite.

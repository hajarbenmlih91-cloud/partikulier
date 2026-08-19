# Connexion WhatsApp Business et n8n

Le thème Partikulier expose une couche de qualification dans WordPress ; il ne contacte jamais WhatsApp directement. Cette séparation maintient le portail comme source de vérité des annonces, des limites, du consentement et de l’historique. **n8n** orchestre seulement les messages, via l’API officielle WhatsApp Business Cloud.

## 1. Réglages WordPress

Dans **Apparence → Personnaliser → Partikulier — Textes du site → Validation WhatsApp**, renseigner :

| Réglage | Valeur attendue |
| --- | --- |
| Numéro WhatsApp Business des demandes acquéreurs | Numéro international sans `+` ni espace, par exemple `221770000000` |
| Secret API n8n / WhatsApp Business | Secret long, aléatoire et unique, communiqué seulement à n8n |

Le secret n’est jamais injecté dans le navigateur. Le lien public contient une référence d’annonce telle que `PK-123-ABCD`, mais aucune coordonnée propriétaire.

## 2. Workflow n8n à construire

> Utiliser une instance n8n maintenue, avec HTTPS, sauvegardes chiffrées et une URL de webhook stable. Le webhook Meta ne doit pas pointer vers WordPress.

| Étape | Nœud n8n | Comportement |
| --- | --- | --- |
| 1 | Webhook Meta WhatsApp | Reçoit un message entrant et son `message_id` |
| 2 | Code | Extrait la référence `PK-…` du texte et normalise `wa_id` |
| 3 | HTTP Request | `POST /wp-json/partikulier/v1/contact-authorization` avec l’en-tête `X-Partikulier-Automation` |
| 4 | IF | Si `allowed=true`, envoie nom et téléphone du propriétaire ; sinon explique la limite ou l’indisponibilité |
| 5 | WhatsApp Cloud | Demande budget, zones et configuration du logement |
| 6 | HTTP Request | `POST /wp-json/partikulier/v1/preferences` après la réponse explicite de l’acquéreur |
| 7 | WhatsApp Cloud | Demande séparément : « Souhaitez-vous recevoir des biens similaires ? Répondez OUI ou NON. » |
| 8 | HTTP Request | `POST /wp-json/partikulier/v1/consent` avec `granted=true` seulement après un **OUI** clair |
| 9 | Code + HTTP Request | Si le message est `STOP`, appeler `POST /wp-json/partikulier/v1/opt-out` avant toute autre action |

Les appels WordPress doivent utiliser `Content-Type: application/json` et l’en-tête :

```http
X-Partikulier-Automation: <secret configuré dans WordPress>
```

## 3. Contrats d’API

### Autoriser une mise en relation

```json
POST /wp-json/partikulier/v1/contact-authorization
{
  "wa_id": "221770000000",
  "reference": "PK-123-ABCD",
  "provider_message_id": "wamid.…"
}
```

Une réponse `allowed: true` retourne les coordonnées propriétaire. Une réponse `reason: daily_limit` signifie que l’acquéreur a déjà reçu les coordonnées de **deux propriétaires distincts** ce jour-là. Le même propriétaire peut avoir plusieurs annonces sans consommer une place supplémentaire. `duplicate_message` est un rejeu sûr du même webhook.

### Enregistrer les critères déclarés

```json
POST /wp-json/partikulier/v1/preferences
{
  "wa_id": "221770000000",
  "budget_max": 280000,
  "areas": ["Plateau", "Almadies"],
  "layout": "2 chambres + salon",
  "transaction": "Achat"
}
```

### Consentement et opposition

```json
POST /wp-json/partikulier/v1/consent
{ "wa_id": "221770000000", "scope": "similar_listings", "granted": true, "provider_message_id": "wamid.…" }

POST /wp-json/partikulier/v1/opt-out
{ "wa_id": "221770000000", "provider_message_id": "wamid.…" }
```

`STOP` doit retirer le consentement aux annonces similaires et empêcher de nouvelles mises en relation jusqu’à une nouvelle demande explicite. Ne pas envoyer d’annonces similaires sans consentement enregistré. En dehors de la fenêtre de conversation applicable à WhatsApp Business, utiliser uniquement un modèle Meta approuvé.

## 4. Exploitation et sécurité

Le numéro WhatsApp est stocké sous forme de hachage pour les limites et, lorsque OpenSSL est disponible, chiffré pour l’audit restreint. Les messages entrants, consentements et transmissions sont journalisés. Ne pas mettre les coordonnées propriétaire dans l’URL, dans des champs front-end ou dans les journaux n8n non chiffrés.

Avant production, vérifier les règles Meta applicables, publier une politique de confidentialité, définir les durées de conservation, limiter les accès n8n et tester l’opposition `STOP` sur le vrai numéro Business.

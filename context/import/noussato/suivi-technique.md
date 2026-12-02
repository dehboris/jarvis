# Noussato : suivi technique et tâches

> Détail technique de Noussato, déplacé de CONTEXT.md le 2026-12-02 pour garder ce dernier synthétique.
> Maintenu par Claude. La stratégie, le statut et les objectifs restent dans `context/CONTEXT.md`.

---

## À vérifier au démarrage

Vérifications exécutées par `/projet noussato`, en lecture seule. Les chemins des dépôts changent selon le PC : les lire dans le `.env` du Jarvis (une variable d'environnement système du même nom prime). Si une variable manque, le signaler et renvoyer vers `.env.example`.

1. **Dépôt backend** `NOUSSATO_BACKEND_PATH` : branche courante, fichiers modifiés non commités (`git status --short`), commits non poussés de chaque branche de travail, commits de `feature/*` absents de `stage` (`git log --oneline stage..<branche>`)
2. **Dépôt mobile** `NOUSSATO_MOBILE_PATH` : branche courante et fichiers non commités. Vérifier si l'URL de l'API (`lib/core/config/app_config.dart`) et les URL des pages légales (`lib/ui/features/info_pages/legal_screen.dart`) pointent encore vers la préproduction `dcolsay.net`
3. **Agenda** : événements « Noussato » du calendrier `Dcolsay` sur les 14 prochains jours
4. **Comptes stores** : rappeler le statut connu (vérification Google Play, inscription Apple) et la date de relance éventuelle

---

## Projets et stack

| Élément | Détail |
|---------|--------|
| Backend + API + site vitrine | Laravel 13, PostgreSQL, Pest, Tailwind v4 via Vite. Dépôt `noussato-base`, chemin dans `NOUSSATO_BACKEND_PATH` (branches `main`, `stage`) |
| App mobile | Flutter, v1.0.0. Dépôt `noussato-mobile`, chemin dans `NOUSSATO_MOBILE_PATH` |
| Nom de domaine `noussato.com` | LWS (registrar) |
| Emails `@noussato.com` | LWS, webmail Roundcube |
| Hébergement de production | VPS Gandi, **à commander** (centre de données en France, comme annoncé dans la politique) |
| DNS, sécurité, statistiques de trafic | **Cloudflare** : DNS de `noussato.com` géré par Cloudflare depuis le 2026-12-02 (serveurs `wren` et `thaddeus.ns.cloudflare.com`). Le domaine reste enregistré chez LWS |

### État du DNS (vérifié le 2026-12-02)

| Enregistrement | Cible | Proxy Cloudflare |
|----------------|-------|------------------|
| `noussato.com`, `www` | Ancien serveur (LWS), en attendant le VPS | 🟠 Orange |
| `api` | **N'existe pas encore**, à créer vers l'IP du VPS | 🟠 Orange (à venir) |
| `mail` | Serveur de messagerie LWS `185.98.131.25` | ⚪ Gris (corrigé le 02/12 : il était proxifié par erreur) |
| MX | `mail.noussato.com` | |
| SPF, DKIM (`dkim._domainkey`), DMARC (`p=quarantine`) | Présents | |

Règle : tout ce qui concerne la messagerie reste en **gris**. SSL « Full (strict) » à activer seulement quand le site sera sur le VPS avec un certificat d'origine.
| Préproduction | `noussato.dcolsay.net` (site) et `api.noussato.dcolsay.net` (API) |
| Production | `noussato.com` (site) et `api.noussato.com` (API) |

**Recommandations d'infrastructure complètes** (Cloudflare, statistiques, sécurité, impact sur la politique, calendrier) : `workspace/noussato/2026-12-02_recommandations-infrastructure-mise-en-ligne.md`. Services encore à valider : UptimeRobot, Sentry, Laravel Pulse.

**App mobile :** une seule permission (Internet). Pas de GPS utilisateur, pas de Firebase ni de SDK tiers. Liens « Ouvrir dans Google Maps » avec les coordonnées du commerce. Quartiers favoris et cache stockés uniquement sur le téléphone. Bouton « Signaler » qui renvoie vers la page Contact.

---

## Site vitrine (noussato.com)

**État au 2026-12-02 :** les 6 pages sont finalisées (accueil, À propos, politique de confidentialité, conditions d'utilisation, mentions légales, contact), avec 13 tests Pest au vert.

- Les 10 commits de `feature/site-vitrine-v1` sont fusionnés dans `stage`, et `stage` est poussé (constaté le 2026-12-02). La branche de travail n'a pas de copie distante
- Redéploiement de la préproduction à confirmer
- Documents de travail dans `workspace/noussato/` (cahier des charges, politique, CGU, page À propos)

### Variables `.env` à renseigner en production

```
NOUSSATO_CONTACT_EMAIL=
NOUSSATO_CONTACT_WHATSAPP=        # format 229XXXXXXXXXX, sans + ni espaces
NOUSSATO_CONTACT_PHONE=
NOUSSATO_FACEBOOK_URL=
NOUSSATO_TIKTOK_URL=
NOUSSATO_APP_STORE_URL=
NOUSSATO_GOOGLE_PLAY_URL=
NOUSSATO_PRIVACY_UPDATED_AT=      # AAAA-MM-JJ, à chaque nouvelle version
NOUSSATO_TERMS_UPDATED_AT=        # AAAA-MM-JJ, à chaque nouvelle version
```

Attention : les valeurs fictives restent les valeurs par défaut dans `config/noussato.php`. Si une variable manque, le site affiche une fausse valeur sans erreur. Vérifier les pages Contact et Accueil après la mise en ligne.

### Mise en ligne

1. Pousser la branche, fusionner dans `stage` puis vers la production
2. Sur le serveur : `npm ci && npm run build` (Node 20.19+ ou 22.12+ pour Vite 8). **À intégrer au script de déploiement** : `public/build` n'est pas versionné (cause de l'erreur « Vite manifest not found » du 30/11)
3. Compléter le `.env`, puis `php artisan config:cache` si la configuration est mise en cache (à relancer après chaque modification du `.env`)
4. Donner l'URL `noussato.com/politique-de-confidentialite` à Google Play et à Apple

### Reste à faire sur le site

- Intégrer le logo (deux emplacements commentés : accueil et en-tête des pages)
- Remplacer les boutons maison par les **badges officiels** App Store et Google Play
- Ajouter une capture de l'app dans un téléphone sur l'accueil, quand le MVP sera prêt (emplacement prévu)

---

## Tâches ouvertes

### Avant le gel du MVP (12 déc.) : infrastructure de production
- **Commander et installer le VPS Gandi** (chemin critique : le serveur de production n'existe pas encore)
- ~~Basculer le DNS sur Cloudflare~~ : fait le 2026-12-02, messagerie vérifiée (`mail` en gris). Reste à tester un envoi et une réception réels sur `contact@noussato.com`
- **Finir Cloudflare une fois le VPS en place** : `noussato.com`, `www` et `api` vers l'IP du VPS (orange), SSL « Full (strict) » avec certificat d'origine, HSTS, Bot Fight Mode, Web Analytics, limitation de débit sur l'API
- **Laravel derrière Cloudflare** : `TrustProxies` avec les IP de Cloudflare (sinon la limitation de débit bloque tous les utilisateurs ensemble), `APP_DEBUG=false`, pare-feu du VPS limité aux IP de Cloudflare
- ~~Mettre à jour la politique de confidentialité avec Cloudflare~~ : fait le 2026-12-02 (commit `ffc5e31` sur `stage`, poussé, constaté le 2026-12-02). Reste à reporter Cloudflare dans les formulaires de confidentialité des stores

### Avant la soumission aux stores (18 déc.)
- **Bascule de l'app vers la production** : remplacer `noussato.dcolsay.net` et `api.noussato.dcolsay.net` par `noussato.com` et `api.noussato.com`
- **Suivi anonyme des contacts par fiche** : **validé le 2026-12-02** (déclaré dans le dossier APDP). À implémenter avant le gel du MVP, sans identifiant d'appareil ni adresse IP

### Collecte des commerces
- **À reprendre (demandé par Boris le 2026-12-02)** : ajouter à la feuille de collecte des champs de traçabilité, `accord_commercant`, `date_accord`, `date_collecte` et `collecteur`. Utiles pour la promesse de retrait de la politique de confidentialité
- Commande d'import du CSV de collecte à écrire dans le backend (`php artisan noussato:import`), avec validation ligne par ligne et rapport d'erreurs
- La feuille ne collecte pas de GPS : les commerces importés n'apparaîtront pas dans la recherche de proximité tant que leurs coordonnées ne sont pas ajoutées

### Backend
- **En attente de validation par Boris (2026-12-02)** : la fiche d'un établissement (`GET /v1/businesses/{id}` d'une branche) doit-elle aussi afficher les autres établissements du même commerce ? Aujourd'hui, seule la fiche du commerce principal renvoie `branches`
- **Backoffice de gestion des commerces** (priorité selon l'outil de saisie actuel de la collecte)
- **Purge automatique** des fiches retirées depuis plus de 30 jours, avec leurs liens sociaux, catégories et images. Le backend fait aujourd'hui une suppression logique (`softDeletes`)
- Configurer la rotation des journaux serveur à 6 mois

### Hébergement
- Configurer chez Gandi une **rétention des sauvegardes de 30 jours**, comme annoncé dans la politique de confidentialité

### Conformité et juridique
- **Déclaration APDP** de Noussato : dossier **v1.0** finalisé le 2026-12-02, `workspace/noussato/2026-12-02_dossier-apdp-reponses.md`. Il couvre le lancement et les évolutions prévues, ainsi que les transferts vers la France, les États-Unis (Cloudflare, Google) et le réseau mondial. Modèle d'engagement de confidentialité : `workspace/noussato/2026-12-02_engagement-confidentialite.md`. **Avant le dépôt :**
  - faire signer l'engagement à l'agent de collecte et compléter l'annexe du dossier
  - vérifier l'article 427 du Code du numérique (notification des violations) dans le texte officiel
  - confirmer avec le comptable la conservation des pièces comptables (10 ans)
  - configurer les sauvegardes de 30 jours et la rotation des journaux à 6 mois
- **Choix déclarés** :
  - FedaPay pour l'offre payante
  - fournisseur SMS à désigner, établi au Bénin ou dans l'UE
  - Sentry avec hébergement UE pour les erreurs, et pas de Firebase Analytics. Firebase Cloud Messaging est le seul service Google dans l'app
  - comptage anonyme des contacts validé
  - accès au serveur et à la base : Boris seul
  - avis d'un compte supprimé anonymisés
  - comptes inactifs supprimés après 3 ans
  - empreinte d'un compte banni gardée 1 an
- Préproduction `noussato.dcolsay.net` : hébergée chez Gandi, à Paris (vérifié le 2026-12-02)
- Prestataire à déclarer, apparu en préparant le dossier : **Google Drive** (feuille de collecte, États-Unis). Le prévoir dans la prochaine version de la politique de confidentialité
- Adresse `privacy@noussato.com` (plus tard, pour remplacer `contact@noussato.com` dans la politique)
- **Conditions générales de vente** à rédiger au lancement de l'offre payante pour les commerçants
- **Dépôt de la marque Noussato à l'OAPI** à étudier avant l'extension en Afrique de l'Ouest
- Faire relire la politique, les CGU et les mentions légales par un juriste (directeur de la publication retiré des mentions légales, alors qu'il est obligatoire en droit français)

### Petits nettoyages
- Supprimer `resources/views/welcome.blade.php`, qui n'est plus utilisé
- Limiter les routes du site au domaine `noussato.com`, pour qu'elles ne répondent pas sur le sous-domaine de l'API
- PHP local sans pilote `pdo_pgsql` : toutes les pages plantent avec `php artisan serve` (sessions en base PostgreSQL)

---

## Fonctionnalités à reprendre après le lancement

- **Badge « Vérifié »** : champ `is_verified` déjà en base, non affiché au lancement. Avant de l'afficher, définir ce qu'il garantit et l'ajouter aux conditions d'utilisation
- **Horaires d'ouverture** : gérés ni par le backend ni par l'app. Information très recherchée pour la restauration. Une fois disponible, remettre « horaires » dans les textes du site
- **Comptes utilisateurs, géolocalisation, Firebase** : chacun impose une nouvelle version de la politique de confidentialité et la mise à jour des déclarations sur les stores

### Exigences techniques issues du dossier APDP (phase 2)

Elles doivent suivre exactement ce qui est déclaré à l'APDP.

- **Inscription :** comptes par téléphone avec code SMS. Statut « en attente » jusqu'à la validation par l'équipe pour les fiches créées par un commerçant
- **Pièces d'identité :**
  - stockage privé et chiffré, séparé des fichiers publics, jamais exposé par l'API
  - rôle « vérificateur » dédié, et journal de chaque consultation
  - pièces des clients : image supprimée automatiquement après la vérification (30 jours au plus). On garde le résultat, la date, le vérificateur et une empreinte HMAC du numéro (clé hors de la base) pour refuser les doublons
  - pièces des propriétaires : conservées pendant la relation, puis 1 an après la clôture du compte, et ensuite purgées automatiquement
- **Assureur santé :** champ facultatif avec une case de consentement dédiée, non précochée et révocable. Nom de l'assureur seulement, aucun historique de recherche de pharmacies rattaché au compte. Ce champ n'est jamais exposé aux pharmacies
- **Sexe et âge :** facultatifs (tranche d'âge pour les clients), utilisés seulement en agrégé
- **Géolocalisation :** à la demande uniquement, position arrondie à environ 100 m avant l'envoi, jamais enregistrée et **exclue des journaux** du serveur (attention aux paramètres d'URL dans les journaux Nginx et Laravel)
- **Suppression du compte depuis l'application** (exigée par Apple et Google), et formulaire web en complément
- **Parrainage et récompenses :** code personnel, lien entre parrain et filleul, solde de points. Les points sont accordés seulement quand le filleul est vérifié. Jamais d'accès aux contacts du téléphone
- **Avis d'un compte supprimé :** anonymisés (« Ancien utilisateur »). Comptes inactifs supprimés après 3 ans, après un avertissement

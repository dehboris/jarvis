# Noussato : recommandations d'infrastructure pour la mise en ligne

> **Rédigé le :** 2026-12-02
> **Statut :** recommandations à reprendre. **Cloudflare validé par Boris.** Les autres services (UptimeRobot, Sentry, Laravel Pulse) sont à valider plus tard
> **Objectif :** mettre noussato.com et api.noussato.com en ligne de façon sûre et mesurable, avant le gel du MVP le 12 décembre 2026

---

## 1. Situation de départ

| Élément | Fournisseur | État |
|---------|-------------|------|
| Nom de domaine `noussato.com` | **LWS** (registrar) | Actif |
| Emails `@noussato.com` | **LWS**, webmail Roundcube | Actifs |
| Serveur de production (VPS) | **Gandi** | **À commander** |
| DNS, sécurité, statistiques de trafic | **Cloudflare** (offre gratuite) | **Validé, à configurer** |
| Préproduction | `noussato.dcolsay.net`, `api.noussato.dcolsay.net` | En place |

⚠️ **Le VPS de production n'existe pas encore.** C'est le chemin critique pour le 12 décembre : commande, installation (PHP 8.3+, PostgreSQL, Nginx, Node 22), déploiement, puis Cloudflare. À lancer en priorité.

⚠️ **Choisir un centre de données Gandi en France.** La politique de confidentialité annonce un hébergement en France. Un autre pays imposerait de la modifier.

---

## 2. Répartition des besoins

| Besoin | Outil recommandé | Coût | Statut |
|--------|------------------|------|--------|
| DNS, HTTPS, protection contre les attaques, pare-feu, anti-robots | Cloudflare | Gratuit | ✅ Validé |
| Statistiques de trafic (requêtes, pays, menaces) | Tableau de bord Cloudflare | Gratuit | ✅ Validé |
| Audience du site, sans cookie | Cloudflare Web Analytics | Gratuit | ✅ Validé (inclus) |
| Limitation des abus et de l'aspiration de données | Règle de limitation de débit Cloudflare + throttle Laravel | Gratuit | ✅ Validé |
| Statistiques métier de l'API (endpoints, temps de réponse, erreurs) | **Laravel Pulse** (officiel, hébergé sur le VPS) | Gratuit | À valider |
| Alertes d'erreurs en production | **Sentry** (offre gratuite) | Gratuit | À valider |
| Surveillance de disponibilité | **UptimeRobot** sur la route `/up` | Gratuit | À valider |
| Contacts générés par fiche (indicateur clé) | Comptage anonyme dans le backend | Développement | Décision le 10 déc. |
| Installations, plantages, rétention de l'app | Play Console et App Store Connect | Gratuit | Natif, rien à ajouter |

**Pourquoi pas seulement Cloudflare :** Cloudflare voit le trafic de l'extérieur. Il ne sait pas quelles catégories sont consultées, quelles recherches ne donnent rien, ni combien de contacts chaque fiche génère. Ces mesures se font dans Laravel.

---

## 3. Mise en place de Cloudflare

### Étapes
1. Créer le compte Cloudflare et ajouter `noussato.com`
2. **Avant de changer les DNS**, relever chez LWS tous les enregistrements existants, en particulier ceux de la messagerie : **MX, SPF (TXT), DKIM, DMARC**, ainsi que les éventuels `autoconfig` ou `webmail`
3. Vérifier que Cloudflare les a bien importés, et les recréer à la main s'il en manque. Les enregistrements de messagerie restent **non proxifiés** (nuage gris)
4. Chez LWS, remplacer les serveurs DNS par ceux fournis par Cloudflare. Le domaine reste enregistré chez LWS
5. Créer les enregistrements `noussato.com`, `www` et `api` vers l'IP du VPS Gandi, **proxifiés** (nuage orange)
6. Tester l'envoi et la réception d'emails sur `contact@noussato.com` juste après la bascule

### Réglages recommandés
- **SSL/TLS : mode « Full (strict) »**, avec un certificat d'origine Cloudflare installé sur le VPS. Jamais le mode « Flexible », qui laisse la liaison Cloudflare vers Gandi non chiffrée
- HTTPS forcé et **HSTS** activé, une fois le site vérifié en HTTPS
- **Bot Fight Mode** activé
- **Une règle de limitation de débit** sur `api.noussato.com`, par exemple 100 requêtes par minute et par IP (à ajuster après observation)
- **Cache** : fichiers statiques (`/build/*`, images) mis en cache. Pas de cache sur l'API au départ
- **Web Analytics** activé pour `noussato.com`

---

## 4. Points critiques côté Laravel et serveur

1. **`TrustProxies` pour Cloudflare (le plus important).** Derrière Cloudflare, Laravel voit l'IP de Cloudflare et non celle de l'utilisateur. Sans réglage, la limitation de débit de l'API (`throttleApi`) bloquerait tous les utilisateurs ensemble, et les journaux seraient faux. Il faut déclarer les plages d'IP de Cloudflare comme proxys de confiance et lire l'en-tête `CF-Connecting-IP`
2. **Fermer l'accès direct au VPS.** Le pare-feu du serveur n'accepte les ports 80 et 443 que depuis les IP de Cloudflare, sinon un attaquant contourne la protection en visant l'IP du serveur
3. **`APP_DEBUG=false` et `APP_ENV=production`** : sinon une erreur affiche publiquement le code, les variables et les mots de passe de la base
4. **Utilisateur PostgreSQL dédié** avec des droits limités à la base de Noussato
5. **Déploiement** : `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, `php artisan migrate --force`, `php artisan optimize`
6. **Sessions** : le site utilise des sessions en base. Vérifier que PHP sur le VPS a bien le pilote `pdo_pgsql`
7. **Rotation des journaux** à 6 mois, et **sauvegardes Gandi** à 30 jours, comme annoncé dans la politique de confidentialité
8. **Mises à jour de sécurité** automatiques du système (`unattended-upgrades`)

---

## 5. Impact sur la politique de confidentialité

Chaque service qui voit des adresses IP est un **sous-traitant** à déclarer :

| Service | Données vues | Localisation | Statut |
|---------|--------------|--------------|--------|
| Gandi SAS | Toutes (hébergement) | France | Déjà déclaré |
| **Cloudflare** | IP, requêtes, en-têtes | Réseau mondial, société américaine | **Validé : à ajouter** |
| Sentry | IP et contexte des erreurs | États-Unis ou UE selon l'offre | Si validé |
| UptimeRobot | Aucune donnée utilisateur | | Si validé, pas de déclaration nécessaire |
| Laravel Pulse | Hébergé sur le VPS | France | Pas de sous-traitant supplémentaire |

**Recommandation :** mettre à jour la politique **avant sa première publication** (avant de renseigner `NOUSSATO_PRIVACY_UPDATED_AT`). À ajuster :
- section 4 « Qui a accès aux données » : ajouter Cloudflare
- section 5 « Données hébergées hors du Bénin » : mentionner le réseau mondial de Cloudflare
- section « Cookies » : Cloudflare Web Analytics ne dépose pas de cookie, mais la phrase « aucun outil de mesure d'audience » devient fausse. La remplacer par « une mesure d'audience anonyme, sans cookie »
- reporter les mêmes choix dans le formulaire « sécurité des données » de Google et les étiquettes de confidentialité d'Apple

---

## 6. Calendrier proposé

### Avant le gel du 12 décembre
1. **Commander le VPS Gandi** (centre de données en France) et l'installer
2. Configurer Cloudflare (section 3), en relevant d'abord les DNS de messagerie LWS
3. Laravel : `TrustProxies`, `APP_DEBUG=false`, `.env` de production complet
4. Pare-feu du VPS limité aux IP de Cloudflare
5. Mettre à jour la politique de confidentialité avec Cloudflare, et avec les autres services validés d'ici là
6. Mettre en ligne et vérifier : pages, emails, HTTPS, limitation de débit avec deux IP différentes
7. Si validé : UptimeRobot sur `/up`

### Après le lancement
- Laravel Pulse pour les statistiques de l'API
- Sentry pour les alertes d'erreurs
- Tableaux de bord métier dans le backoffice (contacts générés, catégories, recherches sans résultat)
- Plus tard, si l'aspiration de données devient un problème : vérification de l'intégrité de l'app (Play Integrity, App Attest)

---

## 7. Décisions encore ouvertes

- [ ] Valider UptimeRobot
- [ ] Valider Sentry (et choisir l'hébergement UE si disponible)
- [ ] Valider Laravel Pulse
- [ ] Choix de l'offre VPS Gandi (taille, centre de données en France)

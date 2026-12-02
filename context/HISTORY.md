# Workspace History

> Journal chronologique de toutes les sessions et décisions importantes.
> Le plus récent en haut. Mis à jour automatiquement par Claude.
>
> **Comment ça marche :** Quand je lance la commande `/update` après une session importante, ou quand je raconte un changement significatif, Claude ajoute une entrée ici automatiquement. Je n'ai pas à écrire ce fichier manuellement.

---

## 2026-12-02

### Noussato : dossier APDP et évolutions déclarées
- Point `/projet noussato` : `stage` est à jour avec `origin/stage`, le commit de politique `ffc5e31` est déjà poussé (le suivi disait le contraire) et `stage` a 20 commits d'avance sur `main`. L'app pointe toujours vers la préproduction. Le Jarvis a 1 commit local non poussé
- Dossier de réponses aux 11 questions de l'APDP rédigé : `workspace/noussato/2026-12-02_dossier-apdp-reponses.md` (v0.2). Il présente deux phases, le lancement et les évolutions prévues, pour ne pas avoir à refaire de dossier
- Décisions de Boris sur les évolutions :
  - espace commerçant en libre-service en plus de la collecte
  - offre payante réglée par les commerçants seulement, sans commande ni paiement client
  - comptes utilisateurs, géolocalisation à la demande, notifications push, statistiques et plantages
  - correspondance entre assurances santé et pharmacies
- Décisions sur les données sensibles :
  - **pièce d'identité des clients obligatoire** pour les fonctionnalités communautaires (objectif : un compte par personne humaine réelle). L'image est supprimée après la vérification, on garde une empreinte HMAC du numéro
  - pièces des propriétaires conservées pendant la relation, puis 1 an après
  - assureur santé dans le profil, avec consentement exprès
  - sexe et âge facultatifs, pour des statistiques agrégées
- Risque signalé : l'APDP peut juger la pièce obligatoire disproportionnée. Repli prévu : pièce facultative, avec un badge « Compte vérifié » exigé pour publier un avis. Les fonctionnalités communautaires futures restent à nommer
- Prestataire oublié dans la politique : Google Drive (feuille de collecte)
- **Dossier APDP passé en v1.0** :
  - fonctionnalités communautaires nommées : avis et notes, parrainage et récompenses
  - prestataires : FedaPay, fournisseur SMS à désigner (Bénin ou UE), Sentry en UE, pas de Firebase Analytics
  - accès au serveur : Boris seul
  - comptage anonyme des contacts validé, ce qui tranche la décision stratégique n° 1
  - préproduction vérifiée chez Gandi, à Paris
  - Code du numérique : notification « sans délai » à l'APDP et aux personnes, quelle que soit la gravité (article 427, à vérifier)
- Modèle d'engagement de confidentialité rédigé : `workspace/noussato/2026-12-02_engagement-confidentialite.md`
- Version Google Docs des réponses, créée dans Drive Dcolsay/Noussato. Les notes internes en sont retirées (risques, position de repli, actions avant le dépôt), et chaque réponse est précédée de la question de l'APDP. Deux fichiers sont gardés à la demande de Boris : « (Montserrat) », la version de référence, et une première version en Arial
- Leçon technique : sans le connecteur Google Docs, un import HTML dans Drive perd la police (tout passe en Arial). Un import Word (.docx) la conserve

### Noussato : feuille de collecte des commerces
- Colonnes validées par Boris, réduites à l'essentiel pour une saisie manuelle : nom, type, catégorie principale, téléphone, WhatsApp, ville, Facebook, TikTok, Instagram
- Google Sheets créé dans Drive Dcolsay/Noussato, avec listes déroulantes alignées sur la base (3 types, 45 catégories, 10 villes) et contrôles de saisie (numéros à 10 chiffres en 01, liens des réseaux). Modèle local : `workspace/noussato/2026-12-02_feuille-collecte-commerces.xlsx`
- Tâches notées dans le suivi : champs de traçabilité (accord du commerçant, dates, collecteur) à reprendre, commande d'import CSV à écrire. Sans GPS, les commerces importés n'apparaîtront pas dans la recherche de proximité

### Jarvis multi-PC : documentation et commande /setup
- Dépôt GitHub privé `dehboris/jarvis` créé et relié en SSH, premier commit `fd2e2a7` poussé par Boris (le push par Claude est bloqué par la sécurité de Claude Code)
- Documentation « nouveau PC » : `module-installs/nouveau-pc/README.md` (prérequis, clone, /setup, synchronisation au quotidien)
- Nouvelle commande `/setup` : synchronisation, création et vérification du `.env`, PHP, Flock (enregistrement dans Claude Code après accord), test des serveurs MCP, bilan
- Le nouveau PC peut être sous macOS : `/setup` et la documentation ne dépendent plus de Windows (`flock` appelé depuis le PATH, emplacements par défaut pour Windows et macOS, plus de `timeout`, commandes données pour les deux systèmes). Le lanceur Boost accepte les chemins en `~`
- Décision : `/prime` et `/projet` synchronisent le Jarvis au démarrage (`git pull --ff-only` s'il n'y a pas de modification locale). Procédure commune décrite dans CLAUDE.md

### Outils : Laravel Boost disponible depuis le Jarvis
- Boost n'était chargé que dans les sessions ouvertes dans `noussato-base`. Ajouté au `.mcp.json` du Jarvis sous le nom `laravel-boost-noussato`, pour qu'il suive le dossier Jarvis sur tous les PC (dépôt au même chemin requis)
- Les dépôts ne sont pas au même chemin sur tous les PC : chemins déplacés dans un `.env` à la racine du Jarvis (`NOUSSATO_BACKEND_PATH`, `NOUSSATO_MOBILE_PATH`, modèle `.env.example`), une variable système du même nom primant. Boost passe par le lanceur `.claude/mcp-laravel-boost.php`, et les vérifications de `/projet noussato` lisent aussi ces variables. Règle ajoutée à CLAUDE.md : aucun chemin de dépôt en dur dans le Jarvis
- Décision : le Jarvis est synchronisé entre les PC par un dépôt Git **privé sur GitHub** (branche `main`), `.env` exclu. Creditinfo est versionné dans ce dépôt (il reste exclu du Drive)
- MCP de Flock jugé utile (erreurs, dumps, services, emails, bases), enregistré dans Claude Code sur ce PC (à refaire sur chaque PC avec `flock mcp install --client claude-code`). Option `flock boost` écartée pour l'instant

### Règle : validation des commits
- Décision de Boris : jamais de commit ni de push sans son accord, dans tous ses dépôts. Il contrôle le diff lui-même dans VS Code, Claude rédige le message de commit
- Règle inscrite dans CLAUDE.md (et non dans la mémoire locale de Claude Code) pour qu'elle suive le dossier Jarvis sur tous ses PC
- Boris travaille sur plusieurs PC avec le même dossier Jarvis : les deux mémoires locales restantes ont été déplacées dans CONTEXT.md (IDs des dossiers Drive, 3 décisions stratégiques Noussato en attente), puis supprimées de la mémoire locale

### Noussato : site vitrine terminé
- Page Contact commitée (`125386b`). Les 6 pages du site vitrine sont finalisées sur `feature/site-vitrine-v1` (10 commits, non poussés)
- Constat : la branche `stage` locale ne contient que le premier commit du site (`e588311`), donc la préproduction affiche une ancienne version

### Réorganisation du contexte
- Détail technique de Noussato (stack, domaines, variables `.env`, procédure de mise en ligne, tâches ouvertes, fonctionnalités reportées) déplacé dans `context/import/noussato/suivi-technique.md`, à la demande de Boris. CONTEXT.md ne garde que la stratégie, le statut et un résumé des grandes tâches
- Ajouts : identité légale de Dcolsay dans CONTEXT.md (SARL, RCCM, IFU, contact@dcolsay.com), tâches de mise en ligne, logo et badges des stores, horaires d'ouverture comme fonctionnalité reportée, futures CGV et dépôt de marque à l'OAPI, petits nettoyages techniques

### Noussato : infrastructure de mise en ligne
- Premier `/projet noussato` : les 10 commits du site vitrine sont fusionnés dans `stage` et poussés. L'app mobile pointe toujours vers la préproduction
- Infrastructure précisée : domaine et emails chez LWS (Roundcube), VPS de production à prendre chez Gandi (pas encore commandé, chemin critique pour le 12 déc.)
- **Décision : Cloudflare validé** (offre gratuite) pour le DNS, la sécurité et les statistiques de trafic. UptimeRobot, Sentry et Laravel Pulse sont à valider plus tard
- Recommandations enregistrées : `workspace/noussato/2026-12-02_recommandations-infrastructure-mise-en-ligne.md`. Points clés : `TrustProxies` obligatoire derrière Cloudflare, relevé des DNS de messagerie LWS avant la bascule, SSL en mode « Full (strict) », `APP_DEBUG=false`, politique de confidentialité à mettre à jour avec Cloudflare avant sa première publication
- Politique de confidentialité mise à jour avec Cloudflare : cookie anti-robots de 30 minutes, mesure d'audience anonyme sans cookie (Cloudflare Web Analytics), Cloudflare comme destinataire (section 4), transferts hors du Bénin vers les États-Unis et le réseau mondial (section 5), protection contre les attaques (section 6)

### Noussato : DNS sur Cloudflare
- Boris a basculé le DNS de `noussato.com` sur Cloudflare (gestion DNS seulement, le domaine reste enregistré chez LWS). Transfert de l'enregistrement chez Cloudflare écarté pour l'instant
- Vérification : serveurs DNS Cloudflare actifs, SPF, DKIM et DMARC présents. `mail.noussato.com` était proxifié par erreur (nuage orange), ce qui bloquait les clients IMAP/SMTP. Corrigé par Boris (nuage gris vers `185.98.131.25`), MX revenu sur `mail.noussato.com`
- Reste : test réel d'envoi et de réception, création de `api.noussato.com` et SSL « Full (strict) » une fois le VPS Gandi en place

### Nouvelle commande /projet <nom>
- Décision : garder `/prime` général et créer une commande générique `/projet <nom>` plutôt qu'une commande par projet (`/noussato`), pour servir aussi Belehoun et Azoxwe
- La commande charge la section du projet dans CONTEXT.md, `context/import/<nom>/`, l'historique et la liste des livrables, exécute la rubrique « À vérifier au démarrage » du fichier de suivi, puis présente un point court
- Rubrique « À vérifier au démarrage » ajoutée au suivi Noussato : état des dépôts backend et mobile, URL de préproduction dans l'app, jalons de l'agenda Dcolsay, statut des comptes stores
- Documentée dans CLAUDE.md

---

## 2026-12-01

### Noussato : comptes stores
- Compte organisation Google Play de Dcolsay créé (premier jalon du planning de publication). Reste à vérifier que la Play Console l'affiche comme vérifié
- Inscription Apple Developer (organisation) soumise, ID DNNZN2L6RF. En attente de la vérification d'Apple (appel ou mail possible). Le compte Apple est le Gmail personnel, l'adresse Dcolsay est l'adresse professionnelle. Relancer Apple si rien n'arrive le 8 déc.
- Site de l'organisation fourni à Apple : dcolsay.com (en ligne). Le site vitrine Noussato n'est donc pas bloquant pour Apple, mais il reste nécessaire avant le 12 déc. pour l'URL de la politique de confidentialité
- Jalons de décembre et du lancement ajoutés dans l'agenda Dcolsay (du 1er décembre au 11 janvier)

### Noussato : politique de confidentialité
- Premier jet v1.0 rédigé : `workspace/noussato/2026-12-01_politique-de-confidentialite.md`. Principes : pas de compte, pas de GPS, comptage anonyme des interactions par fiche, retrait d'une fiche sous 7 jours sur simple demande, hébergement Gandi SAS en France, responsable Dcolsay SARL
- Nouvelles tâches : déclaration APDP, privacy@noussato.com plus tard, purge définitive des fiches retirées (le backend fait une suppression logique)
- Point relevé : l'app mobile pointe vers `noussato.dcolsay.net` (pages légales) et `api.noussato.dcolsay.net` (API), et non vers noussato.com. Boris confirme que `noussato.dcolsay.net` est la préproduction : bascule vers noussato.com à faire pour la version soumise aux stores
- Durées de la politique fixées en s'inspirant du RGPD et de la CNIL : journaux serveur 6 mois, cookies techniques 2 heures, échanges de contact 12 mois, effacement définitif d'une fiche 30 jours après retrait (plus le cycle des sauvegardes), réponse aux demandes de droits en 1 mois (prolongeable de 2 mois)
- Décision : ajouter une purge automatique des fiches retirées dans le backend
- Politique v1.0 finalisée (RCCM RB/COT/14 B 12329, IFU 3 2014 0771 7212) et intégrée au site sur la branche `feature/site-vitrine-v1`. La page affiche « Dernière mise à jour » dans un encadré (variable `.env` `NOUSSATO_PRIVACY_UPDATED_AT`, à renseigner après la première mise en ligne), sans numéro de version ni tableau des versions. Mentions légales complétées, hébergeur Gandi SAS compris
- Nouvelle tâche : configurer la rétention des sauvegardes Gandi à 30 jours
- Mentions légales finalisées : section « Directeur de la publication » supprimée, email de l'éditeur remplacé par contact@dcolsay.com, bandeau provisoire retiré (commits `a2421e0` et `34a5c8d`). Point à soumettre au juriste : le directeur de la publication est obligatoire en droit français

### Noussato : conditions d'utilisation
- CGU v1 rédigées (`workspace/noussato/2026-12-01_conditions-d-utilisation.md`) et intégrées au site : app gratuite sans compte, informations fournies en l'état, signalement et retrait sous 7 jours, droit de refus et de suspension des fiches, interdiction de l'aspiration de données et du démarchage, droit béninois avec 30 jours d'amiable puis tribunaux de Cotonou
- Date de dernière mise à jour réglée par `NOUSSATO_TERMS_UPDATED_AT`, avec le même bandeau que la politique de confidentialité
- Badge « Vérifié » écarté du lancement, noté comme fonctionnalité à reprendre
- Constat : ni le backend ni l'app ne gèrent les horaires d'ouverture. Mention retirée de l'accueil, de la page À propos et de la description SEO (commit `f62045a`)

### Noussato : page À propos
- Rédigée (`workspace/noussato/2026-12-01_page-a-propos.md`) et intégrée au site : constat (beaucoup de commerces mais aucun endroit où les chercher), stratégie de lancement sans dates ni chiffres, équipe béninoise au sein de Dcolsay SARL sans nom du fondateur
- Boutons des stores et lien commerçants ajoutés en bas de page, extraits en composants partagés avec l'accueil
- Le nom « Noussato » signifie « vendeur » ou « vendeuse » en fon. Cette signification a d'abord été mise en avant sur la page, puis retirée à la demande de Boris

### Noussato : page Contact
- Finalisée : bandeau provisoire retiré, engagement de réponse sous 48 heures ouvrées, pas d'adresse postale, cartes email, WhatsApp et téléphone séparées
- Les vraies coordonnées seront réglées par Boris dans le `.env` (`NOUSSATO_CONTACT_*`). Les valeurs fictives restent les valeurs par défaut : à vérifier après la mise en ligne
- Toutes les pages du site vitrine sont finalisées. Reste la mise en ligne sur noussato.com

---

## 2026-11-30

### Noussato : objectifs révisés et planning de publication (validés temporairement)
- Constat : l'app n'est pas encore soumise aux stores. D-U-N-S de Dcolsay obtenu, prochaine étape : comptes organisation Google Play et Apple
- **Objectif principal : publication sur les stores au plus tard le 31 décembre 2026**, avec une soumission visée le 18 décembre (fermeture d'Apple pendant les fêtes, marge en cas de refus)
- Planning : comptes stores du 1 au 6 déc, gel du MVP et site vitrine en ligne avec vraie politique de confidentialité (exigée par les stores) avant le 12 déc, tests et fiches stores du 12 au 17 déc, soumission le 18 déc
- Lancement officiel le 11 janvier 2027 : restauration uniquement, Cotonou et environs, 1 000 restaurants. Puis une nouvelle catégorie par mois et extension progressive aux autres villes
- Chiffres : fin mars 2027 à 4 000 commerces, 3 catégories, 5 000 téléchargements, 500 contacts/semaine ; fin 2027 à 300 000 commerces et 100 000 téléchargements (ancien objectif de fin mars décalé)
- Alerte : 300 000 commerces impossible avec une seule personne à la collecte. Leviers nécessaires dès le T2 : inscription autonome des commerçants, partenariats, agents payés à la fiche
- Nouvelle tâche : backoffice de gestion des commerces
- Sujets Noussato tranchés : objectifs par étapes, densité plutôt que volume (restauration à Cotonou d'abord)

### Noussato : site vitrine v1
- Cahier des charges validé : `workspace/noussato/2026-11-30_cahier-des-charges-site-vitrine-v1.md`
- Accroche retenue : « Trouvez. Appelez. Allez-y. », avec un positionnement Bénin d'abord, puis l'Afrique
- Choix techniques : intégration directe dans le projet Laravel 13 (`D:\Dev\noussato\noussato-base`, même code que l'API), Blade + Tailwind v4 via Vite (au lieu du Tailwind CLI), pas de JavaScript
- Développé sur la branche `feature/site-vitrine-v1` (depuis `stage`) : accueil plein écran, 5 pages secondaires avec textes provisoires, pied de page avec liens et logos Facebook/TikTok. Tests Pest au vert. Rien n'est commité
- En attente : logo, vraies URL et coordonnées, badges officiels des stores, relecture des pages légales
- Charte couleur Noussato fixée : jaune `#ffea58`, noir `#000000` (aligné sur le logo), blanc en complément. Appliquée au site (commit `63e1cb0`) et ajoutée à CONTEXT.md
- Préproduction : erreur « Vite manifest not found » expliquée (`public/build` non versionné), correction par `npm ci && npm run build` à intégrer au déploiement

### Création du dossier workspace/ pour les livrables
- Dossier `workspace/` créé à la racine, avec les sous-dossiers `creditinfo/`, `noussato/`, `belehoun/`, `azoxwe/`, `dcolsay/` et un README dans chacun
- Règle d'or adoptée : inputs dans `context/import/`, outputs dans `workspace/<projet>/`. Claude demande la permission avant de créer un nouveau dossier
- Convention de nommage des fichiers : `AAAA-MM-JJ_sujet-en-minuscules.ext`, suffixe `_v2` pour les révisions
- Règle documentée dans `workspace/README.md` et dans CLAUDE.md
- Stratégie local / Drive retenue (option A) : le local fait foi, copie sur Drive des livrables finalisés ou à partager, documents collaboratifs uniquement sur Drive, Creditinfo uniquement en local. CONTEXT.md mis à jour en conséquence

---

## 2026-11-29

### Organisation du temps et état de Noussato
- Plage de travail fixée à 9h-18h avec 1h de pause. Brouillon de semaine type proposé, pas encore validé ni créé dans l'agenda
- Noussato : MVP en développement, 1 dev mobile (70 000 FCFA), backend Laravel + PostgreSQL par Boris, modèle freemium commerçants, pas de comptes utilisateurs dans le MVP
- Point soulevé : l'objectif de 100 000 téléchargements d'ici fin mars 2027 paraît irréaliste au vu du stade du projet, à revoir ou à découper en étapes
- **À reprendre (demandé par Boris)** : discuter des propositions Noussato faites en session : révision des objectifs par étapes, suivi anonyme des vues/contacts par fiche dans le MVP, densité par catégorie à Cotonou plutôt que volume national, calcul du seuil de monétisation selon le prix de l'offre payante, rétention du développeur mobile

### Création de l'espace Jarvis sur Google Drive
- Dossier `Jarvis` créé à la racine de Mon Drive pour accueillir tous les documents produits par Claude
- Sous-dossiers : Creditinfo, Dcolsay (Noussato, Belehoun, Azoxwe, Prospection), Formation, Organisation
- Lien ajouté dans CONTEXT.md (rubrique outils)

### Installation initiale du Jarvis
- Workspace personnalisé pour Boris, basé à Cotonou (Bénin)
- Profil principal : mix (employé, entrepreneur, indépendant), Creditinfo étant l'activité la plus prenante
- Activité : Responsable Études et Développement chez Creditinfo West Africa, fondateur de Dcolsay, formateur (Git, bientôt PHP/Laravel) et consultant lead technique
- Objectifs court terme identifiés (fin mars 2027) : CNMJ de 40 % à moins de 5 %, Noussato à 300 000 commerces et 100 000 téléchargements, Belehoun à 1 000 livraisons/mois, module PHP/Laravel rédigé
- Vision long terme : Dcolsay comme activité principale, Noussato indépendante et leader en Afrique de l'Ouest, être reconnu comme le meilleur entrepreneur du Bénin et de la sous-région
- Projets actifs au démarrage : CNMJ et qualité des données (Creditinfo), Noussato, Belehoun, Azoxwe, module PHP/Laravel, prospection Dcolsay
- Domaine d'aide prioritaire : productivité pour jongler entre les trois casquettes, puis stratégie et décision pour Noussato, Belehoun et Azoxwe
- Style de communication choisi : mélange selon le contexte

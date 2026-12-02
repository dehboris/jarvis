# CONTEXT.md

> Mon contexte personnel et professionnel pour mon Jarvis.
> Rempli lors de l'installation initiale (2026-11-29), puis mis à jour au fil du temps par Claude.

---

## Qui je suis

- **Prénom :** Boris
- **Ville / Pays :** Cotonou, Bénin
- **Situation actuelle :** Salarié, entrepreneur et indépendant en parallèle
- **Profil dominant :** Mix (employé, entrepreneur, indépendant). Creditinfo prend le plus de temps, mais en pratique toutes les activités sont chronophages.

---

## Ce que je fais

### Activité principale

Je mène trois activités en parallèle :

**1. Employé chez Creditinfo West Africa**
- Poste : Responsable Études et Développement
- Entreprise / Secteur : bureau d'information sur le crédit, au service des institutions financières (banques, institutions de microfinance)
- Missions principales :
  - Superviser la mise en place des nouveaux produits
  - Tester les produits selon le cahier des charges
  - Diriger l'équipe Études et Développement

**2. Entrepreneur, fondateur de Dcolsay**
- Activité : création de solutions numériques pour les entreprises
- Modèle économique : facturation au projet, selon les factures émises aux clients
- Clients types : variés
- Je consacre aussi du temps à la prospection de clients
- Identité légale : **Dcolsay SARL**, RCCM RB/COT/14 B 12329, IFU 3 2014 0771 7212, numéro D-U-N-S obtenu
- Site web : [dcolsay.com](https://dcolsay.com) (en ligne). Email : contact@dcolsay.com. Adresse légale : 09 BP 283, Zogbo, Littoral, Cotonou
- Dcolsay porte trois projets propres : Noussato, Belehoun et Azoxwe (voir "Mes projets en cours")

**3. Indépendant, formateur et consultant**
- Formation : cours de Git dans une université, bientôt PHP et Laravel
- Conseil : missions de chef d'équipe / lead technique

---

## Mes objectifs

### Objectifs court terme (d'ici fin mars 2027)

- **Creditinfo :** améliorer la qualité des données fournies dans la base et réduire les contrats non mis à jour (CNMJ) des institutions de 40 % à moins de 5 %
- **Noussato (validé temporairement le 2026-11-30) :**
  - **Objectif principal : app publiée sur Google Play et l'App Store au plus tard le 31 décembre 2026** (soumission visée le 18 décembre)
  - Lancement officiel le **11 janvier 2027** avec 1 000 restaurants, Cotonou et environs
  - Fin mars 2027 : 4 000 commerces, 3 catégories, 5 000 téléchargements, 500 contacts générés par semaine
- **Belehoun :** atteindre environ 1 000 livraisons par mois à Cotonou et environs
- **Formation :** rédiger le planning et le contenu du module de développement web PHP/Laravel

### Objectifs long terme (1 à 3 ans)

- Faire de Dcolsay mon activité principale, et probablement quitter Creditinfo
- **Noussato fin 2027 :** 300 000 commerces référencés et 100 000 téléchargements sur le Bénin (nécessite l'inscription autonome des commerçants et des partenariats, une seule personne à la collecte ne suffit pas)
- Faire de Noussato une entreprise indépendante et l'annuaire de référence au Bénin, puis en Afrique de l'Ouest
- Être reconnu comme le meilleur entrepreneur du Bénin et de la sous-région

---

## Mes projets en cours

- **Qualité des données et CNMJ (Creditinfo) :** passer de 40 % à moins de 5 % de CNMJ d'ici fin mars 2027
- **Noussato (Dcolsay) :** application mobile grand public, annuaire de commerces. Je suis à la fois chef de projet, chef de produit et développeur backend, ce qui ralentit l'avancement
  - Statut (1er déc. 2026) : MVP en développement, app pas encore soumise aux stores. Numéro D-U-N-S de Dcolsay obtenu. **Compte organisation Google Play créé** (vérification d'identité Google à confirmer). **Inscription Apple Developer (organisation) soumise le 1er déc.** (ID d'inscription DNNZN2L6RF), en attente de la vérification d'Apple. Ensuite : paiement de 99 $ par an et accès à App Store Connect. Relancer Apple si rien n'arrive le 8 déc.
  - Stratégie de lancement : restauration uniquement, Cotonou et environs, puis **une nouvelle catégorie par mois** et extension progressive aux autres villes
  - Équipe : 1 développeur mobile (rémunéré 70 000 FCFA), moi sur le backend, 1 personne dédiée à la collecte des commerces (en cours)
  - Planning de publication : comptes stores du 1 au 6 déc, gel du MVP et site vitrine en ligne avec vraie politique de confidentialité avant le 12 déc, tests et fiches stores du 12 au 17 déc, soumission le 18 déc, marge jusqu'au 31 déc
  - Trajectoire 2027 validée temporairement : fin juin 30 000 commerces / 20 000 téléchargements, fin sept. 120 000 / 50 000, fin déc. 300 000 / 100 000
  - Stack : backend, API et site vitrine en Laravel + PostgreSQL, app mobile en Flutter. Domaine et emails chez LWS, **VPS de production Gandi à commander** (France), **Cloudflare validé** pour le DNS, la sécurité et les statistiques de trafic. Responsable du traitement des données : Dcolsay SARL
  - **Site vitrine (noussato.com) :** les 6 pages sont finalisées, fusionnées dans `stage` et poussées. Reste la mise en ligne avant le 12 déc., puis le logo et les badges officiels des stores
  - Grandes tâches ouvertes : bascule de l'app vers les domaines de production avant le 18 déc., backoffice de gestion des commerces, purge automatique des fiches retirées, déclaration APDP (dossier en cours). Fonctionnalités reportées : badge « Vérifié », horaires d'ouverture
  - **Évolutions prévues (décidées le 2 déc., déclarées dans le dossier APDP pour ne pas refaire de dossier)** : espace commerçant en libre-service en plus de la collecte, comptes utilisateurs, avis, offre payante réglée par les commerçants seulement (pas de commande ni de paiement client), géolocalisation « près de moi » à la demande, notifications push, statistiques et suivi des plantages de l'app, correspondance entre assurances santé et pharmacies
  - **Choix de données sensibles (2 déc.)** :
    - pièce d'identité obligatoire pour les clients qui veulent accéder aux fonctionnalités communautaires, pour garantir un compte par personne humaine réelle. L'image est supprimée après la vérification, on garde une empreinte HMAC du numéro
    - pièces des propriétaires conservées pendant la relation, puis 1 an après
    - assureur santé enregistré dans le profil, facultatif, avec consentement exprès
    - sexe et âge facultatifs, pour des statistiques agrégées seulement
  - **Dossier APDP** : `workspace/noussato/2026-12-02_dossier-apdp-reponses.md` (v1.0). Fonctionnalités communautaires déclarées : avis et notes, parrainage et récompenses. Prestataires retenus : FedaPay pour le paiement, Sentry (UE) pour les erreurs, pas de Firebase Analytics. Accès au serveur : Boris seul. Avant le dépôt : faire signer l'engagement de confidentialité à l'agent de collecte, vérifier l'article 427 du Code du numérique, valider les 10 ans de conservation avec le comptable
  - **Détail technique et liste complète des tâches : `context/import/noussato/suivi-technique.md`**
  - Modèle économique envisagé : freemium côté commerçants. Offre gratuite avec infos basiques, offre payante avec plus d'informations affichées. Nécessite une audience utilisateurs forte avant de monétiser
  - MVP : pas de création de compte utilisateur (prévue plus tard)
  - Indicateur clé : nombre de contacts générés (appel, WhatsApp, itinéraire). Le suivi anonyme par fiche qu'il suppose reste à confirmer formellement
  - **Décisions stratégiques en attente** (propositions du 29 nov., à rappeler à chaque point Noussato jusqu'à ce qu'elles soient tranchées) :
    1. ~~Suivi anonyme des vues et contacts par fiche~~ : **validé le 2 déc.** (déclaré dans le dossier APDP), à implémenter avant le gel du MVP
    2. **Seuil de monétisation** : le calculer à partir du prix de l'offre payante commerçant
    3. **Rétention du développeur mobile** (70 000 FCFA) : parts, prime à la livraison. Sensible vu la soumission du 18 déc.
  - Charte couleur : jaune `#ffea58` et noir `#000000` (noir du logo) dominants, blanc `#ffffff` en complément. À appliquer partout (site, app, supports de communication)
  - Le nom « Noussato » signifie « vendeur » ou « vendeuse » en fon (non mis en avant sur le site, à la demande de Boris)
- **Belehoun (Dcolsay) :** service de livraison du dernier kilomètre, lancé à Cotonou et environs. Moyens actuels : 1 livreur, 2 motos
- **Azoxwe (Dcolsay) :** écosystème entrepreneurial (incubateur, coworking, réseau et communauté d'entrepreneurs), opérationnel prévu en 2027
- **Module de formation PHP/Laravel :** planning et contenu à rédiger pour l'université
- **Prospection Dcolsay :** recherche de nouveaux clients

---

## Mes outils et préférences

### Outils que j'utilise au quotidien

- Google Drive (associé à mon compte mail personnel)
- WhatsApp
- GitHub
- ChatGPT

### Où sont rangés les livrables de Jarvis

- **Local (source de vérité) :** dossier `workspace/` du Jarvis, sous-dossiers `creditinfo/`, `noussato/`, `belehoun/`, `azoxwe/`, `dcolsay/`. Règles détaillées dans `workspace/README.md`
- **Google Drive (copies) :** dossier [Jarvis](https://drive.google.com/drive/folders/1HQQ5adhI3qrPntJEZYMF6MUVymifwzrm) (racine de Mon Drive), sous-dossiers `Creditinfo`, `Dcolsay` (`Noussato`, `Belehoun`, `Azoxwe`, `Prospection`), `Formation`, `Organisation`. Reçoit les livrables finalisés ou à partager, et les documents collaboratifs
- **Creditinfo :** local uniquement, rien sur le Drive personnel
- **IDs des dossiers Drive** (à utiliser comme dossier parent pour créer ou copier un document) :

| Dossier Drive | ID | Dossier local correspondant |
|---------------|----|-----------------------------|
| Jarvis (racine) | `1HQQ5adhI3qrPntJEZYMF6MUVymifwzrm` | |
| Creditinfo | `1L7K5yNdv8qTdcy49mxL_4eCVbqy2YElB` | `creditinfo/` (ne rien y mettre) |
| Dcolsay | `1m2mOvTWDuweeuatdBDA_pRaJJASZUalp` | `dcolsay/` |
| Dcolsay / Noussato | `1iETbOJotgOq1k2de2xYQ3b3g_3VuknSK` | `noussato/` |
| Dcolsay / Belehoun | `11llpla_Ri58N5dVOtimbCcjLryqfYpbn` | `belehoun/` |
| Dcolsay / Azoxwe | `1rvat2k9f3LsYX2pSFYkhgpsk3B54c79V` | `azoxwe/` |
| Dcolsay / Prospection | `12IRbxWSQDo8P6GuUD_domABKaLDMdDBi` | `dcolsay/` (prospection) |
| Formation | `1nqkGtlAyazJaRc_bqi4To9TM5TV8Qeds` | |
| Organisation | `1Z3PChKTxyGZxJhtlUSfTjCSYeb5sIc4t` | |

### Organisation du temps

- Plage de travail : 9h à 18h, avec 1h de pause. Le créneau de 6h30 n'est pas tenable
- Horaires flexibles chez Creditinfo, je gère mon planning moi-même
- Rendez-vous fixe : bilatérale "Études et Développement" avec le DSI, chaque lundi de 10h30 à 11h
- Cours ESGIS (Git, groupes G4 et G5) en début d'après-midi, à partir de 13h
- Google Agenda : calendrier `CIWA` (Creditinfo), `Dcolsay`, `Personnel`

### Style de communication préféré

Un mélange selon le contexte : direct et efficace pour les sujets simples, explications plus détaillées pour les sujets complexes.

### Domaine où j'ai besoin du plus d'aide

1. **Productivité et organisation** pour jongler entre mes trois casquettes
2. **Stratégie business et prise de décision** pour Noussato, Belehoun et Azoxwe

---

## Notes importantes

- Goulot d'étranglement identifié : je cumule trop de rôles (notamment sur Noussato), ce qui ralentit l'avancement des projets. La délégation et la priorisation sont des leviers clés.
- Point d'attention Belehoun : 1 000 livraisons/mois représentent environ 35 à 40 livraisons par jour, difficilement tenable avec un seul livreur. Recrutement ou livreurs partenaires à prévoir.

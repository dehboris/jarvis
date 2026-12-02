# Noussato : réponses pour le dossier APDP

> **Rédigé le :** 2026-12-02
> **Statut :** v0.2, points sensibles tranchés par Boris le 2026-12-02. Les mentions **[À compléter]** et **[À confirmer]** restent à trancher avant le dépôt
> **Objectif :** répondre aux questions de l'APDP en couvrant le lancement **et** les évolutions prévues, pour ne pas avoir à déposer un nouveau dossier à chaque nouvelle fonctionnalité
> **Responsable du traitement :** Dcolsay SARL, 09 BP 283, Zogbo, Littoral, Cotonou. RCCM RB/COT/14 B 12329, IFU 3 2014 0771 7212
> **Sources :** politique de confidentialité v1.0, recommandations d'infrastructure du 2026-12-02, schéma de la base (`noussato-base`), décisions de Boris du 2026-12-02

---

## Principe de présentation

Chaque réponse distingue deux phases :

- **Phase 1, lancement (janvier 2027)** : annuaire sans compte utilisateur, fiches saisies par l'équipe Noussato
- **Phase 2, évolutions déclarées** : comptes utilisateurs, avis vérifiés, espace commerçant en libre-service, offre payante, géolocalisation, notifications, correspondance entre assurances et pharmacies. Elles seront activées progressivement à partir de 2027

Déclarer la phase 2 dès maintenant évite un nouveau dossier, à une condition : **ne rien ajouter qui ne soit pas décrit ici** (un nouveau prestataire, une nouvelle catégorie de données ou une nouvelle finalité). Dans ce cas, une déclaration modificative reste nécessaire.

---

## 1. Parcours d'inscription d'un commerçant

### Phase 1 : collecte par l'équipe Noussato
1. Un agent de collecte Noussato rend visite au commerce, ou relève les informations que le commerce a déjà rendues publiques (enseigne, affichage, réseaux sociaux)
2. Il informe le commerçant et recueille son **accord oral** pour que le commerce figure dans l'annuaire. L'accord est tracé dans la feuille de collecte : accord oui ou non, date de l'accord, date de collecte, nom du collecteur *(champs en cours d'ajout)*
3. Les données sont saisies dans une feuille de collecte (Google Sheets, Drive de Dcolsay), puis importées dans la base Noussato
4. La fiche est créée au statut **brouillon**, contrôlée par un membre de l'équipe, puis **publiée**
5. Le commerçant peut demander à tout moment la correction ou le retrait de sa fiche (voir section 10)

### Phase 2 : espace commerçant en libre-service (en plus de la collecte)
1. Le commerçant crée un compte dans l'application ou sur noussato.com avec son numéro de téléphone, vérifié par un **code SMS à usage unique**
2. Il crée sa fiche, ou réclame une fiche existante créée par l'équipe
3. Il fournit les informations sur le propriétaire : nom, prénom, sexe, âge (ou date de naissance), **pièce d'identité**, et pour une entreprise déclarée, son RCCM et son IFU
4. La fiche passe au statut **en attente de validation**. Un membre habilité de l'équipe contrôle la fiche et les pièces, puis la publie ou la refuse
5. Le commerçant peut ensuite modifier sa fiche, souscrire l'offre payante et consulter les statistiques de sa fiche

### Phase 2 : inscription d'un client (pour information)
1. La consultation de l'annuaire reste libre, sans compte
2. Pour accéder aux fonctionnalités communautaires (avis, et plus tard d'autres interactions), le client crée un compte avec son numéro de téléphone, vérifié par code SMS
3. Il fournit une pièce d'identité. Un vérificateur habilité contrôle qu'elle est authentique et qu'elle n'a pas déjà servi à un autre compte (voir section 3), puis le compte est activé
4. Sexe, tranche d'âge et compagnie d'assurance santé sont facultatifs

---

## 2. Champs obligatoires, facultatifs et vérifiés manuellement

### Fiche du commerce (publique)

| Champ | Statut | Vérification manuelle |
|-------|--------|-----------------------|
| Nom du commerce | Obligatoire | Oui, à la validation |
| Type (physique, en ligne, mixte) | Obligatoire | Oui |
| Catégorie principale | Obligatoire | Oui |
| Pays | Obligatoire | |
| Ville | Obligatoire pour un commerce physique ou mixte | Oui |
| Catégories secondaires | Facultatif | |
| Adresse et repère | Facultatif | Oui |
| Position GPS du commerce | Facultatif | Oui |
| Téléphone, WhatsApp | Facultatif (au moins un moyen de contact recommandé) | Oui, par appel de contrôle si nécessaire |
| Email, site web, réseaux sociaux | Facultatif | Contrôle du format des liens |
| Description courte et description | Facultatif | Modération |
| Logo, photo de couverture | Facultatif | Modération |

### Propriétaire du commerce (phase 2, jamais public)

| Champ | Statut | Vérification manuelle |
|-------|--------|-----------------------|
| Nom et prénom | Obligatoire | Oui, contre la pièce d'identité |
| Numéro de téléphone du compte | Obligatoire | Automatique (code SMS) |
| Sexe | Facultatif | |
| Âge | Facultatif (l'âge figure de toute façon sur la pièce vérifiée) | Oui, contre la pièce |
| Pièce d'identité (CNI, passeport, carte biométrique) | Obligatoire pour le badge « Vérifié » et l'offre payante | Oui |
| RCCM, IFU | Obligatoire pour une entreprise déclarée, sinon facultatif | Oui |
| Email | Facultatif | |
| Données de facturation de l'offre payante | Obligatoire pour l'offre payante | |

### Client, utilisateur de l'application (phase 2, avec compte)

| Champ | Statut | Vérification manuelle |
|-------|--------|-----------------------|
| Numéro de téléphone | Obligatoire pour créer un compte | Automatique (code SMS) |
| Prénom ou pseudonyme | Obligatoire | Modération |
| Sexe | Facultatif | |
| Tranche d'âge | Facultatif | |
| Pièce d'identité | Obligatoire pour accéder aux **fonctionnalités communautaires** (avis, et les fonctionnalités d'interaction futures). La consultation de l'annuaire reste libre, sans compte ni pièce | Oui |
| Empreinte du numéro de la pièce | Calculée automatiquement, jamais affichée | |
| Compagnie d'assurance santé | Facultatif, avec **consentement exprès** | |
| Favoris, quartiers suivis | Facultatif | |

---

## 3. Pièces d'identité : collecte, accès et conservation

**Phase 1 : aucune pièce d'identité n'est collectée.**

**Phase 2 :**

| | Propriétaires de commerce | Clients |
|---|---|---|
| **Pourquoi** | Authentifier le propriétaire avant le badge « Vérifié », l'offre payante ou la réclamation d'une fiche. Lutter contre l'usurpation d'un commerce | Garantir que chaque compte appartient à **une personne humaine réelle et unique** : pas de robot, pas de faux comptes ni de comptes multiples d'une même personne. Cela protège les avis contre la manipulation et le dénigrement, ainsi que les fonctionnalités communautaires à venir |
| **Pièces** | CNI, passeport ou carte biométrique, plus le RCCM et l'IFU s'ils existent | CNI, passeport ou carte biométrique |
| **Qui les consulte** | Les vérificateurs habilités de Dcolsay (rôle dédié dans le backoffice), et personne d'autre | Idem |
| **Durée de conservation** | **Pendant toute la relation commerciale, puis 1 an après la clôture du compte**, comme preuve en cas de litige ou d'usurpation. Ensuite, suppression automatique | **Image de la pièce supprimée dès la fin de la vérification, 30 jours au plus.** On conserve seulement le résultat (vérifié ou non), la date, le vérificateur et une **empreinte du numéro de la pièce**, tant que le compte existe |
| **Contrôle de l'unicité** | | L'empreinte est calculée avec une fonction de hachage à clé secrète (HMAC), conservée hors de la base. Elle ne permet pas de retrouver le numéro, mais elle détecte qu'une même pièce sert à un deuxième compte. En cas de doublon, l'inscription est refusée et examinée par un vérificateur |
| **Stockage** | Stockage privé et chiffré, distinct des fichiers publics (logos, photos). Jamais transmis par l'API publique. Chaque consultation est enregistrée dans un journal d'accès | Idem, pendant la vérification |

---

## 4. Visibilité publique des fiches

- **Phase 1 :** une fiche est publique dès qu'un membre de l'équipe la **publie**, après l'accord du commerçant. Une fiche au statut brouillon, en attente ou suspendue n'est pas visible
- **Phase 2 :** une fiche créée par un commerçant reste **en attente** jusqu'à sa validation par l'équipe. Le commerçant choisit les moyens de contact qu'il affiche

**Informations visibles par le public** (dans l'application, sur le site et dans l'API publique) : nom, type et catégories, ville, adresse, repère, position GPS du commerce, téléphone, WhatsApp, email, site web, réseaux sociaux, descriptions, logo et photos. Le badge « Vérifié » s'y ajoutera, ainsi que les avis en phase 2 (affichés sous le prénom ou le pseudonyme de l'auteur, jamais sous son identité complète).

**Jamais visibles** : identité, sexe, âge et pièces du propriétaire, informations sur son accord, données de facturation, données des clients autres que leur pseudonyme, et compagnie d'assurance des clients.

---

## 5. Géolocalisation

| | Phase 1 | Phase 2 |
|---|---|---|
| **Position des commerces** | Coordonnées GPS saisies par l'équipe, publiques, précises à quelques mètres | Idem, plus la saisie par le commerçant |
| **Position des utilisateurs** | **Aucune.** L'application ne demande pas l'autorisation de localisation. L'utilisateur choisit un quartier ou une zone | Utilisée **seulement quand l'utilisateur la demande** (bouton « Près de moi »), avec l'autorisation du téléphone. Aucune localisation en arrière-plan ni suivi continu |
| **Fréquence** | | Une seule lecture par recherche |
| **Précision** | | **[À confirmer]** Proposition : position arrondie à environ 100 m dans l'application avant l'envoi au serveur |
| **Conservation** | | Utilisée pour calculer la recherche, **non enregistrée** en base et exclue des journaux serveur |
| **Itinéraire** | Bouton qui ouvre Google Maps avec la position **du commerce** | Idem |

---

## 6. Commandes, paiements et communication

- **Les clients ne commandent pas et ne paient pas dans Noussato**, ni en phase 1 ni en phase 2. Noussato est un annuaire
- **Communication :** les boutons « Appeler », « WhatsApp », « Email » et « Itinéraire » ouvrent les applications du téléphone. Les échanges ont lieu hors de Noussato, qui ne les voit pas. Il n'y a pas de messagerie dans l'application
- **Avis (phase 2) :** un client vérifié peut publier un avis et une note sur un commerce. Le commerçant peut y répondre publiquement
- **Paiement (phase 2) :** seuls les **commerçants** paient, pour l'offre payante, par Mobile Money ou carte via un agrégateur de paiement. Noussato ne voit ni ne conserve aucun numéro de carte ou code Mobile Money. Il conserve la référence de la transaction, le montant, la date et l'offre souscrite
- **Correspondance entre assurances et pharmacies (phase 2)** : le client peut enregistrer sa compagnie d'assurance santé dans son profil. L'application lui montre alors les pharmacies qui acceptent cette assurance. Les pharmacies déclarent les assurances qu'elles prennent en charge. Garanties :
  - un champ **facultatif**, enregistré seulement avec le **consentement exprès** du client (case à cocher dédiée, non précochée), retirable à tout moment
  - seul le **nom de l'assureur** est enregistré, jamais le numéro d'adhérent, la couverture ou une information médicale
  - **aucun historique** des recherches de pharmacies n'est rattaché au compte
  - la donnée n'est jamais visible par les pharmacies ni par les autres utilisateurs, et elle n'est pas utilisée pour cibler des publicités
  - Noussato la traite **comme une donnée sensible**, par précaution

---

## 7. Prestataires qui reçoivent des données

| Prestataire | Rôle | Données reçues | Pays | Phase |
|-------------|------|----------------|------|-------|
| **Gandi SAS** | Hébergement du serveur, de la base et des sauvegardes | Toutes les données du service | France | 1 |
| **Cloudflare, Inc.** | DNS, HTTPS, protection contre les attaques, mesure d'audience anonyme du site | Adresses IP, requêtes, en-têtes techniques | États-Unis (réseau mondial, dont l'Afrique) | 1 |
| **LWS (Ligne Web Services)** | Messagerie `@noussato.com` | Emails échangés avec les utilisateurs et les commerçants | France | 1 |
| **Google LLC** (Google Workspace, Drive) | Feuille de collecte des commerces, en attendant le backoffice | Données des fiches, accord du commerçant, nom du collecteur | États-Unis | 1 |
| **Google LLC** (Google Play) et **Apple Inc.** (App Store) | Distribution de l'application | Statistiques d'installation et rapports de plantage fournis par les stores | États-Unis | 1 |
| **Meta Platforms** (WhatsApp) | Échanges avec Noussato sur WhatsApp, à l'initiative de la personne | Numéro et messages | États-Unis, Irlande | 1 |
| **Google LLC** (Firebase Cloud Messaging) | Notifications | Jeton de l'appareil | États-Unis | 2 |
| **Sentry** ou **Firebase Crashlytics** et **Firebase Analytics** | Erreurs, plantages et statistiques d'usage de l'application | Identifiant technique de l'application, modèle de l'appareil, événements d'usage | États-Unis ou UE selon l'offre | 2 |
| **Fournisseur SMS** **[À compléter]** | Codes de vérification | Numéro de téléphone | **[À compléter]** | 2 |
| **Agrégateur de paiement** **[À compléter : par ex. FedaPay ou KKiaPay]** | Paiement de l'offre payante | Nom, téléphone, montant, référence | Bénin **[À confirmer]** | 2 |
| **Google LLC** (Google Maps Platform) | Carte intégrée à l'application, si elle est retenue | Position affichée, adresse IP | États-Unis | 2 |

Aucune donnée n'est vendue ni louée. Aucun partenaire publicitaire ne reçoit de données.

---

## 8. Hébergement et accès administrateur

- **Hébergement :** serveur privé virtuel (VPS) Gandi SAS, centre de données **en France**. La base PostgreSQL, les fichiers (logos, photos et, en phase 2, les pièces dans un espace privé) et les sauvegardes y sont stockés
- **Préproduction :** `noussato.dcolsay.net` **[À compléter : hébergeur et pays]**. Elle ne doit contenir que des données de test ou des données déjà publiques

**Accès administrateur [À compléter : noms et fonctions]**

| Accès | Qui | Conditions |
|-------|-----|------------|
| Serveur (SSH) et base de données | Boris DEHOUMON, fondateur et développeur backend **[À confirmer : autre personne ?]** | Connexion par clé SSH uniquement, pas de mot de passe. Pare-feu limité aux IP de Cloudflare pour le web |
| Compte Gandi, Cloudflare, comptes des stores | Boris DEHOUMON | Double authentification |
| Backoffice, rôle administrateur | **[À compléter]** | Comptes nominatifs, double authentification |
| Backoffice, rôle collecte ou modération | Agents de collecte **[À compléter]** | Accès aux fiches seulement |
| Backoffice, rôle vérification d'identité (phase 2) | **[À compléter]** | Seul rôle qui peut consulter les pièces. Chaque consultation est journalisée |
| Développeur mobile | Aucun accès à la production | Travaille sur la préproduction |

Toutes ces personnes sont soumises à un engagement de confidentialité **[À compléter : clause dans le contrat ou engagement signé]**.

---

## 9. Statistiques, publicité, notifications et cartographie

| Outil | Phase 1 | Phase 2 |
|-------|---------|---------|
| **Statistiques** | Cloudflare (trafic global et audience du site, sans cookie). Comptage anonyme des consultations et des contacts par fiche, rattaché à la fiche et non à la personne **[décision attendue le 10 déc.]**. Statistiques natives de Google Play et d'App Store Connect | Firebase Analytics ou équivalent. Laravel Pulse (hébergé sur le serveur, en France). Statistiques de fiche données aux commerçants, agrégées et anonymes. Répartition de l'audience par sexe et tranche d'âge, **uniquement en agrégé**, à partir des champs facultatifs, sans ciblage individuel |
| **Publicité** | **Aucune régie publicitaire tierce.** Les « annonces » affichées dans l'app sont des messages de Noussato | Mises en avant payantes de commerces (offre payante), **sans ciblage fondé sur le profil** de l'utilisateur **[À confirmer]** |
| **Notifications** | Aucune | Firebase Cloud Messaging, avec le consentement du téléphone. Désactivables à tout moment |
| **Cartographie** | Lien externe vers Google Maps (position du commerce) | Carte intégrée possible (Google Maps Platform ou OpenStreetMap) |
| **Erreurs** | Journaux du serveur | Sentry ou Firebase Crashlytics |

---

## 10. Accès, rectification, opposition et suppression

| Personne | Phase 1 | Phase 2 |
|----------|---------|---------|
| **Commerçant** | Demande à `contact@noussato.com` ou sur WhatsApp. Correction sous 7 jours, retrait de la fiche sous 7 jours sans justification | Depuis son espace : consultation et modification de sa fiche et de ses données, export, **suppression du compte** |
| **Utilisateur de l'app** | Aucun compte, aucune donnée nominative. Données locales effacées en désinstallant l'app | Depuis l'app : consultation et modification du profil, **suppression du compte dans l'application** (exigée par Apple et Google), avec un formulaire web en complément |
| **Toute personne** | Écrire à `contact@noussato.com` (puis `privacy@noussato.com`). Réponse sous un mois, prolongeable de deux mois si la demande est complexe. Vérification de l'identité du demandeur avant de communiquer des données | Idem |

Les avis d'un compte supprimé sont soit supprimés, soit anonymisés (« Ancien utilisateur ») **[À confirmer]**.

---

## 11. Sauvegardes, incidents et suppression

### Sauvegardes
- Sauvegarde **quotidienne et chiffrée** de la base et des fichiers, conservée **30 jours** puis écrasée automatiquement *(à configurer chez Gandi)*
- Stockage chez Gandi en France, séparé du serveur principal **[À confirmer selon l'offre]**
- Restauration testée au moins une fois par trimestre **[À confirmer]**

### Incidents de sécurité
1. **Détection** : alertes de Cloudflare, des journaux et de l'outil de suivi des erreurs, surveillance de la disponibilité
2. **Confinement** : coupure des accès compromis, changement des clés et des mots de passe, restauration si nécessaire
3. **Évaluation** : données touchées, nombre de personnes, gravité
4. **Notification** à l'APDP dans les meilleurs délais **[À vérifier : délai exact fixé par le Code du numérique]**, et information des personnes concernées si le risque est élevé
5. **Registre des incidents** tenu par Dcolsay, même pour les incidents non notifiés

### Suppression et durées de conservation

| Donnée | Durée | Suppression |
|--------|-------|-------------|
| Fiche d'un commerce | Tant que le commerce est actif et que le commerçant ne s'y oppose pas | Retrait sous 7 jours sur demande, puis effacement définitif sous 30 jours *(purge automatique à développer)* |
| Journaux du serveur (IP, requêtes) | 6 mois | Rotation automatique *(à configurer)* |
| Échanges par email ou WhatsApp | 12 mois après le dernier échange | Suppression manuelle |
| Feuille de collecte Google Sheets | Jusqu'à l'import dans la base | Suppression après l'import et la mise en place du backoffice **[À confirmer]** |
| Compte utilisateur ou commerçant (phase 2) | Tant que le compte est actif. Compte inactif depuis 3 ans supprimé **[À confirmer]** | Suppression sous 30 jours après la demande |
| Pièces des propriétaires (phase 2) | Durée de la relation commerciale, plus 1 an après la clôture du compte | Suppression automatique |
| Image de la pièce d'un client (phase 2) | Le temps de la vérification, 30 jours au plus | Suppression automatique |
| Résultat de la vérification et empreinte de la pièce d'un client | Tant que le compte existe | Avec le compte **[À confirmer : garder l'empreinte 1 an après la suppression d'un compte banni, pour empêcher sa réinscription]** |
| Compagnie d'assurance (phase 2) | Tant que le consentement est maintenu | Retrait du consentement, ou suppression du compte |
| Sexe et tranche d'âge (phase 2) | Tant que la personne les laisse dans son profil | Avec le compte, ou à tout moment |
| Paiements de l'offre payante | 10 ans (obligations comptables) **[À vérifier avec le comptable]** | |
| Sauvegardes | 30 jours | Écrasement automatique |

---


## Décisions prises sur les points sensibles (2026-12-02)

L'APDP juge chaque donnée selon sa **nécessité** pour la finalité annoncée. Quatre points ont été arbitrés par Boris :

| Point | Décision | Argument pour l'APDP |
|-------|----------|----------------------|
| **Pièce d'identité des clients** | Obligatoire pour les fonctionnalités communautaires. L'image est supprimée après la vérification (30 jours au plus). On garde le résultat et une empreinte (HMAC) du numéro | La finalité est précise : un compte égale une personne humaine réelle et unique. Un code SMS ne suffit pas, puisqu'une même personne peut avoir plusieurs puces. Minimisation : l'image n'est pas conservée, l'empreinte ne permet pas de retrouver le numéro. La consultation de l'annuaire reste libre |
| **Assurance santé des clients** | Enregistrée dans le profil, facultative, avec un consentement exprès. Nom de l'assureur seulement | Elle est traitée comme une donnée sensible par précaution. Ni numéro d'adhérent, ni historique de recherche, ni partage avec les pharmacies, ni publicité |
| **Sexe et âge** | Facultatifs, tranche d'âge pour les clients, statistiques agrégées seulement | Aucun ciblage individuel, aucune transmission à des tiers |
| **Pièces des propriétaires** | Gardées pendant la relation, puis 1 an après la clôture du compte | Preuve en cas de litige ou d'usurpation d'un commerce, avec une durée bornée |

### Risque qui reste
- La pièce d'identité obligatoire reste le point le plus exposé. Si l'APDP la juge excessive, la position de repli est : **pièce facultative avec un badge « Compte vérifié »**, et seuls les comptes vérifiés peuvent publier un avis
- Les « fonctionnalités communautaires futures » doivent être **nommées** dès que possible. Une finalité vague (« pour plus tard ») est la première chose que l'APDP rejette **[À compléter : lesquelles ?]**

### Conséquences pratiques
- La **politique de confidentialité v1.0** décrit la phase 1 : elle reste valable pour le lancement. Elle devra être mise à jour **avant** chaque activation d'une fonctionnalité de phase 2, ainsi que les déclarations Google Play et Apple
- Les fonctionnalités de phase 2 devront suivre **exactement** ce qui est déclaré ici (données, durées, prestataires)
- À prévoir dans le développement : stockage privé et chiffré des pièces, purge automatique des images, clé HMAC hors de la base, consentement dédié pour l'assurance, journal des consultations de pièces

---

## À compléter par Boris avant le dépôt

1. Liste nominative des personnes ayant un accès administrateur, et leur engagement de confidentialité (section 8)
2. Fonctionnalités communautaires futures qui justifient la vérification d'identité des clients
3. Conservation de l'empreinte d'un compte banni pour empêcher sa réinscription (section 11)
4. Choix du fournisseur SMS et de l'agrégateur de paiement, ou mention « à désigner » (section 7)
5. Hébergeur et pays de la préproduction (section 8)
6. Choix entre Sentry et Firebase pour les erreurs et les statistiques (section 9)
7. Décision sur le comptage anonyme des contacts (10 déc.)
8. Délai légal de notification des violations de données dans le Code du numérique (section 11), à vérifier

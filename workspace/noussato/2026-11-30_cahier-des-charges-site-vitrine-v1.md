# Cahier des charges : site vitrine Noussato v1

> Version : 1.0 du 2026-11-30
> Statut : validé par Boris, développement en cours
> Code : projet `D:\Dev\noussato\noussato-base`, branche `feature/site-vitrine-v1` (créée depuis `stage`)

---

## 1. Objectif

Un site vitrine minimaliste sur `noussato.com`, qui sert à expliquer Noussato en une phrase et à faire télécharger l'application. Il sert aussi de point d'entrée pour les commerçants qui veulent être référencés.

## 2. Périmètre

### Page d'accueil (`/`)

- Une seule section qui occupe tout l'écran (`100dvh`), responsive sur ordinateur et mobile
- **Pas de barre de menu** en haut
- Contenu :
  - Logo (provisoire : nom « Noussato » en texte, en attendant le fichier logo)
  - Accroche : **« Trouvez. Appelez. Allez-y. »**
  - Sous-texte : « Noussato, l'annuaire des commerces du Bénin. Trouvez en quelques secondes le commerce qu'il vous faut près de chez vous : adresse, appel, WhatsApp et itinéraire. » (horaires retirés le 2026-12-01 : non gérés par l'app)
  - Deux boutons : **App Store** et **Google Play**
  - Ligne pour les commerçants : « Vous êtes commerçant ? Référencez votre commerce gratuitement », avec un lien vers WhatsApp (facile à retirer si non souhaité)
- Visuel : aucun en v1 (choix minimaliste). Un emplacement est prévu pour une capture de l'app dans un téléphone, à activer quand les captures du MVP seront disponibles

### Pages secondaires

| Page | URL | Nom de route |
|------|-----|--------------|
| À propos | `/a-propos` | `site.about` |
| Politique de confidentialité | `/politique-de-confidentialite` | `site.privacy` |
| Conditions d'utilisation | `/conditions-d-utilisation` | `site.terms` |
| Mentions légales | `/mentions-legales` | `site.legal` |
| Contact | `/contact` | `site.contact` |

- Chaque page a un lien **« Retour à l'accueil »** en haut (pas de menu)
- Textes **provisoires**, signalés comme tels sur la page, à remplacer avant la mise en ligne
- Éditeur légal : **Dcolsay**
- Page Contact : email, numéro WhatsApp et téléphone. **Pas de formulaire**

### Pied de page (toutes les pages)

- **À gauche** : liens vers les 5 pages secondaires
- **À droite** : Facebook et TikTok, sous forme de **logos** (icônes) avec lien
- Sur mobile, les deux blocs s'empilent

## 3. Identité visuelle

- Couleurs dominantes : **jaune `#ffea58` et noir `#000000`** (noir du logo), blanc `#ffffff` quand c'est utile (pages de texte)
- Accueil : fond jaune, texte noir, boutons noirs
- Pied de page : fond noir, texte blanc, survol en jaune
- Police : Instrument Sans (déjà configurée dans le projet)
- Logo : à fournir par Boris (SVG idéalement, sinon PNG transparent)

## 4. Choix techniques

- Intégré directement dans le projet Laravel 13 existant (même code que l'API)
- L'API reste sur son sous-domaine (`api.noussato.com`), le site sur `noussato.com`
- **Blade** : un layout, un composant pied de page, un composant de page secondaire, 6 vues
- **Tailwind CSS v4 via Vite** (déjà intégré à Laravel). Remplace le Tailwind CLI envisagé au départ, inutile une fois dans Laravel
- **Pas de framework JavaScript**. Aucun JavaScript n'est nécessaire en v1
- Toutes les valeurs provisoires (liens des stores, réseaux sociaux, coordonnées de contact) sont centralisées dans `config/noussato.php` (clé `site`) et surchargeables par `.env`
- Balises SEO et de partage (title, description, Open Graph) pour un bel aperçu sur WhatsApp et Facebook
- Tests Pest : chaque page répond et affiche ses éléments clés

## 5. Valeurs provisoires à remplacer avant la mise en ligne

| Élément | Où le changer |
|---------|---------------|
| Lien App Store | `.env` : `NOUSSATO_APP_STORE_URL` |
| Lien Google Play | `.env` : `NOUSSATO_GOOGLE_PLAY_URL` |
| Lien Facebook | `.env` : `NOUSSATO_FACEBOOK_URL` |
| Lien TikTok | `.env` : `NOUSSATO_TIKTOK_URL` |
| Email de contact | `.env` : `NOUSSATO_CONTACT_EMAIL` |
| Numéro WhatsApp | `.env` : `NOUSSATO_CONTACT_WHATSAPP` |
| Téléphone | `.env` : `NOUSSATO_CONTACT_PHONE` |
| Logo | à intégrer dans le layout et le pied de page |
| Textes des pages secondaires | vues `resources/views/site/*.blade.php` |
| Mentions légales (forme juridique, RCCM, IFU, adresse, hébergeur) | `resources/views/site/legal.blade.php` |

## 6. Points d'attention avant lancement

- **Boutons des stores :** Apple et Google imposent leurs badges officiels dans leurs chartes. Les boutons actuels sont des boutons maison provisoires, à remplacer par les badges officiels (fichiers à télécharger sur leurs sites).
- **Pages légales :** les textes provisoires doivent être relus. La protection des données au Bénin relève de l'APDP (Code du numérique).
- **Domaine :** les routes web n'ont pas de restriction de domaine, elles répondent donc aussi sur le sous-domaine API. Ce n'est pas bloquant, mais on peut les restreindre à `noussato.com` plus tard.

## 7. Évolutions prévues (hors v1)

- Intégration du logo
- Capture de l'app dans un téléphone sur l'accueil
- Badges officiels des stores
- Versions anglaise et autres pays (Afrique de l'Ouest)

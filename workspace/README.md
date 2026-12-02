# workspace/

> Tous les livrables que Claude produit pour Boris : analyses, plans, documents, présentations, scripts, etc.

---

## La règle d'or

| Type | Où ça va | Exemple |
|------|----------|---------|
| **Inputs** : documents que Boris fournit à Claude | `context/import/` | un export de base, un PDF de cahier des charges, une capture d'écran |
| **Outputs** : ce que Claude produit pour Boris | `workspace/<projet>/` | une analyse, un plan d'action, une note de cadrage |

- Un output va toujours dans le sous-dossier du projet concerné.
- **Si aucun sous-dossier adéquat n'existe, Claude demande la permission à Boris avant d'en créer un.** Claude ne crée jamais de dossier de lui-même, ni à la racine de `workspace/`, ni en sous-dossier.
- Claude ne range jamais un output dans `context/import/`, et ne modifie pas les inputs qui s'y trouvent.

---

## Local et Google Drive

**Le local fait foi.** `workspace/` est la source de vérité unique, le Drive reçoit des copies.

| Cas | Local (`workspace/`) | Drive (dossier [Jarvis](https://drive.google.com/drive/folders/1HQQ5adhI3qrPntJEZYMF6MUVymifwzrm)) |
|-----|:---:|:---:|
| Brouillon, document de travail | ✅ | ❌ |
| Livrable finalisé, ou à consulter sur mobile, ou à partager | ✅ (original) | ✅ (copie) |
| Document collaboratif rempli par d'autres (ex. suivi des livraisons, fichier partagé avec un associé) | lien noté dans le README du projet | ✅ (seul emplacement) |
| Tout ce qui concerne Creditinfo | ✅ | ❌ jamais |

- Claude crée et modifie toujours en local d'abord, puis copie sur Drive dans le sous-dossier correspondant quand le livrable est finalisé ou quand Boris le demande.
- Si Boris modifie une copie sur Drive, il le signale à Claude, qui reporte la modification en local (et non l'inverse).
- Quand une version locale finalisée change, Claude met à jour la copie Drive.
- **Creditinfo reste en local uniquement** : le Drive est lié au compte Google personnel de Boris, les documents de l'employeur n'y ont pas leur place.

---

## Organisation

```
workspace/
├── README.md        # Ce fichier
├── creditinfo/      # Poste chez Creditinfo West Africa (CNMJ, qualité des données, équipe)
├── noussato/        # Projet Noussato (annuaire de commerces)
├── belehoun/        # Projet Belehoun (livraison du dernier kilomètre)
├── azoxwe/          # Projet Azoxwe (écosystème entrepreneurial)
└── dcolsay/         # Dcolsay en tant qu'entreprise (transverse, prospection, clients)
```

Chaque sous-dossier contient un `README.md` qui décrit ce qui y va.

**Cas transverse :** un livrable qui concerne plusieurs projets Dcolsay à la fois (ex. stratégie de portefeuille Noussato + Belehoun) va dans `dcolsay/`.

---

## Convention de nommage

### Dossiers

- En minuscules, sans accents ni espaces, mots séparés par des tirets : `noussato/`, `etudes-marche/`
- Un sous-dossier n'est créé que lorsqu'un projet accumule plusieurs livrables sur un même thème, et seulement avec l'accord de Boris

### Fichiers

Format : `AAAA-MM-JJ_sujet-en-minuscules.ext`

- **Date** : date de création du livrable, au format ISO, pour un tri chronologique naturel
- **Sujet** : court et explicite, en minuscules, sans accents, mots séparés par des tirets
- **Version** (optionnelle) : suffixe `_v2`, `_v3` quand un livrable est révisé et que l'ancienne version doit être conservée

Exemples :

```
noussato/2026-11-30_objectifs-par-etapes.md
noussato/2026-12-02_seuil-monetisation_v2.md
belehoun/2026-12-05_plan-recrutement-livreurs.md
dcolsay/2026-12-10_liste-prospects-q1.xlsx
```

### Format par défaut

Markdown (`.md`) pour les documents texte, sauf demande contraire (Excel, PowerPoint, PDF…).

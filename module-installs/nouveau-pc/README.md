# Module : démarrer le Jarvis sur un nouveau PC

> Ce qu'il faut faire pour retrouver mon Jarvis, avec tous ses outils, sur un autre ordinateur.

| Champ | Valeur |
|-------|--------|
| Module | `nouveau-pc` |
| Version | v1 (2026-12-02) |
| Temps | 10 à 15 minutes |
| Commande associée | `/setup` |

Le Jarvis est synchronisé entre mes PC par le dépôt Git **privé** `git@github.com:dehboris/jarvis.git` (branche `main`). Tout est versionné sauf le `.env`, qui contient les chemins propres à chaque PC.

---

## 1. Prérequis (à installer à la main)

| Outil | Pourquoi | Vérifier avec |
|-------|----------|---------------|
| **Git** | Récupérer et synchroniser le Jarvis | `git --version` |
| **Clé SSH ajoutée à GitHub** | Le dépôt est privé et utilise l'adresse SSH | `ssh -T git@github.com` (doit afficher « Hi dehboris! ») |
| **Claude** (app de bureau, onglet Code) | Faire tourner le Jarvis | |
| **Flock** | PHP, PostgreSQL et sites locaux des projets Laravel, plus son serveur MCP | `& "$env:APPDATA\Flock\bin\flock.exe" mcp status` |
| **Les dépôts de code** (ex. `noussato-base`, `noussato-mobile`) | Travailler sur les projets depuis le Jarvis | Clonés n'importe où sur le PC : leur chemin sera indiqué au `/setup` |

Sans clé SSH sur ce PC : en créer une (`ssh-keygen -t ed25519`), puis ajouter le contenu de `~/.ssh/id_ed25519.pub` dans GitHub, Settings → SSH and GPG keys.

---

## 2. Récupérer le Jarvis

Dans PowerShell, en choisissant le dossier qui convient sur ce PC :

```powershell
git clone git@github.com:dehboris/jarvis.git D:\Claude\jarvis
```

Le dossier du Jarvis peut être à un autre endroit que sur les autres PC : rien n'y dépend de son emplacement.

---

## 3. Lancer `/setup`

1. Ouvrir Claude, onglet Code, et choisir le dossier du Jarvis comme dossier de travail
2. Taper `/setup`

La commande :
- vérifie que le Jarvis est à jour avec GitHub
- crée le `.env` à partir de `.env.example`, en demandant le chemin de chaque dépôt de code, puis vérifie que chaque chemin contient bien le bon projet
- vérifie PHP, Flock et l'enregistrement de Flock dans Claude Code (qu'elle fait après ton accord)
- vérifie que les serveurs MCP du Jarvis (`laravel-boost-noussato`) démarrent
- termine par un bilan de ce qui est prêt et de ce qui reste à faire

Elle ne commite et ne pousse rien.

---

## 4. Ouvrir une nouvelle session

Les serveurs MCP ne se chargent qu'au démarrage d'une session. Après le `/setup` :
1. Fermer la session et en ouvrir une nouvelle dans le Jarvis
2. Accepter le serveur `laravel-boost-noussato` quand Claude Code le demande (il vient du `.mcp.json` du Jarvis)
3. Lancer `/prime` ou `/projet <nom>`

---

## Au quotidien : rester synchronisé

- **Au démarrage** : `/prime` et `/projet` récupèrent automatiquement les changements faits sur l'autre PC (`git pull`), quand il n'y a pas de modification locale en cours
- **En fin de session** : Claude commite après ton accord, puis tu pousses (`git -C <dossier du Jarvis> push`)
- **Ne pas travailler en même temps sur deux PC** sans avoir poussé d'un côté et tiré de l'autre : les fichiers de contexte (CONTEXT.md, HISTORY.md) entreraient en conflit

---

## Ce qui reste propre à chaque PC

| Élément | Où | Refait par |
|---------|----|-----------|
| Chemins des dépôts de code | `.env` du Jarvis | `/setup` |
| Enregistrement de Flock dans Claude Code | configuration de Claude Code du PC | `/setup` (après accord) |
| Accord pour le serveur `laravel-boost-noussato` | Claude Code, à l'ouverture de session | Toi, une fois |
| Clé SSH GitHub | `~/.ssh/` | Toi, une fois |

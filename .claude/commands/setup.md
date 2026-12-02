---
description: Configurer le Jarvis sur un nouveau PC (après le git clone) ou vérifier la configuration du PC actuel
---

# /setup

> Commande à lancer juste après avoir cloné le Jarvis sur un nouveau PC. Elle peut aussi être relancée à tout moment pour vérifier la configuration du PC.
> Documentation complète : `module-installs/nouveau-pc/README.md`.

---

## Mission

Vérifier, et compléter quand il le faut, tout ce qui est propre à ce PC. Avancer étape par étape, sans s'arrêter à la première erreur : chaque problème est noté pour le bilan final.

**Ce que la commande peut modifier :** le `.env` du Jarvis, et l'enregistrement de Flock dans Claude Code (après accord). **Rien d'autre** : aucun commit, aucun push, aucune modification dans les dépôts de code.

### Étape 1 : Synchronisation Git du Jarvis

Appliquer la procédure « Synchronisation Git du Jarvis » de `CLAUDE.md`. Si le dossier n'est pas un dépôt Git, ou si `origin` ne pointe pas vers `git@github.com:dehboris/jarvis.git`, le signaler et renvoyer vers l'étape 2 de la documentation.

### Étape 2 : Le `.env` et les chemins des dépôts

1. Si `.env` n'existe pas : le créer à partir de `.env.example`
2. Pour **chaque variable** de `.env.example` :
   - si elle manque dans `.env` ou si son chemin n'existe pas sur ce PC, **me demander le chemin** (en proposant la valeur de `.env.example` si ce dossier existe)
   - vérifier que le chemin contient bien le bon projet : `artisan` pour une variable `*_BACKEND_PATH`, `pubspec.yaml` pour une variable `*_MOBILE_PATH`, et dans tous les cas un dossier `.git`
   - si une variable d'environnement système du même nom existe, elle prime : le signaler, et vérifier son chemin à elle
3. Écrire les chemins avec des barres obliques (`/`), sans barre finale
4. Les variables présentes dans `.env` mais absentes de `.env.example` : les signaler (à ajouter au modèle ou à retirer)

### Étape 3 : PHP et Flock

Le PC peut être sous **Windows ou macOS** : détecter le système (`uname -s`, ou `$OS` sous Windows) et n'utiliser que des commandes qui marchent sur les deux. Appeler Flock par `flock`, qui est dans le PATH quand Flock est installé. Seulement s'il n'y est pas, essayer son emplacement par défaut :

| Système | Emplacement par défaut de Flock |
|---------|--------------------------------|
| Windows | `%APPDATA%\Flock\bin\flock.exe` |
| macOS | `~/Library/Application Support/Flock/bin/flock` |

S'il est trouvé là mais pas dans le PATH, le signaler : `php` et `flock` doivent être dans le PATH pour les serveurs MCP.

1. `php -v` : PHP doit être dans le PATH (normalement celui de Flock)
2. `flock mcp status` :
   - Flock absent : le signaler et renvoyer vers les prérequis de la documentation
   - Claude Code « Flock not registered » : **me demander l'accord**, puis lancer `flock mcp install --client claude-code`
3. `flock sites` : vérifier que chaque dépôt Laravel du `.env` est servi par Flock. Sinon, le signaler (lien possible plus tard, après accord, avec l'outil `link_site` du MCP Flock)

### Étape 4 : Serveurs MCP du Jarvis

Pour chaque serveur de `.mcp.json` qui passe par `.claude/mcp-laravel-boost.php`, tester qu'il démarre en lui envoyant une demande d'initialisation (commande valable sous Windows avec le Bash de Git et sous macOS ; le serveur s'arrête seul à la fin de l'entrée, pas besoin de `timeout`) :

```bash
printf '%s\n' '{"jsonrpc":"2.0","id":1,"method":"initialize","params":{"protocolVersion":"2025-06-18","capabilities":{},"clientInfo":{"name":"setup","version":"1"}}}' | php .claude/mcp-laravel-boost.php <VARIABLE>
```

La réponse doit contenir `"serverInfo"`. Sinon, afficher le message d'erreur du lanceur.

### Étape 5 : Bilan

Format court, en français, avec tutoiement et sans tirets longs :

```
**Configuration de ce PC : bilan**

✅ Prêt
- [éléments vérifiés]

⚠️ À faire
- [éléments manquants, avec la commande ou l'action précise]

**Prochaine étape**
- [Si Flock vient d'être enregistré ou si c'est une première installation : ouvrir une nouvelle session pour charger les serveurs MCP, accepter `laravel-boost-noussato`, puis lancer /prime]
```

---

## Règles

- Ne jamais écrire de chemin de dépôt en dur ailleurs que dans le `.env`
- Dans le bilan, donner les commandes à lancer au format du système détecté (PowerShell sous Windows, Terminal sous macOS)
- Ne jamais saisir d'identifiant, de mot de passe ou de jeton : si GitHub demande une authentification, renvoyer vers la clé SSH (prérequis de la documentation)
- Si un élément à vérifier n'est pas prévu ici (nouveau serveur MCP, nouveau projet), le vérifier par analogie et proposer de compléter cette commande et la documentation

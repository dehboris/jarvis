---
description: Démarrer une session de travail sur un projet précis (noussato, belehoun, azoxwe...)
argument-hint: <nom-du-projet>
---

# /projet

> Commande pour démarrer une session focalisée sur un projet, avec son contexte détaillé. `/prime` reste la commande générale.

Projet demandé : **$ARGUMENTS**

---

## Mission

### Étape 0 : Identifier le projet

- Le nom du projet est l'argument ci-dessus, en minuscules, sans accents (ex. `noussato`, `belehoun`, `azoxwe`, `dcolsay`, `creditinfo`)
- **Si aucun nom n'est fourni**, liste les projets disponibles (sous-dossiers de `context/import/` et de `workspace/`) et demande lequel charger. Ne va pas plus loin
- **Si le projet n'a pas de dossier `context/import/<nom>/`**, dis-le et propose de créer son fichier de suivi `context/import/<nom>/suivi-technique.md` sur le modèle de celui de Noussato. Applique la règle d'or : **demande la permission avant de créer le dossier**. En attendant, continue avec ce qui existe (CONTEXT.md, workspace)

### Étape 1 : Charger le contexte du projet

Avant tout, applique la procédure « Synchronisation Git du Jarvis » de `CLAUDE.md`, pour lire la dernière version faite sur l'autre PC. Mentionne le résultat en une ligne dans « État technique ».

Lis ensuite, dans cet ordre :
1. `CLAUDE.md` et la **section du projet** dans `context/CONTEXT.md` (objectifs, statut, stratégie)
2. Tous les fichiers de `context/import/<nom>/`, en commençant par `suivi-technique.md`
3. Les entrées de `context/HISTORY.md` qui concernent le projet (les 2 ou 3 plus récentes)
4. Les **décisions en attente** du projet : rubrique « Décisions stratégiques en attente » de sa section dans CONTEXT.md, et les points « En attente de validation » du fichier de suivi. Toutes doivent apparaître dans le point, avec leur date limite
5. La **liste** des documents de `workspace/<nom>/` (noms et dates seulement, sans les ouvrir)

### Étape 2 : Exécuter les vérifications de démarrage

Si le fichier de suivi contient une rubrique **« À vérifier au démarrage »**, exécute chaque vérification qu'elle décrit (état d'un dépôt Git, jalons de l'agenda, etc.).

- Ces vérifications sont **en lecture seule** : ne modifie rien, ne commite rien, ne pousse rien
- Si une vérification échoue (dossier introuvable, outil non connecté), signale-le en une ligne et continue

### Étape 3 : Présenter le point du projet

Format court, en français, avec tutoiement et sans tirets longs :

```
**[Nom du projet] : point du [date]**

**Prochaine échéance**
- [jalon le plus proche, avec le nombre de jours restants]

**Urgent**
- [2 à 4 tâches qui conditionnent la prochaine échéance]

**Décisions en attente**
- [sujets à trancher, avec leur date limite si elle existe]

**État technique**
- [résultat des vérifications : branche, commits non poussés, écarts...]

**Documents récents**
- [2 ou 3 derniers livrables de workspace/<nom>/]

Sur quoi veux-tu avancer ?
```

### Étape 4 : Attendre les instructions

Ne lance aucune action. Attends que je choisisse le sujet de la session.

---

## Règles

- Si une information du fichier de suivi contredit CONTEXT.md ou l'état réel constaté (Git, agenda), signale l'écart calmement
- Si une échéance est dépassée ou à moins de 3 jours, mets-la en évidence
- En fin de session de travail sur le projet, pense à proposer la mise à jour de `context/import/<nom>/suivi-technique.md` en plus de CONTEXT.md et HISTORY.md

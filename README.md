# Sections du menu — IANSEO

**Version 1.1.0**

Range les modules installés en **sections** dans le menu **Modules** d'IANSEO : chaque section a un trait et un
titre, en bas du menu (« Mes modules », « Outils », « FFTA », « Autre »…). Il ne modifie ni IANSEO ni les autres
modules, et n'enregistre rien en base.

Le dossier doit s'appeler **`ZZ_MES_MODULES`** : IANSEO lit les menus des modules par ordre alphabétique, et ce
module doit passer en dernier.

## Personnaliser le menu depuis IANSEO

**Modules → Sections du menu → Personnaliser le menu** (administrateur) :
- les modules présents dans le menu Modules sont **détectés** automatiquement, avec leur dossier ;
- **Sections** : titres et positions ; une ligne vide permet d'en ajouter une, un titre vidé la supprime ;
- **Modules du menu** : pour chaque module, sa section (ou « à sa place », en haut du menu) et son ordre ;
- **Dossiers installés** : tous les dossiers de `Modules/Custom/`, avec leur version et leur entrée dans le menu.

Ouvrez une compétition avant : certains modules (TDM, Greffe…) n'apparaissent dans le menu qu'avec une compétition.
Les modules déjà rangés mais absents en ce moment sont gardés.

Le choix est enregistré sur le serveur, dans `sections.local.json` : propre à ce serveur, jamais envoyé sur GitHub,
jamais remplacé par une mise à jour. **Revenir à la liste par défaut** supprime ce fichier.

## Liste par défaut (menu.php)

Tant que rien n'est enregistré depuis IANSEO, le menu suit la liste `$mesSections` en haut de [menu.php](menu.php),
commentée module par module. Un module y est désigné par sa **clé** de menu (`$ret['MODS']['TDM']` dans son menu.php
→ `'TDM'`) ou, s'il n'a pas de clé, par son **dossier** (`'dossier:aide'` → les lignes du menu qui ouvrent une page
de `Modules/Custom/aide/`).

## Installation

Dans le dossier `Modules/Custom` d'IANSEO (sous Docker : `docker exec -it <conteneur> bash` d'abord) :

```bash
wget https://github.com/CorentinA1/TriMenuModuleIanseo/archive/refs/heads/main.tar.gz
tar xzf main.tar.gz && mv TriMenuModuleIanseo-main ZZ_MES_MODULES && rm main.tar.gz
chown -R www-data:www-data ZZ_MES_MODULES
```

Le `chown` permet à IANSEO d'écrire dans le dossier (mises à jour, menu enregistré). Ne pas installer avec
`git clone` : la page de mise à jour refuse les dossiers gérés par Git.

## Mise à jour

**Modules → Sections du menu → Mise à jour du module** (administrateur) : « Vérifier les mises à jour », puis
« Mettre à jour ». Tous les fichiers sont téléchargés avant d'en remplacer un seul, depuis le **tag de la version**.
Le menu enregistré (`sections.local.json`) et la configuration (`module.json`, `module.local.php`) sont gardés.

**Dépôt privé** (facultatif) : si le dépôt redevient privé, GitHub demande un jeton. Créer un jeton *fine-grained*
(ce dépôt seulement, *Contents : Read-only*), copier `module.local.example.php` en `module.local.php` et y coller le
jeton. Ce fichier PHP ne se lit pas depuis un navigateur ; ne jamais mettre le jeton dans `module.json`, lisible à son
adresse web.

## Publier une nouvelle version

1. `version.json` : version, date, notes (la nouvelle version en tête : « 1.1.1 — … 1.1.0 — … ») ; `files` = tous les
   fichiers du module, sauf `module.json`, `module.local.php` et `sections.local.json`.
2. Commit, puis tag poussé : `git tag v1.1.1 && git push origin main v1.1.1`.
3. Sur chaque serveur : **Vérifier les mises à jour → Mettre à jour**.

## Désinstallation

Supprimer le dossier `ZZ_MES_MODULES` : le menu Modules reprend son ordre d'origine.

[Nouveautés de chaque version](docs/NOUVEAUTES.md)

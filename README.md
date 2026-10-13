# Sections du menu — IANSEO

**Version 1.0.0**

Range les modules installés en **sections** dans le menu **Modules** d'IANSEO : chaque section a un trait et un
titre, en bas du menu (« Mes modules », « Outils », « FFTA », « Autre »…). Il ne modifie ni IANSEO ni les autres
modules, et n'enregistre rien en base.

Le dossier doit s'appeler **`ZZ_MES_MODULES`** : IANSEO lit les menus des modules par ordre alphabétique, et ce
module doit passer en dernier.

## Choisir les sections

Tout se règle dans la liste `$mesSections` en haut de [menu.php](menu.php), commentée module par module :

```php
$mesSections = [
    'Mes modules' => ['TDM', 'Greffe', 'MENUSECTIONS'],
    'FFTA'        => ['SFA', 'TNM', 'POULES'],
    'Autre'       => ['dossier:aide'],
];
```

- un module se désigne par sa **clé** de menu (`$ret['MODS']['TDM']` dans son menu.php → `'TDM'`), ou par son
  **dossier** s'il n'a pas de clé (`'dossier:aide'` → les pages de `Modules/Custom/aide/`) ;
- un module absent est ignoré, une section vide n'apparaît pas, un module rangé nulle part reste en haut du menu.

La liste vient du dépôt : modifiez-la dans le dépôt, publiez, puis mettez à jour chaque serveur. Une modification
faite directement sur un serveur serait remplacée à la mise à jour suivante.

## Installation (ordinateur ou VPS)

1. Sur GitHub (connecté), télécharger le ZIP de la version (**Releases**, ou **Code → Download ZIP**).
2. Le décompresser dans `Modules/Custom/` et nommer le dossier `ZZ_MES_MODULES`
   (`…/Modules/Custom/ZZ_MES_MODULES/menu.php`).
3. Sous Linux, donner le dossier au serveur web pour les mises à jour :
   `sudo chown -R www-data:www-data ZZ_MES_MODULES`.
4. Renseigner le dépôt et le jeton (ci-dessous).

Ne pas installer avec `git clone` sur le serveur : la page de mise à jour refuse les dossiers gérés par Git
(utilisez alors `git pull`).

## Mise à jour depuis IANSEO (dépôt privé)

**Modules → Sections du menu → Mise à jour du module** (administrateur) : « Vérifier les mises à jour », puis
« Mettre à jour ». Tous les fichiers sont téléchargés avant d'en remplacer un seul, depuis le **tag de la version**
(`v1.0.1`…).

Le dépôt étant privé, GitHub demande un **jeton** :

1. **Dépôt** : déjà renseigné dans `module.json` (`https://github.com/CorentinA1/TriMenuModuleIanseo`).
2. **Jeton** : sur GitHub, *Settings → Developer settings → Personal access tokens → Fine-grained tokens →
   Generate new token* :
   - *Repository access* : **Only select repositories** → ce dépôt seulement ;
   - *Permissions → Repository permissions → Contents* : **Read-only** (rien d'autre) ;
   - une date d'expiration (à renouveler : la page de mise à jour signale un jeton refusé).
3. **Sur chaque serveur** : copier `module.local.example.php` en `module.local.php` et y coller le jeton.
   La page de mise à jour indique « Jeton GitHub : renseigné ».

`module.local.php` est un fichier PHP : le serveur web l'exécute sans rien afficher, le jeton ne peut donc pas être
lu depuis un navigateur. **Ne jamais mettre le jeton dans `module.json`**, qui se lit à son adresse web. Il n'est
jamais envoyé sur GitHub (`.gitignore`) ni remplacé par une mise à jour.

## Publier une nouvelle version

1. Dans `version.json` : la version, la date, les notes (la nouvelle version en tête : « 1.0.1 — … 1.0.0 — … ») ;
   `files` = tous les fichiers du module, sauf `module.json` et `module.local.php`.
2. Commit, puis tag `v1.0.1` poussé sur GitHub (`git tag v1.0.1 && git push origin main v1.0.1`).
3. Sur chaque serveur : **Vérifier les mises à jour → Mettre à jour**.

## Désinstallation

Supprimer le dossier `ZZ_MES_MODULES` : le menu Modules reprend son ordre d'origine.

[Nouveautés de chaque version](docs/NOUVEAUTES.md)

# Sections du menu — IANSEO

**Version 1.4.1**

Module IANSEO qui range les modules installés en **sections** dans le menu **Modules** : chaque section a un trait
et un titre, en bas du menu (« Mes modules », « Outils », « Autre »…). Les sections se choisissent depuis IANSEO,
les modules installés étant détectés automatiquement, et un bouton rend au menu sa disposition d'origine. Il ne
modifie ni IANSEO ni les autres modules, et n'enregistre rien en base.

> **Module indépendant, sans garantie ni SAV.** Il n'est pas développé par l'équipe IANSEO (ianseo.net). Voir
> [À lire avant d'utiliser le module](docs/AVERTISSEMENT.md) (licences).

## Installation rapide

Dans le dossier `Modules/Custom` d'IANSEO :

```bash
wget https://github.com/CorentinA1/TriMenuModuleIanseo/archive/refs/heads/main.tar.gz
tar xzf main.tar.gz && mv TriMenuModuleIanseo-main ZZ_MENUSECTIONS && rm main.tar.gz
```

Le dossier doit s'appeler **`ZZ_MENUSECTIONS`** (ancien nom `ZZ_MES_MODULES` toujours accepté). Puis : **Modules → Sections du menu → Personnaliser le menu**.

## Documentation

- **[Guide utilisateur (PDF)](docs/GUIDE-UTILISATEUR.pdf)** : le mode d'emploi illustré, à lire ou à imprimer ; aussi dans le module, lien « Mode d'emploi »
- [À lire avant d'utiliser le module](docs/AVERTISSEMENT.md) : module indépendant, licences
- [Installation, mise à jour et désinstallation](docs/INSTALLATION.md)
- [Utilisation](docs/UTILISATION.md) : personnaliser le menu, liste par défaut
- [Données](docs/DONNEES.md) : les fichiers que le module enregistre
- [Nouveautés de chaque version](docs/NOUVEAUTES.md)

## Licence

Licence non commerciale : voir [LICENSE](LICENSE). IANSEO a sa propre licence (FSL-1.1-ALv2), que son utilisation
avec ce module doit respecter : voir [Licences](docs/AVERTISSEMENT.md#licences).

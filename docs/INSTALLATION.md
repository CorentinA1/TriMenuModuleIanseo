# Installation, mise à jour et désinstallation

Il faut une installation IANSEO qui fonctionne. Lisez d'abord [À lire avant d'utiliser le module](AVERTISSEMENT.md) :
module indépendant d'IANSEO, sans garantie.

Le module doit se trouver dans `Modules/Custom/ZZ_MENUSECTIONS`. Le nom du dossier compte : IANSEO lit les menus des
modules par ordre alphabétique, et celui-ci doit passer **en dernier**, une fois que tous les autres ont rempli le menu.

**Ancien nom `ZZ_MES_MODULES`** (versions 1.0 à 1.2) : il reste accepté, le module fonctionne sous les deux noms
(il passe toujours en dernier). Pour renommer une installation existante : supprimer d'abord tout dossier
`ZZ_MENUSECTIONS` vide, puis renommer `ZZ_MES_MODULES` en `ZZ_MENUSECTIONS` (sous Linux :
`mv ZZ_MES_MODULES ZZ_MENUSECTIONS`). Les fichiers locaux (`sections.local.json`, `masques.local.json`…) suivent
le dossier. Ne jamais garder les deux dossiers : le menu serait rangé deux fois.
`Modules/Custom/` est le seul dossier que les mises à jour d'IANSEO ne réécrivent pas.

## Windows

1. Sur GitHub, **Code → Download ZIP**.
2. Le décompresser dans `C:\ianseo\htdocs\Modules\Custom\` et renommer le dossier `TriMenuModuleIanseo-main` en
   `ZZ_MENUSECTIONS`, ce qui donne `C:\ianseo\htdocs\Modules\Custom\ZZ_MENUSECTIONS\menu.php`.

## Linux (ligne de commande)

Adapter le chemin à votre installation (par exemple `/var/www/html/ianseo`). Si IANSEO tourne dans un conteneur
Docker, ouvrir d'abord un terminal dans le conteneur (`docker exec -it <conteneur> bash`).

```bash
cd /var/www/html/ianseo/Modules/Custom
wget https://github.com/CorentinA1/TriMenuModuleIanseo/archive/refs/heads/main.tar.gz
tar xzf main.tar.gz && mv TriMenuModuleIanseo-main ZZ_MENUSECTIONS && rm main.tar.gz
chown -R www-data:www-data ZZ_MENUSECTIONS   # pour les mises à jour et le menu enregistré depuis IANSEO
```

Si `wget` manque : `curl -L -o main.tar.gz <même adresse>`. Ne pas installer avec `git clone` : la page de mise à
jour refuse les dossiers gérés par Git (utilisez alors `git pull`).

## Premier lancement

Rien à créer : le menu Modules est rangé dès la page suivante, selon la liste par défaut de `menu.php`. Pour le
personnaliser : **Modules → Sections du menu → Personnaliser le menu** (voir [Utilisation](UTILISATION.md)).

## Mise à jour

**Pastille dans le menu** (administrateur) : quand une version plus récente est publiée, un point orange apparaît sur
le titre **Modules** et sur le nom du module, et une pastille orange **⬆** sur « Mise à jour du module » ; au survol, une
bulle donne la version installée et la version disponible. La vérification se fait en arrière-plan, sans ralentir les
pages, au plus une fois par jour (une heure après un échec) ; ouvrir la page de mise à jour vérifie tout de suite. Sans
Internet, pas de pastille : la dernière information connue est gardée. Quand la pastille est affichée, la page de
mise à jour montre d'office la version disponible, ses nouveautés et le bouton **Mettre à jour**.
Dépôt privé : la vérification utilise le jeton de `module.local.php`, comme la mise à jour.

**Depuis IANSEO :** **Modules → Sections du menu → Mise à jour du module**, réservé à l'administrateur.
1. **Vérifier les mises à jour** compare la version installée à celle de GitHub et affiche ses nouveautés.
2. **Mettre à jour** télécharge et remplace les fichiers du module, depuis le tag de la version. Tous les fichiers
   sont récupérés avant d'en remplacer un seul : en cas d'échec, rien n'est modifié.

Le serveur web doit pouvoir écrire dans le dossier (sous Linux : `chown www-data`, voir plus haut). Les fichiers
propres au serveur sont toujours gardés : le menu enregistré, l'état activé ou désactivé et la configuration (voir
[Données](DONNEES.md)).

**Dépôt privé** (cas particulier) : pour installer le module depuis une copie privée du dépôt, GitHub demande un
jeton. Créer un jeton *fine-grained* (ce dépôt seulement, *Contents : Read-only*), renseigner l'adresse du dépôt
dans `module.json`, copier `module.local.example.php` en `module.local.php` et y coller le jeton. Ce fichier PHP ne
se lit pas depuis un navigateur ; ne jamais mettre le jeton dans `module.json`, lisible à son adresse web.

## Désinstallation

Supprimer le dossier `ZZ_MENUSECTIONS` : le menu Modules reprend son ordre d'origine. Le module n'a rien enregistré
en base.

---

[← Retour au README](../README.md)

# Données

Le module **n'écrit rien dans la base de données** d'IANSEO. Il ne lit que le menu, tel que les modules le
construisent à chaque page.

Il garde seulement des fichiers dans son dossier, propres à chaque serveur. Ils ne sont **jamais envoyés sur GitHub**
(`.gitignore`) et **jamais remplacés par une mise à jour** :

| Fichier | Contenu | Écrit par |
|---|---|---|
| `sections.local.json` | Les sections choisies (titres, modules, ordre). Il remplace la liste par défaut de `menu.php`. | Page « Personnaliser le menu » ; supprimé par « Revenir à la liste par défaut » |
| `masques.local.json` | Les modules masqués (identifiants : clé de menu ou `dossier:…`). | Colonne « Masquer » de la page « Personnaliser le menu » ; supprimé quand plus aucun module n'est masqué |
| `disabled.local` | Présent quand le module est désactivé : le menu garde sa disposition d'origine. | Bouton « Désactiver » ; supprimé par « Réactiver » |
| `module.json` | D'où viennent les mises à jour (dépôt GitHub, branche). | Fourni avec le module |
| `module.local.php` | Facultatif : jeton GitHub, seulement pour une copie privée du dépôt. | À la main (voir [Installation](INSTALLATION.md)) |

`module.local.php` est un fichier PHP : le serveur web l'exécute sans rien afficher, son contenu ne se lit pas depuis
un navigateur.

---

[← Retour au README](../README.md)

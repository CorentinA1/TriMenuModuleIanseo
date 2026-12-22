# Nouveautés de chaque version

## Prochaine version (non publiée)

- **Nouvelle présentation**, assortie à l'interface d'IANSEO rev 127 : bandeau et boutons en dégradé, cartes à titre teinté,
  tableaux arrondis. Les pages et les boutons restent à la même place. Fonctionne aussi avec les IANSEO plus anciens.
- **Lisibilité avec la nouvelle interface d'IANSEO** (rev 127) : petits textes gris plus foncés, et fond des champs qui
  suit celui d'IANSEO, pour rester lisible si un mode sombre est activé.

## 1.4.1

- **Pastille de mise à jour orange**, moins alarmante que le rouge.
- **Bouton « Mettre à jour » affiché d'office** : quand la pastille est là, la page « Mise à jour du module » vérifie
  d'elle-même la version disponible à l'ouverture et montre ses nouveautés et le bouton, sans cliquer sur « Vérifier ».

## 1.4.0

- **Pastille « mise à jour disponible » dans le menu** (administrateur) : un point rouge sur le titre **Modules** et sur
  le nom du module, une pastille rouge **⬆** sur « Mise à jour du module », avec une bulle qui donne la version installée
  et la version disponible. Vérification en arrière-plan au plus une fois par jour (une heure après un échec), sans
  ralentir les pages ni les bloquer sans Internet ; la page de mise à jour vérifie toujours tout de suite.

## 1.3.3

- **Guide utilisateur illustré (PDF)** dans `docs/GUIDE-UTILISATEUR.pdf` : le menu en sections, la page « Personnaliser
  le menu » (état, sections, modules, masquer), revenir en arrière, questions fréquentes. Le lien **Mode d'emploi**, en
  haut de la page, l'ouvre directement (il menait au dépôt GitHub, privé).
- **Avertissement plus discret** : une ligne en pied de page (module indépendant ; en cas de problème, « Désactiver »
  ou supprimer le dossier) remplace les deux bandeaux du haut de la page.

## 1.3.2

- **Mise à jour du module sous Windows.** La mise à jour depuis IANSEO s'arrêtait sur « Écriture impossible :
  admin/update.php » : Windows refuse de remplacer la page en cours d'affichage. Le module écrit maintenant
  directement dans ce fichier. Pour passer à cette version depuis une version précédente sous Windows, une seule
  fois : remplacer les fichiers du module par ceux du dépôt, à la main ; les réglages `*.local.*` sont gardés.

## 1.3.1

- **Couleurs** : les pages « Personnaliser le menu » et « Mise à jour du module » suivent la palette et le mode sombre du
  module THEME d'IANSEO (variables de couleur d'IANSEO, plus aucune couleur fixe).

## 1.3.0

- **Masquer des modules** (page « Personnaliser le menu », colonne « Masquer ») : retire un ou plusieurs modules du
  menu Modules, sans les désinstaller ; ils reviennent en décochant la case. Ce module-ci ne peut pas être masqué.
- **Nouveau nom de dossier : `ZZ_MENUSECTIONS`** (l'ancien, `ZZ_MES_MODULES`, reste accepté : voir l'installation).
- Liste par défaut : ajout des modules Équipes (`EQUIPE`) et Aide au développement (`AIDEDEV`) dans « Mes modules ».

## 1.2.0

- **Désactiver / réactiver** (page « Personnaliser le menu », en haut) : désactiver rend au menu Modules la disposition
  d'origine d'IANSEO, sans rien supprimer ; réactiver remet les sections enregistrées.

## 1.1.2

- **Mise à jour du module** : la ligne « Jeton GitHub » n'apparaît plus quand aucun jeton n'est renseigné : il est
  inutile avec le dépôt public.

## 1.1.1

- **Documentation** organisée comme les autres modules : README court, détails dans `docs/` (avertissement et
  licences, installation, utilisation, données, nouveautés) ; licence non commerciale.
- **Personnaliser le menu** : encadrés « À lire avant d'utiliser le module » et « Mode d'emploi ».

## 1.1.0

- **Personnaliser le menu depuis IANSEO** (Modules → Sections du menu → Personnaliser le menu, administrateur) :
  - les modules du menu Modules sont **détectés** automatiquement, avec leur dossier ;
  - on choisit les **sections** (titre, position) et, pour chaque module, sa section et sa place ;
  - le choix est enregistré sur le serveur (`sections.local.json`), gardé par les mises à jour, et remplace la liste
    par défaut de `menu.php` ; un bouton y revient ;
  - la liste des **dossiers installés** dans `Modules/Custom/` (version, entrée dans le menu).

## 1.0.0

Première version :
- **Sections du menu Modules** : les modules sont rangés en sections (titre et trait), en bas du menu,
  selon la liste de `menu.php` ; un module se désigne par sa clé de menu ou par son dossier.
- **Mise à jour depuis IANSEO** (Modules → Sections du menu → Mise à jour du module), depuis un dépôt GitHub
  privé, avec un jeton gardé dans `module.local.php`.

---

[← Retour au README](../README.md)

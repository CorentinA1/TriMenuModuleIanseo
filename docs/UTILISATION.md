# Utilisation

> Version illustrée, à lire ou à imprimer : le [guide utilisateur (PDF)](GUIDE-UTILISATEUR.pdf), ouvert aussi par le
> lien **Mode d'emploi** du module.

## Personnaliser le menu depuis IANSEO

**Modules → Sections du menu → Personnaliser le menu** (administrateur).

> **Ouvrez une compétition avant :** certains modules n'apparaissent dans le menu qu'avec une compétition ouverte,
> et la page ne détecte que ce qui est dans le menu. Les modules déjà rangés mais absents en ce moment sont gardés.

## Désactiver et réactiver

En haut de la page, **État du module** :
- **Désactiver (menu d'origine)** : le menu Modules reprend la disposition d'origine d'IANSEO dès la page suivante.
  Rien n'est supprimé : les sections enregistrées sont gardées. Seule l'entrée « Sections du menu » reste, en fin de
  menu, pour pouvoir réactiver.
- **Réactiver le module** : le menu est de nouveau rangé en sections, comme avant.

## Masquer des modules

Dans le tableau **Modules du menu**, la colonne **Masquer** retire un module du menu Modules, pour tous les
utilisateurs, dès la page suivante (bouton **Enregistrer le menu**). Il n'est **pas désinstallé** : ses pages restent
accessibles par leur adresse, et il revient dès qu'on décoche la case. On peut en masquer plusieurs.

- Ce module-ci (« Sections du menu ») ne peut pas être masqué : sans lui, plus moyen de revenir sur le choix.
- Un module qui affiche quelque chose en dehors du menu (la barre du TDM sur toutes les pages, par exemple) continue
  de le faire : seul son entrée de menu disparaît.
- **Désactiver** le module (plus haut) rend aussi les modules masqués : le menu reprend sa disposition d'origine.
- Le choix est gardé sur le serveur (`masques.local.json`), et par les mises à jour.

## Les sections

La page a trois parties :

1. **Sections** : le titre et la position de chaque section. Les sections s'affichent en bas du menu, par position
   croissante. Les lignes vides servent à en ajouter une ; vider un titre supprime la section.
2. **Modules du menu** : les modules présents dans le menu Modules, **détectés automatiquement**. Pour chacun :
   - son nom tel qu'affiché, son dossier dans `Modules/Custom/`, et la façon dont il est désigné (sa clé de menu,
     ou `dossier:…` s'il n'a pas de clé) ;
   - sa **section**, ou « à sa place » : il reste alors en haut du menu, là où IANSEO le met ;
   - son **ordre** dans la section (croissant).
3. **Dossiers installés dans Modules/Custom** : tous les dossiers, leur version et ce qu'ils mettent dans le menu.
   Un dossier sans entrée (bibliothèque partagée, pages sans menu) est signalé.

**Enregistrer le menu** applique le choix dès la page suivante. Une section dont aucun module n'est affiché
n'apparaît pas. **Revenir à la liste par défaut** reprend la liste de `menu.php`.

Le choix est propre à chaque serveur IANSEO : deux installations peuvent avoir des menus différents.

## Liste par défaut (menu.php)

Tant que rien n'est enregistré depuis IANSEO, le menu suit la liste `$mesSections` en haut de `menu.php`,
commentée pas à pas :

```php
$mesSections = [
    'Mes modules' => ['TDM', 'Greffe', 'EQUIPE', 'AIDEDEV', 'MENUSECTIONS'],
    'Autre'       => ['dossier:aide'],
];
```

- **par sa clé** : la clé du sous-menu que le module crée dans son `menu.php` (`$ret['MODS']['TDM']` → `'TDM'`) ;
- **par son dossier**, s'il n'a pas de clé (simple ligne dans le menu) : `'dossier:aide'` prend les lignes du menu
  qui ouvrent une page de `Modules/Custom/aide/`.

Cette liste vient du dépôt et est remplacée à chaque mise à jour : pour un menu propre à un serveur, utilisez la page
« Personnaliser le menu ».

## Droits d'accès

Les pages **Personnaliser le menu** et **Mise à jour du module** sont réservées à l'administrateur : droit IANSEO
AclRoot en écriture et, si un module de comptes est actif, la vue « administrateur serveur ». Le rangement du menu
s'applique à tous les utilisateurs.

---

[← Retour au README](../README.md)

# Sections du menu — documentation de développement

> Fichier du dépôt de développement : absent de `files[]` (version.json), donc jamais installé par la mise à jour
> depuis IANSEO.

## Politique de versions

Numéro `MAJEUR.MINEUR.CORRECTIF` : versionnage sémantique, appliqué avec discernement (règle décidée le 20/10/2026,
commune à tous les modules : Greffe, TDM, Équipes, Aide au développement, Sections du menu).

| Niveau | Quand | Exemples |
|---|---|---|
| **MAJEUR** (`2.0.0`) | Le changement oblige l'utilisateur à agir, ou casse l'existant. | Migration de données non automatique, sauvegardes incompatibles, nouvelle version d'IANSEO obligatoire, fonctionnement profondément revu. |
| **MINEUR** (`1.4.0`) | Une évolution **notable**, sans rien casser. | Nouvelle page ou nouvel outil, nouvelle notion dans les données (nouveau critère, nouvelle colonne en base), plusieurs évolutions regroupées. |
| **CORRECTIF** (`1.3.1`) | Tout le reste. | Correction de bug ; **petit ajout dans une page existante** (un bouton, une option, un export, un filtre) ; textes, couleurs, documentation. |

- Quand un niveau monte, ceux de droite repassent à 0 (`1.3.2` → `1.4.0` → `2.0.0`).
- `0.x.y` : phase de test, tout peut encore changer ; la `1.0.0` marque une version stable, utilisable en compétition.
- En cas de doute entre MINEUR et CORRECTIF : CORRECTIF, ou demander à l'utilisateur.
- Le numéro se choisit **avant** de modifier `version.json`, le README et `docs/NOUVEAUTES.md`. Un numéro publié (tag)
  ne se réutilise jamais : une erreur se corrige par la version suivante.
- Exemple : la liste papier du greffe (un bouton dans la page Paiements) est un CORRECTIF, Greffe 1.3.1, et non une 1.4.0.

## Mise à jour sous Windows (1.3.2, 20/10/2026)

- Sous Windows, PHP garde ouverte la page en cours (`admin/update.php`) et `rename()` par-dessus un fichier ouvert
  échoue (« Accès refusé », code 5) ; Linux l'accepte. La mise à jour s'arrêtait donc sur ce fichier, après les
  précédents, et `version.json` (écrit en dernier) restait à l'ancienne version. Correctif dans `lib/update.php` :
  si le renommage échoue, écriture directe dans le fichier (autorisée par Windows). Vérifié sous l'Apache du dev.
- Les tests de mise à jour réelle en ligne de commande ne voient pas ce cas (la page n'est pas ouverte) : tester
  aussi depuis la page d'IANSEO sous Windows.
- Une installation Windows antérieure exécute l'ancien code : pour elle, passage manuel une fois (remplacer les fichiers du module par ceux du dépôt, à la main ; les réglages `*.local.*` sont gardés).

## Guide utilisateur (PDF) et pied de page (1.3.3, 23/10/2026)

- Règle commune aux modules de l'utilisateur : avertissement en **pied de page** discret sur chaque page (plus de
  bandeau en tête), lien **« Mode d'emploi »** dans l'en-tête, qui ouvre `docs/GUIDE-UTILISATEUR.pdf` (livré, dans `files[]`).
- Guide : source `dev/guide/guide.html` (A4, mise en page commune : couverture, sommaire, chapitres, figures légendées,
  encadrés, étapes numérotées, questions fréquentes ; version de la couverture = `version.json`), captures dans
  `docs/img/` **sur une compétition fictive uniquement**, échelle 2. `node dev/guide/build.mjs` produit le PDF (Chrome
  headless, `Page.printToPDF`, pied « titre · page n / N »). Relire chaque page avant de publier.
- 1.3.3 commitée et taguée le 23/10/2026 (dépôt privé, pas de dépôt public) ; mise à jour réelle 1.3.2 → 1.3.3 avec le
  jeton (PDF identique) : OK.

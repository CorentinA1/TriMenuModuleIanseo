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

## Pastille « mise à jour disponible » (1.4.0, 23/10/2026)

- `menu.php` (inclus par IANSEO sur **chaque page**) ne contacte **jamais** GitHub : sans Internet, chaque page
  attendrait la fin du délai. Il lit seulement l'état gardé dans le dossier temporaire du serveur
  (`sys_get_temp_dir()/ianseo-maj-<md5 du dossier réel du module>.json`, toujours accessible en écriture, même sous
  Docker) et `version.json` ; version plus récente → point sur le titre du sous-menu et sur `$ret['MODS'][0]`
  (« Modules », un seul point pour tous les modules : repère `maj-dot`), pastille ⬆ sur « Mise à jour du module »,
  bulle `title`. Administrateur seulement (même condition que l'entrée).
- Vérification due (fichier absent ou `next` dépassé) : `menu.php` ajoute à l'entrée une image invisible vers
  `admin/update-check.php`, qui relâche la session (`session_write_close`, sinon les pages suivantes attendraient la
  fin du délai), marque « en cours » (10 min, une seule vérification à la fois) puis appelle `zzm_upd_notify_refresh()`.
  Délais : 24 h après une vérification réussie, 1 h après un échec ; la page de mise à jour enregistre aussi son
  résultat (`zzm_upd_check()` → `zzm_upd_notify_save()`). Une fois le module à jour, la pastille disparaît seule.
- Le module ZZ (Sections du menu) retire les `span.maj-dot` des libellés qu'il affiche (`zzm_sec_entry_label`).
- Essai sur le serveur de dev : `dev/notify-test.php?latest=9.9.9` (version « disponible »), `?latest=none` (hors
  ligne), `?clear=1` (effacer) ; administrateur, jamais publié.
- 1.4.0 commitée et taguée le 23/10/2026 (pastille) ; mise à jour réelle 1.3.3 → 1.4.0 avec le jeton : OK.

## Pastille orange, bouton affiché d'office (1.4.1, 23/10/2026)

- Couleur : `--text-warning` mêlée à `--text-danger` (orange), repli `#f08c00` pour les navigateurs sans `color-mix`.
- `zzm_upd_notify_pending($dir)` : version plus récente gardée par la dernière vérification, ou null (aucun accès
  réseau). Sur la page de mise à jour (GET), si elle renvoie une version, `zzm_upd_check()` est lancé tout de suite :
  la carte « Installer la version X » apparaît sans clic sur « Vérifier ». Sans pastille, la page ne contacte pas
  GitHub ; hors ligne, l'erreur habituelle s'affiche et « Vérifier » reste disponible.
## Présentation rev 127 (1.4.2, 22/12/2026)

Style assorti à IANSEO rev 127, sans changement de fonction. Captures du guide : `node dev/guide/shots.mjs CODE=ToId …` (vues dans `dev/guide/shots.list.mjs`), puis `build.mjs`.
`GUIDE_MASQUER` (noms séparés par des virgules) retire des captures les modules non publiés, sans rien enregistrer.

<?php
/**
 * ZZ_MENUSECTIONS/menu.php — range les modules en sections dans le menu « Modules » d'IANSEO,
 * et masque les modules choisis.
 *
 * ═══ COMMENT IANSEO CONSTRUIT LE MENU « MODULES » ═══════════════════════════════════
 *
 * Dans Common/Menu.php, IANSEO prépare un tableau $ret['MODS'] (le menu « Modules »),
 * puis inclut un par un les fichiers menu.php des modules, dans cet ordre :
 *   1. Modules/{dossier}/menu.php          (modules livrés avec IANSEO, et Modules/Custom/menu.php)
 *   2. Modules/Sets/{dossier}/menu.php     (réglages par pays)
 *   3. Modules/Custom/{dossier}/menu.php   (modules ajoutés), PAR ORDRE ALPHABÉTIQUE du dossier
 * Chaque menu.php ajoute ses entrées dans $ret['MODS'] ; l'ordre d'ajout = l'ordre d'affichage.
 *
 * Une entrée de $ret['MODS'] peut être :
 *   - une ligne simple, ajoutée sans nom :      $ret['MODS'][] = 'Libellé|adresse';
 *   - un trait de séparation :                   $ret['MODS'][] = MENU_DIVIDER;
 *   - un sous-menu, rangé sous une CLÉ (un nom) : $ret['MODS']['TDM'] = ['Titre', 'Libellé|adresse', …];
 *   - la toute première case ($ret['MODS'][0]) est le titre du menu, « Modules » : on n'y touche pas.
 *
 * ═══ CE QUE FAIT CE FICHIER ═════════════════════════════════════════════════════════
 *
 * Le dossier s'appelle « ZZ_… » pour être inclus EN DERNIER (ordre alphabétique) : à ce
 * moment, tous les autres modules ont déjà ajouté leurs entrées. Ce fichier :
 *   0. retire du menu les modules masqués (page « Personnaliser le menu ») ;
 *   1. retire du menu les entrées de chaque section ;
 *   2. les remet à la fin du menu, section par section, chacune après un trait et son titre ;
 *   3. supprime les traits en double laissés par les entrées déplacées.
 * Il ne modifie ni IANSEO ni aucun autre module. Les mises à jour d'IANSEO ne touchent pas
 * Modules/Custom/, donc il reste en place. Pour revenir au menu d'origine : supprimer ce dossier.
 */

// ═══ 1. LES SECTIONS PAR DÉFAUT ══════════════════════════════════════════════════════
//
// Depuis la version 1.1.0, les sections se choisissent dans IANSEO : Modules → Sections du menu
// → Personnaliser le menu. Ce choix est enregistré dans sections.local.json (propre à ce serveur)
// et REMPLACE la liste ci-dessous, qui ne sert que tant que rien n'a été enregistré (partie 1 ter).
//
// Une ligne par section :  'Titre affiché' => [modules de la section, dans l'ordre voulu],
// Les sections s'affichent dans l'ordre des lignes. Un module se désigne de deux façons :
//
//   - par sa CLÉ, quand son menu.php crée un sous-menu : chercher dans le menu.php du module
//     la ligne $ret['MODS']['XXX'] et reprendre 'XXX' (majuscules et minuscules comptent) ;
//
//   - par son DOSSIER, quand le module n'a pas de clé (simple ligne dans le menu) :
//     'dossier:nom' prend toutes les entrées du menu qui ouvrent une page de
//     Modules/Custom/nom/ (le nom du dossier, majuscules et minuscules indifférentes).
//
// Un module absent du menu (pas de compétition ouverte, pas les droits, module désinstallé)
// est simplement ignoré ; une section dont aucun module n'est affiché n'apparaît pas.
// Un module qui n'est dans aucune section reste à sa place d'origine, en haut du menu.
$mesSections = [

    // Mes modules (dépôts GitHub CorentinA1) :
    //   TDM          = Trophée des Mixtes           → Modules/Custom/TDM/menu.php        ($ret['MODS']['TDM'])
    //   Greffe       = Greffe, frais d'inscription  → Modules/Custom/ENGAGEMENT/menu.php ($ret['MODS']['Greffe'])
    //   EQUIPE       = Équipes (assistant)          → Modules/Custom/EQUIPE/menu.php     ($ret['MODS']['EQUIPE'])
    //   AIDEDEV      = Aide au développement        → Modules/Custom/AIDEDEV/menu.php    ($ret['MODS']['AIDEDEV'])
    //   MENUSECTIONS = ce module-ci (sa page de mise à jour) → plus bas, partie 1 bis
    'Mes modules' => ['TDM', 'Greffe', 'EQUIPE', 'AIDEDEV', 'MENUSECTIONS'],

    // Outils :
    //   EXPORTLISTE = Export liste            → Modules/Custom/EXPORT_LISTE/menu.php
    //   Tools       = Outils (impression)     → Modules/Custom/Prints/menu.php
    'Outils' => ['EXPORTLISTE', 'Tools'],

    // FFTA :
    //   SFA                = Synchro FFTA (utilise la bibliothèque Modules/Custom/_shared/,
    //                        qui n'a pas d'entrée de menu à elle)  → Modules/Custom/SYNCHRO_FFTA/menu.php
    //   TNM                = Trophée National des Mixtes           → Modules/Custom/TNM/menu.php
    //   POULES             = Poules — Enjeux & classement live     → Modules/Custom/POULES/menu.php
    //   SCORECARD_SPLITTER = Scorecards by club or archer          → Modules/Custom/SCORECARD_SPLITTER/menu.php
    //   GUIDE              = Interactive Guide                     → Modules/Custom/GUIDE/menu.php
    //   THEME              = Theme (couleurs, mode sombre)         → Modules/Custom/THEME/menu.php
    'FFTA' => ['SFA', 'TNM', 'POULES', 'SCORECARD_SPLITTER', 'GUIDE', 'THEME'],

    // Autre :
    //   dossier:aide = « Aide Concours ». Ce n'est pas un sous-menu mais une simple ligne, ajoutée
    //   par Modules/Custom/menu.php (sans clé) : on la reconnaît à son adresse, Modules/Custom/aide/.
    'Autre' => ['dossier:aide'],
];

// ═══ 1 bis. L'ENTRÉE DE CE MODULE : « Sections du menu › Mise à jour du module » ═════════
//
// Réservée à l'administrateur, comme dans TDM et Greffe : droit AclRoot en écriture et, si un
// module de comptes (AUTH) est actif, la vue « administrateur serveur » (AUTH_ROOT).
// Elle est créée ici, sous la clé 'MENUSECTIONS', puis rangée comme les autres par la partie 3
// (dans la section « Mes modules » ci-dessus).
if (subFeatureAcl($acl, AclRoot, '') >= AclReadWrite
    && (empty($_SESSION['AUTH_User']) || !empty($_SESSION['AUTH_ROOT']))) {
    // Pastille « mise à jour disponible » : lit seulement l'état gardé par la dernière
    // vérification (lib/update.php, zzm_upd_notify_*), jamais GitHub. Délai écoulé :
    // une image invisible lance la vérification en arrière-plan (admin/update-check.php).
    $zzMaj = '';
    $zzDot = '';
    $zzReal = realpath(__DIR__);
    $zzState = @json_decode((string) @file_get_contents(sys_get_temp_dir() . '/ianseo-maj-' . md5($zzReal !== false ? $zzReal : __DIR__) . '.json'), true);
    $zzLocal = @json_decode((string) @file_get_contents(__DIR__ . '/version.json'), true);
    $zzHave = is_array($zzLocal) ? (string) ($zzLocal['version'] ?? '') : '';
    $zzLatest = is_array($zzState) ? (string) ($zzState['latest'] ?? '') : '';
    if ($zzHave !== '' && preg_match('/^\d+\.\d+\.\d+$/', $zzLatest) && version_compare($zzLatest, $zzHave, '>')) {
        $zzTip = htmlspecialchars('Mise à jour disponible : ' . $zzHave . ' → ' . $zzLatest, ENT_QUOTES, 'UTF-8');
        $zzMaj = '<span class="maj-dot" title="' . $zzTip . '" style="display:inline-block;min-width:15px;height:15px;line-height:15px;padding:0 3px;border-radius:8px;'
            . 'background:#f08c00;background:color-mix(in srgb,var(--text-warning,#ffc107) 60%,var(--text-danger,#dc3545));color:#fff;font-size:10px;font-weight:bold;text-align:center;margin-left:6px;vertical-align:middle">⬆</span>';
        $zzDot = '<span class="maj-dot" title="' . $zzTip . '" style="display:inline-block;width:8px;height:8px;border-radius:50%;'
            . 'background:#f08c00;background:color-mix(in srgb,var(--text-warning,#ffc107) 60%,var(--text-danger,#dc3545));margin-left:5px;vertical-align:middle"></span>';
        // Titre « Modules » de la barre : un seul point, quel que soit le nombre de modules concernés.
        if (isset($ret['MODS'][0]) && strpos($ret['MODS'][0], 'maj-dot') === false) {
            $ret['MODS'][0] .= '<span class="maj-dot" title="Mise à jour disponible pour un module" style="display:inline-block;width:8px;height:8px;border-radius:50%;'
                . 'background:#f08c00;background:color-mix(in srgb,var(--text-warning,#ffc107) 60%,var(--text-danger,#dc3545));margin-left:4px;vertical-align:super"></span>';
        }
    }
    if (!is_array($zzState) || time() >= (int) ($zzState['next'] ?? 0)) {
        $zzMaj .= '<img src="' . $CFG->ROOT_DIR . 'Modules/Custom/' . basename(__DIR__) . '/admin/update-check.php" alt="" width="1" height="1" style="position:absolute;opacity:0">';
    }
    $ret['MODS']['MENUSECTIONS'] = [
        'Sections du menu' . $zzDot,
        'Personnaliser le menu|' . $CFG->ROOT_DIR . 'Modules/Custom/' . basename(__DIR__) . '/admin/sections.php',
        'Mise à jour du module' . $zzMaj . '|' . $CFG->ROOT_DIR . 'Modules/Custom/' . basename(__DIR__) . '/admin/update.php',
    ];
}

// ═══ 1 ter. LES SECTIONS CHOISIES DANS IANSEO ════════════════════════════════════════
//
// lib/sections.php lit sections.local.json, écrit par la page « Personnaliser le menu ».
// S'il existe, il remplace la liste par défaut de la partie 1.
//
// La page « Personnaliser le menu » a besoin du menu tel que les modules l'ont rempli, AVANT
// rangement, pour détecter les modules installés : elle met alors $GLOBALS['ZZM_MENU_BRUT']
// à true, et ce fichier s'arrête ici (l'entrée « Sections du menu » ci-dessus est déjà ajoutée).
require_once __DIR__ . '/lib/sections.php';
if (!empty($GLOBALS['ZZM_MENU_BRUT'])) {
    $GLOBALS['ZZM_SECTIONS_DEFAUT'] = $mesSections;   // la page affiche aussi la liste par défaut
    return;
}

// Module DÉSACTIVÉ (bouton « Désactiver » de la page « Personnaliser le menu », fichier disabled.local) :
// on s'arrête ici, sans rien déplacer. IANSEO affiche le menu Modules dans sa disposition d'origine ;
// seule l'entrée « Sections du menu » (partie 1 bis) reste, en fin de menu, pour pouvoir réactiver.
if (zzm_sec_disabled()) return;

$mesChoix = zzm_sec_load();
if ($mesChoix !== null) $mesSections = $mesChoix;

// ═══ 2. FONCTION UTILE ═════════════════════════════════════════════════════════════
//
// L'entrée $entree ouvre-t-elle une page du dossier Modules/Custom/$dossier/ ?
// Une ligne simple est un texte « Libellé|adresse » : on cherche le dossier dans l'adresse.
// Un sous-menu est un tableau de lignes : on regarde chacune (la fonction s'appelle
// elle-même, d'où le « use (&$mesDansDossier) »).
// Toutes les variables commencent par « $mes » : ce fichier s'exécute au milieu du code
// d'IANSEO, et des noms trop simples ($i, $titre…) pourraient en écraser d'autres.
$mesDansDossier = function ($entree, $dossier) use (&$mesDansDossier) {
    if (is_array($entree)) {
        foreach ($entree as $e) if ($mesDansDossier($e, $dossier)) return true;
        return false;
    }
    return is_string($entree) && stripos($entree, '/Modules/Custom/' . $dossier . '/') !== false;
};

// ═══ 2 bis. MODULES MASQUÉS ════════════════════════════════════════════════════════
//
// Choisis dans « Personnaliser le menu » (fichier masques.local.json, lib/sections.php) : leurs entrées
// sont retirées du menu, avant le rangement. Le module reste installé, ses pages restent accessibles
// par leur adresse. Ce module-ci n'est jamais masqué (zzm_sec_hidden_load() l'écarte).
foreach (zzm_sec_hidden_load() as $mesCle) {
    if (strpos($mesCle, 'dossier:') === 0) {
        $mesDossier = substr($mesCle, strlen('dossier:'));
        foreach ($ret['MODS'] as $k => $e) {
            if (is_int($k) && $k !== 0 && $mesDansDossier($e, $mesDossier)) unset($ret['MODS'][$k]);
        }
    } else {
        unset($ret['MODS'][$mesCle]);
    }
}


// ═══ 3. DÉPLACEMENT DES MODULES, SECTION PAR SECTION ═══════════════════════════════
foreach ($mesSections as $mesTitre => $mesCles) {

    // 3a. On retire du menu les entrées de la section, en les gardant de côté dans $mesTrouves
    //     sous la forme [clé d'origine, entrée] (la clé est un nom, ou un numéro pour une ligne simple).
    $mesTrouves = [];
    foreach ($mesCles as $mesCle) {
        if (strpos($mesCle, 'dossier:') === 0) {
            // Module désigné par son dossier : on parcourt les lignes SANS clé du menu (les sous-menus
            // ont une clé et se désignent par elle ; la case 0 est le titre « Modules ») et on prend
            // chaque ligne qui ouvre une page de ce dossier.
            $mesDossier = substr($mesCle, strlen('dossier:'));
            foreach ($ret['MODS'] as $k => $e) {
                if (is_int($k) && $k !== 0 && $mesDansDossier($e, $mesDossier)) {
                    $mesTrouves[] = [$k, $e];
                    unset($ret['MODS'][$k]);
                }
            }
        } elseif (isset($ret['MODS'][$mesCle])) {
            // Module désigné par sa clé : on prend son sous-menu entier.
            $mesTrouves[] = [$mesCle, $ret['MODS'][$mesCle]];
            unset($ret['MODS'][$mesCle]);
        }
    }

    // 3b. Rien à afficher (aucun module de la section dans le menu) : pas de section.
    if (!$mesTrouves) continue;

    // 3c. On remet les entrées à la fin du menu : un trait, le titre de la section, puis les modules.
    //     Le titre n'a pas d'adresse (pas de « | ») : IANSEO en fait un lien vers « #url », qui ne
    //     mène nulle part ; le style l'affiche en gras, un peu pâle, sans curseur de lien.
    //     Il est échappé (htmlspecialchars) : il peut venir de la page « Personnaliser le menu ».
    $ret['MODS'][] = MENU_DIVIDER;
    $ret['MODS'][] = '<span style="font-weight:bold;opacity:.75;cursor:default">' . htmlspecialchars((string) $mesTitre, ENT_QUOTES, 'UTF-8') . '</span>';
    foreach ($mesTrouves as [$k, $e]) {
        // Un sous-menu reprend sa clé (d'autres modules peuvent s'en servir) ; une ligne simple
        // reçoit un nouveau numéro, en fin de menu.
        if (is_int($k)) $ret['MODS'][] = $e; else $ret['MODS'][$k] = $e;
    }
}

// ═══ 4. NETTOYAGE DES TRAITS ═══════════════════════════════════════════════════════
//
// Un module déplacé laisse parfois son trait de séparation derrière lui (ex. Modules/Custom/menu.php
// ajoute un trait juste avant « Aide Concours »). On reconstruit le menu en sautant :
//   - un trait qui suit directement un autre trait ;
//   - les traits restés tout à la fin.
$mesListe = [];
foreach ($ret['MODS'] as $k => $e) {
    if ($e === MENU_DIVIDER && $mesListe && end($mesListe)[1] === MENU_DIVIDER) continue;
    $mesListe[] = [$k, $e];
}
while ($mesListe && end($mesListe)[1] === MENU_DIVIDER) array_pop($mesListe);
$ret['MODS'] = [];
foreach ($mesListe as [$k, $e]) {
    // Les lignes simples sont renumérotées dans l'ordre (la case 0, le titre « Modules », reste la première).
    if (is_int($k)) $ret['MODS'][] = $e; else $ret['MODS'][$k] = $e;
}

// ═══ 5. MÉNAGE ═════════════════════════════════════════════════════════════════════
// On efface nos variables pour ne rien laisser dans le code d'IANSEO qui nous a inclus.
unset($mesSections, $mesChoix, $mesDansDossier, $mesTitre, $mesCles, $mesTrouves, $mesCle, $mesDossier, $mesListe, $k, $e);
<?php
/**
 * lib/sections.php — sections du menu Modules : lecture, enregistrement, détection des modules.
 *
 * Utilisé par menu.php (à chaque page d'IANSEO) et par admin/sections.php (la page
 * « Personnaliser le menu »). Fonctions sans affichage.
 *
 * Les sections choisies depuis IANSEO sont rangées dans sections.local.json, dans le
 * dossier du module : fichier LOCAL (propre à ce serveur), jamais dans le dépôt ni
 * dans files[], jamais remplacé par une mise à jour. Tant qu'il n'existe pas, menu.php
 * utilise sa propre liste ($mesSections).
 *
 * Format :  [ {"titre": "Mes modules", "modules": ["TDM", "Greffe", "dossier:aide"]}, … ]
 * Un module est désigné par sa clé de menu ($ret['MODS']['TDM'] → "TDM") ou, s'il n'a
 * pas de clé, par son dossier ("dossier:aide" → les pages de Modules/Custom/aide/).
 */

/** Fichier des sections choisies depuis IANSEO. */
function zzm_sec_file()
{
    return dirname(__DIR__) . '/sections.local.json';
}

/** Identifiant de module accepté : clé de menu, ou « dossier:nom ». */
function zzm_sec_valid_id($id)
{
    return is_string($id) && preg_match('/^(dossier:)?[A-Za-z0-9_.-]{1,60}$/', $id);
}

/**
 * Sections enregistrées depuis IANSEO, ou null s'il n'y en a pas (ou fichier illisible).
 *
 * @return array|null ['Titre' => [ids…], …] dans l'ordre d'affichage.
 */
function zzm_sec_load()
{
    $f = zzm_sec_file();
    if (!is_file($f)) return null;
    $d = json_decode((string) @file_get_contents($f), true);
    if (!is_array($d)) return null;
    $out = [];
    foreach ($d as $s) {
        $titre = trim((string) ($s['titre'] ?? ''));
        if ($titre === '' || isset($out[$titre])) continue;
        $out[$titre] = array_values(array_filter((array) ($s['modules'] ?? []), 'zzm_sec_valid_id'));
    }
    return $out;
}

/**
 * Enregistre les sections (même format que zzm_sec_load()).
 *
 * @return bool false si le fichier ne peut pas être écrit (droits du dossier).
 */
function zzm_sec_save(array $sections)
{
    $d = [];
    foreach ($sections as $titre => $ids) {
        $d[] = ['titre' => (string) $titre, 'modules' => array_values(array_filter($ids, 'zzm_sec_valid_id'))];
    }
    $json = json_encode($d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
    $f = zzm_sec_file();
    $tmp = $f . '.tmp-' . bin2hex(random_bytes(4));
    if (@file_put_contents($tmp, $json) === false || !@rename($tmp, $f)) {
        @unlink($tmp);
        return false;
    }
    return true;
}

/**
 * Module désactivé ? Le drapeau est le fichier disabled.local (LOCAL, comme sections.local.json) :
 * tant qu'il existe, menu.php ne range plus le menu (disposition d'origine d'IANSEO). Les sections
 * enregistrées sont gardées et reviennent à la réactivation.
 */
function zzm_sec_disabled()
{
    return is_file(dirname(__DIR__) . '/disabled.local');
}

/**
 * Désactive (true) ou réactive (false) le rangement du menu.
 *
 * @return bool false si le fichier drapeau ne peut pas être écrit ou supprimé (droits du dossier).
 */
function zzm_sec_set_disabled($off)
{
    $f = dirname(__DIR__) . '/disabled.local';
    if (!$off) return !is_file($f) || @unlink($f);
    return is_file($f) || @file_put_contents($f, "Rangement du menu désactivé depuis IANSEO (Sections du menu).\n") !== false;
}

// ── Modules masqués ──────────────────────────────────────────────────────────────────────
// Fichier LOCAL masques.local.json (comme sections.local.json) : liste d'identifiants
// (clé de menu ou « dossier:nom ») dont les entrées sont retirées du menu Modules. Le module
// reste installé et ses pages restent accessibles par leur adresse : seul le menu change.
// Ce module-ci (clé MENUSECTIONS, ou son propre dossier) ne peut jamais être masqué : sans lui,
// plus moyen de revenir sur le choix.

/** Fichier des modules masqués. */
function zzm_sec_hidden_file()
{
    return dirname(__DIR__) . '/masques.local.json';
}

/** Identifiant de ce module (jamais masqué) ? */
function zzm_sec_is_self($id)
{
    return $id === 'MENUSECTIONS' || strcasecmp($id, 'dossier:' . basename(dirname(__DIR__))) === 0;
}

/** Modules masqués : liste d'identifiants valides (vide si aucun). */
function zzm_sec_hidden_load()
{
    $f = zzm_sec_hidden_file();
    if (!is_file($f)) return [];
    $d = json_decode((string) @file_get_contents($f), true);
    if (!is_array($d)) return [];
    return array_values(array_unique(array_filter($d, function ($id) { return zzm_sec_valid_id($id) && !zzm_sec_is_self($id); })));
}

/**
 * Enregistre les modules masqués (liste vide = supprime le fichier).
 *
 * @return bool false si le fichier ne peut pas être écrit ou supprimé (droits du dossier).
 */
function zzm_sec_hidden_save(array $ids)
{
    $ids = array_values(array_unique(array_filter($ids, function ($id) { return zzm_sec_valid_id($id) && !zzm_sec_is_self($id); })));
    $f = zzm_sec_hidden_file();
    if (!$ids) return !is_file($f) || @unlink($f);
    $tmp = $f . '.tmp-' . bin2hex(random_bytes(4));
    if (@file_put_contents($tmp, json_encode($ids, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n") === false || !@rename($tmp, $f)) {
        @unlink($tmp);
        return false;
    }
    return true;
}

/** Supprime les sections enregistrées depuis IANSEO (retour à la liste de menu.php). */
function zzm_sec_reset()
{
    $f = zzm_sec_file();
    return !is_file($f) || @unlink($f);
}

/**
 * Dossier de Modules/Custom/ ouvert par une entrée de menu (ligne ou sous-menu), ou ''.
 * Pour un sous-menu, le premier lien qui mène dans Modules/Custom/ l'emporte.
 */
function zzm_sec_entry_folder($entree)
{
    if (is_array($entree)) {
        foreach ($entree as $e) {
            $d = zzm_sec_entry_folder($e);
            if ($d !== '') return $d;
        }
        return '';
    }
    return (is_string($entree) && preg_match('#/Modules/Custom/([^/|?]+)/#i', $entree, $m)) ? $m[1] : '';
}

/** Libellé affiché d'une entrée : titre du sous-menu, ou texte avant « | ». */
function zzm_sec_entry_label($entree)
{
    $t = is_array($entree) ? (string) reset($entree) : (string) $entree;
    // Pastille « mise à jour disponible » des modules (span class="maj-dot", flèche ⬆) : pas dans le libellé.
    $t = preg_replace('#<span class="maj-dot"[^>]*>.*?</span>#su', '', $t);
    return trim(html_entity_decode(strip_tags(explode('|', $t)[0]), ENT_QUOTES, 'UTF-8'));
}

/**
 * Modules présents dans un menu Modules ($ret['MODS'] brut, avant rangement).
 *
 * Les entrées sans clé d'un même dossier sont regroupées (« dossier:aide »). Les entrées
 * qui ne mènent pas dans Modules/Custom/ (IANSEO lui-même : « Update Ianseo »…) et les
 * traits sont ignorés : elles restent toujours à leur place.
 *
 * @return array id => ['id', 'label', 'dossier', 'cle' (bool : désigné par sa clé)]
 */
function zzm_sec_detect(array $mods)
{
    $out = [];
    foreach ($mods as $k => $e) {
        if ($k === 0 || $e === MENU_DIVIDER) continue;
        $dossier = zzm_sec_entry_folder($e);
        if (is_string($k)) {
            $out[$k] = ['id' => $k, 'label' => zzm_sec_entry_label($e), 'dossier' => $dossier, 'cle' => true];
        } elseif ($dossier !== '') {
            $id = 'dossier:' . $dossier;
            if (isset($out[$id])) $out[$id]['label'] .= ', ' . zzm_sec_entry_label($e);
            else $out[$id] = ['id' => $id, 'label' => zzm_sec_entry_label($e), 'dossier' => $dossier, 'cle' => false];
        }
    }
    return $out;
}

/**
 * Dossiers installés dans Modules/Custom/ : nom, présence d'un menu.php, version.
 *
 * @return array nom => ['menu' => bool, 'version' => string]
 */
function zzm_sec_folders()
{
    $out = [];
    foreach (glob(dirname(__DIR__, 2) . '/*', GLOB_ONLYDIR) ?: [] as $d) {
        $v = is_file($d . '/version.json') ? json_decode((string) @file_get_contents($d . '/version.json'), true) : null;
        $out[basename($d)] = [
            'menu' => is_file($d . '/menu.php'),
            'version' => is_array($v) && isset($v['version']) ? (string) $v['version'] : '',
        ];
    }
    uksort($out, 'strcasecmp');
    return $out;
}

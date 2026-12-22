<?php
/**
 * admin/sections.php — Sections du menu : personnaliser le menu Modules depuis IANSEO.
 *
 * Réservé à l'administrateur (même règle que admin/update.php). La page :
 *   1. détecte les modules présents dans le menu Modules : elle reconstruit le menu comme
 *      IANSEO (get_which_menu()), mais AVANT rangement (drapeau $GLOBALS['ZZM_MENU_BRUT'],
 *      voir menu.php, partie 1 ter) ;
 *   2. propose les sections (titres, ordre) et, pour chaque module, sa section et sa place ;
 *   3. enregistre le choix dans sections.local.json (lib/sections.php), qui remplace la liste
 *      par défaut de menu.php ; « Revenir à la liste par défaut » supprime ce fichier ;
 *   4. enregistre les modules masqués (colonne « Masquer ») dans masques.local.json.
 * Elle liste aussi les dossiers installés dans Modules/Custom/.
 */
define('HTDOCS', dirname(__DIR__, 4));
require_once HTDOCS . '/config.php';
require_once dirname(__DIR__) . '/lib/sections.php';

checkFullACL(AclRoot, '', AclReadWrite);
if (trim((string) ($_SESSION['AUTH_User'] ?? '')) !== '' && empty($_SESSION['AUTH_ROOT'])) {
    CD_redirect($CFG->ROOT_DIR . 'noAccess.php');
    die();
}

$h = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
if (empty($_SESSION['ZZM_SEC_TOKEN'])) $_SESSION['ZZM_SEC_TOKEN'] = bin2hex(random_bytes(16));
$token = $_SESSION['ZZM_SEC_TOKEN'];
$field = '<input type="hidden" name="zzm_token" value="' . $h($token) . '">';

// ── Enregistrement ──────────────────────────────────────────────────────────────────────
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($token, (string) ($_POST['zzm_token'] ?? ''))) {
        http_response_code(403);
        exit('Jeton de sécurité invalide : rechargez la page.');
    }
    if (in_array($_POST['action'] ?? '', ['disable', 'enable'], true)) {
        $off = $_POST['action'] === 'disable';
        $msg = zzm_sec_set_disabled($off)
            ? ['ok', $off ? 'Module désactivé : le menu Modules reprend sa disposition d\'origine dès la page suivante. Les sections enregistrées sont gardées.'
                          : 'Module réactivé : le menu Modules est de nouveau rangé en sections dès la page suivante.']
            : ['err', 'Impossible de modifier le fichier disabled.local (droits d\'écriture sur le dossier du module ?).'];
    } elseif (($_POST['action'] ?? '') === 'reset') {
        $msg = zzm_sec_reset()
            ? ['ok', 'Sections personnalisées supprimées : le menu utilise de nouveau la liste par défaut de menu.php.']
            : ['err', 'Impossible de supprimer sections.local.json (droits d\'écriture sur le dossier du module ?).'];
    } else {
        // Sections : lignes avec un titre, dans l'ordre des positions (puis de la page).
        $rows = [];
        foreach ((array) ($_POST['titre'] ?? []) as $i => $t) {
            $t = trim(mb_substr(strip_tags((string) $t), 0, 40));
            if ($t !== '') $rows[(int) $i] = ['titre' => $t, 'pos' => (int) ($_POST['pos'][$i] ?? 0), 'i' => (int) $i];
        }
        uasort($rows, fn($a, $b) => [$a['pos'], $a['i']] <=> [$b['pos'], $b['i']]);
        $sections = [];
        foreach ($rows as $r) $sections[$r['titre']] = [];   // deux lignes au même titre = une section

        // Modules : section choisie (numéro de ligne) et ordre dans la section.
        $places = [];
        foreach ((array) ($_POST['sec'] ?? []) as $id => $i) {
            if (!zzm_sec_valid_id((string) $id) || $i === '' || !isset($rows[(int) $i])) continue;
            $places[$rows[(int) $i]['titre']][] = ['id' => (string) $id, 'ord' => (int) ($_POST['ord'][$id] ?? 0)];
        }
        foreach ($places as $titre => $list) {
            usort($list, fn($a, $b) => [$a['ord'], $a['id']] <=> [$b['ord'], $b['id']]);
            $sections[$titre] = array_column($list, 'id');
        }
        // Modules masqués : cases cochées de la colonne « Masquer » (ce module-ci est toujours écarté).
        $masques = array_keys(array_filter((array) ($_POST['hide'] ?? [])));
        $okMasques = zzm_sec_hidden_save(array_map('strval', $masques));
        $nbMasques = count(zzm_sec_hidden_load());
        $msg = zzm_sec_save($sections) && $okMasques
            ? ['ok', 'Menu enregistré : ' . count($sections) . ' section(s), ' . $nbMasques . ' module(s) masqué(s). Rechargez une page pour voir le menu à jour.']
            : ['err', 'Enregistrement impossible : le serveur web ne peut pas écrire dans le dossier du module (sous Linux : chown www-data).'];
    }
}

$PAGE_TITLE = 'Sections du menu - Personnaliser le menu';
include $CFG->DOCUMENT_PATH . 'Common/Templates/head.php';

// ── Détection : le menu Modules tel que les modules l'ont rempli, avant rangement ─────────
// Fait après l'en-tête de la page : IANSEO a déjà affiché son menu, et ce que les modules
// écrivent pendant la reconstruction (scripts, styles) est capturé puis jeté.
require_once HTDOCS . '/Common/Menu.php';
$GLOBALS['ZZM_MENU_BRUT'] = true;
ob_start();
$menuBrut = get_which_menu(CheckTourSession());
ob_end_clean();
unset($GLOBALS['ZZM_MENU_BRUT']);
$detectes = zzm_sec_detect($menuBrut['MODS'] ?? []);
$defaut = (array) ($GLOBALS['ZZM_SECTIONS_DEFAUT'] ?? []);

$enregistre = zzm_sec_load();
$masques = array_flip(zzm_sec_hidden_load());
$courant = $enregistre ?? $defaut;   // sections actuellement utilisées par le menu

// Lignes « Sections » : les sections actuelles, puis 2 lignes vides pour en ajouter.
$lignes = array_keys($courant);
$lignes[] = '';
$lignes[] = '';

// Section et ordre actuels de chaque module.
$placeDe = [];
foreach (array_values($courant) as $n => $ids) {
    foreach (array_values($ids) as $o => $id) $placeDe[$id] = [$n, ($o + 1) * 10];
}
// Modules rangés mais absents du menu en ce moment (pas de compétition ouverte…) : on les garde.
foreach ($placeDe as $id => $p) {
    if (!isset($detectes[$id])) {
        $detectes[$id] = ['id' => $id, 'label' => '', 'dossier' => strpos($id, 'dossier:') === 0 ? substr($id, 8) : '', 'cle' => strpos($id, 'dossier:') !== 0, 'absent' => true];
    }
}
// Modules masqués mais absents du menu en ce moment : on les garde aussi (sinon l'enregistrement les démasquerait).
foreach ($masques as $id => $x) {
    if (!isset($detectes[$id])) {
        $detectes[$id] = ['id' => $id, 'label' => '', 'dossier' => strpos($id, 'dossier:') === 0 ? substr($id, 8) : '', 'cle' => strpos($id, 'dossier:') !== 0, 'absent' => true];
    }
}
// Ordre d'affichage : par section, puis par ordre, puis les modules non rangés.
uasort($detectes, function ($a, $b) use ($placeDe) {
    $pa = $placeDe[$a['id']] ?? [PHP_INT_MAX, 0];
    $pb = $placeDe[$b['id']] ?? [PHP_INT_MAX, 0];
    return [$pa, strtolower($a['label'])] <=> [$pb, strtolower($b['label'])];
});

// Dossiers installés et modules du menu qu'ils fournissent.
$dossiers = zzm_sec_folders();
$parDossier = [];
foreach ($detectes as $d) if ($d['dossier'] !== '' && empty($d['absent'])) $parDossier[strtolower($d['dossier'])][] = $d;
?>
<style>
#zzm-sec {
    /* Couleurs : variables d'IANSEO (Common/Styles/colors.css), redéfinies par le module THEME pour chaque palette et
       pour le mode sombre. États : --text-success / --text-danger / --text-warning mêlées à --black (texte) ou à
       --row-background (fonds), lisibles dans les deux modes. */
    --titre: var(--main-text); --bleu: var(--header-td, var(--header-dark)); --bandeau: var(--header-background, var(--header-dark));
    --teinte: color-mix(in srgb, var(--thm-link, var(--header-dark)) 9%, var(--row-background)); --sur-bleu: var(--row-main-text);
    --lien: var(--thm-link, var(--header-dark)); --texte: var(--text-dark); --gris: color-mix(in srgb, var(--text-muted) 65%, var(--black));
    --bord: var(--input-border); --ligne: var(--table-background); --carte: var(--row-background); --fond: var(--table-background);
    --champ: var(--row-background); --champ-texte: var(--black);
    --ok: color-mix(in srgb, var(--text-success) 60%, var(--black)); --ok-fond: color-mix(in srgb, var(--text-success) 14%, var(--row-background)); --ok-bord: color-mix(in srgb, var(--text-success) 45%, var(--row-background));
    --err: color-mix(in srgb, var(--text-danger) 70%, var(--black)); --err-fond: color-mix(in srgb, var(--text-danger) 14%, var(--row-background)); --err-bord: color-mix(in srgb, var(--text-danger) 45%, var(--row-background));
    --warn: color-mix(in srgb, var(--text-warning) 50%, var(--black)); --warn-fond: color-mix(in srgb, var(--text-warning) 16%, var(--row-background)); --warn-bord: color-mix(in srgb, var(--text-warning) 55%, var(--row-background));
}
#zzm-sec { max-width:980px; margin:0 auto; color:var(--texte); font-size:13px; }
#zzm-sec h2 { color:var(--sur-bleu); font-size:20px; margin:0; }
#zzm-sec .card { border:1px solid var(--bord); border-radius:12px; background:var(--carte); color:var(--texte); padding:14px 16px; margin-bottom:14px; }
#zzm-sec .card > h3:first-of-type { margin:-14px -16px 12px; padding:9px 16px; border-bottom:1px solid var(--bord); border-radius:11px 11px 0 0; background:var(--teinte); }
#zzm-sec .card h3 { margin:0 0 10px; font-size:14px; color:var(--titre); }
#zzm-sec .msg { border-radius:8px; padding:10px 14px; margin-bottom:12px; }
#zzm-sec .ok   { background:var(--ok-fond); border:1px solid var(--ok-bord); color:var(--ok); }
#zzm-sec .err  { background:var(--err-fond); border:1px solid var(--err-bord); color:var(--err); }
#zzm-sec .info { background:var(--fond); border:1px solid var(--bord); color:var(--titre); }
#zzm-sec .warn { background:var(--warn-fond); border:1px solid var(--warn-bord); color:var(--warn); }
#zzm-sec table { border-collapse:separate; border-spacing:0; border:1px solid var(--bord); border-radius:10px; width:100%; }
#zzm-sec table tr:first-child > th:first-child { border-top-left-radius:9px; } #zzm-sec table tr:first-child > th:last-child { border-top-right-radius:9px; }
#zzm-sec table tr:last-child > td { border-bottom:none; }
#zzm-sec th, #zzm-sec td { border-bottom:1px solid var(--ligne); color:var(--texte); padding:5px 8px; text-align:left; vertical-align:middle; }
#zzm-sec th { background:var(--fond); color:var(--titre); font-size:12px; }
#zzm-sec input, #zzm-sec select { background:var(--champ); color:var(--champ-texte); border:2px solid var(--bord); }
#zzm-sec input[type=text] { width:260px; padding:4px 6px; }
#zzm-sec input[type=number] { width:60px; padding:4px 6px; }
#zzm-sec select { padding:3px 4px; min-width:180px; }
#zzm-sec .sub { color:var(--gris); font-size:12px; }
#zzm-sec a { color:var(--lien); }
#zzm-sec code { font-size:12px; }
#zzm-sec tr.absent td { color:var(--gris); opacity:.75; }
#zzm-sec button { border-radius:10px; cursor:pointer; padding:8px 18px; font-size:13px; font-weight:700; }
#zzm-sec button.primary { background:var(--bandeau); border:1px solid var(--bleu); color:var(--sur-bleu); }
#zzm-sec button.ghost { background:var(--carte); border:1px solid var(--err); color:var(--err); }
#zzm-sec .zzm-head { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:6px 18px; margin:6px 0 14px; padding:10px 18px; border-radius:12px; background:var(--bandeau); }
#zzm-sec .zzm-head a { font-size:13px; color:var(--sur-bleu); text-decoration:underline; }
#zzm-sec .zzm-foot { margin-top:22px; padding-top:8px; border-top:1px solid var(--bord); color:var(--gris); font-size:12px; }
</style>

<?php $zzmGuide = $CFG->ROOT_DIR . 'Modules/Custom/' . basename(dirname(__DIR__)) . '/docs/GUIDE-UTILISATEUR.pdf'; ?>
<div id="zzm-sec">
    <div class="zzm-head"><h2>Sections du menu — Personnaliser le menu</h2>
        <a href="<?= $h($zzmGuide) ?>" target="_blank" rel="noopener">Mode d'emploi</a></div>

    <?php if ($msg): ?><div class="msg <?= $msg[0] ?>"><?= $h($msg[1]) ?></div><?php endif; ?>

    <div class="msg info">
        Rangez les modules du menu <b>Modules</b> en sections : chaque section s'affiche en bas du menu, avec un trait et son
        titre. Un module « à sa place » reste en haut du menu, là où IANSEO le met.<br>
        Menu actuel : <b><?= $enregistre !== null ? 'sections enregistrées sur ce serveur' : 'liste par défaut de menu.php' ?></b>.
        <?php if (!CheckTourSession()): ?>
            <br>Aucune compétition ouverte : les modules qui n'apparaissent qu'avec une compétition (TDM, Greffe…) ne sont pas
            détectés. Ouvrez une compétition pour les voir tous ; ceux déjà rangés sont gardés.
        <?php endif; ?>
    </div>

    <?php $desactive = zzm_sec_disabled(); ?>
    <form method="post" class="card"<?php if (!$desactive): ?> onsubmit="return confirm('Désactiver le rangement du menu ? Le menu Modules reprendra sa disposition d’origine ; vos sections sont gardées.');"<?php endif; ?>>
        <?= $field ?><input type="hidden" name="action" value="<?= $desactive ? 'enable' : 'disable' ?>">
        <h3>État du module : <?= $desactive ? '<span style="color:var(--err)">désactivé</span>' : '<span style="color:var(--ok)">actif</span>' ?></h3>
        <p class="sub" style="margin:0 0 10px"><?= $desactive
            ? 'Le menu Modules est dans sa disposition d\'origine d\'IANSEO. Réactiver range de nouveau les modules en sections (les sections enregistrées sont gardées).'
            : 'Désactiver rend au menu Modules sa disposition d\'origine d\'IANSEO, sans rien supprimer : vos sections sont gardées et reviennent à la réactivation.' ?></p>
        <button type="submit" class="<?= $desactive ? 'primary' : 'ghost' ?>"><?= $desactive ? 'Réactiver le module' : 'Désactiver (menu d\'origine)' ?></button>
    </form>

    <form method="post">
        <?= $field ?><input type="hidden" name="action" value="save">

        <div class="card">
            <h3>Sections</h3>
            <table>
                <tr><th style="width:80px">Position</th><th>Titre</th></tr>
                <?php foreach ($lignes as $n => $titre): ?>
                <tr>
                    <td><input type="number" name="pos[<?= $n ?>]" value="<?= ($n + 1) * 10 ?>"></td>
                    <td><input type="text" name="titre[<?= $n ?>]" value="<?= $h($titre) ?>" maxlength="40" data-n="<?= $n ?>"
                               placeholder="<?= $titre === '' ? 'Nouvelle section (facultatif)' : '' ?>"></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <p class="sub" style="margin:8px 0 0">Les sections s'affichent par position croissante. Pour supprimer une section,
                videz son titre : ses modules retournent à leur place.</p>
        </div>

        <div class="card">
            <h3>Modules du menu</h3>
            <?php if (!$detectes): ?>
                <p class="sub">Aucun module détecté dans le menu Modules.</p>
            <?php else: ?>
            <table>
                <tr><th>Module (tel qu'affiché)</th><th>Dossier</th><th>Désigné par</th><th>Section</th><th style="width:80px">Ordre</th><th>Masquer</th></tr>
                <?php foreach ($detectes as $d):
                    $p = $placeDe[$d['id']] ?? null; ?>
                <tr<?= !empty($d['absent']) ? ' class="absent"' : '' ?>>
                    <td><?= !empty($d['absent']) ? '<i>non affiché en ce moment</i>' : $h($d['label']) ?></td>
                    <td><?= $d['dossier'] !== '' ? '<code>' . $h($d['dossier']) . '</code>' : '—' ?></td>
                    <td><code><?= $h($d['id']) ?></code> <span class="sub"><?= $d['cle'] ? 'clé de menu' : 'dossier' ?></span></td>
                    <td><select name="sec[<?= $h($d['id']) ?>]" class="zzm-sec-choix">
                        <option value="">— à sa place —</option>
                        <?php foreach ($lignes as $n => $titre): ?>
                            <option value="<?= $n ?>"<?= $p && $p[0] === $n ? ' selected' : '' ?>><?= $h($titre !== '' ? $titre : 'Section ' . ($n + 1) . ' (sans titre)') ?></option>
                        <?php endforeach; ?>
                    </select></td>
                    <td><input type="number" name="ord[<?= $h($d['id']) ?>]" value="<?= $p ? $p[1] : 10 ?>"></td>
                    <td><?php if (zzm_sec_is_self($d['id']) || ($d['dossier'] !== '' && strcasecmp($d['dossier'], basename(dirname(__DIR__))) === 0)): ?>
                            <span class="sub" title="Sans lui, plus moyen de gérer le menu">jamais</span>
                        <?php else: ?>
                            <label><input type="checkbox" name="hide[<?= $h($d['id']) ?>]" value="1"<?= isset($masques[$d['id']]) ? ' checked' : '' ?>> masqué</label>
                        <?php endif; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <p class="sub" style="margin:8px 0 0">Dans une section, les modules s'affichent par ordre croissant. Une section sans
                module affiché n'apparaît pas.<br><b>Masquer</b> retire le module du menu Modules, sans le désinstaller : ses pages
                restent accessibles par leur adresse, et il revient dès qu'on décoche la case. Un module qui affiche aussi
                quelque chose en dehors du menu (la barre du TDM, par exemple) continue de le faire. Ce module-ci ne peut pas être masqué.</p>
            <?php endif; ?>
            <div style="margin-top:12px"><button type="submit" class="primary">Enregistrer le menu</button></div>
        </div>
    </form>

    <?php if ($enregistre !== null): ?>
    <form method="post" class="card" onsubmit="return confirm('Supprimer les sections enregistrées et revenir à la liste par défaut de menu.php ?');">
        <?= $field ?><input type="hidden" name="action" value="reset">
        <h3>Revenir à la liste par défaut</h3>
        <p class="sub" style="margin:0 0 10px">Supprime les sections enregistrées sur ce serveur (<code>sections.local.json</code>) :
            le menu reprend la liste écrite dans <code>menu.php</code>.</p>
        <button type="submit" class="ghost">Revenir à la liste par défaut</button>
    </form>
    <?php endif; ?>

    <div class="card">
        <h3>Dossiers installés dans Modules/Custom</h3>
        <table>
            <tr><th>Dossier</th><th>Version</th><th>Dans le menu Modules</th></tr>
            <?php foreach ($dossiers as $nom => $info):
                $mods = $parDossier[strtolower($nom)] ?? []; ?>
            <tr>
                <td><code><?= $h($nom) ?></code></td>
                <td><?= $info['version'] !== '' ? $h($info['version']) : '—' ?></td>
                <td><?php if ($mods): ?>
                        <?= implode(', ', array_map(fn($d) => $h($d['label']) . ' <span class="sub">(' . $h($d['id']) . ')</span>', $mods)) ?>
                    <?php elseif (!$info['menu']): ?>
                        <span class="sub">pas de menu.php : bibliothèque ou pages sans entrée dans le menu</span>
                    <?php else: ?>
                        <span class="sub">rien dans le menu Modules en ce moment (autre menu, compétition fermée ou droits)</span>
                    <?php endif; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <p class="zzm-foot">Module indépendant d'IANSEO, sans garantie ni SAV. En cas de problème, « Désactiver » rend à IANSEO son menu
        d'origine ; si cette page ne s'ouvre plus, supprimer le dossier <code><?= $h(basename(dirname(__DIR__))) ?></code>.
        <a href="<?= $h($zzmGuide) ?>" target="_blank" rel="noopener">À lire avant d'utiliser le module</a></p>
</div>

<script>
// Les listes « Section » suivent les titres tapés, sans attendre l'enregistrement.
document.querySelectorAll('#zzm-sec input[name^="titre["]').forEach(function (inp) {
    inp.addEventListener('input', function () {
        var n = inp.dataset.n, t = inp.value.trim() || ('Section ' + (+n + 1) + ' (sans titre)');
        document.querySelectorAll('#zzm-sec select.zzm-sec-choix option[value="' + n + '"]').forEach(function (o) { o.textContent = t; });
    });
});
</script>
<?php include $CFG->DOCUMENT_PATH . 'Common/Templates/tail.php'; ?>

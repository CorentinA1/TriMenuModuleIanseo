<?php
/**
 * admin/update.php — Sections du menu : mise à jour du module depuis GitHub (dépôt privé).
 *
 * Réservé à l'administrateur : AclRoot en écriture et, si un module de comptes
 * (AUTH) est actif, la vue « administrateur serveur » (AUTH_ROOT), car AUTH
 * accorde AclRoot à tout organisateur connecté hors compétition.
 * Ne demande pas de compétition ouverte.
 */
define('HTDOCS', dirname(__DIR__, 4));
require_once HTDOCS . '/config.php';
require_once dirname(__DIR__) . '/lib/update.php';

checkFullACL(AclRoot, '', AclReadWrite);
if (trim((string) ($_SESSION['AUTH_User'] ?? '')) !== '' && empty($_SESSION['AUTH_ROOT'])) {
    CD_redirect($CFG->ROOT_DIR . 'noAccess.php');
    die();
}

$dir = dirname(__DIR__);
$h = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
if (empty($_SESSION['ZZM_UPD_TOKEN'])) $_SESSION['ZZM_UPD_TOKEN'] = bin2hex(random_bytes(16));
$token = $_SESSION['ZZM_UPD_TOKEN'];

$check = null;
$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($token, (string) ($_POST['zzm_admin_token'] ?? ''))) {
        http_response_code(403);
        exit('Jeton de sécurité invalide : rechargez la page.');
    }
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'update' || $action === 'force') $result = zzm_upd_apply($dir, $action === 'force');
    $check = zzm_upd_check($dir);   // après une mise à jour, relit la version installée
} elseif (zzm_upd_notify_pending($dir) !== null) {
    // Pastille du menu affichée : vérifie tout de suite, pour montrer les nouveautés et le bouton « Mettre à jour ».
    $check = zzm_upd_check($dir);
}

$cfg = zzm_upd_config($dir);
$local = zzm_upd_local($dir);
$isDev = is_dir($dir . '/.git');
$field = '<input type="hidden" name="zzm_admin_token" value="' . $h($token) . '">';

$PAGE_TITLE = 'Sections du menu - Mise à jour du module';
include $CFG->DOCUMENT_PATH . 'Common/Templates/head.php';
?>
<style>
#zzm-upd {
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
#zzm-upd { max-width:760px; margin:0 auto; color:var(--texte); font-size:13px; }
#zzm-upd h2 { color:var(--sur-bleu); font-size:18px;   margin:6px 0 14px; padding:12px 18px; border-radius:12px; background:var(--bandeau); }
#zzm-upd .card { border:1px solid var(--bord); border-radius:12px; background:var(--carte); color:var(--texte); padding:14px 16px; margin-bottom:14px; }
#zzm-upd .card > h3:first-of-type { margin:-14px -16px 12px; padding:9px 16px; border-bottom:1px solid var(--bord); border-radius:11px 11px 0 0; background:var(--teinte); }
#zzm-upd .card h3 { margin:0 0 10px; font-size:14px; color:var(--titre); }
#zzm-upd .msg { border-radius:8px; padding:10px 14px; margin-bottom:12px; }
#zzm-upd .ok   { background:var(--ok-fond); border:1px solid var(--ok-bord); color:var(--ok); }
#zzm-upd .err  { background:var(--err-fond); border:1px solid var(--err-bord); color:var(--err); }
#zzm-upd .warn { background:var(--warn-fond); border:1px solid var(--warn-bord); color:var(--warn); }
#zzm-upd .badge { display:inline-block; border-radius:10px; padding:1px 9px; font-size:11px; font-weight:600; margin-left:6px; }
#zzm-upd .badge.new { background:var(--warn-fond); color:var(--warn); }
#zzm-upd .badge.same { background:var(--ok-fond); color:var(--ok); }
#zzm-upd .notes { background:var(--fond); border-left:3px solid var(--lien); padding:8px 12px; margin:10px 0 0; white-space:pre-line; }
#zzm-upd button { border-radius:10px; cursor:pointer; padding:8px 18px; font-size:13px; font-weight:700; }
#zzm-upd button.primary { background:var(--bandeau); border:1px solid var(--bleu); color:var(--sur-bleu); }
#zzm-upd button.ghost { background:var(--carte); border:1px solid var(--lien); color:var(--lien); }
#zzm-upd .sub { color:var(--gris); font-size:12px; }
#zzm-upd a { color:var(--lien); }
#zzm-upd details { margin-top:10px; }
</style>

<div id="zzm-upd">
    <h2>Sections du menu — Mise à jour du module</h2>

    <?php if ($result): ?>
        <div class="msg <?= $result['ok'] ? 'ok' : 'err' ?>"><?= $h($result['message']) ?></div>
    <?php endif; ?>
    <?php if ($isDev): ?>
        <div class="msg warn">Cette installation est une copie de développement (dossier <code>.git</code>) :
            la mise à jour depuis cette page est désactivée. Utilisez Git.</div>
    <?php endif; ?>

    <div class="card">
        <h3>Version installée : <?= $h($local['version'] ?? 'inconnue') ?></h3>
        <div class="sub">Source : <?= $cfg['github_url'] !== '' ? $h($cfg['github_url']) : 'pas encore renseignée' ?> (branche <?= $h($cfg['github_branch']) ?>) — fichier <code>module.json</code>.
            <?php if ($cfg['github_token'] !== ''): ?><br>Jeton GitHub renseigné (fichier <code>module.local.php</code>) : utile seulement pour une copie privée du dépôt.<?php endif; ?></div>
        <form method="post" style="margin-top:12px">
            <?= $field ?><input type="hidden" name="action" value="check">
            <button type="submit" class="ghost">Vérifier les mises à jour</button>
        </form>

        <?php if ($check): ?>
            <?php if ($check['error']): ?>
                <div class="msg err" style="margin-top:12px"><?= $h($check['error']) ?></div>
            <?php else: ?>
                <p style="margin:14px 0 0">Version disponible : <b><?= $h($check['remote']) ?></b>
                    <?= $check['date'] !== '' ? '<span class="sub">(' . $h($check['date']) . ')</span>' : '' ?>
                    <span class="badge <?= $check['update'] ? 'new' : 'same' ?>"><?= $check['update'] ? 'Mise à jour disponible' : '✓ À jour' ?></span></p>
                <?php if ($check['notes'] !== ''): ?><div class="notes"><?= $h($check['notes']) ?></div><?php endif; ?>
                <?php if ($cfg['github_url'] !== ''): ?><p class="sub" style="margin:6px 0 0"><a href="<?= $h(rtrim($cfg['github_url'], '/') . '/blob/main/docs/NOUVEAUTES.md') ?>" target="_blank" rel="noopener">Toutes les nouveautés</a></p><?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php if ($check && !$check['error'] && !$isDev): ?>
    <div class="card">
        <?php if ($check['update']): ?>
            <h3>Installer la version <?= $h($check['remote']) ?></h3>
            <form method="post" onsubmit="return confirm('Mettre à jour le module Sections du menu en version <?= $h($check['remote']) ?> ?');">
                <?= $field ?><input type="hidden" name="action" value="update">
                <button type="submit" class="primary">Mettre à jour</button>
            </form>
        <?php else: ?>
            <details><summary>Forcer la réinstallation de la version <?= $h($check['remote']) ?></summary>
                <form method="post" style="margin-top:10px" onsubmit="return confirm('Réinstaller tous les fichiers du module ?');">
                    <?= $field ?><input type="hidden" name="action" value="force">
                    <button type="submit" class="ghost">Réinstaller</button>
                </form>
            </details>
        <?php endif; ?>
        <p class="sub" style="margin:12px 0 0">Les fichiers du module sont remplacés par ceux du dépôt, y compris la liste des sections
            (menu.php). <code>module.json</code> et <code>module.local.php</code> sont gardés. Le serveur web doit avoir le droit d'écrire dans le dossier du module.</p>
    </div>
    <?php endif; ?>

    <div class="card"><h3>Désinstaller</h3>
        <p class="sub" style="margin:0">Le module n'enregistre rien en base : supprimer le dossier <code><?= $h(basename($dir)) ?></code>
            dans Modules/Custom/ suffit, et le menu Modules reprend son ordre d'origine.</p></div>
</div>
<?php include $CFG->DOCUMENT_PATH . 'Common/Templates/tail.php'; ?>

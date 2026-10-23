<?php
/**
 * dev/notify-test.php — OUTIL DE DÉVELOPPEMENT (jamais publié : dossier dev/ en export-ignore).
 *
 * Simule l'état gardé de la pastille « mise à jour disponible » du menu, côté serveur web :
 *   ?latest=9.9.9   une version plus récente est « disponible »
 *   ?latest=none    GitHub injoignable (dernière version connue gardée)
 *   ?clear=1        efface l'état (prochaine page : vérification en arrière-plan)
 *   (sans paramètre) affiche l'état et le fichier
 * Administrateur seulement.
 */
require_once dirname(__DIR__, 4) . '/config.php';
require_once dirname(__DIR__) . '/lib/update.php';
checkFullACL(AclRoot, '', AclReadWrite);
header('Content-Type: text/plain; charset=utf-8');
$dir = dirname(__DIR__);
if (!empty($_GET['clear'])) @unlink(zzm_upd_notify_file($dir));
if (isset($_GET['latest'])) zzm_upd_notify_save($dir, $_GET['latest'] === 'none' ? null : (string) $_GET['latest']);
echo zzm_upd_notify_file($dir), "\n", json_encode(zzm_upd_notify_read($dir)), "\n";

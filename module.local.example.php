<?php
/**
 * module.local.example.php — modèle du fichier module.local.php (configuration LOCALE).
 *
 * Pour un dépôt GitHub PRIVÉ, la mise à jour a besoin d'un jeton :
 *   1. copier ce fichier sous le nom module.local.php, dans le même dossier ;
 *   2. y coller le jeton (voir README : jeton « fine-grained », lecture seule, ce dépôt seulement).
 *
 * module.local.php n'est jamais envoyé sur GitHub (.gitignore) ni remplacé par une mise
 * à jour. C'est un fichier PHP : le serveur web l'exécute (il n'affiche rien) au lieu de
 * le montrer, donc le jeton ne peut pas être lu depuis un navigateur. Ne jamais mettre
 * le jeton dans module.json, lisible par tous à son adresse web.
 *
 * Toute clé de module.json peut aussi être remplacée ici (github_url, github_branch…).
 */
return [
    'github_token' => '',
];

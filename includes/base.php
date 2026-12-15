<?php
declare(strict_types=1);

// Calcule le préfixe d'URL du site (ex : /PROJET/SiteUnRealGame_Groupe4),
// quel que soit le nom du dossier ou l'endroit où il est placé dans www.
$racineSite = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
$racineWeb  = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT']));
$base       = substr($racineSite, strlen($racineWeb));
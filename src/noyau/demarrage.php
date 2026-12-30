<?php

declare(strict_types=1);

// Chargé en premier par public/index.php et par les outils.

define('RACINE', dirname(__DIR__, 2));

mb_internal_encoding('UTF-8');
date_default_timezone_set('Europe/Paris');
error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('error_log', RACINE . '/stockage/journaux/erreurs.log');

require RACINE . '/src/noyau/fonctions.php';
require RACINE . '/src/noyau/base-de-donnees.php';

ini_set('display_errors', config('en_ligne') ? '0' : '1');

<?php

declare(strict_types=1);

// Point d'entrée unique : toutes les adresses du site arrivent ici.

$chemin = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');

// Serveur de développement : laisser passer les fichiers CSS, JS et images.
if (PHP_SAPI === 'cli-server' && $chemin !== '/' && is_file(__DIR__ . $chemin) && !str_ends_with($chemin, '.php')) {
    return false;
}

require dirname(__DIR__) . '/src/noyau/demarrage.php';
require RACINE . '/src/noyau/routes.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'");

if ($chemin === '/robots.txt' || $chemin === '/sitemap.xml') {
    require RACINE . '/src/controleurs/referencement.php';
    $chemin === '/robots.txt' ? afficher_robots() : afficher_plan_du_site();
    exit;
}

// /devis devient /devis/ : une seule adresse par page
if (!str_ends_with($chemin, '/') && trouver_page("$chemin/")) {
    rediriger("$chemin/" . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING']), 301);
}

$page = trouver_page($chemin);
$variables = $page['variables'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($chemin !== '/devis/') {
        http_response_code(405);
        exit;
    }
    require RACINE . '/src/controleurs/devis.php';
    $variables = recevoir_devis();
} elseif ($page === null) {
    http_response_code(404);
    $page = page_introuvable();
}

vue('gabarit', ['page' => $page, 'chemin' => $chemin, 'variables' => $variables]);

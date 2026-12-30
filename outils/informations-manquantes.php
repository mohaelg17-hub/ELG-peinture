<?php

// Usage : php outils/informations-manquantes.php

require dirname(__DIR__) . '/src/noyau/demarrage.php';

$manquantes = informations_manquantes();
echo $manquantes
    ? 'Il manque ' . count($manquantes) . " informations dans src/donnees/entreprise.php :\n- " . implode("\n- ", $manquantes) . "\n"
    : "Toutes les informations sont renseignées.\n";

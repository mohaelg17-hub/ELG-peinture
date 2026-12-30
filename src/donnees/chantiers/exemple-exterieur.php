<?php

// Un fichier par chantier. Le nom du fichier sert d'adresse : /realisations/exemple-exterieur/

return [
    'exemple' => true, // true : visible seulement sur la version de test
    'titre' => "Un mur de clôture repeint à [COMMUNE]",
    'description' => 'Exemple de chantier (exterieur), visible seulement sur la version de test du site.',
    'prestation' => 'peinture-exterieure',
    'commune' => '[COMMUNE]',
    'surface' => '[SURFACE]',
    'duree' => '[DURÉE]',
    'finition' => '[FINITION]',
    'date' => '2026-12-28',

    // Photos à déposer dans public/assets/images/chantiers/
    // Exemple : ['fichier' => 'aytre-apres.jpg', 'description' => 'Façade blanche aux volets bleus']
    'avant' => null,
    'apres' => null,
    'galerie' => [],

    'depart' => '[Ce que le client voulait, et les défauts constatés : fissures, taches, enduit abîmé.]',
    'travail' => '[Nettoyage, réparations et produits utilisés, en phrases simples.]',
    'resultat' => '[Ce qui a changé pour le client, et la couleur choisie.]',

    // Avis réel, publié avec l'accord du client. Exemple : ['texte' => '…', 'auteur' => 'Prénom, commune']
    'avis' => null,
];

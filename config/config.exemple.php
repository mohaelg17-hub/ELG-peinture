<?php

// Modèle de configuration. Copier ce fichier sous le nom config.php, puis le compléter.
// config.php contient des mots de passe : il ne doit jamais aller sur GitHub.

return [
    // Adresse publique du site, sans barre oblique finale
    'url' => 'http://localhost:8000',

    // false : version de test, bloquée pour Google, chantiers d'exemple visibles.
    // true  : site en ligne. Sans effet tant qu'il manque une information dans src/donnees/entreprise.php.
    'en_ligne' => false,

    // Longue suite de caractères au hasard. Pour en créer une : php -r "echo bin2hex(random_bytes(32));"
    'secret' => '',

    'base_de_donnees' => [
        'hote' => '127.0.0.1',
        'port' => 3306,
        'nom' => 'elg_peinture',
        'utilisateur' => 'root',
        'mot_de_passe' => '',
    ],

    'email' => [
        // Adresse qui reçoit les demandes de devis
        'destinataire' => '',
        // Adresse d'envoi, sur le nom de domaine du site
        'expediteur' => '',
        // Serveur d'envoi fourni par l'hébergeur. Vide : les e-mails sont écrits dans stockage/journaux/emails.log
        'hote' => '',
        'port' => 587,
        'utilisateur' => '',
        'mot_de_passe' => '',
    ],
];

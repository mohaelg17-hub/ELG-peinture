<?php

declare(strict_types=1);

/** Connexion à MySQL, ouverte seulement quand une page en a besoin. */
function bdd(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config('base_de_donnees');
        $pdo = new PDO(
            "mysql:host={$c['hote']};port={$c['port']};dbname={$c['nom']};charset=utf8mb4",
            $c['utilisateur'],
            $c['mot_de_passe'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 5,
            ]
        );
    }
    return $pdo;
}

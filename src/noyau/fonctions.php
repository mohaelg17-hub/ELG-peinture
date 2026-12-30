<?php

declare(strict_types=1);

/** Lit un réglage : config('email.hote') */
function config(string $cle): mixed
{
    static $config = null;
    if ($config === null) {
        $fichier = RACINE . '/config/config.php';
        $config = require is_file($fichier) ? $fichier : RACINE . '/config/config.exemple.php';
    }
    $valeur = $config;
    foreach (explode('.', $cle) as $partie) {
        $valeur = $valeur[$partie] ?? null;
    }
    return $valeur;
}

/** Charge un fichier de src/donnees/ une seule fois. */
function donnees(string $nom): array
{
    static $memoire = [];
    return $memoire[$nom] ??= require RACINE . "/src/donnees/$nom.php";
}

/** Protège un texte avant de l'afficher, et évite les « ? » seuls en début de ligne. */
function e(?string $texte): string
{
    $texte = preg_replace('/ ([?!:;])/u', "\u{00A0}$1", $texte ?? '');
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Affiche une information de l'entreprise, ou un repère si elle manque encore. */
function info(string $cle, string $repere): string
{
    return e(donnees('entreprise')[$cle] ?? "[$repere]");
}

/** Lien « tel: » de l'entreprise, ou null sans numéro. */
function lien_telephone(): ?string
{
    $numero = donnees('entreprise')['telephone'];
    return $numero ? 'tel:+33' . preg_replace(['/\D/', '/^0/'], '', $numero) : null;
}

/** Informations obligatoires encore absentes. */
function informations_manquantes(): array
{
    $facultatives = ['capital', 'tva'];
    $vides = array_filter(donnees('entreprise'), fn ($valeur) => !$valeur);
    return array_values(array_diff(array_keys($vides), $facultatives));
}

/** Le site n'est ouvert à Google que s'il est déclaré en ligne ET complet. */
function site_en_ligne(): bool
{
    return config('en_ligne') === true && !informations_manquantes();
}

/** Chantiers à afficher, du plus récent au plus ancien. La clé est l'adresse du chantier. */
function chantiers(): array
{
    static $liste = null;
    if ($liste === null) {
        $liste = [];
        foreach (glob(RACINE . '/src/donnees/chantiers/*.php') as $fichier) {
            $chantier = require $fichier;
            if ($chantier['exemple'] && config('en_ligne')) {
                continue;
            }
            $chantier['type'] = donnees('prestations')[$chantier['prestation']]['nom'];
            $liste[basename($fichier, '.php')] = $chantier;
        }
        uasort($liste, fn ($a, $b) => $b['date'] <=> $a['date']);
    }
    return $liste;
}

/**
 * Affiche un fichier de src/vues/ avec ses variables.
 * Les noms en « _ » évitent un conflit avec les variables de la vue, comme $nom.
 */
function vue(string $_vue, array $_variables = []): void
{
    extract($_variables, EXTR_SKIP);
    require RACINE . "/src/vues/$_vue.php";
}

/** Adresse d'un fichier CSS, JS ou image. Le numéro change quand le fichier change. */
function asset(string $chemin): string
{
    $fichier = RACINE . "/public/assets/$chemin";
    return "/assets/$chemin?v=" . (is_file($fichier) ? filemtime($fichier) : '0');
}

/** Balise <img> d'une photo de chantier, avec ses dimensions pour éviter les sauts de page. */
function photo(array $photo, bool $prioritaire = false): string
{
    $taille = @getimagesize(RACINE . '/public/assets/images/chantiers/' . $photo['fichier']);
    return sprintf(
        '<img src="%s" alt="%s" %s loading="%s">',
        e(asset('images/chantiers/' . $photo['fichier'])),
        e($photo['description']),
        $taille ? $taille[3] : '',
        $prioritaire ? 'eager' : 'lazy'
    );
}

function rediriger(string $adresse, int $code): never
{
    header("Location: $adresse", true, $code);
    exit;
}

<?php

declare(strict_types=1);

/**
 * Associe une adresse à une page. Renvoie null si l'adresse n'existe pas.
 * Clés : vue, titre, description ; facultatives : indexable, scripts, variables, service.
 */
function trouver_page(string $chemin): ?array
{
    $pages = [
        '/' => [
            'vue' => 'accueil',
            'titre' => 'ELG Peinture, peintre en bâtiment en Charente-Maritime',
            'description' => 'Peinture intérieure, extérieure et ravalement de façade en Charente-Maritime. Décrivez vos travaux, ajoutez vos photos et demandez un devis.',
            'scripts' => ['avant-apres', 'carrousel'],
        ],
        '/prestations/' => [
            'vue' => 'prestations',
            'titre' => 'Travaux de peinture et ravalement',
            'description' => 'Les travaux réalisés par ELG Peinture en Charente-Maritime : peinture intérieure, ravalement de façade et peinture extérieure.',
        ],
        '/realisations/' => [
            'vue' => 'realisations',
            'titre' => 'Réalisations : chantiers de peinture',
            'description' => 'Chantiers de peinture et de ravalement réalisés par ELG Peinture en Charente-Maritime, avec photos avant et après.',
            'indexable' => chantiers() !== [],
            'scripts' => ['filtre-chantiers'],
        ],
        '/entreprise/' => [
            'vue' => 'entreprise',
            'titre' => "L'entreprise",
            'description' => 'ELG Peinture, entreprise de peinture en Charente-Maritime : notre façon de travailler, nos assurances et nos clients.',
        ],
        '/zone/' => [
            'vue' => 'zone',
            'titre' => "Zone d'intervention en Charente-Maritime",
            'description' => "ELG Peinture intervient en Charente-Maritime : La Rochelle, Rochefort, Saintes, Royan, île de Ré et île d'Oléron. Départements voisins sur demande.",
        ],
        '/devis/' => [
            'vue' => 'devis',
            'titre' => 'Demander un devis de peinture',
            'description' => 'Demandez un devis de peinture ou de ravalement en Charente-Maritime. Trois étapes, avec vos photos.',
            'scripts' => ['devis'],
        ],
        '/devis/merci/' => [
            'vue' => 'merci',
            'titre' => 'Demande envoyée',
            'description' => 'Votre demande de devis a bien été reçue par ELG Peinture. Nous vous répondons rapidement.',
            'indexable' => false,
        ],
        '/mentions-legales/' => [
            'vue' => 'mentions-legales',
            'titre' => 'Mentions légales',
            'description' => 'Mentions légales du site ELG Peinture : éditeur, hébergeur, assurance et médiateur.',
        ],
        '/confidentialite/' => [
            'vue' => 'confidentialite',
            'titre' => 'Confidentialité',
            'description' => 'Comment ELG Peinture utilise les informations envoyées avec une demande de devis, et comment exercer vos droits.',
        ],
        '/accessibilite/' => [
            'vue' => 'accessibilite',
            'titre' => 'Accessibilité',
            'description' => "Niveau d'accessibilité visé par le site ELG Peinture et moyen de signaler une difficulté.",
        ],
    ];

    foreach (donnees('prestations') as $adresse => $p) {
        $pages["/prestations/$adresse/"] = [
            'vue' => 'prestation',
            'titre' => $p['titre'],
            'description' => $p['description'],
            'service' => $p['nom'],
            'variables' => ['adresse' => $adresse, 'p' => $p],
        ];
    }

    foreach (chantiers() as $adresse => $c) {
        $pages["/realisations/$adresse/"] = [
            'vue' => 'chantier',
            'titre' => $c['titre'],
            'description' => $c['description'],
            'indexable' => !$c['exemple'],
            'variables' => ['c' => $c],
        ];
    }

    if ($chemin === '*') {
        return $pages; // liste complète, pour le plan du site
    }
    return $pages[$chemin] ?? null;
}

function page_introuvable(): array
{
    return [
        'vue' => 'introuvable',
        'titre' => 'Page introuvable',
        'description' => "Cette page n'existe pas ou a changé d'adresse. Retrouvez nos prestations de peinture et la demande de devis.",
        'indexable' => false,
    ];
}

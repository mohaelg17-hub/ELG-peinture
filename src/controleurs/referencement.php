<?php

declare(strict_types=1);

function afficher_robots(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    echo site_en_ligne()
        ? "User-agent: *\nAllow: /\n\nSitemap: " . config('url') . "/sitemap.xml\n"
        : "User-agent: *\nDisallow: /\n";
}

function afficher_plan_du_site(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>', "\n", '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
    foreach (trouver_page('*') as $chemin => $page) {
        if ($page['indexable'] ?? true) {
            echo '  <url><loc>', htmlspecialchars(config('url') . $chemin, ENT_XML1), "</loc></url>\n";
        }
    }
    echo "</urlset>\n";
}

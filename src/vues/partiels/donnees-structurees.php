<?php
// Fiche de l'entreprise lisible par Google (schema.org).
$e = donnees('entreprise');
$racine = config('url') . '/';
$zone = ['@type' => 'AdministrativeArea', 'name' => 'Charente-Maritime'];
$entreprise = array_filter([
    '@type' => 'HousePainter',
    '@id' => $racine . '#entreprise',
    'name' => $e['nom'],
    'url' => $racine,
    'areaServed' => $zone,
    'telephone' => $e['telephone'],
    'email' => $e['email'],
    'address' => $e['rue'] ? [
        '@type' => 'PostalAddress',
        'streetAddress' => $e['rue'],
        'postalCode' => $e['code_postal'],
        'addressLocality' => $e['ville'],
        'addressCountry' => 'FR',
    ] : null,
]);
$graphe = [$entreprise];
if (isset($page['service'])) {
    $graphe[] = [
        '@type' => 'Service',
        'name' => $page['service'],
        'description' => $page['description'],
        'provider' => ['@id' => $racine . '#entreprise'],
        'areaServed' => $zone,
    ];
}
$json = json_encode(['@context' => 'https://schema.org', '@graph' => $graphe], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
?>
  <script type="application/ld+json"><?= $json ?></script>

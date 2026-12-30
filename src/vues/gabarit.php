<?php
// Structure commune à toutes les pages.
$nom = donnees('entreprise')['nom'];
$titre = str_contains($page['titre'], $nom) ? $page['titre'] : "{$page['titre']} | $nom";
$adresse_page = config('url') . $chemin;
$indexable = site_en_ligne() && ($page['indexable'] ?? true);
$css_page = 'css/pages/' . $page['vue'] . '.css';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?></title>
  <meta name="description" content="<?= e($page['description']) ?>">
<?php if (!$indexable): ?>
  <meta name="robots" content="noindex">
<?php endif ?>
  <link rel="canonical" href="<?= e($adresse_page) ?>">
  <link rel="icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml">
  <meta name="theme-color" content="#00596C">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="fr_FR">
  <meta property="og:site_name" content="<?= e($nom) ?>">
  <meta property="og:title" content="<?= e($titre) ?>">
  <meta property="og:description" content="<?= e($page['description']) ?>">
  <meta property="og:url" content="<?= e($adresse_page) ?>">
  <link rel="preload" href="/assets/polices/manrope.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= asset('css/base.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/mise-en-page.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/composants.css') ?>">
<?php if (is_file(RACINE . "/public/assets/$css_page")): ?>
  <link rel="stylesheet" href="<?= asset($css_page) ?>">
<?php endif ?>
<?php foreach ($page['scripts'] ?? [] as $script): ?>
  <script src="<?= asset("js/$script.js") ?>" defer></script>
<?php endforeach ?>
<?php vue('partiels/donnees-structurees', ['page' => $page]) ?>
</head>
<body>
  <a class="evitement" href="#contenu">Aller au contenu</a>
<?php vue('partiels/entete', ['chemin' => $chemin]) ?>
  <main id="contenu" class="page-<?= e($page['vue']) ?>" tabindex="-1">
<?php vue('pages/' . $page['vue'], $variables) ?>
  </main>
<?php vue('partiels/pied') ?>
</body>
</html>

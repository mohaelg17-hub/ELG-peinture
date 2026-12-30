<?php
$menu = [
    '/prestations/' => 'Prestations',
    '/realisations/' => 'Réalisations',
    '/entreprise/' => "L'entreprise",
    '/zone/' => 'Zone',
];
?>
  <header class="entete">
    <a class="marque" href="/" aria-label="ELG Peinture, accueil"><?php vue('partiels/logo') ?><span>ELG Peinture</span></a>
    <nav aria-label="Menu principal">
      <ul>
<?php foreach ($menu as $lien => $texte): ?>
        <li><a href="<?= $lien ?>"<?= $chemin === $lien ? ' aria-current="page"' : (str_starts_with($chemin, $lien) ? ' aria-current="true"' : '') ?>><?= e($texte) ?></a></li>
<?php endforeach ?>
      </ul>
    </nav>
    <a class="bouton" href="/devis/">Devis</a>
  </header>

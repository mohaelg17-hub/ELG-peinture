<?php // $ici : page actuelle. $liens (facultatif) : [adresse => texte] ?>
<nav class="fil" aria-label="Fil d'Ariane">
  <ol>
    <li><a href="/">Accueil</a></li>
<?php foreach ($liens ?? [] as $lien => $texte): ?>
    <li><a href="<?= e($lien) ?>"><?= e($texte) ?></a></li>
<?php endforeach ?>
    <li aria-current="page"><?= e($ici) ?></li>
  </ol>
</nav>

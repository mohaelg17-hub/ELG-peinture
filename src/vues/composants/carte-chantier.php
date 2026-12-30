<?php // $adresse, $c : le chantier. $niveau : h2 ou h3 ?>
<article class="carte">
  <?php vue('composants/image-chantier', ['c' => $c]) ?>
  <<?= $niveau ?>><a href="/realisations/<?= e($adresse) ?>/"><?= e($c['titre']) ?></a></<?= $niveau ?>>
  <p><?= e("{$c['type']}, {$c['surface']}, {$c['duree']}") ?></p>
</article>

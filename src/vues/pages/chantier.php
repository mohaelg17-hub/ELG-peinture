<?php // $c : le chantier, depuis src/donnees/chantiers/ ?>
<div class="cadre haut">
  <?php vue('composants/fil-ariane', ['liens' => ['/realisations/' => 'Réalisations'], 'ici' => $c['commune']]) ?>
  <h1><?= e($c['titre']) ?></h1>
</div>
<section class="photos" aria-label="Avant et après">
<?php foreach (['avant' => 'Avant', 'apres' => 'Après'] as $cle => $nom): ?>
  <figure>
    <?php if ($c[$cle]): ?><?= photo($c[$cle], true) ?><?php else: ?><div class="vide">Photo <?= mb_strtolower($nom) ?> travaux</div><?php endif ?>

    <figcaption<?= $cle === 'avant' ? ' class="noir"' : '' ?>><?= $nom ?></figcaption>
  </figure>
<?php endforeach ?>
</section>
<section class="cadre bloc">
  <dl>
<?php foreach (['Commune' => 'commune', 'Travaux' => 'type', 'Surface' => 'surface', 'Durée' => 'duree', 'Finition' => 'finition'] as $nom => $cle): ?>
    <div><dt><?= $nom ?></dt><dd><?= e($c[$cle]) ?></dd></div>
<?php endforeach ?>
  </dl>
  <div class="texte-long">
    <h2>L'état de départ</h2><p><?= e($c['depart']) ?></p>
    <h2>Le travail réalisé</h2><p><?= e($c['travail']) ?></p>
    <h2>Le résultat</h2><p><?= e($c['resultat']) ?></p>
  </div>
<?php if ($c['galerie']): ?>
  <div class="galerie"><?php foreach ($c['galerie'] as $image) echo photo($image) ?></div>
<?php endif ?>
</section>
<?php if ($c['avis']): ?>
<section class="sombre bloc">
  <div class="cadre"><h2>L'avis du client</h2><blockquote><p><?= e($c['avis']['texte']) ?></p><footer><?= e($c['avis']['auteur']) ?></footer></blockquote></div>
</section>
<?php endif ?>
<?php vue('composants/appel-devis', ['titre' => 'Un projet du même type ?', 'texte' => 'Décrivez vos travaux et joignez vos photos.', 'travaux' => $c['prestation']]) ?>

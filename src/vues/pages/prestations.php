<section class="cadre haut">
  <?php vue('composants/fil-ariane', ['ici' => 'Prestations']) ?>
  <h1>Nos travaux de peinture</h1>
  <div class="lignes">
<?php foreach (donnees('prestations') as $adresse => $p): ?>
    <div class="deux">
      <h2><?= e($p['nom']) ?></h2>
      <div><p><?= e($p['resume']) ?></p><a class="lien-fort" href="/prestations/<?= $adresse ?>/">Découvrir&nbsp;: <?= e(mb_strtolower($p['nom'])) ?></a></div>
    </div>
<?php endforeach ?>
  </div>
</section>
<?php vue('composants/appel-devis', ['titre' => 'Vous hésitez ?', 'texte' => 'Décrivez votre situation avec une photo. Nous vous dirons quels travaux conviennent.']) ?>

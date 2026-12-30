<section class="cadre haut">
  <?php vue('composants/fil-ariane', ['ici' => "L'entreprise"]) ?>
  <h1>Une entreprise de peinture en Charente-Maritime</h1>
  <p class="accroche">ELG Peinture réalise des travaux de peinture intérieure, extérieure et de ravalement de façade.</p>
</section>
<section class="cadre bloc">
  <h2>Notre façon de travailler</h2>
  <div class="lignes">
    <div class="deux"><h3>Un devis détaillé</h3><p>Chaque poste est écrit&nbsp;: préparation, produits, nombre de couches et protection des lieux.</p></div>
    <div class="deux"><h3>Des supports préparés</h3><p>La tenue d'une peinture dépend du mur. Nous le réparons avant de le couvrir.</p></div>
    <div class="deux"><h3>Un chantier propre</h3><p>Les sols et les abords sont protégés, et les lieux rangés à la fin.</p></div>
  </div>
</section>
<section class="sombre bloc">
  <div class="cadre deux">
    <h2>Assurances</h2>
    <div><p>Assurance décennale&nbsp;: <?= info('assureur', 'ASSUREUR') ?>.</p><p>Zone couverte&nbsp;: <?= info('assurance_zone', 'ZONE COUVERTE') ?>.</p></div>
  </div>
</section>
<?php vue('composants/appel-devis', ['titre' => 'Parlons de vos travaux', 'texte' => 'Décrivez-les en ligne, avec vos photos.']) ?>

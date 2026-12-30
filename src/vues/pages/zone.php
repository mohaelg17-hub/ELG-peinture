<section class="cadre haut">
  <?php vue('composants/fil-ariane', ['ici' => "Zone d'intervention"]) ?>
  <h1>Où nous intervenons</h1>
  <p class="accroche">Nous travaillons dans toute la Charente-Maritime. Votre commune n'est pas citée&nbsp;? La liste n'est pas complète&nbsp;: demandez-nous.</p>
  <div class="lignes">
<?php foreach (donnees('zones') as $secteur => $communes): ?>
    <div class="deux"><h2><?= e($secteur) ?></h2><p><?= e($communes) ?></p></div>
<?php endforeach ?>
  </div>
  <h2 class="loin">Dans un département voisin</h2>
  <p>Nous étudions les chantiers plus éloignés au cas par cas, selon leur taille et leur durée. Indiquez la commune dans votre demande.</p>
</section>
<?php vue('composants/appel-devis', ['titre' => 'Votre chantier est-il dans la zone ?', 'texte' => 'Indiquez la commune, nous vous répondons.']) ?>

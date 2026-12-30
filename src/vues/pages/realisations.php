<?php
$chantiers = chantiers();
$types = array_unique(array_column($chantiers, 'type'));
?>
<section class="cadre haut">
  <?php vue('composants/fil-ariane', ['ici' => 'Réalisations']) ?>
  <h1>Nos chantiers</h1>
<?php if (count($types) > 1): ?>
  <div class="filtre" role="group" aria-label="Filtrer par type de travaux" hidden>
    <button type="button" data-type="" aria-pressed="true">Tous</button>
<?php foreach ($types as $type): ?>
    <button type="button" data-type="<?= e($type) ?>" aria-pressed="false"><?= e($type) ?></button>
<?php endforeach ?>
  </div>
<?php endif ?>
  <p class="lecteur" role="status" id="resultat"></p>
<?php if ($chantiers): ?>
  <div class="grille">
<?php foreach ($chantiers as $adresse => $c): ?>
    <div data-type="<?= e($c['type']) ?>"><?php vue('composants/carte-chantier', ['adresse' => $adresse, 'c' => $c, 'niveau' => 'h2']) ?></div>
<?php endforeach ?>
  </div>
<?php else: ?>
  <p>Les photos de nos chantiers seront ajoutées ici. En attendant, <a href="/devis/">décrivez-nous vos travaux</a>.</p>
<?php endif ?>
</section>
<?php vue('composants/appel-devis', ['titre' => 'Un projet du même type ?', 'texte' => 'Décrivez vos travaux et joignez vos photos.']) ?>

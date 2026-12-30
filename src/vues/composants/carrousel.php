<?php // $chantiers : [adresse => chantier]. Comportement : assets/js/carrousel.js ?>
<div class="carrousel" role="group" aria-roledescription="carrousel" aria-label="Chantiers récents">
  <ul class="piste" tabindex="0" aria-label="Chantiers, à faire défiler">
<?php foreach ($chantiers as $adresse => $c): ?>
    <li<?= $adresse === array_key_first($chantiers) ? ' class="actif"' : '' ?>>
      <div class="photo"><?php vue('composants/image-chantier', ['c' => $c]) ?></div>
      <div class="infos">
        <h3><?= e($c['titre']) ?></h3>
        <dl>
<?php foreach (['Travaux' => 'type', 'Commune' => 'commune', 'Surface' => 'surface', 'Durée' => 'duree', 'Finition' => 'finition'] as $nom => $cle): ?>
          <div><dt><?= $nom ?></dt><dd><?= e($c[$cle]) ?></dd></div>
<?php endforeach ?>
        </dl>
        <a href="/realisations/<?= e($adresse) ?>/" aria-label="Voir le chantier : <?= e($c['titre']) ?>">Voir le chantier</a>
      </div>
    </li>
<?php endforeach ?>
  </ul>
<?php if (count($chantiers) > 1): ?>
  <div class="commandes" hidden>
    <button type="button" data-pas="-1" aria-label="Chantier précédent"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4 7 12l8 8"/></svg></button>
    <p role="status">1 sur <?= count($chantiers) ?></p>
    <button type="button" data-pas="1" aria-label="Chantier suivant"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 4 8 8-8 8"/></svg></button>
  </div>
<?php endif ?>
</div>

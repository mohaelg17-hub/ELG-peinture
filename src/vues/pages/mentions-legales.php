<?php $e = donnees('entreprise'); ?>
<div class="cadre bloc texte-long">
  <h1>Mentions légales</h1>
  <h2>Éditeur du site</h2>
  <p>
    <?= e($e['nom']) ?>, <?= info('forme_juridique', 'FORME JURIDIQUE') ?><?= $e['capital'] ? ', au capital de ' . e($e['capital']) : '' ?><br>
    <?= info('rue', 'ADRESSE') ?> <?= e($e['code_postal']) ?> <?= e($e['ville']) ?><br>
    Téléphone&nbsp;: <?= info('telephone', 'TÉLÉPHONE') ?><br>
    E-mail&nbsp;: <?= info('email', 'E-MAIL') ?><br>
    Immatriculation au RNE, SIREN&nbsp;: <?= info('siren', 'NUMÉRO') ?><br>
<?php if ($e['tva']): ?>
    TVA intracommunautaire&nbsp;: <?= e($e['tva']) ?><br>
<?php endif ?>
    Directeur de la publication&nbsp;: <?= info('directeur_publication', 'NOM') ?>

  </p>
  <h2>Hébergeur</h2>
  <p><?= info('hebergeur_nom', 'HÉBERGEUR') ?><br><?= info('hebergeur_adresse', 'ADRESSE') ?><br>Téléphone&nbsp;: <?= info('hebergeur_telephone', 'TÉLÉPHONE') ?></p>
  <h2>Assurance professionnelle</h2>
  <p><?= info('assureur', 'ASSUREUR') ?>, <?= info('assureur_adresse', 'ADRESSE') ?><br>Zone couverte&nbsp;: <?= info('assurance_zone', 'ZONE') ?></p>
  <h2>Médiateur de la consommation</h2>
  <p>En cas de litige non résolu avec l'entreprise, un particulier peut saisir gratuitement&nbsp;: <?= info('mediateur_nom', 'MÉDIATEUR') ?>, <?= info('mediateur_site', 'SITE DU MÉDIATEUR') ?>.</p>
  <h2>Contenus</h2>
  <p>Les textes, dessins et photos de ce site ne peuvent pas être réutilisés sans l'accord de <?= e($e['nom']) ?>.</p>
</div>

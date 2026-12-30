<?php $chantiers = array_slice(chantiers(), 0, 6, true); ?>
<section class="clair">
  <div class="hero">
    <div class="hero-texte">
      <h1>Peintre en bâtiment en Charente-Maritime</h1>
      <p class="accroche">Murs, plafonds, façades et ravalement. Décrivez vos travaux, ajoutez quelques photos, et recevez un devis.</p>
      <div class="boutons">
        <a class="bouton" href="/devis/">Demander un devis</a>
<?php if (lien_telephone()): ?>
        <a class="bouton contour" href="<?= lien_telephone() ?>">Appeler le <?= info('telephone', '') ?></a>
<?php endif ?>
      </div>
    </div>
    <div class="hero-image"><?php vue('composants/avant-apres') ?></div>
  </div>
</section>

<section class="cadre bloc">
  <h2>Nos travaux de peinture</h2>
  <div class="lignes">
<?php foreach (donnees('prestations') as $adresse => $p): ?>
    <div class="deux">
      <h3><?= e($p['nom']) ?></h3>
      <div><p><?= e($p['resume']) ?></p><a class="lien-fort" href="/prestations/<?= $adresse ?>/">Découvrir&nbsp;: <?= e(mb_strtolower($p['nom'])) ?></a></div>
    </div>
<?php endforeach ?>
  </div>
  <p class="pour">Nous travaillons pour les particuliers, les agences, les syndics, les commerces et les collectivités.</p>
</section>

<?php if ($chantiers): ?>
<section class="sombre bloc">
  <div class="cadre"><h2>Chantiers récents</h2></div>
  <?php vue('composants/carrousel', ['chantiers' => $chantiers]) ?>
  <div class="cadre"><a class="lien-fort" href="/realisations/">Voir toutes les réalisations</a></div>
</section>
<?php endif ?>

<section class="cadre bloc">
  <h2>De la demande au chantier terminé</h2>
  <ol class="etapes">
    <li><h3>Vous décrivez les travaux</h3><p>En ligne avec des photos, ou par téléphone.</p></li>
    <li><h3>Nous visitons les lieux</h3><p>Mesures, état des supports et choix des finitions.</p></li>
    <li><h3>Vous recevez le devis</h3><p>Chaque poste est détaillé, sous <?= info('delai_reponse', 'DÉLAI') ?>.</p></li>
    <li><h3>Nous peignons</h3><p>Protection, préparation, peinture, puis visite de fin avec vous.</p></li>
  </ol>
</section>

<?php vue('composants/appel-devis', ['titre' => 'Quels travaux prévoyez-vous ?', 'texte' => 'Trois étapes courtes. Vos photos nous aident à préparer la visite.']) ?>

<section class="cadre bloc deux">
  <h2>Toute la Charente-Maritime, et plus loin</h2>
  <div>
    <p>La Rochelle, Rochefort, Saintes, Royan, l'île de Ré, l'île d'Oléron et les communes autour. Votre chantier est dans un département voisin&nbsp;? Demandez un devis, nous vous dirons si nous pouvons nous déplacer.</p>
    <a class="lien-fort" href="/zone/">Voir la zone d'intervention</a>
  </div>
</section>

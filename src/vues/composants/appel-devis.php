<?php // $titre, $texte. $travaux (facultatif) : type présélectionné dans le formulaire ?>
<section class="appel clair">
  <div class="cadre">
    <div><h2><?= e($titre) ?></h2><p><?= e($texte) ?></p></div>
    <a class="bouton" href="/devis/<?= isset($travaux) ? '?travaux=' . e($travaux) : '' ?>">Demander un devis</a>
  </div>
</section>

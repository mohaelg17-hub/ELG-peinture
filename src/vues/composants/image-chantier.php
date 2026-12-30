<?php
// Photo « après » du chantier $c, ou un dessin tant qu'il n'y a pas de photo.
if ($c['apres']) {
    echo photo($c['apres']);
    return;
}
$dessins = ['ravalement-de-facade' => 'dessin-mur', 'peinture-exterieure' => 'dessin-exterieur', 'peinture-interieure' => 'dessin-interieur'];
?>
<div class="visuel">
  <?php vue('composants/' . $dessins[$c['prestation']], ['legende' => false]) ?>
  <span>Image d'exemple</span>
</div>

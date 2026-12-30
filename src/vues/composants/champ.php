<?php
// Un champ du formulaire de devis : intitulé, aide, saisie et message d'erreur.
// $nom, $label. Facultatifs : $aide, $type, $lignes (zone de texte), $attributs, $valeur, $erreur
$decrit = trim((isset($aide) ? "aide-$nom " : '') . "erreur-$nom");
$communs = "id=\"$nom\" name=\"$nom\" aria-describedby=\"$decrit\" " . ($attributs ?? '') . (empty($erreur) ? '' : ' aria-invalid="true"');
?>
<div class="champ">
  <label for="<?= $nom ?>"><?= e($label) ?></label>
<?php if (isset($aide)): ?>
  <p class="aide" id="aide-<?= $nom ?>"><?= e($aide) ?></p>
<?php endif ?>
<?php if (isset($lignes)): ?>
  <textarea rows="<?= $lignes ?>" <?= $communs ?>><?= htmlspecialchars($valeur ?? '') ?></textarea>
<?php else: ?>
  <input type="<?= $type ?? 'text' ?>" value="<?= htmlspecialchars($valeur ?? '') ?>" <?= $communs ?>>
<?php endif ?>
  <p class="erreur" id="erreur-<?= $nom ?>"<?= empty($erreur) ? ' hidden' : '' ?>><?= e($erreur ?? '') ?></p>
</div>

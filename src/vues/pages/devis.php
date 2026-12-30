<?php
// $erreurs et $valeurs ne sont remplis qu'après un envoi refusé, sans JavaScript.
$erreurs ??= [];
$valeurs ??= [];
$choisi = $valeurs['travaux'] ?? $_GET['travaux'] ?? '';
$types = array_map(fn ($p) => $p['nom'], donnees('prestations')) + ['plusieurs' => 'Plusieurs travaux, ou je ne sais pas encore'];

$champ = function (string $nom, string $label, array $options = []) use ($erreurs, $valeurs) {
    vue('composants/champ', ['nom' => $nom, 'label' => $label, 'valeur' => $valeurs[$nom] ?? '', 'erreur' => $erreurs[$nom] ?? ''] + $options);
};
?>
<div class="cadre page">
  <div class="formulaire">
    <div class="barres" aria-hidden="true" hidden><i></i><i></i><i></i></div>
    <p id="position" hidden></p>
    <h1 id="titre" tabindex="-1">Demander un devis</h1>
<?php if ($erreurs): ?>
    <p class="erreur alerte" role="alert"><?= e($erreurs['envoi'] ?? 'Certains champs sont à corriger ci-dessous. Pensez à ajouter de nouveau vos photos.') ?></p>
<?php endif ?>

    <form id="formulaire-devis" action="/devis/" method="post" enctype="multipart/form-data">
      <fieldset data-titre="Quels travaux prévoyez-vous&nbsp;?">
        <legend>Type de travaux</legend>
        <div class="choix">
<?php foreach ($types as $valeur => $nom): ?>
          <label><input type="radio" name="travaux" value="<?= $valeur ?>" required data-erreur="Choisissez un type de travaux pour continuer." aria-describedby="erreur-travaux"<?= $choisi === $valeur ? ' checked' : '' ?>><span><?= e($nom) ?></span></label>
<?php endforeach ?>
        </div>
        <p class="erreur" id="erreur-travaux"<?= isset($erreurs['travaux']) ? '' : ' hidden' ?>><?= e($erreurs['travaux'] ?? '') ?></p>
        <div class="boutons" data-nav hidden><button type="button" class="bouton" data-suite>Continuer vers les détails</button></div>
      </fieldset>

      <fieldset data-titre="Parlez-nous du chantier">
        <legend>Votre chantier</legend>
<?php
$champ('commune', 'Commune du chantier', ['attributs' => 'required maxlength="100" autocomplete="address-level2" data-erreur="Indiquez la commune du chantier."']);
$champ('surface', 'Surface approximative (facultatif)', ['aide' => 'Par exemple : 80 m², ou deux chambres.', 'attributs' => 'maxlength="100"']);
$champ('description', 'Décrivez vos travaux', ['aide' => 'État actuel, résultat souhaité, date idéale.', 'lignes' => 5, 'attributs' => 'required maxlength="3000" data-erreur="Décrivez vos travaux en une phrase au moins."']);
?>
        <div class="champ">
          <label for="photos">Photos (facultatif)</label>
          <p class="aide" id="aide-photos">5 photos maximum, 8&nbsp;Mo chacune. Une vue d'ensemble et un détail aident beaucoup.</p>
          <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple aria-describedby="aide-photos erreur-photos"<?= isset($erreurs['photos']) ? ' aria-invalid="true"' : '' ?>>
          <p class="erreur" id="erreur-photos"<?= isset($erreurs['photos']) ? '' : ' hidden' ?>><?= e($erreurs['photos'] ?? '') ?></p>
        </div>
        <div class="boutons" data-nav hidden><button type="button" class="bouton" data-suite>Continuer vers vos coordonnées</button><button type="button" class="bouton contour" data-retour>Revenir</button></div>
      </fieldset>

      <fieldset data-titre="Où vous répondre&nbsp;?">
        <legend>Vos coordonnées</legend>
<?php
$champ('nom', 'Votre nom', ['attributs' => 'required maxlength="100" autocomplete="name" data-erreur="Indiquez votre nom."']);
$champ('telephone', 'Téléphone', ['type' => 'tel', 'attributs' => 'required maxlength="25" autocomplete="tel" data-erreur="Saisissez les 10 chiffres de votre numéro."']);
$champ('email', 'E-mail', ['type' => 'email', 'aide' => 'Pour recevoir la confirmation et le devis.', 'attributs' => 'required maxlength="200" autocomplete="email" data-erreur="Saisissez une adresse complète, comme nom@exemple.fr."']);
?>
        <div class="piege" aria-hidden="true"><label for="site_web">Ne pas remplir</label><input id="site_web" name="site_web" tabindex="-1" autocomplete="off"></div>
        <p>Ces informations servent uniquement à traiter votre demande. <a href="/confidentialite/">Lire la politique de confidentialité</a></p>
        <p class="erreur envoi" id="erreur-envoi" role="alert" hidden></p>
        <div class="boutons"><button class="bouton" data-envoi>Envoyer la demande</button><button type="button" class="bouton contour" data-retour hidden>Revenir</button></div>
      </fieldset>
    </form>

    <div id="merci" hidden>
      <p class="accroche">Nous vous répondons sous <?= info('delai_reponse', 'DÉLAI') ?>. Une confirmation part à l'adresse <strong data-r="email"></strong>.</p>
      <dl class="lignes"><div><dt>Travaux</dt><dd data-r="travaux"></dd></div><div><dt>Commune</dt><dd data-r="commune"></dd></div><div><dt>Photos</dt><dd data-r="photos"></dd></div></dl>
      <a class="lien-fort" href="/">Retour à l'accueil</a>
    </div>
  </div>

  <aside class="clair">
    <h2>Vous préférez en parler&nbsp;?</h2>
    <p>Appelez-nous, nous remplirons la demande avec vous.</p>
    <p class="tel"><?php if (lien_telephone()): ?><a href="<?= lien_telephone() ?>"><?= info('telephone', '') ?></a><?php else: ?>[TÉLÉPHONE]<?php endif ?></p>
    <p><?= info('horaires', 'HORAIRES') ?></p>
  </aside>
</div>

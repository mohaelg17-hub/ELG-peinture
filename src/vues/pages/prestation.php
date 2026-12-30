<?php
// $adresse, $p : la prestation, depuis src/donnees/prestations.php
$dessins = ['ravalement-de-facade' => 'dessin-mur', 'peinture-exterieure' => 'dessin-exterieur', 'peinture-interieure' => 'dessin-interieur'];
$chantiers = array_slice(array_filter(chantiers(), fn ($c) => $c['prestation'] === $adresse), 0, 2, true);
?>
<section class="tete clair">
  <div class="tete-texte">
    <?php vue('composants/fil-ariane', ['liens' => ['/prestations/' => 'Prestations'], 'ici' => $p['nom']]) ?>
    <h1><?= e($p['titre']) ?></h1>
    <p class="accroche"><?= e($p['accroche']) ?></p>
    <a class="bouton" href="/devis/?travaux=<?= $adresse ?>">Demander un devis</a>
  </div>
  <div class="tete-image"><?php vue('composants/' . $dessins[$adresse]) ?></div>
</section>

<section class="cadre bloc">
  <h2><?= e($p['titre_signes']) ?></h2>
  <div class="signes">
<?php foreach ($p['signes'] as $signe): ?>
    <div><h3><?= e($signe['titre']) ?></h3><p><?= e($signe['texte']) ?></p></div>
<?php endforeach ?>
  </div>
</section>

<section class="cadre fin">
  <h2>Les étapes de vos travaux</h2>
  <ol class="lignes etapes">
<?php foreach ($p['etapes'] as $etape): ?>
    <li><h3><?= e($etape['titre']) ?></h3><p><?= e($etape['texte']) ?></p></li>
<?php endforeach ?>
  </ol>
</section>

<?php if ($chantiers): ?>
<section class="sombre bloc">
  <div class="cadre">
    <h2>Un chantier de ce type</h2>
    <div class="grille">
<?php foreach ($chantiers as $adresse_chantier => $c) vue('composants/carte-chantier', ['adresse' => $adresse_chantier, 'c' => $c, 'niveau' => 'h3']) ?>
    </div>
  </div>
</section>
<?php endif ?>

<section class="cadre bloc">
  <h2>Questions fréquentes</h2>
  <div class="lignes questions">
<?php foreach ($p['questions'] as $q): ?>
    <details><summary><?= e($q['question']) ?></summary><p><?= e($q['reponse']) ?></p></details>
<?php endforeach ?>
  </div>
</section>
<?php vue('composants/appel-devis', ['titre' => $p['titre_appel'], 'texte' => "Quelques photos suffisent pour commencer. Nous convenons ensuite d'une visite.", 'travaux' => $adresse]) ?>

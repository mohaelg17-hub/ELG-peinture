<?php $e = donnees('entreprise'); ?>
  <footer class="pied">
    <div class="cadre">
      <address>
        <strong><?= e($e['nom']) ?></strong><br>
        <?= info('rue', 'ADRESSE') ?><br>
<?php if ($e['ville']): ?>
        <?= e("{$e['code_postal']} {$e['ville']}") ?><br>
<?php endif ?>
        <?php if (lien_telephone()): ?><a href="<?= lien_telephone() ?>"><?= e($e['telephone']) ?></a><?php else: ?>[TÉLÉPHONE]<?php endif ?>

      </address>
      <p>Assurance décennale&nbsp;: <?= info('assureur', 'ASSUREUR') ?><br>SIREN&nbsp;: <?= info('siren', 'NUMÉRO') ?></p>
      <nav aria-label="Informations légales">
        <ul>
          <li><a href="/mentions-legales/">Mentions légales</a></li>
          <li><a href="/confidentialite/">Confidentialité</a></li>
          <li><a href="/accessibilite/">Accessibilité</a></li>
        </ul>
      </nav>
    </div>
  </footer>

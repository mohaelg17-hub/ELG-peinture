Bonjour,

Nous avons bien reçu votre demande de devis.

Travaux : <?= $type . "\n" ?>
Commune : <?= $v['commune'] . "\n" ?>
Photos reçues : <?= count($fichiers) . "\n" ?>

Nous vous répondons sous <?= donnees('entreprise')['delai_reponse'] ?? '[DÉLAI]' ?>. Pour compléter votre demande, répondez à cet e-mail.

<?= donnees('entreprise')['nom'] . "\n" ?>
<?= donnees('entreprise')['telephone'] ?? '' ?>

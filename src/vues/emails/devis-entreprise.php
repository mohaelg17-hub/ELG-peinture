Nouvelle demande de devis n° <?= $numero . "\n" ?>

Travaux : <?= $type . "\n" ?>
Commune : <?= $v['commune'] . "\n" ?>
Surface : <?= ($v['surface'] ?: 'non précisée') . "\n" ?>
Photos : <?= count($fichiers) . ($joindre ? '' : ' (trop lourdes pour cet e-mail, à voir dans stockage/photos-devis/)') . "\n" ?>

Description :
<?= $v['description'] . "\n" ?>

Nom : <?= $v['nom'] . "\n" ?>
Téléphone : <?= $v['telephone'] . "\n" ?>
E-mail : <?= $v['email'] . "\n" ?>

Répondez à cet e-mail pour écrire directement au client.

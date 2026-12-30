<div class="cadre bloc texte-long">
  <h1>Vos données personnelles</h1>
  <p>Ce site recueille ce que vous écrivez dans la demande de devis. Il ne dépose aucun cookie.</p>
  <h2>Ce que nous recevons</h2>
  <p>Le type de travaux, la commune, la surface, votre description, vos photos, votre nom, votre téléphone et votre e-mail. La surface et les photos sont facultatives. Sans les autres informations, nous ne pouvons pas répondre.</p>
  <p>Une empreinte chiffrée de votre adresse IP est aussi conservée avec la demande, pour bloquer les envois abusifs. L'adresse elle-même n'est pas enregistrée avec la demande.</p>
  <h2>Pourquoi</h2>
  <p>Répondre à votre demande et préparer votre devis. La base légale est l'exécution de mesures prises à votre demande avant un contrat. Pour la protection contre les abus, c'est l'intérêt légitime de l'entreprise.</p>
  <h2>Qui y a accès</h2>
  <p><?= e(donnees('entreprise')['nom']) ?>, responsable du traitement, et son hébergeur <?= info('hebergeur_nom', 'HÉBERGEUR') ?>. Vos informations ne sont ni vendues ni cédées.</p>
  <h2>Combien de temps</h2>
  <p><?= info('conservation_demandes', 'DURÉE DE CONSERVATION') ?>.</p>
  <h2>Vos droits</h2>
  <p>Vous pouvez demander l'accès à vos données, leur correction, leur effacement ou la limitation de leur usage, et vous opposer à leur utilisation. Écrivez à <?= info('email', 'E-MAIL') ?>. Vous pouvez aussi adresser une réclamation à la <a href="https://www.cnil.fr/">CNIL</a>.</p>
</div>

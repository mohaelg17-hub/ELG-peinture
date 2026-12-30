<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

const PIECES_JOINTES_MAX = 15 * 1024 * 1024;

/** Prévient l'entreprise, puis confirme la réception au visiteur. */
function envoyer_emails_devis(int $numero, array $v, array $photos, array $fichiers): void
{
    $type = donnees('prestations')[$v['travaux']]['nom'] ?? 'Plusieurs travaux, ou à préciser';
    $poids = array_sum(array_map('filesize', $fichiers));
    $joindre = $poids <= PIECES_JOINTES_MAX;
    $variables = compact('numero', 'v', 'type', 'fichiers', 'joindre');

    envoyer_email(
        config('email.destinataire'),
        "Demande de devis n° $numero : $type à {$v['commune']}",
        texte_email('devis-entreprise', $variables),
        $v['email'],
        $joindre ? array_combine($fichiers, array_column($photos, 'nom')) : []
    );
    envoyer_email($v['email'], 'Votre demande de devis à ELG Peinture', texte_email('devis-visiteur', $variables), config('email.destinataire'));
}

function texte_email(string $nom, array $variables): string
{
    ob_start();
    vue("emails/$nom", $variables);
    return ob_get_clean();
}

function envoyer_email(string $a, string $sujet, string $texte, string $repondre_a, array $pieces = []): void
{
    $c = config('email');

    // Sans serveur d'envoi (développement), l'e-mail est écrit dans un journal.
    if (!$c['hote']) {
        $entree = sprintf("[%s] À : %s\nSujet : %s\nPièces jointes : %d\n\n%s\n%s\n\n", date('Y-m-d H:i:s'), $a, $sujet, count($pieces), $texte, str_repeat('-', 60));
        file_put_contents(RACINE . '/stockage/journaux/emails.log', $entree, FILE_APPEND | LOCK_EX);
        return;
    }

    foreach (['Exception', 'PHPMailer', 'SMTP'] as $classe) {
        require_once RACINE . "/bibliotheques/PHPMailer/$classe.php";
    }
    $email = new PHPMailer(true);
    $email->isSMTP();
    $email->Host = $c['hote'];
    $email->Port = $c['port'];
    $email->SMTPAuth = $c['utilisateur'] !== '';
    $email->Username = $c['utilisateur'];
    $email->Password = $c['mot_de_passe'];
    $email->SMTPSecure = $c['port'] === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $email->Timeout = 10;
    $email->CharSet = PHPMailer::CHARSET_UTF8;
    $email->setFrom($c['expediteur'], donnees('entreprise')['nom']);
    $email->addAddress($a);
    $email->addReplyTo($repondre_a);
    $email->Subject = $sujet;
    $email->Body = $texte;
    foreach ($pieces as $fichier => $nom) {
        $email->addAttachment($fichier, $nom);
    }
    $email->send();
}

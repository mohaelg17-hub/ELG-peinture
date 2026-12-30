<?php

declare(strict_types=1);

require RACINE . '/src/controleurs/emails.php';

const PHOTOS_MAX = 5;
const PHOTO_POIDS_MAX = 8 * 1024 * 1024;
const PHOTO_FORMATS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
const DEMANDES_PAR_HEURE = 5;
const ERREUR_ENVOI = "La demande n'est pas partie. Vos réponses sont toujours là : réessayez dans un instant, ou appelez-nous.";

/**
 * Traite l'envoi du formulaire. Avec JavaScript, répond en JSON et s'arrête.
 * Sans JavaScript, redirige vers la page de remerciement, ou renvoie les erreurs à afficher.
 */
function recevoir_devis(): array
{
    // PHP vide le formulaire quand les photos dépassent la limite du serveur.
    if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        return refuser(413, ['photos' => 'Vos photos sont trop lourdes. Choisissez-en moins, ou de plus légères.'], []);
    }

    $valeurs = [];
    foreach (['travaux', 'commune', 'surface', 'description', 'nom', 'telephone', 'email', 'site_web'] as $champ) {
        $valeur = $_POST[$champ] ?? '';
        $valeurs[$champ] = is_string($valeur) ? trim(mb_scrub($valeur)) : '';
    }

    // Champ invisible : seul un robot le remplit. On lui laisse croire que l'envoi a marché.
    if ($valeurs['site_web'] !== '') {
        accepter();
    }

    [$photos, $erreur_photos] = lire_photos($_FILES['photos'] ?? null);
    $erreurs = verifier_devis($valeurs);
    if ($erreur_photos) {
        $erreurs['photos'] = $erreur_photos;
    }
    if ($erreurs) {
        return refuser(422, $erreurs, $valeurs);
    }

    $fichiers = [];
    try {
        if (!config('secret')) {
            throw new RuntimeException('Le réglage « secret » est vide dans config/config.php.');
        }
        $empreinte = hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', config('secret'));
        if (demandes_recentes($empreinte) >= DEMANDES_PAR_HEURE) {
            return refuser(429, ['envoi' => 'Vous avez déjà envoyé plusieurs demandes. Réessayez dans une heure, ou appelez-nous.'], $valeurs);
        }
        $numero = enregistrer_devis($valeurs, $photos, $empreinte, $fichiers);
    } catch (Throwable $e) {
        error_log('Demande de devis non enregistrée : ' . $e->getMessage());
        array_map('unlink', array_filter($fichiers, 'is_file'));
        return refuser(500, ['envoi' => ERREUR_ENVOI], $valeurs);
    }

    // La demande est enregistrée : un e-mail en panne ne doit pas la faire échouer.
    try {
        envoyer_emails_devis($numero, $valeurs, $photos, $fichiers);
        bdd()->prepare('UPDATE demandes_devis SET email_envoye = 1 WHERE id = ?')->execute([$numero]);
    } catch (Throwable $e) {
        error_log("Demande n° $numero enregistrée, mais e-mail non envoyé : " . $e->getMessage());
    }
    accepter();
}

/** Vérifie les champs. Renvoie un message par champ en erreur. */
function verifier_devis(array $v): array
{
    $erreurs = [];
    if ($v['travaux'] !== 'plusieurs' && !isset(donnees('prestations')[$v['travaux']])) {
        $erreurs['travaux'] = 'Choisissez un type de travaux pour continuer.';
    }
    if ($v['commune'] === '') {
        $erreurs['commune'] = 'Indiquez la commune du chantier.';
    }
    if ($v['description'] === '') {
        $erreurs['description'] = 'Décrivez vos travaux en une phrase au moins.';
    }
    if ($v['nom'] === '') {
        $erreurs['nom'] = 'Indiquez votre nom.';
    }
    if (!preg_match('/^(0|\+?33|0033)[1-9]\d{8}$/', preg_replace('/[\s.\-()]/u', '', $v['telephone']))) {
        $erreurs['telephone'] = 'Saisissez les 10 chiffres de votre numéro.';
    }
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'Saisissez une adresse complète, comme nom@exemple.fr.';
    }
    foreach (['commune' => 100, 'surface' => 100, 'description' => 3000, 'nom' => 100, 'telephone' => 25, 'email' => 200] as $champ => $max) {
        if (mb_strlen($v[$champ]) > $max) {
            $erreurs[$champ] = "Ce texte est trop long : $max caractères au maximum.";
        }
    }
    return $erreurs;
}

/** Contrôle les photos d'après leur contenu, pas d'après leur nom. Renvoie [photos, erreur]. */
function lire_photos(?array $envoi): array
{
    if (!is_array($envoi['error'] ?? null)) {
        return [[], null];
    }
    $photos = [];
    foreach ($envoi['error'] as $i => $code) {
        if ($code === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $nom = mb_substr(mb_scrub((string) $envoi['name'][$i]), 0, 150);
        if ($code === UPLOAD_ERR_INI_SIZE || $envoi['size'][$i] > PHOTO_POIDS_MAX) {
            return [[], "La photo $nom dépasse 8 Mo. Choisissez-en une plus légère."];
        }
        if ($code !== UPLOAD_ERR_OK || !is_uploaded_file($envoi['tmp_name'][$i])) {
            return [[], "La photo $nom n'est pas arrivée. Ajoutez-la de nouveau."];
        }
        $format = (new finfo(FILEINFO_MIME_TYPE))->file($envoi['tmp_name'][$i]);
        if (!isset(PHOTO_FORMATS[$format]) || !@getimagesize($envoi['tmp_name'][$i])) {
            return [[], 'Choisissez des photos au format JPG, PNG ou WebP.'];
        }
        $photos[] = ['temporaire' => $envoi['tmp_name'][$i], 'nom' => $nom, 'extension' => PHOTO_FORMATS[$format]];
    }
    $total = count($photos);
    return $total > PHOTOS_MAX ? [[], "Vous avez choisi $total photos : gardez-en " . PHOTOS_MAX . ' au maximum.'] : [$photos, null];
}

function demandes_recentes(string $empreinte): int
{
    $requete = bdd()->prepare('SELECT COUNT(*) FROM demandes_devis WHERE empreinte_ip = ? AND cree_le > NOW() - INTERVAL 1 HOUR');
    $requete->execute([$empreinte]);
    return (int) $requete->fetchColumn();
}

/** Enregistre la demande et ses photos ensemble : tout, ou rien. */
function enregistrer_devis(array $v, array $photos, string $empreinte, array &$fichiers): int
{
    $pdo = bdd();
    $pdo->beginTransaction();
    try {
        $pdo->prepare(
            'INSERT INTO demandes_devis (travaux, commune, surface, description, nom, telephone, email, empreinte_ip)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([$v['travaux'], $v['commune'], $v['surface'] ?: null, $v['description'], $v['nom'], $v['telephone'], $v['email'], $empreinte]);
        $numero = (int) $pdo->lastInsertId();

        $ajout = $pdo->prepare('INSERT INTO photos_devis (demande_id, fichier, nom_origine) VALUES (?, ?, ?)');
        foreach ($photos as $photo) {
            // Nom tiré au hasard, dans un dossier que le navigateur ne peut pas ouvrir
            $fichier = bin2hex(random_bytes(16)) . '.' . $photo['extension'];
            $destination = RACINE . "/stockage/photos-devis/$fichier";
            if (!move_uploaded_file($photo['temporaire'], $destination)) {
                throw new RuntimeException('Impossible d\'écrire dans stockage/photos-devis/.');
            }
            $fichiers[] = $destination;
            $ajout->execute([$numero, $fichier, $photo['nom']]);
        }
        $pdo->commit();
        return $numero;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function attend_du_json(): bool
{
    return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
}

function repondre_json(int $code, array $contenu): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($contenu, JSON_UNESCAPED_UNICODE);
    exit;
}

function accepter(): never
{
    attend_du_json() ? repondre_json(201, ['envoye' => true]) : rediriger('/devis/merci/', 303);
}

function refuser(int $code, array $erreurs, array $valeurs): array
{
    if (attend_du_json()) {
        repondre_json($code, ['erreurs' => $erreurs]);
    }
    http_response_code($code);
    return ['erreurs' => $erreurs, 'valeurs' => $valeurs];
}

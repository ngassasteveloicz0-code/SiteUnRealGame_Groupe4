<?php
declare(strict_types=1);

// Enregistre une inscription : participant + jeux choisis.
// Ne produit aucun affichage : il redirige toujours vers inscription.php.

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
require_once __DIR__ . '/../includes/base.php';
require_once __DIR__ . '/../includes/cnx.php';

$retour = $base . '/pages/inscription.php';

/** Mémorise un message (et les valeurs saisies) puis revient au formulaire. */
function revenir(string $url, string $type, array $messages, array $old = []): void
{
    $_SESSION['flash'] = ['type' => $type, 'messages' => $messages, 'old' => $old];
    header('Location: ' . $url);
    exit;
}

/** Lit un champ texte du formulaire (ignore tout ce qui n'est pas une chaîne). */
function champ(string $cle): string
{
    $valeur = $_POST[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

// 1) Seule la méthode POST est acceptée
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: ' . $retour);
    exit;
}

// 2) Jeton anti-CSRF
$attendu = $_SESSION['csrf'] ?? '';
$recu    = $_POST['csrf'] ?? '';
if (!is_string($attendu) || $attendu === '' || !is_string($recu) || !hash_equals($attendu, $recu)) {
    revenir($retour, 'error', ['Session expirée ou formulaire invalide. Merci de réessayer.']);
}

// 3) Lecture des champs
$nom      = champ('nom');
$prenom   = champ('prenom');
$sexe     = champ('sexe');
$dateNais = champ('date_naissance');
$tel      = champ('telephone');
$ville    = champ('ville');
$mail     = champ('mail');

$idsBruts = $_POST['jeux'] ?? [];
$idsBruts = is_array($idsBruts) ? $idsBruts : [];
$ids = [];
foreach ($idsBruts as $valeur) {
    if (is_string($valeur) && ctype_digit($valeur) && (int) $valeur > 0) {
        $ids[] = (int) $valeur;
    }
}
$ids = array_values(array_unique($ids));

// Valeurs à réafficher en cas d'erreur (jamais le jeton)
$old = [
    'nom' => $nom, 'prenom' => $prenom, 'sexe' => $sexe, 'date_naissance' => $dateNais,
    'telephone' => $tel, 'ville' => $ville, 'mail' => $mail, 'jeux' => $ids,
];

// 4) Validation côté serveur (mêmes règles que les contraintes de la base)
$erreurs = [];

if ($nom === '' || mb_strlen($nom) > 50) {
    $erreurs[] = 'Le nom est obligatoire (50 caractères maximum).';
}
if ($prenom === '' || mb_strlen($prenom) > 50) {
    $erreurs[] = 'Le prénom est obligatoire (50 caractères maximum).';
}
if (!in_array($sexe, ['M', 'F'], true)) {
    $erreurs[] = 'Veuillez indiquer votre sexe.';
}

$date = DateTimeImmutable::createFromFormat('!Y-m-d', $dateNais);
if (
    $date === false
    || $date->format('Y-m-d') !== $dateNais
    || $date <= new DateTimeImmutable('1900-01-01')
    || $date > new DateTimeImmutable('today')
) {
    $erreurs[] = 'La date de naissance est invalide.';
}

// Téléphone : on accepte 0231453461, 02 31 45 34 61 ou 02.31.45.34.61
$chiffres = preg_replace('/[ .]/', '', $tel) ?? '';
if (preg_match('/^[0-9]{10}$/', $chiffres) !== 1) {
    $erreurs[] = 'Le numéro de téléphone doit contenir 10 chiffres.';
} else {
    $tel = implode(' ', str_split($chiffres, 2)); // format attendu par la base : 02 31 45 34 61
}

if ($ville === '' || mb_strlen($ville) > 80) {
    $erreurs[] = 'La ville est obligatoire (80 caractères maximum).';
}

$arobase = strrpos($mail, '@');
if (
    $mail === ''
    || mb_strlen($mail) > 100
    || filter_var($mail, FILTER_VALIDATE_EMAIL) === false
    || $arobase === false
    || !str_contains(substr($mail, $arobase), '.')
) {
    $erreurs[] = "L'adresse e-mail est invalide.";
}

if ($ids === [] || count($ids) > 50) {
    $erreurs[] = 'Cochez au moins un jeu de rôle.';
} else {
    // Chaque jeu choisi doit exister (le nombre de "?" est calculé, aucune valeur n'est collée dans le SQL)
    $marqueurs = implode(',', array_fill(0, count($ids), '?'));
    $verif = $pdo->prepare("SELECT id_jeu FROM jeux_roles WHERE id_jeu IN ($marqueurs)");
    $verif->execute($ids);
    if (count($verif->fetchAll(PDO::FETCH_COLUMN)) !== count($ids)) {
        $erreurs[] = 'Un des jeux choisis n\'existe pas.';
    }
}

if ($erreurs !== []) {
    revenir($retour, 'error', $erreurs, $old);
}

// 5) Enregistrement : tout ou rien (transaction)
try {
    $pdo->beginTransaction();

    $ajoutParticipant = $pdo->prepare(
        'INSERT INTO participants (nom, prenom, sexe, date_naissance, telephone, ville, mail)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $ajoutParticipant->execute([$nom, $prenom, $sexe, $dateNais, $tel, $ville, $mail]);
    $idParticipant = (int) $pdo->lastInsertId();

    $ajoutJeu = $pdo->prepare('INSERT INTO jouer (id_participant, id_jeu) VALUES (?, ?)');
    foreach ($ids as $idJeu) {
        $ajoutJeu->execute([$idParticipant, $idJeu]);
    }

    $pdo->commit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ((int) ($e->errorInfo[1] ?? 0) === 1062) { // doublon sur le mail (colonne UNIQUE)
        revenir($retour, 'error', ['Cette adresse e-mail est déjà inscrite.'], $old);
    }
    error_log('Inscription impossible : ' . $e->getMessage()); // détail dans le journal, pas à l'écran
    revenir($retour, 'error', ["Une erreur est survenue, l'inscription n'a pas été enregistrée."], $old);
}

// 6) Succès : nouveau jeton, message de confirmation
$_SESSION['csrf'] = bin2hex(random_bytes(32));
revenir($retour, 'success', ['Merci, votre inscription est enregistrée !']);

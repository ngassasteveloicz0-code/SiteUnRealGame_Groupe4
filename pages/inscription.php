<?php
declare(strict_types=1);

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
require_once __DIR__ . '/../includes/cnx.php';

// Jeux proposés (lecture seule, requête préparée)
$stmt = $pdo->prepare('SELECT id_jeu, nom_jeu, theme_jeu FROM jeux_roles ORDER BY nom_jeu');
$stmt->execute();
$jeux = $stmt->fetchAll();

// Jeton anti-CSRF : vérifié par traitement_inscription.php
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Message + anciennes valeurs après une redirection (Post/Redirect/Get)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$old     = is_array($flash) ? ($flash['old'] ?? []) : [];
$oldJeux = array_map('intval', is_array($old['jeux'] ?? null) ? $old['jeux'] : []);

// Échappe tout texte affiché (protège contre les injections de script, XSS)
if (!function_exists('h')) {
    function h(mixed $valeur): string
    {
        return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Inscription</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
        <link href="../style/style.css" rel="stylesheet">

    </head>
    <body>
        <?php
            include '../includes/header.php';
            echo $header;
        ?>

        <main class="container my-4" style="max-width: 720px;">
            <h1 class="h3 mb-3">Inscription au festival UnReal Games</h1>

            <?php if (is_array($flash) && !empty($flash['messages'])): ?>
                <div class="alert <?= ($flash['type'] ?? '') === 'success' ? 'alert-success' : 'alert-danger' ?>" role="alert">
                    <?php if (count($flash['messages']) === 1): ?>
                        <?= h($flash['messages'][0]) ?>
                    <?php else: ?>
                        <ul class="mb-0">
                            <?php foreach ($flash['messages'] as $message): ?>
                                <li><?= h($message) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form id="form-inscription" action="traitement_inscription.php" method="post">
                <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom"
                               maxlength="50" required autocomplete="family-name"
                               value="<?= h($old['nom'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom"
                               maxlength="50" required autocomplete="given-name"
                               value="<?= h($old['prenom'] ?? '') ?>">
                    </div>

                    <div class="col-12">
                        <span class="form-label d-block">Sexe</span>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sexe" id="sexe-f" value="F" required
                                   <?= ($old['sexe'] ?? '') === 'F' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="sexe-f">Femme</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sexe" id="sexe-m" value="M" required
                                   <?= ($old['sexe'] ?? '') === 'M' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="sexe-m">Homme</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="date_naissance" class="form-label">Date de naissance</label>
                        <input type="date" class="form-control" id="date_naissance" name="date_naissance"
                               min="1900-01-02" max="<?= h(date('Y-m-d')) ?>" required autocomplete="bday"
                               value="<?= h($old['date_naissance'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="telephone" class="form-label">Téléphone</label>
                        <input type="tel" class="form-control" id="telephone" name="telephone"
                               maxlength="14" required autocomplete="tel" placeholder="02 31 45 34 61"
                               pattern="(?:[0-9]{2}[ .]?){4}[0-9]{2}"
                               title="10 chiffres, par exemple 02 31 45 34 61"
                               value="<?= h($old['telephone'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="ville" class="form-label">Ville</label>
                        <input type="text" class="form-control" id="ville" name="ville"
                               maxlength="80" required autocomplete="address-level2"
                               value="<?= h($old['ville'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="mail" class="form-label">Adresse e-mail</label>
                        <input type="email" class="form-control" id="mail" name="mail"
                               maxlength="100" required autocomplete="email"
                               value="<?= h($old['mail'] ?? '') ?>">
                    </div>

                    <fieldset class="col-12">
                        <legend class="h5 mt-2">Jeux de rôle (au moins un)</legend>
                        <?php foreach ($jeux as $jeu): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="jeux[]"
                                       id="jeu-<?= (int) $jeu['id_jeu'] ?>" value="<?= (int) $jeu['id_jeu'] ?>"
                                       <?= in_array((int) $jeu['id_jeu'], $oldJeux, true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="jeu-<?= (int) $jeu['id_jeu'] ?>">
                                    <?= h($jeu['nom_jeu']) ?>
                                    <small class="text-muted">(<?= h($jeu['theme_jeu']) ?>)</small>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </fieldset>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Je m'inscris</button>
                    </div>
                </div>
            </form>
        </main>

        <?php
            include '../includes/footer.php';
            echo $footer;
        ?>
        <script src="<?= h($base) ?>/js/validation.js"></script>
    </body>
</html>

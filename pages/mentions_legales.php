<?php
declare(strict_types=1);

/*
 * Page "Mentions légales".
 * Les valeurs ci-dessous sont FICTIVES (site de test pour les cours).
 * Pour les changer : modifier uniquement le tableau $infos.
 */
$infos = [
    'asso_nom'        => 'RPG-PLAYERS',
    'asso_statut'     => 'association loi 1901 (fictive, projet pédagogique BTS SIO)',
    'asso_adresse'    => '12 rue des Dés, 14000 Caen',
    'asso_telephone'  => '01 99 00 12 34',
    'asso_mail'       => 'contact@rpg-players.example.com',
    'directeur'       => 'Jean Dupont, président de l\'association',
    'hebergeur_nom'   => 'HebergeTest SAS (hébergeur fictif)',
    'hebergeur_adr'   => '5 avenue du Serveur, 75000 Paris',
    'hebergeur_tel'   => '01 99 00 56 78',
    'duree_conserv'   => 'jusqu\'à 12 mois après la fin du festival',
    'contact_donnees' => 'donnees@rpg-players.example.com',
    'maj'             => '15 décembre 2026',
];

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
        <title>Mentions Légales</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    </head>
    <body>
        <?php
            include '../includes/header.php';
            echo $header;
        ?>
        <article class="container my-5">
            <h1>Mentions légales</h1>
            <p class="text-muted">Dernière mise à jour : <?= h($infos['maj']) ?></p>

            <h2 class="h4 mt-4">1. Éditeur du site</h2>
            <p>
                Le site « UnReal Games – Festival de Jeux de Rôle » est édité par
                <strong><?= h($infos['asso_nom']) ?></strong>, <?= h($infos['asso_statut']) ?>.<br>
                Siège social : <?= h($infos['asso_adresse']) ?><br>
                Téléphone : <?= h($infos['asso_telephone']) ?><br>
                E-mail : <?= h($infos['asso_mail']) ?>
            </p>

            <h2 class="h4 mt-4">2. Directeur de la publication</h2>
            <p><?= h($infos['directeur']) ?></p>

            <h2 class="h4 mt-4">3. Hébergeur</h2>
            <p>
                <?= h($infos['hebergeur_nom']) ?><br>
                Adresse : <?= h($infos['hebergeur_adr']) ?><br>
                Téléphone : <?= h($infos['hebergeur_tel']) ?>
            </p>

            <h2 class="h4 mt-4">4. Propriété intellectuelle</h2>
            <p>
                Les textes, images, logos et autres éléments du site appartiennent à
                <?= h($infos['asso_nom']) ?> ou à leurs auteurs respectifs. Toute reproduction ou
                réutilisation sans autorisation préalable est interdite.
            </p>

            <h2 class="h4 mt-4">5. Données personnelles</h2>
            <p>
                <strong>Responsable du traitement :</strong> <?= h($infos['asso_nom']) ?>
                (coordonnées ci-dessus).
            </p>
            <p>
                <strong>Données collectées</strong> via le formulaire d'inscription : nom, prénom,
                sexe, date de naissance, numéro de téléphone, ville, adresse e-mail et jeux de rôle
                choisis. Tous les champs sont obligatoires pour pouvoir s'inscrire.
            </p>
            <p>
                <strong>Finalité :</strong> gérer les inscriptions des participants au festival et
                l'organisation des parties de jeux de rôle.
            </p>
            <p>
                <strong>Destinataires :</strong> uniquement les organisateurs du festival habilités.
                Vos données ne sont ni vendues ni cédées à des tiers.
            </p>
            <p>
                <strong>Durée de conservation :</strong> <?= h($infos['duree_conserv']) ?>.
            </p>
            <p>
                <strong>Vos droits :</strong> vous pouvez demander l'accès à vos données, leur
                rectification, leur effacement, la limitation du traitement, vous opposer à celui-ci
                et, selon les cas, demander leur portabilité. Pour cela, écrivez à
                <?= h($infos['contact_donnees']) ?>.
            </p>
            <p>
                Si vous estimez, après nous avoir contactés, que vos droits ne sont pas respectés,
                vous pouvez introduire une réclamation auprès de la
                <a href="https://www.cnil.fr/fr/plaintes" target="_blank" rel="noopener noreferrer">CNIL</a>.
            </p>

            <h2 class="h4 mt-4">6. Cookies</h2>
            <p>
                Le site utilise un seul cookie technique de session (« PHPSESSID »), nécessaire au
                fonctionnement et à la sécurité du formulaire d'inscription (protection contre les
                envois frauduleux et affichage des messages de confirmation). Il ne sert ni à la
                publicité ni au suivi de votre navigation, et est supprimé à la fermeture du
                navigateur. Aucun cookie de mesure d'audience ou de réseau social n'est déposé.
            </p>
        </article>

        <?php
            include '../includes/footer.php';
            echo $footer;
        ?>
    </body>
</html>

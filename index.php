<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Ma première page PHP</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
        <link href="./style/style.css" rel="stylesheet">
    </head>
    <body>
        <?php 
            require_once __DIR__ . '/includes/db.php' ;
            // ici $pdo pour requete

            include 'includes/header.php';
            echo $header;
        ?>
        <main class="container">
            <article class="col-sm3">
                <p>Gilbert Ereshkigal, prépare son prochain festival de jeux de
                    rôle sur table intitulé « UnReal Games », qui se tiendra les 20 et 21 mars 2027 dans les locaux de
                    l'association (ouverture le 20 mars à partir de 10h00).</p>
            </article>
        </main>
        <?php
            include 'includes/footer.php';
            echo $footer;
        ?>
    </body>
</html>
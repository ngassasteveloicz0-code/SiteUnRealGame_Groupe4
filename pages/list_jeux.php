<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Liste des jeux</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    </head>
    <body>
        <?php 
            require_once '../includes/db.php' ;
            // ici $pdo pour requete
            
            include '../includes/header.php';
            echo $header;
        ?>
        <!--Contenu indicatif a supprimer-->
        <article>
            </br>
                <p>Liste des jeux</p>
            </br>


            <?php



                require_once("../includes/cnx.php");
                $resultat = $pdo->query('SELECT * FROM participants');
    
                // Affichage du nombre de lignes retournées
                echo "Nombre de personnes : " . $resultat->rowCount();
                $resultat->closeCursor(); // Fermeture de la requête */







            ?>


        </article>

        <?php
            include '../includes/footer.php';
            echo $footer;
        ?>
    </body>
</html>
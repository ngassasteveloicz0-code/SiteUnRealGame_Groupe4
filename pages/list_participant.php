<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Liste des participants</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    </head>
    <body>
        <?php 
            require_once '../includes/db.php' ;
            // ici $pdo pour requete
            
            include '../includes/header.php';
            echo $header;

            
            // $resultat = $pdo->query('SELECT * FROM participants');
    
            // Affichage du nombre de lignes retournées
            /* echo "Nombre de personnes : " . $resultat->rowCount();
            $resultat->closeCursor(); // Fermeture de la requête */ 
            $resultat = $pdo->query('SELECT nom,prenom,sexe,date_naissance,telephone,ville,mail FROM participants');
           
        ?>
        <!--Contenu indicatif a supprimer-->
        <main class="container my-4">
            <h1 class="mb-4">Catalogue de jeux de rôle</h1>
            <div class="card p-3">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Nom</th>
                        <th>Prénom</th>
                        <th>Genre</th>
                        <th>Date de naissance</th>
                        <th>Téléphone</th>
                        <th>Ville</th>
                        <th>Email</th></tr>
                    </thead>
                    <tbody>
                        <?php
                            while ($donnees = $resultat->fetch()) // Lecture ligne par ligne
                            {
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($donnees['nom']); ?><td>
                                    <td><?php echo htmlspecialchars($donnees['prenom']); ?><td>
                                    <td><?php echo htmlspecialchars($donnees['sexe']); ?><td>
                                    <td><?php echo htmlspecialchars($donnees['date_naissance']); ?><td>
                                    <td><?php echo htmlspecialchars($donnees['telephone']); ?><td>
                                    <td><?php echo htmlspecialchars($donnees['ville']); ?><td>
                                    <td><?php echo htmlspecialchars($donnees['mail']); ?><td>
                                </tr>
                                <?php
                            }
                            $resultat->closeCursor();// Fermeture de la requête
                        ?>     
                   </tbody>
                </table>
            </div>
            </main>
        <?php
            include '../includes/footer.php';
            echo $footer;
        ?>
    </body>
</html>
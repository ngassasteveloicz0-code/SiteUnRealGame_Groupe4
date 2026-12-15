<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Jeux de rôle</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="../style/style.css" rel="stylesheet">
    </head>
    <body>
        <?php 
            require_once '../includes/db.php' ;
            include '../includes/header.php';

            echo $header;  
            $resultat = $pdo->query('SELECT nom_jeu,theme_jeu,`description` FROM jeux_roles');
        ?>

        <main class="container my-4">
        <h1 class="mb-4">Catalogue de jeux de rôle</h1>
        <div class="card p-3">
            <table class="table mb-0">
                <thead>
                    <tr><th>Nom</th><th>Thème</th><th>Description</th></tr>
                </thead>
                <tbody>
                <?php
                    while ($donnees = $resultat->fetch()) // Lecture ligne par ligne
                    {
                    ?>
                    <tr>
                        <td><?php echo ($donnees['nom_jeu']); ?></td>
                        <td><?php echo ($donnees['theme_jeu']); ?></td>
                        <td><?php echo ($donnees['description']); ?></td>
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
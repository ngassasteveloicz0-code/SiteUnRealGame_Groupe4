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


<!--         <label for="jeux-select">Choisissez un jeu&nbsp;:</label>

        <select name="jeux" id="jeux-select">
            <option value="">--Veuillez choisir un jeu--</option>
            <option value="dog">Chien</option>
            <option value="cat">Chat</option>
            <option value="hamster">Hamster</option>
            <option value="parrot">Perroquet</option>
            <option value="spider">Araignée</option>
            <option value="goldfish">Poisson rouge</option>
            
        </select> -->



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

        <!--Include le footer-->
         <?php
            include '../includes/footer.php';
            echo $footer;
        ?>

    </body>
</html>
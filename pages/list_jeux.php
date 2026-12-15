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
        <article>
            </br>

<nav class="navbar">
  <div class="container">
    <a class="navbar-brand" href="#">Jeux de rôle</a>
  </div>
</nav>

<main class="container my-4">
  <h1 class="mb-4">Catalogue de jeux de rôle</h1>
  <div class="card p-3">
    <table class="table mb-0">
      <thead>
        <tr><th>Nom</th><th>Thème</th><th>Description</th></tr>
      </thead>
      <tbody>
        <tr><td>Château Falkenstein</td><td>Steampunk</td><td>Jeu de rôle dans une Europe victorienne alternative mêlant magie, féerie et machines à vapeur.</td></tr>
        <tr><td>L'Appel de Cthulhu</td><td>Horreur</td><td>Enquêtes dans les années 1920 face aux horreurs cosmiques de H.P. Lovecraft.</td></tr>
        <tr><td>Tenebrae</td><td>Fantasy sombre</td><td>Jeu médiéval-fantastique sombre où les personnages affrontent le Mal et leurs propres démons.</td></tr>
        <tr><td>Deadlands</td><td>Western fantastique</td><td>Far West où les morts se relèvent, entre pistoleros, shamans et savants fous.</td></tr>
        <tr><td>WarsaW</td><td>Uchronie</td><td>Jeu se déroulant dans une Varsovie alternative et tourmentée.</td></tr>
        <tr><td>Terra Incognita : Voyages aux pays de nulle part</td><td>Fantasy</td><td>Exploration de contrées inconnues et merveilleuses.</td></tr>
        <tr><td>Cold City</td><td>Guerre froide</td><td>Berlin d'après-guerre, entre espionnage, tensions politiques et phénomènes étranges.</td></tr>
        <tr><td>La Brigade Chimérique (Éditions Sans Détour)</td><td>Super-héros</td><td>Super-héros européens du début du XXe siècle, dans un univers rétrofuturiste.</td></tr>
        <tr><td>Keltia</td><td>Fantasy celtique</td><td>Aventures inspirées des légendes et de la culture celtiques.</td></tr>
        <tr><td>Qin</td><td>Wuxia</td><td>Jeu d'arts martiaux et de légendes dans la Chine antique des Royaumes combattants.</td></tr>
        <tr><td>Aventures dans le Monde Intérieur</td><td>Fantastique</td><td>Voyage dans un monde imaginaire à explorer.</td></tr>
        <tr><td>Yggdrasill</td><td>Mythologie nordique</td><td>Jeu inspiré des mythes vikings et de l'arbre-monde Yggdrasill.</td></tr>
        <tr><td>Les Lames du Cardinal</td><td>Cape et épée</td><td>Intrigues et duels dans la France du XVIIe siècle, au service du Cardinal.</td></tr>
        <tr><td>Magic</td><td>Fantasy</td><td>Jeu de rôle dans l'univers fantasy de Magic : plans, mages et créatures.</td></tr>
      </tbody>
    </table>
  </div>
</main>

<footer>
  <div class="container">
    Catalogue de jeux de rôle · <a href="#">Haut de page</a>
  </div>
</footer>

</body>
</html>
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
<?php 
    require_once __DIR__ . '/includes/db.php' ;
    // ici $pdo pour requete
    
    $header = '
    <nav>
        <ul class="nav justify-content-center mt-5">
            <li class="nav-item">
                <a class="nav-link" href="/prod/index.php">Accueil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link"  href="/prod/pages/list_jeux.php">Jeux</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/prod/pages/list_participant.php">Utilisateurs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/prod/pages/inscription.php">Inscription</a>
            </li>
        </ul>
    </nav>
    ';
?>
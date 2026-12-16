<?php
// Fichiers communs : session, connexion DB, en-tête/pied de page.
session_start();

function db() {
    // Compte applicatif sur-privilégié (voir db/init.sql).
    $c = @mysqli_connect('db', 'webapp', 'webapp123', 'app');
    if (!$c) {
        die('Erreur de connexion à la base : ' . mysqli_connect_error());
    }
    mysqli_set_charset($c, 'utf8mb4');
    return $c;
}

function est_connecte() { return isset($_SESSION['user']); }
function est_admin()    { return est_connecte() && $_SESSION['role'] === 'admin'; }

function entete($titre) {
    $u = est_connecte() ? $_SESSION['user'] : null;
    echo '<!doctype html><html lang="fr"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . $titre . ' — ShopLab</title>';
    echo '<link rel="stylesheet" href="style.css"></head><body>';
    echo '<header><a class="logo" href="index.php">🛒 ShopLab</a><nav>';
    echo '<a href="recherche.php">Recherche</a>';
    echo '<a href="commentaires.php">Livre d\'or</a>';
    echo '<a href="diag.php">Diagnostic</a>';
    if (est_admin()) echo '<a href="admin.php">Admin</a>';
    if ($u) {
        echo '<span class="me">' . htmlspecialchars($u) . '</span>';
        echo '<a href="logout.php">Déconnexion</a>';
    } else {
        echo '<a href="login.php">Connexion</a>';
    }
    echo '</nav></header><main>';
}

function pied() { echo '</main><footer>ShopLab — lab pédagogique, ne pas exposer sur Internet.</footer></body></html>'; }

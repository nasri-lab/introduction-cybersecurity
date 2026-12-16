<?php
// Version CORRIGÉE des fichiers communs.
// - cookie de session HttpOnly + SameSite  -> non lisible par JavaScript (anti vol par XSS)
// - en-tête CSP                            -> défense en profondeur contre l'XSS
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'");

function db() {
    // Le compte 'webapp' a désormais des droits réduits (voir fix-droits.sql).
    $c = @mysqli_connect('db', 'webapp', 'webapp123', 'app');
    if (!$c) die('Erreur de connexion à la base.');   // on n'affiche plus le détail
    mysqli_set_charset($c, 'utf8mb4');
    return $c;
}

function est_connecte() { return isset($_SESSION['user']); }
function est_admin()    { return est_connecte() && $_SESSION['role'] === 'admin'; }

function entete($titre) {
    $u = est_connecte() ? $_SESSION['user'] : null;
    echo '<!doctype html><html lang="fr"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . htmlspecialchars($titre) . ' — ShopLab</title>';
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

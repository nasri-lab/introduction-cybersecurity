<?php
require 'inc.php';

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';

    // ⚠️ VULNÉRABLE : la saisie est concaténée directement dans la requête.
    //    -> injection SQL dans username ET password.
    //    Bypass type :  username =  ' OR '1'='1' --    (laisser le mot de passe vide)
    $sql = "SELECT username, role FROM utilisateurs
            WHERE username = '$u' AND password = '" . md5($p) . "'";

    $c   = db();
    $res = mysqli_query($c, $sql);
    if ($res === false) {
        $erreur = 'Erreur SQL : ' . mysqli_error($c);   // l'erreur aide à monter l'injection
    } elseif ($row = mysqli_fetch_assoc($res)) {
        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header('Location: index.php');
        exit;
    } else {
        $erreur = 'Identifiants invalides.';
    }
}

entete('Connexion');
?>
<h1>Connexion</h1>
<?php if ($erreur): ?><p class="err"><?= $erreur /* affiché brut : voir l'erreur SQL */ ?></p><?php endif; ?>
<form method="post" class="card">
  <p><label>Nom d'utilisateur<br><input type="text" name="username" autofocus></label></p>
  <p><label>Mot de passe<br><input type="password" name="password"></label></p>
  <button type="submit">Se connecter</button>
</form>
<?php pied(); ?>

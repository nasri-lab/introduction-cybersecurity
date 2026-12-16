<?php
require 'inc.php';
$c = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auteur  = est_connecte() ? $_SESSION['user'] : 'anonyme';
    $message = $_POST['message'] ?? '';
    // L'insertion est échappée (le stockage fonctionne, pas de SQLi ici)...
    $a = mysqli_real_escape_string($c, $auteur);
    $m = mysqli_real_escape_string($c, $message);
    mysqli_query($c, "INSERT INTO commentaires (auteur, message) VALUES ('$a', '$m')");
    header('Location: commentaires.php');
    exit;
}

entete('Livre d\'or');
?>
<h1>Livre d'or</h1>
<form method="post" class="card">
  <p><label>Votre message<br><input type="text" name="message" style="max-width:100%" autofocus></label></p>
  <button type="submit">Publier</button>
</form>
<?php
$res = mysqli_query($c, "SELECT auteur, message, cree_le FROM commentaires ORDER BY id DESC");
while ($r = mysqli_fetch_assoc($res)) {
    echo '<div class="card"><strong>' . htmlspecialchars($r['auteur']) . '</strong> ';
    echo '<small>' . $r['cree_le'] . '</small><br>';
    // ⚠️ VULNÉRABLE : le message est affiché TEL QUEL -> XSS stockée.
    //    Combiné au cookie non-HttpOnly, il permet le vol de session.
    echo $r['message'];
    echo '</div>';
}
pied();

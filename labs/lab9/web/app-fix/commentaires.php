<?php
require 'inc.php';
$c = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auteur  = est_connecte() ? $_SESSION['user'] : 'anonyme';
    $message = $_POST['message'] ?? '';
    // ✅ Insertion par requête préparée.
    $st = mysqli_prepare($c, "INSERT INTO commentaires (auteur, message) VALUES (?, ?)");
    mysqli_stmt_bind_param($st, 'ss', $auteur, $message);
    mysqli_stmt_execute($st);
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
    echo '<small>' . htmlspecialchars($r['cree_le']) . '</small><br>';
    // ✅ Échappement à l'affichage : le message est traité comme du texte, pas du HTML.
    echo htmlspecialchars($r['message'], ENT_QUOTES, 'UTF-8');
    echo '</div>';
}
pied();

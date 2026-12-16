<?php
require 'inc.php';
if (!est_admin()) { entete('Admin'); echo '<p class="err">Accès réservé aux administrateurs.</p>'; pied(); exit; }
entete('Admin');
?>
<h1>🔒 Console d'administration</h1>
<div class="card">
  <p class="ok">Bravo, vous êtes dans l'espace admin.</p>
  <p>C'est l'objectif du contournement du formulaire de connexion.</p>
</div>
<h2>Utilisateurs</h2>
<table>
  <tr><th>ID</th><th>Utilisateur</th><th>Hash (MD5)</th><th>Rôle</th></tr>
  <?php
  $res = mysqli_query(db(), "SELECT id, username, password, role FROM utilisateurs");
  while ($r = mysqli_fetch_assoc($res)) {
      echo '<tr><td>' . (int)$r['id'] . '</td><td>' . htmlspecialchars($r['username']) .
           '</td><td><code>' . htmlspecialchars($r['password']) . '</code></td><td>' .
           htmlspecialchars($r['role']) . '</td></tr>';
  }
  ?>
</table>
<?php pied(); ?>

<?php
require 'inc.php';
$cible  = $_POST['cible'] ?? '';
$sortie = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ⚠️ VULNÉRABLE : la cible est passée telle quelle au shell -> injection de commande.
    //    Ex. :  127.0.0.1 ; id
    //           127.0.0.1 ; cat /etc/passwd
    $sortie = shell_exec("ping -c 1 " . $cible . " 2>&1");
}
entete('Diagnostic réseau');
?>
<h1>Diagnostic réseau</h1>
<p>Vérifie qu'une machine répond (ping).</p>
<form method="post" class="card">
  <input type="text" name="cible" value="<?= htmlspecialchars($cible) ?>" placeholder="ex. 127.0.0.1">
  <button type="submit">Tester</button>
</form>
<?php if ($sortie !== null): ?>
  <pre><?= htmlspecialchars($sortie) ?></pre>
<?php endif; ?>
<?php pied(); ?>

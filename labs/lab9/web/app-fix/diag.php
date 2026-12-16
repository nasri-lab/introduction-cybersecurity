<?php
require 'inc.php';
$cible  = $_POST['cible'] ?? '';
$sortie = null;
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ✅ Validation stricte : on n'accepte qu'une IP ou un nom d'hôte simple.
    $valide = filter_var($cible, FILTER_VALIDATE_IP)
           || preg_match('/^[a-zA-Z0-9.-]{1,253}$/', $cible);
    if (!$valide) {
        $erreur = 'Cible invalide : saisissez une adresse IP ou un nom d\'hôte.';
    } else {
        // ✅ Argument échappé : impossible d'enchaîner une seconde commande.
        $sortie = shell_exec('ping -c 1 ' . escapeshellarg($cible) . ' 2>&1');
    }
}
entete('Diagnostic réseau');
?>
<h1>Diagnostic réseau</h1>
<p>Vérifie qu'une machine répond (ping).</p>
<form method="post" class="card">
  <input type="text" name="cible" value="<?= htmlspecialchars($cible) ?>" placeholder="ex. 127.0.0.1">
  <button type="submit">Tester</button>
</form>
<?php if ($erreur): ?><p class="err"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<?php if ($sortie !== null): ?><pre><?= htmlspecialchars($sortie) ?></pre><?php endif; ?>
<?php pied(); ?>

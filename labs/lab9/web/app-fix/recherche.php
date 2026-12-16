<?php
require 'inc.php';
$q = $_GET['q'] ?? '';
$lignes = [];

if ($q !== '') {
    // ✅ Requête préparée : la recherche est un paramètre lié, pas du SQL.
    $st = mysqli_prepare(db(), "SELECT nom, description FROM produits WHERE nom LIKE ?");
    $motif = '%' . $q . '%';
    mysqli_stmt_bind_param($st, 's', $motif);
    mysqli_stmt_execute($st);
    $res = mysqli_stmt_get_result($st);
    while ($r = mysqli_fetch_row($res)) $lignes[] = $r;
}
entete('Recherche');
?>
<h1>Recherche de produits</h1>
<form method="get" class="card">
  <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="ex. clavier">
  <button type="submit">Rechercher</button>
</form>
<?php if ($q !== ''): ?>
  <table>
    <tr><th>Nom</th><th>Description</th></tr>
    <?php foreach ($lignes as $l): ?>
      <tr><td><?= htmlspecialchars($l[0]) ?></td><td><?= htmlspecialchars($l[1]) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$lignes): ?><tr><td colspan="2">Aucun résultat.</td></tr><?php endif; ?>
  </table>
<?php endif; ?>
<?php pied(); ?>

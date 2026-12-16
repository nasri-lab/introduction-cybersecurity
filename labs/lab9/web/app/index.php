<?php require 'inc.php'; entete('Accueil'); ?>
<h1>Bienvenue sur ShopLab</h1>
<div class="card">
  <p>Boutique de démonstration pour le lab <strong>Injection — Hack and Fix</strong>.</p>
  <p>Fonctionnalités à explorer :</p>
  <ul>
    <li><a href="login.php">Connexion</a> — espace membre / admin</li>
    <li><a href="recherche.php">Recherche</a> de produits</li>
    <li><a href="commentaires.php">Livre d'or</a> — laissez un message</li>
    <li><a href="diag.php">Diagnostic</a> — tester la connectivité d'une machine</li>
  </ul>
</div>
<?php if (est_connecte()): ?>
  <p class="ok">Connecté en tant que <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>
     (rôle : <?= htmlspecialchars($_SESSION['role']) ?>).</p>
<?php endif; ?>
<?php pied(); ?>

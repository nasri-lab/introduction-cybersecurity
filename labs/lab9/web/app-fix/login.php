<?php
require 'inc.php';

$c = db();

// La table `tentatives` est créée par fix-droits.sql (le compte applicatif
// n'a plus le droit CREATE). Compteur par IP : résiste au brute force scripté,
// qui repart d'une session neuve à chaque essai.
$cle = $_SERVER['REMOTE_ADDR'] ?? 'inconnu';
$now = time();

function etat_tentatives($c, $cle) {
    $st = mysqli_prepare($c, "SELECT echecs, verrou_jusqu FROM tentatives WHERE cle=?");
    mysqli_stmt_bind_param($st, 's', $cle);
    mysqli_stmt_execute($st);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
    mysqli_stmt_close($st);
    return [(int)($row['echecs'] ?? 0), (int)($row['verrou_jusqu'] ?? 0)];
}

function enregistre_echec($c, $cle) {
    mysqli_query($c, "INSERT INTO tentatives (cle, echecs) VALUES ('" .
        mysqli_real_escape_string($c, $cle) . "', 1)
        ON DUPLICATE KEY UPDATE echecs = echecs + 1,
        verrou_jusqu = IF(echecs + 1 >= 5, " . (time() + 60) . ", verrou_jusqu)");
}

function reset_tentatives($c, $cle) {
    $st = mysqli_prepare($c, "DELETE FROM tentatives WHERE cle=?");
    mysqli_stmt_bind_param($st, 's', $cle);
    mysqli_stmt_execute($st);
    mysqli_stmt_close($st);
}

list($echecs, $verrou) = etat_tentatives($c, $cle);
$captcha_requis = $echecs >= 3;
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($verrou > $now) {
        http_response_code(429);
        $erreur = 'Trop de tentatives. Compte verrouillé ' . ($verrou - $now) . ' s.';
    } elseif ($captcha_requis &&
              (int)($_POST['captcha'] ?? -1) !== (int)($_SESSION['captcha_rep'] ?? -2)) {
        $erreur = 'Captcha incorrect.';
        enregistre_echec($c, $cle);
    } else {
        $u = $_POST['username'] ?? '';
        $p = $_POST['password'] ?? '';
        // ✅ Requête préparée : la saisie est une donnée, jamais du code SQL.
        $st = mysqli_prepare($c, "SELECT username, role, password FROM utilisateurs WHERE username = ?");
        mysqli_stmt_bind_param($st, 's', $u);
        mysqli_stmt_execute($st);
        $res = mysqli_stmt_get_result($st);
        $row = mysqli_fetch_assoc($res);

        // ✅ Vérification bcrypt (hash salé), jamais de comparaison MD5.
        if ($row && password_verify($p, $row['password'])) {
            reset_tentatives($c, $cle);
            session_regenerate_id(true);           // anti fixation de session
            $_SESSION['user'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            header('Location: index.php');
            exit;
        }
        $erreur = 'Identifiants invalides.';
        enregistre_echec($c, $cle);
    }
    list($echecs, $verrou) = etat_tentatives($c, $cle);
    $captcha_requis = $echecs >= 3;
}

// Génère une question de captcha si nécessaire.
if ($captcha_requis) {
    $a = random_int(1, 9); $b = random_int(1, 9);
    $_SESSION['captcha_rep'] = $a + $b;
    $captcha_q = "$a + $b = ?";
}

entete('Connexion');
?>
<h1>Connexion</h1>
<?php if ($erreur): ?><p class="err"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<form method="post" class="card">
  <p><label>Nom d'utilisateur<br><input type="text" name="username" autofocus></label></p>
  <p><label>Mot de passe<br><input type="password" name="password"></label></p>
  <?php if ($captcha_requis): ?>
    <p><label>Vérification : <?= $captcha_q ?><br><input type="text" name="captcha"></label></p>
  <?php endif; ?>
  <button type="submit">Se connecter</button>
</form>
<?php pied(); ?>

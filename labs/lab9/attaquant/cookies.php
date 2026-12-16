<?php
// Vue des cookies récoltés.
header('Content-Type: text/plain; charset=utf-8');
$f = __DIR__ . '/cookies.log';
$contenu = is_file($f) ? file_get_contents($f) : '';
echo $contenu === '' ? "(aucun cookie reçu pour l'instant)\n" : $contenu;

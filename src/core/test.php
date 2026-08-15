<?php

require_once  dirname(__DIR__ ). '/src/core/Database.php';

use Src\Core\Database;

$db = Database::getInstance();

$resultat = $db->query(
    "SELECT * FROM produits",
    false
);

var_dump($resultat);
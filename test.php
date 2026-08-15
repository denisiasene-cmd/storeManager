<?php

require_once __DIR__ . '/src/core/Database.php';
require_once __DIR__ . '/src/Model/Repository/FournisseurRepository.php';

use src\Model\Repository\FournisseurRepository;

$repository = new FournisseurRepository();

$fournisseurs = $repository->getAllFournisseur();

echo "<pre>";
var_dump($fournisseurs);
echo "</pre>";
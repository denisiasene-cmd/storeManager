<?php

require_once dirname(__DIR__) . "/controller/POSController.php";

require_once __DIR__ . '/src/Model/Repository/FournisseurRepository.php';
require_once __DIR__ . '/src/Model/Repository/ProduitRepository.php';
require_once __DIR__ . '/src/Service/VenteService.php';
require_once __DIR__ . '/src/Controller/POSController.php';

use src\core\SessionManager;
use src\Controller\POSController;


$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {

    case '/':
        index();
        break;


    default:
        http_response_code(404);
        echo "Page introuvable";
        break;
}



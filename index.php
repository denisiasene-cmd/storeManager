<?php
require_once __DIR__ . '/src/core/Database.php';
require_once __DIR__ . '/src/core/SessionManager.php';
require_once __DIR__ . '/src/Model/Repository/ClientRepository.php';
require_once __DIR__ . '/src/Model/Repository/FournisseurRepository.php';
require_once __DIR__ . '/src/Model/Repository/ProduitRepository.php';
require_once __DIR__ . '/src/Service/VenteService.php';
require_once __DIR__ . '/src/Controller/POSController.php';

use src\core\SessionManager;
use src\Controller\POSController;


SessionManager::start();

if (!SessionManager::isConnected()) {
    SessionManager::login([
        'id' => 1,
        'nom_complet' => 'Amadou Diop',
        'id_role' => 1
    ]);
}

$controller = new POSController();

$action = isset($_GET['action']) ? trim($_GET['action']) : 'index';

if ($action === 'validerVente' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->validerVente();
} else {
    $controller->index();
}

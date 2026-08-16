<?php

namespace src\Controller;

use src\Service\VenteService;
use src\core\SessionManager;
use Exception;

class POSController 
{
    private VenteService $venteService;

    public function __construct() 
    {
        $this->venteService = new VenteService();
    }

  public function index(): void 
{
    if (!SessionManager::isConnected()) {
        header('Location: /login.php?erreur=Veuillez vous connecter');
        exit;
    }

    $clients    = $this->venteService->getListeClients();
    $produits   = $this->venteService->getListeProduits();
    $historique = $this->venteService->getHistoriqueVentes();

    $total_encaisse      = 0;
    $detteclient_encours = 0;
    $total_ventes        = count($historique);
    
    foreach ($historique as $vente) {
        if ($vente['statut_reglement'] === 'CREDIT' || $vente['statut_reglement'] === 'AVANCE (CREDIT)') {
            $detteclient_encours += (float)$vente['total_facture'];
        } else {
            $total_encaisse += (float)$vente['total_facture'];
        }
    }

    require_once dirname(__DIR__) . '/Views/pos/index.php';
}
    public function validerVente(): void 
    {
        try {
            if (!SessionManager::isConnected()) {
                header('Location: /login.php?erreur=Session expirée');
                exit;
            }
            $clientId      = isset($_POST['client_id']) ? (int)$_POST['client_id'] : 0;
            $modeReglement = isset($_POST['mode_reglement']) ? trim($_POST['mode_reglement']) : 'Cash';
            $montantVerse  = isset($_POST['montant_verse']) ? (float)$_POST['montant_verse'] : 0.0;

            $panier = isset($_POST['produits']) ? $_POST['produits'] : [];

            if ($clientId === 0) {
                throw new Exception("Veuillez selectionner un client acheteur.");
            }
            if (empty($panier)) {
                throw new Exception("Votre panier de vente est vide.");
            }

            $this->venteService->validerVente($panier, $clientId, $montantVerse, $modeReglement);

            header('Location: /index.php?succes=' . urlencode("Vente enregistree avec succes"));
            exit;

        } catch (Exception $e) {
            header('Location: /index.php?erreur=' . urlencode($e->getMessage()));
            exit;
        }
    }
}

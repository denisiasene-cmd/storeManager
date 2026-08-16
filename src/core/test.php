<?php
require_once dirname(__DIR__) . '/core/Database.php';
require_once dirname(__DIR__) . '/Model/Repository/ClientRepository.php';
require_once dirname(__DIR__) . '/Model/Repository/FournisseurRepository.php';
require_once dirname(__DIR__) . '/Model/Repository/ProduitRepository.php'; // <-- Ligne corrigée !
require_once dirname(__DIR__) . '/Service/VenteService.php';


use src\Service\VenteService;

$venteService = new VenteService();

echo "<h1>🧪 Lancement des tests de validation du VenteService</h1>";

echo "<h3>1. Test d'une vente normale (2 Bidons d'huile payés en Cash)...</h3>";
try {
    $panierTest = [
        [
            'id_produit' => 1, 
            'quantite'   => 2  
        ]
    ];

    $resultat = $venteService->validerVente($panierTest, 1, 16000.00, 'Cash');

    echo "<p style='color: green; font-weight: bold;'>✅ VENTE RÉUSSIE !</p>";
    echo "<pre>ID de la commande générée : " . $resultat['commande_id'] . "</pre>";
    echo "<p>Vérifie ta base : le stock de l'huile doit avoir diminué de 2 unités.</p>";

} catch (Exception $e) {
    echo "<p style='color: red;'> Erreur inattendue : " . $e->getMessage() . "</p>";
}

echo "<hr>";


echo "<h3>2. Test de la sécurité anti-fraude (Achat de 500 Bidons d'huile)...</h3>";
try {
    $panierTropGros = [
        [
            'id_produit' => 1,
            'quantite'   => 500
        ]
    ];

    $venteService->validerVente($panierTropGros, 1, 50000.00, 'Cash');
    echo "<p style='color: red; font-weight: bold;'> ÉCHEC : Le service a accepté la vente alors que le stock est insuffisant !</p>";

} catch (Exception $e) {
    echo "<p style='color: green; font-weight: bold;'>✅ SÉCURITÉ VALIDÉE : Le service a bien bloqué la vente.</p>";
    echo "<p style='color: blue;'>Message reçu du service : " . $e->getMessage() . "</p>";
}

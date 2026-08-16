<?php

namespace src\Service;

use src\core\Database;
use src\Model\Repository\ClientRepository;
use src\Repository\ProduitRepository;
use Exception;
use InvalidArgumentException;
use RuntimeException;

class VenteService
{
    private Database $db;
    private ProduitRepository $produitRepository;
    private ClientRepository $clientRepository;

    public function __construct() 
    {
        $this->db = Database::getInstance();
        $this->produitRepository = new ProduitRepository();
        $this->clientRepository = new ClientRepository();
    }

    
    public function getListeClients(): array 
    {
        return $this->clientRepository->getAllClient();
    }

    public function getListeProduits(): array 
    {
        return $this->produitRepository->getAllProduit();
    }

  
    public function getHistoriqueVentes(): array 
    {
        $sql = "SELECT 
                    com.id,
                    CONCAT('CMD-', com.id) AS code_commande,
                    c.nom,
                    c.prenom,
                    c.telephone,
                    SUM(lc.quantite * lc.prix_vendeur) AS total_facture,
                    CASE 
                        WHEN com.total >= SUM(lc.quantite * lc.prix_vendeur) THEN 'AVANCE (CREDIT)'
                        ELSE 'CREDIT'
                    END AS statut_reglement
                FROM commandes com
                INNER JOIN clients c ON com.id_client = c.id
                INNER JOIN ligne_commandes lc ON lc.id_commande = com.id
                GROUP BY com.id, c.nom, c.prenom, c.telephone, com.total
                ORDER BY com.id DESC";
        return $this->db->query($sql, false);
    }

   
    public function validerVente(array $panier, ?int $clientId, float $montantVerse, string $modePaiement = 'Cash'): array
    {
        if (empty($panier)) {
            throw new InvalidArgumentException("Le panier ne peut pas être vide.");
        }
        if ($montantVerse < 0) {
            throw new InvalidArgumentException("Le montant versé ne peut pas être négatif.");
        }

        $pdo = $this->db->getConnection();
        $pdo->beginTransaction();

        try {
            $lignesValidees = [];
            $totalVente = 0.0;

            foreach ($panier as $ligne) {
                $produitId = (int) $ligne['id_produit'];
                $quantite  = (int) $ligne['quantite'];

                if ($quantite <= 0) {
                    throw new InvalidArgumentException("Quantité invalide pour le produit #$produitId.");
                }

                $produit = $this->produitRepository->findById($produitId);
                if (!$produit) {
                    throw new RuntimeException("Produit #$produitId introuvable dans le catalogue.");
                }

                if ($produit['quantite_stock'] < $quantite) {
                    throw new RuntimeException(
                        "Stock insuffisant pour \"{$produit['nom']}\" (disponible : {$produit['quantite_stock']}, demandé : $quantite)."
                    );
                }

                $sousTotal = (float)$produit['prix_vendeur'] * $quantite;
                $totalVente += $sousTotal;

                $lignesValidees[] = [
                    'id_produit'   => $produitId,
                    'nom'          => $produit['nom'],
                    'quantite'     => $quantite,
                    'prix_unit'    => (float)$produit['prix_vendeur'],
                    'sous_total'   => $sousTotal,
                ];
            }

            $resteAPayer = $totalVente - $montantVerse;
            if ($resteAPayer < 0) {
                $resteAPayer = 0.0;
            }

            $client = null;
            if ($clientId !== null) {
                $client = $this->clientRepository->findById($clientId);
                if (!$client) {
                    throw new RuntimeException("Client #$clientId introuvable.");
                }
            }

            if ($resteAPayer > 0) {
                if ($client === null) {
                    throw new RuntimeException("Une vente à crédit nécessite obligatoirement un client identifié.");
                }

                $sqlDette = "SELECT COALESCE(SUM(montant_restant), 0) AS dette_actuelle FROM dettes WHERE id_client = :id";
                $detteRes = $this->db->executeQuery($sqlDette, ['id' => $client['id']], true);
                $detteActuelle = (float)$detteRes['dette_actuelle'];
                
                $nouvelEncours = $detteActuelle + $resteAPayer;
                $limiteCredit = (float)$client['limite_credit'];

                if ($nouvelEncours > $limiteCredit) {
                    throw new RuntimeException(
                        "Limite de crédit dépassée pour {$client['nom']} {$client['prenom']} : " .
                        "dette actuelle {$detteActuelle} F + nouveau crédit {$resteAPayer} F " .
                        "> limite maximale autorisée de {$limiteCredit} F."
                    );
                }
            }

            foreach ($lignesValidees as $ligneValidee) {
                $ok = $this->produitRepository->decrementerStock($ligneValidee['id_produit'], $ligneValidee['quantite']);

                if (!$ok) {
                    throw new RuntimeException(
                        "Conflit de stock ou modification parallèle détectée pour \"{$ligneValidee['nom']}\"."
                    );
                }
            }

            $sqlCmd = "INSERT INTO commandes (id_client, id_personnel, mode_reglement, total, date_commande)
                       VALUES (:id_client, 1, :mode_reglement, :total, NOW())";
            
            $this->db->prepare($sqlCmd, [
                'id_client'      => $client ? $client['id'] : null,
                'mode_reglement' => $modePaiement,
                'total'          => $totalVente
            ]);

            $commandeId = (int)$pdo->lastInsertId('commandes_id_seq');

            if ($commandeId === 0) {
                throw new RuntimeException("Échec de la génération de la commande principale.");
            }

            $sqlLigne = "INSERT INTO ligne_commandes (id_commande, id_produit, quantite, prix_vendeur)
                         VALUES (:id_commande, :id_produit, :quantite, :prix_vendeur)";

            foreach ($lignesValidees as $ligneValidee) {
                $this->db->prepare($sqlLigne, [
                    'id_commande'  => $commandeId,
                    'id_produit'   => $ligneValidee['id_produit'],
                    'quantite'     => $ligneValidee['quantite'],
                    'prix_vendeur' => $ligneValidee['prix_unit']
                ]);
            }

            if ($resteAPayer > 0) {
                $sqlCreerDette = "INSERT INTO dettes (montant_initial, montant_restant, date_creation, id_client)
                                  VALUES (:montant, :montant, CURRENT_DATE, :id_client)";
                $this->db->prepare($sqlCreerDette, [
                    'montant'   => $resteAPayer,
                    'id_client' => $client['id']
                ]);
            }

            $pdo->commit();

            return [
                'commande_id'   => $commandeId,
                'total'         => $totalVente,
                'reste_a_payer' => $resteAPayer,
            ];

        } catch (Exception $e) {
            if ($pdo && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}

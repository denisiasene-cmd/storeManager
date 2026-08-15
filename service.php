<?php

namespace src\Service;

use src\core\Database;
use Exception;

class CaisseService {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * 1. Charger tous les clients pour la liste déroulante du formulaire
     */
    public function getListeClients(): array {
        $sql = "SELECT id, nom, prenom, telephone, limite_credit FROM clients ORDER BY nom ASC, prenom ASC";
        return $this->db->query($sql, false);
    }

    /**
     * 2. Charger les produits en stock pour alimenter le panier de vente
     */
    public function getListeProduits(): array {
        $sql = "SELECT id, nom, prix_vendeur, quantite_stock FROM produits WHERE quantite_stock > 0 ORDER BY nom ASC";
        return $this->db->query($sql, false);
    }

    /**
     * 3. Charger l'historique complet pour le grand tableau de droite (Calcul du montant réel et du statut)
     */
    public function getHistoriqueVentes(): array {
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

    /**
     * 4. Récupérer un produit par son ID pour vérifier ses informations (Prix et Stock réel)
     */
    public function getProduitById(int $idProduit): array|bool {
        $sql = "SELECT prix_vendeur, quantite_stock, nom FROM produits WHERE id = :id";
        return $this->db->executeQuery($sql, ['id' => $idProduit], true);
    }

    /**
     * 5. Récupérer les informations de crédit d'un client ainsi que ses dettes impayées en cours
     */
    public function getCreditInfosClient(int $idClient): array {
        // A. Récupération de la limite de crédit autorisée
        $sqlClient = "SELECT limite_credit FROM clients WHERE id = :id";
        $client = $this->db->executeQuery($sqlClient, ['id' => $idClient], true);
        $limite = $client ? (float)$client['limite_credit'] : 0.00;

        // B. Récupération du cumul de ses dettes non remboursées
        $sqlDette = "SELECT COALESCE(SUM(montant_restant), 0) AS dette_actuelle FROM dettes WHERE id_client = :id";
        $detteRes = $this->db->executeQuery($sqlDette, ['id' => $idClient], true);
        $detteActuelle = $detteRes ? (float)$detteRes['dette_actuelle'] : 0.00;

        return [
            'limite_credit'  => $limite,
            'dette_actuelle' => $detteActuelle
        ];
    }

    /**
     * 6. Créer la commande principale globale
     */
    public function insererCommandePrincipale(int $idClient, int $idPersonnel, string $modeReglement, float $total): int {
        $sql = "INSERT INTO commandes (id_client, id_personnel, mode_reglement, total, date_commande)
                VALUES (:id_client, :id_personnel, :mode_reglement, :total, NOW())";
        
        $this->db->prepare($sql, [
            'id_client'      => $idClient,
            'id_personnel'   => $idPersonnel,
            'mode_reglement' => $modeReglement,
            'total'          => $total
        ]);

        return (int)$this->db->getConnection()->lastInsertId();
    }

    /**
     * 7. Insérer un produit dans la table ligne_commandes
     */
    public function insererLigneCommande(int $idCommande, int $idProduit, int $quantite, float $prixVendeur): void {
        $sql = "INSERT INTO ligne_commandes (id_commande, id_produit, quantite, prix_vendeur)
                VALUES (:id_commande, :id_produit, :quantite, :prix_vendeur)";
        
        $this->db->prepare($sql, [
            'id_commande'  => $idCommande,
            'id_produit'   => $idProduit,
            'quantite'     => $quantite,
            'prix_vendeur' => $prixVendeur
        ]);
    }

    /**
     * 8. Décrémenter la quantité d'un produit en stock
     */
    public function soustraireStockProduit(int $idProduit, int $quantite): void {
        $sql = "UPDATE produits SET quantite_stock = quantite_stock - :quantite WHERE id = :id_produit";
        $this->db->prepare($sql, [
            'quantite'   => $quantite,
            'id_produit' => $idProduit
        ]);
    }

    /**
     * 9. Créer une fiche de dette pour le client
     */
    public function enregistrerDetteClient(int $idClient, float $montant): void {
        $sql = "INSERT INTO dettes (montant_initial, montant_restant, date_creation, id_client)
                VALUES (:montant, :montant, CURRENT_DATE, :id_client)";
        $this->db->prepare($sql, [
            'montant'   => $montant,
            'id_client' => $idClient
        ]);
    }

    /**
     * 🌟 FONCTION MAÎTRESSE : Gère la cinématique de vente sécurisée sous transaction unique
     */
    public function validerNouvelleVente(array $data): bool {
        $pdo = $this->db->getConnection();
        
        try {
            $pdo->beginTransaction();

            $idClient      = $data['commande']['id_client'];
            $idPersonnel   = $data['commande']['id_personnel'];
            $modeReglement = $data['commande']['mode_reglement'];
            $totalFacture  = $data['commande']['total'];

            // A. CONTROLE DE LA LIMITE DE CRÉDIT (Règles métiers POS)
            if ($modeReglement !== 'Cash') {
                $credit = $this->getCreditInfosClient($idClient);
                
                // Si la nouvelle facture cumulée dépasse le plafond autorisé, échec immédiat
                if (($credit['dette_actuelle'] + $totalFacture) > $credit['limite_credit']) {
                    throw new Exception("Vente refusée : Le client dépasse sa limite de crédit autorisée (" . $credit['limite_credit'] . " FCFA).");
                }
            }

            // B. CONTROLE ANTI-FRAUDE SUR LES STOCKS DU PANIER
            foreach ($data['lignes'] as $ligne) {
                $produit = $this->getProduitById($ligne['id_produit']);

                if (!$produit) {
                    throw new Exception("Erreur : Un produit du panier n'existe pas.");
                }

                if ($produit['quantite_stock'] < $ligne['quantite']) {
                    throw new Exception("Stock insuffisant pour le produit : " . $produit['nom']);
                }
            }

            // C. INSERTION DE LA COMMANDE GLOBALE
            $idCommande = $this->insererCommandePrincipale($idClient, $idPersonnel, $modeReglement, $totalFacture);

            if ($idCommande === 0) {
                throw new Exception("Erreur lors de la génération du numéro de commande.");
            }

            // D. ENREGISTREMENT DU PANIER D'ARTICLES ET DESTRUCTION DES STOCKS VENDUS
            foreach ($data['lignes'] as $ligne) {
                $this->insererLigneCommande($idCommande, $ligne['id_produit'], $ligne['quantite'], $ligne['prix_vendeur']);
                $this->soustraireStockProduit($ligne['id_produit'], $ligne['quantite']);
            }

            // E. AUTOMATISATION DU DOSSIER DE DETTE (Si payé par Wave ou Orange Money)
            if ($modeReglement === 'Wave' || $modeReglement === 'Orange Money') {
                $this->enregistrerDetteClient($idClient, $totalFacture);
            }

            $pdo->commit();
            return true;

        } catch (Exception $e) {
            if ($pdo && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}

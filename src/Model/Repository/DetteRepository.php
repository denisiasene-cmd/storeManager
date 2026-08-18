<?php
namespace src\Model\Repository;

use src\core\Database;

class DetteRepository {

    private Database $database;

    public function __construct() {
        $this->database = Database::getInstance();
    } 
    public function getAllDettes(): array {
        $sql = "SELECT 
                    CONCAT('#DT-', d.id) AS id_dette,
                    CONCAT('#CMD-', com.id) AS id_commande,
                    d.id AS id_dette_brut,
                    d.montant_initial AS montant_du,
                    d.montant_restant AS reste_du,
                    (d.montant_initial - d.montant_restant) AS montant_verse,
                    CASE 
                        WHEN d.montant_restant = 0 THEN 'SOLDEE'
                        ELSE 'NON SOLDE'
                    END AS statut,
                    d.date_creation,
                    c.nom,
                    c.prenom,
                    c.telephone
                FROM dettes d
                JOIN clients c ON d.id_client = c.id
                JOIN commandes com ON com.id_client = c.id AND com.date_commande::date = d.date_creation
                ORDER BY d.date_creation DESC;";

        return $this->database->query($sql, false);
    }

    public function getStatistiquesDettes(): array {
        $sql = "SELECT 
                    COALESCE(SUM(montant_restant), 0) AS creance_active,
                    COUNT(DISTINCT id_client) AS total_clients_debiteurs
                FROM dettes 
                WHERE montant_restant > 0;";
                
        return $this->database->query($sql, true);
    }

    public function getArticlesParCommande(int $idCommande): array {
        $sql = "SELECT 
                    p.nom, 
                    lc.prix_vendeur, 
                    lc.quantite,
                    (lc.prix_vendeur * lc.quantite) AS sous_total 
                FROM ligne_commandes lc
                JOIN produits p ON lc.id_produit = p.id
                WHERE lc.id_commande = :id_commande;";
                
        return $this->database->prepare($sql, ['id_commande' => $idCommande])->fetchAll(\PDO::FETCH_ASSOC);
    }
    public function getPaiementsParDette(int $idDette): array {
        $sql = "SELECT 
                    p.montant,
                    p.date_paiement,
                    p.mode_paiement 
                FROM paiements p
                WHERE p.id_dette = :id_dette
                ORDER BY p.date_paiement DESC;";
                
        return $this->database->prepare($sql, ['id_dette' => $idDette])->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function saveRemboursement(float $montant, string $modePaiement, int $idDette): int {
        $sql = "INSERT INTO paiements (montant, mode_paiement, id_dette) 
                VALUES (:montant, :mode_paiement, :id_dette);";
                
        return $this->database->executeUpdate($sql, [
            'montant' => $montant,
            'mode_paiement' => $modePaiement,
            'id_dette' => $idDette
        ]);
    }

    public function modifierMontantRestant(int $idDette, float $nouveauMontantRestant): int {
        $sql = "UPDATE dettes 
                SET montant_restant = :montant_restant 
                WHERE id = :id;";
                
        return $this->database->executeUpdate($sql, [
            'montant_restant' => $nouveauMontantRestant,
            'id' => $idDette
        ]);
    }
    public function getTotalRecouvrement(){
        $sql = "SELECT SUM(montant_initial - montant_restant ) AS total_recouvrement FROM dettes;";
        return $this->database->query($sql);
    }

}

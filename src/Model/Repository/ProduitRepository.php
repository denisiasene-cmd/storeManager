<?php

// namespace src\Repository;

// use src\core\Database;

// class ProduitRepository
// {
//     private Database $database;

//     public function __construct()
//     {
//         $this->database = Database::getInstance();
//     }

//     public function getValeurTotale(): array
//     {
//         $sql = "SELECT SUM(prix_vendeur * quantite_stock) AS valeur_totale FROM produits";
//         return $this->database->query($sql);
//     }

//     public function getTotalreference(): array
//     {
//         $sql = "SELECT COUNT(*) AS total FROM produits";
//         return $this->database->query($sql);
//     }

//     public function getAllProduit(): array
//     {
//         $sql = "SELECT * FROM produits ORDER BY nom ASC";
//         return $this->database->query($sql, false);
//     }

//     public function chercherProduit(string $recherche): array
//     {
//         $sql = "SELECT * FROM produits WHERE nom LIKE :recherche ORDER BY nom ASC";
//         return $this->database->executeQuery($sql, [':recherche' => "%$recherche%"], false);
//     }

//     public function createProduit(array $data): int
//     {
//         $sql = "INSERT INTO produits (nom, prix_achat, prix_vendeur, quantite_stock, id_fournisseur)
//                 VALUES (:nom, :prix_achat, :prix_vendeur, :quantite_stock, :id_fournisseur)";

//         return $this->database->executeUpdate($sql, [
//             ':nom' => $data['nom'],
//             ':prix_achat' => $data['prix_achat'],
//             ':prix_vendeur' => $data['prix_vendeur'],
//             ':quantite_stock' => $data['quantite_stock'],
//             ':id_fournisseur' => $data['id_fournisseur']
//         ]);
//     }
//    public function findById(int $id): array|bool
// {
//     $sql = "SELECT id, nom, prix_vendeur, quantite_stock FROM produits WHERE id = :id LIMIT 1";
//     return $this->database->executeQuery($sql, [':id' => $id], true);
// }
//     public function decrementerStock(int $id, int $quantite): bool
//     {
//         $sql = "UPDATE produits SET quantite_stock = quantite_stock - :quantite WHERE id = :id";
//         $lignesAffectees = $this->database->executeUpdate($sql, [
//             ':id' => $id,
//             ':quantite' => $quantite
//         ]);
//         return $lignesAffectees > 0;
//     }
// }




namespace src\Repository;

use src\core\Database;
use src\Model\Entity\Produit;
use src\Model\Entity\Fournisseur;

class ProduitRepository
{
    
    public static function getValeurTotale(): float
    {
        $sql = "SELECT SUM(prix_vendeur * quantite_stock) AS valeur_totale FROM produits";
        $result = Database::query($sql, true);
        
        return $result ? (float)$result['valeur_totale'] : 0.0;
    }

   
    public static function getTotalreference(): int
    {
        $sql = "SELECT COUNT(*) AS total FROM produits";
        $result = Database::query($sql, true);
        
        return $result ? (int)$result['total'] : 0;
    }

    public static function getAllProduit(): array
    {
        $sql = "SELECT p.*, f.nom_entreprise, f.telephone, f.email, f.password 
                FROM produits p
                JOIN fournisseurs f ON p.id_fournisseur = f.id
                ORDER BY p.nom ASC";
        $rows = Database::query($sql, false);

        $produits = [];
        foreach ($rows as $row) {
            $fournisseur = new Fournisseur(
                $row['nom_entreprise'],
                $row['telephone'],
                $row['email'],
                $row['password']
            );

            $produits[] = new Produit(
                $row['nom'],
                (float)$row['prix_achat'],
                (float)$row['prix_vendeur'], 
                (int)$row['quantite_stock'],
                $fournisseur
            );
        }

        return $produits;
    }

    public static function chercherProduit(string $recherche): array
    {
        $sql = "SELECT p.*, f.nom_entreprise, f.telephone, f.email, f.password 
                FROM produits p
                JOIN fournisseurs f ON p.id_fournisseur = f.id
                WHERE p.nom LIKE :recherche 
                ORDER BY p.nom ASC";
                
        $rows = Database::executeQuery($sql, [':recherche' => "%$recherche%"], false);

        $produits = [];
        foreach ($rows as $row) {
            $fournisseur = new Fournisseur(
                $row['nom_entreprise'],
                $row['telephone'],
                $row['email'],
                $row['password']
            );

            $produits[] = new Produit(
                $row['nom'],
                (float)$row['prix_achat'],
                (float)$row['prix_vendeur'],
                (int)$row['quantite_stock'],
                $fournisseur
            );
        }

        return $produits;
    }

    public static function createProduit(Produit $produit, int $idFournisseurTechnical): int
    {
        $sql = "INSERT INTO produits (nom, prix_achat, prix_vendeur, quantite_stock, id_fournisseur)
                VALUES (:nom, :prix_achat, :prix_vendeur, :quantite_stock, :id_fournisseur)";

        return Database::executeUpdate($sql, [
            ':nom'            => $produit->getNom(),
            ':prix_achat'     => $produit->getPrixAchat(),
            ':prix_vendeur'   => $produit->getPrixVente(), 
            ':quantite_stock' => $produit->getQuantiteStock(),
            ':id_fournisseur' => $idFournisseurTechnical
        ]);
    }

    public static function findById(int $id): ?Produit
    {
        $sql = "SELECT p.*, f.nom_entreprise, f.telephone, f.email, f.password 
                FROM produits p 
                JOIN fournisseurs f ON p.id_fournisseur = f.id
                WHERE p.id = :id LIMIT 1";
                
        $row = Database::executeQuery($sql, [':id' => $id], true);

        if (!$row) {
            return null;
        }

        $fournisseur = new Fournisseur(
            $row['nom_entreprise'],
            $row['telephone'],
            $row['email'],
            $row['password']
        );

        return new Produit(
            $row['nom'],
            (float)$row['prix_achat'],
            (float)$row['prix_vendeur'],
            (int)$row['quantite_stock'],
            $fournisseur
        );
    }

    public static function decrementerStock(int $id, int $quantite): bool
    {
        $sql = "UPDATE produits SET quantite_stock = quantite_stock - :quantite WHERE id = :id";
        $lignesAffectees = Database::executeUpdate($sql, [
            ':id'       => $id,
            ':quantite' => $quantite
        ]);
        
        return $lignesAffectees > 0;
    }
}

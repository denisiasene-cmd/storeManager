<?php

namespace src\Repository;

use src\core\Database;

class ProduitRepository
{
    private Database $database;

    public function __construct()
    {
        $this->database = Database::getInstance();
    }

    public function getValeurTotale(): array
    {
        $sql = "SELECT SUM(prix_vendeur * quantite_stock) AS valeur_totale FROM produits";
        return $this->database->query($sql);
    }

    public function getTotalreference(): array
    {
        $sql = "SELECT COUNT(*) AS total FROM produits";
        return $this->database->query($sql);
    }

    public function getAllProduit(): array
    {
        $sql = "SELECT * FROM produits ORDER BY nom ASC";
        return $this->database->query($sql, false);
    }

    public function chercherProduit(string $recherche): array
    {
        $sql = "SELECT * FROM produits WHERE nom LIKE :recherche ORDER BY nom ASC";
        return $this->database->executeQuery($sql, [':recherche' => "%$recherche%"], false);
    }

    public function createProduit(array $data): int
    {
        $sql = "INSERT INTO produits (nom, prix_achat, prix_vendeur, quantite_stock, id_fournisseur)
                VALUES (:nom, :prix_achat, :prix_vendeur, :quantite_stock, :id_fournisseur)";

        return $this->database->executeUpdate($sql, [
            ':nom' => $data['nom'],
            ':prix_achat' => $data['prix_achat'],
            ':prix_vendeur' => $data['prix_vendeur'],
            ':quantite_stock' => $data['quantite_stock'],
            ':id_fournisseur' => $data['id_fournisseur']
        ]);
    }

   
   public function findById(int $id): array|bool
{
    $sql = "SELECT id, nom, prix_vendeur, quantite_stock FROM produits WHERE id = :id LIMIT 1";
    return $this->database->executeQuery($sql, [':id' => $id], true);
}


   
    public function decrementerStock(int $id, int $quantite): bool
    {
        $sql = "UPDATE produits SET quantite_stock = quantite_stock - :quantite WHERE id = :id";
        $lignesAffectees = $this->database->executeUpdate($sql, [
            ':id' => $id,
            ':quantite' => $quantite
        ]);
        return $lignesAffectees > 0;
    }
}

<?php

namespace src\Model\Repository;

use src\core\Database;

class FournisseurRepository
{
    private Database $database;

    public function __construct()
    {
        $this->database = Database::getInstance();
    }

    public function getTotalFournisseur(): array
    {
        $sql = "SELECT COUNT(*) AS total
                FROM fournisseurs";

        return $this->database->query($sql);
    }

    public function getAllFournisseur(): array
    {
        $sql = "SELECT *
                FROM fournisseurs
                ORDER BY nom_entreprise ASC";

        return $this->database->query($sql, false);
    }

    public function createFournisseur(array $data): int
    {
        $sql = "INSERT INTO fournisseurs
                (nom_entreprise, telephone, adresse)
                VALUES
                (:nom_entreprise, :telephone, :adresse)";

        return $this->database->executeUpdate(
            $sql,
            [
                ':nom_entreprise' => $data['nom_entreprise'],
                ':telephone' => $data['telephone'],
                ':adresse' => $data['adresse']
            ]
        );
    }
}
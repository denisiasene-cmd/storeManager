<?php

// namespace src\Model\Repository;

// use src\core\Database;

// class FournisseurRepository
// {
//     private Database $database;

//     public function __construct()
//     {
//         $this->database = Database::getInstance();
//     }

//     public function getTotalFournisseur(): array
//     {
//         $sql = "SELECT COUNT(*) AS total FROM fournisseurs";
//         return $this->database->query($sql);
//     }

//     public function getAllFournisseur(): array
//     {
//         $sql = "SELECT * FROM fournisseurs ORDER BY nom_entreprise ASC";
//         return $this->database->query($sql, false);
//     }

//     public function createFournisseur(array $data): int
//     {
//         $sql = "INSERT INTO fournisseurs (nom_entreprise, telephone, email, password)
//                 VALUES (:nom_entreprise, :telephone, :email, :password)";

//         return $this->database->executeUpdate($sql, [
//             ':nom_entreprise' => $data['nom_entreprise'],
//             ':telephone' => $data['telephone'],
//             ':email' => $data['email'],
//             ':password' => $data['password']
//         ]);
//     }
// }


namespace src\Model\Repository;

use src\core\Database;
use src\Model\Entity\Fournisseur;

class FournisseurRepository
{
    public static function getTotalFournisseur(): int
    {
        $sql = "SELECT COUNT(*) AS total FROM fournisseurs";
        $result = Database::query($sql, true); 
        
        return $result ? (int)$result['total'] : 0;
    }

    public static function getAllFournisseur(): array
    {
        $sql = "SELECT * FROM fournisseurs ORDER BY nom_entreprise ASC";
        $fournis = Database::query($sql, false); 

        $fournisseurs = [];
        foreach ($fournis as $fournis) {
            $fournisseurs[] = new Fournisseur(
                $fournis['nom_entreprise'],
                $fournis['telephone'],
                $fournis['email'],
                $fournis['password']
            );
        }

        return $fournisseurs;
    }

    public static function createFournisseur(Fournisseur $fournisseur): int
    {
        $sql = "INSERT INTO fournisseurs (nom_entreprise, telephone, email, password)
                VALUES (:nom_entreprise, :telephone, :email, :password)";

        return Database::executeUpdate($sql, [
            ':nom_entreprise' => $fournisseur->getNomEntreprise(),
            ':telephone'      => $fournisseur->getTelephone(),
            ':email'          => $fournisseur->getEmail(),
            ':password'       => $fournisseur->getPassword()
        ]);
    }
}

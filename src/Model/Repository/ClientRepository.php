<?php

// namespace src\Model\Repository;

// use src\core\Database;

// class ClientRepository
// {
//     private Database $database;

//     public function __construct()
//     {
//         $this->database = Database::getInstance();
//     }

//     public function getTotalClient(): array
//     {
//         $sql = "SELECT COUNT(*) AS total FROM clients";
//         return $this->database->query($sql);
//     }

//     public function getAllClient(): array
//     {
//         $sql = "SELECT * FROM clients ORDER BY nom ASC, prenom ASC";
//         return $this->database->query($sql, false);
//     }

//     public function createClient(array $data): int
//     {
//         $sql = "INSERT INTO clients (nom, prenom, telephone, email, password, limite_credit)
//                 VALUES (:nom, :prenom, :telephone, :email, :password, :limite_credit)";

//         return $this->database->executeUpdate($sql, [
//             ':nom' => $data['nom'],
//             ':prenom' => $data['prenom'],
//             ':telephone' => $data['telephone'],
//             ':email' => $data['email'],
//             ':password' => $data['password'],
//             ':limite_credit' => $data['limite_credit']
//         ]);
//     }

//     public function findById(int $id): array|bool
//     {
//         $sql = "SELECT * FROM clients WHERE id = :id LIMIT 1";
//         return $this->database->executeQuery($sql, [':id' => $id], true);
//     }
// }

namespace src\Model\Repository;

use src\core\Database;
use src\Model\Entity\Client;

class ClientRepository
{
  
    public static function getTotalClient(): int
    {
        $sql = "SELECT COUNT(*) AS total FROM clients";
        $result = Database::query($sql, true); 
        
        return $result ? (int)$result['total'] : 0;
    }

   
    public static function getAllClient(): array
    {
        $sql = "SELECT * FROM clients ORDER BY nom ASC, prenom ASC";
         $clientels = Database::query($sql, false); 

        $clients = [];
        foreach ( $clientels as  $clientel) {
            $clients[] = new Client(
                 $clientel['nom'],
                 $clientel['prenom'],
                 $clientel['telephone'],
                 $clientel['email'],
                 $clientel['password'],
                (float) $clientel['limite_credit']
            );
        }

        return $clients;
    }

  
    public static function createClient(Client $client): int
    {
        $sql = "INSERT INTO clients (nom, prenom, telephone, email, password, limite_credit)
                VALUES (:nom, :prenom, :telephone, :email, :password, :limite_credit)";

        return Database::executeUpdate($sql, [
            ':nom'           => $client->getNom(),
            ':prenom'        => $client->getPrenom(),
            ':telephone'     => $client->getTelephone(),
            ':email'         => $client->getEmail(),
            ':password'      => $client->getPassword(),
            ':limite_credit' => $client->getLimiteCredit()
        ]);
    }

    
    public static function findById(int $id): ?Client
    {
        $sql = "SELECT * FROM clients WHERE id = :id LIMIT 1";
        $clientel= Database::executeQuery($sql, [':id' => $id], true);

        if ( $clientel) {
            return null;
        }

        return new Client(
             $clientel['nom'],
             $clientel['prenom'],
             $clientel['telephone'],
             $clientel['email'],
             $clientel['password'],
            (float) $clientel['limite_credit']
        );
    }
}

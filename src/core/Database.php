<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?Database $instance = null;

    private PDO $connection;

    private function __construct()
    {
        try {
         
            $this->connection = new PDO(
                "pgsql:host=localhost;port=5432;dbname=store_manager",
                "postgres",
                "sene"
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {

            $this->connection = $this->connectSQLite();
        }
    }

    private function connectSQLite(): PDO
    {
        $path = dirname(__DIR__, 2) . "/erp.db";

        $pdo = new PDO("sqlite:" . $path);

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        return $pdo;
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
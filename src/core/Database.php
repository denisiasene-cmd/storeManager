<?php

namespace src\core;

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

            $this->connection->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $e) {
            $this->connection = $this->connectSQLite();
        }
    }

    private function connectSQLite(): PDO
    {
        $path = __DIR__ . "/database/erp.db";

        $pdo = new PDO("sqlite:" . $path);

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $pdo->setAttribute(
            PDO::ATTR_DEFAULT_FETCH_MODE,
            PDO::FETCH_ASSOC
        );

        $pdo->exec('PRAGMA foreign_keys = ON;');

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

    public function query(string $sql, bool $single = true): array
    {
        $query = $this->connection->query($sql);

        return $single
            ? $query->fetch()
            : $query->fetchAll();
    }

    public function prepare(string $sql, array $datas)
    {
        $statement = $this->connection->prepare($sql);
        $statement->execute($datas);

        return $statement;
    }

    public function executeQuery(
        string $sql,
        array $datas,
        bool $single = true
    ): array {
        $statement = $this->prepare($sql, $datas);

        return $single
            ? $statement->fetch()
            : $statement->fetchAll();
    }

    public function executeUpdate(
        string $sql,
        array $datas
    ): int {
        $statement = $this->prepare($sql, $datas);

        return $statement->rowCount();
    }
}


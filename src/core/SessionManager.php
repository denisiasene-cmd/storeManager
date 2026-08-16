<?php

namespace src\core;

class SessionManager 
{
    public static function start(): void 
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    public static function login(array $personnel): void 
    {
        self::start();
        $_SESSION['vendeur'] = [
            'id' => (int)$personnel['id'],
            'nom_complet' => $personnel['nom_complet'],
            'id_role' => (int)$personnel['id_role']
        ];
    }

    public static function isConnected(): bool 
    {
        self::start();
        return isset($_SESSION['vendeur']);
    }

    public static function getVendeurId(): int 
    {
        self::start();
        return isset($_SESSION['vendeur']['id']) ? $_SESSION['vendeur']['id'] : 0;
    }
    public static function logout(): void 
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }
}

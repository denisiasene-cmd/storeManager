<?php

// class Personnel
// {
//     private int $id;
//     private string $nomComplet;
//     private string $email;
//     private string $motDePasse;
//     private Role $id_role;

//     public function __construct(
//         int $id,
//         string $nomComplet,
//         string $email,
//         string $motDePasse,
//         Role $role
//     ) {
//         $this->id = $id;
//         $this->nomComplet = $nomComplet;
//         $this->email = $email;
//         $this->motDePasse = $motDePasse;
//         $this->role = $id_role;
//     }

//     public function getId(): int
//     {
//         return $this->id;
//     }

//     public function getNomComplet(): string
//     {
//         return $this->nomComplet;
//     }   
//     public function setRole(Role $id_role): void
//     {
//         $this->role = $id_role;
//     }
// }



class Personnel
{

    private string $nomComplet;
    private string $email;
    private string $motDePasse;
    private Role $role; 
    public function __construct(
        string $nomComplet,
        string $email,
        string $motDePasse,
        Role $role
    ) {
        if (empty(trim($nomComplet))) {
            throw new Exception("Le nom complet est obligatoire.");
        }
        if (empty(trim($email))) {
            throw new Exception("L'adresse email est obligatoire.");
        }
        if (empty(trim($motDePasse))) {
            throw new Exception("Le mot de passe est obligatoire.");
        }

        $this->nomComplet = $nomComplet;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->role = $role;
    }

    public function getNomComplet(): string
    {
        return $this->nomComplet;
    }   

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getMotDePasse(): string
    {
        return $this->motDePasse;
    }

    public function getRole(): Role
    {
        return $this->role;
    }

    public function setRole(Role $role): void
    {
        $this->role = $role;
    }
}

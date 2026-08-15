<?php

class Personnel
{
    private int $id;
    private string $nomComplet;
    private string $email;
    private string $motDePasse;
    private Role $id_role;

    public function __construct(
        int $id,
        string $nomComplet,
        string $email,
        string $motDePasse,
        Role $role
    ) {
        $this->id = $id;
        $this->nomComplet = $nomComplet;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->role = $id_role;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNomComplet(): string
    {
        return $this->nomComplet;
    }   
    public function setRole(Role $id_role): void
    {
        $this->role = $id_role;
    }
}
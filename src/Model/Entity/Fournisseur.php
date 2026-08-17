<?php

// class Fournisseur
// {
//     public int $id;
//     public string $nom_entreprise;
//     public string $telephone;
//     public ?string $email;
//     public string $password;

//     public function __construct(
//         int $id = 0,
//         string $nomEntreprise = "",
//         string $telephone = "",
//         ?string $email = null,
//         string $password = ""
//     ) {
//         $this->id = $id;
//         $this->nom_entreprise = $nomEntreprise;
//         $this->telephone = $telephone;
//         $this->email = $email;
//         $this->password = $password;
//     }

//     public function getId(): int
//     {
//         return $this->id;
//     }

//     public function getNomEntreprise(): string
//     {
//         return $this->nom_entreprise;
//     }

//     public function getTelephone(): string
//     {
//         return $this->telephone;
//     }

//     public function getEmail(): ?string
//     {
//         return $this->email;
//     }

//     public function getPassword(): string
//     {
//         return $this->password;
//     }
// }

class Fournisseur
{
    private string $nomEntreprise;
    private string $telephone;
    private ?string $email;
    private string $password;

    public function __construct(
        string $nomEntreprise,
        string $telephone,
        ?string $email,
        string $password
    ) {
        if (empty(trim($nomEntreprise))) {
            throw new Exception("Le nom de l'entreprise est obligatoire.");
        }
        if (empty(trim($telephone))) {
            throw new Exception("Le numéro de téléphone est obligatoire.");
        }
        if (empty(trim($password))) {
            throw new Exception("Le mot de passe est obligatoire.");
        }

        $this->nomEntreprise = $nomEntreprise;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->password = $password;
    }
    public function getNomEntreprise(): string
    {
        return $this->nomEntreprise;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }
}

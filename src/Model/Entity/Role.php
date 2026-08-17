<?php

// class Role
// {
//     private int $id;
//     private string $nom;

//     public function __construct(
//         int $id,
//         string $nom
//     ) {
//         $this->id = $id;
//         $this->nom = $nom;
//     }

//     public function getId(): int
//     {
//         return $this->id;
//     }

//     public function getNom(): string
//     {
//         return $this->nom;
//     }

//     public function setNom(string $nom): void
//     {
//         $this->nom = $nom;
//     }
// }



class Role
{
   
    private string $nom;

    public function __construct(string $nom) 
    {
        if (empty(trim($nom))) {
            throw new Exception("Le nom du rôle est obligatoire.");
        }
        
        $this->nom = $nom;
    }


    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
}

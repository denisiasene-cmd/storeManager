<?php


// class Client
// {
//     private int $id;
//     private string $nom;
//     private string $prenom;
//     private string $telephone;
//     private ?string $email;
//     private ?string $password;
//     private float $limiteCredit;

//     public function __construct(
//         int $id,
//         string $nom,
//         string $prenom,
//         string $telephone,
//         ?string $email,
//         ?string $password,
//         float $limiteCredit
//     ) {
//         $this->id = $id;
//         $this->nom = $nom;
//         $this->prenom = $prenom;
//         $this->telephone = $telephone;
//         $this->email = $email;
//         $this->password = $password;
//         $this->limiteCredit = $limiteCredit;
//     }

//     public function getId(): int
//     {
//         return $this->id;
//     }

//     public function getNom(): string
//     {
//         return $this->nom;
//     }

//     public function getTelephone(): string
//     {
//         return $this->telephone;
//     }
  
// }



class Client
{
    private string $nom;
    private string $prenom;
    private string $telephone;
    private ?string $email;
    private ?string $password;
    private float $limiteCredit;

    public function __construct(
     
        string $nom,
        string $prenom,
        string $telephone,
        ?string $email,
        ?string $password,
        float $limiteCredit
    ) {
        if(empty(trim($nom)) || empty(trim($prenom))){
            throw new Exception("le nom ni le prenom ne doivent pas etre vide ");  
        }
        if(empty(trim($telephone))){
            throw new Exception("le telephone est obligatoire");
            
        }
        if($limiteCredit <= 0){
            throw new Exception("la limite credit ne doit pas etre negatif ");
            
        }
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->password = $password;
        $this->limiteCredit = $limiteCredit;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
      public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }
      public function getemail(): ?string
    {
        return $this->email;
    }
      public function getPassword(): ?string
    {
        return $this->password;
    }
      public function getlimiteCredit(): float
    {
        return $this->limiteCredit;
    }
}
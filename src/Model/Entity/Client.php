<?php


class Client
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private ?string $email;
    private ?string $password;
    private float $limiteCredit;

    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $telephone,
        ?string $email,
        ?string $password,
        float $limiteCredit
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->password = $password;
        $this->limiteCredit = $limiteCredit;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }
  

}
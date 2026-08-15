<?php

class Dette
{
    private int $id;
    private float $montantInitial;
    private float $montantRestant;
    private string $dateCreation;
    private ?string $dateEcheance;
    private Client $client;

    public function __construct(
        Client $client,
        int $id = 0,
        float $montantInitial = 0,
        float $montantRestant = 0,
        string $dateCreation = "",
        ?string $dateEcheance = null
    ) {
        $this->id = $id;
        $this->montantInitial = $montantInitial;
        $this->montantRestant = $montantRestant;
        $this->dateCreation = $dateCreation;
        $this->dateEcheance = $dateEcheance;
        $this->client = $client;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getMontantInitial(): float
    {
        return $this->montantInitial;
    }
    public function setMontantRestant(float $montantRestant): void
    {
        $this->montantRestant = $montantRestant;
    }

    public function getDateCreation(): string
    {
        return $this->dateCreation;
    }

    public function setDateCreation(string $dateCreation): void
    {
        $this->dateCreation = $dateCreation;
    }
    public function setDateEcheance(?string $dateEcheance): void
    {
        $this->dateEcheance = $dateEcheance;
    }

  
}
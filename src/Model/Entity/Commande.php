<?php

// class Commande
// {
//     private int $id;
//     private string $dateCommande;
//     private float $total;
//     private string $modeReglement;
//     private Client $client;
//     private Personnel $personnel;

//     public function __construct(
//         Client $client,
//         Personnel $personnel,
//         int $id = 0,
//         string $dateCommande = "",
//         float $total = 0,
//         string $modeReglement = ""
//     ) {
//         $this->id = $id;
//         $this->dateCommande = $dateCommande;
//         $this->total = $total;
//         $this->modeReglement = $modeReglement;
//         $this->client = $client;
//         $this->personnel = $personnel;
//     }

//     public function getId(): int
//     {
//         return $this->id;
//     }
//     public function getModeReglement(): string
//     {
//         return $this->modeReglement;
//     }

//     public function setModeReglement(string $modeReglement): void
//     {
//         $this->modeReglement = $modeReglement;
//     }

//     public function getClient(): Client
//     {
//         return $this->client;
//     }
// }



class Commande
{
    private string $dateCommande;
    private float $total;
    private string $modeReglement;
    private Client $client;
    private Personnel $personnel;

    public function __construct(
        string $dateCommande,
        float $total,
        string $modeReglement,
        Client $client,
        Personnel $personnel
    ) {
        if ($total <= 0) {
            throw new Exception("Le montant total de la commande doit être supérieur à 0.");
        }

        if (empty(trim($dateCommande))) {
            throw new Exception("La date de la commande est obligatoire.");
        }
        if (empty(trim($modeReglement))) {
            throw new Exception("Le mode de règlement est obligatoire.");
        }

        $this->dateCommande = $dateCommande;
        $this->total = $total;
        $this->modeReglement = $modeReglement;
        $this->client = $client;
        $this->personnel = $personnel;
    }

    public function getDateCommande(): string
    {
        return $this->dateCommande;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getModeReglement(): string
    {
        return $this->modeReglement;
    }

    public function setModeReglement(string $modeReglement): void
    {
      
        $this->modeReglement = $modeReglement;
    }

    public function getClient(): Client
    {
        return $this->client;
    }

    public function getPersonnel(): Personnel
    {
        return $this->personnel;
    }
}

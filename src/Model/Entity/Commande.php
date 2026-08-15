<?php

class Commande
{
    private int $id;
    private string $dateCommande;
    private float $total;
    private string $modeReglement;
    private Client $client;
    private Personnel $personnel;

    public function __construct(
        Client $client,
        Personnel $personnel,
        int $id = 0,
        string $dateCommande = "",
        float $total = 0,
        string $modeReglement = ""
    ) {
        $this->id = $id;
        $this->dateCommande = $dateCommande;
        $this->total = $total;
        $this->modeReglement = $modeReglement;
        $this->client = $client;
        $this->personnel = $personnel;
    }

    public function getId(): int
    {
        return $this->id;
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
}
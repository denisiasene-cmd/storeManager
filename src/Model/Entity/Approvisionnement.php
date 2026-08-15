<?php

class Approvisionnement
{
    private int $id;
    private string $reference;
    private string $dateApprovisionnement;
    private float $total;
    private string $statut;
    private Fournisseur $fournisseur;
    private Personnel $personnel;

    public function __construct(
        Fournisseur $fournisseur,
        Personnel $personnel,
        int $id = 0,
        string $reference = "",
        string $dateApprovisionnement = "",
        float $total = 0,
        string $statut = ""
    ) {
        $this->id = $id;
        $this->reference = $reference;
        $this->dateApprovisionnement = $dateApprovisionnement;
        $this->total = $total;
        $this->statut = $statut;
        $this->fournisseur = $fournisseur;
        $this->personnel = $personnel;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): void
    {
        $this->statut = $statut;
    }

   
}
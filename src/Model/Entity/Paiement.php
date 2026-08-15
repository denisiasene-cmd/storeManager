<?php

class Paiement
{
    private int $id;
    private float $montant;
    private string $datePaiement;
    private string $modePaiement;
    private Dette $dette;

    public function __construct(
        Dette $dette,
        int $id = 0,
        float $montant = 0,
        string $datePaiement = "",
        string $modePaiement = ""
    ) {
        $this->id = $id;
        $this->montant = $montant;
        $this->datePaiement = $datePaiement;
        $this->modePaiement = $modePaiement;
        $this->dette = $dette;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getMontant(): float
    {
        return $this->montant;
    }

    public function setMontant(float $montant): void
    {
        $this->montant = $montant;
    }

    public function setModePaiement(string $modePaiement): void
    {
        $this->modePaiement = $modePaiement;
    }

}
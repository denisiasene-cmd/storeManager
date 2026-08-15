<?php

class LigneApprovisionnement
{
    private int $id;
    private int $quantite;
    private float $prixAchat;
    private Approvisionnement $approvisionnement;
    private Produit $produit;

    public function __construct(
        Approvisionnement $approvisionnement,
        Produit $produit,
        int $id = 0,
        int $quantite = 0,
        float $prixAchat = 0
    ) {
        $this->id = $id;
        $this->quantite = $quantite;
        $this->prixAchat = $prixAchat;
        $this->approvisionnement = $approvisionnement;
        $this->produit = $produit;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getPrixAchat(): float
    {
        return $this->prixAchat;
    }

    public function setPrixAchat(float $prixAchat): void
    {
        $this->prixAchat = $prixAchat;
    }

}
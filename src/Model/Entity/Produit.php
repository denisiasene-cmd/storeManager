<?php

class Produit
{
    private int $id;
    private string $nom;
    private float $prixAchat;
    private float $prixVente;
    private int $quantiteStock;
    private Fournisseur $fournisseur;

    public function __construct(
        Fournisseur $fournisseur,
        int $id = 0,
        string $nom = "",
        float $prixAchat = 0,
        float $prixVente = 0,
        int $quantiteStock = 0
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prixAchat = $prixAchat;
        $this->prixVente = $prixVente;
        $this->quantiteStock = $quantiteStock;
        $this->fournisseur = $fournisseur;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }
    public function getPrixAchat(): float
    {
        return $this->prixAchat;
    }

    public function setPrixAchat(float $prixAchat): void
    {
        $this->prixAchat = $prixAchat;
    }

    public function getPrixVente(): float
    {
        return $this->prixVente;
    }

    public function setPrixVente(float $prixVente): void
    {
        $this->prixVente = $prixVente;
    }

}
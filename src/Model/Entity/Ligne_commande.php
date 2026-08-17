<?php


class LigneCommande
{
    private int $quantite;
    private float $prixVendeur;
    private Commande $commande;
    private Produit $produit;

    public function __construct(
        int $quantite,
        float $prixVendeur,
        Commande $commande,
        Produit $produit
    ) {
        if ($quantite <= 0) {
            throw new Exception("La quantité commandée doit être supérieure à 0.");
        }

        if ($prixVendeur <= 0) {
            throw new Exception("Le prix vendeur doit être supérieur à 0.");
        }

        $this->quantite = $quantite;
        $this->prixVendeur = $prixVendeur;
        $this->commande = $commande;
        $this->produit = $produit;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): void
    {
        $this->quantite = $quantite;
    }

    public function getPrixVendeur(): float
    {
        return $this->prixVendeur;
    }

    public function setPrixVendeur(float $prixVendeur): void
    {
        $this->prixVendeur = $prixVendeur;
    }

    public function getCommande(): Commande
    {
        return $this->commande;
    }

    public function getProduit(): Produit
    {
        return $this->produit;
    }
}

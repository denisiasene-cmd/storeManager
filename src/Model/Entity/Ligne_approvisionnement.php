<?php

// class LigneApprovisionnement
// {
//     private int $id;
//     private int $quantite;
//     private float $prixAchat;
//     private Approvisionnement $approvisionnement;
//     private Produit $produit;

//     public function __construct(
//         Approvisionnement $approvisionnement,
//         Produit $produit,
//         int $id = 0,
//         int $quantite = 0,
//         float $prixAchat = 0
//     ) {
//         $this->id = $id;
//         $this->quantite = $quantite;
//         $this->prixAchat = $prixAchat;
//         $this->approvisionnement = $approvisionnement;
//         $this->produit = $produit;
//     }

//     public function getId(): int
//     {
//         return $this->id;
//     }

//     public function getPrixAchat(): float
//     {
//         return $this->prixAchat;
//     }

//     public function setPrixAchat(float $prixAchat): void
//     {
//         $this->prixAchat = $prixAchat;
//     }

// }



class LigneApprovisionnement
{
    private int $quantite;
    private float $prixAchat;
    private Approvisionnement $approvisionnement;
    private Produit $produit;

    public function __construct(
        int $quantite,
        float $prixAchat,
        Approvisionnement $approvisionnement,
        Produit $produit
    ) {
    
        if ($prixAchat <= 0) {
            throw new Exception("Le prix d'achat doit être supérieur à 0.");
        }
         if ($prixAchat <= 0) {
            throw new Exception("Le prix d'achat doit être supérieur à 0.");
        }
         if ($quantite <= 0) {
            throw new Exception("La quantité doit être supérieure à 0.");
        }

        $this->quantite = $quantite;
        $this->prixAchat = $prixAchat;
        $this->approvisionnement = $approvisionnement;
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

    public function getPrixAchat(): float
    {
        return $this->prixAchat;
    }

    public function setPrixAchat(float $prixAchat): void
    {
       
        $this->prixAchat = $prixAchat;
    }

    public function getApprovisionnement(): Approvisionnement
    {
        return $this->approvisionnement;
    }

    public function getProduit(): Produit
    {
        return $this->produit;
    }
}

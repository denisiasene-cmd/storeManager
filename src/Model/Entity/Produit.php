<?php

// class Produit
// {
//     private int $id;
//     private string $nom;
//     private float $prixAchat;
//     private float $prixVente;
//     private int $quantiteStock;
//     private Fournisseur $fournisseur;

//     public function __construct(
//         Fournisseur $fournisseur,
//         int $id = 0,
//         string $nom = "",
//         float $prixAchat = 0,
//         float $prixVente = 0,
//         int $quantiteStock = 0
//     ) {
//         $this->id = $id;
//         $this->nom = $nom;
//         $this->prixAchat = $prixAchat;
//         $this->prixVente = $prixVente;
//         $this->quantiteStock = $quantiteStock;
//         $this->fournisseur = $fournisseur;
//     }

//     public function getId(): int
//     {
//         return $this->id;
//     }

//     public function getNom(): string
//     {
//         return $this->nom;
//     }
//     public function getPrixAchat(): float
//     {
//         return $this->prixAchat;
//     }

//     public function setPrixAchat(float $prixAchat): void
//     {
//         $this->prixAchat = $prixAchat;
//     }

//     public function getPrixVente(): float
//     {
//         return $this->prixVente;
//     }

//     public function setPrixVente(float $prixVente): void
//     {
//         $this->prixVente = $prixVente;
//     }

// }



class Produit
{
    private string $nom;
    private float $prixAchat;
    private float $prixVente;
    private int $quantiteStock;
    private Fournisseur $fournisseur;

    public function __construct(
        string $nom,
        float $prixAchat,
        float $prixVente,
        int $quantiteStock,
        Fournisseur $fournisseur
    ) {
        if (empty(trim($nom))) {
            throw new Exception("Le nom du produit est obligatoire.");
        }

        if ($prixAchat <= 0) {
            throw new Exception("Le prix d'achat doit être supérieur à 0.");
        }
        if ($prixVente <= 0) {
            throw new Exception("Le prix de vente doit être supérieur à 0.");
        }
        if ($prixVente < $prixAchat) {
            throw new Exception("Le prix de vente ne peut pas être inférieur au prix d'achat (pas de vente à perte).");
        }

        if ($quantiteStock < 0) {
            throw new Exception("La quantité en stock ne peut pas être négative.");
        }

        $this->nom = $nom;
        $this->prixAchat = $prixAchat;
        $this->prixVente = $prixVente;
        $this->quantiteStock = $quantiteStock;
        $this->fournisseur = $fournisseur;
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

    public function getQuantiteStock(): int
    {
        return $this->quantiteStock;
    }

    public function setQuantiteStock(int $quantiteStock): void
    {
      
        $this->quantiteStock = $quantiteStock;
    }

    public function getFournisseur(): Fournisseur
    {
        return $this->fournisseur;
    }
}

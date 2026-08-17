<?php

// class Paiement
// {
//     private int $id;
//     private float $montant;
//     private string $datePaiement;
//     private string $modePaiement;
//     private Dette $dette;
//     public function __construct(
//         Dette $dette,
//         int $id = 0,
//         float $montant = 0,
//         string $datePaiement = "",
//         string $modePaiement = ""
//     ) {
//         $this->id = $id;
//         $this->montant = $montant;
//         $this->datePaiement = $datePaiement;
//         $this->modePaiement = $modePaiement;
//         $this->dette = $dette;
//     }
//     public function getId(): int
//     {
//         return $this->id;
//     }
//     public function getMontant(): float
//     {
//         return $this->montant;
//     }
//     public function setMontant(float $montant): void
//     {
//         $this->montant = $montant;
//     }
//     public function setModePaiement(string $modePaiement): void
//     {
//         $this->modePaiement = $modePaiement;
//     }
// }

    // id SERIAL PRIMARY KEY,
    // montant NUMERIC(12, 2) NOT NULL CHECK (montant > 0),
    // date_paiement DATE NOT NULL DEFAULT CURRENT_DATE,
    // mode_paiement VARCHAR(50) NOT NULL,
    // id_dette INT NOT NULL REFERENCES dettes(id) ON DELETE CASCADE

class Paiement {
    private float $montant;
    private ?string $date_paiement ;
    private string $mode_paiement;
    private dettes $dettes; 

    public function __construct(
        float $montant,
        string $date_paiement,
        string $mode_paiement,
        dettes $dettes

    ) 

    {
        
    if($montant <= 0){
        throw new Exception("le montant doit etre superieur a 0");
    }
        $this->montant = $montant;
        $this->date_paiement = $date_paiement;
        $this->mode_paiement = $mode_paiement;
        $this->dettes = $dettes;
    }

    public function getMontant() :int{
       
             return $this->montant;
       
    } 

    public function getDate_paiement():string {
        return $this->date_paiement;
    }
    public function setDate_paiement(string $date_paiement):string {
        $this->date_paiement = $date_paiement;
    }
    public function setmode_paiement(string $mode_paiement) {
        $this->mode_paiement = $mode_paiement;
    }

    public function getDettes(): dettes {
        return $this->dettes;
    }
}

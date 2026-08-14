
CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);


CREATE TABLE personnels (
    id SERIAL PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    id_role INT NOT NULL REFERENCES roles(id)
);


CREATE TABLE clients (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    telephone VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    limite_credit NUMERIC(12, 2) DEFAULT 0.00
);

CREATE TABLE fournisseurs (
    id SERIAL PRIMARY KEY,
    nom_entreprise VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE produits (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    prix_achat NUMERIC(12, 2) NOT NULL,
    prix_vente NUMERIC(12, 2) NOT NULL,
    quantite_stock INT NOT NULL DEFAULT 0,
    id_fournisseur INT NOT NULL REFERENCES fournisseurs(id),

    CONSTRAINT chk_produit_prix_achat
        CHECK (prix_achat >= 0),

    CONSTRAINT chk_produit_prix_vente
        CHECK (prix_vente >= 0),

    CONSTRAINT chk_produit_stock
        CHECK (quantite_stock >= 0)
);

CREATE TABLE commandes (
    id SERIAL PRIMARY KEY,
    date_commande DATE NOT NULL DEFAULT CURRENT_DATE,
    total NUMERIC(12, 2) NOT NULL,
    mode_reglement VARCHAR(50) NOT NULL,
    id_client INT NOT NULL REFERENCES clients(id),
    id_personnel INT NOT NULL REFERENCES personnels(id),

    CONSTRAINT chk_commande_total
        CHECK (total >= 0)
);

CREATE TABLE ligne_commandes (
    id SERIAL PRIMARY KEY,
    quantite INT NOT NULL,
    prix_vente NUMERIC(12, 2) NOT NULL,
    id_commande INT NOT NULL REFERENCES commandes(id),
    id_produit INT NOT NULL REFERENCES produits(id),

    CONSTRAINT chk_ligne_commande_quantite
        CHECK (quantite > 0),

    CONSTRAINT chk_ligne_commande_prix
        CHECK (prix_vente >= 0)
);

CREATE TABLE dettes (
    id SERIAL PRIMARY KEY,
    montant_initial NUMERIC(12, 2) NOT NULL,
    montant_restant NUMERIC(12, 2) NOT NULL,
    date_creation DATE NOT NULL DEFAULT CURRENT_DATE,
    date_echeance DATE,
    id_client INT NOT NULL REFERENCES clients(id),

    CONSTRAINT chk_dette_initial
        CHECK (montant_initial >= 0),

    CONSTRAINT chk_dette_restant
        CHECK (montant_restant >= 0)
);

CREATE TABLE paiements (
    id SERIAL PRIMARY KEY,
    montant NUMERIC(12, 2) NOT NULL,
    date_paiement DATE NOT NULL DEFAULT CURRENT_DATE,
    mode_paiement VARCHAR(50) NOT NULL,
    id_dette INT NOT NULL REFERENCES dettes(id),

    CONSTRAINT chk_paiement_montant
        CHECK (montant > 0)
);

CREATE TABLE approvisionnements (
    id SERIAL PRIMARY KEY,
    reference VARCHAR(50) NOT NULL UNIQUE,
    date_approvisionnement DATE NOT NULL DEFAULT CURRENT_DATE,
    total NUMERIC(12, 2) NOT NULL,
    statut VARCHAR(50) NOT NULL,
    id_fournisseur INT NOT NULL REFERENCES fournisseurs(id),
    id_personnel INT NOT NULL REFERENCES personnels(id),

    CONSTRAINT chk_appro_total
        CHECK (total >= 0)
);

CREATE TABLE ligne_approvisionnements (
    id SERIAL PRIMARY KEY,
    quantite INT NOT NULL,
    prix_achat NUMERIC(12, 2) NOT NULL,
    id_approvisionnement INT NOT NULL
        REFERENCES approvisionnements(id),
    id_produit INT NOT NULL
        REFERENCES produits(id),

    CONSTRAINT chk_ligne_appro_quantite
        CHECK (quantite > 0),

    CONSTRAINT chk_ligne_appro_prix
        CHECK (prix_achat >= 0)
);

INSERT INTO role (nom)
VALUES
    ('Admin'),
    ('Vente'),
    ('Stock'),
    ('Inventaire');
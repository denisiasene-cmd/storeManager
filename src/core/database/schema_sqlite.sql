DROP TABLE IF EXISTS ligne_approvisionnements;
DROP TABLE IF EXISTS approvisionnements;
DROP TABLE IF EXISTS paiements;
DROP TABLE IF EXISTS dettes;
DROP TABLE IF EXISTS ligne_commandes;
DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS fournisseurs;
DROP TABLE IF EXISTS clients;
DROP TABLE IF EXISTS personnels;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE personnels (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_complet TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    id_role INTEGER NOT NULL,
    FOREIGN KEY (id_role) REFERENCES roles(id)
);

CREATE TABLE clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    telephone TEXT NOT NULL UNIQUE,
    email TEXT UNIQUE,
    password TEXT,
    limite_credit REAL DEFAULT 0.00
);

CREATE TABLE fournisseurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_entreprise TEXT NOT NULL,
    telephone TEXT NOT NULL,
    email TEXT UNIQUE,
    password TEXT NOT NULL UNIQUE
);

CREATE TABLE produits (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix_achat REAL NOT NULL,
    prix_vendeur REAL NOT NULL, 
    quantite_stock INTEGER NOT NULL DEFAULT 0,
    id_fournisseur INTEGER NOT NULL,
    FOREIGN KEY (id_fournisseur) REFERENCES fournisseurs(id),
    CHECK (prix_achat >= 0),
    CHECK (prix_vendeur >= 0),
    CHECK (quantite_stock >= 0)
);

CREATE TABLE commandes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_commande TEXT NOT NULL DEFAULT CURRENT_DATE,
    total REAL NOT NULL,
    mode_reglement TEXT NOT NULL,
    id_client INTEGER NOT NULL,
    id_personnel INTEGER NOT NULL,
    FOREIGN KEY (id_client) REFERENCES clients(id),
    FOREIGN KEY (id_personnel) REFERENCES personnels(id),
    CHECK (total >= 0)
);

CREATE TABLE ligne_commandes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    quantite INTEGER NOT NULL,
    prix_vendeur REAL NOT NULL, 
    id_commande INTEGER NOT NULL,
    id_produit INTEGER NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commandes(id),
    FOREIGN KEY (id_produit) REFERENCES produits(id),
    CHECK (quantite > 0),
    CHECK (prix_vendeur >= 0)
);

CREATE TABLE dettes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    montant_initial REAL NOT NULL,
    montant_restant REAL NOT NULL,
    date_creation TEXT NOT NULL,
    date_echeance TEXT,
    id_client INTEGER NOT NULL,
    FOREIGN KEY (id_client) REFERENCES clients(id),
    CHECK (montant_initial >= 0),
    CHECK (montant_restant >= 0)
);

CREATE TABLE paiements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    montant REAL NOT NULL,
    date_paiement TEXT NOT NULL DEFAULT CURRENT_DATE,
    mode_paiement TEXT NOT NULL,
    id_dette INTEGER NOT NULL,
    FOREIGN KEY (id_dette) REFERENCES dettes(id),
    CHECK (montant > 0)
);

CREATE TABLE approvisionnements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reference TEXT NOT NULL UNIQUE,
    date_approvisionnement TEXT NOT NULL,
    total REAL NOT NULL,
    statut TEXT NOT NULL,
    id_fournisseur INTEGER NOT NULL,
    id_personnel INTEGER NOT NULL,
    FOREIGN KEY (id_fournisseur) REFERENCES fournisseurs(id),
    FOREIGN KEY (id_personnel) REFERENCES personnels(id),
    CHECK (total >= 0)
);

CREATE TABLE ligne_approvisionnements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    quantite INTEGER NOT NULL,
    prix_achat REAL NOT NULL,
    id_approvisionnement INTEGER NOT NULL,
    id_produit INTEGER NOT NULL,
    FOREIGN KEY (id_approvisionnement) REFERENCES approvisionnements(id),
    FOREIGN KEY (id_produit) REFERENCES produits(id),
    CHECK (quantite > 0),
    CHECK (prix_achat >= 0)
);

INSERT INTO roles (nom) VALUES ('Admin'), ('Vente'), ('Stock'), ('Inventaire');
INSERT INTO personnels (nom_complet, email, mot_de_passe, id_role) VALUES ('Amadou Diop', 'admin@store.sn', 'sene', 1);
INSERT INTO fournisseurs (nom_entreprise, telephone, email, password) VALUES ('Grossiste Sénégal S.A.', '771234567', 'contact@grossiste.sn', 'fourn123');

INSERT INTO produits (nom, prix_achat, prix_vendeur, quantite_stock, id_fournisseur) VALUES 
('Bidon d''huile 5L', 6000, 8000, 5, 1),
('Carton de lait', 11000, 15000, 40, 1),
('Carton de savon', 9000, 12000, 3, 1),
('Huile de palme 1L', 1500, 2000, 0, 1), 
('Paquet de sucre 1kg', 1100, 1500, 200, 1),
('Sac de riz 50kg', 20000, 25000, 100, 1);

INSERT INTO clients (nom, prenom, telephone, email, password, limite_credit) VALUES 
('Cisse', 'Awa', '778901234', 'awa.cisse@email.com', 'client123', 150000.00);

INSERT INTO approvisionnements (id, reference, date_approvisionnement, total, statut, id_fournisseur, id_personnel) VALUES 
(1, 'BL-2026-001', '2026-08-15', 200000.00, 'Livré', 1, 1);

INSERT INTO ligne_approvisionnements (quantite, prix_achat, id_approvisionnement, id_produit) VALUES 
(10, 20000.00, 1, 6);

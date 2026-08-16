DROP TABLE IF EXISTS ligne_approvisionnements CASCADE;
DROP TABLE IF EXISTS approvisionnements CASCADE;
DROP TABLE IF EXISTS paiements CASCADE;
DROP TABLE IF EXISTS dettes CASCADE;
DROP TABLE IF EXISTS ligne_commandes CASCADE;
DROP TABLE IF EXISTS commandes CASCADE;
DROP TABLE IF EXISTS produits CASCADE;
DROP TABLE IF EXISTS fournisseurs CASCADE;
DROP TABLE IF EXISTS clients CASCADE;
DROP TABLE IF EXISTS personnels CASCADE;
DROP TABLE IF EXISTS roles CASCADE;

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
    limite_credit NUMERIC(12, 2) DEFAULT 0.00 CHECK (limite_credit >= 0)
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
    prix_achat NUMERIC(12, 2) NOT NULL CHECK (prix_achat >= 0),
    prix_vendeur NUMERIC(12, 2) NOT NULL CHECK (prix_vendeur >= 0), 
    quantite_stock INT NOT NULL DEFAULT 0 CHECK (quantite_stock >= 0),
    id_fournisseur INT NOT NULL REFERENCES fournisseurs(id)
);

CREATE TABLE commandes (
    id SERIAL PRIMARY KEY,
    date_commande TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total NUMERIC(12, 2) NOT NULL CHECK (total >= 0),
    mode_reglement VARCHAR(50) NOT NULL,
    id_client INT NOT NULL REFERENCES clients(id),
    id_personnel INT NOT NULL REFERENCES personnels(id)
);

CREATE TABLE ligne_commandes (
    id SERIAL PRIMARY KEY,
    quantite INT NOT NULL CHECK (quantite > 0),
    prix_vendeur NUMERIC(12, 2) NOT NULL CHECK (prix_vendeur >= 0), 
    id_commande INT NOT NULL REFERENCES commandes(id) ON DELETE CASCADE,
    id_produit INT NOT NULL REFERENCES produits(id)
);

CREATE TABLE dettes (
    id SERIAL PRIMARY KEY,
    montant_initial NUMERIC(12, 2) NOT NULL CHECK (montant_initial >= 0),
    montant_restant NUMERIC(12, 2) NOT NULL CHECK (montant_restant >= 0),
    date_creation DATE NOT NULL DEFAULT CURRENT_DATE,
    date_echeance DATE,
    id_client INT NOT NULL REFERENCES clients(id)
);

CREATE TABLE paiements (
    id SERIAL PRIMARY KEY,
    montant NUMERIC(12, 2) NOT NULL CHECK (montant > 0),
    date_paiement DATE NOT NULL DEFAULT CURRENT_DATE,
    mode_paiement VARCHAR(50) NOT NULL,
    id_dette INT NOT NULL REFERENCES dettes(id) ON DELETE CASCADE
);

CREATE TABLE approvisionnements (
    id SERIAL PRIMARY KEY,
    reference VARCHAR(50) NOT NULL UNIQUE,
    date_approvisionnement DATE NOT NULL DEFAULT CURRENT_DATE,
    total NUMERIC(12, 2) NOT NULL CHECK (total >= 0),
    statut VARCHAR(50) NOT NULL,
    id_fournisseur INT NOT NULL REFERENCES fournisseurs(id),
    id_personnel INT NOT NULL REFERENCES personnels(id)
);

CREATE TABLE ligne_approvisionnements (
    id SERIAL PRIMARY KEY,
    quantite INT NOT NULL CHECK (quantite > 0),
    prix_achat NUMERIC(12, 2) NOT NULL CHECK (prix_achat >= 0),
    id_approvisionnement INT NOT NULL REFERENCES approvisionnements(id) ON DELETE CASCADE,
    id_produit INT NOT NULL REFERENCES produits(id)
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
UPDATE produits SET quantite_stock = 50 WHERE nom = 'Bidon d''huile 5L';
UPDATE produits SET quantite_stock = 70 WHERE nom = 'Sac de riz 50kg';


ALTER TABLE commandes 
ADD CONSTRAINT check_mode_reglement 
CHECK (mode_reglement IN ('Orange Money', 'Wave', 'Cash'));

INSERT INTO clients (nom, prenom, telephone, email, password, limite_credit) VALUES 
('Cisse', 'Awa', '778901234', 'awa.cisse@email.com', 'client123', 150000.00);

INSERT INTO approvisionnements (id, reference, total, statut, id_fournisseur, id_personnel) VALUES 
(1, 'BL-2026-001', 200000.00, 'Livré', 1, 1);

INSERT INTO ligne_approvisionnements (quantite, prix_achat, id_approvisionnement, id_produit) VALUES 
(10, 20000.00, 1, 6);

SELECT SUM(prix_vendeur * quantite_stock) AS valeur_totale FROM produits;
SELECT COUNT(*) AS total FROM produits;
SELECT * FROM produits ORDER BY nom ASC;
SELECT * FROM produits WHERE nom LIKE :recherche ORDER BY nom ASC;
INSERT INTO produits (nom, prix_achat, prix_vendeur, quantite_stock, id_fournisseur) 
VALUES (:nom, :prix_achat, :prix_vendeur, :quantite_stock, :id_fournisseur);
SELECT COUNT(*) AS total FROM clients;
SELECT * FROM clients ORDER BY nom ASC, prenom ASC;
INSERT INTO clients (nom, prenom, telephone, email, password, limite_credit) 
VALUES (:nom, :prenom, :telephone, :email, :password, :limite_credit);
SELECT * FROM fournisseurs ORDER BY nom_entreprise ASC;
INSERT INTO fournisseurs (nom_entreprise, telephone, email, password) 
VALUES (:nom_entreprise, :telephone, :email, :password);


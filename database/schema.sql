
CREATE DATABASE gestion_tissus;
USE gestion_tissus;

CREATE TABLE Role (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL
);


CREATE TABLE Utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100),
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_role INT NOT NULL,

    FOREIGN KEY (id_role) REFERENCES Role(id)
);


CREATE TABLE Client (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100),
    telephone VARCHAR(30),
    email VARCHAR(150),
    adresse TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);
l
CREATE TABLE Categorie (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE Couleur (
    id_couleur INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL
);


CREATE TABLE Matiere (
    id_matiere INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL
);

CREATE TABLE Produit (
    id_produit INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    quantite_stock DECIMAL(10,2) DEFAULT 0,
    id_couleur INT,
    id_matiere INT,
    prix_unitaire DECIMAL(12,2) NOT NULL,
    id_category INT NOT NULL,

    FOREIGN KEY (id_couleur) REFERENCES Couleur(id_couleur),
    FOREIGN KEY (id_matiere) REFERENCES Matiere(id_matiere),
    FOREIGN KEY (id_category) REFERENCES Categorie(id_categorie)
);

CREATE TABLE Commande (
    id_commande INT AUTO_INCREMENT PRIMARY KEY,
    numero_commande VARCHAR(50) NOT NULL UNIQUE,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(50) DEFAULT 'En attente',
    montant_total DECIMAL(12,2) DEFAULT 0,
    id_customer INT NOT NULL,
    id_user INT NOT NULL,

    FOREIGN KEY (id_customer) REFERENCES Client(id_client),
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_utilisateur)
);

CREATE TABLE CommandeDetail (
    id_commande_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_commande INT NOT NULL,
    id_product INT NOT NULL,
    quantite DECIMAL(10,2) NOT NULL,
    prix_unitaire DECIMAL(12,2) NOT NULL,
    total_ligneCommande DECIMAL(12,2) NOT NULL,

    FOREIGN KEY (id_commande) REFERENCES Commande(id_commande),
    FOREIGN KEY (id_product) REFERENCES Produit(id_produit)
);



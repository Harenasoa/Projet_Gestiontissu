PRAGMA foreign_keys = ON;

-- TABLE ROLE
CREATE TABLE Role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

-- TABLE UTILISATEUR
CREATE TABLE Utilisateur (
    id_utilisateur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_role INTEGER NOT NULL,

    FOREIGN KEY (id_role) REFERENCES Role(id)
);

-- TABLE CLIENT
CREATE TABLE Client (
    id_client INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT,
    telephone TEXT,
    email TEXT,
    adresse TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- TABLE CATEGORIE
CREATE TABLE Categorie (
    id_categorie INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    description TEXT
);

-- TABLE COULEUR
CREATE TABLE Couleur (
    id_couleur INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

-- TABLE MATIERE
CREATE TABLE Matiere (
    id_matiere INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

-- TABLE PRODUIT
CREATE TABLE Produit (
    id_produit INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    description TEXT,
    quantite_stock REAL DEFAULT 0,
    id_couleur INTEGER,
    id_matiere INTEGER,
    prix_unitaire REAL NOT NULL,
    id_category INTEGER NOT NULL,

    FOREIGN KEY (id_couleur) REFERENCES Couleur(id_couleur),
    FOREIGN KEY (id_matiere) REFERENCES Matiere(id_matiere),
    FOREIGN KEY (id_category) REFERENCES Categorie(id_categorie)
);

-- TABLE COMMANDE
CREATE TABLE Commande (
    id_commande INTEGER PRIMARY KEY AUTOINCREMENT,
    numero_commande TEXT NOT NULL UNIQUE,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut TEXT DEFAULT 'En attente',
    montant_total REAL DEFAULT 0,
    id_customer INTEGER NOT NULL,
    id_user INTEGER NOT NULL,

    FOREIGN KEY (id_customer) REFERENCES Client(id_client),
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_utilisateur)
);

-- TABLE COMMANDE DETAIL
CREATE TABLE CommandeDetail (
    id_commande_detail INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    id_product INTEGER NOT NULL,
    quantite REAL NOT NULL,
    prix_unitaire REAL NOT NULL,
    total_ligneCommande REAL NOT NULL,

    FOREIGN KEY (id_commande) REFERENCES Commande(id_commande),
    FOREIGN KEY (id_product) REFERENCES Produit(id_produit)
);
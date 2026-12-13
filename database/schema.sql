
PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS UserPreference;
DROP TABLE IF EXISTS HistoriqueStatut;
DROP TABLE IF EXISTS AuditLog;
DROP TABLE IF EXISTS DemandeJeton;
DROP TABLE IF EXISTS Jeton;
DROP TABLE IF EXISTS TentativeConnexion;
DROP TABLE IF EXISTS CommandeDetail;
DROP TABLE IF EXISTS Commande;
DROP TABLE IF EXISTS Produit;
DROP TABLE IF EXISTS Matiere;
DROP TABLE IF EXISTS Couleur;
DROP TABLE IF EXISTS Categorie;
DROP TABLE IF EXISTS Client;
DROP TABLE IF EXISTS Utilisateur;
DROP TABLE IF EXISTS Role;

CREATE TABLE Role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE Utilisateur (
    id_utilisateur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,              
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_role INTEGER NOT NULL DEFAULT 3,
    email_verified_at DATETIME DEFAULT NULL,

    FOREIGN KEY (id_role) REFERENCES Role(id) ON DELETE RESTRICT
);

CREATE TABLE UserPreference (
    id_utilisateur INTEGER PRIMARY KEY,
    langue TEXT NOT NULL DEFAULT 'fr' CHECK (langue IN ('fr', 'en')),
    notifications INTEGER NOT NULL DEFAULT 1 CHECK (notifications IN (0, 1)),
    date_modification DATETIME DEFAULT NULL,
    FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE
);

CREATE TABLE TentativeConnexion (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL,
    date_tentative DATETIME NOT NULL
);
CREATE INDEX idx_tentative_email ON TentativeConnexion(email, date_tentative);


CREATE TABLE Jeton (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER NOT NULL,
    type TEXT NOT NULL CHECK (type IN ('reset', 'verif', 'email')),
    jeton_hash TEXT NOT NULL UNIQUE,
    nouvel_email TEXT DEFAULT NULL,
    expire_at DATETIME NOT NULL,
    utilise_at DATETIME DEFAULT NULL,
    FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE
);

-- Limite du nombre de demandes de jeton par adresse (connue ou non)
CREATE TABLE DemandeJeton (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL,
    type TEXT NOT NULL,
    date_demande DATETIME NOT NULL
);
CREATE INDEX idx_demande_email ON DemandeJeton(email, type, date_demande);

-- Journal des actions sensibles (jamais de mot de passe ni de jeton dedans)
CREATE TABLE AuditLog (
    id_log INTEGER PRIMARY KEY AUTOINCREMENT,
    date_action DATETIME NOT NULL,
    id_utilisateur INTEGER DEFAULT NULL,
    action TEXT NOT NULL,
    cible TEXT,
    detail TEXT
);
CREATE INDEX idx_audit_date ON AuditLog(date_action);
CREATE INDEX idx_audit_action ON AuditLog(action);

CREATE TABLE Client (
    id_client INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT,
    telephone TEXT,
    email TEXT,
    adresse TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME DEFAULT NULL
);
CREATE INDEX idx_client_nom ON Client(nom);
CREATE INDEX idx_client_deleted ON Client(deleted_at);

CREATE TABLE Categorie (
    id_categorie INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    description TEXT
);

CREATE TABLE Couleur (
    id_couleur INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE,
    code_hex TEXT NOT NULL DEFAULT '#9aa3b5'  
);

CREATE TABLE Matiere (
    id_matiere INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE Produit (
    id_produit INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    description TEXT,
    quantite_stock REAL NOT NULL DEFAULT 0 CHECK (quantite_stock >= 0),  
    seuil_alerte REAL NOT NULL DEFAULT 10 CHECK (seuil_alerte >= 0),    
    id_couleur INTEGER,
    id_matiere INTEGER,
    prix_unitaire REAL NOT NULL CHECK (prix_unitaire >= 0),             
    id_category INTEGER NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME DEFAULT NULL,

    FOREIGN KEY (id_couleur)  REFERENCES Couleur(id_couleur)     ON DELETE SET NULL,
    FOREIGN KEY (id_matiere)  REFERENCES Matiere(id_matiere)     ON DELETE SET NULL,
    FOREIGN KEY (id_category) REFERENCES Categorie(id_categorie) ON DELETE RESTRICT
);
CREATE INDEX idx_produit_categorie ON Produit(id_category);
CREATE INDEX idx_produit_nom ON Produit(nom);
CREATE INDEX idx_produit_deleted ON Produit(deleted_at);

CREATE TABLE Commande (
    id_commande INTEGER PRIMARY KEY AUTOINCREMENT,
    numero_commande TEXT NOT NULL UNIQUE,
    date_commande DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut TEXT NOT NULL DEFAULT 'brouillon'
        CHECK (statut IN ('brouillon', 'validee', 'livree', 'annulee')),
    montant_total REAL NOT NULL DEFAULT 0 CHECK (montant_total >= 0),  
    id_customer INTEGER NOT NULL,
    id_user INTEGER NOT NULL,                                           
    date_modification DATETIME DEFAULT NULL,
    deleted_at DATETIME DEFAULT NULL,

    FOREIGN KEY (id_customer) REFERENCES Client(id_client)          ON DELETE RESTRICT,
    FOREIGN KEY (id_user)     REFERENCES Utilisateur(id_utilisateur) ON DELETE RESTRICT
);
CREATE INDEX idx_commande_date ON Commande(date_commande);
CREATE INDEX idx_commande_statut ON Commande(statut, date_commande);
CREATE INDEX idx_commande_client ON Commande(id_customer);
CREATE INDEX idx_commande_user ON Commande(id_user, date_commande);

CREATE TABLE CommandeDetail (
    id_commande_detail INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    id_product INTEGER NOT NULL,
    quantite REAL NOT NULL CHECK (quantite > 0),                
    prix_unitaire REAL NOT NULL CHECK (prix_unitaire >= 0),      
    total_ligneCommande REAL NOT NULL CHECK (total_ligneCommande >= 0),

    UNIQUE (id_commande, id_product),                            
    FOREIGN KEY (id_commande) REFERENCES Commande(id_commande) ON DELETE CASCADE,
    FOREIGN KEY (id_product)  REFERENCES Produit(id_produit)   ON DELETE RESTRICT
);
CREATE INDEX idx_detail_produit ON CommandeDetail(id_product);

-- Historique des changements de statut d'une commande (ancien_statut vide = création)
CREATE TABLE HistoriqueStatut (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    ancien_statut TEXT DEFAULT NULL,
    nouveau_statut TEXT NOT NULL,
    id_utilisateur INTEGER NOT NULL,
    date_changement DATETIME NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES Commande(id_commande) ON DELETE CASCADE,
    FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE RESTRICT
);
CREATE INDEX idx_histo_commande ON HistoriqueStatut(id_commande, date_changement);

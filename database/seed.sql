-- =========================
-- 1. ROLES
-- =========================

INSERT INTO Role (libelle) VALUES
('Administrateur'),
('Vendeur');


-- =========================
-- 2. UTILISATEURS
-- =========================

INSERT INTO Utilisateur
(nom, prenom, email, mot_de_passe, id_role)
VALUES
('Rakoto', 'Jean', 'admin@gestiontissus.mg',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 1),

('Rabe', 'Marie', 'marie@gestiontissus.mg',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 2);


INSERT INTO Utilisateur
(nom, prenom, email, mot_de_passe, id_role)
VALUES
('Valisoa', 'Harena', 'harena@gestiontissus.mg',
 '123456', 1);

-- =========================
-- 3. CLIENTS
-- =========================

INSERT INTO Client
(nom, prenom, telephone, email, adresse)
VALUES
('Andriamihaja', 'Sarah', '0341234567', 'sarah@gmail.com', 'Analamahitsy'),
('Rakotomalala', 'Hery', '0327654321', 'hery@gmail.com', 'Ambohijatovo'),
('Razanakoto', 'Mialy', '0339876543', 'mialy@gmail.com', 'Ankorondrano');


-- =========================
-- 4. CATEGORIES
-- =========================

INSERT INTO Categorie (nom, description) VALUES
('Coton', 'Tissus en coton'),
('Soie', 'Tissus en soie'),
('Lin', 'Tissus en lin'),
('Polyester', 'Tissus synthétiques');


-- =========================
-- 5. COULEURS
-- =========================

INSERT INTO Couleur (libelle) VALUES
('Blanc'),
('Noir'),
('Rouge'),
('Bleu'),
('Vert');


-- =========================
-- 6. MATIERES
-- =========================

INSERT INTO Matiere (libelle) VALUES
('Coton'),
('Soie naturelle'),
('Lin naturel'),
('Polyester');


-- =========================
-- 7. PRODUITS
-- =========================

INSERT INTO Produit
(nom, description, quantite_stock, id_couleur, id_matiere, prix_unitaire, id_category)
VALUES
('Coton blanc', 'Tissu coton blanc de bonne qualité', 150, 1, 1, 12000, 1),

('Coton noir', 'Tissu coton noir', 100, 2, 1, 13000, 1),

('Soie rouge', 'Tissu en soie rouge', 50, 3, 2, 35000, 2),

('Lin naturel', 'Tissu en lin naturel', 80, 1, 3, 25000, 3),

('Polyester bleu', 'Tissu polyester bleu', 200, 4, 4, 9000, 4);


-- =========================
-- 8. COMMANDES
-- =========================

INSERT INTO Commande
(numero_commande, statut, montant_total, id_customer, id_user)
VALUES
('CMD-2026-001', 'Payée', 60000, 1, 1),

('CMD-2026-002', 'En attente', 70000, 2, 2);


-- =========================
-- 9. DETAILS DES COMMANDES
-- =========================

INSERT INTO CommandeDetail
(id_commande, id_product, quantite, prix_unitaire, total_ligneCommande)
VALUES
(1, 1, 5, 12000, 60000),

(2, 3, 2, 35000, 70000);
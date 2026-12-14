-- =====================================================================
-- Tisstrack : données de test
-- Mot de passe de TOUS les comptes de démonstration : tissu2026
--   admin@gestiontissus.mg   -> Administrateur (comptes, rôles, journal, suppression définitive + tout le reste)
--   harena@gestiontissus.mg  -> Gestionnaire (tissus, statuts, tableau de bord, corbeille)
--   marie@gestiontissus.mg   -> Utilisateur (clients, ses commandes)
--   lova@gestiontissus.mg    -> Utilisateur
-- Les dates des commandes sont relatives au jour où la base est créée,
-- pour que le tableau de bord ait toujours des chiffres récents.
-- =====================================================================

PRAGMA foreign_keys = ON;

-- 1. ROLES
INSERT INTO Role (id, libelle) VALUES
(1, 'Administrateur'),
(2, 'Gestionnaire'),
(3, 'Utilisateur');

-- 2. UTILISATEURS (mots de passe hachés avec password_hash, e-mails démo pré-vérifiés)
INSERT INTO Utilisateur (id_utilisateur, nom, prenom, email, mot_de_passe, id_role, email_verified_at) VALUES
(1, 'Rakoto', 'Jean', 'admin@gestiontissus.mg', '$2y$10$05qkhWxuiIjioGBzz78hnuQ3akSajv15LfiKn/Te3c/c17HCnFHrS', 1, datetime('now', 'localtime')),
(2, 'Rabe', 'Marie', 'marie@gestiontissus.mg', '$2y$10$05qkhWxuiIjioGBzz78hnuQ3akSajv15LfiKn/Te3c/c17HCnFHrS', 3, datetime('now', 'localtime')),
(3, 'Valisoa', 'Harena', 'harena@gestiontissus.mg', '$2y$10$05qkhWxuiIjioGBzz78hnuQ3akSajv15LfiKn/Te3c/c17HCnFHrS', 2, datetime('now', 'localtime')),
(4, 'Rasoa', 'Lova', 'lova@gestiontissus.mg', '$2y$10$05qkhWxuiIjioGBzz78hnuQ3akSajv15LfiKn/Te3c/c17HCnFHrS', 3, datetime('now', 'localtime'));

-- 3. CLIENTS
INSERT INTO Client (id_client, nom, prenom, telephone, email, adresse, date_creation) VALUES
(1, 'Andriamihaja', 'Sarah', '0341234567', 'sarah@gmail.com', 'Analamahitsy', datetime('now', 'localtime', '-58 days')),
(2, 'Rakotomalala', 'Hery', '0327654321', 'hery@gmail.com', 'Ambohijatovo', datetime('now', 'localtime', '-56 days')),
(3, 'Razanakoto', 'Mialy', '0339876543', 'mialy@gmail.com', 'Ankorondrano', datetime('now', 'localtime', '-54 days')),
(4, 'Atelier Rivo', NULL, '0340000001', 'contact@atelier-rivo.mg', 'Behoririka', datetime('now', 'localtime', '-52 days')),
(5, 'Boutique Ando', NULL, '0340000002', 'ando.boutique@gmail.com', 'Analakely', datetime('now', 'localtime', '-50 days')),
(6, 'Rakoto', 'Fanja', '0340000003', 'fanja.rakoto@yahoo.fr', 'Isotry', datetime('now', 'localtime', '-48 days')),
(7, 'Randria', 'Tiana', '0321122334', 'tiana.r@gmail.com', 'Ivandry', datetime('now', 'localtime', '-46 days')),
(8, 'Couture Soa', NULL, '0335566778', 'couturesoa@gmail.com', 'Antanimena', datetime('now', 'localtime', '-44 days')),
(9, 'Rabemananjara', 'Nirina', '0349988776', NULL, 'Ampefiloha', datetime('now', 'localtime', '-42 days')),
(10, 'Ravelo', 'Haja', '0324455667', 'haja.ravelo@gmail.com', '67 Ha', datetime('now', 'localtime', '-40 days')),
(11, 'Maison Voahary', NULL, '0331237890', 'voahary@maison.mg', 'Ambanidia', datetime('now', 'localtime', '-38 days')),
(12, 'Rasolofo', 'Mamy', '0347766554', NULL, 'Andavamamba', datetime('now', 'localtime', '-36 days')),
(13, 'Ranaivo', 'Lalao', '0328877665', 'lalao.ranaivo@gmail.com', 'Mahamasina', datetime('now', 'localtime', '-34 days')),
(14, 'Uniformes Tana', NULL, '0202212345', 'commande@uniformes-tana.mg', 'Zone Forello Tanjombato', datetime('now', 'localtime', '-32 days'));

-- 4. CATEGORIES
INSERT INTO Categorie (id_categorie, nom, description) VALUES
(1, 'Coton', 'Tissus en coton : popeline, percale, toile'),
(2, 'Soie', 'Tissus en soie naturelle ou sauvage'),
(3, 'Lin', 'Tissus en lin, lavé ou brut'),
(4, 'Wax et bazin', 'Tissus imprimés africains et bazins'),
(5, 'Velours', 'Velours côtelé et velours lisse'),
(6, 'Synthétique', 'Polyester, viscose et mélanges');

-- 5. COULEURS (code_hex sert à dessiner l'échantillon)
INSERT INTO Couleur (id_couleur, libelle, code_hex) VALUES
(1, 'Blanc', '#e9ecf3'),
(2, 'Noir', '#23262f'),
(3, 'Rouge', '#a3263f'),
(4, 'Bleu indigo', '#26407a'),
(5, 'Vert sauge', '#8aa89a'),
(6, 'Naturel', '#d9c9a3'),
(7, 'Bordeaux', '#6b1f3a'),
(8, 'Safran', '#e0a526');

-- 6. MATIERES
INSERT INTO Matiere (id_matiere, libelle) VALUES
(1, 'Coton'),
(2, 'Soie naturelle'),
(3, 'Lin naturel'),
(4, 'Polyester'),
(5, 'Viscose');

-- 7. PRODUITS (stock en mètres, prix en Ariary par mètre)
INSERT INTO Produit (id_produit, nom, description, quantite_stock, seuil_alerte, id_couleur, id_matiere, prix_unitaire, id_category) VALUES
(1, 'Coton blanc', 'Tissu coton blanc de bonne qualité', 150, 20, 1, 1, 12000, 1),
(2, 'Coton noir', 'Tissu coton noir', 100, 20, 2, 1, 13000, 1),
(3, 'Soie rouge', 'Tissu en soie rouge', 50, 10, 3, 2, 35000, 2),
(4, 'Lin naturel', 'Tissu en lin naturel', 80, 15, 6, 3, 25000, 3),
(5, 'Polyester bleu', 'Tissu polyester bleu', 200, 30, 4, 4, 9000, 6),
(6, 'Wax bleu indigo', 'Wax imprimé, motifs géométriques', 86, 15, 4, 1, 12500, 4),
(7, 'Lin lavé naturel', 'Lin lavé, toucher souple', 40, 10, 6, 3, 18000, 3),
(8, 'Coton popeline', 'Popeline fine pour chemises', 150, 25, 1, 1, 9000, 1),
(9, 'Soie sauvage', 'Soie sauvage de Madagascar', 4, 5, 6, 2, 46000, 2),
(10, 'Velours côtelé', 'Velours côtelé bordeaux', 32, 8, 7, 1, 21000, 5),
(11, 'Bazin riche', 'Bazin damassé brillant', 58, 10, 8, 1, 24000, 4),
(12, 'Viscose vert sauge', 'Viscose fluide pour robes', 7, 10, 5, 5, 15000, 6),
(13, 'Percale blanche', 'Percale 80 fils pour linge de maison', 120, 20, 1, 1, 14000, 1),
(14, 'Velours lisse noir', 'Velours ras pour vestes', 25, 8, 2, 4, 23000, 5),
(15, 'Wax safran', 'Wax imprimé fleurs safran', 64, 15, 8, 1, 13500, 4);

-- 8. COMMANDES (montant_total recalculé à la fin depuis les lignes)
INSERT INTO Commande (id_commande, numero_commande, date_commande, statut, id_customer, id_user) VALUES
(1, 'CMD-00001', datetime('now', 'localtime', 'start of day', '-30 days', '+9 hours', '+1 minutes'), 'livree', 5, 2),
(2, 'CMD-00002', datetime('now', 'localtime', 'start of day', '-30 days', '+9 hours', '+43 minutes'), 'livree', 9, 1),
(3, 'CMD-00003', datetime('now', 'localtime', 'start of day', '-30 days', '+16 hours', '+38 minutes'), 'livree', 9, 2),
(4, 'CMD-00004', datetime('now', 'localtime', 'start of day', '-29 days', '+14 hours', '+21 minutes'), 'livree', 3, 2),
(5, 'CMD-00005', datetime('now', 'localtime', 'start of day', '-28 days', '+13 hours', '+38 minutes'), 'livree', 13, 1),
(6, 'CMD-00006', datetime('now', 'localtime', 'start of day', '-27 days', '+12 hours', '+53 minutes'), 'livree', 10, 2),
(7, 'CMD-00007', datetime('now', 'localtime', 'start of day', '-27 days', '+12 hours', '+5 minutes'), 'annulee', 4, 1),
(8, 'CMD-00008', datetime('now', 'localtime', 'start of day', '-26 days', '+13 hours', '+22 minutes'), 'livree', 11, 2),
(9, 'CMD-00009', datetime('now', 'localtime', 'start of day', '-25 days', '+16 hours', '+46 minutes'), 'livree', 3, 3),
(10, 'CMD-00010', datetime('now', 'localtime', 'start of day', '-24 days', '+13 hours', '+53 minutes'), 'annulee', 13, 1),
(11, 'CMD-00011', datetime('now', 'localtime', 'start of day', '-23 days', '+14 hours', '+17 minutes'), 'livree', 4, 4),
(12, 'CMD-00012', datetime('now', 'localtime', 'start of day', '-22 days', '+15 hours', '+9 minutes'), 'livree', 3, 2),
(13, 'CMD-00013', datetime('now', 'localtime', 'start of day', '-22 days', '+14 hours', '+23 minutes'), 'livree', 3, 4),
(14, 'CMD-00014', datetime('now', 'localtime', 'start of day', '-22 days', '+10 hours', '+40 minutes'), 'livree', 13, 4),
(15, 'CMD-00015', datetime('now', 'localtime', 'start of day', '-21 days', '+15 hours', '+33 minutes'), 'livree', 9, 1),
(16, 'CMD-00016', datetime('now', 'localtime', 'start of day', '-21 days', '+12 hours', '+49 minutes'), 'livree', 6, 1),
(17, 'CMD-00017', datetime('now', 'localtime', 'start of day', '-20 days', '+12 hours', '+32 minutes'), 'annulee', 3, 4),
(18, 'CMD-00018', datetime('now', 'localtime', 'start of day', '-20 days', '+12 hours', '+53 minutes'), 'livree', 9, 4),
(19, 'CMD-00019', datetime('now', 'localtime', 'start of day', '-20 days', '+10 hours', '+34 minutes'), 'annulee', 9, 1),
(20, 'CMD-00020', datetime('now', 'localtime', 'start of day', '-19 days', '+8 hours', '+15 minutes'), 'livree', 2, 1),
(21, 'CMD-00021', datetime('now', 'localtime', 'start of day', '-18 days', '+15 hours', '+35 minutes'), 'livree', 5, 4),
(22, 'CMD-00022', datetime('now', 'localtime', 'start of day', '-17 days', '+12 hours', '+25 minutes'), 'livree', 11, 2),
(23, 'CMD-00023', datetime('now', 'localtime', 'start of day', '-17 days', '+11 hours', '+14 minutes'), 'livree', 6, 1),
(24, 'CMD-00024', datetime('now', 'localtime', 'start of day', '-17 days', '+8 hours', '+14 minutes'), 'livree', 1, 2),
(25, 'CMD-00025', datetime('now', 'localtime', 'start of day', '-16 days', '+15 hours', '+13 minutes'), 'livree', 3, 4),
(26, 'CMD-00026', datetime('now', 'localtime', 'start of day', '-13 days', '+14 hours', '+22 minutes'), 'livree', 7, 3),
(27, 'CMD-00027', datetime('now', 'localtime', 'start of day', '-13 days', '+9 hours', '+3 minutes'), 'livree', 12, 2),
(28, 'CMD-00028', datetime('now', 'localtime', 'start of day', '-13 days', '+11 hours', '+34 minutes'), 'livree', 3, 3),
(29, 'CMD-00029', datetime('now', 'localtime', 'start of day', '-12 days', '+9 hours', '+28 minutes'), 'annulee', 14, 4),
(30, 'CMD-00030', datetime('now', 'localtime', 'start of day', '-11 days', '+8 hours', '+5 minutes'), 'annulee', 14, 2),
(31, 'CMD-00031', datetime('now', 'localtime', 'start of day', '-11 days', '+15 hours', '+13 minutes'), 'annulee', 7, 1),
(32, 'CMD-00032', datetime('now', 'localtime', 'start of day', '-10 days', '+12 hours', '+59 minutes'), 'annulee', 13, 3),
(33, 'CMD-00033', datetime('now', 'localtime', 'start of day', '-10 days', '+15 hours', '+9 minutes'), 'livree', 5, 2),
(34, 'CMD-00034', datetime('now', 'localtime', 'start of day', '-9 days', '+8 hours', '+47 minutes'), 'livree', 1, 1),
(35, 'CMD-00035', datetime('now', 'localtime', 'start of day', '-9 days', '+9 hours', '+54 minutes'), 'livree', 2, 4),
(36, 'CMD-00036', datetime('now', 'localtime', 'start of day', '-8 days', '+9 hours', '+56 minutes'), 'livree', 4, 4),
(37, 'CMD-00037', datetime('now', 'localtime', 'start of day', '-8 days', '+17 hours', '+33 minutes'), 'livree', 5, 2),
(38, 'CMD-00038', datetime('now', 'localtime', 'start of day', '-7 days', '+12 hours', '+29 minutes'), 'validee', 13, 1),
(39, 'CMD-00039', datetime('now', 'localtime', 'start of day', '-7 days', '+17 hours', '+6 minutes'), 'livree', 9, 2),
(40, 'CMD-00040', datetime('now', 'localtime', 'start of day', '-7 days', '+12 hours', '+10 minutes'), 'annulee', 14, 4),
(41, 'CMD-00041', datetime('now', 'localtime', 'start of day', '-5 days', '+16 hours', '+19 minutes'), 'livree', 3, 2),
(42, 'CMD-00042', datetime('now', 'localtime', 'start of day', '-5 days', '+16 hours', '+9 minutes'), 'validee', 5, 4),
(43, 'CMD-00043', datetime('now', 'localtime', 'start of day', '-5 days', '+11 hours', '+43 minutes'), 'validee', 9, 3),
(44, 'CMD-00044', datetime('now', 'localtime', 'start of day', '-4 days', '+14 hours', '+53 minutes'), 'validee', 1, 1),
(45, 'CMD-00045', datetime('now', 'localtime', 'start of day', '-4 days', '+10 hours', '+47 minutes'), 'annulee', 9, 4),
(46, 'CMD-00046', datetime('now', 'localtime', 'start of day', '-4 days', '+10 hours', '+34 minutes'), 'livree', 14, 2),
(47, 'CMD-00047', datetime('now', 'localtime', 'start of day', '-3 days', '+8 hours', '+57 minutes'), 'validee', 4, 4),
(48, 'CMD-00048', datetime('now', 'localtime', 'start of day', '-2 days', '+16 hours', '+56 minutes'), 'annulee', 10, 4),
(49, 'CMD-00049', datetime('now', 'localtime', 'start of day', '-1 days', '+10 hours', '+56 minutes'), 'livree', 1, 2),
(50, 'CMD-00050', datetime('now', 'localtime', 'start of day', '-0 days', '+12 hours', '+10 minutes'), 'brouillon', 7, 1);

-- 9. LIGNES DE COMMANDE (prix_unitaire = copie du prix du produit au moment de la vente)
INSERT INTO CommandeDetail (id_commande, id_product, quantite, prix_unitaire, total_ligneCommande) VALUES
(1, 3, 24, 35000, 840000),
(2, 7, 2, 18000, 36000),
(2, 1, 4, 12000, 48000),
(2, 14, 4, 23000, 92000),
(3, 7, 15, 18000, 270000),
(3, 4, 5, 25000, 125000),
(3, 8, 1.5, 9000, 13500),
(4, 2, 8, 13000, 104000),
(4, 15, 2, 13500, 27000),
(5, 9, 8, 46000, 368000),
(5, 2, 2, 13000, 26000),
(6, 4, 1.5, 25000, 37500),
(6, 12, 20, 15000, 300000),
(6, 2, 4, 13000, 52000),
(7, 5, 20, 9000, 180000),
(7, 8, 6, 9000, 54000),
(8, 10, 20, 21000, 420000),
(9, 5, 24, 9000, 216000),
(9, 11, 12, 24000, 288000),
(10, 14, 1.5, 23000, 34500),
(11, 4, 10, 25000, 250000),
(11, 11, 8, 24000, 192000),
(12, 9, 15, 46000, 690000),
(12, 5, 8, 9000, 72000),
(12, 12, 15, 15000, 225000),
(13, 2, 1.5, 13000, 19500),
(13, 13, 2, 14000, 28000),
(14, 10, 8, 21000, 168000),
(14, 2, 8, 13000, 104000),
(15, 11, 12, 24000, 288000),
(16, 7, 10, 18000, 180000),
(16, 3, 1.5, 35000, 52500),
(17, 14, 20, 23000, 460000),
(18, 3, 6, 35000, 210000),
(19, 6, 2, 12500, 25000),
(19, 8, 6, 9000, 54000),
(19, 1, 5, 12000, 60000),
(20, 14, 12, 23000, 276000),
(20, 2, 3, 13000, 39000),
(21, 7, 24, 18000, 432000),
(21, 4, 24, 25000, 600000),
(21, 9, 4, 46000, 184000),
(22, 15, 10, 13500, 135000),
(22, 9, 2, 46000, 92000),
(23, 9, 4, 46000, 184000),
(23, 4, 1.5, 25000, 37500),
(23, 10, 2, 21000, 42000),
(24, 9, 4, 46000, 184000),
(25, 10, 10, 21000, 210000),
(25, 8, 8, 9000, 72000),
(25, 4, 4, 25000, 100000),
(26, 11, 20, 24000, 480000),
(27, 4, 4, 25000, 100000),
(28, 5, 10, 9000, 90000),
(29, 1, 20, 12000, 240000),
(30, 7, 10, 18000, 180000),
(31, 7, 1.5, 18000, 27000),
(32, 7, 24, 18000, 432000),
(32, 12, 12, 15000, 180000),
(33, 10, 24, 21000, 504000),
(34, 8, 3, 9000, 27000),
(34, 9, 1.5, 46000, 69000),
(34, 14, 12, 23000, 276000),
(35, 11, 4, 24000, 96000),
(36, 1, 8, 12000, 96000),
(36, 10, 20, 21000, 420000),
(36, 2, 15, 13000, 195000),
(37, 4, 8, 25000, 200000),
(37, 5, 3, 9000, 27000),
(38, 8, 15, 9000, 135000),
(39, 5, 2, 9000, 18000),
(39, 3, 4, 35000, 140000),
(39, 6, 6, 12500, 75000),
(40, 10, 20, 21000, 420000),
(40, 13, 12, 14000, 168000),
(41, 15, 2, 13500, 27000),
(42, 12, 6, 15000, 90000),
(43, 15, 1.5, 13500, 20250),
(43, 14, 2, 23000, 46000),
(44, 13, 20, 14000, 280000),
(44, 3, 5, 35000, 175000),
(45, 9, 2, 46000, 92000),
(45, 1, 2, 12000, 24000),
(46, 9, 3, 46000, 138000),
(46, 3, 1.5, 35000, 52500),
(46, 7, 5, 18000, 90000),
(47, 11, 2, 24000, 48000),
(48, 15, 4, 13500, 54000),
(49, 13, 20, 14000, 280000),
(49, 7, 24, 18000, 432000),
(50, 4, 10, 25000, 250000),
(50, 15, 6, 13500, 81000);

-- 10. TOTAUX : toujours calculés depuis les lignes, jamais saisis à la main
UPDATE Commande SET montant_total = (
    SELECT COALESCE(SUM(total_ligneCommande), 0)
    FROM CommandeDetail d WHERE d.id_commande = Commande.id_commande
);

-- 11. Un client et un produit déjà dans la corbeille (suppression logique)
INSERT INTO Client (nom, prenom, telephone, email, adresse, deleted_at)
VALUES ('Ancien client', 'Test', '0340000099', NULL, 'Antsirabe', datetime('now', 'localtime', '-3 days'));
INSERT INTO Produit (nom, description, quantite_stock, seuil_alerte, id_couleur, id_matiere, prix_unitaire, id_category, deleted_at)
VALUES ('Tulle rose (arrêté)', 'Plus vendu', 0, 0, 3, 4, 6000, 6, datetime('now', 'localtime', '-5 days'));

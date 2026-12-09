<?php

class ProduitRepository {

    const TRIS = [
        'id_produit'     => 'p.id_produit',
        'nom'            => 'p.nom',
        'categorie'      => 'c.nom',
        'prix_unitaire'  => 'p.prix_unitaire',
        'quantite_stock' => 'p.quantite_stock',
    ];

    // Colonnes lues à chaque fois (une seule requête avec jointures)
    const SELECT = "SELECT p.*, c.nom AS categorie, co.libelle AS couleur, co.code_hex, m.libelle AS matiere
                    FROM Produit p
                    JOIN Categorie c ON c.id_categorie = p.id_category
                    LEFT JOIN Couleur co ON co.id_couleur = p.id_couleur
                    LEFT JOIN Matiere m ON m.id_matiere = p.id_matiere";

    private static function db() {
        return Flight::get('db');
    }

    public static function categories() {
        return self::db()->query("SELECT * FROM Categorie ORDER BY nom")->fetchAll();
    }

    public static function couleurs() {
        return self::db()->query("SELECT * FROM Couleur ORDER BY libelle")->fetchAll();
    }

    public static function matieres() {
        return self::db()->query("SELECT * FROM Matiere ORDER BY libelle")->fetchAll();
    }

    private static function filtre($f) {
        $where = ['p.deleted_at IS NULL'];
        $args  = [];
        if ($f['q'] !== '') {
            $where[] = "(p.nom LIKE ? OR p.description LIKE ?)";
            $args[]  = '%' . $f['q'] . '%';
            $args[]  = '%' . $f['q'] . '%';
        }
        if ($f['cat'] > 0) {
            $where[] = "p.id_category = ?";
            $args[]  = $f['cat'];
        }
        if (!empty($f['stock_bas'])) {
            $where[] = "p.quantite_stock <= p.seuil_alerte";
        }
        return ['WHERE ' . implode(' AND ', $where), $args];
    }

    public static function tous($limite, $debut, $f) {
        [$where, $args] = self::filtre($f);
        $col = self::TRIS[$f['tri']] ?? self::TRIS['id_produit'];
        $dir = $f['dir'] === 'asc' ? 'ASC' : 'DESC';

        $st = self::db()->prepare(
            self::SELECT . "
             $where
             ORDER BY $col $dir, p.id_produit DESC
             LIMIT ? OFFSET ?"
        );
        $i = 1;
        foreach ($args as $a) $st->bindValue($i++, $a);
        $st->bindValue($i++, (int)$limite, PDO::PARAM_INT);
        $st->bindValue($i,   (int)$debut,  PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function compter($f) {
        [$where, $args] = self::filtre($f);
        $st = self::db()->prepare("SELECT COUNT(*) FROM Produit p $where");
        $st->execute($args);
        return (int)$st->fetchColumn();
    }

    // Produits vendables, pour le formulaire de commande
    public static function actifs() {
        return self::db()->query(
            "SELECT id_produit, nom, prix_unitaire, quantite_stock FROM Produit WHERE deleted_at IS NULL ORDER BY nom"
        )->fetchAll();
    }

    // Produits sous le seuil d'alerte (tableau de bord)
    public static function stockBas($limite = 5) {
        $st = self::db()->prepare(
            "SELECT id_produit, nom, quantite_stock, seuil_alerte FROM Produit
             WHERE deleted_at IS NULL AND quantite_stock <= seuil_alerte
             ORDER BY quantite_stock ASC LIMIT ?"
        );
        $st->bindValue(1, (int)$limite, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function trouver($id) {
        $st = self::db()->prepare(self::SELECT . " WHERE p.id_produit = ? AND p.deleted_at IS NULL");
        $st->execute([$id]);
        return $st->fetch();
    }

    public static function ajouter($v) {
        $st = self::db()->prepare(
            "INSERT INTO Produit (nom, description, prix_unitaire, quantite_stock, seuil_alerte, id_category, id_couleur, id_matiere, date_creation)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $st->execute([$v['nom'], $v['description'], $v['prix_unitaire'], $v['quantite_stock'], $v['seuil_alerte'],
                      $v['id_category'], $v['id_couleur'] ?: null, $v['id_matiere'] ?: null, date('Y-m-d H:i:s')]);
        return self::db()->lastInsertId();
    }

    public static function categorieExiste($id) {
        $st = self::db()->prepare("SELECT COUNT(*) FROM Categorie WHERE id_categorie = ?");
        $st->execute([$id]);
        return $st->fetchColumn() > 0;
    }

    public static function existe($table, $colonne, $id) {
        $tables = ['Couleur' => 'id_couleur', 'Matiere' => 'id_matiere'];
        if (($tables[$table] ?? null) !== $colonne) return false;
        $st = self::db()->prepare("SELECT COUNT(*) FROM $table WHERE $colonne = ?");
        $st->execute([$id]);
        return $st->fetchColumn() > 0;
    }

    public static function modifier($id, $v) {
        $st = self::db()->prepare(
            "UPDATE Produit SET nom = ?, description = ?, prix_unitaire = ?, quantite_stock = ?, seuil_alerte = ?,
                    id_category = ?, id_couleur = ?, id_matiere = ?
             WHERE id_produit = ?"
        );
        $st->execute([$v['nom'], $v['description'], $v['prix_unitaire'], $v['quantite_stock'], $v['seuil_alerte'],
                      $v['id_category'], $v['id_couleur'] ?: null, $v['id_matiere'] ?: null, $id]);
    }

    // Suppression LOGIQUE
    public static function supprimer($id) {
        $st = self::db()->prepare("UPDATE Produit SET deleted_at = ? WHERE id_produit = ?");
        $st->execute([date('Y-m-d H:i:s'), $id]);
    }

    public static function restaurer($id) {
        $st = self::db()->prepare("UPDATE Produit SET deleted_at = NULL WHERE id_produit = ?");
        $st->execute([$id]);
    }

    public static function supprimerDefinitivement($id) {
        $st = self::db()->prepare("DELETE FROM Produit WHERE id_produit = ? AND deleted_at IS NOT NULL");
        $st->execute([$id]);
    }

    // Nombre de commandes EN COURS (brouillon ou validée) qui utilisent ce produit
    public static function compterCommandesEnCours($id) {
        $st = self::db()->prepare(
            "SELECT COUNT(DISTINCT k.id_commande) FROM CommandeDetail d
             JOIN Commande k ON k.id_commande = d.id_commande
             WHERE d.id_product = ? AND k.deleted_at IS NULL AND k.statut IN ('brouillon', 'validee')"
        );
        $st->execute([$id]);
        return (int)$st->fetchColumn();
    }

    // Nombre total de lignes de commande (même anciennes) qui utilisent ce produit
    public static function compterLignes($id) {
        $st = self::db()->prepare("SELECT COUNT(*) FROM CommandeDetail WHERE id_product = ?");
        $st->execute([$id]);
        return (int)$st->fetchColumn();
    }

    // Ventes récentes du produit (détail), une seule requête
    public static function ventes($id, $limite = 10) {
        $st = self::db()->prepare(
            "SELECT k.id_commande, k.numero_commande, k.date_commande, k.statut, d.quantite, d.prix_unitaire, d.total_ligneCommande
             FROM CommandeDetail d JOIN Commande k ON k.id_commande = d.id_commande
             WHERE d.id_product = ? AND k.deleted_at IS NULL
             ORDER BY k.date_commande DESC LIMIT ?"
        );
        $st->bindValue(1, (int)$id, PDO::PARAM_INT);
        $st->bindValue(2, (int)$limite, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function corbeille() {
        return self::db()->query(
            "SELECT p.*, c.nom AS categorie, (SELECT COUNT(*) FROM CommandeDetail d WHERE d.id_product = p.id_produit) AS nb_lignes
             FROM Produit p JOIN Categorie c ON c.id_categorie = p.id_category
             WHERE p.deleted_at IS NOT NULL ORDER BY p.deleted_at DESC"
        )->fetchAll();
    }

    public static function trouverMemeSupprime($id) {
        $st = self::db()->prepare("SELECT * FROM Produit WHERE id_produit = ?");
        $st->execute([$id]);
        return $st->fetch();
    }
}

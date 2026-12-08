<?php

class ProduitRepository {

    const TRIS = [
        'id_produit'     => 'p.id_produit',
        'nom'            => 'p.nom',
        'categorie'      => 'c.nom',
        'prix_unitaire'  => 'p.prix_unitaire',
        'quantite_stock' => 'p.quantite_stock',
    ];

    private static function db() {
        return Flight::get('db');
    }

    public static function categories() {
        return self::db()->query("SELECT * FROM Categorie ORDER BY nom")->fetchAll();
    }

    private static function filtre($f) {
        $where = [];
        $args  = [];
        if ($f['q'] !== '') {
            $where[] = "p.nom LIKE ?";
            $args[]  = '%' . $f['q'] . '%';
        }
        if ($f['cat'] > 0) {
            $where[] = "p.id_category = ?";
            $args[]  = $f['cat'];
        }
        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $args];
    }

    public static function tous($limite, $debut, $f) {
        [$where, $args] = self::filtre($f);
        $col = self::TRIS[$f['tri']] ?? self::TRIS['id_produit'];
        $dir = $f['dir'] === 'asc' ? 'ASC' : 'DESC';

        $st = self::db()->prepare(
            "SELECT p.*, c.nom AS categorie
             FROM Produit p
             JOIN Categorie c ON c.id_categorie = p.id_category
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

    public static function trouver($id) {
        $st = self::db()->prepare(
            "SELECT p.*, c.nom AS categorie
             FROM Produit p
             JOIN Categorie c ON c.id_categorie = p.id_category
             WHERE p.id_produit = ?"
        );
        $st->execute([$id]);
        return $st->fetch();
    }

    public static function ajouter($v) {
        $st = self::db()->prepare(
            "INSERT INTO Produit (nom, prix_unitaire, quantite_stock, id_category) VALUES (?, ?, ?, ?)"
        );
        $st->execute([$v['nom'], $v['prix_unitaire'], $v['quantite_stock'], $v['id_category']]);
        return self::db()->lastInsertId();
    }

    public static function categorieExiste($id) {
        $st = self::db()->prepare("SELECT COUNT(*) FROM Categorie WHERE id_categorie = ?");
        $st->execute([$id]);
        return $st->fetchColumn() > 0;
    }

    public static function modifier($id, $v) {
        $st = self::db()->prepare(
            "UPDATE Produit SET nom = ?, prix_unitaire = ?, quantite_stock = ?, id_category = ? WHERE id_produit = ?"
        );
        $st->execute([$v['nom'], $v['prix_unitaire'], $v['quantite_stock'], $v['id_category'], $id]);
    }

    public static function supprimer($id) {
        $st = self::db()->prepare("DELETE FROM Produit WHERE id_produit = ?");
        $st->execute([$id]);
    }
}

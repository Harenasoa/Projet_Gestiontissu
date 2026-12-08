<?php

class ProduitRepository {

    private static function db() {
        return Flight::get('db');
    }

        public static function categories() {
        return self::db()->query(
            "SELECT * FROM Categorie ORDER BY nom"
        )->fetchAll();
    }


public static function tous($limite, $debut) {
    $st = self::db()->prepare(
        "SELECT p.*, c.nom AS categorie
         FROM Produit p
         JOIN Categorie c ON c.id_categorie = p.id_category
         ORDER BY p.id_produit DESC
         LIMIT ? OFFSET ?"
    );

    $st->bindValue(1, (int)$limite, PDO::PARAM_INT);
    $st->bindValue(2, (int)$debut, PDO::PARAM_INT);

    $st->execute();

    return $st->fetchAll();
}

public static function compter() {
    return self::db()->query(
        "SELECT COUNT(*) FROM Produit"
    )->fetchColumn();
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
            "INSERT INTO Produit (nom, prix_unitaire, quantite_stock, id_category)
             VALUES (?, ?, ?, ?)"
        );

        $st->execute([
            $v['nom'],
            $v['prix_unitaire'],
            $v['quantite_stock'],
            $v['id_category']
        ]);

        return self::db()->lastInsertId();
    }

        public static function categorieExiste($id) {
        $st = self::db()->prepare(
            "SELECT COUNT(*) FROM Categorie WHERE id_categorie = ?"
        );

        $st->execute([$id]);

        return $st->fetchColumn() > 0;
    }


        public static function modifier($id, $v) {
        $st = self::db()->prepare(
            "UPDATE Produit
             SET nom = ?, prix_unitaire = ?, quantite_stock = ?, id_category = ?
             WHERE id_produit = ?"
        );

        $st->execute([
            $v['nom'],
            $v['prix_unitaire'],
            $v['quantite_stock'],
            $v['id_category'],
            $id
        ]);
    }

    public static function supprimer($id) {
    $st = self::db()->prepare(
        "DELETE FROM Produit WHERE id_produit = ?"
    );

    $st->execute([$id]);
}

}
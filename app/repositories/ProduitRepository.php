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


        public static function tous() {
        return self::db()->query(
            "SELECT p.*, c.nom AS categorie
             FROM Produit p
             JOIN Categorie c ON c.id_categorie = p.id_category
             ORDER BY p.id_produit DESC"
        )->fetchAll();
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


}
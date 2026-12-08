<?php

class ProduitValidator {

    public static function valider() {

        $d = Flight::request()->data;

        $v = [
            'nom'            => trim((string)$d->nom),
            'prix_unitaire'  => trim((string)$d->prix_unitaire),
            'quantite_stock' => trim((string)$d->quantite_stock),
            'id_category'    => (int)$d->id_category,
        ];

        $e = [];


        if ($v['nom'] === '') {
            $e['nom'] = "Le nom est obligatoire.";
        }

        if (!is_numeric($v['prix_unitaire']) || $v['prix_unitaire'] < 0) {
            $e['prix_unitaire'] = "Prix : nombre >= 0.";
        }

        if (!is_numeric($v['quantite_stock']) || $v['quantite_stock'] < 0) {
            $e['quantite_stock'] = "Stock : nombre >= 0.";
        }

        if (!ProduitRepository::categorieExiste($v['id_category'])) {
            $e['id_category'] = "Choisis une catégorie.";
        }

        return [$v, $e];
    }
}
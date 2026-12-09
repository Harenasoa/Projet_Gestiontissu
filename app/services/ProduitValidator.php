<?php

class ProduitValidator {

    // Règles (côté serveur, toujours appliquées) :
    //  nom         : obligatoire, 2 à 80 caractères
    //  catégorie   : obligatoire, doit exister
    //  prix        : nombre > 0 et <= 10 000 000 Ar
    //  stock       : nombre >= 0 (mètres)
    //  seuil       : nombre >= 0
    //  couleur/matière : facultatives, doivent exister si choisies
    public static function valider() {

        $d = Flight::request()->data;

        $v = [
            'nom'            => trim((string)$d->nom),
            'description'    => trim((string)$d->description),
            'prix_unitaire'  => str_replace([' ', ','], ['', '.'], trim((string)$d->prix_unitaire)),
            'quantite_stock' => str_replace([' ', ','], ['', '.'], trim((string)$d->quantite_stock)),
            'seuil_alerte'   => str_replace([' ', ','], ['', '.'], trim((string)$d->seuil_alerte)),
            'id_category'    => (int)$d->id_category,
            'id_couleur'     => (int)$d->id_couleur,
            'id_matiere'     => (int)$d->id_matiere,
        ];
        if ($v['seuil_alerte'] === '') $v['seuil_alerte'] = '10';

        $e = [];

        if ($v['nom'] === '') {
            $e['nom'] = "Le nom est obligatoire.";
        } elseif (mb_strlen($v['nom']) < 2 || mb_strlen($v['nom']) > 80) {
            $e['nom'] = "Le nom doit contenir entre 2 et 80 caractères.";
        }

        if (mb_strlen($v['description']) > 255) {
            $e['description'] = "La description est trop longue (255 caractères max).";
        }

        if ($v['prix_unitaire'] === '') {
            $e['prix_unitaire'] = "Le prix au mètre est obligatoire.";
        } elseif (!is_numeric($v['prix_unitaire']) || $v['prix_unitaire'] <= 0) {
            $e['prix_unitaire'] = "Le prix doit être un nombre supérieur à 0 (ex : 12500).";
        } elseif ($v['prix_unitaire'] > 10000000) {
            $e['prix_unitaire'] = "Le prix semble trop élevé (10 000 000 Ar max).";
        }

        if ($v['quantite_stock'] === '' || !is_numeric($v['quantite_stock']) || $v['quantite_stock'] < 0) {
            $e['quantite_stock'] = "Le stock doit être un nombre de mètres supérieur ou égal à 0.";
        }

        if (!is_numeric($v['seuil_alerte']) || $v['seuil_alerte'] < 0) {
            $e['seuil_alerte'] = "Le seuil d'alerte doit être un nombre supérieur ou égal à 0.";
        }

        if (!ProduitRepository::categorieExiste($v['id_category'])) {
            $e['id_category'] = "Choisissez une catégorie.";
        }

        if ($v['id_couleur'] && !ProduitRepository::existe('Couleur', 'id_couleur', $v['id_couleur'])) {
            $e['id_couleur'] = "Couleur inconnue.";
        }
        if ($v['id_matiere'] && !ProduitRepository::existe('Matiere', 'id_matiere', $v['id_matiere'])) {
            $e['id_matiere'] = "Matière inconnue.";
        }

        return [$v, $e];
    }
}

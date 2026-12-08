<?php
class ProduitController { 
    private static function afficher($vue, $titre, $donnees = []) {
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', ['titre' => $titre]);
    }


    public static function index() {
        Garde::exigerConnexion();

        $produits = ProduitRepository::tous();

        self::afficher('produits/index', 'Produits', [
            'produits' => $produits
        ]);
    }

    public static function show($id) {
        Garde::exigerConnexion();

        $p = ProduitRepository::trouver($id);

        if (!$p) {
            self::page404();
            return;
        }

        self::afficher('produits/show', 'Détail du produit', [
            'produit' => $p
        ]);
    }

}

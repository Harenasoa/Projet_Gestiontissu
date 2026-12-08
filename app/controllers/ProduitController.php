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


        private static function formulaire($titre, $action, $valeurs, $erreurs, $retour) {
        self::afficher('produits/form', $titre, [
            'titre'      => $titre,
            'action'     => $action,
            'valeurs'    => $valeurs,
            'erreurs'    => $erreurs,
            'retour'     => $retour,
            'categories' => ProduitRepository::categories(),
        ]);
    }


        public static function create() {
        Garde::exigerRole(1);

        self::formulaire(
            'Nouveau produit',
            url('/produits'),
            [
                'nom' => '',
                'prix_unitaire' => '',
                'quantite_stock' => 0,
                'id_category' => ''
            ],
            [],
            url('/produits')
        );
    }


        public static function store() {
        Garde::exigerRole(1);

        [$v, $e] = ProduitValidator::valider();

        if ($e) {
            self::formulaire(
                'Nouveau produit',
                url('/produits'),
                $v,
                $e,
                url('/produits')
            );
            return;
        }

        $id = ProduitRepository::ajouter($v);

        Flight::redirect('/produits/' . $id);
    }

}

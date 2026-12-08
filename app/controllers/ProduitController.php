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


  private static function valider() {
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

        [$v, $e] = self::valider();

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

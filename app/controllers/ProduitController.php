<?php
class ProduitController { 
    private static function afficher($vue, $titre, $donnees = []) {
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', ['titre' => $titre]);
    }


        public static function page404() {
        Flight::response()->status(404); 
        self::afficher('404', 'Page introuvable');
    }


public static function index() {
    Garde::exigerConnexion();

    $parPage = 5;

    $page = (int)(Flight::request()->query->page ?? 1);

    if ($page < 1) {
        $page = 1;
    }

    $total = ProduitRepository::compter();
    $totalPages = max(1, ceil($total / $parPage));

    if ($page > $totalPages) {
        $page = $totalPages;
    }

    $debut = ($page - 1) * $parPage;

    $produits = ProduitRepository::tous($parPage, $debut);

    self::afficher('produits/index', 'Produits', [
        'produits' => $produits,
        'page' => $page,
        'totalPages' => $totalPages,
        'total' => $total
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


        public static function edit($id) {
        Garde::exigerRole(1);

        $p = ProduitRepository::trouver($id);

        if (!$p) {
            self::page404();
            return;
        }

        self::formulaire(
            'Modifier le produit',
            url('/produits/' . $id . '/modifier'),
            $p,
            [],
            url('/produits/' . $id)
        );
    }

      public static function update($id) {
        Garde::exigerRole(1);

        if (!ProduitRepository::trouver($id)) {
            self::page404();
            return;
        }

        [$v, $e] = ProduitValidator::valider();

        if ($e) {
            self::formulaire(
                'Modifier le produit',
                url('/produits/' . $id . '/modifier'),
                $v,
                $e,
                url('/produits/' . $id)
            );
            return;
        }

        ProduitRepository::modifier($id, $v);

        Flight::redirect('/produits/' . $id);
    }


    public static function delete($id) {
    Garde::exigerRole(1);

    $p = ProduitRepository::trouver($id);

    if (!$p) {
        self::page404();
        return;
    }

    ProduitRepository::supprimer($id);
    Flight::redirect('/produits');
}

}

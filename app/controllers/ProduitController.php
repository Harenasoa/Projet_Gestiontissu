<?php
// Lecture : tous les utilisateurs connectés. Écriture : administrateur (gestionnaire) uniquement.
class ProduitController {

    const PAR_PAGE = 12;

    // Tri proposé dans la liste déroulante : [colonne, sens, libellé]
    const ORDRES = [
        'recent'     => ['id_produit', 'desc', 'Plus récents'],
        'nom'        => ['nom', 'asc', 'Nom (A → Z)'],
        'prix_asc'   => ['prix_unitaire', 'asc', 'Prix croissant'],
        'prix_desc'  => ['prix_unitaire', 'desc', 'Prix décroissant'],
        'stock_asc'  => ['quantite_stock', 'asc', 'Stock le plus bas'],
        'categorie'  => ['categorie', 'asc', 'Catégorie'],
    ];

    public static function page404() {
        page_erreur(404);
    }

    public static function index() {
        Garde::exigerConnexion();
        memoriser_liste('produits');

        $q = Flight::request()->query;
        $ordre = isset(self::ORDRES[(string)$q->ordre]) ? (string)$q->ordre : 'recent';

        $f = [
            'q'         => trim((string)$q->q),
            'cat'       => (int)$q->cat,
            'stock_bas' => (int)$q->stock_bas === 1 ? 1 : 0,
            'ordre'     => $ordre,
            'tri'       => self::ORDRES[$ordre][0],
            'dir'       => self::ORDRES[$ordre][1],
        ];

        $total = ProduitRepository::compter($f);
        $totalPages = max(1, (int)ceil($total / self::PAR_PAGE));
        $page = min(max(1, (int)$q->page), $totalPages);

        afficher('produits/index', 'Tissus', [
            'produits'   => ProduitRepository::tous(self::PAR_PAGE, ($page - 1) * self::PAR_PAGE, $f),
            'page'       => $page,
            'totalPages' => $totalPages,
            'total'      => $total,
            'f'          => $f,
            'categories' => ProduitRepository::categories(),
            'ordres'     => self::ORDRES,
        ]);
    }

    public static function show($id) {
        Garde::exigerConnexion();
        $p = ProduitRepository::trouver($id);
        if (!$p) {
            self::page404();
            return;
        }
        afficher('produits/show', $p['nom'], [
            'produit' => $p,
            'ventes'  => est_gestionnaire() ? ProduitRepository::ventes($id) : [],
            'retour'  => url_liste('produits', '/produits'),
        ], ['Tissus' => url_liste('produits', '/produits'), $p['nom'] => null]);
    }

    private static function formulaire($titre, $action, $valeurs, $erreurs, $retour) {
        $ariane = ['Tissus' => url_liste('produits', '/produits')];
        if (!empty($valeurs['id_produit'])) {
            $ariane[$valeurs['nom']] = url('/produits/' . $valeurs['id_produit']);
        }
        $ariane[$titre] = null;
        afficher('produits/form', $titre, [
            'titre'      => $titre,
            'action'     => $action,
            'valeurs'    => $valeurs,
            'erreurs'    => $erreurs,
            'retour'     => $retour,
            'categories' => ProduitRepository::categories(),
            'couleurs'   => ProduitRepository::couleurs(),
            'matieres'   => ProduitRepository::matieres(),
        ], $ariane);
    }

    public static function create() {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);

        self::formulaire(
            'Nouveau tissu',
            url('/produits'),
            [
                'nom' => '', 'description' => '', 'prix_unitaire' => '', 'quantite_stock' => 0,
                'seuil_alerte' => 10, 'id_category' => '', 'id_couleur' => '', 'id_matiere' => ''
            ],
            [],
            url_liste('produits', '/produits')
        );
    }

    public static function store() {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);
        if (refuser_doublon()) return;

        [$v, $e] = ProduitValidator::valider();

        if ($e) {
            flash('danger', 'Tissu non enregistré : corrigez les champs signalés.');
            self::formulaire('Nouveau tissu', url('/produits'), $v, $e, url_liste('produits', '/produits'));
            return;
        }

        $id = ProduitRepository::ajouter($v);
         noter_envoi('/produits/' . $id);
        flash('success', 'Tissu « ' . $v['nom'] . ' » ajouté.');
        Flight::redirect('/produits/' . $id);
    }

    public static function edit($id) {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);

        $p = ProduitRepository::trouver($id);
        if (!$p) {
            self::page404();
            return;
        }

        self::formulaire('Modifier le tissu', url('/produits/' . $id . '/modifier'), $p, [], url('/produits/' . $id));
    }

    public static function update($id) {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);

        if (!ProduitRepository::trouver($id)) {
            self::page404();
            return;
        }

        [$v, $e] = ProduitValidator::valider();

        if ($e) {
            flash('danger', 'Modifications non enregistrées : corrigez les champs signalés.');
            self::formulaire('Modifier le tissu', url('/produits/' . $id . '/modifier'), $v + ['id_produit' => $id], $e, url('/produits/' . $id));
            return;
        }

        ProduitRepository::modifier($id, $v);
        flash('success', 'Tissu modifié. Le nouveau prix s\'appliquera aux prochaines commandes uniquement.');
        Flight::redirect('/produits/' . $id);
    }

    // Suppression logique. Bloquée si le tissu est dans une commande en cours.
    public static function delete($id) {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);

        $p = ProduitRepository::trouver($id);
        if (!$p) {
            self::page404();
            return;
        }

        $enCours = ProduitRepository::compterCommandesEnCours($id);
        if ($enCours > 0) {
            flash('danger', "« {$p['nom']} » n'a pas été supprimé : il est utilisé dans $enCours commande(s) en cours. Terminez ces commandes d'abord.");
            rediriger_liste('produits', '/produits');
            return;
        }

        ProduitRepository::supprimer($id);
        Journal::noter('suppression_logique', 'produit #' . $id, $p['nom']);
        flash('success', "Tissu « {$p['nom']} » placé dans la corbeille.");
        rediriger_liste('produits', '/produits');
    }
}

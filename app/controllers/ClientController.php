<?php
class ClientController {

    const PAR_PAGE = 5; 

    private static function repo() {
        return new ClientRepository(Flight::get('db'));
    }

    private static $messages = [
        'cree'      => ['success', 'Client créé avec succès.'],
        'modifie'   => ['success', 'Client modifié avec succès.'],
        'supprime'  => ['success', 'Client supprimé.'],
        'commandes' => ['danger',  'Impossible de supprimer : ce client a des commandes.'],
    ];

    private static function afficher($vue, $titre, $donnees = [], $ariane = []) {
        afficher($vue, $titre, $donnees, $ariane);
    }


    public static function index() {
        Garde::exigerConnexion();
        memoriser_liste('clients');
        $repo = self::repo();
        $q = Flight::request()->query;
        
        $f = [
            'q'   => trim((string)$q->q),
            'tri' => isset(ClientRepository::TRIS[(string)$q->tri]) ? (string)$q->tri : 'id_client',
            'dir' => (string)$q->dir === 'asc' ? 'asc' : 'desc',
        ];

        $total = $repo->compter($f);
        $nbPages = max(1, (int)ceil($total / self::PAR_PAGE));
        $page = min(max(1, (int)$q->page), $nbPages);

        self::afficher('clients/index', 'Clients', [
            'clients' => $repo->listerPage($page, self::PAR_PAGE, $f),
            'page'    => $page,
            'nbPages' => $nbPages,
            'total'   => $total,
            'f'       => $f,
        ]);
    }

    public static function show($id) {
        Garde::exigerConnexion();
        $repo = self::repo();
        $client = $repo->trouver($id);
        if (!$client) { self::page404(); return; }

        self::afficher('clients/show', 'Client ' . $client['nom'], [
            'client'    => $client,
            'commandes' => $repo->commandes($id, est_gestionnaire() ? null : utilisateur_id()),
            'retour'    => url_liste('clients', '/clients'),
        ], ['Clients' => url_liste('clients', '/clients'), trim($client['nom'] . ' ' . $client['prenom']) => null]);
    }

//     public static function page404() {
//         Flight::response()->status(404); 
//         self::afficher('404', 'Page introuvable');
//     }

//  public static function create() {
//         Garde::exigerConnexion();
//         self::afficher('clients/form', 'Nouveau client', [
//             'titre'   => 'Nouveau client',
//             'action'  => url('/clients'),
//             'valeurs' => ['nom' => '', 'prenom' => '', 'telephone' => '', 'email' => '', 'adresse' => ''],
//             'erreurs' => [],
//             'retour'  => url('/clients'),
//         ]);
//     }

//     public static function store() {
//         Garde::exigerConnexion();
//         $res = ClientValidator::valider((array)Flight::request()->data->getData());

//         if (!$res['ok']) {
//             self::afficher('clients/form', 'Nouveau client', [
//                 'titre'   => 'Nouveau client',
//                 'action'  => url('/clients'),
//                 'valeurs' => $res['valeurs'],
//                 'erreurs' => $res['erreurs'],
//                 'retour'  => url('/clients'),
//             ]);
//             return;
//         }

//         $id = self::repo()->creer($res['valeurs']);
//         Flight::redirect('/clients/' . $id . '?msg=cree');
//     }

//     public static function edit($id) {
//         Garde::exigerConnexion();
//         $client = self::repo()->trouver($id);
//         if (!$client) { self::page404(); return; }

//         self::afficher('clients/form', 'Modifier le client', [
//             'titre'   => 'Modifier le client',
//             'action'  => url('/clients/' . $id . '/modifier'),
//             'valeurs' => $client,
//             'erreurs' => [],
//             'retour'  => url('/clients/' . $id),
//         ]);
//     }

//     public static function update($id) {
//         Garde::exigerConnexion();
//         $repo = self::repo();
//         if (!$repo->trouver($id)) { self::page404(); return; }

//         $res = ClientValidator::valider((array)Flight::request()->data->getData());

//         if (!$res['ok']) {
//             self::afficher('clients/form', 'Modifier le client', [
//                 'titre'   => 'Modifier le client',
//                 'action'  => url('/clients/' . $id . '/modifier'),
//                 'valeurs' => $res['valeurs'],
//                 'erreurs' => $res['erreurs'],
//                 'retour'  => url('/clients/' . $id),
//             ]);
//             return;
//         }

//         $repo->modifier($id, $res['valeurs']);
//         Flight::redirect('/clients/' . $id . '?msg=modifie');
//     }

//         public static function delete($id) {
//         Garde::exigerRole(1);
//         $repo = self::repo();
//         if (!$repo->trouver($id)) { self::page404(); return; }

//         if ($repo->compterCommandes($id) > 0) {
//             Flight::redirect('/clients/' . $id . '?msg=commandes');
//             return;
//         }

//         $repo->supprimer($id);
//         Flight::redirect('/clients?msg=supprime');
//     }



}

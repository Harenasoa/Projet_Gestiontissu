<?php
class ClientController {

    const PAR_PAGE = 10;

    private static function repo() {
        return new ClientRepository(Flight::get('db'));
    }

    private static function afficher($vue, $titre, $donnees = [], $ariane = []) {
        afficher($vue, $titre, $donnees, $ariane);
    }

    public static function index() {
        Garde::exigerConnexion();
        memoriser_liste('clients');
        $repo = self::repo();
        $q = Flight::request()->query;

        // Paramètres de tri et de recherche lus dans l'adresse (ils y restent)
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

        // Un vendeur ne voit que SES commandes pour ce client
        self::afficher('clients/show', 'Client ' . $client['nom'], [
            'client'    => $client,
            'commandes' => $repo->commandes($id, est_admin() ? null : utilisateur_id()),
            'retour'    => url_liste('clients', '/clients'),
        ], ['Clients' => url_liste('clients', '/clients'), trim($client['nom'] . ' ' . $client['prenom']) => null]);
    }

    public static function page404() {
        page_erreur(404);
    }

    private static function formulaire($titre, $action, $valeurs, $erreurs, $retour) {
        $ariane = ['Clients' => url_liste('clients', '/clients')];
        if (!empty($valeurs['id_client'])) {
            $ariane[$valeurs['nom']] = url('/clients/' . $valeurs['id_client']);
        }
        $ariane[$titre] = null;
        self::afficher('clients/form', $titre, [
            'titre'   => $titre,
            'action'  => $action,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'retour'  => $retour,
        ], $ariane);
    }

    public static function create() {
        Garde::exigerConnexion();
        self::formulaire('Nouveau client', url('/clients'),
            ['nom' => '', 'prenom' => '', 'telephone' => '', 'email' => '', 'adresse' => ''],
            [], url_liste('clients', '/clients'));
    }

    public static function store() {
        Garde::exigerConnexion();
        $res = ClientValidator::valider((array)Flight::request()->data->getData());

        if (!$res['ok']) {
            flash('danger', "Client non enregistré : corrigez les champs signalés.");
            self::formulaire('Nouveau client', url('/clients'), $res['valeurs'], $res['erreurs'], url_liste('clients', '/clients'));
            return;
        }

        $id = self::repo()->creer($res['valeurs']);
        flash('success', 'Client « ' . $res['valeurs']['nom'] . ' » créé avec succès.');
        Flight::redirect('/clients/' . $id);
    }

    public static function edit($id) {
        Garde::exigerConnexion();
        $client = self::repo()->trouver($id);
        if (!$client) { self::page404(); return; }

        self::formulaire('Modifier le client', url('/clients/' . $id . '/modifier'), $client, [], url('/clients/' . $id));
    }

    public static function update($id) {
        Garde::exigerConnexion();
        $repo = self::repo();
        if (!$repo->trouver($id)) { self::page404(); return; }

        $res = ClientValidator::valider((array)Flight::request()->data->getData());

        if (!$res['ok']) {
            flash('danger', "Modifications non enregistrées : corrigez les champs signalés.");
            self::formulaire('Modifier le client', url('/clients/' . $id . '/modifier'),
                $res['valeurs'] + ['id_client' => $id], $res['erreurs'], url('/clients/' . $id));
            return;
        }

        $repo->modifier($id, $res['valeurs']);
        flash('success', 'Client modifié avec succès.');
        Flight::redirect('/clients/' . $id);
    }

    // Suppression logique, réservée à l'administrateur.
    // Bloquée si le client a des commandes en cours (brouillon ou validée).
    public static function delete($id) {
        Garde::exigerRole(1);
        $repo = self::repo();
        $client = $repo->trouver($id);
        if (!$client) { self::page404(); return; }

        $enCours = $repo->compterCommandesEnCours($id);
        if ($enCours > 0) {
            flash('danger', "« {$client['nom']} » n'a pas été supprimé : il a $enCours commande(s) en cours. Livrez-les ou annulez-les d'abord.");
            Flight::redirect('/clients/' . $id);
            return;
        }

        $repo->supprimer($id);
        Journal::noter('suppression_logique', 'client #' . $id, $client['nom']);
        flash('success', "Client « {$client['nom']} » placé dans la corbeille. Ses commandes passées sont conservées.");
        rediriger_liste('clients', '/clients');
    }
}

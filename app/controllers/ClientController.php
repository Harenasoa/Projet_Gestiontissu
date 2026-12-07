<?php
class ClientController {

    const PAR_PAGE = 5; 

    private static function repo() {
        return new ClientRepository(Flight::get('db'));
    }

    private static function afficher($vue, $titre, $donnees = []) {
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', ['titre' => $titre]);
    }


    public static function index() {
        $repo  = self::repo();
        $total = $repo->compter();
        $nbPages = max(1, (int)ceil($total / self::PAR_PAGE));

        $page = (int)Flight::request()->query->page;
        if ($page < 1) $page = 1;
        if ($page > $nbPages) $page = $nbPages;

        $cle = (string)Flight::request()->query->msg;

        self::afficher('clients/index', 'Clients', [
            'clients' => $repo->listerPage($page, self::PAR_PAGE),
            'page'    => $page,
            'nbPages' => $nbPages,
            'total'   => $total,
            'message' => self::$messages[$cle] ?? null,
        ]);
    }

 public static function show($id) {
        $client = self::repo()->trouver($id);
        if (!$client) { self::page404(); return; }

        $cle = (string)Flight::request()->query->msg;
        self::afficher('clients/show', 'Détail du client', [
            'client'  => $client,
            'message' => self::$messages[$cle] ?? null,
        ]);
    }

    public static function page404() {
        Flight::response()->status(404); 
        self::afficher('404', 'Page introuvable');
    }

}

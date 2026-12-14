<?php
// Une route = un écran = une adresse partageable.
// Les droits sont TOUJOURS vérifiés dans les contrôleurs (Garde), pas seulement dans les vues.

// ---------- Erreurs : jamais de trace technique affichée ----------
Flight::map('notFound', function () {
    page_erreur(404);
});

// Mauvaise méthode (ex. GET sur une adresse qui n'accepte que POST) : page 404 propre
Flight::map('methodNotFound', function () {
    page_erreur(404);
});

Flight::map('error', function (Throwable $ex) {
    // Le détail technique part dans un fichier de log, l'utilisateur voit un message simple
    $ligne = date('Y-m-d H:i:s') . ' ' . get_class($ex) . ': ' . $ex->getMessage()
           . ' (' . $ex->getFile() . ':' . $ex->getLine() . ")\n";
    @file_put_contents(__DIR__ . '/../storage/logs/erreurs.log', $ligne, FILE_APPEND);
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    Flight::set('erreur_fatale', true);
    try {
        Flight::render('500', [], 'contenu');
        $html = Flight::view()->fetch('layout', ['titre' => 'Erreur', 'ariane' => []]);
    } catch (Throwable $t) {
        $html = '<h1>Une erreur est survenue</h1><p>Réessayez plus tard.</p>';
    }
    Flight::response()->clearBody()->status(500)->write($html)->send();
});

// ---------- Adresse e-mail non vérifiée : lecture seule ----------
// Tant que l'adresse n'est pas vérifiée, toute action d'écriture (POST) et tout formulaire de
// création/modification sont refusés, sauf le profil et le renvoi du lien. Consulter les listes reste possible.
Flight::before('start', function () {
    if (!Garde::estConnecte()) return;
    $req = Flight::request();
    $chemin = (string) parse_url($req->url, PHP_URL_PATH);
    $base = rtrim(str_replace('\\', '/', (string) Flight::get('flight.base_url')), '/');
    if ($base !== '' && strpos($chemin, $base) === 0) {
        $chemin = substr($chemin, strlen($base)) ?: '/';
    }
    $ecriture = $req->method === 'POST' || preg_match('#/(nouveau|nouvelle|modifier)$#', $chemin);
    $autorise = strpos($chemin, '/profil') === 0 || strpos($chemin, '/verification') === 0;
    if ($ecriture && !$autorise && !email_verifie()) {
        flash('danger', 'Vérifiez votre adresse e-mail pour utiliser cette fonction (lien envoyé à l\'inscription).');
        Flight::redirect('/profil');
        exit;
    }
});

// ---------- Accueil ----------
// Visiteur (non connecté) : page d'accueil publique. Connecté : page d'accueil selon le rôle.
Flight::route('GET /', function () {
    if (Garde::estConnecte()) {
        Flight::redirect(page_accueil());
        return;
    }
    Flight::render('accueil');
});

// ---------- Authentification ----------
Flight::route('GET /inscription', ['AuthController', 'afficherInscription']);
Flight::route('POST /inscription', ['AuthController', 'traiterInscription']);
Flight::route('GET /connexion', ['AuthController', 'afficherConnexion']);
Flight::route('POST /connexion', ['AuthController', 'traiterConnexion']);
Flight::route('GET /deconnexion', ['AuthController', 'deconnecter']);

// Mot de passe oublié et vérification de l'e-mail
Flight::route('GET /mot-de-passe-oublie',                  ['CompteController', 'afficherDemande']);
Flight::route('POST /mot-de-passe-oublie',                 ['CompteController', 'traiterDemande']);
Flight::route('GET /reinitialiser/@jeton:[0-9a-f]{64}',    ['CompteController', 'afficherReinitialisation']);
Flight::route('POST /reinitialiser/@jeton:[0-9a-f]{64}',   ['CompteController', 'traiterReinitialisation']);
Flight::route('GET /verifier-email/@jeton:[0-9a-f]{64}',   ['CompteController', 'verifierEmail']);
Flight::route('POST /verification/renvoyer',               ['CompteController', 'renvoyerVerification']);

// ---------- Tableau de bord ----------
Flight::route('GET /dashboard', ['DashboardController', 'index']);

// ---------- Clients ----------
Flight::route('GET /clients',                       ['ClientController', 'index']);
Flight::route('GET /clients/nouveau',               ['ClientController', 'create']);
Flight::route('POST /clients',                      ['ClientController', 'store']);
Flight::route('GET /clients/@id:[0-9]+',            ['ClientController', 'show']);
Flight::route('GET /clients/@id:[0-9]+/modifier',   ['ClientController', 'edit']);
Flight::route('POST /clients/@id:[0-9]+/modifier',  ['ClientController', 'update']);
Flight::route('POST /clients/@id:[0-9]+/supprimer', ['ClientController', 'delete']);

// ---------- Produits (tissus) ----------
Flight::route('GET /produits',                       ['ProduitController', 'index']);
Flight::route('GET /produits/@id:[0-9]+',            ['ProduitController', 'show']);
Flight::route('GET /produits/nouveau',               ['ProduitController', 'create']);
Flight::route('POST /produits',                      ['ProduitController', 'store']);
Flight::route('GET /produits/@id:[0-9]+/modifier',   ['ProduitController', 'edit']);
Flight::route('POST /produits/@id:[0-9]+/modifier',  ['ProduitController', 'update']);
Flight::route('POST /produits/@id:[0-9]+/supprimer', ['ProduitController', 'delete']);

// ---------- Commandes ----------
Flight::route('GET /commandes',                                       ['CommandeController', 'index']);
Flight::route('GET /commandes/nouvelle',                              ['CommandeController', 'create']);
Flight::route('POST /commandes',                                      ['CommandeController', 'store']);
Flight::route('GET /commandes/@id:[0-9]+',                            ['CommandeController', 'show']);
Flight::route('POST /commandes/@id:[0-9]+/lignes',                    ['CommandeController', 'ajouterLigne']);
Flight::route('POST /commandes/@id:[0-9]+/lignes/@ligne:[0-9]+',      ['CommandeController', 'modifierLigne']);
Flight::route('POST /commandes/@id:[0-9]+/lignes/@ligne:[0-9]+/supprimer', ['CommandeController', 'supprimerLigne']);
Flight::route('POST /commandes/@id:[0-9]+/statut',                    ['CommandeController', 'changerStatut']);
Flight::route('POST /commandes/@id:[0-9]+/supprimer',                 ['CommandeController', 'delete']);

// ---------- Profil ----------
Flight::route('GET /profil',               ['ProfilController', 'index']);
Flight::route('POST /profil',              ['ProfilController', 'modifierInfos']);
Flight::route('POST /profil/mot-de-passe', ['ProfilController', 'modifierMotDePasse']);
Flight::route('POST /profil/preferences',  ['ProfilController', 'modifierPreferences']);

// ---------- Test de connexion ----------
Flight::route('GET /ping', function () {
    Flight::response()->header('Cache-Control', 'no-store')->status(204);
});

// ---------- Administration (rôle 1 uniquement) ----------
Flight::route('GET /admin',                                ['AdminController', 'utilisateurs']);
Flight::route('POST /admin/utilisateurs/@id:[0-9]+/role',  ['AdminController', 'changerRole']);

Flight::route('GET /admin/journal',                        ['AdminController', 'journal']);

Flight::route('GET /categories',                            ['AdminController', 'categories']);
Flight::route('POST /categories',                           ['AdminController', 'ajouterCategorie']);
Flight::route('POST /categories/@id:[0-9]+/modifier',       ['AdminController', 'modifierCategorie']);
Flight::route('POST /categories/@id:[0-9]+/supprimer',      ['AdminController', 'supprimerCategorie']);

Flight::route('GET /corbeille',                             ['AdminController', 'corbeille']);
Flight::route('POST /corbeille/@type/@id:[0-9]+/restaurer', ['AdminController', 'restaurer']);
Flight::route('POST /corbeille/@type/@id:[0-9]+/definitif', ['AdminController', 'supprimerDefinitivement']);

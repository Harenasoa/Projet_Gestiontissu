<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/Garde.php';
require_once __DIR__ . '/services/ClientValidator.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/ClientRepository.php';

// ---------- ACCUEIL & TEST ----------

Flight::route('GET /', function () {
    if (Garde::estConnecte()) {
        Flight::redirect('/dashboard');
        return;
    }

    Flight::redirect('/connexion');
});

Flight::route('GET /test-db', function () {
    $db = Flight::get('db');
    $resultat = $db->query("SELECT sqlite_version()")->fetch();
    echo "Connexion SQLite réussie !";
    echo "<br>Version SQLite : " . e($resultat['sqlite_version()']);
});

// ---------- AUTHENTIFICATION ----------

Flight::route('GET /inscription', ['AuthController', 'afficherInscription']);
Flight::route('POST /inscription', ['AuthController', 'traiterInscription']);

Flight::route('GET /connexion', ['AuthController', 'afficherConnexion']);
Flight::route('POST /connexion', ['AuthController', 'traiterConnexion']);

Flight::route('GET /deconnexion', ['AuthController', 'deconnecter']);

Flight::route('GET /dashboard', ['AuthController', 'afficherDashboard']);
Flight::route('GET /admin', ['AuthController', 'afficherAdmin']);

// ---------- CLIENTS ----------

Flight::route('GET /clients',                       ['ClientController', 'index']);
Flight::route('GET /clients/nouveau',               ['ClientController', 'create']);
Flight::route('POST /clients',                      ['ClientController', 'store']);
Flight::route('GET /clients/@id:[0-9]+',            ['ClientController', 'show']);
Flight::route('GET /clients/@id:[0-9]+/modifier',   ['ClientController', 'edit']);
Flight::route('POST /clients/@id:[0-9]+/modifier',  ['ClientController', 'update']);
Flight::route('POST /clients/@id:[0-9]+/supprimer', ['ClientController', 'delete']);

// ---------- PRODUITS ----------

Flight::route('GET /produits', function () {
    Garde::exigerConnexion();

    $db = Flight::get('db');
    $requete = $db->query("SELECT * FROM Produit");
    $produits = $requete->fetchAll();
    Flight::json($produits);
});

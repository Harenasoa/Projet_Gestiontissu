<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/Garde.php';
require_once __DIR__ . '/services/ClientValidator.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/ClientRepository.php';

Flight::route('GET /', function () {
    echo "Bienvenue dans GestionTissus";
});


Flight::route('GET /inscription', ['AuthController', 'afficherInscription']);
Flight::route('POST /inscription', ['AuthController', 'traiterInscription']);

Flight::route('GET /connexion', ['AuthController', 'afficherConnexion']);
Flight::route('POST /connexion', ['AuthController', 'traiterConnexion']);

Flight::route('GET /deconnexion', ['AuthController', 'deconnecter']);

Flight::route('GET /dashboard', ['AuthController', 'afficherDashboard']);
Flight::route('GET /admin', ['AuthController', 'afficherAdmin']);


Flight::route('GET /clients',                       ['ClientController', 'index']);
Flight::route('GET /clients/nouveau',               ['ClientController', 'create']);
Flight::route('POST /clients',                      ['ClientController', 'store']);
Flight::route('GET /clients/@id:[0-9]+',            ['ClientController', 'show']);
Flight::route('GET /clients/@id:[0-9]+/modifier',   ['ClientController', 'edit']);
Flight::route('POST /clients/@id:[0-9]+/modifier',  ['ClientController', 'update']);
Flight::route('POST /clients/@id:[0-9]+/supprimer', ['ClientController', 'delete']);

Flight::route('GET /produits',                       ['ProduitController', 'index']);
Flight::route('GET /produits/@id:[0-9]+',            ['ProduitController', 'show']);
Flight::route('GET /produits/nouveau',               ['ProduitController', 'create']);
Flight::route('POST /produits',                      ['ProduitController', 'store']);
Flight::route('GET /produits/@id:[0-9]+/modifier',   ['ProduitController', 'edit']);
Flight::route('POST /produits/@id:[0-9]+/modifier',  ['ProduitController', 'update']);
Flight::route('POST /produits/@id:[0-9]+/supprimer', ['ProduitController', 'delete']);


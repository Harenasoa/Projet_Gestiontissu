<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/Garde.php';
require_once __DIR__ . '/repositories/UserRepository.php';

<<<<<<< HEAD
Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

Flight::route('GET /clients',                          ['ClientController', 'index']);
Flight::route('GET /clients/nouveau',                  ['ClientController', 'create']);
Flight::route('POST /clients',                         ['ClientController', 'store']);
Flight::route('GET /clients/@id:[0-9]+',               ['ClientController', 'show']);
Flight::route('GET /clients/@id:[0-9]+/modifier',      ['ClientController', 'edit']);
Flight::route('POST /clients/@id:[0-9]+/modifier',     ['ClientController', 'update']);
Flight::route('POST /clients/@id:[0-9]+/supprimer',    ['ClientController', 'delete']);
=======
Flight::route('GET /inscription', ['AuthController', 'afficherInscription']);
Flight::route('POST /inscription', ['AuthController', 'traiterInscription']);

Flight::route('GET /connexion', ['AuthController', 'afficherConnexion']);
Flight::route('POST /connexion', ['AuthController', 'traiterConnexion']);

Flight::route('GET /deconnexion', ['AuthController', 'deconnecter']);

Flight::route('GET /dashboard', ['AuthController', 'afficherDashboard']);
Flight::route('GET /admin', ['AuthController', 'afficherAdmin']);
>>>>>>> 684e3d1 (ajustement et  modification authentification)

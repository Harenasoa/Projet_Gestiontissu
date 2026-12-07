<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';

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

<?php
require_once __DIR__ . '/vendor/autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = require __DIR__ . '/config/database.php';

require_once __DIR__ . '/app/helpers.php';
require_once __DIR__ . '/app/repositories/ClientRepository.php';
require_once __DIR__ . '/app/services/ClientValidator.php';
require_once __DIR__ . '/app/controllers/ClientController.php';
require_once 'app/repositories/ProduitRepository.php';
require_once 'app/controllers/ProduitController.php';
require_once 'app/services/ProduitValidator.php';

Flight::set('db', $db);
Flight::map('db', function () use ($db) {
    return $db;
});

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$baseUrl = ($scriptDir === '/' || $scriptDir === '.') ? '/' : rtrim($scriptDir, '/');
Flight::set('flight.base_url', $baseUrl);
Flight::set('flight.views.path', __DIR__ . '/app/views');

require_once __DIR__ . '/app/helpers.php';
require_once __DIR__ . '/app/routes.php';

Flight::start();


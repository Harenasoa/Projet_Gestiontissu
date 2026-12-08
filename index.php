<?php
require_once __DIR__ . '/vendor/autoload.php';

<<<<<<< HEAD
=======
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

>>>>>>> 684e3d1 (ajustement et  modification authentification)
$db = require __DIR__ . '/config/database.php';
Flight::set('db', $db);
Flight::set('flight.views.path', __DIR__ . '/app/views');

require_once __DIR__ . '/app/helpers.php';
require_once __DIR__ . '/app/repositories/ClientRepository.php';
require_once __DIR__ . '/app/services/ClientValidator.php';
require_once __DIR__ . '/app/controllers/ClientController.php';

<<<<<<< HEAD
=======
Flight::map('db', function () use ($db) {
    return $db;
});

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$baseUrl = ($scriptDir === '/' || $scriptDir === '.') ? '/' : rtrim($scriptDir, '/');
Flight::set('flight.base_url', $baseUrl);
Flight::set('flight.views.path', __DIR__ . '/app/views');

require_once __DIR__ . '/app/routes.php';

>>>>>>> 684e3d1 (ajustement et  modification authentification)
Flight::route('/', function () {
    echo "Bienvenue dans GestionTissus<br><a href='" . url('/clients') . "'>Voir les clients</a>";
});

Flight::route('/test-db', function () use ($db) {
    $resultat = $db->query("SELECT sqlite_version()")->fetch();
    echo "Connexion SQLite réussie !";
    echo "<br>Version SQLite : " . $resultat['sqlite_version()'];
});

<<<<<<< HEAD
require_once __DIR__ . '/app/routes.php';


Flight::start();
=======
Flight::route('/produits', function () use ($db) {
    Garde::exigerConnexion();

    $requete = $db->query("SELECT * FROM Produit");
    $produits = $requete->fetchAll();
    Flight::json($produits);
});

Flight::start();
>>>>>>> 684e3d1 (ajustement et  modification authentification)

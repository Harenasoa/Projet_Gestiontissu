<?php

require_once __DIR__ . '/vendor/autoload.php';

// Connexion à la base de données
$db = require __DIR__ . '/config/database.php';

// Route d'accueil
Flight::route('/', function () {
    echo "Bienvenue dans GestionTissus";
});

// Route de test de connexion
Flight::route('/test-db', function () use ($db) {

    $resultat = $db->query("SELECT sqlite_version()")->fetch();

    echo "Connexion SQLite réussie !";
    echo "<br>Version SQLite : " . $resultat['sqlite_version()'];
});

// Démarrer FlightPHP
Flight::start();
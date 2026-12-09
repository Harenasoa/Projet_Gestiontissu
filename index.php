<?php
// Serveur intégré de PHP (php -S localhost:8000 index.php) :
// seuls les fichiers de /public sont servis tels quels (CSS, JS).
if (PHP_SAPI === 'cli-server') {
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (strpos($chemin, '/public/') === 0 && is_file(__DIR__ . $chemin)) {
        return false;
    }
}

require_once __DIR__ . '/vendor/autoload.php';

date_default_timezone_set('Indian/Antananarivo');

if (session_status() === PHP_SESSION_NONE) {
    // Cookie de session non lisible en JavaScript et non envoyé par un autre site
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

$db = require __DIR__ . '/config/database.php';

require_once __DIR__ . '/app/helpers.php';

// Chargement des classes (repositories, services, contrôleurs)
foreach (['repositories', 'services', 'controllers'] as $dossier) {
    foreach (glob(__DIR__ . '/app/' . $dossier . '/*.php') as $fichier) {
        require_once $fichier;
    }
}

Flight::set('db', $db);
Flight::map('db', function () use ($db) {
    return $db;
});

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$baseUrl = ($scriptDir === '/' || $scriptDir === '.') ? '/' : rtrim($scriptDir, '/');
Flight::set('flight.base_url', $baseUrl);
Flight::set('flight.views.path', __DIR__ . '/app/views');
Flight::set('flight.log_errors', false);

require_once __DIR__ . '/app/routes.php';

Flight::start();

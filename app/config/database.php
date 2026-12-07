
<?php

$databasePath = __DIR__ . '/../database/gestion_tissus.db';

$db = new PDO('sqlite:' . $databasePath);

$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Activer les clés étrangères
$db->exec("PRAGMA foreign_keys = ON");

return $db;

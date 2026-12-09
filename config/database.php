<?php

$databasePath = __DIR__ . '/../database/gestion_tissus.db';
$nouvelleBase = !file_exists($databasePath) || filesize($databasePath) === 0;

$db = new PDO('sqlite:' . $databasePath);

$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$db->exec("PRAGMA foreign_keys = ON");

// Première lancement : la base est créée automatiquement depuis schema.sql et seed.sql
if ($nouvelleBase) {
    $db->exec(file_get_contents(__DIR__ . '/../database/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/../database/seed.sql'));
}

return $db;

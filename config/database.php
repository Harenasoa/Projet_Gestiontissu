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
} else {
    // Migration douce pour les bases déjà créées avant l'ajout de UserPreference
    $db->exec(
        "CREATE TABLE IF NOT EXISTS UserPreference (
            id_utilisateur INTEGER PRIMARY KEY,
            langue TEXT NOT NULL DEFAULT 'fr' CHECK (langue IN ('fr', 'en')),
            notifications INTEGER NOT NULL DEFAULT 1 CHECK (notifications IN (0, 1)),
            date_modification DATETIME DEFAULT NULL,
            FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE
        )"
    );
}

return $db;

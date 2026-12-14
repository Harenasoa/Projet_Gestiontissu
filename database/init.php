<?php
// Recrée la base SQLite à partir de schema.sql puis seed.sql.
// Utilisation : php database/init.php

$chemin = __DIR__ . '/gestion_tissus.db';

if (file_exists($chemin)) {
    unlink($chemin);
}

$db = new PDO('sqlite:' . $chemin);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');
$db->exec(file_get_contents(__DIR__ . '/schema.sql'));
$db->exec(file_get_contents(__DIR__ . '/seed.sql'));

foreach (['Utilisateur', 'Client', 'Produit', 'Commande', 'CommandeDetail'] as $table) {
    $n = $db->query("SELECT COUNT(*) FROM $table")->fetchColumn();
    echo str_pad($table, 16) . " : $n lignes\n";
}
echo "Base recréée : $chemin\n";
echo "Comptes de démonstration (mot de passe : tissu2026) :\n";
echo "  admin@gestiontissus.mg (Administrateur)\n  harena@gestiontissus.mg (Gestionnaire)\n  marie@gestiontissus.mg (Utilisateur)\n";

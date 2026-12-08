<?php
// Petites fonctions utiles pour les vues

// Protège l'affichage (évite l'injection de HTML/JS)
if (!function_exists('e')) {
    function e($valeur) {
        return htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
    }
}

// Construit un lien correct même si le projet est dans un sous-dossier (ex: /Projet_Gestiontissu)
if (!function_exists('url')) {
    function url($chemin) {
        $base = Flight::get('flight.base_url');
        if ($base === null) {
            $base = Flight::request()->base;
        }
        $base = rtrim(str_replace('\\', '/', (string)$base), '/');
        return $base . $chemin;
    }
}

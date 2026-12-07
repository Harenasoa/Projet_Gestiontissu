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
        return rtrim(Flight::request()->base, '/') . $chemin;
    }
}

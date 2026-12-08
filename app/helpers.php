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


function afficher($vue, $titre, $donnees = [], $ariane = []) {
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'ariane' => $ariane]);
}

function memoriser_liste($cle) {
    $_SESSION['listes'][$cle] = Flight::request()->url;
}

function th_tri($chemin, array $f, $colonne, $libelle, $classe = '') {
    $actif = $f['tri'] === $colonne;
    $dir = ($actif && $f['dir'] === 'asc') ? 'desc' : 'asc';
    $fleche = $actif ? ($f['dir'] === 'asc' ? ' ▲' : ' ▼') : '';
    $aria = $actif ? ' aria-sort="' . ($f['dir'] === 'asc' ? 'ascending' : 'descending') . '"' : '';
    return '<th' . ($classe ? ' class="' . $classe . '"' : '') . $aria . '><a class="th-sort" href="' . e(lien_liste($chemin, $f, ['tri' => $colonne, 'dir' => $dir, 'page' => 1])) . '">'
         . e($libelle) . $fleche . '</a></th>';
}
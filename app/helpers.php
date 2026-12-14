<?php

if (!function_exists('e')) {
    function e($valeur) {
        return htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
    }
}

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

// ---------- Utilisateur connecté ----------

function utilisateur_id() {
    return (int)($_SESSION['user']['id'] ?? 0);
}

// Rôles : 1 = Administrateur, 2 = Gestionnaire, 3 = Utilisateur
const ROLE_ADMIN = 1;
const ROLE_GESTIONNAIRE = 2;
const ROLE_UTILISATEUR = 3;

function role_courant() {
    return (int)($_SESSION['user']['id_role'] ?? 0);
}

// Administrateur seulement : comptes, rôles, journal, suppression définitive
function est_admin() {
    return role_courant() === ROLE_ADMIN;
}

// Gestionnaire ou administrateur : tissus, statuts, tableau de bord, toute la boutique
function est_gestionnaire() {
    return in_array(role_courant(), [ROLE_ADMIN, ROLE_GESTIONNAIRE], true);
}

// Page d'accueil selon le rôle (l'utilisateur n'a pas de tableau de bord)
function page_accueil() {
    return est_gestionnaire() ? '/dashboard' : '/commandes';
}

function libelle_role($role = null) {
    $role = $role === null ? role_courant() : (int)$role;
    return [ROLE_ADMIN => t('role_admin'), ROLE_GESTIONNAIRE => t('role_gestionnaire'), ROLE_UTILISATEUR => t('role_utilisateur')][$role] ?? '?';
}

// ---------- Langue et traductions ----------


function langue() {
    if (!isset($_SESSION['prefs']) && utilisateur_id() && !Flight::get('erreur_fatale')) {
        Preferences::charger();
    }
    $l = $_SESSION['prefs']['langue'] ?? 'fr';
    return isset(Preferences::LANGUES[$l]) ? $l : 'fr';
}


function t($cle, array $params = []) {
    static $textes = [];
    foreach (['fr', langue()] as $l) {
        if (!isset($textes[$l])) $textes[$l] = require __DIR__ . '/lang/' . $l . '.php';
    }
    $texte = $textes[langue()][$cle] ?? $textes['fr'][$cle] ?? $cle;
    foreach ($params as $k => $v) {
        $texte = str_replace('{' . $k . '}', (string)$v, $texte);
    }
    return $texte;
}


function afficher($vue, $titre, $donnees = [], $ariane = []) {
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'ariane' => $ariane]);
}


function page_erreur($code) {
    $titres = [403 => 'Accès refusé', 404 => 'Page introuvable', 500 => 'Erreur'];
    Flight::response()->status($code);
    afficher((string)$code, $titres[$code] ?? 'Erreur');
}

// ---------- Messages de retour (affichés une seule fois après une redirection) ----------

function flash($type, $message) {
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function lire_flash() {
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

// ---------- Retour vers une liste avec ses filtres ----------


function memoriser_liste($cle) {
    $_SESSION['listes'][$cle] = Flight::request()->url;
}


function url_liste($cle, $defaut) {
    if (!empty($_SESSION['listes'][$cle])) {
        $base = rtrim((string)Flight::get('flight.base_url'), '/');
        $memo = $_SESSION['listes'][$cle];
        return (strpos($memo, $base) === 0 ? '' : $base) . $memo;
    }
    return url($defaut);
}


function rediriger_liste($cle, $defaut) {
    Flight::redirect($_SESSION['listes'][$cle] ?? $defaut);
}

// ---------- Formulaires ----------

function classe_invalide($erreurs, $champ) {
    return isset($erreurs[$champ]) ? 'is-invalid' : '';
}


function erreur_champ($erreurs, $champ) {
    if (!isset($erreurs[$champ])) return '';
    return '<div class="invalid-feedback d-block" id="err-' . e($champ) . '">⚠ ' . e($erreurs[$champ]) . '</div>';
}

// ---------- Formats d'affichage ----------

function format_ar($montant) {
    return number_format((float)$montant, 0, ',', ' ') . ' Ar';
}

function format_m($quantite) {
    $q = (float)$quantite;
    $texte = ($q == floor($q)) ? number_format($q, 0, ',', ' ') : number_format($q, 2, ',', ' ');
    return $texte . ' m';
}

function format_date($date, $avecHeure = true) {
    if (!$date) return '';
    $t = strtotime($date);
    return $avecHeure ? date('d/m/Y H:i', $t) : date('d/m/Y', $t);
}

// ---------- Statuts de commande ----------

const STATUTS = [
    'brouillon' => ['Brouillon', 't-draft', '✎'],
    'validee'   => ['Validée',   't-new',   '✔'],
    'livree'    => ['Livrée',    't-ok',    '⛟'],
    'annulee'   => ['Annulée',   't-cancel', '✕'],
];

// Badge avec texte + icône (pas seulement une couleur)
function badge_statut($statut) {
    [$libelle, $classe, $icone] = STATUTS[$statut] ?? [$statut, '', ''];
    return '<span class="tag ' . $classe . '"><span aria-hidden="true">' . $icone . '</span> ' . e($libelle) . '</span>';
}

// ---------- Échantillon de tissu (motif CSS selon la couleur) ----------

function motif_tissu($hex, $id) {
    $hex = preg_match('/^#[0-9a-fA-F]{6}$/', (string)$hex) ? $hex : '#9aa3b5';
    $motifs = [
        "repeating-linear-gradient(90deg, $hex 0 8px, #ffffff 8px 12px)",
        "repeating-linear-gradient(45deg, $hex 0 3px, #ffffff55 3px 7px), $hex",
        "radial-gradient(circle at 8px 8px, #ffffffaa 3px, transparent 4px) 0 0/16px 16px, $hex",
        "repeating-linear-gradient(0deg, $hex 0 3px, #00000022 3px 6px), $hex",
        "repeating-linear-gradient(135deg, $hex 0 2px, #ffffff66 2px 6px), $hex",
    ];
    return $motifs[(int)$id % count($motifs)];
}

// ---------- État « liste vide » avec consigne ----------

function etat_vide($titre, $texte, $lien = null, $libelleLien = '+ Ajouter') {
    $html = '<div class="empty"><div class="sw" aria-hidden="true"></div>'
          . '<h3>' . e($titre) . '</h3><p>' . e($texte) . '</p>';
    if ($lien) {
        $html .= '<a class="btn btn-primary" href="' . e($lien) . '">' . e($libelleLien) . '</a>';
    }
    return $html . '</div>';
}

// ---------- Tri par colonne (en-tête cliquable, conserve les autres filtres) ----------

function lien_liste($chemin, array $filtres, array $modif = []) {
    $p = array_merge($filtres, $modif);
    $p = array_filter($p, function ($v) { return $v !== '' && $v !== 0 && $v !== null && $v !== '0'; });
    return url($chemin) . ($p ? '?' . http_build_query($p) : '');
}

function th_tri($chemin, array $f, $colonne, $libelle, $classe = '') {
    $actif = $f['tri'] === $colonne;
    $dir = ($actif && $f['dir'] === 'asc') ? 'desc' : 'asc';
    $fleche = $actif ? ($f['dir'] === 'asc' ? ' ▲' : ' ▼') : '';
    $aria = $actif ? ' aria-sort="' . ($f['dir'] === 'asc' ? 'ascending' : 'descending') . '"' : '';
    return '<th' . ($classe ? ' class="' . $classe . '"' : '') . $aria . '><a class="th-sort" href="' . e(lien_liste($chemin, $f, ['tri' => $colonne, 'dir' => $dir, 'page' => 1])) . '">'
         . e($libelle) . $fleche . '</a></th>';
}


function pagination($chemin, array $f, $page, $nbPages) {
    if ($nbPages <= 1) return '';
    $html = '<nav aria-label="Pagination"><ul class="pagination justify-content-center flex-wrap mt-3">';
    $html .= '<li class="page-item ' . ($page <= 1 ? 'disabled' : '') . '"><a class="page-link" href="' . e(lien_liste($chemin, $f, ['page' => $page - 1])) . '">‹ Précédent</a></li>';
    $debut = max(1, $page - 2);
    $fin = min($nbPages, $page + 2);
    if ($debut > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . e(lien_liste($chemin, $f, ['page' => 1])) . '">1</a></li>';
        if ($debut > 2) $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
    }
    for ($i = $debut; $i <= $fin; $i++) {
        $html .= '<li class="page-item ' . ($i === $page ? 'active' : '') . '"><a class="page-link" href="' . e(lien_liste($chemin, $f, ['page' => $i])) . '">' . $i . '</a></li>';
    }
    if ($fin < $nbPages) {
        if ($fin < $nbPages - 1) $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
        $html .= '<li class="page-item"><a class="page-link" href="' . e(lien_liste($chemin, $f, ['page' => $nbPages])) . '">' . $nbPages . '</a></li>';
    }
    $html .= '<li class="page-item ' . ($page >= $nbPages ? 'disabled' : '') . '"><a class="page-link" href="' . e(lien_liste($chemin, $f, ['page' => $page + 1])) . '">Suivant ›</a></li>';
    return $html . '</ul></nav>';
}

// ---------- E-mails (envoi SIMULÉ : écrits dans storage/logs/mails.log) ----------

function envoyer_mail($destinataire, $sujet, $corps) {
    $ligne = '[' . date('Y-m-d H:i:s') . "] À : $destinataire | Sujet : $sujet\n$corps\n---\n";
    @file_put_contents(__DIR__ . '/../storage/logs/mails.log', $ligne, FILE_APPEND);
}


function lien_absolu($chemin) {
    $req = Flight::request();
    return $req->scheme . '://' . $req->host . url($chemin);
}


function email_verifie() {
    static $cache = [];
    $id = utilisateur_id();
    if (!isset($cache[$id])) {
        $st = Flight::db()->prepare("SELECT email_verified_at FROM Utilisateur WHERE id_utilisateur = ?");
        $st->execute([$id]);
        $cache[$id] = (bool) $st->fetchColumn();
    }
    return $cache[$id];
}

function champ_cle_envoi() {
    return '<input type="hidden" name="cle_envoi" value="' . bin2hex(random_bytes(16)) . '">';
}

function envoi_deja_fait() {
    $cle = (string)Flight::request()->data->cle_envoi;
    return preg_match('/^[0-9a-f]{32}$/', $cle) ? ($_SESSION['envois'][$cle] ?? null) : null;
}

function noter_envoi($urlCree) {
    $cle = (string)Flight::request()->data->cle_envoi;
    if (!preg_match('/^[0-9a-f]{32}$/', $cle)) return;
    $_SESSION['envois'][$cle] = $urlCree;
    $_SESSION['envois'] = array_slice($_SESSION['envois'], -50, null, true);   // on garde les 50 dernières
}

function refuser_doublon() {
    $url = envoi_deja_fait();
    if ($url === null) return false;
    flash('success', t('deja_enregistre'));
    Flight::redirect($url);
    return true;
}
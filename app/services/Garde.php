<?php
class Garde {

    // Déconnexion automatique après 2 heures sans activité
    const DUREE_SESSION = 7200;

    public static function estConnecte() {
        if (empty($_SESSION['user']) || !is_array($_SESSION['user']) || empty($_SESSION['user']['id'])) {
            return false;
        }
        $derniere = $_SESSION['derniere_activite'] ?? time();
        if (time() - $derniere > self::DUREE_SESSION) {
            $_SESSION = [];
            flash('danger', 'Votre session a expiré. Reconnectez-vous.');
            return false;
        }
        $_SESSION['derniere_activite'] = time();
        return true;
    }

    // Bloque si personne n'est connecté : le visiteur est renvoyé vers la page d'accueil publique
    public static function exigerConnexion() {
        if (!self::estConnecte()) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            Flight::redirect('/');
            exit;
        }
    }

    // Bloque si l'utilisateur n'a pas le bon rôle (1 = Administrateur, 2 = Gestionnaire, 3 = Utilisateur)
    public static function exigerRole($rolesAutorises) {
        self::exigerConnexion();

        $roles = is_array($rolesAutorises) ? array_map('intval', $rolesAutorises) : [(int) $rolesAutorises];
        $roleUtilisateur = (int) ($_SESSION['user']['id_role'] ?? 0);

        if (!in_array($roleUtilisateur, $roles, true)) {
            self::refuser();
        }
    }

    // Affiche une page 403 claire (texte + icône) et arrête la requête
    public static function refuser($message = null) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        Flight::view()->set('message', $message);
        Flight::render('403', [], 'contenu');
        $html = Flight::view()->fetch('layout', ['titre' => 'Accès refusé', 'ariane' => []]);
        Flight::halt(403, $html);
    }
}

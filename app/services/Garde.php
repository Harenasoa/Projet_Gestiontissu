<?php
class Garde {

    public static function estConnecte() {
        return !empty($_SESSION['user']) && is_array($_SESSION['user']) && !empty($_SESSION['user']['id']);
    }

    // Bloque si personne n'est connecté
    public static function exigerConnexion() {
        if (!self::estConnecte()) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            Flight::redirect('/connexion');
            exit;
        }
    }

    // Bloque si l'utilisateur n'a pas le bon rôle (1 = Administrateur, 2 = Vendeur)
    public static function exigerRole($rolesAutorises) {
        self::exigerConnexion();

        $roles = is_array($rolesAutorises) ? array_map('intval', $rolesAutorises) : [(int) $rolesAutorises];
        $roleUtilisateur = (int) ($_SESSION['user']['id_role'] ?? 0);

        if (!in_array($roleUtilisateur, $roles, true)) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            Flight::halt(403, 'Accès refusé');
        }
    }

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

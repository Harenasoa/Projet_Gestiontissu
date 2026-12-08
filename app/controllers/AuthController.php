<?php
class AuthController {

    // ---------- INSCRIPTION ----------

    public static function afficherInscription() {
        if (Garde::estConnecte()) {
            Flight::redirect('/dashboard');
            return;
        }

        Flight::render('auth/inscription', [
            'erreur' => '',
            'succes' => false,
            'nom'    => '',
            'email'  => ''
        ]);
    }

    public static function traiterInscription() {
        if (Garde::estConnecte()) {
            Flight::redirect('/dashboard');
            return;
        }

        $req = Flight::request();
        $nom = trim((string) ($req->data->nom ?? ''));
        $email = strtolower(trim((string) ($req->data->email ?? '')));
        $mdp = (string) ($req->data->mot_de_passe ?? '');

        if ($nom === '' || $email === '' || $mdp === '') {
            Flight::render('auth/inscription', [
                'erreur' => 'Veuillez remplir tous les champs.',
                'succes' => false,
                'nom'    => $nom,
                'email'  => $email
            ]);
            return;
        }

        $repo = new UserRepository(Flight::db());
        $service = new UserService($repo);
        $erreur = $service->inscrire($nom, $email, $mdp);

        if ($erreur) {
            Flight::render('auth/inscription', [
                'erreur' => $erreur,
                'succes' => false,
                'nom'    => $nom,
                'email'  => $email
            ]);
            return;
        }

        Flight::render('auth/inscription', [
            'erreur' => '',
            'succes' => true,
            'nom'    => '',
            'email'  => ''
        ]);
    }

    // ---------- CONNEXION ----------

    public static function afficherConnexion() {
        if (Garde::estConnecte()) {
            Flight::redirect('/dashboard');
            return;
        }

        Flight::render('auth/connexion', ['erreur' => '', 'email' => '']);
    }

    public static function traiterConnexion() {
        if (Garde::estConnecte()) {
            Flight::redirect('/dashboard');
            return;
        }

        $req = Flight::request();
        $email = strtolower(trim((string) ($req->data->email ?? '')));
        $mdp = (string) ($req->data->mot_de_passe ?? '');

        if ($email === '' || $mdp === '') {
            Flight::render('auth/connexion', [
                'erreur' => 'Veuillez remplir tous les champs.',
                'email'  => $email
            ]);
            return;
        }

        $repo = new UserRepository(Flight::db());
        $service = new UserService($repo);
        $user = $service->connecter($email, $mdp);

        if ($user) {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
            $_SESSION['user'] = [
                'id'      => (int) $user['id_utilisateur'],
                'nom'     => $user['nom'],
                'email'   => $user['email'],
                'id_role' => (int) $user['id_role']
            ];
            Flight::redirect('/dashboard');
            return;
        }

        Flight::render('auth/connexion', [
            'erreur' => 'Email ou mot de passe incorrect.',
            'email'  => $email
        ]);
    }

    // ---------- DÉCONNEXION ----------

    public static function deconnecter() {
        $_SESSION = [];

        if (ini_get('session.use_cookies') && session_status() === PHP_SESSION_ACTIVE) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        Flight::redirect('/connexion');
    }

    // ---------- PAGES PROTÉGÉES ----------

    public static function afficherDashboard() {
        Garde::exigerConnexion();

        Flight::render('auth/dashboard', [
            'nom'     => $_SESSION['user']['nom'],
            'id_role' => (int) $_SESSION['user']['id_role']
        ]);
    }

    public static function afficherAdmin() {
        Garde::exigerRole(1);

        Flight::render('auth/admin', ['nom' => $_SESSION['user']['nom']]);
    }
}

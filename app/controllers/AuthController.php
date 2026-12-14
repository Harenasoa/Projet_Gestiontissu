<?php
class AuthController {

    private static function service() {
        return new UserService(new UserRepository(Flight::db()));
    }

    // ---------- INSCRIPTION ----------

    public static function afficherInscription() {
        if (Garde::estConnecte()) {
            Flight::redirect(page_accueil());
            return;
        }

        afficher('auth/inscription', 'Inscription', [
            'valeurs' => ['nom' => '', 'prenom' => '', 'email' => ''],
            'erreurs' => [],
        ]);
    }

    public static function traiterInscription() {
        if (Garde::estConnecte()) {
            Flight::redirect(page_accueil());
            return;
        }

        // Seuls ces champs sont lus : un champ « id_role » envoyé en plus est ignoré
        [$valeurs, $erreurs] = self::service()->inscrire((array) Flight::request()->data->getData());

        if ($erreurs) {
            afficher('auth/inscription', 'Inscription', [
                'valeurs' => $valeurs,
                'erreurs' => $erreurs,
            ]);
            return;
        }

        // E-mail de vérification (envoi simulé) : l'accès reste limité tant que le lien n'est pas ouvert
        CompteController::envoyerVerification((new UserRepository(Flight::db()))->trouverParEmail($valeurs['email']));

        flash('success', 'Compte créé. Un lien de vérification a été envoyé à votre adresse (voir README). Vous pouvez vous connecter.');
        Flight::redirect('/connexion');
    }

    // ---------- CONNEXION ----------

    public static function afficherConnexion() {
        if (Garde::estConnecte()) {
            Flight::redirect(page_accueil());
            return;
        }

        afficher('auth/connexion', 'Connexion', ['erreur' => '', 'email' => '']);
    }

    public static function traiterConnexion() {
        if (Garde::estConnecte()) {
            Flight::redirect(page_accueil());
            return;
        }

        $req = Flight::request();
        $email = strtolower(trim((string) ($req->data->email ?? '')));
        $mdp = (string) ($req->data->mot_de_passe ?? '');

        $resultat = self::service()->connecter($email, $mdp);

        if (isset($resultat['user'])) {
            $user = $resultat['user'];
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
            $_SESSION['user'] = [
                'id'      => (int) $user['id_utilisateur'],
                'nom'     => trim($user['prenom'] . ' ' . $user['nom']),
                'email'   => $user['email'],
                'id_role' => (int) $user['id_role']
            ];
            $_SESSION['derniere_activite'] = time();
            Preferences::charger(); 
            flash('success', 'Bienvenue ' . $_SESSION['user']['nom'] . ' !');
            Flight::redirect(page_accueil());
            return;
        }

        afficher('auth/connexion', 'Connexion', [
            'erreur' => $resultat['erreur'],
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

        Flight::redirect('/');   // retour à la page d'accueil publique
    }
}

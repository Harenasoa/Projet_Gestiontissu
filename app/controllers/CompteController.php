<?php
// Sécurité du compte : mot de passe oublié et vérification de l'adresse e-mail.
// Les e-mails sont simulés : le lien est écrit dans storage/logs/mails.log.
class CompteController {

    const VALIDITE_RESET_MIN = 30;     // le lien de réinitialisation vit 30 minutes
    const VALIDITE_VERIF_MIN = 1440;   // le lien de vérification vit 24 heures

    private static function repo() {
        return new UserRepository(Flight::db());
    }

    // ---------- MOT DE PASSE OUBLIÉ ----------

    public static function afficherDemande() {
        afficher('auth/mot_de_passe_oublie', 'Mot de passe oublié', ['erreur' => '', 'email' => '']);
    }

    public static function traiterDemande() {
        $email = strtolower(trim((string) Flight::request()->data->email));

        if ($email === '') {
            afficher('auth/mot_de_passe_oublie', 'Mot de passe oublié', ['erreur' => 'Saisissez votre adresse e-mail.', 'email' => '']);
            return;
        }
        // Limite par adresse, appliquée aussi aux adresses inconnues : rien ne trahit l'existence d'un compte
        if (Jeton::tropDeDemandes($email, 'reset')) {
            afficher('auth/mot_de_passe_oublie', 'Mot de passe oublié', [
                'erreur' => 'Trop de demandes. Patientez ' . Jeton::FENETRE_MINUTES . ' minutes avant de réessayer.',
                'email'  => $email,
            ]);
            return;
        }
        Jeton::noterDemande($email, 'reset');

        $user = self::repo()->trouverParEmail($email);
        if ($user) {
            Jeton::invalider($user['id_utilisateur'], 'reset');
            $jeton = Jeton::creer($user['id_utilisateur'], 'reset', self::VALIDITE_RESET_MIN);
            envoyer_mail($user['email'], 'Réinitialisation du mot de passe Tisstrack',
                "Pour choisir un nouveau mot de passe (lien valable " . self::VALIDITE_RESET_MIN . " minutes, usage unique) :\n"
                . lien_absolu('/reinitialiser/' . $jeton));
        }

        // Même message que le compte existe ou non
        flash('success', 'Si un compte existe avec cette adresse, un lien de réinitialisation vient d\'être envoyé.');
        Flight::redirect('/connexion');
    }

    public static function afficherReinitialisation($jeton) {
        if (!Jeton::trouver($jeton, ['reset'])) {
            flash('danger', 'Ce lien est invalide, expiré ou déjà utilisé. Refaites une demande.');
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }
        afficher('auth/reinitialiser', 'Nouveau mot de passe', ['jeton' => $jeton, 'erreurs' => []]);
    }

    public static function traiterReinitialisation($jeton) {
        $ligne = Jeton::trouver($jeton, ['reset']);
        if (!$ligne) {
            flash('danger', 'Ce lien est invalide, expiré ou déjà utilisé. Refaites une demande.');
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }

        $d = Flight::request()->data;
        $erreur = UserService::verifierNouveauMotDePasse((string) $d->mot_de_passe, (string) $d->confirmation);
        if ($erreur) {
            afficher('auth/reinitialiser', 'Nouveau mot de passe', ['jeton' => $jeton, 'erreurs' => [$erreur[0] => $erreur[1]]]);
            return;
        }

        $repo = self::repo();
        $user = $repo->trouver($ligne['id_utilisateur']);
        $repo->modifierMotDePasse($user['id_utilisateur'], password_hash((string) $d->mot_de_passe, PASSWORD_DEFAULT));
        Jeton::utiliser($ligne['id']);                       // usage unique
        $repo->effacerEchecs(strtolower($user['email']));    // débloque le compte
        Journal::noter('mdp_reinitialise', 'utilisateur #' . $user['id_utilisateur'], '', $user['id_utilisateur']);

        flash('success', 'Mot de passe modifié. Vous pouvez vous connecter.');
        Flight::redirect('/connexion');
    }

    // ---------- VÉRIFICATION DE L'ADRESSE E-MAIL ----------

    // Appelée à l'inscription et au renvoi
    public static function envoyerVerification(array $user) {
        Jeton::invalider($user['id_utilisateur'], 'verif');
        $jeton = Jeton::creer($user['id_utilisateur'], 'verif', self::VALIDITE_VERIF_MIN);
        envoyer_mail($user['email'], 'Vérifiez votre adresse e-mail Tisstrack',
            "Pour confirmer votre adresse (lien valable 24 heures) :\n" . lien_absolu('/verifier-email/' . $jeton));
    }

    public static function renvoyerVerification() {
        Garde::exigerConnexion();
        $user = self::repo()->trouver(utilisateur_id());

        if ($user['email_verified_at']) {
            flash('success', 'Votre adresse est déjà vérifiée.');
        } elseif (Jeton::tropDeDemandes($user['email'], 'verif')) {
            flash('danger', 'Trop de demandes. Patientez ' . Jeton::FENETRE_MINUTES . ' minutes.');
        } else {
            Jeton::noterDemande($user['email'], 'verif');
            self::envoyerVerification($user);
            flash('success', 'Un nouveau lien de vérification a été envoyé.');
        }
        Flight::redirect('/profil');
    }

    // Clic sur le lien reçu : vérifie l'adresse (inscription) ou valide la nouvelle adresse (changement)
    public static function verifierEmail($jeton) {
        $ligne = Jeton::trouver($jeton, ['verif', 'email']);
        $retour = Garde::estConnecte() ? '/profil' : '/connexion';
        if (!$ligne) {
            flash('danger', 'Ce lien est invalide, expiré ou déjà utilisé.');
            Flight::redirect($retour);
            return;
        }

        $repo = self::repo();
        $idUser = (int) $ligne['id_utilisateur'];

        if ($ligne['type'] === 'email') {
            // Le remplacement n'a lieu qu'ici, après confirmation : l'ancienne adresse a servi jusque-là
            if ($repo->emailExiste($ligne['nouvel_email'], $idUser)) {
                Jeton::utiliser($ligne['id']);
                flash('danger', 'Cette adresse est maintenant utilisée par un autre compte.');
                Flight::redirect($retour);
                return;
            }
            $ancien = $repo->trouver($idUser)['email'];
            $repo->changerEmail($idUser, $ligne['nouvel_email']);
            if (utilisateur_id() === $idUser) {
                $_SESSION['user']['email'] = $ligne['nouvel_email'];
            }
            Journal::noter('email_change', 'utilisateur #' . $idUser, $ancien . ' -> ' . $ligne['nouvel_email'], $idUser);
        } else {
            $repo->marquerVerifie($idUser);
            Journal::noter('email_verifie', 'utilisateur #' . $idUser, '', $idUser);
        }

        Jeton::utiliser($ligne['id']);
        flash('success', 'Adresse e-mail vérifiée.');
        Flight::redirect($retour);
    }
}

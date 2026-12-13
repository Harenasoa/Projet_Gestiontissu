<?php

class ProfilController {

    private static function repo() {
        return new UserRepository(Flight::db());
    }

    private static function page($infos, $erreursInfos = [], $erreursMdp = []) {
        afficher('profil/index', 'Mon profil', [
            'infos'        => $infos,
            'erreursInfos' => $erreursInfos,
            'erreursMdp'   => $erreursMdp,
            'prefs'        => Preferences::lire(utilisateur_id()),
        ], ['Mon profil' => null]);
    }

    public static function index() {
        Garde::exigerConnexion();
        $u = self::repo()->trouver(utilisateur_id());
        self::page(['nom' => $u['nom'], 'prenom' => $u['prenom'], 'email' => $u['email'], 'role' => $u['id_role']]);
    }

    public static function modifierInfos() {
        Garde::exigerConnexion();
        $repo = self::repo();
        $u = $repo->trouver(utilisateur_id());
        $d = Flight::request()->data;

        // Liste blanche des champs acceptés
        $v = [
            'nom'    => trim((string)$d->nom),
            'prenom' => trim((string)$d->prenom),
            'email'  => strtolower(trim((string)$d->email)),
            'role'   => $u['id_role'],          // affichage seulement, jamais modifié ici
        ];
        $e = [];

        if (mb_strlen($v['nom']) < 2 || mb_strlen($v['nom']) > 50) {
            $e['nom'] = 'Le nom doit contenir entre 2 et 50 caractères.';
        }
        if (mb_strlen($v['prenom']) > 50) {
            $e['prenom'] = 'Le prénom est trop long (50 caractères max).';
        }
        if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
            $e['email'] = "L'adresse e-mail n'est pas valide.";
        } elseif ($repo->emailExiste($v['email'], $u['id_utilisateur'])) {
            $e['email'] = 'Cette adresse est déjà utilisée par un autre compte.';
        }

       
        if (!$e && $v['email'] !== strtolower($u['email'])
            && !password_verify((string)$d->mot_de_passe_actuel, $u['mot_de_passe'])) {
            $e['mot_de_passe_actuel'] = 'Saisissez votre mot de passe actuel pour changer d\'adresse e-mail.';
        }

        if ($e) {
            flash('danger', 'Profil non modifié : corrigez les champs signalés.');
            self::page($v, $e);
            return;
        }

       
        $changeEmail = $v['email'] !== strtolower($u['email']);
        $repo->modifierProfil($u['id_utilisateur'], $v['nom'], $v['prenom'] !== '' ? $v['prenom'] : null, $changeEmail ? $u['email'] : $v['email']);
        $_SESSION['user']['nom'] = trim($v['prenom'] . ' ' . $v['nom']);

        if ($changeEmail) {
            Jeton::invalider($u['id_utilisateur'], 'email');
            $jeton = Jeton::creer($u['id_utilisateur'], 'email', CompteController::VALIDITE_VERIF_MIN, $v['email']);
            envoyer_mail($v['email'], 'Confirmez votre nouvelle adresse Tisstrack',
                "Pour confirmer cette adresse (lien valable 24 heures) :\n" . lien_absolu('/verifier-email/' . $jeton));
            flash('success', 'Profil mis à jour. Un lien a été envoyé à ' . $v['email'] . ' : votre adresse actuelle reste active jusqu\'à sa confirmation.');
        } else {
            flash('success', 'Profil mis à jour.');
        }
        Flight::redirect('/profil');
    }

    public static function modifierMotDePasse() {
        Garde::exigerConnexion();
        $repo = self::repo();
        $u = $repo->trouver(utilisateur_id());
        $d = Flight::request()->data;
        $e = [];

        if (!password_verify((string)$d->ancien, $u['mot_de_passe'])) {
            $e['ancien'] = 'Le mot de passe actuel est incorrect.';
        } else {
            $erreur = UserService::verifierNouveauMotDePasse((string)$d->mot_de_passe, (string)$d->confirmation);
            if ($erreur) {
                $e[$erreur[0]] = $erreur[1];
            } elseif (password_verify((string)$d->mot_de_passe, $u['mot_de_passe'])) {
                $e['mot_de_passe'] = 'Le nouveau mot de passe doit être différent de l\'ancien.';
            }
        }

        if ($e) {
            flash('danger', 'Mot de passe non modifié : corrigez les champs signalés.');
            self::page(['nom' => $u['nom'], 'prenom' => $u['prenom'], 'email' => $u['email'], 'role' => $u['id_role']], [], $e);
            return;
        }

        $repo->modifierMotDePasse($u['id_utilisateur'], password_hash((string)$d->mot_de_passe, PASSWORD_DEFAULT));
        session_regenerate_id(true);
        flash('success', 'Mot de passe modifié.');
        Flight::redirect('/profil');
    }

public static function modifierPreferences() {
        Garde::exigerConnexion();
        $d = Flight::request()->data;
        $langue = (string)$d->langue;
        if (!isset(Preferences::LANGUES[$langue])) {
            flash('danger', 'Langue inconnue : préférences non enregistrées.');
            Flight::redirect('/profil');
            return;
        }
        $notifications = (string)$d->notifications === '1';
        Preferences::enregistrer(utilisateur_id(), $langue, $notifications);
        Preferences::charger();                 // la session suit tout de suite la base
        flash('success', t('pref_ok'));
        Flight::redirect('/profil');
    }


}

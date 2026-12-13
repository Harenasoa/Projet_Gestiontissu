<?php
class UserService {
    const MAX_ECHECS = 5;        // tentatives ratées autorisées ...
    const FENETRE_MINUTES = 10;  // ... sur cette durée

    private $repo;

    public function __construct(UserRepository $repo) {
        $this->repo = $repo;
    }

    // Vérifie les champs de l'inscription. Renvoie [valeurs, erreurs par champ]
    public function validerInscription(array $d) {
        $v = [
            'nom'    => trim((string)($d['nom'] ?? '')),
            'prenom' => trim((string)($d['prenom'] ?? '')),
            'email'  => strtolower(trim((string)($d['email'] ?? ''))),
        ];
        $mdp = (string)($d['mot_de_passe'] ?? '');
        $confirmation = (string)($d['confirmation'] ?? '');
        $e = [];

        if ($v['nom'] === '') {
            $e['nom'] = "Le nom est obligatoire.";
        } elseif (mb_strlen($v['nom']) < 2 || mb_strlen($v['nom']) > 50) {
            $e['nom'] = "Le nom doit contenir entre 2 et 50 caractères.";
        }
        if ($v['prenom'] !== '' && mb_strlen($v['prenom']) > 50) {
            $e['prenom'] = "Le prénom est trop long (50 caractères max).";
        }
        if ($v['email'] === '') {
            $e['email'] = "L'adresse e-mail est obligatoire.";
        } elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
            $e['email'] = "L'adresse e-mail n'est pas valide (ex : nom@domaine.mg).";
        } elseif ($this->repo->emailExiste($v['email'])) {
            $e['email'] = "Un compte existe déjà avec cette adresse.";
        }
        $erreurMdp = self::verifierNouveauMotDePasse($mdp, $confirmation);
        if ($erreurMdp) {
            $e[$erreurMdp[0]] = $erreurMdp[1];
        }

        return [$v, $e, $mdp];
    }

    public function inscrire(array $d) {
        [$v, $e, $mdp] = $this->validerInscription($d);
        if (!$e) {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $this->repo->creer($v['nom'], $v['email'], $hash, $v['prenom'] !== '' ? $v['prenom'] : null);
        }
        return [$v, $e];
    }

    // Règle commune à l'inscription et au changement de mot de passe
    public static function verifierNouveauMotDePasse($mdp, $confirmation) {
        if (strlen($mdp) < 8) {
            return ['mot_de_passe', "Le mot de passe doit contenir au moins 8 caractères."];
        }
        if (!preg_match('/[0-9]/', $mdp) || !preg_match('/[a-zA-Z]/', $mdp)) {
            return ['mot_de_passe', "Le mot de passe doit contenir au moins une lettre et un chiffre."];
        }
        if ($mdp !== $confirmation) {
            return ['confirmation', "La confirmation ne correspond pas au mot de passe."];
        }
        return null;
    }

    // Renvoie ['user' => ...] si email et mot de passe sont bons,
    // sinon ['erreur' => message neutre]
    public function connecter($email, $mdp) {
        $email = strtolower(trim((string) $email));
        $mdp = (string) $mdp;

        if ($email === '' || $mdp === '') {
            return ['erreur' => 'Veuillez remplir tous les champs.'];
        }

        if ($this->repo->compterEchecsRecents($email, self::FENETRE_MINUTES) >= self::MAX_ECHECS) {
            Journal::noter('connexion_bloquee', 'connexion', $email);
            return ['erreur' => 'Trop de tentatives. Patientez ' . self::FENETRE_MINUTES . ' minutes avant de réessayer.'];
        }

        $user = $this->repo->trouverParEmail($email);

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $this->repo->effacerEchecs($email);
            return ['user' => $user];
        }

        // Message neutre : on ne dit pas si c'est l'e-mail ou le mot de passe qui est faux
        $this->repo->noterEchec($email);
        Journal::noter('connexion_echec', 'connexion', $email);
        return ['erreur' => 'Email ou mot de passe incorrect.'];
    }
}

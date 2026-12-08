<?php
class UserService {
    private $repo;

    public function __construct(UserRepository $repo) {
        $this->repo = $repo;
    }

    // Renvoie un message d'erreur, ou null si tout est bon
    public function inscrire($nom, $email, $mdp) {
        $nom = trim((string) $nom);
        $email = strtolower(trim((string) $email));
        $mdp = (string) $mdp;

        if ($nom === '' || $email === '' || $mdp === '') {
            return "Veuillez remplir tous les champs.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "L'adresse email n'est pas valide.";
        }

        if (strlen($mdp) < 6) {
            return "Le mot de passe doit contenir au moins 6 caractères.";
        }

        if ($this->repo->emailExiste($email)) {
            return "Cet email existe déjà.";
        }

        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $this->repo->creer($nom, $email, $hash);

        return null;
    }

    // Renvoie l'utilisateur si email et mot de passe sont bons, sinon null
    public function connecter($email, $mdp) {
        $email = strtolower(trim((string) $email));
        $mdp = (string) $mdp;

        if ($email === '' || $mdp === '') {
            return null;
        }

        $user = $this->repo->trouverParEmail($email);

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            return $user;
        }

        return null;
    }
}

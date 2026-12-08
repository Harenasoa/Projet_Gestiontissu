<?php
class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function emailExiste($email) {
        $requete = $this->pdo->prepare("SELECT 1 FROM Utilisateur WHERE LOWER(email) = LOWER(?)");
        $requete->execute([$email]);
        return (bool) $requete->fetchColumn();
    }

    public function creer($nom, $email, $hash) {
        $requete = $this->pdo->prepare("INSERT INTO Utilisateur (nom, email, mot_de_passe, id_role) VALUES (?, ?, ?, 2)");
        $requete->execute([$nom, $email, $hash]);
        return (int) $this->pdo->lastInsertId();
    }

    public function trouverParEmail($email) {
        $requete = $this->pdo->prepare("SELECT * FROM Utilisateur WHERE LOWER(email) = LOWER(?) LIMIT 1");
        $requete->execute([$email]);
        $user = $requete->fetch();
        return $user ?: null;
    }
}

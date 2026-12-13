<?php
class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function emailExiste($email, $saufId = 0) {
        $requete = $this->pdo->prepare("SELECT 1 FROM Utilisateur WHERE LOWER(email) = LOWER(?) AND id_utilisateur <> ?");
        $requete->execute([$email, (int)$saufId]);
        return (bool) $requete->fetchColumn();
    }

    // Le rôle est forcé à 2 (Vendeur) : il ne vient jamais du formulaire
    public function creer($nom, $email, $hash, $prenom = null) {
        $requete = $this->pdo->prepare("INSERT INTO Utilisateur (nom, prenom, email, mot_de_passe, id_role) VALUES (?, ?, ?, ?, 2)");
        $requete->execute([$nom, $prenom, $email, $hash]);
        return (int) $this->pdo->lastInsertId();
    }

    public function trouverParEmail($email) {
        $requete = $this->pdo->prepare("SELECT * FROM Utilisateur WHERE LOWER(email) = LOWER(?) LIMIT 1");
        $requete->execute([$email]);
        $user = $requete->fetch();
        return $user ?: null;
    }

    public function trouver($id) {
        $requete = $this->pdo->prepare("SELECT * FROM Utilisateur WHERE id_utilisateur = ?");
        $requete->execute([$id]);
        return $requete->fetch() ?: null;
    }

    // Profil : seuls nom, prénom et e-mail peuvent changer (jamais le rôle)
    public function modifierProfil($id, $nom, $prenom, $email) {
        $requete = $this->pdo->prepare("UPDATE Utilisateur SET nom = ?, prenom = ?, email = ? WHERE id_utilisateur = ?");
        $requete->execute([$nom, $prenom, $email, $id]);
    }

    public function modifierMotDePasse($id, $hash) {
        $requete = $this->pdo->prepare("UPDATE Utilisateur SET mot_de_passe = ? WHERE id_utilisateur = ?");
        $requete->execute([$hash, $id]);
    }

    // ---------- Vérification de l'adresse e-mail ----------

    public function marquerVerifie($id) {
        $requete = $this->pdo->prepare("UPDATE Utilisateur SET email_verified_at = ? WHERE id_utilisateur = ?");
        $requete->execute([date('Y-m-d H:i:s'), $id]);
    }

    // Nouvelle adresse confirmée : elle remplace l'ancienne et compte comme vérifiée
    public function changerEmail($id, $email) {
        $requete = $this->pdo->prepare("UPDATE Utilisateur SET email = ?, email_verified_at = ? WHERE id_utilisateur = ?");
        $requete->execute([$email, date('Y-m-d H:i:s'), $id]);
    }

    // ---------- Administration ----------

    // Liste sans le hash du mot de passe
    public function lister() {
        return $this->pdo->query(
            "SELECT u.id_utilisateur, u.nom, u.prenom, u.email, u.date_creation, u.id_role, r.libelle AS role,
                    (SELECT COUNT(*) FROM Commande c WHERE c.id_user = u.id_utilisateur AND c.deleted_at IS NULL) AS nb_commandes
             FROM Utilisateur u JOIN Role r ON r.id = u.id_role
             ORDER BY u.nom"
        )->fetchAll();
    }

    public function changerRole($id, $idRole) {
        $requete = $this->pdo->prepare("UPDATE Utilisateur SET id_role = ? WHERE id_utilisateur = ?");
        $requete->execute([$idRole, $id]);
    }

    // ---------- Limite des tentatives de connexion ----------

    public function compterEchecsRecents($email, $minutes) {
        $requete = $this->pdo->prepare("SELECT COUNT(*) FROM TentativeConnexion WHERE email = ? AND date_tentative >= ?");
        $requete->execute([$email, date('Y-m-d H:i:s', time() - $minutes * 60)]);
        return (int) $requete->fetchColumn();
    }

    public function noterEchec($email) {
        $requete = $this->pdo->prepare("INSERT INTO TentativeConnexion (email, date_tentative) VALUES (?, ?)");
        $requete->execute([$email, date('Y-m-d H:i:s')]);
    }

    public function effacerEchecs($email) {
        $requete = $this->pdo->prepare("DELETE FROM TentativeConnexion WHERE email = ?");
        $requete->execute([$email]);
    }
}

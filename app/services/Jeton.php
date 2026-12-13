<?php
// Jetons à usage unique envoyés par e-mail : 'reset' (mot de passe oublié),
// 'verif' (vérification de l'e-mail), 'email' (changement d'adresse).
// En base : seulement le HASH du jeton. Le vrai jeton n'existe que dans le lien envoyé.
class Jeton {
    const MAX_DEMANDES = 3;      // demandes autorisées ...
    const FENETRE_MINUTES = 15;  // ... sur cette durée, par adresse

    // Crée un jeton et renvoie sa valeur en clair (pour le lien)
    public static function creer($idUser, $type, $minutes, $nouvelEmail = null) {
        $jeton = bin2hex(random_bytes(32));
        Flight::db()->prepare("INSERT INTO Jeton (id_utilisateur, type, jeton_hash, nouvel_email, expire_at) VALUES (?, ?, ?, ?, ?)")
            ->execute([$idUser, $type, hash('sha256', $jeton), $nouvelEmail, date('Y-m-d H:i:s', time() + $minutes * 60)]);
        return $jeton;
    }

    // Renvoie la ligne si le jeton existe, est du bon type, n'est pas expiré et pas déjà utilisé
    public static function trouver($jeton, array $types) {
        $marques = implode(',', array_fill(0, count($types), '?'));
        $st = Flight::db()->prepare("SELECT * FROM Jeton WHERE jeton_hash = ? AND type IN ($marques) AND utilise_at IS NULL AND expire_at > ?");
        $st->execute(array_merge([hash('sha256', (string) $jeton)], $types, [date('Y-m-d H:i:s')]));
        return $st->fetch() ?: null;
    }

    // Usage unique : le jeton est invalidé dès qu'il a servi
    public static function utiliser($id) {
        Flight::db()->prepare("UPDATE Jeton SET utilise_at = ? WHERE id = ?")->execute([date('Y-m-d H:i:s'), $id]);
    }

    // Invalide les anciens jetons d'un utilisateur (un nouveau lien remplace l'ancien)
    public static function invalider($idUser, $type) {
        Flight::db()->prepare("UPDATE Jeton SET utilise_at = ? WHERE id_utilisateur = ? AND type = ? AND utilise_at IS NULL")
            ->execute([date('Y-m-d H:i:s'), $idUser, $type]);
    }

    // ---------- Limite des demandes (comptées aussi pour une adresse inconnue) ----------

    public static function tropDeDemandes($email, $type) {
        $st = Flight::db()->prepare("SELECT COUNT(*) FROM DemandeJeton WHERE email = ? AND type = ? AND date_demande >= ?");
        $st->execute([$email, $type, date('Y-m-d H:i:s', time() - self::FENETRE_MINUTES * 60)]);
        return (int) $st->fetchColumn() >= self::MAX_DEMANDES;
    }

    public static function noterDemande($email, $type) {
        Flight::db()->prepare("INSERT INTO DemandeJeton (email, type, date_demande) VALUES (?, ?, ?)")
            ->execute([$email, $type, date('Y-m-d H:i:s')]);
    }
}

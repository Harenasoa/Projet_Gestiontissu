<?php
// Journal des actions sensibles (table AuditLog).
// Règle : on écrit des identifiants et des noms, JAMAIS de mot de passe ni de jeton.
class Journal {
    const PAR_PAGE = 20;

    // Actions connues : code => libellé (sert aussi au filtre de l'écran)
    const ACTIONS = [
        'connexion_echec'       => 'Connexion échouée',
        'connexion_bloquee'     => 'Connexion bloquée (trop d\'essais)',
        'changement_role'       => 'Changement de rôle',
        'suppression_logique'   => 'Suppression (corbeille)',
        'suppression_definitive'=> 'Suppression définitive',
        'restauration'          => 'Restauration',
        'mdp_reinitialise'      => 'Mot de passe réinitialisé',
        'email_verifie'         => 'Adresse e-mail vérifiée',
        'email_change'          => 'Adresse e-mail changée',
    ];

    public static function noter($action, $cible = '', $detail = '', $idUser = null) {
        $idUser = $idUser ?? (utilisateur_id() ?: null);   // pas connecté (ex. connexion ratée) : vide
        Flight::db()->prepare("INSERT INTO AuditLog (date_action, id_utilisateur, action, cible, detail) VALUES (?, ?, ?, ?, ?)")
            ->execute([date('Y-m-d H:i:s'), $idUser, $action, $cible, $detail]);
    }

    private static function filtre(array $f) {
        $where = ['1=1'];
        $args = [];
        if ($f['action'] !== '')  { $where[] = 'l.action = ?';          $args[] = $f['action']; }
        if ($f['user'])           { $where[] = 'l.id_utilisateur = ?';  $args[] = $f['user']; }
        if ($f['du'] !== '')      { $where[] = 'l.date_action >= ?';    $args[] = $f['du'] . ' 00:00:00'; }
        if ($f['au'] !== '')      { $where[] = 'l.date_action < ?';     $args[] = date('Y-m-d', strtotime($f['au'] . ' +1 day')) . ' 00:00:00'; }
        return [implode(' AND ', $where), $args];
    }

    public static function compter(array $f) {
        [$where, $args] = self::filtre($f);
        $st = Flight::db()->prepare("SELECT COUNT(*) FROM AuditLog l WHERE $where");
        $st->execute($args);
        return (int) $st->fetchColumn();
    }

    public static function lister(array $f, $page) {
        [$where, $args] = self::filtre($f);
        $st = Flight::db()->prepare(
            "SELECT l.*, u.nom AS user_nom, u.prenom AS user_prenom
             FROM AuditLog l LEFT JOIN Utilisateur u ON u.id_utilisateur = l.id_utilisateur
             WHERE $where ORDER BY l.id_log DESC LIMIT ? OFFSET ?"
        );
        $i = 1;
        foreach ($args as $a) $st->bindValue($i++, $a);
        $st->bindValue($i++, self::PAR_PAGE, PDO::PARAM_INT);
        $st->bindValue($i, ($page - 1) * self::PAR_PAGE, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }
}

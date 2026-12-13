<?php
class Preferences {

    const LANGUES = ['fr' => 'Français', 'en' => 'English'];
    const DEFAUT  = ['langue' => 'fr', 'notifications' => 1];

    // Préférences d'un utilisateur ; valeurs par défaut s'il n'a encore rien choisi
    public static function lire($idUser) {
        $st = Flight::db()->prepare("SELECT langue, notifications FROM UserPreference WHERE id_utilisateur = ?");
        $st->execute([$idUser]);
        $p = $st->fetch();
        if (!$p) return self::DEFAUT;
        return ['langue' => $p['langue'], 'notifications' => (int)$p['notifications']];
    }

    
    public static function enregistrer($idUser, $langue, $notifications) {
        Flight::db()->prepare(
            "INSERT INTO UserPreference (id_utilisateur, langue, notifications, date_modification) VALUES (?, ?, ?, ?)
             ON CONFLICT(id_utilisateur) DO UPDATE SET langue = excluded.langue,
                 notifications = excluded.notifications, date_modification = excluded.date_modification"
        )->execute([$idUser, $langue, $notifications ? 1 : 0, date('Y-m-d H:i:s')]);
    }

    
    public static function charger() {
        $_SESSION['prefs'] = self::lire(utilisateur_id());
    }
}

<?php

class Alertes {

    public static function stockBas() {
        return ProduitRepository::compter(['q' => '', 'cat' => 0, 'stock_bas' => 1]);
    }

    
    public static function retards() {
        $vendeur = est_gestionnaire() ? null : utilisateur_id();
        return (int)(new CommandeRepository(Flight::db()))->totaux(['retard' => 1], $vendeur)['nb'];
    }

    public static function toutes() {
        static $cache = [];
        $cle = (est_gestionnaire() ? '1' : '0') . ':' . utilisateur_id();
        if (!isset($cache[$cle])) {
            $cache[$cle] = ['stock' => self::stockBas(), 'retard' => self::retards()];
        }
        return $cache[$cle];
    }
}

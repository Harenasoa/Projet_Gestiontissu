<?php

class Alertes {

    public static function stockBas() {
        return ProduitRepository::compter(['q' => '', 'cat' => 0, 'stock_bas' => 1]);
    }

    
    public static function retards() {
        $vendeur = est_admin() ? null : utilisateur_id();
        return (int)(new CommandeRepository(Flight::db()))->totaux(['retard' => 1], $vendeur)['nb'];
    }

    public static function toutes() {
        return ['stock' => self::stockBas(), 'retard' => self::retards()];
    }
}

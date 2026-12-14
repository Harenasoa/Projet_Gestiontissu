<?php

class DashboardController {

    const PERIODES = [
        '7j'   => 'periode_7j',
        '30j'  => 'periode_30j',
        'mois' => 'periode_mois',
        '90j'  => 'periode_90j',
        'perso' => 'periode_perso',
    ];

    const MAX_JOURS_PERSO = 731;

    public static function index() {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);
        $q = Flight::request()->query;
        $periode = isset(self::PERIODES[(string)$q->periode]) ? (string)$q->periode : '30j';
        [$du, $au] = self::bornes($periode, (string)$q->du, (string)$q->au);

        $repo = new CommandeRepository(Flight::db());
        $vendeur = est_gestionnaire() ? null : utilisateur_id();
        $aujourdhui = date('Y-m-d');

        $periodes = [];
        foreach (self::PERIODES as $cle => $cleTrad) {
            $periodes[$cle] = t($cleTrad);
        }

        $fJour    = ['du' => $aujourdhui, 'au' => $aujourdhui];
        $fCa      = ['statut' => 'ca', 'du' => $du, 'au' => $au];
        $fAttente = ['statut' => 'en_cours'];

        afficher('dashboard/index', t('nav_dashboard'), [
            'periode'     => $periode,
            'periodes'    => $periodes,
            'du'          => $du,
            'au'          => $au,
            'jour'        => $repo->totaux($fJour, $vendeur),
            'ca'          => $repo->totaux($fCa, $vendeur),
            'attente'     => $repo->totaux($fAttente, $vendeur),
            'fJour'       => $fJour,
            'fCa'         => $fCa,
            'fAttente'    => $fAttente,
            'serie'       => self::serie($du, $au, $vendeur),
            'stockBas'    => ProduitRepository::stockBas(5),
            'alertes'     => Alertes::toutes(),
            'joursRetard' => CommandeRepository::JOURS_RETARD,
            'genereLe'    => date('d/m/Y H:i'),
        ]);
    }

    private static function bornes($periode, $du, $au) {
        $aujourdhui = date('Y-m-d');
        switch ($periode) {
            case '7j':   return [date('Y-m-d', strtotime('-6 days')), $aujourdhui];
            case 'mois': return [date('Y-m-01'), $aujourdhui];
            case '90j':  return [date('Y-m-d', strtotime('-89 days')), $aujourdhui];
            case 'perso':
                $ok = function ($d) {
                    $dt = DateTime::createFromFormat('Y-m-d', $d);
                    return $dt && $dt->format('Y-m-d') === $d;
                };
                if ($du === '' && $au === '') {
                    return [date('Y-m-d', strtotime('-29 days')), $aujourdhui];
                }
                if (!$ok($du) || !$ok($au) || $du > $au) {
                    flash('danger', t('periode_invalide'));
                    return [date('Y-m-d', strtotime('-29 days')), $aujourdhui];
                }
                if ((strtotime($au) - strtotime($du)) / 86400 > self::MAX_JOURS_PERSO) {
                    flash('danger', t('periode_trop_longue'));
                    return [date('Y-m-d', strtotime('-29 days')), $aujourdhui];
                }
                return [$du, $au];
            default:     return [date('Y-m-d', strtotime('-29 days')), $aujourdhui];
        }
    }

    
    private static function serie($du, $au, $vendeur) {
        $parMois = (strtotime($au) - strtotime($du)) / 86400 > 62;
        $format = $parMois ? '%Y-%m' : '%Y-%m-%d';
        $sql = "SELECT strftime('$format', k.date_commande) AS periode, SUM(k.montant_total) AS ca, COUNT(*) AS nb
                FROM Commande k
                WHERE k.deleted_at IS NULL AND k.statut IN ('validee', 'livree')
                  AND k.date_commande >= ? AND k.date_commande < ?";
        $args = [$du . ' 00:00:00', date('Y-m-d', strtotime($au . ' +1 day')) . ' 00:00:00'];
        if ($vendeur) {
            $sql .= " AND k.id_user = ?";
            $args[] = $vendeur;
        }
        $st = Flight::db()->prepare($sql . " GROUP BY periode ORDER BY periode");
        $st->execute($args);
        $valeurs = [];
        foreach ($st->fetchAll() as $r) $valeurs[$r['periode']] = (float)$r['ca'];

        
        $serie = [];
        $t = strtotime($parMois ? date('Y-m-01', strtotime($du)) : $du);
        while ($t <= strtotime($au)) {
            $cle = $parMois ? date('Y-m', $t) : date('Y-m-d', $t);
            $serie[] = ['cle' => $cle, 'libelle' => $parMois ? date('m/Y', $t) : date('d/m', $t), 'ca' => $valeurs[$cle] ?? 0];
            $t = strtotime($parMois ? '+1 month' : '+1 day', $t);
        }
        return ['parMois' => $parMois, 'points' => $serie];
    }
}

<?php
// Tableau de bord : 3 indicateurs, une période, un graphique, une alerte de stock.
// Les indicateurs utilisent CommandeRepository::totaux(), donc EXACTEMENT les mêmes
// filtres que la liste des commandes : chaque chiffre est un lien vers la liste
// correspondante, qui affiche le même total en pied de tableau.
class DashboardController {

    const PERIODES = [
        '7j'   => '7 derniers jours',
        '30j'  => '30 derniers jours',
        'mois' => 'Mois en cours',
        '90j'  => '90 derniers jours',
        'perso' => 'Période personnalisée',
    ];

    public static function index() {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);
        $q = Flight::request()->query;
        $periode = isset(self::PERIODES[(string)$q->periode]) ? (string)$q->periode : '30j';
        [$du, $au] = self::bornes($periode, (string)$q->du, (string)$q->au);

        $repo = new CommandeRepository(Flight::db());
        $vendeur = null;   // gestionnaire et administrateur voient toute la boutique
        $aujourdhui = date('Y-m-d');

        // Les trois filtres ci-dessous sont aussi ceux des liens vers /commandes
        $fJour    = ['du' => $aujourdhui, 'au' => $aujourdhui];
        $fCa      = ['statut' => 'ca', 'du' => $du, 'au' => $au];
        $fAttente = ['statut' => 'en_cours'];

        afficher('dashboard/index', 'Tableau de bord', [
            'periode'   => $periode,
            'periodes'  => self::PERIODES,
            'du'        => $du,
            'au'        => $au,
            'jour'      => $repo->totaux($fJour, $vendeur),
            'ca'        => $repo->totaux($fCa, $vendeur),
            'attente'   => $repo->totaux($fAttente, $vendeur),
            'fJour'     => $fJour,
            'fCa'       => $fCa,
            'fAttente'  => $fAttente,
            'serie'     => self::serie($du, $au, $vendeur),
            'stockBas'  => ProduitRepository::stockBas(5),
            'genereLe'  => date('d/m/Y H:i'),
        ]);
    }

    private static function bornes($periode, $du, $au) {
        $aujourdhui = date('Y-m-d');
        switch ($periode) {
            case '7j':   return [date('Y-m-d', strtotime('-6 days')), $aujourdhui];
            case 'mois': return [date('Y-m-01'), $aujourdhui];
            case '90j':  return [date('Y-m-d', strtotime('-89 days')), $aujourdhui];
            case 'perso':
                $ok = function ($d) { return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && strtotime($d); };
                if ($ok($du) && $ok($au) && $du <= $au) return [$du, $au];
                return [date('Y-m-d', strtotime('-29 days')), $aujourdhui];
            default:     return [date('Y-m-d', strtotime('-29 days')), $aujourdhui];
        }
    }

    // Chiffre d'affaires par jour (ou par mois si la période dépasse 62 jours).
    // Même règle que l'indicateur : statuts validée + livrée, commandes non supprimées.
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

        // Toutes les périodes, même vides (une barre à 0 reste visible comme un « trou »)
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

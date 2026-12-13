<?php
// Règles métier des commandes : droits, changements de statut, stock.
class CommandeService {

    // Changements de statut autorisés : statut actuel => [nouveau statut => qui peut le faire]
    // 'proprio' = le vendeur qui a créé la commande (ou un administrateur), 'admin' = administrateur seulement
    const TRANSITIONS = [
        'brouillon' => ['validee' => 'proprio', 'annulee' => 'admin'],
        'validee'   => ['livree'  => 'proprio', 'annulee' => 'admin'],
        'livree'    => [],
        'annulee'   => [],
    ];

    const LIBELLES_ACTION = [
        'validee' => 'Valider la commande',
        'livree'  => 'Marquer comme livrée',
        'annulee' => 'Annuler la commande',
    ];

    const QUANTITE_MAX = 10000;

    private $db;
    private $repo;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->repo = new CommandeRepository($db);
    }

    // ---------- Droits ----------

    // Voir : l'administrateur voit tout, le vendeur seulement ses commandes
    public static function peutVoir($commande) {
        return est_admin() || (int)$commande['id_user'] === utilisateur_id();
    }

    // Modifier les lignes : propriétaire ou admin, et seulement tant que c'est un brouillon
    public static function peutModifier($commande) {
        return self::peutVoir($commande) && $commande['statut'] === 'brouillon';
    }

    // Actions de statut possibles pour l'utilisateur connecté
    public static function actionsPossibles($commande) {
        $actions = [];
        foreach (self::TRANSITIONS[$commande['statut']] ?? [] as $statut => $qui) {
            if ($qui === 'admin' && !est_admin()) continue;
            if ($qui === 'proprio' && !self::peutVoir($commande)) continue;
            $actions[$statut] = self::LIBELLES_ACTION[$statut];
        }
        return $actions;
    }

    // ---------- Validation des lignes envoyées par le formulaire ----------

    // Renvoie [lignes nettoyées (fusionnées par produit), erreurs par index de ligne]
    public static function validerLignes($lignesBrutes, array $produitsActifs) {
        $produits = [];
        foreach ($produitsActifs as $p) $produits[(int)$p['id_produit']] = $p;

        $propres = [];
        $erreurs = [];
        foreach ((array)$lignesBrutes as $i => $l) {
            $idProduit = (int)($l['id_produit'] ?? 0);
            $qTexte = str_replace([' ', ','], ['', '.'], trim((string)($l['quantite'] ?? '')));
            if ($idProduit === 0 && $qTexte === '') continue;          // ligne vide ignorée

            $err = self::erreurLigne($idProduit, $qTexte, $produits);
            if ($err) {
                $erreurs[$i] = $err;
                continue;
            }
            $propres[$idProduit] = ($propres[$idProduit] ?? 0) + (float)$qTexte;   // fusion d'un même tissu
        }
        return [$propres, $erreurs];
    }

    public static function erreurLigne($idProduit, $qTexte, array $produits) {
        if (!isset($produits[$idProduit])) {
            return 'Choisissez un tissu.';
        }
        if ($qTexte === '' || !is_numeric($qTexte) || (float)$qTexte <= 0) {
            return 'La quantité doit être un nombre de mètres supérieur à 0 (ex : 2,5).';
        }
        if ((float)$qTexte > self::QUANTITE_MAX) {
            return 'Quantité trop grande (' . self::QUANTITE_MAX . ' m maximum par ligne).';
        }
        if (round((float)$qTexte, 2) != (float)$qTexte) {
            return 'Deux décimales maximum (ex : 2,25 m).';
        }
        return null;
    }

    // ---------- Opérations (chacune dans une transaction) ----------

    public function creer($idClient, array $lignes, $idUser) {
        $this->db->beginTransaction();
        try {
            $id = $this->repo->creer($idClient, $idUser);
            $this->repo->noterHistorique($id, null, 'brouillon', $idUser);
            foreach ($lignes as $idProduit => $quantite) {
                $this->repo->ajouterLigne($id, $idProduit, $quantite);
            }
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Renvoie null si tout va bien, sinon un message d'erreur lisible
    public function changerStatut(array $commande, $nouveau) {
        if (!isset(self::actionsPossibles($commande)[$nouveau])) {
            return "Ce changement de statut n'est pas autorisé.";
        }

        $lignes = $this->repo->lignes($commande['id_commande']);

        $this->db->beginTransaction();
        try {
            if ($nouveau === 'validee') {
                if (!$lignes) {
                    $this->db->rollBack();
                    return 'Impossible de valider une commande sans ligne.';
                }
                // Vérifie tout le stock AVANT de retirer quoi que ce soit
                foreach ($lignes as $l) {
                    if ($l['produit_supprime']) {
                        $this->db->rollBack();
                        return "« {$l['produit_nom']} » n'est plus vendu : retirez cette ligne.";
                    }
                    if ((float)$l['quantite'] > (float)$l['quantite_stock']) {
                        $this->db->rollBack();
                        return "Stock insuffisant pour « {$l['produit_nom']} » : " . format_m($l['quantite_stock'])
                             . ' disponibles, ' . format_m($l['quantite']) . ' demandés.';
                    }
                }
                foreach ($lignes as $l) {
                    $this->db->prepare("UPDATE Produit SET quantite_stock = quantite_stock - ? WHERE id_produit = ?")
                             ->execute([$l['quantite'], $l['id_product']]);
                }
            }

            // Annuler une commande validée remet les mètres en stock
            if ($nouveau === 'annulee' && $commande['statut'] === 'validee') {
                foreach ($lignes as $l) {
                    $this->db->prepare("UPDATE Produit SET quantite_stock = quantite_stock + ? WHERE id_produit = ?")
                             ->execute([$l['quantite'], $l['id_product']]);
                }
            }

            $this->repo->changerStatut($commande['id_commande'], $nouveau);
            $this->repo->noterHistorique($commande['id_commande'], $commande['statut'], $nouveau, utilisateur_id());
            $this->db->commit();
            return null;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}

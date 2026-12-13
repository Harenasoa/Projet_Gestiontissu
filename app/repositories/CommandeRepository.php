<?php
class CommandeRepository {
    private $db;

    const TRIS = [
        'numero'  => 'k.id_commande',
        'date'    => 'k.date_commande',
        'client'  => 'cl.nom',
        'montant' => 'k.montant_total',
        'statut'  => 'k.statut',
    ];

    // Filtres de statut proposés (dont deux regroupements utilisés par le tableau de bord)
    const FILTRES_STATUT = [
        'brouillon' => ['Brouillons', ['brouillon']],
        'validee'   => ['Validées', ['validee']],
        'livree'    => ['Livrées', ['livree']],
        'annulee'   => ['Annulées', ['annulee']],
        'en_cours'  => ['En attente (brouillon + validée)', ['brouillon', 'validee']],
        'ca'        => ["Comptées dans le chiffre d'affaires (validée + livrée)", ['validee', 'livree']],
    ];

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // ---------- Liste ----------

    // Le même WHERE sert à la liste, au comptage, à la somme ET au tableau de bord :
    // c'est ce qui garantit des totaux identiques partout.
    public function filtre(array $f, $idVendeur = null) {
        $where = ['k.deleted_at IS NULL'];
        $args = [];

        if ($idVendeur) {                       // un vendeur ne voit que ses commandes
            $where[] = 'k.id_user = ?';
            $args[] = $idVendeur;
        }
        if (($f['q'] ?? '') !== '') {
            $where[] = '(k.numero_commande LIKE ? OR cl.nom LIKE ? OR cl.prenom LIKE ?)';
            $motif = '%' . $f['q'] . '%';
            array_push($args, $motif, $motif, $motif);
        }
        if (isset(self::FILTRES_STATUT[$f['statut'] ?? ''])) {
            $statuts = self::FILTRES_STATUT[$f['statut']][1];
            $where[] = 'k.statut IN (' . implode(',', array_fill(0, count($statuts), '?')) . ')';
            $args = array_merge($args, $statuts);
        }
        if (($f['du'] ?? '') !== '') {
            $where[] = 'k.date_commande >= ?';
            $args[] = $f['du'] . ' 00:00:00';
        }
        if (($f['au'] ?? '') !== '') {
            $where[] = 'k.date_commande < ?';                       // jusqu'à la fin du jour « au »
            $args[] = date('Y-m-d', strtotime($f['au'] . ' +1 day')) . ' 00:00:00';
        }
        if (!empty($f['client'])) {
            $where[] = 'k.id_customer = ?';
            $args[] = (int)$f['client'];
        }
        return ['WHERE ' . implode(' AND ', $where), $args];
    }

    // Nombre de commandes et somme des montants pour les mêmes filtres
    public function totaux(array $f, $idVendeur = null) {
        [$where, $args] = $this->filtre($f, $idVendeur);
        $st = $this->db->prepare(
            "SELECT COUNT(*) AS nb, COALESCE(SUM(k.montant_total), 0) AS montant
             FROM Commande k JOIN Client cl ON cl.id_client = k.id_customer $where"
        );
        $st->execute($args);
        return $st->fetch();
    }

    // Une seule requête avec jointures (client, vendeur, nombre de lignes)
    public function lister(array $f, $page, $parPage, $idVendeur = null) {
        [$where, $args] = $this->filtre($f, $idVendeur);
        $col = self::TRIS[$f['tri'] ?? ''] ?? 'k.date_commande';
        $dir = ($f['dir'] ?? '') === 'asc' ? 'ASC' : 'DESC';

        $st = $this->db->prepare(
            "SELECT k.*, cl.nom AS client_nom, cl.prenom AS client_prenom, cl.deleted_at AS client_supprime,
                    u.nom AS vendeur_nom, u.prenom AS vendeur_prenom,
                    (SELECT COUNT(*) FROM CommandeDetail d WHERE d.id_commande = k.id_commande) AS nb_lignes
             FROM Commande k
             JOIN Client cl ON cl.id_client = k.id_customer
             JOIN Utilisateur u ON u.id_utilisateur = k.id_user
             $where
             ORDER BY $col $dir, k.id_commande DESC
             LIMIT ? OFFSET ?"
        );
        $i = 1;
        foreach ($args as $a) $st->bindValue($i++, $a);
        $st->bindValue($i++, (int)$parPage, PDO::PARAM_INT);
        $st->bindValue($i, (int)(($page - 1) * $parPage), PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    // ---------- Détail ----------

    public function trouver($id) {
        $st = $this->db->prepare(
            "SELECT k.*, cl.nom AS client_nom, cl.prenom AS client_prenom, cl.telephone AS client_telephone,
                    cl.adresse AS client_adresse, cl.deleted_at AS client_supprime,
                    u.nom AS vendeur_nom, u.prenom AS vendeur_prenom
             FROM Commande k
             JOIN Client cl ON cl.id_client = k.id_customer
             JOIN Utilisateur u ON u.id_utilisateur = k.id_user
             WHERE k.id_commande = ? AND k.deleted_at IS NULL"
        );
        $st->execute([$id]);
        return $st->fetch();
    }

    public function trouverMemeSupprime($id) {
        $st = $this->db->prepare("SELECT * FROM Commande WHERE id_commande = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    // Lignes avec le nom du tissu (y compris un tissu passé à la corbeille)
    public function lignes($idCommande) {
        $st = $this->db->prepare(
            "SELECT d.*, p.nom AS produit_nom, p.quantite_stock, p.prix_unitaire AS prix_actuel, p.deleted_at AS produit_supprime
             FROM CommandeDetail d JOIN Produit p ON p.id_produit = d.id_product
             WHERE d.id_commande = ?
             ORDER BY d.id_commande_detail"
        );
        $st->execute([$idCommande]);
        return $st->fetchAll();
    }

    public function trouverLigne($idCommande, $idLigne) {
        $st = $this->db->prepare("SELECT * FROM CommandeDetail WHERE id_commande = ? AND id_commande_detail = ?");
        $st->execute([$idCommande, $idLigne]);
        return $st->fetch();
    }

    // ---------- Écriture ----------

    public function creer($idClient, $idUser) {
        $maintenant = date('Y-m-d H:i:s');
        $st = $this->db->prepare(
            "INSERT INTO Commande (numero_commande, date_commande, statut, montant_total, id_customer, id_user)
             VALUES (?, ?, 'brouillon', 0, ?, ?)"
        );
        $st->execute(['TMP-' . bin2hex(random_bytes(6)), $maintenant, $idClient, $idUser]);
        $id = (int)$this->db->lastInsertId();
        // Numéro lisible basé sur l'identifiant : CMD-00051
        $this->db->prepare("UPDATE Commande SET numero_commande = ? WHERE id_commande = ?")
                 ->execute([sprintf('CMD-%05d', $id), $id]);
        return $id;
    }

    // Ajoute une ligne en COPIANT le prix actuel du produit.
    // Si le tissu est déjà dans la commande, la quantité s'ajoute à la ligne existante.
    public function ajouterLigne($idCommande, $idProduit, $quantite) {
        $prix = (float)$this->db->query("SELECT prix_unitaire FROM Produit WHERE id_produit = " . (int)$idProduit)->fetchColumn();

        $st = $this->db->prepare("SELECT * FROM CommandeDetail WHERE id_commande = ? AND id_product = ?");
        $st->execute([$idCommande, $idProduit]);
        $existante = $st->fetch();

        if ($existante) {
            $q = (float)$existante['quantite'] + $quantite;
            $this->db->prepare("UPDATE CommandeDetail SET quantite = ?, total_ligneCommande = ? WHERE id_commande_detail = ?")
                     ->execute([$q, round($q * $existante['prix_unitaire'], 2), $existante['id_commande_detail']]);
        } else {
            $this->db->prepare(
                "INSERT INTO CommandeDetail (id_commande, id_product, quantite, prix_unitaire, total_ligneCommande) VALUES (?, ?, ?, ?, ?)"
            )->execute([$idCommande, $idProduit, $quantite, $prix, round($quantite * $prix, 2)]);
        }
        $this->recalculerTotal($idCommande);
    }

    // Change la quantité d'une ligne ; le prix copié ne change pas
    public function modifierQuantite($idLigne, $quantite) {
        $this->db->prepare(
            "UPDATE CommandeDetail SET quantite = ?, total_ligneCommande = ROUND(? * prix_unitaire, 2) WHERE id_commande_detail = ?"
        )->execute([$quantite, $quantite, $idLigne]);
    }

    public function supprimerLigne($idLigne) {
        $this->db->prepare("DELETE FROM CommandeDetail WHERE id_commande_detail = ?")->execute([$idLigne]);
    }

    // Le total n'est jamais saisi : il est toujours recalculé depuis les lignes
    public function recalculerTotal($idCommande) {
        $this->db->prepare(
            "UPDATE Commande SET
                montant_total = (SELECT COALESCE(SUM(total_ligneCommande), 0) FROM CommandeDetail WHERE id_commande = ?),
                date_modification = ?
             WHERE id_commande = ?"
        )->execute([$idCommande, date('Y-m-d H:i:s'), $idCommande]);
    }

    public function changerStatut($id, $statut) {
        $this->db->prepare("UPDATE Commande SET statut = ?, date_modification = ? WHERE id_commande = ?")
                 ->execute([$statut, date('Y-m-d H:i:s'), $id]);
    }

    // ---------- Historique des statuts ----------

    public function noterHistorique($idCommande, $ancien, $nouveau, $idUser) {
        $this->db->prepare(
            "INSERT INTO HistoriqueStatut (id_commande, ancien_statut, nouveau_statut, id_utilisateur, date_changement) VALUES (?, ?, ?, ?, ?)"
        )->execute([$idCommande, $ancien, $nouveau, $idUser, date('Y-m-d H:i:s')]);
    }

    // Du plus ancien au plus récent
    public function historique($idCommande) {
        $st = $this->db->prepare(
            "SELECT h.*, u.nom AS user_nom, u.prenom AS user_prenom
             FROM HistoriqueStatut h JOIN Utilisateur u ON u.id_utilisateur = h.id_utilisateur
             WHERE h.id_commande = ? ORDER BY h.id"
        );
        $st->execute([$idCommande]);
        return $st->fetchAll();
    }

    // ---------- Suppression ----------

    public function supprimer($id) {
        $this->db->prepare("UPDATE Commande SET deleted_at = ? WHERE id_commande = ?")->execute([date('Y-m-d H:i:s'), $id]);
    }

    public function restaurer($id) {
        $this->db->prepare("UPDATE Commande SET deleted_at = NULL WHERE id_commande = ?")->execute([$id]);
    }

    // Les lignes partent avec la commande (ON DELETE CASCADE)
    public function supprimerDefinitivement($id) {
        $this->db->prepare("DELETE FROM Commande WHERE id_commande = ? AND deleted_at IS NOT NULL")->execute([$id]);
    }

    public function corbeille() {
        return $this->db->query(
            "SELECT k.*, cl.nom AS client_nom, (SELECT COUNT(*) FROM CommandeDetail d WHERE d.id_commande = k.id_commande) AS nb_lignes
             FROM Commande k JOIN Client cl ON cl.id_client = k.id_customer
             WHERE k.deleted_at IS NOT NULL ORDER BY k.deleted_at DESC"
        )->fetchAll();
    }
}

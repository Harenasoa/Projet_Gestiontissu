<?php
class ClientRepository {
    private $db;

    // Colonnes autorisées pour le tri (liste blanche : jamais de nom de colonne venant de l'URL)
    const TRIS = [
        'id_client'      => 'c.id_client',
        'nom'            => 'c.nom',
        'telephone'      => 'c.telephone',
        'nb_commandes'   => 'nb_commandes',
        'derniere'       => 'derniere_commande',
    ];

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // WHERE commun à la liste et au comptage : mêmes filtres = mêmes totaux
    private function filtre($f) {
        $where = ['c.deleted_at IS NULL'];
        $args = [];
        if (($f['q'] ?? '') !== '') {
            $where[] = "(c.nom LIKE ? OR c.prenom LIKE ? OR c.telephone LIKE ? OR c.email LIKE ?)";
            $motif = '%' . $f['q'] . '%';
            array_push($args, $motif, $motif, $motif, $motif);
        }
        return ['WHERE ' . implode(' AND ', $where), $args];
    }

    public function compter($f = ['q' => '']) {
        [$where, $args] = $this->filtre($f);
        $st = $this->db->prepare("SELECT COUNT(*) FROM Client c $where");
        $st->execute($args);
        return (int)$st->fetchColumn();
    }

    // Une seule requête avec sous-requêtes agrégées (pas de requête par ligne)
    public function listerPage($page, $parPage, $f = ['q' => '', 'tri' => 'id_client', 'dir' => 'desc']) {
        [$where, $args] = $this->filtre($f);
        $col = self::TRIS[$f['tri'] ?? ''] ?? 'c.id_client';
        $dir = ($f['dir'] ?? '') === 'asc' ? 'ASC' : 'DESC';
        $debut = ($page - 1) * $parPage;

        $st = $this->db->prepare(
            "SELECT c.*,
                    (SELECT COUNT(*) FROM Commande k WHERE k.id_customer = c.id_client AND k.deleted_at IS NULL) AS nb_commandes,
                    (SELECT MAX(k.date_commande) FROM Commande k WHERE k.id_customer = c.id_client AND k.deleted_at IS NULL) AS derniere_commande
             FROM Client c
             $where
             ORDER BY $col $dir, c.id_client DESC
             LIMIT ? OFFSET ?"
        );
        $i = 1;
        foreach ($args as $a) $st->bindValue($i++, $a);
        $st->bindValue($i++, (int)$parPage, PDO::PARAM_INT);
        $st->bindValue($i, (int)$debut, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    // Clients actifs pour les listes déroulantes (formulaire de commande)
    public function tousActifs() {
        return $this->db->query("SELECT id_client, nom, prenom, telephone FROM Client WHERE deleted_at IS NULL ORDER BY nom, prenom")->fetchAll();
    }

    public function trouver($id) {
        $st = $this->db->prepare("SELECT * FROM Client WHERE id_client = ? AND deleted_at IS NULL");
        $st->execute([$id]);
        return $st->fetch();
    }

    // Y compris les clients dans la corbeille (pour la corbeille)
    public function trouverMemeSupprime($id) {
        $st = $this->db->prepare("SELECT * FROM Client WHERE id_client = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function creer($v) {
        $st = $this->db->prepare(
            "INSERT INTO Client (nom, prenom, telephone, email, adresse, date_creation) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $st->execute([$v['nom'], $v['prenom'], $v['telephone'], $v['email'], $v['adresse'], date('Y-m-d H:i:s')]);
        return (int)$this->db->lastInsertId();
    }

    public function modifier($id, $v) {
        $st = $this->db->prepare(
            "UPDATE Client SET nom = ?, prenom = ?, telephone = ?, email = ?, adresse = ? WHERE id_client = ?"
        );
        $st->execute([$v['nom'], $v['prenom'], $v['telephone'], $v['email'], $v['adresse'], $id]);
    }

    // Suppression LOGIQUE : la ligne reste en base, elle est seulement masquée
    public function supprimer($id) {
        $st = $this->db->prepare("UPDATE Client SET deleted_at = ? WHERE id_client = ?");
        $st->execute([date('Y-m-d H:i:s'), $id]);
    }

    public function restaurer($id) {
        $st = $this->db->prepare("UPDATE Client SET deleted_at = NULL WHERE id_client = ?");
        $st->execute([$id]);
    }

    // Suppression DÉFINITIVE (administrateur, depuis la corbeille)
    public function supprimerDefinitivement($id) {
        $st = $this->db->prepare("DELETE FROM Client WHERE id_client = ? AND deleted_at IS NOT NULL");
        $st->execute([$id]);
    }

    // Toutes les commandes du client (même terminées), corbeille exclue
    public function compterCommandes($id) {
        $st = $this->db->prepare("SELECT COUNT(*) FROM Commande WHERE id_customer = ?");
        $st->execute([$id]);
        return (int)$st->fetchColumn();
    }

    // Commandes encore en cours (brouillon ou validée) : elles bloquent la suppression
    public function compterCommandesEnCours($id) {
        $st = $this->db->prepare(
            "SELECT COUNT(*) FROM Commande WHERE id_customer = ? AND deleted_at IS NULL AND statut IN ('brouillon', 'validee')"
        );
        $st->execute([$id]);
        return (int)$st->fetchColumn();
    }

    // Commandes du client pour la fiche détail (une seule requête)
    public function commandes($id, $idVendeur = null) {
        $sql = "SELECT k.id_commande, k.numero_commande, k.date_commande, k.statut, k.montant_total
                FROM Commande k
                WHERE k.id_customer = ? AND k.deleted_at IS NULL";
        $args = [$id];
        if ($idVendeur) {
            $sql .= " AND k.id_user = ?";
            $args[] = $idVendeur;
        }
        $st = $this->db->prepare($sql . " ORDER BY k.date_commande DESC LIMIT 20");
        $st->execute($args);
        return $st->fetchAll();
    }

    public function corbeille() {
        return $this->db->query(
            "SELECT c.*, (SELECT COUNT(*) FROM Commande k WHERE k.id_customer = c.id_client) AS nb_commandes
             FROM Client c WHERE c.deleted_at IS NOT NULL ORDER BY c.deleted_at DESC"
        )->fetchAll();
    }
}

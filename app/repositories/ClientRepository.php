<?php
class ClientRepository {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }
    const TRIS = [
        'id_client'      => 'c.id_client',
        'nom'            => 'c.nom',
        'telephone'      => 'c.telephone',
        'nb_commandes'   => 'nb_commandes',
        'derniere'       => 'derniere_commande',
    ];


        private function filtre($f) {
        if ($f['q'] === '') return ['', []];
        $l = '%' . $f['q'] . '%';
        return [
            "WHERE nom LIKE ? OR prenom LIKE ? OR telephone LIKE ? OR email LIKE ?",
            [$l, $l, $l, $l]
        ];
    }

    public function compter($f = ['q' => '']) {
        [$where, $args] = $this->filtre($f);
        $st = $this->db->prepare("SELECT COUNT(*) FROM Client c $where");
        $st->execute($args);
        return (int)$st->fetchColumn();
    }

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

    
    public function trouver($id) {
        $st = $this->db->prepare("SELECT * FROM Client WHERE id_client = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function creer($v) {
        $st = $this->db->prepare(
            "INSERT INTO Client (nom, prenom, telephone, email, adresse) VALUES (?, ?, ?, ?, ?)"
        );
        $st->execute([$v['nom'], $v['prenom'], $v['telephone'], $v['email'], $v['adresse']]);
        return (int)$this->db->lastInsertId();
    }

    public function modifier($id, $v) {
        $st = $this->db->prepare(
            "UPDATE Client SET nom = ?, prenom = ?, telephone = ?, email = ?, adresse = ? WHERE id_client = ?"
        );
        $st->execute([$v['nom'], $v['prenom'], $v['telephone'], $v['email'], $v['adresse'], $id]);
    }

        public function supprimer($id) {
        $st = $this->db->prepare("DELETE FROM Client WHERE id_client = ?");
        $st->execute([$id]);
    }

        public function compterCommandes($id) {
        $st = $this->db->prepare("SELECT COUNT(*) FROM Commande WHERE id_customer = ?");
        $st->execute([$id]);
        return (int)$st->fetchColumn();
    }

}

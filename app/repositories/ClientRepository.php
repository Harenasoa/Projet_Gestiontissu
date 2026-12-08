<?php
class ClientRepository {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }
    const TRIS = ['id_client', 'nom', 'prenom', 'telephone', 'email'];


        private function filtre($f) {
        if ($f['q'] === '') return ['', []];
        $l = '%' . $f['q'] . '%';
        return [
            "WHERE nom LIKE ? OR prenom LIKE ? OR telephone LIKE ? OR email LIKE ?",
            [$l, $l, $l, $l]
        ];
    }

    public function compter() {
        return (int)$this->db->query("SELECT COUNT(*) FROM Client")->fetchColumn();
    }

 public function listerPage($page, $parPage, $f) {
        [$where, $args] = $this->filtre($f);
        $col = in_array($f['tri'], self::TRIS, true) ? $f['tri'] : 'id_client';
        $dir = $f['dir'] === 'asc' ? 'ASC' : 'DESC';
        $debut = ($page - 1) * $parPage;

        $st = $this->db->prepare(
            "SELECT * FROM Client $where ORDER BY $col $dir, id_client DESC LIMIT ? OFFSET ?"
        );
        $i = 1;
        foreach ($args as $a) $st->bindValue($i++, $a);
        $st->bindValue($i++, $parPage, PDO::PARAM_INT);
        $st->bindValue($i,   $debut,   PDO::PARAM_INT);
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

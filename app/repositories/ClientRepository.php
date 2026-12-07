<?php
class ClientRepository {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function compter() {
        return (int)$this->db->query("SELECT COUNT(*) FROM Client")->fetchColumn();
    }

    public function listerPage($page, $parPage) {
        $debut = ($page - 1) * $parPage;
        $st = $this->db->prepare("SELECT * FROM Client ORDER BY id_client DESC LIMIT ? OFFSET ?");
        $st->bindValue(1, $parPage, PDO::PARAM_INT);
        $st->bindValue(2, $debut, PDO::PARAM_INT);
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

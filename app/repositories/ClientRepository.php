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

}

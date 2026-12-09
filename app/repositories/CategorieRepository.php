<?php
class CategorieRepository {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function lister() {
        return $this->db->query(
            "SELECT c.*, (SELECT COUNT(*) FROM Produit p WHERE p.id_category = c.id_categorie AND p.deleted_at IS NULL) AS nb_produits
             FROM Categorie c ORDER BY c.nom"
        )->fetchAll();
    }

    public function trouver($id) {
        $st = $this->db->prepare("SELECT * FROM Categorie WHERE id_categorie = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function nomExiste($nom, $saufId = 0) {
        $st = $this->db->prepare("SELECT 1 FROM Categorie WHERE LOWER(nom) = LOWER(?) AND id_categorie <> ?");
        $st->execute([$nom, (int)$saufId]);
        return (bool)$st->fetchColumn();
    }

    public function creer($v) {
        $this->db->prepare("INSERT INTO Categorie (nom, description) VALUES (?, ?)")->execute([$v['nom'], $v['description']]);
    }

    public function modifier($id, $v) {
        $this->db->prepare("UPDATE Categorie SET nom = ?, description = ? WHERE id_categorie = ?")->execute([$v['nom'], $v['description'], $id]);
    }

    // Tous les produits, corbeille comprise (la clé étrangère bloquerait de toute façon)
    public function compterProduits($id) {
        $st = $this->db->prepare("SELECT COUNT(*) FROM Produit WHERE id_category = ?");
        $st->execute([$id]);
        return (int)$st->fetchColumn();
    }

    public function supprimer($id) {
        $this->db->prepare("DELETE FROM Categorie WHERE id_categorie = ?")->execute([$id]);
    }
}

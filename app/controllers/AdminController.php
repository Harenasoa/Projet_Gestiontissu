<?php
// Comptes, rôles et corbeille : administrateur uniquement.
// Catégories : gestionnaire ou administrateur (elles vont avec la gestion des tissus).
// Le rôle est vérifié côté serveur au début de chaque méthode.
class AdminController {

    // ---------- Utilisateurs et rôles ----------

    public static function utilisateurs() {
        Garde::exigerRole(ROLE_ADMIN);
        afficher('admin/utilisateurs', 'Utilisateurs', [
            'utilisateurs' => (new UserRepository(Flight::db()))->lister(),
        ], ['Utilisateurs' => null]);
    }

    public static function changerRole($id) {
        Garde::exigerRole(ROLE_ADMIN);
        $repo = new UserRepository(Flight::db());
        $u = $repo->trouver($id);
        if (!$u) { page_erreur(404); return; }

        $role = (int)Flight::request()->data->id_role;
        if (!isset(ROLES[$role])) {
            flash('danger', 'Rôle inconnu.');
        } elseif ((int)$id === utilisateur_id()) {
            flash('danger', 'Vous ne pouvez pas changer votre propre rôle (risque de perdre l\'accès administrateur).');
        } else {
            $repo->changerRole($id, $role);
            flash('success', "{$u['nom']} est maintenant " . libelle_role($role) . '.');
        }
        Flight::redirect('/admin');
    }

    // ---------- Catégories ----------

    public static function categories() {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);
        self::pageCategories();
    }

    private static function pageCategories($valeurs = ['nom' => '', 'description' => ''], $erreurs = [], $enEdition = 0) {
        afficher('admin/categories', 'Catégories', [
            'categories' => (new CategorieRepository(Flight::db()))->lister(),
            'valeurs'    => $valeurs,
            'erreurs'    => $erreurs,
            'enEdition'  => $enEdition,
        ], ['Catégories' => null]);
    }

    private static function validerCategorie($saufId = 0) {
        $d = Flight::request()->data;
        $v = ['nom' => trim((string)$d->nom), 'description' => trim((string)$d->description)];
        $e = [];
        if (mb_strlen($v['nom']) < 2 || mb_strlen($v['nom']) > 40) {
            $e['nom'] = 'Le nom doit contenir entre 2 et 40 caractères.';
        } elseif ((new CategorieRepository(Flight::db()))->nomExiste($v['nom'], $saufId)) {
            $e['nom'] = 'Cette catégorie existe déjà.';
        }
        if (mb_strlen($v['description']) > 150) {
            $e['description'] = 'Description trop longue (150 caractères max).';
        }
        return [$v, $e];
    }

    public static function ajouterCategorie() {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);
        [$v, $e] = self::validerCategorie();
        if ($e) {
            flash('danger', 'Catégorie non ajoutée : corrigez les champs signalés.');
            self::pageCategories($v, $e);
            return;
        }
        (new CategorieRepository(Flight::db()))->creer($v);
        flash('success', "Catégorie « {$v['nom']} » ajoutée.");
        Flight::redirect('/categories');
    }

    public static function modifierCategorie($id) {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);
        $repo = new CategorieRepository(Flight::db());
        if (!$repo->trouver($id)) { page_erreur(404); return; }
        [$v, $e] = self::validerCategorie($id);
        if ($e) {
            flash('danger', 'Catégorie non modifiée : ' . reset($e));
            Flight::redirect('/categories');
            return;
        }
        $repo->modifier($id, $v);
        flash('success', 'Catégorie modifiée.');
        Flight::redirect('/categories');
    }

    // Blocage : une catégorie utilisée par des tissus ne peut pas être supprimée
    public static function supprimerCategorie($id) {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);
        $repo = new CategorieRepository(Flight::db());
        $c = $repo->trouver($id);
        if (!$c) { page_erreur(404); return; }
        $n = $repo->compterProduits($id);
        if ($n > 0) {
            flash('danger', "« {$c['nom']} » n'a pas été supprimée : $n tissu(s) l'utilisent (corbeille comprise). Changez-les de catégorie d'abord.");
        } else {
            $repo->supprimer($id);
            flash('success', "Catégorie « {$c['nom']} » supprimée.");
        }
        Flight::redirect('/categories');
    }

    // ---------- Corbeille (suppression logique / définitive) ----------

    public static function corbeille() {
        Garde::exigerRole(ROLE_ADMIN);
        afficher('admin/corbeille', 'Corbeille', [
            'clients'   => (new ClientRepository(Flight::db()))->corbeille(),
            'produits'  => ProduitRepository::corbeille(),
            'commandes' => (new CommandeRepository(Flight::db()))->corbeille(),
        ], ['Corbeille' => null]);
    }

    public static function restaurer($type, $id) {
        Garde::exigerRole(ROLE_ADMIN);
        switch ($type) {
            case 'client':   (new ClientRepository(Flight::db()))->restaurer($id); break;
            case 'produit':  ProduitRepository::restaurer($id); break;
            case 'commande': (new CommandeRepository(Flight::db()))->restaurer($id); break;
            default: page_erreur(404); return;
        }
        flash('success', 'Élément restauré : il apparaît de nouveau dans les listes.');
        Flight::redirect('/corbeille');
    }

    // Règle choisie pour les données liées :
    //  - client ou tissu présent dans une commande  -> BLOCAGE (l'historique des ventes doit rester juste)
    //  - commande -> ses lignes sont supprimées avec elle (CASCADE), le stock n'est pas touché
    //    (seules les commandes brouillon ou annulées peuvent être dans la corbeille)
    public static function supprimerDefinitivement($type, $id) {
        Garde::exigerRole(ROLE_ADMIN);

        if ($type === 'client') {
            $repo = new ClientRepository(Flight::db());
            $c = $repo->trouverMemeSupprime($id);
            if (!$c || !$c['deleted_at']) { page_erreur(404); return; }
            $n = $repo->compterCommandes($id);
            if ($n > 0) {
                flash('danger', "« {$c['nom']} » ne peut pas être effacé définitivement : il apparaît dans $n commande(s). Il reste dans la corbeille.");
            } else {
                $repo->supprimerDefinitivement($id);
                flash('success', "Client « {$c['nom']} » effacé définitivement.");
            }
        } elseif ($type === 'produit') {
            $p = ProduitRepository::trouverMemeSupprime($id);
            if (!$p || !$p['deleted_at']) { page_erreur(404); return; }
            $n = ProduitRepository::compterLignes($id);
            if ($n > 0) {
                flash('danger', "« {$p['nom']} » ne peut pas être effacé définitivement : il apparaît dans $n ligne(s) de commande. Il reste dans la corbeille.");
            } else {
                ProduitRepository::supprimerDefinitivement($id);
                flash('success', "Tissu « {$p['nom']} » effacé définitivement.");
            }
        } elseif ($type === 'commande') {
            $repo = new CommandeRepository(Flight::db());
            $k = $repo->trouverMemeSupprime($id);
            if (!$k || !$k['deleted_at']) { page_erreur(404); return; }
            $repo->supprimerDefinitivement($id);
            flash('success', "Commande {$k['numero_commande']} et ses lignes effacées définitivement.");
        } else {
            page_erreur(404);
            return;
        }
        Flight::redirect('/corbeille');
    }
}

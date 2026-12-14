<?php
// Utilisateurs, rôles, journal et suppression définitive : administrateur (rôle 1).
// Catégories, corbeille et restauration : gestionnaire (rôle 2) ou administrateur.
// Vérifié côté serveur au début de chaque méthode.
class AdminController {

    // ---------- Utilisateurs et rôles ----------

    public static function utilisateurs() {
        Garde::exigerRole(1);
        afficher('admin/utilisateurs', 'Utilisateurs', [
            'utilisateurs' => (new UserRepository(Flight::db()))->lister(),
        ], ['Utilisateurs' => null]);
    }

    public static function changerRole($id) {
        Garde::exigerRole(1);
        $repo = new UserRepository(Flight::db());
        $u = $repo->trouver($id);
        if (!$u) { page_erreur(404); return; }

        $role = (int)Flight::request()->data->id_role;
        if (!in_array($role, [ROLE_ADMIN, ROLE_GESTIONNAIRE, ROLE_UTILISATEUR], true)) {
            flash('danger', 'Rôle inconnu.');
        } elseif ((int)$id === utilisateur_id()) {
            flash('danger', 'Vous ne pouvez pas changer votre propre rôle (risque de perdre l\'accès administrateur).');
        } else {
            $repo->changerRole($id, $role);
            Journal::noter('changement_role', 'utilisateur #' . $id, libelle_role($u['id_role']) . ' -> ' . libelle_role($role));
            flash('success', "Rôle de {$u['nom']} mis à jour.");
        }
        Flight::redirect('/admin');
    }

    // ---------- Journal des actions sensibles ----------

    public static function journal() {
        Garde::exigerRole(1);
        $q = Flight::request()->query;
        $date = function ($v) {
            $v = (string)$v;
            return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) ? $v : '';
        };
        $f = [
            'action' => isset(Journal::ACTIONS[(string)$q->action]) ? (string)$q->action : '',
            'user'   => (int)$q->user,
            'du'     => $date($q->du),
            'au'     => $date($q->au),
        ];
        $total = Journal::compter($f);
        $nbPages = max(1, (int)ceil($total / Journal::PAR_PAGE));
        $page = min(max(1, (int)$q->page), $nbPages);

        afficher('admin/journal', 'Journal', [
            'lignes'       => Journal::lister($f, $page),
            'total'        => $total,
            'f'            => $f,
            'page'         => $page,
            'nbPages'      => $nbPages,
            'utilisateurs' => (new UserRepository(Flight::db()))->lister(),
        ], ['Journal' => null]);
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
            Journal::noter('suppression_definitive', 'categorie #' . $id, $c['nom']);
            flash('success', "Catégorie « {$c['nom']} » supprimée.");
        }
        Flight::redirect('/categories');
    }

    // ---------- Corbeille (suppression logique / définitive) ----------

    public static function corbeille() {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);
        afficher('admin/corbeille', 'Corbeille', [
            'clients'   => (new ClientRepository(Flight::db()))->corbeille(),
            'produits'  => ProduitRepository::corbeille(),
            'commandes' => (new CommandeRepository(Flight::db()))->corbeille(),
        ], ['Corbeille' => null]);
    }

   public static function restaurer($type, $id) {
        Garde::exigerRole([ROLE_ADMIN, ROLE_GESTIONNAIRE]);
        $db = Flight::db();

        if ($type === 'client') {
            $repo = new ClientRepository($db);
            $c = $repo->trouverMemeSupprime($id);
            if (!$c || !$c['deleted_at']) { page_erreur(404); return; }
            $repo->restaurer($id);
            Journal::noter('restauration', 'client #' . $id, $c['nom']);
            flash('success', "Client « {$c['nom']} » restauré. Ses commandes supprimées restent dans la corbeille.");
        } elseif ($type === 'produit') {
            $p = ProduitRepository::trouverMemeSupprime($id);
            if (!$p || !$p['deleted_at']) { page_erreur(404); return; }
            ProduitRepository::restaurer($id);
            Journal::noter('restauration', 'produit #' . $id, $p['nom']);
            flash('success', "Tissu « {$p['nom']} » restauré : il apparaît de nouveau dans les listes.");
        } elseif ($type === 'commande') {
            $repo = new CommandeRepository($db);
            $k = $repo->trouverMemeSupprime($id);
            if (!$k || !$k['deleted_at']) { page_erreur(404); return; }
            $clients = new ClientRepository($db);
            $client = $clients->trouverMemeSupprime($k['id_customer']);

            $db->beginTransaction();             // les deux restaurations ensemble, ou aucune
            $repo->restaurer($id);
            Journal::noter('restauration', 'commande #' . $id, $k['numero_commande']);
            $message = "Commande {$k['numero_commande']} restaurée.";
            if ($client && $client['deleted_at']) {
                $clients->restaurer($client['id_client']);
                Journal::noter('restauration', 'client #' . $client['id_client'], $client['nom'] . ' (avec la commande ' . $k['numero_commande'] . ')');
                $message .= " Son client « {$client['nom']} » était dans la corbeille : il a été restauré aussi.";
            }
            $db->commit();
            flash('success', $message);
        } else {
            page_erreur(404);
            return;
        }
        Flight::redirect('/corbeille');
    }


    
    public static function supprimerDefinitivement($type, $id) {
        Garde::exigerRole(1);

        if ($type === 'client') {
            $repo = new ClientRepository(Flight::db());
            $c = $repo->trouverMemeSupprime($id);
            if (!$c || !$c['deleted_at']) { page_erreur(404); return; }
            $n = $repo->compterCommandes($id);
            if ($n > 0) {
                flash('danger', "« {$c['nom']} » ne peut pas être effacé définitivement : il apparaît dans $n commande(s). Il reste dans la corbeille.");
            } else {
                $repo->supprimerDefinitivement($id);
                Journal::noter('suppression_definitive', 'client #' . $id, $c['nom']);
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
                Journal::noter('suppression_definitive', 'produit #' . $id, $p['nom']);
                flash('success', "Tissu « {$p['nom']} » effacé définitivement.");
            }
        } elseif ($type === 'commande') {
            $repo = new CommandeRepository(Flight::db());
            $k = $repo->trouverMemeSupprime($id);
            if (!$k || !$k['deleted_at']) { page_erreur(404); return; }
            $repo->supprimerDefinitivement($id);
            Journal::noter('suppression_definitive', 'commande #' . $id, $k['numero_commande']);
            flash('success', "Commande {$k['numero_commande']} et ses lignes effacées définitivement.");
        } else {
            page_erreur(404);
            return;
        }
        Flight::redirect('/corbeille');
    }
}

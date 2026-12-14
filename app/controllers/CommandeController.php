<?php
class CommandeController {

    const PAR_PAGE = 15;

    private static function repo() {
        return new CommandeRepository(Flight::db());
    }

    private static function service() {
        return new CommandeService(Flight::db());
    }

    // Charge une commande et vérifie que l'utilisateur a le droit de la voir.
    // Test du sujet : /commandes/12 puis /commandes/13 avec un autre compte -> refus 403.
    private static function charger($id) {
        Garde::exigerConnexion();
        $commande = self::repo()->trouver($id);
        if (!$commande) {
            page_erreur(404);
            return null;
        }
        if (!CommandeService::peutVoir($commande)) {
            Garde::refuser("Cette commande appartient à un autre vendeur : vous ne pouvez ni la voir ni la modifier.");
        }
        return $commande;
    }

    // Même chose, mais exige en plus que la commande soit modifiable (brouillon)
    private static function chargerModifiable($id) {
        $commande = self::charger($id);
        if ($commande && !CommandeService::peutModifier($commande)) {
            flash('danger', 'Cette commande n\'est plus un brouillon : ses lignes ne peuvent plus être modifiées.');
            Flight::redirect('/commandes/' . $id);
            return null;
        }
        return $commande;
    }

    // Lit les filtres de la liste dans l'adresse (ils y restent : lien partageable, retour arrière OK)
    public static function lireFiltres($q) {
        $date = function ($v) {
            $v = (string)$v;
            return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) ? $v : '';
        };
        return [
            'q'      => trim((string)$q->q),
            'statut' => isset(CommandeRepository::FILTRES_STATUT[(string)$q->statut]) ? (string)$q->statut : '',
            'du'     => $date($q->du),
            'au'     => $date($q->au),
            'client' => (int)$q->client,
            'retard' => (int)$q->retard === 1 ? 1 : 0,
            'tri'    => isset(CommandeRepository::TRIS[(string)$q->tri]) ? (string)$q->tri : 'date',
            'dir'    => (string)$q->dir === 'asc' ? 'asc' : 'desc',
        ];
    }

    // ---------- Liste ----------

    public static function index() {
        Garde::exigerConnexion();
        memoriser_liste('commandes');
        $repo = self::repo();
        $q = Flight::request()->query;
        $f = self::lireFiltres($q);
        $vendeur = est_gestionnaire() ? null : utilisateur_id();

        $totaux = $repo->totaux($f, $vendeur);
        $nbPages = max(1, (int)ceil($totaux['nb'] / self::PAR_PAGE));
        $page = min(max(1, (int)$q->page), $nbPages);

        afficher('commandes/index', 'Commandes', [
            'commandes' => $repo->lister($f, $page, self::PAR_PAGE, $vendeur),
            'totaux'    => $totaux,
            'f'         => $f,
            'page'      => $page,
            'nbPages'   => $nbPages,
            'client'    => $f['client'] ? (new ClientRepository(Flight::db()))->trouverMemeSupprime($f['client']) : null,
        ]);
    }

    // ---------- Création ----------

    private static function formulaire($valeurs, $erreurs) {
        afficher('commandes/form', 'Nouvelle commande', [
            'valeurs'  => $valeurs,
            'erreurs'  => $erreurs,
            'clients'  => (new ClientRepository(Flight::db()))->tousActifs(),
            'produits' => ProduitRepository::actifs(),
            'retour'   => url_liste('commandes', '/commandes'),
        ], ['Commandes' => url_liste('commandes', '/commandes'), 'Nouvelle commande' => null]);
    }

    public static function create() {
        Garde::exigerConnexion();
        self::formulaire([
            'id_client' => (int)Flight::request()->query->client,
            'lignes'    => [['id_produit' => '', 'quantite' => '']],
        ], []);
    }

    public static function store() {
        Garde::exigerConnexion();
        if (refuser_doublon()) return;          // même formulaire renvoyé après une coupure : rien de créé
        $d = Flight::request()->data;
        $idClient = (int)$d->id_client;
        $lignesBrutes = is_array($d->lignes) ? array_values($d->lignes) : [];
        $erreurs = [];

        if (!$idClient || !(new ClientRepository(Flight::db()))->trouver($idClient)) {
            $erreurs['id_client'] = 'Choisissez un client pour enregistrer la commande.';
        }

        [$lignes, $erreursLignes] = CommandeService::validerLignes($lignesBrutes, ProduitRepository::actifs());
        if ($erreursLignes) {
            $erreurs['lignes'] = $erreursLignes;
        } elseif (!$lignes) {
            $erreurs['lignes_vide'] = 'Ajoutez au moins une ligne (un tissu et une quantité).';
        }

        if ($erreurs) {
            flash('danger', 'Commande non enregistrée : corrigez les champs signalés.');
            self::formulaire([
                'id_client' => $idClient,
                'lignes'    => $lignesBrutes ?: [['id_produit' => '', 'quantite' => '']],
            ], $erreurs);
            return;
        }

        $id = self::service()->creer($idClient, $lignes, utilisateur_id());
        noter_envoi('/commandes/' . $id);
        $commande = self::repo()->trouver($id);
        flash('success', "Commande {$commande['numero_commande']} enregistrée en brouillon. Vérifiez-la puis validez-la.");
        Flight::redirect('/commandes/' . $id);
    }


    // ---------- Détail ----------

    public static function show($id) {
        $commande = self::charger($id);
        if (!$commande) return;

        
        $ancienne = $_SESSION['ancienne_ligne'] ?? null;
        unset($_SESSION['ancienne_ligne']);

        afficher('commandes/show', 'Commande ' . $commande['numero_commande'], [
            'commande'   => $commande,
            'lignes'     => self::repo()->lignes($id),
            'modifiable' => CommandeService::peutModifier($commande),
            'actions'    => CommandeService::actionsPossibles($commande),
            'historique' => self::repo()->historique($id),
            'produits'   => ProduitRepository::actifs(),
            'ancienne'   => $ancienne,
            'retour'     => url_liste('commandes', '/commandes'),
        ], ['Commandes' => url_liste('commandes', '/commandes'), $commande['numero_commande'] => null]);
    }

    // ---------- Lignes (brouillon uniquement) ----------

    public static function ajouterLigne($id) {
        $commande = self::chargerModifiable($id);
        if (!$commande) return;
        if (refuser_doublon()) return;          // sinon un 2e essai ajouterait les mètres une 2e fois

        $d = Flight::request()->data;
        $produits = [];
        foreach (ProduitRepository::actifs() as $p) $produits[(int)$p['id_produit']] = $p;
        $qTexte = str_replace([' ', ','], ['', '.'], trim((string)$d->quantite));
        $erreur = CommandeService::erreurLigne((int)$d->id_produit, $qTexte, $produits);

        if ($erreur) {
            $_SESSION['ancienne_ligne'] = ['id_produit' => (int)$d->id_produit, 'quantite' => (string)$d->quantite, 'erreur' => $erreur];
            flash('danger', 'Ligne non ajoutée : ' . $erreur);
        } else {
            self::repo()->ajouterLigne($id, (int)$d->id_produit, (float)$qTexte);
            noter_envoi('/commandes/' . $id);
            flash('success', 'Ligne ajoutée, total recalculé.');
        }
        Flight::redirect('/commandes/' . $id);
    }
    public static function modifierLigne($id, $idLigne) {
        $commande = self::chargerModifiable($id);
        if (!$commande) return;
        $repo = self::repo();
        if (!$repo->trouverLigne($id, $idLigne)) { page_erreur(404); return; }

        $qTexte = str_replace([' ', ','], ['', '.'], trim((string)Flight::request()->data->quantite));
        if ($qTexte === '' || !is_numeric($qTexte) || $qTexte <= 0 || $qTexte > CommandeService::QUANTITE_MAX || round((float)$qTexte, 2) != (float)$qTexte) {
            flash('danger', 'Quantité non modifiée : saisissez un nombre de mètres entre 0,01 et ' . CommandeService::QUANTITE_MAX . '.');
        } else {
            $repo->modifierQuantite($idLigne, (float)$qTexte);
            $repo->recalculerTotal($id);
            flash('success', 'Quantité modifiée, total recalculé.');
        }
        Flight::redirect('/commandes/' . $id);
    }

    public static function supprimerLigne($id, $idLigne) {
        $commande = self::chargerModifiable($id);
        if (!$commande) return;
        $repo = self::repo();
        if (!$repo->trouverLigne($id, $idLigne)) { page_erreur(404); return; }

        $repo->supprimerLigne($idLigne);
        $repo->recalculerTotal($id);
        flash('success', 'Ligne retirée, total recalculé.');
        Flight::redirect('/commandes/' . $id);
    }

    // ---------- Statut ----------

    public static function changerStatut($id) {
        $commande = self::charger($id);
        if (!$commande) return;

        $nouveau = (string)Flight::request()->data->statut;

        // Changement de statut : réservé au gestionnaire et à l'administrateur, vérifié côté serveur
        if (!est_gestionnaire()) {
            Garde::refuser("Seul un gestionnaire ou un administrateur peut changer le statut d'une commande.");
        }

        $erreur = self::service()->changerStatut($commande, $nouveau);
        if ($erreur) {
            flash('danger', $erreur);
        } else {
            $messages = [
                'validee' => "Commande {$commande['numero_commande']} validée : le stock a été mis à jour.",
                'livree'  => "Commande {$commande['numero_commande']} marquée comme livrée.",
                'annulee' => "Commande {$commande['numero_commande']} annulée" . ($commande['statut'] === 'validee' ? ' : les mètres ont été remis en stock.' : '.'),
            ];
            flash('success', $messages[$nouveau]);
        }
        Flight::redirect('/commandes/' . $id);
    }

    // ---------- Suppression logique ----------
    // Brouillon : par son vendeur ou un admin. Annulée : admin. Validée/livrée : interdit (historique et stock).
    public static function delete($id) {
        $commande = self::charger($id);
        if (!$commande) return;

        $autorise = ($commande['statut'] === 'brouillon') || ($commande['statut'] === 'annulee' && est_gestionnaire());
        if (!$autorise) {
            flash('danger', 'Une commande validée ou livrée ne peut pas être supprimée. Un gestionnaire peut l\'annuler.');
            Flight::redirect('/commandes/' . $id);
            return;
        }

        self::repo()->supprimer($id);
        Journal::noter('suppression_logique', 'commande #' . $id, $commande['numero_commande']);
        flash('success', "Commande {$commande['numero_commande']} placée dans la corbeille.");
        rediriger_liste('commandes', '/commandes');
    }
}

<?php
$k = $commande;
$id = (int)$k['id_commande'];
$clientNom = trim($k['client_nom'] . ' ' . $k['client_prenom']);
$peutSupprimer = $k['statut'] === 'brouillon' || ($k['statut'] === 'annulee' && est_gestionnaire());
$confirmations = [
    'validee' => 'Valider la commande ? Le stock des tissus sera diminué et les lignes ne seront plus modifiables.',
    'livree'  => 'Confirmer que la commande a été livrée au client ?',
    'annulee' => 'Annuler cette commande ? Cette action est définitive' . ($k['statut'] === 'validee' ? ' et les mètres seront remis en stock.' : '.'),
];
?>
<div class="top">
  <h2><?= e($k['numero_commande']) ?> <?= badge_statut($k['statut']) ?></h2>
  <div class="d-flex gap-2 flex-wrap">
    <?php foreach ($actions as $statut => $libelle): ?>
      <form method="post" action="<?= url('/commandes/' . $id . '/statut') ?>" data-confirm="<?= e($confirmations[$statut]) ?>">
        <input type="hidden" name="statut" value="<?= $statut ?>">
        <button type="submit" class="btn <?= $statut === 'annulee' ? 'btn-outline-danger' : 'btn-primary' ?>" data-loading="Patientez…"><?= e($libelle) ?></button>
      </form>
    <?php endforeach; ?>
  </div>
</div>

<div class="cols">
  <div>
    <div class="panel">
      <table>
        <thead>
          <tr><th>Tissu</th><th class="num">Quantité</th><th class="num">Prix unitaire</th><th class="num">Total ligne</th><?php if ($modifiable): ?><th><span class="visually-hidden">Actions</span></th><?php endif; ?></tr>
        </thead>
        <tbody>
          <?php if (!$lignes): ?>
            <tr><td colspan="<?= $modifiable ? 5 : 4 ?>"><?= etat_vide('Aucune ligne', 'Ajoutez au moins un tissu avant de valider la commande.') ?></td></tr>
          <?php endif; ?>
          <?php foreach ($lignes as $l): ?>
            <tr>
              <td>
                <a href="<?= url('/produits/' . $l['id_product']) ?>"<?= $l['produit_supprime'] ? ' class="supprime"' : '' ?>><?= e($l['produit_nom']) ?></a>
                <?php if ($l['produit_supprime']): ?><span class="tag t-cancel">plus vendu</span><?php endif; ?>
                <?php if ($modifiable && (float)$l['quantite'] > (float)$l['quantite_stock']): ?>
                  <div class="low small">⚠ Stock disponible : <?= format_m($l['quantite_stock']) ?></div>
                <?php endif; ?>
              </td>
              <td class="num">
                <?php if ($modifiable): ?>
                  <form method="post" action="<?= url('/commandes/' . $id . '/lignes/' . $l['id_commande_detail']) ?>" class="d-inline-flex gap-1">
                    <label class="visually-hidden" for="ql<?= $l['id_commande_detail'] ?>">Quantité en mètres</label>
                    <input id="ql<?= $l['id_commande_detail'] ?>" name="quantite" class="form-control form-control-sm text-end" style="width: 90px" inputmode="decimal"
                           value="<?= e(rtrim(rtrim(number_format((float)$l['quantite'], 2, ',', ''), '0'), ',')) ?>">
                    <button class="btn btn-sm btn-outline-secondary" title="Enregistrer la quantité" data-loading="…">OK</button>
                  </form>
                <?php else: ?>
                  <?= format_m($l['quantite']) ?>
                <?php endif; ?>
              </td>
              <td class="num">
                <?= format_ar($l['prix_unitaire']) ?>/m
                <?php if ((float)$l['prix_actuel'] !== (float)$l['prix_unitaire']): ?>
                  <div class="muted small">prix actuel : <?= format_ar($l['prix_actuel']) ?></div>
                <?php endif; ?>
              </td>
              <td class="num"><?= format_ar($l['total_ligneCommande']) ?></td>
              <?php if ($modifiable): ?>
                <td class="actions">
                  <form method="post" action="<?= url('/commandes/' . $id . '/lignes/' . $l['id_commande_detail'] . '/supprimer') ?>"
                        data-confirm="Retirer « <?= e($l['produit_nom']) ?> » de la commande ?">
                    <button class="btn btn-sm btn-outline-danger" aria-label="Retirer <?= e($l['produit_nom']) ?>" data-loading="…">Retirer</button>
                  </form>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr><td colspan="3">Total de la commande (somme des lignes)</td><td class="num"><?= format_ar($k['montant_total']) ?></td><?php if ($modifiable): ?><td></td><?php endif; ?></tr>
        </tfoot>
      </table>
    </div>

    <?php if ($modifiable): ?>
      <div class="panel panel-pad mt-3">
        <h3 class="h6">Ajouter un tissu</h3>
        <form method="post" action="<?= url('/commandes/' . $id . '/lignes') ?>" class="row g-2 align-items-start" novalidate>
            <?= champ_cle_envoi() ?>
          <div class="col-md-7">
            <label class="visually-hidden" for="ajout-produit">Tissu</label>
            <select id="ajout-produit" name="id_produit" class="form-select <?= $ancienne ? 'is-invalid' : '' ?>">
              <option value="">— Choisir un tissu —</option>
              <?php foreach ($produits as $p): ?>
                <option value="<?= $p['id_produit'] ?>" <?= (int)($ancienne['id_produit'] ?? 0) === (int)$p['id_produit'] ? 'selected' : '' ?>>
                  <?= e($p['nom']) ?> – <?= format_ar($p['prix_unitaire']) ?>/m (stock <?= format_m($p['quantite_stock']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
            <?php if ($ancienne): ?><div class="invalid-feedback d-block">⚠ <?= e($ancienne['erreur']) ?></div><?php endif; ?>
          </div>
          <div class="col-md-3">
            <label class="visually-hidden" for="ajout-quantite">Quantité en mètres</label>
            <input id="ajout-quantite" name="quantite" class="form-control <?= $ancienne ? 'is-invalid' : '' ?>" inputmode="decimal" placeholder="Mètres, ex : 3" value="<?= e($ancienne['quantite'] ?? '') ?>">
          </div>
          <div class="col-md-2"><button class="btn btn-primary w-100" data-loading="Ajout…">Ajouter</button></div>
        </form>
        <p class="muted small mb-0 mt-2">Si le tissu est déjà dans la commande, la quantité s'ajoute à sa ligne.</p>
      </div>
    <?php endif; ?>
  </div>

  <div>
  <div class="panel panel-pad">
    <h3 class="h5">Informations</h3>
    <dl class="dl">
      <dt>Client</dt>
      <dd>
        <?php if ($k['client_supprime']): ?>
          <span class="supprime"><?= e($clientNom) ?> (supprimé)</span>
        <?php else: ?>
          <a href="<?= url('/clients/' . $k['id_customer']) ?>"><?= e($clientNom) ?></a>
        <?php endif; ?>
        <?php if ($k['client_telephone']): ?><div class="muted small"><?= e($k['client_telephone']) ?></div><?php endif; ?>
      </dd>
      <dt>Date</dt>    <dd><?= format_date($k['date_commande']) ?></dd>
      <dt>Vendeur</dt> <dd><?= e(trim($k['vendeur_prenom'] . ' ' . $k['vendeur_nom'])) ?></dd>
      <?php if ($k['date_modification']): ?><dt>Modifiée le</dt><dd><?= format_date($k['date_modification']) ?></dd><?php endif; ?>
    </dl>

    <?php if ($k['statut'] === 'brouillon'): ?>
      <p class="alert-box info mt-3 mb-0"><span aria-hidden="true">ℹ</span> Brouillon : les lignes sont modifiables. Le stock sera retiré à la validation.</p>
    <?php endif; ?>
    <?php if (!est_gestionnaire() && in_array($k['statut'], ['brouillon', 'validee'], true)): ?>
      <p class="muted small mt-3 mb-0">Pour valider, livrer ou annuler cette commande, adressez-vous à un gestionnaire.</p>
    <?php endif; ?>

    <div class="form-actions mt-3">
      <a href="<?= e($retour) ?>" class="btn btn-outline-secondary">← Retour aux commandes</a>
      <?php if ($peutSupprimer): ?>
        <form method="post" action="<?= url('/commandes/' . $id . '/supprimer') ?>" data-confirm="Placer la commande <?= e($k['numero_commande']) ?> dans la corbeille ?">
          <button class="btn btn-outline-danger" data-loading="Suppression…">Supprimer</button>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <div class="panel panel-pad mt-3">
    <h3 class="h5">Historique des statuts</h3>
    <ol class="list-unstyled mb-0 small">
      <?php foreach ($historique as $h): ?>
        <li class="mb-2">
          <strong><?= format_date($h['date_changement']) ?></strong> :
          <?= $h['ancien_statut'] ? badge_statut($h['ancien_statut']) . ' → ' : 'Création : ' ?><?= badge_statut($h['nouveau_statut']) ?>
          <div class="muted">par <?= e(trim($h['user_prenom'] . ' ' . $h['user_nom'])) ?></div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
  </div>
</div>

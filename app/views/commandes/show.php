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
// Étapes de la frise (comme dans la maquette) : brouillon → validée → livrée, ou annulée
$etapes = $k['statut'] === 'annulee' ? ['brouillon', 'annulee'] : ['brouillon', 'validee', 'livree'];
$dates = [];
foreach ($historique as $h) { $dates[$h['nouveau_statut']] = $h; }
$rang = array_search($k['statut'], $etapes, true);
$aide = ['validee' => 'retire le stock', 'livree' => '', 'annulee' => 'remet le stock', 'brouillon' => ''];
?>
<header class="ph">
  <h2 class="stitch"><?= e($k['numero_commande']) ?></h2>
  <div class="ph-act"><?= badge_statut($k['statut']) ?></div>
</header>

<div class="dash">
  <div>
    <div class="panel tw">
      <table class="lignes">
        <thead>
          <tr><th>Tissu</th><th class="r">Quantité</th><th class="r">Prix au mètre</th><th class="r">Sous-total</th><?php if ($modifiable): ?><th><span class="visually-hidden">Actions</span></th><?php endif; ?></tr>
        </thead>
        <tbody>
          <?php foreach ($lignes as $i => $l): ?>
            <tr style="animation-delay: <?= 0.05 + $i * 0.05 ?>s">
              <td>
                <a href="<?= url('/produits/' . $l['id_product']) ?>"<?= $l['produit_supprime'] ? ' class="supprime"' : '' ?>><?= e($l['produit_nom']) ?></a>
                <?php if ($l['produit_supprime']): ?> <span class="st st-annulee">plus vendu</span><?php endif; ?>
                <?php if ($modifiable && (float)$l['quantite'] > (float)$l['quantite_stock']): ?>
                  <span class="low kd" style="display:block">⚠ Stock disponible : <?= format_m($l['quantite_stock']) ?></span>
                <?php endif; ?>
              </td>
              <td class="r">
                <?php if ($modifiable): ?>
                  <form method="post" action="<?= url('/commandes/' . $id . '/lignes/' . $l['id_commande_detail']) ?>" class="nw">
                    <label class="visually-hidden" for="ql<?= $l['id_commande_detail'] ?>">Quantité en mètres</label>
                    <span class="line" style="display:inline-flex;gap:6px;margin:0">
                      <input id="ql<?= $l['id_commande_detail'] ?>" name="quantite" style="width:64px;text-align:right;padding:8px" inputmode="decimal"
                             value="<?= e(rtrim(rtrim(number_format((float)$l['quantite'], 2, ',', ''), '0'), ',')) ?>">
                      <button class="b2" title="Enregistrer la quantité" data-loading="…">OK</button>
                    </span>
                  </form>
                <?php else: ?>
                  <?= format_m($l['quantite']) ?>
                <?php endif; ?>
              </td>
              <td class="r nw">
                <?= format_ar($l['prix_unitaire']) ?>
                <?php if ((float)$l['prix_actuel'] !== (float)$l['prix_unitaire']): ?>
                  <span class="kd" style="display:block">prix actuel : <?= format_ar($l['prix_actuel']) ?></span>
                <?php endif; ?>
              </td>
              <td class="r nw"><?= format_ar($l['total_ligneCommande']) ?></td>
              <?php if ($modifiable): ?>
                <td class="r">
                  <form method="post" action="<?= url('/commandes/' . $id . '/lignes/' . $l['id_commande_detail'] . '/supprimer') ?>"
                        data-confirm="Retirer « <?= e($l['produit_nom']) ?> » de la commande ?">
                    <button class="x" aria-label="Retirer <?= e($l['produit_nom']) ?>" data-loading="…">×</button>
                  </form>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php if (!$lignes): ?><?= etat_vide('Aucune ligne', 'Ajoutez au moins un tissu avant de valider la commande.') ?><?php endif; ?>
    </div>
    <p class="total">Total <b><?= format_ar($k['montant_total']) ?></b></p>

    <?php if ($modifiable): ?>
      <form method="post" action="<?= url('/commandes/' . $id . '/lignes') ?>" class="panel form mt" novalidate>
        <?= champ_cle_envoi() ?>
        <h3>Ajouter un tissu</h3>
        <div class="line" style="grid-template-columns:minmax(0,2fr) minmax(110px,1fr) auto">
          <label class="visually-hidden" for="ajout-produit">Tissu</label>
          <select id="ajout-produit" name="id_produit" class="<?= $ancienne ? 'is-invalid' : '' ?>">
            <option value="">Choisir un tissu</option>
            <?php foreach ($produits as $p): ?>
              <option value="<?= $p['id_produit'] ?>" <?= (int)($ancienne['id_produit'] ?? 0) === (int)$p['id_produit'] ? 'selected' : '' ?>>
                <?= e($p['nom']) ?> (<?= format_ar($p['prix_unitaire']) ?>/m, stock <?= format_m($p['quantite_stock']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
          <label class="visually-hidden" for="ajout-quantite">Quantité en mètres</label>
          <input id="ajout-quantite" name="quantite" class="<?= $ancienne ? 'is-invalid' : '' ?>" inputmode="decimal" placeholder="ex : 2,5" value="<?= e($ancienne['quantite'] ?? '') ?>">
          <button class="b2" data-loading="Ajout…">Ajouter</button>
        </div>
        <?php if ($ancienne): ?><small class="err">⚠ <?= e($ancienne['erreur']) ?></small><?php endif; ?>
        <p class="lead sm">Si le tissu est déjà dans la commande, la quantité s’ajoute à sa ligne.</p>
      </form>
    <?php endif; ?>
  </div>

  <div class="panel">
    <h3>
      <?php if ($k['client_supprime']): ?>
        <span class="supprime"><?= e($clientNom) ?> (supprimé)</span>
      <?php else: ?>
        <a href="<?= url('/clients/' . $k['id_customer']) ?>"><?= e($clientNom) ?></a>
      <?php endif; ?>
    </h3>
    <p class="lead sm">Créée le <?= format_date($k['date_commande']) ?> par <?= e(trim($k['vendeur_prenom'] . ' ' . $k['vendeur_nom'])) ?>
      <?php if ($k['client_telephone']): ?><br><?= e($k['client_telephone']) ?><?php endif; ?></p>

    <ol class="tl">
      <?php foreach ($etapes as $n => $etape):
        $classe = $rang === false ? '' : ($n < $rang ? 'done' : ($n === $rang ? ($etape === 'livree' || $etape === 'annulee' ? 'done' : 'now') : ''));
        $h = $dates[$etape] ?? null; ?>
        <li class="<?= $classe ?>"><?= e(STATUTS[$etape][0]) ?>
          <?php if ($h): ?><span><?= format_date($h['date_changement']) ?>, par <?= e(trim($h['user_prenom'] . ' ' . $h['user_nom'])) ?></span>
          <?php elseif ($aide[$etape]): ?><span><?= e($aide[$etape]) ?></span><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ol>

    <?php if ($k['statut'] === 'brouillon'): ?>
      <p class="lead sm">Brouillon : les lignes sont modifiables. Le stock sera retiré à la validation.</p>
    <?php endif; ?>
    <?php if (!est_gestionnaire() && in_array($k['statut'], ['brouillon', 'validee'], true)): ?>
      <p class="lead sm">Pour valider, livrer ou annuler cette commande, adressez-vous à un gestionnaire.</p>
    <?php endif; ?>

    <div class="sc">
      <?php foreach ($actions as $statut => $libelle): ?>
        <form method="post" action="<?= url('/commandes/' . $id . '/statut') ?>" data-confirm="<?= e($confirmations[$statut]) ?>">
          <input type="hidden" name="statut" value="<?= $statut ?>">
          <button type="submit" class="<?= $statut === 'annulee' ? 'b2 red' : 'btn' ?>" data-loading="Patientez…"><?= e($libelle) ?></button>
        </form>
      <?php endforeach; ?>
      <?php if ($peutSupprimer): ?>
        <form method="post" action="<?= url('/commandes/' . $id . '/supprimer') ?>" data-confirm="Placer la commande <?= e($k['numero_commande']) ?> dans la corbeille ?">
          <button class="b2 red" data-loading="Suppression…">Supprimer</button>
        </form>
      <?php endif; ?>
      <a href="<?= e($retour) ?>" class="b2">Retour aux commandes</a>
    </div>
  </div>
</div>

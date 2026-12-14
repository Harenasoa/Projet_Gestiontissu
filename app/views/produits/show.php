<?php $bas = (float)$produit['quantite_stock'] <= (float)$produit['seuil_alerte']; ?>
<div class="top">
  <h2><?= e($produit['nom']) ?></h2>
  <?php if (est_gestionnaire()): ?>
    <a href="<?= url('/produits/' . $produit['id_produit'] . '/modifier') ?>" class="btn btn-primary">Modifier</a>
  <?php endif; ?>
</div>

<div class="cols">
  <div class="panel panel-pad">
    <dl class="dl">
      <dt>Catégorie</dt>   <dd><?= e($produit['categorie']) ?></dd>
      <dt>Couleur</dt>     <dd><?php if ($produit['couleur']): ?><span class="mini-sw" style="background: <?= e($produit['code_hex']) ?>"></span><?= e($produit['couleur']) ?><?php else: ?><span class="muted">—</span><?php endif; ?></dd>
      <dt>Matière</dt>     <dd><?= e($produit['matiere']) ?: '<span class="muted">—</span>' ?></dd>
      <dt>Prix au mètre</dt><dd><strong><?= format_ar($produit['prix_unitaire']) ?></strong></dd>
      <dt>Stock</dt>       <dd class="<?= $bas ? 'low' : '' ?>"><?= $bas ? '⚠ ' : '' ?><?= format_m($produit['quantite_stock']) ?><?= $bas ? ' – stock bas' : '' ?></dd>
      <dt>Seuil d'alerte</dt><dd><?= format_m($produit['seuil_alerte']) ?></dd>
      <dt>Description</dt> <dd><?= e($produit['description']) ?: '<span class="muted">—</span>' ?></dd>
    </dl>
    <div class="form-actions mt-3">
      <a href="<?= e($retour) ?>" class="btn btn-outline-secondary">← Retour aux tissus</a>
      <?php if (est_gestionnaire()): ?>
        <form method="post" action="<?= url('/produits/' . $produit['id_produit'] . '/supprimer') ?>"
              data-confirm="Placer « <?= e($produit['nom']) ?> » dans la corbeille ?">
          <button type="submit" class="btn btn-outline-danger" data-loading="Suppression…">Supprimer</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
  <div class="panel panel-pad">
    <div class="swatch" style="background: <?= e(motif_tissu($produit['code_hex'], $produit['id_produit'])) ?>" aria-hidden="true"></div>
  </div>
</div>

<?php if (est_gestionnaire()): ?>
  <h3 class="h5 mt-4">Dernières ventes</h3>
  <div class="panel">
    <?php if (!$ventes): ?>
      <?= etat_vide('Pas encore vendu', 'Ce tissu n\'apparaît dans aucune commande.') ?>
    <?php else: ?>
      <table>
        <thead><tr><th>Commande</th><th>Date</th><th>Statut</th><th class="num">Quantité</th><th class="num">Prix appliqué</th><th class="num">Total ligne</th></tr></thead>
        <tbody>
          <?php foreach ($ventes as $v): ?>
            <tr>
              <td><a href="<?= url('/commandes/' . $v['id_commande']) ?>"><?= e($v['numero_commande']) ?></a></td>
              <td><?= format_date($v['date_commande']) ?></td>
              <td><?= badge_statut($v['statut']) ?></td>
              <td class="num"><?= format_m($v['quantite']) ?></td>
              <td class="num"><?= format_ar($v['prix_unitaire']) ?></td>
              <td class="num"><?= format_ar($v['total_ligneCommande']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
<?php endif; ?>

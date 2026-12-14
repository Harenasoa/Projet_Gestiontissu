<?php $bas = (float)$produit['quantite_stock'] <= (float)$produit['seuil_alerte']; ?>
<header class="ph">
  <h2 class="stitch"><?= titre_cousu($produit['nom']) ?></h2>
  <div class="ph-act">
    <?php if (est_gestionnaire()): ?>
      <a href="<?= url('/produits/' . $produit['id_produit'] . '/modifier') ?>" class="btn">Modifier</a>
    <?php endif; ?>
  </div>
</header>

<div class="two">
  <div class="panel tsw big" style="background: <?= e(motif_tissu($produit['code_hex'], $produit['id_produit'])) ?>" aria-hidden="true"></div>
  <div class="panel">
    <dl>
      <dt>Catégorie</dt>     <dd><?= e($produit['categorie']) ?></dd>
      <dt>Couleur</dt>       <dd><?php if ($produit['couleur']): ?><span class="sw-mini" style="background: <?= e($produit['code_hex']) ?>"></span><?= e($produit['couleur']) ?><?php else: ?><span class="muted">—</span><?php endif; ?></dd>
      <dt>Matière</dt>       <dd><?= e($produit['matiere']) ?: '<span class="muted">—</span>' ?></dd>
      <dt>Prix au mètre</dt> <dd><?= format_ar($produit['prix_unitaire']) ?></dd>
      <dt>Stock</dt>         <dd class="<?= $bas ? 'low' : '' ?>"><?= $bas ? '⚠ ' : '' ?><?= format_m($produit['quantite_stock']) ?>, seuil d’alerte <?= format_m($produit['seuil_alerte']) ?></dd>
      <dt>Description</dt>   <dd><?= e($produit['description']) ?: '<span class="muted">—</span>' ?></dd>
    </dl>
    <div class="acts note mt">
      <a href="<?= e($retour) ?>" class="ghost">Retour aux tissus</a>
      <?php if (est_gestionnaire()): ?>
        <form method="post" action="<?= url('/produits/' . $produit['id_produit'] . '/supprimer') ?>"
              data-confirm="Placer « <?= e($produit['nom']) ?> » dans la corbeille ?">
          <button type="submit" class="b2 red" data-loading="Suppression…">Supprimer</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php if (est_gestionnaire()): ?>
  <h3 class="sec mt">Dernières ventes</h3>
  <?php if (!$ventes): ?>
    <div class="panel"><?= etat_vide('Pas encore vendu', 'Ce tissu n’apparaît dans aucune commande.') ?></div>
  <?php else: ?>
    <div class="panel tw">
      <table>
        <thead><tr><th>Commande</th><th>Date</th><th>Statut</th><th class="r">Quantité</th><th class="r">Prix appliqué</th><th class="r">Sous-total</th></tr></thead>
        <tbody>
          <?php foreach ($ventes as $i => $v): ?>
            <tr style="animation-delay: <?= 0.05 + $i * 0.05 ?>s">
              <td><a href="<?= url('/commandes/' . $v['id_commande']) ?>"><?= e($v['numero_commande']) ?></a></td>
              <td><?= format_date($v['date_commande']) ?></td>
              <td><?= badge_statut($v['statut']) ?></td>
              <td class="r"><?= format_m($v['quantite']) ?></td>
              <td class="r"><?= format_ar($v['prix_unitaire']) ?></td>
              <td class="r"><?= format_ar($v['total_ligneCommande']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
<?php endif; ?>

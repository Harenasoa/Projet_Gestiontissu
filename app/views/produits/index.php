<?php $gestionnaire = (int)($_SESSION['user']['id_role'] ?? 0) === 1; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Produits <small class="text-muted fs-6">(<?= count($produits) ?>)</small></h2>
  <?php if ($gestionnaire): ?>
    <a href="<?= url('/produits/nouveau') ?>" class="btn btn-primary">+ Nouveau produit</a>
  <?php endif; ?>
</div>

<?php if (!$produits): ?>
  <div class="alert alert-info">Aucun produit pour le moment.</div>
<?php else: ?>
  <table class="table table-striped bg-white">
    <thead><tr><th>#</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($produits as $p): ?>
      <tr>
        <td><?= $p['id_produit'] ?></td>
        <td><?= e($p['nom']) ?></td>
        <td><?= e($p['categorie']) ?></td>
        <td><?= e($p['prix_unitaire']) ?> Ar</td>
        <td><?= e($p['quantite_stock']) ?></td>
        <td class="text-end">
          <a href="<?= url('/produits/' . $p['id_produit']) ?>" class="btn btn-sm btn-outline-secondary">Détail</a>
          <?php if ($gestionnaire): ?>
            <a href="<?= url('/produits/' . $p['id_produit'] . '/modifier') ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

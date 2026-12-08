<div class="card">
  <div class="card-header"><h4 class="mb-0"><?= e($produit['nom']) ?></h4></div>
  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3">Catégorie</dt> <dd class="col-sm-9"><?= e($produit['categorie']) ?></dd>
      <dt class="col-sm-3">Prix</dt>      <dd class="col-sm-9"><?= e($produit['prix_unitaire']) ?> Ar</dd>
      <dt class="col-sm-3">Stock</dt>     <dd class="col-sm-9"><?= e($produit['quantite_stock']) ?></dd>
      <dt class="col-sm-3">Description</dt><dd class="col-sm-9"><?= e($produit['description']) ?></dd>
    </dl>
  </div>
  <div class="card-footer d-flex gap-2">
    <a href="<?= url('/produits') ?>" class="btn btn-secondary">Retour</a>
    <?php if ((int)($_SESSION['user']['id_role'] ?? 0) === 1): ?>
      <a href="<?= url('/produits/' . $produit['id_produit'] . '/modifier') ?>" class="btn btn-primary">Modifier</a>
    <?php endif; ?>
  </div>
</div>

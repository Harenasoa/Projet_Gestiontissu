<?php
$gestionnaire = (int)($_SESSION['user']['id_role'] ?? 0) === 1;

$lien = function (array $m = []) use ($f) {
    $p = array_merge($f, $m);
    $p = array_filter($p, function ($v) { return $v !== '' && $v !== 0 && $v !== null; });
    return url('/produits') . ($p ? '?' . http_build_query($p) : '');
};

$th = function ($col, $label) use ($f, $lien) {
    $actif = $f['tri'] === $col;
    $dir   = ($actif && $f['dir'] === 'asc') ? 'desc' : 'asc';
    $fleche = $actif ? ($f['dir'] === 'asc' ? ' ▲' : ' ▼') : '';
    return '<th><a href="' . e($lien(['tri' => $col, 'dir' => $dir, 'page' => 1])) . '" class="text-dark text-decoration-none">'
         . e($label) . $fleche . '</a></th>';
};

$filtre = $f['q'] !== '' || $f['cat'] > 0;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Produits <small class="text-muted fs-6">(<?= $total ?>)</small></h2>
  <?php if ($gestionnaire): ?>
    <a href="<?= url('/produits/nouveau') ?>" class="btn btn-primary">+ Nouveau produit</a>
  <?php endif; ?>
</div>

<form method="get" action="<?= url('/produits') ?>" id="filtres" class="row g-2 mb-3">
  <input type="hidden" name="tri" value="<?= e($f['tri']) ?>">
  <input type="hidden" name="dir" value="<?= e($f['dir']) ?>">
  <div class="col-md-5">
    <input type="search" name="q" id="q" class="form-control" placeholder="Rechercher un produit..." value="<?= e($f['q']) ?>">
  </div>
  <div class="col-md-4">
    <select name="cat" class="form-select" onchange="this.form.submit()">
      <option value="0">Toutes les catégories</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id_categorie'] ?>" <?= $f['cat'] === (int)$c['id_categorie'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3 d-flex gap-2">
    <button class="btn btn-outline-primary">Filtrer</button>
    <?php if ($filtre): ?><a href="<?= url('/produits') ?>" class="btn btn-outline-secondary">Réinitialiser</a><?php endif; ?>
  </div>
</form>

<script>
(function () {
  var q = document.getElementById('q'), t;
  q.addEventListener('input', function () {
    clearTimeout(t);
    t = setTimeout(function () { q.form.submit(); }, 400);
  });
  if (q.value !== '') { q.focus(); q.setSelectionRange(q.value.length, q.value.length); }
})();
</script>

<?php if (!$produits): ?>
  <div class="alert alert-info">
    <?= $filtre ? 'Aucun produit ne correspond à votre recherche.' : 'Aucun produit pour le moment.' ?>
  </div>
<?php else: ?>
  <table class="table table-striped bg-white">
    <thead>
      <tr>
        <?= $th('id_produit', '#') ?>
        <?= $th('nom', 'Nom') ?>
        <?= $th('categorie', 'Catégorie') ?>
        <?= $th('prix_unitaire', 'Prix') ?>
        <?= $th('quantite_stock', 'Stock') ?>
        <th>Actions</th>
      </tr>
    </thead>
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
            <form method="POST" action="<?= url('/produits/' . $p['id_produit'] . '/supprimer') ?>" class="d-inline"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?')">
              <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <?php if ($totalPages > 1): ?>
  <nav aria-label="Pagination des produits">
    <ul class="pagination justify-content-center">
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e($lien(['page' => $page - 1])) ?>">Précédent</a>
      </li>
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $page == $i ? 'active' : '' ?>">
          <a class="page-link" href="<?= e($lien(['page' => $i])) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e($lien(['page' => $page + 1])) ?>">Suivant</a>
      </li>
    </ul>
  </nav>
  <?php endif; ?>
<?php endif; ?>

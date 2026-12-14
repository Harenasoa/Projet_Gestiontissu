<?php
$admin = est_gestionnaire();   // peut créer / modifier les tissus
$fUrl = ['q' => $f['q'], 'cat' => $f['cat'], 'stock_bas' => $f['stock_bas'], 'ordre' => $f['ordre'] === 'recent' ? '' : $f['ordre']];
$filtre = $f['q'] !== '' || $f['cat'] > 0 || $f['stock_bas'];
?>
<div class="top">
  <h2>Tissus <span class="count">(<?= $total ?>)</span></h2>
  <?php if ($admin): ?>
    <a href="<?= url('/produits/nouveau') ?>" class="btn btn-primary">+ Ajouter un tissu</a>
  <?php endif; ?>
</div>

<form method="get" action="<?= url('/produits') ?>" class="filters" role="search">
  <div class="grow">
    <label class="form-label" for="q">Rechercher</label>
    <input type="search" name="q" id="q" class="form-control" placeholder="Nom ou description…" value="<?= e($f['q']) ?>"
           data-search="etat-recherche" <?= $f['q'] !== '' ? 'autofocus' : '' ?>>
  </div>
  <div>
    <label class="form-label" for="cat">Catégorie</label>
    <select name="cat" id="cat" class="form-select" data-auto-submit>
      <option value="0">Toutes</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id_categorie'] ?>" <?= $f['cat'] === (int)$c['id_categorie'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="form-label" for="ordre">Trier par</label>
    <select name="ordre" id="ordre" class="form-select" data-auto-submit>
      <?php foreach ($ordres as $cle => $o): ?>
        <option value="<?= $cle ?>" <?= $f['ordre'] === $cle ? 'selected' : '' ?>><?= e($o[2]) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" name="stock_bas" value="1" id="stock_bas" data-auto-submit <?= $f['stock_bas'] ? 'checked' : '' ?>>
    <label class="form-check-label" for="stock_bas">Stock bas uniquement</label>
  </div>
  <button class="btn btn-outline-secondary">Filtrer</button>
  <?php if ($filtre): ?><a href="<?= url('/produits') ?>" class="btn btn-outline-secondary">Réinitialiser</a><?php endif; ?>
  <span id="etat-recherche" class="searching" aria-live="polite"></span>
</form>

<?php if (!$produits): ?>
  <div class="panel">
    <?= $filtre
        ? etat_vide('Aucun tissu ne correspond', 'Modifiez la recherche ou les filtres pour voir plus de tissus.', url('/produits'), 'Effacer les filtres')
        : etat_vide('Aucun tissu en stock', 'Ajoutez vos tissus avec leur prix au mètre pour pouvoir les vendre.', $admin ? url('/produits/nouveau') : null) ?>
  </div>
<?php else: ?>
  <div class="grid">
    <?php foreach ($produits as $p):
      $bas = (float)$p['quantite_stock'] <= (float)$p['seuil_alerte']; ?>
      <article class="fab">
        <div class="sw" style="background: <?= e(motif_tissu($p['code_hex'], $p['id_produit'])) ?>" aria-hidden="true"></div>
        <div class="i">
          <b><a href="<?= url('/produits/' . $p['id_produit']) ?>" class="text-reset text-decoration-none"><?= e($p['nom']) ?></a></b>
          <span class="muted small"><?= e($p['categorie']) ?><?= $p['couleur'] ? ' · ' . e($p['couleur']) : '' ?></span>
          <span><?= format_ar($p['prix_unitaire']) ?>/m</span>
          <span class="<?= $bas ? 'low' : '' ?>"><?= $bas ? '⚠ ' : '' ?><?= format_m($p['quantite_stock']) ?> en stock<?= $bas ? ' – stock bas' : '' ?></span>
          <div class="foot">
            <a href="<?= url('/produits/' . $p['id_produit']) ?>" class="btn btn-sm btn-outline-secondary">Détail</a>
            <?php if ($admin): ?>
              <a href="<?= url('/produits/' . $p['id_produit'] . '/modifier') ?>" class="btn btn-sm btn-outline-secondary">Modifier</a>
              <form method="post" action="<?= url('/produits/' . $p['id_produit'] . '/supprimer') ?>"
                    data-confirm="Placer « <?= e($p['nom']) ?> » dans la corbeille ?">
                <button type="submit" class="btn btn-sm btn-outline-danger" data-loading="…">Supprimer</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?= pagination('/produits', $fUrl, $page, $totalPages) ?>
<?php endif; ?>

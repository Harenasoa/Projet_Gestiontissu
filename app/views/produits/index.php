<?php
$admin = est_gestionnaire();   // peut créer / modifier les tissus
$fUrl = ['q' => $f['q'], 'cat' => $f['cat'], 'stock_bas' => $f['stock_bas'], 'ordre' => $f['ordre'] === 'recent' ? '' : $f['ordre']];
$filtre = $f['q'] !== '' || $f['cat'] > 0 || $f['stock_bas'];
?>
<header class="ph">
  <h2 class="stitch">Tissus</h2><span class="cnt">(<?= $total ?>)</span>
  <div class="ph-act">
    <?php if ($admin): ?><a href="<?= url('/produits/nouveau') ?>" class="btn">Ajouter un tissu</a><?php endif; ?>
  </div>
</header>

<form method="get" action="<?= url('/produits') ?>" class="panel filt grid4" role="search">
  <label class="f" for="q">Rechercher
    <input type="search" name="q" id="q" placeholder="Nom ou description" value="<?= e($f['q']) ?>"
           data-search="etat-recherche" <?= $f['q'] !== '' ? 'autofocus' : '' ?>>
  </label>
  <label class="f" for="cat">Catégorie
    <select name="cat" id="cat" data-auto-submit>
      <option value="0">Toutes</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id_categorie'] ?>" <?= $f['cat'] === (int)$c['id_categorie'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="f" for="ordre">Trier par
    <select name="ordre" id="ordre" data-auto-submit>
      <?php foreach ($ordres as $cle => $o): ?>
        <option value="<?= $cle ?>" <?= $f['ordre'] === $cle ? 'selected' : '' ?>><?= e($o[2]) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <div class="acts end">
    <label class="chk"><input type="checkbox" name="stock_bas" value="1" id="stock_bas" data-auto-submit <?= $f['stock_bas'] ? 'checked' : '' ?>> Stock bas uniquement</label>
    <?php if ($filtre): ?><a href="<?= url('/produits') ?>" class="b2">Effacer</a><?php endif; ?>
    <span id="etat-recherche" class="kd" aria-live="polite"></span>
  </div>
</form>

<?php if (!$produits): ?>
  <div class="panel">
    <?= $filtre
        ? etat_vide('Aucun tissu', 'Aucun tissu ne correspond à cette recherche.', url('/produits'), 'Effacer les filtres')
        : etat_vide('Aucun tissu en stock', 'Ajoutez vos tissus avec leur prix au mètre pour pouvoir les vendre.', $admin ? url('/produits/nouveau') : null, 'Ajouter un tissu') ?>
  </div>
<?php else: ?>
  <div class="tgrid">
    <?php foreach ($produits as $i => $p):
      $bas = (float)$p['quantite_stock'] <= (float)$p['seuil_alerte']; ?>
      <article class="tcard" style="animation-delay: <?= $i * 0.04 ?>s">
        <div class="tsw" style="background: <?= e(motif_tissu($p['code_hex'], $p['id_produit'])) ?>" aria-hidden="true"></div>
        <div class="tb">
          <h3><?= e($p['nom']) ?></h3>
          <p class="meta"><?= e($p['categorie']) ?><?= $p['couleur'] ? ', ' . e($p['couleur']) : '' ?></p>
          <p><?= format_ar($p['prix_unitaire']) ?>/m</p>
          <p class="<?= $bas ? 'low' : '' ?>"><?= $bas ? '⚠ ' : '' ?><?= format_m($p['quantite_stock']) ?> en stock<?= $bas ? ', stock bas' : '' ?></p>
          <div class="acts3">
            <a href="<?= url('/produits/' . $p['id_produit']) ?>" class="b2">Détail</a>
            <?php if ($admin): ?>
              <a href="<?= url('/produits/' . $p['id_produit'] . '/modifier') ?>" class="b2">Modifier</a>
              <form method="post" action="<?= url('/produits/' . $p['id_produit'] . '/supprimer') ?>"
                    data-confirm="Placer « <?= e($p['nom']) ?> » dans la corbeille ?">
                <button type="submit" class="b2 red" data-loading="…">Supprimer</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?= pagination('/produits', $fUrl, $page, $totalPages) ?>
<?php endif; ?>

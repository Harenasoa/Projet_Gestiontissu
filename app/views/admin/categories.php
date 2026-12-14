<header class="ph"><h2 class="stitch">Categories</h2><span class="cnt">(<?= count($categories) ?>)</span></header>

<div class="dash">
  <div>
    <?php if (!$categories): ?>
      <div class="panel"><?= etat_vide('Aucune catégorie', 'Créez une catégorie avec le formulaire à droite pour classer vos tissus.') ?></div>
    <?php else: ?>
    <div class="panel tw">
      <table>
        <thead><tr><th>Nom et description</th><th class="r">Tissus</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
        <tbody>
          <?php foreach ($categories as $i => $c): $fid = 'cat' . $c['id_categorie']; ?>
            <tr style="animation-delay: <?= 0.05 + $i * 0.05 ?>s">
              <td>
                <div class="cat">
                  <label class="visually-hidden" for="n<?= $c['id_categorie'] ?>">Nom</label>
                  <input id="n<?= $c['id_categorie'] ?>" name="nom" form="<?= $fid ?>" value="<?= e($c['nom']) ?>" aria-label="Nom">
                  <label class="visually-hidden" for="d<?= $c['id_categorie'] ?>">Description</label>
                  <input id="d<?= $c['id_categorie'] ?>" name="description" form="<?= $fid ?>" value="<?= e($c['description']) ?>" aria-label="Description">
                </div>
              </td>
              <td class="r"><a href="<?= url('/produits?cat=' . $c['id_categorie']) ?>"><?= (int)$c['nb_produits'] ?></a></td>
              <td class="r nw">
                <form method="post" id="<?= $fid ?>" action="<?= url('/categories/' . $c['id_categorie'] . '/modifier') ?>">
                  <button class="b2" data-loading="…">Enregistrer</button>
                </form>
                <form method="post" action="<?= url('/categories/' . $c['id_categorie'] . '/supprimer') ?>" data-confirm="Supprimer la catégorie « <?= e($c['nom']) ?> » ?">
                  <button class="b2 red" data-loading="…">Supprimer</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <form method="post" action="<?= url('/categories') ?>" class="panel form" novalidate>
    <h3>Nouvelle catégorie</h3>
    <label class="f" for="nom">Nom *
      <input id="nom" name="nom" class="<?= classe_invalide($erreurs, 'nom') ?>" value="<?= e($valeurs['nom']) ?>" maxlength="40" required>
      <?= erreur_champ($erreurs, 'nom') ?>
    </label>
    <label class="f" for="description">Description
      <input id="description" name="description" class="<?= classe_invalide($erreurs, 'description') ?>" value="<?= e($valeurs['description']) ?>" maxlength="150">
      <?= erreur_champ($erreurs, 'description') ?>
    </label>
    <div class="acts"><button class="btn">Ajouter</button></div>
  </form>
</div>

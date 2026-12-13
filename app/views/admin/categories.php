
<div class="top"><h2>Catégories de tissus</h2></div>
<div class="cols">
  <div class="panel">
    <?php if (!$categories): ?>
      <?= etat_vide('Aucune catégorie', 'Créez une catégorie avec le formulaire à droite pour classer vos tissus.') ?>
    <?php else: ?>
    <table>
      <thead><tr><th>Nom et description</th><th class="num">Tissus</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
          <tr>
            <td>
              <form method="post" action="<?= url('/categories/' . $c['id_categorie'] . '/modifier') ?>" class="d-flex gap-2 flex-wrap">
                <label class="visually-hidden" for="n<?= $c['id_categorie'] ?>">Nom</label>
                <input id="n<?= $c['id_categorie'] ?>" name="nom" class="form-control form-control-sm" style="max-width: 160px" value="<?= e($c['nom']) ?>">
                <label class="visually-hidden" for="d<?= $c['id_categorie'] ?>">Description</label>
                <input id="d<?= $c['id_categorie'] ?>" name="description" class="form-control form-control-sm" style="max-width: 260px" value="<?= e($c['description']) ?>">
                <button class="btn btn-sm btn-outline-secondary" data-loading="…">Enregistrer</button>
              </form>
            </td>
            <td class="num"><a href="<?= url('/produits?cat=' . $c['id_categorie']) ?>"><?= (int)$c['nb_produits'] ?></a></td>
            <td class="actions">
              <form method="post" action="<?= url('/categories/' . $c['id_categorie'] . '/supprimer') ?>" data-confirm="Supprimer la catégorie « <?= e($c['nom']) ?> » ?">
                <button class="btn btn-sm btn-outline-danger" data-loading="…">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
  <div class="panel panel-pad">
    <h3 class="h5">Nouvelle catégorie</h3>
    <form method="post" action="<?= url('/categories') ?>" novalidate>
      <div class="mb-3">
        <label class="form-label" for="nom">Nom *</label>
        <input id="nom" name="nom" class="form-control <?= classe_invalide($erreurs, 'nom') ?>" value="<?= e($valeurs['nom']) ?>" maxlength="40">
        <?= erreur_champ($erreurs, 'nom') ?>
      </div>
      <div class="mb-3">
        <label class="form-label" for="description">Description</label>
        <input id="description" name="description" class="form-control <?= classe_invalide($erreurs, 'description') ?>" value="<?= e($valeurs['description']) ?>" maxlength="150">
        <?= erreur_champ($erreurs, 'description') ?>
      </div>
      <button class="btn btn-primary">Ajouter</button>
    </form>
  </div>
</div>

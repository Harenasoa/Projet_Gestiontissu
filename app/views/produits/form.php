<?php function inv($e, $c) { return isset($e[$c]) ? 'is-invalid' : ''; } ?>
<div class="card">
  <div class="card-header"><h4 class="mb-0"><?= e($titre) ?></h4></div>
  <div class="card-body">
    <form method="post" action="<?= e($action) ?>" novalidate>

      <div class="mb-3">
        <label class="form-label" for="nom">Nom *</label>
        <input id="nom" name="nom" class="form-control <?= inv($erreurs, 'nom') ?>" value="<?= e($valeurs['nom']) ?>">
        <div class="invalid-feedback"><?= e($erreurs['nom'] ?? '') ?></div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="id_category">Catégorie *</label>
        <select id="id_category" name="id_category" class="form-select <?= inv($erreurs, 'id_category') ?>">
          <option value="">-- choisir --</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id_categorie'] ?>" <?= (int)$valeurs['id_category'] === (int)$c['id_categorie'] ? 'selected' : '' ?>>
              <?= e($c['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div class="invalid-feedback"><?= e($erreurs['id_category'] ?? '') ?></div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="prix_unitaire">Prix (Ar) *</label>
        <input id="prix_unitaire" name="prix_unitaire" class="form-control <?= inv($erreurs, 'prix_unitaire') ?>" value="<?= e($valeurs['prix_unitaire']) ?>">
        <div class="invalid-feedback"><?= e($erreurs['prix_unitaire'] ?? '') ?></div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="quantite_stock">Stock *</label>
        <input id="quantite_stock" name="quantite_stock" class="form-control <?= inv($erreurs, 'quantite_stock') ?>" value="<?= e($valeurs['quantite_stock']) ?>">
        <div class="invalid-feedback"><?= e($erreurs['quantite_stock'] ?? '') ?></div>
      </div>

      <a href="<?= e($retour) ?>" class="btn btn-secondary">Annuler</a>
      <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
  </div>
</div>

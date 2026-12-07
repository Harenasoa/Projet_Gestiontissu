<?php
// Petite aide : classe rouge si le champ a une erreur
function invalide($erreurs, $champ) { return isset($erreurs[$champ]) ? 'is-invalid' : ''; }
?>
<div class="card">
  <div class="card-header"><h4 class="mb-0"><?= e($titre) ?></h4></div>
  <div class="card-body">
    <form method="post" action="<?= e($action) ?>" novalidate>

      <?php foreach ([
        'nom'       => 'Nom *',
        'prenom'    => 'Prénom',
        'telephone' => 'Téléphone',
        'email'     => 'Email',
        'adresse'   => 'Adresse',
      ] as $champ => $label): ?>
        <div class="mb-3">
          <label class="form-label" for="<?= $champ ?>"><?= $label ?></label>
          <input id="<?= $champ ?>" name="<?= $champ ?>"
                 class="form-control <?= invalide($erreurs, $champ) ?>"
                 value="<?= e($valeurs[$champ] ?? '') ?>">
          <div class="invalid-feedback"><?= e($erreurs[$champ] ?? '') ?></div>
        </div>
      <?php endforeach; ?>

      <a href="<?= e($retour) ?>" class="btn btn-secondary">Annuler</a>
      <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
  </div>
</div>

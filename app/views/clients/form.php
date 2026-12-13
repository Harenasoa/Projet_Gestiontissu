<div class="top"><h2><?= e($titre) ?></h2></div>
<div class="panel panel-pad" style="max-width: 680px">
  <form method="post" action="<?= e($action) ?>" novalidate>
      <?= champ_cle_envoi() ?>
    <?php foreach ([
      'nom'       => ['Nom ou raison sociale *', 'text', 'maxlength="50" required', ''],
      'prenom'    => ['Prénom', 'text', 'maxlength="50"', ''],
      'telephone' => ['Téléphone', 'tel', 'inputmode="numeric"', '8 à 15 chiffres, ex : 0341234567'],
      'email'     => ['E-mail', 'email', '', ''],
      'adresse'   => ['Adresse', 'text', 'maxlength="150"', ''],
    ] as $champ => [$label, $type, $attrs, $aide]): ?>
      <div class="mb-3">
        <label class="form-label" for="<?= $champ ?>"><?= e($label) ?></label>
        <input id="<?= $champ ?>" name="<?= $champ ?>" type="<?= $type ?>" <?= $attrs ?>
               class="form-control <?= classe_invalide($erreurs, $champ) ?>"
               value="<?= e($valeurs[$champ] ?? '') ?>"
               <?= isset($erreurs[$champ]) ? 'aria-invalid="true" aria-describedby="err-' . $champ . '"' : '' ?>>
        <?php if ($aide): ?><div class="form-text"><?= e($aide) ?></div><?php endif; ?>
        <?= erreur_champ($erreurs, $champ) ?>
      </div>
    <?php endforeach; ?>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Enregistrer</button>
      <a href="<?= e($retour) ?>" class="btn btn-outline-secondary">Annuler</a>
    </div>
  </form>
</div>

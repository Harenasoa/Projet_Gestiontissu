<div class="panel panel-pad">
  <h2 class="h4 mb-3">Nouveau mot de passe</h2>

  <form method="post" action="<?= url('/reinitialiser/' . $jeton) ?>" novalidate>
    <div class="mb-3">
      <label for="mot_de_passe" class="form-label">Nouveau mot de passe *</label>
      <input id="mot_de_passe" type="password" name="mot_de_passe" class="form-control <?= classe_invalide($erreurs, 'mot_de_passe') ?>" minlength="8" required autocomplete="new-password" autofocus>
      <div class="form-text">8 caractères minimum, avec au moins une lettre et un chiffre.</div>
      <?= erreur_champ($erreurs, 'mot_de_passe') ?>
    </div>
    <div class="mb-3">
      <label for="confirmation" class="form-label">Confirmer le mot de passe *</label>
      <input id="confirmation" type="password" name="confirmation" class="form-control <?= classe_invalide($erreurs, 'confirmation') ?>" minlength="8" required autocomplete="new-password">
      <?= erreur_champ($erreurs, 'confirmation') ?>
    </div>
    <button type="submit" class="btn btn-primary w-100" data-loading="Enregistrement…">Changer le mot de passe</button>
  </form>
</div>

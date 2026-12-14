<form method="post" action="<?= url('/reinitialiser/' . $jeton) ?>" class="sheet" novalidate>
  <span class="tape" aria-hidden="true"></span>
  <h2 class="stitch">Mot de passe</h2>
  <p>Choisissez votre nouveau mot de passe : 8 caractères minimum, avec au moins une lettre et un chiffre.</p>
  <label for="mot_de_passe">Nouveau mot de passe *<input id="mot_de_passe" type="password" name="mot_de_passe" class="<?= classe_invalide($erreurs, 'mot_de_passe') ?>" minlength="8" required autocomplete="new-password" autofocus><?= erreur_champ($erreurs, 'mot_de_passe') ?></label>
  <label for="confirmation">Confirmer le mot de passe *<input id="confirmation" type="password" name="confirmation" class="<?= classe_invalide($erreurs, 'confirmation') ?>" minlength="8" required autocomplete="new-password"><?= erreur_champ($erreurs, 'confirmation') ?></label>
  <button type="submit" class="btn" data-loading="Enregistrement…">Changer le mot de passe</button>
</form>

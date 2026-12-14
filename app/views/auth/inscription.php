<div class="panel panel-pad">
  <h2 class="h4 mb-3">Créer un compte vendeur</h2>

  <?php if ($erreurs): ?>
    <div class="alert-box" role="alert"><span aria-hidden="true">⚠</span> Le compte n'a pas été créé : corrigez les champs signalés.</div>
  <?php endif; ?>

  <form method="post" action="<?= url('/inscription') ?>" novalidate>
    <div class="row g-2">
      <div class="col-sm-6 mb-3">
        <label for="nom" class="form-label">Nom *</label>
        <input id="nom" name="nom" class="form-control <?= classe_invalide($erreurs, 'nom') ?>" value="<?= e($valeurs['nom']) ?>" required maxlength="50" aria-describedby="err-nom">
        <?= erreur_champ($erreurs, 'nom') ?>
      </div>
      <div class="col-sm-6 mb-3">
        <label for="prenom" class="form-label">Prénom</label>
        <input id="prenom" name="prenom" class="form-control <?= classe_invalide($erreurs, 'prenom') ?>" value="<?= e($valeurs['prenom']) ?>" maxlength="50">
        <?= erreur_champ($erreurs, 'prenom') ?>
      </div>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Adresse e-mail *</label>
      <input id="email" type="email" name="email" class="form-control <?= classe_invalide($erreurs, 'email') ?>" value="<?= e($valeurs['email']) ?>" required autocomplete="username">
      <?= erreur_champ($erreurs, 'email') ?>
    </div>
    <div class="mb-3">
      <label for="mot_de_passe" class="form-label">Mot de passe *</label>
      <input id="mot_de_passe" type="password" name="mot_de_passe" class="form-control <?= classe_invalide($erreurs, 'mot_de_passe') ?>" minlength="8" required autocomplete="new-password">
      <div class="form-text">8 caractères minimum, avec au moins une lettre et un chiffre.</div>
      <?= erreur_champ($erreurs, 'mot_de_passe') ?>
    </div>
    <div class="mb-3">
      <label for="confirmation" class="form-label">Confirmer le mot de passe *</label>
      <input id="confirmation" type="password" name="confirmation" class="form-control <?= classe_invalide($erreurs, 'confirmation') ?>" minlength="8" required autocomplete="new-password">
      <?= erreur_champ($erreurs, 'confirmation') ?>
    </div>
    <button type="submit" class="btn btn-primary w-100" data-loading="Création du compte…">Créer le compte</button>
  </form>

  <p class="text-center mt-3 mb-1"><a href="<?= url('/connexion') ?>">Déjà un compte ? Se connecter</a></p>
  <p class="text-center mb-0"><a href="<?= url('/') ?>">← Retour à l'accueil</a></p>
</div>

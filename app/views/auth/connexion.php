<div class="panel panel-pad">
  <h2 class="h4 mb-3">Connexion</h2>

  <?php if ($erreur !== ''): ?>
    <div class="alert-box" role="alert"><span aria-hidden="true">⚠</span> <?= e($erreur) ?></div>
  <?php endif; ?>

  <form method="post" action="<?= url('/connexion') ?>">
    <div class="mb-3">
      <label for="email" class="form-label">Adresse e-mail</label>
      <input id="email" type="email" name="email" class="form-control" value="<?= e($email) ?>" autocomplete="username" required autofocus>
    </div>
    <div class="mb-3">
      <label for="mot_de_passe" class="form-label">Mot de passe</label>
      <input id="mot_de_passe" type="password" name="mot_de_passe" class="form-control" autocomplete="current-password" required>
    </div>
    <button type="submit" class="btn btn-primary w-100" data-loading="Connexion…">Se connecter</button>
  </form>

  <p class="text-center mt-3 mb-0"><a href="<?= url('/inscription') ?>">Pas de compte ? S'inscrire</a></p>

<p class="text-center mt-3 mb-0"><a href="<?= url('/inscription') ?>">Pas de compte ? S'inscrire</a></p>
<p class="text-center mt-3 mb-1"><a href="<?= url('/mot-de-passe-oublie') ?>">Mot de passe oublié ?</a></p>
<p class="text-center mb-0"><a href="<?= url('/inscription') ?>">Pas de compte ? S'inscrire</a></p>
</div>

</div>

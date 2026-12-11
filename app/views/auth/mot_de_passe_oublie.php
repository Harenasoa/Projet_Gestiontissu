<div class="panel panel-pad">
  <h2 class="h4 mb-3">Mot de passe oublié</h2>

  <?php if ($erreur !== ''): ?>
    <div class="alert-box" role="alert"><span aria-hidden="true">⚠</span> <?= e($erreur) ?></div>
  <?php endif; ?>

  <p class="muted small">Saisissez votre adresse e-mail : un lien de réinitialisation (valable 30 minutes) vous sera envoyé.</p>
  <form method="post" action="<?= url('/mot-de-passe-oublie') ?>">
    <div class="mb-3">
      <label for="email" class="form-label">Adresse e-mail</label>
      <input id="email" type="email" name="email" class="form-control" value="<?= e($email) ?>" autocomplete="username" required autofocus>
    </div>
    <button type="submit" class="btn btn-primary w-100" data-loading="Envoi…">Envoyer le lien</button>
  </form>

  <p class="text-center mt-3 mb-0"><a href="<?= url('/connexion') ?>">← Retour à la connexion</a></p>
</div>

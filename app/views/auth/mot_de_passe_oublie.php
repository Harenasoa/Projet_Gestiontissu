<form method="post" action="<?= url('/mot-de-passe-oublie') ?>" class="sheet">
  <span class="tape" aria-hidden="true"></span>
  <h2 class="stitch">Mot de passe</h2>
  <?php if ($erreur !== ''): ?>
    <p class="err" role="alert">⚠ <?= e($erreur) ?></p>
  <?php endif; ?>
  <p>Indiquez votre adresse e-mail : nous vous enverrons un lien valable 30 minutes pour choisir un nouveau mot de passe.</p>
  <label for="email">Adresse e-mail<input id="email" type="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus></label>
  <button type="submit" class="btn" data-loading="Envoi…">Envoyer le lien</button>
  <a class="ghost" href="<?= url('/connexion') ?>">Retour à la connexion</a>
</form>

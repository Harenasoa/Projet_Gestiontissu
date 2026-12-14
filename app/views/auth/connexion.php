<form method="post" action="<?= url('/connexion') ?>" class="sheet">
  <span class="tape" aria-hidden="true"></span>
  <h2 class="stitch">Connexion</h2>
  <?php if ($erreur !== ''): ?>
    <p class="err" role="alert">⚠ <?= e($erreur) ?></p>
  <?php endif; ?>
  <label for="email">Adresse e-mail<input id="email" type="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus></label>
  <label for="mot_de_passe">Mot de passe<input id="mot_de_passe" type="password" name="mot_de_passe" autocomplete="current-password" required></label>
  <a class="ghost small" href="<?= url('/mot-de-passe-oublie') ?>">Mot de passe oublié</a>
  <button type="submit" class="btn" data-loading="Connexion…">Se connecter</button>
  <p>Pas encore de compte ? <a class="ghost" href="<?= url('/inscription') ?>">S’inscrire</a></p>
  <p><a class="ghost" href="<?= url('/') ?>">Retour à l’accueil</a></p>
</form>
<p class="hand note-side" aria-hidden="true">bon retour<br>à l’atelier</p>

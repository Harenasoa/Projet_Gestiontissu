<form method="post" action="<?= url('/inscription') ?>" class="sheet" novalidate>
  <span class="tape" aria-hidden="true"></span>
  <h2 class="stitch">Inscription</h2>
  <?php if ($erreurs): ?>
    <p class="err" role="alert">⚠ Le compte n’a pas été créé : corrigez les champs signalés.</p>
  <?php endif; ?>
  <label for="nom">Nom *<input id="nom" name="nom" class="<?= classe_invalide($erreurs, 'nom') ?>" value="<?= e($valeurs['nom']) ?>" required maxlength="50" aria-describedby="err-nom"><?= erreur_champ($erreurs, 'nom') ?></label>
  <label for="prenom">Prénom<input id="prenom" name="prenom" class="<?= classe_invalide($erreurs, 'prenom') ?>" value="<?= e($valeurs['prenom']) ?>" maxlength="50"><?= erreur_champ($erreurs, 'prenom') ?></label>
  <label for="email">Adresse e-mail *<input id="email" type="email" name="email" class="<?= classe_invalide($erreurs, 'email') ?>" value="<?= e($valeurs['email']) ?>" required autocomplete="username" placeholder="vous@boutique.mg"><?= erreur_champ($erreurs, 'email') ?></label>
  <label for="mot_de_passe">Mot de passe *<input id="mot_de_passe" type="password" name="mot_de_passe" class="<?= classe_invalide($erreurs, 'mot_de_passe') ?>" minlength="8" required autocomplete="new-password" placeholder="8 caractères minimum"><?= erreur_champ($erreurs, 'mot_de_passe') ?></label>
  <label for="confirmation">Confirmer le mot de passe *<input id="confirmation" type="password" name="confirmation" class="<?= classe_invalide($erreurs, 'confirmation') ?>" minlength="8" required autocomplete="new-password"><?= erreur_champ($erreurs, 'confirmation') ?></label>
  <button type="submit" class="btn" data-loading="Création du compte…">Créer mon compte</button>
  <p>Un lien de vérification vous sera envoyé par e-mail.</p>
  <p>Déjà inscrit ? <a class="ghost" href="<?= url('/connexion') ?>">Se connecter</a></p>
  <p><a class="ghost" href="<?= url('/') ?>">Retour à l’accueil</a></p>
</form>
<p class="hand note-side" aria-hidden="true">gratuit pour<br>commencer</p>

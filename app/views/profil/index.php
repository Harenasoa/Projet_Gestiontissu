<?php
$input = function ($nom, $label, $type, $valeur, $erreurs, $attrs = '') {
    return '<div class="mb-3"><label class="form-label" for="' . $nom . '">' . e($label) . '</label>'
         . '<input id="' . $nom . '" name="' . $nom . '" type="' . $type . '" class="form-control ' . classe_invalide($erreurs, $nom) . '" value="' . e($valeur) . '" ' . $attrs
         . (isset($erreurs[$nom]) ? ' aria-invalid="true" aria-describedby="err-' . $nom . '"' : '') . '>'
         . erreur_champ($erreurs, $nom) . '</div>';
};
?>
<div class="top"><h2>Mon profil</h2></div>

<div class="cols" style="grid-template-columns: 1fr 1fr">
  <div class="panel panel-pad">
    <h3 class="h5">Informations personnelles</h3>
    <form method="post" action="<?= url('/profil') ?>" novalidate>
      <?= $input('nom', 'Nom *', 'text', $infos['nom'], $erreursInfos, 'maxlength="50" required') ?>
      <?= $input('prenom', 'Prénom', 'text', $infos['prenom'], $erreursInfos, 'maxlength="50"') ?>
      <?= $input('email', 'Adresse e-mail *', 'email', $infos['email'], $erreursInfos, 'required autocomplete="username"') ?>
      <?= $input('mot_de_passe_actuel', 'Mot de passe actuel (seulement si vous changez d\'e-mail)', 'password', '', $erreursInfos, 'autocomplete="current-password"') ?>
      <div class="mb-3">
        <span class="form-label d-block">Rôle</span>
        <span class="tag t-new"><?= (int)$infos['role'] === 1 ? 'Administrateur' : 'Vendeur' ?></span>
        <div class="form-text">Le rôle ne se modifie pas ici : seul un administrateur peut le changer.</div>
      </div>
      <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
  </div>

  <div class="panel panel-pad">
    <h3 class="h5">Changer de mot de passe</h3>
    <form method="post" action="<?= url('/profil/mot-de-passe') ?>" novalidate>
      <?= $input('ancien', 'Mot de passe actuel *', 'password', '', $erreursMdp, 'required autocomplete="current-password"') ?>
      <?= $input('mot_de_passe', 'Nouveau mot de passe *', 'password', '', $erreursMdp, 'minlength="8" required autocomplete="new-password"') ?>
      <div class="form-text mb-2" style="margin-top: -10px">8 caractères minimum, avec une lettre et un chiffre.</div>
      <?= $input('confirmation', 'Confirmer le nouveau mot de passe *', 'password', '', $erreursMdp, 'minlength="8" required autocomplete="new-password"') ?>
      <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
    </form>
  </div>
</div>

<div class="panel panel-pad mt-4" style="max-width: 560px">
  <h3 class="h5"><?= e(t('preferences')) ?></h3>
  <p class="muted small"><?= e(t('pref_aide')) ?></p>
  <form method="post" action="<?= url('/profil/preferences') ?>">
    <div class="mb-3">
      <label class="form-label" for="langue"><?= e(t('pref_langue')) ?></label>
      <select id="langue" name="langue" class="form-select" style="max-width: 260px">
        <?php foreach (Preferences::LANGUES as $code => $nom): ?>
          <option value="<?= $code ?>" <?= $prefs['langue'] === $code ? 'selected' : '' ?> lang="<?= $code ?>"><?= e($nom) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <span class="form-label d-block"><?= e(t('pref_notif')) ?></span>
      <input type="hidden" name="notifications" value="0">
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" role="switch" id="notifications" name="notifications" value="1" <?= $prefs['notifications'] ? 'checked' : '' ?>>
        <label class="form-check-label" for="notifications"><?= e(t('pref_notif_on')) ?></label>
      </div>
      <div class="form-text"><?= e(t('pref_notif_aide')) ?></div>
    </div>
    <button type="submit" class="btn btn-primary"><?= e(t('pref_enregistrer')) ?></button>
  </form>
</div>
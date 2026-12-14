<?php
$input = function ($nom, $label, $type, $valeur, $erreurs, $attrs = '', $aide = '') {
    return '<label class="f" for="' . $nom . '">' . e($label)
         . '<input id="' . $nom . '" name="' . $nom . '" type="' . $type . '" class="' . classe_invalide($erreurs, $nom) . '" value="' . e($valeur) . '" ' . $attrs
         . (isset($erreurs[$nom]) ? ' aria-invalid="true" aria-describedby="err-' . $nom . '"' : '') . '>'
         . ($aide ? '<small>' . e($aide) . '</small>' : '')
         . erreur_champ($erreurs, $nom) . '</label>';
};
?>
<header class="ph"><h2 class="stitch">Mon profil</h2></header>

<div class="two">
  <form method="post" action="<?= url('/profil') ?>" class="panel form" novalidate>
    <h3>Informations personnelles</h3>
    <?= $input('nom', 'Nom *', 'text', $infos['nom'], $erreursInfos, 'maxlength="50" required') ?>
    <?= $input('prenom', 'Prénom', 'text', $infos['prenom'], $erreursInfos, 'maxlength="50"') ?>
    <?= $input('email', 'Adresse e-mail *', 'email', $infos['email'], $erreursInfos, 'required autocomplete="username"') ?>
    <?= $input('mot_de_passe_actuel', 'Mot de passe actuel', 'password', '', $erreursInfos, 'autocomplete="current-password"', 'Seulement si vous changez d’adresse e-mail.') ?>
    <div class="f">Rôle<span><span class="badge"><?= e(libelle_role($infos['role'])) ?></span></span><small>Seul un administrateur peut changer un rôle.</small></div>
    <div class="acts"><button type="submit" class="btn">Enregistrer</button></div>
  </form>

  <form method="post" action="<?= url('/profil/mot-de-passe') ?>" class="panel form" novalidate>
    <h3>Changer de mot de passe</h3>
    <?= $input('ancien', 'Mot de passe actuel *', 'password', '', $erreursMdp, 'required autocomplete="current-password"') ?>
    <?= $input('mot_de_passe', 'Nouveau mot de passe *', 'password', '', $erreursMdp, 'minlength="8" required autocomplete="new-password"', '8 caractères minimum, avec une lettre et un chiffre.') ?>
    <?= $input('confirmation', 'Confirmer le nouveau mot de passe *', 'password', '', $erreursMdp, 'minlength="8" required autocomplete="new-password"') ?>
    <div class="acts"><button type="submit" class="btn">Changer le mot de passe</button></div>
  </form>
</div>

<form method="post" action="<?= url('/profil/preferences') ?>" class="panel form" style="max-width: 560px">
  <h3><?= e(t('preferences')) ?></h3>
  <p class="lead sm"><?= e(t('pref_aide')) ?></p>
  <label class="f" for="langue"><?= e(t('pref_langue')) ?>
    <select id="langue" name="langue">
      <?php foreach (Preferences::LANGUES as $code => $nom): ?>
        <option value="<?= $code ?>" <?= $prefs['langue'] === $code ? 'selected' : '' ?> lang="<?= $code ?>"><?= e($nom) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <div class="f"><?= e(t('pref_notif')) ?>
    <input type="hidden" name="notifications" value="0">
    <label class="chk" for="notifications" style="padding:0;font-weight:400"><input type="checkbox" id="notifications" name="notifications" value="1" <?= $prefs['notifications'] ? 'checked' : '' ?>> <?= e(t('pref_notif_on')) ?></label>
    <small><?= e(t('pref_notif_aide')) ?></small>
  </div>
  <div class="acts"><button type="submit" class="btn"><?= e(t('pref_enregistrer')) ?></button></div>
</form>

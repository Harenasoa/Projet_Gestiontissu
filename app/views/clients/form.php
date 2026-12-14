<header class="ph"><h2 class="stitch"><?= titre_cousu($titre) ?></h2></header>

<form method="post" action="<?= e($action) ?>" class="panel form g2" novalidate>
  <?= champ_cle_envoi() ?>
  <?php foreach ([
    'nom'       => ['Nom ou raison sociale *', 'text', 'maxlength="50" required', ''],
    'prenom'    => ['Prénom', 'text', 'maxlength="50"', ''],
    'telephone' => ['Téléphone', 'tel', 'inputmode="numeric"', '8 à 15 chiffres, ex : 0341234567'],
    'email'     => ['E-mail', 'email', '', ''],
    'adresse'   => ['Adresse', 'text', 'maxlength="150"', ''],
  ] as $champ => [$label, $type, $attrs, $aide]): ?>
    <label class="f<?= $champ === 'adresse' ? ' full' : '' ?>" for="<?= $champ ?>"><?= e($label) ?>
      <input id="<?= $champ ?>" name="<?= $champ ?>" type="<?= $type ?>" <?= $attrs ?>
             class="<?= classe_invalide($erreurs, $champ) ?>"
             value="<?= e($valeurs[$champ] ?? '') ?>"
             <?= isset($erreurs[$champ]) ? 'aria-invalid="true" aria-describedby="err-' . $champ . '"' : '' ?>>
      <?php if ($aide): ?><small><?= e($aide) ?></small><?php endif; ?>
      <?= erreur_champ($erreurs, $champ) ?>
    </label>
  <?php endforeach; ?>
  <div class="full acts">
    <button type="submit" class="btn">Enregistrer</button>
    <a href="<?= e($retour) ?>" class="b2">Annuler</a>
  </div>
</form>

<?php
$connecte = Garde::estConnecte();
$ariane = $ariane ?? [];
$flashs = lire_flash();
$chemin = Flight::request()->url;
$actif = function ($prefixe) use ($chemin) {
    return strpos($chemin, $prefixe) === 0 ? ' aria-current="page"' : '';
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> – Tisstrack</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700&family=Public+Sans:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="<?= url('/public/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= url('/public/css/app.css') ?>">
</head>
<body>
<a class="skip" href="#contenu">Aller au contenu</a>

<?php if ($connecte): ?>
<div class="app">
  <nav class="side" aria-label="Navigation principale">
    <a class="brand" href="<?= url('/dashboard') ?>"><span class="logo" aria-hidden="true"></span>Tisstrack</a>
    <a href="<?= url('/dashboard') ?>"<?= $actif('/dashboard') ?>><span class="dot" aria-hidden="true"></span>Tableau de bord</a>
    <a href="<?= url('/commandes') ?>"<?= $actif('/commandes') ?>><span class="dot" aria-hidden="true"></span>Commandes</a>
    <a href="<?= url('/clients') ?>"<?= $actif('/clients') ?>><span class="dot" aria-hidden="true"></span>Clients</a>
    <a href="<?= url('/produits') ?>"<?= $actif('/produits') ?>><span class="dot" aria-hidden="true"></span>Tissus</a>
    <?php if (est_admin()): ?>
      <span class="side-title">Administration</span>
      <a href="<?= url('/categories') ?>"<?= $actif('/categories') ?>><span class="dot" aria-hidden="true"></span>Catégories</a>
      <a href="<?= url('/admin') ?>"<?= strpos($chemin, '/admin/journal') === 0 ? '' : $actif('/admin') ?>><span class="dot" aria-hidden="true"></span>Utilisateurs</a>
      <a href="<?= url('/corbeille') ?>"<?= $actif('/corbeille') ?>><span class="dot" aria-hidden="true"></span>Corbeille</a>
      <a href="<?= url('/admin/journal') ?>"<?= $actif('/admin/journal') ?>><span class="dot" aria-hidden="true"></span>Journal</a>
    <?php endif; ?>
    <div class="side-user">
      <a href="<?= url('/profil') ?>"<?= $actif('/profil') ?>>
        <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($_SESSION['user']['nom'] ?? '?', 0, 1))) ?></span>
        <span><?= e($_SESSION['user']['nom'] ?? '') ?><small><?= est_admin() ? 'Administrateur' : 'Vendeur' ?></small></span>
      </a>
      <a href="<?= url('/deconnexion') ?>" class="logout">Déconnexion</a>
    </div>
  </nav>

  <main id="contenu">
    <?php if ($ariane): ?>
      <nav aria-label="Fil d'Ariane">
        <ol class="crumbs">
          <li><a href="<?= url('/dashboard') ?>">Accueil</a></li>
          <?php foreach ($ariane as $libelle => $lien): ?>
            <li><?php if ($lien): ?><a href="<?= e($lien) ?>"><?= e($libelle) ?></a><?php else: ?><span aria-current="page"><?= e($libelle) ?></span><?php endif; ?></li>
          <?php endforeach; ?>
        </ol>
      </nav>
    <?php endif; ?>
    <?php if (!email_verifie()): ?>
      <div class="alert-box info" role="status">
        <span aria-hidden="true">ℹ</span> Votre adresse e-mail n'est pas vérifiée : vous pouvez consulter les données, mais pas les modifier.
        <form method="post" action="<?= url('/verification/renvoyer') ?>" class="d-inline">
          <button class="btn btn-sm btn-outline-secondary">Renvoyer le lien</button>
        </form>
      </div>
    <?php endif; ?>
    <?= $contenu ?>
  </main>
</div>
<?php else: ?>
<main id="contenu" class="guest">
  <div class="guest-brand"><span class="logo" aria-hidden="true"></span>Tisstrack</div>
  <?= $contenu ?>
</main>
<?php endif; ?>

<!-- Messages de retour : texte + icône, les erreurs restent jusqu'à leur fermeture -->
<div id="toasts" role="status" aria-live="polite">
  <?php foreach ($flashs as $f): ?>
    <div class="toast-msg <?= $f['type'] === 'success' ? 'ok' : 'err' ?>" data-auto="<?= $f['type'] === 'success' ? '1' : '0' ?>">
      <span aria-hidden="true"><?= $f['type'] === 'success' ? '✔' : '⚠' ?></span>
      <span><?= e($f['message']) ?></span>
      <button type="button" class="toast-close" aria-label="Fermer le message">×</button>
    </div>
  <?php endforeach; ?>
</div>

<script src="<?= url('/public/js/app.js') ?>"></script>
</body>
</html>

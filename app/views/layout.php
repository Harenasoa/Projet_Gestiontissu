<?php
$erreurFatale = (bool) Flight::get('erreur_fatale');
$connecte = $erreurFatale ? false : Garde::estConnecte();
$ariane = $ariane ?? [];
$flashs = lire_flash();
$chemin = Flight::request()->url;
$actif = function ($prefixe) use ($chemin) {
    return strpos($chemin, $prefixe) === 0 ? ' aria-current="page"' : '';
};

$nbAlertes = 0;
langue();                                   // charge les préférences en session si besoin
if ($connecte && !empty($_SESSION['prefs']['notifications'] ?? 1)) {
    $a = Alertes::toutes();
    $nbAlertes = $a['stock'] + $a['retard'];
}
$verifie = (!$connecte || $erreurFatale) ? true : email_verifie();
?>
<!DOCTYPE html>
<html lang="<?= langue() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> – Tisstrack</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700&family=Public+Sans:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="<?= url('/public/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= url('/public/css/app.css') ?>">
</head>
<body data-msg-hors-ligne="<?= e(t('reseau_hors_ligne')) ?>" data-msg-retour="<?= e(t('reseau_retour')) ?>"
      data-msg-echec="<?= e(t('reseau_echec')) ?>" data-msg-reessayer="<?= e(t('reseau_reessayer')) ?>"
      data-msg-envoi="<?= e(t('reseau_envoi')) ?>" data-ping="<?= url('/ping') ?>">
<a class="skip" href="#contenu"><?= e(t('aller_contenu')) ?></a>

<?php if ($connecte): ?>
<div class="app">
  <nav class="side" aria-label="Navigation principale">
    <a class="brand" href="<?= url(page_accueil()) ?>"><span class="logo" aria-hidden="true"></span>Tisstrack</a>
    <?php if (est_gestionnaire()): ?>
    <a href="<?= url('/dashboard') ?>"<?= $actif('/dashboard') ?>><span class="dot" aria-hidden="true"></span><?= e(t('nav_dashboard')) ?><?php if ($nbAlertes): ?><span class="badge-alerte" title="<?= e(t('alertes')) ?>"><span aria-hidden="true">⚠</span> <?= e(t('badge_alertes', ['n' => $nbAlertes])) ?></span><?php endif; ?></a>
    <?php endif; ?>
    <a href="<?= url('/commandes') ?>"<?= $actif('/commandes') ?>><span class="dot" aria-hidden="true"></span><?= e(t('nav_commandes')) ?></a>
    <a href="<?= url('/clients') ?>"<?= $actif('/clients') ?>><span class="dot" aria-hidden="true"></span><?= e(t('nav_clients')) ?></a>
    <a href="<?= url('/produits') ?>"<?= $actif('/produits') ?>><span class="dot" aria-hidden="true"></span><?= e(t('nav_tissus')) ?></a>
    <?php if (est_gestionnaire()): ?>
      <span class="side-title"><?= e(t('nav_admin')) ?></span>
      <a href="<?= url('/categories') ?>"<?= $actif('/categories') ?>><span class="dot" aria-hidden="true"></span><?= e(t('nav_categories')) ?></a>
      <a href="<?= url('/corbeille') ?>"<?= $actif('/corbeille') ?>><span class="dot" aria-hidden="true"></span><?= e(t('nav_corbeille')) ?></a>
    <?php endif; ?>
    <?php if (est_admin()): ?>
      <a href="<?= url('/admin') ?>"<?= strpos($chemin, '/admin/journal') === 0 ? '' : $actif('/admin') ?>><span class="dot" aria-hidden="true"></span><?= e(t('nav_utilisateurs')) ?></a>
      <a href="<?= url('/admin/journal') ?>"<?= $actif('/admin/journal') ?>><span class="dot" aria-hidden="true"></span><?= e(t('nav_journal')) ?></a>
    <?php endif; ?>
    <div class="side-user">
      <a href="<?= url('/profil') ?>"<?= $actif('/profil') ?>>
        <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($_SESSION['user']['nom'] ?? '?', 0, 1))) ?></span>
        <span><?= e($_SESSION['user']['nom'] ?? '') ?><small><?= e(libelle_role()) ?></small></span>
      </a>
      <a href="<?= url('/deconnexion') ?>" class="logout"><?= e(t('deconnexion')) ?></a>
    </div>
  </nav>

  <main id="contenu">
    <?php if ($ariane): ?>
      <nav aria-label="Fil d'Ariane">
        <ol class="crumbs">
          <li><a href="<?= url('/') ?>"><?= e(t('accueil')) ?></a></li>
          <?php foreach ($ariane as $libelle => $lien): ?>
            <li><?php if ($lien): ?><a href="<?= e($lien) ?>"><?= e($libelle) ?></a><?php else: ?><span aria-current="page"><?= e($libelle) ?></span><?php endif; ?></li>
          <?php endforeach; ?>
        </ol>
      </nav>
    <?php endif; ?>
    <?php if (!$verifie): ?>
      <div class="alert-box info" role="status">
        <span aria-hidden="true">ℹ</span> <?= e(t('email_non_verifie')) ?>
        <form method="post" action="<?= url('/verification/renvoyer') ?>" class="d-inline">
          <button class="btn btn-sm btn-outline-secondary"><?= e(t('renvoyer_lien')) ?></button>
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


<div id="toasts" role="status" aria-live="polite">
  <?php foreach ($flashs as $f): ?>
    <div class="toast-msg <?= $f['type'] === 'success' ? 'ok' : 'err' ?>" data-auto="<?= $f['type'] === 'success' ? '1' : '0' ?>">
      <span aria-hidden="true"><?= $f['type'] === 'success' ? '✔' : '⚠' ?></span>
      <span><?= e($f['message']) ?></span>
      <button type="button" class="toast-close" aria-label="<?= e(t('fermer_message')) ?>">×</button>
    </div>
  <?php endforeach; ?>
</div>

<script src="<?= url('/public/js/app.js') ?>"></script>
</body>
</html>

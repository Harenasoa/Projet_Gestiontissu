<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> - GestionTissus</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="<?= url('/') ?>">GestionTissus</a>
      <div class="navbar-nav me-auto">
        <?php if (Garde::estConnecte()): ?>
          <a class="nav-link" href="<?= url('/dashboard') ?>">Tableau de bord</a>
          <a class="nav-link" href="<?= url('/clients') ?>">Clients</a>
          <?php if ((int)($_SESSION['user']['id_role'] ?? 0) === 1): ?>
            <a class="nav-link" href="<?= url('/admin') ?>">Administration</a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
      <div class="navbar-nav ms-auto align-items-center gap-2">
        <?php if (Garde::estConnecte()): ?>
          <span class="navbar-text text-light small">
            <?= e($_SESSION['user']['nom'] ?? '') ?>
          </span>
          <a class="btn btn-sm btn-outline-light" href="<?= url('/deconnexion') ?>">Déconnexion</a>
        <?php else: ?>
          <a class="nav-link" href="<?= url('/connexion') ?>">Connexion</a>
          <a class="nav-link" href="<?= url('/inscription') ?>">Inscription</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
  <div class="container">
    <?= $contenu ?>
  </div>
</body>
</html>

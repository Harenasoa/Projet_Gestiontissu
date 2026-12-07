<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> - GestionTissus</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="<?= url('/') ?>">GestionTissus</a>
      <a class="nav-link text-white" href="<?= url('/clients') ?>">Clients</a>
    </div>
  </nav>
  <div class="container">
    <?= $contenu ?>
  </div>
</body>
</html>

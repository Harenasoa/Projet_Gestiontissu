<?php
$baseUrl = rtrim((string) Flight::get('flight.base_url'), '/');
$nom = $nom ?? '';
$id_role = (int) ($id_role ?? 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/public/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Tableau de bord</h4>
                <span class="badge bg-secondary"><?= $id_role === 1 ? 'Administrateur' : 'Vendeur' ?></span>
            </div>
            <div class="card-body">
                <h3>Bonjour <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></h3>

                <p class="mt-3">
                    <?php if ($id_role === 1): ?>
                        Tu es Administrateur.
                    <?php else: ?>
                        Tu es Vendeur.
                    <?php endif; ?>
                </p>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/clients" class="btn btn-primary">Gérer les clients</a>
                    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/produits" class="btn btn-primary">Gérer les produits</a>


                    <?php if ($id_role === 1): ?>
                        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/admin" class="btn btn-outline-primary">Aller à la page admin</a>
                    <?php endif; ?>
                    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/deconnexion" class="btn btn-outline-danger">Se déconnecter</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

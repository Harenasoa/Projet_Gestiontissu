<?php
$baseUrl = rtrim((string) Flight::get('flight.base_url'), '/');
$nom = $nom ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/public/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Espace Administrateur</h4>
                <span class="badge bg-primary">Administrateur</span>
            </div>
            <div class="card-body">
                <h3>Bonjour <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="mt-3">Vous avez accès à l'espace d'administration.</p>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/clients" class="btn btn-primary">Gérer les clients</a>
                    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/dashboard" class="btn btn-outline-secondary">Retour au tableau de bord</a>
                    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/deconnexion" class="btn btn-outline-danger">Se déconnecter</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

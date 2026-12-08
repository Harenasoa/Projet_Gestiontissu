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
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header"><h4>Tableau de bord</h4></div>
            <div class="card-body">
                <h3>Bonjour <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></h3>

                <p class="mt-3">
                    <?php if ($id_role === 1): ?>
                        Tu es Administrateur. <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/admin">Aller à la page admin</a>
                    <?php else: ?>
                        Tu es Vendeur.
                    <?php endif; ?>
                </p>

                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/deconnexion" class="btn btn-outline-danger">Se déconnecter</a>
            </div>
        </div>
    </div>
</body>
</html>

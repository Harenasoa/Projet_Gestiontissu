<?php
$baseUrl = rtrim((string) Flight::get('flight.base_url'), '/');
$erreur = $erreur ?? '';
$succes = $succes ?? false;
$nom = $nom ?? '';
$email = $email ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/public/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 450px;">
        <div class="card">
            <div class="card-header text-center"><h4>Inscription</h4></div>
            <div class="card-body">

                <?php if ($succes): ?>
                    <div class="alert alert-success">Compte créé &#9989; <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/connexion">Se connecter</a></div>
                <?php endif; ?>

                <?php if ($erreur !== ''): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <form method="post" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/inscription">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input id="nom" type="text" name="nom" class="form-control" value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" class="form-control" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label">Mot de passe</label>
                        <input id="mot_de_passe" type="password" name="mot_de_passe" class="form-control" minlength="6" required>
                        <div class="form-text">Minimum 6 caractères.</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Créer le compte</button>
                </form>

                <p class="text-center mt-3"><a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/connexion">Déjà un compte ? Se connecter</a></p>
            </div>
        </div>
    </div>
</body>
</html>
